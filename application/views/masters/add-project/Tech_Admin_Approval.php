<div class="card-body">



<?php
// Prefill (edit mode) — $projectInputRemark object me fields honi chahiye
$tsCompletedRemark   = (isset($projectInputRemark)  && !empty($projectInputRemark->technical_sanction_completed_remark))
    ? htmlspecialchars($projectInputRemark->technical_sanction_completed_remark ?? '')
    : '';

$tsPendingRemark     = (isset($project)  && !empty($projectInputRemark->technical_sanction_pending_remark))
    ? htmlspecialchars($projectInputRemark->technical_sanction_pending_remark ?? '')
    : '';

$tsNotReqRemark      = (isset($project)  && !empty($projectInputRemark->technical_sanction_not_required_remark))
    ? htmlspecialchars($projectInputRemark->technical_sanction_not_required_remark ?? '')
    : '';
?>
    <div class="row">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="" class="form-label"><?= $this->lang->line('technical_sanction') ?></label>
                <div class="btn-toolbar d-flex justify-content-end">
                <button type="button"
                        class="btn btn-sm btn-primary btn_add_revision"
                        data-revision-type="technical"
                        data-project-id="<?php if (isset($project) && !empty($project->project_id)) echo $project->project_id ?? ''; ?>">
                    <i class="fa fa-plus"></i> Add Revised <?= $this->lang->line('technical_sanction') ?>
                </button>
            </div>
                <div class="custom-radio-btn">
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="mantri11" name="technical_sanction" value="1" class="custom-control-input" <?php if (isset($project) && $project->technical_sanction == 1) echo "checked";  ?>>
                        <label class="custom-control-label" for="mantri11"><?= $this->lang->line('completed') ?></label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="mantri22" name="technical_sanction" value="2" class="custom-control-input" <?php if (isset($project) && $project->technical_sanction == 2) echo "checked";  ?>>
                        <label class="custom-control-label" for="mantri22"><?= $this->lang->line('pending') ?></label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="mantri33" name="technical_sanction" value="3" class="custom-control-input" <?php if (isset($project) && $project->technical_sanction == 3) echo "checked";  ?>>
                        <label class="custom-control-label" for="mantri33"><?= $this->lang->line('not_required') ?></label>
                    </div>
                </div>
                <span class="text-danger" id="err_technical_sanction"></span>
            </div>
         
        </div>
    </div>
     <?php 
                $is_revised_technical = false;
                if (!empty($projectAmountRevisionList) && is_array($projectAmountRevisionList)) {
                    foreach ($projectAmountRevisionList as $revision) {
                        if (isset($revision->revision_type) && $revision->revision_type == 'technical') {
                            $is_revised_technical = true;
                            break;
                        }
                    }
                }
                ?>
            <?php if ($is_revised_technical): ?>
                    <div class="row">
                            <div class="text-warning mb-1" style="font-size: 12px; font-weight: bold;">
                                <i class="fa fa-info-circle"></i> This is a revised technical amount.
                            </div>
                    </div>
            <?php endif; ?>
    <div class="show-on-radio bg-cs-light">
        <div class="row">
            <div class="col-md-4 technical_sanction_div" style="<?php if (@$project->technical_sanction != 1) {
                                                                    echo 'display:none;';
                                                                } ?>">
                <div class="form-group">
                    <label for="" class="form-label"><?= $this->lang->line('technical_sanction_date') ?></label>
                    <div class="input-daterange input-group position-relative" data-provide="datepicker">
                        <input type="text" class="form-control text-left" placeholder="<?= $this->lang->line('technical_sanction_date') ?>" name="technical_sanction_date" id="technical_sanction_date" value="<?php if (!empty($project) && ($project->technical_sanction_date != NULL)) echo date('d-m-Y', strtotime($project->technical_sanction_date)); ?>" readonly>
                        <span class="fa fa-calendar"></span>
                    </div>
                    <span id="err_technical_sanction_date" class="text-danger"></span>
                </div>
            </div>
            <div class="col-md-4 technical_sanction_div" style="<?php if (@$project->technical_sanction != 1) {
                                                                    echo 'display:none;';
                                                                } ?>">
                <div class="form-group">
                    <label for="" class="form-label"><?= $this->lang->line('technical_sanction_amount') ?></label>
                    
                    <div class="widget-input-field-wrapper inr-text input-field-property">
                    <span class="input-field-icon">
                        <i class="mdi mdi-currency-inr"></i>
                    </span>
                    <input type="text" class="form-control cost-sync-project-tech-sen-cost"onpaste="return false;" oncopy="return false;" ondrop="return false;"  onkeypress="onlynumeric(event)" id="technical_sanction_amount" placeholder="<?= $this->lang->line('technical_sanction_amount') ?>" name="technical_sanction_amount" class="form-control"
                        value="<?php if (isset($project) && !empty($project->technical_sanction_amount)) echo $project->technical_sanction_amount ?? ''; ?>" />
                    <span class="amount-count">
                         <?= (!empty($project->technical_sanction_amount)) ? convertToReadableFormatDataNumericSmall($project->technical_sanction_amount) : '' ?>
                    </span>
                </div>
                <span class="amount-text-info">
                    <?= (!empty($project->technical_sanction_amount)) ? numberToIndianWords($project->technical_sanction_amount) : '' ?>
                </span> 

                    <span id="err_technical_sanction_amount" class="text-danger"></span>
                </div>
            </div>
            <div class="col-md-4 technical_sanction_div" style="<?php if (@$project->technical_sanction != 1) {
                                                                    echo 'display:none;';
                                                                } ?>">
                <div class="form-group">
                    <label for="taskname" class="docUploadResponse form-label"><?= $this->lang->line('upload_document') ?></label>
                    <div class="d-flex" style="gap:10px;">
                        <div class=" input-group inputDropifyResponse">
                            <div
                                class="image-upload text-left uploadDocDropify">
                                <label for="project_document"> </label>
                                <input class="dropify" type="file" id="technical_doc" name="technical_doc" data-fieldname="technical_doc_arr" multiple="multiple" accept=".pdf,.docx,.jpg,.jpeg,.png">
                            </div>
                            <span class="ml-1 mt-3 onlyjpg"> <?= $this->lang->line('upload_note') ?> </span>

                        </div>
                        <ul id="technical_doc_arr" class="new_listing d-flex p-0">
                            <?php
                            if (!empty($pro_doc_list)) {
                                foreach ($pro_doc_list as $docVal) {
                                    if ($docVal->doc_field_value != '' && $docVal->doc_field_name == 'technical_doc_arr') {
                                        $fileInfo = pathinfo($docVal->doc_field_value);
                                        $fileExtension = @$fileInfo['extension'];
                            ?>
                                        <li class=" p-0 bg-transparent border-0">
                                            <input type="hidden" name="technical_doc_arr[]" value="<?php echo $docVal->doc_field_value; ?>">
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
                                                    <i class="fa fa-close close_crosssa" id="removeRelevantDoc" data-uniqueDocId="<?php echo $docVal->doc_id; ?>" data-fieldname="technical_doc_arr" style="display: block;"></i>
                                                </div>
                                            </div>
                                        </li>
                            <?php }
                                }
                            } ?>
                        </ul>
                    </div>
                    <span id="err_technical_doc" class="text-danger"></span>
                </div>
            </div>
             <?php if ($is_revised_technical){?>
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
                                        <th>Remark</th>
                                        <th>Document</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($project_revisions as $rev) { 
                                        if (isset($rev->revision_type) && strtolower($rev->revision_type) == 'technical'): 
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
        
         <!-- Completed Remark -->
      <div id="ts_completed_remark_box" class="mt-2" style="display:none;">
        <label class="form-label">Completed Remark</label>
        <textarea name="technical_sanction_completed_remark"
                  class="form-control" rows="2" placeholder="Remark"><?= $tsCompletedRemark ?></textarea>
        <span class="text-danger" id="err_technical_sanction_completed_remark"></span>
      </div>

      <!-- Pending Remark -->
      <div id="ts_pending_remark_box" class="mt-2" style="display:none;">
        <label class="form-label">Pending Remark</label>
        <textarea name="technical_sanction_pending_remark"
                  class="form-control" rows="2" placeholder="Remark"><?= $tsPendingRemark ?></textarea>
        <span class="text-danger" id="err_technical_sanction_pending_remark"></span>
      </div>

      <!-- Not Required Remark -->
      <div id="ts_not_required_remark_box" class="mt-2" style="display:none;">
        <label class="form-label">Not Required Remark</label>
        <textarea name="technical_sanction_not_required_remark"
                  class="form-control" rows="2" placeholder="Remark"><?= $tsNotReqRemark ?></textarea>
        <span class="text-danger" id="err_technical_sanction_not_required_remark"></span>
      </div>
    </div>
<?php
$adminCompletedRemark = (isset($projectInputRemark)  && !empty($projectInputRemark->administrative_sanction_completed_remark))
    ? htmlspecialchars($projectInputRemark->administrative_sanction_completed_remark ?? '')
    : '';

$adminPendingRemark = (isset($projectInputRemark)  && !empty($projectInputRemark->administrative_sanction_pending_remark))
    ? htmlspecialchars($projectInputRemark->administrative_sanction_pending_remark ?? '')
    : '';

$adminNotReqRemark = (isset($projectInputRemark)  && !empty($projectInputRemark->administrative_sanction_not_required_remark))
    ? htmlspecialchars($projectInputRemark->administrative_sanction_not_required_remark ?? '')
    : '';
?>

     <div class="row">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="" class="form-label"><?= $this->lang->line('administrative_sanction') ?></label>
                 <div class="btn-toolbar d-flex justify-content-end">
                <button type="button"
                        class="btn btn-sm btn-primary btn_add_revision"
                        data-revision-type="administrative"
                        data-project-id="<?php if (isset($project) && !empty($project->project_id)) echo $project->project_id ?? ''; ?>">
                    <i class="fa fa-plus"></i> Add Revised <?= $this->lang->line('administrative_sanction') ?>
                </button>
            </div>

             <?php 
                $is_revised_administrative = false;
                if (!empty($projectAmountRevisionList) && is_array($projectAmountRevisionList)) {
                    foreach ($projectAmountRevisionList as $revision) {
                        if (isset($revision->revision_type) && $revision->revision_type == 'administrative') {
                            $is_revised_administrative = true;
                            break;
                        }
                    }
                }
                ?>
            <?php if ($is_revised_administrative): ?>
                    <div class="row">
                            <div class="text-warning mb-1" style="font-size: 12px; font-weight: bold;">
                                <i class="fa fa-info-circle"></i> This is a revised administrative amount.
                            </div>
                    </div>
            <?php endif; ?>
                <div class="custom-radio-btn">
                    <div class="custom-control custom-radio custom-control-inline">
                          <input type="radio" id="administrative_sanction1" name="administrative_sanction" value="1" class="custom-control-input" <?php if (isset($project) && $project->administrative_sanction == 1) echo "checked";  ?>>
                        <label class="custom-control-label" for="administrative_sanction1"><?= $this->lang->line('completed') ?></label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                         <input type="radio" id="administrative_sanction2" name="administrative_sanction" value="2" class="custom-control-input" <?php if (isset($project) && $project->administrative_sanction == 2) echo "checked";  ?>>
                        <label class="custom-control-label" for="administrative_sanction2"><?= $this->lang->line('pending') ?></label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                           <input type="radio" id="administrative_sanction3" name="administrative_sanction" value="3" class="custom-control-input" <?php if (isset($project) && $project->administrative_sanction == 3) echo "checked";  ?>>
                        <label class="custom-control-label" for="administrative_sanction3"><?= $this->lang->line('not_required') ?></label>
                    </div>
                </div>
                <span class="text-danger" id="err_administrative_sanction"></span>
            </div>
              
        </div>
    </div>
<div class="show-on-radio bg-cs-light administrative_sanction_div" style="<?php if (@$project->administrative_sanction != 1) {
                                                                        echo 'display:none;';
                                                                    } ?>">
    <div class="row"> 
        <div class="col-md-4 administrative_sanction_div" style="<?php if (@$project->administrative_sanction != 1) {
                                                                        echo 'display:none;';
                                                                    } ?>">
            <div class="form-group">
                <label for="" class="form-label"><?= $this->lang->line('administrative_sanction_date') ?></label>
                <div class="input-daterange input-group position-relative" data-provide="datepicker">
                    <input type="text" name="administrative_sanction_date" id="administrative_sanction_date" class="form-control text-left" value="<?php if (!empty($project) && ($project->administrative_sanction_date != NULL)) echo date('d-m-Y', strtotime($project->administrative_sanction_date)); ?>"
                        placeholder="<?= $this->lang->line('administrative_sanction_date') ?>">
                    <span class="fa fa-calendar"></span>
                </div>
                <span id="err_administrative_sanction_date" class="text-danger"></span>
            </div>
        </div>
        <div class="col-md-4 administrative_sanction_div" style="<?php if (@$project->administrative_sanction != 1) {
                                                                        echo 'display:none;';
                                                                    } ?>">
            <div class="form-group">
                <label for="" class="form-label"><?= $this->lang->line('administrative_sanction_amount') ?></label>
                <div class="widget-input-field-wrapper inr-text input-field-property">
                    <span class="input-field-icon">
                        <i class="mdi mdi-currency-inr"></i>
                    </span>
                    <input type="text" class="form-control cost-sync-project-admini-sen-cost"onpaste="return false;" oncopy="return false;" ondrop="return false;"  onkeypress="onlynumeric(event)" id="administrative_sanction_amount" placeholder="<?= $this->lang->line('administrative_sanction_amount') ?>" name="administrative_sanction_amount" class="form-control"
                        value="<?php if (isset($project) && !empty($project->administrative_sanction_amount)) echo $project->administrative_sanction_amount ?? ''; ?>" />
                    <span class="amount-count">
                         <?= (!empty($project->administrative_sanction_amount)) ? convertToReadableFormatDataNumericSmall($project->administrative_sanction_amount) : '' ?>
                    </span>
                </div>
                <span class="amount-text-info">
                    <?= (!empty($project->administrative_sanction_amount)) ? numberToIndianWords($project->administrative_sanction_amount) : '' ?>
                </span> 
                <span id="err_administrative_sanction_amount" class="text-danger"></span>
            </div>
        </div>
        <div class="col-md-4 administrative_sanction_div" style="<?php if (@$project->administrative_sanction != 1) {
                                                                        echo 'display:none;';
                                                                    } ?>">
            <div class="form-group">
                <label for="taskname" class="docUploadResponse form-label"><?= $this->lang->line('upload_document') ?></label>
                <div class="d-flex" style="gap:10px;">
                    <div class=" input-group inputDropifyResponse">
                        <div
                            class="image-upload text-left uploadDocDropify">
                            <label for="project_document"> </label>
                            <input class="dropify" type="file" id="administrative_doc" name="administrative_doc" data-fieldname="administrative_doc_arr" multiple="multiple" accept=".pdf,.docx,.jpg,.jpeg,.png">
                        </div>
                        <span class="ml-1 mt-3 onlyjpg"> <?= $this->lang->line('upload_note') ?></span>

                    </div>
                    <ul id="administrative_doc_arr" class="new_listing d-flex p-0">
                        <?php
                        if (!empty($pro_doc_list)) {
                            foreach ($pro_doc_list as $docVal) {
                                if ($docVal->doc_field_value != '' && $docVal->doc_field_name == 'administrative_doc_arr') {
                                    $fileInfo = pathinfo($docVal->doc_field_value);
                                    $fileExtension = @$fileInfo['extension'];
                        ?>
                                    <li class=" p-0 bg-transparent border-0">
                                        <input type="hidden" name="administrative_doc_arr[]" value="<?php echo $docVal->doc_field_value; ?>">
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
                                                <i class="fa fa-close close_crosssa" id="removeRelevantDoc" data-uniqueDocId="<?php echo $docVal->doc_id; ?>" data-fieldname="administrative_doc_arr" style="display: block;"></i>
                                            </div>
                                        </div>
                                    </li>
                        <?php }
                            }
                        } ?>
                    </ul>
                </div>
                <span id="err_administrative_doc" class="text-danger"></span>
            </div>
        </div>
    </div>

     <?php if ($is_revised_administrative){?>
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
                                        <th>Remark</th>
                                        <th>Document</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($project_revisions as $rev) { 
                                        if (isset($rev->revision_type) && strtolower($rev->revision_type) == 'administrative'): 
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
 <!-- Completed Remark -->
                <div id="admin_completed_remark_box" class="mt-2" style="display:none;">
                <label class="form-label">Completed Remark</label>
                <textarea name="administrative_sanction_completed_remark" class="form-control" rows="2" placeholder="Remark"><?= $adminCompletedRemark ?></textarea>
                <span class="text-danger" id="err_admin_completed_remark"></span>
                </div>

                <!-- Pending Remark -->
                <div id="admin_pending_remark_box" class="mt-2" style="display:none;">
                <label class="form-label">Pending Remark</label>
                <textarea name="administrative_sanction_pending_remark" class="form-control" rows="2" placeholder="Remark"><?= $adminPendingRemark ?></textarea>
                <span class="text-danger" id="err_admin_pending_remark"></span>
                </div>

                <!-- Not Required Remark -->
                <div id="admin_not_required_remark_box" class="mt-2" style="display:none;">
                <label class="form-label">Not Required Remark</label>
                <textarea name="administrative_sanction_not_required_remark" class="form-control" rows="2" placeholder="Remark"><?= $adminNotReqRemark ?></textarea>
                <span class="text-danger" id="err_admin_not_required_remark"></span>
                </div>
</div>