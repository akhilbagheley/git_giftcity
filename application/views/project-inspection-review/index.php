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
    
    <?php $this->load->view('common/dashheader'); ?>

    <main>
        <div class="main-view-area zoom-section" id="projectMonitoringListZoomSection">
            <div class="page-header-view py-2 mb-0">
                <div class="container-fluid">
                    <div class="page-top-title page-header m-0">
                        <h2>Project  Wise Inspection Review </h2>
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
            <div class="review-serach-filter review-page-box p-2 mb-3 bg-light" id="searchFieldArea" style="display: none;">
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
                <div id="pageloadAjaxData"> 
                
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
                url: '<?= base_url("ProjectInspectionReview/indexListLoadAjax") ?>',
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
                url: '<?= base_url("ProjectInspectionReview/ProjectDetailsAjax"); ?>', //  controller function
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
function printProjectReview() {
    var printContent = document.getElementById('printProjectReview');

    if (!printContent) {
        alert('Print data not found.');
        return;
    }

    var printWindow = window.open('', '_blank', 'width=1200,height=800');

    printWindow.document.open();
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Inspection Summary Report</title>
            ${$('head').html()}
            <style>
                /* FORCES THE BROWSER TO PRINT IN LANDSCAPE MODE */
                @page {
                    size: landscape;
                    margin: 10mm;
                }

                /* Print ke liye layout headings */
                .print-main-title {
                    text-align: center;
                    font-size: 26px;
                    font-weight: bold;
                    font-family: Arial, sans-serif;
                    margin-bottom: 25px;
                    text-transform: uppercase;
                    letter-spacing: 1px;
                    display: block !important;
                    color: #000000 !important;
                }

                @media print {
                    /* Faltu buttons aur modals hide karne ke liye */
                    .modal,
                    button,
                    .zoom-toggle,
                    .no-print {
                        display: none !important;
                    }

                    /* data-title wale extra card labels/pseudo-elements ko hide karne ke liye */
                    td::before, 
                    td::after { 
                        content: "" !important;
                        display: none !important; 
                    }

                    /* Baki bache responsive text labels ko bhi hide karne ke liye */
                    td label, 
                    td span.box-label, 
                    .responsive-label { 
                        display: none !important; 
                    }

                    /* Scrollbars remove karne ke liye */
                    .table-responsive,
                    .custom_scrollbar {
                        overflow: visible !important;
                        max-height: none !important;
                        height: auto !important;
                    }

                    /* Table layout force karne ke liye */
                    table {
                        display: table !important;
                        width: 100% !important;
                        border-collapse: collapse !important;
                        table-layout: fixed !important; /* Column width tight rakhne ke liye */
                        -webkit-print-color-adjust: exact !important;
                        print-color-adjust: exact !important;
                    }
                    
                    thead {
                        display: table-header-group !important;
                        visibility: visible !important;
                    }
                    
                    tbody {
                        display: table-row-group !important;
                    }
                    
                    tr {
                        display: table-row !important;
                        page-break-inside: avoid !important;
                    }
                    
                    th {
                        display: table-cell !important;
                        background-color: #f2f2f2 !important;
                        color: #000000 !important;
                        font-weight: bold !important;
                        padding: 10px 8px !important;
                        border: 1px solid #000000 !important;
                        text-align: left !important;
                    }

                    td {
                        display: table-cell !important;
                        color: #000000 !important;
                        padding: 8px !important;
                        border: 1px solid #ddd !important;
                        word-wrap: break-word !important; /* Lamba text auto-wrap ho jaye */
                    }

                    /* CRITICAL FIX: Print me columns ki width sahi set karne ke liye */
                    .obs-table th:nth-child(1), 
                    .obs-table td:nth-child(1) {
                        width: 40% !important; /* Observation column 40% ho gaya */
                    }
                    .obs-table th:nth-child(2), 
                    .obs-table td:nth-child(2),
                    .obs-table th:nth-child(3), 
                    .obs-table td:nth-child(3),
                    .obs-table th:nth-child(4), 
                    .obs-table td:nth-child(4) {
                        width: 20% !important; /* Baaki teeno columns 20% each ho gaye */
                    }
                }
            </style>
        </head>
        <body>
            <!-- Top main header title -->
            <h1 class="print-main-title">Inspection Summary Report</h1>
            
            ${printContent.outerHTML}
        </body>
        </html>
    `);
    printWindow.document.close();

    setTimeout(function () {
        printWindow.focus();
        printWindow.print();
        printWindow.close();
    }, 500);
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