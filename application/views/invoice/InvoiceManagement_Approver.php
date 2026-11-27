<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Approver-Invoice Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
        <?php $this->load->view('common/dashhead');?>

      
     
      <style type="text/css">
          .switch-field label{ width: 50% }
          .dataTables_filter input { width: 200px !important; }

          .dataTables_length{text-align: right;}
          .dataTables_filter{text-align: left !important;}
		  
		 .table-responsive{
			 overflow-x: hidden !important;
		 }
		 td {
		vertical-align: middle !important;
		padding: 3px !important;
		text-align: center;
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
                                    <li class="list-inline-item"><h4 class="mb-0 font-size-18">Invoice List</h4></li>
                                    
                                </ul>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
                                            <li class="breadcrumb-item active">Invoice List</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-md-12">
                               <div class="card">
                                    <div class="card-body" style="
    font-size: 10px;
">
                                     
                                    <p></p>   
                                        <div class="">
                                            <div class="table-responsive mb-0">
                                                                                                <div class="row" style="width: 100%;margin: 0;">
                                                    <div class="col-md-12  pl-0">
                                                        <ul class="list-inline top_btns_action">
                                                            
                                                            
                                                            <li class="list-inline-item">
                                                                <a href="http://demopmis.in/cvtest/taskactivity/invoice_management_edit" id="" class="btn btn-raised btn-sm btn-success"><i class="fas fa-plus"></i> <strong>Upload Invoice</strong></a>
												

														   </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                                                            
                                            
                                            <!-- <div class="table-responsive mb-0"> -->
                                               <table id="agency" class="datatable table table-striped table-bordered task_table_list">
                                                    <thead>
                                                        <tr>
                                                            <th>S.No.</th>
                                                            <th style="
    width: 12%;
">Reference ID</th>
                                                            <th style="
    width: 12%;
">Project Name</th>
                                                            <th>Agency</th>
                                                            <th style="
    width: 11%;
">Invoice Amount</th>
                                                            <th style="
    width: 10%;
">Submitted On</th>
                                                            <th style="
    width: 11%;
">Last Updated on</th>
                                                             <th>View Documents</th>
                                                            <th>Status</th>
                                                             <!-- <th class="text-center">Created On</th> -->

                                                            <th style="width: 9%;">Action</th>

                                                        </tr>
                                                    </thead>
                                                    <tbody id="ajax_list">

                                           
                                                        <tr class="user-dynamic-1">
                                                            <td class="">1</td>
                                                            <td class="">Sam</td>
                                                            <td class="">sam001</td>
                                                            <td class="">sam@email.com</td>
                                                            <td class="">1111111111</td>
                                                            <td class="">Agency 1</td>
                                                            <td class="">Admin</td>
                                                            <td class="">Active</td>
                                                            <td class="">Status</td>
															 
                                                           <td class="pt-3">
                                                                <ul class="list-inline">
                                                                    <li class="list-inline-item text-primary"><a href="<?=base_url('taskactivity/invoice_management_view_approver');?>" title="View Invoice"><i class="fa fa-eye color_blue"></i> </a></li>
																	<li class="list-inline-item"><a href="<?=base_url('taskactivity/invoice_management_update_activity_approver');?>" title="Edit Invoice"><i class="fa fa-edit color_green"></i> </a></li>
																	<li class="list-inline-item"><a href="javascript:;" class="deleteUser" onclick="" title="Withdraw"><i class="fa fa-undo color_red" data-toggle="modal" data-target="#ModalWithdraw"></i> </a></li>
																</ul>
                                                            </td>
                                                        </tr>
                                                        
                                                        <tr class="user-dynamic-1">
                                                            <td class="">2</td>
                                                            <td class="">Sam</td>
                                                            <td class="">sam001</td>
                                                            <td class="">sam@email.com</td>
                                                            <td class="">1111111111</td>
                                                            <td class="">Agency 1</td>
                                                            <td class="">Admin</td>
                                                            <td class="">Active</td>
                                                            <td class="">Status</td>
															 
                                                           <td class="pt-3">
                                                                <ul class="list-inline" style="
    /* text-align: center; */ <ul class="list-inline">
                                                                    <li class="list-inline-item text-primary"><a href="<?=base_url('taskactivity/invoice_management_view_approver');?>" title="View Invoice"><i class="fa fa-eye color_blue"></i> </a></li>
																	<li class="list-inline-item"><a href="<?=base_url('taskactivity/invoice_management_update_activity_approver');?>" title="Edit Invoice"><i class="fa fa-edit color_green"></i> </a></li>
																	<li class="list-inline-item"><a href="javascript:;" class="deleteUser" onclick="" title="Withdraw"><i class="fa fa-undo color_red" data-toggle="modal" data-target="#ModalWithdraw"></i> </a></li>
																</ul>
                                                            </td>
                                                        </tr>
                                                        
                                                    <tr class="user-dynamic-1">
                                                            <td class="">3</td>
                                                            <td class="">Sam</td>
                                                            <td class="">sam001</td>
                                                            <td class="">sam@email.com</td>
                                                            <td class="">1111111111</td>
                                                            <td class="">Agency 1</td>
                                                            <td class="">Admin</td>
                                                            <td class="">Active</td>
                                                            <td class="">Status</td>
															 
                                                           <td class="pt-3">
                                                                <ul class="list-inline">
                                                                    <li class="list-inline-item text-primary"><a href="<?=base_url('taskactivity/invoice_management_view_approver');?>" title="View Invoice"><i class="fa fa-eye color_blue"></i> </a></li>
																	<li class="list-inline-item"><a href="<?=base_url('taskactivity/invoice_management_update_activity_approver');?>" title="Edit Invoice"><i class="fa fa-edit color_green"></i> </a></li>
																	<li class="list-inline-item"><a href="javascript:;" class="deleteUser" onclick="" title="Withdraw"><i class="fa fa-undo color_red" data-toggle="modal" data-target="#ModalWithdraw"></i> </a></li>
																</ul>
                                                            </td>
                                                        </tr></tbody>
                                                </table>
												<div class="row ml-1">
                                                <a href="<?=base_url('master/invoice_management');?>">Submitter</a>
                                                </div>
                                                    <!-- </div> -->
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div></div> <!-- end row -->
<div class="modal fade" id="ModalWithdraw" tabindex="-1" aria-labelledby="ModalWithdrawLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
   <div class="modal-content">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="
    top: 11px;
    float: right;
    text-align: right;
    position: relative;
    left: -17px;">
          <span aria-hidden="true">×</span>
        </button>
      <div class="modal-body ml-4">
        Are you sure you want to withdraw Invoice "Reference ID"?
      </div>
	       <div class="col-lg-12 text-center">
		<ul class="list-inline">
			<li class="list-inline-item">
			<input class="btn btn-primary updateActivity" name="activity_update_submit" id="activity_update_submit" type="submit" value="Close"></li>
					<input class="btn btn-primary updateActivity"  data-toggle="modal" data-target="#nestedModal"name="activity_update_submit" id="activity_update_submit" type="submit" value="Withdraw Invoice" style="
    border: none;
    background: red;">

		</ul>
	</div>
	 
     
    </div>
      </div>
    </div>
  </div>
</div>
           
<div class="modal fade" id="nestedModal" tabindex="-1" role="dialog" aria-labelledby="nestedModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="
    top: 11px;
    float: right;
    text-align: right;
    position: relative;
    left: -17px;">
          <span aria-hidden="true">×</span>
        </button>
      <div class="modal-body text-center">
        Invoice "Reference ID" has been withdrawn!
      </div>
   <div class="col-lg-12 text-center">
		<ul class="list-inline">
			<li class="list-inline-item">
			<input class="btn btn-primary updateActivity"  data-dismiss="modal" aria-label="Close" name="activity_update_submit" id="activity_update_submit" type="submit" value="OK" style="
    width: 100px;float: none;
    font-size: 14px;
    font-weight: 600;
    line-height: 1;
    color: aliceblue;
    text-shadow: none;
    opacity: unset;"></li>
		</ul>
	</div>
      </div>
    </div>
  </div>
</div>		   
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
                <script src="<?=base_url('assets/public/js/bootstrap-datepicker.min.js');?>"></script>

                <!-- Init js -->
                <script src="js/table-responsive.init.js"></script>

                <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
                <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>


                


                <script type="text/javascript">
                    $(function(){
                        $("#project").dataTable({
                             "pagingType": "simple_numbers",
                              language: {
                                    searchPlaceholder: "Search by project name"
                                },
                                 "dom": '<"row"<"pull-left col-md-6"f><"pull-right col-md-6"l>>t<"row"<"col-md-6"i><"col-md-6"p>>'
                        });
                      })


                    $(document).ready(function() {
                        $('#example').DataTable();
                    } );
                </script>

                 
                <script>
                    $('.deleteevent').click(function() {
                swal({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this !",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it !'
                }).then((result) => {
                    if (result.value) {
                        swal(
                            'Deleted!',
                            'Project has been deleted.',
                            'success'
                            )
                    }

                })
            });
                    $(".form-control").click(function(){
                        $(this).parents(".bmd-form-group").siblings(".bmd-label-floating").addClass("is-focused");
                    });

                    $('#toggleFilter').click(function(event) {
                        $('.filter_prodcuts').slideToggle();
                    });
                </script>

                 <script>
                 $(function() {
                     $("[name=project_length]").removeClass('custom-select'); 
                  });

                 

                </script>

                
            </body>
            </html>