<article class="dlp-panel" id="dlpPanel-project-remark" data-dlp-panel="project-remark" hidden aria-labelledby="dlpRemarkHeading">
    <div class="dlp-panel-card">
        <header class="dlp-panel-heading">
            <h2 id="dlpRemarkHeading">Project Remark</h2>
            <span class="dlp-panel-note">Raise requests to GIFTCL, record remarks and mark dependencies</span>
        </header>

        <form class="dlp-static-form" id="dlpRemarkForm" method="post" action="" enctype="multipart/form-data" novalidate>
            <section class="dlp-form-card" aria-labelledby="dlpNewEntryHeading">
                <h3 class="dlp-card-heading" id="dlpNewEntryHeading">New Entry</h3>
                <div class="dlp-form-grid">
                    <div class="dlp-form-group">
                        <label for="rmEntryType">Entry Type <span class="dlp-required">*</span></label>
                        <select class="form-control" id="rmEntryType" name="entry_type" required>
                            <option value="">Request / Remark / Dependency</option>
                            <option value="request">Request</option>
                            <option value="remark">Remark</option>
                            <option value="dependency">Dependency</option>
                        </select>
                    </div>
                    <div class="dlp-form-group">
                        <label for="rmStage">Related Stage / Task <span class="dlp-required">*</span></label>
                        <select class="form-control" id="rmStage" name="related_stage" required>
                            <option value="">General · Stage 1–8 · Project Plan task / floor</option>
                            <option value="general">General</option>
                            <option value="stage_1">Stage 1 · Allotment</option>
                            <option value="stage_2">Stage 2 · DP Process</option>
                            <option value="stage_3">Stage 3 · CC – Substructure</option>
                            <option value="stage_4">Stage 4 · Plinth Completion</option>
                            <option value="stage_5">Stage 5 · CC – Superstructure</option>
                            <option value="stage_6">Stage 6 · CC – MEPF</option>
                            <option value="stage_7">Stage 7 · CC – MEPF (Stage II)</option>
                            <option value="stage_8">Stage 8 · Occupancy Certificate</option>
                            <option value="plan_task">Project Plan task / floor</option>
                        </select>
                    </div>
                    <div class="dlp-form-group">
                        <label for="rmAddressedTo">Addressed To / Dependent On <span class="dlp-required">*</span></label>
                        <select class="form-control" id="rmAddressedTo" name="addressed_to" required>
                            <option value="">GIFTCL department · PCC · External authority · Other agency</option>
                            <option value="giftcl_department">GIFTCL department</option>
                            <option value="pcc">PCC</option>
                            <option value="external_authority">External authority</option>
                            <option value="other_agency">Other agency</option>
                        </select>
                    </div>
                    <div class="dlp-form-group">
                        <label for="rmRequiredBy">Required By</label>
                        <input class="form-control" id="rmRequiredBy" name="required_by" type="date">
                        <small>For requests and dependencies</small>
                    </div>
                    <div class="dlp-form-group dlp-full">
                        <label for="rmSubject">Subject <span class="dlp-required">*</span></label>
                        <input class="form-control" id="rmSubject" name="subject" type="text" placeholder="[Short title]" required>
                    </div>
                    <div class="dlp-form-group dlp-full">
                        <label for="rmDetails">Details <span class="dlp-required">*</span></label>
                        <textarea class="form-control" id="rmDetails" name="details" rows="3" placeholder="[Describe the request, remark or dependency and its impact on the schedule]" required></textarea>
                    </div>
                    <div class="dlp-form-group dlp-full">
                        <label for="rmFile">Supporting Document</label>
                        <div class="dlp-upload-box">
                            <input class="dlp-file-input" id="rmFile" name="supporting_document" type="file" accept=".pdf,.jpg,.jpeg">
                            <span class="dlp-file-picker" aria-hidden="true"><i class="fa fa-upload"></i> Choose file</span>
                            <span class="dlp-file-name" aria-live="polite">PDF / JPG · max 50 MB</span>
                        </div>
                    </div>
                </div>
            </section>

            <div class="dlp-form-actions">
                <span class="dlp-save-notice" role="status" hidden></span>
                <button type="reset" class="btn dlp-btn-outline">Cancel</button>
                <button type="submit" class="btn dlp-btn-primary">Submit</button>
            </div>
        </form>

        <section class="dlp-form-card" aria-labelledby="dlpRemarkListHeading">
            <h3 class="dlp-card-heading" id="dlpRemarkListHeading">Requests, Remarks &amp; Dependencies</h3>
            <div class="dlp-register-scroll">
                <table class="dlp-register-table dlp-checklist-table">
                    <thead>
                        <tr><th scope="col">Raised On</th><th scope="col">Type</th><th scope="col">Stage / Task</th><th scope="col">Addressed To</th><th scope="col">Subject</th><th scope="col">Required By</th><th scope="col">Status</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>[DD-MM-YYYY]</td>
                            <td><span class="dlp-badge dlp-badge-warning">Dependency</span></td>
                            <td>Plan · MEPF</td>
                            <td>GIFTCL Power (Utility)</td>
                            <td>[Permanent power connection for MEPF testing]</td>
                            <td>[DD-MM-YYYY]</td>
                            <td><span class="dlp-badge dlp-badge-orange">Open</span></td>
                        </tr>
                        <tr>
                            <td>[DD-MM-YYYY]</td>
                            <td><span class="dlp-badge dlp-badge-info">Request</span></td>
                            <td>Stage 4</td>
                            <td>GIFTCL BP Division</td>
                            <td>[Site visit for plinth verification]</td>
                            <td>[DD-MM-YYYY]</td>
                            <td><span class="dlp-badge dlp-badge-info">In Progress</span></td>
                        </tr>
                        <tr>
                            <td>[DD-MM-YYYY]</td>
                            <td><span class="dlp-badge dlp-badge-warning">Dependency</span></td>
                            <td>Plan · Super Structure</td>
                            <td>External authority</td>
                            <td>[Approval awaited — schedule impact 30 days]</td>
                            <td>[DD-MM-YYYY]</td>
                            <td><span class="dlp-badge dlp-badge-danger">Escalated</span></td>
                        </tr>
                        <tr>
                            <td>[DD-MM-YYYY]</td>
                            <td><span class="dlp-badge dlp-badge-muted">Remark</span></td>
                            <td>Stage 3</td>
                            <td>GIFTCL BP Division</td>
                            <td>[Site visit observation]</td>
                            <td>—</td>
                            <td><span class="dlp-badge dlp-badge-success">Closed</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="dlp-info-note dlp-info-note-bottom">Open dependencies past their Required By date are flagged on the project page and escalated to the senior GIFTCL stakeholder for the project.</p>
        </section>
    </div>
</article>
