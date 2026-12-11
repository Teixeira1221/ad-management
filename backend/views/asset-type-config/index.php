<?php

/** @var yii\web\View $this */
/** @var common\models\AssetTypeConfig[] $configs */

use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Creative Slots Config';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="outfit-font text-dark mb-1">Creative Slots Configuration Manager</h2>
        <p class="text-secondary small mb-0">Drag and reorder slots to adjust customer uploading sequence. Seed specifications mismatch warnings highlight active rules.</p>
    </div>
    <div>
        <a href="<?= Url::to(['/asset-type-config/create']) ?>" class="btn btn-premium shadow-sm">
            <i class="fa-solid fa-plus-circle me-1"></i> Add Custom creative Slot
        </a>
    </div>
</div>

<?php if (Yii::$app->session->hasFlash('success')): ?>
    <div class="alert alert-success border-0 shadow-sm mb-4">
        <i class="fa-solid fa-circle-check me-2"></i>
        <?= Html::encode(Yii::$app->session->getFlash('success')) ?>
    </div>
<?php endif; ?>

<div class="card border-0 glass-card shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="sortable-table">
                <thead>
                    <tr>
                        <th width="5%">Sort</th>
                        <th>Slot Label</th>
                        <th>Campaign Type</th>
                        <th>Dimensions</th>
                        <th>Max Size</th>
                        <th>Required</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="sortable-tbody">
                    <?php foreach ($configs as $config): ?>
                        <tr draggable="true" class="draggable-row" data-id="<?= $config->id ?>">
                            <td class="text-secondary cursor-grab drag-handle"><i class="fa-solid fa-bars"></i></td>
                            <td class="fw-bold text-dark"><?= Html::encode($config->asset_label) ?></td>
                            <td>
                                <span class="badge bg-light text-dark font-monospace"><?= Html::encode($config->campaign_type) ?></span>
                            </td>
                            <td class="font-monospace text-secondary small"><?= Html::encode($config->getDimensions()) ?></td>
                            <td class="font-monospace text-secondary small"><?= Html::encode($config->getMaxFileSizeFormatted()) ?></td>
                            <td>
                                <span class="badge bg-<?= $config->is_required ? 'indigo' : 'light text-secondary' ?>">
                                    <?= $config->is_required ? 'YES' : 'NO' ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= Url::to(['/asset-type-config/toggle', 'id' => $config->id]) ?>" class="badge bg-<?= $config->is_active ? 'success' : 'danger' ?> text-decoration-none">
                                    <?= $config->is_active ? 'ACTIVE' : 'INACTIVE' ?>
                                </a>
                            </td>
                            <td class="text-end">
                                <a href="<?= Url::to(['/asset-type-config/update', 'id' => $config->id]) ?>" class="btn btn-sm btn-outline-secondary me-1">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <a href="<?= Url::to(['/asset-type-config/delete', 'id' => $config->id]) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this slot config rule?')">
                                    <i class="fa-solid fa-trash-can"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .cursor-grab {
        cursor: grab;
    }
    .draggable-row.dragging {
        opacity: 0.5;
        background-color: rgba(99, 102, 241, 0.05);
    }
</style>

<!-- Native HTML5 Drag and Sort Javascript implementation -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const tbody = document.getElementById('sortable-tbody');
        let draggingRow = null;

        tbody.addEventListener('dragstart', function(e) {
            draggingRow = e.target.closest('tr');
            draggingRow.classList.add('dragging');
        });

        tbody.addEventListener('dragend', function(e) {
            if (draggingRow) {
                draggingRow.classList.remove('dragging');
                draggingRow = null;
                
                // Get new sequence of IDs
                const rows = tbody.querySelectorAll('tr');
                const ids = Array.from(rows).map(row => row.getAttribute('data-id'));
                
                // Trigger reorder save via AJAX post
                const data = {
                    'ids': ids,
                    '<?= Yii::$app->request->csrfParam ?>': '<?= Yii::$app->request->csrfToken ?>'
                };

                fetch('<?= Url::to(['/asset-type-config/reorder']) ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: new URLSearchParams(data)
                })
                .then(res => res.json())
                .then(res => {
                    if (!res.success) alert(res.error || 'Failed saving order sequence.');
                })
                .catch(() => alert('Network error during sorting reorder.'));
            }
        });

        tbody.addEventListener('dragover', function(e) {
            e.preventDefault();
            const afterElement = getDragAfterElement(tbody, e.clientY);
            const row = e.target.closest('tr');
            if (row && draggingRow && row !== draggingRow) {
                if (afterElement == null) {
                    tbody.appendChild(draggingRow);
                } else {
                    tbody.insertBefore(draggingRow, afterElement);
                }
            }
        });

        function getDragAfterElement(container, y) {
            const draggableElements = [...container.querySelectorAll('tr:not(.dragging)')];

            return draggableElements.reduce((closest, child) => {
                const box = child.getBoundingClientRect();
                const offset = y - box.top - box.height / 2;
                if (offset < 0 && offset > closest.offset) {
                    return { offset: offset, element: child };
                } else {
                    return closest;
                }
            }, { offset: -Infinity }).element;
        }
    });
</script>
