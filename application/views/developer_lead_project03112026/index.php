<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Project · Developer Led</title>
    <?php $this->load->view('common/dashhead'); ?>
    <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet">
    <link href="<?= base_url('new_assets/css/developer-lead-project.css'); ?>" rel="stylesheet">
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
                    <div class="dlp-panel" id="dlpPanelBasic" data-dlp-panel="basic">
                        <?php // Connect this action to a validated developer-led save route when one exists. ?>
                        <form id="developerLeadProjectForm" method="post" action="" enctype="multipart/form-data">
                            <?php if ($this->config->item('csrf_protection')) { ?>
                                <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">
                            <?php } ?>
                            <?php $this->load->view('developer_lead_project/partials/basic_information'); ?>
                            <?php $this->load->view('developer_lead_project/partials/project_timeline'); ?>
                            <?php $this->load->view('developer_lead_project/partials/form_actions'); ?>
                        </form>
                    </div>
                    <?php $this->load->view('developer_lead_project/partials/process_stages'); ?>
                    <?php $this->load->view('developer_lead_project/partials/project_records'); ?>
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