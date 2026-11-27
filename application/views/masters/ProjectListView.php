<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Project List</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/newDash.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/dashboard-new.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/project.css'); ?>" />
    <!-- DataTables CSS -->
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/glightbox.min.css'); ?>" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>

    <style>
        table.dataTable thead th,
        table.dataTable thead td {
            position: sticky;
            top: 0;
        }

        .dataTables_wrapper .dataTables_scroll div.dataTables_scrollBody>table>thead>tr>th {
            padding-top: 0 !important;
            padding-bottom: 0 !important;
        }

        #ajaxPagination {
            text-align: right;
        }

        #ajaxPagination ul.pagination {
            display: inline-block;
            /* keeps pagination inline */
        }

        .project-list-tabs {
            border-bottom: 1px solid #dee2e6;
            margin-bottom: 1rem;
        }

        .project-list-tabs .nav-link {
            color: #475467;
            font-weight: 600;
        }

        .project-list-tabs .nav-link.active {
            color: #005eb8;
        }

        .developer-project-list-status {
            color: #667085;
            padding: 2rem;
            text-align: center;
        }

        #developerLedProjectsPanel .dlp-list-table th {
            white-space: nowrap;
        }

        #developerLedProjectsPanel .dlp-list-badge {
            background: #f2f4f7;
            border-radius: 999px;
            display: inline-block;
            padding: .25rem .6rem;
            text-transform: capitalize;
        }

        .onm-project-list-status {
            color: #667085;
            padding: 2rem;
            text-align: center;
        }

        #onmProjectsPanel .onm-list-table th {
            color: #ffffff;
            background-color: #087f6d !important;
            white-space: nowrap;
        }

        #onmProjectsPanel .onm-list-table td {
            min-width: 120px;
            vertical-align: middle;
        }

        #addProjectTypeModal .project-type-modal {
            max-width: 1120px;
        }

        #addProjectTypeModal .project-type-container {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        #addProjectTypeModal .project-type-card {
            width: 100%;
            min-width: 0;
        }

        #addProjectTypeModal .onm-project {
            border-color: #d99a18;
            background: #fffaf0;
        }

        #addProjectTypeModal .onm-icon {
            color: #9a6400;
            background: #ffe0a3;
        }

        #addProjectTypeModal .onm-btn {
            color: #ffffff;
            background: #b97900;
        }

        @media (max-width: 991.98px) {
            #addProjectTypeModal .project-type-modal {
                max-width: 720px;
            }

            #addProjectTypeModal .project-type-container {
                grid-template-columns: 1fr;
            }
        }
    </style>


</head>

<body>

    <?php $this->load->view('common/dashheader'); ?>
    <input type="hidden" id="prev_department_id">
    <input type="hidden" id="prev_project_id">
    <div class="main-view-area zoom-section" id="projectMonitoringListZoomSection">
        <div class="page-header-view py-2 mb-3">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2>Project Monitoring</h2>
                    <div class="btn-toolbar">
                        <button class="btn btn-info btn-sm " id="projectMonitoringListZoomBtn">
                            <i class="fa fa-expand mr-1" id="projectMonitoringListZoomIcon"></i><span class="btn-text">Full Screen</span>
                        </button>
                    </div>
                </div>
                <!-- Breadcrumb menu -->
            </div>
        </div>

        <!-- Filter Start Here -->
        <div class="container-fluid">
            <div class="main-body-content">

                <div class="card shadow-none rounded-4 simastha-card">
                    <div class="card-body p-2">
                        <div class="accordion filter-accordian dark-accordian-title" id="accordionSidebarCount">
                            <a class="accordian-btn collapsed" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseFilterCount" aria-expanded="false" aria-controls="collapseFilterCount">
                                <i class="fas fa-search"></i>
                                <span>Filter</span>
                            </a>
                            <div id="collapseFilterCount" class="collapse" aria-labelledby="headingFilterCount" data-parent="#accordionSidebarCount">
                                <div class="filter-accordian-content">
                                    <div class="counter-dashboard-card form-layout form-group-label">
                                        <div class="row">
                                            <div class="col-lg-3 col-sm-4 col-12">
                                                <div class="form-group">
                                                    <label for="department_id"><?= $this->lang->line('department') ?></label>
                                                    <div class="multiple-selection-dropdown">
                                                        <?php
                                                        $department_id = @$this->input->get('department_id'); ?>
                                                        <select class="form-control department_select" id="department_id"
                                                            name="department_id[]" multiple="multiple">
                                                            <?php if (!empty($departentList)) { ?>
                                                                <option value="0"><?= $this->lang->line('department') ?></option>
                                                                <?php foreach ($departentList as $dptVal) { ?>
                                                                    <option value="<?php echo $dptVal->agency_id; ?>"
                                                                        <?php if ($dptVal->agency_id == $department_id) {
                                                                            echo 'selected';
                                                                        } ?>>
                                                                        <?php echo $dptVal->agency_name; ?></option>
                                                            <?php }
                                                            } ?>
                                                        </select>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-lg-3 col-sm-4 col-12">
                                                <div class="form-group">
                                                    <label for="project_districts_id">District</label>
                                                    <select name="project_districts_id" id="project_districts_id" class="form-control project_districts_id">
                                                        <option value="">Select District</option>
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

                                            <div class="col-lg-3 col-sm-4 col-12">
                                                <div class="form-group">
                                                    <label for="is_critical"><?= $this->lang->line('critical') ?></label>
                                                    <div class="multiple-select-dropdown-v">
                                                        <?php $is_critical = @$this->input->get('is_critical'); ?>
                                                        <select name="is_critical" id="is_critical" class="form-control">
                                                            <option value="" selected><?= $this->lang->line('critical') ?></option>
                                                            <option value="1">Yes</option>
                                                            <option value="0">No</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-3 col-sm-4 col-12">
                                                <div class="form-group">
                                                    <label for="project_id"><?= $this->lang->line('project') ?></label>
                                                    <div class="multiple-select-dropdown-v">
                                                        <?php $pro_id = @$this->input->get('pro_id'); ?>
                                                        <select class="form-control" name="project_id" id="project_id">
                                                            <option value="" data-id="<?= encrypt('0') ?>"><?= $this->lang->line('project') ?></option>
                                                            <?php
                                                            if (!empty($projects)) {
                                                                foreach ($projects as $proVal) { ?>
                                                                    <option value="<?= $proVal->project_id; ?>"
                                                                        data-id="<?= encrypt($proVal->project_id) ?>"
                                                                        <?php if ($proVal->project_id == $pro_id) {
                                                                            echo 'selected';
                                                                        } ?>>
                                                                        <?= $proVal->project_title; ?></option>
                                                            <?php }
                                                            } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-3 col-sm-4 col-12">
                                                <div class="form-group">
                                                    <label for="project_category_id"><?= $this->lang->line('project_category') ?></label>
                                                    <div class="multiple-select-dropdown-v">

                                                        <?php $cate_id = @$this->input->get('project_category_id'); ?>
                                                        <select name="project_category_id" id="project_category_id" class="form-control">>
                                                            <option value="" data-id="<?= encrypt('0') ?>"><?= $this->lang->line('project_category') ?></option>
                                                            <?php
                                                            if (!empty($CategoryListArr)) { ?>
                                                                <?php foreach ($CategoryListArr as $cateVal) { ?>
                                                                    <option value="<?= $cateVal->project_category_id; ?>"
                                                                        data-id="<?= encrypt($cateVal->project_category_id) ?>"
                                                                        <?php if ($cateVal->project_category_id == $cate_id) {
                                                                            echo 'selected';
                                                                        } ?>>
                                                                        <?= $cateVal->category_name; ?></option>
                                                            <?php }
                                                            } ?>
                                                        </select>
                                                    </div>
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


                                            <div class="col-lg-3 col-sm-4 col-12 ">
                                                <div class="form-group">
                                                    <label for="committee_approval"><?= $this->lang->line('cs_committee_approval'); ?></label>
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
                                                    <label for="mantri_approval"><?= $this->lang->line('mantri_parishad_approval'); ?></label>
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
                                                    <label for="sfc_efc_psc_approvals"><?= $this->lang->line('sfc_efc_psc_approvals'); ?></label>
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
                                                    <label for="cost_range">Cost Range</label>
                                                    <select name="cost_range" id="cost_range" class="form-control lastUpdatedFilters">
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

                                            <div class="col-lg-3 col-sm-4 col-12 ">
                                                <div class="form-group">
                                                    <label for="last_updated">Last Updated</label>
                                                    <div class="multiple-select-dropdown-v">

                                                        <?php $last_updated = @$this->input->get('last_updated'); ?>

                                                        <select name="last_updated" id="last_updated" class="form-control">
                                                            <option value="">Last Updated</option>
                                                            <option value="7" <?= ($last_updated == '7') ? 'selected' : ''; ?>>Since 7 Days</option>
                                                            <option value="8-15" <?= ($last_updated == '8-15') ? 'selected' : ''; ?>>8 - 15 Days</option>
                                                            <option value="16-30" <?= ($last_updated == '16-30') ? 'selected' : ''; ?>>16 - 30 Days</option>
                                                            <option value="30+" <?= ($last_updated == '30+') ? 'selected' : ''; ?>>More than 30 Days</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>


                                            <div class="col-lg-3 col-sm-4 col-12 d-none">
                                                <div class="form-group">
                                                    <label for="start_date"><?= $this->lang->line('start_date') ?></label>
                                                    <div class="input-daterange input-group" data-provide="datepicker">
                                                        <input type="text" class="form-control text-left" id="start_date" placeholder="<?= $this->lang->line('start_date') ?>" name="">
                                                        <i class="fa fa-calendar-alt"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-sm-4 col-12 d-none">
                                                <div class="form-group">
                                                    <label for="end_date"><?= $this->lang->line('end_date') ?></label>
                                                    <div class="input-daterange input-group" data-provide="datepicker">
                                                        <input type="text" class="form-control text-left" id="end_date" placeholder="<?= $this->lang->line('end_date') ?>" name="">
                                                        <i class="fa fa-calendar-alt"></i>
                                                    </div>
                                                </div>
                                            </div>


                                            <div class="col-lg-12 col-12">
                                                <div class="form-group btn-toolbar filter-form-btn mt-0 justify-content-end">
                                                    <!-- <button type="button" class="btn btn-primary">Search</button> -->
                                                    <button type="button" class="btn btn-secondary" onclick="location.reload();"><?= $this->lang->line('clear') ?></button>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ./filter -->
                <div class="card shadow rounded-4 monitoring-card">
                    <div class="card-header px-2 py-1 d-flex justify-content-between align-items-center">
                        <h2 class="card-title">Projects List</h2>
                        <div class="btn-toolbar">
                            <div class="Add-Project"></div>
                            <div class="Export-Pdf"></div>
                        </div>
                    </div>
                    <div class="card-body zoom-content p-2 monitoring-list-view">
                        <?php if (!empty($this->session->flashdata('message'))) { ?>
                            <div class="alert alert-primary alert-dismissable" role="alert">
                                <?php echo $this->session->flashdata('message');
                                unset($_SESSION['message']); ?>
                            </div>
                        <?php  } ?>
                        <ul class="nav nav-tabs project-list-tabs" id="projectListTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link active" id="giftCityProjectsTab" data-toggle="tab" href="#giftCityProjectsPanel" role="tab" aria-controls="giftCityProjectsPanel" aria-selected="true">GIFT CITY Projects</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="developerLedProjectsTab" data-toggle="tab" href="#developerLedProjectsPanel" role="tab" aria-controls="developerLedProjectsPanel" aria-selected="false">Developer LED Projects</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="onmProjectsTab" data-toggle="tab" href="#onmProjectsPanel" role="tab" aria-controls="onmProjectsPanel" aria-selected="false">ONM Projects</a>
                            </li>
                        </ul>

                        <div class="tab-content" id="projectListTabContent">
                            <div class="tab-pane fade show active" id="giftCityProjectsPanel" role="tabpanel" aria-labelledby="giftCityProjectsTab">
                                <div class="table-responsive table-grid-view mobile-table-view monitoring-mobile-v custom_scrollbar">
                                    <div>
                                        <!-- Page size dropdown -->
                                        <label>Show
                                            <select id="pageSize">
                                                <option value="25">25</option>
                                                <option value="50" selected>50</option>
                                                <option value="100">100</option>
                                                <option value="200">200</option>
                                                <option value="300">300</option>
                                            </select>
                                            entries
                                        </label>
                                    </div>

                                    <div class="ajaxDataPopulate"></div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="developerLedProjectsPanel" role="tabpanel" aria-labelledby="developerLedProjectsTab">
                                <div id="developerLedProjectsContent" class="table-responsive">
                                    <div class="developer-project-list-status">Open this tab to load Developer LED Projects.</div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="onmProjectsPanel" role="tabpanel" aria-labelledby="onmProjectsTab">
                                <div id="onmProjectsContent" class="table-responsive">
                                    <div class="onm-project-list-status">Open this tab to load ONM Projects.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div id="addProjectTypeModal" data-backdrop="static" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="addProjectTypeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered project-type-modal" role="document">
            <div class="modal-content project-type-content">
                <div class="modal-header project-type-header">
                    <div>
                        <h5 class="modal-title" id="addProjectTypeModalLabel">Select Project Type</h5>
                        <p class="modal-subtitle">Choose the type of project you want to create</p>
                    </div>
                    <button type="button" class="close project-type-close text-dark" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body project-type-body">
                    <div class="project-type-container">
                        <!-- Normal Project Card -->
                        <a href="<?= base_url('master/insertAndUpdateProjectData'); ?>" class="project-type-card normal-project">
                            <div class="project-type-icon-wrapper normal-icon">
                                <div class="project-type-icon">
                                    <i class="fas fa-folder-plus"></i>
                                </div>
                            </div>
                            <h6 class="project-type-title">Normal Project</h6>
                            <p class="project-type-description">Create a standard project with basic setup and features.</p>
                            <button type="button" class="project-type-btn normal-btn">
                                Normal Project <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </a>

                        <!-- Development Lead Project Card -->
                        <a href="<?= base_url('DeveloperLeadProject'); ?>" class="project-type-card dev-project">
                            <div class="project-type-icon-wrapper dev-icon">
                                <div class="project-type-icon">
                                    <i class="fas fa-code-branch"></i>
                                </div>
                            </div>
                            <h6 class="project-type-title">Development Lead Project</h6>
                            <p class="project-type-description">Start a project with development lead features and advanced tools.</p>
                            <button type="button" class="project-type-btn dev-btn">
                                Development Lead Project <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </a>

                        <!-- ONM Project Card -->
                        <a href="<?= base_url('OnmProjectAdd'); ?>" class="project-type-card onm-project">
                            <div class="project-type-icon-wrapper onm-icon">
                                <div class="project-type-icon">
                                    <i class="fas fa-tools"></i>
                                </div>
                            </div>
                            <h6 class="project-type-title">ONM Projects</h6>
                            <p class="project-type-description">Create a project for operations and maintenance activities.</p>
                            <button type="button" class="project-type-btn onm-btn">
                                ONM Projects <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

  

    <div id="loadActualVsRequiredGraphModal" class="modal fade" role="dialog">
        <div class="modal-dialog" style="max-width: 70%;">
            <div class="modal-content" style="border: none;">
                <div class="modal-header">
                    <h4 class="modal-title" id="title" style="color: #fff;"></h4>
                    <button type="button" class="close" data-dismiss="modal" style="color: #fff;">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="card">
                        <div class="card-body" style="box-shadow: 0 0 4px 0 #aaa">
                            <figure class="highcharts-figure">
                                <div id="loadActualVsRequiredGraph"></div>
                            </figure>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <?php $this->load->view('common/dashfooter'); ?>
    <!-- JAVASCRIPT -->
    <?php $this->load->view('common/dashfoot'); ?>
    <!-- DataTables JS -->
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>
    <!-- DataTables Buttons extension -->
    <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
    <script src="<?= base_url('assets/public/js/tasklist.init.js'); ?>"></script>
    <script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/glightbox.min.js'); ?>"></script>


    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/highcharts.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/highcharts-3d.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/gantt.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/data.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/heatmap.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/drilldown.js">
    </script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/exporting.js">
    </script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/export-data.js">
    </script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/accessibility.js">
    </script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/bullet.js"></script>
    <script src="<?= base_url('assets/public/highcharts/core'); ?>/highcharts-more.js"></script>
    <script src="<?= base_url('assets/public/highcharts/core'); ?>/modules/solid-gauge.js"></script>
    <script src="<?= base_url('assets/public/highcharts/core'); ?>/modules/heatmap.js"></script>
    <script src="<?= base_url('assets/public/highcharts/core'); ?>/modules/treemap.js"></script>
    <script src="<?= base_url('assets/public/highcharts/core'); ?>/modules/xrange.js"></script>
    <script src="<?= base_url('assets/public/highcharts/core'); ?>/modules/pattern-fill.js"></script>
    <script src="<?= base_url('assets/public/js/owl.carousel.min.js') ?>"></script>
    <script src="<?= base_url('assets/public/js/jquery.fancybox.min.js') ?>"></script>
    <script src="<?= base_url('assets/public/js/highchart-custom-event.js') ?>"></script>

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

        var developerLedProjectsLoaded = false;
        $('#developerLedProjectsTab').on('shown.bs.tab', function() {
            if (developerLedProjectsLoaded) {
                return;
            }

            var $content = $('#developerLedProjectsContent');
            $content.html('<div class="developer-project-list-status"><i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Loading Developer LED Projects...</div>');

            $.ajax({
                url: '<?= site_url('DeveloperLeadProject/projectListAjax'); ?>',
                type: 'GET',
                dataType: 'html'
            }).done(function(response) {
                if (!$.trim(response)) {
                    $content.html('<div class="developer-project-list-status text-danger">The Developer LED Projects table could not be loaded.</div>');
                    return;
                }

                developerLedProjectsLoaded = true;
                $content.html(response);
            }).fail(function(xhr) {
                var message = xhr.status
                    ? 'Unable to load Developer LED Projects (HTTP ' + xhr.status + ').'
                    : 'Unable to load Developer LED Projects. Please try again.';
                $content.html('<div class="developer-project-list-status text-danger">' + message + '</div>');
            });
        });

        var onmProjectsLoaded = false;
        $('#onmProjectsTab').on('shown.bs.tab', function() {
            if (onmProjectsLoaded) {
                return;
            }

            var $content = $('#onmProjectsContent');
            $content.html('<div class="onm-project-list-status"><i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Loading ONM Projects...</div>');

            $.ajax({
                url: '<?= site_url('OnmProjectAdd/projectListAjax'); ?>',
                type: 'GET',
                dataType: 'html'
            }).done(function(response) {
                if (!$.trim(response)) {
                    $content.html('<div class="onm-project-list-status text-danger">The ONM Projects table could not be loaded.</div>');
                    return;
                }

                onmProjectsLoaded = true;
                $content.html(response);
            }).fail(function(xhr) {
                var message = xhr.status
                    ? 'Unable to load ONM Projects (HTTP ' + xhr.status + ').'
                    : 'Unable to load ONM Projects. Please try again.';
                $content.html('<div class="onm-project-list-status text-danger">' + message + '</div>');
            });
        });
    </script>


    <script>
        $(document).ready(function() {
            var lightbox = GLightbox({
                selector: '.glightbox-profile'
            });
            //  Project Monitoring List
            $('#projectMonitoringListZoomBtn').on('click', function() {
                $('#projectMonitoringListZoomSection').toggleClass('fullscreen');
                $('#projectMonitoringListZoomIcon').toggleClass('fa-expand fa-compress');
            });

        });
    </script>
    <script>
        $(document).ready(function() {
            //===============By Default Load Ajax Data ======================
            loadAjaxData();


            // Define multiselect dropdowns with placeholders
            const dropdownConfigs = {
                '#departmentDropdownSelect': 'Select Department',
                '#criticalDropdownSelect': 'Select Critical',
                '#projectDropdownSelect': 'Select Project',
                '#categoryDropdownSelect': 'Select Category',
                '#districtDropdownSelect': 'Select District',
                '#cmAnnouncementDropdownSelect': 'Select CM Announcement/National Priority',
                '#infraTypeDropdownSelect': 'Select Infra Type',
                '#monitoringFrequencyDropdownSelect': 'Select Monitoring Frequency'
            };

            // Initialize all multiselect dropdowns
            $.each(dropdownConfigs, function(id, placeholder) {
                $(id).multiselect({
                    includeSelectAllOption: true,
                    enableFiltering: true,
                    buttonWidth: "100%",
                    nonSelectedText: placeholder,
                });
            });
        });
    </script>

    <script type="text/javascript">
        $(document).on('click', '.deleteproject', function() {
            var project_id = $(this).data('project_id');
            swal({
                title: 'Are you sure?',
                text: "You won't be able to revert this !",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Delete'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        url: '<?= base_url('master/deleteProject'); ?>',
                        type: 'POST',
                        data: {
                            project_id: project_id,
                        },
                        success: function(response) {
                            var res = JSON.parse(response);
                            if (res.status == 1) {
                                swal('', res.message, 'success')
                                location.reload();

                            } else {
                                swal("", res.message);
                            }
                        }
                    });
                }
            })
        });


        $(".form-control").click(function() {
            $(this).parents(".bmd-form-group").siblings(".bmd-label-floating").addClass("is-focused");
        });

        $('#toggleFilter').click(function(event) {
            $('.filter_prodcuts').slideToggle();
        });
    </script>

    <script>
        $('.department_select').on("select2:select", function(e) {
            const selectedId = e.params.data.id;
            if (selectedId == 0) {
                $('.department_select > option').prop('selected', true);
            } else {
                $('.department_select > option[value="0"]').prop('selected', false);
            }
        });
        $('.department_select').on("select2:unselect", function(e) {
            const selectedId = e.params.data.id;
            if (selectedId == 0) {
                $('.department_select > option').prop('selected', false);
            } else {
                $('.department_select > option[value="0"]').prop('selected', false);
            }
        });
        $(function() {
            $("[name=project_length]").removeClass('custom-select');
        });
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();
            $('.department_select').select2({
                allowClear: true,
                selectOnClose: false,
                search: false,
                placeholder: "All Department",
            });
            // $('.department_select > option').prop('selected', 'selected').trigger("change");
        });


        function departmentChange() {
            var department_id = $('#department_id').val();
            var project_id = $('#project_id').val();
            var project_category_id = $('#project_category_id').val();
            var is_critical = $('#is_critical').val();
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();
            if (department_id == '' && project_id > 0) {
                // console.log("1 case");
                $('#project_id').val('');
                $('#project_category_id').val('');
                $('#is_critical').val('');
                $('#start_date').val('');
                $('#end_date').val('');
                project_id = '';
                project_category_id = '';
                is_critical = '';
                start_date = '';
                end_date = '';
            }
            $.ajax({
                type: "POST",
                url: "<?php echo base_url('Master/department_pro_list'); ?>",
                data: {
                    department_id: department_id ?? [],
                    project_id: project_id,
                    is_critical: is_critical,
                    project_category_id: project_category_id,
                    start_date: start_date,
                    end_date: end_date,
                },
                success: function(response) {
                    response = JSON.parse(response);
                    $('#project_id').html(response.project_list_option);
                    loadAjaxData();
                    $('#is_critical').removeClass('disabledashboard');
                    $('#start_date').removeClass('disabledashboard');
                    $('#end_date').removeClass('disabledashboard');
                    $('#project_category_id').removeClass('disabledashboard');
                }
            })
        }

        function setCriticalDepartment() {
            var project_id = $("#project_id option:selected").val();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url('Dashboard/getCriticalDepartment'); ?>",
                data: {
                    project_id: project_id
                },
                success: function(response) {
                    let responseParse = JSON.parse(response);
                    // console.log(responseParse);
                    $('#department_id').val(responseParse.data.department_id);

                    if (responseParse.data.is_critical == 1 || responseParse.data.is_critical == 0) {
                        $('#is_critical').val(responseParse.data.is_critical);
                    } else {
                        $('#is_critical').val('');
                    }

                    if (responseParse.data.project_category_id > 0) {
                        // console.log("if case");
                        $('#project_category_id').val(responseParse.data.project_category_id);
                    } else {
                        // console.log("case 3");
                        $('#project_category_id').val('');
                    }

                    if (responseParse.data.project_start_date != '') {
                        $('#start_date').val(responseParse.data.project_start_date);
                    } else {
                        $('#start_date').val('');
                    }

                    if (responseParse.data.project_completion_date != '') {
                        $('#end_date').val(responseParse.data.project_completion_date);
                    } else {
                        $('#end_date').val('');
                    }

                    if (responseParse.data.htmlProjectListFilter != '') {
                        $('#project_id').empty();
                        $('#project_id').append(responseParse.data.htmlProjectListFilter);
                    }
                }
            })
        }

        function loadAjaxData(offset = 0, urllink = '') {
            var ajaxurl = '<?= base_url('Master/getMonitoringListingTable'); ?>';
            if (offset > 0) {
                var ajaxurl = urllink;
            }

            var department_id = $("#department_id option:selected").map(function() {
                return $(this).val();
            }).get();

            var project_id = $("#project_id").val();
            var project_districts_id = $("#project_districts_id").val();
            var is_critical = $('#is_critical').val();
            var project_category_id = $('#project_category_id').val();
            var last_updated = $('#last_updated').val();
            var infrastructure_type = $('#infrastructure_type').val();
            var monitoring_time = $('#monitoring_time').val();
            var committee_approval = $('#committee_approval').val();
            var mantri_approval = $('#mantri_approval').val();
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
            var project_priority = $('#project_priority').val();
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();
            var pageSize = $.trim($('#pageSize').val());
            $.ajax({
                type: 'POST',
                url: ajaxurl,
                data: {
                    department_id: department_id,
                    project_id: project_id,
                    project_districts_id: project_districts_id,
                    is_critical: is_critical,
                    project_category_id: project_category_id,
                    project_priority: project_priority,
                    infrastructure_type: infrastructure_type,
                    monitoring_time: monitoring_time,
                    committee_approval: committee_approval,
                    mantri_approval: mantri_approval,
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
                    last_updated: last_updated,
                    start_date: start_date,
                    end_date: end_date,
                    per_page: offset,
                    pageSize: pageSize
                },
                beforeSend: function() {
                    loader(1);
                },
                success: function(response) {
                    if ($.fn.DataTable.isDataTable('.task_table_list')) {
                        $('.task_table_list').DataTable().destroy();
                    }

                    $(".ajaxDataPopulate").html(response);
                    let table = $('.task_table_list').DataTable({
                        scrollX: true,
                        scrollY: '800px',
                        scrollCollapse: true,
                        lengthChange: false,
                        paging: false,
                        info: false,
                        autoWidth: false,
                        fixedColumns: {
                            leftColumns: 3
                        },
                        fixedHeader: true,
                        pageLength: 100,
                        columnDefs: [{
                                targets: 0,
                                width: '40px'
                            },
                            {
                                targets: 1,
                                width: '350px'
                            },
                            {
                                targets: 2,
                                width: '90px'
                            },
                            {
                                targets: 3,
                                width: '90px'
                            },
                            {
                                targets: 4,
                                width: '170px'
                            },
                            {
                                targets: 5,
                                width: '90px'
                            },
                            {
                                targets: 6,
                                width: '90px'
                            },
                            {
                                targets: 7,
                                width: '50px'
                            },
                            {
                                targets: 8,
                                width: '50px'
                            },
                            {
                                targets: 9,
                                width: '100px'
                            }, // Divisional Committee Approval
                            {
                                targets: 10,
                                width: '90px'
                            },
                            {
                                targets: 11,
                                width: '90px'
                            },
                            {
                                targets: 12,
                                width: '90px'
                            },
                            {
                                targets: 13,
                                width: '90px'
                            },
                            {
                                targets: 14,
                                width: '90px'
                            },
                            {
                                targets: 15,
                                width: '90px'
                            },
                            {
                                targets: 16,
                                width: '90px'
                            },
                            {
                                targets: 17,
                                width: '250px'
                            },
                            {
                                targets: 18,
                                width: '250px'
                            },
                            {
                                targets: 19,
                                width: '80px'
                            },
                            {
                                targets: 20,
                                width: '80px'
                            },
                            {
                                targets: 21,
                                width: '80px'
                            },
                            {
                                targets: 22,
                                width: '90px'
                            },
                            {
                                targets: 23,
                                width: '90px'
                            },
                            {
                                targets: 24,
                                width: '90px'
                            },
                            {
                                targets: 25,
                                width: '90px'
                            },
                            {
                                targets: 26,
                                width: '90px'
                            },
                            {
                                targets: 27,
                                width: '90px'
                            },
                            {
                                targets: 28,
                                width: '90px'
                            },
                            {
                                targets: 29,
                                width: '150px'
                            },
                            {
                                targets: 30,
                                width: '250px'
                            },
                            {
                                targets: 31,
                                width: '90px'
                            },
                            {
                                targets: 32,
                                width: '60px'
                            }
                        ],

                        initComplete: function() {
                            <?php if (userPermission('add_project')) { ?>
                                $("div.Add-Project").html(
                                    '<button type="button" class="btn btn-raised btn-sm btn-success ml-2" data-toggle="modal" data-target="#addProjectTypeModal" title="Click to add Project">' +
                                    '<i class="fas fa-plus"></i> <strong><?= $this->lang->line('add_new_project') ?></strong></button>'
                                );
                            <?php } ?>

                            $("div.Export-Pdf").html(
                                '<a href="#" onclick="exportExcelFilterBased()" class="btn-sm btn-success ml-2 py-1">' +
                                '<i class="fas fa-file-excel"></i> <strong>Export Excel</strong></a>'
                            );

                            // Adjust table layout after rendering
                            var $table = $('#monitoringListingTable');
                            $table.css('table-layout', 'auto');

                            setTimeout(() => {
                                $table.css('table-layout', 'fixed');
                                table.columns.adjust().draw(false); // Adjust column widths
                                if (typeof lightboxInstance !== 'undefined') {
                                    lightboxInstance.destroy();
                                }
                                lightboxInstance = GLightbox({
                                    selector: '.glightbox-profile',
                                    onSlideAfterLoad: function(slide) {
                                        let title = slide.querySelector('.gslide-title');
                                        let bottom = slide.querySelector('.description-bottom');
                                        let desc = slide.querySelector('.gdesc-inner');

                                        if (title) title.style.display = 'none';
                                        if (desc) desc.style.display = 'none';
                                        if (bottom) bottom.style.display = 'none'; // ✅ Fixed this line
                                    }
                                });
                                loader(0);
                            }, 500); // small delay ensures rendering
                        }
                    });
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", error);
                    $(".ajaxDataPopulate").html('<div class="text-danger text-center p-3">Error loading data</div>');
                    loader(0);
                }
            });
        }
        $(document).on('click', '#ajaxPagination a', function(e) {
            e.preventDefault();
            var pageUrl = $(this).attr('href');
            var params = new URLSearchParams(pageUrl.split('?')[1]);
            var page = params.get('page') || 1;
            var pageSize = $.trim($('#pageSize').val());
            var limit = pageSize;
            var offset = (page - 1) * limit;
            loadAjaxData(offset, pageUrl);
        });
        $(document).on('change', '#pageSize', function(e) {
            e.preventDefault();
            var page = 1;
            var pageSize = $.trim($('#pageSize').val());
            var limit = pageSize;
            var offset = (page - 1) * limit;
            loadAjaxData(offset);
        });




        function exportExcelFilterBased() {
            $('#page-loader').fadeIn();
            var department_id = $('#department_id').val();
            var project_id = $("#project_id").val();
            var is_critical = $('#is_critical').val();
            var project_category_id = $('#project_category_id').val();
            var last_updated = $('#last_updated').val();
            var infrastructure_type = $('#infrastructure_type').val();
            var monitoring_time = $('#monitoring_time').val();
            var committee_approval = $('#committee_approval').val();
            var mantri_approval = $('#mantri_approval').val();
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
            var project_priority = $('#project_priority').val();
            var end_date = $('#end_date').val();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url('ProjectExcelExport/exportMonitoring'); ?>",
                data: {
                    department_id: department_id,
                    project_id: project_id,
                    is_critical: is_critical,
                    project_category_id: project_category_id,
                    project_priority: project_priority,
                    infrastructure_type: infrastructure_type,
                    monitoring_time: monitoring_time,
                    committee_approval: committee_approval,
                    mantri_approval: mantri_approval,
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
                    last_updated: last_updated
                },
                success: function(response) {
                    response = JSON.parse(response);
                    if (response.status == 'success') {
                        // Create a temporary <a> element
                        var link = document.createElement('a');
                        link.href = response.link; // Set the file link
                        link.download = ''; // Optional: Set a default filename if needed
                        document.body.appendChild(link); // Append the link to the body
                        link.click(); // Trigger the click event
                        document.body.removeChild(link); // Remove the link after triggering the download
                        $('#page-loader').fadeOut('slow')
                    } else {
                        alert('Error generating Excel file. Please try again.');
                    }
                    //   }
                }
            });
        }

        $(document).ready(function() {
            $(document).on('change', '#department_id', function() {
                setTimeout(() => {
                    var selectedValues = $(this).val(); // Get selected values
                    // console.log("selectedValues", selectedValues);
                    $('.select2-selection__rendered').empty();
                    selectedValues.forEach(function(value) {
                        var optionText = $('#department_id option[value="' + value + '"]').text();
                        $('.select2-selection__rendered').append('<li class="select2-selection__choice" title="' + optionText + '"><span class="select2-selection__choice__remove" role="presentation">x</span>' + optionText + '</li>');
                    });

                    $('#is_critical').val('');
                    $('#project_category_id').val('');
                    $('#project_id').val('');
                    $('#start_date').val('');
                    $('#end_date').val('');
                    // console.log(selectedValues);
                    if (selectedValues.length > 0 || (selectedValues.length == 1 && !selectedValues.includes('0'))) {
                        departmentChange();
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Please select at least one department.',
                            icon: 'warning',
                            confirmButtonText: 'OK'
                        });
                        departmentChange();
                    }

                }, 500);

            });

            $(document).on('change', '#is_critical', function() {
                departmentChange();
            });

            $(document).on('change', '#last_updated  ,#project_districts_id , #project_priority ,  #infrastructure_type , #monitoring_time ,#committee_approval ,#mantri_approval ,#sfc_efc_psc_type,#sfc_efc_psc_approvals,#dpr_status,#technical_sanction,#administrative_sanction,#tender_published,#technical_evaluation,#financial_evaluation,#financial_sanction,#loi_issued,#agreement_signed,#work_order_issued', function() {
                loadAjaxData();
            });

            $(document).on('change', '#project_id', function() {
                var project = $('#project_id option:selected').val();
                if (project == '') {
                    $('#is_critical').val('');
                    $('#project_category_id').val('');
                    $('#start_date').val('');
                    $('#end_date').val('');
                    $('#department_id').val('').trigger('change');
                } else {
                    $('#is_critical').val('');
                    $('#project_category_id').val('');
                    $('#start_date').val('');
                    $('#end_date').val('');
                    // $('#department_id').val('');
                    // console.log("case 2");
                    // setCriticalDepartment();
                    loadAjaxData();
                }
            });



            $(document).on('change', '#project_category_id', function() {
                // $('#department_id').val('');
                // $('#is_critical').val('');
                $('#project_id').val('');
                $('#start_date').val('');
                $('#end_date').val('');
                // setCriticalDepartment();
                departmentChange();
                // loadAjaxData();
            });

            $(document).on('change', '#start_date', function() {
                departmentChange();
            });

            $(document).on('change', '#end_date', function() {
                departmentChange();
            });
        });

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


        $(document).on('click', '.viewInspectionDetail', function() {
            $('#page-loader').fadeIn();
            const projectId = $(this).data('projectid');
            const status = $(this).data('status'); // 'all', 0, or 1
            const modalTitle = $(this).data('title_label');

            $('#dynamicModalLabel').text(modalTitle);
            $('#dynamicModalContent').html('Loading data...');

            $.ajax({
                url: '<?= base_url("ProjectListingAjax/ajaxGetInspectionDetails") ?>',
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
            $('#dynamicModal .modal-title').text(titleLabel);
            $('#dynamicModal .modal-body').html('Loading...');
            $('#dynamicModal').modal('show'); // FIX: added

            $.ajax({
                url: '<?= base_url("ProjectListingAjax/ajaxGetProjectDesignDrawing") ?>',
                type: "POST",
                data: {
                    project_id: projectId,
                    ddStatus: ddStatus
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
        $(document).on('click', '.dynamicModalClose', function() {
            $('#dynamicModal').modal('hide');
        });

        $(document).on('hidden.bs.modal', '.modal', function() {
            if ($('.modal:visible').length) {
                $('body').addClass('modal-open');
            }
        });

        $(document).on('click', '.loadActualVsRequiredBtn', function(e) {
            e.preventDefault();
            var id = $(this).attr('data-id');
            loadActualVsRequired(id);
        });

        function loadActualVsRequired(project_id) {
            loader(1);
            $.ajax({
                type: 'post',
                data: {
                    project_id: project_id
                },
                dataType: 'json',
                url: '<?= base_url('dashboard/log_history_graph'); ?>'
            }).done(function(data) {
                console.log("Helloooo", data);
                loadActualVsRequiredGraph(data);
                loader(0);

            }).fail(function(jqXHR, textStatus, errorThrown) {
                // If fail
                loader(0);

                console.log(textStatus + ': ' + errorThrown);
            });
        }

        function loadActualVsRequiredGraph(data) {
            $('#title').text("Project: " + data.project_title);
            Highcharts.chart('loadActualVsRequiredGraph', {
                chart: {
                    type: 'areaspline'
                },
                title: {
                    text: 'Actual Progress Vs. Required Progress'
                },

                xAxis: {
                    categories: data.graphDates
                },
                yAxis: {
                    title: {
                        text: 'Progress (in %)'
                    }
                },
                tooltip: {
                    shared: true,
                    valueSuffix: ' %'
                },
                credits: {
                    enabled: false
                },
                plotOptions: {
                    areaspline: {
                        fillOpacity: 0.5
                    }
                },
                series: data.graphData
            });
            $('#loadActualVsRequiredGraphModal').modal('show');
        }
    </script>

</body>

</html>