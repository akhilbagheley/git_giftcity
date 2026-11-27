<article class="dlp-panel" id="dlpPanel-allotment" data-dlp-panel="allotment" hidden aria-labelledby="dlpStage1Heading">
    <nav class="dlp-stage-progress" aria-label="Process stages">
        <button type="button" class="dlp-progress-done dlp-progress-selected" data-dlp-goto="allotment" aria-current="step">1 · Allotment</button>
        <button type="button" class="dlp-progress-done" data-dlp-goto="dp-process">2 · DP Process</button>
        <button type="button" class="dlp-progress-current" data-dlp-goto="cc-substructure">3 · Substructure</button>
        <button type="button" data-dlp-goto="plinth-completion">4 · Plinth Completion</button>
        <button type="button" data-dlp-goto="cc-superstructure">5 · Superstructure</button>
        <button type="button" data-dlp-goto="cc-mepf">6 · MEPF</button>
        <button type="button" data-dlp-goto="cc-mepf-stage-ii">7 · MEPF (Stage II)</button>
        <button type="button" data-dlp-goto="occupancy-certificate">8 · Occupancy Certificate</button>
    </nav>

    <form class="dlp-panel-card dlp-static-form" id="dlpStage1Form" method="post" action="<?= site_url('DeveloperLeadProject/saveAllotment'); ?>" enctype="multipart/form-data" novalidate>
        <?= dlp_form_context($projectToken); ?>
        <header class="dlp-panel-heading">
            <div class="dlp-heading-title">
                <h2 id="dlpStage1Heading">Stage 1 · Allotment</h2>
                <span class="dlp-status dlp-status-approved">Verified</span>
            </div>
            <span class="dlp-last-updated">Last updated: [DD Mon YYYY, HH:MM] · by [Developer User]</span>
        </header>
        <p class="dlp-info-note">Upload final, approved versions only. Review rounds with GIFTCL and the PCC continue outside IIPMS. Stages can be updated in parallel.</p>

        <section class="dlp-form-card" aria-labelledby="dlpStage1aHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="dlpStage1aHeading">1(a) Allotment – LOA / PLOA</h3>
                <span class="dlp-status dlp-status-approved">Verified</span>
            </div>
            <p class="dlp-info-note">Development work is initiated through a project-wise RFP issued by GIFTCL / GIFT SEZ, followed by the LOA (Non-SEZ) or PLOA (SEZ).</p>
            <div class="dlp-form-grid">
                <div class="dlp-form-group">
                    <label for="s1RfpRef">RFP / Advertisement Ref. No. <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s1RfpRef" name="rfp_reference" type="text" value="<?= dlp_value($allotment, 'rfp_reference'); ?>" placeholder="[RFP reference]" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s1LetterType">Letter Type <span class="dlp-required">*</span></label>
                    <select class="form-control" id="s1LetterType" name="letter_type" required>
                        <option value="">LOA (Non-SEZ) / PLOA (SEZ)</option>
                        <option value="loa"<?= dlp_selected($allotment, 'letter_type', 'loa'); ?>>LOA (Non-SEZ)</option>
                        <option value="ploa"<?= dlp_selected($allotment, 'letter_type', 'ploa'); ?>>PLOA (SEZ)</option>
                    </select>
                </div>
                <div class="dlp-form-group">
                    <label for="s1LoaNo">LOA / PLOA No. <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s1LoaNo" name="loa_number" type="text" value="<?= dlp_value($allotment, 'loa_number'); ?>" placeholder="[Reference No.]" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s1LoaDate">LOA / PLOA Issue Date <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s1LoaDate" name="loa_issue_date" type="date" value="<?= dlp_value($allotment, 'loa_issue_date'); ?>" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s1DevRights">Development Rights / BUA (sq m) <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s1DevRights" name="development_rights_bua" type="text" value="<?= dlp_value($allotment, 'development_rights_bua'); ?>" placeholder="[As per approved UDAS]" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s1DpDueDate">DP Due Date <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s1DpDueDate" name="dp_due_date" type="date" value="<?= dlp_value($allotment, 'dp_due_date'); ?>" required>
                    <small>As per timeline in LOA / PLOA</small>
                </div>
                <div class="dlp-form-group dlp-full">
                    <label for="s1LoaFile">LOA / PLOA (true / attested copy) <span class="dlp-required">*</span></label>
                    <div class="dlp-upload-box">
                        <input class="dlp-file-input" id="s1LoaFile" name="loa_file" type="file" accept=".pdf,.dwg,.zip">
                        <span class="dlp-file-picker" aria-hidden="true"><i class="fa fa-upload"></i> Choose file</span>
                        <span class="dlp-file-name" aria-live="polite">PDF / DWG / ZIP · max 50 MB</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="dlp-form-card" aria-labelledby="dlpStage1bHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="dlpStage1bHeading">1(b) Building UDAS (UDAS – Arch)</h3>
                <span class="dlp-status dlp-status-approved">Verified</span>
            </div>
            <div class="dlp-form-grid">
                <div class="dlp-form-group">
                    <label for="s1UdasDate">Date Received from GIFTCL <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s1UdasDate" name="udas_received_date" type="date" value="<?= dlp_value($allotment, 'udas_received_date'); ?>" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s1MaxBua">Max. Allowable BUA (sq m) <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s1MaxBua" name="max_allowable_bua" type="number" value="<?= dlp_value($allotment, 'max_allowable_bua'); ?>" min="0" step="0.01" placeholder="[Area]" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s1Footprint">Footprint Area (sq m)</label>
                    <input class="form-control" id="s1Footprint" name="footprint_area" type="number" value="<?= dlp_value($allotment, 'footprint_area'); ?>" min="0" step="0.01" placeholder="[Area]">
                </div>
                <div class="dlp-form-group">
                    <label for="s1Basement">Basement Area (sq m)</label>
                    <input class="form-control" id="s1Basement" name="basement_area" type="number" value="<?= dlp_value($allotment, 'basement_area'); ?>" min="0" step="0.01" placeholder="[Area]">
                </div>
                <div class="dlp-form-group">
                    <label for="s1MaxHeight">Max. Building Height (m) <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s1MaxHeight" name="max_building_height" type="number" value="<?= dlp_value($allotment, 'max_building_height'); ?>" min="0" step="0.01" placeholder="[Height]" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s1Margins">Streetscape Margins – Front / Rear / Side (m)</label>
                    <input class="form-control" id="s1Margins" name="streetscape_margins" type="text" value="<?= dlp_value($allotment, 'streetscape_margins'); ?>" placeholder="[e.g. 18 / 20 / 22]">
                </div>
                <div class="dlp-form-group dlp-full">
                    <label for="s1Guidelines">Guidelines received from GIFTCL</label>
                    <select class="form-control" id="s1Guidelines" name="guidelines[]" multiple="multiple" data-dlp-placeholder="GIFT DCR · DP/CC/OC drawing templates · Green Building · EHS/ECBC/DMP/RWH · Signage · Interior works">
                        <option value="gift_dcr"<?= dlp_selected_multiple($allotment, 'guidelines', 'gift_dcr'); ?>>GIFT DCR</option>
                        <option value="drawing_templates"<?= dlp_selected_multiple($allotment, 'guidelines', 'drawing_templates'); ?>>DP/CC/OC drawing templates</option>
                        <option value="green_building"<?= dlp_selected_multiple($allotment, 'guidelines', 'green_building'); ?>>Green Building</option>
                        <option value="ehs_ecbc_dmp_rwh"<?= dlp_selected_multiple($allotment, 'guidelines', 'ehs_ecbc_dmp_rwh'); ?>>EHS/ECBC/DMP/RWH</option>
                        <option value="signage"<?= dlp_selected_multiple($allotment, 'guidelines', 'signage'); ?>>Signage</option>
                        <option value="interior_works"<?= dlp_selected_multiple($allotment, 'guidelines', 'interior_works'); ?>>Interior works</option>
                    </select>
                </div>
                <div class="dlp-form-group dlp-full">
                    <label for="s1UdasFile">UDAS – Arch <span class="dlp-required">*</span></label>
                    <div class="dlp-upload-box">
                        <input class="dlp-file-input" id="s1UdasFile" name="udas_arch_file" type="file" accept=".pdf,.dwg,.zip">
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
