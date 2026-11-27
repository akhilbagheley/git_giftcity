<head>
	<style>
		.bg-primary {
    background-color: #6a0d0c !important;
		padding: 6px;
		}
		 .modal-content{padding: 0px;   
            border: none;}
			select#position_on {
    border: 1px solid #e0e0e0;
}
i.far.fa-calendar-alt.prefix2 {
    position: relative;
    top: 11px;
    left: 33px;
    z-index: 1;
}
i.far.fa-calendar-alt.prefix1 {
    position: relative;
    top: 11px;
    left: 33px;
    z-index: 1;
}

	</style>
</head>

<div class="modal-header ">
	<h5 class="modal-title text-light"> Edit Task</h4>
	<button type="button" class="close" data-dismiss="modal">&times;</button>
</div>
<form action="" class="sm_inputs" id="add_tasks" enctype="multipart/form-data">                 
	<div class="modal-body">
		<div class="row">
			<div class="col-md-12">
				
				<div class="row align-items-center">
					<div class="col-md-8">
						
						<?php if(!empty($taskDetail)){ ?><span><strong>Project Name : </strong><?php echo $taskDetail->project_title; ?> </span>
							<?php if($taskDetail->project_track_title !=''){  ?><span> | <strong>Track Name : </strong><?php echo $taskDetail->project_track_title; ?> </span> <?php } ?>
						<?php } ?>
						
					</div>
					<div class="col-md-4 d-none" style="<?php if(isset($position) && $position!=1){ echo 'display:none';} ?>">
						<div class="row align-items-center float-right">
							<label class="mr-1 mt-1"> Position</label>
							<div class="mr-3">
								<select class="form-control custom-control-sm" id="position_on" name="position_on">
									<option value="Down">Down</option>
									<option value="Up">Up</option>
								</select>
							</div>
						</div>
					</div>
				</div>
				<div class="treeview js-treeview">
					<ul>
						<li>
							<div class="treeview__level" data-level="A">
								<span class="level-title">
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<input type="hidden" name="edit_taskId" value="<?php echo $taskDetail->project_task_id; ?>">
												<label for="" class="col-form-label">Task Name <span class="text-danger">*</span></label>
												<input type="text" class="inner form-control task1 task-inp" task-id="01" name="task[]" value="<?php echo $taskDetail->task_title; ?>" placeholder="Task Name" readonly />
												<input type="hidden" class="taskId" name="taskId[]" value="01">
												<input type="hidden" class="taskParent" name="taskParent[]">
											</div>
											</div>
											<div class="col-md-4">
											<div class="form-group">
												<label for="" class="col-form-label">Unit of Measurement <span class="text-danger">*</span></label>
												<input type="text" class="inner form-control" id="task_unit_of_measurement" name="task_unit_of_measurement[]" value="<?php echo $taskDetail->task_unit_of_measurement; ?>" placeholder="Unit of Measurement" />
												
											</div>
											</div>
											<div class="col-md-4">
											<div class="form-group">
												<label for="" class="col-form-label">Task Target <span class="text-danger">*</span></label>
												<input type="text" class="inner form-control" id="task_target" name="task_target[]" value="<?php echo $taskDetail->task_target; ?>" placeholder="Task Target"  />
												
											</div>
											</div>
											<div class="col-md-4">
												<div class="form-group input-daterange input-group" data-provide="datepicker">
												<label for="" class="col-form-label">Task Date <span class="text-danger">*</span></label>
												<i class="far fa-calendar-alt prefix2"></i><input type="text" class="form-control taskStartDate1 mr-2" placeholder="Start Date " name="taskStartDate[]" value="<?php echo date('d-m-Y', strtotime($taskDetail->task_start_date)); ?>" readonly />
												<i class="far fa-calendar-alt prefix1"></i><input type="text" class="form-control taskEndDate1" placeholder="End Date " name="taskEndDate[]" value="<?php echo date('d-m-Y', strtotime($taskDetail->task_end_date)); ?>" readonly />
												</div>
												</div>
												</div>
												
												</span>
												<div class="treeview__level-btns">
												<div class="btn btn-default btn-sm level-add" data-toggle="tooltip" title="Add Task"><span class="fa fa-plus"></span></div>
												
												<div class="abc">
												<div class="btn btn-default btn-sm level-same"><span>Add Same Level</span></div>
												<?php if($taskActivityCount<1){ ?>
												<div class="btn btn-default btn-sm level-sub"><span>Add Sub Level</span></div>
												<?php } ?>
												</div>
												</div>
												<span class="tsk-lbl-err tle1"></span>
												</div>
												<ul>
												</ul>
												</li>
												</ul>
												</div>
				</div>             
			</div>
		</div>
		<div class="modal-footer text-center justify-content-center">
			<img id="load_icon2" src="<?=base_url('assets/public/loading_icon.gif');?>" class="menu-icon" style="display:none">
			<button type="button" class="btn btn-primary text-center user_privilege_btn" id="addTasksSameSub">Submit</button>
		</div>
</form>												