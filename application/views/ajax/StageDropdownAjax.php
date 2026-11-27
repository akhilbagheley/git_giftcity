<p class="card-title mb-2 mt-1 mr-4 text-nowrap">Stage Name</p>
<div class="form-group bmd-form-group w-100">
	<select class="form-control w-100 m-0" id="project_stage_id" name="project_stage_id">
		<option value="">Select Stage</option>
		<?php
			if (isset($stage_list) && !empty($stage_list))
			{
				foreach ($stage_list as $stageVal)
				{ ?>
				<option value="<?=$stageVal->project_stage_id; ?>" selected><?=$stageVal->stage_name; ?></option>
				<?php
				} } ?>
	</select>
</div>


