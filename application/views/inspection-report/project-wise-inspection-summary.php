<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Projct Inspection Module</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/newDash.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/dashboard-new.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/project.css'); ?>" />
    <!-- DataTables CSS -->
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>
    <link href="<?= base_url('new_assets/css/ion.rangeSlider.min.css'); ?>" rel="stylesheet" />
</head>

<body>
    <?php $this->load->view('common/dashheader'); ?>
    <main>
        <div class="page-header-view py-2 mb-3">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2>Action Taken Add</h2>
                    <div class="btn-toolbar">

                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="main-body-content mb-3">
                <div class="card shadow rounded-4 border-none">
                    <div class="card-body zoom-content p-1 monitoring-list-view">
                        <?php if (!empty($this->session->flashdata('message'))) { ?>
                            <div class="alert alert-primary alert-dismissable" role="alert">
                                <?php echo $this->session->flashdata('message');
                                unset($_SESSION['message']); ?>
                            </div>
                        <?php  } ?>

    <?php
    $projectDetailsData = $projectData;
    $agreementEndDate = !empty($proDetails->agreement_completion_date)
        ? date('d-m-Y', strtotime($proDetails->agreement_completion_date))
        : '';

    // Planned End Date
    $plannedRawDate = (!empty($currentProjectData) &&  !empty($currentProjectData[0]['project_completion_date']) && $currentProjectData[0]['project_completion_date'] != '01-01-1970')
        ? $currentProjectData[0]['project_completion_date']
        : '';

    $plannedEndDate = !empty($plannedRawDate)
        ? date('d-m-Y', strtotime($plannedRawDate))
        : '';


    // Expected End Date
    $expectedRawDate = (!empty($currentProjectData) && !empty($currentProjectData[0]['expectedEndDateValue']) && $currentProjectData[0]['expectedEndDateValue'] != '01-01-1970')
        ? $currentProjectData[0]['expectedEndDateValue']
        : '';


    $expectedEndDate = !empty($expectedRawDate)
        ? date('d-m-Y', strtotime($expectedRawDate))
        : '';


    $actualNum   = (!empty($actualProgressText)) ? (float)$actualProgressText : 0;
    $requiredNum = (!empty($expectedProgressText)) ? (float)$expectedProgressText : 0;

    $actualVal = ($actualNum > 0) ? number_format($actualNum, 2) . '%' : '0';
    $requiredVal = ($requiredNum > 0) ? number_format($requiredNum, 2) . '%' : '0';


    $actualClass = getDelayClass($actualNum, $requiredNum);



    $Project7daysbefore = getProject7DaysBeforeData($projectDetailsData->project_id);
    $oldProgress  = isset($Project7daysbefore->physical_progress)
        ? (float)$Project7daysbefore->physical_progress
        : 0;

    $oldRequired  = isset($Project7daysbefore->requiredPhysicalPercentage)
        ? (float)$Project7daysbefore->requiredPhysicalPercentage
        : 0;


    $progressDiff = (float)$actualNum - $oldProgress;
    $requiredDiff = (float)$requiredNum - $oldRequired;


    if ($progressDiff >= 0 && $requiredDiff > 0 && $actualNum != 100) {
        if ($requiredDiff < $progressDiff) {
            $progress7daysbeforeStyle = 'bg-green text-white';
        } elseif ($requiredDiff > $progressDiff) {
            $progress7daysbeforeStyle = 'bg-red text-white';
        } else {
            $progress7daysbeforeStyle = 'aa';
        }
    } else {
        $progress7daysbeforeStyle = 'bb';
    }


    $progressDiff = ($progressDiff > 0) ? number_format($progressDiff, 2) . '%' : '0';
    $requiredDiff = ($requiredDiff > 0) ? number_format($requiredDiff, 2) . '%' : '0';

    ?>

    <div class="main-content custom_scrollbar" id="printProjectReview">
        <h2 class="sticky-top header-title"><?= $projectData->project_title; ?></h2>
        <div class="main-body-review project-inspection-review-wrap">
            <div class="container-fluid">
                 <div class="text-right mb-2">
                    <button type="button"
                            class="btn btn-sm btn-primary"
                            onclick="printProjectReview()">
                        <i class="fa fa-print"></i> Print
                    </button>
                </div>
                <!-- New Structure Start Here -->
                <div class="grid-wrapper-row ">
                    <div class="grid-wrapper-container">

                        <div class="completion-card phyysical-progress-column">
                            <h3 class="completion-header">Physical Progress</h3>
                            <div class="review-stats-toolbar">
                                <div class="stats-main-card">
                                    <p class="progress-heading">Actual Progress</p>

                                    <div class="stats-grid">
                                        <div class="stats-card <?= $actualClass; ?>">
                                            <span class="count-stats"><?= $actualVal; ?></span>
                                            <span class="label-stats">Actual</span>
                                        </div>

                                        <div class="stats-card">
                                            <span class="count-stats"><?= $requiredVal; ?></span>
                                            <span class="label-stats">Expected</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="stats-main-card">
                                    <p class="progress-heading">Progress in last 7 days</p>

                                    <div class="stats-grid" id="TaskActivityUnitTarget" data-title_label="Major Task & Activity" data-projectid="<?= $projectDetailsData->project_id ?>">
                                        <div class="stats-card <?= $progress7daysbeforeStyle; ?>">
                                            <span class="count-stats"><?= $progressDiff; ?></span>
                                            <span class="label-stats">Actual</span>
                                        </div>

                                        <div class="stats-card">
                                            <span class="count-stats"><?= $requiredDiff; ?></span>
                                            <span class="label-stats">Expected</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="completion-card completion-day-column">
                            <div class="completion-header">
                                Completion Date / Days
                            </div>

                            <div class="completion-grid">

                                <!-- Agreement -->
                                <?php
                                $agreementDateClass = '';
                                if (empty($agreementEndDate)) {
                                    $agreementDateClass = ' completion-warning ';
                                }
                                $agreementDays = getDaysBetween2Dates(date('Y-m-d'), $agreementEndDate);
                                if ($agreementDays == 0) {
                                    $agreementDaysText = 'Not Available';
                                } else {
                                    $agreementDaysText = $agreementDays . ' Days';
                                }
                                ?>
                                <div class="completion-tile <?= $agreementDateClass; ?> d-none">
                                    <div class="completion-days">
                                        <?= $agreementDaysText; ?>
                                    </div>
                                    <div class="completion-date">
                                        <?= $agreementEndDate; ?>
                                    </div>
                                    <div class="completion-label">
                                        As Per <br />Agreement
                                    </div>
                                </div>

                                <!-- Planned -->
                                <div class="completion-tile">
                                    <div class="completion-days">
                                        <?= getDaysBetween2Dates(date('Y-m-d'), $plannedEndDate); ?> Days
                                    </div>
                                    <div class="completion-date">
                                        <?= $plannedEndDate; ?>
                                    </div>
                                    <div class="completion-label">
                                        Planned <br />(Project Plan)
                                    </div>
                                </div>

                                <!-- Expected -->
                                <?php
                                $expectedEndDateClass = '';
                                if (!empty($plannedEndDate) && !empty($expectedEndDate)) {
                                    if ($plannedEndDate > $expectedEndDate) {
                                        $expectedEndDateClass = ' bg-red text-white ';
                                    }
                                    if ($plannedEndDate == $expectedEndDate) {
                                        $expectedEndDateClass = ' bg-green text-white ';
                                    }
                                }
                                ?>

                                <div class="completion-tile <?= $expectedEndDateClass; ?>">
                                    <div class="completion-days">
                                        <?= getDaysBetween2Dates(date('Y-m-d'), $expectedEndDate); ?> Days
                                    </div>
                                    <div class="completion-date">
                                        <?= $expectedEndDate ?>
                                    </div>
                                    <div class="completion-label">
                                        Expected <br />(Current Progress)
                                    </div>
                                </div>

                            </div>
                        </div>

                        <?php //if ($scn_release_count > 0) { 
                        ?>
                        <div class="stats-main-wrapper showCauseNoticeFullScreen ">
                            <h3 class="review-stats-title">Show Cause Notice</h3>
                            <div class="review-stats-toolbar column-three">
                                <div class="stats-card ">
                                    <span class="count-stats"><?= $scn_release_count ?></span>
                                    <span class="label-stats">Released</span>
                                </div>
                                <?php $classResponsPending =  ($scn_response_count > 0) ? 'link-view pending-blink stats-pending-card' : '' ?>
                                <div class="stats-card <?= $classResponsPending ?>">
                                    <span class="count-stats"><?= $scn_response_count ?></span>
                                    <span class="label-stats">Response Pending</span>
                                </div>

                                <div class="stats-card">
                                    <span class="count-stats"><?= $scn_close_status_count ?></span>
                                    <span class="label-stats"> SCN Closed</span>
                                </div>
                            </div>
                        </div>
                        <?php //} 
                        ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-12 mb-3">
                        <div class="stats-main-wrapper inspection__fundsummary__cards h-100">
                            <?php
                            if ($inspectionSummaryData->alloted > 0) {  ?>
                                <h3 class="review-stats-title text-left">Inspection Action Taken</h3>
                                <div class="review-stats-toolbar allotmentinspectionATRDiv InspectionAllotmentAtrFullScreen grid-column-7">

                                    <div class="stats-card">
                                        <span class="count-stats"><?= $inspectionSummaryData->alloted; ?></span>
                                        <span class="label-stats">No. of Allotment</span>
                                    </div>

                                    <div class="stats-card">
                                        <span class="count-stats"><?= $inspectionSummaryData->ins_completed; ?></span>
                                        <span class="label-stats">Inspection Completed</span>
                                    </div>

                                    <?php $classInspectionPending = ($inspectionSummaryData->ins_pending > 0) ? 'link-view pending-blink stats-pending-card' : ''; ?>

                                    <div class="stats-card <?= $classInspectionPending; ?>">
                                        <span class="count-stats"><?= $inspectionSummaryData->ins_pending; ?></span>
                                        <span class="label-stats">Inspection Pending</span>
                                    </div>

                                    <div class="stats-card">
                                        <span class="count-stats"><?= $inspectionSummaryData->action_completed; ?></span>
                                        <span class="label-stats">Action Taken Completed</span>
                                    </div>

                                    <?php $classActionTakenPending = ($inspectionSummaryData->action_pending > 0) ? 'link-view pending-blink stats-pending-card' : ''; ?>

                                    <div class="stats-card <?= $classActionTakenPending; ?>">
                                        <span class="count-stats"><?= $inspectionSummaryData->action_pending; ?></span>
                                        <span class="label-stats">Action Taken Pending</span>
                                    </div>


                                    <!-- <div class="stats-card">
                                        <span class="count-stats"></?= $inspectionSummaryData->atr_closer_completed; ?></span>
                                        <span class="label-stats">ATR Closer Completed</span>
                                    </div> -->

                                    <?php $classATRCloserPending = ($inspectionSummaryData->atr_closer_pending > 0) ? 'link-view pending-blink stats-pending-card' : ''; ?>

                                    <!-- <div class="stats-card </?= $classATRCloserPending; ?>">
                                        <span class="count-stats"></?= $inspectionSummaryData->atr_closer_pending; ?></span>
                                        <span class="label-stats">ATR Closer Pending</span>
                                    </div> -->

                                    <div class="stats-card">
                                        <span class="count-stats"><?= $inspectionSummaryData->approved_completed; ?></span>
                                        <span class="label-stats">Approval Completed</span>
                                    </div>

                                    <?php $classActionTakenApprovalPending = ($inspectionSummaryData->approved_pending > 0) ? 'link-view pending-blink stats-pending-card' : ''; ?>

                                    <div class="stats-card <?= $classActionTakenApprovalPending; ?>">
                                        <span class="count-stats"><?= $inspectionSummaryData->approved_pending; ?></span>
                                        <span class="label-stats">Approval Pending</span>
                                    </div>
                                </div>
                            <?php } ?>

                        </div>
                    </div>
                </div>

                <!-- #===========Show Cause Notice & Response List LIST------------------- -->
                <div class="col-lg-12 col-sm-12">
                    <div class="zoom-section" id="showCauseNoticeZoomSection">
                        <div class="card simastha-card-light">
                            <div class="card-header">
                                <h2 class="card-title"><i class="fas fa-clipboard-list"></i>Show Cause Notice & Response List</h2>
                                <button class="zoom-toggle" id="showCauseNoticeZoomBtn">
                                    <i class="fa fa-expand" id="showCauseNoticeZoomIcon"></i>
                                </button>
                            </div>
                            <div class="card-body zoom-content grid-view-li">
                                <div class="table-responsive scroll-bar-table mobile-table-view">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                               
                                                <th>SCN Category</th>
                                                <th>Inspection Date</th>
                                                <th>SCN Release Date</th>
                                                <th>Subject</th>
                                                <th>SCN Remark</th>
                                                <th>SCN Document</th>
                                                <th>SCN Response Date</th>
                                                <th>SCN Response Document</th>
                                                <th>SCN Response Remark</th>
                                                <th>SCN Response By</th>
                                                <th>Response Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $s_no = 1;
                                            if (!empty($showCauseNotice)) {
                                                $showCauseNotice = (object)$showCauseNotice;
                                                foreach ($showCauseNotice as $row) { ?>
                                                    <tr>
                                                       
                                                        <td data-title="SCN Category">
                                                            <?= htmlspecialchars($row->scn_category); ?>
                                                            <?php if ($row->scn_category_id == 1 && !empty($row->inspection_user_details)) { ?>
                                                                <br> (<?= htmlspecialchars($row->inspection_user_details); ?>)
                                                            <?php } ?>
                                                        </td>

                                                        <td data-title="Inspection Date">
                                                            <span class="date-td"> <?= !empty($row->allotment_start_date) ? date('d-m-Y', strtotime($row->allotment_start_date)) : '' ?>
                                                                -
                                                                <?= !empty($row->allotment_end_date) ? date('d-m-Y', strtotime($row->allotment_end_date)) : '' ?>
                                                            </span>
                                                        </td>

                                                        <td data-title="SCN Release Date">
                                                            <span class="date-td"> <?= !empty($row->scn_release_date) ? date('d-m-Y', strtotime($row->scn_release_date)) : '' ?>
                                                            </span>
                                                        </td>

                                                        <td data-title="Subject">
                                                            <?= htmlspecialchars($row->subject); ?>
                                                        </td>

                                                        <td data-title="SCN Remark">
                                                            <?= htmlspecialchars($row->scn_remark); ?>
                                                        </td>

                                                        <td data-title="SCN Document">
                                                            <?php if (!empty($row->scn_document)) { ?>
                                                                <a href="<?= base_url('uploads/inspection_document/' . $row->scn_document); ?>" target="_blank">
                                                                    <i class="fa fa-file-word-o" aria-hidden="true"></i>
                                                                </a>
                                                            <?php } ?>
                                                        </td>

                                                        <td data-title="SCN Response Date">
                                                            <span class="date-td"> <?= !empty($row->scn_response_date) ? date('d-m-Y', strtotime($row->scn_response_date)) : '' ?>
                                                            </span>
                                                        </td>

                                                        <td data-title="SCN Response Document">
                                                            <?php if (!empty($row->scn_response_document)) { ?>
                                                                <a href="<?= base_url('uploads/inspection_document/' . $row->scn_response_document); ?>" target="_blank">
                                                                    <i class="fa fa-file-word-o" aria-hidden="true"></i>
                                                                </a>
                                                            <?php } ?>
                                                        </td>

                                                        <td data-title="SCN Response Remark">
                                                            <?= !empty($row->scn_response_remark) ? htmlspecialchars($row->scn_response_remark) : ''; ?>
                                                        </td>

                                                        <td data-title="SCN Response By">
                                                            <?= !empty($row->scn_response_user_details) ? htmlspecialchars($row->scn_response_user_details) : ''; ?>
                                                        </td>

                                                        <td data-title="Response Status">
                                                            <?= ($row->scn_response_status == 1)
                                                                ? '<span class="badge bg-success">Completed</span>'
                                                                : '<span class="badge bg-warning text-dark">Pending</span>'; ?>
                                                        </td>
                                                    </tr>

                                                <?php
                                                }
                                            } else { ?>
                                                <tr>
                                                    <td colspan="13" class="text-center"> No Record Found</td>
                                                </tr>

                                            <?php }
                                            ?>
                                        </tbody>

                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-12">

               <?php if (!empty($InspectionAllotmentactionTaken)) {
    $allotmentCount = 1; // Allotment ke serial number ke liye counter

    foreach ($InspectionAllotmentactionTaken as $row) { ?>

        <?php $InsPectionReportDetailsdata = get_inspection_report_details($row->inspection_summary_id); ?>

        <!-- ALLOTMENT DATE SECTION WITH SERIAL NUMBER -->
        <div class="inspection-project-details">
            <div class="insp-work-desc">
                <h2 class="work-name work-date" style="font-size: 1.15rem; font-weight: bold;">
                    <span class="work-label">
                        <b class="mr-1"><?= $allotmentCount; ?>.</b> 
                        <i class="fa fa-calendar mr-2"></i> Inspection Allotment Date:
                    </span>
                    <?= $InsPectionReportDetailsdata['AllotmentProjectDetailsData']->start_date ?? ''; ?>
                </h2>
            </div>
        </div>

        <?php
        if (!empty($InsPectionReportDetailsdata['reports'])) { 
            $inspectionCount = 1;

            foreach ($InsPectionReportDetailsdata['reports'] as $reportItem) {
                if ($reportItem['report']->inspection_status == 1) { ?>

                    <div class="insp-card mb-2">
                        <!-- INSPECTION TITLE KO CHHOTA KIYA (h2 se h5 aur custom styling) -->
                        <div class="insp-card-header" style="padding: 4px 10px; background: #e9ecef;">
                            <h5 class="insp-title-small" style="font-size: 0.95rem; margin: 0; font-weight: bold; color: #333;">
                                <b class="mr-1"><?= $allotmentCount; ?>.<?= $inspectionCount; ?></b> Inspection Detail
                            </h5>
                        </div>

                        <div class="insp-card-body">
                            <ul class="list-view">
                                <li>
                                    <div class="card-box">
                                        <div>
                                            <span class="list-v-label">Officer</span>
                                            <div class="label-value">
                                                <?= $reportItem['report']->inspection_officer_details; ?>
                                            </div>
                                        </div>
                                    </div>
                                </li>

                                <li>
                                    <div class="card-box">
                                        <div>
                                            <span class="list-v-label">Inspection Date</span>
                                            <div class="label-value">
                                                <?= $reportItem['report']->inspection_date; ?>
                                            </div>
                                        </div>
                                    </div>
                                </li>

                                <li>
                                    <div class="card-box">
                                        <div>
                                            <span class="list-v-label">Inspection Report</span>
                                            <div class="label-value file-text">
                                                <?php if (!empty($reportItem['report']->report_file)) { ?>
                                                    <a href="<?= base_url('uploads/inspection_document/' . $reportItem['report']->report_file); ?>"
                                                       target="_blank"
                                                       class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.8rem;">
                                                        <i class="fa fa-file-word-o"></i> View Document
                                                    </a>
                                                <?php } else { ?>
                                                    <span class="text-muted" style="font-size: 0.8rem;">No File Uploaded</span>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </li>

                                <li class="full-row">
                                    <div class="card-box">
                                        <div>
                                            <span class="list-v-label">Inspection Remark</span>
                                            <div class="label-value">
                                                <?= $reportItem['report']->inspection_remark; ?>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>

                            <div class="observetion-view" style="margin-top: 5px;">
                                <!-- Chhota subtitle text -->
                                <h6 class="insp-sub-title" style="font-size: 0.9rem; font-weight: bold; margin-bottom: 5px; color: #555;">
                                    Inspection Observations
                                </h6>

                                <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar">
                                    <?php if (!empty($reportItem['observations'])) { ?>
                                        <table class="table table-bordered table-sm obs-table mb-0">
                                            <thead class="header-dark">
                                                <tr>
                                                    <th style="width: 40%;">Observation</th>
                                                    <th style="width: 20%;">Original Reply</th>
                                                    <th style="width: 20%;">Updated Reply</th>
                                                    <th style="width: 20%;">QC Remark</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($reportItem['observations'] as $obs) {
                                                    $rowtdClass = ($obs->critical_observation == 1) ? 'text-danger' : '';
                                                     ?>
                                                    <tr>
                                                        <td data-title="Observation" class="<?= $rowtdClass ?>">
                                                            <?= $obs->observation_text; ?>
                                                        </td>
                                                        <td data-title="Original Reply">
                                                            <?= $obs->observation_answer; ?>
                                                        </td>
                                                        <td data-title="Updated Reply">
                                                            <?= $obs->observation_answer_second; ?>
                                                        </td>
                                                        <td data-title="QC Remark">
                                                            <?= $obs->qc_comments; ?>
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    <?php } else { ?>
                                        <div class="no-obs text-danger" style="font-size: 0.85rem; padding: 5px 0;">
                                            <i class="fa fa-info-circle mr-1"></i> No Observations Found
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php
                $inspectionCount++;
                }
            }
        } 
        ?>

    <?php 
    $allotmentCount++; // Agle allotment ke liye number badhega
    }
} ?>




                    <!-- Photo Modal -->
                    <div class="modal fade simastha-modal" id="photoModal" data-backdrop="static" tabindex="-1" role="dialog">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Inspection Photos</h5>
                                    <button type="button" class="close" data-dismiss="modal">
                                        <span>&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body text-center">
                                    <ul class="image-gallery-list" id="photoContainer"> </ul>
                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="modal fade simastha-modal" id="InspectionReportDetailsModal" data-backdrop="static" tabindex="-1" role="dialog">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Inspection Report Details</h5>
                                    <button type="button" class="close" data-dismiss="modal">
                                        <span>&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body text-center">
                                    <div id="InspectionReportDetailsDiv"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>



    <style>
        .row-completed {
            background-color: #d4edda !important;
            /* light green */
        }

        .row-pending {
            background-color: #f8d7da !important;
            /* light red */
        }
    </style>



                    </div>
                </div>
            </div> <!-- form-row -->


        </div>
        </div>
        </div>
        </div>
        <!-- MODAL: Add Allotment -->


    </main>


    <?php $this->load->view('common/dashfooter'); ?>
    <!-- JAVASCRIPT -->
    <?php $this->load->view('common/dashfoot'); ?>
    <!-- DataTables JS -->
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
    <!-- DataTables Buttons extension -->
    <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
</body>



</html>