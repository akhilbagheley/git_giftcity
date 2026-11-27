<?php 

if(!empty($activities)){
$i=0; foreach ($activities as $key => $activity) { ?>
      <?php 
      $i = $i+1;
      $activity = (object)$activity;
      ## CALCULATION OF REQUIRED %
      $daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
      $daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, date('Y-m-d'));
      $percentageRequiredInOneDay = 0;
      if($daysDiffWithEndDate){
        $percentageRequiredInOneDay = 100/$daysDiffWithEndDate;
      }
      $requiredPercentage = (round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2)>100) ? 100 : round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2);
      if($requiredPercentage<0){
        $requiredPercentage = 0;
      }

      $diffrenceInProgress = round(($requiredPercentage - $activity->activity_progress), 2);
      $daysDelayedOrBefore = 0;
      if($percentageRequiredInOneDay){
        $daysDelayedOrBefore = ceil($diffrenceInProgress/$percentageRequiredInOneDay);
      }
      $taskDelayedBy = 0;
      // if($daysDelayedOrBefore>=1){
      // 	$taskDelayedBy = $daysDelayedOrBefore;
      // }
      if($daysDelayedOrBefore>0){
        $delayedByLabel = "Delayed by :";
        $taskDelayedBy = $daysDelayedOrBefore;
        $unit = " days";
      }else{
        $delayedByLabel = "Ahead by :";
        $taskDelayedBy = $daysDelayedOrBefore * (-1);
        $unit = " days";
      }
      if($activity->activity_progress==100){
        $delayedByLabel = "Completed On :";
        $taskDelayedBy = date('Y-m-d', strtotime($activity->activity_completed_on));
        $unit = "";
      }
      $activity->diffrenceInProgress = $diffrenceInProgress;
      $activity->delayedByLabel = $delayedByLabel;
      $activity->taskDelayedBy = $taskDelayedBy;
      $_SESSION['task_titles'] = array();
      
      $parents = $this->CustomMdl->allParentNames($activity->project_task_id);
      $parentNames = "";
      $parents = array_reverse($parents);
      foreach ($parents as $key => $value) {
        $connector = " -> ";

        $parentNames = ($parentNames!="") ? $parentNames.$connector.$value : $value;
      }
      
      $activity->taskNames = $parentNames;
      

      ## CALCULATION OF REQUIRED %

      ## STATUS OF TASK
      $current_date = date('Y-m-d');
      $activity->lastModifiedInDays = lastModifiedInDay($activity->updated_on, $current_date);
      // if($diffrenceInProgress<0){
      // 	echo $activity->actualProgress;exit;
      // }
      if($taskDelayedBy && $activity->activity_progress!=100 && $diffrenceInProgress>0){
        $activity->status = "Delayed";
        $activity->color = getStatusColor("delayed");
        
      }else if($activity->activity_progress==100){
        $activity->status = "Completed";
        $activity->color = getStatusColor("completed");
        
      }else if($activity->activity_progress<100 && (strtotime($activity->activity_end_date) < strtotime($current_date))){
        $activity->status = "Delayed";
        $activity->color = getStatusColor("delayed");
        
      }else if($activity->activity_progress==0 && (strtotime($activity->activity_start_date) > strtotime($current_date))){
        $activity->status = "Not Started";
        $delayedByLabel = "";
        $taskDelayedBy = "";
        $unit = "";
        $activity->color = getStatusColor("notstart");
      
      }else if($activity->activity_progress<100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))){
        $activity->status = "Ontime";
        $activity->color = getStatusColor("ontime");
        
      }

      ?>
    <tr>

        <th class="text-center"><?=$i?>
        </th>
        <th ><?=$activity->activity_title?></th>
        <td><?=$activity->parent_task?></td>
        <td class="text-center"><?=date('d-m-Y', strtotime($activity->activity_start_date))?></td>
        <td class="text-center"><?=date('d-m-Y', strtotime($activity->activity_end_date))?></td>
        <td class="text-center"><?=$activity->activity_progress?>%</td>
        <td  class="text-center" style="color: <?=$activity->color?>"><?=$activity->status?></td>
    </tr>
  <?php } } ?>