<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>TTS Task Status Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('tts/common/dashhead');?>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
    <style>
        .dataTables_filter{
            float: left;
        }
        .dataTables_length{
            float: right;
        }
        .dataTables_filter input{
            width: 100% !important;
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
                                        <li class="list-inline-item"><h4 class="mb-0 font-size-18">TTS Task Status Management</h4></li>
                                    </ul>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="<?=base_url('tts/dashboard');?>">Home</a></li>
                                            <li class="breadcrumb-item active">TTS Task Status Management</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-body">

                                        


                                        <div class="">
                                            <div class="table-responsive mb-0">
                                                <!-- <div class="row" style="width: 100%;margin: 0;">
                                                    <div class="col-md-6 offset-md-6 text-right pr-0">
                                                        <ul class="list-inline top_btns_action">
                                                            <li class="list-inline-item">
                                                                <a href="add-task-status.php" id="" class="btn btn-raised btn-sm btn-success"><i class="fas fa-plus"></i> Create Task Status</a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div> -->

                                        <table id="project" class="datatable table table-striped table-bordered category_table_list project">
                                                    <thead>
                                                        <tr>
                                                            <th>S.No.</th>
                                                            <th>Name</th>
                                                            <th class="text-center">Status</th>
                                                            <th class="text-center">Action</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody>
                                                    <?php if (isset($tts_task_status) && !empty($tts_task_status)) {
                                                        $i = 1;
                                                            foreach ($tts_task_status as $tts_task_status_single) { ?>
                                                        <tr>
                                                             <td class=""><?=$i?> </td>
                                                            <td ><?=$tts_task_status_single->tts_task_status_title?></td>
                                                            <td class="text-center"><?=($tts_task_status_single->tts_task_status == 1)?'Active':'Inactive'?></td>
                                                            <td class="text-center"><a href="<?=base_url('tts/master/ttstaskstatus/'.$tts_task_status_single->tts_task_status_id)?>"><i class="fa fa-edit color_green"></i> </a></td>
                                                        </tr>
                                                    <?php $i++;
                                                } } ?>
 
                                                        
                                                    </tbody>

                                                </table>
                                                <!-- </div> -->

                                            </div>
                                        </div>
                                    </div>
                                </div> <!-- end col -->
                            </div> <!-- end row -->

                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body">
                                        <span class="card-title display-4 mb-4"><?php if(isset($edit_tts_task_status_data) && !empty($edit_tts_task_status_data)) echo 'Update Status'; else echo 'Add Status';?></span>

                                <?php if(isset($edit_tts_task_status_data) && !empty($edit_tts_task_status_data)){ ?> 
                                <a class="btn btn-success btn-sm mb-4 float-right" href="<?= base_url('tts/master/ttstaskstatus'); ?>"><i class="fas fa-plus"></i>Add Status</a>
                                <?php  } ?>

                                
                                <?php if(!empty($this->session->flashdata('message'))){ ?>
                                    <p class="alert alert-primary alert-dismissable" role="alert">
                                    <?php echo $this->session->flashdata('message'); }?> 
                                    </p> 
                                            
                                        <form id="" class="float-none mt-3"  action="<?=base_url('tts/master/addEditTTSTaskStatus'); ?>" method="POST" onsubmit="return validateForm()">


                                                   <?php if(isset($edit_tts_task_status_data) && !empty($edit_tts_task_status_data)){ ?> 
                                                    <input name="tts_task_status_id" value="<?=$edit_tts_task_status_data->tts_task_status_id?>" type="hidden" />
                                <?php  } ?>    
                                            <div class="col-md-12">

                                                <div class="form-group">
                                                    <label class="">Name</label>
                                                    <div class="">
                                                        <div class=" input-group">
                                                               <input class="form-control" type="text" onkeyup="leftTrim(this)" onkeypress="return withoutspecialnumeric(event)"  name="tts_task_title" id="tts_task_title" placeholder="Enter Status Name" value="<?php if(isset($edit_tts_task_status_data) && !empty($edit_tts_task_status_data)) echo $edit_tts_task_status_data->tts_task_status_title; ?>" >
                                                             

                                                        </div>
                                                         <span id="error_tts_task_title" class="text-danger"></span>

                                                    </div>
                                                </div>
                                                <span id="" class="text-danger"></span>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group row">
                                                    <label class="col-form-label col-lg-12">Select Status</label>
                                                    <div class="col-lg-12">
                                                        <div class=" input-group">
                                                        <div class="switch-field">
                                                            <input type="radio" id="active" name="tts_task_status"
                                                            id="agency_status" value="1" checked <?php if(isset($edit_tts_task_status_data) && $edit_tts_task_status_data->tts_task_status == 1) echo "checked";  ?> />
                                                            <label for="active">Active</label>
                                                            <input type="radio" id="inactive" name="tts_task_status" value="0" <?php if(isset($edit_tts_task_status_data) && $edit_tts_task_status_data->tts_task_status == 0) echo "checked";  ?> />
                                                            <label for="inactive">Inactive</label>
                                                            </div>
                                                        </div>
                                                        
                                                        <span id="" class="text-danger"></span>
                                                    </div>
                                                </div>
                                            </div>

                                                <div class="row justify-content-end">
                                            <div class="col-lg-12 text-center">
                                                <ul class="list-inline">
                                                    <li class="list-inline-item">
                                                        <input style="margin-top:20px; " class="btn btn-primary createTask" type="submit" name="insert_agency"  id="insert_agency" value="Save Status">
<!--                                                 <a class="btn btn-primary createTask"></a>
 -->                                            </li>
                                           
                                            </ul>
                                            </div>
                                        </div>   
<!-- 
                                            <div class="row justify-content-end">
                                                <div class="col-lg-12 text-center mt-4">
                                                    <ul class="list-inline">
                                                        <li class="list-inline-item">
                                                            <a class="btn btn-primary addTaskStatus">Submit</a>                     
                                                        </li>

                                                    </ul>
                                                </div>
                                            </div>   -->        
                                        </form>
                                    </div>
                                </div>
                            </div>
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
             <script src="<?=base_url('assets/tts/js/app.jss');?>"></script><script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
            <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>

            <script>
                $('.addTaskStatus').click(function(event) {
                    swal({
                        title : 'Task has been added successfully',
                        html : '',
                        type: 'success'
                    }).then((result) => {
                        if (result.value) {
                            window.location.href = "task-status-management.php";
                        }
                    })

                }); 
            //         $('.deleteevent').click(function() {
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
            $(".form-control").click(function(){
                $(this).parents(".bmd-form-group").siblings(".bmd-label-floating").addClass("is-focused");
            });

            $('#toggleFilter').click(function(event) {
                $('.filter_prodcuts').slideToggle();
            });
        </script>

        <script type="text/javascript">

           

            $(function(){
                        $("#project").dataTable({
                             "pagingType": "simple_numbers",
                              language: {
                                    searchPlaceholder: "Search by name"
                                },
                                 "dom": '<"row"<"pull-left col-md-6"f><"pull-right col-md-6"l>>t<"row"<"col-md-6"i><"col-md-6"p>>'
                        });
                      });


          
                        
            // $(function(){
            //     $(".project").dataTable({
            //        "pagingType": "simple_numbers"
            //    });
            // });



            function validateForm()
{

 var tts_task_title = $('#tts_task_title').val();


     if(tts_task_title == ''){
           $('#error_tts_task_title').html('Please enter status name');
           $('html,body').animate({scrollTop: $("#tts_task_title").offset().top - 190},'slow');
             return false;
         }
         else{
           $('#error_tts_task_title').html('');
         }

}
        </script>

        <script >
            
             $(function() {
                     $("select.custom-select-sm").removeClass('custom-select'); 
                  });
             
        </script>
    </body>
    </html>