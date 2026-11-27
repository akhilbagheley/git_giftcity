<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Project Review</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/dashhead'); ?>
    <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/glightbox.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/project-review.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/slick-theme.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/slick.css'); ?>" rel="stylesheet" />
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
    </style>
</head>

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
                    <div class="review-field">
                        <div class="multiple-selection-dropdown">
                            <select name="project_districts_id" id="project_districts_id" class="form-control project_districts_id">
                                <option value="0">Select District</option>
                                <?php
                                if (!empty($district_list)) {
                                    foreach ($district_list as $district) { ?>
                                        <option value="<?= $district->id; ?>"
                                            data-id="<?= encrypt($district->id) ?>">
                                            <?= $district->district_name; ?></option>
                                <?php }
                                } ?>

                            </select>
                        </div>
                    </div>
                    <!-- ./field -->
                    <div class="review-field">
                        <div class="multiple-selection-dropdown">
                            <?php
                            $department_id = @$this->input->get('department_id'); ?>
                            <select class="form-control department_select" id="department_id"
                                name="department_id">
                                <?php if (!empty($departentList)) { ?>
                                    <option value="0">Department/Agency</option>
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
                            <select name="mantri_approval" id="mantri_approval" class="form-control">
                                <option value="">--Select Mantri Parishad Approved--</option>
                                <option value="1">Yes</option>
                                <option value="2">Pending</option>
                                <option value="3">Not Required</option>
                            </select>
                        </div>
                    </div>

                    <div class="review-field">
                        <div class="multiple-selection-dropdown">
                            <select name="committee_approval" id="committee_approval" class="form-control">
                                <option value="">--Select CS Committee Approved--</option>
                                <option value="1">Yes</option>
                                <option value="2">Pending</option>
                                <option value="3">Not Required</option>
                            </select>
                        </div>
                    </div>

                    <div class="review-field">
                        <div class="multiple-selection-dropdown">
                            <select name="divisional_approval" id="divisional_approval" class="form-control">
                                <option value="">--Select Divisional Committee Approval--</option>
                                <option value="1">Yes</option>
                                <option value="2">Pending</option>
                                <option value="3">Not Required</option>
                            </select>
                        </div>
                    </div>

                    <div class="review-field">
                        <div class="multiple-selection-dropdown">
                            <select class="form-control" name="project_id[]" id="project_id" multiple>
                                <option value="">--Select Project--</option>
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

                    <div class="review-field cm-dashboard-layout ">
                        <div class="cm_data_filter">
                            <div class="switches-container switcher_btn_filter">
                                <input type="radio" id="switch1" value="223" name="switchGroup1" />
                                <input type="radio" id="switch2" value="" name="switchGroup1" checked />
                                <input type="radio" id="switch3" value="0" name="switchGroup1" />
                                <label for="switch1">Simhasth Fund</label>
                                <label for="switch2">All</label>
                                <label for="switch3">Other Fund</label>
                                <div class="switch-wrapper">
                                    <div class="switch">
                                        <div>Simhasth Fund</div>
                                        <div>All</div>
                                        <div>Other Fund</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="review-field">
                        <!-- <label for="sfc_efc_psc_type">SFC/EFC/PSC Type</label> -->
                        <select name="sfc_efc_psc_type" id="sfc_efc_psc_type" class="form-control lastUpdatedFilters">
                            <option value="">--SFC/EFC/PSC Type--</option>
                            <option value="SFC">SFC</option>
                            <option value="PSC">PSC</option>
                            <option value="EFC">EFC</option>>
                        </select>
                    </div>
                    <div class="review-field">
                        <!-- <label for="sfc_efc_psc_approvals">SFC/EFC/PSC Status</label> -->
                        <select name="sfc_efc_psc_approvals" id="sfc_efc_psc_approvals" class="form-control lastUpdatedFilters">
                            <option value="">--SFC/EFC/PSC Status--</option>
                            <option value="1">Completed</option>
                            <option value="2">Pending</option>
                            <option value="3">Not Required</option>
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

    <?php $this->load->view('common/dashfooter'); ?>

    <?php $this->load->view('common/dashfoot'); ?>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/highcharts.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/highcharts-3d.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/gantt.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/data.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/heatmap.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/drilldown.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/exporting.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/export-data.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/accessibility.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/bullet.js"></script>
    <script src="<?= base_url('assets/public/highcharts/core'); ?>/highcharts-more.js"></script>
    <script src="<?= base_url('assets/public/highcharts/core'); ?>/modules/solid-gauge.js"></script>
    <script src="<?= base_url('assets/public/highcharts/core'); ?>/modules/heatmap.js"></script>
    <script src="<?= base_url('assets/public/highcharts/core'); ?>/modules/treemap.js"></script>
    <script src="<?= base_url('assets/public/highcharts/core'); ?>/modules/xrange.js"></script>
    <script src="<?= base_url('assets/public/highcharts/core'); ?>/modules/pattern-fill.js"></script>
    <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/glightbox.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/slick.min.js'); ?>"></script>

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet-plugins/3.0.0/layer/vector/KML.js"></script>
    
    <script>
        function setProgress(selector, percent) {

            var radius = 36;
            var circumference = 2 * Math.PI * radius;

            var offset =
                circumference -
                (percent / 100) * circumference;

            $(selector).find('.progress-circle').css({
                'stroke-dasharray': circumference,
                'stroke-dashoffset': offset
            });

            $(selector).find('.percent')
                .html(percent + '<small>%</small>');
        }

        setProgress('.widget-progress-circle', 50);


        // $(document).on('click', '#toggleProjectInfo', function() {
        //     $('.review-header-data.taskbar-admin-info').slideToggle(300);
        //     let icon = $(this).find('.widget-toggle-icon');
        //     if (icon.hasClass('fa-chevron-down')) {
        //         icon.removeClass('fa-chevron-down').addClass('fa-chevron-up');
        //     } else {
        //         icon.removeClass('fa-chevron-up').addClass('fa-chevron-down');
        //     }
        // });

        $(document).on("click", ".js-toggle-section", function() {
            const target = $(this).attr("data-target");
            $(target).slideToggle(300);
            $(this)
                .find(".widget-toggle-icon")
                .toggleClass("fa-chevron-down fa-chevron-up");

        });
    </script>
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
            $('#project_districts_id, #department_id, #mantri_approval, #committee_approval, #divisional_approval, #sfc_efc_psc_type, #sfc_efc_psc_approvals').multiselect({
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
                url: '<?= base_url("projectReviewV3/indexListLoadAjax") ?>',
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
                url: '<?= base_url("projectReviewV3/ProjectDetailsAjax"); ?>', //  controller function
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
                url: '<?= base_url("projectReviewV3/TaskActivityUnitTarget"); ?>', //  controller function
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
                url: '<?= base_url("projectReviewV3/getProjectWiseRemarksList"); ?>',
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
                url: '<?= base_url("projectReviewV3/submitReviewRemark"); ?>',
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
                url: '<?= base_url("projectReviewV3/getReviewDetailsById"); ?>',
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
                        url: '<?= base_url("projectReviewV3/deleteReviewById"); ?>',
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
</body>

</html>

<style>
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
</style>