<div class="edit-activity-modal">
<ul class="list-item-data mb-3 addTask_project_drop1">
<li class="full-width">
<span class="list-item-label">Project</span>
<span class="list-item-value activity_topEdit1"><?= $activityDetails->project_name ?></span>
</li>
<?php if ($activityDetails->track_name != 'No') { ?>
<li>
    <span class="list-item-label">Track Name</span>
    <span class="list-item-value activity_topEdit1"><?= $activityDetails->track_name ?></span>
</li>
<?php } ?>
<li class="full-width">
<span class="list-item-label"><?= $activityDetails->taskt ?></span>
<span class="list-item-value activity_topEdit1"><?= $activityDetails->task_name ?></span>
</li>

</ul>
<!-- 
</?php if (!empty($this->session->flashdata('message'))) : ?>
<p class="alert alert-success alert-dismissable editErrorview" role="alert">
</?php echo $this->session->flashdata('message'); ?>
</p>action="<=base_url('Taskactivity/updateactivityvideo')?>" method="POST" onsubmit="return validateFormvideo()"
<.?php endif; ?> -->
<?php
    $isProjectPlanVerified = getProjectPlanApprovalStatus($activityDetails->project_id);

    ?>
<form id="activity_form" class="outer-repeater form-layout float-none"  enctype='multipart/form-data'>
    <input type="hidden" name="project_task_activity_id" id="updatePhysicalProgressOfactivity" value="<?= $activityDetails->project_task_activity_id ?>">

<div class="history-card-view">
<h2 class="history-card-title Observation_History">Activity Description</h2>
<div class="history-body-content obsvText">
    <div class="row">
        <div class="col-lg-4 col-md-4 col-sm-6 col-12">
            <div class="form-group">
                <label for="Reference Id">Reference Id</label>
                <input id="activity_ref_id" name="activity_ref_id" type="text" class="form-control" value="<?= $activityDetails->activity_ref_id ?>" onkeyup="leftTrim(this)" placeholder="Reference Id" />
                <span id="error_activity_ref_id" class="text-danger"></span>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-4 col-md-4 col-sm-6 col-12">
            <div class="form-group">
                <label for="Reference Id">Critical</label>
                <select class="activity_critical form-control" name="activity_critical" id="activity_critical">
                    <option value="no" <?php if ($activityDetails->activity_critical == 'no') {
                                            echo ' selected ';
                                        } ?>> No</option>
                    <option value="yes" <?php if ($activityDetails->activity_critical == 'yes') {
                                            echo ' selected ';
                                        } ?>> Yes</option>
                </select>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-4 col-md-4 col-sm-6 col-12">
            <div class="form-group">
                <label for="Reference Id">Activity Name</label>
                <input id="activity_title" name="activity_title" type="text" class="form-control" value="<?= $activityDetails->activity_title ?>" onkeyup="leftTrim(this)" />
                <span id="error_activity_title" class="text-danger"></span>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-4 col-md-4 col-sm-6 col-12 <?=($isProjectPlanVerified==1)?'projectPlanVerified':''?>">
            <div class="form-group" style="<?=($isProjectPlanVerified==1)?'pointer-events:none;':''?>">
                <label for="Reference Id">Planned Start Date</label>
                <div class="input-daterange input-group " data-provide="datepicker">
                    <span class="inputwrapper" style="width: 100%;">
                        <input type="text" class="form-control disablepicker" value="<?= ($activityDetails->activity_start_date != '' && $activityDetails->activity_start_date != '1970-01-01') ? date('d-m-Y', strtotime($activityDetails->activity_start_date)) : ''; ?>" id="activity_start_date" name="activity_start_date" />
                        <i class="far fa-calendar-alt prefix1"></i>
                    </span>
                </div>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-4 col-md-4 col-sm-6 col-12 <?=($isProjectPlanVerified==1)?'projectPlanVerified':''?>">
            <div class="form-group" style="<?=($isProjectPlanVerified==1)?'pointer-events:none;':''?>">
                <label for="Reference Id">Planned End Date <a href="<?php echo base_url('taskactivity/editactivetimeLine/' . encrypt($activityDetails->project_task_activity_id)) ?>" class="newlabel" title="Update Timeline">
                        <span class="action_btn">
                            <i class="fas fa-edit"></i>
                        </span>
                    </a></label>
                <div class="input-daterange input-group" data-provide="datepicker">
                    <span class="inputwrapper" style="width: 100%;">
                        <input type="text" class="form-control disablepicker" value="<?= date('d-m-Y', strtotime($activityDetails->activity_end_date)); ?>" id="activity_end_date" name="activity_end_date" />
                        <i class="far fa-calendar-alt prefix2"></i>
                    </span>
                </div>
                <span id="error_activity_start_date" class="text-danger"></span>
            </div>
        </div>
        <!-- ./col -->
    </div>
</div>
</div>

<div class="history-card-view">
<h2 class="history-card-title Observation_History">Performance Indicator</h2>
<div class="history-body-content obsvText">
    <div class="row">
        <div class="col-lg-4 col-md-4 col-sm-6 col-12">
            <div class="form-group">
                <label for="Reference Id">Unit of Measurement</label>
                <input id="unit_of_measurement" name="unit_of_measurement" type="text" class="form-control" value="<?= $activityDetails->unit_of_measurement ?>" onkeyup="leftTrim(this)">
                <span id="error_unit_of_measurement" class="text-danger"></span>

            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-4 col-md-4 col-sm-6 col-12">
            <div class="form-group">
                <label for="Reference Id">Target (Numbers)</label>
                <input id="target_value" name="target_value" type="text" class="form-control decimal" value="<?= $activityDetails->target_value ?>">
                <span id="error_target_value" class="text-danger"></span>

            </div>
        </div>
        <!-- ./col -->
    </div>
</div>
</div>

<div class="history-card-view">
<h2 class="history-card-title Observation_History">Update Physical Progress</h2>
<div class="history-body-content obsvText">
    <div class="row">
        <div class="col-lg-4 col-md-4 col-sm-6 col-12">
            <div class="form-group">
                <label for="Reference Id">Progress (in %)</label>
                <input id="activity_progress" data-lastProgress="<?= $activityDetails->activity_progress ?>" name="activity_progress" type="text" class="form-control decimal" value="<?= $activityDetails->activity_progress ?>" min="<?= $activityDetails->activity_progress ?>">
                <span id="error_activity_progress" class="text-danger"></span>

            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-4 col-md-4 col-sm-6 col-12">
            <div class="form-group">
                <label for="Reference Id">Status</label>

                <?php if ($activityDetails->activity_progress == 100) {
                    $status = 'Completed';
                } else if ($activityDetails->activity_progress > 0 && $activityDetails->activity_progress < 99) {
                    $status = 'WIP';
                } else {
                    $status = 'Not Started';
                }
                ?>
                <input id="" name="" type="text" class="form-control readonly notstarted" value="<?= $status ?>" readonly>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-4 col-md-4 col-sm-6 col-12">
            <div class="form-group">
                <label for="Reference Id">Actual Start Date</label>
                <div class="input-daterange input-group" data-provide="datepicker">
                    <span class="inputwrapper" style="width: 100%;">
                        <input type="text" class="form-control " value="<?= ($activityDetails->actual_start_date != '' && $activityDetails->actual_start_date != '1970-01-01') ? date('d-m-Y', strtotime($activityDetails->actual_start_date)) : ''; ?>" id="actual_start_date" name="actual_start_date" readonly>
                        <i class="far fa-calendar-alt prefix2"></i>
                        <span id="error_actual_start_date" class="text-danger"></span>
                    </span>
                </div>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-4 col-md-4 col-sm-6 col-12" id="finalCompletionDate" style="display:<?=($activityDetails->activity_progress==100)?'':'none'?>;">
            <div class="form-group">
                <label for="Reference Id">Actual Completion Date</label>
                <div class="input-daterange input-group " data-provide="datepicker">
                    <span class="inputwrapper" style="width: 100%;">
                        <input type="text" class="form-control " value="<?= ($activityDetails->activity_completed_on != '' && $activityDetails->activity_completed_on != '1970-01-01' && $activityDetails->activity_completed_on != '0000-00-00') ? date('d-m-Y', strtotime($activityDetails->activity_completed_on)) : ''; ?>" id="activity_completed_on" name="activity_completed_on" readonly>
                        <i class="far fa-calendar-alt prefix2"></i>
                        <span id="error_activity_completed_on" class="text-danger"></span>
                    </span>
                </div>
                <span id="error_activity_start_date" class="text-danger"></span>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-4 col-md-4 col-sm-6 col-12 d-none">
            <div class="form-group">
                <label for=""> Approved Fund(₹)</label>
                <div class="activity_status">
                    <?php if ($activityDetails->activity_progress == 100) {
                        $status = '1000000';
                    } else if ($activityDetails->activity_progress > 0 && $activityDetails->activity_progress < 99) {
                        $status = '100000';
                    } else {
                        $status = '100000';
                    }
                    ?>
                </div>
                <input type="hidden" name="allowCostAllocated" id="allowCostAllocated" value="<?php echo @$activityDetails->allowCostAllocated; ?>">
                <input id="cost_allocated" name="cost_allocated" type="text" class="form-control decimal cost_allocated" value="<?php echo $activityDetails->cost_allocated; ?>">
                <span id="error_cost_allocated" class="text-danger"></span>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-4 col-md-4 col-sm-6 col-12 d-none">
            <div class="form-group">
                <label for="">Expenditure Incurred(₹)</label>
                <input id="expenditure_incurred" name="expenditure_incurred" type="text" class="form-control decimal expenditure_incurred" value="<?= $activityDetails->expenditure_incurred ?>">
                <span id="error_activity_progress" class="text-danger"></span>
                <span id="warning_expenditure_incurred" style="color:orange;"></span>

            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-12 col-md-12 col-sm-12 col-12 ">
            <div class="form-group remarksOnsocial">
                <label for="Reference Id">Description</label>
                <textarea class="form-control" id="remark_message" name="remark_message" rows="6" placeholder="Please enter remarks"></textarea>
                <span id="error_remark_message" class="text-danger"></span>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-12 col-12">
            <div class="form-group">
                <div class="uploadDocDropify">
                    <input type="file" id="remark_document" name="remark_document" class="doc_upload custom-file-input dropify ">
                    <span id="error_remark_document" class="text-danger"></span>
                </div>
            </div>
        </div>
        <!-- ./col -->
    </div>
</div>
</div>
<div class="row">
<div class="col-lg-6 col-md-12 col-12">
    <div class="history-card-view">
        <h2 class="history-card-title">Images</h2>
        <div class="history-body-content custom_scrollbar">
            <ul class="thumb-Images_show image__list__view">
                <li>
                    <div class="avatar-upload img-wrap">
                        <div class="avatar-edit">
                            <input class="img-input" type="file" data="" id="imageUpload1" name="activity_image1" accept=".png, .jpg, .jpeg" data-currentelm="1">

                            <label for="imageUpload1" class="action_btn">
                                <i class="fas fa-upload" title="Click to upload image"></i>
                            </label>

                        </div>
                        <div class="avatar-preview">
                            <a <?php if ($activityDetails->activity_image1 != '') { ?>data-fancybox="photo-gallery" <?php } ?> class="image1 glightbox" href="<?php if (!empty($activityDetails->activity_image1)) {
                                                                                                                                                        echo base_url(ACTIVITY_IMAGE . "/$activityDetails->activity_image1");
                                                                                                                                                    } else {
                                                                                                                                                        echo "javascript:void(0)";
                                                                                                                                                    }  ?>">
                                <div class="gallery_img_container">
                                    <img class="imgprw imgprw-1" style="width: 100%!important;height: 100%!important;" src="<?php if (!empty($activityDetails->activity_image1)) {
                                                                            echo base_url(ACTIVITY_IMAGE . "/$activityDetails->activity_image1");
                                                                        } else {
                                                                            echo base_url('assets/public/images/landscape.png');
                                                                        } ?>" id="imagePreview" alt="">
                                    <input type="hidden" id="old_activity_image1" value="<?php if (!empty($activityDetails->activity_image1)) {
                                                                                                echo @$activityDetails->activity_image1;
                                                                                            } ?> ?>">
                                </div>
                            </a>
                            <span id="error_activity_image1" class="error text-danger"></span>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="avatar-upload img-wrap">
                        <div class="avatar-edit">
                            <input class="img-input" type="file" data="" id="imageUpload2" name="activity_image2" accept=".png, .jpg, .jpeg" data-currentelm="2">

                            <label for="imageUpload2" class="action_btn">
                                <i class="fas fa-upload" title="Click to upload image"></i>
                            </label>
                        </div>
                        <div class="avatar-preview">
                            <a <?php if ($activityDetails->activity_image2 != '') { ?>data-fancybox="photo-gallery" <?php } ?> class="image1 glightbox" href="<?php if (!empty($activityDetails->activity_image2)) {
                                                                                                                                                        echo base_url(ACTIVITY_IMAGE . "/$activityDetails->activity_image2");
                                                                                                                                                    } else {
                                                                                                                                                        echo "javascript:void(0)";
                                                                                                                                                    }  ?>">
                                <div class="gallery_img_container">
                                    <img class="imgprw imgprw-2" style="width: 100%!important;height: 100%!important;" src="<?php if (!empty($activityDetails->activity_image2)) {
                                                                            echo base_url(ACTIVITY_IMAGE . "/$activityDetails->activity_image2");
                                                                        } else {
                                                                            echo base_url('assets/public/images/landscape.png');
                                                                        } ?>" id="imagePreview2" alt="">
                                </div>
                            </a>
                            <span id="error_activity_image2" class="error text-danger"></span>

                        </div>
                    </div>
                </li>
                <li>
                    <div class="avatar-upload img-wrap">
                        <div class="avatar-edit">
                            <input class="img-input" type="file" data="" id="imageUpload3" name="activity_image3" accept=".png, .jpg, .jpeg" data-currentelm="3">

                            <label for="imageUpload3" class="action_btn">
                                <i class="fas fa-upload" title="Click to upload image"></i>
                            </label>
                        </div>
                        <div class="avatar-preview">
                            <a <?php if ($activityDetails->activity_image3 != '') { ?>data-fancybox="photo-gallery" <?php } ?> class="image1 glightbox" href="<?php if (!empty($activityDetails->activity_image3)) {
                                                                                                                                                        echo base_url(ACTIVITY_IMAGE . "/$activityDetails->activity_image3");
                                                                                                                                                    } else {
                                                                                                                                                        echo "javascript:void(0)";
                                                                                                                                                    }  ?>">
                                <div class="gallery_img_container">
                                    <img class="imgprw imgprw-3" style="width: 100%!important;height: 100%!important;" src="<?php if (!empty($activityDetails->activity_image3)) {
                                                                            echo base_url(ACTIVITY_IMAGE . "/$activityDetails->activity_image3");
                                                                        } else {
                                                                            echo base_url('assets/public/images/landscape.png');
                                                                        } ?>" id="imagePreview3" alt="">
                                </div>
                            </a>
                            <span id="error_activity_image3" class="error text-danger"></span>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="avatar-upload img-wrap">
                        <div class="avatar-edit">
                            <input class="img-input" type="file" data="images/1.jpeg" id="imageUpload4" name="activity_image4" accept=".png, .jpg, .jpeg" data-currentelm="4">

                            <label for="imageUpload4" class="action_btn">
                                <i class="fas fa-upload" title="Click to upload image"></i>
                            </label>
                        </div>
                        <div class="avatar-preview">
                            <a <?php if ($activityDetails->activity_image4 != '') { ?>data-fancybox="photo-gallery" <?php } ?> class="image1 glightbox" href="<?php if (!empty($activityDetails->activity_image4)) {
                                                                                                                                                        echo base_url(ACTIVITY_IMAGE . "/$activityDetails->activity_image4");
                                                                                                                                                    } else {
                                                                                                                                                        echo "javascript:void(0)";
                                                                                                                                                    }  ?>">
                                <div class="gallery_img_container">
                                    <img class="imgprw imgprw-4" style="width: 100%!important;height: 100%!important;" src="<?php if (!empty($activityDetails->activity_image4)) {
                                                                            echo base_url(ACTIVITY_IMAGE . "/$activityDetails->activity_image4");
                                                                        } else {
                                                                            echo base_url('assets/public/images/landscape.png');
                                                                        } ?>" id="imagePreview4" alt="">
                                </div>
                            </a>
                            <span id="error_activity_image4" class="error text-danger"></span>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="avatar-upload img-wrap">
                        <div class="avatar-edit">
                            <input class="img-input" type="file" data="images/1.jpeg" id="imageUpload5" name="activity_image5" accept=".png, .jpg, .jpeg" data-currentelm="5">

                            <label for="imageUpload5" class="action_btn">
                                <i class="fas fa-upload" title="Click to upload image"></i>
                            </label>
                        </div>
                        <div class="avatar-preview">
                            <a <?php if ($activityDetails->activity_image5 != '') { ?>data-fancybox="photo-gallery" <?php } ?> class="image1 glightbox" href="<?php if (!empty($activityDetails->activity_image5)) {
                                                                                                                                                        echo base_url(ACTIVITY_IMAGE . "/$activityDetails->activity_image5");
                                                                                                                                                    } else {
                                                                                                                                                        echo "javascript:void(0)";
                                                                                                                                                    }  ?>">
                                <div class="gallery_img_container">
                                    <img class="imgprw imgprw-5" style="width: 100%!important;height: 100%!important;" src="<?php if (!empty($activityDetails->activity_image5)) {
                                                                            echo base_url(ACTIVITY_IMAGE . "/$activityDetails->activity_image5");
                                                                        } else {
                                                                            echo base_url('assets/public/images/landscape.png');
                                                                        } ?>" id="imagePreview5" alt="">
                                </div>
                            </a>
                            <span id="error_activity_image5" class="error text-danger"></span>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- ./col -->
<div class="col-lg-6 col-md-12 col-12">
    <div class="history-card-view">
        <h2 class="history-card-title">Videos</h2>
        <div class="history-body-content video-grid-view custom_scrollbar">
            <?php if ($activityDetails->activity_video1 != '') { ?>
                <div class="video-card-view">
                    <div class="video-frame">
                        <a href="<?= base_url(ACTIVITY_VIDEO . '/' . $activityDetails->activity_video1) ?>"
                            class="video-upload-button video-wrapper glightbox" data-fancybox="video" data-sr="1">
                            <video class="Videomdl">
                                <source src="<?= base_url(ACTIVITY_VIDEO . '/' . $activityDetails->activity_video1) ?>">
                            </video>
                            <!-- Play Icon Overlay -->
                            <div class="play-icon">
                                <i class="fas fa-play-circle"></i>
                            </div>
                        </a>
                    </div>
                    <div class="video-action-btn">
                        <i class="fa fa-edit video-edit video-upload-button" data-sr="1" title="Edit Video"></i>
                        <i class="fa fa-trash video-delete"
                            video_name="activity_video1"
                            video_no="1"
                            video_orig_name="<?= $activityDetails->activity_video1 ?>"
                            title="Delete Video"></i>
                    </div>
                </div>
            <?php } else { ?>
                <div class="btn-toolbar">
                    <a href="javascript:void(0)"
                        title="Click to upload video"
                        class="btn btn-success video-upload-button"
                        data-sr="1">
                        <i class="fas fa-video"></i>
                        <span class="btn-text">Video Upload</span>
                    </a>
                </div>
            <?php } ?>

            <?php if ($activityDetails->activity_video2 != '') { ?>
                <div class="video-card-view">
                    <div class="video-frame">
                        <a href="<?= base_url(ACTIVITY_VIDEO . '/' . $activityDetails->activity_video2) ?>"
                            title="Click to upload video"
                            class="video-upload-button video-wrapper glightbox"
                            data-fancybox="video"
                            data-sr="2">
                            <video class="Videomdl">
                                <source src="<?= base_url(ACTIVITY_VIDEO . '/' . $activityDetails->activity_video2) ?>">
                            </video>
                            <!-- Play Icon Overlay -->
                            <div class="play-icon">
                                <i class="fas fa-play-circle"></i>
                            </div>
                        </a>
                    </div>
                    <div class="video-action-btn">
                        <i class="fa fa-edit video-edit video-upload-button" data-sr="2" title="Edit Video"></i>
                        <i class="fa fa-trash video-delete"
                            video_name="activity_video2"
                            video_no="2"
                            video_orig_name="<?= $activityDetails->activity_video2 ?>"
                            title="Delete Video"></i>
                    </div>
                </div>
            <?php } else { ?>
                <div class="btn-toolbar">
                    <a href="javascript:void(0)"
                        title="Click to upload video"
                        class="btn btn-primary video-upload-button"
                        data-sr="2">
                        <i class="fas fa-video"></i>
                        <span class="btn-text">Video Upload</span>
                    </a>
                </div>
            <?php } ?>

        </div>
    </div>
</div>
<!-- ./col -->
<div class="col-lg-6 col-md-12 col-12 d-none">
    <div class="history-card-view">
        <h2 class="history-card-title">Documents File</h2>
        <div class="history-body-content  custom_scrollbar">
            <ul class="doc-list">
                <li>
                    <a href="javascript:void(0);"><i class="fas fa-file-pdf doc-icon"></i>
                    <span class="doc-name">Document1.pdf</span></a>
                </li>
                <li><a href="javascript:void(0);">
                    <i class="fas fa-file-pdf doc-icon"></i>
                    <span class="doc-name">Report2025.pdf</span></a>
                </li>
                <li><a href="javascript:void(0);">
                    <i class="fas fa-file-pdf doc-icon"></i>
                    <span class="doc-name">Invoice.pdf</span></a>
                </li>
                <li><a href="javascript:void(0);">
                    <i class="fas fa-file-pdf doc-icon"></i>
                    <span class="doc-name">Presentation.pdf</span></a>
                </li>
                <li><a href="javascript:void(0);">
                    <i class="fas fa-file-pdf doc-icon"></i>
                    <span class="doc-name">Notes.pdf</span></a>
                </li>
            </ul>
        </div>
    </div>
</div>
</div>


<?php $j = 0;
if (isset($activityProgressHistory) && !empty($activityProgressHistory)) { ?>
<div class="history-card-view">
    <h2 class="history-card-title Observation_History">Observation History</h2>
    <div class="history-body-content obsvText">
        <ul class="p-0 list-item-data" id="remark-list">
            <?php foreach ($activityProgressHistory as $progress) {
                $j++;
                if ($j < 3) {
            ?>
                    <li class="full-width comment clearfix" id="comment-1">
                        <div class="comment-container clearfix">
                            <div class="comment-details">
                                <div class="posted-by clearfix">
                                    <p class="text-primary">
                                        <i class="fas fa-comment"></i>
                                        <?php if ($progress->message != '' && $progress->message != null) {
                                            $seprater = '';
                                            echo "User has " . $progress->message;
                                        }
                                        if ($progress->remark_message != '' && $progress->remark_message != null) {
                                            $seprater = "User has added comment ";
                                            if ($progress->message != '' && $progress->message != null) {
                                                $seprater = " and added comment";
                                            }
                                            echo $seprater . " - " . $progress->remark_message;
                                        } ?>
                                    </p>
                                    <div class="view-link">
                                        <?php if ($progress->remark_document != '') { ?>
                                            <a href="<?= base_url(OBSERVATION_DOCUMENT . "/$progress->remark_document") ?>" target="_blank"><i class="fas fa-paperclip"></i> <?= $progress->remark_document ?></a>
                                        <?php } ?>
                                    </div>

                                    <div class="user_info">
                                        <div class="user-data-item usermail">
                                            <i class="fas fa-user"></i>
                                            <span class="user-data-item-label"><?= $progress->user_full_name ?><small class="" title=""> (<?= $progress->user_designation ?>) </small></span>
                                        </div>
                                        <div class="user-data-item usermail">
                                            <i class="fas fa-landmark"></i>
                                            <span class="user-data-item-label"> <?= $progress->agency_name ?></span>
                                        </div>
                                        <div class="user-data-item usermail">
                                            <i class="fas fa-envelope"></i>
                                            <span class="user-data-item-label"> <?= $progress->user_email ?></span>
                                        </div>
                                        <div class="user-data-item timeago">
                                            <i class="fas fa-calendar-alt"></i>
                                            <span class="user-data-item-label">
                                                <?= date('d-m-Y', strtotime($progress->created_on)); ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </li>
            <?php }
            } ?>
        </ul>
        <div class="btn-toolbar mt-2">
            <a href="javascript:void(0);" class="btn btn-primary btn-raised">View All</a>
        </div>
    </div>
</div>

<?php } ?>

<div class="outer d-none">
<div class="row">
    <div class="col-lg-4">
        <!-- Images Section -->
        <!-- <div class="d-none">
            <div class="card Social">
                <div class="card-body bg-gray">
                    <div class="col-lg-12 row d-flex">
                        <div class="Images-Class">
                            <div class="text-left Image-Title">
                                <label for="Reference Id" class="form-label">Images</label>
                            </div>
                            <div class="row">
                                <ul class="thumb-Images_show list-inline text-center">
                                    <li class="list-inline-item">
                                        <div class="avatar-upload img-wrap">
                                            <div class="avatar-edit">
                                                <input class="img-input" type="file" data="" id="imageUpload1" name="activity_image1" accept=".png, .jpg, .jpeg" data-currentelm="1">

                                                <label for="imageUpload1" class="action_btn">
                                                    <i class="fas fa-upload" title="Click to upload image"></i>
                                                </label>

                                            </div>
                                            <div class="avatar-preview">
                                                <a <?php if ($activityDetails->activity_image1 != '') { ?>data-fancybox="photo-gallery" <?php } ?> class="image1" href="<?php if (!empty($activityDetails->activity_image1)) { echo base_url(ACTIVITY_IMAGE . "/$activityDetails->activity_image1");
                                                 } else {
                                                      echo "javascript:void(0)";
                                                       }  ?>">
                                                    <div class="gallery_img_container">
                                                        <img class="imgprw imgprw-1" src="<?php if (!empty($activityDetails->activity_image1)) {
                                                                echo base_url(ACTIVITY_IMAGE . "/$activityDetails->activity_image1");
                                                            } else {
                                                                echo base_url('assets/public/images/landscape.png');
                                                            } ?>" id="imagePreview" alt="">
                                                        <input type="hidden" id="old_activity_image1" value="<?php if (!empty($activityDetails->activity_image1)) {
                                                        echo @$activityDetails->activity_image1;
                                                        } ?> ?>">
                                                    </div>
                                                </a>
                                                <span id="error_activity_image1" class="error text-danger"></span>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-inline-item">
                                        <div class="avatar-upload img-wrap">
                                            <div class="avatar-edit">
                                                <input class="img-input" type="file" data="" id="imageUpload2" name="activity_image2" accept=".png, .jpg, .jpeg" data-currentelm="2">

                                                <label for="imageUpload2" class="action_btn">
                                                    <i class="fas fa-upload" title="Click to upload image"></i>
                                                </label>
                                            </div>
                                            <div class="avatar-preview">
                                                <a <?php if ($activityDetails->activity_image2 != '') { ?>data-fancybox="photo-gallery" <?php } ?> class="image1" href="<?php if (!empty($activityDetails->activity_image2)) { echo base_url(ACTIVITY_IMAGE . "/$activityDetails->activity_image2");
                                                 } else {
                                                    echo "javascript:void(0)";
                                                     }  ?>">
                                                    <div class="gallery_img_container">
                                                        <img class="imgprw imgprw-2" src="<?php if (!empty($activityDetails->activity_image2)) {
                                                                echo base_url(ACTIVITY_IMAGE . "/$activityDetails->activity_image2");
                                                            } else {
                                                                echo base_url('assets/public/images/landscape.png');
                                                            } ?>" id="imagePreview2" alt="">
                                                    </div>
                                                </a>
                                                <span id="error_activity_image2" class="error text-danger"></span>

                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-inline-item">
                                        <div class="avatar-upload img-wrap">
                                            <div class="avatar-edit">
                                                <input class="img-input" type="file" data="" id="imageUpload3" name="activity_image3" accept=".png, .jpg, .jpeg" data-currentelm="3">

                                                <label for="imageUpload3" class="action_btn">
                                                    <i class="fas fa-upload" title="Click to upload image"></i>
                                                </label>
                                            </div>
                                            <div class="avatar-preview">
                                                <a <?php if ($activityDetails->activity_image3 != '') { ?>data-fancybox="photo-gallery" <?php } ?> class="image1" href="<?php if (!empty($activityDetails->activity_image3)) {
                                                    echo base_url(ACTIVITY_IMAGE . "/$activityDetails->activity_image3");
                                                } else {
                                                    echo "javascript:void(0)";
                                                     }  ?>">
                                                    <div class="gallery_img_container">
                                                        <img class="imgprw imgprw-3" src="<?php if (!empty($activityDetails->activity_image3)) {
                                                            echo base_url(ACTIVITY_IMAGE . "/$activityDetails->activity_image3");
                                                        } else {
                                                            echo base_url('assets/public/images/landscape.png');
                                                        } ?>" id="imagePreview3" alt="">
                                                    </div>
                                                </a>
                                                <span id="error_activity_image3" class="error text-danger"></span>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-inline-item">
                                        <div class="avatar-upload img-wrap">
                                            <div class="avatar-edit">
                                                <input class="img-input" type="file" data="images/1.jpeg" id="imageUpload4" name="activity_image4" accept=".png, .jpg, .jpeg" data-currentelm="4">

                                                <label for="imageUpload4" class="action_btn">
                                                    <i class="fas fa-upload" title="Click to upload image"></i>
                                                </label>
                                            </div>
                                            <div class="avatar-preview">
                                                <a <?php if ($activityDetails->activity_image4 != '') { ?>data-fancybox="photo-gallery" <?php } ?> class="image1" href="<?php if (!empty($activityDetails->activity_image4)) {
                                                    echo base_url(ACTIVITY_IMAGE . "/$activityDetails->activity_image4");
                                                } else {
                                                     echo "javascript:void(0)";
                                                     }  ?>">
                                                    <div class="gallery_img_container">
                                                        <img class="imgprw imgprw-4" src="<?php if (!empty($activityDetails->activity_image4)) {
                                                            echo base_url(ACTIVITY_IMAGE . "/$activityDetails->activity_image4");
                                                        } else {
                                                            echo base_url('assets/public/images/landscape.png');
                                                        } ?>" id="imagePreview4" alt="">
                                                    </div>
                                                </a>
                                                <span id="error_activity_image4" class="error text-danger"></span>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-inline-item">
                                        <div class="avatar-upload img-wrap">
                                            <div class="avatar-edit">
                                                <input class="img-input" type="file" data="images/1.jpeg" id="imageUpload5" name="activity_image5" accept=".png, .jpg, .jpeg" data-currentelm="5">

                                                <label for="imageUpload5" class="action_btn">
                                                    <i class="fas fa-upload" title="Click to upload image"></i>
                                                </label>
                                            </div>
                                            <div class="avatar-preview">
                                                <a <?php if ($activityDetails->activity_image5 != '') { ?>data-fancybox="photo-gallery" <?php } ?> class="image1" href="<?php if (!empty($activityDetails->activity_image5)) {                                                                                          echo base_url(ACTIVITY_IMAGE . "/$activityDetails->activity_image5");
                                                } else {
                                                    echo "javascript:void(0)";
                                                    }  ?>">
                                                    <div class="gallery_img_container">
                                                        <img class="imgprw imgprw-5" src="<?php if (!empty($activityDetails->activity_image5)) {
                                                            echo base_url(ACTIVITY_IMAGE . "/$activityDetails->activity_image5");
                                                        } else {
                                                            echo base_url('assets/public/images/landscape.png');
                                                        } ?>" id="imagePreview5" alt="">
                                                    </div>
                                                </a>
                                                <span id="error_activity_image5" class="error text-danger"></span>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-4 d-none">
            <div class="card Social">
                <div class="card-body bg-gray videoCardBody">
                    <div class="">
                        <div class="">
                            <div class="Videos-Title">
                                <label for="Reference Id" class="form-label">Videos</label>
                            </div>
                            <div class="row videoWidth text-center">
                                <div class="col-md-6">

                                    <?php if ($activityDetails->activity_video1 != '') { ?>
                                        <a href="<?= base_url(ACTIVITY_VIDEO . '/' . $activityDetails->activity_video1) ?>" class="btn video-upload-button" data-fancybox="video" data-sr="1">
                                            <video class="Videomdl" style="width: 300px; height: 169px; background-color: #282828;">
                                                <source src="<?= base_url(ACTIVITY_VIDEO . '/' . $activityDetails->activity_video1) ?>">
                                            </video>

                                        </a>
                                        <i class="fa fa-edit video-edit video-upload-button" data-sr="1"></i>


                                        <i class="fa fa-trash video-delete" video_name="activity_video1" video_no="1" video_orig_name="<?= $activityDetails->activity_video1 ?>"></i>
                                      

                                    <?php } else { ?>
                                        <a href="javascript:void(0)" title="Click to upload video" class="btn video-upload-button" data-sr="1">
                                            <span></span>
                                        </a>
                                    <?php } ?>

                                </div>
                                <div class="col-md-6" title="Click to upload video">
                                    <?php if ($activityDetails->activity_video2 != '') { ?>
                                        <a title="Click to upload video" href="<?= base_url(ACTIVITY_VIDEO . '/' . $activityDetails->activity_video2) ?>" class="btn video-upload-button" data-fancybox="video" data-sr="2">
                                            <video class="Videomdl" style="width: 300px; height: 169px; background-color: #282828;">
                                                <source src="<?= base_url(ACTIVITY_VIDEO . '/' . $activityDetails->activity_video2) ?>">
                                            </video>
                                        </a>
                                        <i title="Click to upload video" class="fa fa-edit video-edit  video-upload-button" data-sr="2"></i>

                                        <i class="fa fa-trash video-delete" video_name="activity_video2" video_no="2" video_orig_name="<?= $activityDetails->activity_video2 ?>"></i>

                                    <?php } else { ?>
                                        <a href="javascript:void(0)" title="Click to upload video" class="btn video-upload-button" data-sr="2">
                                            <span></span>
                                        </a>
                                    <?php } ?>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div> -->
    </div>
</div>
</div>
<div class="btn-toolbar justify-content-end">
<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
<button class="btn btn-primary updateActivity red-tooltip" title="Click to Update Activity" name="activity_update_submit" id="activity_update_submitcheck" value="Update Activity"  >Update Activity</button>
</div>
</form>
</div>
<div class="modal fade" id="videomodel" tabindex="-1" aria-hidden="true"  data-backdrop="static" data-keyboard="false" style="z-index: 999999">
<form action="<?=base_url('Taskactivity/updateactivityvideo')?>" method="POST" onsubmit="return validateFormvideo()" enctype='multipart/form-data'>
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border:none;">
            <div class="modal-header bg-primary text-light p-2">
                <h5 class="text-light">Upload Video</h5>
                <button type="button" class="close text-light" data-dismiss="modal" style="color: white !important;">×</button>
            </div>
            <div class="modal-body">
                <p id="error_activity_video" class=" cal-md-12 error text-danger"></p>
                <input type="hidden" name="project_task_activity_id" value="<?= $activityDetails->project_task_activity_id ?>">

                <div id="file-input-video1-div" style="display: none;margin-top: -37px;">
                    <label class="File_Name_Upload"></label>
                    <input id="file-input-video1" name="file-input-video1" class="custom-file-input dropify" type="file" accept="video/*">
                    <span class="video_limit_msg">* Maximum video upload size is 20 MB.</span>
                    <span class="video_limit_msg"> &nbsp; Support video in mp4, mpeg, avi, mov, flv format only.</span>
                </div>

                <div id="file-input-video2-div" style="display: none;margin-top: -37px;">
                    <label class="File_Name_Upload"></label>
                    <input id="file-input-video2" name="file-input-video2" class="custom-file-input dropify" type="file" accept="video/*">
                    <span class="video_limit_msg">* Maximum video upload size is 20 MB.</span>
                    <span class="video_limit_msg"> &nbsp; Support video in mp4, mpeg, avi, mov, flv format only.</span>
                </div>
            </div>

            <div class="modal-footer overflow-auto justify-content-center">
                <img id="load_icon_video" src="<?= base_url('assets/public/loading_icon.gif'); ?>" class="menu-icon">
                <button type="button" class="btn btn-primary" name="activity_update_video" value="Save" id="update_video" style="height: 30px;"> Upload </button>
                <button class="btn btn-light" value="Close" data-dismiss="modal" style="padding: 5px;background: white;color: #ff9f00 !important;border: 1px solid #ff9f00 !important;"> Cancel </button>
            </div>
        </div>
    </div>
</form>
</div>

<script>
$(document).on('click', '.video-upload-button', function() {
sourceData = '';
$('#videomodel').modal('show');
var activityID = $('#updatePhysicalProgressOfactivity').val();
$('#updateActivityVideoModel').val(activityID);
$('#file-input-video1').val('');
$('#file-input-video2').val('');
$('#error_activity_video').html('');
if ($('#video').html() && $(this).attr('data-sr') == sr) {
    $('#video-info').css('display', 'none');
    $('#video').css('display', 'block');
} else {
    $('#video-info').css('display', 'block');
    $('#video').html('');
    $('#video').css('display', 'none');
}
sr = $(this).attr('data-sr');
if (sr == 1) {
    $('#file-input-video1-div').css('display', 'block');
    $('#file-input-video2-div').css('display', 'none');
} else {
    $('#file-input-video2-div').css('display', 'block');
    $('#file-input-video1-div').css('display', 'none');
}

currentActiveVideoBtn = $(this);

console.log(sr);
});
$(document).on('blur', '#activity_progress', function() {
var progrssValue = $(this).val();
if (progrssValue == 100) {
    $('#finalCompletionDate').show();
} else {
    $('#finalCompletionDate').hide();
}
})

function validateForm() {
    var valid = true;
    var task_start_date = '<?= date('d-m-Y', strtotime($task->task_start_date)) ?>';
    var task_start_date1 = task_start_date.split('-');
    var task_start_date_timestamp = new Date(task_start_date1[2], parseInt(task_start_date1[1], 10) - 1, task_start_date1[0]).getTime();

    var task_end_date = '<?= date('d-m-Y', strtotime($task->task_end_date)) ?>';
    var task_end_date1 = task_end_date.split('-');
    var task_end_date_timestamp = new Date(task_end_date1[2], parseInt(task_end_date1[1], 10) - 1, task_end_date1[0]).getTime();

    var activity_start_date = $('#activity_start_date').val();
    var activity_start_date1 = activity_start_date.split('-');
    var activity_start_date_timestamp = new Date(activity_start_date1[2], parseInt(activity_start_date1[1], 10) - 1, activity_start_date1[0]).getTime();

    var activity_end_date = $('#activity_end_date').val();
    var activity_end_date1 = activity_end_date.split('-');
    var activity_end_date_timestamp = new Date(activity_end_date1[2], parseInt(activity_end_date1[1], 10) - 1, activity_end_date1[0]).getTime();


    var activity_title = $('#activity_title').val();
    var activity_progress = $('#activity_progress').val();
    var remark_document = $('#remark_document').val();
    var remark_message = $('#remark_message').val();
    var remark_document = $('input[name=remark_document]').val();
    var extcat_remark_document = remark_document.split('.').pop();

    //var old_activity_image1 = $('#old_activity_image1').val();
    var activity_image1 = $('input[name=activity_image1]').val();
    var extcat_activity_image1 = activity_image1.split('.').pop();

    var activity_image2 = $('input[name=activity_image2]').val();
    var extcat_activity_image2 = activity_image2.split('.').pop();

    var activity_image3 = $('input[name=activity_image3]').val();
    var extcat_activity_image3 = activity_image3.split('.').pop();

    var activity_image4 = $('input[name=activity_image4]').val();
    var extcat_activity_image4 = activity_image4.split('.').pop();

    var activity_image5 = $('input[name=activity_image5]').val();
    var extcat_activity_image5 = activity_image5.split('.').pop();


    if (activity_title == '') {
        $('#error_activity_title').html('Please enter activity name');
        $('html,body').animate({
            scrollTop: $("#activity_title").offset().top - 190
        }, 'slow');
        console.log('1')
        valid = false;
        // return false;
    } else {
        $('#error_activity_title').html('');
    }
    var unit_of_measurement = $('#unit_of_measurement').val();

    if (unit_of_measurement == '') {
        $('#error_unit_of_measurement').html('Please enter unit of measurement');
        $('html,body').animate({
            scrollTop: $("#error_unit_of_measurement").offset().top - 190
        }, 'slow');
        console.log('1')
        valid = false;
    } else {
        $('#error_unit_of_measurement').html('');
    }

    var target_value = $('#target_value').val();
    if (target_value == '' || target_value==0) {
        $('#error_target_value').html('Please enter target value');
        
        valid = false;
        // return false;
    } else {
        $('#error_activity_title').html('');
    }





    if (activity_progress != '' && activity_progress > 100) {
        $('#error_activity_progress').html('You can not enter progress greater than 100%');
        $('html,body').animate({
            scrollTop: $("#activity_progress").offset().top - 190
        }, 'slow');
        
        valid = false;
        // return false;
    } else {
        $('#error_activity_progress').html('');
    }

    var lastUpdatedProgress = $('#activity_progress').attr('data-lastprogress');

    var actual_start_date = $('#actual_start_date').val();
    if ((lastUpdatedProgress == 0 && activity_progress > 0) || activity_progress > 0) {
        if (actual_start_date == '') {
            $("#error_actual_start_date").text('Please select Actual Activity Start Date from Calendar');
            console.log('3')
            valid = false;
            // return false;
        } else {
            $("#error_actual_start_date").text('');
        }
    }

    var activity_completed_on = $('#activity_completed_on').val();
    if (activity_progress == 100) {
        if (activity_completed_on == '') {
            $("#error_activity_completed_on").text('Please select Actual Activity Completion Date from Calendar');
            console.log('4')
            valid = false;
            // return false;
        } else {
            $("#error_activity_completed_on").text('');
        }
    }

    var cost_allocated = parseFloat($('#cost_allocated').val());
    var allowCostAllocated = parseFloat($('#allowCostAllocated').val());
    if (cost_allocated > 0 && cost_allocated > allowCostAllocated) {
        $('#error_cost_allocated').html('Approved Fund should be less than equal to Suvidha Centre budgeted Cost ');
        $('html,body').animate({
            scrollTop: $("#activity_title").offset().top - 190
        }, 'slow');
        console.log('5')
        valid = false;
        // return false;
    } else {
        $('#error_cost_allocated').html('');
    }

    if (activity_start_date != '' && activity_end_date != '') {
        //alert('test1');
        if ((activity_start_date_timestamp < task_start_date_timestamp) || (activity_end_date_timestamp > task_end_date_timestamp)) {
            //alert('test');
            $('#error_activity_start_date').show();
            $('#error_activity_start_date').html('Please enter date between ' + task_start_date + ' and ' + task_end_date);
            $('html,body').animate({
                scrollTop: $("#error_activity_start_date").offset().top - 190
            }, 'slow');
            console.log('6')
            valid = false;
            // return false;
        } else {
            $('#error_activity_start_date').html('');
        }

    }

    if (activity_image1 != '') {
        var image_size = parseFloat($("#imageUpload1")[0].files[0].size / 1024).toFixed(2);
        if (image_size > 20480) {
            $('#error_activity_image1').html('Please attach document below 20 MB');
            console.log('7')
            valid = false;
            // return false;
        } else {
            $('#error_activity_image1').html('');
        }

        if ($.inArray(extcat_activity_image1, ['png', 'PNG', 'jpg', 'JPG', 'jpeg', 'JPEG']) == -1) {
            $('#error_activity_image1').html('Please attach document in png, jpg, jpeg format only');
            console.log('8')
            valid = false;
            // return false;
        } else {
            $('#error_activity_image1').html('');
        }

    }

    if (activity_image2 != '') {
        var image_size = parseFloat($("#imageUpload2")[0].files[0].size / 1024).toFixed(2);
        if (image_size > 20480) {
            $('#error_activity_image2').html('Please attach document below 20 MB');
            console.log('9')
             valid = false;
            // return false;
        } else {
            $('#error_activity_image2').html('');
        }

        if ($.inArray(extcat_activity_image2, ['png', 'PNG', 'jpg', 'JPG', 'jpeg', 'JPEG']) == -1) {
            $('#error_activity_image2').html('Please attach document in png, jpg, jpeg format only');
            console.log('10')
            return false;
        } else {
            $('#error_activity_image2').html('');
        }

    }

    if (activity_image3 != '') {
        var image_size = parseFloat($("#imageUpload3")[0].files[0].size / 1024).toFixed(2);
        if (image_size > 20480) {
            $('#error_activity_image3').html('Please attach document below 20 MB');
            console.log('11')
            return false;
        } else {
            $('#error_activity_image3').html('');
        }

        if ($.inArray(extcat_activity_image3, ['png', 'PNG', 'jpg', 'JPG', 'jpeg', 'JPEG']) == -1) {
            $('#error_activity_image3').html('Please attach document in png, jpg, jpeg format only');
            console.log('12')
            return false;
        } else {
            $('#error_activity_image3').html('');
        }

    }

    if (activity_image4 != '') {
        var image_size = parseFloat($("#imageUpload4")[0].files[0].size / 1024).toFixed(2);
        if (image_size > 20480) {
            $('#error_activity_image4').html('Please attach document below 20 MB');
            console.log('13')
             valid = false;
            // return false;
        } else {
            $('#error_activity_image4').html('');
        }

        if ($.inArray(extcat_activity_image4, ['png', 'PNG', 'jpg', 'JPG', 'jpeg', 'JPEG']) == -1) {
            $('#error_activity_image4').html('Please attach document in png, jpg, jpeg format only');
            console.log('14')
             valid = false;
            // return false;
        } else {
            $('#error_activity_image4').html('');
        }

    }

    if (activity_image5 != '') {
        var image_size = parseFloat($("#imageUpload5")[0].files[0].size / 1024).toFixed(2);
        if (image_size > 20480) {
            $('#error_activity_image5').html('Please attach document below 20 MB');
            console.log('15')
             valid = false;
            // return false;
        } else {
            $('#error_activity_image5').html('');
        }

        if ($.inArray(extcat_activity_image5, ['png', 'PNG', 'jpg', 'JPG', 'jpeg', 'JPEG']) == -1) {
            $('#error_activity_image5').html('Please attach document in png, jpg, jpeg format only');
            console.log('16')
             valid = false;
            // return false;
        } else {
            $('#error_activity_image5').html('');
        }

    }

    if (remark_document != '' && remark_message == '') {

        $('#error_remark_message').html('Please enter remarks');
        $('html,body').animate({
            scrollTop: $("#remark_message").offset().top - 190
        }, 'slow');
        console.log('17')
         valid = false;
        // return false;
    } else {
        $('#error_remark_message').html('');
    }

    if (remark_document != '') {
        var image_size = parseFloat($("#remark_document")[0].files[0].size / 1024).toFixed(2);
        if (image_size > 20480) {
            $('#error_remark_document').html('Please attach document below 20 MB');
            console.log('18')
             valid = false;
            // return false;
        } else {
            $('#error_remark_document').html('');
        }
        if ($.inArray(extcat_remark_document, ['pdf', 'png', 'PNG', 'jpg', 'JPG', 'jpeg', 'JPEG', 'doc', 'DOC', 'docx', 'DOCX', 'xlsx', 'XLSX', 'xls', 'XLS']) == -1) {
            $('#error_remark_document').html('Please attach document in  jpeg, png, pdf, docx and xlsx format only');
            console.log('19')
             valid = false;
            // return false;
        } else {
            $('#error_remark_document').html('');
        }
    }
    return valid;
}

$("#update_video").show();
$("#load_icon_video").hide();

$("#update_video").click(function() {
    if ($("#file-input-video1")[0].files.length == 0 && $("#file-input-video2")[0].files.length == 0) {
        $('#error_activity_video').html('Please attach a video');
        console.log('20')
        
        return false;
    } else {
        $('#error_activity_video').html('');
    }
    if ($("#file-input-video1")[0].files.length != 0) {
        var extcat_activity_video1 = $("#file-input-video1")[0].files[0].type;
        if ($.inArray(extcat_activity_video1, ['video/ogg', 'video/ogv', 'video/avi', 'video/mpeg', 'video/mov', 'video/wmv', 'video/flv', 'video/mp4', 'video/mp3']) == -1) {
            $('#error_activity_video').html('Video format not supported. Please upload video in mp4, mpeg, avi, mov, flv format only.');
            console.log('21')
            return false;
        } else {
            $('#error_activity_video').html('');
        }
        var video_size1 = parseFloat($("#file-input-video1")[0].files[0].size / 1024).toFixed(2);
        if (video_size1 > 20480) {
            $('#error_activity_video').html('Please upload video having size less than 20 MB');
            // $("#file-input-video1").val('') ;
            console.log('22')
            return false;
        } else {
            $('#error_activity_video').html('');
        }
    }
    if ($("#file-input-video2")[0].files.length != 0) {
        var extcat_activity_video2 = $("#file-input-video2")[0].files[0].type;
        if ($.inArray(extcat_activity_video2, ['video/ogg', 'video/ogv', 'video/avi', 'video/mpeg', 'video/mov', 'video/wmv', 'video/flv', 'video/mp4', 'video/mp3']) == -1) {
            $('#error_activity_video').html('Please attach video in ogg, ogv, avi, mpeg, mov, wmv,flv, mp4, mp3 format only');
            // $("#file-input-video2").val('');
            console.log('23')
            return false;
        } else {
            $('#error_activity_video').html('');
        }
        var video_size2 = parseFloat($("#file-input-video2")[0].files[0].size / 1024).toFixed(2);
        if (video_size2 > 20480) {
            $('#error_activity_video').html('Please attach video below 20 MB');
            // $("#file-input-video2").val('') ;
            console.log('24')
            return false;
        } else {
            $('#error_activity_video').html('');
        }
    }
    var form_data = new FormData();
    if ($("#file-input-video1")[0].files.length != 0) {
        form_data.append('file-input-video1', $('#file-input-video1')[0].files[0]);
    }
    if ($("#file-input-video2")[0].files.length != 0) {
        form_data.append('file-input-video2', $('#file-input-video2')[0].files[0]);
    }
    form_data.append('project_task_activity_id', '<?= $activityDetails->project_task_activity_id ?>');
    form_data.append('activity_update_video', $("#update_video").val());
    console.log(form_data);
    loader(1);
    $("#update_video").hide();
    $("#load_icon_video").show();
    $.ajax({
        url: '<?= base_url("taskactivity/updateactivityvideo"); ?>',
        dataType: 'text',
        mimeType: "multipart/form-data",
        cache: false,
        contentType: false,
        processData: false,
        data: form_data,
        type: 'POST',
        success: function(output) {
            var res = JSON.parse(output);
            loader(0);
            if (res.status == 1) {
                swal({
                    title: res.message,
                    html: '',
                    type: 'success'
                }).then((result) => {
                    if (result.value) {
                         $('#videomodel').modal('toggle');
                    }
                })
            } else {
                swal({
                    title: res.message,
                    html: '',
                    type: 'warning'
                }).then((result) => {
                    if (result.value) {
                        $("#load_icon_video").hide();
                        $("#update_video").show();
                    }
                })
            }
        }
    });
});

$(document).off('click', '#activity_update_submitcheck').on('click','#activity_update_submitcheck',function(e){
    e.preventDefault();
    var $btn = $(this);

    if ($btn.prop('disabled')) {
        return false;
    }
    var is_valid = validateForm();
    if(!is_valid){
        return false
    }else{
        $('#activity_update_submitcheck').prop('disabled', true);
        var formElem = $('#editActivityModal').find('form')[0];
        var formData = new FormData(formElem);
        formData.append('activity_update_submit','submit')
        $.ajax({
        url: '<?= base_url('Taskactivity/updateactivity') ?>',
        dataType: 'text',
        mimeType: "multipart/form-data",
        cache: false,
        contentType: false,
        processData: false,
        data: formData,
        type: 'POST',
        success: function(output) {
            var res = JSON.parse(output);
            loader(0);
            if (res.status == 1) {
                swal({
                    title: res.message,
                    html: '',
                    type: 'success'
                }).then((result) => {
                    if (result.value) {
                        $('#editActivityModal').modal('toggle');
                        setTimeout(function () {
                            var $activeItem = $('.product-list li.active');

                            var thiscollaps = $activeItem.find('a').attr('href')

                            if($(thiscollaps).length && $(thiscollaps).find('li').length){

                                $(thiscollaps).find('li.li.active').trigger('click');

                            }else{
                                 $activeItem.find('a').trigger('click');
                            }

                            // if ($activeItem.length) {
                            //     $activeItem.find('a').trigger('click');
                            // } else {
                            //     console.warn('No active item found in .product-list');
                            // }
                            
                        }, 300);
                       
                    }
                })
            } else {
                swal({
                    title: res.message,
                    html: '',
                    type: 'warning'
                })
            }
        }
    });
        
    }
})

</script>