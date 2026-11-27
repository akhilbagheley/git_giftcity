<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Project Progress Summary</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- DataTables CSS -->
    <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>


</head>

<body>
    <?php $this->load->view('common/dashheader'); ?>
    <main class="simhasht-fund-summary-page">
        <div class="page-header-view py-2 mb-3">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2>Project Progress Summary</h2>
                    <div class="cm-dashboard-layout cm-dashboard-layout">
                        <div class="cm_data_filter simhasth-fund-switch-btn">
                            <div class="switches-container switcher_btn_filter d-none">
                                <input type="radio" id="switch1" value="1" name="switchGroup1" onchange="progressSummaryAjax()">
                                <input type="radio" id="switch2" value="0" name="switchGroup1" checked onchange="progressSummaryAjax()">
                                <input type="radio" id="switch3" value="2" name="switchGroup1" onchange="progressSummaryAjax()">
                                <label for="switch1" title="Mantri Parishad Approved">Approved</label>
                                <label for="switch2" title="All">All</label>
                                <label for="switch3" title="Mantri Parishad Pending">Pending</label>
                                <div class="switch-wrapper">
                                    <div class="switch">
                                        <div title="Mantri Parishad Approved">Approved</div>
                                        <div title="All">All</div>
                                        <div title="Mantri Parishad Pending">Pending</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>


        </div>


        <div class="container-fluid">

            <div class="card shadow-none rounded-4 simastha-card">
                <div class="card-body p-2 ">
                    <div class="accordion filter-accordian dark-accordian-title" id="accordionSidebarCount">
                        <a class="accordian-btn collapsed" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseFilterCount"
                            aria-expanded="false" aria-controls="collapseFilterCount">
                            <i class="fas fa-search"></i>
                            <span>Filter</span>
                        </a>
                        <div id="collapseFilterCount" class="collapse" aria-labelledby="headingFilterCount"
                            data-parent="#accordionSidebarCount">
                            <div class="filter-accordian-content">
                                <div class="counter-dashboard-card form-layout form-group-label">
                                    <div class="review-filter-container">

                                        <div class="review-field mb-3">
                                            <div class="multiple-selection-dropdown">
                                                <label class="font-weight-bold">District</label>
                                                <select name="districts[]" class="form-control district_select" id="district_id" multiple onchange="filterAjax()">
                                                    <?php if (!empty($districtList)): ?>
                                                        <?php foreach ($districtList as $dataVal): ?>
                                                            <option value="<?php echo $dataVal->district_id; ?>">
                                                                <?php echo $dataVal->district_name; ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="review-field mb-3">
                                            <div class="multiple-selection-dropdown">
                                                <label class="font-weight-bold">Department</label>
                                                <select class="form-control department_select" id="department_id" name="department_id[]" multiple onchange="filterAjax()">
                                                    <?php if (!empty($departmentList)): ?>
                                                        <?php foreach ($departmentList as $dataVal): ?>
                                                            <option value="<?php echo $dataVal->department_id; ?>">
                                                                <?php echo $dataVal->department; ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="review-field mb-3">
                                            <div class="multiple-selection-dropdown">
                                                <label class="font-weight-bold">Agency</label>
                                                <select class="form-control agency_select" id="agency_id" name="agency_id[]" multiple >
                                                    <?php if (!empty($agencyList)): ?>
                                                        <?php foreach ($agencyList as $dataVal): ?>
                                                            <option value="<?php echo $dataVal->agency_id; ?>">
                                                                <?php echo $dataVal->agency; ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="review-field mb-3">
                                            <div class="multiple-selection-dropdown">
                                                <label class="font-weight-bold">Project</label>
                                                <select class="form-control agency_select" id="project_id" name="project_id[]" multiple >
                                                    <?php if (!empty($getProjects)): ?>
                                                        <?php foreach ($getProjects as $dataVal): ?>
                                                            <option value="<?php echo $dataVal->project_id; ?>">
                                                                <?php echo $dataVal->project_title; ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="review-field mb-3 ">
                                            <div class="form-group">
                                                <label for="cost_range">Cost Range</label>
                                                <select name="cost_range[]" id="cost_range" class="form-control lastUpdatedFilters" multiple="multiple">
                                                    <option value="">--Select--</option>
                                                    <option value=" <= 50000000 ">0-5 Cr</option>
                                                    <option value="BETWEEN 50000000 AND 100000000">5-10 Cr</option>
                                                    <option value="BETWEEN 100000000 AND 250000000">10-25 Cr</option>
                                                    <option value="BETWEEN 250000000 AND 400000000">25-40 Cr</option>
                                                    <option value="BETWEEN 400000000 AND 500000000">40-50 Cr</option>
                                                    <option value="BETWEEN 500000000 AND 1000000000">50-100 Cr</option>
                                                    <option value=">= 1000000000">100 Cr. and above</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-12 col-sm-4 col-12 ">
                                            <div class="form-group">
                                                <label for="delay_type">Delay</label>
                                                <select name="delay_type" id="delay_type" class="form-control lastUpdatedFilters">
                                                    <option value="">--Delay Type--</option>
                                                    <option value="< 10%">
                                                        < 10% </option>
                                                    <option value="> 10%"> >10% </option>

                                                </select>
                                            </div>
                                        </div>
                                        <!-- ./col -->
                                        <div class="review-field mb-3">
                                            <div class="multiple-selection-dropdown">
                                                <label class="font-weight-bold">Budget Type</label>
                                                <select class="form-control agency_select" id="budget_type" name="budget_type[]" multiple>
                                                    <?php if (!empty($Budget_type)): ?>
                                                        <?php foreach ($Budget_type as $dataVal): ?>
                                                            <option value="<?php echo $dataVal->agency_id; ?>">
                                                                <?php echo $dataVal->agency_name; ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                    <option value="department"> Department </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="review-field mb-3">
                                            <div class="multiple-selection-dropdown">
                                                <label class="font-weight-bold">Mantri Parishad</label>
                                                <select class="form-control agency_select" id="mantri_parishad" name="mantri_parishad[]" multiple >
                                                    <option value="">--Mantri Parishad--</option>
                                                    <option value="1"> Yes </option>
                                                    <option value="2"> Pending </option>
                                                    <option value="3"> No </option>


                                                </select>
                                            </div>
                                        </div>

                                        <div class="review-field btn-toolbar mt-4">
                                            <button type="button" id="btnSearch" class="btn btn-primary mr-2" onclick="progressSummaryAjax()">Search</button>
                                            <button type="button" id="btnReset" class="btn btn-secondary" onclick="window.location.href=window.location.pathname">Reset</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="progressSummaryAjax"></div>
        </div>





        </div>


    </main>

    <?php $this->load->view('common/dashfooter'); ?>
    <?php $this->load->view('common/dashfoot'); ?>
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
    <script src="<?= base_url('assets/public/js/tasklist.init.js'); ?>"></script>
    <script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script> <!-- Init js -->
    <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/buttons.print.min.js'); ?>"></script>

    <script>
        $('#statusKeyCollapse').on('show.bs.collapse', function() {
            $('#statusKeyHeading i')
                .removeClass('fa-chevron-down')
                .addClass('fa-chevron-up');
        });

        $('#statusKeyCollapse').on('hide.bs.collapse', function() {
            $('#statusKeyHeading i')
                .removeClass('fa-chevron-up')
                .addClass('fa-chevron-down');
        });
        $(document).on('click', '.status-key-container .status-link', function() {
            // remove active from all
            $('.status-key-container .status-link').removeClass('active');

            // add active to current
            $(this).addClass('active');
        });
    </script>

    <script>
        $(document).on('click', '#projectMonitoringListZoomBtn', function() {
            $('#departmentWiseTable').toggleClass('zoom-fullscreen');
            $('body').toggleClass('no-scroll');
            // Toggle icon + text
            const isZoomed = $('#departmentWiseTable').hasClass('zoom-fullscreen');
            if (isZoomed) {
                $('#projectMonitoringListZoomIcon')
                    .removeClass('fa-expand')
                    .addClass('fa-compress');
                $(this).find('.btn-text').text('Exit Full Screen');
            } else {
                $('#projectMonitoringListZoomIcon')
                    .removeClass('fa-compress')
                    .addClass('fa-expand');

                $(this).find('.btn-text').text('Full Screen');
            }
        });
    </script>

    <script>
        $(document).ready(function() {


            progressSummaryAjax();

            var dropdownConfigs = {
                '#district_id': 'Select District',
                '#department_id': 'Select Department',
                '#agency_id': 'Select Agency',
                '#agency_id_dept': 'Select Agency',
                '#cost_range': '--Select--',
                '#project_id': '--Select--',
                '#budget_type': '--Select--',
                '#mantri_parishad': '--Select--'

            };

            $.each(dropdownConfigs, function(selector, placeholder) {
                $(selector).multiselect({
                    includeSelectAllOption: true,
                    enableFiltering: true,
                    enableCaseInsensitiveFiltering: true,
                    buttonWidth: '100%',
                    maxHeight: 250,
                    nonSelectedText: placeholder,
                    buttonText: function(options, select) {
                        if (options.length === 0) {
                            return placeholder;
                        }
                        // Always show count for compact display
                        return options.length + ' selected';
                    }
                });


                // Make button smaller and compact
                $(selector).siblings('.btn-group').css({
                    'width': '100%'
                }).find('.btn').css({
                    'width': '100%',
                    'padding': '5px 10px',
                    'font-size': '12px',
                    'min-height': 'auto',
                    'height': '32px',
                    'line-height': '1.2',
                    'text-overflow': 'ellipsis',
                    'overflow': 'hidden',
                    'white-space': 'nowrap'
                });
            });




            // 🔥 REQUIRED for Bootstrap Tabs / Pills
            $('a[data-toggle="pill"], a[data-toggle="tab"]').on('shown.bs.tab', function() {

                $.fn.dataTable.tables({
                    visible: true,
                    api: true
                }).every(function() {
                    this.columns.adjust().draw(false);

                    if (this.fixedHeader) {
                        this.fixedHeader.adjust();
                    }
                });

            });


        });
        // 🔥 Safety adjust after full page load (MULTIPLE TABLES)
        $(window).on('load', function() {
            setTimeout(function() {

                $.fn.dataTable.tables({
                    visible: true,
                    api: true
                }).every(function() {
                    this.columns.adjust().draw(false);

                    if (this.fixedHeader) {
                        this.fixedHeader.adjust();
                    }
                });

            }, 300);
        });
    </script>

    <script>
        function initDataTables() {
            // 1. Initialize Department Summary Table
            if ($('#departmentSummaryTable').length) {
                $('#departmentSummaryTable').DataTable({
                    destroy: true,
                    pageLength: 25,
                    orderCellsTop: true,
                    scrollX: true,
                    scrollY: 'calc(100vh - 240px)',
                    scrollCollapse: true,
                    fixedHeader: true,
                    fixedColumns: {
                        leftColumns: 5
                    },
                    autoWidth: false,
                    deferRender: true,
                    columnDefs: [{
                            width: "60px",
                            targets: 0
                        },
                        {
                            width: "150px",
                            targets: 1
                        },
                        {
                            width: "120px",
                            targets: '_all'
                        },
                    ],
                    dom: 'Blfrtip',
                    buttons: [{
                        extend: 'excelHtml5',
                        text: `
                    <i class="fa fa-file-excel"></i>
                    <b class="tbl-text-btn">Export to Excel</b>
                `,
                        className: 'btn btn-export-pdf',
                        title: 'Project Progress Summary',
                    },
                
                    ],
                    initComplete: function() {
                        var api = this.api();
                        var tableNode = api.table().node();

                        // ✅ FORCE INLINE STYLE (table-layout fixed)
                        tableNode.setAttribute(
                            'style',
                            'table-layout: fixed !important; width: 100% !important;'
                        );

                        // 🔥 ORIGINAL LOGIC
                        api.columns.adjust().draw(false);

                        if (api.fixedHeader) {
                            api.fixedHeader.adjust();
                        }

                        // ✅ EXTRA FIX (zoom / render delay)
                        setTimeout(function() {
                            api.columns.adjust().draw(false);
                            if (api.fixedHeader) {
                                api.fixedHeader.adjust();
                            }
                        }, 200);
                    },
                    footerCallback: function() {
                        var api = this.api();

                        var departmentCount = api
                            .column(1, {
                                search: 'applied'
                            })
                            .data()
                            .unique()
                            .count();

                        $(api.column(1).footer()).html(departmentCount);

                        calculateFooter(api, [3, 4, 5, 6, 7], [2, 8, 9, 10, 11, 12, 13, 14]);
                    }
                });
            }

            // 2. Initialize Agency Summary Table
            if ($('#agencySummaryTable').length) {
                $('#agencySummaryTable').DataTable({
                    destroy: true,
                    orderCellsTop: true,
                    dom: 'Blfrtip',
                    buttons: [{
                        extend: 'excelHtml5',
                        text: `
                    <i class="fa fa-file-excel"></i>
                    <b class="tbl-text-btn">Export to Excel</b>
                `,
                        className: 'btn btn-export-pdf',
                        title: 'Agency wise Simhasth Fund Summary',
                    }],
                    footerCallback: function() {
                        let api = this.api();

                        let departmentCount = api.column(1, {
                            search: 'applied'
                        }).data().unique().count();
                        $(api.column(1).footer()).html(departmentCount);

                        let agencyCount = api.column(2, {
                            search: 'applied'
                        }).data().unique().count();
                        $(api.column(2).footer()).html(agencyCount);

                        calculateFooter(api, [4, 5, 6, 7, 8], [3, 9, 10, 11, 12, 13, 14, 15]);
                    }
                });
            }

            // 3. Initialize Project Summary Table
            if ($('#projectSummaryTable').length) {
                $('#projectSummaryTable').DataTable({
                    dom: 'Blfrtip',
                    buttons: [{
                        extend: 'excelHtml5',
                        text: `
                    <i class="fa fa-file-excel"></i>
                    <b class="tbl-text-btn">Export to Excel</b>
                `,
                        className: 'btn btn-export-pdf',
                        title: 'Project wise Simhasth Fund Summary',
                    }],
                    footerCallback: function() {
                        let api = this.api();

                        const uniqueCols = [1, 2, 3];
                        uniqueCols.forEach(idx => {
                            let count = api.column(idx, {
                                search: 'applied'
                            }).data().unique().count();
                            $(api.column(idx).footer()).html(count);
                        });

                        const rowCountCols = [9, 10, 11, 12];
                        rowCountCols.forEach(idx => {
                            let countWithData = api.column(idx, {
                                    search: 'applied'
                                })
                                .data()
                                .filter(val => {
                                    let cleanVal = typeof val === 'string' ?
                                        val.replace(/<[^>]*>?/gm, '').trim() :
                                        val;
                                    return cleanVal !== null && cleanVal !== undefined && cleanVal !== '';
                                })
                                .count();

                            $(api.column(idx).footer()).html(countWithData);
                        });

                        calculateFooter(this.api(), [4, 5, 6, 7, 8], []);
                    }
                });
            }

            // 🔥 Safety Column Adjustment
            $.fn.dataTable.tables({
                visible: true,
                api: true
            }).columns.adjust();
        }

        /* ✅ GLOBAL FIX: RESIZE + ZOOM */
        $(window).on('resize', function() {
            $.fn.dataTable.tables({
                    visible: true,
                    api: true
                })
                .columns.adjust();
        });

        /* ✅ AFTER LOAD FIX */
        $(window).on('load', function() {
            $.fn.dataTable.tables({
                    visible: true,
                    api: true
                })
                .columns.adjust();
        });
        // function initDepartmentSectionTable() {
        //     // Directly select the table by class
        //     var $table = $('.departmentSectionTable');

        //     // Initialize only if not already initialized
        //     if (!$.fn.DataTable.isDataTable($table)) {
        //         $table.DataTable({
        //             pageLength: 25,
        //             scrollX: true,
        //             scrollY: 'calc(100vh - 240px)',
        //             fixedColumns: {
        //                 leftColumns: 3
        //             },
        //             dom: 'Blfrtip',
        //             buttons: [{
        //                 extend: 'excelHtml5',
        //                 text: `
        //             <i class="fa fa-file-excel"></i>
        //             <b class="tbl-text-btn">Export to Excel</b>
        //         `,
        //                 className: 'btn btn-export-pdf',
        //                 title: 'Project wise Simhasth Fund Summary'
        //             }]
        //         });
        //     } else {
        //         // Adjust columns if already initialized
        //         var dt = $table.DataTable();
        //         dt.columns.adjust().draw(false);
        //         if (dt.fixedHeader) {
        //             dt.fixedHeader.adjust();
        //         }
        //     }
        // }
        function initDepartmentSectionTable() {
            var $table = $('.departmentSectionTable');

            if (!$.fn.DataTable.isDataTable($table)) {
                $table.DataTable({
                    pageLength: 25,
                    scrollX: true,
                    scrollY: 'calc(100vh - 240px)',
                    fixedColumns: {
                        leftColumns: 3
                    },
                    dom: 'Blfrtip',
                    buttons: [{
                            extend: 'excelHtml5',
                            text: '<i class="fa fa-file-excel"></i> <b class="tbl-text-btn">Export to Excel</b>',
                            className: 'btn btn-export-excel',
                            title: 'Project wise Simhasth Fund Summary',
                            customizeData: function(data) {
                                // 1. Define the index of the column containing the combined HTML
                                var colIndex = 1;

                                // 2. Update the Excel Headers
                                // .splice(index, howManyToRemove, item1, item2, ...)
                                // This removes 1 header at index 1 and inserts 3 new headers
                                data.header.splice(colIndex, 1, 'Project Title (Eng)', 'Project Title (Hin)', 'Agency Name');

                                // 3. Update the Body Data
                                var table = $('.departmentSectionTable').DataTable();

                                for (var i = 0; i < data.body.length; i++) {
                                    // Get the live cell node to parse the HTML tags within it
                                    var node = table.cell(i, colIndex).node();

                                    // Extract text using your specific selectors
                                    var englishTitle = $(node).find('a').text().trim();
                                    var hindiTitle = $(node).find('.project-name-hindi').text().trim();
                                    var agency = $(node).find('.project-name-agency').text().trim();

                                    // 4. Splice the data array for this row
                                    // We remove the 1 original item and inject the 3 extracted strings
                                    data.body[i].splice(colIndex, 1, englishTitle, hindiTitle, agency);
                                }
                            }
                        },
                        {
                            extend: 'print',
                            text: '<i class="fa fa-print"></i> Download PDF',
                            className: 'btn btn-info btn-sm',
                            exportOptions: {
                                stripHtml: false
                            },
                            customize: function(win) {
                                $(win.document.head).append(`
                                    <style>
                                        @page { 
                                            size: landscape; 
                                            margin: 5mm; 
                                        }
                                             
                                        @media print {
                                            body {
                                                -webkit-print-color-adjust: exact !important;
                                                print-color-adjust: exact !important;
                                                font-size: 9pt !important;
                                            }

                                            /* Force all table borders black */
                                            body table,
                                            body table.table-bordered,
                                            body table.table-bordered th,
                                            body table.table-bordered td,
                                            body table tr th,
                                            body table tr td {
                                                border: 1px solid #444 !important;
                                                border-color: #4444 !important;
                                                border-width: 1px !important;
                                                border-style: solid !important;
                                            }

                                            /* Outer border thicker (optional) */
                                            body table {
                                                border-width: 2px !important;
                                            }

                                            /* Header styling */
                                            body table thead th, body table.table-bordered th {
                                                background-color: #196aaf !important;
                                                color: #ffffff !important;
                                                font-weight: bold !important;
                                                text-align: center !important;
                                            }

                                            /* Cell padding */
                                            body table th,
                                            body table td {
                                                padding: 4px !important;
                                                color: #000 !important;
                                                vertical-align: middle !important;
                                            }

                                            /* Zebra striping (optional) */
                                            body table tbody tr:nth-child(even) {
                                                background-color: #f3f6fb !important;
                                            }

                                            /* Background color classes */
                                            .bg-green { background-color: #28a745 !important; color: #fff !important; }
                                            .bg-red { background-color: #dc3545 !important; color: #fff !important; }
                                            .bg-orange { background-color: #fd7e14 !important; color: #fff !important; }
                                            .bg-gray { background-color: #6c757d !important; color: #fff !important; }
                                        }
                                    </style>
                                `);

                                $(win.document.body).find('table')
                                    .addClass('compact')
                                    .css('font-size', '9pt');

                                setTimeout(function() {
                                    win.print();
                                }, 500);
                            }
                        }
                    ]
                });
            } else {
                var dt = $table.DataTable();
                dt.columns.adjust().draw(false);
                if (dt.fixedHeader) {
                    dt.fixedHeader.adjust();
                }
            }
        }

        $(document).on('click', '.projectCount', function(e) {
            e.preventDefault();

            var $el = $(this);
            var $modal = $('#myModal2');

            // 1. Collect Data from top filter inputs
            var district_id = $('#district_id').val() || [];
            var filter_dept_id = $('#department_id').val() || [];
            var filter_agency_id = $('#agency_id').val() || [];
            var sfc_efc_psc_type = $('#sfc_efc_psc_type').val();
            var sfc_efc_psc_approvals = $('#sfc_efc_psc_approvals').val();
            var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
            var cost_range = $('#cost_range').val();

            // 2. Collect Data from the clicked link
            var clicked_id = $el.data('id'); // ID of Dept or Agency
            var clicked_source = $el.data('source'); // 'department' or 'agency'
            var status_type = $el.data('type'); // 'dpr_status', 'tender_pending', etc.

            // UI Feedback
            $modal.find('.modal-title').text('Project List');
            $modal.find('.modal-body').html('<div class="text-center p-4"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');
            $modal.modal('show');

            $.ajax({
                url: '<?= base_url("ReportPMIS/getProjectStatsAjax"); ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    clicked_id: clicked_id,
                    clicked_source: clicked_source,
                    status_type: status_type,
                    district_id_f: district_id,
                    department_id_f: filter_dept_id,
                    agency_id_f: filter_agency_id,
                    sfc_efc_psc_type: sfc_efc_psc_type,
                    sfc_efc_psc_approvals: sfc_efc_psc_approvals,
                    switchValue: switchValue,
                    cost_range: cost_range
                },
                success: function(res) {
                    if (res.status == 1) {
                        $modal.find('.modal-body').html(res.projects_list_page);
                    } else {
                        $modal.find('.modal-body').html('<p class="text-danger">' + res.msg + '</p>');
                    }
                },
                error: function(xhr) {
                    $modal.find('.modal-body').html('<p class="text-danger">Error: Could not connect to server.</p>');
                }
            });
        });

        function calculateFooter(api, colInx, colInxNoZero = []) {
            var intVal = function(i) {
                return typeof i === 'string' ?
                    i.replace(/<[^>]*>?/gm, '').replace(/[\$,]/g, '') * 1 :
                    typeof i === 'number' ? i : 0;
            };

            colInx.forEach(function(idx) {
                let total = api.column(idx, {
                    search: 'applied'
                }).data().reduce((a, b) => intVal(a) + intVal(b), 0);
                $(api.column(idx).footer()).html(total.toFixed(2));
            });

            colInxNoZero.forEach(function(idx) {
                let total = api.column(idx, {
                    search: 'applied'
                }).data().reduce((a, b) => intVal(a) + intVal(b), 0);
                $(api.column(idx).footer()).html(total);
            });
        }

        function filterAjax() {
            loader(1);

            var district_id = $('#district_id').val() || [];
            var department_id = $('#department_id').val() || [];
            var agency_id = $('#agency_id').val() || [];
            var sfc_efc_psc_type = $('#sfc_efc_psc_type').val();
            var sfc_efc_psc_approvals = $('#sfc_efc_psc_approvals').val();
            var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
            var cost_range = $('#cost_range').val();

            var type = '';

            // Logic for determining what to update
            if (district_id.length > 0 && department_id.length === 0) {
                type = 'department';
            } else if (department_id.length > 0 && agency_id.length === 0) {
                type = 'agency';
            } else if (district_id.length === 0 && department_id.length === 0 && agency_id.length === 0) {
                // Handle the "Deselect All" or "Clear" scenario
                type = 'reset';
            } else {
                // If no logic matches, we still need to turn off the loader
                loader(0);
                return false;
            }

            $.ajax({
                type: 'POST',
                url: "<?= base_url('ReportPMIS/filterAjax') ?>",
                dataType: 'json',
                data: {
                    district_id_f: district_id,
                    department_id_f: department_id,
                    agency_id_f: agency_id,
                    type: type,
                    sfc_efc_psc_type: sfc_efc_psc_type,
                    sfc_efc_psc_approvals: sfc_efc_psc_approvals,
                    switchValue: switchValue,
                    cost_range: cost_range
                },
                success: function(response) {
                    if (type === 'department' || type === 'reset') {
                        $('#department_id').html(response.department).multiselect('rebuild');
                        $('#agency_id').html(response.agency).multiselect('rebuild');
                    } else if (type === 'agency') {
                        $('#agency_id').html(response.agency).multiselect('rebuild');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('❌ AJAX Error:', error);
                },
                complete: function() {
                    // ALWAYS turn off the loader here, whether success or error
                    loader(0);
                }
            });
        }

        function resetFilters() {
            loader(1);

            $.ajax({
                type: 'POST',
                url: "<?= base_url('ReportPMIS/filterAjax') ?>",
                dataType: 'json',
                data: {
                    type: 'reset'
                },
                success: function(res) {

                    if (!res.success) {
                        console.error('Reset failed');
                        return;
                    }

                    // Replace dropdown options
                    $('#district_id').html(res.district);
                    $('#department_id').html(res.department);
                    $('#agency_id').html(res.agency);
                    $('#project_id').html(res.project);

                    // Destroy existing multiselects
                    $('#district_id, #department_id, #agency_id, #project_id')
                        .multiselect('destroy');

                    // Reinitialize multiselects
                    const dropdowns = {
                        '#district_id': 'Select District',
                        '#department_id': 'Select Department',
                        '#agency_id': 'Select Agency',
                        '#project_id': 'Select Project'
                    };

                    $.each(dropdowns, function(selector, placeholder) {

                        $(selector).multiselect({
                            includeSelectAllOption: true,
                            enableFiltering: true,
                            enableCaseInsensitiveFiltering: true,
                            buttonWidth: '100%',
                            maxHeight: 250,
                            nonSelectedText: placeholder,
                            buttonText: function(options) {
                                return options.length === 0 ?
                                    placeholder :
                                    options.length + ' selected';
                            }
                        });

                        // Compact UI styling
                        $(selector).siblings('.btn-group').css('width', '100%')
                            .find('.btn').css({
                                width: '100%',
                                padding: '5px 10px',
                                fontSize: '12px',
                                height: '32px',
                                lineHeight: '1.2',
                                whiteSpace: 'nowrap',
                                overflow: 'hidden',
                                textOverflow: 'ellipsis'
                            });
                    });

                    // Reset extra filters
                    $('#sfc_efc_psc_type').val('');
                    $('#sfc_efc_psc_approvals').val('');

                    // Reload dashboard data
                    progressSummaryAjax();
                },
                error: function(xhr) {
                    console.error('Reset ERROR:', xhr.responseText);
                    alert('Reset failed');
                },
                complete: function() {
                    loader(0);
                }
            });
        }



        function progressSummaryAjax() {
            // Start your loader if you have one
            if (typeof loader === "function") loader(1);

            var district_id = $('#district_id').val();
            var department_id = $('#department_id').val();
            var agency_id = $('#agency_id').val();
            var project_id = $('#project_id').val();
            var delay_type = $('#delay_type').val();
            var cost_range = $('#cost_range').val();
            var budget_type = $('#budget_type').val();
            var mantri_parishad = $('#mantri_parishad').val();

            // Define 'type' so the PHP knows what to update
            var requestType = '';
            if (district_id && district_id.length > 0 && (!department_id || department_id.length === 0)) {
                requestType = 'department';
            } else if (department_id && department_id.length > 0 && (!agency_id || agency_id.length === 0)) {
                requestType = 'agency';
            }

            $.ajax({
                type: 'POST',
                url: "<?= base_url('ProgressSummary/progressSummaryAjax') ?>",
                data: {
                    district_id: district_id,
                    department_id: department_id,
                    agency_id: agency_id,
                    delay_type: delay_type,
                    project_id: project_id,
                    cost_range: cost_range,
                    budget_type: budget_type,
                    mantri_parishad: mantri_parishad

                },
                success: function(response) {
                    // 1. Update the Main Report Content
                    $('#progressSummaryAjax').html(response);
                    initDataTables();

                    if (typeof loader === "function") loader(0);
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    if (typeof loader === "function") loader(0);
                }
            });
        }

        function loadDeptProjects(el) {
            loader(1);

            var district_id = $('#district_id').val();
            var department_id = $('#department_id').val();
            var agency_id = $('#agency_id').val();
            var sfc_efc_psc_type = $('#sfc_efc_psc_type').val();
            var sfc_efc_psc_approvals = $('#sfc_efc_psc_approvals').val();
            var departmentId = $(el).data('department-id');
            var agencyId = $('#agency_id_dept').val();
            var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
            var cost_range = $('#cost_range').val();

            var type = $(el).data('type');


            // console.log('Department ID:', departmentId);
            // console.log('type:', type);

            return $.ajax({
                type: 'POST',
                url: "<?php echo base_url('ReportPMIS/deptProjectAjax') ?>",
                dataType: 'json',
                data: {
                    district_id_f: district_id,
                    department_id_f: department_id,
                    agency_id_f: agency_id,
                    sfc_efc_psc_type: sfc_efc_psc_type,
                    sfc_efc_psc_approvals: sfc_efc_psc_approvals,
                    departmentId: departmentId,
                    type: type,
                    agencyId: agencyId,
                    switchValue: switchValue,
                    cost_range: cost_range
                },
                success: function(response) {
                    $('#departmenteProjectList').html(response._html);
                    initDepartmentSectionTable();
                    // loader(0);
                    // console.log(response._html);
                }
            });
        }

        function loadDeptProjectsData(el) {
            loader(1);
            var district_id = $('#district_id').val();
            var department_id = $('#department_id').val();
            var agency_id = $('#agency_id').val();
            var sfc_efc_psc_type = $('#sfc_efc_psc_type').val();
            var sfc_efc_psc_approvals = $('#sfc_efc_psc_approvals').val();
            var departmentId = $(el).data('department-id');
            var agencyId = $('#agency_id_dept').val();
            var type = $(el).data('type');
            var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
            var cost_range = $('#cost_range').val();
            // console.log(type);
            return $.ajax({
                type: 'POST',
                url: "<?php echo base_url('ReportPMIS/deptProjectDataAjax') ?>",
                dataType: 'json',
                data: {
                    district_id_f: district_id,
                    department_id_f: department_id,
                    agency_id_f: agency_id,
                    sfc_efc_psc_type: sfc_efc_psc_type,
                    sfc_efc_psc_approvals: sfc_efc_psc_approvals,
                    departmentId: departmentId,
                    type: type,
                    agencyId: agencyId,
                    switchValue: switchValue,
                    cost_range: cost_range
                },
                success: function(response) {
                    var table = $('.departmentSectionTable');

                    if ($.fn.DataTable.isDataTable(table)) {
                        table.DataTable().clear().destroy();
                    }

                    $('#SimhasthFundSummaryProjectTableDataAjax').html(response._html);

                    initDepartmentSectionTable(); // re-init AFTER data arrives
                    loader(0);
                }
            });

        }

        function statusKeyAjax(el) {
            loader(1);
            var district_id = $('#district_id').val();
            var department_id = $('#department_id').val();
            var agency_id = $('#agency_id').val();
            var sfc_efc_psc_type = $('#sfc_efc_psc_type').val();
            var sfc_efc_psc_approvals = $('#sfc_efc_psc_approvals').val();
            var departmentId = $(el).data('department-id');
            var agencyId = $('#agency_id_dept').val();
            var type = $(el).data('type');
            var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
            // console.log(type);
            return $.ajax({
                type: 'POST',
                url: "<?php echo base_url('ReportPMIS/statusKeyAjax') ?>",
                dataType: 'json',
                data: {
                    district_id_f: district_id,
                    department_id_f: department_id,
                    agency_id_f: agency_id,
                    sfc_efc_psc_type: sfc_efc_psc_type,
                    sfc_efc_psc_approvals: sfc_efc_psc_approvals,
                    departmentId: departmentId,
                    type: type,
                    agencyId: agencyId,
                    switchValue: switchValue
                },
                success: function(response) {


                    $('#statuskeyAjax').html(response._html);


                    loader(0);
                }
            });

        }



        function ajaxDeptClick(el) {
            // 🔥 Add active class to current card
            $('.simhasth-fund-report-card').removeClass('active');
            $(el).addClass('active');
            loadDeptProjects(el)
                .then(() => loadDeptProjectsData(el))
                .catch(err => console.error(err));
        }
    </script>


</body>

</html>