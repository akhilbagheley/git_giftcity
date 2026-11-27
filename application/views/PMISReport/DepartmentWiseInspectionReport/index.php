<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Simhasth | Department Inspection Summary </title>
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
                    <h2>Department Inspection Summary</h2>
                    <div class="btn-toolbar">
                        <button class="btn btn-secondary btn-sm" type="button" onclick="window.history.back();">
                            <i class="fa fa-arrow-left"></i> <span class="btn-text">Go Back</span>
                        </button>
                    </div>
                </div>
                <!-- Breadcrumb menu -->
            </div>
        </div>

        <div class="container-fluid">
            <div class="reports__page">
                <div class="filter__report form-layout form-group-label mb-3">
                    <div class="row">
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="form-group">
                                <label for="">District</label>
                                <select name="district_id" class="form-control form-select" id="district_id" multiple onchange="departmentAjax()">
                                    <option value="">Select District</option>
                                    <?php if (!empty($districtList)) {
                                        foreach ($districtList as $dataVal) { ?>
                                            <option value="<?php echo $dataVal->district_id; ?>">
                                                <?php echo $dataVal->district_name; ?></option>
                                    <?php }
                                    } ?>
                                </select>
                                <span id="err_project_id"> </span>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="form-group">
                                <label for="">Department</label>
                                <select name="department_id" id="department_id" class="form-control form-select" multiple onchange="agencyAjax()">
                                    <option value="">Select Department</option>
                                    <?php if (!empty($departmentList)) {
                                        foreach ($departmentList as $dataVal) { ?>
                                            <option value="<?php echo $dataVal->department_id; ?>">
                                                <?php echo $dataVal->department; ?></option>
                                    <?php }
                                    } ?>
                                </select>
                                <span id="err_dpt_id"> </span>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="form-group">
                                <label for="">Agency</label>
                                <select name="agency_id" class="form-control form-select" id="agency_id" multiple>
                                    <option value="">Select Agency</option>
                                    <?php if (!empty($agencyList)) {
                                        foreach ($agencyList as $dataVal) { ?>
                                            <option value="<?php echo $dataVal->agency_id; ?>">
                                                <?php echo $dataVal->agency; ?></option>
                                    <?php }
                                    } ?>
                                </select>
                                <span id="err_project_id"> </span>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="form-group">
                                <label for="">Date</label>
                                <select name="date" class="form-control form-select" id="date" multiple>
                                    <option value="">Select Date</option>
                                    <?php if (!empty($dateList)) {
                                        foreach ($dateList as $dataVal) { ?>
                                            <option value="<?php echo $dataVal->start_date; ?>">
                                                <?php echo $dataVal->day . '-' . $dataVal->month . '-' . $dataVal->year; ?></option>
                                    <?php }
                                    } ?>
                                </select>
                                <span id="err_project_id"> </span>
                            </div>
                        </div>
                        <!-- ./col -->
                    </div>
                    <div class="btn-toolbar justify-content-end">
                        <button type="button" class="btn btn-primary submitBtn" onclick="inspectionListAjax()">Submit</button>
                        <button type="button" class="btn btn-danger" onclick="resetFilters()">Reset</button>
                    </div>
                    <span id="err_msg" class="text-danger"></span>
                </div>

                <div class="card shadow rounded-4 monitoring-card">
                    <div class="card-header">
                        <h2 class="card-title">List</h2>
                        <div class="btn-toolbar reports__exports__btns">
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="projectInspectionTblajax"> </div>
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
            '#district_id': 'Select District',
            '#department_id': 'Select Department',
            '#agency_id': 'Select Agency',
            '#date': 'Select Date'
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


        function resetFilters() {
            $('#district_id').val([]).multiselect('refresh');
            $('#department_id').val([]).multiselect('refresh');
            $('#agency_id').val([]).multiselect('refresh');

            $('#date').val([]).multiselect('deselectAll', false).multiselect('refresh');
            inspectionListAjax();
        }

        $(document).ready(function() {
            inspectionListAjax();

        });



        function departmentAjax() {
            var district_id = $('#district_id').val();

            $.ajax({
                type: 'POST',
                url: "<?= base_url('ReportPMIS/ajaxDistrictDepartment'); ?>",
                data: {
                    district_id: district_id,
                    type: 'department'
                },
                success: function(response) {
                    $('#department_id')
                        .html(response)
                        .multiselect('rebuild');

                    $('#agency_id')
                        .html('<option value="">Select Agency</option>')
                        .multiselect('rebuild');
                }
            });
        }


        function agencyAjax() {
            $.ajax({
                type: 'POST',
                url: "<?= base_url('ReportPMIS/ajaxDistrictDepartment'); ?>",
                data: {
                    district_id: $('#district_id').val(),
                    department_id: $('#department_id').val(),
                    type: 'agency'
                },
                success: function(response) {
                    $('#agency_id')
                        .html(response)
                        .multiselect('rebuild');
                }
            });
        }


        function inspectionListAjax() {
            var district_id = $('#district_id').val();
            var department_id = $('#department_id').val();
            var agency_id = $('#agency_id').val();
            var date = $('#date').val();
            loader(1);
            $.ajax({
                type: 'POST',
                url: "<?php echo base_url('PMISReport/DepartmentInspectionSummary/inspectionListAjax') ?>",
                data: {
                    district_id: district_id,
                    department_id: department_id,
                    agency_id: agency_id,
                    date: date
                },
                success: function(response) {

                    if ($.fn.DataTable.isDataTable('#projectInspectionTbl')) {
                        $('#projectInspectionTbl').DataTable().destroy();
                    }

                    $('#projectInspectionTblajax').html(response['_html']);

                    var table = $('#projectInspectionTbl').DataTable({
                        pageLength: 25,
                        scrollX: true,
                        scrollY: 'calc(100vh - 120px)',
                        scrollCollapse: true,
                        autoWidth: false,

                        fixedColumns: {
                            leftColumns: 4
                        },

                        dom: '<"top d-flex justify-content-between align-items-center"l<"right-controls search-box-resp"fB>>rtip',

                        columnDefs: [{
                                targets: 0,
                                width: '60px'
                            }, // S No
                            {
                                targets: 1,
                                width: '150px'
                            }, // Agency
                            {
                                targets: 2,
                                width: '280px'
                            }, // Project
                            {
                                targets: 3,
                                width: '140px'
                            }, // Total
                            {
                                targets: '_all',
                                width: '130px'
                            } // Date columns
                        ],

                        buttons: [{
                            extend: 'excelHtml5',
                            text: `
                <i class="fa fa-file-excel"></i>
                <span class="tbl-text-btn">Export to Excel</span>
            `,
                            className: 'btn btn-export-pdf btn-primary',
                            title: 'Department-wise Inspection Data'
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