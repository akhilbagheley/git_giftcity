<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8" />
    <title><?php if ($this->input->get('page')) echo 'Assign ATS Ticket';
            else echo 'Update Progress'; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/dashhead'); ?>
    <link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
    <!-- Summernote css -->
    <link rel="stylesheet" href="<?= base_url('assets/public/css/summernote-bs4.min.css'); ?>">
    <link href="<?= base_url('new_assets/css/glightbox.min.css'); ?>" rel="stylesheet" />

    <style>
        p.task-none.text-center.mt-2 {
            color: white;
        }

        i.fas.fa-user-cog.text-primary {
            color: #6a0d0c !important;
        }

        i.fas.fa-user-cog.mr-1 {
            color: #6a0d0c !important;
        }

        /* width */
        ::-webkit-scrollbar {
            width: 4px;
        }

        /* Track */
        ::-webkit-scrollbar-track {
            box-shadow: inset 0 0 5px grey;
            border-radius: 10px;
        }

        /* Handle */
        ::-webkit-scrollbar-thumb {
            background: orange;
            border-radius: 10px;
        }

        /* Handle on hover */
        ::-webkit-scrollbar-thumb:hover {
            background: #b30000;
        }

        body {
            overflow: hidden;
        }


        .add_multiple_task {
            border: 1px dashed #ccc;
            /*padding: 15px 15px 0px 15px;*/
            padding: 10px 12px 10px 12px;
            margin-bottom: 15px !important;
            position: relative;
        }

        .table-bordered td,
        .table-bordered th {
            font-size: 12px;
            padding: 5px !important;
            vertical-align: middle;
        }

        .add_subTask {
            /*position: absolute;*/
            /*top: 21px;*/
            /*right: 6px;*/
            padding: 2px 6px;
            font-size: 12px;
            z-index: 99;
        }

        .delete_subTask {
            padding: 2px 6px;
            font-size: 12px;
        }

        .activity_tabs {
            border: 1px;
            padding: 0;
            border-radius: 10px !important;
            background: none !important;
        }

        .activity_tabs h4 {
            text-align: center;
            background: #6a0d0c;
            color: #fff;
            padding: 9px;
            margin-bottom: 0px !important;
            border-radius: 10px 10px 0px 0px;
        }

        #accordion ul {
            margin: 0;
            /*max-height: 443px;
            overflow: auto;*/
        }

        #accordion ul.list-unstyled.product-list {
            overflow: inherit;
            text-align: left;
        }

        /* .Left_Panel {
        background: #6a0d0c !important;
        padding: 0 !important;
        margin-top: -37px;
        height: 100vh;
        overflow-x: hidden;
        padding-bottom: 170px !important;
    } */
        .Left_Panel {
            height: auto !important;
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

        li.case.parent {
            border-bottom: 1px solid #d7d7d7;
        }

        .card-header {
            padding: 5px 15px;
            position: relative;
        }

        body {
            overflow-y: auto !important;
        }

        /*.task_internal_tabs i{
            position: absolute;
            right: 0;
            font-size: 20px;
            top: 5px;
            }*/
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

        th.text-center {
            font-weight: 400 !important;
        }

        a#topnav-uielement {
            color: black;
        }

        li.nav-item.active {
            background: none !important;
            color: #000 !important;
            padding-left: 10px;
            margin-right: 10px;
        }

        a#next1 {
            margin-top: -10px !important;
            color: #005caf !important;
        }

        /*.collapse.show .mdi-chevron-down::before {
            content: "\F0143";
            }
            
            .task_internal_tabs a.text-dark .mdi-chevron-down::before{
            content: "\F0143";
            }
            .task_internal_tabs a.text-dark.collapsed .mdi-chevron-down::before{
            content: "\F0140";
            }*/
        .product-list li.active .card-header {
            background-color: #8B6191 !important;
        }

        .product-list li.active .card-header h6 {
            color: #fff;
        }

        .product-list li.active .card-header h6 a {
            color: #fff !important;
        }

        .product-list li a {
            width: 100%;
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
            /*padding-left: 35px;*/
            padding-left: 0;
            list-style: none;
        }

        .subTask ul li a {
            display: inherit;
            padding-left: 14px;
        }

        .inner_tasks li.case a {
            /*padding-left: 55px;*/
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


        tbody {
            display: block;

        }

        thead,
        tbody tr {
            display: table;
            width: 100%;
            table-layout: fixed;
        }

        thead {
            width: 100%;
        }


        .card-body.message_data {
            color: #ccc;
            text-align: center;
            font-size: 17px;
            width: 600px;
            margin: auto;
        }

        @media (min-width: 1200px) {

            body[data-layout=horizontal] .container-fluid,
            body[data-layout=horizontal] .navbar-header {
                max-width: 100% !important;
            }

            h4.card-title {
                color: white;
            }

        }

        .table-bordered thead td,
        .table-bordered thead th {
            font-size: 11px !important;
        }

        li#track_dropdown {
            display: grid;
        }

        li#stage_dropdown {
            display: grid;
        }

        select#project_track_id {
            width: 100% !important;
            margin: 0 auto !important;
            text-align: left;
        }

        select#project_stage_id {
            margin: 0 auto;
            width: 100% !important;
            text-align: left;
        }

        select#project_id {
            width: 100% !important;
            text-align: left;
            margin: 0 auto;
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
            width: 85%;
            margin-left: 145px;
            margin-top: -25px;
        }

        .card-title {
            font-size: 14px;
            margin: 0 0 7px 0;
            font-weight: 500;
        }

        /* Track */
        ::-webkit-scrollbar-track {
            box-shadow: inset 0 0 5px grey;
            border-radius: 10px;
        }

        /* Handle */
        ::-webkit-scrollbar-thumb {
            background: #ff9f00 !important;
            border-radius: 10px;
        }

        /* Handle on hover */
        ::-webkit-scrollbar-thumb:hover {
            background: #ff9f00 !important;
        }

        .thumb-Images_show .img-wrap img {
            width: 59px !important;
            height: 50px !important;
        }

        @media (min-width: 1880px) and (max-width:3000px) {
            hr.Projecthr {
                width: 76%;
            }

            @media (width: 1496px) {
                .Left_Panel {}

            }

            @media only screen and (-webkit-min-device-pixel-ratio : 1.5),
            only screen and (min-device-pixel-ratio : 1.5) {}
        }

        @media screen and (min-width: 1025px) and (max-width: 1280px) {}

        }
        }


        /*my css*/
        .card.updatePrAjax {
            margin-top: 29px;
        }

        .card.updatePrAjax {
            margin-top: 21px;
        }

        .selectMultipleProjects .select2-selection {
            border-radius: 10px !important;
            font-size: 12px;
            border: 1px solid #6a0d0c !important;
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
            padding: 5px 10px;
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

        /*new changes 26-12-2023*/
        /* table#task_table_list {
                height:372px;
            } */
    </style>

</head>


<body>

    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php $this->load->view('common/dashheader'); ?>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content p-0">
                <div class="container-fluid p-0 mt-0">


                    <!-- start page title -->
                    <!-- <div class="row">
                            <div class="col-12">
                            <div class="page-title-box d-flex align-items-center justify-content-between">
                            <h4 class="mb-0 font-size-18"><?php if ($this->input->get('page')) echo 'Assign ATS Ticket';
                                                            else echo 'Update Progress'; ?></h4>
                            
                            <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                            <li class="breadcrumb-item active"><?php if ($this->input->get('page')) echo 'Assign ATS Ticket';
                                                                else echo 'Update Progress'; ?></li>
                            </ol>
                            </div>
                            
                            </div>
                            </div>
                        </div>-->
                    <!-- end page title -->

                    <!--<div class="row">
                            <div class="col-lg-12" id= "show_msg">
                            <div class="card">
                            <div class="card-body message_data text-center" style="color: #ccc">
                            <p><i class="fas fa-info-circle fa-4x"></i></p>
                            <?php if ($this->input->get('page')) { ?>
                                
                                <p>Select the project name & corresponding stage from the drop down menu to assign ATS ticket
                                </p>
                                
                                <?php } else { ?>
                                
                                <p>Select the project name & corresponding stage from the drop down menu to update the progress of an activity</p>
                            <?php } ?>
                            </div>
                            </div>
                        </div>-->
                    <div class="row d-flex">
                        <div class="col-md-3 Left_Panel" style="margin-top:0px;">
                            <div class="card-2 ml-3">
                                <div class="text-center">
                                    <ul class="list-inline addTask_project_drop mt-2">
                                        <li class="list-inline-item d-flex p-1">
                                            <p class="card-title  text-nowrap mt-1 mr-1">Project</p>
                                            <!-- <div class="form-group bmd-form-group w-100">
                                                <select class="form-control w-100" name="project_id" id="project_id" required="">
                                                    <option value="0" selected="">Select Project </option>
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


                                            <div class=" input-group selectMultipleProjects">
                                                <select class="js-select2 form-control" name="project_id" id="project_id" multiple="multiple">
                                                    <option value=''>Select Project</option>
                                                    <?php
                                                    if (isset($user_projects) && !empty($user_projects)) {
                                                        foreach ($user_projects as $project) { ?>
                                                            <option value="<?= $project->project_id; ?>" data-encryptedId="<?=encrypt($project->project_id);?>">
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
                                                <div class="card pr-2 pl-1"
                                                    style="margin-top:-3px;background: none !important;border-radius: 10px;">
                                                    <div id="task_sidebar">

                                                    </div>

                                                </div>

                                            </div>
                                        </li>

                                    </ul>
                                </div>
                            </div>
                        </div>



                        <!--Left Panel Ends-->



                        <div class="col-lg-9">

                            <div class="row mt-2">
                                <div class="print-btn btn-toolbar justify-content-center " id="checkProjectDetails" style="margin-top:15px;display:none;">
                                    <a href="<?=base_url('taskactivity/add_project_plan')?>" target="_blank" id="editProjectPlan" class="btn btn-info">Edit Project Plan</a>
                                    <a href="#" id="viewProjectReport"  class="btn btn-info">View Project Report</a>
                                </div>
                                <div class="col-12">
                                    <div class="page-title-box d-flex align-items-center justify-content-between">
                                        <h4 class="mb-0 font-size-18">
                                            <?php if ($this->input->get('page')) echo 'Assign ATS Ticket';
                                            else echo 'Update Progress'; ?>
                                        </h4>
                                        <div class="page-title-right">
                                            <ol class="breadcrumb m-0 mr-2">
                                                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                                                <li class="breadcrumb-item active">
                                                    <?php if ($this->input->get('page')) echo 'Assign ATS Ticket';
                                                    else echo 'Update Progress'; ?>
                                                </li>
                                            </ol>
                                        </div>

                                    </div>

                                </div>
                            </div>

                            <hr class="Projecthr">
                            <div class="card-body message_data text-center" id="show_msg" style="color: #ccc">
                                <p><i class="fas fa-info-circle fa-4x"></i></p>
                                <?php if ($this->input->get('page')) { ?>

                                    <p>Select the Project name & corresponding stage from the drop down menu to assign ATS
                                        ticket
                                    </p>

                                <?php } else { ?>

                                    <p>Select the Project name & corresponding stage from the drop down menu to update the
                                        progress of an activity</p>
                                <?php } ?>
                            </div>
                            <!-- end page title -->

                            <div class="card updatePrAjax">
                                <div class="card-body1">
                                    <div id="ajax_view"> </div>
                                    <div class="justify-content-end activity-form-next-btn" style="display:none;">
                                        <div class="col-lg-12 text-right"
                                            style="right: 0;left: 0;height: 30px;bottom: 0px;margin-right: 15px;margin-top: -12px !important;margin-bottom: 7px;">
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
                </div>
            </div>

            <!-- end row -->

        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->
    <div class="modal simastha-modal fade" data-backdrop="static" id="editActivityModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h5 class="modal-title"> Update Physical Progress</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <!-- Modal Body -->
                <div class="modal-body" id="updateActivityPhysicalProgressAjaxView">

                </div>
            </div>
        </div>
    </div>
    <?php $this->load->view('common/dashfooter'); ?>
    </div>
    <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->

    <!-- JAVASCRIPT -->
    <?php $this->load->view('common/dashfoot'); ?>

    <!-- Summernote js -->
    <script src="<?= base_url('new_assets/js/glightbox.min.js'); ?>"></script>
	<!-- Summernote js -->
	<script src="<?= base_url('assets/public/js/summernote-bs4.min.js'); ?>"></script>

	<script>
		document.addEventListener("DOMContentLoaded", function() {
			const lightbox = GLightbox({
				selector: '.glightbox',
				touchNavigation: true,
				autoplayVideos: true
			});
		});
	</script>
    <!-- <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
    <script type="text/javascript" src="http://demopwc.in/centralvista/html/js/simplebar.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/js/select2.min.js"></script> -->
    </div>
<script>
$(document).ready(function() {
    // Initialize datepickers inside modal only after modal is shown for robust positioning
    $('#editActivityModal').on('shown.bs.modal', function() {
        $('#activity_start_date, #activity_end_date, #actual_start_date, #activity_completed_on').datepicker({
            autoclose: true,
            orientation: 'bottom left',
            container: '#editActivityModal',
            format: 'dd-mm-yyyy'  // Display as 06-10-2025
        }).on('show', function(e) {
            var $input = $(this);
            setTimeout(function() {
                // Target only visible datepicker inside the modal
                var $datepicker = $('#editActivityModal .datepicker-dropdown:visible');

                // Limit width to input or max 350px
                var inputWidth = $input.outerWidth();
                $datepicker.css({
                    'width': Math.max(Math.min(inputWidth, 350), 220) + 'px',  // between 220px and 350px
                    'min-width': inputWidth + 'px',
                    'z-index': 1600
                });

                // Prevent overflowing modal
                var modalRight = $('#editActivityModal').offset().left + $('#editActivityModal').outerWidth();
                var pickerRight = $datepicker.offset().left + $datepicker.outerWidth();
                if (pickerRight > modalRight) {
                    $datepicker.css('left', (modalRight - $datepicker.outerWidth()) + 'px');
                }
            }, 0);
        });
    });
});

</script>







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

                // console.log(next, "NEXT");
                var commingNext = next.find('li:first').addClass('active');
                // console.log(next.find('li:first'), "commingNext");
                //if(currentActive.hasClass('last_child')){
                //var nextActive = $(".product-list li.active:last");
                //active_task(nextActive.html(),0);
                //active_task($(active).find('ul li:first').html(),0);
                //console.log(nextActive, "nextActive");
                //}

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

            var a = 0;
            var error = 'no';
            $.each($(".activity_title"), function() {
                var activity_title = '';
                var activity_start_date = '';
                var activity_end_date = '';
                a = $(this).attr('rowcount');
                activity_title = $('#activity_title' + a).val();
                activity_start_date = $('#activity_start_date' + a).val();
                activity_end_date = $('#activity_end_date' + a).val();

                //var expected_date1 = activity_end_date.split('-');
                //var expected_date1_timestamp = new Date(expected_date1[2], parseInt(expected_date1[1], 10) - 1,  expected_date1[0]).getTime()

                //alert(activity_start_date);
                //console.log(a);
                if (activity_title == '') {
                    $('#error_activity_title' + a).html('Please enter title');
                    error = 'yes';
                } else {
                    $('#error_activity_title' + a).html('');
                }
                if (activity_start_date == '') {
                    $('#error_date' + a).html('Please enter date');
                    error = 'yes';
                } else {
                    $('#error_date' + a).html('');
                }
                if (activity_end_date == '') {
                    $('#error_date' + a).html('Please enter date');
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
                        //$('#insert_activity')[0].reset();
                        // $('#insert_activity').trigger("reset");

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
        });
    </script>

    <script>
        function changeToggle(e) {
            // alert('toggle');
            // $('.inner_tasks').hide();
            // $('.toggle').click(function(e) {
            // e.preventDefault();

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
            // });

        }
    </script>
    <script type="text/javascript">
        $('.input-daterange').datepicker({
            format: 'dd/mm/yyyy',
        });


        $(document).on('click', '.text-dark', function() {
            // console.log($(this).parents('.parent').siblings().find(".collapse"));
            $(this).parents('.parent').siblings().find(".collapse").removeClass('show');

        });
    </script>



    <script>
        //  Populating Projects Stage
        $('#project_id').change(function() {
            var project_id = $(this).val();
            if(project_id > 0 && project_id !=''){
                $('#checkProjectDetails').show();
            }else{
                $('#checkProjectDetails').hide();
            }
            var csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';
            var csrfName = $('.txt_csrfname').attr('name'); // Value specified in 
            $('.txt_csrfname').val(csrfHash); // CSRF hash
            // AJAX request
            $(".activity-form-next-btn").hide();
            $("#track_dropdown").html('');
            $('#ajax_view').html('');
            $("#task_sidebar").html('');
            $.ajax({
                url: '<?= base_url('Taskactivity/projectStageAjax'); ?>',
                method: 'post',
                data: {
                    project_id: project_id,
                    [csrfName]: csrfHash
                },
                success: function(response) {
                    //alert(response);
                    if (response == 0) {
                        $("#stage_dropdown").html('');
                        $("#track_dropdown").html('');
                    } else {
                        $("#stage_dropdown").html(response['_html']);
                        $("#show_msg").css({
                            'display': 'block'
                        });
                        $("#project_stage_id").trigger('change');
                        $("#show_msg").children("p").last().text(
                            'No task available for the selected Project and Stage Kindly update the Project Plan'
                        );
                    }
                }
            });
        });

        $(document).on("change", "#project_stage_id", function() {
            var page = '';
            page = '<?= $this->input->get('page') ?>';

            $(".activity-form-next-btn").hide();

            var project_id = $('#project_id option:selected').val();
            var project_stage_id = $('#project_stage_id option:selected').val();
            var csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';

            var csrfName = $('.txt_csrfname').attr('name'); // Value specified in $config['csrf_token_name']
            $('.txt_csrfname').val(csrfHash); // CSRF hash

            $('#ajax_view').html('');
            // AJAX request
            $.ajax({
                url: '<?= base_url('Taskactivity/projectTracksAjax'); ?>',
                method: 'post',
                data: {
                    project_id: project_id,
                    project_stage_id: project_stage_id,
                    [csrfName]: csrfHash
                },
                success: function(response) {
                    if (response == 0) {
                        $("#track_dropdown").html('');
                        /* This method used for show task listing without track name */
                        $.ajax({
                            url: '<?= base_url('Taskactivity/projectTasksAjax'); ?>',
                            method: 'post',
                            data: {
                                project_id: project_id,
                                project_stage_id: project_stage_id,
                                page: page
                            },
                            success: function(response) {
                                if ((project_id != '' && project_id != 0 && project_id !=
                                        '0') && (project_stage_id != '' &&
                                        project_stage_id != 0 && project_stage_id != '0')) {
                                    $("#show_msg").hide();
                                    $("#task_sidebar").html(response['_html']);
                                    $(".first-active").trigger('click');
                                    $("#collapse1").collapse('show');
                                    if ($("p").hasClass('task-none')) {
                                        $(".activity-form-next-btn").hide();
                                        $("#show_msg").css({
                                            'display': 'block'
                                        });
                                        $("#show_msg").children("p").last().text(
                                            'No task available for the selected Project and Stage Kindly update the Project Plan'
                                        );
                                    } else {
                                        $(".activity-form-next-btn").show();
                                    }
                                }
                            }
                        });

                    } else {
                        $("#task_sidebar").html('');
                        $("#insert_activity").hide();
                        // $("#activity-form-msg").show();
                        $("#track_dropdown").html(response['_html']);
                    }
                }
            });

        });


        //  Populating Projects Tasks
        function changeTrack(e) {
            var page = '';
            page = '<?= $this->input->get('page') ?>';
            // var project_track_id = $(e).val();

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
                    page: page,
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
            // if($(".product-list li.parent.last_child").hasClass('active')){
            //          $('.activity-form-next-btn').hide();
            //      }else{
            //          $('.activity-form-next-btn').show();
            //      }
            var page = '';
            page = '<?= $this->input->get('page') ?>';

            $('.activity-form-next-btn').show();

            var level = $(e).attr('data-subtask-count');
            var task_id = $(e).attr('data-task-id');
            var grand_parent_task_id = $(e).attr('data-grandparent-id');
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
                    // alert(task_id, "INNER");
                }
            }


            if (active == 1) {
                toggle_active_class(e);
            }

            if (level == 0) {
                // alert('if');
                // AJAX request
                $.ajax({
                    url: '<?= base_url('taskactivity/getProgressActivityListAjax'); ?>',
                    method: 'post',
                    data: {
                        task_id: task_id,
                        grand_parent_task_id: grand_parent_task_id,
                        page: page,
                        delete_edit_option: 'delete',
                    },
                    success: function(response) {
                        $("#ajax_view").html(response['_html']);
                        // $('#task_table_list').css('height', window.innerHeight - 340);
                    }
                });


                // $("#activity-form-msg").hide();
                //$("#insert_activity").show();
                $('#project_task_id').val(task_id);
                // $('#insert_activity')[0].reset();
                // $(".activity-form-next-btn").hide();
                // $('#insert_activity').trigger("reset");

            } else {

                $("#ajax_view").html('');
                // $("#activity-form-msg").show();
                // $(".activity-form-next-btn").show();
            }
        }


        function toggle_active_class(e) {
            $(".product-list *").removeClass('active');
            $(e).parent().addClass('active');
            $(e).parents('li.parent').addClass('active');
        }

        $(document).ready(function() {
            // $('.Left_Panel').css('height', window.innerHeight - 20);

            let headerHeight = $('.header-sticky').height();
            $('.Left_Panel .card-2').css('top', headerHeight);
        });

        $(".js-select2").select2({
            dropdownAutoWidth: true,
            allowClear: true,
            selectOnClose: false,
            placeholder: "Select Project",
            multiple: false,
        });
        $(document).on('click', '#editActivityProgress', function(e) {
            var activity_id = $(this).attr('data-activityid');
            if (activity_id != '') {
                loader(1)
                $.ajax({
                    url: '<?= base_url('Taskactivity/getEditActivityDetails'); ?>',
                    method: 'post',
                    data: {
                        activity_id: activity_id,
                    },
                    success: function(response) {
                        var res = JSON.parse(response);
                        loader(0)
                        $('#updateActivityPhysicalProgressAjaxView').html(res.editActivityHtml);
                        $('#editActivityModal').modal('show');
                        const lightbox = GLightbox({
                            selector: '.glightbox',
                            touchNavigation: true,
                            autoplayVideos: true
                        });
                        $('.dropify').dropify();

                    }
                });
            }
        })
        $(document).on('click', '.video-upload-button', function() {
            sourceData = '';
            $('#videomodel').modal('show');
            var activityID = $('#updatePhysicalProgressOfactivity').val();
            $('#updateActivityVideoModel').val(activityID);
            $('#file-input-video1').val('');
            $('#file-input-video2').val('');
            $('#error_activity_video').html('');
            if ($('#video').html() && $(this).attr('data-sr') == sr) {
                $('#video-info').css('display', 'none');
                $('#video').css('display', 'block');
            } else {
                $('#video-info').css('display', 'block');
                $('#video').html('');
                $('#video').css('display', 'none');
            }
            sr = $(this).attr('data-sr');
            if (sr == 1) {
                $('#file-input-video1-div').css('display', 'block');
                $('#file-input-video2-div').css('display', 'none');
            } else {
                $('#file-input-video2-div').css('display', 'block');
                $('#file-input-video1-div').css('display', 'none');
            }

            currentActiveVideoBtn = $(this);

            console.log(sr);
        });
        $(document).on('blur', '#activity_progress', function() {
            var progrssValue = $(this).val();
            if (progrssValue == 100) {
                $('#finalCompletionDate').show();
            } else {
                $('#finalCompletionDate').hide();
            }
        })
        $('#videomodel').on('hidden.bs.modal', function() {
            if ($('.simastha-modal.show').length) {
                $('body').addClass('modal-open');
            }
        });
$(document).on('click','#viewProjectReport',function(){
    var project_id = $('#project_id').val();
    var encryptedid = $('#project_id option:selected').attr('data-encryptedid');
    var urltoProjectPlan = '';
    if(project_id > 0 && project_id!=''){
        urltoProjectPlan = '<?=base_url("Dashboard/downloadProjectPlanView/")?>'+encryptedid;
        window.open(urltoProjectPlan);
    }
})

$(document).on('click','.projectPlanVerified',function(){
    swal({
        title: 'Project Plan is Already Verified !',
        text: 'No changes Allowed. Please connect to PMU GT for any changes.',
        html: '',
        type: 'warning'
    })
})
</script>
</body>
</html>