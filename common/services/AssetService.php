<?php

namespace common\services;

use Yii;
use common\models\Campaign;
use common\models\CampaignAsset;
use common\models\AssetTypeConfig;
use common\models\AssetUploadLog;
use yii\base\Exception;
use yii\web\UploadedFile;

/**
 * AssetService handles asset verification (dimensions, file size, EXIF removal, strict mime-type check) and upload logging.
 */
class AssetService
{
    /**
     * Processes an uploaded asset file for a campaign.
     *
     * @param int $campaignId
     * @param int $uploadedBy
     * @param int $assetTypeConfigId
     * @param UploadedFile $file
     * @param string|null $targetUrl
     * @param array|null $utmParameters
     * @return CampaignAsset|null
     * @throws Exception
     */
    public function processUpload(
        int $campaignId,
        int $uploadedBy,
        int $assetTypeConfigId,
        UploadedFile $file,
        ?string $targetUrl = null,
        ?array $utmParameters = null
    ): ?CampaignAsset {
        $campaign = Campaign::findOne($campaignId);
        $config = AssetTypeConfig::findOne($assetTypeConfigId);

        if (!$campaign || !$config) {
            $this->logUploadFailure($campaignId, $uploadedBy, $file->name, 'Invalid campaign or asset config ID.');
            throw new Exception('Invalid campaign or configuration.');
        }

        // 1. Validate File Size
        $fileSizeKb = $file->size / 1024;
        if ($fileSizeKb > $config->max_file_size_kb) {
            $err = "File size exceeds the limit of {$config->max_file_size_kb} KB. Got " . round($fileSizeKb, 1) . " KB.";
            $this->logUploadFailure($campaignId, $uploadedBy, $file->name, $err, $file->type, $file->size);
            throw new Exception($err);
        }

        // 2. Strict MIME check using finfo
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $detectedMime = $finfo->file($file->tempName);
        $allowedMimes = $config->getAllowedMimesList();

        if (!in_array($detectedMime, $allowedMimes, true)) {
            $err = "Invalid MIME type detected: {$detectedMime}. Allowed: " . implode(', ', $allowedMimes);
            $this->logUploadFailure($campaignId, $uploadedBy, $file->name, $err, $detectedMime, $file->size);
            throw new Exception($err);
        }

        // 3. Verify Dimensions using getimagesize
        $sizes = getimagesize($file->tempName);
        if (!$sizes) {
            $err = "Could not parse image dimensions.";
            $this->logUploadFailure($campaignId, $uploadedBy, $file->name, $err, $detectedMime, $file->size);
            throw new Exception($err);
        }

        $width = $sizes[0];
        $height = $sizes[1];

        if ($width !== (int)$config->required_width || $height !== (int)$config->required_height) {
            $err = "Incorrect dimensions. Required: {$config->required_width}x{$config->required_height}px. Got: {$width}x{$height}px.";
            $this->logUploadFailure($campaignId, $uploadedBy, $file->name, $err, $detectedMime, $file->size);
            throw new Exception($err);
        }

        // 4. Strip EXIF metadata
        $this->stripExif($file->tempName, $detectedMime);

        // 5. Store File securely
        $uploadsDir = Yii::getAlias('@uploads');
        if (!is_dir($uploadsDir)) {
            mkdir($uploadsDir, 0755, true);
        }

        // Sanitize file extension strictly
        $ext = preg_replace('/[^a-zA-Z0-9]/', '', strtolower($file->extension));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
            $mimeMap = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/gif' => 'gif',
                'image/webp' => 'webp',
            ];
            $ext = $mimeMap[$detectedMime] ?? 'bin';
        }

        $uniqueName = uniqid('asset_', true) . '.' . $ext;
        $destinationPath = $uploadsDir . DIRECTORY_SEPARATOR . $uniqueName;

        if (!$file->saveAs($destinationPath)) {
            $err = "Failed to save file to target directory.";
            $this->logUploadFailure($campaignId, $uploadedBy, $file->name, $err, $detectedMime, $file->size);
            throw new Exception($err);
        }

        // 6. Save Asset Record
        $db = Yii::$app->db;
        $transaction = $db->beginTransaction();

        try {
            // Delete existing asset for this type if it exists
            $existing = CampaignAsset::findOne([
                'campaign_id' => $campaignId,
                'asset_type_config_id' => $assetTypeConfigId
            ]);
            if ($existing) {
                // Remove old physical file
                @unlink(Yii::getAlias('@uploads') . DIRECTORY_SEPARATOR . basename($existing->file_path));
                $existing->delete();
            }

            $asset = new CampaignAsset();
            $asset->campaign_id = $campaignId;
            $asset->asset_type_config_id = $assetTypeConfigId;
            $asset->file_path = 'uploads/' . $uniqueName; // Relative path
            $asset->original_filename = $file->name;
            $asset->mime_type = $detectedMime;
            $asset->file_size = $file->size;
            $asset->width = $width;
            $asset->height = $height;
            $asset->target_url = $targetUrl;
            $asset->utm_parameters = json_encode($utmParameters);
            $asset->sort_order = $config->sort_order;

            if (!$asset->save()) {
                throw new Exception("Failed to save CampaignAsset: " . json_encode($asset->getErrors()));
            }

            // Log Success
            $log = new AssetUploadLog();
            $log->campaign_id = $campaignId;
            $log->uploaded_by = $uploadedBy;
            $log->original_filename = $file->name;
            $log->mime_type = $detectedMime;
            $log->file_size = $file->size;
            $log->status = AssetUploadLog::STATUS_SUCCESS;
            $log->save(false);

            $transaction->commit();
            return $asset;
        } catch (\Exception $e) {
            $transaction->rollBack();
            @unlink($destinationPath);
            Yii::error($e->getMessage(), __METHOD__);
            throw $e;
        }
    }

    /**
     * Strips EXIF metadata using GD library image compression/rewriting.
     */
    private function stripExif(string $filePath, string $mimeType): void
    {
        if (!extension_loaded('gd')) {
            return;
        }

        try {
            switch ($mimeType) {
                case 'image/jpeg':
                    $img = @imagecreatefromjpeg($filePath);
                    if ($img) {
                        imagejpeg($img, $filePath, 95);
                        imagedestroy($img);
                    }
                    break;
                case 'image/png':
                    $img = @imagecreatefrompng($filePath);
                    if ($img) {
                        // Maintain transparency
                        imagealphablending($img, false);
                        imagesavealpha($img, true);
                        imagepng($img, $filePath, 9);
                        imagedestroy($img);
                    }
                    break;
                case 'image/gif':
                    $img = @imagecreatefromgif($filePath);
                    if ($img) {
                        imagegif($img, $filePath);
                        imagedestroy($img);
                    }
                    break;
                case 'image/webp':
                    $img = @imagecreatefromwebp($filePath);
                    if ($img) {
                        imagewebp($img, $filePath, 95);
                        imagedestroy($img);
                    }
                    break;
            }
        } catch (\Exception $e) {
            Yii::warning('EXIF removal failed: ' . $e->getMessage(), __METHOD__);
        }
    }

    /**
     * Logs asset upload failure.
     */
    private function logUploadFailure(int $campaignId, int $uploadedBy, string $filename, string $error, ?string $mime = null, ?int $size = null): void
    {
        $log = new AssetUploadLog();
        $log->campaign_id = $campaignId;
        $log->uploaded_by = $uploadedBy;
        $log->original_filename = $filename;
        $log->mime_type = $mime;
        $log->file_size = $size;
        $log->status = AssetUploadLog::STATUS_FAILED;
        $log->error_message = $error;
        $log->save(false);
    }
}
