<div class="card-body activity_tabs">
	<h4 class="card-title mb-4">Task List</h4>
	<div id="accordion"><ul class="list-unstyled product-list">
		
		<?php 
			if (isset($tasks) && !empty($tasks))
			{
				
				//   function menu($tasks) {
				//         echo "<ul>";
				//         foreach ($tasks as $val) {
				
				//             if (!empty($val['sub_task'])) {
				//                 echo "<li>" . $val['task_title'];
				//                 menu($val['sub_task']);
				//                 echo "</li>";
				//             } else {
				//                 echo "<li>" . $val['task_title'] . "</li>";
				//             }
				//         }
				//         echo "</ul>";
				//     }
				// menu($tasks);
				// die();  <?=($subtask_count == 0)?'last_child':'' 
				
				
				//function print_tasks($tasks){
				
				$selected_tasks_activitys_ids_arr=array();
				if(isset($_SESSION['selected_tasks_activitys_ids'])){
					$selected_tasks_activitys_ids= $_SESSION['selected_tasks_activitys_ids'];
					$selected_tasks_activitys_ids_arr = explode(",", $selected_tasks_activitys_ids);
				}	
				
				$i=0;
				$subtask_parent_count = count($tasks) - 1;
				$active_status = 0;
				foreach ($tasks as $key => $parent)
				
				{ $i++;
				?>
				
				<li class="case parent <?=($i==1)?'active':''?> <?php if(isset($parent['sub_task']) && is_array($parent['sub_task'])){ echo 'sub_task_open';} ?> <?=($subtask_parent_count== $key)?'last_child':''?>"  >
					<div class="card mb-1 shadow-none">
						<div class="card-header" id="heading">
							<h6 class="m-0 task_internal_tabs"><i class="mdi mdi-chevron-right mr-1"></i> 
								<a href="#collapse<?php echo $i;?>" style=""
								data-subtask-count="<?php if(isset($parent['sub_task']) && is_array($parent['sub_task'])){ echo $subtask_count = count($parent['sub_task']); }else {echo $subtask_count = 0;}?>"
								onclick="active_task(this)"
								class="text-dark collapsed task-dynamic-<?=$parent['project_task_id']?> <?=($i==1 && $subtask_count == 0 && $active_status == 0)?"active first-active":''?>" data-toggle="collapse"
								
								aria-expanded="false"
								aria-controls="collapse6"
								data-task-start-date="<?=date('d-m-Y', strtotime($parent['task_start_date']));?>"
								data-task-end-date="<?=date('d-m-Y', strtotime($parent['task_end_date']));?>"
								data-task-id='<?=$parent['project_task_id']?>'
								data-grandparent-id='<?=$parent['project_task_id']?>'
								>
									
									<!-- Utility & Service Block -->
									<?=$parent['task_title']?>
									<?php if($page && $page=='assigntts'){ ?>
										<div class="assign-to-icon">
											<a target="_blank" href="<?=base_url('tts/task/createtask?project_id='.$parent['project_id'].'&track_id='.$parent['project_track_id'].'&task_id='.$parent['project_task_id'])?>" data-toggle="tooltip" title="Assign ATS Ticket"><i class="fas fa-user-cog mr-1"></i></a>
										</div>
									<?php } ?>
								</a>
								
								<input class="form-check-input taskCheck" name="checked_task_activity" type="radio" value="<?=$parent['project_task_id']?>" id="" style="position: relative; <?php if(isset($slected_milestone_type) && $slected_milestone_type=='task'){ echo 'display:block';}else{ echo 'display:none';} ?>" <?php if (in_array($parent['project_task_id'], $selected_tasks_activitys_ids_arr)){ echo 'checked';}?>>
								
							</h6>
						</div>
						<?php if(isset($parent['sub_task']) && is_array($parent['sub_task'])){
							$subtask_level2_count = count($parent['sub_task']) - 1;
						?>
						
						<div id="collapse<?php echo $i;?>" class="collapse"
						aria-labelledby="heading6" data-parent="#accordion" >
							<div class="subTask">
								<ul class="mainlist">
									<?php
										foreach ($parent['sub_task'] as $key => $level2) 
										{
										?>
										
										
										<li class="case level2 <?=($subtask_level2_count== $key)?'last_child':''?>">
											
											<a
											data-task-start-date="<?=date('d-m-Y', strtotime($level2['task_start_date']));?>"
											data-task-end-date="<?=date('d-m-Y', strtotime($level2['task_end_date']));?>"
											data-subtask-count="<?php if(isset($level2['sub_task']) && is_array($level2['sub_task'])){ echo $subtask_count = count($level2['sub_task']); }else {echo $subtask_count = 0;}?>"
											class="toggle task-dynamic-<?=$level2['project_task_id']?> <?php if($i==1 && $subtask_count == 0 && $active_status == 0){echo "active first-active"; $active_status = 1; }?>"
											onclick="active_task(this)<?=($subtask_count != 0)?';changeToggle(this)':''?>"
											href="javascript:void(0);"  data-task-id='<?=$level2['project_task_id']?>' 
											data-grandparent-id='<?=$parent['project_task_id']?>'
											><i class="mdi mdi-chevron-right mr-1"></i> <?=$level2['task_title']?>													
												<input class="form-check-input taskCheck" name="checked_task_activity" type="radio" value="<?=$level2['project_task_id']?>" id="" style="position: relative; <?php if(isset($slected_milestone_type) && $slected_milestone_type=='task'){ echo 'display:block';}else{ echo 'display:none';} ?>" <?php if (in_array($level2['project_task_id'], $selected_tasks_activitys_ids_arr)){ echo 'checked';}?>>
											</a>
											
											<?php
												
												if(isset($level2['sub_task']) && is_array($level2['sub_task']))
												{
													
													
													$arr = $level2['sub_task'];
													if(!isset($slected_milestone_type)){$slected_milestone_type='0';}
													print_tree($arr,$i,$active_status,$parent['project_task_id'],$slected_milestone_type);
												}   echo '</li>'; 
											} echo '</ul></div></div>';  ?>
											
											
											<?php   }
											
									}  ?>
									
							</div>
						</li>
						
						
						<?php   
						}
						
						//}
						
						
						
						
						
						
						
						
						else{
							echo '<p class="task-none text-center mt-2">No Tasks Availaible</p>';
						}
						
						?>
						
					</ul></div> </div>
					
					
					
					<?php
						
						function print_tree($arr,$i,&$active_status,$parent_id,$slected_milestone_type){
							$selected_tasks_activitys_ids_arr=array();
							if(isset($_SESSION['selected_tasks_activitys_ids'])){
								$selected_tasks_activitys_ids= $_SESSION['selected_tasks_activitys_ids'];
								$selected_tasks_activitys_ids_arr = explode(",", $selected_tasks_activitys_ids);
							}	
							$subtask_level3_count = count($arr) - 1;
							echo '<ul class="inner_tasks">';
							foreach ($arr as $key => $level3) 
							{
							?> 
							
							<li class="case <?=($subtask_level3_count== $key)?'last_child':''?>">
								<a
								data-task-start-date="<?=date('d-m-Y', strtotime($level3['task_start_date']));?>"
								data-task-end-date="<?=date('d-m-Y', strtotime($level3['task_end_date']));?>"
								
								data-subtask-count="<?php if(isset($level3['sub_task']) && is_array($level3['sub_task'])){ echo $subtask_count = count($level3['sub_task']); }else {echo $subtask_count = 0;}?>" 
								
								class="toggle task-dynamic-<?=$level3['project_task_id']?> <?php if($i==1 && $subtask_count == 0 && $active_status == 0){echo "active first-active"; $active_status = 1; }?>"
								
								onclick="active_task(this)<?=($subtask_count != 0)?';changeToggle(this)':''?>"  href="javascript:void(0);" data-task-id='<?=$level3['project_task_id']?>'
								data-grandparent-id='<?=$parent_id?>'> <i class="mdi mdi-chevron-right mr-1"></i> <?=$level3['task_title']?>								
								<input class="form-check-input taskCheck" name="checked_task_activity" type="radio" value="<?=$level3['project_task_id']?>" id="" style="position: relative; <?php if(isset($slected_milestone_type) && $slected_milestone_type=='task'){ echo 'display:block';}else{ echo 'display:none';} ?>" <?php if (in_array($level3['project_task_id'], $selected_tasks_activitys_ids_arr)){ echo 'checked';}?>></a> 
							
								<?php
									if(isset($level3['sub_task']) && is_array($level3['sub_task'])){                                                                                                                                                                                                                      
										print_tree($level3['sub_task'],$i,$active_status,@$parent['project_task_id'], $slected_milestone_type);         
									}?>
									
									
							</li>
							
							
							
							<?php 
							} echo '</ul>'; 
						}
						
					?>
					
					<script>
						$(document).ready(function(){
							$('[data-toggle="tooltip"]').tooltip();   
						});
					</script>
				