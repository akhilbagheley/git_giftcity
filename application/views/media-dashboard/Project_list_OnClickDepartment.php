<div class="grid-view-tbl table-responsive custom_scrollbar mobile-table-view">
    <table class="table table-bordered table-stripped report-table" id="project_list_Status">

        <thead>
            <tr>
                <th>Sr.no.</th>
                <th>Department</th>
                <th>Agency</th>
                <th>Project Title</th>
                <th>Work Order</th>
                <th>Total photos<br>uploaded</th>
                <th>Uploaded in<br>&lt; 7 days</th>
                <th>Uploaded in<br>&gt; 7-15 days</th>
                <th>Uploaded in<br>15+ days</th>
                <th>Media uploaded<br> in last 7 days</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($Project_list)): ?>
                <?php $i = 0;
                foreach ($Project_list as $data): $i++; ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo htmlspecialchars($data->department_name) ?></td>
                        <td><?php echo htmlspecialchars($data->agency_name) ?></td>
                        <td><?php echo htmlspecialchars($data->project_title) ?></a></td>
                        <td><?php echo ($data->work_order_issued == 1) ? 'Yes' : 'No'; ?></td>
                        <td class="td-middel"><?= ($data->total_media == 0) ? '' : htmlspecialchars($data->total_media) ?></td>
                        <td class="td-middel"><?= ($data->media_0_8_days == 0) ? '' : htmlspecialchars($data->media_0_8_days) ?></td>
                        <td class="td-middel"><?= ($data->media_8_15_days == 0) ? '' : htmlspecialchars($data->media_8_15_days) ?></td>
                        <td class="td-middel"><?= ($data->media_15_plus_days == 0) ? '' : htmlspecialchars($data->media_15_plus_days) ?></td>

                        <td class="<?= ($data->media_uploaded_last_7_days == 'Yes') ? 'bg-green text-white td-middel' : 'td-middel bg-red text-white' ?> ">
                            <?= htmlspecialchars($data->media_uploaded_last_7_days) ?>
                        </td>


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