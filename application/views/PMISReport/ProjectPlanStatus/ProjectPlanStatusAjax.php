 <button type="button" id="btnReset" class="btn btn-secondary exportPDF">Export PDF</button>
 <table id="agency" class="datatable table table-striped table-bordered task_table_list">
                                <thead>
                                    <tr>
                                        <th width="6%" class="text-center"><?= $this->lang->line('s_no'); ?>.</th>
                                        <!-- <th>District Name(s)</th> -->
                                        <th class="text-left" width="20%">Department Name</th>
                                        <th class="text-left" width="20%">Agency Name</th>
                                        <th width="">Project Name</th>
                                        <th width="">Work Order Date</th>
                                        <th width="">Agreement Date</th>
                                        <th width="">Is Project Plan Created?</th>
                                        <th width="">Total Task</th>
                                        <th width="">Total Activity</th>
                                        <th width="">No. of Activities not started</th>
                                        <th width=""> No. of Activities in progress</th>
                                        <th width=""> No. of Activities Completed</th>

                                        <th width=""> Actual Physical Progress</th>
                                        <th width="">Expected Physical Progress</th>
                                        <th width="">Planned End Date</th>
                                        <th width="">Expected End Date</th>

                                        <th width="">Task/subtask Without Activity</th>


                                        <th width="">Progress Updated On</th>
                                        <th class="text-center">Is Plan Verified?</th>
                                        <th class="text-center" width="13%">Plan Verification Date / Time</th>
                                    </tr>
                                </thead>
                                <tbody id="ajax_list">
                                    <?php

                                    if (isset($dataList) && !empty($dataList)) {
                                        $i = 1;
                                        foreach ($dataList as $user) { ?>
                                            <tr class="text-left ">
                                                <td class="text-center"><?= $i ?> </td>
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
                                                <!-- <td class="text-left"><?= $user->districtNames ?> </td> -->
                                                <td class="text-left"><?= getAgencyNameById($user->project_department_id); ?></td>
                                                <td class="text-left"><?= $user->agency_name ?></td>
                                                <td width="15%" class="text-center"><?= $user->project_title ?></td>
                                                <td class="text-center"><?= ($user->work_order_issued_date != '' && $user->work_order_issued_date != '1970-01-01' && $user->work_order_issued_date != '0000-00-00') ? date('d-m-Y', strtotime($user->work_order_issued_date)) : '' ?></td>

                                                <td class="text-center"><?= ($user->agreement_date != '' && $user->agreement_date != '1970-01-01' && $user->agreement_date != '0000-00-00') ? date('d-m-Y', strtotime($user->agreement_date)) : '' ?></td>
                                                <td class="text-center"><?= $user->is_plan_ready ?></td>
                                                <td class="text-center"><?= $user->totalTask ?></td>
                                                <td class="text-center"><?= $user->totalActivity ?></td>
                                                <td class="text-center"><?= !empty($user->notstarted) ? $user->notstarted : 0 ?></td>
                                                <td class="text-center"><?= !empty($user->inprogress) ? $user->inprogress : 0 ?></td>
                                                <td class="text-center"><?= !empty($user->completed) ? $user->completed : 0 ?></td>


                                                <td width=""><?= ($user->physical_progress != '' && $user->physical_progress > 0) ? $user->physical_progress : '' ?></td>

                                                <td width=""><?= ($user->requiredPhysicalPercentage != '' && $user->requiredPhysicalPercentage > 0) ? $user->requiredPhysicalPercentage : '' ?></td>

                                                <td width=""><?= ($user->project_completion_date != '' && $user->project_completion_date != '0000-00-00') ? date('d-m-Y', strtotime($user->project_completion_date)) : '' ?></td>

                                                <td width=""><?= ($user->calculated_expectedEndDateValue != '' && $user->calculated_expectedEndDateValue != '0000-00-00') ? date('d-m-Y', strtotime($user->calculated_expectedEndDateValue)) : '' ?></td>

                                                <?php
                                                $planDetails = getProjectPlanTaskValidDetails($user->project_id);
                                                $invalidTaskDetails = '';
                                                if (!empty($planDetails) && !empty($planDetails['invalid_tasks'])) {
                                                    $invalidTaskDetails = count($planDetails['invalid_tasks']);
                                                }
                                                ?>
                                                <td class="text-center"><?= $invalidTaskDetails ?></td>








                                                <td class="text-center"><?= $user->lastProgressUpdated ?></td>
                                                <td class="text-center"><?= $user->is_plan_verified ?></td>
                                                <td class="text-center"><?= $user->plan_verified_date ?></td>
                                            </tr>
                                    <?php $i++;
                                        }
                                    } ?>
                                </tbody>
                            </table>