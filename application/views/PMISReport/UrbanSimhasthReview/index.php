<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title> Review</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- DataTables CSS -->
    <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        .shell {
            display: flex;
            height: 600px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            overflow: hidden;
            font-family: Arial, sans-serif
        }

        .sidebar {
            width: 190px;
            min-width: 190px;
            background: #1e2130;
            display: flex;
            flex-direction: column;
            overflow: hidden
        }

        .sb-head {
            padding: 12px 10px 8px;
            color: #8b92a8;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            border-bottom: 1px solid #2d3248;
            flex-shrink: 0
        }

        .sb-list {
            overflow-y: auto;
            flex: 1;
            padding: 7px;
            scrollbar-width: thin;
            scrollbar-color: #3a3f55 transparent
        }

        .thumb {
            background: #fff;
            border-radius: 4px;
            padding: 7px;
            margin-bottom: 7px;
            cursor: pointer;
            border: 2px solid transparent;
            transition: border-color .15s;
            overflow: hidden;
            width: 171px;
            height: 100px;
        }

        .thumb:hover {
            border-color: #f7c600
        }

        .thumb.active {
            border-color: #f7a600
        }

        .th-num {
            font-size: 9px;
            color: #6b7280;
            margin-bottom: 2px
        }

        .th-dept {
            font-size: 9px;
            font-weight: 700;
            color: #1e2130;
            margin-bottom: 3px;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden
        }

        .th-row {
            display: flex;
            justify-content: space-between;
            font-size: 8px;
            color: #374151;
            padding: 1px 0;
            border-bottom: .5px solid #f3f4f6
        }

        .th-row span:first-child {
            color: #6b7280
        }

        .th-page {
            font-size: 8px;
            color: #f7a600;
            margin-top: 3px;
            font-weight: 700
        }

        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background: #464e68
        }

        .topbar {
            background: #2b3045;
            padding: 8px 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0
        }

        .sc {
            margin-left: auto;
            color: #6b7280;
            font-size: 11px
        }

        .canvas {
            flex: 1;
            /* padding: 14px; */
            overflow: hidden;
            display: flex
        }

        .slide {
            background: #fff;
            width: 100%;
            height: 100%;
            border-radius: 4px;
            display: flex;
            flex-direction: column;
            overflow: hidden
        }

        .slide-body {
            flex: 1;
            overflow: hidden;
            display: flex;
            flex-direction: column
        }

        .dept-bar {
            background: #f7c600;
            border-bottom: 1px solid #d1a800;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            flex-shrink: 0
        }

        .dept-bar-cell {
            text-align: center;
            padding: 6px 10px;
            font-size: 15px;
            color: #1a1a1a;
            border-right: 1.5px solid #c9a400
        }

        .dept-bar-cell:last-child {
            border-right: none
        }

        .rpt-wrap {
            overflow-x: auto;
            flex: 1;
            overflow-y: hidden
        }

        .rpt-tbl {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            min-width: 1100px
        }

        .rpt-tbl th {
            background: #ffc000;
            color: #1a1a1a;
            border: 1px solid #6aab2e;
            padding: 5px 4px;
            text-align: center;
            vertical-align: middle;
            font-size: 20px ! important;
            font-weight: 700;
            line-height: 1.3;
            font-size: 9px;
            position: sticky;
            top: 0;
            z-index: 1
        }

        .rpt-tbl td {
            background: #ffffff;
            border: 1px solid #6aab2e;
            padding: 5px 4px;
            text-align: center;
            vertical-align: middle;
            color: #1a1a1a;
            font-size: 20px;
            line-height: 1.3;
            font-weight: 500;
        }

        .rpt-tbl td.tc {
            text-align: left
        }

        /* .rpt-tbl td.fy {
            background: #ffff00;
            font-weight: 700;
            border: 2px solid #3a7d00
        } */

        /* .rpt-tbl th.fh {
            border: 2px solid #3a7d00
        } */

        .rpt-tbl td.rmk-td {
            text-align: left;
            font-size: 9px;
            width: 100px;
            font-weight: 500;
            font-size: 20px;
        }

        .rpt-tbl td.rmk-sm {
            font-size: 9px;
            white-space: nowrap
        }

        .slide-foot {
            background: #1e2130;
            padding: 4px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0
        }

        .slide-foot-txt {
            font-size: 10px;
            color: #8b92a8
        }

        .foot {
            background: #2b3045;
            padding: 7px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0
        }

        .foot-meta {
            font-size: 11px;
            color: #6b7280
        }

        .nav-wrap {
            display: flex;
            gap: 5px
        }

        .nb {
            background: #fff;
            border: .5px solid #d1d5db;
            border-radius: 4px;
            width: 26px;
            height: 26px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #374151;
            font-size: 15px
        }

        .nb:hover:not(:disabled) {
            background: #e5e7eb
        }

        .nb:disabled {
            opacity: .3;
            cursor: default
        }

        .td-date {
            text-wrap: nowrap;
        }
    </style>


</head>

<body>
    <?php $this->load->view('common/dashheader'); ?>
    <main class="simhasht-fund-summary-page">
        <div class="page-header-view py-2 mb-3">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2>Gift City Review</h2>
                </div>

            </div>

        </div>


        <div class="container-fluid">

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
                                    <div class="review-filter-container">

                                        <div class="review-field mb-3">
                                            <div class="multiple-selection-dropdown">
                                                <label class="font-weight-bold">Report Type </label>
                                                <select name="filter_report_type" class="form-control report_select" id="filter_reprot_type">
                                                    <option value="1" data-reprot_level_1="0" data-reprot_level_2="1" data-reprot_level_3="2">District, Department, Agency</option>
                                                    <option value="1" data-reprot_level_1="1" data-reprot_level_2="0" data-reprot_level_3="2">Department, District, Agency</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="review-field mb-3">
                                            <div class="multiple-selection-dropdown">
                                                <label class="font-weight-bold">Report Name</label>
                                                <select name="filter_report_name" class="form-control report_select" id="filter_report_name">
                                                    <option value="समीक्षा बैठक">समीक्षा बैठक</option>
                                                    <option value="ASC Review Meeting">ASC Review Meeting</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="review-field mb-3">
                                            <div class="multiple-selection-dropdown">
                                                <label class="font-weight-bold">Report Date</label>
                                                <input type="date" name="filter_report_date" class="form-control report_select" id="filter_report_date">
                                            </div>
                                        </div>
                                        <div class="review-field mb-3">
                                            <div class="multiple-selection-dropdown">
                                                <label class="font-weight-bold">District</label>
                                                <select name="filter_district_id[]" class="form-control district_select" id="filter_district_id" multiple>
                                                    <?php if (!empty($districtList)): ?>
                                                        <?php foreach ($districtList as $dataVal): ?>
                                                            <option value="<?php echo $dataVal->district_id; ?>">
                                                                <?php echo $dataVal->district_name; ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="review-field mb-3">
                                            <div class="multiple-selection-dropdown">
                                                <label class="font-weight-bold">Department</label>
                                                <select class="form-control department_select" id="filter_department_id" name="filter_department_id[]" multiple>
                                                    <?php if (!empty($departmentList)): ?>
                                                        <?php foreach ($departmentList as $dataVal): ?>
                                                            <option value="<?php echo $dataVal->department_id; ?>">
                                                                <?php echo $dataVal->department; ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="review-field mb-3">
                                            <div class="multiple-selection-dropdown">
                                                <label class="font-weight-bold">Agency</label>
                                                <select class="form-control agency_select" id="filter_agency_id" name="filter_agency_id[]" multiple>
                                                    <?php if (!empty($agencyList)): ?>
                                                        <?php foreach ($agencyList as $dataVal): ?>
                                                            <option value="<?php echo $dataVal->agency_id; ?>">
                                                                <?php echo $dataVal->agency; ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>

                                                </select>
                                            </div>
                                        </div>

                                        <div class="review-field mb-3">
                                            <div class="form-group">
                                                <label for="project_id"><?= $this->lang->line('project') ?></label>
                                                <select class="form-control project_select" name="project_id[]" id="project_id" multiple="multiple">
                                                    <?php
                                                    if (!empty($projectList)) {
                                                        foreach ($projectList as $proVal) {
                                                    ?>
                                                            <option value="<?= $proVal->project_id; ?>"><?= $proVal->project_title; ?></option>
                                                    <?php }
                                                    } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="review-field mb-3">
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
                                        <div class="review-field mb-3">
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
                                        <div class="review-field">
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
                                       
                                        <!-- ./col 1 = Temporary, 2 = Permanent-->
                                        <div class="review-field">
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
                                        <div class="review-field mb-3">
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
                                       
                                        <!-- ./col -->
                                        <div class="review-field">
                                            <div class="form-group">
                                                <label for="committee_approval"><?= $this->lang->line('simhasth_committee_approval') ?></label>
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
                                        <div class="review-field">
                                            <div class="form-group">
                                                <label for="mantri_approval"><?= $this->lang->line('mantri_parishad_approval') ?></label>
                                                <select name="mantri_approval" id="mantri_approval" class="form-control ">
                                                    <option value="">--Select--</option>
                                                    <option value="1">Yes</option>
                                                    <option value="2">Pending</option>
                                                    <option value="3">Not Required</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="review-field">
                                            <div class="form-group">
                                                <label for="financial_Year">Financial Year</label>
                                                <select name="financial_Year" id="financial_Year" class="form-control">
                                                    <option value="">--Select--</option>
                                                    <?php foreach ($financialYears as $fy): ?>
                                                        <option value="<?= $fy->financial_year ?>"
                                                            <?= (isset($selected_fy) && $selected_fy == $fy->financial_year) ? 'selected' : '' ?>>
                                                            <?= $fy->financial_year ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- ./col -->
                                        <!-- ./col -->
                                        <div class="review-field d-none">
                                            <div class="form-group">
                                                <label for="budget_type">Fund Distribution</label>
                                                <select name="budget_type" id="budget_type" class="form-control lastUpdatedFilters">
                                                    <option value="">--Select--</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <!-- ./col -->
                                        <div class="review-field">
                                            <div class="form-group">
                                                <label for="sfc_efc_psc_approvals"><?= $this->lang->line('sfc_efc_psc_approvals') ?> Status</label>
                                                <select name="sfc_efc_psc_approvals" id="sfc_efc_psc_approvals" class="form-control lastUpdatedFilters">
                                                    <option value="">--Select--</option>
                                                    <option value="1">Completed</option>
                                                    <option value="2">Pending</option>
                                                    <option value="3">Not Required</option>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- ./col -->
                                        <div class="review-field">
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
                                        <div class="review-field">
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
                                        <div class="review-field">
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
                                        <div class="review-field">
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
                                        <div class="review-field">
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
                                        <div class="review-field">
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
                                        <div class="review-field">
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
                                        <div class="review-field">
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
                                        <div class="review-field">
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
                                        <div class="review-field">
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
                                        <div class="review-field d-none">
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
                                        <div class="review-field">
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
                                        <div class="review-field">
                                            <div class="form-group">
                                                <label for="loi_issued">Color Red</label>
                                                <select name="color_red" id="color_red" class="form-control lastUpdatedFilters">
                                                    <option value="">--Select--</option>
                                                    <option value="1" data-red_name="PhysicalProgress" data-red_diff="25">Physical Progress > 25% </option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="review-field ">
                                            <div class="form-group">
                                                <label for="loi_issued">Color Yellow</label>
                                                <select name="color_yellow" id="color_yellow" class="form-control lastUpdatedFilters">
                                                    <option value="">--Select--</option>
                                                    <option value="1" data-yellow_name="PhysicalProgress" data-yellow_diff="24">Physcial Progress < 25% </option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="review-field ">
                                            <div class="form-group">
                                                <label for="loi_issued">Color Green</label>
                                                <select name="color_green" id="color_green" class="form-control lastUpdatedFilters">
                                                    <option value="">--Select--</option>
                                                    <option value="1" data-green_name="PhysicalProgress" data-green_diff="10">Physcial Progress < 10% </option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="review-field">
                                            <div class="form-group">
                                                <label for="actual_physical">Actual Physical Progress</label>
                                                <select name="actual_physical[]" id="actual_physical" class="form-control lastUpdatedFilters" multiple="multiple">

                                                    <option value="0-0">0%</option>
                                                    <?php for ($i = 1; $i <= 9; $i++):
                                                        $min = ($i - 1) * 10 + 1;
                                                        $max = $i * 10;
                                                    ?>
                                                        <option value="<?= $min ?>-<?= $max ?>"><?= $min ?>% - <?= $max ?>%</option>
                                                    <?php endfor; ?>
                                                    <option value="91-99">91% - 99%</option>
                                                    <option value="100-100">100%</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="review-field">
                                            <div class="form-group">
                                                <label for="expected_physical">Expected Physical Progress</label>
                                                <select name="expected_physical[]" id="expected_physical" class="form-control lastUpdatedFilters" multiple="multiple">
                                                    <option value="0-0">0%</option>
                                                    <?php for ($i = 1; $i <= 9; $i++):
                                                        $min = ($i - 1) * 10 + 1;
                                                        $max = $i * 10;
                                                    ?>
                                                        <option value="<?= $min ?>-<?= $max ?>"><?= $min ?>% - <?= $max ?>%</option>
                                                    <?php endfor; ?>
                                                    <option value="91-99">91% - 99%</option>
                                                    <option value="100-100">100%</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="review-field">
                                            <div class="form-group">
                                                <label for="financial_progress">Financial Progress</label>
                                                <select name="financial_progress[]" id="financial_progress" class="form-control lastUpdatedFilters" multiple="multiple">
                                                    <option value="0-0">0%</option>
                                                    <?php for ($i = 1; $i <= 9; $i++):
                                                        $min = ($i - 1) * 10 + 1;
                                                        $max = $i * 10;
                                                    ?>
                                                        <option value="<?= $min ?>-<?= $max ?>"><?= $min ?>% - <?= $max ?>%</option>
                                                    <?php endfor; ?>
                                                    <option value="91-99">91% - 99%</option>
                                                    <option value="100-100">100%</option>
                                                </select>
                                            </div>
                                        </div>


                                        <div class="review-field btn-toolbar justify-content-end full-width">
                                            <button type="button" id="btnSearch" class="btn btn-primary mr-2" onclick="ProjectFinanceReportAjax11()">Search</button>
                                            <button type="button" id="btnReset" class="btn btn-secondary" onclick="resetFilters()">Reset</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="UrbanSimhasthReviewAjax">

            </div>
        </div>


        </div>


    </main>

    <?php $this->load->view('common/dashfooter'); ?>
    <?php $this->load->view('common/dashfoot'); ?>
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
    <script src="<?= base_url('assets/public/js/tasklist.init.js'); ?>"></script>
    <script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script> <!-- Init js -->
    <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/buttons.print.min.js'); ?>"></script>


    <script>
        $(document).ready(function() {

            ProjectFinanceReportAjax11();
            var dropdownConfigs = {

                '#filter_reprot_type': 'Select Reprot Type',
                '#filter_district_id': 'Select District',
                '#filter_department_id': 'Select Department',
                '#filter_agency_id': 'Select Agency',
                '#agency_id_dept': 'Select Agency',
                '#cost_range': '--Select--',
                '#project_id': '--Select--',
                '#project_category_id': '--Select--',
                '#district_id': '--Select--',
                '#cost_range': '--Select--',
                '#actual_physical': '--Select--',
                '#expected_physical': '--Select--',
                '#financial_progress': '--Select--',

            };

            $.each(dropdownConfigs, function(selector, placeholder) {
                $(selector).multiselect({
                    includeSelectAllOption: true,
                    enableFiltering: true,
                    enableCaseInsensitiveFiltering: true,
                    buttonWidth: '100%',
                    maxHeight: 250,
                    nonSelectedText: placeholder,
                    buttonText: function(options, select) {
                        if (options.length === 0) {
                            return placeholder;
                        }
                        // Always show count for compact display
                        return options.length + ' selected';
                    }
                });

            });
            // $('#filter_report_date').datepicker({
            //     dateFormat: 'dd.mm.yy'
            // });

        });

        function resetFilters() {
            // ── 1. Reset all multiselect dropdowns ────────────────────────
            $('#filter_reprot_type').multiselect('deselectAll', false);
            $('#filter_reprot_type').multiselect('updateButtonText');

            $('#filter_district_id').multiselect('deselectAll', false);
            $('#filter_district_id').multiselect('updateButtonText');

            $('#filter_department_id').multiselect('deselectAll', false);
            $('#filter_department_id').multiselect('updateButtonText');

            $('#filter_agency_id').multiselect('deselectAll', false);
            $('#filter_agency_id').multiselect('updateButtonText');

            // ── 2. Destroy existing DataTable ─────────────────────────────
            if ($.fn.DataTable.isDataTable('.departmentSectionTable')) {
                $('.departmentSectionTable').DataTable().destroy();
            }

            // ── 3. Reload data with empty filters ─────────────────────────
            ProjectFinanceReportAjax11();
        }

        // function exportPptReport() {
        //     var btn = event.target.closest('button');
        //     btn.disabled = true;
        //     btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Exporting…';

        //     // ✅ Build a form and submit it — triggers file download directly
        //     var form = document.createElement('form');
        //     form.method = 'POST';
        //     form.action = '<?= base_url('PMISReport/UrbanSimhasthReview/ExportPptDirect') ?>';
        //     form.target = '_blank'; // download in new tab

        //     // ✅ Send current filter values so export matches what user sees
        //     var filters = filterData(); // your existing filterData() function
        //     Object.keys(filters).forEach(function(key) {
        //         var input = document.createElement('input');
        //         input.type = 'hidden';
        //         input.name = key;
        //         input.value = Array.isArray(filters[key]) ?
        //             filters[key].join(',') :
        //             (filters[key] ?? '');
        //         form.appendChild(input);
        //     });

        //     // CSRF
        //     var csrf = document.createElement('input');
        //     csrf.type = 'hidden';
        //     csrf.name = '<?= $this->security->get_csrf_token_name() ?>';
        //     csrf.value = '<?= $this->security->get_csrf_hash() ?>';
        //     form.appendChild(csrf);

        //     document.body.appendChild(form);
        //     form.submit();
        //     document.body.removeChild(form);

        //     setTimeout(function() {
        //         btn.disabled = false;
        //         btn.innerHTML = '<i class="fa fa-file-powerpoint-o"></i> Export PPT';
        //     }, 3000);
        // }

        function filterData() {
            var selectedOption = $('#filter_reprot_type option:selected');
            let date = $('#filter_report_date').val(); // 2026-06-03
            date = date.split('-').reverse().join('.');

            return {
                filter_report_name: $('#filter_report_name').val(),
                filter_report_date: date,
                filter_reprot_type: $('#filter_reprot_type').val(),
                reprot_level_1: selectedOption.data('reprot_level_1'),
                reprot_level_2: selectedOption.data('reprot_level_2'),
                reprot_level_3: selectedOption.data('reprot_level_3'),
                filter_district_id: $('#filter_district_id').val(),
                filter_department_id: $('#filter_department_id').val(),
                filter_agency_id: $('#filter_agency_id').val(),
                project_id: $('#project_id').val(),
                is_critical: $('#is_critical').val(),
                project_category_id: $('#project_category_id').val(),
                project_priority: $('#project_priority').val(),
                monitoring_time: $('#monitoring_time').val(),
                committee_approval: $('#committee_approval').val(),
                mantri_approval: $('#mantri_approval').val(),
                financial_Year: $('#financial_Year').val(),
                budget_type: $('#budget_type').val(),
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
                actual_physical: $('#actual_physical').val(),
                expected_physical: $('#expected_physical').val(),
                financial_progress: $('#financial_progress').val(),
                color_red: $('#color_red').val(),
                red_name: $('#color_red option:selected').data('red_name'),
                red_diff: $('#color_red option:selected').data('red_diff'),
                color_yellow: $('#color_yellow ').val(),
                yellow_name: $('#color_yellow option:selected').data('yellow_name'),
                yellow_diff: $('#color_yellow option:selected').data('yellow_diff'),
                color_green: $('#color_green').val(),
                green_name: $('#color_green option:selected').data('green_name'),
                green_diff: $('#color_green option:selected').data('green_diff'),
            };
        }
        // function UrbanSimhasthReviewAjax() {
        //     loader(1);
        //     const filters = filterData();
        //     $.ajax({
        //         type: "POST",
        //         url: "<?php echo base_url('PMISReport/UrbanSimhasthReview/UrbanSimhasthReviewAjax'); ?>",
        //         data: filters,
        //         success: function(response) {
        //             console.log(response);
        //             $('#UrbanSimhasthReviewAjax').html(response);
        //             initDepartmentSectionTable()
        //             loader(0);
        //         }
        //     })

        // }
        // function UrbanSimhasthReviewAjax() {
        //     loader(1);
        //     const filters = filterData();
        //     $.ajax({
        //         type: "POST",
        //         url: "<?php echo base_url('PMISReport/UrbanSimhasthReview/UrbanSimhasthReviewAjax'); ?>",
        //         data: filters,
        //         success: function(response) {
        //             // 1. Inject template HTML into container
        //             $('#UrbanSimhasthReviewAjax').html(response);

        //             // 2. Parse the dynamic database rows from DOM attribute data safely
        //             const dataElement = document.getElementById("raw-project-data");
        //             if (dataElement) {
        //                 const slidesData = JSON.parse(dataElement.getAttribute("data-projects"));
        //                 initPptPreviewSystem(slidesData);
        //             }

        //             initDepartmentSectionTable();
        //             loader(0);
        //         }
        //     });
        // }


        function initDepartmentSectionTable() {

            var $table = $('.departmentSectionTable');

            if ($.fn.DataTable.isDataTable($table)) {
                $table.DataTable().destroy();
            }

            $table.DataTable({
                pageLength: 25,
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "All"]
                ],
                scrollX: true,
                dom: 'Blfrtip',

                buttons: [{
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel"></i> Export to Excel',
                    title: 'Timeline Exceed Project Report',
                    exportOptions: {
                        columns: ':visible'
                    }
                }]
            });
        }


        function ProjectFinanceReportAjax11() {
            loader(1);
            const filters = filterData();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url('PMISReport/UrbanSimhasthReview/ProjectFinanceReportAjax11'); ?>",
                data: filters,
                success: function(response) {
                    // 1. Inject template HTML into container
                    $('#UrbanSimhasthReviewAjax').html(response);

                    // 2. Parse the dynamic database rows from DOM attribute data safely
                    // const dataElement = document.getElementById("raw-project-data");
                    // if (dataElement) {
                    //     const slidesData = JSON.parse(dataElement.getAttribute("data-projects"));
                    //     initPptPreviewSystem(slidesData);
                    // }

                    // initDepartmentSectionTable();
                    loader(0);
                }
            });
        }

        $(document).on('click', '#projectMonitoringListZoomBtn', function() {

            const elem = document.getElementById('departmentWiseTable');

            if (!document.fullscreenElement) {

                elem.requestFullscreen().then(() => {
                    $('#projectMonitoringListZoomIcon')
                        .removeClass('fa-expand')
                        .addClass('fa-compress');

                    $('#projectMonitoringListZoomBtn .btn-text')
                        .text('Exit Full Screen');
                });

            } else {

                document.exitFullscreen().then(() => {
                    $('#projectMonitoringListZoomIcon')
                        .removeClass('fa-compress')
                        .addClass('fa-expand');

                    $('#projectMonitoringListZoomBtn .btn-text')
                        .text('Full Screen');
                });
            }
        });
    </script>



</body>

</html>