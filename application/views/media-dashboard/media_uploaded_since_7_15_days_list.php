<div class="grid-view-tbl table-responsive custom_scrollbar mobile-table-view">
    <table class="table table-bordered table-stripped report-table" id="meidia_uplaoded_status">
        <thead>
            <tr>
                <th>Sr.no.</th>
                <th>Agency</th>
                <th>Project</th>
                <th>Uploaded in<br>&lt; 7 days</th>
                <th>Uploaded in<br>&gt; 7-15 days</th>
                <th>Uploaded in<br>15+ days</th>
            </tr>
            <tr class="table-warning font-weight-bold" id="totalRow">
                <th class="no-sort">Total:</th>
                <th class="no-sort td-middel">-</th>
                <th class="no-sort td-middel">-</th>
                <th class="no-sort td-middel">0</th>
                <th class="no-sort td-middel">0</th>
                <th class="no-sort td-middel">0</th>

            </tr
                </thead>

        <tbody>
            <?php if (!empty($list)): ?>
                <?php $i = 0;
                foreach ($list as $data): $i++; ?>
                    <tr style="<?= ($data->physical_progress == 100) ? 'background-color:#d4edda;' : '' ?>">
                        <td><?php echo $i; ?></td>
                        <td><?php echo htmlspecialchars($data->agency) ?></td>
                        <td><?php echo htmlspecialchars($data->project_title) ?></td>
                        <td class="td-middel"><?= ($data->media_0_8_days == 0) ? '' : htmlspecialchars($data->media_0_8_days) ?></td>
                        <td class="td-middel"><?= ($data->media_8_15_days == 0) ? '' : htmlspecialchars($data->media_8_15_days) ?></td>
                        <td class="td-middel"><?= ($data->media_15_plus_days == 0) ? '' : htmlspecialchars($data->media_15_plus_days) ?></td>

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