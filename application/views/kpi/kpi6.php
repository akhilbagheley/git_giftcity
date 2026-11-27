<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>UWM</title>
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
                        
                            <div class="projectline">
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
                                                            <th style="width: 1%">#</th>
                                                            <th style="width: 20%" >Title</th>
                                                            <th style="width: 11%" >Type</th>                                         
                                                            <th style="width: 11%" class="text-center" >Old Start Date</th>
                                                            <th style="width: 11%"class="text-center">Old End Date</th>
                                                            <th style="width: 11%" class="text-center" >New Start Date</th>
                                                            <th style="width: 11%"class="text-center">New End Date</th>
                                                            <th style="width: 11%"class="text-center">Created By</th>
                                                            <th style="width: 11%"class="text-center">Created On</th>
                                                            
                                                        </tr>
                                                    </thead>
                                                    <tbody id="ajax_list">

                                                    <?php $i = 1;foreach ($records as $activity) { ?>
                                                        <tr>
                                                            <td class="text-center"><?=$i?> </td>
                                                             <td class="">
                                                                <?=$activity->timeline->title?>
                                                             </td> 
                                                            <td class=""><?=ucfirst($activity->timeline->type)?></td>
                                                            <td class="text-center"><?=date('d-m-Y', strtotime($activity->timeline->old_start_date))?></td>
                                                            <td class="text-center" ><?=date('d-m-Y', strtotime($activity->timeline->old_end_date))?></td>
                                                            <td class="text-center"><?=date('d-m-Y', strtotime($activity->timeline->new_start_date))?></td>
                                                            <td class="text-center" ><?=date('d-m-Y', strtotime($activity->timeline->new_end_date))?></td>
                                                            <td class="text-center" ><?=$activity->timeline->created_by?></td>
                                                            <td class="text-center" ><?=date('d-m-Y', strtotime($activity->timeline->created_on))?></td>
                                        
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