		<div class="modal-header" style=" border: none; padding: 0px;">
		   <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="z-index: 1;" id="closeAbservationModel">
			  <span aria-hidden="true">&times;</span>
			</button>
		  </div>
		  
		  <form action="" class="sm_inputs" id="manageObservationForm" enctype="multipart/form-data">
			<div class="modal-body tpiedit-body">
				<div class="popupsame">
					<!--
					<div class="selectInputDept mb-3" >
						<div>
							<label for="taskname" class="form-label tpihead"> Observation Title</label>               
						</div>
						<div>
							<input type="text" name="title" id="title" maxlength="200" style="width: 100%;">
							<span class="redcls err_title">  </span>
						</div>
					</div>
					-->
					<div class="selectInputDept" style="margin-bottom: 2px;">
						<div>
							<label for="taskname" class="form-label tpihead">Add Observation</label>               
						</div>
						<div class="createBordergray">
							<input type="hidden" name="edit_tpi_observation_id" id="edit_tpi_observation_id" value="<?php if(!empty($obrDetails)){ echo $obrDetails->tpi_observation_id; } ?>">
							<textarea id="description" name="description" type="text" class="form-control commentsSelect"><?php if(!empty($obrDetails)){ echo $obrDetails->description; } ?></textarea>
							<span class="redcls err_description">  </span>
						</div>
					</div>
					<div class="d-flex justify-content-between">
						<div class="uploadInvoice1">
							<div class="d-flex align-items-center ">
								<div class="pr-2" >
									<label for="taskname" class="form-label">Upload Document<div></div></label>
								</div>
								<div class="observData">
									<div class="invoiceUp">
										<div class="uploadDocDropify">
											<input type="file" id="upload_observation_doc" class="img-input dropify" multiple="multiple" data-height="100">
											<span id="deleteObservationDoc"> </span>
										</div>

										<div class="uploadDocScroll" id="tenderImagesFiles">
											<ul class="new_listing" id="scroll_section_images">
											<!--
												<li class="box_styles relative">
													<span>
														<a href="#" target="_balnk"><i class="fa fa-file-o"></i></a>
														<a href="" class="crossIocn"><i class="fa fa-times" aria-hidden="true"></i></a>
													</span>
												</li> 
											-->	
											<?php if(!empty($obrDocs)){
												foreach($obrDocs as $docVal){ ?>
													<li class="box_styles relative img_top">
														<span class="img_bottom section_area">
															<div>
															<a style="" href="<?php echo base_url($docVal->doc_name); ?>" target="_balnk"><i class="fa fa-file-o"></i></a>
															<a href="javascript:void(0)" class="crossIocn11"><i class="fa fa-times"  id="removeRelevantDoc" data-uniqueDocId="<?php echo $docVal->tpi_observation_doc_id;?>" aria-hidden="true"></i></a> 
															</div>
														</span>
													</li>
											<?php } } ?>
												
											</ul>
										</div>
									</div>
									<span class="redcls errObservaionDoc"> </span>

								</div>
							</div>
							  
						</div>
						
						<div class="selectagencyNew d-flex align-items-center">
							<div class="formView">
								<label class="form-label pr-2">Response Time</label>
								<select class="form-control agencyselect" id="response_time" name="response_time" style="padding:0px;width:46px;">
									<option value="7" <?php if(!empty($obrDetails) && $obrDetails->response_time == 7){ echo 'selected'; } ?>>7</option>
									<option value="15" <?php if(!empty($obrDetails) && $obrDetails->response_time == 15){ echo 'selected'; } ?>>15</option>
									<option value="30" <?php if(!empty($obrDetails) && $obrDetails->response_time == 30){ echo 'selected'; } ?>>30</option>
								</select>
							</div>
							<span class="redcls err_response_time">  </span>
						</div>


						<div class="selectagencyNew d-flex align-items-center">
							<div class="formView">
								<label class="form-label pr-2" style="margin-left: -20px;">Observation<br> Type</label>
								<select class="form-control agencyselect" id="observation_Type" name="observation_Type" style="padding:0px;width:90px;">
									<option value="">Select Type</option>
									<option value="Ground Observation" <?php if(!empty($obrDetails) && $obrDetails->observation_Type == 'Ground Observation'){ echo 'selected'; } ?>>Ground Observation</option>
									<option value="Material & Lab testing Report" <?php if(!empty($obrDetails) && $obrDetails->observation_Type == 'Material & Lab testing Report'){ echo 'selected'; } ?>>Material & Lab testing Report</option>
									<option value="SCADA System" <?php if(!empty($obrDetails) && $obrDetails->observation_Type == 'SCADA System'){ echo 'selected'; } ?>>SCADA System</option>
								</select>
							</div>
							<span class="redcls err_observation_Type">  </span>
						</div>
						
						
						<div class="selectagencyNew d-flex align-items-center">
							<div class="formView">
								<label class="form-label pr-2">Assigned To Agency</label>
								<select class="form-control agencyselect" id="observation_agency_id" name="observation_agency_id" style="margin-top:4px;">
									<option value="">Select agency</option>
								<?php if(!empty($departmentList)){ 
										foreach($departmentList as $dataVal){ ?>
										<option value="<?php echo $dataVal->agency_id; ?>" <?php if(!empty($obrDetails) && $obrDetails->agency_id == $dataVal->agency_id){ echo 'selected'; } ?>><?php echo $dataVal->agency_name; ?></option>
								<?php } } ?>
								</select>
							</div>
							<span class="redcls err_observation_agency_id">  </span>
						</div>
					</div>
				</div>
		  </div>
		  <input type="hidden" name="observation_edit_id" id="observation_edit_id" value="">
		  <div class="modal-footer tpi-edit-footer">
			<span id="loader_icon2" style="display: none;"><img src="<?php echo base_url();?>/assets/public/loading_icon.gif" class="menu-icon"></span> 
			<button type="button" class="btn btn-primary" id="observationSave" ><?php if(!empty($obrDetails)){ echo 'Update'; }else{ echo 'Add';} ?></button>
		  </div>
		  </form>