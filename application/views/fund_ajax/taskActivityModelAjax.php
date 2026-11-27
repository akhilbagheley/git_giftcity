<style type="text/css">
select#project_stage_id {
    border: 1px solid #60bff7;
    box-shadow: 0px 1px 2px 1px #bbbbbb;
    background: white !important;
    width: 100% !important;
        border-radius: 4px;
        font-size: 12px !important;
}

h4.card-title.mb-2 {
    font-size: 13px;
}
.btn-primary:not(:disabled):not(.disabled).active:focus, .btn-primary:not(:disabled):not(.disabled):active:focus, .show>.btn-primary.dropdown-toggle:focus{
	box-shadow: none;
}
.card-body1 table.table.task_table_list {
    margin-bottom: 0px;
}

.popMode tr th {
    padding: 12px 0px !important;
}

.popMode thead tr th {
    padding: 2px 6px !important;
    background: #3c0447;
    color: white;
    border-right: 1px solid white !important;
}
.col-md-12.pb-2.pt-2 {
    background: #999999!important;
}
#task_activity_modal .modal-header i.fa.fa-times {
    font-size: 12px;
    position: absolute;
    top: -21px;
    right: -15px !important;
    height: 24px;
    width: 24px;
    padding: 0px;
    display: flex;
    align-items: center;
    justify-content: center;
	background: #ff5c5c !important;
}
.modal-header .close {
    background: none !important;

}
</style>
	 <div class="modal-header">
	       
	        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	         <i class="fa fa-times" aria-hidden="true"></i>
	        </button>
	 </div>
	<div class="modal-body" style="font-size: 10px;">
		<div class="projectNewTask">
			<span class="select_tsk"><?php if(@$slected_milestone_type=='task'){ echo 'Select Tasks'; }else { echo 'Select Activity'; } ?></span>
			<hr class="Projecthr">
		</div>
		
		<div class="row">
		<div class="col-lg-12">      
			<input type="hidden" name="slected_milestone_type" id="slected_milestone_type" value="<?php if(isset($slected_milestone_type)){ echo $slected_milestone_type; } ?>">
			<input type="hidden" name="row_uniqid" id="row_uniqid" value="<?php if(isset($row_uniqid)){ echo $row_uniqid; } ?>">
			<input type="hidden" name="slected_ids" id="slected_ids" value="">

		
			<ul class="list-inline addTask_project_drop" style="margin-bottom: 0px;">
				<li class="list-inline-item" id="stage_dropdown"></li>
				<!--
				<li class="list-inline-item"><h4 class="card-title mb-2">Stage Name:</h4></li>
				<li class="list-inline-item">
					<div class="form-group bmd-form-group">
						<select class="form-control" id="project_stage_id" name="project_stage_id">
						<option value="">Select Project Stage</option>
						<option value="4">Construction</option>
						</select>
					</div>
				</li>
				-->
				<li class="list-inline-item"><h4 class="card-title mb-2">Stage Name:</h4></li>
				<li class="list-inline-item">
					<div class="form-group bmd-form-group">
						<select class="form-control" id="project_stage_id" name="project_stage_id">
							<option value="">Select Project Stage</option>
						<?php
						if (isset($stage_list) && !empty($stage_list))
						{
							foreach ($stage_list as $stageVal)
								{ ?>
								<option value="<?=$stageVal->project_stage_id; ?>" <?php if($stageVal->project_stage_id==$selected_project_stage_id){ echo 'selected'; } ?>><?=$stageVal->stage_name; ?></option>
								<?php
							} } ?>
						</select>
					</div>
				</li>
				
				<li class="list-inline-item" id="track_dropdown"></li>
				<?php if($selected_project_track_id!=0){ ?>
					<li class="list-inline-item"><h4 class="card-title mb-2">Track Name:</h4></li>
					<li class="list-inline-item">
					<div class="form-group bmd-form-group">
						<select class="form-control ml-0" style="width:202px" name="project_track_id" id="project_track_id" onchange="changeTrack(this)" required="">
							<option value="0" selected="">Select Track Name...</option>
							<?php
							if (isset($project_tracks) && !empty($project_tracks))
							{
								foreach ($project_tracks as $project_track)
									{ ?>
										<option value="<?=$project_track->project_track_id; ?>" <?php if($project_track->project_track_id==$selected_project_track_id){ echo 'selected';}?>><?=$project_track->project_track_title; ?></option>
										<?php
									} } ?>
								</select>
							</div>
						</li>
				<?php } ?>		
				<!--
				<li class="list-inline-item"><h4 class="card-title mb-2">Track Name:</h4></li>
				<li class="list-inline-item">
					<div class="form-group bmd-form-group">
						<select class="form-control ml-0" style="width:202px" name="project_track_id" id="project_track_id" onchange="changeTrack(this)" required="">
							<option value="0" selected="">Select Track Name...</option>
							<option value="1">Enabling Works &amp; Mobilization</option>
							<option value="2">Drawings | Submittal &amp; Approvals for all Specialized Agencies</option>
							<option value="3">Procurement</option>
							<option value="4">Mockup</option>
							<option value="5">External Events</option>
							<option value="6">Building Work</option>
						</select>
					</div>
				</li>
				-->
				<li class="list-inline-item" style="float: right;">
				<!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="closed_mdl">
				  <span aria-hidden="true">×</span>
				</button> -->
				</li>
			</ul>
					</div>
				</div>
				<div class="row">
				
					 <div class="col-lg-12" id="show_msg" >
						<div class="card" style="margin-bottom: 0px;background: #f6f6f6;box-shadow: none;">
							<div class="card-body message_data text-center" style="color: #ccc;    padding: 0px;">
								<p><i class="fas fa-info-circle fa-4x"></i></p>
								<p>Select the Project name &amp; corresponding stage from the drop down menu to update the progress of an <?php if(@$slected_milestone_type=='task'){ echo 'tasks'; }else { echo 'activity'; } ?></p>
							</div>
						</div>
					</div>
					<div class="col-lg-4">
						<div class="card">
							<div id="task_sidebar">

                            </div>	
						</div>
					</div>
	
	<div class="col-lg-8" style="padding-left: 0px; /* padding-bottom: 0px; */">
		<div class="card ">
		
			<div class="card-body1">
				<div id="ajax_view"> </div>

				<!-- <div class="row justify-content-end activity-form-next-btn" style="display: none">
					<div class="col-lg-12 text-right" style=" right: 0; left: 0; height: 30px; bottom: 0px; margin-right: 15px ">
						<ul class="list-inline">

							<li class="list-inline-item">
								
							</li>

						</ul>
					</div>
				</div> -->
			</div>
		
		</div>
	</div>
	</div>
	</div>
		<ul class="list-inline text-center" >
			<li class="list-inline-item">
				<button class="btn btn-primary updateActivity" name="saveSelectedTaskActivity" id="saveSelectedTaskActivity" type="button" value="Add Selected Tasks" style="font-size: 10px;">Add Selected Item </button>
			</li>
		</ul>
		
	</div>

