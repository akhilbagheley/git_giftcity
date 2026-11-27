<article class="dlp-panel" id="dlpPanel-occupancy-certificate" data-dlp-panel="occupancy-certificate" hidden aria-labelledby="dlpStage8Heading">
    <nav class="dlp-stage-progress" aria-label="Process stages">
        <button type="button" class="dlp-progress-done" data-dlp-goto="allotment">1 · Allotment</button>
        <button type="button" class="dlp-progress-done" data-dlp-goto="dp-process">2 · DP Process</button>
        <button type="button" class="dlp-progress-current" data-dlp-goto="cc-substructure">3 · Substructure</button>
        <button type="button" data-dlp-goto="plinth-completion">4 · Plinth Completion</button>
        <button type="button" data-dlp-goto="cc-superstructure">5 · Superstructure</button>
        <button type="button" data-dlp-goto="cc-mepf">6 · MEPF</button>
        <button type="button" data-dlp-goto="cc-mepf-stage-ii">7 · MEPF (Stage II)</button>
        <button type="button" class="dlp-progress-selected" data-dlp-goto="occupancy-certificate" aria-current="step">8 · Occupancy Certificate</button>
    </nav>

    <form class="dlp-panel-card dlp-static-form" id="dlpStage8Form" method="post" action="" enctype="multipart/form-data" novalidate>
        <header class="dlp-panel-heading">
            <div class="dlp-heading-title">
                <h2 id="dlpStage8Heading">Stage 8 · Occupancy Certificate</h2>
                <span class="dlp-status">Not Started</span>
            </div>
            <span class="dlp-last-updated">Last updated: [DD Mon YYYY, HH:MM] · by [Developer User]</span>
        </header>
        <p class="dlp-info-note">Upload final, approved versions only. Review rounds with GIFTCL and the PCC continue outside IIPMS. Stages can be updated in parallel.</p>

        <section class="dlp-form-card" aria-labelledby="dlpStage8aHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="dlpStage8aHeading">8(a) Final Inspection</h3>
                <span class="dlp-status">Not Started</span>
            </div>
            <div class="dlp-form-grid">
                <div class="dlp-form-group">
                    <label for="s8VisitDate">Site Visit Date (PCC + GIFTCL) <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s8VisitDate" name="oc_site_visit_date" type="date" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s8ReportDate">Site Visit Compliance Report Shared On</label>
                    <input class="form-control" id="s8ReportDate" name="oc_report_shared_date" type="date">
                </div>
                <div class="dlp-form-group">
                    <label for="s8ComplianceDate">Compliances Submitted On</label>
                    <input class="form-control" id="s8ComplianceDate" name="oc_compliance_date" type="date">
                </div>
                <div class="dlp-form-group">
                    <label for="s8NocDate">NOC Issued by PCC &amp; GIFTCL On</label>
                    <input class="form-control" id="s8NocDate" name="oc_noc_date" type="date">
                </div>
            </div>
        </section>

        <section class="dlp-form-card" aria-labelledby="dlpStage8bHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="dlpStage8bHeading">8(b) NOC Submissions</h3>
                <span class="dlp-status">Not Started</span>
            </div>
            <div class="dlp-form-grid">
                <div class="dlp-form-group">
                    <label for="s8LiftDate">Lift Licence (Chief Inspector of Lifts) – Submission Date <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s8LiftDate" name="lift_licence_date" type="date" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s8FireDate">Fire Safety Certificate (Chief Fire Officer) – Submission Date <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s8FireDate" name="fire_safety_date" type="date" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s8ElectricalDate">Chief Electrical Inspector Certificate – Submission Date <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s8ElectricalDate" name="electrical_inspector_date" type="date" required>
                </div>
            </div>
        </section>

        <section class="dlp-form-card" aria-labelledby="dlpStage8cHeading">
            <div class="dlp-section-head">
                <h3 class="dlp-card-heading" id="dlpStage8cHeading">8(c) Occupancy Certificate Issued</h3>
                <span class="dlp-status">Not Started</span>
            </div>
            <p class="dlp-info-note">After the OC, the Developer executes and registers a lease deed with GIFTCL / GIFT SEZ.</p>
            <div class="dlp-form-grid">
                <div class="dlp-form-group">
                    <label for="s8Authority">Competent Authority <span class="dlp-required">*</span></label>
                    <select class="form-control" id="s8Authority" name="oc_authority" required>
                        <option value="">GIFT UDA / GIFT SEZ</option>
                        <option value="gift_uda">GIFT UDA</option>
                        <option value="gift_sez">GIFT SEZ</option>
                    </select>
                </div>
                <div class="dlp-form-group">
                    <label for="s8CommitteeDate">Development Committee Meeting Date</label>
                    <input class="form-control" id="s8CommitteeDate" name="oc_committee_date" type="date">
                </div>
                <div class="dlp-form-group">
                    <label for="s8OcNo">OC No. <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s8OcNo" name="oc_number" type="text" placeholder="[OC No.]" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s8OcDate">OC Issue Date <span class="dlp-required">*</span></label>
                    <input class="form-control" id="s8OcDate" name="oc_issue_date" type="date" required>
                </div>
                <div class="dlp-form-group">
                    <label for="s8LeaseDate">Lease Deed Execution Date</label>
                    <input class="form-control" id="s8LeaseDate" name="lease_deed_date" type="date">
                </div>
                <div class="dlp-form-group">
                    <label for="s8LeaseRegNo">Lease Deed Registration No.</label>
                    <input class="form-control" id="s8LeaseRegNo" name="lease_deed_registration_no" type="text" placeholder="[Registration No.]">
                </div>
            </div>
        </section>

        <div class="dlp-form-actions">
            <span class="dlp-save-notice" role="status" hidden></span>
            <button type="button" class="btn dlp-btn-outline" data-dlp-draft>Save Draft</button>
            <button type="submit" class="btn dlp-btn-primary">Submit Final Documents</button>
        </div>
    </form>

    <section class="dlp-scrutiny" aria-labelledby="dlpStage8VerifyHeading">
        <div class="dlp-scrutiny-heading">
            <h3 id="dlpStage8VerifyHeading">GIFTCL Verification</h3>
            <span>Visible to GIFTCL users only</span>
        </div>
        <div class="dlp-scrutiny-actions"><button type="button" class="btn dlp-btn-approve">Mark as Verified</button></div>
    </section>
</article>
