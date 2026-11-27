<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Approval Request</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <?php $this->load->view('common/dashhead');?>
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
        /*#DataTables_Table_0_length, #DataTables_Table_0_filter{
            display: none;
        }
        #DataTables_Table_0_length1, #DataTables_Table_0_filter1{
            display: block;
        }*/
        .search_filter_btns{
            text-align: center;
        }
        .search_filter_btns li button, .search_filter_btns li a{
            color: #fff;
        }
        .search_filter_btns li button:hover, .search_filter_btns li a:hover{
            color: #fff;
        }
        .btn_refresh{
                background: #556ee5;
        }
    </style>

    <body >

        <!-- Begin page -->
        <div id="layout-wrapper">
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
                                        <li class="list-inline-item"><h4 class="mb-0 font-size-18">Approval Request</h4></li>
                                    </ul>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="<?=base_url('dashboard');?>">Home</a></li>
                                            <li class="breadcrumb-item active">Approval Request</li>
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
                                                
                                                <table id="project" class="datatable table table-striped table-bordered create_task_table_list project">
                                                    <thead>
                                                        <tr>
                                                            <th>S.No.</th>
															 <th>Project Name</th>
                                                             <th class="text-center">Subject</th>
                                                             <th class="text-center">Description</th>
                                                             <th class="text-center">Other</th>
                                                             <th class="text-center">Request Status</th>
                                                             <th class="text-center">Request On</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $i=0;
														if(isset($notifications) && !empty($notifications)){
                                                         foreach($notifications as $reqVal){ $i++ ?>
                                                        <tr class="task-dynamic">
                                                            <th><?=$i?></th>
                                                            <th><?=$reqVal->project_title?></th>
                                                            <td class="text-center"><?=$reqVal->notification_subject;?></td>
                                                            <td><?=$reqVal->notification_message;?></td>
                                                            <td><?=$reqVal->notification_other;?></td>
                                                            <td><?php if($reqVal->timeline_status == 'pending'){
																 echo 'Request In Progress';
																}if($reqVal->timeline_status == 'approve'){
																	echo 'Accept';
																}if($reqVal->timeline_status == 'reject'){
																	echo 'Reject';
																}?>
															</td>
															<td class="text-center"><?=date('d-m-Y', strtotime($reqVal->created_on))?></td>
                                                        </tr>
                                                    <?php } }else{ ?>
														<tr class="task-dynamic"><td class="text-center" colspan="7">Not any request</td></tr>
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
            <!-- <script src="<?=base_url('assets/tts/js/tasklist.init.js');?>"></script> -->
            <script src="<?=base_url('assets/tts/js/tasklist.init.js');?>"></script>
            <script src="<?=base_url('assets/tts/js/app.js');?>"></script>
            <script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
            <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
            <script>
            $(function(){
                        $("#project").dataTable({
                             "pagingType": "simple_numbers",
                              language: {
                                    searchPlaceholder: "Search here"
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

 </script>

           
    </body>
    </html>