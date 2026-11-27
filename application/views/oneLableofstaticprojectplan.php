<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Project Plan Pdf</title>
  <link rel="stylesheet" type="text/css" href="<?= base_url('new_assets/css/new_dashboard_style.css'); ?>" />
  <style>
    body,
    html {
      font-size: 12px;
      margin: 0;
      padding: 0;
    }

    .no-border {
      border-left: none !important;
      border-right: none !important;
    }

    .project-plan-rp-body {
      padding: 10px;
    }

    .header-report-sec {
      text-align: center;
      margin-bottom: 15px;
      background-color: #ebebeb;
      padding: 10px;
    }

    .header-report-sec .project-title {
      font-size: 18px;
      margin: 0 0 5px;
      font-weight: 700;
    }

    .header-report-sec p {
      margin: 2px 0;
      font-size: 12px;
    }

    .project-title__name {
      font-weight: 700;
      color: #002989;
      margin-left: 4px;
    }

    /* Table */
    .task-table table {
      width: 100%;

      font-size: 12px;
    }

    .task-table th {
      background-color: #e0f2fb;
      color: #000000;
      font-weight: 700;
    }

    .task-table th,
    .task-table td {
      border: 1px solid #ccc;
      padding: 4px;
    }

    .task-row {
      background: #fafafa;
      font-weight: 500;
    }

    .activity-row {
      background: #fff;
    }

    /* Bars */
    .bar-container {
      position: relative;
      height: 18px;
      width: 100%;
    }

    .bar {
      position: absolute;
      height: 16px;
      border-radius: 4px;
      top: 1px;
      line-height: 16px;
      font-size: 10px;
      text-align: center;
      overflow: hidden;
      width: 100%;
    }

    .critical {
      background: #e53935;
      color: #fff;
    }

    .normal {
      background: #4fc3f7;
      color: #000;
    }

    .progress {
      background: #43a047;
      color: #fff;
    }

    /* Legend */
    .legend {
      /* margin-top: 10px; */
      font-size: 12px;
    }



    .legend span {
      display: inline-block;
      width: 18px;
      height: 10px;
      margin-right: 5px;
      vertical-align: middle;
    }

    .critical {
      background: #ff0000;
    }

    .normal {
      background: #87ceeb;
      color: #000;
    }

    .progress {
      background: #008000;
    }

    .legend {
      display: flex;
      gap: 20px;
      font-size: 12px;
      align-items: center;
      margin-bottom: 10px;
    }

    .legend-item {
      display: flex;
      align-items: center;
      gap: 6px;
      font-weight: 400;
    }

    .legend-box {
      width: 12px;
      height: 12px;
      border-radius: 2px;
      display: inline-block;
    }

    /* Status colors */
    .legend-item.delayed {
      color: #ffa3ac;
    }

    .legend-item.delayed .legend-box {
      background: #ffa3ac;
    }

    .legend-item.on-time {
      color: #86c1ff;
    }

    .legend-item.on-time .legend-box {
      background: #86c1ff;
    }

    .legend-item.completed {
      color: #d3ee67;
    }

    .legend-item.completed .legend-box {
      background: #d3ee67;
    }

    .legend-item.not-started {
      color: #c1c1c1;
    }

    .legend-item.not-started .legend-box {
      background: #c1c1c1;
    }


    .print-btn {
      text-align: center;
    }

    .task-row {
      background-color: #dcffde;
      color: #000000;
    }

    .task-th,
    .task__name,
    .activity-task {
      display: block;
      text-align: left;
      max-width: 250px;
      white-space: pre-line;
    }

    /* Print */
    @media print { 
  @page {
    size: A3 landscape;  
    margin: 6mm; 
  }
.print-btn,
  .navbar,
  .footer,
  .sidebar {
    display: none !important; /* hide UI parts */
  }
  body {
    font-size: 10px;
    margin: 0;
    padding: 0;
  }

  .print-btn {
    display: none !important;
  }

  .task-table,
  .bar-container {
    overflow: visible !important;
  }

  .task-table th,
  .task-table td {
    page-break-inside: avoid;
    padding: 4px 6px; 
  }

  .task-table {
    border-collapse: collapse;
    width: 100%;
  }

  .task-table th {
    font-size: 11px;
  }

  .task-table td {
    font-size: 10px;
  }
  .legend-box {
    -webkit-print-color-adjust: exact !important; 
    print-color-adjust: exact !important;        
    color-adjust: exact !important;              
    border: 1px solid #000; 
  }
  .task-row, .bar-container, .header-report-sec, .task-table th {
    -webkit-print-color-adjust: exact !important; 
    print-color-adjust: exact !important;        
    color-adjust: exact !important; 
}
 
}

  </style>
</head>

<body>
  <div class="header-report-sec">
    <h1 class="project-title"><span class="project-title__label">Name of the Project :</span><span
        class="project-title__name"><?= (isset($projectDetails) && !empty($projectDetails)) ? $projectDetails->project_title : '' ?></span></h1>
    <p><span class="project-title__label"><?= (isset($projectDetails) && !empty($projectDetails)) ? $projectDetails->project_details : '' ?></span><span class="project-title__name"></span></p>

    <?php
    $projCostCheck = 0;
    if (isset($projectDetails->mantri_sanctioned_amount) && $projectDetails->mantri_sanctioned_amount != '' && $projectDetails->mantri_sanctioned_amount > 0) {
      $projCostCheck = $projectDetails->mantri_sanctioned_amount;
    } else if (isset($projectDetails->cs_sanctioned_amount) && $projectDetails->cs_sanctioned_amount != '' && $projectDetails->cs_sanctioned_amount > 0) {
      $projCostCheck = $projectDetails->cs_sanctioned_amount;
    } else if (isset($projectDetails->proposed_tentative_cost) && $projectDetails->proposed_tentative_cost != '' && $projectDetails->proposed_tentative_cost > 0) {
      $projCostCheck = $projectDetails->proposed_tentative_cost;
    }
    ?>

    <p>Duration of Project: <span class="project-title__name"><?= ($projectDetails->pro_start_date != '' && $projectDetails->pro_start_date != '0000-00-00') ? date('d-m-Y', strtotime($projectDetails->pro_start_date)) : '' ?> To <?= ($projectDetails->pro_completion_date != '' && $projectDetails->pro_completion_date != '0000-00-00') ? date('d-m-Y', strtotime($projectDetails->pro_completion_date)) : '' ?></span> | Project cost: <span
        class="project-title__name"><?= convertToReadableFormatData($projCostCheck) ?></span></p>

    <p>Actual Progress: <span class="project-title__name"><?= ($projectDetails->actualProgress != '' && $projectDetails->actualProgress > 0) ? $projectDetails->actualProgress.'%' : '0' ?> </span> | Required Progress: <span
        class="project-title__name"><?= ($projectDetails->requiredPercentage != '' && $projectDetails->requiredPercentage > 0) ? $projectDetails->requiredPercentage.'%' : '0' ?> </span></p>
  </div>


  <div class="project-plan-rp-body">
    <div class="legend">
      <div class="legend-item delayed">
        <span class="legend-box"></span> Delayed
      </div>
      <div class="legend-item on-time">
        <span class="legend-box"></span> On-Time
      </div>
      <div class="legend-item completed">
        <span class="legend-box"></span> Completed
      </div>
      <div class="legend-item not-started">
        <span class="legend-box"></span> Not Started
      </div>
    </div>
    <div class="project-plan-container">
      <div class="task-table">
        <table id="taskTable" border="1" cellspacing="0" cellpadding="6"
          style="border-collapse: collapse; width:100%; text-align:center;">
          <thead>
            <tr>
              <th rowspan="2">ID</th>
              <th rowspan="2" style="width: 250px;">
                <div class="task-th">Task Name</div>
              </th>
              <th rowspan="2">Duration</th>
              <th rowspan="2">Start</th>
              <th rowspan="2">Finish</th>
              <th colspan="2">Progress (%)</th>
              <th colspan="4">2024</th>
              <th colspan="4">2025</th>
              <th colspan="4">2026</th>
              <th colspan="4">2027</th>
              <th colspan="4">2028</th>
            </tr>
            <tr>
              <th>Actual</th>
              <th>Expected</th>
              <th>Q1</th>
              <th>Q2</th>
              <th>Q3</th>
              <th>Q4</th>
              <th>Q1</th>
              <th>Q2</th>
              <th>Q3</th>
              <th>Q4</th>
              <th>Q1</th>
              <th>Q2</th>
              <th>Q3</th>
              <th>Q4</th>
              <th>Q1</th>
              <th>Q2</th>
              <th>Q3</th>
              <th>Q4</th>
              <th>Q1</th>
              <th>Q2</th>
              <th>Q3</th>
              <th>Q4</th>
            </tr>
          </thead>
          <tbody>
            <?php if (isset($projectData)  && !empty($projectData)) {
              foreach ($projectData as $tkey => $tasks) { 
                if(!empty($tasks['timelines'])){
                    $task = $tasks['timelines'];
                    $subtaskArrayData = $tasks['subtasks'];
                    if(empty($subtaskArrayData)){
                        $activityArrayData = $tasks['activityList'];
                    }
                    $tasktotalQuaters = 20;
                    $taskstartInQuater = getQuarterNumber($task['task_start_date']);
                    $taskendsInQuater = getQuarterNumber($task['task_end_date']);
                    $taskcoverd = ($taskendsInQuater - $taskstartInQuater) + 1;
            ?>
            
                <tr class="task-row" data-type="critical">
                  <td><?= $tkey + 1 ?></td>
                  <td><span class="task__name"><?= $task['name'] ?></span></td>
                  <td><?= getDaysBetween2Dates(date('Y-m-d', strtotime($task['task_start_date'])), date('Y-m-d', strtotime($task['task_end_date']))) . ' Days' ?></td>
                  <td><?= date('d-m-Y', strtotime($task['task_start_date'])) ?></td>
                  <td><?= date('d-m-Y', strtotime($task['task_end_date'])) ?></td>
                  <td><span class="progress-per"><?= $task['actualProgress'] ?>%</span></td>
                  <td><span class="progress-per"><?= $task['requiredPercentage'] ?>%</span></td>

                  <?php
                  $quaterRemaining = ($tasktotalQuaters - $taskcoverd) + 1;
                  $colspan = 'colspan="' . $taskcoverd . '"';
                  for ($i = 1; $i <= 20; $i++) {
                    if ($i == $taskstartInQuater) {

                      $colspan = $taskcoverd;
                      echo '<td colspan="' . $colspan . '" class=" no-border taskq' . $i . '" >
                                  <div class="bar-container">
                                    <div class="bar" style="background-color:' . $task['color'] . '">' . $task['actualProgress'] . '%</div>
                                  </div>
                                </td>';

                      $i = $taskendsInQuater;
                    } else {
                      echo '<td class="no-border taskq' . $i . '"></td>';
                    }
                  } ?>
                </tr>

                <?php if(!empty($subtaskArrayData)){
                    foreach($subtaskArrayData as $skey=>$task){
                        $activityArrayData = $task['activityList'];
                        $task = $task['timelines'];
                        $taskstartInQuater = getQuarterNumber($task['task_start_date']);
                        $taskendsInQuater = getQuarterNumber($task['task_end_date']);
                        $taskcoverd = ($taskendsInQuater - $taskstartInQuater) + 1;
                    ?>
                        <tr class="task-row" data-type="critical">
                        <td><?= ($tkey+1).'.'.($skey + 1) ?></td>
                        <td><span class="task__name"><?= $task['name'] ?></span></td>
                        <td><?= getDaysBetween2Dates(date('Y-m-d', strtotime($task['task_start_date'])), date('Y-m-d', strtotime($task['task_end_date']))) . ' Days' ?></td>
                        <td><?= date('d-m-Y', strtotime($task['task_start_date'])) ?></td>
                        <td><?= date('d-m-Y', strtotime($task['task_end_date'])) ?></td>
                        <td><span class="progress-per"><?= $task['actualProgress'] ?>%</span></td>
                        <td><span class="progress-per"><?= $task['requiredPercentage'] ?>%</span></td>

                        <?php
                        $quaterRemaining = ($tasktotalQuaters - $taskcoverd) + 1;
                        $colspan = 'colspan="' . $taskcoverd . '"';
                        for ($i = 1; $i <= 20; $i++) {
                            if ($i == $taskstartInQuater) {

                            $colspan = $taskcoverd;
                            echo '<td colspan="' . $colspan . '" class=" no-border taskq' . $i . '" >
                                        <div class="bar-container">
                                            <div class="bar" style="background-color:' . $task['color'] . '">' . $task['actualProgress'] . '%</div>
                                        </div>
                                        </td>';

                            $i = $taskendsInQuater;
                            } else {
                            echo '<td class="no-border taskq' . $i . '"></td>';
                            }
                        } ?>
                    </tr>
                    <?php 
                    if (!empty($activityArrayData) && count($activityArrayData) > 0) {
                    foreach ($activityArrayData as $akey => $activity) {
                        $totalQuaters = 20;
                        $startInQuater = getQuarterNumber($activity->activity_start_date);
                        $endsInQuater = getQuarterNumber($activity->activity_end_date);
                        $coverd = ($endsInQuater - $startInQuater) + 1;

                    ?>
                    <tr class="activity-row" data-type="critical">
                      <td><?= $tkey + 1 ?>.<?= $skey + 1 ?>.<?= $akey + 1 ?></td>
                      <td>
                        <div class="activity-task"><?= $activity->activity_title ?></div>
                      </td>
                      <td><?= getDaysBetween2Dates(date('Y-m-d', strtotime($activity->activity_start_date)), date('Y-m-d', strtotime($activity->activity_end_date))) . ' Days' ?></td>
                      <td><?= date('d-m-Y', strtotime($activity->activity_start_date)) ?></td>
                      <td><?= date('d-m-Y', strtotime($activity->activity_end_date)) ?></td>
                      <td><span class="progress-per"><?= $activity->activity_progress ?></span></td>
                      <td><span class="progress-per"><?= $activity->requiredPercentage ?></span></td>
                      <?php
                      $quaterRemaining = ($totalQuaters - $coverd) + 1;
                      $colspan = 'colspan="' . $coverd . '"';

                      for ($i = 1; $i <= 20; $i++) {
                        if ($i == $startInQuater) {
                          $colspan = $coverd;
                          echo '<td colspan="' . $colspan . '" class=" no-border taskq' . $i . '" >
                            <div class="bar-container">
                              <div class="bar" style="background-color:' . $activity->color . '">' . $activity->activity_progress . '%</div>
                            </div>
                          </td>';
                          $i = $endsInQuater;
                        } else {
                          echo '<td class="no-border taskq' . $i . '"></td>';
                        }
                      } ?>
                    </tr>
                <?php } }?>
                <?php } }else{
                    if (!empty($activityArrayData) && count($activityArrayData) > 0) {
                    foreach ($activityArrayData as $akey => $activity) {
                        $totalQuaters = 20;
                        $startInQuater = getQuarterNumber($activity->activity_start_date);
                        $endsInQuater = getQuarterNumber($activity->activity_end_date);
                        $coverd = ($endsInQuater - $startInQuater) + 1;
                    ?>
                    <tr class="activity-row" data-type="critical">
                      <td><?= $tkey + 1 ?>.<?= $akey + 1 ?></td>
                      <td>
                        <div class="activity-task"><?= $activity->activity_title ?></div>
                      </td>
                      <td><?= getDaysBetween2Dates(date('Y-m-d', strtotime($activity->activity_start_date)), date('Y-m-d', strtotime($activity->activity_end_date))) . ' Days' ?></td>
                      <td><?= date('d-m-Y', strtotime($activity->activity_start_date)) ?></td>
                      <td><?= date('d-m-Y', strtotime($activity->activity_end_date)) ?></td>
                      <td><span class="progress-per"><?= $activity->activity_progress ?></span></td>
                      <td><span class="progress-per"><?= $activity->requiredPercentage ?></span></td>
                      <?php
                      $quaterRemaining = ($totalQuaters - $coverd) + 1;
                      $colspan = 'colspan="' . $coverd . '"';

                      for ($i = 1; $i <= 20; $i++) {
                        if ($i == $startInQuater) {
                          $colspan = $coverd;
                          echo '<td colspan="' . $colspan . '" class=" no-border taskq' . $i . '" >
                            <div class="bar-container">
                              <div class="bar" style="background-color:' . $activity->color . '">' . $activity->activity_progress . '%</div>
                            </div>
                          </td>';
                          $i = $endsInQuater;
                        } else {
                          echo '<td class="no-border taskq' . $i . '"></td>';
                        }
                      } ?>
                    </tr>
                <?php } }

                }?>
              <?php }
              }
            } ?>
          </tbody>
        </table>
      </div>
    </div>
    <div class="print-btn btn-toolbar justify-content-center" style="margin-top: 15px;">
      <button id="printBtn" class="btn btn-info">Print</button>
    </div>
  </div>
   <script src="<?= base_url('assets/public/js/jquery.min.js'); ?>"></script>
  <script>
    $(document).ready(function() {
      // Print
      $("#printBtn").click(function() {
        window.print();
      });
    });
  </script>
</body>

</html>