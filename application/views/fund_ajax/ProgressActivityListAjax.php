<div class="col-md-12 pb-2 pt-2" style="background: #045db1;color: #fff;font-size: 12px;">
    
   <span> <strong>Task Title:</strong> <?php echo substr($taskDetail->task_title,0,40);?><?php if(strlen($taskDetail->task_title)>40){ ?><span title="<?=$taskDetail->task_title?>">...</span><?php } ?> </span>  <span class="float-right"> <strong> Start Date:</strong> <?=date('d-m-Y', strtotime($taskDetail->task_start_date))?> / <strong> End Date:</strong> <?=date('d-m-Y', strtotime($taskDetail->task_end_date))?></span>   
    
</div>


<table id="task_table_list" class="datatable table table-striped table-bordered task_table_list table-responsive">
    <thead>
        <tr>
            <th class="text-center" style="width: 6%;">S.No.</th>
            <th class="text-center" style="width: 19%;">Activity Name</th>
            <th class="text-center" >Start Date</th>
            <th class="text-center">End Date</th>
           <!--  <th >Critical</th> -->
            <th class="text-center">Cost Allocated(₹)</th>
			<th class="text-center">Physical Progress (%)</th>
			<th class="text-center">Financial Progress(₹)</th>
            <?php if($page=='assigntts' || userPermission('edit_activity')){ ?>
            <th class="text-center">Action</th>
            <?php } ?>
        </tr>
    </thead>
    <tbody >
        <?php $i=0; if(isset($activiltyList) && !empty($activiltyList)){ 
            foreach ($activiltyList as $activilty) { $i++; ?>

                <tr id="activity_tr_<?=$activilty->project_task_activity_id;?>">
                    <td class="text-center" style="width: 6%;"><?=$i?></td>
                    <td class="text-center" style="width: 19%;"><?=$activilty->activity_title;?></td>
                    <td class="text-center" ><?=date('d-m-Y', strtotime($activilty->activity_start_date));?></td>
                    <td class="text-center"><?=date('d-m-Y', strtotime($activilty->activity_end_date));?></td>
                    <!-- <td><?=ucfirst($activilty->activity_critical);?></td> -->
                    <td class="text-center"><?php if($activilty->cost_allocated!=''){ ?>₹<?=$activilty->cost_allocated;?> Cr <?php } ?></td>
					<td class="text-center"><?=$activilty->activity_progress;?>%</td>
					<?php 
					$financial_progress=0;
					if($activilty->expenditure_incurred!=0 && $activilty->cost_allocated!=0){
						$financial_progress = (($activilty->expenditure_incurred/$activilty->cost_allocated)*100);
						if($financial_progress>100)$financial_progress=100;
					}
					
					?>
					<td class="text-center"><?php if($activilty->expenditure_incurred!=''){ ?>₹<?=$financial_progress;?> Cr <?php } ?></td>
					<?php if($page=='assigntts'|| userPermission('edit_activity')){ ?>
                    <td class="text-center inputRadioBtn" >
					<?php
					$selected_tasks_activitys_ids_arr=array();
					if(isset($_SESSION['selected_tasks_activitys_ids'])){
						$selected_tasks_activitys_ids= $_SESSION['selected_tasks_activitys_ids'];
						$selected_tasks_activitys_ids_arr = explode(",", $selected_tasks_activitys_ids);
					}	
					?>
						<input class="form-check-input taskCheck" name="checked_task_activity" type="radio" value="<?=$activilty->project_task_activity_id;?>" id="flexCheckDefault" style=" <?php if(isset($slected_milestone_type) && $slected_milestone_type=='activity'){ echo 'display:block';}else{ echo 'display:none';} ?>" <?php if (in_array($activilty->project_task_activity_id, $selected_tasks_activitys_ids_arr)){ echo 'checked';}?>>
                        <!--
						<ul class="list-inline actions_btn">
                            <?php if($page=='' && userPermission('edit_activity')){ ?>
                                <a target="_blank" href="<?=base_url('taskactivity/editactivity/'.$activilty->enc_project_task_activity_id)?>"><li class="list-inline-item"><i class="fa fa-edit color_green"></i></li></a>
                            <?php } ?>
                                <?php if($page && $page=='assigntts'){ ?>
                                <a target="_blank" href="<?=base_url('tts/task/createtask?project_id='.$activilty->project_id.'&track_id='.$activilty->project_track_id.'&task_id='.$activilty->grand_parent_task_id.'&activity_id='.$activilty->project_task_activity_id)?>" data-toggle="tooltip" title="Assign ATS Ticket"><li class="list-inline-item"><i class="fas fa-user-cog text-primary"></i></li></a>
                            <?php } ?>
                        </ul>
						-->
                    </td>
                <?php } ?>
                </tr>
            <?php } } else{
                echo "<tr><td colspan='6'>No activity available</td></tr>";
            } ?>
        </tbody>
    </table>