<table id="sanctionedTable" class="table-bordered table task_table_list">

    <thead>
        <tr>
            <th>Sr. No.</th>

            <?php if ($reportType === 'Department') { ?>

                <th>Department</th>

            <?php } elseif ($reportType === 'Agency') { ?>

                <th>Department</th>
                <th>Agency</th>

            <?php } else { // Project ?>

                <th>Department</th>
                <th>Agency</th>
                <th>Project</th>

            <?php } ?>

            <th>No. of Projects</th>
            <th>Sanctioned Amount</th>
        </tr>
    </thead>

    <tbody>

        <?php if (!empty($sanctionedSummary)) {

            $i = 1;

            foreach ($sanctionedSummary as $row) {
        ?>

            <tr>

                <!-- Sr. No. -->
                <td data-title="Sr. No.">
                    <?= $i++; ?>
                </td>


                <?php if ($reportType === 'Department') { ?>

                    <!-- Department -->
                    <td data-title="Department">
                        <?= htmlspecialchars($row->department_name ?? ''); ?>
                    </td>


                <?php } elseif ($reportType === 'Agency') { ?>

                    <!-- Department -->
                    <td data-title="Department">
                        <?= htmlspecialchars($row->department_name ?? ''); ?>
                    </td>

                    <!-- Agency -->
                    <td data-title="Agency">
                        <?= htmlspecialchars($row->agency_name ?? ''); ?>
                    </td>


                <?php } else { // Project ?>

                    <!-- Department -->
                    <td data-title="Department">
                        <?= htmlspecialchars($row->department_name ?? ''); ?>
                    </td>

                    <!-- Agency -->
                    <td data-title="Agency">
                        <?= htmlspecialchars($row->agency_name ?? ''); ?>
                    </td>

                    <!-- Project -->
                    <td data-title="Project">
                        <?= htmlspecialchars($row->project_title ?? ''); ?>
                    </td>

                <?php } ?>


                <!-- No. of Projects -->
                <td
                    data-title="No. of Projects"
                    style="cursor:pointer;color:#007bff;"
                    class="projectWisesanctionedSummary"
                    data-type="<?= htmlspecialchars($reportType ?? ''); ?>"
                    data-departmentId="<?= htmlspecialchars($row->project_department_id ?? ''); ?>"
                    data-agencyId="<?= htmlspecialchars($row->agency_id ?? ''); ?>"
                    data-projectId="<?= htmlspecialchars($row->project_id ?? ''); ?>"
                >
                    <b>
                        <?= $row->no_of_projects ?? 0; ?>
                    </b>
                </td>


                <!-- Sanctioned Amount -->
                <td data-title="Sanctioned Amount">
                    <b>
                        <?= number_format((float)($row->sanctioned_amount ?? 0), 2); ?>
                    </b>
                </td>

            </tr>

        <?php
            }

        }
        ?>

    </tbody>

</table>