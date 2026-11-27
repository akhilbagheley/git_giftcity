<?php
if (!$this->session->userdata('newcv_user_id')) {
    header("Location: " . base_url('login/logout'));
    exit();
}
?>

<?php
$target = new DateTime("2028-04-09");
$today = new DateTime();         // current date
$today->modify('-1 day');        // one day before today
$interval = $target->diff($today);

?>

<!-- <div id="page-loader" style="display: none;">
    <div class="spinner">
        <div class="spinner-circle"></div>
        <span id="loading-percentage">0 %</span>
    </div>
    <span class="loading-text">loading...</span>
</div> -->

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
                    <div class="marquee running" id="marqueeText">
                        <div class="marquee-line"><span class="daysCounter"><?= $interval->days ?></span> Days Remaining to Simhasth 2028</div>
                        <div class="marquee-line"><span class="daysCounter"><?= $interval->days ?></span> Days Remaining to Simhasth 2028</div>
                        <div class="marquee-line"><span class="daysCounter"><?= $interval->days ?></span> Days Remaining to Simhasth 2028</div>
                        <div class="marquee-line"><span class="daysCounter"><?= $interval->days ?></span> Days Remaining to Simhasth 2028</div>
                        <div class="marquee-line"><span class="daysCounter"><?= $interval->days ?></span> Days Remaining to Simhasth 2028</div>
                      
                    </div>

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
                    <li> <a class="" href="<?php echo base_url('master/switchLang/hindi'); ?>">हिन्दी</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="top-header-dpt">

        <div class="mp-logo-box pl-1">
            <span class="mp-logo"><img src="<?= base_url('new_assets/images/mp-logo.png') ?>" class="mp-logo" /></span>
            <h1 class="dept-name"><?php echo $this->lang->line('gov_name'); ?></h1>
        </div>
        <h2 class="dept-title-text"><?= $this->lang->line('project_name_tittle'); ?>
            <span class="dept-sub-text"><?= $this->lang->line('project_sub_name'); ?></span>
        </h2>
        <div class="cm-pm-logo">
            <img src="<?= base_url(); ?>assets/images/newLogo2.png" alt="cm-pm" />
        </div>
    </div>
    <!-- Mobile Back button Arrow -->

    <?php
    if (!empty($this->session->userdata('LoginBy')) && $this->session->userdata('LoginBy') == 'MobileApp') { ?>

    <?php  } else { ?>

        <div class="mobile-module-title">
            <div class="left-p-header">
                <a href="javascript:void(0);" onclick="history.back()"><i class="fas fa-arrow-left"></i></a>
                <h3 class="mobile-indent-header"> Ujjain Simhasth 2028<span>Project Monitoring Information System (PMIS)</span> </h3>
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
                                    <span key="t-ui-elements">Menu</span>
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
                            <?php if ((!empty($accessMenu)) && ($accessMenu->cm_dashboard == 1 || $accessMenu->ps_dashboard == 1 || $accessMenu->officer_dashboard_menu == 1 || $accessMenu->simhasth_fund_dashboard == 1)) { ?>
                                <li class="nav-item dropdown slider-list">
                                    <a class="nav-link dropdown-toggle arrow-none" href="javascript:void(0);" id="topnav-dashboard-first" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fa fa-tachometer-alt"></i><span key="t-dashboards"><?= $this->lang->line('menu_dashboard'); ?></span>
                                        <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-dashboard-first">
                                         <?php if ((!empty($accessMenu)) && ($accessMenu->cm_dashboard == 1)) { ?>
                                        <a href="<?= base_url('CMdashboard') ?>" class="dropdown-item" key="t-default">CM Dashboard</a>
                                        <?php } ?>
                                          <?php if ((!empty($accessMenu)) && ($accessMenu->ps_dashboard == 1)) { ?>
                                        <a href="<?= base_url('PSdashboard') ?>" class="dropdown-item " key="t-default">PS Dashboard</a>
                                        <?php } ?>
                                          <?php if ((!empty($accessMenu)) && ($accessMenu->officer_dashboard_menu == 1)) { ?>
                                        <a href="<?= base_url('dashboard/csDashboard') ?>" class="dropdown-item" key="t-default">
                                            <?= $this->lang->line('menu_dashboard'); ?></a>
                                        <?php } ?>
                                        <?php if ((!empty($accessMenu)) && ($accessMenu->simhasth_fund_dashboard == 1)) { ?>
                                        <a href="<?= base_url('ProjectFundDashboard/primareyFundDashboard') ?>" class="dropdown-item" key="t-default">Simhasth Fund Dashboard</a>
                                         <?php } ?>
                                    </div>
                                </li>
                            <?php } ?>

                            <?php
                            if ((!empty($accessMenu)) && ($accessMenu->view_map == 1 || $this->session->userdata('cv_user_id') == 1)) { ?>
                                <li class="nav-item slider-list <?php echo $dashboard; ?>">
                                    <a class="nav-link" href="<?= base_url('Map') ?>" id="topnav-uielement">
                                        <i class="bx bx-tone mr-2"></i>
                                        <span key="t-ui-elements">Map</span>
                                    </a>
                                </li>
                            <?php } ?>
                            <?php
                            if ((!empty($accessMenu)) && ($accessMenu->project_list == 1 || $this->session->userdata('cv_user_id') == 1)) { ?>

                                <li class="nav-item slider-list <?php echo $project_list; ?>">
                                    <a class="nav-link" href="<?= base_url('master/Project_list') ?>" id="topnav-uielement">
                                        <i class="fas fa-list-check mr-2"></i>
                                        <span key="t-ui-elements">Project List </span>
                                    </a>
                                </li>
                            <?php } ?>

                            


                            <?php
                            if ((!empty($accessMenu)) && ($accessMenu->dashboard == 1 || $accessMenu->dashboard == 1)) { ?>
                                <li class="nav-item slider-list d-none <?php echo $dashboard; ?>">
                                    <a class="nav-link" href="<?= base_url('dashboard/dashboardreporting') ?>" id="topnav-uielement">

                                        <i class="bx bx-tone mr-2"></i>
                                        <span key="t-ui-elements"><?= $this->lang->line('menu_kpi_dashboard'); ?></span>

                                    </a>
                                </li>
                            <?php } ?>
                            <!-- start Monitoring section -->
                            <?php
                            if ((!empty($accessMenu)) && $accessMenu->add_project == 1 || $accessMenu->update_project == 1 || $accessMenu->add_project_approval == 1  || $accessMenu->add_project_detailed_report == 1 || $accessMenu->add_project_land_acquisition == 1 || $accessMenu->add_project_tech_adminstrative == 1 || $accessMenu->add_project_tender == 1 || $accessMenu->add_project_work_process == 1 || $accessMenu->add_fund_breakup == 1 || $accessMenu->add_project_dependencies == 1 || $accessMenu->add_project_contact_info == 1 || $accessMenu->add_project_location_coordinate == 1 || $accessMenu->add_project_oth_dependencies == 1) { ?>
                                <li class="nav-item slider-list <?php if ($segment2 == "insertAndUpdateProjectData") {
                                                                    echo ' active';
                                                                } ?>">

                                    <a class="nav-link" href="<?= base_url('master/projects') ?>" id="topnav-uielement">
                                        <i class="bx bx-desktop mr-2"></i>
                                        <span key="t-ui-elements"><?= $this->lang->line('menu_monitoring'); ?></span>

                                    </a>
                                </li>
                            <?php } ?>
                            <!-- end Monitoring section -->

                            <?php if ((!empty($accessMenu)) && ($accessMenu->add_project == 1 || $accessMenu->add_update_milestone == 1 || $accessMenu->add_task == 1 || $accessMenu->edit_task == 1 || $accessMenu->delete_task == 1 || $accessMenu->add_activity == 1 || $accessMenu->delete_activity == 1)) { ?>
                                <li class="nav-item dropdown slider-list d-none <?php echo $add_update_project_plan; ?>">
                                    <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-dashboard"
                                        role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fa fa-tasks mr-2"></i><span key="t-dashboards">
                                            <?= $this->lang->line('menu_project_plan'); ?></span>
                                        <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-dashboard">
                                        <?php if (userPermission('add_task')) { ?>
                                            <a href="<?= base_url('taskactivity/add_task_view/'); ?>" class="dropdown-item"
                                                key="t-default"><?= $this->lang->line('menu_add_task'); ?></a>
                                        <?php } ?>
                                        <?php if (userPermission('edit_task') || userPermission('delete_task')) { ?>
                                            <a href="<?= base_url('taskactivity/edittasklist/'); ?>" class="dropdown-item"
                                                key="t-default"><?= $this->lang->line('menu_edit_update_delete_task'); ?></a>
                                        <?php } ?>
                                        <?php if (userPermission('add_activity') || userPermission('edit_activity') ||  userPermission('delete_activity')) { ?>
                                            <a href="<?= base_url('taskactivity/createactivity'); ?>" class="dropdown-item"
                                                key="t-saas"><?= $this->lang->line('menu_add_delete_activity'); ?></a>
                                        <?php } ?>

                                    </div>
                                </li>
                            <?php } ?>



                            <?php if ((!empty($accessMenu)) && ($accessMenu->decrease_progress == 1 || $accessMenu->edit_activity == 1)) { ?>
                                <?php if (isset($_GET['page'])) {
                                    $page = $_GET['page'];
                                } else {
                                    $page = '';
                                } ?>
                                <li
                                    class="nav-item d-none  slider-list<?php if ((@$this->uri->segment(2) == 'projectprogress') && ($page == '')) {
                                                                            echo 'active';
                                                                        } ?> <?php echo $update_progress; ?>">
                                    <a class="nav-link <?php if ((@$this->uri->segment(2) == 'projectprogress') && ($page == '')) {
                                                            echo 'active';
                                                        } ?>"
                                        href="<?= base_url('taskactivity/projectprogress'); ?>" id="topnav-uielement">
                                        <i class="bx bx-edit mr-2"></i><span key="t-apps"> <?= $this->lang->line('menu_task_activity'); ?></span>
                                    </a>
                                </li>
                            <?php } ?>

                            <?php if ((!empty($accessMenu)) && ($accessMenu->add_stage == 1 || $accessMenu->update_stage == 1 || $accessMenu->add_agency == 1 || $accessMenu->update_agency == 1 || $accessMenu->add_project == 1 || $accessMenu->add_user == 1 || $accessMenu->update_user == 1 || $accessMenu->add_update_milestone == 1 || $accessMenu->add_category == 1 || $accessMenu->update_category == 1 || $accessMenu->delete_category == 1)) { ?>
                                <li class="nav-item dropdown slider-list <?php echo $masters; ?>">
                                    <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-dashboard"
                                        role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="bx bx-cog mr-2"></i><span key="t-dashboards"> <?= $this->lang->line('menu_master'); ?></span>
                                        <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-dashboard">
                                        <?php if ($accessMenu->add_agency == 1 || $accessMenu->update_agency == 1) { ?>
                                            <a href="<?= base_url('master/agencies'); ?>" class="dropdown-item"
                                                key="t-saas"><?= $this->lang->line('menu_manage_agency'); ?></a>
                                        <?php }
                                        if ($accessMenu->add_project == 1 || $accessMenu->update_project == 1) { ?>
                                            <!-- <a href="<?= base_url('master/projects'); ?>" class="dropdown-item"
                                        key="t-default">Add/Update Project </a> -->
                                        <?php }
                                        if ($accessMenu->add_user == 1 || $accessMenu->update_user == 1) { ?>
                                            <a href="<?= base_url('master/users'); ?>" class="dropdown-item"
                                                key="t-saas"><?= $this->lang->line('menu_manage_user'); ?></a>
                                        <?php }
                                        if ($accessMenu->view_default_kml == 1) { ?>
                                            <a href="<?= base_url('DefaultKML/kml'); ?>" class="dropdown-item"
                                                key="t-saas">Manage Default KML</a>
                                        <?php }
                                        if ($accessMenu->add_user == 1 || $accessMenu->update_user == 1) { ?>
                                            <a href="<?= base_url('usersmaster/UserDistrictMapping'); ?>" class="dropdown-item"
                                                key="t-saas">Inspection Users</a>
                                        <?php }
                                        if ($accessMenu->add_stage == 1 || $accessMenu->update_stage == 1) { ?>
                                            <a href="<?= base_url('master/stage'); ?>" class="dropdown-item"
                                                key="t-saas"><?= $this->lang->line('menu_manage_stage'); ?></a>
                                        <?php }
                                        if ($accessMenu->add_category == 1 || $accessMenu->update_category == 1 || $accessMenu->delete_category == 1) { ?>
                                            <a href="<?= base_url('master/category'); ?>" class="dropdown-item"
                                                key="t-saas"><?= $this->lang->line('menu_manage_category'); ?></a>
                                        <?php }
                                        /*  if ($accessMenu->add_category == 1 || $accessMenu->update_category == 1 || $accessMenu->delete_category == 1) { ?>
                                            <a href="<?= base_url('master/reportFormatecategory'); ?>" class="dropdown-item"
                                                key="t-saas">Inspection Category Report Formate</a>
                                        <?php } */
                                        if ($accessMenu->add_update_milestone == 1) { ?>
                                            <!-- <a href="<?= base_url('ProjectFund/milestone'); ?>" class="dropdown-item text-nowrap"
                                        key="t-saas">Add/Update Payment Milestone</a> -->
                                        <?php }
                                        if ($accessMenu->add_category == 1 || $accessMenu->update_category == 1 || $accessMenu->delete_category == 1) { ?>
                                            <a href="<?= base_url('mom/ManagemomType'); ?>" class="dropdown-item"
                                                key="t-saas"><?= $this->lang->line('menu_manage_mom_type'); ?></a>
                                        <?php } ?>
                                        <?php
                                        if ($accessMenu->add_category == 1 || $accessMenu->update_category == 1 || $accessMenu->delete_category == 1) { ?>
                                            <a href="<?= base_url('master/noctype'); ?>" class="dropdown-item"
                                                key="t-saas"><?= $this->lang->line('menu_manage_noc_type'); ?></a>
                                        <?php } ?>
                                        <?php
                                        if ($accessMenu->add_category == 1 || $accessMenu->update_category == 1 || $accessMenu->delete_category == 1) { ?>
                                            <a href="<?= base_url('fieldtestmaster/fieldtestingCategory'); ?>" class="dropdown-item"
                                                key="t-saas">Field Testing Category</a>
                                        <?php } ?>


                                        <?php if ($this->session->userdata('cv_user_id') == 1) { ?>
                                            <a href="<?= base_url('training/manual'); ?>" class="dropdown-item"
                                                key="t-saas">Training Manual/Category</a>

                                            <a href="<?= base_url('training/addmanual'); ?>" class="dropdown-item"
                                                key="t-saas">Training Manual/Add Manual</a>
                                        <?php } ?>


                                        <!-- <a href="<?= base_url('master/groups'); ?>" class="dropdown-item text-nowrap">Add/Update Group</a> -->
                                    </div>
                                </li>
                            <?php } ?>
 <?php
                            if ((!empty($accessMenu) && $accessMenu->add_project_review_menu==1)) { ?>
                                <li class="nav-item slider-list">

                                    <a class="nav-link" href="<?= base_url('projectReview') ?>" id="topnav-uielement">
                                       <i class="fas fa-check-circle"></i>
                                        <span key="t-ui-elements">Project Review</span> 
                                    </a>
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




                            <!--  <li class="nav-item ">
                                <a class="nav-link" href="<?= base_url('reporting'); ?>" id="topnav-uielement">
                                    <i class="fas fa-file-invoice mr-2"></i><span key="t-apps">Reports </span>
                                </a>

                            </li> -->

                            <?php if ((!empty($accessMenu)) && ($accessMenu->view_report == 1 || $accessMenu->download_report == 1)) { ?>
                                <li class="nav-item dropdown d-none slider-list">
                                    <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-dashboard"
                                        role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fas fa-file-invoice mr-2"></i><span key="t-dashboards"><?= $this->lang->line('menu_reports'); ?></span>
                                        <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu dropdown-scroll" aria-labelledby="topnav-dashboard">
                                        <a href="<?= base_url('Reports/by_department'); ?>" class="dropdown-item"
                                            key="t-saas"><?= $this->lang->line('menu_by_department'); ?></a>
                                        <a href="<?= base_url('Reports/by_ats_issue'); ?>" class="dropdown-item"
                                            key="t-saas"><?= $this->lang->line('menu_by_issues'); ?></a>
                                        <a href="<?= base_url('Reports/by_fund'); ?>" class="dropdown-item" key="t-saas">
                                            <?= $this->lang->line('menu_by_funds'); ?></a>
                                        <a href="<?= base_url('Reports/by_activity'); ?>" class="dropdown-item"
                                            key="t-saas"><?= $this->lang->line('menu_by_activity'); ?></a>
                                        <a href="<?= base_url('Reports/by_work_status'); ?>" class="dropdown-item text-nowrap"
                                            key="t-saas"><?= $this->lang->line('menu_by_project_status'); ?></a>
                                        <a href="<?= base_url('Reports/by_tpi'); ?>" class="dropdown-item text-nowrap"
                                            key="t-saas"><?= $this->lang->line('menu_by_third_party_inspection'); ?></a>
                                        <a href="<?= base_url('Reports/by_mis_descriptive'); ?>" class="dropdown-item text-nowrap" key="t-saas">
                                            <?= $this->lang->line('menu_descriptive'); ?></a>
                                        <a href="<?= base_url('Reports/by_mis_commissioner'); ?>" class="dropdown-item text-nowrap" key="t-saas">
                                            <?= $this->lang->line('menu_review_meeting'); ?></a>
                                        <a href="<?= base_url('Reports/invoice_report'); ?>" class="dropdown-item text-nowrap"
                                            key="t-saas"><?= $this->lang->line('menu_invoice_report'); ?></a>
                                        <a href="<?= base_url('Reports/uc_report'); ?>" class="dropdown-item text-nowrap"
                                            key="t-saas"><?= $this->lang->line('menu_uc_report'); ?></a>

                                        <a href="<?= base_url('ReportsSection/MinisterialCommitteeDevelopmentWorkStatus'); ?>" class="dropdown-item text-nowrap"
                                            key="t-saas">AA, Tender & Work Order Status Report</a>
                                        <a href="<?= base_url('ReportsSection/DepartmentWiseProjectSummaryReport'); ?>" class="dropdown-item text-nowrap"
                                            key="t-saas">Project Satus wise Summary Report</a>
                                        <a href="<?= base_url('ReportsSection/ProjectSummaryReport'); ?>" class="dropdown-item text-nowrap"
                                            key="t-saas">Project In A Summary Report</a>

                                        <a href="<?= base_url('ReportsSection/ProjectAddedLastUpdated'); ?>" class="dropdown-item text-nowrap"
                                            key="t-saas">Project Added/ Last Updated</a>
                                        <!--
									<a href="<?= base_url('Reports/by_weekly'); ?>" class="dropdown-item" key="t-saas">By Weekly Review</a>
                                    <a href="#" class="dropdown-item" key="t-saas">By Document Upload</a>
									<a href="<?= base_url('Reports/by_project'); ?>" class="dropdown-item" key="t-saas">By Project Details</a> 
									-->
                                    </div>

                                </li>
                            <?php } ?>

                            <!--<li class="nav-item ">
                                <a class="nav-link" href="<?= base_url('progressBuilder'); ?>" id="topnav-uielement">
                                    <i class="fas fa-file-invoice mr-2"></i><span key="t-apps">Progress Builder </span>
                            ?>
                            <?php if ((!empty($accessMenu)) && ($accessMenu->add_tpi == 1 || $accessMenu->delete_tpi == 1) || ($TpiObservationAssignAgencyCount > 0)) { ?>
                                <!--
							<li class="nav-item <?php if ((@$this->uri->segment(2) == 'listing') || (@$this->uri->segment(2) == 'manage_tpi')) {
                                                    echo ' active';
                                                } ?>">
                                <a class="nav-link" href="<?= base_url('TPI/listing'); ?>" id="topnav-uielement">
                                    <i class="fa fa-binoculars mr-2"></i><span key="t-apps">Third Party Inspection
                                    </span>
                                </a>
                            </li>
							-->
                            <?php } ?>

                            <?php if ($accessMenu->view_dms == 1 || $accessMenu->add_dms == 1) { ?>
                                <li class="nav-item d-none slider-list">
                                    <a class="nav-link" href="<?= base_url('DMSystem'); ?>" id="topnav-uielement">
                                        <i class="fa fa-database"></i>
                                        <span key="t-ui-elements">Document Management System</span>
                                    </a>
                                </li>
                            <?php } ?>

                            <?php if ($accessMenu->view_mom == 1) { ?>
                                <li class="nav-item d-none slider-list">
                                    <a class="nav-link <?= $momrecords ?>" href="<?= base_url('mom'); ?>" id="topnav-uielement">
                                        <i class="fa fa-handshake"></i>
                                        <span key="t-ui-elements">Minutes & Orders</span>
                                    </a>
                                </li>
                            <?php } ?>

                            <?php if ($accessMenu->view_mom == 1) { ?>
                                <li class="nav-item d-none slider-list">
                                    <a class="nav-link <?= $momrecords ?>" href="<?= base_url('ProjectNocDependency/nocdependencylist'); ?>" id="topnav-uielement">
                                        <i class="fa fa-link"></i>
                                        <span key="t-ui-elements"><?= $this->lang->line('noc_dependency'); ?></span>
                                    </a>
                                </li>
                            <?php } ?>



                            <?php if ($accessMenu->raised_demand == 1 || $accessMenu->process_demand == 1 ||  $accessMenu->demand_view_demand_summary == 1 || $accessMenu->edit_process_demand == 1 ||  $accessMenu->delete_raised_demand == 1 ||  $accessMenu->view_demand == 1) { ?>
                                <li class="nav-item d-none slider-list">
                                    <a class="nav-link" href="<?= base_url('FundDemand/FundDemandList'); ?>">
                                        <i class="fa fa-link"></i>Demand Genaration
                                    </a>
                                </li>
                            <?php } ?>


                            <?php if ($accessMenu->view_photo_video == 1 || $accessMenu->upload_photo_video == 1 ||  $accessMenu->edit_photo_video == 1 || $accessMenu->delete_photo_video == 1) { ?>
                                <li class="nav-item d-none slider-list">
                                    <a class="nav-link" href="<?= base_url('ProjectPhotos/ProjectPhotoVideo'); ?>">
                                        <i class="fa fa-link"></i>Project Photo/Video
                                    </a>
                                </li>
                            <?php } ?>


                          

                            <?php if ($accessMenu->inspection == 1) { ?>
                                <li class="nav-item d-none dropdown slider-list">
                                    <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-inspection" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fas fa-clipboard-check"></i>
                                        <span key="t-inspection">Inspection</span>
                                        <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-inspection">
                                        <?php if ($accessMenu->add_new_inspection == 1) { ?>
                                            <a href="<?= base_url('ProjectInspection/manageAllotment'); ?>" class="dropdown-item">Add New Inspection</a>
                                        <?php } ?>
                                        <?php if ($accessMenu->allotted_inspection == 1) { ?>
                                            <a href="<?= base_url('ProjectInspection/myInspectionList'); ?>" class="dropdown-item">Allotted Inspection</a>
                                        <?php } ?>
                                        <?php if ($accessMenu->submit_inspection_report == 1) { ?>
                                            <a href="<?= base_url('ProjectInspection/projectAssignedInspection'); ?>" class="dropdown-item">Submit Inspection Report</a>
                                        <?php } ?>
                                        <?php if ($accessMenu->project_wise_inspection_summary == 1) { ?>
                                            <a href="<?= base_url('ProjectInspection/projectInspectionReport'); ?>" class="dropdown-item">Project Wise Inspection Summary</a>
                                        <?php } ?>
                                        <?php if ($accessMenu->officer_wise_inspection_summary == 1) { ?>
                                            <a href="<?= base_url('ProjectInspection/userwiseispectionreport'); ?>" class="dropdown-item">Officer Wise Inspection Summary</a>
                                        <?php } ?>
                                        <?php if ($accessMenu->action_taken_inspection == 1) { ?>
                                            <a href="<?= base_url('ProjectInspection/actionTacking'); ?>" class="dropdown-item">Action Taken</a>
                                        <?php } ?>
                                    </div>
                                </li>
                            <?php } ?>

                            <?php if ($accessMenu->field_testing == 1) { ?>
                                <li class="nav-item d-none dropdown slider-list">
                                    <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-field-testing" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fas fa-vial"></i>
                                        <span key="t-field-testing">Field Testing</span>
                                        <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-field-testing">
                                        <?php if ($accessMenu->allot_testing_projects == 1) { ?>
                                            <a href="<?= base_url('Fieldtest/manageAllotment'); ?>" class="dropdown-item">Allot Projects for Testing</a>
                                        <?php } ?>
                                        <?php if ($accessMenu->view_testing_allotment_report == 1) { ?>
                                            <a href="<?= base_url('Fieldtest/assignedTestingProject'); ?>" class="dropdown-item">View Allotment & Submit Report</a>
                                        <?php } ?>
                                        <?php if ($accessMenu->testing_summary == 1) { ?>
                                            <a href="<?= base_url('Fieldtest/testingview'); ?>" class="dropdown-item">Testing Summary</a>
                                        <?php } ?>
                                    </div>
                                </li>
                            <?php } ?>


                            <?php if ($accessMenu->manuals == 1) { ?>
                                <li class="nav-item slider-list">
                                    <a class="nav-link" href="<?= base_url('training/manualView'); ?>" id="topnav-uielement">
                                        <i class="fas fa-user-cog "></i><span key="t-apps">Manuals
                                        </span>
                                    </a>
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
                                    href="<?= base_url('master/insertAndUpdateUserData/' . encrypt($this->session->userdata('cv_user_id'))); ?>"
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

                    <div class="ml-auto webMenuTab">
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
                                    <span> <b> <?= $this->lang->line('welcome'); ?> </b><br><?= @$_SESSION['cv_user_full_name'] . ', <br>' . @$_SESSION['cv_user_designation'] . ',<br>' . getAgencyNameByUserId(@$_SESSION['cv_user_id']); ?></span>
                                    <a>

                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item"
                                            href="<?= base_url('master/insertAndUpdateUserData/' . encrypt($this->session->userdata('cv_user_id'))); ?>"><i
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


    <div class="dashboard-sidebar-wrapper" id="mobileSideBarNavigation" style="display: none;">
        <div class="sidebar-overlay sidebar-close-btn"></div>
        <div class="sidebar-menu-wrapper custom_scrollbar">
            <div class="sidebar-header-top">
                <h2 class="sidebar-header-title">Menu Bar</h2>
                <span class="sidebar-close-btn"><i class="fas fa-times"></i></span>
            </div>
            <ul class="hamburger-menu navbar-list">

                <?php
                $accessMenu = userPermissionAllMenue();
                ?>
                <?php
                if ((!empty($accessMenu)) && ($accessMenu->officer_dashboard == 1 || $accessMenu->officer_dashboard == 1)) { ?>


                    <li class="dropdown">
                        <a href="javascript:void(0)"><span class="menu-icon"><i class="fas fa-tachometer-alt"></i></span><?= $this->lang->line('menu_dashboard'); ?> <span class="arrow-dropdown"><i class="fas fa-chevron-down"></i></span></a>
                        <ul class="hamburger-submenu">
                            <li><a href="<?= base_url('CMdashboard') ?>"><span class="more-m-icon"><i class="fas fa-user-tie"></i></span>CM Dashboard</a></li>
                            <li><a href="<?= base_url('PSdashboard') ?>"><span class="more-m-icon"><i class="fas fa-user-shield"></i></span>PS Dashboard</a></li>
                            <li><a href="<?= base_url('dashboard/csDashboard') ?>"><span class="more-m-icon"><i class="fas fa-tachometer-alt"></i></span><?= $this->lang->line('menu_dashboard'); ?></a></li>
                            <li><a href="<?= base_url('ProjectFundDashboard/primareyFundDashboard') ?>"><span class="more-m-icon"><i class="fas fa-tachometer-alt"></i></span>UC Dashboard</a></li>
                        </ul>
                    </li>
                <?php } ?>

                <?php
                if ((!empty($accessMenu)) && ($accessMenu->view_map == 1 || $this->session->userdata('cv_user_id') == 1)) { ?>
                    <li class="<?php echo $dashboard; ?>"><a href="<?= base_url('Map') ?>"><span class="menu-icon"><i class="fas fa-map"></i></span>Map</a></li>
                <?php } ?>

                <?php
                if ((!empty($accessMenu)) && ($accessMenu->project_list == 1 || $this->session->userdata('cv_user_id') == 1)) { ?>
                    <li class="<?php echo $project_list; ?>"><a href="<?= base_url('master/Project_list') ?>"><span class="menu-icon"><i class="fas fa-list-check"></i></span>Project List</a></li>
                <?php } ?>

                <?php
                if ((!empty($accessMenu)) && ($accessMenu->dashboard == 1 || $accessMenu->dashboard == 1)) { ?>
                    <li class="<?php echo $dashboard; ?>"><a href="<?= base_url('dashboard/dashboardreporting') ?>"><span class="menu-icon"><i class="fas fa-chart-line"></i></span><?= $this->lang->line('menu_kpi_dashboard'); ?></a></li>

                <?php } ?>


                <?php
                            if ((!empty($accessMenu) && $accessMenu->add_project_review_menu==1)) { ?>
                            <li><a href="<?= base_url('projectReview') ?>"><span class="menu-icon"><i class="fas fa-check-circle"></i></span>Project Review</a></li>
                                 
                            <?php } ?>





                <?php
                if ((!empty($accessMenu)) && $accessMenu->add_project == 1 || $accessMenu->update_project == 1 || $accessMenu->add_project_approval == 1  || $accessMenu->add_project_detailed_report == 1 || $accessMenu->add_project_land_acquisition == 1 || $accessMenu->add_project_tech_adminstrative == 1 || $accessMenu->add_project_tender == 1 || $accessMenu->add_project_work_process == 1 || $accessMenu->add_fund_breakup == 1 || $accessMenu->add_project_dependencies == 1 || $accessMenu->add_project_contact_info == 1 || $accessMenu->add_project_location_coordinate == 1 || $accessMenu->add_project_oth_dependencies == 1) { ?>

                    <li class="<?php if ($segment2 == "insertAndUpdateProjectData") {
                                    echo ' active';
                                } ?>"><a href="<?= base_url('master/projects') ?>"><span class="menu-icon"><i class="fas fa-desktop"></i></span><?= $this->lang->line('menu_monitoring'); ?></a></li>
                <?php } ?>



                <?php if ((!empty($accessMenu)) && ($accessMenu->add_project == 1 || $accessMenu->add_update_milestone == 1 || $accessMenu->add_task == 1 || $accessMenu->edit_task == 1 || $accessMenu->delete_task == 1 || $accessMenu->add_activity == 1 || $accessMenu->delete_activity == 1)) { ?>
                    <li class="dropdown">
                        <a href="<?= base_url('taskactivity/add_project_plan') ?>"><span class="menu-icon"><i class="fa fa-tasks"></i></span>Add/Update Project Plan</a>
                    </li>
                <?php } ?>


                <?php if ((!empty($accessMenu)) && ($accessMenu->add_project == 1 || $accessMenu->add_update_milestone == 1 || $accessMenu->add_task == 1 || $accessMenu->edit_task == 1 || $accessMenu->delete_task == 1 || $accessMenu->add_activity == 1 || $accessMenu->delete_activity == 1)) { ?>
                    <li class="dropdown d-none">
                        <a href="javascript:void(0)"><span class="menu-icon"><i class="fa fa-tasks"></i></span>Add/Update Project Plan <span class="arrow-dropdown"><i class="fas fa-chevron-down"></i></span></a>
                        <ul class="hamburger-submenu">
                            <?php if (userPermission('add_task')) { ?>
                                <li>
                                    <a href="<?= base_url('taskactivity/add_task_view/'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-plus-circle"></i></span> Add Task
                                    </a>
                                </li>
                            <?php } ?>
                            <?php if (userPermission('edit_task') || userPermission('delete_task')) { ?>
                                <li>
                                    <a href="<?= base_url('taskactivity/edittasklist/'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-edit"></i></span> Edit/Update/Delete Task
                                    </a>
                                </li>
                            <?php } ?>
                            <?php if (userPermission('add_activity') || userPermission('edit_activity') ||  userPermission('delete_activity')) { ?>
                                <li>
                                    <a href="<?= base_url('taskactivity/createactivity'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-tasks"></i></span> Add/Delete Activity
                                    </a>
                                </li>
                            <?php } ?>
                        </ul>
                    </li>
                <?php } ?>

                <?php if ((!empty($accessMenu)) && ($accessMenu->decrease_progress == 1 || $accessMenu->edit_activity == 1)) { ?>
                    <?php if (isset($_GET['page'])) {
                        $page = $_GET['page'];
                    } else {
                        $page = '';
                    } ?>
                    <li class="<?php if ((@$this->uri->segment(2) == 'projectprogress') && ($page == '')) {
                                    echo 'active';
                                } ?> <?php echo $update_progress; ?>"><a class="<?php if ((@$this->uri->segment(2) == 'projectprogress') && ($page == '')) {
                                                                                    echo 'active';
                                                                                } ?>" href="<?= base_url('taskactivity/projectprogress'); ?>"><span class="menu-icon"><i class="bi bi-hourglass-bottom"></i></span> <?= $this->lang->line('menu_task_activity'); ?></a></li>

                <?php } ?>



                <?php if ((!empty($accessMenu)) && ($accessMenu->add_stage == 1 || $accessMenu->update_stage == 1 || $accessMenu->add_agency == 1 || $accessMenu->update_agency == 1 || $accessMenu->add_project == 1 || $accessMenu->add_user == 1 || $accessMenu->update_user == 1 || $accessMenu->add_update_milestone == 1 || $accessMenu->add_category == 1 || $accessMenu->update_category == 1 || $accessMenu->delete_category == 1)) { ?>
                    <li class="dropdown">
                        <a href="javascript:void(0)"><span class="menu-icon"><i class="fas fa-users-cog"></i></span>Master <span class="arrow-dropdown"><i class="fas fa-chevron-down"></i></span></a>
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
                <?php if ((!empty($accessMenu)) && ($accessMenu->view_report == 1 || $accessMenu->download_report == 1)) { ?>
                    <li class="dropdown">
                        <a href="javascript:void(0)"><span class="menu-icon"><i class="far fa-file"></i></span>Reports <span class="arrow-dropdown"><i class="fas fa-chevron-down"></i></span></a>
                        <ul class="hamburger-submenu">
                            <ul class="hamburger-submenu">
                                <li>
                                    <a href="<?= base_url('Reports/by_department'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-building"></i></span> <?= $this->lang->line('menu_by_department'); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= base_url('Reports/by_ats_issue'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-exclamation-circle"></i></span> <?= $this->lang->line('menu_by_issues'); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= base_url('Reports/by_fund'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-rupee-sign"></i></span> <?= $this->lang->line('menu_by_funds'); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= base_url('Reports/by_activity'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-tasks"></i></span> <?= $this->lang->line('menu_by_activity'); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= base_url('Reports/by_work_status'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-stream"></i></span> <?= $this->lang->line('menu_by_project_status'); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= base_url('Reports/by_tpi'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-search"></i></span> <?= $this->lang->line('menu_by_third_party_inspection'); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= base_url('Reports/by_mis_descriptive'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-align-left"></i></span> <?= $this->lang->line('menu_descriptive'); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= base_url('Reports/by_mis_commissioner'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-comments"></i></span> <?= $this->lang->line('menu_review_meeting'); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= base_url('Reports/invoice_report'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-file-invoice"></i></span> <?= $this->lang->line('menu_invoice_report'); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= base_url('Reports/uc_report'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-file-alt"></i></span> <?= $this->lang->line('menu_uc_report'); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= base_url('ReportsSection/MinisterialCommitteeDevelopmentWorkStatus'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-file-contract"></i></span> AA, Tender & Work Order Status Report
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= base_url('ReportsSection/DepartmentWiseProjectSummaryReport'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-list-alt"></i></span> Project Status wise Summary Report
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= base_url('ReportsSection/ProjectSummaryReport'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-clipboard-list"></i></span> Project In A Summary Report
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= base_url('ReportsSection/ProjectAddedLastUpdated'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-history"></i></span> Project Added/ Last Updated
                                    </a>
                                </li>
								<li>
                                    <a href="<?= base_url('ReportsSection/ProjectLastRemark'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-comment-dots"></i></span> Project Last Remark
                                    </a>
                                </li>
                                <?php if($this->session->userdata('cv_user_id')==1){?>
                                <li>
                                    <a href="<?= base_url('ReportsSection/LastLoginReport'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-user-clock"></i></span> Last Login Report
                                    </a>
                                </li>
                                <?php }?> 
								<li>
                                    <a href="<?= base_url('ReportsSection/DailyReport'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-calendar-day"></i></span> Daily Report
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= base_url('Dashboard/getagencyWiseProjectPhotosData'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-calendar-day"></i></span>Photo Count
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= base_url('Dashboard/getAgencyWiseProjectProgressData'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-calendar-day"></i></span>Project Plan Status
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= base_url('Dashboard/dailyStatusReportSummery'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-calendar-day"></i></span>Daily Status Report(Summary)
                                    </a>
                                </li>
                                 <li>
                                    <a href="<?= base_url('Mediareport/index'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-file-alt"></i></span>Document Report
                                    </a>
                                </li>
                            </ul>
                        </ul>
                    </li>
                <?php } ?>



                <?php if ($accessMenu->view_dms == 1 || $accessMenu->add_dms == 1) { ?>
                    <li><a href="<?= base_url('DMSystem'); ?>"><span class="menu-icon"><i class="fa fa-database"></i></span>Document Management System</a></li>
                <?php } ?>

                <?php if ($accessMenu->view_mom == 1) { ?>
                    <li><a class="<?= $momrecords ?>" href="<?= base_url('mom'); ?>"><span class="menu-icon"><i class="fa fa-handshake"></i></span> Minutes & Orders </a></li>

                <?php } ?>

                <?php if ($accessMenu->view_mom == 1) { ?>
                    <li><a class="<?= $momrecords ?>" href="<?= base_url('ProjectNocDependency/nocdependencylist'); ?>"><span class="menu-icon"><i class="fa fa-network-wired"></i></span> <?= $this->lang->line('noc_dependency'); ?></a></li>
                <?php } ?>

                <?php if ($accessMenu->raised_demand == 1 || $accessMenu->process_demand == 1 ||  $accessMenu->demand_view_demand_summary == 1 || $accessMenu->edit_process_demand == 1 ||  $accessMenu->delete_raised_demand == 1 ||  $accessMenu->view_demand == 1) { ?>
                    <li><a href="<?= base_url('FundDemand/FundDemandList'); ?>"><span class="menu-icon"><i class="fa fa-bullhorn"></i></span> Demand Generation</a></li>
                <?php } ?>

                <?php if ($accessMenu->view_photo_video == 1 || $accessMenu->upload_photo_video == 1 ||  $accessMenu->edit_photo_video == 1 || $accessMenu->delete_photo_video == 1) { ?>
                    <li><a href="<?= base_url('ProjectPhotos/ProjectPhotoVideo'); ?>"><span class="menu-icon"><i class="fa fa-photo-video"></i></span> Project Photo/Video</a></li>
                <?php } ?>
               

                <?php if ($accessMenu->inspection == 1) { ?>
                    <li class="dropdown">
                        <a href="javascript:void(0)"><span class="menu-icon"><i class="fas fa-search"></i></span> Inspection <span class="arrow-dropdown"><i class="fas fa-chevron-down"></i></span></a>
                        <ul class="hamburger-submenu">
                            <?php if ($accessMenu->add_new_inspection == 1) { ?>
                                <li>
                                    <a href="<?= base_url('ProjectInspection/manageAllotment'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-plus-circle"></i></span> Add New
                                    </a>
                                </li>
                            <?php } ?>
                            <?php if ($accessMenu->allotted_inspection == 1) { ?>
                                <li>
                                    <a href="<?= base_url('ProjectInspection/myInspectionList'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-tasks"></i></span> Allotted
                                    </a>
                                </li>
                            <?php } ?>
                            <?php if ($accessMenu->submit_inspection_report == 1) { ?>
                                <li>
                                    <a href="<?= base_url('ProjectInspection/projectAssignedInspection'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-file-upload"></i></span> Submit Report
                                    </a>
                                </li>
                            <?php } ?>
                            <?php if ($accessMenu->project_wise_inspection_summary == 1) { ?>
                                <li>
                                    <a href="<?= base_url('ProjectInspection/projectInspectionReport'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-chart-line"></i></span> Project Wise Summary
                                    </a>
                                </li>
                            <?php } ?>
                            <?php if ($accessMenu->officer_wise_inspection_summary == 1) { ?>
                                <li>
                                    <a href="<?= base_url('ProjectInspection/userwiseispectionreport'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-user-tie"></i></span>Officer Wise Summary
                                    </a>
                                </li>
                            <?php } ?>
                            <?php if ($accessMenu->action_taken_inspection == 1) { ?>
                                <li>
                                    <a href="<?= base_url('ProjectInspection/actionTacking'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-clipboard-check"></i></span>Action Taken
                                    </a>
                                </li>
                            <?php } ?>
                            <?php if ($accessMenu->scn_menu == 1) { ?>
                                <li>
                                    <a href="<?= base_url('SoCauseNotice/index'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-file-signature"></i></span>Show Cause Notice
                                    </a>
                                </li>
                            <?php } ?>

                            <li>
                                <a href="<?= base_url('ATRDashboard/index'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-file-signature"></i></span>Inspection Dashboard
                                    </a>
                                </li>
                        </ul>
                    </li>
                <?php  } ?>


                  <?php if ((!empty($accessMenu)) && ($accessMenu->add_update_invoice == 1 || $accessMenu->approve_reject_invoice == 1)) { ?>
                     <li class="dropdown  <?php echo $invoice_management; ?>">
                        <a href="javascript:void(0)"><span class="menu-icon"><i class="fas fa-file-invoice"></i></span> <?= $this->lang->line('invoice'); ?> <span class="arrow-dropdown"><i class="fas fa-chevron-down"></i></span></a>
                        <ul class="hamburger-submenu"> 
                                <li>
                                    <a href="<?= base_url('ProjectFund/milestone') ?>">
                                        <span class="more-m-icon"><i class="fas fa-calendar-check"></i></span> <?= $this->lang->line('add_update_payment_milestone'); ?>
                                    </a>
                                </li> 
                                <li>
                                    <a href="<?= base_url('/ProjectInvoice') ?>">
                                        <span class="more-m-icon"><i class="fas fa-file-invoice"></i></span> <?= $this->lang->line('create_invoice'); ?>
                                    </a>
                                </li> 
                                 
                        </ul>
                    </li>
                                
                            <?php } ?>

                <?php if ($accessMenu->field_testing == 1) { ?>
                    <li class="dropdown">
                        <a href="javascript:void(0)"><span class="menu-icon"><i class="fas fa-vial"></i></span> Field Testing <span class="arrow-dropdown"><i class="fas fa-chevron-down"></i></span></a>
                        <ul class="hamburger-submenu">
                            <?php if ($accessMenu->allot_testing_projects == 1) { ?>
                                <li>
                                    <a href="<?= base_url('Fieldtest/manageAllotment'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-tasks"></i></span> Allot Projects for Testing
                                    </a>
                                </li>
                            <?php } ?>
                            <?php if ($accessMenu->view_testing_allotment_report == 1) { ?>
                                <li>
                                    <a href="<?= base_url('Fieldtest/assignedTestingProject'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-clipboard-check"></i></span> View Allotment & Submit Report
                                    </a>
                                </li>
                            <?php } ?>
                            <?php if ($accessMenu->testing_summary == 1) { ?>
                                <li>
                                    <a href="<?= base_url('Fieldtest/testingview'); ?>">
                                        <span class="more-m-icon"><i class="fas fa-chart-line"></i></span> Testing Summary
                                    </a>
                                </li>
                            <?php } ?>
                        </ul>
                    </li>
                <?php  } ?>


                <?php if ($accessMenu->view_bhumipoojan == 1) { ?>
                    <li><a href="<?= base_url('BhoomipoojanAndLokarpan'); ?>"><span class="menu-icon"><i class="fas fa-place-of-worship"></i></span> Bhoomipoojan & Lokarpan </a></li>
                <?php  } ?>

                <?php if ($accessMenu->manuals == 1) { ?>
                    <li><a href="<?= base_url('training/manualView'); ?>"><span class="menu-icon"><i class="fas fa-book-reader"></i></span> Manuals</a></li>
                <?php  } ?>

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