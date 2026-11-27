<div class="grid-view-tbl table-responsive custom_scrollbar mobile-table-view">
<table class="table table-bordered table-stripped report-table" id="totalprojectTable">
    <thead>
        <tr>
            <th>Sr.no.</th>
            <th>District</th>
            <th>Department</th>
            <th>Agency</th>
            <th>Project</th>
            <th>Work order<br>issued</th>
            <th>Actual physical<br>progress</th>
            <th>Expected physical<br>progress</th>
            <th>Total photos<br>uploaded</th>
            <th>Uploaded<br>from web</th>
            <th>Uploaded<br>from app</th>
            <th>Uploaded in<br>from Activity</th>
            <th>Uploaded in<br>&lt; 7 days</th>
            <th>Uploaded in<br>&gt; 7-15 days</th>
            <th>Uploaded in<br>15+ days</th>
        </tr>
        <tr class="table-warning font-weight-bold" id="totalRow">
            <th>Total:</th>
            <th class="td-middel">-</th>
            <th class="td-middel">-</th>
            <th class="td-middel">-</th>
            <th class="td-middel">-</th>
            <th class="td-middel">-</th>
            <th class="td-middel">-</th>
            <th class="td-middel">-</th>
            <th class="td-middel">0</th>
            <th class="td-middel">0</th>
            <th class="td-middel">0</th>
            <th class="td-middel">0</th>
            <th class="td-middel">0</th>
            <th class="td-middel">0</th>
            <th class="td-middel">0</th>

        </tr>
    </thead>

    <tbody>


        <?php if (!empty($total_project_wise_photo)): ?>
            <?php $i = 0;
            foreach ($total_project_wise_photo as $data): $i++; ?>
                <tr>
                    <td><?= $i ?></td>

                    <td><?= htmlspecialchars($data->district_name) ?></td>
                    <td><?= htmlspecialchars($data->department) ?></td>
                    <td><?= htmlspecialchars($data->agency) ?></td>
                    <td><?= htmlspecialchars($data->project_title) ?></td>
                    <td><?= ($data->work_order_issued == 1) ? 'Yes' : 'No'; ?></td>
                    <td class="td-middel"><?= ($data->physical_progress == 0) ? '' : htmlspecialchars($data->physical_progress) ?></td>
                    <td class="td-middel"><?= ($data->requiredPhysicalPercentage == 0) ? '' : htmlspecialchars($data->requiredPhysicalPercentage) ?></td>
                    <?php $total = $data->uploadedByPMIS + $data->uploadedByMobile + $data->uploadedInActivityTotal; ?>
                    <td class="td-middel"><?= ($total == 0) ? '' : htmlspecialchars($total) ?></td>
                    <td class="td-middel"><?= ($data->uploadedByMobile == 0) ? '' : htmlspecialchars($data->uploadedByMobile) ?></td>
                    <td class="td-middel"><?= ($data->uploadedByPMIS == 0) ? '' : htmlspecialchars($data->uploadedByPMIS) ?></td>
                    <td class="td-middel"><?= ($data->uploadedInActivityTotal == 0) ? '' : htmlspecialchars($data->uploadedInActivityTotal) ?></td>
                    <!-- <td><?php echo htmlspecialchars($data->last_photo_date) ?></td> -->
                    <!-- <td><?php echo htmlspecialchars($data->days_since_last_photo) ?></td> -->
                    <td class="td-middel"><?= ($data->photos_0_7_days == 0) ? '' : htmlspecialchars($data->photos_0_7_days) ?></td>
                    <td class="td-middel"><?= ($data->photos_7_15_days == 0) ? '' : htmlspecialchars($data->photos_7_15_days) ?></td>
                    <td class="td-middel"><?= ($data->photos_15_plus_days == 0) ? '' : htmlspecialchars($data->photos_15_plus_days) ?></td>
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