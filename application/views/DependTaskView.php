<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Tasks</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
      <?php $this->load->view('common/dashhead');?>
      <style type="text/css">
          .switch-field label{ width: 50% }

          table.dataTable td {padding: 10px}
          .dataTables_filter{
            float: left;
        }
        .dataTables_length{
            float: right;
        }
        .dataTables_filter input{
            width: 100% !important;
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
                  <?php $this->load->view('common/dashheader');?>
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
                                    <li class="list-inline-item"><h4 class="mb-0 font-size-18"><strong>Project Name: </strong><?=$projectT?><br><small><span class="project-title-text"><?=$taskTitle->task_title?><br> Tasks(Impacted)</span></small></h4></li>
                                    
                                </ul>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="<?=base_url('dashboard/dashboardreporting')?>">Dashboard</a></li>
                                            <li class="breadcrumb-item active">Tasks(Impacted)</li>
                                            <a href="javascript:void(0)" type="button" onclick="window.history.go(-1);" class="btn btn-primary btn-sm"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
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

                                            
                                            <!-- <div class="table-responsive mb-0"> -->
                                                <table id="agency" class="datatable table table-striped table-bordered task_table_list">
                                                    <thead>
                                                        <tr>
                                                            <th style="width: 6%" class="text-left">S.No.</th>
                                                            
                                                            <th class="text-left">Task</th>
                                                            <th class="">Project</th>
                                                            <th class="text-center">Progress (%)</th>
                                                            <th class="text-center">Status</th>
                                                            <th class="text-center">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="ajax_list">

                                                      <?php $i=0; foreach ($dependentTasks as $key => $task) { ?>
                                                        <tr>
                                                        <td class="text-center"><?=++$i?></td>
                                                          <td class="text-left"><?=$task->task_title?></td>
                                                          <td class="text-left"><?=$task->project_title?></td>
                                                          
                                                          <td class="text-center"><?=$task->progress?></td>
                                                          <td class="text-center" style="text-transform: capitalize;">
                                                               <?php 
                                                                switch ($task->currentTaskStatus) {
                                                                      case 'notstart':
                                                                        echo $titlePrefix = "Not Started";
                                                                        break;
                                                                      case 'ontime':
                                                                        echo $titlePrefix = "On Time";
                                                                        break;
                                                                      case 'delayed':
                                                                        echo $titlePrefix = "Delayed";
                                                                        break;
                                                                      case 'completed':
                                                                        echo $titlePrefix = "Compleated";
                                                                        break;
                                                                    }
                                                             ?>
                                                          </td>
                                                          <td class="text-center"><a href="<?=base_url('dashboard/taskdependencyreporting/'.$task->currentTaskStatus.'/'.encrypt($task->project_task_id).'/dependlisting'.'/'.$task->project_id)?>"><i class="fa fa-eye"></i></a></td>
                                                        </tr>
                                                      <?php } ?>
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
                <script src="<?=base_url('assets/public/js/tasklist.init.js');?>"></script>
                
             
                <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
                <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>


                <!-- Init js -->
                <script src="js/table-responsive.init.js"></script>

                <script type="text/javascript">
                     $(function(){
                        $("#agency").dataTable({
                             "pagingType": "simple_numbers",
                              language: {
                                    searchPlaceholder: "Search by name"
                                },
                                 "dom": '<"row"<"pull-left col-md-6"f><"pull-right col-md-6"l>>t<"row"<"col-md-6"i><"col-md-6"p>>'
                        });
                      })
                    // $(function(){
                    //     $("#agency").dataTable();
                    //   })
                </script>

                 
                <script>
        
                    $(".form-control").click(function(){
                        $(this).parents(".bmd-form-group").siblings(".bmd-label-floating").addClass("is-focused");
                    });

                    $('#toggleFilter').click(function(event) {
                        $('.filter_prodcuts').slideToggle();
                    });




                </script>

                <script>
    </script>
     <script>
                 $( document ).ready(function() {
                     $(".dataTables_length .custom-select-sm").removeClass('custom-select'); 
                  });
                 

                </script>
            </body>
            </html>