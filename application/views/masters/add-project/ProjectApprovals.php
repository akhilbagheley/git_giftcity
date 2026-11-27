<div class="card-body" style="<?php //if(isset($is_readonly_section)){ echo 'pointer-events: none;';} ?>">

    <style>
        .revision-history-box {
            border: 1px solid #e6e9ef;
            border-radius: 8px;
            background: #fff;
            padding: 10px;
        }

        .revision-history-title {
            font-size: 14px;
            font-weight: 600;
            color: #0b57d0;
            margin-bottom: 8px;
        }

        .revision-history-table thead th {
            white-space: nowrap;
            font-weight: 600;
            vertical-align: middle;
        }

        .revision-history-table td {
            vertical-align: middle;
        }
    </style>

 <?php
        $committeeCompletedRemark = (isset($projectInputRemark) && !empty($projectInputRemark->division_committee_completed_remark))
            ? htmlspecialchars($projectInputRemark->division_committee_completed_remark ?? '')
            : '';

        $committeePendingRemark = (isset($projectInputRemark)  && !empty($projectInputRemark->division_committee_pending_remark))
            ? htmlspecialchars($projectInputRemark->division_committee_pending_remark ?? '')
            : '';

        $committeeNotRequiredRemark = (isset($projectInputRemark)  && !empty($projectInputRemark->division_committee_not_required_remark))
            ? htmlspecialchars($projectInputRemark->division_committee_not_required_remark ?? '')
            : '';
    ?>

    <div class="row">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="" class="form-label"><?= $this->lang->line('simhasth_committee_approval') ?></label>
                <div class="btn-toolbar d-flex justify-content-end">
                    <button type="button"
                            class="btn btn-sm btn-primary btn_add_revision"
                            data-revision-type="simhasth_committee_revised"
                            data-project-id="<?php if (isset($project) && !empty($project->project_id)) echo $project->project_id ?? ''; ?>">
                        <i class="fa fa-plus"></i> Add Revised 
                    </button>
                </div>
                <div class="custom-radio-btn">
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="division_committee_1" name="division_committee_approval" value="1" class="custom-control-input" <?php if (isset($project) && $project->division_committee_approval == 1) echo "checked";  ?>>
                        <label class="custom-control-label" for="division_committee_1"><?= $this->lang->line('completed') ?></label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="division_committee_2" name="division_committee_approval" value="2" class="custom-control-input" <?php if (isset($project) && $project->division_committee_approval == 2) echo "checked";  ?>>
                        <label class="custom-control-label" for="division_committee_2"><?= $this->lang->line('pending') ?></label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="division_committee_3" name="division_committee_approval" value="3" class="custom-control-input" <?php if (isset($project) && $project->division_committee_approval == 3) echo "checked";  ?>>
                        <label class="custom-control-label" for="division_committee_3"><?= $this->lang->line('not_required') ?></label>
                    </div>
                </div>
                <span class="text-danger" id="err_division_committee_approval"></span>
            </div>
        </div> 
    </div>

       <?php 
                $is_revised_simhasth_committee_revised = false;
                if (!empty($projectAmountRevisionList) && is_array($projectAmountRevisionList)) {
                    foreach ($projectAmountRevisionList as $revision) {
                        if (isset($revision->revision_type) && $revision->revision_type == 'simhasth_committee_revised') {
                            $is_revised_simhasth_committee_revised = true;
                            break;
                        }
                    }
                }
                ?>
            <?php if ($is_revised_simhasth_committee_revised): ?>
                    <div class="row">
                            <div class="text-warning mb-1" style="font-size: 12px; font-weight: bold;">
                                <i class="fa fa-info-circle"></i> This is a revised  committee revised amount.
                            </div>
                    </div>
            <?php endif; ?>

    <div class="show-on-radio bg-cs-light">
        <div class="row">
            <div class="col-lg-4 col-sm-6 col-6 division_committee_approval_div" style="<?php if (@$project->division_committee_approval != 1) {  echo 'display:none';  } ?>">
                <div class="form-group">
                    <label for="" class="form-label"><?= $this->lang->line('approval_date') ?></label>
                    <div class="input-daterange input-group position-relative" data-provide="datepicker">
                        <input type="text" class="form-control text-left" placeholder="<?= $this->lang->line('approval_date') ?>" name="division_committee_approval_date" id="division_committee_approval_date" value="<?php if (!empty($project) && ($project->division_committee_approval_date != NULL)) echo date('d-m-Y', strtotime($project->division_committee_approval_date)); ?>" readonly>
                        <span class="fa fa-calendar"></span>
                    </div>
                    <span class="text-danger" id="err_division_committee_approval_date"></span>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 col-6 division_committee_approval_div" style="<?php if (@$project->division_committee_approval != 1) {
                                                                                    echo 'display:none';
                                                                                } ?>">
                <div class="form-group">
                    <label class="form-label" for=""><?= $this->lang->line('sanctioned_amount') ?></label>
                   
                     <div class="widget-input-field-wrapper inr-text input-field-property">
                    <span class="input-field-icon">
                        <i class="mdi mdi-currency-inr"></i>
                    </span>
                    <input type="text" class="form-control cost-sync-project-div-comm-san-cost" onpaste="return false;" oncopy="return false;" ondrop="return false;"  onkeypress="onlynumeric(event)" id="division_committee_sanctioned_amount" placeholder="<?= $this->lang->line('sanctioned_amount') ?>" name="division_committee_sanctioned_amount" class="form-control"
                        value="<?php if (isset($project) && !empty($project->division_committee_sanctioned_amount)) echo $project->division_committee_sanctioned_amount ?? ''; ?>" />
                    <span class="amount-count">
                         <?= (!empty($project->division_committee_sanctioned_amount)) ? convertToReadableFormatDataNumericSmall($project->division_committee_sanctioned_amount) : '' ?>
                    </span>
                </div>
                <span class="amount-text-info">
                    <?= (!empty($project->division_committee_sanctioned_amount)) ? numberToIndianWords($project->division_committee_sanctioned_amount) : '' ?>
                </span> 

                    <span class="text-danger" id="err_division_committee_sanctioned_amount"></span>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 col-6 division_committee_approval_div" style="<?php if (@$project->division_committee_approval != 1) {
                                                                                    echo 'display:none';
                                                                                } ?>">
                <div class="form-group">
                    <label for="taskname" class="docUploadResponse form-label"><?= $this->lang->line('upload_document') ?></label>
                    <div class="d-flex" style="gap:10px;">
                        <div class=" input-group inputDropifyResponse">
                            <div
                                class="image-upload text-left uploadDocDropify">
                                <label for="project_document">
                                </label>
                                <input class="dropify" type="file" id="divisonal_committee_doc" data-fieldname="divisonal_committee_doc_arr" name="divisonal_committee_doc" multiple="multiple" accept=".pdf,.docx,.jpg,.jpeg,.png">
                            </div>
                            <span class="ml-1 mt-3 onlyjpg"> <?= $this->lang->line('upload_note') ?></span>

                        </div>
                        <ul id="divisonal_committee_doc_arr" class="new_listing d-flex p-0">
                            <?php
                            if (!empty($pro_doc_list)) {
                                foreach ($pro_doc_list as $docVal) {
                                    if ($docVal->doc_field_value != '' && $docVal->doc_field_name == 'divisonal_committee_doc_arr') {
                                        $fileInfo = pathinfo($docVal->doc_field_value);
                                        $fileExtension = @$fileInfo['extension'];
                            ?>
                                        <li class=" p-0 bg-transparent border-0">
                                            <input type="hidden" name="divisonal_committee_doc_arr[]" value="<?php echo $docVal->doc_field_value; ?>">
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
                                                    <i class="fa fa-close close_crosssa" id="removeRelevantDoc" data-uniqueDocId="<?php echo $docVal->doc_id; ?>" data-fieldname="divisonal_committee_doc_arr" style="display: block;"></i>
                                                </div>
                                            </div>
                                        </li>
                            <?php }
                                }
                            } ?>

                        </ul>
                    </div>

                    <span id="err_project_document" class="text-danger"></span>
                </div>
            </div>

                 <?php if ($is_revised_simhasth_committee_revised){?>
                    <div class="col-12 mt-3">
                        <div class="revision-history-box">
                            <div class="revision-history-title">Revision History / संशोधित विवरण</div>
                            <div class="table-responsive revision-history-scroll">
                                <table class="table table-bordered table-striped table-sm mb-0 bg-white revision-history-table" style="font-size: 13px;">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Rev No.</th>
                                        <th>Revision Type</th>
                                        <th>Revised Date</th>
                                        <th>Base Amount</th>
                                        <th>Remark</th>
                                        <th>Document</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $hasSimhasthRevision = false;
                                    foreach ($project_revisions as $rev) {
                                        if (isset($rev->revision_type) && strtolower($rev->revision_type) == 'simhasth_committee_revised'):
                                            $hasSimhasthRevision = true;
                                    ?>
                                        <tr>
                                            <td>v<?= htmlspecialchars($rev->revision_number ?? ''); ?></td>
                                            <td><?= ucfirst(htmlspecialchars($rev->revision_type ?? '')); ?></td>
                                            <td>
                                                <?= !empty($rev->sanction_date) ? date('d-m-Y', strtotime($rev->sanction_date)) : '-'; ?>
                                            </td>
                                            <td>
                                                <?php if (!empty($rev->amount) && is_numeric($rev->amount)) { ?>
                                                    ₹<?= number_format((float)$rev->amount, 2); ?>
                                                <?php } else { echo '-'; } ?>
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

                                    if (!$hasSimhasthRevision):
                                    ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">No revision history found.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php }; ?>
        </div> 
        
        <div class="row">
                <div class="col-lg-12">
                    <!-- Completed Remark -->
                    <div id="division_committee_completed_remark_box" class="mt-2" style="display:none;">
                        <label class="form-label">Completed Remark</label>
                        <textarea name="division_committee_completed_remark" class="form-control" rows="2" placeholder="Remark"><?= $committeeCompletedRemark ?></textarea>
                        <span class="text-danger" id="err_division_committee_completed_remark"></span>
                    </div>

                    <!-- Pending Remark -->
                    <div id="division_committee_pending_remark_box" class="mt-2" style="display:none;">
                        <label class="form-label">Pending Remark</label>
                        <textarea name="division_committee_pending_remark" class="form-control" rows="2" placeholder="Remark"><?= $committeePendingRemark ?></textarea>
                        <span class="text-danger" id="err_division_committee_pending_remark"></span>
                    </div>

                    <!-- Not Required Remark -->
                    <div id="division_committee_not_required_remark_box" class="mt-2" style="display:none;">
                        <label class="form-label">Not Required Remark</label>
                        <textarea name="division_committee_not_required_remark" class="form-control" rows="2" placeholder="Remark"><?= $committeeNotRequiredRemark ?></textarea>
                        <span class="text-danger" id="err_division_committee_not_required_remark"></span>
                    </div>
                </div>
            </div>
    </div>

    <!-- cs_committee_approval -->
     <?php
        $committeeCompletedRemark = (isset($projectInputRemark) && !empty($projectInputRemark->committee_completed_remark))
            ? htmlspecialchars($projectInputRemark->committee_completed_remark ?? '')
            : '';

        $committeePendingRemark = (isset($projectInputRemark)  && !empty($projectInputRemark->committee_pending_remark))
            ? htmlspecialchars($projectInputRemark->committee_pending_remark ?? '')
            : '';

        $committeeNotRequiredRemark = (isset($projectInputRemark)  && !empty($projectInputRemark->committee_not_required_remark))
            ? htmlspecialchars($projectInputRemark->committee_not_required_remark ?? '')
            : '';
    ?>

    <div class="row">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="" class="form-label"><?= $this->lang->line('cs_committee_approval') ?></label>
                 <div class="btn-toolbar d-flex justify-content-end">
                    <button type="button"
                            class="btn btn-sm btn-primary btn_add_revision"
                            data-revision-type="cs_committee_revised"
                            data-project-id="<?php if (isset($project) && !empty($project->project_id)) echo $project->project_id ?? ''; ?>">
                        <i class="fa fa-plus"></i> Add Revised 
                    </button>
                </div>
                <div class="custom-radio-btn">
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="committee1" name="committee_approval" value="1" class="custom-control-input" <?php if (isset($project) && $project->committee_approval == 1) echo "checked";  ?>>
                        <label class="custom-control-label" for="committee1"><?= $this->lang->line('completed') ?></label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="committee2" name="committee_approval" value="2" class="custom-control-input" <?php if (isset($project) && $project->committee_approval == 2) echo "checked";  ?>>
                        <label class="custom-control-label" for="committee2"><?= $this->lang->line('pending') ?></label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="committee3" name="committee_approval" value="3" class="custom-control-input" <?php if (isset($project) && $project->committee_approval == 3) echo "checked";  ?>>
                        <label class="custom-control-label" for="committee3"><?= $this->lang->line('not_required') ?></label>
                    </div>
                </div>
                <span class="text-danger" id="err_committee_approval"></span>
            </div>
        </div> 
    </div>

     <?php 
                $is_revised_cs_committee_revised = false;
                if (!empty($projectAmountRevisionList) && is_array($projectAmountRevisionList)) {
                    foreach ($projectAmountRevisionList as $revision) {
                        if (isset($revision->revision_type) && $revision->revision_type == 'cs_committee_revised') {
                            $is_revised_cs_committee_revised = true;
                            break;
                        }
                    }
                }
                ?>
            <?php if ($is_revised_cs_committee_revised): ?>
                    <div class="row">
                            <div class="text-warning mb-1" style="font-size: 12px; font-weight: bold;">
                                <i class="fa fa-info-circle"></i> This is a revised <?= $this->lang->line('cs_committee_approval') ?> revised amount.
                            </div>
                    </div>
            <?php endif; ?>

    <div class="show-on-radio bg-cs-light">
        <div class="row">
            <div class="col-lg-4 col-sm-6 col-6 committee_approval_div" style="<?php if (@$project->committee_approval != 1) {  echo 'display:none';  } ?>">
                <div class="form-group">
                    <label for="" class="form-label"><?= $this->lang->line('approval_date') ?></label>
                    <div class="input-daterange input-group position-relative" data-provide="datepicker">
                        <input type="text" class="form-control text-left" placeholder="<?= $this->lang->line('approval_date') ?>" name="committee_approval_date" id="committee_approval_date" value="<?php if (!empty($project) && ($project->committee_approval_date != NULL)) echo date('d-m-Y', strtotime($project->committee_approval_date)); ?>" readonly>
                        <span class="fa fa-calendar"></span>
                    </div>
                    <span class="text-danger" id="err_committee_approval_date"></span>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 col-6 committee_approval_div" style="<?php if (@$project->committee_approval != 1) {
                                                                                    echo 'display:none';
                                                                                } ?>">
                <div class="form-group">
                    <label class="form-label" for=""><?= $this->lang->line('sanctioned_amount') ?></label>
                     
                    <div class="widget-input-field-wrapper inr-text input-field-property">
                    <span class="input-field-icon">
                        <i class="mdi mdi-currency-inr"></i>
                    </span>
                    <input type="text" class="form-control cost-sync-cs-sanctioned-cost"onpaste="return false;" oncopy="return false;" ondrop="return false;"  onkeypress="onlynumeric(event)" id="cs_sanctioned_amount" placeholder="<?= $this->lang->line('cs_sanctioned_amount') ?>" name="cs_sanctioned_amount" class="form-control"
                        value="<?php if (isset($project) && !empty($project->cs_sanctioned_amount)) echo $project->cs_sanctioned_amount ?? ''; ?>" />
                    <span class="amount-count">
                         <?= (!empty($project->cs_sanctioned_amount)) ? convertToReadableFormatDataNumericSmall($project->cs_sanctioned_amount) : '' ?>
                    </span>
                </div>
                <span class="amount-text-info">
                    <?= (!empty($project->cs_sanctioned_amount)) ? numberToIndianWords($project->cs_sanctioned_amount) : '' ?>
                </span> 

                   
                    <span class="text-danger" id="err_cs_sanctioned_amount"></span>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 col-6 committee_approval_div" style="<?php if (@$project->committee_approval != 1) {
                                                                                    echo 'display:none';
                                                                                } ?>">
                <div class="form-group">
                    <label for="taskname" class="docUploadResponse form-label"><?= $this->lang->line('upload_document') ?></label>
                    <div class="d-flex" style="gap:10px;">
                        <div class=" input-group inputDropifyResponse">
                            <div
                                class="image-upload text-left uploadDocDropify">
                                <label for="project_document">
                                </label>
                                <input class="dropify" type="file" id="cs_committee_doc" data-fieldname="cs_committee_doc_arr" name="cs_committee_doc" multiple="multiple" accept=".pdf,.docx,.jpg,.jpeg,.png">
                            </div>
                            <span class="ml-1 mt-3 onlyjpg"> <?= $this->lang->line('upload_note') ?></span>

                        </div>
                        <ul id="cs_committee_doc_arr" class="new_listing d-flex p-0">
                            <?php
                            if (!empty($pro_doc_list)) {
                                foreach ($pro_doc_list as $docVal) {
                                    if ($docVal->doc_field_value != '' && $docVal->doc_field_name == 'cs_committee_doc_arr') {
                                        $fileInfo = pathinfo($docVal->doc_field_value);
                                        $fileExtension = @$fileInfo['extension'];
                            ?>
                                        <li class=" p-0 bg-transparent border-0">
                                            <input type="hidden" name="cs_committee_doc_arr[]" value="<?php echo $docVal->doc_field_value; ?>">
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
                                                    <i class="fa fa-close close_crosssa" id="removeRelevantDoc" data-uniqueDocId="<?php echo $docVal->doc_id; ?>" data-fieldname="cs_committee_doc_arr" style="display: block;"></i>
                                                </div>
                                            </div>
                                        </li>
                            <?php }
                                }
                            } ?>

                        </ul>
                    </div>

                    <span id="err_project_document" class="text-danger"></span>
                </div>
            </div>
                 <?php if ($is_revised_cs_committee_revised){?>
                <div class="col-12 mt-3">
                    <div class="revision-history-box">
                        <div class="revision-history-title">Revision History / संशोधित विवरण</div>
                        <div class="table-responsive revision-history-scroll">
                            <table class="table table-bordered table-striped table-sm mb-0 bg-white revision-history-table" style="font-size: 13px;">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Rev No.</th>
                                        <th>Revision Type</th>
                                        <th>Revised Date</th>
                                        <th>Base Amount</th>
                                        <th>Remark</th>
                                        <th>Document</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $hasCsRevision = false;
                                    foreach ($project_revisions as $rev) {
                                        if (isset($rev->revision_type) && strtolower($rev->revision_type) == 'cs_committee_revised'):
                                            $hasCsRevision = true;
                                    ?>
                                        <tr>
                                            <td>v<?= htmlspecialchars($rev->revision_number ?? ''); ?></td>
                                            <td><?= ucfirst(htmlspecialchars($rev->revision_type ?? '')); ?></td>
                                            <td>
                                                <?= !empty($rev->sanction_date) ? date('d-m-Y', strtotime($rev->sanction_date)) : '-'; ?>
                                            </td>
                                            <td>
                                                <?php if (!empty($rev->amount) && is_numeric($rev->amount)) { ?>
                                                    ₹<?= number_format((float)$rev->amount, 2); ?>
                                                <?php } else { echo '-'; } ?>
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

                                    if (!$hasCsRevision):
                                    ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">No revision history found.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php }; ?>
        </div> 
        
        <div class="row">
                <div class="col-lg-12">
                    <!-- Completed Remark -->
                    <div id="committee_completed_remark_box" class="mt-2" style="display:none;">
                        <label class="form-label">Completed Remark</label>
                        <textarea name="committee_completed_remark" class="form-control" rows="2" placeholder="Remark"><?= $committeeCompletedRemark ?></textarea>
                        <span class="text-danger" id="err_committee_completed_remark"></span>
                    </div>

                    <!-- Pending Remark -->
                    <div id="committee_pending_remark_box" class="mt-2" style="display:none;">
                        <label class="form-label">Pending Remark</label>
                        <textarea name="committee_pending_remark" class="form-control" rows="2" placeholder="Remark"><?= $committeePendingRemark ?></textarea>
                        <span class="text-danger" id="err_committee_pending_remark"></span>
                    </div>

                    <!-- Not Required Remark -->
                    <div id="committee_not_required_remark_box" class="mt-2" style="display:none;">
                        <label class="form-label">Not Required Remark</label>
                        <textarea name="committee_not_required_remark" class="form-control" rows="2" placeholder="Remark"><?= $committeeNotRequiredRemark ?></textarea>
                        <span class="text-danger" id="err_committee_not_required_remark"></span>
                    </div>
                </div>
            </div>
    </div>
                
     
    <!-- mantri_parishad_approval -->
    <?php
            $mantriCompletedRemark = (isset($projectInputRemark) && !empty($projectInputRemark->mantri_completed_remark))
                ? htmlspecialchars($projectInputRemark->mantri_completed_remark ?? '')
                : '';

            $mantriPendingRemark = (isset($projectInputRemark) && !empty($projectInputRemark->mantri_pending_remark))
                ? htmlspecialchars($projectInputRemark->mantri_pending_remark ?? '')
                : '';

            $mantriNotRequiredRemark = (isset($projectInputRemark)  && !empty($projectInputRemark->mantri_not_required_remark))
                ? htmlspecialchars($projectInputRemark->mantri_not_required_remark ?? '')
                : '';
     ?>


    <div class="row">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="" class="form-label"><?= $this->lang->line('mantri_parishad_approval') ?></label>
                <div class="btn-toolbar d-flex justify-content-end">
                    <button type="button"
                            class="btn btn-sm btn-primary btn_add_revision"
                            data-revision-type="mantri_parishad_revised"
                            data-project-id="<?php if (isset($project) && !empty($project->project_id)) echo $project->project_id ?? ''; ?>">
                        <i class="fa fa-plus"></i> Add Revised 
                    </button>
                </div>
                <div class="custom-radio-btn">
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="mantri1" name="mantri_approval" value="1" class="custom-control-input" <?php if (isset($project) && $project->mantri_approval == 1) echo "checked";  ?>>
                        <label class="custom-control-label" for="mantri1"><?= $this->lang->line('completed') ?></label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="mantri2" name="mantri_approval" value="2" class="custom-control-input" <?php if (isset($project) && $project->mantri_approval == 2) echo "checked";  ?>>
                        <label class="custom-control-label" for="mantri2"><?= $this->lang->line('pending') ?></label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline ">
                        <input type="radio" id="mantri3" name="mantri_approval" value="3" class="custom-control-input" <?php if (isset($project) && $project->mantri_approval == 3) echo "checked";  ?>>
                        <label class="custom-control-label" for="mantri3"><?= $this->lang->line('not_required') ?></label>
                    </div>
                </div>
                <span class="text-danger" id="err_mantri_approval"></span>
            </div>
        </div>
    </div>

    <?php 
                $is_revised_mantri_approval_revised = false;
                if (!empty($projectAmountRevisionList) && is_array($projectAmountRevisionList)) {
                    foreach ($projectAmountRevisionList as $revision) {
                        if (isset($revision->revision_type) && $revision->revision_type == 'mantri_parishad_revised') {
                            $is_revised_mantri_approval_revised = true;
                            break;
                        }
                    }
                }
                ?>
            <?php if ($is_revised_mantri_approval_revised): ?>
                    <div class="row">
                            <div class="text-warning mb-1" style="font-size: 12px; font-weight: bold;">
                                <i class="fa fa-info-circle"></i> This is a revised mantri parishad revised amount.
                            </div>
                    </div>
            <?php endif; ?>

    <div class="show-on-radio bg-cs-light">
        <div class="row">
            <div class="col-lg-4 col-sm-6 col-6 mantri_approval_div" style="<?php if (@$project->mantri_approval != 1) {
                                                                                echo 'display:none;';
                                                                            } ?>">
                <div class="form-group">
                    <label for="" class="form-label"><?= $this->lang->line('approval_date') ?></label>
                    <div class="input-daterange input-group position-relative" data-provide="datepicker">
                        <input type="text" class="form-control text-left" name="mantri_approval_date" value="<?php if (isset($project) && !empty($project) && ($project->mantri_approval_date != '')) echo date('d-m-Y', strtotime($project->mantri_approval_date)); ?>"
                            placeholder="<?= $this->lang->line('approval_date') ?>" id="mantri_approval_date" readonly>
                        <span class="fa fa-calendar"></span>
                    </div>
                    <span class="text-danger" id="err_mantri_approval_date"></span>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 col-6 mantri_approval_div" style="<?php if (@$project->mantri_approval != 1) {
                                                                                echo 'display:none;';
                                                                            } ?>">
                <div class="form-group">
                    <label for="" class="form-label"><?= $this->lang->line('sanctioned_amount') ?></label>

                     <div class="widget-input-field-wrapper inr-text input-field-property">
                    <span class="input-field-icon">
                        <i class="mdi mdi-currency-inr"></i>
                    </span>
                    <input type="text" class="form-control cost-sync-mantri-sanc-cost"onpaste="return false;" oncopy="return false;" ondrop="return false;"  onkeypress="onlynumeric(event)" id="mantri_sanctioned_amount" placeholder="<?= $this->lang->line('sanctioned_amount') ?>" name="mantri_sanctioned_amount" class="form-control"
                        value="<?php if (isset($project) && !empty($project->mantri_sanctioned_amount)) echo $project->mantri_sanctioned_amount ?? ''; ?>" />
                    <span class="amount-count">
                         <?= (!empty($project->mantri_sanctioned_amount)) ? convertToReadableFormatDataNumericSmall($project->mantri_sanctioned_amount) : '' ?>
                    </span>
                </div>
                <span class="amount-text-info">
                    <?= (!empty($project->mantri_sanctioned_amount)) ? numberToIndianWords($project->mantri_sanctioned_amount) : '' ?>
                </span> 


                    <span class="text-danger" id="err_mantri_sanctioned_amount"></span>
                </div>
            </div>

            <div class="col-lg-4 col-sm-6 col-6 mantri_approval_div" style="<?php if (@$project->mantri_approval != 1) {
                                                                                echo 'display:none;';
                                                                            } ?>">
                <div class="form-group">
                    <label for="taskname" class="docUploadResponse form-label"><?= $this->lang->line('upload_document') ?></label>
                    <div class="d-flex" style="gap:10px;">
                        <div class=" input-group inputDropifyResponse">
                            <div
                                class="image-upload text-left uploadDocDropify">
                                <label for="project_document"> </label>
                                <input class="dropify" type="file" id="mantri_parishad_doc" name="mantri_parishad_doc" data-fieldname="mantri_parishad_doc_arr" multiple="multiple" accept=".pdf,.docx,.jpg,.jpeg,.png">
                            </div>
                            <span class="ml-1 mt-3 onlyjpg"><?= $this->lang->line('upload_note') ?></span>

                        </div>
                        <ul id="mantri_parishad_doc_arr" class="new_listing d-flex p-0">
                            <?php
                            if (!empty($pro_doc_list)) {
                                foreach ($pro_doc_list as $docVal) {
                                    if ($docVal->doc_field_value != '' && $docVal->doc_field_name == 'mantri_parishad_doc_arr') {
                                        $fileInfo = pathinfo($docVal->doc_field_value);
                                        $fileExtension = @$fileInfo['extension'];
                            ?>
                                        <li class=" p-0 bg-transparent border-0">
                                            <input type="hidden" name="mantri_parishad_doc_arr[]" value="<?php echo $docVal->doc_field_value; ?>">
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
                                                    <i class="fa fa-close close_crosssa" id="removeRelevantDoc" data-uniqueDocId="<?php echo $docVal->doc_id; ?>" data-fieldname="mantri_parishad_doc_arr" style="display: block;"></i>
                                                </div>
                                            </div>
                                        </li>
                            <?php }
                                }
                            } ?>
                        </ul>
                    </div>
                    <span id="err_mantri_parishad_doc" class="text-danger"></span>
                </div>
            </div>

            <?php if ($is_revised_mantri_approval_revised){?>
                <div class="col-12 mt-3">
                    <div class="revision-history-box">
                        <div class="revision-history-title">Revision History / संशोधित विवरण</div>
                        <div class="table-responsive revision-history-scroll">
                            <table class="table table-bordered table-striped table-sm mb-0 bg-white revision-history-table" style="font-size: 13px;">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Rev No.</th>
                                        <th>Revision Type</th>
                                        <th>Revised Date</th>
                                        <th>Base Amount</th>
                                        <th>Remark</th>
                                        <th>Document</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $hasMantriRevision = false;
                                    foreach ($project_revisions as $rev) {
                                        if (isset($rev->revision_type) && strtolower($rev->revision_type) == 'mantri_parishad_revised'):
                                            $hasMantriRevision = true;
                                    ?>
                                        <tr>
                                            <td>v<?= htmlspecialchars($rev->revision_number ?? ''); ?></td>
                                            <td><?= ucfirst(htmlspecialchars($rev->revision_type ?? '')); ?></td>
                                            <td>
                                                <?= !empty($rev->sanction_date) ? date('d-m-Y', strtotime($rev->sanction_date)) : '-'; ?>
                                            </td>
                                            <td>
                                                <?php if (!empty($rev->amount) && is_numeric($rev->amount)) { ?>
                                                    ₹<?= number_format((float)$rev->amount, 2); ?>
                                                <?php } else { echo '-'; } ?>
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

                                    if (!$hasMantriRevision):
                                    ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">No revision history found.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php }; ?>
        </div>

           <!-- Completed Remark -->
                <div id="mantri_completed_remark_box" class="mt-2" style="display:none;">
                    <label class="form-label">Completed Remark</label>
                    <textarea name="mantri_completed_remark" class="form-control" rows="2" placeholder="Remark"><?= $mantriCompletedRemark ?></textarea>
                    <span class="text-danger" id="err_mantri_completed_remark"></span>
                </div>

                <!-- Pending Remark -->
                <div id="mantri_pending_remark_box" class="mt-2" style="display:none;">
                    <label class="form-label">Pending Remark</label>
                    <textarea name="mantri_pending_remark" class="form-control" rows="2" placeholder="Remark"><?= $mantriPendingRemark ?></textarea>
                    <span class="text-danger" id="err_mantri_pending_remark"></span>
                </div>

                <!-- Not Required Remark -->
                <div id="mantri_not_required_remark_box" class="mt-2" style="display:none;">
                    <label class="form-label">Not Required Remark</label>
                    <textarea name="mantri_not_required_remark" class="form-control" rows="2" placeholder="Remark"><?= $mantriNotRequiredRemark ?></textarea>
                    <span class="text-danger" id="err_mantri_not_required_remark"></span>
                </div>
        
    </div>
    
                 

    <!-- sfc_efc_psc section -->
     <?php
$sfcCompletedRemark = (isset($projectInputRemark) && !empty($projectInputRemark->sfc_completed_remark))
    ? htmlspecialchars($projectInputRemark->sfc_completed_remark ?? '')
    : '';

$sfcPendingRemark = (isset($projectInputRemark) && !empty($projectInputRemark->sfc_pending_remark))
    ? htmlspecialchars($projectInputRemark->sfc_pending_remark ?? '')
    : '';

$sfcNotRequiredRemark = (isset($projectInputRemark)  && !empty($projectInputRemark->sfc_not_required_remark))
    ? htmlspecialchars($projectInputRemark->sfc_not_required_remark ?? '')
    : '';
?>
    <div class="row">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="" class="form-label"><?= $this->lang->line('sfc_efc_psc_approvals') ?></label>
                <div class="btn-toolbar d-flex justify-content-end">
                    <button type="button"
                            class="btn btn-sm btn-primary btn_add_revision"
                            data-revision-type="sfc_efc_psc_revised"
                            data-project-id="<?php if (isset($project) && !empty($project->project_id)) echo $project->project_id ?? ''; ?>">
                        <i class="fa fa-plus"></i> Add Revised 
                    </button>
                </div>
                <div class="custom-radio-btn">
                    <div class="custom-control custom-radio custom-control-inline  ">
                        <input type="radio" id="sfc_efc_psc1" name="sfc_efc_psc_approvals" value="1" class="custom-control-input" <?php if (isset($project) && $project->sfc_efc_psc_approvals == 1) echo "checked";  ?>>
                        <label class="custom-control-label" for="sfc_efc_psc1"><?= $this->lang->line('completed') ?></label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline ">
                        <input type="radio" id="sfc_efc_psc2" name="sfc_efc_psc_approvals" value="2" class="custom-control-input" <?php if (isset($project) && $project->sfc_efc_psc_approvals == 2) echo "checked";  ?>>
                        <label class="custom-control-label" for="sfc_efc_psc2"><?= $this->lang->line('pending') ?></label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline ">
                        <input type="radio" id="sfc_efc_psc3" name="sfc_efc_psc_approvals" value="3" class="custom-control-input" <?php if (isset($project) && $project->sfc_efc_psc_approvals == 3) echo "checked";  ?>>
                        <label class="custom-control-label" for="sfc_efc_psc3"><?= $this->lang->line('not_required') ?></label>
                    </div>
                </div>
                <span class="text-danger" id="err_sfc_efc_psc_approvals"></span>
            </div>
        </div>
    </div>

    <?php 
                $is_revised_sfc_efc_psc_revised = false;
                if (!empty($projectAmountRevisionList) && is_array($projectAmountRevisionList)) {
                    foreach ($projectAmountRevisionList as $revision) {
                        if (isset($revision->revision_type) && $revision->revision_type == 'sfc_efc_psc_revised') {
                            $is_revised_sfc_efc_psc_revised = true;
                            break;
                        }
                    }
                }
                ?>
            <?php if ($is_revised_sfc_efc_psc_revised): ?>
                    <div class="row">
                            <div class="text-warning mb-1" style="font-size: 12px; font-weight: bold;">
                                <i class="fa fa-info-circle"></i> This is a revised sfc/efc/psc revised amount.
                            </div>
                    </div>
            <?php endif; ?>

    <div class="show-on-radio bg-cs-light">
        <div class="row">

            <?php
            // Hide the element if sfc_efc_psc_approvals is NOT (1 or 2)
            $val = @$project->sfc_efc_psc_approvals;
            $hide = ($val !== '1' && $val !== '2') ? 'display:none;' : '';
            ?>

            <div class="col-lg-4 col-sm-6 col-6 sfc_efc_psc_pending_div" style="<?= $hide ?>">
                <?php
                $selected_cm = (isset($project->sfc_efc_psc_type) && $project->sfc_efc_psc_type !== '')
                    ? $project->sfc_efc_psc_type
                    : '';
                ?>
                <div class="form-group">
                    <label class="form-label"><?= $this->lang->line('sfc_efc_psc_type') ?></label>
                    <div class="inputFields">
                        <select class="form-control"
                            name="sfc_efc_psc_type" id="sfc_efc_psc_type">
                            <option value="">--<?= $this->lang->line('sfc_efc_psc_type') ?>--</option>
                            <option value="SFC" <?= ($selected_cm == 'SFC') ? 'selected' : ''; ?>>SFC</option>
                            <option value="EFC" <?= ($selected_cm == 'EFC') ? 'selected' : ''; ?>>EFC</option>
                            <option value="PSC" <?= ($selected_cm == 'PSC') ? 'selected' : ''; ?>>PSC</option>

                        </select>
                    </div>
                </div>
            </div>

            <?php
            // Hide the element if sfc_efc_psc_approvals is NOT (1 or 2)
            $val = @$project->sfc_efc_psc_approvals;
            $hide = ($val !== '1' && $val !== '2') ? 'display:none;' : '';
            ?>

            <div class="col-lg-4 col-sm-6 col-6 sfc_efc_psc_pending_div" style="<?= $hide ?>">
                <div class="form-group">
                    <label for="" class="form-label"><?= $this->lang->line('date_of_application') ?></label>
                    <div class="input-daterange input-group position-relative" data-provide="datepicker">
                        <input type="text" class="form-control text-left" name="efc_psc_pending_date" value="<?php if (isset($project) && !empty($project) && ($project->efc_psc_pending_date != '')) echo date('d-m-Y', strtotime($project->efc_psc_pending_date)); ?>"
                            placeholder="<?= $this->lang->line('date_of_application') ?>" id="efc_psc_pending_date" readonly>
                        <span class="fa fa-calendar"></span>
                    </div>
                    <span class="text-danger" id="err_efc_psc_pending_date"></span>
                </div>
            </div>
            <?php
            // Hide the element if sfc_efc_psc_approvals is NOT (1 or 2)
            $val = @$project->sfc_efc_psc_approvals;
            $hide = ($val !== '1' && $val !== '2') ? 'display:none;' : '';
            ?>


            <div class="col-lg-4 col-sm-6 col-6 sfc_efc_psc_pending_div" style="<?= $hide ?>">
                <div class="form-group">
                    <label for="taskname" class="docUploadResponse form-label"><?= $this->lang->line('upload_document') ?></label>
                    <div class="d-flex" style="gap:10px;">
                        <div class=" input-group inputDropifyResponse">
                            <div
                                class="image-upload text-left uploadDocDropify">
                                <label for="project_document"> </label>
                                <input class="dropify" type="file" id="sfc_efc_psc_doc" name="sfc_efc_psc_doc" data-fieldname="sfc_efc_psc_doc_arr" multiple="multiple" accept=".pdf,.docx,.jpg,.jpeg,.png">
                            </div>
                            <span class="ml-1 mt-3 onlyjpg"><?= $this->lang->line('upload_note') ?></span>

                        </div>
                        <ul id="sfc_efc_psc_doc_arr" class="new_listing d-flex p-0">
                            <?php
                            if (!empty($pro_doc_list)) {
                                foreach ($pro_doc_list as $docVal) {
                                    if ($docVal->doc_field_value != '' && $docVal->doc_field_name == 'sfc_efc_psc_doc_arr') {
                                        $fileInfo = pathinfo($docVal->doc_field_value);
                                        $fileExtension = @$fileInfo['extension'];
                            ?>
                                        <li class=" p-0 bg-transparent border-0">
                                            <input type="hidden" name="sfc_efc_psc_doc_arr[]" value="<?php echo $docVal->doc_field_value; ?>">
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
                                                    <i class="fa fa-close close_crosssa" id="removeRelevantDoc" data-uniqueDocId="<?php echo $docVal->doc_id; ?>" data-fieldname="sfc_efc_psc_doc_arr" style="display: block;"></i>
                                                </div>
                                            </div>
                                        </li>
                            <?php }
                                }
                            } ?>
                        </ul>
                    </div>
                    <span id="err_sfc_efc_psc_doc" class="text-danger"></span>
                </div>
            </div>

            <div class="col-lg-4 col-sm-6 col-6 sfc_efc_psc_completed_div" style="<?php if (@$project->sfc_efc_psc_approvals != 1) {
                                                                                        echo 'display:none;';
                                                                                    } ?>">
                <div class="form-group">
                    <label for="" class="form-label"><?= $this->lang->line('approval_date') ?></label>
                    <div class="input-daterange input-group position-relative" data-provide="datepicker">
                        <input type="text" class="form-control text-left" name="efc_psc_approval_date" value="<?php if (isset($project) && !empty($project) && ($project->efc_psc_approval_date != '')) echo date('d-m-Y', strtotime($project->efc_psc_approval_date)); ?>"
                            placeholder="<?= $this->lang->line('approval_date') ?>" id="efc_psc_approval_date" readonly>
                        <span class="fa fa-calendar"></span>
                    </div>
                    <span class="text-danger" id="err_efc_psc_approval_date"></span>
                </div>
            </div>

            <div class="col-lg-4 col-sm-6 col-6 sfc_efc_psc_completed_div" style="<?php if (@$project->sfc_efc_psc_approvals != 1) {
                                                                                        echo 'display:none;';
                                                                                    } ?>">
                <div class="form-group">
                    <label for="" class="form-label"><?= $this->lang->line('sanctioned_amount') ?></label>
                     
                    <div class="widget-input-field-wrapper inr-text input-field-property">
                    <span class="input-field-icon">
                        <i class="mdi mdi-currency-inr"></i>
                    </span>
                    <input type="text" class="form-control cost-sync-project-sfc-cost"onpaste="return false;" oncopy="return false;" ondrop="return false;"  onkeypress="onlynumeric(event)" id="sfc_efc_psc_sanctioned_amount" placeholder="<?= $this->lang->line('sanctioned_amount') ?>" name="sfc_efc_psc_sanctioned_amount" class="form-control"
                        value="<?php if (isset($project) && !empty($project->sfc_efc_psc_sanctioned_amount)) echo $project->sfc_efc_psc_sanctioned_amount ?? ''; ?>" />
                    <span class="amount-count">
                         <?= (!empty($project->sfc_efc_psc_sanctioned_amount)) ? convertToReadableFormatDataNumericSmall($project->sfc_efc_psc_sanctioned_amount) : '' ?>
                    </span>
                </div>
                <span class="amount-text-info">
                    <?= (!empty($project->sfc_efc_psc_sanctioned_amount)) ? numberToIndianWords($project->sfc_efc_psc_sanctioned_amount) : '' ?>
                </span> 

                    <span class="text-danger" id="err_mantri_sanctioned_amount"></span>
                </div>
            </div>

             <?php if ($is_revised_sfc_efc_psc_revised){?>
                <div class="col-12 mt-3">
                    <div class="revision-history-box">
                        <div class="revision-history-title">Revision History / संशोधित विवरण</div>
                        <div class="table-responsive revision-history-scroll">
                            <table class="table table-bordered table-striped table-sm mb-0 bg-white revision-history-table" style="font-size: 13px;">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Rev No.</th>
                                        <th>Revision Type</th>
                                        <th>Revised Date</th>
                                        <th>Base Amount</th>
                                        <th>Remark</th>
                                        <th>Document</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $hasSfcRevision = false;
                                    foreach ($project_revisions as $rev) {
                                        if (isset($rev->revision_type) && strtolower($rev->revision_type) == 'sfc_efc_psc_revised'):
                                            $hasSfcRevision = true;
                                    ?>
                                        <tr>
                                            <td>v<?= htmlspecialchars($rev->revision_number ?? ''); ?></td>
                                            <td><?= ucfirst(htmlspecialchars($rev->revision_type ?? '')); ?></td>
                                            <td>
                                                <?= !empty($rev->sanction_date) ? date('d-m-Y', strtotime($rev->sanction_date)) : '-'; ?>
                                            </td>
                                            <td>
                                                <?php if (!empty($rev->amount) && is_numeric($rev->amount)) { ?>
                                                    ₹<?= number_format((float)$rev->amount, 2); ?>
                                                <?php } else { echo '-'; } ?>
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

                                    if (!$hasSfcRevision):
                                    ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">No revision history found.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php }; ?>
        </div>
          <!-- Completed Remark -->
                <div id="sfc_completed_remark_box" class="mt-2" style="display:none;">
                    <label class="form-label">Completed Remark</label>
                    <textarea name="sfc_completed_remark" class="form-control" rows="2" placeholder="Remark"><?= $sfcCompletedRemark ?></textarea>
                    <span class="text-danger" id="err_sfc_completed_remark"></span>
                </div>

                <!-- Pending Remark -->
                <div id="sfc_pending_remark_box" class="mt-2" style="display:none;">
                    <label class="form-label">Pending Remark</label>
                    <textarea name="sfc_pending_remark" class="form-control" rows="2" placeholder="Remark"><?= $sfcPendingRemark ?></textarea>
                    <span class="text-danger" id="err_sfc_pending_remark"></span>
                </div>

                <!-- Not Required Remark -->
                <div id="sfc_not_required_remark_box" class="mt-2" style="display:none;">
                    <label class="form-label">Not Required Remark</label>
                    <textarea name="sfc_not_required_remark" class="form-control" rows="2" placeholder="Remark"><?= $sfcNotRequiredRemark ?></textarea>
                    <span class="text-danger" id="err_sfc_not_required_remark"></span>
                </div>
    </div>

    
</div>