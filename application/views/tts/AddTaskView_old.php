<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title><?php if(isset($edit_task)) { echo "Update Ticket"; } else{ echo "Create Ticket"; } ?></title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <?php $this->load->view('common/dashhead');?>
        
        <!-- Summernote css -->
        <link href="<?=base_url('assets/tts/css/summernote-bs4.min.css');?>" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        
        <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">
        
        
        <style type="text/css">
        .uploadDocDropify .dropify-wrapper .dropify-preview {
			background: #f1f1f1;
			border: 1px solid #d2d2d2;
			width: 100%;
		}
            .uploadDocDropify .dropify-wrapper .dropify-preview .dropify-infos .dropify-infos-inner p {
            font-size: 11px;
            color: black;
            white-space: unset;
            line-height: 13px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            margin-top: -1px;
            margin-left: -36px;
            }
            .uploadDocDropify .dropify-wrapper .dropify-preview .dropify-infos {
               opacity: 1;
                background: none;
                left: 50px;
                width: 80%;
                top: -1px;
            }
            
            .uploadDocDropify .dropify-wrapper .dropify-clear::after {
            content: "\f00d";
            font-family: 'Font Awesome 5 Free';
            color: white;
            width: 14px;
            height: 13px;
            display: block;
            font-size: 10px;
            position: absolute;
            top: -15px;
            left: -122px;
            background: red;
            z-index: 999999 !important;
            border-radius: 10px;
            line-height: 16px;
            }
            .uploadDocDropify .dropify-wrapper .dropify-clear {
            left: unset;
            position: absolute;
            opacity: 1;
            border: none;
            font-size: 0px;
            padding: 0px;
            width: 12%;
            right: 69px;
            top: 16px;
            }
.uploadDocDropify .dropify-wrapper .dropify-preview img {
    left: 4px;
    position: absolute;
    width: 33px;
    height: 33px;
}
            .uploadDocDropify .dropify-wrapper .dropify-preview .dropify-infos .dropify-infos-inner p {
                  margin-right: 0px;
                  margin-left: 0px;
            }

            .uploadDocDropify .dropify-wrapper .dropify-preview .dropify-infos .dropify-infos-inner {
                  padding: 0px 12px;
            }
            .dropify-wrapper.has-error .dropify-message .dropify-error, .dropify-wrapper.has-preview .dropify-clear {
                  display: block;
            }
            
            input#tts_task_document {}
            
            button.dropify-clear {
            /* color: red; */
            }
            
            
            .onlyjpg {
            margin-left: -150px;
            z-index: 25;
            margin-top: 10px !important;
            display:none;
            }
            .form-control:disabled{
            background-color: #eee !important;
            }
            select {
            border: 1px solid #3c0447 !important;
            border-radius: 5px !important;
            }
            textarea {
            border: 1px solid #3c0447 !important;
            border-radius: 5px !important;
            }
            
            .remarks-history {
            width: 100%;
            border:1px solid #3c0447 !important;
            padding: 15px;
            padding-bottom: 20px;
            max-height: 212px;
            overflow-y: scroll;
            background: #f7f7f7 !important;
            border: 1px solid #50a5f1;
            border-radius: 0px 0px 5px 5px;
            height: 192px;
            }
            a.btn-raised {
            color: #ff9f00 !important;
            }
            input.btn.btn-primary.createNewTask {
            
            margin-bottom: -20px;
            }
            
            .remarks-history #remark-list{
            padding-left: 0;
            }
            .Ticket.History {
            background: #3c0447 !important;
            color: white !important;
            border-radius: 10px 10px 0px 0px;
            }
            
            
            #remark-list li.comment{
            border-bottom: 1px dashed #ccc;
            margin-bottom: 10px;
            margin-right: 10px;
            }
            #remark-list li.comment:last-child{
            border-bottom: 0;
            }
            
            .remarks-history ul#remark-list li:last-child{
            position: absolute;
            bottom: 1px;
            right: 18px;
            left: 1px;
            background: #f9f8f8;
            padding-top: 9px;
            padding-bottom: 9px;
            border-radius: 0px 0px 10px 10px !important;
            }
            
            .slidebox.active .single_project_report h4.card-title {
            background:#6a0d0c !important;
            padding: 12px 0;
            color: #fff;
            margin-bottom: 15px;
            }
            .user_img img {
            width: 30px;
            border: 1px solid #ccc;
            border-radius: 20px;
            }
            
            #remark-list {
            list-style: none;
            padding-left: 25px;
            }
            
            
            i.fa-times.active {
            right: 9px;
            box-shadow: none;
            border: 1px solid #000;
            border-radius: 22px;
            top: 9px;
            width: 25px;
            height: 25px;
            line-height: 25px;
            text-align: center;
            font-size: 15px;
            padding: 0;
            }
            .user_img {
            float: left;
            width: 40px;
            position: relative;
            top: 3px;
            }
            hr.Projecthr {
            border: 1px solid #ff9f00;
            z-index: 0;
            margin-top: -24px;
            width: 74%;
            margin-left: 121px;
            }
            input#tts_task_due_date {
            border-radius: 5px;
            }
            .card {
            margin-bottom: 24px;
            -webkit-box-shadow: 0 .75rem 1.5rem rgba(18,38,63,.03);
            box-shadow: none !important;
            background: none !important;
            }
            .custom-file-control, .form-control, .is-focused .custom-file-control, .is-focused .form-control {
            background: white !important;
            }
            input.form-control {
            font-size: 12px !important;
            box-shadow: 0 3px 5px 4px #dcdcdc !important;
            border: 1px solid #3c0447 !important;
            }
            .custom-file-label {
            position: absolute;
            top: 0;
            right: 0;
            left: 0;
            z-index: 1;
            height: calc(1.5em + .94rem + 2px);
            padding: .47rem .75rem;
            font-weight: 400;
            line-height: 1.5;
            color: #495057;
            background: none !important;
            border: none;
            border-radius: .25rem;
            margin-left: 100px;
            }
            .custom-file-label::after {
            display:none;
            }
            i.fas.fa-paperclip {
            color: #005cae;
            }
            label.custom-file-label.selected::before {
            font-family: 'Font Awesome 5 Free';
            content: "\f1c5 ";
            color: #005caf !important;
            margin-right: 6px;
            font-size: 21px;
            margin-left: -100px;
            }
            input.form-control {
            font-size: 12px !important;
            box-shadow: none !important;
            border: 1px solid #3c0447 !important;
            }
            /* i.far.fa-calendar-alt.prefix2 {
            position: relative;
            top: 11px;
            left: 33px;
            z-index: 1;
            }*/
            .alert-primary {
            color: #2c3978;
            background-color: #dde2fa;
            border-color: #cfd6f8;
            padding: 3px;
            margin-top: 8px !important;
            }
            .taskCreatedtTd .col-form-label {
            padding-left: 0px;
            }
            
            .input-daterange.datePicker.input-group.duedatepicker {
            background: white;
            font-size: 12px !important;
            box-shadow: none !important;
            border: 1px solid #3c0447 !important;
            border-radius: 5px;
            align-items: center;
            padding-left: 12px;
            /* width: 154px; */
            }
            
            .duedatepicker  input {
            border: none !important;
            background: none;
            }
            
            input#tts_task_due_date {
            text-align: left;
            }
            .custom-file-input {
            width: 20%;
            }
            
            label.custom-file-label {
            width: 15%;
            margin-left: 0px;
            margin-bottom: 0px;
            }
            .btn-primary:hover{
            border: none !important;
            }
            .btn-primary{
            border: none !important;
            }
            .col-form-label {
            padding-left: 0px;
            }
.remarks-history ul#remark-list li:last-child {
    background:#6a0d0c !important;
    color: white !important;
    border-radius: 27px !important;
    padding: 3px;
    margin: 0px 223px;
    margin-bottom: 12px;
}
.remarks-history ul#remark-list li:last-child {
    width: 93px;
}
            
            li.viewallbtnyel a {
            color: white !important;
            }
            
            .remarks-history #remark-list {
            }
            
            .remarks-history {height: 224px;max-height: 240px;}
            
            .downloadDocIcon::before {
            content: "\f019";
            font-family: 'Font Awesome 5 Free';
            font-size: 12px;
            padding-right: 8px;
            font-weight: 800;
            text-align: center;
            width: 135px;
            }
            
            .downloadDocIcon {
            margin-top: 30px !important;
            display: block;
            position: relative;
            top: -29px;
            right: 1px;
            font-weight: 500 !important;;
            }
            .updateprogress2 hr.Projecthr{
            width: 100%;
            left: 0px;
            margin-left: 0px;
            top: 7px;
            position: relative;
            } 
            span.upProg {
            background: #f1f1f1;
            z-index: 1;
            position: relative;
            padding-right: 8px;
            }
            label#File_Name_Upload {
            position: absolute;
            top: 13px;
            left: 40px;
            z-index: 9999999;
            color: black !important;
            }
            span.Only {
			margin-top: -35px;
			}
			.dropify-wrapper{
			background: none !important;
			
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
                width: 250px;
            }
            
            .dropify-message {
            margin: 0px !important;
            left: 0px !important;
            top: 18px !important;
            width: 168px;
            }
            
            
			.dropify-wrapper.has-preview {
			margin-left: -3px;
			}
            
            .dropify-wrapper .dropify-message p.dropify-error {
            display: none !important;
            }
            
            .dropify-wrapper .dropify-message span.file-icon {
            display: flex;
            }
            .uploadDocDropify .dropify-wrapper .dropify-message p {
            margin-top: 0px;
            font-size: 12px;
            line-height: 17px;
            }
            
            .uploadDocDropify .dropify-wrapper .dropify-message p {
    margin-top: 8px;
    font-size: 12px;
    line-height: 17px;
    color: black;
}
            
            p.dropify-infos-message {
            display: none !important;
            }
            
            
            .dropify-font-upload:before, .dropify-wrapper .dropify-message span.file-icon:before {
            content: "\f0ee";
            font-family: fontawesome;
            color: #ff9f00;
            
            }
			
			.dropify-wrapper .dropify-preview .dropify-render i {
			font-size: 49px;
			left: 20px;
			top: 19px;
			}
			.dropify-wrapper .dropify-preview{background-color: #f1f1f1;padding: 2px;}
			.dropify-wrapper .dropify-preview .dropify-render .dropify-extension {
			font-size: 7px;
			left: 20px;
			top: 16px;
			}
			
			.dropify-preview {}
			
			.image-upload.text-left {
			width: 59px;
			display: flex;
			}
			
			.dropify-message {
			width: 100% !important;
			}
			
			.dropify-wrapper .dropify-clear {
			font-size: 8px;
			padding: 0px 4px;
			margin: 0px;
			top: 8px;
			left: 5px;
			right: 4px;
			}
			.dropify-message {
			position: relative;
			top: 260% !important;
			}
			
            .dropify-wrapper .dropify-message {
			position: relative;
			top: 50% !important;
			-webkit-transform: translateY(-50%);
			transform: translateY(-50%);
			}
            
            body[data-layout=horizontal] .page-content {
    padding: calc(15px + 24px) calc(24px / 2) 60px calc(24px / 2)!important;
    /* padding-bottom: 39px; */
}
            
        </style>
        
    </head>
    <body>
        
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
            
            <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="main-content">
                
                <div class="page-content">
                    <div class="container-fluid">
                        
                        
                        <!-- start page title -->
                        
                        <div class="projectline topspace-20">
                            <div class="page-title-box d-flex align-items-center justify-content-between">
                                <h4 class="mb-0 font-size-18"><?php if(isset($edit_task)) { echo 'Update Ticket'; } else {  echo 'Create Ticket'; } ?>  </h4>
                                
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="<?=base_url('dashboard')?>">Home</a></li>
                                        <?php if(isset($edit_task)) { ?>
                                            <li class="breadcrumb-item"><a href="<?=base_url('tts/task/ttstaskslist')?>">Ticket List</a></li>
                                            <?php } else{ ?>
                                            <li class="breadcrumb-item"><a href="<?=base_url('taskactivity/projectprogress?page=assigntts')?>">Assign ATS Ticket</a></li>
                                        <?php } ?>
                                        <li class="breadcrumb-item active"><?php if(isset($edit_task)) { echo 'Update Ticket'; } else {  echo 'Create Ticket'; } ?></li>
                                    </ol>
                                </div>
                                <hr class="Projecthr">
                                
                            </div>
                        </div>
                        
                        
                        <!-- end page title -->
                        
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body bg-gray pt-2">
                                        <form id="" class="float-none"  action="<?=base_url('tts/task/insertAndUpdateTask');?>" method="POST" onsubmit="return validateForm()" enctype='multipart/form-data'>
                                            
                                            <input type="hidden" name="tts_task_id" value="<?php if(isset($edit_task)) {echo $edit_task->tts_task_id;}?>">
                                            <div class="row form-group mb-3 taskCreatedtTd">
                                                <div class="col-md-6">
                                                    <label for="taskname" class="col-form-label col-lg-4">Project</label>
                                                    <div class="form-group">
                                                        <select class="form-control" name="project_id" id="project_id" required="" <?php if(isset($edit_task) && !userPermission('update_tts_task')){ echo 'disabled'; } ?> >
                                                            <option value="0" selected="">Select Project</option>
                                                            
                                                            <?php if (isset($projects)) {
                                                                foreach ($projects as $project) { ?>
                                                                <option data-project-type="<?=$project->project_type; ?>" value="<?=$project->project_id ;?>" <?php if(isset($edit_task) && $edit_task->project_id == $project->project_id) echo 'selected'; ?>><?=$project->project_title;?></option>
                                                            <?php } } ?>
                                                            
                                                            
                                                            
                                                            
                                                        </select>
                                                        
                                                        <span id="error_project_id" class="text-danger"></span>
                                                        
                                                    </div>
                                                </div>
                                                <div class="col-md-6 track-dropdown <?php if(isset($project_tracks)){ echo 'dropdown-active'; } ?>" <?php if(isset($project_tracks)){ echo 'style="display: block"'; }else{ echo 'style="display: none"'; } ?> >
                                                    <label for="taskname" class="col-form-label col-lg-4">Track name</label>
                                                    <div class="form-group">
                                                        <select class="form-control" name="project_track_id" id="project_track_id" onchange="changeTrack(this)" <?php if(isset($edit_task) && !userPermission('update_tts_task')){ echo 'disabled'; } ?>>
                                                            <option value="0" selected="">Select Track</option>
                                                            <?php
                                                                if (isset($project_tracks) && !empty($project_tracks))
                                                                {
                                                                    foreach ($project_tracks as $project_track)
                                                                    { ?>
                                                                    <option value="<?=$project_track->project_track_id; ?>"  <?php if(isset($edit_task) && $edit_task->project_track_id == $project_track->project_track_id) echo 'selected'; ?>  ><?=$project_track->project_track_title; ?></option>
                                                                    <?php
                                                                    } } ?>
                                                        </select>
                                                        <span id="error_project_track_id" class="text-danger"></span>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-6 tasks-dropdown <?php if(isset($project_tasks)){ echo 'dropdown-active'; } ?>" <?php if(isset($project_tasks)){ echo 'style="display: block;display: block;"'; }else{ echo 'style="display: none;display: block;margin-top:0px;"'; } ?>  >
                                                    
                                                    <label for="taskname" class="col-form-label col-lg-4">Task Reference</label>
                                                    <div class="form-group">
                                                        <select class="form-control"  name="project_task_id" id="project_task_id" <?php if(isset($edit_task) && !userPermission('update_tts_task')){ echo 'disabled'; } ?> >
                                                            <option value="0" selected="">Select Task</option>
                                                            <?php
                                                                if (isset($project_tasks) && !empty($project_tasks))
                                                                {
                                                                    foreach ($project_tasks as $project_task)
                                                                    { ?>
                                                                    <option  <?php if(isset($edit_task) && $edit_task->project_task_id == $project_task->project_task_id) echo 'selected'; ?> value="<?=$project_task->project_task_id; ?>"><?=$project_task->task_title; ?></option>
                                                                    <?php
                                                                    } } ?>
                                                        </select>
                                                        <span id="error_project_task_id" class="text-danger"></span>
                                                    </div>
                                                    
                                                </div>
                                                
                                                <div class="col-md-6 agency-dropdown <?php if(isset($project_tasks)){ echo 'dropdown-active'; } ?>" <?php if(isset($project_tasks)){ echo 'style="display: block;display: block;margin-top: -10px;"'; }else{ echo 'style="display: none;display: block;margin-top: -10px;"'; } ?>>
                                                    
                                                    <label for="taskname" class="col-form-label col-lg-4">Agency Name</label>
                                                    <div class="form-group">
                                                        <select class="form-control" name="agency_id" id="agency_id"  <?php if(isset($edit_task) && !userPermission('update_tts_task')){ echo 'disabled'; } ?> >
                                                            <option value="0">Select Agency</option> 
                                                            <?php if (isset($agencies) && !empty($agencies)) {
                                                                foreach ($agencies as $agency) {
                                                                    
                                                                ?>
                                                                <option value="<?=$agency->agency_id;?>"  <?php if(isset($edit_task) && $edit_task->agency_id == $agency->agency_id) echo 'selected'; ?>   ><?=$agency->agency_name;?>
                                                                </option>
                                                                <?php }
                                                            } ?> 
                                                        </select>
                                                        <span id="error_project_agency_id" class="text-danger"></span>
                                                    </div>
                                                    
                                                    
                                                </div>
                                                
                                                <div class="col-md-3 users-dropdown <?php if(isset($project_tasks)){ echo 'dropdown-active'; } ?>" <?php if(isset($project_tasks)){ echo 'style="display: block;display: block;margin-top: -10px;"'; }else{ echo 'style="display: none;display: block;margin-top: -10px;"'; } ?>>
                                                    <label for="taskname" class="col-form-label col-lg-6">Assign to User</label>
                                                    <div class="form-group">
                                                        <select class="form-control" name="tts_task_assigned_to" id="tts_task_assigned_to"  <?php if(isset($edit_task) && !userPermission('update_tts_task')){ echo 'disabled'; } ?>>
                                                            <option value="0" selected="">Select Assigned To</option>
                                                            <?php
                                                                if (isset($users) && !empty($users))
                                                                {
                                                                    foreach ($users as $user)
                                                                    { ?>
                                                                    <option value="<?=$user->user_id; ?>" <?php if(isset($edit_task) && $edit_task->tts_task_assigned_to == $user->user_id) echo 'selected'; ?>  ><?=$user->user_full_name.' - ('.$user->user_designation.')';?></option>
                                                                    <?php
                                                                    } } ?>
                                                        </select>
                                                        <span id="error_tts_task_assigned_to" class="text-danger"></span>
                                                    </div>
                                                </div>
												<div class="col-md-3" style="display: block;margin-top: -10px;">
                                                    <label for="taskname" class="col-form-label col-lg-6">Ticket Type</label>
                                                    <div class="form-group">
                                                        
                                                        <select class="form-control" name="ticket_type" id="ticket_type" <?php if(isset($edit_task) && !userPermission('update_tts_task')){ echo 'disabled'; } ?> >
                                                            <option value="">Select Type</option>
                                                            <option value="inspection" <?php if(isset($edit_task) && $edit_task->ticket_type == 'inspection') echo 'selected'; ?>>Inspection</option>                                                          
                                                            <option value="other" <?php if(isset($edit_task) && $edit_task->ticket_type == 'other') echo 'selected'; ?>>Other</option>                                                          
                                                        </select>
                                                        <span id="error_ticket_type" class="text-danger"></span>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-6" style="display: block;margin-top: -10px;">
                                                    <label for="taskname" class="col-form-label col-lg-4">Ticket Name</label>
                                                    <div class="form-group">
                                                        <input id="tts_task_title" onkeyup="leftTrim(this)"  name="tts_task_title" type="text" class="form-control" placeholder="Enter Ticket Name" value="<?php if(isset($edit_task)) echo $edit_task->tts_task_title;?>" <?php if(isset($edit_task) && !userPermission('update_tts_task')){ echo 'disabled'; } ?>>
                                                        <span id="error_tts_task_title" class="text-danger"></span>
                                                    </div>
                                                    
                                                </div>
                                                
                                                
                                                
                                                <div class="col-md-2" style="display: block;margin-top: -10px;">
                                                    <label for="taskname" class="col-form-label col-lg-12">Due Date</label>
                                                    <div class="form-group">
                                                        <div class="input-daterange datePicker input-group duedatepicker" data-provide="datepicker">
                                                            <i class="far fa-calendar-alt prefix2"></i><input type="text" class="form-control" placeholder="dd-mm-yyyy"  data-date-format="dd-mm-yyyy" data-provide="datepicker" data-date-autoclose="true" placeholder="Due Date" name="tts_task_due_date" id="tts_task_due_date"  value="<?php if(isset($edit_task)) echo date('d-m-Y', strtotime($edit_task->tts_task_due_date));?>" readonly <?php if(isset($edit_task) && !userPermission('update_tts_task')){ echo 'disabled'; } ?> />
                                                        </div>
                                                        <span id="error_tts_task_due_date" class="text-danger"></span>
                                                    </div>
                                                    
                                                </div>
                                                
                                                
                                                <div class="col-md-4" style="display: block;margin-top: -10px;">
                                                    <label for="taskname" class="col-form-label col-lg-4">Priority</label>
                                                    <div class="form-group">
                                                        
                                                        <select class="form-control" name="tts_task_priority_id" id="tts_task_priority_id" <?php if(isset($edit_task) && !userPermission('update_tts_task')){ echo 'disabled'; } ?> >
                                                            <option value="0" selected="">Select Priority</option>
                                                            <?php
                                                                if (isset($tts_task_priorities) && !empty($tts_task_priorities))
                                                                {
                                                                    foreach ($tts_task_priorities as $priority)
                                                                    { ?>
                                                                    <option  <?php if(isset($edit_task) && $edit_task->tts_task_priority_id == $priority->tts_task_priority_id) echo 'selected'; ?>  value="<?=$priority->tts_task_priority_id; ?>"><?=$priority->tts_task_priority_title;?></option>
                                                                    <?php
                                                                    } } ?>
                                                        </select>
                                                        <span id="error_tts_task_priority_id" class="text-danger"></span>
                                                    </div>
                                                    
                                                </div>
                                                
                                                <div class="col-md-6" style="display: block;margin-top: -10px;">
                                                    <label for="taskname" class="col-form-label col-lg-4">Description</label>
                                                    <div class="form-group">
                                                        <textarea class="form-control" rows="3" name="tts_task_description" id="tts_task_description" onkeyup="leftTrim(this)" <?php if(isset($edit_task) && !userPermission('update_tts_task')){ echo 'disabled'; } ?>><?php if(isset($edit_task)) echo $edit_task->tts_task_description;?></textarea>
                                                        <span id="error_tts_task_description" class="text-danger"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-6" style="margin-top: -10px !important;">
                                                    <label for="taskname" class="col-form-label col-lg-4">Upload Document</label>
                                                    <div class="form-group">
                                                        <div class="input-group uploadDocDropify">
                                                            <!--<label id="File_Name_Upload"></label>-->
                                                            <input type="file" class="img-input dropify custom-file-input" name="tts_task_document" id="tts_task_document" placeholder=".jpg, .png" <?php if(isset($edit_task) && !userPermission('update_tts_task')){ echo 'disabled'; } ?> />
                                                            <label <?php if(isset($edit_task) && !userPermission('update_tts_task')){?> style="background-color:#eee;top:initial;"<?php } ?>for="user_image"> </label><span></span><br>
                                                            <!-- <span class="onlyjpg" style="margin-bottom: -17px;" class="mt-2" > Only .jpg, .png, .pdf, .docx and .xlsx <br></span>-->
                                                            
                                                            <span id="error_tts_task_document" class="text-danger"></span>
                                                        </div>
                                                        <div>
                                                            <?php if(isset($edit_task) && !empty($edit_task)){ 
                                                                if($edit_task->tts_task_document != null && $edit_task->tts_task_document != ''){?>
                                                                <a style="color: #005caf !important;" class="font-weight-bolder downloadDocIcon" target="_blank" href="<?=base_url(TTS_TASK_DOCUMENT.'/'.$edit_task->tts_task_document)?>">Download Document
                                                                </a>
                                                                <?php }
                                                            else {echo 'No Document Uploaded'; }} ?>
                                                        </div>
                                                    </div>
                                                    
                                                    
                                                    
                                                    
                                                    
                                                    
                                                    </div>
                                                    
                                                            
                                                            </div>
                                                            
                                                            <div class="row" style="margin-top: -40px;">
                                                            
                                                            
                                                            <?php if(isset($edit_task)){ ?>
                                                            
                                                            <div class="col-12 text-left mt-3 updateprogress2" >
                                                            <h5 class="text-dark" > <span class="upProg">Update Progress</span> </h5>
                                                            <hr class="Projecthr">
                                                            </div>
                                                            <div class=" col-md-6">
                                                            
                                                            <div class="row">
                                                            
                                                            <div class="col-md-12">
                                                            <label for="taskname" class="col-form-label col-lg-4">Ticket Status</label>
                                                            <div class="form-group">
                                                            
                                                            <select class="form-control" name="tts_task_status_id" id="tts_task_status_id" >
                                                            <?php
                                                            if (isset($tts_task_status) && !empty($tts_task_status))
                                                            {
                                                            foreach ($tts_task_status as $tts_task_status_single)
                                                            { ?>
                                                            <option  <?php if(isset($edit_task) && $edit_task->tts_task_status_id == $tts_task_status_single->tts_task_status_id) echo 'selected'; ?>  value="<?=$tts_task_status_single->tts_task_status_id; ?>"><?=$tts_task_status_single->tts_task_status_title;?></option>
                                                            <?php
                                                            } } ?>
                                                            </select>
                                                            <span id="error_tts_task_status_id" class="text-danger"></span>
                                                            </div>                                                                       
                                                            </div> 
                                                            
                                                            
                                                            
                                                            <div class="col-md-12" style="margin-top: -10px;">
                                                            <label for="taskname" class="col-form-label col-lg-4">Comment</label>
                                                            <div class="form-group">
                                                            <textarea class="form-control" rows="1.5"  name="tts_task_status_remarks" id="tts_task_status_remarks" placeholder="Please enter remarks" onkeyup="leftTrim(this)"></textarea>
                                                            <span id="error_tts_task_status_remarks" class="text-danger"></span>
                                                            </div>
                                                            </div>
                                                            
                                                            
                                                            
                                                            <div class="col-md-12"style="margin-top: -10px;">
                                                            <label for="taskname" class="col-form-label col-lg-4">Upload Document</label>
                                                            <div class="form-group">
                                                            <div class="input-group uploadDocDropify" style="width:80%;">
                                                            <!-- <label id="File_Name_Upload" for="tts_task_status_doc"></label>-->
                                                            <input type="file" class="custom-file-input dropify" name="tts_task_status_doc" id="tts_task_status_doc" placeholder=".jpg, .png"  />
                                                            <span></span><br>
                                                            <span class="mt-2 onlyjpg" style="margin-bottom: -17px;" > Only .jpg, .png, .pdf, .docx and .xlsx <br></span>
                                                            <span id="error_tts_task_status_doc" class="text-danger"></span>
                                                            </div>
                                                            </div>                                                       
                                                            </div>   
                                                            
                                                            
                                                            
                                                            </div>
                                                            
                                                            </div>
                                                            
                                                            
                                                            <?php $j=0;  if(isset($TTSTaskObservationHistory) && !empty($TTSTaskObservationHistory)){ ?>
                                                            <div class="col-md-6 mb-4">
                                                            
                                                            
                                                            <label for="taskname" class="col-form-label col-lg-12 Ticket History pl-2">Ticket History</label>                   
                                                            
                                                            
                                                            <div class="col-lg-12">
                                                            <div class="row">
                                                            <div class="remarks-history">
                                                            <ul id="remark-list">         
                                                            
                                                            <?php  foreach ($TTSTaskObservationHistory as $progress) {  $j++; 
                                                            if($j<3){ 
                                                            ?>
                                                            
                                                            <li class="comment clearfix" id="comment-1">
                                                            <div class="comment-container clearfix">
                                                            <div class="comment-details">
                                                            <div class="posted-by clearfix">
                                                            <h6><?=$progress->user_full_name?><span class="" title=""> (<?=$progress->user_designation?>) </span></h6>
                                                            <div class="user_info">
                                                            <span class="usermail" ><i class="fas fa-landmark"></i> <?=$progress->agency_name?></span>
                                                            <span class="usermail" ><i class="fas fa-envelope"></i> <?=$progress->user_email?></span>
                                                            
                                                            <span class="timeago" ><i class="fas fa-calendar-alt"></i> <?=date('d-m-Y', strtotime($progress->created_on));?></span>
                                                            
                                                            
                                                            </div>
                                                            </div>
                                                            <p> <?="User has added comment - ".$progress->tts_task_status_remarks?>
                                                            <?php if($progress->tts_task_status_msg != '' && $progress->tts_task_status_msg != null){
                                                            echo "and ".$progress->tts_task_status_msg;
                                                            
                                                            } ?>
                                                            
                                                            <br>
                                                            <?php if($progress->tts_task_status_doc!=''){ ?>
                                                            <br><a href="<?=base_url(TTS_TASK_DOCUMENT."/$progress->tts_task_status_doc")?>" target="_blank" style="color: #005cae;"><i class="fas fa-paperclip"></i> Document</a>
                                                            <?php } ?>
                                                            </p>
                                                            
                                                            
                                                            </div>
                                                            </div>
                                                            </li>
                                                            <?php } } ?>                                                               
                                                            
                                                            
                                                            
                                                            
                                                            <li class="viewallbtnyel">
                                                            <a class="btn-raised" style="cursor: pointer;">View All</a>
                                                            </li>
                                                            </ul>
                                                            
                                                            </div>
                                                            </div>
                                                            </div>
                                                            
                                                            
                                                            
                                                            </div>
                                                            
                                                            <?php } ?>
                                                            
                                                            
                                                            <?php } ?>
                                                            
                                                            </div>
                                                            <div class="row text-center">
                                                            <div class="col-lg-12 text-center mt-4">
                                                            <ul class="list-inline">
                                                            <li class="list-inline-item">
                                                            <input class="btn btn-primary createNewTask red-tooltip"  title="Click to create ticket" name="task_submit" type="submit" value="<?php if(isset($edit_task)) { echo 'Update Ticket'; } else {  echo 'Create Ticket'; } ?>">                   
                                                            </li>
                                                            
                                                            </ul>
                                                            </div>
                                                            </div>
                                                            
                                                            
                                                            
                                                            </form>
                                                            
                                                            </div>
                                                            </div>
                                                            </div>
                                                            </div>
                                                            <!-- end row -->
                                                            
                                                            </div> <!-- container-fluid -->
                                                            </div>
                                                            <!-- End Page-content -->
                                                            
                                                            
                                                            <?php $this->load->view('common/dashfooter');?>
                                                            </div>
                                                            <!-- end main content-->
                                                            
                                                            </div>
                                                            <!-- END layout-wrapper -->
                                                            
                                                            <!-- JAVASCRIPT -->
                                                            <?php $this->load->view('common/dashfoot');?>
                                                            <!-- Summernote js -->
                                                            <script src="<?=base_url('assets/tts/js/summernote-bs4.min.js');?>"></script>
                                                            
                                                            <div class="slidebox">
                                                            
                                                            <div class="">
                                                            <div class="single_project_report">
                                                            <div class="row">
                                                            <div class="col-md-12">
                                                            <h4 class="card-title">Ticket History</h4>
                                                            </div>
                                                            <ul id="remark-list">
                                                            
                                                            
                                                            <?php  if(isset($TTSTaskObservationHistory)){ foreach ($TTSTaskObservationHistory as $progress) { ?>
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
                                                            <p><?="User has added comment - ".$progress->tts_task_status_remarks?>
                                                            <?php if($progress->tts_task_status_msg != '' && $progress->tts_task_status_msg != null){
                                                            echo "and ".$progress->tts_task_status_msg;
                                                            
                                                            } ?><br>
                                                            <?php if($progress->tts_task_status_doc!=''){ ?>
                                                            <a href="<?=base_url(TTS_TASK_DOCUMENT."/$progress->tts_task_status_doc")?>" target="_blank"><i class="fas fa-paperclip"></i> Document</a>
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
                                                            
                                                            
                                                            <script>
                                                            
                                                            
                                                            $( document ).ready(function() {
                                                            
                                                            $('.btn-raised').on('click', function() {
                                                            $('.slidebox, .overlay, .fa-times').addClass('active');
                                                            console.log('hit');
                                                            });
                                                            $('.overlay, .fa-times').on('click', function() {
                                                            $('.slidebox, .overlay, .fa-times').removeClass('active');
                                                            });
                                                            });
                                                            
                                                            
                                                            $(".custom-file-input").on("change", function() {
                                                            var fileName = $(this).val().split("\\").pop();
                                                            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
                                                            });
                                                            
                                                            
                                                            $('#tts_task_due_date').datepicker({ 
                                                            startDate: new Date(),
                                                            dateFormat: 'dd-mm-yyyy' 
                                                            });
                                                            
                                                            
                                                            $(document).ready(function(){
                                                            
                                                            
                                                            // Functions to get value from URL in Javascript object
                                                            function getSearchParameters()
                                                            {
                                                            var prmstr = window.location.search.substr(1);
                                                            return prmstr != null && prmstr != "" ? transformIntoObjects(prmstr) :
                                                            {};
                                                            }
                                                            
                                                            // To store all parameters & return back JS Object form
                                                            function transformIntoObjects(prmstr)
                                                            {
                                                            var params = {};
                                                            var prmarr = prmstr.split("&");
                                                            for (var i = 0; i < prmarr.length; i++)
                                                            {
                                                            var tmparr = prmarr[i].split("=");
                                                            params[tmparr[0]] = tmparr[1];
                                                            }
                                                            return params;
                                                            }
                                                            
                                                            // Call Function and store values in variable
                                                            var params = getSearchParameters();
                                                            
                                                            // print variable
                                                            console.log(typeof params, params);
                                                            
                                                            
                                                            var getProject_id = params.project_id;
                                                            var getTrack_id =  params.track_id;
                                                            var getTask_id =  params.task_id;
                                                            
                                                            // $('select[name^="project_id"] option[value="'+project_id+'"]').attr("selected","selected").change();
                                                            
                                                            
                                                            if(Object.keys(params).length != 0){
                                                            $('#project_id').val(getProject_id).change();
                                                            
                                                            $('#project_track_id').val(getTrack_id);
                                                            
                                                            if($('#project_track_id').val() != undefined){
                                                            changeTrack($('#project_track_id'));
                                                            }
                                                            
                                                            $('#project_task_id').val(getTask_id);
                                                            
                                                            }
                                                            // $("#project_id").trigger("change");
                                                            
                                                            
                                                            });
                                                            
                                                            $('#project_id').change(function()
                                                            {
                                                            var project_id = $(this).val();
                                                            // AJAX request for agency start
                                                            $.ajax(
                                                            {
                                                            url: '<?= base_url('tts/Task/projectAgencyAjax');?>',
                                                            method: 'post',
                                                            async: false,
                                                            data:
                                                            {
                                                            project_id: project_id,
                                                            },
                                                            success: function(response)
                                                            {
                                                            
                                                            // $('.track-dropdown').show();
                                                            // $('.track-dropdown').addClass('dropdown-active');
                                                            $('.agency-dropdown').show();
                                                            $(".agency-dropdown").html(response['_html']);
                                                            }
                                                            });
                                                            
                                                            // AJAX request for agency end
                                                            
                                                            });
                                                            
                                                            
                                                            //  Populating Projects Tracks
                                                            $('#project_id').change(function()
                                                            {
                                                            
                                                            $('.track-dropdown').hide();
                                                            $(".track-dropdown").html('');
                                                            $('.track-dropdown').removeClass('dropdown-active');
                                                            $('.tasks-dropdown').hide();
                                                            $('.tasks-dropdown').html('');
                                                            $('.tasks-dropdown').removeClass('dropdown-active');
                                                            
                                                            var project_type = $("#project_id option:selected").attr('data-project-type');
                                                            var project_id = $(this).val();
                                                            
                                                            // Ajax request will send only if project type is cv
                                                            if(project_type == 'cv'){
                                                            
                                                            
                                                            
                                                            // AJAX request for track & tasks start
                                                            $.ajax(
                                                            {
                                                            url: '<?= base_url('tts/Task/projectTracksAjax');?>',
                                                            method: 'post',
                                                            async: false,
                                                            data:
                                                            {
                                                            project_id: project_id,
                                                            },
                                                            success: function(response)
                                                            {
                                                            if(response==0){
                                                            $(".track-dropdown").html('');
                                                            $('.tasks-dropdown').html('');
                                                            /* This method used for show task listing without track name */
                                                            $.ajax(
                                                            {
                                                            url: '<?=base_url('tts/Task/projectTasksAjax');?>',
                                                            method: 'post',
                                                            async: false,
                                                            data:
                                                            {project_id: project_id},
                                                            success: function(response)
                                                            {
                                                            console.log(response);
                                                            $('.tasks-dropdown').show();
                                                            $('.tasks-dropdown').addClass('dropdown-active');
                                                            $(".tasks-dropdown").html(response['_html']);
                                                            
                                                            }
                                                            });
                                                            }
                                                            else{
                                                            
                                                            $('.track-dropdown').show();
                                                            $('.track-dropdown').addClass('dropdown-active');
                                                            $(".track-dropdown").html(response['_html']);
                                                            
                                                            }
                                                            }
                                                            });
                                                            // AJAX request for track & tasks end
                                                            
                                                            
                                                            }
                                                            });
                                                            
                                                            // GET USERS BASED ON AGENCY 
                                                            
                                                            $(document).on('change', '#agency_id', function() {
                                                            // $(".agency-dropdown").html('');
                                                            var agency_id = $(this).val();
                                                            var project_id = $("#project_id").val();
                                                            
                                                            
                                                            // AJAX request for users start
                                                            $.ajax(
                                                            {
                                                            url: '<?= base_url('tts/Task/AgencyUsersAjax');?>',
                                                            method: 'post',
                                                            async: false,
                                                            data:
                                                            {
                                                            agency_id: agency_id,
                                                            project_id: project_id
                                                            },
                                                            success: function(response)
                                                            {
                                                            
                                                            $('.users-dropdown').show();
                                                            $(".users-dropdown").html(response['_html']);
                                                            }
                                                            });
                                                            
                                                            // AJAX request for users end
                                                            
                                                            });
                                                            // GET USERS BASED ON AGENCY
                                                            
                                                            //  Populating Projects Tasks
                                                            function changeTrack(e)
                                                            {
                                                            $('.tasks-dropdown').hide();
                                                            $('.tasks-dropdown').html('');
                                                            var project_track_id = $(e).val();
                                                            // alert(project_track_id);
                                                            // AJAX request
                                                            $.ajax(
                                                            {
                                                            url: '<?= base_url('tts/Task/projectTasksAjax');?>',
                                                            method: 'post',
                                                            async: false,
                                                            data:
                                                            {
                                                            project_track_id: project_track_id,
                                                            },
                                                            success: function(response)
                                                            {
                                                            $('.tasks-dropdown').show();
                                                            $('.tasks-dropdown').addClass('dropdown-active');
                                                            $(".tasks-dropdown").html(response['_html']);
                                                            
                                                            }
                                                            });
                                                            }
                                                            
                                                            function validateForm()
                                                            {
                                                            
                                                            
                                                            var project_id = $('#project_id').val();
                                                            var project_track_id = $('#project_track_id').val();
                                                            var project_task_id = $('#project_task_id').val();
                                                            var tts_category_id = $('#tts_category_id').val();
                                                            var tts_task_due_date = $('#tts_task_due_date').val();
                                                            var tts_task_assigned_to = $('#tts_task_assigned_to').val();
                                                            var ticket_type = $('#ticket_type').val();
                                                            var tts_task_title = $('#tts_task_title').val();
                                                            var tts_task_description = $('#tts_task_description').val();
                                                            var tts_task_priority_id = $('#tts_task_priority_id').val();
                                                            var tts_task_status_id = $('#tts_task_status_id').val();
                                                            var tts_task_document =  $('input[name=tts_task_document]').val();
                                                            var extcat_tts_task_document = tts_task_document.split('.').pop();
                                                            var track_style = $(".track-dropdown").attr('style');
                                                            var task_style = $(".tasks-dropdown").attr('style');
                                                            var tts_task_status_remarks = $("#tts_task_status_remarks").val();
                                                            var tts_task_status_doc =  $('input[name=tts_task_status_doc]').val();
                                                            var agency_id = $('#agency_id').val();
                                                            
                                                            if(tts_task_status_doc != undefined){
                                                            var extcat_tts_task_status_doc = tts_task_status_doc.split('.').pop(); 
                                                            }
                                                            
                                                            
                                                            if(project_id == 0){
                                                            $('#error_project_id').html('Please select project');
                                                            $('html,body').animate({scrollTop: $("#project_id").offset().top - 190},'slow');
                                                            return false;
                                                            }
                                                            else{
                                                            $('#error_project_id').html('');
                                                            }
                                                            
                                                            if(project_track_id == 0 && $('.track-dropdown').hasClass('dropdown-active') ){
                                                            $('#error_project_track_id').html('Please select track');
                                                            $('html,body').animate({scrollTop: $("#project_track_id").offset().top - 190},'slow');
                                                            return false;
                                                            }
                                                            else{
                                                            $('#error_project_track_id').html('');
                                                            }
                                                            
                                                            if(project_task_id == 0  &&  $('.tasks-dropdown').hasClass('dropdown-active')){
                                                            $('#error_project_task_id').html('Please select task');
                                                            $('html,body').animate({scrollTop: $("#project_task_id").offset().top - 190},'slow');
                                                            return false;
                                                            }
                                                            else{
                                                            $('#error_project_task_id').html('');
                                                            }
                                                            
                                                            if(agency_id == 0 ){
                                                            $('#error_project_agency_id').html('Please select Partner.');
                                                            $('html,body').animate({scrollTop: $("#agency_id").offset().top - 190},'slow');
                                                            return false;
                                                            }
                                                            else{
                                                            $('#error_project_agency_id').html('');
                                                            }
                                                            
                                                            
                                                            if(tts_task_assigned_to == 0){
                                                            $('#error_tts_task_assigned_to').html('Please select assigned user');
                                                            $('html,body').animate({scrollTop: $("#tts_task_assigned_to").offset().top - 190},'slow');
                                                            return false;
                                                            }
                                                            else{
                                                            $('#error_tts_task_assigned_to').html('');
                                                            }
															if(ticket_type == 0){
                                                            $('#error_ticket_type').html('Please select ticket type');
                                                            $('html,body').animate({scrollTop: $("#ticket_type").offset().top - 190},'slow');
                                                            return false;
                                                            }
                                                            else{
                                                            $('#error_ticket_type').html('');
                                                            }
															
                                                            
                                                            if(tts_task_title == ''){
                                                            $('#error_tts_task_title').html('Please enter ticket name');
                                                            $('html,body').animate({scrollTop: $("#tts_task_title").offset().top - 190},'slow');
                                                            return false;
                                                            }
                                                            else{
                                                            $('#error_tts_task_title').html('');
                                                            }
                                                            
                                                            if(tts_category_id == 0){
                                                            $('#error_tts_category_id').html('Please select category');
                                                            $('html,body').animate({scrollTop: $("#tts_category_id").offset().top - 190},'slow');
                                                            return false;
                                                            }
                                                            else{
                                                            $('#error_tts_category_id').html('');
                                                            }
                                                            
                                                            if(tts_task_due_date == ''){
                                                            $('#error_tts_task_due_date').html('Please select due date');
                                                            $('html,body').animate({scrollTop: $("#tts_task_due_date").offset().top - 190},'slow');
                                                            return false;
                                                            }
                                                            else{
                                                            $('#error_tts_task_due_date').html('');
                                                            }
                                                            
                                                            
                                                            if(tts_task_priority_id == 0){
                                                            $('#error_tts_task_priority_id').html('Please select priority');
                                                            $('html,body').animate({scrollTop: $("#tts_task_priority_id").offset().top - 190},'slow');
                                                            return false;
                                                            }
                                                            else{
                                                            $('#error_tts_task_priority_id').html('');
                                                            }
                                                            
                                                            if(tts_task_description == ''){
                                                            $('#error_tts_task_description').html('Please enter task description');
                                                            $('html,body').animate({scrollTop: $("#tts_task_description").offset().top - 190},'slow');
                                                            return false;
                                                            }
                                                            else{
                                                            $('#error_tts_task_description').html('');
                                                            }
                                                            
                                                            
                                                            
                                                            
                                                            
                                                            // if(tts_task_document == ''){
                                                            //    $('#error_tts_task_document').html('Please upload document');
                                                            //    $('html,body').animate({scrollTop: $("#tts_task_document").offset().top - 190},'slow');
                                                            //      return false;
                                                            //  }
                                                            //  else{
                                                            //    $('#error_tts_task_document').html('');
                                                            //  }
                                                            
                                                            if(tts_task_document!=''){
                                                            var image_size=parseFloat($("#tts_task_document")[0].files[0].size / 1024).toFixed(2);
                                                            if(image_size>5120){
                                                            $('#error_tts_task_document').html('Please attach document below 5 MB');
                                                            return false;
                                                            }
                                                            else{
                                                            $('#error_tts_task_document').html('');
                                                            }
                                                            
                                                            if($.inArray(extcat_tts_task_document,['pdf','png','PNG','jpg','JPG','jpeg','JPEG','doc','DOC','docx','DOCX','xlsx']) == -1){
                                                            $('#error_tts_task_document').html('Please attach document in .png, .jpg, .docx, .pdf, .xlsx format only');     
                                                            return false; 
                                                            }
                                                            else{
                                                            $('#error_tts_task_document').html('');
                                                            }
                                                            
                                                            }
                                                            
                                                            
                                                            if(tts_task_status_remarks == ''){
                                                            $('#error_tts_task_status_remarks').html('Please enter comment');
                                                            $('html,body').animate({scrollTop: $("#tts_task_status_remarks").offset().top - 190},'slow');
                                                            return false;
                                                            }
                                                            else{
                                                            $('#error_tts_task_status_remarks').html('');
                                                            }
                                                            
                                                            if(tts_task_status_doc!=''){
                                                            var image_size=parseFloat($("#tts_task_status_doc")[0].files[0].size / 1024).toFixed(2);
                                                            if(image_size>5120){
                                                            $('#error_tts_task_status_doc').html('Please attach document below 5 MB');
                                                            return false;
                                                            }
                                                            else{
                                                            $('#error_tts_task_status_doc').html('');
                                                            }
                                                            
                                                            if($.inArray(extcat_tts_task_status_doc,['pdf','png','PNG','jpg','JPG','jpeg','JPEG','doc','DOC','docx','DOCX','xlsx']) == -1){
                                                            $('#error_tts_task_status_doc').html('Please attach document in .png, .jpg, .docx, .pdf, .xlsx format only');     
                                                            return false; 
                                                            }
                                                            else{
                                                            $('#error_tts_task_status_doc').html('');
                                                            }
                                                            
                                                            }
                                                            
                                                            
                                                            }
                                                            
                                                            </script>
                                                            <script>
                                                            $('#tts_task_status_doc').change(function() {
                                                            var file = $('#tts_task_status_doc')[0].files[0].name;
                                                            $('#File_Name_Upload').text(file);
                                                            });
                                                            </script>
                                                            <script>
                                                            $(document).ready( function() {
                                                            $(".dropify-message p").text("Click to upload a file");
                                                            });
                                                            $('.dropify').dropify();
                                                            
                                                            </script>
                                                            
                                                            
                                                            
                                                            
                                                            </body>
                                                            </html>
                                                                                                                        