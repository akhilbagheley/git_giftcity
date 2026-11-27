<div class="details-card-view list-view-dt-grid">
    <div class="row">
        <div class="col-lg-12">
            <div class="box-header">
                <div class="profile__view">
                    <ul class="list__profile__view slider-fade">


                        <?php if (isset($projectprofilePhoto) && !empty($projectprofilePhoto)) { ?>
                            <?php foreach ($projectprofilePhoto as  $projectProfileImages) { ?>
                                <li>
                                    <a class="glightbox__profile stretched-link" data-gallery="profile-gallery" href="<?= base_url('uploads/location_document/' . $projectProfileImages->photo_path) ?>">
                                        <div class="image__block">
                                            <img src="<?= base_url('uploads/location_document/' . $projectProfileImages->photo_path) ?>" alt="profile-image" />
                                        </div>
                                    </a>
                                </li>
                            <?php }
                        } else { ?>
                            <li>
                                <a href="<?= base_url('new_assets/images/noprofile.png') ?>" class="glightbox__profile stretched-link" data-gallery="profile-gallery" title="Please Upload Project Profile photo in Basic Details Section">
                                    <div class="image__block">
                                        <img src="<?= base_url('new_assets/images/noprofile.png') ?>" alt="profile-image" />
                                    </div>
                                </a>
                            </li>
                        <?php }  ?>
                    </ul>
                </div>
                <h3 class="project-title-text"><?= $basicInfo['project_title'] ?? '-'; ?></h3>
                <p class="project-desc"><?= $basicInfo['project_details'] ?? '-'; ?></p>
                <div class="btn-toolbar-icon">
                    <button type="button" class="btn btn-primary" title="Stakeholder Details" data-toggle="modal" data-target="#stakeholderDetails"><i class="fas fa-users"></i></button>
                    <button type="button" class="btn btn-success" title="Contact Information" data-toggle="modal" data-target="#viewContactInformation"><i class="fas fa-address-book"></i></button>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 col-sm-12 mb-2">
            <div class="project-header-desc">
                <ul class="list-data-view">
                    <li class="w-100 mb-2">
                        <span class="list-data__label"><?= $this->lang->line('lead_department') ?></span>
                        <span class="list-data__value"><?= getAgencyNameById($basicInfo['project_department_id']) ?></span>
                    </li>
                    <li class="w-100">
                        <span class="list-data__label"><?= $this->lang->line('executing_agency') ?></span>
                        <span class="list-data__value"><?= getAgencyNameById($basicInfo['executing_agency_id']) ?></span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12 col-12 mb-2 px-1">
            <div class="full-progress-view">
                <?php
                $actualNum   = (!empty($actualProgressText)) ? (float)$actualProgressText : 0;
                $requiredNum = (!empty($expectedProgressText)) ? (float)$expectedProgressText : 0;

                $actualVal = ($actualNum > 0) ? number_format($actualNum, 2) . '%' : '0';
                $requiredVal = ($requiredNum > 0) ? number_format($requiredNum, 2) . '%' : '0';


                $actualClass = getDelayClass($actualNum, $requiredNum);



                $Project7daysbefore = getProject7DaysBeforeData($projectDetailsData->project_id);
                $oldProgress  = isset($Project7daysbefore->physical_progress)
                    ? (float)$Project7daysbefore->physical_progress
                    : 0;

                $oldRequired  = isset($Project7daysbefore->requiredPhysicalPercentage)
                    ? (float)$Project7daysbefore->requiredPhysicalPercentage
                    : 0;


                $progressDiff = (float)$actualNum - $oldProgress;
                $requiredDiff = (float)$requiredNum - $oldRequired;


                if ($progressDiff >= 0 && $requiredDiff > 0) {
                    if ($requiredDiff < $progressDiff) {
                        $progress7daysbeforeStyle = 'bg-green text-white';
                    } elseif ($requiredDiff > $progressDiff) {
                        $progress7daysbeforeStyle = 'bg-red text-white';
                    } else {
                        $progress7daysbeforeStyle = 'aa';
                    }
                } else {
                    $progress7daysbeforeStyle = 'bb';
                }


                $progressDiff = ($progressDiff > 0) ? number_format($progressDiff, 2) . '%' : '0';
                $requiredDiff = ($requiredDiff > 0) ? number_format($requiredDiff, 2) . '%' : '0';

                ?>
                <div class="stats-main-wrapper h-100">
                    <h3 class="review-stats-title">Physical Progress</h3>
                    <div class="review-stats-toolbar">
                        <div class="stats-main-card">
                            <p class="progress-heading">Actual Progress</p>

                            <div class="stats-grid">
                                <div class="stats-card <?= $actualClass; ?>">
                                    <span class="count-stats"><?= $actualVal; ?></span>
                                    <span class="label-stats">Actual</span>
                                </div>

                                <div class="stats-card">
                                    <span class="count-stats"><?= $requiredVal; ?></span>
                                    <span class="label-stats">Expected</span>
                                </div>
                            </div>
                        </div>

                        <div class="stats-main-card">
                            <p class="progress-heading">Progress in last 7 days</p>

                            <div class="stats-grid">
                                <div class="stats-card <?= $progress7daysbeforeStyle; ?>">
                                    <span class="count-stats"><?= $progressDiff; ?></span>
                                    <span class="label-stats">Actual</span>
                                </div>

                                <div class="stats-card">
                                    <span class="count-stats"><?= $requiredDiff; ?></span>
                                    <span class="label-stats">Expected</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-2 col-md-6 col-sm-12 mb-2">
            <?php
            if ($projectDetailsData->is_noc_dependency_requried == 1) { ?>

                <ul class="photo-status-list  h-100">
                    <li class="status-item h-100 day2_6 blink">Noc & Dependency <span style="font-size: 16px;"><br><b>Not required for this Project</b></span> </li>
                </ul>

            <?php  } else if (isset($NocDependencylistData) && !empty($NocDependencylistData)) {

                $Nocpending = $Noccompleted = 0;
                foreach ($NocDependencylistData as $nocDepenDencyData) {
                    if ($nocDepenDencyData->noc_status == 1) {
                        $Noccompleted = $Noccompleted + 1;
                    } else if ($nocDepenDencyData->noc_status == 0) {
                        $Nocpending = $Nocpending + 1;
                    }
                } ?>
                <div class="stats-main-wrapper">
                    <h3 class="review-stats-title">Noc & Dependency</h3>
                    <div class="review-stats-toolbar">
                        <div class="stats-card open-noc-table link-view pending-blink stats-pending-card">
                            <span class="count-stats"><?= $Nocpending ?></span>
                            <span class="label-stats">Pending</span>
                        </div>
                        <div class="stats-card link-view open-noc-table stats-success-card">
                            <span class="count-stats"><?= $Noccompleted ?></span>
                            <span class="label-stats ">Completed</span>
                        </div>
                    </div>
                </div>

            <?php } else { ?>
                <ul class="photo-status-list  h-100">
                    <li class="status-item more7 blink h-100">Noc & Dependency <span>Not Updated</span> </li>
                </ul>
            <?php  } ?>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-12 mb-2">
            <div class="stats-main-wrapper inspection__fundsummary__cards h-100">
                <div class="stats-main-sub-card mt-2">
                    <h3 class="review-stats-title text-left">Show Cause Notice</h3>
                    <div class="review-stats-toolbar">
                        <div class="stats-card ">
                            <span class="count-stats"><?= $scn_release_count ?></span>
                            <span class="label-stats">Released</span>
                        </div>
                        <?php $classResponsPending =  ($scn_response_count > 0) ? 'link-view pending-blink stats-pending-card' : '' ?>
                        <div class="stats-card <?= $classResponsPending ?>">
                            <span class="count-stats"><?= $scn_response_count ?></span>
                            <span class="label-stats">Response Pending</span>
                        </div>

                         <div class="stats-card">
                                        <span class="count-stats"><?= $scn_close_status_count ?></span>
                                        <span class="label-stats">SCN Closer</span>
                                    </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-12">
            <div class="progress__of__project__stage">
                <div class="stepper-container custom_scrollbar">
                    <!-- division_committee_approval -->
                    <?php if ($projectDetailsData->division_committee_approval == 1): ?>
                        <!-- Completed -->
                        <div class="step" data-status="completed">
                            <div class="circle"><i class="fas fa-check"></i>
                                <div class="step__line"></div>
                            </div>
                            <span><?= $this->lang->line('simhasth_committee_approval') ?></span>
                            <small>
                                <b>Status:</b> Completed
                            </small>
                            <small>
                                <?php if (!empty($projectDetailsData->division_committee_approval_date)): ?>
                                    <?= date('d-m-Y', strtotime($projectDetailsData->division_committee_approval_date)) ?><br>
                                    <?= getDaysBetween2Dates($projectDetailsData->division_committee_approval_date, date('Y-m-d')); ?> Days
                                <?php else: ?>
                                    Date Not Updated
                                <?php endif; ?>
                            </small>
                            <small>
                                <?php if (!empty($projectDetailsData->division_committee_sanctioned_amount)): ?>
                                    ₹ <?= convertToReadableFormatData($projectDetailsData->division_committee_sanctioned_amount) ?>
                                <?php else: ?>
                                    Amount Not Updated
                                <?php endif; ?>
                            </small>
                        </div>

                    <?php elseif ($projectDetailsData->division_committee_approval == 2): ?>
                        <!-- Rejected / Pending -->
                        <div class="step pending-progress" data-status="pending-progress">
                            <div class="circle"><i class="bi bi-x-circle"></i>
                                <div class="step__line"></div>
                            </div>
                            <span><?= $this->lang->line('simhasth_committee_approval') ?></span>
                            <small>
                                <b>Status:</b> Pending
                            </small>
                            <?php if (isset($projectInputRemark) && !empty($projectInputRemark->division_committee_pending_remark)) { ?>
                                <small>
                                    <?php $division_committee_pending_remark = trim((string)($projectInputRemark->division_committee_pending_remark ?? '')); ?>
                                    <p class="remark-truncated" title="<?= htmlspecialchars($division_committee_pending_remark, ENT_QUOTES, 'UTF-8') ?>">
                                        <strong>Remark:</strong> <?= $division_committee_pending_remark ?: '-' ?>
                                    </p>
                                </small>
                            <?php } ?>
                        </div>

                    <?php elseif ($projectDetailsData->division_committee_approval == 3): ?>
                        <!-- Not Required -->
                        <div class="step not-required" data-status="not-required">
                            <div class="circle"><i class="fas fa-ban"></i>
                                <div class="step__line"></div>
                            </div>
                            <span><?= $this->lang->line('simhasth_committee_approval') ?></span><br>
                            <small>
                                <b>Status:</b> Not Required <br>
                            </small>
                            <?php if (isset($projectInputRemark) && !empty($projectInputRemark->division_committee_not_required_remark)) { ?>
                                <small>
                                    <?php $division_committee_not_required_remark = trim((string)($projectInputRemark->division_committee_not_required_remark ?? '')); ?>
                                    <p class="remark-truncated" title="<?= htmlspecialchars($division_committee_not_required_remark, ENT_QUOTES, 'UTF-8') ?>">
                                        <strong>Remark:</strong> <?= $division_committee_not_required_remark ?: '-' ?>
                                    </p>
                                </small>
                            <?php } ?>
                        </div>
                    <?php else: ?>
                        <!-- Not Updated -->
                        <div class="step pending" data-status="pending">
                            <div class="circle"><i class="fas fa-circle-notch"></i>
                                <div class="step__line"></div>
                            </div>
                            <span><?= $this->lang->line('simhasth_committee_approval') ?></span><br>
                            <small>
                                <b>Status:</b> Not Updated
                            </small>
                        </div>
                    <?php endif; ?>

                    <!-- CS Committee Approvaall -->
                    <?php if ($projectDetailsData->committee_approval == 1): ?>
                        <!-- Completed -->
                        <div class="step" data-status="completed">
                            <div class="circle"><i class="fas fa-check"></i>
                                <div class="step__line"></div>
                            </div>
                            <span><?= $this->lang->line('cs_committee_approval') ?></span>
                            <small>
                                <b>Status:</b> Completed
                            </small>
                            <small>
                                <?php if (!empty($projectDetailsData->committee_approval_date)): ?>
                                    <?= date('d-m-Y', strtotime($projectDetailsData->committee_approval_date)) ?><br>
                                    <?= getDaysBetween2Dates($projectDetailsData->committee_approval_date, date('Y-m-d')); ?> Days
                                <?php else: ?>
                                    Date Not Updated
                                <?php endif; ?>
                            </small>
                            <small>
                                <?php if (!empty($projectDetailsData->cs_sanctioned_amount)): ?>
                                    ₹ <?= convertToReadableFormatData($projectDetailsData->cs_sanctioned_amount) ?>
                                <?php else: ?>
                                    Amount Not Updated
                                <?php endif; ?>
                            </small>
                        </div>

                    <?php elseif ($projectDetailsData->committee_approval == 2): ?>
                        <!-- Rejected / Pending -->
                        <div class="step pending-progress" data-status="pending-progress">
                            <div class="circle"><i class="bi bi-x-circle"></i>
                                <div class="step__line"></div>
                            </div>
                            <span><?= $this->lang->line('cs_committee_approval') ?></span>
                            <small>
                                <b>Status:</b> Pending
                            </small>
                            <?php if (isset($projectInputRemark) && !empty($projectInputRemark->committee_pending_remark)) { ?>
                                <small>
                                    <?php $committee_pending_remark = trim((string)($projectInputRemark->committee_pending_remark ?? '')); ?>
                                    <p class="remark-truncated" title="<?= htmlspecialchars($committee_pending_remark, ENT_QUOTES, 'UTF-8') ?>">
                                        <strong>Remark:</strong> <?= $committee_pending_remark ?: '-' ?>
                                    </p>
                                </small>
                            <?php } ?>
                        </div>

                    <?php elseif ($projectDetailsData->committee_approval == 3): ?>
                        <!-- Not Required -->
                        <div class="step not-required" data-status="not-required">
                            <div class="circle"><i class="fas fa-ban"></i>
                                <div class="step__line"></div>
                            </div>
                            <span><?= $this->lang->line('cs_committee_approval') ?></span><br>
                            <small>
                                <b>Status:</b> Not Required <br>
                            </small>
                            <?php if (isset($projectInputRemark) && !empty($projectInputRemark->committee_not_required_remark)) { ?>
                                <small>
                                    <?php $committee_not_required_remark = trim((string)($projectInputRemark->committee_not_required_remark ?? '')); ?>
                                    <p class="remark-truncated" title="<?= htmlspecialchars($committee_not_required_remark, ENT_QUOTES, 'UTF-8') ?>">
                                        <strong>Remark:</strong> <?= $committee_not_required_remark ?: '-' ?>
                                    </p>
                                </small>
                            <?php } ?>
                        </div>
                    <?php else: ?>
                        <!-- Not Updated -->
                        <div class="step pending" data-status="pending">
                            <div class="circle"><i class="fas fa-circle-notch"></i>
                                <div class="step__line"></div>
                            </div>
                            <span><?= $this->lang->line('cs_committee_approval') ?></span><br>
                            <small>
                                <b>Status:</b> Not Updated
                            </small>
                        </div>
                    <?php endif; ?>

                    <!-- Mantri Parishad Approvaal -->

                    <?php if ($projectDetailsData->mantri_approval == 1): ?>
                        <!-- Completed -->
                        <div class="step" data-status="completed">
                            <div class="circle"><i class="fas fa-check"></i>
                                <div class="step__line"></div>
                            </div>
                            <span><?= $this->lang->line('mantri_parishad_approval') ?></span><br>
                            <small>
                                <b>Status:</b> Completed <br>
                            </small>
                            <small>
                                <?php if (!empty($projectDetailsData->mantri_approval_date)): ?>
                                    <?= date('d-m-Y', strtotime($projectDetailsData->mantri_approval_date)) ?><br>
                                    <?= getDaysBetween2Dates($projectDetailsData->mantri_approval_date, date('Y-m-d')) ?> Days
                                <?php else: ?>
                                    Date Not Updated
                                <?php endif; ?>
                            </small>
                            <small>
                                <?php if (!empty($projectDetailsData->mantri_sanctioned_amount)): ?>
                                    ₹ <?= convertToReadableFormatData($projectDetailsData->mantri_sanctioned_amount) ?>
                                <?php else: ?>
                                    Amount Not Updated
                                <?php endif; ?>
                            </small>
                        </div>

                    <?php elseif ($projectDetailsData->mantri_approval == 2): ?>
                        <!-- Rejected / Pending -->
                        <div class="step pending-progress" data-status="pending-progress">
                            <div class="circle"><i class="bi bi-x-circle"></i>
                                <div class="step__line"></div>
                            </div>
                            <span><?= $this->lang->line('mantri_parishad_approval') ?></span><br>
                            <small>
                                <b>Status:</b> Pending <br>
                            </small>
                            <?php if (isset($projectInputRemark) && !empty($projectInputRemark->mantri_pending_remark)) { ?>
                                <small>
                                    <?php $mantri_pending_remark = trim((string)($projectInputRemark->mantri_pending_remark ?? '')); ?>
                                    <p class="remark-truncated" title="<?= htmlspecialchars($mantri_pending_remark, ENT_QUOTES, 'UTF-8') ?>">
                                        <strong>Remark:</strong> <?= $mantri_pending_remark ?: '-' ?>
                                    </p>
                                </small>
                            <?php } ?>
                        </div>

                    <?php elseif ($projectDetailsData->mantri_approval == 3): ?>
                        <!-- Not Required -->
                        <div class="step not-required" data-status="not-required">
                            <div class="circle"><i class="fas fa-ban"></i>
                                <div class="step__line"></div>
                            </div>
                            <span><?= $this->lang->line('mantri_parishad_approval') ?></span><br>
                            <small>
                                <b>Status:</b> Not Required <br>
                            </small>
                            <?php if (isset($projectInputRemark) && !empty($projectInputRemark->mantri_not_required_remark)) { ?>
                                <small>
                                    <?php $mantri_not_required_remark = trim((string)($projectInputRemark->mantri_not_required_remark ?? '')); ?>
                                    <p class="remark-truncated" title="<?= htmlspecialchars($mantri_not_required_remark, ENT_QUOTES, 'UTF-8') ?>">
                                        <strong>Remark:</strong> <?= $mantri_not_required_remark ?: '-' ?>
                                    </p>
                                </small>
                            <?php } ?>
                        </div>

                    <?php else: ?>
                        <!-- Not Updated -->
                        <div class="step pending" data-status="pending">
                            <div class="circle"><i class="fas fa-circle-notch"></i>
                                <div class="step__line"></div>
                            </div>
                            <span><?= $this->lang->line('mantri_parishad_approval') ?></span><br>
                            <small>
                                <b>Status:</b> Not Updated
                            </small>
                        </div>
                    <?php endif; ?>



                    <!-- SFCa / EFC / PSC Approval -->

                    <?php if ($projectDetailsData->sfc_efc_psc_approvals == 1): ?>
                        <!-- Completed -->
                        <div class="step" data-status="completed">
                            <div class="circle"><i class="fas fa-check"></i>
                                <div class="step__line"></div>
                            </div>
                            <span><?= $this->lang->line('sfc_efc_psc_approvals') ?></span><br>
                            <small>
                                <b>Status:</b> Completed <br>
                            </small>
                            <small>
                                <?= !empty($projectDetailsData->sfc_efc_psc_type) ? ' Type : ' . $projectDetailsData->sfc_efc_psc_type : ' - '; ?> <br>

                                <?php if (!empty($projectDetailsData->efc_psc_approval_date)): ?>
                                    Approval Date : <?= date('d-m-Y', strtotime($projectDetailsData->efc_psc_approval_date)) ?><br>
                                    <?= getDaysBetween2Dates($projectDetailsData->efc_psc_approval_date, date('Y-m-d')) ?> Days
                                <?php else: ?>
                                    Approval Date : Not Updated
                                <?php endif; ?><br>

                                <?php if (!empty($projectDetailsData->sfc_efc_psc_sanctioned_amount)): ?>
                                    ₹ <?= convertToReadableFormatData($projectDetailsData->sfc_efc_psc_sanctioned_amount) ?>
                                <?php else: ?>
                                    Amount Not Updated
                                <?php endif; ?>
                            </small>
                        </div>

                    <?php elseif ($projectDetailsData->sfc_efc_psc_approvals == 2): ?>
                        <!-- Rejected / Pending -->
                        <div class="step pending-progress" data-status="pending-progress">
                            <div class="circle"><i class="bi bi-x-circle"></i>
                                <div class="step__line"></div>
                            </div>
                            <span><?= $this->lang->line('sfc_efc_psc_approvals') ?></span><br>
                            <small>
                                <b>Status:</b> Pending <br>
                            </small>
                            <?php if (isset($projectInputRemark) && !empty($projectInputRemark->sfc_pending_remark)) { ?>
                                <small>
                                    <?php $sfc_pending_remark = trim((string)($projectInputRemark->sfc_pending_remark ?? '')); ?>
                                    <p class="remark-truncated" title="<?= htmlspecialchars($sfc_pending_remark, ENT_QUOTES, 'UTF-8') ?>">
                                        <strong>Remark:</strong> <?= $sfc_pending_remark ?: '-' ?>
                                    </p>
                                </small>
                            <?php } ?>
                        </div>

                    <?php elseif ($projectDetailsData->sfc_efc_psc_approvals == 3): ?>
                        <!-- Not Required -->
                        <div class="step not-required" data-status="not-required">
                            <div class="circle"><i class="fas fa-ban"></i>
                                <div class="step__line"></div>
                            </div>
                            <span><?= $this->lang->line('sfc_efc_psc_approvals') ?></span><br>
                            <small>
                                <b>Status:</b> Not Required <br>
                            </small>
                            <?php if (isset($projectInputRemark) && !empty($projectInputRemark->sfc_not_required_remark)) { ?>
                                <small>
                                    <?php $sfc_not_required_remark = trim((string)($projectInputRemark->sfc_not_required_remark ?? '')); ?>
                                    <p class="remark-truncated" title="<?= htmlspecialchars($sfc_not_required_remark, ENT_QUOTES, 'UTF-8') ?>">
                                        <strong>Remark:</strong> <?= $sfc_not_required_remark ?: '-' ?>
                                    </p>
                                </small>
                            <?php } ?>
                        </div>

                    <?php else: ?>
                        <!-- Not Updated -->
                        <div class="step pending" data-status="pending">
                            <div class="circle"><i class="fas fa-circle-notch"></i>
                                <div class="step__line"></div>
                            </div>
                            <span><?= $this->lang->line('sfc_efc_psc_approvals') ?></span><br>
                            <small>
                                <b>Status:</b> Not Updated
                            </small>
                        </div>
                    <?php endif; ?>

                    <!--====DPR============== -->

                    <?php

                    $startDate = !empty($projectDetailsData->pro_start_date)
                        ? date('d-m-Y', strtotime($projectDetailsData->pro_start_date)) . '<br>' . getDaysBetween2Dates($projectDetailsData->pro_start_date, date('Y-m-d')) . ' Days'
                        : '';
                    $completionDate = !empty($projectDetailsData->pro_completion_date)
                        ? date('d-m-Y', strtotime($projectDetailsData->pro_completion_date)) . '<br>' . getDaysBetween2Dates($projectDetailsData->pro_completion_date, date('Y-m-d')) . ' Days'
                        : '';
                    $dprAmount = !empty($projectDetailsData->dpr_amount)
                        ? convertToReadableFormatData($projectDetailsData->dpr_amount)
                        : '';

                    $Dpr_content = '';

                    if ($projectDetailsData->dpr_status == 1): ?>
                        <!-- Under Preparation -->
                        <div class="step in-progress" data-status="in-progress">
                            <div class="circle"><i class="fas fa-sync-alt"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>DPR</span>
                            <small><b>Status:</b> Under Preparation </small>
                            <?php
                            if ($startDate) {
                                $Dpr_content .= '<small>Start Date: ' . $startDate . '</small>';
                            }
                            $dpr_under_preparation_remark = htmlspecialchars(trim((string)($projectInputRemark->dpr_under_preparation_remark ?? '')), ENT_QUOTES, 'UTF-8');
                            $Dpr_content .= '<small><p class="remark-truncated" title="' . $dpr_under_preparation_remark . '">
                                                    <strong>Remark:</strong> ' . $dpr_under_preparation_remark . '
                                                </p></small>';
                            echo $Dpr_content;
                            ?>

                        </div>

                    <?php elseif ($projectDetailsData->dpr_status == 2): ?>
                        <!-- Completed -->
                        <div class="step" data-status="completed">
                            <div class="circle"><i class="fas fa-check"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>DPR</span><br>
                            <small><b>Status:</b> Completed</small>
                            <?php
                            if ($completionDate) {
                                $Dpr_content .= '<small>Completion Date: ' . $completionDate . '</small>';
                            } else {
                                $Dpr_content .= '<small class="text-yellow">Completion Date Not Updated</small>';
                            }
                            // Amount
                            if ($dprAmount) {
                                $Dpr_content .= '<small>Amount: ₹' . $dprAmount . '</small>';
                            } else {
                                $Dpr_content .= '<small class="text-yellow">Amount Not Updated</small>';
                            }
                            echo $Dpr_content;
                            ?>
                        </div>

                    <?php elseif ($projectDetailsData->dpr_status == 3): ?>
                        <!-- Tender without DPR -->
                        <div class="step rejected" data-status="rejected">
                            <div class="circle"><i class="bi bi-x-circle"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>DPR</span>
                            <small><b>Status:</b> Tender without DPR </small>
                            <?php
                            $dpr_tender_with_dpr_remark = htmlspecialchars(trim((string)($projectInputRemark->dpr_tender_with_dpr_remark ?? '')), ENT_QUOTES, 'UTF-8');
                            $Dpr_content .= '<small><p class="remark-truncated" title="' . $dpr_tender_with_dpr_remark . '">
                                                    <strong>Remark:</strong> ' . $dpr_tender_with_dpr_remark . '
                                                </p></small>';
                            echo $Dpr_content;
                            ?>
                        </div>

                    <?php elseif ($projectDetailsData->dpr_status == 4): ?>
                        <!-- DPR Not Required -->
                        <div class="step not-required" data-status="not-required">
                            <div class="circle"><i class="fas fa-ban"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>DPR</span>
                            <small><b>Status:</b> DPR Not Required </small>
                            <?php
                            $dpr_not_required_remark = htmlspecialchars(trim((string)($projectInputRemark->dpr_not_required_remark ?? '')), ENT_QUOTES, 'UTF-8');
                            $Dpr_content .= '<small><p class="remark-truncated" title="' . $dpr_not_required_remark . '">
                                                    <strong>Remark:</strong> ' . $dpr_not_required_remark . '
                                                </p></small>';
                            echo $Dpr_content;
                            ?>
                        </div>


                    <?php else: ?>
                        <!-- Not Updated -->
                        <div class="step pending" data-status="pending">
                            <div class="circle"><i class="fas fa-circle-notch"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>DPR</span><br>
                            <small><b>Status:</b> Not Updated</small>
                        </div>
                    <?php endif; ?>

                    <?php /*?>

                    <!-- Technical Sanction -->

                    <?php if ($projectDetailsData->technical_sanction == 1): ?>
                        <!-- Completed -->
                        <div class="step" data-status="completed">
                            <div class="circle"><i class="fas fa-check"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Technical Sanction</span>
                            <small><b>Status:</b> Completed </small>

                            <?= !empty($projectDetailsData->technical_sanction_date)
                                ? ' <small>T.S. Date: ' . date('d-m-Y', strtotime($projectDetailsData->technical_sanction_date)) . '</small>'
                                : ' <small>Date Not Updated</small>'; ?>

                            <?= !empty($projectDetailsData->technical_sanction_date)
                                ? ' <small>Days: ' . getDaysBetween2Dates($projectDetailsData->technical_sanction_date, date('Y-m-d')) . '</small>'
                                : ''; ?>

                            <?= !empty($projectDetailsData->technical_sanction_amount)
                                ? ' <small>Amount: ₹ ' . convertToReadableFormatData(str_replace(',', '', $projectDetailsData->technical_sanction_amount)) . '</small>'
                                : ' <small>Amount Not Updated</small>'; ?>


                        </div>

                    <?php elseif ($projectDetailsData->technical_sanction == 2): ?>
                        <!-- Pending -->
                        <div class="step pending-progress" data-status="pending-progress">
                            <div class="circle"><i class="fas fa-circle-notch"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Technical Sanction</span><br>
                            <small><b>Status:</b> Pending</small>
                            <?php if (isset($projectInputRemark) && !empty($projectInputRemark->technical_sanction_pending_remark)) { ?>
                                <small>
                                    <?php $technical_sanction_pending_remark = trim((string)($projectInputRemark->technical_sanction_pending_remark ?? '')); ?>
                                    <p class="remark-truncated" title="<?= htmlspecialchars($technical_sanction_pending_remark, ENT_QUOTES, 'UTF-8') ?>">
                                        <strong>Remark:</strong> <?= $technical_sanction_pending_remark ?: '-' ?>
                                    </p>
                                </small>
                            <?php } ?>

                        </div>

                    <?php elseif ($projectDetailsData->technical_sanction == 3): ?>
                        <!-- Not Required -->
                        <div class="step not-required" data-status="not-required">
                            <div class="circle"><i class="fas fa-ban"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Technical Sanction</span><br>
                            <small><b>Status:</b> Not Required </small>
                            <?php if (isset($projectInputRemark) && !empty($projectInputRemark->technical_sanction_not_required_remark)) { ?>
                                <small>
                                    <?php $technical_sanction_not_required_remark = trim((string)($projectInputRemark->technical_sanction_not_required_remark ?? '')); ?>
                                    <p class="remark-truncated" title="<?= htmlspecialchars($technical_sanction_not_required_remark, ENT_QUOTES, 'UTF-8') ?>">
                                        <strong>Remark:</strong> <?= $technical_sanction_not_required_remark ?: '-' ?>
                                    </p>
                                </small>
                            <?php } ?>
                        </div>

                    <?php else: ?>
                        <!-- Not Updated -->
                        <div class="step pending" data-status="pending">
                            <div class="circle"><i class="fas fa-circle-notch"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Technical Sanction</span><br>
                            <small><b>Status:</b> <span style="color:orange;">Not Updated</span></small>
                        </div>
                    <?php endif; ?>

                    <!-- Administrative Sanction -->
                    <?php if ($projectDetailsData->administrative_sanction == 1): ?>
                        <!-- Completed -->
                        <div class="step" data-status="completed">
                            <div class="circle"><i class="fas fa-check"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Administrative Sanction</span>
                            <small><b>Status:</b> Completed </small>
                            <small>
                                <!-- Date -->
                                <?php if (!empty($projectDetailsData->administrative_sanction_date)): ?>
                                    A.S. Date: <?= date('d-m-Y', strtotime($projectDetailsData->administrative_sanction_date)) ?>
                                <?php else: ?>
                                    Date Not Updated
                                <?php endif; ?>
                            </small>
                            <small>
                                <!-- Days -->
                                <?php if (!empty($projectDetailsData->administrative_sanction_date)): ?>
                                    Days: <?= getDaysBetween2Dates($projectDetailsData->administrative_sanction_date, date('Y-m-d')) ?>
                                <?php endif; ?>
                            </small>
                            <small>
                                <!-- Amount -->
                                <?php if (!empty($projectDetailsData->administrative_sanction_amount)): ?>
                                    Amount: ₹ <?= convertToReadableFormatData($projectDetailsData->administrative_sanction_amount) ?>
                                <?php else: ?>
                                    <span style="color:yellow;">Amount Not Updated</span>
                                <?php endif; ?>
                            </small>
                        </div>

                    <?php elseif ($projectDetailsData->administrative_sanction == 2): ?>
                        <!-- Pending -->
                        <div class="step pending-progress" data-status="pending-progress">
                            <div class="circle"><i class="fas fa-circle-notch"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Administrative Sanction</span><br>
                            <small><b>Status:</b> Pending </small>
                            <?php if (isset($projectInputRemark) && !empty($projectInputRemark->administrative_sanction_pending_remark)) { ?>
                                <small>
                                    <?php $administrative_sanction_pending_remark = trim((string)($projectInputRemark->administrative_sanction_pending_remark ?? '')); ?>
                                    <p class="remark-truncated" title="<?= htmlspecialchars($administrative_sanction_pending_remark, ENT_QUOTES, 'UTF-8') ?>">
                                        <strong>Remark:</strong> <?= $administrative_sanction_pending_remark ?: '-' ?>
                                    </p>
                                </small>
                            <?php } ?>
                        </div>

                    <?php elseif ($projectDetailsData->administrative_sanction == 3): ?>
                        <!-- Not Required -->
                        <div class="step not-required" data-status="not-required">
                            <div class="circle"><i class="fas fa-ban"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Administrative Sanction</span><br>
                            <small><b>Status:</b> Not Required </small>
                            <?php if (isset($projectInputRemark) && !empty($projectInputRemark->administrative_sanction_not_required_remark)) { ?>
                                <small>
                                    <?php $administrative_sanction_not_required_remark = trim((string)($projectInputRemark->administrative_sanction_not_required_remark ?? '')); ?>
                                    <p class="remark-truncated" title="<?= htmlspecialchars($administrative_sanction_not_required_remark, ENT_QUOTES, 'UTF-8') ?>">
                                        <strong>Remark:</strong> <?= $administrative_sanction_not_required_remark ?: '-' ?>
                                    </p>
                                </small>
                            <?php } ?>
                        </div>

                    <?php else: ?>
                        <!-- Not Updated -->
                        <div class="step pending" data-status="pending">
                            <div class="circle"><i class="fas fa-circle-notch"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Administrative Sanction</span><br>
                            <small><b>Status:</b> <span style="color:orange;">Not Updated</span></small>
                        </div>
                    <?php endif; ?>
                  <?php */?>

                    <!-- Tender Published -->
                    <?php if ($projectDetailsData->tender_published == 1): ?>
                        <!-- Published -->
                        <div class="step" data-status="completed">
                            <div class="circle"><i class="fas fa-check"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Tender Published</span><br>
                            <small><b>Status:</b> Published</small>
                        </div>

                    <?php elseif ($projectDetailsData->tender_published === "0"): ?>
                        <!-- Not Published -->
                        <div class="step not-required" data-status="not-required">
                            <div class="circle"><i class="fas fa-ban"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Tender Published</span><br>
                            <small><b>Status:</b> Not Published</small>
                        </div>

                    <?php else: ?>
                        <!-- Not Updated -->
                        <div class="step pending" data-status="pending">
                            <div class="circle"><i class="fas fa-circle-notch"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Tender Published</span><br>
                            <small><b>Status:</b> <span style="color:orange;">Not Updated</span></small>
                        </div>
                    <?php endif; ?>


                    <!-- Technical Evaluation -->
                    <?php if ($projectDetailsData->technical_evaluation == 1):  ?>
                        <!-- Completed -->
                        <div class="step" data-status="completed">
                            <div class="circle"><i class="fas fa-check"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Technical Evaluation </span><br>
                            <small><b>Status:</b> Completed</small>
                            <?php
                            if (!empty($projectDetailsData->technical_evaluation_date)) {
                                echo "<small>T.E. Date: " . date('d-m-Y', strtotime($projectDetailsData->technical_evaluation_date)) . "</small>";
                                echo '<small>' . getDaysBetween2Dates($projectDetailsData->technical_evaluation_date, date('Y-m-d')) . " Days</small>";
                            } else {
                                echo "<small>T.E. Date Not Updated</small>";
                            }
                            ?>
                        </div>

                    <?php elseif ($projectDetailsData->technical_evaluation == 0): ?>
                        <!-- Pending -->
                        <div class="step pending-progress" data-status="pending-progress">
                            <div class="circle"><i class="fas fa-circle-notch"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Technical Evaluation</span><br>
                            <small><b>Status:</b> Pending</small>
                        </div>

                    <?php else: ?>
                        <!-- Not Updated -->
                        <div class="step pending" data-status="pending">
                            <div class="circle"><i class="fas fa-circle-notch"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Technical Evaluation</span><br>
                            <small><b>Status:</b> <span style="color:orange;">Not Updated</span></small>
                        </div>
                    <?php endif; ?>

                    <!-- Financial Evaluation -->
                    <?php if ($projectDetailsData->financial_evaluation == 1): ?>
                        <!-- Completed -->
                        <div class="step" data-status="completed">
                            <div class="circle"><i class="fas fa-check"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Financial Evaluation</span><br>
                            <small><b>Status:</b> Completed</small>
                            <?php
                            if (!empty($projectDetailsData->financial_evaluation_date)) {
                                echo "<small>F.E. Date: " . date('d-m-Y', strtotime($projectDetailsData->financial_evaluation_date)) . "</small>";
                                echo '<small>' . getDaysBetween2Dates($projectDetailsData->financial_evaluation_date, date('Y-m-d')) . " Days</small>";
                            } else {
                                echo "<small>F.E. Date Not Updated</small>";
                            }
                            ?>
                        </div>

                    <?php elseif ($projectDetailsData->financial_evaluation === "0"): ?>
                        <!-- Pending -->
                        <div class="step pending-progress" data-status="pending-progress">
                            <div class="circle"><i class="fas fa-circle-notch"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Financial Evaluation</span><br>
                            <small><b>Status:</b> Pending</small>
                        </div>

                    <?php else: ?>
                        <!-- Not Updated -->
                        <div class="step pending" data-status="pending">
                            <div class="circle"><i class="fas fa-circle-notch"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Financial Evaluation</span><br>
                            <small><b>Status:</b> <span style="color:orange;">Not Updated</span></small>
                        </div>
                    <?php endif; ?>


                    <!-- Financial Sanction -->
                    <?php if ($projectDetailsData->financial_sanction == 1): ?>
                        <!-- Completed -->
                        <div class="step" data-status="completed">
                            <div class="circle"><i class="fas fa-check"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Financial Sanction</span><br>
                            <small><b>Status:</b> Completed</small>
                            <?php
                            if (!empty($project->financial_sanction_date)) {
                                echo "<small>F.S. Date: " . date('d-m-Y', strtotime($project->financial_sanction_date)) . "/";
                                echo getDaysBetween2Dates($project->financial_sanction_date, date('Y-m-d')) . " Days";

                                if (!empty($project->tender_financial_sanction_amount)) {
                                    echo "Amount: ₹ " . convertToReadableFormatData($project->tender_financial_sanction_amount);
                                } else {
                                    echo "Amount Not Updated";
                                }
                                echo "</small>";
                            } else {
                                echo "<small>F.S. Date Not Updated</small>";
                                echo "<small>Amount Not Updated</small>";
                            }
                            ?>
                        </div>

                    <?php elseif ($projectDetailsData->financial_sanction === "0"): ?>
                        <!-- Pending -->
                        <div class="step pending-progress" data-status="pending-progress">
                            <div class="circle"><i class="fas fa-circle-notch"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Financial Sanction</span><br>
                            <small><b>Status:</b> Pending</small>
                        </div>

                    <?php else: ?>
                        <!-- Not Updated -->
                        <div class="step pending" data-status="pending">
                            <div class="circle"><i class="fas fa-circle-notch"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Financial Sanction</span><br>
                            <small><b>Status:</b> <span style="color:orange;">Not Updated</span></small>
                        </div>
                    <?php endif; ?>

                    <!-- Tender Successful -->
                    <?php if ($projectDetailsData->tender_successful == 1): ?>
                        <!-- Yes -->
                        <div class="step" data-status="completed">
                            <div class="circle"><i class="fas fa-check"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Tender Successful</span><br>
                            <small><b>Status:</b> Yes</small>
                        </div>

                    <?php elseif ($projectDetailsData->tender_successful === "0"): ?>
                        <!-- No -->
                        <div class="step rejected" data-status="rejected">
                            <div class="circle"><i class="bi bi-x-circle"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Tender Successful</span><br>
                            <small><b>Status:</b> No</small>
                        </div>

                    <?php elseif ($projectDetailsData->tender_successful == 2): ?>
                        <!-- In Progress -->
                        <div class="step in-progress" data-status="in-progress">
                            <div class="circle"><i class="fas fa-sync-alt"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Tender Successful</span><br>
                            <small><b>Status:</b> In Progress</small>
                        </div>

                    <?php else: ?>
                        <!-- Not Updated -->
                        <div class="step pending" data-status="pending">
                            <div class="circle"><i class="fas fa-circle-notch"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Tender Successful</span><br>
                            <small><b>Status:</b> <span style="color:orange;">Not Updated</span></small>
                        </div>
                    <?php endif; ?>


                    <!-- LOI Issued -->
                    <?php if ($projectDetailsData->loi_issued == 1): ?>
                        <!-- Yes -->
                        <div class="step" data-status="completed">
                            <div class="circle"><i class="fas fa-check"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>LOI Issued</span><br>
                            <small><b>Status:</b> Yes</small>
                            <?php
                            if (!empty($projectDetailsData->loi_date)) {
                                echo "<small><strong>Date:</strong> " . date('d-m-Y', strtotime($projectDetailsData->loi_date)) . "</small>";
                            } else {
                                echo "<small><strong>Date:</strong>Not Updated</small>";
                            }
                            ?>
                        </div>

                    <?php elseif ($projectDetailsData->loi_issued === "0"): ?>
                        <!-- No -->
                        <div class="step rejected" data-status="rejected">
                            <div class="circle"><i class="bi bi-x-circle"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>LOI Issued</span><br>
                            <small><b>Status:</b> No</small>
                            <?php if (isset($projectInputRemark) && !empty($projectInputRemark->loi_issued_no_remark)) { ?>
                                <small>
                                    <?php $loi_issued_no_remark = trim((string)($projectInputRemark->loi_issued_no_remark ?? '')); ?>
                                    <p class="remark-truncated" title="<?= htmlspecialchars($loi_issued_no_remark, ENT_QUOTES, 'UTF-8') ?>">
                                        <strong>Remark:</strong> <?= $loi_issued_no_remark ?: '-' ?>
                                    </p>
                                </small>
                            <?php } ?>
                        </div>

                    <?php else: ?>
                        <!-- Not Updated -->
                        <div class="step pending" data-status="pending">
                            <div class="circle"><i class="fas fa-circle-notch"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>LOI Issued</span><br>
                            <small><b>Status:</b> <span style="color:orange;">Not Updated</span></small>
                        </div>
                    <?php endif; ?>

                    <!-- Agreement Signed -->
                    <?php
                    $agAmount = (int) str_replace(',', '', (string)$projectDetailsData->agreement_amount);
                    if ($projectDetailsData->agreement_signed == 1): ?>
                        <!-- Yes -->
                        <div class="step" data-status="completed">
                            <div class="circle"><i class="fas fa-check"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Agreement Signed</span>
                            <small><b>Status:</b> Yes</small>
                            <?php
                            if (!empty($projectDetailsData->agreement_date)) {
                                echo "<small><strong>Date:</strong> " . date('d-m-Y', strtotime($projectDetailsData->agreement_date)) . "<br>";
                                if (!empty($agAmount)) {
                                    echo "₹" . convertToReadableFormatData($agAmount);
                                } else {
                                    echo "Amount Not Updated";
                                }
                                echo "</small>";
                            } else {
                                echo "<small><strong>Date:</strong>Not Updated</small>";
                            }
                            ?>
                        </div>

                    <?php elseif ($projectDetailsData->agreement_signed === "0"): ?>
                        <!-- No -->
                        <div class="step rejected" data-status="rejected">
                            <div class="circle"><i class="bi bi-x-circle"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Agreement Signed</span><br>
                            <small><b>Status:</b> No</small>
                            <?php if (isset($projectInputRemark) && !empty($projectInputRemark->agreement_signed_no_remark)) { ?>
                                <small>
                                    <?php $agreement_signed_no_remark = trim((string)($projectInputRemark->agreement_signed_no_remark ?? '')); ?>
                                    <p class="remark-truncated" title="<?= htmlspecialchars($agreement_signed_no_remark, ENT_QUOTES, 'UTF-8') ?>">
                                        <strong>Remark:</strong> <?= $agreement_signed_no_remark ?: '-' ?>
                                    </p>
                                </small>
                            <?php } ?>
                        </div>

                    <?php else: ?>
                        <!-- Not Updated -->
                        <div class="step pending" data-status="pending">
                            <div class="circle"><i class="fas fa-circle-notch"></i>
                                <div class="step__line"></div>
                            </div>
                            <span>Agreement Signed</span><br>
                            <small><b>Status:</b> <span style="color:orange;">Not Updated</span></small>
                        </div>
                    <?php endif; ?>


                    <!-- Work Order Issued -->
                    <?php if ($projectDetailsData->work_order_issued == 1): ?>
                        <!-- Yes -->
                        <div class="step" data-status="completed">
                            <div class="circle"><i class="fas fa-check"></i>
                                <!-- <div class="step__line"></div> -->
                            </div>
                            <span>Work Order Issued</span>
                            <small><b>Status:</b> Yes</small>
                            <?php
                            if (!empty($projectDetailsData->work_order_issued_date) && $projectDetailsData->work_order_issued_date != '1970-01-01') {
                                echo "<small><strong>Date:</strong> " . date('d-m-Y', strtotime($projectDetailsData->work_order_issued_date)) . "</small>";
                            } else {
                                echo "<small><strong>Date:</strong>Not Updated</small>";
                            }
                            ?>
                        </div>

                    <?php elseif ($projectDetailsData->work_order_issued === "0"): ?>
                        <!-- No -->
                        <div class="step rejected" data-status="rejected">
                            <div class="circle"><i class="bi bi-x-circle"></i>
                                <!-- <div class="step__line"></div> -->
                            </div>
                            <span>Work Order Issued</span><br>
                            <small><b>Status:</b> No</small>
                            <?php if (isset($projectInputRemark) && !empty($projectInputRemark->work_order_issued_no_remark)) { ?>
                                <small>
                                    <?php $work_order_issued_no_remark = trim((string)($projectInputRemark->work_order_issued_no_remark ?? '')); ?>
                                    <p class="remark-truncated" title="<?= htmlspecialchars($work_order_issued_no_remark, ENT_QUOTES, 'UTF-8') ?>">
                                        <strong>Remark:</strong> <?= $work_order_issued_no_remark ?: '-' ?>
                                    </p>
                                </small>
                            <?php } ?>
                        </div>

                    <?php else: ?>
                        <!-- Not Updated -->
                        <div class="step pending" data-status="pending">
                            <div class="circle"><i class="fas fa-circle-notch"></i>
                                <!-- <div class="step__line"></div> -->
                            </div>
                            <span>Work Order Issued</span><br>
                            <small><b>Status:</b> <span style="color:orange;">Not Updated</span></small>
                        </div>
                    <?php endif; ?>
                </div>
                <!-- Controls Next Previous -->
                <div class="stepper-controls">
                    <span id="prevStep" class="arrow-btn prev__arrow">
                        <i class="fas fa-arrow-left"></i>
                    </span>

                    <span id="nextStep" class="arrow-btn next__arrow">
                        <i class="fas fa-arrow-right"></i>
                    </span>
                </div>
            </div>
        </div>
        <!-- ./Step Process View -->

        <?php if (isset($remarksList) && !empty($remarksList)) {
            foreach ($remarksList as $key => $remark) {
                if ($key == 0) {
                    $lastUpdatedUser =  getUserDetailsByUserId($remark->created_by);
        ?>
                    <div class="col-lg-12">
                        <div class="review-remark-card mb-2">
                            <h2 class="remark-label">Latest Remark</h2>
                            <div class="remark-body">
                                <?= $remark->project_remark; ?>
                            </div>
                            <div class="remark-ft mt-2">
                                <span class="remark-review-date"> <i class="fas fa-calendar-alt remark-icon"></i><?= date('d-m-Y', strtotime($remark->created_date)) ?></span>
                                <span class="remark-review-auth"> <i class="fas fa-user remark-icon"></i><?= $lastUpdatedUser->user_full_name; ?></span>
                            </div>
                        </div>
                    </div>


        <?php }
            }
        } ?>



        <div class="col-lg-7 col-sm-12 col-12  mb-2">
            <div class="stats-main-wrapper inspection__fundsummary__cards h-100">
                <h3 class="review-stats-title text-left">Inspection Action Taken </h3>
                <div class="review-stats-toolbar allotmentinspectionATRDiv InspectionAllotmentAtrFullScreen grid-column-7">
                    <div class="stats-card">
                        <span class="count-stats"><?= $inspectionSummaryData->alloted; ?></span>
                        <span class="label-stats">No. of Allotment</span>
                    </div>

                    <div class="stats-card">
                        <span class="count-stats"><?= $inspectionSummaryData->ins_completed; ?></span>
                        <span class="label-stats">Inspection Completed</span>
                    </div>

                    <?php $classInspectionPending =  ($inspectionSummaryData->ins_pending > 0) ? 'link-view pending-blink stats-pending-card' : '' ?>

                    <div class="stats-card <?= $classInspectionPending; ?>">
                        <span class="count-stats"><?= $inspectionSummaryData->ins_pending; ?></span>
                        <span class="label-stats">Inspection Pending</span>
                    </div>

                    <div class="stats-card">
                        <span class="count-stats"><?= $inspectionSummaryData->action_completed; ?></span>
                        <span class="label-stats">Action Taken Completed</span>
                    </div>

                    <?php $classActionTakenPending =  ($inspectionSummaryData->action_pending > 0) ? 'link-view pending-blink stats-pending-card' : '' ?>

                    <div class="stats-card <?= $classActionTakenPending; ?>">
                        <span class="count-stats"><?= $inspectionSummaryData->action_pending; ?></span>
                        <span class="label-stats">Action Taken Pending</span>
                    </div>

                    <div class="stats-card">
                        <span class="count-stats"><?= $inspectionSummaryData->approved_completed; ?></span>
                        <span class="label-stats">Approval Completed</span>
                    </div>

                    <?php $classActionTakenApprovalPending =  ($inspectionSummaryData->approved_pending > 0) ? 'link-view pending-blink stats-pending-card' : '' ?>

                    <div class="stats-card <?= $classActionTakenApprovalPending; ?>">
                        <span class="count-stats"><?= $inspectionSummaryData->approved_pending; ?></span>
                        <span class="label-stats">Approval Pending</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5 col-sm-12 col-12 mb-2">
            <div class="stats-main-wrapper inspection__fundsummary__cards h-100">
                <div class="stats-main-sub-card mt-2">
                    <h3 class="review-stats-title text-left">Fund Summary (cr)</h3>
                    <div class="review-stats-toolbar grid-column-5">
                        <div class="stats-card">
                            <span class="count-stats"><?= (isset($projectFundSummaryData->total_fund_sanctioned) && $projectFundSummaryData->total_fund_sanctioned > 0) ? amount_in_cr($projectFundSummaryData->total_fund_sanctioned) : '0.00'; ?></span>
                            <span class="label-stats">Sanction Amount</span>
                        </div>
                        <div class="stats-card">
                            <span class="count-stats"><?= (isset($projectFundSummaryData->total_demand) && $projectFundSummaryData->total_demand > 0) ? amount_in_cr($projectFundSummaryData->total_demand) : '0.00'; ?></span>
                            <span class="label-stats">Fund Demand</span>
                        </div>
                        <div class="stats-card">
                            <span class="count-stats"><?= (isset($projectFundSummaryData->total_process) && $projectFundSummaryData->total_process > 0) ? amount_in_cr($projectFundSummaryData->total_process) : '0.00'; ?></span>
                            <span class="label-stats">Fund Disbursed</span>
                        </div>
                        <div class="stats-card">
                            <span class="count-stats"><?= (isset($projectFundSummaryData->total_uc_released) && $projectFundSummaryData->total_uc_released > 0) ? amount_in_cr($projectFundSummaryData->total_uc_released) : '0.00'; ?></span>
                            <span class="label-stats">UC Relase</span>
                        </div>
                        <?php
                        // Logic for UC Pending
                        $disbursed = $projectFundSummaryData->total_process ?? 0;
                        $released = $projectFundSummaryData->total_uc_released ?? 0;
                        $uc_pending = $disbursed - $released;

                        $classUCPending = ($uc_pending > 0) ? 'link-view pending-blink stats-pending-card' : '';
                        ?>
                        <div class="stats-card <?= $classUCPending; ?>">
                            <span class="count-stats"><?= ($uc_pending > 0) ? amount_in_cr($uc_pending) : '0.00'; ?></span>
                            <span class="label-stats">UC Pending</span>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <?php $landData = getLandAcquisitionData($projectDetailsData);
        if ($landData['land_acquisition_req'] == 'Yes') {
        ?>
            <div class="col-lg-12">
                <div class="land-details stats-main-wrapper inspection__fundsummary__cards mb-2">
                    <div class="review-card-toolbar">
                        <h3 class="review-stats-title text-left mb-0">Land Acquisition Details</h3>
                        <a title="Click to view land acquisition details"href="javascript:void();" class="landInfoModal" data-projectid="<?= $projectDetailsData->project_id; ?>" data-title_label="Land Details"><i class="fas fa-info-circle info-icon"></i></a>
                    </div>
                    <div class="review-stats-toolbar grid-column-7">
                        <div class="stats-card">
                            <span class="label-stats">Land Acquisition Status</span>
                            <span class="count-stats"> <?= $landData['land_acquisition_status'] ?></span>
                        </div>

                        <div class="stats-card">
                            <span class="label-stats">Land Type</span>
                            <span class="count-stats"><?= $landData['land_type'] ?></span>
                        </div>

                        <div class="stats-card">

                            <span class="label-stats">Land Acquisition Area</span>
                            <span class="count-stats"><?= $landData['land_area'] ?> (<?= $landData['la_area_unit_name'] ?>)</span>
                        </div>


                        <div class="stats-card">
                            <span class="label-stats">Land Cost</span>
                            <span class="count-stats"><?= $landData['land_amount'] ?></span>

                        </div>

                        <div class="stats-card">
                            <span class="label-stats">Compensation Amount</span>
                            <span class="count-stats"> <?= $landData['land_compensation_amount'] ?></span>
                        </div>

                         <div class="stats-card">
                            <span class="label-stats">LA Progress %</span>
                            <span class="count-stats"> <?= $landData['la_progress'] ?></span> 
                        </div>

                         <div class="stats-card">
                            <span class="label-stats">Land Paid Amount </span>
                            <span class="count-stats"> <?= $landData['la_paid_amount'] ?></span> 
                        </div>


                    </div>
                    <div class="stats-main-sub-card land-acquisition-remark mt-2">
                        <h3 class="review-stats-title text-left">Remark</h3>
                        <div class="review-stats-toolbar">
                            <div class="stats-card full-width">
                                <span class="label-stats text-left"><?= $landData['land_description'] ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>


        <div class="col-lg-12">
            <div class="table-top-row mb-2">
                <?php
                //  print_data($projectDetailsData);die;
                if ($projectDetailsData->is_projectPlan == 'Yes') {
                    $dates          = array_column($progressData, 'progress_date');
                    $actualProgress = array_map('floatval', array_column($progressData, 'actual_progress'));
                    $expectedProgress = array_map('floatval', array_column($progressData, 'expected_progress')); ?>

                    <?php
                    $projCostCheck = 0;
                    if (!empty($projectDetailsData->mantri_sanctioned_amount) && $projectDetailsData->mantri_sanctioned_amount > 0) {
                        $projCostCheck = $projectDetailsData->mantri_sanctioned_amount;
                    } elseif (!empty($projectDetailsData->cs_sanctioned_amount) && $projectDetailsData->cs_sanctioned_amount > 0) {
                        $projCostCheck = $projectDetailsData->cs_sanctioned_amount;
                    } elseif (!empty($projectDetailsData->proposed_tentative_cost) && $projectDetailsData->proposed_tentative_cost > 0) {
                        $projCostCheck = $projectDetailsData->proposed_tentative_cost;
                    }
                    ?>
                    <div class="project-review-dt">
                        <div class="project-progress-dt---  project-review-details-left">
                            <p>
                                <i class="fas fa-calendar-alt"></i>
                                <strong>Duration of Project:</strong>
                                <span class="project-title__name">
                                    <?= (!empty($projectDetailsData->project_start_date) && $projectDetailsData->project_start_date != '' && $projectDetailsData->project_start_date != '0000-00-00') ? date('d-m-Y', strtotime($projectDetailsData->project_start_date)) : '' ?>
                                    &nbsp;to&nbsp;
                                    <?= (!empty($projectDetailsData->project_completion_date) && $projectDetailsData->project_completion_date != '' && $projectDetailsData->project_completion_date != '0000-00-00') ? date('d-m-Y', strtotime($projectDetailsData->project_completion_date)) : '' ?>
                                </span>
                                <span class="separator">|</span>
                                <i class="fas fa-coins"></i>
                                <strong>Project Cost:</strong>
                                <span class="project-title__name"><?= convertToReadableFormatData($projCostCheck) ?></span>
                            </p>
                            <p>
                                <i class="fas fa-chart-line"></i>
                                <strong>Actual Progress:</strong>
                                <span class="project-title__name"><?= (!empty($actualProgressText) && $actualProgressText > 0) ? number_format($actualProgressText, 2) . '%' : '0' ?></span>
                                <span class="separator">|</span>
                                <i class="fas fa-bullseye"></i>
                                <strong>Expected Progress:</strong>
                                <span class="project-title__name"><?= (!empty($expectedProgressText) && $expectedProgressText > 0) ? number_format($expectedProgressText, 2) . '%' : '0' ?></span>
                                <span class="separator">|</span>
                                <i class="fas fa-clock"></i>
                                <strong>Expected End Date:</strong>
                                <span class="project-title__name">

                                    <?php if (!empty($expectedEndDateValue) && $expectedEndDateValue != '') {
                                        if (strtotime($expectedEndDateValue) > strtotime('2027-12-31')) {
                                            echo  '<span style="color:red;" class="link-view pending-blink">' . date('d-m-Y', strtotime($expectedEndDateValue)) . '</span>';
                                        } else {
                                            echo  date('d-m-Y', strtotime($expectedEndDateValue));
                                        }
                                    } else {
                                        '';
                                    }  ?>
                                </span>
                            </p>
                        </div>
                        <div class="project-review-status">
                            <ul class="list-details-preview">

                                <!-- Project Plan Approval Status -->
                                <?php
                                $planApprovalDetails = getProjectPlanApprovalDetails($projectDetailsData->project_id);

                                if (!empty($planApprovalDetails)) {

                                    if ($planApprovalDetails->project_plan_status == 1) { ?>

                                        <li>
                                            <span class="update_icon">
                                                <i class="fas fa-check-circle text-success"></i>
                                                <strong class="blink-success approved-by">Project Plan Approved:</strong>
                                            </span>
                                            <span class="update__time">
                                                <?= getUserNameById($planApprovalDetails->verified_by) ?>
                                                <?= ($planApprovalDetails->verified_on && $planApprovalDetails->verified_on != '0000-00-00')
                                                    ? '(' . date('d-m-Y', strtotime($planApprovalDetails->verified_on)) . ')'
                                                    : '' ?>
                                            </span>
                                        </li>

                                    <?php } elseif ($planApprovalDetails->project_plan_status == 0) { ?>

                                        <li class="">
                                            <span class="update_icon">
                                                <i class="fas fa-times-circle text-danger"></i>
                                                <strong class="blink-text">Project Plan Not Verified:</strong>
                                            </span>
                                            <span class="update__time">
                                                <?= getUserNameById($planApprovalDetails->verified_by) ?>
                                                <?= ($planApprovalDetails->verified_on && $planApprovalDetails->verified_on != '0000-00-00')
                                                    ? '(' . date('d-m-Y', strtotime($planApprovalDetails->verified_on)) . ')'
                                                    : '' ?>
                                            </span>
                                        </li>

                                    <?php }
                                } else { ?>
                                    <li>
                                        <span class="update_icon ">
                                            <i class="fas fa-times-circle text-danger"></i>
                                            <strong class="blink-text">Project Plan Not Verified</strong>
                                        </span>
                                    </li>

                                <?php } ?>



                                <!-- Project Progress Last Updated -->
                                <?php
                                $projectProgressDetails = getProjectProgressDetails($projectDetailsData->project_id);
                                if (!empty($projectProgressDetails)) { ?>

                                    <li>
                                        <span class="update_icon">
                                            <i class="fas fa-history text-danger"></i>
                                            <strong class="blink-text">Last Progress Updated On:</strong>
                                        </span>
                                        <span class="update__time">
                                            <?= getUserNameById($projectProgressDetails->updated_by) ?>
                                            <?= ($projectProgressDetails->updated_on && $projectProgressDetails->updated_on != '0000-00-00')
                                                ? '(' . date('d-m-Y', strtotime($projectProgressDetails->updated_on)) . ')'
                                                : '' ?>
                                        </span>
                                    </li>

                                <?php } ?>

                            </ul>

                        </div>
                    </div>

                    <select id="viewMode" class="form-select mb-2 dropdown-select">
                        <option value="daily" selected>Daily</option>
                        <option value="weekly">Weekly</option>
                        <option value="monthly">Monthly</option>
                    </select>
                    <div id="progressChart" style="width:100%; height:400px;"></div>
                <?php } else if ($projectDetailsData->is_projectPlan == 'No') {
                    $messagesProjectPlan = '';
                    $today = date('Y-m-d');

                    if (!empty($projectDetailsData->work_order_issued) && $projectDetailsData->work_order_issued == 1) {
                        if (!empty($projectDetailsData->work_order_issued_date) && $projectDetailsData->work_order_issued_date != '0000-00-00') {
                            $workOrderDate = new DateTime($projectDetailsData->work_order_issued_date);
                            $daysPassed = getDaysBetween2Dates($projectDetailsData->work_order_issued_date, $today);
                            $messagesProjectPlan = "No Project Plan Created. {$daysPassed} Days have passed since Work Order was issued.";
                        } else {
                            $messagesProjectPlan = "No Project Plan Created. Work Order Issued (No Date Mentioned).";
                        }
                    } else if (!empty($projectDetailsData->agreement_signed) && $projectDetailsData->agreement_signed == 1) {
                        if (!empty($projectDetailsData->agreement_date) && $projectDetailsData->agreement_date != '0000-00-00') {
                            $agreementDate = new DateTime($projectDetailsData->agreement_date);
                            $daysPassed = getDaysBetween2Dates($projectDetailsData->agreement_date, $today);
                            $messagesProjectPlan = "No Project Plan Created. {$daysPassed} Days have passed since Agreement was signed.";
                        } else {
                            $messagesProjectPlan = "No Project Plan Created. Agreement Signed (No Date Mentioned).";
                        }
                    }

                    // 🔹 Priority 3 → LOI (only if above 2 not issued)
                    else if (!empty($projectDetailsData->loi_issued) && $projectDetailsData->loi_issued == 1) {
                        if (!empty($projectDetailsData->loi_date) && $projectDetailsData->loi_date != '0000-00-00') {
                            $loiDate = new DateTime($projectDetailsData->loi_date);
                            $daysPassed = getDaysBetween2Dates($projectDetailsData->loi_date, $today);
                            $messagesProjectPlan = "No Project Plan Created. {$daysPassed} Days have passed since LOI was issued.";
                        } else {
                            $messagesProjectPlan = "No Project Plan Created. LOI Issued (No Date Mentioned).";
                        }
                    } else {

                        $messagesProjectPlan = "No Project Plan Created";
                    }

                ?>

                    <div class="alert alert-danger m-0" role="alert">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span class="blink-text"><?= $messagesProjectPlan; ?></span>
                    </div>
                <?php } ?>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="review-project-plan mb-2">
                <?= $reviewHtml ?>
            </div>
        </div>





        <div class="col-lg-8 col-sm-12">
            <div class="card simastha-card-light">
                <div class="card-header">
                    <h2 class="card-title"><i class="fas fa-info-circle"></i><?= $this->lang->line('basic_information') ?></h2>
                </div>
                <div class="card-body">
                    <div class="grid-li-view">
                        <div class="list-item">
                            <div class="sub-card-v">
                                <p><?= $this->lang->line('project_districts') ?></p>
                                <h3 class="sub-card-vl"><?php
                                                        $district = explode(",", $basicInfo['project_districts_id']);

                                                        if (!empty($district) && count($district) > 0) {
                                                            foreach ($district as $dkey => $dist_id) {
                                                                if ($dkey == 0) {
                                                                    echo getDistrictName($dist_id);
                                                                } else {
                                                                    echo ', ' . getDistrictName($dist_id);
                                                                }
                                                            }
                                                        }
                                                        ?></h3>
                            </div>
                        </div>



                        <div class="list-item">
                            <div class="sub-card-v">
                                <p><?= $this->lang->line('critical_project') ?></p>
                                <h3 class="sub-card-vl"><?= $basicInfo['critical_project'] ?? '-'; ?></h3>
                                <!-- <p>Is Group Project?</p>
                                <h3 class="sub-card-vl">Yes</h3> -->
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="list-item">
                            <div class="sub-card-v">
                                <p><?= $this->lang->line('category_name') ?> </p>
                                <h3 class="sub-card-vl"><?= $basicInfo['category_name'] ?? '-'; ?></h3>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="list-item">
                            <div class="sub-card-v">
                                <p><?= $this->lang->line('budget_type') ?></p>
                                <h3 class="sub-card-vl"><?= $basicInfo['budget_type'] ?? '-'; ?></h3>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="list-item">
                            <div class="sub-card-v">
                                <p><?= $this->lang->line('start_date') ?></p>
                                <h3 class="sub-card-vl"><?= isset($basicInfo['starting_date']) && strtotime($basicInfo['starting_date']) ? date('d-m-Y', strtotime($basicInfo['starting_date'])) : '-';
                                                        ?>
                                    <br>
                                    <?= ($basicInfo['starting_date_days'] ?? '') ? $basicInfo['starting_date_days'] . " days" : ''; ?>
                                </h3>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="list-item">
                            <div class="sub-card-v">
                                <p><?= $this->lang->line('expected_br_completion_date') ?></p>
                                <h3 class="sub-card-vl"><?= isset($basicInfo['expected_completion_date']) && strtotime($basicInfo['expected_completion_date']) ? date('d-m-Y', strtotime($basicInfo['expected_completion_date'])) : '-'; ?>
                                    <br>
                                    <?= (!empty($basicInfo['expected_completion_date_days']) && $basicInfo['expected_completion_date_days'] !== '-')
                                        ? $basicInfo['expected_completion_date_days'] . " days"
                                        : '';
                                    ?>
                                </h3>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="list-item d-none">
                            <div class="sub-card-v">
                                <p><?= $this->lang->line('fund_sanctioned') ?></p>
                                <h3 class="sub-card-vl">
                                    <?= (isset($basicInfo['fund_sanctioned']) && $basicInfo['fund_sanctioned'] > 0)
                                        ? number_format($basicInfo['fund_sanctioned'] / 10000000, 2) . " Cr."
                                        : "-"; ?></h3>
                            </div>
                        </div>
                        <!-- ./col -->
                        <!-- <div class="col">
                        <div class="sub-card-v">
                            <p> </p>
                            <h3 class="sub-card-vl"> </h3>
                        </div>
                    </div> -->
                        <!-- ./col -->
                        <div class="list-item">
                            <div class="sub-card-v">
                                <p><?= $this->lang->line('project_priority') ?></p>
                                <h3 class="sub-card-vl">
                                    <?php
                                    $priorityMap = [
                                        1 => 'High',
                                        2 => 'Medium',
                                        3 => 'Low'
                                    ];

                                    $priorityClassMap = [
                                        1 => 'high-p',
                                        2 => 'medium-p',
                                        3 => 'low-p'
                                    ];

                                    $priorityValue = $basicInfo['project_priority'] ?? null;
                                    $priorityText = $priorityMap[$priorityValue] ?? '-';
                                    $priorityClass = $priorityClassMap[$priorityValue] ?? '';
                                    ?>

                                    <span class="<?= $priorityClass; ?>">
                                        <?= $priorityText; ?>
                                    </span>
                                    <!-- <span class="medium-p">Medium</span>
                                    <span class="low-p">Low</span> -->
                                </h3>
                            </div>
                        </div>
                       
                        <!-- ./col -->
                        <div class="list-item">
                            <div class="sub-card-v">
                                <p><?= $this->lang->line('infrastructure_type') ?></p>
                                <h3 class="sub-card-vl"><?= isset($basicInfo['infrastructure_type']) ? ($basicInfo['infrastructure_type'] == 1 ? 'Temporary' : ($basicInfo['infrastructure_type'] == 2 ? 'Permanent' : '-')) : '-'; ?></h3>
                            </div>
                        </div>
                        <!-- ./col -->
                        <?php $monitoringMap = [1 => 'Weekly', 2 => 'Half Monthly', 3 => 'Monthly']; ?>
                        <div class="list-item">
                            <div class="sub-card-v">
                                <p><?= $this->lang->line('monitoring_time') ?></p>
                                <h3 class="sub-card-vl"><?= isset($basicInfo['monitoring_time']) ? ($monitoringMap[$basicInfo['monitoring_time']] ?? '-') : '-'; ?></h3>
                            </div>
                        </div>
                        <!-- ./col -->
                        <!-- ./col -->
                        <?php
                        // Suppose you have these values (in paise; divide by 1e7 to get “Cr.”)
                        // For example:
                        $aaCost     = $projectFinancial['administrative_sanction'] ?? 0;
                        $mantri     = $projectFinancial['mantri_parishad_samiti_approval'] ?? 0;
                        $committee  = $projectFinancial['committee_approval'] ?? 0;
                        $Divisionalcommittee  = $projectFinancial['division_committee_sanctioned_amount'] ?? 0;
                        $tentative  = $projectFinancial['proposed_tentative_cost'] ?? 0;

                        $displayValue = null;

                        if ($aaCost > 0) {
                            // Mantri Parishad Samiti approval has top priority
                            $displayValue = number_format($aaCost / 10000000, 2) . " Cr.";
                        } elseif ($mantri > 0) {
                            // Mantri Parishad Samiti approval has top priority
                            $displayValue = number_format($mantri / 10000000, 2) . " Cr.";
                        } elseif ($committee > 0) {
                            // Next, Committee approval
                            $displayValue = number_format($committee / 10000000, 2) . " Cr.";
                        } elseif ($Divisionalcommittee > 0) {
                            // Next, Divisionalcommittee approval
                            $displayValue = number_format($Divisionalcommittee / 10000000, 2) . " Cr.";
                        } elseif ($tentative > 0) {
                            // Finally, Proposed tentative cost
                            $displayValue = number_format($tentative / 10000000, 2) . " Cr.";
                        } else {
                            // If none have a positive amount
                            $displayValue = "-";
                        }


                        ?>
                        <div class="list-item">
                            <div class="sub-card-v">
                                <p><?= $this->lang->line('sanctioned_amount') ?> </p>
                                <h3 class="sub-card-vl"><?= $displayValue; ?></h3>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <!-- ./Basic Card -->
            <div class="card simastha-card-light">
                <div class="card-header">
                    <h2 class="card-title"><i class="fas fa-calendar-alt"></i><?= $this->lang->line('important_date') ?> av</h2>
                </div>
                <div class="card-body">
                    <div class="grid-li-view">
                        <div class="list-item">
                            <div class="sub-card-v  <?php
                                                    if ($projectDetailsData->division_committee_approval == 1) {
                                                        echo 'bg-green'; // Completed
                                                    } elseif ($projectDetailsData->division_committee_approval == 2) {
                                                        echo 'bg-yellow'; // Pending
                                                    } elseif ($projectDetailsData->division_committee_approval == 3) {
                                                        echo 'bg-gray'; // Not Required
                                                    } else {
                                                        echo 'bg-red'; // Not Updated
                                                    }
                                                    ?>">
                                <p><?= $this->lang->line('simhasth_committee_approval') ?></p>
                                <h3 class="sub-card-vl">
                                    <?php
                                    if (isset($projectDetailsData->division_committee_approval_date) && strtotime($projectDetailsData->division_committee_approval_date) && $projectDetailsData->division_committee_approval == 1) {
                                        echo date('d-m-Y', strtotime($projectDetailsData->division_committee_approval_date));
                                        $dayCount = getDaysBetween2Dates($projectDetailsData->division_committee_approval_date, date('Y-m-d'));
                                        echo '<br>' . $dayCount . ' Days';
                                    } elseif ($projectDetailsData->division_committee_approval == 1) {
                                        echo "Completed <br>(Date not updated!)";
                                    } elseif ($projectDetailsData->division_committee_approval == 2) {
                                        echo "Pending";
                                    } elseif ($projectDetailsData->division_committee_approval == 3) {
                                        echo "Not Required";
                                    } else {
                                        echo "Not Updated";
                                    }
                                    ?>
                                </h3>

                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="list-item">
                            <div class="sub-card-v  <?php
                                                    if ($importantDate['committee_approval_status'] == 1) {
                                                        echo 'bg-green'; // Completed
                                                    } elseif ($importantDate['committee_approval_status'] == 2) {
                                                        echo 'bg-yellow'; // Pending
                                                    } elseif ($importantDate['committee_approval_status'] == 3) {
                                                        echo 'bg-gray'; // Not Required
                                                    } else {
                                                        echo 'bg-red'; // Not Updated
                                                    }
                                                    ?>">
                                <p><?= $this->lang->line('cs_committee_approval') ?></p>
                                <h3 class="sub-card-vl">
                                    <?php
                                    if (isset($importantDate['committee_approval']) && strtotime($importantDate['committee_approval']) && $importantDate['committee_approval_status'] == 1) {
                                        echo date('d-m-Y', strtotime($importantDate['committee_approval']));
                                        $dayCount = getDaysBetween2Dates($importantDate['committee_approval'], date('Y-m-d'));
                                        echo '<br>' . $dayCount . ' Days';
                                    } elseif ($importantDate['committee_approval_status'] == 1) {
                                        echo "Completed <br>(Date not updated!)";
                                    } elseif ($importantDate['committee_approval_status'] == 2) {
                                        echo "Pending";
                                    } elseif ($importantDate['committee_approval_status'] == 3) {
                                        echo "Not Required";
                                    } else {
                                        echo "Not Updated";
                                    }
                                    ?>
                                </h3>

                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="list-item">
                            <div class="sub-card-v <?php
                                                    if ($importantDate['mantri_parishad_samiti_approval_status'] == 1) {
                                                        echo 'bg-green'; // Completed
                                                    } elseif ($importantDate['mantri_parishad_samiti_approval_status'] == 2) {
                                                        echo 'bg-yellow'; // Pending
                                                    } elseif ($importantDate['mantri_parishad_samiti_approval_status'] == 3) {
                                                        echo 'bg-gray'; // Not Required
                                                    } else {
                                                        echo 'bg-red'; // Not Updated
                                                    }
                                                    ?>">
                                <p><?= $this->lang->line('mantri_parishad_approval') ?></p>
                                <h3 class="sub-card-vl">
                                    <?php if (isset($importantDate['mantri_parishad_samiti_approval']) && strtotime($importantDate['mantri_parishad_samiti_approval']) && $importantDate['mantri_parishad_samiti_approval'] != '1970-01-01'  && $importantDate['mantri_parishad_samiti_approval_status'] == 1) {
                                        echo date('d-m-Y', strtotime($importantDate['mantri_parishad_samiti_approval']));
                                        $dayCount = getDaysBetween2Dates($importantDate['mantri_parishad_samiti_approval'], date('Y-m-d'));
                                        echo '<br>' . $dayCount . ' Days';
                                    } elseif ($importantDate['mantri_parishad_samiti_approval_status'] == 1) {
                                        echo "Completed <br>(Date not updated!)";
                                    } else {
                                        echo $importantDate['mantri_parishad_samiti_approval'];
                                    } ?></h3>
                            </div>
                        </div>



                        <!-- ./col -->
                        <div class="list-item">
                            <div class="sub-card-v  <?php
                                                    if ($importantDate['sfc_efc_psc_status'] == 1) {
                                                        echo 'bg-green'; // Completed
                                                    } elseif ($importantDate['sfc_efc_psc_status'] == 2) {
                                                        echo 'bg-yellow'; // Pending
                                                    } elseif ($importantDate['sfc_efc_psc_status'] == 3) {
                                                        echo 'bg-gray'; // Not Required
                                                    } else {
                                                        echo 'bg-red'; // Not Updated
                                                    }
                                                    ?>">
                                <p> <?= $this->lang->line('sfc_efc_psc_approvals'); ?></p>
                                <h3 class="sub-card-vl">
                                    <?php
                                    echo $importantDate['sfc_efc_psc_type'] . '<br>';
                                    echo $importantDate['sfc_efc_psc_status_name'] . '<br>';

                                    if (
                                        isset($importantDate['sfc_efc_psc_date']) && strtotime($importantDate['sfc_efc_psc_date'])
                                        && $importantDate['sfc_efc_psc_date'] != '1970-01-01'  && $importantDate['sfc_efc_psc_status'] == 1
                                    ) {
                                        echo date('d-m-Y', strtotime($importantDate['sfc_efc_psc_date']));
                                        $dayCount = getDaysBetween2Dates($importantDate['sfc_efc_psc_date'], date('Y-m-d'));
                                        echo '<br>' . $dayCount . ' Days';
                                    } elseif (
                                        isset($importantDate['sfc_efc_psc_date']) && strtotime($importantDate['sfc_efc_psc_date'])
                                        && $importantDate['sfc_efc_psc_date'] != '1970-01-01' && $importantDate['sfc_efc_psc_status'] == 2
                                    ) {

                                        echo date('d-m-Y', strtotime($importantDate['sfc_efc_psc_date']));
                                        $dayCount = getDaysBetween2Dates($importantDate['sfc_efc_psc_date'], date('Y-m-d'));
                                        echo '<br>' . $dayCount . ' Days';
                                    } ?></h3>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="list-item">
                            <div class="sub-card-v <?php
                                                    if ($importantDate['dpr_completion_status'] == 1) {
                                                        echo 'bg-orange'; // Under Preparation
                                                    } elseif ($importantDate['dpr_completion_status'] == 2) {
                                                        echo 'bg-green'; // Prepared
                                                    } elseif ($importantDate['dpr_completion_status'] == 3) {
                                                        echo 'bg-gray'; // Tender without DPR
                                                    } elseif ($importantDate['dpr_completion_status'] == 4) {
                                                        echo 'bg-gray'; // DPR Not Required
                                                    } else {
                                                        echo 'bg-red'; // Not Updated
                                                    }
                                                    ?>
                                ">
                                <p><?= $this->lang->line('dpr_started'); ?></p>
                                <h3 class="sub-card-vl">
                                    <?php if ($importantDate['dpr_completion_status'] == 2) {
                                        echo "Prepared <br>";
                                        if (!empty($importantDate['dpr_started']) && $importantDate['dpr_started'] != '1970-01-01') {

                                            echo date('d-m-Y', strtotime($importantDate['dpr_started']));
                                            $dayCount = getDaysBetween2Dates($importantDate['dpr_started'], date('Y-m-d'));
                                            echo '<br>' . $dayCount . ' Days';
                                        } else {
                                            echo "DPR Date Not Filled";
                                        }
                                    } else if ($importantDate['dpr_completion_status'] == 1) {
                                        echo "under prepation <br>";
                                        if (!empty($importantDate['dpr_started']) && $importantDate['dpr_started'] != '1970-01-01') {

                                            echo date('d-m-Y', strtotime($importantDate['dpr_started']));
                                            $dayCount = getDaysBetween2Dates($importantDate['dpr_started'], date('Y-m-d'));
                                            echo '<br>' . $dayCount . ' Days';
                                        } else {
                                            echo "DPR Date Not Filled";
                                        }
                                    } else {
                                        echo $importantDate['dpr_completion_status_inword'];
                                    } ?></h3>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="list-item">
                            <div class="sub-card-v <?php
                                                    if ($importantDate['dpr_completion_status'] == 1) {
                                                        echo 'bg-orange'; // Under Preparation
                                                    } elseif ($importantDate['dpr_completion_status'] == 2) {
                                                        echo 'bg-green'; // Prepared
                                                    } elseif ($importantDate['dpr_completion_status'] == 3) {
                                                        echo 'bg-gray'; // Tender without DPR
                                                    } elseif ($importantDate['dpr_completion_status'] == 4) {
                                                        echo 'bg-gray'; // DPR Not Required
                                                    } else {
                                                        echo 'bg-red'; // Not Updated
                                                    }
                                                    ?>">
                                <p><?= $this->lang->line('dpr_completion'); ?></p>
                                <h3 class="sub-card-vl">
                                    <?php if (isset($importantDate['dpr_completion']) && $importantDate['dpr_completion'] != '1970-01-01' && strtotime($importantDate['dpr_completion']) && $importantDate['dpr_completion_status'] == 2) {
                                        echo date('d-m-Y', strtotime($importantDate['dpr_completion']));
                                        $dayCount = getDaysBetween2Dates($importantDate['dpr_completion'], date('Y-m-d'));
                                        echo '<br>' . $dayCount . ' Days';
                                    } else if ($importantDate['dpr_completion_status'] == 2) {
                                        echo "Prepared <br>(Date not updated!)";
                                    } else {
                                        echo $importantDate['dpr_completion_status_inword'];
                                    } ?></h3>
                            </div>
                        </div>
                        <!-- ./col -->

                        <!-- ./col  administrative_sanction_status -->

                        <!-- ./col -->
                        <div class="list-item">
                            <div class="sub-card-v <?php
                                                    if ($projectDetailsData->tender_published === '1' || $projectDetailsData->tender_published === 1) {
                                                        echo 'bg-green'; // Yes
                                                    } elseif ($projectDetailsData->tender_published === '0' || $projectDetailsData->tender_published === 0) {
                                                        echo 'bg-gray'; // No
                                                    } else {
                                                        echo 'bg-red'; // Not Updated
                                                    }
                                                    ?>">
                                <p><?= $this->lang->line('tender_publication'); ?></p>
                                <h3 class="sub-card-vl">
                                    <?php if (isset($importantDate['tender_publication']) && strtotime($importantDate['tender_publication']) && $importantDate['tender_publication'] != '1970-01-01') {
                                        echo date('d-m-Y', strtotime($importantDate['tender_publication']));
                                        $dayCount = getDaysBetween2Dates($importantDate['tender_publication'], date('Y-m-d'));
                                        echo '<br>' . $dayCount . ' Days';
                                    } else {
                                        echo '-';
                                    } ?></h3>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="list-item">
                            <div class="sub-card-v <?php
                                                    if ($projectDetailsData->tender_successful == 1) {
                                                        echo 'bg-green'; // Yes
                                                    } elseif ($projectDetailsData->tender_successful == 0) {
                                                        echo 'bg-gray'; // No
                                                    } elseif ($projectDetailsData->tender_successful == 2) {
                                                        echo 'bg-orange'; // In Progress
                                                    } else {
                                                        echo 'bg-red'; // Not Updated
                                                    }
                                                    ?>">
                                <p><?= $this->lang->line('tender_closing'); ?></p>
                                <h3 class="sub-card-vl"><?php if (isset($importantDate['tender_closing']) && strtotime($importantDate['tender_closing']) && $importantDate['tender_closing'] != '1970-01-01') {
                                                            echo date('d-m-Y', strtotime($importantDate['tender_closing']));
                                                            $dayCount = getDaysBetween2Dates($importantDate['tender_closing'], date('Y-m-d'));
                                                            echo '<br>' . $dayCount . ' Days';
                                                        } else {
                                                            echo '-';
                                                        } ?></h3>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="list-item">
                            <div class="sub-card-v  <?php
                                                    if ($projectDetailsData->technical_evaluation == 1) {
                                                        echo 'bg-green'; // Completed
                                                    } elseif ($projectDetailsData->technical_evaluation == 0) {
                                                        echo 'bg-yellow'; // Pending
                                                    } else {
                                                        echo 'bg-red'; // Not Updated
                                                    }
                                                    ?>">
                                <p><?= $this->lang->line('technical_evaluation'); ?></p>
                                <h3 class="sub-card-vl"><?php if (isset($importantDate['technical_evaluation']) && strtotime($importantDate['technical_evaluation']) && $importantDate['technical_evaluation'] != '1970-01-01') {
                                                            echo date('d-m-Y', strtotime($importantDate['technical_evaluation']));
                                                            $dayCount = getDaysBetween2Dates($importantDate['technical_evaluation'], date('Y-m-d'));
                                                            echo '<br>' . $dayCount . ' Days';
                                                        } else {
                                                            echo '-';
                                                        } ?></h3>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="list-item">
                            <div class="sub-card-v  <?php
                                                    if ($projectDetailsData->financial_evaluation == 1) {
                                                        echo 'bg-green'; // Completed
                                                    } elseif ($projectDetailsData->financial_evaluation == 0) {
                                                        echo 'bg-yellow'; // Pending
                                                    } else {
                                                        echo 'bg-red'; // Not Updated
                                                    }
                                                    ?>">
                                <p><?= $this->lang->line('financial_evaluation'); ?></p>
                                <h3 class="sub-card-vl"><?php if (isset($importantDate['financial_evaluation']) && strtotime($importantDate['financial_evaluation']) && $importantDate['financial_evaluation'] != '1970-01-01') {
                                                            echo date('d-m-Y', strtotime($importantDate['financial_evaluation']));
                                                            $dayCount = getDaysBetween2Dates($importantDate['financial_evaluation'], date('Y-m-d'));
                                                            echo '<br>' . $dayCount . ' Days';
                                                        } else {
                                                            echo '-';
                                                        } ?></h3>
                            </div>
                        </div>
                        <!-- ./col -->


                        <div class="list-item">
                            <div class="sub-card-v  <?php
                                                    if ($projectDetailsData->financial_sanction == 1) {
                                                        echo 'bg-green'; // Completed
                                                    } elseif ($projectDetailsData->financial_sanction == 0) {
                                                        echo 'bg-yellow'; // Pending
                                                    } else {
                                                        echo 'bg-red'; // Not Updated
                                                    }
                                                    ?>">
                                <p><?= $this->lang->line('financial_sanction'); ?></p>
                                <h3 class="sub-card-vl"> <?php if (isset($importantDate['financial_sanction']) && strtotime($importantDate['financial_sanction']) && $importantDate['financial_sanction'] != '1970-01-01') {
                                                                echo date('d-m-Y', strtotime($importantDate['financial_sanction']));
                                                                $dayCount = getDaysBetween2Dates($importantDate['financial_sanction'], date('Y-m-d'));
                                                                echo '<br>' . $dayCount . ' Days';
                                                            } else {
                                                                echo '-';
                                                            } ?></h3>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="list-item">
                            <div class="sub-card-v  <?php
                                                    if ($projectDetailsData->loi_issued == 1) {
                                                        echo 'bg-green'; // Yes
                                                    } elseif ($projectDetailsData->loi_issued == 0) {
                                                        echo 'bg-yellow'; // No
                                                    } else {
                                                        echo 'bg-red'; // Not Updated
                                                    }
                                                    ?>">
                                <p><?= $this->lang->line('loi'); ?></p>
                                <h3 class="sub-card-vl"><?= ($importantDate['loi'] != '' && $importantDate['loi'] != '-' && $importantDate['loi'] != 'NO' && $importantDate['loi'] != '1970-01-01') ? date('d-m-Y', strtotime($importantDate['loi'])) : '-'; ?>

                                    <?php if ($importantDate['loi'] != 'NO' && $importantDate['loi'] != '' && $importantDate['loi'] != '-' && $importantDate['loi'] != '1970-01-01') {
                                        $dayCount = getDaysBetween2Dates($importantDate['loi'], date('Y-m-d'));
                                        echo '<br>' . $dayCount . ' Days';
                                    }      ?></h3>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="list-item">
                            <div class="sub-card-v <?php
                                                    if ($projectDetailsData->agreement_signed == 1) {
                                                        echo 'bg-green'; // Yes
                                                    } elseif ($projectDetailsData->agreement_signed == 0) {
                                                        echo 'bg-yellow'; // No
                                                    } else {
                                                        echo 'bg-red'; // Not Updated
                                                    }
                                                    ?>">
                                <p><?= $this->lang->line('agreement'); ?></p>
                                <h3 class="sub-card-vl"><?= ($importantDate['agreement'] != '' && $importantDate['agreement'] != '-' && $importantDate['agreement'] != 'NO' && $importantDate['agreement'] != '1970-01-01') ? date('d-m-Y', strtotime($importantDate['agreement'])) : '-'; ?>
                                    <?php if ($importantDate['agreement'] != 'NO' && $importantDate['agreement'] != '' && $importantDate['agreement'] != '-' && $importantDate['agreement'] != '1970-01-01') {
                                        $dayCount = getDaysBetween2Dates($importantDate['agreement'], date('Y-m-d'));
                                        echo '<br>' . $dayCount . ' Days';
                                    }  ?>

                                </h3>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="list-item">
                            <div class="sub-card-v <?php
                                                    if ($projectDetailsData->work_order_issued == 1) {
                                                        echo 'bg-green'; // Yes
                                                    } elseif ($projectDetailsData->work_order_issued == 0) {
                                                        echo 'bg-yellow'; // No
                                                    } else {
                                                        echo 'bg-red'; // Not Updated
                                                    }
                                                    ?>">
                                <p><?= $this->lang->line('work_order_issued'); ?></p>
                                <h3 class="sub-card-vl"><?php if (isset($importantDate['work_order_issued']) && strtotime($importantDate['work_order_issued']) && $importantDate['work_order_issued'] != 'NO' && $importantDate['work_order_issued'] != '1970-01-01') {
                                                            echo  date('d-m-Y', strtotime($importantDate['work_order_issued']));
                                                            $dayCount = getDaysBetween2Dates($importantDate['work_order_issued'], date('Y-m-d'));
                                                            echo '<br>' . $dayCount . ' Days';
                                                        } else {
                                                            echo '-';
                                                        } ?></h3>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="list-item">
                            <div class="sub-card-v  <?php
                                                    if ($projectDetailsData->implementation_start == 1) {
                                                        echo 'bg-green'; // Yes
                                                    } elseif ($projectDetailsData->implementation_start == 0) {
                                                        echo 'bg-yellow'; // No
                                                    } else {
                                                        echo 'bg-red'; // Not Updated
                                                    }
                                                    ?>">
                                <p><?= $this->lang->line('work_completion'); ?></p>
                                <h3 class="sub-card-vl"><?php if (isset($importantDate['work_completion']) && strtotime($importantDate['work_completion']) && $importantDate['work_completion'] != 'NO' && $importantDate['work_completion'] != '1970-01-01') {
                                                            echo date('d-m-Y', strtotime($importantDate['work_completion']));
                                                            $dayCount = getDaysBetween2Dates($importantDate['work_completion'], date('Y-m-d'));
                                                            echo '<br>' . $dayCount . ' Days';
                                                        } else {
                                                            echo '-';
                                                        } ?></h3>
                            </div>
                        </div>
                        <!-- ./col -->
                    </div>
                    <!-- ./row -->

                </div>
            </div>

            <div class="card simastha-card-light">
                <div class="card-header">
                    <h2 class="card-title"><i class="fas fa-wallet"></i><?= $this->lang->line('project_financials'); ?></h2>
                </div>
                <div class="card-body">
                    <div class="grid-li-view">
                        <div class="list-item">
                            <div class="sub-card-v <?php
                                                    if ($projectDetailsData->division_committee_approval == 1) {
                                                        echo 'bg-green'; // Completed
                                                    } elseif ($projectDetailsData->division_committee_approval == 2) {
                                                        echo 'bg-yellow'; // Pending
                                                    } elseif ($projectDetailsData->division_committee_approval == 3) {
                                                        echo 'bg-gray'; // Not Required
                                                    } else {
                                                        echo 'bg-red'; // Not Updated
                                                    }
                                                    ?>">
                                <p><?= $this->lang->line('simhasth_committee_approval') ?></p>
                                <h3 class="sub-card-vl"> <?= (isset($projectDetailsData->division_committee_sanctioned_amount) && $projectDetailsData->division_committee_sanctioned_amount > 0)
                                                                ? number_format($projectDetailsData->division_committee_sanctioned_amount / 10000000, 2) . " Cr."
                                                                : "-"; ?></h3>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="list-item">
                            <div class="sub-card-v <?php
                                                    if ($importantDate['committee_approval_status'] == 1) {
                                                        echo 'bg-green'; // Completed
                                                    } elseif ($importantDate['committee_approval_status'] == 2) {
                                                        echo 'bg-yellow'; // Pending
                                                    } elseif ($importantDate['committee_approval_status'] == 3) {
                                                        echo 'bg-gray'; // Not Required
                                                    } else {
                                                        echo 'bg-red'; // Not Updated
                                                    }
                                                    ?>">
                                <p><?= $this->lang->line('cs_committee_approval'); ?></p>
                                <h3 class="sub-card-vl"> <?= (isset($projectFinancial['committee_approval']) && $projectFinancial['committee_approval'] > 0)
                                                                ? number_format($projectFinancial['committee_approval'] / 10000000, 2) . " Cr."
                                                                : "-"; ?></h3>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="list-item">
                            <div class="sub-card-v <?php
                                                    if ($importantDate['mantri_parishad_samiti_approval_status'] == 1) {
                                                        echo 'bg-green'; // Completed
                                                    } elseif ($importantDate['mantri_parishad_samiti_approval_status'] == 2) {
                                                        echo 'bg-yellow'; // Pending
                                                    } elseif ($importantDate['mantri_parishad_samiti_approval_status'] == 3) {
                                                        echo 'bg-gray'; // Not Required
                                                    } else {
                                                        echo 'bg-red'; // Not Updated
                                                    }
                                                    ?>">
                                <p><?= $this->lang->line('mantri_parishad_approval'); ?></p>
                                <h3 class="sub-card-vl"><?= (isset($projectFinancial['mantri_parishad_samiti_approval']) && $projectFinancial['mantri_parishad_samiti_approval'] > 0)
                                                            ? number_format($projectFinancial['mantri_parishad_samiti_approval'] / 10000000, 2) . " Cr."
                                                            : "-"; ?></h3>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="list-item">
                            <div class="sub-card-v">
                                <p><?= $this->lang->line('land_acquisition'); ?></p>
                                <h3 class="sub-card-vl"> <?= (isset($projectFinancial['land_acquisition']) && $projectFinancial['land_acquisition'] > 0)
                                                                ? number_format($projectFinancial['land_acquisition'] / 10000000, 2) . " Cr."
                                                                : $projectFinancial['requiredLastAndcompensation']; ?></h3>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="list-item">
                            <div class="sub-card-v">
                                <!-- <p><//?= $this->lang->line('completion');?></p> -->

                                <p>Compensation</p>
                                <h3 class="sub-card-vl"> <?= (isset($projectFinancial['compensation']) && $projectFinancial['compensation'] > 0)
                                                                ? number_format($projectFinancial['compensation'] / 10000000, 2) . " Cr."
                                                                : $projectFinancial['requiredLastAndcompensation']; ?></h3>
                            </div>
                        </div>
                        <!-- ./col -->
                       
                        <div class="list-item">
                            <div class="sub-card-v <?php
                                                    if ($projectDetailsData->agreement_signed == 1) {
                                                        echo 'bg-green'; // Yes
                                                    } elseif ($projectDetailsData->agreement_signed == 0) {
                                                        echo 'bg-yellow'; // No
                                                    } else {
                                                        echo 'bg-red'; // Not Updated
                                                    }
                                                    ?>">
                                <p><?= $this->lang->line('agreement') ?></p>
                                <h3 class="sub-card-vl"> <?= (isset($projectFinancial['agreement']) && $projectFinancial['agreement'] > 0)
                                                                ? number_format($projectFinancial['agreement'] / 10000000, 2) . " Cr."
                                                                : "-"; ?></h3>
                            </div>
                        </div>
                        <!-- ./col -->

                        <div class="list-item d-none">
                            <div class="sub-card-v">
                                <p><?= $this->lang->line('fund_sanctioned') ?></p>
                                <h3 class="sub-card-vl"><?= (isset($projectFinancial['fund_sanctioned']) && is_numeric($projectFinancial['fund_sanctioned']) && $projectFinancial['fund_sanctioned'] > 0)
                                                            ? number_format((float)$projectFinancial['fund_sanctioned'] / 10000000, 2) . " Cr."
                                                            : "-"; ?></h3>
                            </div>
                        </div>
                        <!-- ./col -->

                        <div class="list-item">
                            <div class="sub-card-v">
                                <p><?= $this->lang->line('fund_released') ?></p>
                                <h3 class="sub-card-vl"> <?= (isset($projectFinancial['fund_released']) && $projectFinancial['fund_released'] > 0)
                                                                ? number_format($projectFinancial['fund_released'] / 10000000, 2) . " Cr."
                                                                : "-"; ?></h3>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="list-item">
                            <div class="sub-card-v">
                                <p><?= $this->lang->line('invoice_raised_Cr') ?></p>
                                <h3 class="sub-card-vl"> </h3>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="list-item">
                            <div class="sub-card-v">
                                <p><?= $this->lang->line('fund_utilized') ?></p>
                                <h3 class="sub-card-vl"><?= (isset($projectFinancial['fund_utilized']) && $projectFinancial['fund_utilized'] > 0)
                                                            ? number_format($projectFinancial['fund_utilized'] / 10000000, 2) . " Cr."
                                                            : "-"; ?></h3>
                            </div>
                        </div>
                        <!-- ./col -->

                    </div>
                    <!-- ./row -->
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-sm-12">
            <?php
            $projectData = json_decode($projectGeoLocationData);
            ?>

            <?php
            $actualProgress = '0.00';
            $required = '0.00';
            $difference = '0.00';
            $expectedDate = 'N/A';

            $actual = $actualProgress = (!empty($actualProgressText) && $actualProgressText > 0) ? number_format($actualProgressText, 2) . '%' : '0';
            $required = (!empty($expectedProgressText) && $expectedProgressText > 0) ? number_format($expectedProgressText, 2) . '%' : '0';

            $difference = number_format((float)$actualProgress - (float)$required, 2, '.', '');
            $expectedDate = (!empty($expectedEndDateValue) && $expectedEndDateValue !== '0000-00-00') ? $expectedEndDateValue : 'N/A';

            $tooltip = "Actual Progress (%): {$actualProgress}%\nRequired Progress (%): {$required}%\nDifference in Progress (%): {$difference}%\nExpected Completion Date: {$expectedDate}";


            $actualBarClass = (!empty($projectData) && $actualProgress >= $required) ? 'bg-green' : 'bg-red';


            ?>

            <div id="BoxTaskActivity" class="newDashclass1 mb-2">
                <div class="progress-project physical-progress">
                    <p class="progress-label">Actual <?= $this->lang->line('physical_progress') ?></p>
                    <div class="progress-bar-box">
                        <div class="progress">
                            <div class="progress-bar <?= $actualBarClass; ?>" role="progressbar" aria-valuenow="" aria-valuemin="0" aria-valuemax="100"
                                style="width: <?= (!empty($projectData) && $actualProgress > 0) ? $actualProgress : 0 ?>;" title="<?= (!empty($projectData) && $actualProgress > 0) ? $actualProgress : 0 ?>">
                                <p><?= (!empty($projectData) && $actualProgress > 0) ? $actualProgress : 0 ?></p>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="progress-project financial-progress-figure">
                    <p class="progress-label">Planned <?= $this->lang->line('physical_progress') ?></p>
                    <div class="progress-bar-box">
                        <div class="progress">
                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="" aria-valuemin="0" aria-valuemax="100"
                                style="width: <?= (!empty($projectData) && $required > 0) ? $required : 0 ?>;" title="<?= (!empty($projectData) && $required > 0) ? $required : 0 ?>">
                                <p><?= (!empty($projectData) && $required > 0) ? $required : 0 ?></p>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="progress-project financial-progress">
                    <p class="progress-label"><?= $this->lang->line('financial_progress') ?></p>
                    <div class="progress-bar-box">
                        <div class="progress">
                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="" aria-valuemin="0" aria-valuemax="100"
                                style="width: <?= (!empty($projectData) && $projectData->financial_progress > 0) ? $projectData->financial_progress : 0 ?>%;" title="<?= (!empty($projectData) && $projectData->financial_progress > 0) ? $projectData->financial_progress : 0 ?>">
                                <p><?= (!empty($projectData) && $projectData->financial_progress > 0) ? $projectData->financial_progress : 0 ?>%</p>
                            </div>
                        </div>
                    </div>
                </div>
                 <?php
                                $agreementAmount    = $projectData->agreement_amount ?? null;
                                $financialProgress  = $projectData->financial_progress ?? null;
                                $financialAmount = $projectDetailsData->fund_disbursed;;
                               
                                ?>
                <div class="progress-project financial-progress-figure">
                    <p class="progress-label"><?= $this->lang->line('financial_progress_Cr') ?></p>
                    <div class="progress-bar-box">
                        <div class="progress">
                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="" aria-valuemin="0" aria-valuemax="100">
                                <p><?= $financialAmount ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <p>Vendor Name : <?= $projectData->vendor_name; ?></p>
            </div>
            <div class="zoom-section" id="zoomSection">
                <div class="card simastha-card-light">
                    <div class="card-header d-flex justify-content-between">
                        <?php if (isset($project_id) && $project_id != '' && $project_id > 0) {
                            $url = base_url('Map/index/' . encrypt($project_id));
                        } else {
                            $url = base_url('Map');
                        } ?>
                        <h2 class="card-title"><i class="fas fa-map-pin"></i>Location <span class="title-header-no" title="Total Uploaded KML" id="kmlCounthere"></span></h2>
                        <div class=" maps-btn-toolbar">
                            <a href="<?= $url ?>" class="btn btn-info" target="_black"><i class="fa fa-eye"></i><small class="btn-text">Integrated map</small></a>
                            <button class="zoom-toggle btn" id="zoomBtn">
                                <i class="fa fa-expand" id="zoomIcon"></i>
                            </button>
                        </div>
                    </div>
                    
                </div>
                <!-- /.card -->
            </div>
            <div class="zoom-section" id="projectListZoomSection">
                <div class="card simastha-card-light">
                    <div class="card-header">
                        <h2 class="card-title"><i class="fas fa-business-time"></i><?= $this->lang->line('project_features_list') ?></h2>
                        <button class="zoom-toggle" id="projectListZoomBtn">
                            <i class="fa fa-expand" id="projectListZoomIcon"></i>
                        </button>
                    </div>
                    <div class="card-body zoom-content grid-view-li">
                        <div class="table-responsive scroll-bar-table mobile-table-view">
                            <table class="table table-sm table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th><?= $this->lang->line('s_no') ?></th>
                                        <th><?= $this->lang->line('project_features') ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                    if (isset($project_feature) && !empty($project_feature)) {
                                        $i = 0;
                                        foreach ($project_feature as $projectFeaturesData) {
                                            $i++; ?>
                                            <tr>
                                                <td data-title="<?= $this->lang->line('s_no') ?>"><?php echo $i; ?></td>
                                                <td data-title="<?= $this->lang->line('project_features') ?>"><?php echo $projectFeaturesData->project_features; ?> </td>
                                            </tr>
                                    <?php }
                                    } else {
                                        echo "<tr><td colspan='2'>No record found!</td><tr>";
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->




            <div class="zoom-section" id="projectManpowerMachineryZoomSection">
                <div class="card simastha-card-light">
                    <div class="card-header">
                        <h2 class="card-title"><i class="fas fa-business-time"></i><?= $this->lang->line('manpower_machinery') ?> </h2>
                        <button class="zoom-toggle" id="projectManpowerMachineryZoomBtn">
                            <i class="fa fa-expand" id="projectManpowerMachineryZoomIcon"></i>
                        </button>
                    </div>
                    <div class="card-body zoom-content grid-view-li">
                        <div class="table-responsive scroll-bar-table mobile-table-view">
                            <table class="table table-sm table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <!-- <th><?= $this->lang->line('s_no') ?></th> -->
                                        <th widtwidth="20%"><?= $this->lang->line('date') ?></th>
                                        <th><?= $this->lang->line('no_of_manpower') ?></th>
                                        <th><?= $this->lang->line('no_of_machinery') ?></th>
                                        <th><?= $this->lang->line('manpower_machinery_remark') ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                    if (isset($manpower_machinery) && !empty($manpower_machinery)) {
                                        $i = 0;
                                        foreach ($manpower_machinery as $projectManpowerMachineryData) {
                                            $i++; ?>
                                            <tr>
                                                <!-- <td><?php echo $i; ?></td> -->
                                                <td data-title="<?= $this->lang->line('date') ?>"><?php echo date('d-m-Y', strtotime($projectManpowerMachineryData->manpower_machinery_date)); ?> </td>
                                                <td data-title="<?= $this->lang->line('no_of_manpower') ?>"><?php echo $projectManpowerMachineryData->no_of_manpower; ?> </td>
                                                <td data-title="<?= $this->lang->line('no_of_machinery') ?>"><?php echo $projectManpowerMachineryData->no_of_machinery; ?> </td>
                                                <td data-title="<?= $this->lang->line('manpower_machinery_remark') ?>"><?php echo $projectManpowerMachineryData->manpower_machinery_remark; ?> </td>
                                            </tr>
                                    <?php }
                                    } else {
                                        echo "<tr class='text-center avlok pachouri'><td colspan='4'>No record found!</td><tr>";
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->



            <div class="card simastha-card-light d-none">
                <div class="card-header">
                    <h2 class="card-title"><i class="fas fa-business-time"></i><?= $this->lang->line('stakeholders') ?> </h2>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php if (!empty($stackeholder)) {
                            foreach ($stackeholder as $agencData) { ?>
                                <div class="col">
                                    <div class="sub-card-v">
                                        <!-- <p>Critical Project</p> -->
                                        <h3 class="sub-card-vl"><?= $agencData->agency_name; ?></h3>
                                    </div>
                                </div>
                        <?php }
                        } ?>
                        <!-- ./col -->
                    </div>
                    <!-- ./row -->
                </div>
            </div>
            <!-- /.card -->
            <!-- <//?php print_data(json_decode($projectGeoLocationData));?> -->
        </div>

        <div class="col-lg-6 md-6 col-sm-12">
            <div class="zoom-section" id="nocZoomSection">
                <div class="card simastha-card-light">
                    <div class="card-header">
                        <h2 class="card-title"><i class="fas fa-clipboard-list"></i><?= $this->lang->line('project_nocs_tab_name') ?></h2>
                        <button class="zoom-toggle" id="nocZoomBtn">
                            <i class="fa fa-expand" id="nocZoomIcon"></i>
                        </button>
                    </div>
                    <div class="card-body zoom-content grid-view-li">
                        <div class="table-responsive scroll-bar-table mobile-table-view">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col" style="width: 13%;"><?= $this->lang->line('s_no') ?></th>
                                        <th scope="col" style="width: 20%;"><?= $this->lang->line('dependency_type') ?></th>
                                        <th scope="col" style="width: 20%;"><?= $this->lang->line('dependency_on') ?></th>
                                        <th scope="col" style="width: 20%;"><?= $this->lang->line('description') ?></th>
                                        <th scope="col" style="width: 10%;"><?= $this->lang->line('application_communication_date') ?></th>
                                        <th scope="col" style="width: 10%;"><?= $this->lang->line('application_communication_document') ?></th>
                                        <th scope="col" style="width: 10%;"><?= $this->lang->line('completion_date') ?></th>
                                        <th scope="col" style="width: 10%;"><?= $this->lang->line('document_completion') ?></th>
                                        <th scope="col" style="width: 30%;"><?= $this->lang->line('remark') ?></th>
                                        <th scope="col" style="width: 10%;"><?= $this->lang->line('status') ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (isset($projectNoc_data) && !empty($projectNoc_data)) {
                                        foreach ($projectNoc_data as $key => $projectNocData) { ?>
                                            <tr>
                                                <td data-title="<?= $this->lang->line('s_no') ?>"><?= $key + 1 ?></td>
                                                <td data-title="<?= $this->lang->line('dependency_type') ?>"><?php echo $projectNocData['noc_type_name']; ?></td>
                                                <td data-title="<?= $this->lang->line('dependency_on') ?>"><?php echo $projectNocData['agency_name']; ?></td>
                                                <td data-title="<?= $this->lang->line('description') ?>"><?php echo $projectNocData['noc_description']; ?></td>
                                                <td data-title="<?= $this->lang->line('application_communication_date') ?>"><?php echo ($projectNocData['noc_target_date'] == '0000-00-00') ? '' : date('d-m-Y', strtotime($projectNocData['noc_target_date'])); ?></td>

                                                <td data-title="<?= $this->lang->line('application_communication_document') ?>">
                                                    <?php if (!empty($projectNocData['noc_document_application'])) { ?>
                                                        <a href="<?php echo base_url('uploads/location_document/' . $projectNocData['noc_document_application']); ?>" target="_blank">
                                                            <i class="fa fa-file-word-o" aria-hidden="true"></i>
                                                        </a>
                                                    <?php } ?>
                                                </td>

                                                <td data-title="<?= $this->lang->line('completion_date') ?>"><?php echo ($projectNocData['noc_completion_date'] == '0000-00-00') ? '' : date('d-m-Y', strtotime($projectNocData['noc_completion_date'])); ?> </td>

                                                <td data-title="<?= $this->lang->line('document_completion') ?>">
                                                    <?php if (!empty($projectNocData['noc_document'])) { ?>
                                                        <a href="<?php echo base_url('uploads/location_document/' . $projectNocData['noc_document']); ?>" target="_blank">
                                                            <i class="fa fa-file-word-o" aria-hidden="true"></i>
                                                        </a>
                                                    <?php } ?>
                                                </td>
                                                <td data-title="<?= $this->lang->line('remark') ?>" class="text-left"><?php echo $projectNocData['noc_remark']; ?></td>
                                                <td data-title="<?= $this->lang->line('status') ?>">
                                                    <span class="badge <?= ($projectNocData['noc_status'] == 1) ? 'badge-soft-success' : 'badge-soft-warning' ?>">
                                                        <?= ($projectNocData['noc_status'] == 1) ? 'Completed' : 'Pending' ?>
                                                    </span>
                                                </td>
                                            </tr>
                                    <?php   }
                                    } else {
                                        echo "<tr><td colspan='6' class='text-center'>No record found!</td><tr>";
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>

        <!-- ./col -->
        <div class="col-lg-6 md-6 col-sm-12">
            <div class="zoom-section" id="kpiZoomSection">
                <div class="card simastha-card-light">
                    <div class="card-header">
                        <h2 class="card-title"><i class="fas fa-clipboard-list"></i><?= $this->lang->line('kpi') ?></h2>
                        <button class="zoom-toggle" id="kpiZoomBtn">
                            <i class="fa fa-expand" id="kpiZoomIcon"></i>
                        </button>
                    </div>
                    <div class="card-body zoom-content grid-view-li">
                        <div class="table-responsive scroll-bar-table mobile-table-view">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col"><?= $this->lang->line('s_no') ?></th>
                                        <th scope="col"><?= $this->lang->line('kpi') ?></th>
                                        <th scope="col"><?= $this->lang->line('target_kpi') ?></th>
                                        <th scope="col"><?= $this->lang->line('achieved_kpi') ?></th>
                                        <th scope="col"><?= $this->lang->line('achieved_percentage') ?>(%)</th>
                                        <th scope="col"><?= $this->lang->line('last_updated') ?></th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (isset($projectKpi) && count($projectKpi) > 0) {
                                        $cnt = 0;
                                        foreach ($projectKpi as $projectKpiData) {
                                            if (!empty($projectKpiData['kpi_name'])) {
                                                $cnt++; ?>
                                                <tr class="tr_rowKpi" data-rowid="<?php echo $projectKpiData['id']; ?>">
                                                    <td data-title="<?= $this->lang->line('s_no') ?>"><?= $cnt; ?></td>
                                                    <td data-title="<?= $this->lang->line('kpi') ?>"><?= $projectKpiData['kpi_name']; ?></td>
                                                    <td data-title="<?= $this->lang->line('target_kpi') ?>"><?= $projectKpiData['kpi_target']; ?></td>
                                                    <td data-title="<?= $this->lang->line('achieved_kpi') ?>"><?= $projectKpiData['kpi_achieved']; ?></td>
                                                    <td data-title="<?= $this->lang->line('achieved_percentage') ?>(%)"><?= $projectKpiData['kpi_achieved_percent']; ?></td>
                                                    <td data-title="<?= $this->lang->line('last_updated') ?>"><?= date('d-m-Y H:i', strtotime($projectKpiData['updated_on'])); ?></td>
                                                </tr>
                                    <?php  }
                                        }
                                    } else {
                                        echo "<tr><td colspan='6' class='text-center'>No record found!</td><tr>";
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- ./col -->

        <?php
        $statusMap = [
            1 => ['text' => 'Submitted', 'class' => 'badge-soft-primary'],       // Example badge color
            2 => ['text' => 'Approval Pending', 'class' => 'badge-soft-warning'],
            3 => ['text' => 'Approved', 'class' => 'badge-soft-success'],
            4 => ['text' => 'Rejected', 'class' => 'badge-soft-danger'],
        ];
        ?>

        <div class="col-lg-6 md-6 col-sm-12">
            <div class="zoom-section" id="kpiZoomSection">
                <div class="card simastha-card-light">
                    <div class="card-header">
                        <h2 class="card-title"><i class="fas fa-clipboard-list"></i><?= $this->lang->line('design_drawing') ?></h2>
                        <button class="zoom-toggle" id="kpiZoomBtn">
                            <i class="fa fa-expand" id="kpiZoomIcon"></i>
                        </button>
                    </div>
                    <div class="card-body zoom-content grid-view-li">
                        <div class="table-responsive scroll-bar-table mobile-table-view">
                            <table class=" table table-striped table-bordered table-sm task_table_list">
                                <thead>
                                    <tr>
                                        <th width="3%"><?= $this->lang->line('s_no') ?></th>
                                        <th width="20%"><?= $this->lang->line('design_drawing_title') ?></th>
                                        <th width="30%"><?= $this->lang->line('design_drawing_remark') ?></th>
                                        <th width="6%"><?= $this->lang->line('design_drawing_document') ?></th>
                                        <th width="15%"><?= $this->lang->line('created_date') ?></th>
                                        <th width="10%"><?= $this->lang->line('status') ?></th>
                                    </tr>
                                </thead>
                                <tbody class="project_features_rows">
                                    <?php if (isset($projectDesignDrawing) && !empty($projectDesignDrawing)) {
                                        $i = 0;
                                        foreach ($projectDesignDrawing as $DesignDrawingData) {
                                            $i++; ?>
                                            <tr data-rowid="<?php echo $DesignDrawingData['id']; ?>">
                                                <td data-title="<?= $this->lang->line('s_no') ?>"><span class="project_features_sr"><?php echo $i; ?> </span></td>
                                                <td data-title="<?= $this->lang->line('design_drawing_title') ?>" class="text-left"><?php echo $DesignDrawingData['design_drawing_title']; ?> </td>
                                                <td data-title="<?= $this->lang->line('design_drawing_remark') ?>" class="text-left"><?php echo $DesignDrawingData['design_drawing_remark']; ?> </td>
                                                <td data-title="<?= $this->lang->line('design_drawing_document') ?>">
                                                    <?php if (!empty($DesignDrawingData['design_drawing_document'])) { ?>
                                                        <a href="<?php echo base_url('uploads/location_document/' . $DesignDrawingData['design_drawing_document']); ?>" target="_blank">
                                                            <i class="fa fa-file-word-o" aria-hidden="true"></i>
                                                        </a>
                                                    <?php } ?>
                                                </td>
                                                <td data-title="<?= $this->lang->line('created_date') ?>" class="text-left">
                                                    <?php echo date('d-m-Y H:i', strtotime($DesignDrawingData['updated_on'])); ?> </td>
                                                <?php
                                                $status = $DesignDrawingData['design_drawing_status'];
                                                // Assuming this is the numeric status (1 to 4)
                                                // Default to some fallback if status is not in map
                                                $statusText = $statusMap[$status]['text'] ?? 'Unknown';
                                                $statusClass = $statusMap[$status]['class'] ?? 'badge-soft-secondary';
                                                ?>
                                                <td data-title="<?= $this->lang->line('status') ?>">
                                                    <span class="badge <?= $statusClass ?>">
                                                        <?= $statusText ?>
                                                    </span>
                                                </td>

                                            </tr>
                                    <?php }
                                    } else {
                                        echo "<tr><td colspan='6' class='text-center'>No record found!</td><tr>";
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>


        <div class="col-lg-6 md-6 col-sm-12">
            <div class="zoom-section" id="remarksZoomSection">
                <div class="card simastha-card-light">
                    <div class="card-header">
                        <h2 class="card-title"><i class="fas fa-clipboard-list"></i><?= $this->lang->line('project_remark') ?></h2>
                        <button class="zoom-toggle" id="remarksZoomBtn">
                            <i class="fa fa-expand" id="remarksZoomIcon"></i>
                        </button>
                    </div>
                    <div class="card-body zoom-content grid-view-li">
                        <div class="table-responsive scroll-bar-table mobile-table-view">
                            <table class="table table-sm table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th><?= $this->lang->line('s_no') ?></th>
                                        <th><?= $this->lang->line('project_remark') ?></th>
                                        <th><?= $this->lang->line('date') ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (isset($remarksList) && !empty($remarksList)) {
                                        foreach ($remarksList as $key => $remark) {
                                            if (!empty($remark->project_remark)) { ?>
                                                <tr>
                                                    <td data-title="<?= $this->lang->line('s_no') ?>"><?= $key + 1 ?></td>
                                                    <td data-title="<?= $this->lang->line('project_remark') ?>"><?= $remark->project_remark ?></td>
                                                    <td data-title="<?= $this->lang->line('date') ?>"><?= date('d-m-Y', strtotime($remark->created_date)) ?></td>
                                                </tr>
                                    <?php   }
                                        }
                                    } else {
                                        echo "<tr><td colspan='3'  class='text-center'>No record found!</td><tr>";
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

        </div>
        <!-- ./col -->

        <!-- #===========Show Cause Notice & Response List LIST------------------- -->
        <div class="col-lg-6 col-sm-12">
            <div class="zoom-section" id="showCauseNoticeZoomSection">
                <div class="card simastha-card-light">
                    <div class="card-header">
                        <h2 class="card-title"><i class="fas fa-clipboard-list"></i>Show Cause Notice & Response List</h2>
                        <button class="zoom-toggle" id="showCauseNoticeZoomBtn">
                            <i class="fa fa-expand" id="showCauseNoticeZoomIcon"></i>
                        </button>
                    </div>
                    <div class="card-body zoom-content grid-view-li">
                        <div class="table-responsive scroll-bar-table mobile-table-view">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th><?= $this->lang->line('s_no') ?></th>
                                        <th><?= $this->lang->line('project') ?></th>
                                        <th>SCN Category</th>
                                        <th>Inspection Date</th>
                                        <th>SCN Release Date</th>
                                        <th>Subject</th>
                                        <th>SCN Remark</th>
                                        <th>SCN Document</th>
                                        <th>SCN Response Date</th>
                                        <th>SCN Response Document</th>
                                        <th>SCN Response Remark</th>
                                        <th class="d-none">SCN Response By</th>

                                         <th>SCN Closer Date</th>
                                        <th>SCN Closer Document</th>
                                        <th>SCN Closer Remark</th>
                                        <th>SCN Closed By</th>


                                        <th>Response Status</th>


                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $s_no = 1;
                                    if (!empty($showCauseNotice)) {
                                        $showCauseNotice = (object)$showCauseNotice;
                                        foreach ($showCauseNotice as $row) {

                                    ?>
                                            <tr>
                                                <td data-title="Sr. No"><?= $s_no++; ?></td>
                                                <td data-title="Project"><?= htmlspecialchars($row->project_title); ?></td>
                                                <td data-title="SCN Category">
                                                    <?= htmlspecialchars($row->scn_category); ?>
                                                    <?php if ($row->scn_category_id == 1 && !empty($row->inspection_user_details)) { ?>
                                                        <br> (<?= htmlspecialchars($row->inspection_user_details); ?>)
                                                    <?php } ?>
                                                </td>

                                                <td data-title="Inspection Date">
                                                    <span class="date-td"> <?= !empty($row->allotment_start_date) ? date('d-m-Y', strtotime($row->allotment_start_date)) : '' ?>
                                                        -
                                                        <?= !empty($row->allotment_end_date) ? date('d-m-Y', strtotime($row->allotment_end_date)) : '' ?>
                                                    </span>
                                                </td>

                                                <td data-title="SCN Release Date">
                                                    <span class="date-td"> <?= !empty($row->scn_release_date) ? date('d-m-Y', strtotime($row->scn_release_date)) : '' ?>
                                                    </span>
                                                </td>

                                                <td data-title="Subject">
                                                    <?= htmlspecialchars($row->subject); ?>
                                                </td>

                                                <td data-title="SCN Remark">
                                                    <?= htmlspecialchars($row->scn_remark); ?>
                                                </td>

                                                <td data-title="SCN Document">
                                                    <?php if (!empty($row->scn_document)) { ?>
                                                        <a href="<?= base_url('uploads/inspection_document/' . $row->scn_document); ?>" target="_blank">
                                                            <i class="fa fa-file-word-o" aria-hidden="true"></i>
                                                        </a>
                                                    <?php } ?>
                                                </td>

                                                <td data-title="SCN Response Date">
                                                    <span class="date-td"> <?= !empty($row->scn_response_date) ? date('d-m-Y', strtotime($row->scn_response_date)) : '' ?>
                                                    </span>
                                                </td>

                                                <td data-title="SCN Response Document">
                                                    <?php if (!empty($row->scn_response_document)) { ?>
                                                        <a href="<?= base_url('uploads/inspection_document/' . $row->scn_response_document); ?>" target="_blank">
                                                            <i class="fa fa-file-word-o" aria-hidden="true"></i>
                                                        </a>
                                                    <?php } ?>
                                                </td>

                                                <td data-title="SCN Response Remark">
                                                    <?= !empty($row->scn_response_remark) ? htmlspecialchars($row->scn_response_remark) : ''; ?>
                                                </td>

                                                <td data-title="SCN Response By" class="d-none">
                                                    <?= !empty($row->scn_response_user_details) ? htmlspecialchars($row->scn_response_user_details) : ''; ?>
                                                </td>


                                                 <td data-title="SCN Closer Date">
                                                        <?= !empty($row->closed_date) ? date('d-m-Y', strtotime($row->closed_date)) : '' ?>
                                                    </td>

                                                    <td data-title="SCN Closed Document">
                                                        <?php if (!empty($row->upload_signed_document)) { ?>
                                                        <a href="<?= base_url('uploads/inspection_document/' . $row->upload_signed_document); ?>" target="_blank">
                                                            <i class="fa fa-file-word-o" aria-hidden="true"></i>
                                                        </a>
                                                        <?php } ?>
                                                    </td>

                                                    <td data-title="SCN Close Remark">
                                                        <?= !empty($row->scn_close_remark) ? htmlspecialchars($row->scn_close_remark) : ''; ?>
                                                    </td>

                                                    <td data-title="SCN Closed By">
                                                        <?= !empty($row->closed_by) ? htmlspecialchars($row->closed_by) : ''; ?>
                                                    </td>


                                                <td data-title="Response Status">
                                                   <?php
                                                        if ($row->scn_close_status == 1) {
                                                            echo '<span class="badge bg-success text-white">SCN Closed</span>';
                                                        } else {
                                                            echo ($row->scn_response_status == 1)
                                                                ? '<span class="badge bg-primary text-white">Respons Submited</span>'
                                                                : '<span class="badge bg-warning text-dark"> Response Pending</span>';
                                                        }
                                                        ?>
                                                </td>
                                            </tr>

                                    <?php
                                        }
                                    }else {
                                        echo "<tr><td colspan='17'  class='text-center'>No record found!</td><tr>";
                                    }
                                    ?>
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- #===========Inspection Allotment Action Taken LIST------------------- -->
        <div class="col-lg-6 col-sm-12">
            <div class="zoom-section" id="InspectionAllotmentAtrZoomSection">
                <div class="card simastha-card-light">
                    <div class="card-header">
                        <h2 class="card-title"><i class="fas fa-clipboard-list"></i>Inspection Allotment Action Taken List</h2>
                        <button class="zoom-toggle" id="InspectionAllotmentAtrZoomBtn">
                            <i class="fa fa-expand" id="InspectionAllotmentAtrZoomIcon"></i>
                        </button>
                    </div>
                    <div class="card-body zoom-content grid-view-li">
                        <div class="table-responsive scroll-bar-table mobile-table-view " id="ispectionAllotmentDataDiv">

                        </div>
                    </div>
                </div>
            </div>
        </div>



                      <!-- #===========PMU & Officers Inspection List  PMUOfficersInspection------------------- -->
                    <div class="col-lg-6 col-sm-6">
                        <div class="zoom-section" id="PMUOfficersInspectionZoomSection">
                            <div class="card simastha-card-light">
                                <div class="card-header">
                                    <h2 class="card-title"><i class="fas fa-clipboard-list"></i>PMU & Officers Inspection List</h2>
                                    <button class="zoom-toggle" id="PMUOfficersInspectionZoomBtn">
                                        <i class="fa fa-expand" id="PMUOfficersInspectionZoomIcon"></i>
                                    </button>
                                </div>
                                <div class="card-body zoom-content grid-view-li">
                                    <div class="table-responsive scroll-bar-table mobile-table-view">
                                         <?= $pmuOfficerInspection; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>






    </div>
</div>
<!-- Load Google Maps API script without callback -->

<!-- Modal -->
<div class="modal fade simastha-modal" id="viewContactInformation" tabindex="-1" aria-labelledby="viewContactInformationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewContactInformationModalLabel"><?= $this->lang->line('contact_information') ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="grid-view-tbl">
                    <div class="table-responsive mobile-table-view">
                        <table class="table  table-bordered">
                            <thead>
                                <tr>
                                    <th><?= $this->lang->line('s_no') ?></th>
                                    <th><?= $this->lang->line('type') ?></th>
                                    <th><?= $this->lang->line('designation') ?></th>
                                    <th><?= $this->lang->line('name') ?></th>
                                    <th><?= $this->lang->line('agency') ?></th>
                                    <th><?= $this->lang->line('email') ?></th>
                                    <th><?= $this->lang->line('mobile') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $cnt = 0;
                                if (isset($UserContactList)) {
                                    foreach ($UserContactList as $projectContactData) {
                                        if (!empty($projectContactData['contact_user_officer_type'])) {
                                            $cnt++; ?>
                                            <tr>
                                                <td data-title="<?= $this->lang->line('s_no') ?>"><?= $cnt; ?></td>
                                                <td data-title="<?= $this->lang->line('type') ?>"><?= $projectContactData['contact_user_officer_type'] ?></td>
                                                <td data-title="<?= $this->lang->line('designation') ?>"><?php echo $projectContactData['contact_user_designation']; ?></td>
                                                <td data-title="<?= $this->lang->line('name') ?>"><?php echo $projectContactData['contact_user_name']; ?></td>
                                                <td data-title="<?= $this->lang->line('agency') ?>"><?php echo $projectContactData['contact_user_agency']; ?></td>
                                                <td data-title="<?= $this->lang->line('email') ?>"><?php echo $projectContactData['contact_user_email']; ?></td>
                                                <td data-title="<?= $this->lang->line('mobile') ?>"><?php echo $projectContactData['contact_user_mobile']; ?></td>
                                            </tr>
                                <?php }
                                    }
                                } else {
                                    echo "<tr><td colspan='7' class='text-center'>No record found!</td><tr>";
                                } ?>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade simastha-modal" id="stakeholderDetails" tabindex="-1" aria-labelledby="stakeholderDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="stakeholderDetailsModalLabel"><?= $this->lang->line('stakeholders') ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="grid-li-view">
                    <?php if (!empty($stackeholder)) {
                        foreach ($stackeholder as $agencData) { ?>
                            <div class="list-item">
                                <div class="sub-card-v">
                                    <!-- <p>Critical Project</p> -->
                                    <h3 class="sub-card-vl"><?= $agencData->agency_name; ?></h3>
                                </div>
                            </div>
                    <?php }
                    } ?>
                    <!-- ./col -->
                </div>
                <!-- ./row -->
            </div>
        </div>
    </div>
</div>

<!-- Reusable Modal -->
<div class="modal simastha-modal fade" id="dynamicModal" tabindex="-1" role="dialog" aria-labelledby="dynamicManpowerModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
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
<!-- </?php $this->load->view('common/dashfoot'); ?> -->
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
<script src="<?= base_url('assets/public/js/TweenMax.min.js') ?>"></script>
<?php $this->load->view('common/departmentProgressJS'); ?>
<script src="<?= base_url('assets/public/js/jquery.min.js') ?>"></script>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet-plugins/3.0.0/layer/vector/KML.js"></script>
<script>
    setTimeout(function() {
        loadInspectionAllotmentAtrData();
    }, 500);



    function loadInspectionAllotmentAtrData() {
        var ProjectId = <?= $project_id ?>;
        $.ajax({
            url: '<?= base_url("ATRDashboard/AllotmentinspectionAtrData") ?>',
            type: 'POST',
            data: {
                project_id: $('#project_id').val()
            },
            success: function(response) {
                // Replace the HTML content
                $('#ispectionAllotmentDataDiv').html(response);
            },
        });

    }
    $(document).ready(function() {
        $('#zoomBtn').on('click', function() {
            $('#zoomSection').toggleClass('fullscreen');
            $('#zoomIcon').toggleClass('fa-expand fa-compress');
        });

        //  Nocs
        $('#nocZoomBtn').on('click', function() {
            $('#nocZoomSection').toggleClass('fullscreen');
            $('#nocZoomIcon').toggleClass('fa-expand fa-compress');
        });
        //  Remarks
        $('#remarksZoomBtn').on('click', function() {
            $('#remarksZoomSection').toggleClass('fullscreen');
            $('#remarksZoomIcon').toggleClass('fa-expand fa-compress');
        });
        //  Project List
        $('#projectListZoomBtn').on('click', function() {
            $('#projectListZoomSection').toggleClass('fullscreen');
            $('#projectListZoomIcon').toggleClass('fa-expand fa-compress');
        });

        $('#kpiZoomBtn').on('click', function() {
            $('#kpiZoomSection').toggleClass('fullscreen');
            $('#kpiZoomIcon').toggleClass('fa-expand fa-compress');
        });

        $('#projectManpowerMachineryZoomBtn').on('click', function() {
            $('#projectManpowerMachineryZoomSection').toggleClass('fullscreen');
            $('#projectManpowerMachineryZoomIcon').toggleClass('fa-expand fa-compress');
        });
        // projectPhysicalProgressFilterGraph();
    });



    document.addEventListener('DOMContentLoaded', function() {
        // 🟢 PHP se array inject karo
        const rawDates = <?= json_encode(array_column($progressData, 'progress_date')); ?>;
        const rawActual = <?= json_encode(array_map(function ($v) {
                                return ($v === null || $v === '' || !is_numeric($v)) ? null : (float)$v;
                            }, array_column($progressData, 'actual_progress'))); ?>;
        const rawExpected = <?= json_encode(array_map(function ($v) {
                                return ($v === null || $v === '' || !is_numeric($v)) ? null : (float)$v;
                            }, array_column($progressData, 'expected_progress'))); ?>;

        // 🟠 Helper: average
        function avg(arr) {
            let valid = arr.filter(v => v !== null && v !== undefined && !isNaN(v));
            return valid.length ? valid.reduce((a, b) => a + b, 0) / valid.length : null;
        }

        // 🔵 Helper: week number
        function getWeekNumber(d) {
            d = new Date(Date.UTC(d.getFullYear(), d.getMonth(), d.getDate()));
            d.setUTCDate(d.getUTCDate() + 4 - (d.getUTCDay() || 7));
            let yearStart = new Date(Date.UTC(d.getUTCFullYear(), 0, 1));
            let weekNo = Math.ceil((((d - yearStart) / 86400000) + 1) / 7);
            return weekNo;
        }

        // 🔵 Grouping logic
        function groupData(mode) {
            let groupedDates = [];
            let groupedActual = [];
            let groupedExpected = [];
            const temp = {};

            rawDates.forEach((dateStr, i) => {
                const d = new Date(dateStr);
                let key = '';

                if (mode === 'weekly') {
                    const week = getWeekNumber(d);
                    key = d.getFullYear() + '-W' + week;
                } else if (mode === 'monthly') {
                    key = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0');
                } else {
                    key = dateStr; // daily
                }

                if (!temp[key]) {
                    temp[key] = {
                        actual: [],
                        expected: []
                    };
                }

                // Last row fix: agar actual 0 ho to null
                if (i === rawDates.length - 1 && (!rawActual[i] || rawActual[i] === 0)) {
                    temp[key].actual.push(null);
                } else {
                    temp[key].actual.push(rawActual[i]);
                }

                temp[key].expected.push(rawExpected[i]);
            });

            for (let k in temp) {
                groupedDates.push(k);
                groupedActual.push(avg(temp[k].actual));
                groupedExpected.push(avg(temp[k].expected));
            }

            return {
                groupedDates,
                groupedActual,
                groupedExpected
            };
        }

        let chart;

        // 🔴 Chart render function
        function renderChart(mode) {
            const {
                groupedDates,
                groupedActual,
                groupedExpected
            } = groupData(mode);

            chart = Highcharts.chart('progressChart', {
                chart: {
                    type: 'line'
                },
                title: {
                    text: "Project Progress (Actual vs Planned) <?= $NumberOfDayDelay; ?> Days Delay"
                },
                xAxis: {
                    categories: groupedDates,
                    title: {
                        text: 'Date'
                    }
                },
                yAxis: {
                    title: {
                        text: 'Progress (%)'
                    },
                    min: 0,
                    max: 100
                },
                tooltip: {
                    valueSuffix: '%',
                    shared: true,
                    crosshairs: true,
                    pointFormat: '{series.name}: <b>{point.y:.2f}%</b><br/>'
                },
                plotOptions: {
                    series: {
                        connectNulls: true, // 🟢 This ensures line doesn't break
                        dataLabels: {
                            enabled: true,
                            formatter: function() {
                                return this.y !== null ? this.y.toFixed(2) + '%' : null;
                            }
                        },
                        marker: {
                            enabled: true,
                            radius: 4
                        }
                    }
                },
                legend: {
                    layout: 'horizontal',
                    align: 'center',
                    verticalAlign: 'bottom'
                },
                series: [{
                        name: 'Actual Progress',
                        data: groupedActual,
                        color: '#dc3545',

                    },
                    {
                        name: 'Planned Progress',
                        data: groupedExpected,
                        color: '#007bff',
                        dashStyle: 'ShortDash'
                    }
                ]
            });
        }

        // 🔵 Default view
        renderChart('daily');

        // 🔁 Dropdown change
        document.getElementById('viewMode').addEventListener('change', function() {
            renderChart(this.value);
        });
    });
</script>
<script>
    var markers = [];
    var zoomin = 10;
    var state_center = {
        lat: 23.1829,
        lng: 75.7682
    };
    var baseUrl = '<?= base_url() ?>';
    var kmlurls = JSON.parse('<?= $projectGeoLocationData ?>');
    $('#kmlCounthere').text(' (' + kmlurls.kmlLocationData.length + ') ')
    myMappip(kmlurls.kmlLocationData);

    function myMappip(kmlArray = []) {
        var maptilerKey = "<?= MAPKEY_MAPTILER ?>";

        if (window.map) {
            window.map.remove();
            window.map = null;
        }

        var container = L.DomUtil.get("googleMappip");
        if (container != null) {
            container._leaflet_id = null;
        }
        // var map = L.map("googleMappip").setView([23.1829, 75.7682], 12);
        window.map = L.map("googleMappip", {
            attributionControl: false,
            center: [23.1829, 75.7682],
            zoom: 12,
            scrollWheelZoom: true,
            dragging: true,
            doubleClickZoom: true,
            boxZoom: true,
            keyboard: true
        });
        L.tileLayer("https://api.maptiler.com/maps/hybrid/{z}/{x}/{y}.jpg?key=" + maptilerKey, {
            tileSize: 256,
            crossOrigin: true
        }).addTo(map);
        var allBounds = L.latLngBounds();
        var overlays = {};
        kmlArray.forEach(function(kmlData, i) {
            var url = baseUrl + 'uploads/location_document/' + kmlData.location_data;
            console.log(url, ' check url here')
            var track = new L.KML(url, {
                async: true
            });
            track.on("loaded", function(e) {
                var kmlName = track.options.name || url.split('/').pop();
                overlays[kmlName] = track;
                map.removeControl(layerControl);
                track.eachLayer(function(layer) {
                    var name = kmlData.project_title;
                    // var popupContent = "<b><a  href='javascript:void(0);' onclick='getprojectListAjax("+kmlData.project_id+")'>" + name + "</a></b>";
                    // layer.bindPopup(popupContent);
                    // layer.bindTooltip(name, {direction: "top"});
                    if (layer.getBounds) {
                        allBounds.extend(layer.getBounds());
                    } else if (layer.getLatLng) {
                        allBounds.extend(layer.getLatLng());
                    }
                });

            });
            window.map.addLayer(track);
        });
        window.layerControl = L.control.layers(null, overlays, {
            collapsed: false
        }).addTo(window.map);
    }

    $(document).on('click', '.landInfoModal', function() {
        $('#page-loader').fadeIn();
        const projectId = $(this).data('projectid');
            const modalTitle = $(this).data('title_label');
            $('#dynamicModalLabel').text(modalTitle);
            $('#dynamicModalContent').html('Loading data...');
            $.ajax({
                url: '<?= base_url("ProjectListingAjax/ajaxGetLaDetails") ?>',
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

    })
</script>