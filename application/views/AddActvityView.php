<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8" />
    <title>Add/Delete Activity</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/dashhead');?>

    <!-- Summernote css -->
    <link rel="stylesheet" href="<?=base_url('assets/public/css/summernote-bs4.min.css');?>">
    <link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/css/select2.min.css" rel="stylesheet" />

    <style>
        span#error_date1 {
            white-space: nowrap;
            position: relative;
            top: 5px;
            font-size: 12px;
        }

        select.form-control {
            width: 163px;
        }

        ::-webkit-scrollbar {
            width: 4px;
        }

        ::-webkit-scrollbar-track {
            box-shadow: inset 0 0 5px grey;
            border-radius: 10px;
        }


        ::-webkit-scrollbar-thumb {
            background: orange;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: gray;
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
            background:#fbcaac;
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
            background-color: #6a0d0c !important;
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

        li#stage_dropdown {
            display: grid;
        }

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
        background: #D2DFFF!important;
        position: fixed;
        left: 0px;
        margin-left: 0px!important;
        width: 24.7%;
        overflow-y: auto;
        bottom: 0px;
        top:0px;
        }

        .Left_Panel {
            background: #D2DFFF !important;
            height:auto!important; 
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
        .selectMultipleProjects .select2-selection {
            height: 28px;
        padding: 3px 0px;
        border-radius: 10px!important;
        font-size: 12px;
        border: 1px solid #6a0d0c !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered{
            line-height:normal;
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
            line-height:normal;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow{
            height:28px;
        }
    </style>

</head>


<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

        <?php $this->load->view('common/dashheader');?>

        <div class="main-content">

            <div class="page-content p-0">
                <div class="container-fluid p-0 mt-0">


                    <div class="row">
                        <div class="col-md-3 Left_Panel" style="margin-top:0px!important;">
                            <div class="card-2 p-2 ml-3">
                                <div class="text-center">
                                    <ul class="list-inline addTask_project_drop mt-0">
                                        <li class="list-inline-item d-flex p-1">
                                            <p class="card-title  text-nowrap mt-1 mr-1">Project</p>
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
                                        </li>


                                        <li class="list-inline-item d-flex p-1" id="stage_dropdown"></li>
                                        <li class="list-inline-item d-flex p-1" id="track_dropdown"></li>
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
                                <?php if($this->input->get('page')){ ?>

                                <p>Select the Suvidha Centre name & corresponding stage from the drop down menu to
                                    assign ATS ticket
                                </p>

                                <?php } else{ ?>

                                <p>Select the Project name & corresponding stage from the drop down menu to update the
                                    progress of an activity</p>
                                <?php } ?>
                            </div>
                            <div class=" ">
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
                </div>
                <?php $this->load->view('common/dashfooter');?>
            </div>

        </div>

        <?php $this->load->view('common/dashfoot');?>
        <script src="<?=base_url('assets/public/js/summernote-bs4.min.js');?>"></script>

        <script src="<?=base_url('assets/public/js/jquery.repeater.min.js');?>"></script>
        <script src="<?=base_url('assets/public/js/task-create.init.js');?>"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/js/select2.min.js"></script>


    </div>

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
            var activity_start_date = '';
            var activity_end_date = '';
            a = $(this).attr('rowcount');
            activity_title = $('#activity_title' + a).val();
            activity_start_date = $('#activity_start_date' + a).val();
            activity_end_date = $('#activity_end_date' + a).val();

            if (activity_title == '') {
                $('#error_activity_title' + a).html('Please enter activity name');
                error = 'yes';
            } else {
                $('#error_activity_title' + a).html('');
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
                url: '<?=base_url('taskactivity/insert_activity');?>',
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
    //  Populating Projects Stage
    $('#project_id').change(function() {
        var project_id = $(this).val();
        var csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';
        var csrfName = $('.txt_csrfname').attr('name'); // Value specified in 
        $('.txt_csrfname').val(csrfHash); // CSRF hash
        // AJAX request
        $(".activity-form-next-btn").hide();
        $("#track_dropdown").html('');
        $('#ajax_view').html('');
        $("#task_sidebar").html('');
        $.ajax({
            url: '<?= base_url('Taskactivity/projectStageAjax');?>',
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
                }
            }
        });

    });
    //  Populating Projects Tracks

    $(document).on("change", "#project_stage_id", function() {
        $(".activity-form-next-btn").hide();
        // var project_id = $(this).val();
        var project_id = $('#project_id option:selected').val();
        var project_stage_id = $('#project_stage_id option:selected').val();
        var csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';

        var csrfName = $('.txt_csrfname').attr('name'); // Value specified in $config['csrf_token_name']
        $('.txt_csrfname').val(csrfHash); // CSRF hash

        $('#ajax_view').html('');

        // AJAX request
        $.ajax({
            url: '<?= base_url('Taskactivity/projectTracksAjax');?>',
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
                        url: '<?= base_url('Taskactivity/projectTasksAjax');?>',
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
                    // $("#activity-form-msg").show();
                    $("#track_dropdown").html(response['_html']);
                }
            }
        });

    });


    //  Populating Projects Tasks
    function changeTrack(e) {
        //var project_track_id = $(e).val();
        var project_track_id = 0;
        project_track_id = $('#project_track_id option:selected').val();
        var project_id = $('#project_id option:selected').val();
        var project_stage_id = $('#project_stage_id option:selected').val();
        //alert(project_stage_id);
        var csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';
        var csrfName = $('.txt_csrfname').attr('name'); // Value specified in $config['csrf_token_name']
        $('.txt_csrfname').val(csrfHash); // CSRF hash
        $('#ajax_view').html('');
        // AJAX request
        $.ajax({
            url: '<?= base_url('Taskactivity/projectTasksAjax');?>',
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
                url: '<?= base_url('taskactivity/getActivityListAjax');?>',
                method: 'post',
                data: {
                    task_id: task_id,
                    delete_edit_option: 'delete',
                },
                success: function(response) {
                    $("#ajax_view").html(response['_html']);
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



    function delete_activity(activity_id, project_task_id) {
        //  alert(project_task_id);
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
                    url: '<?=base_url('taskactivity/deleteActivity');?>',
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
        dropdownAutoWidth : true,
        allowClear: true,
        selectOnClose:false,
        placeholder : "Select Project",
        multiple: false,
    });
    </script>

</body>

</html>