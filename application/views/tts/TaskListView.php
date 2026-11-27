<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Created TTS Task</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('tts/common/dashhead');?>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">

    <style>
        .dateRangePicker{
            display: flex;
        }
        .dateRangePicker input{
            width: 100%;
        }
        .dateRangePicker input.endDate{
			/*width: 100%;*/
			margin-left: 0;
			border-left: 1px solid #ccc;
        }
        .datepicker{
                z-index: 9999!important;
        }
         .dataTables_filter{
            float: left;
        }
        .dataTables_length{
            float: right;
        }
        .dataTables_filter input{
            width: 100% !important;
        }
        .top_btns_action{
            float: none;
        }
        .top_btns_action li a{
            font-weight: 700 !important;
        }
    </style>

    <body >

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
            <?php $this->load->view('tts/common/dashheader');?>
            <!-- </div>  -->

            <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="main-content">

                <div class="page-content">
                    <div class="container-fluid">

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <ul class="list-inline project_name_drop">
                                        <li class="list-inline-item"><h4 class="mb-0 font-size-18">Created TTS Task</h4></li>
                                    </ul>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="<?=base_url('tts/dashboard')?>">Home</a></li>
                                            <li class="breadcrumb-item active">TTS Task List</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                            <?php if(!empty($this->session->flashdata('message'))){ ?>
                                <p class="alert alert-primary alert-dismissable" role="alert">
                                    <?php echo $this->session->flashdata('message'); }?> 
                                </p> 
                                        <div class="">
                                            <div class="table-responsive mb-0">
                                                <div class="row" style="width: 100%;margin: 0;">
                                                    <div class="col-md-6 pr-0">
                                                        <ul class="list-inline top_btns_action">
                                                          <!--   <li class="list-inline-item">
                                                                <a href="javascript:void(0)" class="btn btn-raised btn-sm filter_btn" id="toggleFilter"><i class="fas fa-filter"></i> Filter</a>
                                                            </li> -->
                                                            <li class="list-inline-item">
                                                                <a href="<?=base_url('tts/task/createtask/')?>" id="" class="btn btn-raised btn-sm btn-success"><i class="fas fa-plus"></i> Create New Task</a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>

                                                 <div class="filter_prodcuts" style="display: none;">
                                                <ul class="list-inline filter_products_list">
                                                    <li class="list-inline-item"><h5 class="title"><i class="fas fa-filter"></i> Filter By</h5></li>
                                                    <li class="list-inline-item width-22">
                                                        <div class="form-group bmd-form-group">
                                                            <label for="businessName" class="bmd-label-floating">Project Name</label>
                                                            <input type="text" class="form-control" id="businessName">
                                                            <i class="fas fa-list-alt prefix"></i>
                                                        </div>
                                                    </li>
                                                    <li class="list-inline-item width-22">
                                                        <div class="form-group bmd-form-group">
                                                            <label for="businessName" class="bmd-label-floating">Task Title</label>
                                                            <input type="text" class="form-control" id="businessName">
                                                            <i class="fas fa-list-alt prefix"></i>
                                                        </div>
                                                    </li>
                                                    <li class="list-inline-item width-22">
                                                        <div class="form-group bmd-form-group">
                                                            <label class="bmd-label-floating">Due Date</label>
                                                            <div>
                                                    <div class="input-daterange dateRangePicker" data-date-format="dd M, yyyy"  data-date-autoclose="true"  data-provide="datepicker">
                                                        <input type="text" class="form-control" placeholder="Start Date" name="start" />
                                                        <input type="text" class="form-control endDate" placeholder="End Date" name="end" />
                                                    </div>
                                                </div>
                                                            <i class="far fa-calendar-alt prefix"></i>
                                                        </div>
                                                    </li>
                                                    
                                                    
                                                    <li class="list-inline-item width-22">
                                                        <div class="form-group bmd-form-group">
                                                            <label for="businessName" class="bmd-label-floating">Select Status</label>
                                                            <select class="form-control">
                                                                <option selected disabled>Select Status</option>
                                                                <option value="1">Completed</option>
                                                                <option value="2">Pending</option>
                                                                <option value="3">Not Started</option>
                                                            </select>
                                                            <i class="far fa-list-alt prefix"></i>
                                                        </div>
                                                    </li>
                                                    <li class="list-inline-item width-100">
                                                        <div class="btn-container filter_search_button">
                                                            <a href="javascript:void(0)" class="btn btn-raised btn-sm btn_proceed search_btn"><i class="fas fa-search"></i> Search</a>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>

                                                <table id="project" class="datatable table table-striped table-bordered create_task_table_list project">
                                                    <thead>
                                                        <tr>
                                                            <th>S.No.</th>
                                                            <th>Project Name</th>
                                                             <th class="text-center">Task Title</th>
                                                             <th class="text-center">Due Date</th>
                                                             <th class="text-center">Assigned To</th>
                                                             <th class="text-center">Priority</th>
                                                            <th class="text-center">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                        <?php if (isset($tasks) && !empty($tasks)) {
                                                        $i = 1;
                                                            foreach ($tasks as $task) { ?>
                                                            <tr class="task-dynamic-<?=$task->tts_task_id;?>">
                                                            <td ><?=$i?></td>
                                                            <td ><?=$task->project_id?></td>
                                                            <td ><?=$task->tts_task_title?></td>
                                                            <td class="text-center"><?=date('d-m-Y', strtotime($task->tts_task_due_date))?></td>
                                                            <td ><?=$task->tts_task_assigned_to?></td>
                                                            <td class="text-center"><?=$task->tts_task_priority_id?></td>
                                                           <!--  <td class="text-center"><?=($task->tts_task_status_id == 1)?'Active':'Inactive'?></td> -->
                                                            <td class="text-center">
                                                                <ul class="list-inline">
                                                                <li class="list-inline-item"><a href="<?=base_url('tts/task/insertandupdatetask/'.encrypt($task->tts_task_id))?>"><i class="fa fa-edit color_green"></i> </a></li>
                                                                <li class="list-inline-item"><a href="javascript:void(0)" class="deleteUser"  onclick="deleteTask(<?=$task->tts_task_id;?>)"><i class="fa fa-trash color_red"></i> </a></li>
                                                            </ul>
                                                            </td>
                                                        </tr>
                                                    <?php $i++;
                                                } } ?>


<!--                                                         <tr>
                                                            <th>1</th>
                                                            <th>Janpath Activity Program</th>
                                                            <td class="text-center">Task Title</td>
                                                            <td class="text-center">26/04/2021</td>
                                                            <td class="text-center">Rahul Sharma</td>
                                                            <td class="text-center">High</td>
                                                            <td class="text-center listingStatus"><span class="badge badge-danger">Not Started</span></td>
                                                            <td class="text-center">
                                                                <ul class="list-inline actions_btn">
                                                                    <a href="update-task.php"><li class="list-inline-item"><i class="fa fa-edit color_green"></i></li></a>
                                                                    <a href="javascript:void(0)" class="deleteTask"><li class="list-inline-item"><i class="fa fa-trash color_red"></i></li></a>
                                                                </ul>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>2</th>
                                                            <th>Janpath Activity Program</th>
                                                            <td class="text-center">Task Title</td>
                                                            <td class="text-center">26/04/2021</td>
                                                            <td class="text-center">Rahul Sharma</td>
                                                            <td class="text-center">High</td>
                                                            <td class="text-center listingStatus"><span class="badge badge-success">Completed</span></td>
                                                            <td class="text-center">
                                                                <ul class="list-inline actions_btn">
                                                                    <a href="update-task.php"><li class="list-inline-item"><i class="fa fa-edit color_green"></i></li></a>
                                                                    <a href="javascript:void(0)" class="deleteTask"><li class="list-inline-item"><i class="fa fa-trash color_red"></i></li></a>
                                                                </ul>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>3</th>
                                                            <th>Janpath Activity Program</th>
                                                            <td class="text-center">Task Title</td>
                                                            <td class="text-center">26/04/2021</td>
                                                            <td class="text-center">Rahul Sharma</td>
                                                            <td class="text-center">High</td>
                                                            <td class="text-center listingStatus"><span class="badge badge-warning">Pending</span></td>
                                                            <td class="text-center">
                                                                <ul class="list-inline actions_btn">
                                                                    <a href="update-task.php"><li class="list-inline-item"><i class="fa fa-edit color_green"></i></li></a>
                                                                    <a href="javascript:void(0)" class="deleteTask"><li class="list-inline-item"><i class="fa fa-trash color_red"></i></li></a>
                                                                </ul>
                                                            </td>
                                                        </tr> -->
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

               <?php $this->load->view('tts/common/dashfooter');?>
                    </div>
                    <!-- end main content-->

                </div>
            </div>
            <!-- END layout-wrapper -->

            <!-- JAVASCRIPT -->
        <?php $this->load->view('tts/common/dashfoot');?>
            <script src="<?=base_url('assets/tts/js/tasklist.init.js');?>"></script>

            <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.9.4/jquery.dataTables.min.js"></script> -->
            <!-- <script src="js/bootstrap-datepicker.min.js"></script> -->

            <!-- Init js -->
            <!-- <script src="js/table-responsive.init.js"></script> -->
            <script src="<?=base_url('assets/tts/js/app.js');?>j"></script><script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
            <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>

            <script>
               
            //         $('.deleteTask').click(function() {
            //     swal({
            //         title: 'Are you sure?',
            //         text: "You won't be able to revert this !",
            //         type: 'warning',
            //         showCancelButton: true,
            //         confirmButtonColor: '#3085d6',
            //         cancelButtonColor: '#d33',
            //         confirmButtonText: 'Yes, delete it !'
            //     }).then((result) => {
            //         if (result.value) {
            //             swal(
            //                 'Deleted!',
            //                 'Task has been deleted.',
            //                 'success'
            //                 )
            //         }

            //     })
            // });
            // $(".form-control").click(function(){
            //     $(this).parents(".bmd-form-group").siblings(".bmd-label-floating").addClass("is-focused");
            // });

            // $('#toggleFilter').click(function(event) {
            //     $('.filter_prodcuts').slideToggle();
            // });
        </script>

        <script type="text/javascript">
            $(function(){
                        $("#project").dataTable({
                             "pagingType": "simple_numbers",
                              language: {
                                    searchPlaceholder: "Type Keywords"
                                },
                                 "dom": '<"row"<"pull-left col-md-6"f><"pull-right col-md-6"l>>t<"row"<"col-md-6"i><"col-md-6"p>>'
                        });
                      })
            // $(function(){
            //     $(".project").dataTable({
            //        "pagingType": "simple_numbers"
            //    });
            // });



    function deleteTask(tts_task_id){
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
                data: {tts_task_id:tts_task_id},
                success: function (response) {
                     var res = JSON.parse(response);
                    if(res.status==1){
                        swal(
                            '',
                            res.message,
                            'success'
                            )
                        $('.task-dynamic-'+tts_task_id).remove();
                       // $('#activity_tr_'+activity_id).remove();
                        //jQuery("#tab3-tab").trigger("click");
                    }else{
                        swal("",res.message);
                    }
                }
            });
        }
    })
}
        </script>

         <script>
                 $( document ).ready(function() {
                     $(".dataTables_length .custom-select-sm").removeClass('custom-select'); 
                  });
                 

                </script>
    </body>
    </html>