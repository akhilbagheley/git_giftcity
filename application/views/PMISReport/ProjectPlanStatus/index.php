<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title><?= $title; ?></title>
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
                    <h2><?= $title; ?></h2>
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
                                        <div class="review-field mb-3">
                                            <div class="multiple-selection-dropdown">
                                                <label class="font-weight-bold">Project</label>
                                                <select class="form-control project_select" id="filter_project_id" name="filter_project_id[]" multiple>
                                                    <?php if (!empty($projectList)): ?>
                                                        <?php foreach ($projectList as $dataVal): ?>
                                                            <option value="<?php echo $dataVal->project_id; ?>">
                                                                <?php echo $dataVal->project_title; ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="review-field mb-3">
                                            <div class="multiple-selection-dropdown">
                                                <label class="font-weight-bold">Fund Type</label>
                                                <select class="form-control fund_type_select" id="filter_fund_type" name="filter_fund_type[]" multiple>
                                                    <?php if (!empty($fund_type)): ?>
                                                        <?php foreach ($fund_type as $dataVal): ?>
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
                                                <label class="font-weight-bold">Mantri Parishad Approve</label>
                                                <select class="form-control mantri_parishad_select" id="filter_mantri_parishad" name="filter_mantri_parishad[]" multiple>
                                                    <option value="1">Yes</option>
                                                    <option value="2">Pending</option>
                                                    <option value="3">Not Required</option>

                                                </select>
                                            </div>
                                        </div>


                                        <div class="review-field btn-toolbar mt-4">
                                            <button type="button" id="btnSearch" class="btn btn-primary mr-2" onclick="ProjectPlanStatusAjax()">Search</button>
                                            <button type="button" id="btnReset" class="btn btn-secondary" onclick="resetFilters()">Reset</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="ProjectPlanStatusAjax"></div>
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

            ProjectPlanStatusAjax();
            var dropdownConfigs = {
                '#filter_district_id': 'Select District',
                '#filter_department_id': 'Select Department',
                '#filter_agency_id': 'Select Agency',
                '#agency_id_dept': 'Select Agency',
                '#filter_project_id': 'Select Project',
                '#filter_fund_type': 'Select Fund Type',
                '#filter_mantri_parishad': 'Select Mantri Parishad Approval Status',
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
            ProjectPlanStatusAjax();
        }

        function filterData() {
            return {
                filter_district_id: $('#filter_district_id').val(),
                filter_department_id: $('#filter_department_id').val(),
                filter_agency_id: $('#filter_agency_id').val(),
                filter_project_id: $('#filter_project_id').val(),
                filter_fund_type: $('#filter_fund_type').val(),
                filter_mantri_parishad: $('#filter_mantri_parishad').val()
            };
        }

        function ProjectPlanStatusAjax() {
            loader(1);
            const filters = filterData();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url('PMISReport/ProjectPlanStatus/ProjectPlanStatusAjax'); ?>",
                data: filters,
                success: function(response) {
                    console.log(response);
                    $('#ProjectPlanStatusAjax').html(response);
                    initDepartmentSectionTable()
                    loader(0);
                }
            })

        }

        function initDepartmentSectionTable() {
            var $table = $('#agency');

            // 1. Destroy existing instance safely
            if ($.fn.DataTable.isDataTable($table)) {
                $table.DataTable().destroy();
            }

            // 2. Initialize DataTables and save to a variable
            var table = $table.DataTable({
                pageLength: 25,
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "All"]
                ],
                scrollY: 'calc(100vh - 240px)',
                scrollX: true,
                scrollCollapse: true,
                fixedColumns: {
                    left: 5
                },
                fixedHeader: {
                    header: true,
                    headerOffset: 0
                },
                dom: 'Blfrtip',
                buttons: [{
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel"></i> Export to Excel',
                    title: 'Project Plan Status Report',
                    exportOptions: {
                        columns: ':visible'
                    }
                }],


                initComplete: function() {
                    var api = this.api();
                    setTimeout(function() {
                        api.columns.adjust().fixedColumns().relayout();
                    }, 100);
                }
            });


            setTimeout(function() {
                table.columns.adjust().fixedColumns().relayout();
            }, 250);
        }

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


        function exportPDF() {
            loader(1);
            const filters = filterData();

            // 1. Create a hidden form
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = "<?php echo base_url('PMISReport/ProjectPlanStatus/exportPDFprojectPlanStatus'); ?>";
            form.target = '_blank'; // Optional: opens download in a new tab/window

            // 2. Append your filters as hidden inputs
            for (const key in filters) {
                if (filters.hasOwnProperty(key)) {
                    const hiddenField = document.createElement('input');
                    hiddenField.type = 'hidden';
                    hiddenField.name = key;
                    hiddenField.value = filters[key];
                    form.appendChild(hiddenField);
                }
            }

            // 3. Submit the form to trigger the download
            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);

            // 4. Turn off loader (Since page doesn't change, turn off after a brief delay)
            setTimeout(function() {
                loader(0);
                console.log("PDF download initiated successfully");
            }, 1000);
        }

        $(document).on("click", ".exportPDF", function() {
            exportPDF();
        });
    </script>


</body>

</html>