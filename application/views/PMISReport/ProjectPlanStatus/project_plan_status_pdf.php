<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: noto;
            font-size: 9px;
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th,
        table td {
            border: 1px solid #2b3266;
            padding: 4px;
            vertical-align: top;
        }

        th {
            background: #d9d9d9;
            text-align: center;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .text-left {
            text-align: left;
        }
    </style>
</head>

<body>

    <h2>Project Plan Status Report</h2>

    <table>

        <thead>
            <tr>
                <th><?= $this->lang->line('s_no'); ?>.</th>
                <th>District Name(s)</th>
                <th>Department Name</th>
                <th>Agency Name</th>
                <th>Project Name</th>
                <th>Work Order Date</th>
                <th>Agreement Date</th>
                <th>Is Project Plan Created?</th>
                <th>Total Task</th>
                <th>Total Activity</th>
                <th>No. of Activities not started</th>
                <th> No. of Activities in progress</th>
                <th> No. of Activities Completed</th>

                <th> Actual Physical Progress</th>
                <th>Expected Physical Progress</th>
                <th>Planned End Date</th>
                <th>Expected End Date</th>

                <th>Task/subtask Without Activity</th>


                <th>Progress Updated On</th>
                <th>Is Plan Verified?</th>
                <th>Plan Verification Date / Time</th>
            </tr>
        </thead>
        <tbody>
            <?php

            if (isset($dataList) && !empty($dataList)) {
                $i = 1;
                foreach ($dataList as $user) { ?>
                    <tr>
                        <td><?= $i ?> </td>
                        <?php $user->districtNames = '';
                        $getDistrictIDS = (!empty($user->project_districts_id) && $user->project_districts_id != '') ? explode(",", $user->project_districts_id) : [];
                        if (!empty($getDistrictIDS) && count($getDistrictIDS) > 0) {
                            foreach ($getDistrictIDS as $dkey => $district) {
                                if ($dkey == 0) {
                                    $user->districtNames .= getDistrictName($district);
                                } else {
                                    $user->districtNames .= ", " . getDistrictName($district);
                                }
                            }
                        } ?>
                        <td><?= $user->districtNames ?> </td>
                        <td><?= getAgencyNameById($user->project_department_id); ?></td>
                        <td><?= $user->agency_name ?></td>
                        <td><?= $user->project_title ?></td>
                        <td><?= ($user->work_order_issued_date != '' && $user->work_order_issued_date != '1970-01-01' && $user->work_order_issued_date != '0000-00-00') ? date('d-m-Y', strtotime($user->work_order_issued_date)) : '' ?></td>

                        <td><?= ($user->agreement_date != '' && $user->agreement_date != '1970-01-01' && $user->agreement_date != '0000-00-00') ? date('d-m-Y', strtotime($user->agreement_date)) : '' ?></td>
                        <td><?= $user->is_plan_ready ?></td>
                        <td><?= $user->totalTask ?></td>
                        <td><?= $user->totalActivity ?></td>
                        <td><?= !empty($user->notstarted) ? $user->notstarted : 0 ?></td>
                        <td><?= !empty($user->inprogress) ? $user->inprogress : 0 ?></td>
                        <td><?= !empty($user->completed) ? $user->completed : 0 ?></td>


                        <td><?= ($user->physical_progress != '' && $user->physical_progress > 0) ? $user->physical_progress : '' ?></td>

                        <td><?= ($user->requiredPhysicalPercentage != '' && $user->requiredPhysicalPercentage > 0) ? $user->requiredPhysicalPercentage : '' ?></td>

                        <td><?= ($user->project_completion_date != '' && $user->project_completion_date != '0000-00-00') ? date('d-m-Y', strtotime($user->project_completion_date)) : '' ?></td>

                        <td><?= ($user->calculated_expectedEndDateValue != '' && $user->calculated_expectedEndDateValue != '0000-00-00') ? date('d-m-Y', strtotime($user->calculated_expectedEndDateValue)) : '' ?></td>

                        <?php
                        $planDetails = getProjectPlanTaskValidDetails($user->project_id);
                        $invalidTaskDetails = '';
                        if (!empty($planDetails) && !empty($planDetails['invalid_tasks'])) {
                            $invalidTaskDetails = count($planDetails['invalid_tasks']);
                        }
                        ?>
                        <td><?= $invalidTaskDetails ?></td>
                        <td><?= $user->lastProgressUpdated ?></td>
                        <td><?= $user->is_plan_verified ?></td>
                        <td><?= $user->plan_verified_date ?></td>
                    </tr>
                    <?php $i++;
                        }
                    } ?>

        </tbody>

    </table>

</body>

</html>