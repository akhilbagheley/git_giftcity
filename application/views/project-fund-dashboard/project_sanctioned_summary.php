<table id="projectsesanctionedSummaryTable" class="table-bordered table text-wrap-table task_table_list">
    <thead>
        <tr>
            <th>Sr. No.</th>

                <th>Department</th>
                <th>Agency</th>
                <th>Project</th>
                <th>Sanctioned Amount</th>
           
        </tr>
    </thead>

    <tbody>
<?php
if (!empty($sanctionedSummary)) {
    $i = 1;
    foreach ($sanctionedSummary as $row) {
?>
        <tr>
            <td data-title="Sr. No."><?= $i++; ?></td>

                <td data-title="Department"><?= $row->department_name; ?></td>
                <td data-title="Agency"><?= $row->agency_name; ?></td>
                <td data-title="Project"><?= $row->project_title; ?></td>

            <td data-title="Sanctioned Amount">
                <?php  if (!empty($row->sanctioned_amount && $row->sanctioned_amount > 0)) { ?>
                    <b><?= moneyFormatIndia($row->sanctioned_amount) ?></b>
                    <span class="amount-text-name"><?= numberToIndianWords($row->sanctioned_amount) ?></span>
                <?php } else { ?>
                    -
                <?php } ?>
            </td>

          

        </tr>
<?php
    }
}
?>
</tbody>
</table>
