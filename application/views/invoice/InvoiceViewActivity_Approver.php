<!doctype html>
<html lang="en">
	<head>
		<meta charset="utf-8" />
		<title>View Invoice</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<?php //include 'includes/dashhead.php'; ?>
		<?php $this->load->view('common/dashhead');?>
		<!-- Summernote css -->
		<link href="<?=base_url('assets/public/css/fund_module.css');?>" rel="stylesheet" type="text/css" />
		<!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/css/select2.min.css" rel="stylesheet" /> -->
	</head>
	<body>
		<!-- Begin page -->
		<div id="layout-wrapper">
			<?php $this->load->view('common/dashheader');?>
			<!-- ============================================================== -->
			<!-- Start right Content here -->
			<!-- ============================================================== -->
			<div class="main-content">
				<div class="page-content">
					<div class="container">
						<!-- start page title -->
						<div class="row">
							<div class="col-12">
								<div class="page-title-box d-flex align-items-center justify-content-between">
									<h4 class="mb-0 font-size-18">View Invoice</h4>
									<div class="page-title-right">
										<ol class="breadcrumb m-0">
											<li class="breadcrumb-item"><a href="<?= base_url('master/invoice_management_approver')?>">Invoice Management</a></li>
											<li class="breadcrumb-item active">View Invoice</li>
										</ol>
									</div>
								</div>
							</div>
						</div>
						<!-- end page title -->
						<div class="row">
							<div class="col-md-12">
								<div class="card">
									<form action="" class="sm_inputs" id="add_tasks" enctype="multipart/form-data">
										<div class="card-body">
											<p></p> 
											
											<input type="hidden" name="project_task_activity_id" value="209">
											<div class="outer">
												<div class="row">
													<div class="col-md-6 mb-4">
														<div class="row">
															<div class="col-lg-3">
																<label for="Reference Id" class="form-label">Reference Id</label>					
															</div>
															
															<div class="col-lg-8">
																<div class="row">
																	<input id="activity_ref_id" name="activity_ref_id" type="text" class="form-control" value="" onkeyup="leftTrim(this)" placeholder="Reference Id" readonly="readonly">
																	<span id="error_activity_ref_id" class="text-danger"></span>
																</div>
															</div>
															
														</div>										
														
													</div>
													
													<div class="col-md-6 mb-4">
														<div class="row">
															<div class="col-lg-3">
																<label for="taskname" class="form-label">Invoice Date</label>					
															</div>
															
															<div class="col-lg-6">
																<div class="row">
																	<input type="text" class="form-control disablepicker" value="29-11-2020" id="activity_start_date" name="activity_start_date" style="
																	font-size: 10px;" readonly="">
																	<span id="error_activity_title" class="text-danger"></span>
																	<a href="http://demopmis.in/cvtest/taskactivity/editactivetimeLine/KzhyTHB6UUg5VVNva2UwV2NHd0o5dz09" class="newlabel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Update Timeline">
																		<label class="action_btn">
																			<i class="fas fa-edit" style="top: 9px;position: absolute;right: 7px;"></i>
																		</label>
																	</a>
																</div>
															</div>
															
														</div>												
														
													</div>
													
													
													<div class="col-md-6 mb-4">
														<div class="row">
															<div class="col-lg-3">
																<label for="taskname" class="form-label">Select Project</label>					
															</div>
															
															<div class="col-lg-8">
																<div class="row">
																	<select class="activity_critical form-control" name="activity_critical" id="activity_critical" readonly="">
																		<option value="no" selected=""> No</option>
																		<option value="yes"> Yes</option>
																	</select>
																	<span id="error_activity_progress" class="text-danger"></span>
																</div>
															</div>
															
														</div>												
														
													</div>
													
													
													<div class="col-md-6 mb-4">
														<div class="row">
															<div class="col-lg-3">
																<label for="taskname" class="form-label">Project Cost</label>					
															</div>
															<div class="activity_status">
															</div>
															<div class="col-lg-8">
																<div class="row">
																	<input id="" name="" type="text" class="form-control" value="₹1 Cr" readonly="">
																	
																</div>
															</div>
														</div>												
													</div>
													<div class="col-md-6 mb-4">
														<div class="row">
															<div class="col-lg-4">
																<label for="taskname" class="form-label">Select Payment Milestone</label>					
															</div>
															
															<div class="col-lg-7">
																<div class="row">
																	<select class="activity_critical form-control" name="activity_critical" id="activity_critical" readonly="">
																		<option value="no" selected=""> No</option>
																		<option value="yes"> Yes</option>
																	</select>
																	<span id="error_activity_progress" class="text-danger"></span>
																</div>
															</div>
														</div>												
													</div>
													<div class="col-md-6 mb-4">
														<div class="row">
															<div class="col-lg-4">
																<label for="taskname" class="form-label">Milestone Payable Amount</label>					
															</div>
															<div class="activity_status">
															</div>
															
															<div class="col-lg-7">
																<div class="row">
																	<input id="" name="" type="text" class="form-control" value="₹1 Cr" readonly="" >
																</div>
															</div>
														</div>												
													</div>
													<div class="col-md-3 mb-4">
														<div class="row">
															<div class="col-lg-3">
																<label for="taskname" class="form-label">Net Cost</label>					
															</div>
															<div class="col-lg-9">
																<div class="row">
																	<input onkeypress="onlynumeric(event)" id="activity_progress" name="activity_progress" type="text" class="form-control" value="100" min="100" readonly="">
																	<span id="error_activity_progress" class="text-danger"></span>
																</div>
															</div>
														</div>												
													</div>
													<div class="col-md-3 mb-4">
														<div class="row">
															<div class="col-lg-4 other-charges">
																<label for="taskname" class="form-label other-charges-2">Other Charges</label>					
															</div>
															<div class="activity_status">
															</div>
															<div class="col-lg-6">
																<div class="row">
																	<input id="" name="" type="text" class="form-control" value="100000" readonly="">
																</div>
															</div>
														</div>												
													</div>
													<div class="col-md-3 mb-4">
														<div class="row">
															<div class="col-lg-3">
																<label for="taskname" class="form-label">Taxes</label>					
															</div>
															<div class="activity_status">
															</div>
															<div class="col-lg-6">
																<div class="row">
																	<input id="" name="" type="text" class="form-control" value="100000" readonly="">
																</div>
															</div>
														</div>												
													</div>
													<div class="col-md-3 mb-4 invoice-amt">
														<div class="row">
															<div class="col-lg-4">
																<label for="taskname" class="form-label">Invoice Amount</label>					
															</div>
															<div class="activity_status">
															</div>
															<div class="col-lg-8">
																<div class="row">
																	<input id="" name="" type="text" class="form-control" value="100000" readonly >
																</div>
															</div>
														</div>												
													</div>
													
													<div class="col-md-6 mb-4">
														<div class="row">
															<div class="col-lg-5">
																<label for="taskname" class="form-label">Invoice Uploaded</label>					
															</div>
															<div class="activity_status">
															</div>
															<div class="col-lg-6">
																<div class="row">
																	<i class="fas fa-file" style="  border-style: dashed !important;color: #556ee6 !important;font-size: 27px !important;border: 1px solid #d2d2d2;padding: 10px;" ></i>
																</div>
															</div>
														</div>												
														
													</div>
													<div class="col-md-6 mb-2 observation-history">
														<div class="row">
															<div class="col-lg-4">
																<label for="taskname" class="form-label">Observation History</label>					
															</div>
															<div class="activity_status">
															</div>
															
															<div class="col-lg-8">
																<div class="remarks-history">
																	<ul id="remark-list" style="list-style:none;">
																		<li class="comment clearfix" id="comment-1">
																			<div class="comment-container clearfix">
																				<div class="comment-details">
																					<div class="posted-by clearfix">
																						<h6>Sh. Mehul Kate<span class="" title=""> (Senior Manager) </span></h6>
																						<div class="user_info">
																							<span class="usermail"><i class="fas fa-landmark"></i> Tata Projects</span>
																							<span class="usermail"><i class="fas fa-envelope"></i> mehulvivekk@tataprojects.com</span>
																							<span class="timeago"><i class="fas fa-calendar-alt"></i> 27-09-2021</span>
																						</div>
																					</div>
																					<p> 
																						User has updated  Image  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/ov14.JPG">ov14.JPG</a>                                            <br>
																					</p>
																				</div>
																			</div>
																		</li>
																		<li class="comment clearfix" id="comment-1">
																			<div class="comment-container clearfix">
																				<div class="comment-details">
																					<div class="posted-by clearfix">
																						<h6>Sh. Mehul Kate<span class="" title=""> (Senior Manager) </span></h6>
																						<div class="user_info">
																							<span class="usermail"><i class="fas fa-landmark"></i> Tata Projects</span>
																							<span class="usermail"><i class="fas fa-envelope"></i> mehulvivekk@tataprojects.com</span>
																							
																							<span class="timeago"><i class="fas fa-calendar-alt"></i> 06-09-2021</span>
																							
																							
																						</div>
																					</div>
																					<p> 
																						User has updated  Image  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/1_EX.JPG">1_EX.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/WP_2.JPG">WP_2.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/WO_5.JPG">WO_5.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/EX_6.JPG">EX_6.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/EX_2.JPG">EX_2.JPG</a>                                            <br>
																					</p>
																				</div>
																			</div>
																		</li>
																		
																		
																		<li class="view-all-btn">
																			<a class="btn-raised" style="cursor: pointer;">View All</a>
																		</li>
																	</ul>
																</div>
															</div>
														</div>												
														
													</div>
													<div class="activity_status">
													</div>
												</div>
												<div class="activity_status">
												</div>
											</div>
											<div class="col-lg-12 text-center" style="border-top: 1px solid #d2d2d2;">
												<ul class="list-inline mt-3">
													<li class="list-inline-item">
														<a href="javascript:;"><input class="btn btn-primary updateActivity" data-toggle="modal" data-target="#ModalWithdraw" name="activity_update_submit" id="activity_update_submit" type="button" value="Return to User" style="background: red;border: none;"></a>
													</li>
												<input class="btn btn-primary updateActivity" name="activity_update_submit" id="activity_update_submit" type="submit" value="Approve Invoice" style="background: #51c851;border: none;"></ul>
											</div>
										</div>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- end row -->
		<div class="modal fade" id="ModalWithdraw" tabindex="-1" aria-labelledby="ModalWithdrawLabel" aria-hidden="true">
			<div class="modal-dialog modal-lg modal-dialog-centered">
				<div class="modal-content">
					<div class="modal-header bg-white">
						<div class="row col-md-12">
							<div class="col-md-11 col-lg-11">
								<h6 class="modal-title">Return Invoice “Reference ID” to User</h6>
							</div>
							<div class="col-md-1 col-lg-1">
								<button type="button" class="close text-right" data-dismiss="modal" >×</button>
							</div>
						</div>
					</div>
					<div class="modal-body text-center" >
						<div class="col-md-12 mb-1 row">
							<div class="col-lg-12 row text-left">
								<div class="col-lg-2">
									<label for="taskname" class="form-label">Select User</label>					
								</div>
								<div class="col-lg-4">
									<div class="row">
										<select class="activity_critical form-control" name="activity_critical" id="activity_critical">
											<option value="no" selected="">User 1</option>
											<option value="yes">User 2</option>
										</select>
										<span id="error_activity_progress" class="text-danger"></span>
									</div>
								</div>
							</div>												
							
							<div class="col-lg-12 row mt-4 text-left mb-2">
								<h6 class="mr-4">Request Additional Information</h6>
								</div><div class="col-lg-12 row mt-1 text-left mb-2">
								<h6 class="mr-4 mt-2">1.</h6>
								<select class="col-lg-5 activity_critical form-control mr-1" name="activity_critical" id="activity_critical">
									<option value="no" selected="">Comment/Clarification, Document, Both
									</option>
									<option value="yes"> Document</option>
								</select>											
								<input type="text" name="name[]" placeholder="Enter the comment/clarification (or) name of the document (or) both" class="form-control col-lg-5 ml-2">
								<div class="btn btn-default btn-sm level-remove" data-toggle="tooltip" title="" data-original-title="Delete Task"><span class="fa fa-trash text-danger"></span>
								</div>  
							</div>
							<div class="col-lg-12 row mt-2 text-left">
								<h6 class="mr-3 mt-2">2.</h6>
								<select class="col-lg-5 activity_critical form-control mr-1 ml-1" name="activity_critical" id="activity_critical">
									<option value="no" selected="">Comment/Clarification, Document, Both
									</option>
									<option value="yes"> Financial</option>
								</select>											
								<input type="text" name="name[]" placeholder="Enter the comment/clarification (or) name of the document (or) both" class="form-control col-lg-5 ml-2">
								<div class="btn btn-default btn-sm level-add" data-toggle="tooltip" title="" data-original-title="Add Task"><span class="fa fa-plus" style="padding: 3px;border: 1px solid #d2d2d2;border-style: double;"></span>
								</div> 
							</div>
						</div>
					</div>
					<div class="col-lg-12 text-center">
						<ul class="list-inline">
							<li class="list-inline-item">
							<input class="btn btn-primary updateActivity" name="activity_update_submit" id="activity_update_submit" type="submit" value="Cancel"></li>
							<input class="btn btn-primary updateActivity" onclick="$('#ModalWithdraw').modal('hide');$('#nestedModal').modal('show');" name="activity_update_submit" id="activity_update_submit" type="submit" value="Return to User" style="border: none; background: red;" <="" ul="">
						</ul></div>
				</div>
			</div>
		</div>
	</div>
</div>
</div>

</div>
<!-- container-fluid -->
</div>
<!-- End Page-content -->
<?php //include 'includes/dashfooter.php'; ?>
<?php $this->load->view('common/dashfooter');?>
</div>
<!-- end main content-->
</div>

<?php $this->load->view('common/dashfoot');?>
<script src="<?=base_url('assets/public/js/summernote-bs4.min.js');?>"></script>

<!-- form repeater js -->
<script src="<?=base_url('assets/public/js/jquery.repeater.min.js');?>"></script>
<script src="<?=base_url('assets/public/js/task-create.init.js');?>"></script>


<!--modal-1-->
<div id="previewTask" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title mt-0" id="myModalLabel">Preview Task</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body task_preview_table_list">
				<div class="table-responsive">
					<table class="table table-hover table-sm list_of_customer_table" id="listCustomerTable">
						<thead>
							<tr>
								<th class="text-left">S.No.</th>
								<th class="text-left">Task Name</th>
								<th class="text-center">Start Date</th>
								<th class="text-center">End Date</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td class="text-left">1</td>
								<th class="text-left">Task Title 1</th>
								<td class="text-center">18-05-2018</td>
								<td class="text-center">25-05-2018</td>
							</tr>
							<tr>
								<td class="text-center">1.1</td>
								<th class="text-left">Activity Title 1</th>
								<td class="text-center">18-05-2018</td>
								<td class="text-center">25-05-2018</td>
							</tr>
							<tr>
								<td class="text-center">1.2</td>
								<th class="text-left">Activity Title 2</th>
								<td class="text-center">18-05-2018</td>
								<td class="text-center">25-05-2018</td>
							</tr>
							<tr>
								<td class="text-center">1.3</td>
								<th class="text-left">Activity Title 3</th>
								<td class="text-center">18-05-2018</td>
								<td class="text-center">25-05-2018</td>
							</tr>
							<tr>
								<td class="text-left">2</td>
								<th class="text-left">Task Title 2</th>
								<td class="text-center">18-05-2018</td>
								<td class="text-center">25-05-2018</td>
							</tr>
							<tr>
								<td class="text-center">2.1</td>
								<th class="text-left">Activity Title 1</th>
								<td class="text-center">18-05-2018</td>
								<td class="text-center">25-05-2018</td>
							</tr>
							<tr>
								<td class="text-center">2.2</td>
								<th class="text-left">Activity Title 2</th>
								<td class="text-center">18-05-2018</td>
								<td class="text-center">25-05-2018</td>
							</tr>
							<tr>
								<td class="text-center">2.3</td>
								<th class="text-left">Activity Title 3</th>
								<td class="text-center">18-05-2018</td>
								<td class="text-center">25-05-2018</td>
							</tr>
							<tr>
								<td class="text-center">2.4</td>
								<th class="text-left">Activity Title 4</th>
								<td class="text-center">18-05-2018</td>
								<td class="text-center">25-05-2018</td>
							</tr>
							<tr>
								<td class="text-left">3</td>
								<th class="text-left">Task Title 3</th>
								<td class="text-center">18-05-2018</td>
								<td class="text-center">25-05-2018</td>
							</tr>
							<tr>
								<td class="text-left">4</td>
								<th class="text-left">Task Title 4</th>
								<td class="text-center">18-05-2018</td>
								<td class="text-center">25-05-2018</td>
							</tr>
							<tr>
								<td class="text-left">5</td>
								<th class="text-left">Task Title 5</th>
								<td class="text-center">18-05-2018</td>
								<td class="text-center">25-05-2018</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
	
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
				Invoice “Reference ID” has been returned to User “Username”.
			</div>
			<div class="col-lg-12 text-center">
				<ul class="list-inline">
					<li class="list-inline-item">
						<input class="btn btn-primary updateActivity"  data-dismiss="modal" aria-label="Close" name="activity_update_submit" id="activity_update_submit" type="submit" value="OK" style="width: 100px;float: none;font-size: 14px;font-weight: 600;line-height: 1;color: aliceblue;text-shadow: none;opacity: unset;"></li>
				</ul>
			</div>
		</div>
	</div>
</div>
</div>	
<div class="slidebox">
	
	<div class="">
		<div class="single_project_report">
			<div class="row">
				<div class="col-md-12">
					<h4 class="card-title">Observation History</h4>
				</div>
				<ul id="remark-list">
					<li class="comment clearfix pl-4" id="">
						<div class="comment-container clearfix">
							<div class="comment-details">
								<div class="posted-by clearfix">
									<div class="user_img">
										<img src="http://demopmis.in/cvtest/assets/public/images/dummy-user.png" alt="">
									</div>
									<h6>Sh. Mehul Kate <span>(Senior Manager)</span></h6>
									<div class="user_info">
										<span class="usermail" title=""><i class="fas fa-landmark"></i> Tata Projects</span>
										
										<span class="usermail" title=""><i class="fas fa-envelope"></i> mehulvivekk@tataprojects.com</span>
										
										<span class="timeago" title="27-09-2021"><i class="fas fa-calendar-alt"></i> 27-09-2021</span>
									</div>
								</div>
								<p> 
									
									<!-- <php if($progress->remark_message != '' && $progress->remark_message != null){ echo "User has added comment - ".$progress->remark_message; } ?>
										<php if($progress->message != '' && $progress->message != null){
										
										$seprater = '';
										if($progress->remark_message != '' && $progress->remark_message != null){
										$seprater = "and ";
										echo $seprater.$progress->message;
										}else{
										echo "User has ".$progress->message;
										}
										
									} ?> -->
									
									User has updated  Image  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/ov14.JPG">ov14.JPG</a><br>
								</p>
							</div>
						</div>
					</li>
					<li class="comment clearfix pl-4" id="">
						<div class="comment-container clearfix">
							<div class="comment-details">
								<div class="posted-by clearfix">
									<div class="user_img">
										<img src="http://demopmis.in/cvtest/assets/public/images/dummy-user.png" alt="">
									</div>
									<h6>Sh. Mehul Kate <span>(Senior Manager)</span></h6>
									<div class="user_info">
										<span class="usermail" title=""><i class="fas fa-landmark"></i> Tata Projects</span>
										
										<span class="usermail" title=""><i class="fas fa-envelope"></i> mehulvivekk@tataprojects.com</span>
										
										<span class="timeago" title="06-09-2021"><i class="fas fa-calendar-alt"></i> 06-09-2021</span>
									</div>
								</div>
								<p> 
									
									<!-- <php if($progress->remark_message != '' && $progress->remark_message != null){ echo "User has added comment - ".$progress->remark_message; } ?>
										<php if($progress->message != '' && $progress->message != null){
										
										$seprater = '';
										if($progress->remark_message != '' && $progress->remark_message != null){
										$seprater = "and ";
										echo $seprater.$progress->message;
										}else{
										echo "User has ".$progress->message;
										}
										
									} ?> -->
									
									User has updated  Image  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/1_EX.JPG">1_EX.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/WP_2.JPG">WP_2.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/WO_5.JPG">WO_5.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/EX_6.JPG">EX_6.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/EX_2.JPG">EX_2.JPG</a><br>
								</p>
							</div>
						</div>
					</li>
					<li class="comment clearfix pl-4" id="">
						<div class="comment-container clearfix">
							<div class="comment-details">
								<div class="posted-by clearfix">
									<div class="user_img">
										<img src="http://demopmis.in/cvtest/assets/public/images/dummy-user.png" alt="">
									</div>
									<h6>Sh. Mehul Kate <span>(Senior Manager)</span></h6>
									<div class="user_info">
										<span class="usermail" title=""><i class="fas fa-landmark"></i> Tata Projects</span>
										
										<span class="usermail" title=""><i class="fas fa-envelope"></i> mehulvivekk@tataprojects.com</span>
										
										<span class="timeago" title="30-08-2021"><i class="fas fa-calendar-alt"></i> 30-08-2021</span>
									</div>
								</div>
								<p> 
									
									<!-- <php if($progress->remark_message != '' && $progress->remark_message != null){ echo "User has added comment - ".$progress->remark_message; } ?>
										<php if($progress->message != '' && $progress->message != null){
										
										$seprater = '';
										if($progress->remark_message != '' && $progress->remark_message != null){
										$seprater = "and ";
										echo $seprater.$progress->message;
										}else{
										echo "User has ".$progress->message;
										}
										
									} ?> -->
									
									User has updated  Image  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/262.JPG">262.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/253.JPG">253.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/243.JPG">243.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/231.JPG">231.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/215.JPG">215.JPG</a><br>
								</p>
							</div>
						</div>
					</li>
					<li class="comment clearfix pl-4" id="">
						<div class="comment-container clearfix">
							<div class="comment-details">
								<div class="posted-by clearfix">
									<div class="user_img">
										<img src="http://demopmis.in/cvtest/assets/public/images/dummy-user.png" alt="">
									</div>
									<h6>Sh. Mehul Kate <span>(Senior Manager)</span></h6>
									<div class="user_info">
										<span class="usermail" title=""><i class="fas fa-landmark"></i> Tata Projects</span>
										
										<span class="usermail" title=""><i class="fas fa-envelope"></i> mehulvivekk@tataprojects.com</span>
										
										<span class="timeago" title="23-08-2021"><i class="fas fa-calendar-alt"></i> 23-08-2021</span>
									</div>
								</div>
								<p> 
									
									<!-- <php if($progress->remark_message != '' && $progress->remark_message != null){ echo "User has added comment - ".$progress->remark_message; } ?>
										<php if($progress->message != '' && $progress->message != null){
										
										$seprater = '';
										if($progress->remark_message != '' && $progress->remark_message != null){
										$seprater = "and ";
										echo $seprater.$progress->message;
										}else{
										echo "User has ".$progress->message;
										}
										
									} ?> -->
									
									User has updated  Image  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/719.JPG">719.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/148.JPG">148.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/1012.JPG">1012.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/1210.JPG">1210.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/1311.JPG">1311.JPG</a><br>
								</p>
							</div>
						</div>
					</li>
					<li class="comment clearfix pl-4" id="">
					<div class="comment-container clearfix">
					<div class="comment-details">
					<div class="posted-by clearfix">
					<div class="user_img">
					<img src="http://demopmis.in/cvtest/assets/public/images/dummy-user.png" alt="">
					</div>
					<h6>Sh. Mehul Kate <span>(Senior Manager)</span></h6>
					<div class="user_info">
					<span class="usermail" title=""><i class="fas fa-landmark"></i> Tata Projects</span>
					
					<span class="usermail" title=""><i class="fas fa-envelope"></i> mehulvivekk@tataprojects.com</span>
					
					<span class="timeago" title="16-08-2021"><i class="fas fa-calendar-alt"></i> 16-08-2021</span>
					</div>
					</div>
					<p> 
					
					<!-- <php if($progress->remark_message != '' && $progress->remark_message != null){ echo "User has added comment - ".$progress->remark_message; } ?>
					<php if($progress->message != '' && $progress->message != null){
					
					$seprater = '';
					if($progress->remark_message != '' && $progress->remark_message != null){
					$seprater = "and ";
					echo $seprater.$progress->message;
					}else{
					echo "User has ".$progress->message;
					}
					
					} ?> -->
					
					User has updated  Image  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/416.JPG">416.JPG</a><br>
					</p>
					</div>
					</div>
					</li>
					
					
					
					</li>
					</ul>
					<?php  if(isset($activityProgressHistory)){ foreach ($activityProgressHistory as $progress) { ?>
					<li class="comment clearfix" id="">
					<div class="comment-container clearfix">
					<div class="comment-details">
					<div class="posted-by clearfix">
					<div class="user_img">
					<img src="<?=base_url('assets/public/images/dummy-user.png')?>" alt="">
					</div>
					<h6><?=$progress->user_full_name?> <span>(<?=$progress->user_designation?>)</span></h6>
					<div class="user_info">
					<span class="usermail" title=""><i class="fas fa-landmark"></i> <?=$progress->agency_name?></span>
					
					<span class="usermail" title=""><i class="fas fa-envelope"></i> <?=$progress->user_email?></span>
					
					<span class="timeago" title="<?=date('d-m-Y', strtotime($progress->created_on));?>"><i class="fas fa-calendar-alt"></i> <?=date('d-m-Y', strtotime($progress->created_on));?></span>
					</div>
					</div>
					<p> 
					
					<!-- <php if($progress->remark_message != '' && $progress->remark_message != null){ echo "User has added comment - ".$progress->remark_message; } ?>
					<php if($progress->message != '' && $progress->message != null){
					
					$seprater = '';
					if($progress->remark_message != '' && $progress->remark_message != null){
					$seprater = "and ";
					echo $seprater.$progress->message;
					}else{
					echo "User has ".$progress->message;
					}
					
					} ?> -->
					
					<?php if($progress->message != '' && $progress->message != null){
					$seprater = '';
					
					echo "User has ".$progress->message;
					// if($progress->remark_message != '' && $progress->remark_message != null){
					// 	$seprater = "and ";
					// 	echo $seprater.$progress->message;
					// }else{
					// 	echo "User has ".$progress->message;
					// }
					} 
					if($progress->remark_message != '' && $progress->remark_message != null){
					$seprater = "User has added comment ";
					if($progress->message != '' && $progress->message != null){
					$seprater = " and added comment";
					}
					echo $seprater." - ".$progress->remark_message; 
					
					} ?>
					<br>
					<?php if($progress->remark_document!=''){ ?>
					<br><a href="<?=base_url(OBSERVATION_DOCUMENT."/$progress->remark_document")?>" target="_blank"><i class="fas fa-paperclip"></i> <?=$progress->remark_document?></a>
					<?php } ?>
					</p>
					</div>
					</div>
					</li>
					<?php } } else{ echo 'No Observation History'; } ?>
					</ul>
					</div>
					</div>
					</div>
					<i class="fa fa-times"></i>
					</div>
					<div class="overlay" ></div>
					<div id="previewTask" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
					<div class="modal-dialog modal-lg">
					<div class="modal-content">
					<div class="modal-header">
					<h5 class="modal-title mt-0" id="myModalLabel">Preview Task</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
					</button>
					</div>
					<div class="modal-body task_preview_table_list">
					<div class="table-responsive">
					<table class="table table-hover table-sm list_of_customer_table" id="listCustomerTable">
					<thead>
					<tr>
					<th class="text-left">S.No.</th>
					<th class="text-left">Task Name</th>
					<th class="text-center">Start Date</th>
					<th class="text-center">End Date</th>
					</tr>
					</thead>
					<tbody>
					<tr>
					<td class="text-left">1</td>
					<th class="text-left">Task Title 1</th>
					<td class="text-center">18-05-2018</td>
					<td class="text-center">25-05-2018</td>
					</tr>
					<tr>
					<td class="text-center">1.1</td>
					<th class="text-left">Activity Title 1</th>
					<td class="text-center">18-05-2018</td>
					<td class="text-center">25-05-2018</td>
					</tr>
					<tr>
					<td class="text-center">1.2</td>
					<th class="text-left">Activity Title 2</th>
					<td class="text-center">18-05-2018</td>
					<td class="text-center">25-05-2018</td>
					</tr>
					<tr>
					<td class="text-center">1.3</td>
					<th class="text-left">Activity Title 3</th>
					<td class="text-center">18-05-2018</td>
					<td class="text-center">25-05-2018</td>
					</tr>
					<tr>
					<td class="text-left">2</td>
					<th class="text-left">Task Title 2</th>
					<td class="text-center">18-05-2018</td>
					<td class="text-center">25-05-2018</td>
					</tr>
					<tr>
					<td class="text-center">2.1</td>
					<th class="text-left">Activity Title 1</th>
					<td class="text-center">18-05-2018</td>
					<td class="text-center">25-05-2018</td>
					</tr>
					<tr>
					<td class="text-center">2.2</td>
					<th class="text-left">Activity Title 2</th>
					<td class="text-center">18-05-2018</td>
					<td class="text-center">25-05-2018</td>
					</tr>
					<tr>
					<td class="text-center">2.3</td>
					<th class="text-left">Activity Title 3</th>
					<td class="text-center">18-05-2018</td>
					<td class="text-center">25-05-2018</td>
					</tr>
					<tr>
					<td class="text-center">2.4</td>
					<th class="text-left">Activity Title 4</th>
					<td class="text-center">18-05-2018</td>
					<td class="text-center">25-05-2018</td>
					</tr>
					<tr>
					<td class="text-left">3</td>
					<th class="text-left">Task Title 3</th>
					<td class="text-center">18-05-2018</td>
					<td class="text-center">25-05-2018</td>
					</tr>
					<tr>
					<td class="text-left">4</td>
					<th class="text-left">Task Title 4</th>
					<td class="text-center">18-05-2018</td>
					<td class="text-center">25-05-2018</td>
					</tr>
					<tr>
					<td class="text-left">5</td>
					<th class="text-left">Task Title 5</th>
					<td class="text-center">18-05-2018</td>
					<td class="text-center">25-05-2018</td>
					</tr>
					</tbody>
					</table>
					</div>
					</div>
					</div>
					<!-- /.modal-content -->
					</div>
					<!-- /.modal-dialog -->
					</div>
					</div>
		<script>
			
			$(document).on('click', '.toogleFloors', function(e){
				var closest = $(this).parent('.sub_task_floors').next().slideToggle();
				console.log(closest);
			})
			
			
		</script>
		<script>
			
		</script>
		<script>
			$(function() {
				var count = 1;
				var parent_id = '';
				var sameLevel = '';
				var subLevel = '';		
				//  var sameLevel = '<li> <div class="treeview__level" data-level="A"> <span class="level-title"> <div class="row"> <div class="col-md-4"> <div class="form-group"> <label for="" class="col-form-label">Task Name</label> <input type="text" class="inner form-control task-inp" task-id="" name="task[]" placeholder="Task Name..."/> <input type="hidden" class="taskParent" name="taskParent[]"><input type="hidden" class="taskId" name="taskId[]" value="1"> </div> </div> <div class="col-md-8"> <div class="form-group input-daterange input-group" data-provide="datepicker"> <label for="" class="col-form-label">Task Date</label> <input type="text" class="form-control taskStartDate" placeholder="Start Date" name="taskStartDate[]" /> <input type="text" class="form-control taskEndDate" placeholder="End Date" name="taskEndDate[]" /> </div> </div> </div> </span> <div class="treeview__level-btns sub_task_floors"> <div class="btn btn-default btn-sm level-add" data-toggle="tooltip" title="Add Task"><span class="fa fa-plus"></span></div> <div class="btn btn-default btn-sm level-remove" data-toggle="tooltip" title="Delete Task"><span class="fa fa-trash text-danger"></span></div> <div class="abc"> <div class="btn btn-default btn-sm level-same"><span>Add Same Level</span></div> <div class="btn btn-default btn-sm level-sub"><span>Add Sub Level</span></div> </div> </div> <div class="tab-pane filter_floors_services" style="display: none;"> <div class="table-responsive"> <table class="table table-hover table_cust offers_table table-bordered" id="listCustomerTable"> <thead> <tr class="bg-grey"> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Ground Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> First Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Second Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Third Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Fourth Floor </div> </span> </th> </tr> </thead> <tbody> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> </tr> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> </tr> </tbody> </table> </div> </div> </div> <ul class="subtasks"> </ul> </li>';
				//   var subLevel = '<li> <div class="treeview__level" data-level="A"> <span class="level-title"> <div class="row"> <div class="col-md-4"> <div class="form-group"> <label for="" class="col-form-label">Task Name</label> <input type="text" class="inner form-control task-inp" task-id="" name="task[]" placeholder="Task Name..."/> <input type="hidden" class="taskParent" name="taskParent[]"><input type="hidden" class="taskId" name="taskId[]" value="1"> </div> </div> <div class="col-md-8"> <div class="form-group input-daterange input-group" data-provide="datepicker"> <label for="" class="col-form-label">Task Date</label> <input type="text" class="form-control taskStartDate" placeholder="Start Date" name="taskStartDate[]" /> <input type="text" class="form-control taskEndDate" placeholder="End Date" name="taskEndDate[]" /> </div> </div> </div> </span> <div class="treeview__level-btns sub_task_floors"> <div class="btn btn-default btn-sm level-add" data-toggle="tooltip" title="Add Task"><span class="fa fa-plus"></span></div> <div class="btn btn-default btn-sm level-remove" data-toggle="tooltip" title="Delete Task"><span class="fa fa-trash text-danger"></span></div> <div class="btn btn-default btn-sm toogleFloors" data-toggle="tooltip" title="Add Floors"><span class="fa fa-plus-square"> </span> </div> <div class="abc"> <div class="btn btn-default btn-sm level-same"><span>Add Same Level</span></div> <div class="btn btn-default btn-sm level-sub"><span>Add Sub Level</span></div> </div> </div> <div class="tab-pane filter_floors_services" style="display: none;"> <div class="table-responsive"> <table class="table table-hover table_cust offers_table table-bordered" id="listCustomerTable"> <thead> <tr class="bg-grey"> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Ground Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> First Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Second Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Third Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Fourth Floor </div> </span> </th> </tr> </thead> <tbody> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> </tr> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> </tr> </tbody> </table> </div> </div> </div> <ul class="subtasks"> </ul> </li>';
				let treeview = {
					resetBtnToggle: function() {
						$(".js-treeview")
						.find(".level-add")
						.find("span")
						.removeClass()
						.addClass("fa fa-plus");
						$(".js-treeview")
						.find(".level-add")
						.siblings()
						.removeClass("in");
					},
					addSameLevel: function(target) {
						let ulElm = target.closest("ul");
						let sameLevelCodeASCII = target
						.closest("[data-level]")
						.attr("data-level")
						.charCodeAt(0);
						//ulElm.append(sameLevel);
						ulElm
						.children("li:last-child")
						.find("[data-level]")
						.attr("data-level", String.fromCharCode(sameLevelCodeASCII));
						var level = target.closest("[data-level]").attr("data-level");
						
						if(level=="A"){
							count = count+1;
							var parent_id = target.closest(".treeview__level").find('.taskParent').val();
							var sameLevel = '<li> <div class="treeview__level" data-level="A"> <span class="level-title"> <div class="row"> <div class="col-md-4"> <div class="form-group"> <label for="" class="col-form-label">Task Name</label> <input type="text" class="inner form-control task-inp" task-id="'+count+'" name="task[]" placeholder="Task Name"/><input type="hidden" class="taskId" name="taskId[]" value="'+count+'"> <input type="hidden" class="taskParent" name="taskParent[]" value="'+parent_id+'"> </div> </div> <div class="col-md-8"> <div class="form-group input-daterange input-group" data-provide="datepicker"> <label for="" class="col-form-label">Task Date</label> <input type="text" class="form-control taskStartDate" placeholder="Start Date" name="taskStartDate[]" readonly /> <input type="text" class="form-control taskEndDate" placeholder="End Date" name="taskEndDate[]" readonly /> </div> </div> </div> </span> <div class="treeview__level-btns sub_task_floors"> <div class="btn btn-default btn-sm level-add" data-toggle="tooltip" title="Add Task"><span class="fa fa-plus"></span></div> <div class="btn btn-default btn-sm level-remove" data-toggle="tooltip" title="Delete Task"><span class="fa fa-trash text-danger"></span></div> <div class="abc"> <div class="btn btn-default btn-sm level-same"><span>Add Same Level</span></div> <div class="btn btn-default btn-sm level-sub"><span>Add Sub Level</span></div> </div> </div> <span class="tsk-lbl-err tle'+count+'"></span> <div class="tab-pane filter_floors_services" style="display: none;"> <div class="table-responsive"> <table class="table table-hover table_cust offers_table table-bordered" id="listCustomerTable"> <thead> <tr class="bg-grey"> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Ground Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> First Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Second Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Third Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Fourth Floor </div> </span> </th> </tr> </thead> <tbody> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> </tr> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> </tr> </tbody> </table> </div> </div> </div> <ul class="subtasks"> </ul> </li>';
							ulElm.append(sameLevel);
							}else{
							count = count+1;
							// var parent_id = target.closest(".treeview__level").find('.task-inp').attr('task-id');
							var parent_id = target.closest(".treeview__level").find('.taskParent').val();
							//var parent_id = target.closest(".treeview__level").find('.taskId').val();
							var subLevel = '<li> <div class="treeview__level" data-level="A"> <span class="level-title"> <div class="row"> <div class="col-md-4"> <div class="form-group"> <label for="" class="col-form-label">Task Name</label> <input type="text" class="inner form-control task-inp" task-id="'+count+'" name="task[]" placeholder="Task Name"/><input type="hidden" class="taskId" name="taskId[]" value="'+count+'"> <input type="hidden" class="taskParent" name="taskParent[]" value="'+parent_id+'"> </div> </div> <div class="col-md-8"> <div class="form-group input-daterange input-group" data-provide="datepicker"> <label for="" class="col-form-label">Task Date</label> <input type="text" class="form-control taskStartDate" placeholder="Start Date" name="taskStartDate[]" readonly /> <input type="text" class="form-control taskEndDate" placeholder="End Date" name="taskEndDate[]" readonly /> </div> </div> </div> </span> <div class="treeview__level-btns sub_task_floors"> <div class="btn btn-default btn-sm level-add" data-toggle="tooltip" title="Add Task"><span class="fa fa-plus"></span></div> <div class="btn btn-default btn-sm level-remove" data-toggle="tooltip" title="Delete Task"><span class="fa fa-trash text-danger"></span></div> <span style="display:none;"><div class="btn btn-default btn-sm toogleFloors" data-toggle="tooltip" title="Add Floors"><span class="fa fa-plus-square"> </span> </div></span> <div class="abc"> <div class="btn btn-default btn-sm level-same"><span>Add Same Level</span></div> <div class="btn btn-default btn-sm level-sub"><span>Add Sub Level</span></div> </div> </div><span class="tsk-lbl-err tle'+count+'"></span> <div class="tab-pane filter_floors_services" style="display: none;"> <div class="table-responsive"> <table class="table table-hover table_cust offers_table table-bordered" id="listCustomerTable"> <thead> <tr class="bg-grey"> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Ground Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> First Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Second Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Third Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Fourth Floor </div> </span> </th> </tr> </thead> <tbody> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> </tr> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> </tr> </tbody> </table> </div> </div> </div> <ul class="subtasks"> </ul> </li>';
							ulElm.append(subLevel);
						}
					},
					addSubLevel: function(target) {
						
						let liElm = target.closest("li");
						let nextLevelCodeASCII = liElm.find("[data-level]").attr("data-level").charCodeAt(0) + 1;
						//console.log('ttt='+nextLevelCodeASCII);
						count = count+1;
						var parent_id = target.closest(".treeview__level").find('.task-inp').attr('task-id');
						//parent_id = nextLevelCodeASCII
						var subLevel = '<li> <div class="treeview__level" data-level="A"> <span class="level-title"> <div class="row"> <div class="col-md-4"> <div class="form-group"> <label for="" class="col-form-label">Task Name</label> <input type="text" class="inner form-control task-inp" task-id="'+count+'" name="task[]" placeholder="Task Name"/> <input type="hidden" class="taskId" name="taskId[]" value="'+count+'"> <input type="hidden" class="taskParent" name="taskParent[]" value="'+parent_id+'"> </div> </div> <div class="col-md-8"> <div class="form-group input-daterange input-group" data-provide="datepicker"> <label for="" class="col-form-label">Task Date</label> <input type="text" class="form-control taskStartDate" placeholder="Start Date" name="taskStartDate[]" readonly /> <input type="text" class="form-control taskEndDate" placeholder="End Date" name="taskEndDate[]" readonly /> </div> </div> </div> </span> <div class="treeview__level-btns sub_task_floors"> <div class="btn btn-default btn-sm level-add" data-toggle="tooltip" title="Add Task"><span class="fa fa-plus"></span></div> <div class="btn btn-default btn-sm level-remove" data-toggle="tooltip" title="Delete Task"><span class="fa fa-trash text-danger"></span></div> <span style="display:none;"><div class="btn btn-default btn-sm toogleFloors" data-toggle="tooltip" title="Add Floors"><span class="fa fa-plus-square"> </span> </div></span> <div class="abc"> <div class="btn btn-default btn-sm level-same"><span>Add Same Level</span></div> <div class="btn btn-default btn-sm level-sub"><span>Add Sub Level</span></div> </div> </div><span class="tsk-lbl-err tle'+count+'"></span> <div class="tab-pane filter_floors_services" style="display: none;"> <div class="table-responsive"> <table class="table table-hover table_cust offers_table table-bordered" id="listCustomerTable"> <thead> <tr class="bg-grey"> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Ground Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> First Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Second Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Third Floor </div> </span> </th> <th> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" id="selectAll"> <span class="checkbox-decorator"> <span class="check"></span> <div class="ripple-container"></div> </span> </label> Fourth Floor </div> </span> </th> </tr> </thead> <tbody> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 1 </div> </span> </td> </tr> <tr class="promoted_data"> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> <td> <span class="bmd-form-group is-filled"> <div class="checkbox small_checkbox"> <label> <input type="checkbox" class="selectcheck"><span class="checkbox-decorator"><span class="check"></span></span> </label> Service 2 </div> </span> </td> </tr> </tbody> </table> </div> </div> </div> <ul class="subtasks"> </ul> </li>';
						
						liElm.children("ul").append(subLevel);
						liElm.children("ul").find("[data-level]")
						.attr("data-level", String.fromCharCode(nextLevelCodeASCII));
					},
					removeLevel: function(target) {
						target.closest("li").remove();
						
					}
				};
				
				// Treeview Functions
				var i=0;
				$(".js-treeview").on("click", ".level-add", function() {
					i++;
					$('.filter_floors_services').addClass('filter_floors_services'+i);
					$(this).find("span").toggleClass("fa-plus").toggleClass("fa-times text-danger");
					$(this).parent('.treeview__level-btns').find('.abc').toggleClass("in");
				});
				
				
				
				
				// Add same level
				$(".js-treeview").on("click", ".level-same", function() {
					treeview.addSameLevel($(this));
					treeview.resetBtnToggle();
				});
				
			// Add sub level
			$(".js-treeview").on("click", ".level-sub", function() {
				treeview.addSubLevel($(this));
				treeview.resetBtnToggle();
				var ele = $(this).parents('.sub_task_floors').find('.toogleFloors').css('display', 'none');
				$(this).parents('.sub_task_floors').parent().find('.filter_floors_services').css('display', 'none');
				console.log(ele)
			});
			// Remove Level
			$(".js-treeview").on("click", ".level-remove", function() {
				
				var pElement = $(this).parents('.subtasks').parent().find('.treeview__level:first').find('.toogleFloors ').css('display', 'inline');
				//console.log(pElement);
				treeview.removeLevel($(this));
				
			}); 
});



function changeTrack(val){
	
}

$("#saveProduct").show();
$("#load_icon").hide();

/* ==================Add Bulk Task here =============================  */
$(document).on("click", "#saveTasks", function(){
	var track = $('#project_track_id').val();
	var project_stage_id = $('#project_stage_id').val();
	var project_id = $('#project_id').val();
	var task1 = $('.task1').val();
	var taskStartDate1 = $('.taskStartDate1').val();
	//alert(taskStartDate1);
	$("#err_global").html('');
	$(".tsk-lbl-err").html('');
	
	if(project_id == ''){
		$("#project_id").focus();
		$("#err_global").html('Please select project name.');
		return false;
		}else{
		$('#err_global').html('');
	}
	if(project_stage_id == ''){
		$("#project_stage_id").focus();
		$("#err_global").html('Please select stage name.');
		return false;
		}else{
		$('#err_global').html('');
	}
	if(track == 0){
		$("#project_track_id").focus();
		$("#err_global").html('Please select track name.');
		return false;
	}
	else{
		$('#err_global').html('');
	}
	if(task1 == ''){
		$(".task1").focus();
		$(".tle1").html('Please enter task name.');
		return false;
	}
	else{
		$('#err_global').html('');
	}
	if(taskStartDate1 == ''){
		$(".taskStartDate1").focus();
		$(".tle1").html('Please enter task start date.');
		return false;
	}
	else{
		$('#err_global').html('');
	}
	//return false;
	var msg = 'Task added successfully.'
	var form = $('#add_tasks')[0];
	var myFormData = new FormData(form);
	myFormData.append('action', 'add');
	$("#saveTasks").hide();
	$("#load_icon").show();
	$.ajax({
		type: "POST",
		url:'<?php echo base_url('taskactivity/save_bulk_task');?>',
		data: myFormData,
		cache: false,
		processData: false,
		contentType: false,
		async: true,
		success:function(response){
			var res = JSON.parse(response);
			console.log(res.row_no);
			if(res.error == 0){
				swal({
					title : msg,
					html : '',
					confirmButtonColor: "#0f9200",
					type: 'success'
					}).then((result) => {
					if (result.value) {
						window.location.href = "<?php echo base_url('taskactivity/add_task_view/');?>";
					}
				})
			}
			else{
				//alert('Network Issue');
				$("#saveTasks").show();
				$("#load_icon").hide();	
				$(".tle"+res.row_no).focus();
				$(".tle"+res.row_no).html(res.message);
			}
			$("#saveTasks").show();
			$("#load_icon").hide();					
			
		},
		error:function(response){
			console.log(response);
		}	
	}); 
	
});



</script>
<script>
	$(document).ready(function(){
		$('[data-toggle="tooltip"]').tooltip();   
	});
</script>
<script>
	$('th:nth-child(1) input').on('change', function(){$('td:nth-child(1) input').trigger('click');
	});
	$('th:nth-child(2) input').on('change', function(){$('td:nth-child(2) input').trigger('click');
	});
	$('th:nth-child(3) input').on('change', function(){$('td:nth-child(3) input').trigger('click');
	});
	$('th:nth-child(4) input').on('change', function(){$('td:nth-child(4) input').trigger('click');
	});
	$('th:nth-child(5) input').on('change', function(){$('td:nth-child(5) input').trigger('click');
	});
</script> 
<script>
	//  Populating Projects Stage
	$('#project_id').change(function()
	{
		var project_id = $(this).val();
		var csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';
		
		var csrfName = $('.txt_csrfname').attr('name'); // Value specified in $config['csrf_token_name']
		$('.txt_csrfname').val(csrfHash); // CSRF hash
		// AJAX request
		
		$.ajax(
		{
            url: '<?= base_url('Taskactivity/projectStageAjax');?>',
            method: 'post',
            data:
            {
				project_id: project_id,
				[csrfName]: csrfHash
			},
            success: function(response)
            {
				if(response==0){
					$("#stage_dropdown").html('');
					$("#track_dropdown").html('');
				}
				else{
					$("#stage_dropdown").html(response['_html']);
				}
			}
		});
		
	});
	
	//  Populating Projects Tracks
	$(document).on("change", "#project_stage_id", function(){
		var project_id = $('#project_id option:selected').val();
		var project_stage_id = $(this).val();
		
		// AJAX request
		
		$.ajax(
		{
            url: '<?= base_url('Taskactivity/projectTracksAjax');?>',
            method: 'post',
            data:
            {
				project_id: project_id,
				project_stage_id: project_stage_id
			},
            success: function(response)
            {
				if(response==0){
					$("#track_dropdown").html('');
				}
				else{
					$("#track_dropdown").html(response['_html']);
				}
			}
		});
	});
</script>
<script type="text/javascript">
	$( document ).ready(function() {
		
		$('.btn-raised').on('click', function() {
			$('.slidebox, .overlay, .fa-times').addClass('active');
			
		});
		$('.overlay, .fa-times').on('click', function() {
			$('.slidebox, .overlay, .fa-times').removeClass('active');
		});
	});
</script>
</body>
</html>			