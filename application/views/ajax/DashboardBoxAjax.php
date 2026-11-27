<div class="row newDashclass1">			         	
	<div class="" style="display: flex;margin: 0 auto;font-size: 16px;color: #000;width: 100%;justify-content: center;">
		<div class="actualProg">
			<p class="selectTextone">Actual Progress</p>
			<div class="progress">
				<div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="<?=number_format(@$currentProjectData[0]['actualProgress'], 2)?>" aria-valuemin="0" aria-valuemax="100" style="width:<?=number_format(@$currentProjectData[0]['actualProgress'], 2)?>%"><p><?=number_format(@$currentProjectData[0]['actualProgress'], 2)?>%</p>
				</div>
			</div>
		</div>
		<div class="requiredProg">
			<p class="selectTextone">Required Progress</p>
			
			<div class="progress">
				<div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="<?=number_format(@$currentProjectData[0]['requiredPercentage'], 2)?>" aria-valuemin="0" aria-valuemax="100" style="width:<?=number_format(@$currentProjectData[0]['requiredPercentage'], 2)?>%"><p><?=number_format(@$currentProjectData[0]['requiredPercentage'], 2)?>%</p>
				</div>
			</div>
	</div>
</div>
<div class="row">
	<div class="col-md-12">
		<p style="font-size: 11px;text-align: right;margin-bottom: 4px;">Click on each tile to view the corresponding listing.</p>
	</div>
</div>

<div class="allTaskCombine">
<?php if(!empty($box_track) && $box_track['totalTrack']>0){ 

?>
  <div class="tasksA">			         	
	<div class="">
		<div class="card boxshadow">
			<div class="card-body bodyClrCard">
				<div class="warpelement">
					<div class=" main-block">
						<div>
							<span> Tracks<br> 
							<strong style="font-size: 19px"> <?=number_format_custom(count($box_track['completed_track'])+count($box_track['on_time_track'])+count($box_track['delayed_track'])+count($box_track['notstarted_track'])); ?> </strong> </span>

						</div>
					</div>
					<div class="">
						<div class="card completebgcl">
							<div class="card-body  p-1  text-center">
							
									<?php 
									
									$completed_ids = array(); 
									
									foreach($box_track['completed'] as $taskVal){ 
										if (in_array($taskVal['project_track_id'], $box_track['completed_track'])){ 
										//if($taskVal['project_task_id'] != ''){ 
											array_push($completed_ids, $taskVal['project_task_id']);
										}
									}
									if(!empty($completed_ids)){ 
										$completed_ids = implode(",",$completed_ids);
										$encryptVal = p_encrypt_decrypt('encrypt', $completed_ids);
										$status_type = 'completed';
										$baseUrl = base_url('dashboard/taskreporting/'.@$status_type.'/'.$encryptVal.'/trackinfo');
									}else{
										$baseUrl = "javascript:void(0)";
									}
									?>
									<a title="Click here" style="color: white;" <?php if(count($box_track['completed_track'])>0){ echo 'target="_blank"'; } ?>  href="<?php echo $baseUrl; ?>">
									<p class="mb-0">Completed</p>
									<h3 class="mb-0 text-light"><span> <?=number_format_custom(count($box_track['completed_track'])); ?> </span> </h3>
									</a>
							</div>         						
						</div> 
					</div>

					<div class="">
						<div class="card ontimebg">
							<div class="card-body  p-1  text-center">
									<?php 
									
									$ontime_ids = array(); 
									foreach($box_track['on_time'] as $taskVal){ 
										if (in_array($taskVal['project_track_id'], $box_track['on_time_track'])){ 
										//if($taskVal['project_task_id'] != ''){ 
											array_push($ontime_ids, $taskVal['project_task_id']);
										}
									}
									if(!empty($ontime_ids)){ 
										$ontime_ids = implode(",",$ontime_ids);
										$encryptVal = p_encrypt_decrypt('encrypt', $ontime_ids);
										$status_type = 'ontime';
										$baseUrl = base_url('dashboard/taskreporting/'.@$status_type.'/'.$encryptVal.'/trackinfo');
									}else{
										$baseUrl = "javascript:void(0)";
									}
									?>
									<a title="Click here" style="color: white;" <?php if(count($box_track['on_time_track'])>0){ echo 'target="_blank"'; } ?>  href="<?php echo $baseUrl; ?>">
									<p class="mb-0">Ontime </p>
									<h3 class="mb-0 text-light"><span> <?=number_format_custom(count($box_track['on_time_track'])); ?> </span> </h3>
									</a>
							</div>         						
						</div> 
					</div>

					<div class="">
						<div class="card delayedbg">
							<div class="card-body  p-1  text-center">
								<?php 
									
									$delayed_ids = array(); 
									foreach($box_track['delayed'] as $taskVal){ 
										if (in_array($taskVal['project_track_id'], $box_track['delayed_track'])){ 
										//if($taskVal['project_task_id'] != ''){ 
											array_push($delayed_ids, $taskVal['project_task_id']);
										}
									}
									if(!empty($delayed_ids)){ 
										$delayed_ids = implode(",",$delayed_ids);
										$encryptVal = p_encrypt_decrypt('encrypt', $delayed_ids);
										$status_type = 'delayed';
										$baseUrl = base_url('dashboard/taskreporting/'.@$status_type.'/'.$encryptVal.'/trackinfo');
									}else{
										$baseUrl = "javascript:void(0)";
									}
									?>
									<a title="Click here" style="color: white;" <?php if(count($box_track['delayed_track'])>0){ echo 'target="_blank"'; } ?>  href="<?php echo $baseUrl; ?>">
									<p class="mb-0">Delayed </p>
									<h3 class="mb-0 text-light"><span> <?=number_format_custom(count($box_track['delayed_track'])) ?> </span> </h3>
									</a>
							</div>         						
						</div> 
					</div>

					<div class="">
						<div class="card notstartbg">
							<div class="card-body  p-1  text-center">
								<?php 
									
									$notstart_ids = array(); 
									foreach($box_track['notstarted'] as $taskVal){ 
										if (in_array($taskVal['project_track_id'], $box_track['notstarted_track'])){ 
										//if($taskVal['project_task_id'] != ''){ 
											array_push($notstart_ids, $taskVal['project_task_id']);
										}
									}
									if(!empty($notstart_ids)){ 
										$notstart_ids = implode(",",$notstart_ids);
										$encryptVal = p_encrypt_decrypt('encrypt', $notstart_ids);
										$status_type = 'notstart';
										$baseUrl = base_url('dashboard/taskreporting/'.@$status_type.'/'.$encryptVal.'/trackinfo');
									}else{
										$baseUrl = "javascript:void(0)";
									}
									?>
									<a title="Click here" style="color: white;" <?php if(count($box_track['notstarted_track'])>0){ echo 'target="_blank"'; } ?>  href="<?php echo $baseUrl; ?>">
									<p class="mb-0">Not Started</p>
									<h3 class="mb-0 text-light"><span> <?=number_format_custom(count($box_track['notstarted_track'])); ?> </span> </h3>
									</a>
							</div>         						
						</div> 
					</div>
				</div>
			</div>
		</div>  
	</div>
 </div>
 <?php } ?>
<?php if(!empty($taskArr)){ ?>
  <div class="tasksA">			         	
	<div class="" >
		<div class="card boxshadow">
			<div class="card-body bodyClrCard">
				<div class="warpelement">
					<div class=" main-block">
						<div>
							<span> Tasks<br> 
							<strong style="font-size: 19px"> <?=number_format_custom(@$taskArr[0]['total1']); ?> </strong> </span>

						</div>
					</div>
					<div class="">
						<div class="card completebgcl">
							<div class="card-body  p-1  text-center">
									<a title="Click here" style="color: white;" <?php if(@$taskArr[3]['total_records_current']>0){ echo 'target="_blank"'; } ?>  href="<?php if(@$taskArr[3]['total_records_current']>0){ echo @$taskArr[3]['url']; }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Completed</p>
									<h3 class="mb-0 text-light"><span> <?=number_format_custom(@$taskArr[3]['total_records_current']); ?> </span> </h3>
									</a>
							</div>         						
						</div> 
					</div>

					<div class="">
						<div class="card ontimebg">
							<div class="card-body  p-1  text-center">
									<a title="Click here" style="color: white;" <?php if(@$taskArr[1]['total_records_current']>0){ echo 'target="_blank"'; } ?>   href="<?php if(@$taskArr[1]['total_records_current']>0){ echo @$taskArr[1]['url']; }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Ontime </p>
									<h3 class="mb-0 text-light"><span> <?=number_format_custom(@$taskArr[1]['total_records_current']); ?> </span> </h3>
									</a>
							</div>         						
						</div> 
					</div>

					<div class="">
						<div class="card delayedbg">
							<div class="card-body  p-1  text-center">
									<a title="Click here" style="color: white;" <?php if(@$taskArr[2]['total_records_current']>0){ echo 'target="_blank"'; } ?> href="<?php if(@$taskArr[2]['total_records_current']>0){ echo @$taskArr[2]['url']; }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Delayed </p>
									<h3 class="mb-0 text-light"><span> <?=number_format_custom(@$taskArr[2]['total_records_current'] + $taskArr[4]['total_records_current']); ?> </span> </h3>
									</a>
							</div>         						
						</div> 
					</div>

					<div class="">
						<div class="card notstartbg">
							<div class="card-body  p-1  text-center">
									<a title="Click here" style="color: white;"  <?php if(@$taskArr[0]['total_records_current']>0){ echo 'target="_blank"'; } ?> href="<?php if(@$taskArr[0]['total_records_current']>0){ echo @$taskArr[0]['url']; }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Not Started</p>
									<h3 class="mb-0 text-light"><span> <?=number_format_custom(@$taskArr[0]['total_records_current']); ?> </span> </h3>
									</a>
							</div>         						
						</div> 
					</div>
				</div>
			</div>
		</div>  
	</div>
 </div>
 <?php } ?>
 <?php if(!empty($box_task_dependency) && $box_task_dependency[0]['total1']>0){ ?>
  <div class="tasksA">			         	
	<div class="" >
		<div class="card boxshadow">
			<div class="card-body bodyClrCard">
				<div class="warpelement">
					<div class=" main-block">
						<div>
							<span>Dependent Tasks<br> 
							<strong style="font-size: 19px"> <?=number_format_custom($box_task_dependency[0]['total1']); ?> </strong> </span>

						</div>
					</div>
					<div class="">
						<div class="card completebgcl">
							<div class="card-body  p-1  text-center">
									<a title="Click here" style="color: white;" <?php if($box_task_dependency[3]['total_records_current']>0){ echo 'target="_blank"'; } ?>  href="<?php if($box_task_dependency[3]['total_records_current']>0){ echo $box_task_dependency[3]['url']; }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Completed</p>
									<h3 class="mb-0 text-light"><span> <?=number_format_custom($box_task_dependency[3]['total_records_current']); ?> </span> </h3>
									</a>
							</div>         						
						</div> 
					</div>

					<div class="">
						<div class="card ontimebg">
							<div class="card-body  p-1  text-center">
									<a title="Click here" style="color: white;" <?php if($box_task_dependency[1]['total_records_current']>0){ echo 'target="_blank"'; } ?>   href="<?php if($box_task_dependency[1]['total_records_current']>0){ echo $box_task_dependency[1]['url']; }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Ontime </p>
									<h3 class="mb-0 text-light"><span> <?=number_format_custom($box_task_dependency[1]['total_records_current']); ?> </span> </h3>
									</a>
							</div>         						
						</div> 
					</div>

					<div class="">
						<div class="card delayedbg">
							<div class="card-body  p-1  text-center">
									<a title="Click here" style="color: white;" <?php if($box_task_dependency[2]['total_records_current']>0){ echo 'target="_blank"'; } ?> href="<?php if($box_task_dependency[2]['total_records_current']>0){ echo $box_task_dependency[2]['url']; }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Delayed </p>
									<h3 class="mb-0 text-light"><span> <?=number_format_custom($box_task_dependency[2]['total_records_current']); ?> </span> </h3>
									</a>
							</div>         						
						</div> 
					</div>

					<div class="">
						<div class="card notstartbg">
							<div class="card-body  p-1  text-center">
									<a title="Click here" style="color: white;"  <?php if($box_task_dependency[0]['total_records_current']>0){ echo 'target="_blank"'; } ?> href="<?php if($box_task_dependency[0]['total_records_current']>0){ echo $box_task_dependency[0]['url']; }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Not Started</p>
									<h3 class="mb-0 text-light"><span> <?=number_format_custom($box_task_dependency[0]['total_records_current']); ?> </span> </h3>
									</a>
							</div>         						
						</div> 
					</div>
				</div>
			</div>
		</div>  
	</div>
 </div>
 <?php } ?>

 <?php if(!empty($box_task_dependency_reverse) && $box_task_dependency_reverse[0]['total1']>0){ ?>
  <div class="tasksA">			         	
	<div class="" >
		<div class="card boxshadow">
			<div class="card-body bodyClrCard">
				<div class="warpelement">
					<div class=" main-block">
						<div style="top: -43px; left:-3px;">
							<span><p style="margin-bottom: 0;">Prerequisite Tasks<br/><small>for other projects</small></p> </span>
							<span><strong style="font-size: 19px"> <?=number_format_custom($box_task_dependency_reverse[0]['total1']); ?> </strong> </span>

						</div>
					</div>
					<div class="">
						<div class="card completebgcl">
							<div class="card-body  p-1  text-center">
									<a title="Click here" style="color: white;" <?php if($box_task_dependency_reverse[3]['total_records_current']>0){ echo 'target="_blank"'; } ?>  href="<?php if($box_task_dependency_reverse[3]['total_records_current']>0){ echo $box_task_dependency_reverse[3]['url']; }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Completed</p>
									<h3 class="mb-0 text-light"><span> <?=number_format_custom($box_task_dependency_reverse[3]['total_records_current']); ?> </span> </h3>
									</a>
							</div>         						
						</div> 
					</div>

					<div class="">
						<div class="card ontimebg">
							<div class="card-body  p-1  text-center">
									<a title="Click here" style="color: white;" <?php if($box_task_dependency_reverse[1]['total_records_current']>0){ echo 'target="_blank"'; } ?>   href="<?php if($box_task_dependency_reverse[1]['total_records_current']>0){ echo $box_task_dependency_reverse[1]['url']; }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Ontime </p>
									<h3 class="mb-0 text-light"><span> <?=number_format_custom($box_task_dependency_reverse[1]['total_records_current']); ?> </span> </h3>
									</a>
							</div>         						
						</div> 
					</div>

					<div class="">
						<div class="card delayedbg">
							<div class="card-body  p-1  text-center">
									<a title="Click here" style="color: white;" <?php if($box_task_dependency_reverse[2]['total_records_current']>0){ echo 'target="_blank"'; } ?> href="<?php if($box_task_dependency_reverse[2]['total_records_current']>0){ echo $box_task_dependency_reverse[2]['url']; }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Delayed </p>
									<h3 class="mb-0 text-light"><span> <?=number_format_custom($box_task_dependency_reverse[2]['total_records_current']); ?> </span> </h3>
									</a>
							</div>         						
						</div> 
					</div>

					<div class="">
						<div class="card notstartbg">
							<div class="card-body  p-1  text-center">
									<a title="Click here" style="color: white;"  <?php if($box_task_dependency_reverse[0]['total_records_current']>0){ echo 'target="_blank"'; } ?> href="<?php if($box_task_dependency_reverse[0]['total_records_current']>0){ echo $box_task_dependency_reverse[0]['url']; }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Not Started</p>
									<h3 class="mb-0 text-light"><span> <?=number_format_custom($box_task_dependency_reverse[0]['total_records_current']); ?> </span> </h3>
									</a>
							</div>         						
						</div> 
					</div>
				</div>
			</div>
		</div>  
	</div>
 </div>
 <?php } ?>

 <!--  =============Activity detail showing here=================     -->
 
 <?php 
 if(!empty($box_task_activity)){ ?>
  <div class="tasksA">			         	
	<div class="" >
		<div class="card  boxshadow">
			<div class="card-body bodyClrCard">
				<div class="warpelement">
					<div class=" main-block">
						<div>
							<span> Activities<br> 
							<strong style="font-size: 19px"> <?=number_format_custom($box_task_activity['total_activity'])?>  </strong> </span>

						</div>
					</div>
					<div class="">
						<div class="card completebgcl">
							<div class="card-body  p-1  text-center">
									<a title="Click here" style="color: white;" <?php if(count($box_task_activity['completed'])>0){ echo 'target="_blank"'; } ?> href="<?php if(count($box_task_activity['completed'])>0){ echo base_url('dashboard/DashboardTasksActivityListing/'.encrypt('completed').'/'.$box_task_activity['enc_project_id']); }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Completed</p>
									<h3 class="mb-0 text-light"><span> <?=number_format_custom(count($box_task_activity['completed']))?> </span> </h3>
								</a>
							</div>         						
						</div> 
					</div>

					<div class="">
						<div class="card ontimebg">
							<div class="card-body  p-1  text-center">
								<a title="Click here" style="color: white;" <?php if(count($box_task_activity['ontime'])>0){ echo 'target="_blank"'; } ?> href="<?php if(count($box_task_activity['ontime'])>0){ echo base_url('dashboard/DashboardTasksActivityListing/'.encrypt('ontime').'/'.$box_task_activity['enc_project_id']); }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Ontime </p>
									<h3 class="mb-0 text-light"><span> <?=number_format_custom(count($box_task_activity['ontime']))?> </span> </h3>
								</a>
							</div>         						
						</div> 
					</div>

					<div class="">
						<div class="card delayedbg">
							<div class="card-body  p-1  text-center">
								<a title="Click here" style="color: white;" <?php if(count($box_task_activity['delayed'])>0){ echo 'target="_blank"'; } ?> href="<?php if(count($box_task_activity['delayed'])>0){ echo base_url('dashboard/DashboardTasksActivityListing/'.encrypt('delayed').'/'.$box_task_activity['enc_project_id']); }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Delayed </p>
									<h3 class="mb-0 text-light"><span> <?=number_format_custom(count($box_task_activity['delayed']))?> </span> </h3>
								</a>
							</div>         						
						</div> 
					</div>

					<div class="">
						<div class="card notstartbg">
							<div class="card-body  p-1  text-center">
								<a title="Click here" style="color: white;" <?php if(count($box_task_activity['notstart'])>0){ echo 'target="_blank"'; } ?> href="<?php if(count($box_task_activity['notstart'])>0){ echo base_url('dashboard/DashboardTasksActivityListing/'.encrypt('notstart').'/'.$box_task_activity['enc_project_id']); }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Not Started</p>
									<h3 class="mb-0 text-light"><span> <?=number_format_custom(count($box_task_activity['notstart']))?> </span> </h3>
								</a>
							</div>         						
						</div> 
					</div>
				</div>
			</div>
		</div>  
	</div>
 </div>

<?php } ?>

 <?php 
 if(!empty($box_task_activity_critical) && $box_task_activity_critical['total_critical']>0){ ?>
  <div class="tasksA">			         	
	<div class="" >
		<div class="card  boxshadow">
			<div class="card-body bodyClrCard">
				<div class="warpelement">
					<div class=" main-block">
						<div style="display: grid;">
							<span> Critical Activities</span>
							<strong style="font-size: 19px"> <?=number_format_custom($box_task_activity_critical['total_activity'])?>  </strong> 

						</div>
					</div>
					<div class="">
						<div class="card completebgcl">
							<div class="card-body  p-1  text-center">
									<a title="Click here" style="color: white;" <?php if(count($box_task_activity_critical['completed'])>0){ echo 'target="_blank"'; } ?> href="<?php if(count($box_task_activity_critical['completed'])>0){ echo base_url('dashboard/DashboardTasksActivityListingCritical/'.encrypt('completed').'/'.$box_task_activity_critical['enc_project_id']); }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Completed</p>
									<h3 class="mb-0 text-light"><span> <?=number_format_custom(count($box_task_activity_critical['completed']))?> </span> </h3>
								</a>
							</div>         						
						</div> 
					</div>

					<div class="">
						<div class="card ontimebg">
							<div class="card-body  p-1  text-center">
								<a title="Click here" style="color: white;" <?php if(count($box_task_activity_critical['ontime'])>0){ echo 'target="_blank"'; } ?> href="<?php if(count($box_task_activity_critical['ontime'])>0){ echo base_url('dashboard/DashboardTasksActivityListingCritical/'.encrypt('ontime').'/'.$box_task_activity_critical['enc_project_id']); }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Ontime </p>
									<h3 class="mb-0 text-light"><span> <?=number_format_custom(count($box_task_activity_critical['ontime']))?> </span> </h3>
								</a>
							</div>         						
						</div> 
					</div>

					<div class="">
						<div class="card delayedbg">
							<div class="card-body  p-1  text-center">
								<a title="Click here" style="color: white;" <?php if(count($box_task_activity_critical['delayed'])>0){ echo 'target="_blank"'; } ?> href="<?php if(count($box_task_activity_critical['delayed'])>0){ echo base_url('dashboard/DashboardTasksActivityListingCritical/'.encrypt('delayed').'/'.$box_task_activity_critical['enc_project_id']); }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Delayed </p>
									<h3 class="mb-0 text-light"><span> <?=number_format_custom(count($box_task_activity_critical['delayed']))?> </span> </h3>
								</a>
							</div>         						
						</div> 
					</div>

					<div class="">
						<div class="card notstartbg">
							<div class="card-body  p-1  text-center">
								<a title="Click here" style="color: white;" <?php if(count($box_task_activity_critical['notstart'])>0){ echo 'target="_blank"'; } ?> href="<?php if(count($box_task_activity_critical['notstart'])>0){ echo base_url('dashboard/DashboardTasksActivityListingCritical/'.encrypt('notstart').'/'.$box_task_activity_critical['enc_project_id']); }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Not Started</p>
									<h3 class="mb-0 text-light"><span> <?=number_format_custom(count($box_task_activity_critical['notstart']))?> </span> </h3>
								</a>
							</div>         						
						</div> 
					</div>
				</div>
			</div>
		</div>  
	</div>
 </div>
<?php } ?>

</div>