<!doctype html>
<html lang="en">
	<head>
		<meta charset="utf-8" />
		<title>Add/Update Milestone</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<?php //include 'includes/dashhead.php'; ?>
		<?php $this->load->view('common/dashhead');?>
		<!-- Summernote css -->
		<!-- <link href="css/summernote-bs4.min.css" rel="stylesheet" type="text/css" /> -->
		<link href="<?=base_url('assets/public/css/summernote-bs4.min.css');?>" rel="stylesheet" type="text/css" />
		<link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>
		
		<link href="<?=base_url('assets/public/css/fund_module.css');?>" rel="stylesheet" type="text/css" >
		<link href="<?=base_url('assets/public/css/style-new.css');?>" rel="stylesheet" type="text/css" >
		
		<!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/css/select2.min.css" rel="stylesheet" /> -->
		<style>
			.btn-primary {
			    color: #fff !important;
			    background-color: #ff9f00 !important;
			    border-color: #ff9f00;
			    padding: 5px;
			    font-size: 12px;
			    font-weight: 500;
			}
			.form-control:disabled {
			background-color: #979797 !important;
			}
			select {
            background: white !important;
            color: black !important;
            }
			
			.col-md-7.form-row.payment-frequency {left: 0px;top: 0px;}
			.tool_tip_hov {
			position: relative;
			}
			.Delete_txt_tool {
			position: absolute;
			right: 25px;
			top: -28px !important;
			left: 46px;
			}
			.tooltiptext {
			    visibility: hidden;
			    width: 98px;
			    font-family: Poppins,sans-serif !important;
			    background: #ffffff!important;
			    font-size: 13px !important;
			    font-weight: 500 !important;
			    color: black;
			    text-align: center;
			    top: 24px;
			    border-radius: 0px !important;
			    padding: 3px 0px;
			    position: absolute;
			    z-index: 1;
			    font-size: 12px;
			    left: -30px;
			    margin-left: auto;
			    margin-right: auto;
			    font-weight: 300 !important;
				}
			.Delete_txt_tool .tooltiptext::after {
			content: "";
			position: absolute;
			bottom: 100%;
			left: 16%;
			margin-left: -5px;
			border-width: 5px;
			border-style: solid;
			border-color: transparent transparent #121212 transparent;
			display:none;
			}
			.tooltiptext{font-size: 12px !important;
			width: 125px !important;
			padding: 5px !important;}
			.tool_tip_hov:hover .tooltiptext {visibility: visible;}
			.treeview__level-btns.sub_task_floors{width:72px !important;}
			.main-content .page-content{padding-bottom: 0px !important;}
			#pay_frequency_tbl_rows td{padding-right: 0px !important;position: relative;}
			.form-control.is-invalid, .was-validated .form-control:invalid{background-image:none!important;border: 1px solid #eb8a8a;}
			#err_payment_mode{padding-left: 7px;}
			#milestone_based_tbl .btn.btn-default.btn-sm.level-add{top:7px;} 
			#pay_frequency_tbl_rows .err_cls_txt{position:absolute;left:18%;}
			.form-row.invoice_approver_row .treeview__level-btns.sub_task_floors{padding-left:12px;}
			/*         .table td, .table th{padding-top:4px !important;}*/
			thead, tbody tr{border-top: 0px;}
			.milestone-based #milestone_based_add_row tr{height:42px;}
			/*         #milestone_based_add_row .mile_based_sr {padding-top: 12px !important;}*/
			.task_activity_opr .form-control[readonly] {background-color: #e9e9e9;}
			#milestone_based_add_row .err_cls, .err_cls_txt {color: red;position: absolute;background: transparent;}
			#closed_mdl{position:absolute;right:5px;top:-28px;}
			#accordion .list-unstyled.product-list .card-header{width:100%;}
			.product-list li a {font-size:12px;}
			.select_tsk{font-size:14px;font-weight:500;padding-left:10px;position:relative;top:-6px;}
			.list-inline.addTask_project_drop{border-top:1px dashed #e4e2e2;padding-top:9px;}
			.other_milestone .other_mile_sr{padding-top: 12px !important;}
			.task_activity_opr{position: relative;}
			.err_tasks_activitys{position: absolute;bottom:-5px;}
			.treeview__level-btns.sub_task_floors .mile_based_remove{position: absolute;}
			#milestone_based_tbl .fa-edit:before {padding:2px !important;margin-left:10px;}
			#milestone_based_tbl i.fa.fa-edit.icon.taskActMdlBtn {margin-top:2px;}
			#milestone_based_tbl .btn.btn-default.btn-sm.level-remove {top:-2px !important;}
			
			.milestone-based #milestone_based_add_row tr{height: auto!important;}
			i.fa.fa-edit.icon.taskActMdlBtn{    left: 279px !important;}
			.table td, .table th {
			border: none !important;
			}
			#pay_frequency_tbl_rows tr {
			margin-top: 8px;
			}
			/*#milestone_based_add_row .btn.btn-default.btn-sm.level-remove, #milestone_based_add_row .btn.btn-default.btn-sm.level-add {
			
			top: 0px !important;

			}*/
			/*#milestone_based_add_row {
			padding-top: 11px;
			}*/
			.milestone_based_cls_child {
			margin-bottom: 15px !important;
			}
			
			.milestone_based_cls_child:last-child {
			margin-bottom: 0px;
			}
			
			#milestone_based_add_row table {
    margin-top: 10px;

}
			.treeview__level-btns .btn.btn-default.btn-sm.level-add{
			top: 0px;
			}
.other_milestone {
    margin-top: 11px;
    margin-bottom: 15px;
}
			.other_milestone .btn.btn-default.btn-sm.level-remove{
			top: 0px;
			}
			.treeview__level-btns.sub_task_floors {
			width: auto !important;
			display: flex;
			padding: 0px !important;
			}
			
			.treeview__level-btns.sub_task_floors .btn.btn-default.btn-sm.level-add.mile_based_add.tool_tip_hov {
			padding: 6px;
			}
			
			.treeview__level-btns.sub_task_floors .btn.btn-default.btn-sm.level-remove.mile_based_remove.tool_tip_hov {
			padding: 6px;
			}
			.milestone-based .table {
			margin-bottom: 0px;
			}
			i.fa.fa-edit.icon.taskActMdlBtn {
			position: absolute !important;
			top: 5px !important;
			right: 10px !important;
			left: unset !important;

			}
			.treeview__level-btns .btn.btn-default.btn-sm.level-remove{
			top: 0px !important;
			}
			.grayoutcls input {
			background: #e6e6e6 !important;
			}
			
			.grayoutcls select {
    			background: #e6e6e6 !important;
			}
			.TnM input.form-control{
			color: black !important;
			font-weight: 500;
			text-transform: capitalize;
			}
			.TnM input.form-control::placeholder {
			font-weight: 400;
			}
			
            input#user_submit {
            width: 160px;
            }
            hr.Projecthr {
			border: 1px solid #ff9f00;
			z-index: 0;
			margin-top: -34px;
			width: 47%;
			margin-left: 270px;
			}
            .bg-primary {
			background-color: #005eb5!important;
			padding: 8px;
			}
			/*.task_table_list thead tr th:nth-child(odd) {
            background: #045DB1 !important;
            color: white;
            font-size: 12px;
            }
            .task_table_list thead tr th:nth-child(even) {
            background: #2DC1FE !important;
            color: white;
            font-size: 12px;
          
            }*/
			input{background:white !important;
			color:black; !important}
.table thead th {
   font-size: 10px;
    text-align: center;
    font-size: 12px !important;
    font-weight: 400;
}
.milestone_based_cls label {
    font-weight: 300;
    font-size: 12px;
}

.popMode tr th {font-size: 11px !important;font-weight: 500;padding: 9px 6px;}
.task_table_list input {
    color: black !important;
}
.table .thead-dark th {
    text-align: left;
}

.table thead th {
    text-align: left;
}
table.table.task_table_list {
    border: 1px solid #c1c1c1;
    border-top: 0px;
    background: white;
}

.task_table_list input {
    border: 1px solid #60bff7;
    box-shadow: none !important;
    background: white !important;
}
.milestone_based_cls  select {
    border: 1px solid #60bff7;
    box-shadow: 0px 1px 2px 1px #bbbbbb;
    background: white !important;
}
tr.milestone_based_cls.task_table_list thead{
	margin-bottom: 0px;
}
.inputStepProject input {
    border: 1px solid #60bff7;
    box-shadow: none !important;
    background: white !important;
}
.milestone_based_cls_child {
    margin-top: 0px;
}
.task_table_list i.fa.fa-edit.icon.taskActMdlBtn {
    top:13px !important;
}

#milestone_based_add_row .milestone_based_cls.grayoutcls .btn.btn-default.btn-sm.level-add {
    top: 7px !important;
}
.invoice_approver_row {
    margin-top: 11px;
}
.table td, .table th {
    padding-bottom: 0px !important;
    padding-top: 0px !important;
}
tr.milestone_based_cls.task_table_list{
	margin-top: 8px;
}
.other-payments thead, .other-payments tbody tr {
   
    table-layout: auto;
}
::-webkit-input-placeholder {
            color:#c9c9c9 !important;
            }
            
            ::-moz-placeholder {
            color:#c9c9c9 !important;
            }
            
            ::-ms-placeholder {
            color:#c9c9c9 !important;
            }
            
            ::placeholder {
            color:#c9c9c9 !important;
            }
            

            i.fa.fa-edit.icon.taskActMdlBtn{
            	margin-top: 0px;
            }
            input#target_progress {
    height: 33px;
}
.pay_frequency_tbl{
	    margin-top: 0px !important;
}
hr.Projecthr {
    width: 100%;
    margin-left: 0px;
    margin-top: 0px;
    position: absolute;
    top: 10px;
}

.page-title-box h4 {
    background: #f8f8fb;
    z-index: 1;
    position: relative;
    padding-right: 8px;
}

.page-title-right {
    background: #f8f8fb;
    z-index: 1;
    padding-left: 8px;
}

.inputRadioBtn{
	position: relative;
}
.inputRadioBtn .taskCheck{
	 position: absolute;
    top: 50%;
    background: none !important;
    box-shadow: none;
    left: 50%;
    float: unset;
    margin-left: 0px;
    transform: translate(-50%, -50%);
    margin-top: 0px;
}
.popMode tr td {
    padding: 12px 0px !important;
    border-right: 1px solid #dadada !important;
}
.btn-primary.focus, .btn-primary:focus{
	box-shadow: none;
}
.grayoutcls input{background:#f1f1f1 !important;}
.grayoutcls select {background:#f1f1f1 !important;}
i.fa.fa-edit.icon{
    background: none !important;
}
input{box-shadow:none !important;}
select{box-shadow:none !important;}

#milestone_based_add_row .btn.btn-default.btn-sm.level-remove {
    top: 5px !important;
}

#milestone_based_add_row .spillsec .btn.btn-default.btn-sm.level-remove {
    top: 0px !important;
}
#milestone_based_add_row .milestone_based_cls.grayoutcls .milestone_based_cls_child .btn.btn-default.btn-sm.level-add {
    top: 0px !important;
}
.spillsec .btn.btn-default.btn-sm.tool_tip_hov {
    top: 0px !important;
}

@media screen and (min-width: 1920px) {

.labelTask label {
    font-size: 16px;
}
.inputStepProject {
}

.selectRaise {
    font-size: 16px !important;
}

.inputStepProject input {
    font-size: 16px !important;
}

.input-daterange input {
    font-size: 16px !important;
}

.table .thead-dark th {
    font-size: 16px !important;
}

#pay_frequency_tbl_rows tr {
    font-size: 16px;
}

.TnM input.form-control {
    font-size: 16px !important;
}
.approver_invoice h6 {
    font-size: 16px;
}
.err_cls, .err_cls_txt {
    font-size: 13px;
}
}


span.fa.fa-plus {
    color: green;
}
span.fa.fa-trash.text-danger {
    color: red!important;
}
button#saveFund {
    background-color: #6a0d0c!important;
}
		</style>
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
					<div class="container-fluid">
						<!-- start page title -->
						
							<div class="projectline topspace-20" style="position: relative;">
								<div class="page-title-box d-flex align-items-center justify-content-between">
									<h4 class="mb-0 font-size-18">Add/Update Payment Milestone</h4>
									<div class="page-title-right">
										<ol class="breadcrumb m-0">
											<li class="breadcrumb-item"><a href="<?= base_url('ProjectFund/milestone')?>">Milestone List</a></li>
											<li class="breadcrumb-item active">Add/Update Payment Milestone</li>
										</ol>
									</div>
								</div>
								<hr class="Projecthr">
							</div>
						
						
						<!-- end page title -->
						<div class="row">
							<div class="col-md-12">
								<div class="card">
									<form action="" class="sm_inputs" id="project_fund" enctype="multipart/form-data">
										<div class="card-body bg-gray"> 
											<center><span id="err_global" style="color:red;"></span></center>
											<div class="row">
												<?php
													$freezeFields=0;
													if(!empty($milestoneList) && !empty($projectDetails)){ $i=0;
														foreach($milestoneList as $dataVal){  
															$invoideGenerateCount = $this->CommonMdl->fetchNumRows('tbl_project_invoice_paid_milestone',array('is_delete'=>0, 'fund_milestone_id'=>$dataVal->fund_milestone_id));
															if($invoideGenerateCount>0){
																$freezeFields = $freezeFields+1;
															}
														}
													}	
												?>
												<div class="col-md-6">
													<div class="labelTask">
														<label for="taskname" class="form-label"> Project Name</label>					
													</div>
													<div class="inputStepProject">
														<div class="<?php if($freezeFields>0){ echo 'grayoutcls';} ?>" style="<?php if($freezeFields>0){ echo 'pointer-events: none';}?>">
															<input type="hidden" name="project_budget_cost" id="project_budget_cost" value="<?php if(!empty($projectDetails)){ echo $projectDetails->project_budget_cost; } ?>">
															<input type="hidden" name="create_update_check" id="create_update_check" value="<?php if(!empty($projectDetails)){ echo $projectDetails->payment_mode; } ?>">
															<input type="hidden" name="project_id" id="project_id" value="<?php if(!empty($projectDetails)){ echo $projectDetails->project_id; } ?>">
															<input type="hidden" name="project_timeline_days" id="project_timeline_days" value="<?php if(!empty($projectDetails)){ echo @$projectDetails->project_timeline_days; } ?>">
															<input id="project_title" name="project_title" type="text" class="form-control " value="<?php if(!empty($projectDetails)){ echo $projectDetails->project_title; } ?>" readonly>
															<span id="error_activity_progress" class="text-danger"></span>
														</div>
													</div>
												</div>
												<div class="col-md-6 " style="align-items: end;justify-content: end;">
													<div class=" labelTask">
														<label for="taskname" class="form-label"> Project Timeline</label>					
													</div>
													<div class=" Timeline">
														<div class="input-daterange input-group " data-provide="datepicker" >
															<span class="inputwrapper">
																<input type="text" class="form-control disablepicker mr-3" value="<?php if(!empty($projectDetails)){ echo $projectDetails->project_start_date; } ?>" id="project_start_date" name="project_start_date" disabled="">
															</span>
															<span class="inputwrapper ">
																<input type="text" class="form-control disablepicker" value="<?php if(!empty($projectDetails)){ echo $projectDetails->project_completion_date; } ?>" id="project_completion_date" name="project_completion_date" disabled="">
															</span>
														</div>
														<span id="error_activity_start_date" class="text-danger"></span>
													</div>
												</div>
											</div>
											<div class="row mt-3">
												<div class="col-md-6">
													<div class="labelTask">
														<label for="taskname" class="form-label"> Select Payment Mode</label>					
													</div>
													<div class="<?php if($freezeFields>0){ echo 'grayoutcls';} ?>" style="<?php if($freezeFields>0){ echo 'pointer-events: none';}?>">
														<select class="activity_critical form-control selectRaise" name="payment_mode" id="payment_mode">
															<option value="" selected="">-- Select Payment Mode--</option>
															<option value="tm" <?php if(!empty($projectDetails) && ($projectDetails->payment_mode=='tm')){ echo 'selected'; } ?>>T&amp;M</option>
															<option value="milestone_based" <?php if(!empty($projectDetails) && ($projectDetails->payment_mode=='milestone_based')){ echo 'selected'; } ?>>Milestone based </option>
															<option value="other" <?php if(!empty($projectDetails) && ($projectDetails->payment_mode=='other')){ echo 'selected'; } ?>>Others</option>
														</select>
														<span class="err_cls" id="err_payment_mode" style="color:red"> </span>
													</div>
												</div>
												<div class="col-md-6 payment-frequency tm" style="display: <?php if(!empty($projectDetails) && ($projectDetails->payment_mode=='tm')){ echo ''; }else{ echo 'none';} ?>;">
													<div class="labelTask">
														<label for="taskname" class="form-label"> Select Payment Frequency</label>					
													</div>
													<div class="<?php if($freezeFields>0){ echo 'grayoutcls';} ?>" style="<?php if($freezeFields>0){ echo 'pointer-events: none';}?>">
														<select class="activity_critical form-control selectRaise" name="payment_frequency" id="payment_frequency">
															<option value="" selected=""> --Select-- </option>
															<option value="monthly" <?php if(!empty($projectDetails) && ($projectDetails->payment_frequency=='monthly')){ echo 'selected'; } ?>> Monthly</option>
															<option value="bimonthly" <?php if(!empty($projectDetails) && ($projectDetails->payment_frequency=='bimonthly')){ echo 'selected'; } ?>> Bimonthly</option>
															<option value="quarterly" <?php if(!empty($projectDetails) && ($projectDetails->payment_frequency=='quarterly')){ echo 'selected'; } ?>> Quarterly</option>
															<option value="biannually" <?php if(!empty($projectDetails) && ($projectDetails->payment_frequency=='biannually')){ echo 'selected'; } ?>> Biannually</option>
															<option value="annually" <?php if(!empty($projectDetails) && ($projectDetails->payment_frequency=='annually')){ echo 'selected'; } ?>> Annually</option>
														</select>
														<span class="err_cls" id="err_payment_frequency" style="color:red"> </span>
													</div>
												</div>
											</div>
											<!--TnM Payments section-->
											<section class="TnM pay_mode tm" style="display: <?php if(!empty($projectDetails) && ($projectDetails->payment_mode=='tm')){ echo 'block'; }else{ echo 'none';} ?>;">
												<div class="col-md-12 text-center pay_frequency_tbl p-0" style="display:<?php if(!empty($projectDetails) && ($projectDetails->payment_mode=='tm')){ echo 'block'; }else{ echo 'none';} ?>;">
													<table class="row table col-md-12 text-center tnm-table">
														<thead class="thead-dark text-center col-md-12">
															<tr>
																<th scope="col" class="sno" width="5%">S.No.</th>
																<th scope="col">Payment Milestones</th>
																<th scope="col">Payment Amount</th>
																<th scope="col">% of Payment</th>
															</tr>
														</thead>
														<tbody id="pay_frequency_tbl_rows">
															<?php if(!empty($milestoneList) && $projectDetails->payment_mode=='tm'){ $i=0;
																foreach($milestoneList as $dataVal){ $i++; 
																	$invoideGenerateCount = $this->CommonMdl->fetchNumRows('tbl_project_invoice_paid_milestone',array('is_delete'=>0, 'fund_milestone_id'=>$dataVal->fund_milestone_id));
																	
																?>
																<tr class="<?php if($invoideGenerateCount>0){ echo 'grayoutcls';} ?>" style="<?php if($invoideGenerateCount>0){ echo 'pointer-events: none';}?>">
																	<?php if($invoideGenerateCount>0){ ?>
																		<input type="hidden" name="locked_fund_milestone_id[]" value="<?php echo $dataVal->fund_milestone_id; ?>">
																	<?php } ?>
																	<input type="hidden" name="milestone_edit_id[]" value="<?php echo $dataVal->fund_milestone_id; ?>">
																	
																	<th  scope="col" class="sno" width="5%"><?php echo $i; ?></th>
																	<td>
																		<input type="text" name="milestone_name[]" placeholder="Milestone name" value="<?php echo $dataVal->milestone_amount; ?>" class="form-control milestone_name">
																		<div class="err_cls_txt" id="err_milestone_name"></div>
																	</td>
																	<td>
																		<input type="text" name="pay_milestone_amount_tm[]" placeholder="" value="<?php echo $dataVal->milestone_amount; ?>" class="form-control decimaltwo pay_milestone_amount_tm">
																		<div class="err_cls_txt" id="err_pay_milestone_amount_tm"></div>
																	</td>
																	<td>
																		<input type="text" name="milestone_per[]" placeholder="" value="<?php echo $dataVal->milestone_per; ?>" class="form-control decimaltwo milestone_per pay_milestone_per">
																		<div class="err_cls_txt" id="err_milestone_per"></div>
																	</td>
																</tr>
															<?php }  } ?>	
														</tbody>
													</table>
												</div>
											</section>
											<!-- Milestone Based Payments section ******************************************-->
											<section class="milestone-based pay_mode milestone_based " style="display:<?php if(!empty($projectDetails) && ($projectDetails->payment_mode=='milestone_based')){ echo 'block'; }else{ echo 'none';} ?>;;">
												<table class="table task_table_list">
													<thead class="thead-dark text-center">
														<tr>
															<th scope="col" style="width: 5%;">S.No.</th>
															<th scope="col" style="text-align: left;    width: 70%;">Payment Milestones</th>
															<th style="width: 15%;text-align: left;"  scope="col">Payment Amount</th>
															<th style="width: 10%;text-align: left;" scope="col">% of Payment</th>
														</tr>
													</thead>
													<tbody id="milestone_based_add_row">
														<?php 
															if(!empty($milestoneList) && !empty($projectDetails) && ($projectDetails->payment_mode=='milestone_based')){ $i=0;
																foreach($milestoneList as $dataVal){ $i++; 
																	$invoideGenerateCount = $this->CommonMdl->fetchNumRows('tbl_project_invoice_paid_milestone',array('is_delete'=>0, 'fund_milestone_id'=>$dataVal->fund_milestone_id));
																?>
																
																<tr id="milestone_based_tbl" class="milestone_based_cls <?php if($invoideGenerateCount>0){ echo 'grayoutcls';} ?>" style="<?php if($invoideGenerateCount>0){ echo 'pointer-events: none';}?>" >
																	<th scope="col" width="5%" class="mile_based_sr text-center"><?php echo $i; ?></th>
																	<?php if($invoideGenerateCount>0){ ?>
																		<input type="hidden" name="locked_fund_milestone_id[]" value="<?php echo $dataVal->fund_milestone_id; ?>">
																	<?php } ?>
																	<input type="hidden" name="milestone_based_edit_id[]" value="<?php echo $dataVal->fund_milestone_id; ?>">
																	<td class="paymilestone" width="80%" scope="col"><input type="text" name="milestone_based_name[]" value="<?php echo $dataVal->milestone_name; ?>" placeholder="Milestone name" class="form-control milestone_based_name"><div class="err_cls_txt" id="err_milestone_based_name"></div></td>
																	<td scope="col" width="12%" style="width: 10%;"><input type="text" name="pay_milestone_amount_mb[]" id="pay_milestone_amount_mb"  value="<?php echo $dataVal->milestone_amount; ?>" placeholder="" class="form-control pay_milestone_amount_mb  decimaltwo"><div class="err_cls_txt" id="err_pay_milestone_amount_mb"></div></td>
																	<td scope="col" width="12%" style="width: 10%;" class="grayoutcls"><input type="text" name="milestone_based_per[]" id="milestone_based_per"  value="<?php echo $dataVal->milestone_per; ?>" placeholder="" class="form-control milestone_based_per pay_milestone_per  decimaltwo" readonly><div class="err_cls_txt" id="err_milestone_based_per"></div></td>
																	<td scope="col" width="6%" class="treeview__level-btns sub_task_floors">
																		<div class="btn btn-default btn-sm level-add mile_based_add tool_tip_hov">
																			<span class="fa fa-plus" style="display:<?php if(count($milestoneList)==$i){echo 'block';}else{ echo 'none'; } ?>">
																				<div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
																					<div class="tooltips_hover"><div class="tooltiptext" style="border-radius: 4px; width: 85px;  top: 22px; left: 0!important; font-size: 12px;background: #000; padding: 5px;">Add milestone</div></div>
																				</div>
																			</span>
																		</div> 
																		<div class="btn btn-default btn-sm level-remove mile_based_remove tool_tip_hov"  style="display:<?php if(count($milestoneList)!=1){echo 'block';}else{ echo 'none'; } ?>">
																			<span class="fa fa-trash text-danger">
																				<div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
																					<div class="tooltips_hover">
																						<div class="tooltiptext" style="border-radius: 4px; width: 95px; top: 22px; left: 0!important; font-size: 12px; padding: 5px;background: #000;">Delete milestone</div>
																					</div>
																				</div>
																			</span>
																		</div>  
																	</td>
																</tr>
																
																<tr class="milestone_based_cls <?php if($invoideGenerateCount>0){ echo 'grayoutcls';}?>" style="<?php if($invoideGenerateCount>0){ echo 'pointer-events: none';}?>"><td>
																	<table class="task_table_list 33">
																		<thead>
																			<tr>
																				<th style="width: 7%"></th>
																				<th style="width: 13%"><label><b>Milestone Level</b></label></th>
																				<th style="width: 30%"><label><b>Task/Activities Included</b></label></th>
																				<th style="width: 13%"><label><b>Monitor Progress</b></label></th>
																				<th style="width: 32%"><label><b>Progress Target(in %)</b></label></th>
																			</tr>
																		</thead>
																		
																		<tbody id="milestone_based_add_row_child" class="milestone_based_add_row_child_<?=$i;?>">
																			<input type="hidden" class="parent_unique_id" name="parent_unique_id[]" value="<?=$i;?>">
																			<?php
																				$fund_milestone_id = $dataVal->fund_milestone_id;
																				$milestoneCriteriaList = $this->CommonMdl->getResult('tbl_project_fund_milestone_criteria','*',array('is_delete'=>0,'fund_milestone_id'=>$fund_milestone_id));
																				if(!empty($milestoneCriteriaList)){ $k=0;
																					foreach($milestoneCriteriaList as $dataValChild){ $k++;
																					?>
																					<tr id="milestone_based_tbl_child" class="milestone_based_cls_child" style="border: none;">
																						<td style="border:none;font-weight: 700;width: 7%;">Criteria <span class="mile_based_sr_child"><?=$k; ?> </span> </td>
																						<td width="13%" style="width: 14.5%;">
																							<select class="activity_critical form-control milestone_label selectRaise" name="milestone_label_<?=$i;?>[]" id="milestone_label">
																								<option value="project" <?php if(($dataValChild->milestone_label=='project')){ echo 'selected'; } ?>> Project</option>
																								<option value="task" <?php if(($dataValChild->milestone_label=='task')){ echo 'selected'; } ?>>Task</option>
																								<option value="activity" <?php if(($dataValChild->milestone_label=='activity')){ echo 'selected'; } ?>>Activity</option>
																							</select>
																							<span class="err_cls" id="err_milestone_label" style="color:red"> </span>
																						</td>
																						<td width="40%" class="task_activity_opr" style="width: 31.5% !important; <?php if($dataValChild->milestone_label=='project'){ echo 'pointer-events: none';}?>">
																							<input type="hidden" name="tasks_activitys_ids_<?=$i;?>[]" id="hidden_<?=$i.$k;?>" value="<?php echo $dataValChild->tasks_activity_ids; ?>">
																							<input style="padding-left:10px;padding-right: 20px; <?php if(@$dataValChild->milestone_label=='project'){ echo ' background: #cacaca !important;'; } ?>"type="text" name="tasks_activitys_<?=$i;?>[]" id="<?=$i.$k; ?>" value="<?php echo $dataValChild->tasks_activity_name; ?>" title="<?php echo $dataValChild->tasks_activity_name; ?>" placeholder="" class="form-control tasks_activitys" style="position: relative;top: 8px;">
																							<i class="fa fa-edit icon taskActMdlBtn red-tooltip"  title="Click to select task/activity" data-row_uniqid="<?=$i.$k;?>" data-valtype="<?php echo $dataValChild->milestone_label;?>" data-toggle="modal" style="top: -24px; position: relative; right: left; left: 110px; cursor:pointer;"></i>
																							<div class="err_cls_txt" id="err_tasks_activitys"></div>
																						</td>
																						<td scope="col" width="13%" style="width: 13.5%;padding-left: 3px !important;">
																							<select class="activity_critical form-control monitor_progress selectRaise" name="monitor_progress_<?=$i;?>[]" id="monitor_progress">
																								<option value="" >--select--</option>
																								<option value="physical" <?php if(($dataValChild->monitor_progress=='physical')){ echo 'selected'; } ?>>Physical</option>
																								<option value="financial" <?php if(($dataValChild->monitor_progress=='financial')){ echo 'selected'; } ?>> Financial</option>
																							</select>
																							<span class="err_cls mt-1" id="err_monitor_progress" style="color:red"> </span>
																						</td>
																						<td scope="col" width="12%" style="width: 29%;"><input type="text" name="target_progress_<?=$i;?>[]" id="target_progress" value="<?php echo $dataValChild->target_progress; ?>" placeholder="" class="form-control target_progress decimaltwo"><div class="err_cls_txt" id="err_target_progress"></div></td>
																						
																						<td class="spillsec">
																							<div class="btn btn-default btn-sm level-remove mile_based_remove_child tool_tip_hov" style="display:<?php if(count($milestoneCriteriaList)!=$k){echo 'block';}else{ echo 'none'; } ?>">
																								<span class="fa fa-trash text-danger" >
																									<div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
																										<div class="tooltips_hover">
																											<div class="tooltiptext" style="border-radius: 4px; width: 95px; top: 22px; background: #000;left: 0!important; font-size: 12px; padding: 5px;">Delete criteria</div>
																										</div>
																									</div>
																								</span>
																							</div>
																							<div class="btn btn-default btn-sm level-add mile_based_add_child tool_tip_hov" style="display:<?php if(count($milestoneCriteriaList)==$k){echo 'block';}else{ echo 'none'; } ?>">
																								<span class="fa fa-plus">
																									<div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
																										<div class="tooltips_hover">
																											<div class="tooltiptext" style="border-radius: 4px; width: 85px;  top: 22px; left: 0!important; font-size: 12px;background: #000; padding: 5px;">Add criteria</div>
																										</div>
																									</div>
																								</span>
																							</div>
																						</td>
																					</tr>
																				<?php } } ?>
																		</tbody>
																	</table>
																</td></tr>
															<?php } }else{ ?>
															
															<tr id="milestone_based_tbl" class="milestone_based_cls">
																<th scope="col" width="5%" class="mile_based_sr text-center">1</th>
																<td class="paymilestone" width="80%" scope="col"><input type="text" name="milestone_based_name[]" placeholder="Milestone name" class="form-control milestone_based_name"><div class="err_cls_txt" id="err_milestone_based_name"></div></td>
																<td scope="col" width="12%" style="width: 10%;"><input type="text" name="pay_milestone_amount_mb[]" id="pay_milestone_amount_mb" placeholder="" class="form-control  pay_milestone_amount_mb  decimaltwo"><div class="err_cls_txt" id="err_pay_milestone_amount_mb"></div></td>
																<td scope="col" width="12%" style="width: 10%;" class="grayoutcls"><input type="text" name="milestone_based_per[]" id="milestone_based_per" placeholder="" class="form-control milestone_based_per pay_milestone_per  decimaltwo" readonly><div class="err_cls_txt" id="err_milestone_based_per"></div></td>
																<td scope="col" width="6%" class="treeview__level-btns sub_task_floors">
																	<div class="btn btn-default btn-sm level-add mile_based_add tool_tip_hov">
																		<span class="fa fa-plus">
																			<div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
																				<div class="tooltips_hover"><div class="tooltiptext" style="border-radius: 4px; width: 85px;  top: 22px; left: 0!important; font-size: 12px;background: #000; padding: 5px;">Add milestone</div></div>
																			</div>
																		</span>
																	</div> 
																<div class="btn btn-default btn-sm level-remove mile_based_remove tool_tip_hov" style="display:none;"><span class="fa fa-trash text-danger"><div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;"><div class="tooltips_hover"><div class="tooltiptext" style="border-radius: 4px; width: 95px; top: 22px; left: 0!important; font-size: 12px; padding: 5px;background: #000;">Delete milestone</div></div></div></span></span></div>  
															</td>
														</tr>
														
														<tr class="milestone_based_cls task_table_list"><td>
															<table>
																<thead>
																	<tr>
																		<th style="width: 7%"></th>
																		<th style="width: 13%"><label><b>Milestone Level</b></label></th>
																		<th style="width: 30%"><label><b>Task/Activities Included</b></label></th>
																		<th style="width: 13%"><label><b>Monitor Progress</b></label></th>
																		<th style="width: 32%"><label><b>Progress Target(in %)</b></label></th>
																	</tr>
																</thead>	
																<tbody id="milestone_based_add_row_child" class="milestone_based_add_row_child_333">
																	<input type="hidden" class="parent_unique_id" name="parent_unique_id[]" value="333">
																	<tr id="milestone_based_tbl_child" class="milestone_based_cls_child" style="border: none;">
																		<td style="border:none;font-weight: 700;width: 7%;">Criteria <span class="mile_based_sr_child">1 </span> </td>
																		<td width="13%" style="width: 14.5%;">
																			<select class="activity_critical form-control milestone_label selectRaise" name="milestone_label_333[]" id="milestone_label">
																				<option value="project"> Project</option>
																				<option value="task">Task</option>
																				<option value="activity">Activity</option>
																			</select>
																			<span class="err_cls" id="err_milestone_label" style="color:red"> </span>
																		</td>
																		<td width="40%" class="task_activity_opr" style="pointer-events: none; width: 31.4% !important; padding-left: 0px !important;">
																			<input type="hidden" name="tasks_activitys_ids_333[]" id="hidden_111">
																			<input style="padding-left:10px;padding-right: 20px;height: 33px; background: #cacaca !important;"type="text" name="tasks_activitys_333[]" id="111" placeholder="" class="form-control tasks_activitys" style="position: relative;top: 8px;" readonly>
																			<i class="fa fa-edit icon taskActMdlBtn red-tooltip" data-placement="bottom"  title="Click to select task/activity" data-row_uniqid="111" data-valtype="task" data-toggle="modal" style="top: -24px; position: relative; right: left; left: 110px; cursor:pointer;"></i>
																			<div class="err_cls_txt" id="err_tasks_activitys"></div>
																		</td>
																		<td scope="col" width="13%" style="    width: 13.5%;padding-left: 3px !important;">
																			<select class="activity_critical form-control monitor_progress selectRaise" name="monitor_progress_333[]" id="monitor_progress">
																				<option value="" >--select--</option>
																				<option value="physical">Physical</option>
																				<option value="financial"> Financial</option>
																			</select>
																			<span class="err_cls mt-1" id="err_monitor_progress" style="color:red"> </span>
																		</td>
																		<td scope="col" width="12%" style="width: 29%;"><input type="text" name="target_progress_333[]" id="target_progress" placeholder="" class="form-control target_progress decimaltwo"><div class="err_cls_txt" id="err_target_progress"></div></td>
																		<td class="spillsec">
																			<div class="btn btn-default btn-sm level-remove mile_based_remove_child tool_tip_hov" style="display:none;">
																				<span class="fa fa-trash text-danger">
																					<div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
																						<div class="tooltips_hover">
																							<div class="tooltiptext" style="border-radius: 4px; width: 95px; top: 22px; background: #000;left: 0!important; font-size: 12px; padding: 5px;">Delete criteria</div>
																						</div>
																					</div>
																				</span>
																			</div>
																			<div class="btn btn-default btn-sm level-add mile_based_add_child tool_tip_hov">
																				<span class="fa fa-plus">
																					<div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
																						<div class="tooltips_hover">
																							<div class="tooltiptext" style="border-radius: 4px; width: 85px;  top: 22px; left: 0!important; font-size: 12px;background: #000; padding: 5px;">Add criteria</div>
																						</div>
																					</div>
																				</span>
																			</div>
																		</td>
																	</tr>
																</tbody>
															</table>
														</td></tr>
														<!-- start here -->
														<!-- end here -->
														
													<?php } ?>					
												</tbody>
											</table>
										</section>
										<!--Other Payments section -->
										<section class="other-payments pay_mode other pb-2" style="display: <?php if(!empty($projectDetails) && ($projectDetails->payment_mode=='other')){ echo 'block'; }else{ echo 'none';} ?>; ">
											<div class="col-md-12 text-center" style="position: relative;padding:0px;">
												<table class=" row table col-md-12 text-center task_table_list" style="text-align: center;display: table;margin: 0 auto;">
													<thead class="thead-dark text-center col-md-12">
														<tr>
															<th scope="col" style="width: 5%;">S.No.</th>
															<th scope="col" class="pmile" style="width: 30%;">Payment Milestones</th>
															<th scope="col" class="expectedoutcome" style="width: 30%;">Describe the expected outcome</th>
															<th scope="col" style="width:16%;border-right: 0px !important;">Payment Amount</th>
															<th scope="col" style="width:16%;border-right: 0px !important;">% of Payment</th>
															<th scope="col" style="width: 10%;"></th>
														</tr>
													</thead>
													<tbody id="payment_milestones_tbl">
														<?php if(!empty($milestoneList) && !empty($projectDetails) && ($projectDetails->payment_mode=='other')){ $i=0;
															foreach($milestoneList as $dataVal){ $i++; 
																$invoideGenerateCount = $this->CommonMdl->fetchNumRows('tbl_project_invoice_paid_milestone',array('is_delete'=>0, 'fund_milestone_id'=>$dataVal->fund_milestone_id));
															?>
															<tr class="other_milestone <?php if($invoideGenerateCount>0){ echo 'grayoutcls';} ?>" style="<?php //if($invoideGenerateCount>0){ echo 'pointer-events: none'; }?>">
																<?php if($invoideGenerateCount>0){ ?>
																	<input type="hidden" name="locked_fund_milestone_id[]" value="<?php echo $dataVal->fund_milestone_id; ?>">
																<?php } ?>
																<input type="hidden" name="pay_milestone_edit_id[]" value="<?php echo $dataVal->fund_milestone_id; ?>">
																
																<td scope="col" class="other_mile_sr" style="width: 5%;"><?php echo $i; ?></td>
																<td  scope="col" class="pmilestoneinput" style="<?php if($invoideGenerateCount>0){ echo 'pointer-events: none;'; } ?> width: 30%;">
																	<input type="text" name="pay_milestone_name[]" value="<?php echo $dataVal->milestone_name; ?>" placeholder="" class="form-control pay_milestone_name">
																	<div class="err_cls_txt" id="err_pay_milestone_name"></div>
																</td>
																<td  scope="col" class="describe-input" style="<?php if($invoideGenerateCount>0){ echo 'pointer-events: none;'; } ?> width: 30%;">
																	<input type="text" name="pay_milestone_desc[]" value="<?php echo $dataVal->milestone_desc; ?>" placeholder="" class="form-control pay_milestone_desc">
																	<div class="err_cls_txt" id="err_pay_milestone_desc"></div>
																</td>
																
																<td  scope="col" style="<?php if($invoideGenerateCount>0){ echo 'pointer-events: none;'; } ?> width:16%;">
																	<input type="text" name="pay_milestone_amount[]" value="<?php echo $dataVal->milestone_amount; ?>" placeholder="" class="form-control decimaltwo pay_milestone_amount">
																	<div class="err_cls_txt" id="err_pay_milestone_amount"></div>
																</td>
																<td class="grayoutcls" scope="col" style="<?php if($invoideGenerateCount>0){ echo 'pointer-events: none;'; } ?> width: 16%;">
																	<input type="text" name="pay_milestone_per[]" value="<?php echo $dataVal->milestone_per; ?>" placeholder="" class="form-control decimaltwo pay_milestone_per pay_milestone_per_other" readonly>
																	<div class="err_cls_txt" id="err_pay_milestone_per"></div>
																</td>
																<td scope="col" class="treeview__level-btns sub_task_floors" style="width: 10%;">
																	<div class="btn btn-default btn-sm level-add mile_add tool_tip_hov" style="display:<?php if(count($milestoneList)==$i){echo 'block';}else{ echo 'none'; } ?>">
																		<span class="fa fa-plus">
																			<div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
																				<div class="tooltips_hover">
																					<div class="tooltiptext" style="border-radius: 4px; width: 85px;  top: 22px; left: 0!important; font-size: 12px; background: #000; padding: 5px;">Add criteria</div>
																				</div>
																			</div>
																		</span>
																	</div>
																	<div class="btn btn-default btn-sm level-remove mile_remove tool_tip_hov" style=" <?php if($invoideGenerateCount>0){ echo 'pointer-events: none;'; } ?> display:<?php if(count($milestoneList)!=$i){echo 'inline-block';}else{ echo 'none'; } ?>">
																		<span class="fa fa-trash text-danger">
																			<div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
																				<div class="tooltips_hover">
																					<div class="tooltiptext" style="border-radius: 4px; width: 95px; top: 22px; left: 0!important; font-size: 12px; padding: 5px; background: #000;">Delete criteria</div>
																				</div>
																			</div>
																		</span>
																	</span>
																</div>
															</td>
														</tr>
														<?php }  }else{ ?>	
														<tr class="other_milestone">
															<td scope="col" class="other_mile_sr" style="width: 5%;">1</td>
															<td scope="col" style="width: 30%;">
																<input type="text" name="pay_milestone_name[]" placeholder="" class="form-control pay_milestone_name">
																<div class="err_cls_txt" id="err_pay_milestone_name"></div>
															</td>
															<td  scope="col" style="width: 30%;">
																<input type="text" name="pay_milestone_desc[]" placeholder="" class="form-control pay_milestone_desc">
																<div class="err_cls_txt" id="err_pay_milestone_desc"></div>
															</td>
															<td  scope="col" style="width:16%;">
																<input type="text" name="pay_milestone_amount[]" placeholder="" class="form-control decimaltwo pay_milestone_amount">
																<div class="err_cls_txt" id="err_pay_milestone_amount"></div>
															</td>
															<td class="grayoutcls" scope="col" style="width:16%;" >
																<input type="text" name="pay_milestone_per[]" placeholder="" class="form-control decimaltwo pay_milestone_per pay_milestone_per_other" readonly>
																<div class="err_cls_txt" id="err_pay_milestone_per"></div>
															</td>
															<td  scope="col" class="treeview__level-btns sub_task_floors" style="width: 10%;">
																<div class="btn btn-default btn-sm level-add mile_add tool_tip_hov" >
																	<span class="fa fa-plus">
																		<div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
																			<div class="tooltips_hover">
																				<div class="tooltiptext" style="border-radius: 4px; width: 85px;  top: 22px; left: 0!important; font-size: 12px; background: #000; padding: 5px;">Add milestone</div>
																			</div>
																		</div>
																	</span>
																</div>
																<div class="btn btn-default btn-sm level-remove mile_remove tool_tip_hov" style="display:none">
																	<span class="fa fa-trash text-danger">
																		<div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
																			<div class="tooltips_hover">
																				<div class="tooltiptext" style="border-radius: 4px; width: 95px; top: 22px; left: 0!important; font-size: 12px; padding: 5px; background: #000;">Delete milestone</div>
																			</div>
																		</div>
																	</span>
																</span>
															</div>
														</td>
													</tr>
												<?php } ?>
											</tbody>
										</table>
									</div>
								</section>
								<hr style="margin-top:13px;padding:2px;margin-bottom: 4px;">
								<span style="color:red; float:right;" id="err_milestone_per_comman"></span>
								<!--Invoice Approver-->
								<section class="approver_invoice" id='invoice_section'>
									<div class="row mt-2">
										<input type="hidden" name="approver_used_status" value="<?php echo $freezeFields; ?>">
										<?php 
										
											if(!empty($approverList)){ $i=0;
												foreach($approverList as $approverVal){ $i++; ?>
												<div class="col-md-2">
													<?php if($i==1){ ?>
														<h6 style="padding-top:10px;">Invoice Approvers</h6>
													<?php } ?>	
												</div>
												<div class="col-md-10">
													<div class="row">
														<div class="col-md-12 form-row invoice_approver_row">
															
															<div class="col-lg-1 mt-2 p-0 labelTask">
																<label for="taskname" class="form-label">Approver <span class="approver_sr"> <?php echo $i; ?></span></label>	
															</div>
															<div class="col-lg-5 <?php //if($freezeFields>0){ echo 'grayoutcls';} ?>" style="<?php //if($freezeFields>0){ echo 'pointer-events: none';}?>">
																<select class="js-select2 form-control selectRaise" name="approver_id[]" id="approver_id">
																	<option value="" selected> --Select--</option>
																	<?php if(!empty($userList)){ 
																		foreach($userList as $dataval){ ?>
																		<option value="<?php echo $dataval->user_id; ?>" <?php if(@$approverVal->approver_id==$dataval->user_id){ echo 'selected'; } ?>><?php echo $dataval->user_full_name; ?></option>
																	<?php } } ?>		
																</select>
																<span class="err_cls" id="err_approver_id" style="color:red"> </span>
															</div>
															<div class="col-md-2 js-treeview" style="<?php //if($freezeFields>0){ echo 'pointer-events: none';}?>">
																<div class="treeview__level-btns sub_task_floors">
																	<div class="btn btn-default btn-sm level-add apr_add tool_tip_hov" style="display:<?php if(count($approverList)==$i){echo 'inline-block';}else{ echo 'none'; } ?> ">
																		<span class="fa fa-plus">
																			<div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
																				<div class="tooltips_hover">
																					<div class="tooltiptext" style="border-radius: 4px; width: 85px;  top: 22px; left: 0!important; font-size: 12px; background: #000; padding: 5px;">Add Approver
																					</div>
																				</div>
																			</div>
																		</span>
																	</div>
																	<div class="btn btn-default btn-sm level-remove apr_remove tool_tip_hov" style="display:<?php if(count($approverList)>1){echo 'inline-block';}else{ echo 'none'; } ?>;">
																		<span class="fa fa-trash text-danger">
																			<div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
																				<div class="tooltips_hover">
																					<div class="tooltiptext" style="border-radius: 4px; width: 95px; top: 22px; left: 0!important; font-size: 12px; padding: 5px; background: #000;">Delete Approver
																					</div>
																				</div>
																			</div>
																		</span>
																	</div>
																</div>
															</div>
															
														</div>
													</div>
												</div>
											<?php } }else{ ?>
											<div class="col-md-2 mb-2" >
												<h6 style="padding-top:10px;">Invoice Approvers</h6>
											</div>
											<div class="col-md-10">
												<div class="row">
													<div class="col-md-12 form-row invoice_approver_row ">
														<div class="col-lg-1 p-0 labelTask">
															<label for="taskname" class="form-label"> Approver <span class="approver_sr"> 1</span></label>					
														</div>
														<div class="col-lg-5">
															<select class="js-select2 form-control selectRaise" name="approver_id[]" id="approver_id">
																<option value="" selected> --Select--</option>
																<?php if(!empty($userList)){ 
																	foreach($userList as $dataval){ ?>
																	<option value="<?php echo $dataval->user_id; ?>"><?php echo $dataval->user_full_name; ?></option>
																<?php } } ?>		
															</select>
															<span class="err_cls" id="err_approver_id" style="color:red"> </span>
														</div>
														<div class="col-md-2 js-treeview">
															<div class="treeview__level-btns sub_task_floors">
																<div class="btn btn-default btn-sm level-add apr_add tool_tip_hov">
																	<span class="fa fa-plus">
																		<div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
																			<div class="tooltips_hover">
																				<div class="tooltiptext" style="border-radius: 4px; width: 85px;  top: 22px; left: 0!important; font-size: 12px; background: #000; padding: 5px;">Add Approver
																				</div>
																			</div>
																		</div>
																	</span>
																</div>
																<div class="btn btn-default btn-sm level-remove apr_remove tool_tip_hov" style="display:none;">
																	<span class="fa fa-trash text-danger">
																		<div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;">
																			<div class="tooltips_hover">
																				<div class="tooltiptext" style="border-radius: 4px; width: 95px; top: 22px; left: 0!important; font-size: 12px; padding: 5px; background: #000;">Delete Approver
																				</div>
																			</div>
																		</div>
																	</span>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									<?php } ?>
								</section>
								<div class="row mt-2">
									<div class=" text-center justify-content col-md-12">
										<img id="loader_icon" src="<?php echo base_url();?>/assets/public/loading_icon.gif" class="menu-icon" style="display: none;">
										<?php
											$invoiceCount=0;
											if(!empty($projectDetails)){ $selected_project_id = $projectDetails->project_id;
												$invoiceCount=$this->CommonMdl->fetchNumRows('tbl_project_invoice',array('project_id' => $selected_project_id),'');
											}
											
											// if($invoiceCount<1){
										?>
										<button type="button" class="btn btn-primary createTask" style="font-size: 13px;margin-top: 12px;padding: 6px 12px;" id="saveFund"> <?php if(!empty($milestoneList)){ echo 'Update Payment Milestone';}else{ echo 'Create Payment Milestone'; } ?></button>
										<?php // } ?>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- Modal -->
	<div class="modal fade popMode" id="ModalTask" tabindex="-1" role="dialog" aria-labelledby="ModalTaskLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">

			<div class="modal-content" id="task_activity_modal" style="left: -290px; width: 1090px;">

			</div>
		</div>
	</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>			   
</div>
<!-- end row -->
</div>
<!-- container-fluid -->
</div>
<!-- End Page-content -->
<?php //include 'includes/dashfooter.php'; ?>
<?php $this->load->view('common/dashfooter');?>
</div>
<!-- end main content-->
</div>
<!-- END layout-wrapper -->
<!-- JAVASCRIPT -->
<?php //include 'includes/dashfoot.php'; ?>
<?php $this->load->view('common/dashfoot');?>
<script src="<?=base_url('assets/public/js/summernote-bs4.min.js');?>"></script>
<!-- form repeater js -->
<script src="<?=base_url('assets/public/js/jquery.repeater.min.js');?>"></script>
<script src="<?=base_url('assets/public/js/task-create.init.js');?>"></script>
<div id="previewTask" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title mt-0" id="myModalLabel">Preview Task</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body task_preview_table_list task_table_list">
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
								/************ Milestone based row events here ************/
								$(document).on('change', '.milestone_label', function(){ 
								var milestone_label = $(this).val();
								if(milestone_label=='project'){
								$(this).parents('#milestone_based_tbl_child').find('.tasks_activitys').attr('readonly', true).val('');
								$(this).parents('#milestone_based_tbl_child').find('.taskActMdlBtn').attr('data-valtype','project');
								$(this).parents('#milestone_based_tbl_child').find('.tasks_activitys').attr('placeholder','Project');
								$(this).parents('#milestone_based_tbl_child').find('.tasks_activitys').attr('style', 'background: #cacaca !important');
								$(this).parents('#milestone_based_tbl_child').find('.task_activity_opr').attr('style', 'pointer-events: none; width: 31.5% !important;');
								}else if(milestone_label=='task'){
								$(this).parents('#milestone_based_tbl_child').find('.tasks_activitys').attr('readonly', false).val('');
								$(this).parents('#milestone_based_tbl_child').find('.taskActMdlBtn').attr('data-valtype','task');
								$(this).parents('#milestone_based_tbl_child').find('.tasks_activitys').attr('placeholder','Select Task');
								$(this).parents('#milestone_based_tbl_child').find('.tasks_activitys').attr('style', 'background: white !important');
								$(this).parents('#milestone_based_tbl_child').find('.task_activity_opr').attr('style', 'pointer-events: auto; width: 31.5% !important;');
								}else if(milestone_label=='activity'){
								$(this).parents('#milestone_based_tbl_child').find('.tasks_activitys').attr('readonly', false).val('');
								$(this).parents('#milestone_based_tbl_child').find('.taskActMdlBtn').attr('data-valtype','activity');
								$(this).parents('#milestone_based_tbl_child').find('.tasks_activitys').attr('placeholder','Select Activity');
								$(this).parents('#milestone_based_tbl_child').find('.tasks_activitys').attr('style', 'background: white !important');
								$(this).parents('#milestone_based_tbl_child').find('.task_activity_opr').attr('style', 'pointer-events: auto; width: 31.5% !important;');
								}else{
								$(this).parents('#milestone_based_tbl_child').find('.tasks_activitys').attr('readonly', false).val('');
								$(this).parents('#milestone_based_tbl_child').find('.taskActMdlBtn').attr('data-valtype','');
								$(this).parents('#milestone_based_tbl_child').find('.task_activity_opr').attr('style', 'pointer-events: auto; width: 31.5% !important;');
								}
								/* var milestone_label = $(this).val();
								if(milestone_label=='project'){
								$(this).parents('#milestone_based_tbl_child').find('input[name="tasks_activitys[]"]').attr('readonly', true).val('');
								$(this).parents('#milestone_based_tbl_child').find('.taskActMdlBtn').attr('data-valtype','project');
								$(this).parents('#milestone_based_tbl_child').find('input[name="tasks_activitys[]"]').attr('placeholder','Project');
								$(this).parents('#milestone_based_tbl_child').find('.task_activity_opr').attr('style', 'pointer-events: none; width: 30% !important;');
								}else if(milestone_label=='task'){
								$(this).parents('#milestone_based_tbl_child').find('input[name="tasks_activitys[]"]').attr('readonly', false).val('');
								$(this).parents('#milestone_based_tbl_child').find('.taskActMdlBtn').attr('data-valtype','task');
								$(this).parents('#milestone_based_tbl_child').find('input[name="tasks_activitys[]"]').attr('placeholder','Select Task');
								$(this).parents('#milestone_based_tbl_child').find('.task_activity_opr').attr('style', 'pointer-events: auto; width: 30% !important;');
								}else if(milestone_label=='activity'){
								$(this).parents('#milestone_based_tbl_child').find('input[name="tasks_activitys[]"]').attr('readonly', false).val('');
								$(this).parents('#milestone_based_tbl_child').find('.taskActMdlBtn').attr('data-valtype','activity');
								$(this).parents('#milestone_based_tbl_child').find('input[name="tasks_activitys[]"]').attr('placeholder','Select Activity');
								$(this).parents('#milestone_based_tbl_child').find('.task_activity_opr').attr('style', 'pointer-events: auto; width: 30% !important;');
								}else{
								$(this).parents('#milestone_based_tbl_child').find('input[name="tasks_activitys[]"]').attr('readonly', false).val('');
								$(this).parents('#milestone_based_tbl_child').find('.taskActMdlBtn').attr('data-valtype','');
								$(this).parents('#milestone_based_tbl_child').find('.task_activity_opr').attr('style', 'pointer-events: auto; width: 30% !important;');
								} */
								});
								
								
								/** Add Remove milestone based html here **/
								$(document).on('click','.mile_based_add',function(){
								var row_uniqid = uniqid();
								var milestone_based_add_row ='<tr id="milestone_based_tbl" class="milestone_based_cls"><th scope="col" width="5%" class="mile_based_sr text-center">1 Rol</th><td class="paymilestone" width="80%" scope="col"><input type="text" name="milestone_based_name[]" placeholder="Milestone name" class="form-control milestone_based_name"><div class="err_cls_txt" id="err_milestone_based_name"></div></td><td scope="col" width="12%" style="width: 10%;"><input type="text" name="pay_milestone_amount_mb[]" id="pay_milestone_amount_mb" placeholder="" class="form-control  pay_milestone_amount_mb  decimaltwo"><div class="err_cls_txt" id="err_pay_milestone_amount_mb"></div></td><td scope="col" width="12%" style="width: 10%;" class="grayoutcls"><input type="text" name="milestone_based_per[]" id="milestone_based_per" placeholder="" class="form-control milestone_based_per pay_milestone_per decimaltwo" readonly><div class="err_cls_txt" id="err_milestone_based_per"></div></td><td scope="col" width="6%" class="treeview__level-btns sub_task_floors"><div class="btn btn-default btn-sm level-add mile_based_add tool_tip_hov"><span class="fa fa-plus" data-row_uniqid="'+row_uniqid+'"><div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;"><div class="tooltips_hover"><div class="tooltiptext" style="border-radius: 4px; width: 85px; top: 22px; left: 0!important; font-size: 12px;background: #000; padding: 5px;">Add milestone</div></div></div></span></div><div class="btn btn-default btn-sm level-remove mile_based_remove tool_tip_hov" style="display:none;"><span class="fa fa-trash text-danger" data-row_uniqid="'+row_uniqid+'"><div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;"><div class="tooltips_hover"><div class="tooltiptext" style="border-radius: 4px; width: 95px; top: 22px; left: 0!important; font-size: 12px; padding: 5px;background: #000;">Delete milestone</div></div></div></span></span></div></td></tr><tr class="milestone_based_cls"><td><table><thead><tr><th style="width: 7%;"></th><th style="width: 13%"><label><b>Milestone Level</b></label></th><th style="width: 30%"><label><b>Task/Activities Included</b></label></th><th style="width: 13%"><label><b>Monitor Progress</b></label></th><th style="width: 32%"><label><b>Progress Target(in %)</b></label></th></tr></thead><tbody id="milestone_based_add_row_child" class="milestone_based_add_row_child_'+row_uniqid+'"><input type="hidden" class="parent_unique_id" name="parent_unique_id[]" value="'+row_uniqid+'"><tr id="milestone_based_tbl_child" class="milestone_based_cls_child" style="border: none;"><td style="border:none;font-weight: 700;width: 7%;">Criteria <span class="mile_based_sr_child">1 </span> </td><td width="13%" style="width: 14.5%;"><select class="activity_critical form-control milestone_label" name="milestone_label_'+row_uniqid+'[]" id="milestone_label"><option value="project"> Project</option><option value="task">Task</option><option value="activity">Activity</option></select><span class="err_cls" id="err_milestone_label" style="color:red"> </span></td><td width="40%" class="task_activity_opr" style="pointer-events: none; width: 31.5% !important;padding-left:0px;"><input type="hidden" name="tasks_activitys_ids_'+row_uniqid+'[]" id="hidden_'+row_uniqid+'"><input style="padding-left:10px;padding-right: 20px; background: #cacaca !important;" type="text" name="tasks_activitys_'+row_uniqid+'[]" id="'+row_uniqid+'" placeholder="" class="NKKKKKKKKK form-control tasks_activitys" readonly><i class="fa fa-edit icon taskActMdlBtn red-tooltip" title="Click to select task/activity" data-row_uniqid="'+row_uniqid+'" data-valtype="task" data-toggle="modal" style="top: -24px; position: relative; right: left; left: 110px; cursor:pointer;"></i><div class="err_cls_txt" id="err_tasks_activitys"></div></td><td scope="col" width="13%" style="width:13.5%;padding-left:3px;"><select class="activity_critical form-control monitor_progress selectRaise" name="monitor_progress_'+row_uniqid+'[]" id="monitor_progress"><option value="" >--select--</option><option value="physical">Physical</option><option value="financial"> Financial</option></select><span class="err_cls mt-1" id="err_monitor_progress" style="color:red"> </span></td><td scope="col" width="12%" style="width:29%;"><input type="text" name="target_progress_'+row_uniqid+'[]" id="target_progress" placeholder="" class="form-control target_progress decimaltwo"><div class="err_cls_txt" id="err_target_progress"></div></td><td class="spillsec"><div class="btn btn-default btn-sm level-remove mile_based_remove_child tool_tip_hov" style="display:none;"> <span class="fa fa-trash text-danger"> <div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;"> <div class="tooltips_hover"><div class="tooltiptext" style="border-radius: 4px; width: 95px; top: 22px; background: #000;left: 0!important; font-size: 12px; padding: 5px;">Delete criteria</div></div></div></span></div><div class="btn btn-default btn-sm level-add mile_based_add_child tool_tip_hov"> <span class="fa fa-plus"> <div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;"> <div class="tooltips_hover"><div class="tooltiptext" style="border-radius: 4px; width: 85px; top: 22px; left: 0!important; font-size: 12px;background: #000; padding: 5px;">Add criteria</div></div></div></span></div></td></tr></tbody></table></td></tr>';
								$("#milestone_based_add_row").append(milestone_based_add_row);
								$('body').find('.mile_based_add').show();
								$('body').find('.mile_based_remove').show();
								$('body').find('.mile_based_add:not(:last)').hide();
								//$('body').find('.mile_based_remove:last').hide();
								$(".mile_based_sr").each(function(index, el) {
								$(this).text((index+1)); // put serial number here
								});
								});
								var test1;
								$(document).on('click','.mile_based_remove',function(){
								test1 = $(this).parents('.milestone_based_cls');
								$(this).parents('.milestone_based_cls').next('tr').remove();
								$(this).parents('.milestone_based_cls').remove();
								$('body').find('.mile_based_add').show();
								$('body').find('.mile_based_remove').show();
								$('body').find('.mile_based_add:not(:last)').hide();
								//$('body').find('.mile_based_remove:last').hide();
								var count=0;
								$(".mile_based_sr").each(function(index, el) {
								$(this).text((index+1)); // put serial number here
								count=count+1;
								});
								if(count==1){ $('body').find('.mile_based_remove').hide(); }
								});
								
								/** Add Remove milestone based Child html here **/
								$(document).on('click','.mile_based_add_child',function(){
								var row_uniqid = uniqid();
								var parent_tbody = $(this).parent('td').parent('tr').parent('tbody');
								var parent_row_uniqid = $(parent_tbody).find('.parent_unique_id').val();
								var milestone_based_add_row_child ='<tr id="milestone_based_tbl_child" class="milestone_based_cls_child" style="border: none;"><td style="border:none;font-weight: 700;width: 7%;">Criteria <span class="mile_based_sr_child">2 </span> </td><td width="13%" style="width: 14.5%;"><select class="activity_critical form-control milestone_label" name="milestone_label_'+parent_row_uniqid+'[]" id="milestone_label"><option value="project"> Project</option><option value="task">Task</option><option value="activity">Activity</option></select><span class="err_cls" id="err_milestone_label" style="color:red"> </span></td><td width="40%" class="task_activity_opr" style="pointer-events: none; width: 31.5% !important;padding-left:0px !important;"><input type="hidden" name="tasks_activitys_ids_'+parent_row_uniqid+'[]" id="hidden_'+row_uniqid+'"><input style="padding-left:10px;padding-right: 20px; background: #cacaca !important;"type="text" name="tasks_activitys_'+parent_row_uniqid+'[]" id="'+row_uniqid+'" placeholder="" class="form-control tasks_activitys" readonly><i class="fa fa-edit icon taskActMdlBtn red-tooltip" title="Click to select task/activity" data-row_uniqid="'+row_uniqid+'" data-valtype="task" data-toggle="modal" style="top: -24px; position: relative; right: left; left: 110px; cursor:pointer;"></i><div class="err_cls_txt" id="err_tasks_activitys"></div></td><td scope="col" width="13%" style="width: 13.5%;padding-left: 3px !important;"><select class="activity_critical form-control monitor_progress" name="monitor_progress_'+parent_row_uniqid+'[]" id="monitor_progress"><option value="" >--select--</option><option value="physical">Physical</option><option value="financial"> Financial</option></select><span class="err_cls mt-1" id="err_monitor_progress" style="color:red"> </span></td><td scope="col" width="12%" style="width:29%;"><input type="text" name="target_progress_'+parent_row_uniqid+'[]" id="target_progress" placeholder="" class="form-control target_progress decimaltwo"><div class="err_cls_txt" id="err_target_progress"></div></td><td class="spillsec"><div class="btn btn-default btn-sm level-remove mile_based_remove_child tool_tip_hov" ><span class="fa fa-trash text-danger" ><div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;"><div class="tooltips_hover"><div class="tooltiptext" style="border-radius: 4px; width: 95px; top: 22px; background: #000;left: 0!important; font-size: 12px; padding: 5px;">Delete criteria</div></div></div></span></div><div class="btn btn-default btn-sm level-add mile_based_add_child tool_tip_hov"><span class="fa fa-plus"><div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;"><div class="tooltips_hover"><div class="tooltiptext" style="border-radius: 4px; width: 85px;  top: 22px; left: 0!important; font-size: 12px;background: #000; padding: 5px;">Add criteria</div></div></div></span></div></td></tr>';
								$(this).parents('tbody').find('.milestone_based_add_row_child_'+parent_row_uniqid).append(milestone_based_add_row_child);
								$(this).parents('tbody').find('.milestone_based_add_row_child_'+parent_row_uniqid).find('.mile_based_add_child').show();
								$(this).parents('tbody').find('.milestone_based_add_row_child_'+parent_row_uniqid).find('.mile_based_remove_child').show();
								$(this).parents('tbody').find('.milestone_based_add_row_child_'+parent_row_uniqid).find('.mile_based_add_child:not(:last)').hide();
								$(this).parents('tbody').find('.milestone_based_add_row_child_'+parent_row_uniqid).find(".mile_based_sr_child").each(function(index, el) {
								$(this).text((index+1)); // put serial number here
								});
								// count=this;
								// console.log(parent_row_uniqid);
								// console.log( $(this));
								// console.log( $(this).parents('tbody'));
								// console.log( $(this).parents('tbody').find('.milestone_based_add_row_child_'+parent_row_uniqid));
								});
								
								$(document).on('click','.mile_based_remove_child',function(){
								
								//$(this).parents('tbody').remove();
								var parent_tbody = $(this).parent('td').parent('tr').parent('tbody');
								var parent_row_uniqid = $(parent_tbody).find('.parent_unique_id').val();
								$(this).parents('.milestone_based_cls_child').remove();
								$(parent_tbody).find('.mile_based_add_child').show();
								$(parent_tbody).find('.mile_based_remove_child').show();
								$(parent_tbody).find('.mile_based_add_child:not(:last)').hide();
								var count=0;
								$(parent_tbody).find(".mile_based_sr_child").each(function(index, el) {
								$(this).text((index+1)); // put serial number here
								count=count+1; 
								});
								if(count==1){ $(parent_tbody).find('.mile_based_remove_child').hide(); }
								});
								
								/** Add Remove other and html here **/
								
								// var payment_milestones_tbl = '<tr class="other_milestone"><td width="5%"  scope="col" class="other_mile_sr">1</td><td style="width:30%;" width="35%"  scope="col"><input type="text" name="pay_milestone_name[]" placeholder="" class="form-control pay_milestone_name"><div class="err_cls_txt" id="err_pay_milestone_name"></div></td><td style="width:30%;" width="35%"  scope="col"><input type="text" name="pay_milestone_desc[]" placeholder="" class="form-control pay_milestone_desc"><div class="err_cls_txt" id="err_pay_milestone_desc"></div></td><td style="width:30%;"  width="18%"  scope="col"><input type="text" name="pay_milestone_per[]" placeholder="" class="form-control decimaltwo pay_milestone_per"><div class="err_cls_txt" id="err_pay_milestone_per"></div></td><td width="3%"  scope="col" class="treeview__level-btns sub_task_floors"><div class="btn btn-default btn-sm level-add mile_add tool_tip_hov"><span class="fa fa-plus"><div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;"><div class="tooltips_hover"><div class="tooltiptext" style="border-radius: 4px; width: 85px;  top: 22px; left: 0!important; font-size: 12px;background: #000; padding: 5px;">Add milestone</div></div></div></span></div><div class="btn btn-default btn-sm level-remove mile_remove tool_tip_hov"><span class="fa fa-trash text-danger"><div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;"><div class="tooltips_hover"><div class="tooltiptext" style="border-radius: 4px; width: 95px; top: 21px; left: 0!important; font-size: 12px; padding: 5px; background: #000;">Delete milestone</div></div></div></span></span></div> </td></tr>';
								var payment_milestones_tbl= '<tr class=other_milestone><td scope=col width=5% class=other_mile_sr>1<td scope=col style=width:30% width=35%><input class="form-control pay_milestone_name"name=pay_milestone_name[] placeholder=""><div class=err_cls_txt id=err_pay_milestone_name></div><td scope=col style=width:30% width=35%><input class="form-control pay_milestone_desc"name=pay_milestone_desc[] placeholder=""><div class=err_cls_txt id=err_pay_milestone_desc></div><td scope=col style=width:16%><input class="form-control decimaltwo pay_milestone_amount"name=pay_milestone_amount[] placeholder=""><div class=err_cls_txt id=err_pay_milestone_amount></div><td class="grayoutcls" scope=col style=width:16%><input class="form-control decimaltwo pay_milestone_per pay_milestone_per_other" name=pay_milestone_per[] placeholder="" readonly><div class=err_cls_txt id=err_pay_milestone_per></div><td scope=col width=3% class="sub_task_floors treeview__level-btns"><div class="btn btn-default btn-sm tool_tip_hov level-add mile_add"><span class="fa fa-plus"><div class=Delete_txt_tool style=right:29px!important;top:0!important;left:0!important><div class=tooltips_hover><div class=tooltiptext style=border-radius:4px;width:85px;top:22px;left:0!important;font-size:12px;background:#000;padding:5px>Add milestone</div></div></div></span></div><div class="btn btn-default btn-sm tool_tip_hov level-remove mile_remove p-0 pt-1 pb-1"><span class="fa fa-trash text-danger"><div class=Delete_txt_tool style=right:29px!important;top:0!important;left:0!important><div class=tooltips_hover><div class=tooltiptext style=border-radius:4px;width:95px;top:21px;left:0!important;font-size:12px;padding:5px;background:#000>Delete milestone</div></div></div></span></div>'
								$(document).on('click','.mile_add',function(){
								$("#payment_milestones_tbl").append(payment_milestones_tbl);
								$('body').find('.mile_add').show();
								$('body').find('.mile_remove').show();
								$('body').find('.mile_add:not(:last)').hide();
								//$('body').find('.mile_remove:last').hide();
								$(".other_mile_sr").each(function(index, el) {
								$(this).text((index+1)); // put serial number here
								});
								});
								$(document).on('click','.mile_remove',function(){
								$(this).parents('.other_milestone').remove();
								$('body').find('.mile_add').show();
								$('body').find('.mile_remove').show();
								$('body').find('.mile_add:not(:last)').hide();
								//$('body').find('.mile_remove:last').hide();
								var count=0;
								$(".other_mile_sr").each(function(index, el) {
								$(this).text((index+1)); // put serial number here
								count=count+1;
								});
								if(count==1){ $('body').find('.mile_remove').hide(); }
								});
								
								/** Add Remove approver and html here **/
								var str_add_invoice_approver = '<div class="col-md-12 form-row invoice_approver_row"><div class="col-lg-1 mt-2 p-0 labelTask"><label for="taskname" class="form-label"> Approver <span class="approver_sr"> </span> </label></div><div class="col-lg-5"><select class="js-select2 form-control selectRaise" name="approver_id[]" id="approver_id"><option value="" selected> --Select--</option><?php if(!empty($userList)){ foreach($userList as $dataval){ ?><option value="<?php echo $dataval->user_id; ?>"><?php echo $dataval->user_full_name; ?></option><?php } } ?></select>  <span class="err_cls" id="err_approver_id" style="color:red"> </span></div><div class="col-md-2 js-treeview"><div class="treeview__level-btns sub_task_floors"><div class="btn btn-default btn-sm level-add apr_add tool_tip_hov"><span class="fa fa-plus"><div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;"><div class="tooltips_hover"><div class="tooltiptext" style="border-radius: 4px; width: 85px;  top: 22px; left: 0!important; font-size: 12px; padding: 5px;">Add Approver</div></div></div></span></div><div class="btn btn-default btn-sm level-remove apr_remove tool_tip_hov" ><span class="fa fa-trash text-danger"><div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;"><div class="tooltips_hover"><div class="tooltiptext" style="border-radius: 4px; width: 95px; top: 21px; left: 0!important; font-size: 12px; padding: 5px; background: #000;">Delete Approver</div></div></div></span></span></div></div></div></div>';
								$(document).on('click','.apr_add',function(){
								$("#invoice_section").find('.col-md-12:last').after(str_add_invoice_approver);
								$('body').find('.apr_add').show();
								$('body').find('.apr_remove').show();
								$('body').find('.apr_add:not(:last)').hide();
								//$('body').find('.apr_remove:last').hide();
								$(".approver_sr").each(function(index, el) {
								$(this).text((index+1)); // put serial number here
								});
								
								
								});
								$(document).on('click','.apr_remove',function(){
								$(this).parents('.invoice_approver_row').remove();
								$('body').find('.apr_add').show();
								$('body').find('.apr_remove').show();
								$('body').find('.apr_add:not(:last)').hide();
								//$('body').find('.apr_remove:last').hide();
								var count=0;
								$(".approver_sr").each(function(index, el) {
								$(this).text((index+1)); // put serial number here
								count=count+1;
								});
								if(count==1){ $('body').find('.apr_remove').hide(); }
								});
								</script> 
								<script>
								$(document).ready(function(){
								$('#payment_mode').on('change', function(){
								var pay_mode_value = $(this).val(); 
								$("section.pay_mode").hide();
								$(".tm").hide();
								$("."+pay_mode_value).show();
								});
								});
								
								
								
								/** Upload DPR document here**/	
								$(document).on('change','#payment_frequency',function() {
								var payment_frequency = $(this).val();
								var project_timeline_days = $('#project_timeline_days').val();
								$(".pay_frequency_tbl").hide();
								if(payment_frequency!=''){
								$(".pay_frequency_tbl").show();
								}
								$.ajax({
								type: "POST",
								url: "<?php echo base_url('ProjectFund/payment_frequency_tbl'); ?>",
								data:{payment_frequency:payment_frequency,project_timeline_days:project_timeline_days},
								success: function(response)
								{
								$('#pay_frequency_tbl_rows').html(response);
								}
								})
								
								});
								
								
								$(window).on('load', function () {
									//autoCalculatePayablePer();
								});
								
								$(document).on('change','.pay_milestone_amount',function() {	
									autoCalculatePayablePer(this);
								});
								function autoCalculatePayablePer(ob){
									var project_budget_cost = parseFloat($('#project_budget_cost').val());
									var pay_milestone_amount = $('input[name="pay_milestone_amount[]"]');
									var pay_milestone_per = $('input[name="pay_milestone_per[]"]');
									if(project_budget_cost > 0){
										$.each(pay_milestone_amount,function(i,v){
											if($(pay_milestone_amount).eq(i).val()!=''){
												var payable_amount = parseFloat($(pay_milestone_amount).eq(i).val());
												var cal_payable_per = ((payable_amount/project_budget_cost)*100);
												$(pay_milestone_per).eq(i).val(cal_payable_per.toFixed(3));
											}else{
												
											}
										
										});
									}
								}
								
								$(document).on('change','.pay_milestone_amount_tm',function() {	
									autoCalculatePayablePerTM(this);
								});
								function autoCalculatePayablePerTM(ob){
									var project_budget_cost = parseFloat($('#project_budget_cost').val());
									var pay_milestone_amount_tm = $('input[name="pay_milestone_amount_tm[]"]');
									var milestone_per = $('input[name="milestone_per[]"]');
									if(project_budget_cost > 0){
										$.each(pay_milestone_amount_tm,function(i,v){
											if($(pay_milestone_amount_tm).eq(i).val()!=''){
												var payable_amount = parseFloat($(pay_milestone_amount_tm).eq(i).val());
												var cal_payable_per = ((payable_amount/project_budget_cost)*100);
												$(milestone_per).eq(i).val(cal_payable_per.toFixed(3));
											}else{
												
											}
										
										});
									}
								}
									
								$(document).on('change','.pay_milestone_amount_mb',function() {	
									autoCalculatePayablePerMB(this);
								});
								function autoCalculatePayablePerMB(ob){
									var project_budget_cost = parseFloat($('#project_budget_cost').val());
									var pay_milestone_amount_mb = $('input[name="pay_milestone_amount_mb[]"]');
									var milestone_based_per = $('input[name="milestone_based_per[]"]');
									if(project_budget_cost > 0){
										$.each(pay_milestone_amount_mb,function(i,v){
											if($(pay_milestone_amount_mb).eq(i).val()!=''){
												var payable_amount = parseFloat($(pay_milestone_amount_mb).eq(i).val());
												var cal_payable_per = ((payable_amount/project_budget_cost)*100);
												$(milestone_based_per).eq(i).val(cal_payable_per.toFixed(3));
											}else{
												
											}
										
										});
									}
								}	
									
								function checkValidation(){
								var is_form_valid = true;
								var payment_mode = $('#payment_mode').val();
								var payment_frequency = $('#payment_frequency').val();
								if(payment_mode==''){
								$('#payment_mode').addClass('is-invalid').focus();
								$('#err_payment_mode').text('Please select a payment mode');
								is_form_valid = false;
								return false;
								}else{
								$('#payment_mode').removeClass('is-invalid');
								$('#err_payment_mode').text('');
								}
								
								if(payment_mode=='tm'){
								if(payment_frequency==''){
								$('#payment_frequency').addClass('is-invalid').focus();
								$('#err_payment_frequency').text('Please select a payment frequency');
								is_form_valid = false;
								return false;
								}else{
								$('#payment_frequency').removeClass('is-invalid');
								$('#err_payment_frequency').text('');
								}
								}
								
								var milestone_name = $('input[name="milestone_name[]"]');
								var milestone_per = $('input[name="milestone_per[]"]');
								var pay_milestone_amount_tm = $('input[name="pay_milestone_amount_tm[]"]');
								if(payment_frequency!='' && payment_mode=='tm'){
								var total_milestone_per = 0;
								$.each(milestone_name,function(i,v){
								if($(milestone_name).eq(i).val()==''){
								$(milestone_name).eq(i).focus();
								$(milestone_name).eq(i).parents('.level-box').slideDown();
								$(milestone_name).eq(i).parent().find('#err_milestone_name').text('Please enter payment milestone name');
								is_form_valid = false;
								return false;
								}else{
								$(milestone_name).eq(i).parent().find('#err_milestone_name').text('');
								}
								if($(pay_milestone_amount_tm).eq(i).val()==''){
								$(pay_milestone_amount_tm).eq(i).focus();
								$(pay_milestone_amount_tm).eq(i).parents('.level-box').slideDown();
								$(pay_milestone_amount_tm).eq(i).parent().find('#err_pay_milestone_amount_tm').text('Please enter payment amount');
								is_form_valid = false;
								return false;
								}else{
								$(pay_milestone_amount_tm).eq(i).parent().find('#err_pay_milestone_amount_tm').text('');
								}
								if($(milestone_per).eq(i).val()==''){
								// $(milestone_per).eq(i).focus();
								// $(milestone_per).eq(i).parents('.level-box').slideDown();
								// $(v).parents('tr').find('#err_pay_milestone_amount').text('Please enter payment amount');
								// is_form_valid = false;
								// return false;
								// }else{
								// $(v).parents('tr').find('#err_pay_milestone_amount').text('');
								}
								total_milestone_per = total_milestone_per+parseFloat($(milestone_per).eq(i).val());
								if(total_milestone_per>100){
								$(milestone_per).eq(i).focus();
								$(milestone_per).eq(i).parents('.level-box').slideDown();
								$(milestone_per).eq(i).parent().find('#err_milestone_per').text('Sum of all payment milestone should be equal to 100%');
								is_form_valid = false;
								return false;
								}else{
								$(milestone_per).eq(i).parent().find('#err_milestone_per').text('');
								}
								
								});
								if(!is_form_valid){
								return false;
								}
								if(total_milestone_per<100){
								$('#err_milestone_per_comman').text('% of payment of all payment milestone should be 100%');
								is_form_valid = false;
								return false;
								}else{
								$('#err_milestone_per_comman').text('');
								}
								}
								
								var pay_milestone_name = $('input[name="pay_milestone_name[]"]');
								var pay_milestone_desc = $('input[name="pay_milestone_desc[]"]');
								
								var pay_milestone_per = $('input[name="pay_milestone_per[]"]');
								if(payment_mode=='other'){
									var pay_milestone_amount = $('input[name="pay_milestone_amount[]"]');
								var total_pay_milestone_per = 0;
								$.each(pay_milestone_name,function(i,v){
								if($(pay_milestone_name).eq(i).val()==''){
								$(pay_milestone_name).eq(i).focus();
								$(pay_milestone_name).eq(i).parents('.level-box').slideDown();
								$(pay_milestone_name).eq(i).parent().find('#err_pay_milestone_name').text('Please enter payment milestone name');
								is_form_valid = false;
								return false;
								}else{
								$(pay_milestone_name).eq(i).parent().find('#err_pay_milestone_name').text('');
								}
								if($(pay_milestone_desc).eq(i).val()==''){
								$(pay_milestone_desc).eq(i).focus();
								$(pay_milestone_desc).eq(i).parents('.level-box').slideDown();
								$(pay_milestone_desc).eq(i).parent().find('#err_pay_milestone_desc').text('Please enter milestone description');
								is_form_valid = false;
								return false;
								}else{
								$(pay_milestone_desc).eq(i).parent().find('#err_pay_milestone_desc').text('');
								}
								if($(pay_milestone_amount).eq(i).val()==''){
								$(pay_milestone_amount).eq(i).focus();
								$(pay_milestone_amount).eq(i).parents('.level-box').slideDown();
								$(pay_milestone_amount).eq(i).parent().find('#err_pay_milestone_amount').text('Please enter payment amount');
								is_form_valid = false;
								return false;
								}else{
								$(pay_milestone_amount).eq(i).parent().find('#err_pay_milestone_amount').text('');
								}
								
								if($(pay_milestone_per).eq(i).val()==''){
								// $(pay_milestone_per).eq(i).focus();
								// $(pay_milestone_per).eq(i).parents('.level-box').slideDown();
								// $(v).parents('tr').find('#err_pay_milestone_amount').text('Please enter payment amount');
								// is_form_valid = false;
								// return false; 
								// }else{
								// $(v).parents('tr').find('#err_pay_milestone_amount').text('');
								}
								
								total_pay_milestone_per = total_pay_milestone_per+parseFloat($(pay_milestone_per).eq(i).val());
								if(total_pay_milestone_per>100){
								$(pay_milestone_per).eq(i).focus();
								$(pay_milestone_per).eq(i).parents('.level-box').slideDown();
								$(pay_milestone_per).eq(i).parent().find('#err_pay_milestone_per').text('Sum of all payment milestone should be equal to 100%');
								is_form_valid = false;
								return false;
								}else{
								$(pay_milestone_per).eq(i).parent().find('#err_pay_milestone_per').text('');
								}
								
								});
								if(!is_form_valid){
								return false;
								}
								
								// if(total_pay_milestone_per<100){
								// $('#err_milestone_per_comman').text('% of payment of all payment milestone should be 100%');
								// is_form_valid = false;
								// return false;
								// }else{
								// $('#err_milestone_per_comman').text('');
								// }
								
								
								}
								
								var milestone_based_name = $('input[name="milestone_based_name[]"]');
								var milestone_based_per = $('input[name="milestone_based_per[]"]');
								var parent_unique_id = $('input[name="parent_unique_id[]"]');
								
								
								var milestone_label = $('select[name="milestone_label[]"]');
								var tasks_activitys = $('input[name="tasks_activitys[]"]');
								var monitor_progress = $('select[name="monitor_progress[]"]');
								var target_progress = $('input[name="target_progress[]"]');
								
								
								if(payment_mode=='milestone_based'){
									var pay_milestone_amount_mb = $('input[name="pay_milestone_amount_mb[]"]');
								var total_milestone_based_per = 0;
								$.each(milestone_based_name,function(i,v){
								if($(milestone_based_name).eq(i).val()==''){
								$(milestone_based_name).eq(i).focus();
								$(milestone_based_name).eq(i).parents('.level-box').slideDown();
								$(milestone_based_name).eq(i).parent().find('#err_milestone_based_name').text('Please enter payment milestone name');
								is_form_valid = false;
								return false;
								}else{
								$(milestone_based_name).eq(i).parent().find('#err_milestone_based_name').text('');
								}
								
								if($(pay_milestone_amount_mb).eq(i).val()==''){
								$(pay_milestone_amount_mb).eq(i).focus();
								$(pay_milestone_amount_mb).eq(i).parents('.level-box').slideDown();
								$(pay_milestone_amount_mb).eq(i).parent().find('#err_pay_milestone_amount_mb').text('Please enter payment amount');
								is_form_valid = false;
								return false;
								}else{
								$(pay_milestone_amount_mb).eq(i).parent().find('#err_pay_milestone_amount_mb').text('');
								}
								if($(milestone_based_per).eq(i).val()==''){
								// $(milestone_based_per).eq(i).focus();
								// $(milestone_based_per).eq(i).parents('.level-box').slideDown();
								// $(v).parents('tr').find('#err_pay_milestone_amount').text('Please enter payment amount');
								// is_form_valid = false;
								// return false;
								// }else{
								// $(v).parents('tr').find('#err_pay_milestone_amount').text('');
								}
								var parent_id = $(parent_unique_id).eq(i).val();
								if(parent_id){
								var is_form_valid_child = true;
								
								var fundMilestoneTaskIds=[];
								var fundMilestoneTaskIds2=[];
								var fundMilestoneActivityIds=[];
								var fundMilestoneActivityIds2=[];
								var milestone_label = $('select[name="milestone_label_'+parent_id+'[]"]');
								var tasks_activitys = $('input[name="tasks_activitys_'+parent_id+'[]"]');
								var monitor_progress = $('select[name="monitor_progress_'+parent_id+'[]"]');
								var target_progress = $('input[name="target_progress_'+parent_id+'[]"]');
								var tasks_activitys_ids = $('[name="tasks_activitys_ids_'+parent_id+'[]"]');
								
								$.each(milestone_label,function(k,v){
									if($(milestone_label).eq(k).val()==''){
										$(milestone_label).eq(k).focus();
										$(milestone_label).eq(k).parents('.level-box').slideDown();
										$(milestone_label).eq(k).parent().find('#err_milestone_label').text('Please select milestone label');
										is_form_valid_child = false;
										return false;
									}else{
										$(milestone_label).eq(k).parent().find('#err_milestone_label').text('');
									}
									if($(milestone_label).eq(k).val()!='project'){
										if($(tasks_activitys).eq(k).val()==''){
											$(tasks_activitys).eq(k).focus();
											$(tasks_activitys).eq(k).parents('.level-box').slideDown();
											$(tasks_activitys).eq(k).parent().find('#err_tasks_activitys').text('Please select any task/activity');
											is_form_valid = false;
											return false;
										}else{
											$(tasks_activitys).eq(k).parent().find('#err_tasks_activitys').text('');
										}
									}
									
									if($(monitor_progress).eq(k).val()==''){
										$(monitor_progress).eq(k).focus();
										$(monitor_progress).eq(k).parents('.level-box').slideDown();
										$(monitor_progress).eq(k).parent().find('#err_monitor_progress').text('Please select monitor progress');
										is_form_valid = false;
										return false;
									}else{
										$(monitor_progress).eq(k).parent().find('#err_monitor_progress').text('');
									}
									if($(milestone_label).eq(k).val()=='task' && $(monitor_progress).eq(k).val()=='physical'){
										if(fundMilestoneTaskIds.includes($(tasks_activitys).eq(k).val())){
											$(tasks_activitys).eq(k).focus();
											$(tasks_activitys).eq(k).parents('.level-box').slideDown();
											$(tasks_activitys).eq(k).parent().find('#err_tasks_activitys').text('This task is already selected');
											is_form_valid = false;
											return false;
										}else{
											fundMilestoneTaskIds.push($(tasks_activitys).eq(k).val());
											$(tasks_activitys).eq(k).parent().find('#err_tasks_activitys').text('');
										}
									}
									if($(milestone_label).eq(k).val()=='task' && $(monitor_progress).eq(k).val()=='financial'){
										if(fundMilestoneTaskIds2.includes($(tasks_activitys).eq(k).val())){
											$(tasks_activitys).eq(k).focus();
											$(tasks_activitys).eq(k).parents('.level-box').slideDown();
											$(tasks_activitys).eq(k).parent().find('#err_tasks_activitys').text('This task is already selected');
											is_form_valid = false;
											return false;
										}else{
											fundMilestoneTaskIds2.push($(tasks_activitys).eq(k).val());
											$(tasks_activitys).eq(k).parent().find('#err_tasks_activitys').text('');
										}
									}
									
									if($(milestone_label).eq(k).val()=='activity' && $(monitor_progress).eq(k).val()=='physical'){
										if(fundMilestoneActivityIds.includes($(tasks_activitys_ids).eq(k).val())){
											$(tasks_activitys).eq(k).focus();
											$(tasks_activitys).eq(k).parents('.level-box').slideDown();
											$(tasks_activitys).eq(k).parent().find('#err_tasks_activitys').text('This activity is already selected');
											is_form_valid = false;
											return false;
										}else{
											fundMilestoneActivityIds.push($(tasks_activitys_ids).eq(k).val());
											$(tasks_activitys).eq(k).parent().find('#err_tasks_activitys').text('');
										}
									}
									if($(milestone_label).eq(k).val()=='activity' && $(monitor_progress).eq(k).val()=='financial'){
										if(fundMilestoneActivityIds2.includes($(tasks_activitys_ids).eq(k).val())){
											$(tasks_activitys).eq(k).focus();
											$(tasks_activitys).eq(k).parents('.level-box').slideDown();
											$(tasks_activitys).eq(k).parent().find('#err_tasks_activitys').text('This activity is already selected');
											is_form_valid = false;
											return false;
										}else{
											fundMilestoneActivityIds2.push($(tasks_activitys_ids).eq(k).val());
											$(tasks_activitys).eq(k).parent().find('#err_tasks_activitys').text('');
										}
									}
									
									if($(target_progress).eq(k).val()==''){
										$(target_progress).eq(k).focus();
										$(target_progress).eq(k).parents('.level-box').slideDown();
										$(target_progress).eq(k).parent().find('#err_target_progress').text('Please enter progress target');
										is_form_valid = false;
										return false;
									}else{
										$(target_progress).eq(k).parent().find('#err_target_progress').text('');
									}
								});
								
								if(!is_form_valid_child){
								is_form_valid = false;
								return false;
								}
								}
								if(!is_form_valid){
								return false;
								}
								
								total_milestone_based_per = total_milestone_based_per+parseFloat($(milestone_based_per).eq(i).val());
								if(total_milestone_based_per>100){
								$(milestone_based_per).eq(i).focus();
								$(milestone_based_per).eq(i).parents('.level-box').slideDown();
								$(milestone_based_per).eq(i).parent().find('#err_milestone_based_per').text('Sum of all payment milestone should be equal to 100%');
								is_form_valid = false;
								return false;
								}else{
								$(milestone_based_per).eq(i).parent().find('#err_milestone_based_per').text('');
								}
								
								
								});
								if(!is_form_valid){
								return false;
								}
								if(total_milestone_based_per<100){
								$('#err_milestone_per_comman').text('% of payment of all payment milestone should be 100%');
								is_form_valid = false;
								return false;
								}else{
								$('#err_milestone_per_comman').text('');
								}
								
								}
								
								var approverIds=[];
								var approver_id = $('select[name="approver_id[]"]');
								$.each(approver_id,function(i,v){
									if($(approver_id).eq(i).val()==''){
									$(approver_id).eq(i).focus();
									$(approver_id).eq(i).parents('.level-box').slideDown();
									$(approver_id).eq(i).parent().find('#err_approver_id').text('Please select Approver');
									is_form_valid = false;
									return false;
									}else{
									$(approver_id).eq(i).parent().find('#err_approver_id').text('');
									}
									
									if(approverIds.includes($(approver_id).eq(i).val())){
									// $(approver_id).eq(i).focus();
									// $(approver_id).eq(i).parents('.level-box').slideDown();
									// $(approver_id).eq(i).parent().find('#err_approver_id').text('This donor agency is already selected');
									// is_form_valid = false;
									// return false;
									}else{
									// $(approver_id).eq(i).parent().find('#err_approver_id').text('');
									// approverIds.push($(approver_id).eq(i).val());
									}
								});
								
								
								
								if(!is_form_valid){
								return false;
								}
								return is_form_valid;
								}
								
								// Save Button Action 
								$('#saveFund').click(function(){
								var formData=new FormData($('#project_fund')[0]);
								var is_form_valid = checkValidation();
								//return false;
								if(is_form_valid)
								{                                                    
								$("#loader_icon").show();
								$("#saveFund").hide();
								var title_msg = 'Payment Milestone Created Successfully';
								var create_update_check = $('#create_update_check').val();
								if(create_update_check!=''){ title_msg = 'Payment Milestone Updated Successfully'; }
								
								//return false;
								$.ajax({
								type: "POST",
								url: "<?php echo base_url('ProjectFund/submit_project_fund'); ?>",
								data: formData,
								mimeType: "multipart/form-data",
								contentType: false,
								cache: false,
								processData: false,
								success: function(response){
								response = JSON.parse(response);
								console.log(response);
								if(response.status==1){        
								swal({
								title : title_msg,
								html : '',
								type: 'success'
								}).then((result) => {
								if (result.value) {
								window.location.href = "<?php echo base_url('ProjectFund/milestone'); ?>";
								}
								})
								}
								$("#loader_icon").hide();
								$("#saveFund").show();
								}
								});
								}
								
								
								});
								
								</script>
								<script>
								/********  Comment function code here ***********************/
								$(document).on("keypress",".decimaltwo", function(event){
								var $this = $(this);
								if ((event.which != 46 || $this.val().indexOf('.') != -1) &&
								((event.which < 48 || event.which > 57) &&
								(event.which != 0 && event.which != 8))) {
								event.preventDefault();
								}
								
								var text = $(this).val();
								if ((event.which == 46) && (text.indexOf('.') == -1)) {
								setTimeout(function() {
								if ($this.val().substring($this.val().indexOf('.')).length > 2) {
								$this.val($this.val().substring(0, $this.val().indexOf('.') + 2));
								}
								}, 1);
								}
								
								if ((text.indexOf('.') != -1) &&
								(text.substring(text.indexOf('.')).length > 2) &&
								(event.which != 0 && event.which != 8) &&
								($(this)[0].selectionStart >= text.length - 2)) {
								event.preventDefault();
								}
								});
								
								// Remove validation message on change event
								$(document).on('change','.form-control',function() {
								var current_id = $(this).attr("id");
								$("#"+current_id).removeClass("is-invalid");
								$("#err_"+current_id).html("");
								$(this).parent('td').children('.err_cls_txt').html("");
								$(this).parent('div').children('.err_cls').html("");
								
								});
								</script>
								<script>
								/***** TASK-ACTIVITY Model Related js Code Start Here ********************/
								$(document).on('click', '.taskActMdlBtn', function(){
								setTimeout(() => {
								//var slected_milestone_lbl = $(this).data('valtype');
								var slected_milestone_lbl = $(this).attr("data-valtype");
								console.log(slected_milestone_lbl);
								var milestone_project_id = $('#project_id').val();
								
								var row_uniqid = $(this).data('row_uniqid');
								var selected_tasks_activitys_ids = $('#hidden_'+row_uniqid).val();
								
								if(slected_milestone_lbl!='' && milestone_project_id!=''){
								$.ajax({
								type: "POST",
								url: "<?php echo base_url('ProjectFund/task_activity_modal'); ?>",
								data:{slected_milestone_lbl:slected_milestone_lbl,milestone_project_id:milestone_project_id,row_uniqid:row_uniqid,selected_tasks_activitys_ids:selected_tasks_activitys_ids},
								success: function(response){
								response = JSON.parse(response);
								$('#ModalTask').modal('show');
								selectedTaskArr.splice(0, selectedTaskArr.length);
								$('#task_activity_modal').html(response.html);
								//console.log(response);
								if(response.selected_project_stage_id != 0){
								changeTrack();
								}
								}
								})
								}
								}, 5)	
								
								});
								
								
								//  Populating Projects Tracks
								$(document).on("change", "#project_stage_id", function(){
								//var project_id = $('#project_id option:selected').val();
								var project_id = $('#project_id').val();
								var project_stage_id = $(this).val();
								$("#AjaxtaskList").html('');
								$.ajax({
								url: '<?php echo base_url('ProjectFund/projectTracksAjax');?>',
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
								changeTrack();
								}
								else{
								$("#track_dropdown").html(response['_html']);
								}
								}
								});
								});
								
								
								/*******  After change any stage from dropdown here ***/
								function changeTrack(e)
								{
								var page = '';
								page= '<?=@$this->input->get('page')?>';
								var project_track_id = 0;
								project_track_id = $('#project_track_id option:selected').val();
								var project_id = $('#project_id').val();
								var project_stage_id = $('#project_stage_id option:selected').val();
								var slected_milestone_type = $('#slected_milestone_type').val();
								//var csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';
								//var csrfName = $('.txt_csrfname').attr('name'); 
								//$('.txt_csrfname').val(csrfHash); // CSRF hash
								$('#ajax_view').html('');
								$.ajax(
								{
								url: '<?= base_url('ProjectFund/projectTasksAjax');?>',
								method: 'post',
								data:
								{
								project_track_id: project_track_id,
								project_id: project_id,
								project_stage_id: project_stage_id,
								slected_milestone_type: slected_milestone_type,
								page:page
								},
								success: function(response)
								{
								$("#show_msg").hide();
								$("#task_sidebar").html(response['_html']);
								// var slected_milestone_type = $('#slected_milestone_type').val();
								// if(slected_milestone_type='task'){ $('.activityCheck').show(); }else{ $('.activityCheck').hide(); }
								$(".first-active"). trigger('click');
								$("#collapse1").collapse('show');
								if($("p").hasClass('task-none')){
								$(".activity-form-next-btn").hide();
								}else{
								$(".activity-form-next-btn").show();
								}
								
								}
								});
								}
								
								
								function active_task(e,active=1)
								{
								var page = '';
								page= '<?=@$this->input->get('page')?>';
								$('.activity-form-next-btn').show();
								console.log(e,"ACTIVE CURRENT")
								var level = $(e).attr('data-subtask-count');
								var task_id = $(e).attr('data-task-id');
								var grand_parent_task_id = $(e).attr('data-grandparent-id');
								var slected_milestone_type = $('#slected_milestone_type').val();
								// alert(task_id, "OUTER")
								if(!task_id){
								// console.log($(e).find("li").length,"SS");
								if(!$(e).find("li").length){
								// alert("dd")
								task_id = $(e).find('a').attr('data-task-id');
								level = $(e).find('a').attr('data-subtask-count');
								// alert(task_id, "INNER");
								}else{
								task_id = $(e).find('li').find('a').attr('data-task-id');
								level = $(e).find('li').find('a').attr('data-subtask-count');
								// alert(task_id, "INNER");
								}
								} 
								if(active == 1){
								toggle_active_class(e);
								}
								
								if(level == 0)
								{
								// alert('if');
								// AJAX request
								$.ajax({
								url: '<?= base_url('ProjectFund/getProgressActivityListAjax');?>',
								method: 'post',
								data:
								{
								task_id: task_id,
								grand_parent_task_id: grand_parent_task_id,
								page: page,
								slected_milestone_type: slected_milestone_type,
								delete_edit_option: 'delete',
								},
								success: function(response)
								{
								$("#ajax_view").html(response['_html']);
								}
								});
								// $("#activity-form-msg").hide();
								//$("#insert_activity").show();
								$('#project_task_id').val(task_id);
								// $('#insert_activity')[0].reset();
								// $(".activity-form-next-btn").hide();
								// $('#insert_activity').trigger("reset");
								
								}else{
								$("#ajax_view").html('');
								// $("#activity-form-msg").show();
								// $(".activity-form-next-btn").show();
								}
								}
								
								function toggle_active_class(e)
								{
								$(".product-list *").removeClass('active');
								$(e).parent().addClass('active');
								$(e).parents('li.parent').addClass('active');
								
								}
								
								function changeToggle(e){
								var $this = $(e);
								if ($this.next().hasClass('show')) {
								$this.next().removeClass('show');
								$this.next().slideUp(350);
								} else {
								$this.parent().parent().find('li .inner').removeClass('show');
								$this.parent().parent().find('li .inner').slideUp(350);
								$this.next().toggleClass('show');
								$this.next().slideToggle(350);
								}
								
								}
								
								$(document).ready(function() {
								$(".product-list li").click(function () {
								$(".product-list li").removeClass("active");
								$(this).addClass("active");        
								});
								});	
								
								function uniqid(){
								//return Math.random().toString(16).slice(2)+(new Date()).getTime();
								return (new Date()).getTime();
								}
								//alert(uniqid());
								
								
								/** this event use for store slected task list here ****************************/
								var selectedTaskArr = [];
								/*
								$(document).on('change', '.taskCheck', function(e) {
								if ($(this).is(':checked')) {
								selectedTaskArr.push($(this).val());
								} else {
								selectedTaskArr.splice($.inArray($(this).val(), selectedTaskArr), 1);
								}
								
								});
								*/
								
								//  Populating Projects Tracks
								$(document).on("click", "#saveSelectedTaskActivity", function(){
								//var project_id = $('#project_id option:selected').val();
								var slected_milestone_type = $('#slected_milestone_type').val();
								var row_uniqid = $('#row_uniqid').val();
								// push all selected value
								var selectedTaskArr = [];
								/* $.each($('input.taskCheck[type="checkbox"]:checked'), function(i, v) {
								selectedTaskArr.push($(this).val());
								}); */
								
								$.each($('input.taskCheck[type="radio"]:checked'), function(i, v) {
								selectedTaskArr.push($(this).val());
								});
								
								if (selectedTaskArr.length == 0) {
								selectedTaskArr = '0';
								} else {
								selectedTaskArr = selectedTaskArr;
								}
								$("#AjaxtaskList").html('');
								$.ajax({
								url: '<?php echo base_url('ProjectFund/saveSelectedTaskActivity');?>',
								method: 'post',
								data:
								{
								slected_milestone_type: slected_milestone_type,
								selectedTaskArr: selectedTaskArr
								},
								success: function(response)
								{
								response = JSON.parse(response);
								if(response.slected_milestone_type=='task' || response.slected_milestone_type=='activity'){   
								//console.log(response.taskIdString);
								//console.log(response.taskString);
								$("#closed_mdl").trigger( "click" );
								$('#hidden_'+row_uniqid).val(response.taskIdString);
								$('#'+row_uniqid).val(response.taskString);
								$('#'+row_uniqid).prop('title', response.taskString);
								$('#ModalTask').modal('hide');
								}
								else{
								console.log('wrong response');
								//$("#track_dropdown").html(response['_html']);
								}
								}
								});
								});
								
								// $(function () {
								// $('[data-toggle="tooltip"]').tooltip({
								// trigger : 'hover'
								// });
								
								// $('[data-toggle="tooltip"]').on('click', function () {
								// $(this).tooltip('hide')
								// });
								// });
								
								</script>
								</body>
								</html>																						