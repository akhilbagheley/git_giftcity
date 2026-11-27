<div class="main-content custom_scrollbar">

    <?php
    $projectDetailsData = $ProjectDetails[0];
    $projectProgressDetails = getProjectProgressDetails($projectDetailsData->project_id);
    $dateOne = !empty($projectDetailsData->updated_on) ? date('d M Y, H:i', strtotime($projectDetailsData->updated_on)) : '';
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



    $projectDates = $currentProjectData[0] ?? [];

    //print_data($projectDates);

    // 1. Agar default format ('d-m-Y') chahiye, toh dusra parameter dene ki zaroorat nahi hai
    $plannedStartDate = formatProjectDate($projectDates['project_start_date'] ?? '', 'd-m-Y');
    $plannedEndDate = formatProjectDate($projectDates['project_completion_date'] ?? '', 'd-m-Y');
    // Output: 10-04-2025

    // 2. Agar koi aur format chahiye, toh dusre parameter mein bhej do
    $expectedStartDateValue = formatProjectDate($projectDates['expectedStartDateValue'] ?? '', 'd-m-Y');
    $expectedEndDateValue = formatProjectDate($projectDates['expectedEndDateValue'] ?? '', 'd-m-Y');
    // Output: 2027-12-10






    ?>



    <!-- Main and Right Side -->
    <!-- <div class="widget-review-main-content-wrapper">

        <div class="review-header-data taskbar-admin-info" id="toggleProjectInformation" style="display: none;">
            <div class="last__update">
                <div class="admin-info-wrapper">
                    <span class="update_icon"><i class="fas fa-clock"></i> Last Updated Project information: </span>
                    <span class="update__time">15 Jun 2026, 16:43</span>
                </div>
                <div class="admin-info-wrapper">
                    <span class="update_icon"><i class="fas fa-user"></i> Last Updated By: </span>
                    <span class="update__time  tooltip-hover-text tooltip-text-wrapper" data-title="Simhasth (Mela Administrator)">
                        Simhasth (Mela Administrator) </span>
                </div>
            </div>
            <div class="header-btn btn-toolbar justify-content-end">
                <input type="hidden" name="project_id" id="project_id" value="815">
                <a href="javascript:void(0);" class="btn btn-warning ">
                    <i class=" fa fa-file-pdf"></i><span class="btn-text">Export PDF</span></a>

                <a class="btn btn-success" target="_blank" href="javascript:void(0);">
                    <i class="fas fa-pencil-alt"></i><span class="btn-text">Edit</span></a>

                <a href="javascript:void(0);" class="btn btn-info d-none">
                    <i class="fas fa-download"></i><span class="btn-text">Download Project Plan</span></a>

                <a href="javascript:void(0);" class="btn btn-info">
                    <i class="fas fa-download"></i><span class="btn-text">Download Project Plan</span></a>
                <button type="button" class="btn btn-primary" title="Stakeholder Details" data-toggle="modal" data-target="#stakeholderDetails"><i class="fas fa-users"></i><span class="btn-text">Stakeholders</span></button>
                <button type="button" class="btn btn-success" title="Contact Information" data-toggle="modal" data-target="#viewContactInformation"><i class="fas fa-address-book"></i><span class="btn-text">Contact Information</span></button>
            </div>
        </div>
    </div> -->

    <div class="main-content custom_scrollbar">
        <div class="widget-review-main-content-wrapper">
            <div class="widgtet-main-header widget-preview-header">
                <h2 class="widget-project-title tooltip-hover-text tooltip-text-wrapper" data-title="<?= $projectDetailsData->project_title; ?>"><?= $projectDetailsData->project_title; ?></h2>
                <div class="widget-btn-accordian">
                    <a href="javascript:void(0);"
                        class="widget-icon-text-btn js-toggle-section"
                        data-target="#toggleProjectInformation">
                        <i class="fas fa-chevron-down widget-toggle-icon"></i>
                        <span>Information</span>
                    </a>
                </div>
            </div>
            <div class="review-header-data taskbar-admin-info" id="toggleProjectInformation" style="display:none;">

                <?php if (isset($projectDetailsData) && !empty($projectDetailsData)) {
                    $userData = getUserDetailsByUserId($latestUserId)
                ?>

                    <div class="last__update">
                        <div class="admin-info-wrapper">
                            <span class="update_icon"><i class="fas fa-clock"></i> Last Updated Project information: </span>
                            <span class="update__time"><?= $latestDate; ?></span>
                        </div>
                        <div class="admin-info-wrapper">
                            <span class="update_icon"><i class="fas fa-user"></i> Last Updated By: </span>

                            <span class="update__time  tooltip-hover-text tooltip-text-wrapper" data-title="<?= $userData->user_full_name . ' (' . $userData->user_designation . ')' ?>">
                                <?= $userData->user_full_name . ' (' . $userData->user_designation . ')' ?>
                            </span>

                        </div>
                    </div>

                <?php } ?>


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
        <div class="widget-preview-rightbar-content preview-pd-lr pb-3">
            <div class="widget-preview-info-card-wrapper mb-3 widget-grid-column-2">
                <div class="widget-health-card-wrapper widget-preview-card-info widget-preview-light-green">
                    <div class="widget-card-header">
                        <h2 class="widget-header-title">
                            <span class="widget-header-icon">
                                <i class="mdi mdi-format-list-checks"></i>
                            </span>Health Index
                        </h2>
                    </div>
                    <div class="widget-card-body flex-direction-column">
                        <?php

                        $Nocpending = $Noccompleted = 0;
                        foreach ($NocDependencylistData as $nocDepenDencyData) {
                            if ($nocDepenDencyData->noc_status == 1) {
                                $Noccompleted = $Noccompleted + 1;
                            } else if ($nocDepenDencyData->noc_status == 0) {
                                $Nocpending = $Nocpending + 1;
                            }
                        }

                        $totalDependency = count($NocDependencylistData);

                        $result = get_project_amount_difference($projectDetailsData->project_id);


                        $ActualPhysicalProgress = (!empty($actualProgressText) && $actualProgressText > 0) ? number_format($actualProgressText, 2)  : '0';
                        $PlanPhysicalProgress = (!empty($expectedProgressText) && $expectedProgressText > 0) ? number_format($expectedProgressText, 2)  : '0';

                        $agreementStartDate = formatProjectDate($projectDetailsData->project_start_date);
                        $agreementEndDate   = formatProjectDate($projectDetailsData->project_completion_date);

                        // --- FIX 1: $PlanPhysicalProgress agar 0 ya empty hai toh check karein ---
                        if ($PlanPhysicalProgress > 0) {
                            $Step1 = ($ActualPhysicalProgress / $PlanPhysicalProgress) * 40;
                        } else {
                            $Step1 = 0;
                        }

                        $daysDiffTodayANDAgrrementStartDate = getDaysBetween2Dates($agreementStartDate, date('d-m-Y'));
                        $daysDiffAggrementEndDateANDToday   = getDaysBetween2Dates(date('d-m-Y'), $agreementEndDate);
                        $daysDiffAggrementEndDateANDAgreementStartDate = getDaysBetween2Dates($agreementStartDate, $agreementEndDate);

                        // --- FIX 2: Dates ka difference agar 0 hai toh check karein ---
                        if ($daysDiffAggrementEndDateANDAgreementStartDate > 0) {
                            $timeremainsasperAgreement = ($daysDiffAggrementEndDateANDToday) / ($daysDiffAggrementEndDateANDAgreementStartDate) * 100;
                        } else {
                            $timeremainsasperAgreement = 0;
                        }

                        // --- FIX 3: 100 - $timeremainsasperAgreement agar 0 ho raha ho toh check karein ---
                        $denominatorStep2 = 100 - $timeremainsasperAgreement;
                        if ($denominatorStep2 != 0) {
                            $step2 = $Step1 + ($ActualPhysicalProgress / $denominatorStep2) * 20;
                        } else {
                            $step2 = $Step1 + 0; // Agar 0 ho toh division skip karein
                        }

                        if ($totalDependency > 0) {
                            $step3 = $step2 + ($Noccompleted / $totalDependency) * 0.2 * $timeremainsasperAgreement;
                        } else {
                            $step3 = $step2;
                        }

                        $BoundaryDate1 = '30-06-2027';
                        $BoundaryDate2 = '30-09-2027';
                        $BoundaryDate3 = '31-12-2027';

                        if ($expectedEndDateValue < $BoundaryDate1) {
                            $step4 = $step3 + 20;
                        } else if ($expectedEndDateValue < $BoundaryDate2) {
                            $step4 = $step3 + 15;
                        } else if ($expectedEndDateValue < $BoundaryDate3) {
                            $step4 = $step3 + 10;
                        } else {
                            $step4 = $step3;
                        }

                        $finalHealthIndex = round($step4, 2);
                        if ($finalHealthIndex > 100) {
                            $finalHealthIndex = 100;
                        }





                        $current_health = isset($finalHealthIndex) ? (float)$finalHealthIndex : 0;

                        // Total Circumference for r=36 is approx 226.2
                        $total_circumference = 226.2;

                        // Kitna percentage progress dikhana hai, uske hisab se offset nikalenge
                        $dashoffset = $total_circumference - (($current_health / 100) * $total_circumference);
                        ?>

                        <div class="circle-progress widget-progress-circle progress-green">
                            <svg viewBox="0 0 90 90">
                                <circle class="bg-circle" cx="45" cy="45" r="36"></circle>

                                <circle class="progress-circle"
                                    cx="45"
                                    cy="45"
                                    r="36"
                                    style="
                                                stroke-dasharray: <?= $total_circumference ?>; 
                                                stroke-dashoffset: <?= $dashoffset ?>;
                                            ">
                                </circle>
                            </svg>
                            <div class="percent">
                                <?= number_format($finalHealthIndex, 2) ?><small>%</small>
                            </div>
                        </div>

                        <ul class="widget-preview-list-wrapper">
                            <li class="item-list-icon" title="Project Category">
                                <span class="widget-list-label-icon"><i class="fas fa-layer-group"></i></span>
                                <span class="label">Critical:</span>
                                <span class="value <?= ($projectDetailsData->is_critical_project == 1) ? 'badge bg-danger text-white' : 'badge bg-success text-white' ?>">
                                    <?= is_critical_project($projectDetailsData->is_critical_project); ?>
                                </span>
                            </li>
                            <li class="item-list-icon" title="Project Type">
                                <span class="widget-list-label-icon"><i class="fas fa-tools"></i></span>
                                <span class="label">Category:</span>
                                <span class="widget-list-value"><?= getcategoryNameById($projectDetailsData->project_category_id) ?></span>
                            </li>
                            <li class="item-list-icon" title="Financing Head">
                                <span class="widget-list-label-icon"><i class="fas fa-wallet"></i></span>
                                <?php
                                $donors = getDonorAgenciesAndAmounts($projectDetailsData->project_id);
                                //   print_r($donors);
                                if (!empty($donors)) {
                                    foreach ($donors as $donor) {
                                        if (!empty($donor->fund_sanctioned_amount)) {
                                            echo  "<span class='widget-list-value'>" . getAgencyNameById($donor->agency_id) . " : ₹" . convertToReadableFormatData($donor->fund_sanctioned_amount) . "</span>";
                                        }
                                    }
                                }
                                ?>
                            </li>
                        </ul>
                    </div>
                </div>
                <div>
                    <div class="project-preview-progress-timeline mb-0">
                        <div class="project-preview-progress-timeline__container">
                            <div class="project-preview-progress-timeline__header__main">
                                <h2 class="project-preview-progress-timeline__header--title m-0">
                                    <span class="widget-header-icon">
                                        <i class="fas fa-history"></i>
                                    </span>
                                    Timeline
                                </h2>
                                <!-- <div class="widget-btn-accordian">
                                <a href="javascript:void(0);"
                                    class="widget-icon-text-btn js-toggle-section"
                                    data-target="#timelineContainer">
                                    <i class="fas fa-chevron-down widget-toggle-icon"></i>
                                    <span>Information</span>
                                </a>
                            </div> -->
                            </div>
                            <div id="timelineContainer" class="project-preview-progress-timeline__body" style="width: 100%  !important;"></div>
                        </div>
                    </div>
                    <?php if (isset($remarksList) && !empty($remarksList)) {
                        $i = 1;
                        foreach ($remarksList as $key => $remark) {
                            if ($key == 0) {
                                $lastUpdatedUser =  getUserDetailsByUserId($remark->created_by);
                    ?>
                                <div class="review-remark-card mb-0 mt-2 review-remark-card-v2">
                                    <h2 class="remark-label">Latest Remark</h2>
                                    <div class="remark-body custom_scrollbar">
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
                </div>
            </div>
            <!-- ./ Progress Reports Card End Here -->

            <div class="widget-preview-info-card-wrapper mb-2 widget-grid-column-2 preview-grid-secondary-v2-card">
                <div>
                    <!-- <div class="widget-features-card-wrapper widget-preview-card-info widget-primary">
                        <div class="widget-card-header">
                            <h2 class="widget-header-title">
                                <span class="widget-header-icon">
                                    <i class="mdi mdi-star-outline"></i>
                                </span>Features
                            </h2>
                            <div class="widget-icon-btn-toolbar" >
                                <a href="javascript:void(0);" class="widget-icon-btn toggle-fullscreen"><i class="fas fa-external-link-alt"></i></a>
                            </div>
                        </div>
                        <div class="widget-card-body">
                            <ul class="feature-list custom_scrollbar">
                                <?php
                                if (isset($project_feature) && !empty($project_feature)) {
                                    $i = 0;
                                    foreach ($project_feature as $projectFeaturesData) {
                                        $i++; ?>
                                        <li><?php echo $projectFeaturesData->project_features; ?> </li>
                                <?php }
                                } else {
                                    echo "<li>No record found!</li>";
                                } ?>
                            </ul>
                        </div>
                    </div> -->

                    <!-- Added id="features-card" here -->
                    <div id="features-card" class="widget-features-card-wrapper widget-preview-card-info widget-primary">
                        <div class="widget-card-header">
                            <h2 class="widget-header-title">
                                <span class="widget-header-icon">
                                    <i class="mdi mdi-star-outline"></i>
                                </span>Features
                            </h2>
                            <div class="widget-icon-btn-toolbar">
                                <!-- Added the class "toggle-fullscreen" here -->
                                <a href="javascript:void(0);" class="widget-icon-btn toggle-fullscreen">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </div>
                        </div>
                        <div class="widget-card-body">
                            <ul class="feature-list custom_scrollbar">
                                <?php
                                if (isset($project_feature) && !empty($project_feature)) {
                                    $i = 0;
                                    foreach ($project_feature as $projectFeaturesData) {
                                        $i++; ?>
                                        <li><?php echo $projectFeaturesData->project_features; ?> </li>
                                <?php }
                                } else {
                                    echo "<li>No record found!</li>";
                                } ?>
                            </ul>
                        </div>
                    </div>

                </div>
                <div class="preview-griview grid-column-3">

                    <div class="widget-preview-card-info widget-preview-light-info preview-v2-physical-progress">
                        <div class="widget-card-header">
                            <h2 class="widget-header-title">
                                <span class="widget-header-icon">
                                    <i class="fas fa-chart-bar"></i>
                                </span>Project Progress
                            </h2>
                        </div>
                        <div class="widget-card-body">
                            <div id="progressBarGraph" class="w-100"></div>
                        </div>
                    </div>

                    <div class="widget-dependency-status-card-wrapper widget-preview-card-info widget-info ">
                        <div class="widget-card-header">
                            <h2 class="widget-header-title">
                                <span class="widget-header-icon">
                                    <i class="fas fa-indian-rupee-sign"></i>
                                </span>
                                15-Day Financials
                            </h2>
                        </div>

                        <div class="widget-card-body">

                            <?php if ($result['amount_difference_15_days'] > 0) { ?>
                                <ul class="widget-preview-list-wrapper dependency-status-list icon-list-wrapper">

                                    <li>
                                        <span class="widget-list-label">
                                            <i class="fas fa-chart-line text-primary"></i>
                                            Progress
                                        </span>
                                        <!-- Yahan number_format() use kiya hai jo hamesha decimal ke baad 2 zero ya digits rakhega -->
                                        <span class="widget-list-value badge-count-no">
                                            <?= number_format($result['calculated_percentage_15_days'], 2); ?>%
                                        </span>
                                    </li>

                                    <li>
                                        <span class="widget-list-label">
                                            <i class="fas fa-indian-rupee-sign text-success"></i>
                                            Amount
                                        </span>
                                        <span class="widget-list-value badge-count-no">
                                            <?= number_format($result['amount_difference_15_days'], 2); ?>
                                        </span>
                                    </li>

                                </ul>
                            <?php } else { ?>
                                <div class="text-danger font-weight-bold p-2 text-center">
                                    No physical progress update in last 15 days
                                </div>
                            <?php } ?>
                        </div>

                    </div>
                    <div class="widget-last7days-card-wrapper widget-preview-card-info widget-preview-light-teal" id="TaskActivityUnitTarget" data-title_label="Major Task & Activity" data-projectid="<?= $projectDetailsData->project_id ?>">
                        <div class="widget-card-header">
                            <h2 class="widget-header-title">
                                <span class="widget-header-icon"><i class="fas fa-arrow-trend-up"></i></span>Last 7 days
                            </h2>
                        </div>

                        <?php
                        $actualNum   = (!empty($actualProgressText)) ? (float)$actualProgressText : 0;
                        $requiredNum = (!empty($expectedProgressText)) ? (float)$expectedProgressText : 0;
                        $Project7daysbefore = getProject7DaysBeforeData($projectDetailsData->project_id);

                        $today = date('d-m-Y'); // current date
                        $PhysicalProgessdaysDiff = getDaysBetween2Dates($projectDetailsData->physical_progress_last_updated_on, $today);
                        $oldProgress = isset($Project7daysbefore->physical_progress) ? (float)$Project7daysbefore->physical_progress : 0;
                        $oldRequired = isset($Project7daysbefore->requiredPhysicalPercentage) ? (float)$Project7daysbefore->requiredPhysicalPercentage : 0;

                        // Last 7 days ka dynamic data difference (Current - 7 Days Ago)
                        $progressDiff = (float)$actualNum - $oldProgress;
                        $requiredDiff = (float)$requiredNum - $oldRequired;

                        // Division by Zero check & Calculation
                        $achievementIndex = 0;
                        if ($requiredDiff > 0) {
                            $achievementIndex = ($progressDiff / $requiredDiff) * 100;
                        } elseif ($progressDiff > 0 && $requiredDiff <= 0) {
                            $achievementIndex = 100;
                        }

                        // 1. Text display ke liye actual value (unrestricted)
                        $actualTextIndex = $achievementIndex;

                        // 2. Circle visualization ke liye value clamp (0 se 100 max)
                        $visualProgressIndex = min(max($achievementIndex, 0), 100);

                        // SVG Stroke Dashoffset Calculation
                        $totalCircumference = 226.19; // 2 * PI * 36
                        $strokeDashoffset = $totalCircumference - (($visualProgressIndex / 100) * $totalCircumference);
                        ?>

                        <div class="widget-card-body">
                            <ul class="preview-list-progress">
                                <li>
                                    <span class="label-expected">Expected</span>
                                    <span class="label-expected-value text-dark"><?= number_format($requiredDiff, 1); ?>%</span>
                                </li>
                                <li>
                                    <span class="label-expected">Actual</span>
                                    <span class="label-expected-value text-danger"><?= number_format($progressDiff, 1); ?>%</span>
                                </li>
                            </ul>

                            <div class="widget-autogrid-container">
                                <div class="physical-card-dt act-card-dt text-center">

                                    <div class="circle-progress widget-progress-circle progress-teal mb-2 mx-auto" style="position: relative; width: 90px; height: 90px;">
                                        <svg viewBox="0 0 90 90" style="transform: rotate(-90deg); width: 100%; height: 100%;">
                                            <circle class="bg-circle" cx="45" cy="45" r="36"
                                                style="fill: transparent; stroke: #f3f3f3; stroke-width: 8;" />

                                            <circle class="progress-circle" cx="45" cy="45" r="36"
                                                style="fill: transparent; stroke: #9c27b0; stroke-width: 8; stroke-dasharray: <?= $totalCircumference; ?>; stroke-dashoffset: <?= $strokeDashoffset; ?>; stroke-linecap: round; transition: stroke-dashoffset 0.4s ease;" />
                                        </svg>

                                        <div class="percent">
                                            <?= number_format($actualTextIndex, 1); ?><small>%</small>
                                        </div>
                                    </div>

                                    <div class="act-card-info mt-2">
                                        <h3 class="act-card-title mb-0">Achievement Index</h3>
                                        <h4 class="days-agos-text text-muted m-0"><span class="count"><?= $PhysicalProgessdaysDiff ?></span> days ago</h4>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="widget-preview-info-card-wrapper mb-2 widget-grid-column-2 preview-review-v2-card">
                <div class=" widget-preview-card-info">
                    <div class="widget-card-header">
                        <h2 class="widget-header-title">
                            <span class="widget-header-icon">
                                <i class="fas fa-clipboard-list"></i>
                            </span>Review Meeting Instructions <span class="badge badge-pill bg-soft-warning text-warning ml-2" style="background-color: #fef5ec; font-size: 0.8rem; font-weight: 700; padding: 4px 10px;">
                                <?= count($instructions) ?>
                            </span>
                        </h2>
                    </div>

                    <div class="widget-card-body">
                        <?php if (isset($instructions) && !empty($instructions)) { ?>
                            <div class="instruction-list-wrapper table-responsive" data-project_id="<?= $projectDetailsData->project_id ?>" style="max-height: 400px; overflow-y: auto;">
                                <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                                    <thead class="bg-light text-secondary font-weight-bold" style="position: sticky; top: 0; z-index: 2; background-color: #f8f9fa;">
                                        <tr>
                                            <th scope="col" class="py-3 pl-4" style="width: 45%; border-bottom: 1px solid #edf2f9;">Instruction</th>
                                            <th scope="col" class="py-3" style="border-bottom: 1px solid #edf2f9;">Given By</th>
                                            <th scope="col" class="py-3" style="border-bottom: 1px solid #edf2f9;">Date</th>
                                            <th scope="col" class="text-center py-3" style="border-bottom: 1px solid #edf2f9;">Status</th>
                                            <th scope="col" class="text-center py-3 pr-4" style="border-bottom: 1px solid #edf2f9;">Discussions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($instructions as $inst) {
                                            // Premium Status Badge Logic
                                            $statusBadgeStyle = 'background-color: #fef5ec; color: #f39c12;'; // Pending Default
                                            $statusText = 'Pending';

                                            if ($inst->instruction_status == 1) {
                                                $statusBadgeStyle = 'background-color: #fdedec; color: #e74c3c;'; // Delayed
                                                $statusText = 'Delayed';
                                            } else if ($inst->instruction_status == 2) {
                                                $statusBadgeStyle = 'background-color: #eaf2f8; color: #2980b9;'; // Completed (Dashboard Blue)
                                                $statusText = 'Completed';
                                            }

                                            $creator = $inst->created_by_input ? $inst->created_by_input : ($inst->user_full_name ? $inst->user_full_name : 'Staff');
                                        ?>
                                            <tr class="instruction-card-item text-dark align-middle"
                                                style="transition: all 0.2s ease; <?= $statusBadgeStyle ?>"
                                                data-id="<?= $inst->id ?>"
                                                data-text="<?= htmlspecialchars($inst->instruction) ?>">

                                                <td class="font-weight-medium py-3 pl-4 pr-3 text-justify text-wrap" style="color: #2c3e50; line-height: 1.4;">
                                                    <?= htmlspecialchars($inst->instruction) ?>
                                                </td>

                                                <td class="text-muted py-3 text-nowrap">
                                                    <div class="d-flex align-items-center">
                                                        <div class="bg-soft-secondary rounded-circle d-flex align-items-center justify-content-center mr-2 text-secondary" style="width: 24px; height: 24px; background: #f1f3f5; font-size: 0.75rem;">
                                                            <i class="fa fa-user"></i>
                                                        </div>
                                                        <span class="font-weight-medium text-dark-50"><?= htmlspecialchars($creator) ?></span>
                                                    </div>
                                                </td>

                                                <td class="text-muted py-3 text-nowrap font-weight-medium">
                                                    <i class="far fa-calendar-alt mr-1 text-muted"></i>
                                                    <?= date('d-m-Y', strtotime($inst->instruction_date)) ?>
                                                </td>

                                                <td class="text-center py-3">
                                                    <span class="badge border-0 px-2.5 py-1.5 font-weight-bold" style="border-radius: 6px; font-size: 0.75rem; <?= $statusBadgeStyle ?>">
                                                        <?= $statusText ?>
                                                    </span>
                                                </td>

                                                <td class="text-center py-3 pr-4">
                                                    <span class="badge bg-light text-primary border px-2.5 py-1.5 text-nowrap font-weight-bold" style="border-radius: 6px; font-size: 0.75rem; cursor: pointer; background-color: #f1f3f5 !important; border-color: #e9ecef !important;">
                                                        <i class="far fa-comments mr-1 text-primary"></i> <?= $inst->discussion_count ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php } else { ?>
                            <div class="text-center py-5 px-4 text-muted bg-white rounded-bottom" data-project_id="<?= $projectDetailsData->project_id ?>">
                                <div class="mb-3 d-inline-flex align-items-center justify-content-center bg-light rounded-circle text-muted" style="width: 60px; height: 60px; background-color: #f8f9fa;">
                                    <i class="fas fa-inbox fa-xl"></i>
                                </div>
                                <h6 class="font-weight-bold mb-1 text-dark">No Instructions Found</h6>
                                <p class="small text-muted mb-0">There are no documented instructions for this project lifecycle yet.</p>
                            </div>
                        <?php } ?>
                    </div>
                </div>
                <div class="widget-preview-column-grid-2">
                    <!-- Quality Control Card -->
                    <div id="quality-control-card" class="widget-desired-card-wrapper widget-preview-card-info widget-teal">
                        <div class="widget-card-header">
                            <h2 class="widget-header-title">
                                <span class="widget-header-icon">
                                    <i class="fas fa-shield-alt"></i>
                                </span>Quality Control
                            </h2>
                            <div class="widget-icon-btn-toolbar">
                                <a href="javascript:void(0);" class="widget-icon-btn toggle-quality-fullscreen">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </div>
                        </div>

                        <div class="widget-card-body">
                            <ul class="widget-preview-list-wrapper dependency-status-list quality-control-list icon-list-wrapper mb-3">
                                <li>
                                    <span class="widget-list-label">
                                        <i class="fas fa-search"></i> Inspections
                                    </span>
                                    <span class="widget-list-value badge-count-no"><?= $inspectionSummaryData->alloted; ?></span>
                                </li>
                            </ul>

                            <?php
                            $inspectionCritical = get_project_inspection_observations($projectDetailsData->project_id);

                            // Filter out only critical observations (where critical_observation == 1)
                            $criticalObservations = array_filter((array)$inspectionCritical, function ($item) {
                                return isset($item->critical_observation) && $item->critical_observation == 1;
                            });
                            ?>

                            <?php if (!empty($criticalObservations)): ?>
                                <!-- Critical Observations Heading -->
                                <div class="critical-observations-section">
                                    <h4 class="widget-sub-header-title text-danger">
                                        <i class="fas fa-exclamation-triangle mr-1"></i> Critical Observations
                                    </h4>

                                    <ul class="critical-observations-list widget-list-wrapper custom_scrollbar">
                                        <?php foreach ($criticalObservations as $criticalData): ?>
                                            <li class="critical-item">
                                                <i class="fas fa-angle-right"></i>
                                                <?= htmlspecialchars($criticalData->observation_text); ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php else: ?>
                                <!-- Optional: Jab koi critical observation na ho -->
                                <div class="critical-observations-section">
                                    <p class="text-muted fs-7 mb-0">
                                        <i class="fas fa-check-circle text-success mr-1"></i> No critical observations found.
                                    </p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Dependency Status Card -->
                    <div class="widget-dependency-status-card-wrapper widget-preview-card-info widget-purple">
                        <div class="widget-card-header">
                            <h2 class="widget-header-title">
                                <span class="widget-header-icon">
                                    <i class="fas fa-sitemap"></i>
                                </span>Dependency Status
                            </h2>
                            <div class="widget-icon-btn-toolbar">
                                <a href="javascript:void(0);" class="widget-icon-btn"><i class="fas fa-external-link-alt"></i></a>
                            </div>
                        </div>
                        <div class="widget-card-body">
                            <ul class="widget-preview-list-wrapper dependency-status-list icon-list-wrapper">
                                <li>
                                    <span class="widget-list-label">
                                        <i class="fas fa-hashtag"></i> Total Noc
                                    </span>
                                    <span class="widget-list-value badge-count-no"><?= count($NocDependencylistData); ?></span>
                                </li>

                                <li>
                                    <span class="widget-list-label">
                                        <i class="fas fa-check-circle"></i> Completed
                                    </span>
                                    <span class="widget-list-value badge-count-no"><?= $Noccompleted; ?></span>
                                </li>

                                <li>
                                    <span class="widget-list-label">
                                        <i class="fas fa-clock"></i> Pending
                                    </span>
                                    <span class="widget-list-value badge-count-no"><?= $Nocpending; ?></span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>









            <div class="widget-slider-wrapper widget-preview-card-info min-height-auto widget-preview-light-teal">
                <div class="widget-card-header">
                    <h2 class="widget-header-title">
                        <span class="widget-header-icon">
                            <i class="mdi mdi-image-outline"></i>
                        </span><?= $this->lang->line('project_related_photo') ?>
                    </h2>
                    <div class="widget-icon-btn-toolbar">
                        <a href="javascript:void(0);" class="widget-icon-btn"><i class="fas fa-external-link-alt"></i></a>
                    </div>
                </div>

                <div class="widget-slick-slider" id="projectReviewImageSlider">
                    <?php
                    $media_found = false; // Flag to track if at least one file exists
                    if (!empty($combined_media)):
                        foreach ($combined_media as $media):
                            $fileUrl  = $media->file_url;

                            // URL se server ka local physical path nikalne ke liye logic (e.g., uploads/project/abc.jpg)
                            // Agar aapke URL me full domain hai (http://...), toh parse_url use hoga:
                            $relativeFilePath = parse_url($fileUrl, PHP_URL_PATH);
                            $serverPath = FCPATH . ltrim($relativeFilePath, '/'); // CodeIgniter ka FCPATH use kiya hai

                            // CHECK: Kya file server folder me exist karti hai?
                            if (!empty($fileUrl) && file_exists($serverPath)):
                                $media_found = true; // Sahi file mil gayi

                                $title    = htmlspecialchars($media->file_title ?? '');
                                $created  = !empty($media->created_on) ? date('d M Y', strtotime($media->created_on)) : '';
                                $caption  = "<strong>{$title}</strong><br><small>Created on: {$created}</small>";

                                $isImage = ($media->media_type === 'image');
                                $isVideo = ($media->media_type === 'video');
                    ?>

                                <?php if ($isImage): ?>
                                    <div class="item-slide">
                                        <a href="<?= $fileUrl; ?>"
                                            class="glightbox slick-item-card"
                                            data-gallery="project-gallery"
                                            data-title="<?= $caption; ?>">
                                            <div class="widget-slider-image">
                                                <img src="<?= $fileUrl; ?>" alt="<?= $title; ?>" />
                                                <div class="widget-meta-info">
                                                    <span class="uploaded-by">
                                                        <i class="mdi mdi-account-circle-outline"></i>
                                                        <?= !empty($media->uploaded_by_name) ? htmlspecialchars($media->uploaded_by_name) : 'Admin'; ?>
                                                    </span>
                                                    <span class="uploaded-date">
                                                        <i class="mdi mdi-calendar"></i>
                                                        <?= $created; ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>

                                <?php elseif ($isVideo): ?>
                                    <div class="item-slide">
                                        <a href="<?= $fileUrl; ?>"
                                            class="glightbox video__preview slick-item-card"
                                            data-gallery="project-gallery"
                                            data-type="video"
                                            data-title="<?= $caption; ?>">
                                            <div class="widget-slider-image video-view position-relative">
                                                <video width="100%" height="200" muted preload="metadata" style="object-fit: cover;">
                                                    <source src="<?= $fileUrl; ?>" type="video/mp4">
                                                </video>
                                                <i class="fas fa-play-circle" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: #fff; font-size: 2.5rem; opacity: 0.8;"></i>
                                                <div class="widget-meta-info">
                                                    <span class="uploaded-by">
                                                        <i class="mdi mdi-account-circle-outline"></i>
                                                        <?= !empty($media->uploaded_by_name) ? htmlspecialchars($media->uploaded_by_name) : 'Admin'; ?>
                                                    </span>
                                                    <span class="uploaded-date">
                                                        <i class="mdi mdi-calendar"></i>
                                                        <?= $created; ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                <?php endif; ?>

                            <?php endif; // End of file_exists check 
                            ?>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <?php if (!$media_found): // Agar array khali ho YA fir saari files folder se missing ho 
                    ?>
                        <div class="w-100 p-4 text-center">
                            <p class="text-danger m-0">No media found.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <!-- ./Project Preview Slider Images -->
        </div>
    </div>


    <!-- #===========Inspection Allotment Action Taken LIST------------------- -->
    <div class="col-lg-6 col-sm-12">
        <div class="zoom-section" id="InspectionAllotmentAtrZoomSection">
            <div class="card simastha-card-light">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="card-title"><i class="fas fa-clipboard-list"></i>Inspection Allotment Action Taken List</h2>
                    <!-- फुल स्क्रीन एक्जिट/बंद करने का बटन -->
                    <button class="zoom-toggle btn btn-sm btn-link" id="InspectionAllotmentAtrZoomBtn" type="button">
                        <i class="fa fa-expand" id="InspectionAllotmentAtrZoomIcon"></i>
                    </button>
                </div>
                <div class="card-body zoom-content">
                    <div class="grid-view-li" id="ispectionAllotmentDataDiv">
                        <!-- आपका डायनामिक डेटा या टेबल यहाँ लोड होगी -->
                    </div>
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

    <style>
        #InspectionAllotmentAtrZoomSection {
            display: none;
        }

        #InspectionAllotmentAtrZoomSection.is-fullscreen {
            display: block !important;
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 9999;
            background-color: #ffffff;
            padding: 10px;
            overflow-y: auto;
        }

        #InspectionAllotmentAtrZoomSection.is-fullscreen .card {
            height: 100% !important;
            margin: 0 !important;
            display: flex;
            flex-direction: column;
        }

        #InspectionAllotmentAtrZoomSection.is-fullscreen .card-body {
            flex: 1;
            overflow: hidden;
        }

        #InspectionAllotmentAtrZoomSection.is-fullscreen .table-responsive {
            max-height: calc(100vh - 120px) !important;
            overflow-y: auto;
        }


        .widget-desired-card-wrapper.fullscreen-mode {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 99999;
            /* पेज के बाकी एलिमेंट्स के ऊपर रखने के लिए */
            margin: 0 !important;
            border-radius: 0 !important;
            box-sizing: border-box;
            background: #ffffff;
            /* बैकग्राउंड कलर वाइट सेट किया ताकि पारदर्शी न दिखे */
            padding: 20px;
            overflow-y: auto;
            /* अगर डेटा ज़्यादा हो तो स्क्रॉल बार आ जाए */
        }

        /* फुल स्क्रीन मोड में कार्ड बॉडी की हाइट सेट करना */
        .widget-desired-card-wrapper.fullscreen-mode .widget-card-body {
            height: calc(100vh - 80px);
            overflow-y: auto;
        }

        /* Fullscreen Card Styling */
        #features-card.fullscreen-mode {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
            z-index: 99999 !important;
            /* Ensures it sits above header, sidebar, and backdrops */
            border-radius: 0 !important;
            margin: 0 !important;
            background-color: #ffffff;
            /* Adjust to match your theme */
            display: flex;
            flex-direction: column;
        }

        /* Allow the body inside the fullscreen container to scroll */
        #features-card.fullscreen-mode .widget-card-body {
            flex: 1;
            overflow-y: auto;
        }
    </style>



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



        });
        $(document).on('click', '.toggle-fullscreen', function(e) {
            e.preventDefault();
            // Find the parent card and toggle the fullscreen class
            $('#features-card').toggleClass('fullscreen-mode');

            // Optional: Change the icon to a "compress" icon when fullscreen is active
            var icon = $(this).find('i');
            if ($('#features-card').hasClass('fullscreen-mode')) {
                icon.removeClass('fa-external-link-alt').addClass('fas fa-compress-arrows-alt');
            } else {
                icon.removeClass('fas fa-compress-arrows-alt').addClass('fas fa-external-link-alt');
            }
        });


        $(document).on('click', '.toggle-quality-fullscreen', function(e) {
            e.preventDefault();

            var $section = $('#InspectionAllotmentAtrZoomSection');
            var $icon = $('#InspectionAllotmentAtrZoomIcon');
            $section.addClass('is-fullscreen');
            $icon.removeClass('fa-expand').addClass('fa-compress');
            $('body').css('overflow', 'hidden');
        });

        $('#InspectionAllotmentAtrZoomBtn').on('click', function(e) {
            e.preventDefault();
            var $section = $('#InspectionAllotmentAtrZoomSection');
            $section.removeClass('is-fullscreen');
            $('body').css('overflow', 'auto');
        });






        $('.glightbox-trigger').on('click', function() {
            let items = [];
            $('.glightbox-trigger').each(function() {
                items.push({
                    href: $(this).data('image'),
                    type: 'image'
                });
            });
            let index = $(this).closest('.slick-slide').data('slick-index');
            const lightbox = GLightbox({
                elements: items
            });
            lightbox.openAt(index);
        });
    </script>
    <script type="text/javascript">
        $('#projectReviewImageSlider').slick({
            slidesToShow: 8,
            slidesToScroll: 1,
            infinite: true,
            autoplay: true,
            autoplaySpeed: 3000,
            arrows: true,
            dots: false,

            prevArrow: '<button type="button" class="slick-prev widget-slide-custom-arrow"><i class="mdi mdi-chevron-left"></i></button>',
            nextArrow: '<button type="button" class="slick-next widget-slide-custom-arrow"><i class="mdi mdi-chevron-right"></i></button>',

            responsive: [{
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 6
                    }
                },
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 4
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 2
                    }
                }
            ]
        });
    </script>
    <script type="text/javascript">
        (function() {
            // --- 1. Boundaries (Fixed: 01-01-2025 se 31-12-2027) ---
            const MIN_GRAPH_DATE = Date.UTC(2025, 0, 1); // 01-01-2025
            const MAX_GRAPH_DATE = Date.UTC(2027, 11, 31); // 31-12-2027
            const TODAY = new Date().getTime(); // Current Date Pointer line ke liye

            // --- 2. Raw Input Dates (PHP Variables) ---
            let rawContractStart = '<?= !empty($proDetails->project_start_date) ? formatProjectDate($proDetails->project_start_date, "Y-m-d") : ""; ?>';
            let rawContractEnd = '<?= !empty($proDetails->project_completion_date) ? formatProjectDate($proDetails->project_completion_date, "Y-m-d") : ""; ?>';

            let rawPlanStart = '<?= !empty($proDetails->project_plan_start_date) ? formatProjectDate($proDetails->project_plan_start_date, "Y-m-d") : ""; ?>';
            let rawPlanEnd = '<?= !empty($proDetails->project_plan_completion_date) ? formatProjectDate($proDetails->project_plan_completion_date, "Y-m-d") : ""; ?>';

            // --- Actual Progress Variable (Static for now - change later dynamically) ---
            let actualProgressPercentage = <?= (!empty($actualProgressText) && $actualProgressText > 0) ? number_format($actualProgressText, 2)  : '0' ?>; // e.g., 65% completed

            // --- 3. Business Logic Function (Date Truncation & Color Logic) ---
            function processTimelineData(startDateStr, endDateStr, standardColor) {
                if (!startDateStr || !endDateStr) {
                    return {
                        low: MIN_GRAPH_DATE,
                        high: MIN_GRAPH_DATE,
                        color: '#e0e0e0'
                    };
                }

                let startParts = startDateStr.split('-');
                let endParts = endDateStr.split('-');

                let start = Date.UTC(parseInt(startParts[0]), parseInt(startParts[1]) - 1, parseInt(startParts[2]));
                let end = Date.UTC(parseInt(endParts[0]), parseInt(endParts[1]) - 1, parseInt(endParts[2]));
                let barColor = standardColor;

                // Start date check (Boundary)
                if (start < MIN_GRAPH_DATE) {
                    start = MIN_GRAPH_DATE;
                }

                // End date check (Boundary)
                if (end > MAX_GRAPH_DATE) {
                    end = MAX_GRAPH_DATE;
                    barColor = '#FF4560'; // Red color for overshoot
                }

                return {
                    low: start,
                    high: end,
                    color: barColor
                };
            }

            // Process Contract and Plan Data
            const contractData = processTimelineData(rawContractStart, rawContractEnd, '#775DD0'); // Purple
            const planData = processTimelineData(rawPlanStart, rawPlanEnd, '#00E396'); // Green

            // --- Calculate Actual Data Split (Dark Green vs Gray) ---
            let actualCompletedHigh = planData.low + ((planData.high - planData.low) * (actualProgressPercentage / 100));

            // --- 4. Highcharts Initialization ---
            Highcharts.chart('timelineContainer', {
                chart: {
                    type: 'columnrange',
                    inverted: true,
                    height: 120, // Height thodi badhai hai kyunki 3 bars hain
                },
                title: {
                    text: null
                },
                credits: {
                    enabled: false
                },
                legend: {
                    enabled: false
                },
                xAxis: {
                    categories: ['Contract', 'Plan', 'Actual'], // Added 'Actual' category
                    lineWidth: 1,
                    gridLineWidth: 0,
                    labels: {
                        style: {
                            fontSize: '12px',
                            fontWeight: 'bold',
                            color: '#333'
                        }
                    }
                },
                yAxis: {
                    type: 'datetime',
                    min: MIN_GRAPH_DATE,
                    max: MAX_GRAPH_DATE,
                    opposite: true,
                    tickInterval: 3 * 30 * 24 * 3600 * 1000,
                    title: {
                        text: null
                    },
                    gridLineWidth: 1,
                    labels: {
                        format: '{value:%b-%y}',
                        style: {
                            fontWeight: 'bold',
                            color: '#333',
                            fontSize: '11px'
                        }
                    },
                    plotLines: [{
                        color: '#008FFB',
                        width: 2,
                        value: TODAY,
                        zIndex: 5,
                        label: {
                            text: 'Today',
                            align: 'center',
                            verticalAlign: 'bottom',
                            rotation: 0,
                            y: 10,
                            style: {
                                color: '#008FFB',
                                fontWeight: 'bold',
                                fontSize: '10px'
                            }
                        }
                    }]
                },
                plotOptions: {
                    columnrange: {
                        borderRadius: 2,
                        pointWidth: 8,
                        grouping: false, // Ensures progress bars overlap cleanly on the same lane
                        dataLabels: {
                            enabled: false
                        }
                    }
                },
                exporting: {
                    buttons: {
                        contextButton: {
                            align: 'right',
                            verticalAlign: 'top',
                            x: 0,
                            y: -20,
                        }
                    }
                },
                tooltip: {
                    formatter: function() {
                        let startStr = Highcharts.dateFormat('%b-%y', this.point.low);
                        let endStr = Highcharts.dateFormat('%b-%y', this.point.high);

                        let extraInfo = '';
                        if (this.point.isActualCompleted) {
                            extraInfo = '<br/>Progress: <b>' + actualProgressPercentage + '% Completed</b>';
                        } else if (this.point.isActualRemaining) {
                            extraInfo = '<br/>Progress: <b>Remaining</b>';
                        }

                        return '<b>' + this.x + ' Timeline</b><br/>' +
                            'Start: ' + startStr + '<br/>' +
                            'End: ' + endStr + extraInfo;
                    }
                },
                series: [{
                    name: 'Timeline',
                    data: [
                        // Contract Bar
                        {
                            x: 0,
                            low: contractData.low,
                            high: contractData.high,
                            color: contractData.color
                        },
                        // Plan Bar
                        {
                            x: 1,
                            low: planData.low,
                            high: planData.high,
                            color: planData.color
                        },
                        // Actual Remaining (Gray - Rendered behind)
                        {
                            x: 2,
                            low: actualCompletedHigh,
                            high: planData.high,
                            color: '#A9A9A9', // Gray color for remaining percentage
                            isActualRemaining: true
                        },
                        // Actual Completed (Dark Green - Rendered in front)
                        {
                            x: 2,
                            low: planData.low,
                            high: actualCompletedHigh,
                            color: '#006400', // Dark Green color for completed percentage
                            isActualCompleted: true
                        }
                    ]
                }]
            });
        })();
    </script>



    <script type="text/javascript">
        (function() {
            // 1. Updated Labels (Desired Financial & Contract Removed)
            var myLabels = ["Actual Physical", "Actual Financial", "Desired Physical", "Time elapsed"];

            var ActualPhysicalProgress = <?= (!empty($actualProgressText) && $actualProgressText > 0) ? number_format($actualProgressText, 2)  : '0' ?>;
            var ActualFinancialProgress = <?= (!empty($projectDetailsData->financial_progress) && $projectDetailsData->financial_progress > 0) ? number_format($projectDetailsData->financial_progress, 2)  : '0' ?>;
            var PlanPhysicalProgress = <?= (!empty($expectedProgressText) && $expectedProgressText > 0) ? number_format($expectedProgressText, 2)  : '0' ?>;

            // 2. Updated Data & Color mapping (4 items)
            var myData = [ActualPhysicalProgress, ActualFinancialProgress, PlanPhysicalProgress, 0];
            var myColors = ['#2ecc71', '#3498db', '#9b59b6', '#e74c3c'];

            Highcharts.chart('progressBarGraph', {
                chart: {
                    type: 'bar',
                    height: 180, // 4 items ke hisab se height optimize ki hai
                    marginLeft: 150,
                    events: {
                        redraw: drawGroupLabels,
                        load: drawGroupLabels
                    }
                },
                colors: myColors,
                title: {
                    text: null
                },
                credits: {
                    enabled: false
                },
                legend: {
                    enabled: false
                },
                xAxis: {
                    categories: myLabels,
                    lineWidth: 0,
                    tickWidth: 0,
                    labels: {
                        style: {
                            fontWeight: 'bold',
                            color: '#333333'
                        }
                    }
                },
                yAxis: {
                    max: 100,
                    title: {
                        text: null
                    },
                    gridLineWidth: 0,
                    labels: {
                        enabled: false
                    }
                },
                plotOptions: {
                    bar: {
                        colorByPoint: true,
                        borderRadius: 3,
                        pointWidth: 6,
                        dataLabels: {
                            enabled: true,
                            format: '{y}%',
                            align: 'left',
                            inside: false,
                            crop: false,
                            overflow: 'none',
                            style: {
                                fontWeight: 'bold',
                                textOutline: 'none'
                            }
                        }
                    }
                },
                series: [{
                    data: myData
                }]
            });

            // Custom Function: Rotated Groups aur Separator Line Draw karne ke liye
            function drawGroupLabels() {
                var chart = this;

                // Re-render par purani drawings clear karne ke liye
                if (chart.customGroups) {
                    chart.customGroups.forEach(function(el) {
                        el.destroy();
                    });
                }
                chart.customGroups = [];

                // Ticks ki Y-positions
                var y0 = chart.xAxis[0].ticks[0].label.xy.y;
                var y1 = chart.xAxis[0].ticks[1].label.xy.y;
                var y2 = chart.xAxis[0].ticks[2].label.xy.y;
                var y3 = chart.xAxis[0].ticks[3].label.xy.y;

                // --- 1. ACTUAL GROUP (Actual Physical & Actual Financial) ---
                var actualTop = y0 - 18;
                var actualHeight = (y1 - y0) + 26;

                // Actual background strip (Light Blue)
                var actualBg = chart.renderer.rect(10, actualTop, 30, actualHeight, 0)
                    .attr({
                        fill: '#e8f4fd',
                        zIndex: 1
                    })
                    .add();

                // Actual vertical text
                var actualText = chart.renderer.text('Actual', 30, actualTop + (actualHeight / 2) + 12)
                    .attr({
                        zIndex: 2
                    })
                    .css({
                        color: '#1e88e5',
                        fontWeight: 'bold',
                        fontSize: '10px',
                        textTransform: 'uppercase',
                        fontFamily: 'sans-serif'
                    })
                    .attr({
                        rotation: -90
                    })
                    .add();

                // --- 2. SEPARATOR LINE (Actual Financial ke neeche line) ---
                var lineY = y1 + ((y2 - y1) / 2); // Actual Financial aur Desired Physical ke beech ki Y-position
                var separatorLine = chart.renderer.path(['M', 45, lineY, 'L', chart.chartWidth - 20, lineY])
                    .attr({
                        'stroke-width': 1,
                        stroke: '#cccccc', // Line ka color (Gray)
                        dashstyle: 'Dash', // Dashed line styling (Aap 'Solid' bhi kar sakte hain)
                        zIndex: 3
                    })
                    .add();

                // --- 3. DESIRED GROUP (Desired Physical & Time elapsed) ---
                var desiredTop = y2 - 18;
                var desiredHeight = (y3 - y2) + 26;

                // Desired background strip (Light Orange)
                var desiredBg = chart.renderer.rect(10, desiredTop, 30, desiredHeight, 0)
                    .attr({
                        fill: '#fff3e0',
                        zIndex: 1
                    })
                    .add();

                // Desired vertical text
                var desiredText = chart.renderer.text('Desired', 30, desiredTop + (desiredHeight / 2) + 15)
                    .attr({
                        zIndex: 2
                    })
                    .css({
                        color: '#fb8c00',
                        fontWeight: 'bold',
                        fontSize: '10px',
                        textTransform: 'uppercase',
                        fontFamily: 'sans-serif'
                    })
                    .attr({
                        rotation: -90
                    })
                    .add();

                // Dynamic redraw reference ke liye sabhi elements array me add kiye
                chart.customGroups.push(actualBg, actualText, separatorLine, desiredBg, desiredText);
            }
        })();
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