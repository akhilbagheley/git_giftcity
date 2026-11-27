<div class="table-responsive table-grid-view custom_scrollbar mobile-table-view">
    <table class="table table-bordered table-striped report-table departmentSectionTable">
        <thead>
            <tr>
                <th>S.No</th>
                <!-- <th>District</th> -->
                <th>Department</th>
                <th>Agency</th>
                <th>Project Name</th>
                <th>Work Order Issue</th>
                <th>Expected Physical Progress as per Project Plan</th>
                <th>Actual Physical Progress as per Project Plan</th>
                <th>Expected Completion Date</th>
                <th>Anticipate Completion Date (Current Progress)</th>
                <th>Delay in Days</th>

            </tr>
        </thead>

        <tbody>
            <?php $sno = 1;
            foreach ($projectProgress as $data): ?>
                <tr>
                    <td><?php echo $sno++; ?></td>
                    <!-- <td><?php echo $data->district; ?></td> -->
                    <td><?php echo $data->department; ?></td>
                    <td><?php echo $data->agency; ?></td>
                    <td><?php echo $data->project_title; ?></td>
                    <td><?php echo $data->work_order_issued_status; ?></td>

                    <td><?php echo ($data->target !== '' && $data->target !== null) ? number_format((float)$data->target, 2) : ''; ?></td>

                    <td style="<?php echo ($data->target !== '' && $data->target !== null && $data->actual !== '' && $data->actual !== null && $data->target > $data->actual) ? 'background-color:red;color:white;font-weight:bold;' : ''; ?>">
                        <?php echo ($data->actual !== '' && $data->actual !== null) ? number_format((float)$data->actual, 2) : ''; ?>
                    </td>

                    <td>
                        <?php echo $data->completionDate; ?>
                    </td>

                    <td style="<?php echo (!empty($data->completionDate) && !empty($data->expectedCompleteionDate) && strtotime($data->completionDate) < strtotime($data->expectedCompleteionDate)) ? 'background-color:red;color:white;font-weight:bold;' : ''; ?>">
                        <?php echo $data->expectedCompleteionDate; ?>
                    </td>

                    <td>
                        <?php echo (!empty($data->completionDate) && !empty($data->expectedCompleteionDate)) ? (new DateTime($data->completionDate))->diff(new DateTime($data->expectedCompleteionDate))->days . ' Days' : ''; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>