<style type="text/css">
	.modal-content {
    border: none;
}
</style>

	<div class="row">

		<?php if(isset($user) && !empty($user)) {?> 
			<div class="col-sm-12"><strong>User : <span> <?= $user->user_full_name; ?></strong></span></div>
			<input type="hidden" name="user_id" value="<?= $user->user_id; ?>">
			<div class="col-sm-12"><strong>Partner : </strong><span> <?=$agency_name->agency_name;?></span></div>
			<div class="col-sm-12"><strong>Email : </strong><span> <?php echo $user->user_email; ?></span></div>
		<?php } ?>

		<div class="col-sm-12 mt-1"><span id="error_user_privilage" class="text-danger"></span></div>

		<div class="col-md-12">
			<div class="row" style="height: 300px; overflow-y: scroll;">
				<!-- tasks Access -->
			<?php  if(!empty($login_user_privilege) && ($login_user_privilege->add_task==1 || $login_user_privilege->edit_task==1 || $login_user_privilege->delete_task==1  )) { ?>
				<div class="col-md-12">
					<fieldset>
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" /><strong> Task</strong></label>
							</div>
							 <?php if($login_user_privilege && $login_user_privilege->add_task==1) { ?>
							<div class="col-sm-4">
								<label><input type="checkbox" class="children" value="1" name="add_task" data-label="" <?php if($user_privilege && $user_privilege->add_task==1) echo "checked"; ?>> Add Task</label>
							</div>
						<?php } if($login_user_privilege && $login_user_privilege->edit_task==1) { ?>
							<div class="col-sm-4">
								<label><input type="checkbox" value="1" class="children" name="edit_task" data-label="" <?php if($user_privilege && $user_privilege->edit_task==1) echo "checked"; ?>> Edit Task</label>
							</div>
							<?php } if($login_user_privilege && $login_user_privilege->delete_task==1) { ?>
							<div class="col-sm-4">
								<label><input type="checkbox" value="1" class="children" name="delete_task" data-label="" <?php if($user_privilege && $user_privilege->delete_task==1) echo "checked"; ?>> Delete Task</label>

							</div>
						<?php } ?>


						</div>
					</fieldset>
				</div>  
			<?php } ?>


				<!-- activity access -->
			<?php  if(!empty($login_user_privilege) && ($login_user_privilege->add_activity==1 || $login_user_privilege->edit_activity==1 || $login_user_privilege->delete_activity==1)) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" /><strong> Activity</strong></label>
							</div>
							<?php if($login_user_privilege && $login_user_privilege->add_activity==1) { ?>
							<div class="col-sm-4">
								<label><input type="checkbox" class="children" value="1" name="add_activity" data-label="" <?php if($user_privilege && $user_privilege->add_activity==1) echo "checked"; ?>> Add Activity</label>
							</div>
							<?php } if($login_user_privilege && $login_user_privilege->edit_activity==1) { ?>
							<div class="col-sm-4">
								<label><input type="checkbox" value="1" class="children" name="edit_activity" data-label="" <?php if($user_privilege && $user_privilege->edit_activity==1) echo "checked"; ?>> Edit Activity</label>
							</div>
							<?php } if($login_user_privilege && $login_user_privilege->delete_activity==1) { ?>
							<div class="col-sm-4">
								<label><input type="checkbox" value="1" class="children" name="delete_activity" data-label="" <?php if($user_privilege && $user_privilege->delete_activity==1) echo "checked"; ?>> Delete Activity</label>

							</div>
							<?php }?>
						</div>
					</fieldset>
				</div>  
			<?php } ?>
			<!-- decrease progress access -->
			<?php  if(!empty($login_user_privilege) && ($login_user_privilege->increase_progress==1)) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" /><strong> Update Progress</strong></label>
							</div>
							<?php if($login_user_privilege && $login_user_privilege->decrease_progress==1) { ?>
							<div class="col-sm-6">
								<label><input type="checkbox" value="1" class="children" name="decrease_progress" data-label="" <?php if($user_privilege && $user_privilege->decrease_progress==1) echo "checked"; ?>> Decrease Progress</label>
							</div>
							<?php } ?>
						</div>
					</fieldset>
				</div>  
			<?php } ?>

				<!-- agency access -->
			<?php  if(!empty($login_user_privilege) && ($login_user_privilege->add_agency==1 || $login_user_privilege->update_agency==1 )) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>                                          
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" /><strong> Partner</strong></label>
							</div>
							<?php if($login_user_privilege && $login_user_privilege->add_agency==1) { ?>
							<div class="col-sm-4">
								<label><input type="checkbox" class="children" value="1" name="add_agency" data-label="" <?php if($user_privilege && $user_privilege->add_agency==1) echo "checked"; ?>> Add Partner</label>
							</div>
						<?php } if($login_user_privilege && $login_user_privilege->update_agency==1) { ?>
							<div class="col-sm-4">
								<label><input type="checkbox" value="1" class="children" name="update_agency" data-label="" <?php if($user_privilege && $user_privilege->update_agency==1) echo "checked"; ?>> Update Partner</label>
							</div>
						<?php } ?>
						</div>
					</fieldset>
				</div> 
			<?php } ?> 

				<!-- project Access -->
			<?php  if(!empty($login_user_privilege) && ($login_user_privilege->add_project==1 || $login_user_privilege->update_project==1 )) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>                                          
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" /><strong> Suvidha Centre</strong></label>
							</div>
							<?php if($login_user_privilege && $login_user_privilege->add_project==1) { ?>
							<div class="col-sm-4 d-flex text-nowrap">
								<label><input type="checkbox" class="children" value="1" name="add_project" data-label="" <?php if($user_privilege && $user_privilege->add_project==1) echo "checked"; ?>> Add Suvidha Centre</label>
							</div>
						<?php } if($login_user_privilege && $login_user_privilege->update_project==1) { ?>
							<div class="col-sm-4 d-flex text-nowrap">
								<label><input type="checkbox" value="1" class="children" name="update_project" data-label="" <?php if($user_privilege && $user_privilege->update_project==1) echo "checked"; ?>> Update Suvidha Centre</label>
							</div>  
						<?php } ?>            
						</div>
					</fieldset>
				</div>
			<?php } ?>

				<!-- user Access -->
			<?php  if(!empty($login_user_privilege) && ($login_user_privilege->add_user==1 || $login_user_privilege->update_user==1 || $login_user_privilege->delete_user==1)) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>                                          
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" /><strong> User</strong></label>
							</div>
							<?php if($login_user_privilege && $login_user_privilege->add_user==1) { ?>
							<div class="col-sm-4">
								<label><input type="checkbox" class="children" value="1" name="add_user" data-label="" <?php if($user_privilege && $user_privilege->add_user==1) echo "checked"; ?>> Add User</label>
							</div>
							<?php } if($login_user_privilege && $login_user_privilege->update_user==1) { ?>
							<div class="col-sm-4">
								<label><input type="checkbox" value="1" class="children" name="update_user" data-label="" <?php if($user_privilege && $user_privilege->update_user==1) echo "checked"; ?>> Update User</label>
							</div>
							<?php } if($login_user_privilege && $login_user_privilege->delete_user==1) { ?>
							<div class="col-sm-4">
								<label><input type="checkbox" value="1" class="children" name="delete_user" data-label="" <?php if($user_privilege && $user_privilege->delete_user==1) echo "checked"; ?>> Delete User</label>
							</div>  
							<?php }  ?>                                                
						</div>
					</fieldset>
				</div>  
			<?php } ?>

			<!-- Stage Access -->
			<?php  if(!empty($login_user_privilege) && ($login_user_privilege->add_stage==1 || $login_user_privilege->update_stage==1)) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>                                          
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" /><strong> Stage</strong></label>
							</div>
							<?php if($login_user_privilege && $login_user_privilege->add_stage==1) { ?>
							<div class="col-sm-4">
								<label><input type="checkbox" class="children" value="1" name="add_stage" data-label="" <?php if($user_privilege && $user_privilege->add_stage==1) echo "checked"; ?>> Add Stage</label>
							</div>
							<?php } if($login_user_privilege && $login_user_privilege->update_stage==1) { ?>
							<div class="col-sm-4">
								<label><input type="checkbox" value="1" class="children" name="update_stage" data-label="" <?php if($user_privilege && $user_privilege->update_stage==1) echo "checked"; ?>> Update Stage</label>
							</div>
							<?php }  ?>                                                
						</div>
					</fieldset>
				</div>  
			<?php } ?>
			
			<!-- Payment Milestone -->
			<?php  if(!empty($login_user_privilege) && ($login_user_privilege->add_milestone==1 || $login_user_privilege->update_milestone==1)) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>                                          
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" /><strong> Payment Milestone</strong></label>
							</div>
							<?php if($login_user_privilege && $login_user_privilege->add_milestone==1) { ?>
							<div class="col-sm-4">
								<label><input type="checkbox" class="children" value="1" name="add_milestone" data-label="" <?php if($user_privilege && $user_privilege->add_milestone==1) echo "checked"; ?>> Add Milestone</label>
							</div>
							<?php } if($login_user_privilege && $login_user_privilege->update_milestone==1) { ?>
							<div class="col-sm-4">
								<label><input type="checkbox" value="1" class="children" name="update_milestone" data-label="" <?php if($user_privilege && $user_privilege->update_milestone==1) echo "checked"; ?>> Update Milestone</label>
							</div>
							<?php }  ?>                                                
						</div>
					</fieldset>
				</div>  
			<?php } ?>

			<!-- TTS Access -->
			<?php  if(!empty($login_user_privilege) && ($login_user_privilege->create_tts_task==1 || $login_user_privilege->update_tts_task==1 || $login_user_privilege->delete_tts_task==1)) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>                                          
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" /><strong> ATS</strong></label>
							</div>
							<?php if($login_user_privilege && $login_user_privilege->create_tts_task==1) { ?>
							<div class="col-sm-4">
								<label><input type="checkbox" class="children" value="1" name="create_tts_task" data-label="" <?php if($user_privilege && $user_privilege->create_tts_task==1) echo "checked"; ?>> Create Ticket</label>
							</div>
							<?php } if($login_user_privilege && $login_user_privilege->update_tts_task==1) { ?>
							<div class="col-sm-4">
								<label><input type="checkbox" value="1" class="children" name="update_tts_task" data-label="" <?php if($user_privilege && $user_privilege->update_tts_task==1) echo "checked"; ?>> Update Ticket</label>
							</div>
							<?php } if($login_user_privilege && $login_user_privilege->delete_tts_task==1) { ?>
							<div class="col-sm-4">
								<label><input type="checkbox" value="1" class="children" name="delete_tts_task" data-label="" <?php if($user_privilege && $user_privilege->delete_tts_task==1) echo "checked"; ?>> Delete Ticket</label>
							</div>  
							<?php } ?>
						</div>
					</fieldset>
				</div>  
			<?php } ?>
			
			<!-- Invoice Access -->
			<?php if(!empty($login_user_privilege)) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>                                          
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" /><strong> Invoice Management</strong></label>
							</div>
							<?php if($login_user_privilege && $login_user_privilege->add_update_invoice==1) { ?>
							<div class="col-sm-6">
								<label><input type="checkbox" value="1" class="children" name="add_update_invoice" data-label="" <?php if($user_privilege && $user_privilege->add_update_invoice==1) echo "checked"; ?>> Add/Update Invoice</label>
							</div>
							<?php } if($login_user_privilege && $login_user_privilege->approve_reject_invoice==1) { ?>
							<div class="col-sm-6">
								<label <?php if(!empty($user_pro_mile_approver)){ echo "style='pointer-events: none;'"; } ?> ><input type="checkbox" value="1" class="children" name="approve_reject_invoice" data-label="" <?php if($user_privilege && $user_privilege->approve_reject_invoice==1) echo "checked"; ?>> Approve/Reject Invoice </label> <?php if(!empty($user_pro_mile_approver)){ ?><i class="fas fa-info-circle" title="This user already assigned as approver. So please first remove from mile stone approvers list!"></i><?php } ?>
							</div>
						<?php }  ?>
						</div>
					</fieldset>
				</div>  
			<?php } ?>
			
			<!-- DMS Access -->
			<?php if(!empty($login_user_privilege)) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>                                          
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" /><strong> Reports </strong></label>
							</div>
							<?php if($login_user_privilege && $login_user_privilege->view_report==1) { ?>
							<div class="col-sm-6">
								<label><input type="checkbox" value="1" class="children" name="view_report" data-label="" <?php if($user_privilege && $user_privilege->view_report==1) echo "checked"; ?>> View Reports</label>
							</div>
							<?php } if($login_user_privilege && $login_user_privilege->download_report==1) { ?>
							<div class="col-sm-6">
								<label><input type="checkbox" value="1" class="children" name="download_report" data-label="" <?php if($user_privilege && $user_privilege->download_report==1) echo "checked"; ?>> Download Reports</label>
							</div>
						<?php }  ?>
						</div>
					</fieldset>
				</div>  
			<?php } ?>
			
			<!-- DMS Reports Asscess -->
			<?php if(!empty($login_user_privilege)) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>                                          
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" /><strong> DMS </strong></label>
							</div>
							<?php if($login_user_privilege && $login_user_privilege->view_dms==1) { ?>
							<div class="col-sm-6">
								<label><input type="checkbox" value="1" class="children" name="view_dms" data-label="" <?php if($user_privilege && $user_privilege->view_dms==1) echo "checked"; ?>> View DMS</label>
							</div>
							<?php } if($login_user_privilege && $login_user_privilege->download_dms==1) { ?>
							<div class="col-sm-6">
								<label><input type="checkbox" value="1" class="children" name="download_dms" data-label="" <?php if($user_privilege && $user_privilege->download_dms==1) echo "checked"; ?>> Download Documents</label>
							</div>
						<?php }  ?>
						</div>
					</fieldset>
				</div>  
			<?php } ?>
			
			<!-- DMS Supper Asscess -->
			<?php if(!empty($login_user_privilege)) { ?>
				<div class="col-md-12 mt-3">
					<fieldset>                                          
						<div class="row">
							<div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
								<label><input type="checkbox" class="parentInput" /><strong> Super Admin </strong></label>
							</div>
							<?php if($login_user_privilege && $login_user_privilege->tts_admin==1) { ?>
							<div class="col-sm-4">
								<label><input type="checkbox" value="1" class="children" name="tts_admin" data-label="" <?php if($user_privilege && $user_privilege->tts_admin==1) echo "checked"; ?>> Admin</label>
							</div> 
						<?php }  ?>
						</div>
					</fieldset>
				</div>  
			<?php } ?>
			</div>
		</div>  				      			
	</div>


	<script>
	
	$(".parentInput").change(function(){
		if(this.checked){
			//console.log($(this).parents('fieldset').find('.children'));
		$(this).parents('fieldset').find('.children').prop('checked', true);
			//Do stuff
		}else{
			$(this).parents('fieldset').find('.children').prop('checked', false);
		}
	});
	
	$('.children').on('change', function () {
		var parent = $(this).parents('fieldset'),
		status = parent.find('input.children').not(':checked').length === 0;
		//console.log(status);
		parent.find('.parentInput').prop('checked', status);
	}).trigger('change');



		

	</script>