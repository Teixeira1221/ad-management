<?php

namespace common\components;

use Yii;
use yii\queue\JobInterface;
use common\models\Campaign;

/**
 * ZipGeneratorJob processes campaign assets in the background, bundling them into a ZIP archive.
 */
class ZipGeneratorJob implements JobInterface
{
    /** @var int The campaign ID to process */
    public int $campaignId;

    /** @var string Target zip file path */
    public string $zipPath;

    /**
     * Executes the background ZIP generator job.
     */
    public function execute($queue): void
    {
        $campaign = Campaign::findOne($this->campaignId);
        if (!$campaign) {
            Yii::error("ZipGeneratorJob failed: Campaign {$this->campaignId} not found.", __METHOD__);
            return;
        }

        $zip = new \ZipArchive();
        
        $dir = dirname($this->zipPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        if ($zip->open($this->zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            Yii::error("ZipGeneratorJob failed: Could not open ZIP file path: {$this->zipPath}", __METHOD__);
            return;
        }

        $assets = $campaign->assets;
        if (empty($assets)) {
            $zip->addFromString('readme.txt', 'This campaign contains no assets.');
            $zip->close();
            return;
        }

        foreach ($assets as $asset) {
            $fullPath = Yii::getAlias('@uploads') . DIRECTORY_SEPARATOR . basename($asset->file_path);
            if (file_exists($fullPath) && is_file($fullPath)) {
                // Keep the original filename or label-dimensions as name
                $extension = pathinfo($fullPath, PATHINFO_EXTENSION);
                $entryName = $campaign->campaign_code . '_' . $asset->assetTypeConfig->asset_label . '_' . $asset->getDimensions() . '.' . $extension;
                $entryName = str_replace(' ', '_', $entryName);
                
                $zip->addFile($fullPath, $entryName);
            }
        }

        $zip->close();
        Yii::info("ZipGeneratorJob completed successfully for Campaign {$this->campaignId}.", __METHOD__);
    }
}
