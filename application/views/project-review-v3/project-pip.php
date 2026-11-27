<div class="main-content custom_scrollbar">

    <?php
    $projectDetailsData = $ProjectDetails[0];
    $projectProgressDetails = getProjectProgressDetails($projectDetailsData->project_id);
    $dateOne = !empty($projectDetailsData->updated_on) ? date('d M Y, H:i', strtotime($projectDetailsData->updated_on)): '';
    $dateTwo = !empty($projectProgressDetails->updated_on) ? date('d M Y H:i', strtotime($projectProgressDetails->updated_on))  : '';


    $latestDate = '';
    $latestUserId = '';

    if ($dateOne && $dateTwo) {

        if (strtotime($dateOne) >= strtotime($dateTwo)) {
            $latestDate = $dateOne;
            $latestUserId = $projectDetailsData->updated_by;
        } else {
            $latestDate = $dateTwo;
            $latestUserId = $projectProgressDetails->updated_by ?? '';
        }

    } elseif ($dateOne) {
        $latestDate = $dateOne;
        $latestUserId = $projectDetailsData->updated_by;

    } elseif ($dateTwo) {
        $latestDate = $dateTwo;
        $latestUserId = $projectProgressDetails->updated_by ?? '';
    }


    ?>

    <h2 class="sticky-top header-title"><?= $projectDetailsData->project_title; ?></h2>
    <div class="container-fluid">
        <div class="review-header-data taskbar-admin-info">
            <?php if (isset($projectDetailsData) && !empty($projectDetailsData)) {
                $userData = getUserDetailsByUserId($latestUserId)
            ?>
                <div class="last__update">
                    <div class="admin-info-wrapper">
                        <span class="update_icon"><i class="fas fa-clock"></i> Last Updated Project information: </span>
                        <span class="update__time"><?= $latestDate; ?></span>
                    </div>

                    <?php if (!empty($userData)) { ?>
                        <div class="admin-info-wrapper">
                            <span class="update_icon"><i class="fas fa-user"></i> Last Updated By: </span>
                            <span class="update__time  tooltip-hover-text tooltip-text-wrapper" data-title="<?= $userData->user_full_name . ' (' . $userData->user_designation . ')' ?>">
                                <?= $userData->user_full_name . ' (' . $userData->user_designation . ')' ?>
                            </span>
                        </div>
                    <?php } ?>
                </div>
            <?php  }; ?>
            <div class="header-btn btn-toolbar justify-content-end">
                <!-- <a href="<//?= base_url('master/projects/') ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i><span class="btn-text">Back</span></a> -->
                <input type="hidden" name="project_id" id="project_id" value="<?= $projectDetailsData->project_id ?>">
                <a href="<?= base_url('ProjectMonitoring/downloadPIPpdf/' . encrypt($projectDetailsData->project_id)) ?>" class="btn btn-warning ">
                    <i class=" fa fa-file-pdf"></i><span class="btn-text">Export PDF</span></a>

                <?php if (userPermission('update_project')) { ?>
                    <a class="btn btn-success" target="_blank" href="<?= base_url('master/insertAndUpdateProjectData/' . encrypt($projectDetailsData->project_id)); ?>">
                        <i class="fas fa-pencil-alt"></i><span class="btn-text">Edit</span></a>

                    <a href="<?= base_url('Dashboard/downloadProjectPlan/' . encrypt($projectDetailsData->project_id)); ?>" class="btn btn-info d-none">
                        <i class="fas fa-download"></i><span class="btn-text">Download Project Plan</span></a>

                    <a href="<?= base_url('Dashboard/downloadProjectPlanView/' . encrypt($projectDetailsData->project_id)); ?>" class="btn btn-info">
                        <i class="fas fa-download"></i><span class="btn-text">Download Project Plan</span></a>
                <?php } ?>
                <button type="button" class="btn btn-primary" title="Stakeholder Details" data-toggle="modal" data-target="#stakeholderDetails"><i class="fas fa-users"></i><span class="btn-text">Stakeholders</span></button>
                <button type="button" class="btn btn-success" title="Contact Information" data-toggle="modal" data-target="#viewContactInformation"><i class="fas fa-address-book"></i><span class="btn-text">Contact Information</span></button>
            </div>
        </div>
    </div>



    <?php // Agreement End Date (always from proDetails)

    //  print_r($proDetails);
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

    ?>


    <?php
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


    if ($progressDiff >= 0 && $requiredDiff > 0 && $actualNum!=100) {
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

    <?php
    $pojectPhotoData = get_project_photo_summary($projectDetailsData->project_id);

    $photoStatusMsg = '';
    $photoStatusClass = '';

    if ($projectDetailsData->physical_progress == 100) {
        $photoStatusMsg = 'Project Completed <br>';
        $photoStatusClass = 'bg-green';
    } else if (!empty($pojectPhotoData->last_uploaded)) {
        $lastUploaded = new DateTime($pojectPhotoData->last_uploaded);

        $today = date('Y-m-d'); // current date
        $daysDiff =  getDaysBetween2Dates($pojectPhotoData->last_uploaded, $today);

        // 🔹 Set class & message dynamically based on number of days
        if ($daysDiff == 0) {
            $photoStatusClass = 'today blink';
            $photoStatusMsg = 'Last photo updated <span>Today</span>';
        } elseif ($daysDiff == 1) {
            $photoStatusClass = 'day1 blink';
            $photoStatusMsg = 'Last photo updated <span>1 Day Back</span>';
        } elseif ($daysDiff >= 2 && $daysDiff <= 6) {
            $photoStatusClass = 'day2_6 blink';
            $photoStatusMsg = "Last photo updated <span>{$daysDiff} Days Back</span>";
        } elseif ($daysDiff == 7) {
            $photoStatusClass = 'day7';
            $photoStatusMsg = 'Last photo updated <span>7 Days Back</span>';
        } else {
            $photoStatusClass = 'more7 blink';
            $photoStatusMsg = "Last photo updated <span>{$daysDiff} Days Back</span>";
        }
    } else {
        $photoStatusClass = 'no-photo blink text-danger';
        $photoStatusMsg = 'No photos uploaded yet';
    }
    ?>

    <?php
    $agreementAmount    = $projectDetailsData->agreement_amount ?? null;
    $financialProgress  = $projectDetailsData->financial_progress ?? null;
    $financialAmount = $projectDetailsData->fund_disbursed;
   
    ?>


    <div class="main-body-review">
        <div class="container-fluid">

            <!-- New Structure Start Here -->
            <div class="grid-wrapper-row">
                <div class="grid-wrapper-container">
                    <div class="grid-profile">
                        <ul class="review-profile-picture slider-fade">
                            <?php if (isset($projectprofilePhoto) && !empty($projectprofilePhoto)) { ?>
                                <?php foreach ($projectprofilePhoto as  $projectProfileImages) { ?>
                                    <li>
                                        <a class="glightbox__profile stretched-link" data-gallery="profile-gallery" href="<?= base_url('uploads/location_document/' . $projectProfileImages->photo_path) ?>">
                                            <div class="image__block">
                                                <img src="<?= base_url('uploads/location_document/' . $projectProfileImages->photo_path) ?>" alt="profile-image" />
                                            </div>
                                        </a>
                                    </li>
                                <?php }
                            } else { ?>
                                <li>
                                    <a href="<?= base_url('new_assets/images/noprofile.png') ?>" class="glightbox__profile stretched-link" data-gallery="profile-gallery" title="Please Upload Project Profile photo in Basic Details Section">
                                        <div class="image__block">
                                            <img src="<?= base_url('new_assets/images/noprofile.png') ?>" alt="profile-image" />
                                        </div>
                                    </a>
                                </li>
                            <?php }  ?>
                        </ul>
                    </div>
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
                </div>
            </div>

            <div class="grid-wrapper-container second-grid-row mb-2">
                <div class="photo-last-updated">
                    <ul class="photo-status-list delays-photo-list">
                        <li class="status-item <?= $photoStatusClass; ?>">
                            <?= $photoStatusMsg; ?>
                            Total Media Uploded : <?= count($combined_media) ?>
                        </li>
                    </ul>
                </div>
                <div class="physical-progress-column-2">
                    <div class="stats-main-card">
                        <p class="progress-heading">Financial Progress</p>

                        <div class="stats-grid">
                            <div class="stats-card">
                                <span class="count-stats">
                                    <?= !empty($financialProgress) ? $financialProgress . ' %' : '' ?>
                                </span>
                                <span class="label-stats">Percentage</span>
                            </div>

                            <div class="stats-card">
                                <span class="count-stats">
                                    <?= $financialAmount !== '' ? '₹ ' . moneyFormatIndia($financialAmount) : '' ?>
                                </span>
                                <span class="label-stats">Amount</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="two-column-grid">
                    <?php
                    if ($projectDetailsData->is_noc_dependency_requried == 1) { ?>

                        <ul class="photo-status-list">
                            <li class="status-item day2_6 blink">Noc & Dependency <span><br><b>Not required for this Project</b></span> </li>
                        </ul>

                    <?php  } else if (isset($NocDependencylistData) && !empty($NocDependencylistData)) {

                        $Nocpending = $Noccompleted = 0;
                        foreach ($NocDependencylistData as $nocDepenDencyData) {
                            if ($nocDepenDencyData->noc_status == 1) {
                                $Noccompleted = $Noccompleted + 1;
                            } else if ($nocDepenDencyData->noc_status == 0) {
                                $Nocpending = $Nocpending + 1;
                            }
                        } ?>
                        <div class="stats-main-wrapper">
                            <h3 class="review-stats-title">Noc & Dependency</h3>
                            <div class="review-stats-toolbar">
                                <div class="stats-card open-noc-table link-view <?= ($Nocpending > 0) ? 'pending-blink stats-pending-card' : '' ?>">
                                    <span class="count-stats"><?= $Nocpending ?></span>
                                    <span class="label-stats">Pending</span>
                                </div>
                                <div class="stats-card link-view open-noc-table stats-success-card">
                                    <span class="count-stats"><?= $Noccompleted ?></span>
                                    <span class="label-stats ">Completed</span>
                                </div>
                            </div>
                        </div>

                    <?php } else { ?>
                        <ul class="photo-status-list">
                            <li class="status-item more7 blink">Noc & Dependency <span>Not Updated</span> </li>
                        </ul>
                    <?php  } ?>

                    <?php if ($scn_release_count > 0) { ?>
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
                    <?php } ?> 
                     <?php if (count($projectKpi) > 0) { ?>
                        <div class="stats-main-wrapper projectKpiFullScreen ">
                            <h3 class="review-stats-title"><?= $this->lang->line('project_kpi') ?></h3>
                            <div class="review-stats-toolbar">
                                <div class="stats-card full-width">
                                    <span class="count-stats"><?= count($projectKpi) ?></span> 
                                </div>
                                
                            </div>
                        </div>
                    <?php } ?>
                </div>
               
            </div>







            <?php if (isset($remarksList) && !empty($remarksList)) {
                $i = 1;
                foreach ($remarksList as $key => $remark) {
                    if ($key == 0) {
                        $lastUpdatedUser =  getUserDetailsByUserId($remark->created_by);
            ?>
                        <div class="review-remark-card mb-2">
                            <h2 class="remark-label">Latest Remark</h2>
                            <div class="remark-body">
                                <?= $remark->project_remark; ?>
                            </div>
                            <div class="remark-ft mt-2">
                                <span class="remark-review-date"> <i class="fas fa-calendar-alt remark-icon"></i><?= date('d-m-Y', strtotime($remark->created_date)) ?></span>
                                <span class="remark-review-auth"> <i class="fas fa-user remark-icon"></i><?= $lastUpdatedUser->user_full_name; ?></span>
                            </div>
                        </div>


            <?php }
                }
            } ?>




            <?php $landData = getLandAcquisitionData($projectDetailsData);
            if ($landData['land_acquisition_req'] == 'Yes') {
            ?>
                <div class="land-details stats-main-wrapper inspection__fundsummary__cards mb-2">
                    <div class="review-card-toolbar">
                        <h3 class="review-stats-title text-left mb-0">Land Acquisition Details</h3>
                        <a title="Click to view land acquisition details"href="javascript:void();" class="landInfoModal" data-projectid="<?= $projectDetailsData->project_id; ?>" data-title_label="Land Details"><i class="fas fa-info-circle info-icon"></i></a>
                    </div>
                    
                    <div class="review-stats-toolbar grid-column-7">
                        <div class="stats-card">
                            <span class="label-stats">Land Acquisition Status</span>
                            <span class="count-stats"> <?= $landData['land_acquisition_status'] ?></span>
                        </div>

                        <div class="stats-card">
                            <span class="label-stats">Land Type</span>
                            <span class="count-stats"><?= $landData['land_type'] ?></span>
                        </div>

                        <div class="stats-card">

                            <span class="label-stats">Land Acquisition Area</span>
                            <span class="count-stats"><?= $landData['land_area'] ?> (<?= $landData['la_area_unit_name'] ?>)</span>
                        </div>


                        <div class="stats-card">
                            <span class="label-stats">Land Cost</span>
                            <span class="count-stats"><?= $landData['land_amount'] ?></span>

                        </div>

                        <div class="stats-card">
                            <span class="label-stats">Compensation Amount</span>
                            <span class="count-stats"> <?= $landData['land_compensation_amount'] ?></span> 
                        </div>
                        <div class="stats-card">
                            <span class="label-stats">LA Progress %</span>
                            <span class="count-stats"> <?= $landData['la_progress'] ?></span> 
                        </div>
                         <div class="stats-card">
                            <span class="label-stats">Land Paid Amount </span>
                            <span class="count-stats"> <?= $landData['la_paid_amount'] ?></span> 
                        </div>

                    </div>
                    <div class="stats-main-sub-card land-acquisition-remark mt-2">
                        <h3 class="review-stats-title text-left">Remark</h3>
                        <div class="review-stats-toolbar">
                            <div class="stats-card full-width">
                                <span class="label-stats text-left"><?= $landData['land_description'] ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>

            <div class="row">
                <div class="col-12 col-sm-12 col-md-12 mb-3">
                    <div class="stats-main-wrapper inspection__fundsummary__cards h-100">
                        <?php
                        if ($inspectionSummaryData->alloted > 0) {  ?>
                            <h3 class="review-stats-title text-left">Inspection Action Taken</h3>
                            <div class="review-stats-toolbar allotmentinspectionATRDiv InspectionAllotmentAtrFullScreen grid-column-9">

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


                                <div class="stats-card">
                                    <span class="count-stats"><?= $inspectionSummaryData->atr_closer_completed; ?></span>
                                    <span class="label-stats">ATR Closer Completed</span>
                                </div>

                                <?php $classATRCloserPending = ($inspectionSummaryData->atr_closer_pending > 0) ? 'link-view pending-blink stats-pending-card' : ''; ?>

                                <div class="stats-card <?= $classATRCloserPending; ?>">
                                    <span class="count-stats"><?= $inspectionSummaryData->atr_closer_pending; ?></span>
                                    <span class="label-stats">ATR Closer Pending</span>
                                </div>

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


                        <div class="stats-main-sub-card mt-2">
                            <h3 class="review-stats-title text-left">Fund Summary (cr)</h3>
                            <div class="review-stats-toolbar grid-column-5">
                                <div class="stats-card">
                                    <span class="count-stats"><?= (isset($projectFundSummaryData->total_fund_sanctioned) && $projectFundSummaryData->total_fund_sanctioned > 0) ? amount_in_cr($projectFundSummaryData->total_fund_sanctioned) : '0.00'; ?></span>
                                    <span class="label-stats">Sanction Amount</span>
                                </div>
                                <div class="stats-card">
                                    <span class="count-stats"><?= (isset($projectFundSummaryData->total_demand) && $projectFundSummaryData->total_demand > 0) ? amount_in_cr($projectFundSummaryData->total_demand) : '0.00'; ?></span>
                                    <span class="label-stats">Fund Demand</span>
                                </div>
                                <div class="stats-card">
                                    <span class="count-stats"><?= (isset($projectFundSummaryData->total_process) && $projectFundSummaryData->total_process > 0) ? amount_in_cr($projectFundSummaryData->total_process) : '0.00'; ?></span>
                                    <span class="label-stats">Fund Disbursed</span>
                                </div>
                                <div class="stats-card">
                                    <span class="count-stats"><?= (isset($projectFundSummaryData->total_uc_released) && $projectFundSummaryData->total_uc_released > 0) ? amount_in_cr($projectFundSummaryData->total_uc_released) : '0.00'; ?></span>
                                    <span class="label-stats">UC Release</span>
                                </div>
                                <?php
                                // Logic for UC Pending
                                $disbursed = $projectFundSummaryData->total_process ?? 0;
                                $released = $projectFundSummaryData->total_uc_released ?? 0;
                                $uc_pending = $disbursed - $released;

                                $classUCPending = ($uc_pending > 0) ? 'link-view pending-blink stats-pending-card' : '';
                                ?>
                                <div class="stats-card ">
                                    <span class="count-stats"><?= ($uc_pending > 0) ? amount_in_cr($uc_pending) : '0.00'; ?></span>
                                    <span class="label-stats">UC Pending</span>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>



            <?php if (isset($ProjectDetails) && !empty($ProjectDetails)) {
                $i = 1;
                foreach ($ProjectDetails as $project) {
            ?>
                    <div class="progress__of__project__stage">
                        <div class="stepper-container custom_scrollbar">
                            <div class="step-slide-item">
                                <span class="label">Category:</span>
                                <span class="value"><?= getcategoryNameById($project->project_category_id) ?></span>
                            </div>

                            <div class="step-slide-item">
                                <span class="label"><?= $this->lang->line('department') ?>:</span>
                                <span class="value"><?= $this->CommonMdl->getDptNameById($project->project_department_id); ?></span>
                            </div>

                            <div class="step-slide-item">
                                <span class="label"><?= $this->lang->line('executing_agency') ?>:</span>
                                <span class="value"><?= getAgencyNameById($project->executing_agency_id) ?></span>
                            </div>

                            <div class="step-slide-item">
                                <span class="label"><?= $this->lang->line('district_s') ?>:</span>
                                <span class="value"><?= $project->districtNames ?></span>
                            </div>

                            <div class="step-slide-item">
                                <span class="label"><?= $this->lang->line('critical') ?>:</span>
                                <span class="value <?= ($project->is_critical_project == 1) ? 'badge bg-danger text-white' : 'badge bg-success text-white' ?>">
                                    <?= is_critical_project($project->is_critical_project); ?>
                                </span>
                            </div>

                            <div class="step-slide-item">
                                <span class="label">Priority:</span>
                                <span class="value badge bg-info text-white">
                                    <?= project_priority($project->project_priority); ?>
                                </span>
                            </div>
                        </div>
                        <!-- Controls Next Previous -->
                        <div class="stepper-controls">
                            <span id="prevStep" class="arrow-btn prev__arrow">
                                <i class="fas fa-arrow-left"></i>
                            </span>

                            <span id="nextStep" class="arrow-btn next__arrow">
                                <i class="fas fa-arrow-right"></i>
                            </span>
                        </div>
                    </div>
            <?php }
            } ?>

            <div class="table-top-row mb-2">
                <div class="table-responsive table-grid-view custom_scrollbar ">
                    <table class="table table-bordered mb-1">
                        <thead class="header-dark">
                            <tr>
                                <th>Divisonal Commiitte Approval</th>
                                <th><?= $this->lang->line('cs_committee_approval'); ?></th>
                                <th class="min-width-review"><?= $this->lang->line('mantri_parishad_approval'); ?></th>
                                <th class="min-width-review"><?= $this->lang->line('sfc_efc_psc_approvals'); ?></th>
                                <th class="min-width-review"><?= $this->lang->line('budget_type'); ?></th>
                                <th class="min-width-review"><?= $this->lang->line('dpr_status'); ?></th>
                                <th class="min-width-review"><?= $this->lang->line('technical_sanction'); ?></th>
                                <th class="min-width-review"><?= $this->lang->line('administrative_sanction'); ?></th>
                                <th class="min-width-review"><?= $this->lang->line('tendar_call'); ?></th>
                                <th class="min-width-review"><?= $this->lang->line('vendor_onboard'); ?></th>
                                <th class="min-width-review"><?= $this->lang->line('project_br_plan'); ?></th>
                                <th class="min-width-review">KML Uploaded</th>
                                <th class="min-width-review"> <?= $this->lang->line('design_drawing'); ?> </th>
                                <th class="min-width-review"><?= $this->lang->line('project_photos'); ?></th>
                                <th class="min-width-review"><?= $this->lang->line('sanctioned_amount') ?> <br> (<?= $this->lang->line('inr') ?>)</th>
                                <th class="min-width-review"><?= $this->lang->line('physical_progress') ?></th>
                                <th class="min-width-review"><?= $this->lang->line('financial_progress') ?></th>
                                <th class="min-width-review">Completion Date</th>
                                <th class="min-width-review">Manpower & Machinery</th>
                                <th class="min-width-review">NOC & Dependency</th>
                                <th class="min-width-review">Inspection</th>
                                <th class="min-width-review">Lokarpan & Bhoomipujan</th>
                                <th class="min-width-review"><?= $this->lang->line('remark_letest') ?></th>
                                <th class="min-width-review">Latest Updated</th>
                            </tr>
                        </thead>
                        <tbody id="listingTbody">
                            <?php if (isset($ProjectDetails) && !empty($ProjectDetails)) {
                                $i = 1;
                                foreach ($ProjectDetails as $project) {
                                    $projectRemark = remark_letest($project->project_id); ?>
                                    <tr>
                                        <td data-title="Divisonal Commiitte Approval"

                                            class="<?= getApprovalClass($project->division_committee_approval); ?>">
                                            <?= cs_committee_approval($project->division_committee_approval); ?>

                                            <?php if ($project->division_committee_approval == 1) { ?>
                                                <br>
                                                <small>
                                                    <?php if (!empty($project->division_committee_approval_date)): ?>
                                                        <?= date('d-m-Y', strtotime($project->division_committee_approval_date)) ?><br>
                                                        <?= getDaysBetween2Dates($project->division_committee_approval_date, date('Y-m-d')); ?> Days
                                                    <?php else: ?>
                                                        <span style="color:yellow;">Date Not Updated</span>
                                                    <?php endif; ?>
                                                    <br>
                                                    <?php if (!empty($project->division_committee_sanctioned_amount)): ?>
                                                        ₹ <?= convertToReadableFormatData($project->division_committee_sanctioned_amount) ?>
                                                    <?php else: ?>
                                                        <span style="color:yellow;">Amount Not Updated</span>
                                                    <?php endif; ?>
                                                    <!-- <br>
                                                    <?php $remark = trim((string)($project->division_committee_completed_remark ?? '')); ?>
                                                    <span class="remark-truncated" title="<?= htmlspecialchars($remark, ENT_QUOTES, 'UTF-8') ?>">
                                                        <strong>Remark:</strong> <?= $remark ?: '-' ?>
                                                    </span> -->
                                                </small>
                                            <?php } ?>
                                            <?php if ($project->division_committee_approval == 2) { ?>
                                                <br>
                                                <small>
                                                    <?php
                                                    $remark = trim((string)($project->division_committee_pending_remark ?? ''));
                                                    $remarkText = $remark ?: '-';
                                                    $extraClass = empty($remark) ? 'blink-remark' : '';
                                                    ?>
                                                    <span class="remark-truncated <?= $extraClass ?>"
                                                        title="<?= htmlspecialchars($remark, ENT_QUOTES, 'UTF-8') ?>">
                                                        <strong>Remark:</strong> <?= $remarkText ?>
                                                    </span>
                                                </small>
                                            <?php } ?>

                                            <?php if ($project->division_committee_approval == 3) { ?>
                                                <br>
                                                <small>
                                                    <?php
                                                    $remark = trim((string)($project->division_committee_not_required_remark ?? ''));
                                                    $remarkText = $remark ?: '-';
                                                    $remarkColor = empty($remark) ? 'red' : 'inherit'; // blank hone par red
                                                    ?>
                                                    <span class="remark-truncated"
                                                        title="<?= htmlspecialchars($remark, ENT_QUOTES, 'UTF-8') ?>"
                                                        style="color:<?= $remarkColor ?>;">
                                                        <strong>Remark:</strong> <?= $remarkText ?>
                                                    </span>
                                                </small>
                                            <?php } ?>
                                        </td>
                                        <!-- cs_committee_approval -->
                                        <td
                                            data-title="<?= $this->lang->line('cs_committee_approval') ?>"

                                            class="<?= getApprovalClass($project->committee_approval); ?>">
                                            <?= cs_committee_approval($project->committee_approval); ?>

                                            <?php if ($project->committee_approval == 1) { ?>
                                                <br>
                                                <small>
                                                    <?php if (!empty($project->committee_approval_date)): ?>
                                                        <?= date('d-m-Y', strtotime($project->committee_approval_date)) ?><br>
                                                        <?= getDaysBetween2Dates($project->committee_approval_date, date('Y-m-d')); ?> Days
                                                    <?php else: ?>
                                                        <span style="color:yellow;">Date Not Updated</span>
                                                    <?php endif; ?>
                                                    <br>
                                                    <?php if (!empty($project->cs_sanctioned_amount)): ?>
                                                        ₹ <?= convertToReadableFormatData($project->cs_sanctioned_amount) ?>
                                                    <?php else: ?>
                                                        <span style="color:yellow;">Amount Not Updated</span>
                                                    <?php endif; ?>
                                                    <!-- <br>
                                                    <?php $remark = trim((string)($project->committee_completed_remark ?? '')); ?>
                                                    <span class="remark-truncated" title="<?= htmlspecialchars($remark, ENT_QUOTES, 'UTF-8') ?>">
                                                        <strong>Remark:</strong> <?= $remark ?: '-' ?>
                                                    </span> -->
                                                </small>
                                            <?php } ?>

                                            <?php if ($project->committee_approval == 2) { ?>
                                                <br>
                                                <small>
                                                    <?php
                                                    $remark = trim((string)($project->committee_pending_remark ?? ''));
                                                    $remarkText = $remark ?: '-';
                                                    $extraClass = empty($remark) ? 'blink-remark' : '';
                                                    ?>
                                                    <?php $remark = trim((string)($project->committee_pending_remark ?? '')); ?>
                                                    <span class="remark-truncated <?= $extraClass ?>" title="<?= htmlspecialchars($remark, ENT_QUOTES, 'UTF-8') ?>">
                                                        <strong>Remark:</strong> <?= $remark ?: '-' ?>
                                                    </span>
                                                </small>
                                            <?php } ?>

                                            <?php if ($project->committee_approval == 3) { ?>
                                                <br>
                                                <small>
                                                    <?php $remark = trim((string)($project->committee_not_required_remark ?? '')); ?>
                                                    <span class="remark-truncated"
                                                        title="<?= htmlspecialchars($remark, ENT_QUOTES, 'UTF-8') ?>"
                                                        style="<?= $remark === '' ? 'color:red;' : '' ?>">
                                                        <strong>Remark:</strong> <?= $remark ?: '-' ?>
                                                    </span>
                                                </small>
                                            <?php } ?>
                                        </td>
                                        <!-- mantri_parishad_approval -->

                                        <td data-title="<?= $this->lang->line('mantri_parishad_approval') ?>"
                                            class="<?= getApprovalClass($project->mantri_approval); ?>">

                                            <?= mantri_parishad_approval($project->mantri_approval); ?>

                                            <?php if ($project->mantri_approval == 1) { ?>
                                                <br>
                                                <small>
                                                    <?php if (!empty($project->mantri_approval_date)): ?>
                                                        <?= date('d-m-Y', strtotime($project->mantri_approval_date)) ?><br>
                                                        <?= getDaysBetween2Dates($project->mantri_approval_date, date('Y-m-d')) ?> Days
                                                    <?php else: ?>
                                                        <span style="color:yellow;">Date Not Updated</span>
                                                    <?php endif; ?>

                                                    <br>
                                                    <?php if (!empty($project->mantri_sanctioned_amount)): ?>
                                                        ₹ <?= convertToReadableFormatData($project->mantri_sanctioned_amount) ?>
                                                    <?php else: ?>
                                                        <span style="color:yellow;">Amount Not Updated</span>
                                                    <?php endif; ?>

                                                    <!-- <br>
                                                <?php
                                                $remarkCompleted = trim((string)($project->mantri_completed_remark ?? ''));
                                                $remarkCompletedSafe = htmlspecialchars($remarkCompleted, ENT_QUOTES, 'UTF-8');
                                                ?>
                                                <span class="remark-truncated" title="<?= $remarkCompletedSafe ?>">
                                                    <strong>Remark:</strong> <?= $remarkCompletedSafe ?: '-' ?>
                                                </span> -->
                                                </small>
                                            <?php } ?>

                                            <?php if ($project->mantri_approval == 2) { ?>
                                                <br>
                                                <small>
                                                    <?php
                                                    $remarkPending = trim((string)($project->mantri_pending_remark ?? ''));
                                                    $remarkPendingSafe = htmlspecialchars($remarkPending, ENT_QUOTES, 'UTF-8');
                                                    $extraClass = empty($remarkPendingSafe) ? 'blink-remark' : '';

                                                    ?>
                                                    <span class="remark-truncated <?= $extraClass; ?>" title="<?= $remarkPendingSafe ?>">
                                                        <strong>Remark:</strong> <?= $remarkPendingSafe ?: '-' ?>
                                                    </span>
                                                </small>
                                            <?php } ?>

                                            <?php if ($project->mantri_approval == 3) { ?>
                                                <br>
                                                <small>
                                                    <?php
                                                    $remarkNR = trim((string)($project->mantri_not_required_remark ?? ''));
                                                    $remarkNRSafe = htmlspecialchars($remarkNR, ENT_QUOTES, 'UTF-8');
                                                    ?>
                                                    <span class="remark-truncated <?= $remarkNR === '' ? 'text-danger' : '' ?>"
                                                        title="<?= $remarkNRSafe ?>">
                                                        <strong>Remark:</strong> <?= $remarkNRSafe ?: '-' ?>
                                                    </span>
                                                </small>
                                            <?php } ?>

                                        </td>

                                        <td data-title="<?= $this->lang->line('sfc_efc_psc_approvals') ?>"
                                            class="<?= getApprovalClass($project->sfc_efc_psc_approvals); ?>">

                                            <?= sfc_efc_psc_approvals($project->sfc_efc_psc_approvals); ?>

                                            <?php if ($project->sfc_efc_psc_approvals == 1) { // Completed 
                                            ?>
                                                <br>
                                                <small>
                                                    <?= !empty($project->sfc_efc_psc_type) ? ' Type : ' . $project->sfc_efc_psc_type : ' - '; ?> <br>

                                                    <?php if (!empty($project->efc_psc_approval_date)): ?>
                                                        Approval Date : <?= date('d-m-Y', strtotime($project->efc_psc_approval_date)) ?><br>
                                                        <?= getDaysBetween2Dates($project->efc_psc_approval_date, date('Y-m-d')) ?> Days
                                                    <?php else: ?>
                                                        <span style="color:yellow;"> Approval Date : Not Updated</span>
                                                    <?php endif; ?><br>

                                                    <?php if (!empty($project->sfc_efc_psc_sanctioned_amount)): ?>
                                                        ₹ <?= convertToReadableFormatData($project->sfc_efc_psc_sanctioned_amount) ?>
                                                    <?php else: ?>
                                                        <span style="color:yellow;">Amount Not Updated</span>
                                                    <?php endif; ?>
                                                    <!-- <br>

                                                    <?php
                                                    $remarkCompleted = trim((string)($project->sfc_completed_remark ?? ''));
                                                    ?>
                                                    <span class="remark-truncated"
                                                        title="<?= htmlspecialchars($remarkCompleted, ENT_QUOTES, 'UTF-8') ?>">
                                                        <strong>Remark:</strong> <?= htmlspecialchars($remarkCompleted, ENT_QUOTES, 'UTF-8') ?>
                                                    </span> -->
                                                </small>
                                            <?php } ?>

                                            <?php if ($project->sfc_efc_psc_approvals == 2): ?>
                                                <br>
                                                <small>
                                                    <?= !empty($project->sfc_efc_psc_type) ? ' Type : ' . $project->sfc_efc_psc_type : ' - '; ?> <br>
                                                    <?= !empty($project->efc_psc_pending_date)
                                                        ? 'Application Date: ' . date('d-m-Y', strtotime($project->efc_psc_pending_date)) . '<br>' . getDaysBetween2Dates($project->efc_psc_pending_date, date('Y-m-d')) . ' Days'
                                                        : 'Date Not Mentioned'; ?> <br>

                                                    <?= !empty($project->sfc_efc_psc_sanctioned_amount)
                                                        ? ' ₹ ' . convertToReadableFormatData($project->sfc_efc_psc_sanctioned_amount)
                                                        : ''; ?>
                                                    <br>

                                                    <?php
                                                    $remarkPending = trim((string)($project->sfc_pending_remark ?? ''));
                                                    ?>
                                                    <span class="remark-truncated"
                                                        title="<?= htmlspecialchars($remarkPending, ENT_QUOTES, 'UTF-8') ?>">
                                                        <strong>Remark:</strong> <?= htmlspecialchars($remarkPending, ENT_QUOTES, 'UTF-8') ?>
                                                    </span>
                                                </small>
                                            <?php endif; ?>

                                            <?php if ($project->sfc_efc_psc_approvals == 3): ?>
                                                <br>
                                                <small>
                                                    <?php
                                                    $remarkNR = trim((string)($project->sfc_not_required_remark ?? ''));
                                                    ?>
                                                    <span class="remark-truncated"
                                                        title="<?= htmlspecialchars($remarkNR, ENT_QUOTES, 'UTF-8') ?>">
                                                        <strong>Remark:</strong> <?= htmlspecialchars($remarkNR, ENT_QUOTES, 'UTF-8') ?>
                                                    </span>
                                                </small>
                                            <?php endif; ?>

                                        </td>



                                        <!-- ====================sfc_efc_psc  END ================================-->

                                        <!-- ====================Budget Type Started ================================-->
                                        <td data-title="<?= $this->lang->line('budget_type') ?>">
                                            <?php // getBudgetHeadsCommaSalarated($project->budget_type); 
                                            ?>
                                            <?php
                                            $donors = getDonorAgenciesAndAmounts($project->project_id);
                                            //   print_r($donors);
                                            if (!empty($donors)) {
                                                foreach ($donors as $donor) {
                                                    if (!empty($donor->fund_sanctioned_amount)) {
                                                        echo  getAgencyNameById($donor->agency_id) . " : ₹" . convertToReadableFormatData($donor->fund_sanctioned_amount) . "<br>";
                                                    }
                                                }
                                            } else {
                                                echo "No data";
                                            }
                                            ?>
                                        </td>

                                        <!-- ====================Budget Type END ================================-->
                                        <!-- ===================DPR TD Started =====================================-->
                                        <?php
                                        $dprStatus = $project->dpr_status;
                                        $startDate = !empty($project->pro_start_date)
                                            ? date('d-m-Y', strtotime($project->pro_start_date)) . '<br>' . getDaysBetween2Dates($project->pro_start_date, date('Y-m-d')) . ' Days'
                                            : '';
                                        $completionDate = !empty($project->pro_completion_date)
                                            ? date('d-m-Y', strtotime($project->pro_completion_date)) . '<br>' . getDaysBetween2Dates($project->pro_completion_date, date('Y-m-d')) . ' Days'
                                            : '';
                                        $dprAmount = !empty($project->dpr_amount)
                                            ? convertToReadableFormatData($project->dpr_amount)
                                            : '';

                                        // Default
                                        $tdClass = 'bg-gray text-black';
                                        $content = '<strong>DPR Not Submitted</strong>';

                                        switch ($dprStatus) {
                                            case 1: // Under Preparation
                                                $tdClass = 'bg-red text-white';
                                                $content = '<strong>Under Preparation</strong>';
                                                if ($startDate) {
                                                    $content .= '<br><small>Start Date: ' . $startDate . '</small>';
                                                }
                                                $remarkUP = htmlspecialchars(trim((string)($project->dpr_under_preparation_remark ?? '')), ENT_QUOTES, 'UTF-8');
                                                $content .= '<br><small><span class="remark-truncated" title="' . $remarkUP . '">
                                                                        <strong>Remark:</strong> ' . $remarkUP . '
                                                                    </span></small>';
                                                break;

                                            case 2: // Prepared
                                                $tdClass = 'bg-green text-white';
                                                $content = '<strong>Prepared</strong>';

                                                // Completion Date
                                                if ($completionDate) {
                                                    $content .= '<br><small>Completion Date: ' . $completionDate . '</small>';
                                                } else {
                                                    $content .= '<br><small class="text-yellow">Completion Date Not Updated</small>';
                                                }

                                                // Amount
                                                if ($dprAmount) {
                                                    $content .= '<br><small>Amount: ₹' . $dprAmount . '</small>';
                                                } else {
                                                    $content .= '<br><small class="text-yellow">Amount Not Updated</small>';
                                                }

                                                // $remarkP = htmlspecialchars(trim((string)($project->dpr_prepared_remark ?? '')), ENT_QUOTES, 'UTF-8');
                                                // $content .= '<br><small><span class="remark-truncated" title="'.$remarkP.'">
                                                //                 <strong>Remark:</strong> '.$remarkP.'
                                                //             </span></small>';
                                                break;

                                            case 3: // Tender without DPR
                                                $tdClass = 'bg-yellow text-black';
                                                $content = '<strong>Tender without DPR</strong>';
                                                $remarkTD = htmlspecialchars(trim((string)($project->dpr_tender_with_dpr_remark ?? '')), ENT_QUOTES, 'UTF-8');
                                                $content .= '<br><small><span class="remark-truncated" title="' . $remarkTD . '">
                                                                        <strong>Remark:</strong> ' . $remarkTD . '
                                                                    </span></small>';
                                                break;

                                            case 4: // Not Required
                                                $tdClass = 'bg-gray text-black';
                                                $content = '<strong>DPR Not Required</strong>';
                                                $remarkNR = htmlspecialchars(trim((string)($project->dpr_not_required_remark ?? '')), ENT_QUOTES, 'UTF-8');
                                                $content .= '<br><small><span class="remark-truncated" title="' . $remarkNR . '">
                                                                        <strong>Remark:</strong> ' . $remarkNR . '
                                                                    </span></small>';
                                                break;
                                        }
                                        ?>

                                        <td data-title="DPR" class="<?= $tdClass ?>" style="padding:10px;">
                                            <?= $content ?>
                                        </td>

                                        <!-- ===================DPR TD END =====================================-->
                                        <!-- ===================Technical Section =====================================-->
                                        <td data-title="Technical Sanction / DPR Status"
                                            class="<?php
                                                    if ($project->technical_sanction == 1) {
                                                        echo 'bg-green text-white'; // Completed
                                                    } elseif ($project->technical_sanction == 2) {
                                                        echo 'bg-red text-white'; // Pending
                                                    } elseif ($project->technical_sanction == 3) {
                                                        echo 'bg-gray text-black'; // Not required
                                                    } else {
                                                        echo 'bg-red text-white'; // Not Updated
                                                    }
                                                    ?>">
                                            <?php if ($project->technical_sanction == 1): ?>
                                                <!-- Technical Sanction Completed -->
                                                <strong>Completed</strong>
                                                <br>
                                                <small>
                                                    <?= !empty($project->technical_sanction_date)
                                                        ? 'Technical Sanction Date: ' . date('d-m-Y', strtotime($project->technical_sanction_date))
                                                        : '<span style="color:yellow;">Date Not Updated</span>'; ?> <br>

                                                    <?= !empty($project->technical_sanction_date)
                                                        ? 'Days: ' . getDaysBetween2Dates($project->technical_sanction_date, date('Y-m-d'))
                                                        : ''; ?> <br>

                                                    <?= !empty($project->technical_sanction_amount)
                                                        ? 'Amount: ₹ ' . convertToReadableFormatData(str_replace(',', '', $project->technical_sanction_amount))
                                                        : '<span style="color:yellow;">Amount Not Updated</span>'; ?> <br>

                                                    <!-- <?php $remarkCompleted = trim((string)($project->technical_sanction_completed_remark ?? '')); ?>
                                                        <span class="remark-truncated" title="<?= $remarkCompleted ?>">
                                                            <strong>Remark:</strong> <?= $remarkCompleted ?>
                                                        </span> -->
                                                </small>

                                            <?php elseif ($project->technical_sanction == 2): ?>
                                                <!-- Technical Sanction Pending -->
                                                <strong>Pending</strong>
                                                <br>
                                                <small>
                                                    <?php $remarkPending = trim((string)($project->technical_sanction_pending_remark ?? '')); ?>
                                                    <span class="remark-truncated" title="<?= $remarkPending ?>">
                                                        <strong>Remark:</strong> <?= $remarkPending ?>
                                                    </span>
                                                </small>

                                            <?php elseif ($project->technical_sanction == 3): ?>
                                                <!-- Only Remark (Not Required case) -->
                                                <small>
                                                    <?php $remarkNR = trim((string)($project->technical_sanction_not_required_remark ?? '')); ?>
                                                    <span class="remark-truncated" title="<?= $remarkNR ?>">
                                                        <strong>Remark:</strong> <?= $remarkNR ?>
                                                    </span>
                                                </small>

                                            <?php else: ?>
                                                <!-- Technical Sanction Not Updated -->
                                                <strong>Not Updated</strong>
                                            <?php endif; ?>


                                            <?php if ($project->technical_sanction != 1): ?>
                                                <!-- DPR Status show only when TS is not completed -->
                                                <br>
                                                <?php if ($project->dpr_status == 1): ?>
                                                    DPR Under Preparation
                                                    <br>
                                                    <small>
                                                        <?= !empty($project->pro_start_date)
                                                            ? 'Start Date: ' . date('d-m-Y', strtotime($project->pro_start_date))
                                                            : 'Date Not Mentioned'; ?> <br>
                                                        <?= !empty($project->pro_start_date)
                                                            ? 'Days: ' . getDaysBetween2Dates($project->pro_start_date, date('Y-m-d'))
                                                            : ''; ?>
                                                    </small>

                                                <?php elseif ($project->dpr_status == 2): ?>
                                                    DPR Prepared
                                                    <br>
                                                    <small>
                                                        <?= !empty($project->pro_start_date)
                                                            ? 'Start Date: ' . date('d-m-Y', strtotime($project->pro_start_date))
                                                            : '<span>Start Date Not Updated</span>'; ?> <br>
                                                        <?= !empty($project->pro_start_date)
                                                            ? 'Days: ' . getDaysBetween2Dates($project->pro_start_date, date('Y-m-d'))
                                                            : ''; ?> <br>
                                                        <?= !empty($project->pro_completion_date)
                                                            ? 'Completion Date: ' . date('d-m-Y', strtotime($project->pro_completion_date))
                                                            : '<span>Completion Date Not Updated</span>'; ?> <br>
                                                        <?= !empty($project->dpr_amount)
                                                            ? 'DPR Amount: ₹ ' . convertToReadableFormatData($project->dpr_amount)
                                                            : '<span>Amount Not Updated</span>'; ?>
                                                    </small>

                                                <?php elseif ($project->dpr_status == 3): ?>
                                                    Tender without DPR

                                                <?php elseif ($project->dpr_status == 4): ?>
                                                    DPR Not Required

                                                <?php else: ?>
                                                    DPR Status: Not Updated
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </td>


                                        <!-- ===================Administrative Section=====================================-->
                                        <td data-title="Administrative Sanction"
                                            class="<?php
                                                    if ($project->administrative_sanction == 1) {
                                                        echo 'bg-green text-white'; // Green for completed
                                                    } elseif ($project->administrative_sanction == 2) {
                                                        echo 'bg-red text-white'; // Red for pending
                                                    } elseif ($project->administrative_sanction == 3) {
                                                        echo 'bg-gray text-black'; // Gray for not required
                                                    } else {
                                                        echo 'bg-red text-white'; // Default red
                                                    }
                                                    ?>">
                                            <?php if ($project->administrative_sanction == 1): ?>
                                                Completed
                                                <br>
                                                <small>
                                                    <!-- Date -->
                                                    <?php if (!empty($project->administrative_sanction_date)): ?>
                                                        Date: <?= date('d-m-Y', strtotime($project->administrative_sanction_date)) ?>
                                                    <?php else: ?>
                                                        <span style="color:yellow;">Date Not Updated</span>
                                                    <?php endif; ?>
                                                    <br>

                                                    <!-- Days -->
                                                    <?php if (!empty($project->administrative_sanction_date)): ?>
                                                        Days: <?= getDaysBetween2Dates($project->administrative_sanction_date, date('Y-m-d')) ?>
                                                    <?php endif; ?>
                                                    <br>

                                                    <!-- Amount -->
                                                    <?php if (!empty($project->administrative_sanction_amount)): ?>
                                                        Amount: ₹ <?= convertToReadableFormatData($project->administrative_sanction_amount) ?>
                                                    <?php else: ?>
                                                        <span style="color:yellow;">Amount Not Updated</span>
                                                    <?php endif; ?>


                                                    <!-- <br> <?php $remarkCompleted = trim((string)($project->administrative_sanction_completed_remark ?? '')); ?>
                                                        <span title="<?= $remarkCompleted ?>">
                                                            <strong>Remark:</strong> <?= $remarkCompleted ?>
                                                        </span> -->
                                                </small>

                                            <?php elseif ($project->administrative_sanction == 2): ?>
                                                Pending
                                                <br>
                                                <small>
                                                    <?php
                                                    if ($project->dpr_status == 2) {
                                                        echo 'DPR Completed';
                                                        if (!empty($project->pro_completion_date)) {
                                                            echo ' / Completed Date: ' . date('d-m-Y', strtotime($project->pro_completion_date));
                                                        }
                                                    } elseif ($project->dpr_status == 1) {
                                                        echo 'DPR Pending';
                                                    } elseif ($project->dpr_status == 4) {
                                                        echo 'DPR Not Required';
                                                    } else {
                                                        echo 'DPR Not Updated';
                                                    }
                                                    ?>
                                                    <br>
                                                    <?php $remarkPending = trim((string)($project->administrative_sanction_pending_remark ?? '')); ?>
                                                    <span title="<?= $remarkPending ?>">
                                                        <strong>Remark:</strong> <?= $remarkPending ?>
                                                    </span>
                                                </small>

                                            <?php elseif ($project->administrative_sanction == 3): ?>
                                                Not Required
                                                <br>
                                                <?php $remarkNR = trim((string)($project->administrative_sanction_not_required_remark ?? '')); ?>
                                                <small>
                                                    <span title="<?= $remarkNR ?>">
                                                        <strong>Remark:</strong> <?= $remarkNR ?>
                                                    </span>
                                                </small>

                                            <?php else: ?>
                                                Not Updated
                                            <?php endif; ?>
                                        </td>


                                        <!-- ===================Tender Call TD Started =====================================-->
                                        <?php
                                        $tenderClass = isset($tenderCallArr[$project->project_id]['callStatus'])
                                            ? getTenderCallStatusClass($tenderCallArr[$project->project_id]['callStatus'])
                                            : '';
                                        ?>
                                        <td data-title="<?= $this->lang->line('tendar_call') ?>" class="<?= $tenderClass ?>">
                                            <?php
                                            if (
                                                isset($tenderCallArr[$project->project_id]) &&
                                                !empty($tenderCallArr[$project->project_id]) &&
                                                trim($tenderCallArr[$project->project_id]['cntcall']) != '' &&
                                                trim($tenderCallArr[$project->project_id]['cntcall']) != '-'
                                            ) {
                                                echo $tenderCallArr[$project->project_id]['cntcall'] . "<br>";

                                                if ($tenderCallArr[$project->project_id]['callStatus'] == 1) {
                                                    echo "(Successfull)";
                                                    echo "<br><small><b>Call Status</b></small>";

                                                    // Technical Sanction
                                                    if (!empty($project->technical_evaluation_date)) {
                                                        echo "<br><small>T.E.: " . date('d-m-Y', strtotime($project->technical_evaluation_date)) . "/";
                                                        echo getDaysBetween2Dates($project->technical_evaluation_date, date('Y-m-d')) . " Days</small>";
                                                    } else {
                                                        echo "<br><small><span style='color:yellow;'>T.E. Not Updated</span></small>";
                                                    }

                                                    // Financial Evaluation
                                                    if (!empty($project->financial_evaluation_date)) {
                                                        echo "<br><small>F.E.: " . date('d-m-Y', strtotime($project->financial_evaluation_date)) . "/";
                                                        echo getDaysBetween2Dates($project->financial_evaluation_date, date('Y-m-d')) . " Days</small>";
                                                    } else {
                                                        echo "<br><small><span style='color:yellow;'>F.E. Not Updated</span></small>";
                                                    }

                                                    // Financial Sanction Date + Amount
                                                    if (!empty($project->financial_sanction_date)) {
                                                        echo "<br><small>F.S.: " . date('d-m-Y', strtotime($project->financial_sanction_date)) . "/";
                                                        echo getDaysBetween2Dates($project->financial_sanction_date, date('Y-m-d')) . " Days";

                                                        if (!empty($project->tender_financial_sanction_amount)) {
                                                            echo "<br>Amount: ₹ " . convertToReadableFormatData($project->tender_financial_sanction_amount);
                                                        } else {
                                                            echo "<br><span style='color:yellow;'>Amount Not Updated</span>";
                                                        }
                                                        echo "</small>";
                                                    } else {
                                                        echo "<br><small><span style='color:yellow;'>F.S. Not Updated</span></small>";
                                                        echo "<br><small><span style='color:yellow;'>Amount Not Updated</span></small>";
                                                    }
                                                } elseif ($tenderCallArr[$project->project_id]['callStatus'] == 0) {
                                                    echo "(Failed)";
                                                } else {
                                                    echo "(In-Progress)";
                                                    echo "<br><small><b>Call Status</b></small>";
                                                    // Technical Sanction 
                                                    if (!empty($project->technical_evaluation_date)) {
                                                        echo "<br><small>T.E.: " . date('d-m-Y', strtotime($project->technical_evaluation_date)) . "/";
                                                        echo getDaysBetween2Dates($project->technical_evaluation_date, date('Y-m-d')) . " Days</small>";
                                                    } else {
                                                        echo "<br><small><span style='color:red;'>T.E. Not Updated</span></small>";
                                                    }

                                                    // Financial Evaluation
                                                    if (!empty($project->financial_evaluation_date)) {
                                                        echo "<br><small>F.E.: " . date('d-m-Y', strtotime($project->financial_evaluation_date)) . "/";
                                                        echo getDaysBetween2Dates($project->financial_evaluation_date, date('Y-m-d')) . " Days</small>";
                                                    } else {
                                                        echo "<br><small><span style='color:red;'>F.E. Not Updated</span></small>";
                                                    }

                                                    // Financial Sanction Date + Amount
                                                    if (!empty($project->financial_sanction_date)) {
                                                        echo "<br><small>F.S.: " . date('d-m-Y', strtotime($project->financial_sanction_date)) . "/";
                                                        echo getDaysBetween2Dates($project->financial_sanction_date, date('Y-m-d')) . " Days";

                                                        if (!empty($project->tender_financial_sanction_amount)) {
                                                            echo "<br>Amount: ₹ " . convertToReadableFormatData($project->tender_financial_sanction_amount);
                                                        } else {
                                                            echo "<br><span style='color:red;'>Amount Not Updated</span>";
                                                        }
                                                        echo "</small>";
                                                    } else {
                                                        echo "<br><small><span style='color:red;'>F.S. Not Updated</span></small>";
                                                        echo "<br><small><span style='color:red;'>Amount Not Updated</span></small>";
                                                    }
                                                }
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </td>
                                        <!-- ========================Vendor (Contractor) Onboard===================================== -->
                                        <?php
                                        // Set class based on conditions
                                        $tdClass = ' bg-gray text-black ';


                                        if ($project->vender_onboard == 1) {
                                            $tdClass .= 'bg-light-green text-black ';
                                        }
                                        if ($project->agreement_signed == 1) {
                                            $tdClass .= 'bg-medium-green text-white ';
                                        }
                                        if ($project->work_order_issued == 1) {
                                            $tdClass .= 'bg-dark-green text-white ';
                                        }

                                        // Clean agreement amount for formatting
                                        $agAmount = (int) str_replace(',', '', (string)$project->agreement_amount);
                                        ?>

                                        <td class="<?= trim($tdClass) ?>">
                                            <!-- Vendor Onboard -->
                                            <?= ($project->vender_onboard == 1) ? 'Yes' : 'No'; ?>
                                            <br>
                                            <small>Vendor Name: <?= $project->vendor_name ?></small>
                                            <?php if ($project->vender_onboard == 0): ?>
                                                <small>
                                                    <span class="remark-truncated"
                                                        title="<?= htmlspecialchars((string)$project->vender_onboard_no_remark, ENT_QUOTES, 'UTF-8') ?>">
                                                        Vendor Onboard Remark : <?= (string)$project->vender_onboard_no_remark ?>
                                                    </span>
                                                </small>
                                            <?php endif; ?>

                                            <?php
                                            // LOI
                                            if ($project->loi_issued == 1) {
                                                if (!empty($project->loi_date)) {
                                                    echo "<br><small><strong>LOI:</strong> " . date('d-m-Y', strtotime($project->loi_date)) . "</small>";
                                                } else {
                                                    echo "<small><strong>LOI:</strong> <span style='color:yellow;'>Not Updated</span></small>";
                                                }
                                                // echo '<small><span class="remark-truncated " 
                                                //         title="'.htmlspecialchars((string)$project->loi_issued_yes_remark, ENT_QUOTES, 'UTF-8').'">
                                                //         Remark : '.(string)$project->loi_issued_yes_remark.'</span></small>';
                                            } else {
                                                echo '<small><span class="remark-truncated" 
                                                                title="' . htmlspecialchars((string)$project->loi_issued_no_remark, ENT_QUOTES, 'UTF-8') . '">
                                                            LOI Remark : ' . (string)$project->loi_issued_no_remark . '</span></small>';
                                            }

                                            // Agreement
                                            if ($project->agreement_signed == 1) {
                                                if (!empty($project->agreement_date)) {
                                                    echo "<br><small><strong>Agreement:</strong> " . date('d-m-Y', strtotime($project->agreement_date)) . "<br>";
                                                    if (!empty($agAmount)) {
                                                        echo "₹" . convertToReadableFormatData($agAmount);
                                                    } else {
                                                        echo "<span style='color:yellow;'>Amount Not Updated</span>";
                                                    }
                                                    echo "</small>";
                                                } else {
                                                    echo "<br><small><strong>Agreement:</strong> <span style='color:yellow;'>Not Updated</span></small>";
                                                }
                                                // echo '<small><span class="remark-truncated" 
                                                //         title="'.htmlspecialchars((string)$project->agreement_signed_yes_remark, ENT_QUOTES, 'UTF-8').'">
                                                //         Remark : '.(string)$project->agreement_signed_yes_remark.'</span></small>';
                                            } else {
                                                echo '<small><span class="remark-truncated" 
                                                                title="' . htmlspecialchars((string)$project->agreement_signed_no_remark, ENT_QUOTES, 'UTF-8') . '">
                                                            Agreement Signed Remark : ' . (string)$project->agreement_signed_no_remark . '</span></small>';
                                            }

                                            // Work Order
                                            if ($project->work_order_issued == 1) {
                                                if (!empty($project->work_order_issued_date)) {
                                                    echo "<br><small><strong>Work Order:</strong> " . date('d-m-Y', strtotime($project->work_order_issued_date)) . "</small>";
                                                } else {
                                                    echo "<br><small><strong>Work Order:</strong> <span style='color:yellow;'>Not Updated</span></small>";
                                                }
                                                // echo '<small><span class="remark-truncated" 
                                                //         title="'.htmlspecialchars((string)$project->work_order_issued_yes_remark, ENT_QUOTES, 'UTF-8').'">
                                                //         Remark : '.(string)$project->work_order_issued_yes_remark.'</span></small>';
                                            } else {
                                                echo '<small><span class="remark-truncated" 
                                                                title="' . htmlspecialchars((string)$project->work_order_issued_no_remark, ENT_QUOTES, 'UTF-8') . '">
                                                            Work order Issued Remark : ' . (string)$project->work_order_issued_no_remark . '</span></small>';
                                            }
                                            ?>
                                        </td>
                                        <?php
                                        // $planStatus = isProjectPlanReady($project->project_id); // 'Yes' or 'No' is_projectPlan
                                        $planClass = '';
                                        // Apply classes based on your logic
                                        if ($project->is_projectPlan == 'Yes') {
                                            $planClass = 'bg-green text-white';
                                        } elseif ($project->is_projectPlan == 'No' && $project->vender_onboard == 1) {
                                            $planClass = 'bg-red text-white';
                                        } elseif ($project->is_projectPlan == 'No' && $project->vender_onboard == 0) {
                                            $planClass = 'bg-gray text-black';
                                        }
                                        ?>

                                        <td data-title="<?= $this->lang->line('project_br_plan') ?>" class="text-center <?= $planClass ?>">
                                            <?= $project->is_projectPlan ?>

                                            <?php if ($project->is_projectPlan == 'No' && $project->vender_onboard == 1): ?>
                                                <br><small><strong>LOI Date :</strong> <?= !empty($project->loi_date) ? date('d-m-Y', strtotime($project->loi_date)) : '' ?>
                                                </small>
                                            <?php endif; ?>
                                            <br> <small>Total Task: <?= $project->total_tasks; ?> </small>
                                            <br> <small>Total Activity: <?= $project->total_activities; ?></small>
                                            <br> <a href="<?= base_url('Dashboard/downloadProjectPlanView/' . encrypt($project->project_id)); ?>" class="<?= $planClass ?>">
                                                <i class="fas fa-download"></i><span class="">Project Plan</span></a>

                                        </td>
                                        <td><?= (isset($project->kmlProjectCount) && $project->kmlProjectCount > 0) ? $project->kmlProjectCount : 'Not Uploaded'; ?></td>

                                        <?php
                                        $ddStatus = get_design_drawing_summary($project->project_id);


                                        $ddClass = '';
                                        $ddText = '';

                                        if ($ddStatus->total_drawings == 0 && ($project->work_order_issued == '' || $project->work_order_issued == 0)) {
                                            $ddClass = 'bg-gray 1';
                                            $ddText = 'Not Applicable';
                                        } else if (empty($ddStatus) && $project->work_order_issued == 1) {
                                            $ddClass = 'bg-red text-white 2';
                                            $ddText = 'Not Updated';
                                        } else if ($ddStatus->total_drawings == 0) {
                                            $ddClass = 'bg-red text-white 3';
                                            $ddText = 'Not Updated';
                                        }
                                        // Condition 1: $ddStatus->status_counts['Approved'] == $ddStatus->total_drawings →  Green
                                        elseif ($ddStatus->status_counts['Approved'] == $ddStatus->total_drawings) {
                                            $ddClass = 'bg-green text-white 4';
                                        }
                                        // Condition 2: Approved > 0 → Light Green
                                        elseif ($ddStatus->status_counts['Approved'] > 0) {
                                            $ddClass = 'bg-light-green text-white 5';
                                        }
                                        // Condition 3: Not Updated > 0 OR Rejected > 0 → Red
                                        // elseif ($ddStatus->status_counts['Not Updated'] > 0 || $ddStatus->status_counts['Rejected'] > 0) {
                                        //     $ddClass = 'bg-red text-white 6';
                                        // }

                                        // Condition 4: Submitted > 0 OR Approval Pending > 0 → Yellow
                                        elseif ($ddStatus->status_counts['Submitted'] > 0 || $ddStatus->status_counts['Approval Pending'] > 0) {
                                            $ddClass = 'bg-yellow 7';
                                        }

                                        ?>
                                        <td data-title="Design/Drawing Status" class="text-center <?= $ddClass ?>">

                                            <?= $ddText ?>
                                            <?php
                                            if ($ddStatus->total_drawings > 0) {
                                                foreach ($ddStatus->status_counts as $ddstatuskey => $ddstatusVal) { ?>
                                                    <span class="viewDesignDrawingBtn text-link-bt"
                                                        data-title_label='Design/Drawing List'
                                                        data-toggle="modal"
                                                        data-target="#dynamicModal"
                                                        data-projectid="<?= $project->project_id; ?>"
                                                        data-ddstatustype="<?= $ddstatuskey; ?>">
                                                        <p> <strong><?= $ddstatuskey; ?>:</strong><?= $ddstatusVal; ?></p>
                                                    </span>
                                            <?php }
                                            } ?>
                                        </td>
                                        <!--========================== Project Photo =========================-->
                                        <?php
                                        // $photoInfo = get_last_photo_info($project->project_id); // अब ये last_date और total_photos दोनों देगा
                                        $photoInfo = $project->photoInfo;
                                        $lastPhotoDate = $photoInfo['last_date'];
                                        $totalPhotos = $photoInfo['total_photos'];
                                        if ($project->work_order_issued == 0) {
                                            $bgClass = 'bg-gray';
                                            $text = '';
                                        } else
                                                if (empty($lastPhotoDate)) {
                                            $bgClass = 'bg-red';
                                            $text = 'Photo not uploaded';
                                        } else {
                                            // Days difference function से
                                            $daysDiff = getDaysBetween2Dates($lastPhotoDate, date('Y-m-d'));
                                            // Formatted date
                                            $dateFormatted = date('d M Y', strtotime($lastPhotoDate));
                                            // Text prepare
                                            $text  = "<strong>Last Updated:</strong> {$dateFormatted}";
                                            $text .= "<br>({$daysDiff} Days Back)";
                                            $text .= "<br><strong>Total Photos:</strong> {$totalPhotos}";
                                            // Background class according to days
                                            if ($daysDiff > 8) {
                                                $bgClass = 'bg-yellow';
                                            } else {
                                                $bgClass = 'bg-green';
                                            }
                                            // View All button
                                            $text .= "<br><div class='action-btn-ic view-all-bt mt-1'>
                                                                <span class='viewPhotosBtn text-link-bt' 
                                                                    data-projectid='{$project->project_id}' 
                                                                    data-toggle='modal' 
                                                                    data-title_label='Project Photo & Video' 
                                                                    data-target='#dynamicModal'>
                                                                    <i class='fas fa-eye'></i> View All
                                                                </span>
                                                            </div>";
                                        }
                                        ?>

                                        <td class="<?= $bgClass; ?>">
                                            <?= $text; ?>
                                        </td>

                                        <!--=============================== sanctioned_amount ================================-->

                                        <td data-title="<?= $this->lang->line('sanctioned_amount') ?> / (<?= $this->lang->line('inr') ?>)" class="text-center">
                                            <?php
                                            if ($project->pro_group_type != 2) {
                                                if ((float)$project->mantri_sanctioned_amount > 0 && $project->mantri_sanctioned_amount != '') {
                                                    echo ((!empty($project->mantri_sanctioned_amount) || $project->mantri_sanctioned_amount === '0')
                                                        ? number_format((float)$project->mantri_sanctioned_amount / 10000000, 2, '.', '') . ' Cr'
                                                        : '0.00 Cr');
                                                } elseif ((float)$project->cs_sanctioned_amount > 0 && $project->cs_sanctioned_amount != '') {
                                                    echo ((!empty($project->cs_sanctioned_amount) || $project->cs_sanctioned_amount === '0')
                                                        ? number_format((float)$project->cs_sanctioned_amount / 10000000, 2, '.', '') . ' Cr'
                                                        : '0.00 Cr');
                                                } elseif ((float)$project->proposed_tentative_cost > 0  && $project->proposed_tentative_cost != '') {
                                                    echo ((!empty($project->proposed_tentative_cost) || $project->proposed_tentative_cost === '0')
                                                        ? number_format((float)$project->proposed_tentative_cost / 10000000, 2, '.', '') . ' Cr'
                                                        : '0.00 Cr');
                                                }
                                            } else {
                                                echo '-';
                                            }

                                            ?></td>

                                        <!-- =============================physical_progress ==================================-->
                                        <?php
                                        $actualProgress = isset($progressArr[$project->project_id]['physical_progress']) && $progressArr[$project->project_id]['physical_progress'] !== ''
                                            ? $progressArr[$project->project_id]['physical_progress'] : 0;

                                        $expectedProgress = isset($progressArr[$project->project_id]['requiredPhysicalPercentage']) && $progressArr[$project->project_id]['requiredPhysicalPercentage'] !== ''
                                            ? $progressArr[$project->project_id]['requiredPhysicalPercentage'] : 0;

                                        // Default
                                        $tdClass = '';
                                        $tdText  = 'Actual Till Date: ' . $actualProgress . '%<br>Exp.: ' . $expectedProgress . '%';

                                        // Extra condition for loi_issued
                                        if ($expectedProgress == 0) {


                                            if ($project->work_order_issued == 0) {
                                                $tdClass = 'bg-gray text-black'; // Gray

                                            } else  if ($project->work_order_issued == 1) {
                                                $tdClass = 'bg-red text-white'; // Red

                                            } else if ($project->loi_issued == 0) {
                                                $tdClass = 'bg-gray text-black'; // Gray
                                                $tdText  = '';
                                            } else if ($project->loi_issued == 1) {
                                                $tdClass = 'bg-red text-white'; // Red

                                            }
                                        } elseif ($project->work_order_issued == 0) {
                                            $tdClass = 'bg-gray text-black'; // Gray

                                        } elseif ($actualProgress < $expectedProgress) {
                                            $tdClass = 'bg-red text-white'; // Red
                                        } elseif ($actualProgress == $expectedProgress) {
                                            $tdClass = 'bg-light-green text-black'; // Light green
                                        } elseif ($actualProgress > $expectedProgress) {
                                            $tdClass = 'bg-dark-green text-white'; // Dark green
                                        }
                                        ?>

                                        <td class="<?= $tdClass ?>" data-title="<?= $this->lang->line('physical_progress') ?> %"> <?= $tdText ?></td>

                                        <!-- =============================financial_progress ==================================-->


                                        <td data-title="<?= $this->lang->line('financial_progress') ?> %">
                                            <?= !empty($project->financial_progress) ? $project->financial_progress : '0'; ?>%
                                            <?php $fsProgressAmount =  !empty($project->fund_disbursed) ? '₹' . convertToReadableFormatData($project->fund_disbursed) : ''; ?>
                                            <?= '<br>' . $fsProgressAmount . ' Cr.'; ?>
                                        </td>

                                        <!-- =============================expected_completion_date ==================================-->

                                        <?php
                                        $actual_end_date = !empty($progressArr[$project->project_id]['actual_end_date'])
                                            ? $progressArr[$project->project_id]['actual_end_date'] : 0;

                                        $Planned_end_date = !empty($progressArr[$project->project_id]['Planned_end_date'])
                                            ? $progressArr[$project->project_id]['Planned_end_date'] : 0;
                                        ?>

                                        <td data-title="Completion Date">
                                            <?php if ($project->is_projectPlan == 'Yes') { ?>

                                                <!-- Planned Completion Date -->
                                                <strong>Planned Completion Date:</strong>
                                                <?php if (!empty($actual_end_date)) { ?>
                                                    <?= date('d-m-Y', strtotime($actual_end_date)); ?>
                                                    <?= getDaysBetween2Dates($actual_end_date, date('Y-m-d')); ?> Days
                                                <?php } else { ?>
                                                    <span style="color:red;">Not Available</span>
                                                <?php } ?>

                                                <br>

                                                <!-- Expected Completion Date -->
                                                <strong>Expected Completion Date:</strong>
                                                <?php if (!empty($Planned_end_date)) { ?>
                                                    <?= date('d-m-Y', strtotime($Planned_end_date)); ?>
                                                    <?= getDaysBetween2Dates($Planned_end_date, date('Y-m-d')); ?> Days
                                                <?php } else { ?>
                                                    <span style="color:red;">Not Available</span>
                                                <?php } ?>

                                            <?php } else { ?>

                                                <!-- Only Expected Completion Date from Basic Info -->
                                                <strong>Expected Completion Date:</strong>
                                                <?php if (!empty($Planned_end_date)) { ?>
                                                    <?= date('d-m-Y', strtotime($Planned_end_date)); ?>
                                                    <br>
                                                    <?= getDaysBetween2Dates($Planned_end_date, date('Y-m-d')); ?> Days
                                                <?php } else { ?>
                                                    <span style="color:red;">Not Available</span>
                                                <?php } ?>

                                            <?php } ?>
                                        </td>


                                        <!-- ==================================Manpower & Machinery===================================-->
                                        <?php

                                        $mp_data = $project->mp_data;
                                        // Default cell style
                                        $cellStyle = '';
                                        if (!empty($project->physical_progress) && $project->physical_progress > 0) {
                                            if (empty($mp_data) || (empty($mp_data->no_of_manpower) && empty($mp_data->no_of_machinery))) {
                                                $cellStyle = 'background-color: red; color: white;'; // red background
                                            }
                                        }
                                        ?>
                                        <td data-title="Manpower Machinery" style="<?= $cellStyle ?>">
                                            <?php
                                            if (!empty($mp_data)) {
                                                echo "<strong>Date:</strong> " . date('d-m-Y', strtotime($mp_data->manpower_machinery_date)) . "<br>";
                                                echo "<strong>Manpower:</strong> " . $mp_data->no_of_manpower . "<br>";
                                                echo "<strong>Machinery:</strong> " . $mp_data->no_of_machinery . "<br>";
                                                echo '<div class="action-btn-ic view-all-bt mt-1">
                                                                <span class="viewManpowerBtn text-link-bt" 
                                                                    data-projectid="' . $project->project_id . '" 
                                                                    data-toggle="modal" 
                                                                    data-title_label="Manpower & Machinery" 
                                                                    data-target="#dynamicModal">
                                                                    <i class="fas fa-eye"></i> View All
                                                                </span>
                                                            </div>';
                                            } else {
                                                echo "No data available";
                                            }
                                            ?>
                                        </td>
                                        <!--================================NOC & Dependency==================================-->
                                        <?php $nocData = getProjectNocStatusCount($project->project_id); ?>
                                        <td data-title="NOC">
                                            <a href="javascript:void(0);"
                                                class="viewNocDetail text-red"
                                                data-projectid="<?= $project->project_id ?>"
                                                data-status="0"
                                                data-title_label="Pending NOCs">
                                                <strong>Pending:</strong> <?= $nocData['pending'] ?? 0 ?>
                                            </a><br>

                                            <a href="javascript:void(0);"
                                                class="viewNocDetail text-green"
                                                data-projectid="<?= $project->project_id ?>"
                                                data-status="1"
                                                data-title_label="Completed NOCs">
                                                <strong>Completed:</strong> <?= $nocData['completed'] ?? 0 ?>
                                            </a><br>

                                            <a href="javascript:void(0);"
                                                class="viewNocDetail"
                                                data-projectid="<?= $project->project_id ?>"
                                                data-status="all"
                                                data-title_label="All NOCs">
                                                <strong>Total:</strong> <?= $nocData['total'] ?? 0 ?>
                                            </a>
                                        </td>


                                        <!--================================inspection ==================================-->
                                        <?php $inspectionData = getProjectInspectionSummary($project->project_id);
                                        // print_r($inspectionData);
                                        ?>
                                        <td data-title="Inspections">
                                            <a href="javascript:void(0);"
                                                class="viewInspectionDetail text-red"
                                                data-projectid="<?= $project->project_id ?>"
                                                data-status="0"
                                                data-title_label="Pending Inspections">
                                                <strong>Pending:</strong> <?= $inspectionData['pending'] ?? 0 ?>
                                            </a><br>

                                            <a href="javascript:void(0);"
                                                class="viewInspectionDetail text-green"
                                                data-projectid="<?= $project->project_id ?>"
                                                data-status="1"
                                                data-title_label="Completed Inspections">
                                                <strong>Completed:</strong> <?= $inspectionData['completed'] ?? 0 ?>
                                            </a><br>

                                            <!-- <a href="javascript:void(0);"
                                                class="viewInspectionDetail"
                                                data-projectid="<?= $project->project_id ?>"
                                                data-status="all"
                                                data-title_label="All Inspections">
                                                <strong>Total:</strong> <?= $inspectionData['total'] ?? 0 ?>
                                                </a> -->
                                        </td>

                                        <!--================================Lokarpan & Bhoomipoojan ==================================-->
                                        <?php $bhoomiRecords = getProjectBhoomiRecords($project->project_id, $this); ?>

                                        <td>
                                            <?php
                                            if (!empty($bhoomiRecords)) {
                                                foreach ($bhoomiRecords as $rec) {
                                                    // Event label
                                                    $label = ($rec->event_type == 1) ? 'Bhoomipujan' : 'Lokarpan';

                                                    // Date
                                                    $date = !empty($rec->event_date) ? date('d-m-Y', strtotime($rec->event_date)) : '-';

                                                    // Status
                                                    $status = '<span style="color:red;">Pending</span>';
                                                    if ($rec->status == 1) {
                                                        $status = '<span style="color:red;">Pending</span>';
                                                    } elseif ($rec->status == 2) {
                                                        $status = '<span style="color:green;">Completed</span>';
                                                    }

                                                    // Output in <p> tag
                                                    echo "<p><strong>$label:</strong> $date $status</p>";
                                                }
                                            } else {
                                                echo '<p>No records found</p>';
                                            }
                                            ?>
                                        </td>


                                        <td data-title="<?= $this->lang->line('remark_letest') ?>">
                                            <?php
                                            if (!empty($projectRemark) && !empty($projectRemark->project_remark)) { ?>
                                                <span class="truncate" title="<?= $projectRemark->project_remark; ?>">
                                                    <?php echo substr($projectRemark->project_remark, 0, 800); ?>
                                                </span>
                                            <?php   } ?>
                                        </td>

                                        <!-- <td><//?= isset($progressArr[$project->project_id]['physical_progress']) && $progressArr[$project->project_id]['physical_progress'] !== ''
                                                ? $progressArr[$project->project_id]['physical_progress']
                                                : '-'; ?>
                                        </td>

                                        <td>
                                            <//?= isset($progressArr[$project->project_id]['financial_progress']) && $progressArr[$project->project_id]['financial_progress'] !== ''
                                                ? $progressArr[$project->project_id]['financial_progress']
                                                : '-'; ?>
                                        </td> -->
                                        <td data-title="Latest Updated" class="text-center 
                                                <?php
                                                if (!empty($project->updated_on)) {
                                                    $daysCount = getDaysBetween2Dates($project->updated_on, date('Y-m-d'));
                                                    echo ($daysCount > 8) ? 'bg-red text-white' : 'bg-green text-white';
                                                } else {
                                                    echo 'bg-red';
                                                }
                                                ?>
                                            ">
                                            <?php if (!empty($project->updated_on)): ?>
                                                <?= date('d-m-Y H:i', strtotime($project->updated_on)); ?>
                                                <br>
                                                <?php
                                                $daysCount = getDaysBetween2Dates($project->updated_on, date('Y-m-d'));
                                                echo ($daysCount > 8)
                                                    ? "<span style='color:white;'>{$daysCount} Days Back</span>"
                                                    : "<span style='color:white;'>{$daysCount} Days Back</span>";
                                                ?>
                                            <?php else: ?>
                                                -
                                                <br>
                                                <span style="color:white;">No Update</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                            <?php $i++;
                                }
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="table-top-row mb-2">
                <?php
                //  print_data($projectDetailsData);die;
                if ($projectDetailsData->is_projectPlan == 'Yes') {
                    $dates          = array_column($progressData, 'progress_date');
                    $actualProgress = array_map('floatval', array_column($progressData, 'actual_progress'));
                    $expectedProgress = array_map('floatval', array_column($progressData, 'expected_progress')); ?>

                    <?php
                    $projCostCheck = 0;
                    if (!empty($proDetails->mantri_sanctioned_amount) && $proDetails->mantri_sanctioned_amount > 0) {
                        $projCostCheck = $proDetails->mantri_sanctioned_amount;
                    } elseif (!empty($proDetails->cs_sanctioned_amount) && $proDetails->cs_sanctioned_amount > 0) {
                        $projCostCheck = $proDetails->cs_sanctioned_amount;
                    } elseif (!empty($proDetails->proposed_tentative_cost) && $proDetails->proposed_tentative_cost > 0) {
                        $projCostCheck = $proDetails->proposed_tentative_cost;
                    }
                    ?>
                    <div class="project-review-dt">
                        <div class="project-progress-dt---  project-review-details-left">
                            <p>
                                <i class="fas fa-calendar-alt"></i>
                                <strong>Duration of Project:</strong>
                                <span class="project-title__name">
                                    <?= (!empty($proDetails->project_start_date) && $proDetails->project_start_date != '' && $proDetails->project_start_date != '0000-00-00') ? date('d-m-Y', strtotime($proDetails->project_start_date)) : '' ?>
                                    &nbsp;to&nbsp;
                                    <?= (!empty($proDetails->project_completion_date) && $proDetails->project_completion_date != '' && $proDetails->project_completion_date != '0000-00-00') ? date('d-m-Y', strtotime($proDetails->project_completion_date)) : '' ?>
                                </span>
                                <span class="separator">|</span>
                                <i class="fas fa-coins"></i>
                                <strong>Project Cost:</strong>
                                <span class="project-title__name"><?= convertToReadableFormatData($projCostCheck) ?></span>
                            </p>
                            <p>
                                <i class="fas fa-chart-line"></i>
                                <strong>Actual Progress:</strong>
                                <span class="project-title__name"><?= (!empty($actualProgressText) && $actualProgressText > 0) ? number_format($actualProgressText, 2) . '%' : '0' ?></span>
                                <span class="separator">|</span>
                                <i class="fas fa-bullseye"></i>
                                <strong>Expected Progress:</strong>
                                <span class="project-title__name"><?= (!empty($expectedProgressText) && $expectedProgressText > 0) ? number_format($expectedProgressText, 2) . '%' : '0' ?></span>
                                <span class="separator">|</span>
                                <i class="fas fa-clock"></i>
                                <strong>Expected End Date:</strong>
                                <span class="project-title__name">

                                    <?php if (!empty($expectedEndDateValue) && $expectedEndDateValue != '') {
                                        if (strtotime($expectedEndDateValue) > strtotime('2027-12-31')) {
                                            echo  '<span style="color:red;" class="link-view pending-blink">' . date('d-m-Y', strtotime($expectedEndDateValue)) . '</span>';
                                        } else {
                                            echo  date('d-m-Y', strtotime($expectedEndDateValue));
                                        }
                                    } else {
                                        '';
                                    }  ?>
                                </span>
                            </p>
                        </div>
                        <div class="project-review-status">
                            <ul class="list-details-preview">

                                <!-- Project Plan Approval Status -->
                                <?php
                                $planApprovalDetails = getProjectPlanApprovalDetails($projectDetailsData->project_id);

                                if (!empty($planApprovalDetails)) {

                                    if ($planApprovalDetails->project_plan_status == 1) { ?>

                                        <li>
                                            <span class="update_icon">
                                                <i class="fas fa-check-circle text-success"></i>
                                                <strong class="blink-success approved-by">Project Plan Approved:</strong>
                                            </span>
                                            <span class="update__time">
                                                <?= getUserNameById($planApprovalDetails->verified_by) ?>
                                                <?= ($planApprovalDetails->verified_on && $planApprovalDetails->verified_on != '0000-00-00')
                                                    ? '(' . date('d-m-Y', strtotime($planApprovalDetails->verified_on)) . ')'
                                                    : '' ?>
                                            </span>
                                        </li>

                                    <?php } elseif ($planApprovalDetails->project_plan_status == 0) { ?>

                                        <li class="">
                                            <span class="update_icon">
                                                <i class="fas fa-times-circle text-danger"></i>
                                                <strong class="blink-text">Project Plan Not Verified:</strong>
                                            </span>
                                            <span class="update__time">
                                                <?= getUserNameById($planApprovalDetails->verified_by) ?>
                                                <?= ($planApprovalDetails->verified_on && $planApprovalDetails->verified_on != '0000-00-00')
                                                    ? '(' . date('d-m-Y', strtotime($planApprovalDetails->verified_on)) . ')'
                                                    : '' ?>
                                            </span>
                                        </li>

                                    <?php }
                                } else { ?>
                                    <li>
                                        <span class="update_icon ">
                                            <i class="fas fa-times-circle text-danger"></i>
                                            <strong class="blink-text">Project Plan Not Verified</strong>
                                        </span>
                                    </li>

                                <?php } ?>



                                <!-- Project Progress Last Updated -->
                                <?php
                              
                                if (!empty($projectProgressDetails)) { ?>
                                    <li>
                                        <span class="update_icon">
                                            <i class="fas fa-history text-danger"></i>
                                            <strong class="blink-text">Last Progress Updated On:</strong>
                                        </span>
                                        <span class="update__time">
                                            <?= getUserNameById($projectProgressDetails->updated_by) ?>
                                            <?= ($projectProgressDetails->updated_on && $projectProgressDetails->updated_on != '0000-00-00')
                                                ? '(' . date('d-m-Y', strtotime($projectProgressDetails->updated_on)) . ')'
                                                : '' ?>
                                        </span>
                                    </li>

                                <?php } ?>

                            </ul>

                        </div>
                    </div>

                    <select id="viewMode" class="form-select mb-2">
                        <option value="daily" >Daily</option>
                        <option value="weekly" selected>Weekly</option>
                        <option value="monthly">Monthly</option>
                    </select>
                    <div id="progressChart" style="width:100%; height:400px;"></div>


                <?php } else if ($projectDetailsData->is_projectPlan == 'No') {
                    $messagesProjectPlan = '';
                    $today = date('Y-m-d');

                    if (!empty($projectDetailsData->work_order_issued) && $projectDetailsData->work_order_issued == 1) {
                        if (!empty($projectDetailsData->work_order_issued_date) && $projectDetailsData->work_order_issued_date != '0000-00-00') {
                            $workOrderDate = new DateTime($projectDetailsData->work_order_issued_date);
                            $daysPassed = getDaysBetween2Dates($projectDetailsData->work_order_issued_date, $today);
                            $messagesProjectPlan = "No Project Plan Created. {$daysPassed} Days have passed since Work Order was issued.";
                        } else {
                            $messagesProjectPlan = "No Project Plan Created. Work Order Issued (No Date Mentioned).";
                        }
                    } else if (!empty($projectDetailsData->agreement_signed) && $projectDetailsData->agreement_signed == 1) {
                        if (!empty($projectDetailsData->agreement_date) && $projectDetailsData->agreement_date != '0000-00-00') {
                            $agreementDate = new DateTime($projectDetailsData->agreement_date);
                            $daysPassed = getDaysBetween2Dates($projectDetailsData->agreement_date, $today);
                            $messagesProjectPlan = "No Project Plan Created. {$daysPassed} Days have passed since Agreement was signed.";
                        } else {
                            $messagesProjectPlan = "No Project Plan Created. Agreement Signed (No Date Mentioned).";
                        }
                    }

                    // 🔹 Priority 3 → LOI (only if above 2 not issued)
                    else if (!empty($projectDetailsData->loi_issued) && $projectDetailsData->loi_issued == 1) {
                        if (!empty($projectDetailsData->loi_date) && $projectDetailsData->loi_date != '0000-00-00') {
                            $loiDate = new DateTime($projectDetailsData->loi_date);
                            $daysPassed = getDaysBetween2Dates($projectDetailsData->loi_date, $today);
                            $messagesProjectPlan = "No Project Plan Created. {$daysPassed} Days have passed since LOI was issued.";
                        } else {
                            $messagesProjectPlan = "No Project Plan Created. LOI Issued (No Date Mentioned).";
                        }
                    } else {

                        $messagesProjectPlan = "No Project Plan Created";
                    }

                ?>

                    <div class="alert alert-danger m-0" role="alert">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span class="blink-text"><?= $messagesProjectPlan; ?></span>
                    </div>
                <?php } ?>
            </div>
            <!-- Project Plan Area -->
            <div class="review-project-plan mb-2">
                <?= $reviewHtml ?>
            </div>
            <!-- ./Project Plan Area -->

            <div class="details-card-view list-view-dt-grid avlokclassOne">
                <div class="row">
                    <!-- #---------Photo & video List-------------- -->

                    <div class="col-lg-6 col-sm-12">
                        <div class="zoom-section" id="photosZoomSection">
                            <div class="card simastha-card-light doc-card-h">
                                <div class="card-header">
                                    <h2 class="card-title"><i class="fas fa-images"></i><?= $this->lang->line('project_related_photo') ?></h2>
                                    <button class="zoom-toggle" id="photosZoomBtn">
                                        <i class="fa fa-expand" id="photosZoomIcon"></i>
                                    </button>
                                </div>
                                <div class="card-body zoom-content">
                                    <div class="lightbox-gallery">
                                        <?php if (!empty($combined_media)): ?>
                                            <?php foreach ($combined_media as $media): ?>

                                                <?php
                                                $fileUrl  = $media->file_url;
                                                $title    = htmlspecialchars($media->file_title ?? '');
                                                $created  = !empty($media->created_on) ? date('d M Y', strtotime($media->created_on)) : '';
                                                $caption  = "<strong>{$title}</strong><br><small>Created on: {$created}</small>";

                                                $isImage = ($media->media_type === 'image');
                                                $isVideo = ($media->media_type === 'video');
                                                ?>
                                                <?php if ($isImage): ?>
                                                    <!-- IMAGE LIGHTBOX -->
                                                    <a href="<?= $fileUrl; ?>"
                                                        class="glightbox"
                                                        data-gallery="project-gallery"
                                                        data-title="<?= $caption; ?>">
                                                        <img src="<?= $fileUrl; ?>" alt="<?= $title; ?>" class="img-thumbnail" />
                                                    </a>

                                                <?php elseif ($isVideo): ?>
                                                    <!-- VIDEO LIGHTBOX -->
                                                    <a href="<?= $fileUrl; ?>"
                                                        class="glightbox video__preview"
                                                        data-gallery="project-gallery"
                                                        data-type="video"
                                                        data-title="<?= $caption; ?>">
                                                        <div class="video-view">
                                                            <video width="100%" height="200" muted preload="metadata">
                                                                <source src="<?= $fileUrl; ?>" type="video/mp4">
                                                            </video>
                                                            <i class="fas fa-play-circle"></i>
                                                        </div>
                                                    </a>
                                                <?php endif; ?>


                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <li>
                                                <p class="text-danger text-center m-0">No media found.</p>
                                            </li>
                                        <?php endif; ?>


                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- #---------Remark List-------------- -->

                    <div class="col-lg-6 col-sm-12">
                        <div class="zoom-section" id="remarksZoomSection">
                            <div class="card simastha-card-light">
                                <div class="card-header">
                                    <h2 class="card-title"><i class="fas fa-clipboard-list"></i><?= $this->lang->line('project_remark') ?></h2>
                                    <button class="zoom-toggle" id="remarksZoomBtn">
                                        <i class="fa fa-expand" id="remarksZoomIcon"></i>
                                    </button>
                                </div>
                                <div class="card-body zoom-content grid-view-li">
                                    <div class="table-responsive scroll-bar-table mobile-table-view">
                                        <table class="table table-sm table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th><?= $this->lang->line('s_no') ?></th>
                                                    <th><?= $this->lang->line('project_remark') ?></th>
                                                    <th><?= $this->lang->line('date') ?></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (isset($remarksList) && !empty($remarksList)) {
                                                    foreach ($remarksList as $key => $remark) {
                                                        if (!empty($remark->project_remark)) { ?>
                                                            <tr>
                                                                <td><?= $key + 1 ?></td>
                                                                <td><?= $remark->project_remark ?></td>
                                                                <td><?= date('d-m-Y', strtotime($remark->created_date)) ?></td>
                                                            </tr>
                                                <?php   }
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='3'  class='text-center'>No record found!</td><tr>";
                                                } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- #---------Physical Progress List-------------- -->

                    <?php /* ?>

                    <div class="col-lg-6 col-sm-12">
                        <div class="card simastha-card-light">
                            <div class="card-header d-flex justify-content-between">
                                <h2 class="card-title"><i class="fas fa-chart-line"></i> Progress</h2>
                            </div>
                            <div class="card-body grid-view-li">
                                <?php
                                $actual = '0.00';
                                $required = '0.00';
                                $difference = '0.00';
                                $expectedDate = 'N/A';
                                $actualBarClass = '';

                                if (!empty($currentProjectData) && isset($currentProjectData[0])) {
                                    $actualVal = (!empty($actualProgressText) && $actualProgressText > 0) ? number_format($actualProgressText, 2) . '%' : '0';
                                    $requiredVal = (!empty($expectedProgressText) && $expectedProgressText > 0) ? number_format($expectedProgressText, 2) . '%' : '0';
                                    $expectedEndDate = $currentProjectData[0]['expectedEndDateValue'] ?? null;

                                    $actual = (!empty($actualProgressText) && $actualProgressText > 0) ? number_format($actualProgressText, 2) . '%' : '0';

                                    $required = (!empty($expectedProgressText) && $expectedProgressText > 0) ? number_format($expectedProgressText, 2) . '%' : '0';

                                    $difference = number_format((float)$actual - (float)$required, 2, '.', '');

                                    $expectedDate = (!empty($expectedEndDate) && $expectedEndDate !== '0000-00-00')
                                        ? $expectedEndDate : 'N/A';

                                    $actualValNum   = floatval(trim($actualVal));
                                    $requiredValNum = floatval(trim($requiredVal));

                                    $actualBarClass = ($actualValNum >= $requiredValNum)  ? 'bg-green'  : 'bg-red';
                                }

                                $tooltip = "Actual Progress (%): {$actual}%\nRequired Progress (%): {$required}%\nDifference in Progress (%): {$difference}%\nExpected Completion Date: {$expectedDate}";
                                ?>
                                <div class="progress-project physical-progress">
                                    <p class="progress-label">Actual <?= $this->lang->line('physical_progress') ?></p>
                                    <div class="progress-bar-box">
                                        <div class="progress">
                                            <div class="progress-bar <?= $actualBarClass; ?>" role="progressbar" aria-valuenow="" aria-valuemin="0" aria-valuemax="100"
                                                style="width: <?= (!empty($projectDetailsData) && $actualProgressText > 0) ? $actualProgressText : 0 ?>%;" title="<?= (!empty($projectDetailsData) && $actualProgressText > 0) ? $actualProgressText : 0 ?>">
                                                <p><?= (!empty($projectDetailsData) && $actualProgressText > 0) ?  number_format($actualProgressText, 2) : 0 ?>%</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="progress-project financial-progress-figure">
                                    <p class="progress-label">Planned <?= $this->lang->line('physical_progress') ?></p>
                                    <div class="progress-bar-box">
                                        <div class="progress">
                                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="" aria-valuemin="0" aria-valuemax="100"
                                                style="width: <?= (!empty($projectDetailsData) && $required > 0) ? $required : 0 ?>;" title="<?= (!empty($projectDetailsData) && $required > 0) ? $required : 0 ?>">
                                                <p><?= (!empty($projectDetailsData) && $required > 0) ? $required : 0 ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="progress-project financial-progress">
                                    <p class="progress-label"><?= $this->lang->line('financial_progress') ?></p>
                                    <div class="progress-bar-box">
                                        <div class="progress">
                                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="" aria-valuemin="0" aria-valuemax="100"
                                                style="width: <?= (!empty($projectDetailsData) && $projectDetailsData->financial_progress > 0) ? $projectDetailsData->financial_progress : 0 ?>%;" title="<?= (!empty($projectDetailsData) && $projectDetailsData->financial_progress > 0) ? $projectDetailsData->financial_progress : 0 ?>">
                                                <p><?= (!empty($projectDetailsData) && $projectDetailsData->financial_progress > 0) ? $projectDetailsData->financial_progress : 0 ?>%</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="progress-project financial-progress-figure">
                                    <p class="progress-label"><?= $this->lang->line('financial_progress_Cr') ?></p>
                                    <div class="progress-bar-box">
                                        <div class="progress">
                                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="" aria-valuemin="0" aria-valuemax="100">
                                                <p><?= (!empty($projectDetailsData) && $projectDetailsData->fund_disbursed > 0) ? $projectDetailsData->fund_disbursed : 0 ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="vendor-data">
                                    <h3 class="vendor-title"><i class="fa fa-building"></i>Vendor Name</h3>
                                    <p class="venor-text-nm"><?= $projectDetailsData->vendor_name; ?></p>
                                </div>
                            </div>
                        </div>

                    </div>
                     <?php */ ?>

                    <!-- #---------Map KML List-------------- -->

                    <div class="col-lg-6 col-sm-12">
                        <div class="zoom-section" id="zoomSection">
                            <div class="card simastha-card-light">
                                <div class="card-header d-flex justify-content-between">
                                    <h2 class="card-title"><i class="fas fa-map-pin"></i>Location <span class="title-header-no" title="Total Uploaded KML" id="kmlCounthere"></span></h2>
                                    <div class=" maps-btn-toolbar">
                                        <?php if (isset($projectDetailsData->project_id) && $projectDetailsData->project_id != '' && $projectDetailsData->project_id > 0) {
                                            $url = base_url('Map/index/' . encrypt($projectDetailsData->project_id));
                                        } else {
                                            $url = base_url('Map');
                                        } ?>
                                        <a href="<?= $url ?>" class="btn btn-info" target="_black"><i class="fa fa-eye"></i><small class="btn-text">Integrated map</small></a>
                                        <button class="zoom-toggle btn" id="zoomBtn">
                                            <i class="fa fa-expand" id="zoomIcon"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body zoom-content">
                                    <div class="row mb-2 d-none">
                                        <div class="col-lg-6 col-sm-6">
                                            <div class="dropdown-field">
                                                <select id="zone_id" class="form-control">
                                                    <option value="" selected>Select Location Type</option>
                                                    <option value="north">North</option>
                                                    <option value="south">South</option>
                                                    <option value="east">East</option>
                                                    <option value="west">West</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-6">
                                            <div class="dropdown-field">
                                                <select id="zone_id" class="form-control">
                                                    <option value="" selected>Select Location Type</option>
                                                    <option value="north">North</option>
                                                    <option value="south">South</option>
                                                    <option value="east">East</option>
                                                    <option value="west">West</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="map-view">
                                        <div id="googleMappip"></div>

                                    </div>
                                </div>
                            </div>
                            <!-- /.card -->
                        </div>
                    </div>
                    <!-- #---------Feacture List-------------- -->
                    <div class="col-lg-6 col-sm-12">
                        <div class="zoom-section" id="projectListZoomSection">
                            <div class="card simastha-card-light">
                                <div class="card-header">
                                    <h2 class="card-title"><i class="fas fa-business-time"></i><?= $this->lang->line('project_features_list') ?></h2>
                                    <button class="zoom-toggle" id="projectListZoomBtn">
                                        <i class="fa fa-expand" id="projectListZoomIcon"></i>
                                    </button>
                                </div>
                                <div class="card-body zoom-content grid-view-li">
                                    <div class="table-responsive scroll-bar-table mobile-table-view">
                                        <table class="table table-sm table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th><?= $this->lang->line('s_no') ?></th>
                                                    <th><?= $this->lang->line('project_features') ?></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php

                                                if (isset($project_feature) && !empty($project_feature)) {
                                                    $i = 0;
                                                    foreach ($project_feature as $projectFeaturesData) {
                                                        $i++; ?>
                                                        <tr>
                                                            <td><?php echo $i; ?></td>
                                                            <td><?php echo $projectFeaturesData->project_features; ?> </td>
                                                        </tr>
                                                <?php }
                                                } else {
                                                    echo "<tr><td colspan='2'>No record found!</td><tr>";
                                                } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- #----------Man Power List----------- -->
                    <div class="col-lg-6 col-sm-12">
                        <div class="zoom-section" id="projectManpowerMachineryZoomSection">
                            <div class="card simastha-card-light">
                                <div class="card-header">
                                    <h2 class="card-title"><i class="fas fa-business-time"></i><?= $this->lang->line('manpower_machinery') ?> </h2>
                                    <button class="zoom-toggle" id="projectManpowerMachineryZoomBtn">
                                        <i class="fa fa-expand" id="projectManpowerMachineryZoomIcon"></i>
                                    </button>
                                </div>
                                <div class="card-body zoom-content grid-view-li">
                                    <div class="table-responsive scroll-bar-table mobile-table-view">
                                        <table class="table table-sm table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <!-- <th><?= $this->lang->line('s_no') ?></th> -->
                                                    <th widtwidth="20%"><?= $this->lang->line('date') ?></th>
                                                    <th><?= $this->lang->line('no_of_manpower') ?></th>
                                                    <th><?= $this->lang->line('no_of_machinery') ?></th>
                                                    <th><?= $this->lang->line('manpower_machinery_remark') ?></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php

                                                if (isset($manpower_machinery) && !empty($manpower_machinery)) {
                                                    $i = 0;
                                                    foreach ($manpower_machinery as $projectManpowerMachineryData) {
                                                        $i++; ?>
                                                        <tr>
                                                            <!-- <td><?php echo $i; ?></td> -->
                                                            <td><?php echo date('d-m-Y', strtotime($projectManpowerMachineryData->manpower_machinery_date)); ?> </td>
                                                            <td><?php echo $projectManpowerMachineryData->no_of_manpower; ?> </td>
                                                            <td><?php echo $projectManpowerMachineryData->no_of_machinery; ?> </td>
                                                            <td><?php echo $projectManpowerMachineryData->manpower_machinery_remark; ?> </td>
                                                        </tr>
                                                <?php }
                                                } else {
                                                    echo "<tr><td colspan='5'>No record found!</td><tr>";
                                                } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- #===========KPI LIST------------------- -->
                    <div class="col-lg-6 col-sm-12">
                        <div class="zoom-section" id="kpiZoomSection">
                            <div class="card simastha-card-light">
                                <div class="card-header">
                                    <h2 class="card-title"><i class="fas fa-clipboard-list"></i><?= $this->lang->line('kpi') ?></h2>
                                    <button class="zoom-toggle" id="kpiZoomBtn">
                                        <i class="fa fa-expand" id="kpiZoomIcon"></i>
                                    </button>
                                </div>
                                <div class="card-body zoom-content grid-view-li">
                                    <div class="table-responsive scroll-bar-table mobile-table-view">
                                        <table class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th scope="col"><?= $this->lang->line('s_no') ?></th>
                                                    <th scope="col"><?= $this->lang->line('kpi') ?></th>
                                                    <th scope="col"><?= $this->lang->line('target_kpi') ?></th>
                                                    <th scope="col"><?= $this->lang->line('last_7_days_achieved_kpi') ?></th>
                                                    <th scope="col"><?= $this->lang->line('achieved_kpi') ?></th>
                                                    <th scope="col"><?= $this->lang->line('achieved_percentage') ?>(%)</th>
                                                    <th scope="col"><?= $this->lang->line('last_updated') ?></th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if (isset($projectKpi) && count($projectKpi) > 0) {
                                                    $cnt = 0;
                                                    foreach ($projectKpi as $projectKpiData) {
                                                        if (!empty($projectKpiData['kpi_name'])) {
                                                            $cnt++; ?>
                                                            <tr class="tr_rowKpi" data-rowid="<?php echo $projectKpiData['id']; ?>">
                                                                <td><?= $cnt; ?></td>
                                                                <td><?= $projectKpiData['kpi_name']; ?></td>
                                                                <td><?= $projectKpiData['kpi_target']; ?></td>
                                                                <td><?= $projectKpiData['last_7_days_achieved_kpi']; ?></td>
                                                                <td><?= $projectKpiData['kpi_achieved']; ?></td>
                                                                <td><?= $projectKpiData['kpi_achieved_percent']; ?></td>
                                                                <td><?= date('d-m-Y H:i', strtotime($projectKpiData['updated_on'])); ?></td>
                                                            </tr>
                                                <?php  }
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='6' class='text-center'>No record found!</td><tr>";
                                                } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- #===========NOC LIST------------------- -->
                    <div class="col-lg-6 col-sm-12">
                        <div class="zoom-section" id="nocZoomSection">
                            <div class="card simastha-card-light">
                                <div class="card-header">
                                    <h2 class="card-title"><i class="fas fa-clipboard-list"></i><?= $this->lang->line('project_nocs_tab_name') ?></h2>
                                    <button class="zoom-toggle" id="nocZoomBtn">
                                        <i class="fa fa-expand" id="nocZoomIcon"></i>
                                    </button>
                                </div>
                                <div class="card-body zoom-content grid-view-li">
                                    <div class="table-responsive scroll-bar-table mobile-table-view">
                                        <table class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th><?= $this->lang->line('s_no') ?></th>
                                                    <th><?= $this->lang->line('department') ?></th>
                                                    <th><?= $this->lang->line('agency') ?></th>
                                                    <th><?= $this->lang->line('project') ?></th>
                                                    <th><?= $this->lang->line('dependency_type') ?></th>
                                                    <th><?= $this->lang->line('dependency_on') ?></th>
                                                    <th><?= $this->lang->line('description') ?></th>
                                                    <th><?= $this->lang->line('application_communication_date') ?></th>
                                                    <th><?= $this->lang->line('days_since_application') ?></th>
                                                    <th><?= $this->lang->line('application_communication_document') ?></th>
                                                    <th><?= $this->lang->line('completion_date') ?></th>
                                                    <th><?= $this->lang->line('document_completion') ?></th>
                                                    <th><?= $this->lang->line('remark') ?></th>
                                                    <th><?= $this->lang->line('status') ?></th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <?php if (isset($NocDependencylistData) && !empty($NocDependencylistData)) {
                                                    $i = 1;
                                                    foreach ($NocDependencylistData as $NocDpendencyData) { ?>
                                                        <tr class="<?= ($NocDpendencyData->noc_status == 1) ? 'row-completed' : 'row-pending' ?>">
                                                            <td data-title="<?= $this->lang->line('s_no') ?>"><?= $i; ?></td>
                                                            <td data-title="<?= $this->lang->line('department') ?>"><?= $NocDpendencyData->department_name; ?></td>
                                                            <td data-title="<?= $this->lang->line('agency') ?>"><?= $NocDpendencyData->executing_agency_name; ?></td>
                                                            <td data-title="<?= $this->lang->line('project') ?>">

                                                                <?= $NocDpendencyData->project_name; ?>


                                                            </td>
                                                            <td data-title="<?= $this->lang->line('dependency_type') ?>"><?= $NocDpendencyData->noc_type_name; ?></td>
                                                            <td data-title="<?= $this->lang->line('dependency_on') ?>"><?= $NocDpendencyData->dependency_department; ?></td>
                                                            <td data-title="<?= $this->lang->line('description') ?>">
                                                                <div class="remark-truncated-full " title="<?= htmlspecialchars($NocDpendencyData->noc_description) ?>">
                                                                    <?= nl2br($NocDpendencyData->noc_description) ?>
                                                                </div>
                                                            </td>
                                                            <td data-title="<?= $this->lang->line('application_communication_date') ?>">
                                                                <?php if (empty($NocDpendencyData->noc_target_date) || $NocDpendencyData->noc_target_date == '0000-00-00') { ?>
                                                                    <span style="color: red;">Date Not Updated</span>
                                                                <?php } else { ?>
                                                                    <?= date('d-m-Y', strtotime($NocDpendencyData->noc_target_date)); ?>
                                                                <?php } ?>
                                                            </td>
                                                            <td data-title="<?= $this->lang->line('days_since_application') ?>">
                                                                <?php
                                                                $days = '';
                                                                if (!empty($NocDpendencyData->noc_target_date) && $NocDpendencyData->noc_target_date != '0000-00-00') {
                                                                    $days = getDaysBetween2Dates($NocDpendencyData->noc_target_date, date('Y-m-d'));
                                                                }
                                                                echo $days;
                                                                ?>
                                                            </td>
                                                            <td data-title="<?= $this->lang->line('application_communication_document') ?>">
                                                                <?php if (!empty($NocDpendencyData->noc_document_application)) { ?>
                                                                    <a href="<?= base_url('uploads/location_document/' . $NocDpendencyData->noc_document_application); ?>" target="_blank">
                                                                        <i class="fa fa-file-word-o" aria-hidden="true"></i>
                                                                    </a>
                                                                <?php } ?>
                                                            </td>
                                                            <td data-title="<?= $this->lang->line('completion_date') ?>"><?= ($NocDpendencyData->noc_completion_date == '0000-00-00') ? '' : date('d-m-Y', strtotime($NocDpendencyData->noc_completion_date)); ?></td>
                                                            <td data-title="<?= $this->lang->line('document_completion') ?>">
                                                                <?php if (!empty($NocDpendencyData->noc_document)) { ?>
                                                                    <a href="<?= base_url('uploads/location_document/' . $NocDpendencyData->noc_document); ?>" target="_blank">
                                                                        <i class="fa fa-file-word-o" aria-hidden="true"></i>
                                                                    </a>
                                                                <?php } ?>
                                                            </td>
                                                            <td data-title="<?= $this->lang->line('remark') ?>" class="text-left">
                                                                <div class="remark-truncated-full " title="<?= htmlspecialchars($NocDpendencyData->noc_remark) ?>">
                                                                    <?= nl2br($NocDpendencyData->noc_remark) ?>
                                                                </div>
                                                            </td>
                                                            <td data-title="<?= $this->lang->line('status') ?>">
                                                                <span class="badge <?= ($NocDpendencyData->noc_status == 1) ? 'badge-soft-success' : 'badge-soft-warning' ?>">
                                                                    <?= ($NocDpendencyData->noc_status == 1) ? 'Completed' : 'Pending' ?>
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    <?php
                                                        $i++;
                                                    }
                                                } else { ?>
                                                    <!-- <tr>
                                                    <td colspan="14" class="text-center alert alert-danger">No projects found.</td>
                                                </tr> -->
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- #===========Show Cause Notice & Response List LIST------------------- -->
                    <div class="col-lg-6 col-sm-12">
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
                                                    <th><?= $this->lang->line('s_no') ?></th>
                                                    <th><?= $this->lang->line('project') ?></th>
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
                                                    foreach ($showCauseNotice as $row) {

                                                ?>
                                                        <tr>
                                                            <td data-title="Sr. No"><?= $s_no++; ?></td>
                                                            <td data-title="Project"><?= htmlspecialchars($row->project_title); ?></td>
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
                                                }
                                                ?>
                                            </tbody>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- #===========Inspection Allotment Action Taken LIST------------------- -->
                    <div class="col-lg-6 col-sm-12">
                        <div class="zoom-section" id="InspectionAllotmentAtrZoomSection">
                            <div class="card simastha-card-light">
                                <div class="card-header">
                                    <h2 class="card-title"><i class="fas fa-clipboard-list"></i>Inspection Allotment Action Taken List</h2>
                                    <button class="zoom-toggle" id="InspectionAllotmentAtrZoomBtn">
                                        <i class="fa fa-expand" id="InspectionAllotmentAtrZoomIcon"></i>
                                    </button>
                                </div>
                                <div class="card-body zoom-content grid-view-li">
                                    <div class="table-responsive scroll-bar-table mobile-table-view " id="ispectionAllotmentDataDiv">

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>



                    <!-- #===========Demand & Process List------------------- -->
                    <div class="col-lg-6 col-sm-6">
                        <div class="zoom-section" id="demandAndProcessZoomSection">
                            <div class="card simastha-card-light">
                                <div class="card-header">
                                    <h2 class="card-title"><i class="fas fa-clipboard-list"></i>Demand & Process List</h2>
                                    <button class="zoom-toggle" id="demandAndProcessZoomBtn">
                                        <i class="fa fa-expand" id="demandAndProcessZoomIcon"></i>
                                    </button>
                                </div>
                                <div class="card-body zoom-content grid-view-li">
                                    <div class="table-responsive scroll-bar-table mobile-table-view">
                                        <table class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th><?= $this->lang->line('s_no') ?></th>
                                                    <th>Demand Amount</th>
                                                    <th>Demand Letter No</th>
                                                    <th>Letter Date</th>
                                                    <th>Letter Upload</th>
                                                    <th>Processing Ref No</th>
                                                    <th>Processed Date</th>
                                                    <th>Processed Amount</th>
                                                    <th>Processing Upload</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $s_no = 1;
                                                if (!empty($demandProcessData)) {
                                                    foreach ($demandProcessData as $row) {
                                                ?>
                                                        <tr>
                                                            <td data-title="Sr. No"><?= $s_no++; ?></td>

                                                            <td data-title="Demand Amount">
                                                                <?= !empty($row->project_demand_amount) ? moneyFormatIndia($row->project_demand_amount) : '-'; ?>
                                                            </td>

                                                            <td data-title="Demand Letter No">
                                                                <?= !empty($row->demand_letter_no) ? htmlspecialchars($row->demand_letter_no) : '-'; ?>
                                                            </td>

                                                            <td data-title="Letter Date">
                                                                <?= !empty($row->letter_date) ? date('d-m-Y', strtotime($row->letter_date)) : '-'; ?>
                                                            </td>

                                                            <td data-title="Letter Upload">
                                                                <?php if (!empty($row->letter_upload)) { ?>
                                                                    <a href="<?= base_url('uploads/fund_demand/' . $row->letter_upload); ?>" target="_blank">
                                                                        <i class="fa fa-file-word-o" aria-hidden="true"></i>
                                                                    </a>
                                                                <?php } else {
                                                                    echo '-';
                                                                } ?>
                                                            </td>

                                                            <td data-title="Processing Ref No">
                                                                <?= !empty($row->processing_letter_ref_no) ? htmlspecialchars($row->processing_letter_ref_no) : '-'; ?>
                                                            </td>
                                                            <td data-title="Processed Date">
                                                                <?= !empty($row->processed_at) ? date('d-m-Y', strtotime($row->processed_at)) : '-'; ?>
                                                            </td>

                                                            <td data-title="Processed Amount">
                                                                <?= !empty($row->project_process_amount) ? moneyFormatIndia($row->project_process_amount) : '-'; ?>
                                                            </td>

                                                            <td data-title="Processing Upload">
                                                                <?php if (!empty($row->processing_letter_upload)) { ?>
                                                                    <a href="<?= base_url('uploads/fund_demand/' . $row->processing_letter_upload); ?>" target="_blank">
                                                                        <i class="fa fa-file-word-o" aria-hidden="true"></i>
                                                                    </a>
                                                                <?php } else {
                                                                    echo '-';
                                                                } ?>
                                                            </td>

                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- #===========PMU & Officers Inspection List  PMUOfficersInspection------------------- -->
                    <div class="col-lg-6 col-sm-6">
                        <div class="zoom-section" id="PMUOfficersInspectionZoomSection">
                            <div class="card simastha-card-light">
                                <div class="card-header">
                                    <h2 class="card-title"><i class="fas fa-clipboard-list"></i>PMU & Officers Inspection List</h2>
                                    <button class="zoom-toggle" id="PMUOfficersInspectionZoomBtn">
                                        <i class="fa fa-expand" id="PMUOfficersInspectionZoomIcon"></i>
                                    </button>
                                </div>
                                <div class="card-body zoom-content grid-view-li">
                                    <div class="table-responsive scroll-bar-table mobile-table-view">
                                        <?= $pmuOfficerInspection; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- #===========Basic Info Details------------------- -->
                    <div class="col-lg-12 col-sm-12">
                        <div class="card simastha-card-light">
                            <div class="card-header">
                                <h2 class="card-title"><i class="fas fa-info-circle"></i><?= $this->lang->line('basic_information') ?></h2>
                            </div>
                            <div class="card-body">
                                <div class="grid-li-view">
                                    <div class="list-item">
                                        <div class="sub-card-v">
                                            <p><?= $this->lang->line('project_districts') ?></p>
                                            <h3 class="sub-card-vl"><?php
                                                                    $district = explode(",", $basicInfo['project_districts_id']);

                                                                    if (!empty($district) && count($district) > 0) {
                                                                        foreach ($district as $dkey => $dist_id) {
                                                                            if ($dkey == 0) {
                                                                                echo getDistrictName($dist_id);
                                                                            } else {
                                                                                echo ', ' . getDistrictName($dist_id);
                                                                            }
                                                                        }
                                                                    }
                                                                    ?></h3>
                                        </div>
                                    </div>



                                    <div class="list-item">
                                        <div class="sub-card-v">
                                            <p><?= $this->lang->line('critical_project') ?></p>
                                            <h3 class="sub-card-vl"><?= $basicInfo['critical_project'] ?? '-'; ?></h3>
                                            <!-- <p>Is Group Project?</p>
                                            <h3 class="sub-card-vl">Yes</h3> -->
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v">
                                            <p><?= $this->lang->line('category_name') ?> </p>
                                            <h3 class="sub-card-vl"><?= $basicInfo['category_name'] ?? '-'; ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v">
                                            <p><?= $this->lang->line('budget_type') ?></p>
                                            <h3 class="sub-card-vl"><?= $basicInfo['budget_type'] ?? '-'; ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v">
                                            <p><?= $this->lang->line('start_date') ?></p>
                                            <h3 class="sub-card-vl"><?= isset($basicInfo['starting_date']) && strtotime($basicInfo['starting_date']) ? date('d-m-Y', strtotime($basicInfo['starting_date'])) : '-';
                                                                    ?>
                                                <br>
                                                <?= ($basicInfo['starting_date_days'] ?? '') ? $basicInfo['starting_date_days'] . " days" : ''; ?>
                                            </h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v">
                                            <p><?= $this->lang->line('expected_br_completion_date') ?></p>
                                            <h3 class="sub-card-vl"><?= isset($basicInfo['expected_completion_date']) && strtotime($basicInfo['expected_completion_date']) ? date('d-m-Y', strtotime($basicInfo['expected_completion_date'])) : '-'; ?>
                                                <br>
                                                <?= (!empty($basicInfo['expected_completion_date_days']) && $basicInfo['expected_completion_date_days'] !== '-')
                                                    ? $basicInfo['expected_completion_date_days'] . " days"
                                                    : '';
                                                ?>
                                            </h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item d-none">
                                        <div class="sub-card-v">
                                            <p><?= $this->lang->line('fund_sanctioned') ?></p>
                                            <h3 class="sub-card-vl">
                                                <?= (isset($basicInfo['fund_sanctioned']) && $basicInfo['fund_sanctioned'] > 0)
                                                    ? number_format($basicInfo['fund_sanctioned'] / 10000000, 2) . " Cr."
                                                    : "-"; ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <!-- <div class="col">
                                    <div class="sub-card-v">
                                        <p> </p>
                                        <h3 class="sub-card-vl"> </h3>
                                    </div>
                                </div> -->
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v">
                                            <p><?= $this->lang->line('project_priority') ?></p>
                                            <h3 class="sub-card-vl">
                                                <?php
                                                $priorityMap = [
                                                    1 => 'High',
                                                    2 => 'Medium',
                                                    3 => 'Low'
                                                ];

                                                $priorityClassMap = [
                                                    1 => 'high-p',
                                                    2 => 'medium-p',
                                                    3 => 'low-p'
                                                ];

                                                $priorityValue = $basicInfo['project_priority'] ?? null;
                                                $priorityText = $priorityMap[$priorityValue] ?? '-';
                                                $priorityClass = $priorityClassMap[$priorityValue] ?? '';
                                                ?>

                                                <span class="<?= $priorityClass; ?>">
                                                    <?= $priorityText; ?>
                                                </span>
                                                <!-- <span class="medium-p">Medium</span>
                                                <span class="low-p">Low</span> -->
                                            </h3>
                                        </div>
                                    </div>
                                    <div class="list-item">
                                        <div class="sub-card-v">
                                            <p><?= $this->lang->line('cm_ghoshna') ?></p>
                                            <h3 class="sub-card-vl"><?= (isset($basicInfo['cm_ghoshna']) && $basicInfo['cm_ghoshna'] !== '' && $basicInfo['cm_ghoshna'] !== null)   ? (($basicInfo['cm_ghoshna'] == 1) ? 'Yes' : 'No')  : '-'; ?>
                                            </h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v">
                                            <p><?= $this->lang->line('national_priority') ?></p>
                                            <h3 class="sub-card-vl"><?= (isset($basicInfo['national_priority']) && $basicInfo['national_priority'] !== '' && $basicInfo['national_priority'] !== null) ? ($basicInfo['national_priority'] == 1 ? 'Yes' : 'No') : '-'; ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v">
                                            <p><?= $this->lang->line('infrastructure_type') ?></p>
                                            <h3 class="sub-card-vl"><?= isset($basicInfo['infrastructure_type']) ? ($basicInfo['infrastructure_type'] == 1 ? 'Temporary' : ($basicInfo['infrastructure_type'] == 2 ? 'Permanent' : '-')) : '-'; ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <?php $monitoringMap = [1 => 'Weekly', 2 => 'Half Monthly', 3 => 'Monthly']; ?>
                                    <div class="list-item">
                                        <div class="sub-card-v">
                                            <p><?= $this->lang->line('monitoring_time') ?></p>
                                            <h3 class="sub-card-vl"><?= isset($basicInfo['monitoring_time']) ? ($monitoringMap[$basicInfo['monitoring_time']] ?? '-') : '-'; ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <!-- ./col -->
                                    <?php
                                    // Suppose you have these values (in paise; divide by 1e7 to get “Cr.”)
                                    // For example:
                                    $aaCost     = $projectFinancial['administrative_sanction'] ?? 0;
                                    $mantri     = $projectFinancial['mantri_parishad_samiti_approval'] ?? 0;
                                    $committee  = $projectFinancial['committee_approval'] ?? 0;
                                    $Divisionalcommittee  = $projectFinancial['division_committee_sanctioned_amount'] ?? 0;
                                    $tentative  = $projectFinancial['proposed_tentative_cost'] ?? 0;

                                    $displayValue = null;

                                    if ($aaCost > 0) {
                                        // Mantri Parishad Samiti approval has top priority
                                        $displayValue = number_format($aaCost / 10000000, 2) . " Cr.";
                                    } elseif ($mantri > 0) {
                                        // Mantri Parishad Samiti approval has top priority
                                        $displayValue = number_format($mantri / 10000000, 2) . " Cr.";
                                    } elseif ($committee > 0) {
                                        // Next, Committee approval
                                        $displayValue = number_format($committee / 10000000, 2) . " Cr.";
                                    } elseif ($Divisionalcommittee > 0) {
                                        // Next, Divisionalcommittee approval
                                        $displayValue = number_format($Divisionalcommittee / 10000000, 2) . " Cr.";
                                    } elseif ($tentative > 0) {
                                        // Finally, Proposed tentative cost
                                        $displayValue = number_format($tentative / 10000000, 2) . " Cr.";
                                    } else {
                                        // If none have a positive amount
                                        $displayValue = "-";
                                    }


                                    ?>
                                    <div class="list-item">
                                        <div class="sub-card-v">
                                            <p><?= $this->lang->line('sanctioned_amount') ?> </p>
                                            <h3 class="sub-card-vl"><?= $displayValue; ?></h3>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <!-- ./Basic Card -->
                        <div class="card simastha-card-light">
                            <div class="card-header">
                                <h2 class="card-title"><i class="fas fa-calendar-alt"></i><?= $this->lang->line('important_date') ?></h2>
                            </div>
                            <div class="card-body">
                                <div class="grid-li-view">
                                    <div class="list-item">
                                        <div class="sub-card-v  <?php
                                                                if ($projectDetailsData->division_committee_approval == 1) {
                                                                    echo 'bg-green'; // Completed
                                                                } elseif ($projectDetailsData->division_committee_approval == 2) {
                                                                    echo 'bg-yellow'; // Pending
                                                                } elseif ($projectDetailsData->division_committee_approval == 3) {
                                                                    echo 'bg-gray'; // Not Required
                                                                } else {
                                                                    echo 'bg-red'; // Not Updated
                                                                }
                                                                ?>">
                                            <p>Divisional Committee Approval</p>
                                            <h3 class="sub-card-vl">
                                                <?php
                                                if (isset($projectDetailsData->division_committee_approval_date) && strtotime($projectDetailsData->division_committee_approval_date) && $projectDetailsData->division_committee_approval == 1) {
                                                    echo date('d-m-Y', strtotime($projectDetailsData->division_committee_approval_date));
                                                    $dayCount = getDaysBetween2Dates($projectDetailsData->division_committee_approval_date, date('Y-m-d'));
                                                    echo '<br>' . $dayCount . ' Days';
                                                } elseif ($projectDetailsData->division_committee_approval == 1) {
                                                    echo "Completed <br>(Date not updated!)";
                                                } elseif ($projectDetailsData->division_committee_approval == 2) {
                                                    echo "Pending";
                                                } elseif ($projectDetailsData->division_committee_approval == 3) {
                                                    echo "Not Required";
                                                } else {
                                                    echo "Not Updated";
                                                }
                                                ?>
                                            </h3>

                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v  <?php
                                                                if ($importantDate['committee_approval_status'] == 1) {
                                                                    echo 'bg-green'; // Completed
                                                                } elseif ($importantDate['committee_approval_status'] == 2) {
                                                                    echo 'bg-yellow'; // Pending
                                                                } elseif ($importantDate['committee_approval_status'] == 3) {
                                                                    echo 'bg-gray'; // Not Required
                                                                } else {
                                                                    echo 'bg-red'; // Not Updated
                                                                }
                                                                ?>">
                                            <p><?= $this->lang->line('cs_committee_approval') ?></p>
                                            <h3 class="sub-card-vl">
                                                <?php
                                                if (isset($importantDate['committee_approval']) && strtotime($importantDate['committee_approval']) && $importantDate['committee_approval_status'] == 1) {
                                                    echo date('d-m-Y', strtotime($importantDate['committee_approval']));
                                                    $dayCount = getDaysBetween2Dates($importantDate['committee_approval'], date('Y-m-d'));
                                                    echo '<br>' . $dayCount . ' Days';
                                                } elseif ($importantDate['committee_approval_status'] == 1) {
                                                    echo "Completed <br>(Date not updated!)";
                                                } elseif ($importantDate['committee_approval_status'] == 2) {
                                                    echo "Pending";
                                                } elseif ($importantDate['committee_approval_status'] == 3) {
                                                    echo "Not Required";
                                                } else {
                                                    echo "Not Updated";
                                                }
                                                ?>
                                            </h3>

                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v <?php
                                                                if ($importantDate['mantri_parishad_samiti_approval_status'] == 1) {
                                                                    echo 'bg-green'; // Completed
                                                                } elseif ($importantDate['mantri_parishad_samiti_approval_status'] == 2) {
                                                                    echo 'bg-yellow'; // Pending
                                                                } elseif ($importantDate['mantri_parishad_samiti_approval_status'] == 3) {
                                                                    echo 'bg-gray'; // Not Required
                                                                } else {
                                                                    echo 'bg-red'; // Not Updated
                                                                }
                                                                ?>">
                                            <p><?= $this->lang->line('mantri_parishad_approval') ?></p>
                                            <h3 class="sub-card-vl">
                                                <?php if (isset($importantDate['mantri_parishad_samiti_approval']) && strtotime($importantDate['mantri_parishad_samiti_approval']) && $importantDate['mantri_parishad_samiti_approval'] != '1970-01-01'  && $importantDate['mantri_parishad_samiti_approval_status'] == 1) {
                                                    echo date('d-m-Y', strtotime($importantDate['mantri_parishad_samiti_approval']));
                                                    $dayCount = getDaysBetween2Dates($importantDate['mantri_parishad_samiti_approval'], date('Y-m-d'));
                                                    echo '<br>' . $dayCount . ' Days';
                                                } elseif ($importantDate['mantri_parishad_samiti_approval_status'] == 1) {
                                                    echo "Completed <br>(Date not updated!)";
                                                } else {
                                                    echo $importantDate['mantri_parishad_samiti_approval'];
                                                } ?></h3>
                                        </div>
                                    </div>



                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v  <?php
                                                                if ($importantDate['sfc_efc_psc_status'] == 1) {
                                                                    echo 'bg-green'; // Completed
                                                                } elseif ($importantDate['sfc_efc_psc_status'] == 2) {
                                                                    echo 'bg-yellow'; // Pending
                                                                } elseif ($importantDate['sfc_efc_psc_status'] == 3) {
                                                                    echo 'bg-gray'; // Not Required
                                                                } else {
                                                                    echo 'bg-red'; // Not Updated
                                                                }
                                                                ?>">
                                            <p> <?= $this->lang->line('sfc_efc_psc_approvals'); ?></p>
                                            <h3 class="sub-card-vl">
                                                <?php
                                                echo $importantDate['sfc_efc_psc_type'] . '<br>';
                                                echo $importantDate['sfc_efc_psc_status_name'] . '<br>';

                                                if (
                                                    isset($importantDate['sfc_efc_psc_date']) && strtotime($importantDate['sfc_efc_psc_date'])
                                                    && $importantDate['sfc_efc_psc_date'] != '1970-01-01'  && $importantDate['sfc_efc_psc_status'] == 1
                                                ) {
                                                    echo date('d-m-Y', strtotime($importantDate['sfc_efc_psc_date']));
                                                    $dayCount = getDaysBetween2Dates($importantDate['sfc_efc_psc_date'], date('Y-m-d'));
                                                    echo '<br>' . $dayCount . ' Days';
                                                } elseif (
                                                    isset($importantDate['sfc_efc_psc_date']) && strtotime($importantDate['sfc_efc_psc_date'])
                                                    && $importantDate['sfc_efc_psc_date'] != '1970-01-01' && $importantDate['sfc_efc_psc_status'] == 2
                                                ) {

                                                    echo date('d-m-Y', strtotime($importantDate['sfc_efc_psc_date']));
                                                    $dayCount = getDaysBetween2Dates($importantDate['sfc_efc_psc_date'], date('Y-m-d'));
                                                    echo '<br>' . $dayCount . ' Days';
                                                } ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v <?php
                                                                if ($importantDate['dpr_completion_status'] == 1) {
                                                                    echo 'bg-orange'; // Under Preparation
                                                                } elseif ($importantDate['dpr_completion_status'] == 2) {
                                                                    echo 'bg-green'; // Prepared
                                                                } elseif ($importantDate['dpr_completion_status'] == 3) {
                                                                    echo 'bg-gray'; // Tender without DPR
                                                                } elseif ($importantDate['dpr_completion_status'] == 4) {
                                                                    echo 'bg-gray'; // DPR Not Required
                                                                } else {
                                                                    echo 'bg-red'; // Not Updated
                                                                }
                                                                ?>
                                            ">
                                            <p><?= $this->lang->line('dpr_started'); ?></p>
                                            <h3 class="sub-card-vl">
                                                <?php if ($importantDate['dpr_completion_status'] == 2) {
                                                    echo "Prepared <br>";
                                                    if (!empty($importantDate['dpr_started']) && $importantDate['dpr_started'] != '1970-01-01') {

                                                        echo date('d-m-Y', strtotime($importantDate['dpr_started']));
                                                        $dayCount = getDaysBetween2Dates($importantDate['dpr_started'], date('Y-m-d'));
                                                        echo '<br>' . $dayCount . ' Days';
                                                    } else {
                                                        echo "DPR Date Not Filled";
                                                    }
                                                } else if ($importantDate['dpr_completion_status'] == 1) {
                                                    echo "under prepation <br>";
                                                    if (!empty($importantDate['dpr_started']) && $importantDate['dpr_started'] != '1970-01-01') {

                                                        echo date('d-m-Y', strtotime($importantDate['dpr_started']));
                                                        $dayCount = getDaysBetween2Dates($importantDate['dpr_started'], date('Y-m-d'));
                                                        echo '<br>' . $dayCount . ' Days';
                                                    } else {
                                                        echo "DPR Date Not Filled";
                                                    }
                                                } else {
                                                    echo $importantDate['dpr_completion_status_inword'];
                                                } ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v <?php
                                                                if ($importantDate['dpr_completion_status'] == 1) {
                                                                    echo 'bg-orange'; // Under Preparation
                                                                } elseif ($importantDate['dpr_completion_status'] == 2) {
                                                                    echo 'bg-green'; // Prepared
                                                                } elseif ($importantDate['dpr_completion_status'] == 3) {
                                                                    echo 'bg-gray'; // Tender without DPR
                                                                } elseif ($importantDate['dpr_completion_status'] == 4) {
                                                                    echo 'bg-gray'; // DPR Not Required
                                                                } else {
                                                                    echo 'bg-red'; // Not Updated
                                                                }
                                                                ?>">
                                            <p><?= $this->lang->line('dpr_completion'); ?></p>
                                            <h3 class="sub-card-vl">
                                                <?php if (isset($importantDate['dpr_completion']) && $importantDate['dpr_completion'] != '1970-01-01' && strtotime($importantDate['dpr_completion']) && $importantDate['dpr_completion_status'] == 2) {
                                                    echo date('d-m-Y', strtotime($importantDate['dpr_completion']));
                                                    $dayCount = getDaysBetween2Dates($importantDate['dpr_completion'], date('Y-m-d'));
                                                    echo '<br>' . $dayCount . ' Days';
                                                } else if ($importantDate['dpr_completion_status'] == 2) {
                                                    echo "Prepared <br>(Date not updated!)";
                                                } else {
                                                    echo $importantDate['dpr_completion_status_inword'];
                                                } ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->

                                    <!-- ./col  administrative_sanction_status -->

                                    <div class="list-item">
                                        <div class="sub-card-v <?php
                                                                if ($importantDate['technical_sanction_status'] == 1) {
                                                                    echo 'bg-green'; // Completed
                                                                } elseif ($importantDate['technical_sanction_status'] == 2) {
                                                                    echo 'bg-yellow'; // Pending
                                                                } elseif ($importantDate['technical_sanction_status'] == 3) {
                                                                    echo 'bg-gray'; // Not Required
                                                                } else {
                                                                    echo 'bg-red'; // Not Updated
                                                                }
                                                                ?>">
                                            <p><?= $this->lang->line('technical_sanction'); ?></p>
                                            <h3 class="sub-card-vl"><?php if (isset($importantDate['technical_sanction']) && $importantDate['technical_sanction'] != '1970-01-01' && strtotime($importantDate['technical_sanction']) && $importantDate['technical_sanction_status'] == 1) {
                                                                        echo date('d-m-Y', strtotime($importantDate['technical_sanction']));
                                                                        $dayCount = getDaysBetween2Dates($importantDate['technical_sanction'], date('Y-m-d'));
                                                                        echo '<br>' . $dayCount . ' Days';
                                                                    } else if ($importantDate['technical_sanction_status'] == 1) {
                                                                        echo "Completed <br>(Date not updated!)";
                                                                    } else if ($importantDate['technical_sanction_status'] == 2) {
                                                                        echo "Pending";
                                                                    } else if ($importantDate['technical_sanction_status'] == 3) {
                                                                        echo "Not Required";
                                                                    } else {
                                                                        '-';
                                                                    } ?></h3>
                                        </div>
                                    </div>
                                    <div class="list-item">
                                        <div class="sub-card-v  <?php
                                                                if ($importantDate['administrative_sanction_status'] == 1) {
                                                                    echo 'bg-green'; // Completed
                                                                } elseif ($importantDate['administrative_sanction_status'] == 2) {
                                                                    echo 'bg-yellow'; // Pending
                                                                } elseif ($importantDate['administrative_sanction_status'] == 3) {
                                                                    echo 'bg-gray'; // Not Required
                                                                } else {
                                                                    echo 'bg-red'; // Not Updated
                                                                }
                                                                ?>">
                                            <p><?= $this->lang->line('administrative_sanction'); ?></p>
                                            <h3 class="sub-card-vl"> <?php if (isset($importantDate['administrative_sanction']) && strtotime($importantDate['administrative_sanction']) && $importantDate['administrative_sanction'] != '1970-01-01'  && $importantDate['administrative_sanction_status'] == 1) {
                                                                            echo date('d-m-Y', strtotime($importantDate['administrative_sanction']));
                                                                            $dayCount = getDaysBetween2Dates($importantDate['administrative_sanction'], date('Y-m-d'));
                                                                            echo '<br>' . $dayCount . ' Days';
                                                                        } else if ($importantDate['administrative_sanction_status'] == 1) {
                                                                            echo "Completed <br>(Date not updated!)";
                                                                        } else if ($importantDate['administrative_sanction_status'] == 2) {
                                                                            echo "Pending";
                                                                        } else if ($importantDate['administrative_sanction_status'] == 3) {
                                                                            echo "Not Required";
                                                                        } else {
                                                                            '-';
                                                                        } ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v <?php
                                                                if ($projectDetailsData->tender_published === '1' || $projectDetailsData->tender_published === 1) {
                                                                    echo 'bg-green'; // Yes
                                                                } elseif ($projectDetailsData->tender_published === '0' || $projectDetailsData->tender_published === 0) {
                                                                    echo 'bg-gray'; // No
                                                                } else {
                                                                    echo 'bg-red'; // Not Updated
                                                                }
                                                                ?>">
                                            <p><?= $this->lang->line('tender_publication'); ?></p>
                                            <h3 class="sub-card-vl">
                                                <?php if (isset($importantDate['tender_publication']) && strtotime($importantDate['tender_publication']) && $importantDate['tender_publication'] != '1970-01-01') {
                                                    echo date('d-m-Y', strtotime($importantDate['tender_publication']));
                                                    $dayCount = getDaysBetween2Dates($importantDate['tender_publication'], date('Y-m-d'));
                                                    echo '<br>' . $dayCount . ' Days';
                                                } else {
                                                    echo '-';
                                                } ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v <?php
                                                                if ($projectDetailsData->tender_successful == 1) {
                                                                    echo 'bg-green'; // Yes
                                                                } elseif ($projectDetailsData->tender_successful == 0) {
                                                                    echo 'bg-gray'; // No
                                                                } elseif ($projectDetailsData->tender_successful == 2) {
                                                                    echo 'bg-orange'; // In Progress
                                                                } else {
                                                                    echo 'bg-red'; // Not Updated
                                                                }
                                                                ?>">
                                            <p><?= $this->lang->line('tender_closing'); ?></p>
                                            <h3 class="sub-card-vl"><?php if (isset($importantDate['tender_closing']) && strtotime($importantDate['tender_closing']) && $importantDate['tender_closing'] != '1970-01-01') {
                                                                        echo date('d-m-Y', strtotime($importantDate['tender_closing']));
                                                                        $dayCount = getDaysBetween2Dates($importantDate['tender_closing'], date('Y-m-d'));
                                                                        echo '<br>' . $dayCount . ' Days';
                                                                    } else {
                                                                        echo '-';
                                                                    } ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v  <?php
                                                                if ($projectDetailsData->technical_evaluation == 1) {
                                                                    echo 'bg-green'; // Completed
                                                                } elseif ($projectDetailsData->technical_evaluation == 0) {
                                                                    echo 'bg-yellow'; // Pending
                                                                } else {
                                                                    echo 'bg-red'; // Not Updated
                                                                }
                                                                ?>">
                                            <p><?= $this->lang->line('technical_evaluation'); ?></p>
                                            <h3 class="sub-card-vl"><?php if (isset($importantDate['technical_evaluation']) && strtotime($importantDate['technical_evaluation']) && $importantDate['technical_evaluation'] != '1970-01-01') {
                                                                        echo date('d-m-Y', strtotime($importantDate['technical_evaluation']));
                                                                        $dayCount = getDaysBetween2Dates($importantDate['technical_evaluation'], date('Y-m-d'));
                                                                        echo '<br>' . $dayCount . ' Days';
                                                                    } else {
                                                                        echo '-';
                                                                    } ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v  <?php
                                                                if ($projectDetailsData->financial_evaluation == 1) {
                                                                    echo 'bg-green'; // Completed
                                                                } elseif ($projectDetailsData->financial_evaluation == 0) {
                                                                    echo 'bg-yellow'; // Pending
                                                                } else {
                                                                    echo 'bg-red'; // Not Updated
                                                                }
                                                                ?>">
                                            <p><?= $this->lang->line('financial_evaluation'); ?></p>
                                            <h3 class="sub-card-vl"><?php if (isset($importantDate['financial_evaluation']) && strtotime($importantDate['financial_evaluation']) && $importantDate['financial_evaluation'] != '1970-01-01') {
                                                                        echo date('d-m-Y', strtotime($importantDate['financial_evaluation']));
                                                                        $dayCount = getDaysBetween2Dates($importantDate['financial_evaluation'], date('Y-m-d'));
                                                                        echo '<br>' . $dayCount . ' Days';
                                                                    } else {
                                                                        echo '-';
                                                                    } ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->


                                    <div class="list-item">
                                        <div class="sub-card-v  <?php
                                                                if ($projectDetailsData->financial_sanction == 1) {
                                                                    echo 'bg-green'; // Completed
                                                                } elseif ($projectDetailsData->financial_sanction == 0) {
                                                                    echo 'bg-yellow'; // Pending
                                                                } else {
                                                                    echo 'bg-red'; // Not Updated
                                                                }
                                                                ?>">
                                            <p><?= $this->lang->line('financial_sanction'); ?></p>
                                            <h3 class="sub-card-vl"> <?php if (isset($importantDate['financial_sanction']) && strtotime($importantDate['financial_sanction']) && $importantDate['financial_sanction'] != '1970-01-01') {
                                                                            echo date('d-m-Y', strtotime($importantDate['financial_sanction']));
                                                                            $dayCount = getDaysBetween2Dates($importantDate['financial_sanction'], date('Y-m-d'));
                                                                            echo '<br>' . $dayCount . ' Days';
                                                                        } else {
                                                                            echo '-';
                                                                        } ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v  <?php
                                                                if ($projectDetailsData->loi_issued == 1) {
                                                                    echo 'bg-green'; // Yes
                                                                } elseif ($projectDetailsData->loi_issued == 0) {
                                                                    echo 'bg-yellow'; // No
                                                                } else {
                                                                    echo 'bg-red'; // Not Updated
                                                                }
                                                                ?>">
                                            <p><?= $this->lang->line('loi'); ?></p>
                                            <h3 class="sub-card-vl"><?= ($importantDate['loi'] != '' && $importantDate['loi'] != '-' && $importantDate['loi'] != 'NO' && $importantDate['loi'] != '1970-01-01') ? date('d-m-Y', strtotime($importantDate['loi'])) : '-'; ?>

                                                <?php if ($importantDate['loi'] != 'NO' && $importantDate['loi'] != '' && $importantDate['loi'] != '-' && $importantDate['loi'] != '1970-01-01') {
                                                    $dayCount = getDaysBetween2Dates($importantDate['loi'], date('Y-m-d'));
                                                    echo '<br>' . $dayCount . ' Days';
                                                }      ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v <?php
                                                                if ($projectDetailsData->agreement_signed == 1) {
                                                                    echo 'bg-green'; // Yes
                                                                } elseif ($projectDetailsData->agreement_signed == 0) {
                                                                    echo 'bg-yellow'; // No
                                                                } else {
                                                                    echo 'bg-red'; // Not Updated
                                                                }
                                                                ?>">
                                            <p><?= $this->lang->line('agreement'); ?></p>
                                            <h3 class="sub-card-vl"><?= ($importantDate['agreement'] != '' && $importantDate['agreement'] != '-' && $importantDate['agreement'] != 'NO' && $importantDate['agreement'] != '1970-01-01') ? date('d-m-Y', strtotime($importantDate['agreement'])) : '-'; ?>
                                                <?php if ($importantDate['agreement'] != 'NO' && $importantDate['agreement'] != '' && $importantDate['agreement'] != '-' && $importantDate['agreement'] != '1970-01-01') {
                                                    $dayCount = getDaysBetween2Dates($importantDate['agreement'], date('Y-m-d'));
                                                    echo '<br>' . $dayCount . ' Days';
                                                }  ?>

                                            </h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v <?php
                                                                if ($projectDetailsData->work_order_issued == 1) {
                                                                    echo 'bg-green'; // Yes
                                                                } elseif ($projectDetailsData->work_order_issued == 0) {
                                                                    echo 'bg-yellow'; // No
                                                                } else {
                                                                    echo 'bg-red'; // Not Updated
                                                                }
                                                                ?>">
                                            <p><?= $this->lang->line('work_order_issued'); ?></p>
                                            <h3 class="sub-card-vl"><?php if (isset($importantDate['work_order_issued']) && strtotime($importantDate['work_order_issued']) && $importantDate['work_order_issued'] != 'NO' && $importantDate['work_order_issued'] != '1970-01-01') {
                                                                        echo  date('d-m-Y', strtotime($importantDate['work_order_issued']));
                                                                        $dayCount = getDaysBetween2Dates($importantDate['work_order_issued'], date('Y-m-d'));
                                                                        echo '<br>' . $dayCount . ' Days';
                                                                    } else {
                                                                        echo '-';
                                                                    } ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v  <?php
                                                                if ($projectDetailsData->implementation_start == 1) {
                                                                    echo 'bg-green'; // Yes
                                                                } elseif ($projectDetailsData->implementation_start == 0) {
                                                                    echo 'bg-yellow'; // No
                                                                } else {
                                                                    echo 'bg-red'; // Not Updated
                                                                }
                                                                ?>">
                                            <p><?= $this->lang->line('work_completion'); ?></p>
                                            <h3 class="sub-card-vl"><?php if (isset($importantDate['work_completion']) && strtotime($importantDate['work_completion']) && $importantDate['work_completion'] != 'NO' && $importantDate['work_completion'] != '1970-01-01') {
                                                                        echo date('d-m-Y', strtotime($importantDate['work_completion']));
                                                                        $dayCount = getDaysBetween2Dates($importantDate['work_completion'], date('Y-m-d'));
                                                                        echo '<br>' . $dayCount . ' Days';
                                                                    } else {
                                                                        echo '-';
                                                                    } ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                </div>
                                <!-- ./row -->

                            </div>
                        </div>

                        <div class="card simastha-card-light">
                            <div class="card-header">
                                <h2 class="card-title"><i class="fas fa-wallet"></i><?= $this->lang->line('project_financials'); ?></h2>
                            </div>
                            <div class="card-body">
                                <div class="grid-li-view">
                                    <div class="list-item">
                                        <div class="sub-card-v <?php
                                                                if ($projectDetailsData->division_committee_approval == 1) {
                                                                    echo 'bg-green'; // Completed
                                                                } elseif ($projectDetailsData->division_committee_approval == 2) {
                                                                    echo 'bg-yellow'; // Pending
                                                                } elseif ($projectDetailsData->division_committee_approval == 3) {
                                                                    echo 'bg-gray'; // Not Required
                                                                } else {
                                                                    echo 'bg-red'; // Not Updated
                                                                }
                                                                ?>">
                                            <p>Divisional Committee Approval</p>
                                            <h3 class="sub-card-vl"> <?= (isset($projectDetailsData->division_committee_sanctioned_amount) && $projectDetailsData->division_committee_sanctioned_amount > 0)
                                                                            ? number_format($projectDetailsData->division_committee_sanctioned_amount / 10000000, 2) . " Cr."
                                                                            : "-"; ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v <?php
                                                                if ($importantDate['committee_approval_status'] == 1) {
                                                                    echo 'bg-green'; // Completed
                                                                } elseif ($importantDate['committee_approval_status'] == 2) {
                                                                    echo 'bg-yellow'; // Pending
                                                                } elseif ($importantDate['committee_approval_status'] == 3) {
                                                                    echo 'bg-gray'; // Not Required
                                                                } else {
                                                                    echo 'bg-red'; // Not Updated
                                                                }
                                                                ?>">
                                            <p><?= $this->lang->line('cs_committee_approval'); ?></p>
                                            <h3 class="sub-card-vl"> <?= (isset($projectFinancial['committee_approval']) && $projectFinancial['committee_approval'] > 0)
                                                                            ? number_format($projectFinancial['committee_approval'] / 10000000, 2) . " Cr."
                                                                            : "-"; ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v <?php
                                                                if ($importantDate['mantri_parishad_samiti_approval_status'] == 1) {
                                                                    echo 'bg-green'; // Completed
                                                                } elseif ($importantDate['mantri_parishad_samiti_approval_status'] == 2) {
                                                                    echo 'bg-yellow'; // Pending
                                                                } elseif ($importantDate['mantri_parishad_samiti_approval_status'] == 3) {
                                                                    echo 'bg-gray'; // Not Required
                                                                } else {
                                                                    echo 'bg-red'; // Not Updated
                                                                }
                                                                ?>">
                                            <p><?= $this->lang->line('mantri_parishad_approval'); ?></p>
                                            <h3 class="sub-card-vl"><?= (isset($projectFinancial['mantri_parishad_samiti_approval']) && $projectFinancial['mantri_parishad_samiti_approval'] > 0)
                                                                        ? number_format($projectFinancial['mantri_parishad_samiti_approval'] / 10000000, 2) . " Cr."
                                                                        : "-"; ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v">
                                            <p><?= $this->lang->line('land_acquisition'); ?></p>
                                            <h3 class="sub-card-vl"> <?= (isset($projectFinancial['land_acquisition']) && $projectFinancial['land_acquisition'] > 0)
                                                                            ? number_format($projectFinancial['land_acquisition'] / 10000000, 2) . " Cr."
                                                                            : $projectFinancial['requiredLastAndcompensation']; ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v">
                                            <!-- <p><//?= $this->lang->line('completion');?></p> -->

                                            <p>Compensation</p>
                                            <h3 class="sub-card-vl"> <?= (isset($projectFinancial['compensation']) && $projectFinancial['compensation'] > 0)
                                                                            ? number_format($projectFinancial['compensation'] / 10000000, 2) . " Cr."
                                                                            : $projectFinancial['requiredLastAndcompensation']; ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v <?php
                                                                if ($importantDate['technical_sanction_status'] == 1) {
                                                                    echo 'bg-green'; // Completed
                                                                } elseif ($importantDate['technical_sanction_status'] == 2) {
                                                                    echo 'bg-yellow'; // Pending
                                                                } elseif ($importantDate['technical_sanction_status'] == 3) {
                                                                    echo 'bg-gray'; // Not Required
                                                                } else {
                                                                    echo 'bg-red'; // Not Updated
                                                                }
                                                                ?>">
                                            <p><?= $this->lang->line('technical_sanction'); ?></p>
                                            <h3 class="sub-card-vl"><?= (isset($projectFinancial['technical_sanction']) && $projectFinancial['technical_sanction'] > 0)
                                                                        ? number_format($projectFinancial['technical_sanction'] / 10000000, 2) . " Cr."
                                                                        : "-"; ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->

                                    <div class="list-item">
                                        <div class="sub-card-v <?php
                                                                if ($importantDate['technical_sanction_status'] == 1) {
                                                                    echo 'bg-green'; // Completed
                                                                } elseif ($importantDate['technical_sanction_status'] == 2) {
                                                                    echo 'bg-yellow'; // Pending
                                                                } elseif ($importantDate['technical_sanction_status'] == 3) {
                                                                    echo 'bg-gray'; // Not Required
                                                                } else {
                                                                    echo 'bg-red'; // Not Updated
                                                                }
                                                                ?>">
                                            <p><?= $this->lang->line('administrative_sanction'); ?></p>
                                            <h3 class="sub-card-vl"><?= (isset($projectFinancial['administrative_sanction']) && $projectFinancial['administrative_sanction'] > 0)
                                                                        ? number_format($projectFinancial['administrative_sanction'] / 10000000, 2) . " Cr."
                                                                        : "-"; ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->

                                    <div class="list-item">
                                        <div class="sub-card-v <?php
                                                                if ($projectDetailsData->agreement_signed == 1) {
                                                                    echo 'bg-green'; // Yes
                                                                } elseif ($projectDetailsData->agreement_signed == 0) {
                                                                    echo 'bg-yellow'; // No
                                                                } else {
                                                                    echo 'bg-red'; // Not Updated
                                                                }
                                                                ?>">
                                            <p><?= $this->lang->line('agreement') ?></p>
                                            <h3 class="sub-card-vl"> <?= (isset($projectFinancial['agreement']) && $projectFinancial['agreement'] > 0)
                                                                            ? number_format($projectFinancial['agreement'] / 10000000, 2) . " Cr."
                                                                            : "-"; ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->

                                    <div class="list-item d-none">
                                        <div class="sub-card-v">
                                            <p><?= $this->lang->line('fund_sanctioned') ?></p>
                                            <h3 class="sub-card-vl"><?= (isset($projectFinancial['fund_sanctioned']) && is_numeric($projectFinancial['fund_sanctioned']) && $projectFinancial['fund_sanctioned'] > 0)
                                                                        ? number_format((float)$projectFinancial['fund_sanctioned'] / 10000000, 2) . " Cr."
                                                                        : "-"; ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->

                                    <div class="list-item">
                                        <div class="sub-card-v">
                                            <p><?= $this->lang->line('fund_released') ?></p>
                                            <h3 class="sub-card-vl"> <?= (isset($projectFinancial['fund_released']) && $projectFinancial['fund_released'] > 0)
                                                                            ? number_format($projectFinancial['fund_released'] / 10000000, 2) . " Cr."
                                                                            : "-"; ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v">
                                            <p><?= $this->lang->line('invoice_raised_Cr') ?></p>
                                            <h3 class="sub-card-vl"> </h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="list-item">
                                        <div class="sub-card-v">
                                            <p><?= $this->lang->line('fund_utilized') ?></p>
                                            <h3 class="sub-card-vl"><?= (isset($projectFinancial['fund_utilized']) && $projectFinancial['fund_utilized'] > 0)
                                                                        ? number_format($projectFinancial['fund_utilized'] / 10000000, 2) . " Cr."
                                                                        : "-"; ?></h3>
                                        </div>
                                    </div>
                                    <!-- ./col -->

                                </div>
                                <!-- ./row -->
                            </div>
                        </div>
                    </div>


                    <div class="col-lg-12">
                        <div id="projectPhysicalProgressFilter">
                            <?= $projectPhysicalProgressFilter ?>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div id="projectPhysicalProgressC">
                            <div class="details-card-view graph-view-card">
                                <div class="card simastha-card-light mb-3" id="visualization">
                                    <div class="card-header">
                                        <h2 class="card-title">Visualizations</h2>
                                    </div>
                                    <div class="card-body pb-3 pt-2">
                                        <div class="row mb-2">

                                            <div class="col-xl-4">
                                                <div class="card border">
                                                    <div class="card-body">
                                                        <figure class="highcharts-figure">
                                                            <div id="demo-pie" class="chart-container"></div>
                                                        </figure>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-4 ">
                                                <div class="card border">
                                                    <div class="card-body">
                                                        <figure class="highcharts-figure">
                                                            <div id="demo-pie3" class="chart-container"></div>
                                                        </figure>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-4">
                                                <div class="card border">
                                                    <div class="card-body">
                                                        <figure class="highcharts-figure">
                                                            <div id="demo-pie2" class="chart-container"></div>
                                                        </figure>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="grid-container grid-container--fit">

                                            <div class="grid-element areaForAqiManpowerDiv" style="display:none;padding-left: 0px;padding-right: 15px;">

                                                <div class="card heightSetMan border">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <h3 class="Manpower">Actual Progress Vs. Planned Progress</h3>
                                                            </div>
                                                        </div>
                                                        <figure class="highcharts-figure">
                                                            <div id="chart_3" style="height:461px ;"></div>
                                                        </figure>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="grid-element" style="display:block;">
                                                <div class="card heightSetMan border">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <h3 class="Manpower">Activity Status</h3>
                                                            </div>
                                                        </div>
                                                        <figure class="highcharts-figure">
                                                            <div id="heat_chart" style="height:461px ;"></div>
                                                        </figure>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- <div class="grid-element" style="padding-left: 16px; padding-right: 0px;">
                                                <div class="card heightSetMan border">
                                                    <div class="card-body">
                                                        <div class="row text-center" style="margin: 0px;">
                                                            <div class="col-md-12" style="padding: 0px;">
                                                                <h4 class="Manpower" id="header-activity-status">Activity Status (<?= @$activityStatusData['schedule_started']['total_activity']; ?>)
                                                                </h4>
                                                            </div>
                                                            <div class="input-group mb-3 input-group-sm activitiesSchedules">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text">Activities scheduled to be</span>
                                                                </div>
                                                                <select onchange="refreshActivityStatusChart()" id="activity_status_progress_type" class="form-control form-control-sm">
                                                                    <option value="started" selected="selected">Started</option>
                                                                    <option value="completed">Completed</option>
                                                                </select>
                                                                <div class="input-group-append">
                                                                    <span class="input-group-text">in last</span>
                                                                </div>
                                                                <input onchange="getActivityStatusData()" id="activity_status_days" type="number" value="7" step="1" min="1" class="form-control">
                                                                <div class="input-group-append">
                                                                    <span class="input-group-text">days</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <figure class="highcharts-figure">
                                                            <div id="activity-status-chart"></div>
                                                        </figure>
                                                    </div>
                                                </div>
                                            </div> -->

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- ./col -->
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Modal -->
<div class="modal fade simastha-modal" id="viewContactInformation" tabindex="-1" aria-labelledby="viewContactInformationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewContactInformationModalLabel"><?= $this->lang->line('contact_information') ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="grid-view-tbl">
                    <div class="table-responsive mobile-table-view">
                        <table class="table  table-bordered">
                            <thead>
                                <tr>
                                    <th><?= $this->lang->line('s_no') ?></th>
                                    <th><?= $this->lang->line('type') ?></th>
                                    <th><?= $this->lang->line('designation') ?></th>
                                    <th><?= $this->lang->line('name') ?></th>
                                    <th><?= $this->lang->line('agency') ?></th>
                                    <th><?= $this->lang->line('email') ?></th>
                                    <th><?= $this->lang->line('mobile') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $cnt = 0;
                                if (isset($UserContactList)) {
                                    foreach ($UserContactList as $projectContactData) {
                                        if (!empty($projectContactData['contact_user_officer_type'])) {
                                            $cnt++; ?>
                                            <tr>
                                                <td><?= $cnt; ?></td>
                                                <td><?= $projectContactData['contact_user_officer_type'] ?></td>
                                                <td><?php echo $projectContactData['contact_user_designation']; ?></td>
                                                <td><?php echo $projectContactData['contact_user_name']; ?></td>
                                                <td><?php echo $projectContactData['contact_user_agency']; ?></td>
                                                <td><?php echo $projectContactData['contact_user_email']; ?></td>
                                                <td><?php echo $projectContactData['contact_user_mobile']; ?></td>
                                            </tr>
                                <?php }
                                    }
                                } else {
                                    echo "<tr><td colspan='7' class='text-center'>No record found!</td><tr>";
                                } ?>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade simastha-modal" id="stakeholderDetails" tabindex="-1" aria-labelledby="stakeholderDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="stakeholderDetailsModalLabel"><?= $this->lang->line('stakeholders') ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="grid-li-view">
                    <?php if (!empty($stackeholder)) {
                        foreach ($stackeholder as $agencData) { ?>
                            <div class="list-item">
                                <div class="sub-card-v">
                                    <!-- <p>Critical Project</p> -->
                                    <h3 class="sub-card-vl"><?= $agencData->agency_name; ?></h3>
                                </div>
                            </div>
                    <?php }
                    } ?>
                    <!-- ./col -->
                </div>
                <!-- ./row -->
            </div>
        </div>
    </div>
</div>

<!-- Reusable Modal -->
<div class="modal simastha-modal fade" id="dynamicModal" tabindex="-1" role="dialog" aria-labelledby="dynamicManpowerModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="dynamicModalLabel"></h5>
                <button type="button" class="close dynamicModalClose" aria-label="Close">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="grid-view-tblu table-responsivett" id="dynamicModalContent">
                    loading...
                </div>
            </div>
        </div>
    </div>
</div>
<script>

</script>
<script>
    function loadInspectionAllotmentAtrData() {
        var ProjectId = <?= $projectDetailsData->project_id ?>;
        $.ajax({
            url: '<?= base_url("ATRDashboard/AllotmentinspectionAtrData") ?>',
            type: 'POST',
            data: {
                project_id: ProjectId
            },
            success: function(response) {
                // Replace the HTML content
                $('#ispectionAllotmentDataDiv').html(response);
            },
        });

    }


    $(document).ready(function() {

        setTimeout(function() {
            loadInspectionAllotmentAtrData();
        }, 500);



        const lightbox = GLightbox({
            selector: ".glightbox__profile, .glightbox"
        });

        let $slides = $(".slider-fade li");
        let current = 0;

        $slides.eq(current).fadeIn();

        function nextSlide() {
            $slides.eq(current).fadeOut(1000);
            current = (current + 1) % $slides.length;
            $slides.eq(current).fadeIn(1000);
        }

        setInterval(nextSlide, 3000);



        var graphRecords = '<?= json_encode($graphRecords) ?>';
        var totalTask = '<?= $totalTask ?>';
        loadPhysicalProgress(graphRecords, totalTask);


        var delayedPro = '<?= json_encode($delayedPro) ?>';
        var total_delayedPro = '<?= $total_delayedPro ?>';
        taskDelayed(delayedPro, total_delayedPro);

        var lastModifiedInDays = '<?= json_encode($lastModifiedInDays) ?>';
        var total_activites = '<?= $total_activites ?>';
        loadModifiedProgress(lastModifiedInDays, total_activites);

        var chartData = '<?= json_encode($chartData) ?>'
        activityStatus(chartData);
       // getActivityStatusData()

    });
</script>
<script>
    function loadPhysicalProgress(graphRecords, totalTask) {
        Highcharts.chart('demo-pie', {
            plotOptions: {
                series: {
                    cursor: 'pointer',
                    point: {
                        events: {
                            click: function() {
                                var departmentId = $('#department-filter option:selected').val();
                                if (departmentId) {
                                    var url = this.options.url;
                                    var department = encodeURI(departmentId);
                                    location.href = url + "&department=" + department;
                                } else {
                                    location.href = this.options.url;
                                }
                                // location.href = "http://demopwc.in/centralvista/html/reporting.php";
                            }
                        }
                    }
                }
            },
            series: [{
                type: 'treemap',
                showInLegend: true,
                legendType: 'point',
                layoutAlgorithm: 'squarified',

                data: JSON.parse(graphRecords),
                dataLabels: {
                    enabled: true,
                    distance: -55,
                    style: {
                        fontSize: 15
                    },
                    formatter: function() {
                        //return this.point.total1;
                        return this.point.name;
                    }
                },
            }],
            credits: {
                enabled: false
            },
            title: {
                text: 'Task Progress Status (' + totalTask + ' Tasks)',
                style: {
                    fontSize: 13,
                    fontWeight: '600'
                },
            },
            tooltip: {
                formatter: function() {
                    //var a = '<br/>';
                    var b = "<br/>";
                    /* $.each(this.point.departments,function(i,v){
                        a = a + v.Group_Name+': '+v.total_number+'<br/>';       
                        }) 
                    */
                    console.log(this.point.total1, this.point.overallAvg);
                    b = 'Total Tasks =' + this.point.total1 + '<br/>';
                    return ' ' + b +
                        this.point.total_records + '<br>';
                }
            }
        });
    }

    function loadModifiedProgress(graphRecords, totalTask) {
        Highcharts.chart('demo-pie2', {
            chart: {
                type: 'pie',
                options3d: {
                    enabled: true,
                    alpha: 45,
                    beta: 0
                }
            },

            title: {
                text: 'Activity Progress (Last Updated)',
                style: {
                    fontSize: 15,
                    fontWeight: '600'
                },
            },

            plotOptions: {
                pie: {
                    allowPointSelect: true,
                    cursor: 'pointer',
                    depth: 35
                },
                series: {
                    cursor: 'pointer',
                    showInLegend: true,
                    dataLabels: {
                        enabled: true,
                        distance: -40,
                        style: {
                            fontSize: 15
                        },
                        formatter: function() {
                            //return this.point.total1;
                            return this.point.percentage.toFixed() + "%";
                        }
                    },
                    point: {
                        events: {
                            click: function() {
                                location.href = this.options.url;
                                // location.href = "http://demopwc.in/centralvista/html/reporting.php";
                            }
                        }
                    }
                }
            },

            series: [{
                name: 'Projects',
                colorByPoint: true,
                data: JSON.parse(graphRecords)
            }],
            credits: {
                enabled: false
            },
            tooltip: {
                formatter: function() {
                    // console.log(this.point);
                    return "<b>Total Activities: </b>" + this.point.total + "<br/><b>" + this.point.name +
                        ':</b> ' + this.point.y + ' Activities<br>';
                }
            }
        });
    }

    function taskDelayed(graphRecords, totalTask) {
        Highcharts.chart('demo-pie3', {
            chart: {
                type: 'pie',
                options3d: {
                    enabled: true,
                    alpha: 45
                }
            },

            title: {
                text: 'Task Delay In Days (' + totalTask + ')',
                style: {
                    fontSize: 15,
                    fontWeight: '600'
                },
            },

            plotOptions: {
                pie: {
                    innerSize: 100,
                    depth: 45
                },
                series: {
                    cursor: 'pointer',
                    showInLegend: true,
                    dataLabels: {
                        enabled: true,
                        distance: -40,
                        style: {
                            fontSize: 15
                        },
                        formatter: function() {
                            //return this.point.total1;
                            return this.point.percentage.toFixed() + "%";
                        }
                    },
                    point: {
                        events: {
                            click: function() {
                                location.href = this.options.url;
                                // location.href = "http://demopwc.in/centralvista/html/reporting.php";
                            }
                        }
                    }
                }
            },

            series: [{
                name: 'Projects',
                colorByPoint: true,
                data: JSON.parse(graphRecords)
            }],
            credits: {
                enabled: false
            },
            tooltip: {
                formatter: function() {
                    // console.log(this.point);
                    //return "<b>Total Task: </b>"+this.point.total+"<br/><b>"+this.point.name + ':</b> '+this.point.y+' Delayed<br>';
                    return "" + this.point.name + ':</b> ' + this.point.y + ' <br>';
                }
            }
        });
    }

    function loadActualVsRequiredGraphPerProject(data) {
        $('#title').text("Project: " + data.project_title);
        Highcharts.chart('chart_3', {
            chart: {
                type: 'areaspline'
            },
            title: {
                text: ''
            },

            xAxis: {
                categories: data.graphDates
            },
            yAxis: {
                title: {
                    text: 'Progress (in %)'
                }
            },
            tooltip: {
                shared: true,
                valueSuffix: ' %'
            },
            credits: {
                enabled: false
            },
            plotOptions: {
                areaspline: {
                    fillOpacity: 0.5
                }
            },
            series: data.graphData
        });
    }

    function activityStatus(chartData) {
        // console.log($.type(JSON.parse(chartData)))
        Highcharts.chart('heat_chart', {
            chart: {
                backgroundColor: 'transparent',
                type: 'heatmap',
                marginTop: 40,
                marginBottom: 80,
                plotBorderWidth: 1
            },

            plotOptions: {
                series: {
                    cursor: 'pointer',
                    point: {
                        events: {
                            click: function() {
                                // alert('Category: ' + this.x + ', value: ' + this.y);
                                var activityType = this.x;
                                var percentage = this.y;
                                var project = $('#project_id').val();
                                if (project == '') {
                                    project = 'All';
                                }
                                window.location =
                                    "<?= base_url() ?>dashboard/activityListingHeatChart/delayedontime/" +
                                    activityType + "/" + percentage + "/" + project;
                            }
                        }
                    }
                }
            },

            title: {
                text: '',
                display: false
            },

            xAxis: {
                categories: ['', 'Delayed', 'Ontime'],
                labels: {
                    rotation: 0
                }


            },

            yAxis: {
                categories: ['0% - 25%', '26% - 50%', '51% - 75%', '76% - 100%'],
                text: '',
                display: true,
                title: {
                    text: 'Physical Progress'
                }
            },



            colorAxis: {
                min: 0,
                minColor: '#fba968',
                maxColor: '#F37500'
            },

            legend: {
                align: 'right',
                layout: 'vertical',
                margin: 0,
                verticalAlign: 'top',
                y: 25,
                symbolHeight: 280
            },

            tooltip: {
                formatter: function() {
                    // return getPointCategoryName(this.point, 'x') + ' activities with progress between <b>' +
                    // getPointCategoryName(this.point, 'y') + '</b> = <b>' + this.point.value + '</b> ';
                    //return '<b>' + getPointCategoryName(this.point, 'x') + '</b>  <br><b>' +this.point.value + '</b> Activities <br> Activities <br><b>' + getPointCategoryName(this.point, 'y') + '</b>';
                }
            },
            exporting: {
                buttons: {
                    contextButton: {
                        enabled: false
                    }
                }
            },
            series: [{
                name: 'Activity Status',
                borderWidth: 1,
                data: JSON.parse(chartData),
                dataLabels: {
                    enabled: true,
                    color: '#000000'
                }
            }],
            credits: {
                enabled: false
            },
            responsive: {
                rules: [{
                    condition: {
                        maxWidth: 100
                    },
                    chartOptions: {
                        yAxis: {
                            labels: {
                                formatter: function() {
                                    return this.value.charAt(0);
                                }
                            }
                        }
                    }
                }]
            }

        });
    }

    function refreshActivityStatusChart() {
        let status_type = $("#activity_status_progress_type").val();
        var categories;
        var data;
        if (status_type == 'started') {
            $("#header-activity-status").html("Activity Status (" + activityStatusChartData.schedule_started
                .total_activity + ")");
            // console.log("Activity Status (" + activityStatusChartData.schedule_started.total_activity + ")");
            categories = ['Delayed', 'Ontime', 'Completed'];
            data = [activityStatusChartData.schedule_started.delayed, activityStatusChartData.schedule_started.ontime,
                activityStatusChartData.schedule_started.completed
            ];
        } else if (status_type == 'completed') {
            $("#header-activity-status").html("Activity Status (" + activityStatusChartData.schedule_completed
                .total_activity + ")");
            // console.log("Activity Status (" + activityStatusChartData.schedule_completed.total_activity + ")");
            //categories = [ 'Delayed Not Started', 'Delayed Started', 'Completed'];
            categories = ['Delayed Not Started', 'Delayed Started'];
            //data = [activityStatusChartData.schedule_completed.notstart, activityStatusChartData.schedule_completed.delayed, activityStatusChartData.schedule_completed.completed];
            data = [activityStatusChartData.schedule_completed.notstart, activityStatusChartData.schedule_completed
                .delayed
            ];
        }
        // console.log(activityStatusChartData);
        Highcharts.chart('activity-status-chart', {
            chart: {
                type: 'bar'
            },
            title: {
                text: ''
            },
            xAxis: {
                categories: categories,
                title: {
                    text: null
                }
            },
            yAxis: {
                min: 0,
                title: {
                    text: '',
                    align: 'high'
                },
                labels: {
                    overflow: 'justify'
                }
            },
            tooltip: {
                valueSuffix: ' activities'
            },
            plotOptions: {
                bar: {
                    dataLabels: {
                        enabled: true
                    }
                },
                series: {
                    cursor: 'pointer',
                    point: {
                        events: {
                            click: function() {
                                openActivityStatusListing(this.category);
                                //location.href = "<?= base_url() ?>dashboard/DashboardTasksActivityStatusListing/YTNjN1gwdEduWVNzYnl5MnJBNm9Idz09/ZlRWK09vaUNaK2NsSVFMY3QvK1NDdz09";
                                // location.href = "http://demopwc.in/centralvista/html/reporting.php";
                            }
                        }
                    }
                }
            },

            credits: {
                enabled: false
            },
            series: [{
                name: 'Activity',
                data: data,
                color: '#fbef96'
            }]
        });

    }



    $(document).ready(function() {
        var $container = $(".stepper-container");
        let scrollSpeed = 1.5; // smooth speed
        let direction = 1; // 1 = right, -1 = left
        let interval = null;
        let autoScrollActive = true;

        function startAutoScroll() {
            if (interval) clearInterval(interval);
            interval = setInterval(() => {
                var maxScroll = $container[0].scrollWidth - $container.innerWidth();
                var newScroll = $container.scrollLeft() + (scrollSpeed * direction);

                if (newScroll >= maxScroll) direction = -1;
                if (newScroll <= 0) direction = 1;

                $container.scrollLeft(newScroll);
            }, 20);
        }

        function stopAutoScroll() {
            clearInterval(interval);
            autoScrollActive = false;
        }

        // Start auto-scroll
        startAutoScroll();

        // Pause on hover
        $container.hover(
            () => {
                if (autoScrollActive) clearInterval(interval);
            },
            () => {
                if (autoScrollActive) startAutoScroll();
            }
        );

        // Manual navigation
        $("#nextStep").on("click", function() {
            stopAutoScroll();
            $container.stop().animate({
                scrollLeft: "+=100"
            }, 300);
        });

        $("#prevStep").on("click", function() {
            stopAutoScroll();
            $container.stop().animate({
                scrollLeft: "-=100"
            }, 300);
        });
    });
</script>
<script>
    (function() {
        const progressData = <?= json_encode($progressData ?? []); ?>;

        const NumberOfDayDelay = <?= json_encode($NumberOfDayDelay ?? 0); ?>;

        if (!document.getElementById('progressChart')) {
            console.warn("Chart div not found yet");
            return;
        }

        if (!progressData || progressData.length === 0) {
            document.getElementById('progressChart').innerText = "No progress data available.";
            return;
        }

        const rawDates = progressData.map(d => d.progress_date);
        const rawActual = progressData.map(d => parseFloat(d.actual_progress) || null);
        const rawExpected = progressData.map(d => parseFloat(d.expected_progress) || null);

        var expectedEndDateOfProject = rawDates[rawDates.length - 1];
        // var formattedDate = expectedEndDateOfProject.format("DD-MM-YYYY"); 

        // console.log(formattedDate,' formattedDate formattedDate formattedDate')


        const avg = arr => {
            const valid = arr.filter(v => v !== null && !isNaN(v));
            return valid.length ? valid.reduce((a, b) => a + b, 0) / valid.length : null;
        };

        function getWeekNumber(d) {
            d = new Date(Date.UTC(d.getFullYear(), d.getMonth(), d.getDate()));
            d.setUTCDate(d.getUTCDate() + 4 - (d.getUTCDay() || 7));
            const yearStart = new Date(Date.UTC(d.getUTCFullYear(), 0, 1));
            return Math.ceil((((d - yearStart) / 86400000) + 1) / 7);
        }

        function groupData(mode) {
            const temp = {};
            rawDates.forEach((dateStr, i) => {
                const d = new Date(dateStr);
                const key = mode === 'weekly' ?
                    `${d.getFullYear()}-W${getWeekNumber(d)}` :
                    mode === 'monthly' ?
                    `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}` :
                    dateStr;

                if (!temp[key]) temp[key] = {
                    actual: [],
                    expected: []
                };
                temp[key].actual.push(rawActual[i]);
                temp[key].expected.push(rawExpected[i]);
            });

            const groupedDates = Object.keys(temp);
            const groupedActual = groupedDates.map(k => avg(temp[k].actual));
            const groupedExpected = groupedDates.map(k => avg(temp[k].expected));
            return {
                groupedDates,
                groupedActual,
                groupedExpected
            };
        }

        function renderChart(mode) {
            const {
                groupedDates,
                groupedActual,
                groupedExpected
            } = groupData(mode);
            Highcharts.chart('progressChart', {
                chart: {
                    type: 'line'
                },
                title: {
                    text: `Project Progress (Actual vs Planned) ${parseInt(NumberOfDayDelay) -1} Days Delay`
                },
                xAxis: {
                    categories: groupedDates
                },
                yAxis: {
                    title: {
                        text: 'Progress (%)'
                    },
                    min: 0,
                    max: 100
                },
                tooltip: {
                    shared: true,
                    valueSuffix: '%',
                    crosshairs: true
                },
                plotOptions: {
                    series: {
                        connectNulls: true,
                        dataLabels: {
                            enabled: true,
                            formatter() {
                                return this.y !== null ? this.y.toFixed(1) + '%' : '';
                            }
                        },
                        marker: {
                            enabled: true,
                            radius: 4
                        }
                    }
                },
                series: [{
                        name: 'Actual Progress',
                        data: groupedActual,
                        color: '#dc3545'
                    },
                    {
                        name: 'Planned Progress',
                        data: groupedExpected,
                        color: '#007bff',
                        dashStyle: 'ShortDash'
                    }
                ],
                legend: {
                    layout: 'horizontal',
                    align: 'center',
                    verticalAlign: 'bottom'
                }
            });
        }

        // Render default chart
        renderChart('weekly');

        // Handle dropdown
        document.getElementById('viewMode').addEventListener('change', function() {
            renderChart(this.value);
        });
    })();
</script>
<script>
    var markers = [];
    var zoomin = 10;
    var state_center = {
        lat: 23.1829,
        lng: 75.7682
    };
    var baseUrl = '<?= base_url() ?>';
    var kmlurls = JSON.parse('<?= $projectGeoLocationData ?>');
    $('#kmlCounthere').text(' (' + kmlurls.kmlLocationData.length + ') ');
    myMappip(kmlurls.kmlLocationData);

    function myMappip(kmlArray = []) {

        var maptilerKey = "<?= MAPKEY_MAPTILER ?>";

        // Destroy existing map if exists
        if (window.map) {
            window.map.remove();
            window.map = null;
        }

        var container = L.DomUtil.get("googleMappip");
        if (container != null) {
            container._leaflet_id = null;
        }

        window.map = L.map("googleMappip", {
            attributionControl: false,
            center: [23.1829, 75.7682],
            zoom: 12,
            scrollWheelZoom: true,
            dragging: true
        });

        L.tileLayer("https://api.maptiler.com/maps/hybrid/{z}/{x}/{y}.jpg?key=" + maptilerKey, {
            tileSize: 256,
            crossOrigin: true
        }).addTo(window.map);

        var allBounds = L.latLngBounds();
        var overlays = {};

        kmlArray.forEach(function(kmlData) {
            var url = baseUrl + 'uploads/location_document/' + kmlData.location_data;
            console.log("KML URL:", url);
            var track = new L.KML(url, {
                async: true
            });
            track.on("loaded", function() {
                var kmlName = kmlData.project_title || url.split('/').pop();
                overlays[kmlName] = track;
                track.eachLayer(function(layer) {
                    if (layer.getBounds) {
                        allBounds.extend(layer.getBounds());
                    } else if (layer.getLatLng) {
                        allBounds.extend(layer.getLatLng());
                    }
                });
            });
            window.map.addLayer(track);
        });

        window.layerControl = L.control.layers(null, overlays, {
            collapsed: false
        }).addTo(window.map);
    }
</script>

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