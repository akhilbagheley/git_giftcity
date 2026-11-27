<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Activity Highlights</title>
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

        .kpi_table_list thead tr th:nth-child(1){
            width: 1% !important;
        }
        .kpi_table_list thead tr th:nth-child(2){
            width: 12% !important;
            text-align:left;
        }
        .kpi_table_list thead tr th:nth-child(4){
            width: 13% !important;
            text-align:left;
        }
        .kpi_table_list thead tr th:nth-child(5){
            width: 17% !important;
        }
        .kpi_table_list thead tr th:nth-child(6){
            width: 8% !important;
        }
        .kpi_table_list thead tr th:nth-child(7){
            width: 12% !important;
        }
        .kpi_table_list thead tr th:nth-child(8){
            width: 9% !important;
        }
        .kpi_table_list thead tr th:nth-child(9){
            width: 12% !important;
        }
        .kpi_table_list thead tr th:nth-child(10){
            width: 13% !important;
        }

body[data-layout=horizontal] .page-content {
    padding-top: 63px !important;
}
.card-body p {
    margin-bottom: 0px;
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
                    <div class="">

                        <!-- start page title -->
                       
                            <div class="projectline" style="position: relative;">
                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <ul class="list-inline project_name_drop">
                                    <li class="list-inline-item"><h4 class="mb-0 font-size-18"><strong>Project Name: </strong><?=$project_title?></h4></li>
                                    
                                </ul>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="<?=base_url('dashboard/dashboardreporting')?>">Dashboard</a></li>
                                            <li class="breadcrumb-item active"><?=$progress_kpi?></li>
                                        </ol>
                                    </div>
                                </div>
                                <hr class="Projecthr">
                            </div>
                            
                            
                             <div>
                               <small><span class="project-title-text"> <?=$type_name?></span></small>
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
                                                <table id="agency" class="datatable table table-striped table-bordered task_table_list kpi_table_list">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Activity Name</th>
                                                            <th class="text-left">Stage</th>
                                                            <?php if(isset($records[0]) && isset($records[0]->track_title)){ ?>
                                                            <th>Track</th> 
                                                            <?php } ?>
                                                            <th>Task</th>                                         
                                                            <th class="text-center" >Start Date</th>
                                                            <th class="text-center">End Date</th>
                                                            <th class="text-center" >Delayed By(in days)</th>
                                                            <th class="text-center" >Last Ahead On</th>
                                                            <th class="text-center">Actual Progress (%)</th>
                                                            <th class="text-center">Required Progress (%)</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="ajax_list">

                                                    <?php $i = 1;foreach ($records as $activity) { ?>
                                                        <tr>
                                                            <td class="text-center"><?=$i?> </td>
                                                             <td class="">
                                                                <?=$activity->activity_title?>
                                                             </td>
                                                             <td class="">
                                                                <?=$activity->stage_title?>
                                                             </td>
                                                             <?php if(isset($records[0]->track_title) && $activity->track_title){ ?>
                                                                <td><?=$activity->track_title?></td> 
                                                            <?php } ?> 
                                                            <td class=""><?=$activity->path?></td>
                                                            <td class="text-center"><?=date('d-m-Y', strtotime($activity->activity_start_date))?></td>
                                                            <td class="text-center" ><?=date('d-m-Y', strtotime($activity->activity_end_date))?></td>
                                                            <td class="text-center">
                                                            <?php if($activity->status=='delayed' || $activity->status=='ontime'){ ?>
                                                              <?php //$activity->delayedByLabel?> <?=$activity->taskDelayedBy?> 
                                                            <?php }else{
                                                                if($activity->status=='completed'){
                                                                echo 'Completed';
                                                              }else{
                                                                echo 'Not Started';
                                                              }
                                                            }?>
                                                            </td>
                                                            <td class="text-center">
                                                            <?php 
                                                                // if($activity->logstatus=='delayed'){
                                                                //     echo 'Delayed';
                                                                // }
                                                                // if($activity->logstatus=='ontime'){
                                                                //     echo 'Ontime';
                                                                // }
                                                                // if($activity->logstatus=='completed'){
                                                                //     echo 'Completed';
                                                                // }
                                                                // if($activity->logstatus=='notstart'){
                                                                //     echo 'Not Started';
                                                                // }
                                                            ?>
                                                              <?=date('d-m-Y', strtotime($activity->logdate))?></td>
                                                            
                                                            <td class="text-center"><?=$activity->activity_progress?></td>
                                                            <td class="text-center"><?=$activity->requiredPercentage?></td>

                                                        </tr>
                                                    <?php $i++;
                                                }  ?>
                                                      
                                                    </tbody>
                                                </table>
                                                    <!-- </div> -->
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div> <!-- end col -->
                                </div> <!-- end row -->

                                
                        </div>
                        <!-- End Page-cent -->
    <div class="modal fade remarksModel" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
      </div>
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
                            "ordering": false,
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
     $( document ).ready(function() {
         $(".dataTables_length .custom-select-sm").removeClass('custom-select'); 
      });
    </script>
  </body>
</html>