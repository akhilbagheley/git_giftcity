<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Ticket List</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/dashhead');?>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>" />


    <style>
    .dataTables_filter {
        float: left;
    }

    table.table-bordered.dataTable th {
        font-weight: 300;
        background: none !important;
        color: black;
        font-size: 12px;
        text-align: center;
        vertical-align: top;
    }

    .dataTables_length {
        float: right;
    }

    .dataTables_filter input {
        hr.Projecthr width: 100% !important;
    }

    .dateRangePicker {
        display: flex;
    }

    .dateRangePicker input {
        width: 100%;
    }

    .dateRangePicker input.endDate {
        /*width: 100%;*/
        margin-left: 0;
        border-left: 1px solid #ccc;
    }

    .datepicker {
        z-index: 9999 !important;
    }

    /*#DataTables_Table_0_length, #DataTables_Table_0_filter{
            display: none;
            }
            #DataTables_Table_0_length1, #DataTables_Table_0_filter1{
            display: block;
            }*/
    .search_filter_btns {
        text-align: center;
    }

    .search_filter_btns li button,
    .search_filter_btns li a {
        color: #fff;
    }

    .search_filter_btns li button:hover,
    .search_filter_btns li a:hover {
        color: #fff;
    }

    .btn_refresh {
        background: #005caf;
    }

    hr.Projecthr {
        border: 1px solid #ff9f00;
        z-index: 0;
        margin-top: -28px;
        width: 78%;
        margin-left: 190px;
    }

    div#project_filter input {
        width: 300px !important;
    }

    .bg-primary {
        background-color: #005eb5 !important;
        padding: 8px;
    }

    .task_table_list thead tr th:nth-child(odd) {
        background: #6a0d0c !important;
        color: white;
        font-size: 12px;
    }

    .prefix {
        position: absolute;
        top: 29px !important;
        color: #aba9a9;
        left: 230px !important;
    }

    input.form-control {
        box-shadow: none !important;
    }

    .task_table_list thead tr th:nth-child(even) {
        background: #6a0d0c !important;
        color: white;
        font-size: 12px;
        white-space: nowrap;
    }

    input {
        background: #ffffff !important;
        color: black !important;
        font-size: 12px;
        padding: 10px;
        border: solid 1px #cac6c6;
    }

    select #project_id {

        color: #cbcbcb !important;

    }

    .btn_proceed {
        background-color: #6a0d0c !important;
    }

    .bmd-form-group .bmd-label-floating {
        margin-left: 1.5rem;
        /* width: 92%; */
        width: calc(100% - 1.5rem);
        color: #000000 !important;
    }

    .bmd-form-group .form-control {
        margin-left: 21px;
        width: calc(100% - 1.5rem);
        border: 1px solid #50a5f1;
        border-radius: 5px !important;
        margin-right: 10px;
        height: 32px;
        font-size: 12px;
    }

    .badge-primary {
        color: #fff;
        background-color: #005caf;
    }

    .filter_prodcuts {
        margin: 0rem auto;
        margin-bottom: 0px;
        margin-top: -30px;
    }

    .custom-file-control,
    .form-control,
    .is-focused .custom-file-control,
    .is-focused .form-control {
        background: none !important;
    }

    .prefix1 {
        position: absolute;
        top: 29px;
        color: #aba9a9;
        left: 40px;
    }

    th.created {
        width: 8% !important;
    }

    .top_btns_action li .btn.filter_btn {
        background-color: #0084bf;
        display: none;
    }

    a.btn.btn-raised.btn-sm.btn-success {
        background: #3bbb65;
    }

    .bmd-form-group .form-control {
        width: 100% !important;
        margin-left: 0px;
    }

    .bmd-form-group .bmd-label-floating {
        margin-left: 0px;
    }

    .dateRangePicker input.endDate {
        margin-right: 0px;
    }

    .pull-left.col-md-6 {
        padding-left: 0px;
    }

    .datatable .list-inline {
        margin-bottom: 0px;
    }









    @media screen and (min-width: 1920px) {
        .pagetitletext {
            font-size: 16px;
        }

        .task_table_list thead tr th {
            font-size: 15px !important;
        }

        .table-bordered td {
            font-size: 16px;
        }

        .task_table_list thead tr th {
            font-size: 16px !important;
            font-weight: 500 !important;
        }

        table.table-bordered.dataTable tbody th,
        table.table-bordered.dataTable tbody td {
            font-size: 15px !important;
        }

        .filter_prodcuts .filter_products_list li .title {
            font-size: 16px;
        }

        .bmd-form-group .bmd-label-floating {
            font-size: 14px;
        }


        .filter_prodcuts select,
        .filter_prodcuts input {
            height: 40px !important;
            font-size: 14px !important;
        }


        .prefix1 {
            top: 35px;
        }

        .prefix {
            top: 35px !important;
            left: 254px !important;
        }

        .filter_prodcuts .filter_products_list li .btn-container .search_btn {
            font-size: 16px;
            margin-top: -3px;
            border-radius: 4px;
        }

        div.dataTables_wrapper div.dataTables_filter label {
            font-size: 16px;
        }

        div#project_filter input {
            font-size: 15px !important;
            height: 40px;
        }

        div.dataTables_wrapper div.dataTables_length label {
            font-size: 16px !important;
        }

        div.dataTables_wrapper div.dataTables_length select {
            font-size: 15px !important;
        }


    }


    .datestartend {
        position: relative;
        margin: 0px 6px;
        margin-left: 0px;
        margin-right: 10px;
    }

    .datestartend .prefix1,
    .datestartend .prefix {
        top: 10px;
        left: 8px;
        color: #6a0d0c;
    }

    .datestartend .prefix {
        top: 10px !important;
        left: 8px !important;
    }

    ul.list-inline.filter_products_list {
        display: flex;
        align-items: center;
    }

    ul.list-inline.filter_products_list select#project_id {
        width: 149px !important;
    }
    body[data-layout=horizontal] .page-content {
        padding: calc(15px + 24px) calc(24px / 2) 60px calc(24px / 2)!important;
    }
    </style>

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
        <?php $this->load->view('common/dashheader');?>
        <!-- </div>  -->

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
                                <ul class="list-inline project_name_drop">
                                    <li class="list-inline-item">
                                        <h4 class="mb-0 font-size-18">Ticket List</h4>
                                    </li>
                                    <li class="list-inline-item"><a href="<?=base_url('tts/task/createtask');?>"
                                            class="btn btn-raised btn-success btn-sm red-tooltip"
                                            title="Click to add new ticket"><i class="fa fa-plus"> </i> Create Ticket
                                        </a></li>
                                </ul>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="<?=base_url('dashboard');?>">Home</a></li>
                                        <li class="breadcrumb-item active">Manage Ticket List</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr class="Projecthr">

                    <!-- end page title -->

                    <!-- start page title -->

                    <!-- end page title -->

                    <div class="row">
                        <div class="col-md-12">
                            <div class="card mt-2">
                                <div class="card-body" style="margin-top: -24px;">
                                    <?php if(!empty($this->session->flashdata('message'))){ ?>
                                    <p class="alert alert-primary alert-dismissable" role="alert">
                                        <?php echo $this->session->flashdata('message'); }?>
                                    </p>

                                    <?php if(userPermission('create_tts_task')){ ?>


                                    <?php } ?>

                                    <div class="">
                                        <div class="table-responsive mb-0">
                                            <div class="row" style="width: 100%;margin: 0;">

                                                <div class="col-lg-6 pl-0">

                                                </div>
                                                <div class="col-md-6  text-right pr-0">
                                                    <ul class="list-inline top_btns_action">
                                                        <li class="list-inline-item">
                                                            <a href="javascript:void(0)"
                                                                class="btn btn-raised btn-sm filter_btn"
                                                                id="toggleFilter"><i class="fas fa-filter"></i>
                                                                Filter</a>
                                                        </li>
                                                        <!-- <li class="list-inline-item">
                                                                    <a href="create-task.php" id="" class="btn btn-raised btn-sm btn-success"><i class="fas fa-plus"></i> Create New Task</a>
                                                                </li> -->
                                                    </ul>
                                                </div>
                                            </div>

                                            <div class="filter_prodcuts">
                                                <form action="<?=base_url('tts/task/ttstaskslist')?>" method="GET"
                                                    onsubmit="return validateform()">
                                                    <input type="hidden" name="q" value="search">
                                                    <ul class="list-inline filter_products_list">
                                                        <li class="list-inline-item">
                                                            <h5 class="title"><i class="fas fa-filter"
                                                                    style="color: #ff9f00;"></i> Filter By</h5>
                                                        </li>
                                                        <li class="list-inline-item width-22">
                                                            <div class="form-group bmd-form-group">
                                                                <label for="Status" class="bmd-label-floating">Select
                                                                    Project</label>
                                                                <select class="form-control" id="project_id"
                                                                    name="project_id">
                                                                    <option selected value="">Select Project</option>
                                                                    <?php if (isset($projects) && !empty($projects)) {
                                                                                foreach ($projects as $project) { ?>

                                                                    <option
                                                                        <?php if(@$project_id == $project->project_id) echo "selected"; ?>
                                                                        value="<?=$project->project_id?>">
                                                                        <?=$project->project_title?></option>
                                                                    <?php  }  } ?>

                                                                </select>
                                                                <span class="text-danger" id="error_project_id"></span>
                                                            </div>
                                                        </li>
                                                        <li class="list-inline-item width-22">
                                                            <div class="form-group bmd-form-group">
                                                                <label for="Status" class="bmd-label-floating">Select
                                                                    Category</label>
                                                                <select class="form-control" id="tts_category_id"
                                                                    name="tts_category_id">
                                                                    <option selected value="">Select Category</option>
                                                                    <?php if (isset($categoryList) && !empty($categoryList)) {
                                                                                foreach ($categoryList as $category) { ?>

                                                                    <option
                                                                        <?php if(@$tts_category_id == $category->tts_category_id) echo "selected"; ?>
                                                                        value="<?=$category->tts_category_id?>">
                                                                        <?=$category->tts_category_title?></option>
                                                                    <?php  }  } ?>

                                                                </select>

                                                            </div>
                                                        </li>
                                                        <!--   <li class="list-inline-item width-22">
                                                                    <div class="form-group bmd-form-group">
                                                                    <label for="TaskTitle" class="bmd-label-floating">Task Title</label>
                                                                    <input type="text" class="form-control" id="task_title" name="task_title">
                                                                    <i class="fas fa-list-alt prefix"></i>
                                                                    </div>
                                                                </li> -->
                                                        <li class="list-inline-item width-22">
                                                            <div class="form-group bmd-form-group">
                                                                <label class="bmd-label-floating">Due Date</label>
                                                                <div>
                                                                    <div class="input-daterange dateRangePicker"
                                                                        data-date-format="dd M, yyyy"
                                                                        data-date-autoclose="true"
                                                                        data-provide="datepicker">
                                                                        <div class="datestartend">
                                                                            <i class="far fa-calendar-alt prefix1"></i>
                                                                            <input type="text" class="form-control"
                                                                                placeholder="Start Date"
                                                                                id="due_start_date"
                                                                                name="due_start_date"
                                                                                value="<?php if(isset($due_start_date)){echo $due_start_date;}?>" />
                                                                        </div>
                                                                        <div class="datestartend">
                                                                            <i class="far fa-calendar-alt prefix"></i>
                                                                            <input type="text"
                                                                                class="form-control endDate"
                                                                                placeholder="End Date" id="due_end_date"
                                                                                name="due_end_date"
                                                                                value="<?php if(isset($due_end_date)){echo $due_end_date;}?>" />
                                                                        </div>


                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </li>

                                                        <li class="list-inline-item width-22">
                                                            <div class="form-group bmd-form-group">
                                                                <label for="Status" class="bmd-label-floating">Select
                                                                    Status</label>
                                                                <select class="form-control" id="task_status"
                                                                    name="task_status" style="width: 250px;">
                                                                    <option selected value="">Select Status</option>
                                                                    <?php if (isset($tts_task_status) && !empty($tts_task_status)) {
                                                                                foreach ($tts_task_status as $status) { ?>

                                                                    <option
                                                                        <?php if(@$task_status == $status->tts_task_status_id) echo "selected"; ?>
                                                                        value="<?=$status->tts_task_status_id?>">
                                                                        <?=$status->tts_task_status_title?></option>
                                                                    <?php  }  } ?>

                                                                </select>
                                                            </div>
                                                        </li>
                                                        <li class="list-inline-item">
                                                            <div class="btn-container filter_search_button">
                                                                <button type="submit"
                                                                    class="btn btn-raised btn-sm btn_proceed search_btn"><i
                                                                        class="fas fa-search"></i> Search</button>
                                                            </div>
                                                        </li>
                                                        <li class="list-inline-item">
                                                            <div class="btn-container filter_search_button">
                                                                <a href="<?=base_url('tts/task/ttstaskslist');?>"
                                                                    class="btn btn-raised btn-sm btn_refresh search_btn clear_btn"
                                                                    style="background: #6a0d0c !important;"><i
                                                                        class="fas fa-sync"></i> Refresh</a>
                                                            </div>
                                                        </li>
                                                        <!-- <li class="list-inline-item width-100">
                                                                    <div class="btn-container filter_search_button">
                                                                    <button type="submit" class="btn btn-raised btn-sm btn_proceed search_btn"><i class="fas fa-search"></i> Search</button>
                                                                    </div>
                                                                    <div class="btn-container filter_search_button">
                                                                    <button type="submit" class="btn btn-raised btn-sm btn_proceed search_btn"><i class="fas fa-search"></i> Search</button>
                                                                    </div>
                                                                </li> -->
                                                    </ul>
                                                    <!--  <ul class="list-inline width-100 search_filter_btns">
                                                              
                                                            </ul> -->
                                                </form>
                                            </div>

                                            <table id="project"
                                                class="datatable table table-striped table-bordered create_task_table_list project task_table_list">
                                                <thead>
                                                    <tr>
                                                        <th>S.No.</th>
                                                        <th class="text-left" width="20%">Ticket Name</th>
                                                        <th class="text-left" width="15%">Project</th>
                                                        <th style="width: 12%">Due Date</th>
                                                        <th width="15%" class="text-center">Assigned To</th>
                                                        <th style="width:16%;" class="text-center">Created By</th>
                                                        <th style="width:50%;" class="text-center created">Created On
                                                        </th>
                                                        <th class="text-center">Priority</th>
                                                        <th class="text-center">Status</th>

                                                        <th class="text-center">Action</th>

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $i=0; if (isset($tasks) && !empty($tasks)){
                                                                foreach($tasks as $task){ $i++ ?>
                                                    <tr class="task-dynamic-<?=$task->tts_task_id;?>">
                                                        <th><?=$i?></th>
                                                        <td><?=$task->tts_task_title;?></td>
                                                        <td><?=$task->project_title;?></td>

                                                        <td class="text-center">
                                                            <?=date('d-m-Y', strtotime($task->tts_task_due_date))?></td>
                                                        <td class="text-center"><?=$task->tts_task_assigned_to;?></td>

                                                        <td class="text-center"><?=$task->tts_task_assigned_by;?></td>

                                                        <td class="text-center">
                                                            <?=date('d-m-Y', strtotime($task->created_on))?></td>


                                                        <td class="text-center"><?=$task->tts_task_priority_title;?>
                                                        </td>

                                                        <?php switch ($task->tts_task_status_id) {
                                                                        case "1":
                                                                        echo '<td class="text-center listingStatus "><span class="badge badge-success">'.$task->tts_task_status_title.'</span></td>';
                                                                        break;
                                                                        case "2":
                                                                        echo '<td class="text-center listingStatus"><span class="badge badge-danger">'.$task->tts_task_status_title.'</span></td>';
                                                                        break;
                                                                        default:
                                                                        echo '<td class="text-center listingStatus"><span class="badge badge-primary">'.$task->tts_task_status_title.'</span></td>';
                                                                    } ?>

                                                        <td class="text-center">
                                                            <ul class="list-inline">

                                                                <li class="list-inline-item">
                                                                    <a href="<?=base_url('tts/task/insertandupdatetask/'.encrypt($task->tts_task_id))?>"
                                                                        title="Edit Ticket Details"><i
                                                                            class="fa fa-edit color_green"></i> </a>
                                                                </li>
                                                                <?php if(userPermission('delete_tts_task')){ ?>
                                                                <li class="list-inline-item">
                                                                    <a href="javascript:void(0)" class="deleteUser"
                                                                        title="Delete Ticket"
                                                                        onclick="deleteTask(<?=$task->tts_task_id;?>)"><i
                                                                            class="fa fa-trash color_red"></i> </a>
                                                                </li>
                                                                <?php } ?>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    <?php } } ?>

                                                </tbody>
                                            </table>
                                            <!-- </div> -->

                                        </div>
                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->
                    </div>
                    <!-- End Page-content -->

                    <?php $this->load->view('common/dashfooter');?>
                </div>
                <!-- end main content-->

            </div>
        </div>
        <!-- END layout-wrapper -->

        <!-- JAVASCRIPT -->
        <?php $this->load->view('common/dashfoot');?>
        <!-- <script src="<?=base_url('assets/tts/js/tasklist.init.js');?>"></script> -->
        <script src="<?=base_url('assets/tts/js/tasklist.init.js');?>"></script>
        <script src="<?=base_url('assets/tts/js/app.js');?>"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
        <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js">
        </script>
        <script>
        $(function() {
            $("#project").dataTable({
                "pagingType": "simple_numbers",
                language: {
                    searchPlaceholder: "Type Keywords"
                },
                "dom": '<"row"<"pull-left col-md-6"f><"pull-right col-md-6"l>>t<"row"<"col-md-6"i><"col-md-6"p>>'
            });
        })

        $('#toggleFilter').click(function(event) {
            $('.filter_prodcuts').slideToggle();
        });
        $('.input-daterange').datepicker({
            format: 'dd-mm-yyyy',
        });

        function validateform() {

            var project_id = $('#project_id option:selected').val();
            var tts_category_id = $('#tts_category_id option:selected').val();
            // var task_title = $('#task_title').val();
            var due_start_date = $('#due_start_date').val();
            var due_end_date = $('#due_end_date').val();
            var task_status = $('#task_status option:selected').val();
            //alert(project_id);
            if (project_id == '' && due_start_date == '' && task_status == '' && tts_category_id == '') {
                $('#project_id').show();
                $('#error_project_id').html('Please select atleast one option');
                return false;
            } else {
                $('#error_project_id').html('');
            }
        }

        function deleteTask(tts_task_id) {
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
                        url: '<?=base_url('tts/task/deleteTask');?>',
                        type: 'POST',
                        data: {
                            tts_task_id: tts_task_id
                        },
                        success: function(response) {
                            var res = JSON.parse(response);
                            if (res.status == 1) {
                                swal(
                                    '',
                                    res.message,
                                    'success'
                                )
                                $('.task-dynamic-' + tts_task_id).remove();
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
        </script>
        <script>
        $(document).ready(function() {
            $(".dataTables_length .custom-select-sm").removeClass('custom-select');
        });
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();
        });
        </script>

</body>

</html>