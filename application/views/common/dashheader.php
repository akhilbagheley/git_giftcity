<?php
if (!$this->session->userdata('newcv_user_id')) {
    header("Location: " . base_url('login/logout'));
    exit();
}

$target = new DateTime("2028-04-09");
$today = new DateTime();         // current date
$today->modify('-1 day');        // one day before today
$interval = $target->diff($today);

?>



<div id="page-loader" style="display: none;">
    <div class="loading">
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
    </div>
    <span class="loading-text typing-text">Loading... Please Wait</span>
</div>

<div class="header-sticky">
    <div class="se-pre-con" style="display: none;"></div>
    <div class="top-bar-accessibility">
        <div class="container-fluid">
            <div class="top-header-ct">
                <div class="marquee-container  " id="marqueeContainer">
                    <!-- <div class="marquee running" id="marqueeText">
                        <div class="marquee-line"><span class="daysCounter"><?= $interval->days ?></span> Days Remaining to Simhasth 2028</div>
                        <div class="marquee-line"><span class="daysCounter"><?= $interval->days ?></span> Days Remaining to Simhasth 2028</div>
                        <div class="marquee-line"><span class="daysCounter"><?= $interval->days ?></span> Days Remaining to Simhasth 2028</div>
                        <div class="marquee-line"><span class="daysCounter"><?= $interval->days ?></span> Days Remaining to Simhasth 2028</div>
                        <div class="marquee-line"><span class="daysCounter"><?= $interval->days ?></span> Days Remaining to Simhasth 2028</div>

                    </div> -->

                </div>
                <ul class="menu-accessibility">
                    <li> <a href="javascript:void(0);" class="font-decrease">A<sup>-</sup></a></li>
                    <li> <a href="javascript:void(0);" class="font-reset">A</a></li>
                    <li> <a href="javascript:void(0);" class="font-increase">A<sup>+</sup></a></li>
                    <!-- Theme Submenu -->
                    <li class="theme-submenu">
                        <a href="javascript:void(0);"><i class="bi bi-circle-half"></i>Theme</a>
                        <ul class="submenu-list">
                            <li><a href="javascript:void(0);" class="theme-light"><i class="bi bi-brightness-high-fill"></i>Light Theme</a></li>
                            <li><a href="javascript:void(0);" class="theme-dark"><i class="bi bi-moon-stars-fill"></i> Dark Theme</a></li>
                        </ul>
                    </li>
                    <li> <a class="" href="<?php echo base_url('master/switchLang/english'); ?>">English</a></li>
                    <!-- <li> <a class="" href="<?php echo base_url('master/switchLang/hindi'); ?>">हिन्दी</a></li> -->
                    <!-- <li> <a class="" href="<?php echo base_url('master/switchLang/gujrati'); ?>">ગુજરાતી </a></li> -->
                </ul>
            </div>
        </div>
    </div>

    <div class="top-header-dpt">

        <div class="mp-logo-box pl-1">
            <span class="mp-logo"><img src="<?= base_url('/assets/public/images/GIFT-CITY-LOGO.webp') ?>" class="guj-India-Logo" /></span>
            <h1 class="dept-name"><?php echo $this->lang->line('gov_name'); ?></h1>
        </div>
        <h2 class="dept-title-text"><?= $this->lang->line('project_name_tittle'); ?>
            <span class="dept-sub-text"><?= $this->lang->line('project_sub_name'); ?></span>
        </h2>
        <div class="cm-pm-logo">
            <img src="<?= base_url('new_assets/images/pm-cm.png') ?>" alt="cm-pm" />
        </div>
    </div>
    <!-- Mobile Back button Arrow -->

    <?php
    if (!empty($this->session->userdata('LoginBy')) && $this->session->userdata('LoginBy') == 'MobileApp') { ?>

    <?php  } else { ?>

        <div class="mobile-module-title">
            <div class="left-p-header">
                <a href="javascript:void(0);" onclick="history.back()"><i class="fas fa-arrow-left"></i></a>
                <h3 class="mobile-indent-header"> <?= $this->lang->line('project_name_tittle'); ?><span><?= $this->lang->line('project_sub_name'); ?></span> </h3>
            </div>
            <a href="<?= base_url('login/logout'); ?>" class="logout-link">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>

    <?php } ?>


    <?php
    $segment1 = $this->uri->segment(1);
    $segment2 = $this->uri->segment(2);
    $segment3 = $this->uri->segment(3);
    // die();
    $home = '';
    $momrecords = '';
    $dashboard = '';
    $dashboard2 = '';
    $add_update_project_plan = '';
    $update_progress = '';
    $masters = '';
    $ats = '';
    $project_list = '';
    $invoice_management = '';
    if ($segment2 == "createmeetingschedule" || $segment2 == "useractivitylist") {
        $home = ' active';
    }
    if ($segment2 == "viewrod") {
        $momrecords = ' active';
    }
    if ($segment2 == "projectreportingtimeline" || $segment2 == "dashboardreporting" || $segment1 == "progressBuilder") {
        $dashboard = ' active';
    }

    if ($segment2 == "project_list") {
        $project_list = ' active';
    }

    if ($segment2 == "csDashboard") {
        $dashboard2 = ' active';
    }
    if ($segment2 == "edittasklist" || $segment2 == "edittaskview") {
        $add_update_project_plan = ' active';
    }
    if ($segment2 == "editactivity" || $segment2 == "DashboardTasksActivityListing") {
        $update_progress = ' active';
    }
    if ($segment2 == "insertAndUpdateUserData" || $segment2 == "stage" || $segment2 == "agencies" || $segment2 == "manage_milestone") {
        $masters = ' active';
    }

    if ($segment1 == "tts") {
        $ats = ' active';
    }
    if ($segment1 == "ProjectInvoice" || $segment1 == "ProjectInvoice") {
        $invoice_management = ' active';
    }
    ?>

    <div class="topnav mobileNavMenu">
        <div class="menu-bar-sec">
            <nav class="navbar navbar-dark navbar-expand-lg topnav-menu">
                <button class="navbar-toggler" type="button" data-toggle="collapse"
                    data-target="#topnav-menu-content" aria-controls="topnav-menu-content" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="topnav-menu-content">
                    <div class="navbar-scrollbar">
                        <ul class="navbar-nav" id="listNavBarOptions">
                            <li class="nav-item slider-list">
                                <a class="nav-link" id="hamburgerMenuBtn" href="javascript:void(0);">
                                    <i class="fas fa-bars"></i>
                                    <span key="t-ui-elements"><?= $this->lang->line('menu'); ?></span>
                                </a>
                            </li>
                            <li class="nav-item d-none slider-list <?php echo $home; ?>">
                                <a class="nav-link" href="<?= base_url('dashboard/home'); ?>" id="topnav-uielement">
                                    <i class="bx bx-home-circle mr-2"></i>
                                    <span key="t-ui-elements"><?= $this->lang->line('menu_home'); ?></span>
                                </a>
                            </li>
                            <?php
                            $accessMenu = userPermissionAllMenue();
                            ?>
                            <?php if ((!empty($accessMenu)) && ($accessMenu->officer_dashboard_menu == 1 || $accessMenu->officer_dashboard == 1 || $accessMenu->cm_dashboard == 1 || $accessMenu->ps_dashboard || $accessMenu->simhasth_fund_dashboard || $accessMenu->atr_dashboard == 1)) { ?>
                                <li class="nav-item dropdown slider-list">
                                    <a class="nav-link dropdown-toggle arrow-none" href="javascript:void(0);" id="topnav-dashboard-first" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fa fa-tachometer-alt"></i><span key="t-dashboards"><?= $this->lang->line('menu_dashboard'); ?></span>
                                        <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-dashboard-first">

                                        <?php if ((!empty($accessMenu)) && ($accessMenu->officer_dashboard_menu == 1)) { ?>
                                            <a href="<?= base_url('MdDashboard') ?>" class="dropdown-item" key="t-default">
                                                MD Dashboard</a>

                                            <a href="<?= base_url('PrimaryDashboard') ?>" class="dropdown-item" key="t-default">

                                                <?= $this->lang->line('menu_dashboard'); ?></a>

                                            <a href="<?= base_url('summarydashboard') ?>" class="dropdown-item" key="t-default">
                                                <?= $this->lang->line('menu_actionable_dashboard'); ?></a>
                                        <?php } ?>


                                        <?php if ((!empty($accessMenu)) && ($accessMenu->atr_dashboard == 1)) { ?>
                                            <a href="<?= base_url('ATRDashboard/index') ?>" class="dropdown-item" key="t-default"><?= $this->lang->line('inspection_dashboard'); ?></a>
                                        <?php } ?>
                                        <a href="<?= base_url('ProjectInspectionReview') ?>" class="dropdown-item" key="t-default">Inspection Review</a>

                                    </div>
                                </li>
                            <?php } ?>

                            <?php
                            if ((!empty($accessMenu)) && ($accessMenu->view_map == 1 || $this->session->userdata('cv_user_id') == 1)) { ?>
                                <li class="nav-item slider-list <?php echo $dashboard; ?>">
                                    <a class="nav-link" href="<?= base_url('Map') ?>" id="topnav-uielement">
                                        <i class="bx bx-tone mr-2"></i>
                                        <span key="t-ui-elements"><?= $this->lang->line('map'); ?></span>
                                    </a>
                                </li>
                            <?php } ?>

                            <?php
                            $canViewProjectList = !empty($accessMenu) && ($accessMenu->project_list == 1 || $this->session->userdata('cv_user_id') == 1);
                            $canManageProjects = !empty($accessMenu) && (
                                $accessMenu->add_project == 1 ||
                                $accessMenu->update_project == 1 ||
                                $accessMenu->add_project_approval == 1 ||
                                $accessMenu->add_project_detailed_report == 1 ||
                                $accessMenu->add_project_land_acquisition == 1 ||
                                $accessMenu->add_project_tech_adminstrative == 1 ||
                                $accessMenu->add_project_tender == 1 ||
                                $accessMenu->add_project_work_process == 1 ||
                                $accessMenu->add_fund_breakup == 1 ||
                                $accessMenu->add_project_dependencies == 1 ||
                                $accessMenu->add_project_contact_info == 1 ||
                                $accessMenu->add_project_location_coordinate == 1 ||
                                $accessMenu->add_project_oth_dependencies == 1
                            );
                            ?>
                            <?php if ($canViewProjectList || $canManageProjects) { ?>
                                <li class="nav-item dropdown slider-list <?= ($segment2 == 'project_list' || $segment2 == 'insertAndUpdateProjectData') ? 'active' : ''; ?>">
                                    <a class="nav-link dropdown-toggle arrow-none" href="javascript:void(0);" id="topnav-monitoring" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="bx bx-desktop mr-2"></i>
                                        <span key="t-ui-elements"><?= $this->lang->line('menu_monitoring'); ?></span>
                                        <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-monitoring">
                                        <?php if ($canViewProjectList) { ?>
                                            <a href="<?= base_url('master/Project_list') ?>" class="dropdown-item" key="t-default">
                                                <i class="fas fa-list-check mr-2"></i><?= $this->lang->line('project_list'); ?>
                                            </a>
                                        <?php } ?>
                                        <?php if ($canManageProjects) { ?>
                                            <a href="<?= base_url('master/projects') ?>" class="dropdown-item" key="t-default">
                                                <i class="bx bx-desktop mr-2"></i><?= $this->lang->line('menu_monitoring'); ?>
                                            </a>
                                        <?php } ?>
                                    </div>
                                </li>
                            <?php } ?>

                            <?php if (!empty($accessMenu) && ($accessMenu->add_update_project_plan == 1 || $accessMenu->update_physical_progress == 1)) { ?>
                                <li class="nav-item dropdown slider-list <?= ($segment2 == 'add_project_plan' || ($segment2 == 'projectprogress' && empty($_GET['page']))) ? 'active' : ''; ?>">
                                    <a class="nav-link dropdown-toggle arrow-none" href="javascript:void(0);" id="topnav-project-plan-progress" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fas fa-tasks mr-2"></i>
                                        <span key="t-ui-elements">Project Plan &amp; Progress</span>
                                        <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-project-plan-progress">
                                        <?php if ($accessMenu->add_update_project_plan == 1) { ?>
                                            <a href="<?= base_url('taskactivity/add_project_plan') ?>" class="dropdown-item">
                                                <i class="fas fa-tasks mr-2"></i><?= $this->lang->line('add_update_project_plan'); ?>
                                            </a>
                                        <?php } ?>
                                        <?php if ($accessMenu->update_physical_progress == 1) { ?>
                                            <a href="<?= base_url('taskactivity/projectprogress'); ?>" class="dropdown-item">
                                                <i class="bi bi-hourglass-bottom mr-2"></i>Update Physical Progress
                                            </a>
                                        <?php } ?>
                                    </div>
                                </li>
                            <?php } ?>

                            <?php if (!empty($accessMenu) && ($accessMenu->view_report == 1 || $accessMenu->download_report == 1)) { ?>
                                <li class="nav-item dropdown slider-list">
                                    <a class="nav-link dropdown-toggle arrow-none" href="javascript:void(0);" id="topnav-reports" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="far fa-file mr-2"></i>
                                        <span key="t-ui-elements"><?= $this->lang->line('menu_reports'); ?></span>
                                        <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu dropdown-scroll reports-dropdown-menu" aria-labelledby="topnav-reports">
                                        <a href="<?= base_url('Reports/by_department'); ?>" class="dropdown-item"><?= $this->lang->line('menu_by_department'); ?></a>
                                        <a href="<?= base_url('ReportsSection/MinisterialCommitteeDevelopmentWorkStatus'); ?>" class="dropdown-item"><?= $this->lang->line('aa_tender_work_order_status'); ?></a>
                                        <a href="<?= base_url('ReportsSection/DepartmentWiseProjectSummaryReport'); ?>" class="dropdown-item"><?= $this->lang->line('project_status_wise_summary_report'); ?></a>
                                        <a href="<?= base_url('ReportsSection/ProjectSummaryReport'); ?>" class="dropdown-item"><?= $this->lang->line('project_in_a_summary_report'); ?></a>
                                        <a href="<?= base_url('ReportsSection/ProjectAddedLastUpdated'); ?>" class="dropdown-item"><?= $this->lang->line('project_added_last_updated'); ?></a>
                                        <a href="<?= base_url('ReportsSection/ProjectLastRemark'); ?>" class="dropdown-item"><?= $this->lang->line('project_last_remark'); ?></a>
                                        <?php if ($this->session->userdata('cv_user_id') == 1) { ?>
                                            <a href="<?= base_url('ReportsSection/LastLoginReport'); ?>" class="dropdown-item"><?= $this->lang->line('last_login_report'); ?></a>
                                        <?php } ?>
                                        <a href="<?= base_url('ReportsSection/DailyReport'); ?>" class="dropdown-item"><?= $this->lang->line('daily_report'); ?></a>
                                        <a href="<?= base_url('PMISReport/PhotoCount'); ?>" class="dropdown-item"><?= $this->lang->line('photo_count'); ?></a>
                                        <a href="<?= base_url('PMISReport/ProjectPlanStatus'); ?>" class="dropdown-item"><?= $this->lang->line('project_plan_status'); ?></a>
                                        <a href="<?= base_url('PMISReport/DailyStatusReport'); ?>" class="dropdown-item"><?= $this->lang->line('daily_status_report_summary'); ?></a>
                                        <a href="<?= base_url('Mediareport/index'); ?>" class="dropdown-item"><?= $this->lang->line('document_report'); ?></a>
                                        <a href="<?= base_url('Attendance'); ?>" class="dropdown-item"><?= $this->lang->line('site_visit_attendance_report'); ?></a>
                                        <a href="<?= base_url('ReportPMIS/projectInspectionSummary'); ?>" class="dropdown-item"><?= $this->lang->line('project_inspection_summary'); ?></a>
                                        <a href="<?= base_url('ReportPMIS/officerInspectionSummary'); ?>" class="dropdown-item"><?= $this->lang->line('officer_inspection_summary'); ?></a>
                                        <a href="<?= base_url('ProgressSummary'); ?>" class="dropdown-item"><?= $this->lang->line('project_progress_summary'); ?></a>
                                        <a href="<?= base_url('PMISReport/ProjectProgressHistory'); ?>" class="dropdown-item"><?= $this->lang->line('project_progress_history'); ?></a>
                                        <a href="<?= base_url('PMISReport/TimeLineExceedProject'); ?>" class="dropdown-item"><?= $this->lang->line('timeline_exceed_project'); ?></a>
                                        <a href="<?= base_url('PMISReport/ProjectFinanceReport'); ?>" class="dropdown-item"><?= $this->lang->line('project_finances'); ?></a>
                                        <!-- <a href="<?= base_url('PMISReport/UrbanSimhasthReview'); ?>" class="dropdown-item"><?= $this->lang->line('acs_review_ppt_format'); ?></a> -->
                                    </div>
                                </li>
                            <?php } ?>


                            <?php if (!empty($accessMenu) && $accessMenu->add_project_review_menu == 1) { ?>
                                <li class="nav-item dropdown slider-list">
                                    <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-project-review"
                                        role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fas fa-check-circle mr-2"></i>
                                        <span key="t-project-review"><?= $this->lang->line('project_review'); ?></span>
                                        <div class="arrow-down"></div>
                                    </a>

                                    <div class="dropdown-menu" aria-labelledby="topnav-project-review">
                                        <!-- Pehla Menu Item -->
                                        <a href="<?= base_url('projectReview'); ?>" class="dropdown-item" key="t-review-list">
                                            <?= $this->lang->line('project_review_v1'); ?>
                                        </a>

                                        <!-- Doosra Menu Item -->
                                        <a href="<?= base_url('projectReviewV2'); ?>" class="dropdown-item" key="t-add-review">
                                            <?= $this->lang->line('project_review_v2'); ?>
                                        </a>
                                    </div>
                                </li>
                            <?php } ?>

                            <?php if ((!empty($accessMenu)) && ($accessMenu->create_tts_task == 1 || $accessMenu->update_tts_task == 1 || $accessMenu->delete_tts_task == 1)) { ?>
                                <?php if (isset($_GET['page'])) {
                                    $page = @$_GET['page'];
                                } else {
                                    $page = '';
                                } ?>
                                <li
                                    class="nav-item dropdown d-none slider-list <?php if ((@$this->uri->segment(2) == 'projectprogress') && (@$page == 'assigntts')) {
                                                                                    echo ' active';
                                                                                } ?> <?php echo $ats; ?>">
                                    <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-dashboard"
                                        role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fas fa-user-cog mr-2"
                                            style="  font-size: 11px; margin-top: 3px;"></i><span key="t-dashboards"
                                            title="Task Tracking System"><?= $this->lang->line('menu_ats'); ?></span>
                                        <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-dashboard">
                                        <?php if (isset($accessMenu) && !empty($accessMenu) && $accessMenu->create_tts_task == 1) { ?>
                                            <a href="<?= base_url('taskactivity/projectprogress?page=assigntts'); ?>"
                                                class="dropdown-item" key="t-default"><?= $this->lang->line('menu_create_assign_ticket'); ?></a>
                                        <?php } ?>
                                        <?php if (isset($accessMenu) && !empty($accessMenu) && ($accessMenu->update_tts_task == 1 || $accessMenu->delete_tts_task == 1)) { ?>
                                            <a target="" href="<?= base_url('tts/task/ttstaskslist'); ?>" class="dropdown-item"
                                                key="t-default"><?= $this->lang->line('menu_manage_existing_ticket'); ?></a>
                                        <?php } ?>

                                    </div>
                                </li>
                            <?php } ?>

                            <?php if ((!empty($accessMenu)) && ($accessMenu->add_update_invoice == 1 || $accessMenu->approve_reject_invoice == 1)) { ?>
                                <li class="nav-item dropdown d-none  slider-list <?php echo $invoice_management; ?>">
                                    <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-dashboard" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="bx bx-info-circle mr-2"></i><span key="t-dashboards"><?= $this->lang->line('invoice'); ?></span>
                                        <div class="arrow-down"></div>
                                    </a>

                                    <div class="dropdown-menu" aria-labelledby="topnav-dashboard">
                                        <a href="<?= base_url('ProjectFund/milestone') ?>" class="dropdown-item text-nowrap" key="t-saas"><?= $this->lang->line('add_update_payment_milestone'); ?></a>
                                        <a href="<?= base_url('/ProjectInvoice') ?>" class="dropdown-item text-nowrap" key="t-saas"><?= $this->lang->line('create_invoice'); ?></a>
                                    </div>

                                </li>
                            <?php } ?>
                            <li class="nav-item mobileMenuTab d-none">
                                <a class="nav-link" href="<?= base_url('notification'); ?>" id="topnav-uielement">
                                    <i class="bx bx-bell mr-2"></i>
                                    <span key="t-notifications"> Notifications</span>
                                    <span class="badge badge-danger badge-pill"
                                        style="color: #fff"><?= notificationCount($this->session->userdata('cv_user_id')) ?></span>
                                </a>
                            </li>
                            <li class="nav-item mobileMenuTab d-none">
                                <a class="nav-link" href="<?= base_url('chat') ?>" id="topnav-uielement">
                                    <i class="bx bx-chat mr-2"></i>
                                    <span key="t-ui-chat"> Chat</span>
                                    <span class="badge badge-danger badge-pill"
                                        style="color: #fff"><?= user_unread_chat_count($this->session->userdata('cv_user_id')); ?></span>
                                </a>
                            </li>
                            <li class="nav-item mobileMenuTab d-none">
                                <a class="nav-link"
                                    href="<?= base_url('Usersmaster/insertAndUpdateUserData/' . encrypt($this->session->userdata('cv_user_id'))); ?>"
                                    id="topnav-uielement">
                                    <i class="bx bx-user mr-2"></i>
                                    <span key="t-profile"><?= $this->lang->line('menu_profile'); ?></span>
                                </a>
                            </li>
                            <li class="nav-item mobileMenuTab d-none">
                                <a class="nav-link" href="<?= base_url('login/logout'); ?>" id="topnav-uielement">
                                    <i class="bx bx-power-off mr-2"></i>
                                    <span key="t-logout"><?= $this->lang->line('menu_logout'); ?></span>
                                </a>
                            </li>
                        </ul>
                        <div class="nav-buttons  d-none" id="nav-buttons" style="display: none;">
                            <button id="prev" class="prev__btn" style="display: none;"><i class="fas fa-chevron-left"></i> <small>Back</small></button>
                            <button class="next__btn" id="next"> <small>More</small><i class="fas fa-chevron-right"></i></button>
                        </div>
                    </div>

                    <div class="ml-auto webMenuTab header-navbar-right">
                        <?php if ((!empty($accessMenu)) && ($accessMenu->add_stage == 1 || $accessMenu->update_stage == 1 || $accessMenu->add_agency == 1 || $accessMenu->update_agency == 1 || $accessMenu->add_project == 1 || $accessMenu->add_user == 1 || $accessMenu->update_user == 1 || $accessMenu->add_update_milestone == 1 || $accessMenu->add_category == 1 || $accessMenu->update_category == 1 || $accessMenu->delete_category == 1)) { ?>
                            <?php if ($accessMenu->add_agency == 1 || $accessMenu->update_agency == 1) { ?>
                                <div class="dropdown d-inline-block  webMenuTab master-admin-btn d-none">
                                    <a href="<?= base_url('master/agencies'); ?>" class="menu-icon-link header-action theme-toggle" title="Master Admin">
                                        <i class="fa-solid fa-shield-halved"></i><span class="master-menu-text">Admin</span>
                                    </a>
                                </div>
                            <?php } ?>
                        <?php } ?>

                        <div class="dropdown d-inline-block webMenuTab">
                            <button type="button" class="btn header-item noti-icon waves-effect"
                                id="page-header-notifications-dropdown" data-toggle="dropdown" aria-haspopup="true"
                                aria-expanded="false">
                                <i class="bx bx-bell bx-tada" style="color: #fff"></i>
                                <span class="badge badge-danger badge-pill"
                                    style="color: #fff"><?= notificationCount($this->session->userdata('cv_user_id')) ?></span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right p-0"
                                aria-labelledby="page-header-notifications-dropdown">
                                <div class="p-3">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h6 class="m-0" key="t-notifications"> <?= $this->lang->line('notifications'); ?> </h6>
                                        </div>
                                        <!-- <div class="col-auto">
                                        <a href="<?= base_url('notification'); ?>" class="small" key="t-view-all"> View All</a>
                                          </div> -->
                                    </div>
                                </div>
                                <div class="notificationsCls" data-simplebar
                                    style="max-height: 230px;overflow-y:scroll !important;" class="p-3">

                                    <?php
                                    $user_unread_notification = (user_notification($this->session->userdata('cv_user_id'), '0', 5));
                                    if (!empty($user_unread_notification)) {
                                        foreach ($user_unread_notification as $notification) { ?>

                                            <a href="#" class="text-reset notification-item">
                                                <div class="media">

                                                    <div class="media-body">
                                                        <a href="<?= base_url('notification?id=' . $notification->notification_id); ?>">
                                                            <h6 class="mt-0 mb-1" key="t-your-order">
                                                                <?= $notification->user_full_name . ', ' . $notification->user_designation . ' ' . $notification->notification_message; ?>
                                                                <?php if ($notification->project_id != '' || $notification->project_id != 0) {
                                                                    $notification_projects = notification_projects($notification->project_id);
                                                                    echo 'in project - ' . $notification_projects->project_title;
                                                                }
                                                                ?> </h6>
                                                        </a>
                                                        <div class="font-size-12 text-muted">

                                                            <p class="mb-0"><i class="mdi mdi-clock-outline"></i> <span
                                                                    key="t-min-ago"><?= date('d-m-y h:i A', strtotime($notification->created_on)); ?>
                                                                </span></p>

                                                        </div>
                                                    </div>
                                                </div>
                                            </a>

                                        <?php  }
                                    } else { ?>
                                        <span class="head_notification"><?= $this->lang->line('no_new_notification'); ?></span>
                                    <?php  } ?>
                                </div>
                                <div class="p-2 border-top">
                                    <a class="btn btn-sm btn-link font-size-14 btn-block text-center viewallNotif"
                                        href="<?= base_url('notification'); ?>">
                                        <i class="mdi mdi-arrow-right-circle mr-1"></i> <span key="t-view-more"><?= $this->lang->line('view_all_notifications'); ?></span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="dropdown d-inline-block webMenuTab">
                            <a href="<?= base_url('chat'); ?>" class="btn header-item noti-icon waves-effect"
                                id="page-header-notifications-dropdown">
                                <i class="bx bx-chat bx-tada" style="color: #fff"></i>
                                <span class="badge badge-danger badge-pill"
                                    style="color: #fff"><?= user_unread_chat_count($this->session->userdata('cv_user_id')); ?></span>
                            </a>
                        </div>
                        <div class="dropdown d-inline-block webMenuTab">
                            <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <?php
                                $userDetails = getUserDetailsByUserId($this->session->userdata('cv_user_id'));
                                if ($userDetails->user_image != '') { ?>
                                    <img class="rounded-circle header-profile-user"
                                        src="<?= base_url('uploads/profile/' . $userDetails->user_image); ?>" onerror="this.onerror=null;this.src='<?= base_url('assets/public/images/user.jpg'); ?>';" alt="Header Avatar">
                                <?php  } else { ?>
                                    <img class="rounded-circle header-profile-user"
                                        src="<?= base_url('assets/public/images/user.jpg'); ?>" onerror="this.onerror=null;this.src='<?= base_url('assets/public/images/user.jpg'); ?>';" alt="Header Avatar">
                                <?php } ?>
                                <i class="mdi mdi-chevron-down d-none d-xl-inline-block" style="color: #fff"></i>
                            </button>

                            <div class="dropdown-menu dropdown-menu-right">

                                <a class="dropdown-item"
                                    href="#">
                                    <span> <b> <?= $this->lang->line('welcome'); ?> </b><br><?= @$_SESSION['cv_user_full_name'] . ', <br>' . getDesignationNameById(@$_SESSION['user_designation_id']) . ',<br>' . getAgencyNameByUserId(@$_SESSION['cv_user_id']); ?></span>
                                    <a>

                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item"
                                            href="<?= base_url('Usersmaster/insertAndUpdateUserData/' . encrypt($this->session->userdata('cv_user_id'))); ?>"><i
                                                class="bx bx-user font-size-16 align-middle mr-1"></i> <span
                                                key="t-profile"><?= $this->lang->line('menu_profile'); ?></span></a>

                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item text-danger" href="<?= base_url('login/logout'); ?>"><i
                                                class="bx bx-power-off font-size-16 align-middle mr-1 text-danger"></i> <span
                                                key="t-logout"><?= $this->lang->line('menu_logout'); ?></span></a>
                            </div>
                        </div>
                    </div>



                </div>
            </nav>
        </div>
    </div>


    <!-- Sidebar Menu List Items -->
    <div class="dashboard-sidebar-wrapper" id="mobileSideBarNavigation" style="display: none;">
        <div class="sidebar-overlay sidebar-close-btn"></div>
        <div class="sidebar-menu-wrapper custom_scrollbar">
            <div class="sidebar-header-top">
                <h2 class="sidebar-header-title"><?= $this->lang->line('menu_bar'); ?></h2>
                <span class="sidebar-close-btn"><i class="fas fa-times"></i></span>
            </div>
            <ul class="hamburger-menu navbar-list">

                <?php
                $accessMenu = userPermissionAllMenue();
                ?>
                <?php if ((!empty($accessMenu)) && ($accessMenu->officer_dashboard_menu == 1 || $accessMenu->officer_dashboard == 1 || $accessMenu->cm_dashboard == 1 || $accessMenu->ps_dashboard || $accessMenu->simhasth_fund_dashboard || $accessMenu->atr_dashboard == 1)) { ?>
                    <li class="dropdown <?php echo $dashboard; ?>">
                        <a href="javascript:void(0)">
                            <span class="menu-icon"><i class="fas fa-tachometer-alt"></i></span>
                            <?= $this->lang->line('menu_dashboard'); ?>
                            <span class="arrow-dropdown"><i class="fas fa-chevron-down"></i></span>
                        </a>
                        <ul class="hamburger-submenu">
                            <?php if ($accessMenu->officer_dashboard_menu == 1) { ?>
                                <li><a href="<?= base_url('MdDashboard'); ?>"><span class="more-m-icon"><i class="fas fa-chart-line"></i></span>MD Dashboard</a></li>
                                <li><a href="<?= base_url('PrimaryDashboard'); ?>"><span class="more-m-icon"><i class="fas fa-tachometer-alt"></i></span><?= $this->lang->line('menu_dashboard'); ?></a></li>
                                <li><a href="<?= base_url('summarydashboard'); ?>"><span class="more-m-icon"><i class="fas fa-chart-pie"></i></span><?= $this->lang->line('menu_actionable_dashboard'); ?></a></li>
                            <?php } ?>
                            <?php if ($accessMenu->atr_dashboard == 1) { ?>
                                <li><a href="<?= base_url('ATRDashboard/index'); ?>"><span class="more-m-icon"><i class="fas fa-search"></i></span><?= $this->lang->line('inspection_dashboard'); ?></a></li>
                            <?php } ?>
                            <li><a href="<?= base_url('ProjectInspectionReview'); ?>"><span class="more-m-icon"><i class="fas fa-clipboard-list"></i></span>Inspection Review</a></li>
                        </ul>
                    </li>
                <?php } ?>


                <?php if ((!empty($accessMenu)) && ($accessMenu->add_stage == 1 || $accessMenu->update_stage == 1 || $accessMenu->add_agency == 1 || $accessMenu->update_agency == 1 || $accessMenu->add_project == 1 || $accessMenu->add_user == 1 || $accessMenu->update_user == 1 || $accessMenu->add_update_milestone == 1 || $accessMenu->add_category == 1 || $accessMenu->update_category == 1 || $accessMenu->delete_category == 1)) { ?>
                    <li class="dropdown">
                        <a href="javascript:void(0)"><span class="menu-icon"><i class="fas fa-users-cog"></i></span><?= $this->lang->line('menu_master'); ?> <span class="arrow-dropdown"><i class="fas fa-chevron-down"></i></span></a>
                        <ul class="hamburger-submenu">
                            <?php if ($accessMenu->add_agency == 1 || $accessMenu->update_agency == 1) { ?>
                                <li>
                                    <a href="<?= base_url('master/agencies'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-building"></i></span> <?= $this->lang->line('menu_manage_agency'); ?>
                                    </a>
                                </li>
                            <?php } ?>

                            <?php if ($accessMenu->add_user == 1 || $accessMenu->update_user == 1) { ?>
                                <li>
                                    <a href="<?= base_url('master/users'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-users"></i></span> <?= $this->lang->line('menu_manage_user'); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= base_url('usersmaster/UserDistrictMapping'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-layer-group"></i></span> Inspection Users
                                    </a>
                                </li>
                            <?php } ?>

                            <?php if ($accessMenu->add_stage == 1 || $accessMenu->update_stage == 1) { ?>
                                <li>
                                    <a href="<?= base_url('master/stage'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-tags"></i></span> <?= $this->lang->line('menu_manage_stage'); ?>
                                    </a>
                                </li>
                            <?php } ?>

                            <?php if ($accessMenu->add_category == 1 || $accessMenu->update_category == 1 || $accessMenu->delete_category == 1) { ?>
                                <li>
                                    <a href="<?= base_url('master/category'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-file-alt"></i></span> <?= $this->lang->line('menu_manage_category'); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= base_url('mom/ManagemomType'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-file-alt"></i></span> <?= $this->lang->line('menu_manage_mom_type'); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= base_url('master/noctype'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-vials"></i></span> <?= $this->lang->line('menu_manage_noc_type'); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= base_url('fieldtestmaster/fieldtestingCategory'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-chalkboard-teacher"></i></span> Field Testing Category
                                    </a>
                                </li>
                            <?php } ?>

                            <?php if ($this->session->userdata('cv_user_id') == 1) { ?>
                                <li>
                                    <a href="<?= base_url('training/manual'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-book-medical"></i></span> Training Manual/Category
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= base_url('training/addmanual'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-book-medical"></i></span> Training Manual/Add Manual
                                    </a>
                                </li>
                            <?php } ?>
                        </ul>
                    </li>
                <?php } ?>
                <?php if ((!empty($accessMenu)) && ($accessMenu->create_tts_task == 1 || $accessMenu->update_tts_task == 1 || $accessMenu->delete_tts_task == 1)) { ?>
                    <?php if (isset($_GET['page'])) {
                        $page = @$_GET['page'];
                    } else {
                        $page = '';
                    } ?>
                    <li class="dropdown <?php if ((@$this->uri->segment(2) == 'projectprogress') && (@$page == 'assigntts')) {
                                            echo ' active';
                                        } ?> <?php echo $ats; ?>">
                        <a href="javascript:void(0)">
                            <span class="menu-icon">
                                <i class="fas fa-ticket-alt"></i>
                            </span>
                            Request/<?= $this->lang->line('menu_ats'); ?>
                            <span class="arrow-dropdown">
                                <i class="fas fa-chevron-down"></i>
                            </span>
                        </a>

                        <ul class="hamburger-submenu" style="display: none;">
                            <?php if (isset($accessMenu) && !empty($accessMenu) && $accessMenu->create_tts_task == 1) { ?>
                                <li>
                                    <a href="<?= base_url('taskactivity/projectprogress?page=assigntts'); ?>">
                                        <span class="more-m-icon">
                                            <i class="fas fa-plus-circle"></i>
                                        </span>
                                        <?= $this->lang->line('menu_create_assign_ticket'); ?>
                                    </a>
                                </li>
                            <?php } ?>
                            <?php if (isset($accessMenu) && !empty($accessMenu) && ($accessMenu->update_tts_task == 1 || $accessMenu->delete_tts_task == 1)) { ?>

                                <li>
                                    <a href="<?= base_url('tts/task/ttstaskslist'); ?>">
                                        <span class="more-m-icon">
                                            <i class="fas fa-tasks"></i>
                                        </span>
                                        <?= $this->lang->line('menu_manage_existing_ticket'); ?>
                                    </a>
                                </li>
                            <?php } ?>



                        </ul>
                    </li>

                <?php } ?>

                <?php if ((!empty($accessMenu)) && ($accessMenu->add_tpi == 1 || $accessMenu->delete_tpi == 1 ||
                    $accessMenu->add_tp_qa_plan == 1 ||
                    $accessMenu->add_tp_qa_category == 1 ||
                    $accessMenu->add_tp_qa_map_project_cat == 1)) {  ?>
                    <li class="dropdown <?php if ((@$this->uri->segment(2) == 'listing') || (@$this->uri->segment(2) == 'manage_tpi')) {
                                            echo ' active';
                                        } ?>">
                        <a href="javascript:void(0)">
                            <span class="menu-icon">
                                <i class="fas fa-clipboard-check"></i>
                            </span>
                            <?= $this->lang->line('third_party_quality_audit'); ?>
                            <span class="arrow-dropdown">
                                <i class="fas fa-chevron-down"></i>
                            </span>
                        </a>

                        <ul class="hamburger-submenu" style="display: none;">
                            <li>
                                <a href="<?= base_url('TPI/dashboard'); ?>">
                                    <span class="more-m-icon">
                                        <i class="fas fa-tachometer-alt"></i>
                                    </span>
                                    <?= $this->lang->line('tp_quality_audit_dashboard'); ?>
                                </a>
                            </li>

                            <?php if ((!empty($accessMenu)) && ($accessMenu->add_tp_qa_plan == 1)) {  ?>

                                <li>
                                    <a href="<?= base_url('tts/task/tts_task_add_view'); ?>">
                                        <span class="more-m-icon">
                                            <i class="fas fa-clipboard-list"></i>
                                        </span>
                                        <?= $this->lang->line('tp_quality_audit_plan'); ?>
                                    </a>
                                </li>
                            <?php } ?>

                            <li>
                                <a href="<?= base_url('TPI/listing'); ?>">
                                    <span class="more-m-icon">
                                        <i class="fas fa-clipboard-list"></i>
                                    </span>
                                    <?= $this->lang->line('tp_quality_audit_listing'); ?>
                                </a>
                            </li>
                        </ul>
                    </li>


                <?php } ?>




                <?php if ($accessMenu->view_dms == 1 || $accessMenu->add_dms == 1) { ?>
                    <li><a href="<?= base_url('DMSystem'); ?>"><span class="menu-icon"><i class="fa fa-database"></i></span><?= $this->lang->line('dms_title'); ?></a></li>
                <?php } ?>

                <?php if ($accessMenu->view_mom == 1) { ?>
                    <li><a class="<?= $momrecords ?>" href="<?= base_url('mom'); ?>"><span class="menu-icon"><i class="fa fa-handshake"></i></span><?= $this->lang->line('dms_minutes_orders'); ?> </a></li>

                <?php } ?>

                <?php if ($accessMenu->view_mom == 1) { ?>
                    <li><a class="<?= $momrecords ?>" href="<?= base_url('ProjectNocDependency/nocdependencylist'); ?>"><span class="menu-icon"><i class="fa fa-network-wired"></i></span> <?= $this->lang->line('noc_dependency'); ?></a></li>
                <?php } ?>

				<?php if (!empty($accessMenu) && !empty($accessMenu->view_delay_monitoring)) { ?>
                    <li><a class="<?= $momrecords ?>" href="<?= base_url('ProjectDelayMonitring'); ?>"><span class="menu-icon"><i class="fa fa-network-wired"></i></span> <?= $this->lang->line('delay_monitiring'); ?></a></li>
				<?php } ?>

                <?php if ($accessMenu->raised_demand == 1 || $accessMenu->process_demand == 1 ||  $accessMenu->demand_view_demand_summary == 1 || $accessMenu->edit_process_demand == 1 ||  $accessMenu->delete_raised_demand == 1 ||  $accessMenu->view_demand == 1) { ?>
                    <li><a href="<?= base_url('FundDemand/FundDemandList'); ?>"><span class="menu-icon"><i class="fa fa-bullhorn"></i></span> <?= $this->lang->line('dms_demand_gen'); ?></a></li>
                <?php } ?>

                <?php if ($accessMenu->view_photo_video == 1 || $accessMenu->upload_photo_video == 1 ||  $accessMenu->edit_photo_video == 1 || $accessMenu->delete_photo_video == 1) { ?>
                    <li><a href="<?= base_url('ProjectPhotos/ProjectPhotoVideo'); ?>"><span class="menu-icon"><i class="fa fa-photo-video"></i></span> <?= $this->lang->line('project_media'); ?></a></li>
                <?php } ?>


                <?php if ($accessMenu->inspection == 1) { ?>
                    <li class="dropdown">
                        <a href="javascript:void(0)"><span class="menu-icon"><i class="fas fa-search"></i></span> <?= $this->lang->line('inspection'); ?> <span class="arrow-dropdown"><i class="fas fa-chevron-down"></i></span></a>
                        <ul class="hamburger-submenu">
                            <?php if ($accessMenu->add_new_inspection == 1) { ?>
                                <li>
                                    <a href="<?= base_url('ProjectInspection/manageAllotment'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-plus-circle"></i></span>
                                        <?= $this->lang->line('ins_add_new'); ?>
                                    </a>
                                </li>
                            <?php } ?>

                            <?php if ($accessMenu->allotted_inspection == 1) { ?>
                                <li>
                                    <a href="<?= base_url('ProjectInspection/myInspectionList'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-tasks"></i></span>
                                        <?= $this->lang->line('ins_allotted'); ?>
                                    </a>
                                </li>
                            <?php } ?>

                            <?php if ($accessMenu->submit_inspection_report == 1) { ?>
                                <li>
                                    <a href="<?= base_url('ProjectInspection/projectAssignedInspection'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-file-upload"></i></span>
                                        <?= $this->lang->line('ins_submit_report'); ?>
                                    </a>
                                </li>
                            <?php } ?>

                            <?php if ($accessMenu->project_wise_inspection_summary == 1) { ?>
                                <li>
                                    <a href="<?= base_url('ProjectInspection/projectInspectionReport'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-chart-line"></i></span>
                                        <?= $this->lang->line('ins_project_summary'); ?>
                                    </a>
                                </li>
                            <?php } ?>

                            <?php if ($accessMenu->officer_wise_inspection_summary == 1) { ?>
                                <li>
                                    <a href="<?= base_url('ProjectInspection/userwiseispectionreport'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-user-tie"></i></span>
                                        <?= $this->lang->line('ins_officer_summary'); ?>
                                    </a>
                                </li>
                            <?php } ?>

                            <?php if ($accessMenu->action_taken_inspection == 1) { ?>
                                <li>
                                    <a href="<?= base_url('ProjectInspection/actionTacking'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-clipboard-check"></i></span>
                                        <?= $this->lang->line('ins_action_taken'); ?>
                                    </a>
                                </li>
                            <?php } ?>

                            <li>
                                <a href="<?= base_url('AgencyOfficersInspection/index'); ?>">
                                    <span class="more-m-icon"><i class="fas fa-clipboard-list"></i></span>
                                    <?= $this->lang->line('ins_pmu_officer'); ?>
                                </a>
                            </li>

                            <?php if ($accessMenu->scn_menu == 1) { ?>
                                <li>
                                    <a href="<?= base_url('SoCauseNotice/index'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-exclamation-triangle"></i></span>
                                        <?= $this->lang->line('ins_scn'); ?>
                                    </a>
                                </li>
                            <?php } ?>

                            <?php if ($accessMenu->atr_dashboard == 1) { ?>
                                <li>
                                    <a href="<?= base_url('ATRDashboard/index'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-tachometer-alt"></i></span>
                                        <?= $this->lang->line('ins_dashboard'); ?>
                                    </a>
                                </li>
                            <?php } ?>
                            <li><a href="<?= base_url('ProjectInspectionReview') ?>"><span class="more-m-icon"><i class="fa fa-file-text-o"></i></span>Inspection Review</a></li>

                        </ul>
                    </li>
                <?php  } ?>

                <?php if ((!empty($accessMenu)) && $accessMenu->projectRanking == 1) { ?>
                    <li>
                        <a href="<?= base_url('ProjectRankingController'); ?>">
                            <span class="menu-icon"><i class="fa fa-photo-video"></i></span>
                            <?= $this->lang->line('menu_project_ranking'); ?>
                        </a>
                    </li>
                <?php } ?>

                <?php if ((!empty($accessMenu)) && ($accessMenu->add_invoice == 1 || $accessMenu->edit_invoice == 1 || $accessMenu->delete_invoice == 1 || $accessMenu->process_invoice == 1 || $accessMenu->invoice_dashboard == 1)) { ?>
                    <li>
                        <a href="<?= base_url('Invoice'); ?>">
                            <span class="menu-icon"><i class="fa fa-photo-video"></i></span>
                            <?= $this->lang->line('menu_invoice'); ?>
                        </a>
                    </li>
                <?php } ?>

                <?php if ($accessMenu->field_testing == 1) { ?>
                    <li class="dropdown">
                        <a href="javascript:void(0)">
                            <span class="menu-icon"><i class="fas fa-vial"></i></span>
                            <?= $this->lang->line('field_testing_title'); ?>
                            <span class="arrow-dropdown"><i class="fas fa-chevron-down"></i></span>
                        </a>
                        <ul class="hamburger-submenu">
                            <?php if ($accessMenu->allot_testing_projects == 1) { ?>
                                <li>
                                    <a href="<?= base_url('Fieldtest/manageAllotment'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-tasks"></i></span>
                                        <?= $this->lang->line('field_allot_projects'); ?>
                                    </a>
                                </li>
                            <?php } ?>
                            <?php if ($accessMenu->view_testing_allotment_report == 1) { ?>
                                <li>
                                    <a href="<?= base_url('Fieldtest/assignedTestingProject'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-clipboard-check"></i></span>
                                        <?= $this->lang->line('field_view_submit'); ?>
                                    </a>
                                </li>
                            <?php } ?>
                            <?php if ($accessMenu->testing_summary == 1) { ?>
                                <li>
                                    <a href="<?= base_url('Fieldtest/testingview'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-chart-line"></i></span>
                                        <?= $this->lang->line('field_testing_summary'); ?>
                                    </a>
                                </li>
                            <?php } ?>
                        </ul>
                    </li>
                <?php } ?>

                <?php if ($accessMenu->view_bhumipoojan == 1) { ?>
                    <li>
                        <a href="<?= base_url('BhoomipoojanAndLokarpan'); ?>">
                            <span class="menu-icon"><i class="fas fa-place-of-worship"></i></span>
                            <?= $this->lang->line('bhoomipoojan_lokarpan'); ?>
                        </a>
                    </li>
                <?php } ?>

                <?php if ($accessMenu->manuals == 1) { ?>
                    <li><a href="<?= base_url('training/manualView'); ?>"><span class="menu-icon"><i class="fas fa-book-reader"></i></span> <?= $this->lang->line('manuals'); ?></a></li>
                <?php  } ?>

                <?php if ($accessMenu->instruction_menu == 1) { ?>
                    <li><a href="<?= base_url('ProjectInstruction'); ?>"><span class="menu-icon"><i class="fas fa-book-reader"></i></span>Project Instruction</a></li>
                <?php  } ?>

                <li>
                    <a href="<?= base_url('chat'); ?>">
                        <span class="menu-icon"><i class="fa-solid fa-comments"></i></span>
                        <?= $this->lang->line('menu_user_support'); ?>
                    </a>
                </li>

            </ul>
        </div>
    </div>

</div>


<!-- Mobile Navigation Options -->
<?php
if (!empty($this->session->userdata('LoginBy')) && $this->session->userdata('LoginBy') == 'MobileApp') {
} else {
    $this->load->view('common/mobileMenu');
}
?>