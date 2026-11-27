<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Daily Status Report</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- DataTables CSS -->
    <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/pdf-print-style.css'); ?>" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>
</head>

<body>


    <div class="daily-status-reports">
        <div class="print-pdf-header">
            <div class="pdf-logo">
                <img src="<?= base_url('assets/public/images/logoMain.png') ?>" class="img-fluid" alt="Simhasth Logo" />
                <h2 class="print-header-text">Ujjain Simhasth 2028<span class="print-sub-header">Project Monitoring Information System</span></h2>
            </div>
        </div>
        <div class="container-fluid">
            <div class="page-content-headerbar">
                <h2 class="print-page-title">Daily Status Report Summary</h2>
                <div class="btn-toolbar">
                    <button class="btn btn-success downloadPDFReportDailysummary">
                        <i class="fa fa-print"></i>Print PDF
                    </button>
                </div>
            </div>
            <div class="compact-summary-report">
                <div class="table-grid-view  custom_scrollbar ">
                    <?= $dailyStausReportHtmlsummary; ?>
                </div>
            </div>

            <div class="page-content-headerbar mt-5">
                <h2 class="print-page-title">Project wise details</h2>
                <div class="btn-toolbar">
                    <button class="btn btn-success downloadPDFReportDaily">
                        <i class="fa fa-print"></i>Print PDF
                    </button>
                </div>
            </div>
            <div class="compact-summary-report">
                <div class="table-grid-view  custom_scrollbar ">
                    <?= $dailyStausReportHtml; ?>
                </div>
            </div>
        </div>
    </div>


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
        $(document).ready(function() {
            initDepartmentSectionTable();
        })

        function getTableHeight() {
            var viewportHeight = window.visualViewport ?
                window.visualViewport.height :
                window.innerHeight;

            var toolbarHeight = $('.btn-toolbar').outerHeight() || 0;
            var extraSpace = 120; // adjust based on padding, margins, headers

            return (viewportHeight - toolbarHeight - extraSpace) + "px";
        }

         function initDepartmentSectionTable() {
            $('.departmentSectionTable').each(function() {
                var $table = $(this);
                if (!$.fn.DataTable.isDataTable($table)) {
                    $table.DataTable({
                        lengthChange: false,
                        info: false,
                        searching: true,
                        paging: false,
                        scrollX: true,
                        scrollY: getTableHeight(),
                        scrollCollapse: true,
                        fixedColumns: {
                            leftColumns:2
                        },
                        dom: 'Blfrtip',
                        buttons: [{
                            extend: 'print',
                            text: '<i class="fa fa-print"></i> Download PDF',
                            className: 'btn btn-primary btn-sm pdf-download-btn d-none',
                            exportOptions: {
                                stripHtml: false,
                                header: true
                            },
                            customize: function(win) {
                                var currentTable = $table;
                                var sno = currentTable.data('sno');
                                var username = currentTable.data('name');
                                var designation = currentTable.data('designation');
                                var headerHtml = $('.print-pdf-header').prop('outerHTML');
                                $(win.document.body).prepend(headerHtml);
                                var complexHeader = `
                            <tr style="background-color:#196aaf;color:#fff;">
                                <th colspan="1"></th>
                                <th colspan="4">Name : ${username}</th>
                                <th colspan="4">Designation : ${designation}</th>
                                <th colspan="4">Date : ${new Date().toLocaleString()}</th>
                            </tr>
                        `;
                                $(win.document.body).find('table').each(function() {
                                    $(this).find('thead').prepend(complexHeader);
                                });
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
                                            border-width: 1px !important;
                                            border-style: solid !important;
                                        }

                                        /* Outer border thicker */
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

                                        /* Zebra striping */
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
                            }
                        }]
                    });

                } else {
                    var dt = $table.DataTable();
                    dt.columns.adjust().draw(false);
                    if (dt.fixedHeader) {
                        dt.fixedHeader.adjust();
                    }
                }
            });

            $('.departmentSectionTablesummary').each(function() {
                var $table = $(this);
                if (!$.fn.DataTable.isDataTable($table)) {
                    $table.DataTable({
                        lengthChange: false,
                        info: false,
                        searching: false,
                        paging: false,
                        scrollX: true,
                        scrollY: getTableHeight(),
                        scrollCollapse: true,
                        fixedColumns: {
                            leftColumns:2
                        },
                        dom: 'Blfrtip',
                        buttons: [{
                            extend: 'print',
                            text: '<i class="fa fa-print"></i> Download PDF',
                            className: 'btn btn-primary btn-sm pdf-download-btn d-none',
                            exportOptions: {
                                stripHtml: false,
                                header: true
                            },
                            customize: function(win) {
                                var currentTable = $table;
                                var sno = currentTable.data('sno');
                                var username = currentTable.data('name');
                                var designation = currentTable.data('designation');
                                var headerHtml = $('.print-pdf-header').prop('outerHTML');
                                $(win.document.body).prepend(headerHtml);
                                var complexHeader = `
                            <tr style="background-color:#196aaf;color:#fff;">
                                <th colspan="6">Name : ${username}</th>
                                <th colspan="6">Designation : ${designation}</th>
                                <th colspan="8">Date : ${new Date().toLocaleString()}</th>
                            </tr>
                        `;
                                $(win.document.body).find('table').each(function() {
                                    $(this).find('thead').prepend(complexHeader);
                                });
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
                                            border-width: 1px !important;
                                            border-style: solid !important;
                                        }

                                        /* Outer border thicker */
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

                                        /* Zebra striping */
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
                            }
                        }]
                    });

                } else {
                    var dt = $table.DataTable();
                    dt.columns.adjust().draw(false);
                    if (dt.fixedHeader) {
                        dt.fixedHeader.adjust();
                    }
                }
            });
        }

        $(document).on('click', '.downloadPDFReportDaily', function() {
            $('.departmentSectionTable').each(function() {
                var table = $(this).DataTable();
                table.button('.pdf-download-btn').trigger();
            });
        });

        $(document).on('click', '.downloadPDFReportDailysummary', function() {
            $('.departmentSectionTablesummary').each(function() {
                var table = $(this).DataTable();
                table.button('.pdf-download-btn').trigger();
            });
        });
    </script>
</body>

</html>