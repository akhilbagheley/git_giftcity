<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" /> -->
    <link rel="stylesheet" href="<?= base_url('assets/public/css/owl.carousel.min.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/owl.theme.default.min.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/jquery.fancybox.min.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/style-new.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/newDash.css'); ?>" />
    <!-- <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css" /> -->
    <link rel="stylesheet" href="<?= base_url('assets/public/css/jquery-ui.css'); ?>" />
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" /> -->
    <link rel="stylesheet" href="<?= base_url('assets/public/css/dashboard-new.css'); ?>" />
    <!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/css/select2.min.css" rel="stylesheet" /> -->
    <!-- <link rel="stylesheet" href="<//?= base_url('assets/public/css/project.css'); ?>" /> -->
    <!--  -->
    <?php $this->load->view('common/dashhead'); ?>
    <!-- DataTables CSS -->
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <!-- Lightbox2 -->
<link href="<?= base_url('new_assets/css/lightbox.min.css'); ?>" rel="stylesheet" /> 
    <style>
        .disabledashboard {
            pointer-events: none;
            opacity: 0.8;
        } 
    </style>

</head>

<body>
    <?php $this->load->view('common/dashheader'); ?>
    <div class="page-header-view py-2 mb-3">
        <div class="container-fluid">
            <div class="page-top-title page-header m-0">
                <h2>Project in a Page(PIP)</h2>
                <div class="header-btn btn-toolbar d-none">
                    <a href="javascript:void(0);" onclick="exportPdf()" class="btn btn-warning"><i class=" fa fa-file-pdf"></i>Export PDF</a>
                    <a href="javascript:void(0);" class="btn btn-secondary"><i class="fas fa-arrow-left"></i>Back</a>
                    <a href="javascript:void(0);" class="btn btn-success"><i class="fas fa-pencil-alt"></i>Edit</a>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="main-body-content"> 
            <div class="card shadow-none rounded-4 simastha-card">
                <div class="card-body p-2">
                    <div class="accordion filter-accordian dark-accordian-title" id="accordionSidebarCount">
                        <a class="accordian-btn collapsed" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseFilterCount"
                            aria-expanded="false" aria-controls="collapseFilterCount">
                            <i class="fas fa-search"></i>
                            <span>Search</span>
                        </a>
                        <div id="collapseFilterCount" class="collapse" aria-labelledby="headingFilterCount"
                            data-parent="#accordionSidebarCount">
                            <div class="filter-accordian-content">
                                <div class="counter-dashboard-card form-layout form-group-label">
                                    <div class="row">
                                        <div class="col-lg-12 col-sm-12 col-12">
                                            <div class="form-group">
                                                <label for="department_id">Department</label>
                                                <?php $dpt_id = @$this->input->get('department_id'); ?>
                                                <div class="multiple-selection-dropdown">
                                                    <select class="form-control department_select" id="department_id"
                                                        name="department_id[]" multiple="multiple">
                                                        <option value="0">All Department</option>
                                                        <?php if (!empty($department_list)) {
                                                            foreach ($department_list as $dptVal) { ?>
                                                                <option value="<?php echo $dptVal->agency_id; ?>"
                                                                    <?php if ($dptVal->agency_id == $dpt_id) {
                                                                        echo '';
                                                                    } ?>>
                                                                    <?php echo $dptVal->agency_name; ?></option>
                                                        <?php }
                                                        } ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- ./col -->
                                        <div class="col-lg-3 col-sm-4 col-12">
                                            <div class="form-group">
                                                <label for="is_critical">Critical</label>
                                                <select name="is_critical" id="is_critical" class="form-control">
                                                    <option value="" selected>Select Critical</option>
                                                    <option value="1">Yes</option>
                                                    <option value="0">No</option>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- ./col -->
                                        <div class="col-lg-3 col-sm-4 col-12">
                                            <div class="form-group">
                                                <label for="project_id">Project</label>
                                                <?php $pro_id = @$this->input->get('pro_id'); ?>
                                                <select class="form-control" name="project_id" id="project_id">
                                                    <option value="" data-id="<?= encrypt('0') ?>">All Projects</option>
                                                    <?php
                                                    if (!empty($project_list)) {
                                                        foreach ($project_list as $proVal) {
                                                            if ($proVal->project_status != 1) {
                                                                continue;
                                                            } ?>
                                                            <option value="<?= $proVal->project_id; ?>" data-id="<?= encrypt($proVal->project_id) ?>"
                                                                <?php if ($proVal->project_id == $pro_id) {
                                                                    echo 'selected';
                                                                } ?>><?= $proVal->project_title; ?></option>
                                                    <?php }
                                                    } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- ./col -->
                                        <div class="col-lg-3 col-sm-4 col-12">
                                            <div class="form-group">
                                                <label for="project_cate_id">Project Category</label>
                                                <?php $cate_id = @$this->input->get('project_category_id'); ?>
                                                <select name="project_category_id" id="project_category_id" class="form-control">
                                                    <option value="" data-id="<?= encrypt('0') ?>">All Category</option>
                                                    <?php
                                                    if (!empty($CategoryListArr)) {
                                                        foreach ($CategoryListArr as $cateVal) { ?>
                                                            <option value="<?= $cateVal->project_category_id; ?>"
                                                                data-id="<?= encrypt($cateVal->project_category_id) ?>"
                                                                <?php if ($cateVal->project_category_id == $cate_id) {
                                                                    echo 'selected';
                                                                } ?>>
                                                                <?= $cateVal->category_name; ?></option>
                                                    <?php }
                                                    } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- ./col -->
                                        <div class="col-lg-3 col-sm-4 col-12">
                                            <div class="form-group">
                                                <label for="start_date">Start Date</label>
                                                <div class="input-daterange input-group" data-provide="datepicker">
                                                    <input type="text" class="form-control text-left" id="start_date" value="" placeholder="Select Start Date">
                                                    <i class="fa fa-calendar-alt"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- ./col -->
                                        <div class="col-lg-3 col-sm-4 col-12">
                                            <div class="form-group">
                                                <label for="end_date">End Date</label>
                                                <div class="input-daterange input-group form-group mb-0" data-provide="datepicker">
                                                    <input type="text" class="form-control text-left" id="end_date" value="" placeholder="Select Completion Date">
                                                    <i class="fa fa-calendar-alt"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- ./col -->
                                        <div class="col-lg-3 col-sm-4 col-12">
                                            <div class="form-group btn-toolbar filter-form-btn">
                                                <!-- <button type="button" class="btn btn-primary">Search</button> -->
                                                <button type="button" onclick="location.reload();" class="btn btn-secondary">Clear</button>
                                            </div>
                                        </div>
                                        <!-- ./col -->
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ./filter -->
            <!--for project filter select display this whole section -->
            <section class="sectionWithGraph pip-view-area" id="project_section" style="display:none;">
                <div id="projectPhysicalProgressFilterB" style="display: none;"></div>
                <div id="projectPhysicalProgressFilter" style="display: none;"></div>
                <div id="projectActivityImageDocVideo" style="display: none;">
                </div>

                <!-- for page load and department selectoin and all projects-->
                <div id="projectPhysicalProgressC">

                </div>
                <!-- end for page load and department selectoin -->
            </section>
            <!--end for project filter select display this whole section -->
                <div class="row" id="All-projectPhysicalProgressC">
                    <div class="col-xl-12">
                        <div class="card-box mb-4">
                            <div class="card-box-header">
                                <h4 class="text-uppercase">Project Plan Timeline</h4>
                            </div>
                            <div class="card-box-content" id="projectListGraph">
                                <div class="text-center">
                                    <span class="note-title" style="font-weight: 500"><small>Click on individual Project timeline to view the task & activity progress</small></span>
                                </div>
                                <figure class="highcharts-figure">
                                    <div id="projectPhysicalProgress" class="chart-container"></div>
                                    <div id="projectPhysicalProgressDep"></div>
                                </figure>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="details-card-view graph-view-card">
                    <div class="card simastha-card-light mb-3" id="visualization">
                        <div class="card-header">
                            <h2 class="card-title">Visualizations</h2>
                        </div>
                        <div class="card-body pb-3 pt-2">
                            <div class="row mb-2">
                                <div class="col-xl-4" style="display: none">
                                    <div class="card border">
                                        <div class="card-body">
                                            <figure class="highcharts-figure">
                                                <div id="demo-pie1" class="chart-container"></div>
                                            </figure>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4">
                                    <div class="card border">
                                        <div class="card-body">
                                            <figure class="highcharts-figure">
                                                <div id="demo-pie" class="chart-container"></div>
                                            </figure>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 ">
                                    <div class="card border">
                                        <div class="card-body">
                                            <figure class="highcharts-figure">
                                                <div id="demo-pie3" class="chart-container"></div>
                                            </figure>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4">
                                    <div class="card border">
                                        <div class="card-body">
                                            <figure class="highcharts-figure">
                                                <div id="demo-pie2" class="chart-container"></div>
                                            </figure>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-12" style="display: none">
                                    <div class="card border">
                                        <div class="card-body">
                                            <figure class="highcharts-figure">
                                                <div id="container-speed" class="chart-container"></div>
                                            </figure>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="grid-container grid-container--fit">

                                <div class="grid-element areaForAqiManpowerDiv" style="display:none;padding-left: 0px;padding-right: 15px;">

                                    <div class="card heightSetMan border">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <h3 class="Manpower">Actual Progress Vs. Required Progress</h3>
                                                </div>
                                            </div>
                                            <figure class="highcharts-figure">
                                                <div id="chart_3" style="height:461px ;"></div>
                                            </figure>
                                        </div>
                                    </div>
                                </div>

                                <div class="grid-element" style="display:block;">
                                    <div class="card heightSetMan border">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <h3 class="Manpower">Activity Status</h3>
                                                </div>
                                            </div>
                                            <figure class="highcharts-figure">
                                                <div id="heat_chart" style="height:461px ;"></div>
                                            </figure>
                                        </div>
                                    </div>
                                </div>

                                <div class="grid-element" style="padding-left: 16px; padding-right: 0px;">
                                    <div class="card heightSetMan border">
                                        <div class="card-body">
                                            <div class="row text-center" style="margin: 0px;">
                                                <div class="col-md-12" style="padding: 0px;">
                                                    <h4 class="Manpower" id="header-activity-status">Activity Status (<?= @$activityStatusData['schedule_started']['total_activity']; ?>)
                                                    </h4>
                                                </div>
                                                <div class="input-group mb-3 input-group-sm activitiesSchedules">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">Activities scheduled to be</span>
                                                    </div>
                                                    <select onchange="refreshActivityStatusChart()" id="activity_status_progress_type" class="form-control form-control-sm">
                                                        <option value="started" selected="selected">Started</option>
                                                        <option value="completed">Completed</option>
                                                    </select>
                                                    <div class="input-group-append">
                                                        <span class="input-group-text">in last</span>
                                                    </div>
                                                    <input onchange="getActivityStatusData()" id="activity_status_days" type="number" value="7" step="1" min="1" class="form-control">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text">days</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <figure class="highcharts-figure">
                                                <div id="activity-status-chart"></div>
                                            </figure>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-md-6 areaForAqiManpowerDiv" style="display:none;">
                                    <div class="card heightSetMan border" style="display:none;">
                                        <div class="card-body">
                                            <div id="physical_box" class="container tab-pane active">
                                                <div class="physical_financial text-center pb-4">
                                                    <h3 class="Manpower">Gap in Physical and Financial Progress</h3>
                                                    <figure class="highcharts-figure  mb-0" id="#">
                                                        <div id="physical_gap"></div>
                                                    </figure>
                                                    <span class="no_activities"><span style="height:10px;width:10px;background:#7cb5ec;display:inline-block;border-radius:10px;"></span> <b>No. of Activities</b></span>
                                                </div>
                                            </div>

                                            <div id="financial_box" class="container tab-pane fade">
                                                <div class="physical_financial text-center pb-4">
                                                    <h3 class="Manpower ">Gap in Financial Progress</h3>
                                                    <figure class="highcharts-figure mb-0" id="#">
                                                        <div id="financial_gap"></div>
                                                    </figure>
                                                    <span class="no_activities"><span style="height:10px;width:10px;background:#7cb5ec;display:inline-block;border-radius:10px;"></span> <b>No. of Activities</b></span>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 areaForAqiManpowerDiv" style="display:none;">
                                    <div class="card border" style="display:none;">
                                        <div class="card-body">
                                            <div class="row text-center">
                                                <div class="text-center">
                                                    <h3 class="Manpower">Manpower Details</h3>
                                                </div>
                                                <div class="col-md-12 mt-2">
                                                    <button type="button" class="btn btn-primary on_site skilledClickedForGraph btn_re manPowerActive" data-skilltype="oniste">Onsite-Offsite</button>
                                                    <button type="button" class="btn btn-primary on_site skilledClickedForGraph btn_re" data-skilltype="Skilled">Skilled-Unskilled-Technical</button>
                                                </div>
                                            </div>
                                            <figure class="highcharts-figure">
                                                <div id="chart_1"></div>
                                            </figure>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 areaForAqiManpowerDiv" style="display:none;">
                                    <div class="card border" style="display:none;">
                                        <div class="card-body">
                                            <figure class="highcharts-figure">
                                                <div id="chart_2" style="height: 470px;"></div>
                                            </figure>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </div>
 



    <?php $this->load->view('common/dashfooter'); ?>
    <?php $this->load->view('common/dashfoot'); ?>
    <!-- DataTables JS --> 
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script> 
    <script src="<?= base_url('new_assets/js/lightbox.min.js'); ?>"></script> 

    <script>
        function getDefaultDataTableConfig() {
            return {
                paging: true,
                pagingType: "simple_numbers",
                searching: false,
                destroy: true,
                ordering: true,
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50],
                order: [
                    [0, 'asc']
                ]
            };
        }

        $(document).ready(function() {

            // let htmlReporting = getDashboardReportingDetailsOnPageLoad();
            $('#start_date, #end_date').datepicker({
                startDate: new Date()
            });

            const urlParams = new URLSearchParams(window.location.search);
            const projectId = urlParams.get('project_id');

            if (projectId) {
                const projectOption = $("#project_id option[value='" + projectId + "']");

                if (projectOption.length) {
                    $("#project_id").val(projectId).trigger('change');
                } else {
                    console.log("Project ID not found in dropdown options.");
                }
            }
        });
    </script>
    <?php

    // $data['totalTask'] = $this->CustomMdl->getTasksList();	
    // $data['not_startedTask'] = $this->CustomMdl->getTasksList('not_started');	
    // $data['on_timeTask'] = $this->CustomMdl->getTasksList('on_time');	
    // $data['completedTask'] = $this->CustomMdl->getTasksList('completed');	
    // $data['delayedTask'] = $this->CustomMdl->getTasksList('delayed');

    $totalTask = count($totalTask);
    $not_startedTask = count($not_startedTask);
    $on_timeTask = count($on_timeTask);
    $completedTask = count($completedTask);
    //$on_timeTask = ($on_timeTask-$completedTask);
    $delayedTask = count($delayedTask);
    $delayedCritical = count($delayedCritical);
    $baseUrl = base_url('dashboard/projectreportingtimeline/');
    $graphData = array();


    ## push not started task data
    $percentage_Completed = ($totalTask) ? round(($not_startedTask / $totalTask) * 100) : 0;
    $name = 'Not Started ' . $not_startedTask;
    $total = $not_startedTask;
    $completed = array(
        'name' => $name,
        'value' => $total,
        'total1' => $totalTask,
        'y' => $percentage_Completed,
        'url' => $baseUrl . 'notstart',
        'total_records' => "<b>Total not started task: " . $total . "</b>",
        'color' => "#a7a7a7"
    );
    array_push($graphData, $completed);

    ## push ontime task data
    $percentage_Completed = ($totalTask) ? round(($on_timeTask / $totalTask) * 100) : 0;
    $name = 'On Time Task ' . $on_timeTask;
    $total = $on_timeTask;
    $completed = array(
        'name' => $name,
        'value' => $total,
        'total1' => $totalTask,
        'y' => $percentage_Completed,
        'url' => $baseUrl . 'ontime',
        'total_records' => "<b>Total on time task: " . $total . "</b>",
        'color' => "#546de4"
    );
    array_push($graphData, $completed);


    ## push delayed tasks data
    $percentage_Completed = ($totalTask) ? round(($delayedTask / $totalTask) * 100) : 0;
    $name = 'Delayed Task ' . $delayedTask;
    $total = $delayedTask;
    $delayed = array(
        'name' => $name,
        'value' => $total,
        'total1' => $totalTask,
        'y' => $percentage_Completed,
        'url' => $baseUrl . 'delayed',
        'total_records' => "<b>Total delayed : " . $total . "</b>",
        'color' => "#fa6f57"
    );
    array_push($graphData, $delayed);

    ## push Completed task data
    $percentage_Completed = ($totalTask) ? round(($completedTask / $totalTask) * 100) : 0;
    $name = 'Completed Tasks ' . $completedTask;
    $total = $completedTask;
    $completed = array(
        'name' => $name,
        'value' => $total,
        'total1' => $totalTask,
        'y' => $percentage_Completed,
        'url' => $baseUrl . 'completed',
        'total_records' => "<b>Total completed : " . $total . "</b>",
        'color' => "#8eb15a"
    );

    array_push($graphData, $completed);
    ## CRITICAL DELAYED

    $graphRecords = json_encode($graphData);
    //Activity Status Chart Data 2022-08-27
    $activityStatusChartData = json_encode(@$activityStatusData);
    ?>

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

    <script src="<?= base_url('assets/public/js/owl.carousel.min.js') ?>"></script>
    <script src="<?= base_url('assets/public/js/jquery.fancybox.min.js') ?>"></script>
    <script src="<?= base_url('assets/public/js/highchart-custom-event.js') ?>"></script>
    <script src="<?= base_url('assets/public/js/TweenMax.min.js') ?>"></script>
    <!--<script src="<?= base_url('assets/public/js/newDash.js') ?>"></script>-->
    <?php $this->load->view('common/departmentProgressJS'); ?>

    <?php //if($pro_id != '' && $dpt_id !=''){ 
    ?>
    <script>
        $('.department_select').on("select2:select", function(e) {
            const selectedId = e.params.data.id;
            if (selectedId == 0) {
                $('.department_select > option').prop('selected', true);
            } else {
                $('.department_select > option[value="0"]').prop('selected', false);
            }
            // $('.department_select').trigger("change");
        });
        $('.department_select').on("select2:unselect", function(e) {
            const selectedId = e.params.data.id;
            if (selectedId == 0) {
                $('.department_select > option').prop('selected', false);
            } else {
                $('.department_select > option[value="0"]').prop('selected', false);
            }
            // $('.department_select').trigger("change");
        });


        $(document).ready(function() {

            $('.department_select').select2({
                allowClear: true,
                selectOnClose: false,
                search: false,
                placeholder: "All Department",
            });





            $('.department_select > option').prop('selected', 'selected').trigger("change");
            //     allowClear: true,
            //     selectOnClose: false,
            //     placeholder: "All Department",
            //     minimumResultsForSearch: Infinity // disables search
            // }).val('0').trigger('change'); // sets default to 0

            setTimeout(function() {
                loadAjaxData();
            }, 100);
        });
    </script>
    <?php //}
    ?>

    <script type="text/javascript">
        $(".funding").owlCarousel({
            loop: true,
            margin: 10,
            nav: true,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2
                },
                1000: {
                    items: 3
                }
            }
        });



        Highcharts.AST.allowedAttributes.push('data-id');
        Highcharts.AST.allowedAttributes.push('data-type');
        Highcharts.AST.allowedAttributes.push('title');

        $(document).on('change', '.kpi-block-select', function() {
            var thisEle = $(this);
            var index = $(this).attr('data-id');
            var project_id = $('#project_id').val();
            var days = $(this).val();
            loader(1);
            $.ajax({
                type: 'post',
                data: {
                    type: index,
                    project_id: project_id,
                    daysBefore: days
                },
                dataType: 'json',
                url: '<?= base_url('Dashboard/changeKpi'); ?>'
            }).done(function(data) {
                if (index == '1') {
                    thisEle.parents('.col_fourth').find('a').attr('href', data.link);
                    thisEle.parents('.col_fourth').find('.count-title').text(data
                        .activity_started_in_last_n_days);
                }
                if (index == '2') {
                    thisEle.parents('.col_fourth').find('a').attr('href', data.link);
                    thisEle.parents('.col_fourth').find('.count-title').text(data
                        .activity_scheduled_but_not_started_in_last_n_days);
                }
                if (index == '3') {
                    thisEle.parents('.col_fourth').find('a').attr('href', data.link);
                    thisEle.parents('.col_fourth').find('.count-title').text(data
                        .activity_delayed_by_n_days);
                }
                if (index == '4') {
                    thisEle.parents('.col_fourth').find('a').attr('href', data.link);
                    thisEle.parents('.col_fourth').find('.count-title').text(data
                        .activity_delayed_to_ontime_n_days);
                }
                if (index == '5') {
                    thisEle.parents('.col_fourth').find('a').attr('href', data.link);
                    thisEle.parents('.col_fourth').find('.count-title').text(data
                        .activity_ontime_to_delayed_n_days);
                }
                if (index == '6') {
                    thisEle.parents('.col_fourth').find('a').attr('href', data.link);
                    thisEle.parents('.col_fourth').find('.count-title').text(data
                        .change_request_in_last_n_days);
                }

            })
            $(document).on('click', '.card-accordian', function() {
                $('.card-accordian').find('.collapse').removeClass('show');
                $(this).find('.collapse').toggleClass("show");;
            })
            $(document).on('click', '.close', function() {
                $('.remarksModel').modal('hide');
            })
            $(document).on('click', '.openRemarksModelBtn', function(e) {
                e.preventDefault();
                var type = $(this).attr('data-type');
                var id = $(this).attr('data-id');
                openRemarksModel(type, id);
            });
            $(document).on('click', '.loadActualVsRequiredBtn', function(e) {
                e.preventDefault();
                var id = $(this).attr('data-id');
                loadActualVsRequired(id);
            });

            function openRemarksModel(type, id) {
                loader(1);
                $.ajax({
                    type: 'post',
                    data: {
                        type: type,
                        id: id
                    },
                    dataType: 'json',
                    url: '<?= base_url('Dashboard/openRemarksModel'); ?>'
                }).done(function(data) {
                    $('.remarksModel').html(data.html);
                    $('.remarksModel').modal('show');
                    loader(0);
                });

            }
        });
    </script>
    <script>
        $('.owl-carousel').owlCarousel({
            center: false,
            loop: false,
            margin: 10,
            responsiveClass: true,
            autoplay: false,
            autoplayHoverPause: true,
            responsive: {
                0: {
                    items: 1,
                    nav: true
                },
                600: {
                    items: 3,
                    nav: false
                },
                1000: {
                    items: 5,
                    nav: true,

                }
            }
        });
        $('.owl-item.active').eq(2).addClass('center');
        $('.owl-item.active.center').prev('.owl-item').addClass('owl-prev-item');
        $('.owl-item.active.center').next('.owl-item').addClass('owl-next-item');
        $(".owl-prev").html('<i class=" btn btn-primary fa fa-chevron-left"></i>');
        $(".owl-next").html('<i class=" btn btn-primary fa fa-chevron-right"></i>');

        $(".fancybox").fancybox({
            aspectRatio: true,
            'type': 'image',
            buttons: [
                "slideShow",
                "thumbs",
                "zoom",
                "fullScreen",
                "close"
            ],
            afterShow: function() {
                var imageWidth = $(".fancybox-slide--current .fancybox-content").width();
                $(".fancybox-caption__body").css("width", imageWidth);
            }
        });
        $(".videogallery").fancybox({


            aspectRatio: true,
            buttons: [


                "close"
            ],
            afterShow: function() {
                var imageWidth = $(".fancybox-content").width();
                $(".fancybox-caption__body").css("width", imageWidth);
            }
        });
    </script>


    <script type='text/javascript'>
        $(window).on('load', function() {
            // Animate loader off screen
            if (localStorage.getItem('project_selected') == 0) {
                //$(".se-pre-con").fadeOut("slow");
            }

        });

        $(document).ready(function() {
            if (localStorage.getItem('project_selected') != 0) {
                //loadAjaxDataWindowLoad(localStorage.getItem('project_selected'));
                //$('#projectPhysicalProgressC').css('display', 'none');
            }
            $('.navbar-nav a').click(function() {
                //localStorage.setItem('project_selected', 0);
            });
        });

        Highcharts.setOptions({
            chart: {
                style: {
                    fontFamily: 'Poppins, sans-serif'
                }
            }
        });


        /***********************  PIE CHART  Dynamic value set here *********************/

        function setCriticalDepartment() {
            var project_id = $("#project_id option:selected").val();

            $.ajax({
                type: "POST",
                url: "<?php echo base_url('Dashboard/getCriticalDepartment'); ?>",
                data: {
                    project_id: project_id
                },
                success: function(response) {

                    let responseParse = JSON.parse(response);
                    $('#department_id').val(responseParse.data.department_id);
                    $('#is_critical').val(responseParse.data.is_critical);
                    $('#start_date').val(responseParse.data.project_start_date);
                    $('#end_date').val(responseParse.data.project_completion_date);
                    if (responseParse.data.htmlProjectListFilter != '') {
                        console.log(responseParse.data.htmlProjectListFilter);
                        $('#project_id').empty(); // Clear existing options
                        $('#project_id').append(responseParse.data.htmlProjectListFilter);
                    }
                }
            })
        }

        function loadAjaxData(dept = '') {

            loader(1);
            if (dept == '') {
                $('#is_critical').val('');
                $('#start_date').val('');
                $('#project_category_id').val('');
                $('#end_date').val('');
            }

            var department_id = $('#department_id').val();
            var project_id = $("#project_id option:selected").val();
            var is_critical = $("#is_critical option:selected").val();
            var project_category_id = $("#project_category_id option:selected").val();
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();

            // if(project_id == ''){
            //     alert(project_id);
            //     $('#projectPhysicalProgressFilterB').css('display', 'none');
            //     $('#projectPhysicalProgressFilter').css('display', 'none');
            //     $('#projectActivityImageDocVideo').css('display', 'none');
            //     $('#projectPhysicalProgressC').css('display', 'block');
            //     getDashboardReportingDetailsOnPageLoad();

            //     return false;
            // }

            // if(department_id=='' && project_id==''){
            // $('#project_section').css('display', 'none');
            // $('#department_section').css('display', 'block');
            // loader(0);
            // return false;
            // }else{
            // $('#department_section').css('display', 'none');
            // $('#project_section').css('display', 'block');
            // }
            $('#department_section').css('display', 'none');
            $('#project_section').css('display', 'block');

            $.ajax({
                type: 'post',
                data: {
                    department_id: department_id,
                    project_id: project_id,
                    project_category_id: project_category_id,
                    is_critical: is_critical,
                    start_date: start_date,
                    end_date: end_date,
                    action: 'dashboard'
                },
                dataType: 'json',
                url: '<?= base_url('Dashboard/DashboardReportingAjaxReqNew'); ?>'
            }).done(function(data) {
                loader(0);
                // console.log(data);
                // funding();
                if (project_id > 0) {
                    // $('#is_critical').css('pointer-events', 'none');
                    // $('#start_date').css('pointer-events', 'none');
                    // $('#end_date').css('pointer-events', 'none');
                    // $('#project_category_id').css('pointer-events', 'none');
                    $('#is_critical').addClass('disabledashboard');
                    $('#start_date').addClass('disabledashboard');
                    $('#end_date').addClass('disabledashboard');
                    $('#project_category_id').addClass('disabledashboard');
                }
                if (project_id) {
                    setCriticalDepartment();
                    // avlok

                    let htmlReporting = getDashboardReportingDetailsOnProjectIdBased(department_id, project_id, is_critical, start_date, end_date, project_category_id);
                    let htmlReportingDocImage = getDashboardReportingDetailsOnProjectDocImgIdBased(department_id, project_id, is_critical, start_date, end_date, project_category_id);
                    $('#projectPhysicalProgressC').css('display', 'none');
                    //localStorage.setItem('project_selected', project_id);
                    $('.project-title-text').html('<strong>Project Name:</strong> ' + $("#project_id option:selected").text());
                    $('#projectPhysicalProgressFilter').html(data.projectPhysicalProgressFilter);
                    projectPhysicalProgressFilterGraph();
                    $('#projectPhysicalProgressFilterB').css('display', 'block');
                    $('#projectPhysicalProgressFilter').css('display', 'block');
                    $('#projectActivityImageDocVideo').css('display', 'block');
                    $('#export-btn').css('display', 'block');
                    $('#All-projectPhysicalProgressC').css('display', 'none');
                    $('html, body').animate({
                        scrollTop: 0
                    }, 800);
                } else {

                    $('#All-projectPhysicalProgressC').css('display', 'block');
                    let htmlReporting = getDashboardReportingDetailsOnPageLoad(department_id, is_critical, start_date, end_date, project_category_id);
                    // $('#projectPhysicalProgressC').html(htmlReporting);
                    $('#projectPhysicalProgressC').css('display', 'block');
                    allProTimeLineGraph(data.projectPhysicalProgress); // add on 20-06-27
                    // console.log('hereeeeeeeeeeeeeeeeee');
                    // console.log(data.projectPhysicalProgress);

                    $('.project-title-text').html('');
                    //localStorage.setItem('project_selected', 0);
                    // $('#projectPhysicalProgressFilterB').css('display', 'none');
                    // $('#projectPhysicalProgressFilter').html('');
                    // $('#projectPhysicalProgressFilter').css('display', 'none');
                    // $('#projectActivityImageDocVideo').css('display', 'none');
                    // $('#export-btn').css('display', 'none');

                }
                // debugger;
                // console.log(data.activity_image_slider);

                //2022-08-26 ////////////////////
                activityStatusChartData = data.activityStatusData;
                refreshActivityStatusChart();
                heat_chart_dataByProject(department_id, is_critical, start_date, end_date, project_category_id);
                /// New Chart/////////
                // console.log("data chart :",data.chart);
                // financial_graph(data.chart.financial_graph);
                // tpi_graph(data.chart.tpi_graph);
                ////////////////////////////////////////////////
                $("#activity_status_days").val(7);
                /////////////////////////////////////
                callAqiManpoer();
                var owlLoopStatus = false;
                if (data.last_modified_activity_count > 5) {
                    owlLoopStatus = true;
                } else {
                    owlLoopStatus = false;
                }
                //console.log('3');
                $('#ActivityImageSlider').html(data.activity_image_slider);
                $('#ActivityVideoSlider').html(data.activity_video_slider);
                $('#kpi-block').html(data.kpi_block);
                // $(".videogallery").fancybox({
                //     aspectRatio: true,
                //     buttons: [
                //         "close"
                //     ],
                //     afterShow: function() {
                //         var imageWidth = $(".fancybox-content").width();
                //         $(".fancybox-caption__body").css("width", imageWidth);
                //     }
                // });
                // $('.owl-carousel').owlCarousel({
                //     center: false,
                //     loop: false,
                //     margin: 10,
                //     responsiveClass: true,
                //     autoplay: false,
                //     autoplayHoverPause: true,
                //     responsive: {
                //         0: {
                //             items: 1,
                //             nav: true
                //         },
                //         600: {
                //             items: 3,
                //             nav: false
                //         },
                //         1000: {
                //             items: 5,
                //             nav: true,

                //         }
                //     }
                // });

                // fancybox code
                // $(".fancybox").fancybox({
                //     aspectRatio: true,
                //     'type': 'image',
                //     buttons: [
                //         "slideShow",
                //         "thumbs",
                //         "zoom",
                //         "fullScreen",
                //         "close"
                //     ],
                //     afterShow: function() {
                //         var imageWidth = $(".fancybox-slide--current .fancybox-content").width();
                //         $(".fancybox-caption__body").css("width", imageWidth);
                //     }
                // });


                $(".owl-prev").html('<i class=" btn btn-primary fa fa-chevron-left"></i>');
                $(".owl-next").html('<i class=" btn btn-primary fa fa-chevron-right"></i>');

                $('#BoxTaskActivity').html(data.box_task_activity);
                loadPhysicalProgress(data.graphRecords, data.totalTask);


                loadModifiedProgress(data.lastModifiedInDays, data.total_activites);
                taskDelayed(data.delayedPro, data.total_delayedPro);

                $(".owl-prev").html('<i class=" btn btn-primary fa fa-chevron-left"></i>');
                $(".owl-next").html('<i class=" btn btn-primary fa fa-chevron-right"></i>');

            }).fail(function(jqXHR, textStatus, errorThrown) {
                // If fail
                loader(0);
                console.log(textStatus + ': ' + errorThrown);
            });
        }

        $(document).on('click', '.plan-complete', function() {
            $('#All-projectPhysicalProgressC').css('display', 'block');
        });
        $(document).on('click', '.plan-pending', function() {
            $('#All-projectPhysicalProgressC').css('display', 'none');
        });

        function loadAjaxDataWindowLoad(proVal = 0) {
            loader(1);
            var project_id = proVal;
            $('#project_id option:selected').attr("selected", null);
            $('#project_id option[value="' + proVal + '"]').attr("selected", "selected");
            $.ajax({
                type: 'post',
                data: {
                    project_id: project_id,
                    action: 'dashboard'
                },
                dataType: 'json',
                url: '<?= base_url('Dashboard/DashboardReportingAjaxReq'); ?>'
            }).done(function(data) {
                // If successful
                loader(0);
                if (project_id) {
                    $('#projectPhysicalProgressC').css('display', 'none');
                    $('#projectPhysicalProgressFilter').html(data.projectPhysicalProgressFilter);
                    projectPhysicalProgressFilterGraph();
                    localStorage.setItem('project_selected', project_id);
                    $('.project-title-text').html('<strong>Project Name:</strong> ' + $(
                        "#project_id option:selected").text());
                    $('#projectPhysicalProgressFilter').css('display', 'block')
                } else {
                    $('#projectPhysicalProgressC').css('display', 'block');
                    $('.project-title-text').html('');
                    localStorage.setItem('project_selected', 0);
                    $('#projectPhysicalProgressFilter').html("");
                    $('#projectPhysicalProgressFilter').css('display', 'none');
                }
                callAqiManpoer();
                // console.log(data);

                //2022-08-26 ////////////////////
                activityStatusChartData = data.activityStatusData;
                refreshActivityStatusChart();
                $("#activity_status_days").val(7);
                /////////////////////////////////////

                var owlLoopStatus = false;
                if (data.last_modified_activity_count > 5) {
                    owlLoopStatus = true;
                } else {
                    owlLoopStatus = false;
                }
                $('#ActivityImageSlider').html(data.activity_image_slider);
                $('#ActivityVideoSlider').html(data.activity_video_slider);
                $('#kpi-block').html(data.kpi_block);
                $(".videogallery").fancybox({
                    aspectRatio: true,
                    buttons: [

                        "close"
                    ],
                    afterShow: function() {
                        var imageWidth = $(".fancybox-content").width();
                        $(".fancybox-caption__body").css("width", imageWidth);
                    }
                });
                $('.owl-carousel').owlCarousel({
                    center: false,
                    loop: false,
                    margin: 10,
                    responsiveClass: true,
                    autoplay: false,
                    autoplayHoverPause: true,
                    responsive: {
                        0: {
                            items: 1,
                            nav: true
                        },
                        600: {
                            items: 3,
                            nav: false
                        },
                        1000: {
                            items: 5,
                            nav: true,

                        }
                    }
                });

                // fancybox code

                $(".fancybox").fancybox({
                    aspectRatio: true,
                    'type': 'image',
                    buttons: [
                        "slideShow",
                        "thumbs",
                        "zoom",
                        "fullScreen",
                        "close"
                    ],
                    afterShow: function() {
                        var imageWidth = $(".fancybox-slide--current .fancybox-content").width();
                        $(".fancybox-caption__body").css("width", imageWidth);
                    }
                });

                $(".owl-prev").html('<i class=" btn btn-primary fa fa-chevron-left"></i>');
                $(".owl-next").html('<i class=" btn btn-primary fa fa-chevron-right"></i>');
                $('#BoxTaskActivity').html(data.box_task_activity);
                loadPhysicalProgress(data.graphRecords, data.totalTask);

                loadModifiedProgress(data.lastModifiedInDays, data.total_activites);
                taskDelayed(data.delayedPro, data.total_delayedPro);

            }).fail(function(jqXHR, textStatus, errorThrown) {
                // If fail
                loader(0);
                console.log(textStatus + ': ' + errorThrown);
            });
        }


        //2022-08-25
        function loadPhysicalProgress(graphRecords, totalTask) {
            Highcharts.chart('demo-pie', {
                plotOptions: {
                    series: {
                        cursor: 'pointer',
                        point: {
                            events: {
                                click: function() {
                                    var departmentId = $('#department-filter option:selected').val();
                                    if (departmentId) {
                                        var url = this.options.url;
                                        var department = encodeURI(departmentId);
                                        location.href = url + "&department=" + department;
                                    } else {
                                        location.href = this.options.url;
                                    }
                                    // location.href = "http://demopwc.in/centralvista/html/reporting.php";
                                }
                            }
                        }
                    }
                },
                series: [{
                    type: 'treemap',
                    showInLegend: true,
                    legendType: 'point',
                    layoutAlgorithm: 'squarified',
                    //data: <?= $graphRecords ?>,
                    data: graphRecords,
                    dataLabels: {
                        enabled: true,
                        distance: -55,
                        style: {
                            fontSize: 15
                        },
                        formatter: function() {
                            //return this.point.total1;
                            return this.point.name;
                        }
                    },
                }],
                credits: {
                    enabled: false
                },
                title: {
                    text: 'Task Progress Status (' + totalTask + ' Tasks)',
                    style: {
                        fontSize: 13,
                        fontWeight: '600'
                    },
                },
                tooltip: {
                    formatter: function() {
                        //var a = '<br/>';
                        var b = "<br/>";
                        /* $.each(this.point.departments,function(i,v){
                        	a = a + v.Group_Name+': '+v.total_number+'<br/>';       
                        	}) 
                        */
                        console.log(this.point.total1, this.point.overallAvg);
                        b = 'Total Tasks =' + this.point.total1 + '<br/>';
                        return ' ' + b +
                            this.point.total_records + '<br>';
                    }
                }
            });
        }
        //2022-08-25
        function loadModifiedProgress(graphRecords, totalTask) {
            Highcharts.chart('demo-pie2', {
                chart: {
                    type: 'pie',
                    options3d: {
                        enabled: true,
                        alpha: 45,
                        beta: 0
                    }
                },

                title: {
                    text: 'Activity Progress (Last Updated)',
                    style: {
                        fontSize: 15,
                        fontWeight: '600'
                    },
                },

                plotOptions: {
                    pie: {
                        allowPointSelect: true,
                        cursor: 'pointer',
                        depth: 35
                    },
                    series: {
                        cursor: 'pointer',
                        showInLegend: true,
                        dataLabels: {
                            enabled: true,
                            distance: -40,
                            style: {
                                fontSize: 15
                            },
                            formatter: function() {
                                //return this.point.total1;
                                return this.point.percentage.toFixed() + "%";
                            }
                        },
                        point: {
                            events: {
                                click: function() {
                                    location.href = this.options.url;
                                    // location.href = "http://demopwc.in/centralvista/html/reporting.php";
                                }
                            }
                        }
                    }
                },

                series: [{
                    name: 'Projects',
                    colorByPoint: true,
                    data: graphRecords
                }],
                credits: {
                    enabled: false
                },
                tooltip: {
                    formatter: function() {
                        // console.log(this.point);
                        return "<b>Total Activities: </b>" + this.point.total + "<br/><b>" + this.point.name +
                            ':</b> ' + this.point.y + ' Activities<br>';
                    }
                }
            });
        }
        //2022-08-25
        function taskDelayed(graphRecords, totalTask) {
            Highcharts.chart('demo-pie3', {
                chart: {
                    type: 'pie',
                    options3d: {
                        enabled: true,
                        alpha: 45
                    }
                },

                title: {
                    text: 'Task Delay In Days (' + totalTask + ')',
                    style: {
                        fontSize: 15,
                        fontWeight: '600'
                    },
                },

                plotOptions: {
                    pie: {
                        innerSize: 100,
                        depth: 45
                    },
                    series: {
                        cursor: 'pointer',
                        showInLegend: true,
                        dataLabels: {
                            enabled: true,
                            distance: -40,
                            style: {
                                fontSize: 15
                            },
                            formatter: function() {
                                //return this.point.total1;
                                return this.point.percentage.toFixed() + "%";
                            }
                        },
                        point: {
                            events: {
                                click: function() {
                                    location.href = this.options.url;
                                    // location.href = "http://demopwc.in/centralvista/html/reporting.php";
                                }
                            }
                        }
                    }
                },

                series: [{
                    name: 'Projects',
                    colorByPoint: true,
                    data: graphRecords
                }],
                credits: {
                    enabled: false
                },
                tooltip: {
                    formatter: function() {
                        // console.log(this.point);
                        //return "<b>Total Task: </b>"+this.point.total+"<br/><b>"+this.point.name + ':</b> '+this.point.y+' Delayed<br>';
                        return "" + this.point.name + ':</b> ' + this.point.y + ' <br>';
                    }
                }
            });
        }

        Highcharts.chart('container-speed', {
            chart: {
                type: 'column'
            },
            title: {
                text: 'Project Cost Utilization'
            },
            xAxis: {
                categories: ['Janpath', 'KG Marg', 'Africa Avenue', 'GPOA-2 KG Marg']
            },
            yAxis: {
                allowDecimals: false,
                min: 0,
                title: {
                    text: 'Project Cost (In Cr.)'
                }
            },
            tooltip: {
                formatter: function() {
                    return '<b>' + this.x + '</b><br/>' +
                        this.series.name + ': ' + this.y + '<br/>' + '';
                    //'Total: ' + this.point.stackTotal;
                }
            },
            plotOptions: {
                column: {
                    stacking: 'normal'
                }
            },
            series: [{
                name: 'Additional Budget',
                data: [0, 0, 0, 5],
                legendIndex: 3,
                stack: 'In Cr.',
                color: 'rgb(250, 111, 87)'
            }, {
                name: 'Budgeted Cost',
                data: [25, 30, 40, 15],
                legendIndex: 1,
                stack: 'In Cr.',
                color: 'rgb(84, 109, 228)'
            }, {
                name: 'Actual Expenditure',
                data: [15, 20, 28, 16],
                legendIndex: 2,
                stack: 'In Cr1.',
                color: 'rgb(142, 177, 90)'
            }, ]
        });
        var taskcount = <?php echo $totalTask; ?>;


        //2022-08-25
        Highcharts.chart('demo-pie', {
            plotOptions: {
                series: {
                    cursor: 'pointer',
                    point: {
                        events: {
                            click: function() {
                                var departmentId = $('#department-filter option:selected').val();
                                if (departmentId) {
                                    var url = this.options.url;
                                    var department = encodeURI(departmentId);
                                    location.href = url + "&department=" + department;
                                } else {
                                    location.href = this.options.url;
                                }
                            }
                        }
                    }
                }
            },
            series: [{

                type: 'treemap',
                showInLegend: true,
                legendType: 'point',
                layoutAlgorithm: 'squarified',
                data: <?= $graphRecords ?>,
                dataLabels: {
                    enabled: true,
                    distance: -55,
                    style: {
                        fontSize: 15
                    },
                    formatter: function() {
                        //return this.point.total1;
                        return this.point.name;
                    }
                },
            }],
            credits: {
                enabled: false
            },
            title: {
                text: 'Task Progress Status (<?php echo $totalTask; ?> Tasks)',
                style: {
                    fontSize: 18,
                    fontWeight: '600'
                },
            },

            tooltip: {
                formatter: function() {
                    //var a = '<br/>';
                    var b = "<br/>";
                    /* $.each(this.point.departments,function(i,v){
                    	a = a + v.Group_Name+': '+v.total_number+'<br/>';       
                    	}) 
                    */
                    // console.log(this.point.total1, this.point.overallAvg);
                    b = 'Total Tasks =' + this.point.total1 + '<br/>';
                    return ' ' + b +
                        this.point.total_records + '<br>';
                }
            }
        });

        //2022-08-25
        Highcharts.chart('demo-pie2', {
            chart: {
                type: 'pie',
                options3d: {
                    enabled: true,
                    alpha: 45,
                    beta: 0
                }

            },

            title: {
                text: 'Activity Progress (Last Updated)',
                style: {
                    fontSize: 18,
                    fontWeight: '600'
                },
            },

            plotOptions: {
                pie: {
                    allowPointSelect: true,
                    cursor: 'pointer',
                    depth: 35
                },
                series: {
                    cursor: 'pointer',
                    showInLegend: true,
                    dataLabels: {
                        enabled: true,
                        distance: -40,
                        style: {
                            fontSize: 15
                        },
                        formatter: function() {
                            //return this.point.total1;
                            return this.point.percentage.toFixed() + "%";
                        }
                    },
                    point: {
                        events: {
                            click: function() {
                                location.href = this.options.url;
                                // location.href = "http://demopwc.in/centralvista/html/reporting.php";
                            }
                        }
                    }
                }
            },

            series: [{
                name: 'Projects',
                colorByPoint: true,
                data: <?= json_encode($lastModifiedInDays) ?>
            }],
            credits: {
                enabled: false
            },
            tooltip: {
                formatter: function() {
                    // console.log(this.point);
                    return "<b>Total Activities: </b>" + this.point.total + "<br/><b>" + this.point.name +
                        ':</b> ' + this.point.y + ' Activities<br>';
                }
            }
        });

        //2022-08-25
        Highcharts.chart('demo-pie3', {
            chart: {
                type: 'pie',
                options3d: {
                    enabled: true,
                    alpha: 45
                }
            },

            title: {
                text: 'Task Delay In Days (<?= $total_delayedPro ?>)',
                style: {
                    fontSize: 18,
                    fontWeight: '600'
                },
            },

            plotOptions: {
                pie: {
                    innerSize: 100,
                    depth: 45
                },
                series: {
                    cursor: 'pointer',
                    showInLegend: true,
                    dataLabels: {
                        enabled: true,
                        distance: -40,
                        style: {
                            fontSize: 15
                        },
                        formatter: function() {
                            //return this.point.total1;
                            return this.point.percentage.toFixed() + "%";
                        }
                    },
                    point: {
                        events: {
                            click: function() {
                                location.href = this.options.url;
                                // location.href = "http://demopwc.in/centralvista/html/reporting.php";
                            }
                        }
                    }
                }
            },

            series: [{
                name: 'Projects',
                colorByPoint: true,
                data: <?= json_encode($delayedPro) ?>
            }],
            credits: {
                enabled: false
            },
            tooltip: {
                formatter: function() {
                    // console.log(this.point);
                    //return "<b>Total Task: </b>"+this.point.total+"<br/><b>"+this.point.name + ':</b> '+this.point.y+' Delayed<br>';
                    return "" + this.point.name + ':</b> ' + this.point.y + ' <br>';
                }
            }
        });


        //2022-08-26 Activities Status
        var activityStatusChartData = <?= $activityStatusChartData ?>;

        function openActivityStatusListing(category) {
            //let project_id = $("#project_id option:selected").val();
            let project_id = $("#project_id option:selected").attr('data-id');
            let status_type = $("#activity_status_progress_type").val();
            let days = $("#activity_status_days").val();
            // console.log(project_id, status_type, days, category);
            category = category.replaceAll(' ', '-');
            if (status_type == 'started') {
                window.open("<?= base_url() ?>dashboard/DashboardTasksActivityStartedListing/" + project_id + "/" + days +
                    "/" + category);
            } else if (status_type == 'completed') {
                window.open("<?= base_url() ?>dashboard/DashboardTasksActivityCompletedListing/" + project_id + "/" + days +
                    "/" + category);
            }
        }

        function refreshActivityStatusChart() {

            let status_type = $("#activity_status_progress_type").val();
            var categories;
            var data;
            if (status_type == 'started') {
                $("#header-activity-status").html("Activity Status (" + activityStatusChartData.schedule_started
                    .total_activity + ")");
                // console.log("Activity Status (" + activityStatusChartData.schedule_started.total_activity + ")");
                categories = ['Delayed', 'Ontime', 'Completed'];
                data = [activityStatusChartData.schedule_started.delayed, activityStatusChartData.schedule_started.ontime,
                    activityStatusChartData.schedule_started.completed
                ];
            } else if (status_type == 'completed') {
                $("#header-activity-status").html("Activity Status (" + activityStatusChartData.schedule_completed
                    .total_activity + ")");
                // console.log("Activity Status (" + activityStatusChartData.schedule_completed.total_activity + ")");
                //categories = [ 'Delayed Not Started', 'Delayed Started', 'Completed'];
                categories = ['Delayed Not Started', 'Delayed Started'];
                //data = [activityStatusChartData.schedule_completed.notstart, activityStatusChartData.schedule_completed.delayed, activityStatusChartData.schedule_completed.completed];
                data = [activityStatusChartData.schedule_completed.notstart, activityStatusChartData.schedule_completed
                    .delayed
                ];
            }
            // console.log(activityStatusChartData);
            Highcharts.chart('activity-status-chart', {
                chart: {
                    type: 'bar'
                },
                title: {
                    text: ''
                },
                xAxis: {
                    categories: categories,
                    title: {
                        text: null
                    }
                },
                yAxis: {
                    min: 0,
                    title: {
                        text: '',
                        align: 'high'
                    },
                    labels: {
                        overflow: 'justify'
                    }
                },
                tooltip: {
                    valueSuffix: ' activities'
                },
                plotOptions: {
                    bar: {
                        dataLabels: {
                            enabled: true
                        }
                    },
                    series: {
                        cursor: 'pointer',
                        point: {
                            events: {
                                click: function() {
                                    openActivityStatusListing(this.category);
                                    //location.href = "<?= base_url() ?>dashboard/DashboardTasksActivityStatusListing/YTNjN1gwdEduWVNzYnl5MnJBNm9Idz09/ZlRWK09vaUNaK2NsSVFMY3QvK1NDdz09";
                                    // location.href = "http://demopwc.in/centralvista/html/reporting.php";
                                }
                            }
                        }
                    }
                },

                credits: {
                    enabled: false
                },
                series: [{
                    name: 'Activity',
                    data: data,
                    color: '#fbef96'
                }]
            });

        }

        function getActivityStatusData() {
            let project_id = $("#project_id option:selected").val();
            let days = $("#activity_status_days").val();
            let department_id = $("#department_id").val();
            $.ajax({
                type: 'post',
                data: {
                    project_id: project_id,
                    days: days,
                    department_id: department_id,
                },
                dataType: 'json',
                url: '<?= base_url('Dashboard/DashboardReportingActivityAjaxReq'); ?>'
            }).done(function(data) {
                // If successful
                loader(0);
                activityStatusChartData = data;
                refreshActivityStatusChart();

            }).fail(function(jqXHR, textStatus, errorThrown) {
                // If fail
                loader(0);
                console.log(textStatus + ': ' + errorThrown);
            });

        }

        var historyData = {};
        var historyPath = {};
        var mainData = {};

        $(document).on('click', '.back', function() {
            // historyData.pop();
            // historyPath.pop();
            var referId = $(this).attr('data-referid');

            historyData[referId].pop();
            historyPath[referId].pop();

            // console.log(historyData[referId].length, 'TOTAL RECORDS ON BACK');
            if (historyData[referId].length) {
                console.log("MOVING TO", historyData[referId][historyData[referId].length - 1]);
                $('#path-'.referId).text(historyData[referId][historyData[referId].length - 1]);
                $('#path-'.referId).css('display', 'block');
                tasktimelinegraphfill(historyData[referId][historyData[referId].length - 1], referId);
                ////$('#reset').css('display', 'block');
                $('.' + referId).css('display', 'block');
            } else {
                console.log(mainData[referId]);
                $('#path-'.referId).text("");
                $('#path-'.referId).css('display', 'none');
                var data = {};
                data.graphDataTimeline = mainData[referId][0];
                data.type = "TASK";
                tasktimelinegraphfill(data, referId);

                $('.' + referId).css('display', 'none');
            }
        });

        function taskDrill(type, ids, id, ele = '') {
            $('.' + ele).css('display', 'block');

            // Initialize historyData[ele] and historyPath[ele] as arrays if undefined
            if (!historyData[ele]) {
                historyData[ele] = [];
            }
            if (!historyPath[ele]) {
                historyPath[ele] = [];
            }

            if (type == "subtask") {
                $.ajax({
                    type: 'post',
                    data: {
                        elementtype: type,
                        ids: ids,
                        id: id
                    },
                    dataType: 'json',
                    url: '<?= base_url('dashboard/dashboardTaskTimelineGraphDrill'); ?>'
                }).done(function(data) {
                    // If successful
                    console.log("timeline:->", data.task_timeline);
                    $('#path').text(data.path);
                    $('#path').css('display', 'block');
                    historyPath[ele].push(data.path);
                    tasktimelinegraphfill(data.task_timeline, ele);
                    historyData[ele].push(data.task_timeline);
                    // console.log(historyData.length, 'TOTAL RECORDS');
                    ////$('#reset').css('display', 'block');
                    $('.' + ele).css('display', 'block');
                }).fail(function(jqXHR, textStatus, errorThrown) {
                    // If fail
                    console.log(textStatus + ': ' + errorThrown);
                });
            } else {
                $.ajax({
                    type: 'post',
                    data: {
                        elementtype: type,
                        ids: ids,
                        id: id
                    },
                    dataType: 'json',
                    url: '<?= base_url('dashboard/dashboardTaskTimelineGraphDrill'); ?>'
                }).done(function(data) {
                    // If successful
                    // $('#path').text(data.path);
                    // $('#path').css('display', 'block');
                    console.log("timeline:->", data.task_timeline)
                    $('#path').text(data.path);
                    $('#path').css('display', 'block');
                    tasktimelinegraphfill(data.task_timeline, ele);
                    historyData[ele].push(data.task_timeline);
                    historyPath[ele].push(data.path);
                    ////$('#reset').css('display', 'block');
                    $('.' + ele).css('display', 'block');
                }).fail(function(jqXHR, textStatus, errorThrown) {
                    // If fail
                    console.log(textStatus + ': ' + errorThrown);
                });
            }
        }

        function loadActualVsRequired(project_id) {
            loader(1);
            $.ajax({
                type: 'post',
                data: {
                    project_id: project_id
                },
                dataType: 'json',
                url: '<?= base_url('dashboard/log_history_graph'); ?>'
            }).done(function(data) {
                console.log("Helloooo", data);
                loadActualVsRequiredGraph(data);
                loader(0);

            }).fail(function(jqXHR, textStatus, errorThrown) {
                // If fail
                loader(0);

                console.log(textStatus + ': ' + errorThrown);
            });


        }

        function loadActualVsRequiredGraph(data) {
            $('#title').text("Project: " + data.project_title);
            Highcharts.chart('loadActualVsRequiredGraph', {
                chart: {
                    type: 'areaspline'
                },
                title: {
                    text: 'Actual Progress Vs. Required Progress'
                },

                xAxis: {
                    categories: data.graphDates
                },
                yAxis: {
                    title: {
                        text: 'Progress (in %)'
                    }
                },
                tooltip: {
                    shared: true,
                    valueSuffix: ' %'
                },
                credits: {
                    enabled: false
                },
                plotOptions: {
                    areaspline: {
                        fillOpacity: 0.5
                    }
                },
                series: data.graphData
            });
            $('#loadActualVsRequiredGraphModal').modal('show');
        }



        $(".fancybox").fancybox({


            aspectRatio: true,
            'type': 'image',
            buttons: [
                "slideShow",
                "thumbs",
                "zoom",
                "fullScreen",
                "close"
            ],
            afterShow: function() {
                var imageWidth = $(".fancybox-slide--current .fancybox-content").width();
                $(".fancybox-caption__body").css("width", imageWidth);
            }

        });

        //New changes date 27-08-2022
        function loadActualVsRequiredPerProject(project_id) {
            loader(1);
            $.ajax({
                type: 'post',
                data: {
                    project_id: project_id
                },
                dataType: 'json',
                url: '<?= base_url('dashboard/log_history_graph'); ?>'
            }).done(function(data) {
                console.log("loadActualVsRequiredPerProject", data);
                loadActualVsRequiredGraphPerProject(data);
                loader(0);
                // console.log(data);
            }).fail(function(jqXHR, textStatus, errorThrown) {
                // If fail
                loader(0);

                console.log(textStatus + ': ' + errorThrown);
            });


        }

        function loadActualVsRequiredGraphPerProject(data) {
            // console.log('--------------chart_3--------------');
            // console.log(data.graphDates, data.graphData);
            // console.log('--------------chart_3--------------');
            $('#title').text("Project: " + data.project_title);
            Highcharts.chart('chart_3', {
                chart: {
                    type: 'areaspline'
                },
                title: {
                    text: ''
                },

                xAxis: {
                    categories: data.graphDates
                },
                yAxis: {
                    title: {
                        text: 'Progress (in %)'
                    }
                },
                tooltip: {
                    shared: true,
                    valueSuffix: ' %'
                },
                credits: {
                    enabled: false
                },
                plotOptions: {
                    areaspline: {
                        fillOpacity: 0.5
                    }
                },
                series: data.graphData
            });

        }

        function aqiPerProject(project_id) {
            loader(1);
            $.ajax({
                type: 'post',
                data: {
                    project_id: project_id
                },
                dataType: 'json',
                url: '<?= base_url('dashboard/aqiPerProject'); ?>'
            }).done(function(data) {
                console.log("aqiPerProject", data);
                aqiGraphPerProject(data);
                loader(0);
            }).fail(function(jqXHR, textStatus, errorThrown) {
                // If fail
                loader(0);

                console.log(textStatus + ': ' + errorThrown);
            });


        }

        function aqiGraphPerProject(data) {
            // console.log(data.graphData, 'real data');
            $('#title').text("Project: " + data.project_title);
            Highcharts.chart('chart_2', {
                title: {
                    text: 'AQI Index'
                },
                subtitle: {
                    text: ''
                },

                yAxis: {
                    title: {
                        text: ''
                    }
                },

                xAxis: {
                    categories: data.category
                },

                legend: {
                    layout: 'vertical',
                    align: 'right',
                    verticalAlign: 'middle'
                },

                plotOptions: {
                    series: {
                        label: {
                            connectorAllowed: false
                        },
                    }
                },

                series: [{
                    showInLegend: false,
                    name: '',
                    data: data.graphData
                }],

                responsive: {
                    rules: [{
                        condition: {
                            maxWidth: 500
                        },
                        chartOptions: {
                            legend: {
                                layout: 'horizontal',
                                align: 'center',
                                verticalAlign: 'bottom'
                            }
                        }
                    }]
                }

            });
        }
        // For time line top graph here----------------------------	
        function allProTimeLineGraph(projects_list_data) {
            Highcharts.ganttChart('projectPhysicalProgress', {
                title: {
                    text: null,
                },
                xAxis: [{
                    tickInterval: 1000 * 60 * 60 * 24 * 365 // YEAR
                }],
                navigator: {
                    enabled: false,
                    liveRedraw: true,
                    series: {
                        type: 'gantt',
                        pointPlacement: 0.5,
                        pointPadding: 0.25
                    },
                    yAxis: {
                        min: 0,
                        max: data.max,
                        title: {
                            text: ''
                        }
                    },
                    tooltip: {
                        formatter: function() {

                            // console.log(categories,' this categories')
                            var s = '' + this.x + '<br>';
                            sum = 0;
                            $.each(this.points, function(i, point) {
                                s += '<span style="color:' + point.series.color + '">' + point.series.name +
                                    '</span>:<b> ' +
                                    point.y + '</b><br>';
                                sum += point.y;
                            });
                            s += 'Total: <b>' + sum + '</b>'
                            return s;
                        },
                        shared: true
                    },
                    plotOptions: {
                        column: {
                            pointPadding: 0.2,
                            borderWidth: 0
                        }
                    },
                    series: [{
                        name: 'Onsite',
                        data: data.onsite
                    }, {
                        name: 'Offsite',
                        data: data.offsite
                    }]
                }
            });

        }

        function allProTimeLineGraphDep(projects_list_data) {
            console.log('avlok')
            console.log(project_list_data);
            Highcharts.ganttChart('projectPhysicalProgressDep', {
                title: {
                    text: null,
                },
                xAxis: [{
                    tickInterval: 1000 * 60 * 60 * 24 * 365 // YEAR
                }],
                navigator: {
                    enabled: false,
                    liveRedraw: true,
                    series: {
                        type: 'gantt',
                        pointPlacement: 0.5,
                        pointPadding: 0.25
                    },
                    yAxis: {
                        min: 0,
                        max: data.max,
                        title: {
                            text: ''
                        }
                    },
                    tooltip: {
                        formatter: function() {

                            // console.log(categories,' this categories')
                            var s = '' + this.x + '<br>';
                            sum = 0;
                            $.each(this.points, function(i, point) {
                                s += '<span style="color:' + point.series.color + '">' + point.series.name +
                                    '</span>:<b> ' +
                                    point.y + '</b><br>';
                                sum += point.y;
                            });
                            s += 'Total: <b>' + sum + '</b>'
                            return s;
                        },
                        shared: true
                    },
                    plotOptions: {
                        column: {
                            pointPadding: 0.2,
                            borderWidth: 0
                        }
                    },
                    series: [{
                        name: 'Onsite',
                        data: data.onsite
                    }, {
                        name: 'Offsite',
                        data: data.offsite
                    }]
                }
            });

        }

        function manPowerGraphPerProjectskilled(data) {
            // chart_1
            // console.log(data, ' new data of technical')
            $('#title').text("Project: " + data.project_title);
            Highcharts.chart('chart_1', {
                chart: {
                    type: 'column'
                },
                title: {
                    text: ''
                },
                xAxis: {
                    categories: data.category
                },
                yAxis: {
                    min: 0,
                    max: data.max,
                    title: {
                        text: ''
                    }
                },
                tooltip: {
                    // pointFormat: '<span style="color:{series.color}">{series.name}</span>: <b>{point.y}</b><br/>',
                    formatter: function() {
                        var t = '' + this.x + '<br>';
                        sum = 0;
                        $.each(this.points, function(i, point) {
                            t += '<span style="color:' + point.series.color + '">' + point.series.name +
                                '</span>:<b> ' +
                                point.y + '</b><br>';
                            sum += point.y;
                        });
                        t += 'Total: <b>' + sum + '</b>'
                        return t;
                    },
                    shared: true
                },
                plotOptions: {
                    column: {
                        pointPadding: 0.2,
                        borderWidth: 0
                    }
                },
                series: [{
                    name: 'Skilled',
                    data: data.skilled
                }, {
                    name: 'Unskilled',
                    data: data.unskilled
                }, {
                    name: 'Technical',
                    data: data.technical
                }]
            });

        }

        $(document).on('click', '.skilledClickedForGraph', function() {

            $(this).addClass('manPowerActive').siblings().removeClass('manPowerActive');

            var base_url = '<?= base_url('dashboard/manPowerPerProject') ?>';
            // console.log(base_url, 'url')
            var fillterType = $(this).attr('data-skilltype');
            var project_id = $('#project_id').val();
            // console.log(fillterType, 'fillterType');
            // return false;
            $.ajax({
                type: 'post',
                data: {
                    project_id: project_id,
                    fillterType: fillterType
                },
                dataType: 'json',

                url: base_url,
            }).done(function(data) {
                if (fillterType == 'oniste') {
                    manPowerGraphPerProject(data);
                }
                if (fillterType == 'Skilled') {
                    manPowerGraphPerProjectskilled(data);
                }
                loader(0);
                // console.log(data);
            }).fail(function(jqXHR, textStatus, errorThrown) {
                // If fail
                loader(0);

                console.log(textStatus + ': ' + errorThrown);
            });
        });

        function manPowerPerProject(project_id) {
            loader(1);
            var fillterType = 'oniste';
            $.ajax({
                type: 'post',
                data: {
                    project_id: project_id,
                    fillterType: fillterType
                },
                dataType: 'json',
                url: '<?= base_url('dashboard/manPowerPerProject'); ?>'
            }).done(function(data) {
                console.log("manPowerPerProject", data);
                manPowerGraphPerProject(data);
                loader(0);
                console.log(data);
            }).fail(function(jqXHR, textStatus, errorThrown) {
                // If fail
                loader(0);

                console.log(textStatus + ': ' + errorThrown);
            });


        }

        function manPowerGraphPerProject(data) {
            // chart_1
            $('#title').text("Project: " + data.project_title);
            Highcharts.chart('chart_1', {
                chart: {
                    type: 'column'
                },
                title: {
                    text: ''
                },
                xAxis: {
                    categories: data.category
                },
                yAxis: {
                    min: 0,
                    max: data.max,
                    title: {
                        text: ''
                    }
                },
                tooltip: {
                    formatter: function() {

                        // console.log(categories,' this categories')
                        var s = '' + this.x + '<br>';
                        sum = 0;
                        $.each(this.points, function(i, point) {
                            s += '<span style="color:' + point.series.color + '">' + point.series.name + '</span>:<b> ' +
                                point.y + '</b><br>';
                            sum += point.y;
                        });
                        s += 'Total: <b>' + sum + '</b>'
                        return s;
                    },
                    shared: true
                },
                plotOptions: {
                    column: {
                        pointPadding: 0.2,
                        borderWidth: 0
                    }
                },
                series: [{
                    name: 'Onsite',
                    data: data.onsite
                }, {
                    name: 'Offsite',
                    data: data.offsite
                }]
            });

        }

        function callAqiManpoer() {
            var project_id = $("#project_id option:selected").val();

            if (project_id != '') {
                $('.areaForAqiManpowerDiv').show();
                loadActualVsRequiredPerProject(project_id);
                aqiPerProject(project_id);
                manPowerPerProject(project_id);
            } else {
                $('.areaForAqiManpowerDiv').hide();
            }

        }


        $(window).on("load", function() {

            // heat_chart_dataByProject(); 
            setTimeout(() => {
                        // allProTimeLineGraph('<?= json_encode($projectPhysicalProgress) ?>');
                    }, 800);

            

        });

        function getDashboardReportingDetailsOnPageLoad(department_id = [], is_critical = '', start_date = '', end_date = '', project_category_id = 0) {
            loader(1);
            $.ajax({
                type: "POST",
                async: true,
                url: '<?= base_url('dashboard/getDashboardReportingDetailsOnPageLoad'); ?>',
                data: {
                    department_id: department_id,
                    is_critical: is_critical,
                    project_category_id: project_category_id,
                    start_date: start_date,
                    end_date: end_date
                },
                success: function(res) {
                    $('#projectPhysicalProgressFilterB').css('display', 'none');
                    $('#projectPhysicalProgressFilter').html('');
                    $('#projectPhysicalProgressFilter').css('display', 'none');
                    $('#projectActivityImageDocVideo').css('display', 'none');
                    $('#export-btn').css('display', 'none');
                    loader(0);
                    $('#projectPhysicalProgressC').html(res);
                    setTimeout(() => {
                        $('#project_dashboard').DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
                            searching: true
                        }));
                    }, 800);

                }
            });
        }

        function getDashboardReportingDetailsOnProjectIdBased(department_id = 0, project_id = 0, is_critical = '', start_date = '', end_date = '', project_category_id = 0) {
            loader(1);
            $.ajax({
                type: "POST",
                async: true,
                url: '<?= base_url('dashboard/getDashboardReportingDetailsOnProjectIdBased'); ?>',
                data: {
                    department_id: department_id,
                    project_id: project_id,
                    project_category_id: project_category_id,
                    is_critical: is_critical,
                    start_date: start_date,
                    end_date: end_date
                },
                success: function(res) {
                    // console.log(res);
                    $('#projectPhysicalProgressFilterB').html(res);
                    loader(0);
                }
            });
        }

        function getDashboardReportingDetailsOnProjectDocImgIdBased(department_id = [], project_id = 0, is_critical = '', start_date = '', end_date = '', project_category_id = 0) {
            loader(1);
            $.ajax({
                type: "POST",
                async: true,
                url: '<?= base_url('dashboard/getDashboardReportingDetailsOnProjectDocImgIdBased'); ?>',
                data: {
                    department_id: department_id,
                    project_id: project_id,
                    project_category_id: project_category_id,
                    is_critical: is_critical,
                    start_date: start_date,
                    end_date: end_date
                },
                success: function(res) {
                    // console.log(res);
                    $('#projectActivityImageDocVideo').css('display', 'block');
                    $('#projectActivityImageDocVideo').html(res);
                    loader(0);
                }
            });
        }

        function heat_chart_dataByProject(department_id = [], is_critical = 0, start_date = 0, end_date = 0, project_category_id = 0) {
            var project_id = $('#project_id').val();
            $.ajax({
                type: "POST",
                async: false,
                url: '<?= base_url('dashboard/activityStatusHeatChartDataNew'); ?>',
                data: {
                    department_id: department_id,
                    project_id: project_id,
                    project_category_id: project_category_id,
                    is_critical: is_critical,
                    start_date: start_date,
                    end_date: end_date
                },
                success: function(res) {
                    activityStatus(res);
                }
            });
        }

        function activityStatus(chartData) {
            // console.log($.type(JSON.parse(chartData)))
            Highcharts.chart('heat_chart', {
                chart: {
                    backgroundColor: 'transparent',
                    type: 'heatmap',
                    marginTop: 40,
                    marginBottom: 80,
                    plotBorderWidth: 1
                },

                plotOptions: {
                    series: {
                        cursor: 'pointer',
                        point: {
                            events: {
                                click: function() {
                                    // alert('Category: ' + this.x + ', value: ' + this.y);
                                    var activityType = this.x;
                                    var percentage = this.y;
                                    var project = $('#project_id').val();
                                    if (project == '') {
                                        project = 'All';
                                    }
                                    window.location =
                                        "<?= base_url() ?>dashboard/activityListingHeatChart/delayedontime/" +
                                        activityType + "/" + percentage + "/" + project;
                                }
                            }
                        }
                    }
                },

                title: {
                    text: '',
                    display: false
                },

                xAxis: {
                    categories: ['', 'Delayed', 'Ontime'],
                    labels: {
                        rotation: 0
                    }


                },

                yAxis: {
                    categories: ['0% - 25%', '26% - 50%', '51% - 75%', '76% - 100%'],
                    text: '',
                    display: true,
                    title: {
                        text: 'Physical Progress'
                    }
                },



                colorAxis: {
                    min: 0,
                    minColor: '#fba968',
                    maxColor: '#F37500'
                },

                legend: {
                    align: 'right',
                    layout: 'vertical',
                    margin: 0,
                    verticalAlign: 'top',
                    y: 25,
                    symbolHeight: 280
                },

                tooltip: {
                    formatter: function() {
                        // return getPointCategoryName(this.point, 'x') + ' activities with progress between <b>' +
                        // getPointCategoryName(this.point, 'y') + '</b> = <b>' + this.point.value + '</b> ';
                        //return '<b>' + getPointCategoryName(this.point, 'x') + '</b>  <br><b>' +this.point.value + '</b> Activities <br> Activities <br><b>' + getPointCategoryName(this.point, 'y') + '</b>';
                    }
                },
                exporting: {
                    buttons: {
                        contextButton: {
                            enabled: false
                        }
                    }
                },
                series: [{
                    name: 'Activity Status',
                    borderWidth: 1,
                    data: JSON.parse(chartData),
                    dataLabels: {
                        enabled: true,
                        color: '#000000'
                    }
                }],
                credits: {
                    enabled: false
                },
                responsive: {
                    rules: [{
                        condition: {
                            maxWidth: 100
                        },
                        chartOptions: {
                            yAxis: {
                                labels: {
                                    formatter: function() {
                                        return this.value.charAt(0);
                                    }
                                }
                            }
                        }
                    }]
                }

            });
        }

        // For time line top graph here dashboard----------------------------	
        function allProTimeLineGraph(projects_list_data) {
            //$(function() {
            Highcharts.ganttChart('projectPhysicalProgress', {
                title: {
                    text: ''
                },
                xAxis: [{
                    tickInterval: 1000 * 60 * 60 * 24 * 365 // YEAR
                }],
                navigator: {
                    enabled: false,
                    liveRedraw: true,
                    series: {
                        type: 'gantt',
                        pointPlacement: 0.5,
                        pointPadding: 0.25
                    },
                    yAxis: {
                        min: 0,
                        max: 3,
                        reversed: true,
                        categories: []
                    }
                },
                scrollbar: {
                    enabled: false
                },
                rangeSelector: {
                    enabled: false,
                    selected: 5
                },
                tooltip: {
                    backgroundColor: "#ffffff"
                },
                plotOptions: {
                    series: {
                        cursor: 'pointer',
                        dataLabels: {
                            style: {
                                textOutline: "transparent"
                            }
                        },
                        point: {
                            events: {
                                click: function(e) {
                                    //console.log(e.point.name);
                                    var currentElementIndex = this.series.index;
                                    var currentElement = this.series.data[currentElementIndex]
                                    // console.log(currentElement);
                                    //alert(currentElement.id)
                                    if (e.point.hasAccess) {
                                        $('#project_id').val(e.point.p_id)
                                        loadAjaxData();
                                    }


                                }
                            }
                        },
                        tooltip: {
                            //headerFormat: '',
                            pointFormat: '<b>Last Updated On: </b>{point.lastModified}<br/><b>Actual Progress: </b>{point.weightageProgress}%<br/><b>Required Progress: </b>{point.requiredPercentage}%<br/><b>Difference: </b>{point.diffrenceInProgress}<b>{point.expectedEndDateLabel}</b>{point.expectedEndDateValue}<br/><b>{point.childStatusLabel} </b>{point.childStatus}{point.delayReason}',
                            // clusterFormat: 'Clustered points: {point.clusterPointsAmount}'
                        },
                    },
                    gantt: {
                        dataLabels: {
                            enabled: true,
                            style: {
                                strokeWidth: 0,
                            },
                            formatter: function() {
                                // var no = this.point.index+1;
                                return this.point.text
                            },
                        },
                    }
                },
                yAxis: {
                    opposite: false,
                    labels: {
                        formatter: function(e) {
                            var pos = this.pos;
                            var s_no = pos + 1;
                            var currentElement = JSON.parse(projects_list_data);
                            var remarks = '';
                            if (currentElement[pos].status == 'delayed') {
                                remarks = '<i title="View Remarks" data-type="project" data-id="' +
                                    currentElement[pos].p_id +
                                    '" class="fas fa-comment openRemarksModelBtn" style="color: #005caf;margin-right:5px !important"></i>';
                            }
                            var returnDiv = remarks +
                                ' &nbsp;&nbsp;<i class="fas fa-chart-line loadActualVsRequiredBtn" data-id="' +
                                currentElement[pos].p_id +
                                '" style="color: #005caf" aria-hidden="true" title="View Actual Vs Required Graph"></i>&nbsp;&nbsp;' +
                                s_no + '. ' + currentElement[pos].name;
                            return returnDiv;
                        },
                        events: {
                            // click: function(e) {
                            //   console.log(this);
                            //   var pos = this.pos;
                            //   var s_no = pos + 1;
                            //   var currentElement = <?= json_encode($projectPhysicalProgress) ?>;
                            //   //alert(currentElement[pos].tts_url);
                            //   loadActualVsRequired(currentElement[pos].p_id);
                            // }
                        },
                        useHTML: true
                    }
                },
                series: [{
                    name: '',
                    data: JSON.parse(projects_list_data)
                }],
                credits: {
                    enabled: false
                },
            })
            //});
        }
    </script>

    <script>
        $(document).on('click', '.fancybox-can-zoomIn', function() {
            $('.fancybox-caption__body').show();
        });
        $(document).on('click', '.fancybox-can-pan', function() {
            $('.fancybox-caption__body').hide();
        });


        //New CHart
        function financial_graph(financial_graph_data) {
            const data = [financial_graph_data.total_fund_santioned, financial_graph_data.total_fund_released, financial_graph_data.total_fund_spent];
            const parseData = (data) => {
                const parsedData = []
                data.forEach(value => {
                    parsedData.push([-(value / 2), value / 2])
                })
                return parsedData;
            }

            // console.log("parsedData", parseData);
            // return false;
            Highcharts.chart('agencyWise', {
                chart: {
                    type: 'columnrange',
                    inverted: true,
                    height: 300
                },
                title: {
                    text: null
                },


                yAxis: {
                    gridLineWidth: 0,
                    labels: {
                        enabled: false
                    },
                    title: null,
                },
                xAxis: {
                    categories: ['Fund Sanctioned', 'Fund Transferred', 'Fund Utilized'],
                    // options:{
                    // low:['6','4','2'],
                    // }

                },



                plotOptions: {
                    columnrange: {
                        dataLabels: {
                            enabled: true,
                            align: 'center',
                            inside: true,
                            formatter: function() {
                                return this.y * 2
                            }
                        }
                    },
                    series: {
                        point: {
                            events: {
                                click: function(obj) {
                                    //console.log(obj.point.name);
                                    var dpt_id = $('#department_id').val();
                                    var project_id = $('#project_id').val();
                                    if (dpt_id == '') {
                                        dpt_id = 0;
                                    }
                                    if (project_id == '') {
                                        project_id = 0;
                                    }
                                    var fund_type = obj.point.category;
                                    if (fund_type == 'Fund Sanctioned') {
                                        fund_type = 'Sanctioned';
                                    }
                                    if (fund_type == 'Fund Transferred') {
                                        fund_type = 'Transferred';
                                    }
                                    if (fund_type == 'Fund Utilized') {
                                        fund_type = 'Utilized';
                                    }
                                    //window.location ="<?= base_url('Homelisting/') ?>pro_fund_list/" + fund_type + "/" + dpt_id + "/" + project_id;
                                    window.open("<?= base_url('Homelisting/') ?>pro_fund_list/" + fund_type + "/" + dpt_id + "/" + project_id, '_blank');
                                }
                            }
                        }
                    }
                },
                tooltip: {
                    formatter: function() {
                        var show_per = '';
                        var fund_cat = this.point.category;
                        if (fund_cat == 'Fund Sanctioned') {}
                        if (fund_cat == 'Fund Transferred') {
                            if (financial_graph_data.total_fund_santioned > 0 && financial_graph_data.total_fund_released > 0) {
                                show_per = '% of fund sanctioned: ' + ((financial_graph_data.total_fund_released * 100) / financial_graph_data.total_fund_santioned).toFixed(2);
                            }
                        }
                        if (fund_cat == 'Fund Utilized') {
                            if (financial_graph_data.total_fund_spent > 0 && financial_graph_data.total_fund_released > 0) {
                                show_per = ' % of Fund transferred: ' + ((financial_graph_data.total_fund_spent * 100) / financial_graph_data.total_fund_released).toFixed(2);
                            }
                        }
                        return fund_cat + " in Lakhs : " + -this.y * 2 + " <br> " + show_per
                    }
                },

                legend: {
                    enabled: false
                },

                series: [{
                    pointWidth: 70,
                    name: 'Temperatures',
                    data: parseData(data),
                    color: '#fcd128'

                }]
            });
        }

        function tpi_graph(tpi_graph_data) {
            Highcharts.chart('constructionProjectSummary', {
                chart: {
                    type: 'bar',

                    backgroundColor: null,
                    height: 280,
                },
                title: {
                    text: ''
                },
                xAxis: {
                    min: 0,
                    skew3d: true,
                    categories: ['Observations Identified (Compliant)', 'Observations Identified (Delayed)', 'Observations Identified (On Time)', 'Observations Identified (Action Taken)', 'Total Observations', 'Total Deviation Identified', 'Total Sites Inspected']
                },
                yAxis: {
                    skew3d: true,
                    title: {
                        text: ''
                    }
                },
                legend: {
                    reversed: false
                },
                plotOptions: {
                    series: {
                        stacking: 'normal',
                        colorByPoint: true,
                        min: 0,
                        dataLabels: {
                            enabled: true,
                        },
                        cursor: 'pointer',
                        point: {
                            events: {
                                click: function(obj) {
                                    //console.log(obj.point.name);
                                    var dpt_id = $('#department_id').val();
                                    var project_id = $('#project_id').val();
                                    if (dpt_id == '') {
                                        dpt_id = 0;
                                    }
                                    if (project_id == '') {
                                        project_id = 0;
                                    }
                                    var tpi_type = obj.point.category;
                                    if (tpi_type == 'Observations Identified (Compliant)') {
                                        tpi_type = 'complaint';
                                    }
                                    if (tpi_type == 'Observations Identified (Delayed)') {
                                        tpi_type = 'delayed';
                                    }
                                    if (tpi_type == 'Observations Identified (On Time)') {
                                        tpi_type = 'on_time';
                                    }
                                    if (tpi_type == 'Observations Identified (Action Taken)') {
                                        tpi_type = 'action_taken';
                                    }
                                    if (tpi_type == 'Total Observations') {
                                        tpi_type = 'total_observation';
                                    }
                                    if (tpi_type == 'Total Deviation Identified') {
                                        tpi_type = 'total_dev_ident';
                                    }
                                    if (tpi_type == 'Total Sites Inspected') {
                                        tpi_type = 'total_tpi';
                                    } //window.location ="<?= base_url('Homelisting/') ?>tpi_list/" + tpi_type + "/" + dpt_id + "/" + project_id;
                                    window.open("<?= base_url('Homelisting/') ?>tpi_list/" + tpi_type + "/" + dpt_id + "/" + project_id, '_blank');
                                }
                            }
                        },
                    }
                },
                series: [{
                    showInLegend: false,
                    name: '',
                    data: [tpi_graph_data.total_action_complaint, tpi_graph_data.total_action_delay, tpi_graph_data.total_action_open, tpi_graph_data.total_action_completed, tpi_graph_data.total_observation, tpi_graph_data.total_deviations_identified, tpi_graph_data.total_tpi],
                    colors: ['rgb(252,209,40)']
                }],
            });
        }

        //change project dropdown
        // function changeProjectDropdown(whichType) {
        //     var department_id = $('#department_id').val();
        //     var project_category_id = $('#project_category_id').val();
        //     var is_critical = $('#is_critical').val();

        //     $.ajax({
        //         type: "POST",
        //         url: "<?php echo base_url('Dashboard/getProjectListDropdown'); ?>",
        //         data: {
        //             department_id: department_id,
        //             project_category_id: project_category_id,
        //             is_critical: is_critical
        //         },
        //         success: function(response) {
        //             response = JSON.parse(response);
        //             $('#project_id').html(response.project_list_option);
        //             loadAjaxData();
        //             // $('#is_critical').val('');
        //             // $('#start_date').val('');
        //             // $('#end_date').val('');
        //             // $('#project_category_id').val('');


        //         }
        //     })

        // }

        /*function departmentChange() {
            var department_id = $('#department_id').val();
            var project_id = $('#project_id').val();
            var is_critical = $('#is_critical').val();
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url('Dashboard/department_pro_list'); ?>",
                data: {
                    department_id: department_id,
                    is_critical: is_critical,
                    start_date: start_date,
                    end_date: end_date
                },
                success: function(response) {
                    response = JSON.parse(response);
                    $('#project_id').html(response.project_list_option);
                    // loadAjaxData();

                    if (end_date == '') {
                        $('#end_date').val('').trigger('change');
                    }

                    if (start_date == '') {
                        $('#start_date').val('').trigger('change');
                    }

                    if (is_critical == '') {
                        $('#is_critical').val('').trigger('change');
                    }
                }
            })

        }*/

        function basicDetailsPopup(whichpopup, projectCategoryId = '') {
            loader(1);
            var department_id = $('#department_id').val();
            var is_critical = $('#is_critical').val();
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();
            // console.log("project_category_id before->", project_category_id);
            // console.log("projectCategoryId->", projectCategoryId);
            var project_category_id = $('#project_category_id').val();
            if (projectCategoryId != '') {
                project_category_id = projectCategoryId;
            }

            // console.log("department_id->", department_id);
            // console.log("is_critical->", is_critical);
            // console.log("start_date->", start_date);
            // console.log("end_date->", end_date);
            // console.log("project_category_id->", project_category_id);
            // console.log("projectCategoryId->", projectCategoryId);
            let headingPopup = "";
            if (whichpopup == 'total_departments') {
                headingPopup = 'Total Department';
            } else if (whichpopup == 'total_executing_departments') {
                headingPopup = 'Total Executing Departments';
            } else if (whichpopup == 'total_sanctioned_project') {
                headingPopup = 'Total Sanctioned Projects';
            } else if (whichpopup == 'total_critical_projects') {
                headingPopup = 'Total Critical Projects';
            } else if (project_category_id != '') {
                headingPopup = whichpopup + " Category";
            } else if (whichpopup == 'total_proposed_projects') {
                headingPopup = 'Total Proposed Projects';
            }

            $.ajax({
                type: "POST",
                url: "<?php echo base_url('Dashboard/basicDetailsData'); ?>",
                data: {
                    department_id: department_id,
                    is_critical: is_critical,
                    start_date: start_date,
                    end_date: end_date,
                    whichpopup: whichpopup,
                    project_category_id: project_category_id
                },
                success: function(response) {
                    loader(0);
                    $('#listingModal .modal-body').html(response); // Insert response in modal body
                    $('#headingpopup').html(headingPopup);
                    $('#listingModal').modal('show'); // Show modal
                    var $popupTable = $('.PopupTableBasicDetails');
                    // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
                    //     searching: true
                    // }));
                    let filenameExport = "BasicDetails";
                    if (whichpopup != '') {
                        filenameExport = whichpopup;
                    }
                    $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
                        searching: true,
                        dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
                        initComplete: function() {
                            $("div.Export-Excel").html(
                                '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableBasicDetailsTbl", "' + filenameExport + '")\'>' +
                                '<i class="fa fa-file-excel"></i> Export Excel</button>'
                            );
                        }
                    }));
                }
            });
        }

        function landAcqisitionPopup(whichpopup) {
            loader(1);
            var department_id = $('#department_id').val();
            var is_critical = $('#is_critical').val();
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();
            var project_category_id = $('#project_category_id').val();

            $.ajax({
                type: "POST",
                url: "<?php echo base_url('Dashboard/landAcquisitionDetails'); ?>",
                data: {
                    department_id: department_id,
                    is_critical: is_critical,
                    project_category_id: project_category_id,
                    start_date: start_date,
                    end_date: end_date,
                    whichpopup: whichpopup
                },
                success: function(response) {
                    loader(0);
                    $('#listingModal2 .modal-body').html(response); // Insert response in modal body
                    $('#listingModal2').modal('show'); // Show modal
                    var $popupTable = $('.PopupTableLandAcquisition');
                    // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
                    //     searching: true
                    // }));
                    $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
                        searching: true,
                        dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
                        initComplete: function() {
                            $("div.Export-Excel").html(
                                '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableLandAcquisitionTbl", "LandAcquisition")\'>' +
                                '<i class="fa fa-file-excel"></i> Export Excel</button>'
                            );

                        }
                    }));

                }
            })
        }

        function tendercallPopup(project_id) {
            loader(1);
            var department_id = $('#department_id').val();
            var is_critical = $('#is_critical').val();
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();
            var project_category_id = $('#project_category_id').val();

            $.ajax({
                type: "POST",
                url: "<?php echo base_url('Dashboard/tenderCallDetails'); ?>",
                data: {
                    department_id: department_id,
                    is_critical: is_critical,
                    start_date: start_date,
                    project_category_id: project_category_id,
                    end_date: end_date,
                    project_id: project_id
                },
                success: function(response) {
                    loader(0);
                    $('#tenderModal .modal-body').html(response); // Insert response in modal body
                    $('#tenderModal').modal('show'); // Show modal

                }
            })
        }

        function techAdministrativeApprovalPopup(whichpopup) {
            loader(1);
            var department_id = $('#department_id').val();
            var is_critical = $('#is_critical').val();
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();
            var project_category_id = $('#project_category_id').val();

            $.ajax({
                type: "POST",
                url: "<?php echo base_url('Dashboard/techAdministrativeApproval'); ?>",
                data: {
                    department_id: department_id,
                    project_category_id: project_category_id,
                    is_critical: is_critical,
                    start_date: start_date,
                    end_date: end_date,
                    whichpopup: whichpopup
                },
                success: function(response) {
                    loader(0);
                    $('#listingModal3 .modal-body').html(response); // Insert response in modal body
                    $('#listingModal3').modal('show'); // Show modal
                    var $popupTable = $('.PopupTableTechnicalAdministrative');
                    // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
                    //     searching: true
                    // }));
                    $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
                        searching: true,
                        dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
                        initComplete: function() {
                            $("div.Export-Excel").html(
                                '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableTechnicalAdministrativeTbl", "TechnicalAdministrative")\'>' +
                                '<i class="fa fa-file-excel"></i> Export Excel</button>'
                            );

                        }
                    }));
                }
            })
        }

        function workProcessPopup(whichpopup) {
            loader(1);
            var department_id = $('#department_id').val();
            var is_critical = $('#is_critical').val();
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();
            var project_category_id = $('#project_category_id').val();

            $.ajax({
                type: "POST",
                url: "<?php echo base_url('Dashboard/workProcess'); ?>",
                data: {
                    department_id: department_id,
                    is_critical: is_critical,
                    project_category_id: project_category_id,
                    start_date: start_date,
                    end_date: end_date,
                    whichpopup: whichpopup
                },
                success: function(response) {
                    loader(0);
                    $('#listingModal4 .modal-body').html(response); // Insert response in modal body
                    $('#listingModal4').modal('show'); // Show modal
                    var $popupTable = $('.PopupTableWorkProcess');
                    // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
                    //     searching: true
                    // }));
                    $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
                        searching: true,
                        dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
                        initComplete: function() {
                            $("div.Export-Excel").html(
                                '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableWorkProcessTbl", "WorkProcess")\'>' +
                                '<i class="fa fa-file-excel"></i> Export Excel</button>'
                            );

                        }
                    }));
                }
            })
        }

        function dprpopup(whichpopup) {
            loader(1);
            var department_id = $('#department_id').val();
            var is_critical = $('#is_critical').val();
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();
            var project_category_id = $('#project_category_id').val();

            $.ajax({
                type: "POST",
                url: "<?php echo base_url('Dashboard/dprPopup'); ?>",
                data: {
                    department_id: department_id,
                    is_critical: is_critical,
                    start_date: start_date,
                    end_date: end_date,
                    project_category_id: project_category_id,
                    whichpopup: whichpopup
                },
                success: function(response) {
                    loader(0);
                    $('#listingModal5 .modal-body').html(response); // Insert response in modal body
                    $('#listingModal5').modal('show'); // Show modal
                    var $popupTable = $('.PopupTableDpr');
                    $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
                        searching: true,
                        dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
                        initComplete: function() {
                            $("div.Export-Excel").html(
                                '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableDprTbl", "Dpr")\'>' +
                                '<i class="fa fa-file-excel"></i> Export Excel</button>'
                            );

                        }
                    }));
                }
            })
        }

        function projectApprovalpopup(whichpopup) {
            loader(1);
            var department_id = $('#department_id').val();
            var is_critical = $('#is_critical').val();
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();
            var project_category_id = $('#project_category_id').val();

            $.ajax({
                type: "POST",
                url: "<?php echo base_url('Dashboard/projectApprovalPopup'); ?>",
                data: {
                    department_id: department_id,
                    is_critical: is_critical,
                    start_date: start_date,
                    end_date: end_date,
                    project_category_id: project_category_id,
                    whichpopup: whichpopup
                },
                success: function(response) {
                    loader(0);
                    $('#listingModal6 .modal-body').html(response); // Insert response in modal body
                    $('#listingModal6').modal('show'); // Show modal
                    var $popupTable = $('.PopupTableProjectApproval');
                    // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
                    //     searching: true
                    // }));
                    $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
                        searching: true,
                        dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
                        initComplete: function() {
                            $("div.Export-Excel").html(
                                '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableProjectApprovalTbl", "ProjectApproval")\'>' +
                                '<i class="fa fa-file-excel"></i> Export Excel</button>'
                            );

                        }
                    }));
                }
            })
        }


        function searchMonitoringFilter() {
            loader(1);

            var department_id = $('#department_id').val();
            var project_id = $("#project_id option:selected").val();
            var is_critical = $("#is_critical option:selected").val();
            var project_category_id = $("#project_category_id option:selected").val();
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();

            // console.log(department_id, project_id, is_critical, start_date, end_date, project_category);
            if (project_id > 0) {
                let htmlReporting = getDashboardReportingDetailsOnProjectIdBased(department_id, project_id, is_critical, start_date, end_date, project_category_id);
                let htmlReportingDocImage = getDashboardReportingDetailsOnProjectDocImgIdBased(department_id, project_id, is_critical, start_date, end_date, project_category_id);
                $('#projectPhysicalProgressC').css('display', 'none');
                //localStorage.setItem('project_selected', project_id);
                $('.project-title-text').html('<strong>Project Name:</strong> ' + $("#project_id option:selected").text());
                // $('#projectPhysicalProgressFilter').html(projectPhysicalProgressFilter);
                projectPhysicalProgressFilterGraph();
                $('#projectPhysicalProgressFilterB').css('display', 'block');
                $('#projectPhysicalProgressFilter').css('display', 'block');
                $('#projectActivityImageDocVideo').css('display', 'block');
                $('#export-btn').css('display', 'block');

            } else {
                let htmlReporting = getDashboardReportingDetailsOnPageLoad(department_id, is_critical, start_date, end_date, project_category_id);
                $('#projectPhysicalProgressC').css('display', 'block');
                $('#projectPhysicalProgressFilterB').css('display', 'none');
                $('#projectPhysicalProgressFilter').css('display', 'none');
                $('#projectActivityImageDocVideo').css('display', 'none');
                $('#export-btn').css('display', 'none');
            }
            loader(0);
        }

        function exportPdf() {
            loader(1);
            let department_id = $('#department_id').val();
            let project_id = $('#project_id').val();
            let is_critical = $('#is_critical').val();
            let start_date = $('#start_date').val();
            let end_date = $('#end_date').val();
            var project_category_id = $('#project_category_id').val();

            $.ajax({
                type: "POST",
                url: "<?php echo base_url('Dashboard/dashboardexportpdf'); ?>",
                data: {
                    department_id: department_id,
                    is_critical: is_critical,
                    start_date: start_date,
                    project_category_id: project_category_id,
                    end_date: end_date,
                    project_id: project_id
                },
                success: function(response) {
                    let parseResponse = JSON.parse(response);
                    console.log(parseResponse.file_url);
                    if (parseResponse.status && parseResponse.file_url) {
                        // Create a temporary anchor element
                        var ref = document.createElement("a");
                        ref.setAttribute("href", parseResponse.file_url); // Set the file URL
                        ref.setAttribute("download", parseResponse.file_name); // Set the download attribute with the desired filename
                        document.body.appendChild(ref); // Append the anchor to the body
                        ref.click(); // Trigger the download
                        document.body.removeChild(ref); // Remove the anchor after the click
                        loader(0);
                    } else {
                        alert("Failed to generate or download the PDF.");
                    }
                }
            })
        }
    </script>
    <!-- Basic Details Popu-->

    <div id="listingModal" class="modal fade" role="dialog">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header py-2 align-items-center" style="background: #002160">
                    <h4 class="modal-title text-white mb-0 font-size-14" id="headingpopup">Total Department</h4>
                    <button type="button" class="close1 bg-transparent border-0 p-0 font-size-24" data-dismiss="modal" style="color: #fff;">&times;</button>
                    <!-- <button onclick="exportPopupTable('PopupTableBasicDetailsTbl','BasicDetails')">Export Table</button> -->
                </div>
                <div class="modal-body">
                </div>
            </div>
        </div>
    </div>
    <!-- end Basic Details Popup-->

    <!-- Land Acquistion Details-->
    <div id="listingModal2" class="modal fade" role="dialog">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header py-2 align-items-center" style="background: #002160">
                    <h4 class="modal-title text-white mb-0 font-size-14 headingpopup">Land Acquisition Details </h4>
                    <button type="button" class="close1 bg-transparent border-0 p-0 font-size-24" data-dismiss="modal" style="color: #fff;">&times;</button>
                    <!-- <button onclick="exportPopupTable('PopupTableLandAcquisitionTbl','LandAcquisition')">Export Table</button> -->
                </div>
                <div class="modal-body">
                </div>
            </div>
        </div>
    </div>
    <!-- end Land Acquistion Details-->

    <!-- Technical Administrative-->
    <div id="listingModal3" class="modal fade" role="dialog">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header py-2 align-items-center" style="background: #002160">
                    <h4 class="modal-title text-white mb-0 font-size-14 headingpopup">Technical Administrative Details </h4>
                    <button type="button" class="close1 bg-transparent border-0 p-0 font-size-24" data-dismiss="modal" style="color: #fff;">&times;</button>
                    <!-- <button onclick="exportPopupTable('PopupTableTechnicalAdministrativeTbl','TechnicalAdministrative')">Export Table</button> -->
                </div>
                <div class="modal-body">
                </div>
            </div>
        </div>
    </div>
    <!-- end Land Acquistion Details-->

    <!--   work process -->
    <div id="listingModal4" class="modal fade" role="dialog">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header py-2 align-items-center" style="background: #002160">
                    <h4 class="modal-title text-white mb-0 font-size-14 headingpopup">Work Process Details </h4>
                    <button type="button" class="close1 bg-transparent border-0 p-0 font-size-24" data-dismiss="modal" style="color: #fff;">&times;</button>
                    <!-- <button onclick="exportPopupTable('PopupTableWorkProcessTbl','WorkProcess')">Export Table</button> -->
                </div>
                <div class="modal-body">
                </div>
            </div>
        </div>
    </div>
    <!-- end work process-->

    <!-- Tener Call popup-->

    <div id="tenderModal" class="modal fade" role="dialog">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header py-2 align-items-center" style="background: #002160">
                    <h4 class="modal-title text-white mb-0 font-size-14">Tender Details </h4>
                    <button type="button" class="close1 bg-transparent border-0 p-0 font-size-24" data-dismiss="modal" style="color: #fff;">&times;</button>

                </div>
                <div class="modal-body">
                </div>
            </div>
        </div>
    </div>
    <!-- end tender call popup-->

    <!-- Project Approval Popup-->
    <div id="listingModal6" class="modal fade" role="dialog">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header py-2 align-items-center" style="background: #002160">
                    <h4 class="modal-title text-white mb-0 font-size-14 headingpopup">Project Approval Details</h4>
                    <button type="button" class="close1 bg-transparent border-0 p-0 font-size-24" data-dismiss="modal" style="color: #fff;">&times;</button>
                    <!-- <button onclick="exportPopupTable('PopupTableProjectApprovalTbl','ProjectApproval')">Export Table</button> -->
                </div>
                <div class="modal-body">
                </div>
            </div>
        </div>
    </div>
    <!-- end Project Approval Popup-->

    <!--   Dpr -->
    <div id="listingModal5" class="modal fade" role="dialog">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header py-2 align-items-center" style="background: #002160">
                    <h4 class="modal-title text-white mb-0 font-size-14 headingpopup">DPR Details </h4>
                    <button type="button" class="close1 bg-transparent border-0 p-0 font-size-24" data-dismiss="modal" style="color: #fff;">&times;</button>
                </div>
                <div class="modal-body">
                </div>
            </div>
        </div>
    </div>
    <!-- end Dpr-->

    <div id="loadActualVsRequiredGraphModal" class="modal fade" role="dialog">
        <div class="modal-dialog" style="max-width: 70%;">
            <div class="modal-content" style="border: none;">
                <div class="modal-header" style="">
                    <h4 class="modal-title" id="title" style="color: #fff;"></h4>
                    <button type="button" class="close" data-dismiss="modal" style="color: #fff;">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="card">
                        <div class="card-body" style="box-shadow: 0 0 4px 0 #aaa">
                            <figure class="highcharts-figure">
                                <div id="loadActualVsRequiredGraph"></div>
                            </figure>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
<script>
    // function exportPopupTable(popupId) {
    //     let table = document.getElementById(popupId);
    //     let workbook = XLSX.utils.table_to_book(table, {
    //         sheet: "Sheet1"
    //     });
    //     XLSX.writeFile(workbook, "PopupTableExport.xlsx");
    // }

    function exportPopupTable(popupId, fileName) {
        // let fileName = popupId;
        // Get the DataTable instance
        let table = $('#' + popupId).DataTable();

        let headers = [];
        $('#' + popupId + ' thead th').each(function() {
            headers.push($(this).text().trim());
        });

        let exportData = [headers];

        // Get all data rows across all pages
        let allData = table.rows().data();

        allData.each(function(rowData) {
            let row = [];

            rowData.forEach(function(cellData) {
                let cellText = $('<div>').html(cellData).text().trim(); // Strip HTML
                row.push(cellText);
            });

            exportData.push(row);
        });

        let worksheet = XLSX.utils.aoa_to_sheet(exportData);
        let workbook = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(workbook, worksheet, "AllData");

        // Create dynamic filename with date suffix
        let dateStr = new Date().toISOString().slice(0, 10); // e.g. "2025-04-17"
        let finalFileName = `${fileName}_${dateStr}.xlsx`;

        XLSX.writeFile(workbook, finalFileName);
    }

    $(document).ready(function() {


        $(document).on('change', '#department_id', function() {
            setTimeout(() => {
                var selectedValues = $(this).val(); // Get selected values   
                // console.log("selectedValues", selectedValues);

                $('.select2-selection__rendered').empty();
                selectedValues.forEach(function(value) {
                    var optionText = $('#department_id option[value="' + value + '"]').text();
                    $('.select2-selection__rendered').append('<li class="select2-selection__choice" title="' + optionText + '"><span class="select2-selection__choice__remove" role="presentation">x</span>' + optionText + '</li>');
                });
                $('#is_critical').val('');
                $('#project_category_id').val('');
                $('#project_id').val('');
                $('#start_date').val('');
                $('#end_date').val('');
                console.log(selectedValues);
                if (selectedValues.length > 0 || (selectedValues.length == 1 && !selectedValues.includes('0'))) {
                    departmentChange();
                    //when department not blank
                    // $('#All-projectPhysicalProgressC').css('display', 'block');
                    $('#projectListGraph').css('display', 'block');
                    $('#visualization').css('display', 'block');
                    //end when department not blank
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Please select at least one department.',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    });
                    departmentChange();
                    //when department blank
                    $('#projectListGraph').css('display', 'none');
                    $('#visualization').css('display', 'none');
                    //end when department blank
                }
            }, 500);
        });

        $(document).on('change', '#is_critical', function() {
            departmentChange();

        });

        $(document).on('change', '#project_id', function() {
            console.log("in");
            var project = $('#project_id option:selected').val();
            console.log("project", project);
            if (project == '') {
                $('#is_critical').val('');
                $('#project_category_id').val('');
                $('#start_date').val('');
                $('#end_date').val('');
                $('#department_id').val('').trigger('change');
                $('.department_select> option').prop('selected', 'selected');

            } else {
                $('#is_critical').val('');
                $('#project_category_id').val('');
                $('#start_date').val('');
                $('#end_date').val('');
                $('#department_id').val('');
                setCriticalDepartment();
                loadAjaxData();
            }
        });

        $(document).on('change', '#project_category_id', function() {
            loader(1);
            console.log("change category_id ", $(this).val());

            // $('#department_id').val('');
            // $('#is_critical').val('');
            $('#project_id').val('');
            $('#start_date').val('');
            $('#end_date').val('');
            // setCriticalDepartment();
            departmentChange();
            // if ($(this).val() != '') {

            // }
            loader(0);
            // loadAjaxData();

        });

        $(document).on('change', '#start_date', function() {
            if ($(this).val() != '') {
                departmentChange();
            }
        });

        $(document).on('change', '#end_date', function() {
            if ($(this).val() != '') {
                departmentChange();
            }
        });
    });

    function departmentChange() {
        var department_id = $('#department_id').val();
        var project_id = $('#project_id').val();
        var project_category_id = $('#project_category_id').val();
        var is_critical = $('#is_critical').val();
        var start_date = $('#start_date').val();
        var end_date = $('#end_date').val();
        if (department_id == '' && project_id > 0) {
            // console.log("1 case");
            $('#project_id').val('');
            $('#project_category_id').val('');
            $('#is_critical').val('');
            $('#start_date').val('');
            $('#end_date').val('');
            project_id = '';
            project_category_id = '';
            is_critical = '';
            start_date = '';
            end_date = '';
        }
        $.ajax({
            type: "POST",
            url: "<?php echo base_url('Master/department_pro_list'); ?>",
            data: {
                department_id: department_id,
                project_id: project_id,
                is_critical: is_critical,
                project_category_id: project_category_id,
                start_date: start_date,
                end_date: end_date,
            },
            success: function(response) {
                response = JSON.parse(response);
                console.log("response", response);

                // console.log("project_category_id after rrr => ", project_category_id)
                $('#project_id').html(response.project_list_option);
                // $('#project_category_id').html(response.project_category_option);

                // searchMonitoringFilter();//repeat call thats why comment out 29 may 2025

                $('#is_critical').removeClass('disabledashboard');
                $('#start_date').removeClass('disabledashboard');
                $('#end_date').removeClass('disabledashboard');
                $('#project_category_id').removeClass('disabledashboard');
                // allProTimeLineGraph('');
                // allProTimeLineGraphDep(response.projectPhysicalProgress);
                // $('#projectPhysicalProgress').css('display', 'block');

                loadAjaxData("department");

            }
        })
    }

    function setCriticalDepartment() {
        var project_id = $("#project_id option:selected").val();

        $.ajax({
            type: "POST",
            url: "<?php echo base_url('Dashboard/getCriticalDepartment'); ?>",
            data: {
                project_id: project_id
            },
            success: function(response) {

                let responseParse = JSON.parse(response);
                // console.log(responseParse);
                $('#department_id').val(responseParse.data.department_id);
                $('.select2-selection__rendered').empty();
                var deptId = responseParse.data.department_id;
                if (Array.isArray(deptId)) {
                    deptId.forEach(function(value) {
                        var optionText = $('#department_id option[value="' + value + '"]').text();
                        $('.select2-selection__rendered').append('<li class="select2-selection__choice" title="' + optionText + '"><span class="select2-selection__choice__remove" role="presentation">x</span>' + optionText + '</li>');
                    });
                } else if (deptId) {
                    var optionText = $('#department_id option[value="' + deptId + '"]').text();
                    $('.select2-selection__rendered').append('<li class="select2-selection__choice" title="' + optionText + '"><span class="select2-selection__choice__remove" role="presentation">x</span>' + optionText + '</li>');
                }

                if (responseParse.data.is_critical == 1 || responseParse.data.is_critical == 0) {
                    $('#is_critical').val(responseParse.data.is_critical);
                } else {
                    $('#is_critical').val('');
                }

                if (responseParse.data.project_category_id > 0) {
                    // console.log("if case");
                    $('#project_category_id').val(responseParse.data.project_category_id);
                } else {
                    // console.log("case 3");
                    $('#project_category_id').val('');
                }


                if (responseParse.data.project_start_date != '') {
                    $('#start_date').val(responseParse.data.project_start_date);
                } else {
                    $('#start_date').val('');
                }

                if (responseParse.data.project_completion_date != '') {
                    $('#end_date').val(responseParse.data.project_completion_date);
                } else {
                    $('#end_date').val('');
                }


                if (responseParse.data.htmlProjectListFilter != '') {
                    // console.log(responseParse.data.htmlProjectListFilter);
                    $('#project_id').empty(); // Clear existing options
                    $('#project_id').append(responseParse.data.htmlProjectListFilter);
                }
            }
        })
    }
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

</html>