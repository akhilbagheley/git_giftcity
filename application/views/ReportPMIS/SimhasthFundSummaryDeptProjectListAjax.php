<div id="departmentWiseTable" class="zoom-section report-fullscreen-view custom_scrollbar">
    <div class="card shadow rounded-4 simhasth-card mb-0">
        <div class="card-header card-toolbar p-2">
            <h4 class="card-title"><?= htmlspecialchars($departmentName[0]->department) ?></h4>
            <div class="btn-toolbar">
                <button class="btn btn-info btn-sm " id="projectMonitoringListZoomBtn">
                    <i class="fa fa-expand" id="projectMonitoringListZoomIcon"></i><span class="btn-text">Full Screen</span>
                </button>

            </div>
        </div>
        <div class="card-body p-2">

            <div class="row mb-3">
                <div class="col-12">
                    <?php
                    $dprPending = 0;
                    $tech_SanctionPending = 0;
                    $admin_SanctionPending = 0;
                    $tender_pending = 0;
                    $techncialEvaluation_pending = 0;
                    $financialEvaluation_pending = 0;
                    $financialSanction_pending = 0;
                    $loa_pending = 0;
                    $agreement_pending = 0;
                    $workorder_pending = 0;
                    $total = 0;
                    foreach ($projectList as $project) {
                        if ($project->dpr_status == 1) { // DPR Pending
                            $dprPending++;
                        }
                        if (($project->dpr_status == 2) and ($project->technical_sanction == 2)) {
                            $tech_SanctionPending++;
                        }
                        if (($project->technical_sanction == 1 and $project->administrative_sanction == 2) or ($project->dpr_status == 4 and $project->administrative_sanction == 2)) {
                            $admin_SanctionPending++;
                        }
                        if ($project->administrative_sanction == 1 && ($project->tender_published == 0 && $project->loi_issued != '' && $project->loi_issued != null)) {
                            $tender_pending++;
                        }
                        if ($project->tender_published == 1 && ($project->technical_evaluation == 0 && $project->technical_evaluation != '' && $project->technical_evaluation != null)) {
                            $techncialEvaluation_pending++;
                        }
                        if ($project->tender_published == 1 && ($project->financial_evaluation == 0 && $project->financial_evaluation != '' && $project->financial_evaluation != null)) {
                            $financialEvaluation_pending++;
                        }
                        if ($project->tender_published == 1 && ($project->financial_sanction == 0 && $project->financial_sanction != '' && $project->financial_sanction != null)) {
                            $financialSanction_pending++;
                        }
                        if ($project->loi_issued == 0 && $project->loi_issued != '' && $project->loi_issued != null) {
                            $loa_pending++;
                        }
                        if ($project->agreement_signed == 0 && $project->agreement_signed != '' && $project->agreement_signed != null) {
                            $agreement_pending++;
                        }
                        if ($project->work_order_issued == 0 && $project->work_order_issued != '' && $project->work_order_issued != null) {
                            $workorder_pending++;
                        }
                        $total++;
                    }
                    ?>
                    <div id="statusKeyAccordion" class="status-key status-key-container">

                        <!-- Header (clickable) -->
                        <a href="javascript:void(0)" id="statusKeyHeading" class="status-title"
                            data-toggle="collapse"
                            data-target="#statusKeyCollapse"
                            aria-expanded="false"
                            aria-controls="statusKeyCollapse">
                            <span>Status Key</span> <i class="fa fa-chevron-down"></i>
                        </a>

                        <!-- Collapsible Content -->
                        <div id="statusKeyCollapse" class="collapse" data-parent="#statusKeyAccordion">

                            <div class="review-field mb-3 d-flex align-items-center">
                                <div class="multiple-selection-dropdown">
                                    <label class="font-weight-bold">Agency</label>
                                    <select class="form-control agency_select" id="agency_id_dept" name="agency_id" data-department-id="<?= $departmentName[0]->deprt_id; ?>" onchange="loadDeptProjectsData(this);statusKeyAjax(this);">
                                        <option value="">Select Agency</option>
                                        <?php if (!empty($agencyName)): ?>
                                            <?php foreach ($agencyName as $dataVal): ?>
                                                <option value="<?php echo $dataVal->agency_id; ?>">
                                                    <?php echo $dataVal->agency; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>
                            <div id="statuskeyAjax">
                                <?php if (!empty($total)): ?>
                                    <a href="javascript:void(0);" class="status-link"
                                        data-department-id="<?= $departmentName[0]->deprt_id; ?>" data-type=""
                                        onclick="loadDeptProjectsData(this)">
                                        <span class="status-item completed">
                                            <i class="fa fa-circle"></i> Show All
                                            <b><?= ($total == 0) ? '' : $total ?></b>
                                        </span>
                                    </a>
                                <?php endif; ?>

                                <?php if (!empty($dprPending)): ?>
                                    <a href="javascript:void(0);" class="status-link"
                                        data-department-id="<?= $departmentName[0]->deprt_id; ?>" data-type="dpr_pending"
                                        onclick="loadDeptProjectsData(this)">
                                        <span class="status-item dpr">
                                            <i class="fa fa-circle"></i> DPR Pending
                                            <b><?= ($dprPending == 0) ? '' : $dprPending ?></b>
                                        </span>
                                    </a>
                                <?php endif; ?>

                                <?php if (!empty($tech_SanctionPending)): ?>
                                    <a href="javascript:void(0);" class="status-link"
                                        data-department-id="<?= $departmentName[0]->deprt_id; ?>" data-type="technical_pending"
                                        onclick="loadDeptProjectsData(this)">
                                        <span class="status-item tech">
                                            <i class="fa fa-circle"></i> Technical Sanction Pending
                                            <b><?= ($tech_SanctionPending == 0) ? '' : $tech_SanctionPending ?></b>
                                        </span>
                                    </a>
                                <?php endif; ?>

                                <?php if (!empty($admin_SanctionPending)): ?>
                                    <a href="javascript:void(0);" class="status-link"
                                        data-department-id="<?= $departmentName[0]->deprt_id; ?>" data-type="administrative_pending"
                                        onclick="loadDeptProjectsData(this)">
                                        <span class="status-item action">
                                            <i class="fa fa-circle"></i> Administrative Sanction Pending
                                            <b><?= ($admin_SanctionPending == 0) ? '' : $admin_SanctionPending ?></b>
                                        </span>
                                    </a>
                                <?php endif; ?>

                                <?php if (!empty($tender_pending)): ?>
                                    <a href="javascript:void(0);" class="status-link"
                                        data-department-id="<?= $departmentName[0]->deprt_id; ?>" data-type="tender_pending"
                                        onclick="loadDeptProjectsData(this)">
                                        <span class="status-item action">
                                            <i class="fa fa-circle"></i> Tender Issue Pending
                                            <b><?= ($tender_pending == 0) ? '' : $tender_pending ?></b>
                                        </span>
                                    </a>
                                <?php endif; ?>

                                <?php if (!empty($techncialEvaluation_pending)): ?>
                                    <a href="javascript:void(0);" class="status-link"
                                        data-department-id="<?= $departmentName[0]->deprt_id; ?>" data-type="techncialEvaluation_pending"
                                        onclick="loadDeptProjectsData(this)">
                                        <span class="status-item action">
                                            <i class="fa fa-circle"></i> Technical Evaluation Pending
                                            <b><?= ($techncialEvaluation_pending == 0) ? '' : $techncialEvaluation_pending ?></b>
                                        </span>
                                    </a>
                                <?php endif; ?>

                                <?php if (!empty($financialEvaluation_pending)): ?>
                                    <a href="javascript:void(0);" class="status-link"
                                        data-department-id="<?= $departmentName[0]->deprt_id; ?>" data-type="financialEvaluation_pending"
                                        onclick="loadDeptProjectsData(this)">
                                        <span class="status-item action">
                                            <i class="fa fa-circle"></i> Financial Evaluation Pending
                                            <b><?= ($financialEvaluation_pending == 0) ? '' : $financialEvaluation_pending ?></b>
                                        </span>
                                    </a>
                                <?php endif; ?>

                                <?php if (!empty($financialSanction_pending)): ?>
                                    <a href="javascript:void(0);" class="status-link"
                                        data-department-id="<?= $departmentName[0]->deprt_id; ?>" data-type="financialSanction_pending"
                                        onclick="loadDeptProjectsData(this)">
                                        <span class="status-item action">
                                            <i class="fa fa-circle"></i> Financial Sanction Pending
                                            <b><?= ($financialSanction_pending == 0) ? '' : $financialSanction_pending ?></b>
                                        </span>
                                    </a>
                                <?php endif; ?>

                                <?php if (!empty($loa_pending)): ?>
                                    <a href="javascript:void(0);" class="status-link"
                                        data-department-id="<?= $departmentName[0]->deprt_id; ?>" data-type="loa_pending"
                                        onclick="loadDeptProjectsData(this)">
                                        <span class="status-item action">
                                            <i class="fa fa-circle"></i> LOI/LOA Pending
                                            <b><?= ($loa_pending == 0) ? '' : $loa_pending ?></b>
                                        </span>
                                    </a>
                                <?php endif; ?>

                                <?php if (!empty($agreement_pending)): ?>
                                    <a href="javascript:void(0);" class="status-link"
                                        data-department-id="<?= $departmentName[0]->deprt_id; ?>" data-type="agreement_pending"
                                        onclick="loadDeptProjectsData(this)">
                                        <span class="status-item action">
                                            <i class="fa fa-circle"></i> Agreement Pending
                                            <b><?= ($agreement_pending == 0) ? '' : $agreement_pending ?></b>
                                        </span>
                                    </a>
                                <?php endif; ?>

                                <?php if (!empty($workorder_pending)): ?>
                                    <a href="javascript:void(0);" class="status-link"
                                        data-department-id="<?= $departmentName[0]->deprt_id; ?>" data-type="workorder_pending"
                                        onclick="loadDeptProjectsData(this)">
                                        <span class="status-item action">
                                            <i class="fa fa-circle"></i> Work Order Pending
                                            <b><?= ($workorder_pending == 0) ? '' : $workorder_pending ?></b>
                                        </span>
                                    </a>
                                <?php endif; ?>

                            </div>

                        </div>
                    </div>



                </div>
            </div>
            <div class="table-responsive  table-grid-view table-responsive custom_scrollbar mobile-table-view">
                <button type="button" class="btn btn-danger btn-sm"
                    onclick="exportTableAsPpt('exportppt', 'Project Report', 'project_export')">
                    <i class="fa fa-file-powerpoint-o"></i> Export PPT
                </button>
                <table class="table table-bordered table-striped report-table departmentSectionTable" id="exportppt">
                    <thead class="header-dark header-bold"> <!-- Bootstrap 4 uses thead-dark -->
                        <tr>
                            <th>स. क्र </th>
                            <th>कार्य का नाम<br />कार्य का नाम ( हिन्दी )</th>
                            <th>बजट प्रावधान (करोड़ में )</th>
                            <th>मंत्री मंडलीय <br> समिति द्वारा अनुशंसित </th>
                            <!-- <th>बजट प्रावधान </th>
                                        <th>सिंहस्थ बजट </th> -->
                            <!-- <th>dpr status</th> -->
                            <th>डीपीआर </th>
                            <th>तकनीकी/प्रशासकीय स्वीकृति दिनांक</th>
                            <th>निविदा दिनांक</th>
                            <th>LOI-LOA/अनुबंध/कार्यादेश दिनांक </th>
                            <th>कार्य पूर्णता की दिनांक </th>
                            <th>
                                भौतिक प्रगति %
                            </th>
                            <th>वित्तीय प्रगति %</th>
                            <th>Land Acquisition</th>
                            <th>रिमार्क </th>
                        </tr>
                    </thead>
                    <tbody id="SimhasthFundSummaryProjectTableDataAjax">


                    </tbody>
                </table>
            </div>
        </div>
    </div>