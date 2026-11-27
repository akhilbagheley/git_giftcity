<?php
defined('BASEPATH') or exit('Not direct script access allowed');
$this->load->helper('dashboard'); // getModernBadgeClass(), renderStatusBadge(), renderModalEmptyRow()
?>
<?php include __DIR__ . '/_modal_table_style.php'; ?>

<div class="modern-dashboard">
    <table class="table table-bordered modal-modern-table">
        <thead>
            <tr>
                <th style="width: 8%;"><?= $this->lang->line('s_no') ?></th>
                <th style="width: 30%;">Entity Affected Type</th>
                <th style="width: 31%;">Number of Affected</th>
                <th style="width: 31%;">Number of Completed</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($la_details_list)) :
                $i = 1;
                foreach ($la_details_list as $la) :
                    $affected  = (int)($la->la_entity_affected_value ?? 0);
                    $completed = (int)($la->la_entity_affected_value_completed ?? 0);
                    $pending   = max(0, $affected - $completed);
            ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= htmlspecialchars($la->la_type_name ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><span class="text-main"><?= $affected ?></span></td>
                    <td>
                        <span class="text-green"><?= $completed ?></span>
                        <?php if ($pending > 0): ?>
                            <span class="badge badge-warning" style="margin-left:6px;"><?= $pending ?> pending</span>
                        <?php else: ?>
                            <span class="badge badge-success" style="margin-left:6px;">All done</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php else: ?>
                <?= renderModalEmptyRow(4, 'No LA data found.') ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>