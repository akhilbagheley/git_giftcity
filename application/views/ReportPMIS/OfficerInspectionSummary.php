<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Simhasth | Reports </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="" name="description" />
    <meta content=" " name="author" />
    <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>
</head>

<body>
    <?php $this->load->view('common/dashheader'); ?>
    <main>
        <div class="page-header-view py-2 mb-3">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2>Officer Inspection Summary</h2>
                    <div class="btn-toolbar">
                        <button class="btn btn-secondary btn-sm" type="button" multiple onclick="window.history.back();">
                            <i class="fa fa-arrow-left"></i> <span class="btn-text">Go Back</span>
                        </button>
                    </div>
                </div>
                <!-- Breadcrumb menu -->
            </div>
        </div>

        <div class="container-fluid">
            <div class="reports__page">
                <div class="filter__report form-layout form-group-label mb-2">
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-6">
                            <div class="form-group">
                                <label for="">Agency</label>
                                <select name="agency_id" id="agency_id" class="form-control form-select" multiple onchange="departmentAjax()">
                                    <option value="">Select Department</option>
                                    <?php if (!empty($agencyList)) {
                                        foreach ($agencyList as $dataVal) { ?>
                                            <option value="<?php echo $dataVal->agency_id; ?>">
                                                <?php echo $dataVal->agency; ?></option>
                                    <?php }
                                    } ?>
                                </select>
                                <span id="err_dpt_id"> </span>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="col-lg-4 col-md-4 col-sm-6">
                            <div class="form-group">
                                <label for="">Officer Name</label>
                                <select name="officer_id" class="form-control form-select" multiple id="officer_id">
                                    <option value="">Select Officer Name</option>
                                    <?php if (!empty($userList)) {
                                        foreach ($userList as $dataVal) { ?>
                                            <option value="<?php echo $dataVal->officer_id; ?>">
                                                <?php echo $dataVal->user_full_name . '(' . $dataVal->user_designation . ')'  ?></option>
                                    <?php }
                                    } ?>
                                </select>
                                <span id="err_project_id"> </span>
                            </div>
                        </div>
                        <!-- ./col -->
                    </div>
                    <div class="btn-toolbar justify-content-end">
                        <button class="btn btn-primary submitBtn" onclick="officerList()">Submit</button>
                        <button type="button" class="btn btn-danger" onclick="resetFilters()">Reset</button>
                    </div>
                    <span id="err_msg" class="text-danger"></span>
                </div>

                <div class="card shadow rounded-4 monitoring-card">
                    <div class="card-header">
                        <h2 class="card-title">List</h2>
                    </div>
                    <div class="card-body">
                        <div id="officerInspectionTblajax"> </div>
                    </div>
                </div>
            </div>
        </div>
        </div>


    </main>

    <?php $this->load->view('common/dashfooter'); ?>
    <?php $this->load->view('common/dashfoot'); ?>
    <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
    <!-- DataTables Extensions (order matters) -->
    <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
    <!-- Fixed Columns -->
    <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>
    <!-- Excel dependency -->
    <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
    <script>
        var dropdownConfigs = {
            '#officer_id': 'Select Officer',
            '#agency_id': 'Select Agency',
        };

        $.each(dropdownConfigs, function(selector, placeholder) {
            $(selector).multiselect({
                includeSelectAllOption: true,
                enableFiltering: true,
                enableCaseInsensitiveFiltering: true,
                buttonWidth: '100%',
                maxHeight: 250,
                nonSelectedText: placeholder,
            });
        });

        $(document).ready(function() {
            officerList();

        });

        function resetFilters() { 
            // Clear Agency filter
            $('#agency_id').val([]).multiselect('refresh'); 
            $('#officer_id').val([]).multiselect('refresh'); 
          
            officerList();
        }


        function departmentAjax() {
            var agency_id = $('#agency_id').val();
            $.ajax({
                type: 'POST',
                data: {
                    agency_id: agency_id,
                },
                url: "<?php echo base_url('ReportPMIS/officerInspectionFilterAjax') ?>",
                success: function(response) {
                    $('#officer_id')
                        .html(response)
                        .multiselect('rebuild');
                }
            });
        }

        function officerList() {
            var agency_id = $('#agency_id').val();
            var officer_id = $('#officer_id').val();
            loader(1);
            $.ajax({
                type: 'POST',
                data: {
                    agency_id: agency_id,
                    officer_id: officer_id,
                },
                url: "<?php echo base_url('ReportPMIS/officersListAjax') ?>",
                success: function(response) {
                    if ($.fn.DataTable.isDataTable('#projectInspectionTbl')) {
                        $('#projectInspectionTbl').DataTable().destroy();
                    }
                    $('#officerInspectionTblajax').html(response['_html']);
                    var table = $('#projectInspectionTbl').DataTable({
                        pageLength: 25,
                        scrollX: true,
                        scrollY: 'calc(100vh - 120px)',
                        scrollCollapse: true,
                        autoWidth: false,

                        fixedColumns: {
                            leftColumns: 3
                        },

                        dom: '<"top d-flex justify-content-between align-items-center"l<"right-controls search-box-resp"fB>>rtip',

                        columnDefs: [{
                                targets: 0,
                                width: '60px'
                            }, // S No
                            {
                                targets: 1,
                                width: '300px'
                            }, // officer
                            {
                                targets: 2,
                                width: '180px'
                            }, // total
                            {
                                targets: '_all',
                                width: '140px'
                            } // Date columns
                        ],

                        buttons: [{
                            extend: 'excelHtml5',
                            text: `
                <i class="fa fa-file-excel"></i>
                <span class="tbl-text-btn">Export to Excel</span>
            `,
                            className: 'btn btn-export-pdf btn-primary',
                            title: 'Officer Inspection Summary'
                        }],

                        initComplete: function() {
                            // Apply table-layout: fixed to DataTable
                            $('#projectInspectionTbl').css({
                                'table-layout': 'fixed'
                            });

                            // Optional: force redraw
                            this.api().columns.adjust();
                        }
                    });
                    loader(0);
                }
            });
        }
    </script>


</body>

</html>