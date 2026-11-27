<div class="modal-header bg-th-cl text-white">
	<h5 class="modal-title"> <?= $this->lang->line('call_status'); ?> - Edit Status</h5>
	<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
		<span aria-hidden="true">&times;</span>
	</button>
</div>

<?php
$tender_published_div = "none";
$technical_published_div = "none";
$tender_published = $tenderData->tender_published;
$tender_successful = $tenderData->tender_successful;

if ($tender_published == 1) {
	$tender_published_div = "block";
}
if ($tender_published == 1 || $tender_published == 0) { //yes editable
	if (in_array($tender_successful, [1, 2, NULL])) {
	}
	$technical_published_div = 'block';
}
//print_r($tenderData);
?>


<div class="modal-body">
	<form id="frm_update_tender_call" method="post" enctype="multipart/form-data">
		<input type="hidden" name="tender_call_id" value="<?= $tenderData->id; ?>">
		<input type="hidden" name="project_id" value="<?= encrypt($tenderData->project_id); ?>">
		<div class="row bg-light p-3 mb-3 border rounded mx-0">
			<div class="col-lg-12">
				<div class="form-group mb-0">
					<label class="form-label font-weight-bold"><?= $this->lang->line('tender_published') ?></label>
					<div class="custom-radio-btn">
						<div class="custom-control custom-radio custom-control-inline">
							<input type="radio" id="edit_tender_pub_yes" value="1" name="tender_published" class="custom-control-input parent-tender-edit" <?= ($tenderData->tender_published == 1) ? 'checked' : ''; ?>>
							<label class="custom-control-label" for="edit_tender_pub_yes"><?= $this->lang->line('yes'); ?></label>
						</div>
						<div class="custom-control custom-radio custom-control-inline">
							<input type="radio" id="edit_tender_pub_no" value="0" name="tender_published" class="custom-control-input parent-tender-edit" <?= ($tenderData->tender_published == 0) ? 'checked' : ''; ?>>
							<label class="custom-control-label" for="edit_tender_pub_no"><?= $this->lang->line('no'); ?></label>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="modal_tender_published_div" style="display:<?= $tender_published_div; ?>">
			<div class="row">
				<div class="col-lg-3 col-sm-6 col-12">
					<div class="form-group">
						<label class="form-label">Tender ID</label>
						<input type="text" name="tender_code" class="form-control" value="<?= $tenderData->tender_code; ?>">
					</div>
				</div>
				<!-- ./col -->
				<div class="col-lg-3 col-sm-6 col-12">
					<div class="form-group">
						<label class="form-label"><?= $this->lang->line('tender_published_date'); ?></label>
						<input type="date" name="tender_published_date" class="form-control" value="<?= !empty($tenderData->tender_published_date) ? date('Y-m-d', strtotime($tenderData->tender_published_date)) : ''; ?>">
					</div>
				</div>
				<!-- ./col -->
				<div class="col-lg-3 col-sm-6 col-12">
					<div class="form-group">
						<label class="form-label"><?= $this->lang->line('tender_closing_date'); ?></label>
						<input type="date" name="tender_closing_date" class="form-control" value="<?= !empty($tenderData->tender_closing_date) ? date('Y-m-d', strtotime($tenderData->tender_closing_date)) : ''; ?>">
					</div>
				</div>
				<!-- ./col -->
				<div class="col-lg-3 col-sm-6 col-12">
					<div class="form-group">
						<label class="form-label"><?= $this->lang->line('upload_document') ?></label>
						<div class="d-flex align-items-center file-upload-view" style="gap:5px;">
							<div class="flex-grow-1">
								<input class="dropify form-control" type="file" id="tender_published_doc" name="tender_published_doc"
									data-height="35" data-show-remove="false"
									accept=".pdf,.docx,.jpg,.jpeg,.png">
							</div> 
							<ul id="tender_published_doc_arr" class="new_listing d-flex p-0 m-0 d-none" style="list-style:none;">
								<?php if (!empty($pro_doc_list)) : ?>
									<?php foreach ($pro_doc_list as $doc) :
										if ($doc->tender_id && $doc->doc_field_name == 'tender_published_doc_arr') {
											$fieldName = $doc->doc_field_name . '_' . $doc->tender_id;
											$docPath = base_url($doc->doc_field_value);
									?>
											<li class="p-0 position-relative">
												<input type="hidden" name="<?= $fieldName ?>[]" value="<?= $doc->doc_field_value ?>">
												<a href="<?= $docPath ?>" target="_blank" class="btn btn-sm btn-outline-primary p-1" title="View Document">
													<i class="fa fa-file-text" aria-hidden="true"></i>
												</a>
												<!-- <i class="fa fa-times-circle text-danger removeRelevantDoc"
													data-uniquedocid="<?= $doc->doc_id ?>"
													data-fieldname="<?= $fieldName ?>"
													style="position:absolute; top:-8px; right:-8px; cursor:pointer; background:#white; border-radius:50%;"></i> -->
											</li>
									<?php }
									endforeach; ?>
								<?php endif; ?>
							</ul>
						</div>
						<small class="text-muted d-block mt-1" style="font-size: 10px; line-height: 1;"><?= $this->lang->line('upload_note') ?></small>
					</div>
				</div>
				<!-- ./col -->
				
			</div>
			<div class="row border rounded p-3 mb-3 mx-0 ">
				<div class="col-lg-12">


					<div class="row border-bottom pb-3 mb-3 mx-0">
						<div class="col-md-6">
							<label class="form-label font-weight-bold"><?= $this->lang->line('technical_evaluation') ?></label>
							<div class="custom-radio-btn">
								<div class="custom-control custom-radio custom-control-inline">
									<input type="radio" id="edit_tech_eval_yes" name="technical_evaluation" value="1" class="custom-control-input tech-eval-radio" <?= ($tenderData->technical_evaluation == 1) ? 'checked' : ''; ?>>
									<label class="custom-control-label" for="edit_tech_eval_yes">Completed</label>
								</div>
								<div class="custom-control custom-radio custom-control-inline">
									<input type="radio" id="edit_tech_eval_no" name="technical_evaluation" value="0" class="custom-control-input tech-eval-radio" <?= ($tenderData->technical_evaluation == 0) ? 'checked' : ''; ?>>
									<label class="custom-control-label" for="edit_tech_eval_no">Pending</label>
								</div>
							</div>
						</div>
						<div class="col-md-6" id="tech_eval_date_container" style="display: <?= ($tenderData->technical_evaluation == 1) ? 'block' : 'none'; ?>;">
							<label class="form-label form-label">Technical Eval Date</label>
							<div class="input-group">
								<input type="date" class="form-control" name="technical_evaluation_date" value="<?= !empty($tenderData->technical_evaluation_date) ? date('Y-m-d', strtotime($tenderData->technical_evaluation_date)) : ''; ?>">
								
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="row border-bottom pb-3 mb-3 mx-0">
						<div class="col-md-6">
							<label class="form-label font-weight-bold"><?= $this->lang->line('financial_evaluation') ?></label>
							<div class="custom-radio-btn">
								<div class="custom-control custom-radio custom-control-inline">
									<input type="radio" id="edit_fin_eval_yes" name="financial_evaluation" value="1" class="custom-control-input fin-eval-radio" <?= ($tenderData->financial_evaluation == 1) ? 'checked' : ''; ?>>
									<label class="custom-control-label" for="edit_fin_eval_yes">Completed</label>
								</div>
								<div class="custom-control custom-radio custom-control-inline">
									<input type="radio" id="edit_fin_eval_no" name="financial_evaluation" value="0" class="custom-control-input fin-eval-radio" <?= ($tenderData->financial_evaluation == 0) ? 'checked' : ''; ?>>
									<label class="custom-control-label" for="edit_fin_eval_no">Pending</label>
								</div>
							</div>
						</div>
						<div class="col-md-6" id="fin_eval_date_container" style="display: <?= ($tenderData->financial_evaluation == 1) ? 'block' : 'none'; ?>;">
							<label class="form-label form-label">Financial Eval Date</label>
							<div class="input-group">
								<input type="date" class="form-control" name="financial_evaluation_date" value="<?= !empty($tenderData->financial_evaluation_date) ? date('Y-m-d', strtotime($tenderData->financial_evaluation_date)) : ''; ?>" >
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="row border-bottom pb-3 mb-3 mx-0 shadow-sm p-2 bg-cs-light">
						<div class="col-md-12 mb-2">
							<label class="form-label font-weight-bold"><?= $this->lang->line('financial_sanction') ?></label>
							<div class="custom-radio-btn">
								<div class="custom-control custom-radio custom-control-inline">
									<input type="radio" id="edit_fin_sanction_yes" name="financial_sanction" value="1" class="custom-control-input fin-sanction-radio" <?= ($tenderData->financial_sanction == 1) ? 'checked' : ''; ?>>
									<label class="custom-control-label" for="edit_fin_sanction_yes">Completed</label>
								</div>
								<div class="custom-control custom-radio custom-control-inline">
									<input type="radio" id="edit_fin_sanction_no" name="financial_sanction" value="0" class="custom-control-input fin-sanction-radio" <?= ($tenderData->financial_sanction == 0) ? 'checked' : ''; ?>>
									<label class="custom-control-label" for="edit_fin_sanction_no">Pending</label>
								</div>
							</div>
						</div>

						<div class="col-md-12 fin_sanction_details_div" style="display: <?= ($tenderData->financial_sanction == 1) ? 'block' : 'none'; ?>;">
							<div class="row">
								<div class="col-md-6 mb-2">
									<label class="small font-weight-bold">Sanction Date</label>
									<input type="date" class="form-control" name="financial_sanction_date" value="<?= !empty($tenderData->financial_sanction_date) ? date('Y-m-d', strtotime($tenderData->financial_sanction_date)) : ''; ?>">
								</div>
								<div class="col-md-6 mb-2">
									<label class="small font-weight-bold">Sanction Amount</label>
									<input type="text" onkeypress="onlynumeric(event)" class="form-control" name="tender_financial_sanction_amount" value="<?= $tenderData->tender_financial_sanction_amount; ?>">
								</div>
								<div class="col-md-12 mt-2">
									<label class="small font-weight-bold">Upload Document</label>
									<input class="dropify form-control" type="file" name="financial_doc" data-height="70">
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="row mx-0">
						<div class="col-md-12">
							<label class="form-label font-weight-bold"><?= $this->lang->line('tender_successful') ?></label>
							<div class="custom-radio-btn mb-2">
								<div class="custom-control custom-radio custom-control-inline">
									<input type="radio" id="edit_tender_success_yes" name="tender_successful" value="1" class="custom-control-input sf-tender-edit" <?= ($tenderData->tender_successful == 1) ? 'checked' : ''; ?>>
									<label class="custom-control-label" for="edit_tender_success_yes">Yes</label>
								</div>
								<div class="custom-control custom-radio custom-control-inline">
									<input type="radio" id="edit_tender_success_no" name="tender_successful" value="0" class="custom-control-input sf-tender-edit" <?= ($tenderData->tender_successful == 0) ? 'checked' : ''; ?>>
									<label class="custom-control-label" for="edit_tender_success_no">No</label>
								</div>
								<div class="custom-control custom-radio custom-control-inline">
									<input type="radio" id="edit_tender_success_process" name="tender_successful" value="2" class="custom-control-input sf-tender-edit" <?= ($tenderData->tender_successful == 2) ? 'checked' : ''; ?>>
									<label class="custom-control-label" for="edit_tender_success_process">In Process</label>
								</div>
							</div>
							<div id="edit_tender_reason_div" style="display: <?= ($tenderData->tender_successful == 0) ? 'block' : 'none'; ?>;">
								<textarea class="form-control" name="tender_reason" rows="2" placeholder="Reason for failure..."><?= $tenderData->tender_reason; ?></textarea>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="btn-toolbar justify-content-end">
			<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
			<button type="button" class="btn btn-primary" id="btn_save_tender">Update Tender Call</button>
		</div>
	</form>
</div>