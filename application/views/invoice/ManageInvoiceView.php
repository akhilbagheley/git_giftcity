<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title><?php if(!empty($invoiceDetail)){ echo 'Edit'; }else echo 'Create'; ?> Invoice</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <?php //include 'includes/dashhead.php'; ?>
        <?php $this->load->view('common/dashhead');?>
        <!-- Summernote css -->
        <!-- <link href="css/summernote-bs4.min.css" rel="stylesheet" type="text/css" /> -->
        <link href="<?=base_url('assets/public/css/summernote-bs4.min.css');?>" rel="stylesheet" type="text/css" />
        <link href="<?=base_url('assets/public/css/fund_module.css');?>" rel="stylesheet" type="text/css" />
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
        <script type="text/javascript" src="https://jeremyfagis.github.io/dropify/dist/js/dropify.min.js"></script>
        <link rel="stylesheet" type="text/css" href="https://jeremyfagis.github.io/dropify/dist/css/dropify.min.css">
        <!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/css/select2.min.css" rel="stylesheet" /> -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>
        <link href="<?=base_url('assets/public/css/style-new.css');?>" rel="stylesheet" type="text/css" />
        
        <style>
           .btn-primary {
    color: #fff !important;
    background-color: #6a0d0c !important;
    border-color: #ff9f00;
    padding: 5px;
    font-size: 12px;
    font-weight: 500;
}
            .disable_cls {
            background: #f0f0f0;
            box-shadow: 0px 2px 0px 0px #bfbfbf;
            }
            .disable_cls:focus {
            box-shadow: 0px 2px 0px 0px #bfbfbf;
            }
            .disable_cls{
            background: #ebebeb;
            }
            .acceptAppr {
            background: #f2ca3b !important;
            }
            .milestone_based_cls {
            margin-bottom: 10px;
            }
            
            .milestone_based_cls .table {
            margin-bottom: 0px;
            }
            textarea.form-control {
            height: auto !important;
			}
            #milestone_based_add_row .table {
            margin-bottom: 0px;
            }
            .manageDownOne .row {
            align-items: center;
            }
            .datepicker {
            width: 120px;
            }
            .AddDonor {
            margin-top: -21px;
            }
            .col-lg-3.Upload_cloud {
            width: 76px;
            display: flex;
            height: 32px !important;
            }
            .dropify-wrapper input {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            height: 100%;
            width: 100%;
            opacity: 0;
            cursor: pointer;
            z-index: 5;
            }
            /* .dropify-message {
            position: relative !important;
            left: -40px;
            }
            .dropify-wrapper .dropify-message span.file-icon {
            color: #000d7d !important;
            }
            .dropify-wrapper {
            width: 200px !important;
            border: none;
            padding: 0px 69px !important;
            background: none !important;
            }
            .dropify-message {
            margin-top: -80px !important;
            }
            .dropify-wrapper .dropify-message p {
            margin: 5px 0 0;
            display: none !important;
            }*/
            .rightDataDms.col-lg-9 {
            margin-left: -100px;
            display: flex;
            position: relative;
            left: 50px;
            }
            i.fa.fa-file-word {
            font-size: 30px;
            position: relative;
            top: 10px;
            color: #5c69d8;
            }
            i.fa.fa-times {
            font-size: 10px;
            background: #ec9121;
            border-radius: 50%;
            padding: 1px 2px;
            position: relative;
            top: -11px;
            left: -24px;
            color: #fff;
            height: 13px;
            }
            .Upload_Table {
            position: relative;
            left: -47px;
            }
            .rightDataDms.col-lg-9 {
            position: relative;
            left: 110px;
            display: flex;
            }
            /*  .dropify-wrapper {
            margin-top: 5px;
            }*/
            li{
            list-style:none;
            }
            
            
            #manageInvoiceForm input,  #manageInvoiceForm select , #manageInvoiceForm textarea {
            font-size: 11px !important;
            box-shadow: 1px 2px 6px 1px #bbbbbb;
            border: 1px solid #50a5f1 !important;
            border-radius: 5px !important;
            height: 30px;
            background: none !important;
            }
            input#invoice_document {
            border: none !important;
            background: none !important;
            box-shadow: none;
            border-radius: 0px !important;
            }
            label.form-label {
            font-size: 12px;
            margin-bottom: 0px !important;
            }
            
            .dropify-wrapper {
            border: none;
            height: 41px;
            width: 213px;
            align-items: center;
            display: flex;
            padding: 0px !important;
            }
            
            .dropify-message {
            margin: 0px !important;
            left: 0px !important;
            top: 18px !important;
            width: 168px;
            }
            
            .dropify-wrapper .dropify-message p {
            font-size: 10px;
            display: block !important;
            line-height: 17px;
                margin-top: 10px;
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
            
            }
            hr.Projecthr {
            border: 1px solid #ff9f00;
            width: 68%;
            margin-left: 11px;
            margin-top: 14px;
            }
            .page-title-box {
            padding-bottom: 9px;
            }
            /*.table .thead-dark th:nth-child(odd) {
            background: #2DC1FE !important;
            border: none;
            }
            */
            .table .thead-dark th {
            background: #6a0d0c !important;
            border: none;
            border-right: 1px solid #eaeaea !important;
            }
            #manageInvoiceForm .form-control[readonly] {
            background: #eaeaea !important;
            }
            
            

div#milestone_based_add_row {
    margin-top: 10px;
    margin-bottom: 10px;
    border:none;
}
            .table td, .table th {
            border-top: 0px;
            }
            #milestone_based_add_row {
            border: 1px solid #dcd8d8;
            border-top: 0px;
            }
            .list-inline-item button {
            background: #50a4f0;
            border: none;
            }
            #manageInvoiceForm input, #manageInvoiceForm select, #manageInvoiceForm textarea{height: auto !important;box-shadow: none !important;border: 1px solid #6a0d0c!important;}
            .milestone_based_cls td {
			position: relative;
            }
            
            tr.milestone_based_cls{
			margin-top: 0px;
            }
            p.stepper.pending_active {
			color: #fff;
			background: #ff9f00;
            }
            /* input#invoice_date {
            width: 500px !important;
            margin-right: -44px !important;
            }
            input#project_cost {
            margin-right: -44px !important;
            width: 500px !important;
            } */
            .rejuVinvoice {
            padding: 7px 13px;
            border-bottom: 1px solid #dddddd;
            }
            img.rejected-invoice {
            position: unset;
            margin-right: -15px;
            }
            input{box-shadow:none !important;}
            .dropify-wrapper .dropify-preview .dropify-render i {
            font-size: 28px;
            left: 19px;
            }
            
            .dropify-wrapper .dropify-preview .dropify-render .dropify-extension {
            font-size: 10px;
            bottom: -16px;
            left: 19px;
            }
            label.form-label.additional {
            background: #3c0447 !important;
            color: white;
            padding: 5px 36px;
            border-radius: 14px;
            position: relative;
            top: -17px;
            }
            .border-box {
            border: 1px solid #3c0447;
            width: 100%;
            min-height: auto;
            border-radius: 10px;
            padding: 5px;
            }
            i.fa.fa-download {
            color: #005caf !important;
            }
            a.download_Down {
            color: #005caf !important;
            }
            a {
            color: #005bad !important;
            }

.uploadDocDropify .dropify-wrapper {
    height: 51px;
    background: none;
    width: 180px;
    padding-left: 0px;
    padding-right: 0px;
    border: none;
}

.uploadDocDropify .dropify-wrapper .dropify-message span.file-icon {
    display: flex;
    color: black;
    align-items: center;
    justify-content: space-between;
}

.uploadDocDropify .dropify-font-upload:before, .uploadDocDropify .dropify-wrapper .dropify-message span.file-icon:before {
    font-size: 25px;
    color: #6a0d0c;
    margin-right: 8px;
}

.uploadDocDropify .dropify-wrapper .dropify-message p {
    margin-top: 0px;
    font-size: 12px;
    line-height: 17px;
}






 .uploadDocDropify .dropify-wrapper {
    padding: 0px !important;
    height: 51px;
    background: none;
    width: 180px;
    padding-left: 0px;
    padding-right: 0px;
    border: none;
}

.uploadDocDropify .dropify-wrapper .dropify-message span.file-icon {
    display: flex;
    color: black;
    align-items: center;
    justify-content: space-between;
}

.uploadDocDropify .dropify-font-upload:before, .uploadDocDropify .dropify-wrapper .dropify-message span.file-icon:before {
    font-size: 25px;
    color: #6a0d0c;
    margin-right: 8px;
}

.uploadDocDropify .dropify-wrapper .dropify-message p {
    margin-top: 0px;
    font-size: 12px;
    line-height: 17px;
    color: #6e6e6e !important;
    float: left;
    position: relative;
    left: -10px;
}

.uploadDocDropify .dropify-wrapper .dropify-preview {
    background: #f1f1f1;
    border: 1px solid #d2d2d2;
    width: 100%;
}

.uploadDocDropify .dropify-wrapper .dropify-preview .dropify-render i {
    font-size: 31px;
    left: 21px;
}

.uploadDocDropify .dropify-wrapper .dropify-preview .dropify-render .dropify-extension {
    font-size: 7px;
    left: 21px;
}

.uploadDocDropify .dropify-wrapper .dropify-preview .dropify-infos {
    opacity: 1;
    background: none;
    left: 27px;
    width: 100%;
}

.uploadDocDropify .dropify-wrapper .dropify-preview .dropify-infos .dropify-infos-inner p {
    font-size: 10px;
    color: black;
    white-space: unset;
    line-height: 13px;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 3; /* number of lines to show */
    -webkit-box-orient: vertical;
    margin-top: -6px;
    margin-left: -10px;
}

.uploadDocDropify .dropify-wrapper .dropify-preview .dropify-infos .dropify-infos-inner p.dropify-infos-message {
    margin-top: 0px;
    display: none;
}

.uploadDocDropify .dropify-wrapper .dropify-clear {left: unset;position: absolute;opacity: 1;border: none;font-size: 0px;padding: 0px;width: 12%;right: 27px;top: 19px;}

.uploadDocDropify .dropify-wrapper .dropify-clear::after {
    content: "\f00d";
    font-family: 'Font Awesome 5 Free';
    color: white;
    width: 10px;
    height: 10px;
    display: block;
    font-size: 14px;
    position: absolute;
    top: -10px;
    left: -94px;
    background: red;
}



.uploadDocDropify .dropify-wrapper .dropify-clear::after {
    content: "\f00d";
    font-family: 'Font Awesome 5 Free';
    width: 14px;
    height: 14px;
    color: white;
    font-size: 9px;
    position: absolute;
    top: -11px;
    background: red;
    z-index: 9999;
    border-radius: 50%;
    line-height: 16px;
}

.uploadDocDropify .dropify-infos span.file-icon {
    display: none !important;
}
.breadcrumb-item>a{
    color: #495057 !important;
}
.fundicon {
    background: none !important;
    padding: 0px !important;
}

.fundicon i {
    color: #f10000;
}
#listCustomerTable{
    margin-top: 0px;
    margin-bottom: 0px;
}
.modal-body.task_preview_table_list {
    padding: 0px;
}

.previewContext .modal-header {
    background: #3c0447;
        border: none;
        padding: 3px 12px;
}
.list_of_customer_table th {
    color: white;
    text-align: center;
    background: #FF9800;
    border-right: 1px solid white;
}
.previewContext .modal-header h5 {
    color: white;
        font-size: 13px;
}
.list_of_customer_table td {
    text-align: center;
  color: black;
}

.previewContext .modal-content {
    border: none;
}
.table-hover tbody tr:hover {
    border-radius: 6px;
}
.previewContext.modal.fade .modal-dialog {
    top: 50%;
    margin-top: 0px;
    margin-bottom: 0px;
    transform: translate(-50% , -50%);
    left: 50%;
    margin-left: 0px;
}

@media screen and (min-width: 1920px){
    label.form-label {
        font-size: 16px;
        margin-bottom: 0px !important;
    }
    #manageInvoiceForm input, #manageInvoiceForm select, #manageInvoiceForm textarea{
            font-size: 14px !important;
            border: 1px solid #6a0d0c!important;
    }
    /* .baseAmtText {
    margin-left: 13px !important;
} */
.uploadDocDropify .dropify-wrapper .dropify-message p {
    font-size: 13px;
}

.uploadDocDropify .dropify-wrapper {
    margin-top: 0px;
}
label#download_invoice {
    font-size: 14px;
}
.uploadDocDropify .dropify-wrapper .dropify-clear::after {
    left: -129px;
}
.table .thead-dark th {
    font-size: 16px;
}
.table td {
    font-size: 16px;
}
.add_sec_txt_tool {
    font-size: 17px;
  
}
}


/*my css code*/
.labelInvoice {
    display: flex;
    align-items: center;
}
.labelInvoice label.form-label {
    width: 107px;
}
.labelInvoice .box {
    width: calc(100% - 107px);
}
div#milestone_based_add_row table.table {
    border: none;
}
div#milestone_based_add_row table.table td {
    border: 1px solid #d1d1d1;
    padding: 11px 9px!important;
}
div#milestone_based_add_row tr#milestone_based_tbl {
    margin-top: 0px;
}
div#milestone_based_add_row table.table th:first-child {
    border-radius: 7px 0px 0px 0px;
}
div#milestone_based_add_row table.table th:last-child {
    border-radius: 0px 7px 0px 0px;
}
label.form-label.flex-center {
    height: 100%;
    display: flex;
    align-items: center;
}
/*end css code*/
	body[data-layout=horizontal] .page-content {
		padding: calc(15px + 24px) calc(24px / 2) 60px calc(24px / 2) !important;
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
                        
                        <div class="projectline topspace-20">
                            <div class="page-title-box d-flex align-items-center justify-content-between">
                                <h4 class="mb-0 font-size-18"><?php if(!empty($invoiceDetail)){ echo 'Edit ';}else echo 'Create'; ?> Invoice</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="<?= base_url('ProjectInvoice')?>">Invoice Management</a></li>
                                        
                                        <!-- <li class="breadcrumb-item"><a href="<?= base_url('taskactivity/edittasklist/')?>">Task List</a></li> -->
                                        <li class="breadcrumb-item active"><?php if(!empty($invoiceDetail)){ echo 'Edit ';}else echo 'Create'; ?> Invoice</li>
                                    </ol>
                                </div>
                            </div>
                            <hr class="Projecthr">
                        </div>
                        
                        <!-- end page title -->
                            <div class="row">
                                    <div class="col-md-12">
                                        <div class="card">
                                                <form action="" class="sm_inputs" id="manageInvoiceForm" enctype="multipart/form-data">
                                                    <div class="card-body" style="padding-top: 0px;padding-bottom: 0px;">
                                                        
                                                        <div class="col-md-12 row stepper-scroll">
                                                            <div class="stepper-single-row" style="">
                                                                <div class="" style="display: flex;">
                                                                    <div class="flexRow1">
                                                                        <!--<img style="" class="submitted-invoice" height="22px" src="<?php echo base_url(); ?>assets/public/images/tick-2.svg"> -->
                                                                        <!--    <p class="stepper pending_active" ><?php if(!empty($invoiceDetail)){ echo 'Invoice pending for submission'; }else{ echo 'Create Invoice'; } ?></p>  -->
                                                                    </div>
                                                                    <!--
                                                                        <div class="flexRow2">
                                                                        <p>→</p>
                                                                    </div>-->
                                                                    <?php 
                                                                        $allApproverStatus=''; 
                                                                        if(!empty($approverArr)){ $i=0; 
                                                                            foreach($approverArr as $approverVal){ $i++;
                                                                                if($approverVal->approver_status == 'approved'){ $allApproverStatus='approved';?>
                                                                                <!--
                                                                                <div class="flexRow1">
                                                                                    <img style="" class="submitted-invoice" height="22px" src="<?php echo base_url(); ?>assets/public/images/tick-2.svg">
                                                                                    <p class="stepper invoice-rejected" style="">Approved at “Approver <?php echo $i; ?>”</p>
                                                                                </div>
                                                                                <div class="flexRow2">
                                                                                    <p>→</p>
                                                                                </div>
																				-->
                                                                                <?php }if($approverVal->approver_status == 'rejected'){ $allApproverStatus='rejected'; ?>
                                                                                <!--
																				<div class="flexRow1">
                                                                                    <img style="" class="rejected-invoice" height="23px" src="<?php echo base_url(); ?>assets/public/images/cross-icon.png">
                                                                                    <p class="stepper invoice-rejected">Rejected at “Approver <?php echo $i; ?>”</p>
                                                                                </div>
                                                                                <div class="flexRow2">
                                                                                    <p>→</p>
                                                                                </div>
																				-->
                                                                                <?php }if($approverVal->approver_status == 'pending'){ $allApproverStatus='pending'; ?>
            																	<!--
                                                                                <div class="flexRow1">
                                                                                    
                                                                                    <p class="stepper <?php if(isset($showApproverBtnSection) && ($showApproverBtnSection=='yes') && ($approverVal->approver_id == @$this->session->userdata('cv_user_id'))){ echo 'pending_active'; }else{ echo 'pending';}?>" >Pending at “Approver <?php echo $i; ?>”</p>
                                                                                </div>
                                                                                
                                                                                <div class="flexRow2">
                                                                                    <p>→</p>
                                                                                </div>
                                                                                -->
                                                                                
                                                                            <?php } } } ?>
                                                                            
                                                                </div>
                                                                
                                                                <?php
                                                                    $invoice_status = '';
                                                                    if(!empty($invoiceDetail)){ $invoice_status = $invoiceDetail->invoice_status;}
                                                                    if($allApproverStatus=='approved' && $invoice_status==6){ 
                                                                        $cls_name = 'invoice-rejected'; $release_status_lbl='Payment Released'; 
                                                                        }else if($allApproverStatus=='approved'){ 
                                                                        $cls_name = 'accepted'; $release_status_lbl='Pending Release'; if(@$is_finance_approver=='yes'){ $cls_name = 'pending_active'; } 
                                                                    }else{ $cls_name = 'accepted'; $release_status_lbl='Pending Release'; } ?>
                                                                    <?php if($allApproverStatus=='approved' && $invoice_status==6){  ?> 
                                                                        <img style="" class="submitted-invoice" height="22px" src="<?php echo base_url(); ?>assets/public/images/tick-2.svg">       
                                                                    <?php } ?>
                                                                    <!--
                                                                        <div class="flexRow1">
                                                                        <p class="stepper <?php echo $cls_name;?>"><?php echo $release_status_lbl; ?></p>
                                                                        </div>
                                                                    -->
                                                            </div>
                                                            <input type="hidden" name="project_task_activity_id" value="209">
                                                            <div class="outer p-3 w-100" >
                                                                <div class="row">
                                                                    <div class="col-md-6 mb-3">
                                                                        <div class="row">
                                                                            <!-- <div class="col-lg-3">
                                                                            </div> -->
                                                                            <div class="col-lg-12 labelInvoice pl-0">
                                                                                <label for="Reference Id" class="form-label" >Reference Id</label>					
                                                                                <div class="box">
                                                                                    <input id="edit_id" name="edit_id" type="hidden" class="form-control" value="<?php if(!empty($invoiceDetail)){ echo $invoiceDetail->invoice_id;}?>"  readonly>
                                                                                    <input id="activity_ref_id" name="activity_ref_id" type="text" class="form-control disable_cls" value="<?php if(isset($reference_id)){ echo $reference_id; }?> " onkeyup="leftTrim(this)" placeholder="Reference Id" readonly>
                                                                                    <span id="error_activity_ref_id" class="text-danger"></span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6 mb-3">
                                                                        <div class="row">
                                                                            <!-- <div class="col-lg-3">
                                                                                					
                                                                            </div> -->
                                                                            <div class="col-lg-12 labelInvoice pr-0">
                                                                                <label for="taskname" class="form-label" >Invoice Date</label>
                                                                                <div class="box">
                                                                                    <input type="text" class="form-control taskStartDate1" id="invoice_date" data-provide="datepicker" name="invoice_date" value="<?php if(!empty($invoiceDetail)){ echo date('d-m-Y', strtotime($invoiceDetail->invoice_date));}else{ echo date('d-m-Y'); } ?>" <?php if($invoice_status==4){ echo 'readonly';} ?>>													
                                                                                    <span id="err_invoice_date" class="text-danger"></span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="row">
                                                                            <!-- <div class="col-lg-3">
                                                                                					
                                                                            </div> -->
                                                                            <div class="col-lg-12 labelInvoice pl-0">
                                                                                <label for="taskname" class="form-label">Project </label>
                                                                                <div class="box">
                                                                                    <select class="activity_critical form-control" name="project_id" id="project_id" <?php if($invoice_status==4){ echo 'readonly';} ?>>
                                                                                        <option value="" selected="">Select Project  </option>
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
                                                                    <div class="col-md-6">
                                                                        <div class="row">
                                                                            <!-- <div class="col-lg-3">
                                                                                					
                                                                            </div> -->
                                                                            <div class="activity_status">
                                                                            </div>
                                                                            <div class="col-lg-12 labelInvoice pr-0">
                                                                                <label for="taskname" class="form-label">Project  Cost</label>
                                                                                <div class="box">
                                                                                    <input id="project_cost" name="project_cost" type="text" class="form-control" value="<?php if(!empty($invoiceDetail)){ echo $invoiceDetail->project_cost;}?>" readonly>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                <div id="milestone_based_add_row">
                                                                    <?php 
                                                                        if(!empty($milestoneWiseInvoiceData)){ $i=0; ?>
                                                                        
                                                                        <div>
                                                                            <table class="table">
                                                                                
                                                                                <thead class="thead-dark text-center">
                                                                                    <tr>
                                                                                        <th scope="col" width="6%">S.No.</th>
                                                                                        <th scope="col" style="text-align: left;" width="23%">Select Payment Milestone</th>
                                                                                        <th style="text-align: left;" scope="col" width="20%">Milestone Payable Amount</th>
                                                                                        <th style="text-align: left;" width="20%">Base Amount</th>
                                                                                        <th style="text-align: left;    border-right: 0px !important;" width="23%">Taxes</th>
                                                                                        <th style="text-align: left;"></th>
                                                                                    </tr>
                                                                                </thead>
                                                                                
                                                                                <tbody>
                                                                                    <?php foreach($milestoneWiseInvoiceData as $milestoneInvoiceVal){ $i++; ?>
                                                                                        
                                                                                        <tr class=" milestone_based_cls" id="milestone_based_tbl">
                                                                                            <td style="vertical-align: middle !important; text-align: center; " width="6%"><span class="mile_based_sr"><?php echo $i;?> </span><label for="taskname" class="form-label"></label>
                                                                                            </td>
                                                                                            <td width="23%">
                                                                                                <select class="activity_critical form-control" name="fund_milestone_id[]" id="fund_milestone_id" <?php if($invoice_status==4){ echo 'readonly';} ?>>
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
                                                                                            <td width="20%">
                                                                                                <input type="hidden" id="milestone_per" name="milestone_per[]" value="<?php if(!empty($invoiceDetail)){ echo @$invoiceDetail->milestone_per; }?>">
                                                                                                <input id="milestone_payable_amount" name="milestone_payable_amount[]" type="text" class="form-control" value="<?php echo $milestoneInvoiceVal->milestone_payable_amount; ?>" readonly>
                                                                                                <span id="err_milestone_payable_amount" class="text-danger"> </span>
																								<input type="hidden" id="milestone_criteria_error" name="milestone_criteria_error[]" value="">
                                                                                            </td>
                                                                                            <td width="21%">
                                                                                                <input onkeypress="onlynumeric(event)" id="net_amount" name="net_amount[]" type="text" class="form-control net_amount" value="<?php echo $milestoneInvoiceVal->net_amount; ?>" min="" <?php if($invoice_status==4){ echo 'readonly';} ?>>
                                                                                                <span id="err_net_amount" class="text-danger"></span>
                                                                                            </td>
                                                                                            <td width="23%">
                                                                                                <input onkeypress="onlynumeric(event)" id="tax_amount" name="tax_amount[]" type="text" class="form-control tax_amount" value="<?php echo $milestoneInvoiceVal->tax_amount; ?>" min="" <?php if($invoice_status==4){ echo 'readonly';} ?>>
                                                                                                <span id="err_tax_amount" class="text-danger"></span>
                                                                                            </td>
                                                                                            <td style="">
                                                                                                <div class="flexRow" <?php if($invoice_status==4){ echo 'style="pointer-events: none;"';} ?>>
                                                                                                    <div class="input-field add_sec_txt_tool mile_based_add">
                                                                                                        <span class="tooltips_hover relative" id="" style="display:<?php if(count($milestoneWiseInvoiceData)==$i){echo 'block';}else{ echo 'none'; } ?>">
                                                                                                            <i class="fa fa-plus" style="color: #28a319;" aria-hidden="true"></i>
                                                                                                            <div class="tooltiptext">Add Milestone Payable Amount</div>
                                                                                                        </span>
                                                                                                    </div>
                                                                                                    <div class="input-field add_sec_txt_tool mile_based_remove">
                                                                                                        <span class=" tooltips_hover relative" style="display:<?php //if(count($milestoneWiseInvoiceData)!=$i){echo 'block';}else{ echo 'none'; } ?>">
                                                                                                            <i class="fas fa-trash-alt" style="color:red;"></i> 
                                                                                                            <div class="tooltiptext">Delete Milestone Payable Amount</div>
                                                                                                        </span>
                                                                                                    </div>
                                                                                                </div></td>
                                                                                        </tr>
                                                                                    <?php } ?>
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    <?php } ?>
                                                                </div>
                                                              
                                                               </div>
                                                                 
                                                                <div class="row mt-3 totalBaseAmount">
                                                                    <div class="col-md-4 mb-4">
                                                                        <div class="row labelInvoice">
                                                                            <label for="taskname" class="form-label">Total Base Amount</label>					
                                                                            <div class="box">
                                                                                <div class="baseAmtText">
                                                                                    <input onkeypress="onlynumeric(event)" id="total_net_amount" name="total_net_amount" type="text" class="form-control" value="<?php if(!empty($invoiceDetail)){ echo $invoiceDetail->total_net_amount;}?>" min="" readonly>
                                                                                    <span id="err_net_amount" class="text-danger"></span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4 mb-4">
                                                                        <div class="row">
                                                                            <div class="col-lg-3" style="text-align: center;">
                                                                                <label for="taskname" class="form-label flex-center">Taxes</label>					
                                                                            </div>
                                                                            <div class="activity_status"></div>
                                                                            <div class="col-lg-8">
                                                                                <div class="row">
                                                                                    <input onkeypress="onlynumeric(event)" id="taxes" name="taxes" type="text" class="form-control" value="<?php if(!empty($invoiceDetail)){ echo $invoiceDetail->taxes;}?>" readonly>
                                                                                    <span id="err_taxes" class="text-danger"></span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4 mb-4 invoice-amount">
                                                                        <div class="row">
                                                                            <div class="col-lg-4">
                                                                                <label for="taskname" class="form-label flex-center">Invoice Amount</label>					
                                                                            </div>
                                                                            <div class="activity_status">
                                                                            </div>
                                                                            <div class="col-lg-8">
                                                                                <div class="row">
                                                                                    <input id="total_amount" name="total_amount" type="text" class="form-control" value="<?php if(!empty($invoiceDetail)){ echo $invoiceDetail->total_amount;}?>" readonly>
                                                                                    <span id="err_total_amount" class="text-danger"></span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-8">
                                                                        <div class="row labelInvoice">
                                                                                <label for="taskname" class="form-label">Comments</label>               
                                                                            <div class="activity_status">
                                                                            </div>
                                                                            <div class="col-lg-10 p-0">
                                                                                <div class="row ml-0 baseAmtText">
                                                                                    <textarea id="invoice_desc" name="invoice_desc" type="text" class="form-control"<?php if($invoice_status==4){ echo 'readonly';} ?> ><?php if(!empty($invoiceDetail)){ echo $invoiceDetail->invoice_desc;}?></textarea>
                                                                                    <span id="err_invoice_desc" class="text-danger"></span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="row" style="margin: 0px;align-items: center;">
                                                                            <div class="col-lg-5" style="    text-align: right;">
                                                                                <label for="taskname" class="form-label">Upload Invoice</label>					
                                                                            </div>
                                                                            <div class="activity_status">
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <div class=" uploadDocDropify">
                                                                                    <input class="img-input dropify" type="file" data="" id="invoice_document" name="invoice_document" data-currentelm="1" accept=".pdf,.docx" <?php if($invoice_status==4){ echo 'style="pointer-events: none;"';} ?>/>
                                                                                    <label class="action_btn" style="cursor: pointer;" id="download_invoice">
                                                                                        <input type="hidden" id="invoice_doc" name="invoice_doc" value="<?php if(!empty($invoiceDetail)){ echo $invoiceDetail->invoice_doc;}?>">
                                                                                        <?php if(!empty($invoiceDetail) && $invoiceDetail->invoice_doc!=''){ ?>
                                                                                            <a href="<?php echo $invoiceDetail->invoice_doc; ?>" download><i class="fa fa-download"></i> Download </a>
                                                                                        <?php } ?>
                                                                                    </label>
                                                                                    <span id="err_invoice_doc" class="text-danger"></span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    
                                                                    <div class="col-md-5 mb-4 observation-history" style="display:none;">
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
                                                                    <!------------- Approver Return-resion section here Start  ------------->	
                                                                    <?php
                                                                        if(!empty($invoiceRejectionList)){ ?>
                                                                        <div class="border-box"> 
                                                                            <div class="col-md-12" style="margin-bottom:-20px;">
                                                                                <div class="row">
                                                                                    <div class="col-lg-12">
                                                                                        <label for="taskname" class="form-label additional" style="font-size: 14px;">Additional Information requested by Approver </label>					
                                                                                    </div>
                                                                                    <div class="activity_status"></div>
                                                                                </div>
                                                                            </div>
                                                                            <?php }
                                                                            //print_data($invoiceRejectionList);
                                                                            if(!empty($invoiceRejectionList)){ $i=0;
                                                                                foreach($invoiceRejectionList as $invRejVal){ $i++; 
                                                                                $invRejVal = (object) $invRejVal;	?>
                                                                                <div class="col-md-12 rejuVinvoice" >
                                                                                    <div class="row" style="    align-items: center;">
                                                                                        <div class="col-lg-6">
                                                                                            <label for="taskname" class="form-label"><?php echo$i.'.  ';  echo $invRejVal->rejection_comment; ?></label>
                                                                                        </div>
                                                                                        <div class="activity_status"></div>
                                                                                        <div class="col-lg-6">
                                                                                            <input type="hidden" name="rejection_id[]" id="rejection_id" value="<?php echo $invRejVal->rejection_id; ?>" >
                                                                                            <input type="hidden" name="rejection_type[]" id="rejection_type" value="<?php echo $invRejVal->rejection_type; ?>" >
                                                                                            <?php if($invRejVal->rejection_type == 1){  ?>
                                                                                                <div class="row">
                                                                                                    <input type="hidden" name="clarification_doc_name[]" id="clarification_doc_name" value="<?php echo $invRejVal->clarification_doc; ?>" >
                                                                                                    <input id="clarification_comment" placeholder="Enter Comment here" name="clarification_comment[]" type="text" class="form-control mr-2 ml-2" value="<?php echo $invRejVal->clarification_comment; ?>">
                                                                                                    <span class="text-danger" id="err_clarification_comment"></span>
                                                                                                </div>
                                                                                                <?php }if($invRejVal->rejection_type == 2){  ?>	
                                                                                                <div class="row" >
                                                                                                    <input id="clarification_comment" name="clarification_comment[]" type="hidden" class="form-control mr-3" value="<?php echo $invRejVal->clarification_comment; ?>">
                                                                                                    <input class="img-input dropify" type="file" data-rejection_id="<?php echo $invRejVal->rejection_id; ?>" id="clarification_doc" name="clarification_doc[]" >
                                                                                                    <span style="margin-top: 16px;" id="clarification_doc_id_<?php echo $invRejVal->rejection_id; ?>">
                                                                                                        <input type="hidden" name="clarification_doc_name[]" id="clarification_doc_name" value="<?php echo $invRejVal->clarification_doc; ?>" >
                                                                                                        <?php if($invRejVal->clarification_doc!=''){ ?>
                                                                                                            <a style="margin-top:10px;" class="" href="<?php echo $invRejVal->clarification_doc; ?>" download><i class="fa fa-download"></i> Download </a>
                                                                                                        <?php } ?>
                                                                                                        <span class="text-danger" id="err_clarification_doc"></span>
                                                                                                    </span>
                                                                                                </div>
                                                                                                <?php }if($invRejVal->rejection_type == 3){  ?>	
                                                                                                <div class="row" style="align-items: center;margin-left: -26px;">
                                                                                                    <div class="col-lg-4">
                                                                                                        <input class="img-input dropify" type="file" data-rejection_id="<?php echo $invRejVal->rejection_id; ?>" id="clarification_doc" name="clarification_doc[]" >
                                                                                                        <span id="clarification_doc_id_<?php echo $invRejVal->rejection_id; ?>">
                                                                                                            <input type="hidden" name="clarification_doc_name[]" id="clarification_doc_name" value="<?php echo $invRejVal->clarification_doc; ?>" >
                                                                                                            <?php if($invRejVal->clarification_doc!=''){ ?>
                                                                                                                <a class="download_Down" href="<?php echo $invRejVal->clarification_doc; ?>" download><i class="fa fa-download"></i> Download </a>
                                                                                                            <?php } ?>
                                                                                                            <span class="text-danger" id="err_clarification_doc"></span>
                                                                                                        </span>
                                                                                                    </div>
                                                                                                    <div class="col-lg-8">
                                                                                                        <input id="clarification_comment" name="clarification_comment[]" type="text" class="form-control mr-3" placeholder="Enter Comment here" value="<?php echo $invRejVal->clarification_comment; ?>">
                                                                                                        <span class="text-danger" id="err_clarification_comment"></span>
                                                                                                    </div>
                                                                                                </div>
                                                                                            <?php } ?>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                              
                                                                                
                                                                            <?php } } ?>
                                                                    </div> 
                                                                    <!------------- Approver Return-resion section here End  ------------->	
                                                                    <div class="col-lg-12 text-center border-top">
                                                                        <ul class="list-inline mt-3 mb-0">
                                                                            <li id="loader_icon" style="display: none;">
                                                                                <img src="<?php echo base_url();?>/assets/public/loading_icon.gif" class="menu-icon">
                                                                            </li>							
                                                                            <li class="list-inline-item" id="saveInvoiceBtn">
                                                                                <input type="hidden" id="maxSelectPaymentMilestoneRows" value="<?php if(isset($maxSelectPaymentMilestoneRows)){ echo $maxSelectPaymentMilestoneRows; } ?>">
                                                                                <?php 
                                                                                    $invoice_status=0;
                                                                                    if(!empty($invoiceDetail) && $invoiceDetail->invoice_status!=2){ $invoice_status = $invoiceDetail->invoice_status; }
                                                                                    if($invoice_status!=2 && $invoice_status!=4){ ?>
                                                                                    <button class="btn btn-primary updateActivity mr-3 saveInvoice" title="Click to Save Invoice" data-save_status='1' type="button" value="Save Invoice as Draft">Save Invoice as Draft</button>
                                                                                    <button class="btn btn-primary updateActivity saveInvoice" title="Click to Submit Invoice" data-save_status='2' id="activity_update_submit" type="button" value="Update Invoice">Submit Invoice</button>
                                                                                    <?php }if($invoice_status==4){  ?>
                                                                                    <button class="btn btn-primary updateActivity saveInvoice" data-save_status='3' id="activity_update_submit" type="button" value="Update Invoice">Submit Invoice</button>
                                                                                <?php } ?>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                    
                                                                    
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                        </div><!--sda-->
                                    </div>
                            </div>
                    </div>
                </div>
                    <!-- end row -->
            </div>
            <!-- Modal -->
            
                <!-- container-fluid -->
           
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
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/js/select2.min.js"></script> -->
    <!-- Summernote js -->
    <!-- <script src="js/summernote-bs4.min.js"></script> -->
    <script src="<?=base_url('assets/public/js/summernote-bs4.min.js');?>"></script>
    <!-- form repeater js -->
    <script src="<?=base_url('assets/public/js/jquery.repeater.min.js');?>"></script>
    <script src="<?=base_url('assets/public/js/task-create.init.js');?>"></script>
    <!-- <script src="js/jquery.repeater.min.js"></script>
    <script src="js/task-create.init.js"></script> -->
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
                                    <p> User has updated  Image  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/ov14.JPG">ov14.JPG</a><br></p>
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
                                    <p>User has updated  Image  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/1_EX.JPG">1_EX.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/WP_2.JPG">WP_2.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/WO_5.JPG">WO_5.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/EX_6.JPG">EX_6.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/EX_2.JPG">EX_2.JPG</a><br></p>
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
                                    <p>User has updated  Image  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/262.JPG">262.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/253.JPG">253.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/243.JPG">243.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/231.JPG">231.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/215.JPG">215.JPG</a><br></p>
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
                                    <p>User has updated  Image  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/719.JPG">719.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/148.JPG">148.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/1012.JPG">1012.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/1210.JPG">1210.JPG</a>,  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/1311.JPG">1311.JPG</a><br></p>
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
                                    <p>User has updated  Image  <a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="http://demopwc.in/centralvista/dev/uploads/activity_images/416.JPG">416.JPG</a><br>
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
                                <p><?php if($progress->message != '' && $progress->message != null){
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
<div id="previewTask" class="modal fade previewContext" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="myModalLabel">Payment Milestone Criteria</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body task_preview_table_list">
                <div class="table-responsive">
                    <table class="table table-hover table-sm list_of_customer_table" id="listMilestoneCriteria">
                        <thead>
                            <tr>
                                <th width="8%" class="">Criteria</th>
                                <th width="12%" class="">Milestone Level</th>
                                <th class="">Task/Activities </th>
                                <th width="13%" class="">Monitor Progress</th>
                                <th width="17%" class="">Required Progress(in %)</th>
                                <th width="16%" class="">Actual Progress(in %)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                               <td width="8%" class="">1</td>
                               <td width="12%" class="">Task</td>
                               <td class="text-left">Site Identification of Number</td>
                               <td width="13%" class="">Physical</td>
                               <td width="17%" class="">34</td>
                               <td width="16%" class="">11</td>
                            </tr>
                            <tr>
                               <td width="8%" class="">2</td>
                               <td width="12%" class="">Activity</td>
                               <td class="text-left">Site Identification of Number</td>
                               <td width="13%" class="">Physical</td>
                               <td width="17%" class="">34</td>
                               <td width="16%" class="">11</td>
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
    $(document).ready( function() {
        $(".dropify-message p").text("Click or drag and drop a file here");
    });
    $('.dropify').dropify();
</script>
<script>
    /** Get project milestone here ******************/	
    $(document).on('change','#project_id',function() {
        var project_id = $('#project_id').val();
        var action_on='project_change';
        $.ajax({
            type: "POST",
            url: "<?php echo base_url('ProjectInvoice/pro_milestone_ajax'); ?>",
            data:{project_id:project_id, action_on:action_on},
            success: function(response){
                response = JSON.parse(response);
                $('#project_cost').val(response.pro_cost_allocated);
                $('#milestone_per').val('');
                $('#milestone_payable_amount').val('');
                //$('#fund_milestone_id').html(response.proMilestoneList);
                $('#milestone_based_add_row').html(response.proMilestoneList);
                var maxSelectPaymentMilestoneRows = $('#fund_milestone_id > option').length;
                $('#maxSelectPaymentMilestoneRows').val(maxSelectPaymentMilestoneRows);
            }
        })
        
    });
    
    
    /** Add Remove milestone based html here **/
    $(document).on('click','.mile_based_add',function() {
        
        var maxSelectPaymentMilestoneLength = $('body').find('.milestone_based_cls').length;
        var maxSelectPaymentMilestoneRows = ((parseFloat($('#maxSelectPaymentMilestoneRows').val()))-1);
        if(maxSelectPaymentMilestoneLength>=maxSelectPaymentMilestoneRows){
            var msg = 'Add maximum '+ maxSelectPaymentMilestoneRows +' payment milestone rows only';
            swal('', msg, 'error');
            return false;
        }
        
        var project_id = $('#project_id').val();
        var action_on='add_more';
        $.ajax({
            type: "POST",
            url: "<?php echo base_url('ProjectInvoice/pro_milestone_ajax'); ?>",
            data:{project_id:project_id, action_on:action_on},
            success: function(response){
                response = JSON.parse(response);
                //$('#milestone_based_add_row').html(response.proMilestoneList);
                $("#milestone_based_add_row").append(response.proMilestoneList);
                $('body').find('.mile_based_add').show();
                $('body').find('.mile_based_remove').show();
                $('body').find('.mile_based_add:not(:last)').hide();
                //$('body').find('.mile_based_remove:last').hide();
                $(".mile_based_sr").each(function(index, el) {
                    $(this).text((index+1)); // put serial number here
                }); 
                
            }
        })
        
    });
    
    
    $(document).on('click','.mile_based_remove',function(){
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
    
    function uniqid(){
        //return Math.random().toString(16).slice(2)+(new Date()).getTime();
        return (new Date()).getTime();
    }
	
    var parentDivT;
    /** Get milestone percentag ammount ******************/	
    $(document).on('change','#fund_milestone_id',function() {
        var fund_milestone_id = $(this).val();
        var project_cost = $('#project_cost').val();
        var project_id = $('#project_id').val();
        
        var parentDiv = $(this).parents("#milestone_based_tbl");
        //parentDivT = parentDiv;
        //console.log(parentDiv);
        if(fund_milestone_id){
            $.ajax({
                type: "POST",
                url: "<?php echo base_url('ProjectInvoice/pro_milestone_cost_ajax'); ?>",
                data:{fund_milestone_id:fund_milestone_id,project_cost:project_cost,project_id:project_id},
                success: function(response){
                    response = JSON.parse(response);
                    //$('#milestone_per').val(response.milestone_per);
                    //$('#milestone_payable_amount').val(response.milestone_payable_amount);
                    $(parentDiv).find('#milestone_criteria_error').val(response.criteria_error);
                    $(parentDiv).find('#milestone_payable_amount').val(response.milestone_payable_amount);
                }
            })
        }else{
			$(parentDiv).find('#milestone_payable_amount').val('');
		}			
    });
    
    
    /***  Add total net cost here  ************************/
    $(document).on('change', '.net_amount', function(){
        var total_net_amount = 0;
        var net_amount = $('.net_amount');
        $.each(net_amount, function(i, v) {
            total_net_amount = parseFloat(total_net_amount) + parseFloat(($(v).val() != '') ? $.trim($(v).val()) : 0);
        })
        $('#total_net_amount').val(total_net_amount);	
        InvoiceTotalAmount();
    });
    // $(document).on('change','#taxes',function() {
    // InvoiceTotalAmount();
    // });
    $(document).on('change', '.tax_amount', function(){
        var total_tax_amount = 0;
        var tax_amount = $('.tax_amount');
        $.each(tax_amount, function(i, v) {
            total_tax_amount = parseFloat(total_tax_amount) + parseFloat(($(v).val() != '') ? $.trim($(v).val()) : 0);
        })
        $('#taxes').val(total_tax_amount);	
        InvoiceTotalAmount();
    });
    
    function InvoiceTotalAmount(){
        var total_net_amount = parseFloat($('#total_net_amount').val());
        var taxes = parseFloat($('#taxes').val());
        var total_amount=0;
        if(total_net_amount>0){ total_amount=total_amount+total_net_amount; }
        if(taxes>0){ total_amount=total_amount+taxes; }
        $('#total_amount').val(total_amount);
    }
    
    
    $(document).on('click','.dropify-clear',function() {
         $('#download_invoice').html('');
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
        
        if(save_status == 2 || save_status == 3){
            var is_form_valid = checkValidation();
            }else{
            var is_form_valid = true;
        }
        if(is_form_valid){
            if(save_status == 2 || save_status == 3){
                var is_form_valid = checkReturnInvoiceValidation();
            }
        }
        //return false;
        if(is_form_valid)
        {                                                    
            $("#loader_icon").show();
            $("#saveInvoiceBtn").hide();
            //return false;
            $.ajax({
                type: "POST",
                url: "<?php echo base_url('ProjectInvoice/submit_invoice'); ?>",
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
                    $("#saveInvoiceBtn").show();
                }
            });
        }
        
    });
	
	
	function criteriaModal(fund_milestone_id){
         var project_id = $('#project_id').val();
       // alert(fund_milestone_id);
		if(fund_milestone_id!='' && project_id!=''){
            $.ajax({
                type: "POST",
                url: "<?php echo base_url('ProjectInvoice/pro_milestone_criteria_modal'); ?>",
                data:{fund_milestone_id:fund_milestone_id,project_id:project_id},
                success: function(response){
                    response = JSON.parse(response);
					$('#previewTask').modal('show');
					$('#listMilestoneCriteria').html(response.criteria_html);
                }
            })
        }
    }
    
    function checkValidation(){
        var is_form_valid = true;
        var invoice_date = $('#invoice_date').val();
        var project_id = $('#project_id').val();
        var fund_milestone_id = $('#fund_milestone_id').val();
        var milestone_payable_amount = $('#milestone_payable_amount').val();
        var total_net_amount = $('#total_net_amount').val();
        var taxes = $('#taxes').val();
        var invoice_desc = $('#invoice_desc').val();
        var invoice_doc = $('#invoice_doc').val();
        var project_cost = parseFloat($('#project_cost').val());
        var total_amount = parseFloat($('#total_amount').val());
        if(invoice_date==''){
            $('#invoice_date').addClass('is-invalid').focus();
            $('#err_invoice_date').text('Please select a date');
            is_form_valid = false;
            return false;
            }else{
            $('#invoice_date').removeClass('is-invalid');
            $('#err_invoice_date').text('');
        }
        if(project_id==''){
            $('#project_id').addClass('is-invalid').focus();
            $('#err_project_id').text('Please select a project');
            is_form_valid = false;
            return false;
            }else{
            $('#project_id').removeClass('is-invalid');
            $('#err_project_id').text('');
        }
        
        
        if(taxes==''){
            // $('#taxes').addClass('is-invalid').focus();
            // $('#err_taxes').text('Please enter taxes');
            // is_form_valid = false;
            // return false;
            // }else{
            // $('#taxes').removeClass('is-invalid');
            // $('#err_taxes').text('');
        }

        
        var fund_milestone_id = $('select[name="fund_milestone_id[]"]');
		var milestone_criteria_error = $('input[name="milestone_criteria_error[]"]');
        var milestone_payable_amount = $('input[name="milestone_payable_amount[]"]');
        var net_amount = $('input[name="net_amount[]"]');
        var tax_amount = $('input[name="tax_amount[]"]');
        var total_milestone_payable_amount=0;
        var fundMilestoneIds=[];
        $.each(net_amount,function(i,v){
            if($(fund_milestone_id).eq(i).val()==''){
                $(fund_milestone_id).eq(i).focus();
                $(fund_milestone_id).eq(i).parents('.level-box').slideDown();
                $(fund_milestone_id).eq(i).parent().find('#err_fund_milestone_id').html('Please select milestone name');
                is_form_valid = false;
                return false;
                }else{
                $(fund_milestone_id).eq(i).parent().find('#err_fund_milestone_id').text('');
            }
			 if($(milestone_criteria_error).eq(i).val()==1){
                $(fund_milestone_id).eq(i).focus();
                $(fund_milestone_id).eq(i).parents('.level-box').slideDown();
                $(fund_milestone_id).eq(i).parent().find('#err_fund_milestone_id').html('You cannot create invoice. Criteria for this milestone is not fulfilled <button type="button" class="btn btn-primary fundicon" onclick="criteriaModal('+ $(fund_milestone_id).eq(i).val() +')" ><i class="fas fa-info-circle"></i></button>');
                is_form_valid = false;
                return false;
                }else{
                $(fund_milestone_id).eq(i).parent().find('#err_fund_milestone_id').text('');
            }
            //fruits.includes("Banana")
            if(fundMilestoneIds.includes($(fund_milestone_id).eq(i).val())){
                $(fund_milestone_id).eq(i).focus();
                $(fund_milestone_id).eq(i).parents('.level-box').slideDown();
                $(fund_milestone_id).eq(i).parent().find('#err_fund_milestone_id').text('This milestone is already selected');
                is_form_valid = false;
                return false;
                }else{
                $(fund_milestone_id).eq(i).parent().find('#err_fund_milestone_id').text('');
                fundMilestoneIds.push($(fund_milestone_id).eq(i).val());
            }
            if($(milestone_payable_amount).eq(i).val()==''){
                $(milestone_payable_amount).eq(i).focus();
                $(milestone_payable_amount).eq(i).parents('.level-box').slideDown();
                $(milestone_payable_amount).eq(i).parent().find('#err_fund_milestone_id').text('Please select milestone name');
                is_form_valid = false;
                return false;
                }else{
                $(milestone_payable_amount).eq(i).parent().find('#err_fund_milestone_id').text('');
            }
            if($(net_amount).eq(i).val()==''){
                $(net_amount).eq(i).focus();
                $(net_amount).eq(i).parents('.level-box').slideDown();
                $(net_amount).eq(i).parent().find('#err_net_amount').text('Please enter base amount');
                is_form_valid = false;
                return false;
                }else{
                $(net_amount).eq(i).parent().find('#err_net_amount').text('');
            }
            
            if(parseFloat($(net_amount).eq(i).val()) > parseFloat($(milestone_payable_amount).eq(i).val())){
                $(net_amount).eq(i).focus();
                $(net_amount).eq(i).parents('.level-box').slideDown();
                $(net_amount).eq(i).parent().find('#err_net_amount').text('Base amount should be less than milestone payable amount');
                is_form_valid = false;
                return false;
                }else{
                $(net_amount).eq(i).parent().find('#err_net_amount').text('');
            }
            
            if($(tax_amount).eq(i).val()==''){
                $(tax_amount).eq(i).focus();
                $(tax_amount).eq(i).parents('.level-box').slideDown();
                $(tax_amount).eq(i).parent().find('#err_tax_amount').text('Please enter taxes');
                is_form_valid = false;
                return false;
                }else{
                $(tax_amount).eq(i).parent().find('#err_tax_amount').text('');
            }
            if(parseFloat($(milestone_payable_amount).eq(i).val()) != (parseFloat($(net_amount).eq(i).val())+ parseFloat($(tax_amount).eq(i).val()))){
                $(net_amount).eq(i).focus();
                $(net_amount).eq(i).parents('.level-box').slideDown();
                $(net_amount).eq(i).parent().find('#err_net_amount').text('Milestone payable amount should be equal to base amount + taxes');
                is_form_valid = false;
                return false;
                }else{
                $(net_amount).eq(i).parent().find('#err_net_amount').text('');
            }
            
            
            //console.log(parseFloat($(milestone_payable_amount).eq(i).val()));
            total_milestone_payable_amount = parseFloat(total_milestone_payable_amount) + parseFloat(($(milestone_payable_amount).eq(i).val() != '') ? $.trim($(milestone_payable_amount).eq(i).val()) : 0);
        });
        
        if(!is_form_valid){
            return false;
        }
        
        
        var sum_cost=0;
        total_net_amount = parseFloat(total_net_amount);
        if(total_net_amount>0){ sum_cost = (sum_cost+total_net_amount); }
        if(taxes>sum_cost){
            $('#taxes').addClass('is-invalid').focus();
            $('#err_taxes').text(' Taxes cannot be greater than sum of base amount');
            is_form_valid = false;
            return false;
            }else{
            $('#taxes').removeClass('is-invalid');
            $('#err_taxes').text('');
        }
        
        total_milestone_payable_amount = parseFloat(total_milestone_payable_amount);
        if(total_amount>total_milestone_payable_amount){
            // $('#total_amount').addClass('is-invalid').focus();
            // $('#err_total_amount').text('Invoice Amount cannot be greater than Milestone payable amount');
            // is_form_valid = false;
            // return false;
            // }else{
            // $('#err_total_amount').removeClass('is-invalid');
            // $('#err_taxes').text('');
        }
        
        
        if(total_net_amount>project_cost){
           // $('#invoice_desc').addClass('is-invalid').focus();
            $('#err_net_amount').text('Invoice Amount cannot be greater than Project  Cost');
            is_form_valid = false;
            return false;
            }else{
           // $('#invoice_desc').removeClass('is-invalid');
            $('#err_net_amount').text('');
        }
		
		if(total_net_amount==0){
           // $('#invoice_desc').addClass('is-invalid').focus();
            $('#err_net_amount').text('Base amount needs to be greater than 0');
            is_form_valid = false;
            return false;
            }else{
           // $('#invoice_desc').removeClass('is-invalid');
            $('#err_net_amount').text('');
        }
		
        
        if(invoice_desc==''){
            $('#invoice_desc').addClass('is-invalid').focus();
            $('#err_invoice_desc').text('Please enter description');
            is_form_valid = false;
            return false;
            }else{
            $('#invoice_desc').removeClass('is-invalid');
            $('#err_invoice_desc').text('');
        }
        if(invoice_doc==''){
            //$('#invoice_doc').addClass('is-invalid').focus();
            $('#err_invoice_doc').text('Please upload invoice file');
            is_form_valid = false;
            return false;
            }else{
            //$('#invoice_doc').removeClass('is-invalid');
            $('#invoice_doc').text('');
        }
        
        
        return is_form_valid;
    }
    
    function checkReturnInvoiceValidation(){
        
        var is_form_valid = true;
        var rejection_type = $('input[name="rejection_type[]"]');
        var clarification_comment = $('input[name="clarification_comment[]"]');
        var clarification_doc_name = $('input[name="clarification_doc_name[]"]');
        //console.log(rejection_type);
        $.each(rejection_type,function(i,v){
            //console.log($(clarification_comment).eq(i).val());
            if($(rejection_type).eq(i).val()=='1' || $(rejection_type).eq(i).val()=='3'){ console.log(1111);
                if($(clarification_comment).eq(i).val()==''){
                    $(clarification_comment).eq(i).focus();
                    $(clarification_comment).eq(i).parents('.level-box').slideDown();
                    $(clarification_comment).eq(i).parent().find('#err_clarification_comment').text('Please enter description');
                    //console.log($(rejection_type).eq(i).val());
                    //console.log($(clarification_comment).eq(i).parent());
                    is_form_valid = false;
                    return false;
                    }else{
                    $(clarification_comment).eq(i).parent().find('#err_clarification_comment').text('');
                }
            }
            
            if($(rejection_type).eq(i).val()=='2' || $(rejection_type).eq(i).val()=='3'){
                if($(clarification_doc_name).eq(i).val()==''){
                    $(clarification_doc_name).eq(i).focus();
                    $(clarification_doc_name).eq(i).parents('.level-box').slideDown();
                    $(clarification_doc_name).eq(i).parent().find('#err_clarification_doc').text('Please upload document');
                    
                    is_form_valid = false;
                    return false;
                    }else{
                    $(clarification_doc_name).eq(i).parent().find('#err_clarification_doc').text('');
                }
            }
            
        });
        return is_form_valid;
    }
    
    
    /** Upload clarification Invoice document here  ******/	
    $(document).on('change','#clarification_doc',function() {
        var elements = $(this);
        var rejection_id = $(this).attr('data-rejection_id');
        var clarification_doc = $(this).val().split('.').pop().toLowerCase();
        //console.log(tender_document);
        if($.inArray(clarification_doc, ['PDF','pdf','DOC','doxs','docx','doc']) == -1 && $('#clarification_doc').val()!='') {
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
            formData.append('document_type',clarification_doc);
            $.ajax({
                type: "POST",
                url: "<?php echo base_url('ProjectInvoice/uploadRejectionDoc'); ?>",
                data: formData,
                mimeType: "multipart/form-data",
                contentType: false,
                cache: false,
                processData: false,
                success: function(response)
                {
                    $('#clarification_doc_id_'+rejection_id).html(response);
                    //$('#err_invoice_doc').text('');
                }
            })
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
</script>
<script>
    $(document).ready(function(){
        $('[data-toggle="tooltip"]').tooltip();   
    });
    
    
    /** Add Remove other and html here **/
    var payment_milestones_tbl = '<tr class="other_milestone"><th width="5%" scope="col" class="other_mile_sr">1</th><td width="21%" scope="col"><select class="activity_critical form-control" name="" id=""><option value="" selected=""> --select-- </option><option value="15"> Janpath Activity Program</option><option value="41"> KG Marg</option><option value="49"> MP Chambers</option><option value="1"> New Parliament Building</option><option value="48"> Prime Minister Residence (PMR)</option><option value="50"> SPG</option> <option value="46"> Vice President Residence (VPR)</option> </select> <div class="err_cls_txt" id="err_pay_milestone_name"></div></td><td width="33%" scope="col"><input type="text" name="pay_milestone_desc[]" placeholder="" class="form-control pay_milestone_desc"><div class="err_cls_txt" id="err_pay_milestone_desc"></div></td><td width="20%" scope="col"><div class="d-flex"><div class="col-lg-3 Upload_cloud" id="divPropertyDoc"><input type="file" id="property_tax_doc" accept=".doc,.docx,.pdf" class="dropify ml-5"></div><div class="rightDataDms col-lg-9"><div class="row" id="scroll_section_images"><div id="div1"><ul class="d-flex"><li><i class="fa fa-file-word mr-3" aria-hidden="true"></i><i class="fa fa-times" aria-hidden="true"></i></li><li><i class="fa fa-file-word" aria-hidden="true"></i><i class="fa fa-times" aria-hidden="true"></i></li></ul></div></div></div></div><div class="err_cls_txt" id="err_pay_milestone_per"></div></td><td width="6%"  scope="col" class="treeview__level-btns sub_task_floors"><div class="btn btn-default btn-sm level-add mile_add tool_tip_hov" ><span class="fa fa-plus"><div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;"><div class="tooltips_hover"><div class="tooltiptext" style="border-radius: 4px; width: 85px;  top: 22px; left: 0!important; font-size: 12px; background: #000; padding: 5px;">Add </div></div></div></span></div><div class="btn btn-default btn-sm level-remove mile_remove tool_tip_hov" style="display:none"><span class="fa fa-trash text-danger"><div class="Delete_txt_tool" style="right: 29px!important;top: 0px!important;left:0px !important;"><div class="tooltips_hover"><div class="tooltiptext" style="border-radius: 4px; width: 95px; top: 22px; left: 0!important; font-size: 12px; padding: 5px; background: #000;">Delete </div></div></div></span></span></div></td></tr>';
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
</script>
<script>$(document).ready(function(){

    $(".dropify-message .file-icon p").text("Click to upload a file");

});</script>
</body>
</html>                                        