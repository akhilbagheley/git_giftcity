<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Project Plan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/dashhead'); ?>
    <!-- Summernote css -->
    <link rel="stylesheet" href="<?= base_url('assets/public/css/summernote-bs4.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/jquery-ui.css'); ?>" />
    <style>
        span#error_date1 {
            white-space: nowrap;
            position: relative;
            top: 5px;
            font-size: 11px;
        }

        .add_multiple_task {
            border: 1px dashed #ccc;
            padding: 10px 12px 10px 12px;
            margin-bottom: 15px !important;
            position: relative;
        }

        .add_subTask {
            padding: 2px 6px;
            font-size: 12px;
            z-index: 99;
        }

        .delete_subTask {
            padding: 2px 6px;
            font-size: 12px;
        }

        .activity_tabs {
            padding: 0;
        }

        .activity_tabs h4 {
            background: #d5ebff;
            color: #000;
            padding: 9px;
            margin-bottom: 0px !important;
            border-radius: 10px 10px 0px 0px;
        }

        #accordion ul {
            margin: 0;
        }

        #accordion ul.list-unstyled.product-list {
            overflow: hidden;
        }

        .card-header {
            background-color: white;
            padding: 5px 15px;
            position: relative;
        }

        #accordion ul li .card-body {
            padding: 5px 15px;
        }

        .task_internal_tabs {
            display: flex;
            align-items: center;
        }

        .datepicker {
            border: 1px solid #eff2f7;
            padding: 8px;
            z-index: 99999 !important;
        }

        .product-list li.active .card-header {
            background-color: #162f6a !important;
        }

        .product-list li.active .card-header h6 {
            color: #fff;
        }

        .product-list li.active .card-header h6 a {
            color: #fff !important;
            text-align: left;
        }

        .product-list li a {
            width: 100%;
            text-align: left !important;
        }

        .addTask_project_drop .bmd-form-group.form-group select {

            border: none;
            border-radius: 10px;
            padding: 2px !important;
            height: 29px;
            font-size: 12px;
        }

        .inner_tasks li a {
            color: #000;
        }

        .subTask ul {
            padding-left: 14px;
        }

        .subTask ul li {
            padding-left: 0;
            list-style: none;
        }

        .subTask ul li a {
            display: inherit;
            padding-left: 14px;
            text-align: left;
        }

        .subTask ul li.active {
            background: #ffc35f;
        }

        .subTask ul li.active a {
            color: #fff;
        }

        .subTask ul li::marker {
            display: none;
        }

        .add_delete_activity {
            display: flex;
            margin-bottom: 0;
            margin-left: 33px;
        }

        i.fas.fa-trash.color_red {
            margin-top: 10px;
        }

        .add_delete_activity li.list-inline-item:not(:last-child) {
            margin-right: 5px;
        }

        .row_append {
            width: 100%;
        }

        .padd-0 {
            padding: 0;
        }

        .appendRow {
            position: relative;
            left: 13px;
        }

        .card-body.message_data {
            color: #ccc;
            text-align: center;
            font-size: 17px;
            width: 600px;
            margin: auto;
        }

        .table-bordered thead td,
        .table-bordered thead th {
            font-size: 11px !important;
        }

        li#track_dropdown {
            display: grid;
        }

        /* li#stage_dropdown {
            display: grid;
        } */

        select#project_track_id {
            width: 167px !important;
            margin: 0 auto !important;
            text-align: left;
        }

        select#project_stage_id {
            margin: 0 auto;
            width: 100% !important;
            text-align: left;
            border: none;
            border-radius: 10px;
            padding: 2px !important;
            height: 29px;
            font-size: 12px;
        }

        select#project_id {
            width: 100% !important;
            text-align: left;
            margin: 0 auto;

            border: none;
            border-radius: 10px;
            padding: 2px !important;
            height: 29px;
            font-size: 12px;
        }

        .card-title {
            font-size: 14px;
            margin: 0 0 7px 0;
            font-weight: 500;
        }

        .addTask_project_drop {
            border: none !important;
        }

        .Start.Date {
            margin-left: 235px;
        }

        hr.taskhr {
            border: 1px solid #ff9f00;
            z-index: 1;
            position: relative;
            top: -28px;
        }

        hr.Projecthr {
            border: 1px solid #ff9f00;
            width: 80%;
            margin-left: 165px;
            margin-top: -33px;
            margin-bottom: 22px;
        }

        .add_multiple_task {
            border: none !important;
        }

        .custom-file-control,
        .form-control,
        .is-focused .custom-file-control,
        .is-focused .form-control {
            background: white !important;
            border: 1px solid #50a5f1;
        }

        .Left_Panel .card-2 {
            background: #D2DFFF !important;
            position: fixed;
            left: 0px;
            margin-left: 0px !important;
            width: 24.7%;
            overflow-y: auto;
            bottom: 0px;
            top: 0px;
        }

        .Left_Panel {
            background: #D2DFFF !important;
            height: auto !important;
        }

        ::-webkit-input-placeholder {
            color: #b4b4b4 !important;
        }

        ::-moz-placeholder {
            color: #b4b4b4 !important;
        }

        ::-ms-placeholder {
            color: #b4b4b4 !important;
        }

        ::placeholder {
            color: #8b8b8b !important;
        }

        input.form-control.form-control-sm {
            color: black !important;
        }

        input#project_title {
            color: black !important;
        }

        p.task-none {
            color: white !important;
        }

        .swal2-container .swal2-popup .swal2-actions .swal2-cancel {
            margin-bottom: 0;
            font-size: 11px !important;
            margin: 0 2px;
            text-transform: capitalize;
            font-weight: 500 !important;
            border-radius: 2px !important;
            background-color: #f1b44c !important;
        }

        .swal2-container .swal2-popup .swal2-actions .swal2-confirm {
            margin-bottom: 0;
            font-size: 11px !important;
            margin: 0 2px;
            text-transform: capitalize;
            font-weight: 500 !important;
            border-radius: 2px !important;
            background-color: #ff9f00;
            color: #ffffff;
        }

        .subTask ul {
            padding-left: 0px;
        }

        .subTask ul li.active a {
            padding-left: 38px;
        }

        .subTask ul li a {
            padding-left: 34px;
        }

        .Left_Panel .card {
            box-shadow: 0px 0px 0px 0px !important;
        }

        .addTask_project_drop select#project_id {
            width: 217px;
        }


        .treeview .btn-default {
            border-color: #e3e5ef;
        }

        .treeview .btn-default:hover {
            background-color: #f7faea;
            color: #bada55;
        }

        .treeview ul {
            list-style: none;
            padding-left: 30px;
        }

        .treeview ul li {
            padding: 15px 0px 0px 0;
            position: relative;
        }

        .treeview ul li:before {
            content: "";
            position: absolute;
            top: -26px;
            left: -31px;
            border-left: 2px dashed #a2a5b5;
            width: 1px;
            height: 100%;
            display: none;
        }

        .treeview ul li:after {
            content: "";
            position: absolute;
            border-top: 2px dashed #a2a5b5;
            top: 70px;
            left: -30px;
            width: 65px;
            display: none;
        }

        .treeview ul li:last-child:before {
            top: -22px;
            height: 90px;
        }

        .treeview>ul>li:after,
        .treeview>ul>li:last-child:before {
            content: unset;
        }

        .treeview>ul>li:before {
            top: 90px;
            left: 36px;
        }

        .treeview>ul>li:not(:last-child)>ul>li:before {
            content: unset;
        }

        .treeview>ul>li>.treeview__level:before {
            height: 60px;
            width: 60px;
            top: -9.5px;
            background-color: #54a6d9;
            border: 7.5px solid #d5e9f6;
            font-size: 22px;
            display: none;
        }

        .treeview>ul>li>ul {
            padding-left: 34px;
        }

        .treeview__level {
            padding: 7px;
            padding-left: 15px;
            display: inline-block;
            border-radius: 5px;
            font-weight: 700;
            border: 1px solid #e3e5ef;
            position: relative;
            z-index: 1;
            width: 100%;
        }

        .treeview__level:before {
            content: attr(data-level);
            position: absolute;
            left: -27.5px;
            top: -6.5px;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 55px;
            width: 55px;
            border-radius: 50%;
            border: 7.5px solid #eef6d5;
            background-color: #bada55;
            color: #fff;
            font-size: 20px;
            display: none;
        }

        .treeview__level-btns {
            margin-left: 15px;
            display: inline-block;
            position: relative;
        }

        .treeview__level .abc {
            position: absolute;
            display: none;
            transition: opacity 250ms cubic-bezier(0.7, 0, 0.3, 1);
        }

        .treeview__level .abc .btn-default {
            margin-left: 10px;
        }

        .treeview__level .level-same.in,
        .treeview__level .abc.in {
            /*display: block;*/
            display: inline-flex;
        }

        .treeview__level .level-same.in .btn-default,
        .treeview__level .level-sub.in .btn-default {
            background-color: #faeaea;
            color: #da5555;
        }

        .treeview__level .level-same {
            top: 0;
            left: 45px;
            width: max-content;
        }

        .treeview__level .level-sub {
            top: 42px;
            left: 0px;
            width: max-content;
        }

        .treeview__level .level-remove {
            /*display: none;*/
        }

        .treeview__level.selected {
            background-color: #f9f9fb;
            box-shadow: 0px 3px 15px 0px rgba(0, 0, 0, 0.10);
        }

        .treeview__level.selected .level-remove {
            display: inline-block;
        }

        .treeview__level.selected .level-add {
            display: none;
        }

        .treeview__level.selected .level-same,
        .treeview__level.selected .level-sub {
            display: none;
        }

        /*.treeview .level-title {
         cursor: pointer;
         user-select: none;
         }
         .treeview .level-title:hover {
         text-decoration: underline;
         }*/
        .treeview--mapview ul {
            justify-content: center;
            display: flex;
        }

        .treeview--mapview ul li:before {
            content: unset;
        }

        .treeview--mapview ul li:after {
            content: unset;
        }

        .col-form-label {
            display: block;
            width: 100%;
        }

        .tsk-lbl-err {
            color: red;
            margin-left: 350px;
        }

        /*.fix-width.pull-right {
            max-width: 160px;
            min-width: 125px;
            float: right;
        }*/
        .card.alert i {
            padding-left: 10px;
        }

        #activitySequenceUpdateCheck li{
            list-style-type: none;
        }

        .createBorderForEachLi{
            border-radius: 5px;
            border: 2px solid;
            height: 50px;
            background-color: #bbc1c1;
            list-style-type: none;
        }
    </style>
</head>

<body>
    <?php $this->load->view('common/dashheader'); ?>

    <main>
        <div class="page-header-view py-2 mb-2">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2>Add Project Plan</h2>
                </div>
            </div>
        </div>

        <div class="add-project-plan-view">
            <div class="container-fluid">
                <div class="project-plan-select addTask_project_drop">
                    <div class="form-group">
                        <label for="">Project</label>
                        <div class="input-group selectMultipleProjects multiple-selection-dropdown">
                            <select class="js-select2 form-control" name="project_id" id="project_id" multiple="multiple">
                                <option value=''>Select Project Name</option>
                                <?php
                                if (isset($user_projects) && !empty($user_projects)) {
                                    foreach ($user_projects as $project) { ?>
                                        <option value="<?= $project->project_id; ?>" data-encrypt="<?= encrypt($project->project_id); ?>"
                                        data-isVerifiedPlan="<?=getProjectPlanApprovalStatus($project->project_id)?>">
                                            <?= $project->project_title; ?></option>
                                <?php }
                                } ?>
                            </select>
                            <input type="hidden" name="project_task_id" id="project_task_id">
                        </div>
                        <span class="d-none" id="stage_dropdown"></span>
                    </div>
                    <div class="btn-toolbar justify-content-end">
                        
                        <button type="button" class="btn btn-success"
                            data-toggle="modal"
                            data-target="#add_new_task_model"
                            data-backdrop="static"
                            data-keyboard="false"
                            id="addBtnTask"
                            style="display:none;">
                            <i class="fas fa-plus-circle"></i>
                            <span class="btn-text">Add Task</span>
                        </button>

                        <button type="button" class="btn btn-warning" id="updateWeightage" style="display:none;">
                            <i class="fas fa-balance-scale"></i>
                            <span class="btn-text">Task/Sub-Task Weightage</span>
                        </button>

                        <!-- Back to Task List -->
                        <button type="button" class="btn btn-secondary" onclick="changeTask()" id="backBtnTask" style="display:none;">
                            <i class="fas fa-arrow-left"></i>
                            <span class="btn-text">Task List</span>
                        </button>

                        <!-- Add/Delete Activity -->
                        <button type="button" class="btn btn-danger" id="addBtnActivity" style="display:none;">
                            <i class="fas fa-tasks"></i>
                            <span class="btn-text">Add/Delete Activity</span>
                        </button>

                        <!-- Update Physical Progress -->
                        <a href="<?= base_url('taskactivity/projectprogress'); ?>" class="btn btn-info">
                            <i class="fas fa-chart-line"></i>
                            <span class="btn-text">Update Physical Progress</span>
                        </a>

                        <!-- View Project Plan -->
                        <button type="button" class="btn btn-primary" id="viewProjectPlan" style="display:none;">
                            <i class="fas fa-project-diagram"></i>
                            <span class="btn-text">View Project Plan</span>
                        </button>
                    </div>
                </div>
                <div class="row">




                    <div class=" card col-lg-12 mt-2 mb-1 row activitySection" style="display:none;">
                        <div class="col-md-3 " style="margin-top:0px!important;">
                            <div class=" p-2 ml-3">
                                <div class="text-center">
                                    <ul class="list-inline addTask_project_drop mt-0">
                                        <li class="">
                                            <div class="">
                                                <div class="card p-2"
                                                    style="background: none !important;border-radius: 10px;">
                                                    <div id="task_sidebar">
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-9 mt-2 mb-1">
                            <div class="row mb-2">
                                <div class="col-12">
                                    <div
                                        class="page-title-box d-flex align-items-center justify-content-between mt-1 mr-3">
                                        <h4 class="mb-0 font-size-18">Add/Delete Activity</h4>
                                        <div class="page-title-right">
                                            <ol class="breadcrumb m-0">
                                                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                                                <li class="breadcrumb-item active">Add/Delete Activity</li>
                                            </ol>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <hr class="Projecthr">
                            <div class="card-body message_data text-center" id="show_msg" style="color: #ccc">
                                <p><i class="fas fa-info-circle fa-4x"></i></p>
                                <?php if ($this->input->get('page')) { ?>
                                    <p>Select the Suvidha Centre name & corresponding stage from the drop down menu to
                                        assign ATS ticket
                                    </p>
                                <?php } else { ?>
                                    <p>Select the Project name & corresponding stage from the drop down menu to update the
                                        progress of an activity</p>
                                <?php } ?>
                            </div>
                            <div class="">
                                <div class="card-body1">
                                    <div id="ajax_view"></div>
                                    <div class="card-body row justify-content-end activity-form-next-btn"
                                        style="display: none">
                                        <div class="col-lg-12 text-right"
                                            style="position: absolute; right: 0; left: 0; height: 30px; bottom: 0px; ">
                                            <ul class="list-inline">
                                                <li class="list-inline-item">
                                                    <a class=" nextActivity" style="cursor: pointer;"
                                                        onclick="changeNextActivity(this)" id="next1">Next>></a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Task Section -->
                    <div class="col-lg-12">
                        <div class="taskSection card-project-progress" style="display:none;">
                            <div class="card-body1" id="AjaxtaskList">
                                <div id="ajax_view"></div>
                                <div class="card-body row justify-content-center activity-form-next-btn">
                                    <p><i class="fas fa-info-circle fa-4x"></i></p>
                                    <p>Select the Project name & corresponding stage from the drop down menu to
                                        edit, delete task or add dependency</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- ./Task Section -->




                </div>
                <!-- Add Task Modal -->
                <div id="add_task_model" class="modal fade simastha-modal" role="dialog">
                    <div class="modal-dialog">
                        <div class="modal-content" id="addTaskSameSub">

                        </div>
                    </div>
                </div>
                <!-- End Modal -->

                <div id="dependencies" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-md" style="max-width: 1024px">
                        <div class="modal-content">
                            <div class="modal-header" id="dpt_popup_header">
                            </div>
                            <div class="modal-body" style="max-height: 568px; overflow-y: auto;">
                                <div class="messageFullCont" id="dpt_popup_body">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add Task Modal -->
                <div id="add_new_task_model" class="modal fade simastha-modal" role="dialog">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header ">
                                <h5 class="modal-title text-light"> Add Task</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="col-md-12">
                                <div class="mt-3">
                                    <form action="" class="sm_inputs" id="add_tasks" enctype="multipart/form-data">
                                        <div class="card-body">
                                            <div class="treeview js-treeview topspace-20">
                                                <ul>
                                                    <li>
                                                        <div class="treeview__level" data-level="A">
                                                            <span class="level-title">
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <div class="form-group">
                                                                            <label for="" class="col-form-label">Task
                                                                                Name <span class="text-danger">*</span></label>
                                                                            <input type="text"
                                                                                class="inner form-control task1 task-inp"
                                                                                task-id="1" name="task[]"
                                                                                placeholder="Task Name" />
                                                                            <input type="hidden" class="taskId"
                                                                                name="taskId[]" value="1">
                                                                            <input type="hidden" class="taskParent"
                                                                                name="taskParent[]">
                                                                           
                                                                        </div>
                                                                    </div>
                                                                     <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label for="" class="col-form-label">Unit of Measurement <span class="text-danger">*</span>
                                                                            </label>
                                                                            <input type="text"
                                                                                class="inner form-control task-inp" id="task_unit_of_measurement"
                                                                                task-id="1" name="task_unit_of_measurement[]"
                                                                                placeholder="Unit of Measurement" />
                                                                            
                                                                           
                                                                        </div>
                                                                    </div>
                                                                     <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label for="" class="col-form-label">Target <span class="text-danger">*</span>
                                                                            </label>
                                                                            <input type="text"
                                                                                class="inner form-control task-inp" id="task_target"
                                                                                task-id="1" name="task_target[]"
                                                                                placeholder="Target" />
                                                                            
                                                                           
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group input-daterange input-group"
                                                                            data-provide="datepicker">
                                                                            <label for=""
                                                                                class="col-form-label taskDatelabel">Task
                                                                                Date <span class="text-danger">*</span></label>
                                                                            <i class="far fa-calendar-alt prefix2"></i>
                                                                            <input type="text"
                                                                                class="form-control taskStartDate1"
                                                                                placeholder="Start Date "
                                                                                name="taskStartDate[]" readonly />
                                                                            <i class="far fa-calendar-alt prefix2"></i>

                                                                            <input type="text"
                                                                                class="form-control taskEndDate1"
                                                                                placeholder="End Date " name="taskEndDate[]"
                                                                                readonly />
                                                                        </div>
                                                                    </div>
                                                                    <!-- <div class="col-md-4 mt-4">
                                                                    <div class="treeview__level-btns mt-3">
                                                                        <div class="btn btn-default btn-sm level-add"
                                                                            title="Add Task"><span
                                                                                class="fa fa-plus"></span></div>
                                                                        <div class="abc">
                                                                            <div
                                                                                class="btn btn-default btn-sm level-same">
                                                                                <span>Add Same Level</span>
                                                                            </div>
                                                                            <div
                                                                                class="btn btn-default btn-sm level-sub">
                                                                                <span>Add Sub Level</span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <span class="tsk-lbl-err tle1"></span>
                                                                </div> -->
                                                                </div>

                                                            </span>

                                                        </div>
                                                        <ul>

                                                        </ul>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="row justify-content-end mb-3">
                                            <div class="col-lg-12 text-center">
                                                <ul class="list-inline">
                                                    <li class="list-inline-item">
                                                        <img id="load_icon"
                                                            src="<?= base_url('assets/public/loading_icon.gif'); ?>"
                                                            class="menu-icon">
                                                        <a class="btn btn-primary createTask red-tooltip"
                                                            title="Click to Create Task" id="saveTasks">Create Task</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Modal -->
                <!-- RESET SEQUENCE Task Modal -->
                <div id="reset_task_model" class="modal fade simastha-modal" role="dialog">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header ">
                                <h5 class="modal-title text-light"> Reset Sequence</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <div  id="TaskListToResetSequence"> 
                                </div>
                            </div> 
                        </div>
                    </div>
                </div>
                <!-- End Modal -->
            </div>
        </div>
    </main>
<?php $this->load->view('common/dashfooter'); ?>

<?php $this->load->view('common/dashfoot'); ?>

<script src="<?= base_url('assets/public/js/summernote-bs4.min.js'); ?>"></script>
<script src="<?= base_url('assets/public/js/jquery.repeater.min.js'); ?>"></script>
<script src="<?= base_url('assets/public/js/task-create.init.js'); ?>"></script>
<script src="<?= base_url('assets/public/js/jquery-ui.js'); ?>"></script>
<script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>

<script>
    var scrollTop = 0;

    function changeNextActivity(e) {

        var active = $(".product-list li.active:last");
        console.log(active, "CURRENT");
        var next = '';
        var flag = 0;

        if ($(active).has("ul").length) {
            flag = 1;
            $(active).removeClass('active');
            if ($(active).has(".collapse").length) {
                $(active).find('.collapse').addClass('show');
            } else {
                $(active).find('ul:first').show();
            }
            $(active).find('ul li:first').addClass('active');
            active_task($(active).find('ul li:first').html(), 0);

        } else {
            flag = 0;
            active_task(active.html(), 0);
        }
        if (flag == 0) {
            if (active.hasClass('last_child')) {
                //active_task(active.html(),0);
                $('.collapse').removeClass('show');
                if (active.parent('ul').hasClass('mainlist')) {
                    next = active.parents('li').next('li');
                } else {
                    next = active.parent('ul').parent('li').next('li');
                }
                next.find('.collapse').addClass('show');


            } else {
                next = active.next('.product-list li.case').closest("ul li.case");
                next.find('.collapse').addClass('show');
            }

            if (next.length) {
                next.addClass('active');
                active_task(next.html(), 0);
                active.removeClass('active');
            }

            var commingNext = next.find('li:first').addClass('active');

            if ($(".product-list li.parent.last_child").hasClass('active')) {
                $('.activity-form-next-btn').hide();
            } else {
                $('.activity-form-next-btn').show();
            }

        }
        scrollTop = scrollTop + $('#accordion .product-list li.active').height();
        $('#accordion ul').animate({
            scrollTop: scrollTop
        });

        var lastActiveElement = $('ul.product-list > li.active');
        console.log(lastActiveElement, "lastActiveElement");
        var lastElement = (lastActiveElement.length - 1);
        lastActiveElement.each(function(index, element) {
            console.log(index, "SSELE");
            if (index != lastElement) {
                $(element).removeClass('active');
            }
        });
    }
</script>

<script>
    $(document).on("click", ".saveActivity", function() {
        project_id = $('#project_id option:selected').val();
        project_track_id = $('#project_track_id option:selected').val();
        project_task_id = $('#project_task_id').val();
        var activity_critical = $('#activity_critical').val();
        var a = 0;
        var error = 'no';
        $.each($(".activity_title"), function() {
            var activity_title = '';
            var unit_of_measurement = '';
            var target_value = '';

            var activity_start_date = '';
            var activity_end_date = '';
            a = $(this).attr('rowcount');
            activity_title = $('#activity_title' + a).val();
            unit_of_measurement = $('#unit_of_measurement' + a).val();
            target_value = $('#target_value' + a).val();
            activity_start_date = $('#activity_start_date' + a).val();
            activity_end_date = $('#activity_end_date' + a).val();

            if (activity_title == '') {
                $('#error_activity_title' + a).html('Please enter activity name');
                error = 'yes';
            } else {
                $('#error_activity_title' + a).html('');
            }

            // if (unit_of_measurement == '') {
            //     $('#error_unit_of_measurement' + a).html('Please enter unit of measurement');
            //     error = 'yes';
            // } else {
            //     $('#error_unit_of_measurement' + a).html('');
            // }
            
            if (unit_of_measurement == '') {
                $('#error_unit_of_measurement' + a).html('Please enter unit of measurement');
                error = 'yes';

            } else if (!/^[a-zA-Z0-9\s]+$/.test(unit_of_measurement)) {
                $('#error_unit_of_measurement' + a).html('Special characters are not allowed');
                error = 'yes';

            } else {
                $('#error_unit_of_measurement' + a).html('');
            }

            

            if (target_value == '') {
                $('#error_target_value' + a).html('Please enter target value');
                error = 'yes';
            } else {
                $('#error_target_value' + a).html('');
            }

            if (activity_start_date == '') {
                $('#error_date' + a).html('Please enter start date');
                error = 'yes';
            } else {
                $('#error_date' + a).html('');
            }

            if (activity_end_date == '') {
                $('#error_date' + a).html('Please enter start date');
                error = 'yes';
            } else {
                $('#error_date' + a).html('');
            }
            
        });
        if (error == 'yes') {
            return false;
        }

        var form = $('#insert_activity')[0];
        var myFormData = new FormData(form);
        myFormData.append('project_id', project_id);
        myFormData.append('project_track_id', project_track_id);
        myFormData.append('project_task_id', project_task_id);
        myFormData.append('action', 'insert_activity');
        if (error == 'no') {
            $.ajax({
                type: "POST",
                url: '<?= base_url('taskactivity/insert_activity'); ?>',
                data: myFormData,
                cache: false,
                processData: false,
                contentType: false,
                async: true,
                beforeSend: function() {
                    $(".saveActivity").hide();
                    $("#load_icon").show();
                },
                complete: function() {
                    $(".saveActivity").show();
                    $("#load_icon").hide();
                },

                success: function(response) {
                    var res = JSON.parse(response);
                    if (res.status == 1) {
                        $('.task-dynamic-' + project_task_id).trigger('click');
                        swal({
                            title: res.message,
                            html: '',
                            type: 'success'
                        }).then((result) => {
                            if (result.value) {}
                        })
                    } else if (res.status == 0) {
                        $('#error_date' + res.row_no).text(res.message);
                    } else {
                        $('.task-dynamic-' + project_task_id).trigger('click');
                        Swal.fire(
                            'Error',
                            res.message,
                            'error'
                        );
                    }
                }

            });

        }
    });

    $(document).ready(function() {
        $(".product-list li").click(function() {
            $(".product-list li").removeClass("active");
            $(this).addClass("active");
        });
        let headerHeight = $('.header-sticky').height();
        $('.Left_Panel .card-2.p-2.ml-3').css('top', headerHeight);
    });
</script>

<script>
    function changeToggle(e) {
        var $this = $(e);

        if ($this.next().hasClass('show')) {
            $this.next().removeClass('show');
            $this.next().slideUp(350);
        } else {
            $this.parent().parent().find('li .inner').removeClass('show');
            $this.parent().parent().find('li .inner').slideUp(350);
            $this.next().toggleClass('show');
            $this.next().slideToggle(350);
        }

    }
</script>
<script type="text/javascript">

    $('.input-daterange').datepicker({
        format: 'dd/mm/yyyy',
    });

    $(document).on('click', '.text-dark', function() {
        console.log($(this).parents('.parent').siblings().find(".collapse"));
        $(this).parents('.parent').siblings().find(".collapse").removeClass('show');

    });
</script>

<script>
    $('#project_id').change(function() {
    var isverifiedplan = $('#project_id option:selected').attr('data-isverifiedplan');
        if(isverifiedplan==1){
            $('#addBtnTask').hide()
            // $('#addBtnTask').attr('data-toggle','');
            // $('#addBtnTask').attr('data-target','');
            // $('#addBtnTask').attr('data-toggle','');
            // $('#addBtnTask').addClass('projectPlanVerified');
        }else{
            $('#addBtnTask').show()
            // $('#addBtnTask').attr('data-toggle','modal');
            // $('#addBtnTask').attr('data-target','#add_new_task_model');
            // $('#addBtnTask').attr('data-toggle','static');
            // $('#addBtnTask').removeClass('projectPlanVerified');
        }
        var project_id = $(this).val();
        var csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';
        var csrfName = $('.txt_csrfname').attr('name'); 
        $('.txt_csrfname').val(csrfHash); 
        // AJAX request
        $(".activity-form-next-btn").hide();
        $("#track_dropdown").html('');
        $('#ajax_view').html('');
        $("#task_sidebar").html('');
        loader(1)
        $.ajax({
            url: '<?= base_url('Taskactivity/projectStageAjax'); ?>',
            method: 'post',
            data: {
                project_id: project_id,
                [csrfName]: csrfHash
            },
            success: function(response) {
                
                loader(0)
                if (response == 0) {
                    $("#stage_dropdown").html('');
                    $("#track_dropdown").html('');
                } else {
                    $("#stage_dropdown").html(response['_html']);
                }
                changeTask()
            }
        });
    });
    //  Populating Projects Tracks


    // Need to click when activity is needed
    // $(document).on("change", "#project_stage_id", function() {
    $(document).on('click', '#addBtnActivity', function() {
        $(".activity-form-next-btn").hide();
        // var project_id = $(this).val();
        var project_id = $('#project_id option:selected').val();
        var project_stage_id = $('#project_stage_id option:selected').val();
        var csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';

        var csrfName = $('.txt_csrfname').attr('name'); // Value specified in $config['csrf_token_name']
        $('.txt_csrfname').val(csrfHash); // CSRF hash
        $('#ajax_view').html('');
        // AJAX request
        loader(1)
        $.ajax({
            url: '<?= base_url('Taskactivity/projectTracksAjax'); ?>',
            method: 'post',
            data: {
                project_id: project_id,
                project_stage_id: project_stage_id,
                [csrfName]: csrfHash
            },
            success: function(response) {
                loader(0)
                if (response == 0) {
                    $("#track_dropdown").html('');
                    $.ajax({
                        url: '<?= base_url('Taskactivity/projectTasksAjax'); ?>',
                        method: 'post',
                        data: {
                            project_id: project_id,
                            project_stage_id: project_stage_id
                        },
                        success: function(response) {
                            if ((project_id != '' && project_id != 0 && project_id !=
                                    '0') && (project_stage_id != '' &&
                                    project_stage_id != 0 && project_stage_id != '0')) {
                                $("#show_msg").hide();
                                $("#task_sidebar").html(response['_html']);
                                $(".activitySection").show();
                                $('#backBtnTask').show();
                                $(".taskSection").hide();
                                $('#addBtnTask').hide()
                                $(".first-active").trigger('click');
                                $("#collapse1").collapse('show');
                                if ($("p").hasClass('task-none')) {
                                    $(".activity-form-next-btn").hide();
                                } else {
                                    $(".activity-form-next-btn").show();
                                }
                            }
                        }
                    });
                } else {
                    $("#task_sidebar").html('');
                    $("#insert_activity").hide();
                    $("#track_dropdown").html(response['_html']);
                }
            }
        });
    });

    function changeTask(e) {
        // var project_track_id = $(e).val();
        var project_track_id = 0;
        project_track_id = $('#project_track_id option:selected').val();
        var isverifiedplan = $('#project_id option:selected').attr('data-isverifiedplan');
        var project_id = $('#project_id option:selected').val();
        var project_stage_id = $('#project_stage_id option:selected').val();
        
        var csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';
        var csrfName = $('.txt_csrfname').attr('name');
        $('.txt_csrfname').val(csrfHash); 
        $('#ajax_view').html('');
        
        loader(1)
        $.ajax({
            url: '<?= base_url('Taskactivity/editTasksAjaxList'); ?>',
            method: 'post',
            data: {
                project_track_id: project_track_id,
                project_id: project_id,
                project_stage_id: project_stage_id
            },
            success: function(response) {
                $("#AjaxtaskList").html(response['_html']);
                loader(0)
                $(".taskSection").show();
                $('.activitySection').hide();
                console.log(isverifiedplan,' isverifiedplan isverifiedplan ')
                if(isverifiedplan==1){
                    $("#addBtnTask").hide();
                    console.log(' hide hua')
                }else{
                    $("#addBtnTask").show();
                    console.log(' hide nhi hua')
                }
                $('#backBtnTask').hide();
                if (response['is_task'] == 'yes') {
                    $("#addBtnActivity").show();
                    $('#updateWeightage').show();
                    $('#viewProjectPlan').show();
                } else {
                    $("#addBtnActivity").hide();
                    $('#updateWeightage').hide();
                    $('#viewProjectPlan').hide();
                }
               
                if(isverifiedplan==1){
                    var taskactionables = $('#AjaxtaskList').find('tbody').find('#actionableData');
                    taskactionables.each(function(index,htmlele){
                        $(htmlele).find('#addnewtaskpopup').attr('data-toggle','');
                        $(htmlele).find('#addnewtaskpopup').attr('data-toggle','');
                        $(htmlele).find('#addnewtaskpopup').attr('onclick','');
                        $(htmlele).find('#addnewtaskpopup').addClass('projectPlanVerified');

                        $(htmlele).find('#deletetaskpopup').removeAttr('onclick');
                        $(htmlele).find('#deletetaskpopup').addClass('projectPlanVerified');

                        $(htmlele).find('#showtaskdependenciespopup').attr('data-toggle','');
                        $(htmlele).find('#showtaskdependenciespopup').attr('data-toggle','');
                        $(htmlele).find('#showtaskdependenciespopup').attr('onclick','');
                        $(htmlele).find('#showtaskdependenciespopup').addClass('projectPlanVerified');
                    })
                }
            }
        });
    }

    //  Populating Projects Tasks
    function changeTrack(e) {
        //var project_track_id = $(e).val();
        var project_track_id = 0;
        project_track_id = $('#project_track_id option:selected').val();
        var project_id = $('#project_id option:selected').val();
        var project_stage_id = $('#project_stage_id option:selected').val();
        var csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';
        var csrfName = $('.txt_csrfname').attr('name'); // Value specified in $config['csrf_token_name']
        $('.txt_csrfname').val(csrfHash); // CSRF hash
        $('#ajax_view').html('');
        // AJAX request
        $.ajax({
            url: '<?= base_url('Taskactivity/projectTasksAjax'); ?>',
            method: 'post',
            data: {
                project_track_id: project_track_id,
                project_id: project_id,
                project_stage_id: project_stage_id,
                [csrfName]: csrfHash
            },
            success: function(response) {
                $("#show_msg").hide();
                $("#task_sidebar").html(response['_html']);
                $(".first-active").trigger('click');
                $("#collapse1").collapse('show');
                if ($("p").hasClass('task-none')) {
                    $(".activity-form-next-btn").hide();
                } else {
                    $(".activity-form-next-btn").show();
                }

            }
        });
    }


    function active_task(e, active = 1) {
        $('.activity-form-next-btn').show();
        var isverifiedplan = $('#project_id option:selected').attr('data-isverifiedplan');
        console.log(e, "ACTIVE CURRENT")
        var level = $(e).attr('data-subtask-count');
        var task_id = $(e).attr('data-task-id');
        // alert(task_id, "OUTER")
        if (!task_id) {
            // console.log($(e).find("li").length,"SS");
            if (!$(e).find("li").length) {
                // alert("dd")
                task_id = $(e).find('a').attr('data-task-id');
                level = $(e).find('a').attr('data-subtask-count');
                // alert(task_id, "INNER");
            } else {
                task_id = $(e).find('li').find('a').attr('data-task-id');
                level = $(e).find('li').find('a').attr('data-subtask-count');
                
            }
        }
        if (active == 1) {
            toggle_active_class(e);
        }

        if (level == 0) {
            loader(1)
            $.ajax({
                url: '<?= base_url('taskactivity/getActivityListAjax'); ?>',
                method: 'post',
                data: {
                    task_id: task_id,
                    delete_edit_option: 'delete',
                },
                success: function(response) {
                    $("#ajax_view").html(response['_html']);
                    loader(0)
                    if(isverifiedplan==1){
                        var allActivityEle = $('#activitySequenceUpdateCheck').find('#actionableData');
                        allActivityEle.each(function(indexs,activity){
                            $(activity).find('#deleteActivitypopup').attr('onclick','')
                            $(activity).find('#deleteActivitypopup').addClass('projectPlanVerified')
                        })
                    }
                }
            });
            $('#project_task_id').val(task_id);;
        } else {
            $("#ajax_view").html('');
        }
    }



    function delete_activity(activity_id, project_task_id) {
        swal({
            title: 'Are you sure you want to delete?',
            text: "",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Delete'
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    url: '<?= base_url('taskactivity/deleteActivity'); ?>',
                    type: 'POST',
                    data: {
                        activity_id: activity_id
                    },
                    success: function(response) {
                        var res = JSON.parse(response);
                        if (res.status == 1) {
                            swal(
                                '',
                                res.message,
                                'success'
                            )
                            $('.task-dynamic-' + project_task_id).trigger('click');
                            // $('#activity_tr_'+activity_id).remove();
                            //jQuery("#tab3-tab").trigger("click");
                        } else {
                            swal("", res.message);
                        }
                    }
                });
            }
        })
    }

    function toggle_active_class(e) {
        $(".product-list *").removeClass('active');
        $(e).parent().addClass('active');
        $(e).parents('li.parent').addClass('active');

    }
    $(document).on("blur", ".activity_ref_id", function(e) {
        e.preventDefault();
        /* $(this).parent('div').find('span').text('testing');*/
    });

    $(".js-select2").select2({
        dropdownAutoWidth: true,
        allowClear: true,
        selectOnClose: false,
        placeholder: "Select Project",
        multiple: false,
    });
    $(document).ready(function() {
        $(document).on('click', '.task-title', function() {
            var parentLi = $(this).parents('li:first');
            $(this).parents(".card:first").toggleClass('active');
            $(this).parents(parentLi).siblings().children(".card").removeClass('active');
            console.log(parentLi, "parentLi");
            parentLi.find('ul:first').slideToggle();
            parentLi.siblings().children("ul.collapse").slideUp();
        });
        let headerHeight = $('.header-sticky').height();
        $('.Left_Panel .card-2').css('top', headerHeight);
    });
    $('#addBtnTask').on('click', function() {
        $('#addTaskForm').fadeIn();
        $('#projectTaskListGrid').fadeOut();
        document.getElementById("add_tasks").reset();
    });

    function deleteTask(project_task_id) {
        swal({
            title: 'Are you sure you want to delete?',
            text: "",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Delete'
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    url: '<?= base_url('taskactivity/deleteTasks'); ?>',
                    type: 'POST',
                    data: {
                        project_task_id: project_task_id
                    },
                    success: function(response) {
                        var res = JSON.parse(response);
                        if (res.status == 1) {
                            swal(
                                '',
                                res.message,
                                'success'
                            )
                            $('.task-dynamic-' + project_task_id).remove();
                            var sno = $('.sno');
                            sno.each(function(i, v) {
                                $(v).text(i + 1);
                            })

                        } else {
                            swal("", res.message);
                        }
                    }
                });
            }
        })
    };

    $(document).on('change', '#isSubTask', function() {
        if ($(this).is(':checked')) {
            $('#subTaskDetails').show();
        } else {
            $('#subTaskDetails').hide();
        }
    });
    $(document).on('change', '#isDependency', function() {
        if ($(this).is(':checked')) {
            $('#dependencyTaskDetails').show();
        } else {
            $('#dependencyTaskDetails').hide();
        }
    });
    $("#addTasksSameSub").show();
    $("#load_icon2").hide();

    function addTaskPopup(task_id, position) {
        //alert(task_id);
        if (task_id) {
            $.ajax({
                url: '<?= base_url('Taskactivity/addTaskFromPopup'); ?>',
                //url: '<?= base_url('Taskactivity/taskDependenciesPopup'); ?>',
                method: 'post',
                data: {
                    task_id: task_id,
                    position: position
                },
                success: function(response) {
                    $("#addTaskSameSub").html(response['_html']);
                }
            });
        }
    }

    $(function() {
        var count = 1;
        var parent_id = '';
        var sameLevel = '';
        var subLevel = '';
        let treeview = {
            resetBtnToggle: function() {
                $(".js-treeview")
                    .find(".level-add")
                    .find("span")
                    .removeClass()
                    .addClass("fa fa-plus");
                $(".js-treeview")
                    .find(".level-add")
                    .siblings()
                    .removeClass("in");
            },
            addSameLevel: function(target) {
               
                let ulElm = target.closest("ul");
                let sameLevelCodeASCII = target
                    .closest("[data-level]")
                    .attr("data-level")
                    .charCodeAt(0);
                ulElm
                    .children("li:last-child")
                    .find("[data-level]")
                    .attr("data-level", String.fromCharCode(sameLevelCodeASCII));
                var level = target.closest("[data-level]").attr("data-level");

                if (level == "A") {
                   
                    count = count + 1;
                    var parent_id = target.closest(".treeview__level").find('.taskParent').val();
                    var sameLevel = '<li> <div class="treeview__level" data-level="A"> <span class="level-title"> <div class="row"> <div class="col-md-12"> <div class="form-group"> <label for="" class="col-form-label">Task Name</label> <input type="text" class="inner form-control task-inp" task-id="' + count + '" name="task[]" placeholder="Task Name"/><input type="hidden" class="taskId" name="taskId[]" value="' + count + '"> <input type="hidden" class="taskParent" name="taskParent[]" value="' + parent_id + '"> </div> </div><div class="col-md-4"> <div class="form-group "> <label for="" class="col-form-label">Unit of Measurement</label> <input type="text" class="form-control task_unit_of_measurement" placeholder="Unit of Measurement" name="task_unit_of_measurement[]" />  </div></div>  <div class="col-md-4"> <div class="form-group "> <label for="" class="col-form-label">Task Target</label> <input type="text" class="form-control task_target" placeholder="Task Target" name="task_target[]"  /> </div></div><div class="col-md-4"> <div class="form-group input-daterange input-group" data-provide="datepicker"> <label for="" class="col-form-label">Task Date</label> <input type="text" class="form-control taskStartDate" placeholder="Start Date" name="taskStartDate[]" readonly /> <input type="text" class="form-control taskEndDate" placeholder="End Date" name="taskEndDate[]" readonly /> </div> </div> </div> </span> <div class="treeview__level-btns sub_task_floors"> <div class="btn btn-default btn-sm level-add" data-toggle="tooltip" title="Add Task"><span class="fa fa-plus"></span></div> <div class="btn btn-default btn-sm level-remove" data-toggle="tooltip" title="Delete Task"><span class="fa fa-trash text-danger"></span></div> <div class="abc"> <div class="btn btn-default btn-sm level-same"><span>Add Same Level</span></div> <div class="btn btn-default btn-sm level-sub"><span>Add Sub Level</span></div> </div> </div> <span class="tsk-lbl-err tle' + count + '"></span> <div class="tab-pane filter_floors_services" style="display: none;"> <div class="table-responsive"> <table class="table table-hover table_cust offers_table table-bordered" id="listCustomerTable"> <thead> <tr class="bg-grey"> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Ground Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> First Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Second Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Third Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Fourth Floor </div> </span> </th> </tr> </thead> <tbody> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> </tr> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> </tr> </tbody> </table> </div> </div> </div> <ul class="subtasks"> </ul> </li>';
                    ulElm.append(sameLevel);
                } else {
                    count = count + 1;

                    var parent_id = target.closest(".treeview__level").find('.taskParent').val();

                    var subLevel = '<li> <div class="treeview__level" data-level="A"> <span class="level-title"> <div class="row"> <div class="col-md-12"> <div class="form-group"> <label for="" class="col-form-label">Task Name</label> <input type="text" class="inner form-control task-inp" task-id="' + count + '" name="task[]" placeholder="Task Name"/><input type="hidden" class="taskId" name="taskId[]" value="' + count + '"> <input type="hidden" class="taskParent" name="taskParent[]" value="' + parent_id + '"> </div> </div><div class="col-md-4"> <div class="form-group "> <label for="" class="col-form-label">Unit of Measurement</label> <input type="text" class="form-control task_unit_of_measurement" placeholder="Unit of Measurement" name="task_unit_of_measurement[]" />  </div></div>  <div class="col-md-4"> <div class="form-group "> <label for="" class="col-form-label">Task Target</label> <input type="text" class="form-control task_target" placeholder="Task Target" name="task_target[]"  /> </div></div><div class="col-md-4"> <div class="form-group input-daterange input-group" data-provide="datepicker"> <label for="" class="col-form-label">Task Date</label> <input type="text" class="form-control taskStartDate" placeholder="Start Date" name="taskStartDate[]" readonly /> <input type="text" class="form-control taskEndDate" placeholder="End Date" name="taskEndDate[]" readonly /> </div> </div> </div> </span> <div class="treeview__level-btns sub_task_floors"> <div class="btn btn-default btn-sm level-add" data-toggle="tooltip" title="Add Task"><span class="fa fa-plus"></span></div> <div class="btn btn-default btn-sm level-remove" data-toggle="tooltip" title="Delete Task"><span class="fa fa-trash text-danger"></span></div> <span style="display:none;"><div class="btn btn-default btn-sm toogleFloors" data-toggle="tooltip" title="Add Floors"><span class="fa fa-plus-square"> </span> </div></span> <div class="abc"> <div class="btn btn-default btn-sm level-same"><span>Add Same Level</span></div> <div class="btn btn-default btn-sm level-sub"><span>Add Sub Level</span></div> </div> </div><span class="tsk-lbl-err tle' + count + '"></span> <div class="tab-pane filter_floors_services" style="display: none;"> <div class="table-responsive"> <table class="table table-hover table_cust offers_table table-bordered" id="listCustomerTable"> <thead> <tr class="bg-grey"> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Ground Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> First Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Second Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Third Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Fourth Floor </div> </span> </th> </tr> </thead> <tbody> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> </tr> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> </tr> </tbody> </table> </div> </div> </div> <ul class="subtasks"> </ul> </li>';
                    ulElm.append(subLevel);
                }
            },
            addSubLevel: function(target) {

                let liElm = target.closest("li");
                let nextLevelCodeASCII = liElm.find("[data-level]").attr("data-level").charCodeAt(0) + 1;

                count = count + 1;
                var parent_id = target.closest(".treeview__level").find('.task-inp').attr('task-id');

                var subLevel = '<li> <div class="treeview__level" data-level="A"> <span class="level-title"> <div class="row"> <div class="col-md-12"> <div class="form-group"> <label for="" class="col-form-label">Task Name</label> <input type="text" class="inner form-control task-inp" task-id="' + count + '" name="task[]" placeholder="Task Name"/> <input type="hidden" class="taskId" name="taskId[]" value="' + count + '"> <input type="hidden" class="taskParent" name="taskParent[]" value="' + parent_id + '"> </div> </div><div class="col-md-4"> <div class="form-group "> <label for="" class="col-form-label">Unit of Measurement</label> <input type="text" class="form-control task_unit_of_measurement" placeholder="Unit of Measurement" name="task_unit_of_measurement[]" />  </div></div>  <div class="col-md-4"> <div class="form-group "> <label for="" class="col-form-label">Task Target</label> <input type="text" class="form-control task_target" placeholder="Task Target" name="task_target[]"  /> </div></div><div class="col-md-4"> <div class="form-group input-daterange input-group" data-provide="datepicker"> <label for="" class="col-form-label">Task Date</label> <input type="text" class="form-control taskStartDate" placeholder="Start Date" name="taskStartDate[]" readonly /> <input type="text" class="form-control taskEndDate" placeholder="End Date" name="taskEndDate[]" readonly /> </div> </div> </div> </span> <div class="treeview__level-btns sub_task_floors"> <div class="btn btn-default btn-sm level-add" data-toggle="tooltip" title="Add Task"><span class="fa fa-plus"></span></div> <div class="btn btn-default btn-sm level-remove" data-toggle="tooltip" title="Delete Task"><span class="fa fa-trash text-danger"></span></div> <span style="display:none;"><div class="btn btn-default btn-sm toogleFloors" data-toggle="tooltip" title="Add Floors"><span class="fa fa-plus-square"> </span> </div></span> <div class="abc"> <div class="btn btn-default btn-sm level-same"><span>Add Same Level</span></div> <div class="btn btn-default btn-sm level-sub"><span>Add Sub Level</span></div> </div> </div><span class="tsk-lbl-err tle' + count + '"></span> <div class="tab-pane filter_floors_services" style="display: none;"> <div class="table-responsive"> <table class="table table-hover table_cust offers_table table-bordered" id="listCustomerTable"> <thead> <tr class="bg-grey"> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Ground Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> First Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Second Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Third Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Fourth Floor </div> </span> </th> </tr> </thead> <tbody> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> </tr> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> </tr> </tbody> </table> </div> </div> </div> <ul class="subtasks"> </ul> </li>';

                liElm.children("ul").append(subLevel);
                liElm.children("ul").find("[data-level]")
                    .attr("data-level", String.fromCharCode(nextLevelCodeASCII));
            },
            removeLevel: function(target) {
                target.closest("li").remove();

            }
        };

        var i = 0;
        $(document).on("click", ".level-add", function() {
            i++;
            $('.filter_floors_services').addClass('filter_floors_services' + i);
            $(this).find("span").toggleClass("fa-plus").toggleClass("fa-times text-danger");
            $(this).parent('.treeview__level-btns').find('.abc').toggleClass("in");
        });
        // Add same level
        $(document).on("click", ".level-same", function() {
            treeview.addSameLevel($(this));
            treeview.resetBtnToggle();
        });

        // Add sub level
        $(document).on("click", ".level-sub", function() {
            treeview.addSubLevel($(this));
            treeview.resetBtnToggle();
            var ele = $(this).parents('.sub_task_floors').find('.toogleFloors').css('display', 'none');
            $(this).parents('.sub_task_floors').parent().find('.filter_floors_services').css('display', 'none');
            console.log(ele)
        });
        // Remove Level
        $(document).on("click", ".level-remove", function() {
            var pElement = $(this).parents('.subtasks').parent().find('.treeview__level:first').find('.toogleFloors ').css('display', 'inline');
            treeview.removeLevel($(this));
        });
    });
</script>
<script>
    $("#saveProduct").show();
    $("#load_icon").hide();
    /* ==================Add Bulk Task here =============================  */
    $(document).on("click", "#saveTasks", function() {
        var track = $('#project_track_id').val();
        var project_stage_id = $('#project_stage_id').val();
        var project_id = $('#project_id').val();
        var task1 = $('.task1').val();
        var task_unit_of_measurement = $('#task_unit_of_measurement').val();
        var task_target = $('#task_target').val();
        var taskStartDate1 = $('.taskStartDate1').val();
        $("#err_global").html('');
        $(".tsk-lbl-err").html('');

        // if (project_id == '') {
        //     $("#project_id").focus();
        //     $("#err_global").html('Please select project name.');
        //     return false;
        // } else {
        //     $('#err_global').html('');
        // }
        // if (project_stage_id == '') {
        //     $("#project_stage_id").focus();
        //     $("#err_global").html('Please select stage name.');
        //     return false;
        // } else {
        //     $('#err_global').html('');
        // }
        // if (track == 0) {
        //     $("#project_track_id").focus();
        //     $("#err_global").html('Please select track name.');
        //     return false;
        // } else {
        //     $('#err_global').html('');
        // }
        // if (task1 == '') {
        //     $(".task1").focus();
        //     $(".tle1").html('Please enter task name.');
        //     return false;
        // } else {
        //     $('#err_global').html('');
        // }
        // if (taskStartDate1 == '') {
        //     $(".taskStartDate1").focus();
        //     $(".tle1").html('Please enter task start date.');
        //     return false;
        // } else {
        //     $('#err_global').html('');
        // }

        if (project_stage_id == '') {
            $("#project_stage_id").focus();
            swal({
                title: "Required!",
                text: "Please select stage name.",
                type: "error",
                confirmButtonColor: "#DD6B55"
            });
            return false;
        }

        // Validation: Track Name
        if (track == 0 || track == '') {
            $("#project_track_id").focus();
            swal({
                title: "Required!",
                text: "Please select track name.",
                type: "error",
                confirmButtonColor: "#DD6B55"
            });
            return false;
        }

        // Validation: Task Name
        if (task1 == '') {
            $(".task1").focus();
            swal({
                title: "Required!",
                text: "Please enter task name.",
                type: "error",
                confirmButtonColor: "#DD6B55"
            });
            return false;
        }
        if (task_unit_of_measurement == '') {
            $("#task_unit_of_measurement").focus();
            swal({
                title: "Required!",
                text: "Please enter Unit of Measurement.",
                type: "error",
                confirmButtonColor: "#DD6B55"
            });
            return false;
        }

         if (task_target == '') {
            $("#task_target").focus();
            swal({
                title: "Required!",
                text: "Please enter task target.",
                type: "error",
                confirmButtonColor: "#DD6B55"
            });
            return false;
        }

        // Validation: Start Date
        if (taskStartDate1 == '') {
            $(".taskStartDate1").focus();
            swal({
                title: "Required!",
                text: "Please enter task start date.",
                type: "error",
                confirmButtonColor: "#DD6B55"
            });
            return false;
        }
        //return false;
        var msg = 'Task added successfully.'
        var form = $('#add_tasks')[0];
        var myFormData = new FormData(form);
        myFormData.append('action', 'add');
        myFormData.append('project_id', project_id);
        myFormData.append('project_stage_id', project_stage_id);
        $("#saveTasks").hide();
        $("#load_icon").show();
        $.ajax({
            type: "POST",
            url: '<?php echo base_url('taskactivity/save_bulk_task'); ?>',
            data: myFormData,
            cache: false,
            processData: false,
            contentType: false,
            async: true,
            success: function(response) {
                var res = JSON.parse(response);
                console.log(res.row_no);
                if (res.error == 0) {
                    swal({
                        title: msg,
                        html: '',
                        confirmButtonColor: "#0f9200",
                        type: 'success'
                    }).then((result) => {
                        if (result.value) {
                            changeTask();
                            $('#add_new_task_model').modal('hide');
                        }
                    })
                } else {
                    //alert('Network Issue');
                    $("#saveTasks").show();
                    $("#load_icon").hide();
                    $(".tle" + res.row_no).focus();
                    $(".tle" + res.row_no).html(res.message);
                }
                $("#saveTasks").show();
                $("#load_icon").hide();

            },
            error: function(response) {
                console.log(response);
            }
        });

    });
    $(document).on("click", "#addTasksSameSub", function() {
        var position_on = $('#position_on').val();

        $("#err_global").html('');
        $(".tsk-lbl-err").html('');

        var msg = 'Task added successfully.'
        var form = $('#add_tasks')[0];
        var myFormData = new FormData(form);
        myFormData.append('action', 'add');
        $("#addTasksSameSub").hide();
        $("#load_icon2").show();
        $.ajax({
            type: "POST",
            url: '<?php echo base_url('taskactivity/popup_save_bulk_task'); ?>',
            data: myFormData,
            cache: false,
            processData: false,
            contentType: false,
            async: true,
            success: function(response) {
                var res = JSON.parse(response);
                console.log(res.row_no);
                if (res.error == 0) {
                    swal({
                        title: msg,
                        html: '',
                        confirmButtonColor: "#0f9200",
                        type: 'success'
                    }).then((result) => {
                        if (result.value) {
                            $('#add_task_model').modal('hide');
                            changeTask()
                        }
                    })
                } else {
                    $("#addTasksSameSub").show();
                    $("#load_icon2").hide();
                    $(".tle" + (res.row_no)).focus();
                    $(".tle" + (res.row_no)).html(res.message);
                }
                $("#addTasksSameSub").show();
                $("#load_icon2").hide();

            },
            error: function(response) {
                console.log(response);
            }
        });

    });

    function showDependencies(task_id) {
        if (task_id) {
            $.ajax({
                url: '<?= base_url('Taskactivity/taskDependenciesPopup'); ?>',
                method: 'post',
                data: {
                    task_id: task_id
                },
                success: function(response) {
                    $('.dependencies-from-wrapper').empty();
                    $("#dpt_popup_header").html(response['_header']);
                    $("#dpt_popup_body").html(response['_body']);
                    projectData = response['_projects'];
                    $('.projects').trigger('change');
                    setTimeout(() => {
                        $('.stage').trigger('change');
                        $('.stage').hide();
                    }, 200);
                }
            });
        }
    }
    $(document).on('click', '.btn-dependencies', function(e) {
        $('.dependencies-from-wrapper-main').slideToggle();
        $(".js-select2").select2({
            placeholder: "Select Tasks/Sub-Tasks",
            allowClear: true
        });
    });

    $(document).on('click', '#fold_p', function() {
        $("#fold_p").fadeOut(function() {
            $("#fold_p").html(($("#fold_p").html() ==
                    '<i class="fas fa-plus"></i> Add Dependencies') ?
                '<i class="fas fa-minus"></i> Remove Dependencies' :
                '<i class="fas fa-plus"></i> Add Dependencies').fadeIn();
            if ($("#fold_p").html() == '<i class="fas fa-plus"></i> Add Dependencies') {
                $("#textChange").html(
                    "Click on the Add Dependency icon to map the task of the dependent project with this task."
                )
            } else {
                $("#textChange").html(
                    "Click on the Plus icon to map the more task of the dependent project with this task."
                )
            }
        })
    })

    var unique_ref = 0;
    var addRowElement = '';
    $(document).ready(function() {
        var append = 'no';
        $(document).on("click", ".add_to_this", function() {
            var parentElement = $('.project-row').length;
            var nextIndex = parentElement;
            unique_ref = unique_ref + 1;
            addRowElement = '<div class="row project-row project-row-' + nextIndex +
                '" data-row="' + nextIndex +
                '"><div class="col-md-11"> <div class="row"> <div class="col-md-4"> <div class="form-group"> <select class="form-control projects project-' +
                nextIndex + '" name="project[]">' + projectData +
                '</select><span class="error" style="color:red" > </span> </div> </div> <div class="col-md-4"> <div class="form-group"> <select class="form-control track track-' +
                nextIndex +
                '" name="track[]"><option value="0">Select Track</option> </select> </div> </div> <div class="col-md-4"> <input type="hidden" name="unique_ref[]" value="' +
                unique_ref +
                '"><div class="form-group"> <select class="form-control js-select2 task task-' +
                nextIndex + '" name="task[' + unique_ref +
                '][]" multiple="multiple" > <option value="0">Select Task</option></select> </select> </div> </div> </div> </div> <div class="col-md-1"> <div class="form-group"> <a href="javascript:void(0)" class="btn text-danger"><i class="fas fa-trash-alt"></i></a> </div> </div></div>'
            //alert(parentElement);
            $('.dependencies-from-wrapper').append(addRowElement);
            $(".js-select2").select2({
                placeholder: "Select Tasks",
                allowClear: true
            });
        })
        // TO DELETE ELEMENT
        $(document).on('click', '.text-danger', function() {
            var parentElement = $(this).parents('.project-row').remove();
        });

        // ON CHANGE GET DEPENDENT DATA OF TRACK AND TASK
        $(document).on('change', '.projects', function() {

            var ele = $(this);
            // alert(ele.val());
            var parentElement = $(this).parents('.project-row').index();
            var project_id = $(this).val();
            //alert(project_id);
            var type = "TASKANDTRACKSTAGE";
            if (project_id != 0 && project_id != "" && project_id != "0") {
                ele.parents('.project-row').find('.stage-' + parentElement).html("");
                ele.parents('.project-row').find('.track-' + parentElement).html("");
                ele.parents('.project-row').find('.task-' + parentElement).html("");
                ele.parents('.form-group').find('span').text("");
                $.ajax({
                    url: '<?= base_url('Taskactivity/taskandtrackdata'); ?>',
                    method: 'post',
                    data: {
                        project_id: project_id,
                        type: type
                    },
                    success: function(response) {
                        response = JSON.parse(response);
                        console.log(response);
                        if (response.status) {
                            //console.log(ele.parents('.project-row').find('.track-'+parentElement));
                            if (response.stageHTML != 0) {
                                ele.parents('.project-row').find('.stage-' +
                                    parentElement).html(response.stageHTML);
                                ele.parents('.project-row').find('.stage-' +
                                    parentElement).css('background', '');
                            } else {
                                ele.parents('.project-row').find('.stage-' +
                                        parentElement).prop('readonly', "readonly")
                                    .css('background', '#eae3e3');
                            }
                        } else {
                            ele.parents('.project-row').find('.stage-' +
                                parentElement).html(
                                "<option value='0'>Select Stage</option>");
                            ele.parents('.project-row').find('.stage-' +
                                parentElement).html(
                                "<option value='0'>Select Stage</option>");
                        }
                    }
                });
            } else {
                ele.parents('.project-row').find('.track-' + parentElement).html(
                    "<option value='0'>Select Track</option>");
                ele.parents('.project-row').find('.task-' + parentElement).html(
                    "<option value='0'>Select Task</option>");
            }
        });
        $(document).on('change', '.stage', function() {

            var ele = $(this);
            //alert(ele.val());
            var parentElement = $(this).parents('.project-row').index();
            var stage_id = $(this).val();

            var selectedTask = $('#project_task_id_new').val();
            //alert(project_id);
            var project_id = $(this).parents('.project-row').find('.projects').val();
            var type = "TASK";
            if (stage_id != 0 && stage_id != "" && stage_id != "0") {
                ele.parents('.project-row').find('.track-' + parentElement).html(
                    "<option value='0'>Select Track</option>");
                ele.parents('.project-row').find('.task-' + parentElement).html(
                    "<option value='0'>Select Task</option>");
                ele.parents('.form-group').find('span').text("");
                $.ajax({
                    url: '<?= base_url('Taskactivity/taskandtrackdata'); ?>',
                    method: 'post',
                    data: {
                        project_id: project_id,
                        stage_id: stage_id,
                        selectedTask: selectedTask,
                        type: type
                    },
                    success: function(response) {
                        response = JSON.parse(response);
                        console.log(response);
                        if (response.status) {
                            //console.log(ele.parents('.project-row').find('.track-'+parentElement));
                            if (response.trackHTML != 0) {
                                ele.parents('.project-row').find('.track-' +
                                    parentElement).html(response.trackHTML);
                                ele.parents('.project-row').find('.track-' +
                                    parentElement).css('background', '');
                            } else {
                                ele.parents('.project-row').find('.track-' +
                                        parentElement).prop('readonly', "readonly")
                                    .css('background', '#eae3e3');
                            }
                            if (response.taskHTML != 0) {
                                ele.parents('.project-row').find('.task-' +
                                    parentElement).html(response.taskHTML);
                            }

                        } else {
                            ele.parents('.project-row').find('.track-' +
                                parentElement).html(
                                "<option value='0'>Select Track</option>");
                            ele.parents('.project-row').find('.task-' +
                                parentElement).html(
                                "<option value='0'>Select Task</option>");
                        }
                    }
                });
            } else {
                ele.parents('.project-row').find('.track-' + parentElement).html(
                    "<option value='0'>Select Track</option>");
                ele.parents('.project-row').find('.task-' + parentElement).html(
                    "<option value='0'>Select Task</option>");
            }

        });
        // ON CHANGE GET DEPENDENT DATA OF TRACK
        // $(document).on('change', '.track', function() {
        //     var ele = $(this);
        //     var parentElement = $(this).parents('.project-row').index();
        //     var track_id = $(this).val();
        //     var type = "TASK";
        //     if (project_id != 0 && project_id != "" && project_id != "0") {
        //         $.ajax({
        //             url: '<//?= base_url('Taskactivity/taskandtrackdata'); ?>',
        //             method: 'post',
        //             data: {
        //                 track_id: track_id,
        //                 type: type
        //             },
        //             success: function(response) {
        //                 response = JSON.parse(response);
        //                 console.log(response);
        //                 if (response.status) {
        //                     if (response.taskHTML != 0) {
        //                         ele.parents('.project-row').find('.task-' +
        //                             parentElement).html(response.taskHTML);
        //                     }
        //                 } else {
        //                     ele.parents('.project-row').find('.task-' +
        //                         parentElement).html(
        //                         "<option value='0'>Select Task</option>");
        //                 }
        //             }
        //         });
        //     } else {
        //         ele.parents('.project-row').find('.task-' + parentElement).html(
        //             "<option value='0'>Select Task</option>");
        //     }
        // });

        // DELETE OLD DEPENDENT DATA ROW
        $(document).on('click', '.delete-dependent', function() {
            var project_task_dependencies_id = $(this).data('ele-key');
            var ele = $(this);
            swal({
                title: '',
                text: "Are you sure you want to delete?",
                type: 'warning',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Delete',
                showCancelButton: true
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        url: '<?= base_url('Taskactivity/remove_task_dependencies'); ?>',
                        method: 'post',
                        data: {
                            project_task_dependencies_id: project_task_dependencies_id
                        },
                        success: function(response) {

                            //console.log(response);
                            if (response == "done") {
                                ele.parents('.dependent').remove();
                                swal(
                                    'Deleted!',
                                    'Dependency has been deleted.',
                                    'success'
                                )
                            }
                        }
                    });
                }

            })
        })
    });

    $(document).on("click", "#saveTaskLinking", function(e) {
        e.preventDefault();
        var project_id = $('#project_id').val();
        var task_id = $('#project_task_id_new').val();
        var selectedProjects = $('.projects');
        $("#task_link_err").html('');
        if (project_id == '') {
            $("#task_link_err").html('Some technical issue.');
            return false;
        } else {
            $('#task_link_err').html('');
        }
        if (task_id == '') {
            $("#task_link_err").html('Some technical issue.');
            return false;
        } else {
            $('#task_link_err').html('');
        }
        var isProjectSelected = true;
        var invalidRow = 0;
        selectedProjects.each(function(index, element) {
            var elementSelectedValue = $(element).val();
            console.log(elementSelectedValue, ' elementSelectedValue')
            if (elementSelectedValue == 0 || elementSelectedValue == "") {
                invalidRow = index;
                isProjectSelected = false;
                $(element).parents('.form-group').find('span').text("Please select project");
                console.log($(element).parents('.form-group').find('span'), "SSS")
                return false;
            }
        })
        if (!isProjectSelected) {
            return false;
        }
        clicked = 1;
        var msg = 'Dependency added successfully.'
        var form = $('#task_linking')[0];
        var myFormData = new FormData(form);
        myFormData.append('action', 'add');
        $(document).find("#saveTaskLinking").hide();
        $(document).find("#load_icon").show();
        $.ajax({
            type: "POST",
            url: '<?php echo base_url('taskactivity/save_task_dependencies'); ?>',
            data: myFormData,
            cache: false,
            processData: false,
            contentType: false,
            async: true,
            success: function(response) {
                var res = JSON.parse(response);
                console.log(res.row_no);
                if (res.error == 0) {
                    swal({
                        title: msg,
                        html: '',
                        confirmButtonColor: "#0f9200",
                        type: 'success'
                    }).then((result) => {
                        if (result.value) {
                            $("#dpt_popup_header").html('');
                            $("#dpt_popup_body").html('');
                            $('#dependencies').modal('hide')
                        }
                    })
                    changeTask()
                } else {
                    $("#saveTaskLinking").show();
                    $("#load_icon").hide();
                    $("#task_link_err").html(res.message);
                }
                $("#saveTaskLinking").show();
                $("#load_icon").hide();
            },
            error: function(response) {
                console.log(response);
            }
        });

    });

    $("#project_id").select2({
        placeholder: "Select Project",
        allowClear: true
    });
    $('#dependingTask').select2({
        placeholder: "Select Task/Sub-Task",
        allowClear: true
    });
    $(document).on("keypress", ".decimal", function(event) {
        var $this = $(this);
        if ((event.which != 46 || $this.val().indexOf('.') != -1) && ((event.which < 48 || event.which > 57) && (event.which != 0 && event.which != 8))) {
            event.preventDefault();
        }
        var text = $(this).val();
        if ((event.which == 46) && (text.indexOf('.') == -1)) {
            setTimeout(function() {
                if ($this.val().substring($this.val().indexOf('.')).length > 6) {
                    $this.val($this.val().substring(0, $this.val().indexOf('.') + 20));
                }
            }, 1);
        }
        if ((text.indexOf('.') != -1) && (text.substring(text.indexOf('.')).length > 2) && (event.which != 0 && event.which != 8) && ($(this)[0].selectionStart >= text.length - 2)) {
            event.preventDefault();
        }
    });

    $(document).on('click', '#viewProjectPlan', function() {
        var encryptd_project_id = $('#project_id option:selected').attr('data-encrypt');
        var project_id = $('#project_id').val();
        if (project_id != '' && project_id > 0) {
            var planUrl = "<?= base_url() ?>" + "Dashboard/downloadProjectPlanView/" + encryptd_project_id;
            window.open(planUrl)
        }
    })

    $(document).on('click', '#updateWeightage', function() {
        var isverifiedplan = $('#project_id option:selected').attr('data-isverifiedplan');
        var encryptd_project_id = $('#project_id option:selected').attr('data-encrypt');
        var project_id = $('#project_id').val();
        if (project_id != '' && project_id > 0 && isverifiedplan==0) {
            var planUrl = "<?= base_url() ?>" + "Taskactivity/updateWeightage/" + encryptd_project_id;
            window.open(planUrl)
        }else{
            swal({
                title: 'Project Plan is Already Verified !',
                text: 'No changes Allowed. Please connect to PMU GT for any changes.',
                html: '',
                type: 'warning'
            })
        }
    })

$(document).on('click','#resetWeightage',function(){
     if($('#task_sidebar').find('li.active').hasClass('sub_task_open')){
        var task_id = $('#task_sidebar').find('li.active').find('.subTask').find('li.active').find('a').attr('data-task-id');
    }else{
    var task_id = $('#task_sidebar').find('li.active').find('a').attr('data-task-id');
    
    }
    var isverifiedplan = $('#project_id option:selected').attr('data-isverifiedplan');
    
    if(task_id > 0){
        
        $.ajax({
            url: '<?= base_url('taskactivity/getActivityToUpdateWeightage'); ?>',
            method: 'post',
            data: {
                task_id: task_id,
            },
            success: function(response) {
                $("#ajax_view").html(response['_html']);
                loader(0)
                if(isverifiedplan==1){
                    var allActivityEle = $('#activitySequenceUpdateCheck').find('#actionableData');
                    allActivityEle.each(function(indexs,activity){
                        $(activity).find('#deleteActivitypopup').attr('onclick','')
                        $(activity).find('#deleteActivitypopup').addClass('projectPlanVerified')
                    })
                }
            }
        });
    }
    
})
$(document).on('click','#cancelActivityWeightage',function(){
    $('#task_sidebar').find('li.active').find('a').click();
})
$(document).on('click','#resetActivityWeightage',function(){
    var trElements = $('#sequenceTaskRow').find('tr');
    $.each(trElements,function(i,trEle){
        $(trEle).find('#weightage').val('')
        $(trEle).find('#updated_type').val('Default')
    })
})

$(document).on('click','#resetSequence',function(){
    $( "#activitySequenceUpdateCheck" ).find('li').addClass('createBorderForEachLi');
    $( "#activitySequenceUpdateCheck" ).find('li').find('input').prop('disabled',true);
    $( "#activitySequenceUpdateCheck" ).find('li').find('#actionableData').hide();
    $( "#activitySequenceUpdateCheck" ).find('li').find('.dragdropIconForchange').show();
    $('#toggleAddActivities').hide();
    $('#updateActivitySequence').show();
    $("#activitySequenceUpdateCheck").sortable({
        start: function (event, ui) {
            ui.item.data("oldIndex", ui.item.index());
        },
        update: function (event, ui) {
            var oldIndex = ui.item.data("oldIndex");
            var newIndex = ui.item.index();
            if (oldIndex !== newIndex) {
                updateSequence();
            }
        }
    });
})

$(document).on('click','#updateActivitySequence',function(){
    var liArray=[];
    var checkAllLi = $( "#activitySequenceUpdateCheck" ).find('li');
    if(checkAllLi.length > 0){
        checkAllLi.each(function(i,elem){
            var project_task_activity_id = $(elem).find('.updatedSequenceForRow').attr('data-activity_id');
            var sortOrder = $(elem).find('.updatedSequenceForRow').attr('data-updatedsequenceforrow');
            liArray.push({project_task_activity_id:project_task_activity_id,sortOrder:sortOrder});
        })
    }
    var myFormData = new FormData()
    
    if(liArray.length > 0){
        myFormData.append('dataArray',JSON.stringify(liArray));
        loader(1)
        $.ajax({
            url: "<?=base_url('Taskactivity/updateActivitySequence')?>",
            type: "POST",
            data: myFormData,
            processData: false,
            contentType: false,
            success: function (resp) {
                loader(0);
                var res = JSON.parse(resp);
                if(res.status==1){
                    console.log(' i am in ')
                    swal({
                        title: res.msg,
                        html: '',
                        confirmButtonColor: "#0f9200",
                        type: 'success'
                    }).then((result) => {
                        if (result.value) {
                            console.log('checked here')
                            $('#accordion').find('.product-list').find('li').find('.active').find('a').trigger('click');
                        }
                    })
                }else{

                }
            }
        });
    }else{
        $( "#activitySequenceUpdateCheck" ).find('li').removeClass('createBorderForEachLi');
        $('#toggleAddActivities').show();
        $('#updateActivitySequence').hide();
        $("#activitySequenceUpdateCheck").sortable("destroy");
    }
})
function updateSequence(){
    $("#activitySequenceUpdateCheck li").each(function (index,element) {
        $(element).find('.updatedSequenceForRow').attr('data-updatedsequenceforrow',parseInt(index) + 1);
    });
}
// TASK SEQUENCE TO BE UPDATE HERE
$(document).on('click','#resetTaskSequence',function(){

    var project_task_parent_id = $(this).attr('data-project_task_parent_id');
    var project_track_id = 0;
    project_track_id = $('#project_track_id option:selected').val();
    var project_id = $('#project_id option:selected').val();
    var project_stage_id = $('#project_stage_id option:selected').val();

    var csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';
    var csrfName = $('.txt_csrfname').attr('name'); 
        $('.txt_csrfname').val(csrfHash); 
        loader(1)
        $.ajax({
            url: '<?= base_url('Taskactivity/getTaskToUpdateSequence'); ?>',
            method: 'post',
            data: {
                project_track_id: project_track_id,
                project_id: project_id,
                project_stage_id: project_stage_id,
                project_task_parent_id:project_task_parent_id
            },
            success: function(response) {
                $('#reset_task_model').modal('show');
                $("#TaskListToResetSequence").html(response['_html']);
                $("#sequenceTaskRow" ).find('tr').addClass('createBorderForEachLi');
                $("#sequenceTaskRow" ).find('tr').find('#actionableData').hide();
                $("#sequenceTaskRow" ).find('tr').find('#dragdropIconForchange').show();
                $('#resetTaskSequence').parent().find('#updateTaskSequence').show();
                $("#sequenceTaskRow").sortable({
                    items: "tr",  
                    cursor: "move",
                    axis: "y",
                    start: function (event, ui) {
                        ui.item.data("oldIndex", ui.item.index());
                    },
                    update: function (event, ui) {
                        var oldIndex = ui.item.data("oldIndex");
                        var newIndex = ui.item.index();
                        if (oldIndex !== newIndex) {
                            updateTaskSequence();
                        }
                    }
                });
                 loader(0)
        }
    });
})
function updateTaskSequence(){
    let sequences = [];
    $("#sequenceTaskRow tr").each(function (index,element) {
         sequences.push(parseInt($(this).data('sequence_id')));
    });
    sequences.sort(function (a, b) {
        return a - b;
    });
    $("#sequenceTaskRow tr").each(function (ind,element2) {
        $(this).attr('data-sequence_id',sequences[ind]);
    });
}
$(document).on('click','#updateTaskSequence',function(){
    var tr_Array=[];
    var checkAllTr = $( "#sequenceTaskRow" ).find('tr');

    console.log(checkAllTr.length,' check length')
    if(checkAllTr.length > 0){
        checkAllTr.each(function(i,elem){
            var project_task_id = $(elem).attr('data-task');
            var sort_order = $(elem).attr('data-sequence_id');
            tr_Array.push({project_task_id:project_task_id,sort_order:sort_order});
        })
    }
    var myFormData = new FormData()
    if(tr_Array.length > 0){
        myFormData.append('dataArray',JSON.stringify(tr_Array));
        loader(1)
        $.ajax({
            url: "<?=base_url('Taskactivity/updateTaskSequence')?>",
            type: "POST",
            data: myFormData,
            processData: false,
            contentType: false,
            success: function (resp) {
                loader(0);
                var res = JSON.parse(resp);
                if(res.status==1){
                    swal({
                        title: res.msg,
                        html: '',
                        confirmButtonColor: "#0f9200",
                        type: 'success'
                    }).then((result) => {
                        if (result.value) {
                            $('#reset_task_model').modal('hide');
                            changeTask();
                        }
                    })
                }
            }
        });
    }else{
        $( "#sequenceTaskRow" ).find('tr').removeClass('createBorderForEachLi');
        $("#sequenceTaskRow" ).find('tr').find('#actionableData').show();
        $("#sequenceTaskRow" ).find('tr').find('#dragdropIconForchange').hide();
        $('#resetTaskSequence').parent().find('#updateTaskSequence').hide();
        $("#sequenceTaskRow").sortable("destroy");
    }
});

$(document).on('click','.projectPlanVerified',function(){
    swal({
        title: 'Project Plan is Already Verified !',
        text: 'No changes Allowed. Please connect to PMU GT for any changes.',
        html: '',
        type: 'warning'
    })
})
// TASK SEQUENCE TO BE UPDATE ENDS HERE


$(document).on('click','#updateActivityWeightage',function() {
    var tasksData = [];
    $('#sequenceTaskRow tr').each(function() {
        var activity_id = $(this).data('project_task_activity_id');
        var weightage = parseFloat($(this).find('input[name="weightage"]').val()) || 0;
        var updatedType = $(this).find('input[name="updated_type"]').val();
        tasksData.push({
            activity_id: activity_id,
            weightage: weightage,
            updated_type: updatedType
        });
    });
    loader(1)
    $.ajax({
        url: '<?= base_url("Taskactivity/update_activity_Weightage"); ?>',
        method: 'POST',
        data: {
            activities: tasksData
        },
        success: function(response) {
            loader(0)
            console.log(response,' response response response') 
            var res = JSON.parse(response);
            if (res.status === 'success') {
                console.log('this is done')
                swal({
                    title: '',
                    html: res.message,
                    type: 'success'
                }).then((result) => {
                    $('#task_sidebar').find('li.active').find('a').click();
                })
            } else {
                swal(
                    '',
                    res.message,
                    ''
                )
            }
        },
        error: function(xhr, status, error) {
            alert('AJAX error: ' + error);
        }
    });

});
function cant_delete_activity(activity_id, task_id){
    swal({
        title: 'Warning',
        html: 'You have added weightage to this activity. Update weghtage to 0 in order to delete this activity',
        type: 'warning'
    })
}
</script>
</body>
</html>