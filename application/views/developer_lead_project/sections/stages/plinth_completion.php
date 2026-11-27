<article class="dlp-panel" id="dlpPanel-plinth-completion" data-dlp-panel="plinth-completion" hidden aria-labelledby="dlpStage4Heading">
    <nav class="dlp-stage-progress" aria-label="Process stages">
        <button type="button" class="dlp-progress-done" data-dlp-goto="allotment">1 · Allotment</button>
        <button type="button" class="dlp-progress-done" data-dlp-goto="dp-process">2 · DP Process</button>
        <button type="button" class="dlp-progress-current" data-dlp-goto="cc-substructure">3 · Substructure</button>
        <button type="button" class="dlp-progress-selected" data-dlp-goto="plinth-completion" aria-current="step">4 · Plinth Completion</button>
        <button type="button" data-dlp-goto="cc-superstructure">5 · Superstructure</button>
        <button type="button" data-dlp-goto="cc-mepf">6 · MEPF</button>
        <button type="button" data-dlp-goto="cc-mepf-stage-ii">7 · MEPF (Stage II)</button>
        <button type="button" data-dlp-goto="occupancy-certificate">8 · Occupancy Certificate</button>
    </nav>

    <form class="dlp-panel-card dlp-static-form" id="dlpStage4Form" method="post" action="<?= site_url('DeveloperLeadProject/savePlinthCompletion'); ?>" enctype="multipart/form-data" novalidate>
        <?= dlp_form_context($projectToken); ?>
        <header class="dlp-panel-heading">
            <div class="dlp-heading-title">
                <h2 id="dlpStage4Heading">Stage 4 · Plinth Completion</h2>
                <span class="dlp-status">Not Started</span>
            </div>
            <span class="dlp-last-updated">Last updated: [DD Mon YYYY, HH:MM] · by [Developer User]</span>
        </header>
        <p class="dlp-info-note">Upload final, approved versions only. Review rounds with GIFTCL and the PCC continue outside IIPMS. Stages can be updated in parallel.</p>

        <section class="dlp-form-card" aria-labelledby="dlpStage4aHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="dlpStage4aHeading">4(a) Application for Plinth Completion Certificate</h3>
                <span class="dlp-status">Not Started</span>
            </div>
            <div class="dlp-form-grid">
                <div class="dlp-form-group">
                    <label for="s4AppDate">Application Date <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s4AppDate" name="plinth_application_date" type="date" value="<?= dlp_value($plinthCompletion, 'plinth_application_date'); ?>" required>
                </div>
                <div class="dlp-form-group dlp-full">
                    <label for="s4AppFile">Application (attachment) <span class="dlp-required">*</span></label>
                    <div class="dlp-upload-box">
                        <input class="dlp-file-input" id="s4AppFile" name="plinth_application_file" type="file" accept=".pdf,.dwg,.zip">
                        <span class="dlp-file-picker" aria-hidden="true"><i class="fa fa-upload"></i> Choose file</span>
                        <span class="dlp-file-name" aria-live="polite">Form PC-A-01 · PDF / DWG / ZIP · max 50 MB</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="dlp-form-card" aria-labelledby="dlpStage4bHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="dlpStage4bHeading">4(b) Plinth Completion Certificate</h3>
                <span class="dlp-status">Not Started</span>
            </div>
            <div class="dlp-form-grid">
                <div class="dlp-form-group">
                    <label for="s4Easting">Plinth Co-ordinates – Easting <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s4Easting" name="plinth_easting" type="text" value="<?= dlp_value($plinthCompletion, 'plinth_easting'); ?>" placeholder="[Easting]" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s4Northing">Plinth Co-ordinates – Northing <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s4Northing" name="plinth_northing" type="text" value="<?= dlp_value($plinthCompletion, 'plinth_northing'); ?>" placeholder="[Northing]" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s4Level">Plinth Level (m) <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s4Level" name="plinth_level" type="number" value="<?= dlp_value($plinthCompletion, 'plinth_level'); ?>" step="0.01" placeholder="[Level]" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s4VerifiedBy">Verified By <span class="dlp-required">*</span></label>
                    <select class="form-control" id="s4VerifiedBy" name="plinth_verified_by" required>
                        <option value="">Select officer</option>
                        <option value="giftcl_officer"<?= dlp_selected($plinthCompletion, 'plinth_verified_by', 'giftcl_officer'); ?>>GIFTCL Officer</option>
                        <option value="pcc_structural"<?= dlp_selected($plinthCompletion, 'plinth_verified_by', 'pcc_structural'); ?>>PCC – Structural</option>
                    </select>
                </div>
                <div class="dlp-form-group">
                    <label for="s4CertNo">Plinth Completion Certificate No.</label>
                    <input class="form-control" id="s4CertNo" name="plinth_certificate_number" type="text" value="<?= dlp_value($plinthCompletion, 'plinth_certificate_number'); ?>" placeholder="[Certificate No.]">
                </div>
                <div class="dlp-form-group">
                    <label for="s4CertDate">Plinth Completion Certificate Date <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s4CertDate" name="plinth_certificate_date" type="date" value="<?= dlp_value($plinthCompletion, 'plinth_certificate_date'); ?>" required>
                </div>
                <div class="dlp-form-group dlp-full">
                    <label for="s4CertFile">Plinth Completion Certificate (copy) <span class="dlp-required">*</span></label>
                    <div class="dlp-upload-box">
                        <input class="dlp-file-input" id="s4CertFile" name="plinth_certificate_file" type="file" accept=".pdf,.dwg,.zip">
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

</article>
