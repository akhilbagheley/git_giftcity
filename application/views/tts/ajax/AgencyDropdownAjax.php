<label for="taskname" class="col-form-label col-lg-4">Partner Name</label>
<div class="form-group">
	<select class="form-control" name="agency_id" id="agency_id" >
		<option value="0">Select Partner</option> 
		<?php if (isset($project_agency) && !empty($project_agency)) {
			foreach ($project_agency as $agency) {

				?>
				<option value="<?=$agency->agency_id;?>"><?=$agency->agency_name;?>
				</option>
			<?php }
		} ?> 
			</select>
			<span id="error_project_agency_id" class="text-danger"></span>
		</div>



