<?php

/** @var yii\web\View $this */
/** @var common\models\Campaign $campaign */
/** @var common\models\AssetTypeConfig[] $requirements */
/** @var common\models\CampaignAsset[] $reusableAssets */

use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Upload Creative Assets - Step 2';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="outfit-font text-dark mb-0"><?= Html::encode($this->title) ?></h2>
        <p class="text-secondary small mb-0">Step 2: Upload high-resolution files and configure landing redirect UTM tracking link parameters.</p>
    </div>
</div>

<!-- Wizard Step Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="wizard-stepper">
            <div class="wizard-step-item completed">
                <span class="wizard-step-circle"><i class="fa-solid fa-check"></i></span>
                <span class="wizard-step-title">Campaign Settings</span>
            </div>
            <div class="wizard-step-item active">
                <span class="wizard-step-circle">2</span>
                <span class="wizard-step-title">Creative Assets</span>
            </div>
            <div class="wizard-step-item">
                <span class="wizard-step-circle">3</span>
                <span class="wizard-step-title">Verification Summary</span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Assets configuration list -->
    <div class="col-12">
        <?php foreach ($requirements as $req): ?>
            <?php 
                // Check if this slot already has an asset uploaded
                $asset = \common\models\CampaignAsset::findOne([
                    'campaign_id' => $campaign->id,
                    'asset_type_config_id' => $req->id
                ]);
            ?>
            <?php 
                if ($asset) {
                    $borderClass = 'border-start border-4 border-success';
                } elseif ($req->is_required) {
                    $borderClass = 'border-start border-4 border-danger';
                } else {
                    $borderClass = 'border-start border-4 border-secondary';
                }
            ?>
            <div class="card border-0 glass-card p-4 shadow-sm rounded-4 mb-4 slot-container <?= $borderClass ?>" id="slot-<?= $req->id ?>" data-required="<?= $req->is_required ? 1 : 0 ?>">
                <div class="row align-items-center">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <div class="d-flex align-items-center">
                            <span class="p-3 bg-light text-primary rounded-3 me-3">
                                <i class="fa-solid fa-image fa-lg"></i>
                            </span>
                            <div>
                                <h6 class="text-dark mb-1 outfit-font"><?= Html::encode($req->asset_label) ?></h6>
                                <span class="badge bg-light text-secondary font-monospace"><?= Html::encode($req->getDimensions()) ?></span>
                                <span class="text-secondary small d-block mt-1">Max: <?= Html::encode($req->getMaxFileSizeFormatted()) ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-5 mb-3 mb-md-0">
                        <!-- Upload drag-drop area -->
                        <div class="drop-zone p-4 text-center border border-dashed rounded-4 bg-light cursor-pointer text-secondary" 
                             onclick="triggerFileInput(<?= $req->id ?>)"
                             ondrop="handleDrop(event, <?= $req->id ?>)" 
                             ondragover="handleDragOver(event)"
                             id="dropzone-<?= $req->id ?>">
                            
                            <i class="fa-solid fa-cloud-arrow-up fa-2x mb-2 text-primary"></i>
                            <div class="small fw-semibold">Drag & drop image here or click to browse</div>
                            <div class="text-secondary small font-monospace mt-1" style="font-size: 0.7rem;">Allowed: JPG, PNG, GIF, WEBP</div>
                            
                            <input type="file" id="fileinput-<?= $req->id ?>" class="d-none" accept="image/*" onchange="handleFileSelect(<?= $req->id ?>)">
                        </div>

                        <!-- Upload Progress Bar Container -->
                        <div class="upload-progress-container d-none mt-3" id="progress-container-<?= $req->id ?>">
                            <div class="d-flex justify-content-between mb-1 small text-secondary">
                                <span>Uploading creative...</span>
                                <span class="fw-semibold font-monospace" id="progress-percent-<?= $req->id ?>">0%</span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" id="progress-bar-<?= $req->id ?>" role="progressbar" style="width: 0%;"></div>
                            </div>
                        </div>

                        <!-- Uploaded Asset Status Details -->
                        <div class="asset-details p-3 bg-light rounded-4 <?= !$asset ? 'd-none' : '' ?>" id="details-<?= $req->id ?>">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center text-truncate" style="max-width: 80%;">
                                    <!-- Image Thumbnail Preview -->
                                    <div class="me-3 position-relative rounded-2 overflow-hidden border border-light-subtle bg-white d-flex align-items-center justify-content-center" style="width: 60px; height: 45px; flex-shrink: 0;">
                                        <img src="<?= $asset ? Url::to('/' . $asset->file_path) : '' ?>" class="img-fluid" id="thumbnail-<?= $req->id ?>" style="max-height: 100%; object-fit: contain;" alt="preview" />
                                    </div>
                                    <div class="text-truncate">
                                        <i class="fa-regular fa-circle-check text-success me-1"></i>
                                        <span class="fw-bold small file-name" id="filename-<?= $req->id ?>"><?= $asset ? Html::encode($asset->original_filename) : '' ?></span>
                                        <div class="text-secondary small font-monospace" style="font-size: 0.75rem;" id="filesize-<?= $req->id ?>">
                                            <?= $asset ? Html::encode($asset->getFileSizeFormatted()) . ' &bull; ' . Html::encode($asset->getDimensions()) : '' ?>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-outline-danger btn-sm" onclick="clearUploadSlot(<?= $req->id ?>)">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Dynamic error label -->
                        <div class="text-danger small mt-2 d-none" id="error-<?= $req->id ?>"></div>
                    </div>

                    <div class="col-md-3 text-md-end">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#reuseModal-<?= $req->id ?>">
                            <i class="fa-solid fa-recycle me-1"></i> Reuse Creative
                        </button>
                    </div>
                </div>

                <!-- Expanded click URL configuration form -->
                <div class="mt-4 border-top pt-3">
                    <h6 class="outfit-font text-secondary mb-3"><i class="fa-solid fa-route me-1"></i> Click-through Destination & Campaign Tracking UTMs</h6>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="form-label small text-secondary">Target HTTPS URL</label>
                            <input type="url" class="form-control form-control-sm target-url" id="target-url-<?= $req->id ?>" placeholder="https://example.com/landing-page" value="<?= $asset ? Html::encode($asset->target_url) : '' ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-secondary">UTM Parameters Integration (Optional)</label>
                            <div class="row g-2">
                                <?php 
                                    $utms = $asset ? json_decode($asset->utm_parameters, true) : [];
                                ?>
                                <div class="col-4">
                                    <input type="text" class="form-control form-control-sm utm-source" id="utm-source-<?= $req->id ?>" placeholder="Source (Google)" value="<?= Html::encode($utms['utm_source'] ?? '') ?>">
                                </div>
                                <div class="col-4">
                                    <input type="text" class="form-control form-control-sm utm-medium" id="utm-medium-<?= $req->id ?>" placeholder="Medium (cpc)" value="<?= Html::encode($utms['utm_medium'] ?? '') ?>">
                                </div>
                                <div class="col-4">
                                    <input type="text" class="form-control form-control-sm utm-campaign" id="utm-campaign-<?= $req->id ?>" placeholder="Campaign" value="<?= Html::encode($utms['utm_campaign'] ?? '') ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reuse Modal for this slot -->
            <div class="modal fade" id="reuseModal-<?= $req->id ?>" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-header border-bottom py-3">
                            <h5 class="modal-title outfit-font text-dark"><i class="fa-solid fa-recycle me-2"></i> Reuse Asset for Slot: <?= Html::encode($req->asset_label) ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-4" style="max-height: 450px; overflow-y: auto;">
                            <?php 
                                $filteredReusable = array_filter($reusableAssets, function($ra) use ($req) {
                                    return $ra->width === $req->required_width && $ra->height === $req->required_height;
                                });
                            ?>
                            <?php if (empty($filteredReusable)): ?>
                                <div class="text-center py-5 text-secondary">
                                    <i class="fa-regular fa-folder-open fa-3x mb-3 text-muted"></i>
                                    <h6>No reusable assets found with dimensions <?= Html::encode($req->getDimensions()) ?></h6>
                                    <p class="small">Upload a new file directly into the creative slot.</p>
                                </div>
                            <?php else: ?>
                                <div class="list-group">
                                    <?php foreach ($filteredReusable as $ra): ?>
                                        <button type="button" class="list-group-item list-group-item-action p-3 d-flex align-items-center justify-content-between border-light-subtle rounded-3 mb-2" 
                                                onclick="selectReuseAsset(<?= $req->id ?>, <?= $ra->id ?>, '<?= Html::encode($ra->original_filename) ?>', '<?= Html::encode($ra->getFileSizeFormatted()) ?>', '<?= Html::encode($ra->getDimensions()) ?>')">
                                            <div class="d-flex align-items-center text-start">
                                                <?php if (str_starts_with($ra->mime_type, 'image/')): ?>
                                                    <img src="<?= Url::to('/' . $ra->file_path) ?>" class="img-thumbnail me-3" style="max-width: 80px; max-height: 50px;" alt="preview" />
                                                <?php endif; ?>
                                                <div>
                                                    <div class="fw-bold text-dark text-truncate" style="max-width: 250px;"><?= Html::encode($ra->original_filename) ?></div>
                                                    <span class="text-secondary small font-monospace" style="font-size: 0.75rem;"><?= Html::encode($ra->getFileSizeFormatted()) ?> &bull; <?= Html::encode($ra->getDimensions()) ?></span>
                                                    <div class="text-secondary small mt-1">From campaign: <?= Html::encode($ra->campaign->name) ?> (<?= Html::encode($ra->campaign->campaign_code) ?>)</div>
                                                </div>
                                            </div>
                                            <span class="btn btn-outline-primary btn-sm fw-semibold"><i class="fa-solid fa-check me-1"></i> Select</span>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="d-flex justify-content-between mt-4">
            <a href="<?= Url::to(['/campaign/create', 'id' => $campaign->id, 'step' => 1]) ?>" class="btn btn-outline-secondary px-5 py-2.5">
                <i class="fa-solid fa-arrow-left me-2"></i> Settings
            </a>
            <a href="<?= Url::to(['/campaign/create', 'id' => $campaign->id, 'step' => 3]) ?>" class="btn btn-premium px-5 py-2.5 shadow-sm">
                Next: Review Summary <i class="fa-solid fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</div>

<style>
    .drop-zone {
        border-width: 2px !important;
        border-style: dashed !important;
        border-color: #cbd5e1 !important;
        transition: all 0.2s ease;
    }
    .drop-zone:hover {
        border-color: var(--primary-color) !important;
        background-color: rgba(190, 0, 22, 0.02) !important;
    }
    .drop-zone-dragover {
        border-color: var(--primary-color) !important;
        background-color: rgba(190, 0, 22, 0.06) !important;
    }
</style>

<<!-- Wizard Step 2 JS AJAX Upload Logic -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Add drag & drop highlight events to drop zones
        document.querySelectorAll('.drop-zone').forEach(zone => {
            zone.addEventListener('dragenter', function(e) {
                e.preventDefault();
                this.classList.add('drop-zone-dragover');
            });
            zone.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.classList.add('drop-zone-dragover');
            });
            zone.addEventListener('dragleave', function(e) {
                e.preventDefault();
                this.classList.remove('drop-zone-dragover');
            });
            zone.addEventListener('drop', function(e) {
                e.preventDefault();
                this.classList.remove('drop-zone-dragover');
            });
        });

        // Auto-save destination URLs and UTM parameters on input change
        document.querySelectorAll('.target-url, .utm-source, .utm-medium, .utm-campaign').forEach(input => {
            input.addEventListener('change', function() {
                const id = this.id.split('-').pop();
                saveUrlConfig(id);
            });
        });
    });

    function triggerFileInput(id) {
        document.getElementById('fileinput-' + id).click();
    }

    function handleDragOver(e) {
        e.preventDefault();
    }

    function handleDrop(e, id) {
        e.preventDefault();
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            uploadFile(id, files[0]);
        }
    }

    function handleFileSelect(id) {
        const input = document.getElementById('fileinput-' + id);
        if (input.files.length > 0) {
            uploadFile(id, input.files[0]);
        }
    }

    function uploadFile(id, file) {
        const zone = document.getElementById('dropzone-' + id);
        const details = document.getElementById('details-' + id);
        const error = document.getElementById('error-' + id);

        error.classList.add('d-none');
        zone.innerHTML = '<i class="fa-solid fa-spinner fa-spin fa-2x mb-2 text-primary"></i><div class="small fw-semibold">Uploading creative...</div>';

        // Gather click-through details
        const targetUrl = document.getElementById('target-url-' + id).value;
        const utmSource = document.getElementById('utm-source-' + id).value;
        const utmMedium = document.getElementById('utm-medium-' + id).value;
        const utmCampaign = document.getElementById('utm-campaign-' + id).value;

        const formData = new FormData();
        formData.append('creative', file);
        formData.append('campaign_id', <?= $campaign->id ?>);
        formData.append('asset_type_config_id', id);
        formData.append('target_url', targetUrl);
        formData.append('utm[utm_source]', utmSource);
        formData.append('utm[utm_medium]', utmMedium);
        formData.append('utm[utm_campaign]', utmCampaign);
        formData.append('<?= Yii::$app->request->csrfParam ?>', '<?= Yii::$app->request->csrfToken ?>');

        fetch('<?= Url::to(['/campaign/upload-asset']) ?>', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(res => {
            if (res.success) {
                // Show uploaded details card
                zone.classList.add('d-none');
                details.classList.remove('d-none');
                
                document.getElementById('filename-' + id).innerText = file.name;
                
                // Formulate approximate size
                const sizeStr = (file.size / 1024).toFixed(1) + ' KB';
                document.getElementById('filesize-' + id).innerText = sizeStr;

                // Update border to success
                const card = document.getElementById('slot-' + id);
                card.classList.remove('border-danger', 'border-secondary');
                card.classList.add('border-success');
            } else {
                // Show errors
                resetZone(id);
                error.innerText = res.error || 'Upload failed.';
                error.classList.remove('d-none');
            }
        })
        .catch(() => {
            resetZone(id);
            error.innerText = 'Upload failed due to connection error.';
            error.classList.remove('d-none');
        });
    }

    function selectReuseAsset(id, sourceAssetId, filename, size, dims) {
        // Dismiss Modal using standard bootstrap modal instances helper
        const modalEl = document.getElementById('reuseModal-' + id);
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();

        const zone = document.getElementById('dropzone-' + id);
        const details = document.getElementById('details-' + id);
        const error = document.getElementById('error-' + id);

        error.classList.add('d-none');
        zone.innerHTML = '<i class="fa-solid fa-spinner fa-spin fa-2x mb-2 text-primary"></i><div class="small fw-semibold">Applying reused asset...</div>';

        // Gather click-through details
        const targetUrl = document.getElementById('target-url-' + id).value;
        const utmSource = document.getElementById('utm-source-' + id).value;
        const utmMedium = document.getElementById('utm-medium-' + id).value;
        const utmCampaign = document.getElementById('utm-campaign-' + id).value;

        const data = {
            'campaign_id': <?= $campaign->id ?>,
            'asset_type_config_id': id,
            'source_asset_id': sourceAssetId,
            'target_url': targetUrl,
            'utm[utm_source]': utmSource,
            'utm[utm_medium]': utmMedium,
            'utm[utm_campaign]': utmCampaign,
            '<?= Yii::$app->request->csrfParam ?>': '<?= Yii::$app->request->csrfToken ?>'
        };

        fetch('<?= Url::to(['/campaign/reuse-asset']) ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: new URLSearchParams(data)
        })
        .then(res => res.json())
        .then(res => {
            if (res.success) {
                zone.classList.add('d-none');
                details.classList.remove('d-none');
                document.getElementById('filename-' + id).innerText = filename;
                document.getElementById('filesize-' + id).innerText = size + ' \u2022 ' + dims;

                // Update border to success
                const card = document.getElementById('slot-' + id);
                card.classList.remove('border-danger', 'border-secondary');
                card.classList.add('border-success');
            } else {
                resetZone(id);
                error.innerText = res.error || 'Failed to apply reused asset.';
                error.classList.remove('d-none');
            }
        })
        .catch(() => {
            resetZone(id);
            error.innerText = 'Application failed due to network error.';
            error.classList.remove('d-none');
        });
    }

    function clearUploadSlot(id) {
        resetZone(id);
        const details = document.getElementById('details-' + id);
        details.classList.add('d-none');
        
        // Clear click URLs inputs
        document.getElementById('target-url-' + id).value = '';
        document.getElementById('utm-source-' + id).value = '';
        document.getElementById('utm-medium-' + id).value = '';
        document.getElementById('utm-campaign-' + id).value = '';

        // Reset border class
        const card = document.getElementById('slot-' + id);
        card.classList.remove('border-success');
        if (card.dataset.required === '1') {
            card.classList.add('border-danger');
        } else {
            card.classList.add('border-secondary');
        }
    }

    function resetZone(id) {
        const zone = document.getElementById('dropzone-' + id);
        zone.classList.remove('d-none');
        zone.innerHTML = `
            <i class="fa-solid fa-cloud-arrow-up fa-2x mb-2 text-primary"></i>
            <div class="small fw-semibold">Drag & drop image here or click to browse</div>
            <div class="text-secondary small font-monospace mt-1" style="font-size: 0.7rem;">Allowed: JPG, PNG, GIF, WEBP</div>
            <input type="file" id="fileinput-\${id}" class="d-none" accept="image/*" onchange="handleFileSelect(\${id})">
        `;
    }

    function saveUrlConfig(id) {
        const targetUrl = document.getElementById('target-url-' + id).value;
        const utmSource = document.getElementById('utm-source-' + id).value;
        const utmMedium = document.getElementById('utm-medium-' + id).value;
        const utmCampaign = document.getElementById('utm-campaign-' + id).value;

        // Check if there is an uploaded asset first
        const details = document.getElementById('details-' + id);
        if (details.classList.contains('d-none')) {
            return;
        }

        const data = {
            'campaign_id': <?= $campaign->id ?>,
            'asset_type_config_id': id,
            'target_url': targetUrl,
            'utm[utm_source]': utmSource,
            'utm[utm_medium]': utmMedium,
            'utm[utm_campaign]': utmCampaign,
            '<?= Yii::$app->request->csrfParam ?>': '<?= Yii::$app->request->csrfToken ?>'
        };

        const error = document.getElementById('error-' + id);
        error.classList.add('d-none');

        // Show inline saving status indicator next to the Target URL label
        const targetInput = document.getElementById('target-url-' + id);
        const labelEl = targetInput.parentElement.querySelector('label');
        let indicator = document.getElementById('saving-indicator-' + id);
        if (!indicator) {
            indicator = document.createElement('span');
            indicator.id = 'saving-indicator-' + id;
            indicator.className = 'text-success small ms-2 font-monospace';
            labelEl.appendChild(indicator);
        }
        indicator.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Saving links...';
        indicator.classList.remove('d-none');

        fetch('<?= Url::to(['/campaign/save-asset-urls']) ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: new URLSearchParams(data)
        })
        .then(res => res.json())
        .then(res => {
            if (res.success) {
                indicator.innerHTML = '<i class="fa-solid fa-circle-check me-1"></i> Links saved';
                setTimeout(() => {
                    indicator.classList.add('d-none');
                }, 2000);
            } else {
                indicator.classList.add('d-none');
                error.innerText = res.error || 'Failed saving links.';
                error.classList.remove('d-none');
            }
        })
        .catch(() => {
            indicator.classList.add('d-none');
            error.innerText = 'Connection error during saving links.';
            error.classList.remove('d-none');
        });
    }
</script>
