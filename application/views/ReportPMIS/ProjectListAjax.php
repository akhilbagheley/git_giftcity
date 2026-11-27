<table class="table table-bordered table-stripped report-table" id="agencyTable">
    <thead>
        <tr>
            <th>Sr.no.</th>
            <th>Project Name</th>

        </tr>

    </thead>

    <tbody>

        <?php if (!empty($projects_list)): ?>
            <?php $i = 0;
            foreach ($projects_list as $data): $i++; ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td>
                        <a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($data->project_id)); ?>" target="_blank">
                            <?= htmlspecialchars($data->project_title ?? '') ?>
                        </a>
                    </td

                        </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="11" class="text-center">No records found.</td>
                </tr>
            <?php endif; ?>
    </tbody>
</table>