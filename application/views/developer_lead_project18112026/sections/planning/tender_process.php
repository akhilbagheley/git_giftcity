<article class="dlp-panel" id="dlpPanel-tender-process" data-dlp-panel="tender-process" hidden aria-labelledby="dlpTenderHeading">
    <form class="dlp-panel-card dlp-static-form" id="dlpTenderForm" method="post" action="<?= site_url('DeveloperLeadProject/saveTender'); ?>" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="project_token" value="<?= html_escape($projectToken); ?>">
        <?php if ($this->config->item('csrf_protection')): ?>
            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
        <?php endif; ?>
        <header class="dlp-panel-heading">
            <h2 id="dlpTenderHeading">Tender Process</h2>
            <span class="dlp-last-updated">Last updated: [DD Mon YYYY] · by [User]</span>
        </header>

        <section class="dlp-form-card" aria-labelledby="tpHistoryHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="tpHistoryHeading">Previous Calls</h3>
            </div>
            <div class="dlp-register-scroll">
                <table class="dlp-register-table dlp-checklist-table">
                    <thead>
                        <tr><th scope="col">Call</th><th scope="col">Tender Code</th><th scope="col">Published / Closing</th><th scope="col">Technical / Financial Evaluation</th><th scope="col">Status</th><th scope="col">Reason</th></tr>
                    </thead>
                    <tbody id="dlpTenderHistoryBody">
                        <?php if (empty($tenders)): ?>
                            <tr data-empty-row><td colspan="6">No tender calls have been saved.</td></tr>
                        <?php else: ?>
                            <?php foreach ($tenders as $tender): ?>
                                <?php
                                $status = $tender['tender_successful'] === null ? 'Not published' : ($tender['tender_successful'] == 1 ? 'Successful' : ($tender['tender_successful'] == 2 ? 'In Process' : 'Failed'));
                                $badge = $tender['tender_successful'] == 1 ? 'success' : ($tender['tender_successful'] == 2 ? 'warning' : 'danger');
                                ?>
                                <tr>
                                    <td>Call <?= (int) $tender['call_number']; ?></td>
                                    <td><?= html_escape($tender['tender_code'] ?: '—'); ?></td>
                                    <td><?= html_escape($tender['tender_published_date'] ?: '—'); ?> / <?= html_escape($tender['tender_closing_date'] ?: '—'); ?></td>
                                    <td><?= html_escape($tender['technical_evaluation_date'] ?: '—'); ?> / <?= html_escape($tender['financial_evaluation_date'] ?: '—'); ?></td>
                                    <td><span class="dlp-badge dlp-badge-<?= $badge; ?>"><?= $status; ?></span></td>
                                    <td><?= html_escape($tender['tender_failed_reason'] ?: '—'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="dlp-form-card" aria-labelledby="tpCallHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="tpCallHeading">Tender Process · Call <?= count($tenders) + 1; ?></h3>
                <button type="button" class="dlp-table-btn dlp-table-btn-primary" id="dlpAddTenderCall"><i class="fa fa-plus" aria-hidden="true"></i> Add New Call</button>
            </div>
            <div class="dlp-form-grid">
                <fieldset class="dlp-choice dlp-full">
                    <legend>Tender Published <span class="dlp-required">*</span></legend>
                    <div class="dlp-radio-group">
                        <label class="dlp-radio"><input type="radio" name="tender_published" value="1" required><span>Yes</span></label>
                        <label class="dlp-radio"><input type="radio" name="tender_published" value="0"><span>No</span></label>
                    </div>
                </fieldset>
            </div>

            <fieldset class="dlp-conditional" data-dlp-when="tender_published" data-dlp-values="1" hidden disabled>
                <div class="dlp-form-grid">
                    <div class="dlp-form-group">
                        <label for="tpCode">Tender Code <span class="dlp-required">*</span></label>
                        <input class="form-control" id="tpCode" name="tender_code" type="text" placeholder="[Tender Code]" required>
                    </div>
                    <div class="dlp-form-group">
                        <label for="tpPublishedDate">Tender Published Date <span class="dlp-required">*</span></label>
                        <input class="form-control" id="tpPublishedDate" name="tender_published_date" type="date" required>
                    </div>
                    <div class="dlp-form-group">
                        <label for="tpClosingDate">Tender Closing Date <span class="dlp-required">*</span></label>
                        <input class="form-control" id="tpClosingDate" name="tender_closing_date" type="date" required>
                    </div>
                    <div class="dlp-form-group dlp-full">
                        <label for="tpPublishedFile">Tender Published Document</label>
                        <div class="dlp-upload-box">
                            <input class="dlp-file-input" id="tpPublishedFile" name="tender_published_documents[]" type="file" accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" multiple>
                            <span class="dlp-file-picker" aria-hidden="true"><i class="fa fa-upload"></i> Choose file</span>
                            <span class="dlp-file-name" aria-live="polite">JPG / PNG / PDF / DOCX / XLSX</span>
                        </div>
                    </div>
                </div>

                <h4 class="dlp-subheading">Evaluation</h4>
                <div class="dlp-form-grid">
                    <fieldset class="dlp-choice">
                        <legend>Technical Evaluation</legend>
                        <div class="dlp-radio-group">
                            <label class="dlp-radio"><input type="radio" name="technical_evaluation" value="1"><span>Completed</span></label>
                            <label class="dlp-radio"><input type="radio" name="technical_evaluation" value="0"><span>Pending</span></label>
                        </div>
                    </fieldset>
                    <fieldset class="dlp-conditional dlp-conditional-inline" data-dlp-when="technical_evaluation" data-dlp-values="1" hidden disabled>
                        <div class="dlp-form-group">
                            <label for="tpTechDate">Technical Evaluation Date <span class="dlp-required">*</span></label>
                            <input class="form-control" id="tpTechDate" name="technical_evaluation_date" type="date" required>
                        </div>
                    </fieldset>
                    <fieldset class="dlp-choice dlp-full-start">
                        <legend>Financial Evaluation</legend>
                        <div class="dlp-radio-group">
                            <label class="dlp-radio"><input type="radio" name="financial_evaluation" value="1"><span>Completed</span></label>
                            <label class="dlp-radio"><input type="radio" name="financial_evaluation" value="0"><span>Pending</span></label>
                        </div>
                    </fieldset>
                    <fieldset class="dlp-conditional dlp-conditional-inline" data-dlp-when="financial_evaluation" data-dlp-values="1" hidden disabled>
                        <div class="dlp-form-group">
                            <label for="tpFinDate">Financial Evaluation Date <span class="dlp-required">*</span></label>
                            <input class="form-control" id="tpFinDate" name="financial_evaluation_date" type="date" required>
                        </div>
                    </fieldset>
                </div>

                <h4 class="dlp-subheading">Financial Sanction</h4>
                <div class="dlp-form-grid">
                    <fieldset class="dlp-choice dlp-full">
                        <legend>Financial Sanction</legend>
                        <div class="dlp-radio-group">
                            <label class="dlp-radio"><input type="radio" name="financial_sanction" value="1"><span>Completed</span></label>
                            <label class="dlp-radio"><input type="radio" name="financial_sanction" value="0"><span>Pending</span></label>
                        </div>
                    </fieldset>
                </div>
                <fieldset class="dlp-conditional" data-dlp-when="financial_sanction" data-dlp-values="1" hidden disabled>
                    <div class="dlp-form-grid">
                        <div class="dlp-form-group">
                            <label for="tpSanctionDate">Financial Sanction Date <span class="dlp-required">*</span></label>
                            <input class="form-control" id="tpSanctionDate" name="financial_sanction_date" type="date" required>
                        </div>
                        <div class="dlp-form-group">
                            <label for="tpSanctionAmount">Sanctioned Amount <span class="dlp-required">*</span></label>
                            <div class="dlp-input-prefix"><span aria-hidden="true">&#8377;</span><input class="form-control" id="tpSanctionAmount" name="financial_sanction_amount" type="number" min="0" step="0.01" placeholder="[Amount]" required></div>
                        </div>
                        <div class="dlp-form-group dlp-full">
                            <label for="tpSanctionFile">Financial Sanction Document</label>
                            <div class="dlp-upload-box">
                                <input class="dlp-file-input" id="tpSanctionFile" name="financial_sanction_documents[]" type="file" accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" multiple>
                                <span class="dlp-file-picker" aria-hidden="true"><i class="fa fa-upload"></i> Choose file</span>
                                <span class="dlp-file-name" aria-live="polite">JPG / PNG / PDF / DOCX / XLSX</span>
                            </div>
                        </div>
                    </div>
                </fieldset>

                <h4 class="dlp-subheading">Result</h4>
                <div class="dlp-form-grid">
                    <fieldset class="dlp-choice dlp-full">
                        <legend>Tender Successful <span class="dlp-required">*</span></legend>
                        <div class="dlp-radio-group">
                            <label class="dlp-radio"><input type="radio" name="tender_successful" value="1" required><span>Yes</span></label>
                            <label class="dlp-radio"><input type="radio" name="tender_successful" value="0"><span>No</span></label>
                            <label class="dlp-radio"><input type="radio" name="tender_successful" value="2"><span>In Process</span></label>
                        </div>
                    </fieldset>
                </div>
                <fieldset class="dlp-conditional" data-dlp-when="tender_successful" data-dlp-values="0" hidden disabled>
                    <div class="dlp-form-grid">
                        <div class="dlp-form-group dlp-full">
                            <label for="tpReason">Reason <span class="dlp-required">*</span></label>
                            <textarea class="form-control" id="tpReason" name="tender_failed_reason" rows="2" placeholder="[Reason the call failed — a new call can then be added]" required></textarea>
                        </div>
                    </div>
                </fieldset>
            </fieldset>
        </section>

        <div class="dlp-form-actions">
            <span class="dlp-save-notice" role="status" hidden></span>
            <button type="reset" class="btn dlp-btn-outline">Cancel</button>
            <button type="submit" class="btn dlp-btn-primary">Save</button>
        </div>
    </form>
</article>
