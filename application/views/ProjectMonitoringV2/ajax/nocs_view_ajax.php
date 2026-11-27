<?php
defined('BASEPATH') or exit('Not direct script access allowed');
$this->load->helper('dashboard');
?>
<?php include __DIR__ . '/_modal_table_style.php'; ?>

<div class="modern-dashboard">
    <table class="table table-bordered modal-modern-table">
        <thead>
            <tr>
                <th style="width: 5%;"><?= $this->lang->line('s_no') ?></th>
                <th style="width: 12%;"><?= $this->lang->line('dependency_type') ?></th>
                <th style="width: 12%;"><?= $this->lang->line('dependency_on') ?></th>
                <th style="width: 14%;"><?= $this->lang->line('description') ?></th>
                <th style="width: 9%;"><?= $this->lang->line('application_communication_date') ?></th>
                <th style="width: 8%;">Days Since Application</th>
                <th style="width: 6%;"><?= $this->lang->line('application_communication_document') ?></th>
                <th style="width: 9%;"><?= $this->lang->line('completion_date') ?></th>
                <th style="width: 6%;"><?= $this->lang->line('document_completion') ?></th>
                <th style="width: 14%;"><?= $this->lang->line('remark') ?></th>
                <th style="width: 5%;"><?= $this->lang->line('status') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($noc_list)) :
                $i = 1;
                foreach ($noc_list as $noc) :
                    $appDate = formatDateOrDash($noc->noc_target_date ?? null);
                    $daysSinceApp = ($appDate !== '-')
                        ? getDaysBetween2Dates($noc->noc_target_date, date('Y-m-d')) . ' Days'
                        : '-';
            ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= htmlspecialchars($noc->noc_type_name ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars(getAgencyNameById($noc->dependency_department_id), ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="text-left"><?= nl2br(htmlspecialchars($noc->noc_description ?? '', ENT_QUOTES, 'UTF-8')) ?></td>
                    <td><?= $appDate ?></td>
                    <td><?= $daysSinceApp ?></td>
                    <td>
                        <?php if (!empty($noc->noc_document_application)) : ?>
                            <a href="<?= base_url('uploads/location_document/' . $noc->noc_document_application) ?>" target="_blank" title="View document">
                                <i class="fa-regular fa-file-word"></i>
                            </a>
                        <?php else: ?>
                            <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                    <td><?= formatDateOrDash($noc->noc_completion_date ?? null) ?></td>
                    <td>
                        <?php if (!empty($noc->noc_document)) : ?>
                            <a href="<?= base_url('uploads/location_document/' . $noc->noc_document) ?>" target="_blank" title="View document">
                                <i class="fa-regular fa-file-word"></i>
                            </a>
                        <?php else: ?>
                            <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-left">
                        <?php if (!empty($noc->noc_remark)) : ?>
                            <?= nl2br(htmlspecialchars($noc->noc_remark, ENT_QUOTES, 'UTF-8')) ?>
                        <?php else: ?>
                            <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                    <td><?= renderStatusBadge($noc->noc_status == 1 ? 'Completed' : 'Pending') ?></td>
                </tr>
            <?php endforeach; ?>
            <?php else: ?>
                <?= renderModalEmptyRow(11, 'No NOC data found.') ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
 