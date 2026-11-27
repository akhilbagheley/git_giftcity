 <?php $accessMenu = userPermissionAllMenue();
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
    if ($segment2 == "viewrod") {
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
 <div id="mobile-page-loader" style="display:none;">
     <div class="mobile-spinner"></div><span class="loading-text">loading...</span>
 </div><!-- Mobile Navigation  -->
 <!-- Mobile Navigation  -->
 <div class="mobile-navigation">
     <div class="menu-list-mob">
         <ul class="mobile-list-menu custom_scrollbar">
           <?php if ((!empty($accessMenu)) && ($accessMenu->officer_dashboard_menu == 1 || $accessMenu->officer_dashboard == 1 || $accessMenu->cm_dashboard == 1 || $accessMenu->ps_dashboard == 1 || $accessMenu->simhasth_fund_dashboard == 1 || $accessMenu->atr_dashboard == 1)) { ?>
    <li class="more-menu position-relative dashboard__mobile__menu">
        <a href="javascript:void(0);" id="dashboard-menu-tab">
            <span class="menu-ic"><i class="fas fa-tachometer-alt"></i></span>
            <span class="menu-lbl"><?= $this->lang->line('menu_dashboard'); ?></span>
        </a>
        <div class="more-menu-list" id="dashboard-menu-list">
            <span class="menu-label-heading"><?= $this->lang->line('menu_dashboard'); ?> <p class="close-bt-menu"><i class="far fa-times-circle"></i></p></span>
            <ul class="more-list-option">
                
                
               

                <!-- Officer / CS Dashboard Check -->
                <?php if ((!empty($accessMenu)) && ($accessMenu->officer_dashboard_menu == 1)) { ?>
                    <li>
                        <a href="<?= base_url('MdDashboard') ?>">
                            <span class="more-m-icon"><i class="fas fa-tachometer-alt"></i></span>
                            MD Dashboard
                        </a>
                    </li>
                    <li class="<?php echo $dashboard2; ?>">
                        <a href="<?= base_url('PrimaryDashboard') ?>">
                            <span class="more-m-icon"><i class="fas fa-building"></i></span>
                            <?= $this->lang->line('menu_dashboard'); ?>
                        </a>
                    </li>
                    <li class="<?php echo $dashboard2; ?>">
                        <a href="<?= base_url('summarydashboard') ?>">
                            <span class="more-m-icon"><i class="fas fa-building"></i></span>
                            <?= $this->lang->line('menu_actionable_dashboard'); ?>
                        </a>
                    </li>
                <?php } ?>

               
                <!-- Inspection Dashboard Check -->
                <?php if ((!empty($accessMenu)) && ($accessMenu->atr_dashboard == 1)) { ?>
                    <li>
                        <a href="<?= base_url('ATRDashboard/index') ?>">
                            <span class="more-m-icon"><i class="fas fa-search"></i></span>
                            <?= $this->lang->line('inspection_dashboard'); ?>
                        </a>
                    </li>
                <?php } ?>
                <li>
                    <a href="<?= base_url('ProjectInspectionReview') ?>">
                        <span class="more-m-icon"><i class="fas fa-clipboard-list"></i></span>
                        Inspection Review
                    </a>
                </li>

            </ul>
        </div>
    </li>
<?php } ?>

             <?php
                if ((!empty($accessMenu)) && ($accessMenu->view_map == 1 || $this->session->userdata('cv_user_id') == 1)) { ?>

                 <li class=" <?php echo $dashboard; ?>">
                     <a href="<?= base_url('Map') ?>">
                         <span class="menu-ic"><i class="fas fa-map"></i></span>
                         <span class="menu-lbl">Map</span>
                     </a>
                 </li>
             <?php } ?>



             <?php
                if ((!empty($accessMenu)) && ($accessMenu->project_list == 1 || $this->session->userdata('cv_user_id') == 1)) { ?>

                 <li>
                     <a href="<?= base_url('master/Project_list') ?>">
                         <span class="menu-ic"><i class="fas fa-list-check"></i></span>
                         <span class="menu-lbl">Project List</span>
                     </a>
                 </li>
             <?php } ?>



             <?php
                if ((!empty($accessMenu)) && $accessMenu->add_project == 1 || $accessMenu->update_project == 1 || $accessMenu->add_project_approval == 1  || $accessMenu->add_project_detailed_report == 1 || $accessMenu->add_project_land_acquisition == 1 || $accessMenu->add_project_tech_adminstrative == 1 || $accessMenu->add_project_tender == 1 || $accessMenu->add_project_work_process == 1 || $accessMenu->add_fund_breakup == 1 || $accessMenu->add_project_dependencies == 1 || $accessMenu->add_project_contact_info == 1 || $accessMenu->add_project_location_coordinate == 1 || $accessMenu->add_project_oth_dependencies == 1) { ?>
                 <li class=" <?php if ($segment2 == "insertAndUpdateProjectData") {
                                    echo ' active';
                                } ?>">
                     <a href="<?= base_url('master/projects') ?>">
                         <span class="menu-ic"><i class="fas fa-desktop"></i></span>
                         <span class="menu-lbl"><?= $this->lang->line('menu_monitoring'); ?></span>
                     </a>
                 </li>
             <?php } ?>
             <?php
                if ((!empty($accessMenu) && $accessMenu->add_project_review_menu == 1)) { ?>
                 <li><a href="<?= base_url('projectReview') ?>"><span class="menu-ic"><i class="fas fa-check-circle"></i></span><span class="menu-lbl">Project Review</span></a></li>

             <?php } ?>


             <?php if ((!empty($accessMenu)) && ($accessMenu->view_report == 1 || $accessMenu->download_report == 1)) { ?>

                 <li class="more-menu position-relative">
                     <a href="javascript:void(0);" id="report-menu-tab">
                         <span class="menu-ic"><i class="fas fa-file-pdf"></i></span>
                         <span class="menu-lbl"><?= $this->lang->line('menu_reports'); ?></span>
                     </a>
                     <div class="more-menu-list" id="report-menu-list">
                         <span class="menu-label-heading">Reports <p class="close-bt-menu"><i class="far fa-times-circle"></i></p></span>
                         <ul class="more-list-option">

                             <li><a href="<?= base_url('Reports/by_department'); ?>"><span class="more-m-icon"><i class="fas fa-building"></i></span> <?= $this->lang->line('menu_by_department'); ?></a></li>

                            

                             <li><a href="<?= base_url('ReportsSection/MinisterialCommitteeDevelopmentWorkStatus'); ?>"><span class="more-m-icon"><i class="fas fa-file-signature"></i></span> AA, Tender & Work Order Status Report</a></li>

                             <li><a href="<?= base_url('ReportsSection/DepartmentWiseProjectSummaryReport'); ?>"><span class="more-m-icon"><i class="fas fa-th-list"></i></span> Project Status wise Summary Report</a></li>

                             <li><a href="<?= base_url('ReportsSection/ProjectSummaryReport'); ?>"><span class="more-m-icon"><i class="fas fa-clipboard-list"></i></span> Project In A Summary Report</a></li>

                             <li><a href="<?= base_url('ReportsSection/ProjectAddedLastUpdated'); ?>"><span class="more-m-icon"><i class="fas fa-history"></i></span> Project Added/ Last Updated</a></li>

                             <li><a href="<?= base_url('ReportsSection/ProjectLastRemark'); ?>"><span class="more-m-icon"><i class="fas fa-comment-dots"></i></span> Project Last Remark</a></li>

                             <?php if ($this->session->userdata('cv_user_id') == 1) { ?>
                                 <li><a href="<?= base_url('ReportsSection/LastLoginReport'); ?>"><span class="more-m-icon"><i class="fas fa-user-clock"></i></span> Last Login Report</a></li>
                             <?php } ?>

                             <li><a href="<?= base_url('ReportsSection/DailyReport'); ?>"><span class="more-m-icon"><i class="fas fa-calendar-check"></i></span> Daily Report</a></li>

                             <li><a href="<?= base_url('Dashboard/getagencyWiseProjectPhotosData'); ?>"><span class="more-m-icon"><i class="fas fa-camera"></i></span> Photo Count</a></li>

                             <li><a href="<?= base_url('Dashboard/getAgencyWiseProjectProgressData'); ?>"><span class="more-m-icon"><i class="fas fa-tasks"></i></span> Project Plan Status</a></li>

                             <li><a href="<?= base_url('Dashboard/dailyStatusReportSummery'); ?>"><span class="more-m-icon"><i class="fas fa-chart-line"></i></span> Daily Status Report (Summary)</a></li>

                             <li><a href="<?= base_url('Mediareport/index'); ?>"><span class="more-m-icon"><i class="fas fa-file-pdf"></i></span> Document Report</a></li>

                             <li><a href="<?= base_url('Attendance'); ?>"><span class="more-m-icon"><i class="fas fa-user-check"></i></span> Site Visit Attendance Report</a></li>

                             <li><a href="<?= base_url('ReportPMIS/projectInspectionSummary'); ?>"><span class="more-m-icon"><i class="fas fa-clipboard-check"></i></span> Project Inspection Summary</a></li>

                             <li><a href="<?= base_url('ReportPMIS/officerInspectionSummary'); ?>"><span class="more-m-icon"><i class="fas fa-user-tie"></i></span> Officer Inspection Summary</a></li>
                             <li><a href="<?= base_url('ProgressSummary'); ?>"><span class="more-m-icon"><i class="fas fa-user-tie"></i></span> Project Progress Summary</a></li>
                             <li><a href="<?= base_url('PMISReport/ProjectProgressHistory'); ?>"><span class="more-m-icon"><i class="fas fa-user-tie"></i></span> Project Progress History</a></li>
                             <li><a href="<?= base_url('PMISReport/TimeLineExceedProject'); ?>"><span class="more-m-icon"><i class="fas fa-user-tie"></i></span> Timeline Exceed Project</a></li>

                         </ul>
                     </div>
                 </li>
             <?php } ?>

             <?php if ((!empty($accessMenu)) && ($accessMenu->view_mom == 1)) { ?>
                 <li class="<?= $momrecords ?>">
                     <a href="<?= base_url('mom'); ?>">
                         <span class="menu-ic"><i class="fas fa-book"></i></span>
                         <span class="menu-lbl"><?= $this->lang->line('menu_mom'); ?></span>
                     </a>
                 </li>

             <?php } ?>

             <?php if ((!empty($accessMenu)) && ($accessMenu->view_mom == 1)) { ?>
                 <li class=" <?= $momrecords ?>">
                     <a href="<?= base_url('ProjectNocDependency/nocdependencylist'); ?>">
                         <span class="more-m-icon"><i class="fas fa-file-signature"></i></span>
                         <span class="menu-lbl">NOC</span>
                     </a>
                 </li>
             <?php } ?>

             <?php if ((!empty($accessMenu)) && ($accessMenu->decrease_progress == 1 || $accessMenu->edit_activity == 1)) { ?>
                 <?php if (isset($_GET['page'])) {
                        $page = $_GET['page'];
                    } else {
                        $page = '';
                    } ?>
                 <li class=" <?php if ((@$this->uri->segment(2) == 'projectprogress') && ($page == '')) {
                                    echo 'active';
                                } ?> <?php echo $update_progress; ?>">
                     <a href="<?= base_url('taskactivity/projectprogress'); ?>" class="<?php if ((@$this->uri->segment(2) == 'projectprogress') && ($page == '')) {
                                                                                            echo 'active';
                                                                                        } ?>">
                         <span class="more-m-icon"><i class="fas fa-tasks"></i></span>
                         <span class="menu-lbl"><?= $this->lang->line('menu_task_activity'); ?></span>
                     </a>

                 </li>

             <?php } ?>




             <?php if ($accessMenu->view_dms == 1 || $accessMenu->add_dms == 1) { ?>
                 <li class=" ">
                     <a href="<?= base_url('DMSystem'); ?>">
                         <span class="more-m-icon"><i class="fas fa-database"></i></span>
                         <span class="menu-lbl"><?= $this->lang->line('menu_dms'); ?></span>
                     </a>
                 </li>
             <?php } ?>

             <!-- <li class=" ">
                 <a href="javascript:void(0);">
                     <span class="more-m-icon"><i class="fas fa-file-signature"></i></span>
                     <span class="menu-lbl">ATS</span>
                 </a>
             </li> -->

             <?php if ($accessMenu->view_photo_video == 1 || $accessMenu->upload_photo_video == 1 ||  $accessMenu->edit_photo_video == 1 || $accessMenu->delete_photo_video == 1) { ?>
                 <li class=" ">
                     <a href="<?= base_url('ProjectPhotos/ProjectPhotoVideo'); ?>">
                         <span class="more-m-icon"><i class="fas fa-image"></i></span>
                         <span class="menu-lbl">Project Photo/Video</span>
                     </a>
                 </li>
             <?php } ?>

              <?php if ($accessMenu->raised_demand == 1 || $accessMenu->process_demand == 1 ||  $accessMenu->demand_view_demand_summary == 1 || $accessMenu->edit_process_demand == 1 ||  $accessMenu->delete_raised_demand == 1 ||  $accessMenu->view_demand == 1) { ?>
             <li class="more-menu position-relative">
                 <a href="javascript:void(0);" id="demand-menu-tab">
                     <span class="menu-ic"><i class="fas fa-file-invoice-dollar"></i></span>
                     <span class="menu-lbl">Demand</span>
                 </a>
                 <div class="more-menu-list" id="demand-menu-list">
                     <span class="menu-label-heading">Demand <p class="close-bt-menu"><i class="far fa-times-circle"></i></p></span>
                     <ul class="more-list-option">
                         <?php if ($accessMenu->raised_demand == 1) { ?>
                             <li>
                                 <a href="<?= base_url('FundDemand/FundDemandList'); ?>">
                                     <span class="more-m-icon"><i class="fas fa-hand-holding-usd"></i></span> Fund Demand
                                 </a>
                             </li>

                         <?php } ?>
                         <?php if ($accessMenu->process_demand == 1) { ?>
                             <li>
                                 <a href="<?= base_url('FundDemand/ProcessFundDemandList'); ?>">
                                     <span class="more-m-icon"><i class="fas fa-tasks"></i></span> Process Demand
                                 </a>
                             </li>
                         <?php } ?>
                     </ul>
                 </div>
             </li>
             <?php } ?>
             <?php if ($accessMenu->view_bhumipoojan == 1) { ?>
                 <li><a href="<?= base_url('BhoomipoojanAndLokarpan'); ?>"><span class="more-m-icon"><i class="fas fa-place-of-worship"></i></span>
                         <span class="menu-lbl">Bhoomipoojan & Lokarpan</span> </a></li>
             <?php  } ?>
             <?php if ((!empty($accessMenu)) && ($accessMenu->add_project == 1 || $accessMenu->add_update_milestone == 1 || $accessMenu->add_task == 1 || $accessMenu->edit_task == 1 || $accessMenu->delete_task == 1 || $accessMenu->add_activity == 1 || $accessMenu->delete_activity == 1)) { ?>
                 <li class="more-menu position-relative <?php echo $add_update_project_plan; ?>">
                     <a href="javascript:void(0);" id="projectPlan-menu-tab">
                         <span class="menu-ic"><i class="fas fa-project-diagram"></i></span>
                         <span class="menu-lbl">Project Plan</span>
                     </a>
                     <div class="more-menu-list" id="projectPlan-menu-list">
                         <span class="menu-label-heading">Project Plan <p class="close-bt-menu"><i class="far fa-times-circle"></i></p></span>
                         <ul class="more-list-option">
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
                     </div>
                 </li>
             <?php } ?>


             <?php if ((!empty($accessMenu)) && ($accessMenu->add_stage == 1 || $accessMenu->update_stage == 1 || $accessMenu->add_agency == 1 || $accessMenu->update_agency == 1 || $accessMenu->add_project == 1 || $accessMenu->add_user == 1 || $accessMenu->update_user == 1 || $accessMenu->add_update_milestone == 1 || $accessMenu->add_category == 1 || $accessMenu->update_category == 1 || $accessMenu->delete_category == 1)) { ?>

                 <li>
                     <a href="<?= base_url('master/agencies'); ?>">
                         <span class="menu-ic"><i class="fa-solid fa-shield-halved"></i></span>
                         <span class="menu-lbl">Admin</span>
                     </a>
                 </li>





                 <li class="more-menu position-relative d-none">
                     <a href="javascript:void(0);" id="master-menu-tab">
                         <span class="menu-ic"><i class="fas fa-cogs"></i></span>
                         <span class="menu-lbl"><?= $this->lang->line('menu_master'); ?></span>
                     </a>
                     <div class="more-menu-list" id="master-menu-list">
                         <span class="menu-label-heading"><?= $this->lang->line('menu_master'); ?> <p class="close-bt-menu"><i class="far fa-times-circle"></i></p></span>
                         <ul class="more-list-option">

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


                     </div>
                 </li>
             <?php } ?>
             <?php if ((!empty($accessMenu)) && ($accessMenu->add_update_invoice == 1 || $accessMenu->approve_reject_invoice == 1)) { ?>
                 <li class="more-menu position-relative d-none <?php echo $invoice_management; ?>">
                     <a href="javascript:void(0);" id="invoice-menu-tab">
                         <span class="menu-ic"><i class="fas fa-file-invoice-dollar"></i></span>
                         <span class="menu-lbl"><?= $this->lang->line('invoice'); ?></span>
                     </a>
                     <div class="more-menu-list" id="invoice-menu-list">
                         <span class="menu-label-heading">Invoice <p class="close-bt-menu"><i class="far fa-times-circle"></i></p></span>
                         <ul class="more-list-option">
                             <li>
                                 <a href="<?= base_url('ProjectFund/milestone') ?>">
                                     <span class="more-m-icon"><i class="fas fa-money-check-alt"></i></span> <?= $this->lang->line('add_update_payment_milestone'); ?>
                                 </a>
                             </li>
                             <li>
                                 <a href="<?= base_url('/ProjectInvoice') ?>">
                                     <span class="more-m-icon"><i class="fas fa-file-invoice-dollar"></i></span> <?= $this->lang->line('create_invoice'); ?>
                                 </a>
                             </li>
                         </ul>
                     </div>
                 </li>
             <?php } ?>

             <?php if ($accessMenu->inspection == 1) { ?>
                 <li class="more-menu position-relative">
                     <a href="javascript:void(0);" id="inspection-menu-tab">
                         <span class="menu-ic"><i class="fas fa-search"></i></span>
                         <span class="menu-lbl">Inspection</span>
                     </a>
                     <div class="more-menu-list" id="inspection-menu-list">
                         <span class="menu-label-heading">Inspection <p class="close-bt-menu"><i class="far fa-times-circle"></i></p></span>
                         <ul class="more-list-option">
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
                                         <span class="more-m-icon"><i class="fas fa-user-check"></i></span>Officer Wise Summary
                                     </a>
                                 </li>
                             <?php } ?>
                             <?php if ($accessMenu->action_taken_inspection == 1) { ?>
                                 <li>
                                     <a href="<?= base_url('ProjectInspection/actionTacking'); ?>">
                                         <span class="more-m-icon"><i class="fas fa-user-check"></i></span>Action Taken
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
                     </div>
                 </li>
             <?php  } ?>

              <?php if ((!empty($accessMenu)) && ($accessMenu->add_invoice == 1 || $accessMenu->edit_invoice == 1 || $accessMenu->delete_invoice == 1 || $accessMenu->process_invoice == 1 || $accessMenu->invoice_dashboard == 1)) { ?>
                 <li><a href="<?= base_url('Invoice'); ?>"><span class="more-m-icon"><i class="fas fa-image"></i></span> <span class="menu-lbl">Invoice</span></a></li>
             <?php  } ?>

             <?php if ($accessMenu->field_testing == 1) { ?>
                 <li class="more-menu position-relative">
                     <a href="javascript:void(0);" id="fieldTesting-menu-tab">
                         <span class="menu-ic"><i class="fas fa-microscope"></i></span>
                         <span class="menu-lbl">Filed Testing</span>
                     </a>
                     <div class="more-menu-list" id="fieldTesting-menu-list">
                         <span class="menu-label-heading">Filed Testing <p class="close-bt-menu"><i class="far fa-times-circle"></i></p></span>
                         <ul class="more-list-option">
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
                     </div>
                 </li>
             <?php  } ?>

             <?php if ($accessMenu->manuals == 1) { ?>
                 <li><a href="<?= base_url('training/manualView'); ?>"><span class="more-m-icon"><i class="fas fa-book-reader"></i></span> <span class="menu-lbl">Manuals</span></a></li>
             <?php  } ?>

             <li><a href="<?= base_url('chat'); ?>"><span class="more-icon"><i class="fa-solid fa-comments"></i></span> <span class="menu-lbl">User Support</span></a></li>


             <!-- <li class="more-menu position-relative">
                <a href="javascript:void(0);" id="more-menu-btn">
                    <span class="menu-ic"><i class="fas fa-ellipsis-h"></i></span>
                    <span class="menu-lbl">More</span>
                </a>
                <div class="more-menu-list" id="more-menu-list">
                    <span class="menu-label-heading">Other Options<p class="close-bt-menu"><i class="far fa-times-circle"></i></p></span>
                    <ul class="more-list-option">
                        <li class="has-submenu">
                            <a href="javascript:void(0);" class="project-plan-link">
                                <span class="more-m-icon"><i class="fas fa-cogs"></i> </span>Master<span class="submenu-toggle-icon"><i class="fas fa-chevron-down"></i></span>
                            </a>
                            <ul class="sub-submenu">
                                <li>
                                    <a href="javascript:void(0);">
                                        <span class="more-m-icon"><i class="fas fa-building"></i></span> Manage Agency
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);">
                                        <span class="more-m-icon"><i class="fas fa-user-cog"></i></span> Manage User
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);">
                                        <span class="more-m-icon"><i class="fas fa-stream"></i></span> Manage Stage
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);">
                                        <span class="more-m-icon"><i class="fas fa-tags"></i></span> Manage Category
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);">
                                        <span class="more-m-icon"><i class="fas fa-book"></i></span> Training Manual
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);">
                                        <span class="more-m-icon"><i class="fas fa-book"></i></span> Manage Mom Type
                                    </a>
                                </li>


                            </ul>

                        </li>
                        <li class="has-submenu">
                            <a href="javascript:void(0);" class="project-plan-link">
                                <span class="more-m-icon"><i class="fas fa-file-invoice-dollar"></i> </span>Invoice<span class="submenu-toggle-icon"><i class="fas fa-chevron-down"></i></span>
                            </a>
                            <ul class="sub-submenu">
                                <li>
                                    <a href="javascript:void(0);">
                                        <span class="more-m-icon"><i class="fas fa-money-check-alt"></i></span> Add/Update Payment Milestone
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);">
                                        <span class="more-m-icon"><i class="fas fa-file-invoice-dollar"></i></span> Create Invoice
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li><a href="javascript:void(0);"><span class="more-m-icon"><i class="fas fa-file-signature"></i></span> ATS</a></li>
                        <li><a href="javascript:void(0);"><span class="more-m-icon"><i class="fas fa-folder-open"></i></span> DMS</a></li>
                    </ul>
                </div>
            </li> -->


         </ul>
     </div>
 </div>



 <button type="button" class="uw-widget-custom-trigger" id="accessbility-mobile"><i class="fas fa-universal-access"></i></button>
 <div class="accessbility-mobile-card">
     <div class="accesbility-card-header">
         <h3 class="accessbility-title">Accessibility options</h3>
         <a href="javascript:void(o);" class="mobile-close-dailouge"><i class="fas fa-times-circle"></i></a>
     </div>
     <div class="accesbility-panel-body">
         <ul class="menu-accessibility">
             <li>
                 <a href="javascript:void(0);" class="font-decrease" title="Decrease font size">
                     <i class="fas fa-minus"></i><span class="access-mobile-lbl"> A</span>
                 </a>
             </li>
             <li>
                 <a href="javascript:void(0);" class="font-reset" title="Reset font size">
                     <i class="fas fa-font"></i>
                 </a>
             </li>
             <li>
                 <a href="javascript:void(0);" class="font-increase" title="Increase font size">
                     <i class="fas fa-plus"></i><span class="access-mobile-lbl"> A</span>
                 </a>
             </li>
             <li><a href="javascript:void(0);" class="theme-light"><i class="bi bi-brightness-high-fill"></i><span class="access-mobile-lbl">Light Theme</span></a></li>
             <li><a href="javascript:void(0);" class="theme-dark"><i class="bi bi-moon-stars-fill"></i><span class="access-mobile-lbl"> Dark Theme</span></a></li>
             <li> <a class="" href="<?php echo base_url('master/switchLang/english'); ?>"><span class="access-mobile-lbl">English</span></a></li>
             <li> <a class="" href="<?php echo base_url('master/switchLang/hindi'); ?>"><span class="access-mobile-lbl">हिन्दी</span></a></li>
         </ul>
     </div>
 </div>