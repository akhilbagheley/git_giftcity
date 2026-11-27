<div class="card-body">
    <div class="row">
        <div class="col-lg-3 col-md-4 col-sm-6 col-12">
            <div class="form-group">
                <label for="" class="form-label"><?= $this->lang->line('vendor_onboard') ?></label>
                <div class="custom-radio-btn">
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="vender_onboard1" name="vender_onboard" value="1" class="custom-control-input" <?php if (isset($project) && $project->vender_onboard == 1 && $project->vender_onboard != '') echo "checked";  ?>>
                        <label class="custom-control-label" for="vender_onboard1"><?= $this->lang->line('yes') ?> </label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="vender_onboard2" name="vender_onboard" value="0" class="custom-control-input" <?php if (isset($project) && $project->vender_onboard == 0 && $project->vender_onboard != '') echo "checked";  ?>>
                        <label class="custom-control-label" for="vender_onboard2"><?= $this->lang->line('no') ?></label>
                    </div>
                </div>
                <span id="err_vender_onboard" class="text-danger"></span>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-md-4 col-sm-6 col-12">
            <div class="form-group">
                <?php
                $actualProgress = ''; // Default blank
                if (!empty($project->project_id)) {
                    $conArray = array('department_id' => array($project->project_department_id));
                     $getProgressDetails = projectPhysicalProgressNew($project->project_id, $conArray);

                    if (!empty($getProgressDetails) && isset($getProgressDetails[0]['actualProgress'])) {
                        $actualProgress = $getProgressDetails[0]['actualProgress'];
                    }
                }

                ?>
                <label for="" class="form-label"><?= $this->lang->line('physical_progress') ?></label>
                <input type="number" disabled value="<?php echo $actualProgress; ?>" class="form-control" min="0" max="100" step="0.01" placeholder="0.00 – 100.00 %">

                <input type="hidden" name="physical_progress" id="physical_progress" value="<?php echo $actualProgress; ?>" class="form-control"
                    min="0" max="100" step="0.01" placeholder="0.00 – 100.00 %">
                <small>Note: Calculated from Task & Activity physical progress (As per project plan)</small>
                <span id="err_physical_progress" class="text-danger"></span>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-md-4 col-sm-6 col-12">
            <div class="form-group">
                <label for="" class="form-label"><?= $this->lang->line('financial_progress') ?></label>
                <input type="number" disabled name="financial_progress" id="financial_progress" value="<?php if (isset($project) && $project->financial_progress) echo $project->financial_progress; ?>" class="form-control"
                    min="0" max="100" step="0.01" placeholder="0.00 – 100.00 %">
                <!-- <small>Note:The financial progress provided should be accurate to 2 decimal places.</small> -->
                 <small>Note: Please update Financial Progress in Amount from Finance Progress Module</small>
                <span id="err_financial_progress" class="text-danger"></span>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-md-4 col-sm-6 col-12">
            <div class="form-group">
                <label for="" class="form-label"><?= $this->lang->line('fund_disbursed') ?></label>
                <div class="widget-input-field-wrapper inr-text input-field-property">
                    <span class="input-field-icon">
                        <i class="mdi mdi-currency-inr"></i>
                    </span>
                    <input type="number" disabled name="fund_disbursed_text" id="fund_disbursed_text" value="<?php if (isset($project) && $project->fund_disbursed) echo $project->fund_disbursed; ?>" class="form-control"
                        placeholder="Enter Fund Disbursed Amount">
                    <span class="amount-count">
                       <?= (!empty($project->tender_financial_sanction_amount) && !empty($project->fund_disbursed)) ? convertToReadableFormatDataNumericSmall((float)$project->fund_disbursed)  : '' ?>
                    </span>
                </div>
               
                <small id="fund_disbursed_in_word"></small>
                <span id="err_fund_disbursed" class="text-danger"></span>
            </div>
        </div>
        <!-- ./col -->
    </div>

    <!--./row -->
    <div class="show-on-radio bg-cs-light vender_onboard_div">
        <div class="row">
            <div class="col-lg-12 col-sm-12 col-12">
                <div class="form-group">
                    <label for="" class="form-label"><?= $this->lang->line('vendor_name') ?></label>
                    <input type="text" name="vendor_name" id="vendor_name" value="<?php if (isset($project) && $project->vendor_name) echo $project->vendor_name; ?>" class="form-control">
                    <span id="err_vendor_name" class="text-danger"></span>
                </div>
            </div>
            <!-- ./col -->
        </div>
        <!--./row -->
    </div>

    <?php
    $vendorYesRemark = (isset($projectInputRemark)  && !empty($projectInputRemark->vender_onboard_yes_remark))
        ? htmlspecialchars($projectInputRemark->vender_onboard_yes_remark ?? '')
        : '';

    $vendorNoRemark = (isset($projectInputRemark) && !empty($projectInputRemark->vender_onboard_no_remark))
        ? htmlspecialchars($projectInputRemark->vender_onboard_no_remark ?? '')
        : '';
    ?>

    <!-- Yes Remark -->
    <div id="vendor_yes_remark_box" class="mt-2" style="display:none;">
        <label class="form-label">Yes Remark</label>
        <textarea name="vender_onboard_yes_remark" class="form-control" rows="2" placeholder="Remark"><?= $vendorYesRemark ?></textarea>
        <span class="text-danger" id="err_vendor_yes_remark"></span>
    </div>

    <!-- No Remark -->
    <div id="vendor_no_remark_box" class="mt-2" style="display:none;">
        <label class="form-label">No Remark</label>
        <textarea name="vender_onboard_no_remark" class="form-control" rows="2" placeholder="Remark"><?= $vendorNoRemark ?></textarea>
        <span class="text-danger" id="err_vendor_no_remark"></span>
    </div>

    <div class="card custom-card simhasth-c vender_onboard_div mb-3">
        <div class="card-header p-2">
            <h2 class="card-title"><?= $this->lang->line('loi_details') ?></h2>
        </div>
        <div class="card-body p-2 pb-0">
            <div class="row">
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="form-group">
                        <label for="" class="form-label"><?= $this->lang->line('loi_issued') ?></label>
                        <div class="custom-radio-btn">
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="loi_issued1" name="loi_issued" value="1" class="custom-control-input" <?php if (isset($project) && $project->loi_issued == 1) echo "checked";  ?>>
                                <label class="custom-control-label" for="loi_issued1"><?= $this->lang->line('yes') ?> </label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="loi_issued2" name="loi_issued" value="0" class="custom-control-input" <?php if (isset($project) && $project->loi_issued == 0) echo "checked";  ?>>
                                <label class="custom-control-label" for="loi_issued2"><?= $this->lang->line('no') ?></label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="loi_issued3" name="loi_issued" value="3" class="custom-control-input" <?php if (isset($project) && $project->loi_issued == 3) echo "checked";  ?>>
                                <label class="custom-control-label" for="loi_issued3"><?= $this->lang->line('not_required') ?></label>
                            </div>
                        </div>
                        <span id="err_loi_issued" class="text-danger"></span>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-4 col-sm-6 col-12 loi_issued_div">
                    <div class="form-group">
                        <label for="" class="form-label"><?= $this->lang->line('loi_date'); ?> </label>
                        <div class="input-daterange input-group position-relative" data-provide="datepicker">
                            <input type="text" name="loi_date" id="loi_date" class="form-control text-left" placeholder="<?= $this->lang->line('loi_date'); ?>" value="<?php if (!empty($project) && ($project->loi_date != NULL)) echo date('d-m-Y', strtotime($project->loi_date)); ?>">
                            <span class="fa fa-calendar"></span>
                        </div>
                        <span id="err_loi_date" class="text-danger"></span>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 loi_issued_div">
                    <div class="form-group">
                        <label for="taskname" class="docUploadResponse form-label"><?= $this->lang->line('upload_document') ?></label>
                        <div class="d-flex" style="gap:10px;">
                            <div class=" input-group inputDropifyResponse">
                                <div
                                    class="image-upload text-left uploadDocDropify">
                                    <label for="project_document"> </label>
                                    <input class="dropify" type="file" id="vendor_doc" name="vendor_doc" data-fieldname="vendor_doc_arr" multiple="multiple" accept=".pdf,.docx,.jpg,.jpeg,.png">
                                </div>
                                <span class="ml-1 mt-3 onlyjpg"><?= $this->lang->line('upload_note') ?> </span>

                            </div>
                            <ul id="vendor_doc_arr" class="new_listing d-flex p-0">
                                <?php
                                if (!empty($pro_doc_list)) {
                                    foreach ($pro_doc_list as $docVal) {
                                        if ($docVal->doc_field_value != '' && $docVal->doc_field_name == 'vendor_doc_arr') {
                                            $fileInfo = pathinfo($docVal->doc_field_value);
                                            $fileExtension = @$fileInfo['extension'];
                                ?>
                                            <li class=" p-0 bg-transparent border-0">
                                                <input type="hidden" name="vendor_doc_arr[]" value="<?php echo $docVal->doc_field_value; ?>">
                                                <div class="relative boxs_doc rounded-2 ">
                                                    <div class="boxs_doc border border-1 rounded-2 px-2 py-1">
                                                        <a href="<?php echo base_url($docVal->doc_field_value); ?>" target="_blank">
                                                            <?php if ($fileExtension == 'docx' || $fileExtension == 'doc' || $fileExtension == 'dox' || $fileExtension == 'docs' || $fileExtension == 'DOX' || $fileExtension == 'DOCS') {
                                                                echo '<i class="fa fa-file-word-o" aria-hidden="true"></i>';
                                                            } elseif ($fileExtension == 'jpg' || $fileExtension == 'jpeg' || $fileExtension == 'png') {
                                                                echo '<i class="fa fa-image" aria-hidden="true"></i>';
                                                            } else {
                                                                echo '<i class="fa fa-file-pdf-o" aria-hidden="true"></i>';
                                                            } ?>
                                                        </a>
                                                        <i class="fa fa-close close_crosssa" id="removeRelevantDoc" data-uniqueDocId="<?php echo $docVal->doc_id; ?>" data-fieldname="vendor_doc_arr" style="display: block;"></i>
                                                    </div>
                                                </div>
                                            </li>
                                <?php }
                                    }
                                } ?>
                            </ul>
                        </div>
                        <span id="err_vendor_doc" class="text-danger"></span>
                    </div>
                </div>
            </div>

            <?php
            $loiYesRemark = (isset($projectInputRemark)  && !empty($projectInputRemark->loi_issued_yes_remark))
                ? htmlspecialchars($projectInputRemark->loi_issued_yes_remark ?? '')
                : '';

            $loiNoRemark = (isset($projectInputRemark) && !empty($projectInputRemark->loi_issued_no_remark))
                ? htmlspecialchars($projectInputRemark->loi_issued_no_remark ?? '')
                : '';
            ?>

            <!-- Yes Remark -->
            <div id="loi_yes_remark_box" class="mt-2" style="display:none;">
                <label class="form-label">Yes Remark</label>
                <textarea name="loi_issued_yes_remark" class="form-control" rows="2" placeholder="Remark"><?= $loiYesRemark ?></textarea>
                <span class="text-danger" id="err_loi_yes_remark"></span>
            </div>

            <!-- No Remark -->
            <div id="loi_no_remark_box" class="mt-2" style="display:none;">
                <label class="form-label">No Remark</label>
                <textarea name="loi_issued_no_remark" class="form-control" rows="2" placeholder="Remark"><?= $loiNoRemark ?></textarea>
                <span class="text-danger" id="err_loi_no_remark"></span>
            </div>

            <!-- ./row -->
        </div>
    </div>

    <div class="card custom-card simhasth-c vender_onboard_div mb-3">
        <div class="card-header p-2 d-flex justify-content-between">
            <div class="d-flex align-items-center">
            <h2 class="card-title mr-2"><?= $this->lang->line('agreement_details') ?></h2>
            <span class="view-amount-log" 
                data-project-id="<?php echo $project->project_id ?? ''; ?>" 
                data-amount-type="agreement_amount" 
                data-title="<?= $this->lang->line('agreement_amount'); ?> History">
                <i class="fa fa-info-circle"></i>
            </span>
            </div>
          

            <div class="btn-toolbar">
                <button type="button"
                        class="btn btn-sm btn-primary btn_add_revision"
                        data-revision-type="agreement"
                        data-project-id="<?php if (isset($project) && !empty($project->project_id)) echo $project->project_id ?? ''; ?>">
                    <i class="fa fa-plus"></i> Add Revised Agreement
                </button>
            </div>
            
        </div>
        <div class="card-body p-2 pb-0">
            <?php 
                $is_revised_agreement = false;
                if (!empty($projectAmountRevisionList) && is_array($projectAmountRevisionList)) {
                    foreach ($projectAmountRevisionList as $revision) {
                        if (isset($revision->revision_type) && $revision->revision_type == 'agreement') {
                            $is_revised_agreement = true;
                            break;
                        }
                    }
                }
                ?>
            <?php if ($is_revised_agreement): ?>
                    <div class="row">
                            <div class="text-warning mb-1" style="font-size: 12px; font-weight: bold;">
                                <i class="fa fa-info-circle"></i> This is a revised agreement amount.
                            </div>
                    </div>
            <?php endif; ?>
            <div class="row">
                
                <div class="col-lg-6 col-sm-6 col-12 vender_onboard_div">
                    <div class="form-group">
                        <label for="" class="form-label"><?= $this->lang->line('agreement_signed') ?></label>
                        <div class="custom-radio-btn">
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="agreement_signed1" name="agreement_signed" value="1" class="custom-control-input" <?php if (isset($project) && $project->agreement_signed == 1) echo "checked";  ?>>
                                <label class="custom-control-label" for="agreement_signed1"><?= $this->lang->line('yes') ?></label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="agreement_signed2" name="agreement_signed" value="0" class="custom-control-input" <?php if (isset($project) && $project->agreement_signed == 0) echo "checked";  ?>>
                                <label class="custom-control-label" for="agreement_signed2"><?= $this->lang->line('no') ?></label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="agreement_signed3" name="agreement_signed" value="3" class="custom-control-input" <?php if (isset($project) && $project->agreement_signed == 3) echo "checked";  ?>>
                                <label class="custom-control-label" for="agreement_signed3"><?= $this->lang->line('not_required') ?></label>
                            </div>
                        </div>
                        <span id="err_agreement_signed" class="text-danger"></span>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-6 col-sm-6 col-12 agreement_signed_div">
                    <div class="form-group">
                        <label for="" class="form-label"><?= $this->lang->line('agreement_date'); ?></label>
                        <div class="input-daterange input-group position-relative" data-provide="datepicker">
                            <input type="text" name="agreement_date" id="agreement_date" class="form-control text-left" placeholder="Select Date" value="<?php if (!empty($project) && ($project->agreement_date != NULL)) echo date('d-m-Y', strtotime($project->agreement_date)); ?>">
                            <span class="fa fa-calendar"></span>
                        </div>
                        <span id="err_agreement_date" class="text-danger"></span>
                    </div>
                </div>
                 

                <?php
                foreach ($saved_finances as $saved) {
                    if ($saved->finance_distribution_type_id == 2) {
                        $agreement_gst_percent = $saved->gst_percent;
                        $agreement_gst_amount = $saved->gst_amount;
                        $agreement_total_amount = $saved->total_amount;
                    }
                }
                ?>

                <div class="col-12 agreement_signed_div mt-3">
                    <div class="row">
                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="form-group">
                                <label for="agreement_amount" class="form-label"><?= $this->lang->line('agreement_amount'); ?> <span class="text-danger">*</span></label>


                                <div class="widget-input-field-wrapper inr-text input-field-property">
                                    <span class="input-field-icon">
                                        <i class="mdi mdi-currency-inr"></i>
                                    </span>
                                    <input type="text" class="form-control cost-sync-project-agreement-cost" onpaste="return false;" oncopy="return false;" ondrop="return false;" onkeypress="onlynumeric(event)" id="agreement_amount" placeholder="<?= $this->lang->line('agreement_amount') ?>" name="agreement_amount" class="form-control"
                                        value="<?php if (isset($project) && !empty($project->agreement_amount)) echo $project->agreement_amount ?? ''; ?>" />
                                    <span class="amount-count">
                                        <?= (!empty($project->agreement_amount)) ? convertToReadableFormatDataNumericSmall($project->agreement_amount) : '' ?>
                                    </span>
                                </div>
                                <span class="amount-text-info">
                                    <?= (!empty($project->agreement_amount)) ? numberToIndianWords($project->agreement_amount) : '' ?>
                                </span>

                            </div>

                        </div>

                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="form-group">
                                <label for="agreement_gst_percent" class="form-label">GST (%)</label>
                                <input type="text" name="agreement_gst_percent" onkeypress="return onlynumeric(event)" id="agreement_gst_percent" class="form-control calc-trigger" value="<?php if (isset($agreement_gst_percent)) echo trim($agreement_gst_percent); ?>" placeholder="e.g. 18" autocomplete="off">
                                <span id="err_agreement_gst_percent" class="text-danger"></span>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="form-group">
                                <label for="agreement_gst_amount" class="form-label">GST Amount</label>

                                <div class="widget-input-field-wrapper inr-text input-field-property">
                                    <span class="input-field-icon">
                                        <i class="mdi mdi-currency-inr"></i>
                                    </span>

                                    <input type="text"
                                        name="agreement_gst_amount"
                                        id="agreement_gst_amount"
                                        class="form-control"
                                        value="<?= isset($agreement_gst_amount) ? trim($agreement_gst_amount) : '' ?>"
                                        readonly
                                        placeholder="0.00">

                                    <span class="amount-count">
                                        <?= (!empty($agreement_gst_amount)) ? convertToReadableFormatDataNumericSmall($agreement_gst_amount) : '' ?>
                                    </span>
                                </div>

                                <span class="amount-text-info">
                                    <?= (!empty($agreement_gst_amount)) ? numberToIndianWords($agreement_gst_amount) : '' ?>
                                </span>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="form-group">
                                <label for="agreement_total_amount" class="form-label">Total (Amt + GST)</label>

                                <div class="widget-input-field-wrapper inr-text input-field-property">
                                    <span class="input-field-icon">
                                        <i class="mdi mdi-currency-inr"></i>
                                    </span>

                                    <input type="text"
                                        name="agreement_total_amount"
                                        id="agreement_total_amount"
                                        class="form-control"
                                        value="<?= isset($agreement_total_amount) ? trim($agreement_total_amount) : '' ?>"
                                        readonly
                                        placeholder="0.00">

                                    <span class="amount-count">
                                        <?= (!empty($agreement_total_amount)) ? convertToReadableFormatDataNumericSmall($agreement_total_amount) : '' ?>
                                    </span>
                                </div>

                                <span class="amount-text-info">
                                    <?= (!empty($agreement_total_amount)) ? numberToIndianWords($agreement_total_amount) : '' ?>
                                </span>
                            </div>
                        </div>
                    </div>

            <!-- REQUIREMENT 2: Agreement Ke Saad Uski Poori Table History -->
            <?php if ($is_revised_agreement){?>
                <div class="row mt-3">
                    <div class="col-12">
                        <label class="form-label text-primary"> <strong> Revision History / संशोधित विवरण </strong> </label>
                        <div class="table-responsive revision-history-scroll">
                            <table class="table table-bordered table-sm mb-0 bg-white" style="font-size: 13px;">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Rev No.</th>
                                        <th>Revision Type</th>
                                        <th>Revised Date</th>
                                        <th>Base Amount</th>
                                        <th>GST Amount</th>
                                        <th>Total Amount</th>
                                        <th>Remark</th>
                                        <th>Document</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($project_revisions as $rev) { 
                                        if (isset($rev->revision_type) && strtolower($rev->revision_type) == 'agreement'): 
                                    ?>
                                        <tr>
                                            <td>v<?= htmlspecialchars($rev->revision_number ?? ''); ?></td>
                                            <td><?= ucfirst(htmlspecialchars($rev->revision_type ?? '')); ?></td>
                                            <td>
                                                <?= !empty($rev->sanction_date) ? date('d-m-Y', strtotime($rev->sanction_date)) : '-'; ?>
                                            </td>
                                            <td>
                                                <?php if (!empty($rev->amount) && is_numeric($rev->amount)) { ?>
                                                    ₹<?= number_format((float)$rev->amount, 2); ?> Cr.
                                                <?php } else { echo '-'; } ?>
                                            </td>
                                            <td>
                                                <?php if (!empty($rev->gst_amount) && is_numeric($rev->gst_amount)) { ?>
                                                    ₹<?= number_format((float)$rev->gst_amount, 2); ?>
                                                <?php } else { echo '-'; } ?>
                                            </td>
                                            <td>
                                                <strong>
                                                    <?php if (!empty($rev->total_amount) && is_numeric($rev->total_amount)) { ?>
                                                        ₹<?= number_format((float)$rev->total_amount, 2); ?>
                                                    <?php } else { echo '-'; } ?>
                                                </strong>
                                            </td>
                                            <td><?= htmlspecialchars($rev->remarks ?? ''); ?></td>
                                            <td class="text-center">
                                                <?php if (!empty($rev->document_path)) { ?>
                                                    <a href="<?= base_url($rev->document_path); ?>" target="_blank" title="View Document" class="text-primary">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                <?php } else { echo '-'; } ?>
                                            </td>
                                        </tr>
                                    <?php 
                                        endif; 
                                    } 
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php }; ?>



                </div>
                <div class="col-lg-4 col-sm-6 col-12 agreement_signed_div">
                    <div class="form-group">
                        <label for="taskname" class="docUploadResponse form-label"><?= $this->lang->line('upload_document') ?></label>
                        <div class="d-flex" style="gap:10px;">
                            <div class=" input-group inputDropifyResponse">
                                <div
                                    class="image-upload text-left uploadDocDropify">
                                    <label for="project_document"> </label>
                                    <input class="dropify" type="file" id="agreement_doc" name="agreement_doc" data-fieldname="agreement_doc_arr" multiple="multiple" accept=".pdf,.docx,.jpg,.jpeg,.png">
                                </div>
                                <span class="ml-1 mt-3 onlyjpg"><?= $this->lang->line('upload_note') ?></span>
                            </div>
                            <ul id="agreement_doc_arr" class="new_listing d-flex p-0">
                                <?php
                                if (!empty($pro_doc_list)) {
                                    foreach ($pro_doc_list as $docVal) {
                                        if ($docVal->doc_field_value != '' && $docVal->doc_field_name == 'agreement_doc_arr') {
                                            $fileInfo = pathinfo($docVal->doc_field_value);
                                            $fileExtension = @$fileInfo['extension'];
                                ?>
                                            <li class=" p-0 bg-transparent border-0">
                                                <input type="hidden" name="agreement_doc_arr[]" value="<?php echo $docVal->doc_field_value; ?>">
                                                <div class="relative boxs_doc rounded-2 ">
                                                    <div class="boxs_doc border border-1 rounded-2 px-2 py-1">
                                                        <a href="<?php echo base_url($docVal->doc_field_value); ?>" target="_blank">
                                                            <?php if ($fileExtension == 'docx' || $fileExtension == 'doc' || $fileExtension == 'dox' || $fileExtension == 'docs' || $fileExtension == 'DOX' || $fileExtension == 'DOCS') {
                                                                echo '<i class="fa fa-file-word-o" aria-hidden="true"></i>';
                                                            } elseif ($fileExtension == 'jpg' || $fileExtension == 'jpeg' || $fileExtension == 'png') {
                                                                echo '<i class="fa fa-image" aria-hidden="true"></i>';
                                                            } else {
                                                                echo '<i class="fa fa-file-pdf-o" aria-hidden="true"></i>';
                                                            } ?>
                                                        </a>
                                                        <i class="fa fa-close close_crosssa" id="removeRelevantDoc" data-uniqueDocId="<?php echo $docVal->doc_id; ?>" data-fieldname="agreement_doc_arr" style="display: block;"></i>
                                                    </div>
                                                </div>
                                            </li>
                                <?php }
                                    }
                                } ?>
                            </ul>
                        </div>
                        <span id="err_agreement_doc" class="text-danger"></span>
                    </div>
                </div>
            </div>

            <?php
            $agreementYesRemark = (isset($projectInputRemark)  && !empty($projectInputRemark->agreement_signed_yes_remark))
                ? htmlspecialchars($projectInputRemark->agreement_signed_yes_remark ?? '')
                : '';

            $agreementNoRemark = (isset($projectInputRemark)  && !empty($projectInputRemark->agreement_signed_no_remark))
                ? htmlspecialchars($projectInputRemark->agreement_signed_no_remark ?? '')
                : '';
            ?>

            <!-- Yes Remark -->
            <div id="agreement_yes_remark_box" class="mt-2" style="display:none;">
                <label class="form-label">Yes Remark</label>
                <textarea name="agreement_signed_yes_remark" class="form-control" rows="2" placeholder="Remark"><?= $agreementYesRemark ?></textarea>
                <span class="text-danger" id="err_agreement_yes_remark"></span>
            </div>

            <!-- No Remark -->
            <div id="agreement_no_remark_box" class="mt-2" style="display:none;">
                <label class="form-label">No Remark</label>
                <textarea name="agreement_signed_no_remark" class="form-control" rows="2" placeholder="Remark"><?= $agreementNoRemark ?></textarea>
                <span class="text-danger" id="err_agreement_no_remark"></span>
            </div>

            <!-- ./row -->
        </div>
    </div>

    <div class="card custom-card simhasth-c vender_onboard_div mb-3">
        <div class="card-header p-2">
            <h2 class="card-title"><?= $this->lang->line('work_order_details') ?></h2>
        </div>
        <div class="card-body p-2 pb-0">
            <div class="row">
                <div class="col-lg-4 col-sm-6 col-12 vender_onboard_div">
                    <div class="form-group">
                        <label for="" class="form-label"><?= $this->lang->line('work_order_issued') ?></label>
                        <div class="custom-radio-btn">
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="work_order_issued1" name="work_order_issued" value="1" class="custom-control-input" <?php if (isset($project) && $project->work_order_issued == 1) echo "checked";  ?>>
                                <label class="custom-control-label" for="work_order_issued1"><?= $this->lang->line('yes') ?></label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="work_order_issued2" name="work_order_issued" value="0" class="custom-control-input" <?php if (isset($project) && $project->work_order_issued == 0) echo "checked";  ?>>
                                <label class="custom-control-label" for="work_order_issued2"><?= $this->lang->line('no') ?></label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="work_order_issued3" name="work_order_issued" value="0" class="custom-control-input" <?php if (isset($project) && $project->work_order_issued == 3) echo "checked";  ?>>
                                <label class="custom-control-label" for="work_order_issued3"><?= $this->lang->line('not_required') ?></label>
                            </div>
                        </div>
                        <span id="err_work_order_issued" class="text-danger"></span>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-4 col-sm-6 col-12  work_order_issued_div">
                    <div class="form-group">
                        <label for="" class="form-label"><?= $this->lang->line('work_order_issue_date'); ?></label>
                        <div class="input-daterange input-group position-relative" data-provide="datepicker">
                            <input type="text" name="work_order_issued_date" id="work_order_issued_date"
                                class="form-control text-left" placeholder="<?= $this->lang->line('work_order_issue_date'); ?>"
                                value="<?php if (!empty($project) && ($project->work_order_issued_date != NULL)) echo date('d-m-Y', strtotime($project->work_order_issued_date)); ?>">
                            <span class="fa fa-calendar"></span>
                        </div>
                        <span id="err_work_order_issued_date" class="text-danger"></span>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 work_order_issued_div">
                    <div class="form-group">
                        <label for="taskname" class="docUploadResponse form-label"><?= $this->lang->line('upload_document') ?></label>
                        <div class="d-flex" style="gap:10px;">
                            <div class=" input-group inputDropifyResponse">
                                <div
                                    class="image-upload text-left uploadDocDropify">
                                    <label for="project_document"> </label>
                                    <input class="dropify" type="file" id="work_order_doc" name="work_order_doc" data-fieldname="work_order_doc_arr" multiple="multiple" accept=".pdf,.docx,.jpg,.jpeg,.png">
                                </div>
                                <span class="ml-1 mt-3 onlyjpg"> <?= $this->lang->line('upload_note') ?> </span>

                            </div>
                            <ul id="work_order_doc_arr" class="new_listing d-flex p-0">
                                <?php
                                if (!empty($pro_doc_list)) {
                                    foreach ($pro_doc_list as $docVal) {
                                        if ($docVal->doc_field_value != '' && $docVal->doc_field_name == 'work_order_doc_arr') {
                                            $fileInfo = pathinfo($docVal->doc_field_value);
                                            $fileExtension = @$fileInfo['extension'];
                                ?>
                                            <li class=" p-0 bg-transparent border-0">
                                                <input type="hidden" name="work_order_doc_arr[]" value="<?php echo $docVal->doc_field_value; ?>">
                                                <div class="relative boxs_doc rounded-2 ">
                                                    <div class="boxs_doc border border-1 rounded-2 px-2 py-1">
                                                        <a href="<?php echo base_url($docVal->doc_field_value); ?>" target="_blank">
                                                            <?php if ($fileExtension == 'docx' || $fileExtension == 'doc' || $fileExtension == 'dox' || $fileExtension == 'docs' || $fileExtension == 'DOX' || $fileExtension == 'DOCS') {
                                                                echo '<i class="fa fa-file-word-o" aria-hidden="true"></i>';
                                                            } elseif ($fileExtension == 'jpg' || $fileExtension == 'jpeg' || $fileExtension == 'png') {
                                                                echo '<i class="fa fa-image" aria-hidden="true"></i>';
                                                            } else {
                                                                echo '<i class="fa fa-file-pdf-o" aria-hidden="true"></i>';
                                                            } ?>
                                                        </a>
                                                        <i class="fa fa-close close_crosssa" id="removeRelevantDoc" data-uniqueDocId="<?php echo $docVal->doc_id; ?>" data-fieldname="work_order_doc_arr" style="display: block;"></i>
                                                    </div>
                                                </div>
                                            </li>
                                <?php }
                                    }
                                } ?>
                            </ul>
                        </div>
                        <span id="err_work_order_doc" class="text-danger"></span>
                    </div>
                </div>

            </div>
            <?php
            $workOrderYesRemark = (isset($projectInputRemark)  && !empty($projectInputRemark->work_order_issued_yes_remark))
                ? htmlspecialchars($projectInputRemark->work_order_issued_yes_remark ?? '')
                : '';

            $workOrderNoRemark = (isset($projectInputRemark)  && !empty($projectInputRemark->work_order_issued_no_remark))
                ? htmlspecialchars($projectInputRemark->work_order_issued_no_remark ?? '')
                : '';
            ?>

            <!-- Yes Remark -->
            <div id="work_order_yes_remark_box" class="mt-2" style="display:none;">
                <label class="form-label">Yes Remark</label>
                <textarea name="work_order_issued_yes_remark" class="form-control" rows="2" placeholder="Remark"><?= $workOrderYesRemark ?></textarea>
                <span class="text-danger" id="err_work_order_yes_remark"></span>
            </div>

            <!-- No Remark -->
            <div id="work_order_no_remark_box" class="mt-2" style="display:none;">
                <label class="form-label">No Remark</label>
                <textarea name="work_order_issued_no_remark" class="form-control" rows="2" placeholder="Remark"><?= $workOrderNoRemark ?></textarea>
                <span class="text-danger" id="err_work_order_no_remark"></span>
            </div>

            <!-- ./row -->
        </div>
    </div>


    <div class="show-on-radio bg-cs-light vender_onboard_div">
        <div class="row ">
            <div class="col-lg-4 col-sm-6 col-12 ">
                <div class="form-group">
                    <label for="" class="form-label"><?= $this->lang->line('implementation_started') ?></label>
                    <div class="custom-radio-btn">
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="implementation_start1" name="implementation_start" value="1" class="custom-control-input" <?php if (isset($project) && $project->implementation_start == 1 && $project->implementation_start != '') echo "checked";  ?>>
                            <label class="custom-control-label" for="implementation_start1"><?= $this->lang->line('yes') ?></label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="implementation_start2" name="implementation_start" value="0" class="custom-control-input" <?php if (isset($project) && $project->implementation_start == 0 && $project->implementation_start != '') echo "checked";  ?>>
                            <label class="custom-control-label" for="implementation_start2"><?= $this->lang->line('no') ?></label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="implementation_start3" name="implementation_start" value="3" class="custom-control-input" <?php if (isset($project) && $project->implementation_start == 3 && $project->implementation_start != '') echo "checked";  ?>>
                            <label class="custom-control-label" for="implementation_start3"><?= $this->lang->line('not_required') ?></label>
                        </div>
                    </div>
                    <span id="err_implementation_start" class="text-danger"></span>
                </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-4 col-sm-6 col-12 project_date_div">
                <div class="form-group">
                    <label for="" class="form-label"> <?= $this->lang->line('start_date') ?></label>
                    <div class="position-relative">
                        <input type="text" class="form-control" placeholder="<?= $this->lang->line('start_date'); ?>"
                            name="project_start_date" id="project_start_date"
                            value="<?php if (isset($project) && !empty($project->project_start_date)) echo date('d-m-Y', strtotime($project->project_start_date)); ?>"
                            readonly />
                        <span class="fa fa-calendar"></span>
                    </div>
                    <span id="error_project_start_date" class="text-danger"></span>
                </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-4 col-sm-6 col-12 project_date_div">
                <div class="form-group">
                    <label for="" class="form-label"> <?= $this->lang->line('completion_date') ?></label>
                    <div class="position-relative">
                        <input type="text" class="form-control" placeholder="<?= $this->lang->line('completion_date'); ?>"
                            name="project_completion_date" id="project_completion_date"
                            value="<?php if (isset($project) && !empty($project->project_completion_date)) echo date('d-m-Y', strtotime($project->project_completion_date)); ?>"
                            readonly />
                        <span class="fa fa-calendar"></span>
                    </div>
                    <span id="error_project_completion_date" class="text-danger"></span>
                </div>
            </div>

            <div class="col-lg-4 col-sm-6 col-12 project_date_div">
                    <div class="form-group">
                        <label for="taskname" class="docUploadResponse form-label"><?= $this->lang->line('upload_document') ?></label>
                        <div class="d-flex" style="gap:10px;">
                            <div class=" input-group inputDropifyResponse">
                                <div
                                    class="image-upload text-left uploadDocDropify">
                                    <label for="project_document"> </label>
                                    <input class="dropify" type="file" id="implementation_start_doc" name="implementation_start_doc" data-fieldname="implementation_start_doc_arr" multiple="multiple" accept=".pdf,.docx,.jpg,.jpeg,.png">
                                </div>
                                <span class="ml-1 mt-3 onlyjpg"> <?= $this->lang->line('upload_note') ?> </span>

                            </div>
                            <ul id="implementation_start_doc_arr" class="new_listing d-flex p-0">
                                <?php
                                if (!empty($pro_doc_list)) {
                                    foreach ($pro_doc_list as $docVal) {
                                        if ($docVal->doc_field_value != '' && $docVal->doc_field_name == 'implementation_start_doc_arr') {
                                            $fileInfo = pathinfo($docVal->doc_field_value);
                                            $fileExtension = @$fileInfo['extension'];
                                ?>
                                            <li class=" p-0 bg-transparent border-0">
                                                <input type="hidden" name="implementation_start_doc_arr[]" value="<?php echo $docVal->doc_field_value; ?>">
                                                <div class="relative boxs_doc rounded-2 ">
                                                    <div class="boxs_doc border border-1 rounded-2 px-2 py-1">
                                                        <a href="<?php echo base_url($docVal->doc_field_value); ?>" target="_blank">
                                                            <?php if ($fileExtension == 'docx' || $fileExtension == 'doc' || $fileExtension == 'dox' || $fileExtension == 'docs' || $fileExtension == 'DOX' || $fileExtension == 'DOCS') {
                                                                echo '<i class="fa fa-file-word-o" aria-hidden="true"></i>';
                                                            } elseif ($fileExtension == 'jpg' || $fileExtension == 'jpeg' || $fileExtension == 'png') {
                                                                echo '<i class="fa fa-image" aria-hidden="true"></i>';
                                                            } else {
                                                                echo '<i class="fa fa-file-pdf-o" aria-hidden="true"></i>';
                                                            } ?>
                                                        </a>
                                                        <i class="fa fa-close close_crosssa" id="removeRelevantDoc" data-uniqueDocId="<?php echo $docVal->doc_id; ?>" data-fieldname="implementation_start_doc_arr" style="display: block;"></i>
                                                    </div>
                                                </div>
                                            </li>
                                <?php }
                                    }
                                } ?>
                            </ul>
                        </div>
                        <span id="err_implementation_start_doc" class="text-danger"></span>
                    </div>
                </div>
        </div>
        <!-- ./col -->
        <?php
        $implementationYesRemark = (isset($projectInputRemark)  && !empty($projectInputRemark->implementation_start_yes_remark))
            ? htmlspecialchars($projectInputRemark->implementation_start_yes_remark ?? '')
            : '';

        $implementationNoRemark = (isset($projectInputRemark)  && !empty($projectInputRemark->implementation_start_no_remark))
            ? htmlspecialchars($projectInputRemark->implementation_start_no_remark ?? '')
            : '';
        ?>
        <!-- Yes Remark -->
        <div id="implementation_start_yes_remark_box" class="mt-2" style="display:none;">
            <label class="form-label">Yes Remark</label>
            <textarea name="implementation_start_yes_remark" class="form-control" rows="2" placeholder="Remark"><?= $implementationYesRemark ?></textarea>
            <span class="text-danger" id="err_implementation_start_yes_remark"></span>
        </div>

        <!-- No Remark -->
        <div id="implementation_start_no_remark_box" class="mt-2" style="display:none;">
            <label class="form-label">No Remark</label>
            <textarea name="implementation_start_no_remark" class="form-control" rows="2" placeholder="Remark"><?= $implementationNoRemark ?></textarea>
            <span class="text-danger" id="err_implementation_start_no_remark"></span>
        </div>
    </div>



</div>