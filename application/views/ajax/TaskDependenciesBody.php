<head>
	<style>
	select {
    background: none !important;
    border: 1px solid #50a5f1 !important;
}
/* a.btn {
    background: none !important; 
    border: none;
} */
.select2-container--default .select2-selection--multiple {
    border-width: 2px;
    border: 1px solid #50a5f1 !important;
}
a#fold_p {
    background: #f1b44c !important;
}
</style>
	</head>
<?php if(!empty($dependentTaskList)){ 
	
?>
<label>List of Dependencies</label>
<?php } ?>
<div class="row">
	<?php 
		if(!empty($dependentTaskList)){
			foreach ($dependentTaskList as $key => $dependent) { ?>
			<div class="col-md-12 dependent dependent-<?=$key?>">
				<div class="row">
					<div class="col-md-4 d-none">
						<div class="form-group">
							<input class="form-control" list="brow" value="<?=$dependent->project_title?>" placeholder="Select Suvidha Centre" readonly="">   
						</div>
					</div>
					<div class="col-md-3 d-none">
					<div class="form-group">
					<input class="form-control" value="<?=$dependent->stage_name?>" list="brow1" placeholder="No Stage Available" readonly="">
					</div>
					</div>
					<div class="col-md-3 d-none">
					<div class="form-group">
					<input class="form-control" value="<?=$dependent->project_track_title?>" list="brow1" placeholder="No Track Available" readonly="">
					</div>
					</div>
					<div class="col-md-6">
					<div class="form-group" >
					<input class="form-control" value="<?=($dependent->flow_type=='FS')?'Starts on Completion of':'Starts on Start of'?>" list="brow2" placeholder="No Task Available" readonly=""> 
					</div>
					</div>

					<div class="col-md-5">
					<div class="form-group">
					<input class="form-control" value="<?=$dependent->task_title?>" list="brow2" placeholder="No Task Available" readonly=""> 
					</div>
					</div>

					
					
					<div class="col-md-1">
					<div class="form-group"><a href="javascript:void(0)" class="btn text-danger delete-dependent" data-ele-key="<?=$dependent->project_task_dependencies_id?>"><i class="fas fa-trash-alt"></i></a></div>
					
					</div>
					</div>
					</div>
					<?php } } ?>
					<div class="col-md-12">
					<div class="row">
					<div class="col-md-12 text-center" style="color: #ccc"> <i class="fas fa-info-circle"></i> <span id="textChange"> Click on the Add Dependency icon to map the task of the dependent Suvidha Centre with this task. </span></div>
					</div>
					</div>
					</div>
					
					<div class="row">
					<div class="col-md-12 mb-3 mt-3">
					<a class="btn btn-primary btn-sm btn-dependencies" id="fold_p"><i class="fas fa-plus"></i> Add Dependencies</a>
					<span id="task_link_err" style="color:red"> </span>
					</div>
					</div>
					<div class="dependencies-from-wrapper-main" style="display:none"> 
					<form name="task_dependencies" id="task_linking" method="post">
					<input type="hidden" id="project_id" name="project_id" value="<?php echo @$taskDetail->project_id; ?>">
					<input type="hidden" id="project_task_id_new" name="project_task_id_new" value="<?php echo @$taskDetail->project_task_id; ?>">
					<div class=" dependencies-from-wrapper">
					<div class="row project-row project-row-0" data-row="0">
					<div class="col-md-11">
					<div class="row">
					<div class="col-md-4 d-none">
					<div class="form-group">
					<select class="form-control projects project-0" name="project[]">
					<option value="0">Select Project</option>
					<?php foreach ($projects as $key => $project): ?>
					<option value="<?=$project->project_id?>" selected><?=$project->project_title?></option>
					<?php endforeach ?>
					</select>
					<span class="error" style="color:red" > </span>
					</div>
					</div>
					<div class="col-md-6 d-none">
					<div class="form-group">
					<select class="form-control stage stage-0" name="stage[]">
					<option value="0">Select Stage</option>
					<?php foreach ($stage_list as $key => $stage): ?>
					<option value="<?=$stage->project_stage_id?>"><?=$stage->stage_name?></option>
					<?php endforeach ?>
					</select>
					<span class="error" style="color:red" > </span>
					</div>
					</div>
					
					<div class="col-md-3 d-none">
					<div class="form-group">
					<select class="form-control track track-0" name="track[]">
					<option value="0">Select Track</option>
					</select>
					</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<select class="form-control " name="flow_type" >
								<option value="0">Select Dependency Type</option>
								<option value="FS">Starts on Completion of</option>
								<!-- <option value="SF">On Start of</option> -->
								<option value="SS">Starts on Start of</option>
								<!-- <option value="FF">Finishes With</option> -->
							</select>
						</div>  
					</div>
					<div class="col-md-6">
						<input type="hidden" name="unique_ref[]" value="0">
						<div class="form-group">
							<select class="form-control js-select2 task task-0" id="dependingTask" name="task[0][]" multiple="multiple" >
								<option value="0">Select Task/Sub-Task</option>
							</select>
						</div>  
					</div>

					
					</div>
					</div>
					<div class="col-md-1">
					<div class="form-group">
					<!-- <a href="javascript:void(0)" id="add-project" class="btn text-success add_to_this" ><i class="fas fa-plus"></i></a> -->
					</div>
					</div>
					</div>
					
					</div>
					<div class="row">
					<div class="col-md-12 text-center">
					<img id="load_icon" style="display: none" src="<?=base_url('assets/public/loading_icon.gif');?>" class="menu-icon">
					<button type="submit" value="Save" id="saveTaskLinking" class="btn btn-primary text-center w-25"> <?php if(!empty($dependentTaskList)){ echo 'Update'; }else{ echo 'Save'; } ?></button>
					
					</div>
					
					</div>
					</form>
					</div>					