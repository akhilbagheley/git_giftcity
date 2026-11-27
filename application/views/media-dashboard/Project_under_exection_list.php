<div class="grid-view-tbl table-responsive custom_scrollbar mobile-table-view">
<table class="table table-bordered table-stripped report-table" id="projectUnderExecutionStatusTable">

    <thead>
        <tr>
            <th>Sr.no.</th>
            <th>District</th>
            <th>Department</th>
            <th>Agency</th>
            <th>Project</th>
            <th>Work order<br>issued</th>
            <th>Work order <br> issued Date</th>
            <th>Days sinces work order Issued</th>
            <th> Agreement Date</th>
            <th>Days Sinces Agreement Issues</th>
            <th>Actual Progress</th>
            <th>Expected Progress</th>

        </tr>

    </thead>

    <tbody>

        <?php if (!empty($all_media_data)): ?>
            <?php $i = 0;
            foreach ($all_media_data as $data): $i++; ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo htmlspecialchars($data->district_name ?? '') ?></td>
                    <td><?php echo htmlspecialchars($data->department ?? '') ?></td>
                    <td><?php echo htmlspecialchars($data->agency ?? '') ?></td>
                    <td><?php echo htmlspecialchars($data->project_title) ?></td>
                    <td><?php echo ($data->work_order_issued == 1) ? 'Yes' : 'No'; ?></td>

                    <td class="td-middel"><?= ($data->work_order_issued_date!='' && $data->work_order_issued_date!='0000-00-00') ? date('d-m-Y', strtotime($data->work_order_issued_date)) : '' ?></td>
                    <td class="td-middel"><?php echo htmlspecialchars($data->days_since_issued ?? '') ?></td>
                    <td class="td-middel"><?=( $data->agreement_date!='' && $data->agreement_date!='0000-00-00') ? date('d-m-Y', strtotime($data->agreement_date)) : '' ?></td>
                    <td class="td-middel"><?php echo htmlspecialchars($data->days_since_agreement ?? '') ?></td>
                    <td class="td-middel"><?php echo htmlspecialchars($data->physical_progress ?? '') ?></td>
                    <td class="td-middel"><?php echo htmlspecialchars($data->requiredPhysicalPercentage ?? '') ?></td>

                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="10" class="text-center">No records found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
</div>