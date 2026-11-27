<div class="card-body">
    <?php
    $savedCnt = 0;
    $ordinals = ["First", "Second", "Third", "Fourth", "Fifth", "Sixth", "Seventh", "Eighth", "Ninth", "Tenth", "Eleventh", "Twelfth", "Thirteenth", "Fourteenth", "Fifteenth", "Sixteenth", "Seventeenth", "Eighteenth", "Nineteenth", "Twentieth", "Twenty-First", "Twenty-Second", "Twenty-Third", "Twenty-Fourth", "Twenty-Fifth", "Twenty-Sixth", "Twenty-Seventh", "Twenty-Eighth", "Twenty-Ninth", "Thirtieth"];

    $tender_published_date = '';
    $tender_closing_date = '';
    $tender_published = '';
    $technical_evaluation = '';
    $financial_evaluation = '';
    $financial_sanction = '';
    $tender_successful = '';

    $technical_evaluation_date = '';
    $financial_evaluation_date = '';
    $financial_sanction_date = '';
    $tender_reason = '';

    $technical_published_div = "none";
    $technical_evaluation_div = "none";
    $financial_evaluation_div = "none";
    $financial_sanction_div = "none";
    $tender_reason_div = "none";

    $editable = 'no';
    //new section
   //  print_r($add_new_call_data);
    if (!empty($add_new_call_data) && isset($add_new_call_data)) {
        foreach ($add_new_call_data as $key => $addNewCallData) {
            // echo $key;
            $tender_published = $addNewCallData->tender_published;
            $tender_successful = $addNewCallData->tender_successful;
            $edit_id = $addNewCallData->id;
            if ($tender_published == 1) { //yes editable
                if (in_array($tender_successful, [1, 2, NULL])) {
                    //if tender successfull yes/inprocess/Null case
                    $editable = 'yes';

                    $tender_published_date = '';
                    $tender_closing_date = '';
                    $technical_evaluation_date = '';
                    $financial_evaluation_date = '';

                    if (!empty($addNewCallData->tender_published_date)) {
                        $tender_published_date = date('d-m-Y', strtotime($addNewCallData->tender_published_date));
                    }

                    if (!empty($addNewCallData->tender_closing_date)) {
                        $tender_closing_date = date('d-m-Y', strtotime($addNewCallData->tender_closing_date));
                    }
                    $technical_evaluation = $addNewCallData->technical_evaluation;
                    $financial_evaluation = $addNewCallData->financial_evaluation;
                    $financial_sanction = $addNewCallData->financial_sanction;

                    $technical_published_div = 'block';

                    if ($technical_evaluation == 1) {

                        if (!empty($addNewCallData->technical_evaluation_date)) {
                            $technical_evaluation_date = date('d-m-Y', strtotime($addNewCallData->technical_evaluation_date));
                        }

                        $technical_evaluation_div = 'block';
                    }

                    if ($financial_evaluation == 1) {
                        if (!empty($addNewCallData->financial_evaluation_date)) {
                            $financial_evaluation_date = date('d-m-Y', strtotime($addNewCallData->financial_evaluation_date));
                        }
                        $financial_evaluation_div = 'block';
                    }

                    if ($financial_sanction == 1) {
                        $financial_sanction_date = !empty($addNewCallData->financial_sanction_date)
                            ? date('d-m-Y', strtotime($addNewCallData->financial_sanction_date))
                            : '';

                        $financial_sanction_div = 'block';
                    }

                    if ($tender_successful == 0 && $tender_successful != NULL) {
                        $tender_reason_div = "block";
                        $tender_reason = '';
                    } 
                    
                } else if ($tender_successful == 0) {
                    $tender_reason = $addNewCallData->tender_reason;

                    $tenderPublishedImgDoc = "";
                    $financialImgDoc = "";
                 //   print_r($addNewCallData);
				
					if (!empty($addNewCallData->tender_published_date)) {
						$Edit_tender_published_date =  date('d-m-Y', strtotime($addNewCallData->tender_published_date));
					} else {
						$Edit_tender_published_date = ''; // Or alternative default
					}
					
					if (!empty($addNewCallData->tender_closing_date)) {
						$Edit_tender_closing_date =  date('d-m-Y', strtotime($addNewCallData->tender_closing_date));
					} else {
						$Edit_tender_closing_date = ''; // Or alternative default
					}
					
					if (!empty($addNewCallData->tender_closing_date)) {
						$Edit_technical_evaluation_date =  date('d-m-Y', strtotime($addNewCallData->technical_evaluation_date));
					} else {
						$Edit_technical_evaluation_date = ''; // Or alternative default
					}
					
					if (!empty($addNewCallData->financial_evaluation_date)) {
						$Edit_financial_evaluation_date =  date('d-m-Y', strtotime($addNewCallData->financial_evaluation_date));
					} else {
						$Edit_financial_evaluation_date = ''; // Or alternative default
					}
					
						if (!empty($addNewCallData->financial_sanction_date)) {
						$Edit_financial_sanction_date =  date('d-m-Y', strtotime($addNewCallData->financial_sanction_date));
					} else {
						$Edit_financial_sanction_date= ''; // Or alternative default
					}
					
                    $savedCnt++; ?>
					<?php /*?>	
					   <div class="add_new_call_box">
						 <div class="card">
							<div class="card-body">
								<div class="row">
									<div class="col-12 mb-1">
										<div class="d-flex justify-content-between align-items-center text-red">
											<h3 class="font-size-16 text-red tender_process_heading" id="tender_process_heading"> <?= $this->lang->line('tender_process')?> <?= $ordinals[$key]; ?> </h3>
											<div class="d-flex justify-content-between">
											<strong><?= $ordinals[$key]; ?> <?= $this->lang->line('call_status');?>:</strong>
											<?php if ($tender_successful == 0) { ?>
												<label class="text-danger"><?= $this->lang->line('failed');?></label>
											<?php } ?>
										</div>
											
										</div>
									</div>
									<div class="col-md-3 mb-2">
										
									</div>
								</div>
								<input type="hidden" name="edit_id" id="edit_id" value="<?= $addNewCallData->id; ?>">
								<div class="row">
									<div class="col-12 mb-3">
										<div class="form-group d-flex align-items-center row">
											<label for="" class="font-weight-medium m-0 col-md-2 pl-0"><?= $this->lang->line('tender_published');?></label>
											<div class="col-md-8 ">
												<input type="hidden" class="add_new_key_val" name="add_new_key_val[]" id="" value="<?= $addNewCallData->id; ?>">
												<div class="custom-control custom-radio custom-control-inline mr-5">
													<input type="radio" id="radio_tender_published_yes_<?= $addNewCallData->id ?>" value="1" name="radio_tender_published_<?= $addNewCallData->id ?>" class="custom-control-input parent-tender" 
													<?= ($addNewCallData->tender_published !== NULL && $addNewCallData->tender_published == 1) ? 'checked' : ''; ?>>
													<label class="custom-control-label" for="radio_tender_published_yes_<?= $addNewCallData->id ?>"><?= $this->lang->line('yes');?></label>
												</div>
												<div class="custom-control custom-radio custom-control-inline ">
													<input type="radio" id="radio_tender_published_no_<?= $addNewCallData->id ?>" value="0" name="radio_tender_published_<?= $addNewCallData->id ?>" class="custom-control-input parent-tender"
													<?= ($addNewCallData->tender_published !== NULL && $addNewCallData->tender_published == 0) ? 'checked' : ''; ?>>
													<label class="custom-control-label" for="radio_tender_published_no_<?= $addNewCallData->id ?>"><?= $this->lang->line('no');?></label>
												</div>
											</div>
											<span id="err_radio_tender_published" class="text-danger"></span>
										</div>
									</div>
									<div class="col-md-4 tender_published_div">
										<div class="form-group">
											<label for="" class="font-weight-medium"><?= $this->lang->line('tender_published_date');?></label>
											<div class="input-daterange input-group position-relative" data-provide="datepicker">
												<input type="text" class="form-control text-left" name="tender_published_date_<?= $addNewCallData->id ?>" id="tender_published_date_<?= $addNewCallData->id ?>" placeholder="Select Date"
												value="<?=$Edit_tender_published_date; ?>" readonly>
												<span class="fa fa-calendar"></span>
											</div>
											<span id="err_tender_published" class="text-danger"></span>
										</div>
									</div>
									<div class="col-md-4 tender_published_div">
										<div class="form-group">
											<label for="" class="font-weight-medium"><?= $this->lang->line('tender_closing_date');?></label>
											<div class="input-daterange input-group position-relative" data-provide="datepicker">
												<input type="text" class="form-control text-left" name="tender_closing_date_<?= $addNewCallData->id ?>" id="tender_closing_date_<?= $addNewCallData->id ?>" placeholder="Select Date"
												value="<?= $Edit_tender_closing_date; ?>" readonly>
												<span class="fa fa-calendar"></span>
											</div>
											<span id="err_tender_closing_date" class="text-danger"></span>
										</div>
									</div>
									<div class="col-md-4 tender_published_div">
										<div class="form-group">
											<label for="taskname" class="docUploadResponse mb-0"><?= $this->lang->line('upload_document')?></label>
											<div class="d-flex" style="gap:10px;">
												<div class=" input-group inputDropifyResponse">
													<div
														class="image-upload text-left uploadDocDropify">
														<label for="project_document"> </label>
														<input class="dropify" type="file" id="tender_published_doc_<?= $addNewCallData->id ?>" name="tender_published_doc_<?= $addNewCallData->id ?>" value="" data-fieldname="tender_published_doc_arr_<?= $addNewCallData->id ?>" multiple="multiple" accept=".pdf,.docx,.jpg,.jpeg,.png">
													</div>
													<span class="ml-1 mt-3 onlyjpg"><?= $this->lang->line('upload_note')?></span>

												</div>
												<ul id="tender_published_doc_arr_<?= $addNewCallData->id ?>" class="new_listing d-flex p-0">
													<?php if (!empty($pro_doc_list)) : ?>
														<?php foreach ($pro_doc_list as $doc) :
															if ($doc->tender_id == $addNewCallData->id && $doc->doc_field_name == 'tender_published_doc_arr') {
																$fieldName = $doc->doc_field_name . '_' . $doc->tender_id;
																$docPath = base_url($doc->doc_field_value);
														?>
																<li class="p-0 bg-transparent border-0">
																	<input type="hidden" name="<?= $fieldName ?>[]" value="<?= $doc->doc_field_value ?>">
																	<div class="relative boxs_doc rounded-2">
																		<div class="boxs_doc border border-1 rounded-2 px-2 py-1">
																			<a href="<?= $docPath ?>" target="_blank">
																				<i class="fa fa-image" aria-hidden="true"></i>
																			</a>
																			<i class="fa fa-close close_crosssa" id="removeRelevantDoc"
																				data-uniquedocid="<?= $doc->doc_id ?>"
																				data-fieldname="<?= $fieldName ?>"
																				style="display: block;"></i>
																		</div>
																	</div>
																</li>
														<?php }
														endforeach; ?>
													<?php endif; ?>
												</ul>
											</div>
											<span id="err_tender_published_doc" class="text-danger"></span>
										</div>
									</div>

								</div>
								<div class="row tender_published_div">
									<div class="col-md-3 mb-3 ">
										<div class="form-group d-flex align-items-center row">
											<label for="" class="font-weight-medium mb-2 col-md-12 pl-0"><?= $this->lang->line('technical_evaluation')?></label>
											<div class="col-md-12 pl-0">
												<div class="custom-control custom-radio custom-control-inline mr-5">
													<input type="radio" id="radio_technical_evaluation_yes_<?= $addNewCallData->id ?>" name="radio_technical_evaluation_<?= $addNewCallData->id ?>" value="1" class="custom-control-input"
													<?= ($addNewCallData->technical_evaluation !== NULL && $addNewCallData->technical_evaluation == 1) ? 'checked' : ''; ?>>
													<label class="custom-control-label" for="radio_technical_evaluation_yes_<?= $addNewCallData->id ?>"><?= $this->lang->line('yes')?></label>
												</div>
												<div class="custom-control custom-radio custom-control-inline ">
													<input type="radio" id="radio_technical_evaluation_no_<?= $addNewCallData->id ?>" name="radio_technical_evaluation_<?= $addNewCallData->id ?>" value="0" class="custom-control-input"
													<?= ($addNewCallData->technical_evaluation !== NULL && $addNewCallData->technical_evaluation == 0) ? 'checked' : ''; ?>>
													<label class="custom-control-label" for="radio_technical_evaluation_no_<?= $addNewCallData->id ?>"><?= $this->lang->line('no')?></label>
												</div>
											</div>
											<span id="err_technical_evaluation" class="text-danger"></span>
										</div>
									</div>
									<div class="col-md-3 technical_evaluation_date_div">
										<div class="form-group">
											<label for="" class="font-weight-medium"><?= $this->lang->line('technical_evaluation_date')?></label>
											<div class="input-daterange input-group position-relative" data-provide="datepicker">
												<input type="text" class="form-control text-left" name="technical_evaluation_date_<?= $addNewCallData->id ?>" id="technical_evaluation_date_<?= $addNewCallData->id ?>" placeholder="Select Date"
												value="<?= $Edit_technical_evaluation_date; ?>" readonly>
												<span class="fa fa-calendar"></span>
											</div>
											<span id="err_technical_evaluation_date" class="text-danger"></span>
										</div>
									</div>

									<div class="col-md-3 mb-3">
										<div class="form-group d-flex align-items-center row">
											<label for="" class="font-weight-medium mb-2 col-md-12 pl-0"><?= $this->lang->line('financial_evaluation')?></label>
											<div class="col-md-12 pl-0">
												<div class="custom-control custom-radio custom-control-inline mr-5">
													<input type="radio" id="radio_financial_evaluation_yes_<?= $addNewCallData->id ?>" name="radio_financial_evaluation_<?= $addNewCallData->id ?>" value="1" class="custom-control-input"
													<?= ($addNewCallData->financial_evaluation !== NULL && $addNewCallData->financial_evaluation == 1) ? 'checked' : ''; ?>>
													<label class="custom-control-label" for="radio_financial_evaluation_yes_<?= $addNewCallData->id ?>"><?= $this->lang->line('yes')?></label>
												</div>
												<div class="custom-control custom-radio custom-control-inline ">
													<input type="radio" id="radio_financial_evaluation_no_<?= $addNewCallData->id ?>" name="radio_financial_evaluation_<?= $addNewCallData->id ?>" value="0" class="custom-control-input"
													<?= ($addNewCallData->financial_evaluation !== NULL && $financial_evaluation == 0) ? 'checked' : ''; ?>>
													<label class="custom-control-label" for="radio_financial_evaluation_no_<?= $addNewCallData->id ?>"><?= $this->lang->line('no')?></label>
												</div>
											</div>
											<span id="err_financial_evaluation" class="text-danger"></span>
										</div>
									</div>

									<div class="col-md-3 financial_evaluation_div">
										<div class="form-group">
											<label for="" class="font-weight-medium"><?= $this->lang->line('financial_evaluation_date')?></label>
											<div class="input-daterange input-group position-relative" data-provide="datepicker">
												<input type="text" class="form-control text-left" name="financial_evaluation_date_<?= $addNewCallData->id ?>" id="financial_evaluation_date_<?= $addNewCallData->id ?>" placeholder="Select Date"
												value="<?= $Edit_financial_evaluation_date; ?>">
												<span class="fa fa-calendar"></span>
											</div>
											<span id="err_financial_evaluation_date" class="text-danger"></span>
										</div>
									</div>

									<div class="col-md-3 mb-3">
										<div class="form-group d-flex align-items-center row">
											<label for="" class="font-weight-medium mb-2 col-md-12 pl-0"><?= $this->lang->line('financial_sanction')?></label>
											<div class="col-md-12 pl-0">
												<div class="custom-control custom-radio custom-control-inline mr-5">
													<input type="radio" id="radio_financial_sanction_yes_<?= $addNewCallData->id ?>" name="radio_financial_sanction_<?= $addNewCallData->id ?>" value="1" class="custom-control-input"
													<?= ($addNewCallData->financial_sanction !== NULL && $addNewCallData->financial_sanction == 1) ? 'checked' : ''; ?>>
													<label class="custom-control-label" for="radio_financial_sanction_yes_<?= $addNewCallData->id ?>"><?= $this->lang->line('yes')?></label>
												</div>
												<div class="custom-control custom-radio custom-control-inline ">
													<input type="radio" id="radio_financial_sanction_no_<?= $addNewCallData->id ?>" name="radio_financial_sanction_<?= $addNewCallData->id ?>" value="0" class="custom-control-input"
													<?= ($addNewCallData->financial_sanction !== NULL && $addNewCallData->financial_sanction == 0) ? 'checked' : ''; ?>>
													<label class="custom-control-label" for="radio_financial_sanction_no_<?= $addNewCallData->id ?>"><?= $this->lang->line('no')?></label>
												</div>
												<span id="err_financial_sanction" class="text-danger"></span>
											</div>
										</div>
									</div>
									<div class="col-md-4 financial_sanction_div">
										<div class="form-group">
											<label for="" class="font-weight-medium"><?= $this->lang->line('financial_sanction_date')?></label>
											<div class="input-daterange input-group position-relative" data-provide="datepicker">
												<input type="text" class="form-control text-left" name="financial_sanction_date_<?= $addNewCallData->id ?>" id="financial_sanction_date_<?= $addNewCallData->id ?>" placeholder="Select Date"
												value="<?= $Edit_financial_sanction_date; ?>">
												<span class="fa fa-calendar"></span>
											</div>
											<span id="err_financial_sanction_date" class="text-danger"></span>
										</div>
									</div>
									<div class="col-md-4 financial_sanction_div" style="display:<?= $financial_sanction_div; ?>">
										<div class="form-group">
											<label for="taskname" class="docUploadResponse mb-0"><?= $this->lang->line('upload_document')?></label>
											<div class="d-flex" style="gap:10px;">
												<div class=" input-group inputDropifyResponse">
													<div
														class="image-upload text-left uploadDocDropify">
														<label for="project_document"> </label>
														<input class="dropify" type="file" id="financial_doc_<?= $addNewCallData->id ?>" name="financial_doc_<?= $addNewCallData->id ?>" data-fieldname="financial_doc_arr_<?= $addNewCallData->id ?>" multiple="multiple" accept=".pdf,.docx,.jpg,.jpeg,.png">
													</div>
													<span class="ml-1 mt-3 onlyjpg"><?= $this->lang->line('upload_note')?></span>

												</div>
												<ul id="financial_doc_arr_<?= $addNewCallData->id ?>" class="new_listing d-flex p-0">
													<?php
													if (!empty($pro_doc_list)) { ?>
														<?php foreach ($pro_doc_list as $doc) {
															if ($doc->tender_id == $addNewCallData->id && trim($doc->doc_field_name) == 'financial_doc_arr') {
																$fieldName = $doc->doc_field_name . '_' . $doc->tender_id;
																$docPath = base_url($doc->doc_field_value); ?>
																<li class="p-0 bg-transparent border-0">
																	<input type="hidden" name="<?= $fieldName ?>[]" value="<?= $doc->doc_field_value ?>">
																	<div class="relative boxs_doc rounded-2">
																		<div class="boxs_doc border border-1 rounded-2 px-2 py-1">
																			<a href="<?= $docPath ?>" target="_blank">
																				<i class="fa fa-image" aria-hidden="true"></i>
																			</a>
																			<i class="fa fa-close close_crosssa" id="removeRelevantDoc"
																				data-uniquedocid="<?= $doc->doc_id ?>"
																				data-fieldname="<?= $fieldName ?>"
																				style="display: block;"></i>
																		</div>
																	</div>
																</li>
													<?php }
														}
													} ?>
												</ul>
											</div>
											<span id="err_financial_doc" class="text-danger"></span>
										</div>
									</div>

									<div class="col-md-12 mb-3">
										<div class="form-group d-flex align-items-center row">
											<label for="" class="font-weight-medium mb-0 col-md-2 pl-0"><?= $this->lang->line('tender_successful')?></label>
											<div class="col-md-8 ">
												<div class="custom-control custom-radio custom-control-inline mr-5">
													<input type="radio" id="radio_tender_successful_yes_<?= $addNewCallData->id ?>" name="radio_tender_successful_<?= $addNewCallData->id ?>" value="1" class="custom-control-input sf-tender"
													<?= ($addNewCallData->tender_successful == 1) ? 'checked' : ''; ?>>
													<label class="custom-control-label" for="radio_tender_successful_yes_<?= $addNewCallData->id ?>"><?= $this->lang->line('yes')?></label>
												</div>
												<div class="custom-control custom-radio custom-control-inline mr-5">
													<input type="radio" id="radio_tender_successful_no_<?= $addNewCallData->id ?>" name="radio_tender_successful_<?= $addNewCallData->id ?>" value="0" class="custom-control-input sf-tender"
													<?= ($addNewCallData->tender_successful == 0) ? 'checked' : ''; ?>>
													<label class="custom-control-label" for="radio_tender_successful_no_<?= $addNewCallData->id ?>"><?= $this->lang->line('no')?></label>
												</div>
												<div class="custom-control custom-radio custom-control-inline ">
													<input type="radio" id="radio_tender_successful_inprocess_<?= $addNewCallData->id ?>" name="radio_tender_successful_<?= $addNewCallData->id ?>" value="2" class="custom-control-input sf-tender"
													<?= ($addNewCallData->tender_successful == 2) ? 'checked' : ''; ?>>
													<label class="custom-control-label" for="radio_tender_successful_inprocess_<?= $addNewCallData->id ?>"><?= $this->lang->line('in_process');?></label>
												</div>
											</div>
											<span id="err_tender_successful" class="text-danger"></span>
										</div>
									</div>
									<div class="col-12 tender_successful_div" style="display:<?= $tender_reason_div; ?>">
										<div class="form-group">
											<label for="" class="font-weight-medium"><?= $this->lang->line('reason');?></label>
											<textarea class="form-control" id="tender_reason_<?= $addNewCallData->id ?>" name="tender_reason_<?= $addNewCallData->id ?>" rows="3"><?= $addNewCallData->tender_reason; ?></textarea>
											<span id="err_tender_reason" class="text-danger"></span>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					
					
				<?php */?>		
					
					
				
					
                  <div class="add_new_call_box">
                      
                    <div class="card">
                        <div class="card-body edit-sum">
                            <div class="edit-summary">
                                <div class="col-12">
                                    <h3 class="font-size-16 text-red"><?= $ordinals[$key]; ?> <?= $this->lang->line('call_status');?></h3>
                                    <hr class="my-1">
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-3 mb-2">
                                        <div class="d-flex justify-content-between">
                                            <strong><?= $ordinals[$key]; ?> <?= $this->lang->line('call_status');?>:</strong>
                                            <?php if ($tender_successful == 0) { ?>
                                                <label class="text-danger"><?= $this->lang->line('failed');?></label>
                                            <?php } ?>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <div class="d-flex justify-content-between">
                                            <strong><?= $this->lang->line('tender_published_date');?>:</strong>
                                            <label class="text-success">
                                                <?php
                                                if (!empty($addNewCallData->tender_published_date)) {
                                                    echo date('d/m/Y', strtotime($addNewCallData->tender_published_date));
                                                }
                                                ?></label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <div class="d-flex justify-content-between">
                                            <strong><?= $this->lang->line('tender_closing_date');?>:</strong>
                                            <label class="text-success">
                                                <?php
                                                if (!empty($addNewCallData->tender_closing_date)) {
                                                    echo date('d/m/Y', strtotime($addNewCallData->tender_closing_date));
                                                }
                                                ?></label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <div class="d-flex justify-content-between">
                                            <strong><?= $this->lang->line('tender_published_document');?>:</strong>
                                            <?php if (!empty($pro_doc_list)) : ?>
                                                <?php foreach ($pro_doc_list as $doc) :
                                                    if ($doc->tender_id == $edit_id && $doc->doc_field_name == 'tender_published_doc_arr') :
                                                        $docPath = base_url($doc->doc_field_value);
                                                ?>
                                                        <a href="<?= $docPath ?>" target="_blank">
                                                            <?= basename($doc->doc_field_value) ?>
                                                        </a><br>
                                                <?php endif;
                                                endforeach; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <div class="d-flex justify-content-between">
                                            <strong><?= $this->lang->line('technical_evaluation_date');?>:</strong>
                                            <label class="text-success">
                                                <?php
                                                if (!empty($addNewCallData->technical_evaluation_date)) {
                                                    echo date('d/m/Y', strtotime($addNewCallData->technical_evaluation_date));
                                                }
                                                ?></label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <div class="d-flex justify-content-between">
                                            <strong><?= $this->lang->line('financial_evaluation_date');?>:</strong>
                                            <label class="text-success">
                                                <?php
                                                if (!empty($addNewCallData->financial_evaluation_date)) {
                                                    echo date('d/m/Y', strtotime($addNewCallData->financial_evaluation_date));
                                                }
                                                ?></label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <div class="d-flex justify-content-between">
                                            <strong><?= $this->lang->line('financial_sanction_date');?>:</strong>
                                            <label class="text-success">
                                                <?php
                                                if (!empty($addNewCallData->financial_sanction_date)) {
                                                    echo date('d/m/Y', strtotime($addNewCallData->financial_sanction_date));
                                                }
                                                ?></label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="d-flex justify-content-between">
                                            <strong><?= $this->lang->line('financial_sanction_document');?>:</strong>
                                            <?php if (!empty($pro_doc_list)) : ?>
                                                <?php foreach ($pro_doc_list as $doc) :
                                                    if ($doc->tender_id == $edit_id && $doc->doc_field_name == 'financial_doc_arr') :
                                                        $docPath = base_url($doc->doc_field_value);
                                                ?>
                                                        <a href="<?= $docPath ?>" target="_blank">
                                                            <?= basename($doc->doc_field_value) ?>
                                                        </a><br>
                                                <?php endif;
                                                endforeach; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="d-block ">
                                            <strong><?= $this->lang->line('reason');?>:</strong>
                                            <?php
                                            if (!empty($addNewCallData->tender_reason)) {
                                                echo ($addNewCallData->tender_reason);
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
				</div>			
        <?php
                }
            }
        }
    }
    //end new section
    if ($editable == 'yes') { ?>
        <div class="add_new_call_box">
            
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 mb-1">
                            <div class="d-flex justify-content-between align-items-center text-red">
                                <h3 class="font-size-16 text-red tender_process_heading" id="tender_process_heading"> <?= $this->lang->line('tender_process')?> <?= $ordinals[$savedCnt]; ?> </h3>
                                <button type="button" class="viewOnly px-5 btn btn-primary createTask red-tooltip add_new_call"> <?= $this->lang->line('add_new_call')?></button>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="edit_id" id="edit_id" value="<?= $edit_id; ?>">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <div class="form-group d-flex align-items-center row">
                                <label for="" class="font-weight-medium m-0 col-md-2 pl-0"><?= $this->lang->line('tender_published');?></label>
                                <div class="col-md-8 ">
                                    <input type="hidden" class="add_new_key_val" name="add_new_key_val[]" id="" value="<?= $edit_id; ?>">
                                    <div class="custom-control custom-radio custom-control-inline mr-5">
                                        <input type="radio" id="radio_tender_published_yes_<?= $edit_id ?>" value="1" name="radio_tender_published_<?= $edit_id ?>" class="custom-control-input parent-tender"
										<?= ($tender_published !== NULL && $tender_published == 1) ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="radio_tender_published_yes_<?= $edit_id ?>"><?= $this->lang->line('yes');?></label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline ">
                                        <input type="radio" id="radio_tender_published_no_<?= $edit_id ?>" value="0" name="radio_tender_published_<?= $edit_id ?>" class="custom-control-input parent-tender"
                                         <?= ($tender_published !== NULL && $tender_published == 0) ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="radio_tender_published_no_<?= $edit_id ?>"><?= $this->lang->line('no');?></label>
                                    </div>
                                </div>
                                <span id="err_radio_tender_published" class="text-danger"></span>
                            </div>
                        </div>
                        <div class="col-md-4 tender_published_div" style="display:<?= $technical_published_div; ?>">
                            <div class="form-group">
                                <label for="" class="font-weight-medium"><?= $this->lang->line('tender_published_date');?></label>
                                <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                    <input type="text" class="form-control text-left" name="tender_published_date_<?= $edit_id ?>" id="tender_published_date_<?= $edit_id ?>" placeholder="Select Date" value="<?= $tender_published_date; ?>" readonly>
                                    <span class="fa fa-calendar"></span>
                                </div>
                                <span id="err_tender_published" class="text-danger"></span>
                            </div>
                        </div>
                        <div class="col-md-4 tender_published_div" style="display:<?= $technical_published_div; ?>">
                            <div class="form-group">
                                <label for="" class="font-weight-medium"><?= $this->lang->line('tender_closing_date');?></label>
                                <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                    <input type="text" class="form-control text-left" name="tender_closing_date_<?= $edit_id ?>" id="tender_closing_date_<?= $edit_id ?>" placeholder="Select Date" value="<?= $tender_closing_date; ?>" readonly>
                                    <span class="fa fa-calendar"></span>
                                </div>
                                <span id="err_tender_closing_date" class="text-danger"></span>
                            </div>
                        </div>
                        <div class="col-md-4 tender_published_div" style="display:<?= $technical_published_div; ?>">
                            <div class="form-group">
                                <label for="taskname" class="docUploadResponse mb-0"><?= $this->lang->line('upload_document')?></label>
                                <div class="d-flex" style="gap:10px;">
                                    <div class=" input-group inputDropifyResponse">
                                        <div
                                            class="image-upload text-left uploadDocDropify">
                                            <label for="project_document"> </label>
                                            <input class="dropify" type="file" id="tender_published_doc_<?= $edit_id ?>" name="tender_published_doc_<?= $edit_id ?>" value="" data-fieldname="tender_published_doc_arr_<?= $edit_id ?>" multiple="multiple" accept=".pdf,.docx,.jpg,.jpeg,.png">
                                        </div>
                                        <span class="ml-1 mt-3 onlyjpg"><?= $this->lang->line('upload_note')?></span>

                                    </div>
                                    <ul id="tender_published_doc_arr_<?= $edit_id ?>" class="new_listing d-flex p-0">
                                        <?php if (!empty($pro_doc_list)) : ?>
                                            <?php foreach ($pro_doc_list as $doc) :
                                                if ($doc->tender_id == $edit_id && $doc->doc_field_name == 'tender_published_doc_arr') {
                                                    $fieldName = $doc->doc_field_name . '_' . $doc->tender_id;
                                                    $docPath = base_url($doc->doc_field_value);
                                            ?>
                                                    <li class="p-0 bg-transparent border-0">
                                                        <input type="hidden" name="<?= $fieldName ?>[]" value="<?= $doc->doc_field_value ?>">
                                                        <div class="relative boxs_doc rounded-2">
                                                            <div class="boxs_doc border border-1 rounded-2 px-2 py-1">
                                                                <a href="<?= $docPath ?>" target="_blank">
                                                                    <i class="fa fa-image" aria-hidden="true"></i>
                                                                </a>
                                                                <i class="fa fa-close close_crosssa" id="removeRelevantDoc"
                                                                    data-uniquedocid="<?= $doc->doc_id ?>"
                                                                    data-fieldname="<?= $fieldName ?>"
                                                                    style="display: block;"></i>
                                                            </div>
                                                        </div>
                                                    </li>
                                            <?php }
                                            endforeach; ?>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                                <span id="err_tender_published_doc" class="text-danger"></span>
                            </div>
                        </div>

                    </div>
                    <div class="row tender_published_div">
                        <div class="col-md-3 mb-3 ">
                            <div class="form-group d-flex align-items-center row">
                                <label for="" class="font-weight-medium mb-2 col-md-12 pl-0"><?= $this->lang->line('technical_evaluation')?></label>
                                <div class="col-md-12 pl-0">
                                    <div class="custom-control custom-radio custom-control-inline mr-5">
                                        <input type="radio" id="radio_technical_evaluation_yes_<?= $edit_id ?>" name="radio_technical_evaluation_<?= $edit_id ?>" value="1" class="custom-control-input" <?= ($technical_evaluation !== NULL && $technical_evaluation == 1) ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="radio_technical_evaluation_yes_<?= $edit_id ?>"><?= $this->lang->line('yes')?></label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline ">
                                        <input type="radio" id="radio_technical_evaluation_no_<?= $edit_id ?>" name="radio_technical_evaluation_<?= $edit_id ?>" value="0" class="custom-control-input" <?= ($technical_evaluation !== NULL && $technical_evaluation == 0) ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="radio_technical_evaluation_no_<?= $edit_id ?>"><?= $this->lang->line('no')?></label>
                                    </div>
                                </div>
                                <span id="err_technical_evaluation" class="text-danger"></span>
                            </div>
                        </div>
                        <div class="col-md-3 technical_evaluation_date_div" style="display:<?= $technical_evaluation_div; ?>">
                            <div class="form-group">
                                <label for="" class="font-weight-medium"><?= $this->lang->line('technical_evaluation_date')?></label>
                                <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                    <input type="text" class="form-control text-left" name="technical_evaluation_date_<?= $edit_id ?>" id="technical_evaluation_date_<?= $edit_id ?>" placeholder="Select Date" value="<?= $technical_evaluation_date; ?>" readonly>
                                    <span class="fa fa-calendar"></span>
                                </div>
                                <span id="err_technical_evaluation_date" class="text-danger"></span>
                            </div>
                        </div>

                        <div class="col-md-3 mb-3">
                            <div class="form-group d-flex align-items-center row">
                                <label for="" class="font-weight-medium mb-2 col-md-12 pl-0"><?= $this->lang->line('financial_evaluation')?></label>
                                <div class="col-md-12 pl-0">
                                    <div class="custom-control custom-radio custom-control-inline mr-5">
                                        <input type="radio" id="radio_financial_evaluation_yes_<?= $edit_id ?>" name="radio_financial_evaluation_<?= $edit_id ?>" value="1" class="custom-control-input" <?= ($financial_evaluation !== NULL && $financial_evaluation == 1) ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="radio_financial_evaluation_yes_<?= $edit_id ?>"><?= $this->lang->line('yes')?></label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline ">
                                        <input type="radio" id="radio_financial_evaluation_no_<?= $edit_id ?>" name="radio_financial_evaluation_<?= $edit_id ?>" value="0" class="custom-control-input" <?= ($financial_evaluation !== NULL && $financial_evaluation == 0) ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="radio_financial_evaluation_no_<?= $edit_id ?>"><?= $this->lang->line('no')?></label>
                                    </div>
                                </div>
                                <span id="err_financial_evaluation" class="text-danger"></span>
                            </div>
                        </div>

                        <div class="col-md-3 financial_evaluation_div" style="display:<?= $financial_evaluation_div; ?>">
                            <div class="form-group">
                                <label for="" class="font-weight-medium"><?= $this->lang->line('financial_evaluation_date')?></label>
                                <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                    <input type="text" class="form-control text-left" name="financial_evaluation_date_<?= $edit_id ?>" id="financial_evaluation_date_<?= $edit_id ?>" placeholder="Select Date" value="<?= !empty($financial_evaluation_date) ? date('d-m-Y', strtotime($financial_evaluation_date)) : ''; ?>">
                                    <span class="fa fa-calendar"></span>
                                </div>
                                <span id="err_financial_evaluation_date" class="text-danger"></span>
                            </div>
                        </div>

                        <div class="col-md-3 mb-3">
                            <div class="form-group d-flex align-items-center row">
                                <label for="" class="font-weight-medium mb-2 col-md-12 pl-0"><?= $this->lang->line('financial_sanction')?></label>
                                <div class="col-md-12 pl-0">
                                    <div class="custom-control custom-radio custom-control-inline mr-5">
                                        <input type="radio" id="radio_financial_sanction_yes_<?= $edit_id ?>" name="radio_financial_sanction_<?= $edit_id ?>" value="1" class="custom-control-input" <?= ($financial_sanction !== NULL && $financial_sanction == 1) ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="radio_financial_sanction_yes_<?= $edit_id ?>"><?= $this->lang->line('yes')?></label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline ">
                                        <input type="radio" id="radio_financial_sanction_no_<?= $edit_id ?>" name="radio_financial_sanction_<?= $edit_id ?>" value="0" class="custom-control-input" <?= ($financial_sanction !== NULL && $financial_sanction == 0) ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="radio_financial_sanction_no_<?= $edit_id ?>"><?= $this->lang->line('no')?></label>
                                    </div>
                                    <span id="err_financial_sanction" class="text-danger"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 financial_sanction_div" style="display:<?= $financial_sanction_div; ?>">
                            <div class="form-group">
                                <label for="" class="font-weight-medium"><?= $this->lang->line('financial_sanction_date')?></label>
                                <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                    <input type="text" class="form-control text-left" name="financial_sanction_date_<?= $edit_id ?>" id="financial_sanction_date_<?= $edit_id ?>" placeholder="Select Date" value="<?= $financial_sanction_date; ?>">
                                    <span class="fa fa-calendar"></span>
                                </div>
                                <span id="err_financial_sanction_date" class="text-danger"></span>
                            </div>
                        </div>
                        <div class="col-md-4 financial_sanction_div" style="display:<?= $financial_sanction_div; ?>">
                            <div class="form-group">
                                <label for="taskname" class="docUploadResponse mb-0"><?= $this->lang->line('upload_document')?></label>
                                <div class="d-flex" style="gap:10px;">
                                    <div class=" input-group inputDropifyResponse">
                                        <div
                                            class="image-upload text-left uploadDocDropify">
                                            <label for="project_document"> </label>
                                            <input class="dropify" type="file" id="financial_doc_<?= $edit_id ?>" name="financial_doc_<?= $edit_id ?>" data-fieldname="financial_doc_arr_<?= $edit_id ?>" multiple="multiple" accept=".pdf,.docx,.jpg,.jpeg,.png">
                                        </div>
                                        <span class="ml-1 mt-3 onlyjpg"><?= $this->lang->line('upload_note')?></span>

                                    </div>
                                    <ul id="financial_doc_arr_<?= $edit_id ?>" class="new_listing d-flex p-0">
                                        <?php
                                        if (!empty($pro_doc_list)) { ?>
                                            <?php foreach ($pro_doc_list as $doc) {
                                                if ($doc->tender_id == $edit_id && trim($doc->doc_field_name) == 'financial_doc_arr') {
                                                    $fieldName = $doc->doc_field_name . '_' . $doc->tender_id;
                                                    $docPath = base_url($doc->doc_field_value); ?>
                                                    <li class="p-0 bg-transparent border-0">
                                                        <input type="hidden" name="<?= $fieldName ?>[]" value="<?= $doc->doc_field_value ?>">
                                                        <div class="relative boxs_doc rounded-2">
                                                            <div class="boxs_doc border border-1 rounded-2 px-2 py-1">
                                                                <a href="<?= $docPath ?>" target="_blank">
                                                                    <i class="fa fa-image" aria-hidden="true"></i>
                                                                </a>
                                                                <i class="fa fa-close close_crosssa" id="removeRelevantDoc"
                                                                    data-uniquedocid="<?= $doc->doc_id ?>"
                                                                    data-fieldname="<?= $fieldName ?>"
                                                                    style="display: block;"></i>
                                                            </div>
                                                        </div>
                                                    </li>
                                        <?php }
                                            }
                                        } ?>
                                    </ul>
                                </div>
                                <span id="err_financial_doc" class="text-danger"></span>
                            </div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <div class="form-group d-flex align-items-center row">
                                <label for="" class="font-weight-medium mb-0 col-md-2 pl-0"><?= $this->lang->line('tender_successful')?></label>
                                <div class="col-md-8 ">
                                    <div class="custom-control custom-radio custom-control-inline mr-5">
                                        <input type="radio" id="radio_tender_successful_yes_<?= $edit_id ?>" name="radio_tender_successful_<?= $edit_id ?>" value="1" class="custom-control-input sf-tender" <?= ($tender_successful == 1) ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="radio_tender_successful_yes_<?= $edit_id ?>"><?= $this->lang->line('yes')?></label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline mr-5">
                                        <input type="radio" id="radio_tender_successful_no_<?= $edit_id ?>" name="radio_tender_successful_<?= $edit_id ?>" value="0" class="custom-control-input sf-tender" <?= ($tender_successful == 0) ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="radio_tender_successful_no_<?= $edit_id ?>"><?= $this->lang->line('no')?></label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline ">
                                        <input type="radio" id="radio_tender_successful_inprocess_<?= $edit_id ?>" name="radio_tender_successful_<?= $edit_id ?>" value="2" class="custom-control-input sf-tender" <?= ($tender_successful == 2) ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="radio_tender_successful_inprocess_<?= $edit_id ?>"><?= $this->lang->line('in_process');?></label>
                                    </div>
                                </div>
                                <span id="err_tender_successful" class="text-danger"></span>
                            </div>
                        </div>
                        <div class="col-12 tender_successful_div" style="display:<?= $tender_reason_div; ?>">
                            <div class="form-group">
                                <label for="" class="font-weight-medium"><?= $this->lang->line('reason');?></label>
                                <textarea class="form-control" id="tender_reason_<?= $edit_id ?>" name="tender_reason_<?= $edit_id ?>" rows="3"><?= $tender_reason; ?></textarea>
                                <span id="err_tender_reason" class="text-danger"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php
    } else { ?>
        <div class="add_new_call_box">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 mb-1">
                            <div class="d-flex justify-content-between align-items-center text-red">
                                <h3 class="font-size-16 text-red tender_process_heading" id="tender_process_heading"> <?= $this->lang->line('tender_process')?> <?= $ordinals[$savedCnt]; ?> </h3>
                                <button type="button" class="viewOnly px-5 btn btn-primary createTask red-tooltip add_new_call"> <?= $this->lang->line('add_new_call')?></button>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <div class="form-group d-flex align-items-center row">
                                <label for="" class="font-weight-medium m-0 col-md-2 pl-0"><?= $this->lang->line('tender_published')?></label>
                                <div class="col-md-8 ">
                                    <input type="hidden" name="add_new_key_val[]" id="" value="0">

                                    <div class="custom-control custom-radio custom-control-inline mr-5">
                                        <input type="radio" id="radio_tender_published_yes_0" value="1" name="radio_tender_published_0" class="custom-control-input parent-tender">
                                        <label class="custom-control-label" for="radio_tender_published_yes_0"><?= $this->lang->line('yes')?></label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline ">
                                        <input type="radio" id="radio_tender_published_no_0" value="0" name="radio_tender_published_0" class="custom-control-input parent-tender">
                                        <label class="custom-control-label" for="radio_tender_published_no_0"><?= $this->lang->line('no')?></label>
                                    </div>
                                </div>
                                <span id="err_radio_tender_published" class="text-danger"></span>
                            </div>
                        </div>
                        <div class="col-md-4 tender_published_div">
                            <div class="form-group">
                                <label for="" class="font-weight-medium"><?= $this->lang->line('tender_published_date');?></label>
                                <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                    <input type="text" class="form-control text-left" name="tender_published_date_0" id="tender_published_date_0" placeholder="Select Date" value="" readonly>
                                    <span class="fa fa-calendar"></span>
                                </div>
                                <span id="err_tender_published" class="text-danger"></span>
                            </div>
                        </div>
                        <div class="col-md-4 tender_published_div">
                            <div class="form-group">
                                <label for="" class="font-weight-medium"><?= $this->lang->line('tender_closing_date');?></label>
                                <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                    <input type="text" class="form-control text-left" name="tender_closing_date_0" id="tender_closing_date_0" placeholder="Select Date" value="" readonly>
                                    <span class="fa fa-calendar"></span>
                                </div>
                                <span id="err_tender_closing_date" class="text-danger"></span>
                            </div>
                        </div>
                        <div class="col-md-4 tender_published_div">
                            <div class="form-group">
                                <label for="taskname" class="docUploadResponse mb-0"><?= $this->lang->line('upload_document')?></label>
                                <div class="d-flex" style="gap:10px;">
                                    <div class=" input-group inputDropifyResponse">
                                        <div
                                            class="image-upload text-left uploadDocDropify">
                                            <label for="project_document"> </label>
                                            <input class="dropify" type="file" id="tender_published_doc_0" name="tender_published_doc_0" value="" data-fieldname="tender_published_doc_arr_0" multiple="multiple" accept=".pdf,.docx,.jpg,.jpeg,.png">
                                        </div>
                                        <span class="ml-1 mt-3 onlyjpg"><?= $this->lang->line('upload_note')?> </span>

                                    </div>
                                    <ul id="tender_published_doc_arr_0" class="new_listing d-flex p-0"></ul>
                                </div>
                                <span id="err_tender_published_doc" class="text-danger"></span>
                            </div>
                        </div>

                    </div>
                    <div class="row tender_published_div">
                        <div class="col-md-3 mb-3 ">
                            <div class="form-group d-flex align-items-center row">
                                <label for="" class="font-weight-medium mb-2 col-md-12 pl-0"><?= $this->lang->line('technical_evaluation')?></label>
                                <div class="col-md-12 pl-0">
                                    <div class="custom-control custom-radio custom-control-inline mr-5">
                                        <input type="radio" id="radio_technical_evaluation_yes_0" name="radio_technical_evaluation_0" value="1" class="custom-control-input">
                                        <label class="custom-control-label" for="radio_technical_evaluation_yes_0"><?= $this->lang->line('yes')?></label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline ">
                                        <input type="radio" id="radio_technical_evaluation_no_0" name="radio_technical_evaluation_0" value="0" class="custom-control-input">
                                        <label class="custom-control-label" for="radio_technical_evaluation_no_0"><?= $this->lang->line('no')?></label>
                                    </div>
                                </div>
                                <span id="err_technical_evaluation" class="text-danger"></span>
                            </div>
                        </div>
                        <div class="col-md-3 technical_evaluation_date_div">
                            <div class="form-group">
                                <label for="" class="font-weight-medium"><?= $this->lang->line('technical_evaluation_date')?></label>
                                <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                    <input type="text" class="form-control text-left" name="technical_evaluation_date_0" id="technical_evaluation_date_0" placeholder="Select Date" value="" readonly>
                                    <span class="fa fa-calendar"></span>
                                </div>
                                <span id="err_technical_evaluation_date" class="text-danger"></span>
                            </div>
                        </div>

                        <div class="col-md-3 mb-3">
                            <div class="form-group d-flex align-items-center row">
                                <label for="" class="font-weight-medium mb-2 col-md-12 pl-0"><?= $this->lang->line('financial_evaluation')?></label>
                                <div class="col-md-12 pl-0">
                                    <div class="custom-control custom-radio custom-control-inline mr-5">
                                        <input type="radio" id="radio_financial_evaluation_yes_0" name="radio_financial_evaluation_0" value="1" class="custom-control-input">
                                        <label class="custom-control-label" for="radio_financial_evaluation_yes_0"><?= $this->lang->line('yes')?></label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline ">
                                        <input type="radio" id="radio_financial_evaluation_no_0" name="radio_financial_evaluation_0" value="0" class="custom-control-input">
                                        <label class="custom-control-label" for="radio_financial_evaluation_no_0"><?= $this->lang->line('no')?></label>
                                    </div>
                                </div>
                                <span id="err_financial_evaluation" class="text-danger"></span>
                            </div>
                        </div>

                        <div class="col-md-3 financial_evaluation_div">
                            <div class="form-group">
                                <label for="" class="font-weight-medium"><?= $this->lang->line('financial_evaluation_date')?></label>
                                <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                    <input type="text" class="form-control text-left" name="financial_evaluation_date_0" id="financial_evaluation_date_0" placeholder="Select Date" value="">
                                    <span class="fa fa-calendar"></span>
                                </div>
                                <span id="err_financial_evaluation_date" class="text-danger"></span>
                            </div>
                        </div>

                        <div class="col-md-3 mb-3">
                            <div class="form-group d-flex align-items-center row">
                                <label for="" class="font-weight-medium mb-2 col-md-12 pl-0"><?= $this->lang->line('financial_sanction')?></label>
                                <div class="col-md-12 pl-0">
                                    <div class="custom-control custom-radio custom-control-inline mr-5">
                                        <input type="radio" id="radio_financial_sanction_yes_0" name="radio_financial_sanction_0" value="1" class="custom-control-input">
                                        <label class="custom-control-label" for="radio_financial_sanction_yes_0"><?= $this->lang->line('yes')?></label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline ">
                                        <input type="radio" id="radio_financial_sanction_no_0" name="radio_financial_sanction_0" value="0" class="custom-control-input">
                                        <label class="custom-control-label" for="radio_financial_sanction_no_0"><?= $this->lang->line('no')?></label>
                                    </div>
                                    <span id="err_financial_sanction" class="text-danger"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 financial_sanction_div">
                            <div class="form-group">
                                <label for="" class="font-weight-medium"><?= $this->lang->line('financial_evaluation_date')?></label>
                                <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                    <input type="text" class="form-control text-left" name="financial_sanction_date_0" id="financial_sanction_date_0" placeholder="Select Date" value="">
                                    <span class="fa fa-calendar"></span>
                                </div>
                                <span id="err_financial_sanction_date" class="text-danger"></span>
                            </div>
                        </div>
                        <div class="col-md-4 financial_sanction_div">
                            <div class="form-group">
                                <label for="taskname" class="docUploadResponse mb-0"><?= $this->lang->line('upload_document')?></label>
                                <div class="d-flex" style="gap:10px;">
                                    <div class=" input-group inputDropifyResponse">
                                        <div
                                            class="image-upload text-left uploadDocDropify">
                                            <label for="project_document"> </label>
                                            <input class="dropify" type="file" id="financial_doc_0" name="financial_doc_0" data-fieldname="financial_doc_arr_0" multiple="multiple" accept=".pdf,.docx,.jpg,.jpeg,.png">
                                        </div>
                                        <span class="ml-1 mt-3 onlyjpg"><?= $this->lang->line('upload_note')?></span>

                                    </div>
                                    <ul id="financial_doc_arr_0" class="new_listing d-flex p-0"></ul>
                                </div>
                                <span id="err_financial_doc" class="text-danger"></span>
                            </div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <div class="form-group d-flex align-items-center row">
                                <label for="" class="font-weight-medium mb-0 col-md-2 pl-0"><?= $this->lang->line('tender_successful')?></label>
                                <div class="col-md-8 ">
                                    <div class="custom-control custom-radio custom-control-inline mr-5">
                                        <input type="radio" id="radio_tender_successful_yes_0" name="radio_tender_successful_0" value="1" class="custom-control-input sf-tender">
                                        <label class="custom-control-label" for="radio_tender_successful_yes_0"><?= $this->lang->line('yes')?></label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline mr-5">
                                        <input type="radio" id="radio_tender_successful_no_0" name="radio_tender_successful_0" value="0" class="custom-control-input sf-tender">
                                        <label class="custom-control-label" for="radio_tender_successful_no_0"><?= $this->lang->line('no')?></label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline ">
                                        <input type="radio" id="radio_tender_successful_inprocess_0" name="radio_tender_successful_0" value="2" class="custom-control-input  sf-tender">
                                        <label class="custom-control-label" for="radio_tender_successful_inprocess_0"><?= $this->lang->line('in_process');?></label>
                                    </div>
                                </div>
                                <span id="err_tender_successful" class="text-danger"></span>
                            </div>
                        </div>
                        <div class="col-12 tender_successful_div">
                            <div class="form-group">
                                <label for="" class="font-weight-medium"><?= $this->lang->line('reason');?></label>
                                <textarea class="form-control" id="tender_reason_0" name="tender_reason_0" rows="3"></textarea>
                                <span id="err_tender_reason" class="text-danger"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
</div>