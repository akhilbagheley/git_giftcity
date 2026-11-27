<?php
if (!$this->session->userdata('newcv_user_id')) {
    header("Location: " . base_url('login/logout'));
    exit();
}
?>
<style>
    #AjaxtaskList .card-body {
        color: #ccc;
        text-align: center;
        font-size: 17px;
        width: 600px;
        margin: auto;
    }

    #page-topbar {
        z-index: 90 !important;
    }

    .search button {
        position: absolute;
        right: 0;
        border-radius: 0 23px 23px 0;
    }

    /*new*/

    .topnav-menu .nav-item .nav-link i {
        position: absolute;
        left: -7px;
        font-size: 17px;
        top: 15px;
    }

    a.btn.btn-sm.btn-link.font-size-14.btn-block.text-center {
        color: #0159aa !important;
    }

    .topnav-menu .nav-item .nav-link {
        margin-left: 7px !important;
        font-size: 10px !important;
    }

    .topnav {
        background: #fff !important;
        padding: 0 calc(0px / 2);
        -webkit-box-shadow: 0 .75rem 1.5rem rgba(18, 38, 63, .03);
        box-shadow: 0 .75rem 1.5rem rgba(18, 38, 63, .03);
        /*margin-top: 103px;*/
        position: fixed;
        left: 0;
        right: 0;
        z-index: 111 !important;
        top: 84px !important;
    }

    h4.suvidha_t1 {
        color: #5d5dff;
        font-weight: 600;
        font-family: emoji;
    }

    li.nav-item.active {
        background: #ffff !important;
        color: #fff !important;
    }

    li.nav-item.active a {
        color: #6b0d0c !important;
    }

    li.nav-item.active {
        background: #ffff !important;
        padding-left: 10px;
        margin-right: 10px;
    }

    /* li.nav-item.active a {
    color: white !important;
} */

    li.nav-item a {
        color: black !important;
    }

    body[data-layout=horizontal] .page-content {
        /*    margin-top: 70px !important;*/
        padding: calc(15px + 24px) calc(24px / 2) 60px calc(24px / 2);
        overflow: hidden;
        /*padding-bottom: 39px;*/
    }

    i.fa.fa-file-text {
        font-size: 16px !important;
        color: #ffffff;
    }

    i.fa.fa-video-camera {
        color: #7c7c7c !important;
        font-size: 20px;
    }

    @media screen and (width:1496px) {
        span.logo-lg img {
            width: 1270px !important;
        }
    }

    @media screen and (min-width: 1580px) and (max-width: 2000px) {
        span.logo-lg img {
            width: 1930px !important;
        }
    }


    @media only screen and (-webkit-min-device-pixel-ratio : 1.5),
    only screen and (min-device-pixel-ratio : 1.5) {
        span.logo-lg img {
            width: 1930px !important;
        }
    }

    a.btn.btn-sm.btn-link.font-size-14.btn-block.text-center.viewallNotif {
        color: white !important;
    }


    .logo-lg img {
        /*height: 68px;*/
        position: absolute;
        top: 0px;
        width: 100%;
        left: 0px;
        right: 0px;
    }

 

    .header-profile-user {
        height: 32px !important;
        width: 32px !important;
    }

    body[data-layout=horizontal] .page-content {
        /*margin-top: 98px !important;*/
        overflow: hidden !important;
        padding-bottom: 21px !important;
        /*padding-top: 71px !important;*/
    }

    ::-webkit-scrollbar {
        width: 8px !important;
    }

    ::-webkit-scrollbar-track {
        box-shadow: inset 0 0 5px grey;
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
        background: #6a0d0c;
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: gray !important;
    }

    .badge-danger {
        background-color: #50a5f1;
    }

    [data-simplebar] {
        overflow-y: scroll !important;
    }

    .topnav .navbar-nav .nav-link {
        padding-right: 14px;
        padding-left: 12px;
    }

    div#topnav-menu-content ul.navbar-nav {
        margin-left: 0px !important;
    }

    .dropdown-item.active,
    .dropdown-item:active {
        background-color: #ccc;
    }

    .dropdown-item.active,
    .dropdown-item:active {
        background-color: #ccc;
    }

    .media {
        padding: 0px 11px;
    }

    .notificationsCls[data-simplebar] {
        overflow-y: auto !important;
    }

    .media a {
        color: #f47c2e;
    }

    a.dropdown-item.text-danger {
        display: flex;
        justify-content: flex-start;
        color: red;
    }

    a.dropdown-item.text-danger i.bx.bx-power-off.text-danger {
        width: auto;
        color: red !important;
    }

    a.dropdown-item.text-danger span {
        color: red !important;
    }

    .header-sticky {
        position: sticky;
        left: 0px;
        right: 0px;
        top: 0px;
        z-index: 1020;
    }

    .modal-open .modal {
        z-index: 99999;
    }

    .modal-open .modal-backdrop.fade.show {
        z-index: 9999;
    }

    header#page-topbar {
        position: relative;
    }

    body[data-layout=horizontal] .page-content {
        margin-top: 0px;
    }

    .topnav.mobileNavMenu {
        position: relative;
        top: inherit !important;
    }

    body[data-layout=horizontal] .navbar-header {
        flex-wrap: wrap;
    }

    .navbar-header .logo {
        width: 10%;
        position: absolute;
        left: 0px;
        text-align: left;
    }

    .navbar-header .rightLogo {
        width: 11%;
        position: absolute;
        right: 0px;
    }

    .navbar-header img.headerBg {
        width: 100%;
        height: 91px;
        object-fit: cover;
    }

    .navbar-header img {
        width: 100%;
        height: 91px;
        object-fit: fill;
        background-color: transparent;
        float: left;
        padding: 0px;
    }

    div#topnav-menu-content ul.navbar-nav a.nav-link {
        padding-right: 12px !important;
        font-size: 14px !important;
    }

    body[data-layout=horizontal][data-topbar=light] .topnav .navbar-nav>.dropdown.active>a {
        color: #000 !important;
    }

    @media only screen and (min-width:1199px) and (max-width:1499px) {
        body {
            zoom: 80%;
        }
    }

    .modal-backdrop {
        width: 100% !important;
        height: 100% !important;
    }
    li.nav-item.active {
    background: #f7f7f7 !important;
    padding-left: 10px;
    margin-right: 10px;
}

li.nav-item.active {
    background: #f7f7f7 !important;
    color: #fff !important;
}
#topnav-menu-content{
  background-color: #002160  !important;
}

 
.top-header {
    background-color: #e4e7ec  !important;
    display: flex  !important;
    justify-content: space-between  !important;
    align-items: center  !important;
}
.center-text-heading h2 {
    color: #0c0c0c !important;
    margin: 0 !important;
    font-size: 22px !important;
}
.center-text-heading p {
    color: #040404 !important;
    margin: 0;
}
.left-logo p {
    margin: 0 !important;
    font-size: 16px !important;
    color: #030303 !important;
}
.webMenuTab{
      /* position: absolute; */
    /* right: 0 !important; */
    background: #002160 !important;
    /* top: 0 !important; */
    /* height: 47px !important; */
}
ul>li.nav-item a {
    color: white !important;
}
.select2-container .select2-selection--multiple .select2-selection__rendered {
     border: 1px solid black !important;
    overflow-y: auto;
    height: 32px;
}
.inner-tabs .nav-item {
    width: 20% !important;
    margin-bottom: 1px !important;
}
p.sidebar-table-heading{
font-weight: bold;
}
.sidebar-table-wrap .table>:not(caption)>*>* {
    padding: .5rem .5rem;
    color: var(--bs-table-color-state, var(--bs-table-color-type, var(--bs-table-color)));
    background-color: #D2DFFF !important;
    border-bottom-width: 0;
    font-size: 14px;
    text-align: center;
    width: 50%;
}

@media (min-width: 1200px) {
    body[data-layout=horizontal] .container-fluid, body[data-layout=horizontal] .navbar-header {
        max-width: 100%!important;
    }
}
.dropdown-menu-right {
    right: 0 !important;
    left: auto !important;
}
a {
    text-decoration:none;
}
</style>

</head>

<body data-topbar="light" data-layout="horizontal">

    <!-- Begin page -->
    <div id="layout-wrapper">
        <div class="se-pre-con" style="display: none;"></div>
        <div class="header-sticky">
            <header id="page-topbar">
                
                <!-- </div> -->
            </header>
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
            $invoice_management = '';
            if ($segment2 == "createmeetingschedule" || $segment2 == "useractivitylist") {
                $home = ' active';
            }
            if ( $segment2 == "viewrod" ) {
                $momrecords = ' active';
            }
            if ($segment2 == "projectreportingtimeline" || $segment2 == "dashboardreporting" || $segment1 == "progressBuilder") {
                $dashboard = ' active';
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
                            <ul class="navbar-nav">

                                <li class="nav-item <?php echo $home; ?>">
                                    <a class="nav-link" href="<?= base_url('dashboard/home'); ?>" id="topnav-uielement">
                                        <i class="bx bx-home-circle mr-2"></i>
                                        <span key="t-ui-elements"><?= $this->lang->line('menu_home'); ?></span>
                                    </a>
                                </li>
                                <?php
                                $accessMenu = userPermissionAllMenue();
                                ?>
                                <?php
                                if ((!empty($accessMenu)) && ($accessMenu->officer_dashboard == 1 || $accessMenu->officer_dashboard == 1)) { ?>
                                    <li class="nav-item <?php echo $dashboard2; ?>">
                                        <a class="nav-link" href="<?= base_url('dashboard/csDashboard') ?>" id="topnav-uielement">
                                            
                                            <i class="bx bx-tone mr-2"></i>
                                            <span key="t-ui-elements"><?= $this->lang->line('menu_dashboard');?></span>

                                        </a>
                                    </li>
                                <?php } ?>
                                <?php
                                if ((!empty($accessMenu)) && ($accessMenu->dashboard == 1 || $accessMenu->dashboard == 1)) { ?>
                                    <li class="nav-item <?php echo $dashboard; ?>">
                                        <a class="nav-link" href="<?= base_url('dashboard/dashboardreporting') ?>" id="topnav-uielement">
                                            <!-- <a class="nav-link" href="<?= base_url('progressBuilder/') ?>" id="topnav-uielement">-->
                                            <i class="bx bx-tone mr-2"></i>
                                            <span key="t-ui-elements"><?= $this->lang->line('menu_kpi_dashboard');?></span>

                                        </a>
                                    </li>
                                <?php } ?>
                                <!-- start Monitoring section -->
                                <?php
                                if ((!empty($accessMenu)) && $accessMenu->add_project == 1 || $accessMenu->update_project == 1 || $accessMenu->add_project_approval == 1  || $accessMenu->add_project_detailed_report == 1 || $accessMenu->add_project_land_acquisition == 1 || $accessMenu->add_project_tech_adminstrative == 1 || $accessMenu->add_project_tender == 1 || $accessMenu->add_project_work_process == 1 || $accessMenu->add_fund_breakup == 1 || $accessMenu->add_project_dependencies == 1 || $accessMenu->add_project_contact_info == 1 || $accessMenu->add_project_location_coordinate == 1 || $accessMenu->add_project_oth_dependencies == 1) { ?>
                                    <li class="nav-item  <?php if ($segment2 == "insertAndUpdateProjectData") {
                                                                echo ' active';
                                                            } ?>">

                                        <a class="nav-link" href="<?= base_url('master/projects') ?>" id="topnav-uielement">
                                            <i class="bx bx-desktop mr-2"></i>
                                            <span key="t-ui-elements"><?= $this->lang->line('menu_monitoring');?></span>

                                        </a>
                                    </li>
                                <?php } ?>
                                <!-- end Monitoring section -->

                                <?php if ((!empty($accessMenu)) && ($accessMenu->add_project == 1 || $accessMenu->add_update_milestone == 1 || $accessMenu->add_task == 1 || $accessMenu->edit_task == 1 || $accessMenu->delete_task == 1 || $accessMenu->add_activity == 1 || $accessMenu->delete_activity == 1)) { ?>
                                    <li class="nav-item dropdown <?php echo $add_update_project_plan; ?>">
                                        <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-dashboard"
                                            role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fa fa-tasks mr-2"></i><span key="t-dashboards"><?= $this->lang->line('menu_project_plan');?></span>
                                            <div class="arrow-down"></div>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="topnav-dashboard">
                                            <?php if (userPermission('add_task')) { ?>
                                                <a href="<?= base_url('taskactivity/add_task_view/'); ?>" class="dropdown-item"
                                                    key="t-default"><?= $this->lang->line('menu_add_task');?></a>
                                            <?php } ?>
                                            <?php if(userPermission('edit_task') || userPermission('delete_task')){ ?>
                                                <a href="<?= base_url('taskactivity/edittasklist/'); ?>" class="dropdown-item"
                                                key="t-default"><?= $this->lang->line('menu_edit_update_delete_task');?></a>
                                            <?php } ?>
                                            <?php if(userPermission('add_activity') || userPermission('edit_activity') ||  userPermission('delete_activity')){ ?>
                                                <a href="<?= base_url('taskactivity/createactivity'); ?>" class="dropdown-item"
                                                key="t-saas"><?= $this->lang->line('menu_add_delete_activity');?></a>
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
                                        class="nav-item  <?php if ((@$this->uri->segment(2) == 'projectprogress') && ($page == '')) {
                                                                echo 'active';
                                                            } ?> <?php echo $update_progress; ?>">
                                        <a class="nav-link <?php if ((@$this->uri->segment(2) == 'projectprogress') && ($page == '')) {
                                                                echo 'active';
                                                            } ?>"
                                            href="<?= base_url('taskactivity/projectprogress'); ?>" id="topnav-uielement">
                                            <i class="bx bx-edit mr-2"></i><span key="t-apps"><?= $this->lang->line('menu_task_activity');?></span>
                                        </a>
                                    </li>
                                <?php } ?>

                                 <?php if ((!empty($accessMenu)) && ($accessMenu->add_stage == 1 || $accessMenu->update_stage == 1 || $accessMenu->add_agency == 1 || $accessMenu->update_agency == 1 || $accessMenu->add_project == 1 || $accessMenu->add_user == 1 || $accessMenu->update_user == 1 || $accessMenu->add_update_milestone == 1 || $accessMenu->add_category == 1 || $accessMenu->update_category == 1 || $accessMenu->delete_category == 1)) { ?>
                                    <li class="nav-item dropdown <?php echo $masters; ?>">
                                        <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-dashboard"
                                            role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="bx bx-cog mr-2"></i><span key="t-dashboards"> <?= $this->lang->line('menu_master');?></span>
                                            <div class="arrow-down"></div>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="topnav-dashboard">
                                            <?php if ($accessMenu->add_agency == 1 || $accessMenu->update_agency == 1) { ?>
                                                <a href="<?= base_url('master/agencies'); ?>" class="dropdown-item"
                                                    key="t-saas"><?= $this->lang->line('menu_manage_agency');?></a>
                                            <?php }
                                            if ($accessMenu->add_project == 1 || $accessMenu->update_project == 1) { ?>
                                                <!-- <a href="<?= base_url('master/projects'); ?>" class="dropdown-item"
                                        key="t-default">Add/Update Project </a> -->
                                            <?php }
                                            if ($accessMenu->add_user == 1 || $accessMenu->update_user == 1) { ?>
                                                <a href="<?= base_url('master/users'); ?>" class="dropdown-item"
                                                    key="t-saas"><?= $this->lang->line('menu_manage_user');?></a>
                                            <?php }
                                            if ($accessMenu->add_stage == 1 || $accessMenu->update_stage == 1) { ?>
                                                <a href="<?= base_url('master/stage'); ?>" class="dropdown-item"
                                                    key="t-saas"><?= $this->lang->line('menu_manage_stage');?></a>
                                            <?php }
                                            if ($accessMenu->add_category == 1 || $accessMenu->update_category == 1 || $accessMenu->delete_category == 1) { ?>
                                                <a href="<?= base_url('master/category'); ?>" class="dropdown-item"
                                                    key="t-saas"><?= $this->lang->line('menu_manage_category');?></a>
                                            <?php }
                                            if ($accessMenu->add_update_milestone == 1) { ?>
                                                <!-- <a href="<?= base_url('ProjectFund/milestone'); ?>" class="dropdown-item text-nowrap"
                                        key="t-saas">Add/Update Payment Milestone</a> -->
                                            <?php } ?>
                                            <!-- <a href="<?= base_url('master/groups'); ?>" class="dropdown-item text-nowrap">Add/Update Group</a> -->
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
                                        class="nav-item dropdown <?php if ((@$this->uri->segment(2) == 'projectprogress') && (@$page == 'assigntts')) {
                                                                        echo ' active';
                                                                    } ?> <?php echo $ats; ?>">
                                        <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-dashboard"
                                            role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-user-cog mr-2"
                                                style="  font-size: 11px; margin-top: 3px;"></i><span key="t-dashboards"
                                                title="Task Tracking System"><?= $this->lang->line('menu_ats');?></span>
                                            <div class="arrow-down"></div>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="topnav-dashboard">
                                            <?php if(isset($accessMenu) && !empty($accessMenu) && $accessMenu->create_tts_task == 1){ ?>
                                                <a href="<?= base_url('taskactivity/projectprogress?page=assigntts'); ?>"
                                                class="dropdown-item" key="t-default"><?= $this->lang->line('menu_create_assign_ticket');?></a>
                                            <?php } ?>
                                            <?php if(isset($accessMenu) && !empty($accessMenu) && ($accessMenu->update_tts_task == 1 || $accessMenu->delete_tts_task == 1)){ ?>
                                                <a target="" href="<?= base_url('tts/task/ttstaskslist'); ?>" class="dropdown-item"
                                                key="t-default"><?= $this->lang->line('menu_manage_existing_ticket');?></a>
                                            <?php } ?>


                                        </div>
                                    </li>
                                <?php } ?>

                                <?php if ((!empty($accessMenu)) && ($accessMenu->add_update_invoice == 1 || $accessMenu->approve_reject_invoice == 1)) { ?>
                                    <li class="nav-item dropdown  <?php echo $invoice_management; ?>">
                                       <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-dashboard" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="bx bx-info-circle mr-2"></i><span key="t-dashboards"><?= $this->lang->line('invoice');?></span>
                                            <div class="arrow-down"></div>
                                        </a>

                                        <div class="dropdown-menu" aria-labelledby="topnav-dashboard">
                                            <a href="<?= base_url('ProjectFund/milestone') ?>" class="dropdown-item text-nowrap" key="t-saas"><?= $this->lang->line('add_update_payment_milestone');?></a>
                                            <a href="<?= base_url('/ProjectInvoice') ?>" class="dropdown-item text-nowrap" key="t-saas"><?= $this->lang->line('create_invoice');?></a>
                                        </div>
                                    </li>
                                <?php } ?>

                                <!--  <li class="nav-item ">
                                <a class="nav-link" href="<?= base_url('reporting'); ?>" id="topnav-uielement">
                                    <i class="fas fa-file-invoice mr-2"></i><span key="t-apps">Reports </span>
                                </a>
                            </li> -->

                                 <?php if ((!empty($accessMenu)) && ($accessMenu->view_report == 1 || $accessMenu->download_report == 1)) { ?>
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-dashboard"
                                            role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-file-invoice mr-2"></i><span key="t-dashboards"><?= $this->lang->line('menu_reports');?></span>
                                            <div class="arrow-down"></div>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="topnav-dashboard">
                                            <a href="<?= base_url('Reports/by_department'); ?>" class="dropdown-item"
                                                key="t-saas"><?= $this->lang->line('menu_by_department');?></a>
                                            <a href="<?= base_url('Reports/by_ats_issue'); ?>" class="dropdown-item"
                                                key="t-saas"><?= $this->lang->line('menu_by_issues');?></a>
                                            <a href="<?= base_url('Reports/by_fund'); ?>" class="dropdown-item" key="t-saas">
                                                <?= $this->lang->line('menu_by_funds');?></a>
                                            <a href="<?= base_url('Reports/by_activity'); ?>" class="dropdown-item"
                                                key="t-saas"><?= $this->lang->line('menu_by_activity');?></a>
                                            <a href="<?= base_url('Reports/by_work_status'); ?>" class="dropdown-item text-nowrap"
                                                key="t-saas"><?= $this->lang->line('menu_by_project_status');?></a>
                                            <a href="<?= base_url('Reports/by_tpi'); ?>" class="dropdown-item text-nowrap"
                                                key="t-saas"><?= $this->lang->line('menu_by_third_party_inspection');?></a>
                                            <a href="<?= base_url('Reports/by_mis_descriptive'); ?>" class="dropdown-item text-nowrap" key="t-saas">
                                                <?= $this->lang->line('menu_descriptive');?></a>
                                            <a href="<?= base_url('Reports/by_mis_commissioner'); ?>" class="dropdown-item text-nowrap" key="t-saas">
                                                <?= $this->lang->line('menu_review_meeting');?></a>
                                            <a href="<?= base_url('Reports/invoice_report'); ?>" class="dropdown-item text-nowrap"
                                                key="t-saas"><?= $this->lang->line('menu_invoice_report');?></a>
                                            <a href="<?= base_url('Reports/uc_report'); ?>" class="dropdown-item text-nowrap"
                                                key="t-saas"><?= $this->lang->line('menu_uc_report');?></a>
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
                                </a>
                            </li>-->
                                <?php
                                $cv_agency_id = $this->session->userdata('cv_agency_id');
                                $TpiObservationAssignAgencyCount = $this->CommonMdl->fetchNumRows('tbl_tpi_observation_history', array('agency_id' => $cv_agency_id));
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
                                <?php if ((!empty($accessMenu)) && ($accessMenu->view_dms == 1 || $accessMenu->add_dms == 1)) { ?>
                                    <li class="nav-item ">
                                        <a class="nav-link" href="<?= base_url('DMS'); ?>" id="topnav-uielement">
                                            <i class="fa fa-file mr-2"></i><span key="t-apps"><?= $this->lang->line('menu_dms');?> </span>
                                        </a>
                                    </li>
                                <?php } ?>
                                <?php if ((!empty($accessMenu)) && ($accessMenu->view_mom == 1)) { ?>
                                <li class="nav-item  <?=$momrecords?>">
                                        <a class="nav-link" href="<?= base_url('mom'); ?>" id="topnav-uielement">
                                            <i class="fa fa-file mr-2"></i><span key="t-apps"><?= $this->lang->line('menu_mom');?> </span>
                                        </a>
                                    </li>
                                    <?php }?>
                                <li class="nav-item d-none">
                                    <a class="nav-link" href="<?= base_url('inventaryManagement'); ?>" id="topnav-uielement">
                                        <i class="fas fa-user-cog mr-2"></i><span key="t-apps" class="mx-2">Inventory Management
                                        </span>
                                    </a>
                                </li>

                                <li class="nav-item mobileMenuTab">
                                    <a class="nav-link" href="<?= base_url('notification'); ?>" id="topnav-uielement">
                                        <i class="bx bx-bell mr-2"></i>
                                        <span key="t-notifications"> <?= $this->lang->line('notification');?></span>
                                        <span class="badge badge-danger badge-pill"
                                            style="color: #fff"><?= notificationCount($this->session->userdata('cv_user_id')) ?></span>
                                    </a>
                                </li>
                                <li class="nav-item mobileMenuTab">
                                    <a class="nav-link" href="<?= base_url('chat') ?>" id="topnav-uielement">
                                        <i class="bx bx-chat mr-2"></i>
                                        <span key="t-ui-chat"> Chat</span>
                                        <span class="badge badge-danger badge-pill"
                                            style="color: #fff"><?= user_unread_chat_count($this->session->userdata('cv_user_id')); ?></span>
                                    </a>
                                </li>
                                <li class="nav-item mobileMenuTab">
                                    <a class="nav-link"
                                        href="<?= base_url('master/insertAndUpdateUserData/' . encrypt($this->session->userdata('cv_user_id'))); ?>"
                                        id="topnav-uielement">
                                        <i class="bx bx-user mr-2"></i>
                                        <span key="t-profile"> Profile</span>
                                    </a>
                                </li>
                                <li class="nav-item mobileMenuTab">
                                    <a class="nav-link" href="<?= base_url('login/logout'); ?>" id="topnav-uielement">
                                        <i class="bx bx-power-off mr-2"></i>
                                        <span key="t-logout"> <?= $this->lang->line('menu_logout');?></span>
                                    </a>
                                </li>
                            </ul>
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
                                            <h6 class="m-0" key="t-notifications"><?= $this->lang->line('notification');?></h6>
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
                                        <span class="head_notification"><?= $this->lang->line('no_new_notification');?></span>
                                    <?php  } ?>

                                </div>
                                <div class="p-2 border-top">
                                    <a class="btn btn-sm btn-link font-size-14 btn-block text-center viewallNotif"
                                        href="<?= base_url('notification'); ?>">
                                        <i class="mdi mdi-arrow-right-circle mr-1"></i> <span key="t-view-more"><?= $this->lang->line('view_all_notifications');?></span>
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
                                    <span > <b><?= $this->lang->line('welcome');?></b><br><?= @$_SESSION['cv_user_full_name'].', <br>'.@$_SESSION['cv_user_designation'].',<br>'.getAgencyNameByUserId(@$_SESSION['cv_user_id']); ?></span>
                                    <a>
                               
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item"
                                    href="<?= base_url('master/insertAndUpdateUserData/' . encrypt($this->session->userdata('cv_user_id'))); ?>"><i
                                        class="bx bx-user font-size-16 align-middle mr-1"></i> <span
                                        key="t-profile"><?= $this->lang->line('menu_profile');?></span></a>

                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item text-danger" href="<?= base_url('login/logout'); ?>"><i
                                        class="bx bx-power-off font-size-16 align-middle mr-1 text-danger"></i> <span
                                        key="t-logout"><?= $this->lang->line('menu_logout');?></span></a>
                            </div>
                        </div>
                    </div>
                   </div>
                 </nav>
                </div>
            </div>
        </div>