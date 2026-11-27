<!doctype html>
<html lang="en">
	<head>
		<meta charset="utf-8" />
		<title>Invoice List</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
        <?php $this->load->view('common/dashhead');?>
		<link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>
		<style type="text/css">
			button#withdraw_invoice {
			width: 180px;
			}
	  		a.btn.btn-raised.btn-sm.btn-success {
			background: #3bbb65;
			}
			input#activity_update_submit {
			background:red!important;
			width: 120px;
			}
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
			/*.task_table_list th:nth-child(odd) {
			background: #005caf;
			color: white;
			font-weight: 400;
			font-size: 10px;
			}*/
			
			/*.task_table_list th:nth-child(even) {
			background: #2DC1FE !important;
			color: white;
			font-weight: 500;
			}*/
			.top_btns_action a.btn {
			background: #ff9f00;
			border: none;
			}
			.top_btns_action .btn-success.focus, .top_btns_action .btn-success:focus {
			box-shadow: none;
			}
			
			.table-bordered thead th {
			background: #6a0d0c;
			color: white;
			font-size: 12px;
			padding: 5px 4px;
			font-weight: 500;
			text-align: center;
			}
			
			hr.Projecthr {
			top: 10px;
			border: 1px solid #ff9f00;
			position: absolute;
			width: 79%;
			margin-top: 0px;
			left: 113px;
			}
			
			.datatable ul.list-inline {
			margin-bottom: 0px;
			}
			.table td {
			padding: 10px !important;
			}
			
			a {
			color: #005caf;
			}
			
			hr.Projecthr {
			width: 100%;
			margin-left: 0px;
			margin-top: 0px;
			position: absolute;
			top: 10px;
			left: 0px;
			}
			.page-title-box .list-inline-item {
			background: #f8f8fb;
			position: relative;
			z-index: 1;
			padding-right: 8px;
			}
			
			.page-title-box .page-title-right {
			padding-left: 8px;
			background: #f8f8fb;
			z-index: 1;
			}

			@media screen and (min-width: 1920px) {

				.table-bordered thead th {
    font-size: 15px;
}

.table td {
    font-size: 14px;
}
			}

/*my css code*/
div#ModalWithdraw .modal-body {
    width: 100%;
    position: absolute;
    top: 0px;
    padding: 11px 0px;
    left: 0px;
    margin: -1px 0px 0px!important;
    right: 0px;
    background: #6a0d0c;
    border-radius: 7px 7px 0px 0px;
}
div#ModalWithdraw .modal-content {
    border: none;
}

div#ModalWithdraw .modal-body p {
    margin: 0px;
    color: #fff;
    text-align: center;
}
div#ModalWithdraw textarea#withdrawn_reason {
    margin-top: 41px;
    padding: 8px 10px;
    font-size: 11px;
}
div#ModalWithdraw textarea#withdrawn_reason::placeholder {
    font-size: 11px;
}
/*Responsive start*/
.topnav,
    #page-topbar {
        position: relative !important;
    }
    body[data-layout=horizontal] .page-content {
        margin-top: 0px !important;
    }
    body[data-layout=horizontal] .navbar-header {
        flex-wrap: wrap !important;
    }
    .topnav.mobileNavMenu {
		top: inherit!important;
	}
    @media only screen and (max-width:100000px) {
        header#page-topbar {
            position: relative !important;
        }
    }
    /*end*/
			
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
					<div class="page-content" style="padding-top: 36px;">
						<div class="container-fluid">
							
							
							<!--start page title-->
                            <div class="topspace-20" style="    position: relative;">
                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <ul class="list-inline project_name_drop">
                                        <li class="list-inline-item"> <h4 class="mb-0 font-size-16 text-nowrap">Invoice List</h4></li>
                                        <?php //if(userPermission('add_update_invoice')){ ?>
                                            <li class="list-inline-item"><a href="<?=base_url('ProjectInvoice/manage_invoice')?>" id="" class="btn btn-raised btn-sm btn-success red-tooltip" title="Click to create Invoice"><i class="fas fa-plus"></i> <strong>Create Invoice</strong></a></li>
										<?php // } ?>
									</ul>
                                    <div class="page-title-right">
										<ol class="breadcrumb m-0">
											<li class="breadcrumb-item"><a href="<?=base_url('ProjectInvoice/')?>">Home</a></li>
											<li class="breadcrumb-item active">Invoice List</li>
										</ol>
									</div>
								</div>
                                <hr class="Projecthr">
							</div>
                            <!--end page title-->
							
							<!-- end page title -->
							<div class="row ">
								<div class="col-md-12">
									<div class="card">
										<div class="card-body" style="font-size: 10px;padding-top: 0px;">
											
											<p></p>   
											<div class="">
												<div class="table-responsive mb-0">
													<div class="row" style="width: 100%;margin: 0;">
														<div class="col-md-12  pl-0">
															
														</div>
													</div>
													
													
													<!-- <div class="table-responsive mb-0"> -->
													<table id="agency" class="datatable table table-striped table-bordered task_table_list">
														<thead>
															<tr>
																<th>S.No.</th>
																<th style="width: 12%;">Reference ID</th>
																<th style="width: 16%;">Project Name</th>
																<!--<th>Milestone</th> -->
																<th style="width: 11%;">Invoice Amount</th>
																<th style="width: 10%;">Submitted On</th>
																<th style="width: 11%;">Last Updated on</th>
																<th>View Documents</th>
																<th>Status</th>
																<!-- <th class="text-center">Created On</th> -->
																<th style="width: 9%;">Action</th>
															</tr>
														</thead>
														<tbody id="ajax_list">
															<?php //print_data($_SESSION);
																$cv_agency_role_id = @$this->session->userdata('cv_agency_role_id');
																if(!empty($invoiceList)){ $i=0;
																	foreach($invoiceList as $inVal){$i++; $inVal = (object)$inVal; ?>
																	<tr class="user-dynamic-1">
																		<td class=""><?php echo $i; ?></td>
																		<td class="text-center"><?php echo 'IN'.date('dmy', strtotime($inVal->created_on)).'0'.($inVal->invoice_id); ?></td>
																		<td class="text-left"><?php echo $inVal->project_title; ?></td>
																		<!-- <td class=""><?php echo $inVal->milestone_name; ?></td> -->
																		<td class=""><?php echo moneyFormatIndia($inVal->total_amount); ?></td>
																		<td class=""><?php echo date('d-m-Y', strtotime($inVal->invoice_date)); ?></td>
																		<td class=""><?php echo date('d-m-Y', strtotime($inVal->updated_on)); ?></td>
																		<td class=""><a   data-backdrop="static" data-keyboard="false" title="Download Invoice" href="<?php echo $inVal->invoice_doc; ?>"><i class="fa fa-download"></i> </a></td>
																		<td class=""><?php if($inVal->invoice_status==3){ echo 'Withdrawn';} if($inVal->invoice_status==2){ echo 'Submitted';} if($inVal->invoice_status==1){ echo 'Draft';}  if($inVal->invoice_status==4){ echo 'Returned to Submitter';}  if($inVal->invoice_status==5){ echo 'Pending Release';} if($inVal->invoice_status==6){ echo 'Payment Released';} ?></td>
																		
																		<td class="pt-3">
																			<ul class="list-inline" style="/* text-align: center; */">
																				<li class="list-inline-item text-primary"><a href="<?=base_url('ProjectInvoice/view_invoice/'.$inVal->invoice_id)?>"  data-backdrop="static" data-keyboard="false" title="Action Invoice">
																				<?php $nextApprover = $this->CommonMdl->getNextApprover($inVal->invoice_id); 
																					if(!empty($nextApprover) && $nextApprover->approver_id == $this->session->userdata('cv_user_id') && $inVal->invoice_status!=3 && $inVal->invoice_status!=4  && $inVal->invoice_status!=6){
																						echo '<i class="far fa-hand-point-up"></i>';
																					}else if(($this->CommonMdl->checkInvoiceStatus($inVal->invoice_id)=='approved') && ($inVal->finance_contact_user_id == $this->session->userdata('cv_user_id')) && ($inVal->invoice_status!=3) && ($inVal->invoice_status!=4) && ($inVal->invoice_status!=6)){
																						echo '<i class="far fa-hand-point-up"></i>';
																					}
																				?>
																				</a></li> 
																				<li class="list-inline-item text-primary"><a href="<?=base_url('ProjectInvoice/view_only_invoice/'.$inVal->invoice_id)?>"  data-backdrop="static" data-keyboard="false" title="View Invoice"><i class="fa fa-eye color_blue"></i></a></li> 
																				
																				<?php 
																					//if($inVal->created_by == @$this->session->userdata('cv_user_id')){ $cv_agency_role_id='';}
																					//if($cv_agency_role_id!=3 && $inVal->invoice_status!=2 && $inVal->invoice_status!=3 && $inVal->invoice_status!=5 && $inVal->invoice_status!=6){ 
																					if($inVal->created_by == @$this->session->userdata('cv_user_id') && $inVal->invoice_status!=2 && $inVal->invoice_status!=3 && $inVal->invoice_status!=5 && $inVal->invoice_status!=6){ 
																					?>
																					<li class="list-inline-item"><a href="<?=base_url('ProjectInvoice/manage_invoice/'.$inVal->invoice_id)?>"  data-backdrop="static" data-keyboard="false" title="Edit Invoice"><i class="fa fa-edit color_green"></i> </a></li> 
																					<?php }
																					$res = $this->CommonMdl->checkInvoiceStatus($inVal->invoice_id);
																					if(($inVal->created_by == @$this->session->userdata('cv_user_id')) && ($res == 'pending') && ($inVal->invoice_status!=3)){  ?>
																					<li class="list-inline-item"><a href="javascript:;" class="deleteUser" onclick=""  data-backdrop="static" data-keyboard="false" title="Withdraw"><i class="fa fa-undo color_red withdrawIcon" data-invoice_id="<?php echo $inVal->invoice_id; ?>" data-refrence_id="<?php echo 'IN'.date('dmy').'0'.($inVal->invoice_id); ?>" data-toggle="modal" data-target="#ModalWithdraw"></i> </a></li>
																				<?php } ?>
																			</ul>
																		</td>
																	</tr>
																<?php } }else{ ?>	
																
																<tr class="user-dynamic-1">
																	<td class="" colspan="10"><center>Data not found</center></td>
																	
																</tr>
															<?php } ?>
															
														</tbody>
													</table>
													<div class="row ml-1">
														<!-- <a href="http://demopmis.in/cvtest/master/invoice_management_approver">Approver</a> -->
													</div>
													<!-- </div> -->
													
												</div>
											</div>
										</div>
									</div></div> <!-- end row -->
									
									<!-- Model Return withdraw invoice Start ------------------------->										
									<div class="modal fade" id="ModalWithdraw" tabindex="-1" aria-labelledby="ModalWithdrawLabel" aria-hidden="true">
										<div class="modal-dialog modal-dialog-centered">
											<div class="modal-content p-3">
												<!--<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="top: -9px;float: right;text-align: center;position: relative;left: 483px;color: white !important;background: #ff6464;border-radius: 50%;width: 20px;opacity: 2;"><span aria-hidden="true">×</span></button>
												-->
												<div class="modal-body ml-4 topspace-20">
													<center><span style="color:green;"></span></center>
													<p>Are you sure you want to withdraw Invoice "<span id="refrence_id"> </span>"?</p>
												</div>
												<div class="col-lg-12 text-center">
													<div class="col-lg-12 row text-center mb-3 mt-1" style="margin: 0 auto;">
														<input type="hidden" name="withdraw_invoice_id" id="withdraw_invoice_id" value="">
														<textarea name="withdrawn_reason" placeholder="Enter the reason to withdraw" id="withdrawn_reason" rows="4" cols="120"></textarea>
														<span id="err_withdrawn_reason" style="color:red;"></span>
													</div>
													<ul class="list-inline" style="margin-bottom: 5px;">
														<li class="list-inline-item">
														<input class="btn btn-primary updateActivity" data-dismiss="modal" name="activity_update_submit" id="activity_update_submit" type="submit" value="Close"></li>
														<button class="btn btn-primary updateActivity"  name="withdraw_invoice" id="withdraw_invoice" type="button" style="background:red;border: none;">Withdraw Invoice </button>
													</ul>
												</div>
											</div>
										</div>
									</div>
									<!-- Model Return withdraw invoice Etart ------------------------->	
									
									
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
		
		
		
		/** Set invoice id into popup after click on withdraw icon ******************/	
		$(document).on('click','.withdrawIcon',function() {
			var invoice_id = $(this).data('invoice_id');
			var refrence_id = $(this).data('refrence_id');
			$('#withdraw_invoice_id').val(invoice_id);
			$('#refrence_id').text(refrence_id);
		});
		/** Withdraw invoice here ******************/	
		$(document).on('click','#withdraw_invoice',function() {
			var fund_milestone_id = $(this).val();
			var withdraw_invoice_id = $('#withdraw_invoice_id').val();
			var withdrawn_reason = $('#withdrawn_reason').val();
			if(withdrawn_reason==''){
				$('#err_withdrawn_reason').text('Please enter any reason');
				return false;
				}else{
				$('#err_withdrawn_reason').text('');
			}
			if(withdraw_invoice_id==''){
				$('#err_withdrawn_reason').text('Getting some technical issue. please reload the page');
				return false;
				}else{
				$('#err_withdrawn_reason').text('');
			}
			$.ajax({
				type: "POST",
				url: "<?php echo base_url('ProjectInvoice/withdraw_invoice'); ?>",
				data:{withdraw_invoice_id:withdraw_invoice_id,withdrawn_reason:withdrawn_reason},
				success: function(response){
					response = JSON.parse(response);
					if(response.status==1){        
						swal({
							title : 'Invoice withdraw Successfully',
							html : '',
							type: 'success'
							}).then((result) => {
							if (result.value) {
								window.location.href = "<?php echo base_url('ProjectInvoice'); ?>";
							}
						})
					}
				}
			})
			
		});
		
		
		
		$(function(){
			$("#project").dataTable({
				"pagingType": "simple_numbers",
				language: {
					searchPlaceholder: "Search by Project name"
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