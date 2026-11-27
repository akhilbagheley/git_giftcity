<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Add/Edit Project</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('tts/common/dashhead');?>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">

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
                                        <li class="list-inline-item"><h4 class="mb-0 font-size-18">Add/Edit Project</h4></li>
                                    </ul>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="<?=base_url('tts/dashboard');?>">Home</a></li>
                                            <li class="breadcrumb-item active">Add/Edit Project</li>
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

                                        <div class="row">
                                            <div class="col-md-12 text-right mb-2">
                                                <a href="" class="btn btn-success btn-sm" data-toggle="modal" data-target="#cv-task-model" title="Central Vista Projects"> CV Projects </a>
                                            </div>
                                            
                                        </div>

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


                                                 <table id="project" class="datatable table table-striped table-bordered project_table_list project">
                                                    <thead>
                                                        <tr>
                                                            <th>S.No.</th>
                                                            <th>Project Name</th>
                                                            <th class="text-center">Status</th>
                                                            <th class="text-center">Action</th>

                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                          <?php if (isset($projects) && !empty($projects)) {
                                                        $i = 1;
                                                            foreach ($projects as $projectdata) { ?>
                                                        <tr>
                                                            <td class=" text-center"><?=$i?> </td>
                                                            <td class=""><?=$projectdata->project_title?></td>
                                                            <td class="text-center"><?= ($projectdata->project_status == 1)?'Active':'Inactive'?></td>
                                                           <td class="text-center"><a href="<?=base_url('tts/master/projects/'.$projectdata->project_id)?>"><i class="fa fa-edit color_green"></i> </a></td>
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
                                  <span class="card-title display-4 mb-4"><?php if(isset($edit_project_data) && !empty($edit_project_data)) echo 'Update Project'; else echo 'Add Project';?></span>

                                <?php if(isset($edit_project_data) && !empty($edit_project_data)){ ?> 
                                <a class="btn btn-success btn-sm mb-4 float-right" href="<?=base_url('tts/master/projects'); ?>"><i class="fas fa-plus"></i>Add Project</a>
                                <?php  } ?>

                                
                                <?php if(!empty($this->session->flashdata('message'))){ ?>
                                    <p class="alert alert-primary alert-dismissable" role="alert">
                                    <?php echo $this->session->flashdata('message'); }?> 
                                    </p> 
                                        <!-- <h4 class="card-title mb-4">Create New Task</h4> -->
                                        <form  class="float-none mt-3" action="<?= base_url('tts/master/addEditProject'); ?>" method="POST" onsubmit="return validateForm()" enctype='multipart/form-data'>

                                            <input name="project_id" id="project_id" value="<?php if(isset($edit_project_data) && !empty($edit_project_data)){ echo $edit_project_data->project_id; }?>" type="hidden" />   

                                            <div class="col-md-12">

                                                <div class="form-group">
                                                    <label class="">Project Name</label>
                                                    <div class="">
                                                        <div class=" input-group">
                                                             <input id="project_title" name="project_title" type="text" class="form-control" placeholder="Enter Project Name"  onkeyup="leftTrim(this)"  value="<?php if(isset($edit_project_data) && !empty($edit_project_data)) echo $edit_project_data->project_title; ?>">
                                                        </div>
                                                         <span id="error_project_title" class="text-danger"></span>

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
                                                                        <input type="radio" id="active" name="project_status"
                                                                        id="active" value="1" checked <?php if(isset($edit_project_data) && $edit_project_data->project_status == 1) echo "checked";  ?> />
                                                                        <label for="active">Active</label>
                                                                        <input type="radio" id="inactive" name="project_status" value="0" <?php if(isset($edit_project_data) && $edit_project_data->project_status == 0) echo "checked";  ?> />
                                                                        <label for="inactive">Inactive</label>
                                                                    </div>

                                                                </div>
                                                                <span id="error_project_status" class="text-danger"></span>
                                                        
                                                    </div>
                                                </div>
                                            </div>

                                     <div class="row justify-content-end">
                                                    <div class="col-lg-12 text-center">
                                                        <ul class="list-inline">
                                                            <li class="list-inline-item">
                                                              <input class="btn btn-primary createTask" type="submit" name="project_submit"  id="project_submit" value="Save Project">
                                                          </li>
                                            <!-- <li class="list-inline-item">
                                                <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#myModal">Preview</a>
                                            </li> -->
                                        </ul>
                                    </div>
                                </div>
<!-- 
                                            <div class="row justify-content-end">
                                                <div class="col-lg-12 text-center mt-2">
                                                    <ul class="list-inline">
                                                        <li class="list-inline-item">
                                                            <a class="btn btn-primary addProjectStatus">Submit</a>                     
                                                        </li>

                                                    </ul>
                                                </div>
                                            </div>    -->       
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




            <div id="cv-task-model" class="modal fade" role="dialog">
                  <div class="modal-dialog">

                    <!-- Modal content-->
                    <div class="modal-content">
                        <div class="modal-header bg-primary">
                            
                            <h4 class="modal-title text-light">CV Projects</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                       
                        <div class="modal-body" id="">
                            <table id="cv-task" class="datatable table table-striped table-bordered category_table_list project">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Project Name</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php $j=0; if (isset($cv_projects) && !empty($cv_projects)) {
                                         
                                        foreach ($cv_projects as $cvprojects) { $j++; ?>
                                    <tr>
                                         <td class=""><?=$j;?> </td>
                                        <td ><?=$cvprojects->project_title;?></td>
                                           <td class="text-center"><?= ($cvprojects->project_status == 1)?'Active':'Inactive'?></td>
                                        
                                    </tr>
                                <?php } } ?>
                                    
                                </tbody>
                            </table>                          
                        </div>
                          
                      
                    </div>

                  </div>
                </div>



            <script>
                $('.addProjectStatus').click(function(event) {
                    swal({
                        title : 'Project has been added successfully',
                        html : '',
                        type: 'success'
                    }).then((result) => {
                        if (result.value) {
                            window.location.href = "";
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

            // $('#toggleFilter').click(function(event) {
            //     $('.filter_prodcuts').slideToggle();
            // });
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

            //  $(function(){
            // $("#cv-task").dataTable({
            //                  "pagingType": "simple_numbers",
            //                   language: {
            //                         searchPlaceholder: "Search by name"
            //                     },
            //                      "dom": '<"row"<"pull-left col-md-6"f><"pull-right col-md-6"l>>t<"row"<"col-md-6"i><"col-md-6"p>>'
            //             });
            //           });


            // $(function(){
            //     $(".project").dataTable({
            //        "pagingType": "simple_numbers"
            //    });
            // });



    function validateForm()
    {

        var project_title = $('#project_title').val();


        if(project_title == ''){
           $('#error_project_title').html('Please enter project name');
           $('html,body').animate({scrollTop: $("#project_title").offset().top - 190},'slow');
           return false;
       }
       else{
           $('#error_project_title').html('');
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