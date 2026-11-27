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
  <?php $this->load->view('common/dashhead'); ?>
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

<body>

  <?php $this->load->view('common/dashheader'); ?>

  <main>
    <div class="page-header-view py-2 mb-3">
      <div class="container-fluid">
        <div class="page-top-title page-header m-0">
          <h2><?= $this->lang->line('menu_dashboard') ?></h2>
          <?php
          $lastLogin = $this->session->userdata('cv_user_last_login');

          if (!empty($lastLogin) && $lastLogin != '1970-01-01 00:00:00' && $lastLogin != '0000-00-00 00:00:00') {
            echo 'Last Logged in : ' . date("d-M-Y H:i", strtotime($lastLogin));
          } else {
            echo '-';
          }
          ?>
        </div>
      </div>
    </div>

    <div class="container-fluid">
      <div class="main-body-content">
        <div class="card shadow-none rounded-4 simastha-card">
          <div class="card-body p-2 ">
            <div class="accordion filter-accordian dark-accordian-title" id="accordionSidebarCount">
              <a class="accordian-btn collapsed" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseFilterCount"
                aria-expanded="false" aria-controls="collapseFilterCount">
                <i class="fas fa-search"></i>
                <span>Filter</span>
              </a>
              <div id="collapseFilterCount" class="collapse" aria-labelledby="headingFilterCount"
                data-parent="#accordionSidebarCount">
                <div class="filter-accordian-content">
                  <div class="counter-dashboard-card form-layout form-group-label">
                    <div class="row">
                      <div class="col-lg-3 col-sm-4 col-12">
                        <div class="form-group">
                          <label for="department_id"><?= $this->lang->line('department') ?></label>
                          <select class="form-select department_select" id="department_id" name="department_id[]" multiple="multiple" aria-label="Default select example">
                            <?php if (!empty($department_list)) {
                              foreach ($department_list as $dptVal) { ?>
                                <option value="<?php echo $dptVal->agency_id; ?>">
                                  <?php echo $dptVal->agency_name; ?></option>
                            <?php }
                            } ?>
                          </select>
                        </div>
                      </div>
                      <!-- ./col -->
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
                      <div class="col-lg-3 col-sm-4 col-12">
                        <div class="form-group">
                          <label for="project_id"><?= $this->lang->line('project') ?></label>
                          <select class="form-control" name="project_id" id="project_id">
                            <option value="">--Select--</option>
                            <?php
                            if (!empty($project_list)) {
                              foreach ($project_list as $proVal) {
                                if ($proVal->project_status != 1) {
                                  continue;
                                } ?>
                                <option value="<?= $proVal->project_id; ?>" data-id="<?= encrypt($proVal->project_id) ?>"><?= $proVal->project_title; ?></option>
                            <?php }
                            } ?>
                          </select>
                        </div>
                      </div>
                      <!-- ./col -->
                      <div class="col-lg-3 col-sm-4 col-12">
                        <div class="form-group">
                          <label for="project_category_id"><?= $this->lang->line('project_category') ?></label>
                          <select name="project_category_id" id="project_category_id" class="form-control">
                            <option value="">--Select--</option>
                            <?php
                            if (!empty($CategoryListArr)) {
                              foreach ($CategoryListArr as $cateVal) { ?>
                                <option value="<?= $cateVal->project_category_id; ?>"
                                  data-id="<?= encrypt($cateVal->project_category_id) ?>">
                                  <?= $cateVal->category_name; ?></option>
                            <?php }
                            } ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-3 col-sm-4 col-12">
                        <div class="form-group">
                          <label for="project_districts_id">District</label>
                          <select name="project_districts_id[]" id="project_districts_id" class="form-control project_districts_id" multiple="multiple">
                            <?php
                            if (!empty($district_list)) {
                              foreach ($district_list as $district) { ?>
                                <option value="<?= $district->id; ?>"
                                  data-id="<?= encrypt($district->id) ?>">
                                  <?= $district->district_name; ?></option>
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
                      <!-- ./col   1 = Yes, 0 = No -->
                      <div class="col-lg-3 col-sm-4 col-12 ">
                        <div class="form-group">
                          <label for="national_priority">National Priority</label>
                          <select name="national_priority" id="national_priority" class="form-control">
                            <option value="">--Select--</option>
                            <option value="1">Yes</option>
                            <option value="0">No</option>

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
                      <div class="col-lg-3 col-sm-4 col-12">
                        <div class="form-group">
                          <label for="monitoring_time">Monitoring Frequency</label>
                          <select name="monitoring_time" id="monitoring_time" class="form-control">
                            <option value="">--Select--</option>
                            <option value="1">Week Wise</option>
                            <option value="2">Half Month Wise</option>
                            <option value="3">Month Wise</option>

                          </select>
                        </div>
                      </div>
                      <!-- ./col -->
                      <div class="col-lg-3 col-sm-4 col-12 cm-dashboard-layout ">
                        <div class="cm_data_filter mt-4 pt-1">
                          <div class="switches-container switcher_btn_filter">
                            <input type="radio" id="switch1" value="223" name="switchGroup1" />
                            <input type="radio" id="switch2" value="" name="switchGroup1" checked />
                            <input type="radio" id="switch3" value="0" name="switchGroup1" />
                            <label for="switch1">Simhasth Fund</label>
                            <label for="switch2">All</label>
                            <label for="switch3">Other Fund</label>
                            <div class="switch-wrapper">
                              <div class="switch">
                                <div>Simhasth Fund</div>
                                <div>All</div>
                                <div>Other Fund</div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- ./col -->
                      <div class="col-lg-3 col-sm-4 col-12 ">
                        <div class="form-group">
                          <label for="committee_approval">CS Committee Approved</label>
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
                          <label for="mantri_approval">Mantri Parishad Approved</label>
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
                      <div class="col-lg-3 col-sm-4 col-12 d-none">
                        <div class="form-group">
                          <label for="budget_type">Fund Distribution</label>
                          <select name="budget_type" id="budget_type" class="form-control lastUpdatedFilters">
                            <option value="">--Select--</option>
                          </select>
                        </div>
                      </div>
                      <!-- ./col -->
                      <div class="col-lg-3 col-sm-4 col-12 ">
                        <div class="form-group">
                          <label for="sfc_efc_psc_type">SFC/EFC/PSC Type</label>
                          <select name="sfc_efc_psc_type" id="sfc_efc_psc_type" class="form-control lastUpdatedFilters">
                            <option value="">--Select--</option>
                            <option value="SFC">SFC</option>
                            <option value="PSC">PSC</option>
                            <option value="EFC">EFC</option>>
                          </select>
                        </div>
                      </div>
                      <!-- ./col -->
                      <div class="col-lg-3 col-sm-4 col-12 ">
                        <div class="form-group">
                          <label for="sfc_efc_psc_approvals">SFC/EFC/PSC Status</label>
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
                          <label for="technical_sanction">Technical Sanction</label>
                          <select name="technical_sanction" id="technical_sanction" class="form-control lastUpdatedFilters">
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
                          <label for="administrative_sanction">Administrative Approval</label>
                          <select name="administrative_sanction" id="administrative_sanction" class="form-control lastUpdatedFilters">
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


                      <div class="col-lg-1 mt-4">
                        <button type="button" id="btnSearch" class="btn btn-primary">Search</button>
                        <!-- <button onclick="location.reload();" class="btn btn-secondary px-2 w-20 ">Clear</button> -->
                      </div>
                    </div>

                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- ./filter -->
        <div id="csDashboardView">
          <div class="sidebar-nav-wrapper">
            <div class="asidebar-view expanded d-none" id="sidebar">
              <ul class="sidebar-navigation cs-dashboard-nav">
                <li>
                  <a href="javascript:void(0);">
                    <span class="menu-icon"><i class="bi bi-cash"></i></span>
                    <span class="menu-label"><?= $this->lang->line('funding_agencies') ?></span>
                    <span class="dropdown-icon"><i class="bi bi-chevron-down"></i></span>
                  </a>
                  <ul class="submenu dropdown-box">
                    <?php if (isset($fundingAgencyArr) && !empty($fundingAgencyArr)) { ?>
                      <?php if ($fundingAgencyArr['department_cnt'] > 0) { ?>
                        <li>
                          <a href="javascript:void(0);" onclick="basicDetailsPopup('total_departments')">
                            <span class="submenu-label"><?= $this->lang->line('department') ?></span>
                            <span class="submenu-label-vl"><?= (isset($fundingAgencyArr['department_cnt'])) ? $fundingAgencyArr['department_cnt'] : 0 ?> ( <?= (isset($fundingAgencyArr['department'])) ? convertToReadableFormatData($fundingAgencyArr['department']) : 0 ?>)</span>
                          </a>
                        </li>
                        <?php  }
                      if (isset($fundingAgencyArr['donor_agency']) && !empty($fundingAgencyArr['donor_agency'])) {
                        foreach ($fundingAgencyArr['donor_agency'] as $ky => $agency) { ?>
                          <li>
                            <a href="javascript:void(0);" onclick="funcdingAgenciesData('funcdingAgency','<?= $agency['agency_id'] ?>')">
                              <span class="submenu-label"><?= $agency['agency_name'] ?></span>
                              <span class="submenu-label-vl"><?= (isset($agency['agency_cnt'])) ? $agency['agency_cnt'] : 0 ?> (<?= convertToReadableFormatData($agency['agency_amount']) ?>)</span>
                            </a>
                          </li>

                    <?php  }
                      }
                    } ?>
                  </ul>
                </li>
                <li>
                  <a href="javascript:void(0);">
                    <span class="menu-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
                    <span class="menu-label"><?= $this->lang->line('project_approvals') ?></span>
                    <span class="dropdown-icon"><i class="bi bi-chevron-down"></i></span>
                  </a>

                  <ul class="submenu dropdown-box">
                    <li class="box-label-title">Divisional Committee Approval</li>
                    <li>
                      <a href="javascript:void(0);" onclick="projectApprovalpopup('division_committee_approval_completed_cnt')">
                        <span class="submenu-label"><?= $this->lang->line('completed') ?></span>
                        <span class="submenu-label-vl"><?= $ProjectApproval['division_committee_approval_completed_cnt'] ?>(<?= convertToReadableFormatData($ProjectApproval['division_committee_approval_completed_amt']) ?>)</span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="projectApprovalpopup('division_committee_approval_pending_cnt')">
                        <span class="submenu-label"><?= $this->lang->line('pending') ?></span>
                        <span class="submenu-label-vl"><?= $ProjectApproval['division_committee_approval_pending_cnt'] ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="projectApprovalpopup('division_committee_approval_not_required_cnt')">
                        <span class="submenu-label"><?= $this->lang->line('not_required') ?></span>
                        <span class="submenu-label-vl"><?= $ProjectApproval['division_committee_approval_not_required_cnt'] ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="projectApprovalpopup('division_committee_approval_not_updated_cnt')">
                        <span class="submenu-label"><?= $this->lang->line('not_updated') ?></span>
                        <span class="submenu-label-vl"><?= $ProjectApproval['division_committee_approval_not_updated_cnt'] ?></span>
                      </a>
                    </li>
                  </ul>




                  <ul class="submenu dropdown-box">
                    <li class="box-label-title"><?= $this->lang->line('cs_committee_approval') ?></li>
                    <li>
                      <a href="javascript:void(0);" onclick="projectApprovalpopup('cs_committee_completed_cnt')">
                        <span class="submenu-label"><?= $this->lang->line('completed') ?></span>
                        <span class="submenu-label-vl"><?= $ProjectApproval['cs_committee_completed_cnt'] ?>(<?= convertToReadableFormatData($ProjectApproval['cs_committee_completed_amt']) ?>)</span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="projectApprovalpopup('cs_committee_pending_cnt')">
                        <span class="submenu-label"><?= $this->lang->line('pending') ?></span>
                        <span class="submenu-label-vl"><?= $ProjectApproval['cs_committee_pending_cnt'] ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="projectApprovalpopup('cs_committee_not_required_cnt')">
                        <span class="submenu-label"><?= $this->lang->line('not_required') ?></span>
                        <span class="submenu-label-vl"><?= $ProjectApproval['cs_committee_not_required_cnt'] ?></span>
                      </a>
                    </li>
                  </ul>
                  <ul class="submenu dropdown-box">
                    <li class="box-label-title"><?= $this->lang->line('mantri_parishad_approval') ?></li>
                    <li>
                      <a href="javascript:void(0);" onclick="projectApprovalpopup('mantri_completed_cnt')">
                        <span class="submenu-label"><?= $this->lang->line('completed') ?></span>
                        <span class="submenu-label-vl"><?= $ProjectApproval['mantri_completed_cnt'] ?> (<?= convertToReadableFormatData($ProjectApproval['mantri_completed_amt']) ?>)</span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="projectApprovalpopup('mantri_pending_cnt')">
                        <span class="submenu-label"><?= $this->lang->line('pending') ?></span>
                        <span class="submenu-label-vl"><?= $ProjectApproval['mantri_pending_cnt'] ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="projectApprovalpopup('mantri_not_required_cnt')">
                        <span class="submenu-label"><?= $this->lang->line('not_required') ?></span>
                        <span class="submenu-label-vl"><?= $ProjectApproval['mantri_not_required_cnt'] ?></span>
                      </a>
                    </li>
                  </ul>
                </li>

                <li>
                  <a href="javascript:void(0);">
                    <span class="menu-icon"><i class="bi bi-pencil-square"></i></span>
                    <span class="menu-label"><?= $this->lang->line('detailed_project_reports') ?></span>
                    <span class="dropdown-icon"><i class="bi bi-chevron-down"></i></span>
                  </a>
                  <ul class="submenu dropdown-box">
                    <li>
                      <a href="javascript:void(0);" onclick="dprpopup('under_preparation')">
                        <span class="submenu-label"><?= $this->lang->line('under_preparation') ?></span>
                        <span class="submenu-label-vl"><?= isset($detailedProjectReport['under_preparation']) ? $detailedProjectReport['under_preparation'] : 0; ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="dprpopup('prepared')">
                        <span class="submenu-label"><?= $this->lang->line('prepared') ?></span>
                        <span class="submenu-label-vl"><?= isset($detailedProjectReport['prepared']) ? $detailedProjectReport['prepared'] : 0; ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="dprpopup('tendor_without_dpr')">
                        <span class="submenu-label"><?= $this->lang->line('tender_without_dpr') ?></span>
                        <span class="submenu-label-vl"><?= isset($detailedProjectReport['tendor_without_dpr']) ? $detailedProjectReport['tendor_without_dpr'] : 0; ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="dprpopup('dpr_not_required')">
                        <span class="submenu-label"><?= $this->lang->line('dpr_not_required') ?></span>
                        <span class="submenu-label-vl"><?= isset($detailedProjectReport['dpr_not_required']) ? $detailedProjectReport['dpr_not_required'] : 0; ?></span>
                      </a>
                    </li>
                  </ul>

                </li>
                <li>
                  <a href="javascript:void(0);">
                    <span class="menu-icon"><i class="bi bi-hand-thumbs-up"></i></span>
                    <span class="menu-label"><?= $this->lang->line('technical_administrative_approvals'); ?></span>
                    <span class="dropdown-icon"><i class="bi bi-chevron-down"></i></span>
                  </a>
                  <ul class="submenu dropdown-box">
                    <li class="box-label-title"><?= $this->lang->line('administrative_sanction'); ?></li>
                    <li>
                      <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('technical_sanction_completed')">
                        <span class="submenu-label"><?= $this->lang->line('completed') ?></span>
                        <span class="submenu-label-vl"><?= isset($techAdministrativeApproval['technical_sanction_completed_cnt']) ? $techAdministrativeApproval['technical_sanction_completed_cnt'] : 0; ?>(<?= convertToReadableFormatData($techAdministrativeApproval['technical_sanction_completed_amt']) ?>)</span>
                      </a>
                    </li>

                    <li>
                      <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('technical_sanction_pending')">
                        <span class="submenu-label"> <?= $this->lang->line('pending') ?></span>
                        <span class="submenu-label-vl"><?= isset($techAdministrativeApproval['technical_sanction_pending']) ? $techAdministrativeApproval['technical_sanction_pending'] : 0; ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('technical_sanction_no_required')">
                        <span class="submenu-label"><?= $this->lang->line('not_required') ?></span>
                        <span class="submenu-label-vl"><?= isset($techAdministrativeApproval['technical_sanction_not_required']) ? $techAdministrativeApproval['technical_sanction_not_required'] : 0; ?></span>
                      </a>
                    </li>
                  </ul>
                  <ul class="submenu dropdown-box">
                    <li class="box-label-title"><?= $this->lang->line('technical_sanction'); ?></li>
                    <li>
                      <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('administrative_sanction_completed')">
                        <span class="submenu-label"><?= $this->lang->line('completed') ?></span>
                        <span class="submenu-label-vl"><?= isset($techAdministrativeApproval['administrative_sanction_completed_cnt']) ? $techAdministrativeApproval['administrative_sanction_completed_cnt'] : 0; ?>(<?= convertToReadableFormatData($techAdministrativeApproval['administrative_sanction_completed_amt']) ?>)</span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('administrative_sanction_pending')">
                        <span class="submenu-label"> <?= $this->lang->line('pending') ?></span>
                        <span class="submenu-label-vl"><?= isset($techAdministrativeApproval['administrative_sanction_pending']) ? $techAdministrativeApproval['administrative_sanction_pending'] : 0; ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('administrative_sanction_no_required')">
                        <span class="submenu-label"><?= $this->lang->line('not_required') ?></span>
                        <span class="submenu-label-vl"><?= isset($techAdministrativeApproval['administrative_sanction_not_required']) ? $techAdministrativeApproval['administrative_sanction_not_required'] : 0; ?></span>
                      </a>
                    </li>
                  </ul>
                </li>



                <li>
                  <a href="javascript:void(0);">
                    <span class="menu-icon"><i class="bi bi-buildings"></i></span>
                    <span class="menu-label"><?= $this->lang->line('land_acquisition'); ?></span>
                    <span class="dropdown-icon"><i class="bi bi-chevron-down"></i></span>
                  </a>

                  <ul class="submenu dropdown-box">
                    <li class="box-label-title"><?= $this->lang->line('land_acquisition_required'); ?></li>
                    <li>
                      <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_required_yes')">
                        <span class="submenu-label"> <?= $this->lang->line('yes'); ?></span>
                        <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_required_yes']) ? $landAcquisition['land_acquisition_required_yes'] : 0; ?></span>
                      </a>
                    </li>

                    <li>
                      <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_required_no')">
                        <span class="submenu-label"> <?= $this->lang->line('no'); ?></span>
                        <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_required_no']) ? $landAcquisition['land_acquisition_required_no'] : 0; ?></span>
                      </a>
                    </li>
                  </ul>

                  <ul class="submenu dropdown-box">
                    <li class="box-label-title"><?= $this->lang->line('land_acquisition_status'); ?></li>
                    <li>
                      <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_status_started')">
                        <span class="submenu-label"><?= $this->lang->line('started'); ?></span>
                        <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_status_started']) ? $landAcquisition['land_acquisition_status_started'] : 0; ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_status_to_be_started')">
                        <span class="submenu-label"><?= $this->lang->line('to_be_started'); ?></span>
                        <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_status_to_be_started']) ? $landAcquisition['land_acquisition_status_to_be_started'] : 0; ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_status_pending_for_approval')">
                        <span class="submenu-label"><?= $this->lang->line('not_required') ?></span>
                        <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_status_pending_for_approval']) ? $landAcquisition['land_acquisition_status_pending_for_approval'] : 0; ?></span>
                      </a>
                    </li>
                  </ul>

                  <ul class="submenu dropdown-box">
                    <li class="box-label-title"><?= $this->lang->line('land_acquisition_type'); ?></li>
                    <li>
                      <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_type_public')">
                        <span class="submenu-label"><?= $this->lang->line('public'); ?></span>
                        <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_type_public']) ? $landAcquisition['land_acquisition_type_public'] : 0; ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_type_private')">
                        <span class="submenu-label"><?= $this->lang->line('private'); ?></span>
                        <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_type_private']) ? $landAcquisition['land_acquisition_type_private'] : 0; ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_type_both')">
                        <span class="submenu-label"><?= $this->lang->line('both'); ?></span>
                        <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_type_both']) ? $landAcquisition['land_acquisition_type_both'] : 0; ?></span>
                      </a>
                    </li>
                  </ul>

                  <ul class="submenu dropdown-box">
                    <li class="box-label-title"><?= $this->lang->line('total_land_acquisition_area_amount'); ?></li>
                    <li>
                      <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_area_area')">
                        <span class="submenu-label"><?= $this->lang->line('area_acres'); ?></span>
                        <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_area_area']) ? $landAcquisition['land_acquisition_area_area'] : 0; ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_area_amt')">
                        <span class="submenu-label"><?= $this->lang->line('amount'); ?></span>
                        <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_area_amt']) ? number_format($landAcquisition['land_acquisition_area_amt'] / 10000000, 2) : 0; ?> Cr.</span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_area_compensation_amt')">
                        <span class="submenu-label"><?= $this->lang->line('compensation_amount'); ?></span>
                        <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_area_compensation_amt']) ? number_format($landAcquisition['land_acquisition_area_compensation_amt'] / 10000000, 2) : 0; ?> Cr.</span>
                      </a>
                    </li>
                  </ul>
                </li>





                <li>
                  <a href="javascript:void(0);">
                    <span class="menu-icon"><i class="bi bi-card-checklist"></i></span>
                    <span class="menu-label"><?= $this->lang->line('tender_details'); ?></span>
                    <span class="dropdown-icon"><i class="bi bi-chevron-down"></i></span>
                  </a>
                  <ul class="submenu dropdown-box">
                    <li class="box-label-title"><?= $this->lang->line('total_status'); ?></li>
                    <li>
                      <a href="javascript:void(0);" onclick="tenderDetails('tender_status_total_tenders')">
                        <span class="submenu-label"><?= $this->lang->line('total_tenders'); ?></span>
                        <span class="submenu-label-vl"><?= isset($tenderDetail['tender_status_total_tenders']) ? $tenderDetail['tender_status_total_tenders'] : 0; ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="tenderDetails('tender_status_tender_pending')">
                        <span class="submenu-label"><?= $this->lang->line('tender_pending'); ?></span>
                        <span class="submenu-label-vl"><?= isset($tenderDetail['tender_status_tender_pending']) ? $tenderDetail['tender_status_tender_pending'] : 0; ?></span>
                      </a>
                    </li>
                  </ul>

                  <ul class="submenu dropdown-box">
                    <li class="box-label-title"><?= $this->lang->line('total_tender_successful'); ?></li>
                    <li>
                      <a href="javascript:void(0);" onclick="tenderDetails('total_tender_successful_yes')">
                        <span class="submenu-label"> <?= $this->lang->line('yes'); ?></span>
                        <span class="submenu-label-vl"><?= isset($tenderDetail['total_tender_successful_yes']) ? $tenderDetail['total_tender_successful_yes'] : 0; ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="tenderDetails('total_tender_successful_no')">
                        <span class="submenu-label"> <?= $this->lang->line('no'); ?></span>
                        <span class="submenu-label-vl"><?= isset($tenderDetail['total_tender_successful_no']) ? $tenderDetail['total_tender_successful_no'] : 0; ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="tenderDetails('total_tender_successful_in_progress')">
                        <span class="submenu-label"><?= $this->lang->line('in_progress'); ?></span>
                        <span class="submenu-label-vl"><?= isset($tenderDetail['total_tender_successful_in_progress']) ? $tenderDetail['total_tender_successful_in_progress'] : 0; ?></span>
                      </a>
                    </li>
                  </ul>
                </li>
                <li>
                  <a href="javascript:void(0);">
                    <span class="menu-icon"><i class="bi bi-passport"></i></span>
                    <span class="menu-label"><?= $this->lang->line('vendor_onboarding'); ?></span>
                    <span class="dropdown-icon"><i class="bi bi-chevron-down"></i></span>
                  </a>

                  <ul class="submenu dropdown-box">
                    <li class="box-label-title"><?= $this->lang->line('vendor_on_boarded'); ?></li>
                    <li>
                      <a href="javascript:void(0);" onclick="workProcessPopup('vender_on_board_yes')">
                        <span class="submenu-label"> <?= $this->lang->line('yes'); ?></span>
                        <span class="submenu-label-vl"><?= isset($workProcess['vender_on_board_yes']) ? $workProcess['vender_on_board_yes'] : 0; ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="workProcessPopup('vender_on_board_no')">
                        <span class="submenu-label"> <?= $this->lang->line('no'); ?></span>
                        <span class="submenu-label-vl"><?= isset($workProcess['vender_on_board_no']) ? $workProcess['vender_on_board_no'] : 0; ?></span>
                      </a>
                    </li>
                  </ul>


                  <ul class="submenu dropdown-box">
                    <li class="box-label-title"><?= $this->lang->line('loi_issued'); ?></li>
                    <li>
                      <a href="javascript:void(0);" onclick="workProcessPopup('loi_issued_yes')">
                        <span class="submenu-label"> <?= $this->lang->line('yes'); ?></span>
                        <span class="submenu-label-vl"><?= isset($workProcess['loi_issued_yes']) ? $workProcess['loi_issued_yes'] : 0; ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="workProcessPopup('loi_issued_awaiting')">
                        <span class="submenu-label"><?= $this->lang->line('awaiting'); ?></span>
                        <span class="submenu-label-vl"><?= isset($workProcess['loi_issued_awaiting']) ? $workProcess['loi_issued_awaiting'] : 0; ?></span>
                      </a>
                    </li>
                  </ul>

                  <ul class="submenu dropdown-box">
                    <li class="box-label-title"><?= $this->lang->line('agreement_signed'); ?></li>
                    <li>
                      <a href="javascript:void(0);" onclick="workProcessPopup('agreement_signed_yes')">
                        <span class="submenu-label"> <?= $this->lang->line('yes'); ?></span>
                        <span class="submenu-label-vl"><?= isset($workProcess['agreement_signed_yes']) ? $workProcess['agreement_signed_yes'] : 0; ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="workProcessPopup('agreement_signed_awaiting')">
                        <span class="submenu-label"><?= $this->lang->line('awaiting'); ?></span>
                        <span class="submenu-label-vl"><?= isset($workProcess['agreement_signed_awaiting']) ? $workProcess['agreement_signed_awaiting'] : 0; ?></span>
                      </a>
                    </li>
                  </ul>

                  <ul class="submenu dropdown-box">
                    <li class="box-label-title"><?= $this->lang->line('agreement_amount'); ?></li>
                    <li>
                      <a href="javascript:void(0);" onclick="workProcessPopup('agreement_amount')">
                        <span class="submenu-label"><?= $this->lang->line('agreement_amount_cr'); ?></span>
                        <span class="submenu-label-vl"><?= isset($workProcess['agreement_amount']) ? number_format($workProcess['agreement_amount'] / 10000000, 2) : 0; ?> Cr.</span>
                      </a>
                    </li>
                  </ul>

                  <ul class="submenu dropdown-box">
                    <li class="box-label-title"><?= $this->lang->line('work_order_issued'); ?></li>
                    <li>
                      <a href="javascript:void(0);" onclick="workProcessPopup('work_order_issued_yes')">
                        <span class="submenu-label"> <?= $this->lang->line('yes'); ?></span>
                        <span class="submenu-label-vl"><?= isset($workProcess['work_order_issued_yes']) ? $workProcess['work_order_issued_yes'] : 0; ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="workProcessPopup('work_order_issued_awaiting')">
                        <span class="submenu-label"><?= $this->lang->line('awaiting'); ?></span>
                        <span class="submenu-label-vl"><?= isset($workProcess['work_order_issued_awaiting']) ? $workProcess['work_order_issued_awaiting'] : 0; ?></span>
                      </a>
                    </li>
                  </ul>

                  <ul class="submenu dropdown-box">
                    <li class="box-label-title"><?= $this->lang->line('implementation'); ?></li>
                    <li>
                      <a href="javascript:void(0);" onclick="workProcessPopup('implementation_yes')">
                        <span class="submenu-label"> <?= $this->lang->line('yes'); ?></span>
                        <span class="submenu-label-vl"><?= isset($workProcess['implementation_yes']) ? $workProcess['implementation_yes'] : 0; ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);" onclick="workProcessPopup('implementation_awaiting')">
                        <span class="submenu-label"><?= $this->lang->line('awaiting'); ?></span>
                        <span class="submenu-label-vl"><?= isset($workProcess['implementation_awaiting']) ? $workProcess['implementation_awaiting'] : 0; ?></span>
                      </a>
                    </li>
                  </ul>

                </li>


                <li>
                  <a href="javascript:void(0);">
                    <span class="menu-icon"><i class="bi bi-graph-up-arrow"></i></span>
                    <span class="menu-label"><?= $this->lang->line('project_plan_details'); ?></span>
                    <span class="dropdown-icon"><i class="bi bi-chevron-down"></i></span>
                  </a>
                  <ul class="submenu dropdown-box">
                    <li>
                      <a href="javascript:void(0);" onclick="projectPlanData('projectplanCreated')">
                        <span class="submenu-label"><?= $this->lang->line('created'); ?></span>
                        <span class="submenu-label-vl"><?= isset($projectPlanDetailsCreated) ? $projectPlanDetailsCreated : ''; ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);">
                        <span class="submenu-label"> <?= $this->lang->line('pending') ?></span>
                        <span class="submenu-label-vl"><?= isset($projectPlanPending) ? $projectPlanPending : 0; ?></span>
                      </a>
                    </li>
                  </ul>
                </li>



                <li class="d-none">
                  <a href="javascript:void(0);">
                    <span class="menu-icon"><i class="bi bi-bezier2"></i></span>
                    <span class="menu-label"><?= $this->lang->line('project_dependencies'); ?></span>
                    <span class="dropdown-icon"><i class="bi bi-chevron-down"></i></span>
                  </a>
                  <ul class="submenu dropdown-box">
                    <li>
                      <a href="javascript:void(0);">
                        <span class="submenu-label"><?= $this->lang->line('departmental'); ?></span>
                        <span class="submenu-label-vl">1000 <?= $this->lang->line('cr'); ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);">
                        <span class="submenu-label"><?= $this->lang->line('simhasth'); ?></span>
                        <span class="submenu-label-vl">3000 <?= $this->lang->line('cr'); ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);">
                        <span class="submenu-label"><?= $this->lang->line('ppp'); ?></span>
                        <span class="submenu-label-vl">53.0 <?= $this->lang->line('cr'); ?></span>
                      </a>
                    </li>
                    <li>
                      <a href="javascript:void(0);">
                        <span class="submenu-label"><?= $this->lang->line('amrut'); ?></span>
                        <span class="submenu-label-vl">800 <?= $this->lang->line('cr'); ?></span>
                      </a>
                    </li>
                  </ul>
                </li>

              </ul>
            </div>
            <div class="asidebar-content-view" id="content">
              <a href="javascript:void(0);" class="toggle-btn d-none" id="toggleSidebar">
                <i class="fas fa-chevron-left"></i>
              </a>
              <!-- ./toggle btn -->
              <div class="cs-dashboard-tab-warapper">
                <div class="cs-tabs-navbar">
                  <ul class="nav nav-tabs icon-nav-tabs" id="myTab" role="tablist">

                    <li class="nav-item" role="presentation">
                      <button class="nav-link active" id="home-tab" data-toggle="tab" data-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true">
                        <i class="mdi mdi-view-dashboard"></i>
                        <span><?= $this->lang->line('summary_dashboard') ?></span>
                      </button>
                    </li>

                    <li class="nav-item" role="presentation" onclick="getDelayMonitoringData()">
                      <button class="nav-link" id="delay-tab" data-toggle="tab" data-target="#delay" type="button" role="tab" aria-controls="delay" aria-selected="true">
                        <i class="mdi mdi-clock-outline"></i>
                        <span> Delay Monitoring</span>
                      </button>
                    </li>

                    <li class="nav-item" role="presentation">
                      <button class="nav-link" id="department-tab" data-toggle="tab" data-target="#departmentTab" type="button" role="tab" aria-controls="profile" aria-selected="false">
                        <i class="mdi mdi-account-group"></i>
                        <span><?= $this->lang->line('department_wise_summary') ?></span>
                      </button>
                    </li>

                    <li class="nav-item" role="presentation">
                      <button class="nav-link" id="profile-tab" data-toggle="tab" data-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false">
                        <i class="mdi mdi-gavel"></i>
                        <span><?= $this->lang->line('tender_call_wise_summary') ?></span>
                      </button>
                    </li>

                    <li class="nav-item" role="presentation">
                      <button class="nav-link" id="contact-tab" data-toggle="tab" data-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false" onclick="getprojectTimelineGraphUPdated()">
                        <i class="mdi mdi-calendar-clock"></i>
                        <span><?= $this->lang->line('project_plan_timeline') ?></span>
                      </button>
                    </li>

                    <li class="nav-item d-none" role="presentation">
                      <button class="nav-link" id="maps-tab" onclick="getallKmlAsperthefilter()" data-toggle="tab" data-target="#maps" type="button" role="tab" aria-controls="maps" aria-selected="false">
                        <i class="mdi mdi-map-marker-radius"></i>
                        <span><?= $this->lang->line('maps') ?></span>
                      </button>
                    </li>

                  </ul>
                </div>
                <!-- ./tabsnavbar -->
                <div class="tab-content" id="myTabContent">
                  <div class="tab-pane fade " id="delay" role="tabpanel" aria-labelledby="delay-tab">
                    <div class="tab__preview__delay p-2" id="completeDelayedMonitoringAjaxPage">

                    </div>
                  </div>
                  <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                    <div class="row gx-2 p-2 mt-3 bg-skyblue d-none">
                      <div class="row">
                        <div class="col" onclick="basicDetailsPopup('total_departments')">
                          <div class="tender-call-card">
                            <h4><?= $this->lang->line('department') ?></h4>
                            <div class="d-flex justify-content-center">
                              <div>
                                <p></p>
                                <h5><?= isset($basicDetails['total_department']) ? count($basicDetails['total_department']) : 0; ?></h5>
                              </div>

                            </div>
                          </div>
                        </div>
                        <div class="col">
                          <div class="tender-call-card">
                            <h4><?= $this->lang->line('proposed_projects') ?></h4>
                            <div class="d-flex justify-content-center">
                              <div class="completed" onclick="basicDetailsPopup('total_projects')">
                                <p><?= $this->lang->line('projects') ?></p>
                                <h5><?= isset($basicDetails['total_project']) ? count($basicDetails['total_project']) : 0; ?></h5>
                              </div>
                              <div class="Pending" onclick="basicDetailsPopup('total_projects')">
                                <p style="color:green;"><?= $this->lang->line('amount_cr') ?></p>
                                <h5><?= convertToReadableFormatData($basicDetails['total_project_cost']) ?></h5>
                              </div>
                            </div>
                          </div>
                        </div>



                        <div class="col">
                          <div class="tender-call-card">
                            <h4><?= $this->lang->line('cs_committee_approval') ?></h4>
                            <div class="d-flex justify-content-center">
                              <div class="completed" onclick="projectApprovalpopup('cs_committee_completed_cnt')">
                                <p><?= $this->lang->line('projects') ?></p>
                                <h5><?= isset($ProjectApproval['cs_committee_completed_cnt']) ? $ProjectApproval['cs_committee_completed_cnt'] : 0; ?></h5>
                              </div>
                              <div class="Pending" onclick="projectApprovalpopup('cs_committee_completed_cnt')">
                                <p style="color:green;"><?= $this->lang->line('amount_cr') ?></p>
                                <h5><?= convertToReadableFormatData($ProjectApproval['cs_committee_completed_amt']) ?></h5>
                              </div>
                            </div>
                          </div>
                        </div>


                        <div class="col">
                          <div class="tender-call-card">
                            <h4><?= $this->lang->line('mantri_parishad_approval') ?></h4>
                            <div class="d-flex justify-content-center">
                              <div class="completed" onclick="basicDetailsPopup('total_sanctioned_project')">
                                <p><?= $this->lang->line('projects') ?></p>
                                <h5><?= isset($basicDetails['total_sanctioned_project']) ? count($basicDetails['total_sanctioned_project']) : 0; ?></h5>
                              </div>
                              <div class="Pending" onclick="basicDetailsPopup('total_sanctioned_project')">
                                <p style="color:green;"><?= $this->lang->line('amount_cr') ?></p>
                                <h5><?= isset($basicDetails['total_sanctioned_cost']) ? convertToReadableFormatData($basicDetails['total_sanctioned_cost']) : 0; ?></h5>
                              </div>
                            </div>
                          </div>
                        </div>

                        <div class="col">
                          <div class="tender-call-card">
                            <h4><?= $this->lang->line('dpr') ?></h4>
                            <div class="d-flex justify-content-center">
                              <div class="completed" onclick="basicDetailsPopup('dpr_completed')">
                                <p><?= $this->lang->line('completed') ?></p>
                                <h5><?= isset($basicDetails['dpr_completed']) ? $basicDetails['dpr_completed'] : 0; ?></h5>
                              </div>
                              <div class="Pending" onclick="basicDetailsPopup('dpr_pending')">
                                <p> <?= $this->lang->line('pending') ?></p>
                                <h5><?= isset($basicDetails['dpr_pending']) ? $basicDetails['dpr_pending'] : 0; ?></h5>
                              </div>
                            </div>
                          </div>
                        </div>

                        <div class="col">
                          <div class="tender-call-card">
                            <h4> <?= $this->lang->line('noc'); ?></h4>
                            <div class="d-flex justify-content-center">
                              <div class="completed" onclick="">
                                <p><?= $this->lang->line('completed') ?></p>
                                <h5><?= 0; ?></h5>
                              </div>
                              <div class="Pending" onclick="">
                                <p> <?= $this->lang->line('pending') ?></p>
                                <h5><?= 0; ?></h5>
                              </div>
                            </div>
                          </div>
                        </div>

                      </div>
                      <div class="row mt-4">
                        <div class="col">
                          <div class="tender-call-card">
                            <h4><?= $this->lang->line('technical_sanction') ?></h4>
                            <div class="d-flex justify-content-center">
                              <div class="completed" onclick="techAdministrativeApprovalPopup('technical_sanction_completed')">
                                <p><?= $this->lang->line('completed') ?></p>
                                <h5><?= isset($techAdministrativeApproval['technical_sanction_completed_cnt']) ? $techAdministrativeApproval['technical_sanction_completed_cnt'] : 0; ?></h5>
                              </div>
                              <div class="Pending" onclick="techAdministrativeApprovalPopup('technical_sanction_pending')">
                                <p> <?= $this->lang->line('pending') ?></p>
                                <h5><?= isset($techAdministrativeApproval['technical_sanction_pending']) ? $techAdministrativeApproval['technical_sanction_pending'] : 0; ?></h5>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col">
                          <div class="tender-call-card">
                            <h4><?= $this->lang->line('administrative_approval') ?></h4>
                            <div class="d-flex justify-content-center">
                              <div class="completed" onclick="techAdministrativeApprovalPopup('administrative_sanction_completed')">
                                <p><?= $this->lang->line('completed') ?></p>
                                <h5><?= isset($techAdministrativeApproval['administrative_sanction_completed_cnt']) ? $techAdministrativeApproval['administrative_sanction_completed_cnt'] : 0; ?></h5>
                              </div>
                              <div class="Pending" onclick="techAdministrativeApprovalPopup('administrative_sanction_pending')">
                                <p> <?= $this->lang->line('pending') ?></p>
                                <h5><?= isset($techAdministrativeApproval['administrative_sanction_pending']) ? $techAdministrativeApproval['administrative_sanction_pending'] : 0; ?></h5>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col">
                          <div class="tender-call-card avlok">
                            <h4><?= $this->lang->line('tender') ?></h4>
                            <div class="d-flex justify-content-center">
                              <div class="completed" onclick="tenderDetails('tender_status_total_tenders')">
                                <p><?= $this->lang->line('issued') ?></p>
                                <h5><?= (isset($tenderDetail['tender_status_total_tenders'])) ? $tenderDetail['tender_status_total_tenders'] : 0 ?></h5>
                              </div>
                              <div class="Pending" onclick="tenderDetails('tender_status_tender_pending')">
                                <p> <?= $this->lang->line('pending') ?></p>
                                <h5><?= (isset($tenderDetail['tender_status_tender_pending'])) ? $tenderDetail['tender_status_tender_pending'] : 0 ?></h5>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col">
                          <div class="tender-call-card">
                            <h4><?= $this->lang->line('work_order') ?></h4>
                            <div class="d-flex justify-content-center">
                              <div class="completed" onclick="workProcessPopup('work_order_issued_yes')">
                                <p><?= $this->lang->line('completed') ?></p>
                                <h5><?= isset($workProcess['work_order_issued_yes']) ? $workProcess['work_order_issued_yes'] : 0; ?></h5>
                              </div>
                              <div class="Pending" onclick="workProcessPopup('work_order_issued_awaiting')">
                                <p> <?= $this->lang->line('pending') ?></p>
                                <h5><?= isset($workProcess['work_order_issued_awaiting']) ? $workProcess['work_order_issued_awaiting'] : 0; ?></h5>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col">
                          <div class="tender-call-card">
                            <h4><?= $this->lang->line('implementation') ?> </h4>
                            <div class="d-flex justify-content-center">
                              <div class="completed" onclick="workProcessPopup('implementation_yes')">
                                <p><?= $this->lang->line('started'); ?></p>
                                <h5><?= isset($workProcess['implementation_yes']) ? $workProcess['implementation_yes'] : 0; ?></h5>
                              </div>
                              <div class="Pending">
                                <p><?= $this->lang->line('to_be_started'); ?></p>
                                <h5>0
                                  <!-- onclick="workProcessPopup('implementation_awaiting')"<//?= isset($workProcess['implementation_awaiting']) ? $workProcess['implementation_awaiting'] : 0; ?> -->
                                </h5>
                              </div>

                            </div>
                          </div>
                        </div>
                        <div class="col">
                          <div class="tender-call-card">
                            <h4><?= $this->lang->line('menu_project_plan') ?></h4>
                            <div class="d-flex justify-content-center">
                              <div class="completed" onclick="projectPlanData('projectplanCreated')">
                                <p>Created</p>
                                <h5><?= isset($projectPlanDetailsCreated) ? $projectPlanDetailsCreated : ''; ?></h5>
                              </div>
                              <div class="Pending">
                                <p> <?= $this->lang->line('pending') ?></p>
                                <h5><?= isset($projectPlanPending) ? $projectPlanPending : 0; ?></h5>
                              </div>
                            </div>
                          </div>
                        </div>
                        <!-- <div class="col">
                            <div class="tender-call-card">
                              <h4>Financial Outlay (in Cr.)</h4>
                              <div class="d-flex justify-content-center">
                                <div class="completed"><p>Sanctioned</p><h5><?= isset($basicDetails['total_sanctioned_Outlay']) ? convertToReadableFormatData($basicDetails['total_sanctioned_Outlay']) : 0; ?></h5></div>
                                <div class="Pending"><p>Disbursed</p><h5>0</h5></div>
                              </div>
                            </div>
                          </div> -->
                      </div>
                    </div>

                    <div class="tab-content-card bg-skyblue p-2">
                      <div class="photos-slider-sec document-file-card photos-card-container bg-light-sky mb-2 ">
                        <div class="header-card-title btn-header-view">
                          <h2><i class="fa-solid fa-photo-film"></i> Photos & Videos</h2>
                          <div class="btn-toolbar btn__view__more">
                            <a href="<?= base_url('MediaDashboard') ?>" class="btn btn-primary viewAllBtn"> <i class="mdi mdi-image-multiple"></i> Media Dashboard</a>
                            <button type="button" class="btn btn-primary viewAllBtn" data-toggle="modal" data-documenttype="photoAndVideo" data-target="#viewAllModal"> <i class="fa-solid fa-eye"></i>View All</button>
                          </div>
                        </div>
                        <div class="container">
                          <div class="owl-carousel owl-theme slider-view" id="photoSliderView">
                            <?php
                            foreach ($ProjectPhotoAndVideoData as $ProjectPhotoAndVideoDataValue) {
                              $cardClass = ($ProjectPhotoAndVideoDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';

                              if (!empty($ProjectPhotoAndVideoDataValue->photo_name)) {
                                $fileName = $ProjectPhotoAndVideoDataValue->photo_name;
                                $onlyName  = pathinfo($fileName, PATHINFO_FILENAME);
                                $fileUrl = base_url('/uploads/location_document/' . $fileName);
                              } else {
                                $fileName = '';
                                $fileUrl = '#';
                              }

                              $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                              $videoExtensions = ['mp4', 'mov', 'avi', 'mkv', 'webm'];

                              $isVideo = in_array($ext, $videoExtensions);

                              if (!$isVideo) {
                                $fileUrl = base_url('/uploads/location_document/' . $onlyName . '.webp');
                              }

                            ?>
                              <div class="item">
                                <div class="custom-card <?= $cardClass ?>">

                                  <div class="card-top">
                                    <div class="media <?= $isVideo ? 'videos' : '' ?>">
                                      <?php if ($isVideo): ?>

                                        <video class="video-thumb viewPhotosBtn"
                                          data-projectid="<?= $ProjectPhotoAndVideoDataValue->project_id; ?>" preload="metadata" muted playsinline>
                                          <source src="<?= $fileUrl ?>#t=0.1" type="video/mp4">
                                          Your browser does not support HTML video.
                                        </video>
                                        <span class="play-icon"><i class="fa-solid fa-circle-play"></i></span>
                                      <?php else: ?>
                                        <img class="viewPhotosBtn"
                                          data-projectid="<?= $ProjectPhotoAndVideoDataValue->project_id; ?>" src="<?= $fileUrl ?>" alt="Document Preview">
                                      <?php endif; ?>
                                    </div>
                                  </div>

                                  <div class="card-bottom">
                                    <div class="field">
                                      <span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span>
                                      <span class="value"><?= $ProjectPhotoAndVideoDataValue->project_title; ?></span>
                                    </div>
                                    <div class="field">
                                      <span class="label-icon" title="Agency"><i class="fas fa-building"></i></span>
                                      <span class="value"><?= $ProjectPhotoAndVideoDataValue->agency_name ?? 'N/A'; ?></span>
                                    </div>
                                    <div class="field">
                                      <span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span>
                                      <span class="value"><?= $ProjectPhotoAndVideoDataValue->created_by ?? 'N/A'; ?></span>
                                    </div>
                                    <div class="field">
                                      <span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span>
                                      <span class="value"><?= !empty($ProjectPhotoAndVideoDataValue->photo_created_on)
                                                            ? date("d-m-Y h:i:s A", strtotime($ProjectPhotoAndVideoDataValue->photo_created_on))
                                                            : 'N/A';
                                                          ?></span>
                                    </div>
                                    <div class="view-all-icon">
                                      <button type="button"
                                        class="btn btn-sm btn-info viewPhotosBtn"
                                        data-projectid="<?= $ProjectPhotoAndVideoDataValue->project_id; ?>"
                                        data-title_label='Project Photo & Video'>
                                        <i class="fa-solid fa-eye"></i> View All
                                      </button>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            <?php } ?>
                          </div>
                        </div>
                      </div>



                      <div class="header-title-tab">
                        <h2><i class="fas fa-chart-pie"></i>Summary of Projects</h2>
                      </div>
                      <div class="row ">
                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title"><i class="fas fa-building"></i><?= $this->lang->line('department_agency') ?></h3>
                            <ul class="sub-card-devider">
                              <li>
                                <a href="javascript:void(0);" class="completed" onclick="basicDetailsPopup('total_departments')">
                                  <span class="sub-card-label text-success"><?= $this->lang->line('department') ?></span>
                                  <span class="sub-card-label-vl"><?= isset($basicDetails['total_department']) ? count($basicDetails['total_department']) : 0; ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" class="completed" onclick="basicDetailsPopup('total_agencies')">
                                  <span class="sub-card-label text-success"><?= $this->lang->line('executing_agency') ?></span>
                                  <span class="sub-card-label-vl"><?= isset($basicDetails['total_executing_agency']) ? count($basicDetails['total_executing_agency']) : 0; ?></span>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>
                        <!-- ./col -->
                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title"><i class="fas fa-layer-group"></i><?= $this->lang->line('proposed_projects') ?></h3>
                            <ul class="sub-card-devider">
                              <li>
                                <a href="javascript:void(0);" class="completed" onclick="basicDetailsPopup('total_projects')">
                                  <span class="sub-card-label text-success"><?= $this->lang->line('projects') ?></span>
                                  <span class="sub-card-label-vl"><?= isset($basicDetails['total_project']) ? count($basicDetails['total_project']) : 0; ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0); " class="avlok" onclick="basicDetailsPopup('total_projects_amout')">
                                  <span class="sub-card-label text-success"><?= $this->lang->line('amount_cr') ?></span>
                                  <span class="sub-card-label-vl"><?= convertToReadableFormatData($basicDetails['total_project_cost']) ?></span>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>

                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title"><i class="fas fa-layer-group"></i>Project Features</h3>
                            <ul class="sub-card-devider">
                              <li>
                                <a href="javascript:void(0);" class="completed" onclick="basicDetailsPopup('critical_projects')">
                                  <span class="sub-card-label text-success">Critical <?= $this->lang->line('projects') ?></span>
                                  <span class="sub-card-label-vl"><?= isset($basicDetails['critical_projects']) ? $basicDetails['critical_projects'] : 0; ?><small><?= isset($basicDetails['critical_projects_cost']) ? convertToReadableFormatData($basicDetails['critical_projects_cost']) : 0 ?></small></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="basicDetailsPopup('cm__announcement_projects')">
                                  <span class="sub-card-label text-success">CM Announcement Projects</span>
                                  <span class="sub-card-label-vl"><?= isset($basicDetails['cm__announcement_projects']) ? $basicDetails['cm__announcement_projects'] : 0; ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="basicDetailsPopup('national_priority_projects')">
                                  <span class="sub-card-label text-success">National Priority Projects</span>
                                  <span class="sub-card-label-vl"><?= isset($basicDetails['national_priority_projects']) ? $basicDetails['national_priority_projects'] : 0; ?></span>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>

                        <?php if (isset($fundingAgencyArr) && !empty($fundingAgencyArr) && $fundingAgencyArr['department_cnt'] > 0) { ?>
                          <?php if ($fundingAgencyArr['department_cnt'] > 0) { ?>
                            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                              <div class="summary-card">
                                <h3 class="summary-title"><i class="fas fa-layer-group"></i>Fund Distribution</h3>
                                <ul class="sub-card-devider">
                                  <li>
                                  <li>
                                    <a href="javascript:void(0);" onclick="funcdingAgenciesData('total_departments_fund')">
                                      <span class="sub-card-label text-success"><?= $this->lang->line('department') ?></span>
                                      <span class="sub-card-label-vl"><?= (isset($fundingAgencyArr['department_cnt'])) ? $fundingAgencyArr['department_cnt'] : 0 ?> ( <?= (isset($fundingAgencyArr['department'])) ? convertToReadableFormatData($fundingAgencyArr['department']) : 0 ?>)</span>
                                    </a>
                                  </li>
                                  </li>
                                  <?php  }
                                if (isset($fundingAgencyArr['donor_agency']) && !empty($fundingAgencyArr['donor_agency'])) {
                                  foreach ($fundingAgencyArr['donor_agency'] as $ky => $agency) { ?>
                                    <li>
                                      <a href="javascript:void(0);" onclick="funcdingAgenciesData('funcdingAgency','<?= $agency['agency_id'] ?>')">
                                        <span class="sub-card-label text-success"><?= $agency['agency_name'] ?></span>
                                        <span class="sub-card-label-vl"><?= (isset($agency['agency_cnt'])) ? $agency['agency_cnt'] : 0 ?> (<?= convertToReadableFormatData($agency['agency_amount']) ?>)</span>
                                      </a>
                                    </li>

                                <?php  }
                                } ?>
                                </ul>
                              </div>
                            </div>
                          <?php }   ?>

                          <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2 d-none">
                            <div class="summary-card">
                              <h3 class="summary-title"><i class="fas fa-hand-holding-usd"></i>Simhasth Fund Projects </h3>
                              <ul class="sub-card-devider">
                                <li>
                                  <a href="javascript:void(0);" onclick="basicDetailsPopup('simhasth_fund_project')">
                                    <span class="sub-card-label text-success"><?= $this->lang->line('projects') ?></span>
                                    <span class="sub-card-label-vl"><?= $basicDetails['simhasth_fund_project'] ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="basicDetailsPopup('simhasth_fund_project')">
                                    <span class="sub-card-label text-success"><?= $this->lang->line('amount_cr') ?></span>
                                    <span class="sub-card-label-vl"><?= convertToReadableFormatData($basicDetails['simhasth_fund_amount']) ?></span>
                                  </a>
                                </li>
                              </ul>
                            </div>
                          </div>

                          <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2 d-none">
                            <div class="summary-card">
                              <h3 class="summary-title"><i class="fas fa-landmark"></i>Department/Other Fund Projects </h3>
                              <ul class="sub-card-devider">
                                <li>
                                  <a href="javascript:void(0);" onclick="basicDetailsPopup('departments_fund_project')">
                                    <span class="sub-card-label text-success"><?= $this->lang->line('projects') ?></span>
                                    <span class="sub-card-label-vl"><?= $basicDetails['departments_fund_project'] ?></span>
                                  </a>
                                </li>
                                <li>
                                  <a href="javascript:void(0);" onclick="basicDetailsPopup('departments_fund_project')">
                                    <span class="sub-card-label text-success"><?= $this->lang->line('amount_cr') ?></span>
                                    <span class="sub-card-label-vl"><?= convertToReadableFormatData($basicDetails['departments_fund_amount']) ?></span>
                                  </a>
                                </li>
                              </ul>
                            </div>
                          </div>
                          <?php if ($this->session->userdata('cv_user_id') == 1) {  ?>
                            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2 d-none">
                              <div class="summary-card">
                                <h3 class="summary-title"><i class="fas fa-exclamation-triangle"></i>Funding Agency Not Updated</h3>
                                <ul class="sub-card-devider">
                                  <li>
                                    <a href="javascript:void(0);" onclick="basicDetailsPopup('fund_agency_not_updated_project')">
                                      <span class="sub-card-label text-success"><?= $this->lang->line('projects') ?></span>
                                      <span class="sub-card-label-vl"><?= $basicDetails['fund_agency_not_updated_project'] ?></span>
                                    </a>
                                  </li>
                                  <li>
                                    <a href="javascript:void(0);" onclick="basicDetailsPopup('fund_agency_not_updated_project')">
                                      <span class="sub-card-label text-success"><?= $this->lang->line('amount_cr') ?></span>
                                      <span class="sub-card-label-vl"><?= convertToReadableFormatData($basicDetails['fund_agency_not_updated_amount']) ?></span>
                                    </a>
                                  </li>
                                </ul>
                              </div>
                            </div>
                          <?php } ?>
                      </div>

                      <div class="header-title-tab">
                        <h2><i class="fa-solid fa-circle-check"></i>Project Approvals</h2>
                      </div>
                      <div class="row ">
                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title"><i class="fas fa-user-check"></i>Divisional Committee Approval</h3>
                            <ul class="sub-card-devider">
                              <li>
                                <a href="javascript:void(0);" onclick="projectApprovalpopup('division_committee_approval_completed_cnt')">
                                  <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                                  <span class="sub-card-label-vl"><?= $ProjectApproval['division_committee_approval_completed_cnt'] ?><small><?= convertToReadableFormatData($ProjectApproval['division_committee_approval_completed_amt']); ?></small></span>

                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="projectApprovalpopup('division_committee_approval_pending_cnt')">
                                  <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?></span>
                                  <span class="sub-card-label-vl"><?= $ProjectApproval['division_committee_approval_pending_cnt'] ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="projectApprovalpopup('division_committee_approval_not_required_cnt')">
                                  <span class="sub-card-label text-danger"><?= $this->lang->line('not_required') ?></span>
                                  <span class="sub-card-label-vl"><?= $ProjectApproval['division_committee_approval_not_required_cnt'] ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="projectApprovalpopup('division_committee_approval_not_updated_cnt')">
                                  <span class="sub-card-label text-secondary">Not Updated</span>
                                  <span class="sub-card-label-vl"><?= $ProjectApproval['division_committee_approval_not_updated_cnt'] ?></span>
                                </a>
                              </li>

                            </ul>
                          </div>
                        </div>
                        <!-- ./col -->
                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title"><i class="fas fa-user-check"></i><?= $this->lang->line('cs_committee_approval') ?> </h3>
                            <ul class="sub-card-devider">
                              <li>
                                <a href="javascript:void(0);" onclick="projectApprovalpopup('cs_committee_completed_cnt')">
                                  <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                                  <span class="sub-card-label-vl"><?= $ProjectApproval['cs_committee_completed_cnt'] ?><small><?= convertToReadableFormatData($ProjectApproval['cs_committee_completed_amt']); ?></small></span>
                                </a>
                              </li>

                              <li>
                                <a href="javascript:void(0);" onclick="projectApprovalpopup('dc_and_cs_committee_completed_cnt')">
                                  <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?><small>(Divisional Committee Approval Completed)</small></span>
                                  <span class="sub-card-label-vl"><?= $ProjectApproval['dc_and_cs_committee_completed_cnt'] ?></span>
                                </a>
                              </li>

                              <li>
                                <a href="javascript:void(0);" onclick="projectApprovalpopup('cs_committee_pending_cnt')">
                                  <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?><small>(CS Committee Approval Pending)</small></span>
                                  <span class="sub-card-label-vl"><?= $ProjectApproval['cs_committee_pending_cnt'] ?></span>
                                </a>
                              </li>


                              <li>
                                <a href="javascript:void(0);" onclick="projectApprovalpopup('division_committee_approval_pending_cnt')">
                                  <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?><small>(Divisional Committee Approval Pending)</small></span>
                                  <span class="sub-card-label-vl"><?= $ProjectApproval['division_committee_approval_pending_cnt'] ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="projectApprovalpopup('dc_not_and_cs_committee_completed_cnt')">
                                  <span class="sub-card-label  text-danger"><?= $this->lang->line('not_required') ?><small>(Divisional Committee Approval Not Required)</small></span>
                                  <span class="sub-card-label-vl"><?= $ProjectApproval['dc_not_and_cs_committee_completed_cnt'] ?></span>
                                </a>
                              </li>


                              <li>
                                <a href="javascript:void(0);" onclick="projectApprovalpopup('cs_committee_not_required_cnt')">
                                  <span class="sub-card-label text-danger"><?= $this->lang->line('not_required') ?><small>(CS Committee Approval Not Required)</small></span>
                                  <span class="sub-card-label-vl"><?= $ProjectApproval['cs_committee_not_required_cnt'] ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="projectApprovalpopup('cs_committee_not_updated_cnt')">
                                  <span class="sub-card-label text-secondary">Not Updated</span>
                                  <span class="sub-card-label-vl"><?= $ProjectApproval['cs_committee_not_updated_cnt'] ?></span>
                                </a>
                              </li>

                            </ul>
                          </div>
                        </div>
                        <!-- ./col -->
                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title"><i class="fas fa-users-gear"></i><?= $this->lang->line('mantri_parishad_approval') ?></h3>
                            <ul class="sub-card-devider">
                              <li>
                                <a href="javascript:void(0);" onclick="projectApprovalpopup('mantri_completed_cnt')">
                                  <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                                  <span class="sub-card-label-vl"><?= $ProjectApproval['mantri_completed_cnt'] ?><small><?= convertToReadableFormatData($ProjectApproval['mantri_completed_amt']); ?></small></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="projectApprovalpopup('mantri_pending_cnt')">
                                  <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?><small>(Mantri Parishad Approval Pending)</small></span>
                                  <span class="sub-card-label-vl"><?= $ProjectApproval['mantri_pending_cnt'] ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="projectApprovalpopup('cs_committee_pending_cnt')">
                                  <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?><small>(CS Committee Approval Pending)</small></span>
                                  <span class="sub-card-label-vl"><?= $ProjectApproval['cs_committee_pending_cnt'] ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="projectApprovalpopup('division_committee_approval_pending_cnt')">
                                  <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?><small>(Divisional Committee Approval Pending)</small></span>
                                  <span class="sub-card-label-vl"><?= $ProjectApproval['division_committee_approval_pending_cnt'] ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="projectApprovalpopup('mantri_not_required_cnt')">
                                  <span class="sub-card-label text-danger"><?= $this->lang->line('not_required') ?><small>(Mantri Parishad Approval Not Required)</small></span>
                                  <span class="sub-card-label-vl"><?= $ProjectApproval['mantri_not_required_cnt'] ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="projectApprovalpopup('mantri_not_updated_cnt')">
                                  <span class="sub-card-label text-secondary">Not Updated</span>
                                  <span class="sub-card-label-vl"><?= $ProjectApproval['mantri_not_updated_cnt'] ?></span>
                                </a>
                              </li>

                            </ul>
                          </div>
                        </div>
                        <!-- ./col -->
                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title"><i class="fas fa-people-roof"></i>SFC/EFC/PSC Approval</h3>
                            <ul class="sub-card-devider">
                              <li>
                                <a href="javascript:void(0);" onclick="projectApprovalpopup('sfc_efc_psc_completed_cnt')">
                                  <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                                  <span class="sub-card-label-vl"><?= $ProjectApproval['sfc_efc_psc_completed_cnt'] ?><small><?= convertToReadableFormatData($ProjectApproval['sfc_efc_psc_completed_amt']); ?></small></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="projectApprovalpopup('sfc_efc_psc_pending_cnt')">
                                  <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?></span>
                                  <span class="sub-card-label-vl"><?= $ProjectApproval['sfc_efc_psc_pending_cnt'] ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="projectApprovalpopup('sfc_efc_psc_not_required_cnt')">
                                  <span class="sub-card-label text-danger"><?= $this->lang->line('not_required') ?></span>
                                  <span class="sub-card-label-vl"><?= $ProjectApproval['sfc_efc_psc_not_required_cnt'] ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="projectApprovalpopup('sfc_efc_psc_not_updated_cnt')">
                                  <span class="sub-card-label text-secondary">Not Updated</span>
                                  <span class="sub-card-label-vl"><?= $ProjectApproval['sfc_efc_psc_not_updated_cnt'] ?></span>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>
                        <!-- ./col -->
                      </div>
                      <div class="header-title-tab">
                        <h2><i class="far fa-hourglass-half"></i>DPR Process</h2>
                      </div>
                      <div class="row ">

                        <div class="col-xl-4 col-lg-4 col-md-5 col-sm-6 mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title"><i class="fas fa-file-alt"></i><?= $this->lang->line('dpr') ?></h3>
                            <ul class="sub-card-devider">
                              <li>
                                <a href="javascript:void(0);" onclick="basicDetailsPopup('dpr_completed')">
                                  <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                                  <span class="sub-card-label-vl"><?= isset($basicDetails['dpr_completed']) ? $basicDetails['dpr_completed'] : 0; ?><small><?= isset($basicDetails['dpr_amount']) ? convertToReadableFormatData($basicDetails['dpr_amount']) : 0; ?> </small></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="basicDetailsPopup('dpr_pending')">
                                  <span class="sub-card-label text-danger"> <?= $this->lang->line('pending') ?></span>
                                  <span class="sub-card-label-vl"><?= isset($basicDetails['dpr_pending']) ? $basicDetails['dpr_pending'] : 0; ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="basicDetailsPopup('tender_without_dpr')">
                                  <span class="sub-card-label text-danger">Tender Without DPR</span>
                                  <span class="sub-card-label-vl"><?= isset($basicDetails['tender_without_dpr']) ? $basicDetails['tender_without_dpr'] : 0; ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="basicDetailsPopup('dpr_not_required')">
                                  <span class="sub-card-label text-danger"> DPR Not Required</span>
                                  <span class="sub-card-label-vl"><?= isset($basicDetails['dpr_not_required']) ? $basicDetails['dpr_not_required'] : 0; ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="basicDetailsPopup('dpr_not_updated')">
                                  <span class="sub-card-label text-secondary">Not Updated</span>
                                  <span class="sub-card-label-vl"><?= isset($basicDetails['dpr_not_updated']) ? $basicDetails['dpr_not_updated'] : 0; ?></span>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>

                        <!-- ./col -->
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title"><i class="fas fa-tools"></i><?= $this->lang->line('technical_sanction') ?></h3>
                            <ul class="sub-card-devider">
                              <li>
                                <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('technical_sanction_completed')">
                                  <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                                  <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['technical_sanction_completed_cnt']) ? $techAdministrativeApproval['technical_sanction_completed_cnt'] : 0; ?><small><?= isset($techAdministrativeApproval['technical_sanction_completed_amt']) ? convertToReadableFormatData($techAdministrativeApproval['technical_sanction_completed_amt']) : 0; ?></small></span>
                                </a>
                              </li>

                              <li>
                                <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('technical_sanction_pending')">
                                  <span class="sub-card-label text-danger"> <?= $this->lang->line('pending') ?><small>(DPR Prepared)</small></span>
                                  <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['technical_sanction_pending']) ? $techAdministrativeApproval['technical_sanction_pending'] : 0; ?></span>

                                </a>
                              </li>

                              <li>
                                <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('technical_sanction_pending_dpr')">
                                  <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?> <small>(DPR Under Preparation)</small></span>

                                  <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['technical_sanction_pending_dpr']) ? $techAdministrativeApproval['technical_sanction_pending_dpr'] : 0; ?></span>
                                </a>
                              </li>

                              <!-- <li>
                                    <a href="javascript:void(0);">
                                      <span class="sub-card-label text-danger"></?= $this->lang->line('pending')?> (DPR Not Updated)</span>

                                      <span class="sub-card-label-vl"></?= isset($techAdministrativeApproval['technical_sanction_pending_dpr_null']) ? $techAdministrativeApproval['technical_sanction_pending_dpr_null'] : 0; ?></span>
                                    </a>
                                  </li> -->




                              <li>
                                <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('technical_sanction_not_required')">
                                  <span class="sub-card-label text-danger"><?= $this->lang->line('not_required') ?></span>
                                  <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['technical_sanction_not_required']) ? $techAdministrativeApproval['technical_sanction_not_required'] : 0; ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('technical_sanction_not_updated')">
                                  <span class="sub-card-label text-secondary">Not Updated</span>
                                  <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['technical_sanction_not_updated']) ? $techAdministrativeApproval['technical_sanction_not_updated'] : 0; ?></span>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>
                        <!-- ./col -->

                        <div class="col-xl-4 col-lg-4 col-md-3 col-sm-6 mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title"><i class="fas fa-user-tie"></i><?= $this->lang->line('administrative_approval') ?></h3>
                            <ul class="sub-card-devider">
                              <li>
                                <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('administrative_sanction_completed')">
                                  <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                                  <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['administrative_sanction_completed_cnt']) ? $techAdministrativeApproval['administrative_sanction_completed_cnt'] : 0; ?><small><?= isset($techAdministrativeApproval['administrative_sanction_completed_amt']) ? convertToReadableFormatData($techAdministrativeApproval['administrative_sanction_completed_amt']) : 0; ?></small></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('administrative_sanction_pending')">
                                  <span class="sub-card-label text-danger"> <?= $this->lang->line('pending') ?> </span>
                                  <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['administrative_sanction_pending']) ? $techAdministrativeApproval['administrative_sanction_pending'] : 0; ?></span>
                                </a>
                              </li>
                              <li class="avlokadminitrative">
                                <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('administrative_sanction_no_required')">
                                  <span class="sub-card-label text-danger"> <?= $this->lang->line('not_required') ?></span>
                                  <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['administrative_sanction_no_required']) ? $techAdministrativeApproval['administrative_sanction_no_required'] : 0; ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="techAdministrativeApprovalPopup('administrative_sanction_not_updated')">
                                  <span class="sub-card-label text-secondary">Not Updated</span>
                                  <span class="sub-card-label-vl"><?= isset($techAdministrativeApproval['administrative_sanction_not_updated']) ? $techAdministrativeApproval['administrative_sanction_not_updated'] : 0; ?></span>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>
                        <!-- ./col -->



                      </div>
                      <div class="header-title-tab">
                        <h2><i class="fa-solid fa-circle-half-stroke"></i>Tender Process</h2>
                      </div>
                      <div class="row ">
                        <!-- tendet status -->
                        <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title"><i class="fas fa-file-signature"></i><?= $this->lang->line('tender') ?></h3>
                            <ul class="sub-card-devider">

                              <li onclick="tenderDetails('tender_status_tender_pending')">
                                <a href="javascript:void(0);">
                                  <span class="sub-card-label text-danger"> <?= $this->lang->line('pending') ?></span>
                                  <span class="sub-card-label-vl"><?= (isset($tenderDetail['tender_status_tender_pending'])) ? $tenderDetail['tender_status_tender_pending'] : 0 ?></span>
                                </a>
                              </li>
                              <li onclick="tenderDetails('tender_status_total_tenders')">
                                <a href="javascript:void(0);">
                                  <span class="sub-card-label text-success">Floated</span>
                                  <span class="sub-card-label-vl"><?= (isset($tenderDetail['tender_status_total_tenders'])) ? $tenderDetail['tender_status_total_tenders'] : 0 ?></span>
                                </a>
                              </li>

                              <li onclick="tenderDetails('total_tender_successful_yes')">
                                <a href="javascript:void(0);">
                                  <span class="sub-card-label text-success">Tender Successful </span>
                                  <span class="sub-card-label-vl"><?= (isset($tenderDetail['tender_status_tender_successful'])) ? $tenderDetail['tender_status_tender_successful'] : 0 ?></span>
                                </a>
                              </li>
                              <li onclick="tenderDetails('total_tender_successful_in_progress')">
                                <a href="javascript:void(0);">
                                  <span class="sub-card-label text-danger">Tender Ongoing </span>
                                  <span class="sub-card-label-vl"><?= (isset($tenderDetail['tender_status_tender_ongoing'])) ? $tenderDetail['tender_status_tender_ongoing'] : 0 ?></span>
                                </a>
                              </li>
                              <li onclick="tenderDetails('tender_status_tender_firstCall')">
                                <a href="javascript:void(0);">
                                  <span class="sub-card-label text-danger">Fisrt Call </span>
                                  <span class="sub-card-label-vl"><?= (isset($tenderDetail['tender_status_tender_firstCall'])) ? $tenderDetail['tender_status_tender_firstCall'] : 0 ?></span>
                                </a>
                              </li>
                              <li onclick="tenderDetails('tender_status_tender_secondCall')">
                                <a href="javascript:void(0);">
                                  <span class="sub-card-label text-danger">Second Call </span>
                                  <span class="sub-card-label-vl"><?= (isset($tenderDetail['tender_status_tender_secondCall'])) ? $tenderDetail['tender_status_tender_secondCall'] : 0 ?></span>
                                </a>
                              </li>
                              <li onclick="tenderDetails('tender_status_tender_ThirdCall')">
                                <a href="javascript:void(0);">
                                  <span class="sub-card-label text-danger">Third Call </span>
                                  <span class="sub-card-label-vl"><?= (isset($tenderDetail['tender_status_tender_ThirdCall'])) ? $tenderDetail['tender_status_tender_ThirdCall'] : 0 ?></span>
                                </a>
                              </li>

                              <li onclick="tenderDetails('tender_status_tender_failed')">
                                <a href="javascript:void(0);">
                                  <span class="sub-card-label text-danger">Latest Call (Failed) </span>
                                  <span class="sub-card-label-vl"><?= (isset($tenderDetail['tender_status_tender_failed'])) ? $tenderDetail['tender_status_tender_failed'] : 0 ?></span>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title"><i class="fas fa-microscope"></i>Technical Evaluation (Out of Tender Floated)</h3>
                            <ul class="sub-card-devider">
                              <li>
                                <a href="javascript:void(0);" onclick="tenderDetails('technical_evaluation_completed')">
                                  <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                                  <span class="sub-card-label-vl"><?= $basicDetails['technical_evaluation_completed'] ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="tenderDetails('technical_evaluation_pending')">
                                  <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?></span>
                                  <span class="sub-card-label-vl"><?= $basicDetails['technical_evaluation_pending'] ?></span>
                                </a>
                              </li>

                              <li>
                                <a href="javascript:void(0);" onclick="tenderDetails('technical_evaluation_not_updated')">
                                  <span class="sub-card-label text-secondary">Not Updated</span>
                                  <span class="sub-card-label-vl"><?= $basicDetails['technical_evaluation_not_updated'] ?></span>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title"><i class="fas fa-calculator"></i>Financial Evaluation (Out of Tender Floated)</h3>
                            <ul class="sub-card-devider">
                              <li>
                                <a href="javascript:void(0);" onclick="tenderDetails('financial_evaluation_completed')">
                                  <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                                  <span class="sub-card-label-vl"><?= $basicDetails['financial_evaluation_completed'] ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="tenderDetails('financial_evaluation_pending')">
                                  <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?><small>(TE Completed)</small></span>
                                  <span class="sub-card-label-vl"><?= $basicDetails['financial_evaluation_pending'] ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="tenderDetails('financial_evaluation_pending_te_pendnig')">
                                  <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?><small>(TE Pending)</small></span>
                                  <span class="sub-card-label-vl"><?= $basicDetails['financial_evaluation_pending_te_pendnig'] ?></span>
                                </a>
                              </li>

                              <li>
                                <a href="javascript:void(0);" onclick="tenderDetails('financial_evaluation_not_updated')">
                                  <span class="sub-card-label text-secondary">Not Updated</span>
                                  <span class="sub-card-label-vl"><?= $basicDetails['financial_evaluation_not_updated'] ?></span>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title"><i class="fas fa-money-bill-wave"></i>Financial Sanction (Out of Tender Floated)</h3>
                            <ul class="sub-card-devider">
                              <li>
                                <a href="javascript:void(0);" onclick="tenderDetails('financial_sanction_completed')">
                                  <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                                  <span class="sub-card-label-vl"><?= $basicDetails['financial_sanction_completed'] ?>

                                    <small><?= (isset($basicDetails['financial_sanction_completed_amount']) && $basicDetails['financial_sanction_completed_amount'] > 0) ? convertToReadableFormatData($basicDetails['financial_sanction_completed_amount']) : 0 ?></small>

                                  </span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="tenderDetails('financial_sanction_pending')">
                                  <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?><small> (FE Completed)</small></span>
                                  <span class="sub-card-label-vl"><?= $basicDetails['financial_sanction_pending'] ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="tenderDetails('financial_sanction_pending_fe_pending')">
                                  <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?> <small>(FE Pending)</small></span>
                                  <span class="sub-card-label-vl"><?= $basicDetails['financial_sanction_pending_fe_pending'] ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="tenderDetails('financial_sanction_pending_Te_pending')">
                                  <span class="sub-card-label text-danger"><?= $this->lang->line('pending') ?> <small>(TE Pending)</small></span>
                                  <span class="sub-card-label-vl"><?= $basicDetails['financial_sanction_pending_Te_pending'] ?></span>
                                </a>
                              </li>

                              <li>
                                <a href="javascript:void(0);" onclick="tenderDetails('financial_sanction_not_updated')">
                                  <span class="sub-card-label text-secondary">Not Updated</span>
                                  <span class="sub-card-label-vl"><?= $basicDetails['financial_sanction_not_updated'] ?></span>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="header-title-tab">
                        <h2><i class="fa-solid fa-users"></i>Contractor Onboarding</h2>
                      </div>
                      <div class="row ">
                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title"><i class="fas fa-user-plus"></i>Contractor Onboarded</h3>
                            <ul class="sub-card-devider">
                              <li>
                                <a href="javascript:void(0);" onclick="workProcessPopup('vender_on_board_yes')">
                                  <span class="sub-card-label text-success"> <?= $this->lang->line('yes'); ?></span>
                                  <span class="sub-card-label-vl"><?= isset($workProcess['vendor_onboarded']) ? $workProcess['vendor_onboarded'] : 0; ?></span>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>

                        <!-- LOI status -->
                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title"><i class="fas fa-envelope-open-text"></i><?= $this->lang->line('LOI_Status') ?></h3>
                            <ul class="sub-card-devider">
                              <li>
                                <a href="javascript:void(0);" onclick="workProcessPopup('loi_issued_yes')">
                                  <span class="sub-card-label text-success"> <?= $this->lang->line('issued'); ?></span>
                                  <span class="sub-card-label-vl"><?= isset($workProcess['loi_issued_yes']) ? $workProcess['loi_issued_yes'] : 0; ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="workProcessPopup('loi_issued_awaiting')">
                                  <span class="sub-card-label text-danger"><?= $this->lang->line('pending'); ?></span>
                                  <span class="sub-card-label-vl"><?= isset($workProcess['loi_issued_awaiting']) ? $workProcess['loi_issued_awaiting'] : 0; ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="workProcessPopup('loi_not_updated')">
                                  <span class="sub-card-label text-secondary">Not Updated</span>
                                  <span class="sub-card-label-vl"><?= isset($workProcess['loi_not_updated']) ? $workProcess['loi_not_updated'] : 0; ?></span>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>
                        <!-- ./col -->


                        <!-- agreement status -->
                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title"><i class="fas fa-file-contract"></i>Agreement Status </h3>
                            <ul class="sub-card-devider">
                              <li>
                                <a href="javascript:void(0);" onclick="workProcessPopup('agreement_signed_yes')">
                                  <span class="sub-card-label text-success"> <?= $this->lang->line('yes'); ?></span>
                                  <span class="sub-card-label-vl"><?= isset($workProcess['agreement_signed_yes']) ? $workProcess['agreement_signed_yes'] : 0; ?><small><?= isset($workProcess['agreement_amount']) ? convertToReadableFormatData($workProcess['agreement_amount']) : 0; ?></small></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="workProcessPopup('agreement_signed_awaiting')">
                                  <span class="sub-card-label text-danger"><?= $this->lang->line('pending'); ?></span>
                                  <span class="sub-card-label-vl"><?= isset($workProcess['agreement_signed_awaiting']) ? $workProcess['agreement_signed_awaiting'] : 0; ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="workProcessPopup('agreement_not_updated')">
                                  <span class="sub-card-label text-secondary">Not Updated</span>
                                  <span class="sub-card-label-vl"><?= isset($workProcess['agreement_not_updated']) ? $workProcess['agreement_not_updated'] : 0; ?></span>
                                </a>
                              </li>

                            </ul>
                          </div>
                        </div>
                        <!-- ./col -->


                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title"><i class="fas fa-briefcase"></i><?= $this->lang->line('work_order') ?></h3>
                            <ul class="sub-card-devider">
                              <li>
                                <a href="javascript:void(0);" onclick="workProcessPopup('work_order_issued_yes')">
                                  <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                                  <span class="sub-card-label-vl"><?= isset($workProcess['work_order_issued_yes']) ? $workProcess['work_order_issued_yes'] : 0; ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="workProcessPopup('work_order_issued_awaiting')">
                                  <span class="sub-card-label text-danger"> <?= $this->lang->line('pending') ?></span>
                                  <span class="sub-card-label-vl"><?= isset($workProcess['work_order_issued_awaiting']) ? $workProcess['work_order_issued_awaiting'] : 0; ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="workProcessPopup('work_order_not_updated')">
                                  <span class="sub-card-label text-secondary">Not Updated</span>
                                  <span class="sub-card-label-vl"><?= isset($workProcess['work_order_not_updated']) ? $workProcess['work_order_not_updated'] : 0; ?></span>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>

                      </div>
                      <div class="header-title-tab">
                        <h2><i class="fa-solid fa-desktop"></i>Progress Monitoring</h2>
                      </div>
                      <div class="row ">
                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title"><i class="fas fa-project-diagram"></i><?= $this->lang->line('menu_project_plan') ?></h3>
                            <ul class="sub-card-devider">
                              <li>
                                <a href="javascript:void(0);" onclick="projectPlanData('projectplanCreated')">
                                  <span class="sub-card-label text-success">Created</span>
                                  <span class="sub-card-label-vl"><?= isset($projectPlanDetailsCreated) ? $projectPlanDetailsCreated : ''; ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="projectPlanData('projectPlanPending')">
                                  <span class="sub-card-label text-danger"> <?= $this->lang->line('pending') ?></span>
                                  <span class="sub-card-label-vl"><?= isset($projectPlanPending) ? $projectPlanPending : 0; ?></span>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>
                        <!-- ./col -->

                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title"><i class="fas fa-cogs"></i><?= $this->lang->line('implementation') ?></h3>
                            <ul class="sub-card-devider">
                              <li>
                                <a href="javascript:void(0);" onclick="workProcessPopup('implementation_yes')">
                                  <span class="sub-card-label text-success"><?= $this->lang->line('started'); ?></span>
                                  <span class="sub-card-label-vl"><?= isset($workProcess['implementation_yes']) ? $workProcess['implementation_yes'] : 0; ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="workProcessPopup('implementation_awaiting')">
                                  <span class="sub-card-label text-danger"><?= $this->lang->line('to_be_started'); ?></span>
                                  <span class="sub-card-label-vl"><?= isset($workProcess['implementation_awaiting']) ? $workProcess['implementation_awaiting'] : 0; ?></span>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>


                        <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title"><i class="fas fa-id-badge"></i>NOC's</h3>
                            <ul class="sub-card-devider">
                              <li>
                                <a href="javascript:void(0);">
                                  <span class="sub-card-label text-success">Projects Where NOC's Created</span>
                                  <span class="sub-card-label-vl"><?= isset($projectNocCounttWise->total_projects_with_noc) ? $projectNocCounttWise->total_projects_with_noc : 0; ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);">
                                  <span class="sub-card-label text-danger">NOC's Created</span>
                                  <span class="sub-card-label-vl"><?= isset($projectNocCounttWise->total_noc_created) ? $projectNocCounttWise->total_noc_created : 0; ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);">
                                  <span class="sub-card-label text-danger">NOC's Completed</span>
                                  <span class="sub-card-label-vl"><?= isset($projectNocCounttWise->total_noc_completed) ? $projectNocCounttWise->total_noc_completed : 0; ?></span>
                                </a>
                              </li>

                              <li>
                                <a href="javascript:void(0);">
                                  <span class="sub-card-label text-danger">NOC's Pending</span>
                                  <span class="sub-card-label-vl"><?= isset($projectNocCounttWise->total_noc_pending) ? $projectNocCounttWise->total_noc_pending : 0; ?></span>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>
                        <!-- ./col -->


                        <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title"><i class="fas fa-id-badge"></i><?= $this->lang->line('land_acquisition'); ?></h3>
                            <ul class="sub-card-devider">

                              <li>
                                <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_required_yes')">
                                  <span class="sub-card-label text-success"> <?= $this->lang->line('completed'); ?></span>
                                  <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_required_yes']) ? $landAcquisition['land_acquisition_required_yes'] : 0; ?></span>
                                </a>
                              </li>

                              <li>
                                <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_required_no')">
                                  <span class="sub-card-label text-danger"> <?= $this->lang->line('not_required'); ?></span>
                                  <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_required_no']) ? $landAcquisition['land_acquisition_required_no'] : 0; ?></span>
                                </a>
                              </li>

                              <li>
                                <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_status_started')">
                                  <span class="submenu-label"><?= $this->lang->line('started'); ?></span>
                                  <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_status_started']) ? $landAcquisition['land_acquisition_status_started'] : 0; ?></span>
                                </a>
                              </li>

                              <li>
                                <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_status_to_be_started')">
                                  <span class="submenu-label"><?= $this->lang->line('to_be_started'); ?></span>
                                  <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_status_to_be_started']) ? $landAcquisition['land_acquisition_status_to_be_started'] : 0; ?></span>
                                </a>
                              </li>

                              <li>
                                <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_status_pending_for_approval')">
                                  <span class="sub-card-label text-danger">Pending For Approval</span>
                                  <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_status_pending_for_approval']) ? $landAcquisition['land_acquisition_status_pending_for_approval'] : 0; ?></span>
                                </a>
                              </li>

                              <li>
                                <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_type_public')">
                                  <span class="submenu-label"><?= $this->lang->line('public'); ?></span>
                                  <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_type_public']) ? $landAcquisition['land_acquisition_type_public'] : 0; ?> (<?= isset($landAcquisition['land_acquisition_type_public_area']) ? number_format($landAcquisition['land_acquisition_type_public_area'], 2) : 0; ?> in Acres)</span>
                                </a>
                              </li>

                              <li>
                                <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_type_private')">
                                  <span class="submenu-label"><?= $this->lang->line('private'); ?></span>
                                  <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_type_private']) ? $landAcquisition['land_acquisition_type_private'] : 0; ?> (<?= isset($landAcquisition['land_acquisition_type_private_area']) ? number_format($landAcquisition['land_acquisition_type_private_area'], 2) : 0; ?> in Acres)</span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_type_both')">
                                  <span class="submenu-label"><?= $this->lang->line('both'); ?></span>
                                  <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_type_both']) ? $landAcquisition['land_acquisition_type_both'] : 0; ?> (<?= isset($landAcquisition['land_acquisition_type_both_area']) ? number_format($landAcquisition['land_acquisition_type_both_area'], 2) : 0; ?> in Acres)</span>
                                </a>
                              </li>

                              <!-- <li>
                                  <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_area_area')">
                                    <span class="submenu-label"><= $this->lang->line('area_acres'); ?></span>
                                    <span class="submenu-label-vl"><= isset($landAcquisition['land_acquisition_area_area']) ? $landAcquisition['land_acquisition_area_area'] : 0; ?></span>
                                  </a>
                                </li> -->

                              <li>
                                <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_area_amt')">
                                  <span class="submenu-label">LA <?= $this->lang->line('amount'); ?></span>
                                  <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_area_amt']) ? number_format($landAcquisition['land_acquisition_area_amt'] / 10000000, 2) : 0; ?> Cr.(<?= $landAcquisition['land_acquisition_area_amt_count'] ?>)</span>
                                </a>
                              </li>

                              <li>
                                <a href="javascript:void(0);" onclick="landAcqisitionPopup('land_acquisition_area_compensation_amt')">
                                  <span class="submenu-label"><?= $this->lang->line('compensation_amount'); ?></span>
                                  <span class="submenu-label-vl"><?= isset($landAcquisition['land_acquisition_area_compensation_amt']) ? number_format($landAcquisition['land_acquisition_area_compensation_amt'] / 10000000, 2) : 0; ?> Cr.(<?= $landAcquisition['land_acquisition_area_compensation_amt_count'] ?>)</span>
                                </a>
                              </li>

                            </ul>
                          </div>

                        </div>


                        <div class=" bg-skyblue">
                          <div class=" ">
                            <?php if (isset($categoryProjectArr) && !empty($categoryProjectArr)) {
                              $totalItems = count($categoryProjectArr);
                              foreach ($categoryProjectArr as $key => $category) { ?>
                                <?php if ($key % 6 == 0) { ?>
                                  <div class="row mt-4 d-none">
                                  <?php } ?>
                                  <div class="col" onclick="basicDetailsPopup('<?= $category->category_name ?>',<?= $category->project_category_id ?>)">
                                    <div class="category-card">
                                      <p><?= $category->category_name ?></p>
                                      <h3><?= $category->project_category_count ?></h3>
                                    </div>
                                  </div>
                                  <?php if ($key % 6 == 5 || $key == $totalItems - 1) { ?>
                                  </div>
                                <?php } ?>
                            <?php  }
                            } ?>

                            <div class="header-title-tab d-none">
                              <h2><?= $this->lang->line('financial_outlay') ?></h2>
                            </div>
                            <div class="row d-none">
                              <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 mb-2">
                                <div class="summary-card">
                                  <h3 class="summary-title"><?= $this->lang->line('department') ?></h3>
                                  <ul class="sub-card-devider">
                                    <li>
                                      <a href="javascript:void(0);" onclick="basicDetailsPopup('total_departments')">
                                        <span class="sub-card-label text-success"><?= $this->lang->line('sanctioned') ?></span>
                                        <span class="sub-card-label-vl"><?= (isset($fundingAgencyArr['department'])) ? convertToReadableFormatData($fundingAgencyArr['department']) : 0 ?></span>
                                      </a>
                                    </li>

                                    <li>
                                      <a href="javascript:void(0);">
                                        <span class="sub-card-label text-secondary"><?= $this->lang->line('finance_released') ?></span>
                                        <span class="sub-card-label-vl"><?= 0; ?></span>
                                      </a>
                                    </li>

                                    <li>
                                      <a href="javascript:void(0);">
                                        <span class="sub-card-label text-danger"> <?= $this->lang->line('finance_disbursed') ?></span>
                                        <span class="sub-card-label-vl"><?= 0; ?></span>
                                      </a>
                                    </li>
                                  </ul>
                                </div>
                              </div>
                              <!-- ./col -->
                              <?php
                              if (isset($fundingAgencyArr['donor_agency']) && !empty($fundingAgencyArr['donor_agency'])) {
                                foreach ($fundingAgencyArr['donor_agency'] as $ky => $agency) {  ?>

                                  <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 mb-2">
                                    <div class="summary-card">
                                      <h3 class="summary-title"><?= $agency['agency_name'] ?></h3>
                                      <ul class="sub-card-devider">
                                        <li>
                                          <a href="javascript:void(0);" onclick="funcdingAgenciesData('funcdingAgency','<?= $agency['agency_id'] ?>')">
                                            <span class="sub-card-label text-success"><?= $this->lang->line('sanctioned') ?></span>
                                            <span class="sub-card-label-vl"><?= convertToReadableFormatData($agency['agency_amount']) ?></span>
                                          </a>
                                        </li>

                                      </ul>
                                    </div>
                                  </div>
                              <?php   }
                              }
                              ?>
                              <!-- ./col -->




                            </div>
                          </div>


                        </div>
                      </div>


                      <div class="tender-progress-tab">
                        <div class="cs-dashboard-tab-warapper">
                          <div class="cs-tabs-navbar">
                            <ul class="nav nav-tabs" id="projectProgressMyTab" role="tablist">
                              <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="physicalProgress-tab" data-toggle="tab" data-target="#physicalProgress" type="button" role="tab" aria-controls="physicalProgress" aria-selected="true"><?= $this->lang->line('no_of_project_physical_progress') ?></button>
                              </li>
                              <li class="nav-item" role="presentation">
                                <button class="nav-link" id="physicalProgressdelay-tab" data-toggle="tab" data-target="#physicalProgressdelay" type="button" role="tab" aria-controls="physicalProgressdelay" aria-selected="true"><?= $this->lang->line('no_of_project_physical_progress_late') ?></button>
                              </li>
                            </ul>
                          </div>
                          <div class="tab-content p-2">
                            <div class="tab-pane fade show active" id="physicalProgress">
                              <!-- tendet status -->
                              <div class="tender__status__card mb-1">
                                <div class="summary-card cm-summary-card physical_summary__card cs__dashboard__progress">
                                  <h3 class="summary-title"><i class="fas fa-chart-line"></i>Physical Progress (Where contractor Onboarded)
                                    <div class="btn-toolbar btn__view__more">
                                      <button type="button" class="btn btn-info" id="viewMoreBtn">View More <i class="fas fa-arrow-right"></i></button>
                                    </div>
                                  </h3>
                                  <div class="cm-summary-card-body bg-white">
                                    <ul class="cm-list-dt progress__stats__list">
                                      <li class="work-not-started" onclick="physicalProgressPopup('not_started')">
                                        <span class="nivida-count"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->no_Progress : 0 ?></span>
                                        <span class="nivida-label">NO Progress</span>
                                      </li>
                                      <li class="work-progress__step__1" onclick="physicalProgressPopup('started_1_10')">
                                        <span class="nivida-count text-dark"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->progress_1_10 : 0 ?></span>
                                        <span class="nivida-label text-dark">1-10% </span>
                                      </li>
                                      <li class="work-progress__step__2" onclick="physicalProgressPopup('started_11_25')">
                                        <span class="nivida-count text-dark"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->progress_11_25 : 0 ?></span>
                                        <span class="nivida-label text-dark">11-25% </span>
                                      </li>
                                      <li class="work-progress__step__3" onclick="physicalProgressPopup('started_26_50')">
                                        <span class="nivida-count text-dark"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->progress_26_50 : 0 ?></span>
                                        <span class="nivida-label text-dark">26-50% </span>
                                      </li>
                                      <li class="work-progress__step__4" onclick="physicalProgressPopup('started_51_75')">
                                        <span class="nivida-count text-dark"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->progress_51_75 : 0 ?></span>
                                        <span class="nivida-label text-dark">51-75% </span>
                                      </li>
                                      <li class="work-progress__step__5" onclick="physicalProgressPopup('started_76_99')">
                                        <span class="nivida-count"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->progress_76_99 : 0 ?></span>
                                        <span class="nivida-label">76-99% </span>
                                      </li>
                                      <li class="work-progress__step__completed" onclick="physicalProgressPopup('completed')">
                                        <span class="nivida-count"><?= (isset($projectProgresspercentWise) && !empty($projectProgresspercentWise)) ? $projectProgresspercentWise->progress_100 : 0 ?></span>
                                        <span class="nivida-label">100%</span>
                                      </li>
                                    </ul>

                                  </div>
                                </div>
                                <div class="tender-report-data" id="onClickViewMoreToShow" style="display: none; margin-top: 15px;">
                                  <div class="table-responsive table-grid-view reports__table__list" id="updateDepartmentWiseProgressDataa">

                                  </div>
                                </div>
                              </div>
                            </div>

                            <div class="tab-pane fade" id="physicalProgressdelay">
                              <div class="tender__status__card project-progress-delay mb-1">
                                <div class="summary-card cm-summary-card physical_summary__card cs__dashboard__progress">
                                  <h3 class="summary-title"><i class="fas fa-chart-line"></i>Physical Progress (Where contractor Onboarded)
                                    <div class="btn-toolbar btn__view__more">
                                      <button type="button" class="btn btn-info" id="viewMoreBtnDelay">View More <i class="fas fa-arrow-right"></i></button>
                                    </div>
                                  </h3>
                                  <div class="cm-summary-card-body bg-white">
                                    <ul class="cm-list-dt progress__stats__list delaydatacards">
                                      <li class="work-not-started" onclick="physicalProgressPopup('no_difference')">
                                        <span class="nivida-count"><?= (isset($projectdelayaProgresspercent) && !empty($projectdelayaProgresspercent)) ? $projectdelayaProgresspercent->no_difference : 0 ?></span>
                                        <span class="nivida-label">On Track</span>
                                      </li>
                                      <li class="work-progress__step__1" onclick="physicalProgressPopup('diff_1_10')">
                                        <span class="nivida-count text-dark"><?= (isset($projectdelayaProgresspercent) && !empty($projectdelayaProgresspercent)) ? $projectdelayaProgresspercent->diff_1_10 : 0 ?></span>
                                        <span class="nivida-label text-dark">1-10% </span>
                                      </li>
                                      <li class="work-progress__step__2" onclick="physicalProgressPopup('diff_11_25')">
                                        <span class="nivida-count text-dark"><?= (isset($projectdelayaProgresspercent) && !empty($projectdelayaProgresspercent)) ? $projectdelayaProgresspercent->diff_11_25 : 0 ?></span>
                                        <span class="nivida-label text-dark">11-25% </span>
                                      </li>
                                      <li class="work-progress__step__3" onclick="physicalProgressPopup('diff_26_50')">
                                        <span class="nivida-count text-dark"><?= (isset($projectdelayaProgresspercent) && !empty($projectdelayaProgresspercent)) ? $projectdelayaProgresspercent->diff_26_50 : 0 ?></span>
                                        <span class="nivida-label text-dark">26-50% </span>
                                      </li>
                                      <li class="work-progress__step__4" onclick="physicalProgressPopup('diff_51_75')">
                                        <span class="nivida-count text-dark"><?= (isset($projectdelayaProgresspercent) && !empty($projectdelayaProgresspercent)) ? $projectdelayaProgresspercent->diff_51_75 : 0 ?></span>
                                        <span class="nivida-label text-dark">51-75% </span>
                                      </li>
                                      <li class="work-progress__step__5" onclick="physicalProgressPopup('diff_76_100')">
                                        <span class="nivida-count"><?= (isset($projectdelayaProgresspercent) && !empty($projectdelayaProgresspercent)) ? $projectdelayaProgresspercent->diff_76_100 : 0 ?></span>
                                        <span class="nivida-label">76-100% </span>
                                      </li>
                                      <!-- <li class="work-progress__step__completed" onclick="physicalProgressPopup('diff_0_100')">
                                        <span class="nivida-count"><= (isset($projectdelayaProgresspercent) && !empty($projectdelayaProgresspercent)) ? $projectdelayaProgresspercent->diff_0_100 : 0 ?></span>
                                        <span class="nivida-label">100%</span>
                                      </li> -->
                                    </ul>

                                  </div>
                                </div>
                                <div class="tender-report-data" id="onClickViewMoreToShowdelay" style="display: none; margin-top: 15px;">
                                  <div class="table-responsive table-grid-view reports__table__list" id="updateDepartmentWisedelayProgressDataa">

                                  </div>
                                </div>
                              </div>
                            </div>
                            <!-- ./physicalProgressdelay -->
                          </div>
                        </div>
                      </div>




                      <div class="anlytics-dashboard d-none">
                        <div class="header-title-tab">
                          <h2><i class="fa-solid fa-desktop"></i>Task And Activity Monitoring
                            <span class="toggle-accordian-btn stretched-link" id="anlyticsDashboardBtn">
                              <i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span>
                          </h2>
                        </div>
                        <div class="card-hide">
                          <div class="row d-none" id="visualization">
                            <div class="details-card-view graph-view-card col-md-12">
                              <div class="card simastha-card-light mb-3">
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
                                        <div class="card-body ">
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
                                  <div class="grid-container grid-container--fit d-flex">
                                    <div class="grid-element col-md-6" style="display:block;">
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
                                    <div class="grid-element col-md-6" style="padding-left: 16px; padding-right: 0px;">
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
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>



                  <div class="tab-pane fade" id="departmentTab" role="tabpanel" aria-labelledby="department-tab">
                    <div class="card shadow-none rounded-4 m-2 simastha-card">
                      <div class="card-body p-2">
                        <div class="accordion filter-accordian dark-accordian-title" id="tabAccordianView">
                          <a class="accordian-btn" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseFilterCountTabsView"
                            aria-expanded="true" aria-controls="collapseFilterCountTabsView">
                            <i class="bi bi-table"></i>
                            <span>Department Wise Summary</span>
                          </a>
                          <div id="collapseFilterCountTabsView" class="collapse show" aria-labelledby="headingFilterCount"
                            data-parent="#tabAccordianView">
                            <div class="filter-accordian-content pt-2 ">
                              <div class="table-view-tab">
                                <table class="table table-responsive inner-tab-table px-2 mb-0">
                                  <thead>
                                    <tr>
                                      <th scope="col" style="width: 23%;">
                                        <div class="tbl-card">
                                          <p>Department Name</p>
                                        </div>
                                      </th>
                                      <th scope="col">
                                        <div class="tbl-card">
                                          <p>Total Project Proposed</p>
                                        </div>
                                      </th>
                                      <th scope="col">
                                        <div class="tbl-card">
                                          <p>Total Project Sanctioned</p>
                                        </div>
                                      </th>
                                      <th scope="col">
                                        <div class="tbl-card">
                                          <p>Technical Sanction Pending</p>
                                        </div>
                                      </th>
                                      <th scope="col">
                                        <div class="tbl-card">
                                          <p>Administrative Approval Pending</p>
                                        </div>
                                      </th>
                                      <th scope="col">
                                        <div class="tbl-card">
                                          <p>Tender Pending</p>
                                        </div>
                                      </th>
                                      <th scope="col">
                                        <div class="tbl-card">
                                          <p>Work Order Pending</p>
                                        </div>
                                      </th>

                                    </tr>
                                  </thead>
                                  <?php if (isset($departmentWiseDataList) && !empty($departmentWiseDataList)) {
                                    foreach ($departmentWiseDataList as $dkey => $department) { ?>
                                      <tbody style="top:<?= $dkey + 1 ?>0px">

                                        <tr>

                                          <td scope="row"><?= $department->agency_name ?></td>

                                          <!-- <td <//?php if ($department->totalProjectCnt > 0) { ?>onclick="departmentWiseData('Total_Project_Proposed','</?= $department->agency_id ?>')" style="cursor:pointer;" </?php } ?>></?= $department->totalProjectCnt ?></td> -->
                                          <td><?= $department->totalProjectCnt ?></td>

                                          <td <?php if ($department->totalSanctionProject > 0) { ?> onclick="departmentWiseData('Total_Project_Sanctioned','<?= $department->agency_id ?>')" style="cursor:pointer;" <?php } ?>><?= $department->totalSanctionProject ?></td>

                                          <td <?php if ($department->technicalPending > 0) { ?> onclick="departmentWiseData('Technical_Sanction_Pending','<?= $department->agency_id ?>')" style="cursor:pointer;" <?php } ?>><?= $department->technicalPending ?></td>

                                          <td <?php if ($department->totalAAPending > 0) { ?> onclick="departmentWiseData('Administrative_Approval_Pending','<?= $department->agency_id ?>')" style="cursor:pointer;" <?php } ?>><?= $department->totalAAPending ?></td>

                                          <td <?php if ($department->tenderPending > 0) { ?> onclick="departmentWiseData('Tender_Pending','<?= $department->agency_id ?>')" style="cursor:pointer;" <?php } ?>><?= $department->tenderPending ?></td>

                                          <td <?php if ($department->workOrderPending > 0) { ?> onclick="departmentWiseData('Work_Order_Pending','<?= $department->agency_id ?>')" style="cursor:pointer;" <?php } ?>><?= $department->workOrderPending ?></td>

                                        </tr>

                                      </tbody>
                                    <?php  }
                                  } else { ?>
                                    <tbody style="top:10px">
                                      <tr>
                                        <th scope="row"></th>
                                        <td></td>
                                        <td></td>
                                        <td> <?= $this->lang->line('no'); ?> record found!</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                      </tr>
                                    </tbody>
                                  <?php } ?>
                                </table>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">

                    <div class="tender-details-tab p-2">
                      <div class="row">
                        <div class="col mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title"><?= $this->lang->line('technical_sanction') ?></h3>
                            <ul class="sub-card-devider">
                              <li>
                                <a href="javascript:void(0);">
                                  <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                                  <span class="sub-card-label-vl"><?= (isset($tenderDetail['technical_sanction_complete'])) ? $tenderDetail['technical_sanction_complete'] : 0 ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);">
                                  <span class="sub-card-label text-orange"> <?= $this->lang->line('pending') ?></span>
                                  <span class="sub-card-label-vl"><?= (isset($tenderDetail['technical_sanction_pending'])) ? $tenderDetail['technical_sanction_pending'] : 0 ?></span>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>
                        <!-- ./col -->
                        <div class="col mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title"><?= $this->lang->line('administrative_approval') ?></h3>
                            <ul class="sub-card-devider">
                              <li>
                                <a href="javascript:void(0);">
                                  <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                                  <span class="sub-card-label-vl"><?= (isset($tenderDetail['administrative_sanction_complete'])) ? $tenderDetail['administrative_sanction_complete'] : 0 ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);">
                                  <span class="sub-card-label text-orange"> <?= $this->lang->line('pending') ?></span>
                                  <span class="sub-card-label-vl"><?= (isset($tenderDetail['administrative_sanction_pendnig'])) ? $tenderDetail['administrative_sanction_pendnig'] : 0 ?></span>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>
                        <!-- ./col -->
                        <div class="col mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title">Tender Published</h3>
                            <ul class="sub-card-devider">
                              <li>
                                <a href="javascript:void(0);">
                                  <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                                  <span class="sub-card-label-vl"><?= (isset($tenderDetail['tender_status_total_tenders'])) ? $tenderDetail['tender_status_total_tenders'] : 0 ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);">
                                  <span class="sub-card-label text-orange"> <?= $this->lang->line('pending') ?></span>
                                  <span class="sub-card-label-vl"><?= (isset($tenderDetail['tender_status_tender_pending'])) ? $tenderDetail['tender_status_tender_pending'] : 0 ?></span>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>
                        <!-- ./col -->
                        <div class="col mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title">Technical Evaluation</h3>
                            <ul class="sub-card-devider">
                              <li>
                                <a href="javascript:void(0);">
                                  <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                                  <span class="sub-card-label-vl"><?= (isset($tenderDetail['technical_evaluation_complete'])) ? $tenderDetail['technical_evaluation_complete'] : 0 ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);">
                                  <span class="sub-card-label text-orange"> <?= $this->lang->line('pending') ?></span>
                                  <span class="sub-card-label-vl"><?= (isset($tenderDetail['technical_evaluation_pending'])) ? $tenderDetail['technical_evaluation_pending'] : 0 ?></span>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>
                        <!-- ./col -->
                        <div class="col mb-2">
                          <div class="summary-card">
                            <h3 class="summary-title">Financial Evaluation</h3>
                            <ul class="sub-card-devider">
                              <li>
                                <a href="javascript:void(0);">
                                  <span class="sub-card-label text-success"><?= $this->lang->line('completed') ?></span>
                                  <span class="sub-card-label-vl"><?= (isset($tenderDetail['financial_evaluation_complete'])) ? $tenderDetail['financial_evaluation_complete'] : 0 ?></span>
                                </a>
                              </li>
                              <li>
                                <a href="javascript:void(0);">
                                  <span class="sub-card-label text-orange"> <?= $this->lang->line('pending') ?></span>
                                  <span class="sub-card-label-vl"><?= (isset($tenderDetail['financial_evaluation_pending'])) ? $tenderDetail['financial_evaluation_pending'] : 0 ?></span>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>
                        <!-- ./col -->
                      </div>

                      <div class="card shadow-none rounded-4 mb-1 simastha-card bg-light">
                        <div class="card-body p-2">
                          <div class="accordion filter-accordian dark-accordian-title" id="tabAccordianViewReport">
                            <a class="accordian-btn" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseFilterCountTabsViewReport"
                              aria-expanded="true" aria-controls="collapseFilterCountTabsViewReport">
                              <i class="bi bi-table"></i>
                              <span>Tender Summary</span>
                            </a>
                            <div id="collapseFilterCountTabsViewReport" class="collapse show" aria-labelledby="headingFilterCount"
                              data-parent="#tabAccordianViewReport">
                              <div class="filter-accordian-content pt-2 bg-white px-2">
                                <div class="counter-dashboard-card form-layout">
                                  <div class="table-grid-view">
                                    <div class="table-responsive">
                                      <table id="tendersummary" class="table table-hover table-bordered">
                                        <thead>
                                          <tr>
                                            <th>Sr No.</th>
                                            <th>Department Name </th>
                                            <th>Project Name</th>
                                            <th>Published date</th>
                                            <th>Technical Evaluation</th>
                                            <th>Financial Evaluation</th>
                                            <th>Financial Sanction</th>
                                            <th>Tender Calls</th>
                                            <th>Status</th>
                                          </tr>
                                        </thead>
                                        <tbody>
                                          <?php if (!empty($tenderPublished)) {
                                            $i = 1;
                                            foreach ($tenderPublished as $tenderPubData) {
                                              $status = $tenderPubData->tender_successful;
                                              $badgeClass = ($status == 0) ? "badge-soft-danger" : (($status == 1) ? "badge-soft-success" : (($status == 2) ? "badge-soft-warning" : "badge-soft-secondary"));

                                              $statusText = ($status == 0) ? "No" : (($status == 1) ? "Yes" : (($status == 2) ? "In Progress" : ""));
                                          ?>
                                              <tr>
                                                <td><?= $i; ?></td>

                                                <td><?= $tenderPubData->department_name; ?></td>
                                                <td><a class="tbl-text-link" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($tenderPubData->newProjectIDforall)) ?>" target="_blank"><?= $tenderPubData->project_title; ?></a></td>

                                                <td><?= !empty($tenderPubData->tender_published_date) ? date('d-m-Y', strtotime($tenderPubData->tender_published_date)) : ''; ?></td>
                                                <td>
                                                  <?= isset($tenderPubData->technical_evaluation) && $tenderPubData->technical_evaluation !== ''
                                                    ? ($tenderPubData->technical_evaluation == 1 ? 'Yes' : ($tenderPubData->technical_evaluation == 0 ? 'No' : '-'))
                                                    : '-';
                                                  ?>
                                                </td>
                                                <td>
                                                  <?= isset($tenderPubData->financial_evaluation) && $tenderPubData->financial_evaluation !== ''
                                                    ? ($tenderPubData->financial_evaluation == 1 ? 'Yes' : ($tenderPubData->financial_evaluation == 0 ? 'No' : '-'))
                                                    : '-';
                                                  ?>
                                                </td>
                                                <td>
                                                  <?= isset($tenderPubData->financial_sanction) && $tenderPubData->financial_sanction !== ''
                                                    ? ($tenderPubData->financial_sanction == 1 ? 'Yes' : ($tenderPubData->financial_sanction == 0 ? 'No' : '-'))
                                                    : '-';
                                                  ?>
                                                </td>


                                                <td><a href="javascript:void(0);" onclick="tendercallPopup(<?= $tenderPubData->project_id; ?>)"><?= $tenderPubData->cntCall; ?></a></td><!-- data-target="#tenderModal" data-toggle="modal"-->
                                                <td>
                                                  <?php
                                                  $status = "";
                                                  $textClass = ""; // Define text class variable

                                                  if ($tenderPubData->cntCall == 0) {
                                                    $status = "Not Started";
                                                    $textClass = "text-muted"; // Gray color
                                                  } else {
                                                    if ($tenderPubData->tender_successful == 0) {
                                                      $status = "Failed";
                                                      $textClass = "text-danger"; // Red color
                                                    } elseif ($tenderPubData->tender_successful == 1) {
                                                      $status = "Successfull on " . date('d-m-Y', strtotime($tenderPubData->updated_on));
                                                      $textClass = "text-success"; // Green color
                                                    } elseif ($tenderPubData->tender_successful == 2) {
                                                      $status = "In Process";
                                                      $textClass = "text-dark"; // Black color
                                                    }
                                                  }
                                                  ?>
                                                  <div class="status">
                                                    <span class="<?= $textClass; ?>"><?= $status; ?></span>
                                                  </div>
                                                </td>
                                              </tr>
                                            <?php $i++;
                                            }
                                          } else { ?>
                                            <!-- <tr>
                                    <td colspan="9" class="text-center text-muted">  <?= $this->lang->line('no'); ?> data available</td>
                                </tr> -->
                                          <?php } ?>

                                        </tbody>
                                      </table>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>


                    </div>



                  </div>

                  <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                    <div class="project-plan-tab p-2">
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

                  </div>

                  <div class="tab-pane fade" id="maps" role="tabpanel" aria-labelledby="maps-tab">
                    <div class="map-tab-panel p-2">
                      <div class="filter-area-box form-layout form-group-label">
                        <div class="row">
                          <div class="col-lg-6 col-xl-6 col-sm-8">
                            <div class="form-group">
                              <label for="project_id_map">Projects</label>
                              <select class="form-select form-control" id="project_id_map" name="project_id_map" aria-label="Default select example">
                                <!-- <option value="0" data-id="<?= encrypt('0') ?>">All Projects</option> -->
                                <?php
                                if (!empty($project_list)) {
                                  foreach ($project_list as $proVal) {
                                    if ($proVal->project_status != 1) {
                                      continue;
                                    } ?>
                                    <option value="<?= $proVal->project_id; ?>" data-id="<?= encrypt($proVal->project_id) ?>"><?= $proVal->project_title; ?></option>
                                <?php }
                                } ?>
                              </select>
                            </div>
                          </div>
                          <!-- ./col -->
                          <!-- <div class="col-lg-3 col-sm-4 col-12">
                        <div class="form-group btn-toolbar filter-form-btn">
                          <button type="button" class="btn btn-primary btn-submit">Submit</button>
                          <button type="button" class="btn btn-secondary btn-cancel">Cancel</button>
                        </div>
                      </div> -->
                        </div>
                      </div>
                      <div class="map-view-area" id="googleMap"> </div>
                    </div>

                  </div>
                </div>
                <!-- ./tabscontent -->
              </div>

            </div>
          </div>
        </div>


      </div>
    </div>
  </main>



  <!-- Basic Details Popu-->
  <div id="listingModal" class="modal fade simastha-modal" role="dialog">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="headingpopup">Total Department</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <!-- <button onclick="exportPopupTable('PopupTableBasicDetailsTbl','BasicDetails')">Export Table</button> -->
        </div>
        <div class="modal-body">
        </div>
      </div>
    </div>
  </div>
  <!-- end Basic Details Popup-->

  <!-- Basic Details departmentAndAgency Popu-->
  <div id="listingModaldepartment_agenxy" class="modal fade simastha-modal" role="dialog">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="headingpopup">Project List</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>


        </div>
        <div class="modal-body">
        </div>
      </div>
    </div>
  </div>
  <!-- end Basic Details departmentAndAgency Popup-->

  <!-- Land Acquistion Details-->
  <div id="listingModal2" class="modal fade simastha-modal" role="dialog">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Land Acquisition Details </h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <!-- <button onclick="exportPopupTable('PopupTableLandAcquisitionTbl','LandAcquisition')">Export Table</button> -->
        </div>
        <div class="modal-body">
        </div>
      </div>
    </div>
  </div>
  <!-- end Land Acquistion Details-->

  <!-- Technical Administrative-->
  <div id="listingModal3" class="modal fade simastha-modal" role="dialog">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Technical Administrative Details </h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <!-- <button onclick="exportPopupTable('PopupTableTechnicalAdministrativeTbl','TechnicalAdministrative')">Export Table</button> -->
        </div>
        <div class="modal-body">
        </div>
      </div>
    </div>
  </div>
  <!-- end Land Acquistion Details-->

  <!--   work process -->
  <div id="listingModal4" class="modal fade simastha-modal" role="dialog">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Work Process Details </h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <!-- <button onclick="exportPopupTable('PopupTableWorkProcessTbl','WorkProcess')">Export Table</button> -->
        </div>
        <div class="modal-body">
        </div>
      </div>
    </div>
  </div>

  <div class="modal-overlay countdown-modal" id="mobileModel" style="display:none;">
    <div class="modal-box">
      <div class="modal-box-dt">
        <h2 class="countdown-title">Welcome to Simhasth 2028</h2>
        <p>Please verify your mobile number for <span class="whts-app"><i class="fa-brands fa-whatsapp"></i> WhatsApp</span> notification</p>
        <div class="input-group-icon">
          <input type="text" class="form-control numeric readonly" readonly name="user_mobile" id="user_mobile" value="<?= $this->session->userdata('cv_user_mobile') ?>" />
          <a href="javascript:void(0);" class="edit-icon"><i class="fa-solid fa-pen-to-square"></i></a>
        </div>
        <span class='invalid-feedback' id="err_user_mobile"></span>
        <a href="javascript:void(0);" id="updateMobileNumber" class="btn btn-info mt-3">Yes, This is my WhatsApp number</a>
      </div>
      <span class="close-btn" id="closeModal" title="Close">
        <i class="fas fa-times"></i>
      </span>
    </div>
  </div>
  <!-- end work process-->

  <!-- Tener Call popup-->

  <div id="tenderModal" class="modal fade simastha-modal" role="dialog">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Tender Details </h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>

        </div>
        <div class="modal-body">
        </div>
      </div>
    </div>
  </div>
  <!-- end tender call popup-->

  <!-- Project Approval Popup-->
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
  <!-- end Project Approval Popup-->

  <!--   Dpr -->
  <div id="listingModal5" class="modal fade simastha-modal" role="dialog">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">DPR Details </h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
        </div>
      </div>
    </div>
  </div>
  <!-- end Dpr-->
  <div class="modal simastha-modal fade" id="dynamicModal" tabindex="-1" role="dialog" aria-labelledby="dynamicModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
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


  <!-- Reusable Modal -->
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


  <!-- app button -->
   <div class="hero__icon-float" aria-hidden="true">
        <a href="https://www.simhasthpmis.mp.gov.in/apppages" target=_blank><img src="https://www.simhasthpmis.mp.gov.in/new_assets/images/app-icon.png" alt=""></a>
        <p>Download App</p>
    </div>
   <!-- app button end -->


  <?php $this->load->view('common/dashfooter'); ?>
  <?php $this->load->view('common/dashfoot'); ?>

  <!-- DataTables JS -->
  <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
  <!-- DataTables Buttons extension -->
  <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
  <!-- Chart JS -->
  <script src="<?= base_url('new_assets/chartJs/highcharts-gantt.js'); ?>"></script>
  <script src="https://code.highcharts.com/modules/heatmap.js"></script>
  <script src="https://code.highcharts.com/modules/treemap.js"></script>
  <script src="<?= base_url('new_assets/chartJs/exporting.js'); ?>"></script>
  <script src="<?= base_url('new_assets/chartJs/accessibility.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/custom-theme.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/select2.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/glightbox.min.js'); ?>"></script>
  <!-- Owl Carousel JS -->
  <script src="<?= base_url('new_assets/js/owl.carousel.min.js'); ?>"></script>

  <script>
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



    $(document).ready(function() {
      // Initialize Owl Carousel
      var $photoSlider = $("#photoSliderView");
      $photoSlider.owlCarousel({
        loop: true,
        margin: 15,
        nav: true,
        dots: false,
        autoplay: false,
        autoplayTimeout: 3000,
        autoplayHoverPause: true,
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

      $('a[data-toggle="tab"]').on('shown.bs.tab', function() {
        $photoSlider.trigger('refresh.owl.carousel');
      });

      $('a[data-toggle="tab"]').on('hide.bs.tab', function() {
        $photoSlider.trigger('stop.owl.autoplay');
      });

      $('a[data-toggle="tab"]').on('shown.bs.tab', function() {
        $photoSlider.trigger('play.owl.autoplay', [3000]);
      });
    });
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

  <!-- <//?php $this->load->view('delayMonitoringDashboardJs'); ?> -->

  <script>
    $(document).on("click", "#viewMoreBtn", function() {
      let $btn = $(this);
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
      var cost_range = $('#cost_range').val();
      // var project_id = $("#project_id option:selected").val();
      $.ajax({
        type: "POST",
        async: false,
        url: '<?= base_url('dashboard/getdepartmentWiseProjedtProgressData'); ?>',
        data: {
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
          cost_range: cost_range
        },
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
      var cost_range = $('#cost_range').val();
      // var project_id = $("#project_id option:selected").val();
      $.ajax({
        type: "POST",
        async: false,
        url: '<?= base_url('dashboard/getdepartmentWiseProjectDelayProgressData'); ?>',
        data: {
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
          cost_range: cost_range
        },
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
          $('#listingModal .modal-body').html(response);
          $('#headingpopup').html(headingPopup);
          $('#listingModal').modal('show');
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
  </script>

  <script>
    $(document).ready(function() {
      // getGraphRecordData();
      // heat_chart_dataByProject();
      var is_mobile_updated = '<?= $this->session->userdata('is_mobile_updated') ?>';

      if (is_mobile_updated == '0') {
        $('#mobileModel').show();
      }
      $('#closeModal').on('click', function() {
        $('#mobileModel').hide();
      });
    });
  </script>
  <script>
    $(document).ready(function() {
      if (window.innerWidth < 991.98) {

        $(document).on('click touchstart', '.multiselect-container .form-check-label', function(e) {
          e.preventDefault(); // stop label-triggered checkbox selection
        });
      }
    });
  </script>
  <script>
    $(document).ready(function() {
      // const $sidebar = ;
      // const $toggleIcon = ;


      // Toggle sidebar


      // Submenu open
      // Hide all submenus initially
      $('.submenu').hide();



      // Optional: submenu item active highlight

      //Multiple select checkbox
      const dropdownConfigs = {
        '#department_id': '--Select--',
        '#is_critical': '--Select--',
        '#project_id': '--Select--',
        '#project_category_id': '--Select--',
        '#project_districts_id': '--Select--',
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
    });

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
  </script>

  <script>
    var markers = [];
    var zoomin = 10;
    var state_center = {
      lat: 23.1829,
      lng: 75.7682
    };

    var baseUrl = 'https://simhasthpmis.in/';

    function myMap(kmlUrls = []) {
      if (kmlUrls.length == 0) {
        var mplocation = {
          location_data: 'Madhya_Pradesh.kml'
        };
        var ujjainlocation = {
          location_data: 'Ujjain2.kml'
        };
        kmlUrls.push(mplocation);
        kmlUrls.push(ujjainlocation);
      }


      const map = new google.maps.Map(document.getElementById("googleMap"), {
        zoom: parseInt(zoomin),
        center: state_center,
        mapTypeId: 'satellite',
        styles: [{
          "featureType": "road",
          "stylers": [{
            "visibility": "off"
          }]
        }]
      });

      // Add markers.ready
      if (markers.length > 0) {
        $.each(markers, function(i, v) {
          if (v.lat && v.long) {
            new google.maps.Marker({
              position: {
                lat: parseFloat(v.lat),
                lng: parseFloat(v.long)
              },
              map,
              title: v.name,
              icon: v.icon,
            });
          }
        });
      }

      // Add KML layers
      if (kmlUrls.length > 0) {
        var i = 1;
        kmlUrls.forEach(function(urls, index) {

          // var kmlLayer = new google.maps.KmlLayer({
          //   url: baseUrl + 'uploads/location_document/' + urls.location_data,
          //   suppressInfoWindows: true,
          //   preserveViewport: true
          // });

          // google.maps.event.addListenerOnce(kmlLayer, 'status_changed', function() {
          //     const status = kmlLayer.getStatus();
          //     console.log('KML Status Code:', status);
          //     if (status === google.maps.KmlLayerStatus.OK) {
          //       kmlLayer.setMap(map);
          //     } else {
          //       kmlLayer.setMap(null);
          //     }
          // });


          // kmlLayer.addListener('status_changed', function() {
          //   console.log(' is this working')
          //   const status = kmlLayer.getStatus();
          //   if (status === google.maps.KmlLayerStatus.OK) {
          //     // Only show on map if KML is valid
          //     kmlLayer.setMap(map);
          //   } else {
          //     console.warn('KML failed to load. Status:', status);
          //     kmlLayer.setMap(null); // Ensure it’s not displayed
          //   }
          // });
          // var kmlurlupdate ='<//?=base_url("KmlController/serve/")''
          if (i < 26) {
            console.log(baseUrl + 'uploads/location_document/' + urls.location_data, ' location')
            var kmlLayer = new google.maps.KmlLayer({
              url: baseUrl + 'uploads/location_document/' + urls.location_data,
              suppressInfoWindows: true,
              preserveViewport: true,
              map: map
            });
            kmlLayer.addListener('status_changed', function() {
              const status = kmlLayer.getStatus();
              console.log('KML Status Code:', status);
            });

          };
          i++;
          // google.maps.event.addListener(kmlLayer, 'click', function(event) {
          //   Show tooltip using featureData.name or description
          //   const content = `
          //     <div style="min-width: 200px;">
          //       <strong>${event.featureData.name || 'No name'}</strong><br>
          //       ${event.featureData.description || ''}
          //     </div>
          //   `;
          //   infoWindow.setContent(content);
          //   infoWindow.setPosition(event.latLng);
          //   infoWindow.open(map);

          //   if (urls.project_id != null && urls.project_id !== undefined) {
          //     setTimeout(() => {
          //       window.open('<//?=base_url("dashboard/dashboardreporting?project_id=' + urls.project_id")?>', '_blank');
          //     }, 100); // wait 2 sec before redirect to let user see tooltip
          //   }
          // });

        });
      }
    }
  </script>
  <!-- <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDK-6q96DCyyr5qidA5Dih_Pv_y0yucE9Y&callback=myMap" async defer></script> -->

  <script>
    new DataTable('#tendersummary');
    $(document).ready(function() {
      // waitForGoogleMapsAndInit(); // start polling

      // setTimeout(() => {
      //   myMap()
      // }, 1000);
      // setTimeout(() => {
      //   projectTimelineChart('<//?= json_encode($projectPhysicalProgress) ?>')
      // }, 1000);

      // $('#department_id').select2({
      //   allowClear: true,
      //   selectOnClose: false,
      //   search: false,
      //   placeholder: "All Department",
      // });
      // $('#department_id > option').prop('selected', 'selected').trigger("change");
      // $('#tendersummary').DataTable();

    });

    // function waitForGoogleMapsAndInit() {
    //     if (typeof google !== "undefined" && google.maps) {
    //       console.log(' avlok pachouri is here to myMap function ke pass')
    //       myMap();
    //     } else {
    //       console.log("Waiting for Google Maps...");
    //       setTimeout(waitForGoogleMapsAndInit, 300);
    //     }
    //   }
  </script>
  <script>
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

    function basicDetailsPopup(whichpopup, projectCategoryId = '') {
      loader(1);
      console.log(whichpopup, ' whichpopup')
      console.log(projectCategoryId, ' projectCategoryId')
      var project_id = $("#project_id option:selected").val();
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

      let headingPopup = "";
      if (whichpopup == 'total_departments') {
        headingPopup = 'Total Department';
      } else if (whichpopup == 'total_agencies') {
        headingPopup = 'Total Executing Agency';
      } else if (whichpopup == 'total_executing_departments') {
        headingPopup = 'Total Executing Departments';
      } else if (whichpopup == 'total_projects' || whichpopup == 'total_projects_amout') {
        headingPopup = 'Total Projects';
      } else if (whichpopup == 'total_critical_projects') {
        headingPopup = 'Total Critical Projects';
      } else if (project_category != '') {
        headingPopup = whichpopup + " Category";
      } else if (whichpopup == 'dpr_completed') {
        headingPopup = 'DPR Completed';
      } else if (whichpopup == 'dpr_pending') {
        headingPopup = 'DPR Pending';
      } else if (whichpopup == 'tender_without_dpr') {
        headingPopup = 'Tender Without DPR';
      } else if (whichpopup == 'dpr_not_required') {
        headingPopup = 'DPR Not Required';
      } else if (whichpopup == 'total_projects_amout') {
        headingPopup = 'Summary of Project Cost';
      } else if (whichpopup == 'simhasth_fund_project') {
        headingPopup = 'Simhasth Funded Project';
      } else if (whichpopup == 'departments_fund_project') {
        headingPopup = 'Department Funded Project';
      } else if (whichpopup == 'fund_agency_not_updated_project') {
        headingPopup = 'Projects Where Funding Agency Not Updated';
      }

      $.ajax({
        type: "POST",
        url: "<?php echo base_url('Dashboard/basicDetailsData'); ?>",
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
          committee_approval: committee_approval,
          mantri_approval: mantri_approval,
          project_priority: project_priority,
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

    function landAcqisitionPopup(whichpopup) {
      loader(1);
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
        type: "POST",
        url: "<?php echo base_url('Dashboard/landAcquisitionDetails'); ?>",
        data: {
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
          cost_range: cost_range,
          whichpopup: whichpopup
        },
        success: function(response) {
          loader(0);
          $('#listingModal2 .modal-body').html(response); // Insert response in modal body
          $('#listingModal2').modal('show'); // Show modal
          var $popupTable = $('.PopupTableBasicDetails');
          // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
          //     searching: true
          // }));
          $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
            searching: true,
            dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
            initComplete: function() {
              $("div.Export-Excel").html(
                '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableLandAcquisitionTbl", "LandAcquisition")\'>' +
                '<i class="fa fa-file-excel"></i> Export Excel</button>'
              );

            }
          }));

        }
      })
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
        url: "<?php echo base_url('Dashboard/tenderCallDetails'); ?>",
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
          $('#tenderModal .modal-body').html(response); // Insert response in modal body
          $('#tenderModal').modal('show'); // Show modal

        }
      })
    }

    function techAdministrativeApprovalPopup(whichpopup) {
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

      $.ajax({
        type: "POST",
        url: "<?php echo base_url('Dashboard/techAdministrativeApproval'); ?>",
        data: {
          department_id: department_id,
          project_id: project_id,
          project_category: project_category,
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
          cost_range: cost_range,
          whichpopup: whichpopup
        },
        success: function(response) {
          loader(0);
          $('#listingModal3 .modal-body').html(response); // Insert response in modal body
          $('#listingModal3').modal('show'); // Show modal
          var $popupTable = $('.PopupTableBasicDetails');
          // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
          //     searching: true
          // }));
          $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
            searching: true,
            dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
            initComplete: function() {
              $("div.Export-Excel").html(
                '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableBasicDetailsTbl", "TechnicalAdministrative")\'>' +
                '<i class="fa fa-file-excel"></i> Export Excel</button>'
              );

            }
          }));
        }
      })
    }

    function workProcessPopup(whichpopup) {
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

      $.ajax({
        type: "POST",
        url: "<?php echo base_url('Dashboard/workProcess'); ?>",
        data: {
          department_id: department_id,
          project_id: project_id,
          is_critical: is_critical,
          project_category: project_category,
          start_date: start_date,
          end_date: end_date,
          project_districts_id: project_districts_id,
          national_priority: national_priority,
          infrastructure_type: infrastructure_type,
          monitoring_time: monitoring_time,
          project_priority: project_priority,
          switchValue: switchValue,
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


          whichpopup: whichpopup
        },
        success: function(response) {
          loader(0);
          $('#listingModal4 .modal-body').html(response); // Insert response in modal body
          $('#listingModal4').modal('show'); // Show modal
          var $popupTable = $('.PopupTableBasicDetails');
          // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
          //     searching: true
          // }));
          $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
            searching: true,
            dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
            initComplete: function() {
              $("div.Export-Excel").html(
                '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableBasicDetailsTbl", "WorkProcess")\'>' +
                '<i class="fa fa-file-excel"></i> Export Excel</button>'
              );

            }
          }));
        }
      })
    }

    function dprpopup(whichpopup) {
      loader(1);
      var department_id = $('#department_id').val();
      var is_critical = $('#is_critical').val();
      var start_date = $('#start_date').val();
      var end_date = $('#end_date').val();
      var project_category = $('#project_category_id').val();

      $.ajax({
        type: "POST",
        url: "<?php echo base_url('Dashboard/dprPopup'); ?>",
        data: {
          department_id: department_id,
          is_critical: is_critical,
          start_date: start_date,
          end_date: end_date,
          project_category: project_category,
          whichpopup: whichpopup
        },
        success: function(response) {
          loader(0);
          $('#listingModal5 .modal-body').html(response); // Insert response in modal body
          $('#listingModal5').modal('show'); // Show modal
          var $popupTable = $('.PopupTableDpr');
          $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
            searching: true,
            dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
            initComplete: function() {
              $("div.Export-Excel").html(
                '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableDprTbl", "Dpr")\'>' +
                '<i class="fa fa-file-excel"></i> Export Excel</button>'
              );

            }
          }));
        }
      })
    }

    function projectApprovalpopup(whichpopup) {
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
      let headingPopup = "";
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


      if (whichpopup == 'cs_committee_completed_cnt') {
        headingPopup = 'CS Committee Approval (Completed)';
      } else if (whichpopup == 'cs_committee_pending_cnt') {
        headingPopup = 'CS Committee Approval (Pending)';
      } else if (whichpopup == 'cs_committee_not_required_cnt') {
        headingPopup = 'CS Committee Approval (Not Required)';
      } else if (whichpopup == 'cs_committee_not_updated_cnt') {
        headingPopup = 'CS Committee Approval (Not Updated)';
      } else if (whichpopup == 'mantri_completed_cnt') {
        headingPopup = 'Mantri Parishad Approval (Completed)';
      } else if (whichpopup == 'mantri_pending_cnt') {
        headingPopup = 'Mantri Parishad Approval (Pending)';
      } else if (whichpopup == 'mantri_not_required_cnt') {
        headingPopup = 'Mantri Parishad Approval (Not Required)';
      } else if (whichpopup == 'mantri_not_updated_cnt') {
        headingPopup = 'Mantri Parishad Approval (Not Updated)';
      } else if (whichpopup == 'sfc_efc_psc_completed_cnt') {
        headingPopup = 'SFC/EFC/PSC Approval (Completed)';
      } else if (whichpopup == 'sfc_efc_psc_pending_cnt') {
        headingPopup = 'SFC/EFC/PSC Approval (Pending)';
      } else if (whichpopup == 'sfc_efc_psc_not_required_cnt') {
        headingPopup = 'SFC/EFC/PSC Approval (Not Required)';
      } else if (whichpopup == 'sfc_efc_psc_not_updated_cnt') {
        headingPopup = 'SFC/EFC/PSC Approval (Not Updated)';
      }

      $.ajax({
        type: "POST",
        url: "<?php echo base_url('Dashboard/projectApprovalPopup'); ?>",
        data: {
          department_id: department_id,
          project_id: project_id,
          is_critical: is_critical,
          start_date: start_date,
          end_date: end_date,
          project_category: project_category,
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
          cost_range: cost_range,
          whichpopup: whichpopup
        },
        success: function(response) {
          loader(0);
          $('#listingModal6 .modal-body').html(response); // Insert response in modal body
          $('#listingModal6').modal('show'); // Show modal
          $('#listingModal6 .modal-title').html(headingPopup);
          var $popupTable = $('.PopupTableBasicDetails');
          // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
          //     searching: true
          // }));
          $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
            searching: true,
            dom: '<"datatableHeader d-flex align-items-center justify-content-between mb-2"l<"headerRight d-flex gap-2"f<"Export-Excel">>>rt<"datatableFooter"ip>',
            initComplete: function() {
              $("div.Export-Excel").html(
                '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableBasicDetailsTbl", "ProjectApproval")\'>' +
                '<i class="fa fa-file-excel"></i> Export Excel</button>'
              );

            }
          }));
        }
      })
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
        url: "<?php echo base_url('Dashboard/departmentWiseDataListPopUp'); ?>",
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



    function getProjectTaskDetails(project_id) {
      var url = '<?= base_url() ?>' + 'dashboard/getDetailsOnProjectIdBased/' + project_id;
      window.open(url, '_blank');
    }

    $(document).on('change', '#project_id_map', function() {
      var project_id_map = $(this).val();
      loader(1);
      datatype = '';
      $.ajax({
        type: "POST",
        url: "<?php echo base_url('Dashboard/getProjectGeoLocation'); ?>",
        data: {
          project_id: project_id_map
        },
        success: function(response) {
          loader(0);
          var res = JSON.parse(response);
          var kmlData = res.projectData.kmlLocationData

          setTimeout(() => {
            myMap(kmlData)
          }, 1000);
        }
      })
    })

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

    function tenderDetails(tenderType) {
      loader(1);
      var agency_id = '';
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
      var whichpopup = tenderType;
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


      let headingPopup = tenderType;

      if (headingPopup == 'tender_status_total_tenders') {
        headingPopup = 'Tender Issued'
      } else if (headingPopup == 'tender_status_tender_pending') {
        headingPopup = 'Pending Tenders'
      } else {
        headingPopup = 'Tender Details'
      }

      $.ajax({
        type: "POST",
        url: "<?php echo base_url('Dashboard/tenderDetails'); ?>",
        data: {
          department_id: department_id,
          project_id: project_id,
          is_critical: is_critical,
          start_date: start_date,
          end_date: end_date,
          whichpopup: tenderType,
          project_category: project_category,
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
          cost_range: cost_range,
          tenderType: tenderType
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

    function projectPlanData(plantype) {
      loader(1);
      var agency_id = '';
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

      let headingPopup = plantype;
      var whichpopup = plantype;
      $.ajax({
        type: "POST",
        url: "<?php echo base_url('Dashboard/projectPlanData'); ?>",
        data: {
          department_id: department_id,
          project_id: project_id,
          is_critical: is_critical,
          start_date: start_date,
          end_date: end_date,
          whichpopup: plantype,
          project_category: project_category,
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
          cost_range: cost_range,
          plantype: plantype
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

    $('.department_select').on("select2:select", function(e) {
      const selectedId = e.params.data.id;
      if (selectedId == 0) {
        $('.department_select > option').prop('selected', true);
      } else {
        $('.department_select > option[value="0"]').prop('selected', false);
      }
      console.log(selectedId, ' selected')
      loadAjaxData(dept = '')
    });

    $('.department_select').on("select2:unselect", function(e) {
      const selectedId = e.params.data.id;
      if (selectedId == 0) {
        $('.department_select > option').prop('selected', false);
      } else {
        $('.department_select > option[value="0"]').prop('selected', false);
      }
      console.log(selectedId, ' de-selected')
      loadAjaxData(dept = '')
    });


    $(document).on('click', '#btnSearch', function() {

      loadAjaxData();
      $('#collapseFilterCount').removeClass('show')
    });


    /*
       $(document).on('change', '#mantri_approval', function() {
         loadAjaxData();
       });

       $(document).on('change', '#committee_approval', function() {
         loadAjaxData();
       });
       $(document).on('change', '#project_districts_id', function() {
         if ($(this).val() != '') {
           loadAjaxData();
         }
       });

       $(document).on('change', '#is_critical', function() {
       loadAjaxData();
        });

         $(document).on('change', '#project_category_id', function() {
       loadAjaxData();
     });

     $(document).on('change', '#start_date', function() {
       if ($(this).val() != '') {
         loadAjaxData();
       }
     });

     $(document).on('change', '#end_date', function() {
       if ($(this).val() != '') {
         loadAjaxData();
       }
     });

     $(document).on('change', '#project_priority', function() {
       if ($(this).val() != '') {
         loadAjaxData();
       }
     });

     $(document).on('change', '#national_priority', function() {
       if ($(this).val() != '') {
         loadAjaxData();
       }
     });

     $(document).on('change', '#infrastructure_type', function() {
       if ($(this).val() != '') {
         loadAjaxData();
       }
     });

     $(document).on('change', '#monitoring_time', function() {
       if ($(this).val() != '') {
         loadAjaxData();
       }
     });

     $(document).on('change', '#project_id', function() {
       // loader(1);
       var project = $('#project_id option:selected').attr('data-id');
       console.log("project", project);
       // window.location = '<= base_url() ?>' + 'dashboard/getDetailsOnProjectIdBased/' + project;
       loadAjaxData(dept = '')
     });

      $(document).on('change', 'input[name="switchGroup1"]', function() {
       let switchValue = $('input[name="switchGroup1"]:checked').attr('value');
       console.log('Selected ID:', switchValue);
       loadAjaxData(dept = '')
     });



    */
    $('.project_districts_id').on("select2:select", function(e) {
      const selectedIdchech = e.params.data.id;
      if (selectedIdchech == 0) {
        $('.project_districts_id > option').prop('selected', true);
      } else {
        $('.project_districts_id > option[value="0"]').prop('selected', false);
      }
      console.log(selectedIdchech, ' on select')
      loadAjaxData(dept = '')
    });

    $('.project_districts_id').on("select2:unselect", function(e) {
      const selectedId = e.params.data.id;
      if (selectedId == 0) {
        $('.project_districts_id > option').prop('selected', false);
      } else {
        $('.project_districts_id > option[value="0"]').prop('selected', false);
      }
      console.log(selectedId, ' on de-select')
      loadAjaxData(dept = '')
    });

    // $(document).on('change', '.lastUpdatedFilters', function() {
    //   loadAjaxData(dept = '');
    // })


    $(document).ready(function() {
      const dropdownConfigs = {
        '#department_id': 'Select Department',
        '#is_critical': 'Select Critical',
        '#project_id': 'Select Project',
        '#project_category_id': 'Select Category',
      };
      $.each(dropdownConfigs, function(id, placeholder) {
        $(id).multiselect({
          includeSelectAllOption: true,
          enableFiltering: true,
          buttonWidth: "100%",
          nonSelectedText: placeholder,
          onChange: function() {
            loadAjaxData(); // Trigger filter on selection change
          },
          onSelectAll: function() {
            loadAjaxData();
          },
          onDeselectAll: function() {
            loadAjaxData();
          }
        });
      });
    });

    // Your AJAX function remains unchanged
    function loadAjaxData(dept = '') {
      loader(1);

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
        type: "POST",
        url: "<?php echo base_url('Dashboard/csDashboardAjaxFilter'); ?>",
        data: {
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
          cost_range: cost_range,
          action: 'dashboard'
        },
        success: function(response) {
          var res = JSON.parse(response);
          $('#csDashboardView').html(res.filterView);
          $('.submenu').hide();
          var $photoSlider = $("#photoSliderView");
          $photoSlider.owlCarousel({
            loop: true,
            margin: 15,
            nav: true,
            dots: false,
            autoplay: true,
            autoplayTimeout: 3000,
            autoplayHoverPause: true,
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


          new DataTable('#tendersummary');

          var kmlUrls = [];
          // setTimeout(() => {
          //   myMap(kmlUrls)
          // }, 1000);
          projectTimelineChart(res.projectPhysicalProgress);
          loader(0);
          // getGraphRecordData();
          // heat_chart_dataByProject();
        }
      });
    }

    function exportPopupTable(popupId, fileName) {
      let table = $('#' + popupId).DataTable();
      let headers = [];
      $('#' + popupId + ' thead th').each(function() {
        headers.push($(this).text().trim());
      });
      let exportData = [headers];
      let allData = table.rows().data();
      allData.each(function(rowData) {
        let row = [];
        rowData.forEach(function(cellData) {
          let cellText = $('<div>').html(cellData).text().trim();
          row.push(cellText);
        });
        exportData.push(row);
      });
      let worksheet = XLSX.utils.aoa_to_sheet(exportData);
      let workbook = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(workbook, worksheet, "AllData");
      let dateStr = new Date().toISOString().slice(0, 10);
      let finalFileName = `${fileName}_${dateStr}.xlsx`;
      XLSX.writeFile(workbook, finalFileName);
    }

    function getDefaultDataTableConfig() {
      return {
        paging: true,
        pagingType: "simple_numbers",
        searching: false,
        destroy: true,
        ordering: true,
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50]
      };
    }

    function getprojectTimelineGraphUPdated() {
      loader(1);
      $.ajax({
        type: "POST",
        url: "<?php echo base_url('Dashboard/getprojectTimelineGraphUPdated'); ?>",
        data: {},
        success: function(response) {
          var res = JSON.parse(response);
          projectTimelineChart(res.projectPhysicalProgress);
          loader(0);
        }
      });
    }

    // CHART data to be shown here
    var activityStatusChartData = [];

    function getGraphRecordData() {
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
        type: "POST",
        url: "<?php echo base_url('Dashboard/getGraphRecordData'); ?>",
        data: {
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
          cost_range: cost_range,
          action: 'dashboard'
        },
        success: function(response) {
          var res = JSON.parse(response);
          loadPhysicalProgress(res.graphRecords, res.totalTask);
          // data.delayedPro, data.total_delayedPro
          taskDelayed(res.delayedPro, res.total_delayedPro);
          // data.lastModifiedInDays, data.total_activites

          loadModifiedProgress(res.lastModifiedInDays, res.total_activites);
          activityStatusChartData = res.activityStatusData;
          refreshActivityStatusChart();
          $('#visualization').removeClass('d-none');

        }
      });

    }

    function heat_chart_dataByProject() {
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
        type: "POST",
        async: false,
        url: '<?= base_url('dashboard/activityStatusHeatChartDataNew'); ?>',
        data: {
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
          cost_range: cost_range,
        },
        success: function(res) {

          activityStatus(res);
        }
      });
    }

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
          data: graphRecords,
          dataLabels: {
            enabled: true,
            distance: -55,
            style: {
              fontSize: 15
            },
            formatter: function() {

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
          data: graphRecords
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
          data: graphRecords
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

    function activityStatus(chartData) {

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

    function getallKmlAsperthefilter() {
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

      $.ajax({
        type: "POST",
        url: "<?php echo base_url('Dashboard/getallKmlAsperthefilter'); ?>",
        data: {
          department_id: department_id,
          is_critical: is_critical,
          start_date: start_date,
          end_date: end_date,
          project_category: project_category,
          project_districts_id: project_districts_id,
          national_priority: national_priority,
          infrastructure_type: infrastructure_type,
          monitoring_time: monitoring_time,
          switchValue: switchValue,
          project_priority: project_priority
        },
        success: function(response) {
          loader(0);
          var res = JSON.parse(response);
          if (res.status == 1) {
            console.log(res.data);
            myMap(res.data.kmlLocationData)
          }
        }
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

    // Example: if you load gallery by AJAX
    function loadPhotosAjax(projectId, title_label) {
      $('#dynamicModal .modal-body').html('Loading...');
      $('#dynamicModal').modal('show');
      const modalContentLabel = title_label;
      $('#dynamicModalLabel').html(modalContentLabel);

      $.post('<?= base_url("ProjectListingAjax/ajaxGetProjectPhotos") ?>', {
        project_id: projectId
      }, function(response) {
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
        $('#dynamicModal .modal-body').html(response);

        window.projectPhotosLightbox = GLightbox({
          selector: '.glightbox'
        });
        initProjectLightbox();
      }, 'html').fail(function() {
        $('#dynamicModal .modal-body').html('<p class="text-danger">Error loading photos</p>');
      });
    }

    // Example binding
    $(document).on('click', '.viewPhotosBtn', function() {
      var id = $(this).data('projectid');
      var title_label = $(this).data('title_label');
      loadPhotosAjax(id, title_label);
    });

    // Optionally init on page load for any static glightbox items
    $(function() {
      initProjectLightbox();
    });
    $(document).on('click', '.dynamicModalClose', function() {
      $('#dynamicModal').modal('hide');
    });
    $(document).on('hidden.bs.modal', '.modal', function() {
      if ($('.modal:visible').length) {
        // keep body scroll lock if another modal is still open
        $('body').addClass('modal-open');
      }
    });

    function getDelayMonitoringData() {
      loader(1);
      var department_id = $('#department_id').val();
      var is_critical = $('#is_critical').val();
      var start_date = $('#start_date').val();
      var end_date = $('#end_date').val();
      var committee_approval = $('#committee_approval').val();
      var mantri_approval = $('#mantri_approval').val();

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
      var cost_range = $('#cost_range').val();
      $.ajax({
        type: "POST",
        url: "<?php echo base_url('DelayMonitoring/index'); ?>",
        data: {
          department_id: department_id,
          is_critical: is_critical,
          start_date: start_date,
          end_date: end_date,
          committee_approval: committee_approval,
          mantri_approval: mantri_approval,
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
          cost_range: cost_range,
          project_priority: project_priority
        },
        success: function(response) {
          // console.log(response)
          var res = JSON.parse(response)
          $('#completeDelayedMonitoringAjaxPage').html(res.completeDelayedMonitoringAjaxPage);
          loader(0);
          const table = $('#summaryTableView').DataTable({
            paging: true,
            autoWidth: false,
            pageLength: 50,
            dom: '<"d-flex justify-content-between align-items-center mb-2"<l><"d-flex align-items-center w-sm-100"fB>>rtip',
            buttons: [{
              extend: 'excelHtml5',
              text: '<i class="fas fa-file-excel"></i> Export to Excel',
              className: 'btn btn-success btn-sm export-btn',
              title: 'Delay_Monitoring_Export'
            }],
            order: [],
            // columnDefs: [
            //   {
            //     targets: 0, // numbering column
            //     orderable: false,
            //     searchable: false,
            //     render: function (data, type, row, meta) {
            //       return meta.row + meta.settings._iDisplayStart + 1;
            //     }
            //   }
            // ],
            initComplete: function() {
              $('#summaryTableView').css('table-layout', 'fixed');
            }
          });

        }
      });
    }

    function getStageWiseDelayedMonitoringData(stage_name) {
      loader(1);
      var department_id = $('#department_id').val();
      var is_critical = $('#is_critical').val();
      var start_date = $('#start_date').val();
      var end_date = $('#end_date').val();
      var committee_approval = $('#committee_approval').val();
      var mantri_approval = $('#mantri_approval').val();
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
      var cost_range = $('#cost_range').val();

      $.ajax({
        type: "POST",
        url: "<?php echo base_url('DelayMonitoring/getStageWiseDelayedMonitoringData'); ?>",
        data: {
          department_id: department_id,
          is_critical: is_critical,
          start_date: start_date,
          end_date: end_date,
          committee_approval: committee_approval,
          mantri_approval: mantri_approval,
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
          cost_range: cost_range,
          project_priority: project_priority,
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
            dom: '<"d-flex justify-content-between align-items-center mb-2"<l><"d-flex align-items-center w-sm-100"fB>>rtip',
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

    function getDelayMonitoringStageRowdata(agency_id, stage_name, duration) {
      loader(0);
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
      var cost_range = $('#cost_range').val();

      $.ajax({
        type: "POST",
        url: "<?php echo base_url('DelayMonitoring/getDelayMonitoringStageRowdata'); ?>",
        data: {
          department_id: department_id,
          is_critical: is_critical,
          start_date: start_date,
          end_date: end_date,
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
          cost_range: cost_range,
          project_priority: project_priority,
          stage_name: stage_name,
          agency_id: agency_id,
          duration: duration

        },
        success: function(response) {
          loader(0);
          $('#listingModal .modal-body').html(response); // Insert response in modal body
          $('#headingpopup').html('Stage Wise Pending Data');
          $('#listingModal').modal('show'); // Show modal
          var $popupTable = $('.PopupTableBasicDetails');
          // $popupTable.DataTable($.extend(true, {}, getDefaultDataTableConfig(), {
          //     searching: true
          // }));
          let filenameExport = "Stage_Wise_Pedning_Data";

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

    function calculateEachRowData(tbl_id) {
      var allRowsData = $('#' + tbl_id).find('tbody').find('tr').not(':last');
      var total0 = 0;
      var total1 = 0;
      var total2 = 0;
      var total3 = 0;
      var total4 = 0;
      allRowsData.each(function(i, ros) {
        total0 = parseInt(total0) + parseInt($.trim($(ros).find('.total0').text()));
        total1 = parseInt(total1) + parseInt($.trim($(ros).find('.total1').text()));
        total2 = parseInt(total2) + parseInt($.trim($(ros).find('.total2').text()));
        total3 = parseInt(total3) + parseInt($.trim($(ros).find('.total3').text()));
        total4 = parseInt(total4) + parseInt($.trim($(ros).find('.total4').text()));
      })
      $('#' + tbl_id).find('tbody').find('#total0').text(total0);
      $('#' + tbl_id).find('tbody').find('#total1').text(total1);
      $('#' + tbl_id).find('tbody').find('#total2').text(total2);
      $('#' + tbl_id).find('tbody').find('#total3').text(total3);
      $('#' + tbl_id).find('tbody').find('#total4').text(total4);

    }

    function getdepartmentWiseprojectData(agency_id, whichpopup, is_critical) {
      loader(1);
      var department_id = $('#department_id').val();
      if (is_critical == '') {
        is_critical = $('#is_critical').val();
      }
      var start_date = $('#start_date').val();
      var end_date = $('#end_date').val();
      var project_category = $('#project_category_id').val();
      var project_districts_id = $('#project_districts_id').val();
      var national_priority = $('#national_priority').val();
      var infrastructure_type = $('#infrastructure_type').val();
      var monitoring_time = $('#monitoring_time').val();
      var project_priority = $('#project_priority').val();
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

      let headingPopup = "";
      if (whichpopup == 'total_departments') {
        headingPopup = 'Total Department';
      } else if (whichpopup == 'total_agencies') {
        headingPopup = 'Total Executing Agency';
      }

      $.ajax({
        type: "POST",
        url: "<?php echo base_url('Dashboard/getdepartmentWiseprojectData'); ?>",
        data: {
          department_id: department_id,
          is_critical: is_critical,
          start_date: start_date,
          end_date: end_date,
          whichpopup: whichpopup,
          project_category: project_category,
          project_districts_id: project_districts_id,
          national_priority: national_priority,
          infrastructure_type: infrastructure_type,
          monitoring_time: monitoring_time,
          committee_approval: committee_approval,
          mantri_approval: mantri_approval,
          project_priority: project_priority,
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
          switchValue: switchValue,
          agency_id: agency_id
        },
        success: function(response) {
          loader(0);
          $('#listingModaldepartment_agenxy .modal-body').html(response); // Insert response in modal body
          $('#headingpopup').html(headingPopup);
          $('#listingModaldepartment_agenxy').modal('show'); // Show modal
          var $popupTable = $('#listingModaldepartment_agenxy').find('.PopupTableBasicDetails');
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
              $('#listingModaldepartment_agenxy').find("div.Export-Excel").html(
                '<button class="btn-sm btn btn-success d-flex gap-2 align-items-center" onclick=\'exportPopupTable("PopupTableBasicDetailsTbl", "' + filenameExport + '")\'>' +
                '<i class="fa fa-file-excel"></i> Export Excel</button>'
              );
            }
          }));
        }
      });

    }

    $(document).on('click', '#updateMobileNumber', function() {
      var user_mobile = $.trim($('#user_mobile').val());
      if (user_mobile == '') {
        $('#user_mobile').addClass('is-invalid');
        $('#err_user_mobile').text('Please enter mobile number.')
        return false;
      } else {
        $('#user_mobile').removeClass('is-invalid');
        $('#err_user_mobile').text('');
      }

      if (user_mobile.length != 10) {
        $('#user_mobile').addClass('is-invalid');
        $('#err_user_mobile').text('Please enter valid mobile number.')
        return false;
      } else {
        $('#user_mobile').removeClass('is-invalid');
        $('#err_user_mobile').text('');
      }

      $.ajax({
        type: "POST",
        async: false,
        url: '<?= base_url('master/updateMobileNumer'); ?>',
        data: {
          user_mobile: user_mobile
        },
        success: function(resp) {
          var res = JSON.parse(resp)
          $('#mobileModel').hide()
          if (res.status == 1) {
            swal({
              title: res.msg,
              html: '',
              type: 'success'
            })
          } else {
            swal({
              title: res.msg,
              html: '',
              type: 'error'
            }).then((result) => {
              if (result.value) {
                $('#mobileModel').show();
              }
            })
          }
        }
      });


    })
    $(document).on("keypress focusout", ".numeric", function(e) {
      // alert("S")
      var mobNum = $(this).val();
      var id = $(this).attr('id');
      var charCode = (e.which) ? e.which : event.keyCode;
      console.log(charCode)
      if (charCode >= 48 && charCode <= 59) {

      } else {
        return false;
      }
      var filter = /^\d*(?:\.\d{1,2})?$/;
      var result = $.trim(mobNum).match(filter) ? 1 : 0;
      if (result == 1) {

        $('#' + id).removeClass('is-invalid');
        $(this).removeClass('is-invalid');
      } else {
        $('#' + id).addClass("is-invalid");

        var feildlen = $('#' + id).val().length;
        if (feildlen > 0) {
          $('#' + id).val($('#' + id).val().slice(0, -1));
        }
        return false;
      }
      if (mobNum == '') {

        $('#' + id).removeClass('is-invalid');
      }
    });
    $(document).on('click', '.edit-icon', function() {
      $('#user_mobile').removeClass('readonly').removeAttr('readonly').focus();
    })
  </script>
  <script src="<?= base_url('new_assets/js/xlsx.full.min.js'); ?>"></script>
</body>

</html>