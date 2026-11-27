<?php
// $adminFlag = userPermission('tts_admin');
$adminFlag = userPermission('add_project');
$adminFlagUpdated = userPermission('update_project');
// echo "ss->".$adminFlag;die;
$readonly = '';
$readonlyVal = '';
$basicDisabled = '';
if ((isset($adminFlag) && $adminFlag != 1) || (isset($adminFlagUpdated) && $adminFlagUpdated != 1)) {
    $readonly = "basicInformationReadOnly"; //basicInformationReadOnly
    $readonlyVal = 'readonly'; //readonly
    $basicDisabled = 'basicInformationDisabledOnly';
}

$InputaccessMenu = userPermissionAllMenue();
?>


<div class="card-body">

    <div class="row">
        <div class="col-lg-12 col-sm-12">
            <div class="form-group">
                <label class="form-label" for=" "> <?= $this->lang->line('project_name') ?><sup class="text-danger">*</sup></label>
                <div class="inputFields">
                    <input id="project_title" name="project_title"
                        type="text" class="form-control <?= $readonly; ?>"
                        placeholder="<?= $this->lang->line('project_name') ?>"
                        onkeyup="leftTrim(this)"
                        value="<?php if (isset($project) && !empty($project)) echo $project->project_title; ?>">
                    <span id="error_project_title"
                        class="text-danger"></span>
                </div>
            </div>
            <!-- ./form-group -->
        </div>

        <div class="col-lg-12 col-sm-12 d-none">
            <div class="form-group">
                <label class="form-label" for=" "> Project Name Hindi<sup class="text-danger">*</sup></label>
                <div class="inputFields">
                    <input id="project_title_hi" name="project_title_hi"
                        type="text" class="form-control <?= $readonly; ?>"
                        placeholder="Project Name Hindi"
                        onkeyup="leftTrim(this)"
                        value="<?php if (isset($project) && !empty($project)) echo $project->project_title_hi; ?>">
                    <span id="error_project_title_hi"
                        class="text-danger"></span>
                </div>
            </div>
            <!-- ./form-group -->
        </div>
        <!-- ./col -->
        <div class="col-lg-12 col-sm-12">
            <div class="form-group">
                <label class="form-label" for=" "> <?= $this->lang->line('project_details') ?></label>
                <div class="inputFields">
                    <textarea id="project_details"
                        name="project_details"
                        class="form-control <?= $readonly; ?>"
                        placeholder="<?= $this->lang->line('project_details') ?>"
                        onkeyup="leftTrim(this)"
                        rows="4"><?= isset($project) && !empty($project) ? htmlspecialchars($project->project_details) : '' ?></textarea>
                    <span id="error_project_title" class="text-danger"></span>
                </div>
            </div>
            <!-- ./form-group -->
        </div>
        <!-- ./col -->

        <div class="col-lg-4 col-sm-6 col-12">
            <div class="form-group">
                <label class="form-label" for=" "><?= $this->lang->line('project_code') ?></label>
                <div class="inputFields">
                    <input id="project_code" name="project_code"
                        type="text" class="form-control <?= $readonly; ?>"
                        placeholder="<?= $this->lang->line('project_code') ?>"
                        onkeyup="leftTrim(this)"
                        value="<?php if (isset($project) && !empty($project)) echo $project->project_code; ?>">
                    <span id="error_project_code"
                        class="text-danger"></span>
                </div>
            </div>
            <!-- ./form-group -->
        </div>
        <!-- ./col -->
        <div class="col-lg-4 col-sm-6 col-12">
            <div class="form-group">
                <label class="form-label" for=" "><?= $this->lang->line('project_category') ?><sup class="text-danger">*</sup></label>
                <div class="inputFields">
                    <select class="form-control <?= $readonly; ?>"
                        name="project_category_id" id="project_category_id">
                        <option value="">--<?= $this->lang->line('project_category') ?>--</option>
                        <?php if ($projectCategory) {
                            foreach ($projectCategory as $categoryVal) { ?>
                                <option
                                    value="<?php echo $categoryVal->project_category_id; ?>"
                                    <?php if (!empty($project) && ($project->project_category_id == $categoryVal->project_category_id)) {
                                        echo 'selected';
                                    } ?>>
                                    <?php echo $categoryVal->category_name; ?></option>
                        <?php }
                        } ?>
                    </select>
                    <span id="error_project_category_id"
                        class="text-danger"></span>
                </div>
            </div>
            <!-- ./form-group -->
        </div>
        <!-- ./col -->
        <div class="col-lg-4 col-sm-6 col-12">
            <div class="form-group">
                <label class="form-label" for=" "><?= $this->lang->line('lead_department') ?><sup class="text-danger">*</sup></label>
                <div class="inputFields">
                    <select class="departmentDropdown form-control <?= $readonly; ?>"
                        name="project_department_id"
                        id="project_department_id">
                        <option value="">--<?= $this->lang->line('lead_department') ?>--</option>
                        <?php if ($departmentList) {
                            foreach ($departmentList as $dptVal) { ?>
                                <option
                                    value="<?php echo $dptVal->agency_id; ?>"
                                    <?php if (!empty($project) && ($project->project_department_id == $dptVal->agency_id)) {
                                        echo 'selected';
                                    } ?>>
                                    <?php echo $dptVal->agency_name; ?></option>
                        <?php }
                        } ?>
                    </select>
                </div>
                <span id="error_project_department_id"
                    class="text-danger"></span>
            </div>
            <!-- ./form-group -->
        </div>
        <!-- ./col -->
        <div class="col-lg-4 col-sm-6 col-12">
            <div class="form-group">
                <label class="form-label" for=" "><?= $this->lang->line('project_districts') ?></label>
                <div class="inputFields">
                    <div class="partner-name multiple-selection-dropdown">
                        <select
                            class="js-select2 form-control <?= $readonly; ?>"
                            name="project_districts_id[]" id="project_districts_id" placeholder="Select Districts"
                            multiple="multiple">
                            <option value="">--<?= $this->lang->line('project_districts') ?>--</option>
                            <?php if (isset($districts) && !empty($districts)) {
                                foreach ($districts as $districtsData) { ?>
                                    <option value="<?= $districtsData->id; ?>"

                                        <?php
                                        if (!empty($project->project_districts_id)) {
                                            $selectedDistricts = explode(',', $project->project_districts_id);
                                            foreach ($selectedDistricts as $key => $value) {
                                                if ($districtsData->id == $value)
                                                    echo 'selected';
                                            }
                                        }
                                        ?>>
                                        <?= $districtsData->district_name; ?></option>
                                    </option><?php }
                                        } ?>
                        </select>
                        <span id="error_project_districts_id"
                            class="text-danger"></span>
                    </div>
                </div>
            </div>
            <!-- ./form-group -->
        </div>
        <!-- ./col -->
        <div class="col-lg-4 col-sm-6 col-12">
            <div class="form-group">
                <label class="form-label" for=" " class=" partner-label"><?= $this->lang->line('executing_agency') ?><sup class="text-danger">*</sup></label>
                <div class="inputFields">
                    <div class="partner-name">
                        <select
                            class="form-control <?= $readonly; ?>"
                            name="executing_agency_id" id="executing_agency_id"
                            placeholder="<?= $this->lang->line('executing_agency') ?>">
                            <option value="">--<?= $this->lang->line('executing_agency') ?>--</option>
                            <?php if (isset($agencies) && !empty($agencies)) {
                                foreach ($agencies as $agency) { ?>
                                    <option value="<?= $agency->agency_id; ?>"
                                        <?php if (!empty($project) && ($project->executing_agency_id == $agency->agency_id)) {
                                            echo 'selected';
                                        } ?>><?= $agency->agency_name; ?></option>
                                    </option><?php }
                                        } ?>
                        </select>
                        <span id="error_executing_agency_id"
                            class="text-danger"></span>
                    </div>
                </div>
            </div>
            <!-- ./form-group -->
        </div>
        <!-- ./col -->
        <div class="col-lg-4 col-sm-6 col-12">
            <div class="form-group">
                <label class="form-label" for=" " class=" partner-label"><?= $this->lang->line('stakeholder_department') ?></label>
                <div class="inputFields">
                    <div class="partner-name multiple-selection-dropdown">
                        <div class="input-group">
                            <select
                                class="js-select2 form-control Partner_Name <?= $readonly; ?>"
                                name="agency_id[]" id="agency_id"
                                placeholder="<?= $this->lang->line('stakeholder_department') ?>"
                                <?= $adminFlag == 1 ? '' : 'disabled'; ?>
                                multiple="multiple">
                                <?php if (isset($agencies) && !empty($agencies)) {
                                    foreach ($agencies as $agency) { ?>
                                        <option
                                            data-id="<?= $agency->agency_id; ?>"
                                            value="<?= $agency->agency_id; ?>"
                                            <?php
                                            if (!empty($selected_agencies)) {
                                                foreach ($selected_agencies as $key => $value) {
                                                    if ($agency->agency_id == $value->agency_id)
                                                        echo 'selected';
                                                }
                                            }
                                            ?>>
                                            <?= $agency->agency_name; ?>
                                        </option><?php }
                                            } ?>
                            </select>
                            <span id="error_agency_id"
                                class="text-danger"></span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ./form-group -->
        </div>
        <!-- ./col -->
        <div class="col-lg-4 col-sm-6 col-12">
            <div class="form-group projectTypeKmbh">
              <label class="form-label"><?= $this->lang->line('project_type') ?></label>

                <div class="inputFields">
                    <div class="input-group">
                       <select name="project_basic_type" id="project_basic_type" class="form-control">
                         <option value="">Select Project Type</option>
                         <?php if (!empty($ProjectBasicType)) {
                                    foreach ($ProjectBasicType as $type) { ?>

                                        <option value="<?= $type->id ?>"
                                            <?php
                                            if (isset($project) && $project->project_basic_type == $type->id) {
                                                echo "selected";
                                            }
                                            ?>>
                                            <?= $type->type_name ?>
                                        </option>

                                <?php }
                                } ?>
                         </select>
                    </div>
                    <span id="error_is_kumbh" class="text-danger"></span>
                </div>
            </div>
            <!-- ./form-group -->
        </div>

         <div class="col-lg-4 col-sm-6 col-12">
            <div class="form-group projectTypeKmbh">
              <label class="form-label"><?= $this->lang->line('project_area_type') ?></label>

                <div class="inputFields">
                    <div class="input-group">
                       <select name="project_area_type" id="project_area_type" class="form-control">
                            <option value="">Select Project Area Type</option>
                            <option value="SEZ"
                                <?php if (isset($project) && $project->project_area_type == 'SEZ') echo 'selected'; ?>>
                                SEZ
                            </option>
                            <option value="DTA"
                                <?php if (isset($project) && $project->project_area_type == 'DTA') echo 'selected'; ?>>
                                DTA
                            </option>
                            <option value="SEZ &amp; DTA"
                                <?php if (isset($project) && $project->project_area_type == 'SEZ & DTA') echo 'selected'; ?>>
                                SEZ & DTA
                            </option>
                        </select>
                    </div>
                    <span id="error_project_area_type" class="text-danger"></span>
                </div>
            </div>
            <!-- ./form-group -->
        </div>
        <!-- ./col -->
        <div class="col-lg-4 col-sm-6 col-12 <?= (isset($project) && in_array($project->project_area_type, array('SEZ', 'Both', 'SEZ & DTA'), true)) ? '' : 'd-none'; ?>" id="project_sub_area_type_group">
            <div class="form-group projectTypeKmbh">
                <label class="form-label" for="project_sub_area_type"><?= $this->lang->line('project_sub_area_type') ?></label>
                <div class="inputFields">
                    <div class="input-group">
                        <select name="project_sub_area_type" id="project_sub_area_type" class="form-control">
                            <option value="">Select Sub Area Type</option>
                            <option value="Processing"
                                <?php if (isset($project) && $project->project_sub_area_type == 'Processing') echo 'selected'; ?>>
                                Processing
                            </option>
                            <option value="Non Processing"
                                <?php if (isset($project) && in_array($project->project_sub_area_type, array('Non-Processing', 'Non Processing'), true)) echo 'selected'; ?>>
                                Non Processing
                            </option>
                            <option value="Processing &amp; Non Processing"
                                <?php if (isset($project) && in_array($project->project_sub_area_type, array('Both', 'SEZ & DTA', 'Processing & Non Processing'), true)) echo 'selected'; ?>>
                                Processing &amp; Non Processing
                            </option>
                        </select>
                    </div>
                    <span id="error_project_sub_area_type" class="text-danger"></span>
                </div>
            </div>
        </div>
        <!-- ./col -->
        <?php  if ((!empty($InputaccessMenu)) && $InputaccessMenu->project_is_critical_input == 1) { ?>
        <div class="col-lg-4 col-sm-6 col-12">
            <div class="form-group projectTypeKmbh">
                <label class="form-label"><?= $this->lang->line('critical_project') ?></label>
                <div class="inputFields">
                    <div class="input-group">

                        <select name="is_critical_project" id="is_critical_project" class="form-control <?= $basicDisabled; ?>">

                            <option value="">Select</option>
                            <option value="1" <?php if (isset($project) && $project->is_critical_project == 1) echo "selected"; ?>>
                                <?= $this->lang->line('yes') ?>
                            </option>
                            <option value="0"  <?php if (isset($project) && $project->is_critical_project == 0) echo "selected"; ?>>
                                <?= $this->lang->line('no') ?>
                            </option>
                        </select>
                        <span id="error_is_critical_project" class="text-danger"></span>
                    </div>
                </div>

                <?php
                $yesRemark = (isset($project) && $project->is_critical_project == 1 && !empty($projectInputRemark))
                    ? htmlspecialchars($projectInputRemark->is_critical_yes_remark ?? '')
                    : '';

                $noRemark = (isset($project) && $project->is_critical_project == 0 && !empty($projectInputRemark))
                    ? htmlspecialchars($projectInputRemark->is_critical_no_remark ?? '')
                    : '';
                ?>

                <!-- Yes Remark Box -->
                <div id="is_critical_yes_remark_box" class="mt-2" style="display:none;">
                    <label class="form-label">Yes Remark</label>
                    <textarea name="is_critical_yes_remark" id="is_critical_yes_remark" class="form-control" rows="2" placeholder="Remark"><?= $yesRemark ?></textarea>
                    <span id="error_yes_remark" class="text-danger"></span>
                </div>

                <!-- No Remark Box -->
                <div id="is_critical_no_remark_box" class="mt-2" style="display:none;">
                    <label class="form-label">No Remark</label>
                    <textarea name="is_critical_no_remark" id="is_critical_no_remark" class="form-control" rows="2" placeholder="Remark"><?= $noRemark ?></textarea>
                    <span id="error_no_remark" class="text-danger"></span>
                </div>
            </div>
        </div>
        <?php } ?>

        <!-- ./col -->
        <?php  if ((!empty($InputaccessMenu)) && $InputaccessMenu->project_is_critical_input == 1) { ?>
        <div class="col-lg-4 col-sm-6 col-12">
            <div class="form-group projectTypeKmbh">
                <label class="form-label"><?= $this->lang->line('vibrant_gujarat_project') ?></label>
                <div class="inputFields">
                    <div class="input-group">
                        <select name="is_vibrant_gujarat" id="is_vibrant_gujarat" class="form-control <?= $basicDisabled; ?>">
                            <option value="">Select</option>
                            <option value="1" <?php if (isset($project) && $project->is_vibrant_gujarat == 1) echo "selected"; ?>>
                                <?= $this->lang->line('yes') ?>
                            </option>
                            <option value="0" <?php if (isset($project) && isset($project->is_vibrant_gujarat) && $project->is_vibrant_gujarat == 0) echo "selected"; ?>>
                                <?= $this->lang->line('no') ?>
                            </option>
                        </select>
                        <span id="error_is_vibrant_gujarat" class="text-danger"></span>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>

        <!-- ./col -->
        <div class="col-lg-4 col-sm-6 col-12">
            <div class="form-group projectTypeKmbh">
                <label class="form-label"><?= $this->lang->line('project_approval_status') ?></label>
                <div class="inputFields">
                        <div class="input-group">

                            <select name="project_approval_status"
                                    id="project_approval_status"
                                    class="form-control <?= $basicDisabled; ?>">

                                <option value="">Select</option>

                                <option value="2"
                                    <?php if (isset($project) && $project->project_approval_status == 2) echo "selected"; ?>>
                                    <?= $this->lang->line('proposed') ?>
                                </option>

                                <option value="1"
                                    <?php if (isset($project) && $project->project_approval_status == 1) echo "selected"; ?>>
                                    <?= $this->lang->line('sanctioned') ?>
                                </option>

                            </select>

                            <span id="error_project_approval_status" class="text-danger"></span>

                        </div>
                    </div>
            </div>
            <!-- ./form-group -->
        </div>
        <!-- ./col -->
        <div class="col-lg-4 col-sm-6 col-12" id="tentative_cost_container">
            <div class="form-group">
                <label class="form-label" for="proposed_tentative_cost"><?= $this->lang->line('proposed_tentative_cost') ?></label>
                <div class="widget-input-field-wrapper inr-text input-field-property">
                    <span class="input-field-icon">
                        <i class="mdi mdi-currency-inr"></i>
                    </span>
                    <input type="text" class="form-control cost-sync-project-tentitive-cost"onpaste="return false;" oncopy="return false;" ondrop="return false;"  onkeypress="onlynumeric(event)" id="proposed_tentative_cost" placeholder="<?= $this->lang->line('proposed_tentative_cost') ?>" name="proposed_tentative_cost" class="form-control"
                        value="<?php if (isset($project) && !empty($project->proposed_tentative_cost)) echo $project->proposed_tentative_cost ?? ''; ?>" />
                    <span class="amount-count">
                         <?= (!empty($project->proposed_tentative_cost)) ? convertToReadableFormatDataNumericSmall($project->proposed_tentative_cost) : '' ?>
                    </span>
                </div>
                <span class="amount-text-info">
                    <?= (!empty($project->proposed_tentative_cost)) ? numberToIndianWords($project->proposed_tentative_cost) : '' ?>
                </span>            
            </div>
            <!-- ./form-group -->
            
        </div>
        <!-- ./col -->
        <div class="col-lg-4 col-sm-6 col-12 d-none">
            <div class="form-group">
                <label class="form-label"> <?= $this->lang->line('status') ?></label>
                <div class="input-group">
                    <div class="switch-field switch-btn">
                        <input type="radio" id="active" class="<?= $basicDisabled; ?>"
                            name="project_status" id="active" value="1"
                            checked
                            <?php if (isset($project) && $project->project_status == 1) echo "checked";  ?> />
                        <label for="active"><?= $this->lang->line('active') ?></label>
                        <input type="radio" id="inactive" class="<?= $basicDisabled; ?>"
                            name="project_status" value="0"
                            <?php if (isset($project) && $project->project_status == 0) echo "checked";  ?> />
                        <label for="inactive"><?= $this->lang->line('inactive') ?></label>
                    </div>
                </div>
                <span id="error_project_status"
                    class="text-danger"></span>
            </div>
            <!-- ./form-group -->
        </div>
        <!-- ./col -->
        



    </div>


    

<div class="basic-info-profile">
    <div class="custom_scrollbar height_350 mb-3">
        <ul class="picture__list__view ">
            <?php if (isset($projectProfilePhoto_data) && count($projectProfilePhoto_data) > 0) {
                $cnt = 0;
                foreach ($projectProfilePhoto_data as $projectPhotoData) {
                    $cnt++; ?>
                    <li>

                        <?php
                        $fileName = $projectPhotoData->photo_path;
                        $fileUrl = base_url('uploads/location_document/' . $fileName);
                        ?>

                        <?php if ($fileName) { ?>
                            <!-- Show image with lightbox -->
                            <a class="picture__preview stretched-link" href="<?= $fileUrl; ?>" data-lightbox="project-photos">
                                <img src="<?= $fileUrl; ?>" class="img-fluid" />

                            </a>

                            <a href="javascript:void(0);" data-rowid="<?php echo $projectPhotoData->id; ?>" title="Remove" class="remove__btn deleteProjectProfilePhotoRow"><i class="fas fa-trash"></i></a>
                    </li>
        <?php }
                    }
                } ?>
        </ul>
    </div>
</div>

<div class="card shadow-none rounded-4 p-0 simastha-card bg-cs-light">
    <div class="card-body p-2 ">
        <div class="accordion filter-accordian dark-accordian-title" id="accordionSidebarCount">
            <a class="accordian-btn collapsed" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseFilterCount" aria-expanded="false" aria-controls="collapseFilterCount">
                <i class="fas fa-camera-retro"></i>
                <span>Add Project profile Photo</span>
            </a>
            <div id="collapseFilterCount" class="collapse" aria-labelledby="headingFilterCount" data-parent="#accordionSidebarCount" style="">
                <div class="filter-accordian-content">
                    <div class="row">

                        <div class="col-lg-4 col-md-4 col-sm-6 col-12 desktop-view-only">
                            <div class="form-group">
                                <label for="" class="form-label">Upload Photo/Video<small class="text-danger ml-1">(Accepts only PNG and JPG)</small></label>
                                <div class="upload__doc__field">
                                    <input type="file" id="project_profile_photo_name" name="project_profile_photo_name" class="form-control project_profile_photo_name" accept=".jpeg, .jpg, .png, .mp4, .mov, .avi, .webm" />
                                    <div class="progress__bar" id="uploadProgress" style="display: none;">
                                        <div class="progress" style="height: 8px;">
                                            <div id="progressBar" class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0"
                                                aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                        <span id="progressText">0%</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
