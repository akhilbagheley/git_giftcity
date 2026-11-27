<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title><?php if (isset($project) && !empty($project)) echo 'Update Project';
            else echo 'Add Project'; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/dashhead'); ?>
    <link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/project.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('new_assets/css/lightbox.min.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('new_assets/css/glightbox.min.css'); ?>" /> 
</head>

<body>
    <?php $this->load->view('common/dashheader'); ?>
    <main>
        <div class="main-view-area zoom-section bg-sky-light" id="projectMonitoringListZoomSection">
            <div class="page-header-view py-2 mb-3">
                <div class="container-fluid">
                    <div class="page-top-title page-header m-0">
                        <h2>
                            <?php if (isset($project) && !empty($project)) echo $this->lang->line('update_project') ;
                            else echo $this->lang->line('add_project'); ?> 
                        </h2>
                        
                        <div class="btn-toolbar">
                            <button class="btn btn-secondary btn-sm" type="button" onclick="window.history.back();">
                                <i class="fa fa-arrow-left"></i> <span class="btn-text">Go Back</span>
                            </button>
                            <?php if (isset($project) && !empty($project) && $project != null) { ?>
                                <a class="btn btn-info btn-sm" target="_blank" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($project->project_id)) ?>">
                                    <i class="fa fa-eye"></i> <span class="btn-text">View Summary</span> </a>

                            <?php } ?>

                            </a>
                            <button class="btn btn-primary btn-sm" type="button" id="projectMonitoringListZoomBtn">
                                <i class="fa fa-expand" id="projectMonitoringListZoomIcon"></i><span class="btn-text">Full Screen</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Filter Start Here -->
            <div class="container-fluid">
                <div class="main-body-content">
                    <?php if (isset($project) && !empty($project)) { ?>
                        <div class="project-update__timeline">
                            <!-- <p class="last__update"><span class="update_icon"><i class="fas fa-clock"></i>Last Updated: </span><span class="update__time"><//?= date('d M Y, h:i A') ?></span></p> -->
                            <h2 class="project-name__title">
                                <?php if (isset($project) && !empty($project)) echo $project->project_title; ?>
                            </h2> 
                        </div>
                    <?php } ?>
                    <!-- ./Project Name -->
                    <?php if (isset($project) && !empty($project)) {
                         $userData = getUserDetailsByUserId($project->updated_by)
                        ?>
                        <p class="last__update">
                            <span class="update_icon"><i class="fas fa-clock"></i> Last Updated: </span>
                            <span class="update__time"><?= date('d M Y, h:i A', strtotime($project->updated_on)) ?></span>

                            <?php if (!empty($userData)) { ?>
                                    <span class="update_icon"><i class="fas fa-user"></i> Last Updated By: </span>
                                    <span class="update__time">
                                        <?= $userData->user_full_name . ' (' . $userData->user_designation . ')' ?>
                                    </span>
                                <?php } ?>
                        </p>
                    <?php  }; ?>
                    <div class="add-project-sec">
                       
                        <div class="add-project-labels custom_scrollbar" id="addProjectSecLabel">
                            <div class="tab-navigation-wrapper mobile-view-tab d-none">
                                <div class="d-flex justify-content-between align-items-center mobile-tab-navigation">
                                    <button id="prevTab" class="btn btn-primary previous-bt">
                                        <i class="fas fa-chevron-left"></i><span>Prev</span>
                                    </button>
                                    <span id="currentTabLabel" class="current-tab-text text-center"></span>
                                    <button id="nextTab" class="btn btn-primary next-bt">
                                        <span>Next</span><i class="fas fa-chevron-right"></i>
                                    </button>
                                </div>
                            </div>
                          <ul class="nav nav-tabs" id="projectTabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="basic-info-tab" data-toggle="tab" href="#basic-info" role="tab">
                                        <span class="tab-menu-text"> <i class="fas fa-info-circle"></i> <?= $this->lang->line('basic_information'); ?> </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="features-tab" data-toggle="tab" href="#features" role="tab">
                                        <span class="tab-menu-text"> <i class="fas fa-cogs"></i> <?= $this->lang->line('project_features'); ?> </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="kpi-tab" data-toggle="tab" href="#kpi" role="tab">
                                        <span class="tab-menu-text"> <i class="fas fa-chart-line"></i> <?= $this->lang->line('project_kpi') ?> </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="approvals-tab" data-toggle="tab" href="#approvals" role="tab">
                                        <span class="tab-menu-text"> <i class="fas fa-thumbs-up"></i> <?= $this->lang->line('project_approvals'); ?> </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="dpr-tab" data-toggle="tab" href="#dpr" role="tab">
                                        <span class="tab-menu-text"> <i class="fas fa-file-alt"></i><?= $this->lang->line('detailed_project_report'); ?> </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="land-tab" data-toggle="tab" href="#land" role="tab">
                                        <span class="tab-menu-text"> <i class="fas fa-map-marked-alt"></i> <?= $this->lang->line('land_acquisition'); ?> </span>
                                    </a>
                                </li>
                                <!-- <li class="nav-item">
                                    <a class="nav-link" id="tech-approval-tab" data-toggle="tab" href="#tech-approval" role="tab">
                                        <span class="tab-menu-text"> <i class="fas fa-check-double"></i> <?= $this->lang->line('technical_administrative_approval'); ?> </span>
                                    </a>
                                </li> -->
                                <li class="nav-item">
                                    <a class="nav-link" id="tender-tab" data-toggle="tab" href="#tender" role="tab">
                                        <span class="tab-menu-text"> <i class="fas fa-gavel"></i> <?= $this->lang->line('tender_process'); ?> </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="contractor-tab" data-toggle="tab" href="#contractor" role="tab">
                                        <span class="tab-menu-text"> <i class="fas fa-user-tie"></i> <?= $this->lang->line('contractor_onboarding'); ?> </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="design_drawing-tab" data-toggle="tab" href="#design_drawing" role="tab">
                                        <span class="tab-menu-text">
                                            <i class="fas fa-drafting-compass"></i> <?= $this->lang->line('design_drawing'); ?> </span>
                                    </a>
                                </li>
                                <!-- <li class="nav-item ">
                                    <a class="nav-link" id="fund-tab" data-toggle="tab" href="#fund" role="tab">
                                        <span class="tab-menu-text"> <i class="fas fa-wallet"></i> <?= $this->lang->line('fund_break_up'); ?> </span>
                                    </a>
                                </li> -->
                                 <li class="nav-item">
                                    <a class="nav-link" id="fund-Distribution-tab" data-toggle="tab" href="#fundDistribution" role="tab">
                                        <span class="tab-menu-text"> <i class="fas fa-wallet"></i> <?= $this->lang->line('fund_distribution'); ?> </span>
                                    </a>
                                </li>
                                 <li class="nav-item">
                                    <a class="nav-link" id="financial-plan-tab" data-toggle="tab" href="#financialPlan" role="tab">
                                        <span class="tab-menu-text"> <i class="fas fa-wallet"></i> <?= $this->lang->line('financial_plan'); ?> </span>
                                    </a>
                                </li>
                                 <li class="nav-item">
                                    <a class="nav-link" id="fund-Progress-tab" data-toggle="tab" href="#fundProgress" role="tab">
                                        <span class="tab-menu-text"> <i class="fas fa-wallet"></i> <?= $this->lang->line('fund_progess'); ?> </span>
                                    </a>
                                </li>
                                <!-- <li class="nav-item d">
                                    <a class="nav-link" id="tilizationCertificate-tab" data-toggle="tab" href="#utilizationCertificate" role="tab">
                                        <span class="tab-menu-text"> <i class="fas fa-certificate"></i><?= $this->lang->line('utilization_certificate'); ?> </span>
                                    </a>
                                </li> -->
                                <li class="nav-item">
                                    <a class="nav-link" id="contact-tab" data-toggle="tab" href="#contact" role="tab">
                                        <span class="tab-menu-text"> <i class="fas fa-address-book"></i> <?= $this->lang->line('contact_information'); ?> </span>
                                    </a>
                                </li>
                                <li class="nav-item d-sm-none">
                                    <a class="nav-link" id="location-tab" data-toggle="tab" href="#location" role="tab">
                                        <span class="tab-menu-text"> <i class="fas fa-map-marker-alt"></i> <?= $this->lang->line('project_location_coordinates'); ?> </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="remark-tab" data-toggle="tab" href="#remarkTab" role="tab">
                                        <span class="tab-menu-text"> <i class="fas fa-comment-dots"></i> <?= $this->lang->line('project_remark'); ?> </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="docs-tab" data-toggle="tab" href="#docs" role="tab">
                                        <span class="tab-menu-text"> <i class="fas fa-clipboard-check"></i> <?= $this->lang->line('project_documents'); ?> </span>
                                    </a>
                                </li>
                                <li class="nav-item d-sm-none">
                                    <a class="nav-link" id="photos-tab" data-toggle="tab" href="#photos" role="tab">
                                        <span class="tab-menu-text"> <i class="fas fa-camera-retro"></i> </i> <?= $this->lang->line('project_photos'); ?> </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="nocs-tab" data-toggle="tab" href="#nocs" role="tab">
                                        <span class="tab-menu-text"> <i class="fas fa-shield-alt"></i><?= $this->lang->line('project_nocs_tab_name'); ?> </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="manpower_machinery-tab" data-toggle="tab" href="#manpower_machinery" role="tab">
                                        <span class="tab-menu-text"> <i class="fas fa-hard-hat"></i> <?= $this->lang->line('manpower_machinery') ?> </span>
                                    </a>
                                </li>


                            </ul>

                        </div>
                        <!-- ./Add Project Menu Options -->
                        <div class="project-add-area custom_scrollbar"> 
                            <!-- Tab panes -->
                            <?php if (!empty($this->session->flashdata('message'))) { ?>
                                <div class="alert alert-primary alert-dismissable" role="alert">
                                    <?php echo $this->session->flashdata('message'); ?>
                                </div>
                            <?php } ?>
                            <form id="user_form" class="outer-repeater float-none form-layout edit-project-view" method="POST" enctype="multipart/form-data">
                                <input name="project_id" id="project_id" value="<?php if (isset($project) && !empty($project)) {
                                                                                    echo encrypt($project->project_id);
                                                                                } ?>" type="hidden" />
                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="basic-info" role="tabpanel">
                                        <div class="tab-content__inner__data">
                                            <div class="tab-pane-header">
                                                <h2 class="tab-pane-title">
                                                    <i class="fa-solid fa-circle-info"></i>
                                                    <span> <?= $this->lang->line('basic_information') ?></span>
                                                </h2>
                                            </div>
                                            <div class="tab-content-body" id="collapse1">
                                                <?php $this->load->view('masters/add-project/BasicDetails'); ?>
                                            </div>
                                        </div>
                                        <!-- ./Tab Inner Data -->
                                    </div>
                                    <!-- ./Basic Information Content -->

                                    <?php
                                    $accessMenu = userPermissionAllMenue();

                                    if ((!empty($accessMenu)) && $accessMenu->update_project_feature == 1) { ?>
                                        <div class="tab-pane fade" id="features" role="tabpanel">
                                            <div class="tab-content__inner__data">
                                                <div class="tab-pane-header">
                                                   <h2 class="tab-pane-title"><i class="fas fa-cogs"></i> <span><?= $this->lang->line('project_features') ?></span></h2>
                                                </div>
                                                <div class="tab-content-body" id="collapse001">
                                                    <?php $this->load->view('masters/add-project/project_features'); ?>
                                                </div>
                                            </div>
                                            <!-- ./Tab Inner Data -->
                                        </div>
                                    <?php } ?>
                                    <!-- ./Project Features Content -->

                                    <?php
                                    $accessMenu = userPermissionAllMenue();

                                    if ((!empty($accessMenu)) && $accessMenu->update_project_feature == 1) { ?>
                                        <div class="tab-pane fade" id="kpi" role="tabpanel">
                                            <div class="tab-content__inner__data">
                                                <div class="tab-pane-header">
                                                  <h2 class="tab-pane-title"><i class="fas fa-chart-line"></i><span><?= $this->lang->line('project_kpi') ?></span></h2>
                                                </div>
                                                <div class="tab-content-body" id="collapse002">
                                                    <?php $this->load->view('masters/add-project/project_kpi'); ?>
                                                </div>
                                            </div>
                                            <!-- ./Tab Inner Data -->
                                        </div>
                                    <?php } ?>
                                    <!-- ./Project KPI Content -->

                                    <?php
                                    if ((!empty($accessMenu)) && $accessMenu->add_project_approval == 1) { ?>
                                        <div class="tab-pane fade" id="approvals" role="tabpanel">
                                            <div class="tab-content__inner__data">
                                                <div class="tab-pane-header">
                                                   <h2 class="tab-pane-title">
                                                        <i class="fas fa-thumbs-up"></i>
                                                        <span> <?= $this->lang->line('project_approvals') ?></span>
                                                    </h2>
                                                </div>
                                                <div class="tab-content-body" id="collapse2">
                                                    <?php $this->load->view('masters/add-project/ProjectApprovals'); ?>
                                                </div>
                                            </div>
                                            <!-- ./Tab Inner Data -->
                                        </div>
                                    <?php } ?>
                                    <!-- ./Project Approvals Content -->

                                    <?php if ((!empty($accessMenu)) && $accessMenu->add_project_detailed_report == 1) { ?>
                                        <div class="tab-pane fade" id="dpr" role="tabpanel">
                                            <div class="tab-content__inner__data">
                                                <div class="tab-pane-header">
                                                    <h2 class="tab-pane-title"><i class="fas fa-file-alt"></i>
                                                        <span><?= $this->lang->line('detailed_project_report') ?></span>
                                                    </h2>
                                                </div>
                                                <div class="tab-content-body" id="collapse3">
                                                    <?php $this->load->view('masters/add-project/DPRReport'); ?>
                                                </div>
                                            </div>
                                            <!-- ./Tab Inner Data -->
                                        </div>
                                    <?php } ?>
                                    <!-- ./Detailed Project Report Content -->

                                    <?php if ((!empty($accessMenu)) && $accessMenu->add_project_land_acquisition == 1) { ?>
                                        <div class="tab-pane fade" id="land" role="tabpanel">
                                            <div class="tab-content__inner__data">
                                                <div class="tab-pane-header">
                                                    <h2 class="tab-pane-title">
                                                        <i class="fas fa-map-marked-alt"></i>
                                                        <span> <?= $this->lang->line('land_acquisition') ?></span>
                                                    </h2>
                                                </div>
                                                <div class="tab-content-body" id="collapse4">
                                                    <?php $this->load->view('masters/add-project/LandAcquisition'); ?>
                                                </div>
                                            </div>
                                            <!-- ./Tab Inner Data -->
                                        </div>
                                    <?php } ?>
                                    <!-- ./Land Acquisition Content -->

                                    <?php if ((!empty($accessMenu)) && $accessMenu->add_project_tech_adminstrative == 1) { ?>
                                        <div class="tab-pane fade" id="tech-approval" role="tabpanel">
                                            <div class="tab-content__inner__data">
                                                <div class="tab-pane-header">
                                                   <h2 class="tab-pane-title">
                                                        <i class="fas fa-check-double"></i>
                                                        <span> <?= $this->lang->line('technical_administrative_approval') ?></span>
                                                    </h2>
                                                </div>
                                                <div class="tab-content-body" id="collapse5">
                                                    <?php $this->load->view('masters/add-project/Tech_Admin_Approval'); ?>
                                                </div>
                                            </div>
                                            <!-- ./Tab Inner Data -->
                                        </div>
                                    <?php } ?>
                                    <!-- ./Technical / Administrative Approval Content -->

                                    <?php if ((!empty($accessMenu)) && $accessMenu->add_project_tender == 1) { ?>
                                        <div class="tab-pane fade" id="tender" role="tabpanel">
                                            <div class="tab-content__inner__data">
                                                <div class="tab-pane-header">
                                                    <h2 class="tab-pane-title">
                                                        <i class="fas fa-gavel"></i>
                                                        <span> <?= $this->lang->line('tender_process') ?></span>
                                                    </h2>
                                                </div>
                                                <div class="tab-content-body" id="collapse6">
                                                    <?php $this->load->view('masters/add-project/TenderProcess'); ?>
                                                </div>
                                            </div>
                                            <!-- ./Tab Inner Data -->
                                        </div>
                                    <?php } ?>
                                    <!-- ./Tender Process Content -->

                                    <?php if ((!empty($accessMenu)) && $accessMenu->add_project_work_process == 1) { ?>
                                        <div class="tab-pane fade" id="contractor" role="tabpanel">
                                            <div class="tab-content__inner__data">
                                                <div class="tab-pane-header">
                                                    <h2 class="tab-pane-title">
                                                        <i class="fas fa-user-tie"></i>
                                                        <span> <?= $this->lang->line('contractor_onboarding') ?></span>
                                                    </h2>
                                                </div>
                                                <div class="tab-content-body" id="collapse7">
                                                    <?php $this->load->view('masters/add-project/WorkProcess'); ?>
                                                </div>
                                            </div>
                                            <!-- ./Tab Inner Data -->
                                        </div>
                                    <?php } ?>
                                    <!-- ./Contractor Onboarding Content -->

                                    <?php if ((!empty($accessMenu)) && $accessMenu->add_project_work_process == 1) { ?>
                                        <div class="tab-pane fade" id="design_drawing" role="tabpanel">
                                            <div class="tab-content__inner__data">
                                                <div class="tab-pane-header">
                                                    <h2 class="tab-pane-title">
                                                        <i class="fas fa-drafting-compass"></i>
                                                        <span> <?= $this->lang->line('design_drawing') ?></span>
                                                    </h2>
                                                </div>
                                                <div class="tab-content-body" id="collapse7">
                                                    <?php $this->load->view('masters/add-project/design_drawing'); ?>
                                                </div>
                                            </div>
                                            <!-- ./Tab Inner Data -->
                                        </div>
                                    <?php } ?>
                                    <!-- ./Contractor Onboarding Content -->

                                    <?php if ((!empty($accessMenu)) && $accessMenu->add_fund_breakup == 1) { ?>
                                        <div class="tab-pane fade" id="fund" role="tabpanel">
                                            <div class="tab-content__inner__data">
                                                <div class="tab-pane-header">
                                                    <h2 class="tab-pane-title">
                                                        <i class="fas fa-wallet"></i>
                                                        <span> <?= $this->lang->line('fund_break_up') ?></span>
                                                    </h2>
                                                </div>
                                                <div class="tab-content-body" id="collapse8">
                                                    <?php $this->load->view('masters/add-project/FundBreakUp'); ?>
                                                </div>
                                            </div>
                                            <!-- ./Tab Inner Data -->
                                        </div>
                                        <div class="tab-pane fade" id="fundDistribution" role="tabpanel">
                                            <div class="tab-content__inner__data">
                                                <div class="tab-pane-header">
                                                    <h2 class="tab-pane-title">
                                                        <i class="fas fa-wallet"></i>
                                                        <span> <?= $this->lang->line('fund_distribution') ?></span>
                                                    </h2>
                                                </div>
                                                <div class="tab-content-body" id="collapse8">
                                                    <?php $this->load->view('masters/add-project/fundDistribution'); ?>
                                                </div>
                                            </div>
                                            <!-- ./Tab Inner Data -->
                                        </div>
                                        <div class="tab-pane fade" id="financialPlan" role="tabpanel">
                                            <div class="tab-content__inner__data">
                                                <div class="tab-pane-header">
                                                    <h2 class="tab-pane-title">
                                                        <i class="fas fa-wallet"></i>
                                                        <span> <?= $this->lang->line('financial_plan') ?></span>
                                                    </h2>
                                                </div>
                                                <div class="tab-content-body" id="collapse8">
                                                    <?php $this->load->view('masters/add-project/financialPlan'); ?>
                                                </div>
                                            </div>
                                            <!-- ./Tab Inner Data1 -->
                                        </div>
                                        <div class="tab-pane fade" id="fundProgress" role="tabpanel">
                                            <div class="tab-content__inner__data">
                                                <div class="tab-pane-header">
                                                    <h2 class="tab-pane-title">
                                                        <i class="fas fa-wallet"></i>
                                                        <span> <?= $this->lang->line('fund_progess') ?></span>
                                                    </h2>
                                                </div>
                                                <div class="tab-content-body" id="collapse8">
                                                    <?php $this->load->view('masters/add-project/fundProgress'); ?>
                                                </div>
                                            </div>
                                            <!-- ./Tab Inner Data1 -->
                                        </div>
                                        <div class="tab-pane fade" id="utilizationCertificate" role="tabpanel">
                                            <div class="tab-content__inner__data">
                                                <div class="tab-pane-header">
                                                  <h2 class="tab-pane-title">
                                                        <i class="fas fa-certificate"></i>
                                                        <span> Utilization Certificate</span>
                                                    </h2>
                                                </div>
                                                <div class="tab-content-body" id="collapse9">
                                                    <?php $this->load->view('masters/add-project/utilization-certificate'); ?>
                                                </div>
                                            </div>
                                            <!-- ./Tab Inner Data -->
                                        </div>  
                                    <?php } ?>
                                    <!-- ./Fund Break Up Content -->

                                    <?php if ((!empty($accessMenu)) && $accessMenu->add_project_contact_info == 1) { ?>
                                        <div class="tab-pane fade" id="contact" role="tabpanel">
                                            <div class="tab-content__inner__data">
                                                <div class="tab-pane-header">
                                                    <h2 class="tab-pane-title">
                                                        <i class="fas fa-address-book"></i>
                                                        <span> <?= $this->lang->line('contact_information') ?></span>
                                                    </h2>
                                                </div>
                                                <div class="tab-content-body" id="collapse10">
                                                    <?php $this->load->view('masters/add-project/ContactInformation'); ?>
                                                </div>
                                            </div>
                                            <!-- ./Tab Inner Data -->
                                        </div>
                                    <?php } ?>
                                    <!-- ./Contact Information Content -->

                                    <?php if ((!empty($accessMenu)) && $accessMenu->add_project_location_coordinate == 1) { ?>
                                        <div class="tab-pane fade" id="location" role="tabpanel">
                                            <div class="tab-content__inner__data">
                                                <div class="tab-pane-header">
                                                    <h2 class="tab-pane-title">
                                                        <i class="fas fa-map-marker-alt"></i>
                                                        <span><?= $this->lang->line('project_location_coordinates') ?></span>
                                                    </h2>
                                                </div>
                                                <div class="tab-content-body" id="collapse11">
                                                    <?php $this->load->view('masters/add-project/ProjectLocationCoordinates'); ?>
                                                </div>
                                            </div>
                                            <!-- ./Tab Inner Data -->
                                        </div>
                                    <?php } ?>
                                    <!-- ./Project Location/Coordinates Content -->

                                    <?php if ((!empty($accessMenu)) && $accessMenu->project_remarks == 1) { ?>
                                        <div class="tab-pane fade" id="remarkTab" role="tabpanel">
                                            <div class="tab-content__inner__data">
                                                <div class="tab-pane-header">
                                                    <h2 class="tab-pane-title">
                                                        <i class="fas fa-comment-dots"></i>
                                                        <span> <?= $this->lang->line('project_remark') ?></span>
                                                    </h2>
                                                </div>
                                                <div class="tab-content-body" id="collapse13">
                                                    <?php $this->load->view('masters/add-project/Project-remark'); ?>
                                                </div>
                                            </div>
                                            <!-- ./Tab Inner Data -->
                                        </div>
                                    <?php } ?>
                                    <!-- ./Project Remark Content -->

                                    <?php if ((!empty($accessMenu)) && $accessMenu->project_docuemnts == 1) { ?>
                                        <div class="tab-pane fade" id="docs" role="tabpanel">
                                            <div class="tab-content__inner__data">
                                                <div class="tab-pane-header">
                                                     <h2 class="tab-pane-title">
                                                        <i class="fas fa-clipboard-check"></i>
                                                        <span> <?= $this->lang->line('project_documents') ?></span>
                                                    </h2>
                                                </div>
                                                <div class="tab-content-body" id="collapse14">
                                                    <?php $this->load->view('masters/add-project/Project-documents'); ?>
                                                </div>
                                            </div>
                                            <!-- ./Tab Inner Data -->
                                        </div>
                                    <?php } ?>
                                    <!-- ./Project Documents Content -->

                                    <?php if ((!empty($accessMenu)) && $accessMenu->project_photos == 1) { ?>
                                        <div class="tab-pane fade" id="photos" role="tabpanel">
                                            <div class="tab-content__inner__data">
                                                <div class="tab-pane-header">
                                                    <h2 class="tab-pane-title">
                                                        <i class="fas fa-camera-retro"></i>
                                                        <span> <?= $this->lang->line('project_photos') ?></span>
                                                    </h2>
                                                </div>
                                                <div class="tab-content-body" id="collapse15">
                                                    <?php $this->load->view('masters/add-project/Project-photo'); ?>
                                                </div>
                                            </div>
                                            <!-- ./Tab Inner Data -->
                                        </div>
                                    <?php } ?>
                                    <!-- ./Project Photos Content -->

                                    <?php if ((!empty($accessMenu)) && $accessMenu->project_nocs == 1) { ?>
                                        <div class="tab-pane fade" id="nocs" role="tabpanel">
                                            <div class="tab-content__inner__data">
                                                <div class="tab-pane-header">
                                                    <h2 class="tab-pane-title">
                                                        <i class="fas fa-shield-alt"></i>
                                                        <span> <?= $this->lang->line('project_nocs_tab_name') ?></span>
                                                    </h2>
                                                </div>
                                                <div class="tab-content-body" id="collapse16">
                                                    <?php $this->load->view('masters/add-project/Project-noc'); ?>
                                                </div>
                                            </div>
                                            <!-- ./Tab Inner Data -->
                                        </div>
                                    <?php } ?>
                                    <!-- ./Project NOC's Content -->

                                    <?php if ((!empty($accessMenu)) && $accessMenu->project_nocs == 1) { ?>
                                        <div class="tab-pane fade" id="manpower_machinery" role="tabpanel">
                                            <div class="tab-content__inner__data">
                                                <div class="tab-pane-header">
                                                    <h2 class="tab-pane-title">
                                                        <i class="fas fa-hard-hat"></i>
                                                        <span><?= $this->lang->line('manpower_machinery') ?></span>
                                                    </h2>
                                                </div>
                                                <div class="tab-content-body" id="collapse17">
                                                    <?php $this->load->view('masters/add-project/manpower_machinery'); ?>
                                                </div>
                                            </div>
                                            <!-- ./Tab Inner Data -->
                                        </div>
                                    <?php } ?>

                                    <!-- ./Project NOC's Content -->


                                       







                                    <?php /* if ((!empty($accessMenu)) && $accessMenu->add_project_dependencies == 1) { ?>
                                            <div class="card">
                                                <div class="panel-heading" id="heading9">
                                                    <h2 class="panel-title">
                                                        <button class="text-left collapsed" type="button" data-toggle="collapse" data-target="#collapse9" aria-expanded="false" aria-controls="collapse9">
                                                            Project Dependencies
                                                        </button>
                                                    </h2>
                                                </div>
                                                <div id="collapse9" class="collapse" aria-labelledby="heading9" data-parent="#accordion">
                                                    <?php $this->load->view('masters/add-project/ProjectDependencies'); ?>

                                                </div>
                                            </div>
                                        <?php } */ ?>

                                    <?php /* if ((!empty($accessMenu)) && $accessMenu->add_project_oth_dependencies == 1) { ?>
                                            <div class="card">
                                                <div class="panel-heading" id="heading12">
                                                    <h2 class="panel-title">
                                                        <button class="text-left collapsed" type="button" data-toggle="collapse" data-target="#collapse12" aria-expanded="false" aria-controls="collapse12">
                                                            Other Project Dependencies
                                                        </button>
                                                    </h2>
                                                </div>
                                                <div id="collapse12" class="collapse" aria-labelledby="heading12" data-parent="#accordion">
                                                    <?php $this->load->view('masters/add-project/OtherProjectDependencies'); ?>
                                                </div>
                                            </div>
                                        <?php } */ ?>

                                    <ul class="list-inline responseInline mt-3">
                                        <li class="list-inline-item btn-toolbar justify-content-center">
                                            <img id="load_icon"
                                                src="<?= base_url('assets/public/loading_icon.gif'); ?>"
                                                class="menu-icon">
                                            <?php
                                            if ($mode != 'viewOnly') {
                                                if (isset($project) && !empty($project)) {
                                                    if (!empty($accessMenu) && $accessMenu->update_project == 1) {
                                            ?>
                                                        <input class="btn btn-primary createTask red-tooltip px-4"
                                                            type="button" id="project_submit" name="project_submit"
                                                            title="Click to Update Project"
                                                            value=" <?= $this->lang->line('update') ?> ">
                                                    <?php
                                                    }
                                                } else {
                                                    ?>
                                                    <input class="btn btn-primary createTask red-tooltip px-4"
                                                        type="button" id="project_submit" name="project_submit"
                                                        title="Click to Add Project"
                                                        value=" <?= $this->lang->line('submit') ?> ">
                                            <?php
                                                }
                                            } ?>
                                        </li>
                                       
                                    </ul>
                                </div>
                                <!-- ./Tab Content Area -->
                            </form>
                            <!-- ./Form End -->
                        </div>
                        <!-- ./Add Project Area -->
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div class="modal simastha-modal fade" id="amountLogModal" tabindex="-1" role="dialog" aria-labelledby="amountLogModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="amountLogModalTitle">Amount History Log</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="logTable">
                            <thead class="thead-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Old Amount (₹)</th>
                                    <th>New Amount (₹)</th>
                                    <th>Changed By</th>
                                    <th>Changed Date & Time</th>
                                </tr>
                            </thead>
                            <tbody id="amountLogDataBody">
                                </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    <div class="modal simastha-modal fade" id="revisionModal"  tabindex="-1"  role="dialog"  aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" id="revisionModalContent">

            <!-- AJAX se dynamic content yaha aayega -->

        </div>
    </div>
</div>

<?php /* ?>

    <div class="modal simastha-modal fade" id="revisionModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Revision (संशोधन दर्ज करें)</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

                    <div class="card-body p-2 pb-0">
                        <?php if(!empty($project_revisions)): ?>
                        <div class="col-12 mt-3">
                            <label class="form-label text-primary"><strong>Revision History / संशोधित विवरण</strong></label>
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Rev No.</th>
                                            <th>Revision Type</th>
                                            <th>Revised Date</th>
                                            <th>Base Amount</th>
                                            <th>GST Amount</th>
                                            <th>Total Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($project_revisions as $rev): ?>
                                        <tr>
                                            <td>v<?= $rev->revision_number ?></td>
                                            <td><?= ucfirst($rev->revision_type) ?></td>
                                            <td><?= date('d-m-Y', strtotime($rev->sanction_date)) ?></td>
                                            <td>₹<?= $rev->amount ?> Cr.</td>
                                            <td>₹<?= $rev->gst_amount ?></td>
                                            <td><strong>₹<?= $rev->total_amount ?></strong></td>
                                            
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <?php endif; ?>
            </div>
            <form id="form_project_revision" enctype="multipart/form-data">
                <div class="modal-body">
                  
                    
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Revision Category <span class="text-danger">*</span></label>
                            <select name="revision_type" id="rev_type" class="form-control" required>
                                <option value="agreement">Agreement Amount Revision</option>
                                <option value="technical">Technical Sanction Revision</option>
                                <option value="administrative">Administrative Sanction Revision</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Revised Date <span class="text-danger">*</span></label>
                            <input type="date" name="sanction_date" id="sanction_date" class="form-control" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Revised Agreement Value (Original + Amendment) <span class="text-danger">*</span></label>
                            <input type="text" name="amount" id="rev_amount" class="form-control" onkeypress="onlynumeric(event)" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>GST (%)</label>
                            <input type="text" name="gst_percent" id="rev_gst_percent" class="form-control" value="18.00">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Total (With GST)</label>
                            <input type="text" name="total_amount" id="rev_total_amount" class="form-control" readonly>
                        </div>
                        <div class="col-md-12 form-group">
                            <label>Revision Reason / Remark <span class="text-danger">*</span></label>
                            <textarea name="remarks" id="remarks" class="form-control" rows="2" required></textarea>
                        </div>
                        <div class="col-md-12 form-group">
                            <label>Upload Revised Authority Letter / Order</label>
                            <input type="file" name="revision_doc" id="revision_doc" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" id="btn_save_revision" class="btn btn-success">Save Revision</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php */ ?>

    <div class="modal simastha-modal fade" id="editCallModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" id="modal_content_area">
            <div class="modal-body text-center">
                <i class="fa fa-spinner fa-spin fa-2x"></i> Loading...
            </div>
        </div>
    </div>
</div>
    <!-- Begin page -->
    <?php $this->load->view('common/dashfoot'); ?>
    <?php $this->load->view('masters/ProjectAddViewJS'); ?>
</body>


<style>
    .full-size-textarea {
        width: 100%;
        height: 100% !important;
        resize: none;
        /* optional: disable resizing */
    }
</style>

</html> 