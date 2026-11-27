<?php if (!empty($manpower_list)) : ?>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Date</th>
                <th>Manpower</th>
                <th>Machinery</th>
                <th>Remark</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($manpower_list as $row): ?>
                <tr>
                    <td><?= date('d-m-Y', strtotime($row->manpower_machinery_date)) ?></td>
                    <td><?= $row->no_of_manpower ?></td>
                    <td><?= $row->no_of_machinery ?></td>
                    <td><?= nl2br(htmlspecialchars($row->manpower_machinery_remark)) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No records found.</p>
<?php endif; ?>
