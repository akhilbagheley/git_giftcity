<article class="dlp-panel" id="dlpPanel-dpr" data-dlp-panel="dpr" hidden aria-labelledby="dlpDprHeading">
    <form class="dlp-panel-card dlp-static-form" id="dlpDprForm" method="post" action="<?= site_url('DeveloperLeadProject/saveDpr'); ?>" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="project_token" value="<?= html_escape($projectToken); ?>">
        <?php if ($this->config->item('csrf_protection')): ?>
            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
        <?php endif; ?>
        <header class="dlp-panel-heading">
            <h2 id="dlpDprHeading">Detailed Project Report (DPR)</h2>
            <span class="dlp-last-updated">Last updated: [DD Mon YYYY] · by [User]</span>
        </header>

        <section class="dlp-form-card" aria-labelledby="dprStatusHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="dprStatusHeading">DPR Details</h3>
            </div>
            <div class="dlp-form-grid">
                <fieldset class="dlp-choice dlp-full">
                    <legend>DPR Status <span class="dlp-required">*</span></legend>
                    <div class="dlp-radio-group">
                        <label class="dlp-radio"><input type="radio" name="dpr_status" value="1"<?= dlp_checked($dpr, 'dpr_status', '1'); ?> required><span>Under Preparation</span></label>
                        <label class="dlp-radio"><input type="radio" name="dpr_status" value="2"<?= dlp_checked($dpr, 'dpr_status', '2'); ?>><span>Prepared</span></label>
                        <label class="dlp-radio"><input type="radio" name="dpr_status" value="3"<?= dlp_checked($dpr, 'dpr_status', '3'); ?>><span>Tender without DPR</span></label>
                        <label class="dlp-radio"><input type="radio" name="dpr_status" value="4"<?= dlp_checked($dpr, 'dpr_status', '4'); ?>><span>DPR Not Required</span></label>
                    </div>
                </fieldset>
            </div>

            <fieldset class="dlp-conditional" data-dlp-when="dpr_status" data-dlp-values="1,2" hidden disabled>
                <div class="dlp-form-grid">
                    <div class="dlp-form-group">
                        <label for="dprStartDate">Start Date <span class="dlp-required">*</span></label>
                        <input class="form-control" id="dprStartDate" name="dpr_start_date" type="date" value="<?= dlp_value($dpr, 'dpr_start_date'); ?>" required>
                    </div>
                </div>
                <fieldset class="dlp-conditional" data-dlp-when="dpr_status" data-dlp-values="2" hidden disabled>
                    <div class="dlp-form-grid">
                        <div class="dlp-form-group">
                            <label for="dprCompletionDate">Completion Date <span class="dlp-required">*</span></label>
                            <input class="form-control" id="dprCompletionDate" name="dpr_completion_date" type="date" value="<?= dlp_value($dpr, 'dpr_completion_date'); ?>" required>
                        </div>
                        <div class="dlp-form-group">
                            <label for="dprAmount">DPR Amount <span class="dlp-required">*</span></label>
                            <div class="dlp-input-prefix"><span aria-hidden="true">&#8377;</span><input class="form-control" id="dprAmount" name="dpr_amount" type="number" value="<?= dlp_value($dpr, 'dpr_amount'); ?>" min="0" step="0.01" placeholder="[Amount]" required></div>
                        </div>
                        <div class="dlp-form-group dlp-full">
                            <label for="dprFile">Upload Document</label>
                            <div class="dlp-upload-box">
                                <input class="dlp-file-input" id="dprFile" name="dpr_documents[]" type="file" accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" multiple>
                                <span class="dlp-file-picker" aria-hidden="true"><i class="fa fa-upload"></i> Choose file</span>
                                <span class="dlp-file-name" aria-live="polite">JPG / PNG / PDF / DOCX / XLSX</span>
                            </div>
                        </div>
                    </div>
                </fieldset>
            </fieldset>

            <div class="dlp-form-grid dlp-form-grid-spaced">
                <div class="dlp-form-group dlp-full">
                    <label for="dprRemark">Remark</label>
                    <textarea class="form-control" id="dprRemark" name="dpr_remark" rows="2" placeholder="[Remark]"><?= dlp_value($dpr, 'dpr_remark'); ?></textarea>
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
