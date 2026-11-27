<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title><?=$page_title?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/dashhead');?>
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
      <style type="text/css">
         
          .dataTables_length{text-align: right;}
          .dataTables_filter{text-align: left !important; width:250px;}
           .dataTables_filter input{ width:200px !important;}
           
			hr.Projecthr {
			border: 1px solid #ff9f00;
			width: 72%;
			margin-left: 115px;
			margin-top: -34px;
			}
            .badge-primary {
                color: #fff;
                background-color: #005caf !important;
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
                        <div class="projectline topspace-20">
                           <div class="page-title-box d-flex align-items-center justify-content-between">
                               <h4 class="mb-0 font-size-18"><?=$page_title?></h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="<?=base_url('dashboard');?>">Home</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);"><?=$page_title?></a></li>
<!--                                              <li class="breadcrumb-item"><a href="javascript: void(0);">Tracks</a></li>
                                        <li class="breadcrumb-item active">Activity List ( Updated in last 24 hour )</li> -->
                                    </ol>
                                </div>
                            </div>
                            <hr class="Projecthr">
                        </div>
                        

                        <!-- end page title -->

                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="">
                                            <div class="table-responsive mb-0">

                                                <table id="project" class="datatable table table-striped table-bordered create_task_table_list project">
                                                    <thead>
                                                        <tr>
                                                            <th>S.No.</th>
                                                            <th class="text-center">Ticket Name</th>
                                                            <th class="text-center">Project Name</th>
                                                            <th>Partner Name</th>
                                                             <th class="text-center">Due Date</th>
                                                             <th >Assigned To</th>
                                                             <th >Priority</th>
                                                            <th class="text-center">Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                         
                                                    <?php if (isset($tasks) && !empty($tasks)) {
                                                        $i = 1;
                                                            foreach ($tasks as $task) { ?>
                                                            <tr class="task-dynamic-<?=$task->tts_task_id;?>">
                                                            <td class="text-center"><?=$i?></td>
                                                            <td class="text-center"><?=$task->tts_task_title?></td>
                                                            <td class="text-left"><?=$task->project_id?></td>
                                                            <td class="text-center" ><?=$task->agency_name?></td>
                                                            <td class="text-center"><?=date('d-m-Y', strtotime($task->tts_task_due_date))?></td>
                                                            <td class="text-center" ><?=$task->tts_task_assigned_to?></td>
                                                            <td class="text-center"><?=$task->tts_task_priority_id?></td>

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
                <script src="https://themesbrand.com/skote/layouts/assets/js/pages/tasklist.init.js"></script>
                <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
                
                <script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>                <script src="https://themesbrand.com/skote/layouts/vertical/assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>

                <!-- Init js -->
                <script src="js/table-responsive.init.js"></script>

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
                
                </script>

                 <script>
                 $( document ).ready(function() {
                     $(".dataTables_length .custom-select-sm").removeClass('custom-select'); 
                  });
                 

                </script>

                 


                
            </body>
            </html>