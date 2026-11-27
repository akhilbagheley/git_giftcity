<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Edit/Delete/Update Task</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/dashhead'); ?>
    <link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />

    <style type="text/css">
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

        .Left_Panel .card {
            box-shadow: 0px 0px 0px 0px !important;
        }

        i.fas.fa-edit {
            color: green !important;
        }

        i.fas.fa-plus {
            color: green !important;
        }

        .page-title-right {
            background: #f8f8fb;
            z-index: 1;
            padding-left: 8px;
            margin-top: -7px;
        }

        .treeview.js-treeview {
            margin-left: -30px;
        }

        .card.alert {
            margin-bottom: 0;
            border-radius: 4px 0 0 4px
        }

        .card.alert.active {
            background: #b5c0f6;
            color: #2c3978;
        }

        .card.alert.active .i {
            color: #fff
        }

        .d-block .collapse li {
            padding-right: 0;
            padding-left: 40px
        }

        .list-group-item {
            border: none;
        }

        .collapse.active li .card.alert {
            box-shadow: 0 0 5px 0 black;
        }

        .collapse .col-md-4 {
            display: flex
        }

        .task-title {
            cursor: pointer;
        }

        .card.alert.active i {
            color: #2c3978
        }

        .card.alert i {
            padding-left: 15px;
        }

        .list-group-item-primary {
            background: #eceef7;
        }

        .headrow {
            background: #000d7d;
            margin-bottom: 0;
            color: #fff;
        }

        .fix-width.pull-right {
            max-width: 125px;
            min-width: 125px;
            float: right;
        }

        @media (min-width: 576px) {
            .modal-dialog {

                margin: 9rem auto;
            }

        }

        @media (min-width: 576px) {
            .modal-dialog {
                max-width: 1024px;
                margin: 1.75rem auto;
            }
        }

        .modal-body {
            max-height: 300px;
            overflow-y: auto;
        }



        .select2-search__field {
            padding: 0 10px !important;
        }

        /* .select2-container {
        min-width: 100%;

    } */

        .select2-container .select2-search--inline .select2-search__field {
            height: 25px;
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

        /* .select2-results__option[aria-selected=true]:before {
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

        /*         .fix-width.pull-right {
		max-width: 160px;
		min-width: 125px;
		float: right;
		}*/
        .card.alert i {
            padding-left: 10px;
        }

        select#project_id {
            margin: 0 auto;
            width: 100% !important;
            text-align: left;
            background: #ffffff !important;
            color: #393939 !important;
            border: none;
            border-radius: 10px;
            padding: 2px !important;
            height: 29px;
            font-size: 12px;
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

        .product-list li a {
            display: block;
            padding: 4px 0;
            color: #495057;
            text-align: left !important;
        }

        select#project_stage_id {
            margin: 0 auto;
            text-align: left;
            border: none;
            border-radius: 10px;
            padding: 2px !important;
            height: 29px;
            font-size: 12px;
            width: 100% !important;
        }

        select#project_track_id {
            margin: 0 auto;
            text-align: left;
            border: none;
            border-radius: 10px;
            padding: 2px !important;
            height: 29px;
            font-size: 12px;
            width: 185px !important;
        }

        .addTask_project_drop {
            border: none !important;
        }

        hr.Projecthr {
            border: 1px solid #ff9f00;
            z-index: 0;
            width: 76%;
            margin-left: 165px;
            margin-top: -28px;
            margin-bottom: 22px;
        }

        .card-title {
            font-size: 14px;
            margin: 0 0 7px 0;
            font-weight: 500;
        }

        .addTask_project_drop .bmd-form-group.form-group select {
            border: 1px solid #e7e7e7;
            background: white !important;
            border-radius: 6px;
        }


        @media (min-width: 1580px) and (max-width:2000px) {
            hr.Projecthr {
                width: 76%;
            }

            /* .Left_Panel {
		min-height: 1000px;
		padding: 0 !important;
		margin-top: -37px;
		} */
            .Left_Panel {
                height: auto !important;
            }



            select#project_id {
                margin: 0 auto;
                width: 100% !important;
                text-align: left;
                background: #ffffff !important;
                color: #393939 !important;
                border: none;
                border-radius: 10px;
                padding: 2px !important;
                height: 29px;
                font-size: 12px;
            }

            select#project_stage_id {
                margin: 0 auto;
                text-align: left;
                border: none;
                border-radius: 10px;
                padding: 2px !important;
                height: 29px;
                font-size: 12px;
                width: 100% !important;
            }
        }

        @media (min-width: 1025px) and (max-width:1280px) {
            hr.Projecthr {}

        }

        }

        }
        }

        @media only screen and (-webkit-min-device-pixel-ratio : 1.5),
        only screen and (min-device-pixel-ratio : 1.5) {
            hr.Projecthr {}

            .Left_Panel {
                background: #005caf !important;
                min-height: 1000px;
                padding: 0 !important;
                margin-top: -37px;
            }

            select#project_id {
                margin: 0 auto;
                width: 342px;
                text-align: left;
                background: #ffffff !important;
                color: #393939 !important;
                border: none;
                border-radius: 10px;
                padding: 2px !important;
                height: 29px;
                font-size: 12px;
            }

            select#project_stage_id {
                margin: 0 auto;
                text-align: left;
                border: none;
                border-radius: 10px;
                padding: 2px !important;
                height: 29px;
                font-size: 12px;
                width: 342px;
            }
        }

        #dependencies .modal-header {
            background: #005caf !important;
            padding: 6px !important;
        }

        i.far.fa-calendar-alt.prefix2 {
            position: relative;
            top: 11px;
            left: 33px;
            z-index: 1;
        }

        i.far.fa-calendar-alt.prefix1 {
            position: relative;
            top: 11px;
            left: 33px;
            z-index: 1;
        }

        i.fa.fa-code-branch {
            color: #005cae !important;
        }

        span.fa.fa-plus {
            color: green !important;
        }

        /*Responsive start*/
        .topnav,
        #page-topbar {
            position: relative !important;
        }

        body[data-layout=horizontal] .page-content {
            margin-top: 0px !important;
        }

        body[data-layout=horizontal] .navbar-header {
            flex-wrap: wrap !important;
        }

        @media only screen and (max-width:100000px) {
            header#page-topbar {
                position: relative !important;
            }
        }

        .topnav.mobileNavMenu {
            position: relative !important;
            top: inherit !important;
        }

        .selectMultipleProjects .select2-selection {
            border-radius: 10px !important;
            font-size: 12px;
            border: 1px solid #3c0447 !important;
        }

        span.select2-dropdown {
            width: 407px !important;
        }

        .select2-container--open .select2-results__option {
            font-size: 12px;
        }

        .select2-container--default .select2-search--dropdown input.select2-search__field {
            border-radius: 12px;
            border: #000 solid 1px;
            outline: none;
            font-size: 12px;
            padding: 5px 10px !important;
        }

        .selectMultipleProjects span.select2-selection__placeholder {
            width: 100%;
            text-align: left;
            display: flex;
            color: #000;
            align-items: center;
        }

        .select2-container--default .select2-selection--single .select2-selection__placeholder {
            color: #000;
        }

        /*end*/
    </style>

    <?php $this->load->view('common/dashheader'); ?>

<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

        <!-- <div id="preloader">
		<div id="status">
		<div class="spinner-chase">
		<div class="chase-dot"></div>
		<div class="chase-dot"></div>
		<div class="chase-dot"></div>
		<div class="chase-dot"></div>
		<div class="chase-dot"></div>
		<div class="chase-dot"></div>
		</div>
		</div>
		</div> -->

        <!-- </div>  -->

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content p-0">
                <div class="container-fluid p-0 mt-0">
                    <div class="row">
                        <div class="col-md-3 Left_Panel" style="margin-top: 0px;!important">
                            <div class="card-2 ml-3">
                                <div class="text-center">
                                    <ul class="list-inline addTask_project_drop mt-2">
                                        <li class="list-inline-item d-flex p-1">
                                            <p class="card-title text-nowrap mt-1 mr-1">Project </p>
                                            <!-- <div class="form-group bmd-form-group w-100">
                                                <select class="form-control w-100" id="project_id" name="project_id">
                                                    <option value="">Select Project</option>
                                                    <php
                                                        if (isset($user_projects) && !empty($user_projects))
                                                        {
                                                        foreach ($user_projects as $project)
                                                        { ?>
                                                        <option value="<=$project->project_id; ?>">
                                                            <=$project->project_title; ?></option>
                                                        <php
                                                        } } ?>
                                                </select>
                                                <input type="hidden" name="project_task_id" id="project_task_id">
                                            </div> -->

                                            <div class="input-group selectMultipleProjects">
                                                <select class="js-select2 form-control" name="project_id" id="project_id" multiple="multiple">
                                                    <option value=''>Select Project</option>
                                                    <?php
                                                    if (isset($user_projects) && !empty($user_projects)) {
                                                        foreach ($user_projects as $project) { ?>
                                                            <option value="<?= $project->project_id; ?>">
                                                                <?= $project->project_title; ?></option>
                                                    <?php }
                                                    } ?>
                                                </select>
                                                <input type="hidden" name="project_task_id" id="project_task_id">
                                            </div>
                                        </li>


                                        <li class="list-inline-item d-flex p-1" id="stage_dropdown"></li>
                                        <li class="list-inline-item d-flex p-1" id="track_dropdown"></li>
                                        <li class="">
                                            <div class="">
                                                <div class="card ml-2 p-3"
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
                        <div class="col-md-9 mt-0">
                            <div class="">
                                <!-- start page title -->
                                <div class="row mt-2 mr-2">
                                    <div class="col-12 mt-1">
                                        <div class="page-title-box d-flex align-items-center justify-content-between">
                                            <ul class="list-inline project_name_drop">
                                                <li class="list-inline-item">
                                                    <h4 class="mb-0 font-size-18">Edit/Update/Delete Task</h4>
                                                </li>

                                            </ul>

                                            <div class="page-title-right">
                                                <ol class="breadcrumb m-0">
                                                    <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                                                    <li class="breadcrumb-item active">Edit/Update/Delete Task</li>
                                                </ol>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end page title -->
                                <hr class="Projecthr">



                                <div class=" ">
                                    <div class="card-body1" id="AjaxtaskList">
                                        <div id="ajax_view"></div>

                                        <div class="card-body row justify-content-center activity-form-next-btn"
                                            style="">
                                            <p><i class="fas fa-info-circle fa-4x"></i></p>
                                            <p>Select the Project name & corresponding stage from the drop down menu to
                                                edit, delete task or add dependency</p>

                                        </div>


                                    </div>
                                </div>
                            </div>
                            <!-- end row -->
                        </div> <!-- container-fluid -->


                        <div class="row">
                        </div>
                        <!-- End Page-content -->

                        <?php $this->load->view('common/dashfooter'); ?>
                    </div>
                    <!-- end main content-->

                </div>
            </div>
            <!-- END layout-wrapper -->

          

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

            <div id="add_task_model" class="modal fade" role="dialog">
                <div class="modal-dialog">
                    <!-- Modal content-->
                    <div class="modal-content" id="addTaskSameSub">


                    </div>
                </div>
            </div>
            <!-- End Modal -->

        <!-- JAVASCRIPT -->
            <?php $this->load->view('common/dashfoot'); ?> 
            <script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script> 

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
                                var parent_id = target.closest(".treeview__level").find('.taskParent')
                                    .val();
                                var sameLevel =
                                    '<li> <div class="treeview__level" data-level="A"> <span class="level-title"> <div class="row"> <div class="col-md-4"> <div class="form-group"> <label for="" class="col-form-label">Task Name</label> <input type="text" class="inner form-control task-inp tskcls_' +
                                    count + '" task-id="' + count +
                                    '" name="task[]" placeholder="Task Name"/><input type="hidden" class="taskId" name="taskId[]" value="' +
                                    count +
                                    '"> <input type="hidden" class="taskParent" name="taskParent[]" value="' +
                                    parent_id +
                                    '"> </div> </div> <div class="col-md-8"> <div class="form-group input-daterange input-group" data-provide="datepicker"> <label for="" class="col-form-label">Task Date</label><i class="far fa-calendar-alt prefix2"></i> <input type="text" class="form-control taskStartDate mr-2" placeholder="Start Date" name="taskStartDate[]" readonly /><i class="far fa-calendar-alt prefix1"></i> <input type="text" class="form-control taskEndDate" placeholder="End Date" name="taskEndDate[]" readonly /> </div> </div> </div> </span> <div class="treeview__level-btns sub_task_floors"> <div class="btn btn-default btn-sm level-add" title="Add Task"><span class="fa fa-plus"></span></div> <div class="btn btn-default btn-sm level-remove" title="Delete Task"><span class="fa fa-trash text-danger"></span></div> <div class="abc"> <div class="btn btn-default btn-sm level-same"><span>Add Same Level</span></div> <div class="btn btn-default btn-sm level-sub"><span>Add Sub Level</span></div> </div> </div> <span class="tsk-lbl-err tle' +
                                    count +
                                    '"></span> <div class="tab-pane filter_floors_services" style="display: none;"> <div class="table-responsive"> <table class="table table-hover table_cust offers_table table-bordered" id="listCustomerTable"> <thead> <tr class="bg-grey"> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Ground Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> First Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Second Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Third Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Fourth Floor </div> </span> </th> </tr> </thead> <tbody> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> </tr> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> </tr> </tbody> </table> </div> </div> </div> <ul class="subtasks"> </ul> </li>';
                                ulElm.append(sameLevel);
                            } else {
                                count = count + 1;
                                // var parent_id = target.closest(".treeview__level").find('.task-inp').attr('task-id');
                                var parent_id = target.closest(".treeview__level").find('.taskParent')
                                    .val();
                                //var parent_id = target.closest(".treeview__level").find('.taskId').val();
                                var subLevel =
                                    '<li> <div class="treeview__level" data-level="A"> <span class="level-title"> <div class="row"> <div class="col-md-4"> <div class="form-group"> <label for="" class="col-form-label">Task Name</label> <input type="text" class="inner form-control task-inp tskcls_' +
                                    count + '" task-id="' + count +
                                    '" name="task[]" placeholder="Task Name"/><input type="hidden" class="taskId" name="taskId[]" value="' +
                                    count +
                                    '"> <input type="hidden" class="taskParent" name="taskParent[]" value="' +
                                    parent_id +
                                    '"> </div> </div> <div class="col-md-8"> <div class="form-group input-daterange input-group" data-provide="datepicker"> <label for="" class="col-form-label">Task Date</label> <i class="far fa-calendar-alt prefix2"></i><input type="text" class="form-control taskStartDate mr-2" placeholder="Start Date" name="taskStartDate[]" readonly /><i class="far fa-calendar-alt prefix2"></i> <input type="text" class="form-control taskEndDate" placeholder="End Date" name="taskEndDate[]" readonly /> </div> </div> </div> </span> <div class="treeview__level-btns sub_task_floors"> <div class="btn btn-default btn-sm level-add" title="Add Task"><span class="fa fa-plus"></span></div> <div class="btn btn-default btn-sm level-remove"  title="Delete Task"><span class="fa fa-trash text-danger"></span></div> <span style="display:none;"><div class="btn btn-default btn-sm toogleFloors" title="Add Floors"><span class="fa fa-plus-square"> </span> </div></span> <div class="abc"> <div class="btn btn-default btn-sm level-same"><span>Add Same Level</span></div> <div class="btn btn-default btn-sm level-sub"><span>Add Sub Level</span></div> </div> </div><span class="tsk-lbl-err tle' +
                                    count +
                                    '"></span> <div class="tab-pane filter_floors_services" style="display: none;"> <div class="table-responsive"> <table class="table table-hover table_cust offers_table table-bordered" id="listCustomerTable"> <thead> <tr class="bg-grey"> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Ground Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> First Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Second Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Third Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Fourth Floor </div> </span> </th> </tr> </thead> <tbody> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> </tr> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> </tr> </tbody> </table> </div> </div> </div> <ul class="subtasks"> </ul> </li>';
                                ulElm.append(subLevel);
                            }
                        },
                        addSubLevel: function(target) {

                            let liElm = target.closest("li");
                            let nextLevelCodeASCII = liElm.find("[data-level]").attr("data-level")
                                .charCodeAt(0) + 1;
                            //console.log('ttt='+nextLevelCodeASCII);
                            count = count + 1;
                            var parent_id = target.closest(".treeview__level").find('.task-inp').attr(
                                'task-id');
                            //parent_id = nextLevelCodeASCII
                            var subLevel =
                                '<li> <div class="treeview__level" data-level="A"> <span class="level-title"> <div class="row"> <div class="col-md-4"> <div class="form-group"> <label for="" class="col-form-label">Task Name</label> <input type="text" class="inner form-control task-inp tskcls_' +
                                count + '" task-id="' + count +
                                '" name="task[]" placeholder="Task Name"/> <input type="hidden" class="taskId" name="taskId[]" value="' +
                                count +
                                '"> <input type="hidden" class="taskParent" name="taskParent[]" value="' +
                                parent_id +
                                '"> </div> </div> <div class="col-md-8"> <div class="form-group input-daterange input-group" data-provide="datepicker"> <label for="" class="col-form-label">Task Date</label> <i class="far fa-calendar-alt prefix2"></i><input type="text" class="form-control taskStartDate mr-2" placeholder="Start Date" name="taskStartDate[]" readonly /> <i class="far fa-calendar-alt prefix1"></i><input type="text" class="form-control taskEndDate" placeholder="End Date" name="taskEndDate[]" readonly /> </div> </div> </div> </span> <div class="treeview__level-btns sub_task_floors"> <div class="btn btn-default btn-sm level-add"  title="Add Task"><span class="fa fa-plus"></span></div> <div class="btn btn-default btn-sm level-remove" title="Delete Task"><span class="fa fa-trash text-danger"></span></div> <span style="display:none;"><div class="btn btn-default btn-sm toogleFloors" title="Add Floors"><span class="fa fa-plus-square"> </span> </div></span> <div class="abc"> <div class="btn btn-default btn-sm level-same"><span>Add Same Level</span></div> <div class="btn btn-default btn-sm level-sub"><span>Add Sub Level</span></div> </div> </div><span class="tsk-lbl-err tle' +
                                count +
                                '"></span> <div class="tab-pane filter_floors_services" style="display: none;"> <div class="table-responsive"> <table class="table table-hover table_cust offers_table table-bordered" id="listCustomerTable"> <thead> <tr class="bg-grey"> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Ground Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> First Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Second Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Third Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Fourth Floor </div> </span> </th> </tr> </thead> <tbody> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> </tr> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> </tr> </tbody> </table> </div> </div> </div> <ul class="subtasks"> </ul> </li>';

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
                        var ele = $(this).parents('.sub_task_floors').find('.toogleFloors').css('display',
                            'none');
                        $(this).parents('.sub_task_floors').parent().find('.filter_floors_services').css(
                            'display', 'none');
                        console.log(ele)
                    });
                    // Remove Level
                    $(document).on("click", ".level-remove", function() {

                        var pElement = $(this).parents('.subtasks').parent().find('.treeview__level:first')
                            .find('.toogleFloors ').css('display', 'inline');
                        //console.log(pElement);
                        treeview.removeLevel($(this));

                    });
                });

                function changeTrack(val) {

                }

                $("#saveProduct").show();
                $("#load_icon").hide();

                $(document).on("click", "#saveTasks", function() {
                    var track = $('#project_track_id').val();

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
                                        window.location.href =
                                            "<?php echo base_url('taskactivity/add_task_view/'); ?>";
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
                $('.dependencies-from-wrapper-main').hide();
            </script>
            <script>
                $('.deleteevent').click(function() {
                    swal({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this !",
                        type: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete it !'
                    }).then((result) => {
                        if (result.value) {
                            swal(
                                'Deleted!',
                                'Task has been deleted.',
                                'success'
                            )
                        }

                    })
                });

                /*   $(' .btn-danger').click(function() {
                swal({
                title: 'Are you sure?',
                text: "You won't be able to revert this !",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, Reject it !'
                }).then((result) => {
                if (result.value) {
                swal(
                '',
                'Task has been rejected.',
                'success'
                );
                $(this).parents(".list-group-item").removeClass("list-group-item-primary").addClass("list-group-item-danger");
                }
                
                })
                });
                */

                $('button.btn-primary').click(function(event) {
                    swal({
                        title: 'Dependencies added successfully!',
                        html: '',
                        type: 'success'
                    }).then((result) => {
                        if (result.value) {
                            //window.location.href = "";
                            $(this).parents(".list-group-item").removeClass("list-group-item-primary")
                                .addClass("list-group-item-success");
                        }
                    })

                });

                $(document).ready(function() {
                    $(document).on('click', '.task-title', function() {
                        var parentLi = $(this).parents('li:first');
                        $(this).parents(".card:first").toggleClass('active');
                        $(this).parents(parentLi).siblings().children(".card").removeClass('active');
                        console.log(parentLi, "parentLi");
                        parentLi.find('ul:first').slideToggle();
                        parentLi.siblings().children("ul.collapse").slideUp();
                        //console.log(parentLi.find('ul').eq(1),"CHILD");
                    });

                    let headerHeight = $('.header-sticky').height();
                    $('.Left_Panel .card-2').css('top', headerHeight);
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
                    $("#stage_dropdown").html('');
                    $("#track_dropdown").html('');
                    $("#AjaxtaskList").html('');
                    $.ajax({
                        url: '<?= base_url('Taskactivity/projectStageAjax'); ?>',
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
                    $("#AjaxtaskList").html('');


                    // AJAX request

                    $.ajax({
                        url: '<?= base_url('Taskactivity/projectTracksAjax'); ?>',
                        method: 'post',
                        data: {
                            project_id: project_id,
                            project_stage_id: project_stage_id
                        },
                        success: function(response) {
                            if (response == 0) {
                                $("#track_dropdown").html('');
                                changeTrack();
                            } else {
                                $("#track_dropdown").html(response['_html']);
                            }
                        }
                    });
                });

                function changeTrack(e) {

                    // var project_track_id = $(e).val();
                    var project_track_id = 0;
                    project_track_id = $('#project_track_id option:selected').val();
                    var project_id = $('#project_id option:selected').val();
                    var project_stage_id = $('#project_stage_id option:selected').val();
                    //  alert(project_id);
                    var csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';
                    var csrfName = $('.txt_csrfname').attr('name'); // Value specified in $config['csrf_token_name']
                    $('.txt_csrfname').val(csrfHash); // CSRF hash
                    $('#ajax_view').html('');
                    // AJAX request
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

                        }
                    });
                }


                function deleteTask(project_task_id) {
                    // alert(project_task_id);
                    // $('.task-dynamic-'+project_task_id).hide();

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
            </script>

            <script>
                var projectData = '';
                /*******  Task dependencies popup data here *******/
                function showDependencies(task_id) {
                    //alert(task_id);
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

                            }
                        });
                    }
                }

                $(document).ready(function() {
                    //$('#dependencies').modal({backdrop: 'static', keyboard: false}) 
                })
            </script>
            <script>
                $(document).on('click', '.btn-dependencies', function(e) {
                    $('.dependencies-from-wrapper-main').slideToggle();
                    $(".js-select2").select2({
                        placeholder: "Select Tasks",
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
                    // TO ADD NEW ROW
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

                        //$(".project-row-"+parentElement).find('.track-'+parentElement).html('<option>A</option');
                    });
                    $(document).on('change', '.stage', function() {

                        var ele = $(this);
                        //alert(ele.val());
                        var parentElement = $(this).parents('.project-row').index();
                        var stage_id = $(this).val();
                        //alert(project_id);
                        var project_id = $(this).parents('.project-row').find('.projects').val();
                        var type = "TASKANDTRACK";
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

                        //$(".project-row-"+parentElement).find('.track-'+parentElement).html('<option>A</option');
                    });
                    // ON CHANGE GET DEPENDENT DATA OF TRACK
                    $(document).on('change', '.track', function() {
                        var ele = $(this);
                        var parentElement = $(this).parents('.project-row').index();
                        var track_id = $(this).val();
                        
                        var type = "TASK";
                        if (project_id != 0 && project_id != "" && project_id != "0") {
                            $.ajax({
                                url: '<?= base_url('Taskactivity/taskandtrackdata'); ?>',
                                method: 'post',
                                data: {
                                    track_id: track_id,
                                    type: type
                                },
                                success: function(response) {
                                    response = JSON.parse(response);
                                    console.log(response);
                                    if (response.status) {
                                        if (response.taskHTML != 0) {
                                            ele.parents('.project-row').find('.task-' +
                                                parentElement).html(response.taskHTML);
                                        }
                                    } else {
                                        ele.parents('.project-row').find('.task-' +
                                            parentElement).html(
                                            "<option value='0'>Select Task</option>");
                                    }
                                }
                            });
                        } else {
                            ele.parents('.project-row').find('.task-' + parentElement).html(
                                "<option value='0'>Select Task</option>");
                        }

                        //$(".project-row-"+parentElement).find('.track-'+parentElement).html('<option>A</option');
                    });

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
                    var task_id = $('#project_task_id').val();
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
                    //console.log(selectedProjects,"selectedProjects");
                    selectedProjects.each(function(index, element) {
                        var elementSelectedValue = $(element).val();
                        if (elementSelectedValue == 0 || elementSelectedValue == "") {
                            invalidRow = index;
                            isProjectSelected = false;
                            $(element).parents('.form-group').find('span').text("Please select project");
                            console.log($(element).parents('.form-group').find('span'), "SSS")
                            return false;
                        }
                    })
                    if (!isProjectSelected) {
                        // $(".projects").eq(invalidRow).focus();
                        // alert('Please select project in row '+(invalidRow + 1));
                        // $("#task_link_err").html('Please select project in row '+(invalidRow + 1));
                        return false;
                    }

                    clicked = 1;
                    //return false;
                    var msg = 'Dependency added successfully.'
                    var form = $('#task_linking')[0];
                    var myFormData = new FormData(form);
                    myFormData.append('action', 'add');
                    // $("#saveTaskLinking").hide();
                    // $("#load_icon").show();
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
                                        //window.location.href = "<?php echo base_url('taskactivity/edittasklist/'); ?>";
                                    }
                                })
                            } else {

                                //alert('Network Issue');
                                $("#saveTaskLinking").show();
                                $("#load_icon").hide();
                                //$(".projects-"+res.row_no).focus();
                                //$(".projects_err-"+res.row_no).html(res.message);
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

                $(".js-select2").select2({
                    placeholder: "Select Tasks",
                    allowClear: true
                });


                // $('.messageFullCont').on('click', '#delete-project-1, #delete-project-2', function() {
                //           $(this).closest('.row').remove();
                //       });




                /******** ADD TASK SAME-LABEL OR SUB-LABEL FUNCTIONALITY ****************/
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
                                $('#add_task_model').modal('show');
                                $("#addTaskSameSub").html(response['_html']);
                            }
                        });
                    }
                }
                /* ==================Add Bulk Task here =============================  */
                $(document).on("click", "#addTasksSameSub", function() {
                    var position_on = $('#position_on').val();

                    // var track = $('#project_track_id').val();
                    // var project_id = $('#project_id').val();
                    // var task1 = $('.task1').val();
                    // var taskStartDate1 = $('.taskStartDate1').val();
                    //alert(taskStartDate1);
                    $("#err_global").html('');
                    $(".tsk-lbl-err").html('');
                    /*
                    if(project_id == ''){
                    $("#project_id").focus();
                    $("#err_global").html('Please select project name.');
                    return false;
                    }else{
                    $('#err_global').html('');
                    }
                    if(track == 0){
                    $("#project_track_id").focus();
                    $("#err_global").html('Please select track name.');
                    return false;
                    }
                    else{
                    $('#err_global').html('');
                    }
                    if(task1 == ''){
                    $(".task1").focus();
                    $(".tle1").html('Please enter task name.');
                    return false;
                    }
                    else{
                    $('#err_global').html('');
                    }
                    if(taskStartDate1 == ''){
                    $(".taskStartDate1").focus();
                    $(".tle1").html('Please enter task start date.');
                    return false;
                    }
                    else{
                    $('#err_global').html('');
                    }
                    */
                    //return false;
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
                                        //window.location.href = "<?php echo base_url('taskactivity/add_task_view/'); ?>";
                                        refereshPage();
                                    }
                                })
                            } else {
                                //alert('Network Issue');
                                $("#addTasksSameSub").show();
                                $("#load_icon2").hide();
                                //$(".tle"+(res.row_no)).focus();
                                $(".tle" + (res.row_no)).html(res.message);
                                $(".tskcls_" + (res.row_no)).focus();
                            }
                            $("#addTasksSameSub").show();
                            $("#load_icon2").hide();

                        },
                        error: function(response) {
                            console.log(response);
                        }
                    });

                });

                function refereshPage() {
                    var project_id = $('#project_id option:selected').val();
                    var project_track_id = $('#project_track_id option:selected').val();
                    var data = {};
                    data.project_id = project_id;
                    if (project_track_id) {
                        data.project_track_id = project_track_id;
                    }
                    console.log(data);
                    $.ajax({
                        url: '<?= base_url('Taskactivity/editTasksAjaxList'); ?>',
                        method: 'post',
                        data: data,
                        success: function(response) {
                            $("#AjaxtaskList").html(response['_html']);
                        }
                    });

                }

                $(".js-select2").select2({
                    dropdownAutoWidth: true,
                    allowClear: true,
                    selectOnClose: false,
                    placeholder: "Select Project",
                    multiple: false,
                });
            </script>

</body>

</html>