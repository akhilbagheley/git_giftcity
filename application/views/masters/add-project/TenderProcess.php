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
    $tender_code = '';

    $technical_published_div = "none";
    $technical_evaluation_div = "none";
    $financial_evaluation_div = "none";
    $financial_sanction_div = "none";
    $tender_reason_div = "none";

    $editable = 'no';
    //new section
    // print_data($add_new_call_data);
    if (!empty($add_new_call_data) && isset($add_new_call_data)) {
        foreach ($add_new_call_data as $key => $addNewCallData) {

          //  print_r($addNewCallData);
            // echo $key;
            $tender_published = $addNewCallData->tender_published;
            $tender_successful = $addNewCallData->tender_successful;
            $tender_code = $addNewCallData->tender_code;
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
                    } ?>
                <?php
                } else if ($tender_successful == 0) {
                    $tender_reason = $addNewCallData->tender_reason;

                    $tenderPublishedImgDoc = "";
                    $financialImgDoc = "";


                    $savedCnt++; ?>
                    <div class="add_new_call_box edit-sum">
                        <div class="view-report-tbl edit-summary">
                            <table class="table">
                                <tr>
                                    <th colspan="5" class="bg-th-cl"><?= $ordinals[$key]; ?> <?= $this->lang->line('call_status'); ?></th>
                                </tr>
                                <tr>
                                    <td>
                                        <span class="tender-label-h"><?= $ordinals[$key]; ?> <?= $this->lang->line('call_status'); ?></span>
                                        <span class="tender-label-vl"><?php if ($tender_successful == 0) { ?>
                                                <label class="text-danger"><?= $this->lang->line('failed'); ?></label>
                                            <?php } ?></span>
                                    </td>
                                    <td>
                                        <span class="tender-label-h"><?= $this->lang->line('tender_code'); ?></span>
                                        <span class="tender-label-vl"><?= $tender_code;?></span>
                                    </td>
                                    <td>
                                        <span class="tender-label-h"><?= $this->lang->line('tender_published_date'); ?></span>
                                        <span class="tender-label-vl"><?php
                                                                        if (!empty($addNewCallData->tender_published_date)) {
                                                                            echo date('d/m/Y', strtotime($addNewCallData->tender_published_date));
                                                                        }
                                                                        ?> </span>
                                    </td>
                                    <td>
                                        <span class="tender-label-h"><?= $this->lang->line('tender_closing_date'); ?></span>
                                        <span class="tender-label-vl"> <?php
                                                                        if (!empty($addNewCallData->tender_closing_date)) {
                                                                            echo date('d/m/Y', strtotime($addNewCallData->tender_closing_date));
                                                                        }
                                                                        ?></span>
                                    </td>
                                    <td>
                                        <span class="tender-label-h"><?= $this->lang->line('tender_published_document'); ?></span>
                                        <span class="tender-label-vl"><?php if (!empty($pro_doc_list)) : ?>
                                                <?php foreach ($pro_doc_list as $doc) :
                                                                                if ($doc->tender_id == $edit_id && $doc->doc_field_name == 'tender_published_doc_arr') :
                                                                                    $docPath = base_url($doc->doc_field_value);
                                                ?>
                                                        <a href="<?= $docPath ?>" target="_blank">
                                                            <?= basename($doc->doc_field_value) ?>
                                                        </a><br>
                                                <?php endif;
                                                                            endforeach; ?>
                                            <?php endif; ?></span>
                                    </td>
                                </tr>
                                <tr>

                                    <td>
                                        <span class="tender-label-h"><?= $this->lang->line('technical_evaluation_date'); ?></span>
                                        <span class="tender-label-vl"><?php
                                                                        if (!empty($addNewCallData->technical_evaluation_date)) {
                                                                            echo date('d/m/Y', strtotime($addNewCallData->technical_evaluation_date));
                                                                        }
                                                                        ?></span>
                                    </td>
                                    <td>
                                        <span class="tender-label-h"><?= $this->lang->line('financial_evaluation_date'); ?></span>
                                        <span class="tender-label-vl"> <?php
                                                                        if (!empty($addNewCallData->financial_evaluation_date)) {
                                                                            echo date('d/m/Y', strtotime($addNewCallData->financial_evaluation_date));
                                                                        }
                                                                        ?></span>
                                    </td>
                                    <td>
                                        <span class="tender-label-h"><?= $this->lang->line('financial_sanction_date'); ?></span>
                                        <span class="tender-label-vl"><?php
                                                                        if (!empty($addNewCallData->financial_sanction_date)) {
                                                                            echo date('d/m/Y', strtotime($addNewCallData->financial_sanction_date));
                                                                        }
                                                                        ?></span>
                                    </td>
                                    <td>
                                        <span class="tender-label-h"><?= $this->lang->line('sanctioned_amount'); ?></span>
                                        <span class="tender-label-vl"><?= $addNewCallData->tender_financial_sanction_amount ;?></span>
                                    </td>
                                    <td>
                                        <span class="tender-label-h"><?= $this->lang->line('financial_sanction_document'); ?> </span>
                                        <span class="tender-label-vl"><?php if (!empty($pro_doc_list)) : ?>
                                                <?php foreach ($pro_doc_list as $doc) :
                                                                                if ($doc->tender_id == $edit_id && $doc->doc_field_name == 'financial_doc_arr') :
                                                                                    $docPath = base_url($doc->doc_field_value);
                                                ?>
                                                        <a href="<?= $docPath ?>" target="_blank">
                                                            <?= basename($doc->doc_field_value) ?>
                                                        </a><br>
                                                <?php endif;
                                                                            endforeach; ?>
                                            <?php endif; ?></span>
                                    </td>
                                </tr>
                                <tr>

                                    <td colspan="4">
                                        <span class="tender-label-h"><?= $this->lang->line('reason'); ?></span>
                                        <span class="tender-label-vl"><?php
                                                                        if (!empty($addNewCallData->tender_reason)) {
                                                                            echo ($addNewCallData->tender_reason);
                                                                        }
                                                                        ?></span>
                                    </td>
                                </tr>
                            </table>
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
            <div class="tender-header">
                <h2 class="title-text tender_process_heading" id="tender_process_heading"><?= $this->lang->line('tender_process') ?> <?= $ordinals[$savedCnt]; ?></h2>
                <div class="btn-toolbar">
                    <button type="button" class="viewOnly  btn btn-primary btn-sm createTask red-tooltip add_new_call"> <?= $this->lang->line('add_new_call') ?> </button>
                </div>
            </div>
            <input type="hidden" name="edit_id" id="edit_id" value="<?= $edit_id; ?>">

            <div class="row">
                <div class="col-lg-12">
                    <div class="form-group">
                        <label for="" class="form-label"><?= $this->lang->line('tender_published') ?></label>
                        <div class="custom-radio-btn">
                            <input type="hidden" class="add_new_key_val" name="add_new_key_val[]" id="" value="<?= $edit_id; ?>">
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="radio_tender_published_yes_<?= $edit_id ?>" value="1" name="radio_tender_published_<?= $edit_id ?>" class="custom-control-input parent-tender" <?= ($tender_published !== NULL && $tender_published == 1) ? 'checked' : ''; ?>>
                                <label class="custom-control-label" for="radio_tender_published_yes_<?= $edit_id ?>"><?= $this->lang->line('yes'); ?></label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="radio_tender_published_no_<?= $edit_id ?>" value="0" name="radio_tender_published_<?= $edit_id ?>" class="custom-control-input parent-tender" <?= ($tender_published !== NULL && $tender_published == 0) ? 'checked' : ''; ?>>
                                <label class="custom-control-label" for="radio_tender_published_no_<?= $edit_id ?>"><?= $this->lang->line('no'); ?></label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">

                            </div>
                        </div>
                        <span class="text-danger" id="err_radio_tender_published"></span>
                    </div>
                </div>
            </div>

            <div class="show-on-radio bg-cs-light">
                <div class="row">
                    <div class="col-md-3 tender_published_div" style="display:<?= $technical_published_div; ?>">
                        <div class="form-group">
                            <label for="" class="form-label"><?= $this->lang->line('tender_code'); ?></label>
                                <input type="text" class="form-control text-left" name="tender_code_<?= $edit_id ?>" id="tender_code_<?= $edit_id ?>" placeholder="Tender Code" value="<?= $tender_code; ?>">
                               
                            <span id="err_tender_code" class="text-danger"></span>
                        </div>
                    </div>

                     <div class="col-md-3 tender_published_div" style="display:<?= $technical_published_div; ?>">
                        <div class="form-group">
                            <label for="" class="form-label"><?= $this->lang->line('tender_published_date'); ?></label>
                            <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                <input type="text" class="form-control text-left" name="tender_published_date_<?= $edit_id ?>" id="tender_published_date_<?= $edit_id ?>" placeholder="Select Date" value="<?= $tender_published_date; ?>" readonly>
                                <span class="fa fa-calendar"></span>
                            </div>
                            <span id="err_tender_published" class="text-danger"></span>
                        </div>
                    </div>
                    <div class="col-md-3 tender_published_div" style="display:<?= $technical_published_div; ?>">
                        <div class="form-group">
                            <label for="" class="form-label"><?= $this->lang->line('tender_closing_date'); ?></label>
                            <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                <input type="text" class="form-control text-left" name="tender_closing_date_<?= $edit_id ?>" id="tender_closing_date_<?= $edit_id ?>" placeholder="Select Date" value="<?= $tender_closing_date; ?>" readonly>
                                <span class="fa fa-calendar"></span>
                            </div>
                            <span id="err_tender_closing_date" class="text-danger"></span>
                        </div>
                    </div>
                    <div class="col-md-3 tender_published_div" style="display:<?= $technical_published_div; ?>">
                        <div class="form-group">
                            <label for="taskname" class="docUploadResponse form-label"><?= $this->lang->line('upload_document') ?></label>
                            <div class="d-flex" style="gap:10px;">
                                <div class=" input-group inputDropifyResponse">
                                    <div
                                        class="image-upload text-left uploadDocDropify">
                                        <label for="project_document"> </label>
                                        <input class="dropify" type="file" id="tender_published_doc_<?= $edit_id ?>" name="tender_published_doc_<?= $edit_id ?>" value="" data-fieldname="tender_published_doc_arr_<?= $edit_id ?>" multiple="multiple" accept=".pdf,.docx,.jpg,.jpeg,.png">
                                    </div>
                                    <span class="ml-1 mt-3 onlyjpg"><?= $this->lang->line('upload_note') ?></span>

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
            </div>

            <div class="show-on-radio bg-cs-light tender_published_div">
                <div class="row">
                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="form-group">
                            <label for="" class="form-label"><?= $this->lang->line('technical_evaluation') ?></label>
                            <div class="custom-radio-btn">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="radio_technical_evaluation_yes_<?= $edit_id ?>" name="radio_technical_evaluation_<?= $edit_id ?>" value="1" class="custom-control-input" <?= ($technical_evaluation !== NULL && $technical_evaluation == 1) ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="radio_technical_evaluation_yes_<?= $edit_id ?>"><?= $this->lang->line('completed') ?></label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="radio_technical_evaluation_no_<?= $edit_id ?>" name="radio_technical_evaluation_<?= $edit_id ?>" value="0" class="custom-control-input" <?= ($technical_evaluation !== NULL && $technical_evaluation == 0) ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="radio_technical_evaluation_no_<?= $edit_id ?>"><?= $this->lang->line('pending') ?></label>
                                </div>
                            </div>
                            <span class="text-danger" id="err_technical_evaluation"></span>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 col-12 technical_evaluation_date_div" style="display:<?= $technical_evaluation_div; ?>">
                        <div class="form-group">
                            <label for="" class="form-label"><?= $this->lang->line('technical_evaluation_date') ?></label>
                            <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                <input type="text" class="form-control text-left" name="technical_evaluation_date_<?= $edit_id ?>" id="technical_evaluation_date_<?= $edit_id ?>" placeholder="Select Date" value="<?= $technical_evaluation_date; ?>" readonly>
                                <span class="fa fa-calendar"></span>
                            </div>
                            <span id="err_technical_evaluation_date" class="text-danger"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="show-on-radio bg-cs-light tender_published_div">
                <div class="row">
                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="form-group">
                            <label for="" class="form-label"><?= $this->lang->line('financial_evaluation') ?></label>
                            <div class="custom-radio-btn">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="radio_financial_evaluation_yes_<?= $edit_id ?>" name="radio_financial_evaluation_<?= $edit_id ?>" value="1" class="custom-control-input" <?= ($financial_evaluation !== NULL && $financial_evaluation == 1) ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="radio_financial_evaluation_yes_<?= $edit_id ?>"><?= $this->lang->line('completed') ?></label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="radio_financial_evaluation_no_<?= $edit_id ?>" name="radio_financial_evaluation_<?= $edit_id ?>" value="0" class="custom-control-input" <?= ($financial_evaluation !== NULL && $financial_evaluation == 0) ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="radio_financial_evaluation_no_<?= $edit_id ?>"><?= $this->lang->line('pending') ?></label>
                                </div>
                            </div>
                            <span class="text-danger" id="err_financial_evaluation"></span>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 col-12 financial_evaluation_div" style="display:<?= $financial_evaluation_div; ?>">
                        <div class="form-group">
                            <label for="" class="form-label"><?= $this->lang->line('financial_evaluation_date') ?></label>
                            <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                <input type="text" class="form-control text-left" name="financial_evaluation_date_<?= $edit_id ?>" id="financial_evaluation_date_<?= $edit_id ?>" placeholder="Select Date" value="<?= !empty($financial_evaluation_date) ? date('d-m-Y', strtotime($financial_evaluation_date)) : ''; ?>">
                                <span class="fa fa-calendar"></span>
                            </div>
                            <span id="err_financial_evaluation_date" class="text-danger"></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="show-on-radio bg-cs-light tender_published_div">
                <div class="row">
                    <div class="col-lg-6 col-sm-6 col-12">
                        <div class="form-group">
                            <label for="" class="form-label"><?= $this->lang->line('financial_sanction') ?></label>
                            <div class="custom-radio-btn">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="radio_financial_sanction_yes_<?= $edit_id ?>" name="radio_financial_sanction_<?= $edit_id ?>" value="1" class="custom-control-input" <?= ($financial_sanction !== NULL && $financial_sanction == 1) ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="radio_financial_sanction_yes_<?= $edit_id ?>"><?= $this->lang->line('completed') ?></label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="radio_financial_sanction_no_<?= $edit_id ?>" name="radio_financial_sanction_<?= $edit_id ?>" value="0" class="custom-control-input" <?= ($financial_sanction !== NULL && $financial_sanction == 0) ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="radio_financial_sanction_no_<?= $edit_id ?>"><?= $this->lang->line('pending') ?></label>
                                </div>
                            </div>
                            <span class="text-danger" id="err_financial_sanction"></span>
                        </div>
                    </div>

                    <div class="col-lg-6 col-sm-6 col-12 financial_sanction_div" style="display:<?= $financial_sanction_div; ?>">
                        <div class="form-group">
                            <label for="" class="form-label"><?= $this->lang->line('financial_sanction_date') ?></label>
                            <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                <input type="text" class="form-control text-left" name="financial_sanction_date_<?= $edit_id ?>" id="financial_sanction_date_<?= $edit_id ?>" placeholder="Select Date" value="<?= $financial_sanction_date; ?>">
                                <span class="fa fa-calendar"></span>
                            </div>
                            <span id="err_financial_sanction_date" class="text-danger"></span>
                        </div>
                    </div>

                     <div class="col-lg-6 col-sm-6 col-12 financial_sanction_div" style="display:<?= $financial_sanction_div; ?>">
                       <div class="form-group">
                            <label for="" class="form-label"><?= $this->lang->line('sanctioned_amount') ?></label>
                        
                                <input type="text" onkeypress="onlynumeric(event)" class="form-control text-left" placeholder="<?= $this->lang->line('sanctioned_amount') ?>" name="tender_financial_sanction_amount_<?= $edit_id ?>" id="tender_financial_sanction_amount_<?= $edit_id ?>" value="<?php if (!empty($project) && !empty($project->tender_financial_sanction_amount)) echo $project->tender_financial_sanction_amount; ?>">
                            <span id="err_tender_financial_sanction_amount" class="text-danger"></span>
                        </div>
                    </div>


                    <div class="col-lg-6 col-sm-6 col-12 financial_sanction_div" style="display:<?= $financial_sanction_div; ?>">
                        <div class="form-group">
                            <label for="taskname" class="docUploadResponse form-label"><?= $this->lang->line('upload_document') ?></label>
                            <div class="d-flex" style="gap:10px;">
                                <div class=" input-group inputDropifyResponse">
                                    <div
                                        class="image-upload text-left uploadDocDropify">
                                        <label for="project_document"> </label>
                                        <input class="dropify" type="file" id="financial_doc_<?= $edit_id ?>" name="financial_doc_<?= $edit_id ?>" data-fieldname="financial_doc_arr_<?= $edit_id ?>" multiple="multiple" accept=".pdf,.docx,.jpg,.jpeg,.png">
                                    </div>
                                    <span class="ml-1 mt-3 onlyjpg"><?= $this->lang->line('upload_note') ?></span>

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
                </div>
            </div>


            <!-- <div class="show-on-radio bg-cs-light tender_published_div">
                <div class="row">
                    
                </div>
            </div> -->

            <div class="show-on-radio bg-cs-light tender_published_div">
                <div class="row">
                    <div class="col-lg-12 col-12">
                        <div class="form-group">
                            <label for="" class="form-label"><?= $this->lang->line('tender_successful') ?></label>
                            <div class="custom-radio-btn">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="radio_tender_successful_yes_<?= $edit_id ?>" name="radio_tender_successful_<?= $edit_id ?>" value="1" class="custom-control-input sf-tender" <?= ($tender_successful == 1) ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="radio_tender_successful_yes_<?= $edit_id ?>"><?= $this->lang->line('yes') ?></label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="radio_tender_successful_no_<?= $edit_id ?>" name="radio_tender_successful_<?= $edit_id ?>" value="0" class="custom-control-input sf-tender" <?= ($tender_successful == 0) ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="radio_tender_successful_no_<?= $edit_id ?>"><?= $this->lang->line('no') ?></label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="radio_tender_successful_inprocess_<?= $edit_id ?>" name="radio_tender_successful_<?= $edit_id ?>" value="2" class="custom-control-input sf-tender" <?= ($tender_successful == 2) ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="radio_tender_successful_inprocess_<?= $edit_id ?>"><?= $this->lang->line('in_process'); ?></label>
                                </div>
                            </div>
                            <span class="text-danger" id="err_tender_successful"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tender_published_div">
                <div class="show-on-radio bg-cs-light tender_successful_div" style="display:<?= $tender_reason_div; ?>">
                    <div class="row">
                        <div class="col-12 tender_successful_div">
                            <div class="form-group">
                                <label for="" class="form-label"><?= $this->lang->line('reason'); ?></label>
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
            <div class="tender-header">
                <h2 class="title-text tender_process_heading" id="tender_process_heading"><?= $this->lang->line('tender_process') ?> <?= $ordinals[$savedCnt]; ?></h2>
                <div class="btn-toolbar">
                    <button type="button" class="viewOnly  btn btn-primary btn-sm createTask red-tooltip add_new_call"> <?= $this->lang->line('add_new_call') ?> </button>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="form-group">
                        <label for="" class="form-label"><?= $this->lang->line('tender_published') ?></label>
                        <div class="custom-radio-btn">
                            <input type="hidden" name="add_new_key_val[]" id="" value="0">
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="radio_tender_published_yes_0" value="1" name="radio_tender_published_0" class="custom-control-input parent-tender">
                                <label class="custom-control-label" for="radio_tender_published_yes_0"><?= $this->lang->line('yes') ?></label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="radio_tender_published_no_0" value="0" name="radio_tender_published_0" class="custom-control-input parent-tender">
                                <label class="custom-control-label" for="radio_tender_published_no_0"><?= $this->lang->line('no') ?></label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">

                            </div>
                        </div>
                        <span class="text-danger" id="err_radio_tender_published"></span>
                    </div>
                </div>
            </div>

            <div class="show-on-radio bg-cs-light tender_published_div">
                <div class="row">

                  <div class="col-md-3 tender_published_div">
                        <div class="form-group">
                            <label for="" class="form-label"><?= $this->lang->line('tender_code'); ?></label>
                                <input type="text" class="form-control text-left" name="tender_code_0" id="tender_code_0" placeholder="Tender Code" value="">
                               
                            <span id="err_tender_code" class="text-danger"></span>
                        </div>
                    </div>
                    <div class="col-md-3 tender_published_div">
                        <div class="form-group">
                            <label for="" class="form-label"><?= $this->lang->line('tender_published_date'); ?></label>
                            <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                <input type="text" class="form-control text-left" name="tender_published_date_0" id="tender_published_date_0" placeholder="Select Date" value="" readonly>
                                <span class="fa fa-calendar"></span>
                            </div>
                            <span id="err_tender_published" class="text-danger"></span>
                        </div>
                    </div>
                    <div class="col-md-3 tender_published_div">
                        <div class="form-group">
                            <label for="" class="form-label"><?= $this->lang->line('tender_closing_date'); ?></label>
                            <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                <input type="text" class="form-control text-left" name="tender_closing_date_0" id="tender_closing_date_0" placeholder="Select Date" value="" readonly>
                                <span class="fa fa-calendar"></span>
                            </div>
                            <span id="err_tender_closing_date" class="text-danger"></span>
                        </div>
                    </div>
                    <div class="col-md-3 tender_published_div">
                        <div class="form-group">
                            <label for="taskname" class="docUploadResponse form-label"><?= $this->lang->line('upload_document') ?></label>
                            <div class="d-flex" style="gap:10px;">
                                <div class=" input-group inputDropifyResponse">
                                    <div
                                        class="image-upload text-left uploadDocDropify">
                                        <label for="project_document"> </label>
                                        <input class="dropify" type="file" id="tender_published_doc_0" name="tender_published_doc_0" value="" data-fieldname="tender_published_doc_arr_0" multiple="multiple" accept=".pdf,.docx,.jpg,.jpeg,.png">
                                    </div>
                                    <span class="ml-1 mt-3 onlyjpg"><?= $this->lang->line('upload_note') ?> </span>

                                </div>
                                <ul id="tender_published_doc_arr_0" class="new_listing d-flex p-0"></ul>
                            </div>
                            <span id="err_tender_published_doc" class="text-danger"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class=" tender_published_div">
                <div class="show-on-radio bg-cs-light">
                    <div class="row">
                        <div class="col-lg-4 col-sm-6 col-12">
                            <div class="form-group">
                                <label for="" class="form-label"><?= $this->lang->line('technical_evaluation') ?></label>
                                <div class="custom-radio-btn">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="radio_technical_evaluation_yes_0" name="radio_technical_evaluation_0" value="1" class="custom-control-input">
                                        <label class="custom-control-label" for="radio_technical_evaluation_yes_0"><?= $this->lang->line('completed') ?></label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="radio_technical_evaluation_no_0" name="radio_technical_evaluation_0" value="0" class="custom-control-input">
                                        <label class="custom-control-label" for="radio_technical_evaluation_no_0"><?= $this->lang->line('pending') ?></label>
                                    </div>
                                </div>
                                <span class="text-danger" id="err_technical_evaluation"></span>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6 col-12 technical_evaluation_date_div">
                            <div class="form-group">
                                <label for="" class="form-label"><?= $this->lang->line('technical_evaluation_date') ?></label>
                                <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                    <input type="text" class="form-control text-left" name="technical_evaluation_date_0" id="technical_evaluation_date_0" placeholder="Select Date" value="" readonly>
                                    <span class="fa fa-calendar"></span>
                                </div>
                                <span id="err_technical_evaluation_date" class="text-danger"></span>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="show-on-radio bg-cs-light">
                    <div class="row">
                        <div class="col-lg-4 col-sm-6 col-12">
                            <div class="form-group">
                                <label for="" class="form-label"><?= $this->lang->line('financial_evaluation') ?></label>
                                <div class="custom-radio-btn">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="radio_financial_evaluation_yes_0" name="radio_financial_evaluation_0" value="1" class="custom-control-input">
                                        <label class="custom-control-label" for="radio_financial_evaluation_yes_0"><?= $this->lang->line('completed') ?></label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="radio_financial_evaluation_no_0" name="radio_financial_evaluation_0" value="0" class="custom-control-input">
                                        <label class="custom-control-label" for="radio_financial_evaluation_no_0"><?= $this->lang->line('pending') ?></label>
                                    </div>
                                </div>
                                <span class="text-danger" id="err_financial_evaluation"></span>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6 col-12 financial_evaluation_div">
                            <div class="form-group">
                                <label for="" class="form-label"><?= $this->lang->line('financial_evaluation_date') ?></label>
                                <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                    <input type="text" class="form-control text-left" name="financial_evaluation_date_0" id="financial_evaluation_date_0" placeholder="Select Date" value="">
                                    <span class="fa fa-calendar"></span>
                                </div>
                                <span id="err_financial_evaluation_date" class="text-danger"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="show-on-radio bg-cs-light">
                    <div class="row">
                        <div class="col-lg-6 col-sm-6 col-12">
                            <div class="form-group">
                                <label for="" class="form-label"><?= $this->lang->line('financial_sanction') ?></label>
                                <div class="custom-radio-btn">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="radio_financial_sanction_yes_0" name="radio_financial_sanction_0" value="1" class="custom-control-input">
                                        <label class="custom-control-label" for="radio_financial_sanction_yes_0"><?= $this->lang->line('completed') ?></label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="radio_financial_sanction_no_0" name="radio_financial_sanction_0" value="0" class="custom-control-input">
                                        <label class="custom-control-label" for="radio_financial_sanction_no_0"><?= $this->lang->line('pending') ?></label>
                                    </div>
                                </div>
                                <span class="text-danger" id="err_financial_sanction"></span>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-6 col-12 financial_sanction_div">
                            <div class="form-group">
                                <label for="" class="form-label"><?= $this->lang->line('financial_evaluation_date') ?></label>
                                <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                    <input type="text" class="form-control text-left" name="financial_sanction_date_0" id="financial_sanction_date_0" placeholder="Select Date" value="">
                                    <span class="fa fa-calendar"></span>
                                </div>
                                <span id="err_financial_sanction_date" class="text-danger"></span>
                            </div>
                        </div>
                        
                          <div class="col-lg-6 col-sm-6 col-12 financial_sanction_div" style="display:<?= $financial_sanction_div; ?>">
                            <div class="form-group">
                                    <label for="" class="form-label"><?= $this->lang->line('sanctioned_amount') ?></label>
                                
                                        <input type="text" onkeypress="onlynumeric(event)" class="form-control text-left" placeholder="" name="tender_financial_sanction_amount_0" id="tender_financial_sanction_amount_0" value="">
                                    <span id="err_tender_financial_sanction_amount" class="text-danger"></span>
                                </div>
                          </div>
                        <div class="col-lg-6 col-sm-6 col-12 financial_sanction_div">
                            <div class="form-group">
                                <label for="taskname" class="docUploadResponse form-label"><?= $this->lang->line('upload_document') ?></label>
                                <div class="d-flex" style="gap:10px;">
                                    <div class=" input-group inputDropifyResponse">
                                        <div
                                            class="image-upload text-left uploadDocDropify">
                                            <label for="project_document"> </label>
                                            <input class="dropify" type="file" id="financial_doc_0" name="financial_doc_0" data-fieldname="financial_doc_arr_0" multiple="multiple" accept=".pdf,.docx,.jpg,.jpeg,.png">
                                        </div>
                                        <span class="ml-1 mt-3 onlyjpg"><?= $this->lang->line('upload_note') ?></span>

                                    </div>
                                    <ul id="financial_doc_arr_0" class="new_listing d-flex p-0"></ul>
                                </div>
                                <span id="err_financial_doc" class="text-danger"></span>
                            </div>
                        </div>
                    </div>
                </div>



                <div class="show-on-radio bg-cs-light">
                    <div class="row">
                        <div class="col-lg-12 col-12">
                            <div class="form-group">
                                <label for="" class="form-label"><?= $this->lang->line('tender_successful') ?></label>
                                <div class="custom-radio-btn">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="radio_tender_successful_yes_0" name="radio_tender_successful_0" value="1" class="custom-control-input sf-tender">
                                        <label class="custom-control-label" for="radio_tender_successful_yes_0"><?= $this->lang->line('yes') ?></label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="radio_tender_successful_no_0" name="radio_tender_successful_0" value="0" class="custom-control-input sf-tender">
                                        <label class="custom-control-label" for="radio_tender_successful_no_0"><?= $this->lang->line('no') ?></label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="radio_tender_successful_inprocess_0" name="radio_tender_successful_0" value="2" class="custom-control-input  sf-tender">
                                        <label class="custom-control-label" for="radio_tender_successful_inprocess_0"><?= $this->lang->line('in_process'); ?></label>
                                    </div>
                                </div>
                                <span class="text-danger" id="err_tender_successful"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="show-on-radio bg-cs-light tender_successful_div">
                    <div class="row">
                        <div class="col-12 tender_successful_div">
                            <div class="form-group">
                                <label for="" class="form-label"><?= $this->lang->line('reason'); ?></label>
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