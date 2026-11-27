<!doctype html>
<html lang="en">
	<head>
		<meta charset="utf-8" />
		<title><?php if($notification_type == "approval"){ echo 'Approval Request Notifications'; }else{ echo 'Notifications'; } ?></title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<?php $this->load->view('common/dashhead');?>
		<!-- <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css"> -->
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.css">
		<link rel="stylesheet" href="https://cdn.datatables.net/rowreorder/1.2.5/css/rowReorder.dataTables.min.css">
		<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.dataTables.min.css">
		<link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/3.1.5/css/fixedHeader.dataTables.min.css">
		<link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>
		
		
		<style>
			.main_container_dashboard {
            margin-bottom: 6px;
            padding: 15px;
            position: relative;
            background: #fff;
            -webkit-box-shadow: 3px 5px 9px 4px rgba(204,204,204,0.34);
            box-shadow: 3px 5px 9px 4px rgba(204,204,204,0.34);
			}
			.stats ul {
            margin-bottom: 0;
            margin-top: 2px;
			}
			.stats ul li {
            position: relative;
			}
			.stats .no-border {
            position: relative;
			}
			.stats .stat-contain .icon {
            padding: 2px 10px;
            font-size: 13px;
			}
			.stats .stat-contain .badge {
            margin-top: 3px;
            font-weight: 300;
            font-size: 11px;
			}
			.stat-contain .badge-primary {
            color: #fff;
            background: #f05c5c;
			}
			.stats ul li::before {
            content: '';
            position: absolute;
            width: 2px;
            height: 24px;
            background-color: #ccc;
            left: 0px;
			}
			.stats ul li:first-child::before{
            display: none;
			}
			.top_btns_action {
            margin-top: 0;
            margin-bottom: 15px;
            float: right;
            position: relative;
            top: -1px;
            z-index: 9;
			}
			.notification-current-active td a h5 {
    color: white !important;
}
			.show_datatable {
            position: relative;
            margin-top: 1rem;
			}
			.notification_list .media {
            padding: 10px 1rem;
            border-bottom: 1px solid #efeeee;
            background: #fff;
			}
			.notification_list .media.active {
            background-color: #f7fbff;
            border-color: #eef1f3;
            z-index: 0;
			}
			.notification_list ul li.media i.fa-bell {
            color: #366da8;
            font-size: 20px;
            position: relative;
            top: 6px;
            border-right: 1px solid #ccc;
            padding-right: 5px;
            margin-right: 8px;
			}
			.notification_list .media .media-body .title {
            font-size: 12px;
            color: #565656;
            font-weight: 600;
			}
			.notification_list .media .media-body .decs {
            white-space: nowrap;
            width: 160px;
            overflow: hidden;
            text-overflow: ellipsis;
            font-size: 11px;
            font-weight: 300;
            color: #7a7a7a;
            margin-bottom: 0;
			}
			.notification_list tr td i {
            color: #6a0d0c;
            font-size: 20px;
            position: relative;
            top: 7px;
            border-right: 1px solid #ccc;
            padding-right: 5px;
            margin-right: 8px;
			}
			.notification_list tr td {
            background-color: transparent !important;
            border: 0 !important;
            padding: 0 !important;
			}
			.notification_list tr td:nth-child(2){
            width: 100%;
			}
			.view_notifications{
            width: 100% !important;
			margin-left: 0 !important;
			}
			#notificationList{
            border-bottom: 0;
			}
			#notificationList thead{
            display: none;
			}
			.stats .addTask_project_drop{
            border-bottom: 0;
			}
			.notification_list .dataTables_length, .notification_list .dataTables_filter{
            display: none;
			}
			
			.notification-detail-header {
			background: #7a8eeb !important;
			}
			.dataTables_wrapper .dataTables_paginate .paginate_button.current, .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
			color: #333 !important;
			border: 1px solid #979797;
			background-color: white;
			background: -webkit-gradient(linear, left top, left bottom, color-stop(0%, white), color-stop(100%, #dcdcdc));
			background: -webkit-linear-gradient(top, white 0%, #dcdcdc 100%);
			background: -moz-linear-gradient(top, white 0%, #dcdcdc 100%);
			background: -ms-linear-gradient(top, white 0%, #dcdcdc 100%);
			background: -o-linear-gradient(top, white 0%, #dcdcdc 100%);
			background: #6a0d0c !important;
			color: white !important;
			}
			.small, small {
			font-size: 80%;
			font-weight: 400;
			color: #6a0d0c;
			}
			.dataTables_wrapper .dataTables_paginate .paginate_button:hover{
				    background: linear-gradient(to bottom, #6a0d0c 0%, #6a0d0c 100%);
				    border:1px solid #6a0d0c;
			}
			.datepicker table tr td .active.disabled, .datepicker table tr td.active, .datepicker table tr td.active.disabled:hover, .datepicker table tr td.active:hover, .datepicker table tr td.selected, .datepicker table tr td.selected.disabled, .datepicker table tr td.selected.disabled:hover, .datepicker table tr td.selected:hover, .datepicker table tr td.today, .datepicker table tr td.today.disabled, .datepicker table tr td.today.disabled:hover, .datepicker table tr td.today:hover {
			background-color: #ff9f00!important;
			background-image: none;
			-webkit-box-shadow: none;
			box-shadow: none;
			color: #fff!important;
			}
			.dataTables_wrapper .dataTables_paginate .paginate_button.current, .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
			
			border: 1px solid #ffffff;
			
			}
			
			.notification-current-active{
            background: #7a8eeb !important;
			}
			i.fa-times {
			position: initial;
			top: 0;
			right: -53px;
			background: none;
			z-index: 21;
			box-shadow: none;
			transition: none;
			color: blueviolet;
			padding: 0;
			font-size: inherit;
			cursor: pointer;
			}
			
			/*bhavika 20-02-21*/
			.main-content .page-content .container-fluid {
			width: 100% !important;
			max-width: 100% !important;
			}
			.stats1 .addTask_project_drop li{
			width: 14%;
			} 
			.stats1 .addTask_project_drop li label{
			margin-left: 0;
			width: 100%;
			}
			.stats1 .addTask_project_drop li .form-control {
			margin-left: 0;
			width: 100%;
			border: 1px solid #50a5f1;
			background: none;
			border-radius: 6px;
			padding-left: 6px;
			box-shadow: none !important;
			}
			select{font-size:12px;}
			::-webkit-input-placeholder {
			color:#b4b4b4 !important;
			}
			.table td, .table th {
			font-size: 12px !important;
			vertical-align: middle;
			}
			
			::-moz-placeholder {
			color:#b4b4b4 !important;
			}
			
			::-ms-placeholder {
			color:#b4b4b4 !important;
			}
			
			::placeholder {
			color:#8b8b8b !important;
			}
			
			body .modal-dialog { /* Width */
			max-width: 100%;
			width: auto !important;
			display: inline-block;
			}
			.stats1 .addTask_project_drop li label {
			margin-left: 0;
			width: 100%;
			color: black;
			}
			
			.modal {
			z-index: -1;
			display: flex !important;
			justify-content: center;
			align-items: center;
			}
			
			.modal-open .modal {
			z-index: 1050;
			}
			
			
			.sorting_1 i.fa-times { 
			right: -3px;
			width: 23px;
			}
			
			i.fas.fa-times.text-danger{
			right: -3px;
			width: 23px;
			}
			
			.addTask_project_drop li:nth-child(1){
			width:12%;
			}
			
			.addTask_project_drop li:nth-child(2){
			width:33%;
			}
			hr.Projecthr {
    border: 1px solid #ff9f00;
    z-index: 0;
    margin-top: -34px;
    width: 78%;
    margin-left: 112px;
}
.searchBtntop {
    margin-top: 20px;
}
.addTask_project_drop .bmd-form-group input.form-control, select {height: 30px;}

.addTask_project_drop select {padding-top: 0px !important;padding-bottom: 0px !important;height: 30px !important;}
.btn-primary:not(:disabled):not(.disabled).active:focus, .btn-primary:not(:disabled):not(.disabled):active:focus, .show>.btn-primary.dropdown-toggle:focus {
    box-shadow: none;
}

.btn-primary:not(:disabled):not(.disabled).active, .btn-primary:not(:disabled):not(.disabled):active, .show>.btn-primary.dropdown-toggle {
    border: none;
}
.btn-primary:hover {
    border: none;
}
.notification_list .notification-current-active .media .media-body .decs {
    color: white !important;
}

.notification_list .notification-current-active p {
    color: white !important;
}
.notification i, .notification:hover i {
    color: #6a0d0c !important;
}
.chat-conversation .conversation-list .ctext-wrap {
    padding: 12px 24px;
    background-color: rgb(255 213 151) !important;
    border-radius: 8px 8px 8px 0;
    overflow: hidden;
}
.addTask_project_drop .inputCalendar {
    display: flex;
}
.addTask_project_drop .inputCalendar span.calenData {
    display: inline-block;
    position: relative;
}
.addTask_project_drop .inputCalendar span.calenData i.far {
    position: absolute;
    left: 6px;
    top: 7px;
    font-size: 12px;
}
.addTask_project_drop .inputCalendar span.calenData input {
    width: 95%!important;
    padding-left: 22px!important;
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
					
					<div class="page-content" style="padding-top:12px;">
						<div class="container-fluid">
							
							<!-- start page title -->
							<div class="projectline">
								
									<div class="page-title-box d-flex align-items-center justify-content-between">
										<h4 class="mb-0 font-size-18" style="background: #f8f8fb;"><?php if($notification_type == "approval"){ echo 'Approval Request Notifications'; }else{ echo 'Notifications'; } ?></h4>
										<div class="page-title-right" style="background: #f8f8fb;">
											<ol class="breadcrumb m-0">
												<li class="breadcrumb-item"><a href="<?=base_url('dashboard')?>">Home</a></li>
												<li class="breadcrumb-item active"><?php if($notification_type == "approval"){ echo 'Approval Request Notifications'; }else{ echo 'Notifications'; } ?></li>
											</ol>
										</div>
									</div>
									<hr class="Projecthr">
							
							</div>
							
							<!-- end page title -->
							
							<div class="data-container-all">
								<div class="">
									<div class="row">
										<div class="col-md-6">
											<div class="main_container_dashboard">
												<div class="row">
													
													<div class="col-md-12 text-right">
														<ul class="list-inline top_btns_action">
															<li class="list-inline-item">
																<a href="javascript:void(0)" class="btn btn-raised btn-sm filter_btn text-transaform-none btn-primary waves-effect waves-light clear_btn"> Refresh</a>
															</li>
															<li class="list-inline-item">
																<a href="javascript:void(0)" class="btn btn-raised btn-sm filter_btn text-transaform-none btn-primary waves-effect waves-light mark_read"> Mark all as read</a>
															</li>
															<?php if($notification_type == "approval"){ ?>
																
																<a href="<?=base_url('notification')?>">
																	<li class="list-inline-item">
																		<span id="timeline-data" class="btn btn-raised btn-sm filter_btn text-transaform-none btn-primary waves-effect waves-light "> All Notification</span>
																	</li>
																</a>
																<?php }else{ ?>
																
																
																
																<a href="<?=base_url('notification/index/'.encrypt('approval'))?>">
																	<li class="list-inline-item">
																		<span id="timeline-data" class="btn btn-raised btn-sm filter_btn text-transaform-none btn-primary waves-effect waves-light "> Approval Request</span>
																	</li>
																</a>
																
															<?php } ?>
														</ul>
													</div>
													<div class="col-md-12">
														<div class="stats1">
															<ul class="list-inline addTask_project_drop d-flex">
																<li class="list-inline-item">
																	<div class="form-group bmd-form-group">
																		<label for="businessName" class="bmd-label-floating">View</label>
																		<select class="form-control view_notifications" id="read_status">
																			<option value="all" selected="">All</option>
																			<option value="unread">Unread</option>
																		</select>
																		<input type="hidden" id="notification_type" name="notification_type" value="<?=$notification_type?>">
																	</div>
																</li>
																<li class="list-inline-item">
																	<div class="form-group bmd-form-group">
																		<label for="businessName" class="bmd-label-floating">Project</label>
																		<select class="form-control" id="project_id">
																			<option selected value="0">All Project</option>
																			<?php if (isset($projects) && !empty($projects)) {
																				foreach ($projects as $project) { ?>
																				
																				<option <?php if(@$project_id == $project->project_id) echo "selected"; ?> value="<?=$project->project_id?>"><?=$project->project_title?></option>
																			<?php  }  } ?>
																		</select>
																	</div>
																</li>
																<?php if($notification_type == "approval"){ ?>
																	<li class="list-inline-item">
																		<div class="form-group bmd-form-group">
																			<label for="businessName" class="bmd-label-floating">Status</label>
																			<select class="form-control" id="approval_status">
																				<option value="0">All</option>
																				<option  value="pending">Pending</option>
																				<option  value="approve">Approved</option>
																				<option value="reject">Rejected</option>
																			</select>
																		</div>
																	</li>
																<?php } ?>
																<li class="list-inline-item" style="width:43%">
																	<div class="form-group bmd-form-group">
																		<label class="bmd-label-floating">Date</label>
																		
																		<div class="inputCalendar">
																			<!-- <div class="input-daterange dateRangePicker" data-date-format="dd-mm-yyyy"  data-date-autoclose="true"  data-provide="datepicker"> -->
																			<span class="calenData">
																				<i class="far fa-calendar-alt"></i>
																				<input type="text" class="form-control" data-provide="datepicker" data-date-format="dd-mm-yyyy" placeholder="Start Date" id="start_date" style=" width: 47%;margin-right: 5px; display: inline-block;"  readonly />
																			</span>
																			<span class="calenData">
																			   <i class="far fa-calendar-alt"></i>
																				<input type="text" class="form-control endDate" data-provide="datepicker" data-date-format="dd-mm-yyyy" placeholder="End Date" id="end_date" style="width: 49%; display: inline-block;" readonly />
																			</span>
																			<!-- </div> -->
																		</div>
																	</div>
																</li>
																
																<li class="list-inline-item" style="width: 30px">
																	<div class="form-group bmd-form-group">
																		<button title="Click to search"  id="notification_filter" class="btn btn-primary btn-sm searchBtntop"><i  class="fa fa-search" aria-hidden="true"></i></button>
																		
																	</div>
																</li>
															</ul>
														</div>
													</div>
													
												</div>
												
												<div class="row">
													<div class="col-md-12">
														<div class="show_datatable">
															
															<div class="tab-pane fade show active" id="products" role="tabpanel" aria-labelledby="products-tab">
																<!-- <div class="notification_list"> -->
																<table id="notificationList" class="datatable table table-bordered table-hover hover-design  table-css"> 
																	<thead>
																		<th></th>
																		<th></th>
																	</thead>                                  
																	<tbody class="notification_list total_noti list-unstyled"> 
																		<?php $i=0; if (isset($notifications) && !empty($notifications)) {
																			foreach ($notifications as $result) { $i++ ?>
																			<tr title="Click to view notification" class="red-tooltip media side_note_<?=$result->notification_id;?> notification <?=($i == 1)?'notification-current-active':''?>   <?=($result->read_status == 0)?'active':''?>" data-notification-id="<?=$result->notification_id;?>" data-notification-type="<?=$notification_type?>">
																				
																				
																				<?php
																					if($notification_type == "approval"){ ?>
																					<td>
																						<i class="bx bx-task"></i> 
																						<?php
																							if($result->timeline_status =='pending'){ echo '<i class="fa fa-question-circle" style="font-size:20px;color:blue" title="Pending"></i>';}
																							if($result->timeline_status =='approve'){ echo '<i class="fas fa-check text-success" style="font-size:20px;" title="Accepted"></i>';}
																							if($result->timeline_status =='reject'){ echo '<i class="fas fa-times text-danger"style="font-size:20px;" title="Rejected"></i>';}                                                  
																						?>
																					</td>                                          
																					<?php } else { ?>    
																					<td><i class="bx bx-bell"></i></td>
																				<?php } ?>
																				
																				<td>
																					<a href="javascript:void(0)" class="w-100">
																						<div class="media-body">
																							<small class="float-right"><?=date('d-m-Y h:i A', strtotime($result->created_on))?></small>
																							
																							<h5 class="title mt-0 mb-1"><?php if(@$result->mask_user==1 && @$result->notification_for !='invoice'){ echo $result->notification_subject; }else{ if($result->user_name !=''){ echo $result->user_name.'-'; } echo $result->user_designation.' '.$result->notification_subject; } ?>
																							</h5>
																							<p class="decs"><?=$result->title;?> </p>
																							<p class="decs"><?=$result->project_title;?></p>
																						</div>
																					</a>
																				</td>                              
																				
																			</tr>
																			
																			<?php } }else{
																			echo '<tr><td class="text-center">No Notifications</td><td style="width:0%"></td></tr>';
																		} ?>
																	</tbody>
																</table>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="col-md-6" >
											<div class="w-100 user-chat">
												<div class="card">
													<div class="notification-detail">
														<?php if(isset($notifications[0]->notification_id) && !empty($notifications[0]->notification_id)){ 
															?>
														<div class="p-2 border-bottom notification-detail-header" style="border-radius: 10px 10px 0px 0px;">
															<div class="row">
																<div class="col-md-12 col-12">
																	<h6 class="font-size-13 mb-1 text-light"><?=($notifications[0]->project_id != null && $notifications[0]->project_id != '')?$notifications[0]->project_title.' - ':'';?> <?=$notifications[0]->notification_subject?></h5>
																</div>
															</div>
														</div>
														<div>
															<div class="chat-conversation p-3">
																<ul class="list-unstyled mb-0" style="max-height: 486px;overflow: auto;">
																	<li> 
																		<div class="chat-day-title">
																			<span class="title"><?=$notifications[0]->user_name." - ".$notifications[0]->user_designation?></span>
																		</div>
																	</li>
																	<li>
																		<div class="conversation-list">
																			<div class="ctext-wrap">
																				<p><?=$notifications[0]->notification_message;
																					if($notifications[0]->notification_other != ''){
																						echo ' with below comments <br><strong>Comment: </strong>'. $notifications[0]->notification_other;
																					}
																					
																				?>
																				</p>
																				<p class="chat-time mb-0"><i class='bx bxs-calendar mr-1'></i> <?=date('d/m/Y h:i A', strtotime($notifications[0]->created_on))?>
																				</p>
																			</div>
																		</div>
																	</li>     
																	<li>
																		
																		<div class="ctext-wrap">
																			<?php if($notifications[0]->notification_for!='Ticket' && $notifications[0]->notification_other != '') { ?>
																				<p>
																					<strong>Remarks:</strong> <?php if($notifications[0]->notification_other != '' && $notifications[0]->notification_other != null){echo $notifications[0]->notification_other; }else{ echo 'No Remark';
																					}?>
																					
																				</p>
																			<?php } ?>
																			<?php if($notifications[0]->notification_doc !=''){ ?>
																			<p class="chat-time mb-0">
																				<strong>Document:</strong>
																				<?php if($notifications[0]->notification_doc!='' && $notifications[0]->notification_for=='Task'){?><a target="_blank" href="<?=base_url('uploads/task_document/'.$notifications[0]->notification_doc)?>">Download Document</a><?php } else if($notifications[0]->notification_doc!='' && $notifications[0]->notification_for=='Activity'){ ?><a target="_blank" href="<?=base_url('uploads/task_document/'.$notifications[0]->notification_doc)?>">Download Document</a><?php } else if($notifications[0]->notification_doc!='' && $notifications[0]->notification_for=='Ticket'){ ?><a target="_blank" href="<?=base_url(TTS_TASK_DOCUMENT.'/'.$notifications[0]->notification_doc)?>">Download Document</a> <?php } else{ echo "NA";} ?>
																				
																				<!-- <i class="bx bx-time-five mr-1"></i> 10:00 -->
																				
																			</p>
																			<?php } ?>
																			<!--  <p>
																				<a class="float-right" href="<?=base_url($notifications[0]->notification_url)?>">Read more</a>
																				
																			</p> -->
																		</div>
																		
																		<div class="mt-3" id="approve_reject_html">
																			<?php if($notifications[0]->timeline_status =='pending'){?>
																				<a href="javascript:void(0)" title="Accept" ><span class="mr-3 impactedDetail" data-val="approve" data-for="<?=$notifications[0]->notification_for; ?>" data-timeid="<?=$notifications[0]->timeline_approval_id; ?>" data-notid="<?=$notifications[0]->notification_id; ?>"><i class="fas fa-check text-success"></i> View/Accept</span></a>
																				<a href="javascript:void(0)" title="Reject"><span  class="RejectDetail" data-val="reject" data-timeid="<?=$notifications[0]->timeline_approval_id; ?>" data-notid="<?=$notifications[0]->notification_id; ?>"><i class="fas fa-times text-danger"></i> Reject</span></a>
																				<?php }else if($notifications[0]->timeline_status =='approve'){ ?>
																				<span class="mr-3"><i class="fas fa-check text-success"></i> Accepted</span>
																				<?php }else if($notifications[0]->timeline_status =='reject'){ ?>
																				<span><i class="fas fa-times text-danger"></i> Rejected</span>
																			<?php } ?>
																		</div>
																		
																	</li>                                          
																</ul>
															</div>
														</div>
														<?php }?>
													</div>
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
				<!-- Impacted data Modal -->
				<div id="impacteddata" class="modal fade " role="dialog" >
					<div class="modal-dialog" >
						<div class="modal-content" id="imp_task_act_data">
							
						</div>
					</div>
				</div>
				<!-- End Modal -->
				<!-- JAVASCRIPT -->
				<?php $this->load->view('common/dashfoot');?>
				
				<script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
				<script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
				
				<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.js"></script>
				<script src="https://cdn.datatables.net/rowreorder/1.2.5/js/dataTables.rowReorder.min.js"></script>
				<script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>
				<script src="https://cdn.datatables.net/fixedheader/3.1.5/js/dataTables.fixedHeader.min.js"></script>
				<!-- <script src="js/tasklist.init.js"></script> -->
				
				<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.9.4/jquery.dataTables.min.js"></script> -->
				<!-- <script src="js/bootstrap-datepicker.min.js"></script> -->
				
				<!-- Init js -->
				<script src="<?=base_url('assets/public/js/table-responsive.init.js');?>"></script>
				
				<script type="text/javascript">
					// $(function(){
					//     $("#notificationList").dataTable();
					// })
				</script>
				
				<script>
					
					$(document).ready(function(){
						// setInterval(function(){
						//    $("tr.notification:first").trigger('click');
						//     },700);
						
						$("tr.notification:first").trigger('click');
					});
					
					
					$(document).ready(function() {
						var historiektable = $('.displaytable').DataTable({
							"paging" : true,
							"ordering" : true,
							"responsive": true,  
							scrollY: '350px',
							fixedHeader: {
								"header": true
							},
							"scrollCollapse" : true,
							"searching" : true,
							"columnDefs" : [{
								"targets":[2,3,4,5,6,7,9],
								'orderable': false,
							},
							{type: 'date-uk', targets: 8}
							/*,{ "type": "date-uk", targets: [ edit_date_col_num, entry_date_col_num ] }*/
							],                 
							
							"bInfo": true
						});
						
						// setInterval(function(){
						// $("tr.notification:first").trigger('click');
						//  },700);
						
					});
				</script>
				
				<script type="text/javascript">
					$(function(){
						$("#notificationList").dataTable({searching: false, "bLengthChange": false,"bInfo": false,});
					})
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
								'Task has been deleted.',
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
					
					
					
					$("#notification_filter").on("click", function() {
						
						var read_status = $('#read_status').val();
						var approval_status = $('#approval_status').val();
						var project_id = $('#project_id').val();
						var start_date = $('#start_date').val()?$('#start_date').val():'0';
						var end_date = $('#end_date').val()?$('#end_date').val():'0';
						var notification_type = $('#notification_type').val();
						console.log(read_status,project_id,start_date,end_date);
						
						$(".notification-detail").html('');
						$.ajax({
							type: 'POST',
							url: '<?=base_url('notification/notification_filter');?>',
							data: {
								read_status: read_status,
								project_id: project_id,
								start_date: start_date,
								end_date: end_date,
								approval_status: approval_status,
								notification_type:notification_type
							},
							
							success: function(response)
							{
								
								$("#notificationList").dataTable().fnDestroy()
								$("#notificationList").find(".notification_list").html(response['_html']);
								
								$("#notificationList").dataTable({searching: false, "bLengthChange": false,"bInfo": false,});
								setTimeout(() => {
									$("tr.notification:first").trigger('click');
								}, 500);
								
							}
							
						})
						
					});
					
					$(document).on("click", ".notification", function(){
						// $(".").on("click", function() {
						// var action = $(this).val();
						$(this).removeClass('active');
						$("tr.notification").removeClass('notification-current-active');
						// $("tr.notification").css('background',"#fff");
						//  $(this).css('background',"#d6e0f5");
						$(this).addClass('notification-current-active');
						var notification_id = $(this).attr('data-notification-id');
						var notification_type = $(this).attr('data-notification-type');
						
						console.log(notification_id);
						$.ajax({
							type: 'POST',
							url: '<?=base_url('notification/get_notification');?>',
							data: {
								notification_id: notification_id,
								notification_type:notification_type
							},
							success: function(response)
							{
								console.log(response);
								// $(this).addClass('active');
								$(".notification-detail").html(response['_html']);
							}
						})
					});
					
					$(document).on("click", ".mark_read", function(){
						$.ajax({
							type: 'POST',
							url: '<?=base_url('notification/markread_notification_status');?>',
							success: function(response)
							{
								location = location.href
							}
						})
					});
					
					$(document).ready(function(){
						setTimeout(function(){
							var id = '<?=$this->input->get('id')?>';
							// alert('.side_note_'+id);
							$('.side_note_'+id).trigger('click');
							history.pushState(null, "", location.href.split("?")[0]);
						},300);
					});  
					
					
					/** Show impacted Task or Activity on popup **/
					$(document).on("click", "#saveTasks", function(){
						var edit_taskId = $('#edit_taskId').val();
						var task1 = $('.task1').val();
						var taskStartDate1 = $('.taskStartDate1').val();
						var taskEndDate1 = $('.taskEndDate1').val();
						var msg = 'Task updated successfully.'
						var form = $('#add_tasks')[0];
						var myFormData = new FormData(form);
						myFormData.append('action', 'update');
						$("#saveTasks").hide();
						$("#load_icon").show();
						$.ajax({
							type: "POST",
							url:'<?php echo base_url('taskactivity/impactedTaskActivityData/');?>',
							data: myFormData,
							cache: false,
							processData: false,
							contentType: false,
							async: true,
							success:function(response){
								$("#impacteddata").modal('show');
								$('#impacteddata').modal({backdrop: 'static', keyboard: false}); 
								$("#imp_task_act_data").html(response['_html']);
								$("#saveTasks").show();
								$("#load_icon").hide();					
							},
							error:function(response){
								$("#saveTasks").show();
								$("#load_icon").hide();
								console.log(response);
							}
							
						}); 
						
					});
					
					/** Show impacted Task or Activity on popup **/
					$(document).on('click', '.impactedDetail', function(){
						var action = $(this).val();
						var timeline_update_of = $(this).attr('data-for');
						var timeline_type = $(this).attr('data-val');
						var timeline_approval_id = $(this).attr('data-timeid');
						var notification_id = $(this).attr('data-notid');
						//alert(timeline_approval_id);
						var msg = "Time line updating request rejected";
						if(timeline_type == 'approve'){ msg = "Time line updating request approved"; }
						if(timeline_update_of == 'Activity'){ 
							var hit_url = '<?php echo base_url('notification/impactedTaskOnlyByActId/');?>'
							}else{
							var hit_url = '<?php echo base_url('notification/impactedTaskActivityData/');?>'
						}
						$.ajax({
							type: 'POST',
							url: hit_url,
							data: {timeline_type: timeline_type, timeline_approval_id:timeline_approval_id, notification_id:notification_id},
							success: function(response)
							{
								$("#impacteddata").modal('show');
								$('#impacteddata').modal({backdrop: 'static', keyboard: false}); 
								$("#imp_task_act_data").html(response['_html']);
							}
						}) 	
					});
					
					$(document).on("click", "#change_cancel", function(){
						$("#impacteddata").modal('hide');
						//$('#impacteddata').modal({backdrop: 'static', keyboard: true});
					});
					
					$(document).on("click", "#change_confirm", function(){
						$("#change_confirm").hide();
						$("#load_icon_confirm").show();
						var notification_id = $('#notification_id').val();
						var edit_taskId = $('#edit_taskId').val();
						var taskStartDate = $('#taskStartDate').val();
						var taskEndDate = $('#taskEndDate').val();
						var edit_doc = $('#edit_doc').val();
						var edit_reason = $('#edit_reason').val();
						var title = $('#title').val();
						var timeline_update_of = $('#timeline_update_of').val();
						if(edit_taskId != '' && taskStartDate!='' && taskEndDate!='') 
						{
							if(timeline_update_of == 'Activity'){ 
								var hit_url = '<?php echo base_url('notification/approve_activity_timeline/');?>';
								}else{
								var hit_url = '<?php echo base_url('notification/approve_task_timeline/');?>';
							}
							$.ajax({
								type: 'POST',
								url: hit_url,
								data: {notification_id:notification_id, edit_taskId: edit_taskId, taskStartDate:taskStartDate, taskEndDate:taskEndDate, edit_doc:edit_doc, edit_reason:edit_reason, title:title},
								success: function(response)
								{
									var res = JSON.parse(response);
									console.log(res.row_no);
									msg = res.message;
									if(res.error == 0){
										swal({
											title : 'Timeline approved successfully',
											html : '',
											confirmButtonColor: "#0f9200",
											type: 'success'
											}).then((result) => {
											if (result.value) {
												$("#impacteddata").modal('hide');
												$("#approve_reject_html").html('<span class="mr-3"><i class="fas fa-check text-success"></i> Accepted</span>');
												//window.location.href = "<?php echo base_url('taskactivity/add_task_view/');?>";
											}
										})
										}else{
										alert('Network Issue');	
										$("#change_confirm").show();
										$("#load_icon_confirm").hide();
										console.log(res.message);
										
									}
								},
								error:function(response){
									console.log(response);
								}	
							})
						}	
					});
					
					/***********  Time line approved rejected opratin here **************/
					$(document).on('click', '.RejectDetail', function(){
						var notification_id = $(this).attr('data-notid');
						//alert(notification_id);
						var msg = "Time line updating request rejected";
						if(notification_id!=''){
							$.ajax({
								type: 'POST',
								url: '<?=base_url('notification/timeline_rejected');?>',
								data: {notification_id:notification_id},
								success: function(response)
								{
									if(response == 'done'){
										swal({
											title : msg,
											html : '',
											confirmButtonColor: "#0f9200",
											type: 'success'
											}).then((result) => {
											if (result.value) {
												$("#impacteddata").modal('hide');
												$("#approve_reject_html").html('<span><i class="fas fa-times text-danger"></i> Rejected</span>');
												// $("#dpt_popup_body").html('');
												//window.location.href = "<?php echo base_url('taskactivity/edittasklist/');?>";
											}
										})
									}
								}
							}) 
						}				
					});
					
					
					
				</script>
				
				
			</body>
		</html>																																