<div class="grid-view-tbl table-responsive custom_scrollbar mobile-table-view">
<table class="table table-bordered table-stripped report-table" id="agencyTable">
    <thead>
        <tr>
            <th>Sr.no.</th>
            <th>Department</th>
            <th>Agency</th>
            <th>Project Count</th>
            <th>Work Order Count</th>
            <th>Total photos<br>uploaded</th>
            <th>Uploaded in<br>&lt; 7 days</th>
            <th>Uploaded in<br>&gt; 7-15 days</th>
            <th>Uploaded in<br>15+ days</th>
            <th>Project With <br> No Media</th>
            <th>No Media Uploaded <br> in last 7 days</th>
        </tr>
        <tr class="table-warning font-weight-bold" id="totalRow">
            <th class="no-sort">Total:</th>
            <th class="no-sort td-middel">-</th>
            <th class="no-sort td-middel">-</th>
            <th class="no-sort td-middel">0</th>
            <th class="no-sort td-middel">0</th>
            <th class="no-sort td-middel">0</th>
            <th class="no-sort td-middel">0</th>
            <th class="no-sort td-middel">0</th>
            <th class="no-sort td-middel">0</th>
            <th class="no-sort td-middel">0</th>
            <th class="no-sort td-middel">0</th>
        </tr>
    </thead>

    <tbody>

        <?php if (!empty($Agency_wise_Projects_Count)): ?>
            <?php $i = 0;
            foreach ($Agency_wise_Projects_Count as $data): $i++; ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?= htmlspecialchars($data->department_name) ?></td>
                    <td><?= ($data->agency_name == 0) ? '' : htmlspecialchars($data->agency_name) ?></td>
                    <td><a href="javascript:void(0);" class="projectCount" data-id="<?= $data->agency_id ?>" data-type="agency"><?= htmlspecialchars($data->project_count) ?></a></td>
                    <td class="td-middel"><?= ($data->issued_work_orders == 0) ? '' : htmlspecialchars($data->issued_work_orders) ?></td>
                    <td class="td-middel"><?= ($data->total_media == 0) ? '' : htmlspecialchars($data->total_media) ?></td>
                    <td class="td-middel"><?= ($data->media_0_8_days == 0) ? '' : htmlspecialchars($data->media_0_8_days) ?></td>
                    <td class="td-middel"><?= ($data->media_8_15_days == 0) ? '' : htmlspecialchars($data->media_8_15_days) ?></td>
                    <td class="td-middel"><?= ($data->media_15_plus_days == 0) ? '' : htmlspecialchars($data->media_15_plus_days) ?></td>
                    <td class="td-middel"><a href="javascript:void(0);" class="noMeidaCount" data-id="<?= $data->agency_id ?>" data-type="agency" class="bg-red text-white"><?= ($data->work_order_no_media == 0) ? '' : htmlspecialchars($data->work_order_no_media ?? '') ?></a></td>
                    <td class="td-middel"><a href="javascript:void(0);" class="noMeidaLast7DaysCount" data-id="<?= $data->agency_id ?>" data-type="agency" class="bg-red text-white"><?= ($data->projects_with_no_media_last_7_days == 0) ? '' : htmlspecialchars($data->projects_with_no_media_last_7_days ?? '') ?></a></td>
                    <!-- <td class="bg-red text-white bg-green text-white"><?php echo htmlspecialchars($data->work_order_no_media) ?></td>
                            <td class="bg-red text-white bg-green text-white"><?php echo htmlspecialchars($data->projects_with_no_media_last_7_days) ?></td> -->
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="11" class="text-center">No records found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
</div> 