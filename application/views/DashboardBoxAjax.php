
<?php if(!empty($taskArr) && $taskArr[0]['total1']>0){ ?>
  <div class="row">			         	
	<div class="col-md-12" >
		<div class="card boxshadow">
			<div class="card-body  text-center">
				<div class="row align-items-center">
					<div class="col-md-3 main-block">
						<div>
							<span>Total Tasks<br> 
							<strong style="font-size: 40px"> <?=$taskArr[0]['total1']; ?> </strong> </span>

						</div>
					</div>
					<div class="col-md-2 col-sm-6">
						<div class="card bg-success text-light mb-0 boxshadow">
							<div class="card-body  p-1 text-center ">
									<a class="red-tooltip" title="Click Here"  style="color: white;" <?php if($taskArr[3]['total_records_current']>0){ echo 'target="_blank"'; } ?>  href="<?php if($taskArr[3]['total_records_current']>0){ echo $taskArr[3]['url']; }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Completed</p>
									<h3 class="mb-0 text-light"><span> <?=$taskArr[3]['total_records_current']; ?> </span> </h3>
									</a>
							</div>         						
						</div> 
					</div>

					<div class="col-md-2 col-sm-6">
						<div class="card bg-primary text-light mb-0 boxshadow">
							<div class="card-body  p-1  text-center">
									<a class="red-tooltip" title="Click Here" style="color: white;" <?php if($taskArr[1]['total_records_current']>0){ echo 'target="_blank"'; } ?>   href="<?php if($taskArr[1]['total_records_current']>0){ echo $taskArr[1]['url']; }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Ontime </p>
									<h3 class="mb-0 text-light"><span> <?=$taskArr[1]['total_records_current']; ?> </span> </h3>
									</a>
							</div>         						
						</div> 
					</div>

					<div class="col-md-2 col-sm-6">
						<div class="card bg-danger text-light mb-0 boxshadow">
							<div class="card-body  p-1  text-center">
									<a style="color: white;" <?php if($taskArr[2]['total_records_current']>0){ echo 'target="_blank"'; } ?> href="<?php if($taskArr[2]['total_records_current']>0){ echo $taskArr[2]['url']; }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Delayed </p>
									<h3 class="mb-0 text-light"><span> <?=$taskArr[2]['total_records_current']; ?> </span> </h3>
									</a>
							</div>         						
						</div> 
					</div>

					<div class="col-md-2 col-sm-6">
						<div class="card bg-dark text-light mb-0 boxshadow">
							<div class="card-body  p-1  text-center">
									<a style="color: white;"  <?php if($taskArr[0]['total_records_current']>0){ echo 'target="_blank"'; } ?> href="<?php if($taskArr[0]['total_records_current']>0){ echo $taskArr[0]['url']; }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Not Started</p>
									<h3 class="mb-0 text-light"><span> <?=$taskArr[0]['total_records_current']; ?> </span> </h3>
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
  <div class="row">			         	
	<div class="col-md-12" >
		<div class="card boxshadow">
			<div class="card-body  text-center">
				<div class="row align-items-center">
					<div class="col-md-3 main-block">
						<div>
							<span>Total Activities<br> 
							<strong style="font-size: 40px"> <?=$box_task_activity['total_activity']?>  </strong> </span>

						</div>
					</div>
					<div class="col-md-2 col-sm-6">
						<div class="card bg-success text-light mb-0 boxshadow">
							<div class="card-body  p-1  text-center">
									<a class="red-tooltip" title="Click Here" style="color: white;" <?php if(count($box_task_activity['completed'])>0){ echo 'target="_blank"'; } ?> href="<?php if(count($box_task_activity['completed'])>0){ echo base_url('dashboard/DashboardTasksActivityListing/'.encrypt('completed').'/'.$box_task_activity['enc_project_id']); }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Completed</p>
									<h3 class="mb-0 text-light"><span> <?=count($box_task_activity['completed'])?> </span> </h3>
								</a>
							</div>         						
						</div> 
					</div>

					<div class="col-md-2 col-sm-6">
						<div class="card bg-primary text-light mb-0 boxshadow">
							<div class="card-body  p-1  text-center">
								<a style="color: white;" <?php if(count($box_task_activity['ontime'])>0){ echo 'target="_blank"'; } ?> href="<?php if(count($box_task_activity['ontime'])>0){ echo base_url('dashboard/DashboardTasksActivityListing/'.encrypt('ontime').'/'.$box_task_activity['enc_project_id']); }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Ontime </p>
									<h3 class="mb-0 text-light"><span> <?=count($box_task_activity['ontime'])?> </span> </h3>
								</a>
							</div>         						
						</div> 
					</div>

					<div class="col-md-2 col-sm-6">
						<div class="card bg-danger text-light mb-0 boxshadow">
							<div class="card-body  p-1  text-center">
								<a style="color: white;" <?php if(count($box_task_activity['delayed'])>0){ echo 'target="_blank"'; } ?> href="<?php if(count($box_task_activity['delayed'])>0){ echo base_url('dashboard/DashboardTasksActivityListing/'.encrypt('delayed').'/'.$box_task_activity['enc_project_id']); }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Delayed </p>
									<h3 class="mb-0 text-light"><span> <?=count($box_task_activity['delayed'])?> </span> </h3>
								</a>
							</div>         						
						</div> 
					</div>

					<div class="col-md-2 col-sm-6">
						<div class="card bg-dark text-light mb-0 boxshadow">
							<div class="card-body  p-1  text-center">
								<a style="color: white;" <?php if(count($box_task_activity['notstart'])>0){ echo 'target="_blank"'; } ?> href="<?php if(count($box_task_activity['notstart'])>0){ echo base_url('dashboard/DashboardTasksActivityListing/'.encrypt('notstart').'/'.$box_task_activity['enc_project_id']); }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Not Started</p>
									<h3 class="mb-0 text-light"><span> <?=count($box_task_activity['notstart'])?> </span> </h3>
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
 if(!empty($box_task_activity_critical)){ ?>
  <div class="row">			         	
	<div class="col-md-12" >
		<div class="card boxshadow">
			<div class="card-body  text-center">
				<div class="row align-items-center">
					<div class="col-md-3 main-block">
						<div>
							<span>Total Critical Activities<br> 
							<strong style="font-size: 40px"> <?=$box_task_activity_critical['total_activity']?>  </strong> </span>

						</div>
					</div>
					<div class="col-md-2 col-sm-6">
						<div class="card bg-success text-light mb-0 boxshadow">
							<div class="card-body  p-1  text-center">
									<a class="red-tooltip" title="Click Here" style="color: white;" <?php if(count($box_task_activity_critical['completed'])>0){ echo 'target="_blank"'; } ?> href="<?php if(count($box_task_activity_critical['completed'])>0){ echo base_url('dashboard/DashboardTasksActivityListingCritical/'.encrypt('completed').'/'.$box_task_activity_critical['enc_project_id']); }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Completed</p>
									<h3 class="mb-0 text-light"><span> <?=count($box_task_activity_critical['completed'])?> </span> </h3>
								</a>
							</div>         						
						</div> 
					</div>

					<div class="col-md-2 col-sm-6">
						<div class="card bg-primary text-light mb-0 boxshadow">
							<div class="card-body  p-1  text-center">
								<a style="color: white;" <?php if(count($box_task_activity_critical['ontime'])>0){ echo 'target="_blank"'; } ?> href="<?php if(count($box_task_activity_critical['ontime'])>0){ echo base_url('dashboard/DashboardTasksActivityListingCritical/'.encrypt('ontime').'/'.$box_task_activity_critical['enc_project_id']); }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Ontime </p>
									<h3 class="mb-0 text-light"><span> <?=count($box_task_activity_critical['ontime'])?> </span> </h3>
								</a>
							</div>         						
						</div> 
					</div>

					<div class="col-md-2 col-sm-6">
						<div class="card bg-danger text-light mb-0 boxshadow">
							<div class="card-body  p-1  text-center">
								<a style="color: white;" <?php if(count($box_task_activity_critical['delayed'])>0){ echo 'target="_blank"'; } ?> href="<?php if(count($box_task_activity_critical['delayed'])>0){ echo base_url('dashboard/DashboardTasksActivityListingCritical/'.encrypt('delayed').'/'.$box_task_activity_critical['enc_project_id']); }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Delayed </p>
									<h3 class="mb-0 text-light"><span> <?=count($box_task_activity_critical['delayed'])?> </span> </h3>
								</a>
							</div>         						
						</div> 
					</div>

					<div class="col-md-2 col-sm-6">
						<div class="card bg-dark text-light mb-0 boxshadow">
							<div class="card-body  p-1  text-center">
								<a style="color: white;" <?php if(count($box_task_activity_critical['notstart'])>0){ echo 'target="_blank"'; } ?> href="<?php if(count($box_task_activity_critical['notstart'])>0){ echo base_url('dashboard/DashboardTasksActivityListingCritical/'.encrypt('notstart').'/'.$box_task_activity_critical['enc_project_id']); }else{ echo "javascript:void(0)"; } ?>">
									<p class="mb-0">Not Started</p>
									<h3 class="mb-0 text-light"><span> <?=count($box_task_activity_critical['notstart'])?> </span> </h3>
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