<article class="dlp-panel" id="dlpPanel-basic" data-dlp-panel="basic" aria-labelledby="dlpBasicHeading">
    <form class="dlp-panel-card dlp-static-form" id="dlpBasicForm" method="post" action="<?= site_url('DeveloperLeadProject/saveBasic'); ?>" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="project_token" value="<?= html_escape($projectToken); ?>">
        <?php if ($this->config->item('csrf_protection')): ?>
            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
        <?php endif; ?>
        <header class="dlp-panel-heading">
            <h2 id="dlpBasicHeading">Basic Information</h2>
            <span class="dlp-last-updated">Last updated: [DD Mon YYYY] · by [User]</span>
        </header>

        <section class="dlp-form-card" aria-labelledby="dlpProjectDetailsHeading">
            <h3 class="dlp-card-heading" id="dlpProjectDetailsHeading">Project Details</h3>
            <div class="dlp-form-grid">
                <div class="dlp-form-group dlp-full">
                    <label for="dlpProjectName">Project Name <span class="dlp-required">*</span></label>
                    <input class="form-control" id="dlpProjectName" name="project_name" type="text" value="<?= dlp_value($project, 'project_name'); ?>" maxlength="200" placeholder="[Developer Project Name]" required>
                </div>
                <div class="dlp-form-group dlp-full">
                    <label for="dlpProjectDetails">Project Details</label>
                    <textarea class="form-control" id="dlpProjectDetails" name="project_details" rows="3" placeholder="[Short description of the development]"><?= dlp_value($project, 'project_details'); ?></textarea>
                </div>
                <div class="dlp-form-group">
                    <label for="dlpProjectCode">Project Code <span class="dlp-required">*</span></label>
                    <input class="form-control" id="dlpProjectCode" name="project_code" type="text" value="<?= dlp_value($project, 'project_code'); ?>" maxlength="50" placeholder="[GIFT/DEV/2026/xx]" required>
                </div>
                <div class="dlp-form-group">
                    <label for="dlpProjectCategory">Project Category <span class="dlp-required">*</span></label>
                    <select class="form-control" id="dlpProjectCategory" name="project_category" required>
                        <option value="developer_led"<?= dlp_selected($project, 'project_category', 'developer_led', 'developer_led'); ?>>Developer Led Project</option>
                    </select>
                </div>
                <div class="dlp-form-group">
                    <label for="dlpProjectType">Project Type</label>
                    <select class="form-control" id="dlpProjectType" name="project_type">
                        <option value="developer_led"<?= dlp_selected($project, 'project_type', 'developer_led', 'developer_led'); ?>>Developer Led</option>
                    </select>
                </div>
                <div class="dlp-form-group">
                    <label for="dlpAreaType">Area Type <span class="dlp-required">*</span></label>
                    <select class="form-control" id="dlpAreaType" name="area_type" required>
                        <option value="">SEZ / Non-SEZ</option>
                        <option value="sez"<?= dlp_selected($project, 'area_type', 'sez'); ?>>SEZ</option>
                        <option value="non_sez"<?= dlp_selected($project, 'area_type', 'non_sez'); ?>>Non-SEZ</option>
                    </select>
                </div>
                <div class="dlp-form-group">
                    <label for="dlpBuildingUse">Building Use <span class="dlp-required">*</span></label>
                    <select class="form-control" id="dlpBuildingUse" name="building_use" required>
                        <option value="">Commercial / Institutional / Residential</option>
                        <option value="commercial"<?= dlp_selected($project, 'building_use', 'commercial'); ?>>Commercial</option>
                        <option value="institutional"<?= dlp_selected($project, 'building_use', 'institutional'); ?>>Institutional</option>
                        <option value="residential"<?= dlp_selected($project, 'building_use', 'residential'); ?>>Residential</option>
                    </select>
                </div>
                <div class="dlp-form-group">
                    <label for="dlpDeveloper">Developer / Co-Developer (SEZ) <span class="dlp-required">*</span></label>
                    <select class="form-control" id="dlpDeveloper" name="developer" required>
                        <option value="">[Developer Name]</option>
                        <option value="developer"<?= dlp_selected($project, 'developer', 'developer'); ?>>Developer</option>
                        <option value="co_developer"<?= dlp_selected($project, 'developer', 'co_developer'); ?>>Co-Developer (SEZ)</option>
                    </select>
                </div>
                <div class="dlp-form-group">
                    <label for="dlpDistrict">Project Districts</label>
                    <select class="form-control" id="dlpDistrict" name="project_district">
                        <option value="gandhinagar"<?= dlp_selected($project, 'project_district', 'gandhinagar', 'gandhinagar'); ?>>Gandhi Nagar</option>
                    </select>
                </div>
                <div class="dlp-form-group">
                    <label for="dlpCritical">Critical Project</label>
                    <select class="form-control" id="dlpCritical" name="critical_project">
                        <option value="">Yes / No</option>
                        <option value="1"<?= dlp_selected($project, 'critical_project', '1'); ?>>Yes</option>
                        <option value="0"<?= dlp_selected($project, 'critical_project', '0'); ?>>No</option>
                    </select>
                </div>
                <div class="dlp-form-group">
                    <label for="dlpApprovalStatus">Project Approval Status</label>
                    <select class="form-control" id="dlpApprovalStatus" name="approval_status">
                        <option value="">Select</option>
                        <option value="proposed"<?= dlp_selected($project, 'approval_status', 'proposed'); ?>>Proposed</option>
                        <option value="sanctioned"<?= dlp_selected($project, 'approval_status', 'sanctioned'); ?>>Sanctioned</option>
                    </select>
                </div>
                <div class="dlp-form-group">
                    <label for="dlpApprovedBua">Approved BUA (sq m)</label>
                    <input class="form-control" id="dlpApprovedBua" name="approved_bua" type="number" value="<?= dlp_value($project, 'approved_bua'); ?>" min="0" step="0.01" placeholder="[As per final ODAS report]">
                </div>
                <div class="dlp-form-group">
                    <label for="dlpBuildingHeight">Building Height (m)</label>
                    <input class="form-control" id="dlpBuildingHeight" name="building_height" type="number" value="<?= dlp_value($project, 'building_height'); ?>" min="0" step="0.01" placeholder="[As per final ODAS report]">
                </div>
                <div class="dlp-form-group">
                    <label for="dlpFloors">Basements / Floors</label>
                    <input class="form-control" id="dlpFloors" name="basements_floors" type="text" value="<?= dlp_value($project, 'basements_floors'); ?>" placeholder="[e.g. 2B + G + 30]">
                </div>
                <div class="dlp-form-group">
                    <label for="dlpConstructionCost">Construction Cost (&#8377;)</label>
                    <input class="form-control" id="dlpConstructionCost" name="construction_cost" type="number" value="<?= dlp_value($project, 'construction_cost'); ?>" min="0" step="0.01" placeholder="[Amount]">
                </div>
                <div class="dlp-form-group dlp-full">
                    <label for="dlpProfilePhoto">Project Profile Photo</label>
                    <div class="dlp-upload-box">
                        <input class="dlp-file-input" id="dlpProfilePhoto" name="project_profile_photo" type="file" accept=".jpg,.jpeg,.png">
                        <span class="dlp-file-picker" aria-hidden="true"><i class="fa fa-upload"></i> Choose file</span>
                        <span class="dlp-file-name" aria-live="polite">JPG / PNG</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="dlp-form-card" aria-labelledby="dlpBuildingDetailsHeading">
            <h3 class="dlp-card-heading" id="dlpBuildingDetailsHeading">Building Details (as per UDAS – Arch)</h3>
            <div class="dlp-form-grid">
                <div class="dlp-form-group">
                    <label for="dlpBuildingId">Building ID <span class="dlp-required">*</span></label>
                    <input class="form-control" id="dlpBuildingId" name="building_id" type="text" value="<?= dlp_value($project, 'building_id'); ?>" maxlength="100" placeholder="[Building ID]" required>
                </div>
                <div class="dlp-form-group">
                    <label for="dlpBuildingName">Building Name <span class="dlp-required">*</span></label>
                    <input class="form-control" id="dlpBuildingName" name="building_name" type="text" value="<?= dlp_value($project, 'building_name'); ?>" maxlength="200" placeholder="[Building Name]" required>
                </div>
                <div class="dlp-form-group">
                    <label for="dlpBlockNo">Building Block No. <span class="dlp-required">*</span></label>
                    <input class="form-control" id="dlpBlockNo" name="building_block_no" type="text" value="<?= dlp_value($project, 'building_block_no'); ?>" maxlength="100" placeholder="[Block No.]" required>
                </div>
                <div class="dlp-form-group">
                    <label for="dlpBuildingZone">Building Zone <span class="dlp-required">*</span></label>
                    <input class="form-control" id="dlpBuildingZone" name="building_zone" type="text" value="<?= dlp_value($project, 'building_zone'); ?>" maxlength="100" placeholder="[Zone]" required>
                </div>
            </div>
        </section>

        <section class="dlp-form-card" aria-labelledby="dlpTimelineHeading">
            <h3 class="dlp-card-heading" id="dlpTimelineHeading">Timeline Summary</h3>
            <p class="dlp-info-note">Read-only. Dates are entered in the stages and shown here for monitoring.</p>
            <div class="dlp-form-grid">
                <div class="dlp-form-group">
                    <label for="dlpDpDueDate">DP Due Date</label>
                    <div class="dlp-auto-field"><input class="form-control" id="dlpDpDueDate" type="text" value="<?= html_escape($timelineSummary['dp_due_date']); ?>" placeholder="[Auto from Stage 1(a)]" readonly><i class="fa fa-refresh" aria-hidden="true"></i></div>
                </div>
                <div class="dlp-form-group">
                    <label for="dlpDpIssueDate">DP Issue Date</label>
                    <div class="dlp-auto-field"><input class="form-control" id="dlpDpIssueDate" type="text" value="<?= html_escape($timelineSummary['dp_issue_date']); ?>" placeholder="[Auto from Stage 2(d)]" readonly><i class="fa fa-refresh" aria-hidden="true"></i></div>
                </div>
                <div class="dlp-form-group">
                    <label for="dlpRevisedDpDate">Revised DP Date</label>
                    <div class="dlp-auto-field"><input class="form-control" id="dlpRevisedDpDate" type="text" value="<?= html_escape($timelineSummary['revised_dp_date']); ?>" placeholder="[Auto from Stage 2(d)]" readonly><i class="fa fa-refresh" aria-hidden="true"></i></div>
                </div>
                <div class="dlp-form-group">
                    <label for="dlpDpDelay">Days Remaining / DP Delay (days)</label>
                    <div class="dlp-auto-field"><input class="form-control<?= $timelineSummary['is_overdue'] ? ' dlp-timeline-overdue' : ''; ?>" id="dlpDpDelay" type="text" value="<?= html_escape($timelineSummary['delay_text']); ?>" placeholder="[Due date – today, or DP date – due date]" readonly><i class="fa fa-refresh" aria-hidden="true"></i></div>
                    <small>Shown in red when overdue</small>
                </div>
            </div>
        </section>

        <div class="dlp-form-actions">
            <span class="dlp-save-notice" role="status" hidden></span>
            <button type="button" class="btn dlp-btn-outline" id="dlpCancel">Cancel</button>
            <button type="submit" class="btn dlp-btn-primary">Save</button>
        </div>
    </form>
</article>
