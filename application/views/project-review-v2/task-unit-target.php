 <?php
    $project_id = 0;
    if (!empty($reviewData) && is_array($reviewData)) {
        foreach ($reviewData as $task) {
            $project_id = $task['project_id'];
        }
    }
    ?>
             <div class="activity-card-review bg-white">
                 <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar">
                     <table class="table  table-bordered mb-0">
                         <thead class="header-dark">
                             <tr>
                                 <th rowspan="2" style="width:250px;">
                                     <div>Task/Activity Name</div>
                                 </th>
                                 <th colspan="3" class="text-center">Overall</th>
                                 <th colspan="2" class="text-center">7 Days</th>
                                 <!-- <th colspan="3" class="text-center">Planned Progress</th>
                                 <th colspan="3" class="text-center">Actual Progress</th>
                                 <th colspan="2" class="text-center">Last 7 Days Progress (%)</th>
                                 <th colspan="2" class="text-center">Progress (%)</th> -->
                                 <th colspan="1" class="text-center">Last Updated On</th>
                             </tr>
                             <tr>
                                <!-- Overall -->
                                <th>Target</th>
                                <th>Expected</th>
                                <th>Achieved</th>

                                <!-- 7 Days -->
                                <th>Expected</th>
                                <th>Achieved</th>


                                 <!-- <th>Start Date</th>
                                 <th>End Date</th>
                                 <th>Days Required</th>
                                 <th>Start Date</th>
                                 <th>End Date</th>
                                 <th>Days Required/Taken</th>
                                 <th>Actual</th>
                                 <th>Expected</th>
                                 <th>Actual</th>
                                 <th>Expected</th> -->
                                 <th>Last Updated On</th>
                             </tr>
                         </thead>
                         <tbody>
                                <?php
                                    if (!empty($importantData) && is_array($importantData)) {
                                        foreach ($importantData as $task) {
                                            if (is_object($task)) $task = (array)$task;
                                            renderTaskTree($task, 0, 0, 1);
                                        }
                                    }
                                ?>
                         </tbody>
                     </table>
                 </div>
             </div>
 
 <?php
    function renderTaskTree(array $task, int $depth = 0, $subtask = 0, $important = 0){

        $timelines = $task['timelines'] ?? [];
        $activities = $task['activityList'] ?? [];
        $subtasks = $task['subtasks'] ?? [];
        $taskId = htmlspecialchars($task['project_task_id'] ?? '');
        $title  = htmlspecialchars($task['task_title'] ?? 'Untitled');

        $start = !empty($task['task_start_date']) ? date('d-m-Y', strtotime($task['task_start_date'])) : '';

        $end = !empty($task['task_end_date']) ? date('d-m-Y', strtotime($task['task_end_date'])) : '';

        if ($start != '' && $start != '1970-01-01' && $end != '' && $end != '1970-01-01') {
            $taskDaysRequired = pp_days_between_num($start, $end);
        } else {
            $taskDaysRequired = '';
        }

        $actual_start = !empty($task['task_start_date']) ? htmlspecialchars(date('d-m-Y', strtotime($task['task_start_date'])))
            : '';

        $actual_end = !empty($task['task_end_date']) ? htmlspecialchars(date('d-m-Y', strtotime($task['task_end_date'])))
            : '';

        $task_actual_start = getActualStartDateofTaskAndActivity($taskId, 'TASK');
        $completed_on = (
            empty($task['task_completed_on']) ||
            $task['task_completed_on'] === '0000-00-00' ||
            $task['task_completed_on'] === '1970-01-01'
        ) ? '' : htmlspecialchars(date('d-m-Y', strtotime($task['task_completed_on'])));


        if ($task_actual_start && $task_actual_start != '1970-01-01' && $task_actual_start > $start && $start != '' && $start != '1970-01-01') {
            $delayStart = 'style="background-color:#ff3b30;color:#ffffff;" ';
        } else if ($task_actual_start && $task_actual_start != '1970-01-01' && $task_actual_start <= $start && $start != '' && $start != '1970-01-01') {
            $delayStart = 'style="background-color:#70d270ba;color:#101010;" ';
        } else {
            $delayStart = '';
        }


        if ($task_actual_start != '' && $task_actual_start != '1970-01-01' && $completed_on != '' && $completed_on != '1970-01-01') {
            $taskDaysTekan = pp_days_between_num($task_actual_start, $completed_on);
        } else {
            $taskDaysTekan = '';
        }

        $progress = htmlspecialchars($timelines['actualProgress'] ?? ($task['activity_progress'] ?? ''));
        $requiredPercentage = htmlspecialchars($timelines['requiredPercentage'] ?? ($task['requiredPercentage'] ?? ''));
        if ($progress < $requiredPercentage) {
            $Taskstyle = 'style="background-color:#ff3b30;color:#ffffff;"';
        } else if ($progress > $requiredPercentage) {
            $Taskstyle = 'style="background-color:#70d270ba;color:#101010;"';
        } else {
            $Taskstyle = '';
        }

        $progress = number_format($progress, 2);
        $requiredPercentage = number_format($requiredPercentage, 2);

        $indent = str_repeat('&nbsp;', max(0, $depth));

        $titleCell = $indent . $title;

        $task7daysbefore = getTask7DaysBeforeData($task['project_task_id']);
        
        $oldProgress  = isset($task7daysbefore->task_physical_progress)
            ? (float)$task7daysbefore->task_physical_progress
            : 0;

        $oldRequired  = isset($task7daysbefore->task_requiredPhysicalPercentage)
            ? (float)$task7daysbefore->task_requiredPhysicalPercentage
            : 0;

        $progressDiff = (float)$progress - $oldProgress;
        $requiredDiff = (float)$requiredPercentage - $oldRequired;

        if ($progressDiff < $requiredDiff) {
            $Taskstyle7Days = 'style="background-color:#ff3b30;color:#ffffff;"';
        } else if ($progressDiff > $requiredDiff) {
            $Taskstyle7Days = 'style="background-color:#70d270ba;color:#101010;"';
        } else {
            $Taskstyle7Days = '';
        }


        $projectTaskTarget = htmlspecialchars($timelines['task_target'] ?? ($task['task_target'] ?? ''));
        $projectTaskUnit = htmlspecialchars($timelines['task_unit_of_measurement'] ?? ($task['task_unit_of_measurement'] ?? ''));


        // Ensure variables are treated as numbers and default to 0 if empty
        $projectTaskTarget = $projectTaskTarget ?? 0;
        $requiredPercentage = $requiredPercentage ?? 0;

        // Calculate only Over All Expected
            if (!empty($projectTaskTarget) && !empty($requiredPercentage)) {
                $overAllExpected = number_format(($projectTaskTarget * $requiredPercentage) / 100, 2);
            } else {
                $overAllExpected = "0.00";
            }

            // Calculate only Over All Achieved
            if (!empty($projectTaskTarget) && !empty($progress)) {
                $overAllAchieved = number_format(($projectTaskTarget * $progress) / 100, 2);
            } else {
                $overAllAchieved = "0.00";
            }

            // Calculate only 7 Days Expected
            if (!empty($projectTaskTarget) && !empty($requiredDiff)) {
                $sevenDaysExpected = number_format(($projectTaskTarget * $requiredDiff) / 100, 2);
            } else {
                $sevenDaysExpected = "0.00";
            }

            // Calculate only 7 Days Achieved
            if (!empty($projectTaskTarget) && !empty($progressDiff)) {
                $sevenDaysAchieved = number_format(($projectTaskTarget * $progressDiff) / 100, 2);
            } else {
                $sevenDaysAchieved = "0.00";
            }

        if (!empty($projectTaskUnit)) {
            $projectTaskUnit = "(" . $projectTaskUnit . ")";
        }

        if ($subtask == 1) {
            $suntaskStyle = 'sub-task-row';
        } else {
            $suntaskStyle = 'task-row';
        }
        if($important==1){
            $onclickfuncton = "onclick='toggleTaskActivity(".$task['project_task_id'].")'";
        }else{
            $onclickfuncton = "";
        }

        echo "<tr class=' {$suntaskStyle} depth-{$depth}   task-activity-id-{$task['project_task_id']} ' $onclickfuncton >";
        echo "<td>{$titleCell}</td>";
        if ($important == 0) {
            echo "<td></td>";
            echo "<td></td>";
            echo "<td></td>";
        }
        //---OverAll------
         echo "<td>{$projectTaskTarget}{$projectTaskUnit}</td>";
         echo "<td>{$overAllExpected}</td>";
         echo "<td>{$overAllAchieved}</td>";
         
          //---7 Days ------
         echo "<td>{$sevenDaysExpected}</td>";
         echo "<td>{$sevenDaysAchieved}</td>";

         /*

        echo "<td>{$start}</td>";
        echo "<td>{$end}</td>";
        echo "<td>{$taskDaysRequired}</td>";

        if ($task_actual_start != '' && $task_actual_start != '1970-01-01' && $task_actual_start != '0000-00-00') {
            $task_strt_dt = !empty($task_actual_start) ? htmlspecialchars(date('d-m-Y', strtotime($task_actual_start))) : '';
        } else {
            $task_strt_dt = '';
        }

        echo "<td {$delayStart}>{$task_strt_dt}</td>";
        echo "<td>{$completed_on}</td>";
        echo "<td>{$taskDaysTekan}</td>";

        
        echo "<td { $Taskstyle7Days}>" . number_format($progressDiff, 2) . "</td>";
        echo "<td >" . number_format($requiredDiff, 2) . "</td>";

        echo "<td {$Taskstyle}>{$progress}</td>";
        echo "<td>{$requiredPercentage}</td>";
        */

        $lastUdatedDate = showCreatedOrUpdatedDate($task['created_on'], $task['updated_on']);
        echo "<td>{$lastUdatedDate}</td>";
        echo "</tr>\n";

        if($important==1){
            if (!empty($activities) && is_array($activities)) {
                echo '<tr class="accordion-row">
                        <td colspan="12" style="padding:0;">
                            <div class="accordion-content" id="task-activity-'.$task['project_task_id'].'"> 
                             <table  class="table table-striped table-bordered mb-0">
                                    <thead class="header-dark">';
                                        echo ' <tr> ';
                                        echo '<th rowspan="2" style="width:250px;">Task/Activity Name</th>';
                                        /* <th colspan="3" class="text-center">Performance Indicator</th>
                                            <th colspan="3" class="text-center">Planned Progress</th>
                                            <th colspan="3" class="text-center">Actual Progress</th>
                                        */
                                        echo '<th colspan="3" class="text-center">Overall</th>
                                              <th colspan="2" class="text-center">7 Days</th>
                                              <th rowspan="2">Last Updated On</th>
                                        </tr>';
                                        echo '<tr>';
                                              /*  <th>Unit</th>
                                                <th>Target</th>
                                                <th>Achieved</th>

                                                <th>Start Date</th>
                                                <th>End Date</th>
                                                <th>Days Required</th>
                                                <th>Start Date</th>
                                                <th>End Date</th>
                                                <th>Days Taken</th>
                                            */
                                             echo '<th>Target</th>
                                                <th>Actual</th>
                                                <th>Expected</th>
                                                <th>Actual</th>
                                                <th>Expected</th>
                                        </tr>
                                    </thead>
                                    <tbody>';
                                    foreach ($activities as $act) {
                                    
                                            if (is_object($act)) $act = (array)$act;

                                            $aId = htmlspecialchars($act['project_task_activity_id'] ?? '');
                                            $aTitle = htmlspecialchars($act['activity_title'] ?? 'Activity');

                                            $aStart = !empty($act['activity_start_date'])
                                                ? htmlspecialchars(date('d-m-Y', strtotime($act['activity_start_date'])))
                                                : '';

                                            $aEnd = !empty($act['activity_end_date'])
                                                ? htmlspecialchars(date('d-m-Y', strtotime($act['activity_end_date'])))
                                                : '';

                                            if ($aStart != '' && $aStart != '1970-01-01' && $aEnd != '' && $aEnd != '1970-01-01') {
                                                $daysRequired = pp_days_between_num($aStart, $aEnd);
                                            } else {
                                                $daysRequired = '';
                                            }

                                            $aProgress = htmlspecialchars($act['activity_progress'] ?? $act['activity_progress'] ?? '');

                                            $actualStart = (
                                                empty($act['actual_start_date']) ||
                                                $act['actual_start_date'] === '0000-00-00' ||
                                                $act['actual_start_date'] === '1970-01-01'
                                            ) ? '' : htmlspecialchars(date('d-m-Y', strtotime($act['actual_start_date'])));

                                            $actualEnd = (
                                                empty($act['activity_completed_on']) ||
                                                $act['activity_completed_on'] === '0000-00-00' ||
                                                $act['activity_completed_on'] === '1970-01-01'
                                            ) ? '' : htmlspecialchars(date('d-m-Y', strtotime($act['activity_completed_on'])));

                                            if ($actualStart != '' && $actualStart != '01-01-1970' && $actualEnd != '' && $actualEnd != '01-01-1970') {
                                                $daysTaken = pp_days_between_num($actualStart, $actualEnd);
                                            } else {
                                                $daysTaken = '';
                                            }

                                            $unit_of_measurement = htmlspecialchars($act['unit_of_measurement'] ?? $act['unit_of_measurement'] ?? '');
                                            $target_value = htmlspecialchars($act['target_value'] ?? $act['target_value'] ?? '');

                                            $achieved = achieved_from_progress($aProgress, $target_value, 2);

                                            $arequiredPercentage = htmlspecialchars($act['requiredPercentage'] ?? $act['activity_progress'] ?? '');


                                            if ($actualStart != '' && $actualStart != '1970-01-01' && $actualStart > $aStart && $aStart != '' && $aStart != '1970-01-01') {
                                                $activitydelayStart = 'style="background-color:#ff3b30;color:#ffffff;"';
                                            } else if ($actualStart != '' && $actualStart != '1970-01-01' && $actualStart <= $aStart && $aStart != '' && $aStart != '1970-01-01') {
                                                $activitydelayStart = 'style="background-color:#70d270ba;color:#101010;" ';
                                            } else {
                                                $activitydelayStart = '';
                                            }

                                            $aProgress = number_format($aProgress, 2);
                                            $arequiredPercentage = number_format($arequiredPercentage, 2);

                                            if ($aProgress < $arequiredPercentage) {
                                                $activityStyle = 'style="background-color:#ff3b30; color:#fff;"';
                                            } else if ($aProgress > $arequiredPercentage) {
                                                $activityStyle = 'style="background-color:#70d270ba;color:#101010;"';
                                            } else {
                                                $activityStyle = '';
                                            }

                                            $aTitleCell =  $aTitle;
                                            echo "<tr class='activity-row depth-" . ($depth + 1) . " activity-id-{$aId}'>";
                                            echo "<td>{$aTitleCell}</td>";
                                            echo "<td>{$unit_of_measurement}</td>";
                                            
                                             /*    echo "<td>{$unit_of_measurement}</td>";
                                                    echo "<td>{$achieved}</td>";
                                            
                                            

                                            echo "<td >{$aStart}</td>";
                                            echo "<td>{$aEnd} </td>";
                                            echo "<td>{$daysRequired}</td>";
                                            if ($actualStart != '' && $actualStart != '1970-01-01' && $actualStart != '0000-00-00') {
                                                $act_act_strt_dt = $actualStart;
                                            } else {
                                                $act_act_strt_dt = '';
                                            }

                                            echo "<td {$activitydelayStart}>{$act_act_strt_dt}</td>";
                                            echo "<td>{$actualEnd}</td>";
                                            echo "<td>{$daysTaken}</td>";
                                            */


                                            $activity7daysbefore = getActivity7DaysBeforeData($aId);


                                            $oldProgress  = isset($activity7daysbefore->activity_physical_progress)
                                                ? (float)$activity7daysbefore->activity_physical_progress
                                                : 0;

                                            $oldRequired  = isset($activity7daysbefore->activity_requiredPhysicalPercentage)
                                                ? (float)$activity7daysbefore->activity_requiredPhysicalPercentage
                                                : 0;


                                            $progressDiff = (float)$aProgress - $oldProgress;
                                            $requiredDiff = (float)$arequiredPercentage - $oldRequired;

                                            if ($progressDiff < $requiredDiff) {
                                                $Taskstyle7Days = 'style="background-color:#ff3b30;color:#ffffff;"';
                                            } else if ($progressDiff > $requiredDiff) {
                                                $Taskstyle7Days = 'style="background-color:#70d270ba;color:#101010;"';
                                            } else {
                                                $Taskstyle7Days = '';

                                            }

                                               //=============Over All======================
                                                echo "<td {$activityStyle}>{$aProgress}</td>";
                                                echo "<td>{$arequiredPercentage}</td>";
                                               //=============Over All======================
                                                echo "<td {$Taskstyle7Days}>" . number_format($progressDiff, 2) . "</td>";
                                                echo "<td > " . number_format($requiredDiff, 2) . "</td>";                                          

                                            $lastUdatedDate = showCreatedOrUpdatedDate($act['created_on'], $act['updated_on']);
                                            echo "<td>{$lastUdatedDate}</td>";
                                            echo "</tr>\n";                    
                                                                  
                                    }
                                    echo '</tbody>
                                </table>  
                            </div>
                        </td>
                    </tr>';
            }

            if (!empty($subtasks) && is_array($subtasks)) {
            echo    '<tr class="accordion-row">
                            <td colspan="12" style="padding:0;">
                                <div class="accordion-content" id="task-activity-'.$task['project_task_id'].'">
                                    <table table class="table-striped table-bordered mb-0">
                                        <thead class="header-dark">
                                            <tr>
                                                <th rowspan="2" style="width:250px;">Task/Activity Name</th>
                                                <th colspan="3" class="text-center">Planned Progress</th>
                                                <th colspan="3" class="text-center">Actual Progress</th>
                                                <th colspan="2" class="text-center">Last 7 Days Progress (%)</th>
                                                <th colspan="2" class="text-center">Progress (%)</th>
                                                <th rowspan="2">Last Updated On</th>
                                            </tr>
                                            <tr>
                                                <th>Start Date</th>
                                                <th>End Date</th>
                                                <th>Days Required</th>
                                                <th>Start Date</th>
                                                <th>End Date</th>
                                                <th>Days Taken</th>
                                                <th>Actual</th>
                                                <th>Expected</th>
                                                <th>Actual</th>
                                                <th>Expected</th>
                                            </tr>
                                        </thead>
                                        <tbody>';
                            foreach ($subtasks as $sub) {
                                if (is_object($sub)) $sub = (array)$sub;
                                
                                    renderTaskTree($sub, $depth + 1, 1, 1);
                                                
                            }
                            echo '</tbody>
                                </table>
                            </div>
                        </td>
                    </tr>';
            }
        }else{

            if (!empty($activities) && is_array($activities)) {
                foreach ($activities as $act) {

                    if (is_object($act)) $act = (array)$act;

                    $aId = htmlspecialchars($act['project_task_activity_id'] ?? '');
                    $aTitle = htmlspecialchars($act['activity_title'] ?? 'Activity');

                    $aStart = !empty($act['activity_start_date'])
                        ? htmlspecialchars(date('d-m-Y', strtotime($act['activity_start_date'])))
                        : '';

                    $aEnd = !empty($act['activity_end_date'])
                        ? htmlspecialchars(date('d-m-Y', strtotime($act['activity_end_date'])))
                        : '';

                    if ($aStart != '' && $aStart != '1970-01-01' && $aEnd != '' && $aEnd != '1970-01-01') {
                        $daysRequired = pp_days_between_num($aStart, $aEnd);
                    } else {
                        $daysRequired = '';
                    }

                    $aProgress = htmlspecialchars($act['activity_progress'] ?? $act['activity_progress'] ?? '');

                    $actualStart = (
                        empty($act['actual_start_date']) ||
                        $act['actual_start_date'] === '0000-00-00' ||
                        $act['actual_start_date'] === '1970-01-01'
                    ) ? '' : htmlspecialchars(date('d-m-Y', strtotime($act['actual_start_date'])));

                    $actualEnd = (
                        empty($act['activity_completed_on']) ||
                        $act['activity_completed_on'] === '0000-00-00' ||
                        $act['activity_completed_on'] === '1970-01-01'
                    ) ? '' : htmlspecialchars(date('d-m-Y', strtotime($act['activity_completed_on'])));

                    if ($actualStart != '' && $actualStart != '01-01-1970' && $actualEnd != '' && $actualEnd != '01-01-1970') {
                        $daysTaken = pp_days_between_num($actualStart, $actualEnd);
                    } else {
                        $daysTaken = '';
                    }

                    $unit_of_measurement = htmlspecialchars($act['unit_of_measurement'] ?? $act['unit_of_measurement'] ?? '');
                    $target_value = htmlspecialchars($act['target_value'] ?? $act['target_value'] ?? '');

                    $achieved = achieved_from_progress($aProgress, $target_value, 2);

                    $arequiredPercentage = htmlspecialchars($act['requiredPercentage'] ?? $act['activity_progress'] ?? '');


                    if ($actualStart != '' && $actualStart != '1970-01-01' && $actualStart > $aStart && $aStart != '' && $aStart != '1970-01-01') {
                        $activitydelayStart = 'style="background-color:#ff3b30;color:#ffffff;"';
                    } else if ($actualStart != '' && $actualStart != '1970-01-01' && $actualStart <= $aStart && $aStart != '' && $aStart != '1970-01-01') {
                        $activitydelayStart = 'style="background-color:#70d270ba;color:#101010;" ';
                    } else {
                        $activitydelayStart = '';
                    }

                    $aProgress = number_format($aProgress, 2);
                    $arequiredPercentage = number_format($arequiredPercentage, 2);

                    if ($aProgress < $arequiredPercentage) {
                        $activityStyle = 'style="background-color:#ff3b30; color:#fff;"';
                    } else if ($aProgress > $arequiredPercentage) {
                        $activityStyle = 'style="background-color:#70d270ba;color:#101010;"';
                    } else {
                        $activityStyle = '';
                    }

                    $aTitleCell =  $aTitle;
                    echo "<tr class='activity-row depth-" . ($depth + 1) . " activity-id-{$aId}'>";
                    echo "<td>{$aTitleCell}</td>";
                    if ($important == 0) {
                        echo "<td>{$unit_of_measurement}</td>";
                        echo "<td>{$target_value}</td>";
                        echo "<td>{$achieved}</td>";
                    }

                    echo "<td >{$aStart}</td>";
                    echo "<td>{$aEnd}</td>";
                    echo "<td>{$daysRequired}</td>";
                    if ($actualStart != '' && $actualStart != '1970-01-01' && $actualStart != '0000-00-00') {
                        $act_act_strt_dt = $actualStart;
                    } else {
                        $act_act_strt_dt = '';
                    }

                    echo "<td {$activitydelayStart}>{$act_act_strt_dt}</td>";
                    echo "<td>{$actualEnd}</td>";
                    echo "<td>{$daysTaken}</td>";


                    $activity7daysbefore = getActivity7DaysBeforeData($aId);


                    $oldProgress  = isset($activity7daysbefore->activity_physical_progress)
                        ? (float)$activity7daysbefore->activity_physical_progress
                        : 0;

                    $oldRequired  = isset($activity7daysbefore->activity_requiredPhysicalPercentage)
                        ? (float)$activity7daysbefore->activity_requiredPhysicalPercentage
                        : 0;


                    $progressDiff = (float)$aProgress - $oldProgress;
                    $requiredDiff = (float)$arequiredPercentage - $oldRequired;

                    if ($progressDiff < $requiredDiff) {
                        $Taskstyle7Days = 'style="background-color:#ff3b30;color:#ffffff;"';
                    } else if ($progressDiff > $requiredDiff) {
                        $Taskstyle7Days = 'style="background-color:#70d270ba;color:#101010;"';
                    } else {
                        $Taskstyle7Days = '';
                    }

                    echo "<td {$Taskstyle7Days}>" . number_format($progressDiff, 2) . "</td>";
                    echo "<td > " . number_format($requiredDiff, 2) . "</td>";



                    echo "<td {$activityStyle}>{$aProgress}</td>";
                    echo "<td>{$arequiredPercentage}</td>";

                    $lastUdatedDate = showCreatedOrUpdatedDate($act['created_on'], $act['updated_on']);
                    echo "<td>{$lastUdatedDate}</td>";

                    echo "</tr>\n";
                }
                return;
            }

            if (!empty($subtasks) && is_array($subtasks)) {
                foreach ($subtasks as $sub) {
                    if (is_object($sub)) $sub = (array)$sub;
                    renderTaskTree($sub, $depth + 1, 1, $important);
                }
            }
        }

    }
    function achieved_from_progress($progressPercent, $target, $decimals = 2)
    {
        $p = floatval(str_replace('%', '', (string)$progressPercent));
        $p = max(0, min(100, $p));
        $achieved = ($p / 100.0) * floatval($target);
        return round($achieved, $decimals);
    }
    function pp_days_between_num($a, $b)
    {
        if (empty($a) || empty($b)) return '';
        $da = strtotime($a);
        $db = strtotime($b);
        if (!$da || !$db) return '';
        return max(1, (int)floor(($db - $da) / 86400) + 1);
    }
    ?>