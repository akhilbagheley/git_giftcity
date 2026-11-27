<article class="dlp-panel" id="dlpPanel-contractor-onboarding" data-dlp-panel="contractor-onboarding" hidden aria-labelledby="dlpContractorHeading">
    <form class="dlp-panel-card dlp-static-form" id="dlpContractorForm" method="post" action="<?= site_url('DeveloperLeadProject/saveContractor'); ?>" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="project_token" value="<?= html_escape($projectToken); ?>">
        <?php if ($this->config->item('csrf_protection')): ?>
            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
        <?php endif; ?>
        <header class="dlp-panel-heading">
            <h2 id="dlpContractorHeading">Contractor Onboarding</h2>
            <span class="dlp-last-updated">Last updated: [DD Mon YYYY] · by [User]</span>
        </header>

        <section class="dlp-form-card" aria-labelledby="coVendorHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="coVendorHeading">Vendor (Contractor) Onboard</h3>
            </div>
            <div class="dlp-form-grid">
                <fieldset class="dlp-choice dlp-full">
                    <legend>Vendor (Contractor) Onboard <span class="dlp-required">*</span></legend>
                    <div class="dlp-radio-group">
                        <label class="dlp-radio"><input type="radio" name="vendor_onboard" value="1"<?= dlp_checked($contractor, 'vendor_onboard', '1'); ?> required><span>Yes</span></label>
                        <label class="dlp-radio"><input type="radio" name="vendor_onboard" value="0"<?= dlp_checked($contractor, 'vendor_onboard', '0'); ?>><span>No</span></label>
                    </div>
                </fieldset>
            </div>
            <fieldset class="dlp-conditional" data-dlp-when="vendor_onboard" data-dlp-values="1" hidden disabled>
                <div class="dlp-form-grid">
                    <div class="dlp-form-group">
                        <label for="coVendorName">Vendor Name <span class="dlp-required">*</span></label>
                        <input class="form-control" id="coVendorName" name="vendor_name" type="text" value="<?= dlp_value($contractor, 'vendor_name'); ?>" maxlength="200" placeholder="[Contractor / Vendor Name]" required>
                    </div>
                    <div class="dlp-form-group">
                        <label for="coFundDisbursed">Fund Disbursed (Cr) including GST</label>
                        <div class="dlp-input-prefix"><span aria-hidden="true">&#8377;</span><input class="form-control" id="coFundDisbursed" name="fund_disbursed" type="number" value="<?= dlp_value($contractor, 'fund_disbursed'); ?>" min="0" step="0.01" placeholder="[Amount in Cr]"></div>
                    </div>
                    <div class="dlp-form-group">
                        <label for="coPhysical">Physical Progress (%)</label>
                        <input class="form-control" id="coPhysical" name="physical_progress" type="number" value="<?= dlp_value($contractor, 'physical_progress'); ?>" min="0" max="100" step="0.01" placeholder="[0 – 100]">
                    </div>
                    <div class="dlp-form-group">
                        <label for="coFinancial">Financial Progress (%)</label>
                        <input class="form-control" id="coFinancial" name="financial_progress" type="number" value="<?= dlp_value($contractor, 'financial_progress'); ?>" min="0" max="100" step="0.01" placeholder="[0 – 100]">
                    </div>
                </div>
            </fieldset>
            <div class="dlp-form-grid dlp-form-grid-spaced">
                <div class="dlp-form-group dlp-full">
                    <label for="coVendorRemark">Remark</label>
                    <textarea class="form-control" id="coVendorRemark" name="vendor_remark" rows="2" placeholder="[Remark]"><?= dlp_value($contractor, 'vendor_remark'); ?></textarea>
                </div>
            </div>
        </section>

        <section class="dlp-form-card" aria-labelledby="coLoiHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="coLoiHeading">LOI / LOA Details</h3>
            </div>
            <div class="dlp-form-grid">
                <fieldset class="dlp-choice dlp-full">
                    <legend>LOI / LOA Issued <span class="dlp-required">*</span></legend>
                    <div class="dlp-radio-group">
                        <label class="dlp-radio"><input type="radio" name="loi_issued" value="1"<?= dlp_checked($contractor, 'loi_issued', '1'); ?> required><span>Yes</span></label>
                        <label class="dlp-radio"><input type="radio" name="loi_issued" value="2"<?= dlp_checked($contractor, 'loi_issued', '2'); ?>><span>No</span></label>
                        <label class="dlp-radio"><input type="radio" name="loi_issued" value="3"<?= dlp_checked($contractor, 'loi_issued', '3'); ?>><span>Not Required</span></label>
                    </div>
                </fieldset>
            </div>
            <fieldset class="dlp-conditional" data-dlp-when="loi_issued" data-dlp-values="1" hidden disabled>
                <div class="dlp-form-grid">
                    <div class="dlp-form-group">
                        <label for="coLoiDate">LOI / LOA Date <span class="dlp-required">*</span></label>
                        <input class="form-control" id="coLoiDate" name="loi_date" type="date" value="<?= dlp_value($contractor, 'loi_date'); ?>" required>
                    </div>
                    <div class="dlp-form-group dlp-full">
                        <label for="coLoiFile">Upload Document</label>
                        <div class="dlp-upload-box">
                            <input class="dlp-file-input" id="coLoiFile" name="loi_documents[]" type="file" accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" multiple>
                            <span class="dlp-file-picker" aria-hidden="true"><i class="fa fa-upload"></i> Choose file</span>
                            <span class="dlp-file-name" aria-live="polite">JPG / PNG / PDF / DOCX / XLSX</span>
                        </div>
                    </div>
                </div>
            </fieldset>
            <div class="dlp-form-grid dlp-form-grid-spaced">
                <div class="dlp-form-group dlp-full">
                    <label for="coLoiRemark">Remark</label>
                    <textarea class="form-control" id="coLoiRemark" name="loi_remark" rows="2" placeholder="[Remark]"><?= dlp_value($contractor, 'loi_remark'); ?></textarea>
                </div>
            </div>
        </section>

        <section class="dlp-form-card" aria-labelledby="coAgreementHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="coAgreementHeading">Agreement Details</h3>
                <button type="button" class="dlp-table-btn"><i class="fa fa-history" aria-hidden="true"></i> Agreement Amount History</button>
            </div>
            <div class="dlp-form-grid">
                <fieldset class="dlp-choice dlp-full">
                    <legend>Agreement Signed <span class="dlp-required">*</span></legend>
                    <div class="dlp-radio-group">
                        <label class="dlp-radio"><input type="radio" name="agreement_signed" value="1"<?= dlp_checked($contractor, 'agreement_signed', '1'); ?> required><span>Yes</span></label>
                        <label class="dlp-radio"><input type="radio" name="agreement_signed" value="2"<?= dlp_checked($contractor, 'agreement_signed', '2'); ?>><span>No</span></label>
                        <label class="dlp-radio"><input type="radio" name="agreement_signed" value="3"<?= dlp_checked($contractor, 'agreement_signed', '3'); ?>><span>Not Required</span></label>
                    </div>
                </fieldset>
            </div>
            <fieldset class="dlp-conditional" data-dlp-when="agreement_signed" data-dlp-values="1" hidden disabled>
                <div class="dlp-form-grid">
                    <div class="dlp-form-group">
                        <label for="coAgreementDate">Agreement Date <span class="dlp-required">*</span></label>
                        <input class="form-control" id="coAgreementDate" name="agreement_date" type="date" value="<?= dlp_value($contractor, 'agreement_date'); ?>" required>
                    </div>
                    <div class="dlp-form-group">
                        <label for="coAgreementAmount">Agreement Amount <span class="dlp-required">*</span></label>
                        <div class="dlp-input-prefix"><span aria-hidden="true">&#8377;</span><input class="form-control" id="coAgreementAmount" name="agreement_amount" type="number" value="<?= dlp_value($contractor, 'agreement_amount'); ?>" min="0" step="0.01" placeholder="[Amount]" required></div>
                    </div>
                    <div class="dlp-form-group">
                        <label for="coGstPercent">GST (%)</label>
                        <input class="form-control" id="coGstPercent" name="agreement_gst_percent" type="number" value="<?= dlp_value($contractor, 'agreement_gst_percent'); ?>" min="0" max="100" step="0.01" placeholder="[e.g. 18]">
                    </div>
                    <div class="dlp-form-group">
                        <label for="coGstAmount">GST Amount</label>
                        <div class="dlp-input-prefix"><span aria-hidden="true">&#8377;</span><input class="form-control" id="coGstAmount" name="agreement_gst_amount" type="text" value="<?= dlp_value($contractor, 'agreement_gst_amount'); ?>" placeholder="0.00" readonly></div>
                        <small>Calculated from amount and GST %</small>
                    </div>
                    <div class="dlp-form-group">
                        <label for="coTotalAmount">Total (Amount + GST)</label>
                        <div class="dlp-input-prefix"><span aria-hidden="true">&#8377;</span><input class="form-control" id="coTotalAmount" name="agreement_total_amount" type="text" value="<?= dlp_value($contractor, 'agreement_total_amount'); ?>" placeholder="0.00" readonly></div>
                    </div>
                    <div class="dlp-form-group dlp-full">
                        <label for="coAgreementFile">Upload Document</label>
                        <div class="dlp-upload-box">
                            <input class="dlp-file-input" id="coAgreementFile" name="agreement_documents[]" type="file" accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" multiple>
                            <span class="dlp-file-picker" aria-hidden="true"><i class="fa fa-upload"></i> Choose file</span>
                            <span class="dlp-file-name" aria-live="polite">JPG / PNG / PDF / DOCX / XLSX</span>
                        </div>
                    </div>
                </div>
            </fieldset>
            <div class="dlp-form-grid dlp-form-grid-spaced">
                <div class="dlp-form-group dlp-full">
                    <label for="coAgreementRemark">Remark</label>
                    <textarea class="form-control" id="coAgreementRemark" name="agreement_remark" rows="2" placeholder="[Remark]"><?= dlp_value($contractor, 'agreement_remark'); ?></textarea>
                </div>
            </div>
        </section>

        <section class="dlp-form-card" aria-labelledby="coWorkOrderHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="coWorkOrderHeading">Work Order Details</h3>
            </div>
            <div class="dlp-form-grid">
                <fieldset class="dlp-choice dlp-full">
                    <legend>Work Order Issued <span class="dlp-required">*</span></legend>
                    <div class="dlp-radio-group">
                        <label class="dlp-radio"><input type="radio" name="work_order_issued" value="1"<?= dlp_checked($contractor, 'work_order_issued', '1'); ?> required><span>Yes</span></label>
                        <label class="dlp-radio"><input type="radio" name="work_order_issued" value="2"<?= dlp_checked($contractor, 'work_order_issued', '2'); ?>><span>No</span></label>
                        <label class="dlp-radio"><input type="radio" name="work_order_issued" value="3"<?= dlp_checked($contractor, 'work_order_issued', '3'); ?>><span>Not Required</span></label>
                    </div>
                </fieldset>
            </div>
            <fieldset class="dlp-conditional" data-dlp-when="work_order_issued" data-dlp-values="1" hidden disabled>
                <div class="dlp-form-grid">
                    <div class="dlp-form-group">
                        <label for="coWorkOrderDate">Work Order Issue Date <span class="dlp-required">*</span></label>
                        <input class="form-control" id="coWorkOrderDate" name="work_order_issue_date" type="date" value="<?= dlp_value($contractor, 'work_order_issue_date'); ?>" required>
                    </div>
                    <div class="dlp-form-group dlp-full">
                        <label for="coWorkOrderFile">Upload Document</label>
                        <div class="dlp-upload-box">
                            <input class="dlp-file-input" id="coWorkOrderFile" name="work_order_documents[]" type="file" accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" multiple>
                            <span class="dlp-file-picker" aria-hidden="true"><i class="fa fa-upload"></i> Choose file</span>
                            <span class="dlp-file-name" aria-live="polite">JPG / PNG / PDF / DOCX / XLSX</span>
                        </div>
                    </div>
                </div>
            </fieldset>
            <div class="dlp-form-grid dlp-form-grid-spaced">
                <div class="dlp-form-group dlp-full">
                    <label for="coWorkOrderRemark">Remark</label>
                    <textarea class="form-control" id="coWorkOrderRemark" name="work_order_remark" rows="2" placeholder="[Remark]"><?= dlp_value($contractor, 'work_order_remark'); ?></textarea>
                </div>
            </div>
        </section>

        <section class="dlp-form-card" aria-labelledby="coNtpHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="coNtpHeading">Notice to Commencement / Notice to Proceed</h3>
            </div>
            <div class="dlp-form-grid">
                <fieldset class="dlp-choice dlp-full">
                    <legend>Notice Issued <span class="dlp-required">*</span></legend>
                    <div class="dlp-radio-group">
                        <label class="dlp-radio"><input type="radio" name="implementation_started" value="1"<?= dlp_checked($contractor, 'implementation_started', '1'); ?> required><span>Yes</span></label>
                        <label class="dlp-radio"><input type="radio" name="implementation_started" value="2"<?= dlp_checked($contractor, 'implementation_started', '2'); ?>><span>No</span></label>
                        <label class="dlp-radio"><input type="radio" name="implementation_started" value="3"<?= dlp_checked($contractor, 'implementation_started', '3'); ?>><span>Not Required</span></label>
                    </div>
                </fieldset>
            </div>
            <fieldset class="dlp-conditional" data-dlp-when="implementation_started" data-dlp-values="1" hidden disabled>
                <div class="dlp-form-grid">
                    <div class="dlp-form-group">
                        <label for="coNtpStart">Start Date <span class="dlp-required">*</span></label>
                        <input class="form-control" id="coNtpStart" name="implementation_start_date" type="date" value="<?= dlp_value($contractor, 'implementation_start_date'); ?>" required>
                    </div>
                    <div class="dlp-form-group">
                        <label for="coNtpCompletion">Completion Date <span class="dlp-required">*</span></label>
                        <input class="form-control" id="coNtpCompletion" name="implementation_completion_date" type="date" value="<?= dlp_value($contractor, 'implementation_completion_date'); ?>" required>
                    </div>
                    <div class="dlp-form-group dlp-full">
                        <label for="coNtpFile">Upload Document</label>
                        <div class="dlp-upload-box">
                            <input class="dlp-file-input" id="coNtpFile" name="implementation_documents[]" type="file" accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" multiple>
                            <span class="dlp-file-picker" aria-hidden="true"><i class="fa fa-upload"></i> Choose file</span>
                            <span class="dlp-file-name" aria-live="polite">JPG / PNG / PDF / DOCX / XLSX</span>
                        </div>
                    </div>
                </div>
            </fieldset>
            <div class="dlp-form-grid dlp-form-grid-spaced">
                <div class="dlp-form-group dlp-full">
                    <label for="coNtpRemark">Remark</label>
                    <textarea class="form-control" id="coNtpRemark" name="implementation_remark" rows="2" placeholder="[Remark]"><?= dlp_value($contractor, 'implementation_remark'); ?></textarea>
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
