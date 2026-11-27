<!doctype html>
<html lang="en">
	<head>
		<meta charset="utf-8" />
		<title>Invoice</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<?php //include 'includes/dashhead.php'; ?>
		<?php $this->load->view('common/dashhead');?>
		<link href="<?=base_url('assets/public/css/summernote-bs4.min.css');?>" rel="stylesheet" type="text/css" />
		<link href="<?=base_url('assets/public/css/fund_module.css');?>" rel="stylesheet" type="text/css" />
		<link href="<?=base_url('assets/public/css/style-new.css');?>" rel="stylesheet" type="text/css" />
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		<link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>
		<style>
			body{
			background-color: #f8f8fb !important;
			}
			.err_cls_txt{
			color:red;
			}
			hr.Projecthr {
			border: 1px solid #ff9f00;
			margin-top: -34px;
			width: 71%;
			margin-left: 98px;
			}
			.table td, .table th {
			border-top: 0px;
			}
			.form-label {
			margin-bottom: 0px !important;
			font-size: 12px;
			}
			
		/*	.dropify-wrapper {
			border: none;
		height: 37px;
		width: 213px;
		align-items: center;
		display: flex;
		padding: 0px !important;
		}
		
		.dropify-message {
		margin: 0px !important;
		left: 0px !important;
		top: 36px !important;
		width: 168px;
		margin-top: 0px;}
		
		.dropify-wrapper .dropify-message p {
		font-size: 12px;
		display: block !important;
		line-height: 17px;
		}
		
		.dropify-wrapper .dropify-message p.dropify-error {
		display: none !important;
		}
		
		.dropify-wrapper .dropify-message span.file-icon {
		display: flex;
		}
		.dropify-font-upload:before, .dropify-wrapper .dropify-message span.file-icon:before {
		content: "\f0ee";
		font-family: fontawesome;
		color: #ff9f00;
		
		}*/
			.invoiceViewPt .dropify-wrapper {
			border: none;
		height: 37px;
		width: 213px;
		align-items: center;
		display: flex;
		padding: 0px !important;
		}
		
		.invoiceViewPt .dropify-message {
		margin: 0px !important;
		left: 0px !important;
		top: 36px !important;
		width: 168px;
		margin-top: 0px;}
		
		.invoiceViewPt .dropify-wrapper .dropify-message p {
		font-size: 12px;
		display: block !important;
		line-height: 17px;
		}
		
		.invoiceViewPt .dropify-wrapper .dropify-message p.dropify-error {
		display: none !important;
		}
		
		.invoiceViewPt .dropify-wrapper .dropify-message span.file-icon {
		display: flex;
		}
		.invoiceViewPt .dropify-font-upload:before, .invoiceViewPt .dropify-wrapper .dropify-message span.file-icon:before {
		content: "\f0ee";
		font-family: fontawesome;
		color: #ff9f00;
		
		}
		table.table {
		border: 1px solid #d1d1d1;
		border-top: 0px;
		}
		textarea.form-control {
			height: auto !important;
		}
		.invoiceViewPt select {
		font-size: 12px !important;
		border: 1px solid #50a5f1 !important;
		border-radius: 5px !important;
		height: 30px;
		box-shadow: 0 3px 6px rgb(0 0 0 / 16%), 0 3px 6px rgb(0 0 0 / 23%);
		background: none !important;
		}
		.invoiceViewPt input {
		font-size: 12px !important;
		border: 1px solid #50a5f1 !important;
		border-radius: 5px !important;
		height: 30px;
		box-shadow: 0 3px 6px rgb(0 0 0 / 16%), 0 3px 6px rgb(0 0 0 / 23%);
		background: none !important;
		}
		
		.disable_cls{
		box-shadow: 0 3px 6px rgb(0 0 0 / 16%), 0 3px 6px rgb(0 0 0 / 23%);
		}
		.invoiceViewPt textarea {
		border: 1px solid #50a5f1 !important;
		border-radius: 5px !important;
		height: 30px;
		box-shadow: 0 3px 6px rgb(0 0 0 / 16%), 0 3px 6px rgb(0 0 0 / 23%);
		background: none !important;
		}
		.dropify-wrapper.disabled .dropify-message {
		
		text-decoration: none;
		}
		hr.Projecthr {
		top: 10px;
		border: 1px solid #ff9f00;
		position: absolute;
		width: 69%;
		margin-top: 0px;
		left: 16px;
		}
		p.stepper.pending_active {
			color: #fff;
			background: #ff9f00;
		}
		select#pay_release_donar_agency_id, textarea#pay_relese_remarks {
		    font-size: 12px !important;
		    box-shadow: 0 3px 5px 4px #dcdcdc !important;
		    border: 1px solid #50a5f1 !important;
		    border-radius: 5px !important;
		    color: black !important;
		}
.docUploadSection .dropify-wrapper .dropify-message p {
    line-height: 18px;
    display: block !important;
    font-size: 13px;
    margin-top: 0px;
    font-family: 'Poppins';
}

.docUploadSection .dropify-message {
    margin: 0px !important;
    left: 0px;
    position: relative;
}

.docUploadSection .docUploadSection {
    height: 45px;
}

/*.docUploadSection .dropify-wrapper {
    width: 175px !important;
    border: none;
    height: 41px;
    align-items: center;
    display: flex;
    padding: 0px !important;
    margin-top: 0px;
}*/

.docUploadSection .dropify-wrapper .dropify-message p.dropify-error {
    display: none !important;
}

.docUploadSection .dropify-message {margin: 0px !important;left: 0px !important;}

.docUploadSection .dropify-font-upload:before, .docUploadSection .dropify-wrapper .dropify-message span.file-icon:before {
    font-size: 35px;
    width: 61px;
    color: #ff9f00;
}

.docUploadSection .dropify-wrapper .dropify-message p {
    font-family: 'Poppins';
    font-size: 12px;
    display: block !important;
    line-height: 17px;
}
.docUploadSection .docUploadSection {
    height: 45px;
}

.docUploadSection .dropify-wrapper {
    height: 41px;
    width: 313px !important;
    left: -55px;
}

.docUploadSection .dropify-wrapper .dropify-message p.dropify-error {
    display: none !important;
}

.docUploadSection .dropify-message {margin: 0px !important;left: 0px !important;top: 18px !important;width: 168px;}

.docUploadSection .dropify-font-upload:before, .docUploadSection .dropify-wrapper .dropify-message span.file-icon:before {
    font-size: 35px;
    width: 61px;
    color: #ff9f00;
}

.dropify-wrapper .dropify-message span.file-icon {
    display: flex;
}
li.doc_li_cls {
    position: relative;
}

li.doc_li_cls i.fa.fa-times {
    position: absolute;
    top: -4px;
    right: 32px;
}

.doc_li_cls i.fa.fa-file-pdf-o {
    font-size: 24px;
}
.docUploadSection {
    display: flex;
    align-items: center;
}

.Upload_cloud {
    width: 65%;
}
ul#pay_release_donar_agency_doc_section {
    margin-bottom: 0px !important;
    padding-left: 0px;
}
.datepicker {
    width: 271px !important;
    left: 780px !important;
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
		<div class="container" style="min-width: 1200px;">
		<!-- start page title -->
		<div class="row ">
		<div class="col-12">
		<div class="page-title-box d-flex align-items-center justify-content-between">
		<h4 class="mb-0 font-size-18">Edit Invoice</h4>
		<div class="page-title-right">
		<ol class="breadcrumb m-0">
		<li class="breadcrumb-item"><a href="<?= base_url('ProjectInvoice')?>">Invoice Management</a></li>
		<!-- <li class="breadcrumb-item"><a href="<?= base_url('taskactivity/edittasklist/')?>">Task List</a></li> -->
		<li class="breadcrumb-item active">Edit Invoice</li>
		</ol>
		</div>
		</div>
		<hr class="Projecthr">
		</div>
		</div>
		
		<!-- end page title -->
		<div class="row">
		<div class="col-md-12">
		<div class="card invoiceViewPt">
		<form action="" class="sm_inputs" id="manageInvoiceForm" enctype="multipart/form-data">
		<div class="card-body" style="padding-top: 0px;padding-bottom: 0px;">
		
		<div class="" style="margin: 0 auto;">
		<div class="col-md-12 mb-2 row stepper-scroll">
		<div class="stepper-single-row">
		<div class="" style="display: flex;">
		<div class="flexRow1">
		<img style="" class="submitted-invoice" height="22px" src="<?php echo base_url(); ?>assets/public/images/tick-2.svg">
		<p class="stepper submitted" >Invoice Submitted</p>	
		</div>
		<div class="flexRow2">
		<p>→</p>
		</div>
		<?php 
		$allApproverStatus='';
		if(!empty($approverArr)){ $i=0; 
		foreach($approverArr as $approverVal){ $i++;
		if($approverVal->approver_status == 'approved'){ $allApproverStatus='approved';?>
		
		<div class="flexRow1">
		<img style="" class="submitted-invoice" height="22px" src="<?php echo base_url(); ?>assets/public/images/tick-2.svg">
		<p class="stepper invoice-rejected" style="">Approved at “Approver <?php echo $i; ?>”</p>
		</div>
		<div class="flexRow2">
		<p>→</p>
		</div>
		<?php }if($approverVal->approver_status == 'rejected'){ $allApproverStatus='rejected'; ?>
		<div class="flexRow1">
		<img style="" class="rejected-invoice" height="23px" src="<?php echo base_url(); ?>assets/public/images/cross-icon.png">
		<p class="stepper invoice-rejected">Rejected at “Approver <?php echo $i; ?>”</p>
		</div>
		<div class="flexRow2">
		<p>→</p>
		</div>
		<?php }if($approverVal->approver_status == 'pending'){ $allApproverStatus='pending'; ?>
		<div class="flexRow1">
		
		<p class="stepper <?php if(isset($showApproverBtnSection) && ($showApproverBtnSection=='yes') && ($approverVal->approver_id == @$this->session->userdata('cv_user_id'))){ echo 'pending_active'; }else{ echo 'pending';}?>" >Pending at “Approver <?php echo $i; ?>”</p>
		</div>
		<div class="flexRow2">
		<p>→</p>
		</div>
		
		
		<?php } } }  ?>
		
		</div>
		
		<?php
		$invoice_status = '';
		if(!empty($invoiceDetail)){ $invoice_status = $invoiceDetail->invoice_status;}
		if($allApproverStatus=='approved' && $invoice_status==6){ 
		$cls_name = 'invoice-rejected'; $release_status_lbl='Payment Released'; 
		}else if($allApproverStatus=='approved'){ 
		$cls_name = 'accepted'; $release_status_lbl='Pending Release'; if(@$is_finance_approver=='yes'){ $cls_name = 'pending_active'; } 
		}else{ $cls_name = 'accepted'; $release_status_lbl='Pending Release'; } ?>
		
		<div class="flexRow1">
			<?php if($allApproverStatus=='approved' && $invoice_status==6){  ?>	
		<img style="" class="submitted-invoice" height="22px" src="<?php echo base_url(); ?>assets/public/images/tick-2.svg">		
		<?php } ?>
		<p class="stepper <?php echo $cls_name;?>"><?php echo $release_status_lbl; ?></p>
		</div>
		<!--
		<div class="col-lg-1 pt-1 pl-4" style="font-size: 35px;">
		<p>→</p>
		</div>
		<div class="col-lg-1 mt-2 pt-1">
		<p class="stepper accepted">Payment Released</p>
		</div>	
		-->
		</div>
		</div>
		</div>
		<input type="hidden" name="project_task_activity_id" value="209">
		<div class="outer p-3" style="padding-bottom: 0px !important;">
		<div class="row">
		<div class="col-md-6 mb-3">
		<div class="row" style="align-items: center;">
		<div class="col-lg-3">
		<label for="Reference Id" class="form-label" >Reference Id</label>					
		</div>
		
		<div class="col-lg-8">
		<div class="row">
		<input id="edit_id" name="edit_id" type="hidden" class="form-control" value="<?php if(!empty($invoiceDetail)){ echo $invoiceDetail->invoice_id;}?>"  readonly>
		<input id="cv_user_id" name="cv_user_id" type="hidden" class="form-control" value="<?php  echo @$this->session->userdata('cv_user_id');?>"  readonly>
		<input id="activity_ref_id" name="activity_ref_id" type="text" class="form-control disable_cls" value="<?php if(isset($reference_id)){ echo $reference_id; }?>" onkeyup="leftTrim(this)" placeholder="Reference Id" disabled readonly>
		<span id="error_activity_ref_id" class="text-danger"></span>
		</div>
		</div>
		</div>										
		</div>
		
		<div class="col-md-6 mb-3">
		<div class="row" style="align-items: center;">
		<div class="col-lg-3">
		<label for="taskname" class="form-label" >Invoice Date</label>					
		</div>
		
		<div class="col-lg-8">
		<div class="row" data-provide="datepicker">
		<input type="text" class="form-control taskStartDate1" id="invoice_date" name="invoice_date" value="<?php if(!empty($invoiceDetail)){ echo date('d-m-Y', strtotime($invoiceDetail->invoice_date));}else{ echo date('d-m-Y'); } ?>" disabled readonly="">													
		<span id="err_invoice_date" class="text-danger"></span>
		</div>
		</div>
		</div>												
		</div>
		
		<div class="col-md-6 mb-3">
		<div class="row" style="align-items: center;">
		<div class="col-lg-3">
		<label for="taskname" class="form-label">Select Suvidha Centre</label>					
		</div>
		<div class="col-lg-8">
		<div class="row">
		<select class="activity_critical form-control" name="project_id" id="project_id" disabled>
		<option value="" selected=""> --select-- </option>
		<?php if($user_projects){
		foreach($user_projects as $proVal){ ?>
		<option value="<?php echo $proVal->project_id; ?>" <?php if(!empty($invoiceDetail) && $invoiceDetail->project_id==$proVal->project_id){ echo 'selected'; }?>> <?php echo $proVal->project_title; ?></option>
		<?php } }?>	
		</select>
		<span id="err_project_id" class="text-danger"></span>
		</div>
		</div>
		
		</div>												
		</div>
		
		
		<div class="col-md-6 mb-3">
		<div class="row" style="align-items: center;">
		<div class="col-lg-3">
		<label for="taskname" class="form-label">Suvidha Centre Cost</label>					
		</div>
		<div class="activity_status">
		</div>
		<div class="col-lg-8">
		<div class="row">
		<input id="project_cost" name="project_cost" type="text" class="form-control" value="<?php if(!empty($invoiceDetail)){ echo $invoiceDetail->project_cost;}?>" disabled readonly>
		</div>
		</div>
		</div>												
		</div>
		<div class="col-md-12">
		<div id="milestone_based_add_row">
		<?php 
		if(!empty($milestoneWiseInvoiceData)){ $i=0; ?>
		<div>
		<table class="table">
		<thead class="thead-dark text-center">
		<tr>
		<th scope="col" style="width: 5%;">S.No.</th>
		<th scope="col" style="text-align: left;width: 16%;">Select Payment Milestone</th>
		<th style="width: 16%;text-align: left;" scope="col">Milestone Payable Amount</th>
		<th style="width: 16%;text-align: left;">Net Cost</th>
		<th style="width: 16%;text-align: left;">Taxes</th>
		<th style="width: 8%;text-align: left;"></th>
		</tr>
		</thead>
		
		<tbody style=" margin-top: 8px;margin-bottom: 12px;">	
		<?php foreach($milestoneWiseInvoiceData as $milestoneInvoiceVal){ $i++; ?>
		
		<tr class="milestone_based_cls" id="milestone_based_tbl">
		<td style="width: 6%; vertical-align: middle !important; text-align: center;"><span class="mile_based_sr"><?php echo $i;?> </span><label for="taskname" class="form-label"></label>
		</td>
		<td style="width: 21.5%;">
		<select class="activity_critical form-control" name="fund_milestone_id[]" id="fund_milestone_id" disabled>
		<?php $maxSelectPaymentMilestoneRows=1;
		if(!empty($proMilestoneData)){ 
		foreach($proMilestoneData as $mileVal){ $maxSelectPaymentMilestoneRows=$maxSelectPaymentMilestoneRows+1; ?>
		<option value="<?php echo $mileVal->fund_milestone_id; ?>" <?php if($milestoneInvoiceVal->fund_milestone_id==$mileVal->fund_milestone_id){ echo 'selected'; }?>><?php echo $mileVal->milestone_name; ?></option>
		<?php }
		}else{   ?>
		<option value=""> --select--</option>
		<?php }?>
		</select>
		<span id="err_fund_milestone_id" class="text-danger"></span>
		</td>
		<td style="width: 20.9%;padding-left: 0px !important;">
		<input type="hidden" id="milestone_per" name="milestone_per[]" value="<?php if(!empty($invoiceDetail)){ echo @$invoiceDetail->milestone_per; }?>">
		<input id="milestone_payable_amount" name="milestone_payable_amount[]" type="text" class="form-control" value="<?php echo $milestoneInvoiceVal->milestone_payable_amount; ?>" disabled>
		<span id="err_milestone_payable_amount" class="text-danger"> </span>
		</td>
		<td style="width: 20.9%;padding-left: 0px !important;">
		<input onkeypress="onlynumeric(event)" id="net_amount" name="net_amount[]" type="text" class="form-control net_amount" value="<?php echo $milestoneInvoiceVal->net_amount; ?>" min="" disabled>
		<span id="err_net_amount" class="text-danger"></span>
		</td>
		<td style="width: 20.9%;padding-left: 0px !important;">
		<input onkeypress="onlynumeric(event)" id="tax_amount" name="tax_amount[]" type="text" class="form-control tax_amount" value="<?php echo $milestoneInvoiceVal->tax_amount; ?>" min="" disabled>
		<span id="err_tax_amount" class="text-danger"></span>
		</td>
		<td style="">
		<!--
		<div class="flexRow">
		<div class="input-field add_sec_txt_tool mile_based_add">
		<span class="tooltips_hover relative" id="" style="display:<?php if(count($milestoneWiseInvoiceData)==$i){echo 'block';}else{ echo 'none'; } ?>">
		<i class="fa fa-plus-circle" style="color: #28a319;" aria-hidden="true"></i>
		<div class="tooltiptext">Add Milestone Payable Amount</div>
		</span>
		</div>
		<div class="input-field add_sec_txt_tool mile_based_remove">
		<span class=" tooltips_hover relative" style="display:<?php //if(count($milestoneWiseInvoiceData)!=$i){echo 'block';}else{ echo 'none'; } ?>">
		<i class="fas fa-trash-alt" style="color:red;"></i> 
		<div class="tooltiptext">Delete Milestone Payable Amount</div>
		</span>
		</div>
		</div> -->
		</td>
		</tr>
		<?php }  ?>
		</tbody>
		</table>
		</div>
		<?php } ?>
		
		
		</div>
		
		</div>
		
		
		<div class="row" style="width: 100%;justify-content: space-between;margin: 0px;">
		<div class="col-md-4 mb-4">
		<div class="row" style="align-items: center;">
		<div class="col-lg-4">
		<label for="taskname" class="form-label">Total Net Cost</label>					
		</div>
		<div class="col-lg-8">
		<div class="row">
		<input onkeypress="onlynumeric(event)" id="net_amount" name="net_amount" type="text" class="form-control" value="<?php if(!empty($invoiceDetail)){ echo @$invoiceDetail->total_net_amount;}?>" min="" disabled>
		<span id="err_net_amount" class="text-danger"></span>
		</div>
		</div>
		</div>												
		</div>
		
		<div class="col-md-3 mb-4">
		<div class="row" style="align-items: center;">
		<div class="col-lg-3">
		<label for="taskname" class="form-label">Taxes</label>					
		</div>
		<div class="activity_status"></div>
		
		<div class="col-lg-9">
		<div class="row">
		<input onkeypress="onlynumeric(event)" id="taxes" name="taxes" type="text" class="form-control" value="<?php if(!empty($invoiceDetail)){ echo $invoiceDetail->taxes;}?>" disabled>
		<span id="err_taxes" class="text-danger"></span>
		</div>
		</div>
		</div>												
		</div>
		<div class="col-md-4 mb-4 invoice-amount">
		<div class="row" style="align-items: center;">
		<div class="col-lg-4">
		<label for="taskname" class="form-label">Invoice Amount</label>					
		</div>
		<div class="activity_status">
		</div>
		
		<div class="col-lg-8">
		<div class="row">
		<input id="total_amount" name="total_amount" type="text" class="form-control" value="<?php if(!empty($invoiceDetail)){ echo $invoiceDetail->total_amount;}?>" readonly disabled>
		<span id="err_total_amount" class="text-danger"></span>
		</div>
		</div>
		</div>												
		</div>
		<div class="col-md-3 mb-4">
		<div class="row">
		<div class="col-lg-5">
		<label for="taskname" class="form-label">Upload Invoice</label>					
		</div>
		<div class="activity_status">
		</div>
		<div class="col-lg-6">
		<div class="row">
		<input class="img-input dropify" type="file" data="" id="invoice_document" name="invoice_document" data-currentelm="1" disabled>
		<label class="action_btn" style="cursor: pointer;" id="download_invoice">
		<input  type="hidden" id="invoice_doc" name="invoice_doc" value="<?php if(!empty($invoiceDetail)){ echo $invoiceDetail->invoice_doc;}?>">
		<?php if(!empty($invoiceDetail) && $invoiceDetail->invoice_doc!=''){ ?>
		<a href="<?php echo $invoiceDetail->invoice_doc; ?>" download><i class="fa fa-download"></i> Download </a>
		<?php } ?>
		</label>
		<span id="err_invoice_doc" class="text-danger"></span>
		</div>
		</div>
		</div>												
		</div>
		<div class="col-md-8 mb-4">
		<div class="row">
		<div class="col-lg-2" style="padding-right: 0px;">
		<label for="taskname" class="form-label">Comments</label>					
		</div>
		<div class="activity_status">
		
		</div>
		<div class="col-lg-10">
		<div class="row">
		<textarea id="invoice_desc" name="invoice_desc" type="text" class="form-control" disabled><?php if(!empty($invoiceDetail)){ echo $invoiceDetail->invoice_desc;}?></textarea>
		<span id="err_invoice_desc" class="text-danger"></span>
		</div>
		</div>
		</div>												
		</div>
		</div>
		
		
		
		
		
		
		
		
		<?php 
		if(isset($showApproverBtnSection) && $showApproverBtnSection=='yes'){ ?>
		<div class="col-lg-12 text-center" style="border-top: 1px solid #d2d2d2;" id="approver_action_btn">
		<ul class="list-inline mt-3">
		<li class="list-inline-item">
		<a href="javascript:;"><input class="btn btn-primary updateActivity" data-toggle="modal" data-target="#ModalWithdraw" name="reject_invoice" id="reject_invoice" type="button" value="Return to User" style="background: red !important; border: none;"></a>
		</li>
		<button class="btn btn-primary updateActivity" name="approve_invoice" id="approve_invoice" type="button" style="background: #51c851;border: none;">Approve Invoice </button></ul>
		</div>
		<?php } ?>
		
		</div>
		</div>
		</div>
		</form>
		</div>
		</div>
		
		
		<!---  Iram's Code  ---> 
		<?php 
		$invoiceStatus='';
		if(!empty($invoiceDetail)){ $invoice_id = $invoiceDetail->invoice_id; 
		$invoiceStatus = $this->CommonMdl->checkInvoiceStatus($invoice_id);
		}	
		if($invoiceStatus=='approved' && @$is_finance_approver=='yes'){
		?>	
		<div class="col-lg-12 text-center border-top">
		<h6 class="mt-3 text-left"><b>Payment Release Information</b></h6>
		</div>
		<div class="card">
		<div class="card-body">
		
		<div class="col-lg-12 text-center">
		<div class="pt-3 manageDownOne">
		<form action="" class="sm_inputs" id="paymentReleaseForm" enctype="multipart/form-data">
		<div class="row">
		<div class="col-md-6 mb-4 p-0">
		<div class="row">
		<div class="col-lg-3 ml-5">
		<label for="Reference Id" class="form-label mt-2">Transaction No.</label>                   
		</div>
		<div class="col-lg-7">
		<div class="row">
		<input id="invoice_edit_id" name="invoice_edit_id" type="hidden" class="form-control" value="<?php if(!empty($invoiceDetail)){ echo $invoiceDetail->invoice_id;}?>"  readonly>
		<input id="transaction_no" name="transaction_no" type="text" class="form-control " value="<?php if(!empty($invoiceDetail)){ echo $invoiceDetail->transaction_no; }?>" placeholder="Transaction Number" >
		<span id="err_transaction_no" class="err_cls_txt text-danger"></span>
		</div>
		</div>
		</div>
		</div>
		<div class="col-md-6 mb-4 p-0">
		<div class="row">
		<div class="col-lg-3">
		<label for="taskname" class="form-label" style="text-align: left;">Payment Release Date</label>                   
		</div>
		<div class="col-lg-8">
		<div class="row input-daterange input-group" data-provide="datepicker" style="width: 366px;">
		<input type="text" class="form-control release_date" id="release_date" name="release_date" value="<?php if(!empty($invoiceDetail) && $invoiceDetail->release_date !=''){ echo date('d-m-Y', strtotime($invoiceDetail->release_date));} ?>" readonly="">                                                    
		<span id="err_release_date" class="err_cls_txt text-danger"></span>
		</div>
		</div>
		</div>
		</div>
		<input type="hidden" id="projectDonorAgencyCount" value="<?php if(!empty($projectDonorAgency)){ echo count($projectDonorAgency); }else{ echo 0; } ?>">
		
		<table class=" row table col-md-12 text-center" style="text-align: center;display: table;margin: 0 auto;">
		<thead class="thead-dark text-center col-md-12">
		<tr>
		<th scope="col" width="4%">S.No.</th>
		<th scope="col" width="28%" class="text-left">Fund Head</th>
		<th scope="col" width="27%" class="text-left">Net Amount Released</th>
		<th scope="col" width="15%" class="text-left">TDS Amount</th>
		<th scope="col" width="8%">Action</th>
		</tr>
		</thead>
		<tbody id="donor_payment_tbl">
		<?php 
		if(!empty($projectDonorAgencyByPayRelese) && !empty($projectDonorAgency)){ $i=0; 
		foreach($projectDonorAgencyByPayRelese as $paymentReleseVal){ $i++; ?>
		<tr class="other_milestone">
		<th width="5%" scope="col" class="donar_sr"><?php echo $i; ?></th>
		<td width="34%" scope="col">
		<select class="activity_critical form-control pay_release_donar_agency_id" name="pay_release_donar_agency_id[]" id="pay_release_donar_agency_id">
		<option value="" selected=""> --select-- </option>
		<?php if(!empty($projectDonorAgency)){ 
		foreach($projectDonorAgency as $PDAVal){ ?>
		<option value="<?php echo $PDAVal->agency_id; ?>" <?php if($PDAVal->agency_id==$paymentReleseVal->donar_agency_mapping_id){ echo 'selected'; }?>><?php echo $PDAVal->agency_name; ?></option>
		<?php } } ?>
		</select>
		<div class="err_cls_txt err_pay_release_donar_agency_id" id="err_pay_release_donar_agency_id"></div>
		</td>
		<td width="33%" scope="col">
		<input type="text" name="pay_release_donar_agency_amount[]" value="<?php echo $paymentReleseVal->release_amount ?>" id="pay_release_donar_agency_amount" onkeypress="onlynumeric(event)" class="form-control pay_release_donar_agency_amount">
		<div class="err_cls_txt" id="err_pay_release_donar_agency_amount"></div>
		</td>
		<td width="20%" scope="col">
		<input type="text" name="pay_relese_tds_amount[]" value="<?php echo $paymentReleseVal->release_tds_amount ?>" id="pay_relese_tds_amount" class="form-control pay_tds_amount">
		<div class="err_cls_txt" id="err_pay_relese_tds_amount"></div>
		</td>
		<td width="6%"  scope="col" class="treeview__level-btns sub_task_floors">
		<div class="btn btn-default btn-sm tool_tip_hov add_donor_pay" style="display:<?php //if(count($projectDonorAgencyByPayRelese)==$i){echo 'block';}else{ echo 'none'; } ?>">
		<span class="fa fa-plus">
		<div class="Delete_txt_tool2" style="right: 29px!important;top: 0px!important;left:0px !important;">
		<div class="tooltips_hover">
		<div class="tooltiptext" style="border-radius: 4px; width: 85px;  top: 22px; left: 0!important; font-size: 12px; background: #000; padding: 5px;">Add </div>
		</div>
		</div>
		</span>
		</div>
		
		<div class="btn btn-default btn-sm tool_tip_hov remove_donor_pay" style="display:<?php //if(count($projectDonorAgencyByPayRelese)>1){echo 'inline-block';}else{ echo 'none'; } ?>">
		<span class="fa fa-trash text-danger">
		<div class="Delete_txt_tool2" style="right: 29px!important;top: 0px!important;left:0px !important;">
		<div class="tooltips_hover">
		<div class="tooltiptext" style="border-radius: 4px; width: 95px; top: 22px; left: 0!important; font-size: 12px; padding: 5px; background: #000;">Delete </div>
		</div>
		</div>
		</span>
		</span>
		</div>
		
		</td>
		</tr>
		<?php }  
		}else{ ?>
		<tr class="other_milestone">
		<th width="5%" scope="col" class="donar_sr">1</th>
		<td width="34%" scope="col">
		<select class="activity_critical form-control pay_release_donar_agency_id" name="pay_release_donar_agency_id[]" id="pay_release_donar_agency_id">
		<option value="" selected=""> --select-- </option>
		<?php if(!empty($projectDonorAgency)){ 
		foreach($projectDonorAgency as $PDAVal){ ?>
		<option value="<?php echo $PDAVal->agency_id; ?>"><?php echo $PDAVal->agency_name; ?></option>
		<?php } } ?>
		</select>
		<div class="err_cls_txt err_pay_release_donar_agency_id" id="err_pay_release_donar_agency_id"></div>
		</td>
		<td width="33%" scope="col">
		<input type="text" name="pay_release_donar_agency_amount[]" value="" id="pay_release_donar_agency_amount" onkeypress="onlynumeric(event)" class="form-control pay_release_donar_agency_amount">
		<div class="err_cls_txt" id="err_pay_release_donar_agency_amount"></div>
		</td>
		<td width="20%" scope="col">
		<input type="text" name="pay_relese_tds_amount[]" value="" id="pay_relese_tds_amount" class="form-control pay_tds_amount">
		<div class="err_cls_txt" id="err_pay_relese_tds_amount"></div>
		</td>
		<td width="6%"  scope="col" class="treeview__level-btns sub_task_floors mt-3">
		<div class="btn btn-default btn-sm tool_tip_hov add_donor_pay" style="display:<?php //if(count($projectDonorAgencyByPayRelese)==$i){echo 'block';}else{ echo 'none'; } ?>">
		<span class="fa fa-plus">
		<div class="Delete_txt_tool2" style="right: 29px!important;top: 0px!important;left:0px !important;">
		<div class="tooltips_hover">
		<div class="tooltiptext" style="border-radius: 4px; width: 85px;  top: 22px; left: 0!important; font-size: 12px; background: #000; padding: 5px;">Add </div>
		</div>
		</div>
		</span>
		</div>
		
		<div class="btn btn-default btn-sm tool_tip_hov remove_donor_pay" style="display:none;<?php //if(count($projectDonorAgencyByPayRelese)>1){echo 'inline-block';}else{ echo 'none'; } ?>">
		<span class="fa fa-trash text-danger">
		<div class="Delete_txt_tool2" style="right: 29px!important;top: 0px!important;left:0px !important;">
		<div class="tooltips_hover">
		<div class="tooltiptext" style="border-radius: 4px; width: 95px; top: 22px; left: 0!important; font-size: 12px; padding: 5px; background: #000;">Delete </div>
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
		
		<div class="col-lg-12 text-center border-top mt-3">
		<div class="row mt-3 text-left ml-4">
		<div class="col-lg-4 d-flex">
		<div class="col-lg-6">
		<label for="taskname" class="form-label mt-2">Total Payment Released</label>                 
		</div>
		<div class="col-lg-6">
		<div class="row">
		<input name="total_release_amount" id="total_release_amount" type="text" onkeypress="onlynumeric(event)" class="form-control" value="<?php if(!empty($invoiceDetail)){ echo $invoiceDetail->total_release_amount;}?>" min="" readonly>
		<span id="err_total_release_amount" class="text-danger"></span>
		</div>
		</div>
		</div>
		<div class="col-lg-4 d-flex">
		<div class="col-lg-6">
		<label for="taskname" class="form-label mt-2">TDS Amount Total</label>                 
		</div>
		<div class="col-lg-6">
		<div class="row">
		<input name="total_release_tds_amount" id="total_release_tds_amount" type="text" class="form-control" value="<?php if(!empty($invoiceDetail)){ echo $invoiceDetail->total_release_tds_amount; }?>" min="" readonly>
		<span id="err_total_release_tds_amount" class="text-danger"></span>
		</div>
		
		</div>
		</div>
		<div class="col-lg-4 d-flex">
		<div class="col-lg-7">
		<label for="taskname" class="form-label mt-2">Penalty Deducted if applicable</label>                 
		</div>
		<div class="col-lg-5">
		<div class="row">
		<input name="relese_penalty_amount" id="relese_penalty_amount" type="text" class="form-control" value="<?php if(!empty($invoiceDetail)){ echo $invoiceDetail->relese_penalty_amount; }?>" min="">
		<span id="err_relese_penalty_amount" class="text-danger"></span>
		</div>
		</div>
		</div>
		</div>
		<div class="row mt-3 text-left ml-4">
		
		<div class="col-lg-6 d-flex">
		<div class="col-lg-2">
		<label for="taskname" class="form-label mt-2">Remarks</label>                 
		</div>
		<div class="col-lg-10">
		<div class="row">
		<textarea name="pay_relese_remarks" id="pay_relese_remarks" class="form-control"> <?php if(!empty($invoiceDetail)){ echo $invoiceDetail->pay_relese_remarks; }?></textarea>
		<span id="err_pay_relese_remarks" class="text-danger"></span>
		</div>
		</div>
		</div>
		<div class="col-lg-6 d-flex">
		<div class="col-lg-3 text-nowrap">
		<label for="taskname" class="form-label mt-2">Document Upload</label>                 
		</div>
		<div class="col-lg-9">
		<div class="">
		
		
		<div class="mt-1 docUploadSection">
		<div class=" Upload_cloud" id="divPropertyDoc">
		<input type="file" id="pay_release_donar_agency_doc" accept=".doc,.docx,.pdf" class="dropify ml-5">
		</div>  
		<div class="rightDataDms col-lg-9">
		<div class="row" id="scroll_section_images">
		<div id="div1">
		<ul class="d-flex" id="pay_release_donar_agency_doc_section">
		<?php if(!empty($invoiceReleseDocList)){
		foreach($invoiceReleseDocList as $docVal){ ?>
		<li class="doc_li_cls">
		<?php 
		$ext = explode('.',$docVal->doc_name);
		if($ext[1]=='pdf' || $ext[1]=='PDF'){?>
		<a href="<?=base_url()."".$docVal->doc_name?>" target="_blank"><i class="fa fa-file-pdf-o" aria-hidden="true"></i>doc</a><i class="fa fa-times" aria-hidden="true" id="pay_release_doc_remove"></i>
		<?php }else{?>
		<a href="<?=base_url()."".$docVal->doc_name?>" target="_blank"><i class="fa fa-file-word mr-3" aria-hidden="true"></i>doc</a><i class="fa fa-times" aria-hidden="true" id="pay_release_doc_remove"></i>
		<?php }  ?>
		<input type="hidden" value="<?php echo $docVal->doc_name; ?>" id="pay_release_donar_agency_document" name="pay_release_donar_agency_document[]">
		</li>
		<?php } } ?>
		</ul>
		</div>
		
		</div>
		</div>
		</div>
		<div class="err_cls_txt" id="err_pay_release_donar_agency_document"></div>
		</div>
		</div>
		</div>
		</div>
		</div>
		</div>
		<hr>
		<span id="err_comman_msg" class="text-danger"> </span>
		<ul class="list-inline mt-3">
		
		<?php if(!empty($invoiceDetail) && $invoiceDetail->invoice_status!=6){ ?>
		<li class="list-inline-item">
		<img id="loader_icon" src="<?php echo base_url();?>/assets/public/loading_icon.gif" class="menu-icon" style="display: none;">
		<button class="btn btn-primary" type="button" id="paymentReleaseBtn" value="Save Invoice as Draft">Submit payment release information</button>
		</li>
		<?php } ?>
		</ul>
		</form>
		</div>
		</div>
		</div>
		</div>
		
		<?php  } ?>	
		<!---  Iram's Code  --->  
		
		
		
		
		
		<!-- Model Return invoice by appreover start ------------------------->	
		<div class="modal fade" id="ModalWithdraw" tabindex="-1" aria-labelledby="ModalWithdrawLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg modal-dialog-centered">
		<div class="modal-content">
		<form name="return_invoice_form" id="return_invoice_form">
		<div class="modal-header bg-white">
		<div class="row col-md-12">
		<div class="col-md-11 col-lg-11">
		<h6 class="modal-title">Return Invoice “<?php if(isset($reference_id)){ echo $reference_id; }?>” to User</h6>
		</div>
		<div class="col-md-1 col-lg-1">
		<button type="button" class="close text-right" data-dismiss="modal" >×</button>
		</div>
		</div>
		</div>
		<div class="modal-body text-center" >
		<div class="col-md-12 mb-1 row">
		
		<div class="col-lg-12 row mt-4 text-left mb-2">
		<h6 class="mr-4">Request Additional Information</h6>
		</div>
		<div class="col-lg-12" id="payment_milestones_tbl">
		<div class="col-lg-12 row mt-1 text-left mb-2 other_milestone">
		<h6 class="mr-4 mt-2 other_mile_sr">1.</h6>
		<select class="col-lg-5 activity_critical form-control mr-1" name="return_type[]" id="return_type">
		<option value="1">Comment/Clarification</option>
		<option value="2">Document</option>
		<option value="3">Comment/Clarification, Document, Both</option>
		</select>
		<div class="col-lg-5 ml-2">
		<input type="text" id="return_description" name="return_description[]" placeholder="Enter the comment/clarification (or) name of the document (or) both" class="form-control">
		<span class="error_cls" id="err_return_description"></span>
		</div>
		<div class="btn btn-default btn-sm level-add mile_add" data-toggle="tooltip" title="" data-original-title="Add Row"><span class="fa fa-plus" style="padding: 3px;border: 1px solid #d2d2d2;border-style: double;"></span></div> 
		<div class="btn btn-default btn-sm level-remove mile_remove" data-toggle="tooltip" title="" data-original-title="Delete Row" style="display:none"><span class="fa fa-trash text-danger"></span></div>  
		</div>
		
		</div>
		</div>
		</div>
		<div class="col-lg-12 text-center">
		<ul class="list-inline">
		<li class="list-inline-item">
		<button class="btn btn-primary updateActivity" name="cancle_model" id="cancle_model" type="button" value="Cancel">Cancel </button></li>
		<button class="btn btn-primary updateActivity"  name="return_to_user" id="return_to_user" type="button" value="Return to User" style="border: none; background: red;">Return to User</button>
		</ul>
		</div>
		</form>
		</div>
		</div>
		</div>
		<!-- Model Return invoice by appreover End ------------------------->	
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
		
		<div class="slidebox">
		<div class="" >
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
		
		<?php if($progress->message != '' && $progress->message != null){
		$seprater = '';
		
		echo "User has ".$progress->message;
		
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
		$(document).on('click','#approve_invoice',function() {
		var invoice_id = $('#edit_id').val();
		var cv_user_id = $('#cv_user_id').val();
		swal({
		title: 'Are you sure you want to approve?',
		text: "",
		type: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#51c851',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Ok'
		}).then((result) => {
		if (result.value) {
		$.ajax({
		url: '<?=base_url('ProjectInvoice/approveInvoice');?>',
		type: 'POST',
		data: {invoice_id:invoice_id, cv_user_id:cv_user_id},
		success: function (response) {
		var res = JSON.parse(response);
		if(res.status==1){
		swal('', 'Invoice approved successfully', 'success')
		$('#approver_action_btn').hide();
		}else{
		swal("",res.message);
		}
		}
		});
		}
		})
		});
		
		
		/** Add Remove return invoice html here **/
		var payment_milestones_tbl = '<div class="col-lg-12 row mt-1 text-left mb-2 other_milestone"><h6 class="mr-4 mt-2 other_mile_sr">1.</h6><select class="col-lg-5 activity_critical form-control mr-1" name="return_type[]" id="return_type"><option value="1">Comment/Clarification</option><option value="2">Document</option><option value="3">Comment/Clarification, Document, Both</option></select><div class="col-lg-5 ml-2"><input type="text" id="return_description" name="return_description[]" placeholder="Enter the comment/clarification (or) name of the document (or) both" class="form-control"><span class="error_cls" id="err_return_description"></span></div><div class="btn btn-default btn-sm level-add mile_add" data-toggle="tooltip" title="" data-original-title="Add Row"><span class="fa fa-plus" style="padding: 3px;border: 1px solid #d2d2d2;border-style: double;"></span></div> <div class="btn btn-default btn-sm level-remove mile_remove" data-toggle="tooltip" title="" data-original-title="Delete Row" style="display:none"><span class="fa fa-trash text-danger"></span></div>  </div>';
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
		
		
		// Save Button Action 
		$('#return_to_user').click(function(){
		var invoice_id = $('#edit_id').val();
		var project_id = $('#project_id').val();
		var formData=new FormData($('#return_invoice_form')[0]);
		formData.append('invoice_id', invoice_id);
		formData.append('project_id', project_id);
		var is_form_valid = checkValidationReturnInvoice();
		if(is_form_valid)
		{                                                    
		//$("#loader_icon").show();
		//$("#saveFund").hide();
		//return false;
		$.ajax({
		type: "POST",
		url: "<?php echo base_url('ProjectInvoice/returnInvoice'); ?>",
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
		title : 'Invoice return successfully!',
		html : '',
		type: 'success'
		}).then((result) => {
		if (result.value) {
		window.location.href = "<?php echo base_url('ProjectInvoice'); ?>";
		}
		})
		}
		//$("#loader_icon").hide();
		//$("#saveFund").show();
		}
		});
		}
		});
		
	function checkValidationReturnInvoice(){
		var is_form_valid = true;
		var return_type = $('input[name="return_type[]"]');
		var return_description = $('input[name="return_description[]"]');
		$.each(return_description,function(i,v){
			if($(return_description).eq(i).val()==''){
				$(return_description).eq(i).focus();
				$(return_description).eq(i).parents('.level-box').slideDown();
				$(return_description).eq(i).parent().find('#err_return_description').text('Please enter description');
				is_form_valid = false;
				return false;
				}else{
				$(return_description).eq(i).parent().find('#err_return_description').text('');
			}
		});
		return is_form_valid;
	}
		
		$('#cancle_model').click(function(){
		$('#ModalWithdraw').modal('toggle');
		});
		/** Get project milestone here ******************/	
		$(document).on('change','#project_id',function() {
		var project_id = $(this).val();
		//if(project_id){
		$.ajax({
		type: "POST",
		url: "<?php echo base_url('ProjectInvoice/pro_milestone_ajax'); ?>",
		data:{project_id:project_id},
		success: function(response){
		response = JSON.parse(response);
		$('#fund_milestone_id').html(response.proMilestoneList);
		$('#project_cost').val(response.pro_cost_allocated);
		$('#milestone_per').val('');
		$('#milestone_payable_amount').val('');
		}
		})
		//}	
		
		});
		
		/** Get milestone percentag ammount ******************/	
		$(document).on('change','#fund_milestone_id',function() {
		var fund_milestone_id = $(this).val();
		var project_cost = $('#project_cost').val();
		if(fund_milestone_id){
		$.ajax({
		type: "POST",
		url: "<?php echo base_url('ProjectInvoice/pro_milestone_cost_ajax'); ?>",
		data:{fund_milestone_id:fund_milestone_id,project_cost:project_cost},
		success: function(response){
		response = JSON.parse(response);
		$('#milestone_per').val(response.milestone_per);
		$('#milestone_payable_amount').val(response.milestone_payable_amount);
		}
		})
		}	
		
		});
		
		$(document).on('change','#net_amount, #other_amount, #taxes',function() {
		var net_amount = parseFloat($('#net_amount').val());
		var other_amount = parseFloat($('#other_amount').val());
		var taxes = parseFloat($('#taxes').val());
		var total_amount=0;
		if(net_amount>0){ total_amount=total_amount+net_amount; }
		if(other_amount>0){ total_amount=total_amount+other_amount; }
		if(taxes>0){ total_amount=total_amount+taxes; }
		$('#total_amount').val(total_amount);
		});
		
		/** Upload Invoice document here**/	
		$(document).on('change','#invoice_document',function() {
		var elements = $(this);
		var invoice_document = $(this).val().split('.').pop().toLowerCase();
		//console.log(tender_document);
		if($.inArray(invoice_document, ['PDF','pdf','DOC','doxs','docx','doc']) == -1 && $('#invoice_document').val()!='') {
		swal('', 'Only a PDF or Doc file can be uploaded', 'error');
		return false;
		}else if($(this)[0].files[0].size > 5000000){
		swal('', 'Please attach document less then 5MB', 'error');
		return false;
		}else{
		var formData = new FormData();
		var files = $(this)[0].files;
		for (var i = 0; i < files.length; i++) {
		formData.append('file[]', files[i]);
		}
		formData.append('document_type',invoice_document);
		$.ajax({
		type: "POST",
		url: "<?php echo base_url('ProjectInvoice/uploadInvoiceDoc'); ?>",
		data: formData,
		mimeType: "multipart/form-data",
		contentType: false,
		cache: false,
		processData: false,
		success: function(response)
		{
		$('#download_invoice').html(response);
		$('#err_invoice_doc').text('');
		}
		})
		}
		});	
		
		
		// Save Button Action 
		$(document).on("click", ".saveInvoice", function(){
		var formData=new FormData($('#manageInvoiceForm')[0]);
		var save_status = $(this).data('save_status');
		formData.append('invoice_status', save_status);
		//alert(save_status);
		var is_form_valid = checkValidation();
		if(is_form_valid)
		{                                                    
		//$("#loader_icon").show();
		//$("#saveFund").hide();
		//return false;
		$.ajax({
		type: "POST",
		url: "<?php echo base_url('ProjectInvoice/returnInvoice'); ?>",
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
		title : response.msg,
		html : '',
		type: 'success'
		}).then((result) => {
		if (result.value) {
		window.location.href = "<?php echo base_url('ProjectInvoice'); ?>";
		}
		})
		}
		$("#loader_icon").hide();
		$("#saveFund").show();
		}
		});
		}
		});
		// Remove validation message on change event
		$(document).on('change','.form-control',function() {
		var current_id = $(this).attr("id");
		$("#"+current_id).removeClass("is-invalid");
		$("#err_"+current_id).html("");
		//$(this).parent('td').children('.err_cls_txt').html("");
		});
		$(document).on('click', '.toogleFloors', function(e){
		var closest = $(this).parent('.sub_task_floors').next().slideToggle();
		console.log(closest);
		})
		
		//-----------------------------------------------------------------------------
		/** Upload donor agency document here *************************************/	
		$(document).on('change','#pay_release_donar_agency_doc',function() {
		var elements = $(this);
		var pay_release_donar_agency_doc = $(this).val().split('.').pop().toLowerCase();
		//console.log(tender_document);
		if($.inArray(pay_release_donar_agency_doc, ['PDF','pdf','DOC','doxs','docx','doc']) == -1 && $('#pay_release_donar_agency_doc').val()!='') {
		swal('', 'Only pdf,DOC supported', 'error');
		$(this).parent().find('.dropify-clear').trigger('click');
		return false;
		}else if($(this)[0].files[0].size > 3000000){
		swal('', 'Please attach document less then 3MB', 'error');
		$(this).parent().find('.dropify-clear').trigger('click');
		return false;
		}else{
		var formData = new FormData();
		var files = $(this)[0].files;
		if (this.files[0].size > 3000000) {
		swal('', 'Please attach document less then 3MB', 'error');
		$(this).parent().find('.dropify-clear').trigger('click');
		return false;
		}
		
		for (var i = 0; i < files.length; i++) {
		formData.append('file[]', files[i]);
		}
		formData.append('document_type',pay_release_donar_agency_doc);
		$.ajax({
		type: "POST",
		url: "<?php echo base_url('ProjectInvoice/uploadDonarAgencyDoc'); ?>",
		data: formData,
		mimeType: "multipart/form-data",
		contentType: false,
		cache: false,
		processData: false,
		success: function(response)
		{
		//elements.parents('.docUploadSection').find('#pay_release_donar_agency_doc_section').html(response);
		elements.parents('.docUploadSection').find('#pay_release_donar_agency_doc_section').append(response);
		//elements.hide();  
		//$(".dropify-clear").click();
		elements.parent().find('.dropify-clear').trigger('click');
		$('#err_pay_release_donar_agency_document').text('');
		}
		})
		}
		});
		
		/** Delete donor agency document here *************************************/	
		$(document).on('click','#pay_release_doc_remove',function(){
		var image_id = $(this).attr('data-tenderDocId');
		var elements = $(this).parent('.doc_li_cls');
		swal({
		title: "Are you sure?",
		text: "you want to delete!",
		type: "warning",
		showCancelButton: true,
		confirmButtonColor: '#DD6B55',
		confirmButtonText: 'Yes, delete it',
		cancelButtonText: "No, keep it",
		closeOnConfirm: false,
		closeOnCancel: false
		}).then((confirmed) => {
		if (confirmed.value){
		//$(elements).html('<input type="hidden" value="" id="pay_release_donar_agency_document" name="pay_release_donar_agency_document[]"><div class="err_cls_txt" id="err_pay_release_donar_agency_document"></div>');
		$(this).parent('.doc_li_cls').remove();
		}
		});
		})
		
		/** Add Remove donar agency rows here **/
		var donor_payment_tbl = '<tr class="other_milestone"><th width="5%" scope="col" class="donar_sr">1</th><td width="34%" scope="col"><select class="activity_critical form-control pay_release_donar_agency_id" name="pay_release_donar_agency_id[]" id="pay_release_donar_agency_id"><option value="" selected=""> --select-- </option><?php if(!empty($projectDonorAgency)){ foreach($projectDonorAgency as $PDAVal){ ?><option value="<?php echo $PDAVal->agency_id; ?>"><?php echo $PDAVal->agency_name; ?></option><?php } } ?></select><div class="err_cls_txt err_pay_release_donar_agency_id" id="err_pay_release_donar_agency_id"></div></td><td width="33%" scope="col"><input type="text" name="pay_release_donar_agency_amount[]" placeholder="" class="form-control pay_release_donar_agency_amount"><div class="err_cls_txt" id="err_pay_release_donar_agency_amount"></div></td><td width="20%" scope="col"><input type="text" name="pay_relese_tds_amount[]" value="" id="pay_relese_tds_amount"  class="form-control pay_tds_amount"><div class="err_cls_txt" id="err_pay_relese_tds_amount"></div></td><td width="6%" scope="col" class="treeview__level-btns sub_task_floors mt-3"><div class="btn btn-default btn-sm tool_tip_hov add_donor_pay" ><span class="fa fa-plus"><div class="Delete_txt_tool2" style="right: 29px!important;top: 0px!important;left:0px !important;"><div class="tooltips_hover"><div class="tooltiptext" style="border-radius: 4px; width: 85px; top: 22px; left: 0!important; font-size: 12px; background: #000; padding: 5px;">Add </div></div></div></span></div><div class="btn btn-default btn-sm tool_tip_hov remove_donor_pay"><span class="fa fa-trash text-danger"><div class="Delete_txt_tool2" style="right: 29px!important;top: 0px!important;left:0px !important;"><div class="tooltips_hover"><div class="tooltiptext" style="border-radius: 4px; width: 95px; top: 22px; left: 0!important; font-size: 12px; padding: 5px; background: #000;">Delete </div></div></div></span></span></div></td></tr>';
		$(document).on('click','.add_donor_pay',function(){
		
		var projectDonorAgencyCount = $('#projectDonorAgencyCount').val();
		var rowsCount = $('.donar_sr').length;
		// alert(rowsCount);
		// alert(projectDonorAgencyCount);
		if(rowsCount>=projectDonorAgencyCount){
		swal("Maximum"+projectDonorAgencyCount+" donar agency added", "warning");
		return true;
		}
		$("#donor_payment_tbl").append(donor_payment_tbl);
		$('body').find('.add_donor_pay').show();
		$('body').find('.remove_donor_pay').show();
		$('body').find('.add_donor_pay:not(:last)').hide();
		$(".donar_sr").each(function(index, el) {
		$(this).text((index+1)); // put serial number here
		});
		$('.dropify').dropify();
		});
		$(document).on('click','.remove_donor_pay',function(){
		$(this).parents('.other_milestone').remove();
		$('body').find('.add_donor_pay').show();
		$('body').find('.remove_donor_pay').show();
		$('body').find('.add_donor_pay:not(:last)').hide();
		var count=0;
		$(".donar_sr").each(function(index, el) {
		$(this).text((index+1)); // put serial number here
		count=count+1;
		});
		if(count==1){ $('body').find('.remove_donor_pay').hide(); }
		});
		
		
		$(document).on('change', '.pay_release_donar_agency_amount, .pay_tds_amount', function () {
		autoSum();
		});
		function autoSum(){
		var pay_release_donar_agency_id = $('select[name="pay_release_donar_agency_id[]"]');
		var pay_release_donar_agency_amount = $('input[name="pay_release_donar_agency_amount[]"]');
		var pay_relese_tds_amount = $('input[name="pay_relese_tds_amount[]"]');
		var total_release_amount = 0;
		var total_release_tds_amount = 0;
		$.each(pay_release_donar_agency_id,function(i,v){
		if($(pay_release_donar_agency_amount).eq(i).val()!=''){
		total_release_amount = total_release_amount+parseFloat($(pay_release_donar_agency_amount).eq(i).val());
		}
		if($(pay_relese_tds_amount).eq(i).val()!=''){
		total_release_tds_amount = total_release_tds_amount+parseFloat($(pay_relese_tds_amount).eq(i).val());
		}		
		});
		$('#total_release_amount').val(total_release_amount);
		$('#total_release_tds_amount').val(total_release_tds_amount);
		}
		
		function checkValidation(){
		var is_form_valid = true;
		var transaction_no = $('#transaction_no').val();
		var release_date = $('#release_date').val();
		var total_release_amount = $('#total_release_amount').val();
		var pay_relese_remarks = $('#pay_relese_remarks').val();
		var docs_count= $("#pay_release_donar_agency_doc_section li").length;
		
		var total_amount = parseFloat($('#total_amount').val());
		var total_release_amount = parseFloat($('#total_release_amount').val());
		var total_release_tds_amount = parseFloat($('#total_release_tds_amount').val());
		var relese_penalty_amount = parseFloat($('#relese_penalty_amount').val());
		
		if(transaction_no==''){
		$('#transaction_no').addClass('is-invalid').focus();
		$('#err_transaction_no').text('Please enter transction number');
		is_form_valid = false;
		return false;
		}else{
		$('#transaction_no').removeClass('is-invalid');
		$('#err_transaction_no').text('');
		}
		if(release_date==''){
		$('#release_date').addClass('is-invalid').focus();
		$('#err_release_date').text('Please select a payment release date');
		is_form_valid = false;
		return false;
		}else{
		$('#release_date').removeClass('is-invalid');
		$('#err_release_date').text('');
		}
		if(total_release_amount==''){
		$('#total_release_amount').addClass('is-invalid').focus();
		$('#err_total_release_amount').text('Please enter total release amount');
		is_form_valid = false;
		return false;
		}else{
		$('#total_release_amount').removeClass('is-invalid');
		$('#err_total_release_amount').text('');
		}
		
		var pay_release_donar_agency_id = $('select[name="pay_release_donar_agency_id[]"]');
		var pay_release_donar_agency_amount = $('input[name="pay_release_donar_agency_amount[]"]');
		var pay_relese_tds_amount = $('input[name="pay_relese_tds_amount[]"]');
		//var pay_release_donar_agency_document = $('input[name="pay_release_donar_agency_document[]"]');
		var fundMilestoneIds=[];
		$.each(pay_release_donar_agency_id,function(i,v){
		if($(pay_release_donar_agency_id).eq(i).val()==''){
		$(pay_release_donar_agency_id).eq(i).focus();
		$(pay_release_donar_agency_id).eq(i).parents('.level-box').slideDown();
		$(pay_release_donar_agency_id).eq(i).parent().find('#err_pay_release_donar_agency_id').text('Please select fund head');
		is_form_valid = false;
		return false;
		}else{
		$(pay_release_donar_agency_id).eq(i).parent().find('#err_pay_release_donar_agency_id').text('');
		}
		//fruits.includes("Banana")
		if(fundMilestoneIds.includes($(pay_release_donar_agency_id).eq(i).val())){
		$(pay_release_donar_agency_id).eq(i).focus();
		$(pay_release_donar_agency_id).eq(i).parents('.level-box').slideDown();
		$(pay_release_donar_agency_id).eq(i).parent().find('#err_pay_release_donar_agency_id').text('This donor agency is already selected');
		is_form_valid = false;
		return false;
		}else{
		$(pay_release_donar_agency_id).eq(i).parent().find('#err_pay_release_donar_agency_id').text('');
		fundMilestoneIds.push($(pay_release_donar_agency_id).eq(i).val());
		}
		
		if($(pay_release_donar_agency_amount).eq(i).val()==''){
		$(pay_release_donar_agency_amount).eq(i).focus();
		$(pay_release_donar_agency_amount).eq(i).parents('.level-box').slideDown();
		$(pay_release_donar_agency_amount).eq(i).parent().find('#err_pay_release_donar_agency_amount').text('Please enter donar amount');
		is_form_valid = false;
		return false;
		}else{
		$(pay_release_donar_agency_amount).eq(i).parent().find('#err_pay_release_donar_agency_amount').text('');
		}
		if($(pay_relese_tds_amount).eq(i).val()==''){
		$(pay_relese_tds_amount).eq(i).focus();
		$(pay_relese_tds_amount).eq(i).parents('.level-box').slideDown();
		$(pay_relese_tds_amount).eq(i).parent().find('#err_pay_relese_tds_amount').text('Please enter tds amount');
		is_form_valid = false;
		return false;
		}else{
		$(pay_relese_tds_amount).eq(i).parent().find('#err_pay_relese_tds_amount').text('');
		}			
		});
		
		if(!is_form_valid){
		return false;
		}
		
		if(pay_relese_remarks==''){
		$('#pay_relese_remarks').addClass('is-invalid').focus();
		$('#err_pay_relese_remarks').text('Please enter remarks');
		is_form_valid = false;
		return false;
		}else{
		$('#err_pay_relese_remarks').removeClass('is-invalid');
		$('#err_pay_relese_remarks').text('');
		}
		if(docs_count==''){
		// $('#err_pay_release_donar_agency_document').text('Please upload documents');
		// is_form_valid = false;
		// return false;
		}else{
		//$('#err_pay_release_donar_agency_document').text('');
		}
		
		if((total_amount) < (total_release_amount+total_release_tds_amount+relese_penalty_amount)){
		$('#err_comman_msg').text('Payment released cannot be greater than Invoice Amount');
		is_form_valid = false;
		return false;
		}else{
		$('#err_comman_msg').text('');
		}
		//return false;
		return is_form_valid;
		}
		
		// Submit payment release data here 
		$('#paymentReleaseBtn').click(function(){
		var formData=new FormData($('#paymentReleaseForm')[0]);
		var is_form_valid = checkValidation();
		if(is_form_valid)
		{                                                    
		// $("#loader_icon").show();
		// $("#paymentReleaseBtn").hide();
		//return false;
		$.ajax({
		type: "POST",
		url: "<?php echo base_url('ProjectInvoice/submit_payment_release'); ?>",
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
		title : 'Payment released successfully!',
		html : '',
		type: 'success'
		}).then((result) => {
		if (result.value) {
		location.reload();
		//window.location.href = "<?php echo base_url('projectinvoice/view_invoice'); ?>";
		}
		})
		}
		$("#loader_icon").hide();
		$("#paymentReleaseBtn").show();
		}
		});
		}
		
		});
		
		</script>
		<script>
		$(document).ready(function(){
		$('[data-toggle="tooltip"]').tooltip();   
		});
		
		$('.dropify').dropify();
		</script>
		
		</body>
		</html>																		-		