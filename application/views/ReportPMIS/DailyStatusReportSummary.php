<?php
$userData = (isset($userData) && !empty($userData)) ? $userData : [];
?>
<table class="table table-bordered table-striped report-table departmentSectionTablesummary" data-sno="<?= ($dkey + 1) ?>" data-District="<?= getDistrictName($dailyReport['district_id']) ?>" data-Department=" <?= getAgencyNameById($dailyReport['department_id']) ?>" data-Name="<?= $userData->user_full_name ?>" data-Designation="<?= $userData->user_designation ?>" data-todayDate=" <?= date('d-m-Y h:i:s') ?>">
    <thead class="header-dark header-bold vertical-align daily-report-pdf-header">
        <tr>
            <th colspan="6">Name : <?= $userData->user_full_name ?></th>
            <th colspan="6">Designation : <?= $userData->user_designation ?></th>
            <th colspan="8">Date : <?= date('d-m-Y h:i:s') ?></th>
        </tr>
        <tr>
            <th rowspan="2">#</th>
            <th rowspan="2">District Names</th>
            <th rowspan="2">Department Name</th>
            <th rowspan="2">Agency Name</th>
            <th rowspan="2">Total Projects</th>
            <th rowspan="2">Total Cost</th>
            <th rowspan="2">Mantri Parishad Approved</th>
            <th rowspan="2">DPR Pending</th>
            <th rowspan="2">Tender Pending</th>
            <th rowspan="2">LOI Pending</th>
            <th rowspan="2">WO Pending</th>
            <th rowspan="2">Project Plan</th>
            <th rowspan="2">Work Not Started</th>
            <th colspan="6">Physical Progress </th>
            <th rowspan="2">No Updates<small>(7 Days)</small>
        <tr>
            <th>0-10% </th>
            <th>11-25%</th>
            <th> 26-50%</th>
            <th> 51-75%</th>
            <th> 76-99%</th>
            <th> 100%</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($reportData)) : ?>
            <?php $sr = 1; ?>

            <?php foreach ($reportData as $row) : ?>

                <tr>
                    <td><b><?= $sr++ ?></b></td>

                    <td><?= $row['district_names'] ?></td>

                    <td><?= $row['department_name'] ?></td>

                    <td><?= $row['agency_name'] ?></td>

                    <td><?= $row['total_projects'] ?></td>

                    <td><?= convertToReadableFormatData($row['total_cost']) ?></td>

                    <td><?= $row['mantri_parishad_text'] ?></td>

                    <td><?= ($row['dpr_pending'] > 0) ? $row['dpr_pending'] : '' ?></td>

                    <td><?= ($row['tender_pending'] > 0) ? $row['tender_pending'] : '' ?></td>

                    <td><?= ($row['loi_pending'] > 0) ? $row['loi_pending'] : '' ?></td>

                    <td><?= ($row['wo_pending'] > 0) ? $row['wo_pending'] : '' ?></td>

                    <td><?= $row['project_plan_text'] ?></td>

                    <td><?= ($row['work_not_started'] > 0) ? $row['work_not_started'] : '' ?></td>

                    <td><?= ($row['progress_0_10'] > 0) ? $row['progress_0_10'] : '' ?></td>

                    <td><?= ($row['progress_11_25'] > 0) ? $row['progress_11_25'] : '' ?></td>

                    <td><?= ($row['progress_26_50'] > 0) ? $row['progress_26_50'] : '' ?></td>

                    <td><?= ($row['progress_51_75'] > 0) ? $row['progress_51_75'] : '' ?></td>

                    <td><?= ($row['progress_76_99'] > 0) ? $row['progress_76_99'] : '' ?></td>

                    <td><?= ($row['progress_100'] > 0) ? $row['progress_100'] : '' ?></td>

                    <td><?= ($row['progress_not_updated_7_days'] > 0) ? $row['progress_not_updated_7_days'] : '' ?></td>
                </tr>

            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>