<!DOCTYPE html>
<html lang="en">

<head>
   <title><?= $this->lang->line('project_meta_tittle') ?> Dashboard</title>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
   <!-- DataTables CSS -->
   <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
   <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
   <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
   <link href="<?= base_url('new_assets/css/glightbox.min.css'); ?>" rel="stylesheet" />
   <!-- Owl Carousel CSS -->
   <link href="<?= base_url('new_assets/css/owl.carousel.min.css'); ?>" rel="stylesheet" />
   <link href="<?= base_url('new_assets/css/owl.theme.default.min.css'); ?>" rel="stylesheet" />
   <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
   <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
   <script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
   <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script> 
   <?php $this->load->view('common/dashhead'); ?>
   <link href="<?= base_url('assets/public/css/css/new-layout.css'); ?>" rel="stylesheet" />
   <style>
      .sub-card-black {
         color: black;
      }

      .font12Zise {
         font-size: 12px !important;
      }

      #map {
         height: 100vh;
         width: 100%;
      }

      #dynamicModal {
         z-index: 1060;
      }

      #dynamicModalForPhotosAndVideo {
         z-index: 1065;
      }
   </style>
</head>
<!--  -->

<body class="theme-light">
   <?php $this->load->view('common/dashheader'); ?>
   <main>
      <div class="page-header-view primary-dashboard-page-header">
         <div class="container-fluid">
            <div class="page-top-title page-header m-0 primary-dashboard-titlebar">
               <h2><i class="fas fa-chart-pie primary-dashboard-title-icon" aria-hidden="true"></i> <?= $this->lang->line('menu_dashboard') ?></h2>
               <div class="primary-dashboard-login">
                  <i class="fas fa-history" aria-hidden="true"></i>
                  <div>
                     <span>Last logged in</span>
                     <strong>
                        <?php
                        $lastLogin = $this->session->userdata('cv_user_last_login');

                        if (!empty($lastLogin) && $lastLogin != '1970-01-01 00:00:00' && $lastLogin != '0000-00-00 00:00:00') {
                           echo date("d-M-Y H:i", strtotime($lastLogin));
                        } else {
                           echo '-';
                        }
                        ?>
                     </strong>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="container-fluid">
         <div class="main-body-content">
            <div class="card simastha-card md-filter-card">
               <div class="card-body md-filter-body">
                  <div class="accordion filter-accordian dark-accordian-title" id="accordionSidebarCount">
                     <button type="button" class="accordian-btn collapsed" id="headingFilterCount" data-toggle="collapse" data-target="#collapseFilterCount"
                        aria-expanded="false" aria-controls="collapseFilterCount">
                        <i class="fas fa-sliders-h md-filter-icon" aria-hidden="true"></i>
                        <span class="md-filter-heading"><strong>Filters</strong><small>Refine your dashboard view</small></span>
                        <span class="md-filter-toggle-label" aria-hidden="true"><span class="md-filter-show">Show filters</span><span class="md-filter-hide">Hide filters</span></span>
                        <i class="fas fa-chevron-down md-filter-chevron" aria-hidden="true"></i>
                     </button>
                     <div id="collapseFilterCount" class="collapse" aria-labelledby="headingFilterCount"
                        data-parent="#accordionSidebarCount">
                        <div class="filter-accordian-content">
                           <div class="counter-dashboard-card form-layout form-group-label">
                              <div class="row">
                                 <div class="col-lg-3 col-sm-4 col-12">
                                    <div class="form-group">
                                       <label for="district_id"><?= $this->lang->line('district_s') ?></label>
                                       <select name="project_districts_id[]" id="district_id" class="form-control project_districts_id" multiple="multiple">
                                          <?php
                                          if (!empty($district_list)) {
                                             foreach ($district_list as $district) { ?>
                                                <option value="<?= $district->district_id; ?>"
                                                   data-id="<?= encrypt($district->district_id) ?>">
                                                   <?= $district->district_name; ?>
                                                </option>
                                          <?php }
                                          } ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-3 col-sm-4 col-12">
                                    <div class="form-group">
                                       <label for="department_id"><?= $this->lang->line('department') ?></label>
                                       <select class="form-select department_select" id="department_id" name="department_id[]" multiple="multiple" aria-label="Default select example">
                                          <?php if (!empty($department_list)) {
                                             foreach ($department_list as $dptVal) { ?>
                                                <option value="<?php echo $dptVal->department_id; ?>">
                                                   <?php echo $dptVal->department; ?>
                                                </option>
                                          <?php }
                                          } ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-3 col-sm-4 col-12">
                                    <div class="form-group">
                                       <label for="agency_id"><?= $this->lang->line('executing_agency') ?></label>
                                       <select class="form-select agency_select" id="agency_id" name="agency_id[]" multiple="multiple" aria-label="Default select example">
                                          <?php if (!empty($agency_list)) {
                                             foreach ($agency_list as $agencyVal) { ?>
                                                <option value="<?php echo $agencyVal->agency_id; ?>">
                                                   <?php echo $agencyVal->agency; ?>
                                                </option>
                                          <?php }
                                          } ?>
                                       </select>
                                    </div>
                                 </div>
                                 <!-- ./col -->
                                 <div class="col-lg-3 col-sm-4 col-12">
                                    <div class="form-group">
                                       <label for="project_id"><?= $this->lang->line('project') ?></label>
                                       <select class="form-control project_select" name="project_id[]" id="project_id" multiple="multiple">
                                          <?php
                                          if (!empty($project_list)) {
                                             foreach ($project_list as $proVal) {
                                          ?>
                                                <option value="<?= $proVal->project_id; ?>" data-id="<?= encrypt($proVal->project_id) ?>"><?= $proVal->project_title; ?></option>
                                          <?php }
                                          } ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-3 col-sm-4 col-12">
                                    <div class="form-group">
                                       <label for="is_critical"><?= $this->lang->line('critical_project') ?></label>
                                       <select name="is_critical" id="is_critical" class="form-control">
                                          <option value="">--Select--</option>
                                          <option value="1"><?= $this->lang->line('yes') ?></option>
                                          <option value="0"><?= $this->lang->line('no') ?></option>
                                       </select>
                                    </div>
                                 </div>
                                 <!-- ./col -->

                                 <!-- ./col -->
                                 <div class="col-lg-3 col-sm-4 col-12">
                                    <div class="form-group">
                                       <label for="project_category_id"><?= $this->lang->line('project_category') ?></label>
                                       <select name="project_category_id" id="project_category_id" class="form-control" multiple="multiple">

                                          <?php
                                          if (!empty($Category_List)) {
                                             foreach ($Category_List as $cateVal) { ?>
                                                <option value="<?= $cateVal->project_category_id; ?>"
                                                   data-id="<?= encrypt($cateVal->project_category_id) ?>">
                                                   <?= $cateVal->category_name; ?>
                                                </option>
                                          <?php }
                                          } ?>
                                       </select>
                                    </div>
                                 </div>

                                 <!-- ./col  1 = High, 2 = Medium, 3 = Low-->
                                 <div class="col-lg-3 col-sm-4 col-12 ">
                                    <div class="form-group">
                                       <label for="project_priority"><?= $this->lang->line('project_priority') ?></label>
                                       <select name="project_priority" id="project_priority" class="form-control">
                                          <option value="">--Select--</option>
                                          <option value="1">High</option>
                                          <option value="2">Medium</option>
                                          <option value="3">Low</option>
                                       </select>
                                    </div>
                                 </div>

                                 <!-- ./col 1 = Temporary, 2 = Permanent-->
                                 <div class="col-lg-3 col-sm-4 col-12 ">
                                    <div class="form-group">
                                       <label for="infrastructure_type">Infra Type</label>
                                       <select name="infrastructure_type" id="infrastructure_type" class="form-control">
                                          <option value="">--Select--</option>
                                          <option value="1">Temporary</option>
                                          <option value="2">Permanent</option>
                                       </select>
                                    </div>
                                 </div>
                                 <!-- ./col -->

                                 <!-- ./col -->
                                 <div class="col-lg-3 col-sm-4 col-12 ">
                                    <div class="form-group">
                                       <label for="committee_approval"><?= $this->lang->line('cs_committee_approval') ?></label>
                                       <select name="committee_approval" id="committee_approval" class="form-control">
                                          <option value="">--Select--</option>
                                          <option value="1">Yes</option>
                                          <option value="2">Pending</option>
                                          <option value="3">Not Required</option>
                                       </select>
                                    </div>
                                 </div>
                                 <!-- ./col -->
                                 <!-- ./col -->
                                 <div class="col-lg-3 col-sm-4 col-12 ">
                                    <div class="form-group">
                                       <label for="mantri_approval"><?= $this->lang->line('mantri_parishad_approval') ?></label>
                                       <select name="mantri_approval" id="mantri_approval" class="form-control">
                                          <option value="">--Select--</option>
                                          <option value="1">Yes</option>
                                          <option value="2">Pending</option>
                                          <option value="3">Not Required</option>
                                       </select>
                                    </div>
                                 </div>
                                 <!-- ./col -->


                                 <!-- ./col -->
                                 <div class="col-lg-3 col-sm-4 col-12 ">
                                    <div class="form-group">
                                       <label for="sfc_efc_psc_approvals"><?= $this->lang->line('sfc_efc_psc_approvals') ?></label>
                                       <select name="sfc_efc_psc_approvals" id="sfc_efc_psc_approvals" class="form-control lastUpdatedFilters">
                                          <option value="">--Select--</option>
                                          <option value="1">Completed</option>
                                          <option value="2">Pending</option>
                                          <option value="3">Not Required</option>
                                       </select>
                                    </div>
                                 </div>
                                 <!-- ./col -->
                                 <div class="col-lg-3 col-sm-4 col-12 ">
                                    <div class="form-group">
                                       <label for="dpr_status">DPR Status</label>
                                       <!-- 1->Under Preparation, 2->Prepared, 3->Tender with DPR, 4->DPR Not Required -->
                                       <select name="dpr_status" id="dpr_status" class="form-control lastUpdatedFilters">
                                          <option value="">--Select--</option>
                                          <option value="1">Under Preparation</option>
                                          <option value="2">Prepared</option>
                                          <option value="3">Tender with DPR</option>
                                          <option value="3">DPR Not Required</option>
                                       </select>
                                    </div>
                                 </div>

                                 <!-- ./col -->
                                 <div class="col-lg-3 col-sm-4 col-12 ">
                                    <div class="form-group">
                                       <label for="tender_published">Tender Published</label>
                                       <select name="tender_published" id="tender_published" class="form-control lastUpdatedFilters">
                                          <option value="">--Select--</option>
                                          <option value="1">Yes</option>
                                          <option value="0">No</option>
                                       </select>
                                    </div>
                                 </div>
                                 <!-- ./col -->
                                 <div class="col-lg-3 col-sm-4 col-12 ">
                                    <div class="form-group">
                                       <label for="technical_evaluation">Technical Evaluation</label>
                                       <select name="technical_evaluation" id="technical_evaluation" class="form-control lastUpdatedFilters">
                                          <option value="">--Select--</option>
                                          <option value="1">Yes</option>
                                          <option value="0">No</option>
                                       </select>
                                    </div>
                                 </div>
                                 <!-- ./col -->
                                 <div class="col-lg-3 col-sm-4 col-12 ">
                                    <div class="form-group">
                                       <label for="financial_evaluation">Financial Evaluation</label>
                                       <select name="financial_evaluation" id="financial_evaluation" class="form-control lastUpdatedFilters">
                                          <option value="">--Select--</option>
                                          <option value="1">Yes</option>
                                          <option value="0">No</option>
                                       </select>
                                    </div>
                                 </div>
                                 <!-- ./col -->
                                 <div class="col-lg-3 col-sm-4 col-12 ">
                                    <div class="form-group">
                                       <label for="financial_sanction">Financial Sanction</label>
                                       <select name="financial_sanction" id="financial_sanction" class="form-control lastUpdatedFilters">
                                          <option value="">--Select--</option>
                                          <option value="1">Yes</option>
                                          <option value="0">No</option>
                                       </select>
                                    </div>
                                 </div>
                                 <!-- ./col -->
                                 <div class="col-lg-3 col-sm-4 col-12 ">
                                    <div class="form-group">
                                       <label for="loi_issued">LOI status</label>
                                       <select name="loi_issued" id="loi_issued" class="form-control lastUpdatedFilters">
                                          <option value="">--Select--</option>
                                          <option value="1">Issues</option>
                                          <option value="0">Pending</option>
                                       </select>
                                    </div>
                                 </div>
                                 <!-- ./col -->
                                 <div class="col-lg-3 col-sm-4 col-12 ">
                                    <div class="form-group">
                                       <label for="agreement_signed">Agreement Status</label>
                                       <select name="agreement_signed" id="agreement_signed" class="form-control lastUpdatedFilters">
                                          <option value="">--Select--</option>
                                          <option value="1">Yes</option>
                                          <option value="0">Pending</option>
                                       </select>
                                    </div>
                                 </div>
                                 <!-- ./col -->
                                 <div class="col-lg-3 col-sm-4 col-12 ">
                                    <div class="form-group">
                                       <label for="work_order_issued">Work Order</label>
                                       <select name="work_order_issued" id="work_order_issued" class="form-control lastUpdatedFilters">
                                          <option value="">--Select--</option>
                                          <option value="1">Completed</option>
                                          <option value="0">Pending</option>
                                       </select>
                                    </div>
                                 </div>
                                 <!-- ./col -->
                                 <div class="col-lg-3 col-sm-4 col-12 d-none">
                                    <div class="form-group">
                                       <label for="project_plan">Project Plan</label>
                                       <select name="project_plan" id="project_plan" class="form-control lastUpdatedFilters">
                                          <option value="">--Select--</option>
                                          <option value="1">Yes</option>
                                          <option value="0">No</option>
                                       </select>
                                    </div>
                                 </div>
                                 <!-- ./col -->
                                 <div class="col-lg-3 col-sm-4 col-12 ">
                                    <div class="form-group">
                                       <label for="cost_range">Cost Range</label>
                                       <select name="cost_range[]" id="cost_range" class="form-control lastUpdatedFilters" multiple="multiple">
                                          <option value="">--Select--</option>
                                          <option value=" <= 50000000 ">0-5 Cr</option>
                                          <option value="BETWEEN 50000000 AND 100000000">5-10 Cr</option>
                                          <option value="BETWEEN 100000000 AND 250000000">10-25 Cr</option>
                                          <option value="BETWEEN 250000000 AND 400000000">25-40 Cr</option>
                                          <option value="BETWEEN 400000000 AND 500000000">40-50 Cr</option>
                                          <option value="BETWEEN 500000000 AND 1000000000">50-100 Cr</option>
                                          <option value=">= 1000000000">100 Cr. and above</option>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-12 md-filter-actions">
                                    <button type="button" id="btnSearch" class="btn btn-search1" onclick="applyAllFilters()"><i class="fas fa-search" aria-hidden="true"></i> Search</button>
                                    <button type="reset" class="btn btn-reset1" onclick="resetAllFilters();"><i class="fas fa-undo" aria-hidden="true"></i> Reset</button>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <!-- ./filter -->
            <div class="cs-dashboard-tab-warapper primary-dashboard-workspace">
               <div class="cs-tabs-navbar primary-dashboard-tabs">
                  <ul class="nav nav-tabs" id="myTab" role="tablist">

                     <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="summaryTabViewPage-tab"
                           data-toggle="tab" data-target="#summaryTabViewPage"
                           type="button" role="tab">
                           <i class="fas fa-chart-pie" aria-hidden="true"></i>
                           <span><?= $this->lang->line('summary_dashboard') ?></span>
                        </button>
                     </li>

                     <li class="nav-item" role="presentation">
                        <button class="nav-link" id="delayMonitoringTabViewPage-tab"
                           data-toggle="tab" data-target="#delayMonitoringTabViewPage"
                           type="button" role="tab">
                           <i class="fas fa-business-time" aria-hidden="true"></i>
                           <span>Delay Monitoring</span>
                        </button>
                     </li>

                     <li class="nav-item" role="presentation">
                        <button class="nav-link" id="departmentWiseSummaryTabViewPage-tab"
                           data-toggle="tab" data-target="#departmentWiseSummaryTabViewPage"
                           type="button" role="tab">
                           <i class="fas fa-building" aria-hidden="true"></i>
                           <span><?= $this->lang->line('department_wise_summary') ?></span>
                        </button>
                     </li>

                     <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tenderCallWiseSummaryTabViewPage-tab"
                           data-toggle="tab" data-target="#tenderCallWiseSummaryTabViewPage"
                           type="button" role="tab">
                           <i class="fas fa-gavel" aria-hidden="true"></i>
                           <span><?= $this->lang->line('tender_call_wise_summary') ?></span>
                        </button>
                     </li>

                     <li class="nav-item" role="presentation">
                        <button class="nav-link" id="projectPlanTimelineTabViewPage-tab"
                           data-toggle="tab" data-target="#projectPlanTimelineTabViewPage"
                           type="button" role="tab">
                           <i class="fas fa-stream" aria-hidden="true"></i>
                           <span><?= $this->lang->line('project_plan_timeline') ?></span>
                        </button>
                     </li>

                     <!-- <li class="nav-item  d-none" role="presentation">
                                <button class="nav-link" id="mapsTabViewPage-tab"
                                    data-toggle="tab" data-target="#mapsTabViewPage"
                                    type="button" role="tab"
                                    onclick="getallKmlAsperthefilter()">
                                    <?= $this->lang->line('maps') ?>
                                </button>
                            </li> -->

                  </ul>
               </div>
               <div class="tab-content tab-content-card bg-skyblue p-2 primary-dashboard-tab-content">
                  <!-- Tab 1 -->
                  <div class="tab-pane fade show active" id="summaryTabViewPage">

                     <?php //$this->load->view('primary_dashboard/summaryTabViewPage');
                     ?>
                     <!-- <div id="photoSliderView"></div> -->
                     <div id="summaryTabViewPageContent"></div>
                  </div>

                  <!-- Tab 2 -->
                  <div class="tab-pane fade" id="delayMonitoringTabViewPage">
                     <div class="tab__preview__delay p-2" id="completeDelayedMonitoringAjaxPage">

                     </div>
                  </div>

                  <!-- Tab 3 -->
                  <div class="tab-pane fade" id="departmentWiseSummaryTabViewPage">
                     <?php // $this->load->view('primary_dashboard/departmentWiseSummaryTabViewPage');
                     ?>
                  </div>

                  <!-- Tab 4 -->
                  <div class="tab-pane fade" id="tenderCallWiseSummaryTabViewPage">
                     <?php // $this->load->view('primary_dashboard/tenderCallWiseSummaryTabViewPage');
                     ?>
                  </div>

                  <!-- Tab 5 -->
                  <div class="tab-pane fade" id="projectPlanTimelineTabViewPage">
                     <?php // $this->load->view('primary_dashboard/projectPlanTimelineTabViewPage');
                     ?>
                     <div class="card shadow-none rounded-4 mb-1 simastha-card">
                        <div class="card-body p-2">
                           <div class="accordion filter-accordian dark-accordian-title" id="tabAccordianViewProjectPlan">
                              <a class="accordian-btn" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseFilterCountTabsProjectPlan"
                                 aria-expanded="true" aria-controls="collapseFilterCountTabsProjectPlan">
                                 <i class="fas fa-search"></i>
                                 <span>Project Plan (Stages, Task, Activities)</span>
                              </a>
                              <div id="collapseFilterCountTabsProjectPlan" class="collapse show" aria-labelledby="headingFilterCount"
                                 data-parent="#tabAccordianViewProjectPlan">
                                 <div class="filter-accordian-content pt-2 px-2">
                                    <div class="counter-dashboard-card form-layout">
                                       <div id="project-plan"></div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>

                  </div>

                  <!-- Tab 6 -->
                  <!-- <div class="tab-pane fade d-none" id="mapsTabViewPage">
                            <?php //$this->load->view('primary_dashboard/mapsTabViewPage');
                              ?>
                        </div> -->

               </div>
            </div>
         </div>
      </div>
   </main>

   <!-- Reusable Modal -->
   <div class="modal simastha-modal fade" id="dynamicModalForPhotosAndVideo" role="dialog" aria-labelledby="dynamicModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
      <div class="modal-dialog modal-xl" role="document">
         <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title" id="dynamicModalLabel"></h5>
               <button type="button" class="close dynamicModalClose" aria-label="Close">
                  <span>&times;</span>
               </button>
            </div>
            <div class="modal-body">
               <div class="grid-view-tbl table-responsive" id="dynamicModalContent">
                  loading...
               </div>
            </div>
         </div>
      </div>
   </div>
   <!-- Photo & Videos -->
   <div class="modal simastha-modal fade" id="viewAllModal" role="dialog" aria-labelledby="viewAllModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
         <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title" id="viewAllModalLabel">All Project List</h5>
               <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
               </button>
            </div>
            <div class="modal-body modal-grid-view">
               <!-- Data will be loaded here -->
               <div id="modalDataContainer" class="text-center">
                  <i class="fa fa-spinner fa-spin"></i> Loading...
               </div>
            </div>
         </div>
      </div>
   </div>

   <div id="listingModal6" class="modal fade simastha-modal" role="dialog">
      <div class="modal-dialog modal-xl">
         <div class="modal-content">
            <div class="modal-header">
               <h4 class="modal-title">Project Approval Details</h4>
               <button type="button" class="close" data-dismiss="modal" style="color: #fff;">&times;</button>
               <!-- <button onclick="exportPopupTable('PopupTableProjectApprovalTbl','ProjectApproval')">Export Table</button> -->
            </div>
            <div class="modal-body">
            </div>
         </div>
      </div>
   </div>
   <div id="departmentList" class="modal fade simastha-modal" role="dialog">
      <div class="modal-dialog modal-xl">
         <div class="modal-content">
            <div class="modal-header">
               <h4 class="modal-title">Department List</h4>
               <button type="button" class="close" data-dismiss="modal" style="color: #fff;">&times;</button>
               <!-- <button onclick="exportPopupTable('PopupTableProjectApprovalTbl','ProjectApproval')">Export Table</button> -->
            </div>
            <div class="modal-body">
            </div>
         </div>
      </div>
   </div>
   <div id="ProjectList" class="modal fade simastha-modal" role="dialog">
      <div class="modal-dialog modal-xl">
         <div class="modal-content">
            <div class="modal-header">
               <h4 class="modal-title">Department List</h4>
               <button type="button" class="close" data-dismiss="modal" style="color: #fff;">&times;</button>
               <!-- <button onclick="exportPopupTable('PopupTableProjectApprovalTbl','ProjectApproval')">Export Table</button> -->
            </div>
            <div class="modal-body">
            </div>
         </div>
      </div>
   </div>

   <div class="modal simastha-modal fade" id="dynamicModal" role="dialog" aria-labelledby="dynamicModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
      <div class="modal-dialog modal-xl" role="document">
         <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title" id="dynamicModalLabel"></h5>
               <button type="button" class="close dynamicModalClose" aria-label="Close">
                  <span>&times;</span>
               </button>
            </div>
            <div class="modal-body">
               <div class="grid-view-tbl table-responsive" id="dynamicModalContent">
                  loading...
               </div>
            </div>
         </div>
      </div>
   </div>
   <?php $this->load->view('common/dashfooter'); ?>
   <?php $this->load->view('common/dashfoot'); ?>
   <!-- DataTables JS -->
   <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
   <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>
   <!-- DataTables Buttons extension -->
   <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
   <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
   <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
   <script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
   <script src="<?= base_url('new_assets/chartJs/highcharts-gantt.js'); ?>"></script>
   <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
   <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
   <script src="<?= base_url('new_assets/js/glightbox.min.js'); ?>"></script>
   <!-- Owl Carousel JS -->
   <script src="<?= base_url('new_assets/js/owl.carousel.min.js'); ?>"></script>
   <script src="<?= base_url('new_assets/js/buttons.print.min.js'); ?>"></script>
   <script src="<?= base_url('new_assets/newchartjs/index.js'); ?>"></script>
   <script src="<?= base_url('new_assets/newchartjs/percent.js'); ?>"></script>
   <script src="<?= base_url('new_assets/newchartjs/Animated.js'); ?>"></script>
   <script src="<?= base_url('new_assets/newchartjs/xy.js'); ?>"></script>
   <script>
      var $photoSlider = null; // global scope

      $(document).ready(function() {
         summaryTabViewPageAjax();
         $('.submenu').hide();

         const dropdownConfigs = {
            '#department_id': '--Select--',
            '#agency_id': '--Select--',
            '#is_critical': '--Select--',
            '#project_id': '--Select--',
            '#project_category_id': '--Select--',
            '#district_id': '--Select--',
            '#national_priority': '--Select--',
            '#infrastructure_type': '--Select--',
            '#monitoring_time': '--Select--',
            '#project_priority': '--Select--',
            '#cost_range': '--Select--',
         };

         $.each(dropdownConfigs, function(id, placeholder) {
            $(id).multiselect({
               includeSelectAllOption: true,
               enableFiltering: true,
               buttonWidth: "100%",
               nonSelectedText: placeholder
            });
         });


         $('[data-toggle="tab"]').on('shown.bs.tab', function() {
            if ($photoSlider) $photoSlider.trigger('refresh.owl.carousel');
            if ($photoSlider) $photoSlider.trigger('play.owl.autoplay', [3000]);
         });

         $('[data-toggle="tab"]').on('hide.bs.tab', function() {
            if ($photoSlider) $photoSlider.trigger('stop.owl.autoplay');
         });

         $('button[data-toggle="tab"]').on('shown.bs.tab', function(e) {
            const target = $(e.target).data('target');

            if (target === '#summaryTabViewPage') summaryTabViewPageAjax();
            if (target === '#delayMonitoringTabViewPage') getDelayMonitoringDataAjax();
            if (target === '#departmentWiseSummaryTabViewPage') departmentWiseSummaryTabAjax();
            if (target === '#tenderCallWiseSummaryTabViewPage') gettenderCallWiseSummaryTabAjax();
            if (target === '#projectPlanTimelineTabViewPage') projectPlanTimelineTabAjax();
         });
      });


      function summaryTabViewPageAjax() {
         loader(1);
         $.ajax({
            url: '<?= base_url("PrimaryDashboard/summaryTabViewPageAjax") ?>',
            type: 'POST',
            data: getFilterData(),
            success: function(response) {
               // Insert HTML content
               $('#summaryTabViewPageContent').html(response);

               // Ensure inline scripts are executed
               $('#summaryTabViewPageContent').find('script').each(function() {
                  $.globalEval($(this).text());
               });

               loader(0);

               // Wait a tick to ensure data is set on window
               setTimeout(function() {

                  initChartOnScroll("chartdiv1", loadChart1);

                  initChartOnScroll("chartdiv2", loadChart2);

                  initChartOnScroll("chartdiv3", loadChart3);

                  initChartOnScroll("chartdiv4", loadChart4);

                  initChartOnScroll("chartdiv5", loadChart5);

                  initChartOnScroll("chartdiv6", loadChart6);

                  initChartOnScroll("chartdiv7", loadChart7);

                  initChartOnScroll("chartdiv8", loadChart8);

                  initChartOnScroll("chartdiv9", loadChart9);

                  initChartOnScroll("chartdiv10", loadChart10);

                  initChartOnScroll("chartdiv11", loadChart11);

                  initChartOnScroll("chartdiv12", loadChart12);

                  initChartOnScroll("chartdiv13", loadChart13);

                  initChartOnScroll("chartdiv14", loadChart14);

                  initChartOnScroll("chartdiv15", loadChart15);

                  initChartOnScroll("chartdiv16", loadChart16);

                  initChartOnScroll("chartdiv17", loadChart17);

                  initChartOnScroll("chartdiv18", loadChart18);

                  initChartOnScroll("chartdiv19", loadChart19);

                  initChartOnScroll("chartdiv20", loadChart20);

                  initChartOnScroll("chartdiv21", loadChart21);

                  initChartOnScroll("chartdiv22", loadChart22);

                  initChartOnScroll("chartdiv23", loadChart23);

                  initChartOnScroll("chartdiv24", loadChart24);

                  initChartOnScroll("chartdiv25", loadChart25);
                  initChartOnScroll("chartdiv26", loadChart26);
                  initChartOnScroll("chartdiv27", loadChart27);

                  initCounters();
                  dahsboard_card_slider();
                  photoAndVideoAjax();
                  getProgressBarWidth();
               }, 100);

            },
            error: function() {
               alert("Error loading dashboard data.");
               loader(0);
            }
         });
      }

      function photoAndVideoAjax() {
         $.ajax({
            url: '<?= base_url("PrimaryDashboard/photoAndVideoAjax") ?>',
            type: 'POST',
            data: getFilterData(),
            success: function(response) {
               $('#photoSliderView').html(response);
               initializePhotoSlider();
            },
            error: function() {
               alert("Error loading photo/video data.");
            }
         });
      }

      function getDelayMonitoringDataAjax() {
         loader(1);
         $.ajax({
            type: "POST",
            url: "<?= base_url('PrimaryDashboard/getDelayMonitoringDataAjax') ?>",
            data: getFilterData(),
            success: function(response) {
               var res = JSON.parse(response);
               $('#completeDelayedMonitoringAjaxPage').html(res.completeDelayedMonitoringAjaxPage);
               loader(0);
               // Destroy existing DataTable before reinitializing
               if ($.fn.DataTable.isDataTable('#summaryTableView')) {
                  $('#summaryTableView').DataTable().destroy();
               }
               $('#summaryTableView').DataTable({
                  paging: true,
                  autoWidth: false,
                  pageLength: 50,
                  dom: '<"d-flex justify-content-between align-items-center mb-2"<l><"d-flex align-items-center"fB>>rtip',
                  buttons: [{
                     extend: 'excelHtml5',
                     text: '<i class="fas fa-file-excel"></i> Export to Excel',
                     className: 'btn btn-success btn-sm export-btn',
                     title: 'Delay_Monitoring_Export'
                  }],
                  order: [],
                  initComplete: function() {
                     $('#summaryTableView').css('table-layout', 'fixed');
                  }
               });
            }
         });
      }

      function departmentWiseSummaryTabAjax() {
         loader(1);
         $.ajax({
            url: '<?= base_url("PrimaryDashboard/departmentWiseSummaryTabAjax") ?>',
            type: 'POST',
            data: getFilterData(),
            success: function(response) {
               $('#departmentWiseSummaryTabViewPage').html(response);
               loader(0);
            },
            error: function() {
               alert("Error loading dashboard data.");
               loader(0);
            }
         });
      }

      function gettenderCallWiseSummaryTabAjax() {
         loader(1);
         $.ajax({
            url: '<?= base_url("PrimaryDashboard/gettenderCallWiseSummaryTabAjax") ?>',
            type: 'POST',
            data: getFilterData(),
            success: function(response) {
               $('#tenderCallWiseSummaryTabViewPage').html(response);
               loader(0);
            },
            error: function() {
               alert("Error loading dashboard data.");
               loader(0);
            }
         });
      }

      function projectPlanTimelineTabAjax() {
         loader(1);
         $.ajax({
            type: "POST",
            url: "<?= base_url('Dashboard/getprojectTimelineGraphUPdated') ?>",
            data: getFilterData(),
            success: function(response) {
               var res = JSON.parse(response);
               projectTimelineChart(res.projectPhysicalProgress);
               loader(0);
            }
         });
      }

      function initializePhotoSlider() {
         var $photoSlider = $(".photoSliderViewArea");

         // 1. Destroy existing instance if it exists (prevents initialization glitches)
         if ($photoSlider.hasClass('owl-loaded')) {
            $photoSlider.owlCarousel('destroy');
            $photoSlider.removeClass('owl-loaded');
         }

         // 2. Initialize Owl Carousel
         $photoSlider.owlCarousel({
            loop: true,
            margin: 15,
            nav: true,
            dots: false,
            autoplay: true,
            autoplayTimeout: 3000,
            autoplayHoverPause: true,
            navText: ["<i class='fa fa-chevron-left'></i>", "<i class='fa fa-chevron-right'></i>"], // Optional: Adds icons to buttons
            responsive: {
               0: {
                  items: 1
               },
               576: {
                  items: 2
               },
               768: {
                  items: 3
               },
               992: {
                  items: 4
               }
            }
         });
      }


      function applyAllFilters() {
         summaryTabViewPageAjax();

         // Only reload the currently active tab's ajax if it's not summary
         const activeTab = $('button[data-toggle="tab"].active').data('target');
         if (activeTab === '#delayMonitoringTabViewPage') getDelayMonitoringDataAjax();
         if (activeTab === '#departmentWiseSummaryTabViewPage') departmentWiseSummaryTabAjax();
         if (activeTab === '#tenderCallWiseSummaryTabViewPage') gettenderCallWiseSummaryTabAjax();
         if (activeTab === '#projectPlanTimelineTabViewPage') projectPlanTimelineTabAjax();
      }

      function resetAllFilters() {
         // Reset all standard selects
         $('#district_id, #department_id, #agency_id, #project_id, #project_category_id, #cost_range')
            .multiselect('deselectAll', false)
            .multiselect('updateButtonText');

         // Reset plain selects
         $('select:not([multiple])').each(function() {
            $(this).val('');
         });

         // Reset radio to default (All)
         $('#switch2').prop('checked', true).trigger('change');

         // Re-run all
         applyAllFilters();
      }


      function getFilterData() {
         return {
            switch_fund_type: $('input[name="switchGroup1"]:checked').val(),
            district_id: $('#district_id').val(),
            department_id: $('#department_id').val(),
            agency_id: $('#agency_id').val(),
            project_id: $('#project_id').val(),
            is_critical: $('#is_critical').val(),
            project_category_id: $('#project_category_id').val(),
            project_priority: $('#project_priority').val(),
            national_priority: $('#national_priority').val(),
            infrastructure_type: $('#infrastructure_type').val(),
            monitoring_time: $('#monitoring_time').val(),
            committee_approval: $('#committee_approval').val(),
            mantri_approval: $('#mantri_approval').val(),
            budget_type: $('#budget_type').val(),
            sfc_efc_psc_type: $('#sfc_efc_psc_type').val(),
            sfc_efc_psc_approvals: $('#sfc_efc_psc_approvals').val(),
            dpr_status: $('#dpr_status').val(),
            technical_sanction: $('#technical_sanction').val(),
            administrative_sanction: $('#administrative_sanction').val(),
            tender_published: $('#tender_published').val(),
            technical_evaluation: $('#technical_evaluation').val(),
            financial_evaluation: $('#financial_evaluation').val(),
            financial_sanction: $('#financial_sanction').val(),
            loi_issued: $('#loi_issued').val(),
            agreement_signed: $('#agreement_signed').val(),
            work_order_issued: $('#work_order_issued').val(),
            project_plan: $('#project_plan').val(),
            cost_range: $('#cost_range').val(),
         };
      }

      function getStageWiseDelayedMonitoringData(stage_name) {

         loader(1);

         $.ajax({
            type: "POST",
            url: "<?php echo base_url('DelayMonitoring/getStageWiseDelayedMonitoringData'); ?>",
            data: {
               ...getFilterData(),
               stage_name: stage_name
            },
            success: function(response) {
               var res = JSON.parse(response)
               $('#' + stage_name + 'TblData').DataTable().clear().destroy();
               $('#' + stage_name).html(res.stageWiseProjectCountTableData);

               const table = $('#' + stage_name + 'TblData').DataTable({
                  paging: true,
                  autoWidth: false,
                  pageLength: 50,
                  dom: '<"d-flex justify-content-between align-items-center mb-2"<l><"d-flex align-items-center"fB>>rtip',
                  buttons: [{
                     extend: 'excelHtml5',
                     text: '<i class="fas fa-file-excel"></i> Export to Excel',
                     className: 'btn btn-success btn-sm export-btn',
                     title: 'Delay_Monitoring_Export'
                  }],
                  columnDefs: [{
                     targets: 0, // numbering column
                     orderable: false,
                     searchable: false,
                     render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                     }
                  }],
                  initComplete: function() {
                     $('#' + stage_name + 'TblData').css('table-layout', 'fixed');
                  }
               });
               loader(0);
               calculateEachRowData(stage_name + 'TblData')
            }
         });
      }

      function departmentWiseData(datatype, agency_id) {
         loader(1);
         var department_id = $('#department_id').val();
         var is_critical = $('#is_critical').val();
         var start_date = $('#start_date').val();
         var end_date = $('#end_date').val();
         var project_category = $('#project_category_id').val();

         $.ajax({
            type: "POST",
            url: "<?php echo base_url('PrimaryDashboard/departmentWiseDataListPopUp'); ?>",
            data: {
               datatype: datatype,
               agency_id: agency_id
            },
            success: function(response) {
               loader(0);
               $('#listingModal6 .modal-body').html(response); // Insert response in modal body
               $('#listingModal6').modal('show'); // Show modal
               var $popupTable = $('.PopupTableProjectApproval');
               // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
               //     searching: true
               // }));
               $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
                  searching: true,
                  dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
                  initComplete: function() {
                     $("div.Export-Excel").html(
                        '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableProjectApprovalTbl", "ProjectApproval")\'>' +
                        '<i class="fa fa-file-excel"></i> Export Excel</button>'
                     );
                  }
               }));
            }
         })

      }


      $(document).on("click", "#viewMoreBtn", function() {
         let $btn = $(this);
         $.ajax({
            type: "POST",
            async: false,
            url: '<?= base_url('PrimaryDashboard/getdepartmentWiseProjedtProgressData'); ?>',
            data: getFilterData(),
            success: function(res) {
               $('#updateDepartmentWiseProgressDataa').html(res)
               $("#onClickViewMoreToShow").slideToggle(300, function() {
                  if ($(this).is(":visible")) {
                     $btn.html('View Less <i class="fas fa-arrow-up"></i>');
                  } else {
                     $btn.html('View More <i class="fas fa-arrow-right"></i>');
                  }
               });
               $('#dailyProjectReportOnePageTable').DataTable().destroy();
               var table = $('#dailyProjectReportOnePageTable').DataTable({
                  paging: true,
                  searching: true,
                  ordering: true,
                  info: true,
                  pageLength: 10,
                  lengthMenu: [5, 10, 25, 50],
                  autoWidth: false,
                  // columnDefs: [
                  //     { width: "50px", targets: 0 },
                  //     { width: "210px", targets: 1 },
                  //     { width: "210px", targets: 2 },
                  //     { width: "250px", targets: 3 },
                  //     { width: "80px", targets: [4,5,6,7,8,9] }
                  // ],
                  initComplete: function() {
                     this.api().columns.adjust().draw();
                  }
               });
               $(window).on('resize', function() {
                  table.columns.adjust();
               });

               // Adjust columns after init
               table.columns.adjust().draw();

            }
         });
      });


      $(document).on("click", "#viewMoreBtnDelay", function() {
         let $btn = $(this);

         $.ajax({
            type: "POST",
            async: false,
            url: '<?= base_url('PrimaryDashboard/getdepartmentWiseProjectDelayProgressData'); ?>',
            data: getFilterData(),
            success: function(res) {
               $('#updateDepartmentWisedelayProgressDataa').html(res)
               $("#onClickViewMoreToShowdelay").slideToggle(300, function() {
                  if ($(this).is(":visible")) {
                     $btn.html('View Less <i class="fas fa-arrow-up"></i>');
                  } else {
                     $btn.html('View More <i class="fas fa-arrow-right"></i>');
                  }
               });
               $('#dailyProjectReportOnePageTableDelay').DataTable().destroy();
               var table = $('#dailyProjectReportOnePageTableDelay').DataTable({
                  paging: true,
                  searching: true,
                  ordering: true,
                  info: true,
                  pageLength: 10,
                  lengthMenu: [5, 10, 25, 50],
                  autoWidth: false,
                  initComplete: function() {
                     this.api().columns.adjust().draw();
                  }
               });
               $(window).on('resize', function() {
                  table.columns.adjust();
               });

               // Adjust columns after init
               table.columns.adjust().draw();

            }
         });
      });

      function filterByAgencyAndType(type, agencyId, viewMode) {
         // Save state so toggle still works
         currentPopupParams.type = type;
         currentPopupParams.selected_view = viewMode;
         currentPopupParams.card_title = 'Project';

         loader(1);

         let finalPostData = Object.assign({}, getFilterData(), {
            type: type, // filter type e.g. 'no_progress', 'diff_1_10'
            depttype: agencyId, // actual agency_id to filter by
            view_mode: viewMode, // 'agency' so newdetail filters by executing_agency_id
            card_title: 'Project'
         });

         $.ajax({
            url: "<?= base_url('PrimaryDashboard/newdetail') ?>",
            type: 'POST',
            data: finalPostData,
            success: function(response) {
               loader(0);
               $('#ProjectList .modal-body').html(response);
               $('#ProjectList').modal('show');
               $('#ProjectList').off('shown.bs.modal').on('shown.bs.modal', function() {
                  initDepartmentSectionTable();
               });
            }
         });
      }

      function tendercallPopup(project_id) {
         loader(1);
         var department_id = $('#department_id').val();
         var is_critical = $('#is_critical').val();
         var start_date = $('#start_date').val();
         var end_date = $('#end_date').val();
         var project_category = $('#project_category_id').val();

         $.ajax({
            type: "POST",
            url: "<?php echo base_url('PrimaryDashboard/tenderCallDetails'); ?>",
            data: {
               department_id: department_id,
               is_critical: is_critical,
               start_date: start_date,
               project_category: project_category,
               end_date: end_date,
               project_id: project_id
            },
            success: function(response) {
               loader(0);
               $('#listingModal6 .modal-body').html(response); // Insert response in modal body
               $('#listingModal6').modal('show'); // Show modal

            }
         })
      }

      function basicDetailsPopup(whichpopup, projectCategoryId = '') {
         loader(1);


         let filterData = getFilterData();
         let finalPostData = Object.assign({}, filterData, {
            whichpopup: whichpopup
         });

         console.log("Sending Data to PHP:", finalPostData);

         $.ajax({
            type: "POST",
            url: "<?php echo base_url('PrimaryDashboard/basicDetailsData'); ?>",
            data: finalPostData,
            success: function(response) {
               loader(0);
               $('#listingModal6 .modal-body').html(response);
               $('#listingModal6').modal('show');

               if ($.fn.DataTable.isDataTable('.PopupTableBasicDetails')) {
                  $('.PopupTableBasicDetails').DataTable().destroy();
               }
               $('.PopupTableBasicDetails').DataTable({
                  searching: true,

               });
            }
         });
      }

      function funcdingAgenciesData(whichpopup, projectCategoryId) {
         loader(1);
         var agency_id = '';
         var department_id = $('#department_id').val();
         var is_critical = $('#is_critical').val();
         var start_date = $('#start_date').val();
         var end_date = $('#end_date').val();
         var project_category = $('#project_category_id').val();
         var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
         var committee_approval = $('#committee_approval').val();
         var mantri_approval = $('#mantri_approval').val();
         var budget_type = $('#budget_type').val();
         var sfc_efc_psc_type = $('#sfc_efc_psc_type').val();
         var sfc_efc_psc_approvals = $('#sfc_efc_psc_approvals').val();
         var dpr_status = $('#dpr_status').val();
         var technical_sanction = $('#technical_sanction').val();
         var administrative_sanction = $('#administrative_sanction').val();
         var tender_published = $('#tender_published').val();
         var technical_evaluation = $('#technical_evaluation').val();
         var financial_evaluation = $('#financial_evaluation').val();
         var financial_sanction = $('#financial_sanction').val();
         var loi_issued = $('#loi_issued').val();
         var agreement_signed = $('#agreement_signed').val();
         var work_order_issued = $('#work_order_issued').val();
         var project_plan = $('#project_plan').val();
         var cost_range = $('#cost_range').val();
         var project_id = $("#project_id option:selected").val();
         if (projectCategoryId != '') {
            agency_id = projectCategoryId;
         }

         let headingPopup = "Funding Agency Data";

         $.ajax({
            type: "POST",
            url: "<?php echo base_url('Dashboard/funcdingAgenciesData'); ?>",
            data: {
               department_id: department_id,
               project_id: project_id,
               is_critical: is_critical,
               start_date: start_date,
               end_date: end_date,
               whichpopup: whichpopup,
               project_category: project_category,
               agency_id: agency_id,
               committee_approval: committee_approval,
               mantri_approval: mantri_approval,
               budget_type: budget_type,
               sfc_efc_psc_type: sfc_efc_psc_type,
               sfc_efc_psc_approvals: sfc_efc_psc_approvals,
               dpr_status: dpr_status,
               technical_sanction: technical_sanction,
               administrative_sanction: administrative_sanction,
               tender_published: tender_published,
               technical_evaluation: technical_evaluation,
               financial_evaluation: financial_evaluation,
               financial_sanction: financial_sanction,
               loi_issued: loi_issued,
               agreement_signed: agreement_signed,
               work_order_issued: work_order_issued,
               project_plan: project_plan,
               cost_range: cost_range,
               switchValue: switchValue
            },
            success: function(response) {
               loader(0);
               $('#listingModal .modal-body').html(response); // Insert response in modal body
               $('#headingpopup').html(headingPopup);
               $('#listingModal').modal('show'); // Show modal
               var $popupTable = $('.PopupTableBasicDetails');
               // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
               //     searching: true
               // }));
               let filenameExport = "BasicDetails";
               if (whichpopup != '') {
                  filenameExport = whichpopup;
               }
               $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
                  searching: true,
                  dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
                  initComplete: function() {
                     $("div.Export-Excel").html(
                        '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableBasicDetailsTbl", "' + filenameExport + '")\'>' +
                        '<i class="fa fa-file-excel"></i> Export Excel</button>'
                     );
                  }
               }));
            }
         });
      }
      let selecttype = '';

      function departmentPopupList(type, element = null) {
         let cardTitle = element ? $(element).data('card_title') : currentPopupParams.card_title;

         currentPopupParams.type = type;
         currentPopupParams.card_title = cardTitle;

         loader(1);

         // ALWAYS show department/agency list first — never go directly to newdetail from here
         let url = currentPopupParams.selected_view === 'agency' ?
            "<?= base_url('PrimaryDashboard/AgencyList') ?>" :
            "<?= base_url('PrimaryDashboard/DepartmentList') ?>";

         let finalPostData = Object.assign({}, getFilterData(), {
            type: type,
            card_title: cardTitle,
            view_mode: currentPopupParams.selected_view
         });

         $.ajax({
            url: url,
            type: 'POST',
            data: finalPostData,
            success: function(response) {
               loader(0);
               $('#departmentList .modal-body').html(response);
               $('#viewToggle').prop('checked', currentPopupParams.selected_view === 'agency');
               $('#departmentList').modal('show');
            }
         });
      }

      let currentPopupParams = {
         type: '',
         card_title: '',
         selected_view: 'department'
      };

      function handleListPopup(type, element) {
         currentPopupParams.type = type;
         currentPopupParams.card_title = $(element).data('card_title');
         currentPopupParams.selected_view = 'department'; // always reset to department on new card click

         $('#viewToggle').prop('checked', false);

         departmentPopupList(type, element);
      }

      $(document).on('change', '#viewToggle', function() {
         currentPopupParams.selected_view = $(this).is(':checked') ? 'agency' : 'department';
         departmentPopupList(currentPopupParams.type);
      });

      function newDetail(type, view_mode = null, selected_id = null) {
         loader(1);

         let finalPostData = Object.assign({}, getFilterData(), {
            type: currentPopupParams.type, // filter type (e.g. 'dcCompleted', 'project')
            card_title: currentPopupParams.card_title,
            view_mode: view_mode ?? currentPopupParams.selected_view,
            depttype: selected_id ?? type // the actual agency_id or department_id clicked
         });

         // if ViewAllProjectData, clear the department/agency filter
         if (type === 'ViewAllProjectData') {
            finalPostData.view_mode = '';
            finalPostData.depttype = type;
         }

         $.ajax({
            url: "<?= base_url('PrimaryDashboard/newdetail') ?>",
            type: 'POST',
            data: finalPostData,
            success: function(response) {
               loader(0);
               $('#ProjectList .modal-body').html(response);
               $('#ProjectList').modal('show');
               $('#ProjectList').off('shown.bs.modal').on('shown.bs.modal', function() {
                  initDepartmentSectionTable();
               });
            }
         });
      }

      function loadPhotosAjax(projectId, title_label) {
         $('#dynamicModal .modal-body').html('Loading...');
         $('#dynamicModal').modal('show');
         const modalContentLabel = title_label;
         $('#dynamicModalLabel').html(modalContentLabel);

         $.post('<?= base_url("ProjectListingAjax/ajaxGetProjectPhotos") ?>', {
            project_id: projectId
         }, function(response) {
            // console.log(response, ' prabhat')
            $('#dynamicModal .modal-body').html(response);



            // IMPORTANT: re-init GLightbox after injecting HTML
            initProjectLightbox();
         }, 'html').fail(function() {
            $('#dynamicModal .modal-body').html('<p class="text-danger">Error loading photos</p>');
         });
      }

      function loadPhotosAjax(projectId, title_label) {
         $('#dynamicModal .modal-body').html('Loading...');
         $('#dynamicModal').modal('show');
         const modalContentLabel = title_label;
         $('#dynamicModalLabel').html(modalContentLabel);

         $.post('<?= base_url("ProjectListingAjax/ajaxGetProjectPhotos") ?>', {
            project_id: projectId
         }, function(response) {
            // console.log(response, ' avlok')
            $('#dynamicModal .modal-body').html(response);

            window.projectPhotosLightbox = GLightbox({
               selector: '.glightbox'
            });
            initProjectLightbox();
         }, 'html').fail(function() {
            $('#dynamicModal .modal-body').html('<p class="text-danger">Error loading photos</p>');
         });
      }
      $(document).on('click', '.viewManpowerBtn', function() {
         $('#page-loader').fadeIn();
         const projectId = $(this).data('projectid');
         const modalContentLabel = $(this).data('title_label');

         $('#dynamicModalLabel').html(modalContentLabel);
         $('#dynamicModalContent').html('Loading data...');

         $.ajax({
            url: '<?= base_url("ProjectListingAjax/ajaxGetManpowerData") ?>',
            type: 'POST',
            data: {
               project_id: projectId
            },
            success: function(response) {
               $('#dynamicModalContent').html(response);
               $('#page-loader').fadeOut('slow');
            },
            error: function() {
               $('#dynamicModalContent').html('<p class="text-danger">Error loading data. Please try again.</p>');
               $('#page-loader').fadeOut('slow');
            }
         });
      });

      $(document).on('click', '.viewNocDetail', function() {
         $('#page-loader').fadeIn();
         const projectId = $(this).data('projectid');
         const status = $(this).data('status'); // 'all', 0, or 1
         const modalTitle = $(this).data('title_label');

         $('#dynamicModalLabel').text(modalTitle);
         $('#dynamicModalContent').html('Loading data...');

         $.ajax({
            url: '<?= base_url("ProjectListingAjax/ajaxGetNocDetails") ?>',
            type: 'POST',
            data: {
               project_id: projectId,
               status: status
            },
            success: function(response) {
               $('#dynamicModalContent').html(response);
               $('#dynamicModal').modal('show');
               $('#page-loader').fadeOut('slow');
            },
            error: function() {
               $('#dynamicModalContent').html('<p class="text-danger">Error loading data.</p>');
               $('#page-loader').fadeOut('slow');
            }
         });
      });

      $(document).on('click', '.viewAllRemarkBtn', function() {
         let projectId = $(this).data('projectid');
         let titleLabel = $(this).data('title_label');
         $('#page-loader').fadeIn();
         // Set modal title
         $('#dynamicModal .modal-title').text(titleLabel);
         $.ajax({
            url: '<?= base_url("ProjectListingAjax/ajaxGetProjectRemarks") ?>', // Controller function
            type: "POST",
            data: {
               project_id: projectId
            },
            dataType: "html",
            success: function(response) {
               $('#dynamicModal .modal-body').html(response);
               $('#page-loader').fadeOut('slow');
            },
            error: function() {
               $('#dynamicModal .modal-body').html('<p class="text-danger">Error loading remarks.</p>');
               $('#page-loader').fadeOut('slow');
            }
         });
      });

      $(document).on('click', '.viewDesignDrawingBtn', function() {
         let projectId = $(this).data('projectid');
         let ddStatus = $(this).data('ddstatustype');
         let titleLabel = $(this).data('title_label');
         $('#page-loader').fadeIn();
         // Set modal title
         $('#dynamicModal .modal-title').text(titleLabel);
         $.ajax({
            url: '<?= base_url("ProjectListingAjax/ajaxGetProjectDesignDrawing") ?>', // Controller function
            type: "POST",
            data: {
               project_id: projectId,
               ddStatus: ddStatus,
            },
            dataType: "html",
            success: function(response) {
               $('#dynamicModal .modal-body').html(response);
               $('#page-loader').fadeOut('slow');
            },
            error: function() {
               $('#dynamicModal .modal-body').html('<p class="text-danger">Error loading Design & Drawing.</p>');
               $('#page-loader').fadeOut('slow');
            }
         });
      });
      $(document).on('click', '.viewPhotosBtn', function() {
         var id = $(this).data('projectid');
         var title_label = $(this).data('title_label');
         loadPhotosAjax(id, title_label);
      });
      $(document).on('click', '.dynamicModalClose', function() {
         $('#dynamicModal').modal('hide');
      });

      function physicalProgressPopup(whichpopup, dept_id = '') {
         loader(1);
         var department_id = $('#department_id').val();
         var is_critical = $('#is_critical').val();
         var start_date = $('#start_date').val();
         var end_date = $('#end_date').val();
         var project_category = $('#project_category_id').val();
         var project_districts_id = $('#project_districts_id').val();
         var national_priority = $('#national_priority').val();
         var infrastructure_type = $('#infrastructure_type').val();
         var monitoring_time = $('#monitoring_time').val();
         var project_priority = $('#project_priority').val();
         var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
         var budget_type = $('#budget_type').val();
         var sfc_efc_psc_type = $('#sfc_efc_psc_type').val();
         var sfc_efc_psc_approvals = $('#sfc_efc_psc_approvals').val();
         var dpr_status = $('#dpr_status').val();
         var technical_sanction = $('#technical_sanction').val();
         var administrative_sanction = $('#administrative_sanction').val();
         var tender_published = $('#tender_published').val();
         var technical_evaluation = $('#technical_evaluation').val();
         var financial_evaluation = $('#financial_evaluation').val();
         var financial_sanction = $('#financial_sanction').val();
         var loi_issued = $('#loi_issued').val();
         var agreement_signed = $('#agreement_signed').val();
         var work_order_issued = $('#work_order_issued').val();
         var project_plan = $('#project_plan').val();
         var cost_range = $('#cost_range').val();
         var mantri_approval = $('#mantri_approval').val();
         var project_id = $("#project_id option:selected").val();

         if (dept_id != '' && dept_id > 0) {
            department_id = [dept_id];
         }

         let headingPopup = "Physical Progress";
         if (whichpopup == 'not_started') {
            headingPopup = 'Physical Progress Not Started';
         } else if (whichpopup == 'started_1_10') {
            headingPopup = 'Physical Progress 1 to 10%';
         } else if (whichpopup == 'started_11_25') {
            headingPopup = 'Physical Progress 11 to 25%';
         } else if (whichpopup == 'started_26_50') {
            headingPopup = 'Physical Progress 26 to 50%';
         } else if (whichpopup == 'started_51_75') {
            headingPopup = 'Physical Progress 51 to 75%';
         } else if (whichpopup == 'started_76_99') {
            headingPopup = 'Physical Progress 76 to 99%';
         } else if (whichpopup == 'completed') {
            headingPopup = 'Physical Progress Completed';
         }

         $.ajax({
            type: "POST",
            url: "<?php echo base_url('Dashboard/physicalDataPopUP'); ?>",
            data: {
               department_id: department_id,
               project_id: project_id,
               is_critical: is_critical,
               start_date: start_date,
               end_date: end_date,
               whichpopup: whichpopup,
               project_category: project_category,
               project_districts_id: project_districts_id,
               national_priority: national_priority,
               infrastructure_type: infrastructure_type,
               monitoring_time: monitoring_time,
               switchValue: switchValue,
               budget_type: budget_type,
               sfc_efc_psc_type: sfc_efc_psc_type,
               sfc_efc_psc_approvals: sfc_efc_psc_approvals,
               dpr_status: dpr_status,
               technical_sanction: technical_sanction,
               administrative_sanction: administrative_sanction,
               tender_published: tender_published,
               technical_evaluation: technical_evaluation,
               financial_evaluation: financial_evaluation,
               financial_sanction: financial_sanction,
               loi_issued: loi_issued,
               agreement_signed: agreement_signed,
               work_order_issued: work_order_issued,
               project_plan: project_plan,
               cost_range: cost_range,
               mantri_approval: mantri_approval,
               project_priority: project_priority
            },
            success: function(response) {
               loader(0);
               $('#dynamicModal .modal-body').html(response);
               $('#headingpopup').html(headingPopup);
               $('#dynamicModal').modal('show');
               var $popupTable = $('.PopupTableBasicDetails');

               let filenameExport = "PhysicalProgressData";
               if (whichpopup != '') {
                  filenameExport = whichpopup;
               }
               $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
                  searching: true,
                  dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
                  initComplete: function() {
                     $("div.Export-Excel").html(
                        '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableBasicDetailsTbl", "PhysicalProgressData")\'>' +
                        '<i class="fa fa-file-excel"></i> Export Excel</button>'
                     );
                  }
               }));
            }
         });
      }
      $(document).on('click', '.viewAllBtn', function() {
         var documentType = $(this).data('documenttype');
         var modalBody = $('#modalDataContainer');
         modalBody.html('<div class="text-center p-4"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');
         var department_id = $('#department_id').val(); // will return array of selected values
         var project_id = $("#project_id option:selected").val();
         var is_critical = $("#is_critical option:selected").val();
         var project_category_id = $("#project_category_id option:selected").val();
         var start_date = $('#start_date').val();
         var end_date = $('#end_date').val();
         var project_districts_id = $('#project_districts_id').val();
         var national_priority = $('#national_priority').val();
         var infrastructure_type = $('#infrastructure_type').val();
         var monitoring_time = $('#monitoring_time').val();
         var project_priority = $('#project_priority').val();

         var committee_approval = $('#committee_approval').val();
         var mantri_approval = $('#mantri_approval').val();

         var switchValue = $('input[name="switchGroup1"]:checked').attr('value');
         var budget_type = $('#budget_type').val();
         var sfc_efc_psc_type = $('#sfc_efc_psc_type').val();
         var sfc_efc_psc_approvals = $('#sfc_efc_psc_approvals').val();
         var dpr_status = $('#dpr_status').val();
         var technical_sanction = $('#technical_sanction').val();
         var administrative_sanction = $('#administrative_sanction').val();
         var tender_published = $('#tender_published').val();
         var technical_evaluation = $('#technical_evaluation').val();
         var financial_evaluation = $('#financial_evaluation').val();
         var financial_sanction = $('#financial_sanction').val();
         var loi_issued = $('#loi_issued').val();
         var agreement_signed = $('#agreement_signed').val();
         var work_order_issued = $('#work_order_issued').val();
         var project_plan = $('#project_plan').val();
         var cost_range = $('#cost_range').val();

         $.ajax({

            url: '<?= base_url("DMSystem/ajaxLoadDocumentviewall") ?>',
            type: 'POST',
            data: {
               document_type: documentType,

               department_id: department_id,
               project_id: project_id,
               project_category_id: project_category_id,
               is_critical: is_critical,
               start_date: start_date,
               end_date: end_date,
               project_districts_id: project_districts_id,
               national_priority: national_priority,
               infrastructure_type: infrastructure_type,
               monitoring_time: monitoring_time,
               project_priority: project_priority,
               committee_approval: committee_approval,
               mantri_approval: mantri_approval,
               switchValue: switchValue,
               budget_type: budget_type,
               sfc_efc_psc_type: sfc_efc_psc_type,
               sfc_efc_psc_approvals: sfc_efc_psc_approvals,
               dpr_status: dpr_status,
               technical_sanction: technical_sanction,
               administrative_sanction: administrative_sanction,
               tender_published: tender_published,
               technical_evaluation: technical_evaluation,
               financial_evaluation: financial_evaluation,
               financial_sanction: financial_sanction,
               loi_issued: loi_issued,
               agreement_signed: agreement_signed,
               work_order_issued: work_order_issued,
               project_plan: project_plan,
            },
            dataType: 'html',
            success: function(response) {
               modalBody.html(response);
               setTimeout(() => {
                  const lightbox = GLightbox({
                     selector: '#modalDataContainer .glightbox'
                  });
               }, 200); // small delay ensures content is rendered
            },
            error: function() {
               modalBody.html('<div class="text-danger p-3">Error loading data.</div>');
            }
         });
      });
      $(function() {
         initProjectLightbox();
      });

      function initDepartmentSectionTable() {
         var $table = $('.departmentSectionTable');

         if (!$.fn.DataTable.isDataTable($table)) {

            $table.DataTable({
               pageLength: 25,
               scrollX: true,
               scrollY: 'calc(100vh - 240px)',
               autoWidth: false,
               scrollCollapse: true,

               fixedColumns: {
                  leftColumns: 2
               },

               columnDefs: [{
                     width: "60px",
                     targets: 0
                  },
                  {
                     width: "320px",
                     targets: 1
                  },
                  {
                     width: "320px",
                     targets: 2
                  },
                  {
                     width: "320px",
                     targets: 3
                  },
                  {
                     width: "250px",
                     targets: "_all"
                  },
               ],

               dom: 'Blfrtip',
               buttons: [{
                     extend: 'excelHtml5',
                     text: '<i class="fa fa-file-excel"></i> <b class="tbl-text-btn">Export to Excel</b>',
                     className: 'btn btn-export-excel',
                     title: 'Project List',
                     customizeData: function(data) {
                        // 1. Define the index of the column containing the combined HTML
                        var colIndex = 1;

                        // 2. Update the Excel Headers
                        // .splice(index, howManyToRemove, item1, item2, ...)
                        // This removes 1 header at index 1 and inserts 3 new headers
                        data.header.splice(colIndex, 1, 'Project Title (Eng)', 'Project Title (Hin)', 'Agency Name');

                        // 3. Update the Body Data
                        var table = $('.departmentSectionTable').DataTable();

                        for (var i = 0; i < data.body.length; i++) {
                           // Get the live cell node to parse the HTML tags within it
                           var node = table.cell(i, colIndex).node();

                           // Extract text using your specific selectors
                           var englishTitle = $(node).find('a').text().trim();
                           var hindiTitle = $(node).find('.project-name-hindi').text().trim();
                           var agency = $(node).find('.project-name-agency').text().trim();

                           // 4. Splice the data array for this row
                           // We remove the 1 original item and inject the 3 extracted strings
                           data.body[i].splice(colIndex, 1, englishTitle, hindiTitle, agency);
                        }
                     }
                  },
                  {
                     extend: 'print',
                     text: '<i class="fa fa-print"></i> Download PDF',
                     className: 'btn btn-info btn-sm',
                     exportOptions: {
                        stripHtml: false
                     },
                     customize: function(win) {
                        $(win.document.head).append(`
                                    <style>
                                        @page {
                                            size: landscape;
                                            margin: 5mm;
                                        }

                                        @media print {
                                            body {
                                                -webkit-print-color-adjust: exact !important;
                                                print-color-adjust: exact !important;
                                                font-size: 9pt !important;
                                            }

                                            /* Force all table borders black */
                                            body table,
                                            body table.table-bordered,
                                            body table.table-bordered th,
                                            body table.table-bordered td,
                                            body table tr th,
                                            body table tr td {
                                                border: 1px solid #444 !important;
                                                border-color: #4444 !important;
                                                border-width: 1px !important;
                                                border-style: solid !important;
                                            }

                                            /* Outer border thicker (optional) */
                                            body table {
                                                border-width: 2px !important;
                                            }

                                            /* Header styling */
                                            body table thead th, body table.table-bordered th {
                                                background-color: #196aaf !important;
                                                color: #ffffff !important;
                                                font-weight: bold !important;
                                                text-align: center !important;
                                            }

                                            /* Cell padding */
                                            body table th,
                                            body table td {
                                                padding: 4px !important;
                                                color: #000 !important;
                                                vertical-align: middle !important;
                                            }

                                            /* Zebra striping (optional) */
                                            body table tbody tr:nth-child(even) {
                                                background-color: #f3f6fb !important;
                                            }

                                            /* Background color classes */
                                            .bg-green { background-color: #28a745 !important; color: #fff !important; }
                                            .bg-red { background-color: #dc3545 !important; color: #fff !important; }
                                            .bg-orange { background-color: #fd7e14 !important; color: #fff !important; }
                                            .bg-gray { background-color: #6c757d !important; color: #fff !important; }
                                        }
                                    </style>
                                `);

                        $(win.document.body).find('table')
                           .addClass('compact')
                           .css('font-size', '9pt');

                        setTimeout(function() {
                           win.print();
                        }, 500);
                     }
                  }
               ],
               // ✅ FIXED: now inside config
               initComplete: function() {
                  var table = this.api().table().node();

                  $(table).css({
                     'table-layout': 'fixed',
                     'width': '100%'
                  });

                  // 🔥 Important for scroll + fixedColumns
                  this.api().columns.adjust().draw();
               }
            });

         } else {
            var dt = $table.DataTable();
            dt.columns.adjust().draw(false);
         }
      }
   </script>
   <script>
      $(document).ready(function() {
         $('.card-hide').hide();
         $('#anlyticsDashboardBtn i.fa-caret-up').hide();

         $('#anlyticsDashboardBtn').click(function() {
            var $dashboard = $(this).closest('.anlytics-dashboard');
            var $container = $dashboard.find('.card-hide');
            var isVisible = $container.is(':visible');
            $container.slideToggle(300, function() {
               if (!isVisible) {
                  loader(1);
                  // Call data functions
                  // getGraphRecordData();
                  // heat_chart_dataByProject();
                  $('html, body').animate({
                     scrollTop: $dashboard.offset().top - 100
                  }, 600);
                  setTimeout(function() {
                     loader(0);
                  }, 2000);
               }
            });

            $(this).find('i.fa-caret-up, i.fa-caret-down').toggle();
         });
      });
   </script>
   <script>
      $(document).ready(function() {

         $(document).on('click', '.sidebar-navigation > li > a', function(e) {
            e.preventDefault();
            const $parentLi = $(this).parent('li');
            if ($parentLi.hasClass('active')) {
               $parentLi.removeClass('active').find('.submenu').slideUp();
            } else {
               $('.sidebar-navigation li.active').removeClass('active').find('.submenu').slideUp();
               $parentLi.addClass('active').find('.submenu').slideDown();
            }
         });

         $(document).on('click', '.submenu li a', function() {
            $('.submenu li').removeClass('active');
            $(this).parent('li').addClass('active');
         });

         $(document).on('click', '#toggleSidebar', function() {
            $('#sidebar').toggleClass('expanded');

            if ($('#sidebar').hasClass('expanded')) {
               $('#toggleSidebar i').removeClass('fa-chevron-left').addClass('fa-chevron-right');
            } else {
               $('#toggleSidebar i').removeClass('fa-chevron-right').addClass('fa-chevron-left');
            }

         });
      });
   </script>
   <script>
      function initProjectLightbox() {
         try {
            if (window.projectPhotosLightbox && typeof window.projectPhotosLightbox.destroy === 'function') {
               window.projectPhotosLightbox.destroy();
            }
         } catch (e) {
            console.warn(e);
         }
         // create new instance that will pick newly added anchors
         window.projectPhotosLightbox = GLightbox({
            selector: '.glightbox'
         });
      }

      function projectTimelineChart(projects_list_data) {
         Highcharts.ganttChart('project-plan', {
            title: {
               text: ''
            },
            xAxis: [{
               tickInterval: 1000 * 60 * 60 * 24 * 365, // YEAR
               labels: {
                  style: {
                     fontSize: '15px'
                  }
               }
            }],
            navigator: {
               enabled: false,
               liveRedraw: true,
               series: {
                  type: 'gantt',
                  pointPlacement: 0.5,
                  pointPadding: 0.25
               },
               yAxis: {
                  min: 0,
                  max: 3,
                  reversed: true,
                  categories: []
               }
            },
            scrollbar: {
               enabled: false
            },
            rangeSelector: {
               enabled: false,
               selected: 5
            },
            tooltip: {
               backgroundColor: "#ffffff"
            },
            plotOptions: {
               series: {
                  cursor: 'pointer',
                  dataLabels: {
                     style: {
                        textOutline: "transparent"
                     }
                  },
                  point: {
                     events: {
                        click: function(e) {
                           //console.log(e.point.name);
                           var currentElementIndex = this.series.index;
                           var currentElement = this.series.data[currentElementIndex]
                           // console.log(currentElement);
                           //alert(currentElement.id)
                           if (e.point.hasAccess) {
                              // $('#project_id').val(e.point.p_id)
                              getProjectTaskDetails(e.point.p_id_en);
                           }
                        }
                     }
                  },
                  tooltip: {
                     //headerFormat: '',
                     pointFormat: '<b>Last Updated On: </b>{point.lastModified}<br/><b>Actual Progress: </b>{point.weightageProgress}%<br/><b>Required Progress: </b>{point.requiredPercentage}%<br/><b>{point.expectedEndDateLabel}</b>{point.expectedEndDateValue}<br/><b>{point.childStatusLabel} </b>{point.childStatus}{point.delayReason}',
                     // clusterFormat: 'Clustered points: {point.clusterPointsAmount}'
                  },
               },
               gantt: {
                  dataLabels: {
                     enabled: true,
                     style: {
                        strokeWidth: 0,
                        fontSize: '15px'
                     },
                     formatter: function() {
                        // var no = this.point.index+1;
                        return this.point.text
                     },
                  },
               }
            },
            yAxis: {
               opposite: false,
               labels: {
                  formatter: function(e) {
                     var pos = this.pos;
                     var s_no = pos + 1;
                     var currentElement = JSON.parse(projects_list_data);
                     var remarks = '';
                     if (currentElement[pos].status == 'delayed') {
                        // remarks = '<i title="View Remarks" data-type="project" data-id="' +
                        //     currentElement[pos].p_id +
                        //     '" class="fas fa-comment openRemarksModelBtn" style="color: #005caf;margin-right:5px !important"></i>';
                     }
                     var returnDiv = remarks +
                        // ' &nbsp;&nbsp;<i class="fas fa-chart-line loadActualVsRequiredBtn" data-id="' +
                        // currentElement[pos].p_id +
                        // '" style="color: #005caf" aria-hidden="true" title="View Actual Vs Required Graph"></i>&nbsp;&nbsp;' +
                        ' <span style="font-size:15px;">' + s_no + '. ' + currentElement[pos].name + '</span>';
                     return returnDiv;
                  },
                  events: {
                     // click: function(e) {
                     //   console.log(this);
                     //   var pos = this.pos;
                     //   var s_no = pos + 1;
                     //   var currentElement = <//?= json_encode($projectPhysicalProgress) ?>;
                     //   //alert(currentElement[pos].tts_url);
                     //   loadActualVsRequired(currentElement[pos].p_id);
                     // }
                  },
                  useHTML: true
               }
            },
            series: [{
               name: '',
               data: JSON.parse(projects_list_data)
            }],
            credits: {
               enabled: false
            },
         });
      }
   </script>
   <script src="<?= base_url('new_assets/js/xlsx.full.min.js'); ?>"></script>
   <script>
      function setActive(element) {
         // sabse pehle sab se active remove karo
         const items = document.querySelectorAll('.primary__project__list__wrapper li');
         items.forEach(item => item.classList.remove('active__item'));

         // current pe active add karo
         element.classList.add('active__item');
      }
   </script>

   <!-- Graph -->
   <script>
      function initCounters() {

         const sections = document.querySelectorAll(".counter-section");

         const observer = new IntersectionObserver((entries) => {

            entries.forEach((entry) => {

               if (entry.isIntersecting) {

                  const counters = entry.target.querySelectorAll(".counter");

                  counters.forEach((counter) => {

                     if (counter.classList.contains("counted")) return;

                     counter.classList.add("counted");

                     const target = parseInt(
                        counter.getAttribute("data-count").replace(/,/g, "")
                     );

                     let current = 0;

                     const increment = target / 80;

                     function updateCounter() {

                        current += increment;

                        if (current < target) {

                           counter.innerText = Math.floor(current).toLocaleString();

                           requestAnimationFrame(updateCounter);

                        } else {

                           counter.innerText = target.toLocaleString();

                        }

                     }

                     updateCounter();

                  });

               }

            });

         }, {
            threshold: 0.3
         });

         sections.forEach((section) => {
            observer.observe(section);
         });

      }

      function initChartOnScroll(chartId, callback) {

         const element = document.getElementById(chartId);

         if (!element) return;

         let loaded = false;

         const observer = new IntersectionObserver(function(entries) {

            entries.forEach(function(entry) {

               if (entry.isIntersecting && !loaded) {

                  loaded = true;

                  callback();

                  observer.unobserve(entry.target);

               }

            });

         }, {
            threshold: 0.3
         });

         observer.observe(element);
      }

      function applyThemeToChart(root) {

         const isDark = $("body").hasClass("theme-dark");

         root.interfaceColors.setAll({
            text: isDark ?
               am5.color(0xffffff) : am5.color(0x000000),

            grid: isDark ?
               am5.color(0x666666) : am5.color(0xcccccc)
         });

      }

      // function loadChart1() {
      //    var root = am5.Root.new("chartdiv1");
      //    var textColor = applyThemeToChart(root);
      //    root._logo.dispose();
      //    root.setThemes([am5themes_Animated.new(root)]);
      //    var chart = root.container.children.push(am5percent.PieChart.new(root, {
      //       endAngle: 270,
      //       innerRadius: am5.percent(60),
      //       layout: root.verticalLayout
      //    }));
      //    var series = chart.series.push(am5percent.PieSeries.new(root, {
      //       valueField: "value",
      //       categoryField: "category",
      //       endAngle: 270
      //    }));
      //    series.labels.template.set("forceHidden", true);
      //    series.ticks.template.set("forceHidden", true);
      //    series.set("colors", am5.ColorSet.new(root, {
      //       colors: [am5.color(0x16a34a), am5.color(0xeab308), am5.color(0xdc2626)]
      //    }));
      //    series.slices.template.setAll({
      //       strokeWidth: 2,
      //       stroke: am5.color(0xffffff)
      //    });


      //    series.data.setAll([{
      //       category: "High",
      //       value: 500
      //    }, {
      //       category: "Medium",
      //       value: 300
      //    }, {
      //       category: "Low",
      //       value: 200
      //    }]); /* LEGEND */
      //    var legend = chart.children.push(am5.Legend.new(root, {
      //       centerX: am5.percent(50),
      //       x: am5.percent(50),
      //       marginTop: 10,
      //       marginBottom: 10
      //    }));
      //    legend.markerRectangles.template.adapters.add("fillGradient", function() {
      //       return undefined;
      //    });
      //    legend.data.setAll(series.dataItems);
      //    chartElements.push({
      //       legend: legend
      //    });
      //    series.appear(1000, 100);
      //    chart.appear(1000, 100);


      // }








      // function loadChart6() {

      //    // Create Root
      //    var root = am5.Root.new("chartdiv6");

      //    var textColor = applyThemeToChart(root);

      //    // Remove amCharts Logo
      //    root._logo.dispose();

      //    // Theme
      //    root.setThemes([
      //       am5themes_Animated.new(root)
      //    ]);

      //    // Create Chart
      //    var chart = root.container.children.push(
      //       am5percent.PieChart.new(root, {
      //          endAngle: 270,
      //          innerRadius: am5.percent(30),
      //          layout: root.verticalLayout
      //       })
      //    );

      //    // Create Series
      //    var series = chart.series.push(
      //       am5percent.PieSeries.new(root, {
      //          valueField: "value",
      //          categoryField: "category",
      //          endAngle: 270
      //       })
      //    );

      //    // Hide Labels & Ticks
      //    //   series.labels.template.set("forceHidden", true);
      //    //   series.ticks.template.set("forceHidden", true);

      //    var series = chart.series.push(
      //       am5percent.PieSeries.new(root, {

      //          valueField: "value",
      //          categoryField: "category",

      //          endAngle: 270,

      //          alignLabels: false

      //       })
      //    );

      //    series.labels.template.setAll({

      //       forceHidden: false,

      //       text: "{valuePercentTotal.formatNumber('0.0')}%",

      //       inside: false,

      //       radius: 5,

      //       fill: textColor,

      //       fontSize: 12,

      //       fontWeight: "600"

      //    });

      //    // HIDE TICKS
      //    series.ticks.template.setAll({
      //       forceHidden: true
      //    });

      //    // HIDE TICKS
      //    series.ticks.template.set("forceHidden", true);

      //    // Custom Colors
      //    series.set("colors", am5.ColorSet.new(root, {
      //       colors: [
      //          am5.color(0x166534), // Completed
      //          am5.color(0x991b1b), // Pending
      //          am5.color(0x9ca3af), // Not Required
      //          am5.color(0xeab308) // Not Updated
      //       ]
      //    }));

      //    // Slice Styling
      //    series.slices.template.setAll({
      //       strokeWidth: 4,
      //       stroke: am5.color(0xffffff),

      //       shadowOpacity: 0.08,
      //       shadowOffsetX: 2,
      //       shadowOffsetY: 2,
      //       shadowColor: am5.color(0x000000)
      //    });

      //    // Hover Effect
      //    series.slices.template.states.create("hover", {
      //       scale: 1.03,
      //       shadowOpacity: 0.2
      //    });

      //    // Animation State
      //    series.states.create("hidden", {
      //       endAngle: -90
      //    });

      //    // Data
      //    series.data.setAll([{
      //          category: "Completed",
      //          value: 500
      //       },
      //       {
      //          category: "Pending",
      //          value: 300
      //       },
      //       {
      //          category: "Not Required",
      //          value: 200
      //       },
      //       {
      //          category: "Not Updated",
      //          value: 100
      //       }
      //    ]);

      //    // Animation
      //    series.appear(1000, 100);
      //    chart.appear(1000, 100);

      // }











      function loadChart12() {

         // Create Root
         var root = am5.Root.new("chartdiv12");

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
               value: 500
            },
            {
               category: "Pending",
               value: 300
            },
            {
               category: "Not Required",
               value: 200
            },
            {
               category: "Not Updated",
               value: 100
            }
         ]);

         // Animation
         series.appear(1000, 100);
         chart.appear(1000, 100);

      }



      function loadChart14() {

         // Create Root
         var root = am5.Root.new("chartdiv14");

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
               value: 500
            },
            {
               category: "Pending",
               value: 300
            },
            {
               category: "Not Required",
               value: 200
            },
            {
               category: "Not Updated",
               value: 100
            }
         ]);

         // Animation
         series.appear(1000, 100);
         chart.appear(1000, 100);

      }











      function loadChart20() {

         // Create Root
         var root = am5.Root.new("chartdiv20");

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
               value: 500
            },
            {
               category: "Pending",
               value: 300
            },
            {
               category: "Not Required",
               value: 200
            },
            {
               category: "Not Updated",
               value: 100
            }
         ]);

         // Animation
         series.appear(1000, 100);
         chart.appear(1000, 100);

      }

      function loadChart21() {

         // Create Root
         var root = am5.Root.new("chartdiv21");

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
               value: 500
            },
            {
               category: "Pending",
               value: 300
            },
            {
               category: "Not Required",
               value: 200
            },
            {
               category: "Not Updated",
               value: 100
            }
         ]);

         // Animation
         series.appear(1000, 100);
         chart.appear(1000, 100);

      }







      function dahsboard_card_slider() {
         $('.dashboard-slider').owlCarousel({
            loop: true,
            margin: 5,
            nav: true,
            dots: false,
            autoplay: false,
            autoplayTimeout: 3000,
            autoplayHoverPause: true,

            navText: [
               '<i class="fa fa-chevron-left"></i>',
               '<i class="fa fa-chevron-right"></i>'
            ],

            responsive: {
               0: {
                  items: 2
               },
               576: {
                  items: 2
               },
               992: {
                  items: 5
               },
               1200: {
                  items: 5
               }
            }
         });

         $(document).ready(function() {

            /* =========================================
               OPEN SIDEBAR
            ========================================= */

            $("#openLevels").click(function() {

               $("#levelsSidebar").addClass("active");

               $("#sidebarOverlay").addClass("active");

            });


            $("#closeLevels, #sidebarOverlay").click(function() {

               $("#levelsSidebar").removeClass("active");

               $("#sidebarOverlay").removeClass("active");

            });


            $(".sidebar-item").click(function(e) {

               e.preventDefault();

               /* ACTIVE CLASS */

               $(".sidebar-item").removeClass("active");

               $(this).addClass("active");

               /* TARGET SECTION */

               var target = $(this).attr("href");

               /* SCROLL */

               if ($(target).length) {

                  $("html, body").animate({

                     scrollTop: $(target).offset().top - 35

                  }, 800);

               }

               /* CLOSE SIDEBAR AFTER CLICK */

               $("#levelsSidebar").removeClass("active");

               $("#sidebarOverlay").removeClass("active");

            });

         });
      }
   </script>

   <script>
      function getProgressBarWidth() {
         const progressBars = document.querySelectorAll(".progress-animate");

         const progressObserver = new IntersectionObserver(function(entries) {

            entries.forEach(function(entry) {

               if (entry.isIntersecting) {

                  let bar = entry.target;

                  let width = bar.getAttribute("data-width");

                  bar.style.width = width + "%";

               }

            });

         }, {
            threshold: 0.3
         });

         progressBars.forEach(function(bar) {
            progressObserver.observe(bar);
         });

      }
   </script>
</body>

</html>