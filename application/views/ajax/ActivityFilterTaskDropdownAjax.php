<div class="form-group bmd-form-group">
		<label for="Status" class="bmd-label-floating">Select Task</label>
		<select class="form-control" id="project_parent_task_id" name="project_parent_task_id">
			<option selected value="">Select Task</option>
			<?php if (isset($project_tasks) && !empty($project_tasks)) {
				foreach ($project_tasks as $task) { ?>
				<option value="<?=$task->project_task_id?>"><?=$task->task_title?></option>

				<?php  }  } ?>
			
		</select>
		<i class="far fa-list-alt prefix"></i>
		<span class="text-danger" id="error_project_parent_task_id"></span>
	</div>
