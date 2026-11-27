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
<div>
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