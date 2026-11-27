<article class="dlp-panel" id="dlpPanel-project-approval" data-dlp-panel="project-approval" hidden aria-labelledby="dlpApprovalHeading">
    <form class="dlp-panel-card dlp-static-form" id="dlpApprovalForm" method="post" action="<?= site_url('DeveloperLeadProject/saveApproval'); ?>" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="project_token" value="<?= html_escape($projectToken); ?>">
        <?php if ($this->config->item('csrf_protection')): ?>
            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
        <?php endif; ?>
        <header class="dlp-panel-heading">
            <h2 id="dlpApprovalHeading">Project Approval</h2>
            <span class="dlp-last-updated">Last updated: [DD Mon YYYY] · by [User]</span>
        </header>
        <p class="dlp-info-note">Record each approval level. Approval date, sanctioned amount and document are required once an approval is marked Completed.</p>

        <section class="dlp-form-card" aria-labelledby="paTacHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="paTacHeading">Technical Approval Committee</h3>
                <button type="button" class="dlp-table-btn"><i class="fa fa-plus" aria-hidden="true"></i> Add Revised</button>
            </div>
            <div class="dlp-form-grid">
                <fieldset class="dlp-choice dlp-full">
                    <legend>Approval Status <span class="dlp-required">*</span></legend>
                    <div class="dlp-radio-group">
                        <label class="dlp-radio"><input type="radio" name="tac_status" value="1"<?= dlp_checked($approval, 'tac_status', '1'); ?> required><span>Completed</span></label>
                        <label class="dlp-radio"><input type="radio" name="tac_status" value="2"<?= dlp_checked($approval, 'tac_status', '2'); ?>><span>Pending</span></label>
                        <label class="dlp-radio"><input type="radio" name="tac_status" value="3"<?= dlp_checked($approval, 'tac_status', '3'); ?>><span>Not Required</span></label>
                    </div>
                </fieldset>
            </div>
            <fieldset class="dlp-conditional" data-dlp-when="tac_status" data-dlp-values="1" hidden disabled>
                <div class="dlp-form-grid">
                    <div class="dlp-form-group">
                        <label for="paTacDate">Approval Date <span class="dlp-required">*</span></label>
                        <input class="form-control" id="paTacDate" name="tac_approval_date" type="date" value="<?= dlp_value($approval, 'tac_approval_date'); ?>" required>
                    </div>
                    <div class="dlp-form-group">
                        <label for="paTacAmount">Sanctioned Amount <span class="dlp-required">*</span></label>
                        <div class="dlp-input-prefix"><span aria-hidden="true">&#8377;</span><input class="form-control" id="paTacAmount" name="tac_sanctioned_amount" type="number" value="<?= dlp_value($approval, 'tac_sanctioned_amount'); ?>" min="0" step="0.01" placeholder="[Amount]" required></div>
                    </div>
                    <div class="dlp-form-group dlp-full">
                        <label for="paTacFile">Upload Document</label>
                        <div class="dlp-upload-box">
                            <input class="dlp-file-input" id="paTacFile" name="tac_documents[]" type="file" accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" multiple>
                            <span class="dlp-file-picker" aria-hidden="true"><i class="fa fa-upload"></i> Choose file</span>
                            <span class="dlp-file-name" aria-live="polite">JPG / PNG / PDF / DOCX / XLSX</span>
                        </div>
                    </div>
                </div>
            </fieldset>
            <div class="dlp-form-grid dlp-form-grid-spaced">
                <div class="dlp-form-group dlp-full">
                    <label for="paTacRemark">Remark</label>
                    <textarea class="form-control" id="paTacRemark" name="tac_remark" rows="2" placeholder="[Remark]"><?= dlp_value($approval, 'tac_remark'); ?></textarea>
                </div>
            </div>
        </section>

        <section class="dlp-form-card" aria-labelledby="paMdHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="paMdHeading">MD &amp; Group of CEO</h3>
                <button type="button" class="dlp-table-btn"><i class="fa fa-plus" aria-hidden="true"></i> Add Revised</button>
            </div>
            <div class="dlp-form-grid">
                <fieldset class="dlp-choice dlp-full">
                    <legend>Approval Status <span class="dlp-required">*</span></legend>
                    <div class="dlp-radio-group">
                        <label class="dlp-radio"><input type="radio" name="md_status" value="1"<?= dlp_checked($approval, 'md_status', '1'); ?> required><span>Completed</span></label>
                        <label class="dlp-radio"><input type="radio" name="md_status" value="2"<?= dlp_checked($approval, 'md_status', '2'); ?>><span>Pending</span></label>
                        <label class="dlp-radio"><input type="radio" name="md_status" value="3"<?= dlp_checked($approval, 'md_status', '3'); ?>><span>Not Required</span></label>
                    </div>
                </fieldset>
            </div>
            <fieldset class="dlp-conditional" data-dlp-when="md_status" data-dlp-values="1" hidden disabled>
                <div class="dlp-form-grid">
                    <div class="dlp-form-group">
                        <label for="paMdDate">Approval Date <span class="dlp-required">*</span></label>
                        <input class="form-control" id="paMdDate" name="md_approval_date" type="date" value="<?= dlp_value($approval, 'md_approval_date'); ?>" required>
                    </div>
                    <div class="dlp-form-group">
                        <label for="paMdAmount">Sanctioned Amount <span class="dlp-required">*</span></label>
                        <div class="dlp-input-prefix"><span aria-hidden="true">&#8377;</span><input class="form-control" id="paMdAmount" name="md_sanctioned_amount" type="number" value="<?= dlp_value($approval, 'md_sanctioned_amount'); ?>" min="0" step="0.01" placeholder="[Amount]" required></div>
                    </div>
                    <div class="dlp-form-group dlp-full">
                        <label for="paMdFile">Upload Document</label>
                        <div class="dlp-upload-box">
                            <input class="dlp-file-input" id="paMdFile" name="md_documents[]" type="file" accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" multiple>
                            <span class="dlp-file-picker" aria-hidden="true"><i class="fa fa-upload"></i> Choose file</span>
                            <span class="dlp-file-name" aria-live="polite">JPG / PNG / PDF / DOCX / XLSX</span>
                        </div>
                    </div>
                </div>
            </fieldset>
            <div class="dlp-form-grid dlp-form-grid-spaced">
                <div class="dlp-form-group dlp-full">
                    <label for="paMdRemark">Remark</label>
                    <textarea class="form-control" id="paMdRemark" name="md_remark" rows="2" placeholder="[Remark]"><?= dlp_value($approval, 'md_remark'); ?></textarea>
                </div>
            </div>
        </section>

        <section class="dlp-form-card" aria-labelledby="paPcHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="paPcHeading">Project Committee Approval</h3>
                <button type="button" class="dlp-table-btn"><i class="fa fa-plus" aria-hidden="true"></i> Add Revised</button>
            </div>
            <div class="dlp-form-grid">
                <fieldset class="dlp-choice dlp-full">
                    <legend>Approval Status <span class="dlp-required">*</span></legend>
                    <div class="dlp-radio-group">
                        <label class="dlp-radio"><input type="radio" name="pc_status" value="1"<?= dlp_checked($approval, 'pc_status', '1'); ?> required><span>Completed</span></label>
                        <label class="dlp-radio"><input type="radio" name="pc_status" value="2"<?= dlp_checked($approval, 'pc_status', '2'); ?>><span>Pending</span></label>
                        <label class="dlp-radio"><input type="radio" name="pc_status" value="3"<?= dlp_checked($approval, 'pc_status', '3'); ?>><span>Not Required</span></label>
                    </div>
                </fieldset>
            </div>
            <fieldset class="dlp-conditional" data-dlp-when="pc_status" data-dlp-values="1" hidden disabled>
                <div class="dlp-form-grid">
                    <div class="dlp-form-group">
                        <label for="paPcDate">Approval Date <span class="dlp-required">*</span></label>
                        <input class="form-control" id="paPcDate" name="pc_approval_date" type="date" value="<?= dlp_value($approval, 'pc_approval_date'); ?>" required>
                    </div>
                    <div class="dlp-form-group">
                        <label for="paPcAmount">Sanctioned Amount <span class="dlp-required">*</span></label>
                        <div class="dlp-input-prefix"><span aria-hidden="true">&#8377;</span><input class="form-control" id="paPcAmount" name="pc_sanctioned_amount" type="number" value="<?= dlp_value($approval, 'pc_sanctioned_amount'); ?>" min="0" step="0.01" placeholder="[Amount]" required></div>
                    </div>
                    <div class="dlp-form-group dlp-full">
                        <label for="paPcFile">Upload Document</label>
                        <div class="dlp-upload-box">
                            <input class="dlp-file-input" id="paPcFile" name="pc_documents[]" type="file" accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" multiple>
                            <span class="dlp-file-picker" aria-hidden="true"><i class="fa fa-upload"></i> Choose file</span>
                            <span class="dlp-file-name" aria-live="polite">JPG / PNG / PDF / DOCX / XLSX</span>
                        </div>
                    </div>
                </div>
            </fieldset>
            <div class="dlp-form-grid dlp-form-grid-spaced">
                <div class="dlp-form-group dlp-full">
                    <label for="paPcRemark">Remark</label>
                    <textarea class="form-control" id="paPcRemark" name="pc_remark" rows="2" placeholder="[Remark]"><?= dlp_value($approval, 'pc_remark'); ?></textarea>
                </div>
            </div>
        </section>

        <section class="dlp-form-card" aria-labelledby="paBoardHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="paBoardHeading">Board Approval</h3>
                <button type="button" class="dlp-table-btn"><i class="fa fa-plus" aria-hidden="true"></i> Add Revised</button>
            </div>
            <div class="dlp-form-grid">
                <fieldset class="dlp-choice dlp-full">
                    <legend>Approval Status <span class="dlp-required">*</span></legend>
                    <div class="dlp-radio-group">
                        <label class="dlp-radio"><input type="radio" name="board_status" value="1"<?= dlp_checked($approval, 'board_status', '1'); ?> required><span>Completed</span></label>
                        <label class="dlp-radio"><input type="radio" name="board_status" value="2"<?= dlp_checked($approval, 'board_status', '2'); ?>><span>Pending</span></label>
                        <label class="dlp-radio"><input type="radio" name="board_status" value="3"<?= dlp_checked($approval, 'board_status', '3'); ?>><span>Not Required</span></label>
                    </div>
                </fieldset>
            </div>
            <fieldset class="dlp-conditional" data-dlp-when="board_status" data-dlp-values="1,2" hidden disabled>
                <div class="dlp-form-grid">
                    <div class="dlp-form-group">
                        <label for="paBoardType">Board Approval Type <span class="dlp-required">*</span></label>
                        <select class="form-control" id="paBoardType" name="board_approval_type" required>
                            <option value="">Select type</option>
                            <option value="SFC"<?= dlp_selected($approval, 'board_approval_type', 'SFC'); ?>>SFC</option>
                            <option value="EFC"<?= dlp_selected($approval, 'board_approval_type', 'EFC'); ?>>EFC</option>
                            <option value="PSC"<?= dlp_selected($approval, 'board_approval_type', 'PSC'); ?>>PSC</option>
                        </select>
                    </div>
                </div>
                <fieldset class="dlp-conditional" data-dlp-when="board_status" data-dlp-values="2" hidden disabled>
                    <div class="dlp-form-grid">
                        <div class="dlp-form-group">
                            <label for="paBoardAppDate">Date of Application <span class="dlp-required">*</span></label>
                            <input class="form-control" id="paBoardAppDate" name="board_application_date" type="date" value="<?= dlp_value($approval, 'board_application_date'); ?>" required>
                        </div>
                    </div>
                </fieldset>
                <fieldset class="dlp-conditional" data-dlp-when="board_status" data-dlp-values="1" hidden disabled>
                    <div class="dlp-form-grid">
                        <div class="dlp-form-group">
                            <label for="paBoardDate">Approval Date <span class="dlp-required">*</span></label>
                            <input class="form-control" id="paBoardDate" name="board_approval_date" type="date" value="<?= dlp_value($approval, 'board_approval_date'); ?>" required>
                        </div>
                        <div class="dlp-form-group">
                            <label for="paBoardAmount">Sanctioned Amount <span class="dlp-required">*</span></label>
                            <div class="dlp-input-prefix"><span aria-hidden="true">&#8377;</span><input class="form-control" id="paBoardAmount" name="board_sanctioned_amount" type="number" value="<?= dlp_value($approval, 'board_sanctioned_amount'); ?>" min="0" step="0.01" placeholder="[Amount]" required></div>
                        </div>
                    </div>
                </fieldset>
                <div class="dlp-form-grid dlp-form-grid-spaced">
                    <div class="dlp-form-group dlp-full">
                        <label for="paBoardFile">Upload Document</label>
                        <div class="dlp-upload-box">
                            <input class="dlp-file-input" id="paBoardFile" name="board_documents[]" type="file" accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" multiple>
                            <span class="dlp-file-picker" aria-hidden="true"><i class="fa fa-upload"></i> Choose file</span>
                            <span class="dlp-file-name" aria-live="polite">JPG / PNG / PDF / DOCX / XLSX</span>
                        </div>
                    </div>
                </div>
            </fieldset>
            <div class="dlp-form-grid dlp-form-grid-spaced">
                <div class="dlp-form-group dlp-full">
                    <label for="paBoardRemark">Remark</label>
                    <textarea class="form-control" id="paBoardRemark" name="board_remark" rows="2" placeholder="[Remark]"><?= dlp_value($approval, 'board_remark'); ?></textarea>
                </div>
            </div>
        </section>

        <div class="dlp-form-actions">
            <span class="dlp-save-notice" role="status" hidden></span>
            <button type="reset" class="btn dlp-btn-outline">Cancel</button>
            <button type="submit" class="btn dlp-btn-primary">Save</button>
        </div>
    </form>
</article>
