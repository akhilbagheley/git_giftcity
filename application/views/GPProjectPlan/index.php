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

    <style>
        .heatmap-wrap {
            overflow-x: auto;
            border: 1px solid #e4dfd0;
            border-radius: 8px;
        }

        .heatmap-table {
            border-collapse: collapse;
            font-size: 12px;
            white-space: nowrap;
        }

        .heatmap-table th,
        .heatmap-table td {
            border: 1px solid #f0ede3;
            padding: 0;
            text-align: center;
        }

        .heatmap-table thead th {
            position: sticky;
            top: 0;
            background: #16233d;
            color: #fff;
            font-weight: 500;
            font-size: 11px;
            padding: 8px 6px;
            z-index: 3;
        }

        .heatmap-row-label {
            position: sticky;
            left: 0;
            background: #fff;
            z-index: 2;
            text-align: left !important;
            padding: 6px 12px !important;
            font-weight: 500;
            min-width: 220px;
            max-width: 220px;
            overflow: hidden;
            text-overflow: ellipsis;
            border-right: 2px solid #e4dfd0 !important;
        }

        .heatmap-row-label.sub {
            padding-left: 28px !important;
            font-weight: 400;
            color: #64738c;
            font-size: 11.5px;
        }

        thead .heatmap-row-label {
            background: #16233d;
            color: #fff;
            z-index: 4;
        }

        .heatmap-cell {
            width: 42px;
            height: 34px;
            font-family: "IBM Plex Mono", monospace;
            font-size: 10.5px;
            font-weight: 600;
            cursor: default;
            transition: transform 0.1s ease;
            position: relative;
        }

        .heatmap-cell:hover {
            outline: 2px solid #16233d;
            outline-offset: -2px;
            z-index: 1;
            transform: scale(1.08);
        }

        .heatmap-cell[data-status="on_time"] {
            background: rgba(14, 124, 107, var(--opacity, 0.15));
            color: #0E7C6B;
        }

        .heatmap-cell[data-status="at_risk"] {
            background: rgba(201, 138, 46, var(--opacity, 0.15));
            color: #C98A2E;
        }

        .heatmap-cell[data-status="delayed"] {
            background: rgba(188, 71, 73, var(--opacity, 0.15));
            color: #BC4749;
        }

        .heatmap-cell[data-status="future"] {
            background: #f7f5ef;
            color: #b7b0a0;
        }

        .heatmap-cell[data-status="completed"] {
            background: rgba(46, 134, 171, 0.85);
            color: #fff;
        }

        .heatmap-legend {
            display: flex;
            gap: 18px;
            padding: 10px 14px;
            font-size: 12px;
            color: #64738c;
            align-items: center;
            flex-wrap: wrap;
        }

        .heatmap-legend .swatch {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 3px;
            margin-right: 5px;
            vertical-align: middle;
        }

        .heatmap-cell.overlap::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3px;
            background: #6E5AA0;
            /* purple = overlap marker, distinct from status colors */
        }

        .heatmap-cell.overlap::after {
            content: '';
            position: absolute;
            top: 2px;
            right: 2px;
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: #6E5AA0;
        }

        .heatmap-total-row td {
            position: sticky;
            bottom: 0;
            background: #16233d !important;
            color: #fff !important;
            font-weight: 700;
            border-top: 2px solid #0E7C6B;
            z-index: 2;
        }

        .heatmap-total-row .heatmap-row-label {
            background: #16233d !important;
            color: #fff !important;
            z-index: 4;
        }

        .heatmap-total-cell {
            background: rgba(14, 124, 107, var(--opacity, 0.3)) !important;
        }

        .heatmap-legend .overlap-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #6E5AA0;
            margin-right: 5px;
            vertical-align: middle;
        }

        .heatmap-cell {
            padding: 0 !important;
        }

        .heatmap-cell-split {
            display: flex;
            flex-direction: column;
            height: 100%;
            width: 100%;
        }

        .heatmap-cell-split .exp-half,
        .heatmap-cell-split .act-half {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9px;
            line-height: 1;
        }

        .heatmap-cell-split .exp-half {
            background: rgba(100, 115, 140, 0.12);
            /* neutral grey-blue for expected */
            color: #64738c;
            border-bottom: 1px solid rgba(255, 255, 255, 0.6);
        }

        .heatmap-cell-split .act-half {
            /* background/color set inline per-cell based on status */
        }

        .heatmap-total-row .exp-half {
            background: rgba(255, 255, 255, 0.15);
            color: #cdd6e6;
        }

        .heatmap-total-row .act-half {
            color: #fff;
        }

        .heatmap-legend .half-swatch {
            display: inline-flex;
            flex-direction: column;
            width: 14px;
            height: 14px;
            border-radius: 2px;
            overflow: hidden;
            margin-right: 5px;
            vertical-align: middle;
        }

        .heatmap-legend .half-swatch span {
            flex: 1;
        }
    </style>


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
                                    <div class="">

                                        <div class="review-field">
                                            <div class="multiple-selection-dropdown">
                                                <label class="font-weight-bold">Projects</label>
                                                <select name="filter_project_id" class="form-control project_select" id="filter_project_id">
                                                    <option value="" selected>Select Project</option>
                                                    <?php if (!empty($projectList)): ?>
                                                        <?php foreach ($projectList as $dataVal): ?>
                                                            <option value="<?php echo $dataVal->project_id; ?>"
                                                                data-project_title="<?php echo $dataVal->project_title; ?>">
                                                                <?php echo $dataVal->project_title; ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="review-field btn-toolbar mt-4">
                                            <button type="button" id="btnSearch" class="btn btn-primary mr-2" onclick="projectPlanAjax()">Search</button>
                                            <button type="button" id="btnReset" class="btn btn-secondary" onclick="resetFilters()">Reset</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="projectPlanAjax">
            </div>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
    <!-- <script src="<?= "" // base_url('new_assets/js/bootstrap-multiselect.js');
                        ?>"></script>  -->
    <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/buttons.print.min.js'); ?>"></script>


    <script>
        $(document).ready(function() {

            // projectPlanAjax();
            var dropdownConfigs = {
                '#filter_project_id': 'Select Project',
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
                    width: 1000,
                    nonSelectedText: placeholder,
                    buttonText: function(options, select) {
                        if (options.length === 2) {
                            return placeholder;
                        }
                        // Always show count for compact display
                        return options.length + ' selected';
                    }
                });

            });

        });

        // $(document).on('click', '.task-header', function() {

        //     const target = $('#' + $(this).data('target'));

        //     target.slideToggle(200);

        //     $(this).find('.toggle-icon').text(
        //         target.is(':visible') ? '+' : '-'
        //     );

        // });

        function filter() {
            const selectedRadio = $('input[name="switchGroup1"]:checked');
            return {
                project_id: $('#filter_project_id').val(),
                project_title: $('#filter_project_id').find('option:selected').data('project_title'),
                graph_type: $('#graph_type').val(),
                grapht_timeline: selectedRadio.val()
            };
        }

        function projectPlanAjax() {
            // capture current state BEFORE the DOM gets wiped out
            const filterData = filter();

            $.ajax({
                url: "<?= base_url('GPProjectPlan/projectPlanAjax'); ?>",
                type: "POST",
                data: filterData,
                success: function(response) {
                    $('#projectPlanAjax').html(response);

                    // re-apply the same state onto the freshly rendered controls
                    $('#graph_type').val(filterData.graph_type);
                    $('input[name="switchGroup1"][value="' + filterData.grapht_timeline + '"]')
                        .prop('checked', true);
                }
            });
        }

        // use event delegation since #graph_type / switchGroup1 get replaced every time
        // $(document).on('change', '#graph_type, input[name="switchGroup1"]', projectPlanAjax);
    </script>


</body>

</html>