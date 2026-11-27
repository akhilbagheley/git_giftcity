<div class="grid-view-tbl table-responsive custom_scrollbar mobile-table-view">
<table class="table table-bordered table-stripped report-table" id="departementTable">
    <thead>
        <tr>
            <th>Sr.no.</th>
            <th>Department</th>
            <!-- <th>Agency</th> -->
            <th>Project Count</th>
            <th>Work Order Count</th>
            <th>Total photos<br>uploaded</th>
            <th>Uploaded in<br>&lt; 7 days</th>
            <th>Uploaded in<br>&gt; 7-15 days</th>
            <th>Uploaded in<br>15+ days</th>
            <th>Project With <br> No Media</th>
            <th>No Media uploaded<br> in last 7 days</th>
        </tr>
        <!-- Sum row at top -->
        <tr class="table-warning font-weight-bold" id="totalRow">
            <th>Total:</th>
            <th class="td-middel">-</th>
            <th class="td-middel">0</th>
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
        <?php if (!empty($Departments_wise_Projects_Count)): ?>
            <?php $i = 0;
            foreach ($Departments_wise_Projects_Count as $data): $i++; ?>
                <tr>
                    <td><?= $i ?></td>
                    <td><?= htmlspecialchars($data->department_name ?? '') ?></td>
                    <td class="td-middel">
                        <a href="javascript:void(0);"
                            class="projectCount"
                            data-id="<?= $data->department_id ?>" data-type="department">
                            <!-- Check if count is 0, if so print blank -->
                            <?= ($data->project_count == 0) ? '' : htmlspecialchars($data->project_count ?? '') ?>
                        </a>
                    </td>
                    <td class="td-middel"><?= ($data->issued_work_orders == 0) ? '' : htmlspecialchars($data->issued_work_orders ?? '') ?></td>
                    <td class="td-middel"><?= ($data->total_media == 0) ? '' : htmlspecialchars($data->total_media ?? '') ?></td>
                    <td class="td-middel"><?= ($data->media_0_8_days == 0) ? '' : htmlspecialchars($data->media_0_8_days ?? '') ?></td>
                    <td class="td-middel"><?= ($data->media_8_15_days == 0) ? '' : htmlspecialchars($data->media_8_15_days ?? '') ?></td>
                    <td class="td-middel"><?= ($data->media_15_plus_days == 0) ? '' : htmlspecialchars($data->media_15_plus_days ?? '') ?></td>
                    <!-- These columns use styling, maybe you want to keep zeros here? -->

                    <td class="td-middel"><a href="javascript:void(0);" class="noMeidaCount" data-id="<?= $data->department_id ?>" data-type="department" class="bg-red text-white"><?= ($data->work_order_no_media == 0) ? '' : htmlspecialchars($data->work_order_no_media ?? '') ?></a></td>


                    <td class="td-middel"><a href="javascript:void(0);" class="noMeidaLast7DaysCount" data-id="<?= $data->department_id ?>" data-type="department" class="bg-red text-white"><?= ($data->projects_with_no_media_last_7_days == 0) ? '' : htmlspecialchars($data->projects_with_no_media_last_7_days ?? '') ?></a></td>


                    <!-- <td class="bg-red text-white"><?= ($data->work_order_no_media == 0) ? '' : htmlspecialchars($data->work_order_no_media ?? '') ?></td> -->
                    <!-- <td class="bg-red text-white"><?= ($data->projects_with_no_media_last_7_days == 0) ? '' : htmlspecialchars($data->projects_with_no_media_last_7_days ?? '') ?></td> -->
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <!-- Ensure the colspan matches your 10 columns -->
            <td colspan="10" class="text-center">No records found.</td>
        <?php endif; ?>
    </tbody>


</table>
</div>