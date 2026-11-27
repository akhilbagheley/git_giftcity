<article class="dlp-panel" id="dlpPanel-dp-process" data-dlp-panel="dp-process" hidden aria-labelledby="dlpStage2Heading">
    <nav class="dlp-stage-progress" aria-label="Process stages">
        <button type="button" class="dlp-progress-done" data-dlp-goto="allotment">1 · Allotment</button>
        <button type="button" class="dlp-progress-done dlp-progress-selected" data-dlp-goto="dp-process" aria-current="step">2 · DP Process</button>
        <button type="button" class="dlp-progress-current" data-dlp-goto="cc-substructure">3 · Substructure</button>
        <button type="button" data-dlp-goto="plinth-completion">4 · Plinth Completion</button>
        <button type="button" data-dlp-goto="cc-superstructure">5 · Superstructure</button>
        <button type="button" data-dlp-goto="cc-mepf">6 · MEPF</button>
        <button type="button" data-dlp-goto="cc-mepf-stage-ii">7 · MEPF (Stage II)</button>
        <button type="button" data-dlp-goto="occupancy-certificate">8 · Occupancy Certificate</button>
    </nav>

    <form class="dlp-panel-card dlp-static-form" id="dlpStage2Form" method="post" action="" enctype="multipart/form-data" novalidate>
        <header class="dlp-panel-heading">
            <div class="dlp-heading-title">
                <h2 id="dlpStage2Heading">Stage 2 · DP Process</h2>
                <span class="dlp-status dlp-status-approved">Verified</span>
            </div>
            <span class="dlp-last-updated">Last updated: [DD Mon YYYY, HH:MM] · by [Developer User]</span>
        </header>
        <p class="dlp-info-note">Upload final, approved versions only. Review rounds with GIFTCL and the PCC continue outside IIPMS. Stages can be updated in parallel.</p>

        <section class="dlp-form-card" aria-labelledby="dlpStage2aHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="dlpStage2aHeading">2(a) Infra UDAS (UDAS – Infra)</h3>
                <span class="dlp-status dlp-status-approved">Verified</span>
            </div>
            <div class="dlp-form-grid">
                <div class="dlp-form-group">
                    <label for="s2InfraDate">Date Received from GIFTCL <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s2InfraDate" name="infra_udas_received_date" type="date" required>
                </div>
                <div class="dlp-form-group dlp-full">
                    <label for="s2InfraFile">UDAS – Infra <span class="dlp-required">*</span></label>
                    <div class="dlp-upload-box">
                        <input class="dlp-file-input" id="s2InfraFile" name="udas_infra_file" type="file" accept=".pdf,.dwg,.zip" required>
                        <span class="dlp-file-picker" aria-hidden="true"><i class="fa fa-upload"></i> Choose file</span>
                        <span class="dlp-file-name" aria-live="polite">PDF / DWG / ZIP · max 50 MB</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="dlp-form-card" aria-labelledby="dlpStage2bHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="dlpStage2bHeading">2(b) Activities Prior to Development Permission</h3>
                <span class="dlp-status dlp-status-approved">Verified</span>
            </div>
            <div class="dlp-form-grid">
                <div class="dlp-form-group">
                    <label for="s2Architect">Architect (accredited) <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s2Architect" name="architect" type="text" placeholder="[Firm name]" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s2Structural">Structural Design Consultant (accredited) <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s2Structural" name="structural_consultant" type="text" placeholder="[Firm name]" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s2Mepf">MEPF Design Consultant (accredited) <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s2Mepf" name="mepf_consultant" type="text" placeholder="[Firm name]" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s2GreenBuilding">Green Building Consultant (accredited) <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s2GreenBuilding" name="green_building_consultant" type="text" placeholder="[Firm name]" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s2Pmc">Project Management Consultant (accredited) <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s2Pmc" name="project_management_consultant" type="text" placeholder="[Firm name]" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s2WorkshopDate">Design Workshop Date(s) with GIFTCL</label>
                    <input class="form-control" id="s2WorkshopDate" name="design_workshop_date" type="date">
                </div>
                <div class="dlp-form-group">
                    <label for="s2OdasDate">ODAS Final (Positive) Report Date <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s2OdasDate" name="odas_report_date" type="date" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s2FireNocNo">Provisional Fire NOC No. <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s2FireNocNo" name="fire_noc_number" type="text" placeholder="[NOC No.]" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s2FireNocDate">Provisional Fire NOC Date <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s2FireNocDate" name="fire_noc_date" type="date" required>
                </div>
            </div>
        </section>

        <section class="dlp-form-card" aria-labelledby="dlpStage2cHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="dlpStage2cHeading">2(c) Appointment of PCC (Structure &amp; MEPF)</h3>
                <span class="dlp-status dlp-status-approved">Verified</span>
            </div>
            <p class="dlp-info-note">PCCs are appointed by GIFTCL to proof-check Structural (Building &amp; Façade) and MEPF design.</p>
            <div class="dlp-form-grid">
                <div class="dlp-form-group">
                    <label for="s2PccStructural">PCC – Structural (Building &amp; Façade) <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s2PccStructural" name="pcc_structural" type="text" placeholder="[Accredited consultant]" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s2PccMepf">PCC – MEPF <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s2PccMepf" name="pcc_mepf" type="text" placeholder="[Accredited consultant]" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s2PccAppointed">Appointed by GIFTCL on <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s2PccAppointed" name="pcc_appointment_date" type="date" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s2PccContractEnd">Contract End Date <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s2PccContractEnd" name="pcc_contract_end_date" type="date" required>
                </div>
                <div class="dlp-form-group dlp-full">
                    <label for="s2NtpFile">NTP / NTC – PCC Consultants (copy) <span class="dlp-required">*</span></label>
                    <div class="dlp-upload-box">
                        <input class="dlp-file-input" id="s2NtpFile" name="ntp_ntc_file" type="file" accept=".pdf,.dwg,.zip" required>
                        <span class="dlp-file-picker" aria-hidden="true"><i class="fa fa-upload"></i> Choose file</span>
                        <span class="dlp-file-name" aria-live="polite">PDF / DWG / ZIP · max 50 MB</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="dlp-form-card" aria-labelledby="dlpStage2dHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="dlpStage2dHeading">2(d) DP Process</h3>
                <span class="dlp-status dlp-status-approved">Verified</span>
            </div>
            <div class="dlp-form-grid">
                <div class="dlp-form-group">
                    <label for="s2DpNo">DP No. <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s2DpNo" name="dp_number" type="text" placeholder="[DP No.]" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s2DpIssueDate">DP Issue Date <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s2DpIssueDate" name="dp_issue_date" type="date" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s2CommitteeDate">Development Committee Meeting Date</label>
                    <input class="form-control" id="s2CommitteeDate" name="development_committee_date" type="date">
                </div>
                <div class="dlp-form-group">
                    <label for="s2RevisedDpDate">Revised DP Date</label>
                    <input class="form-control" id="s2RevisedDpDate" name="revised_dp_date" type="date">
                </div>
                <div class="dlp-form-group dlp-full">
                    <label for="s2RevisedDpFile">Revised DP (copy)</label>
                    <div class="dlp-upload-box">
                        <input class="dlp-file-input" id="s2RevisedDpFile" name="revised_dp_file" type="file" accept=".pdf,.dwg,.zip">
                        <span class="dlp-file-picker" aria-hidden="true"><i class="fa fa-upload"></i> Choose file</span>
                        <span class="dlp-file-name" aria-live="polite">PDF / DWG / ZIP · max 50 MB</span>
                    </div>
                </div>
            </div>
        </section>

        <div class="dlp-form-actions">
            <span class="dlp-save-notice" role="status" hidden></span>
            <button type="button" class="btn dlp-btn-outline" data-dlp-draft>Save Draft</button>
            <button type="submit" class="btn dlp-btn-primary">Submit Final Documents</button>
        </div>
    </form>

    <section class="dlp-scrutiny" aria-labelledby="dlpStage2VerifyHeading">
        <div class="dlp-scrutiny-heading">
            <h3 id="dlpStage2VerifyHeading">GIFTCL Verification</h3>
            <span>Visible to GIFTCL users only</span>
        </div>
        <div class="dlp-scrutiny-actions"><button type="button" class="btn dlp-btn-approve">Mark as Verified</button></div>
    </section>
</article>
