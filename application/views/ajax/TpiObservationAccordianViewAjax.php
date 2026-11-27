	
<?php if($observationList){ $i=0;
		$cv_agency_id = $this->session->userdata('cv_agency_id');
		$accessMenu = userPermissionAllMenue();
		$allowTPIAccess = 0;
		if(!empty($accessMenu)){ 
			if($accessMenu->add_tpi == 1){ $allowTPIAccess=1;} 
			if($accessMenu->view_tpi == 1){ $allowTPIAccess=0;} 
			if($accessMenu->edit_tpi == 1){ $allowTPIAccess=1;} 
			if($accessMenu->delete_tpi == 1){ $allowTPIAccess=1;} 
		}
		$observation_status_completed = 0;
		foreach($observationList as $dataVal){ $i++; 
			$TpiObservationAssignAgencyInPast = $this->CommonMdl->fetchNumRows('tbl_tpi_observation_history', array('tpi_observation_id'=>$dataVal->tpi_observation_id ,'agency_id'=>$cv_agency_id));
		
			if($allowTPIAccess==1 || $dataVal->agency_id == $cv_agency_id || $TpiObservationAssignAgencyInPast > 0){
			
			$calulated_status = 'On Time'; $color = '#ff8900';
			$current_date = strtotime(date('Y-m-d'));	
			$in_days = $dataVal->response_time;
			$created_on = $dataVal->created_on;
			$calculated_completion_date = strtotime($created_on. ' + '.$in_days.' days');
			if($current_date > $calculated_completion_date){
				$calulated_status = 'Delayed'; $color = 'red';
			}if($dataVal->observation_status == 4 || $dataVal->observation_status == 5){
				$calulated_status = 'Resolved'; $color = 'green';
			}
			
			if (
					$dataVal->observation_status == 1 ||
					$dataVal->observation_status == 2 ||
					$dataVal->observation_status == 3
				) {
					$calulated_status = 'In Progress';
					$color = '#0c7c28';
				}
				
		?>	
			<div class="card">
				<div class="card-header" id="headingOne">
					<h5 class="mb-0">
					<button type="button" class="btn btn-link" data-toggle="collapse" data-target="#collapse_<?php echo $dataVal->tpi_observation_id;?>">
						<span class="text-dark">  <?=($dataVal->ncr_code!='')?$dataVal->ncr_code:'Observation '.$i?>: </span>
						<div class="descriptionTooltip">
							<div class="desText text-dark">
							   <p> <?php echo $dataVal->description;?></p> 
							   
							   <p><b><?=' Added on: '.date('d-m-Y',strtotime($dataVal->created_on))?></b></p>

							   <span style="width: 100%;"><?=($dataVal->observation_Type!='' && $dataVal->observation_Type!=null)?' Observation Type : '.$dataVal->observation_Type:''?></span>
							   
							</div>
							<div class="desTooltip">
								<p><?php echo $dataVal->description;?></p>
							</div>
							
						</div>
					</button>
					</h5>
					<?php ## Create logic for update compliant here -------------  
					if(!empty($tpiDetails) && (@$tpiDetails->inspection_status == 2 || @$tpiDetails->inspection_status == 3) && (@$tpiDetails->created_by == $this->session->userdata('cv_user_id')) || ($this->session->userdata('cv_user_id') == @$tpiDetails->supervisor_user_id)){		
					?>
						<div class="complaintMain" style="display:none; <?php if(@$tpiDetails->inspection_status == 3){ echo 'pointer-events: none';} ?>">
							<input type="hidden" name="edit_id_complaint_type[]" value="<?php echo $dataVal->tpi_observation_id;?>">
							<select name="complaint_type[]" id="complaint_type">
								<option value="">select compliant</option>
								<option value="1" <?php if($dataVal->compliant_type == 1){ echo 'selected'; }?>>Compliant</option>
								<option value="2" <?php if($dataVal->compliant_type == 2){ echo 'selected'; }?>>Non Compliant</option>
							</select>
							<span class="requiredFields err_complaint_type_<?php echo $dataVal->tpi_observation_id;?>" ></span>
						</div>
				<?php } ?>
					
				  <span class="p-1 rounded" style="float: right; color: white; background: <?=$color;?>"><?=$calulated_status;?> </span>
				  <div class="d-flex iconall">

                  <?php 
					$hideEdit = ($dataVal->observation_status == 2 );

					if(!empty($accessMenu) && $accessMenu->add_tpi == 1 && !$hideEdit && 1==0){ 
					?>
					  <a href="javascript:void(0);" class="editiconTpi text-success" data-toggle="modal" onclick="forObservationFrom(<?php echo $dataVal->tpi_observation_id;?>);" title="Edit Observation"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
				  <?php } ?>
				  <?php if((!empty($accessMenu)) && ($accessMenu->delete_tpi == 1)){ ?>
					 <a href="javascript:void(0);" title="Delete Observation" class="deliconTpi text-danger" data-toggle="modal" data-target="#DelTabModal" onclick="setDeleteObservationId(<?php echo $dataVal->tpi_observation_id;?>);"><i class="fa fa-trash-o" aria-hidden="true"></i></a>
				  <?php } ?>
				  </div>
				</div>

				<div id="collapse_<?php echo $dataVal->tpi_observation_id;?>" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
				  <div class="card-body">
				  <div class="d-flex mb-3">
				  <?php 
					$completed='no';
					$cls_disable_add = '';
					$historyDataList = $this->CustomMdl->getTPIObservatonHistory($dataVal->tpi_observation_id);
					if(!empty($historyDataList)){
						foreach($historyDataList as $historyVal){
							if($historyVal->observation_status == 4 ||
											$historyVal->observation_status == 5){ $completed='yes';}
						}
					}
					// if($dataVal->agency_id == $cv_agency_id && ($dataVal->observation_status <= 1) ){
					// 	$cls_disable_add = ''; 
					// }
					///////////suchi
					$user_agency_role = $this->session->userdata('cv_agency_role_id');
					if(($dataVal->agency_id == $cv_agency_id || $user_agency_role==4 ) && ($dataVal->observation_status == 1 ||$dataVal->observation_status == 3 ) ){
						$cls_disable_add = ''; 
					}
					elseif($accessMenu->add_tpi == 1){
						$cls_disable_add = ''; 
					}else{ 
						$cls_disable_add = 'disabledCtm p_event'; 
					}  
					?>
							<div class="commentsec">
								<div class="commentView">
									<label class="form-label">Add Clarification</label>
									<input type="hidden" name="tpi_observation_id_<?php echo $dataVal->tpi_observation_id;?>" id="tpi_observation_id_<?php echo $dataVal->tpi_observation_id;?>" value="<?php echo $dataVal->tpi_observation_id;?>">
									<textarea class="form-control commenttextare <?php echo $cls_disable_add; ?>" name="clild_description_<?php echo $dataVal->tpi_observation_id;?>" id="clild_description_<?php echo $dataVal->tpi_observation_id;?>"></textarea>
								</div>
							  <span class="redcls err_clild_description_<?php echo $dataVal->tpi_observation_id;?>">  </span>
							</div>
							<div class="statusAgency">
								<div class="complaintStr">
									<div>
										<input type="hidden" id="old_child_agency_id_<?php echo $dataVal->tpi_observation_id;?>" value="<?php echo $dataVal->agency_id; ?>">
										<div class="agencyView">
											<label>Assigned to Agency</label>
											<select name="child_agency_id_<?php echo $dataVal->tpi_observation_id;?>" id="child_agency_id_<?php echo $dataVal->tpi_observation_id;?>" class="<?php echo $cls_disable_add; ?>" style="border:1px solid #d2cece!important;border-radius:5px!important;">
												<option value="">Select Agency</option>
											<?php if(!empty($agencyList)){ 
												foreach($agencyList as $masterVal){ ?>
												<option value="<?php echo $masterVal->agency_id; ?>" <?php if($masterVal->agency_id == $dataVal->agency_id){ echo 'selected'; }?>><?php echo $masterVal->agency_name; ?></option>
											<?php } } ?>                             
											</select>
										</div>
										<span class="redcls err_child_agency_id_<?php echo $dataVal->tpi_observation_id;?>">  </span>
									</div>
									<div>
										<div class="agencyView">
											<?php
												$user_role_id = $this->session->userdata('cv_agency_role_id');
												$user_id = $this->session->userdata('cv_user_id');
												$status = $dataVal->observation_status;
												?>

											<label >Observation Progress</label>
											<!---suchi--->
												
											<select name="child_observation_status_<?php echo $dataVal->tpi_observation_id;?>" id="child_observation_status_<?php echo $dataVal->tpi_observation_id;?>" class="<?php echo $cls_disable_add; ?>" style="border:1px solid #d2cece!important;border-radius:5px;!important">
												<!--<option value="">Select Status</option> -->
												<!-- <option value="1" <?php if($dataVal->observation_status == 1){ echo 'selected'; }?>>In Progress</option>
												<option value="2" <?php if($dataVal->observation_status == 2){ echo 'selected'; }?>>Completed</option>  --> 
												                             

													<?php if ($user_id == 1) { ?>

														<option value="1" <?= ($status == 1) ? 'selected' : '' ?>>NCR Raised</option>
														<option value="2" <?= ($status == 2) ? 'selected' : '' ?>>ATR Submitted</option>
														<option value="3" <?= ($status == 3) ? 'selected' : '' ?>>ATR Rejected</option>
														<option value="4" <?= ($status == 4) ? 'selected' : '' ?>>NCR Complied</option>
														<option value="5" <?= ($status == 5) ? 'selected' : '' ?>>ATR Closed</option>

													<?php } else { ?>
														
														
														<?php
															$isAgency = ($user_role_id == 4); // agency role
															?>

															<option value="<?= ($status ?: 1) ?>" selected <?= $isAgency ? 'disabled' : '' ?>>
															<?php
															if (empty($status) || $status == 0) {
																echo 'NCR Raised';  
															}
															elseif ($status == 1) echo 'NCR Raised';
															elseif ($status == 2) echo 'ATR Submitted';
															elseif ($status == 3) echo 'ATR Rejected';
															elseif ($status == 4) echo 'NCR Complied';
															elseif ($status == 5) echo 'ATR Closed';
															?>
														</option>
														

														<!-- AGENCY -->
														<?php if ($user_role_id == 4 && ($status == 1 || $status == 3)) { ?>
															
																<option value="2">ATR Submitted</option>
															
														<?php } ?>

														<!-- DEPARTMENT -->
														<?php if ($user_role_id == 6 ) { ?>
															
																<option value="3">ATR Rejected</option>
															
															
																<option value="4">NCR Complied</option>
									
															
																<option value="5">ATR Closed</option>
															
														<?php } ?>

													<?php } ?>
											</select>
										</div>
										<span class="redcls err_child_observation_status_<?php echo $dataVal->tpi_observation_id;?>">  </span>
									</div>
								</div>
								
							</div>
							<div class="doctypeSave">
								<div class="doctypeforComment">
									<div class="invoiceUp">
										<div class="uploadDocDropify">
											<input type="file" id="child_oservation_docs" data-tpi_observation_id="<?php echo $dataVal->tpi_observation_id;?>" class="img-input dropify <?php echo $cls_disable_add; ?>" multiple="multiple" data-height="100">
										</div>
										<span class="redcls err_child_oservation_docs_<?php echo $dataVal->tpi_observation_id;?>"> </span>
										<div class="uploadDocScroll">
											<ul class="new_listing" id="child_oservation_docs_list_<?php echo $dataVal->tpi_observation_id;?>">
												<!--
												<li class="box_styles relative img_top child_doc_li">
													<span class="img_bottom section_area">
														<div>
															<input type="hidden" name="child_oservation_doc_name_<?php echo $dataVal->tpi_observation_id;?>[]" value="" >
															<a href="" target="_balnk"><i class="fa fa-file-o"></i></a>
															<a href="javascript:void(0)" class="crossIocn11"><i class="fa fa-times"  id="removeObrChildDoc" aria-hidden="true"></i></a> 
														</div>
													</span>
												</li>
												-->
												
											</ul>
										</div>
									</div>
								</div>
								<div class="btnforSave">
									<button type="button" class="btn btn-primary saveChildData <?php echo $cls_disable_add; ?>" id="<?php echo $dataVal->tpi_observation_id;?>">Update</button>
								</div>
							</div>
						</div>
					<?php
					if(!empty($historyDataList)){ $j=0; 
					?>
						<div class="borderstatus"> <span class="historyHeading">Observation History </span>
							<div id="timeline_for_history">
						<?php foreach($historyDataList as $historyVal){ $j++; ?>
								<div class="gridTemp">
									<div class="grid-1Temp">
										<div class="text_timeline">
											<h4><?php echo date('d-m-Y', strtotime($historyVal->created_on)); ?></h4>
											<p><?php echo date('h:i:a', strtotime($historyVal->created_on)); ?></p>
										</div>
									</div>
									<div class="grid-2Temp">
										<div class="imagefor_profile">
											<!--<img src="http://4.224.39.171/kumbh/uploads/profile/pujari.jpg">-->
										<?php if($historyVal->user_image !=''){  ?>
											<img src="<?php echo base_url('uploads/profile/'.$historyVal->user_image);?>" alt="">
										<?php }else{ ?>
											<img src="<?php echo base_url();?>assets/public/images/dummy-user.png" alt="">
										<?php } ?>
										</div>
									</div>
									<div class="grid-3Temp">
										<div class="text_timeline">
										   <h4><?php echo $historyVal->user_full_name; ?> </h4>
											<div class="user_info">
											  <span class="usermail"><i class="fas fa-landmark"></i> <?php echo $historyVal->agency_name; ?></span>
											  <span class="usermail"><i class="fas fa-envelope"></i> <?php echo $historyVal->user_email; ?></span>
											  <span class="timeago"><i class="fas fa-user"></i> <?php echo $historyVal->user_designation; ?></span>
											<!--  <span class="timeago"><i class="fas fa-calendar-alt"></i> <?php echo date('d-m-Y', strtotime($historyVal->created_on)); ?></span>-->
											</div>
											<?php if($historyVal->description !=''){ ?>
											<p><i> <?php if($historyVal->history_of == 1){ echo '<i>User has added the observation as </i>';}else{ echo '<i>User has added the clarification as</i>';} ?> </i> <?php echo $historyVal->description; ?></p>
											<?php } ?>
											<div class="userAgency">
												<?php 
												$agency_name="";
												if(!empty($agencyList)){ 
													foreach($agencyList as $masterVal){ 
														if($masterVal->agency_id == $historyVal->agency_id){ $agency_name = $masterVal->agency_name;}
													}
												}
												if($agency_name!=''){?>
												<p><span>User has <?php if($j==count($historyDataList)){ echo 'added'; }else{ echo 'updated'; }?> the agency as : <i><?php echo $agency_name ?></i> </span></p>
												<?php } ?>
												<?php if($historyVal->observation_status !=''){ ?>
												<p><span>User has <?php if($j==count($historyDataList)){ echo 'added'; }else{ echo 'updated'; }?> the status to <i><?php if($historyVal->observation_status == 1){ echo 'In-progress';}elseif($historyVal->observation_status == 2){ echo 'Completed';} ?></i> </span></p>  
												<?php } ?>
												<?php if($historyVal->action_type !='' && $historyVal->history_of == 1 && $historyVal->action_type != 'add'){ ?>
												<p><span><?php echo $historyVal->action_type; ?> </span></p>  
												<?php } ?>
											</div>
											<?php   
											if($historyVal->history_of == 1){
												$historyDocsList = $this->CustomMdl->getTPIObservatonHistoryDocsParentLog($historyVal->tpi_observation_history_id);
											}else{
												$historyDocsList = $this->CustomMdl->getTPIObservatonHistoryDocs($historyVal->tpi_observation_history_id);
											}
											if(!empty($historyDocsList)){ 
											?>
											<div class="viewdatadoc">
												<div class="title">
													User has uploaded the documents: 
												</div>
												<div class="files">
											<?php foreach($historyDocsList as $docVal){ 
													$filename =	$docVal->doc_name;													
													if($filename){
														$ext = pathinfo($filename, PATHINFO_EXTENSION);
														$extColor='green';
														if($ext == 'pdf') {
															$icon = '<i class="fa fa-file-pdf-o" aria-hidden="true"></i>';
														}elseif($ext == 'docx') {
															$icon = '<i class="fa fa-file-word-o" aria-hidden="true"></i>';
														}else{
															//$icon = '<i class="fa fa-file-o"></i>';
															$icon = '<i class="fa fa-file-image-o" aria-hidden="true"></i>';
														}
													}
												?>
													<a href="<?php echo base_url($docVal->doc_name);?>" target="_blank" title="<?php echo $docVal->doc_name; ?>" ><?php echo $icon; ?></a>
											<?php } ?>
													
												</div>
											</div>
										<?php } ?>
										</div>
									</div>
								</div>
						<?php } ?>
								
							</div>
						</div>
					<?php } ?>
				  </div>
				</div>
			  </div>             
		 
<?php } } } ?>
			
