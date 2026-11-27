<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Project Review</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/dashhead'); ?>
    <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('assets/public/css/style-new.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('assets/public/css/newDash.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/glightbox.min.css'); ?>" rel="stylesheet" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        .task-row {
            background: #2ecdf14a !important;
            color: #000;
            font-weight: 500;
        }

        .sub-task-row {
            background-color: #96aeb35e !important;
        }

        .activethisCard {
            background-color: #907fff !important;
            border-color: #0d0f0f !important;
            border: 2px solid !important;
        }
       
    .btn-group,
    .btn-group .multiselect {
        width: 100% !important;
    }

    .multiselect-selected-text {
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        display: block;
        max-width: 100%;
    }

    .btn-group>.btn {
        height: 38px;
        /* Bootstrap input height */
    }


     .instruction-scroll-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border-color: #3b82f6 !important;
        }
        .instructions-scroll-wrapper::-webkit-scrollbar {
            height: 6px;
        }
        .instructions-scroll-wrapper::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 4px;
        }
        .instructions-scroll-wrapper::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        .instructions-scroll-wrapper::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
       
    
        #modalInstructionChatBody {
            background: linear-gradient(rgba(248, 250, 252, 0.93), rgba(248, 250, 252, 0.93)), url(<?= base_url('new_assets/images/instruction_chat_bg.jpg'); ?>) repeat !important;
            background-size: contain !important;
            background-attachment: local !important;
        }
    

    </style>
</head>
    <?php
    $logged_user = (int)$this->session->userdata('cv_user_id');
    $user_privilege = $this->db
        ->where('user_id', $logged_user)
        ->get('tbl_user_privilege')
        ->row();
    $view_instruction = ($user_privilege && $user_privilege->view_instruction == 1 && $user_privilege->add_instruction != 1 && $logged_user != 1) ? 1 : 0;
    $add_review_remark = userPermission('add_review_remark');
    ?>

<body>
    <div class="review-header-top d-none">
        <div class="logo-text-img">
            <div class="logo-view">
                <img src="<?= base_url('new_assets/images/mp-logo.png'); ?>" alt="mp-logo" />
            </div>
            <h1 class="review-header-title">Ujjain Simhasth 2028<small>Project Monitoring Information System</small></h1>
        </div>
        <h2 class="module-name-heading">Project Review Page</h2>
    </div>
    <?php $this->load->view('common/dashheader'); ?>

    <main>
        <div class="main-view-area zoom-section" id="projectMonitoringListZoomSection">
            <div class="page-header-view py-2 mb-0">
                <div class="container-fluid">
                    <div class="page-top-title page-header m-0">
                        <h2>Project Review </h2>
                        <div class="btn-toolbar">
                            <button class="btn btn-primary mobile-btn" title="Open Sidepanel" id="mobileInActiveClass">
                                <i class="fa fa-bars"></i></span>
                            </button>
                            <button class="btn btn-primary menu-toggle desktop-btn" id="menuToggleBar">
                                <i class="fa fa-bars"></i><span class="btn-text">Open Sidepanel</span>
                            </button>

                            <button class="btn btn-primary" id="searchFilterBtn">
                                <i class="fa fa-filter"></i><span class="btn-text">Filter</span>
                            </button>
                            <button class="btn btn-info btn-sm " id="projectMonitoringListZoomBtn">
                                <i class="fa fa-expand mr-1" id="projectMonitoringListZoomIcon"></i><span class="btn-text">Full Screen</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="review-serach-filter review-page-box p-2 bg-light" id="searchFieldArea" style="display: none;">
                <div class="review-filter-container">
                   
                    <!-- ./field -->
                    <div class="review-field">
                        <div class="multiple-selection-dropdown">
                            <?php
                            $department_id = @$this->input->get('department_id'); ?>
                            <select class="form-control department_select" id="department_id"
                                name="department_id">
                                <?php if (!empty($departentList)) { ?>
                                    <option value="0"><?= $this->lang->line('department_agency') ?></option>
                                    <?php foreach ($departentList as $dptVal) { ?>
                                        <option value="<?php echo $dptVal->agency_id; ?>"
                                            <?php if ($dptVal->agency_id == $department_id) {
                                                echo 'selected';
                                            } ?>>
                                            <?php echo $dptVal->agency_name; ?></option>
                                <?php }
                                } ?>
                            </select>
                        </div>
                    </div>

                     <div class="review-field">
                        <div class="multiple-selection-dropdown">
                            <select name="divisional_approval" id="divisional_approval" class="form-control">
                                <option value="">--<?= $this->lang->line('simhasth_committee_approval') ?>--</option>
                                <option value="1">Yes</option>
                                <option value="2">Pending</option>
                                <option value="3">Not Required</option>
                            </select>
                        </div>
                    </div>

                    <div class="review-field">
                        <div class="multiple-selection-dropdown">
                            <select name="committee_approval" id="committee_approval" class="form-control">
                                <option value="">--<?= $this->lang->line('cs_committee_approval') ?>--</option>
                                <option value="1">Yes</option>
                                <option value="2">Pending</option>
                                <option value="3">Not Required</option>
                            </select>
                        </div>
                    </div>


                    <div class="review-field">
                        <div class="multiple-selection-dropdown">
                            <select name="mantri_approval" id="mantri_approval" class="form-control">
                                <option value="">--<?= $this->lang->line('mantri_parishad_approval') ?>--</option>
                                <option value="1">Yes</option>
                                <option value="2">Pending</option>
                                <option value="3">Not Required</option>
                            </select>
                        </div>
                    </div>                   

                    <div class="review-field">
                        <div class="multiple-selection-dropdown">
                            <select class="form-control" name="project_id[]" id="project_id" multiple>
                                <option value="">--Select <?= $this->lang->line('project') ?>--</option>
                                <?php
                                if (!empty($project_list)) {
                                    foreach ($project_list as $proVal) {
                                        if ($proVal->project_status != 1) {
                                            continue;
                                        } ?>
                                        <option value="<?= $proVal->project_id; ?>" data-id="<?= encrypt($proVal->project_id) ?>"><?= $proVal->project_title; ?></option>
                                <?php }
                                } ?>
                            </select>
                        </div>
                    </div>

                    
                    <div class="review-field">
                        <!-- <label for="sfc_efc_psc_type">SFC/EFC/PSC Type</label> -->
                        <select name="sfc_efc_psc_type" id="sfc_efc_psc_type" class="form-control lastUpdatedFilters">
                            <option value="">--<?= $this->lang->line('sfc_efc_psc_type') ?>--</option>
                            <option value="SFC">SFC</option>
                            <option value="PSC">PSC</option>
                            <option value="EFC">EFC</option>>
                        </select>
                    </div>
                    <div class="review-field">
                        <!-- <label for="sfc_efc_psc_approvals">SFC/EFC/PSC Status</label> -->
                        <select name="sfc_efc_psc_approvals" id="sfc_efc_psc_approvals" class="form-control lastUpdatedFilters">
                            <option value="">--<?= $this->lang->line('sfc_efc_psc_approvals') ?> --</option>
                            <option value="1">Completed</option>
                            <option value="2">Pending</option>
                            <option value="3">Not Required</option>
                        </select>
                    </div>

                    <div class="review-field">
                       <select name="is_critical_project" id="is_critical_project" class="form-control">
                            <option value="">--<?= $this->lang->line('critical_project') ?>--</option>
                            <option value="1"><?= $this->lang->line('yes') ?></option>
                            <option value="0"><?= $this->lang->line('no') ?></option>
                          </select> 
                    </div>


                    <!-- ./field -->
                    <div class="review-field btn-toolbar">
                        <button type="button" id="btnSearch" class="btn btn-primary">Search</button>
                        <button type="button" id="btnReset" class="btn btn-secondary">Reset</button>
                    </div>
                </div>
                <a href="javascript:void(0);" class="close__btn" title="Close" id="closeFilter"><i class="fa fa-times"></i></a>
            </div>

            <!-- Legend card sec -->
            <div class="container-fluid">
                <div id="projectStatusAccordion" class="accordian-project-review mt-2">
                    <div class="card mb-3">
                        <div class="card-header p-2" id="headingLegend">
                            <h6 class="mb-0">
                                <a href="javascript:void(0);"
                                    id="resetFilters"
                                    data-toggle="collapse"
                                    data-target="#collapseLegend"
                                    aria-expanded="true"
                                    aria-controls="collapseLegend"
                                    class="accordion-toggle"
                                    style="font-weight:bold; text-decoration:none; display:block;">
                                    <i class="fas fa-info-circle"></i>
                                    <span class="label-accordian-heading"> Project Status (Click to Filter / Show All)</span>
                                    <!-- Toggle Icon -->
                                    <i class="fas fa-chevron-up float-right toggle-icon"></i>
                                </a>
                            </h6>
                        </div>

                        <!-- 🔹 DEFAULT OPEN -->
                        <div id="collapseLegend"
                            class="collapse show"
                            aria-labelledby="headingLegend"
                            data-parent="#projectStatusAccordion">

                            <div class="card-body p-2">
                                <div class="legend-container review-card-tab">
                                    <div class="legend-row">
                                        <div class="legend-item" data-filter="total-project">
                                            <div class="legend-label">Total Project</div>
                                            <div class="filter-count" id="cnt-total-project">0</div>
                                        </div>

                                        <div class="legend-item" data-filter="dpr">
                                            <div class="legend-label">DPR Pending</div>
                                            <div class="filter-count" id="cnt-dpr">0</div>
                                        </div>

                                        <div class="legend-item" data-filter="tender">
                                            <div class="legend-label">Tender Pending</div>
                                            <div class="filter-count" id="cnt-tender">0</div>
                                        </div>

                                        <div class="legend-item" data-filter="loi">
                                            <div class="legend-label">LOI Pending</div>
                                            <div class="filter-count" id="cnt-loi">0</div>
                                        </div>

                                        <div class="legend-item" data-filter="wo">
                                            <div class="legend-label">W.O. Pending</div>
                                            <div class="filter-count" id="cnt-wo">0</div>
                                        </div>

                                        <div class="legend-item" data-filter="plan">
                                            <div class="legend-label">Plan Not Ready</div>
                                            <div class="filter-count" id="cnt-plan">0</div>
                                        </div>

                                        <div class="legend-item" data-filter="delay-low">
                                            <div class="legend-label">Delay (&lt; 10%)</div>
                                            <div class="filter-count" id="cnt-delay-low">0</div>
                                        </div>

                                        <div class="legend-item" data-filter="delay-high">
                                            <div class="legend-label">Delay (&gt; 10%)</div>
                                            <div class="filter-count" id="cnt-delay-high">0</div>
                                        </div>

                                        <div class="legend-item" data-filter="on-track">
                                            <div class="legend-label">On-Track</div>
                                            <div class="filter-count" id="cnt-on-track">0</div>
                                        </div>

                                        <div class="legend-item" data-filter="completed-project">
                                            <div class="legend-label">Completed</div>
                                            <div class="filter-count" id="cnt-completed-project">0</div>
                                        </div>

                                        <div class="legend-item" data-filter="Beond-expected-End-Date-30-Sept-2027">
                                            <div class="legend-label">
                                                Expected End Date Beyond 30-Sept-2027
                                            </div>
                                            <div class="filter-count" id="cnt-beyond">0</div>
                                        </div>

                                        <div class="legend-item" data-filter="progress-updated-0-7">
                                            <div class="legend-label">
                                                Physical Progress Updated (Last 7 Days)
                                            </div>
                                            <div class="filter-count" id="cnt-progress-updated-0-7">0</div>
                                        </div>

                                        <div class="legend-item" data-filter="progress-not-updated-7">
                                            <div class="legend-label">
                                                Physical Progress Not Updated (Last 7 Days)
                                            </div>
                                            <div class="filter-count" id="cnt-progress-not-updated-7">0</div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div id="pageloadAjaxData"> </div>
            </div>


            <button class="chatboat-btn "
                id="reviewRemarkBtn"
                aria-controls="chatPanel"
                aria-expanded="false"
                aria-label="Open Review Remarks Panel" style="display:none;">
                <i class="fas fa-comment-dots" aria-hidden="true"></i>
                <span>Review Remarks</span>
            </button>

            <div id="chatOverlay" class="chat-overlay" role="presentation"> </div>

            <!-- Right Slide Chat Panel -->
            <div id="chatPanel" class="chat-panel" role="dialog" aria-modal="true" aria-labelledby="chatPanelTitle">

                <div class="chat-header">
                    <span id="chatPanelTitle">Review Remarks</span>
                    <button id="closeChatPanel"
                        class="close-chat-btn"
                        aria-label="Close Review Remarks Panel">
                        <i class="fas fa-times" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="chat-content" aria-live="polite">
                    <div class="widget-timeline chat-timeline-scroll custom_scrollbar" id="reviewChatDataHere">
                        <ul class="timeline" data-project_id="0">
                            <li>
                                <div class="timeline-panel-remark">
                                    <p>The project proposal was submitted for approval.</p>
                                    <div class="timeline-remark-time">
                                        <span class="date-timeline-remark"><i class="fas fa-calendar-alt remark-icon"></i> 2024-06-01 10:00 AM</span>
                                        <span class="timeline-auth-remark"><i class="fas fa-user remark-icon"></i> Natasha Sundaresan</span>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <?php
                    $add_review_remark = userPermission('add_review_remark');
                    if ($add_review_remark) { ?>
                        <div class="chat-input-bar">
                            <input type="hidden" name="review_id" id="review_id" value="0">
                            <input type="hidden" name="active_instruction_id" id="active_instruction_id" value="0">
                            <textarea id="remarkInput" name="remarkInput" class="form-control" placeholder="Write a remark..."></textarea>
                            <div class="tooltip-toolbar send-btn">
                                <button id="sendRemarkBtn" data-title="Submit Remark " class="send-btn tooltip-text">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </div>
                        </div>
                    <?php } ?>

                </div>
            </div>



    </main>

    <!--  Modal -->
    <div class="modal fade simastha-modal" id="commonModal" data-backdrop="static" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="commonModalTitle">Inspection Photos</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <div id="commonModalBody"> </div>
                </div>
            </div>
        </div>
    </div>
    <!----suchi------->
   
    <!-- Instruction Chat Modal -->
        <div class="modal fade simastha-modal" id="instructionChatModal" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
                <div class="modal-header" style="background: #1e3a8a; color: #fff; padding: 12px 18px;">
                    <h5 class="modal-title" id="instructionChatModalTitle" style="font-size: 15px; font-weight: 600; text-overflow: ellipsis; overflow: hidden; white-space: nowrap; max-width: 90%;">Instruction Discussion</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #fff; opacity: 0.8;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding: 0; background: #f8fafc; height: 75vh; display: flex; flex-direction: column;">
                    <!-- Instruction Details Banner -->
                    <div id="modalInstructionDetailBanner" style="padding: 0; background: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 12px; color: #475569;">
                        <!-- Instruction details will load here -->
                    </div>
                    
                    <!-- Chat Timeline -->
                    <div class="widget-timeline chat-timeline-scroll custom_scrollbar" id="modalInstructionChatBody" style="flex: 1; overflow-y: auto; padding: 16px;">
                        <ul class="timeline" id="modalInstructionChatTimeline" style="padding-left: 0; list-style: none;">
                            <!-- Comments timeline will load here -->
                        </ul>
                    </div>
                    
                    <!-- Chat Input -->
                    <?php if ($add_review_remark || $view_instruction != 1) { ?>
                        <!-- Selected Files Preview -->
                        <div id="modalSelectedFilesPreview" class="d-none flex-wrap gap-2 px-3 py-2 border-top bg-light" style="max-height: 80px; overflow-y: auto; width: 100%;"></div>
                        
                        <input type="file" id="modalDiscussionFiles" name="discussion_files[]" multiple class="d-none">

                        <div class="chat-input-bar modal-chat-input-bar" id="modalChatInputBar" style="padding: 12px 16px; background: #fff; border-top: 1px solid #e2e8f0; display: flex; gap: 10px; align-items: center; position: relative !important; z-index: 10;">
                            <input type="hidden" id="modal_active_instruction_id" value="0">
                            <input type="hidden" id="modal_edit_comment_id" value="0">
                            <textarea id="modalRemarkInput" class="form-control" placeholder="Write a comment..." style="resize: none; height: 42px; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 13px;"></textarea>
                            
                            <button class="btn btn-light" id="attachBtn" type="button" style="border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border: 1px solid #cbd5e1; padding: 0;">
                                <i class="fas fa-paperclip" style="font-size: 14px; color: #64748b;"></i>
                            </button>
                            
                            <button id="modalSendRemarkBtn" class="btn btn-primary" style="border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; background: #1e3a8a; border: none; padding: 0;">
                                <i class="fas fa-paper-plane" style="font-size: 14px; color: #fff;"></i>
                            </button>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <?php $this->load->view('common/dashfooter'); ?>

    <?php $this->load->view('common/dashfoot'); ?>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/highcharts.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/highcharts-3d.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/gantt.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/data.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/heatmap.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/drilldown.js">
    </script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/exporting.js">
    </script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/export-data.js">
    </script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/accessibility.js">
    </script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/bullet.js"></script>


    <script src="<?= base_url('assets/public/highcharts/core'); ?>/highcharts-more.js"></script>
    <script src="<?= base_url('assets/public/highcharts/core'); ?>/modules/solid-gauge.js"></script>
    <script src="<?= base_url('assets/public/highcharts/core'); ?>/modules/heatmap.js"></script>
    <script src="<?= base_url('assets/public/highcharts/core'); ?>/modules/treemap.js"></script>
    <script src="<?= base_url('assets/public/highcharts/core'); ?>/modules/xrange.js"></script>
    <script src="<?= base_url('assets/public/highcharts/core'); ?>/modules/pattern-fill.js"></script>
    <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/glightbox.min.js'); ?>"></script>

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet-plugins/3.0.0/layer/vector/KML.js"></script>
    <script>
        function initSidebarToggle(toggleBtn, sidebar) {

            $(document).on('click', toggleBtn, function() {

                $(sidebar).toggleClass('collapsed');

                const icon = $(this).find('i');

                icon.toggleClass('fa-bars');
                icon.toggleClass('fa-arrow-right');

            });

        } 
        $(document).ready(function() {

            initSidebarToggle(
                '#sidebar-toggle-btn',
                '#reviewSideBar'
            );

        });
    </script>
    <script>
        $(document).on('click', '.fullscreen-btn', function() {
            var $btn = $(this);
            var targetSelector = $btn.data('fullscreen-target');
            var target = document.querySelector(targetSelector);

            if (!target) return;

            if (!document.fullscreenElement) {
                target.requestFullscreen().then(function() {
                    $(target).addClass('is-fullscreen'); // 👉 add class on enter

                    $btn.find('i')
                        .removeClass('fa-expand-arrows-alt')
                        .addClass('fa-compress-arrows-alt');

                    $btn.find('.btn-text').text('Exit Full Screen');
                });
            } else {
                document.exitFullscreen();
            }
        });

        $(document).on('fullscreenchange', function() {
            // When exiting fullscreen (button or ESC)
            if (!document.fullscreenElement) {

                // Reset all fullscreen targets
                $('.fullscreen-btn').each(function() {
                    var selector = $(this).data('fullscreen-target');
                    var el = document.querySelector(selector);

                    if (el) {
                        $(el).removeClass('is-fullscreen'); // 👉 remove class on exit
                    }

                    $(this).find('i')
                        .removeClass('fa-compress-arrows-alt')
                        .addClass('fa-expand-arrows-alt');

                    $(this).find('.btn-text').text('Full Screen');
                });

                $(window).trigger('resize');
            }
        });
    </script>
    <script>
        const viewInstructionOnly = <?= ($view_instruction == 1) ? 'true' : 'false'; ?>;
        // OPEN PANEL
        $(document).on('click', '#reviewRemarkBtn', function() {
            $('#chatPanel').addClass('active');
            $('#chatOverlay').addClass('active');
        });

        // CLOSE PANEL
        $(document).on('click', '#closeChatPanel', function() {
            $('#chatPanel').removeClass('active');
            $('#chatOverlay').removeClass('active');
        });

        // CLICK OUTSIDE TO CLOSE (optional)
        $(document).on('click', '#chatOverlay', function() {
            $('#chatPanel').removeClass('active');
            $('#chatOverlay').removeClass('active');
        });


        $(document).on('click', '#mobileInActiveClass, #close-panel-btn', function() {
            $('#reviewSideBar').toggleClass('active');
        });




        var lightbox = GLightbox({
            selector: '.glightbox'
        });

        $(document).ready(function() {


            // Show the search filter section
            $('#searchFilterBtn').click(function() {
                $('#searchFieldArea').slideDown(300);
                $(this).prop('disabled', true); // disable button while open (optional)
            });

            // Close the search filter section
            $('#searchFieldArea').on('click', '#closeFilter', function() {
                $('#searchFieldArea').slideUp(300);
                $('#searchFilterBtn').prop('disabled', false);
            });
            //  Project Monitoring List
            $('#projectMonitoringListZoomBtn').on('click', function() {
                $('#projectMonitoringListZoomSection').toggleClass('fullscreen');
                $('#projectMonitoringListZoomIcon').toggleClass('fa-expand fa-compress');
            });


            // $(document).on('change', '#department_id, #project_districts_id', function() {
            //     pageloadAjaxData();
            // });

            $(document).on('click', '#btnSearch', function() {
                pageloadAjaxData();
            });

            $(document).on('click', '#btnReset', function() {
                // Reset Department (single select)
                $('#department_id').val('0');
                $('#department_id').multiselect('refresh'); // refresh UI

                // Reset District (multi select)
                $('#project_districts_id').val('0');
                $('#project_districts_id').multiselect('refresh');

                pageloadAjaxData();
            });

            $("#btnReset").click(function() {
                location.reload();
            });

            pageloadAjaxData(); // reload default data

            // Normal dropdowns
            $('#project_districts_id, #department_id, #mantri_approval, #committee_approval, #divisional_approval, #sfc_efc_psc_type, #sfc_efc_psc_approvals,#is_critical_project').multiselect({
                includeSelectAllOption: true,
                enableFiltering: true,
                buttonWidth: "100%",
            });

            // Project dropdown (custom buttonText)
            $('#project_id').multiselect({
                includeSelectAllOption: true,
                enableFiltering: true,
                buttonWidth: "100%",
                nonSelectedText: 'Select Project',
                numberDisplayed: 0,

                buttonText: function(options, select) {
                    if (options.length === 0) {
                        return 'Select Project';
                    }
                    if (options.length === 1) {
                        return '1 Project Selected';
                    }
                    return options.length + ' Projects Selected';
                },

                buttonTitle: function(options, select) {
                    var labels = [];
                    options.each(function() {
                        labels.push($(this).text());
                    });
                    return labels.join(', ');
                }
            });

            $("#menuToggleBar").click(function() {
                // Toggle sidebar visibility
                $("#reviewSideBar").toggleClass("active");

                // Get references to icon and text
                var icon = $(this).find("i");
                var text = $(this).find(".btn-text");

                // Toggle icon and text
                if ($("#reviewSideBar").hasClass("active")) {
                    icon.removeClass("fa-bars").addClass("fa-times");
                    text.text("Close Sidebar");
                } else {
                    icon.removeClass("fa-times").addClass("fa-bars");
                    text.text("Open Sidebar");
                }
            });
        });

        function pageloadAjaxData() {
            var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
            loader(1);
            $.ajax({
                url: '<?= base_url("ProjectReview/indexListLoadAjax") ?>',
                type: 'POST',
                data: {
                    mantri_approval: $('#mantri_approval').val(),
                    committee_approval: $('#committee_approval').val(),
                    divisional_approval: $('#divisional_approval').val(),
                    project_id: $('#project_id').val(),
                    department_id: $('#department_id').val(),
                    project_districts_id: $('#project_districts_id').val(),
                    sfc_efc_psc_type: $('#sfc_efc_psc_type').val(),
                    sfc_efc_psc_approvals: $('#sfc_efc_psc_approvals').val(),
                    is_critical_project: $('#is_critical_project').val(),
                    switchValue: switchValue
                },
                success: function(response) {
                    // Replace the HTML content
                    $('#pageloadAjaxData').html(response);
                    setTimeout(function() {
                        calculateLegendCounts();
                    }, 500);

                    loader(0);
                },
            });
        }



        $(document).on('keyup', '#projectSearch', function() {
            var value = $(this).val().toLowerCase().trim();
            // Loop through all li elements and match text
            $('.list-of-projects li').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });

        $(document).on('click', '.getProjectDetails', function() {
            var project_id = $(this).attr('id'); //  get the project ID
            console.log("Project ID: ", project_id);
            $('li').removeClass('active-card');
            $(this).closest('li').addClass('active-card');
            $.ajax({
                url: '<?= base_url("ProjectReview/ProjectDetailsAjax"); ?>', //  controller function
                type: 'POST',
                data: {
                    project_id: project_id
                },
                beforeSend: function() {
                    loader(1);
                    // $('#projectDetailsContainer').html('<p>Loading details...</p>');
                },
                success: function(response) {
                    loader(0);
                    // If you are returning HTML view
                    $('#projectDetailsContainer').html(response);
                    getProjectWiseRemarksList(project_id);
                    loadProjectInstructionsScroll(project_id);//suchi
                    $('#reviewRemarkBtn').show();
                    $("#remarkInput").val("");
                    $("#review_id").val('0');
                    lastchatscroll();
                    $('#projectDetailsContainer').find("script").each(function() {
                        eval($(this).text());
                    });

                    if (typeof GLightbox !== 'undefined') {
                        GLightbox({
                            selector: '.glightbox'
                        });
                    }

                },
                error: function(xhr, status, error) {
                    loader(0);
                    console.error(error);
                    $('#projectDetailsContainer').html('<p>Error loading project details.</p>');
                }
            });
        });

        




        $(document).on('click', '#TaskActivityUnitTarget', function() {
            var project_id = $(this).data('projectid'); //  get the project ID
            const modalTitle = $(this).data('title_label');
            $('#dynamicModalLabel').text(modalTitle);
            $('#dynamicModalContent').html('Loading data...');

            $.ajax({
                url: '<?= base_url("ProjectReview/TaskActivityUnitTarget"); ?>', //  controller function
                type: 'POST',
                data: {
                    project_id: project_id
                },
                beforeSend: function() {
                    $('#page-loader').fadeIn('slow');
                    // $('#projectDetailsContainer').html('<p>Loading details...</p>');
                },
                success: function(response) {
                    $('#page-loader').fadeOut('slow');
                    // If you are returning HTML view
                    $('#dynamicModalContent').html(response);
                    $('#dynamicModal').modal('show');

                }
            });
        });

        function getProjectWiseRemarksList(project_id) {

            $.ajax({
                url: '<?= base_url("ProjectReview/getProjectWiseRemarksList"); ?>',
                type: 'POST',
                data: {
                    project_id: project_id
                },
                success: function(response) {
                    console.log(response);
                    var res = JSON.parse(response);
                    loader(0);
                    $('#reviewChatDataHere').html(res.review_html);
                    $('#reviewChatDataHere').find('ul').attr('data-project_id', project_id);
                    lastchatscroll();

                },
            });

        }
    </script>

    <script>
        $(document).on('click', '#remarksZoomBtn', function() {
            $('#remarksZoomSection').toggleClass('fullscreen');
            $('#remarksZoomIcon').toggleClass('fa-expand fa-compress');
        });


        $(document).on('click', '#zoomBtn', function() {
            $('#zoomSection').toggleClass('fullscreen');
            $('#zoomIcon').toggleClass('fa-expand fa-compress');
        });

        $(document).on('click', '#nocZoomBtn', function() {
            $('#nocZoomSection').toggleClass('fullscreen');
            $('#nocZoomIcon').toggleClass('fa-expand fa-compress');
        });

        $(document).on('click', '#projectListZoomBtn', function() {
            $('#projectListZoomSection').toggleClass('fullscreen');
            $('#projectListZoomIcon').toggleClass('fa-expand fa-compress');
        });

        $(document).on('click', '#kpiZoomBtn', function() {
            $('#kpiZoomSection').toggleClass('fullscreen');
            $('#kpiZoomIcon').toggleClass('fa-expand fa-compress');
        });

        $(document).on('click', '#projectManpowerMachineryZoomBtn', function() {
            $('#projectManpowerMachineryZoomSection').toggleClass('fullscreen');
            $('#projectManpowerMachineryZoomIcon').toggleClass('fa-expand fa-compress');
        });
        $(document).on('click', '#photosZoomBtn', function() {
            $('#photosZoomSection').toggleClass('fullscreen');
            $('#photosZoomIcon').toggleClass('fa-expand fa-compress');
        });

        $(document).on('click', '#showCauseNoticeZoomBtn', function() {
            $('#showCauseNoticeZoomSection').toggleClass('fullscreen');
            $('#showCauseNoticeZoomIcon').toggleClass('fa-expand fa-compress');
        });


        $(document).on('click', '#InspectionAllotmentAtrZoomBtn', function() {
            $('#InspectionAllotmentAtrZoomSection').toggleClass('fullscreen');
            $('#InspectionAllotmentAtrZoomIcon').toggleClass('fa-expand fa-compress');
        });


        $(document).on('click', '#demandAndProcessZoomBtn', function() {
            $('#demandAndProcessZoomSection').toggleClass('fullscreen');
            $('#demandAndProcessZoomIcon').toggleClass('fa-expand fa-compress');
        });

        $(document).on('click', '#PMUOfficersInspectionZoomBtn', function() {
            $('#PMUOfficersInspectionZoomSection').toggleClass('fullscreen');
            $('#PMUOfficersInspectionZoomIcon').toggleClass('fa-expand fa-compress');
        });

        $(document).on('click', '.landInfoModal', function() {
            $('#page-loader').fadeIn();
            const projectId = $(this).data('projectid');
            const modalTitle = $(this).data('title_label');
            $('#dynamicModalLabel').text(modalTitle);
            $('#dynamicModalContent').html('Loading data...');
            $.ajax({
                url: '<?= base_url("ProjectListingAjax/ajaxGetLaDetails") ?>',
                type: 'POST',
                data: {
                    project_id: projectId,
                    status: status
                },
                success: function(response) {
                    $('#dynamicModalContent').html(response);
                    $('#dynamicModal').modal('show');
                    $('#page-loader').fadeOut('slow');
                },
                error: function() {
                    $('#dynamicModalContent').html('<p class="text-danger">Error loading data.</p>');
                    $('#page-loader').fadeOut('slow');
                }
            });

        })

        $(document).on('click', '.viewInspectionDetail', function() {
            $('#page-loader').fadeIn();
            const projectId = $(this).data('projectid');
            const status = $(this).data('status'); // 'all', 0, or 1
            const modalTitle = $(this).data('title_label');

            $('#dynamicModalLabel').text(modalTitle);
            $('#dynamicModalContent').html('Loading data...');

            $.ajax({
                url: '<?= base_url("ProjectListingAjax/ajaxGetInspectionDetails") ?>',
                type: 'POST',
                data: {
                    project_id: projectId,
                    status: status
                },
                success: function(response) {
                    $('#dynamicModalContent').html(response);
                    $('#dynamicModal').modal('show');
                    $('#page-loader').fadeOut('slow');
                },
                error: function() {
                    $('#dynamicModalContent').html('<p class="text-danger">Error loading data.</p>');
                    $('#page-loader').fadeOut('slow');
                }
            });
        });

        $(document).on('click', '.viewNocDetail', function() {
            $('#page-loader').fadeIn();
            const projectId = $(this).data('projectid');
            const status = $(this).data('status'); // 'all', 0, or 1
            const modalTitle = $(this).data('title_label');

            $('#dynamicModalLabel').text(modalTitle);
            $('#dynamicModalContent').html('Loading data...');

            $.ajax({
                url: '<?= base_url("ProjectListingAjax/ajaxGetNocDetails") ?>',
                type: 'POST',
                data: {
                    project_id: projectId,
                    status: status
                },
                success: function(response) {
                    $('#dynamicModalContent').html(response);
                    $('#dynamicModal').modal('show');
                    $('#page-loader').fadeOut('slow');
                },
                error: function() {
                    $('#dynamicModalContent').html('<p class="text-danger">Error loading data.</p>');
                    $('#page-loader').fadeOut('slow');
                }
            });
        });

        $(document).on('click', '.dynamicModalClose', function() {
            $('#dynamicModal').modal('hide');
        });

        $(document).on("click", ".delays-photo-list .status-item", function() {
            $("#photosZoomBtn").trigger("click");
        });

        $(document).on("click", ".open-noc-table", function() {
            $("#nocZoomBtn").trigger("click");
        });


        $(document).on("click", ".showCauseNoticeFullScreen", function() {
            $("#showCauseNoticeZoomBtn").trigger("click");
        });

        $(document).on("click", ".projectKpiFullScreen", function() {
            $("#kpiZoomBtn").trigger("click");
        });

        $(document).on("click", ".InspectionAllotmentAtrFullScreen", function() {
            $("#InspectionAllotmentAtrZoomBtn").trigger("click");
        });



        $(document).on('click', '#sendRemarkBtn', function() {
            let remark = $("#remarkInput").val().trim();
            var review_id = $('#review_id').val();
            var project_id = $('#reviewChatDataHere').find('ul').attr('data-project_id');
            if (remark === "") {
                $("#remarkInput").addClass("remark-error");
                Swal.fire({
                    title: "<span style='color:#d9534f;'>Empty Remark!</span>",
                    html: "<span style='color:#555;'>Please enter a remark before submitting.</span>",
                    icon: "warning",
                    confirmButtonText: "OK",
                    confirmButtonColor: "#d9534f",
                });
                return;
            } else {
                $("#remarkInput").removeClass("remark-error");
            }
            // Swal.fire({
            //     title: "<span style='color:#0066cc;'>Submit Remark?</span>",
            //     html: "<span style='color:#333;'>Are you sure you want to submit this remark?</span>",
            //     icon: "question",
            //     showCancelButton: true,
            //     confirmButtonText: "<span style='color:#fff; font-weight:600;'>Yes, Submit</span>",
            //     cancelButtonText: "<span style='color:#fff;'>Cancel</span>",
            //     confirmButtonColor: "#28a745", // Green
            //     cancelButtonColor: "#dc3545", // Red
            //     didOpen: () => {
            //         const icon = Swal.getIcon();
            //         if (icon) icon.style.color = "#0066cc"; // Blue icon
            //     },
            //     reverseButtons: true
            // }).then((result) => {
            //     if (result.isConfirmed) {
            $.ajax({
                url: '<?= base_url("ProjectReview/submitReviewRemark"); ?>',
                type: 'POST',
                data: {
                    project_id: project_id,
                    review_id: review_id,
                    remark: remark
                },
                success: function(response) {
                    console.log(response);
                    var res = JSON.parse(response);
                    if (res.status == 1) {
                        $("#remarkInput").val("");
                        $("#review_id").val('0');
                        getProjectWiseRemarksList(project_id);
                        lastchatscroll();

                    } else {
                        Swal.fire({
                            title: "<span style='color:#28a745;'>Submitted!</span>",
                            html: "<span style='color:#333;'>Your remark has been saved.</span>",
                            icon: "success",
                            confirmButtonColor: "#28a745"
                        });
                    }

                },
            });

        });

        $(document).on('click', '#editReviewRemark', function() {
            let review_id = $(this).attr("data-review_id");
            $.ajax({
                url: '<?= base_url("ProjectReview/getReviewDetailsById"); ?>',
                type: 'POST',
                data: {
                    review_id: review_id
                },
                success: function(response) {
                    console.log(response);
                    var res = JSON.parse(response);
                    console.log(res, ' this is the data');
                    if (res.status == 1) {
                        $('#remarkInput').val(res.reviewDetails.remark);
                        $('#review_id').val(res.reviewDetails.review_id);

                    }
                }
            });
        });

        $(document).on('click', '#deleteReviewRemark', function() {
            let review_id = $(this).attr("data-review_id");
            var project_id = $('#reviewChatDataHere').find('ul').attr('data-project_id');
            Swal.fire({
                title: "<span style='color:#0066cc;'>Are you sure?</span>",
                html: "<span style='color:#333;'>you want to delete this review remark?</span>",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "<span style='color:#fff; font-weight:600;'>Yes, delete it.</span>",
                cancelButtonText: "<span style='color:#fff;'>Cancel</span>",
                confirmButtonColor: "#28a745", // Green
                cancelButtonColor: "#dc3545", // Red
                didOpen: () => {
                    const icon = Swal.getIcon();
                    if (icon) icon.style.color = "#0066cc"; // Blue icon
                },
                reverseButtons: true
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        url: '<?= base_url("ProjectReview/deleteReviewById"); ?>',
                        type: 'POST',
                        data: {
                            review_id: review_id
                        },
                        success: function(response) {
                            console.log(response);
                            var res = JSON.parse(response);
                            console.log(res, ' this is the data');
                            if (res.status == 1) {
                                $("#remarkInput").val("");
                                $("#review_id").val('0');
                                getProjectWiseRemarksList(project_id);
                                lastchatscroll();
                            }
                        }
                    });
                }
            });
        });

        function lastchatscroll() {
            var chatWrapper = $('#reviewChatDataHere');
            chatWrapper.scrollTop(chatWrapper[0].scrollHeight);
        }


        $(document).on("click", ".openInspectionModalPopup", function() {

            let inspectionSummaryId = $(this).data("inspectionsummaryid");
            // Show modal
            $("#InspectionReportDetailsModal").modal('show');

            // Optional: AJAX Call if needed based on showType

            $.ajax({
                url: "<?= base_url('ATRDashboard/InspectionReportDetailsBySummaryId') ?>",
                type: "POST",
                data: {
                    inspectionSummaryId: inspectionSummaryId
                },
                success: function(response) {
                    $("#InspectionReportDetailsDiv").html(response);
                }
            });

        });

        $(document).on("click", ".legend-item", function() {
            var category = $(this).data('filter');
            // $(this).addClass('activethisCard').siblings().removeClass('activethisCard')
            // Agar pehle se wahi active hai toh reset kar do
            if ($(this).hasClass('active-filter')) {
                $('.project-item').show();
                $('.legend-item').removeClass('active-filter');
                // $('.project-review-card .project-name-text').css('color', '');
            } else {
                // UI Update
                $('.legend-item').removeClass('active-filter');
                $(this).addClass('active-filter');

                $('.project-item').hide();

                // Hum check karenge ki kya data-category mein filter wala word maujood hai
                $('.project-item').filter(function() {
                    var itemCategories = $(this).data('category').split(' ');
                    return itemCategories.includes(category);
                }).show();

                // --- Naya Logic Yahan Hai ---
                if (category === 'plan' || category === 'on-track' || category === 'delay-high' || category === 'delay-low') {
                    // $('.project-review-card .project-name-text').css('color', 'white');
                } else {
                    //$('.project-review-card .project-name-text').css('color', ''); // Reset to default
                }
            }
        });


        $(document).on('click', '.view-photos', function() {
            let inspectionId = $(this).data('id');
            let title = $(this).data('title') || 'Inspection Photos';

            // Reset old content (important for reuse)
            $("#commonModalBody").html('<li>Loading...</li>');
            $("#commonModalTitle").text(title);
            $("#commonModal").modal('show');

            $.ajax({
                url: "<?= base_url('AgencyOfficersInspection/getAgencyOfficerInspectionPhotos') ?>",
                type: "POST",
                data: {
                    id: inspectionId,
                    <?= $this->security->get_csrf_token_name() ?>: "<?= $this->security->get_csrf_hash() ?>"
                },
                success: function(html) {
                    $("#commonModalBody").html(html);

                    // Re-bind GLightbox after AJAX content is injected
                    if (lightbox) {
                        lightbox.reload();
                    } else {
                        lightbox = GLightbox({
                            selector: '#commonModal .glightbox'
                        });
                    }
                }
            });
        });


        $(document).on('click', '.view-observation', function() {
            let inspectionId = $(this).data('id');
            let title = $(this).data('title') || 'Inspection Observation';

            $('#commonModalTitle').text(title);
            $('#commonModalBody').html('Loading...');
            $('#commonModal').modal('show');

            $.ajax({
                url: "<?= base_url('AgencyOfficersInspection/getInspectionObservation') ?>",
                type: "POST",
                data: {
                    inspection_id: inspectionId,
                    <?= $this->security->get_csrf_token_name() ?>: "<?= $this->security->get_csrf_hash() ?>"
                },
                success: function(html) {
                    $('#commonModalBody').html(html);
                },
                error: function() {
                    $('#commonModalBody').html('<p class="text-danger">Unable to load observation.</p>');
                }
            });
        });




        function calculateLegendCounts() {

            var filters = [
                'total-project',
                'dpr', 'tender', 'loi', 'wo', 'plan',
                'delay-low', 'delay-high', 'on-track',
                'Beond-expected-End-Date-30-Sept-2027',
                'progress-updated-0-7',
                'progress-not-updated-7', 'completed-project'
            ];

            filters.forEach(function(val) {

                var count = $('.project-item').filter(function() {
                    var itemCat = $(this).attr('data-category') || "";
                    return itemCat.split(' ').includes(val);
                }).length;
                var targetId;
                if (val === 'Beond-expected-End-Date-30-Sept-2027') {
                    targetId = '#cnt-beyond';
                } else {
                    targetId = '#cnt-' + val;
                }

                $(targetId).text(count);
            });
        }

        calculateLegendCounts();
    </script>
    <script>
        function toggleTask(id) {
            let content = $("#task-" + id);
            if (content.is(":visible")) {
                content.slideUp(200);
            } else {
                // $(".accordion-content").slideUp(200);
                content.slideDown(200);
            }

        }


        function toggleTaskActivity(id) {
            let content = $("#task-activity-" + id);
            if (content.is(":visible")) {
                content.slideUp(200);
            } else {
                // $(".accordion-content").slideUp(200);
                content.slideDown(200);
            }
        }

        $(document).on('click', '.viewPhotosBtn', function() {
            var id = $(this).data('projectid');
            var title_label = $(this).data('title_label');
            loadPhotosAjax(id, title_label);
        });

        function loadPhotosAjax(projectId, title_label) {
            $('#dynamicModal .modal-body').html('Loading...');
            $('#dynamicModal').modal('show');
            const modalContentLabel = title_label;
            $('#dynamicModalLabel').html(modalContentLabel);

            $.post('<?= base_url("ProjectListingAjax/ajaxGetProjectPhotos") ?>', {
                project_id: projectId
            }, function(response) {
                $('#dynamicModal .modal-body').html(response);

                // IMPORTANT: re-init GLightbox after injecting HTML
                initProjectLightbox();
            }, 'html').fail(function() {
                $('#dynamicModal .modal-body').html('<p class="text-danger">Error loading photos</p>');
            });
        }
        $(function() {
            initProjectLightbox();
        });

        function initProjectLightbox() {
            try {
                if (window.projectPhotosLightbox && typeof window.projectPhotosLightbox.destroy === 'function') {
                    window.projectPhotosLightbox.destroy();
                }
            } catch (e) {
                console.warn(e);
            }
            // create new instance that will pick newly added anchors
            window.projectPhotosLightbox = GLightbox({
                selector: '.glightbox'
            });
        }
    </script>

     <script>
        ///suchi
        let modalSelectedFilesList = [];

        $(document).on('click', '#attachBtn', function() {
            $('#modalDiscussionFiles').click();
        });

        $(document).on('change', '#modalDiscussionFiles', function() {
            let files = this.files;
            for (let i = 0; i < files.length; i++) {
                modalSelectedFilesList.push(files[i]);
            }
            renderModalSelectedFilesPreview();
        });

        function renderModalSelectedFilesPreview() {
            let container = $('#modalSelectedFilesPreview');
            container.empty();

            if (modalSelectedFilesList.length > 0) {
                container.removeClass('d-none').addClass('d-flex');

                $.each(modalSelectedFilesList, function(index, file) {
                    let fileIcon = 'fa-file';
                    let ext = file.name.split('.').pop().toLowerCase();
                    if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) {
                        fileIcon = 'fa-file-image';
                    } else if (ext === 'pdf') {
                        fileIcon = 'fa-file-pdf';
                    } else if (['xls', 'xlsx'].includes(ext)) {
                        fileIcon = 'fa-file-excel';
                    } else if (['doc', 'docx'].includes(ext)) {
                        fileIcon = 'fa-file-word';
                    }

                    container.append(`
                       <div class="selected-file-badge d-flex align-items-center bg-white border rounded px-2 py-1 mr-2 mb-1" style="font-size: 11px; max-width: 200px; gap: 6px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); float: left;">
                         <i class="fas ${fileIcon} text-primary" style="font-size: 14px; margin-right: 4px;"></i>
                         <span class="text-truncate" style="max-width: 120px;" title="${file.name}">${file.name}</span>
                         <span class="remove-modal-selected-file text-danger font-weight-bold ml-1" data-index="${index}" style="cursor: pointer; font-size: 14px; margin-left: 6px;">&times;</span>
                       </div>
                    `);
                });
            } else {
                container.addClass('d-none').removeClass('d-flex');
            }

            syncModalFileInput();
        }

        $(document).on('click', '.remove-modal-selected-file', function() {
            let index = $(this).data('index');
            modalSelectedFilesList.splice(index, 1);
            renderModalSelectedFilesPreview();
        });

        function syncModalFileInput() {
            let input = $('#modalDiscussionFiles')[0];
            if (!input) return;

            let dt = new DataTransfer();
            for (let i = 0; i < modalSelectedFilesList.length; i++) {
                dt.items.add(modalSelectedFilesList[i]);
            }
            input.files = dt.files;
        }

         function loadProjectInstructionsScroll(project_id) {
            $.ajax({
                url: '<?= base_url("ProjectReview/getProjectInstructionsScrollList"); ?>',
                type: 'POST',
                data: { project_id: project_id },
                dataType: 'json',
                success: function(res) {
                    if (res.status == 1) {
                        $('#review-instructions-count').text(res.count);
                        $('#review-instructions-container').html(res.html);
                    }
                }
            });
        }
        function escapeHtml(text) {
            return text
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        function formatDate(dateStr, includeTime = true) {
            if (!dateStr || dateStr.startsWith('0000-00-00') || dateStr === 'N/A') return 'N/A';
            let date = new Date(dateStr);
            if (isNaN(date.getTime())) return dateStr;
            let day = String(date.getDate()).padStart(2, '0');
            let month = String(date.getMonth() + 1).padStart(2, '0');
            let year = date.getFullYear();
            
            let dateOnly = day + '-' + month + '-' + year;
            if (!includeTime) {
                return dateOnly;
            }
            
            let hours = date.getHours();
            let minutes = String(date.getMinutes()).padStart(2, '0');
            let ampm = hours >= 12 ? 'PM' : 'AM';
            hours = hours % 12;
            hours = hours ? hours : 12;
            let strTime = hours + ':' + minutes + ' ' + ampm;
            return dateOnly + ' ' + strTime;
        }

        $(document).on('click', '.instruction-card-item', function() {
            let instruction_id = $(this).data('id');
            let instruction_text = $(this).data('text');
            
            loadInstructionModalChat(instruction_id, instruction_text);
        });

         $(document).on('click', '#backToInstListBtn', function(e) {
            e.preventDefault();
            //let project_id = $('#reviewChatDataHere').find('[data-project_id]').data('project_id');
            //getProjectWiseRemarksList(project_id);
        });
        
          function loadInstructionModalChat(instructionId, instructionText) {
            let activeProjectLi = $('.list-of-projects li.active-card .getProjectDetails');
            let active_project_id = activeProjectLi.length > 0 ? activeProjectLi.attr('id') : '0';

            $.ajax({
                url: "<?= base_url('ProjectInstruction/getInstructionDiscussion') ?>",
                type: "POST",
                dataType: "json",
                data: { instruction_id: instructionId },
                beforeSend: function() {
                    loader(1);
                },
                success: function(res) {
                    loader(0);
                    
                    // Show modal
                    $('#modal_active_instruction_id').val(instructionId);
                    $('#modal_edit_comment_id').val('0');
                    $('#modalRemarkInput').val('');
                    $('#modalSendRemarkBtn').html('<i class="fas fa-paper-plane" style="font-size: 14px; color: #fff;"></i>');
                    $('#modalDiscussionFiles').val('');
                    modalSelectedFilesList = [];
                    renderModalSelectedFilesPreview();
                    $('#instructionChatModal').modal('show');
                    
                    // Banner Details
                    let status = res.instruction.instruction_status;
                    let statusClass = 'badge-warning text-white';
                    let statusText = 'Pending';
                    if (status == 1) {
                        statusClass = 'badge-danger';
                        statusText = 'Delayed';
                    } else if (status == 2) {
                        statusClass = 'badge-success';
                        statusText = 'Completed';
                    }
                    
                    let creator = res.instruction.created_by_input ? res.instruction.created_by_input : (res.instruction.user_full_name ? res.instruction.user_full_name : 'Staff');
                    
                    let assignedHtml = '<span class="text-muted">No users assigned</span>';
                    if (res.assignedUsers && res.assignedUsers.length > 0) {
                        assignedHtml = '';
                        $.each(res.assignedUsers, function(i, user) {
                            assignedHtml += `<span class="badge badge-info mr-1 mb-1" style="font-size: 9px; padding: 2px 5px; font-weight: normal; background-color: #0ea5e9; color: #fff; border-radius: 3px;">${user.user_full_name} (${user.user_designation})</span>`;
                        });
                    }

                    let filesHtml = '<span class="text-muted">No attachments</span>';
                    if (res.files && res.files.length > 0) {
                        filesHtml = '';
                        $.each(res.files, function(i, file) {
                            filesHtml += `<a href="<?= base_url('uploads/instructions/') ?>${file.file_name}" target="_blank" class="badge badge-secondary mr-1 mb-1" style="font-size: 9px; padding: 2px 5px; text-decoration: none; background: #64748b; color: #fff; border-radius: 3px;"><i class="fa fa-paperclip"></i> ${file.file_name}</a>`;
                        });
                    }

                    let bannerHtml = `
                        <div style="background: #fff; padding: 10px 16px; border-bottom: 1px solid #e2e8f0; font-size: 12px; color: #334155; width: 100%;">
                            <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap: 10px; margin-bottom: 6px;">
                                <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                                    <span class="badge ${statusClass}" style="font-size: 9px; padding: 3px 6px; font-weight: bold; background-color: ${status == 2 ? '#28a745' : (status == 1 ? '#dc3545' : '#ffc107')}; color: #fff; border-radius: 3px;">${statusText}</span>
                                    <span style="font-size: 13px; font-weight: 600; color: #0f172a;">${res.instruction.instruction}</span>
                                </div>
                                <span style="font-weight: 600; font-size: 11px; color: #64748b;">ID: #${res.instruction.id}</span>
                            </div>
                            
                            <div class="d-flex flex-wrap align-items-center" style="gap: 15px; font-size: 11px; color: #64748b;">
                                <span><i class="fa fa-user-circle" style="color: #94a3b8; margin-right: 3px;"></i>Assign By: <strong style="color: #475569;">${creator}</strong></span>
                                <span><i class="fa fa-calendar-plus" style="color: #94a3b8; margin-right: 3px;"></i>Assign On: <strong style="color: #475569;">${res.instruction.created_on ? formatDate(res.instruction.created_on) : 'N/A'}</strong></span>
                                <span><i class="fa fa-calendar-check" style="color: #94a3b8; margin-right: 3px;"></i> Target Date: <strong style="color: #475569;">${res.instruction.instruction_date ? formatDate(res.instruction.instruction_date, false) : 'N/A'}</strong></span>
                                <span><i class="fa fa-calendar-alt" style="color: #94a3b8; margin-right: 3px;"></i> Meeting Date: <strong style="color: #475569;">${res.instruction.meeting_date ? formatDate(res.instruction.meeting_date, false) : 'N/A'}</strong></span>
                            </div>
                            
                            <div class="d-flex flex-wrap align-items-center" style="gap: 12px; font-size: 11px; color: #64748b; margin-top: 6px; padding-top: 6px; border-top: 1px dashed #f1f5f9;">
                                <div class="d-flex align-items-center flex-wrap" style="gap: 4px;">
                                    <strong>Assigned To:</strong> ${assignedHtml}
                                </div>
                                <div class="d-flex align-items-center flex-wrap" style="gap: 4px; margin-left: 10px;">
                                    <strong>Files:</strong> ${filesHtml}
                                </div>
                            </div>
                        </div>
                    `;
                    
                    $('#modalInstructionDetailBanner').html(bannerHtml);
                    
                    let timelineHtml = '';
                    if (res.discussion && res.discussion.length > 0) {
                        $.each(res.discussion, function(i, msg) {
                            if (msg.discussion_status == 1) {
                                timelineHtml += `
                                    <li class="d-flex justify-content-center my-3" style="width:100%;">
                                        <div class="p-3 text-center border border-success rounded" style="background-color: #f0fdf4; border-color: #bbf7d0; width: 100%; font-size:12px;">
                                            <strong class="text-success"><i class="fa fa-check-circle" style="font-size: 14px; margin-right: 4px;"></i> Instruction Completed</strong>
                                            <div class="mt-1 font-italic">"${msg.status_completed_remark ? msg.status_completed_remark : ''}"</div>
                                            <div class="text-muted mt-2" style="font-size:10px;">Marked by ${msg.user_full_name} (${msg.user_designation || 'Member'}) on ${formatDate(msg.created_on)}</div>
                                        </div>
                                    </li>
                                `;
                            } else {
                                let isMe = (msg.created_by == <?= (int)$this->session->userdata('cv_user_id') ?>);
                                let bubbleStyle = isMe 
                                    ? 'background-color: #eff6ff; border: 1px solid #bfdbfe; margin-left: auto; max-width: 80%;'
                                    : 'background-color: #fff; border: 1px solid #e2e8f0; max-width: 80%;';
                                
                                let filesHtml = '';
                                if (msg.files && msg.files.length > 0) {
                                    filesHtml += '<div style="font-size: 11px; margin-top: 8px; border-top: 1px solid #f1f5f9; padding-top: 4px;">';
                                    $.each(msg.files, function(fIdx, fileVal) {
                                        filesHtml += `<div class="mt-1"><a href="<?= base_url('uploads/discussion/') ?>${fileVal.file_name}" target="_blank" style="color: #043cb5; text-decoration: none;"><i class="fa fa-paperclip"></i> ${fileVal.file_name}</a></div>`;
                                    });
                                    filesHtml += '</div>';
                                }
                                
                                let actionButtons = '';
                                if (isMe && status != 2 && !viewInstructionOnly) {
                                    actionButtons = `
                                        <div class="dropdown d-inline-block float-right ml-2">
                                            <button class="btn btn-link p-0 text-muted" data-toggle="dropdown" style="font-size: 12px; border:none; background:none;"><i class="fas fa-ellipsis-v"></i></button>
                                            <div class="dropdown-menu dropdown-menu-right" style="font-size: 12px; min-width: 80px;">
                                                <a class="dropdown-item modalEditCommentBtn" href="javascript:void(0);" data-id="${msg.id}" data-text="${escapeHtml(msg.discussion_text)}"><i class="fas fa-edit text-success mr-1"></i> Edit</a>
                                                <a class="dropdown-item modalDeleteCommentBtn" href="javascript:void(0);" data-id="${msg.id}"><i class="fas fa-trash text-danger mr-1"></i> Delete</a>
                                            </div>
                                        </div>
                                    `;
                                }
                                
                                timelineHtml += `
                                    <li class="mb-3 d-flex" style="width: 100%;">
                                        <div class="p-3 rounded shadow-sm" style="${bubbleStyle}">
                                            <div style="font-size: 11px; font-weight: bold; color: #1e3a8a; margin-bottom: 4px;">
                                                ${isMe ? 'You' : msg.user_full_name} (${msg.user_designation || 'Staff'})
                                                ${actionButtons}
                                            </div>
                                            <div style="font-size: 13px; color: #334155; white-space: pre-wrap; word-break: break-word;">${msg.discussion_text}</div>
                                            ${filesHtml}
                                            <div class="text-right text-muted mt-2" style="font-size: 9px;">
                                                ${msg.updated_on && msg.updated_on !== msg.created_on ? 'Edited: ' + formatDate(msg.updated_on) : formatDate(msg.created_on)}
                                            </div>
                                        </div>
                                    </li>
                                `;
                            }
                        });
                    } else {
                        timelineHtml = '<div class="text-muted text-center py-4" id="modalNoCommentsYet">No comments yet. Start the discussion below.</div>';
                    }
                     console.log(timelineHtml);
                    $('#modalInstructionChatTimeline').html(timelineHtml);
                    
                    if (status == 2) {
                        $('#modalChatInputBar').hide();
                    } else {
                        $('#modalChatInputBar').show();
                    }
                    
                    setTimeout(function() {
                        let chatBody = $('#modalInstructionChatBody');
                        if (chatBody.length > 0 && chatBody[0].scrollHeight) {
                            chatBody.stop().animate({
                                scrollTop: chatBody[0].scrollHeight
                            }, 400);
                        }
                    }, 200);
                }
            });
        }

        $(document).on('click', '#modalSendRemarkBtn', function() {
            let remark = $("#modalRemarkInput").val().trim();
            let instruction_id = $('#modal_active_instruction_id').val();
            let edit_comment_id = $('#modal_edit_comment_id').val();
            let fileCount = modalSelectedFilesList.length;
            
            if (remark === "" && fileCount === 0) {
                $("#modalRemarkInput").addClass("remark-error");
                return;
            } else {
                $("#modalRemarkInput").removeClass("remark-error");
            }
            
            if (viewInstructionOnly) {
                Swal.fire('Error', 'You have view-only access. Chat is disabled.', 'error');
                return;
            }
            
            if (edit_comment_id && edit_comment_id > 0) {
                $.ajax({
                    url: '<?= base_url("ProjectInstruction/editDiscussionComment"); ?>',
                    type: 'POST',
                    data: {
                        comment_id: edit_comment_id,
                        discussion_text: remark
                    },
                    success: function(response) {
                        var res = JSON.parse(response);
                        if (res.status == 'success') {
                            $("#modalRemarkInput").val("");
                            $("#modal_edit_comment_id").val('0');
                            $('#modalSendRemarkBtn').html('<i class="fas fa-paper-plane" style="font-size: 14px; color: #fff;"></i>');
                            loadInstructionModalChat(instruction_id, '');
                            
                            let activeProjectLi = $('.list-of-projects li.active-card .getProjectDetails');
                            let active_project_id = activeProjectLi.length > 0 ? activeProjectLi.attr('id') : '0';
                            loadProjectInstructionsScroll(active_project_id);
                        } else {
                            Swal.fire('Error', res.message || 'Something went wrong', 'error');
                        }
                    }
                });
            } else {
                let formData = new FormData();
                formData.append('instruction_id', instruction_id);
                formData.append('discussion_text', remark);
                
                for (let i = 0; i < modalSelectedFilesList.length; i++) {
                    formData.append('discussion_files[]', modalSelectedFilesList[i]);
                }

                $.ajax({
                    url: '<?= base_url("ProjectInstruction/saveDiscussion"); ?>',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(res) {
                        if (res.status == 'success') {
                            $("#modalRemarkInput").val("");
                            $('#modalDiscussionFiles').val('');
                            modalSelectedFilesList = [];
                            renderModalSelectedFilesPreview();
                            loadInstructionModalChat(instruction_id, '');
                            
                            let activeProjectLi = $('.list-of-projects li.active-card .getProjectDetails');
                            let active_project_id = activeProjectLi.length > 0 ? activeProjectLi.attr('id') : '0';
                            loadProjectInstructionsScroll(active_project_id);
                        } else {
                            Swal.fire('Error', res.message || 'Something went wrong', 'error');
                        }
                    }
                });
            }
        });
        
        $(document).on('keypress', '#modalRemarkInput', function(e) {
            if (e.which == 13 && !e.shiftKey) {
                e.preventDefault();
                $('#modalSendRemarkBtn').click();
            }
        });

        $(document).on('click', '.modalEditCommentBtn', function() {
            let commentId = $(this).data('id');
            let commentText = $(this).data('text');
            
            $('#modal_edit_comment_id').val(commentId);
            $('#modalRemarkInput').val(commentText).focus();
            $('#modalSendRemarkBtn').html('<i class="fas fa-save" style="font-size: 14px; color: #fff;"></i>');
        });

        $(document).on('click', '.modalDeleteCommentBtn', function() {
            let commentId = $(this).data('id');
            let instruction_id = $('#modal_active_instruction_id').val();
            
            Swal.fire({
                title: 'Delete Comment?',
                text: 'This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        url: "<?= base_url('ProjectInstruction/deleteDiscussionComment') ?>",
                        type: "POST",
                        dataType: "json",
                        data: {
                            comment_id: commentId
                        },
                        success: function(res) {
                            if (res.status === 'success') {
                                Swal.fire('Deleted!', 'Your comment has been deleted.', 'success');
                                $("#modalRemarkInput").val("");
                                $("#modal_edit_comment_id").val('0');
                                $('#modalSendRemarkBtn').html('<i class="fas fa-paper-plane" style="font-size: 14px; color: #fff;"></i>');
                                loadInstructionModalChat(instruction_id, '');
                                
                                let activeProjectLi = $('.list-of-projects li.active-card .getProjectDetails');
                                let active_project_id = activeProjectLi.length > 0 ? activeProjectLi.attr('id') : '0';
                                loadProjectInstructionsScroll(active_project_id);
                            } else {
                                Swal.fire('Error', res.message || 'Something went wrong', 'error');
                            }
                        }
                    });
                }
            });
        });
        
        ///suchi(end)
    </script>
</body>

</html>

