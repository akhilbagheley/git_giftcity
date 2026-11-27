<?php if (!empty($remarks)) { ?>
    <ul class="remark-list custom_scrollbar">
        <?php $i = 1;
        foreach ($remarks as $row) { ?>
            <li class="remark-card">
                <div class="remark-header">
                    <span class="remark-id"><?= $i++ ?></span>
                    <span class="remark-date"><?= date('d-m-Y H:i', strtotime($row->created_date)) ?></span>
                </div>
                <div class="remark-body">
                    <?= nl2br(htmlspecialchars($row->project_remark)) ?>
                </div>
                <div class="remark-footer">
                    <span class="created-by"><b>Created By</b>: <?= $row->user_full_name ?></span>
                </div>
            </li>
        <?php } ?>
    </ul>
    <!-- <table class="table table-bordered remark_table_data">
        <thead>
            <tr>
                <th>#</th>
                <th>Remark</th>
                <th>Created By</th>
                <th>Created Date</th>
            </tr>
        </thead>
        <tbody>
            <//?php $i = 1;
            foreach ($remarks as $row) { ?>
                <tr>
                    <td data-title="Action"><//?= $i++ ?></td>
                    <td data-title="Remark"><//?= nl2br(htmlspecialchars($row->project_remark)) ?></td>
                    <td data-title="Created By"><//?= $row->user_full_name ?></td>
                    <td data-title="Created Date"><//?= date('d-m-Y H:i', strtotime($row->created_date)) ?></td>
                </tr>
            <//?php } ?>
        </tbody>
    </table>  -->
<?php } else { ?>
    <p>No remarks found for this project.</p>
<?php } ?>