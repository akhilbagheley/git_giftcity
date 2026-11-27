<!doctype html>
<html lang="en">
   <head>
      <meta charset="utf-8" />
      <title>Project List</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta content="" name="description" />
      <meta content="pwc" name="author" />
      <!-- App favicon -->
      <link rel="stylesheet" href="<?=base_url('assets/tts/css/demo.css');?>">
      <link rel="stylesheet" href="<?=base_url('assets/tts/css/theme1.css');?>">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">

    <?php $this->load->view('common/dashhead');?>
    <?php $this->load->view('common/dashheader');?>

      <style type="text/css">
       
      </style>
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
                                        <li class="list-inline-item"><h4 class="mb-0 font-size-18">Project List</h4></li>
                                    </ul>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="<?=base_url('tts/dashboard')?>">Home</a></li>
                                            <li class="breadcrumb-item active">Project List</li>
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

                                        <div class="">
                                            <div class=" mb-0">
                                                

                                                 

                                                <table id="project" class="datatable table table-striped table-bordered create_task_table_list project">
                                                    <thead>
                                                        <tr>
                                                            <th>S.No.</th>
                                                            <th>Project Name</th>
                                                             <th class="text-center">Total Tickets</th>
                                                             <th class="text-center">Completed Tickets</th>
                                                             <th class="text-center">Ongoing Tickets </th>
                                                             <th class="text-center">Delayed Tickets</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                 <?php if (isset($projects) && !empty($projects)) {
                                                        $i = 1;

                                                        // allProjectTaskStatusView
                                                            foreach ($projects as $project) { ?>
                                                            <td ><?=$i?></td>
                                                            <td ><?=$project->project_title?></td>
                                                             <td class="text-center">
                                                              <?php if($project->tts_tasks_count != 0){ ?><u><a title="Click Here" class="font-weight-bold"  href="<?=base_url('tts/dashboard/allprojecttaskstatus?project_id='.$project->project_id);?>"><?=$project->tts_tasks_count?> <?php echo '</a></u>'; }else { echo $project->tts_tasks_count; } ?></td>
                                                              <td class="text-center"><?php if($project->tts_tasks_completed_count != 0){ ?><u><a title="Click Here" class="font-weight-bold" href="<?=base_url('tts/dashboard/projectsAllTasksListing?tts_task_status_id=3&project_id='.$project->project_id);?>"><?=$project->tts_tasks_completed_count?> <?php echo '</a></u>'; }else { echo $project->tts_tasks_completed_count; } ?></td>

                                                              <td class="text-center"><?php if($project->tts_tasks_ongoing_count != 0){ ?><u><a title="Click Here" class="font-weight-bold" href="<?=base_url('tts/dashboard/projectsAllTasksListing?tts_task_status_id=1&project_id='.$project->project_id);?>"><?=$project->tts_tasks_ongoing_count?> <?php echo '</a></u>'; }else { echo $project->tts_tasks_ongoing_count; } ?></td>

                                                               <td class="text-center"><?php if($project->tts_tasks_delayed_count != 0){ ?><u><a title="Click Here" class="font-weight-bold" href="<?=base_url('tts/dashboard/projectsAllTasksListing?tts_task_status_id=2&project_id='.$project->project_id);?>"><?=$project->tts_tasks_delayed_count?> <?php echo '</a></u>'; }else { echo $project->tts_tasks_delayed_count; } ?></td>

                                                           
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


            </div>
            <!-- end row -->
         </div>
         <!-- container-fluid -->
      </div>
      <!-- End Page-content -->
      <!-- Modal -->
       <?php $this->load->view('common/dashfooter');?>
       <?php $this->load->view('common/dashfoot');?>

            <script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
            <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>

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