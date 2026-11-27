<article class="dlp-panel" id="dlpPanel-project-documents" data-dlp-panel="project-documents" hidden aria-labelledby="dlpDocumentsHeading">
    <div class="dlp-panel-card">
        <header class="dlp-panel-heading">
            <h2 id="dlpDocumentsHeading">Project Documents</h2>
            <span class="dlp-panel-note">Stage uploads also appear here automatically</span>
        </header>

        <form class="dlp-static-form" id="dlpDocumentsForm" method="post" action="" enctype="multipart/form-data" novalidate>
            <section class="dlp-form-card" aria-labelledby="dlpUploadDocumentHeading">
                <h3 class="dlp-card-heading" id="dlpUploadDocumentHeading">Upload Document</h3>
                <div class="dlp-form-grid">
                    <div class="dlp-form-group">
                        <label for="docType">Document Type <span class="dlp-required">*</span></label>
                        <select class="form-control" id="docType" name="document_type" required>
                            <option value="">DCR Form / Annexure / Drawing / NOC / Certificate / Report / Agreement</option>
                            <option value="dcr_form">DCR Form</option>
                            <option value="annexure">Annexure</option>
                            <option value="drawing">Drawing</option>
                            <option value="noc">NOC</option>
                            <option value="certificate">Certificate</option>
                            <option value="report">Report</option>
                            <option value="agreement">Agreement</option>
                        </select>
                    </div>
                    <div class="dlp-form-group">
                        <label for="docStage">Related Stage <span class="dlp-required">*</span></label>
                        <select class="form-control" id="docStage" name="document_stage" required>
                            <option value="">General / Stage 1–8</option>
                            <option value="general">General</option>
                            <option value="stage_1">Stage 1 · Allotment</option>
                            <option value="stage_2">Stage 2 · DP Process</option>
                            <option value="stage_3">Stage 3 · CC – Substructure</option>
                            <option value="stage_4">Stage 4 · Plinth Completion</option>
                            <option value="stage_5">Stage 5 · CC – Superstructure</option>
                            <option value="stage_6">Stage 6 · CC – MEPF</option>
                            <option value="stage_7">Stage 7 · CC – MEPF (Stage II)</option>
                            <option value="stage_8">Stage 8 · Occupancy Certificate</option>
                        </select>
                    </div>
                    <div class="dlp-form-group">
                        <label for="docReference">Form / Annexure Ref.</label>
                        <input class="form-control" id="docReference" name="document_reference" type="text" placeholder="[e.g. DP-A-01, Annexure 9]">
                    </div>
                    <div class="dlp-form-group dlp-full">
                        <label for="docTitle">Document Title <span class="dlp-required">*</span></label>
                        <input class="form-control" id="docTitle" name="document_title" type="text" placeholder="[Title]" required>
                    </div>
                    <div class="dlp-form-group dlp-full">
                        <label for="docFile">File <span class="dlp-required">*</span></label>
                        <div class="dlp-upload-box">
                            <input class="dlp-file-input" id="docFile" name="project_document" type="file" accept=".pdf,.dwg,.zip" required>
                            <span class="dlp-file-picker" aria-hidden="true"><i class="fa fa-upload"></i> Choose file</span>
                            <span class="dlp-file-name" aria-live="polite">PDF / DWG / ZIP · max 50 MB</span>
                        </div>
                    </div>
                </div>
            </section>

            <div class="dlp-form-actions">
                <span class="dlp-save-notice" role="status" hidden></span>
                <button type="submit" class="btn dlp-btn-primary">Upload Document</button>
            </div>
        </form>

        <section class="dlp-form-card" aria-labelledby="dlpAllDocumentsHeading">
            <h3 class="dlp-card-heading" id="dlpAllDocumentsHeading">All Documents</h3>
            <div class="dlp-register-scroll">
                <table class="dlp-register-table dlp-checklist-table">
                    <thead>
                        <tr><th scope="col">Document</th><th scope="col">Type</th><th scope="col">Form / Ref.</th><th scope="col">Stage</th><th scope="col">Uploaded by</th><th scope="col">Date</th><th scope="col">Action</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="dlp-file-link">[LOA_PLOA.pdf]</span></td>
                            <td>Agreement</td>
                            <td>—</td>
                            <td>Stage 1</td>
                            <td>[User]</td>
                            <td>[DD-MM-YYYY]</td>
                            <td><button type="button" class="dlp-table-btn">View</button></td>
                        </tr>
                        <tr>
                            <td><span class="dlp-file-link">[DP_Application.pdf]</span></td>
                            <td>DCR Form</td>
                            <td>DP-A-01</td>
                            <td>Stage 2</td>
                            <td>[User]</td>
                            <td>[DD-MM-YYYY]</td>
                            <td><button type="button" class="dlp-table-btn">View</button></td>
                        </tr>
                        <tr>
                            <td><span class="dlp-file-link">[Indemnity_Bond.pdf]</span></td>
                            <td>Annexure</td>
                            <td>Annexure 9</td>
                            <td>Stage 3</td>
                            <td>[User]</td>
                            <td>[DD-MM-YYYY]</td>
                            <td><button type="button" class="dlp-table-btn">View</button></td>
                        </tr>
                        <tr>
                            <td><span class="dlp-file-link">[Provisional_Fire_NOC.pdf]</span></td>
                            <td>NOC</td>
                            <td>—</td>
                            <td>Stage 2</td>
                            <td>[User]</td>
                            <td>[DD-MM-YYYY]</td>
                            <td><button type="button" class="dlp-table-btn">View</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</article>
