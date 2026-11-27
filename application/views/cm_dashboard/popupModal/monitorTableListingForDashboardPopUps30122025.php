<div class="grid-view-tbl table-responsive mobile-table-view">
     <table id="PopupTableBasicDetailsTbl" class="datatable table table-striped table-bordered task_table_list PopupTableBasicDetails">
        <thead>
            <tr>
                <th class="text-center"><?= $this->lang->line('s_no') ?></th>
                <th class="text-left"><?= $this->lang->line('project_name') ?></th>
                <th class="text-center"><?= $this->lang->line('action') ?></th>
                <th class="text-left"><?= $this->lang->line('project_category') ?></th>
                <th class="text-left"><?= $this->lang->line('department') ?></th>
                <th> <?= $this->lang->line('executing_br_agency') ?> </th>
                <th><?= $this->lang->line('district_s') ?> </th>
                <th><?= $this->lang->line('critical') ?></th>
                <th class="d-none"><?= $this->lang->line('project_br_priority');?></th>
                <th>Divisonal Commiitte Approval</th>
                <th><?= $this->lang->line('cs_committee_approval');?></th>
                <th><?= $this->lang->line('mantri_parishad_approval');?></th>
                <th><?= $this->lang->line('sfc_efc_psc_approvals');?></th>
                <th><?= $this->lang->line('budget_type');?></th>
                <th><?= $this->lang->line('dpr_status');?></th>       
                <th><?= $this->lang->line('technical_sanction');?></th>
                <th><?= $this->lang->line('administrative_sanction');?></th>
                <th><?= $this->lang->line('tendar_call');?></th>
                <th><?= $this->lang->line('vendor_onboard');?></th>
                <th class="text-center"><?= $this->lang->line('project_br_plan');?></th>
                <th class="text-center"> <?= $this->lang->line('design_drawing');?> </th>
                <th class="text-center"><?= $this->lang->line('project_photos');?></th>

                <!-- <th  class="text-center" style="width: 15%" class="text-center">Start Date</th>
                                                        <th class="text-center" style="width: 10%" class="text-center">Completion Date</th> -->
                <th class="text-center"><?= $this->lang->line('sanctioned_amount') ?> <br> (<?= $this->lang->line('inr') ?>)</th>
                <!--<th class="text-center" style="width:9%" class="text-center"><?= $this->lang->line('photos_br_uploaded') ?></th>
                                            <th class="text-center" style="width:5%" class="text-center">Critical</th> -->
                <!-- <th class="text-center" class="text-center">Document</th> -->
                <th><?= $this->lang->line('physical_progress') ?></th>
                <th><?= $this->lang->line('financial_progress') ?></th>
                <th>Completion Date</th>
                <th>Manpower & Machinery</th>
                <th>NOC & Dependency</th>
                <th>Inspection</th>
                <th>Lokarpan & Bhoomipujan</th>
                <th><?= $this->lang->line('remark_letest') ?></th>
                <th>Latest Updated</th>
                <th class="text-center"><?= $this->lang->line('status') ?></th>
            </tr>
        </thead>
        <tbody id="listingTbody">
            <?php if (isset($deptProArr) && !empty($deptProArr)) {
                    $i = 1;
                    foreach ($deptProArr as $project) {
                        $projectRemark = remark_letest($project->project_id);
                ?>
                    <tr>
                        <td data-id="<?=$project->project_id?>" data-type="project" data-title="<?= $this->lang->line('s_no') ?>" class="text-center">
                            
                        <i class="fas fa-chart-line loadActualVsRequiredBtn d-none" data-id="<?=$project->project_id?>" aria-hidden="true" title="View Actual Vs Required Graph" style="color: rgb(0, 92, 175);"></i>
                        <?= $i ?></td>


                        <td data-title="<?= $this->lang->line('project_name') ?>">
                            <a class="project-name" href="<?= base_url('master/insertAndUpdateProjectData/' . encrypt($project->project_id . '-' . 'viewOnly')); ?>"> <?= $project->project_title; ?></a>

                            <?php if (!empty($projectRemark->project_remark)) { ?>
                                <hr class="my-1" />
                                <div class="remark-truncated " title="<?= htmlspecialchars($projectRemark->project_remark) ?>">
                                    <strong>Latest Remark :</strong>
                                    <?= nl2br($projectRemark->project_remark) ?>
                                </div>

                                <?php if (!empty($projectRemark->created_by) && !empty($projectRemark->created_date)) { ?>
                                    <div class="meta-info-wrapper">
                                        <span class="meta-left">
                                            <strong>By:</strong> <?= $projectRemark->created_by_name ?>
                                        </span>
                                        <span class="meta-right">
                                            <strong>Date:</strong> <?= date('d-m-Y', strtotime($projectRemark->created_date)) ?>
                                        </span>
                                    </div>
                                <?php }; ?>
                                <?php echo '<div class="action-btn-ic view-all-bt mt-1">
                                                <span class="viewAllRemarkBtn text-link-bt" 
                                                    data-projectid="' . $project->project_id . '" 
                                                    data-toggle="modal" 
                                                    data-title_label="Project Remarks" 
                                                    data-target="#dynamicModal">
                                                    <i class="fas fa-eye"></i> View All Remark
                                                </span>
                                            </div>';
                                    ?>
                            <?php }; // Project Remark End if ?>

                            <?php $ProjectprofilePhoto = get_project_profile_photos($project->project_id); ?>

                                <?php if (!empty($ProjectprofilePhoto)) {?>
                                <a class="text-primary glightbox-profile " href="<?php echo base_url('uploads/location_document/'.$ProjectprofilePhoto[0]->photo_path); ?>" data-gallery="profile-gallery" data-title="Proposed Profile">
                                        <i class="fas fa-image"></i> <small>Proposed 2D/3D/Sectional Image</small>
                                    </a>
                                    <!-- Hidden additional images for Lightbox -->
                                    <?php for ($ik = 1; $ik < count($ProjectprofilePhoto); $ik++) { ?>
                                        <a href="<?php echo base_url('uploads/location_document/'.$ProjectprofilePhoto[$ik]->photo_path); ?>" data-gallery="profile-gallery" class="glightbox-profile" style="display:none;"></a>
                                    <?php }; ?>
                                <?php }else{ ?>
                                    <span class="text-muted">No profile photos</span>
                                <?php }; ?>


                            

                        </td><!--Project Name-->
                        <td data-title="<?= $this->lang->line('action') ?>" class="text-center">
                            <div class="action-btn-ic">
                                <?php if (userPermission('update_project')) { ?>
                                    <a class="text-success" href="<?= base_url('master/insertAndUpdateProjectData/' . encrypt($project->project_id)); ?>">
                                        <i class="fa fa-edit"></i>Edit </a>
                                <?php } ?>
                                <a class="text-warning" href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($project->project_id)) ?>"
                                    target="_blank">
                                    <i class="fas fa-eye"></i>View
                                </a>
                                <a class="text-primary" href="<?= base_url('ProjectMonitoring/downloadPIPpdf/' . encrypt($project->project_id)) ?>"
                                    target="_blank">
                                    <i class="far fa-file-pdf"></i>Report
                                </a>
                                <a class="text-success deleteproject d-none" data-project_id="<?= encrypt($project->project_id); ?>" href="javascript:;">
                                    <i class="fa fa-trash"></i>Delete </a>

                                <a href="<?= base_url('Dashboard/downloadProjectPlanView/' . encrypt($project->project_id)); ?>" class="text-success">
                                <i class="fas fa-download"></i><span class="btn-text">Project Plan</span></a>

                            
                            </div>

                        </td>
                        <td data-title="<?= $this->lang->line('project_category') ?>">
                            <!-- <//?= isset($projectCategoryArr[$project->project_category_id]) && !empty($projectCategoryArr[$project->project_category_id])
                                    ? $projectCategoryArr[$project->project_category_id]
                                    : '-'; ?> -->
                                    <?=getcategoryNameById($project->project_category_id)?>
                        </td><!-- Project Category -->
                        <td data-title="<?= $this->lang->line('department') ?>"><?= $this->CommonMdl->getDptNameById($project->project_department_id); ?></td>
                        <td data-title="<?= $this->lang->line('executing_agency') ?>">
                            <?= getAgencyNameById($project->executing_agency_id) ?>
                        </td>
                        <td data-title="<?= $this->lang->line('district_s') ?>"><?= $project->districtNames ?></td>
                        <!-- Group name-->
                        <td
                            data-title="<?= $this->lang->line('critical') ?>"
                            class="<?= ($project->is_critical_project == 1) ? 'bg-green-text-white' : '' ?>">
                            <?= is_critical_project($project->is_critical_project); ?>
                        </td>

                        <td class="d-none" data-title="<?= $this->lang->line('project_br_priority') ?>"><?= project_priority($project->project_priority); ?></td>

                        <td data-title="Divisonal Commiitte Approval"

                            class="<?= getApprovalClass($project->division_committee_approval); ?>">
                            <?= cs_committee_approval($project->division_committee_approval); ?>

                            <?php if ($project->division_committee_approval == 1){ ?>
                                <br>
                                <small>
                                    <?php if (!empty($project->division_committee_approval_date)): ?>
                                        <?= date('d-m-Y', strtotime($project->division_committee_approval_date)) ?><br>
                                        <?= getDaysBetween2Dates($project->division_committee_approval_date, date('Y-m-d')); ?> Days 
                                    <?php else: ?>
                                        <span style="color:yellow;">Date Not Updated</span>
                                    <?php endif; ?>
                                    <br>
                                    <?php if (!empty($project->division_committee_sanctioned_amount)): ?>
                                        ₹ <?= convertToReadableFormatData($project->division_committee_sanctioned_amount) ?>
                                    <?php else: ?>
                                        <span style="color:yellow;">Amount Not Updated</span>
                                    <?php endif; ?>
                                    <!-- <br>
                                    <?php $remark = trim((string)($project->division_committee_completed_remark ?? '')); ?>
                                    <span class="remark-truncated" title="<?= htmlspecialchars($remark, ENT_QUOTES, 'UTF-8') ?>">
                                        <strong>Remark:</strong> <?= $remark ?: '-' ?>
                                    </span> -->
                                </small>
                            <?php } ?>
                            <?php if ($project->division_committee_approval == 2){ ?>
                                    <br>
                                    <small>
                                        <?php 
                                        $remark = trim((string)($project->division_committee_pending_remark ?? '')); 
                                        $remarkText = $remark ?: '-';
                                        $extraClass = empty($remark) ? 'blink-remark' : '';
                                        ?>
                                        <span class="remark-truncated <?= $extraClass ?>" 
                                            title="<?= htmlspecialchars($remark, ENT_QUOTES, 'UTF-8') ?>">
                                            <strong>Remark:</strong> <?= $remarkText ?>
                                        </span>
                                    </small>
                                <?php } ?>

                            <?php if ($project->division_committee_approval == 3){ ?>
                                <br>
                                <small>
                                    <?php 
                                    $remark = trim((string)($project->division_committee_not_required_remark ?? '')); 
                                    $remarkText = $remark ?: '-';
                                    $remarkColor = empty($remark) ? 'red' : 'inherit'; // blank hone par red
                                    ?>
                                    <span class="remark-truncated" 
                                        title="<?= htmlspecialchars($remark, ENT_QUOTES, 'UTF-8') ?>" 
                                        style="color:<?= $remarkColor ?>;">
                                        <strong>Remark:</strong> <?= $remarkText ?>
                                    </span>
                                </small>
                            <?php } ?>
                        </td>
                        <!-- cs_committee_approval -->
                        <td
                            data-title="<?= $this->lang->line('cs_committee_approval') ?>"

                            class="<?= getApprovalClass($project->committee_approval); ?>">
                            <?= cs_committee_approval($project->committee_approval); ?>

                            <?php if ($project->committee_approval == 1){ ?>
                                <br>
                                <small>
                                    <?php if (!empty($project->committee_approval_date)): ?>
                                        <?= date('d-m-Y', strtotime($project->committee_approval_date)) ?><br>
                                        <?= getDaysBetween2Dates($project->committee_approval_date, date('Y-m-d')); ?> Days 
                                    <?php else: ?>
                                        <span style="color:yellow;">Date Not Updated</span>
                                    <?php endif; ?>
                                    <br>
                                    <?php if (!empty($project->cs_sanctioned_amount)): ?>
                                        ₹ <?= convertToReadableFormatData($project->cs_sanctioned_amount) ?>
                                    <?php else: ?>
                                        <span style="color:yellow;">Amount Not Updated</span>
                                    <?php endif; ?>
                                    <!-- <br>
                                    <?php $remark = trim((string)($project->committee_completed_remark ?? '')); ?>
                                    <span class="remark-truncated" title="<?= htmlspecialchars($remark, ENT_QUOTES, 'UTF-8') ?>">
                                        <strong>Remark:</strong> <?= $remark ?: '-' ?>
                                    </span> -->
                                </small>
                            <?php } ?>

                            <?php if ($project->committee_approval == 2){ ?>
                                <br>
                                <small>
                                    <?php 
                                        $remark = trim((string)($project->committee_pending_remark ?? '')); 
                                        $remarkText = $remark ?: '-';
                                        $extraClass = empty($remark) ? 'blink-remark' : '';
                                        ?>
                                    <?php $remark = trim((string)($project->committee_pending_remark ?? '')); ?>
                                    <span class="remark-truncated <?= $extraClass ?>" title="<?= htmlspecialchars($remark, ENT_QUOTES, 'UTF-8') ?>">
                                        <strong>Remark:</strong> <?= $remark ?: '-' ?>
                                    </span>
                                </small>
                            <?php } ?>

                        <?php if ($project->committee_approval == 3){ ?>
                                <br>
                                <small>
                                    <?php $remark = trim((string)($project->committee_not_required_remark ?? '')); ?>
                                    <span class="remark-truncated" 
                                        title="<?= htmlspecialchars($remark, ENT_QUOTES, 'UTF-8') ?>"
                                        style="<?= $remark === '' ? 'color:red;' : '' ?>">
                                        <strong>Remark:</strong> <?= $remark ?: '-' ?>
                                    </span>
                                </small>
                            <?php } ?>
                        </td>
                        <!-- mantri_parishad_approval -->

                        <td data-title="<?= $this->lang->line('mantri_parishad_approval') ?>"
                        class="<?= getApprovalClass($project->mantri_approval); ?>">
                        
                        <?= mantri_parishad_approval($project->mantri_approval); ?>

                        <?php if ($project->mantri_approval == 1){ ?>
                            <br>
                            <small>
                                <?php if (!empty($project->mantri_approval_date)): ?>
                                    <?= date('d-m-Y', strtotime($project->mantri_approval_date)) ?><br>
                                    <?= getDaysBetween2Dates($project->mantri_approval_date, date('Y-m-d')) ?> Days
                                <?php else: ?>
                                    <span style="color:yellow;">Date Not Updated</span>
                                <?php endif; ?>

                                <br>
                                <?php if (!empty($project->mantri_sanctioned_amount)): ?>
                                    ₹ <?= convertToReadableFormatData($project->mantri_sanctioned_amount) ?>
                                <?php else: ?>
                                    <span style="color:yellow;">Amount Not Updated</span>
                                <?php endif; ?>

                                <!-- <br>
                                <?php 
                                    $remarkCompleted = trim((string)($project->mantri_completed_remark ?? '')); 
                                    $remarkCompletedSafe = htmlspecialchars($remarkCompleted, ENT_QUOTES, 'UTF-8');
                                ?>
                                <span class="remark-truncated" title="<?= $remarkCompletedSafe ?>">
                                    <strong>Remark:</strong> <?= $remarkCompletedSafe ?: '-' ?>
                                </span> -->
                            </small>
                        <?php } ?>

                        <?php if ($project->mantri_approval == 2){ ?>
                            <br>
                            <small>
                                <?php 
                                    $remarkPending = trim((string)($project->mantri_pending_remark ?? '')); 
                                    $remarkPendingSafe = htmlspecialchars($remarkPending, ENT_QUOTES, 'UTF-8');
                                    $extraClass = empty($remarkPendingSafe) ? 'blink-remark' : '';

                                ?>
                                <span class="remark-truncated <?=  $extraClass;?>" title="<?= $remarkPendingSafe ?>">
                                    <strong>Remark:</strong> <?= $remarkPendingSafe ?: '-' ?>
                                </span>
                            </small>
                        <?php } ?>

                    <?php if ($project->mantri_approval == 3){ ?>
                            <br>
                            <small>
                                <?php 
                                    $remarkNR = trim((string)($project->mantri_not_required_remark ?? '')); 
                                    $remarkNRSafe = htmlspecialchars($remarkNR, ENT_QUOTES, 'UTF-8');
                                ?>
                                <span class="remark-truncated <?= $remarkNR === '' ? 'text-danger' : '' ?>" 
                                    title="<?= $remarkNRSafe ?>">
                                    <strong>Remark:</strong> <?= $remarkNRSafe ?: '-' ?>
                                </span>
                            </small>
                        <?php } ?>

                    </td>

                        <!-- sfc_efc_psc_approvals -->
                        <td data-title="<?= $this->lang->line('sfc_efc_psc_approvals') ?>"
                            class="<?= getApprovalClass($project->sfc_efc_psc_approvals); ?>">

                            <?= sfc_efc_psc_approvals($project->sfc_efc_psc_approvals); ?>

                            <?php if ($project->sfc_efc_psc_approvals == 1){ // Completed ?>
                                <br>
                                <small>
                                    <?= !empty($project->sfc_efc_psc_type) ? ' Type : ' . $project->sfc_efc_psc_type : ' - '; ?> <br>

                                    <?php if (!empty($project->efc_psc_approval_date)): ?>
                                        Approval Date : <?= date('d-m-Y', strtotime($project->efc_psc_approval_date)) ?><br>
                                        <?= getDaysBetween2Dates($project->efc_psc_approval_date, date('Y-m-d')) ?> Days
                                    <?php else: ?>
                                        <span style="color:yellow;"> Approval Date : Not Updated</span>
                                    <?php endif; ?><br>

                                    <?php if (!empty($project->sfc_efc_psc_sanctioned_amount)): ?>
                                        ₹ <?= convertToReadableFormatData($project->sfc_efc_psc_sanctioned_amount) ?>
                                    <?php else: ?>
                                        <span style="color:yellow;">Amount Not Updated</span>
                                    <?php endif; ?>
                                    <!-- <br>

                                    <?php 
                                    $remarkCompleted = trim((string)($project->sfc_completed_remark ?? '')); 
                                    ?>
                                    <span class="remark-truncated"
                                        title="<?= htmlspecialchars($remarkCompleted, ENT_QUOTES, 'UTF-8') ?>">
                                        <strong>Remark:</strong> <?= htmlspecialchars($remarkCompleted, ENT_QUOTES, 'UTF-8') ?>
                                    </span> -->
                                </small>
                            <?php } ?>

                            <?php if ($project->sfc_efc_psc_approvals == 2): ?>
                                <br>
                                <small>
                                    <?= !empty($project->sfc_efc_psc_type) ? ' Type : ' . $project->sfc_efc_psc_type : ' - '; ?> <br>
                                    <?= !empty($project->efc_psc_pending_date) 
                                        ? 'Application Date: ' . date('d-m-Y', strtotime($project->efc_psc_pending_date)) . '<br>' . getDaysBetween2Dates($project->efc_psc_pending_date, date('Y-m-d')) . ' Days'  
                                        : 'Date Not Mentioned'; ?> <br>

                                    <?= !empty($project->sfc_efc_psc_sanctioned_amount) 
                                        ? ' ₹ ' . convertToReadableFormatData($project->sfc_efc_psc_sanctioned_amount) 
                                        : ''; ?>
                                    <br>

                                    <?php 
                                    $remarkPending = trim((string)($project->sfc_pending_remark ?? '')); 
                                    ?>
                                    <span class="remark-truncated"
                                        title="<?= htmlspecialchars($remarkPending, ENT_QUOTES, 'UTF-8') ?>">
                                        <strong>Remark:</strong> <?= htmlspecialchars($remarkPending, ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </small>
                            <?php endif; ?>

                            <?php if ($project->sfc_efc_psc_approvals == 3): ?>
                                <br>
                                <small>
                                    <?php 
                                    $remarkNR = trim((string)($project->sfc_not_required_remark ?? '')); 
                                    ?>
                                    <span class="remark-truncated"
                                        title="<?= htmlspecialchars($remarkNR, ENT_QUOTES, 'UTF-8') ?>">
                                        <strong>Remark:</strong> <?= htmlspecialchars($remarkNR, ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </small>
                            <?php endif; ?>

                        </td>


                        
                        <!-- ====================sfc_efc_psc  END ================================-->

                        <!-- ====================Budget Type Started ================================-->
                        <td data-title="<?= $this->lang->line('budget_type') ?>">
                            <?php // getBudgetHeadsCommaSalarated($project->budget_type); ?>
                            <?php
                                $donors = getDonorAgenciesAndAmounts($project->project_id);
                            //   print_r($donors);
                                    if (!empty($donors)){
                                            foreach ($donors as $donor) {
                                                if(!empty($donor->fund_sanctioned_amount)){
                                                echo  getAgencyNameById($donor->agency_id) . " : ₹" . convertToReadableFormatData($donor->fund_sanctioned_amount) . "<br>";
                                                }
                                            }
                                    }else{
                                        echo "No data";
                                    }
                                ?>
                        </td>

                        <!-- ====================Budget Type END ================================-->
                        <!-- ===================DPR TD Started =====================================-->
                        <?php
                                $dprStatus = $project->dpr_status;
                                $startDate = !empty($project->pro_start_date) 
                                    ? date('d-m-Y', strtotime($project->pro_start_date)) . '<br>' . getDaysBetween2Dates($project->pro_start_date, date('Y-m-d')) . ' Days' 
                                    : '';
                                $completionDate = !empty($project->pro_completion_date) 
                                    ? date('d-m-Y', strtotime($project->pro_completion_date)) . '<br>' . getDaysBetween2Dates($project->pro_completion_date, date('Y-m-d')) . ' Days' 
                                    : '';
                                $dprAmount = !empty($project->dpr_amount) 
                                    ? convertToReadableFormatData($project->dpr_amount) 
                                    : '';

                                // Default
                                $tdClass = 'bg-gray text-black';
                                $content = '<strong>DPR Not Submitted</strong>';

                                switch ($dprStatus) {
                                    case 1: // Under Preparation
                                        $tdClass = 'bg-red text-white';
                                        $content = '<strong>Under Preparation</strong>';
                                        if ($startDate) {
                                            $content .= '<br><small>Start Date: ' . $startDate . '</small>';
                                        }
                                        $remarkUP = htmlspecialchars(trim((string)($project->dpr_under_preparation_remark ?? '')), ENT_QUOTES, 'UTF-8');
                                        $content .= '<br><small><span class="remark-truncated" title="'.$remarkUP.'">
                                                        <strong>Remark:</strong> '.$remarkUP.'
                                                    </span></small>';
                                        break;

                                    case 2: // Prepared
                                        $tdClass = 'bg-green text-white';
                                        $content = '<strong>Prepared</strong>';

                                        // Completion Date
                                        if ($completionDate) {
                                            $content .= '<br><small>Completion Date: ' . $completionDate . '</small>';
                                        } else {
                                            $content .= '<br><small class="text-yellow">Completion Date Not Updated</small>';
                                        }

                                        // Amount
                                        if ($dprAmount) {
                                            $content .= '<br><small>Amount: ₹' . $dprAmount . '</small>';
                                        } else {
                                            $content .= '<br><small class="text-yellow">Amount Not Updated</small>';
                                        }

                                        // $remarkP = htmlspecialchars(trim((string)($project->dpr_prepared_remark ?? '')), ENT_QUOTES, 'UTF-8');
                                        // $content .= '<br><small><span class="remark-truncated" title="'.$remarkP.'">
                                        //                 <strong>Remark:</strong> '.$remarkP.'
                                        //             </span></small>';
                                        break;

                                    case 3: // Tender without DPR
                                        $tdClass = 'bg-yellow text-black';
                                        $content = '<strong>Tender without DPR</strong>';
                                        $remarkTD = htmlspecialchars(trim((string)($project->dpr_tender_with_dpr_remark ?? '')), ENT_QUOTES, 'UTF-8');
                                        $content .= '<br><small><span class="remark-truncated" title="'.$remarkTD.'">
                                                        <strong>Remark:</strong> '.$remarkTD.'
                                                    </span></small>';
                                        break;

                                    case 4: // Not Required
                                        $tdClass = 'bg-gray text-black';
                                        $content = '<strong>DPR Not Required</strong>';
                                        $remarkNR = htmlspecialchars(trim((string)($project->dpr_not_required_remark ?? '')), ENT_QUOTES, 'UTF-8');
                                        $content .= '<br><small><span class="remark-truncated" title="'.$remarkNR.'">
                                                        <strong>Remark:</strong> '.$remarkNR.'
                                                    </span></small>';
                                        break;
                                }
                                ?>

                                <td data-title="DPR" class="<?= $tdClass ?>" style="padding:10px;">
                                    <?= $content ?>
                                </td>

                        <!-- ===================DPR TD END =====================================-->
                        <!-- ===================Technical Section =====================================-->
                        <td data-title="Technical Sanction / DPR Status"
                                class="<?php
                                    if ($project->technical_sanction == 1) {
                                        echo 'bg-green text-white'; // Completed
                                    } elseif ($project->technical_sanction == 2) {
                                        echo 'bg-red text-white'; // Pending
                                    } elseif ($project->technical_sanction == 3) {
                                        echo 'bg-gray text-black'; // Not required
                                    } else {
                                        echo 'bg-red text-white'; // Not Updated
                                    }
                                ?>"
                            >
                                <?php if ($project->technical_sanction == 1): ?>
                                    <!-- Technical Sanction Completed -->
                                    <strong>Completed</strong>
                                    <br>
                                    <small>
                                        <?= !empty($project->technical_sanction_date) 
                                            ? 'Technical Sanction Date: ' . date('d-m-Y', strtotime($project->technical_sanction_date)) 
                                            : '<span style="color:yellow;">Date Not Updated</span>'; ?> <br>

                                        <?= !empty($project->technical_sanction_date) 
                                            ? 'Days: ' . getDaysBetween2Dates($project->technical_sanction_date, date('Y-m-d')) 
                                            : ''; ?> <br>

                                        <?= !empty($project->technical_sanction_amount) 
                                            ? 'Amount: ₹ ' . convertToReadableFormatData(str_replace(',', '',$project->technical_sanction_amount))
                                            : '<span style="color:yellow;">Amount Not Updated</span>'; ?> <br>

                                        <!-- <?php $remarkCompleted = trim((string)($project->technical_sanction_completed_remark ?? '')); ?>
                                        <span class="remark-truncated" title="<?= $remarkCompleted ?>">
                                            <strong>Remark:</strong> <?= $remarkCompleted ?>
                                        </span> -->
                                    </small>

                                <?php elseif ($project->technical_sanction == 2): ?>
                                    <!-- Technical Sanction Pending -->
                                    <strong>Pending</strong>
                                    <br>
                                    <small>
                                        <?php $remarkPending = trim((string)($project->technical_sanction_pending_remark ?? '')); ?>
                                        <span class="remark-truncated" title="<?= $remarkPending ?>">
                                            <strong>Remark:</strong> <?= $remarkPending ?>
                                        </span>
                                    </small>

                                <?php elseif ($project->technical_sanction == 3): ?>
                                    <!-- Only Remark (Not Required case) -->
                                    <small>
                                        <?php $remarkNR = trim((string)($project->technical_sanction_not_required_remark ?? '')); ?>
                                        <span class="remark-truncated" title="<?= $remarkNR ?>">
                                            <strong>Remark:</strong> <?= $remarkNR ?>
                                        </span>
                                    </small>

                                <?php else: ?>
                                    <!-- Technical Sanction Not Updated -->
                                    <strong>Not Updated</strong>
                                <?php endif; ?>


                                <?php if ($project->technical_sanction != 1): ?>
                                    <!-- DPR Status show only when TS is not completed -->
                                    <br>
                                    <?php if ($project->dpr_status == 1): ?>
                                        DPR Under Preparation
                                        <br>
                                        <small>
                                            <?= !empty($project->pro_start_date) 
                                                ? 'Start Date: ' . date('d-m-Y', strtotime($project->pro_start_date)) 
                                                : 'Date Not Mentioned'; ?> <br>
                                            <?= !empty($project->pro_start_date) 
                                                ? 'Days: ' . getDaysBetween2Dates($project->pro_start_date, date('Y-m-d')) 
                                                : ''; ?>
                                        </small>

                                    <?php elseif ($project->dpr_status == 2): ?>
                                        DPR Prepared
                                        <br>
                                        <small>
                                            <?= !empty($project->pro_start_date) 
                                                ? 'Start Date: ' . date('d-m-Y', strtotime($project->pro_start_date)) 
                                                : '<span>Start Date Not Updated</span>'; ?> <br>
                                            <?= !empty($project->pro_start_date) 
                                                ? 'Days: ' . getDaysBetween2Dates($project->pro_start_date, date('Y-m-d')) 
                                                : ''; ?> <br>
                                            <?= !empty($project->pro_completion_date) 
                                                ? 'Completion Date: ' . date('d-m-Y', strtotime($project->pro_completion_date)) 
                                                : '<span>Completion Date Not Updated</span>'; ?> <br>
                                            <?= !empty($project->dpr_amount) 
                                                ? 'DPR Amount: ₹ '.convertToReadableFormatData($project->dpr_amount) 
                                                : '<span>Amount Not Updated</span>'; ?>
                                        </small>

                                    <?php elseif ($project->dpr_status == 3): ?>
                                        Tender without DPR

                                    <?php elseif ($project->dpr_status == 4): ?>
                                        DPR Not Required

                                    <?php else: ?>
                                        DPR Status: Not Updated
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>


                        <!-- ===================Administrative Section=====================================-->
                        <td data-title="Administrative Sanction"
                                class="<?php
                                    if ($project->administrative_sanction == 1) {
                                        echo 'bg-green text-white'; // Green for completed
                                    } elseif ($project->administrative_sanction == 2) {
                                        echo 'bg-red text-white'; // Red for pending
                                    } elseif ($project->administrative_sanction == 3) {
                                        echo 'bg-gray text-black'; // Gray for not required
                                    } else {
                                        echo 'bg-red text-white'; // Default red
                                    }
                                ?>"
                            >
                                <?php if ($project->administrative_sanction == 1): ?>
                                    Completed
                                    <br>
                                    <small>
                                        <!-- Date -->
                                        <?php if (!empty($project->administrative_sanction_date)): ?>
                                            Date: <?= date('d-m-Y', strtotime($project->administrative_sanction_date)) ?>
                                        <?php else: ?>
                                            <span style="color:yellow;">Date Not Updated</span>
                                        <?php endif; ?>
                                        <br>

                                        <!-- Days -->
                                        <?php if (!empty($project->administrative_sanction_date)): ?>
                                            Days: <?= getDaysBetween2Dates($project->administrative_sanction_date, date('Y-m-d')) ?>
                                        <?php endif; ?>
                                        <br>

                                        <!-- Amount -->
                                        <?php if (!empty($project->administrative_sanction_amount)): ?>
                                            Amount: ₹ <?= convertToReadableFormatData($project->administrative_sanction_amount) ?>
                                        <?php else: ?>
                                            <span style="color:yellow;">Amount Not Updated</span>
                                        <?php endif; ?>
                                        

                                        <!-- <br> <?php $remarkCompleted = trim((string)($project->administrative_sanction_completed_remark ?? '')); ?>
                                        <span title="<?= $remarkCompleted ?>">
                                            <strong>Remark:</strong> <?= $remarkCompleted ?>
                                        </span> -->
                                    </small>

                                <?php elseif ($project->administrative_sanction == 2): ?>
                                    Pending
                                    <br>
                                    <small>
                                        <?php
                                            if ($project->dpr_status == 2) {
                                                echo 'DPR Completed';
                                                if (!empty($project->pro_completion_date)) {
                                                    echo ' / Completed Date: ' . date('d-m-Y', strtotime($project->pro_completion_date));
                                                }
                                            } elseif ($project->dpr_status == 1) {
                                                echo 'DPR Pending';
                                            } elseif ($project->dpr_status == 4) {
                                                echo 'DPR Not Required';
                                            } else {
                                                echo 'DPR Not Updated';
                                            }
                                        ?>
                                        <br>
                                        <?php $remarkPending = trim((string)($project->administrative_sanction_pending_remark ?? '')); ?>
                                        <span title="<?= $remarkPending ?>">
                                            <strong>Remark:</strong> <?= $remarkPending ?>
                                        </span>
                                    </small>

                                <?php elseif ($project->administrative_sanction == 3): ?>
                                    Not Required
                                    <br>
                                    <?php $remarkNR = trim((string)($project->administrative_sanction_not_required_remark ?? '')); ?>
                                    <small>
                                        <span title="<?= $remarkNR ?>">
                                            <strong>Remark:</strong> <?= $remarkNR ?>
                                        </span>
                                    </small>

                                <?php else: ?>
                                    Not Updated
                                <?php endif; ?>
                            </td>


                        <!-- ===================Tender Call TD Started =====================================-->
                        <?php
                            $tenderClass = isset($tenderCallArr[$project->project_id]['callStatus'])
                                ? getTenderCallStatusClass($tenderCallArr[$project->project_id]['callStatus'])
                                : '';
                            ?>
                        <td data-title="<?= $this->lang->line('tendar_call') ?>" class="<?= $tenderClass ?>">
                                <?php
                                if (
                                    isset($tenderCallArr[$project->project_id]) &&
                                    !empty($tenderCallArr[$project->project_id]) &&
                                    trim($tenderCallArr[$project->project_id]['cntcall']) != '' &&
                                    trim($tenderCallArr[$project->project_id]['cntcall']) != '-'
                                ) {
                                    echo $tenderCallArr[$project->project_id]['cntcall'] . "<br>";

                                    if ($tenderCallArr[$project->project_id]['callStatus'] == 1) {
                                        echo "(Successfull)";
                                        echo "<br><small><b>Call Status</b></small>";

                                        // Technical Sanction
                                        if (!empty($project->technical_evaluation_date)) {
                                            echo "<br><small>T.E.: " . date('d-m-Y', strtotime($project->technical_evaluation_date)) . "/";
                                            echo getDaysBetween2Dates($project->technical_evaluation_date, date('Y-m-d')) . " Days</small>";
                                        } else {
                                            echo "<br><small><span style='color:yellow;'>T.E. Not Updated</span></small>";
                                        }

                                        // Financial Evaluation
                                        if (!empty($project->financial_evaluation_date)) {
                                            echo "<br><small>F.E.: " . date('d-m-Y', strtotime($project->financial_evaluation_date)) . "/";
                                            echo getDaysBetween2Dates($project->financial_evaluation_date, date('Y-m-d')) . " Days</small>";
                                        } else {
                                            echo "<br><small><span style='color:yellow;'>F.E. Not Updated</span></small>";
                                        }

                                        // Financial Sanction Date + Amount
                                        if (!empty($project->financial_sanction_date)) {
                                            echo "<br><small>F.S.: " . date('d-m-Y', strtotime($project->financial_sanction_date)) . "/";
                                            echo getDaysBetween2Dates($project->financial_sanction_date, date('Y-m-d')) . " Days";

                                            if (!empty($project->tender_financial_sanction_amount)) {
                                                echo "<br>Amount: ₹ " . convertToReadableFormatData($project->tender_financial_sanction_amount);
                                            } else {
                                                echo "<br><span style='color:yellow;'>Amount Not Updated</span>";
                                            }
                                            echo "</small>";
                                        } else {
                                            echo "<br><small><span style='color:yellow;'>F.S. Not Updated</span></small>";
                                            echo "<br><small><span style='color:yellow;'>Amount Not Updated</span></small>";
                                        }

                                    } elseif ($tenderCallArr[$project->project_id]['callStatus'] == 0) {
                                        echo "(Failed)";
                                    } else {
                                        echo "(In-Progress)";
                                        echo "<br><small><b>Call Status</b></small>";
                                        // Technical Sanction 
                                        if (!empty($project->technical_evaluation_date)) {
                                            echo "<br><small>T.E.: " . date('d-m-Y', strtotime($project->technical_evaluation_date)) . "/";
                                            echo getDaysBetween2Dates($project->technical_evaluation_date, date('Y-m-d')) . " Days</small>";
                                        } else {
                                            echo "<br><small><span style='color:red;'>T.E. Not Updated</span></small>";
                                        }

                                        // Financial Evaluation
                                        if (!empty($project->financial_evaluation_date)) {
                                            echo "<br><small>F.E.: " . date('d-m-Y', strtotime($project->financial_evaluation_date)) . "/";
                                            echo getDaysBetween2Dates($project->financial_evaluation_date, date('Y-m-d')) . " Days</small>";
                                        } else {
                                            echo "<br><small><span style='color:red;'>F.E. Not Updated</span></small>";
                                        }

                                        // Financial Sanction Date + Amount
                                        if (!empty($project->financial_sanction_date)) {
                                            echo "<br><small>F.S.: " . date('d-m-Y', strtotime($project->financial_sanction_date)) . "/";
                                            echo getDaysBetween2Dates($project->financial_sanction_date, date('Y-m-d')) . " Days";

                                            if (!empty($project->tender_financial_sanction_amount)) {
                                                echo "<br>Amount: ₹ " . convertToReadableFormatData($project->tender_financial_sanction_amount);
                                            } else {
                                                echo "<br><span style='color:red;'>Amount Not Updated</span>";
                                            }
                                            echo "</small>";
                                        } else {
                                            echo "<br><small><span style='color:red;'>F.S. Not Updated</span></small>";
                                            echo "<br><small><span style='color:red;'>Amount Not Updated</span></small>";
                                        }
                                    }
                                } else {
                                    echo '-';
                                }
                                ?>
                                </td>
                        <!-- ========================Vendor (Contractor) Onboard===================================== -->
                                <?php
                                // Set class based on conditions
                                $tdClass = ' bg-gray text-black ';
                            

                                if ($project->vender_onboard == 1) {
                                    $tdClass .= 'bg-light-green text-black ';
                                
                                }
                                if ($project->agreement_signed == 1) {
                                    $tdClass .= 'bg-medium-green text-white ';
                                
                                }
                                if ($project->work_order_issued == 1) {
                                    $tdClass .= 'bg-dark-green text-white ';
                                
                                }

                                // Clean agreement amount for formatting
                                $agAmount = (int) str_replace(',', '', (string)$project->agreement_amount);
                                ?>

                                <td class="<?= trim($tdClass) ?>">
                                    <!-- Vendor Onboard -->
                                    <?= ($project->vender_onboard == 1) ? 'Yes' : 'No'; ?>
                                    <br>
                                    <?php if ($project->vender_onboard == 0): ?>
                                        <small>
                                            <span class="remark-truncated"
                                                title="<?= htmlspecialchars((string)$project->vender_onboard_no_remark, ENT_QUOTES, 'UTF-8') ?>">
                                                Vendor Onboard Remark : <?= (string)$project->vender_onboard_no_remark ?>
                                            </span>
                                        </small>
                                    <?php endif; ?>

                                    <?php 
                                    // LOI
                                    if ($project->loi_issued == 1) {
                                        if (!empty($project->loi_date)) {
                                            echo "<br><small><strong>LOI:</strong> " . date('d-m-Y', strtotime($project->loi_date)) . "</small>";
                                        } else {
                                            echo "<small><strong>LOI:</strong> <span style='color:yellow;'>Not Updated</span></small>";
                                        }
                                        // echo '<small><span class="remark-truncated " 
                                        //         title="'.htmlspecialchars((string)$project->loi_issued_yes_remark, ENT_QUOTES, 'UTF-8').'">
                                        //         Remark : '.(string)$project->loi_issued_yes_remark.'</span></small>';
                                    } else {
                                        echo '<small><span class="remark-truncated" 
                                                title="'.htmlspecialchars((string)$project->loi_issued_no_remark, ENT_QUOTES, 'UTF-8').'">
                                            LOI Remark : '.(string)$project->loi_issued_no_remark.'</span></small>';
                                    }

                                    // Agreement
                                    if ($project->agreement_signed == 1) {
                                        if (!empty($project->agreement_date)) {
                                            echo "<br><small><strong>Agreement:</strong> " . date('d-m-Y', strtotime($project->agreement_date)) . "<br>";
                                            if (!empty($agAmount)) {
                                                echo "₹" . convertToReadableFormatData($agAmount);
                                            } else {
                                                echo "<span style='color:yellow;'>Amount Not Updated</span>";
                                            }
                                            echo "</small>";
                                        } else {
                                            echo "<br><small><strong>Agreement:</strong> <span style='color:yellow;'>Not Updated</span></small>";
                                        }
                                        // echo '<small><span class="remark-truncated" 
                                        //         title="'.htmlspecialchars((string)$project->agreement_signed_yes_remark, ENT_QUOTES, 'UTF-8').'">
                                        //         Remark : '.(string)$project->agreement_signed_yes_remark.'</span></small>';
                                    } else {
                                        echo '<small><span class="remark-truncated" 
                                                title="'.htmlspecialchars((string)$project->agreement_signed_no_remark, ENT_QUOTES, 'UTF-8').'">
                                            Agreement Signed Remark : '.(string)$project->agreement_signed_no_remark.'</span></small>';
                                    }

                                    // Work Order
                                    if ($project->work_order_issued == 1) {
                                        if (!empty($project->work_order_issued_date)) {
                                            echo "<br><small><strong>Work Order:</strong> " . date('d-m-Y', strtotime($project->work_order_issued_date)) . "</small>";
                                        } else {
                                            echo "<br><small><strong>Work Order:</strong> <span style='color:yellow;'>Not Updated</span></small>";
                                        }
                                        // echo '<small><span class="remark-truncated" 
                                        //         title="'.htmlspecialchars((string)$project->work_order_issued_yes_remark, ENT_QUOTES, 'UTF-8').'">
                                        //         Remark : '.(string)$project->work_order_issued_yes_remark.'</span></small>';
                                    } else {
                                        echo '<small><span class="remark-truncated" 
                                                title="'.htmlspecialchars((string)$project->work_order_issued_no_remark, ENT_QUOTES, 'UTF-8').'">
                                            Work order Issued Remark : '.(string)$project->work_order_issued_no_remark.'</span></small>';
                                    }
                                    ?>
                                </td>
                        <?php
                            // $planStatus = isProjectPlanReady($project->project_id); // 'Yes' or 'No' is_projectPlan
                            $planClass = '';
                            // Apply classes based on your logic
                            if ($project->is_projectPlan == 'Yes') {
                                $planClass = 'bg-green text-white';
                            } elseif ($project->is_projectPlan == 'No' && $project->vender_onboard == 1) {
                                $planClass = 'bg-red text-white';
                            } elseif ($project->is_projectPlan == 'No' && $project->vender_onboard == 0) {
                                $planClass = 'bg-gray text-black';
                            }
                            ?>

                        <td data-title="<?= $this->lang->line('project_br_plan') ?>" class="text-center <?= $planClass ?>">
                            <?= $project->is_projectPlan ?>

                            <?php if ($project->is_projectPlan == 'No' && $project->vender_onboard == 1): ?>
                                <br><small><strong>LOI Date :</strong> <?= !empty($project->loi_date) ? date('d-m-Y', strtotime($project->loi_date)) : '' ?>
                                </small>
                            <?php endif; ?>
                            <br> <small>Total Task: <?= $project->total_tasks; ?> </small>
                            <br> <small>Total Activity: <?= $project->total_activities; ?></small>
                            <br>  <a href="<?= base_url('Dashboard/downloadProjectPlanView/' . encrypt($project->project_id)); ?>" class="<?= $planClass ?>">
                                <i class="fas fa-download"></i><span class="">Project Plan</span></a>

                        </td>

                        <?php
                            $ddStatus = get_design_drawing_summary($project->project_id);

                        
                            $ddClass = '';
                            $ddText = '';

                            if ($ddStatus->total_drawings == 0 && ($project->work_order_issued=='' || $project->work_order_issued == 0)) {
                                $ddClass = 'bg-gray 1';
                                $ddText = 'Not Applicable';
                            }else if (empty($ddStatus) && $project->work_order_issued == 1) {
                                $ddClass = 'bg-red text-white 2';
                                $ddText = 'Not Updated';
                            }else if ($ddStatus->total_drawings == 0) {
                                    $ddClass = 'bg-red text-white 3';
                                    $ddText = 'Not Updated';
                            }
                                // Condition 1: $ddStatus->status_counts['Approved'] == $ddStatus->total_drawings →  Green
                                elseif ($ddStatus->status_counts['Approved'] == $ddStatus->total_drawings) {
                                    $ddClass = 'bg-green text-white 4';
                                }
                                // Condition 2: Approved > 0 → Light Green
                                elseif ($ddStatus->status_counts['Approved'] > 0) {
                                    $ddClass = 'bg-light-green text-white 5';
                                }
                                // Condition 3: Not Updated > 0 OR Rejected > 0 → Red
                                // elseif ($ddStatus->status_counts['Not Updated'] > 0 || $ddStatus->status_counts['Rejected'] > 0) {
                                //     $ddClass = 'bg-red text-white 6';
                                // }
                            
                                // Condition 4: Submitted > 0 OR Approval Pending > 0 → Yellow
                                elseif ($ddStatus->status_counts['Submitted'] > 0 || $ddStatus->status_counts['Approval Pending'] > 0) {
                                    $ddClass = 'bg-yellow 7';
                                }
                        
                            ?>
                        <td data-title="Design/Drawing Status" class="text-center <?= $ddClass ?>">
                        
                            <?= $ddText ?>
                            <?php 
                            if($ddStatus->total_drawings > 0){
                            foreach($ddStatus->status_counts as $ddstatuskey => $ddstatusVal){?>
                            <span class="viewDesignDrawingBtn text-link-bt" 
                                data-title_label='Design/Drawing List' 
                                data-toggle="modal" 
                                data-target="#dynamicModal"
                                data-projectid="<?= $project->project_id; ?>"
                                data-ddstatustype="<?= $ddstatuskey; ?>"
                                >
                                <p> <strong><?= $ddstatuskey;?>:</strong><?= $ddstatusVal;?></p>
                                </span>
                                <?php }  }?>
                        </td>
                        <!--========================== Project Photo =========================-->
                    <?php
                                // $photoInfo = get_last_photo_info($project->project_id); // अब ये last_date और total_photos दोनों देगा
                                $photoInfo =$project->photoInfo;
                                $lastPhotoDate = $photoInfo['last_date'];
                                $totalPhotos = $photoInfo['total_photos'];
                                if ($project->work_order_issued == 0) {
                                    $bgClass = 'bg-gray';
                                    $text = '';
                                }else
                                if (empty($lastPhotoDate)) {
                                    $bgClass = 'bg-red';
                                    $text = 'Photo not uploaded';
                                } else {
                                    // Days difference function से
                                    $daysDiff = getDaysBetween2Dates($lastPhotoDate, date('Y-m-d'));

                                    // Formatted date
                                    $dateFormatted = date('d M Y', strtotime($lastPhotoDate));

                                    // Text prepare
                                    $text  = "<strong>Last Updated:</strong> {$dateFormatted}";
                                    $text .= "<br>({$daysDiff} Days Back)";
                                    $text .= "<br><strong>Total Photos:</strong> {$totalPhotos}";

                                    if ($daysDiff > 8) {
                                        $bgClass = 'bg-yellow';
                                    } else {
                                        $bgClass = 'bg-green';
                                    }

                                    $text .= "<br><div class='action-btn-ic view-all-bt mt-1'>
                                                <span class='viewPhotosBtn text-link-bt' 
                                                    data-projectid='{$project->project_id}' 
                                                    data-toggle='modal' 
                                                    data-title_label='Project Photo & Video' 
                                                    data-target='#dynamicModal'>
                                                    <i class='fas fa-eye'></i> View All
                                                </span>
                                            </div>";
                                }
                                ?>

                                <td class="<?= $bgClass; ?>">
                                    <?= $text; ?>
                                </td>

                        <!--=============================== sanctioned_amount ================================-->

                        <td data-title="<?= $this->lang->line('sanctioned_amount') ?> / (<?= $this->lang->line('inr') ?>)" class="text-center">
                            <?php
                                if ($project->pro_group_type != 2) {
                                    if ((float)$project->mantri_sanctioned_amount > 0 && $project->mantri_sanctioned_amount != '') {
                                        echo ((!empty($project->mantri_sanctioned_amount) || $project->mantri_sanctioned_amount === '0')
                                            ? number_format((float)$project->mantri_sanctioned_amount / 10000000, 2, '.', '') . ' Cr'
                                            : '0.00 Cr');
                                    } elseif ((float)$project->cs_sanctioned_amount > 0 && $project->cs_sanctioned_amount != '') {
                                        echo ((!empty($project->cs_sanctioned_amount) || $project->cs_sanctioned_amount === '0')
                                            ? number_format((float)$project->cs_sanctioned_amount / 10000000, 2, '.', '') . ' Cr'
                                            : '0.00 Cr');
                                    } elseif ((float)$project->proposed_tentative_cost > 0  && $project->proposed_tentative_cost != '') {
                                        echo ((!empty($project->proposed_tentative_cost) || $project->proposed_tentative_cost === '0')
                                            ? number_format((float)$project->proposed_tentative_cost / 10000000, 2, '.', '') . ' Cr'
                                            : '0.00 Cr');
                                    }
                                } else {
                                    echo '-';
                                }

                                ?></td>

                        <!-- =============================physical_progress ==================================-->
                        <?php
                            $actualProgress = isset($progressArr[$project->project_id]['physical_progress']) && $progressArr[$project->project_id]['physical_progress'] !== ''
                                ? $progressArr[$project->project_id]['physical_progress'] : 0;
                            $expectedProgress = isset($progressArr[$project->project_id]['financial_progress']) && $progressArr[$project->project_id]['financial_progress'] !== ''
                                ? $progressArr[$project->project_id]['financial_progress'] : 0;
                            // Default
                            $tdClass = '';
                            $tdText  = 'Actual Till Date: ' . $actualProgress . '%<br>Exp.: ' . $expectedProgress . '%';

                            // Extra condition for loi_issued
                            if ($expectedProgress == 0) {
                                if ($project->loi_issued == 1) {
                                    $tdClass = 'bg-red text-white'; // Red
                                // $tdText  = 'Act.: ' . $actualProgress . '%';
                                    // if($project->is_projectPlan == 'Yes'){
                                    //      $tdText .='<br>  project plan created';
                                    // }else{
                                    //    $tdText  .='<br> No project plan created';
                                    // } 
                                } elseif ($project->loi_issued == 0) {
                                        $tdClass = 'bg-gray text-black'; // Gray
                                        $tdText  = '';
                                }
                            

                            } elseif ($actualProgress < $expectedProgress) {
                                $tdClass = 'bg-red text-white'; // Red
                            } elseif ($actualProgress == $expectedProgress) {
                                $tdClass = 'bg-light-green text-black'; // Light green
                            } elseif ($actualProgress > $expectedProgress) {
                                $tdClass = 'bg-dark-green text-white'; // Dark green
                            }
                            ?>

                        <td class="<?= $tdClass ?>" data-title="<?= $this->lang->line('physical_progress') ?> %"> <?= $tdText ?></td>

                        <!-- =============================financial_progress ==================================-->


                        <td data-title="<?= $this->lang->line('financial_progress') ?> %">
                            <?= !empty($project->financial_progress) ? $project->financial_progress : '0'; ?>%
                            <?php $fsProgressAmount =  !empty($project->fund_disbursed) ? '₹' . convertToReadableFormatData($project->fund_disbursed) : ''; ?>
                            <?= '<br>' . $fsProgressAmount . ' Cr.'; ?>
                        </td>

                        <!-- =============================expected_completion_date ==================================-->

                        <?php 
                                $actual_end_date = !empty($progressArr[$project->project_id]['actual_end_date']) 
                                    ? $progressArr[$project->project_id]['actual_end_date'] : 0;

                                $Planned_end_date = !empty($progressArr[$project->project_id]['Planned_end_date']) 
                                    ? $progressArr[$project->project_id]['Planned_end_date'] : 0; 
                            ?>

                            <td data-title="Completion Date">
                                <?php if($project->is_projectPlan == 'Yes'){ ?>
                                
                                    <!-- Planned Completion Date -->
                                    <strong>Planned Completion Date:</strong>
                                    <?php if(!empty($actual_end_date)){ ?>
                                        <?= date('d-m-Y', strtotime($actual_end_date)); ?>
                                        <br>
                                        <?= getDaysBetween2Dates($actual_end_date, date('Y-m-d')); ?> Days
                                    <?php } else { ?>
                                        <span style="color:red;">Not Available</span>
                                    <?php } ?>
                                    
                                    <br>
                                    
                                    <!-- Expected Completion Date -->
                                    <strong>Expected Completion Date:</strong>
                                    <?php if(!empty($Planned_end_date)){ ?>
                                        <?= date('d-m-Y', strtotime($Planned_end_date)); ?>
                                        <br>
                                        <?= getDaysBetween2Dates($Planned_end_date, date('Y-m-d')); ?> Days
                                    <?php } else { ?>
                                        <span style="color:red;">Not Available</span>
                                    <?php } ?>
                                
                                <?php } else { ?>
                                
                                    <!-- Only Expected Completion Date from Basic Info -->
                                    <strong>Expected Completion Date:</strong>
                                    <?php if(!empty($Planned_end_date)){ ?>
                                        <?= date('d-m-Y', strtotime($Planned_end_date)); ?>
                                        <br>
                                        <?= getDaysBetween2Dates($Planned_end_date, date('Y-m-d')); ?> Days
                                    <?php } else { ?>
                                        <span style="color:red;">Not Available</span>
                                    <?php } ?>
                                    
                                <?php } ?>
                            </td>


                        <!-- ==================================Manpower & Machinery===================================-->
                        <?php
                        
                            $mp_data = $project->mp_data;
                            // Default cell style
                            $cellStyle = '';
                            if (!empty($project->physical_progress) && $project->physical_progress > 0) {
                                if (empty($mp_data) || (empty($mp_data->no_of_manpower) && empty($mp_data->no_of_machinery))) {
                                    $cellStyle = 'background-color: red; color: white;'; // red background
                                }
                            }
                            ?>
                        <td data-title="Manpower Machinery" style="<?= $cellStyle ?>">
                            <?php
                                if (!empty($mp_data)) {
                                    echo "<strong>Date:</strong> " . date('d-m-Y', strtotime($mp_data->manpower_machinery_date)) . "<br>";
                                    echo "<strong>Manpower:</strong> " . $mp_data->no_of_manpower . "<br>";
                                    echo "<strong>Machinery:</strong> " . $mp_data->no_of_machinery . "<br>";
                                    echo '<div class="action-btn-ic view-all-bt mt-1">
                                                <span class="viewManpowerBtn text-link-bt" 
                                                    data-projectid="' . $project->project_id . '" 
                                                    data-toggle="modal" 
                                                    data-title_label="Manpower & Machinery" 
                                                    data-target="#dynamicModal">
                                                    <i class="fas fa-eye"></i> View All
                                                </span>
                                            </div>';
                                } else {
                                    echo "No data available";
                                }
                                ?>
                        </td>
                        <!--================================NOC & Dependency==================================-->
                        <?php $nocData = getProjectNocStatusCount($project->project_id); ?>
                        <td data-title="NOC">
                            <a href="javascript:void(0);"
                                class="viewNocDetail text-red"
                                data-projectid="<?= $project->project_id ?>"
                                data-status="0"
                                data-title_label="Pending NOCs">
                                <strong>Pending:</strong> <?= $nocData['pending'] ?? 0 ?>
                            </a><br>

                            <a href="javascript:void(0);"
                                class="viewNocDetail text-green"
                                data-projectid="<?= $project->project_id ?>"
                                data-status="1"
                                data-title_label="Completed NOCs">
                                <strong>Completed:</strong> <?= $nocData['completed'] ?? 0 ?>
                            </a><br>

                            <a href="javascript:void(0);"
                                class="viewNocDetail"
                                data-projectid="<?= $project->project_id ?>"
                                data-status="all"
                                data-title_label="All NOCs">
                                <strong>Total:</strong> <?= $nocData['total'] ?? 0 ?>
                            </a>
                        </td>


                        <!--================================inspection ==================================-->
                            <?php $inspectionData = getProjectInspectionSummary($project->project_id);
                                // print_r($inspectionData);
                            ?>
                            <td data-title="Inspections">
                                <a href="javascript:void(0);"
                                class="viewInspectionDetail text-red"
                                data-projectid="<?= $project->project_id ?>"
                                data-status="0"  
                                data-title_label="Pending Inspections">
                                <strong>Pending:</strong> <?= $inspectionData['pending'] ?? 0 ?>
                                </a><br>

                                <a href="javascript:void(0);"
                                class="viewInspectionDetail text-green"
                                data-projectid="<?= $project->project_id ?>"
                                data-status="1"  
                                data-title_label="Completed Inspections">
                                <strong>Completed:</strong> <?= $inspectionData['completed'] ?? 0 ?>
                                </a><br>

                                <!-- <a href="javascript:void(0);"
                                class="viewInspectionDetail"
                                data-projectid="<?= $project->project_id ?>"
                                data-status="all"
                                data-title_label="All Inspections">
                                <strong>Total:</strong> <?= $inspectionData['total'] ?? 0 ?>
                                </a> -->
                            </td>
                            
                            <!--================================Lokarpan & Bhoomipoojan ==================================-->
                                    <?php $bhoomiRecords = getProjectBhoomiRecords($project->project_id, $this); ?>

                                    <td>
                                        <?php
                                        if(!empty($bhoomiRecords)){
                                            foreach($bhoomiRecords as $rec){
                                                // Event label
                                                $label = ($rec->event_type == 1) ? 'Bhoomipujan' : 'Lokarpan';

                                                // Date
                                                $date = !empty($rec->event_date) ? date('d-m-Y', strtotime($rec->event_date)) : '-';

                                                // Status
                                                $status = '<span style="color:red;">Pending</span>';
                                                if($rec->status == 1){
                                                    $status = '<span style="color:red;">Pending</span>';
                                                } elseif($rec->status == 2){
                                                    $status = '<span style="color:green;">Completed</span>';
                                                }

                                                // Output in <p> tag
                                                echo "<p><strong>$label:</strong> $date $status</p>";
                                            }
                                        } else {
                                            echo '<p>No records found</p>';
                                        }
                                        ?>
                                    </td>


                        <td data-title="<?= $this->lang->line('remark_letest') ?>">
                            <?php
                                if (!empty($projectRemark) && !empty($projectRemark->project_remark)) { ?>
                                <span class="truncate" title="<?= $projectRemark->project_remark; ?>">
                                    <?php echo substr($projectRemark->project_remark, 0, 800); ?> 
                                </span>
                            <?php   } ?>
                        </td>
                        
                        <!-- <td><//?= isset($progressArr[$project->project_id]['physical_progress']) && $progressArr[$project->project_id]['physical_progress'] !== ''
                                ? $progressArr[$project->project_id]['physical_progress']
                                : '-'; ?>
                        </td>

                        <td>
                            <//?= isset($progressArr[$project->project_id]['financial_progress']) && $progressArr[$project->project_id]['financial_progress'] !== ''
                                ? $progressArr[$project->project_id]['financial_progress']
                                : '-'; ?>
                        </td> -->
                        <td data-title="Latest Updated" class="text-center 
                                <?php 
                                    if (!empty($project->updated_on)) {
                                        $daysCount = getDaysBetween2Dates($project->updated_on, date('Y-m-d'));
                                        echo ($daysCount > 8) ? 'bg-red text-white' : 'bg-green text-white';
                                    } else {
                                        echo 'bg-red';
                                    }
                                ?>
                            ">
                                <?php if (!empty($project->updated_on)): ?>
                                    <?= date('d-m-Y H:i', strtotime($project->updated_on)); ?>
                                    <br>
                                    <?php
                                        $daysCount = getDaysBetween2Dates($project->updated_on, date('Y-m-d'));
                                        echo ($daysCount > 8) 
                                            ? "<span style='color:white;'>{$daysCount} Days Back</span>"
                                            : "<span style='color:white;'>{$daysCount} Days Back</span>";
                                    ?>
                                <?php else: ?>
                                    -
                                    <br>
                                    <span style="color:white;">No Update</span>
                                <?php endif; ?>
                            </td>

                        <td data-title="<?= $this->lang->line('status') ?>" class="text-center">
                            <span class="badge <?= ($project->project_status == 1) ? 'badge-soft-success' : 'badge-soft-danger' ?>">
                                <?= ($project->project_status == 1) ? 'Active' : 'Inactive' ?>
                            </span>
                        </td>

                    </tr>
            <?php $i++;
                    }
                } ?>
        </tbody>
    </table>
</div>

 <!-- <div class="pagination-wrapper">
    <//?= $pagination ?>
</div> -->


 <!-- Reusable Modal -->
 <div class="modal simastha-modal fade" id="dynamicModal" tabindex="-1" role="dialog" aria-labelledby="dynamicManpowerModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
     <div class="modal-dialog modal-xl" role="document">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="dynamicModalLabel"></h5>
                 <button type="button" class="close dynamicModalClose"  aria-label="Close">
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


 <script>
     $(document).ready(function() {

     });
 </script>

 <style>
/* Common CSS for remark truncate */
.remark-truncated {
    display: -webkit-box;
    -webkit-line-clamp:3;   /* max 2 lines */
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: normal;
    cursor: pointer;
}
.blink-remark {
    font-weight: bold;
    animation: blink 1s infinite;
}

@keyframes blink {
    0%   { opacity: 1; }
    50%  { opacity: 0; }
    100% { opacity: 1; }
}
</style>