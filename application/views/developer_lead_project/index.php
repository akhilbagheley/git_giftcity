<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Project · Developer Led</title>
    <?php $this->load->view('common/dashhead'); ?>
    <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet">
    <link href="<?= base_url('new_assets/css/developer-lead-project.css'); ?>" rel="stylesheet">
    <style>
        .dlp-field-error { color: #b42318; display: block; margin-top: .35rem; }
        .dlp-static-form [aria-invalid="true"] { border-color: #b42318; }
        .dlp-timeline-overdue { color: #b42318; font-weight: 600; }
    </style>
</head>

<body>
    <?php $this->load->view('common/dashheader'); ?>
    <main class="dlp-main-shell">
        <div class="container-fluid">
            <?php $this->load->view('developer_lead_project/partials/page_header'); ?>
            <div class="dlp-workspace py-3" id="dlpWorkspace">
                <div class="dlp-overlay" id="dlpSidebarOverlay" aria-hidden="true"></div>
                <?php $this->load->view('developer_lead_project/partials/sidebar'); ?>
                <section class="dlp-content-area" aria-label="Project information">
                    <div class="dlp-mobile-panel-bar">
                        <button type="button" class="dlp-mobile-toggle text-primary" id="dlpMobileToggle" aria-controls="dlpSidebar" aria-expanded="false"><i class="fa fa-bars" aria-hidden="true"></i><span>Menu</span></button>
                        <span id="dlpMobilePanelTitle">Basic Information</span>
                    </div>

                    <?php $this->load->view('developer_lead_project/sections/basic_information'); ?>
                    <?php $this->load->view('developer_lead_project/sections/planning/project_approval'); ?>
                    <?php $this->load->view('developer_lead_project/sections/planning/dpr'); ?>
                    <?php $this->load->view('developer_lead_project/sections/planning/tender_process'); ?>
                    <?php $this->load->view('developer_lead_project/sections/planning/contractor_onboarding'); ?>
                    <?php $this->load->view('developer_lead_project/sections/stages/allotment'); ?>
                    <?php $this->load->view('developer_lead_project/sections/stages/dp_process'); ?>
                    <?php $this->load->view('developer_lead_project/sections/stages/cc_substructure'); ?>
                    <?php $this->load->view('developer_lead_project/sections/stages/plinth_completion'); ?>
                    <?php $this->load->view('developer_lead_project/sections/stages/cc_superstructure'); ?>
                    <?php $this->load->view('developer_lead_project/sections/stages/cc_mepf'); ?>
                    <?php $this->load->view('developer_lead_project/sections/stages/cc_mepf_stage_ii'); ?>
                    <?php $this->load->view('developer_lead_project/sections/stages/occupancy_certificate'); ?>
                    <?php $this->load->view('developer_lead_project/sections/stages/site_visits'); ?>
                    <?php $this->load->view('developer_lead_project/sections/records/project_location'); ?>
                    <?php $this->load->view('developer_lead_project/sections/records/project_photos'); ?>
                    <?php $this->load->view('developer_lead_project/sections/records/project_remark'); ?>
                    <?php $this->load->view('developer_lead_project/sections/records/project_documents'); ?>
                    
                </section>
            </div>
        </div>
    </main>
    <?php $this->load->view('common/dashfooter'); ?>
    <?php $this->load->view('common/dashfoot'); ?>
    <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
    <?php $this->load->view('developer_lead_project/scripts/project_script'); ?>
</body>

</html>