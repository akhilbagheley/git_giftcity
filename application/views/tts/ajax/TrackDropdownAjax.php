<label for="taskname" class="col-form-label col-lg-4">Track Name</label>
            <div class="form-group">
                 <select class="form-control" name="project_track_id" id="project_track_id" onchange="changeTrack(this)">
                 <option value="0" selected="">Select Track</option>
			<?php
			if (isset($project_tracks) && !empty($project_tracks))
			{
				foreach ($project_tracks as $project_track)
					{ ?>
						<option value="<?=$project_track->project_track_id; ?>"><?=$project_track->project_track_title; ?></option>
						<?php
					} } ?>
                </select>
                <span id="error_project_track_id" class="text-danger"></span>
            </div>