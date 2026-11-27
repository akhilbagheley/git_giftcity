<?php
function pw($count, $total)
{
    if (empty($total) || $total == 0) return 0;
    return min(100, round(($count / $total) * 100));
}
$T = isset($total_project) ? count($total_project) : 0; // total projects shorthand
$delayedProjectCount =
    (int)($diff1to10[0]->project_count ?? 0) +
    (int)($diff11to25[0]->project_count ?? 0) +
    (int)($diff26to50[0]->project_count ?? 0) +
    (int)($diff51to75[0]->project_count ?? 0) +
    (int)($diff76to100[0]->project_count ?? 0);
?>

<div class="levels-toggle" id="openLevels">
    LEVELS
</div> 
<!-- OVERLAY -->
<div class="sidebar-overlay" id="sidebarOverlay"></div> 
<!-- SIDEBAR -->
<div class="levels-sidebar" id="levelsSidebar">

    <div class="sidebar-header">

        <h3>DASHBOARD SECTIONS</h3>

        <button class="close-sidebar" id="closeLevels">
            <i class="fa fa-times"></i>
        </button>

    </div>

    <div class="sidebar-body"> 
        <a href="#kpi" class="sidebar-item active">
            <span><i class="fa fa-archive" aria-hidden="true"></i></span>
            KPI Overview
        </a>

        <a href="#photoSliderView" class="sidebar-item">
            <span><i class="fa-solid fa-photo-film "></i></span>
            Photos & Videos
        </a>

        <a href="#summary" class="sidebar-item">
            <span><i class="fa fa-file-text " aria-hidden="true"></i></span>
            Summary of Projects
        </a>

        <a href="#approvals" class="sidebar-item">
            <span><i class="fa fa-check-square-o " aria-hidden="true"></i></span>
            Approvals
        </a>

        <a href="#dpr" class="sidebar-item">
            <span><i class="fa fa-hourglass-half " aria-hidden="true"></i></span>
            DPR Process
        </a>

        <a href="#tender" class="sidebar-item">
            <span><i class="fa fa-gavel "></i></span>
            Tender Process
        </a>

        <a href="#contractor" class="sidebar-item">
            <span> <i class="fa fa-hard-hat "></i></span>
            Contractor Onboarding
        </a>

        <a href="#monitoring" class="sidebar-item">
            <span><i class="fa fa-chart-line "></i></span>
            Progress Monitoring
        </a>

        <a href="#physical" class="sidebar-item">
            <span><i class="fa fa-chart-bar "></i></span>
            Physical Progress
        </a>

        <a href="#financial" class="sidebar-item">
            <span><i class="fa fa-wallet " aria-hidden="true"></i></span>
            Financial Progress
        </a>

        <a href="#miscellaneous" class="sidebar-item">
            <span><i class="fa fa-layer-group " aria-hidden="true"></i></span>
            Miscellaneous
        </a>

    </div> 
</div>

 
    <div class="row g-4 counter-section primary-dashboard-kpis" id="kpi"> 
        <!-- Card 1 -->
        <div class="col-lg col-md-6" onclick="handleListPopup('project',this)" data-card_title="Project">
            <div class="dashboard-card dark-card">
                <div class="card-icon">
                    <i class="fas fa-folder-open"></i>
                </div>

                <div class="card-content">
                    <h6>Total Projects</h6>
                    <h2 class="counter" data-count="<?= isset($total_project) ? count($total_project) : 0; ?>">0</h2>
                    <p>Active Projects</p>
                </div>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="col-lg col-md-6" onclick="handleListPopup('project',this)" data-card_title="Project Amounts">
            <div class="dashboard-card dark-card">
                <div class="card-icon">
                    <i class="fas fa-indian-rupee-sign"></i>
                </div>

                <div class="card-content">
                    <h6>Total Cost</h6>
                    <h2>
                        ₹ <span class="counter" data-count="<?= (isset($totalAmount[0]->total_cost_cr) && $totalAmount[0]->total_cost_cr > 0) ? convertToReadableFormatData($totalAmount[0]->total_cost_cr) : '0'; ?>">0</span> Cr.
                    </h2>
                    <p>Allocated Budget</p>
                </div>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="col-lg col-md-6" onclick="departmentPopupList('department',this)" data-card_title="Project">
            <div class="dashboard-card light-card">
                <div class="card-icon light-icon">
                    <i class="fas fa-building"></i>
                </div>

                <div class="card-content">
                    <h6>Total Departments</h6>
                    <h2 class="counter" data-count="<?= isset($getDepartment) ? count($getDepartment) : 0; ?>">0</h2>
                    <p>Departments</p>
                </div>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="col-lg col-md-6" onclick="departmentPopupList('agency',this)" data-card_title="Project">
            <div class="dashboard-card light-card">
                <div class="card-icon light-icon">
                    <i class="fas fa-users"></i>
                </div>

                <div class="card-content">
                    <h6>Total Agencies</h6>
                    <h2 class="counter" data-count="<?= isset($getAgency) ? count($getAgency) : 0;  ?>">0</h2>
                    <p>Registered Agencies</p>
                </div>
            </div>
        </div>

        <!-- Card 5 -->
        <div class="col-lg col-md-6" onclick="departmentPopupList('delayedProjects',this)" data-card_title="Delayed Projects">
            <div class="dashboard-card light-card">
                <div class="card-icon light-icon">
                    <i class="fas fa-clock"></i>
                </div>

                <div class="card-content">
                    <h6>Delayed Projects</h6>
                    <h2 class="counter" data-count="<?= $delayedProjectCount; ?>">0</h2>
                    <p>Behind Schedule</p>
                </div>
            </div>
        </div>

    </div>
    <div class="row g-4 counter-section primary-dashboard-lifecycle">

        <!-- Card 5 -->
        <div class="col-lg-2 col-md-4 col-sm-6" onclick="departmentPopupList('underDpr',this)" data-card_title="Project">
            <div class="status-card border-grey">
                <div class="status-icon bg-grey-light">
                    <i class="fas fa-file-alt text-grey"></i>
                </div>

                <h2 class="counter" data-count="<?= isset($underDpr) ? $underDpr[0]->project_count : 0; ?>">0</h2>
                <h5>UNDER DPR</h5>
                <p>₹ <?= (isset($underDpr[0]->amount) && $underDpr[0]->amount > 0) ? convertToReadableFormatData($underDpr[0]->amount) : '0'; ?></p>
            </div>
        </div>

        <!-- Card 6 -->
        <div class="col-lg-2 col-md-4 col-sm-6" onclick="departmentPopupList('underTendering',this)" data-card_title="Project">
            <div class="status-card border-orange">
                <div class="status-icon bg-orange-light">
                    <i class="fas fa-gavel text-orange"></i>
                </div>

                <h2 class="counter" data-count="<?= isset($underTendering) ? $underTendering[0]->project_count : 0; ?>">0</h2>
                <h5>UNDER TENDERING</h5>
                <p>₹ <?= (isset($underTendering[0]->amount) && $underTendering[0]->amount > 0) ? convertToReadableFormatData($underTendering[0]->amount) : '0'; ?></p>
            </div>
        </div>

        <!-- Card 7 -->
        <div class="col-lg-2 col-md-4 col-sm-6" onclick="departmentPopupList('woIssued',this)" data-card_title="Project">
            <div class="status-card border-lightgreen">
                <div class="status-icon bg-lightgreen-light">
                    <i class="fas fa-file-signature text-lightgreen"></i>
                </div>

                <h2 class="counter" data-count="<?= isset($woIssued) ? $woIssued[0]->project_count : 0; ?>">0</h2>
                <h5>WO ISSUED</h5>
                <p>₹ <?= (isset($woIssued[0]->amount) && $woIssued[0]->amount > 0) ? convertToReadableFormatData($woIssued[0]->amount) : '0'; ?></p>
            </div>
        </div>

        <!-- Card 8 -->
        <div class="col-lg-2 col-md-4 col-sm-6" onclick="departmentPopupList('pendingToStart',this)" data-card_title="Project">
            <div class="status-card border-red">
                <div class="status-icon bg-red-light">
                    <i class="fas fa-clock text-red"></i>
                </div>

                <h2 class="counter" data-count="<?= isset($pendingToStart) ? $pendingToStart[0]->project_count : 0; ?>">0</h2>
                <h5>PENDING TO START</h5>
                <p><?= isset($pendingToStart) ? $pendingToStart[0]->project_count : 0; ?> Projects</p>
            </div>
        </div>

        <!-- Card 9 -->
        <div class="col-lg-2 col-md-4 col-sm-6" onclick="departmentPopupList('IMPLEMENTSTARTEDYes',this)" data-card_title="Project">
            <div class="status-card border-yellow">
                <div class="status-icon bg-yellow-light">
                    <i class="fas fa-spinner text-yellow"></i>
                </div>

                <h2 class="counter" data-count="<?= isset($implementation) ? $implementation[0]->project_count : 0; ?>">0</h2>
                <h5><?= $this->lang->line('implementation_started') ?></h5>
                <p><?= isset($implementation) ? $implementation[0]->project_count : 0; ?> Running</p>
            </div>
        </div>

        <!-- Card 10 -->
        <div class="col-lg-2 col-md-4 col-sm-6" onclick="departmentPopupList('completed',this)" data-card_title="Project">
            <div class="status-card border-darkgreen">
                <div class="status-icon bg-darkgreen-light">
                    <i class="fas fa-check-circle text-darkgreen"></i>
                </div>

                <h2 class="counter" data-count="<?= isset($completed) ? $completed[0]->project_count : 0; ?>">0</h2>
                <h5>COMPLETED</h5>
                <p><?= isset($completed) ? $completed[0]->project_count : 0; ?> Finished</p>
            </div>
        </div>

    </div>
 

 
<div class="container-fluid mt-2 bg-category-slider primary-dashboard-categories">
    <div class="owl-carousel dashboard-slider primaryDashboardSliderCards"> 
        <?php if (!empty($projectCategory)): ?>
            <?php foreach ($projectCategory as $cat): ?>
                <div class="item">
                    <div class="modern-status-card primary-category-card" role="button" tabindex="0"
                        onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); this.click(); }"
                        onclick="handleListPopup('<?= $cat->project_category_id ?>', this)"
                        data-card_title="<?= htmlspecialchars($cat->category_name) ?>">

                        <div class="d-flex align-items-center justify-content-start gap-5px">
                            <div class="card-header-wrap">
                                <div class="card-icon-box bg-blue-light">
                                    <i class="fas fa-layer-group text-blue"></i>
                                </div>
                            </div>
                            <h3 class="category-title" data-title="<?= htmlspecialchars($cat->category_name) ?>"><?= htmlspecialchars($cat->category_name) ?></h3>
                            <span class="primary-category-arrow" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>
                        </div>

                        <div class="card-footer-wrap">
                            <div class="footer-item">
                                <small><i class="fas fa-coins mr-1"></i> Project</small>
                                <h5><?= isset($cat->project_count) ? $cat->project_count : 0; ?></h5>
                            </div>
                            <div class="footer-divider"></div>
                            <div class="footer-item text-right">
                                <small><i class="fas fa-sack-dollar mr-1"></i> Cost</small>
                                <h5>₹ <?= (isset($cat->amount) && $cat->amount > 0) ? convertToReadableFormatData($cat->amount) : '0'; ?></h5>
                            </div>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

    </div>
</div>


<div id="photoSliderView" class="mt-3"></div>
<!-- <div id="summaryTabViewPageContent"></div> -->
<div class="container-fluid mt-3 " id="summary">

    <h3 class="main-heading-section"><i class="fa fa-file-text mr-2" aria-hidden="true"></i> Summary of Projects</h3>
    <div class="row counter-section"> 
        <div class="col-lg-4 col-md-4">
            <div class="summary-card-wrap">
                <h3 class="sub-heading-section"><i class="fa fa-layer-group mr-2" aria-hidden="true"></i>Project Type</h3>
                <div class="custom_scrollbar setScrollHeight">
                    <?php if (!empty($ProjectBasicType)): ?>
                        <?php foreach ($ProjectBasicType as $basicType): ?>
                            <div class="simple-card light-card"
                                onclick="departmentPopupList('basic_type_<?= (int)$basicType->project_basic_type; ?>', this)"
                                data-card_title="<?= htmlspecialchars($basicType->type_name, ENT_QUOTES, 'UTF-8'); ?>">
                                <div class="card-content-new">
                                    <h5><?= htmlspecialchars($basicType->type_name, ENT_QUOTES, 'UTF-8'); ?></h5>
                                    <h2 class="counter" data-count="<?= (int)$basicType->project_count; ?>">0</h2>
                                </div>
                                <div class="card-icon-inner bg-blue-light">
                                    <i class="fas fa-layer-group text-blue"></i>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="simple-card light-card">
                            <div class="card-content-new">
                                <h5>No project type mapped</h5>
                                <h2>0</h2>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- <div class="simple-card light-card" onclick="departmentPopupList('simhasthProject',this)" data-card_title="Project">
                    <div class="card-content-new">
                        <h5>Gift City Projects</h5>
                        <h2 class="counter" data-count="<?= isset($simhasthProject) ? $simhasthProject[0]->project_count : 0; ?>">0</h2>
                    </div>
                    <div class="card-icon-inner bg-orange-light">
                        <i class="fas fa-folder-open text-orange"></i>
                    </div>
                </div>
                <div class="simple-card light-card" onclick="departmentPopupList('nonSimhasthProject',this)" data-card_title="Project">
                    <div class="card-content-new">
                        <h5>Non Gift Projects</h5>
                        <h2 class="counter" data-count="<?= isset($nonSimhasthProject) ? $nonSimhasthProject[0]->project_count : 0; ?>">0</h2>
                    </div>
                    <div class="card-icon-inner bg-orange-light">
                        <i class="fa fa-university text-orange"></i>
                    </div>
                </div> -->
            </div>
        </div>

        <div class="col-lg-4 col-md-4">
            <div class="summary-card-wrap">
                <h3 class="sub-heading-section"><i class="fa fa-map-marked-alt mr-2" aria-hidden="true"></i>Project Area Type</h3>
                <div class="custom_scrollbar setScrollHeight">
                    <?php if (!empty($ProjectAreaType)): ?>
                        <?php foreach ($ProjectAreaType as $areaType): ?>
                            <div class="simple-card light-card"
                                onclick="departmentPopupList('area_type_<?= htmlspecialchars($areaType->project_area_type, ENT_QUOTES, 'UTF-8'); ?>', this)"
                                data-card_title="<?= htmlspecialchars($areaType->project_area_type, ENT_QUOTES, 'UTF-8'); ?>">
                                <div class="card-content-new">
                                    <h5><?= htmlspecialchars($areaType->project_area_type, ENT_QUOTES, 'UTF-8'); ?></h5>
                                    <h2 class="counter" data-count="<?= (int)$areaType->project_count; ?>">0</h2>
                                </div>
                                <div class="card-icon-inner bg-orange-light">
                                    <i class="fas fa-map-marked-alt text-orange"></i>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="simple-card light-card">
                            <div class="card-content-new">
                                <h5>No project area type mapped</h5>
                                <h2>0</h2>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-4">

            <div class="summary-card-wrap">
                <h3 class="sub-heading-section"><i class="fa fa-star mr-2" aria-hidden="true"></i>Critical Projects</h3>
                <div id="chartdiv1"></div>
                <div class="feature-card">


                    <!-- Body -->
                    <div class="feature-body">


                        <h2 class="inner-card-heading2">Infrastructure Type </h2>
                        <div class="infrastructure-status-list">
                            <!-- Total Departments -->
                            <div class="feature-item department-bg" onclick="departmentPopupList('infrastructurePermanentProject',this)" data-card_title="Project">
                                <div>
                                    <h5>Permanent</h5>

                                </div>

                                <div class="feature-count counter" data-count="<?= isset($infrastructurePermanentProject) ? $infrastructurePermanentProject->project_count : 0; ?>">
                                    0
                                </div>
                            </div>

                            <!-- Total Agencies -->
                            <div class="feature-item agency-bg" onclick="departmentPopupList('infrastructureTemporaryProject',this)" data-card_title="Project">
                                <div>
                                    <h5>Temporary</h5>

                                </div>

                                <div class="feature-count counter" data-count="<?= isset($infrastructureTemporaryProject) ? $infrastructureTemporaryProject->project_count : 0; ?>">
                                    0
                                </div>
                            </div>
                        </div>

                        <!-- <h2 class="inner-card-heading2">Monitoring Frequency </h2>
                         <div class="feature-item department-bg" onclick="departmentPopupList('weeklyMonitoring',this)" data-card_title="Project">
                             <div>
                                 <h5>Weekly</h5>

                             </div>

                             <div class="feature-count counter" data-count="<?= isset($weeklyMonitoring) ? $weeklyMonitoring->project_count : 0; ?>">
                                 0
                             </div>
                         </div>

                         <div class="feature-item agency-bg" onclick="departmentPopupList('halfMonthMonitoring',this)" data-card_title="Project">
                             <div>
                                 <h5>Half Monthly</h5>

                             </div>

                             <div class="feature-count counter" data-count="<?= isset($halfMonthMonitoring) ? $halfMonthMonitoring->project_count : 0; ?>">
                                 0
                             </div>
                         </div>

                         <div class="feature-item agency-bg" onclick="departmentPopupList('MonthltMonitoring',this)" data-card_title="Project">
                             <div>
                                 <h5>Monthly</h5>

                             </div>

                             <div class="feature-count counter" data-count="<?= isset($MonthltMonitoring) ? $MonthltMonitoring->project_count : 0; ?>">
                                 0
                             </div>
                         </div> -->

                    </div>
                </div>
                <!-- feature card end -->

            </div>
        </div>


        <!-- DPR STAGE -->
        <div class="col-lg-12 mt-2">
            <div class="summary-card-wrap">
                <h3 class="sub-heading-section">
                    <i class="fa fa-file-contract mr-2"></i>
                    DPR Stage
                </h3>
                <div class="dpr-stage-section">
                    <div class="p-2">
                        <div id="chartdiv7"></div>
                    </div>
                    <div class="dpr-stage-status-wrapper">
                        <!-- Completed -->
                        <div class="simple-card light-card"
                            onclick="departmentPopupList('dprCompleted',this)"
                            data-card_title="Project">

                            <div class="card-content-new">
                                <h5>Completed</h5>

                                <h2 class="counter text-darkgreen"
                                    data-count="<?= isset($dprCompleted) ? $dprCompleted[0]->project_count : 0; ?>">
                                    0
                                </h2>
                            </div>
                            <div class="card-icon-inner bg-success-light">
                                <i class="fas fa-check-circle text-success"></i>
                            </div>

                        </div>
                        <!-- Pending -->
                        <div class="simple-card light-card"
                            onclick="departmentPopupList('dprPending',this)"
                            data-card_title="Project">

                            <div class="card-content-new">
                                <h5>Pending</h5>

                                <h2 class="counter text-darkred"
                                    data-count="<?= isset($dprPending) ? $dprPending[0]->project_count : 0; ?>">
                                    0
                                </h2>
                            </div>

                            <div class="card-icon-inner bg-danger-light">
                                <i class="fas fa-clock text-danger"></i>
                            </div>

                        </div>


                        <!-- Tender Without DPR -->
                        <div class="simple-card light-card"
                            onclick="departmentPopupList('dprTenderWithoutDpr',this)"
                            data-card_title="Project">

                            <div class="card-content-new">
                                <h5>Tender without DPR</h5>

                                <h2 class="counter text-grey"
                                    data-count="<?= isset($dprTenderWithoutDpr) ? $dprTenderWithoutDpr[0]->project_count : 0; ?>">
                                    0
                                </h2>
                            </div>

                            <div class="card-icon-inner bg-secondary-light">
                                <i class="fas fa-file-alt text-secondary"></i>
                            </div>

                        </div>


                        <!-- DPR Not Required -->
                        <div class="simple-card light-card"
                            onclick="departmentPopupList('dprNotRequired',this)"
                            data-card_title="Project">

                            <div class="card-content-new">
                                <h5>DPR Not Required</h5>

                                <h2 class="counter text-orange"
                                    data-count="<?= isset($dprNotRequired) ? $dprNotRequired[0]->project_count : 0; ?>">
                                    0
                                </h2>
                            </div>

                            <div class="card-icon-inner bg-orange-light">
                                <i class="fas fa-gavel text-orange"></i>
                            </div>

                        </div>


                        <!-- Not Updated -->
                        <div class="simple-card light-card"
                            onclick="departmentPopupList('dprNotUpdated',this)"
                            data-card_title="Project">

                            <div class="card-content-new">
                                <h5>Not Updated</h5>

                                <h2 class="counter text-yellow"
                                    data-count="<?= isset($dprNotUpdated) ? $dprNotUpdated[0]->project_count : 0; ?>">
                                    0
                                </h2>
                            </div>

                            <div class="card-icon-inner bg-warning-light">
                                <i class="fas fa-spinner text-warning"></i>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="container-fluid" id="approvals">
    <div class="row">

        <div class="col-lg-12">
            <h3 class="main-heading-section"><i class="fa fa-check-square-o mr-2" aria-hidden="true"></i> Approvals</h3>
            <div class="summary-card-wrap">
                <div id="chartdiv3"></div>
            </div>
        </div>
    </div>
</div>


<div class="container-fluid mt-4">
    <div class="row counter-section">

        <div class="col-lg-3">



            <div class="donut-card-wrap technical-approval-card">
                <h3 class="sub-heading-section"><i class="fa fa-users mr-2" aria-hidden="true"></i><?= $this->lang->line('simhasth_committee_approval') ?></h3>
                <div id="chartdiv4" class="technical-chart"></div>

                <div class="technical-status-card">

                    <!-- Item -->
                    <div class="technical-status-item" onclick="departmentPopupList('dcCompleted',this)" data-card_title="Project">
                        <div class="approval-item">
                            <div class="approval-left">
                                <div class="d-flex align-items-center">
                                    <i class="fa fa-check-square-o mr-2 text-success" aria-hidden="true"></i>
                                    <div>
                                        <h5>Completed</h5>
                                    </div>
                                </div>
                            </div>
                            <h2 class="technical-status-count completed-text counter" data-count="<?= isset($dcCompleted) ? $dcCompleted[0]->project_count : 0; ?>">0</h2>
                        </div>
                        <div class="technical-progress progress progress-custom">
                            <div class="technical-progress-bar progress-bar bg-success progress-animate"
                                role="progressbar"
                                data-width="<?= pw($dcCompleted[0]->project_count ?? 0, $T) ?>"
                                aria-valuenow="<?= isset($dcCompleted) ? $dcCompleted[0]->project_count : 0; ?>"
                                aria-valuemin="0"
                                aria-valuemax="<?= isset($total_project) ? count($total_project) : 0; ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="technical-status-item" onclick="departmentPopupList('dcPending',this)" data-card_title="Project">
                        <div class="approval-item">
                            <div class="approval-left">
                                <div class="d-flex align-items-center">
                                    <i class="fa fa-hourglass-half mr-2 text-danger" aria-hidden="true"></i>
                                    <div>
                                        <h5>Pending</h5>
                                        <small><?= $this->lang->line('simhasth_committee_approval') ?> Pending</small>
                                    </div>
                                </div>
                            </div>
                            <h2 class="technical-status-count pending-text counter" data-count="<?= isset($dcPending)   ? $dcPending[0]->project_count   : 0; ?>">0</h2>
                        </div>
                        <div class="technical-progress progress progress-custom">
                            <div class="technical-progress-bar progress-bar bg-danger progress-animate"
                                role="progressbar"
                                data-width="<?= pw($dcPending[0]->project_count ?? 0, $T) ?>"
                                aria-valuenow="<?= isset($dcPending)   ? $dcPending[0]->project_count   : 0; ?>"
                                aria-valuemin="0"
                                aria-valuemax="<?= isset($total_project) ? count($total_project) : 0; ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="technical-status-item" onclick="departmentPopupList('dcNotRequired',this)" data-card_title="Project">
                        <div class="approval-item">
                            <div class="approval-left">
                                <div class="d-flex align-items-center">
                                    <i class="fa fa-times-circle-o mr-2 text-muted" aria-hidden="true"></i>
                                    <div>
                                        <h5>Not Required</h5>
                                        <small><?= $this->lang->line('simhasth_committee_approval') ?> Not Required</small>
                                    </div>
                                </div>
                            </div>
                            <h2 class="technical-status-count notrequired-text counter" data-count="<?= isset($dcNotRequired) ? $dcNotRequired[0]->project_count : 0; ?>">0</h2>
                        </div>
                        <div class="technical-progress progress progress-custom">
                            <div class="technical-progress-bar progress-bar bg-grey progress-animate"
                                role="progressbar"
                                data-width="<?= pw($dcNotRequired[0]->project_count ?? 0, $T) ?>"
                                aria-valuenow="<?= isset($dcNotRequired) ? $dcNotRequired[0]->project_count : 0; ?>"
                                aria-valuemin="0"
                                aria-valuemax="<?= isset($total_project) ? count($total_project) : 0; ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="technical-status-item" onclick="departmentPopupList('dcNotUpdated',this)" data-card_title="Project">
                        <div class="approval-item">
                            <div class="approval-left">
                                <div class="d-flex align-items-center">
                                    <i class="fa fa-clock-o mr-2 text-warning" aria-hidden="true"></i>
                                    <div>
                                        <h5>Not Updated</h5>
                                        <small><?= $this->lang->line('simhasth_committee_approval') ?> Not Updated</small>
                                    </div>
                                </div>
                            </div>
                            <h2 class="technical-status-count notupdated-text counter" data-count="<?= isset($dcNotUpdated)  ? $dcNotUpdated[0]->project_count  : 0; ?>">0</h2>
                        </div>
                        <div class="technical-progress progress progress-custom">
                            <div class="technical-progress-bar progress-bar bg-danger progress-animate"
                                data-width="<?= pw($dcNotUpdated[0]->project_count ?? 0, $T) ?>"
                                aria-valuenow="<?= isset($dcNotUpdated)  ? $dcNotUpdated[0]->project_count  : 0; ?>"
                                aria-valuemin="0"
                                aria-valuemax="<?= isset($total_project) ? count($total_project) : 0; ?>">
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-lg-3">

            <div class="donut-card-wrap">
                <h3 class="sub-heading-section"><i class="fa fa-user-shield mr-2"></i> <?= $this->lang->line('cs_committee_approval') ?></h3>
                <div id="chartdiv5"></div>

                <div class="approval-status-card">

                    <!-- Line 1 -->
                    <div class="brder-bottom" onclick="departmentPopupList('csCompleted',this)" data-card_title="Project">
                        <div class="approval-item">
                            <div class="approval-left">
                                <div class="d-flex align-items-center">
                                    <i class="fa fa-check-square-o mr-2" aria-hidden="true"></i>
                                    <div>
                                        <h5>Completed</h5>
                                        <p>₹ <?= (isset($csCompleted[0]->amount) && $csCompleted[0]->amount > 0) ? convertToReadableFormatData($csCompleted[0]->amount) : '0'; ?></p>
                                    </div>
                                </div>
                            </div>
                            <h2 class="text-darkgreen counter" data-count="<?= isset($csCompleted) ? $csCompleted[0]->project_count : 0; ?>">0</h2>
                        </div>
                        <div class="progress progress-custom">
                            <div class="progress-bar bg-success progress-animate"
                                role="progressbar"
                                data-width="<?= pw($csCompleted[0]->project_count ?? 0, $T) ?>"
                                aria-valuenow="<?= isset($csCompleted) ? $csCompleted[0]->project_count : 0; ?>"
                                aria-valuemin="0"
                                aria-valuemax="<?= isset($total_project) ? count($total_project) : 0; ?>">
                            </div>
                        </div>
                    </div>


                    <!-- PENDING CS COMMITTEE -->
                    <div class="brder-bottom" onclick="departmentPopupList('csPending',this)" data-card_title="Project">

                        <div class="approval-item">

                            <div class="approval-left">

                                <div class="d-flex align-items-center">

                                    <i class="fa fa-clock-o mr-2 " aria-hidden="true"></i>

                                    <div>
                                        <h5>Pending</h5>
                                        <small>(<?= $this->lang->line('cs_committee_approval') ?> Pending)</small>
                                    </div>

                                </div>

                            </div>

                            <h2 class="text-darkred counter" data-count="<?= isset($csPending)   ? $csPending[0]->project_count   : 0; ?>">0</h2>

                        </div>

                        <div class="progress progress-custom">

                            <div class="progress-bar bg-danger progress-animate"
                                role="progressbar"
                                data-width="<?= pw($csPending[0]->project_count ?? 0, $T) ?>"
                                aria-valuenow="<?= isset($csPending)   ? $csPending[0]->project_count   : 0; ?>"
                                aria-valuemin="0"
                                aria-valuemax="<?= isset($total_project) ? count($total_project) : 0; ?>">
                            </div>

                        </div>

                    </div>

                    <!-- NOT REQUIRED CS -->
                    <div class="brder-bottom" onclick="departmentPopupList('csNotRequired',this)" data-card_title="Project">

                        <div class="approval-item">

                            <div class="approval-left">

                                <div class="d-flex align-items-center">

                                    <i class="fa fa-ban mr-2" aria-hidden="true"></i>

                                    <div>
                                        <h5>Not Required</h5>

                                        <small>(<?= $this->lang->line('cs_committee_approval') ?> Not Required)</small>
                                    </div>

                                </div>

                            </div>

                            <h2 class="text-grey counter" data-count="<?= isset($csNotRequired) ? $csNotRequired[0]->project_count : 0; ?>">0</h2>

                        </div>

                        <div class="progress progress-custom">

                            <div class="progress-bar bg-secondary progress-animate"
                                role="progressbar"
                                data-width="<?= pw($csNotRequired[0]->project_count ?? 0, $T) ?>"
                                aria-valuenow="<?= isset($csNotRequired) ? $csNotRequired[0]->project_count : 0; ?>"
                                aria-valuemin="0"
                                aria-valuemax="<?= isset($total_project) ? count($total_project) : 0; ?>">
                            </div>

                        </div>

                    </div>


                    <!-- NOT UPDATED -->
                    <div class="brder-bottom" onclick="departmentPopupList('csNotUpdated',this)" data-card_title="Project">

                        <div class="approval-item">

                            <div class="approval-left">

                                <div class="d-flex align-items-center">

                                    <i class="fa fa-refresh mr-2 " aria-hidden="true"></i>

                                    <div>
                                        <h5>Not Updated</h5>
                                        <small>(<?= $this->lang->line('cs_committee_approval') ?> Not Updated)</small>
                                    </div>

                                </div>

                            </div>

                            <h2 class="text-yellow counter" data-count="<?= isset($csNotUpdated)  ? $csNotUpdated[0]->project_count  : 0; ?>">0</h2>

                        </div>

                        <div class="progress progress-custom">

                            <div class="progress-bar bg-warning progress-animate"
                                role="progressbar"
                                data-width="<?= pw($csNotUpdated[0]->project_count ?? 0, $T) ?>"
                                aria-valuenow="<?= isset($csNotUpdated)  ? $csNotUpdated[0]->project_count  : 0; ?>"
                                aria-valuemin="0"
                                aria-valuemax="<?= isset($total_project) ? count($total_project) : 0; ?>">
                            </div>

                        </div>

                    </div>

                </div>
            </div>
        </div>


        <div class="col-lg-3">

            <div class="donut-card-wrap">
                <h3 class="sub-heading-section"><i class="fa fa-landmark mr-2"></i><?= $this->lang->line('mantri_parishad_approval') ?></h3>
                <div id="chartdiv6"></div>

                <div class="approval-status-card">

                    <!-- COMPLETED -->
                    <div class="brder-bottom" onclick="departmentPopupList('mantriCompleted',this)" data-card_title="Project">

                        <div class="approval-item">

                            <div class="approval-left">

                                <div class="d-flex align-items-center">

                                    <i class="fa fa-check-square-o mr-2" aria-hidden="true"></i>

                                    <div>
                                        <h5>Completed</h5>

                                        <p>₹ <?= (isset($divisionalCompleted[0]->amount) && $divisionalCompleted[0]->amount > 0) ? convertToReadableFormatData($divisionalCompleted[0]->amount) : '0'; ?></p>
                                    </div>

                                </div>

                            </div>

                            <h2 class="text-darkgreen counter" data-count="<?= isset($mantriCompleted) ? $mantriCompleted[0]->project_count : 0; ?>">0</h2>

                        </div>

                        <div class="progress progress-custom">

                            <div class="progress-bar bg-success progress-animate"
                                role="progressbar"
                                data-width="<?= pw($mantriCompleted[0]->project_count ?? 0, $T) ?>"
                                aria-valuenow="<?= isset($mantriCompleted) ? $mantriCompleted[0]->project_count : 0; ?>"
                                aria-valuemin="0"
                                aria-valuemax="<?= isset($total_project) ? count($total_project) : 0; ?>">
                            </div>

                        </div>

                    </div>


                    <!-- PENDING MANTRI PARISHAD -->
                    <div class="brder-bottom" onclick="departmentPopupList('mantriPending',this)" data-card_title="Project">

                        <div class="approval-item">

                            <div class="approval-left">

                                <div class="d-flex align-items-center">

                                    <i class="fa fa-clock-o mr-2" aria-hidden="true"></i>

                                    <div>
                                        <h5>Pending</h5>

                                        <small>(<?= $this->lang->line('mantri_parishad_approval') ?> Pending)</small>
                                    </div>

                                </div>

                            </div>

                            <h2 class="text-lightgreen counter" data-count="<?= isset($mantriPending)   ? $mantriPending[0]->project_count   : 0; ?>">0</h2>

                        </div>

                        <div class="progress progress-custom">

                            <div class="progress-bar bg-success progress-animate"
                                role="progressbar"
                                data-width="<?= pw($mantriPending[0]->project_count ?? 0, $T) ?>"
                                aria-valuenow="<?= isset($mantriPending)   ? $mantriPending[0]->project_count   : 0; ?>"
                                aria-valuemin="0"
                                aria-valuemax="<?= isset($total_project) ? count($total_project) : 0; ?>">
                            </div>

                        </div>

                    </div>





                    <!-- NOT REQUIRED -->
                    <div class="brder-bottom" onclick="departmentPopupList('mantriNotRequired',this)" data-card_title="Project">

                        <div class="approval-item">

                            <div class="approval-left">

                                <div class="d-flex align-items-center">

                                    <i class="fa fa-times-circle-o mr-2" aria-hidden="true"></i>

                                    <div>
                                        <h5>Not Required</h5>

                                        <small>(<?= $this->lang->line('mantri_parishad_approval') ?> Not Required)</small>
                                    </div>

                                </div>

                            </div>

                            <h2 class="text-grey counter" data-count="<?= isset($mantriNotRequired) ? $mantriNotRequired[0]->project_count : 0; ?>">0</h2>

                        </div>

                        <div class="progress progress-custom">

                            <div class="progress-bar bg-secondary progress-animate"
                                role="progressbar"
                                data-width="<?= pw($mantriNotRequired[0]->project_count ?? 0, $T) ?>"
                                aria-valuenow="<?= isset($mantriNotRequired) ? $mantriNotRequired[0]->project_count : 0; ?>"
                                aria-valuemin="0"
                                aria-valuemax="<?= isset($total_project) ? count($total_project) : 0; ?>">
                            </div>

                        </div>

                    </div>


                    <!-- NOT UPDATED -->
                    <div class="brder-bottom" onclick="departmentPopupList('mantriNotUpdated',this)" data-card_title="Project">

                        <div class="approval-item">

                            <div class="approval-left">

                                <div class="d-flex align-items-center">

                                    <i class="fa fa-refresh mr-2" aria-hidden="true"></i>

                                    <div>
                                        <h5>Not Updated</h5>
                                        <small>(<?= $this->lang->line('mantri_parishad_approval') ?> Not Updated)</small>
                                    </div>

                                </div>

                            </div>

                            <h2 class="text-yellow counter" data-count="<?= isset($mantriNotUpdated)  ? $mantriNotUpdated[0]->project_count  : 0; ?>">0</h2>

                        </div>

                        <div class="progress progress-custom">

                            <div class="progress-bar bg-warning progress-animate"
                                role="progressbar"
                                data-width="<?= pw($mantriNotUpdated[0]->project_count ?? 0, $T) ?>"
                                aria-valuenow="<?= isset($mantriNotUpdated)  ? $mantriNotUpdated[0]->project_count  : 0; ?>"
                                aria-valuemin="0"
                                aria-valuemax="<?= isset($total_project) ? count($total_project) : 0; ?>">
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3">

            <div class="donut-card-wrap">
                <h3 class="sub-heading-section"><i class="fa fa-landmark mr-2"></i> <?= $this->lang->line('sfc_efc_psc_approvals') ?> </h3>
                <div id="chartdiv18"></div>
                <div class="approval-status-card">

                    <!-- Line 1 -->
                    <div class="brder-bottom" onclick="departmentPopupList('sfcCompleted',this)" data-card_title="Project">
                        <div class="approval-item">
                            <div class="approval-left">
                                <div class="d-flex align-items-center">
                                    <i class="fa fa-check-square-o mr-2 text-darkgreen" aria-hidden="true"></i>

                                    <div>
                                        <h5>Completed</h5>
                                        <p>₹ <?= (isset($divisionalCompleted[0]->amount) && $divisionalCompleted[0]->amount > 0) ? convertToReadableFormatData($divisionalCompleted[0]->amount) : '0'; ?></p>
                                    </div>
                                </div>
                            </div>

                            <h2 class="text-darkgreen counter" data-count="<?= isset($sfcCompleted) ? $sfcCompleted[0]->project_count : 0; ?>">0</h2>
                        </div>

                        <div class="progress progress-custom">
                            <div class="progress-bar bg-success progress-animate"
                                role="progressbar"
                                data-width="<?= pw($sfcCompleted[0]->project_count ?? 0, $T) ?>"
                                aria-valuenow="<?= isset($sfcCompleted) ? $sfcCompleted[0]->project_count : 0; ?>"
                                aria-valuemin="0"
                                aria-valuemax="<?= isset($total_project) ? count($total_project) : 0; ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Line 2 -->
                    <div class="brder-bottom" onclick="departmentPopupList('sfcPending',this)" data-card_title="Project">
                        <div class="approval-item ">
                            <div class="approval-left">
                                <div class="d-flex align-items-center">
                                    <i class="fa fa-clock-o mr-2 text-lightgreen" aria-hidden="true"></i>

                                    <div>
                                        <h5>Pending</h5>
                                        <small>(<?= $this->lang->line('sfc_efc_psc_approvals') ?> Pending)</small>

                                    </div>
                                </div>
                            </div>

                            <h2 class="text-lightgreen counter" data-count="<?= isset($sfcPending)   ? $sfcPending[0]->project_count   : 0; ?>">0</h2>
                        </div>

                        <div class="progress progress-custom">
                            <div class="progress-bar bg-success progress-animate"
                                role="progressbar"
                                data-width="<?= pw($sfcPending[0]->project_count ?? 0, $T) ?>"
                                aria-valuenow="<?= isset($sfcPending)   ? $sfcPending[0]->project_count   : 0; ?>"
                                aria-valuemin="0"
                                aria-valuemax="<?= isset($total_project) ? count($total_project) : 0; ?>">
                            </div>
                        </div>
                    </div>



                    <!-- Line 6 -->
                    <div class="brder-bottom" onclick="departmentPopupList('sfcNotRequired',this)" data-card_title="Project">
                        <div class="approval-item">
                            <div class="approval-left">
                                <div class="d-flex align-items-center">
                                    <i class="fa fa-ban mr-2 text-grey" aria-hidden="true"></i>

                                    <div>
                                        <h5>Not Required</h5>
                                        <small>(<?= $this->lang->line('sfc_efc_psc_approvals') ?> Not Required)</small>
                                    </div>
                                </div>
                            </div>

                            <h2 class="text-grey counter" data-count="<?= isset($sfcNotRequired) ? $sfcNotRequired[0]->project_count : 0; ?>">0</h2>
                        </div>

                        <div class="progress progress-custom">
                            <div class="progress-bar bg-secondary progress-animate"
                                role="progressbar"
                                data-width="<?= pw($sfcNotRequired[0]->project_count ?? 0, $T) ?>"
                                aria-valuenow="<?= isset($sfcNotRequired) ? $sfcNotRequired[0]->project_count : 0; ?>"
                                aria-valuemin="0"
                                aria-valuemax="<?= isset($total_project) ? count($total_project) : 0; ?>" style="width:<?= isset($total_project) ? count($total_project) : 0; ?>%">
                            </div>
                        </div>
                    </div>

                    <!-- Line 7 -->
                    <div class="brder-bottom" onclick="departmentPopupList('sfcNotUpdated',this)" data-card_title="Project">
                        <div class="approval-item">
                            <div class="approval-left">
                                <div class="d-flex align-items-center">
                                    <i class="fa fa-refresh mr-2 text-yellow" aria-hidden="true"></i>

                                    <div>
                                        <h5>Not Updated</h5>
                                        <small>(<?= $this->lang->line('sfc_efc_psc_approvals') ?> Not Updated)</small>
                                    </div>
                                </div>
                            </div>

                            <h2 class="text-yellow counter" data-count="<?= isset($sfcNotUpdated)  ? $sfcNotUpdated[0]->project_count  : 0; ?>">0</h2>
                        </div>

                        <div class="progress progress-custom">
                            <div class="progress-bar bg-warning progress-animate"
                                role="progressbar"
                                data-width="<?= pw($sfcNotUpdated[0]->project_count ?? 0, $T) ?>"
                                aria-valuenow="<?= isset($sfcNotUpdated)  ? $sfcNotUpdated[0]->project_count  : 0; ?>"
                                aria-valuemin="0"
                                aria-valuemax="<?= isset($total_project) ? count($total_project) : 0; ?>">
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
<?php $dprT = ($dprCompleted[0]->project_count ?? 0) + ($dprPending[0]->project_count ?? 0) + ($dprNotRequired[0]->project_count ?? 0) + ($dprNotUpdated[0]->project_count ?? 0); ?>

<!-- <div class="container-fluid content-section" id="dpr">

    <h3 class="main-heading-section">
        <i class="fa fa-hourglass-half mr-2" aria-hidden="true"></i>
        DPR Process
    </h3>

    <div class="row counter-section">

       

     

    </div>

</div> -->


<div class="container-fluid mt-2" id="tender">
    <h3 class="main-heading-section">
        <i class="fa fa-gavel mr-2"></i>
        Tender Process
    </h3>
    <div class="row g-4 counter-section">

        <!-- Card 1 -->
        <div class="col-lg col-md-4 col-sm-6" onclick="departmentPopupList('projectsTendered',this)" data-card_title="Project">
            <div class="status-card border-lightgreen">

                <div class="status-icon bg-lightgreen-light">
                    <i class="fas fa-file-signature text-lightgreen"></i>
                </div>

                <h2 class="counter" data-count="<?= isset($projectsTendered) ? $projectsTendered[0]->project_count : 0; ?>">0</h2>

                <h5>PROJECTS TENDERED</h5>

                <p>₹ <?= (isset($projectsTendered[0]->amount) && $projectsTendered[0]->amount > 0) ? convertToReadableFormatData($projectsTendered[0]->amount) : '0'; ?></p>

            </div>
        </div>

        <!-- Card 2 -->
        <div class="col-lg col-md-4 col-sm-6" onclick="departmentPopupList('technicalEvaluationCompleted',this)" data-card_title="Project">
            <div class="status-card border-grey">

                <div class="status-icon bg-grey-light">
                    <i class="fas fa-clipboard-check bg-grey-light"></i>
                </div>

                <h2 class="counter" data-count="<?= isset($technicalEvaluationCompleted) ? $technicalEvaluationCompleted[0]->project_count : 0; ?>">0</h2>

                <h5>TECHNICAL EVALUATION COMPLETED</h5>

                <p>₹ <?= (isset($technicalEvaluationCompleted[0]->amount) && $technicalEvaluationCompleted[0]->amount > 0) ? convertToReadableFormatData($technicalEvaluationCompleted[0]->amount) : '0'; ?></p>

            </div>
        </div>

        <!-- Card 3 -->
        <div class="col-lg col-md-4 col-sm-6" onclick="departmentPopupList('financialEvaluationCompleted',this)" data-card_title="Project">
            <div class="status-card border-orange">

                <div class="status-icon bg-orange-light">
                    <i class="fas fa-calculator text-orange"></i>
                </div>

                <h2 class="counter" data-count="<?= isset($financialEvaluationCompleted) ? $financialEvaluationCompleted[0]->project_count : 0; ?>">0</h2>

                <h5>FINANCIAL EVALUATION COMPLETED</h5>

                <p>₹ <?= (isset($financialEvaluationCompleted[0]->amount) && $financialEvaluationCompleted[0]->amount > 0) ? convertToReadableFormatData($financialEvaluationCompleted[0]->amount) : '0'; ?></p>

            </div>
        </div>

        <!-- Card 4 -->
        <div class="col-lg col-md-4 col-sm-6" onclick="departmentPopupList('financialSanctionCompleted',this)" data-card_title="Project">
            <div class="status-card border-yellow">

                <div class="status-icon bg-yellow-light">
                    <i class="fas fa-stamp text-warning"></i>
                </div>

                <h2 class="counter" data-count="<?= isset($financialSanctionCompleted) ? $financialSanctionCompleted[0]->project_count : 0; ?>">0</h2>

                <h5>FINANCIAL SANCTION COMPLETED</h5>

                <p>₹ <?= (isset($financialSanctionCompleted[0]->amount) && $financialSanctionCompleted[0]->amount > 0) ? convertToReadableFormatData($financialSanctionCompleted[0]->amount) : '0'; ?></p>

            </div>
        </div>

        <!-- Card 5 -->
        <div class="col-lg col-md-4 col-sm-6" onclick="departmentPopupList('tenderSuccessful',this)" data-card_title="Project">
            <div class="status-card border-darkgreen">

                <div class="status-icon bg-darkgreen-light">
                    <i class="fas fa-check-circle text-darkgreen"></i>
                </div>

                <h2><?= isset($tenderSuccessful) ? $tenderSuccessful[0]->project_count : 0; ?></h2>

                <h5>TENDER SUCCESSFUL</h5>

                <p><?= isset($tenderSuccessful) ? $tenderSuccessful[0]->project_count : 0; ?> Projects</p>

            </div>
        </div>

    </div>

    <div class="row mt-3 counter-section">
        <div class="col-lg-3">

            <div class="donut-card-wrap">
                <?php $tT = $tenderSummary->tender_status_total_tenders ?? 0; ?>

                <h3 class="sub-heading-section">
                    <i class="fa fa-gavel mr-2"></i>
                    Tender Related
                </h3>

                <!-- <div id="chartdiv10"></div> -->

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('tender_status_total_tenders',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-file-signature mr-2"></i>

                                <div>
                                    <h5>Tenders Floated</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-primary counter" data-count="<?= isset($tenderSummary) ? $tenderSummary->tender_status_total_tenders : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-primary progress-animate"
                            role="progressbar"
                            data-width="<?= pw($tenderSummary->tender_status_total_tenders ?? 0, $T) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('tender_status_tender_pending',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-clock mr-2"></i>

                                <div>
                                    <h5>Total Pending</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkred counter" data-count="<?= isset($tenderSummary) ? $tenderSummary->tender_status_tender_pending : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-danger progress-animate"
                            role="progressbar"
                            data-width="<?= pw($tenderSummary->tender_status_tender_pending ?? 0, $T) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('total_tender_successful_yes',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-check-circle mr-2"></i>

                                <div>
                                    <h5>Tender Successful</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkgreen counter" data-count="<?= isset($tenderSummary) ? $tenderSummary->total_tender_successful_yes : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-success progress-animate"
                            role="progressbar"
                            data-width="<?= pw($tenderSummary->total_tender_successful_yes ?? 0, $tT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('tender_status_tender_ongoing',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-sync-alt mr-2"></i>

                                <div>
                                    <h5>Tender Ongoing</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-warning" data-count="<?= isset($tenderSummary) ? $tenderSummary->tender_status_tender_ongoing : 0; ?>"><?= isset($tenderSummary) ? $tenderSummary->tender_status_tender_ongoing : 0; ?></h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-warning progress-animate"
                            role="progressbar"
                            data-width="<?= pw($tenderSummary->tender_status_tender_ongoing ?? 0, $tT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <!-- <div class="brder-bottom" onclick="departmentPopupList('tender_status_tender_firstCall',this)" data-card_title="Project">

                     <div class="approval-item">

                         <div class="approval-left">

                             <div class="d-flex align-items-center">

                                 <i class="fas fa-phone-alt mr-2"></i>

                                 <div>
                                     <h5>First Call Ongoing</h5>
                                 </div>

                             </div>

                         </div>

                         <h2 class="text-info counter" data-count="<?= isset($tenderSummary) ? $tenderSummary->tender_status_tender_firstCall : 0; ?>">0</h2>

                     </div>

                     <div class="progress progress-custom">
                         <div class="progress-bar bg-info progress-animate"
                             role="progressbar"
                             data-width="45">
                         </div>
                     </div>

                 </div> -->

                <!-- ITEM -->
                <!-- <div class="brder-bottom" onclick="departmentPopupList('tender_status_tender_secondCall',this)" data-card_title="Project">

                     <div class="approval-item">

                         <div class="approval-left">

                             <div class="d-flex align-items-center">

                                 <i class="fas fa-phone-volume mr-2"></i>

                                 <div>
                                     <h5>Second Call Ongoing</h5>
                                 </div>

                             </div>

                         </div>

                         <h2 class="text-primary counter" data-count="<?= isset($tenderSummary) ? $tenderSummary->tender_status_tender_secondCall : 0; ?>">0</h2>

                     </div>

                     <div class="progress progress-custom">
                         <div class="progress-bar bg-primary progress-animate"
                             role="progressbar"
                             data-width="30">
                         </div>
                     </div>

                 </div> -->

                <!-- ITEM -->
                <!-- <div class="brder-bottom" onclick="departmentPopupList('tender_status_tender_ThirdCall',this)" data-card_title="Project">

                     <div class="approval-item">

                         <div class="approval-left">

                             <div class="d-flex align-items-center">

                                 <i class="fas fa-phone-square-alt mr-2"></i>

                                 <div>
                                     <h5>Third Call Ongoing</h5>
                                 </div>

                             </div>

                         </div>

                         <h2 class="text-orange counter" data-count="<?= isset($tenderSummary) ? $tenderSummary->tender_status_tender_ThirdCall : 0; ?>">0</h2>

                     </div>

                     <div class="progress progress-custom">
                         <div class="progress-bar bg-warning progress-animate"
                             role="progressbar"
                             data-width="20">
                         </div>
                     </div>

                 </div> -->

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('tender_status_tender_failed',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-times-circle mr-2 "></i>

                                <div>
                                    <h5>Latest Call (Failed)</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-danger counter" data-count="<?= isset($tenderSummary) ? $tenderSummary->tender_status_tender_failed : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-danger progress-animate"
                            role="progressbar"
                            data-width="<?= pw($tenderSummary->tender_status_tender_failed ?? 0, $tT) ?>">
                        </div>
                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-3">

            <div class="donut-card-wrap">

                <h3 class="sub-heading-section">
                    <i class="fa fa-cogs mr-2"></i>
                    Evaluation Stages
                </h3>

                <!-- TECHNICAL EVALUATION STAGE -->
                <?php $teT = ($technical_evaluationCompleted[0]->project_count ?? 0) + ($technical_evaluationPending[0]->project_count ?? 0) + ($technical_evaluationNotUpdated[0]->project_count ?? 0); ?>
                <h6 class="mt-3 mb-3 font-weight-bold sub-heading-section">
                    Technical Evaluation Stage
                </h6>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('teCompleted',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-check-circle text-darkgreen mr-2"></i>

                                <div>
                                    <h5>Completed</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkgreen counter" data-count="<?= isset($technical_evaluationCompleted) ? $technical_evaluationCompleted[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-success progress-animate"
                            role="progressbar"
                            data-width="<?= pw($technical_evaluationCompleted[0]->project_count ?? 0, $teT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('tePending',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-clock text-darkred mr-2"></i>

                                <div>
                                    <h5>Pending</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkred counter" data-count="<?= isset($technical_evaluationPending) ? $technical_evaluationPending[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-danger progress-animate"
                            role="progressbar"
                            data-width="<?= pw($technical_evaluationPending[0]->project_count ?? 0, $teT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom mb-4" onclick="departmentPopupList('teNotUpdated',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-spinner text-yellow mr-2"></i>

                                <div>
                                    <h5>Not Updated</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-yellow counter" data-count="<?= isset($technical_evaluationNotUpdated) ? $technical_evaluationNotUpdated[0]->project_count : 0; ?>">18</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-warning progress-animate"
                            role="progressbar"
                            data-width="<?= pw($technical_evaluationNotUpdated[0]->project_count ?? 0, $teT) ?>">
                        </div>
                    </div>

                </div>


            </div>

        </div>

        <div class="col-lg-3">
            <!-- FINANCIAL EVALUATION STAGE -->
            <?php $feT = ($financial_evaluationCompleted[0]->project_count ?? 0) + ($financial_evaluationPendingTeCompleted[0]->project_count ?? 0) + ($financial_evaluationPendingTePending[0]->project_count ?? 0) + ($financial_evaluationNotUpdated[0]->project_count ?? 0); ?>

            <div class="donut-card-wrap">
                <h6 class="mt-4 mb-3 font-weight-bold sub-heading-section">
                    Financial Evaluation Stage
                </h6>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('feCompleted',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-check-circle text-darkgreen mr-2"></i>

                                <div>
                                    <h5>Completed</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkgreen counter" data-count="<?= isset($financial_evaluationCompleted) ? $financial_evaluationCompleted[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-success progress-animate"
                            role="progressbar"
                            data-width="<?= pw($financial_evaluationCompleted[0]->project_count ?? 0, $feT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('fePendingTeCompleted',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-exclamation-circle text-darkred mr-2"></i>

                                <div>
                                    <h5>Pending for Financial Evaluation</h5>
                                    <small>(Tender Completion Date Passed)</small>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkred counter" data-count="<?= isset($financial_evaluationPendingTeCompleted) ? $financial_evaluationPendingTeCompleted[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-danger progress-animate"
                            role="progressbar"
                            data-width="<?= pw($financial_evaluationPendingTeCompleted[0]->project_count ?? 0, $feT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('fePendingTePending',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-clock  mr-2"></i>

                                <div>
                                    <h5>Pending for Financial Evaluation</h5>
                                    <small>(TE Pending )</small>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-red counter" data-count="<?= isset($financial_evaluationPendingTePending) ? $financial_evaluationPendingTePending[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-secondary progress-animate"
                            role="progressbar"
                            data-width="<?= pw($financial_evaluationPendingTePending[0]->project_count ?? 0, $feT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('feNotUpdated',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-spinner text-yellow mr-2"></i>

                                <div>
                                    <h5>Not Updated</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-yellow counter" data-count="<?= isset($financial_evaluationNotUpdated) ? $financial_evaluationNotUpdated[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-warning progress-animate"
                            role="progressbar"
                            data-width="<?= pw($financial_evaluationNotUpdated[0]->project_count ?? 0, $feT) ?>">
                        </div>
                    </div>

                </div>

            </div>


        </div>


        <div class="col-lg-3">

            <div class="donut-card-wrap">
                <?php $fsT = ($financial_sanctionCompleted[0]->project_count ?? 0) + ($financial_sanctionPendingFeCompleted[0]->project_count ?? 0) + ($financial_sanctionPendingFePending[0]->project_count ?? 0) + ($financial_sanctionPendingTePending[0]->project_count ?? 0) + ($financial_sanctionNotUpdated[0]->project_count ?? 0); ?>

                <h3 class="sub-heading-section">
                    <i class="fa fa-money-check-alt mr-2"></i>
                    Financial Sanction Stage
                </h3>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('fsCompleted',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-check-circle text-darkgreen mr-2"></i>

                                <div>
                                    <h5>Completed</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkgreen counter" data-count="<?= isset($financial_sanctionCompleted) ? $financial_sanctionCompleted[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-success progress-animate"
                            role="progressbar"
                            data-width="<?= pw($financial_sanctionCompleted[0]->project_count ?? 0, $fsT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('fsPendingFeCompleted',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-exclamation-circle text-darkred mr-2"></i>

                                <div>
                                    <h5>Pending for Financial Evaluation</h5>
                                    <small>(FE Completed)</small>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkred counter" data-count="<?= isset($financial_sanctionPendingFeCompleted) ? $financial_sanctionPendingFeCompleted[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-danger progress-animate"
                            role="progressbar"
                            data-width="<?= pw($financial_sanctionPendingFeCompleted[0]->project_count ?? 0, $fsT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('fsPendingFePending',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-clock mr-2"></i>

                                <div>
                                    <h5>Pending for Financial Evaluation</h5>
                                    <small>(FE Pending)</small>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-red counter" data-count="<?= isset($financial_sanctionPendingFePending) ? $financial_sanctionPendingFePending[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-secondary progress-animate"
                            role="progressbar"
                            data-width="<?= pw($financial_sanctionPendingFePending[0]->project_count ?? 0, $fsT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('fsPendingTePending',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-hourglass-half mr-2"></i>

                                <div>
                                    <h5>Pending for Financial Sanction</h5>
                                    <small>(TE Pending)</small>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-orange counter" data-count="<?= isset($financial_sanctionPendingTePending) ? $financial_sanctionPendingTePending[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-warning progress-animate"
                            role="progressbar"
                            data-width="<?= pw($financial_sanctionPendingTePending[0]->project_count ?? 0, $fsT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('fsNotUpdated',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-spinner text-yellow mr-2"></i>

                                <div>
                                    <h5>Not Updated</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-yellow counter" data-count="<?= isset($financial_sanctionNotUpdated) ? $financial_sanctionNotUpdated[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-info progress-animate"
                            role="progressbar"
                            data-width="<?= pw($financial_sanctionNotUpdated[0]->project_count ?? 0, $fsT) ?>">
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>
</div>



<div class="container-fluid mt-2" id="contractor">
    <h3 class="main-heading-section">
        <i class="fa fa-hard-hat mr-2"></i>
        Contractor Onboarding
    </h3>
    <div class="row g-4 counter-section">

        <!-- Card 1 -->
        <div class="col-lg col-md-3 col-sm-6" onclick="departmentPopupList('loaIssued',this)" data-card_title="Project">

            <div class="status-card border-lightgreen">

                <div class="status-icon bg-lightgreen-light">
                    <i class="fas fa-file-signature text-lightgreen"></i>
                </div>

                <h2 class="counter" data-count="<?= isset($loaIssued) ? $loaIssued[0]->project_count : 0; ?>">0</h2>

                <h5><?= $this->lang->line('loi_issued') ?></h5>

                <p>₹ <?= (isset($loaIssued[0]->amount) && $loaIssued[0]->amount > 0) ? convertToReadableFormatData($loaIssued[0]->amount) : '0'; ?></p>

            </div>

        </div>

        <!-- Card 2 -->
        <div class="col-lg col-md-3 col-sm-6" onclick="departmentPopupList('agreementSigned',this)" data-card_title="Project">

            <div class="status-card border-darkgreen">

                <div class="status-icon bg-darkgreen-light">
                    <i class="fas fa-handshake text-darkgreen"></i>
                </div>

                <h2 class="counter" data-count="<?= isset($agreementSigned) ? $agreementSigned[0]->project_count : 0; ?>">0</h2>

                <h5><?= $this->lang->line('agreement_signed') ?></h5>

                <p>₹ <?= (isset($agreementSigned[0]->amount) && $agreementSigned[0]->amount > 0) ? convertToReadableFormatData($agreementSigned[0]->amount) : '0'; ?></p>

            </div>

        </div>

        <!-- Card 3 -->
        <div class="col-lg col-md-3 col-sm-6" onclick="departmentPopupList('workOrderIssuedYes',this)" data-card_title="Project">

            <div class="status-card border-grey">

                <div class="status-icon bg-grey-light">
                    <i class="fas fa-file-contract text-grey"></i>
                </div>

                <h2 class="counter" data-count="<?= isset($woIssued) ? $woIssued[0]->project_count : 0; ?>">0</h2>

                <h5><?= $this->lang->line('work_order_issued') ?></h5>

                <p>₹ <?= (isset($woIssued[0]->amount) && $woIssued[0]->amount > 0) ? convertToReadableFormatData($woIssued[0]->amount) : '0'; ?></p>

            </div>

        </div>

        <!-- Card 4 -->
        <div class="col-lg col-md-3 col-sm-6" onclick="departmentPopupList('IMPLEMENTSTARTEDYes',this)" data-card_title="Project">

            <div class="status-card border-grey">

                <div class="status-icon bg-grey-light">
                    <i class="fas fa-file-contract text-grey"></i>
                </div>

                <h2 class="counter" data-count="<?= isset($implementStart) ? $implementStart[0]->project_count : 0; ?>">0</h2>

                <h5><?= $this->lang->line('implementation_started') ?></h5>

            </div>

        </div>

    </div>

    <div class="row mt-3 g-4 counter-section">

        <!-- LOA CARD -->
        <div class="col-lg-3">

            <div class="donut-card-wrap">
                <?php $loaT = ($loiIssuedYes[0]->project_count ?? 0) + ($loiPendingFsCompleted[0]->project_count ?? 0) + ($loiPendingFsPending[0]->project_count ?? 0) + ($loiIssuedNotUpdated[0]->project_count ?? 0); ?>

                <h3 class="sub-heading-section">
                    <i class="fas fa-file-signature mr-2"></i>
                    <?= $this->lang->line('loi_issued') ?>
                </h3>
                <!-- <div id="chartdiv19"></div> -->
                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('loiIssuedYes',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-check-circle text-lightgreen mr-2"></i>

                                <div>
                                    <h5>LOA Issued</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-lightgreen counter" data-count="<?= isset($loiIssuedYes) ? $loiIssuedYes[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-success progress-animate"
                            role="progressbar"
                            data-width="<?= pw($loiIssuedYes[0]->project_count ?? 0, $loaT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('loiPendingFsCompleted',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-exclamation-circle text-darkred mr-2"></i>

                                <div>
                                    <h5>LOA Pending</h5>
                                    <small>(FS Completed)</small>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkred counter" data-count="<?= isset($loiPendingFsCompleted) ? $loiPendingFsCompleted[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-danger progress-animate"
                            role="progressbar"
                            data-width="<?= pw($loiPendingFsCompleted[0]->project_count ?? 0, $loaT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('loiPendingFsPending',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-clock mr-2"></i>

                                <div>
                                    <h5>LOA Pending</h5>
                                    <small>(FS Pending)</small>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-red counter" data-count="<?= isset($loiPendingFsPending) ? $loiPendingFsPending[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-secondary progress-animate"
                            role="progressbar"
                            data-width="<?= pw($loiPendingFsPending[0]->project_count ?? 0, $loaT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('loiIssuedNotUpdated',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-spinner text-yellow mr-2"></i>

                                <div>
                                    <h5>Not Updated</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-yellow counter" data-count="<?= isset($loiIssuedNotUpdated) ? $loiIssuedNotUpdated[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-warning progress-animate"
                            role="progressbar"
                            data-width="<?= pw($loiIssuedNotUpdated[0]->project_count ?? 0, $loaT) ?>">
                        </div>
                    </div>

                </div>

            </div>

        </div>

        <!-- AGREEMENT CARD -->
        <div class="col-lg-3">

            <div class="donut-card-wrap">


                <h3 class="sub-heading-section">
                    <i class="fas fa-handshake mr-2"></i>
                    <?= $this->lang->line('agreement_signed') ?>
                </h3>

                <!-- <div id="chartdiv20"></div> -->

                <!-- ITEM -->
                <?php $agT = ($agreementSignedYes[0]->project_count ?? 0) + ($agreementPendingLOICompleted[0]->project_count ?? 0) + ($agreementPendingLOIPending[0]->project_count ?? 0) + ($agreementSignedNotUpdated[0]->project_count ?? 0); ?>
                <div class="brder-bottom" onclick="departmentPopupList('agreementSignedYes',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-check-circle text-darkgreen mr-2"></i>

                                <div>
                                    <h5>Agreement Signed</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkgreen counter" data-count="<?= isset($agreementSignedYes) ? $agreementSignedYes[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-success progress-animate"
                            role="progressbar"
                            data-width="<?= pw($agreementSignedYes[0]->project_count ?? 0, $agT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('agreementPendingLOICompleted',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-exclamation-circle text-darkred mr-2"></i>

                                <div>
                                    <h5>Agreement Pending</h5>
                                    <small>(LOA Issued)</small>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkred counter" data-count="<?= isset($agreementPendingLOICompleted) ? $agreementPendingLOICompleted[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-danger progress-animate"
                            role="progressbar"
                            data-width="<?= pw($agreementPendingLOICompleted[0]->project_count ?? 0, $agT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('agreementPendingLOIPending',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-clock mr-2"></i>

                                <div>
                                    <h5>Agreement Pending</h5>
                                    <small>(LOA Pending)</small>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-red counter" data-count="<?= isset($agreementPendingLOIPending) ? $agreementPendingLOIPending[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-secondary progress-animate"
                            role="progressbar"
                            data-width="<?= pw($agreementPendingLOIPending[0]->project_count ?? 0, $agT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('agreementSignedNotUpdated',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-spinner text-yellow mr-2"></i>

                                <div>
                                    <h5>Not Updated</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-yellow counter" data-count="<?= isset($agreementSignedNotUpdated) ? $agreementSignedNotUpdated[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-warning progress-animate"
                            role="progressbar"
                            data-width="<?= pw($agreementSignedNotUpdated[0]->project_count ?? 0, $agT) ?>">
                        </div>
                    </div>

                </div>

            </div>

        </div>

        <!-- WORK ORDER CARD -->
        <div class="col-lg-3">

            <div class="donut-card-wrap">

                <h3 class="sub-heading-section">
                    <i class="fas fa-file-contract mr-2"></i>
                    <?= $this->lang->line('work_order_issued') ?>
                </h3>

                <!-- <div id="chartdiv21"></div> -->

                <!-- ITEM -->
                <?php $woT = ($workOrderIssuedYes[0]->project_count ?? 0) + ($workOrderPending[0]->project_count ?? 0) + ($workOrderIssuedNotUpdated[0]->project_count ?? 0); ?>
                <div class="brder-bottom" onclick="departmentPopupList('workOrderIssuedYes',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-check-circle text-darkgreen mr-2"></i>

                                <div>
                                    <h5><?= $this->lang->line('work_order_issued') ?></h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkgreen counter" data-count="<?= isset($workOrderIssuedYes) ? $workOrderIssuedYes[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-success progress-animate"
                            role="progressbar"
                            data-width="<?= pw($workOrderIssuedYes[0]->project_count ?? 0, $woT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('workOrderPending',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-exclamation-circle text-darkred mr-2"></i>

                                <div>
                                    <h5>Work Order Pending</h5>
                                    <!-- <small>(Agreement Issued)</small> -->
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkred counter" data-count="<?= isset($workOrderPending) ? $workOrderPending[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-danger progress-animate"
                            role="progressbar"
                            data-width="<?= pw($workOrderPending[0]->project_count ?? 0, $woT) ?>">
                        </div>
                    </div>

                </div>


                <div class="brder-bottom" onclick="departmentPopupList('workOrderIssuedNotUpdated',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-spinner text-yellow mr-2"></i>

                                <div>
                                    <h5>Not Updated</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-yellow counter" data-count="<?= isset($workOrderIssuedNotUpdated) ? $workOrderIssuedNotUpdated[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-warning progress-animate"
                            role="progressbar"
                            data-width="<?= pw($workOrderIssuedNotUpdated[0]->project_count ?? 0, $woT) ?>">
                        </div>
                    </div>

                </div>

            </div>

        </div>

        <!-- implementation_started CARD -->
        <div class="col-lg-3">

            <div class="donut-card-wrap">

                <h3 class="sub-heading-section">
                    <i class="fas fa-file-contract mr-2"></i>
                    <?= $this->lang->line('implementation_started') ?>
                </h3>

                <!-- <div id="chartdiv21"></div> -->

                <!-- ITEM -->
                <?php $woT = ($IMPLEMENTSTARTEDYes[0]->project_count ?? 0) + ($IMPLEMENTSTARTEDNO[0]->project_count ?? 0) + ($IMPLEMENTSTARTEDNotRequried[0]->project_count ?? 0) + ($IMPLEMENTSTARTEDNotUpdated[0]->project_count ?? 0); ?>
                <div class="brder-bottom" onclick="departmentPopupList('IMPLEMENTSTARTEDYes',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-check-circle text-darkgreen mr-2"></i>

                                <div>
                                    <h5>Yes</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkgreen counter" data-count="<?= isset($IMPLEMENTSTARTEDYes) ? $IMPLEMENTSTARTEDYes[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-success progress-animate"
                            role="progressbar"
                            data-width="<?= pw($IMPLEMENTSTARTEDYes[0]->project_count ?? 0, $woT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('IMPLEMENTSTARTEDNO',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-exclamation-circle text-darkred mr-2"></i>

                                <div>
                                    <h5>No</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkred counter" data-count="<?= isset($IMPLEMENTSTARTEDNO) ? $IMPLEMENTSTARTEDNO[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-danger progress-animate"
                            role="progressbar"
                            data-width="<?= pw($IMPLEMENTSTARTEDNO[0]->project_count ?? 0, $woT) ?>">
                        </div>
                    </div>

                </div>



                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('IMPLEMENTSTARTEDNotRequried',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-spinner text-yellow mr-2"></i>

                                <div>
                                    <h5>Not Requried</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-yellow counter" data-count="<?= isset($IMPLEMENTSTARTEDNotRequried) ? $IMPLEMENTSTARTEDNotRequried[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-warning progress-animate"
                            role="progressbar"
                            data-width="<?= pw($IMPLEMENTSTARTEDNotRequried[0]->project_count ?? 0, $woT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('IMPLEMENTSTARTEDNotUpdated',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-spinner text-yellow mr-2"></i>

                                <div>
                                    <h5>Not Updated</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-yellow counter" data-count="<?= isset($IMPLEMENTSTARTEDNotUpdated) ? $IMPLEMENTSTARTEDNotUpdated[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-warning progress-animate"
                            role="progressbar"
                            data-width="<?= pw($IMPLEMENTSTARTEDNotUpdated[0]->project_count ?? 0, $woT) ?>">
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<div class="container-fluid mt-2" id="monitoring">
    <h3 class="main-heading-section">
        <i class="fa fa-chart-line mr-2"></i>
        Progress Monitoring
    </h3>
    <div class="row counter-section">

        <!-- CARD 1 -->
        <div class="col-lg-4 mb-4">

            <div class="donut-card-wrap h-100">



                <h3 class="sub-heading-section">
                    <i class="fa fa-calendar-check mr-2"></i>
                    Progress Planning
                </h3>

                <div id="chartdiv22"></div>

                <!-- ITEM -->
                <?php $planT = ($planCreated[0]->project_count ?? 0) + ($planPending[0]->project_count ?? 0); ?>
                <div class="brder-bottom" onclick="departmentPopupList('planCreated',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-check-circle text-darkgreen mr-2"></i>

                                <div>
                                    <h5>Plan Created</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkgreen counter" data-count="<?= isset($planCreated) ? $planCreated[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-success progress-animate"
                            role="progressbar"
                            data-width="<?= pw($planCreated[0]->project_count ?? 0, $planT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('planPending',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-clock text-darkred mr-2"></i>

                                <div>
                                    <h5>Plan Pending</h5>
                                    <!-- <small>(WO Issued)</small> -->
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkred counter" data-count="<?= isset($planPending) ? $planPending[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-danger progress-animate"
                            role="progressbar"
                            data-width="<?= pw($planPending[0]->project_count ?? 0, $planT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <!-- <div class="brder-bottom" onclick="departmentPopupList('planPendingWoNotIssued',this)" data-card_title="Project">

                     <div class="approval-item">

                         <div class="approval-left">

                             <div class="d-flex align-items-center">

                                 <i class="fas fa-exclamation-circle mr-2"></i>

                                 <div>
                                     <h5>Plan Pending</h5>
                                     <small>(WO Not Issued)</small>
                                 </div>

                             </div>

                         </div>

                         <h2 class="text-red counter" data-count="<?= isset($planPendingWoNotIssued) ? $planPendingWoNotIssued[0]->project_count : 0; ?>">0</h2>

                     </div>

                     <div class="progress progress-custom">
                         <div class="progress-bar bg-secondary progress-animate"
                             role="progressbar"
                             data-width="35">
                         </div>
                     </div>

                 </div> -->

            </div>

        </div>

        <!-- CARD 2 -->
        <div class="col-lg-4 mb-4">

            <div class="donut-card-wrap h-100">
                <?php $implT = ($implementationStart[0]->project_count ?? 0) + ($implementationPendingWoIssued[0]->project_count ?? 0) + ($implementationPendingWoPending[0]->project_count ?? 0); ?>

                <h3 class="sub-heading-section">
                    <i class="fa fa-play-circle mr-2"></i>
                    <?= $this->lang->line('implementation_started') ?>
                </h3>

                <div id="chartdiv23"></div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('implementationStart',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-check-circle text-darkgreen mr-2"></i>

                                <div>
                                    <h5>Started</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkgreen counter" data-count="<?= isset($implementationStart) ? $implementationStart[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-success progress-animate"
                            role="progressbar"
                            data-width="<?= pw($implementationStart[0]->project_count ?? 0, $implT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('implementationPendingWoIssued',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-hourglass-half text-darkred mr-2"></i>

                                <div>
                                    <h5>Not Started</h5>
                                    <small>(WO Issued)</small>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkred counter" data-count="<?= isset($implementationPendingWoIssued) ? $implementationPendingWoIssued[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-danger progress-animate"
                            role="progressbar"
                            data-width="<?= pw($implementationPendingWoIssued[0]->project_count ?? 0, $implT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('implementationPendingWoPending',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-spinner text-yellow mr-2"></i>

                                <div>
                                    <h5>Not Updated</h5>
                                    <small>(WO Issued)</small>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-yellow counter" data-count="<?= isset($implementationPendingWoPending) ? $implementationPendingWoPending[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-warning progress-animate"
                            role="progressbar"
                            data-width="<?= pw($implementationPendingWoPending[0]->project_count ?? 0, $implT) ?>">
                        </div>
                    </div>

                </div>

            </div>

        </div>

        <!-- CARD 3 -->
        <div class="col-lg-4 mb-4">
            <?php $nocAllT = $nocTotal[0]->project_count ?? 0;
            $nocProjT = ($sqlRequired[0]->project_count ?? 0) + ($nocNotRequired[0]->project_count ?? 0); ?>

            <div class="donut-card-wrap h-100">

                <h3 class="sub-heading-section">
                    <i class="fa fa-project-diagram mr-2"></i>
                    NOC’s & Dependency
                </h3>

                <div id="chartdiv24"></div>

                <!-- ITEM -->

                <div class="brder-bottom" onclick="departmentPopupList('sqlRequired',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-ban mr-2"></i>

                                <div>
                                    <h5>Projects (NOC Required)</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-red counter" data-count="<?= isset($sqlRequired) ? $sqlRequired[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-secondary progress-animate"
                            role="progressbar"
                            data-width="<?= pw($sqlRequired[0]->project_count ?? 0, $nocProjT) ?>">
                        </div>
                    </div>

                </div>

                <div class="brder-bottom" onclick="departmentPopupList('nocNotRequired',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-ban mr-2"></i>

                                <div>
                                    <h5>Projects (No NOC Required)</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-red counter" data-count="<?= isset($nocNotRequired) ? $nocNotRequired[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-secondary progress-animate"
                            role="progressbar"
                            data-width="<?= pw($nocNotRequired[0]->project_count ?? 0, $nocProjT) ?>">
                        </div>
                    </div>

                </div>

                <div class="brder-bottom" onclick="departmentPopupList('nocDistinct',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-network-wired mr-2"></i>

                                <div>
                                    <h5>Projects Where NOC Created</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-primary counter" data-count="<?= isset($nocDistinct) ? $nocDistinct[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-primary progress-animate"
                            role="progressbar"
                            data-width="<?= pw($nocDistinct[0]->project_count ?? 0, $nocProjT) ?>">
                        </div>
                    </div>

                </div>



                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('nocTotal',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-file-signature mr-2"></i>

                                <div>
                                    <h5>Total NOC Created</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-info counter" data-count="<?= isset($nocTotal) ? $nocTotal[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-info progress-animate"
                            role="progressbar"
                            data-width="<?= pw($nocTotal[0]->project_count ?? 0, $nocAllT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('nocCompleted',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-check-double mr-2"></i>

                                <div>
                                    <h5>Total NOC Completed</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkgreen counter" data-count="<?= isset($nocCompleted) ? $nocCompleted[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-success progress-animate"
                            role="progressbar"
                            data-width="<?= pw($nocCompleted[0]->project_count ?? 0, $nocAllT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('nocPending',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-clock mr-2"></i>

                                <div>
                                    <h5>Total NOC Pending</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkred counter" data-count="<?= isset($nocPending) ? $nocPending[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">
                        <div class="progress-bar bg-danger progress-animate"
                            role="progressbar"
                            data-width="<?= pw($nocPending[0]->project_count ?? 0, $nocAllT) ?>">
                        </div>
                    </div>

                </div>

                <!-- ITEM -->


            </div>

        </div>

    </div>
</div>

<div class="container-fluid" id="physical">
    <div class="physical-porogress-tab-wrap">
        <ul class="nav nav-pills" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="pills-home-tab" data-toggle="pill" data-target="#pills-home1" type="button" role="tab" aria-controls="pills-home" aria-selected="true">
                    Physical Progress Status of Projects (No. of Projects)
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pills-profile-tab" data-toggle="pill" data-target="#pills-profile2" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">
                    Delayed Physical Progress (No. of Projects)
                </button>
            </li>
        </ul>

        <div class="tab-content" id="pills-tabContent">

            <!-- TAB 1: PHYSICAL PROGRESS -->
            <div class="tab-pane fade show active" id="pills-home1" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">

                <div class="header-card-title btn-header-view document-file-card">
                    <h2><i class="fa fa-chart-bar mr-2"></i> PHYSICAL PROGRESS – PROJECTS WHERE CONTRACTOR ONBOARDED</h2>
                    <div class="btn-toolbar btn__view__more">
                        <button type="button" class="btn btn-primary viewAllBtn h-auto" id="viewMoreBtn">
                            View Details <i class="fas fa-arrow-right ml-1"></i>
                        </button>
                    </div>
                </div>

                <div class="donut-card-wrap graph-combine counter-section">
                    <div id="chartdiv10"></div>
                    <div class="progress-card">
                        <div class="progress-wrapper">
                            <div class="progress-box bg-dark-green" onclick="departmentPopupList('progress_100', this)" data-card_title="Project">
                                <h2 class="counter" data-count="<?= isset($progress100[0]->project_count) ? $progress100[0]->project_count : 0; ?>">0</h2>
                                <p>100%</p>
                            </div>
                            <div class="progress-box bg-green" onclick="departmentPopupList('progress_above_75', this)" data-card_title="Project">
                                <h2 class="counter" data-count="<?= isset($progress76to99[0]->project_count) ? $progress76to99[0]->project_count : 0; ?>">0</h2>
                                <p>76–99%</p>
                            </div>
                            <div class="progress-box bg-green-light" onclick="departmentPopupList('progress_51_75', this)" data-card_title="Project">
                                <h2 class="counter" data-count="<?= isset($progress51to75[0]->project_count) ? $progress51to75[0]->project_count : 0; ?>">0</h2>
                                <p>51–75%</p>
                            </div>
                            <div class="progress-box bg-yellow" onclick="departmentPopupList('progress_26_50', this)" data-card_title="Project">
                                <h2 class="counter" data-count="<?= isset($progress26to50[0]->project_count) ? $progress26to50[0]->project_count : 0; ?>">0</h2>
                                <p>26–50%</p>
                            </div>
                            <div class="progress-box bg-orange" onclick="departmentPopupList('progress_11_25', this)" data-card_title="Project">
                                <h2 class="counter" data-count="<?= isset($progress11to25[0]->project_count) ? $progress11to25[0]->project_count : 0; ?>">0</h2>
                                <p>11–25%</p>
                            </div>
                            <div class="progress-box bg-red-light" onclick="departmentPopupList('progress_1_10', this)" data-card_title="Project">
                                <h2 class="counter" data-count="<?= isset($progress1to10[0]->project_count) ? $progress1to10[0]->project_count : 0; ?>">0</h2>
                                <p>1–10%</p>
                            </div>

                            <div class="progress-box bg-red" onclick="departmentPopupList('no_progress', this)" data-card_title="Project">
                                <h2 class="counter" data-count="<?= isset($noProgress[0]->project_count) ? $noProgress[0]->project_count : 0; ?>">0</h2>
                                <p>No Progress</p>
                            </div>


                        </div>

                        <div class="legend-wrapper mt-3">
                            <div class="legend-item">
                                <span class="legend-color bg-dark-green"></span>
                                100%: <?= isset($progress100[0]->project_count) ? $progress100[0]->project_count : 0; ?>
                            </div>
                            <div class="legend-item">
                                <span class="legend-color bg-green"></span>
                                76–99%: <?= isset($progress76to99[0]->project_count) ? $progress76to99[0]->project_count : 0; ?>
                            </div>
                            <div class="legend-item">
                                <span class="legend-color bg-green-light"></span>
                                51–75%: <?= isset($progress51to75[0]->project_count) ? $progress51to75[0]->project_count : 0; ?>
                            </div>
                            <div class="legend-item">
                                <span class="legend-color bg-yellow"></span>
                                26–50%: <?= isset($progress26to50[0]->project_count) ? $progress26to50[0]->project_count : 0; ?>
                            </div>
                            <div class="legend-item">
                                <span class="legend-color bg-orange"></span>
                                11–25%: <?= isset($progress11to25[0]->project_count) ? $progress11to25[0]->project_count : 0; ?>
                            </div>
                            <div class="legend-item">
                                <span class="legend-color bg-red-light"></span>
                                1–10%: <?= isset($progress1to10[0]->project_count) ? $progress1to10[0]->project_count : 0; ?>
                            </div>
                            <div class="legend-item">
                                <span class="legend-color bg-red"></span>
                                No Progress: <?= isset($noProgress[0]->project_count) ? $noProgress[0]->project_count : 0; ?>
                            </div>






                        </div>
                    </div>
                </div>
                <div id="updateDepartmentWiseProgressDataa"></div>
            </div>

            <!-- TAB 2: DELAYED PHYSICAL PROGRESS -->
            <div class="tab-pane fade" id="pills-profile2" role="tabpanel" aria-labelledby="pills-profile-tab" tabindex="0">

                <div class="header-card-title btn-header-view document-file-card">
                    <h2><i class="fa fa-chart-bar mr-2"></i> PHYSICAL PROGRESS – PROJECTS WHERE CONTRACTOR ONBOARDED</h2>
                    <div class="btn-toolbar btn__view__more">
                        <button type="button" class="btn btn-primary viewAllBtn h-auto" id="viewMoreBtnDelay">
                            View Details <i class="fas fa-arrow-right ml-1"></i>
                        </button>
                    </div>
                </div>

                <div class="donut-card-wrap graph-combine counter-section">
                    <div id="chartdiv26"></div>
                    <div class="progress-card">
                        <div class="progress-wrapper">

                            <div class="progress-box bg-dark-green" onclick="departmentPopupList('no_difference', this)" data-card_title="Project">
                                <h2 class="counter" data-count="<?= isset($noDifference[0]->project_count) ? $noDifference[0]->project_count : 0; ?>">0</h2>
                                <p>On Track</p>
                            </div>

                            <div class="progress-box bg-green-light" onclick="departmentPopupList('diff_1_10', this)" data-card_title="Project">
                                <h2 class="counter" data-count="<?= isset($diff1to10[0]->project_count) ? $diff1to10[0]->project_count : 0; ?>">0</h2>
                                <p>1–10%</p>
                            </div>

                            <div class="progress-box bg-yellow" onclick="departmentPopupList('diff_11_25', this)" data-card_title="Project">
                                <h2 class="counter" data-count="<?= isset($diff11to25[0]->project_count) ? $diff11to25[0]->project_count : 0; ?>">0</h2>
                                <p>11–25%</p>
                            </div>

                            <div class="progress-box bg-orange" onclick="departmentPopupList('diff_26_50', this)" data-card_title="Project">
                                <h2 class="counter" data-count="<?= isset($diff26to50[0]->project_count) ? $diff26to50[0]->project_count : 0; ?>">0</h2>
                                <p>26–50%</p>
                            </div>

                            <div class="progress-box bg-red-light" onclick="departmentPopupList('diff_51_75', this)" data-card_title="Project">
                                <h2 class="counter" data-count="<?= isset($diff51to75[0]->project_count) ? $diff51to75[0]->project_count : 0; ?>">0</h2>
                                <p>51–75%</p>
                            </div>

                            <div class="progress-box bg-red" onclick="departmentPopupList('diff_76_100', this)" data-card_title="Project">
                                <h2 class="counter" data-count="<?= isset($diff76to100[0]->project_count) ? $diff76to100[0]->project_count : 0; ?>">0</h2>
                                <p>76–100%</p>
                            </div>

                        </div>

                        <div class="legend-wrapper mt-3">
                            <div class="legend-item">
                                <span class="legend-color bg-dark-green"></span>
                                On Track: <?= isset($noDifference[0]->project_count) ? $noDifference[0]->project_count : 0; ?>
                            </div>
                            <div class="legend-item">
                                <span class="legend-color bg-green-light"></span>
                                1–10%: <?= isset($diff1to10[0]->project_count) ? $diff1to10[0]->project_count : 0; ?>
                            </div>
                            <div class="legend-item">
                                <span class="legend-color bg-yellow"></span>
                                11–25%: <?= isset($diff11to25[0]->project_count) ? $diff11to25[0]->project_count : 0; ?>
                            </div>
                            <div class="legend-item">
                                <span class="legend-color bg-orange"></span>
                                26–50%: <?= isset($diff26to50[0]->project_count) ? $diff26to50[0]->project_count : 0; ?>
                            </div>
                            <div class="legend-item">
                                <span class="legend-color bg-red-light"></span>
                                51–75%: <?= isset($diff51to75[0]->project_count) ? $diff51to75[0]->project_count : 0; ?>
                            </div>
                            <div class="legend-item">
                                <span class="legend-color bg-red"></span>
                                76–100%: <?= isset($diff76to100[0]->project_count) ? $diff76to100[0]->project_count : 0; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="updateDepartmentWisedelayProgressDataa"></div>
            </div>

        </div>
    </div>
</div>






<div class="container-fluid content-section" id="miscellaneous">

    <h3 class="main-heading-section">
        <i class="fa fa-layer-group mr-2" aria-hidden="true"></i>
        Miscellaneous
    </h3>

    <div class="row counter-section">

        <!-- CARD 1 -->


        <!-- CARD 2 -->
        <div class="col-lg-3">

            <div class="donut-card-wrap">
                <?php $inspT = ($inspectionCover[0]->project_count ?? 0) + ($inspectionYetCover[0]->project_count ?? 0); ?>

                <h3 class="sub-heading-section">
                    <i class="fa fa-search-location mr-2"></i>
                    Inspections Status
                </h3>

                <div id="chartdiv15"></div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('inspectionCover',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-folder-plus mr-2"></i>

                                <div>
                                    <h5>Projects covered in Inspections</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkblue counter" data-count="<?= isset($inspectionCover[0]->project_count) ? $inspectionCover[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">

                        <div class="progress-bar bg-primary progress-animate"
                            role="progressbar"
                            data-width="<?= pw($inspectionCover[0]->project_count ?? 0, $inspT) ?>">
                        </div>

                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('inspectionYetCover',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-file-signature mr-2"></i>

                                <div>
                                    <h5>Projects yet to be convered</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-primary counter" data-count="<?= isset($inspectionYetCover[0]->project_count) ? $inspectionYetCover[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">

                        <div class="progress-bar bg-info progress-animate"
                            role="progressbar"
                            data-width="<?= pw($inspectionYetCover[0]->project_count ?? 0, $inspT) ?>">
                        </div>

                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('noPhysicalProgress',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-check-circle mr-2"></i>

                                <div>
                                    <h5>Project with no Physical Progress</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkgreen counter" data-count="<?= isset($noPhysicalProgress[0]->project_count) ? $noPhysicalProgress[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">

                        <div class="progress-bar bg-success progress-animate"
                            role="progressbar"
                            data-width="<?= pw($noPhysicalProgress[0]->project_count ?? 0, $T) ?>">
                        </div>

                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('inspectionCover',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-clock mr-2"></i>

                                <div>
                                    <h5>Total inspections </h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkred counter" data-count="<?= isset($Totalinspection[0]->project_count) ? $Totalinspection[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">

                        <div class="progress-bar bg-danger progress-animate"
                            role="progressbar"
                            data-width="<?= pw($Totalinspection[0]->project_count ?? 0, $inspT) ?>">
                        </div>

                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('ATRSubmitted',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-ban mr-2"></i>

                                <div>
                                    <h5>ATR Submitted</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-danger counter" data-count="<?= isset($ATRSubmitted[0]->project_count) ? $ATRSubmitted[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">

                        <div class="progress-bar bg-secondary progress-animate"
                            role="progressbar"
                            data-width="<?= pw($ATRSubmitted[0]->project_count ?? 0, $T) ?>">
                        </div>

                    </div>

                </div>
                <div class="brder-bottom" onclick="departmentPopupList('scnIssued',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-ban mr-2"></i>

                                <div>
                                    <h5>SCN issued</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-danger counter" data-count="<?= isset($scnIssued[0]->project_count) ? $scnIssued[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">

                        <div class="progress-bar bg-secondary progress-animate"
                            role="progressbar"
                            data-width="<?= pw($scnIssued[0]->project_count ?? 0, $T) ?>">
                        </div>

                    </div>

                </div>
                <div class="brder-bottom" onclick="departmentPopupList('scnClosed',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-ban mr-2"></i>

                                <div>
                                    <h5>SCN Closed</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-danger counter" data-count="<?= isset($scnClosed[0]->project_count) ? $scnClosed[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">

                        <div class="progress-bar bg-secondary progress-animate"
                            role="progressbar"
                            data-width="<?= pw($scnClosed[0]->project_count ?? 0, $T) ?>">
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- CARD 3 -->
        <div class="col-lg-3">

            <div class="donut-card-wrap">
                <?php $laT = ($laRequired[0]->project_count ?? 0) + ($laNotRequired[0]->project_count ?? 0) + ($laNotUpdated[0]->project_count ?? 0); ?>

                <h3 class="sub-heading-section">
                    <i class="fa fa-map-marked-alt mr-2"></i>
                    LA Status
                </h3>

                <div id="chartdiv16"></div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('laRequired',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-folder-plus mr-2"></i>

                                <div>
                                    <h5>Projects Where LA Required</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkblue counter" data-count="<?= isset($laRequired[0]->project_count) ? $laRequired[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">

                        <div class="progress-bar bg-primary progress-animate"
                            role="progressbar"
                            data-width="<?= pw($laRequired[0]->project_count ?? 0, $laT) ?>">
                        </div>

                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('laNotRequired',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-file-signature mr-2"></i>

                                <div>
                                    <h5>No LA Required</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-primary counter" data-count="<?= isset($laNotRequired[0]->project_count) ? $laNotRequired[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">

                        <div class="progress-bar bg-info progress-animate"
                            role="progressbar"
                            data-width="<?= pw($laNotRequired[0]->project_count ?? 0, $laT) ?>">
                        </div>

                    </div>

                </div>
                <div class="brder-bottom" onclick="departmentPopupList('laNotUpdated',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-file-signature mr-2"></i>

                                <div>
                                    <h5> LA Not Updated</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-primary counter" data-count="<?= isset($laNotUpdated[0]->project_count) ? $laNotUpdated[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">

                        <div class="progress-bar bg-info progress-animate"
                            role="progressbar"
                            data-width="<?= pw($laNotUpdated[0]->project_count ?? 0, $laT) ?>">
                        </div>

                    </div>

                </div>

                <?php
                // ── LA amounts for progress bar calculation ───────────────────────────────
                $laAcqAmt  = (float)($laAcquisitionAmount[0]->amount  ?? 0);
                $laCompAmt = (float)($laCompensationAmount[0]->amount ?? 0);
                $laTotalAmt = $laAcqAmt + $laCompAmt; // total LA spend
                ?>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('laAreaTotal',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-check-circle mr-2"></i>

                                <div>
                                    <h5>Area (In Acres)</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkgreen counter" data-count="<?= isset($laAreaTotal[0]->land_area) ? $laAreaTotal[0]->land_area : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">

                        <div class="progress-bar bg-success progress-animate"
                            role="progressbar"
                            data-width="100">
                        </div>

                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('laAcquisitionAmount',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-clock mr-2"></i>

                                <div>
                                    <h5>Acquisition Amount</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-danger">
                            ₹ <span class="counter" data-count="<?= (isset($laAcquisitionAmount[0]->amount) && $laAcquisitionAmount[0]->amount > 0) ? $laAcquisitionAmount[0]->amount : 0; ?>">0</span> Cr.
                        </h2>

                    </div>

                    <div class="progress progress-custom">

                        <div class="progress-bar bg-danger progress-animate"
                            role="progressbar"
                            data-width="<?= pw($laAcqAmt, $laTotalAmt) ?>">
                        </div>

                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('laCompensationAmount',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-ban mr-2"></i>

                                <div>
                                    <h5>Compensation Amount</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-danger">
                            ₹ <span class="counter" data-count="<?= (isset($laCompensationAmount[0]->amount) && $laCompensationAmount[0]->amount > 0) ? $laCompensationAmount[0]->amount : 0; ?>">0</span> Cr.
                        </h2>

                    </div>

                    <div class="progress progress-custom">

                        <div class="progress-bar bg-secondary progress-animate"
                            role="progressbar"
                            data-width="<?= pw($laCompAmt, $laTotalAmt) ?>">
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- CARD 4 -->
        <div class="col-lg-3">

            <div class="donut-card-wrap">
                <?php $ddT = ($distinctDesignDrawing[0]->project_count ?? 0) + ($noDesignDrawing[0]->project_count ?? 0); ?>

                <h3 class="sub-heading-section">
                    <i class="fa fa-drafting-compass mr-2"></i>
                    Design & Drawing
                </h3>

                <div id="chartdiv17"></div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('totalDesignDrawing',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-folder-plus mr-2"></i>

                                <div>
                                    <h5>Projects Where Design & Drawing Created</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkblue counter" data-count="<?= isset($distinctDesignDrawing[0]->project_count) ? $distinctDesignDrawing[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">

                        <div class="progress-bar bg-primary progress-animate"
                            role="progressbar"
                            data-width="<?= pw($distinctDesignDrawing[0]->project_count ?? 0, $ddT) ?>">
                        </div>

                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('noDesignDrawing',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-file-signature mr-2"></i>

                                <div>
                                    <h5>No Design & Drawing Created</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-primary counter" data-count="<?= isset($noDesignDrawing[0]->project_count) ? $noDesignDrawing[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">

                        <div class="progress-bar bg-info progress-animate"
                            role="progressbar"
                            data-width="<?= pw($noDesignDrawing[0]->project_count ?? 0, $ddT) ?>">
                        </div>

                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('totalDesignDrawing',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-check-circle mr-2"></i>

                                <div>
                                    <h5>Total </h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkgreen counter" data-count="<?= isset($totalDesignDrawing[0]->project_count) ? $totalDesignDrawing[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">

                        <div class="progress-bar bg-success progress-animate"
                            role="progressbar"
                            data-width="<?= pw($totalDesignDrawing[0]->project_count ?? 0, $totalDesignDrawing[0]->project_count ?? 0) ?>">
                        </div>

                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('approvedDesignDrawing',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-clock mr-2"></i>

                                <div>
                                    <h5>Approved</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkred counter" data-count="<?= isset($approvedDesignDrawing[0]->project_count) ? $approvedDesignDrawing[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">

                        <div class="progress-bar bg-danger progress-animate"
                            role="progressbar"
                            data-width="<?= pw($approvedDesignDrawing[0]->project_count ?? 0, $totalDesignDrawing[0]->project_count ?? 0) ?>">
                        </div>

                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('pendingDesignDrawing',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-ban mr-2"></i>

                                <div>
                                    <h5>Pending</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-danger counter" data-count="<?= isset($pendingDesignDrawing[0]->project_count) ? $pendingDesignDrawing[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">

                        <div class="progress-bar bg-secondary progress-animate"
                            role="progressbar"
                            data-width="<?= pw($pendingDesignDrawing[0]->project_count ?? 0, $totalDesignDrawing[0]->project_count ?? 0) ?>">
                        </div>

                    </div>

                </div>

            </div>

        </div>
        <div class="col-lg-3">

            <div class="donut-card-wrap">
                <?php $kmlT = ($kmlProjectsCreated[0]->project_count ?? 0) + ($kmlNotUpdated[0]->project_count ?? 0); ?>

                <h3 class="sub-heading-section">
                    <i class="fa fa-drafting-compass mr-2"></i>
                    KML Upload
                </h3>

                <div id="chartdiv27"></div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('kmlProjectsCreated',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-folder-plus mr-2"></i>

                                <div>
                                    <h5>Projects Where KML Uploaded</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkblue counter" data-count="<?= isset($kmlProjectsCreated[0]->project_count) ? $kmlProjectsCreated[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">

                        <div class="progress-bar bg-primary progress-animate"
                            role="progressbar"
                            data-width="<?= pw($kmlProjectsCreated[0]->project_count ?? 0, $kmlT) ?>">
                        </div>

                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('kmlNotUpdated',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-check-circle mr-2"></i>

                                <div>
                                    <h5>KML Not Updated</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkgreen counter" data-count="<?= isset($kmlNotUpdated[0]->project_count) ? $kmlNotUpdated[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">

                        <div class="progress-bar bg-success progress-animate"
                            role="progressbar"
                            data-width="<?= pw($kmlNotUpdated[0]->project_count ?? 0, $kmlT) ?>">
                        </div>

                    </div>

                </div>

                <!-- ITEM -->
                <div class="brder-bottom" onclick="departmentPopupList('kmlTotalCreated',this)" data-card_title="Project">

                    <div class="approval-item">

                        <div class="approval-left">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-clock mr-2"></i>

                                <div>
                                    <h5>Total KLM Uploaded</h5>
                                </div>

                            </div>

                        </div>

                        <h2 class="text-darkred counter" data-count="<?= isset($kmlTotalCreated[0]->project_count) ? $kmlTotalCreated[0]->project_count : 0; ?>">0</h2>

                    </div>

                    <div class="progress progress-custom">

                        <div class="progress-bar bg-danger progress-animate"
                            role="progressbar"
                            data-width="<?= pw($kmlTotalCreated[0]->project_count ?? 0, $kmlT) ?>">
                        </div>

                    </div>

                </div>


            </div>

        </div>

    </div>

</div>

<script>
    function calculateWidth(total_no, current_no) {
        if (total_no === 0) return 0;
        return ((current_no / total_no) * 100).toFixed(2);
    }

    function loadChart1() {
        var root = am5.Root.new("chartdiv1");
        var textColor = applyThemeToChart(root);
        root._logo.dispose();
        root.setThemes([am5themes_Animated.new(root)]);
        var chart = root.container.children.push(am5percent.PieChart.new(root, {
            endAngle: 270,
            innerRadius: am5.percent(60),
            layout: root.verticalLayout
        }));
        var series = chart.series.push(am5percent.PieSeries.new(root, {
            valueField: "value",
            categoryField: "category",
            endAngle: 270
        }));
        series.labels.template.set("forceHidden", true);
        series.ticks.template.set("forceHidden", true);
        series.set("colors", am5.ColorSet.new(root, {
            colors: [am5.color(0x16a34a), am5.color(0xeab308), am5.color(0xdc2626)]
        }));
        series.slices.template.setAll({
            strokeWidth: 2,
            stroke: am5.color(0xffffff)
        });


        series.data.setAll([{
            category: "Critical",
            value: "<?= isset($ProjectCriticalYes) ? $ProjectCriticalYes->project_count : 0; ?>"
        }, {
            category: "Not Critical",
            value: "<?= isset($ProjectCriticalNo) ? $ProjectCriticalNo->project_count : 0; ?>"
        }]); /* LEGEND */
        var legend = chart.children.push(am5.Legend.new(root, {
            centerX: am5.percent(50),
            x: am5.percent(50),
            marginTop: 10,
            marginBottom: 10
        }));
        legend.markerRectangles.template.adapters.add("fillGradient", function() {
            return undefined;
        });
        legend.data.setAll(series.dataItems);
        chartElements.push({
            legend: legend
        });
        series.appear(1000, 100);
        chart.appear(1000, 100);


    }




    function loadChart2() {

        var root = am5.Root.new("chartdiv2");
        var textColor = applyThemeToChart(root);
        root._logo.dispose();
        root.setThemes([am5themes_Animated.new(root)]);

        // DATA - built dynamically from $agencyWise (auto-updates when a new agency is added),
        // plus the two special buckets that aren't per-agency.
        var data = [
            <?php
            // Special buckets first (not part of agencyWise)
            $specialBuckets = [
                [
                    'label' => 'Department Fund',
                    'row'   => isset($department[0]) ? $department[0] : null,
                    'type'  => 'Department',
                ],
                [
                    'label' => 'No Agency Mapped',
                    'row'   => isset($noAgency[0]) ? $noAgency[0] : null,
                    'type'  => 'No_agency_mapped',
                ],
            ];

            $rows = [];
            foreach ($specialBuckets as $bucket) {
                $amount = (isset($bucket['row']->amount) && $bucket['row']->amount > 0)
                    ? convertToReadableFormatData($bucket['row']->amount) : '0';
                $count  = isset($bucket['row']->project_count) ? (int)$bucket['row']->project_count : 0;
                $rows[] = [
                    'year'    => $bucket['label'] . " \n ₹ " . $amount,
                    'project' => $count,
                    'type'    => $bucket['type'],
                ];
            }

            // Dynamic agencies - one entry per row returned by getFundDistribution()
            if (!empty($agencyWise)) {
                foreach ($agencyWise as $agency) {
                    $amount = ($agency->amount > 0) ? convertToReadableFormatData($agency->amount) : '0';
                    $rows[] = [
                        'year'    => $agency->agency_name . " \n ₹ " . $amount,
                        'project' => (int)$agency->project_count,
                        // "agency_<id>" lets the controller identify this dynamically -
                        // see note below on handling this in _getProjectTypeFilter / list endpoints.
                        'type'    => 'agency_' . $agency->agency_id,
                    ];
                }
            }

            $jsRows = [];
            foreach ($rows as $r) {
                $jsRows[] = [
                    'year'             => $r['year'],
                    'project'          => $r['project'],
                    'type'             => $r['type'],
                    'pictureSettings'  => ['src' => base_url('new_assets/images/finance.png')],
                ];
            }

            echo substr(json_encode($jsRows), 1, -1); // strip outer [ ] since we're inside data = [ ... ]
            ?>
        ];

        var chart = root.container.children.push(
            am5xy.XYChart.new(root, {
                panX: false,
                panY: false,
                paddingLeft: 0,
                paddingRight: 50,
                wheelX: "none",
                wheelY: "none",
                layout: root.verticalLayout
            })
        );

        chart.set("maskContent", false);

        var yRenderer = am5xy.AxisRendererY.new(root, {
            minorGridEnabled: false
        });
        yRenderer.grid.template.set("visible", false);

        var yAxis = chart.yAxes.push(
            am5xy.CategoryAxis.new(root, {
                categoryField: "year",
                renderer: yRenderer
            })
        );
        yAxis.data.setAll(data);

        var xRenderer = am5xy.AxisRendererX.new(root, {
            minGridDistance: 60
        });

        var xAxis = chart.xAxes.push(
            am5xy.ValueAxis.new(root, {
                min: 0,
                renderer: xRenderer
            })
        );

        var series = chart.series.push(
            am5xy.ColumnSeries.new(root, {
                name: "Projects",
                xAxis: xAxis,
                yAxis: yAxis,
                valueXField: "project",
                categoryYField: "year",
                sequencedInterpolation: true,
                calculateAggregates: true,
                maskBullets: false,
                tooltip: am5.Tooltip.new(root, {
                    pointerOrientation: "horizontal",
                    labelText: "{categoryY}: {valueX}"
                })
            })
        );

        series.columns.template.setAll({
            height: 40,
            fill: am5.color(0x2a5298),
            strokeOpacity: 0,
            cornerRadiusTR: 20,
            cornerRadiusBR: 20,
            cornerRadiusTL: 0,
            cornerRadiusBL: 0,
            shadowOpacity: 0.08,
            shadowOffsetX: 2,
            shadowOffsetY: 2,
            cursorOverStyle: "pointer"
        });

        series.columns.template.states.create("hover", {
            fill: am5.color(0x1e3c72),
            scale: 1.02
        });

        series.columns.template.events.on("click", function(ev) {
            var dataItem = ev.target.dataItem;
            if (dataItem && dataItem.dataContext) {
                var type = dataItem.dataContext.type;
                var cardTitle = dataItem.dataContext.year.split('\n')[0].trim();

                currentPopupParams.type = type;
                currentPopupParams.card_title = cardTitle;
                currentPopupParams.selected_view = 'department';
                $('#viewToggle').prop('checked', false);

                departmentPopupList(type, null);
            }
        });

        series.bullets.push(function() {
            return am5.Bullet.new(root, {
                locationX: 1,
                sprite: am5.Label.new(root, {
                    text: "{valueX}",
                    populateText: true,
                    fill: am5.color(0x000000),
                    fontSize: 13,
                    fontWeight: "600",
                    centerY: am5.p50,
                    dx: 10
                })
            });
        });

        series.bullets.push(function(root, series, dataItem) {
            var bulletContainer = am5.Container.new(root, {});

            var circle = bulletContainer.children.push(
                am5.Circle.new(root, {
                    radius: 10,
                    fill: am5.color(0xffffff),
                    stroke: am5.color(0x2a5298),
                    strokeWidth: 2
                })
            );

            var maskCircle = bulletContainer.children.push(
                am5.Circle.new(root, {
                    radius: 16
                })
            );

            var imageContainer = bulletContainer.children.push(
                am5.Container.new(root, {
                    mask: maskCircle
                })
            );

            imageContainer.children.push(
                am5.Picture.new(root, {
                    width: 20,
                    height: 20,
                    centerX: am5.p50,
                    centerY: am5.p50,
                    src: dataItem.dataContext.pictureSettings.src
                })
            );

            return am5.Bullet.new(root, {
                locationX: 5,
                sprite: bulletContainer
            });
        });

        var currentlyHovered;

        series.columns.template.events.on("pointerover", function(e) {
            handleHover(e.target.dataItem);
        });

        series.columns.template.events.on("pointerout", function() {
            handleOut();
        });

        function handleHover(dataItem) {
            if (dataItem && currentlyHovered != dataItem) {
                handleOut();
                currentlyHovered = dataItem;
                var bullet = dataItem.bullets[1];
                bullet.animate({
                    key: "locationX",
                    to: 1,
                    duration: 600,
                    easing: am5.ease.out(am5.ease.cubic)
                });
            }
        }

        function handleOut() {
            if (currentlyHovered) {
                var bullet = currentlyHovered.bullets[1];
                bullet.animate({
                    key: "locationX",
                    to: 0,
                    duration: 600,
                    easing: am5.ease.out(am5.ease.cubic)
                });
            }
        }

        series.data.setAll(data);

        var legend = chart.children.push(
            am5.Legend.new(root, {
                centerX: am5.p50,
                x: am5.p50,
                marginTop: 15
            })
        );
        legend.data.setAll(chart.series.values);

        var cursor = chart.set("cursor", am5xy.XYCursor.new(root, {}));
        cursor.lineX.set("visible", false);
        cursor.lineY.set("visible", false);

        cursor.events.on("cursormoved", function() {
            var dataItem = series.get("tooltip").dataItem;
            if (dataItem) {
                handleHover(dataItem);
            } else {
                handleOut();
            }
        });

        series.appear(1000);
        chart.appear(1000, 100);
    }


    function loadChart3() {

        var root = am5.Root.new("chartdiv3");
        var textColor = applyThemeToChart(root);
        root._logo.dispose();
        root.setThemes([am5themes_Animated.new(root)]);

        var chart = root.container.children.push(
            am5xy.XYChart.new(root, {
                panX: false,
                panY: false,
                wheelX: "panX",
                wheelY: "zoomX",
                paddingLeft: 40,
                paddingTop: 20,
                layout: root.verticalLayout
            })
        );

        var legend = chart.children.push(
            am5.Legend.new(root, {
                centerX: am5.p50,
                x: am5.p50,
                marginTop: 10
            })
        );

        var data = [{
                year: "<?= $this->lang->line('simhasth_committee_approval') ?>",
                completed: <?= isset($dcCompleted) ? $dcCompleted[0]->project_count : 0; ?>,
                pending: <?= isset($dcPending) ? $dcPending[0]->project_count : 0; ?>,
                notrequired: <?= isset($dcNotRequired) ? $dcNotRequired[0]->project_count : 0; ?>,
                notupdated: <?= isset($dcNotUpdated) ? $dcNotUpdated[0]->project_count : 0; ?>
            },
            {
                year: "<?= $this->lang->line('cs_committee_approval') ?>",
                completed: <?= isset($csCompleted) ? $csCompleted[0]->project_count : 0; ?>,
                pending: <?= isset($csPending) ? $csPending[0]->project_count : 0; ?>,
                notrequired: <?= isset($csNotRequired) ? $csNotRequired[0]->project_count : 0; ?>,
                notupdated: <?= isset($csNotUpdated) ? $csNotUpdated[0]->project_count : 0; ?>
            },
            {
                year: "<?= $this->lang->line('mantri_parishad_approval') ?>",
                completed: <?= isset($mantriCompleted) ? $mantriCompleted[0]->project_count : 0; ?>,
                pending: <?= isset($mantriPending) ? $mantriPending[0]->project_count : 0; ?>,
                notrequired: <?= isset($mantriNotRequired) ? $mantriNotRequired[0]->project_count : 0; ?>,
                notupdated: <?= isset($mantriNotUpdated) ? $mantriNotUpdated[0]->project_count : 0; ?>
            },
            {
                year: "<?= $this->lang->line('sfc_efc_psc_approvals') ?>",
                completed: <?= isset($sfcCompleted) ? $sfcCompleted[0]->project_count : 0; ?>,
                pending: <?= isset($sfcPending) ? $sfcPending[0]->project_count : 0; ?>,
                notrequired: <?= isset($sfcNotRequired) ? $sfcNotRequired[0]->project_count : 0; ?>,
                notupdated: <?= isset($sfcNotUpdated) ? $sfcNotUpdated[0]->project_count : 0; ?>
            }
        ];

        // MAP year + fieldName to _getProjectTypeFilter key
        var filterKeyMap = {
            "<?= $this->lang->line('simhasth_committee_approval') ?>": {
                completed: "dcCompleted",
                pending: "dcPending",
                notrequired: "dcNotRequired",
                notupdated: "dcNotUpdated"
            },
            "<?= $this->lang->line('cs_committee_approval') ?>": {
                completed: "csCompleted",
                pending: "csPending",
                notrequired: "csNotRequired",
                notupdated: "csNotUpdated"
            },
            "<?= $this->lang->line('mantri_parishad_approval') ?>": {
                completed: "mantriCompleted",
                pending: "mantriPending",
                notrequired: "mantriNotRequired",
                notupdated: "mantriNotUpdated"
            },
            "<?= $this->lang->line('sfc_efc_psc_approvals') ?>": {
                completed: "sfcCompleted",
                pending: "sfcPending",
                notrequired: "sfcNotRequired",
                notupdated: "sfcNotUpdated"
            }
        };

        var xRenderer = am5xy.AxisRendererX.new(root, {
            cellStartLocation: 0.15,
            cellEndLocation: 0.85
        });

        var xAxis = chart.xAxes.push(
            am5xy.CategoryAxis.new(root, {
                categoryField: "year",
                renderer: xRenderer
            })
        );
        xAxis.data.setAll(data);

        var yAxis = chart.yAxes.push(
            am5xy.ValueAxis.new(root, {
                extraMax: 0.1,
                renderer: am5xy.AxisRendererY.new(root, {
                    strokeOpacity: 0.1
                })
            })
        );

        function makeSeries(name, fieldName, color) {

            var series = chart.series.push(
                am5xy.ColumnSeries.new(root, {
                    name: name,
                    xAxis: xAxis,
                    yAxis: yAxis,
                    valueYField: fieldName,
                    categoryXField: "year",
                    sequencedInterpolation: true,
                    tooltip: am5.Tooltip.new(root, {
                        labelText: "{name}\n{categoryX}: {valueY}"
                    })
                })
            );

            series.columns.template.setAll({
                width: am5.percent(85),
                fill: am5.color(color),
                stroke: am5.color(color),
                strokeOpacity: 0,
                cornerRadiusTL: 8,
                cornerRadiusTR: 8,
                shadowOpacity: 0.08,
                shadowOffsetX: 2,
                shadowOffsetY: 2,
                cursorOverStyle: "pointer"
            });

            series.columns.template.states.create("hover", {
                scale: 1.03
            });

            // CLICK EVENT - maps bar to correct filter key
            series.columns.template.events.on("click", function(ev) {
                var dataItem = ev.target.dataItem;
                if (dataItem && dataItem.dataContext) {
                    var year = dataItem.dataContext.year;
                    var filterKey = filterKeyMap[year] ? filterKeyMap[year][fieldName] : null;

                    if (filterKey) {
                        currentPopupParams.type = filterKey;
                        currentPopupParams.card_title = year + ' - ' + name;
                        currentPopupParams.selected_view = 'department';
                        $('#viewToggle').prop('checked', false);
                        departmentPopupList(filterKey, null);
                    }
                }
            });

            series.bullets.push(function() {
                return am5.Bullet.new(root, {
                    locationY: 0.5,
                    sprite: am5.Label.new(root, {
                        text: "{valueY}",
                        populateText: true,
                        fill: am5.color(0xffffff),
                        centerX: am5.p50,
                        centerY: am5.p50,
                        fontSize: 11,
                        fontWeight: "500"
                    })
                });
            });

            series.data.setAll(data);
            series.appear(1000);
            legend.data.push(series);
        }

        makeSeries("Completed", "completed", 0x166534);
        makeSeries("Pending", "pending", 0x991b1b);
        makeSeries("Not Required", "notrequired", 0x9ca3af);
        makeSeries("Not Updated", "notupdated", 0xeab308);

        var cursor = chart.set("cursor", am5xy.XYCursor.new(root, {
            behavior: "none"
        }));
        cursor.lineY.set("forceHidden", true);
        cursor.lineX.set("forceHidden", true);

        chart.appear(1000, 100);
    }


    //  function loadChart3() {

    //      // ROOT
    //      var root = am5.Root.new("chartdiv3");
    //      var textColor = applyThemeToChart(root);

    //      // REMOVE LOGO
    //      root._logo.dispose();

    //      // THEME
    //      root.setThemes([
    //          am5themes_Animated.new(root)
    //      ]);

    //      // CHART
    //      var chart = root.container.children.push(
    //          am5xy.XYChart.new(root, {
    //              panX: false,
    //              panY: false,
    //              wheelX: "panX",
    //              wheelY: "zoomX",
    //              paddingLeft: 40,
    //              paddingTop: 20,
    //              layout: root.verticalLayout
    //          })
    //      );

    //      // LEGEND
    //      var legend = chart.children.push(
    //          am5.Legend.new(root, {
    //              centerX: am5.p50,
    //              x: am5.p50,
    //              marginTop: 10
    //          })
    //      );

    //      // DATA
    //      var data = [{
    //              year: "<?= $this->lang->line('simhasth_committee_approval') ?>",
    //              completed: <?= isset($dcCompleted) ? $dcCompleted[0]->project_count : 0; ?>,
    //              pending: <?= isset($dcPending)   ? $dcPending[0]->project_count   : 0; ?>,
    //              notrequired: <?= isset($dcNotRequired) ? $dcNotRequired[0]->project_count : 0; ?>,
    //              notupdated: <?= isset($dcNotUpdated)  ? $dcNotUpdated[0]->project_count  : 0; ?>
    //          },
    //          {
    //              year: "<?= $this->lang->line('cs_committee_approval') ?>",
    //              completed: <?= isset($csCompleted) ? $csCompleted[0]->project_count : 0; ?>,
    //              pending: <?= isset($csPending)   ? $csPending[0]->project_count   : 0; ?>,
    //              notrequired: <?= isset($csNotRequired) ? $csNotRequired[0]->project_count : 0; ?>,
    //              notupdated: <?= isset($csNotUpdated)  ? $csNotUpdated[0]->project_count  : 0; ?>
    //          },
    //          {
    //              year: "<?= $this->lang->line('mantri_parishad_approval') ?>",
    //              completed: <?= isset($mantriCompleted) ? $mantriCompleted[0]->project_count : 0; ?>,
    //              pending: <?= isset($mantriPending)   ? $mantriPending[0]->project_count   : 0; ?>,
    //              notrequired: <?= isset($mantriNotRequired) ? $mantriNotRequired[0]->project_count : 0; ?>,
    //              notupdated: <?= isset($mantriNotUpdated)  ? $mantriNotUpdated[0]->project_count  : 0; ?>
    //          },
    //          {
    //              year: "<?= $this->lang->line('sfc_efc_psc_approvals') ?>",
    //              completed: <?= isset($sfcCompleted) ? $sfcCompleted[0]->project_count : 0; ?>,
    //              pending: <?= isset($sfcPending)   ? $sfcPending[0]->project_count   : 0; ?>,
    //              notrequired: <?= isset($sfcNotRequired) ? $sfcNotRequired[0]->project_count : 0; ?>,
    //              notupdated: <?= isset($sfcNotUpdated)  ? $sfcNotUpdated[0]->project_count  : 0; ?>
    //          }
    //      ];

    //      // X AXIS
    //      var xRenderer = am5xy.AxisRendererX.new(root, {
    //          cellStartLocation: 0.15,
    //          cellEndLocation: 0.85
    //      });

    //      var xAxis = chart.xAxes.push(
    //          am5xy.CategoryAxis.new(root, {
    //              categoryField: "year",
    //              renderer: xRenderer
    //          })
    //      );

    //      xAxis.data.setAll(data);

    //      // Y AXIS
    //      var yAxis = chart.yAxes.push(
    //          am5xy.ValueAxis.new(root, {
    //              extraMax: 0.1,
    //              renderer: am5xy.AxisRendererY.new(root, {
    //                  strokeOpacity: 0.1
    //              })
    //          })
    //      );

    //      // SERIES FUNCTION
    //      function makeSeries(name, fieldName, color) {

    //          var series = chart.series.push(
    //              am5xy.ColumnSeries.new(root, {
    //                  name: name,
    //                  xAxis: xAxis,
    //                  yAxis: yAxis,
    //                  valueYField: fieldName,
    //                  categoryXField: "year",
    //                  sequencedInterpolation: true,
    //                  tooltip: am5.Tooltip.new(root, {
    //                      labelText: "{name}\n{categoryX}: {valueY}"
    //                  })
    //              })
    //          );

    //          // BAR STYLE
    //          series.columns.template.setAll({
    //              width: am5.percent(85),
    //              fill: am5.color(color),
    //              stroke: am5.color(color),
    //              strokeOpacity: 0,
    //              cornerRadiusTL: 8,
    //              cornerRadiusTR: 8,
    //              shadowOpacity: 0.08,
    //              shadowOffsetX: 2,
    //              shadowOffsetY: 2
    //          });

    //          // HOVER EFFECT
    //          series.columns.template.states.create("hover", {
    //              scale: 1.03
    //          });

    //          // VALUE LABELS
    //          series.bullets.push(function() {
    //              return am5.Bullet.new(root, {
    //                  locationY: 0.5,
    //                  sprite: am5.Label.new(root, {
    //                      text: "{valueY}",
    //                      populateText: true,
    //                      fill: am5.color(0xffffff),
    //                      centerX: am5.p50,
    //                      centerY: am5.p50,
    //                      fontSize: 11,
    //                      fontWeight: "500"
    //                  })
    //              });
    //          });

    //          // DATA
    //          series.data.setAll(data);

    //          // ANIMATION
    //          series.appear(1000);

    //          // LEGEND
    //          legend.data.push(series);
    //      }

    //      // SERIES
    //      makeSeries("Completed", "completed", 0x166534);
    //      makeSeries("Pending", "pending", 0x991b1b);
    //      makeSeries("Not Required", "notrequired", 0x9ca3af);
    //      makeSeries("Not Updated", "notupdated", 0xeab308);

    //      // CURSOR
    //      var cursor = chart.set(
    //          "cursor",
    //          am5xy.XYCursor.new(root, {
    //              behavior: "none"
    //          })
    //      );

    //      cursor.lineY.set("forceHidden", true);
    //      cursor.lineX.set("forceHidden", true);

    //      // CHART ANIMATION
    //      chart.appear(1000, 100);
    //  }

    function loadChart4() {

        // Create Root
        var root = am5.Root.new("chartdiv4");

        var textColor = applyThemeToChart(root);

        // Remove amCharts Logo
        root._logo.dispose();

        // Theme
        root.setThemes([
            am5themes_Animated.new(root)
        ]);

        // Create Chart
        var chart = root.container.children.push(
            am5percent.PieChart.new(root, {
                endAngle: 270,
                innerRadius: am5.percent(30),
                layout: root.verticalLayout
            })
        );

        // Create Series
        var series = chart.series.push(
            am5percent.PieSeries.new(root, {
                valueField: "value",
                categoryField: "category",
                endAngle: 270
            })
        );

        // Hide Labels & Ticks
        //   series.labels.template.set("forceHidden", true);
        //   series.ticks.template.set("forceHidden", true);

        var series = chart.series.push(
            am5percent.PieSeries.new(root, {

                valueField: "value",
                categoryField: "category",

                endAngle: 270,

                alignLabels: false

            })
        );

        series.labels.template.setAll({

            forceHidden: false,

            text: "{valuePercentTotal.formatNumber('0.0')}%",

            inside: false,

            radius: 5,

            fill: textColor,

            fontSize: 12,

            fontWeight: "600"

        });

        // HIDE TICKS
        series.ticks.template.setAll({
            forceHidden: true
        });

        // HIDE TICKS
        series.ticks.template.set("forceHidden", true);

        // Custom Colors
        series.set("colors", am5.ColorSet.new(root, {
            colors: [
                am5.color(0x166534), // Completed
                am5.color(0x991b1b), // Pending
                am5.color(0x9ca3af), // Not Required
                am5.color(0xeab308) // Not Updated
            ]
        }));

        // Slice Styling
        series.slices.template.setAll({
            strokeWidth: 4,
            stroke: am5.color(0xffffff),

            shadowOpacity: 0.08,
            shadowOffsetX: 2,
            shadowOffsetY: 2,
            shadowColor: am5.color(0x000000)
        });

        // Hover Effect
        series.slices.template.states.create("hover", {
            scale: 1.03,
            shadowOpacity: 0.2
        });

        // Animation State
        series.states.create("hidden", {
            endAngle: -90
        });

        // Data
        series.data.setAll([{
                category: "Completed",
                value: <?= isset($dcCompleted) ? $dcCompleted[0]->project_count : 0; ?>
            },
            {
                category: "Pending",
                value: <?= isset($dcPending)   ? $dcPending[0]->project_count   : 0; ?>
            },
            {
                category: "Not Required",
                value: <?= isset($dcNotRequired) ? $dcNotRequired[0]->project_count : 0; ?>
            },
            {
                category: "Not Updated",
                value: <?= isset($dcNotUpdated)  ? $dcNotUpdated[0]->project_count  : 0; ?>
            }
        ]);

        // Animation
        series.appear(1000, 100);
        chart.appear(1000, 100);

    }

    function loadChart5() {

        // Create Root
        var root = am5.Root.new("chartdiv5");

        var textColor = applyThemeToChart(root);

        // Remove amCharts Logo
        root._logo.dispose();

        // Theme
        root.setThemes([
            am5themes_Animated.new(root)
        ]);

        // Create Chart
        var chart = root.container.children.push(
            am5percent.PieChart.new(root, {
                endAngle: 270,
                innerRadius: am5.percent(30),
                layout: root.verticalLayout
            })
        );

        // Create Series
        var series = chart.series.push(
            am5percent.PieSeries.new(root, {
                valueField: "value",
                categoryField: "category",
                endAngle: 270
            })
        );

        // Hide Labels & Ticks
        //   series.labels.template.set("forceHidden", true);
        //   series.ticks.template.set("forceHidden", true);

        var series = chart.series.push(
            am5percent.PieSeries.new(root, {

                valueField: "value",
                categoryField: "category",

                endAngle: 270,

                alignLabels: false

            })
        );

        series.labels.template.setAll({

            forceHidden: false,

            text: "{valuePercentTotal.formatNumber('0.0')}%",

            inside: false,

            radius: 5,

            fill: textColor,

            fontSize: 12,

            fontWeight: "600"

        });

        // HIDE TICKS
        series.ticks.template.setAll({
            forceHidden: true
        });

        // HIDE TICKS
        series.ticks.template.set("forceHidden", true);

        // Custom Colors
        series.set("colors", am5.ColorSet.new(root, {
            colors: [
                am5.color(0x166534), // Completed
                am5.color(0x991b1b), // Pending
                am5.color(0x9ca3af), // Not Required
                am5.color(0xeab308) // Not Updated
            ]
        }));

        // Slice Styling
        series.slices.template.setAll({
            strokeWidth: 4,
            stroke: am5.color(0xffffff),

            shadowOpacity: 0.08,
            shadowOffsetX: 2,
            shadowOffsetY: 2,
            shadowColor: am5.color(0x000000)
        });

        // Hover Effect
        series.slices.template.states.create("hover", {
            scale: 1.03,
            shadowOpacity: 0.2
        });

        // Animation State
        series.states.create("hidden", {
            endAngle: -90
        });

        // Data
        series.data.setAll([{
                category: "Completed",
                value: <?= isset($csCompleted) ? $csCompleted[0]->project_count : 0; ?>
            },
            {
                category: "Pending",
                value: <?= isset($csPending)   ? $csPending[0]->project_count   : 0; ?>
            },
            {
                category: "Not Required",
                value: <?= isset($csNotRequired) ? $csNotRequired[0]->project_count : 0; ?>
            },
            {
                category: "Not Updated",
                value: <?= isset($csNotUpdated)  ? $csNotUpdated[0]->project_count  : 0; ?>
            }
        ]);

        // Animation
        series.appear(1000, 100);
        chart.appear(1000, 100);

    }

    function loadChart6() {

        // Create Root
        var root = am5.Root.new("chartdiv6");

        var textColor = applyThemeToChart(root);

        // Remove amCharts Logo
        root._logo.dispose();

        // Theme
        root.setThemes([
            am5themes_Animated.new(root)
        ]);

        // Create Chart
        var chart = root.container.children.push(
            am5percent.PieChart.new(root, {
                endAngle: 270,
                innerRadius: am5.percent(30),
                layout: root.verticalLayout
            })
        );

        // Create Series
        var series = chart.series.push(
            am5percent.PieSeries.new(root, {
                valueField: "value",
                categoryField: "category",
                endAngle: 270
            })
        );

        // Hide Labels & Ticks
        //   series.labels.template.set("forceHidden", true);
        //   series.ticks.template.set("forceHidden", true);

        var series = chart.series.push(
            am5percent.PieSeries.new(root, {

                valueField: "value",
                categoryField: "category",

                endAngle: 270,

                alignLabels: false

            })
        );

        series.labels.template.setAll({

            forceHidden: false,

            text: "{valuePercentTotal.formatNumber('0.0')}%",

            inside: false,

            radius: 5,

            fill: textColor,

            fontSize: 12,

            fontWeight: "600"

        });

        // HIDE TICKS
        series.ticks.template.setAll({
            forceHidden: true
        });

        // HIDE TICKS
        series.ticks.template.set("forceHidden", true);

        // Custom Colors
        series.set("colors", am5.ColorSet.new(root, {
            colors: [
                am5.color(0x166534), // Completed
                am5.color(0x991b1b), // Pending
                am5.color(0x9ca3af), // Not Required
                am5.color(0xeab308) // Not Updated
            ]
        }));

        // Slice Styling
        series.slices.template.setAll({
            strokeWidth: 4,
            stroke: am5.color(0xffffff),

            shadowOpacity: 0.08,
            shadowOffsetX: 2,
            shadowOffsetY: 2,
            shadowColor: am5.color(0x000000)
        });

        // Hover Effect
        series.slices.template.states.create("hover", {
            scale: 1.03,
            shadowOpacity: 0.2
        });

        // Animation State
        series.states.create("hidden", {
            endAngle: -90
        });

        // Data
        series.data.setAll([{
                category: "Completed",
                value: <?= isset($mantriCompleted) ? $mantriCompleted[0]->project_count : 0; ?>
            },
            {
                category: "Pending",
                value: <?= isset($mantriPending)   ? $mantriPending[0]->project_count   : 0; ?>
            },
            {
                category: "Not Required",
                value: <?= isset($mantriNotRequired) ? $mantriNotRequired[0]->project_count : 0; ?>
            },
            {
                category: "Not Updated",
                value: <?= isset($mantriNotUpdated)  ? $mantriNotUpdated[0]->project_count  : 0; ?>
            }
        ]);

        // Animation
        series.appear(1000, 100);
        chart.appear(1000, 100);

    }

    function loadChart7() {

        // Create Root
        var root = am5.Root.new("chartdiv7");

        var textColor = applyThemeToChart(root);

        // Remove amCharts Logo
        root._logo.dispose();

        // Theme
        root.setThemes([
            am5themes_Animated.new(root)
        ]);

        // Create Chart
        var chart = root.container.children.push(
            am5percent.PieChart.new(root, {
                endAngle: 270,
                innerRadius: am5.percent(30),
                layout: root.verticalLayout
            })
        );

        // Create Series
        var series = chart.series.push(
            am5percent.PieSeries.new(root, {
                valueField: "value",
                categoryField: "category",
                endAngle: 270
            })
        );

        // Hide Labels & Ticks
        //   series.labels.template.set("forceHidden", true);
        //   series.ticks.template.set("forceHidden", true);

        var series = chart.series.push(
            am5percent.PieSeries.new(root, {

                valueField: "value",
                categoryField: "category",

                endAngle: 270,

                alignLabels: false

            })
        );

        series.labels.template.setAll({

            forceHidden: false,

            text: "{valuePercentTotal.formatNumber('0.0')}%",

            inside: false,

            radius: 5,

            fill: textColor,

            fontSize: 12,

            fontWeight: "600"

        });

        // HIDE TICKS
        series.ticks.template.setAll({
            forceHidden: true
        });

        // HIDE TICKS
        series.ticks.template.set("forceHidden", true);

        // Custom Colors
        series.set("colors", am5.ColorSet.new(root, {
            colors: [
                am5.color(0x166534), // Completed
                am5.color(0x991b1b), // Pending
                am5.color(0x9ca3af), // Not Required
                am5.color(0xeab308) // Not Updated
            ]
        }));

        // Slice Styling
        series.slices.template.setAll({
            strokeWidth: 4,
            stroke: am5.color(0xffffff),

            shadowOpacity: 0.08,
            shadowOffsetX: 2,
            shadowOffsetY: 2,
            shadowColor: am5.color(0x000000)
        });

        // Hover Effect
        series.slices.template.states.create("hover", {
            scale: 1.03,
            shadowOpacity: 0.2
        });

        // Animation State
        series.states.create("hidden", {
            endAngle: -90
        });

        // Data
        series.data.setAll([{
                category: "Completed",
                value: <?= isset($dprCompleted) ? $dprCompleted[0]->project_count : 0; ?>
            },
            {
                category: "Pending",
                value: <?= isset($dprPending) ? $dprPending[0]->project_count : 0; ?>
            },
            {
                category: "Not Required",
                value: <?= isset($dprNotRequired) ? $dprNotRequired[0]->project_count : 0; ?>
            },
            {
                category: "Not Updated",
                value: <?= isset($dprNotUpdated) ? $dprNotUpdated[0]->project_count : 0; ?>
            }
        ]);

        // Animation
        series.appear(1000, 100);
        chart.appear(1000, 100);

    }

    function loadChart8() {

        // Create Root
        var root = am5.Root.new("chartdiv8");

        var textColor = applyThemeToChart(root);

        // Remove amCharts Logo
        root._logo.dispose();

        // Theme
        root.setThemes([
            am5themes_Animated.new(root)
        ]);

        // Create Chart
        var chart = root.container.children.push(
            am5percent.PieChart.new(root, {
                endAngle: 270,
                innerRadius: am5.percent(30),
                layout: root.verticalLayout
            })
        );

        // Create Series
        var series = chart.series.push(
            am5percent.PieSeries.new(root, {
                valueField: "value",
                categoryField: "category",
                endAngle: 270
            })
        );

        // Hide Labels & Ticks
        //   series.labels.template.set("forceHidden", true);
        //   series.ticks.template.set("forceHidden", true);

        var series = chart.series.push(
            am5percent.PieSeries.new(root, {

                valueField: "value",
                categoryField: "category",

                endAngle: 270,

                alignLabels: false

            })
        );

        series.labels.template.setAll({

            forceHidden: false,

            text: "{valuePercentTotal.formatNumber('0.0')}%",

            inside: false,

            radius: 5,

            fill: textColor,

            fontSize: 12,

            fontWeight: "600"

        });

        // HIDE TICKS
        series.ticks.template.setAll({
            forceHidden: true
        });

        // HIDE TICKS
        series.ticks.template.set("forceHidden", true);

        // Custom Colors
        series.set("colors", am5.ColorSet.new(root, {
            colors: [
                am5.color(0x166534), // Completed
                am5.color(0x991b1b), // Pending
                am5.color(0x9ca3af), // Not Required
                am5.color(0xeab308) // Not Updated
            ]
        }));

        // Slice Styling
        series.slices.template.setAll({
            strokeWidth: 4,
            stroke: am5.color(0xffffff),

            shadowOpacity: 0.08,
            shadowOffsetX: 2,
            shadowOffsetY: 2,
            shadowColor: am5.color(0x000000)
        });

        // Hover Effect
        series.slices.template.states.create("hover", {
            scale: 1.03,
            shadowOpacity: 0.2
        });

        // Animation State
        series.states.create("hidden", {
            endAngle: -90
        });

        // Data
        series.data.setAll([{
                category: "Completed",
                value: <?= isset($TechnicalCompleted) ? $TechnicalCompleted[0]->project_count : 0; ?>
            },
            {
                category: "Pending",
                value: <?= isset($TechnicalPending) ? $TechnicalPending[0]->project_count : 0; ?>
            },
            {
                category: "Not Required",
                value: <?= isset($TechnicalNotRequired) ? $TechnicalNotRequired[0]->project_count : 0; ?>
            },
            {
                category: "Not Updated",
                value: <?= isset($TechnicalNotUpdated) ? $TechnicalNotUpdated[0]->project_count : 0; ?>
            }
        ]);

        // Animation
        series.appear(1000, 100);
        chart.appear(1000, 100);

    }

    function loadChart9() {

        // Create Root
        var root = am5.Root.new("chartdiv9");

        var textColor = applyThemeToChart(root);

        // Remove amCharts Logo
        root._logo.dispose();

        // Theme
        root.setThemes([
            am5themes_Animated.new(root)
        ]);

        // Create Chart
        var chart = root.container.children.push(
            am5percent.PieChart.new(root, {
                endAngle: 270,
                innerRadius: am5.percent(30),
                layout: root.verticalLayout
            })
        );

        // Create Series
        var series = chart.series.push(
            am5percent.PieSeries.new(root, {
                valueField: "value",
                categoryField: "category",
                endAngle: 270
            })
        );

        // Hide Labels & Ticks
        //   series.labels.template.set("forceHidden", true);
        //   series.ticks.template.set("forceHidden", true);

        var series = chart.series.push(
            am5percent.PieSeries.new(root, {

                valueField: "value",
                categoryField: "category",

                endAngle: 270,

                alignLabels: false

            })
        );

        series.labels.template.setAll({

            forceHidden: false,

            text: "{valuePercentTotal.formatNumber('0.0')}%",

            inside: false,

            radius: 5,

            fill: textColor,

            fontSize: 12,

            fontWeight: "600"

        });

        // HIDE TICKS
        series.ticks.template.setAll({
            forceHidden: true
        });

        // HIDE TICKS
        series.ticks.template.set("forceHidden", true);

        // Custom Colors
        series.set("colors", am5.ColorSet.new(root, {
            colors: [
                am5.color(0x166534), // Completed
                am5.color(0x991b1b), // Pending
                am5.color(0x9ca3af), // Not Required
                am5.color(0xeab308) // Not Updated
            ]
        }));

        // Slice Styling
        series.slices.template.setAll({
            strokeWidth: 4,
            stroke: am5.color(0xffffff),

            shadowOpacity: 0.08,
            shadowOffsetX: 2,
            shadowOffsetY: 2,
            shadowColor: am5.color(0x000000)
        });

        // Hover Effect
        series.slices.template.states.create("hover", {
            scale: 1.03,
            shadowOpacity: 0.2
        });

        // Animation State
        series.states.create("hidden", {
            endAngle: -90
        });

        // Data
        series.data.setAll([{
                category: "Completed",
                value: <?= isset($asCompleted) ? $asCompleted[0]->project_count : 0; ?>
            },
            {
                category: "Pending",
                value: <?= isset($asPending) ? $asPending[0]->project_count : 0; ?>
            },
            {
                category: "Not Required",
                value: <?= isset($asNotRequired) ? $asNotRequired[0]->project_count : 0; ?>
            },
            {
                category: "Not Updated",
                value: <?= isset($asNotUpdated) ? $asNotUpdated[0]->project_count : 0; ?>
            }
        ]);

        // Animation
        series.appear(1000, 100);
        chart.appear(1000, 100);

    }

    function loadChart13() {

        // Create Root
        var root = am5.Root.new("chartdiv13");

        var textColor = applyThemeToChart(root);
        // Remove amCharts Logo
        root._logo.dispose();

        // Theme
        root.setThemes([
            am5themes_Animated.new(root)
        ]);

        // Create Chart
        var chart = root.container.children.push(
            am5percent.PieChart.new(root, {
                endAngle: 270,
                innerRadius: am5.percent(30),
                layout: root.verticalLayout
            })
        );

        // Create Series
        var series = chart.series.push(
            am5percent.PieSeries.new(root, {
                valueField: "value",
                categoryField: "category",
                endAngle: 270
            })
        );

        // Hide Labels & Ticks
        //   series.labels.template.set("forceHidden", true);
        //   series.ticks.template.set("forceHidden", true);

        var series = chart.series.push(
            am5percent.PieSeries.new(root, {

                valueField: "value",
                categoryField: "category",

                endAngle: 270,

                alignLabels: false

            })
        );

        series.labels.template.setAll({

            forceHidden: false,

            text: "{valuePercentTotal.formatNumber('0.0')}%",

            inside: false,

            radius: 5,

            fill: textColor,

            fontSize: 12,

            fontWeight: "600"

        });

        // HIDE TICKS
        series.ticks.template.setAll({
            forceHidden: true
        });

        // HIDE TICKS
        series.ticks.template.set("forceHidden", true);

        // Custom Colors
        series.set("colors", am5.ColorSet.new(root, {
            colors: [
                am5.color(0x166534), // Completed
                am5.color(0x991b1b), // Pending
                am5.color(0x9ca3af), // Not Required
                am5.color(0xeab308) // Not Updated
            ]
        }));

        // Slice Styling
        series.slices.template.setAll({
            strokeWidth: 4,
            stroke: am5.color(0xffffff),

            shadowOpacity: 0.08,
            shadowOffsetX: 2,
            shadowOffsetY: 2,
            shadowColor: am5.color(0x000000)
        });

        // Hover Effect
        series.slices.template.states.create("hover", {
            scale: 1.03,
            shadowOpacity: 0.2
        });

        // Animation State
        series.states.create("hidden", {
            endAngle: -90
        });

        // Data
        series.data.setAll([{
                category: "Completed",
                value: <?= isset($ucCreatedCount) ? $ucCreatedCount : 0; ?>
            },
            {
                category: "No Submitted",
                value: <?= isset($ucNotCreatedCount) ? $ucNotCreatedCount : 0; ?>
            },

        ]);

        // Animation
        series.appear(1000, 100);
        chart.appear(1000, 100);

    }

    function loadChart18() {

        // Create Root
        var root = am5.Root.new("chartdiv18");

        var textColor = applyThemeToChart(root);

        // Remove amCharts Logo
        root._logo.dispose();

        // Theme
        root.setThemes([
            am5themes_Animated.new(root)
        ]);

        // Create Chart
        var chart = root.container.children.push(
            am5percent.PieChart.new(root, {
                endAngle: 270,
                innerRadius: am5.percent(30),
                layout: root.verticalLayout
            })
        );

        // Create Series
        var series = chart.series.push(
            am5percent.PieSeries.new(root, {
                valueField: "value",
                categoryField: "category",
                endAngle: 270
            })
        );

        // Hide Labels & Ticks
        //   series.labels.template.set("forceHidden", true);
        //   series.ticks.template.set("forceHidden", true);

        var series = chart.series.push(
            am5percent.PieSeries.new(root, {

                valueField: "value",
                categoryField: "category",

                endAngle: 270,

                alignLabels: false

            })
        );

        series.labels.template.setAll({

            forceHidden: false,

            text: "{valuePercentTotal.formatNumber('0.0')}%",

            inside: false,

            radius: 5,

            fill: textColor,

            fontSize: 12,

            fontWeight: "600"

        });

        // HIDE TICKS
        series.ticks.template.setAll({
            forceHidden: true
        });

        // HIDE TICKS
        series.ticks.template.set("forceHidden", true);

        // Custom Colors
        series.set("colors", am5.ColorSet.new(root, {
            colors: [
                am5.color(0x166534), // Completed
                am5.color(0x991b1b), // Pending
                am5.color(0x9ca3af), // Not Required
                am5.color(0xeab308) // Not Updated
            ]
        }));

        // Slice Styling
        series.slices.template.setAll({
            strokeWidth: 4,
            stroke: am5.color(0xffffff),

            shadowOpacity: 0.08,
            shadowOffsetX: 2,
            shadowOffsetY: 2,
            shadowColor: am5.color(0x000000)
        });

        // Hover Effect
        series.slices.template.states.create("hover", {
            scale: 1.03,
            shadowOpacity: 0.2
        });

        // Animation State
        series.states.create("hidden", {
            endAngle: -90
        });

        // Data
        series.data.setAll([{
                category: "Completed",
                value: <?= isset($sfcCompleted) ? $sfcCompleted[0]->project_count : 0; ?>
            },
            {
                category: "Pending",
                value: <?= isset($sfcPending)   ? $sfcPending[0]->project_count   : 0; ?>
            },
            {
                category: "Not Required",
                value: <?= isset($sfcNotRequired) ? $sfcNotRequired[0]->project_count : 0; ?>
            },
            {
                category: "Not Updated",
                value: <?= isset($sfcNotUpdated)  ? $sfcNotUpdated[0]->project_count  : 0; ?>
            }
        ]);

        // Animation
        series.appear(1000, 100);
        chart.appear(1000, 100);

    }

    function loadChart19() {

        // Create Root
        var root = am5.Root.new("chartdiv19");

        var textColor = applyThemeToChart(root);

        // Remove amCharts Logo
        root._logo.dispose();

        // Theme
        root.setThemes([
            am5themes_Animated.new(root)
        ]);

        // Create Chart
        var chart = root.container.children.push(
            am5percent.PieChart.new(root, {
                endAngle: 270,
                innerRadius: am5.percent(30),
                layout: root.verticalLayout
            })
        );

        // Create Series
        var series = chart.series.push(
            am5percent.PieSeries.new(root, {
                valueField: "value",
                categoryField: "category",
                endAngle: 270
            })
        );

        // Hide Labels & Ticks
        //   series.labels.template.set("forceHidden", true);
        //   series.ticks.template.set("forceHidden", true);

        var series = chart.series.push(
            am5percent.PieSeries.new(root, {

                valueField: "value",
                categoryField: "category",

                endAngle: 270,

                alignLabels: false

            })
        );

        series.labels.template.setAll({

            forceHidden: false,

            text: "{valuePercentTotal.formatNumber('0.0')}%",

            inside: false,

            radius: 5,

            fill: textColor,

            fontSize: 12,

            fontWeight: "600"

        });

        // HIDE TICKS
        series.ticks.template.setAll({
            forceHidden: true
        });

        // HIDE TICKS
        series.ticks.template.set("forceHidden", true);

        // Custom Colors
        series.set("colors", am5.ColorSet.new(root, {
            colors: [
                am5.color(0x166534), // Completed
                am5.color(0x991b1b), // Pending
                am5.color(0x9ca3af), // Not Required
                am5.color(0xeab308) // Not Updated
            ]
        }));

        // Slice Styling
        series.slices.template.setAll({
            strokeWidth: 4,
            stroke: am5.color(0xffffff),

            shadowOpacity: 0.08,
            shadowOffsetX: 2,
            shadowOffsetY: 2,
            shadowColor: am5.color(0x000000)
        });

        // Hover Effect
        series.slices.template.states.create("hover", {
            scale: 1.03,
            shadowOpacity: 0.2
        });

        // Animation State
        series.states.create("hidden", {
            endAngle: -90
        });

        // Data
        series.data.setAll([{
                category: "Completed",
                value: <?= isset($sfcCompleted) ? $sfcCompleted[0]->project_count : 0; ?>
            },
            {
                category: "Pending",
                value: <?= isset($sfcCompleted) ? $sfcCompleted[0]->project_count : 0; ?>
            },
            {
                category: "Not Required",
                value: <?= isset($sfcCompleted) ? $sfcCompleted[0]->project_count : 0; ?>
            },
            {
                category: "Not Updated",
                value: <?= isset($sfcCompleted) ? $sfcCompleted[0]->project_count : 0; ?>
            }
        ]);

        // Animation
        series.appear(1000, 100);
        chart.appear(1000, 100);

    }

    function loadChart22() {

        // Create Root
        var root = am5.Root.new("chartdiv22");

        var textColor = applyThemeToChart(root);

        // Remove amCharts Logo
        root._logo.dispose();

        // Theme
        root.setThemes([
            am5themes_Animated.new(root)
        ]);

        // Create Chart
        var chart = root.container.children.push(
            am5percent.PieChart.new(root, {
                endAngle: 270,
                innerRadius: am5.percent(30),
                layout: root.verticalLayout
            })
        );

        // Create Series
        var series = chart.series.push(
            am5percent.PieSeries.new(root, {
                valueField: "value",
                categoryField: "category",
                endAngle: 270
            })
        );

        // Hide Labels & Ticks
        //   series.labels.template.set("forceHidden", true);
        //   series.ticks.template.set("forceHidden", true);

        var series = chart.series.push(
            am5percent.PieSeries.new(root, {

                valueField: "value",
                categoryField: "category",

                endAngle: 270,

                alignLabels: false

            })
        );

        series.labels.template.setAll({

            forceHidden: false,

            text: "{valuePercentTotal.formatNumber('0.0')}%",

            inside: false,

            radius: 5,

            fill: textColor,

            fontSize: 12,

            fontWeight: "600"

        });

        // HIDE TICKS
        series.ticks.template.setAll({
            forceHidden: true
        });

        // HIDE TICKS
        series.ticks.template.set("forceHidden", true);

        // Custom Colors
        series.set("colors", am5.ColorSet.new(root, {
            colors: [
                am5.color(0x166534), // Completed
                am5.color(0x991b1b), // Pending
                am5.color(0x9ca3af), // Not Required
                am5.color(0xeab308),
                am5.color(0x0c6969),
            ]
        }));

        // Slice Styling
        series.slices.template.setAll({
            strokeWidth: 4,
            stroke: am5.color(0xffffff),

            shadowOpacity: 0.08,
            shadowOffsetX: 2,
            shadowOffsetY: 2,
            shadowColor: am5.color(0x000000)
        });

        // Hover Effect
        series.slices.template.states.create("hover", {
            scale: 1.03,
            shadowOpacity: 0.2
        });

        // Animation State
        series.states.create("hidden", {
            endAngle: -90
        });

        // Data
        series.data.setAll([{
                category: "Project Plan Created",
                value: <?= isset($planCreated) ? $planCreated[0]->project_count : 0; ?>
            },
            {
                category: "Pending <?= $this->lang->line('work_order_issued') ?>",
                value: <?= isset($planPending) ? $planPending[0]->project_count : 0; ?>
            },


        ]);

        // Animation
        series.appear(1000, 100);
        chart.appear(1000, 100);

    }

    function loadChart23() {

        // Create Root
        var root = am5.Root.new("chartdiv23");

        var textColor = applyThemeToChart(root);

        // Remove amCharts Logo
        root._logo.dispose();

        // Theme
        root.setThemes([
            am5themes_Animated.new(root)
        ]);

        // Create Chart
        var chart = root.container.children.push(
            am5percent.PieChart.new(root, {
                endAngle: 270,
                innerRadius: am5.percent(30),
                layout: root.verticalLayout
            })
        );

        // Create Series
        var series = chart.series.push(
            am5percent.PieSeries.new(root, {
                valueField: "value",
                categoryField: "category",
                endAngle: 270
            })
        );

        // Hide Labels & Ticks
        //   series.labels.template.set("forceHidden", true);
        //   series.ticks.template.set("forceHidden", true);

        var series = chart.series.push(
            am5percent.PieSeries.new(root, {

                valueField: "value",
                categoryField: "category",

                endAngle: 270,

                alignLabels: false

            })
        );

        series.labels.template.setAll({

            forceHidden: false,

            text: "{valuePercentTotal.formatNumber('0.0')}%",

            inside: false,

            radius: 5,

            fill: textColor,

            fontSize: 12,

            fontWeight: "600"

        });

        // HIDE TICKS
        series.ticks.template.setAll({
            forceHidden: true
        });

        // HIDE TICKS
        series.ticks.template.set("forceHidden", true);

        // Custom Colors
        series.set("colors", am5.ColorSet.new(root, {
            colors: [
                am5.color(0x166534), // Completed
                am5.color(0x991b1b), // Pending
                am5.color(0x9ca3af), // Not Required
                am5.color(0xeab308) // Not Updated
            ]
        }));

        // Slice Styling
        series.slices.template.setAll({
            strokeWidth: 4,
            stroke: am5.color(0xffffff),

            shadowOpacity: 0.08,
            shadowOffsetX: 2,
            shadowOffsetY: 2,
            shadowColor: am5.color(0x000000)
        });

        // Hover Effect
        series.slices.template.states.create("hover", {
            scale: 1.03,
            shadowOpacity: 0.2
        });

        // Animation State
        series.states.create("hidden", {
            endAngle: -90
        });

        // Data
        series.data.setAll([{
                category: "Started",
                value: <?= isset($implementationStart) ? $implementationStart[0]->project_count : 0; ?>
            },
            {
                category: "Not Started WO Issued",
                value: <?= isset($implementationPendingWoIssued) ? $implementationPendingWoIssued[0]->project_count : 0; ?>
            },
            {
                category: "Not Started WO Pending",
                value: <?= isset($implementationPendingWoPending) ? $implementationPendingWoPending[0]->project_count : 0; ?>
            },

        ]);

        // Animation
        series.appear(1000, 100);
        chart.appear(1000, 100);

    }

    function loadChart24() {

        // Create Root
        var root = am5.Root.new("chartdiv24");

        var textColor = applyThemeToChart(root);

        // Remove amCharts Logo
        root._logo.dispose();

        // Theme
        root.setThemes([
            am5themes_Animated.new(root)
        ]);

        // Create Chart
        var chart = root.container.children.push(
            am5percent.PieChart.new(root, {
                endAngle: 270,
                innerRadius: am5.percent(30),
                layout: root.verticalLayout
            })
        );

        // Create Series
        var series = chart.series.push(
            am5percent.PieSeries.new(root, {
                valueField: "value",
                categoryField: "category",
                endAngle: 270
            })
        );

        // Hide Labels & Ticks
        //   series.labels.template.set("forceHidden", true);
        //   series.ticks.template.set("forceHidden", true);

        var series = chart.series.push(
            am5percent.PieSeries.new(root, {

                valueField: "value",
                categoryField: "category",

                endAngle: 270,

                alignLabels: false

            })
        );

        series.labels.template.setAll({

            forceHidden: false,

            text: "{valuePercentTotal.formatNumber('0.0')}%",

            inside: false,

            radius: 5,

            fill: textColor,

            fontSize: 12,

            fontWeight: "600"

        });

        // HIDE TICKS
        series.ticks.template.setAll({
            forceHidden: true
        });

        // HIDE TICKS
        series.ticks.template.set("forceHidden", true);

        // Custom Colors
        series.set("colors", am5.ColorSet.new(root, {
            colors: [
                am5.color(0x166534), // Completed
                am5.color(0x991b1b), // Pending
                am5.color(0x9ca3af), // Not Required
                am5.color(0xeab308), // Not Updated
                am5.color(0x0c6969),
            ]
        }));

        // Slice Styling
        series.slices.template.setAll({
            strokeWidth: 4,
            stroke: am5.color(0xffffff),

            shadowOpacity: 0.08,
            shadowOffsetX: 2,
            shadowOffsetY: 2,
            shadowColor: am5.color(0x000000)
        });

        // Hover Effect
        series.slices.template.states.create("hover", {
            scale: 1.03,
            shadowOpacity: 0.2
        });

        // Animation State
        series.states.create("hidden", {
            endAngle: -90
        });

        // Data
        series.data.setAll([{
                category: "NOC Required",
                value: <?= isset($sqlRequired) ? $sqlRequired[0]->project_count : 0; ?>
            },
            {
                category: "Not Required",
                value: <?= isset($nocNotRequired) ? $nocNotRequired[0]->project_count : 0; ?>
            },

        ]);

        // Animation
        series.appear(1000, 100);
        chart.appear(1000, 100);

    }

    function loadChart11() {

        // Create Root
        var root = am5.Root.new("chartdiv11");

        var textColor = applyThemeToChart(root);

        // Remove amCharts Logo
        root._logo.dispose();

        // Theme
        root.setThemes([
            am5themes_Animated.new(root)
        ]);

        // Create Chart
        var chart = root.container.children.push(
            am5percent.PieChart.new(root, {
                endAngle: 270,
                innerRadius: am5.percent(30),
                layout: root.verticalLayout
            })
        );

        // Create Series
        var series = chart.series.push(
            am5percent.PieSeries.new(root, {
                valueField: "value",
                categoryField: "category",
                endAngle: 270
            })
        );

        // Hide Labels & Ticks
        //   series.labels.template.set("forceHidden", true);
        //   series.ticks.template.set("forceHidden", true);

        var series = chart.series.push(
            am5percent.PieSeries.new(root, {

                valueField: "value",
                categoryField: "category",

                endAngle: 270,

                alignLabels: false

            })
        );

        series.labels.template.setAll({

            forceHidden: false,

            text: "{valuePercentTotal.formatNumber('0.0')}%",

            inside: false,

            radius: 5,

            fill: textColor,

            fontSize: 12,

            fontWeight: "600"

        });

        // HIDE TICKS
        series.ticks.template.setAll({
            forceHidden: true
        });

        // HIDE TICKS
        series.ticks.template.set("forceHidden", true);

        // Custom Colors
        series.set("colors", am5.ColorSet.new(root, {
            colors: [
                am5.color(0x166534), // Completed
                am5.color(0x991b1b), // Pending
                am5.color(0x9ca3af), // Not Required
                am5.color(0xeab308) // Not Updated
            ]
        }));

        // Slice Styling
        series.slices.template.setAll({
            strokeWidth: 4,
            stroke: am5.color(0xffffff),

            shadowOpacity: 0.08,
            shadowOffsetX: 2,
            shadowOffsetY: 2,
            shadowColor: am5.color(0x000000)
        });

        // Hover Effect
        series.slices.template.states.create("hover", {
            scale: 1.03,
            shadowOpacity: 0.2
        });

        // Animation State
        series.states.create("hidden", {
            endAngle: -90
        });

        // Data
        series.data.setAll([{
                category: "Demand",
                value: <?= (isset($simhasthDemand[0]->amount) && $simhasthDemand[0]->amount > 0) ? $simhasthDemand[0]->amount : 0; ?>
            },
            {
                category: "Processed",
                value: <?= (isset($simhasthProcessed[0]->amount) && $simhasthProcessed[0]->amount > 0) ? $simhasthProcessed[0]->amount : 0; ?>
            },
            {
                category: "Pending",
                value: <?= (isset($simhasthPending[0]->amount) && $simhasthPending[0]->amount > 0) ? $simhasthPending[0]->amount : 0; ?>
            },

        ]);

        // Animation
        series.appear(1000, 100);
        chart.appear(1000, 100);

    }

    function loadChart25() {

        // Create Root
        var root = am5.Root.new("chartdiv25");

        var textColor = applyThemeToChart(root);

        // Remove amCharts Logo
        root._logo.dispose();

        // Theme
        root.setThemes([
            am5themes_Animated.new(root)
        ]);

        // Create Chart
        var chart = root.container.children.push(
            am5percent.PieChart.new(root, {
                endAngle: 270,
                innerRadius: am5.percent(30),
                layout: root.verticalLayout
            })
        );

        // Create Series
        var series = chart.series.push(
            am5percent.PieSeries.new(root, {
                valueField: "value",
                categoryField: "category",
                endAngle: 270
            })
        );

        // Hide Labels & Ticks
        //   series.labels.template.set("forceHidden", true);
        //   series.ticks.template.set("forceHidden", true);

        var series = chart.series.push(
            am5percent.PieSeries.new(root, {

                valueField: "value",
                categoryField: "category",

                endAngle: 270,

                alignLabels: false

            })
        );

        series.labels.template.setAll({

            forceHidden: false,

            text: "{valuePercentTotal.formatNumber('0.0')}%",

            inside: false,

            radius: 5,

            fill: textColor,

            fontSize: 12,

            fontWeight: "600"

        });

        // HIDE TICKS
        series.ticks.template.setAll({
            forceHidden: true
        });

        // HIDE TICKS
        series.ticks.template.set("forceHidden", true);

        // Custom Colors
        series.set("colors", am5.ColorSet.new(root, {
            colors: [
                am5.color(0x166534), // Completed
                am5.color(0x991b1b), // Pending
                am5.color(0x9ca3af), // Not Required
                am5.color(0xeab308) // Not Updated
            ]
        }));

        // Slice Styling
        series.slices.template.setAll({
            strokeWidth: 4,
            stroke: am5.color(0xffffff),

            shadowOpacity: 0.08,
            shadowOffsetX: 2,
            shadowOffsetY: 2,
            shadowColor: am5.color(0x000000)
        });

        // Hover Effect
        series.slices.template.states.create("hover", {
            scale: 1.03,
            shadowOpacity: 0.2
        });

        // Animation State
        series.states.create("hidden", {
            endAngle: -90
        });

        // Data
        series.data.setAll([{
                category: "Demand",
                value: <?= (isset($LADemand[0]->amount) && $LADemand[0]->amount > 0) ? $LADemand[0]->amount : 0; ?>
            },
            {
                category: "Processed",
                value: <?= (isset($LAProcessed[0]->amount) && $LAProcessed[0]->amount > 0) ? $LAProcessed[0]->amount : 0; ?>
            },
            {
                category: "Pending",
                value: <?= (isset($LAPending[0]->amount) && $LAPending[0]->amount > 0) ? $LAPending[0]->amount : 0; ?>
            },

        ]);

        // Animation
        series.appear(1000, 100);
        chart.appear(1000, 100);

    }

    function loadChart15() {

        // Create Root
        var root = am5.Root.new("chartdiv15");

        var textColor = applyThemeToChart(root);

        // Remove amCharts Logo
        root._logo.dispose();

        // Theme
        root.setThemes([
            am5themes_Animated.new(root)
        ]);

        // Create Chart
        var chart = root.container.children.push(
            am5percent.PieChart.new(root, {
                endAngle: 270,
                innerRadius: am5.percent(30),
                layout: root.verticalLayout
            })
        );

        // Create Series
        var series = chart.series.push(
            am5percent.PieSeries.new(root, {
                valueField: "value",
                categoryField: "category",
                endAngle: 270
            })
        );

        // Hide Labels & Ticks
        //   series.labels.template.set("forceHidden", true);
        //   series.ticks.template.set("forceHidden", true);

        var series = chart.series.push(
            am5percent.PieSeries.new(root, {

                valueField: "value",
                categoryField: "category",

                endAngle: 270,

                alignLabels: false

            })
        );

        series.labels.template.setAll({

            forceHidden: false,

            text: "{valuePercentTotal.formatNumber('0.0')}%",

            inside: false,

            radius: 5,

            fill: textColor,

            fontSize: 12,

            fontWeight: "600"

        });

        // HIDE TICKS
        series.ticks.template.setAll({
            forceHidden: true
        });

        // HIDE TICKS
        series.ticks.template.set("forceHidden", true);

        // Custom Colors
        series.set("colors", am5.ColorSet.new(root, {
            colors: [
                am5.color(0x166534), // Completed
                am5.color(0x991b1b), // Pending
                am5.color(0x9ca3af), // Not Required
                am5.color(0xeab308) // Not Updated
            ]
        }));

        // Slice Styling
        series.slices.template.setAll({
            strokeWidth: 4,
            stroke: am5.color(0xffffff),

            shadowOpacity: 0.08,
            shadowOffsetX: 2,
            shadowOffsetY: 2,
            shadowColor: am5.color(0x000000)
        });

        // Hover Effect
        series.slices.template.states.create("hover", {
            scale: 1.03,
            shadowOpacity: 0.2
        });

        // Animation State
        series.states.create("hidden", {
            endAngle: -90
        });

        // Data
        series.data.setAll([{
                category: "Inspection Cover",
                value: <?= isset($inspectionCover[0]->project_count) ? $inspectionCover[0]->project_count : 0; ?>
            },
            {
                category: "Inspection Yet to Cover",
                value: <?= isset($inspectionYetCover[0]->project_count) ? $inspectionYetCover[0]->project_count : 0; ?>
            },
            {
                category: "No Physical Progress",
                value: <?= isset($noPhysicalProgress[0]->project_count) ? $noPhysicalProgress[0]->project_count : 0; ?>
            },

        ]);

        // Animation
        series.appear(1000, 100);
        chart.appear(1000, 100);

    }

    function loadChart17() {

        // Create Root
        var root = am5.Root.new("chartdiv17");

        var textColor = applyThemeToChart(root);

        // Remove amCharts Logo
        root._logo.dispose();

        // Theme
        root.setThemes([
            am5themes_Animated.new(root)
        ]);

        // Create Chart
        var chart = root.container.children.push(
            am5percent.PieChart.new(root, {
                endAngle: 270,
                innerRadius: am5.percent(30),
                layout: root.verticalLayout
            })
        );

        // Create Series
        var series = chart.series.push(
            am5percent.PieSeries.new(root, {
                valueField: "value",
                categoryField: "category",
                endAngle: 270
            })
        );

        // Hide Labels & Ticks
        //   series.labels.template.set("forceHidden", true);
        //   series.ticks.template.set("forceHidden", true);

        var series = chart.series.push(
            am5percent.PieSeries.new(root, {

                valueField: "value",
                categoryField: "category",

                endAngle: 270,

                alignLabels: false

            })
        );

        series.labels.template.setAll({

            forceHidden: false,

            text: "{valuePercentTotal.formatNumber('0.0')}%",

            inside: false,

            radius: 5,

            fill: textColor,

            fontSize: 12,

            fontWeight: "600"

        });

        // HIDE TICKS
        series.ticks.template.setAll({
            forceHidden: true
        });

        // HIDE TICKS
        series.ticks.template.set("forceHidden", true);

        // Custom Colors
        series.set("colors", am5.ColorSet.new(root, {
            colors: [
                am5.color(0x166534), // Completed
                am5.color(0x991b1b), // Pending
                am5.color(0x9ca3af), // Not Required
                am5.color(0xeab308) // Not Updated
            ]
        }));

        // Slice Styling
        series.slices.template.setAll({
            strokeWidth: 4,
            stroke: am5.color(0xffffff),

            shadowOpacity: 0.08,
            shadowOffsetX: 2,
            shadowOffsetY: 2,
            shadowColor: am5.color(0x000000)
        });

        // Hover Effect
        series.slices.template.states.create("hover", {
            scale: 1.03,
            shadowOpacity: 0.2
        });

        // Animation State
        series.states.create("hidden", {
            endAngle: -90
        });

        // Data
        series.data.setAll([{
                category: "Completed",
                value: <?= isset($distinctDesignDrawing[0]->project_count) ? $distinctDesignDrawing[0]->project_count : 0; ?>
            },
            {
                category: "Pending",
                value: <?= isset($noDesignDrawing[0]->project_count) ? $noDesignDrawing[0]->project_count : 0; ?>
            },

        ]);

        // Animation
        series.appear(1000, 100);
        chart.appear(1000, 100);

    }

    function loadChart27() {

        // Create Root
        var root = am5.Root.new("chartdiv27");

        var textColor = applyThemeToChart(root);

        // Remove amCharts Logo
        root._logo.dispose();

        // Theme
        root.setThemes([
            am5themes_Animated.new(root)
        ]);

        // Create Chart
        var chart = root.container.children.push(
            am5percent.PieChart.new(root, {
                endAngle: 270,
                innerRadius: am5.percent(30),
                layout: root.verticalLayout
            })
        );

        // Create Series
        var series = chart.series.push(
            am5percent.PieSeries.new(root, {
                valueField: "value",
                categoryField: "category",
                endAngle: 270
            })
        );

        // Hide Labels & Ticks
        //   series.labels.template.set("forceHidden", true);
        //   series.ticks.template.set("forceHidden", true);

        var series = chart.series.push(
            am5percent.PieSeries.new(root, {

                valueField: "value",
                categoryField: "category",

                endAngle: 270,

                alignLabels: false

            })
        );

        series.labels.template.setAll({

            forceHidden: false,

            text: "{valuePercentTotal.formatNumber('0.0')}%",

            inside: false,

            radius: 5,

            fill: textColor,

            fontSize: 12,

            fontWeight: "600"

        });

        // HIDE TICKS
        series.ticks.template.setAll({
            forceHidden: true
        });

        // HIDE TICKS
        series.ticks.template.set("forceHidden", true);

        // Custom Colors
        series.set("colors", am5.ColorSet.new(root, {
            colors: [
                am5.color(0x166534), // Completed
                am5.color(0x991b1b), // Pending
                am5.color(0x9ca3af), // Not Required
                am5.color(0xeab308) // Not Updated
            ]
        }));

        // Slice Styling
        series.slices.template.setAll({
            strokeWidth: 4,
            stroke: am5.color(0xffffff),

            shadowOpacity: 0.08,
            shadowOffsetX: 2,
            shadowOffsetY: 2,
            shadowColor: am5.color(0x000000)
        });

        // Hover Effect
        series.slices.template.states.create("hover", {
            scale: 1.03,
            shadowOpacity: 0.2
        });

        // Animation State
        series.states.create("hidden", {
            endAngle: -90
        });

        // Data
        series.data.setAll([{
                category: "Completed",
                value: <?= isset($kmlProjectsCreated[0]->project_count) ? $kmlProjectsCreated[0]->project_count : 0; ?>
            },
            {
                category: "Pending",
                value: <?= isset($kmlNotUpdated[0]->project_count) ? $kmlNotUpdated[0]->project_count : 0; ?>
            },

        ]);

        // Animation
        series.appear(1000, 100);
        chart.appear(1000, 100);

    }

    function loadChart16() {

        // Create Root
        var root = am5.Root.new("chartdiv16");

        var textColor = applyThemeToChart(root);

        // Remove amCharts Logo
        root._logo.dispose();

        // Theme
        root.setThemes([
            am5themes_Animated.new(root)
        ]);

        // Create Chart
        var chart = root.container.children.push(
            am5percent.PieChart.new(root, {
                endAngle: 270,
                innerRadius: am5.percent(30),
                layout: root.verticalLayout
            })
        );

        // Create Series
        var series = chart.series.push(
            am5percent.PieSeries.new(root, {
                valueField: "value",
                categoryField: "category",
                endAngle: 270
            })
        );

        // Hide Labels & Ticks
        //   series.labels.template.set("forceHidden", true);
        //   series.ticks.template.set("forceHidden", true);

        var series = chart.series.push(
            am5percent.PieSeries.new(root, {

                valueField: "value",
                categoryField: "category",

                endAngle: 270,

                alignLabels: false

            })
        );

        series.labels.template.setAll({

            forceHidden: false,

            text: "{valuePercentTotal.formatNumber('0.0')}%",

            inside: false,

            radius: 5,

            fill: textColor,

            fontSize: 12,

            fontWeight: "600"

        });

        // HIDE TICKS
        series.ticks.template.setAll({
            forceHidden: true
        });

        // HIDE TICKS
        series.ticks.template.set("forceHidden", true);

        // Custom Colors
        series.set("colors", am5.ColorSet.new(root, {
            colors: [
                am5.color(0x166534), // Completed
                am5.color(0x991b1b), // Pending
                am5.color(0x9ca3af), // Not Required
                am5.color(0xeab308) // Not Updated
            ]
        }));

        // Slice Styling
        series.slices.template.setAll({
            strokeWidth: 4,
            stroke: am5.color(0xffffff),

            shadowOpacity: 0.08,
            shadowOffsetX: 2,
            shadowOffsetY: 2,
            shadowColor: am5.color(0x000000)
        });

        // Hover Effect
        series.slices.template.states.create("hover", {
            scale: 1.03,
            shadowOpacity: 0.2
        });

        // Animation State
        series.states.create("hidden", {
            endAngle: -90
        });

        // Data
        series.data.setAll([{
                category: "LA Required",
                value: <?= isset($laRequired[0]->project_count) ? $laRequired[0]->project_count : 0; ?>
            },
            {
                category: "No LA Required",
                value: <?= isset($laNotRequired[0]->project_count) ? $laNotRequired[0]->project_count : 0; ?>
            },
            {
                category: " LA Not Updated",
                value: <?= isset($laNotUpdated[0]->project_count) ? $laNotUpdated[0]->project_count : 0; ?>
            },

        ]);

        // Animation
        series.appear(1000, 100);
        chart.appear(1000, 100);

    }

    function loadChart10() {

        var root = am5.Root.new("chartdiv10");
        var textColor = applyThemeToChart(root);
        root._logo.dispose();
        root.setThemes([am5themes_Animated.new(root)]);

        var chart = root.container.children.push(
            am5xy.XYChart.new(root, {
                panX: false,
                panY: false,
                wheelX: "none",
                wheelY: "none",
                paddingLeft: 0,
                layout: root.verticalLayout
            })
        );

        chart.set("scrollbarX", am5.Scrollbar.new(root, {
            orientation: "horizontal"
        }));

        // DATA - reversed order and colors (100% green → No Progress red)
        var data = [{
                year: "100%",
                Projects: <?= isset($progress100[0]->project_count) ? $progress100[0]->project_count : 0; ?>,
                columnSettings: {
                    fill: am5.color("#188637"),
                    stroke: am5.color("#188637")
                }
            },
            {
                year: "76-99%",
                Projects: <?= isset($progress76to99[0]->project_count) ? $progress76to99[0]->project_count : 0; ?>,
                columnSettings: {
                    fill: am5.color("#2bbf5a"),
                    stroke: am5.color("#2bbf5a")
                }
            },
            {
                year: "51-75%",
                Projects: <?= isset($progress51to75[0]->project_count) ? $progress51to75[0]->project_count : 0; ?>,
                columnSettings: {
                    fill: am5.color("#84cc16"),
                    stroke: am5.color("#84cc16")
                }
            },
            {
                year: "26-50%",
                Projects: <?= isset($progress26to50[0]->project_count) ? $progress26to50[0]->project_count : 0; ?>,
                columnSettings: {
                    fill: am5.color("#e7b300"),
                    stroke: am5.color("#e7b300")
                }
            },
            {
                year: "11-25%",
                Projects: <?= isset($progress11to25[0]->project_count) ? $progress11to25[0]->project_count : 0; ?>,
                columnSettings: {
                    fill: am5.color("#ff730f"),
                    stroke: am5.color("#ff730f")
                }
            },
            {
                year: "1-10%",
                Projects: <?= isset($progress1to10[0]->project_count) ? $progress1to10[0]->project_count : 0; ?>,
                columnSettings: {
                    fill: am5.color("#f44336"),
                    stroke: am5.color("#f44336")
                }
            },
            {
                year: "No Progress",
                Projects: <?= isset($noProgress[0]->project_count) ? $noProgress[0]->project_count : 0; ?>,
                columnSettings: {
                    fill: am5.color("#e71d1d"),
                    stroke: am5.color("#e71d1d")
                }
            }
        ];

        var xRenderer = am5xy.AxisRendererX.new(root, {
            minorGridEnabled: true,
            minGridDistance: 60
        });
        xRenderer.grid.template.setAll({
            location: 1
        });

        var xAxis = chart.xAxes.push(
            am5xy.CategoryAxis.new(root, {
                categoryField: "year",
                renderer: xRenderer,
                tooltip: am5.Tooltip.new(root, {})
            })
        );
        xAxis.data.setAll(data);

        var yAxis = chart.yAxes.push(
            am5xy.ValueAxis.new(root, {
                min: 0,
                extraMax: 0.1,
                renderer: am5xy.AxisRendererY.new(root, {
                    strokeOpacity: 0.1
                })
            })
        );

        var series1 = chart.series.push(
            am5xy.ColumnSeries.new(root, {
                name: "Projects",
                xAxis: xAxis,
                yAxis: yAxis,
                valueYField: "Projects",
                categoryXField: "year",
                tooltip: am5.Tooltip.new(root, {
                    pointerOrientation: "horizontal",
                    labelText: "{categoryX}: {valueY} Projects"
                })
            })
        );

        series1.columns.template.setAll({
            tooltipY: am5.percent(10),
            templateField: "columnSettings",
            width: am5.percent(60),
            cornerRadiusTL: 12,
            cornerRadiusTR: 12,
            strokeOpacity: 0
        });

        series1.bullets.push(function() {
            return am5.Bullet.new(root, {
                locationY: 1,
                sprite: am5.Label.new(root, {
                    text: "{valueY}",
                    fill: am5.color(0xffffff),
                    centerX: am5.p50,
                    centerY: am5.p100,
                    fontSize: 11,
                    fontWeight: "600",
                    populateText: true
                })
            });
        });

        series1.data.setAll(data);

        chart.set("cursor", am5xy.XYCursor.new(root, {
            behavior: "none"
        }));

        chart.appear(1000, 100);
        series1.appear();
    }

    function loadChart26() {

        var root = am5.Root.new("chartdiv26");
        var textColor = applyThemeToChart(root);
        root._logo.dispose();
        root.setThemes([am5themes_Animated.new(root)]);

        var chart = root.container.children.push(
            am5xy.XYChart.new(root, {
                panX: false,
                panY: false,
                wheelX: "none",
                wheelY: "none",
                paddingLeft: 0,
                layout: root.verticalLayout
            })
        );

        chart.set("scrollbarX", am5.Scrollbar.new(root, {
            orientation: "horizontal"
        }));

        // DATA - using correct diff variables
        var data = [{
                year: "On Track",
                Projects: <?= isset($noDifference[0]->project_count) ? $noDifference[0]->project_count : 0; ?>,
                columnSettings: {
                    fill: am5.color("#188637"),
                    stroke: am5.color("#188637")
                }
            },
            {
                year: "1-10%",
                Projects: <?= isset($diff1to10[0]->project_count) ? $diff1to10[0]->project_count : 0; ?>,
                columnSettings: {
                    fill: am5.color("#84cc16"),
                    stroke: am5.color("#84cc16")
                }
            },
            {
                year: "11-25%",
                Projects: <?= isset($diff11to25[0]->project_count) ? $diff11to25[0]->project_count : 0; ?>,
                columnSettings: {
                    fill: am5.color("#e7b300"),
                    stroke: am5.color("#e7b300")
                }
            },
            {
                year: "26-50%",
                Projects: <?= isset($diff26to50[0]->project_count) ? $diff26to50[0]->project_count : 0; ?>,
                columnSettings: {
                    fill: am5.color("#ff730f"),
                    stroke: am5.color("#ff730f")
                }
            },
            {
                year: "51-75%",
                Projects: <?= isset($diff51to75[0]->project_count) ? $diff51to75[0]->project_count : 0; ?>,
                columnSettings: {
                    fill: am5.color("#f44336"),
                    stroke: am5.color("#f44336")
                }
            },
            {
                year: "76-100%",
                Projects: <?= isset($diff76to100[0]->project_count) ? $diff76to100[0]->project_count : 0; ?>,
                columnSettings: {
                    fill: am5.color("#e71d1d"),
                    stroke: am5.color("#e71d1d")
                }
            }
        ];

        var xRenderer = am5xy.AxisRendererX.new(root, {
            minorGridEnabled: true,
            minGridDistance: 60
        });
        xRenderer.grid.template.setAll({
            location: 1
        });

        var xAxis = chart.xAxes.push(
            am5xy.CategoryAxis.new(root, {
                categoryField: "year",
                renderer: xRenderer,
                tooltip: am5.Tooltip.new(root, {})
            })
        );
        xAxis.data.setAll(data);

        var yAxis = chart.yAxes.push(
            am5xy.ValueAxis.new(root, {
                min: 0,
                extraMax: 0.1,
                renderer: am5xy.AxisRendererY.new(root, {
                    strokeOpacity: 0.1
                })
            })
        );

        // COLUMN SERIES - valueYField must match data key "Projects"
        var series1 = chart.series.push(
            am5xy.ColumnSeries.new(root, {
                name: "Projects",
                xAxis: xAxis,
                yAxis: yAxis,
                valueYField: "Projects",
                categoryXField: "year",
                tooltip: am5.Tooltip.new(root, {
                    pointerOrientation: "horizontal",
                    labelText: "Delayed by {categoryX}: {valueY} Projects"
                })
            })
        );

        series1.columns.template.setAll({
            tooltipY: am5.percent(10),
            templateField: "columnSettings",
            width: am5.percent(60),
            cornerRadiusTL: 12,
            cornerRadiusTR: 12,
            strokeOpacity: 0
        });

        // VALUE LABELS ON BARS
        series1.bullets.push(function() {
            return am5.Bullet.new(root, {
                locationY: 1,
                sprite: am5.Label.new(root, {
                    text: "{valueY}",
                    fill: am5.color(0xffffff),
                    centerX: am5.p50,
                    centerY: am5.p100,
                    fontSize: 11,
                    fontWeight: "600",
                    populateText: true
                })
            });
        });

        series1.data.setAll(data);

        chart.set("cursor", am5xy.XYCursor.new(root, {
            behavior: "none"
        }));

        chart.appear(1000, 100);
        series1.appear();
    }
</script>