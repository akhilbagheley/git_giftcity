<?php
$projectData = isset($project) && is_object($project) ? $project : (object) array();
$selectedStakeholderIds = isset($projectData->stakeholder_department_id) && is_scalar($projectData->stakeholder_department_id) ? array_map('trim', explode(',', (string) $projectData->stakeholder_department_id)) : array();
if (!empty($selected_agencies)) {
    foreach ($selected_agencies as $selectedAgency) {
        if (isset($selectedAgency->agency_id)) $selectedStakeholderIds[] = (string) $selectedAgency->agency_id;
    }
}
$selectedDistrictIds = isset($projectData->project_districts_id) && is_scalar($projectData->project_districts_id) ? array_map('trim', explode(',', (string) $projectData->project_districts_id)) : array();
if (isset($projectData->project_district_id) && is_scalar($projectData->project_district_id)) $selectedDistrictIds[] = (string) $projectData->project_district_id;
?>
<div class="dlp-content-heading" id="dlpBasicInformation">
    <div class="dlp-heading-title">
        <h2>Basic Information</h2>
    </div>
    <span class="dlp-last-updated">Last updated: <?= html_escape(isset($last_updated) ? $last_updated : (isset($projectData->updated_on) ? date('d M Y', strtotime($projectData->updated_on)) : 'DD Mon YYYY')); ?> · by <?= html_escape(isset($updated_by_name) ? $updated_by_name : 'User'); ?></span>
</div>
<section class="dlp-form-card" aria-labelledby="dlpDetailsHeading">
    <h3 class="dlp-card-heading" id="dlpDetailsHeading">Project Details</h3>
    <div class="dlp-form-grid">
        <div class="dlp-form-group dlp-full"><label for="dlpProjectName">Project Name <span class="dlp-required">*</span></label><input class="form-control" id="dlpProjectName" name="project_name" type="text" placeholder="Developer Project Name" value="<?= html_escape(isset($projectData->project_name) ? $projectData->project_name : (isset($projectData->project_title) ? $projectData->project_title : '')); ?>" required aria-required="true"></div>
        <div class="dlp-form-group dlp-full"><label for="dlpProjectDetails">Project Details</label><textarea class="form-control" id="dlpProjectDetails" name="project_details" rows="3" placeholder="Short description of the development"><?= html_escape(isset($projectData->project_details) ? $projectData->project_details : ''); ?></textarea></div>
        <div class="dlp-form-group"><label for="dlpProjectCode">Project Code <span class="dlp-required">*</span></label><input class="form-control" id="dlpProjectCode" name="project_code" type="text" placeholder="GIFT/DEV/2026/XX" value="<?= html_escape(isset($projectData->project_code) ? $projectData->project_code : ''); ?>" required aria-required="true"></div>
        <div class="dlp-form-group"><label for="dlpBuildingId">Building ID (Name / Block No. / Zone / Road) <span class="dlp-required">*</span></label><input class="form-control" id="dlpBuildingId" name="building_id" type="text" placeholder="As per UDAS - Arch" value="<?= html_escape(isset($projectData->building_id) ? $projectData->building_id : ''); ?>" required aria-required="true"></div>
        <div class="dlp-form-group"><label for="dlpCategory">Project Category <span class="dlp-required">*</span></label><select class="form-control" id="dlpCategory" name="project_category" required aria-required="true">
                <option value="">Developer Led Project</option>
                <?php if (!empty($projectCategory)) {
                    foreach ($projectCategory as $category) {
                        if (!isset($category->project_category_id, $category->category_name)) continue; ?>
                        <option value="<?= html_escape($category->project_category_id); ?>" <?= (string) (isset($projectData->project_category) ? $projectData->project_category : (isset($projectData->project_category_id) ? $projectData->project_category_id : '')) === (string) $category->project_category_id ? 'selected' : ''; ?>><?= html_escape($category->category_name); ?></option>
                <?php }
                } ?>
            </select></div>
        <div class="dlp-form-group"><label for="dlpType">Project Type</label><select class="form-control" id="dlpType" name="project_type">
                <option value="">Developer Led</option>
                <?php if (!empty($ProjectBasicType)) {
                    foreach ($ProjectBasicType as $type) {
                        if (!isset($type->id, $type->type_name)) continue; ?>
                        <option value="<?= html_escape($type->id); ?>" <?= (string) (isset($projectData->project_type) ? $projectData->project_type : (isset($projectData->project_basic_type) ? $projectData->project_basic_type : '')) === (string) $type->id ? 'selected' : ''; ?>><?= html_escape($type->type_name); ?></option>
                <?php }
                } ?>
            </select></div>
        <div class="dlp-form-group"><label for="dlpArea">Area Type <span class="dlp-required">*</span></label><select class="form-control" id="dlpArea" name="area_type" required aria-required="true">
                <option value="">Select</option><?php foreach (array('SEZ', 'Non-SEZ') as $area) { ?><option value="<?= html_escape($area); ?>" <?= (isset($projectData->area_type) ? $projectData->area_type : (isset($projectData->project_area_type) ? $projectData->project_area_type : '')) === $area ? 'selected' : ''; ?>><?= html_escape($area); ?></option><?php } ?>
            </select></div>
        <div class="dlp-form-group"><label for="dlpUse">Building Use <span class="dlp-required">*</span></label><select class="form-control" id="dlpUse" name="building_use" required aria-required="true">
                <option value="">Select</option><?php foreach (array('Commercial', 'Institutional', 'Residential', 'Mixed Use') as $use) { ?><option value="<?= html_escape($use); ?>" <?= isset($projectData->building_use) && $projectData->building_use === $use ? 'selected' : ''; ?>><?= html_escape($use); ?></option><?php } ?>
            </select></div>
        <div class="dlp-form-group"><label for="dlpDeveloper">Developer / Co-Developer (SEZ) <span class="dlp-required">*</span></label><select class="form-control" id="dlpDeveloper" name="developer_id" required aria-required="true">
                <option value="">Select developer</option>
                <?php if (!empty($agencies)) {
                    foreach ($agencies as $agency) {
                        if (!isset($agency->agency_id, $agency->agency_name)) continue; ?><option value="<?= html_escape($agency->agency_id); ?>" <?= isset($projectData->developer_id) && (string) $projectData->developer_id === (string) $agency->agency_id ? 'selected' : ''; ?>><?= html_escape($agency->agency_name); ?></option><?php }
                                                                                                                                                                                                                                                                                                                                                                                        } ?>
            </select></div>
        <div class="dlp-form-group"><label for="dlpDepartment">Lead Department <span class="dlp-required">*</span></label><select class="form-control" id="dlpDepartment" name="lead_department_id" required aria-required="true">
                <option value="">Select lead department</option>
                <?php if (!empty($departmentList)) {
                    foreach ($departmentList as $department) {
                        if (!isset($department->agency_id, $department->agency_name)) continue; ?><option value="<?= html_escape($department->agency_id); ?>" <?= (string) (isset($projectData->lead_department_id) ? $projectData->lead_department_id : (isset($projectData->project_department_id) ? $projectData->project_department_id : '')) === (string) $department->agency_id ? 'selected' : ''; ?>><?= html_escape($department->agency_name); ?></option><?php }
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    } ?>
            </select></div>
        <div class="dlp-form-group"><label for="dlpStakeholder">Stakeholder Department</label><select class="form-control" id="dlpStakeholder" name="stakeholder_department_id[]" multiple="multiple" data-dlp-placeholder="Select departments">
                <?php if (!empty($departmentList)) {
                    foreach ($departmentList as $department) {
                        if (!isset($department->agency_id, $department->agency_name)) continue; ?><option value="<?= html_escape($department->agency_id); ?>" <?= in_array((string) $department->agency_id, $selectedStakeholderIds, true) ? 'selected' : ''; ?>><?= html_escape($department->agency_name); ?></option><?php }
                                                                                                                                                                                                                                                                                                                                                                                                                                                        } ?>
            </select></div>
        <div class="dlp-form-group"><label for="dlpDistrict">Project Districts</label><select class="form-control" id="dlpDistrict" name="project_district_id[]" multiple="multiple" data-dlp-placeholder="Select districts">
                <?php if (!empty($districts)) {
                    foreach ($districts as $district) {
                        if (!isset($district->id, $district->district_name)) continue; ?><option value="<?= html_escape($district->id); ?>" <?= in_array((string) $district->id, $selectedDistrictIds, true) ? 'selected' : ''; ?>><?= html_escape($district->district_name); ?></option><?php }
                                                                                                                                                                                                                                                                                                                                                                                                    } ?>
            </select></div>
        <div class="dlp-form-group"><label for="dlpCritical">Critical Project</label><select class="form-control" id="dlpCritical" name="critical_project">
                <option value="0" <?= !isset($projectData->critical_project) || (string) $projectData->critical_project === '0' ? 'selected' : ''; ?>>No</option>
                <option value="1" <?= isset($projectData->critical_project) && (string) $projectData->critical_project === '1' ? 'selected' : ''; ?>>Yes</option>
            </select></div>
        <div class="dlp-form-group"><label for="dlpApproval">Project Approval Status</label><select class="form-control" id="dlpApproval" name="approval_status">
                <option value="">Select</option>
                <option value="2" <?= isset($projectData->approval_status) && (string) $projectData->approval_status === '2' ? 'selected' : ''; ?>>Proposed</option>
                <option value="1" <?= isset($projectData->approval_status) && (string) $projectData->approval_status === '1' ? 'selected' : ''; ?>>Sanctioned</option>
            </select></div>
        <div class="dlp-form-group"><label for="dlpBua">Approved BUA (sq m)</label><input class="form-control" id="dlpBua" name="approved_bua" type="number" step="0.01" min="0" placeholder="As per final ODAS report" value="<?= html_escape(isset($projectData->approved_bua) ? $projectData->approved_bua : ''); ?>"></div>
        <div class="dlp-form-group"><label for="dlpHeight">Building Height (m)</label><input class="form-control" id="dlpHeight" name="building_height" type="number" step="0.01" min="0" placeholder="As per final ODAS report" value="<?= html_escape(isset($projectData->building_height) ? $projectData->building_height : ''); ?>"></div>
        <div class="dlp-form-group"><label for="dlpFloors">Basements / Floors</label><input class="form-control" id="dlpFloors" name="basements_floors" type="text" placeholder="e.g. 2B + G + 30" value="<?= html_escape(isset($projectData->basements_floors) ? $projectData->basements_floors : ''); ?>"></div>
        <div class="dlp-form-group"><label for="dlpCost">Construction Cost (&#8377;)</label><input class="form-control" id="dlpCost" name="construction_cost" type="number" step="0.01" min="0" placeholder="Amount" value="<?= html_escape(isset($projectData->construction_cost) ? $projectData->construction_cost : ''); ?>"><small>Basis for Labour Cess @ 1% of construction cost</small></div>
        <div class="dlp-form-group dlp-full"><label for="dlpProfilePhoto">Project Profile Photo</label>
            <div class="dlp-upload-box"><input class="dlp-file-input" id="dlpProfilePhoto" name="project_profile_photo" type="file" accept=".jpg,.jpeg,.png"><span class="dlp-file-picker" aria-hidden="true"><i class="fa fa-upload"></i> Choose File</span><span class="dlp-file-name" id="dlpProfilePhotoName" aria-live="polite">No file selected</span><small>JPG / PNG</small></div>
        </div>
    </div>
</section>