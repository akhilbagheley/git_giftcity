<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Timeline Exceed Project</title>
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
                    <h2>Timeline Exceed Project</h2>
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
                                                <select name="filter_district_id[]" class="form-control district_select" id="filter_district_id" multiple>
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
                                                <select class="form-control department_select" id="filter_department_id" name="filter_department_id[]" multiple>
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
                                                <select class="form-control agency_select" id="filter_agency_id" name="filter_agency_id[]" multiple>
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


                                        <div class="review-field btn-toolbar mt-4">
                                            <button type="button" id="btnSearch" class="btn btn-primary mr-2" onclick="TimeLineExceedProjectAjax()">Search</button>
                                            <button type="button" id="btnReset" class="btn btn-secondary" onclick="resetFilters()">Reset</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="TimeLineExceedProjectAjax"></div>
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
        $(document).ready(function() {

            TimeLineExceedProjectAjax();
            var dropdownConfigs = {
                '#filter_district_id': 'Select District',
                '#filter_department_id': 'Select Department',
                '#filter_agency_id': 'Select Agency',
                '#agency_id_dept': 'Select Agency',
                '#cost_range': '--Select--',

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

            });

        });

        function resetFilters() {
            // ── 1. Reset all multiselect dropdowns ────────────────────────
            $('#filter_district_id').multiselect('deselectAll', false);
            $('#filter_district_id').multiselect('updateButtonText');

            $('#filter_department_id').multiselect('deselectAll', false);
            $('#filter_department_id').multiselect('updateButtonText');

            $('#filter_agency_id').multiselect('deselectAll', false);
            $('#filter_agency_id').multiselect('updateButtonText');

            // ── 2. Destroy existing DataTable ─────────────────────────────
            if ($.fn.DataTable.isDataTable('.departmentSectionTable')) {
                $('.departmentSectionTable').DataTable().destroy();
            }

            // ── 3. Reload data with empty filters ─────────────────────────
            TimeLineExceedProjectAjax();
        }

        function filterData() {
            return {
                filter_district_id: $('#filter_district_id').val(),
                filter_department_id: $('#filter_department_id').val(),
                filter_agency_id: $('#filter_agency_id').val()
            };
        }

        function TimeLineExceedProjectAjax() {
            loader(1);
            const filters = filterData();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url('PMISReport/TimeLineExceedProject/TimeLineExceedProjectAjax'); ?>",
                data: filters,
                success: function(response) {
                    console.log(response);
                    $('#TimeLineExceedProjectAjax').html(response);
                    initDepartmentSectionTable()
                    loader(0);
                }
            })

        }

        function initDepartmentSectionTable() {

            var $table = $('.departmentSectionTable');

            if ($.fn.DataTable.isDataTable($table)) {
                $table.DataTable().destroy();
            }

            $table.DataTable({
                pageLength: 25,
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "All"]
                ],
                scrollX: true,
                dom: 'Blfrtip',

                buttons: [{
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel"></i> Export to Excel',
                    title: 'Timeline Exceed Project Report',
                    exportOptions: {
                        columns: ':visible'
                    }
                }]
            });
        }
    </script>


</body>

</html>