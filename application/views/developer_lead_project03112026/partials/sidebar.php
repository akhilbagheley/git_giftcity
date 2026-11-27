<aside class="dlp-sidebar" id="dlpSidebar" aria-label="Project navigation">
    <div class="dlp-sidebar-top">
        <span>Project sections</span>
        <button type="button" class="dlp-close-sidebar" id="dlpCloseSidebar" aria-label="Close menu"><i class="fa fa-times" aria-hidden="true"></i></button>
    </div>
    <div class="dlp-project-identity">
        <span class="dlp-project-mark" aria-hidden="true"><i class="fa fa-building"></i></span>
        <div class="dlp-project-copy">
            <span class="dlp-project-eyebrow">Developer Project</span>
            <strong><?= html_escape(isset($project_name) ? $project_name : (isset($project->project_title) ? $project->project_title : 'Project overview')); ?></strong>
            <span><?= html_escape(isset($plot_name) ? $plot_name : 'GIFT City'); ?></span>
        </div>
    </div>
    <nav class="dlp-sidebar-nav" aria-label="Developer-led project sections">
        <button type="button" class="dlp-nav-item dlp-nav-active dlp-basic-nav" data-dlp-section="basic" aria-current="page"><span class="dlp-basic-icon" aria-hidden="true"><i class="fa fa-info-circle"></i></span><span class="dlp-nav-label">Basic Information</span></button>
        <h2 class="dlp-nav-heading">Process Stages</h2>
        <button type="button" class="dlp-nav-item dlp-stage dlp-complete" data-dlp-section="allotment"><span class="dlp-stage-icon" aria-hidden="true"><i class="fa fa-check"></i></span><span class="dlp-nav-label">Allotment</span><small>Approved</small></button>
        <button type="button" class="dlp-nav-item dlp-stage dlp-complete" data-dlp-section="dp-process"><span class="dlp-stage-icon" aria-hidden="true"><i class="fa fa-check"></i></span><span class="dlp-nav-label">DP Process</span><small>Approved</small></button>
        <button type="button" class="dlp-nav-item dlp-stage dlp-review" data-dlp-section="cc-substructure"><span class="dlp-stage-icon" aria-hidden="true">3</span><span class="dlp-nav-label">CC - Substructure</span><small>In review</small></button>
        <button type="button" class="dlp-nav-item dlp-stage" data-dlp-section="plinth-completion" title="View stage details; editing is unavailable"><span class="dlp-stage-icon" aria-hidden="true">4</span><span class="dlp-nav-label">Plinth Completion</span><i class="fa fa-lock dlp-stage-lock" aria-hidden="true"></i></button>
        <button type="button" class="dlp-nav-item dlp-stage" data-dlp-section="cc-superstructure" title="View stage details; editing is unavailable"><span class="dlp-stage-icon" aria-hidden="true">5</span><span class="dlp-nav-label">CC - Superstructure</span><i class="fa fa-lock dlp-stage-lock" aria-hidden="true"></i></button>
        <button type="button" class="dlp-nav-item dlp-stage" data-dlp-section="cc-mepf" title="View stage details; editing is unavailable"><span class="dlp-stage-icon" aria-hidden="true">6</span><span class="dlp-nav-label">CC - MEPF</span><i class="fa fa-lock dlp-stage-lock" aria-hidden="true"></i></button>
        <button type="button" class="dlp-nav-item dlp-stage" data-dlp-section="cc-mepf-stage-ii" title="View stage details; editing is unavailable"><span class="dlp-stage-icon" aria-hidden="true">7</span><span class="dlp-nav-label">CC - MEPF (Stage II)</span><i class="fa fa-lock dlp-stage-lock" aria-hidden="true"></i></button>
        <button type="button" class="dlp-nav-item dlp-stage" data-dlp-section="occupancy-certificate" title="View stage details; editing is unavailable"><span class="dlp-stage-icon" aria-hidden="true">8</span><span class="dlp-nav-label">Occupancy Certificate</span><i class="fa fa-lock dlp-stage-lock" aria-hidden="true"></i></button>
        <h2 class="dlp-nav-heading">Project Records</h2>
        <button type="button" class="dlp-nav-item dlp-record" data-dlp-section="project-location"><span class="dlp-record-icon" aria-hidden="true"><i class="fa fa-plus"></i></span><span class="dlp-nav-label">Project Location</span></button>
        <button type="button" class="dlp-nav-item dlp-record" data-dlp-section="project-photos"><span class="dlp-record-icon" aria-hidden="true"><i class="fa fa-plus"></i></span><span class="dlp-nav-label">Project Photos</span></button>
        <button type="button" class="dlp-nav-item dlp-record" data-dlp-section="project-remark"><span class="dlp-record-icon" aria-hidden="true"><i class="fa fa-plus"></i></span><span class="dlp-nav-label">Project Remark</span></button>
        <button type="button" class="dlp-nav-item dlp-record" data-dlp-section="project-documents"><span class="dlp-record-icon" aria-hidden="true"><i class="fa fa-plus"></i></span><span class="dlp-nav-label">Project Documents</span></button>
    </nav>
</aside>