<?php
$dlpLocation = isset($record_values['project-location']) && is_array($record_values['project-location']) ? $record_values['project-location'] : array();
$dlpImages = array();
$dlpStageChoices = array('General', 'Stage 1 - Allotment', 'Stage 2 - DP Process', 'Stage 3 - CC Substructure', 'Stage 4 - Plinth Completion', 'Stage 5 - CC Superstructure', 'Stage 6 - CC MEPF', 'Stage 7 - CC MEPF (Stage II)', 'Stage 8 - Occupancy Certificate');
if (!empty($projectProfilePhoto_data)) {
    foreach ($projectProfilePhoto_data as $dlpPhoto) {
        if (isset($dlpPhoto->photo_path) && is_scalar($dlpPhoto->photo_path) && preg_match('/\.(jpe?g|png|webp)$/i', basename((string) $dlpPhoto->photo_path))) $dlpImages[] = $dlpPhoto;
    }
}
$dlpRecordField = function ($label, $key, $values) {
    $value = isset($values[$key]) && is_scalar($values[$key]) ? (string) $values[$key] : '';
    $id = 'dlpLocation-' . $key;
?>
    <div class="dlp-form-group"><label for="<?= html_escape($id); ?>"><?= html_escape($label); ?></label><input class="form-control" id="<?= html_escape($id); ?>" name="record[project-location][<?= html_escape($key); ?>]" type="text" value="<?= html_escape($value); ?>" placeholder="Enter <?= html_escape($label); ?>"></div>
<?php
};
?>
<article class="dlp-panel" id="dlpPanel-project-location" data-dlp-panel="project-location" hidden aria-labelledby="dlpLocationHeading">
    <header class="dlp-panel-heading">
        <h2 id="dlpLocationHeading">Project Location</h2><span class="dlp-panel-note">Co-ordinates as per UDAS - Arch; verified at Plinth stage</span>
    </header>
    <section class="dlp-form-card dlp-stage-card">
        <h3 class="dlp-card-heading">Location Details</h3>
        <div class="dlp-form-grid">
            <?php
            foreach (array('Building Name' => 'building_name', 'Block No.' => 'block_number', 'Zone' => 'zone', 'Road Name / No.' => 'road', 'Area Type' => 'area_type', 'Block Boundary Area (sq m)' => 'boundary_area', 'Easting (UDAS)' => 'easting', 'Northing (UDAS)' => 'northing') as $label => $key) {
                $dlpRecordField($label, $key, $dlpLocation);
            }
            ?>
        </div>
        <div class="dlp-map-preview" role="img" aria-label="Map preview unavailable without site co-ordinates"><i class="fa fa-map-marker" aria-hidden="true"></i><span>Map preview is available when verified site co-ordinates are connected.</span></div>
    </section>
    <div class="dlp-record-actions"><button type="button" class="btn dlp-btn-primary" disabled title="Location saving requires a backend endpoint">Save Location</button></div>
</article>

<article class="dlp-panel" id="dlpPanel-project-photos" data-dlp-panel="project-photos" hidden aria-labelledby="dlpPhotosHeading">
    <header class="dlp-panel-heading">
        <h2 id="dlpPhotosHeading">Project Photos</h2><span class="dlp-panel-note">Photos are tagged to a stage and category</span>
    </header>
    <section class="dlp-form-card dlp-stage-card">
        <h3 class="dlp-card-heading">Upload Photos</h3>
        <div class="dlp-form-grid">
            <div class="dlp-form-group"><label for="dlpPhotoStage">Stage</label><select class="form-control" id="dlpPhotoStage" name="photo_stage"><?php foreach ($dlpStageChoices as $dlpChoice) { ?><option value="<?= html_escape($dlpChoice); ?>"><?= html_escape($dlpChoice); ?></option><?php } ?></select></div>
            <div class="dlp-form-group"><label for="dlpPhotoCategory">Photo Category</label><select class="form-control" id="dlpPhotoCategory" name="photo_category">
                    <option value="">Select category</option><?php foreach (array('Construction progress', 'Site visit', 'Tree plantation', 'Beacon lights', 'Lighting') as $dlpCategory) { ?><option value="<?= html_escape($dlpCategory); ?>"><?= html_escape($dlpCategory); ?></option><?php } ?>
                </select></div>
            <div class="dlp-form-group"><label for="dlpPhotoDate">Photo Date</label><input class="form-control" id="dlpPhotoDate" name="photo_date" type="date"></div>
            <div class="dlp-form-group dlp-full"><label for="dlpPhotoCaption">Caption</label><input class="form-control" id="dlpPhotoCaption" name="photo_caption" type="text" placeholder="Caption"></div>
            <div class="dlp-form-group dlp-full"><label class="dlp-field-label" for="dlpRecordPhotos">Photos</label>
                <div class="dlp-document-row dlp-upload-preview"><input class="dlp-native-upload" id="dlpRecordPhotos" name="project_photos[]" type="file" accept=".jpg,.jpeg,.png" multiple><label class="dlp-document-upload-btn" for="dlpRecordPhotos"><i class="fa fa-upload" aria-hidden="true"></i> Choose File</label><span class="dlp-document-name" data-dlp-file-name>No file selected</span><small>JPG / PNG - multiple allowed</small></div>
            </div>
        </div>
    </section>
    <div class="dlp-record-actions"><button type="button" class="btn dlp-btn-primary" disabled title="Photo upload requires a backend endpoint">Upload Photos</button></div>
    <section class="dlp-form-card dlp-stage-card">
        <h3 class="dlp-card-heading">Gallery</h3>
        <?php if ($dlpImages) { ?>
            <div class="dlp-gallery">
                <?php foreach ($dlpImages as $dlpPhoto) { ?>
                    <figure class="dlp-gallery-item"><img src="<?= html_escape(base_url('uploads/location_document/' . rawurlencode(basename($dlpPhoto->photo_path)))); ?>" alt="<?= html_escape(isset($dlpPhoto->caption) ? $dlpPhoto->caption : 'Project photo'); ?>" loading="lazy">
                        <figcaption><?= html_escape(isset($dlpPhoto->caption) ? $dlpPhoto->caption : basename($dlpPhoto->photo_path)); ?></figcaption>
                    </figure>
                <?php } ?>
            </div>
        <?php } else { ?><p class="dlp-record-empty">No project photos have been provided.</p><?php } ?>
    </section>
</article>

<article class="dlp-panel" id="dlpPanel-project-remark" data-dlp-panel="project-remark" hidden aria-labelledby="dlpRemarkHeading">
    <header class="dlp-panel-heading">
        <h2 id="dlpRemarkHeading">Project Remark</h2><span class="dlp-panel-note">Site-visit observations and compliances</span>
    </header>
    <section class="dlp-form-card dlp-stage-card">
        <h3 class="dlp-card-heading">Add Remark</h3>
        <div class="dlp-form-grid">
            <div class="dlp-form-group"><label for="dlpRemarkStage">Related Stage</label><select class="form-control" id="dlpRemarkStage" name="remark_stage"><?php foreach ($dlpStageChoices as $dlpChoice) { ?><option value="<?= html_escape($dlpChoice); ?>"><?= html_escape($dlpChoice); ?></option><?php } ?></select></div>
            <div class="dlp-form-group"><label for="dlpRemarkRaisedBy">Raised By</label><input class="form-control" id="dlpRemarkRaisedBy" name="remark_raised_by" type="text" placeholder="GIFTCL / PCC / Developer"></div>
            <div class="dlp-form-group"><label for="dlpRemarkType">Remark Type</label><select class="form-control" id="dlpRemarkType" name="remark_type">
                    <option value="">Select remark type</option><?php foreach (array('Site visit observation', 'PCC comment', 'EHS non-compliance', 'Compliance submitted') as $dlpRemarkType) { ?><option value="<?= html_escape($dlpRemarkType); ?>"><?= html_escape($dlpRemarkType); ?></option><?php } ?>
                </select></div>
            <div class="dlp-form-group"><label for="dlpRemarkDueDate">Compliance Due Date</label><input class="form-control" id="dlpRemarkDueDate" name="remark_due_date" type="date"></div>
            <div class="dlp-form-group dlp-full"><label for="dlpRemarkText">Remark</label><textarea class="form-control" id="dlpRemarkText" name="remark_text" rows="3" placeholder="Enter remark"></textarea></div>
        </div>
    </section>
    <div class="dlp-record-actions"><button type="button" class="btn dlp-btn-primary" disabled title="Remarks require a backend endpoint">Add Remark</button></div>
    <section class="dlp-form-card dlp-stage-card">
        <h3 class="dlp-card-heading">Remark History</h3>
        <div class="dlp-register-scroll">
            <table class="dlp-register-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Stage</th>
                        <th>Raised By</th>
                        <th>Type</th>
                        <th>Remark</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($project_remarks)) {
                        foreach ($project_remarks as $dlpRemark) { ?><tr><?php foreach (array('date', 'stage', 'raised_by', 'type', 'remark', 'status') as $dlpColumn) { ?><td><?= isset($dlpRemark->$dlpColumn) && is_scalar($dlpRemark->$dlpColumn) ? html_escape((string) $dlpRemark->$dlpColumn) : '-'; ?></td><?php } ?></tr><?php }
                                                                                                                                                                                                                                                                                                                                                            } else { ?><tr>
                            <td colspan="6" class="dlp-register-empty">No remarks recorded.</td>
                        </tr><?php } ?>
                </tbody>
            </table>
        </div>
    </section>
</article>

<article class="dlp-panel" id="dlpPanel-project-documents" data-dlp-panel="project-documents" hidden aria-labelledby="dlpDocumentsHeading">
    <header class="dlp-panel-heading">
        <h2 id="dlpDocumentsHeading">Project Documents</h2><span class="dlp-panel-note">Stage documents appear in the register</span>
    </header>
    <section class="dlp-form-card dlp-stage-card">
        <h3 class="dlp-card-heading">Upload Document</h3>
        <div class="dlp-form-grid">
            <div class="dlp-form-group"><label for="dlpDocumentType">Document Type</label><select class="form-control" id="dlpDocumentType" name="document_type">
                    <option value="">Select document type</option><?php foreach (array('DCR Form', 'Annexure', 'Drawing', 'NOC', 'Certificate', 'Payment Receipt', 'Report') as $dlpDocumentType) { ?><option value="<?= html_escape($dlpDocumentType); ?>"><?= html_escape($dlpDocumentType); ?></option><?php } ?>
                </select></div>
            <div class="dlp-form-group"><label for="dlpDocumentStage">Related Stage</label><select class="form-control" id="dlpDocumentStage" name="document_stage"><?php foreach ($dlpStageChoices as $dlpChoice) { ?><option value="<?= html_escape($dlpChoice); ?>"><?= html_escape($dlpChoice); ?></option><?php } ?></select></div>
            <div class="dlp-form-group"><label for="dlpDocumentReference">Form / Annexure Ref.</label><input class="form-control" id="dlpDocumentReference" name="document_reference" type="text" placeholder="e.g. DP-A-01, Annexure 9"></div>
            <div class="dlp-form-group dlp-full"><label for="dlpDocumentTitle">Document Title</label><input class="form-control" id="dlpDocumentTitle" name="document_title" type="text" placeholder="Title"></div>
            <div class="dlp-form-group dlp-full"><label class="dlp-field-label" for="dlpRecordDocument">File</label>
                <div class="dlp-document-row dlp-upload-preview"><input class="dlp-native-upload" id="dlpRecordDocument" name="project_document" type="file" accept=".pdf,.dwg,.zip,.jpg,.jpeg,.png"><label class="dlp-document-upload-btn" for="dlpRecordDocument"><i class="fa fa-upload" aria-hidden="true"></i> Choose File</label><span class="dlp-document-name" data-dlp-file-name>No file selected</span><small>PDF / DWG / ZIP - max 50 MB</small></div>
            </div>
        </div>
    </section>
    <div class="dlp-record-actions"><span class="dlp-record-action-status" id="dlpDocumentUploadStatus" role="status" hidden></span><button type="button" class="btn dlp-btn-primary" id="dlpUploadDocument"><i class="fa fa-upload" aria-hidden="true"></i> Upload Document</button></div>
    <section class="dlp-form-card dlp-stage-card">
        <h3 class="dlp-card-heading">All Documents</h3>
        <div class="dlp-register-scroll">
            <table class="dlp-register-table">
                <thead>
                    <tr>
                        <th>Document</th>
                        <th>Type</th>
                        <th>Form / Ref.</th>
                        <th>Stage</th>
                        <th>Uploaded by</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($project_documents)) {
                        foreach ($project_documents as $dlpDocument) { ?><tr><?php foreach (array('name', 'type', 'reference', 'stage', 'uploaded_by', 'created_on') as $dlpColumn) { ?><td><?= isset($dlpDocument->$dlpColumn) && is_scalar($dlpDocument->$dlpColumn) ? html_escape((string) $dlpDocument->$dlpColumn) : '-'; ?></td><?php } ?></tr><?php }
                                                                                                                                                                                                                                                                                                                                                                                    } else { ?><tr>
                            <td colspan="6" class="dlp-register-empty">No project documents have been provided.</td>
                        </tr><?php } ?>
                </tbody>
            </table>
        </div>
    </section>
</article>