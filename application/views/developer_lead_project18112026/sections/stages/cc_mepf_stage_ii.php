<article class="dlp-panel" id="dlpPanel-cc-mepf-stage-ii" data-dlp-panel="cc-mepf-stage-ii" hidden aria-labelledby="dlpStage7Heading">
    <nav class="dlp-stage-progress" aria-label="Process stages">
        <button type="button" class="dlp-progress-done" data-dlp-goto="allotment">1 · Allotment</button>
        <button type="button" class="dlp-progress-done" data-dlp-goto="dp-process">2 · DP Process</button>
        <button type="button" class="dlp-progress-current" data-dlp-goto="cc-substructure">3 · Substructure</button>
        <button type="button" data-dlp-goto="plinth-completion">4 · Plinth Completion</button>
        <button type="button" data-dlp-goto="cc-superstructure">5 · Superstructure</button>
        <button type="button" data-dlp-goto="cc-mepf">6 · MEPF</button>
        <button type="button" class="dlp-progress-selected" data-dlp-goto="cc-mepf-stage-ii" aria-current="step">7 · MEPF (Stage II)</button>
        <button type="button" data-dlp-goto="occupancy-certificate">8 · Occupancy Certificate</button>
    </nav>

    <form class="dlp-panel-card dlp-static-form" id="dlpStage7Form" method="post" action="" enctype="multipart/form-data" novalidate>
        <header class="dlp-panel-heading">
            <div class="dlp-heading-title">
                <h2 id="dlpStage7Heading">Stage 7 · CC – MEPF (Stage II)</h2>
                <span class="dlp-status">Not Started</span>
            </div>
            <span class="dlp-last-updated">Last updated: [DD Mon YYYY, HH:MM] · by [Developer User]</span>
        </header>
        <p class="dlp-info-note">Upload final, approved versions only. Review rounds with GIFTCL and the PCC continue outside IIPMS. Stages can be updated in parallel.</p>

        <section class="dlp-form-card" aria-labelledby="dlpStage7aHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="dlpStage7aHeading">Commencement Certificate – MEPF (Stage II)</h3>
                <span class="dlp-status">Not Started</span>
            </div>
            <div class="dlp-form-grid">
                <div class="dlp-form-group">
                    <label for="s7AppDate">Application Date <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s7AppDate" name="mepf2_application_date" type="date" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s7CcDate">Certificate (CC) Date</label>
                    <input class="form-control" id="s7CcDate" name="mepf2_cc_date" type="date">
                </div>
                <div class="dlp-form-group dlp-full">
                    <label for="s7AppFile">Application (attachment) <span class="dlp-required">*</span></label>
                    <div class="dlp-upload-box">
                        <input class="dlp-file-input" id="s7AppFile" name="mepf2_application_file" type="file" accept=".pdf,.dwg,.zip" required>
                        <span class="dlp-file-picker" aria-hidden="true"><i class="fa fa-upload"></i> Choose file</span>
                        <span class="dlp-file-name" aria-live="polite">Form CC-A-01 · PDF / DWG / ZIP · max 50 MB</span>
                    </div>
                </div>
                <div class="dlp-form-group dlp-full">
                    <label for="s7CertFile">Certificate Copy</label>
                    <div class="dlp-upload-box">
                        <input class="dlp-file-input" id="s7CertFile" name="mepf2_certificate_file" type="file" accept=".pdf,.dwg,.zip">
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

    <section class="dlp-scrutiny" aria-labelledby="dlpStage7VerifyHeading">
        <div class="dlp-scrutiny-heading">
            <h3 id="dlpStage7VerifyHeading">GIFTCL Verification</h3>
            <span>Visible to GIFTCL users only</span>
        </div>
        <div class="dlp-scrutiny-actions"><button type="button" class="btn dlp-btn-approve">Mark as Verified</button></div>
    </section>
</article>
