<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title><?=$type_name?></title>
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
width: 28% !important;
}
.kpi_table_list thead tr th:nth-child(4){
width: 15% !important;
}
.kpi_table_list thead tr th:nth-child(6){
width: 10% !important;
}
.kpi_table_list thead tr th:nth-child(7){
width: 10% !important;
}
.kpi_table_list thead tr th:nth-child(8){
width: 12% !important;
}
.kpi_table_list thead tr th:nth-child(9){
width: 9% !important;
}
.kpi_table_list thead tr th:nth-child(10){
width: 9% !important;
}

hr.Projecthr {
    border: 1px solid #ff9f00;
    position: absolute;
    margin: 0px !important;
    width: 100%;
    left: 0px;
    top: 9px;
}
body[data-layout=horizontal] .page-content {
    padding-top: 63px;
}

.card-body p {
    margin-bottom: 0px;
}
table.table-bordered.dataTable tbody td {
    text-align: center;
}
body[data-layout=horizontal] .page-content {
    padding-top: 61px;
}
.pull-left {
    padding-left: 0px;
}
.widthAgency2 {
    width: 5% !important;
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
                        <div class="projectline topspace-20" style="position: relative;">
                            
                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                  <h4 class="mb-0 font-size-18"> Partner Name: <?=$agency_name?><br> </h4>
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="<?=base_url('dashboard')?>">Home</a></li>
                                            <li class="breadcrumb-item active"><?=$type_name?></li>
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
                                                            <th class="">S.No.</th>
                                                            <th class="text-left" width="20%">Project Name</th>
                                                            <th class="">Project Budgeted Cost (₹ Cr.)</th>
                                                            <th class="">Amount Donated (₹ Cr.)</th>
                                                            <th class="">Amount Utilised (₹ Cr.)</th>
                                                            <th class="">Last Updated on</th>
                                                             
                                                        </tr>
                                                    </thead>
                                                   <tbody id="ajax_list">
													<?php //print_data($_SESSION);
													$cv_agency_role_id = @$this->session->userdata('cv_agency_role_id');
													if(!empty($dataList)){ $i=0;
														foreach($dataList as $inVal){$i++; $inVal = (object)$inVal; ?>
                                                        <tr class="user-dynamic-1">
                                                            <td class=""><?php echo $i; ?></td>
                                                            <td class="text-left"><?php echo $inVal->project_title; ?></td>
                                                            <td class=""><?php echo $inVal->project_budget_cost; ?></td>
                                                            <td class=""><?php echo $inVal->donar_amount_donated; ?></td>
														<?php $amountUtilized = $this->CommonMdl->getDonarAgencyAmountUtlized($inVal->project_id, $inVal->agency_id);?>
                                                             <td class=""><?php echo $amountUtilized; ?></td>
															<td class=""><?php echo date('d-m-Y', strtotime($inVal->updated_on)); ?></td>
                                                        </tr>
													<?php } }else{ ?>	
                                                        <tr class="user-dynamic-1">
                                                            <td class="" colspan="4"><center>Data not found</center></td>
                                                            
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
                            "bAutoWidth": false,
                             "pagingType": "simple_numbers",
                              language: {
                                    searchPlaceholder: "Type Keywords"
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