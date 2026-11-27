<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title><?php if (isset($edit_task)) {
                echo "Update Ticket";
            } else {
                echo "Create Ticket";
            } ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        .makeitdesabled {
            pointer-events: none !important;
            background-color: #eee !important;
        }
    </style>
    <?php $this->load->view('common/dashhead'); ?>

</head>

<body>
    <?php $this->load->view('common/dashheader'); ?>
    <div class="page-header-view py-2">
        <div class="container-fluid">
            <div class="page-top-title page-header m-0">
                <h2> <?php if (isset($edit_task)) {
                            echo 'Update Ticket';
                        } else {
                            echo 'Create Ticket';
                        } ?></h2>

            </div>
            <!-- Breadcrumb menu -->
        </div>
    </div>

    <div class="container-fluid">
        <div class="main-body-content py-3">
            <form action="<?= base_url('tts/task/insertAndUpdateTask'); ?>" class="form-layout atr-form" method="POST"
                onsubmit="return validateForm()" enctype='multipart/form-data'>
                <input type="hidden" name="tts_task_id"
                    value="<?php if (isset($edit_task)) {
                                echo $edit_task->tts_task_id;
                            } ?>">
                <div class="row taskCreatedtTd">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="taskname" class="form-label">Project</label>

                            <select class="form-control" name="project_id" id="project_id"
                                required=""
                                <?php if (isset($edit_task) && !userPermission('update_tts_task')) {
                                    echo 'disabled';
                                } ?>>
                                <option value="0" selected="">Select Project</option>

                                <?php if (isset($projects)) {
                                    foreach ($projects as $project) { ?>
                                        <option data-project-type="<?= $project->project_type; ?>"
                                            value="<?= $project->project_id; ?>"
                                            <?php if (isset($edit_task) && $edit_task->project_id == $project->project_id) echo 'selected'; ?>>
                                            <?= $project->project_title; ?></option>
                                <?php }
                                } ?>




                            </select>

                            <span id="error_project_id" class="text-danger"></span>

                        </div>
                    </div>
                    <div class="col-md-6 track-dropdown <?php if (isset($project_tracks)) {
                                                            echo 'dropdown-active';
                                                        } ?>"
                        <?php if (isset($project_tracks)) {
                            echo 'style="display: block"';
                        } else {
                            echo 'style="display: none"';
                        } ?>>
                        <div class="form-group">
                            <label for="taskname" class="form-label">Track name</label>

                            <select class="form-control" name="project_track_id"
                                id="project_track_id" onchange="changeTrack(this)"
                                <?php if (isset($edit_task) && !userPermission('update_tts_task')) {
                                    echo 'disabled';
                                } ?>>
                                <option value="0" selected="">Select Track</option>
                                <?php
                                if (isset($project_tracks) && !empty($project_tracks)) {
                                    foreach ($project_tracks as $project_track) { ?>
                                        <option value="<?= $project_track->project_track_id; ?>"
                                            <?php if (isset($edit_task) && $edit_task->project_track_id == $project_track->project_track_id) echo 'selected'; ?>>
                                            <?= $project_track->project_track_title; ?></option>
                                <?php
                                    }
                                } ?>
                            </select>
                            <span id="error_project_track_id" class="text-danger"></span>
                        </div>
                    </div>
                    <div class="col-md-6 tasks-dropdown <?php if (isset($project_tasks)) {
                                                            echo 'dropdown-active';
                                                        } ?>"
                        <?php if (isset($project_tasks)) {
                            echo 'style="display: block;display: block;"';
                        } else {
                            echo 'style="display: none;display: block;margin-top:0px;"';
                        } ?>>

                        <div class="form-group">
                            <label for="taskname" class="form-label">Task
                                Reference</label>
                            <select class="form-control" name="project_task_id"
                                id="project_task_id"
                                <?php if (isset($edit_task) && !userPermission('update_tts_task')) {
                                    echo 'disabled';
                                } ?>>
                                <option value="0" selected="">Select Task</option>
                                <?php
                                if (isset($project_tasks) && !empty($project_tasks)) {
                                    foreach ($project_tasks as $project_task) { ?>
                                        <option
                                            <?php if (isset($edit_task) && $edit_task->project_task_id == $project_task->project_task_id) echo 'selected'; ?>
                                            value="<?= $project_task->project_task_id; ?>">
                                            <?= $project_task->task_title; ?></option>
                                <?php
                                    }
                                } ?>
                            </select>
                            <span id="error_project_task_id" class="text-danger"></span>
                        </div>

                    </div>

                    <div class="col-md-6 agency-dropdown <?php if (isset($project_tasks)) {
                                                                echo 'dropdown-active';
                                                            } ?>"
                        <?php if (isset($project_tasks)) {
                            echo 'style="display: block;display: block;"';
                        } else {
                            echo 'style="display: none;display: block;"';
                        } ?>>

                        <div class="form-group">
                            <label for="taskname" class="form-label">Agency
                                Name </label>
                            <select class="form-control" name="agency_id" id="agency_id"
                                <?php if (isset($edit_task) && !userPermission('update_tts_task')) {
                                    echo 'disabled';
                                } ?>>
                                <option value="0">Select Agency</option>
                                <?php if (isset($agencies) && !empty($agencies)) {
                                    foreach ($agencies as $agency) {

                                ?>
                                        <option value="<?= $agency->agency_id; ?>"
                                            <?php if (isset($edit_task) && $edit_task->agency_id == $agency->agency_id) echo 'selected'; ?>>
                                            <?= $agency->agency_name; ?>
                                        </option>
                                <?php }
                                } ?>
                            </select>
                            <span id="error_project_agency_id" class="text-danger"></span>
                        </div>
                    </div>

          


                    <div class="col-md-3 users-dropdown <?php if (isset($project_tasks)) {
                                                            echo 'dropdown-active';
                                                        } ?>"
                        <?php if (isset($project_tasks)) {
                            echo 'style="display: block;display: block;"';
                        } else {
                            echo 'style="display: none;display: block;"';
                        } ?>>

                        <div class="form-group">
                            <label for="taskname" class="form-label">Assign to
                                User</label>
                            <select class="form-control" name="tts_task_assigned_to"
                                id="tts_task_assigned_to"
                                <?php if (isset($edit_task) && !userPermission('update_tts_task')) {
                                    echo 'disabled';
                                } ?>>
                                <option value="0" selected="">Select Assigned To</option>
                                <?php
                                if (isset($users) && !empty($users)) {
                                    foreach ($users as $user) { ?>
                                        <option value="<?= $user->user_id; ?>"
                                            <?php if (isset($edit_task) && $edit_task->tts_task_assigned_to == $user->user_id) echo 'selected'; ?>>
                                            <?= $user->user_full_name . ' - (' . $user->user_designation . ')'; ?>
                                        </option>
                                <?php
                                    }
                                } ?>
                            </select>
                            <span id="error_tts_task_assigned_to" class="text-danger"></span>
                        </div>
                    </div>
                    <div class="col-md-3">

                        <div class="form-group">
                            <label for="taskname" class="form-label">Ticket
                                Type</label>

                            <select class="form-control <?= (isset($edit_task) && $edit_task->ticket_type != '') ? 'makeitdesabled' : '' ?>" name="ticket_type" id="ticket_type"
                                <?php if (isset($edit_task) && $edit_task->ticket_type != '') {
                                    echo 'Readonly';
                                } ?>>
                                <option value="">Select Type</option>
                                <option value="land clearance"
                                    <?php if (isset($edit_task) && $edit_task->ticket_type == 'land clearance') echo 'selected'; ?>>
                                    Land Clearance</option>
                                <option value="environment & forrest department clearance"
                                    <?php if (isset($edit_task) && $edit_task->ticket_type == 'environment & forrest department clearance') echo 'selected'; ?>>
                                    Environment & Forrest Department Clearance</option>
                                <option value="administration approval"
                                    <?php if (isset($edit_task) && $edit_task->ticket_type == 'administration approval') echo 'selected'; ?>>
                                    Administration Approval</option>
                                <option value="delayed reporting"
                                    <?php if (isset($edit_task) && $edit_task->ticket_type == 'delayed reporting') echo 'selected'; ?>>
                                    Delayed Reporting</option>
                                <option value="Inspection"
                                    <?php if (isset($edit_task) && ($edit_task->ticket_type == 'inspection' || $edit_task->ticket_type == 'Inspection')) echo 'selected'; ?>>
                                    Inspection</option>
                                <option value="New Project"
                                    <?php if (isset($edit_task) && $edit_task->ticket_type == 'New Project') echo 'selected'; ?>>
                                    New Project</option>
                                <option value="Project Access"
                                    <?php if (isset($edit_task) && $edit_task->ticket_type == 'Project Access') echo 'selected'; ?>>
                                    Project Access</option>
                                <option value="other"
                                    <?php if (isset($edit_task) && ($edit_task->ticket_type == 'other' || $edit_task->ticket_type == 'Other')) echo 'selected'; ?>>
                                    Other</option>
                            </select>
                            <span id="error_ticket_type" class="text-danger"></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="taskname" class="form-label">Ticket
                                Name</label>
                            <input id="tts_task_title" onkeyup="leftTrim(this)"
                                name="tts_task_title" type="text" class="form-control"
                                placeholder="Enter Ticket Name"
                                value="<?php if (isset($edit_task)) echo $edit_task->tts_task_title; ?>"
                                <?php if (isset($edit_task) && !userPermission('update_tts_task')) {
                                    echo 'disabled';
                                } ?>>
                            <span id="error_tts_task_title" class="text-danger"></span>
                        </div>

                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="taskname" class="form-label">Due Date</label>
                            <div class="input-daterange datePicker input-group duedatepicker"
                                data-provide="datepicker">
                                <i class="far fa-calendar-alt prefix2"></i><input type="text"
                                    class="form-control" placeholder="dd-mm-yyyy"
                                    data-date-format="dd-mm-yyyy" data-provide="datepicker"
                                    data-date-autoclose="true" placeholder="Due Date"
                                    name="tts_task_due_date" id="tts_task_due_date"
                                    value="<?php if (isset($edit_task)) echo date('d-m-Y', strtotime($edit_task->tts_task_due_date)); ?>"
                                    readonly
                                    <?php if (isset($edit_task) && !userPermission('update_tts_task')) {
                                        echo 'disabled';
                                    } ?> />
                            </div>
                            <span id="error_tts_task_due_date" class="text-danger"></span>
                        </div>

                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="taskname" class="form-label">Priority</label>
                            <select class="form-control" name="tts_task_priority_id"
                                id="tts_task_priority_id"
                                <?php if (isset($edit_task) && !userPermission('update_tts_task')) {
                                    echo 'disabled';
                                } ?>>
                                <option value="0" selected="">Select Priority</option>
                                <?php
                                if (isset($tts_task_priorities) && !empty($tts_task_priorities)) {
                                    foreach ($tts_task_priorities as $priority) { ?>
                                        <option
                                            <?php if (isset($edit_task) && $edit_task->tts_task_priority_id == $priority->tts_task_priority_id) echo 'selected'; ?>
                                            value="<?= $priority->tts_task_priority_id; ?>">
                                            <?= $priority->tts_task_priority_title; ?></option>
                                <?php
                                    }
                                } ?>
                            </select>
                            <span id="error_tts_task_priority_id" class="text-danger"></span>
                        </div>

                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="taskname"
                                class="form-label">Description</label>
                            <textarea class="form-control atr-description" rows="3" name="tts_task_description"
                                id="tts_task_description" onkeyup="leftTrim(this)"
                                <?php if (isset($edit_task) && !userPermission('update_tts_task')) {
                                    echo 'disabled';
                                } ?>><?php if (isset($edit_task)) echo $edit_task->tts_task_description; ?></textarea>
                            <span id="error_tts_task_description" class="text-danger"></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="taskname" class="form-label">Upload
                                Document</label>

                            <div class="input-group uploadDocDropify">
                                <!--<label id="File_Name_Upload"></label>-->
                                <input type="file" class="img-input dropify custom-file-input"
                                    name="tts_task_document" id="tts_task_document"
                                    placeholder=".jpg, .png"
                                    <?php if (isset($edit_task) && !userPermission('update_tts_task')) {
                                        echo 'disabled';
                                    } ?> />
                                <label
                                    <?php if (isset($edit_task) && !userPermission('update_tts_task')) { ?>
                                    style="background-color:#eee;top:initial;"
                                    <?php } ?>for="user_image"> </label><span></span><br>
                                <!-- <span class="onlyjpg" style="margin-bottom: -17px;" class="mt-2" > Only .jpg, .png, .pdf, .docx and .xlsx <br></span>-->

                                <span id="error_tts_task_document" class="text-danger"></span>
                            </div>
                            <div>
                                <?php if (isset($edit_task) && !empty($edit_task)) {
                                    if ($edit_task->tts_task_document != null && $edit_task->tts_task_document != '') { ?>
                                        <a style="color: #005caf !important;"
                                            class="font-weight-bolder downloadDocIcon" target="_blank"
                                            href="<?= base_url(TTS_TASK_DOCUMENT . '/' . $edit_task->tts_task_document) ?>">Download
                                            Document
                                        </a>
                                <?php } else {
                                        echo 'No Document Uploaded';
                                    }
                                } ?>
                            </div>
                        </div>

                    </div>
                </div>


                <?php if (isset($edit_task)) { ?>
                    <div class="update-atr-details ">

                        <div class="card custom-card">
                            <div class="card-header updateprogress2 p-2">
                                <h2 class="card-title upProg">Update Progress</h2>
                            </div>
                            <div class="card-body p-2">
                                <div class="document-control-part documentControl mb-3 d-none">
                                    <h2 class="card-inner-title">Document Controls</h2>
                                    <ul class="document-checkbox-list">
                                        <li><label><input type="checkbox" class="doc_control" data-doc_id="contract_agreement" <?php if (isset($edit_task) && ($edit_task->contract_agreement == 1)) {
                                                                                                                                    echo 'checked';
                                                                                                                                } ?> />Contract Agreement <input type="hidden" id="contract_agreement" name="contract_agreement" value="<?php if (isset($edit_task) && ($edit_task->contract_agreement == 1)) {
                                                                                                                                                                                                                                            echo 1;
                                                                                                                                                                                                                                        } else {
                                                                                                                                                                                                                                            echo 0;
                                                                                                                                                                                                                                        } ?>"> </label></li>
                                        <li><label><input type="checkbox" class="doc_control" data-doc_id="gfc_drawing" <?php if (isset($edit_task) && ($edit_task->gfc_drawing == 1)) {
                                                                                                                            echo 'checked';
                                                                                                                        } ?> /> GFC Drawing <input type="hidden" id="gfc_drawing" name="gfc_drawing" value="<?php if (isset($edit_task) && ($edit_task->gfc_drawing == 1)) {
                                                                                                                                                                                                                echo 1;
                                                                                                                                                                                                            } else {
                                                                                                                                                                                                                echo 0;
                                                                                                                                                                                                            } ?>"> </label></li>
                                        <li><label><input type="checkbox" class="doc_control" data-doc_id="concrete_design" <?php if (isset($edit_task) && ($edit_task->concrete_design == 1)) {
                                                                                                                                echo 'checked';
                                                                                                                            } ?> /> Concrete Design <input type="hidden" id="concrete_design" name="concrete_design" value="<?php if (isset($edit_task) && ($edit_task->concrete_design == 1)) {
                                                                                                                                                                                                                                echo 1;
                                                                                                                                                                                                                            } else {
                                                                                                                                                                                                                                echo 0;
                                                                                                                                                                                                                            } ?>"> </label></li>
                                        <li><label><input type="checkbox" class="doc_control" data-doc_id="site_order_book" <?php if (isset($edit_task) && ($edit_task->site_order_book == 1)) {
                                                                                                                                echo 'checked';
                                                                                                                            } ?> /> Site order book <input type="hidden" id="site_order_book" name="site_order_book" value="<?php if (isset($edit_task) && ($edit_task->site_order_book == 1)) {
                                                                                                                                                                                                                                echo 1;
                                                                                                                                                                                                                            } else {
                                                                                                                                                                                                                                echo 0;
                                                                                                                                                                                                                            } ?>"> </label></li>
                                        <li><label><input type="checkbox" class="doc_control" data-doc_id="material_testing_report" <?php if (isset($edit_task) && ($edit_task->material_testing_report == 1)) {
                                                                                                                                        echo 'checked';
                                                                                                                                    } ?> /> Material Testing Report <input type="hidden" id="material_testing_report" name="material_testing_report" value="<?php if (isset($edit_task) && ($edit_task->material_testing_report == 1)) {
                                                                                                                                                                                                                                                                echo 1;
                                                                                                                                                                                                                                                            } else {
                                                                                                                                                                                                                                                                echo 0;
                                                                                                                                                                                                                                                            } ?>"> </label></li>
                                        <li><label><input type="checkbox" class="doc_control" data-doc_id="tp_register" <?php if (isset($edit_task) && ($edit_task->tp_register == 1)) {
                                                                                                                            echo 'checked';
                                                                                                                        } ?> /> T&P Register <input type="hidden" id="tp_register" name="tp_register" value="<?php if (isset($edit_task) && ($edit_task->tp_register == 1)) {
                                                                                                                                                                                                                    echo 1;
                                                                                                                                                                                                                } else {
                                                                                                                                                                                                                    echo 0;
                                                                                                                                                                                                                } ?>"> </label></li>
                                        <li><label><input type="checkbox" class="doc_control" data-doc_id="stage_passing_register" <?php if (isset($edit_task) && ($edit_task->stage_passing_register == 1)) {
                                                                                                                                        echo 'checked';
                                                                                                                                    } ?> /> Stage Passing Register <input type="hidden" id="stage_passing_register" name="stage_passing_register" value="<?php if (isset($edit_task) && ($edit_task->stage_passing_register == 1)) {
                                                                                                                                                                                                                                                                echo 1;
                                                                                                                                                                                                                                                            } else {
                                                                                                                                                                                                                                                                echo 0;
                                                                                                                                                                                                                                                            } ?>"> </label></li>
                                        <li><label><input type="checkbox" class="doc_control" data-doc_id="bar_bending_schedule" <?php if (isset($edit_task) && ($edit_task->bar_bending_schedule == 1)) {
                                                                                                                                        echo 'checked';
                                                                                                                                    } ?> /> Bar Bending Schedule <input type="hidden" id="bar_bending_schedule" name="bar_bending_schedule" value="<?php if (isset($edit_task) && ($edit_task->bar_bending_schedule == 1)) {
                                                                                                                                                                                                                                                        echo 1;
                                                                                                                                                                                                                                                    } else {
                                                                                                                                                                                                                                                        echo 0;
                                                                                                                                                                                                                                                    } ?>"> </label></li>
                                        <li><label><input type="checkbox" class="doc_control" data-doc_id="pour_card" <?php if (isset($edit_task) && ($edit_task->pour_card == 1)) {
                                                                                                                            echo 'checked';
                                                                                                                        } ?> /> Pour Card /Checklist <input type="hidden" id="pour_card" name="pour_card" value="<?php if (isset($edit_task) && ($edit_task->pour_card == 1)) {
                                                                                                                                                                                                                        echo 1;
                                                                                                                                                                                                                    } else {
                                                                                                                                                                                                                        echo 0;
                                                                                                                                                                                                                    } ?>"> </label></li>
                                    </ul>
                                </div>

                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-12">
                                        <div class="form-group">
                                            <label for="taskname" class="form-label">Ticket
                                                Status</label>
                                            <select class="form-control" name="tts_task_status_id"
                                                id="tts_task_status_id">
                                                <?php
                                                if (isset($tts_task_status) && !empty($tts_task_status)) {
                                                    foreach ($tts_task_status as $tts_task_status_single) { ?>
                                                        <option
                                                            <?php if (isset($edit_task) && $edit_task->tts_task_status_id == $tts_task_status_single->tts_task_status_id) echo 'selected'; ?>
                                                            value="<?= $tts_task_status_single->tts_task_status_id; ?>">
                                                            <?= $tts_task_status_single->tts_task_status_title; ?>
                                                        </option>
                                                <?php
                                                    }
                                                } ?>
                                            </select>
                                            <span id="error_tts_task_status_id"
                                                class="text-danger"></span>
                                        </div>
                                    </div>

                                    <div class="col-lg-4 col-md-4 col-sm-12" id="tts_task_status_id_type_id" <?= (isset($edit_task) && $edit_task->tts_task_status_id != 3) ? 'style="display:none;"' : '' ?>>
                                        <div class="form-group mt-3">
                                            <label for="taskname" class="form-label"> Site visit done</label>
                                            <label>
                                                <input type="radio" class="" name="tts_task_status_id_type" value="0" <?= (isset($edit_task) && $edit_task->tts_task_status_id_type == 0) ? 'checked' : '' ?>> No.
                                            </label>

                                            <label style="margin-left:15px;">
                                                <input type="radio" name="tts_task_status_id_type" value="1" <?= (isset($edit_task) && $edit_task->tts_task_status_id_type == 1) ? 'checked' : '' ?>> Yes
                                            </label>

                                            <span id="error_error_tts_task_status_id_type"
                                                class="text-danger"></span>
                                        </div>
                                    </div>


                                    <div class="col-lg-4 col-md-4 col-sm-12">
                                        <div class="form-group">
                                            <label for="taskname"
                                                class="form-label">Comment</label>
                                            <textarea class="form-control" rows="1.5"
                                                name="tts_task_status_remarks"
                                                id="tts_task_status_remarks"
                                                placeholder="Please enter remarks"
                                                onkeyup="leftTrim(this)"></textarea>
                                            <span id="error_tts_task_status_remarks"
                                                class="text-danger"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" id="inspectionCompletedId" <?= (isset($edit_task) && $edit_task->tts_task_status_id_type == 0) ? 'style="display:none;"' : '' ?>>

                                    <div class="col-lg-4 col-md-4 col-sm-12">
                                        <div class="form-group">
                                            <label for="taskname" class="form-label">Site inspection Date</label>
                                            <div class="input-daterange datePicker input-group duedatepicker"
                                                data-provide="datepicker">
                                                <i class="far fa-calendar-alt prefix2"></i><input type="text"
                                                    class="form-control" placeholder="dd-mm-yyyy"
                                                    data-date-format="dd-mm-yyyy" data-provide="datepicker"
                                                    data-date-autoclose="true" placeholder="Due Date"
                                                    name="inspection_date" id="inspection_date"
                                                    value="<?= (isset($edit_task) && $edit_task->inspection_date != '') ? date('d-m-Y', strtotime($edit_task->inspection_date)) : '' ?>"
                                                    readonly
                                                    <?php if (isset($edit_task) && !userPermission('update_tts_task')) {
                                                        echo 'disabled';
                                                    } ?> />
                                            </div>
                                            <span id="error_inspection_date" class="text-danger"></span>
                                        </div>
                                    </div>

                                    <div class="col-lg-4 col-md-4 col-sm-12">
                                        <div class="form-group">
                                            <label for="taskname" class="form-label">Inspection Report ID</label>
                                            <select class="form-control" name="inspection_id" id="inspection_id">
                                                <option value="0">Select Inspection</option>
                                            </select>
                                            <span id="error_inspection_id"
                                                class="text-danger"></span>
                                        </div>
                                    </div>







                                    <div class="col-lg-4 col-md-4 col-sm-12">
                                        <div class="form-group">
                                            <label for="taskname" class="form-label">Inspection Report Submited Date</label>
                                            <div class="input-daterange datePicker input-group duedatepicker"
                                                data-provide="datepicker">
                                                <i class="far fa-calendar-alt prefix2"></i><input type="text"
                                                    class="form-control" placeholder="dd-mm-yyyy"
                                                    data-date-format="dd-mm-yyyy" data-provide="datepicker"
                                                    data-date-autoclose="true" placeholder="Due Date"
                                                    name="inspection_report_date" id="inspection_report_date"
                                                    value="<?= (isset($edit_task) && $edit_task->inspection_report_date != '') ? date('d-m-Y', strtotime($edit_task->inspection_report_date)) : '' ?>"
                                                    readonly
                                                    <?php if (isset($edit_task) && !userPermission('update_tts_task')) {
                                                        echo 'disabled';
                                                    } ?> />
                                            </div>
                                            <span id="error_inspection_report_date" class="text-danger"></span>
                                        </div>
                                    </div>






                                </div>
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-12 d-none">
                                        <div class="form-group">
                                            <label for="taskname" class="form-label">Upload
                                                Document</label>
                                            <div class="input-group uploadDocDropify">
                                                <!-- <label id="File_Name_Upload" for="tts_task_status_doc"></label>-->
                                                <input type="file" class="custom-file-input dropify"
                                                    name="tts_task_status_doc" id="tts_task_status_doc"
                                                    placeholder=".jpg, .png" />
                                                <span></span><br>
                                                <span class="mt-2 onlyjpg"
                                                    style="margin-bottom: -17px;"> Only .jpg, .png,
                                                    .pdf, .docx and .xlsx <br></span>
                                                <span id="error_tts_task_status_doc"
                                                    class="text-danger"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 activityImageSlideDash" id="ActivityVideoSlider">
                                        <?php if (isset($edit_task) && !empty($edit_task)) {

                                            if (!empty($ttsImageArr)) {
                                                foreach ($ttsImageArr as $ttsImageData) { ?>
                                                    <div class="item">
                                                        <a href="<?php echo base_url(TTS_TASK_DOCUMENT . '/' . $ttsImageData->image_name); ?>" data-fancybox="images" data-content="<?php echo $projects[$edit_task->project_id]->project_title; ?>" class="fancybox" data-caption="Project:<?php echo $projects[$edit_task->project_id]->project_title; ?><br>Task: <?php echo $edit_task->tts_task_title; ?><br>Activity: <?php echo $activityDataArr->activity_title; ?><br>Activity progress: <?php echo $activityDataArr->requiredPercentage; ?>%<br>Delayed by : <?php echo ceil($activityDataArr->taskDelayedBy); ?>  days <br/>Expected End date: <?php echo $project_tasks[0]->task_end_date; ?><br>Uploaded on: <?php echo $edit_task->updated_on; ?><br>Latitude: <?php echo $ttsImageData->latitude; ?><br>Logitude: <?php echo $ttsImageData->longitude; ?>">
                                                            <img src="<?php echo base_url(TTS_TASK_DOCUMENT . '/' . $ttsImageData->image_name); ?>" alt="">
                                                        </a>
                                                    </div>
                                        <?php }
                                            } else {
                                                echo 'No Document Uploaded';
                                            }
                                        } ?>
                                    </div>
                                    <?php $j = 0;
                                    if (isset($TTSTaskObservationHistory) && !empty($TTSTaskObservationHistory)) { ?>
                                        <div class="col-lg-12 col-md-12 col-sm-12">
                                            <div class="history-card-list">
                                                <div class="history-card-header">
                                                    <h2 class="history-title">Ticket History</h2>
                                                    <div class="btn-toolbar-view">
                                                        <a class="btn-raised" href="javascript:void(0);">View
                                                            All</a>
                                                    </div>
                                                </div>
                                                <div class="history-body-wrapper">
                                                    <ul class="ticket-list-wrapper" id="remark-list">
                                                        <?php foreach ($TTSTaskObservationHistory as $progress) {
                                                            $j++;
                                                            if ($j < 3) {
                                                        ?>
                                                                <li id="comment-1">
                                                                    <div class="history-info-wrapper">
                                                                        <p class="persion-dt"><?= $progress->user_full_name ?> <small>(<?= $progress->user_designation ?>)</small></p>
                                                                        <div class="user-info-wrapper">

                                                                            <!-- Agency -->
                                                                            <div class="list-info usermail">
                                                                                <span class="user-label-icon">
                                                                                    <i class="fas fa-building"></i>
                                                                                </span>
                                                                                <span class="user-label-text">
                                                                                    <?= $progress->agency_name ?>
                                                                                </span>
                                                                            </div>

                                                                            <!-- Email -->
                                                                            <div class="list-info usermail">
                                                                                <span class="user-label-icon">
                                                                                    <i class="fas fa-envelope"></i>
                                                                                </span>
                                                                                <span class="user-label-text">
                                                                                    <?= $progress->user_email ?>
                                                                                </span>
                                                                            </div>

                                                                            <!-- Date -->
                                                                            <div class="list-info timeago">
                                                                                <span class="user-label-icon">
                                                                                    <i class="fas fa-calendar-day"></i>
                                                                                </span>
                                                                                <span class="user-label-text">
                                                                                    <?= date('d-m-Y', strtotime($progress->created_on)); ?>
                                                                                </span>
                                                                            </div>

                                                                            <!-- Comment -->
                                                                            <div class="list-info timeago">
                                                                                <span class="user-label-icon">
                                                                                    <i class="fas fa-comment-dots"></i>
                                                                                </span>
                                                                                <span class="user-label-text">

                                                                                    <?= "User has added comment - " . $progress->tts_task_status_remarks ?>

                                                                                    <?php if (!empty($progress->tts_task_status_msg)) { ?>
                                                                                        <?= " and " . $progress->tts_task_status_msg ?>
                                                                                    <?php } ?>

                                                                                </span>
                                                                            </div>

                                                                            <?php if (!empty($progress->tts_task_status_doc)) { ?>
                                                                                <div class="list-info timeago">
                                                                                    <span class="user-label-icon">
                                                                                        <i class="fas fa-paperclip"></i>
                                                                                    </span>
                                                                                    <a class="user-label-text text-primary" href="<?= base_url(TTS_TASK_DOCUMENT . '/' . $progress->tts_task_status_doc) ?>"
                                                                                        target="_blank">
                                                                                        Document
                                                                                    </a>
                                                                                    </a>
                                                                                </div>
                                                                            <?php } ?>

                                                                        </div>

                                                                    </div>

                                                                </li>

                                                        <?php }
                                                        } ?>

                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>

                        </div>
                    </div>


                <?php } ?>

                <div class="btn-toolbar justify-content-center mb-3">
                    <input class="btn btn-primary createNewTask red-tooltip"
                        title="Click to create ticket" name="task_submit"
                        type="submit"
                        value="<?php if (isset($edit_task)) {
                                    echo 'Update Ticket';
                                } else {
                                    echo 'Create Ticket';
                                } ?>">
                </div>




            </form>

        </div>
    </div>



    <div class="slidebox">

        <div class="">
            <div class="single_project_report">
                <div class="row">
                    <div class="col-md-12">
                        <h4 class="card-title">Ticket History</h4>
                    </div>
                    <ul id="remark-list">


                        <?php if (isset($TTSTaskObservationHistory)) {
                            foreach ($TTSTaskObservationHistory as $progress) { ?>
                                <li class="comment clearfix" id="">
                                    <div class="comment-container clearfix">
                                        <div class="comment-details">
                                            <div class="posted-by clearfix">
                                                <div class="user_img">
                                                    <img src="<?= base_url('assets/public/images/dummy-user.png') ?>" alt="">
                                                </div>
                                                <h6><?= $progress->user_full_name ?>
                                                    <span>(<?= $progress->user_designation ?>)</span>
                                                </h6>
                                                <div class="user_info">
                                                    <span class="usermail" title=""><i class="fas fa-landmark"></i>
                                                        <?= $progress->agency_name ?></span>

                                                    <span class="usermail" title=""><i class="fas fa-envelope"></i>
                                                        <?= $progress->user_email ?></span>

                                                    <span class="timeago"
                                                        title="<?= date('d-m-Y', strtotime($progress->created_on)); ?>"><i
                                                            class="fas fa-calendar-alt"></i>
                                                        <?= date('d-m-Y', strtotime($progress->created_on)); ?></span>
                                                </div>
                                            </div>
                                            <p><?= "User has added comment - " . $progress->tts_task_status_remarks ?>
                                                <?php if ($progress->tts_task_status_msg != '' && $progress->tts_task_status_msg != null) {
                                                    echo "and " . $progress->tts_task_status_msg;
                                                } ?><br>
                                                <?php if ($progress->tts_task_status_doc != '') { ?>
                                                    <a href="<?= base_url(TTS_TASK_DOCUMENT . "/$progress->tts_task_status_doc") ?>"
                                                        target="_blank"><i class="fas fa-paperclip"></i> Document</a>
                                                <?php } ?>
                                            </p>
                                        </div>
                                    </div>
                                </li>
                        <?php }
                        } else {
                            echo 'No Observation History';
                        } ?>





                    </ul>
                </div>
            </div>
        </div>
        <i class="fa fa-times"></i>
    </div>
    <div class="overlay"></div>

    <?php $this->load->view('common/dashfooter'); ?>
    <!-- JAVASCRIPT -->
    <?php $this->load->view('common/dashfoot'); ?>

    <script src="<?= base_url('assets/public/js/tasklist.init.js'); ?>"></script>
    <script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
    <script>
        $(document).ready(function() {

            $('.btn-raised').on('click', function() {
                $('.slidebox, .overlay, .fa-times').addClass('active');
                console.log('hit');
            });
            $('.overlay, .fa-times').on('click', function() {
                $('.slidebox, .overlay, .fa-times').removeClass('active');
            });


            <?php if (isset($edit_task) && !empty($edit_task)) { ?>

                var selectedInspectionCode = '<?= (isset($edit_task) && !empty($edit_task) && $edit_task->inspection_id != '') ? $edit_task->inspection_id : '' ?>';
                var project_id = $('#project_id').val();
                console.log(project_id, ' project_id project_id')
                // AJAX request for agency start
                $.ajax({
                    url: '<?= base_url('TPI/projectTPIAjax'); ?>',
                    method: 'post',
                    async: false,
                    data: {
                        project_id: project_id,
                    },
                    success: function(response) {
                        console.log(response, ' response ')
                        // $("#inspectionCompletedId").show();
                        $("#inspection_id").html(response);
                        if (selectedInspectionCode != '') {
                            $("#inspection_id").val(selectedInspectionCode)
                        }
                    }
                });

                <?php if (!empty($ttsImageArr)) { ?>
                    $('#ActivityVideoSlider').show();
                <?php } else { ?>
                    $('#ActivityVideoSlider').hide();



            <?php }
            } ?>


        });



        $(".custom-file-input").on("change", function() {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
        });


        $('#tts_task_due_date').datepicker({
            startDate: new Date(),
            dateFormat: 'dd-mm-yyyy'
        });

        $('#inspection_report_date').datepicker({
            startDate: new Date(),
            dateFormat: 'dd-mm-yyyy'
        });
        $('#inspection_date').datepicker({
            startDate: new Date(),
            dateFormat: 'dd-mm-yyyy'
        });

        $(document).on('change', '#ticket_type', function() {
            if ($(this).val() == 'Inspection' || $(this).val() == 'inspection') {
                $('#tts_task_due_date').datepicker('setStartDate', '+2d');
            } else {
                $('#tts_task_due_date').datepicker('destroy');
                $('#tts_task_due_date').datepicker({
                    startDate: new Date(),
                    dateFormat: 'dd-mm-yyyy'
                });
            }
        })


        /** set checked box value here *************************************/
        $(document).on('change', ".doc_control", function() {
            var ob = this;
            var doc_control_name = $(this).data("doc_id");
            var current_Val = 0;
            if (this.checked === true) {
                current_Val = 1;
            } else {
                current_Val = 0;
            }
            $('#' + doc_control_name).val(current_Val);
        });

        $(document).ready(function() {


            // Functions to get value from URL in Javascript object
            function getSearchParameters() {
                var prmstr = window.location.search.substr(1);
                return prmstr != null && prmstr != "" ? transformIntoObjects(prmstr) : {};
            }

            // To store all parameters & return back JS Object form
            function transformIntoObjects(prmstr) {
                var params = {};
                var prmarr = prmstr.split("&");
                for (var i = 0; i < prmarr.length; i++) {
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
            var getTrack_id = params.track_id;
            var getTask_id = params.task_id;

            // $('select[name^="project_id"] option[value="'+project_id+'"]').attr("selected","selected").change();


            if (Object.keys(params).length != 0) {
                $('#project_id').val(getProject_id).change();

                $('#project_track_id').val(getTrack_id);

                if ($('#project_track_id').val() != undefined) {
                    changeTrack($('#project_track_id'));
                }

                $('#project_task_id').val(getTask_id);

            }
            // $("#project_id").trigger("change");


        });

        $('#project_id').change(function() {
            var project_id = $(this).val();
            // AJAX request for agency start
            $.ajax({
                url: '<?= base_url('tts/Task/projectAgencyAjax'); ?>',
                method: 'post',
                async: false,
                data: {
                    project_id: project_id,
                },
                success: function(response) {

                    // $('.track-dropdown').show();
                    // $('.track-dropdown').addClass('dropdown-active');
                    $('.agency-dropdown').show();
                    $(".agency-dropdown").html(response['_html']);
                }
            });

            // AJAX request for agency end

        });


        //  Populating Projects Tracks
        $('#project_id').change(function() {

            $('.track-dropdown').hide();
            $(".track-dropdown").html('');
            $('.track-dropdown').removeClass('dropdown-active');
            $('.tasks-dropdown').hide();
            $('.tasks-dropdown').html('');
            $('.tasks-dropdown').removeClass('dropdown-active');

            var project_type = $("#project_id option:selected").attr('data-project-type');
            var project_id = $(this).val();

            // Ajax request will send only if project type is cv
            if (project_type == 'cv') {



                // AJAX request for track & tasks start
                $.ajax({
                    url: '<?= base_url('tts/Task/projectTracksAjax'); ?>',
                    method: 'post',
                    async: false,
                    data: {
                        project_id: project_id,
                    },
                    success: function(response) {
                        if (response == 0) {
                            $(".track-dropdown").html('');
                            $('.tasks-dropdown').html('');
                            /* This method used for show task listing without track name */
                            $.ajax({
                                url: '<?= base_url('tts/Task/projectTasksAjax'); ?>',
                                method: 'post',
                                async: false,
                                data: {
                                    project_id: project_id
                                },
                                success: function(response) {
                                    console.log(response);
                                    $('.tasks-dropdown').show();
                                    $('.tasks-dropdown').addClass('dropdown-active');
                                    $(".tasks-dropdown").html(response['_html']);

                                }
                            });
                        } else {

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
            $.ajax({
                url: '<?= base_url('tts/Task/AgencyUsersAjax'); ?>',
                method: 'post',
                async: false,
                data: {
                    agency_id: agency_id,
                    project_id: project_id
                },
                success: function(response) {

                    $('.users-dropdown').show();
                    $(".users-dropdown").html(response['_html']);
                }
            });

            // AJAX request for users end

        });
        // GET USERS BASED ON AGENCY




        //  Populating Projects Tasks
        function changeTrack(e) {
            $('.tasks-dropdown').hide();
            $('.tasks-dropdown').html('');
            var project_track_id = $(e).val();
            // alert(project_track_id);
            // AJAX request
            $.ajax({
                url: '<?= base_url('tts/Task/projectTasksAjax'); ?>',
                method: 'post',
                async: false,
                data: {
                    project_track_id: project_track_id,
                },
                success: function(response) {
                    $('.tasks-dropdown').show();
                    $('.tasks-dropdown').addClass('dropdown-active');
                    $(".tasks-dropdown").html(response['_html']);

                }
            });
        }

        function validateForm() {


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
            var tts_task_document = $('input[name=tts_task_document]').val();
            var extcat_tts_task_document = tts_task_document.split('.').pop();
            var track_style = $(".track-dropdown").attr('style');
            var task_style = $(".tasks-dropdown").attr('style');
            var tts_task_status_remarks = $("#tts_task_status_remarks").val();
            var tts_task_status_doc = $('input[name=tts_task_status_doc]').val();
            var agency_id = $('#agency_id').val();

            var tts_task_status_id_type = $('input[name="tts_task_status_id_type"]:checked').val();
            var inspection_id = $('#inspection_id').val();
            var inspection_date = $('#inspection_date').val();
            var inspection_report_date = $('#inspection_report_date').val();

            if (tts_task_status_doc != undefined) {
                var extcat_tts_task_status_doc = tts_task_status_doc.split('.').pop();
            }


            if (project_id == 0) {
                $('#error_project_id').html('Please select project');
                $('html,body').animate({
                    scrollTop: $("#project_id").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_project_id').html('');
            }

            if (project_track_id == 0 && $('.track-dropdown').hasClass('dropdown-active')) {
                $('#error_project_track_id').html('Please select track');
                $('html,body').animate({
                    scrollTop: $("#project_track_id").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_project_track_id').html('');
            }

            if (project_task_id == 0 && $('.tasks-dropdown').hasClass('dropdown-active')) {
                $('#error_project_task_id').html('Please select task');
                $('html,body').animate({
                    scrollTop: $("#project_task_id").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_project_task_id').html('');
            }

            if (agency_id == 0) {
                $('#error_project_agency_id').html('Please select Partner.');
                $('html,body').animate({
                    scrollTop: $("#agency_id").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_project_agency_id').html('');
            }


            if (tts_task_assigned_to == 0) {
                $('#error_tts_task_assigned_to').html('Please select assigned user');
                $('html,body').animate({
                    scrollTop: $("#tts_task_assigned_to").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_tts_task_assigned_to').html('');
            }
            if (ticket_type == 0) {
                $('#error_ticket_type').html('Please select ticket type');
                $('html,body').animate({
                    scrollTop: $("#ticket_type").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_ticket_type').html('');
            }

            if ((ticket_type == 'Inspection' || ticket_type == 'inspection') && tts_task_status_id == 3) {
                if (tts_task_status_id_type == 1 || tts_task_status_id_type == 0) {
                    if (tts_task_status_id_type == 1) {
                        console.log(tts_task_status_id_type, ' tts_task_status_id_type i a here')

                        if (inspection_id == 0 || inspection_id == '') {
                            $('#error_inspection_id').html('Please select inspection ID');
                            $('html,body').animate({
                                scrollTop: $("#inspection_id").offset().top - 190
                            }, 'slow');
                            return false;
                        } else {
                            $('#error_inspection_id').html('');
                        }

                        if (inspection_date == 0 || inspection_date == '') {
                            $('#error_inspection_date').html('Please select inspection Date');
                            $('html,body').animate({
                                scrollTop: $("#inspection_date").offset().top - 190
                            }, 'slow');
                            return false;
                        } else {
                            $('#error_inspection_date').html('');
                        }

                        if (inspection_report_date == 0 || inspection_report_date == '') {
                            $('#error_inspection_report_date').html('Please enter inspection report submit Date');
                            $('html,body').animate({
                                scrollTop: $("#inspection_report_date").offset().top - 190
                            }, 'slow');
                            return false;
                        } else {
                            $('#error_inspection_report_date').html('');
                        }

                    }
                } else {
                    $('#error_tts_task_status_id_type').html('Please select at least one');
                    $('html,body').animate({
                        scrollTop: $("#tts_task_status_id_type").offset().top - 190
                    }, 'slow');
                    return false;

                }
            }


            if (tts_task_title == '') {
                $('#error_tts_task_title').html('Please enter ticket name');
                $('html,body').animate({
                    scrollTop: $("#tts_task_title").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_tts_task_title').html('');
            }

            if (tts_category_id == 0) {
                $('#error_tts_category_id').html('Please select category');
                $('html,body').animate({
                    scrollTop: $("#tts_category_id").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_tts_category_id').html('');
            }

            if (tts_task_due_date == '') {
                $('#error_tts_task_due_date').html('Please select due date');
                $('html,body').animate({
                    scrollTop: $("#tts_task_due_date").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_tts_task_due_date').html('');
            }


            if (tts_task_priority_id == 0) {
                $('#error_tts_task_priority_id').html('Please select priority');
                $('html,body').animate({
                    scrollTop: $("#tts_task_priority_id").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_tts_task_priority_id').html('');
            }

            if (tts_task_description == '') {
                $('#error_tts_task_description').html('Please enter task description');
                $('html,body').animate({
                    scrollTop: $("#tts_task_description").offset().top - 190
                }, 'slow');
                return false;
            } else {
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

            if (tts_task_document != '') {
                var image_size = parseFloat($("#tts_task_document")[0].files[0].size / 1024).toFixed(2);
                if (image_size > 20480) {
                    $('#error_tts_task_document').html('Please attach document below 20 MB');
                    return false;
                } else {
                    $('#error_tts_task_document').html('');
                }

                if ($.inArray(extcat_tts_task_document, ['pdf', 'png', 'PNG', 'jpg', 'JPG', 'jpeg', 'JPEG', 'doc', 'DOC',
                        'docx', 'DOCX', 'xlsx'
                    ]) == -1) {
                    $('#error_tts_task_document').html(
                        'Please attach document in .png, .jpg, .docx, .pdf, .xlsx format only');
                    return false;
                } else {
                    $('#error_tts_task_document').html('');
                }

            }


            if (tts_task_status_remarks == '') {
                $('#error_tts_task_status_remarks').html('Please enter comment');
                $('html,body').animate({
                    scrollTop: $("#tts_task_status_remarks").offset().top - 190
                }, 'slow');
                return false;
            } else {
                $('#error_tts_task_status_remarks').html('');
            }

            if (tts_task_status_doc != '') {
                var image_size = parseFloat($("#tts_task_status_doc")[0].files[0].size / 1024).toFixed(2);
                if (image_size > 20480) {
                    $('#error_tts_task_status_doc').html('Please attach document below 20 MB');
                    return false;
                } else {
                    $('#error_tts_task_status_doc').html('');
                }

                if ($.inArray(extcat_tts_task_status_doc, ['pdf', 'png', 'PNG', 'jpg', 'JPG', 'jpeg', 'JPEG', 'doc', 'DOC',
                        'docx', 'DOCX', 'xlsx'
                    ]) == -1) {
                    $('#error_tts_task_status_doc').html(
                        'Please attach document in .png, .jpg, .docx, .pdf, .xlsx format only');
                    return false;
                } else {
                    $('#error_tts_task_status_doc').html('');
                }
            }
        }
    </script>
    <script>
        $(document).on('change', '#inspection_id', function() {
            var selectdVal = $(this).val();
            // var inspection_date = $(this).find('option:selected').attr('data-inspection_date'); 
            var inspection_report_date = $(this).find('option:selected').attr('data-inspection_report_date');

            //$('#inspection_date').val(inspection_date);
            $('#inspection_report_date').val(inspection_report_date);

        })
        $('#tts_task_status_doc').change(function() {
            var file = $('#tts_task_status_doc')[0].files[0].name;
            $('#File_Name_Upload').text(file);
        });
    </script>
    <script>
        $(document).ready(function() {
            $(".dropify-message p").text("Click to upload a file");
        });
        $('.dropify').dropify();


        $(document).on('change', '#tts_task_status_id', function() {
            var tts_task_status_id = $(this).val();
            var ticket_type = $('#ticket_type').val();
            if (tts_task_status_id == 3 && (ticket_type == 'Inspection' || ticket_type == 'inspection')) {
                $('#tts_task_status_id_type_id').show()
            } else {
                $('#tts_task_status_id_type_id').hide();
            }
        })

        $(document).on('click', 'input[name="tts_task_status_id_type"]', function() {
            var value = $(this).val();
            if (value == 1) {
                var project_id = $('#project_id').val();
                console.log(project_id, ' project_id project_id')
                // AJAX request for agency start
                $.ajax({
                    url: '<?= base_url('TPI/projectTPIAjax'); ?>',
                    method: 'post',
                    async: false,
                    data: {
                        project_id: project_id,
                    },
                    success: function(response) {
                        $("#inspectionCompletedId").show();
                        $("#inspection_id").html(response);
                    }
                });

            } else {
                $("#inspectionCompletedId").hide()
            }

        });
        // $('.activityImageSlideDash').owlCarousel({
        //     loop: false,
        //     nav: true,
        //     responsive: {
        //         0: {
        //             items: 1
        //         },
        //         600: {
        //             items: 3
        //         },
        //         1000: {
        //             items: 3
        //         }
        //     }
        // })

        // $(".fancybox").fancybox({


        //     aspectRatio: true,
        //     'type': 'image',
        //     buttons: [
        //         "slideShow",
        //         "thumbs",
        //         "zoom",
        //         "fullScreen",
        //         "close"
        //     ],
        //     afterShow: function() {
        //         var imageWidth = $(".fancybox-slide--current .fancybox-content").width();
        //         $(".fancybox-caption__body").css("width", imageWidth);
        //     }


        // });
    </script>




</body>

</html>