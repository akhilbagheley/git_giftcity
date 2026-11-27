<?php
$dlpGetStageStatus = static function ($record, array $requiredFields = []) {
    if (!$record) {
        return null;
    }
    foreach ($requiredFields as $field) {
        if (!array_key_exists($field, $record) || $record[$field] === null || $record[$field] === '') {
            return 'in_progress';
        }
    }
    return 'verified';
};
$dlpSidebarStages = [
    ['key' => 'allotment', 'label' => 'Allotment', 'number' => 1, 'status' => $dlpGetStageStatus($allotment, [
        'rfp_reference', 'letter_type', 'loa_number', 'loa_issue_date', 'dp_due_date',
        'development_rights_bua', 'udas_received_date', 'max_allowable_bua', 'max_building_height',
    ])],
    ['key' => 'dp-process', 'label' => 'DP Process', 'number' => 2, 'status' => $dlpGetStageStatus($dpProcess, [
        'infra_udas_received_date', 'architect', 'structural_consultant', 'mepf_consultant',
        'green_building_consultant', 'project_management_consultant', 'odas_report_date',
        'fire_noc_number', 'fire_noc_date', 'pcc_structural', 'pcc_mepf',
        'pcc_appointment_date', 'pcc_contract_end_date', 'dp_number', 'dp_issue_date',
    ])],
    ['key' => 'cc-substructure', 'label' => 'CC – Substructure', 'number' => 3, 'status' => $dlpGetStageStatus($ccSubstructure, [
        'foundation_application_date', 'commencement_intimation_date', 'construction_start_date',
    ])],
    ['key' => 'plinth-completion', 'label' => 'Plinth Completion', 'number' => 4, 'status' => $dlpGetStageStatus($plinthCompletion, [
        'plinth_application_date', 'plinth_easting', 'plinth_northing', 'plinth_level',
        'plinth_verified_by', 'plinth_certificate_date',
    ])],
    ['key' => 'cc-superstructure', 'label' => 'CC – Superstructure', 'number' => 5, 'status' => $dlpGetStageStatus($ccSuperstructure, [
        'superstructure_application_date',
    ])],
    ['key' => 'cc-mepf', 'label' => 'CC – MEPF', 'number' => 6, 'status' => $dlpGetStageStatus($ccMepf, [
        'mepf_application_date',
    ])],
    ['key' => 'cc-mepf-stage-ii', 'label' => 'CC – MEPF (Stage II)', 'number' => 7, 'status' => $dlpGetStageStatus($ccMepfStageII, [
        'mepf2_application_date',
    ])],
    ['key' => 'occupancy-certificate', 'label' => 'Occupancy Certificate', 'number' => 8, 'status' => $dlpGetStageStatus($occupancyCertificate, [
        'oc_site_visit_date', 'lift_licence_date', 'fire_safety_date', 'electrical_inspector_date',
        'oc_authority', 'oc_number', 'oc_issue_date',
    ])],
    ['key' => 'site-visits', 'label' => 'Site Visits', 'number' => 9, 'status' => $siteVisits ? 'verified' : null],
];
?>
<aside class="dlp-sidebar" id="dlpSidebar" aria-label="Project navigation">
    <div class="dlp-sidebar-top">
        <span>Project sections</span>
        <button type="button" class="dlp-close-sidebar" id="dlpCloseSidebar" aria-label="Close menu"><i class="fa fa-times" aria-hidden="true"></i></button>
    </div>
    <div class="dlp-project-identity">
        <span class="dlp-project-mark" aria-hidden="true"><i class="fa fa-building"></i></span>
        <div class="dlp-project-copy">
            <span class="dlp-project-eyebrow">Developer Project</span>
            <strong>[Developer Project Name]</strong>
            <span>Plot [XX], GIFT City</span>
        </div>
    </div>
    <nav class="dlp-sidebar-nav" aria-label="Developer-led project sections">
        <button type="button" class="dlp-nav-item dlp-nav-active dlp-basic-nav" data-dlp-section="basic" aria-current="page"><span class="dlp-basic-icon" aria-hidden="true"><i class="fa fa-info"></i></span><span class="dlp-nav-label">Basic Information</span></button>

        <h2 class="dlp-nav-heading">Pre Implementation </h2>
        <button type="button" class="dlp-nav-item" data-dlp-section="project-approval"><span class="dlp-basic-icon" aria-hidden="true"><i class="fa fa-thumbs-up"></i></span><span class="dlp-nav-label">Project Approval</span></button>
        <button type="button" class="dlp-nav-item" data-dlp-section="dpr"><span class="dlp-basic-icon" aria-hidden="true"><i class="fa fa-file-text-o"></i></span><span class="dlp-nav-label">DPR</span></button>
        <button type="button" class="dlp-nav-item" data-dlp-section="tender-process"><span class="dlp-basic-icon" aria-hidden="true"><i class="fa fa-gavel"></i></span><span class="dlp-nav-label">Tender Process</span></button>
        <button type="button" class="dlp-nav-item" data-dlp-section="contractor-onboarding"><span class="dlp-basic-icon" aria-hidden="true"><i class="fa fa-user-plus"></i></span><span class="dlp-nav-label">Contractor Onboarding</span></button>

        <h2 class="dlp-nav-heading">Process Stages</h2>
        <?php foreach ($dlpSidebarStages as $dlpSidebarStage): ?>
            <?php
            $dlpStatus = $dlpSidebarStage['status'];
            $dlpStatusClass = $dlpStatus === 'verified' ? ' dlp-complete' : ($dlpStatus === 'in_progress' ? ' dlp-review' : '');
            ?>
            <button type="button" class="dlp-nav-item dlp-stage<?= $dlpStatusClass; ?>" data-dlp-section="<?= html_escape($dlpSidebarStage['key']); ?>">
                <span class="dlp-stage-icon" aria-hidden="true">
                    <?php if ($dlpStatus === 'verified'): ?><i class="fa fa-check"></i><?php else: ?><?= $dlpSidebarStage['number']; ?><?php endif; ?>
                </span>
                <span class="dlp-nav-label"><?= html_escape($dlpSidebarStage['label']); ?></span>
                <?php
                /*
                Status label retained for future use:
                if ($dlpStatus === 'verified') {
                    echo '<small>Verified</small>';
                } elseif ($dlpStatus === 'in_progress') {
                    echo '<small>In progress</small>';
                }
                */
                ?>
            </button>
        <?php endforeach; ?>

        <h2 class="dlp-nav-heading">Project Records</h2>
        <button type="button" class="dlp-nav-item dlp-record" data-dlp-section="project-location"><span class="dlp-record-icon" aria-hidden="true"><i class="fa fa-circle"></i></span><span class="dlp-nav-label">Project Location</span></button>
        <button type="button" class="dlp-nav-item dlp-record" data-dlp-section="project-photos"><span class="dlp-record-icon" aria-hidden="true"><i class="fa fa-circle"></i></span><span class="dlp-nav-label">Project Photos</span></button>
        <button type="button" class="dlp-nav-item dlp-record" data-dlp-section="project-remark"><span class="dlp-record-icon" aria-hidden="true"><i class="fa fa-circle"></i></span><span class="dlp-nav-label">Project Remark</span></button>
        <button type="button" class="dlp-nav-item dlp-record" data-dlp-section="project-documents"><span class="dlp-record-icon" aria-hidden="true"><i class="fa fa-circle"></i></span><span class="dlp-nav-label">Project Documents</span></button>
    </nav>
</aside>