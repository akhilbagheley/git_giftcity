<style type="text/css">
	.modal-content {
		border: none;
	}
</style>

<div class="row">

	<?php if (isset($user) && !empty($user)) { ?>
		<div class="col-sm-12"><strong>User : <span> <?= $user->user_full_name; ?></strong></span></div>
		<input type="hidden" name="user_id" value="<?= $user->user_id; ?>">
		<div class="col-sm-12"><strong>Agency : </strong><span> <?= $agency_name->agency_name; ?></span></div>
		<div class="col-sm-12"><strong>Email : </strong><span> <?php echo $user->user_email; ?></span></div>
	<?php } ?>

	<div class="col-sm-12 mt-1"><span id="error_user_privilage" class="text-danger"></span></div>

	<div class="col-md-12">
		<div class="row" style="height: 300px; overflow-y: scroll;">



			<?php if (!empty($login_user_privilege) && ($login_user_privilege->cm_dashboard == 1 || $login_user_privilege->ps_dashboard == 1 || $login_user_privilege->officer_dashboard_menu == 1  || $login_user_privilege->simhasth_fund_dashboard == 1)) { ?>
				<div class="col-md-12">
					<fieldset>
						<div class="row">

							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" <?php if (
																						!empty($user) &&
																						$user->user_id == $this->session->userdata('cv_user_id')
																					) echo
																					"disabled"; ?> /><strong> Dashboard </strong></label>
							</div>
							<?php if ($login_user_privilege && $login_user_privilege->cm_dashboard == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" class="children" value="1" name="cm_dashboard" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->cm_dashboard == 1) echo "checked"; ?>> CM Dashboard</label>
								</div>
							<?php }
							if ($login_user_privilege && $login_user_privilege->ps_dashboard == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" value="1" class="children" name="ps_dashboard" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->ps_dashboard == 1) echo "checked"; ?>> PS Dashboard</label>
								</div>
							<?php }
							if ($login_user_privilege && $login_user_privilege->officer_dashboard_menu == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" value="1" class="children" name="officer_dashboard_menu" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && ($user_privilege->officer_dashboard_menu == 1 || $user_privilege->officer_dashboard == 1)) echo "checked"; ?>> Officer's Dashboard</label>

								</div>
							<?php }
							if ($login_user_privilege && $login_user_privilege->simhasth_fund_dashboard == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" value="1" class="children" name="simhasth_fund_dashboard" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->simhasth_fund_dashboard == 1) echo "checked"; ?>> Simhasth Fund Dashboard</label>

								</div>

							<?php }
							if ($login_user_privilege && $login_user_privilege->atr_dashboard == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" value="1" class="children" name="atr_dashboard" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->simhasth_fund_dashboard == 1) echo "checked"; ?>> Inspection(ATR) Dashboard</label>

								</div>
							<?php } ?>


						</div>
					</fieldset>
				</div>
			<?php } ?>
			<!-- tasks Access -->
			<?php if (!empty($login_user_privilege) && ($login_user_privilege->add_task == 1 || $login_user_privilege->edit_task == 1 || $login_user_privilege->delete_task == 1)) { ?>
				<div class="col-md-12">


					<fieldset>


						<div class="row">

							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" <?php if (
																						!empty($user) &&
																						$user->user_id == $this->session->userdata('cv_user_id')
																					) echo
																					"disabled"; ?> /><strong> Task </strong></label>
							</div>
							<?php if ($login_user_privilege && $login_user_privilege->add_task == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" class="children" value="1" name="add_task" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->add_task == 1) echo "checked"; ?>> Add Task</label>
								</div>
							<?php }
							if ($login_user_privilege && $login_user_privilege->edit_task == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" value="1" class="children" name="edit_task" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->edit_task == 1) echo "checked"; ?>> Edit Task</label>
								</div>
							<?php }
							if ($login_user_privilege && $login_user_privilege->delete_task == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" value="1" class="children" name="delete_task" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->delete_task == 1) echo "checked"; ?>> Delete Task</label>

								</div>
							<?php } ?>


						</div>
					</fieldset>
				</div>
			<?php } ?>


			<!-- activity access -->
			<?php if (!empty($login_user_privilege) && ($login_user_privilege->add_activity == 1 || $login_user_privilege->edit_activity == 1 || $login_user_privilege->delete_activity == 1 || $login_user_privilege->increase_progress == 1)) { ?>
				<div class="col-md-12 mt-3">


					<fieldset>


						<div class="row">

							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> Activity</strong></label>
							</div>
							<?php if ($login_user_privilege && $login_user_privilege->add_activity == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" class="children" value="1" name="add_activity" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->add_activity == 1) echo "checked"; ?>> Add Activity</label>
								</div>
							<?php }
							if ($login_user_privilege && $login_user_privilege->edit_activity == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" value="1" class="children" name="edit_activity" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->edit_activity == 1) echo "checked"; ?>> Edit Activity</label>
								</div>
							<?php }
							if ($login_user_privilege && $login_user_privilege->delete_activity == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" value="1" class="children" name="delete_activity" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->delete_activity == 1) echo "checked"; ?>> Delete Activity</label>

								</div>
							<?php }
							if ($login_user_privilege && $login_user_privilege->decrease_progress == 1) { ?>
								<div class="col-sm-6">
									<label><input type="checkbox" value="1" class="children" name="decrease_progress" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->decrease_progress == 1) echo "checked"; ?>> Decrease Progress</label>

								</div>

							<?php } ?>

						</div>
					</fieldset>
				</div>
			<?php } ?>

			<?php if (!empty($login_user_privilege) && ($login_user_privilege->add_update_project_plan == 1 || $login_user_privilege->update_physical_progress == 1)) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> Project Plan</strong></label>
							</div>
							<?php if ($login_user_privilege && $login_user_privilege->add_update_project_plan == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" class="children" value="1" name="add_update_project_plan" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->add_update_project_plan == 1) echo "checked"; ?>>Add/Update Project Plan</label>
								</div>
							<?php }
							if ($login_user_privilege && $login_user_privilege->update_physical_progress == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" value="1" class="children" name="update_physical_progress" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->update_physical_progress == 1) echo "checked"; ?>>Update Physical Progress</label>
								</div>
							<?php } ?>

						</div>
					</fieldset>
				</div>
			<?php } ?>

			<!-- agency access -->
			<?php if (!empty($login_user_privilege) && ($login_user_privilege->add_agency == 1 || $login_user_privilege->update_agency == 1)) { ?>

				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">

							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> Agency</strong></label>
							</div>
							<?php if ($login_user_privilege && $login_user_privilege->add_agency == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" class="children" value="1" name="add_agency" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->add_agency == 1) echo "checked"; ?>> Add Agency</label>
								</div>
							<?php }
							if ($login_user_privilege && $login_user_privilege->update_agency == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" value="1" class="children" name="update_agency" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->update_agency == 1) echo "checked"; ?>> Update Agency</label>
								</div>
							<?php } ?>
						</div>
					</fieldset>
				</div>
			<?php } ?>

			<!-- project Access -->
			<?php if (!empty($login_user_privilege) && ($login_user_privilege->add_project == 1 || $login_user_privilege->update_project == 1)) { ?>

				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">

							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> Monitoring</strong></label>
							</div>
							<?php if ($login_user_privilege && $login_user_privilege->add_project == 1) { ?>
								<div class="col-sm-4 d-flex text-nowrap">
									<label><input type="checkbox" class="children" value="1" name="add_project" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->add_project == 1) echo "checked"; ?>> Add Project</label>
								</div>
							<?php }
							if ($login_user_privilege && $login_user_privilege->update_project == 1) { ?>
								<div class="col-sm-4 d-flex text-nowrap">
									<label><input type="checkbox" value="1" class="children" name="update_project" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->update_project == 1) echo "checked"; ?>> Update Project </label>
								</div>
							<?php }
							?>

							<?php if ($login_user_privilege && $login_user_privilege->update_project_feature == 1) { ?>
								<div class="col-sm-4 d-flex text-nowrap">
									<label><input type="checkbox" value="1" class="children" name="update_project_feature" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && isset($user_privilege->update_project_feature) && $user_privilege->update_project_feature == 1) echo "checked"; ?>> Update Project features</label>
								</div>
							<?php }
							?>

							<!-- section project approval-->
							<?php if ($login_user_privilege && $login_user_privilege->add_project_approval == 1) { ?>
								<div class="col-sm-4 d-flex text-nowrap">
									<label><input type="checkbox" value="1" class="children" name="add_project_approval" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->add_project_approval == 1) echo "checked"; ?>> Project Approval</label>
								</div>
							<?php } ?>

							<!-- end project approvals-->

							<!-- section Details project Report-->
							<?php if ($login_user_privilege && $login_user_privilege->add_project_detailed_report == 1) { ?>
								<div class="col-sm-4 d-flex text-nowrap">
									<label><input type="checkbox" value="1" class="children" name="add_project_detailed_report" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->add_project_detailed_report == 1) echo "checked"; ?>> Details Project Report</label>
								</div>
							<?php } ?>
							<!-- end Details project Report-->

							<!-- section land Acquisition-->
							<?php if ($login_user_privilege && $login_user_privilege->add_project_land_acquisition == 1) { ?>
								<div class="col-sm-4 d-flex text-nowrap">
									<label><input type="checkbox" value="1" class="children" name="add_project_land_acquisition" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->add_project_land_acquisition == 1) echo "checked"; ?>> Land Acquisition</label>
								</div>
							<?php } ?>
							<!-- end section land Acquisition-->

							<!-- section Tech Administrative Approval-->
							<?php if ($login_user_privilege && $login_user_privilege->add_project_tech_adminstrative == 1) { ?>
								<div class="col-sm-4 d-flex text-nowrap">
									<label><input type="checkbox" value="1" class="children" name="add_project_tech_adminstrative" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->add_project_tech_adminstrative == 1) echo "checked"; ?>> Tech Administrative Approval</label>
								</div>
							<?php } ?>
							<!-- end section Tech Administrative Approval-->

							<!-- section Tender process-->
							<?php if ($login_user_privilege && $login_user_privilege->add_project_tender == 1) { ?>
								<div class="col-sm-4 d-flex text-nowrap">
									<label><input type="checkbox" value="1" class="children" name="add_project_tender" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->add_project_tender == 1) echo "checked"; ?>> Tender process</label>
								</div>
							<?php } ?>
							<!-- end section Tender process-->

							<!-- section work process-->
							<?php if ($login_user_privilege && $login_user_privilege->add_project_work_process == 1) { ?>
								<div class="col-sm-4 d-flex text-nowrap">
									<label><input type="checkbox" value="1" class="children" name="add_project_work_process" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->add_project_work_process == 1) echo "checked"; ?>> Work Process</label>
								</div>
							<?php } ?>
							<!-- end section work process-->

							<!-- section fund breakup-->
							<?php if ($login_user_privilege && $login_user_privilege->add_fund_breakup == 1) { ?>
								<div class="col-sm-4 d-flex text-nowrap">
									<label><input type="checkbox" value="1" class="children" name="add_fund_breakup" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->add_fund_breakup == 1) echo "checked"; ?>> Fund Breakup</label>
								</div>
							<?php } ?>
							<!-- end section fund breakup-->

							<!-- section project Dependencies-->
							<?php if ($login_user_privilege && $login_user_privilege->add_project_dependencies == 1) { ?>
								<div class="col-sm-4 d-flex text-nowrap">
									<label><input type="checkbox" value="1" class="children" name="add_project_dependencies" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->add_project_dependencies == 1) echo "checked"; ?>> Project Dependencies</label>
								</div>
							<?php } ?>
							<!-- end section project Dependencies-->

							<!-- section contact information-->
							<?php if ($login_user_privilege && $login_user_privilege->add_project_contact_info == 1) { ?>
								<div class="col-sm-4 d-flex text-nowrap">
									<label><input type="checkbox" value="1" class="children" name="add_project_contact_info" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->add_project_contact_info == 1) echo "checked"; ?>> Contact Information</label>
								</div>
							<?php } ?>
							<!-- end section contact information-->

							<!-- section project location and cordinatres-->
							<?php if ($login_user_privilege && $login_user_privilege->add_project_location_coordinate == 1) { ?>
								<div class="col-sm-4 d-flex text-nowrap">
									<label><input type="checkbox" value="1" class="children" name="add_project_location_coordinate" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->add_project_location_coordinate == 1) echo "checked"; ?>> Project Location / Cordinates</label>
								</div>
							<?php } ?>
							<!-- end section project location and cordinatres-->

							<!-- section other project dependencies-->
							<?php if ($login_user_privilege && $login_user_privilege->add_project_oth_dependencies == 1) { ?>
								<div class="col-sm-4 d-flex text-nowrap">
									<label><input type="checkbox" value="1" class="children" name="add_project_oth_dependencies" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->add_project_oth_dependencies == 1) echo "checked"; ?>> Other Project Dependencies</label>
								</div>
							<?php } ?>
							<!-- end section other project dependencies-->
							<?php if ($login_user_privilege && $login_user_privilege->project_remarks == 1) { ?>
								<div class="col-sm-4 d-flex text-nowrap">
									<label><input type="checkbox" value="1" class="children" name="project_remarks" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && isset($user_privilege->project_remarks) && $user_privilege->project_remarks == 1) echo "checked"; ?>> Project Remrks</label>
								</div>
							<?php } ?>
							<?php if ($login_user_privilege && $login_user_privilege->project_docuemnts == 1) { ?>
								<div class="col-sm-4 d-flex text-nowrap">
									<label><input type="checkbox" value="1" class="children" name="project_docuemnts" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && isset($user_privilege->project_docuemnts) && $user_privilege->project_docuemnts == 1) echo "checked"; ?>> Project Documents</label>
								</div>
							<?php } ?>
							<?php if ($login_user_privilege && $login_user_privilege->project_photos == 1) { ?>
								<div class="col-sm-4 d-flex text-nowrap">
									<label><input type="checkbox" value="1" class="children" name="project_photos" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && isset($user_privilege->project_photos) && $user_privilege->project_photos == 1) echo "checked"; ?>> Project Photos</label>
								</div>
							<?php } ?>
							<?php if ($login_user_privilege && $login_user_privilege->project_nocs == 1) { ?>
								<div class="col-sm-4 d-flex text-nowrap">
									<label><input type="checkbox" value="1" class="children" name="project_nocs" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && isset($user_privilege->project_nocs) && $user_privilege->project_nocs == 1) echo "checked"; ?>> Project NOC's</label>
								</div>
							<?php } ?>
							<?php if ($login_user_privilege && $login_user_privilege->project_is_critical_input == 1) { ?>
								<div class="col-sm-4 d-flex text-nowrap">
									<label><input type="checkbox" value="1" class="children" name="project_is_critical_input" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && isset($user_privilege->project_is_critical_input) && $user_privilege->project_is_critical_input == 1) echo "checked"; ?>> Project Critical Update</label>
								</div>
							<?php } ?>
						</div>
					</fieldset>
				</div>
			<?php } ?>

			<!-- user Access -->
			<?php if (!empty($login_user_privilege) && ($login_user_privilege->add_user == 1 || $login_user_privilege->update_user == 1 || $login_user_privilege->delete_user == 1)) { ?>

				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">

							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> User</strong></label>
							</div>
							<?php if ($login_user_privilege && $login_user_privilege->add_user == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" class="children" value="1" name="add_user" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->add_user == 1) echo "checked"; ?>> Add User</label>
								</div>
							<?php }
							if ($login_user_privilege && $login_user_privilege->update_user == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" value="1" class="children" name="update_user" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->update_user == 1) echo "checked"; ?>> Update User</label>
								</div>
							<?php }
							if ($login_user_privilege && $login_user_privilege->delete_user == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" value="1" class="children" name="delete_user" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->delete_user == 1) echo "checked"; ?>> Delete User</label>
								</div>

							<?php }  ?>

						</div>
					</fieldset>
				</div>
			<?php } ?>

			<!-- Category Access -->

			<?php if (!empty($login_user_privilege) && ($login_user_privilege->add_category == 1 || $login_user_privilege->update_category == 1 || $login_user_privilege->delete_category == 1)) { ?>

				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">

							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> Category</strong></label>
							</div>
							<?php if (!empty($login_user_privilege) && $login_user_privilege->add_category == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" class="children" value="1" name="add_category" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (!empty($user_privilege) && $user_privilege->add_category == 1) echo "checked"; ?>> Add Category</label>
								</div>
							<?php }
							if (!empty($login_user_privilege) && $login_user_privilege->update_category == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" value="1" class="children" name="update_category" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (!empty($user_privilege) && $user_privilege->update_category == 1) echo "checked"; ?>> Update Category</label>
								</div>
							<?php }
							if (!empty($login_user_privilege) && $login_user_privilege->delete_category == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" value="1" class="children" name="delete_category" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (!empty($user_privilege) && $user_privilege->delete_category == 1) echo "checked"; ?>> Delete Category</label>
								</div>
							<?php }  ?>

						</div>
					</fieldset>
				</div>
			<?php } ?>

			<!--end Category -->

			<!-- Stage Access -->
			<?php if (!empty($login_user_privilege) && ($login_user_privilege->add_stage == 1 || $login_user_privilege->update_stage == 1)) { ?>

				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">

							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> Stage</strong></label>
							</div>
							<?php if ($login_user_privilege && $login_user_privilege->add_stage == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" class="children" value="1" name="add_stage" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->add_stage == 1) echo "checked"; ?>> Add Stage</label>
								</div>
							<?php }
							if ($login_user_privilege && $login_user_privilege->update_stage == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" value="1" class="children" name="update_stage" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->update_stage == 1) echo "checked"; ?>> Update Stage</label>
								</div>
							<?php }  ?>

						</div>
					</fieldset>
				</div>
			<?php } ?>

			<!-- TTS Access -->
			<?php if (!empty($login_user_privilege) && ($login_user_privilege->create_tts_task == 1 || $login_user_privilege->update_tts_task == 1 || $login_user_privilege->delete_tts_task == 1)) { ?>

				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">

							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> ATS</strong></label>
							</div>
							<?php if ($login_user_privilege && $login_user_privilege->create_tts_task == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" class="children" value="1" name="create_tts_task" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->create_tts_task == 1) echo "checked"; ?>> Create Ticket</label>
								</div>
							<?php }
							if ($login_user_privilege && $login_user_privilege->update_tts_task == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" value="1" class="children" name="update_tts_task" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->update_tts_task == 1) echo "checked"; ?>> Update Ticket</label>
								</div>
							<?php }
							if ($login_user_privilege && $login_user_privilege->delete_tts_task == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" value="1" class="children" name="delete_tts_task" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->delete_tts_task == 1) echo "checked"; ?>> Delete Ticket</label>
								</div>

							<?php } ?>
						</div>
					</fieldset>
				</div>

			<?php } ?>

			<!-- DMS Access -->
			<?php if (!empty($login_user_privilege) && ($login_user_privilege->view_dms == 1 || $login_user_privilege->download_dms == 1 || $login_user_privilege->add_dms == 1)) { ?>

				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">

							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> DMS</strong></label>
							</div>
							<?php if ($login_user_privilege && $login_user_privilege->add_dms == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" class="children" value="1" name="add_dms" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->add_dms == 1) echo "checked"; ?>> Add Document</label>
								</div>
							<?php }
							if ($login_user_privilege && $login_user_privilege->view_dms == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" value="1" class="children" name="view_dms" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->view_dms == 1) echo "checked"; ?>> View Document</label>
								</div>
							<?php }
							if ($login_user_privilege && $login_user_privilege->download_dms == 1) { ?>
								<!-- <div class="col-sm-4">
									<label><input type="checkbox" value="1" class="children" name="download_dms" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->download_dms == 1) echo "checked"; ?>> Download DMS</label>
								</div> -->

							<?php } ?>
						</div>
					</fieldset>
				</div>

			<?php } ?>

			<!-- Invoice Access -->
			<?php if (!empty($login_user_privilege) && ($login_user_privilege->invoice_dashboard == 1 || $login_user_privilege->add_invoice == 1 || $login_user_privilege->edit_invoice == 1 || $login_user_privilege->process_invoice == 1 || $login_user_privilege->delete_invoice == 1)) { ?>

				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> Invoice</strong></label>
							</div>
							<?php if ($login_user_privilege && $login_user_privilege->invoice_dashboard == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" class="children" value="1" name="invoice_dashboard" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->invoice_dashboard == 1) echo "checked"; ?>>Invoice Dashboard</label>
								</div>
							<?php }
							if ($login_user_privilege && $login_user_privilege->add_invoice == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" value="1" class="children" name="add_invoice" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->add_invoice == 1) echo "checked"; ?>> Add Invoice</label>
								</div>
							<?php }
							if ($login_user_privilege && $login_user_privilege->edit_invoice == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" value="1" class="children" name="edit_invoice" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->edit_invoice == 1) echo "checked"; ?>>Edit Invoice</label>
								</div>

							<?php }
							if ($login_user_privilege && $login_user_privilege->process_invoice == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" value="1" class="children" name="process_invoice" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->process_invoice == 1) echo "checked"; ?>>Process Invoice</label>
								</div>

							<?php }
							if ($login_user_privilege && $login_user_privilege->delete_invoice == 1) { ?>
								<div class="col-sm-4">
									<label><input type="checkbox" value="1" class="children" name="delete_invoice" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->delete_invoice == 1) echo "checked"; ?>>Delete Invoice</label>
								</div>
							<?php }
							?>
						</div>
					</fieldset>
				</div>







			<?php } ?>



			<?php

			//print_r($user_privilege);
			if (!empty($login_user_privilege) && (
				$login_user_privilege->add_tpi == 1 ||
				$login_user_privilege->delete_tpi == 1 ||
				$login_user_privilege->add_tp_qa_plan == 1 ||
				$login_user_privilege->edit_tp_qa_plan == 1 ||
				$login_user_privilege->delete_tp_qa_plan == 1 ||
				$login_user_privilege->add_tp_qa_category == 1 ||
				$login_user_privilege->add_tp_qa_map_project_cat == 1
			)) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> Third Party Quality Audit </strong></label>
							</div>

							<!-- Add Plan -->
							<?php if ($login_user_privilege && isset($login_user_privilege->add_tp_qa_plan) && $login_user_privilege->add_tp_qa_plan == 1) { ?>
								<div class="col-sm-6">
									<label><input type="checkbox" class="children" value="1" name="add_tp_qa_plan" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege->add_tp_qa_plan) && $user_privilege->add_tp_qa_plan == 1) echo "checked"; ?>>Add Third Party Quality Audit Plan</label>
								</div>
							<?php } ?>

							<!-- Edit Plan (NEW) -->
							<?php if ($login_user_privilege && isset($login_user_privilege->edit_tp_qa_plan) && $login_user_privilege->edit_tp_qa_plan == 1) { ?>
								<div class="col-sm-6">
									<label><input type="checkbox" class="children" value="1" name="edit_tp_qa_plan" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege->edit_tp_qa_plan) && $user_privilege->edit_tp_qa_plan == 1) echo "checked"; ?>>Edit Third Party Quality Audit Plan</label>
								</div>
							<?php } ?>

							<!-- Delete Plan (NEW) -->
							<?php if ($login_user_privilege && isset($login_user_privilege->delete_tp_qa_plan) && $login_user_privilege->delete_tp_qa_plan == 1) { ?>
								<div class="col-sm-6">
									<label><input type="checkbox" class="children" value="1" name="delete_tp_qa_plan" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege->delete_tp_qa_plan) && $user_privilege->delete_tp_qa_plan == 1) echo "checked"; ?>>Delete Third Party Quality Audit Plan</label>
								</div>
							<?php } ?>

							<!-- Add Category -->
							<?php if ($login_user_privilege && isset($login_user_privilege->add_tp_qa_category) && $login_user_privilege->add_tp_qa_category == 1) { ?>
								<div class="col-sm-6">
									<label><input type="checkbox" class="children" value="1" name="add_tp_qa_category" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege->add_tp_qa_category) && $user_privilege->add_tp_qa_category == 1) echo "checked"; ?>>Add Quality Audit Category </label>
								</div>
							<?php } ?>

							<!-- Map Category -->
							<?php if ($login_user_privilege && isset($login_user_privilege->add_tp_qa_map_project_cat) && $login_user_privilege->add_tp_qa_map_project_cat == 1) { ?>
								<div class="col-sm-6">
									<label><input type="checkbox" class="children" value="1" name="add_tp_qa_map_project_cat" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege->add_tp_qa_map_project_cat) && $user_privilege->add_tp_qa_map_project_cat == 1) echo "checked"; ?>>Add Quality Audit Category Map Project </label>
								</div>
							<?php } ?>

							<!-- Add TPI Report -->
							<?php if ($login_user_privilege && isset($login_user_privilege->add_tpi) && $login_user_privilege->add_tpi == 1) { ?>
								<div class="col-sm-6">
									<label><input type="checkbox" class="children" value="1" name="add_tpi" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege->add_tpi) && $user_privilege->add_tpi == 1) echo "checked"; ?>>Add TPI Report</label>
								</div>
							<?php } ?>

							<!-- Delete TPI Report -->
							<?php if ($login_user_privilege && isset($login_user_privilege->delete_tpi) && $login_user_privilege->delete_tpi == 1) { ?>
								<div class="col-sm-6">
									<label><input type="checkbox" value="1" class="children" name="delete_tpi" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege->delete_tpi) && $user_privilege->delete_tpi == 1) echo "checked"; ?>> Delete TPI Report</label>
								</div>
							<?php } ?>

						</div>
					</fieldset>
				</div>
			<?php } ?>

			<?php if (!empty($login_user_privilege) && ($login_user_privilege->view_report == 1 || $login_user_privilege->download_report == 1)) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> Reports </strong></label>
							</div>
							<?php if ($login_user_privilege && $login_user_privilege->view_report == 1) { ?>
								<div class="col-sm-6">
									<label><input type="checkbox" class="children" value="1" name="view_report" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->view_report == 1) echo "checked"; ?>>View Reports</label>
								</div>
							<?php }
							if ($login_user_privilege && $login_user_privilege->download_report == 1) { ?>
								<div class="col-sm-6">
									<label><input type="checkbox" value="1" class="children" name="download_report" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->download_report == 1) echo "checked"; ?>> Download Reports</label>
								</div>
							<?php } ?>
						</div>
					</fieldset>
				</div>

			<?php } ?>


			<?php if (!empty($login_user_privilege) && ($login_user_privilege->view_mom == 1)) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> MoM </strong></label>
							</div>
							<?php if ($login_user_privilege && $login_user_privilege->view_mom == 1) { ?>
								<div class="col-sm-6">
									<label><input type="checkbox" class="children" value="1" name="view_mom" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->view_mom == 1) echo "checked"; ?>> View MoM</label>
								</div>
							<?php }
							if ($login_user_privilege && $login_user_privilege->add_mom == 1) { ?>
								<div class="col-sm-6">
									<label><input type="checkbox" value="1" class="children" name="add_mom" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->add_mom == 1) echo "checked"; ?>> Add MoM</label>
								</div>
							<?php } ?>
							<?php if ($login_user_privilege && $login_user_privilege->edit_mom == 1) { ?>
								<div class="col-sm-6">
									<label><input type="checkbox" value="1" class="children" name="edit_mom" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->edit_mom == 1) echo "checked"; ?>> Edit MoM</label>
								</div>
							<?php } ?>

							<?php if ($login_user_privilege && $login_user_privilege->delete_mom == 1) { ?>
								<div class="col-sm-6">
									<label><input type="checkbox" value="1" class="children" name="delete_mom" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->delete_mom == 1) echo "checked"; ?>> Delete MoM</label>
								</div>
							<?php } ?>
						</div>
					</fieldset>
				</div>
			<?php } ?>

			<?php if (!empty($login_user_privilege) && ($login_user_privilege->inspection == 1)) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label>
									<input type="checkbox" class="parentInput"
										<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> />
									<strong> Inspection Module </strong>
								</label>
							</div>

							<?php if ($login_user_privilege->inspection == 1) { ?>
								<div class="col-sm-6">
									<label>
										<input type="checkbox" class="children" value="1" name="inspection"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->inspection == 1) echo "checked"; ?>>
										Inspection
									</label>
								</div>
							<?php } ?>

							<?php if ($login_user_privilege->add_new_inspection == 1) { ?>
								<div class="col-sm-6">
									<label>
										<input type="checkbox" class="children" value="1" name="add_new_inspection"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->add_new_inspection == 1) echo "checked"; ?>>
										Add New Inspection
									</label>
								</div>
							<?php } ?>

							<?php if ($login_user_privilege->allotted_inspection == 1) { ?>
								<div class="col-sm-6">
									<label>
										<input type="checkbox" class="children" value="1" name="allotted_inspection"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->allotted_inspection == 1) echo "checked"; ?>>
										Allotted Inspection
									</label>
								</div>
							<?php } ?>

							<?php if ($login_user_privilege->submit_inspection_report == 1) { ?>
								<div class="col-sm-6">
									<label>
										<input type="checkbox" class="children" value="1" name="submit_inspection_report"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->submit_inspection_report == 1) echo "checked"; ?>>
										Submit Inspection Report
									</label>
								</div>
							<?php } ?>

							<?php if ($login_user_privilege->project_wise_inspection_summary == 1) { ?>
								<div class="col-sm-6">
									<label>
										<input type="checkbox" class="children" value="1" name="project_wise_inspection_summary"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->project_wise_inspection_summary == 1) echo "checked"; ?>>
										Project Wise Inspection Summary
									</label>
								</div>
							<?php } ?>

							<?php if ($login_user_privilege->officer_wise_inspection_summary == 1) { ?>
								<div class="col-sm-6">
									<label>
										<input type="checkbox" class="children" value="1" name="officer_wise_inspection_summary"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->officer_wise_inspection_summary == 1) echo "checked"; ?>>
										Officer Wise Inspection Summary
									</label>
								</div>
							<?php } ?>

							<?php if ($login_user_privilege->action_taken_inspection == 1) { ?>
								<div class="col-sm-6">
									<label>
										<input type="checkbox" class="children" value="1" name="action_taken_inspection"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->action_taken_inspection == 1) echo "checked"; ?>>
										Action Taken
									</label>
								</div>
							<?php } ?>

							<?php if ($login_user_privilege->action_taken_approval_inspection == 1) { ?>
								<div class="col-sm-6">
									<label>
										<input type="checkbox" class="children" value="1" name="action_taken_approval_inspection"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->action_taken_approval_inspection == 1) echo "checked"; ?>>
										Action Taken Approval
									</label>
								</div>
							<?php } ?>

							<?php if ($login_user_privilege->action_taken_inspection_review == 1) { ?>
								<div class="col-sm-6">
									<label>
										<input type="checkbox" class="children" value="1" name="action_taken_inspection_review"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->action_taken_inspection_review == 1) echo "checked"; ?>>
										Action Taken Inspection Review
									</label>
								</div>
							<?php } ?>
							<?php if ($login_user_privilege->action_taken_closure == 1) { ?>
								<div class="col-sm-6">
									<label>
										<input type="checkbox" class="children" value="1" name="action_taken_closure"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->action_taken_closure == 1) echo "checked"; ?>>
										Action Taken Closure
									</label>
								</div>
							<?php } ?>

						</div>
					</fieldset>
				</div>
			<?php } ?>

			<?php if (!empty($login_user_privilege) && ($login_user_privilege->view_map == 1)) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label>
									<input type="checkbox" class="parentInput"
										<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> />
									<strong>Map</strong>
								</label>
							</div>

							<?php if ($login_user_privilege->view_map == 1) { ?>
								<div class="col-sm-12">
									<label>
										<input type="checkbox" class="children" value="1" name="view_map"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->view_map == 1) echo "checked"; ?>>
										View Map
									</label>
								</div>
							<?php } ?>
						</div>
					</fieldset>
				</div>
			<?php } ?>


			<?php if (!empty($login_user_privilege) && ($login_user_privilege->projectRanking == 1)) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label>
									<input type="checkbox" class="parentInput"
										<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> />
									<strong>Project Ranking</strong>
								</label>
							</div>

							<?php if ($login_user_privilege->projectRanking == 1) { ?>
								<div class="col-sm-12">
									<label>
										<input type="checkbox" class="children" value="1" name="projectRanking"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->projectRanking == 1) echo "checked"; ?>>View Project Ranking
									</label>
								</div>
							<?php } ?>
						</div>
					</fieldset>
				</div>
			<?php } ?>


			<?php if (!empty($login_user_privilege) && ($login_user_privilege->project_list == 1)) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label>
									<input type="checkbox" class="parentInput"
										<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> />
									<strong>Project List</strong>
								</label>
							</div>

							<?php if ($login_user_privilege->project_list == 1) { ?>
								<div class="col-sm-12">
									<label>
										<input type="checkbox" class="children" value="1" name="project_list"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->project_list == 1) echo "checked"; ?>>
										Project List
									</label>
								</div>
							<?php } ?>
						</div>
					</fieldset>
				</div>
			<?php } ?>
			<!-- $login_user_privilege->manuals -->
			<?php if (!empty($login_user_privilege) && ($login_user_privilege->manuals == 1)) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label>
									<input type="checkbox" class="parentInput"
										<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> />
									<strong>Manuals</strong>
								</label>
							</div>

							<?php if ($login_user_privilege->manuals == 1) { ?>
								<div class="col-sm-12">
									<label>
										<input type="checkbox" class="children" value="1" name="manuals"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->manuals == 1) echo "checked"; ?>>
										Manuals
									</label>
								</div>
							<?php } ?>
						</div>
					</fieldset>
				</div>
			<?php } ?>

			<?php if (!empty($login_user_privilege) && ($login_user_privilege->view_default_kml == 1)) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label>
									<input type="checkbox" class="parentInput"
										<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> />
									<strong>Manage KML</strong>
								</label>
							</div>
							<?php if ($login_user_privilege->view_default_kml == 1) { ?>
								<div class="col-sm-6">
									<label>
										<input type="checkbox" class="children" value="1" name="view_default_kml"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->view_default_kml == 1) echo "checked"; ?>>
										View Default KML List
									</label>
								</div>
							<?php } ?>
							<?php if ($login_user_privilege->add_default_kml == 1) { ?>
								<div class="col-sm-6">
									<label>
										<input type="checkbox" class="children" value="1" name="add_default_kml"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->add_default_kml == 1) echo "checked"; ?>>
										Add Default KML
									</label>
								</div>
							<?php } ?>



							<?php if ($login_user_privilege->edit_default_kml == 1) { ?>
								<div class="col-sm-6">
									<label>
										<input type="checkbox" class="children" value="1" name="edit_default_kml"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->edit_default_kml == 1) echo "checked"; ?>>
										Edit Default KML
									</label>
								</div>
							<?php } ?>

							<?php if ($login_user_privilege->delete_default_kml == 1) { ?>
								<div class="col-sm-6">
									<label>
										<input type="checkbox" class="children" value="1" name="delete_default_kml"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->delete_default_kml == 1) echo "checked"; ?>>
										Delete Default KML
									</label>
								</div>
							<?php } ?>
							<?php if ($login_user_privilege->add_kml_category == 1) { ?>
								<div class="col-sm-6">
									<label>
										<input type="checkbox" class="children" value="1" name="add_kml_category"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->add_kml_category == 1) echo "checked"; ?>>
										Add KML category
									</label>
								</div>
							<?php } ?>

							<?php if ($login_user_privilege->edit_kml_category == 1) { ?>
								<div class="col-sm-6">
									<label>
										<input type="checkbox" class="children" value="1" name="edit_kml_category"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->edit_kml_category == 1) echo "checked"; ?>>
										Edit KML category
									</label>
								</div>
							<?php } ?>

							<?php if ($login_user_privilege->delete_kml_category == 1) { ?>
								<div class="col-sm-6">
									<label>
										<input type="checkbox" class="children" value="1" name="delete_kml_category"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->delete_kml_category == 1) echo "checked"; ?>>
										Delete KML category
									</label>
								</div>
							<?php } ?>


						</div>
					</fieldset>
				</div>
			<?php } ?>

			<?php

			if (!empty($login_user_privilege) && ($login_user_privilege->field_testing == 1)) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">

							<!-- Field Testing (Main) -->
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">

								<label>
									<input type="checkbox" class="parentInput" value="1" name="field_testing">
									<strong> Field Testing Module </strong>
								</label>
							</div>

							<!-- Allot Projects for Testing -->
							<?php if ($login_user_privilege->field_testing == 1) { ?>
								<div class="col-sm-6">
									<label>
										<input type="checkbox" class="children" value="1" name="field_testing"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->field_testing == 1) echo "checked"; ?>>
										Field Testing
									</label>
								</div>
							<?php } ?>

							<!-- Allot Projects for Testing -->
							<?php if ($login_user_privilege->allot_testing_projects == 1) { ?>
								<div class="col-sm-6">
									<label>
										<input type="checkbox" class="children" value="1" name="allot_testing_projects"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->allot_testing_projects == 1) echo "checked"; ?>>
										Allot Projects for Testing
									</label>
								</div>
							<?php } ?>

							<!-- View Allotment & Submit Report -->
							<?php if ($login_user_privilege->view_testing_allotment_report == 1) { ?>
								<div class="col-sm-6">
									<label>
										<input type="checkbox" class="children" value="1" name="view_testing_allotment_report"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->view_testing_allotment_report == 1) echo "checked"; ?>>
										View Allotment & Submit Report
									</label>
								</div>
							<?php } ?>

							<!-- Testing Summary -->
							<?php if ($login_user_privilege->testing_summary == 1) { ?>
								<div class="col-sm-6">
									<label>
										<input type="checkbox" class="children" value="1" name="testing_summary"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->testing_summary == 1) echo "checked"; ?>>
										Testing Summary
									</label>
								</div>
							<?php } ?>

						</div>
					</fieldset>
				</div>
			<?php } ?>


			<?php if (!empty($login_user_privilege) && ($login_user_privilege->dashboard == 1 || $login_user_privilege->officer_dashboard == 1 || $login_user_privilege->tts_admin == 1)) { ?>
				<div class="col-md-12 mt-2">
					<fieldset>
						<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
							<!-- <div class="col-sm-12 bg-light pt-1 pb-1 newclsmat">
								<label><strong> </strong></label>
							</div> -->
							<div class="col-sm-12 bg-light pt-1 pb-1 newclsmat mb-2 d-none">
								<?php if ($login_user_privilege && $login_user_privilege->dashboard == 1) { ?>
									<label class="bolde"><input type="checkbox" value="1" class="children" name="dashboard" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->dashboard == 1) echo "checked"; ?>> Dashboard</label>
								<?php } ?>
							</div>
							<!-- <div class="col-sm-12 bg-light pt-1 pb-1 newclsmat mb-2">
								<php if ($login_user_privilege && $login_user_privilege->officer_dashboard == 1) { ?>
									<label class="bolde"><input type="checkbox" value="1" class="children" name="officer_dashboard" data-label="" <php if(!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <php if (isset($user_privilege) && $user_privilege->officer_dashboard == 1) echo "checked"; ?>> aa Officer's Dashboard</label>
								<php } ?>
							</div> -->

							<?php if ($login_user_privilege && $login_user_privilege->tts_admin == 1) { ?>
								<div class="col-sm-4 d-none">
									<label><input type="checkbox" value="1" class="tts_admin" name="tts_admin" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege && $user_privilege->tts_admin == 1) echo "checked"; ?>> Admin</label>
								</div>

							<?php }  ?>
						</div>
					</fieldset>
				</div>
			<?php } ?>

			<div class="col-md-12">
				<fieldset>
					<div class="row">

						<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
							<label>
								<input type="checkbox" class="parentInput" <?php if (
																				!empty($user) &&
																				$user->user_id == $this->session->userdata('cv_user_id')
																			) echo
																			"disabled"; ?> /><strong> Demand Prevelige </strong></label>
						</div>
						<div class="col-sm-4">
							<label><input type="checkbox" class="children" value="1" name="view_demand" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (!empty($user_privilege->view_demand) && $user_privilege->view_demand == 1) echo "checked"; ?>> View Demand</label>
						</div>

						<div class="col-sm-4">
							<label><input type="checkbox" class="children" value="1" name="raised_demand" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege->raised_demand == 1) echo "checked"; ?>> Raised Demand</label>
						</div>

						<div class="col-sm-4">
							<label><input type="checkbox" value="1" class="children" name="edit_raised_demand" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege->edit_raised_demand == 1) echo "checked"; ?>> Edit Raised Demand</label>
						</div>

						<div class="col-sm-4">
							<label><input type="checkbox" value="1" class="children" name="delete_raised_demand" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege->delete_raised_demand == 1) echo "checked"; ?>> Delete Raised Demand</label>

						</div>

						<div class="col-sm-4">
							<label><input type="checkbox" value="1" class="children" name="process_demand" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege->process_demand == 1) echo "checked"; ?>> Process Demand</label>

						</div>
						<div class="col-sm-4">
							<label><input type="checkbox" value="1" class="children" name="edit_process_demand" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege->edit_process_demand == 1) echo "checked"; ?>> Edit Process Demand</label>

						</div>


						<div class="col-sm-4">
							<label><input type="checkbox" value="1" class="children" name="demand_view_demand_summary" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege->demand_view_demand_summary == 1) echo "checked"; ?>>Demand View Demand Summary</label>

						</div>

						<div class="col-sm-4">
							<label><input type="checkbox" value="1" class="children" name="edit_raise_process_demand_summary" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege->edit_raise_process_demand_summary == 1) echo "checked"; ?>>Edit Raise & Process Summary</label>

						</div>



					</div>
				</fieldset>
			</div>

			<div class="col-md-12">
				<fieldset>
					<div class="row m-1">

						<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
							<label>
								<input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong>Photo/Video Privileges</strong></label>
						</div>

						<div class="col-sm-4">
							<label><input type="checkbox" class="children" value="1" name="view_photo_video" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (!empty($user_privilege->view_photo_video) && $user_privilege->view_photo_video == 1) echo "checked"; ?>> View Photo/Video</label>
						</div>

						<div class="col-sm-4">
							<label><input type="checkbox" class="children" value="1" name="upload_photo_video" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege->upload_photo_video == 1) echo "checked"; ?>> Upload Photo/Video</label>
						</div>

						<div class="col-sm-4">
							<label><input type="checkbox" value="1" class="children" name="edit_photo_video" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege->edit_photo_video == 1) echo "checked"; ?>> Edit Photo/Video</label>
						</div>

						<div class="col-sm-4">
							<label><input type="checkbox" value="1" class="children" name="delete_photo_video" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if ($user_privilege->delete_photo_video == 1) echo "checked"; ?>> Delete Photo/Video</label>
						</div>
					</div>
				</fieldset>
			</div>
			<!-- #region -->
			<?php if (!empty($login_user_privilege) && ($login_user_privilege->view_bhumipoojan == 1)) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label>
									<input type="checkbox" class="parentInput"
										<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> />
									<strong> Bhoomipoojan & Lokarpan </strong>
								</label>
							</div>

							<?php if ($login_user_privilege && $login_user_privilege->view_bhumipoojan == 1) { ?>
								<div class="col-sm-6">
									<label>
										<input type="checkbox" class="children" value="1" name="view_bhumipoojan"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->view_bhumipoojan == 1) echo "checked"; ?>>
										View Bhoomipoojan
									</label>
								</div>
							<?php } ?>

							<?php if ($login_user_privilege && $login_user_privilege->add_bhumipoojan == 1) { ?>
								<div class="col-sm-6">
									<label>
										<input type="checkbox" class="children" value="1" name="add_bhumipoojan"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->add_bhumipoojan == 1) echo "checked"; ?>>
										Add Bhoomipoojan
									</label>
								</div>
							<?php } ?>

							<?php if ($login_user_privilege && $login_user_privilege->edit_bhumipoojan == 1) { ?>
								<div class="col-sm-6">
									<label>
										<input type="checkbox" class="children" value="1" name="edit_bhumipoojan"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->edit_bhumipoojan == 1) echo "checked"; ?>>
										Edit Bhoomipoojan
									</label>
								</div>
							<?php } ?>

							<?php if ($login_user_privilege && $login_user_privilege->delete_bhumipoojan == 1) { ?>
								<div class="col-sm-6">
									<label>
										<input type="checkbox" class="children" value="1" name="delete_bhumipoojan"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->delete_bhumipoojan == 1) echo "checked"; ?>>
										Delete Bhoomipoojan
									</label>
								</div>
							<?php } ?>
						</div>
					</fieldset>
				</div>
			<?php } ?>

			<?php if ($this->session->userdata('cv_user_id') == 1) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label>
									<input type="checkbox" class="parentInput" />
									<strong> WhatsApp Notification </strong>
								</label>
							</div>
							<div class="col-sm-6">
								<label>
									<input type="checkbox" class="children" value="1" name="daily_status_report"
										<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
										<?php if (isset($user_privilege) && $user_privilege->daily_status_report == 1) echo "checked"; ?>>
									Daily Status Report
								</label>
							</div>
							<div class="col-sm-6">
								<label>
									<input type="checkbox" class="children" value="1" name="project_photos_notification"
										<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
										<?php if (isset($user_privilege) && $user_privilege->project_photos_notification == 1) echo "checked"; ?>>
									Project Photos Notification
								</label>
							</div>
						</div>
					</fieldset>
				</div>
			<?php } ?>



			<!-- project review access -->
			<?php if (!empty($login_user_privilege) && ($login_user_privilege->add_project_review_menu == 1 || $login_user_privilege->add_project_review_comment == 1 || $login_user_privilege->mark_for_review == 1)) { ?>

				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">
							<!-- Parent Checkbox -->
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label>
									<input type="checkbox" class="parentInput"
										<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> />
									<strong> Project Review</strong>
								</label>
							</div>

							<!-- Project Review Menu -->
							<?php if ($login_user_privilege && $login_user_privilege->add_project_review_menu == 1) { ?>
								<div class="col-sm-4">
									<label>
										<input type="checkbox" class="children" value="1" name="add_project_review_menu" data-label=""
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if ($user_privilege && $user_privilege->add_project_review_menu == 1) echo "checked"; ?>>
										Project Review Menu
									</label>
								</div>
							<?php } ?>

							<!-- Project Review Comment -->
							<?php if ($login_user_privilege && $login_user_privilege->add_project_review_comment == 1) { ?>
								<div class="col-sm-4">
									<label>
										<input type="checkbox" class="children" value="1" name="add_project_review_comment" data-label=""
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if ($user_privilege && $user_privilege->add_project_review_comment == 1) echo "checked"; ?>>
										Project Review Comment
									</label>
								</div>
							<?php } ?>
							<?php if ($login_user_privilege && $login_user_privilege->mark_for_review == 1) { ?>
								<div class="col-sm-4">
									<label>
										<input type="checkbox" class="children" value="1" name="mark_for_review" data-label=""
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->mark_for_review == 1) echo "checked"; ?>>
										Mark For Review
									</label>
								</div>
							<?php } ?>
							<?php if ($login_user_privilege && $login_user_privilege->verify_project_plan == 1) { ?>
								<div class="col-sm-4">
									<label>
										<input type="checkbox" class="children" value="1" name="verify_project_plan" data-label=""
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->verify_project_plan == 1) echo "checked"; ?>>
										Verify Project Plan
									</label>
								</div>
							<?php } ?>
						</div>
					</fieldset>
				</div>
			<?php } ?>



			<?php if (!empty($login_user_privilege) && ($login_user_privilege->add_review_remark == 1 || $login_user_privilege->edit_review_remark == 1 || $login_user_privilege->delete_review_remark == 1)) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">
							<!-- Parent Checkbox -->
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label>
									<input type="checkbox" class="parentInput"
										<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> />
									<strong>Remark on Project Review</strong>
								</label>
							</div>

							<!-- Project Review Menu -->
							<?php if ($login_user_privilege && $login_user_privilege->add_review_remark == 1) { ?>
								<div class="col-sm-4">
									<label>
										<input type="checkbox" class="children" value="1" name="add_review_remark" data-label=""
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if ($user_privilege && $user_privilege->add_review_remark == 1) echo "checked"; ?>>
										Add Review Remark
									</label>
								</div>
							<?php } ?>

							<!-- Project Review Comment -->
							<?php if ($login_user_privilege && $login_user_privilege->edit_review_remark == 1) { ?>
								<div class="col-sm-4">
									<label>
										<input type="checkbox" class="children" value="1" name="edit_review_remark" data-label=""
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->edit_review_remark == 1) echo "checked"; ?>>
										Edit Review Remark
									</label>
								</div>
							<?php } ?>
							<?php if ($login_user_privilege && $login_user_privilege->delete_review_remark == 1) { ?>
								<div class="col-sm-4">
									<label>
										<input type="checkbox" class="children" value="1" name="delete_review_remark" data-label=""
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->delete_review_remark == 1) echo "checked"; ?>>
										Delete Review Remark
									</label>
								</div>
							<?php } ?>
						</div>
					</fieldset>
				</div>
			<?php } ?>



			<?php if (!empty($login_user_privilege) && ($login_user_privilege->scn_menu == 1 || $login_user_privilege->add_scn == 1 ||
				$login_user_privilege->edit_scn == 1 || $login_user_privilege->delete_scn == 1)) { ?>

				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">

							<!-- Parent Checkbox -->
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label>
									<input type="checkbox" class="parentInput"
										<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> />
									<strong> Show Cause Notice</strong>
								</label>
							</div>

							<!-- SCN MENU -->
							<?php if ($login_user_privilege->scn_menu == 1) { ?>
								<div class="col-sm-3">
									<label>
										<input type="checkbox" class="children" value="1" name="scn_menu"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->scn_menu == 1) echo "checked"; ?>>
										SCN Menu
									</label>
								</div>
							<?php } ?>

							<!-- ADD SCN -->
							<?php if ($login_user_privilege->add_scn == 1) { ?>
								<div class="col-sm-3">
									<label>
										<input type="checkbox" class="children" value="1" name="add_scn"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->add_scn == 1) echo "checked"; ?>>
										Add SCN
									</label>
								</div>
							<?php } ?>

							<!-- EDIT SCN -->
							<?php if ($login_user_privilege->edit_scn == 1) { ?>
								<div class="col-sm-3">
									<label>
										<input type="checkbox" class="children" value="1" name="edit_scn"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->edit_scn == 1) echo "checked"; ?>>
										Edit SCN
									</label>
								</div>
							<?php } ?>

							<!-- DELETE SCN -->
							<?php if ($login_user_privilege->delete_scn == 1) { ?>
								<div class="col-sm-3">
									<label>
										<input type="checkbox" class="children" value="1" name="delete_scn"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->delete_scn == 1) echo "checked"; ?>>
										Delete SCN
									</label>
								</div>
							<?php } ?>

						</div>
					</fieldset>
				</div>

			<?php } ?>


			<?php if (!empty($login_user_privilege) && ($login_user_privilege->csr_menu == 1 || $login_user_privilege->csr_add_item == 1 ||
				$login_user_privilege->csr_edit_item == 1 || $login_user_privilege->csr_item_list == 1 || $login_user_privilege->csr_sponser_list == 1 || $login_user_privilege->csr_contactus_list == 1)) { ?>

				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">

							<!-- Parent Checkbox -->
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label>
									<input type="checkbox" class="parentInput"
										<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> />
									<strong>Csr </strong>
								</label>
							</div>

							<!-- CSR MENU -->
							<?php if ($login_user_privilege->csr_menu == 1) { ?>
								<div class="col-sm-3">
									<label>
										<input type="checkbox" class="children" value="1" name="csr_menu"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->csr_menu == 1) echo "checked"; ?>>
										CSR Menu
									</label>
								</div>
							<?php } ?>

							<!-- ADD CSR -->
							<?php if ($login_user_privilege->csr_add_item == 1) { ?>
								<div class="col-sm-3">
									<label>
										<input type="checkbox" class="children" value="1" name="csr_add_item"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->csr_add_item == 1) echo "checked"; ?>>
										Add CSR Item
									</label>
								</div>
							<?php } ?>

							<?php if ($login_user_privilege->csr_edit_item == 1) { ?>
								<div class="col-sm-3">
									<label>
										<input type="checkbox" class="children" value="1" name="csr_edit_item"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->csr_edit_item == 1) echo "checked"; ?>>
										Edit CSR Item
									</label>
								</div>
							<?php } ?>

							<?php if ($login_user_privilege->csr_item_list == 1) { ?>
								<div class="col-sm-3">
									<label>
										<input type="checkbox" class="children" value="1" name="csr_item_list"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->csr_item_list == 1) echo "checked"; ?>>
										CSR Item List
									</label>
								</div>
							<?php } ?>

							<!-- Sponser List -->
							<?php if ($login_user_privilege->csr_sponser_list == 1) { ?>
								<div class="col-sm-3">
									<label>
										<input type="checkbox" class="children" value="1" name="csr_sponser_list"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->csr_sponser_list == 1) echo "checked"; ?>>
										Sponser List
									</label>
								</div>
							<?php } ?>
							<!-- Contact Us List -->
							<?php if ($login_user_privilege->csr_contactus_list == 1) { ?>
								<div class="col-sm-3">
									<label>
										<input type="checkbox" class="children" value="1" name="csr_contactus_list"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->csr_contactus_list == 1) echo "checked"; ?>>
										Contact Us List
									</label>
								</div>
							<?php } ?>


						</div>
					</fieldset>

				</div>
			<?php } ?>

			<?php if (!empty($login_user_privilege) && ($login_user_privilege->instruction_complete == 1
				|| $login_user_privilege->add_instruction == 1 || $login_user_privilege->edit_instruction == 1 || $login_user_privilege->delete_instruction == 1
				|| $login_user_privilege->view_instruction == 1)) { ?>

				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">

							<!-- Parent Checkbox -->
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label>
									<input type="checkbox" class="parentInput"
										<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> />
									<strong>Instruction </strong>
								</label>
							</div>

							<?php if ($login_user_privilege->instruction_menu == 1) { ?>
								<div class="col-sm-3">
									<label>
										<input type="checkbox" class="children" value="1" name="instruction_menu"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->instruction_menu == 1) echo "checked"; ?>>
										Instruction Menu
									</label>
								</div>
							<?php } ?>
							<?php if ($login_user_privilege->add_instruction == 1) { ?>
								<div class="col-sm-3">
									<label>
										<input type="checkbox" class="children" value="1" name="add_instruction"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->add_instruction == 1) echo "checked"; ?>>
										Add Instruction
									</label>
								</div>
							<?php } ?>
							<?php if ($login_user_privilege->edit_instruction == 1) { ?>
								<div class="col-sm-3">
									<label>
										<input type="checkbox" class="children" value="1" name="edit_instruction"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->edit_instruction == 1) echo "checked"; ?>>
										Edit Instruction
									</label>
								</div>
							<?php } ?>
							<?php if ($login_user_privilege->delete_instruction == 1) { ?>
								<div class="col-sm-3">
									<label>
										<input type="checkbox" class="children" value="1" name="delete_instruction"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->delete_instruction == 1) echo "checked"; ?>>
										Delete Instruction
									</label>
								</div>
							<?php } ?>
							<?php if ($login_user_privilege->view_instruction == 1) { ?>
								<div class="col-sm-3">
									<label>
										<input type="checkbox" class="children" value="1" name="view_instruction"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->view_instruction == 1) echo "checked"; ?>>

										View Instruction
									</label>
								</div>
							<?php } ?>

							<?php if ($login_user_privilege->instruction_complete == 1) { ?>
								<div class="col-sm-3">
									<label>
										<input type="checkbox" class="children" value="1" name="instruction_complete"
											<?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
											<?php if (isset($user_privilege) && $user_privilege->instruction_complete == 1) echo "checked"; ?>>
										Instruction Complete
									</label>
								</div>
							<?php } ?>

						</div>
					</fieldset>
				</div>


			<?php } ?>








		</div>
	</div>
</div>


<script>
	$(".parentInput").change(function() {
		if (this.checked) {
			//console.log($(this).parents('fieldset').find('.children'));
			$(this).parents('fieldset').find('.children').prop('checked', true);
			//Do stuff
		} else {
			$(this).parents('fieldset').find('.children').prop('checked', false);
		}
	});


	$('.children').on('change', function() {
		var parent = $(this).parents('fieldset'),
			status = parent.find('input.children').not(':checked').length === 0;
		//console.log(status);
		parent.find('.parentInput').prop('checked', status);
	}).trigger('change');

	// For admin checkbox functionality here start--------------------
	$(".tts_admin").change(function() {
		if (this.checked) {
			$('input:checkbox').prop('checked', true);
		} else {
			$('input:checkbox').prop('checked', false);
		}
	});

	$(".children").click(function() {
		if ($('.children:checked').length == $('.children').length) {
			$('.tts_admin').prop('checked', true);
		} else {
			$('.tts_admin').prop('checked', false);
		}
	});
	$(".parentInput").click(function() {
		if ($('.parentInput:checked').length == $('.parentInput').length) {
			$('.tts_admin').prop('checked', true);
		} else {
			$('.tts_admin').prop('checked', false);
		}
	});
	// For admin checkbox functionality here end--------------------
</script>