<?php
defined('BASEPATH') or exit('Not direct script access allowed');
$this->load->helper('dashboard');

// design_drawing_status: 0/empty = Not Updated, 1 = Submitted, 2 = Approval Pending, 3 = Approved, 4 = Rejected
$statusMap = [
    0 => 'Not Updated',
    1 => 'Submitted',
    2 => 'Approval Pending',
    3 => 'Approved',
    4 => 'Rejected',
];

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
            'Approved' => 'badge-success',
            'Submitted' => 'badge-info',
            'Approval Pending' => 'badge-warning',
            'Rejected' => 'badge-danger',
            'Not Updated' => 'badge-neutral',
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
                <th width="4%"><?= $this->lang->line('s_no') ?></th>
                <th width="22%"><?= $this->lang->line('design_drawing_title') ?></th>
                <th width="28%"><?= $this->lang->line('design_drawing_remark') ?></th>
                <th width="8%"><?= $this->lang->line('design_drawing_document') ?></th>
                <th width="16%"><?= $this->lang->line('created_date') ?></th>
                <th width="12%"><?= $this->lang->line('status') ?></th>
            </tr>
        </thead>
        <tbody class="project_features_rows">
            <?php if (!empty($projectDesignDrawing)) :
                $i = 0;
                foreach ($projectDesignDrawing as $dd) :
                    $i++;
                    $statusKey  = (int)($dd->design_drawing_status ?? 0);
                    $statusText = $statusMap[$statusKey] ?? 'Not Updated';
            ?>
                    <tr data-rowid="<?= (int)$dd->id ?>">
                        <td><span class="project_features_sr"><?= $i ?></span></td>
                        <td class="text-left"><?= htmlspecialchars($dd->design_drawing_title ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="text-left">
                            <?php if (!empty($dd->design_drawing_remark)): ?>
                                <?= nl2br(htmlspecialchars($dd->design_drawing_remark, ENT_QUOTES, 'UTF-8')) ?>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!empty($dd->design_drawing_document)) : ?>
                                <a href="<?= base_url('uploads/location_document/' . $dd->design_drawing_document) ?>" target="_blank" class="table-act-btn view" title="View document">
                                    <i class="fa-regular fa-file-word"></i>
                                </a>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-left"><?= !empty($dd->updated_on) ? date('d-m-Y H:i', strtotime($dd->updated_on)) : '-' ?></td>
                        <td><?= renderStatusBadge($statusText) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">No design/drawing records found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>