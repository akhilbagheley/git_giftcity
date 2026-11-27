<label for="taskname" class="col-form-label col-lg-4">Task Reference</label>
            <div class="form-group">
                 <select class="form-control"  name="project_task_id" id="project_task_id" >
                 <option value="0" selected="">Select Task</option>
			<?php
			if (isset($project_tasks) && !empty($project_tasks))
			{
				foreach ($project_tasks as $task)
					{ ?>
						<option value="<?=$task->project_task_id; ?>"><?=$task->task_title; ?></option>
						<?php
					} } ?>
                </select>
                 <span id="error_project_task_id" class="text-danger"></span>
            </div>