<?php
$dlpFieldCount = 0;
$dlpRecordedCount = 0;
foreach ($dlpStage['sections'] as $dlpFields) {
    foreach ($dlpFields as $dlpFieldKey) {
        $dlpFieldCount++;
        if (isset($dlpStageValues[$dlpFieldKey]) && is_scalar($dlpStageValues[$dlpFieldKey]) && trim((string) $dlpStageValues[$dlpFieldKey]) !== '') {
            $dlpRecordedCount++;
        }
    }
}
$dlpDocumentCount = 0;
foreach ($dlpStage['documents'] as $dlpDocumentName) {
    if (isset($dlpStageDocuments[$dlpDocumentName]) && is_scalar($dlpStageDocuments[$dlpDocumentName]) && trim((string) $dlpStageDocuments[$dlpDocumentName]) !== '') {
        $dlpDocumentCount++;
    }
}
$dlpChecklistCount = 0;
if (!empty($dlpStage['checklists'])) {
    foreach ($dlpStage['checklists'] as $dlpChecklistItems) $dlpChecklistCount += count($dlpChecklistItems);
}
?>
<article class="dlp-panel" id="dlpPanel-<?= html_escape($dlpStageKey); ?>" data-dlp-panel="<?= html_escape($dlpStageKey); ?>" hidden aria-labelledby="dlpStageHeading-<?= html_escape($dlpStageKey); ?>">
    <div class="dlp-stage-progress" aria-label="Stage <?= $dlpStageNumber; ?> of 8">
        <?php for ($dlpProgressStep = 1; $dlpProgressStep <= 8; $dlpProgressStep++) { ?>
            <span class="<?= $dlpProgressStep === $dlpStageNumber ? 'dlp-progress-current' : ($dlpProgressStep < $dlpStageNumber ? 'dlp-progress-done' : ''); ?>" aria-hidden="true"><small><?= $dlpProgressStep; ?> · <?= html_escape($dlpStageTitles[$dlpProgressStep - 1]); ?></small></span>
        <?php } ?>
    </div>
    <?php if ($dlpStageNumber > 3) { ?>
        <p class="dlp-stage-lock-notice"><i class="fa fa-lock" aria-hidden="true"></i> This stage unlocks after Stage <?= $dlpStageNumber - 1; ?> is approved by GIFTCL. Entries can be prepared here, but are not saved yet.</p>
    <?php } ?>
    <header class="dlp-panel-heading">
        <div>
            <p class="dlp-panel-eyebrow">Process Stage <?= str_pad($dlpStageNumber, 2, '0', STR_PAD_LEFT); ?> / 08</p>
            <h2 id="dlpStageHeading-<?= html_escape($dlpStageKey); ?>"><?= html_escape($dlpStage['title']); ?></h2>
        </div>
        <span class="dlp-status dlp-status-<?= html_escape(strtolower(str_replace(' ', '-', $dlpStage['status']))); ?>"><?= html_escape($dlpStage['status']); ?></span>
    </header>
    <div class="dlp-stage-summary" aria-label="Stage record summary">
        <?php if ($dlpFieldCount) { ?><span><strong><?= $dlpRecordedCount; ?> / <?= $dlpFieldCount; ?></strong> details recorded</span><?php } ?>
        <?php if ($dlpChecklistCount) { ?><span><strong><?= $dlpChecklistCount; ?></strong> deliverables in this stage</span><?php } ?>
        <span><strong><?= $dlpDocumentCount; ?> / <?= count($dlpStage['documents']); ?></strong> documents provided</span>
        <span class="dlp-stage-summary-mode"><i class="fa fa-pencil" aria-hidden="true"></i> Unsaved form</span>
    </div>
    <?php foreach ($dlpStage['sections'] as $dlpSectionTitle => $dlpFields) { ?>
        <section class="dlp-form-card dlp-stage-card">
            <div class="dlp-section-head"><h3 class="dlp-card-heading"><?= html_escape($dlpSectionTitle); ?></h3><span class="dlp-status dlp-status-<?= $dlpStageNumber <= 2 ? 'approved' : ($dlpStageNumber === 3 ? 'in-review' : 'locked'); ?>"><?= $dlpStageNumber <= 2 ? 'Approved' : ($dlpStageNumber === 3 ? 'Under Scrutiny' : 'Pending'); ?></span></div>
            <div class="dlp-form-grid">
                <?php foreach ($dlpFields as $dlpLabel => $dlpFieldKey) { ?>
                    <div class="dlp-form-group">
                        <label for="dlpStage-<?= html_escape($dlpStageKey); ?>-<?= html_escape($dlpFieldKey); ?>"><?= html_escape($dlpLabel); ?></label>
                        <div class="<?= preg_match('/(_date|_timeline|_until)$/', $dlpFieldKey) ? 'dlp-stage-date-field' : ''; ?>">
                            <input class="form-control dlp-stage-input" id="dlpStage-<?= html_escape($dlpStageKey); ?>-<?= html_escape($dlpFieldKey); ?>" name="stage[<?= html_escape($dlpStageKey); ?>][<?= html_escape($dlpFieldKey); ?>]" type="text" value="<?= isset($dlpStageValues[$dlpFieldKey]) && is_scalar($dlpStageValues[$dlpFieldKey]) ? html_escape((string) $dlpStageValues[$dlpFieldKey]) : ''; ?>" placeholder="<?= preg_match('/(_date|_timeline|_until)$/', $dlpFieldKey) ? 'DD-MM-YYYY' : 'Enter ' . html_escape($dlpLabel); ?>">
                            <?php if (preg_match('/(_date|_timeline|_until)$/', $dlpFieldKey)) { ?><i class="fa fa-calendar" aria-hidden="true"></i><?php } ?>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <?php if (!empty($dlpStage['checklists'][$dlpSectionTitle])) { ?>
                <div class="dlp-register-scroll">
                    <table class="dlp-register-table dlp-checklist-table">
                        <thead><tr><th scope="col">Document / Deliverable</th><th scope="col">Form / Reference</th><th scope="col">File</th><th scope="col">Status</th><th scope="col">Action</th></tr></thead>
                        <tbody>
                            <?php foreach ($dlpStage['checklists'][$dlpSectionTitle] as $dlpChecklistItem => $dlpReference) { ?>
                                <?php $dlpChecklistRow = isset($dlpStageRows[$dlpSectionTitle][$dlpChecklistItem]) && is_array($dlpStageRows[$dlpSectionTitle][$dlpChecklistItem]) ? $dlpStageRows[$dlpSectionTitle][$dlpChecklistItem] : array(); ?>
                                <tr>
                                    <td><?= html_escape($dlpChecklistItem); ?></td>
                                    <td><?= html_escape($dlpReference); ?></td>
                                    <td><span data-dlp-file-name><?= !empty($dlpChecklistRow['file']) && is_scalar($dlpChecklistRow['file']) ? html_escape(basename((string) $dlpChecklistRow['file'])) : (isset($dlpStageDocuments[$dlpChecklistItem]) && is_scalar($dlpStageDocuments[$dlpChecklistItem]) && $dlpStageDocuments[$dlpChecklistItem] !== '' ? html_escape(basename((string) $dlpStageDocuments[$dlpChecklistItem])) : 'No file'); ?></span></td>
                                    <td><span class="dlp-register-state"><?= isset($dlpChecklistRow['status']) && is_scalar($dlpChecklistRow['status']) ? html_escape((string) $dlpChecklistRow['status']) : 'Not submitted'; ?></span></td>
                                    <td><input class="dlp-native-upload" id="dlpChecklist-<?= html_escape($dlpStageKey); ?>-<?= md5($dlpSectionTitle . '|' . $dlpChecklistItem); ?>" name="stage_checklist_files[<?= html_escape($dlpStageKey); ?>][]" type="file" accept=".pdf,.dwg,.zip,.jpg,.jpeg,.png"><label class="dlp-register-action" for="dlpChecklist-<?= html_escape($dlpStageKey); ?>-<?= md5($dlpSectionTitle . '|' . $dlpChecklistItem); ?>">Choose File</label></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
            <?php if (!empty($dlpStage['section_documents'][$dlpSectionTitle])) { ?>
                <div class="dlp-section-uploads">
                    <?php foreach ($dlpStage['section_documents'][$dlpSectionTitle] as $dlpDocumentName) { ?>
                        <?php $dlpDocumentFile = isset($dlpStageDocuments[$dlpDocumentName]) && is_scalar($dlpStageDocuments[$dlpDocumentName]) ? trim((string) $dlpStageDocuments[$dlpDocumentName]) : ''; ?>
                        <div class="dlp-document-upload">
                            <span class="dlp-field-label"><?= html_escape($dlpDocumentName); ?></span>
                            <div class="dlp-document-row">
                                <input class="dlp-native-upload" id="dlpFile-<?= html_escape($dlpStageKey); ?>-<?= md5($dlpDocumentName); ?>" name="stage_documents[<?= html_escape($dlpStageKey); ?>][]" type="file" accept=".pdf,.dwg,.zip,.jpg,.jpeg,.png">
                                <label class="dlp-document-upload-btn" for="dlpFile-<?= html_escape($dlpStageKey); ?>-<?= md5($dlpDocumentName); ?>"><i class="fa fa-upload" aria-hidden="true"></i> Choose File</label>
                                <span class="dlp-document-name" data-dlp-file-name><?= $dlpDocumentFile === '' ? 'No file selected' : html_escape(basename($dlpDocumentFile)); ?></span><small>PDF / DWG / ZIP · max 50 MB</small>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        </section>
    <?php } ?>
    <?php if (!empty($dlpStage['register'])) { ?>
        <section class="dlp-form-card dlp-stage-card">
            <h3 class="dlp-card-heading"><?= html_escape($dlpStage['register']); ?></h3>
            <div class="dlp-register-scroll">
                <table class="dlp-register-table">
                    <thead><tr><th scope="col">Item</th><th scope="col">Reference</th><th scope="col">Date</th><th scope="col">Status</th></tr></thead>
                    <tbody>
                        <?php foreach ($dlpStageRows as $dlpStageRow) { if (!is_array($dlpStageRow)) continue; ?>
                            <tr>
                                <?php foreach (array('item', 'reference', 'date', 'status') as $dlpColumn) { ?>
                                    <td><?= isset($dlpStageRow[$dlpColumn]) && is_scalar($dlpStageRow[$dlpColumn]) ? html_escape((string) $dlpStageRow[$dlpColumn]) : '—'; ?></td>
                                <?php } ?>
                            </tr>
                        <?php } ?>
                        <?php if (empty($dlpStageRows)) { ?><tr><td colspan="4" class="dlp-register-empty">No entries recorded for this stage.</td></tr><?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php } ?>
    <?php if (empty($dlpStage['section_documents']) && empty($dlpStage['checklists'])) { ?>
    <section class="dlp-form-card dlp-stage-card">
        <h3 class="dlp-card-heading">Supporting Documents</h3>
        <div class="dlp-document-list">
            <?php foreach ($dlpStage['documents'] as $dlpDocumentName) { ?>
                <?php $dlpDocumentFile = isset($dlpStageDocuments[$dlpDocumentName]) && is_scalar($dlpStageDocuments[$dlpDocumentName]) ? trim((string) $dlpStageDocuments[$dlpDocumentName]) : ''; ?>
                <div class="dlp-document-upload">
                    <span class="dlp-field-label"><?= html_escape($dlpDocumentName); ?></span>
                    <div class="dlp-document-row">
                        <input class="dlp-native-upload" id="dlpFile-<?= html_escape($dlpStageKey); ?>-<?= md5($dlpDocumentName); ?>" name="stage_documents[<?= html_escape($dlpStageKey); ?>][]" type="file" accept=".pdf,.dwg,.zip,.jpg,.jpeg,.png">
                        <label class="dlp-document-upload-btn" for="dlpFile-<?= html_escape($dlpStageKey); ?>-<?= md5($dlpDocumentName); ?>"><i class="fa fa-upload" aria-hidden="true"></i> Choose File</label>
                        <span class="dlp-document-name" data-dlp-file-name><?= $dlpDocumentFile === '' ? 'No file selected' : html_escape(basename($dlpDocumentFile)); ?></span>
                        <small>PDF / JPG / PNG</small>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>
    <?php } ?>
    <div class="dlp-stage-remarks">
        <label for="dlpRemarks-<?= html_escape($dlpStageKey); ?>">Developer remarks</label>
        <textarea class="form-control" id="dlpRemarks-<?= html_escape($dlpStageKey); ?>" name="stage[<?= html_escape($dlpStageKey); ?>][developer_remarks]" rows="3" placeholder="Add a note for the GIFTCL reviewer"><?= isset($dlpStageValues['developer_remarks']) && is_scalar($dlpStageValues['developer_remarks']) ? html_escape((string) $dlpStageValues['developer_remarks']) : ''; ?></textarea>
    </div>
    <div class="dlp-panel-footer">
        <button type="button" class="btn dlp-btn-outline" data-dlp-previous="<?= html_escape($dlpStageKey); ?>"><i class="fa fa-arrow-left" aria-hidden="true"></i> Previous</button>
        <div class="dlp-panel-actions">
            <button type="button" class="btn dlp-btn-outline" disabled title="Stage saving requires a backend endpoint">Save Draft</button>
            <button type="button" class="btn dlp-btn-primary" data-dlp-next="<?= html_escape($dlpStageKey); ?>">Next section <i class="fa fa-arrow-right" aria-hidden="true"></i></button>
        </div>
    </div>
    <section class="dlp-scrutiny" aria-labelledby="dlpScrutinyHeading-<?= html_escape($dlpStageKey); ?>">
        <div class="dlp-scrutiny-heading"><h3 id="dlpScrutinyHeading-<?= html_escape($dlpStageKey); ?>">GIFTCL Scrutiny</h3><span>Review actions require GIFTCL / PCC reviewer access</span></div>
        <label for="dlpScrutinyRemarks-<?= html_escape($dlpStageKey); ?>">Scrutiny remarks</label>
        <textarea class="form-control" id="dlpScrutinyRemarks-<?= html_escape($dlpStageKey); ?>" name="stage[<?= html_escape($dlpStageKey); ?>][scrutiny_remarks]" rows="3" placeholder="<?= !empty($can_review_developer_stage) ? 'Add scrutiny remarks' : 'Reviewer access required'; ?>" <?= empty($can_review_developer_stage) ? 'readonly' : ''; ?>><?= !empty($can_review_developer_stage) && isset($dlpStageValues['scrutiny_remarks']) && is_scalar($dlpStageValues['scrutiny_remarks']) ? html_escape((string) $dlpStageValues['scrutiny_remarks']) : ''; ?></textarea>
        <div class="dlp-scrutiny-actions"><button type="button" class="btn dlp-btn-outline dlp-return-button" disabled title="Scrutiny workflow is not connected">Return with Remarks</button><button type="button" class="btn dlp-btn-approve" disabled title="Approval workflow is not connected"><?= $dlpStageNumber === 8 ? 'Approve & Close Project' : 'Approve Stage & Unlock Stage ' . ($dlpStageNumber + 1); ?></button></div>
    </section>
</article>