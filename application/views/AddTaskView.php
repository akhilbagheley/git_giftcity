<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Add Task</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php //include 'includes/dashhead.php'; ?>
    <?php $this->load->view('common/dashhead');?>
    <!-- Summernote css -->
    <!-- <link href="css/summernote-bs4.min.css" rel="stylesheet" type="text/css" /> -->
    <link href="<?=base_url('assets/public/css/summernote-bs4.min.css');?>" rel="stylesheet" type="text/css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/css/select2.min.css" rel="stylesheet" />

    <!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/css/select2.min.css" rel="stylesheet" /> -->
    <link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>" />

    <style>
    a#saveTasks {
        width: 160px;
    }

    .treeview.js-treeview {
        margin-left: -30px;
    }

    .bg-primary {
        background-color: #005caf;
        padding: 6px;
    }

    .modal-content {
        padding: 0px;
        border: none;
    }

    button.swal2-confirm.swal2-styled {
        background: #f1b44c !important;
    }

    .swal2-icon.swal2-success .swal2-success-ring {
        border-color: #f1b44c;
    }

    ::-webkit-input-placeholder {
        color: #c9c9c9 !important;
    }

    ::-moz-placeholder {
        color: #c9c9c9 !important;
    }

    ::-ms-placeholder {
        color: #c9c9c9 !important;
    }

    ::placeholder {
        color: #c9c9c9 !important;
    }

    body {
        margin-bottom: 6em;
    }

    /*.treeview .btn-default {
            border-color: #f1b44c;
            }*/
    /*.treeview .btn-default:hover {
            background-color: #f7faea;
            color: #bada55;
            }*/
    .treeview ul {
        list-style: none;
        padding-left: 30px;
        margin-bottom: 0px;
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
        border: 1px solid #a6d4fe;
        position: relative;
        z-index: 1;
        width: 100%;
        background: #f7f7f7;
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
        margin-left: -14px;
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
        border: 1px solid #6a0d0c;
        color: #6a0d0c;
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

    /*.add_multiple_task{
            border: 1px dashed #ccc;
            padding: 15px 15px 0px 15px;
            margin-bottom: 15px !important;
            position: relative;
            }
            .add_subTask{
            position: absolute;
            top: 17px;
            right: 6px;
            padding: 6px 10px;
            font-size: 12px;
            z-index: 99;
            }
            .delete_subTask{
            padding: 6px 10px;
            font-size: 12px;  
            }*/
    /*body { 
            font-family: 'Ubuntu', sans-serif;
            font-weight: bold;
            }*/
    .select2-container {
        /*min-width: 400px;*/
    }

    .select2-container .select2-search--inline {
        padding: 0;
    }

    .select2-results__option {
        padding-right: 20px;
        vertical-align: middle;
    }

    /* .select2-results__option:before {
        content: "";
        display: inline-block;
        position: relative;
        height: 20px;
        width: 20px;
        border: 2px solid #e9e9e9;
        border-radius: 4px;
        background-color: #fff;
        margin-right: 20px;
        vertical-align: middle;
    } */
/* 
    .select2-results__option[aria-selected=true]:before {
        font-family: fontAwesome;
        content: "\f00c";
        color: #fff;
        background-color: #f77750;
        border: 0;
        display: inline-block;
        padding-left: 3px;
    } */

    .select2-container--default .select2-results__option[aria-selected=true] {
        background-color: #fff;
    }

    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #eaeaeb;
        color: #272727;
    }

    .select2-container--default .select2-selection--multiple {
        margin-bottom: 10px;
        /*height: 38px;*/
        line-height: 28px;
        padding-left: 7px;
        max-height: 38px;
        overflow-y: auto;
    }

    .select2-container--default.select2-container--open.select2-container--below .select2-selection--multiple {
        border-radius: 4px;
    }

    .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #f77750;
        border-width: 2px;
    }

    .select2-container--default .select2-selection--multiple {
        border-width: 2px;
    }

    .select2-container--open .select2-dropdown--below {
        border-radius: 6px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
    }

    .select2-selection .select2-selection--multiple:after {
        content: 'hhghgh';
    }

    /* select with icons badges single*/
    .select-icon .select2-selection__placeholder .badge {
        display: none;
    }

    .select-icon .placeholder {
        display: none;
    }

    .select-icon .select2-results__option:before,
    .select-icon .select2-results__option[aria-selected=true]:before {
        display: none !important;
        /* content: "" !important; */
    }

    .select-icon .select2-search--dropdown {
        display: none;
    }

    .add_floor_btn {
        float: left;
        width: 50%;
    }

    .sub_task_floors {
        float: left;
        width: 100%;
        text-align: left;
        margin-left: -20px !important;
    }

    .sub_task_floors .abc.in {
        left: 15%;
    }

    /*.table thead th{
            display: flex;   
            align-items: end;
            }*/
    /*.promoted_data td{display: block;}*/
    .promoted_data {
        /*display: inherit;*/
    }

    #listCustomerTable {
        margin-top: 15px;
    }

    .bg-grey {
        background-color: rgba(236, 236, 236, 0.65) !important;
    }

    .tsk-lbl-err {
        white-space: nowrap;
        color: red;

    }

    select#project_id {
        background: #ffffff !important;
        border: 1px solid #50a5f1;
        font-size: 13px !important;
    }

    select#project_stage_id {
        background: #ffffff !important;
        border: none;
        /* color: white; */
        margin: 0 auto;
        width: 186px !important;
        text-align: left;
        border: 1px solid #50a5f1;
        border-radius: 5px;
        padding: 2px !important;
        height: 36px;
        font-size: 13px;
    }

    .datepicker table tr td .active.disabled,
    .datepicker table tr td.active,
    .datepicker table tr td.active.disabled:hover,
    .datepicker table tr td.active:hover,
    .datepicker table tr td.selected,
    .datepicker table tr td.selected.disabled,
    .datepicker table tr td.selected.disabled:hover,
    .datepicker table tr td.selected:hover,
    .datepicker table tr td.today,
    .datepicker table tr td.today.disabled,
    .datepicker table tr td.today.disabled:hover,
    .datepicker table tr td.today:hover {
        background-color: #f1b44c !important;
        background-image: none;
        -webkit-box-shadow: none;
        box-shadow: none;
        color: #fff !important;
    }

    i.far.fa-calendar-alt.prefix2 {
        position: relative;
        top: 11px;
        left: 33px;
        z-index: 1;
    }

    input.form-control.taskStartDate {
        margin-right: 10px;
    }

    hr.Projecthr {
        border: 1px solid #ff9f00;
        z-index: 0;
        margin-top: -24px;
        width: 90%;
        margin-left: 80px;
    }

    p.card-title.mb-2.text-light.mt-1.mr-4.text-nowrap {
        color: #4c4c4c !important;
        margin-right: 10px !important;
    }

    input.form-control.taskStartDate1,
    input.form-control.taskEndDate1 {
        text-align: left;
        padding-left: 40px;
    }

    label.col-form-label.taskDatelabel {
        padding-left: 13px;
    }

    .btn-primary:hover {
        border: none;
    }

    li#stage_dropdown {
        margin-left: 20px;
    }

    span.fa.fa-plus {
        color: #00d200 !important;
    }

    input.form-control.taskStartDate {
        text-align: left;
        padding-left: 41px;
    }

    input.form-control.taskEndDate {
        text-align: left;
        padding-left: 41px;
    }

    .addTask_project_drop select#project_id {
        width: 217px;
    }
    .selectMultipleProjects .select2-selection {
        border-radius: 5px!important;
        font-size: 13px;
        border: 1px solid #6a0d0c !important;
        height: auto;
        padding: 3px 0px;
    }

    span.select2-dropdown {
        width: 407px!important;
    }
    .select2-container--open .select2-results__option {
        font-size: 12px;
    }

    .select2-container--default .select2-search--dropdown input.select2-search__field {
        border-radius: 12px;
        border: #000 solid 1px;
        outline: none;
        font-size: 12px;
        padding: 5px 10px;
    }
    .selectMultipleProjects span.select2-selection__placeholder {
        width: 100%;
        text-align: left;
        display: flex;
        color:#000;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__placeholder{
        color:#000;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow{
        height:33px;
    }
    </style>
</head>

<body>
    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php //include 'includes/dashheader.php'; ?>
        <?php $this->load->view('common/dashheader');?>
        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <!-- start page title -->
                    <div class="row topspace-20">
                        <div class="col-12">
                            <div class="page-title-box d-flex align-items-center justify-content-between">
                                <h4 class="mb-0 font-size-18">Add Task</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="<?= base_url()?>">Home</a></li>
                                        <!-- <li class="breadcrumb-item"><a href="<?= base_url('taskactivity/edittasklist/')?>">Task List</a></li> -->
                                        <li class="breadcrumb-item active">Add Task</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr class="Projecthr">
                    <!-- end page title -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <form action="" class="sm_inputs" id="add_tasks" enctype="multipart/form-data">
                                    <div class="card-body">
                                        <center><span id="err_global" style="color:red;"></span></center>
                                        <ul class="list-inline addTask_project_drop d-flex">
                                            <li class="list-inline-item">
                                                <h4 class="card-title mb-2 mt-2">Project Name</h4>
                                            </li>
                                            <li class="list-inline-item">
                                                <div class="form-group bmd-form-group w-100">
                                                    <!-- <select class="form-control" id="project_id" name="project_id">
                                                        <option value="">Select Project Name</option>
                                                        <php
                                                                if (isset($user_projects) && !empty($user_projects))
                                                                {
                                                                    foreach ($user_projects as $project)
                                                                    { ?>
                                                        <option value="<=$project->project_id; ?>">
                                                            <=$project->project_title; ?></option>
                                                        <php
                                                                    } } ?>
                                                    </select> -->

                                                    <div class="input-group selectMultipleProjects">
                                                        <select class="js-select2 form-control" name="project_id" id="project_id" multiple="multiple">
                                                        <option value=''>Select Project Name</option>
                                                            <?php
                                                                if (isset($user_projects) && !empty($user_projects))
                                                                {
                                                                    foreach ($user_projects as $project)
                                                                    { ?>
                                                                <option value="<?=$project->project_id; ?>">
                                                            <?=$project->project_title; ?></option>
                                                            <?php }} ?>   
                                                        </select>
                                                        <input type="hidden" name="project_task_id" id="project_task_id">
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="d-flex" id="stage_dropdown"></li>
                                            <li class="list-inline-item" id="track_dropdown"></li>
                                        </ul>
                                        <div class="treeview js-treeview topspace-20">
                                            <ul>
                                                <li>
                                                    <div class="treeview__level" data-level="A">
                                                        <span class="level-title">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="" class="col-form-label">Task
                                                                            Name</label>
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
                                                                    <div class="form-group input-daterange input-group"
                                                                        data-provide="datepicker">
                                                                        <label for=""
                                                                            class="col-form-label taskDatelabel">Task
                                                                            Date</label>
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
                                                                <div class="col-md-4 mt-4">
                                                                    <div class="treeview__level-btns mt-3">
                                                                        <div class="btn btn-default btn-sm level-add"
                                                                            title="Add Task"><span
                                                                                class="fa fa-plus"></span></div>

                                                                        <div class="abc">
                                                                            <div
                                                                                class="btn btn-default btn-sm level-same">
                                                                                <span>Add Same Level</span></div>
                                                                            <div
                                                                                class="btn btn-default btn-sm level-sub">
                                                                                <span>Add Sub Level</span></div>
                                                                        </div>
                                                                    </div>
                                                                    <span class="tsk-lbl-err tle1"></span>
                                                                </div>
                                                            </div>

                                                        </span>

                                                    </div>
                                                    <ul>

                                                    </ul>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="row justify-content-end">
                                        <div class="col-lg-12 text-center">
                                            <ul class="list-inline">
                                                <li class="list-inline-item">
                                                    <img id="load_icon"
                                                        src="<?=base_url('assets/public/loading_icon.gif');?>"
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
            <!-- end row -->
        </div>
        <!-- container-fluid -->
    </div>
    <!-- End Page-content -->
    <?php //include 'includes/dashfooter.php'; ?>
    <?php $this->load->view('common/dashfooter');?>
    </div>
    <!-- end main content-->
    </div>
    <!-- END layout-wrapper -->
    <!-- JAVASCRIPT -->
    <?php //include 'includes/dashfoot.php'; ?>
    <?php $this->load->view('common/dashfoot');?>
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/js/select2.min.js"></script> -->
    <!-- Summernote js -->
    <!-- <script src="js/summernote-bs4.min.js"></script> -->
    <script src="<?=base_url('assets/public/js/summernote-bs4.min.js');?>"></script>

    <!-- form repeater js -->
    <script src="<?=base_url('assets/public/js/jquery.repeater.min.js');?>"></script>
    <script src="<?=base_url('assets/public/js/task-create.init.js');?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/js/select2.min.js"></script>
    <!-- <script src="js/jquery.repeater.min.js"></script>
                                                                    <script src="js/task-create.init.js"></script> -->
    <div id="previewTask" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title mt-0" id="myModalLabel">Preview Task</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body task_preview_table_list">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm list_of_customer_table" id="listCustomerTable">
                            <thead>
                                <tr>
                                    <th class="text-left">S.No.</th>
                                    <th class="text-left">Task Name</th>
                                    <th class="text-center">Start Date</th>
                                    <th class="text-center">End Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-left">1</td>
                                    <th class="text-left">Task Title 1</th>
                                    <td class="text-center">18-05-2018</td>
                                    <td class="text-center">25-05-2018</td>
                                </tr>
                                <tr>
                                    <td class="text-center">1.1</td>
                                    <th class="text-left">Activity Title 1</th>
                                    <td class="text-center">18-05-2018</td>
                                    <td class="text-center">25-05-2018</td>
                                </tr>
                                <tr>
                                    <td class="text-center">1.2</td>
                                    <th class="text-left">Activity Title 2</th>
                                    <td class="text-center">18-05-2018</td>
                                    <td class="text-center">25-05-2018</td>
                                </tr>
                                <tr>
                                    <td class="text-center">1.3</td>
                                    <th class="text-left">Activity Title 3</th>
                                    <td class="text-center">18-05-2018</td>
                                    <td class="text-center">25-05-2018</td>
                                </tr>
                                <tr>
                                    <td class="text-left">2</td>
                                    <th class="text-left">Task Title 2</th>
                                    <td class="text-center">18-05-2018</td>
                                    <td class="text-center">25-05-2018</td>
                                </tr>
                                <tr>
                                    <td class="text-center">2.1</td>
                                    <th class="text-left">Activity Title 1</th>
                                    <td class="text-center">18-05-2018</td>
                                    <td class="text-center">25-05-2018</td>
                                </tr>
                                <tr>
                                    <td class="text-center">2.2</td>
                                    <th class="text-left">Activity Title 2</th>
                                    <td class="text-center">18-05-2018</td>
                                    <td class="text-center">25-05-2018</td>
                                </tr>
                                <tr>
                                    <td class="text-center">2.3</td>
                                    <th class="text-left">Activity Title 3</th>
                                    <td class="text-center">18-05-2018</td>
                                    <td class="text-center">25-05-2018</td>
                                </tr>
                                <tr>
                                    <td class="text-center">2.4</td>
                                    <th class="text-left">Activity Title 4</th>
                                    <td class="text-center">18-05-2018</td>
                                    <td class="text-center">25-05-2018</td>
                                </tr>
                                <tr>
                                    <td class="text-left">3</td>
                                    <th class="text-left">Task Title 3</th>
                                    <td class="text-center">18-05-2018</td>
                                    <td class="text-center">25-05-2018</td>
                                </tr>
                                <tr>
                                    <td class="text-left">4</td>
                                    <th class="text-left">Task Title 4</th>
                                    <td class="text-center">18-05-2018</td>
                                    <td class="text-center">25-05-2018</td>
                                </tr>
                                <tr>
                                    <td class="text-left">5</td>
                                    <th class="text-left">Task Title 5</th>
                                    <td class="text-center">18-05-2018</td>
                                    <td class="text-center">25-05-2018</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    </div>
    <script>
    //       $(".js-select2").select2({
    // closeOnSelect : false,
    // placeholder : "Select Floor",
    // allowHtml: true,
    // allowClear: true,
    // tags: true // создает новые опции на лету
    //       });
    //       $(".service-select2").select2({
    // closeOnSelect : false,
    // placeholder : "Select Service",
    // allowHtml: true,
    // allowClear: true,
    // tags: true // создает новые опции на лету
    //       });

    $(document).on('click', '.toogleFloors', function(e) {
        var closest = $(this).parent('.sub_task_floors').next().slideToggle();
        console.log(closest);
    })
    </script>
    <script>
    /*   $('.createTask').click(function(event) {
                                                                    swal({
                                                                    title : 'Task has been added successfully!',
                                                                    html : '',
                                                                    type: 'success'
                                                                    }).then((result) => {
                                                                    if (result.value) {
                                                                    window.location.href = "task-list.php";
                                                                    }
                                                                    })
                                                                    
                                                                    });  */
    </script>
    <script>
    $(function() {
        var count = 1;
        var parent_id = '';
        var sameLevel = '';
        var subLevel = '';
        //  var sameLevel = '<li> <div class="treeview__level" data-level="A"> <span class="level-title"> <div class="row"> <div class="col-md-4"> <div class="form-group"> <label for="" class="col-form-label">Task Name</label> <input type="text" class="inner form-control task-inp" task-id="" name="task[]" placeholder="Task Name..."/> <input type="hidden" class="taskParent" name="taskParent[]"><input type="hidden" class="taskId" name="taskId[]" value="1"> </div> </div> <div class="col-md-8"> <div class="form-group input-daterange input-group" data-provide="datepicker"> <label for="" class="col-form-label">Task Date</label> <input type="text" class="form-control taskStartDate" placeholder="Start Date" name="taskStartDate[]" /> <input type="text" class="form-control taskEndDate" placeholder="End Date" name="taskEndDate[]" /> </div> </div> </div> </span> <div class="treeview__level-btns sub_task_floors"> <div class="btn btn-default btn-sm level-add" data-toggle="tooltip" title="Add Task"><span class="fa fa-plus"></span></div> <div class="btn btn-default btn-sm level-remove" data-toggle="tooltip" title="Delete Task"><span class="fa fa-trash text-danger"></span></div> <div class="abc"> <div class="btn btn-default btn-sm level-same"><span>Add Same Level</span></div> <div class="btn btn-default btn-sm level-sub"><span>Add Sub Level</span></div> </div> </div> <div class="tab-pane filter_floors_services" style="display: none;"> <div class="table-responsive"> <table class="table table-hover table_cust offers_table table-bordered" id="listCustomerTable"> <thead> <tr class="bg-grey"> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Ground Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> First Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Second Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Third Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Fourth Floor </div> </span> </th> </tr> </thead> <tbody> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> </tr> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> </tr> </tbody> </table> </div> </div> </div> <ul class="subtasks"> </ul> </li>';
        //   var subLevel = '<li> <div class="treeview__level" data-level="A"> <span class="level-title"> <div class="row"> <div class="col-md-4"> <div class="form-group"> <label for="" class="col-form-label">Task Name</label> <input type="text" class="inner form-control task-inp" task-id="" name="task[]" placeholder="Task Name..."/> <input type="hidden" class="taskParent" name="taskParent[]"><input type="hidden" class="taskId" name="taskId[]" value="1"> </div> </div> <div class="col-md-8"> <div class="form-group input-daterange input-group" data-provide="datepicker"> <label for="" class="col-form-label">Task Date</label> <input type="text" class="form-control taskStartDate" placeholder="Start Date" name="taskStartDate[]" /> <input type="text" class="form-control taskEndDate" placeholder="End Date" name="taskEndDate[]" /> </div> </div> </div> </span> <div class="treeview__level-btns sub_task_floors"> <div class="btn btn-default btn-sm level-add" data-toggle="tooltip" title="Add Task"><span class="fa fa-plus"></span></div> <div class="btn btn-default btn-sm level-remove" data-toggle="tooltip" title="Delete Task"><span class="fa fa-trash text-danger"></span></div> <div class="btn btn-default btn-sm toogleFloors" data-toggle="tooltip" title="Add Floors"><span class="fa fa-plus-square"> </span> </div> <div class="abc"> <div class="btn btn-default btn-sm level-same"><span>Add Same Level</span></div> <div class="btn btn-default btn-sm level-sub"><span>Add Sub Level</span></div> </div> </div> <div class="tab-pane filter_floors_services" style="display: none;"> <div class="table-responsive"> <table class="table table-hover table_cust offers_table table-bordered" id="listCustomerTable"> <thead> <tr class="bg-grey"> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Ground Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> First Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Second Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Third Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Fourth Floor </div> </span> </th> </tr> </thead> <tbody> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> </tr> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> </tr> </tbody> </table> </div> </div> </div> <ul class="subtasks"> </ul> </li>';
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
                //ulElm.append(sameLevel);
                ulElm
                    .children("li:last-child")
                    .find("[data-level]")
                    .attr("data-level", String.fromCharCode(sameLevelCodeASCII));
                var level = target.closest("[data-level]").attr("data-level");

                if (level == "A") {
                    count = count + 1;
                    var parent_id = target.closest(".treeview__level").find('.taskParent').val();
                    var sameLevel =
                        '<li> <div class="treeview__level" data-level="A"> <span class="level-title"> <div class="row"> <div class="col-md-4"> <div class="form-group"> <label for="" class="col-form-label">Task Name</label> <input type="text" class="inner form-control task-inp" task-id="' +
                        count +
                        '" name="task[]" placeholder="Task Name"/><input type="hidden" class="taskId" name="taskId[]" value="' +
                        count +
                        '"> <input type="hidden" class="taskParent" name="taskParent[]" value="' +
                        parent_id +
                        '"> </div> </div> <div class="col-md-4"> <div class="form-group input-daterange input-group" data-provide="datepicker"> <label for="" class="col-form-label taskDatelabel">Task Date</label><i class="far fa-calendar-alt prefix2"></i><input type="text" class="form-control taskStartDate" placeholder="Start Date" name="taskStartDate[]" readonly /> <i class="far fa-calendar-alt prefix2"></i><input type="text" class="form-control taskEndDate" placeholder="End Date" name="taskEndDate[]" readonly /> </div> </div>  <div class="col-md-4 mt-4"><div class="treeview__level-btns sub_task_floors mt-3"> <div class="btn btn-default btn-sm level-add" title="Add Task"><span class="fa fa-plus"></span></div> <div class="btn btn-default btn-sm level-remove" title="Delete Task"><span class="fa fa-trash text-danger"></span></div> <div class="abc"> <div class="btn btn-default btn-sm level-same"><span>Add Same Level</span></div> <div class="btn btn-default btn-sm level-sub"><span>Add Sub Level</span></div> </div> </div> <span class="tsk-lbl-err tle' +
                        count +
                        '"></span>  </div></div> </span> <div class="tab-pane filter_floors_services" style="display: none;"> <div class="table-responsive"> <table class="table table-hover table_cust offers_table table-bordered" id="listCustomerTable"> <thead> <tr class="bg-grey"> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Ground Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> First Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Second Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Third Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Fourth Floor </div> </span> </th> </tr> </thead> <tbody> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> </tr> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> </tr> </tbody> </table> </div> </div> </div> <ul class="subtasks"> </ul> </li>';
                    ulElm.append(sameLevel);
                } else {
                    count = count + 1;
                    // var parent_id = target.closest(".treeview__level").find('.task-inp').attr('task-id');
                    var parent_id = target.closest(".treeview__level").find('.taskParent').val();
                    //var parent_id = target.closest(".treeview__level").find('.taskId').val();
                    var subLevel =
                        '<li> <div class="treeview__level" data-level="A"> <span class="level-title"> <div class="row"> <div class="col-md-4"> <div class="form-group"> <label for="" class="col-form-label">Task Name</label> <input type="text" class="inner form-control task-inp" task-id="' +
                        count +
                        '" name="task[]" placeholder="Task Name"/><input type="hidden" class="taskId" name="taskId[]" value="' +
                        count +
                        '"> <input type="hidden" class="taskParent" name="taskParent[]" value="' +
                        parent_id +
                        '"> </div> </div> <div class="col-md-4"> <div class="form-group input-daterange input-group" data-provide="datepicker"> <label for="" class="col-form-label taskDatelabel">Task Date</label><i class="far fa-calendar-alt prefix2"></i> <input type="text" class="form-control taskStartDate" placeholder="Start Date" name="taskStartDate[]" readonly /> <i class="far fa-calendar-alt prefix2"></i><input type="text" class="form-control taskEndDate" placeholder="End Date" name="taskEndDate[]" readonly /> </div> </div> <div class="col-md-4 mt-4"><div class="treeview__level-btns sub_task_floors mt-3"> <div class="btn btn-default btn-sm level-add" title="Add Task"><span class="fa fa-plus"></span></div> <div class="btn btn-default btn-sm level-remove" title="Delete Task"><span class="fa fa-trash text-danger"></span></div> <span style="display:none;"><div class="btn btn-default btn-sm toogleFloors" title="Add Floors"><span class="fa fa-plus-square"> </span> </div></span> <div class="abc"> <div class="btn btn-default btn-sm level-same"><span>Add Same Level</span></div> <div class="btn btn-default btn-sm level-sub"><span>Add Sub Level</span></div> </div> </div><span class="tsk-lbl-err tle' +
                        count +
                        '"></span></div> </div> </span>  <div class="tab-pane filter_floors_services" style="display: none;"> <div class="table-responsive"> <table class="table table-hover table_cust offers_table table-bordered" id="listCustomerTable"> <thead> <tr class="bg-grey"> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Ground Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> First Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Second Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Third Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Fourth Floor </div> </span> </th> </tr> </thead> <tbody> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> </tr> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> </tr> </tbody> </table> </div> </div> </div> <ul class="subtasks"> </ul> </li>';
                    ulElm.append(subLevel);
                }
            },
            addSubLevel: function(target) {

                let liElm = target.closest("li");
                let nextLevelCodeASCII = liElm.find("[data-level]").attr("data-level").charCodeAt(0) +
                1;
                //console.log('ttt='+nextLevelCodeASCII);
                count = count + 1;
                var parent_id = target.closest(".treeview__level").find('.task-inp').attr('task-id');
                //parent_id = nextLevelCodeASCII
                var subLevel =
                    '<li> <div class="treeview__level" data-level="A"> <span class="level-title"> <div class="row"> <div class="col-md-4"> <div class="form-group"> <label for="" class="col-form-label">Task Name</label> <input type="text" class="inner form-control task-inp" task-id="' +
                    count +
                    '" name="task[]" placeholder="Task Name"/> <input type="hidden" class="taskId" name="taskId[]" value="' +
                    count + '"> <input type="hidden" class="taskParent" name="taskParent[]" value="' +
                    parent_id +
                    '"> </div> </div> <div class="col-md-4"> <div class="form-group input-daterange input-group" data-provide="datepicker"> <label for="" class="col-form-label taskDatelabel">Task Date</label> <i class="far fa-calendar-alt prefix2"></i><input type="text" class="form-control taskStartDate" placeholder="Start Date" name="taskStartDate[]" readonly /> <i class="far fa-calendar-alt prefix2"></i><input type="text" class="form-control taskEndDate" placeholder="End Date" name="taskEndDate[]" readonly /> </div> </div> <div class="col-md-4 mt-4"><div class="treeview__level-btns sub_task_floors mt-3"> <div class="btn btn-default btn-sm level-add" title="Add Task"><span class="fa fa-plus"></span></div> <div class="btn btn-default btn-sm level-remove"  title="Delete Task"><span class="fa fa-trash text-danger"></span></div> <span style="display:none;"><div class="btn btn-default btn-sm toogleFloors" title="Add Floors"><span class="fa fa-plus-square"> </span> </div></span> <div class="abc"> <div class="btn btn-default btn-sm level-same"><span>Add Same Level</span></div> <div class="btn btn-default btn-sm level-sub"><span>Add Sub Level</span></div> </div> </div><span class="tsk-lbl-err tle' +
                    count +
                    '"></span> </div></div> </span> <div class="tab-pane filter_floors_services" style="display: none;"> <div class="table-responsive"> <table class="table table-hover table_cust offers_table table-bordered" id="listCustomerTable"> <thead> <tr class="bg-grey"> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Ground Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> First Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Second Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Third Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Fourth Floor </div> </span> </th> </tr> </thead> <tbody> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> </tr> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> </tr> </tbody> </table> </div> </div> </div> <ul class="subtasks"> </ul> </li>';

                liElm.children("ul").append(subLevel);
                liElm.children("ul").find("[data-level]")
                    .attr("data-level", String.fromCharCode(nextLevelCodeASCII));
            },
            removeLevel: function(target) {
                target.closest("li").remove();

            }
        };

        // Treeview Functions
        var i = 0;
        $(".js-treeview").on("click", ".level-add", function() {
            i++;
            $('.filter_floors_services').addClass('filter_floors_services' + i);
            $(this).find("span").toggleClass("fa-plus").toggleClass("fa-times text-danger");
            $(this).parent('.treeview__level-btns').find('.abc').toggleClass("in");
        });




        // Add same level
        $(".js-treeview").on("click", ".level-same", function() {
            treeview.addSameLevel($(this));
            treeview.resetBtnToggle();
        });

        // Add sub level
        $(".js-treeview").on("click", ".level-sub", function() {
            treeview.addSubLevel($(this));
            treeview.resetBtnToggle();
            var ele = $(this).parents('.sub_task_floors').find('.toogleFloors').css('display', 'none');
            $(this).parents('.sub_task_floors').parent().find('.filter_floors_services').css('display',
                'none');
            console.log(ele)
        });
        // Remove Level
        $(".js-treeview").on("click", ".level-remove", function() {

            var pElement = $(this).parents('.subtasks').parent().find('.treeview__level:first').find(
                '.toogleFloors ').css('display', 'inline');
            //console.log(pElement);
            treeview.removeLevel($(this));

        });
    });



    function changeTrack(val) {

    }

    $("#saveProduct").show();
    $("#load_icon").hide();

    /* ==================Add Bulk Task here =============================  */
    $(document).on("click", "#saveTasks", function() {
        var track = $('#project_track_id').val();
        var project_stage_id = $('#project_stage_id').val();
        var project_id = $('#project_id').val();
        var task1 = $('.task1').val();
        var taskStartDate1 = $('.taskStartDate1').val();
        //alert(taskStartDate1);
        $("#err_global").html('');
        $(".tsk-lbl-err").html('');

        if (project_id == '') {
            $("#project_id").focus();
            $("#err_global").html('Please select project name.');
            return false;
        } else {
            $('#err_global').html('');
        }
        if (project_stage_id == '') {
            $("#project_stage_id").focus();
            $("#err_global").html('Please select stage name.');
            return false;
        } else {
            $('#err_global').html('');
        }
        if (track == 0) {
            $("#project_track_id").focus();
            $("#err_global").html('Please select track name.');
            return false;
        } else {
            $('#err_global').html('');
        }
        if (task1 == '') {
            $(".task1").focus();
            $(".tle1").html('Please enter task name.');
            return false;
        } else {
            $('#err_global').html('');
        }
        if (taskStartDate1 == '') {
            $(".taskStartDate1").focus();
            $(".tle1").html('Please enter task start date.');
            return false;
        } else {
            $('#err_global').html('');
        }
        //return false;
        var msg = 'Task added successfully.'
        var form = $('#add_tasks')[0];
        var myFormData = new FormData(form);
        myFormData.append('action', 'add');
        $("#saveTasks").hide();
        $("#load_icon").show();
        $.ajax({
            type: "POST",
            url: '<?php echo base_url('taskactivity/save_bulk_task');?>',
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
                            window.location.href =
                                "<?php echo base_url('taskactivity/add_task_view/');?>";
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
    </script>

    <script>
    $('th:nth-child(1) input').on('change', function() {
        $('td:nth-child(1) input').trigger('click');
    });
    $('th:nth-child(2) input').on('change', function() {
        $('td:nth-child(2) input').trigger('click');
    });
    $('th:nth-child(3) input').on('change', function() {
        $('td:nth-child(3) input').trigger('click');
    });
    $('th:nth-child(4) input').on('change', function() {
        $('td:nth-child(4) input').trigger('click');
    });
    $('th:nth-child(5) input').on('change', function() {
        $('td:nth-child(5) input').trigger('click');
    });
    </script>
    <script>
    //  Populating Projects Stage
    $('#project_id').change(function() {
        var project_id = $(this).val();
        var csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';

        var csrfName = $('.txt_csrfname').attr('name'); // Value specified in $config['csrf_token_name']
        $('.txt_csrfname').val(csrfHash); // CSRF hash
        // AJAX request

        $.ajax({
            url: '<?= base_url('Taskactivity/projectStageAjax');?>',
            method: 'post',
            data: {
                project_id: project_id,
                [csrfName]: csrfHash
            },
            success: function(response) {
                if (response == 0) {
                    $("#stage_dropdown").html('');
                    $("#track_dropdown").html('');
                } else {
                    $("#stage_dropdown").html(response['_html']);
                }
            }
        });

    });

    //  Populating Projects Tracks
    $(document).on("change", "#project_stage_id", function() {
        var project_id = $('#project_id option:selected').val();
        var project_stage_id = $(this).val();

        // AJAX request

        $.ajax({
            url: '<?= base_url('Taskactivity/projectTracksAjax');?>',
            method: 'post',
            data: {
                project_id: project_id,
                project_stage_id: project_stage_id
            },
            success: function(response) {
                if (response == 0) {
                    $("#track_dropdown").html('');
                } else {
                    $("#track_dropdown").html(response['_html']);
                }
            }
        });
    });


    $(".js-select2").select2({
        dropdownAutoWidth : true,
        allowClear: true,
        selectOnClose:false,
        placeholder : "Select Project Name",
        multiple: false,
    });
    </script>
</body>

</html>