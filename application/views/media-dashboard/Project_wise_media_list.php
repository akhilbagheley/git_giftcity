<div class="grid-view-tbl table-responsive custom_scrollbar mobile-table-view">
<table class="table table-bordered table-stripped report-table" id="projectWiseMediaTable">

    <thead>
        <tr>
            <th>Sr.no.</th>

            <th>Department</th>
            <th>Agency</th>
            <th>Project</th>
            <th>Work Order <br> Issued</th>
            <th>Total photos<br>uploaded</th>
            <th>Uploaded<br>from web</th>
            <th>Uploaded<br>from app</th>
            <th>Uploaded in<br>from Activity</th>

        </tr>
        <tr class="table-warning font-weight-bold" id="totalRow">
            <th>Total:</th>
            <th class="td-middel">-</th>
            <th class="td-middel">-</th>
            <th class="td-middel">-</th>
            <th class="td-middel">-</th>
            <th class="td-middel">0</th>
            <th class="td-middel">0</th>
            <th class="td-middel">0</th>
            <th class="td-middel">0</th>

        </tr>
    </thead>

    <tbody>
        <?php if (!empty($project_wise_photo)): ?>
            <?php $i = 0; ?>
            <?php foreach ($project_wise_photo as $data): ?>

                <?php $i++; ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?= htmlspecialchars($data->department) ?></td>
                    <td><?= ($data->agency == 0) ? '' : htmlspecialchars($data->agency) ?></td>
                    <td><?= ($data->project_title == 0) ? '' : htmlspecialchars($data->project_title) ?></td>
                    <td><?= ($data->work_order_issued == 1) ? 'Yes' : 'No'; ?></td>

                    <?php $total = $data->uploadedByPMIS + $data->uploadedByMobile + $data->uploadedInActivityTotal; ?>

                    <td class="td-middel"><?= ($total == 0) ? '' : htmlspecialchars($total) ?></td>
                    <td class="td-middel"><?= ($data->uploadedByMobile == 0) ? '' : htmlspecialchars($data->uploadedByMobile) ?></td>
                    <td class="td-middel"><?= ($data->uploadedByPMIS == 0) ? '' : htmlspecialchars($data->uploadedByPMIS) ?></td>
                    <td class="td-middel"><?= ($data->uploadedInActivityTotal == 0) ? '' : htmlspecialchars($data->uploadedInActivityTotal) ?></td>
                </tr>

            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="8" class="text-center">No records found.</td>
            </tr>
        <?php endif; ?>

    </tbody>
</table>
</div>