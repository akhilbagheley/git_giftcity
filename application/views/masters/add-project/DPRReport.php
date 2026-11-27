<?php

function isVisible($current, $target = [])
{
    return in_array($current, $target) ? '' : 'display:none;';
}
$status = isset($project->dpr_status) ? (int) $project->dpr_status : null;

?>

<div class="card-body" style="<?php if (isset($is_readonly_section)) { echo 'pointer-events: none;';  } ?>">

    <?php
    $dprUnderPreparationRemark = (isset($projectInputRemark)  && !empty($projectInputRemark->dpr_under_preparation_remark))
        ? htmlspecialchars($projectInputRemark->dpr_under_preparation_remark ?? '')
        : '';

    $dprPreparedRemark = (isset($projectInputRemark) && !empty($projectInputRemark->dpr_prepared_remark))
        ? htmlspecialchars($projectInputRemark->dpr_prepared_remark ?? '')
        : '';

    $dprTenderWithDprRemark = (isset($projectInputRemark)  && !empty($projectInputRemark->dpr_tender_with_dpr_remark))
        ? htmlspecialchars($projectInputRemark->dpr_tender_with_dpr_remark ?? '')
        : '';

    $dprNotRequiredRemark = (isset($projectInputRemark)  && !empty($projectInputRemark->dpr_not_required_remark))
        ? htmlspecialchars($projectInputRemark->dpr_not_required_remark ?? '')
        : '';
    ?>

    <div class="row">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="" class="form-label"><?= $this->lang->line('dpr_status') ?></label>
                <div class="custom-radio-btn">
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="dpr1" name="dpr_status" value="1" class="custom-control-input" <?php if (isset($project) && $project->dpr_status == 1) echo "checked";  ?>>
                        <label class="custom-control-label" for="dpr1"><?= $this->lang->line('under_preparation') ?>
                        </label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="dpr2" name="dpr_status" value="2" class="custom-control-input" <?php if (isset($project) && $project->dpr_status == 2) echo "checked";  ?>>
                        <label class="custom-control-label" for="dpr2"><?= $this->lang->line('prepared') ?></label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="dpr3" name="dpr_status" value="3" class="custom-control-input" <?php if (isset($project) && $project->dpr_status == 3) echo "checked";  ?>>
                        <label class="custom-control-label" for="dpr3"><?= $this->lang->line('tender_with_dpr') ?>
                        </label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="dpr4" name="dpr_status" value="4" class="custom-control-input" <?php if (isset($project) && $project->dpr_status == 4) echo "checked";  ?>>
                        <label class="custom-control-label" for="dpr4"><?= $this->lang->line('dpr_not_required') ?>
                        </label>
                    </div>

                </div>
                <span id="err_dpr_status" class="text-danger"></span>
            </div>

              
        </div>
    </div>


    <div class="show-on-radio bg-cs-light">
        <div class="row">
            <div class="col-md-6 dpr_start_date_div" style="<?= isVisible($status, [1, 2]) ?>">
                <div class="form-group">
                    <label for="" class="form-label"><?= $this->lang->line('start_date') ?></label>
                    <div class="input-daterange input-group position-relative" data-provide="datepicker">
                        <input type="text" class="form-control text-left" placeholder="<?= $this->lang->line('start_date') ?>" name="pro_start_date" id="pro_start_date" value="<?php if (!empty($project) && ($project->pro_start_date != NULL)) echo date('d-m-Y', strtotime($project->pro_start_date)); ?>" readonly>
                        <span class="fa fa-calendar"></span>
                    </div>
                    <span id="err_pro_start_date" class="text-danger"></span>
                </div>
            </div>
            <div class="col-md-6 dpr_completion_date_div" style="<?= isVisible($status, [2]) ?>">
                <div class="form-group">
                    <label for="" class="form-label"><?= $this->lang->line('completion_date') ?></label>
                    <div class="input-daterange input-group position-relative" data-provide="datepicker">
                        <input type="text" class="form-control text-left" placeholder="<?= $this->lang->line('completion_date') ?>" name="pro_completion_date" id="pro_completion_date" value="<?php if (!empty($project) && ($project->pro_completion_date != NULL)) echo date('d-m-Y', strtotime($project->pro_completion_date)); ?>" readonly>
                        <span class="fa fa-calendar"></span>
                    </div>
                    <span id="err_pro_completion_date" class="text-danger"></span>
                </div>
            </div>
            <div class="col-md-6 dpr_amount_div" style="<?= isVisible($status, [2]) ?>">
                <div class="form-group">
                    <label for="" class="form-label"><?= $this->lang->line('dpr_amount') ?></label>

                        <div class="widget-input-field-wrapper inr-text input-field-property">
                        <span class="input-field-icon">
                            <i class="mdi mdi-currency-inr"></i>
                        </span>
                        <input type="text" class="form-control cost-sync-project-DPR-cost"onpaste="return false;" oncopy="return false;" ondrop="return false;"  onkeypress="onlynumeric(event)" id="dpr_amount" placeholder="<?= $this->lang->line('dpr_amount') ?>" name="dpr_amount" class="form-control"
                            value="<?php if (isset($project) && !empty($project->dpr_amount)) echo $project->dpr_amount ?? ''; ?>" />
                        <span class="amount-count">
                            <?= (!empty($project->dpr_amount)) ? convertToReadableFormatDataNumericSmall($project->dpr_amount) : '' ?>
                        </span>
                    </div>
                    <span class="amount-text-info">
                        <?= (!empty($project->dpr_amount)) ? numberToIndianWords($project->dpr_amount) : '' ?>
                    </span> 
                   
                       <span id="err_dpr_amount" class="text-danger"></span>
                </div>
            </div>
            <div class="col-md-6 dpr_upload_document_div" style="<?= isVisible($status, [2]) ?>">

                <div class="form-group">
                    <label for="taskname" class="docUploadResponse form-label"> <?= $this->lang->line('upload_document') ?></label>
                    <div class="d-flex" style="gap:10px;">
                        <div class=" input-group inputDropifyResponse">
                            <div
                                class="image-upload text-left uploadDocDropify">
                                <label for="project_document"> </label>
                                <input class="dropify" type="file" id="pro_detail_doc" name="pro_detail_doc" data-fieldname="pro_detail_doc_arr" multiple="multiple" accept=".pdf,.docx,.jpg,.jpeg,.png">
                            </div>
                            <span class="ml-1 mt-3 onlyjpg"> <?= $this->lang->line('upload_note') ?></span>

                        </div>
                        <ul id="pro_detail_doc_arr" class="new_listing d-flex p-0">
                            <?php
                            if (!empty($pro_doc_list)) {
                                foreach ($pro_doc_list as $docVal) {
                                    if ($docVal->doc_field_value != '' && $docVal->doc_field_name == 'pro_detail_doc_arr') {
                                        $fileInfo = pathinfo($docVal->doc_field_value);
                                        $fileExtension = @$fileInfo['extension'];
                            ?>
                                        <li class=" p-0 bg-transparent border-0">
                                            <input type="hidden" name="pro_detail_doc_arr[]" value="<?php echo $docVal->doc_field_value; ?>">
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
                                                    <i class="fa fa-close close_crosssa" id="removeRelevantDoc" data-uniqueDocId="<?php echo $docVal->doc_id; ?>" data-fieldname="pro_detail_doc_arr" style="display: block;"></i>
                                                </div>
                                            </div>
                                        </li>
                            <?php }
                                }
                            } ?>
                        </ul>
                    </div>
                    <span id="err_pro_detail_doc" class="text-danger"></span>
                </div>
            </div>
        </div>

         <!-- Under Preparation Remark -->
                <div id="dpr_under_preparation_remark_box" class="mt-2" style="display:none;">
                    <label class="form-label">Under Preparation Remark</label>
                    <textarea name="dpr_under_preparation_remark" class="form-control" rows="2" placeholder="Remark"><?= $dprUnderPreparationRemark ?></textarea>
                    <span class="text-danger" id="err_dpr_under_preparation_remark"></span>
                </div>

                <!-- Prepared Remark -->
                <div id="dpr_prepared_remark_box" class="mt-2" style="display:none;">
                    <label class="form-label">Prepared Remark</label>
                    <textarea name="dpr_prepared_remark" class="form-control" rows="2" placeholder="Remark"><?= $dprPreparedRemark ?></textarea>
                    <span class="text-danger" id="err_dpr_prepared_remark"></span>
                </div>

                <!-- Tender with DPR Remark -->
                <div id="dpr_tender_with_dpr_remark_box" class="mt-2" style="display:none;">
                    <label class="form-label">Tender with DPR Remark</label>
                    <textarea name="dpr_tender_with_dpr_remark" class="form-control" rows="2" placeholder="Remark"><?= $dprTenderWithDprRemark ?></textarea>
                    <span class="text-danger" id="err_dpr_tender_with_dpr_remark"></span>
                </div>

                <!-- Not Required Remark -->
                <div id="dpr_not_required_remark_box" class="mt-2" style="display:none;">
                    <label class="form-label">Not Required Remark</label>
                    <textarea name="dpr_not_required_remark" class="form-control" rows="2" placeholder="Remark"><?= $dprNotRequiredRemark ?></textarea>
                    <span class="text-danger" id="err_dpr_not_required_remark"></span>
                </div>
    </div>





</div>