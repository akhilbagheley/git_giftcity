<article class="dlp-panel" id="dlpPanel-cc-substructure" data-dlp-panel="cc-substructure" hidden aria-labelledby="dlpStage3Heading">
    <nav class="dlp-stage-progress" aria-label="Process stages">
        <button type="button" class="dlp-progress-done" data-dlp-goto="allotment">1 · Allotment</button>
        <button type="button" class="dlp-progress-done" data-dlp-goto="dp-process">2 · DP Process</button>
        <button type="button" class="dlp-progress-current dlp-progress-selected" data-dlp-goto="cc-substructure" aria-current="step">3 · Substructure</button>
        <button type="button" data-dlp-goto="plinth-completion">4 · Plinth Completion</button>
        <button type="button" data-dlp-goto="cc-superstructure">5 · Superstructure</button>
        <button type="button" data-dlp-goto="cc-mepf">6 · MEPF</button>
        <button type="button" data-dlp-goto="cc-mepf-stage-ii">7 · MEPF (Stage II)</button>
        <button type="button" data-dlp-goto="occupancy-certificate">8 · Occupancy Certificate</button>
    </nav>

    <form class="dlp-panel-card dlp-static-form" id="dlpStage3Form" method="post" action="<?= site_url('DeveloperLeadProject/saveCcSubstructure'); ?>" enctype="multipart/form-data" novalidate>
        <?= dlp_form_context($projectToken); ?>
        <header class="dlp-panel-heading">
            <div class="dlp-heading-title">
                <h2 id="dlpStage3Heading">Stage 3 · CC – Substructure</h2>
                <span class="dlp-status dlp-status-in-review">In Progress</span>
            </div>
            <span class="dlp-last-updated">Last updated: [DD Mon YYYY, HH:MM] · by [Developer User]</span>
        </header>
        <p class="dlp-info-note">Upload final, approved versions only. Review rounds with GIFTCL and the PCC continue outside IIPMS. Stages can be updated in parallel.</p>

        <section class="dlp-form-card" aria-labelledby="dlpStage3AppHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="dlpStage3AppHeading">CC Application – Sub-structure</h3>
                <span class="dlp-status dlp-status-in-review">In Progress</span>
            </div>
            <div class="dlp-register-scroll">
                <table class="dlp-register-table dlp-checklist-table">
                    <thead>
                        <tr><th scope="col">Document / Deliverable</th><th scope="col">Form / Reference</th><th scope="col">File</th><th scope="col">Status</th><th scope="col">Action</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Indemnity Bond</td>
                            <td>Annexure 9 · original</td>
                            <td><span class="dlp-file-link">[file.pdf]</span></td>
                            <td><span class="dlp-badge dlp-badge-info">Uploaded</span></td>
                            <td><button type="button" class="dlp-table-btn">View</button></td>
                        </tr>
                        <tr>
                            <td>Construction Manual &amp; Methodology</td>
                            <td>Annexure 11 · Developer + PMC</td>
                            <td><span class="dlp-file-link">[file.pdf]</span></td>
                            <td><span class="dlp-badge dlp-badge-info">Uploaded</span></td>
                            <td><button type="button" class="dlp-table-btn">View</button></td>
                        </tr>
                        <tr>
                            <td>Certificate of Design Team (Structure DC, MEPF DC, PMC)</td>
                            <td>Form CC-A-02 / CC-A-03</td>
                            <td><span class="dlp-file-link">[file.pdf]</span></td>
                            <td><span class="dlp-badge dlp-badge-info">Uploaded</span></td>
                            <td><button type="button" class="dlp-table-btn">View</button></td>
                        </tr>
                        <tr>
                            <td>Green Building – application, compliance &amp; feasibility report</td>
                            <td>Application No.</td>
                            <td><span class="dlp-file-link">[file.pdf]</span></td>
                            <td><span class="dlp-badge dlp-badge-success">Verified</span></td>
                            <td><button type="button" class="dlp-table-btn">View</button></td>
                        </tr>
                        <tr>
                            <td>EHS Manual, Rainwater Harvesting Plan &amp; EC compliance action plan</td>
                            <td>Site-specific</td>
                            <td><span class="dlp-file-link">[file.pdf]</span></td>
                            <td><span class="dlp-badge dlp-badge-info">Uploaded</span></td>
                            <td><button type="button" class="dlp-table-btn">View</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="dlp-form-card" aria-labelledby="dlpStage31Heading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="dlpStage31Heading">3.1 Foundation Only</h3>
                <span class="dlp-status dlp-status-in-review">In Progress</span>
            </div>
            <div class="dlp-form-grid">
                <div class="dlp-form-group">
                    <label for="s3FoundationAppDate">Application Date <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s3FoundationAppDate" name="foundation_application_date" type="date" value="<?= dlp_value($ccSubstructure, 'foundation_application_date'); ?>" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s3FoundationIssueDate">Issue Date</label>
                    <input class="form-control" id="s3FoundationIssueDate" name="foundation_issue_date" type="date" value="<?= dlp_value($ccSubstructure, 'foundation_issue_date'); ?>">
                </div>
                <div class="dlp-form-group dlp-full">
                    <label for="s3FoundationAppFile">Application (attachment) <span class="dlp-required">*</span></label>
                    <div class="dlp-upload-box">
                        <input class="dlp-file-input" id="s3FoundationAppFile" name="foundation_application_file" type="file" accept=".pdf,.dwg,.zip">
                        <span class="dlp-file-picker" aria-hidden="true"><i class="fa fa-upload"></i> Choose file</span>
                        <span class="dlp-file-name" aria-live="polite">Form CC-A-01 · PDF / DWG / ZIP · max 50 MB</span>
                    </div>
                </div>
                <div class="dlp-form-group dlp-full">
                    <label for="s3FoundationCertFile">Certificate Copy</label>
                    <div class="dlp-upload-box">
                        <input class="dlp-file-input" id="s3FoundationCertFile" name="foundation_certificate_file" type="file" accept=".pdf,.dwg,.zip">
                        <span class="dlp-file-picker" aria-hidden="true"><i class="fa fa-upload"></i> Choose file</span>
                        <span class="dlp-file-name" aria-live="polite">PDF / DWG / ZIP · max 50 MB</span>
                    </div>
                </div>
            </div>
            <div class="dlp-register-scroll">
                <table class="dlp-register-table dlp-checklist-table">
                    <thead>
                        <tr><th scope="col">Document / Deliverable</th><th scope="col">Form / Reference</th><th scope="col">File</th><th scope="col">Status</th><th scope="col">Action</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>DBR (Design Basis Report) – Structural &amp; Soil Report</td>
                            <td>PCC-approved final</td>
                            <td><span class="dlp-file-link">[DBR_Soil_Report.pdf]</span></td>
                            <td><span class="dlp-badge dlp-badge-success">Verified</span></td>
                            <td><button type="button" class="dlp-table-btn">View</button></td>
                        </tr>
                        <tr>
                            <td>Framing Plan</td>
                            <td>Structural DC</td>
                            <td><span class="dlp-file-link">[Framing_Plan.pdf]</span></td>
                            <td><span class="dlp-badge dlp-badge-success">Verified</span></td>
                            <td><button type="button" class="dlp-table-btn">View</button></td>
                        </tr>
                        <tr>
                            <td>Software Models</td>
                            <td>ETABS / SAFE</td>
                            <td><span class="dlp-file-link">[Foundation_Model_final.zip]</span></td>
                            <td><span class="dlp-badge dlp-badge-info">Uploaded</span></td>
                            <td><button type="button" class="dlp-table-btn">View</button></td>
                        </tr>
                        <tr>
                            <td>GFC Drawings – Foundation</td>
                            <td>Annexure 18 · PCC approved</td>
                            <td><span class="dlp-file-link">[GFC_Foundation.pdf]</span></td>
                            <td><span class="dlp-badge dlp-badge-info">Uploaded</span></td>
                            <td><button type="button" class="dlp-table-btn">View</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="dlp-form-grid dlp-form-grid-spaced">
                <div class="dlp-form-group">
                    <label for="s3FoundationSlabDate">Foundation Slab Casting Intimation Date</label>
                    <input class="form-control" id="s3FoundationSlabDate" name="foundation_slab_intimation_date" type="date" value="<?= dlp_value($ccSubstructure, 'foundation_slab_intimation_date'); ?>">
                    <small>≥ 15 days before casting</small>
                </div>
            </div>
        </section>

        <section class="dlp-form-card" aria-labelledby="dlpStage32Heading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="dlpStage32Heading">3.2 Above Foundation to Plinth</h3>
                <span class="dlp-status">Pending</span>
            </div>
            <div class="dlp-register-scroll">
                <table class="dlp-register-table dlp-checklist-table">
                    <thead>
                        <tr><th scope="col">Document / Deliverable</th><th scope="col">Form / Reference</th><th scope="col">File</th><th scope="col">Status</th><th scope="col">Action</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Software Models</td>
                            <td>ETABS / SAFE</td>
                            <td><span class="dlp-file-empty" data-dlp-file-name>No file</span></td>
                            <td><span class="dlp-badge dlp-badge-muted">Pending</span></td>
                            <td><label class="dlp-table-btn dlp-table-btn-primary"><input class="dlp-native-upload" name="plinth_software_models" type="file" accept=".pdf,.dwg,.zip">Upload</label></td>
                        </tr>
                        <tr>
                            <td>GFC Drawings – Foundation to Plinth</td>
                            <td>Annexure 18 · PCC approved</td>
                            <td><span class="dlp-file-empty" data-dlp-file-name>No file</span></td>
                            <td><span class="dlp-badge dlp-badge-muted">Pending</span></td>
                            <td><label class="dlp-table-btn dlp-table-btn-primary"><input class="dlp-native-upload" name="plinth_gfc_drawings" type="file" accept=".pdf,.dwg,.zip">Upload</label></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="dlp-form-grid dlp-form-grid-spaced">
                <div class="dlp-form-group">
                    <label for="s3PlinthSlabDate">Basement / Plinth Slab Casting Intimation Date</label>
                    <input class="form-control" id="s3PlinthSlabDate" name="plinth_slab_intimation_date" type="date" value="<?= dlp_value($ccSubstructure, 'plinth_slab_intimation_date'); ?>">
                    <small>≥ 15 days before casting</small>
                </div>
            </div>
        </section>

        <section class="dlp-form-card" aria-labelledby="dlpStage3CommencementHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="dlpStage3CommencementHeading">Commencement of Construction</h3>
                <span class="dlp-status">Pending</span>
            </div>
            <p class="dlp-info-note">No structural work may start before the CC. If GIFT UDA / GIFT SEZ does not respond within 7 days of the intimation, work may commence.</p>
            <div class="dlp-form-grid">
                <div class="dlp-form-group">
                    <label for="s3IntimationDate">Intimation of Commencement Date <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s3IntimationDate" name="commencement_intimation_date" type="date" value="<?= dlp_value($ccSubstructure, 'commencement_intimation_date'); ?>" required>
                    <small>≥ 7 working days before start</small>
                </div>
                <div class="dlp-form-group">
                    <label for="s3StartDate">Construction Start Date <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s3StartDate" name="construction_start_date" type="date" value="<?= dlp_value($ccSubstructure, 'construction_start_date'); ?>" required>
                </div>
                <div class="dlp-form-group dlp-full">
                    <label for="s3IntimationFile">Intimation of Commencement of Construction (Developer + Architect) <span class="dlp-required">*</span></label>
                    <div class="dlp-upload-box">
                        <input class="dlp-file-input" id="s3IntimationFile" name="commencement_intimation_file" type="file" accept=".pdf,.dwg,.zip">
                        <span class="dlp-file-picker" aria-hidden="true"><i class="fa fa-upload"></i> Choose file</span>
                        <span class="dlp-file-name" aria-live="polite">Annexure 10</span>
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
