<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title><?php if(isset($project) && !empty($project)) echo 'Update Project'; else echo 'Add Project';?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/dashhead');?>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>" />
    <link rel="stylesheet" href="<?=base_url('assets/public/css/project.css');?>" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style type="text/css">
    
       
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
                <div class="container-fluid p-0">
                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="topspace-20 ">
                                <div class="projectline" style="position: relative;">
                                    <div class="page-title-box d-flex align-items-center justify-content-between">
                                        <h4 class="mb-0 font-size-18">
                                            <?php if(isset($project) && !empty($project)) echo 'Update Project '; else echo 'Add Project';?>
                                        </h4>
                                        <div class="page-title-right">
                                            <ol class="breadcrumb m-0">
                                                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                                                <li class="breadcrumb-item"><a href="<?= base_url('master/projects') ?>">Project
                                                        List</a></li>
                                                <li class="breadcrumb-item active">
                                                    <?php if(isset($project) && !empty($project)) echo 'Update Project '; else echo 'Add Project';?>
                                                </li>
                                            </ol>
                                        </div>
                                    </div>
                                    <hr class="Projecthr">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <?php if(!empty($this->session->flashdata('message'))){ ?>
                                <div class="alert alert-primary alert-dismissable" role="alert">
                                    <?php echo $this->session->flashdata('message'); ?>
                                </div>
                            <?php }?>
                            <form id="user_form" class="outer-repeater float-none" action="" method="POST" enctype='multipart/form-data'>
                                <input name="project_id" id="project_id" value="<?php if(isset($project) && !empty($project)){ echo $project->project_id; }?> " type="hidden" />
                                <div class="accordion" id="accordion">
                                    <div class="card">
                                        <div class="panel-heading" id="headingOne">
                                            <h2 class="mb-0 panel-title">
                                                <button class="text-left" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                                Basic Information 
                                                </button>
                                            </h2>
                                        </div>

                                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-sm-6  mb-3">
                                                        <label for="taskname"
                                                            class="col-form-label pl-0">Project</label>
                                                        <div class="inputFields">
                                                            <input id="project_title" name="project_title"
                                                                type="text" class="form-control"
                                                                placeholder="Enter Project"
                                                                onkeyup="leftTrim(this)"
                                                                value="<?php if(isset($project) && !empty($project)) echo $project->project_title; ?>">
                                                            <span id="error_project_title"
                                                                class="text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6  mb-3">
                                                        <label for="taskname" class="col-form-label pl-0">Lead
                                                            Department</label>
                                                        <div class="inputFields">
                                                            <select class="departmentDropdown"
                                                                name="project_department_id"
                                                                id="project_department_id">
                                                                <option value="">--select--</option>
                                                                <?php if($departmentList){ 
                                                                foreach($departmentList as $dptVal){ ?>
                                                                <option
                                                                    value="<?php echo $dptVal->agency_id; ?>"
                                                                    <?php if(!empty($project) && ($project->project_department_id == $dptVal->agency_id)){ echo 'selected';} ?>>
                                                                    <?php echo $dptVal->agency_name; ?></option>
                                                                <?php } } ?>
                                                            </select>
                                                        </div>
                                                        <span id="error_project_department_id"
                                                            class="text-danger"></span>
                                                    </div>
                                                    
                                                    <div class="col-sm-6 mb-3">
                                                        <label for="taskname"
                                                            class="col-form-label partner-label">Executing Agency</label>
                                                        <div class="inputFields">
                                                            <div class="partner-name">
                                                                <div class="form-group">
                                                                    <select
                                                                        class="form-control"
                                                                        name="agency_id" id="agency_id"
                                                                        placeholder="Select Agency">
                                                                        <?php if (isset($agencies) && !empty($agencies)) {
                                                                        foreach ($agencies as $agency) {?>
                                                                        <option
                                                                            data-id="<?=$agency->agency_id ;?>"
                                                                            value="<?=$agency->agency_id ;?>" <?php 
                                                                            if(!empty($selected_agencies)){
                                                                            foreach ($selected_agencies as $key => $value) {
                                                                                if($agency->agency_id == $value->agency_id)
                                                                                echo 'selected';
                                                                                }
                                                                                }
                                                                                ?>>
                                                                            <?=$agency->agency_name;?>
                                                                        </option><?php }} ?>
                                                                    </select>
                                                                    <span id="error_agency_id"
                                                                        class="text-danger"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 mb-3">
                                                        <label for="taskname"
                                                            class="col-form-label partner-label">Agency</label>
                                                        <div class="inputFields">
                                                            <div class="partner-name">
                                                                <div class="form-group">
                                                                    <div class="input-group">
                                                                        <select
                                                                            class="js-select2 form-control Partner_Name"
                                                                            name="agency_id[]" id="agency_id"
                                                                            placeholder="Select Agency"
                                                                            multiple="multiple">
                                                                            <?php if (isset($agencies) && !empty($agencies)) {
                                                                            foreach ($agencies as $agency) {?>
                                                                            <option
                                                                                data-id="<?=$agency->agency_id ;?>"
                                                                                value="<?=$agency->agency_id ;?>" <?php 
                                                                                if(!empty($selected_agencies)){
                                                                                foreach ($selected_agencies as $key => $value) {
                                                                                    if($agency->agency_id == $value->agency_id)
                                                                                    echo 'selected';
                                                                                    }
                                                                                    }
                                                                                    ?>>
                                                                                <?=$agency->agency_name;?>
                                                                            </option><?php }} ?>
                                                                        </select>
                                                                        <span id="error_agency_id"
                                                                            class="text-danger"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6  mb-3">
                                                        <div class="row">
                                                            <div class="box col-sm-6 pl-0">
                                                                <label for="taskname"
                                                                    class="col-form-label partner-label">Latitude</label>
                                                                <div class="form-group">
                                                                    <div class="input-group">
                                                                        <input type="text" name="project_lat"
                                                                            id="project_lat"
                                                                            value="<?php if(!empty($project)){ echo $project->project_lat; }?>"
                                                                            onkeypress="onlynumeric(event)" class="w-100 form-control">
                                                                        <span id="error_project_lat"
                                                                            class="text-danger">
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="box col-sm-6 pr-0">
                                                                <label for="taskname"
                                                                    class="col-form-label partner-label">Longitude</label>
                                                                <div class=" form-group">
                                                                    <div class=" input-group">
                                                                        <input type="text" name="project_long"
                                                                            id="project_long"
                                                                            value="<?php if(!empty($project)){ echo $project->project_long; }?>"
                                                                            onkeypress="onlynumeric(event)" class="w-100 form-control">
                                                                        <span id="error_project_long"
                                                                            class="text-danger">
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                    </div>
                                                    <div class="col-sm-3">                                                             
                                                        <div class="form-group mb-3 projectTypeKmbh">
                                                            <label class="col-form-label responseSuv pl-0"> Project Type</label>
                                                            <div class="inputFields">
                                                                <div class="input-group">
                                                                    <div class="switch-field1">
                                                                        <div class="custom-control custom-radio custom-control-inline">
                                                                            <input type="radio" id="kumbh" name="is_kumbh"  value="1" checked <?php if(isset($project) && $project->is_kumbh == 1) echo "checked";  ?> class="custom-control-input"/>
                                                                            <label for="kumbh" class="custom-control-label">Simhasth</label>
                                                                        </div>
                                                                        <div class="custom-control custom-radio custom-control-inline">
                                                                            <input type="radio" id="non_kumbh" name="is_kumbh" value="0" <?php if(isset($project) && $project->is_kumbh == 0) echo "checked";  ?> class="custom-control-input"/>
                                                                            <label for="non_kumbh" class="custom-control-label">Non-Simhasth</label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <span id="error_is_kumbh" class="text-danger"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-2">                                                                <div class="form-group mb-3 projectTypeKmbh">
                                                            <label class="col-form-label responseSuv pl-0"> Critical Project</label>
                                                            <div class="inputFields">
                                                                <div class="input-group">
                                                                    <div class="switch-field1">
                                                                        <div class="custom-control custom-radio custom-control-inline">
                                                                            <input type="radio" id="critical" name="is_critical_project" class="custom-control-input" value="1" checked <?php if(isset($project) && $project->is_critical_project == 1) echo "checked";  ?> />
                                                                            <label class="custom-control-label" for="critical">Yes</label>
                                                                        </div>
                                                                        <div class="custom-control custom-radio custom-control-inline">
                                                                            <input type="radio" id="non_critical" name="is_critical_project" class="custom-control-input" value="0" <?php if(isset($project) && $project->is_critical_project == 0) echo "checked";  ?> />
                                                                            <label class="custom-control-label" for="non_critical">No</label>
                                                                        </div>
                                                                    </div>
                                                                    <span id="error_is_critical_project" class="text-danger"></span>
                                                                </div>
                                                               
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-5">
                                                        <div class="form-group mb-3">
                                                            <label class="col-form-label"> Project Date</label>
                                                            <div class="">
                                                                <div class="input-daterange input-group" data-provide="datepicker">
                                                                    <div class="position-relative mr-2">
                                                                       <input type="text" class="form-control text-left" placeholder="Start Date"
                                                                        name="project_start_date" id="project_start_date"
                                                                        value="<?php if(isset($project) && !empty($project)) echo date('d-m-Y', strtotime($project->project_start_date)); ?>"
                                                                        readonly />
                                                                        <span class="fa fa-calendar"></span>
                                                                    </div>
                                                                    <div class="position-relative ml-2">
                                                                        <input type="text" class="form-control text-left" placeholder="End Date"
                                                                        name="project_completion_date" id="project_completion_date"
                                                                        value="<?php if(isset($project) && !empty($project)) echo date('d-m-Y', strtotime($project->project_completion_date)); ?>"
                                                                        readonly />
                                                                        <span class="fa fa-calendar"></span>
                                                                    </div>
                                                                </div>
                                                                <span id="error_project_start_date" class="text-danger"></span>
                                                                <span id="error_project_completion_date" class="text-danger"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="suvidhaMargin">
                                                    <div class="form-group mb-0 topviewresponse" id="add_grneral1_data">
                                                        <!-- if block start for stage -->
                                                    <?php
                                                        $i=0;
                                                        if(isset($selected_stages) && !empty($selected_stages)){ ?>
                                                        <?php foreach ($selected_stages as $value) {  ?>
                                                        <div class="<?php echo 'add_grneral1-'.$i;?>">
                                                            <label class="col-form-label">
                                                                <?php if($i == 0) {?> Select Stage <?php }?>&nbsp;
                                                            </label>
                                                            <div class="stage-group">
                                                                <div class="row align-items-center">
                                                                    <div class="col-md-4" style="pointer-events: none;">
                                                                        <select class="inner form-control project_stage_id"
                                                                            style="width: 280px;" name="project_stage_id[]"
                                                                            id="project_stage_id<?=$i+1?>" required=""
                                                                            rowcount="<?=$i+1?>">
                                                                            <option value="0" selected=""></option>
                                                                            <?php
                                                                                    if (isset($stages) && !empty($stages)) {
                                                                                    foreach ($stages as $stage) { ?>
                                                                            <option value="<?=$stage->project_stage_id ;?>"
                                                                                <?php if( $stage->project_stage_id == $value->project_stage_id) echo 'selected'; ?>>
                                                                                <?=$stage->stage_name;?></option>
                                                                            <?php  } } ?>
                                                                            <option value="<?=$stage->project_stage_id ;?>">
                                                                            </option>
                                                                        </select>
                                                                        <span class="text-danger err_project_stage_id"
                                                                            id="error_project_stage_id<?=$i+1?>"
                                                                            class="text-danger"></span>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="row">
                                                                            <label class="col-form-label col-md-5 pr-0">Weightage (%)</label>

                                                                            <div class="col-md-7">
                                                                                <input type="text"
                                                                                    onkeypress="onlynumeric(event)"
                                                                                    name="project_stage_weighted[]"
                                                                                    class="form-control"
                                                                                    placeholder="Add stage weightage"
                                                                                    value="<?=$stage_weighteds[$i]->project_stage_weighted;?>"
                                                                                    id="project_stage_weighted<?=$i+1?>"
                                                                                    rowcount="<?=$i+1?>">
                                                                                <span
                                                                                    class="text-danger err_project_stage_weighted"
                                                                                    id="error_project_stage_weighted<?=$i+1?>"
                                                                                    class="text-danger"></span>
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                    <?php if(!empty($value->selected_stage_tracks)){ $j = 0; ?>
                                                                    <!-- checked tracks options start-->
                                                                    <div class="col-md-3 d-none">
                                                                        <label><input type="checkbox" name="check"
                                                                                class="havetrack ml-4" checked> Is Track
                                                                            applicable?</label>
                                                                        <input type="hidden" name="havetrack[]" value="yes">
                                                                    </div>
                                                                    <?php if($i > 0){ ?>
                                                                    <div class=""><a style="background: #ffffff!important;"
                                                                            href="javascript:void(0)"
                                                                            class="btn btn-primary btn-block btn_del_sm red-tooltip"
                                                                            data-backdrop="static" data-keyboard="false"
                                                                            title="Delete Stage" id="add_grneral1-<?=$i?>"
                                                                            onclick="deleteStage('<?=$value->project_id?>','<?=$value->project_stage_mapping_id?>','<?=$value->project_stage_id?>',this)">
                                                                            <i class="fa fa-trash red-tooltip"
                                                                                title="Delete Stage"> </i></a></div>
                                                                    <?php } ?>
                                                                    <?php if($i == 0){ ?>
                                                                    <div class="col-lg-1">
                                                                        <input type="button"
                                                                            class="btn btn-success inner red-tooltip"
                                                                            data-placement="bottom"
                                                                            title="Click to add stage" id="add_grneral1"
                                                                            value="Click to add stage" />
                                                                    </div>
                                                                    <?php } ?>
                                                                    <div class="col-md-12 text-center"><span
                                                                            class="error_all_project_track text-danger text-center"></span>
                                                                    </div>

                                                                </div>
                                                                <!-- add track block -->
                                                                <div class="addtrackrowwrapper" style="display: block">
                                                                    <?php foreach ($value->selected_stage_tracks as $key => $selected_stage_track) { ?>
                                                                    <div
                                                                        class="row mb-4 d-flex text-nowrap addtrackrow addtrack-<?=$j?>">
                                                                        <label class="col-form-label col-md-1">Track
                                                                            name</label>
                                                                        <div class"col-md-3 ">
                                                                                <input type=" text"
                                                                            name="project_track[<?=$i?>][]"
                                                                            class="form-control tracks"
                                                                            placeholder=" Track name"
                                                                            value="<?=$selected_stage_track->project_track_title?>">
                                                                            <span id="error_project_stage_id"
                                                                                class="text-danger"></span>
                                                                            <input type="hidden"
                                                                                name="project_exisiting_track_id[<?=$i?>][]"
                                                                                class="form-control"
                                                                                value="<?=$selected_stage_track->project_track_id?>">

                                                                        </div>
                                                                        <div class="col-md-3 ">

                                                                            <div class="row">
                                                                                <label
                                                                                    class="col-form-label col-md-6 pr-0">Weightage
                                                                                    (%)</label>

                                                                                <div class="col-md-6">
                                                                                    <input type="text"
                                                                                        onkeypress="onlynumeric(event)"
                                                                                        name="project_track_weighted[<?=$i?>][]"
                                                                                        class="form-control weighted"
                                                                                        placeholder="Add stage weightage"
                                                                                        value="<?=$selected_stage_track->project_track_weighted?>">
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div><a class="btn btn-danger btn-delete-track"
                                                                                title="Delete Track" id="addtrack-<?=$j?>"
                                                                                onclick="deleteTrack('<?=$selected_stage_track->project_track_id?>',this)"><i
                                                                                    class="fa fa-trash"></i></a></div>
                                                                    </div>
                                                                    <?php if($j === 0){ ?>
                                                                    <div class="addtrackbtnwrapper">
                                                                        <a class="btn btn-success addtrackbtn"
                                                                            title="Add Track" data-cIndex="<?=$i?>"><i
                                                                                class="fa fa-plus"></i></a>
                                                                    </div>
                                                                    <?php } ?>
                                                                    <?php  $j++; } ?>
                                                                </div>
                                                                <!-- add track block -->
                                                                <!-- checked tracks options end-->
                                                                <?php  }else{   ?>
                                                                <!-- Non blocked checked tracks options start-->
                                                                <div class="col-md-3 d-none">
                                                                    <label><input type="checkbox" name="check"
                                                                            class="havetrack"> Is Track
                                                                        applicable?</label>
                                                                    <input type="hidden" name="havetrack[]" value="no">
                                                                </div>
                                                                <?php //if($i > 0){ ?>
                                                                <div class=""><a style="background: red!important;"
                                                                        href="javascript:void(0)"
                                                                        class="btn btn-primary btn-block btn_del_sm red-tooltip"
                                                                        data-backdrop="static" data-keyboard="false"
                                                                        data-placement="bottom" title="Delete Stage"
                                                                        id="add_grneral1-<?=$i?>"
                                                                        onclick="deleteStage('<?=$value->project_id?>','<?=$value->project_stage_mapping_id?>','<?=$value->project_stage_id?>',this)">
                                                                        <i class="fa fa-trash" title="Delete Stage">
                                                                        </i></a></div>
                                                                <?php //} ?>
                                                                <?php if($i == 0){ ?>
                                                                <div class="col-lg-1">
                                                                    <input type="button"
                                                                        class="btn btn-success inner red-tooltip"
                                                                        data-placement="bottom" title="Click to add stage"
                                                                        id="add_grneral1" value="+" />

                                                                </div>
                                                                <?php } ?>
                                                            </div>
                                                            <div class="col-md-12 mt-3 text-center"><span
                                                                    class="error_all_project_track text-danger text-center"></span>
                                                            </div>
                                                            <!-- add track block -->
                                                            <div class="addtrackrowwrapper">
                                                                <div
                                                                    class="row mb-4 text-nowrap d-flex addtrack addtrackrow">
                                                                    <label class="col-form-label col-md-1">Track
                                                                        name</label>
                                                                    <div class="col-md-3 ">
                                                                        <input type="text" name="project_track[<?=$i?>][]"
                                                                            class="form-control tracks"
                                                                            placeholder=" Track name">
                                                                        <span id="error_project_stage_id"
                                                                            class="text-danger"></span>
                                                                        <input type="hidden"
                                                                            name="project_exisiting_track_id[<?=$i?>][]"
                                                                            class="form-control">

                                                                    </div>
                                                                    <div class="col-md-3 ">
                                                                        <div class="row">
                                                                            <label
                                                                                class="col-form-label col-md-6 pr-0">Weightage
                                                                                (%)</label>

                                                                            <div class="col-md-6">
                                                                                <input type="text"
                                                                                    name="project_track_weighted[<?=$i?>][]"
                                                                                    class="form-control weighted"
                                                                                    placeholder="Add stage weightage"
                                                                                    onkeypress="onlynumeric(event)">
                                                                                <span
                                                                                    id="error_project_stage_weighted<?=$i+1?>"
                                                                                    class="text-danger"></span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div><a class="btn btn-danger btn-delete-track "
                                                                            title="Delete Track" id="addtrack"><i
                                                                                class="fa fa-trash"></i></a>
                                                                    </div>

                                                                </div>
                                                                <div class="addtrackbtnwrapper">
                                                                    <a class="btn btn-success addtrackbtn" title="Add Track"
                                                                        data-cIndex="<?=$i?>"><i class="fa fa-plus"></i></a>
                                                                </div>
                                                            </div>
                                                            <!-- add track block -->
                                                            <!-- Non blocked checked tracks options end-->
                                                            <?php } ?>
                                                        </div>
                                                    </div>
                                                    <!-- if block close for stage -->
                                                    <?php  $i++; }  }else{ ?>
                                                    <!-- else block for stage -->
                                                    <div class="row">
                                                        <!-- <label class="col-form-label col-lg-2 pl-0">Select Stage</label> -->
                                                        <div class="col-lg-12 stage-group add_grneral1-1 p-0">
                                                            <div class="row align-items-center">
                                                                <div class="col-sm-4">
                                                                    <label class="col-form-label pl-0">Select Stage</label>

                                                                    <div class="inputFields">
                                                                        <select class="inner form-control project_stage_id"
                                                                            name="project_stage_id[]" id="project_stage_id1"
                                                                            required="" rowcount="<?=$i+1?>">
                                                                            <option value="0" selected> Select Stage
                                                                            </option>
                                                                            <?php
                                                                                    if (isset($stages) && !empty($stages)) {
                                                                                    foreach ($stages as $stage) { ?>
                                                                            <option value="<?=$stage->project_stage_id ;?>">
                                                                                <?=$stage->stage_name;?></option>
                                                                            <?php  } } ?>
                                                                        </select>
                                                                    
                                                                    <span class="text-danger err_project_stage_id"
                                                                        id="error_project_stage_id<?=$i+1?>"
                                                                        class="text-danger"></span>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-4">
                                                                    <label class="col-form-label pr-0 pl-0">Weightage
                                                                        (%)</label>
                                                                    <div class="inputFields">
                                                                        <div class="halfField d-flex align-items-end">
                                                                            <input type="text"
                                                                                onkeypress="onlynumeric(event)"
                                                                                id="project_stage_weighted1"
                                                                                name="project_stage_weighted[]"
                                                                                class="form-control"
                                                                                placeholder="Add stage weightage"
                                                                                rowcount="<?=$i+1?>">
                                                                            <input type="button"
                                                                                class="btn btn-success inner red-tooltip"
                                                                                data-placement="bottom"
                                                                                title="Click to add stage" id="add_grneral1"
                                                                                value="+" />
                                                                        
                                                                        <span class="text-danger err_project_stage_weighted"
                                                                            id="error_project_stage_weighted<?=$i+1?>"
                                                                            class="text-danger"></span>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                                <div class="col-md-3 d-none">
                                                                    <label><input type="checkbox" name="check"
                                                                            class="havetrack"> Is Track
                                                                        applicable?</label>
                                                                    <input type="hidden" name="havetrack[]" value="no">
                                                                </div>
                                                                <!-- <div class="col-lg-1">
                                                                        <input type="button"
                                                                            class="btn btn-success inner red-tooltip"
                                                                            data-placement="bottom"
                                                                            title="Click to add stage" id="add_grneral1"
                                                                            value="+ Add Stage" />
                                                                    </div> -->
                                                                <div class="col-md-12 mt-3 text-center"><span
                                                                        class="text-danger error_all_project_track text-center"></span>
                                                                </div>
                                                            </div>

                                                            <!-- add track block -->
                                                            <div class="addtrackrowwrapper">
                                                                <div
                                                                    class="row mb-4 addtrack addtrackrow d-flex text-nowrap">
                                                                    <label class="col-form-label col-md-1">Track
                                                                        name</label>
                                                                    <div class="col-md-3 ">
                                                                        <input type="text" name="project_track[0][]"
                                                                            id="project_track_title1"
                                                                            class="form-control tracks"
                                                                            placeholder="Track name" rowcount="1">
                                                                        <span id="error_project_track_title1"
                                                                            class="text-danger"></span>
                                                                    </div>
                                                                    <div class="col-md-3 ">
                                                                        <div class="row">
                                                                            <label
                                                                                class="col-form-label col-md-6 pr-0">Weightage
                                                                                (%)</label>

                                                                            <div class="col-md-6">
                                                                                <input type="text"
                                                                                    name="project_track_weighted[0][]"
                                                                                    id="project_track_weighted1"
                                                                                    onkeypress="onlynumeric(event)"
                                                                                    class="form-control weighted"
                                                                                    placeholder=" Add stage weightage"
                                                                                    rowcount="1">
                                                                                <span id="error_project_track_weighted1"
                                                                                    class="text-danger"></span>
                                                                            </div>
                                                                        </div>
                                                                        <span id="error_project_track_weighted1"
                                                                            class="text-danger"></span>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <a class="btn btn-danger btn-delete-track"
                                                                            title="Delete Track" id="addtrack"><i
                                                                                class="fa fa-trash"></i></a>
                                                                    </div>

                                                                </div>
                                                                <div class="addtrackbtnwrapper">
                                                                    <a class="btn btn-success addtrackbtn" title="Add Track"
                                                                        data-cIndex="0"><i class="fa fa-plus"></i></a>
                                                                </div>
                                                            </div>
                                                            <!-- add track block -->
                                                        </div>

                                                    </div>

                                                    <!-- else block close for stage -->
                                                    <?php } ?>
                                                </div>
                                                <div class="row justify-content-end">
                                                    <div class="col-lg-10 text-center">
                                                        <span id="error_project_stage_weighted_total"
                                                            class="text-danger"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="panel-heading" id="headingTwo">
                                            <h2 class="mb-0 panel-title">
                                                <button class=" text-left collapsed" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                                Project Approvals
                                                </button>
                                            </h2>
                                        </div>
                                        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="form-group d-flex align-items-center">
                                                            <label for="" class="font-weight-semibold m-0">CS Committee Approval</label>
                                                            <div class="d-block ml-5">
                                                                <div class="custom-control custom-radio custom-control-inline mr-5">
                                                                    <input type="radio" id="committee1" name="committee_approval" class="custom-control-input">
                                                                    <label class="custom-control-label" for="committee1">Completed</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline mr-5">
                                                                    <input type="radio" id="committee2" name="committee_approval" class="custom-control-input">
                                                                    <label class="custom-control-label" for="committee2">Pending</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline">
                                                                    <input type="radio" id="committee3" name="committee_approval" class="custom-control-input">
                                                                    <label class="custom-control-label" for="committee3">Not Required</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="" class="font-weight-semibold">Approval Date</label>
                                                            <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                                                <input type="text" class="form-control text-left" placeholder="Enter Approval Date" id="approval_date">
                                                                <span class="fa fa-calendar"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="">Sanctioned Amount</label>
                                                            <div class="position-relative">
                                                                <span class="currency">INR</span>
                                                                <input type="text" class="form-control pl-5" placeholder="Enter Sanctioned Amount">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">

                                                        <div class="form-group">
                                                            <label for="taskname" class="docUploadResponse mb-0">Upload Document</label>
                                                            <div class="d-flex" style="gap:10px;"> 
                                                                <div class=" input-group inputDropifyResponse">
                                                                    <div
                                                                        class="image-upload text-left uploadDocDropify">
                                                                        <label for="project_document">
                                                                        </label>
                                                                        <input class="dropify" type="file"
                                                                            id="project_document"
                                                                            name="project_document">
                                                                    </div>
                                                                    <span class="ml-1 mt-3 onlyjpg"> Only
                                                                        .jpg, .png, .pdf, .docx and .xlsx
                                                                        
                                                                </div>
                                                                <ul id="clearance_file_list" class="new_listing d-flex p-0">
                                                                    <li class=" p-0 bg-transparent border-0">
                                                                        <div class="relative boxs_doc rounded-2 ">
                                                                            <div class="boxs_doc border border-1 rounded-2 px-2 py-1">
                                                                                <a href="#" target="_blank">
                                                                                    <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </li>      
                                                                    <li class=" p-0 bg-transparent border-0">
                                                                        <div class="relative boxs_doc rounded-2 ">
                                                                            <div class="boxs_doc border border-1 rounded-2 px-2 py-1">
                                                                                <a href="#" target="_blank">
                                                                                    <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </li>      
                                                                         
                                                                </ul>
                                                            </div>
                                                            <!-- <?php if(isset($project) && !empty($project)){ 
                                                                if($project->project_document != null){?>
                                                            <a class="font-weight-bolder" target="_blank"
                                                                title="<?php echo @$project->project_document; ?>"
                                                                href="<?=base_url(PROJECT_DOCUMENT.'/'.$project->project_document)?>">
                                                                Download Document
                                                            </a>
                                                            <?php }
                                                                else {echo ''; }} ?> -->
                                                            <span id="error_project_document" class="text-danger"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr class="mb-4 mt-2"/>

                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="form-group d-flex align-items-center">
                                                            <label for="" class="font-weight-semibold m-0">Mantri Parishad Approval </label>
                                                            <div class="d-block ml-5">
                                                                <div class="custom-control custom-radio custom-control-inline mr-5">
                                                                    <input type="radio" id="mantri1" name="mantri_approval" class="custom-control-input">
                                                                    <label class="custom-control-label" for="mantri1">Completed</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline mr-5">
                                                                    <input type="radio" id="mantri2" name="mantri_approval" class="custom-control-input">
                                                                    <label class="custom-control-label" for="mantri2">Pending</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline ">
                                                                    <input type="radio" id="mantri3" name="mantri_approval" class="custom-control-input">
                                                                    <label class="custom-control-label" for="mantri3">Not Required</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="" class="font-weight-semibold">Approval Date</label>
                                                            <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                                                <input type="text" class="form-control text-left" placeholder="Enter Approval Date" id="approval_date">
                                                                <span class="fa fa-calendar"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="">Sanctioned Amount</label>
                                                            <div class="position-relative">
                                                                <span class="currency">INR</span>
                                                                <input type="text" class="form-control pl-5" placeholder="Enter Sanctioned Amount">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="taskname" class="docUploadResponse mb-0">Upload Document</label>
                                                            <div class="d-flex" style="gap:10px;"> 
                                                                <div class=" input-group inputDropifyResponse">
                                                                    <div
                                                                        class="image-upload text-left uploadDocDropify">
                                                                        <label for="project_document">
                                                                        </label>
                                                                        <input class="dropify" type="file"
                                                                            id="project_document"
                                                                            name="project_document">
                                                                    </div>
                                                                    <span class="ml-1 mt-3 onlyjpg"> Only
                                                                        .jpg, .png, .pdf, .docx and .xlsx
                                                                        
                                                                </div>
                                                                <ul id="clearance_file_list" class="new_listing d-flex p-0">
                                                                    <li class=" p-0 bg-transparent border-0">
                                                                        <div class="relative boxs_doc rounded-2 ">
                                                                            <div class="boxs_doc border border-1 rounded-2 px-2 py-1">
                                                                                <a href="#" target="_blank">
                                                                                    <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </li>      
                                                                    <li class=" p-0 bg-transparent border-0">
                                                                        <div class="relative boxs_doc rounded-2 ">
                                                                            <div class="boxs_doc border border-1 rounded-2 px-2 py-1">
                                                                                <a href="#" target="_blank">
                                                                                    <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </li>      
                                                                         
                                                                </ul>
                                                            </div>
                                                            <!-- <?php if(isset($project) && !empty($project)){ 
                                                                if($project->project_document != null){?>
                                                            <a class="font-weight-bolder" target="_blank"
                                                                title="<?php echo @$project->project_document; ?>"
                                                                href="<?=base_url(PROJECT_DOCUMENT.'/'.$project->project_document)?>">
                                                                Download Document
                                                            </a>
                                                            <?php }
                                                                else {echo ''; }} ?> -->
                                                            <span id="error_project_document" class="text-danger"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr class="mb-4 mt-2"/>
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="form-group d-flex align-items-center">
                                                            <label for="" class="font-weight-semibold m-0">Budget Type</label>
                                                            <div class="d-block ml-5">
                                                                <div class="custom-control custom-radio custom-control-inline mr-5">
                                                                    <input type="radio" id="budget1" name="budget_approval" class="custom-control-input">
                                                                    <label class="custom-control-label" for="budget1">Simhasth</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline mr-5">
                                                                    <input type="radio" id="budget2" name="budget_approval" class="custom-control-input">
                                                                    <label class="custom-control-label" for="budget2">Department</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline ">
                                                                    <input type="radio" id="budget3" name="budget_approval" class="custom-control-input">
                                                                    <label class="custom-control-label" for="budget3">PP</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="panel-heading" id="headingThree">
                                            <h2 class="mb-0 panel-title">
                                                <button class=" text-left collapsed" type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                                Detailed Project Report
                                                </button>
                                            </h2>
                                        </div>
                                        <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="form-group d-flex align-items-center">
                                                            <label for="" class="font-weight-semibold m-0">DPR Status </label>
                                                            <div class="d-block ml-5">
                                                                <div class="custom-control custom-radio custom-control-inline mr-5">
                                                                    <input type="radio" id="dpr1" name="dpr_status" class="custom-control-input">
                                                                    <label class="custom-control-label" for="dpr1">Under  Preparation
                                                                    </label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline mr-5">
                                                                    <input type="radio" id="dpr2" name="dpr_status" class="custom-control-input">
                                                                    <label class="custom-control-label" for="dpr2">Prepared</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline mr-5">
                                                                    <input type="radio" id="dpr3" name="dpr_status" class="custom-control-input">
                                                                    <label class="custom-control-label" for="dpr3">Tender with DPR
                                                                    </label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline ">
                                                                    <input type="radio" id="dpr4" name="dpr_status" class="custom-control-input">
                                                                    <label class="custom-control-label" for="dpr4">DPR Not Required
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="" class="font-weight-semibold">Start Date</label>
                                                            <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                                                <input type="text" class="form-control text-left" placeholder="Start Date" id="start_date">
                                                                <span class="fa fa-calendar"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="" class="font-weight-semibold">Completion Date</label>
                                                            <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                                                <input type="text" class="form-control text-left" placeholder="Completion Date" id="completion_date">
                                                                <span class="fa fa-calendar"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="taskname" class="docUploadResponse mb-0">Upload Document</label>
                                                            <div class="d-flex" style="gap:10px;"> 
                                                                <div class=" input-group inputDropifyResponse">
                                                                    <div
                                                                        class="image-upload text-left uploadDocDropify">
                                                                        <label for="project_document">
                                                                        </label>
                                                                        <input class="dropify" type="file"
                                                                            id="project_document"
                                                                            name="project_document">
                                                                    </div>
                                                                    <span class="ml-1 mt-3 onlyjpg"> Only
                                                                        .jpg, .png, .pdf, .docx and .xlsx
                                                                        
                                                                </div>
                                                                <ul id="clearance_file_list" class="new_listing d-flex p-0">
                                                                    <li class=" p-0 bg-transparent border-0">
                                                                        <div class="relative boxs_doc rounded-2 ">
                                                                            <div class="boxs_doc border border-1 rounded-2 px-2 py-1">
                                                                                <a href="#" target="_blank">
                                                                                    <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </li>      
                                                                    <li class=" p-0 bg-transparent border-0">
                                                                        <div class="relative boxs_doc rounded-2 ">
                                                                            <div class="boxs_doc border border-1 rounded-2 px-2 py-1">
                                                                                <a href="#" target="_blank">
                                                                                    <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </li>      
                                                                         
                                                                </ul>
                                                            </div>
                                                            <!-- <?php if(isset($project) && !empty($project)){ 
                                                                if($project->project_document != null){?>
                                                            <a class="font-weight-bolder" target="_blank"
                                                                title="<?php echo @$project->project_document; ?>"
                                                                href="<?=base_url(PROJECT_DOCUMENT.'/'.$project->project_document)?>">
                                                                Download Document
                                                            </a>
                                                            <?php }
                                                                else {echo ''; }} ?> -->
                                                            <span id="error_project_document" class="text-danger"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="panel-heading" id="heading10">
                                            <h2 class="mb-0 panel-title">
                                                <button class="text-left collapsed" type="button" data-toggle="collapse" data-target="#collapse10" aria-expanded="false" aria-controls="collapse10">
                                                Land Acquisition 
                                                </button>
                                            </h2>
                                        </div>
                                        <div id="collapse10" class="collapse" aria-labelledby="heading10" data-parent="#accordion">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-12 mb-3">
                                                        <div class="form-group d-flex align-items-center row">
                                                            <label for="" class="font-weight-semibold m-0 col-md-2 pl-0">Land Acquisition Required</label>
                                                            <div class="col-md-8 ">
                                                                <div class="custom-control custom-radio custom-control-inline mr-5">
                                                                    <input type="radio" id="land1" name="land" class="custom-control-input">
                                                                    <label class="custom-control-label" for="land1">Yes</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline">
                                                                    <input type="radio" id="land2" name="land" class="custom-control-input">
                                                                    <label class="custom-control-label" for="land2">No</label>
                                                                </div>
                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <div class="form-group d-flex align-items-center row">
                                                            <label for="" class="font-weight-semibold m-0 col-md-2 pl-0">Land Acquisition Status</label>
                                                            <div class="col-md-8 ">
                                                                <div class="custom-control custom-radio custom-control-inline mr-4">
                                                                    <input type="radio" id="status1" name="status" class="custom-control-input">
                                                                    <label class="custom-control-label" for="status1">Started</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline mr-4">
                                                                    <input type="radio" id="status2" name="status" class="custom-control-input">
                                                                    <label class="custom-control-label" for="status2">To be Started
                                                                    </label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline ">
                                                                    <input type="radio" id="status3" name="status" class="custom-control-input">
                                                                    <label class="custom-control-label" for="status3">Pending for Approval 
                                                                    </label>
                                                                </div>
                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <div class="form-group d-flex align-items-center row">
                                                            <label for="" class="font-weight-semibold m-0 col-md-2 pl-0">Land Type</label>
                                                            <div class="col-md-8 ">
                                                                <div class="custom-control custom-radio custom-control-inline mr-4 pr-2">
                                                                    <input type="radio" id="type1" name="type" class="custom-control-input">
                                                                    <label class="custom-control-label" for="type1">Public</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline mr-4">
                                                                    <input type="radio" id="type2" name="type" class="custom-control-input">
                                                                    <label class="custom-control-label" for="type2">Private
                                                                    </label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline ">
                                                                    <input type="radio" id="type3" name="type" class="custom-control-input">
                                                                    <label class="custom-control-label" for="type3">Both Public and Private
                                                                    </label>
                                                                </div>
                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="form-group">
                                                            <label for="land_acquisition_document" class="font-weight-semibold">Land Acquisition Description</label>
                                                           <textarea name="land_description" id="land_description" rows="3" placeholder="Type here.." class="form-control"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="form-group">
                                                            <label for="land_acquisition_document" class="font-weight-semibold">Land Acquisition Area (In acres)</label>
                                                           <input type="text" id="land_area" name="land_area"  class="form-control" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="">Land Acquisition Amount </label>
                                                            <div class="position-relative">
                                                                <span class="currency">INR</span>
                                                                <input type="text" class="form-control pl-5" placeholder="Enter Land Acquisition Amount">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="">Compensation Amount </label>
                                                            <div class="position-relative">
                                                                <span class="currency">INR</span>
                                                                <input type="text" class="form-control pl-5" placeholder="Enter Compensation Amount">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="panel-heading" id="heading4">
                                            <h2 class="mb-0 panel-title">
                                                <button class="text-left collapsed" type="button" data-toggle="collapse" data-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                                Technical / Administrative Approval 
                                                </button>
                                            </h2>
                                        </div>
                                        <div id="collapse4" class="collapse" aria-labelledby="heading4" data-parent="#accordion">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="form-group d-flex align-items-center">
                                                            <label for="" class="font-weight-semibold m-0">Technical Sanction</label>
                                                            <div class="d-block ml-5">
                                                                <div class="custom-control custom-radio custom-control-inline mr-5">
                                                                    <input type="radio" id="mantri1" name="mantri_approval" class="custom-control-input">
                                                                    <label class="custom-control-label" for="mantri1">Completed</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline mr-5">
                                                                    <input type="radio" id="mantri2" name="mantri_approval" class="custom-control-input">
                                                                    <label class="custom-control-label" for="mantri2">Pending</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline">
                                                                    <input type="radio" id="mantri3" name="mantri_approval" class="custom-control-input">
                                                                    <label class="custom-control-label" for="mantri3">Not Required</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="" class="font-weight-semibold">Date of Technical Sanction </label>
                                                            <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                                                <input type="text" class="form-control text-left" placeholder="Select Date" id="start_date">
                                                                <span class="fa fa-calendar"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="" class="font-weight-semibold">Technical Sanction Amount</label>
                                                            <div class="position-relative">
                                                                <span class="currency">INR</span>
                                                                <input type="text" class="form-control pl-5" placeholder="Enter Technical Sanction Amount">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="taskname" class="docUploadResponse mb-0">Upload Document</label>
                                                            <div class="d-flex" style="gap:10px;"> 
                                                                <div class=" input-group inputDropifyResponse">
                                                                    <div
                                                                        class="image-upload text-left uploadDocDropify">
                                                                        <label for="project_document">
                                                                        </label>
                                                                        <input class="dropify" type="file"
                                                                            id="project_document"
                                                                            name="project_document">
                                                                    </div>
                                                                    <span class="ml-1 mt-3 onlyjpg"> Only
                                                                        .jpg, .png, .pdf, .docx and .xlsx
                                                                        
                                                                </div>
                                                                <ul id="clearance_file_list" class="new_listing d-flex p-0">
                                                                    <li class=" p-0 bg-transparent border-0">
                                                                        <div class="relative boxs_doc rounded-2 ">
                                                                            <div class="boxs_doc border border-1 rounded-2 px-2 py-1">
                                                                                <a href="#" target="_blank">
                                                                                    <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </li>      
                                                                    <li class=" p-0 bg-transparent border-0">
                                                                        <div class="relative boxs_doc rounded-2 ">
                                                                            <div class="boxs_doc border border-1 rounded-2 px-2 py-1">
                                                                                <a href="#" target="_blank">
                                                                                    <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </li>      
                                                                         
                                                                </ul>
                                                            </div>
                                                            <!-- <?php if(isset($project) && !empty($project)){ 
                                                                if($project->project_document != null){?>
                                                            <a class="font-weight-bolder" target="_blank"
                                                                title="<?php echo @$project->project_document; ?>"
                                                                href="<?=base_url(PROJECT_DOCUMENT.'/'.$project->project_document)?>">
                                                                Download Document
                                                            </a>
                                                            <?php }
                                                                else {echo ''; }} ?> -->
                                                            <span id="error_project_document" class="text-danger"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr class="mb-4 mt-2"/>
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="form-group d-flex align-items-center">
                                                            <label for="" class="font-weight-semibold m-0">Administrative Sanction</label>
                                                            <div class="d-block ml-5">
                                                                <div class="custom-control custom-radio custom-control-inline mr-5">
                                                                    <input type="radio" id="mantri1" name="mantri_approval" class="custom-control-input">
                                                                    <label class="custom-control-label" for="mantri1">Completed</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline mr-5">
                                                                    <input type="radio" id="mantri2" name="mantri_approval" class="custom-control-input">
                                                                    <label class="custom-control-label" for="mantri2">Pending</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline ">
                                                                    <input type="radio" id="mantri3" name="mantri_approval" class="custom-control-input">
                                                                    <label class="custom-control-label" for="mantri3">Not Required</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="" class="font-weight-semibold">Date of Administrative Sanction </label>
                                                            <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                                                <input type="text" class="form-control text-left" placeholder="Select Date" id="start_date">
                                                                <span class="fa fa-calendar"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="" class="font-weight-semibold">Administrative Sanction Amount</label>
                                                            <div class="position-relative">
                                                                <span class="currency">INR</span>
                                                                <input type="text" class="form-control pl-5" placeholder="Enter Technical Sanction Amount">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="taskname" class="docUploadResponse mb-0">Upload Document</label>
                                                            <div class="d-flex" style="gap:10px;"> 
                                                                <div class=" input-group inputDropifyResponse">
                                                                    <div
                                                                        class="image-upload text-left uploadDocDropify">
                                                                        <label for="project_document">
                                                                        </label>
                                                                        <input class="dropify" type="file"
                                                                            id="project_document"
                                                                            name="project_document">
                                                                    </div>
                                                                    <span class="ml-1 mt-3 onlyjpg"> Only
                                                                        .jpg, .png, .pdf, .docx and .xlsx
                                                                        
                                                                </div>
                                                                <ul id="clearance_file_list" class="new_listing d-flex p-0">
                                                                    <li class=" p-0 bg-transparent border-0">
                                                                        <div class="relative boxs_doc rounded-2 ">
                                                                            <div class="boxs_doc border border-1 rounded-2 px-2 py-1">
                                                                                <a href="#" target="_blank">
                                                                                    <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </li>      
                                                                    <li class=" p-0 bg-transparent border-0">
                                                                        <div class="relative boxs_doc rounded-2 ">
                                                                            <div class="boxs_doc border border-1 rounded-2 px-2 py-1">
                                                                                <a href="#" target="_blank">
                                                                                    <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </li>      
                                                                         
                                                                </ul>
                                                            </div>
                                                            <!-- <?php if(isset($project) && !empty($project)){ 
                                                                if($project->project_document != null){?>
                                                            <a class="font-weight-bolder" target="_blank"
                                                                title="<?php echo @$project->project_document; ?>"
                                                                href="<?=base_url(PROJECT_DOCUMENT.'/'.$project->project_document)?>">
                                                                Download Document
                                                            </a>
                                                            <?php }
                                                                else {echo ''; }} ?> -->
                                                            <span id="error_project_document" class="text-danger"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="panel-heading" id="heading5">
                                            <h2 class="mb-0 panel-title">
                                                <button class=" text-left collapsed" type="button" data-toggle="collapse" data-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                                Tender Process
                                                </button>
                                            </h2>
                                        </div>
                                        <div id="collapse5" class="collapse" aria-labelledby="heading5" data-parent="#accordion">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-12 mb-3">
                                                        <div class="d-flex justify-content-between align-items-center text-red">
                                                            <h3 class="font-size-18">Tender Process First Call</h3>
                                                            <button type="button" class="px-5 btn btn-primary createTask red-tooltip">Add New Call</button>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <div class="form-group d-flex align-items-center row">
                                                            <label for="" class="font-weight-semibold m-0 col-md-2 pl-0">Tender Published</label>
                                                            <div class="col-md-8 ">
                                                                <div class="custom-control custom-radio custom-control-inline mr-5">
                                                                    <input type="radio" id="land1" name="land" class="custom-control-input">
                                                                    <label class="custom-control-label" for="land1">Yes</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline ">
                                                                    <input type="radio" id="land2" name="land" class="custom-control-input">
                                                                    <label class="custom-control-label" for="land2">No</label>
                                                                </div>
                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="" class="font-weight-semibold">Tender Published Date</label>
                                                            <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                                                <input type="text" class="form-control text-left" placeholder="Select Date" id="start_date">
                                                                <span class="fa fa-calendar"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="" class="font-weight-semibold">Tender Closing Date</label>
                                                            <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                                                <input type="text" class="form-control text-left" placeholder="Select Date" id="start_date">
                                                                <span class="fa fa-calendar"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="taskname" class="docUploadResponse mb-0">Upload Document</label>
                                                            <div class="d-flex" style="gap:10px;"> 
                                                                <div class=" input-group inputDropifyResponse">
                                                                    <div
                                                                        class="image-upload text-left uploadDocDropify">
                                                                        <label for="project_document">
                                                                        </label>
                                                                        <input class="dropify" type="file"
                                                                            id="project_document"
                                                                            name="project_document">
                                                                    </div>
                                                                    <span class="ml-1 mt-3 onlyjpg"> Only
                                                                        .jpg, .png, .pdf, .docx and .xlsx
                                                                        
                                                                </div>
                                                                <ul id="clearance_file_list" class="new_listing d-flex p-0">
                                                                    <li class=" p-0 bg-transparent border-0">
                                                                        <div class="relative boxs_doc rounded-2 ">
                                                                            <div class="boxs_doc border border-1 rounded-2 px-2 py-1">
                                                                                <a href="#" target="_blank">
                                                                                    <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </li>      
                                                                    <li class=" p-0 bg-transparent border-0">
                                                                        <div class="relative boxs_doc rounded-2 ">
                                                                            <div class="boxs_doc border border-1 rounded-2 px-2 py-1">
                                                                                <a href="#" target="_blank">
                                                                                    <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </li>      
                                                                         
                                                                </ul>
                                                            </div>
                                                            <!-- <?php if(isset($project) && !empty($project)){ 
                                                                if($project->project_document != null){?>
                                                            <a class="font-weight-bolder" target="_blank"
                                                                title="<?php echo @$project->project_document; ?>"
                                                                href="<?=base_url(PROJECT_DOCUMENT.'/'.$project->project_document)?>">
                                                                Download Document
                                                            </a>
                                                            <?php }
                                                                else {echo ''; }} ?> -->
                                                            <span id="error_project_document" class="text-danger"></span>
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-3 mb-3">
                                                        <div class="form-group d-flex align-items-center row">
                                                            <label for="" class="font-weight-semibold mb-2 col-md-12 pl-0">Technical Evaluation</label>
                                                            <div class="col-md-12 pl-0">
                                                                <div class="custom-control custom-radio custom-control-inline mr-5">
                                                                    <input type="radio" id="land1" name="land" class="custom-control-input">
                                                                    <label class="custom-control-label" for="land1">Yes</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline ">
                                                                    <input type="radio" id="land2" name="land" class="custom-control-input">
                                                                    <label class="custom-control-label" for="land2">No</label>
                                                                </div>
                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="" class="font-weight-semibold">Technical Evaluation Date</label>
                                                            <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                                                <input type="text" class="form-control text-left" placeholder="Select Date" id="start_date">
                                                                <span class="fa fa-calendar"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 mb-3">
                                                        <div class="form-group d-flex align-items-center row">
                                                            <label for="" class="font-weight-semibold mb-2 col-md-12 pl-0">Financial Evaluation</label>
                                                            <div class="col-md-12 pl-0">
                                                                <div class="custom-control custom-radio custom-control-inline mr-5">
                                                                    <input type="radio" id="land1" name="land" class="custom-control-input">
                                                                    <label class="custom-control-label" for="land1">Yes</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline ">
                                                                    <input type="radio" id="land2" name="land" class="custom-control-input">
                                                                    <label class="custom-control-label" for="land2">No</label>
                                                                </div>
                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="" class="font-weight-semibold">Financial Evaluation Date</label>
                                                            <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                                                <input type="text" class="form-control text-left" placeholder="Select Date" id="start_date">
                                                                <span class="fa fa-calendar"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 mb-3">
                                                        <div class="form-group d-flex align-items-center row">
                                                            <label for="" class="font-weight-semibold mb-2 col-md-12 pl-0">Financial Sanction</label>
                                                            <div class="col-md-12 pl-0">
                                                                <div class="custom-control custom-radio custom-control-inline mr-5">
                                                                    <input type="radio" id="land1" name="land" class="custom-control-input">
                                                                    <label class="custom-control-label" for="land1">Yes</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline ">
                                                                    <input type="radio" id="land2" name="land" class="custom-control-input">
                                                                    <label class="custom-control-label" for="land2">No</label>
                                                                </div>
                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="" class="font-weight-semibold">Financial Sanction Date</label>
                                                            <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                                                <input type="text" class="form-control text-left" placeholder="Select Date" id="start_date">
                                                                <span class="fa fa-calendar"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="taskname" class="docUploadResponse mb-0">Upload Document</label>
                                                            <div class="d-flex" style="gap:10px;"> 
                                                                <div class=" input-group inputDropifyResponse">
                                                                    <div
                                                                        class="image-upload text-left uploadDocDropify">
                                                                        <label for="project_document">
                                                                        </label>
                                                                        <input class="dropify" type="file"
                                                                            id="project_document"
                                                                            name="project_document">
                                                                    </div>
                                                                    <span class="ml-1 mt-3 onlyjpg"> Only
                                                                        .jpg, .png, .pdf, .docx and .xlsx
                                                                        
                                                                </div>
                                                                <ul id="clearance_file_list" class="new_listing d-flex p-0">
                                                                    <li class=" p-0 bg-transparent border-0">
                                                                        <div class="relative boxs_doc rounded-2 ">
                                                                            <div class="boxs_doc border border-1 rounded-2 px-2 py-1">
                                                                                <a href="#" target="_blank">
                                                                                    <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </li>      
                                                                    <li class=" p-0 bg-transparent border-0">
                                                                        <div class="relative boxs_doc rounded-2 ">
                                                                            <div class="boxs_doc border border-1 rounded-2 px-2 py-1">
                                                                                <a href="#" target="_blank">
                                                                                    <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </li>      
                                                                         
                                                                </ul>
                                                            </div>
                                                            <!-- <?php if(isset($project) && !empty($project)){ 
                                                                if($project->project_document != null){?>
                                                            <a class="font-weight-bolder" target="_blank"
                                                                title="<?php echo @$project->project_document; ?>"
                                                                href="<?=base_url(PROJECT_DOCUMENT.'/'.$project->project_document)?>">
                                                                Download Document
                                                            </a>
                                                            <?php }
                                                                else {echo ''; }} ?> -->
                                                            <span id="error_project_document" class="text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <div class="form-group d-flex align-items-center row">
                                                            <label for="" class="font-weight-semibold mb-0 col-md-2 pl-0">Tender Successful</label>
                                                            <div class="col-md-8 ">
                                                                <div class="custom-control custom-radio custom-control-inline mr-5">
                                                                    <input type="radio" id="land1" name="land" class="custom-control-input">
                                                                    <label class="custom-control-label" for="land1">Yes</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline ">
                                                                    <input type="radio" id="land2" name="land" class="custom-control-input">
                                                                    <label class="custom-control-label" for="land2">No</label>
                                                                </div>
                                                                
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="panel-heading" id="heading6">
                                            <h2 class="mb-0 panel-title">
                                                <button class=" text-left collapsed" type="button" data-toggle="collapse" data-target="#collapse6" aria-expanded="false" aria-controls="collapse6">
                                                Work Process 
                                                </button>
                                            </h2>
                                        </div>
                                        <div id="collapse6" class="collapse" aria-labelledby="heading6" data-parent="#accordion">
                                            <div class="card-body">
                                               <div class="row">
                                                    <div class="col-md-3 mb-3">
                                                        <div class="form-group d-flex align-items-center row">
                                                            <label class="font-weight-semibold mb-2 col-12 pl-0">Vender (Contractor) Onboard</label>
                                                            <div class="col-md-12 pl-0">
                                                                <div class="custom-control custom-radio custom-control-inline mr-5">
                                                                    <input type="radio" id="land1" name="land" class="custom-control-input">
                                                                    <label class="custom-control-label" for="land1">Yes</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline">
                                                                    <input type="radio" id="land2" name="land" class="custom-control-input">
                                                                    <label class="custom-control-label" for="land2">No</label>
                                                                </div>
                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 mb-3">
                                                        <div class="form-group">
                                                            <label>Vendor Name</label>
                                                            <select name="vendor_name" id="vendor_name" class="form-control">
                                                                <option value="0">Select Vendor Name</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 mb-3">
                                                        <div class="form-group d-flex align-items-center row">
                                                            <label class="font-weight-semibold mb-2 col-12 pl-0">LOI Issued</label>
                                                            <div class="col-md-12 pl-0">
                                                                <div class="custom-control custom-radio custom-control-inline mr-5">
                                                                    <input type="radio" id="land1" name="land" class="custom-control-input">
                                                                    <label class="custom-control-label" for="land1">Yes</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline ">
                                                                    <input type="radio" id="land2" name="land" class="custom-control-input">
                                                                    <label class="custom-control-label" for="land2">No</label>
                                                                </div>
                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 mb-3">
                                                        <div class="form-group">
                                                            <label for="" class="font-weight-semibold">LOI Date</label>
                                                            <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                                                <input type="text" class="form-control text-left" placeholder="Select Date" id="start_date">
                                                                <span class="fa fa-calendar"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="taskname" class="docUploadResponse mb-0">Upload Document</label>
                                                            <div class="d-flex" style="gap:10px;"> 
                                                                <div class=" input-group inputDropifyResponse">
                                                                    <div
                                                                        class="image-upload text-left uploadDocDropify">
                                                                        <label for="project_document">
                                                                        </label>
                                                                        <input class="dropify" type="file"
                                                                            id="project_document"
                                                                            name="project_document">
                                                                    </div>
                                                                    <span class="ml-1 mt-3 onlyjpg"> Only
                                                                        .jpg, .png, .pdf, .docx and .xlsx
                                                                        
                                                                </div>
                                                                <ul id="clearance_file_list" class="new_listing d-flex p-0">
                                                                    <li class=" p-0 bg-transparent border-0">
                                                                        <div class="relative boxs_doc rounded-2 ">
                                                                            <div class="boxs_doc border border-1 rounded-2 px-2 py-1">
                                                                                <a href="#" target="_blank">
                                                                                    <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </li>      
                                                                    <li class=" p-0 bg-transparent border-0">
                                                                        <div class="relative boxs_doc rounded-2 ">
                                                                            <div class="boxs_doc border border-1 rounded-2 px-2 py-1">
                                                                                <a href="#" target="_blank">
                                                                                    <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </li>      
                                                                         
                                                                </ul>
                                                            </div>
                                                            <!-- <?php if(isset($project) && !empty($project)){ 
                                                                if($project->project_document != null){?>
                                                            <a class="font-weight-bolder" target="_blank"
                                                                title="<?php echo @$project->project_document; ?>"
                                                                href="<?=base_url(PROJECT_DOCUMENT.'/'.$project->project_document)?>">
                                                                Download Document
                                                            </a>
                                                            <?php }
                                                                else {echo ''; }} ?> -->
                                                            <span id="error_project_document" class="text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2 mb-3">
                                                        <div class="form-group d-flex align-items-center row">
                                                            <label class="font-weight-semibold mb-2 col-12 pl-0">Agreement Signed</label>
                                                            <div class="col-md-12 pl-0">
                                                                <div class="custom-control custom-radio custom-control-inline mr-2">
                                                                    <input type="radio" id="land1" name="land" class="custom-control-input">
                                                                    <label class="custom-control-label" for="land1">Yes</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline ">
                                                                    <input type="radio" id="land2" name="land" class="custom-control-input">
                                                                    <label class="custom-control-label" for="land2">No</label>
                                                                </div>
                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="" class="font-weight-semibold">Agreement Date</label>
                                                            <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                                                <input type="text" class="form-control text-left" placeholder="Select Date" id="start_date">
                                                                <span class="fa fa-calendar"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="" class="font-weight-semibold">Agreement Amount</label>
                                                            <div class="position-relative">
                                                                <span class="currency">INR</span>
                                                                <input type="text" class="form-control pl-5" placeholder="Enter Agreement Amount">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 mb-3">
                                                        <div class="form-group d-flex align-items-center row">
                                                            <label class="font-weight-semibold mb-2 col-12 pl-0">Work Order Issued</label>
                                                            <div class="col-md-12 pl-0">
                                                                <div class="custom-control custom-radio custom-control-inline mr-5">
                                                                    <input type="radio" id="land1" name="land" class="custom-control-input">
                                                                    <label class="custom-control-label" for="land1">Yes</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline ">
                                                                    <input type="radio" id="land2" name="land" class="custom-control-input">
                                                                    <label class="custom-control-label" for="land2">No</label>
                                                                </div>
                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 mb-3">
                                                        <div class="form-group">
                                                            <label for="" class="font-weight-semibold">Work Order Issue Date</label>
                                                            <div class="input-daterange input-group position-relative" data-provide="datepicker">
                                                                <input type="text" class="form-control text-left" placeholder="Select Date" id="start_date">
                                                                <span class="fa fa-calendar"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="taskname" class="docUploadResponse mb-0">Upload Document</label>
                                                            <div class="d-flex" style="gap:10px;"> 
                                                                <div class=" input-group inputDropifyResponse">
                                                                    <div
                                                                        class="image-upload text-left uploadDocDropify">
                                                                        <label for="project_document">
                                                                        </label>
                                                                        <input class="dropify" type="file"
                                                                            id="project_document"
                                                                            name="project_document">
                                                                    </div>
                                                                    <span class="ml-1 mt-3 onlyjpg"> Only
                                                                        .jpg, .png, .pdf, .docx and .xlsx
                                                                        
                                                                </div>
                                                                <ul id="clearance_file_list" class="new_listing d-flex p-0">
                                                                    <li class=" p-0 bg-transparent border-0">
                                                                        <div class="relative boxs_doc rounded-2 ">
                                                                            <div class="boxs_doc border border-1 rounded-2 px-2 py-1">
                                                                                <a href="#" target="_blank">
                                                                                    <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </li>      
                                                                    <li class=" p-0 bg-transparent border-0">
                                                                        <div class="relative boxs_doc rounded-2 ">
                                                                            <div class="boxs_doc border border-1 rounded-2 px-2 py-1">
                                                                                <a href="#" target="_blank">
                                                                                    <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </li>      
                                                                         
                                                                </ul>
                                                            </div>
                                                            <!-- <?php if(isset($project) && !empty($project)){ 
                                                                if($project->project_document != null){?>
                                                            <a class="font-weight-bolder" target="_blank"
                                                                title="<?php echo @$project->project_document; ?>"
                                                                href="<?=base_url(PROJECT_DOCUMENT.'/'.$project->project_document)?>">
                                                                Download Document
                                                            </a>
                                                            <?php }
                                                                else {echo ''; }} ?> -->
                                                            <span id="error_project_document" class="text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <div class="form-group d-flex align-items-center row">
                                                            <label class="font-weight-semibold mb-2 col-12 pl-0">Implementation Started</label>
                                                            <div class="col-md-12 pl-0">
                                                                <div class="custom-control custom-radio custom-control-inline mr-5">
                                                                    <input type="radio" id="land1" name="land" class="custom-control-input">
                                                                    <label class="custom-control-label" for="land1">Yes</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline ">
                                                                    <input type="radio" id="land2" name="land" class="custom-control-input">
                                                                    <label class="custom-control-label" for="land2">No</label>
                                                                </div>
                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                               </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="panel-heading" id="heading7">
                                            <h2 class="mb-0 panel-title">
                                                <button class=" text-left collapsed" type="button" data-toggle="collapse" data-target="#collapse7" aria-expanded="false" aria-controls="collapse7">
                                                Fund Break Up
                                                </button>
                                            </h2>
                                        </div>
                                        <div id="collapse7" class="collapse" aria-labelledby="heading7" data-parent="#accordion">
                                            <div class="card-body">
                                                <div class="newTableTocalculate" id="donorAgencyList">
                                                    <table
                                                        class="datatable table table-striped table-bordered task_table_list">
                                                        <thead class=" text-left col-md-12">
                                                            <tr>
                                                                <th scope="col" class="sno" width="3%">S.No.</th>
                                                                <th scope="col" width="30%">Funding Agency</th>
                                                                <th width="20%" scope="col">Fund Sanctioned (₹)</th>
                                                                <th width="20%" scope="col">Fund Released (₹)</th>
                                                                <th width="20%" scope="col">Fund Utilized (₹)</th>
                                                                <th scope="col" width="5%">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="donor_agency_rows" id="donor_agency_rows">
                                                            <?php if(!empty($selected_donor_agency)){ $i=0; $selected_donar_agency_id=0;
                                                        foreach($selected_donor_agency as $donarVal){ $i++;?>
                                                            <tr class="tr_donor_agency">
                                                                <td><span class="donor_sr"><?php echo $i;?> </span></td>
                                                                <td>
                                                                    <select
                                                                        class="inner form-control nameofAgecy donar_agency_id"
                                                                        id="donar_agency_id" name="donar_agency_id[]">
                                                                        <option value=""> Select Funding Agency</option>
                                                                        <?php if (!empty($selectedAgenciesList)) { 
                                                                                foreach($selectedAgenciesList as $agencyVal){ 
                                                                                if($agencyVal->agency_id == $donarVal->agency_id){ $selected_donar_agency_id = $agencyVal->agency_id; }?>
                                                                        <option value="<?php echo $agencyVal->agency_id;?>"
                                                                            <?php if($agencyVal->agency_id == $donarVal->agency_id){ echo 'selected'; } ?>>
                                                                            <?php echo $agencyVal->agency_name;?>
                                                                        </option>
                                                                        <?php } } ?>
                                                                    </select>
                                                                    <span class="err_cls" id="err_donar_agency_id"></span>
                                                                </td>
                                                                <td>
                                                                    <input type="text"
                                                                        class="donar_amount_donated red-tooltip w-100 form-control"
                                                                        data-placement="bottom" type="button"
                                                                        title="Enter Fund Sanctioned"
                                                                        id="donar_amount_donated"
                                                                        name="donar_amount_donated[]"
                                                                        value="<?php echo $donarVal->donar_amount_donated;?>"
                                                                        onkeypress="onlynumeric(event)">
                                                                    <span class="err_cls"
                                                                        id="err_donar_amount_donated"></span>
                                                                </td>
                                                                <td>
                                                                    <input type="text"
                                                                        class="donar_amount_donated red-tooltip w-100 form-control"
                                                                        data-placement="bottom" type="button"
                                                                        title="Enter Fund Released"
                                                                        id="donar_amount_donated"
                                                                        name="donar_amount_donated[]"
                                                                        value="<?php echo $donarVal->donar_amount_donated;?>"
                                                                        onkeypress="onlynumeric(event)">
                                                                    <span class="err_cls"
                                                                        id="err_donar_amount_donated"></span>
                                                                </td>
                                                                <td>
                                                                    <?php  
                                                                    // get donar agency utilized amount
                                                                    $amountUtilized=0;
                                                                    if(isset($project) && !empty($project)){  
                                                                    $amountUtilized = $this->CommonMdl->getDonarAgencyAmountUtlized($project->project_id, $selected_donar_agency_id);
                                                                    }
                                                                    ?>
                                                                    <input type="text"
                                                                        class="disableCls donar_amount_utilised form-control"
                                                                        id="donar_amount_utilised"
                                                                        name="donar_amount_utilised[]"
                                                                        value="<?php echo ( $amountUtilized);?>"
                                                                        onkeypress="onlynumeric(event)" readonly />
                                                                    <span class="err_cls"
                                                                        id="err_donar_amount_utilised"></span>
                                                                </td>
                                                                <td>
                                                                    <div class="flexRow">
                                                                        <div class="input-field add_sec_txt_tool mile_based_add"
                                                                            style="display:<?php if(count($selected_donor_agency)==$i){echo 'block';}else{ echo 'none'; } ?>">
                                                                            <span class="tooltips_hover relative" id="">
                                                                                <i class="fa fas fa-plus red-tooltip"
                                                                                    data-placement="bottom" type="button"
                                                                                    id="" name="" title="Add funding Agency"
                                                                                    style="color: #28a319!important;"
                                                                                    aria-hidden="true"></i>
                                                                            </span>
                                                                        </div>
                                                                        <div class="input-field add_sec_txt_tool mile_based_remove"
                                                                            style="display:<?php if(count($selected_donor_agency)!=$i){echo 'block';}else{ echo 'block'; } ?>">
                                                                            <span class=" tooltips_hover relative">
                                                                                <i class="fas fa-trash-alt red-tooltip"
                                                                                    data-placement="bottom" type="button"
                                                                                    id="" name=""
                                                                                    title="Delete funding Agency"
                                                                                    style="color:red !important;"></i>
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <?php } }else{ ?>
                                                            <tr class="tr_donor_agency">
                                                                <td><span class="donor_sr">1 </span></td>
                                                                <td>
                                                                    <select
                                                                        class="inner form-control nameofAgecy donar_agency_id"
                                                                        id="donar_agency_id" name="donar_agency_id[]">
                                                                        <option value=""> Select Funding Agency</option>
                                                                        <?php if (!empty($selectedAgenciesList)) { 
                                                                                    foreach($selectedAgenciesList as $agencyVal){ 
                                                                                    if($agencyVal->agency_role_id==4){
                                                                                ?>
                                                                        <option value="<?php echo $agencyVal->agency_id;?>">
                                                                            <?php echo $agencyVal->agency_name;?>
                                                                        </option>
                                                                        <?php } } } ?>
                                                                    </select>
                                                                    <span class="err_cls" id="err_donar_agency_id"></span>
                                                                </td>
                                                                <td>
                                                                    <input type="text"
                                                                        class="donar_amount_donated red-tooltip w-100 form-control"
                                                                        data-placement="bottom" type="button"
                                                                        title="Enter Fund Sanctioned"
                                                                        id="donar_amount_donated"
                                                                        name="donar_amount_donated[]" value=""
                                                                        onkeypress="onlynumeric(event)">
                                                                    <span class="err_cls"
                                                                        id="err_donar_amount_donated"></span>
                                                                </td>
                                                                <td>
                                                                    <input type="text"
                                                                        class="donar_amount_donated red-tooltip w-100 form-control"
                                                                        data-placement="bottom" type="button"
                                                                        title="Enter Fund Released"
                                                                        id="donar_amount_donated"
                                                                        name="donar_amount_donated[]" value=""
                                                                        onkeypress="onlynumeric(event)">
                                                                    <span class="err_cls"
                                                                        id="err_donar_amount_donated"></span>
                                                                </td>
                                                                <td>
                                                                    <input type="text"
                                                                        class="disableCls donar_amount_utilised form-control"
                                                                        id="donar_amount_utilised"
                                                                        name="donar_amount_utilised[]" value=""
                                                                        onkeypress="onlynumeric(event)" readonly />
                                                                    <span class="err_cls"
                                                                        id="err_donar_amount_utilised"></span>
                                                                </td>
                                                                <td>
                                                                    <div class="flexRow">
                                                                        <div
                                                                            class="input-field add_sec_txt_tool mile_based_add">
                                                                            <span class="tooltips_hover relative" id="">
                                                                                <i class="fa fas fa-plus red-tooltip"
                                                                                    data-placement="bottom" type="button"
                                                                                    id="" name="" title="Add funding Agency"
                                                                                    style="color: #28a319 !important;"
                                                                                    aria-hidden="true"></i>
                                                                            </span>
                                                                        </div>
                                                                        <div
                                                                            class="input-field add_sec_txt_tool mile_based_remove">
                                                                            <span class=" tooltips_hover relative">
                                                                                <i class="fas fa-trash-alt red-tooltip"
                                                                                    data-placement="bottom" type="button"
                                                                                    id="" name=""
                                                                                    title="Delete funding Agency"
                                                                                    style="color:red!important;"></i>
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <?php } ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="panel-heading" id="heading8">
                                            <h2 class="mb-0 panel-title">
                                                <button class=" text-left collapsed" type="button" data-toggle="collapse" data-target="#collapse8" aria-expanded="false" aria-controls="collapse8">
                                                Project Dependencies 
                                                </button>
                                            </h2>
                                        </div>
                                        <div id="collapse8" class="collapse" aria-labelledby="heading8" data-parent="#accordion">
                                            <div class="card-body">
                                                <a href="<?=base_url('tts/task/ttstaskslist');?>" class="d-flex visit-link">Please visit the Action Tracking System (ATS) module to add and track dependencies <i class="fa fa-external-link"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="panel-heading" id="heading9">
                                            <h2 class="mb-0 panel-title">
                                                <button class=" text-left collapsed" type="button" data-toggle="collapse" data-target="#collapse9" aria-expanded="false" aria-controls="collapse9">
                                                Contact Information 
                                                </button>
                                            </h2>
                                        </div>
                                        <div id="collapse9" class="collapse" aria-labelledby="heading9" data-parent="#accordion">
                                            <div class="card-body">
                                            <table
                                                    class="datatable table table-striped table-bordered task_table_list">
                                                    <thead class="text-left col-md-12">
                                                        <tr>
                                                            <th scope="col" class="sno" width="3%">S.No.</th>
                                                            <th scope="col" style="width: 10%;">Designation</th>
                                                            <th scope="col" style="width: 36%;">Name</th>
                                                            <th scope="col">Agency</th>
                                                            <th scope="col" style="width: 20%;">Email ID</th>
                                                            <th scope="col" style="width: 17%;">Mobile No.</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="inputTypeAmt">
                                                        <tr>
                                                            <td>1</td>
                                                            <td>Nodal Officer</td>
                                                            <td>
                                                                <select class="inner form-control" id="contact_user_id"
                                                                    name="contact_user_id">
                                                                    <option value="">--Select User-- </option>
                                                                    <?php $contact_user_agency = ''; $contact_user_email = ''; $contact_user_mobile = '';
                                                                                if(!empty($userList)){
                                                                                foreach($userList as $userVal){ 
                                                                                if(!empty($project) && (@$project->contact_user_id == $userVal['user_id'])){ $contact_user_agency = $userVal['agency_name']; }
                                                                                if(!empty($project) && (@$project->contact_user_id == $userVal['user_id'])){ $contact_user_email = $userVal['user_email']; }
                                                                                if(!empty($project) && (@$project->contact_user_id == $userVal['user_id'])){ $contact_user_mobile = $userVal['user_mobile']; }
                                                                            ?>
                                                                    <option
                                                                        data-agency="<?php echo $userVal['agency_name']; ?>"
                                                                        data-email="<?php echo $userVal['user_email']; ?>"
                                                                        data-mobile="<?php echo $userVal['user_mobile']; ?>"
                                                                        value="<?php echo $userVal['user_id']; ?>"
                                                                        <?php if(!empty($project) && (@$project->contact_user_id == $userVal['user_id'])){ echo 'selected'; }?>>
                                                                        <?php echo $userVal['user_full_name']; ?>
                                                                    </option>
                                                                    <?php } } ?>
                                                                </select>
                                                                <span class="err_cls" id="err_contact_user_id"></span>
                                                            </td>
                                                            <td><input type="text"
                                                                    class="disableCls contact_user_agency form-control"
                                                                    name="contact_user_agency" id="contact_user_agency"
                                                                    value="<?php echo $contact_user_agency;?>" readonly>
                                                            </td>
                                                            <td><input type="text" class="disableCls contact_user_email form-control"
                                                                    name="contact_user_email" id="contact_user_email"
                                                                    value="<?php echo $contact_user_email;?>" readonly>
                                                            </td>
                                                            <td><input type="text"
                                                                    class="disableCls contact_user_mobile form-control"
                                                                    name="contact_user_mobile" id="contact_user_mobile"
                                                                    value="<?php echo $contact_user_mobile;?>" readonly>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>2</td>
                                                            <td>Finance Officer</td>
                                                            <td>
                                                                <select class="inner form-control"
                                                                    id="finance_contact_user_id"
                                                                    name="finance_contact_user_id">
                                                                    <option value="">--Select User-- </option>
                                                                    <?php $finance_contact_user_agency = ''; $finance_contact_user_email = ''; $finance_contact_user_mobile = '';
                                                                        if(!empty($userList)){
                                                                        foreach($userList as $userVal){ 
                                                                        if(!empty($project) && (@$project->finance_contact_user_id == $userVal['user_id'])){ $finance_contact_user_agency = $userVal['agency_name']; }
                                                                        if(!empty($project) && (@$project->finance_contact_user_id == $userVal['user_id'])){ $finance_contact_user_email = $userVal['user_email']; }
                                                                        if(!empty($project) && (@$project->finance_contact_user_id == $userVal['user_id'])){ $finance_contact_user_mobile = $userVal['user_mobile']; }
                                                                        
                                                                        ?>
                                                                    <option
                                                                        data-agency="<?php echo $userVal['agency_name']; ?>"
                                                                        data-email="<?php echo $userVal['user_email']; ?>"
                                                                        data-mobile="<?php echo $userVal['user_mobile']; ?>"
                                                                        value="<?php echo $userVal['user_id']; ?>"
                                                                        <?php if(!empty($project) && (@$project->finance_contact_user_id == $userVal['user_id'])){ echo 'selected'; }?>>
                                                                        <?php echo $userVal['user_full_name']; ?>
                                                                    </option>
                                                                    <?php } } ?>
                                                                </select>
                                                                <span class="err_cls"
                                                                    id="err_finance_contact_user_id"></span>
                                                            </td>
                                                            <td><input type="text"
                                                                    class="disableCls finance_contact_user_agency form-control"
                                                                    name="finance_contact_user_agency"
                                                                    id="finance_contact_user_agency"
                                                                    value="<?php echo $finance_contact_user_agency;?>"
                                                                    readonly></td>
                                                            <td><input type="text"
                                                                    class="disableCls finance_contact_user_email form-control"
                                                                    name="finance_contact_user_email"
                                                                    id="finance_contact_user_email"
                                                                    value="<?php echo $finance_contact_user_email;?>"
                                                                    readonly></td>
                                                            <td><input type="text"
                                                                    class="disableCls finance_contact_user_mobile form-control"
                                                                    name="finance_contact_user_mobile"
                                                                    id="finance_contact_user_mobile"
                                                                    value="<?php echo $finance_contact_user_mobile;?>"
                                                                    readonly></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="panel-heading" id="heading8">
                                            <h2 class="mb-0 panel-title">
                                                <button class=" text-left collapsed" type="button" data-toggle="collapse" data-target="#collapse11" aria-expanded="false" aria-controls="collapse11">
                                                Other Project Dependencies 
                                                </button>
                                            </h2>
                                        </div>
                                        <div id="collapse11" class="collapse" aria-labelledby="heading11" data-parent="#accordion">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label> Status</label>
                                                            <div class="">
                                                                <div class="input-group">
                                                                    <div class="switch-field">
                                                                        <input type="radio" id="active"
                                                                            name="project_status" id="active" value="1"
                                                                            checked
                                                                            <?php if(isset($project) && $project->project_status == 1) echo "checked";  ?> />
                                                                        <label for="active">Active</label>
                                                                        <input type="radio" id="inactive"
                                                                            name="project_status" value="0"
                                                                            <?php if(isset($project) && $project->project_status == 0) echo "checked";  ?> />
                                                                        <label for="inactive">Inactive</label>
                                                                    </div>
                                                                </div>
                                                                <span id="error_project_status"
                                                                    class="text-danger"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-9">
                                                        <div class="form-group row">
                                                            <label class="col-form-label col-lg-4"> Does this Centre
                                                                have dependencies on other Project ?</label>
                                                            <div class="input-group col-lg-3">
                                                                <?php $project_dependency = 'no'; if(isset($project) && $project->project_dependency == 'yes'){ $project_dependency = 'yes'; } ?>
                                                                <div class="switch-field1">
                                                                    <div class="custom-control custom-radio custom-control-inline">
                                                                        <input type="radio" id="yes" name="project_dependency" value="yes"
                                                                            <?php if($project_dependency == 'yes') echo "checked";  ?> class="custom-control-input"/>
                                                                        <label for="yes" class="custom-control-label">Yes</label>
                                                                    </div>
                                                                    <div class="custom-control custom-radio custom-control-inline">
                                                                        <input type="radio" id="no"
                                                                            name="project_dependency" value="no"
                                                                            <?php if($project_dependency == 'no') echo "checked"; ?> class="custom-control-input" />
                                                                        <label for="no" class="custom-control-label">No</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-5" id="dependent-project-wraper"
                                                                <?php if($project_dependency == 'no'){ ?>
                                                                style="display:none;"
                                                                <?php } ?>>
                                                                <div class="row">
                                                                    <label class="col-lg-12"> Dependent Projects</label>
                                                                    <div class="input-group col-lg-12 " id="">
                                                                        <select id="dependent-project"
                                                                            name="project_dependency_ids[]"
                                                                            placeholder=" Search Project"
                                                                            class="js-select2 form-control"
                                                                            multiple="multiple">
                                                                            <?php foreach ($project_list as $proVal) { ?>
                                                                            <option value="<?=$proVal->project_id ;?>"
                                                                                <?php if(in_array($proVal->project_id, $dependent_ids)) echo 'selected'; ?>>
                                                                                <?=$proVal->project_title;?>
                                                                            </option>
                                                                            <?php } ?>
                                                                        </select>
                                                                        <span id="error_dependent-project"
                                                                            class="text-danger"></span>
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
                                
                                <div class="row mt-4">
                                    <div class="col-lg-12 text-center">
                                        <ul class="list-inline responseInline">
                                            <li class="list-inline-item">
                                                <img id="load_icon"
                                                    src="<?=base_url('assets/public/loading_icon.gif');?>"
                                                    class="menu-icon">
                                                <input class="btn btn-primary createTask red-tooltip px-4"
                                                    type="button" id="project_submit" name="project_submit"
                                                    title="<?php if(isset($project) && !empty($project)) echo 'Click to Update Project'; else echo 'Click to Add Project';?>"
                                                    value="<?php if(isset($project) && !empty($project)) echo 'Update'; else echo 'Submit';?>">
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- end page title -->
                    <!-- <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <?php if(!empty($this->session->flashdata('message'))){ ?>
                                        <div class="alert alert-primary alert-dismissable" role="alert">
                                            <?php echo $this->session->flashdata('message'); ?>
                                        </div>
                                    <?php }?>
                                    <form id="user_form" class="outer-repeater float-none" action="" method="POST"
                                        enctype='multipart/form-data'>
                                        <input name="project_id" id="project_id"
                                            value="<?php if(isset($project) && !empty($project)){ echo $project->project_id; }?> "
                                            type="hidden" />
                                        <div data-repeater-list="outer-group" class="outer">
                                            <div data-repeater-item class="outer">
                                                <div class="form-group suvidhaMargin">
                                                    <div class="projectLine">
                                                        <div class="row">
                                                            <div class="col-sm-6 flex">
                                                                <label for="taskname"
                                                                    class="col-form-label pl-0">Project</label>
                                                                <div class="inputFields">
                                                                    <input id="project_title" name="project_title"
                                                                        type="text" class="form-control"
                                                                        placeholder="Enter Project"
                                                                        onkeyup="leftTrim(this)"
                                                                        value="<?php if(isset($project) && !empty($project)) echo $project->project_title; ?>">
                                                                    <span id="error_project_title"
                                                                        class="text-danger"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6 flex">
                                                                <label for="taskname"
                                                                    class="col-form-label partner-label">Agency
                                                                    Name</label>
                                                                <div class="inputFields">
                                                                    <div class="partner-name">
                                                                        <div class="form-group">
                                                                            <div class="input-group">
                                                                                <select
                                                                                    class="js-select2 form-control Partner_Name"
                                                                                    name="agency_id[]" id="agency_id"
                                                                                    placeholder="Select Agency"
                                                                                    multiple="multiple">
                                                                                    <?php if (isset($agencies) && !empty($agencies)) {
                                                                                    foreach ($agencies as $agency) {?>
                                                                                    <option
                                                                                        data-id="<?=$agency->agency_id ;?>"
                                                                                        value="<?=$agency->agency_id ;?>" <?php 
                                                                                        if(!empty($selected_agencies)){
                                                                                        foreach ($selected_agencies as $key => $value) {
                                                                                            if($agency->agency_id == $value->agency_id)
                                                                                            echo 'selected';
                                                                                            }
                                                                                            }
                                                                                            ?>>
                                                                                        <?=$agency->agency_name;?>
                                                                                    </option><?php }} ?>
                                                                                </select>
                                                                                <span id="error_agency_id"
                                                                                    class="text-danger"></span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-sm-6 flex">
                                                                <label for="taskname" class="col-form-label pl-0">Lead
                                                                    Department</label>
                                                                <div class="inputFields">
                                                                    <select class="departmentDropdown"
                                                                        name="project_department_id"
                                                                        id="project_department_id">
                                                                        <option value="">--select--</option>
                                                                        <?php if($departmentList){ 
                                                                        foreach($departmentList as $dptVal){ ?>
                                                                        <option
                                                                            value="<?php echo $dptVal->agency_id; ?>"
                                                                            <?php if(!empty($project) && ($project->project_department_id == $dptVal->agency_id)){ echo 'selected';} ?>>
                                                                            <?php echo $dptVal->agency_name; ?></option>
                                                                        <?php } } ?>
                                                                    </select>
                                                                </div>
                                                                <span id="error_project_department_id"
                                                                    class="text-danger"></span>
                                                            </div>
                                                            <div class="col-sm-6 flex">
                                                                <div class="box">
                                                                    <label for="taskname"
                                                                        class="col-form-label partner-label">Latitude</label>
                                                                    <div class="form-group">
                                                                        <div class=" input-group">
                                                                            <input type="text" name="project_lat"
                                                                                id="project_lat"
                                                                                value="<?php if(!empty($project)){ echo $project->project_lat; }?>"
                                                                                onkeypress="onlynumeric(event)">
                                                                            <span id="error_project_lat"
                                                                                class="text-danger">
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="box">
                                                                    <label for="taskname"
                                                                        class="col-form-label partner-label">Longitude</label>
                                                                    <div class=" form-group">
                                                                        <div class=" input-group">
                                                                            <input type="text" name="project_long"
                                                                                id="project_long"
                                                                                value="<?php if(!empty($project)){ echo $project->project_long; }?>"
                                                                                onkeypress="onlynumeric(event)">
                                                                            <span id="error_project_long"
                                                                                class="text-danger">
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                
                                                </div>
                                            </div>
                                            <div class="longituteLatitude-department ">
                                            </div>
                                            <div class="suvidhaMargin">
                                                <div class="form-group mb-0 topviewresponse" id="add_grneral1_data">
                                                <?php
                                                    $i=0;
                                                    if(isset($selected_stages) && !empty($selected_stages)){ ?>
                                                    <?php foreach ($selected_stages as $value) {  ?>
                                                    <div class="row <?php echo 'add_grneral1-'.$i;?>">
                                                        <label class="col-form-label col-lg-2">
                                                            <?php if($i == 0) {?> Select Stage <?php }?>&nbsp;
                                                        </label>
                                                        <div class="col-lg-10 stage-group">
                                                            <div class=" row align-items-center">
                                                                <div class="col-md-4" style="pointer-events: none;">
                                                                    <select class="inner form-control project_stage_id"
                                                                        style="width: 280px;" name="project_stage_id[]"
                                                                        id="project_stage_id<?=$i+1?>" required=""
                                                                        rowcount="<?=$i+1?>">
                                                                        <option value="0" selected=""></option>
                                                                        <?php
                                                                                if (isset($stages) && !empty($stages)) {
                                                                                foreach ($stages as $stage) { ?>
                                                                        <option value="<?=$stage->project_stage_id ;?>"
                                                                            <?php if( $stage->project_stage_id == $value->project_stage_id) echo 'selected'; ?>>
                                                                            <?=$stage->stage_name;?></option>
                                                                        <?php  } } ?>
                                                                        <option value="<?=$stage->project_stage_id ;?>">
                                                                        </option>
                                                                    </select>
                                                                    <span class="text-danger err_project_stage_id"
                                                                        id="error_project_stage_id<?=$i+1?>"
                                                                        class="text-danger"></span>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="row">
                                                                        <label class="col-form-label col-md-5 pr-0">Weightage (%)</label>

                                                                        <div class="col-md-7">
                                                                            <input type="text"
                                                                                onkeypress="onlynumeric(event)"
                                                                                name="project_stage_weighted[]"
                                                                                class="form-control"
                                                                                placeholder="Add stage weightage"
                                                                                value="<?=$stage_weighteds[$i]->project_stage_weighted;?>"
                                                                                id="project_stage_weighted<?=$i+1?>"
                                                                                rowcount="<?=$i+1?>">
                                                                            <span
                                                                                class="text-danger err_project_stage_weighted"
                                                                                id="error_project_stage_weighted<?=$i+1?>"
                                                                                class="text-danger"></span>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                                <?php if(!empty($value->selected_stage_tracks)){ $j = 0; ?>
                                                                <div class="col-md-3 d-none">
                                                                    <label><input type="checkbox" name="check"
                                                                            class="havetrack ml-4" checked> Is Track
                                                                        applicable?</label>
                                                                    <input type="hidden" name="havetrack[]" value="yes">
                                                                </div>
                                                                <?php if($i > 0){ ?>
                                                                <div class=""><a style="background: red!important;"
                                                                        href="javascript:void(0)"
                                                                        class="btn btn-primary btn-block btn_del_sm red-tooltip"
                                                                        data-backdrop="static" data-keyboard="false"
                                                                        title="Delete Stage" id="add_grneral1-<?=$i?>"
                                                                        onclick="deleteStage('<?=$value->project_id?>','<?=$value->project_stage_mapping_id?>','<?=$value->project_stage_id?>',this)">
                                                                        <i class="fa fa-trash red-tooltip"
                                                                            title="Delete Stage"> </i></a></div>
                                                                <?php } ?>
                                                                <?php if($i == 0){ ?>
                                                                <div class="col-lg-1">
                                                                    <input type="button"
                                                                        class="btn btn-success inner red-tooltip"
                                                                        data-placement="bottom"
                                                                        title="Click to add stage" id="add_grneral1"
                                                                        value="Click to add stage" />
                                                                </div>
                                                                <?php } ?>
                                                                <div class="col-md-12 text-center"><span
                                                                        class="error_all_project_track text-danger text-center"></span>
                                                                </div>

                                                            </div>
                                                            <div class="addtrackrowwrapper" style="display: block">
                                                                <?php foreach ($value->selected_stage_tracks as $key => $selected_stage_track) { ?>
                                                                <div
                                                                    class="row mb-4 d-flex text-nowrap addtrackrow addtrack-<?=$j?>">
                                                                    <label class="col-form-label col-md-1">Track
                                                                        name</label>
                                                                    <div class"col-md-3 ">
                                                                            <input type=" text"
                                                                        name="project_track[<?=$i?>][]"
                                                                        class="form-control tracks"
                                                                        placeholder=" Track name"
                                                                        value="<?=$selected_stage_track->project_track_title?>">
                                                                        <span id="error_project_stage_id"
                                                                            class="text-danger"></span>
                                                                        <input type="hidden"
                                                                            name="project_exisiting_track_id[<?=$i?>][]"
                                                                            class="form-control"
                                                                            value="<?=$selected_stage_track->project_track_id?>">

                                                                    </div>
                                                                    <div class="col-md-3 ">

                                                                        <div class="row">
                                                                            <label
                                                                                class="col-form-label col-md-6 pr-0">Weightage
                                                                                (%)</label>

                                                                            <div class="col-md-6">
                                                                                <input type="text"
                                                                                    onkeypress="onlynumeric(event)"
                                                                                    name="project_track_weighted[<?=$i?>][]"
                                                                                    class="form-control weighted"
                                                                                    placeholder="Add stage weightage"
                                                                                    value="<?=$selected_stage_track->project_track_weighted?>">
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div><a class="btn btn-danger btn-delete-track"
                                                                            title="Delete Track" id="addtrack-<?=$j?>"
                                                                            onclick="deleteTrack('<?=$selected_stage_track->project_track_id?>',this)"><i
                                                                                class="fa fa-trash"></i></a></div>
                                                                </div>
                                                                <?php if($j === 0){ ?>
                                                                <div class="addtrackbtnwrapper">
                                                                    <a class="btn btn-success addtrackbtn"
                                                                        title="Add Track" data-cIndex="<?=$i?>"><i
                                                                            class="fa fa-plus"></i></a>
                                                                </div>
                                                                <?php } ?>
                                                                <?php  $j++; } ?>
                                                            </div>
                                                            <?php  }else{   ?>
                                                            <div class="col-md-3 d-none">
                                                                <label><input type="checkbox" name="check"
                                                                        class="havetrack"> Is Track
                                                                    applicable?</label>
                                                                <input type="hidden" name="havetrack[]" value="no">
                                                            </div>
                                                            <?php //if($i > 0){ ?>
                                                            <div class=""><a style="background: red!important;"
                                                                    href="javascript:void(0)"
                                                                    class="btn btn-primary btn-block btn_del_sm red-tooltip"
                                                                    data-backdrop="static" data-keyboard="false"
                                                                    data-placement="bottom" title="Delete Stage"
                                                                    id="add_grneral1-<?=$i?>"
                                                                    onclick="deleteStage('<?=$value->project_id?>','<?=$value->project_stage_mapping_id?>','<?=$value->project_stage_id?>',this)">
                                                                    <i class="fa fa-trash" title="Delete Stage">
                                                                    </i></a></div>
                                                            <?php //} ?>
                                                            <?php if($i == 0){ ?>
                                                            <div class="col-lg-1">
                                                                <input type="button"
                                                                    class="btn btn-success inner red-tooltip"
                                                                    data-placement="bottom" title="Click to add stage"
                                                                    id="add_grneral1" value="+ Add Stage" />

                                                            </div>
                                                            <?php } ?>
                                                        </div>
                                                        <div class="col-md-12 mt-3 text-center"><span
                                                                class="error_all_project_track text-danger text-center"></span>
                                                        </div>
                                                        <div class="addtrackrowwrapper">
                                                            <div
                                                                class="row mb-4 text-nowrap d-flex addtrack addtrackrow">
                                                                <label class="col-form-label col-md-1">Track
                                                                    name</label>
                                                                <div class="col-md-3 ">
                                                                    <input type="text" name="project_track[<?=$i?>][]"
                                                                        class="form-control tracks"
                                                                        placeholder=" Track name">
                                                                    <span id="error_project_stage_id"
                                                                        class="text-danger"></span>
                                                                    <input type="hidden"
                                                                        name="project_exisiting_track_id[<?=$i?>][]"
                                                                        class="form-control">

                                                                </div>
                                                                <div class="col-md-3 ">
                                                                    <div class="row">
                                                                        <label
                                                                            class="col-form-label col-md-6 pr-0">Weightage
                                                                            (%)</label>

                                                                        <div class="col-md-6">
                                                                            <input type="text"
                                                                                name="project_track_weighted[<?=$i?>][]"
                                                                                class="form-control weighted"
                                                                                placeholder="Add stage weightage"
                                                                                onkeypress="onlynumeric(event)">
                                                                            <span
                                                                                id="error_project_stage_weighted<?=$i+1?>"
                                                                                class="text-danger"></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div><a class="btn btn-danger btn-delete-track "
                                                                        title="Delete Track" id="addtrack"><i
                                                                            class="fa fa-trash"></i></a>
                                                                </div>

                                                            </div>
                                                            <div class="addtrackbtnwrapper">
                                                                <a class="btn btn-success addtrackbtn" title="Add Track"
                                                                    data-cIndex="<?=$i?>"><i class="fa fa-plus"></i></a>
                                                            </div>
                                                        </div>
                                                        
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                                <?php  $i++; }  }else{ ?>
                                                <div class="row">
                                                    <div class="col-lg-12 stage-group add_grneral1-1 p-0">
                                                        <div class="row align-items-center">
                                                            <div class="col-sm-6">
                                                                <label class="col-form-label pl-0">Select Stage</label>

                                                                <div class="inputFields">
                                                                    <select class="inner form-control project_stage_id"
                                                                        name="project_stage_id[]" id="project_stage_id1"
                                                                        required="" rowcount="<?=$i+1?>">
                                                                        <option value="0" selected> Select Stage
                                                                        </option>
                                                                        <?php
                                                                                if (isset($stages) && !empty($stages)) {
                                                                                foreach ($stages as $stage) { ?>
                                                                        <option value="<?=$stage->project_stage_id ;?>">
                                                                            <?=$stage->stage_name;?></option>
                                                                        <?php  } } ?>
                                                                    </select>
                                                                
                                                                <span class="text-danger err_project_stage_id"
                                                                    id="error_project_stage_id<?=$i+1?>"
                                                                    class="text-danger"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <label class="col-form-label pr-0 pl-0">Weightage
                                                                    (%)</label>
                                                                <div class="inputFields">
                                                                    <div class="halfField">
                                                                        <input type="text"
                                                                            onkeypress="onlynumeric(event)"
                                                                            id="project_stage_weighted1"
                                                                            name="project_stage_weighted[]"
                                                                            class="form-control"
                                                                            placeholder="Add stage weightage"
                                                                            rowcount="<?=$i+1?>">
                                                                        <input type="button"
                                                                            class="btn btn-success inner red-tooltip"
                                                                            data-placement="bottom"
                                                                            title="Click to add stage" id="add_grneral1"
                                                                            value="+ Add Stage" />
                                                                    
                                                                    <span class="text-danger err_project_stage_weighted"
                                                                        id="error_project_stage_weighted<?=$i+1?>"
                                                                        class="text-danger"></span>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-md-3 d-none">
                                                                <label><input type="checkbox" name="check"
                                                                        class="havetrack"> Is Track
                                                                    applicable?</label>
                                                                <input type="hidden" name="havetrack[]" value="no">
                                                            </div>
                                                             <div class="col-lg-1">
                                                                    <input type="button"
                                                                        class="btn btn-success inner red-tooltip"
                                                                        data-placement="bottom"
                                                                        title="Click to add stage" id="add_grneral1"
                                                                        value="+ Add Stage" />
                                                                </div> 
                                                            <div class="col-md-12 mt-3 text-center"><span
                                                                    class="text-danger error_all_project_track text-center"></span>
                                                            </div>
                                                        </div>

                                                        <div class="addtrackrowwrapper">
                                                            <div
                                                                class="row mb-4 addtrack addtrackrow d-flex text-nowrap">
                                                                <label class="col-form-label col-md-1">Track
                                                                    name</label>
                                                                <div class="col-md-3 ">
                                                                    <input type="text" name="project_track[0][]"
                                                                        id="project_track_title1"
                                                                        class="form-control tracks"
                                                                        placeholder="Track name" rowcount="1">
                                                                    <span id="error_project_track_title1"
                                                                        class="text-danger"></span>
                                                                </div>
                                                                <div class="col-md-3 ">
                                                                    <div class="row">
                                                                        <label
                                                                            class="col-form-label col-md-6 pr-0">Weightage
                                                                            (%)</label>

                                                                        <div class="col-md-6">
                                                                            <input type="text"
                                                                                name="project_track_weighted[0][]"
                                                                                id="project_track_weighted1"
                                                                                onkeypress="onlynumeric(event)"
                                                                                class="form-control weighted"
                                                                                placeholder=" Add stage weightage"
                                                                                rowcount="1">
                                                                            <span id="error_project_track_weighted1"
                                                                                class="text-danger"></span>
                                                                        </div>
                                                                    </div>
                                                                    <span id="error_project_track_weighted1"
                                                                        class="text-danger"></span>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <a class="btn btn-danger btn-delete-track"
                                                                        title="Delete Track" id="addtrack"><i
                                                                            class="fa fa-trash"></i></a>
                                                                </div>

                                                            </div>
                                                            <div class="addtrackbtnwrapper">
                                                                <a class="btn btn-success addtrackbtn" title="Add Track"
                                                                    data-cIndex="0"><i class="fa fa-plus"></i></a>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>

                                                <?php } ?>
                                            </div>
                                            <div class="row justify-content-end">
                                                <div class="col-lg-10 text-center">
                                                    <span id="error_project_stage_weighted_total"
                                                        class="text-danger"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-4" style="display: none">
                                            <label class="col-form-label col-lg-2"> Project Date</label>
                                            <div class="col-lg-10">
                                                <div class="input-daterange input-group" data-provide="datepicker">
                                                    <input type="text" class="form-control" placeholder="Start Date"
                                                        name="project_start_date" id="project_start_date"
                                                        value="<?php if(isset($project) && !empty($project)) echo date('d-m-Y', strtotime($project->project_start_date)); ?>"
                                                        readonly />
                                                    <input type="text" class="form-control" placeholder="End Date"
                                                        name="project_completion_date" id="project_completion_date"
                                                        value="<?php if(isset($project) && !empty($project)) echo date('d-m-Y', strtotime($project->project_completion_date)); ?>"
                                                        readonly />
                                                </div>
                                                <span id="error_project_start_date" class="text-danger"></span>
                                                <span id="error_project_completion_date" class="text-danger"></span>
                                            </div>
                                        </div>
                                        <center><span id="error_total_project_stage_weighted"
                                                class="text-danger"></span></center>
                                        <div class="projctAdd">
                                            <div class="inner form-group mb-0 suvidhaMargin">
                                                <div class="col-sm-12 p-0">
                                                    <div class="inner row">

                                                        <div class="col-sm-6 flex">
                                                            <label class="col-form-label responseSuv pl-0">Fund Sanctioned amount
                                                                <br> (incl. taxes in ₹)</label>
                                                            <div class="inputFields">
                                                                <div>
                                                                    <input type="text" onkeypress="onlynumeric(event)"
                                                                        name="project_budget_cost"
                                                                        id="project_budget_cost"
                                                                        class="inner form-control project_budget_cost"
                                                                        placeholder="Enter Sanctioned Amount"
                                                                        value="<?php if(isset($project) && !empty($project)) echo $project->project_budget_cost; ?>" />
                                                                    <span id="error_project_budget_cost"
                                                                        class="text-danger"></span>
                                                                </div>
                                                            </div>
                                                        </div>


                                                        <div class="col-sm-6">                                                               
                                                            <div class="form-group row mb-4 projectTypeKmbh">
                                                                <label class="col-form-label responseSuv pl-0"> Project Type</label>
                                                                <div class="inputFields">
                                                                    <div class="input-group">
                                                                        <div class="switch-field">
                                                                            <input type="radio" id="kumbh" name="is_kumbh"  value="1" checked <?php if(isset($project) && $project->is_kumbh == 1) echo "checked";  ?> />
                                                                            <label for="kumbh">Simhasth</label>
                                                                            <input type="radio" id="non_kumbh" name="is_kumbh" value="0" <?php if(isset($project) && $project->is_kumbh == 0) echo "checked";  ?> />
                                                                            <label for="non_kumbh">Non-Simhasth</label>
                                                                        </div>
                                                                    </div>
                                                                    <span id="error_is_kumbh" class="text-danger"></span>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-6 flex">
                                                            <label class="col-form-label responseSuv pl-0">Contract Amount
                                                                <br> (incl. taxes in ₹)</label>
                                                            <div class="inputFields">
                                                                <div>
                                                                    <input type="text" onkeypress="onlynumeric(event)"
                                                                        name="contract_amount"
                                                                        id="contract_amount"
                                                                        class="inner form-control contract_amount"
                                                                        placeholder="Enter Contract Amount"
                                                                        value="<?php if(isset($project) && !empty($project)) echo $project->contract_amount; ?>" />
                                                                    <span id="err_contract_amount"
                                                                        class="text-danger"></span>
                                                                </div>
                                                            </div>
                                                        </div>


                                                        <div class="col-sm-6 flex">                                                               
                                                                <div class="form-group row mb-4 projectTypeKmbh">
                                                                    <label class="col-form-label responseSuv pl-0"> Critical Project</label>
                                                                    <div class="inputFields">
                                                                        <div class="input-group">
                                                                            <div class="switch-field">
                                                                                <input type="radio" id="critical" name="is_critical_project"  value="1" checked <?php if(isset($project) && $project->is_critical_project == 1) echo "checked";  ?> />
                                                                                <label for="critical">Yes</label>
                                                                                <input type="radio" id="non_critical" name="is_critical_project" value="0" <?php if(isset($project) && $project->is_critical_project == 0) echo "checked";  ?> />
                                                                                <label for="non_critical">No</label>
                                                                            </div>
                                                                        </div>
                                                                        <span id="error_is_critical_project" class="text-danger"></span>
                                                                    </div>
                                                                </div>
                                                        </div>

                                                        <div class="col-sm-6 flex">
                                                            <div>
                                                                <div class="row">
                                                                
                                                                    <label for="taskname"
                                                                        class="col-form-label docUploadResponse pl-0"
                                                                        >Document
                                                                        Upload</label>
                                                                    <div class="col-lg-7 pl-0">
                                                                        <div class=" input-group inputDropifyResponse"
                                                                            style="width: 470px;margin-bottom: -15px;">
                                                                            <div
                                                                                class="image-upload text-left uploadDocDropify">
                                                                                <label for="project_document">
                                                                                </label>
                                                                                <input class="dropify" type="file"
                                                                                    id="project_document"
                                                                                    name="project_document">
                                                                            </div>
                                                                            <span class="ml-1 mt-3 onlyjpg"> Only
                                                                                .jpg, .png, .pdf, .docx and .xlsx
                                                                                <br>
                                                                                
                                                                        </div>


                                                                        <br />
                                                                        <?php if(isset($project) && !empty($project)){ 
                                                                            if($project->project_document != null){?>
                                                                        <a class="font-weight-bolder" target="_blank"
                                                                            title="<?php echo @$project->project_document; ?>"
                                                                            href="<?=base_url(PROJECT_DOCUMENT.'/'.$project->project_document)?>">
                                                                            Download Document
                                                                        </a>
                                                                        <?php }
                                                                        else {echo ''; }} ?>
                                                                        <span id="error_project_document" class="text-danger"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="newTableTocalculate" id="donorAgencyList"
                                                style="margin-top: 8px;">
                                                <div class="headingforTable text-left"
                                                    style="margin-bottom: -30px !important;">
                                                    <h5>Fund Breakup Information</h5>
                                                </div>
                                                <hr class="donor2">
                                                <table
                                                    class="datatable table table-striped table-bordered task_table_list">
                                                    <thead class=" text-left col-md-12">
                                                        <tr>
                                                            <th scope="col" class="sno" width="3%">S.No.</th>
                                                            <th scope="col" width="30%">Funding Agency</th>
                                                            <th width="20%" scope="col">Fund Released (₹)</th>
                                                            <th width="20%" scope="col">Fund Utilized (₹)</th>
                                                            <th scope="col" width="5%">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="donor_agency_rows" id="donor_agency_rows">
                                                        <?php if(!empty($selected_donor_agency)){ $i=0; $selected_donar_agency_id=0;
                                                    foreach($selected_donor_agency as $donarVal){ $i++;?>
                                                        <tr class="tr_donor_agency">
                                                            <td><span class="donor_sr"><?php echo $i;?> </span></td>
                                                            <td>
                                                                <select
                                                                    class="inner form-control nameofAgecy donar_agency_id"
                                                                    id="donar_agency_id" name="donar_agency_id[]">
                                                                    <option value=""> Select Funding Agency</option>
                                                                    <?php if (!empty($selectedAgenciesList)) { 
                                                                            foreach($selectedAgenciesList as $agencyVal){ 
                                                                            if($agencyVal->agency_id == $donarVal->agency_id){ $selected_donar_agency_id = $agencyVal->agency_id; }?>
                                                                    <option value="<?php echo $agencyVal->agency_id;?>"
                                                                        <?php if($agencyVal->agency_id == $donarVal->agency_id){ echo 'selected'; } ?>>
                                                                        <?php echo $agencyVal->agency_name;?>
                                                                    </option>
                                                                    <?php } } ?>
                                                                </select>
                                                                <span class="err_cls" id="err_donar_agency_id"></span>
                                                            </td>
                                                            <td>
                                                                <input type="text"
                                                                    class="donar_amount_donated red-tooltip w-100"
                                                                    data-placement="bottom" type="button"
                                                                    title="Enter Fund Released"
                                                                    id="donar_amount_donated"
                                                                    name="donar_amount_donated[]"
                                                                    value="<?php echo $donarVal->donar_amount_donated;?>"
                                                                    onkeypress="onlynumeric(event)">
                                                                <span class="err_cls"
                                                                    id="err_donar_amount_donated"></span>
                                                            </td>
                                                            <td>
                                                                <?php  
                                                                // get donar agency utilized amount
                                                                $amountUtilized=0;
                                                                if(isset($project) && !empty($project)){  
                                                                $amountUtilized = $this->CommonMdl->getDonarAgencyAmountUtlized($project->project_id, $selected_donar_agency_id);
                                                                }
                                                                ?>
                                                                <input type="text"
                                                                    class="disableCls donar_amount_utilised"
                                                                    id="donar_amount_utilised"
                                                                    name="donar_amount_utilised[]"
                                                                    value="<?php echo ( $amountUtilized);?>"
                                                                    onkeypress="onlynumeric(event)" readonly />
                                                                <span class="err_cls"
                                                                    id="err_donar_amount_utilised"></span>
                                                            </td>
                                                            <td>
                                                                <div class="flexRow">
                                                                    <div class="input-field add_sec_txt_tool mile_based_add"
                                                                        style="display:<?php if(count($selected_donor_agency)==$i){echo 'block';}else{ echo 'none'; } ?>">
                                                                        <span class="tooltips_hover relative" id="">
                                                                            <i class="fa fas fa-plus red-tooltip"
                                                                                data-placement="bottom" type="button"
                                                                                id="" name="" title="Add funding Agency"
                                                                                style="color: #28a319!important;"
                                                                                aria-hidden="true"></i>
                                                                        </span>
                                                                    </div>
                                                                    <div class="input-field add_sec_txt_tool mile_based_remove"
                                                                        style="display:<?php if(count($selected_donor_agency)!=$i){echo 'block';}else{ echo 'block'; } ?>">
                                                                        <span class=" tooltips_hover relative">
                                                                            <i class="fas fa-trash-alt red-tooltip"
                                                                                data-placement="bottom" type="button"
                                                                                id="" name=""
                                                                                title="Delete funding Agency"
                                                                                style="color:red !important;"></i>
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <?php } }else{ ?>
                                                        <tr class="tr_donor_agency">
                                                            <td><span class="donor_sr">1 </span></td>
                                                            <td>
                                                                <select
                                                                    class="inner form-control nameofAgecy donar_agency_id"
                                                                    id="donar_agency_id" name="donar_agency_id[]">
                                                                    <option value=""> Select Funding Agency</option>
                                                                    <?php if (!empty($selectedAgenciesList)) { 
                                                                                foreach($selectedAgenciesList as $agencyVal){ 
                                                                                if($agencyVal->agency_role_id==4){
                                                                            ?>
                                                                    <option value="<?php echo $agencyVal->agency_id;?>">
                                                                        <?php echo $agencyVal->agency_name;?>
                                                                    </option>
                                                                    <?php } } } ?>
                                                                </select>
                                                                <span class="err_cls" id="err_donar_agency_id"></span>
                                                            </td>
                                                            <td>
                                                                <input type="text"
                                                                    class="donar_amount_donated red-tooltip w-100"
                                                                    data-placement="bottom" type="button"
                                                                    title="Enter Fund Released"
                                                                    id="donar_amount_donated"
                                                                    name="donar_amount_donated[]" value=""
                                                                    onkeypress="onlynumeric(event)">
                                                                <span class="err_cls"
                                                                    id="err_donar_amount_donated"></span>
                                                            </td>
                                                            <td>
                                                                <input type="text"
                                                                    class="disableCls donar_amount_utilised"
                                                                    id="donar_amount_utilised"
                                                                    name="donar_amount_utilised[]" value=""
                                                                    onkeypress="onlynumeric(event)" readonly />
                                                                <span class="err_cls"
                                                                    id="err_donar_amount_utilised"></span>
                                                            </td>
                                                            <td>
                                                                <div class="flexRow">
                                                                    <div
                                                                        class="input-field add_sec_txt_tool mile_based_add">
                                                                        <span class="tooltips_hover relative" id="">
                                                                            <i class="fa fas fa-plus red-tooltip"
                                                                                data-placement="bottom" type="button"
                                                                                id="" name="" title="Add funding Agency"
                                                                                style="color: #28a319 !important;"
                                                                                aria-hidden="true"></i>
                                                                        </span>
                                                                    </div>
                                                                    <div
                                                                        class="input-field add_sec_txt_tool mile_based_remove">
                                                                        <span class=" tooltips_hover relative">
                                                                            <i class="fas fa-trash-alt red-tooltip"
                                                                                data-placement="bottom" type="button"
                                                                                id="" name=""
                                                                                title="Delete funding Agency"
                                                                                style="color:red!important;"></i>
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <div class="newTableTocalculate" id="donorAgencyList">
                                                <div class="headingforTable text-left mb-1"
                                                    style="margin-bottom: -30px !important;">
                                                    <h5>Contact Information</h4>
                                                </div>
                                                <hr class="donor3">
                                                <table
                                                    class="datatable table table-striped table-bordered task_table_list">
                                                    <thead class="text-left col-md-12">
                                                        <tr>
                                                            <th scope="col" class="sno" width="3%">S.No.</th>
                                                            <th scope="col" style="width: 10%;">Designation</th>
                                                            <th scope="col" style="width: 36%;">Name</th>
                                                            <th scope="col">Agency</th>
                                                            <th scope="col" style="width: 20%;">Email ID</th>
                                                            <th scope="col" style="width: 17%;">Mobile No.</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="inputTypeAmt">
                                                        <tr>
                                                            <td>1</td>
                                                            <td>Nodal Officer</td>
                                                            <td>
                                                                <select class="inner form-control" id="contact_user_id"
                                                                    name="contact_user_id">
                                                                    <option value="">--Select User-- </option>
                                                                    <?php $contact_user_agency = ''; $contact_user_email = ''; $contact_user_mobile = '';
                                                                                if(!empty($userList)){
                                                                                foreach($userList as $userVal){ 
                                                                                if(!empty($project) && (@$project->contact_user_id == $userVal['user_id'])){ $contact_user_agency = $userVal['agency_name']; }
                                                                                if(!empty($project) && (@$project->contact_user_id == $userVal['user_id'])){ $contact_user_email = $userVal['user_email']; }
                                                                                if(!empty($project) && (@$project->contact_user_id == $userVal['user_id'])){ $contact_user_mobile = $userVal['user_mobile']; }
                                                                            ?>
                                                                    <option
                                                                        data-agency="<?php echo $userVal['agency_name']; ?>"
                                                                        data-email="<?php echo $userVal['user_email']; ?>"
                                                                        data-mobile="<?php echo $userVal['user_mobile']; ?>"
                                                                        value="<?php echo $userVal['user_id']; ?>"
                                                                        <?php if(!empty($project) && (@$project->contact_user_id == $userVal['user_id'])){ echo 'selected'; }?>>
                                                                        <?php echo $userVal['user_full_name']; ?>
                                                                    </option>
                                                                    <?php } } ?>
                                                                </select>
                                                                <span class="err_cls" id="err_contact_user_id"></span>
                                                            </td>
                                                            <td><input type="text"
                                                                    class="disableCls contact_user_agency"
                                                                    name="contact_user_agency" id="contact_user_agency"
                                                                    value="<?php echo $contact_user_agency;?>" readonly>
                                                            </td>
                                                            <td><input type="text" class="disableCls contact_user_email"
                                                                    name="contact_user_email" id="contact_user_email"
                                                                    value="<?php echo $contact_user_email;?>" readonly>
                                                            </td>
                                                            <td><input type="text"
                                                                    class="disableCls contact_user_mobile"
                                                                    name="contact_user_mobile" id="contact_user_mobile"
                                                                    value="<?php echo $contact_user_mobile;?>" readonly>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>2</td>
                                                            <td>Finance Officer</td>
                                                            <td>
                                                                <select class="inner form-control"
                                                                    id="finance_contact_user_id"
                                                                    name="finance_contact_user_id">
                                                                    <option value="">--Select User-- </option>
                                                                    <?php $finance_contact_user_agency = ''; $finance_contact_user_email = ''; $finance_contact_user_mobile = '';
                                                                        if(!empty($userList)){
                                                                        foreach($userList as $userVal){ 
                                                                        if(!empty($project) && (@$project->finance_contact_user_id == $userVal['user_id'])){ $finance_contact_user_agency = $userVal['agency_name']; }
                                                                        if(!empty($project) && (@$project->finance_contact_user_id == $userVal['user_id'])){ $finance_contact_user_email = $userVal['user_email']; }
                                                                        if(!empty($project) && (@$project->finance_contact_user_id == $userVal['user_id'])){ $finance_contact_user_mobile = $userVal['user_mobile']; }
                                                                        
                                                                        ?>
                                                                    <option
                                                                        data-agency="<?php echo $userVal['agency_name']; ?>"
                                                                        data-email="<?php echo $userVal['user_email']; ?>"
                                                                        data-mobile="<?php echo $userVal['user_mobile']; ?>"
                                                                        value="<?php echo $userVal['user_id']; ?>"
                                                                        <?php if(!empty($project) && (@$project->finance_contact_user_id == $userVal['user_id'])){ echo 'selected'; }?>>
                                                                        <?php echo $userVal['user_full_name']; ?>
                                                                    </option>
                                                                    <?php } } ?>
                                                                </select>
                                                                <span class="err_cls"
                                                                    id="err_finance_contact_user_id"></span>
                                                            </td>
                                                            <td><input type="text"
                                                                    class="disableCls finance_contact_user_agency"
                                                                    name="finance_contact_user_agency"
                                                                    id="finance_contact_user_agency"
                                                                    value="<?php echo $finance_contact_user_agency;?>"
                                                                    readonly></td>
                                                            <td><input type="text"
                                                                    class="disableCls finance_contact_user_email"
                                                                    name="finance_contact_user_email"
                                                                    id="finance_contact_user_email"
                                                                    value="<?php echo $finance_contact_user_email;?>"
                                                                    readonly></td>
                                                            <td><input type="text"
                                                                    class="disableCls finance_contact_user_mobile"
                                                                    name="finance_contact_user_mobile"
                                                                    id="finance_contact_user_mobile"
                                                                    value="<?php echo $finance_contact_user_mobile;?>"
                                                                    readonly></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <div class="col-lg-12" style="margin-top: 30px;">
                                                <div class="row d-flex">
                                                    <div class="col-lg-3">
                                                        <div class="form-group row mb-4">
                                                            <label class="col-form-label col-lg-3"
                                                                style="margin-top: -7px;"> Status</label>
                                                            <div class="col-lg-9">
                                                                <div class=" input-group">
                                                                    <div class="switch-field">
                                                                        <input type="radio" id="active"
                                                                            name="project_status" id="active" value="1"
                                                                            checked
                                                                            <?php if(isset($project) && $project->project_status == 1) echo "checked";  ?> />
                                                                        <label for="active">Active</label>
                                                                        <input type="radio" id="inactive"
                                                                            name="project_status" value="0"
                                                                            <?php if(isset($project) && $project->project_status == 0) echo "checked";  ?> />
                                                                        <label for="inactive">Inactive</label>
                                                                    </div>
                                                                </div>
                                                                <span id="error_project_status"
                                                                    class="text-danger"></span>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="col-lg-8">
                                                        <div class="form-group row mb-4" style="margin-top: -12px;">
                                                            <label class="col-form-label col-lg-4"> Does this Centre
                                                                have dependencies on other Project ?</label>
                                                            <div class="input-group col-lg-2">
                                                                <?php $project_dependency = 'no'; if(isset($project) && $project->project_dependency == 'yes'){ $project_dependency = 'yes'; } ?>
                                                                <div class="switch-field mt-2"
                                                                    style="display: block;width: 110px;margin-left: -20px;display:flex !important;height: 36px;">
                                                                    <input type="radio" id="yes"
                                                                        name="project_dependency" value="yes"
                                                                        <?php if($project_dependency == 'yes') echo "checked";  ?> />
                                                                    <label for="yes" class="mt-1">Yes</label>
                                                                    <input type="radio" id="no"
                                                                        name="project_dependency" value="no"
                                                                        <?php if($project_dependency == 'no') echo "checked"; ?> />
                                                                    <label for="no" class="mt-1">No</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-6" id="dependent-project-wraper"
                                                                <?php if($project_dependency == 'no'){ ?>
                                                                style="display:none;margin-left: -30px;margin-top: 10px;"
                                                                <?php } ?>>
                                                                <div class="row">
                                                                    <label class="col-lg-5" style="
                                                                        margin-right: 13px;
                                                                        margin-top: -1px;
                                                                        margin-left: -20px;
                                                                        position: relative;
                                                                        left: 27px;"> Dependent Projects</label>
                                                                    <div class="input-group col-lg-7 " id="">
                                                                        <select id="dependent-project"
                                                                            name="project_dependency_ids[]"
                                                                            placeholder=" Search Project"
                                                                            class="js-select2 form-control"
                                                                            multiple="multiple">
                                                                            <?php foreach ($project_list as $proVal) { ?>
                                                                            <option value="<?=$proVal->project_id ;?>"
                                                                                <?php if(in_array($proVal->project_id, $dependent_ids)) echo 'selected'; ?>>
                                                                                <?=$proVal->project_title;?>
                                                                            </option>
                                                                            <?php } ?>
                                                                        </select>
                                                                        <span id="error_dependent-project"
                                                                            class="text-danger"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>


                                            </div>
                                        </div>
                                        <div class="row justify-content-end">
                                            <div class="col-lg-12 text-center">
                                                <ul class="list-inline responseInline" style="margin-top: -20px;">
                                                    <li class="list-inline-item">
                                                        <img id="load_icon"
                                                            src="<?=base_url('assets/public/loading_icon.gif');?>"
                                                            class="menu-icon">
                                                        <input class="btn btn-primary createTask red-tooltip"
                                                            type="button" id="project_submit" name="project_submit"
                                                            title="<?php if(isset($project) && !empty($project)) echo 'Click to Update Project'; else echo 'Click to Add Project';?>"
                                                            value="<?php if(isset($project) && !empty($project)) echo 'Update Project'; else echo 'Add Project';?>">
                                                    </li>

                                                </ul>
                                            </div>
                                        </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div> -->
                    <!-- end row -->
                </div>
            <!-- container-fluid -->
        </div>
        <!-- End Page-content -->
        <?php $this->load->view('common/dashfooter');?>
    </div>
    <!-- end main content-->
    </div>
    <!-- END layout-wrapper -->
    <!-- JAVASCRIPT -->
    <?php $this->load->view('common/dashfoot');?>
   
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/js/select2.min.js"></script>
    </div>
    <script>
    

    $(".custom-file-input").on("change", function() {
        var fileName = $(this).val().split("\\").pop();
        $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
    });
    
    </script>
    <?php 
		$RowCount=1;
		if (!empty($selected_agencies)) { $RowCount = count($selected_agencies); }
		
		?>
    <script>
        function fixDelete() {
            var elements = $('.addtrackrowwrapper');
            $.each(elements, function(i, v) {

                var elementLength = $(v).find('.addtrackrow').length;
                console.log(v, "element");
                if (elementLength == 1) {
                    var deleteBtn = $(v).find('.btn-delete-track')[0];
                    $(deleteBtn).hide();
                    console.log(deleteBtn, "deleteBtn");
                }
            });
        }
        $(document).ready(function() {
      
            fixDelete();



            function addProductSpec1(clickBtn1, container1) {
                var i = 1;
                $('#' + clickBtn1).click(function(event) {
                    i++;
                    $(this).removeAttr('aria-describedby');
                    $('[data-toggle="tooltip"]').tooltip();

                    var totalRows = $('.stage-group').length;
                    //alert(totalRows);
                    var data = '<div class="row ' + clickBtn1 + '-' + i +
                        '"><div class="inner col-lg-12 stage-group p-0"><div class="row align-items-center"><div class="col-md-4 "><select class="inner form-control project_stage_id" name="project_stage_id[]" id="project_stage_id' +
                        i + '" required="" rowcount="' + i +
                        '"><option selected="" value="0" > Select Stage</option> <?php if (isset($stages) && !empty($stages)) { foreach ($stages as $stage) { ?><option value="<?=$stage->project_stage_id ;?>" <?php if(isset($user) && !empty($user) && $user->project_stage_id == $stage->project_stage_id) echo 'selected'; ?>><?=$stage->stage_name;?></option> <?php } } ?></select><span class="text-danger err_project_stage_id" id="error_project_stage_id' +
                        i +
                        '" class="text-danger"></span></div><div class="col-md-4"><div class=""><input type="text" onkeypress="onlynumeric(event)"  name="project_stage_weighted[]" id="project_stage_weighted' +
                        i +
                        '" placeholder="Weightage"  class="form-control" onkeypress="onlynumeric(event)"  rowcount="' +
                        i +
                        '"><span class="text-danger err_project_stage_weighted" id="error_project_stage_weighted' +
                        i +
                        '" class="text-danger"></span></div></div> <div class="col-md-3 d-none"><label><input type="checkbox" name="check" class="havetrack" value="yes"> Is Track applicable?</label><input type="hidden" name="havetrack[]"  value="no"></div><div class=""><a style="background: red!important;" href="javascript:void(0)" class="btn btn-primary btn-block btn_del_sm btn-delete red-tooltip" data-placement="bottom" title="Delete Stage" id="' +
                        clickBtn1 + '-' + i +
                        '"> <i class="fa fa-trash red-tooltip" data-placement="bottom" title=""> </i></a></div><div class="col-md-12 mt-3 text-center"><span  class="error_all_project_track text-danger text-center"></span></div></div><div class="addtrackrowwrapper"><div class="row mb-4 addtrack addtrackrow"><label class="col-form-label col-md-1">Track name</label><div class="col-md-3 "><input type="text" name="project_track[' +
                        totalRows +
                        '][]" class="form-control tracks" placeholder=" Track name"><span id="error_project_track_title1" class="text-danger"></span></div><div class="col-md-3 "> <div class="row"><label class="col-form-label col-md-6 pr-0 pl-0">Weightage (%)</label><div class="col-md-6"><input type="text" name="project_track_weighted[' +
                        totalRows +
                        '][]" onkeypress="onlynumeric(event)" class="form-control weighted" placeholder=" Weightage"><span id="error_project_track_weighted1" class="text-danger"></span></div></div></div><div><a class="btn btn-danger btn-delete-track " title="Delete Track" id="addtrack"><i class="fa fa-trash"></i></a></div></div><div class="addtrackbtnwrapper"><a class="btn btn-success addtrackbtn " title="Add Track" data-cIndex="' +
                        totalRows + '"><i class="fa fa-plus"></i></a></div></div></div>';


                    $('#' + container1).append(data);
                    $('[data-toggle="tooltip"]').tooltip();


                });


            }
            $('body').on('click', '.btn-delete', function() {
                var btnId = $(this).attr('id');
                $("." + btnId + "").remove();
            });
            addProductSpec1('add_grneral1', 'add_grneral1_data');


            // add track 

            function addtrack(clickBtn1, container1) {
                var i = '<?=$RowCount?>';
                //$(document).on('change','.havetrack',function() {
                $(document).on('click', '.' + clickBtn1, function(event) {


                    i++;

                    console.log('hit' + i);
                    var index = $(this).attr('data-cIndex');
                    // alert(index);
                    var data = '<div class="row ' + clickBtn1 + '-' + i +
                        ' mb-4 addtrackrow"><label class="col-form-label col-md-1">Track name</label><div class="col-md-3"><input type="text" name="project_track[' +
                        index + '][]" class="form-control tracks" placeholder=" Track name" rowcount="' +
                        i + '" id="project_track_title' + i + '"><span id="error_project_track_title' + i +
                        '" class="text-danger"></span></div><div class="col-md-3 "><div class="row"><label class="col-form-label col-md-6 pr-0">Weightage (%)</label><div class="col-md-6"><input type="text" name="project_track_weighted[' +
                        index +
                        '][]" class="form-control weighted" placeholder="Weightage" onkeypress="onlynumeric(event)" id="project_track_weighted' +
                        i + '"><span id="error_project_track_weighted' + i +
                        '" class="text-danger"></span</div></div></div></div><div><a class="btn btn-danger btn-delete-track " title="Delete Track" id="' +
                        clickBtn1 + '-' + i + '"><i class="fa fa-trash"></i></a></div></div>';


                    $(this).parents('.' + container1).append(data);
                    console.log($(this).parents('.addtrackrowwrapper').find('.addtrackrow').length);
                    if ($(this).parents('.addtrackrowwrapper').find('.addtrackrow').length == 1) {
                        $(this).parents('.addtrackrowwrapper').find('.btn-delete-track').hide();
                    } else if ($(this).parents('.addtrackrowwrapper').find('.addtrackrow').length > 1) {
                        $(this).parents('.addtrackrowwrapper').find('.btn-delete-track').show();
                    }
                });
            }
            $(document).on('click', '.btn-delete-track', function() {
            
                var btnId = $(this).attr('id');
                if ($(this).parents('.addtrackrowwrapper').find('.addtrackrow').length <= 2) {
                    console.log($(this).parents('.addtrackrowwrapper').find('.btn-delete-track').length);
                    $(this).parents('.addtrackrowwrapper').find('.btn-delete-track').hide();
                } else if ($(this).parents('.addtrackrowwrapper').find('.addtrackrow').length > 2) {
                    $(this).parents('.addtrackrowwrapper').find('.btn-delete-track').show();
                }
                $(this).parents(".addtrackrowwrapper").find('.' + btnId).remove();


            });
            addtrack('addtrackbtn', 'addtrackrowwrapper');

        });


        $("#project_submit").show();
        $("#load_icon").hide();
        /* ==================Add Bulk Task here =============================  */
        $(document).on("click", "#project_submit", function() {
            var is_form_valid = true;
            var agency_id = $('#agency_id').val();
            var project_title = $('#project_title').val();
            var project_start_date = $('#project_start_date').val();
            var project_completion_date = $('#project_completion_date').val();
            var project_budget_cost = parseFloat($('#project_budget_cost').val());
            var project_document = $('#project_document').val();
            var project_dependency = $('input[name="project_dependency"]:checked').val();
            var project_dependency_ids = $('#dependent-project').val();
            var contact_user_id = $('#contact_user_id').val();
            var finance_contact_user_id = $('#finance_contact_user_id').val();

            var project_department_id = $('#project_department_id').val();
            var project_lat = $('#project_lat').val();
            var project_long = $('#project_long').val();

            if (project_title == '') {
                $('#error_project_title').html('Please enter Project name');
                //swal('','Please enter Project name','error');
                $('html,body').animate({
                    scrollTop: $("#project_title").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_project_title').html('');
            }
            if (agency_id == '') {
                $('#error_agency_id').html('Please select funding Agency');
                //swal('','Please select funding partner','error');
                $('html,body').animate({
                    scrollTop: $("#agency_id").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_agency_id').html('');
            }

            if (project_department_id == '') {
                $('#error_project_department_id').html('Please select any department');
                $('html,body').animate({
                    scrollTop: $("#project_department_id").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_project_department_id').html('');
            }
            if (project_lat == '') {
                $('#error_project_lat').html('Please enter latitude');
                $('html,body').animate({
                    scrollTop: $("#project_lat").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_project_lat').html('');
            }
            if (project_long == '') {
                $('#error_project_long').html('Please enter longitude');
                $('html,body').animate({
                    scrollTop: $("#project_long").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_project_long').html('');
            }


            var a1 = 0;
            var error1 = 'no';
            project_stage_weighted_total = 0;
            project_track_weighted_total = 0;
            // return false;
            if (error1 == 'yes') {
                return false;
            }

            // stage validation start-------------------
            var project_stage_id = $('select[name="project_stage_id[]"]');
            var project_stage_weighted = $('input[name="project_stage_weighted[]"]');
            var fundStageIds = [];
            var total_project_stage_weighted = 0;
            if (project_stage_id.length == 0) {
                $('#error_project_lat').html('Please add atleast one stage');
                $('html,body').animate({ scrollTop: $("#project_lat").offset().top - 190 }, 'slow');
                return false;
            } else {
                $('#error_project_lat').html('');
            }
            
            $.each(project_stage_id, function(i, v) {
                if ($(project_stage_id).eq(i).val() == '' || $(project_stage_id).eq(i).val() == 0) {
                    $(project_stage_id).eq(i).focus();
                    $(project_stage_id).eq(i).parents('.level-box').slideDown();
                    $(project_stage_id).eq(i).parent().find('.err_project_stage_id').html('Please select stage name');
                    is_form_valid = false;
                    return false;
                } else {
                    $(project_stage_id).eq(i).parent().find('.err_project_stage_id').text('');
                }
                //fruits.includes("Banana")
                if (fundStageIds.includes($(project_stage_id).eq(i).val())) {
                    $(project_stage_id).eq(i).focus();
                    $(project_stage_id).eq(i).parents('.level-box').slideDown();
                    $(project_stage_id).eq(i).parent().find('.err_project_stage_id').text(
                        'This stage is already selected');
                        alert(2);
                    is_form_valid = false;
                    return false;
                } else {
                    $(project_stage_id).eq(i).parent().find('.err_project_stage_id').text('');
                    fundStageIds.push($(project_stage_id).eq(i).val());
                }

                if ($(project_stage_weighted).eq(i).val() == '') {
                    $(project_stage_weighted).eq(i).focus();
                    $(project_stage_weighted).eq(i).parents('.level-box').slideDown();
                    $(project_stage_weighted).eq(i).parent().find('.err_project_stage_weighted').text(
                        'Please enter weightage');
                    is_form_valid = false;
                    return false;
                } else {
                    $(project_stage_weighted).eq(i).parent().find('.err_project_stage_weighted').text('');
                }

                total_project_stage_weighted = total_project_stage_weighted + parseFloat($(
                    project_stage_weighted).eq(i).val());
                if (total_project_stage_weighted > 100) {
                    $(project_stage_weighted).eq(i).focus();
                    $(project_stage_weighted).eq(i).parents('.level-box').slideDown();
                    $(project_stage_weighted).eq(i).parent().find('.err_project_stage_weighted').text(
                        'Stage total weightage must be equal to 100');
                    is_form_valid = false;
                    return false;
                } else {
                    $(project_stage_weighted).eq(i).parent().find('.err_project_stage_weighted').text('');
                }


            });
            if (!is_form_valid) {
                return false;
            }


            if (total_project_stage_weighted != 100) {
                $('#error_total_project_stage_weighted').html('Stage total weightage must be equal to 100');
                return false;
            } else {
                $('#error_total_project_stage_weighted').html('');
            }

            // stage validation end
            if ($('#project_budget_cost').val() == '') {
                $('#error_project_budget_cost').html('Please enter Fund Sanctioned amount');
                //swal('','Please enter Project budgeted cost','error');
                $('html,body').animate({
                    scrollTop: $("#project_budget_cost").offset().top - 190
                }, 'slow');
                return false;
                is_form_valid = false;
            } else {
                $('#error_project_budget_cost').html('');
            }
        
            var contractAmount =  parseInt($('#contract_amount').val());
            var budgetCost = parseInt($('#project_budget_cost').val());
            if(contractAmount >0 && budgetCost > 0){
                if(contractAmount > budgetCost){
                    $('#err_contract_amount').html('Contract Amount greater than Fund Sanctioned amount');
                    $('html,body').animate({
                        scrollTop: $("#contract_amount").offset().top - 190
                    }, 'slow');
                    return false;
                    is_form_valid = false;
                }else{
                    $('#err_contract_amount').html('');
                }
            }
        

            // donor agency validation start-------------------
            var is_kumbh = $('input[name="is_kumbh"]:checked').val();
            var donar_agency_id = $('select[name="donar_agency_id[]"]');
            var donar_amount_donated = $('input[name="donar_amount_donated[]"]');

            var donorAgencyIds = [];
            var total_donar_amount_donated = 0;
            $.each(donar_agency_id, function(i, v) {
            
                if ($(donar_agency_id).eq(i).val() == '' || $(donar_agency_id).eq(i).val() == 0) {
                    $(donar_agency_id).eq(i).focus();
                    $(donar_agency_id).eq(i).parents('.level-box').slideDown();
                    $(donar_agency_id).eq(i).parent().find('#err_donar_agency_id').text(
                        'Please select funding Agency');
                    is_form_valid = false;
                    return false;
                } else {
                    $(donar_agency_id).eq(i).parent().find('#err_donar_agency_id').text('');
                }
                if (donorAgencyIds.includes($(donar_agency_id).eq(i).val())) {
                    $(donar_agency_id).eq(i).focus();
                    $(donar_agency_id).eq(i).parents('.level-box').slideDown();
                    $(donar_agency_id).eq(i).parent().find('#err_donar_agency_id').text(
                        'Funding Agency is already selected');
                    is_form_valid = false;
                    return false;
                } else {
                    $(donar_agency_id).eq(i).parent().find('#err_donar_agency_id').text('');
                    donorAgencyIds.push($(donar_agency_id).eq(i).val());
                }

                if ($(donar_amount_donated).eq(i).val() == '') {
                    $(donar_amount_donated).eq(i).focus();
                    $(donar_amount_donated).eq(i).parents('.level-box').slideDown();
                    $(donar_amount_donated).eq(i).parent().find('#err_donar_amount_donated').text(
                        'Please enter donated amount');
                    is_form_valid = false;
                    return false;
                } else {
                    $(donar_amount_donated).eq(i).parent().find('#err_donar_amount_donated').text('');
                }
                if (parseFloat($(donar_amount_donated).eq(i).val()) == 0) {
                    $(donar_amount_donated).eq(i).focus();
                    $(donar_amount_donated).eq(i).parents('.level-box').slideDown();
                    $(donar_amount_donated).eq(i).parent().find('#err_donar_amount_donated').text(
                        'Donated amount can not be 0');
                    is_form_valid = false;
                    return false;
                } else {
                    $(donar_amount_donated).eq(i).parent().find('#err_donar_amount_donated').text('');
                }

                total_donar_amount_donated = total_donar_amount_donated + parseFloat($(donar_amount_donated)
                    .eq(i).val());
                if (total_donar_amount_donated > project_budget_cost) {
                    $(donar_amount_donated).eq(i).focus();
                    $(donar_amount_donated).eq(i).parents('.level-box').slideDown();
                    $(donar_amount_donated).eq(i).parent().find('#err_donar_amount_donated').text(
                        'Donated amount is must be lessthen Fund Approved');
                    is_form_valid = false;
                    return false;
                } else {
                    $(donar_amount_donated).eq(i).parent().find('#err_donar_amount_donated').text('');
                }

            });
            if (!is_form_valid) {
                return false;
            }
            // donor agency  validation end

            if (contact_user_id == '') {
                $('#err_contact_user_id').html('Please select any nodal officer');
                //swal('','Please enter Project budgeted cost','error');
                $('html,body').animate({
                    scrollTop: $("#contact_user_id").offset().top - 190
                }, 'slow');
                is_form_valid = false;
                return false;
            } else {
                $('#err_contact_user_id').html('');
            }
            if (finance_contact_user_id == '') {
                $('#err_finance_contact_user_id').html('Please select any finance officer');
                //swal('','Please enter Project budgeted cost','error');
                $('html,body').animate({
                    scrollTop: $("#finance_contact_user_id").offset().top - 190
                }, 'slow');
                is_form_valid = false;
                return false;
            } else {
                $('#err_finance_contact_user_id').html('');
            }

            if (project_dependency == 'yes' && project_dependency_ids == '') {
                $('#error_dependent-project').html('Please select dependent projects');
                //swal('','Please select dependent Project','error');
                is_form_valid = false;
                return false;
            } else {
                $('error_dependent-project').html('');
            }

            //return false;

            var msg = 'Project added successfully.'
            var form = $('#user_form')[0];
            var myFormData = new FormData(form);
            myFormData.append('action', 'manage_project');
            $("#project_submit").hide();
            $("#load_icon").show();

            if (is_form_valid) {
                $.ajax({
                    type: "POST",
                    url: '<?php echo base_url('master/insertAndUpdateProjectData'); ?>',
                    data: myFormData,
                    cache: false,
                    processData: false,
                    contentType: false,
                    async: true,
                    success: function(response) {
                        var res = JSON.parse(response);
                        console.log(res.row_no);
                        if (res.error == 0) {
                            swal({
                                title: res.message,
                                html: '',
                                confirmButtonColor: "#0f9200",
                                type: 'success'
                            }).then((result) => {
                                if (result.value) {
                                    window.location.href =
                                        "<?php echo base_url('master/projects/');?>";
                                }
                            })
                        } else {
                            //alert('Network Issue');
                            $("#project_submit").show();
                            $("#load_icon").hide();
                            swal('', res.message, 'error');
                        }
                        $("#project_submit").show();
                        $("#load_icon").hide();

                    },
                    error: function(response) {
                        console.log(response);
                    }
                });
            }

        });


        function validateForm() {
            var agency_id = $('#agency_id').val();
            var project_title = $('#project_title').val();
            var project_start_date = $('#project_start_date').val();
            var project_completion_date = $('#project_completion_date').val();
            var project_budget_cost = $('#project_budget_cost').val();
            var project_document = $('#project_document').val();
            var project_dependency = $('input[name="project_dependency"]:checked').val();
            var project_dependency_ids = $('#dependent-project').val();
            if (project_title == '') {
                $('#error_project_title').html('Please enter Project name');
                $('html,body').animate({
                    scrollTop: $("#project_title").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_project_title').html('');
            }
            if (agency_id == '') {
                $('#error_agency_id').html('Please select Agency');
                $('html,body').animate({
                    scrollTop: $("#agency_id").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_agency_id').html('');
            }
            var a1 = 0;
            var error1 = 'no';
            project_stage_weighted_total = 0;
            project_track_weighted_total = 0;
            // return false;
            if (error1 == 'yes') {
                return false;
            }
            // return false;
            if (project_start_date == '') {
                $('#error_project_start_date').html('Please select Project start date');
                $('html,body').animate({
                    scrollTop: $("#project_start_date").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_project_start_date').html('');
            }
            if (project_completion_date == '') {
                $('#error_project_completion_date').html('Please select Project completion date');
                $('html,body').animate({
                    scrollTop: $("#project_completion_date").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_project_completion_date').html('');
            }
            if (project_budget_cost == '') {
                $('#error_project_budget_cost').html('Please enter Fund Approved');
                $('html,body').animate({
                    scrollTop: $("#project_budget_cost").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_project_budget_cost').html('');
            }
            if (project_dependency == 'yes' && project_dependency_ids == '') {
                $('#error_dependent-project').html('Please select dependent Project');
                return false;
            } else {
                $('error_dependent-project').html('');
            }
        }




        $('input:radio[name="project_dependency"]').change(
            function() {
                if (this.checked && this.value == 'no') {
                    $("#dependent-project-wraper").hide();

                }
                if (this.checked && this.value == 'yes') {
                    $("#dependent-project-wraper").show();
                    $("#dependent-project").select2({
                        placeholder: "Select Dependent Projects",
                    });
                    $("#dependent-project option:selected").removeAttr("selected");
                }
            });
        $(document).ready(function() {


            $(document).on('change', '.havetrack', function() {
                if ($(this).is(":checked")) {
                    $(this).parent().next().attr('value', 'yes');
                } else {
                    $(this).parent().next().attr('value', 'no');
                }
                $(this).parents('.stage-group').children('.addtrackrowwrapper').slideToggle();
            });


        });

        function deleteStage(project_id, project_stage_mapping_id, project_stage_id, e) {
            var id = $(e).attr('id');
            
            swal({
                title: 'Are you sure you want to delete?',
                text: "",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Delete'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        url: '<?=base_url('master/deleteStage');?>',
                        type: 'POST',
                        data: {
                            project_id: project_id,
                            project_stage_mapping_id: project_stage_mapping_id,
                            project_stage_id: project_stage_id
                        },
                        success: function(response) {
                            var res = JSON.parse(response);
                            if (res.status == 1) {
                                swal(
                                    '',
                                    res.message,
                                    'success'
                                )
                                location.reload();

                            } else {
                                swal("", res.message);
                            }
                        }
                    });
                }
            })
        }

        function deleteTrack(project_track_id, e) {
            var id = $(e).attr('id');
        
            swal({
                title: 'Are you sure you want to delete?',
                text: "",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Delete'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        url: '<?=base_url('master/deleteTrack');?>',
                        type: 'POST',
                        data: {
                            project_track_id: project_track_id
                        },
                        success: function(response) {
                            var res = JSON.parse(response);
                            if (res.status == 1) {
                                swal(
                                    '',
                                    res.message,
                                    'success'
                                )
                                location.reload();
                            } else {
                                swal("", res.message);
                            }
                        }
                    });
                }
            })
        }

        /**** show error enter Donar agency table value here ------------------*****/
        $(document).on("change", ".donar_agency_id, .donar_amount_donated, .donar_amount_utilised, .project_budget_cost",
            function() {
                checkDonarInfoValidation();
            });


        function checkDonarInfoValidation() {
            var is_form_valid = true;
            var project_budget_cost = parseFloat($('#project_budget_cost').val());
            var donar_agency_id = $('select[name="donar_agency_id[]"]');
            var donar_amount_donated = $('input[name="donar_amount_donated[]"]');
            var donar_amount_utilised = $('input[name="donar_amount_utilised[]"]');
            var donar_amount_donated_total = 0;
            var donarAgencyIds = [];
            $.each(donar_agency_id, function(i, v) {
            
                if (parseFloat($(donar_amount_donated).eq(i).val()) < parseFloat($(donar_amount_utilised).eq(i)
                        .val())) {
                
                } else {
                    $(donar_amount_donated).eq(i).parent().find('#err_donar_amount_donated').text('');
                }
                donar_amount_donated_total = donar_amount_donated_total + parseFloat($(donar_amount_donated).eq(i)
                    .val());
                if (donar_amount_donated_total > project_budget_cost) {
                    $(donar_amount_donated).eq(i).focus();
                    $(donar_amount_donated).eq(i).parent().find('#err_donar_amount_donated').text(
                        'Amount donated must be less than or equal to Fund Approved');
                    is_form_valid = false;
                    return false;
                } else {
                    $(donar_amount_donated).eq(i).parent().find('#err_donar_amount_donated').text('');
                }
            });
            if (!is_form_valid) {
                return false;
            }
            return is_form_valid;

        }

        $(document).on("change", "#agency_id", function() {
            var new_agency_ids = $(this).val();
            var contact_user_id = $('#contact_user_id').val();
            var finance_contact_user_id = $('#finance_contact_user_id').val();
            $.ajax({
                url: '<?=base_url('master/selectedAgencyUserListAjax');?>',
                type: 'POST',
                data: {
                    new_agency_ids: new_agency_ids,
                    contact_user_id: contact_user_id,
                    finance_contact_user_id: finance_contact_user_id
                },
                success: function(response) {
                    response = JSON.parse(response);
                    //$('#project_cost').val(response.no_of_rows);
                    $('#contact_user_id').html(response.nodal_user_option_html);
                    $('#finance_contact_user_id').html(response.finance_user_option_html);
                    contact_user_id = $('#contact_user_id').val();
                    finance_contact_user_id = $('#finance_contact_user_id').val();
                    if (response.nodal_user_option_blank == 'yes') {
                        $('#contact_user_agency').val('');
                        $('#contact_user_email').val('');
                        $('#contact_user_mobile').val('');
                    }
                    if (response.finance_user_option_blank == 'yes') {
                        $('#finance_contact_user_agency').val('');
                        $('#finance_contact_user_email').val('');
                        $('#finance_contact_user_mobile').val('');
                    }
                }
            });
        });

        // Set nodal officer info details after selecting user---------
        $(document).on("change", "#contact_user_id", function() {
            var contact_user_id = $(this).val();
            var contact_user_agency = $(this).find(':selected').data('agency');
            var contact_user_email = $(this).find(':selected').data('email');
            var contact_user_mobile = $(this).find(':selected').data('mobile');
            $('#contact_user_agency').val(contact_user_agency);
            $('#contact_user_email').val(contact_user_email);
            $('#contact_user_mobile').val(contact_user_mobile);
        });
        // Set nodal officer info details after selecting user---------
        $(document).on("change", "#finance_contact_user_id", function() {
            var finance_contact_user_id = $(this).val();
            var finance_contact_user_agency = $(this).find(':selected').data('agency');
            var finance_contact_user_email = $(this).find(':selected').data('email');
            var finance_contact_user_mobile = $(this).find(':selected').data('mobile');
            $('#finance_contact_user_agency').val(finance_contact_user_agency);
            $('#finance_contact_user_email').val(finance_contact_user_email);
            $('#finance_contact_user_mobile').val(finance_contact_user_mobile);
        });

        /**** Donar agency project functionality here ------------------*****/

        $(document).on("change", "#agency_id", function() {
            var new_agency_ids = $(this).val();
            var donar_agency_id_arr = [];
            var donar_amount_donated_arr = [];
            var donar_amount_utilised_arr = [];
            var donar_agency_id = $('select[name="donar_agency_id[]"]');
            var donar_amount_donated = $('input[name="donar_amount_donated[]"]');
            var donar_amount_utilised = $('input[name="donar_amount_utilised[]"]');
            $.each(donar_agency_id, function(i, v) {
                donar_agency_id_arr.push($(donar_agency_id).eq(i).val());
                donar_amount_donated_arr.push($(donar_amount_donated).eq(i).val());
                donar_amount_utilised_arr.push($(donar_amount_utilised).eq(i).val());
            });
            $.ajax({
                url: '<?=base_url('master/donorTableDataAjax');?>',
                type: 'POST',
                data: {
                    new_agency_ids: new_agency_ids,
                    donar_agency_id_arr: donar_agency_id_arr,
                    donar_amount_donated_arr: donar_amount_donated_arr,
                    donar_amount_utilised_arr: donar_amount_utilised_arr
                },
                success: function(response) {
                    response = JSON.parse(response);
                    //$('#project_cost').val(response.no_of_rows);
                    $('#donor_agency_rows').html(response.donorHTML_tr);
                }
            });
        });

        $(document).on('click', '.mile_based_add', function() {

            var new_agency_ids = $('#agency_id').val();
            var donar_agency_id_arr = [];
            var donar_amount_donated_arr = [];
            var donar_amount_utilised_arr = [];
            var donar_agency_id = $('select[name="donar_agency_id[]"]');
            var donar_amount_donated = $('input[name="donar_amount_donated[]"]');
            var donar_amount_utilised = $('input[name="donar_amount_utilised[]"]');
            $.each(donar_agency_id, function(i, v) {
                donar_agency_id_arr.push($(donar_agency_id).eq(i).val());
                donar_amount_donated_arr.push($(donar_amount_donated).eq(i).val());
                donar_amount_utilised_arr.push($(donar_amount_utilised).eq(i).val());
            });
            // for add-more condition here--
            donar_agency_id_arr.push('');
            donar_amount_donated_arr.push('');
            donar_amount_utilised_arr.push('');
            $.ajax({
                url: '<?=base_url('master/donorTableDataAjax');?>',
                type: 'POST',
                data: {
                    new_agency_ids: new_agency_ids,
                    donar_agency_id_arr: donar_agency_id_arr,
                    donar_amount_donated_arr: donar_amount_donated_arr,
                    donar_amount_utilised_arr: donar_amount_utilised_arr
                },
                success: function(response) {
                    response = JSON.parse(response);
                    $('#donor_agency_rows').html(response.donorHTML_tr);
                }
            });
    
        });

        $(document).on('click', '.mile_based_remove', function() {
            $(this).parents('.tr_donor_agency').remove();
            $('body').find('.mile_based_add').show();
            $('body').find('.mile_based_remove').show();
            $('body').find('.mile_based_add:not(:last)').hide();
            var count = 0;
            $(".donor_sr").each(function(index, el) {
                $(this).text((index + 1)); // put serial number here
                count = count + 1;
            });
            if (count == 1) {
                $('body').find('.mile_based_remove').hide();
            }
        });
    </script>
    <?php if(isset($project) && $project->project_dependency == 'yes'){  ?>
    <script>
        $("#dependent-project-wraper").show();
        $("#dependent-project").select2({
            placeholder: "Select Dependent Projects",
        });
    </script>
    <?php } ?>

    <script>
        $(".js-select2 form-control").select2({
            placeholder: "Select a state",
            allowClear: true
        });
    </script>
    <script>
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();
        });
        $(document).ready(function() {
            $("a").tooltip();
        });
    </script>
    <script>
        $(".Partner_Name").select2({
            placeholder: "Select Agency"
        });
    </script>
    <script>
        $(document).ready(function() {
            $(".dropify-message p").text("Click or drag and drop a file here");
        });
        $('.dropify').dropify();
    </script>
</body>

</html>