<table class="table table-bordered">
    <thead>
        <tr>
            <th>Project Name</th>
            <th>Username</th>
            <th>Allotted Date</th>
            <th>Completed Date</th>
            <th>Report</th>
        </tr>
    </thead>
    <tbody>
        <?php if(!empty($listData)) { ?>
            <?php foreach($listData as $row) { ?>
                <tr>
                    <td><?= htmlspecialchars($row->project_title, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?= htmlspecialchars($row->user_full_name, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?= !empty($row->allotted_date) ? date('d-m-Y', strtotime($row->allotted_date)) : '-'; ?></td>
                    <td><?= !empty($row->completed_date) ? date('d-m-Y', strtotime($row->completed_date)) : '<span style="color:red;">Not Completed</span>'; ?></td>
                    <td>
                        <?php if(!empty($row->report_file)) { ?>
                            <a href="<?= base_url('uploads/inspection_document/'.$row->report_file) ?>" target="_blank">View Report</a>
                        <?php } else { ?>
                            -
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="5" class="text-center">No records found</td>
            </tr>
        <?php } ?>
    </tbody>
</table>
