<?php
defined('BASEPATH') or exit('Not direct script access allowed');

// FIX: local fallbacks in case helper functions aren't loaded — prevents a fatal error
if (!function_exists('renderModalEmptyRow')) {
    function renderModalEmptyRow($colspan = 6, $message = 'No records found.')
    {
        return '<tr><td colspan="' . (int)$colspan . '" class="text-center text-muted py-4">' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</td></tr>';
    }
}

if (!function_exists('renderStatusBadge')) {
    function renderStatusBadge($statusText)
    {
        $map = [
            'Completed' => 'badge-success',
            'Pending'   => 'badge-warning',
        ];
        $class = $map[$statusText] ?? 'badge-neutral';
        return '<span class="badge ' . $class . '">' . htmlspecialchars($statusText, ENT_QUOTES, 'UTF-8') . '</span>';
    }
}
?>
<?php include __DIR__ . '/_modal_table_style.php'; ?>

<div class="modern-dashboard">
    <table class="table table-bordered modal-modern-table task_table_list">
        <thead>
            <tr>
                <th width="4%">S.No</th>
                <th width="18%">Project</th>
                <th width="18%">Officer</th>
                <th width="14%">Allotted Date</th>
                <th width="14%">Completed Date</th>
                <th width="10%">Report</th>
                <th width="12%">Status</th>
            </tr>
        </thead>
        <tbody class="project_features_rows">
            <?php if (!empty($listData)) :
                $i = 0;
                foreach ($listData as $row) :
                    $i++;
                    $statusText = $row->computed_status; // FIX: use pre-computed status from controller
            ?>
                    <tr>
                        <td><span class="project_features_sr"><?= $i ?></span></td>
                        <td class="text-left"><?= htmlspecialchars($row->project_title ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="text-left"><?= htmlspecialchars($row->user_full_name ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="text-left"><?= !empty($row->allotted_date) ? date('d-m-Y', strtotime($row->allotted_date)) : '-' ?></td>
                        <td class="text-left"><?= !empty($row->completed_date) ? date('d-m-Y', strtotime($row->completed_date)) : '-' ?></td>
                        <td>
                            <?php if (!empty($row->report_file)) : ?>
                                <a href="<?= base_url('uploads/location_document/' . $row->report_file) ?>" target="_blank" class="table-act-btn view" title="View report">
                                    <i class="fa-regular fa-file-pdf"></i>
                                </a>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td><?= renderStatusBadge($statusText) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <?= renderModalEmptyRow(7, 'No inspection records found.') ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>