<!DOCTYPE html>
<html lang="en">

<head>
    <title ?> Project Monitoring</title>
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
        <div class="page-header-view py-2 mb-3">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2>Project Monitoring</h2>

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
                                                    <label for="project_districts_id">District</label>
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
                                                    <label for="agency_id">Agency</label>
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
                                                        <option value="EFC">EFC</option>
                                                        >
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
                                            <div class="col-lg-3 mt-4">
                                                <button type="button" id="btnSearch" class="btn btn-search1" onclick="applyAllFilters()">Search</button>
                                                <button type="reset" class="btn btn-reset1 " onclick="resetAllFilters();">Reset</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ./filter -->
                <div id="ProjectMonitoringAjax">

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
        $(document).ready(function() {
            projectMonitoringAjax();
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



        });


        function projectMonitoringAjax() {
            loader(1);

            // FIX: destroy the existing instance before its DOM gets ripped out
            var $existing = $('#ProjectMonitoringAjax').find('.dataTableSection');
            if ($.fn.DataTable.isDataTable($existing)) {
                $existing.DataTable().destroy();
            }

            $.ajax({
                url: '<?= base_url("ProjectMonitoringV2/projectMonitoringAjax") ?>',
                type: 'POST',
                data: getFilterData(),
                success: function(response) {
                    $('#ProjectMonitoringAjax').html(response);

                    initDatanTable();
                    $('#ProjectMonitoringAjax').find('script').each(function() {
                        $.globalEval($(this).text());
                    });

                    loader(0);
                },
                error: function() {
                    alert("Error loading dashboard data.");
                    loader(0);
                }
            });
        }

        function applyAllFilters() {
            projectMonitoringAjax();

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

        function loadPhotosAjax(projectId, title_label) {
            $('#dynamicModal .modal-body').html('Loading...');
            $('#dynamicModal').modal('show');
            const modalContentLabel = title_label;
            $('#dynamicModalLabel').html(modalContentLabel);

            $.post('<?= base_url("ProjectMonitoringV2/ajaxGetProjectPhotos") ?>', {
                project_id: projectId
            }, function(response) {
                $('#dynamicModal .modal-body').html(response);

                // IMPORTANT: re-init GLightbox after injecting HTML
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
            $('#dynamicModal .modal-body').html('Loading data...'); // FIX: correct target, no trailing space
            $('#dynamicModal').modal('show'); // FIX: modal was never opened before

            $.ajax({
                url: '<?= base_url("ProjectMonitoringV2/ajaxGetManpowerData") ?>',
                type: 'POST',
                data: {
                    project_id: projectId
                },
                success: function(response) {
                    $('#dynamicModal .modal-body').html(response);
                    $('#page-loader').fadeOut('slow');
                },
                error: function() {
                    $('#dynamicModal .modal-body').html('<p class="text-danger">Error loading data. Please try again.</p>');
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
                url: '<?= base_url("ProjectMonitoringV2/ajaxGetNocDetails") ?>',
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
                url: '<?= base_url("ProjectMonitoringV2/ajaxGetProjectRemarks") ?>', // Controller function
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
                url: '<?= base_url("ProjectMonitoringV2/ajaxGetProjectDesignDrawing") ?>', // Controller function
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

        function initDatanTable() {
            // Scope to the AJAX container so we never accidentally grab a stray table elsewhere on the page
            var $container = $('#ProjectMonitoringAjax');
            var $table = $container.find('.dataTableSection');

            if ($table.length === 0) return;

            // FIX: always destroy any existing instance bound to this node before re-initializing.
            // This matters because the whole table gets replaced via .html() on every AJAX call —
            // without this, DataTables/fixedColumns can leave ghost instances or throw
            // "Cannot reinitialise DataTable".
            if ($.fn.DataTable.isDataTable($table)) {
                $table.DataTable().destroy();
            }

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
                            var colIndex = 1;

                            data.header.splice(colIndex, 1, 'Project Title (Eng)', 'Project Title (Hin)', 'Agency Name');

                            // FIX: use the actual table reference (same $table this DataTable was built on),
                            // not the nonexistent '.departmentSectionTable' selector.
                            var table = $table.DataTable();

                            for (var i = 0; i < data.body.length; i++) {
                                var node = table.cell(i, colIndex).node();

                                var englishTitle = $(node).find('a').text().trim();
                                var hindiTitle = $(node).find('.project-name-hindi').text().trim();
                                var agency = $(node).find('.project-name-agency').text().trim();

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

                                body table {
                                    border-width: 2px !important;
                                }

                                body table thead th, body table.table-bordered th {
                                    background-color: #196aaf !important;
                                    color: #ffffff !important;
                                    font-weight: bold !important;
                                    text-align: center !important;
                                }

                                body table th,
                                body table td {
                                    padding: 4px !important;
                                    color: #000 !important;
                                    vertical-align: middle !important;
                                }

                                body table tbody tr:nth-child(even) {
                                    background-color: #f3f6fb !important;
                                }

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

                initComplete: function() {
                    var table = this.api().table().node();

                    $(table).css({
                        'table-layout': 'fixed',
                        'width': '100%'
                    });

                    this.api().columns.adjust().draw();
                }
            });
        }

        function initProjectLightbox() {
            if (typeof GLightbox === 'function') {
                GLightbox({
                    selector: '.glightbox'
                });
            }
        }
    </script>

    <script>
        function setActive(element) {
            // sabse pehle sab se active remove karo
            const items = document.querySelectorAll('.primary__project__list__wrapper li');
            items.forEach(item => item.classList.remove('active__item'));

            // current pe active add karo
            element.classList.add('active__item');
        }
    </script>

</body>

</html>