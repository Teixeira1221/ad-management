<?php

namespace common\components;

use Yii;
use Dompdf\Dompdf;
use Dompdf\Options;
use common\models\Campaign;

/**
 * PdfService renders beautiful PDF summaries for campaigns.
 */
class PdfService
{
    /**
     * Generates a PDF file for a campaign.
     *
     * @param Campaign $campaign
     * @return string PDF binary data
     */
    public function generateCampaignSummary(Campaign $campaign): string
    {
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true); // Allows loading image assets from local paths
        $options->set('defaultPaperSize', 'A4');
        $options->set('defaultPaperOrientation', 'portrait');

        $dompdf = new Dompdf($options);
        
        $html = $this->renderHtml($campaign);
        $dompdf->loadHtml($html);
        $dompdf->render();

        // Canvas for page numbers (Page X of Y)
        $canvas = $dompdf->getCanvas();
        if ($canvas) {
            $font = $dompdf->getFontMetrics()->get_font("helvetica", "normal");
            $size = 9;
            $canvas->page_script(function ($pageNumber, $pageCount, $canvas, $fontMetrics) use ($font, $size) {
                $text = "Page {$pageNumber} of {$pageCount}";
                // Render at bottom right of the page
                $canvas->text(500, 810, $text, $font, $size, [0.5, 0.5, 0.5]);
            });
        }

        return $dompdf->output();
    }

    /**
     * Renders campaign HTML content for PDF export.
     */
    private function renderHtml(Campaign $campaign): string
    {
        $companyName = htmlspecialchars($campaign->company->name);
        $campaignName = htmlspecialchars($campaign->name);
        $campaignCode = htmlspecialchars($campaign->campaign_code);
        $campaignType = htmlspecialchars($campaign->getTypeLabel());
        $advertiser = htmlspecialchars($campaign->advertiser);
        $brand = htmlspecialchars($campaign->brand);
        $startDate = htmlspecialchars($campaign->start_date);
        $endDate = htmlspecialchars($campaign->end_date);
        $status = htmlspecialchars($campaign->getStatusLabel());
        $notes = htmlspecialchars($campaign->admin_notes ?? 'No notes provided.');

        // Build assets rows
        $assetsHtml = '';
        foreach ($campaign->assets as $asset) {
            $label = htmlspecialchars($asset->assetTypeConfig->asset_label);
            $dims = htmlspecialchars($asset->getDimensions());
            $size = htmlspecialchars($asset->getFileSizeFormatted());
            $url = htmlspecialchars($asset->target_url ?? 'N/A');
            $originalName = htmlspecialchars($asset->original_filename);

            // Fetch image source (if local, load base64 to avoid rendering problems in Dompdf)
            $imgSrc = '';
            $fullPath = Yii::getAlias('@uploads') . DIRECTORY_SEPARATOR . basename($asset->file_path);
            if (file_exists($fullPath) && is_file($fullPath)) {
                $imgData = base64_encode(file_get_contents($fullPath));
                $imgSrc = "data:{$asset->mime_type};base64,{$imgData}";
            }

            $previewHtml = !empty($imgSrc) 
                ? "<img src='{$imgSrc}' style='max-width: 150px; max-height: 80px; border: 1px solid #ddd; padding: 2px;' />"
                : "<div style='width: 150px; height: 80px; background: #eee; text-align: center; line-height: 80px; font-size: 11px; color: #666;'>No preview</div>";

            $assetsHtml .= "
                <tr>
                    <td><strong>{$label}</strong><br><span style='font-size: 10px; color: #666;'>{$originalName}</span></td>
                    <td>{$dims}</td>
                    <td>{$size}</td>
                    <td><div style='max-width: 200px; word-wrap: break-word; font-size: 11px;'>{$url}</div></td>
                    <td align='center'>{$previewHtml}</td>
                </tr>
            ";
        }

        if (empty($assetsHtml)) {
            $assetsHtml = "<tr><td colspan='5' align='center'>No assets uploaded for this campaign yet.</td></tr>";
        }

        // Build history rows
        $historyHtml = '';
        foreach ($campaign->statusHistory as $hist) {
            $from = htmlspecialchars($hist->getFromStatusLabel());
            $to = htmlspecialchars($hist->getToStatusLabel());
            $actor = htmlspecialchars($hist->changedByUser->username ?? 'System');
            $date = htmlspecialchars($hist->created_at);
            $histNote = htmlspecialchars($hist->note ?? 'No details.');

            $historyHtml .= "
                <tr>
                    <td>{$date}</td>
                    <td>{$from} &rarr; {$to}</td>
                    <td>{$actor}</td>
                    <td>{$histNote}</td>
                </tr>
            ";
        }

        if (empty($historyHtml)) {
            $historyHtml = "<tr><td colspan='4' align='center'>No status history records found.</td></tr>";
        }

        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <title>Campaign Summary</title>
            <style>
                body {
                    font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
                    color: #333;
                    font-size: 12px;
                    line-height: 1.5;
                    margin: 0;
                    padding: 0;
                }
                .container {
                    padding: 20px;
                }
                .header-table {
                    width: 100%;
                    border-bottom: 2px solid #0056b3;
                    padding-bottom: 10px;
                    margin-bottom: 30px;
                }
                .header-title {
                    font-size: 24px;
                    font-weight: bold;
                    color: #0056b3;
                    margin: 0;
                }
                .header-subtitle {
                    font-size: 14px;
                    color: #666;
                    margin: 5px 0 0 0;
                }
                .section-title {
                    font-size: 16px;
                    font-weight: bold;
                    color: #0056b3;
                    border-bottom: 1px solid #ddd;
                    padding-bottom: 5px;
                    margin-top: 30px;
                    margin-bottom: 15px;
                }
                .details-table, .data-table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 20px;
                }
                .details-table td {
                    padding: 6px 10px;
                    vertical-align: top;
                }
                .details-label {
                    font-weight: bold;
                    color: #555;
                    width: 25%;
                }
                .details-value {
                    width: 75%;
                }
                .data-table th, .data-table td {
                    border: 1px solid #ddd;
                    padding: 8px;
                    text-align: left;
                    vertical-align: middle;
                }
                .data-table th {
                    background-color: #f8f9fa;
                    font-weight: bold;
                    color: #444;
                }
                .footer {
                    position: fixed;
                    bottom: 0;
                    left: 0;
                    right: 0;
                    text-align: center;
                    font-size: 10px;
                    color: #999;
                    border-top: 1px solid #eee;
                    padding-top: 5px;
                }
            </style>
        </head>
        <body>
            <div class='container'>
                <!-- Header -->
                <table class='header-table'>
                    <tr>
                        <td>
                            <h1 class='header-title'>Campaign Summary</h1>
                            <p class='header-subtitle'>Advertising Asset Management System</p>
                        </td>
                        <td align='right' valign='bottom'>
                            <span style='font-size: 12px; font-weight: bold; color: #555;'>Code: {$campaignCode}</span>
                        </td>
                    </tr>
                </table>

                <!-- Main Info Section -->
                <div class='section-title'>General Information</div>
                <table class='details-table'>
                    <tr>
                        <td class='details-label'>Campaign Name:</td>
                        <td class='details-value'>{$campaignName}</td>
                    </tr>
                    <tr>
                        <td class='details-label'>Company:</td>
                        <td class='details-value'>{$companyName}</td>
                    </tr>
                    <tr>
                        <td class='details-label'>Advertiser / Brand:</td>
                        <td class='details-value'>{$advertiser} &bull; {$brand}</td>
                    </tr>
                    <tr>
                        <td class='details-label'>Campaign Type:</td>
                        <td class='details-value'>{$campaignType}</td>
                    </tr>
                    <tr>
                        <td class='details-label'>Flight Schedule:</td>
                        <td class='details-value'>{$startDate} &rarr; {$endDate}</td>
                    </tr>
                    <tr>
                        <td class='details-label'>Status:</td>
                        <td class='details-value'><span style='background: #e2e3e5; padding: 2px 6px; border-radius: 4px; font-weight: bold;'>{$status}</span></td>
                    </tr>
                </table>

                <!-- Admin Notes -->
                <div class='section-title'>Notes</div>
                <div style='background: #f8f9fa; border-left: 4px solid #0056b3; padding: 10px; margin-bottom: 20px; font-style: italic;'>
                    {$notes}
                </div>

                <!-- Page Break for Assets Table -->
                <div style='page-break-before: always;'></div>

                <!-- Assets Section -->
                <div class='section-title'>Uploaded Creative Assets</div>
                <table class='data-table'>
                    <thead>
                        <tr>
                            <th width='25%'>Creative Slot</th>
                            <th width='15%'>Dimensions</th>
                            <th width='15%'>File Size</th>
                            <th width='25%'>Target click-through URL</th>
                            <th width='20%' align='center'>Preview</th>
                        </tr>
                    </thead>
                    <tbody>
                        {$assetsHtml}
                    </tbody>
                </table>

                <!-- Status Transition Log Section -->
                <div class='section-title'>Status History Log</div>
                <table class='data-table'>
                    <thead>
                        <tr>
                            <th width='25%'>Date & Time</th>
                            <th width='25%'>Transition</th>
                            <th width='20%'>Performed By</th>
                            <th width='30%'>Transition Note</th>
                        </tr>
                    </thead>
                    <tbody>
                        {$historyHtml}
                    </tbody>
                </table>
            </div>

            <!-- Footer -->
            <div class='footer'>
                Generated on " . date('Y-m-d H:i:s') . " | Confidencial - For Internal Use Only
            </div>
        </body>
        </html>
        ";
    }
}
