<p class="card-title mb-2 text-light mt-1 mr-4 text-nowrap">Track Name</h4>
<div class="form-group bmd-form-group">
	<select class="form-control ml-0" style="width:202px" name="project_track_id" id="project_track_id" onchange="changeTrack(this)" required="">
		<option value="0" selected="">Select Track Name...</option>
		<?php
			if (isset($project_tracks) && !empty($project_tracks))
			{
				foreach ($project_tracks as $project_track)
				{ ?>
				<option value="<?=$project_track->project_track_id; ?>"><?=$project_track->project_track_title; ?></option>
				<?php
				} } ?>
	</select>
</div>

