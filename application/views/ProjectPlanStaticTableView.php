<?php

if (isset($login_user_privilege) && !empty($login_user_privilege) && $login_user_privilege->mark_for_review == '1') {
    $mark_for_review = 1;
} else {
    $mark_for_review = 0;
}

if (isset($login_user_privilege) && !empty($login_user_privilege) && $login_user_privilege->verify_project_plan == '1') {
    $verify_project_plan = 1;
} else {
    $verify_project_plan = 0;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Project Plan Pdf</title>
    <link rel="icon" href="<?= base_url('assets/images/favicon.png') ?>" type="image/x-icon" />
    <!-- Bootstrap Css -->
    <link href="<?= base_url('assets/public/css/bootstrap.min.css'); ?>" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="<?= base_url('new_assets/css/new_dashboard_style.css'); ?>" />
    <!-- Icons Css -->
    <link href="<?= base_url('new_assets/css/font-awesome.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('assets/public/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('new_assets/css/all.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/bootstrap-icons.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('assets/public/css/sweetalert2.min.css') ?>" rel="stylesheet" type="text/css" />
    <style>
        body,
        html {
            font-size: 12px;
            margin: 0;
            padding: 0;
        }

        .no-border {
            border-left: none !important;
            border-right: none !important;
        }

        .project-plan-rp-body {
            padding: 10px;
            margin-top: -30px
        }

        .header-report-sec {
            text-align: center;
            margin-bottom: 15px;
            background: #86c1ff70;
            padding: 10px;
        }

        .header-report-sec .project-title {
            font-size: 18px;
            margin: 0 0 5px;
            font-weight: 700;
        }

        .header-report-sec p {
            margin: 2px 0;
            font-size: 15px;
        }

        .project-title__name {
            font-weight: 700;
            color: #002989;
            margin-left: 4px;
        }

        .legend {
            display: flex;
            gap: 20px;
            font-size: 12px;
            align-items: center;
            margin-bottom: 10px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .legend-box {
            width: 12px;
            height: 12px;
            border-radius: 2px;
            display: inline-block;
        }

        .legend-item.delayed {
            color: #ffa3ac;
        }

        .legend-item.delayed .legend-box {
            background: #ffa3ac;
        }

        .legend-item.on-time {
            color: #86c1ff;
        }

        .legend-item.on-time .legend-box {
            background: #86c1ff;
        }

        .legend-item.completed {
            color: #d3ee67;
        }

        .legend-item.completed .legend-box {
            background: #d3ee67;
        }

        .legend-item.not-started {
            color: #c1c1c1;
        }

        .legend-item.not-started .legend-box {
            background: #c1c1c1;
        }

        .filters {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 8px 0 6px;
            flex-wrap: wrap;
        }

        .task-table {
            position: relative;
            overflow-x: auto;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
        }

        .task-table table {
            width: max-content;
            min-width: 100%;
            border-collapse: separate;
            font-size: 12px;
        }

        .task-table th {
            background: #002989;
            color: #f8f8fb;
            font-weight: 700;
        }

        .task-table th,
        .task-table td {
            border: 1px solid #ccc;
            padding: 4px;
            text-align: center;
        }

        .task-th,
        .task__name,
        .activity-task {
            display: block;
            text-align: left;
            width: 250px;
            white-space: pre-line;
        }

        .task-row {
            background: #2ecdf14a;
            color: #000;
            font-weight: 500;
        }

        .activity-row {
            background: #fff;
        }

        .bar-container {
            position: relative;
            height: 18px;
            width: 100%;
            min-width: 50px;
        }

        .bar {
            position: absolute;
            height: 16px;
            border-radius: 4px;
            top: 1px;
            line-height: 16px;
            font-size: 10px;
            text-align: center;
            overflow: hidden;
            width: 100%;
            cursor: help;
        }

        .pp-tooltip {
            position: fixed;
            z-index: 9999;
            background: rgba(0, 0, 0, .92);
            color: #fff;
            padding: 8px 10px;
            border-radius: 6px;
            font-size: 12px;
            line-height: 1.4;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .35);
            pointer-events: none;
            display: none;
        }

        .step small {
            display: inline-block;
            max-width: 100%;
            white-space: normal;
            overflow: hidden;
            text-overflow: ellipsis;
            vertical-align: middle;
        }

        .remark-truncated {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
            line-height: 1.5;
        }

        .step small br {
            display: none;
        }

        @media print {
            .pp-tooltip {
                display: none !important;
            }
        }

        @media print {
            @page {
                size: A3 landscape;
                margin: 6mm;
            }

            .print-btn,
            .navbar,
            .footer,
            .sidebar,
            .filters {
                display: none !important;
            }

            body {
                font-size: 10px;
            }

            .task-table {
                overflow: visible !important;
            }

            .task-table table {
                width: 100% !important;
            }

            .bar-container {
                overflow: visible !important;
            }

            .task-table th,
            .task-table td {
                page-break-inside: avoid;
                padding: 4px 6px;
            }

            .task-table th {
                font-size: 11px;
            }

            .task-table td {
                font-size: 10px;
            }

            .legend-box,
            .task-row,
            .bar-container,
            .header-report-sec,
            .task-table th {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
        }

        .task-table {
            position: relative;
            z-index: 0;
        }

        .bar-container {
            position: relative;
            z-index: 1;
        }

        .bar {
            position: absolute;
            z-index: 1;
        }

        .deps-layer {
            position: absolute;
            top: 0;
            left: 0;
            z-index: 50;
            pointer-events: none;
            overflow: visible;
        }

        .deps-underlay {
            stroke: #fff;
            stroke-width: 6;
            fill: none;
            opacity: .95;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .deps-path {
            stroke: #3b82f6;
            stroke-width: 2.2;
            fill: none;
            opacity: .95;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .deps-path.ss {
            stroke: #22c55e;
        }

        .deps-path.ff {
            stroke: #f59e0b;
        }

        .deps-underlay {
            stroke: #fff;
            stroke-width: 6;
            fill: none;
            opacity: .95;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .deps-path {
            stroke: #000;
            stroke-width: 2.2;
            fill: none;
            opacity: .95;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .deps-path.ss,
        .deps-path.ff {
            stroke: #000;
        }

        .deps-arrow {
            fill: #000;
        }

        .bar {
            background: transparent;
            position: absolute;
        }

        .bar-bg {
            position: absolute;
            inset: 0;
            background-color: var(--bar-color, #86c1ff);
            /* light base */
            opacity: .25;
            border-radius: 4px;
        }

        .bar-fill {
            position: absolute;
            inset: 0 auto 0 0;
            /* grow from left */
            width: 0;
            /* set inline per row */
            background-color: var(--bar-color, #86c1ff);
            /* dark fill */
            opacity: .95;
            border-radius: 4px;
        }

        .bar-label {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 10px;
            text-shadow: 0 1px 1px rgba(0, 0, 0, .25);
            pointer-events: none;
        }

        @media print {

            .bar-bg,
            .bar-fill {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
        }

        .bar {
            position: absolute;
            height: 16px;
            border-radius: 4px;
            top: 1px;
            line-height: 16px;
            font-size: 10px;
            text-align: center;
            overflow: hidden;
            width: 100%;
            cursor: help;
        }

        .bar-fill {
            position: absolute;
            inset: 0 auto 0 0;
            width: 0;
            background: rgba(0, 0, 0, .25);
        }

        .bar-label {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #000;
            mix-blend-mode: normal;
        }

        .dep-cell {
            text-align: center;
            font-weight: 600;
        }

        .dep-cell.dep-yes {
            background: #ff3b30;
            color: #fff;
        }

        @media print {
            .dep-cell.dep-yes {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
        }

        .bar-container {
            position: relative;
            height: 22px;
        }

        .bar-span {
            position: absolute;
            top: 2px;
            height: 16px;
        }

        .bar-container {
            position: relative;
            height: 40px;
        }

        .bar-container .bar {
            position: absolute;
            top: 2px;
            height: 16px;
            border-radius: 4px;
            line-height: 16px;
            font-size: 10px;
            text-align: center;
            overflow: hidden;
            width: 100%;
            cursor: help;
            z-index: 2;
        }


        .bar-container .bar-span {
            position: absolute;
            top: 2px;
            height: 16px;
        }

        .bar {
            position: absolute;
            top: 2px;
            height: 16px;
            border-radius: 4px;
            line-height: 16px;
            font-size: 10px;
            text-align: center;
            overflow: hidden;
            width: 100%;
            cursor: help;
            z-index: 2;
        }

        @media print {

            .bar,
            .exp-line {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
        }

        .task-table td {
            vertical-align: top;
        }

        .bar-container .exp-line {
            position: absolute;
            bottom: 0px;
            height: 16px;
            border-radius: 4px;
        }

        .makeitGreen {
            background-color: #70d270ba !important;
        }

        .makeitYellow {
            background-color: #f8f006 !important;
        }

        .makeitGray {
            background-color: #80808085 !important;
        }

        .sub-task-row {
            background-color: #bdebf85e;
        }

        .completed .circle>i {
            background-color: #4caf50 !important;
        }

        .completed .step__line {
            background-color: #4caf50;
        }

        .pending-progress .circle>i {
            background-color: #ffeb3b !important;
        }

        .rejected .circle>i {
            background-color: #f44336 !important;
        }

        .in-progress .circle>i {
            background-color: #ff9800 !important;
        }

        .pending .circle>i {
            background-color: #9e9e9e !important;
        }
    </style>
    <style>
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            background: #fff;
            position: relative;
            max-height: 600px;
            overflow-y: auto;
        }

        .projectplanTable-columnfixed {
            border-collapse: collapse;
            min-width: 2400px;
        }

        .projectplanTable-columnfixed th,
        .projectplanTable-columnfixed td {
            border: 1px solid #171515;
            padding: 6px 10px;
            /* background: #e5f4fa; */
            white-space: nowrap;
            text-align: left;
            font-size: 14px;
        }

        .projectplanTable-columnfixed thead th {
            position: sticky;
            top: 0;
            /* background: #014288; */
            color: white;
            z-index: 10;
            font-weight: bold;
        }

        .sticky-col.sticky-indicator {
            left: 390px;
            position: sticky;
            text-align: center;
            z-index: 15;
        }

        .sticky-col {
            position: sticky;
            background: #c4e1fa;
            z-index: 12;
        }

        .sticky-1 {
            left: 0;
            min-width: 80px;
        }

        .sticky-2 {
            left: 80px;
            min-width: 300px;
        }
        .activity-task .text-danger {
            font-weight: 600;
            font-size: 15px;
            top: 0;
            color: red !important;
        }
        .sticky-3 {
            left: 380px;
            min-width: 200px;
        }

        .sticky-4 {
            left: 390px;
            min-width: 70px;
        }

        .sticky-5 {
            left: 460px;
            min-width: 70px;
        }

        .sticky-6 {
            left: 530px;
            min-width: 70px;
        }

        .projectplanTable-columnfixed thead .sticky-col {
            z-index: 20;
        }

        .projectplanTable-columnfixed thead .sticky-indicator {
            z-index: 25;
        }

    
       
    </style>

    <style>
                    /* --- PRINT SPECIFIC FIXED CSS --- */
            @media print { 
                @page {
                    size: A3 landscape;
                    margin: 10mm;
                }


                .table-wrapper, 
                .task-table {
                    display: contents !important; /* Container layout hata deta hai taaki table directly print engine se baat kare */
                    overflow: visible !important;
                    max-height: none !important;
                    height: auto !important;
                }

                /* 3. Table Structure Reset */
                table, 
                #taskTable, 
                .projectplanTable-columnfixed {
                    width: 100% !important;
                    min-width: 100% !important;
                    table-layout: auto !important; 
                    border-collapse: collapse !important;
                    margin: 0 !important;
                    padding: 0 !important;
                }

                /* 4. The Magic Fix: Force Header to Repeat */
                thead {
                    display: table-header-group !important;
                }

                /* 5. Sticky Columns Reset: Print mein sticky kaam nahi karta */
                .projectplanTable-columnfixed thead th,
                .projectplanTable-columnfixed thead .sticky-col,
                .sticky-col,
                .sticky-1, .sticky-2, .sticky-3, .sticky-4, .sticky-5, .sticky-6 {
                    position: static !important; /* Static zaroori hai repeat hone ke liye */
                  
                    background-color: #002989 !important; /* Header ka blue color */
                    color: white !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
.projectplanTable-columnfixed tbody tr td {
                color: #000 !important;
            }

               

                /* 9. Cleanup: Hide UI elements */
                .print-btn,
                .navbar,
                .footer,
                .sidebar,
                .filters,
                .pp-tooltip {
                    display: none !important;
                }

                /* 10. Table Cells Alignment */
                .task-table td, 
                .task-table th {
                    word-wrap: break-word;
                    overflow-wrap: break-word;
                    white-space: normal !important; /* Wrap text to prevent overflow */
                    vertical-align: middle;
                }
                  /* Is specific div aur uske saare contents ko hide karne ke liye */
                .progress__of__project__stage {
                    display: none !important;
                }

            }
    </style>
</head>

<body>

    <div class="header-report-sec">
        <h1 class="project-title">
            <span class="project-title__label">Name of the Project :</span>
            <span class="project-title__name"><?= (isset($projectDetails) && !empty($projectDetails)) ? htmlspecialchars($projectDetails->project_title) : '' ?></span>
        </h1>
        <p><span class="project-title__label"><?= (isset($projectDetails) && !empty($projectDetails)) ? htmlspecialchars($projectDetails->project_details) : '' ?></span></p>
        <?php
        $projCostCheck = 0;
        if (!empty($projectDetails->mantri_sanctioned_amount) && $projectDetails->mantri_sanctioned_amount > 0) {
            $projCostCheck = $projectDetails->mantri_sanctioned_amount;
        } elseif (!empty($projectDetails->cs_sanctioned_amount) && $projectDetails->cs_sanctioned_amount > 0) {
            $projCostCheck = $projectDetails->cs_sanctioned_amount;
        } elseif (!empty($projectDetails->proposed_tentative_cost) && $projectDetails->proposed_tentative_cost > 0) {
            $projCostCheck = $projectDetails->proposed_tentative_cost;
        }
        ?>
        <p>
            Duration of Project:
            <span class="project-title__name">
                <?= (!empty($projectDetails->project_start_date) && $projectDetails->project_start_date != '' && $projectDetails->project_start_date != '0000-00-00') ? date('d-m-Y', strtotime($projectDetails->project_start_date)) : '' ?>
                To
                <?= (!empty($projectDetails->project_completion_date) && $projectDetails->project_completion_date != '' && $projectDetails->project_completion_date != '0000-00-00') ? date('d-m-Y', strtotime($projectDetails->project_completion_date)) : '' ?>
            </span>
            | Project cost: <span class="project-title__name"><?= convertToReadableFormatData($projCostCheck) ?></span>
        </p>
        <p>
            Actual Progress: <span class="project-title__name"><?= (!empty($projectDetails->actualProgress) && $projectDetails->actualProgress > 0) ? number_format($projectDetails->actualProgress, 2) . '%' : '0' ?></span>
            | Required Progress: <span class="project-title__name"><?= (!empty($projectDetails->requiredPercentage) && $projectDetails->requiredPercentage > 0) ? number_format($projectDetails->requiredPercentage, 2) . '%' : '0' ?></span>
        </p>
        <?php
        $planApprovalDetails = getProjectPlanApprovalDetails($projectDetails->project_id);
        $accessMenu = userPermissionAllMenue();
        ?>
        <?php if (isset($accessMenu->verify_project_plan) && $accessMenu->verify_project_plan == 1){ ?>
        <?php if ($verify_project_plan == 1) { ?>
            <div class="print-btn btn-toolbar float-right">
                <button class="btn btn-info" id="verifyProjectPlan" data-project_id="<?= $projectDetails->project_id ?>" data-verifiedValue="<?= (getProjectPlanApprovalStatus($projectDetails->project_id) == 1) ? 0 : 1 ?>"><?= (getProjectPlanApprovalStatus($projectDetails->project_id) == 1) ? 'Mark as Not Verified' : 'Verify Project Plan' ?></button>
            </div>
        <?php } ?>
        <?php } ?>

    </div>

    <div class="progress__of__project__stage">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <p class="project-title__name mb-0">Pre Implementation Status </p>
            <?php if (isset($projectDetails) && !empty($projectDetails)) { ?>
                <p class="last__update mr-3">
                    <span class="update_icon"><i class="fas fa-clock"></i> Last Updated: </span>
                    <span class="update__time"><?= date('d M Y, h:i A', strtotime($projectDetails->updated_on)) ?></span>
                </p>
                <p class="last__update mr-3">
                    <span class="update_icon"><i class="fas fa-clock"></i>Updated By: </span>
                    <span class="update__time"><?= getUserNameById($projectDetails->updated_by) ?></span>
                </p>
                <?php if (isset($planApprovalDetails) && !empty($planApprovalDetails)) {
                    if ($planApprovalDetails->project_plan_status == 1) { ?>
                        <p class="last__update mr-3">
                            <span class="update_icon"><i class="fas fa-check " style="color:green;"></i>Project Plan Approved By: </span>
                            <span class="update__time"><?= getUserNameById($planApprovalDetails->verified_by) ?></span>
                        </p>
                    <?php } else if ($planApprovalDetails->project_plan_status == 0) { ?>
                        <p class="last__update mr-3">
                            <span class="update_icon"><i class="fa-solid fa-x " style="color:red;"></i>Project Plan Not Verified: </span>
                            <span class="update__time"><?= getUserNameById($planApprovalDetails->verified_by) ?></span>
                        </p>
                <?php }
                } ?>
            <?php  }; ?>
        </div>
        <div class="stepper-container custom_scrollbar">
            <?php if ($projectDetailsData->division_committee_approval == 1): ?>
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

            <!-- <?= $this->lang->line('mantri_parishad_approval') ?> -->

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



            <!-- <?= $this->lang->line('sfc_efc_psc_approvals') ?> -->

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
    <div>
        <?php
        $dates          = array_column($progressData, 'progress_date');
        $actualProgress = array_map('floatval', array_column($progressData, 'actual_progress'));
        $expectedProgress = array_map('floatval', array_column($progressData, 'expected_progress'));
        ?>
        <select id="viewMode" class="form-control mb-2" style="width:200px;">
            <option value="daily" >Daily</option>
            <option value="weekly" selected>Weekly</option>
            <option value="monthly">Monthly</option>
        </select>
        <div id="progressChart" style="height: 400px; width: 100%;"> </div>
    </div>



    <div class="project-plan-rp-body">
        <p class="project-title__name">Implementation Status </p>
        <div class="legend">
            <div class="legend-item delayed"><span class="legend-box"></span> Delayed</div>
            <div class="legend-item on-time"><span class="legend-box"></span> On-Time</div>
            <div class="legend-item completed"><span class="legend-box"></span> Completed</div>
            <div class="legend-item not-started"><span class="legend-box"></span> Not Started</div>
        </div>


        <div class="filters">
            <label for="viewSelect"><b>Timeline:</b></label>
            <?php
            $view = isset($_GET['view']) ? $_GET['view'] : 'quarter';
            $view = in_array($view, ['week', 'month', 'quarter', 'year']) ? $view : 'quarter';
            ?>
            <select id="viewSelect">
                <option value="week" <?= $view === 'week' ? 'selected' : '' ?>>Week-wise</option>
                <option value="month" <?= $view === 'month' ? 'selected' : '' ?>>Month-wise</option>
                <option value="quarter" <?= $view === 'quarter' ? 'selected' : '' ?>>Quarter-wise</option>
                <option value="year" <?= $view === 'year' ? 'selected' : '' ?>>Year-wise</option>
            </select>
            <button class="btn check-uncheck">
                <label class="btn-check-toggle" id="Uncheck">Brief View<input type="checkbox" class="unchecmapkall" value="1" ></label>
            </button>
        </div>
        

        <?php

        if (!function_exists('pp_clamped_index')) {
            function pp_clamped_index($dateStr, $view, $YEARS, $totalPeriods)
            {
                if (empty($dateStr) || $dateStr === '0000-00-00' || $dateStr === '1970-01-01') return null;
                $ts = strtotime($dateStr);
                if (!$ts) return null;
                $y  = (int)date('Y', $ts);
                $minY = min($YEARS);
                $maxY = max($YEARS);
                if ($y < $minY) return 1;                 
                if ($y > $maxY) return $totalPeriods;     
                return pp_period_index($dateStr, $view, $YEARS);
            }
        }


        if (!function_exists('pp_val')) {
            function pp_val($item, $key, $default = null)
            {
                if (is_array($item))  return array_key_exists($key, $item) ? $item[$key] : $default;
                if (is_object($item)) return (isset($item->$key) ? $item->$key : $default);
                return $default;
            }
        }
        if (!function_exists('pp_to_array')) {
            function pp_to_array($v)
            {
                if (is_array($v))  return $v;
                if (is_object($v)) return array_values(get_object_vars($v));
                return [];
            }
        }
        if (!function_exists('pp_is_timeline')) {
            function pp_is_timeline($v)
            {
                return (is_array($v) || is_object($v)) &&
                    (pp_val($v, 'task_start_date') || pp_val($v, 'task_end_date') ||
                        pp_val($v, 'start_date')      || pp_val($v, 'end_date')      ||
                        pp_val($v, 'name')            || pp_val($v, 'task_name'));
            }
        }
        if (!function_exists('pp_is_assoc')) {
            function pp_is_assoc($arr)
            {
                if (!is_array($arr)) return false;
                return array_keys($arr) !== range(0, count($arr) - 1);
            }
        }

        if (!function_exists('pp_get_timelines')) {
            function pp_get_timelines($node)
            {
                $tl = pp_val($node, 'timelines');
                $stask = pp_val($node, 'subtasks');
                if (!empty($stask)) {
                    $tl['is_sub_task'] = 'yes';
                }
                if (!empty($tl)) {
                    if (pp_is_timeline($tl)) return [$tl];
                    $arr = is_array($tl) ? $tl : (is_object($tl) ? get_object_vars($tl) : []);
                    $out = [];
                    foreach ($arr as $item) {
                        if (pp_is_timeline($item)) $out[] = $item;
                    }
                    return $out;
                }
                return pp_is_timeline($node) ? [$node] : [];
            }
        }
        if (!function_exists('pp_collect_activities')) {
            function pp_collect_activities($node)
            {
                $out = [];
                $al = pp_val($node, 'activityList', []);
                if (!empty($al)) $out = array_merge($out, pp_to_array($al));
                foreach (['delayedChild', 'completedChild', 'ontimeChild', 'notstartedChild'] as $bucket) {
                    $b = pp_val($node, $bucket, []);
                    if (!empty($b)) $out = array_merge($out, pp_to_array($b));
                }
                if (empty($out)) {
                    $ch = pp_val($node, 'children', []);
                    if (!empty($ch)) $out = array_merge($out, pp_to_array($ch));
                }
                return $out;
            }
        }
        if (!function_exists('pp_fmt2')) {
            function pp_fmt2($v, $keepZeros = false)
            {
                $v = (float)$v;
                $s = number_format($v, 2, '.', '');
                return $keepZeros ? $s : rtrim(rtrim($s, '0'), '.');
            }
        }
        if (!function_exists('pp_days_between_num')) {
            function pp_days_between_num($a, $b)
            {
                if (empty($a) || empty($b)) return '';
                $da = strtotime($a);
                $db = strtotime($b);
                if (!$da || !$db) return '';
                return max(1, (int)floor(($db - $da) / 86400) + 1);
            }
        }
        if (!function_exists('pp_has_dep')) {
            function pp_has_dep($idStr, $row, $map)
            {
                $flag = pp_val($row, 'has_dependency', null);
                if ($flag !== null) return (bool)$flag;

                if (isset($map['idStr'][$idStr])) return true;

                foreach (['project_task_id', 'task_id', 'activity_id', 'id'] as $k) {
                    $key = pp_val($row, $k, null);
                    if ($key !== null && isset($map['dbId'][(string)$key])) return true;
                }
                return false;
            }
        }
        if (!function_exists('pp_days_between')) {
            function pp_days_between($a, $b)
            {
                if (empty($a) || empty($b)) return '';
                $da = strtotime($a);
                $db = strtotime($b);
                if (!$da || !$db) return '';
                return max(1, (int)floor(($db - $da) / 86400) + 1) . ' Days';
            }
        }


        if (!function_exists('pp_push_years_from_date')) {
            function pp_push_years_from_date($dateStr, &$minY, &$maxY)
            {
                if (empty($dateStr) || $dateStr === '0000-00-00') return;
                $ts = strtotime($dateStr);
                if (!$ts) return;
                $y = (int)date('Y', $ts);
                if ($minY === null || $y < $minY) $minY = $y;
                if ($maxY === null || $y > $maxY) $maxY = $y;
            }
        }
        if (!function_exists('pp_weeks_in_year')) {
            function pp_weeks_in_year($year)
            {
                $days = (date('L', strtotime("$year-01-01")) ? 366 : 365);
                return (int)ceil($days / 7);
            }
        }


        if (!function_exists('pp_week_of_year_cal')) {
            function pp_week_of_year_cal($ts)
            {
                $doy = (int)date('z', $ts);
                return (int)floor($doy / 7) + 1;
            }
        }
        if (!function_exists('pp_scan_years')) {
            function pp_scan_years($node, &$minY, &$maxY)
            {
                foreach (pp_get_timelines($node) as $tl) {
                    pp_push_years_from_date(pp_val($tl, 'task_start_date', pp_val($tl, 'start_date')), $minY, $maxY);
                    pp_push_years_from_date(pp_val($tl, 'task_end_date',  pp_val($tl, 'end_date')),   $minY, $maxY);
                }
                foreach (pp_collect_activities($node) as $act) {
                    pp_push_years_from_date(pp_val($act, 'activity_start_date', pp_val($act, 'start_date')), $minY, $maxY);
                    pp_push_years_from_date(pp_val($act, 'activity_end_date',  pp_val($act, 'end_date')),   $minY, $maxY);
                }
                $subs = pp_to_array(pp_val($node, 'subtasks', []));
                foreach ($subs as $sub) pp_scan_years($sub, $minY, $maxY);
            }
        }

        $minYear = null;
        $maxYear = null;
        if (!empty($projectDetails->pro_start_date)) pp_push_years_from_date($projectDetails->pro_start_date, $minYear, $maxYear);
        if (!empty($projectDetails->pro_completion_date)) pp_push_years_from_date($projectDetails->pro_completion_date, $minYear, $maxYear);
        foreach (pp_to_array(isset($projectData) ? $projectData : []) as $rootNode) pp_scan_years($rootNode, $minYear, $maxYear);
        if ($minYear === null || $maxYear === null) {
            $minYear = 2024;
            $maxYear = 2028;
        }
        if ($maxYear < $minYear) $maxYear = $minYear;
        $YEARS = range($minYear, $maxYear);


        // if (!function_exists('pp_total_periods')) {
        //   function pp_total_periods($view, $YEARS) {
        //     $n = count($YEARS);
        //     return $view === 'month' ? $n*12 : ($view === 'quarter' ? $n*4 : $n);
        //   }
        // }
        if (!function_exists('pp_total_periods')) {
            function pp_total_periods($view, $YEARS)
            {
                $n = count($YEARS);
                if ($view === 'month')   return $n * 12;
                if ($view === 'quarter') return $n * 4;
                if ($view === 'week') {
                    $sum = 0;
                    foreach ($YEARS as $Y) $sum += pp_weeks_in_year($Y);
                    return $sum;
                }
                return $n; // year
            }
        }



        // if (!function_exists('pp_period_index')) {
        //   function pp_period_index($dateStr, $view, $YEARS) {
        //     if (empty($dateStr) || $dateStr === '0000-00-00') return null;
        //     $ts = strtotime($dateStr); if (!$ts) return null;
        //     $y  = (int)date('Y', $ts); $m = (int)date('n', $ts);
        //     $pos = array_search($y, $YEARS, true);
        //     if ($pos === false) return null;
        //     if ($view === 'month')   return ($pos*12) + $m;
        //     if ($view === 'quarter') return ($pos*4)  + (int)ceil($m/3);
        //     return $pos + 1;
        //   }
        // }
        if (!function_exists('pp_period_index')) {
            function pp_period_index($dateStr, $view, $YEARS)
            {
                if (empty($dateStr) || $dateStr === '0000-00-00') return null;
                $ts = strtotime($dateStr);
                if (!$ts) return null;
                $y  = (int)date('Y', $ts);
                $m  = (int)date('n', $ts);
                $pos = array_search($y, $YEARS, true);
                if ($pos === false) return null;

                if ($view === 'month')   return ($pos * 12) + $m;
                if ($view === 'quarter') return ($pos * 4)  + (int)ceil($m / 3);
                if ($view === 'week') {
                    // weeks before this year in the grid
                    $offset = 0;
                    for ($i = 0; $i < $pos; $i++) $offset += pp_weeks_in_year($YEARS[$i]);
                    $wk = pp_week_of_year_cal($ts);                    // 1..53
                    return $offset + $wk;
                }
                return $pos + 1; // year-wise
            }
        }




        if (!function_exists('pp_render_header')) {
            function pp_render_header($view, $YEARS, $mark_for_review)
            {

        ?>
                <thead>
                    <tr>
                        <th class="sticky-col sticky-1" rowspan="2">ID</th>
                        <th class="sticky-col sticky-2" rowspan="2" style="width:350px;">
                            <div class="task-th">Task/Activity Name</div>
                        </th>
                        <th class="sticky-col sticky-3 " colspan="3">Performance<br>Indicator</th>
                        <th rowspan="2">Wgt<br>(in %)</th>
                        <th class="inDetailed" rowspan="2">Has <br>Dependency</th>
                        <th class="colspanClass" colspan="3">Planned Progress</th>
                        <th class="colspanClass" colspan="3">Actual Progress</th>
                        <th colspan="2">Last 7 Days Progress (%)</th>
                        <th colspan="2">Progress (%)</th>
                        <th colspan="1">Last Updated On</th>
                        <?php foreach ($YEARS as $Y):
                            $colspan = ($view === 'month')
                                ? 12
                                : (($view === 'quarter')
                                    ? 4
                                    : (($view === 'week')
                                        ? pp_weeks_in_year($Y)
                                        : 1));
                        ?>
                            <th colspan="<?= $colspan ?>"><?= $Y ?></th>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <th class="sticky-col sticky-3" colspan="3">Achieved / Target (Unit)</th>

                        <th class="inDetailed">Start Date</th>
                        <th class="inDetailed">End Date</th>
                        <th class="inDetailed">Days Required</th>
                        <th class="inBrief" style="display:none;">End Date<br> (Days Required)</th>

                        <th class="inDetailed">Start Date</th>
                        <th class="inDetailed">End Date</th>
                        <th class="inDetailed">Days Required/Taken</th>
                        <th class="inBrief" style="display:none;">End Date<br>(Days Required)<br>(Delayed By)</th>

                        <th>Actual</th>
                        <th>Expected</th>
                        <th>Actual</th>
                        <th>Expected</th>
                        <th>Last Updated On</th>
                        <?php
                        if ($view === 'month'):
                            $mon = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                            foreach ($YEARS as $_) {
                                foreach ($mon as $m) echo "<th>{$m}</th>";
                            }
                        elseif ($view === 'quarter'):
                            foreach ($YEARS as $_) echo '<th>Q1</th><th>Q2</th><th>Q3</th><th>Q4</th>';
                        elseif ($view === 'week'):
                            foreach ($YEARS as $Y) {
                                $wks = pp_weeks_in_year($Y);
                                for ($w = 1; $w <= $wks; $w++) {
                                    $label = sprintf('W%02d', $w);
                                    echo "<th>{$label}</th>";
                                }
                            }
                        else:
                            foreach ($YEARS as $_) echo '<th>Year</th>';
                        endif; ?>
                    </tr>
                </thead>
            <?php }
        }

        if (!function_exists('pp_print_task_row')) {
            function pp_print_task_row($timeline, $idStr, $view, $YEARS, $totalPeriods, $depMap, $mark_for_review)
            {
            // echo "<pre>";
            // print_r($timeline);


                $delayStart = 0;
                $weightage = 0;
                $weightage  =  pp_val($timeline, 'weightage', pp_val($timeline, 'weightage'));
                $task_id    = pp_val($timeline, 'task_id', pp_val($timeline, 'project_task_id', pp_val($timeline, 'id')));
                $task_start = pp_val($timeline, 'task_start_date', pp_val($timeline, 'start_date'));
                $task_end   = pp_val($timeline, 'task_end_date',  pp_val($timeline, 'end_date'));
                $lastModified   = pp_val($timeline, 'lastModified',  pp_val($timeline, 'lastModified'));
                $task_name  = pp_val($timeline, 'name', pp_val($timeline, 'task_name', ''));
               

                $task_color = pp_val($timeline, 'color', '#86c1ff');
                $project_task_parent_id = pp_val($timeline, 'project_task_parent_id',  pp_val($timeline, 'project_task_parent_id'));

                // Actual start & expected/completed date (from your previous logic)
                $task_actual_start = getActualStartDateofTaskAndActivity($task_id, 'TASK');
                $provided_expected = pp_val($timeline, 'expected_end_date', pp_val($timeline, 'expectedEndDateData', ''));
                $completed_on      = pp_val($timeline, 'task_completed_on', pp_val($timeline, 'completed_on', ''));

                $unit     = pp_val($timeline, 'task_unit_of_measurement', '');
                $isMarkedForReview     = pp_val($timeline, 'is_for_review', '');
                $is_important     = pp_val($timeline, 'is_important', '');
                $target   = pp_val($timeline, 'task_target', '');
                $achieved = pp_val($timeline, 'achieved', '');

                $task_act_raw = (float)pp_val($timeline, 'actualProgress', 0);
                $task_req_raw = (float)pp_val($timeline, 'requiredPercentage', 0);
                $task_act_txt = pp_fmt2($task_act_raw);
                $task_req_txt = pp_fmt2($task_req_raw);

                $hasDep = pp_has_dep($idStr, $timeline, $depMap) ? 'Yes' : 'No';

                if ($task_start && $task_start != '1970-01-01' && $task_end && $task_end != '1970-01-01') {
                    $days = pp_days_between_num($task_start, $task_end);
                } else {
                    $days = '';
                }

                if ($task_act_raw >= 100 && $completed_on && $completed_on != '1970-01-01') {
                    $task_expected_end = $completed_on;
                } elseif ($provided_expected && $provided_expected != '1970-01-01') {
                    $task_expected_end = $provided_expected;
                } else {
                    if (($task_req_raw <= 0) && $task_start && $task_end && date($task_start) < date('Y-m-d')) {
                        $today   = date('Y-m-d');
                        $total   = pp_days_between_num($task_start, $task_end);
                        $toNow   = pp_days_between_num($task_start, $today);
                        $perDay  = ($total ? (100 / $total) : 0);
                        $task_req_raw = ($perDay ? min(100, max(0, round($perDay * $toNow, 2))) : 0);
                        $task_req_txt = pp_fmt2($task_req_raw);
                    }
                    $delayPct  = max(0, $task_req_raw - $task_act_raw);
                    $totalDays = ($task_start && $task_end) ? pp_days_between_num($task_start, $task_end) : 0;
                    $perDay    = ($totalDays ? (100 / $totalDays) : 0);
                    $delayDays = ($perDay > 0) ? (int)ceil($delayPct / $perDay) : 0;
                    if ($task_end && $task_end != '1970-01-01') {
                        $t = @strtotime($task_end);
                        $task_expected_end = $t ? date('Y-m-d', strtotime("+$delayDays days", $t)) : '';
                    } else {
                        $task_expected_end = '';
                    }
                }

                if (
                    $task_actual_start && $task_actual_start != '1970-01-01'
                    && $task_expected_end && $task_expected_end != '1970-01-01'
                ) {
                    $task_exp_days = pp_days_between_num($task_actual_start, $task_expected_end);
                } else {
                    $task_exp_days = '';
                }

                $pStartIdx = pp_clamped_index($task_start,        $view, $YEARS, $totalPeriods);
                $pEndIdx   = pp_clamped_index($task_end,          $view, $YEARS, $totalPeriods);
                $eStartIdx = pp_clamped_index($task_actual_start, $view, $YEARS, $totalPeriods);
                $eEndIdx   = pp_clamped_index($task_expected_end, $view, $YEARS, $totalPeriods);

                $starts = array_values(array_filter([$pStartIdx, $eStartIdx], fn($v) => $v !== null));
                $ends   = array_values(array_filter([$pEndIdx,  $eEndIdx], fn($v) => $v !== null));
                $uStart = !empty($starts) ? min($starts) : null;
                $uEnd   = !empty($ends)   ? max($ends)   : null;
                $uCover = ($uStart !== null && $uEnd !== null && $uEnd >= $uStart) ? ($uEnd - $uStart + 1) : 0;


               

                $plannedLeft  = ($uCover && $pStartIdx !== null && $pEndIdx !== null) ? round((($pStartIdx - $uStart) / $uCover) * 100, 4) : null;
                $plannedWidth = ($uCover && $pStartIdx !== null && $pEndIdx !== null) ? round((($pEndIdx - $pStartIdx + 1) / $uCover) * 100, 4) : null;

                $expLeft      = ($uCover && $eStartIdx !== null && $eEndIdx !== null) ? round((($eStartIdx - $uStart) / $uCover) * 100, 4) : null;
                $expWidth     = ($uCover && $eStartIdx !== null && $eEndIdx !== null) ? round((($eEndIdx - $eStartIdx + 1) / $uCover) * 100, 4) : null;
            ?>
                <tr class="<?= ($project_task_parent_id == 0) ? 'task-row' : 'sub-task-row' ?> ">
                    <td class="sticky-col sticky-1"><?= htmlspecialchars($idStr) ?> <br><input type="checkbox" <?= ($mark_for_review == 0) ? 'disabled' : '' ?> id="markForReview" <?= ($isMarkedForReview == 1) ? 'checked' : '' ?> name="markForReview" data-taskName="task" value="<?= $task_id; ?>"></td>

                    <td class="sticky-col sticky-2" aa="<?= htmlspecialchars($task_id) ?>"><span class="task__name"><?= htmlspecialchars($task_name) ?> 
                        <br><input type="checkbox" <?=($is_important==1)?'checked':''?> <?= ($mark_for_review == 0) ? 'disabled' : '' ?> id="markasImportant" name="markasImportant" data-taskname="Task" value="<?= $task_id; ?>" title="Mark as Important Task"> 
                        </span>
                    </td>
                    <?php
                        // Check if both variables are set and not empty
                        if (!empty($task_act_txt) && !empty($target)) {
                            
                            // Sanitize: Agar koi string ya special character (% ya comma) ho toh use hata dein
                            // aur clean numeric value nikalen
                            $clean_act = preg_replace('/[^0-9.]/', '', $task_act_txt);
                            $clean_target = preg_replace('/[^0-9.]/', '', $target);

                            // Explicit typecasting to float to ensure mathematical accuracy
                            $num_act = (!empty($clean_act)) ? (float)$clean_act : 0;
                            $num_target = (!empty($clean_target)) ? (float)$clean_target : 0;

                            // Ab calculation bina kisi PHP warning ke smoothly chalega
                            $taskAchived = ($num_act * $num_target) / 100;

                        } else {
                            // Optional: Set a default value if criteria aren't met
                            $taskAchived = 0;
                        }
                        ?>
                    <td class="sticky-col sticky-3 " colspan="3">
                     <?= htmlspecialchars(($taskAchived > 0) ? number_format($taskAchived, 2) . ' /' : '') ?> <?= htmlspecialchars(($target !== '' && $target !== null && $target > 0) ? $target : '') ?> <?= htmlspecialchars(($unit   !== '' && $unit   !== null) ? '('.$unit.')' : '') ?></td>
                   
                   </td>
                 
                    <td><?= ($weightage != '') ? $weightage . '%' : '' ?></td>
                    <td class="inDetailed dep-cell<?= ($hasDep == 'Yes' && taskDependsOn($task_id) != '') ? ' dep-yes' : '' ?>"><?= ($hasDep == 'Yes') ? taskDependsOn($task_id) : '' ?>

                    </td>

                    <?php if ($task_actual_start && $task_actual_start != '1970-01-01' && $task_actual_start > $task_start && $task_start && $task_start != '1970-01-01') {
                        $delayStart = 1;
                    } else {
                        $delayStart = 0;
                    } ?>

                    <td  class="inDetailed"><?= $task_start ? date('d-m-Y', strtotime($task_start)) : '' ?></td>
                    <td  class="inDetailed"><?= $task_end   ? date('d-m-Y', strtotime($task_end))   : '' ?></td>
                    <td  class="inDetailed"><?= $days !== '' ? $days : '' ?></td>
                    <td  class="inBrief" style="display:none;"><?= $task_end   ? date('d-m-Y', strtotime($task_end))   : '' ?><br><?= $days !== '' ?'('. $days.')' : '' ?></td>

                    <td class=" inDetailed <?= ($delayStart == 1) ? 'dep-cell dep-yes' : '' ?>"><?= ($task_actual_start && $task_actual_start != '1970-01-01') ? date('d-m-Y', strtotime($task_actual_start)) : '' ?></td>
                    <td class=" inDetailed <?= ($task_act_txt == 100) ? 'makeitGreen' : '' ?>"><?= ($task_expected_end && $task_expected_end != '1970-01-01') ? date('d-m-Y', strtotime($task_expected_end)) : '' ?></td>

                    <td class=" inDetailed <?= ($task_exp_days != '' && $days != ''  && $task_exp_days > $days) ? 'dep-cell dep-yes' : '' ?> <?= ($task_exp_days != '' && $days != '' &&  $days >= $task_exp_days) ? 'makeitGreen' : '' ?> "><?= $task_exp_days !== '' ? $task_exp_days : '' ?> <?= ($task_exp_days != '' && $days != ''  && $task_exp_days > $days) ? '(' . $task_exp_days - $days . ')' : '' ?></td>

                    <td style="display:none;" class=" inBrief "><span style="<?=($task_exp_days != '' && $days != '' && ($task_exp_days - $days) > 0)?'color: #ff3b30;font-weight: bold;':''?>"><?= ($task_expected_end && $task_expected_end != '1970-01-01') ? date('d-m-Y', strtotime($task_expected_end)) : '' ?><br> <?= ($task_exp_days != '' && $days != ''  && $task_exp_days > $days) ? '(' . $task_exp_days - $days . ')' : '' ?></span></td>

                    <?php
                    $task7daysbefore = getTask7DaysBeforeData($task_id);

                    $oldProgress  = isset($task7daysbefore->task_physical_progress)
                        ? (float)$task7daysbefore->task_physical_progress
                        : 0;

                    $oldRequired  = isset($task7daysbefore->task_requiredPhysicalPercentage)
                        ? (float)$task7daysbefore->task_requiredPhysicalPercentage
                        : 0;

                    $progressDiff = (float)$task_act_txt - $oldProgress;
                    $requiredDiff = (float)$task_req_txt - $oldRequired;

                    $progress7daysbeforeStyle = getProgressDiffClass($progressDiff, $requiredDiff);


                    ?>


                    <td class=" <?= $progress7daysbeforeStyle ?>"><span class="progress-per"><?= number_format($progressDiff, 2) ?>% </span></td>
                    <td class="<?= ($requiredDiff < 0) ? 'makeitYellow' : '' ?>"><span class="progress-per"><?= number_format($requiredDiff, 2) ?>%</span></td>

                    <!-- Physical Progress -->

                    <td class=" <?= ($task_act_txt == 0 && $task_req_txt == 0) ? 'makeitGray' : '' ?> <?= ($task_act_txt >  $task_req_txt) ? 'makeitGreen' : '' ?> <?= ($task_req_txt > $task_act_txt) ? 'dep-cell dep-yes' : '' ?>"><span class="progress-per"><?= $task_act_txt ?>% </span></td>
                    <td><span class="progress-per"><?= $task_req_txt ?>%</span></td>

                    <?php $lastUdatedDate = showCreatedOrUpdatedDate(0000 - 00 - 00, $lastModified, 'd-m-Y'); ?>
                    <td><span class="progress-per"><?= $lastUdatedDate ?></span></td>




                    <?php for ($i = 1; $i <= $totalPeriods; $i++): ?>
                        <?php if ($uCover > 0 && $i == $uStart): ?>
                            <td colspan="<?= $uCover ?>" class="no-border taskq<?= $i ?>">
                                <div class="bar-container">
                                    <?php if ($expLeft !== null && $expWidth !== null && $expWidth > 0): ?>
                                        <?php if ($expWidth > 0): ?>
                                            <div class="exp-line mt-4" style="left:<?= $expLeft ?>%; width:<?= $expWidth ?>%; background-color:<?= htmlspecialchars($task_color) ?>;">
                                                <div class="bar"
                                                    id="bar-<?= htmlspecialchars(preg_replace('/[^A-Za-z0-9_.-]/', '_', $idStr)) ?>"
                                                    data-task-id="<?= htmlspecialchars($idStr) ?>"
                                                    style="background-color:<?= htmlspecialchars($task_color) ?>;"
                                                    data-type="<?= 'Actual Progress'; ?>"
                                                    data-name="<?= htmlspecialchars($task_name) ?>"
                                                    data-actual="<?= $task_act_txt ?>"
                                                    data-required="<?= $task_req_txt ?>"
                                                    data-end="<?php
                                                                $tipEnd = (!empty($task_expected_end) && $task_expected_end !== '1970-01-01') ? $task_expected_end : $task_end;
                                                                echo $tipEnd ? date('M d, Y', strtotime($tipEnd)) : '';
                                                                ?>">
                                                    <div class="bar-fill" style="width:<?= max(0, min(100, $task_act_raw)) ?>%;"> </div>
                                                    <div class="bar-label"><?= $task_act_txt ?></div>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endif; ?>


                                    <?php if ($plannedLeft !== null && $plannedWidth !== null && $plannedWidth > 0): ?>
                                        <div class="bar-span" style="left:<?= $plannedLeft ?>%; width:<?= $plannedWidth ?>%;">
                                            <div class="bar"
                                                id="bar-<?= htmlspecialchars(preg_replace('/[^A-Za-z0-9_.-]/', '_', $idStr)) ?>"
                                                data-task-id="<?= htmlspecialchars($idStr) ?>"
                                                style="background-color:<?= htmlspecialchars($task_color) ?>;"
                                                data-type="<?= 'Planned Progress'; ?>"
                                                data-name="<?= htmlspecialchars($task_name) ?>"
                                                data-actual="<?= $task_act_txt ?>"
                                                data-required="<?= $task_req_txt ?>"
                                                data-end="<?php
                                                            $tipEnd = (!empty($task_expected_end) && $task_expected_end !== '1970-01-01') ? $task_expected_end : $task_end;
                                                            echo $tipEnd ? date('M d, Y', strtotime($tipEnd)) : '';
                                                            ?>">
                                                <div class="bar-fill" style="width:<?= max(0, min(100, $task_req_txt)) ?>%;"> </div>
                                                <div class="bar-label"><?= number_format($task_req_txt, 2) ?>%</div>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                </div>
                            </td>
                            <?php $i = $uEnd; ?>
                        <?php else: ?>
                            <td class="no-border taskq<?= $i ?>"></td>
                        <?php endif; ?>
                    <?php endfor; ?>
                </tr>
            <?php
            }
        }



        function achieved_from_progress($progressPercent, $target, $decimals = 2)
        {
            $p = floatval(str_replace('%', '', (string)$progressPercent));
            $p = max(0, min(100, $p));
            $achieved = ($p / 100.0) * floatval($target);
            return round($achieved, $decimals);
        }

        if (!function_exists('pp_print_activity_row')) {
            function pp_print_activity_row($act, $idStr, $view, $YEARS, $totalPeriods, $depMap, $mark_for_review)
            {

                $delayStart = 0;
                $a_id    = pp_val($act, 'project_task_activity_id', pp_val($act, 'project_task_activity_id'));
                $a_is_critical    = pp_val($act, 'activity_critical', pp_val($act, 'activity_critical'));
                $gallery['imageVideos'] = get_project_activity_imageVideo($a_id);
                $a_start = pp_val($act, 'activity_start_date', pp_val($act, 'start_date'));
                $a_end   = pp_val($act, 'activity_end_date',  pp_val($act, 'end_date'));

                $a_actual_start = getActualStartDateofTaskAndActivity($a_id, 'ACTIVITY');
                $completed_on   = pp_val($act, 'activity_completed_on', '');   // when 100%

                $a_name  = pp_val($act, 'activity_title', pp_val($act, 'name', ''));
                $a_color = pp_val($act, 'color', '#c1c1c1');

                $unit   = pp_val($act, 'unit_of_measurement', '');
                $target = pp_val($act, 'target_value', '');
                $isMarkedForReview = pp_val($act, 'is_for_review', '');

                $a_act_raw = (float)pp_val($act, 'activity_progress', pp_val($act, 'actualProgress', 0));
                $a_req_raw = (float)pp_val($act, 'requiredPercentage', 0);
                $a_act_txt = pp_fmt2($a_act_raw);
                $a_req_txt = pp_fmt2($a_req_raw);

                $achieved = achieved_from_progress($a_act_raw, $target, 2);
                $hasDep   = pp_has_dep($idStr, $act, $depMap) ? 'Yes' : 'No';

                $days = ($a_start && $a_start != '1970-01-01' && $a_end && $a_end != '1970-01-01')
                    ? pp_days_between_num($a_start, $a_end) : '';

                $provided_expected = pp_val($act, 'expected_end_date', pp_val($act, 'expectedEndDateData', ''));
                if ($a_act_raw >= 100 && $completed_on && $completed_on != '1970-01-01') {
                    $expected_end_date = $completed_on;
                } elseif ($provided_expected && $provided_expected != '1970-01-01') {
                    $expected_end_date = $provided_expected;
                } else {
                    if ($a_req_raw <= 0 && $a_start && $a_end) {
                        $today   = date('Y-m-d');
                        $total   = pp_days_between_num($a_start, $a_end);
                        $toNow   = pp_days_between_num($a_start, $today);
                        $perDay  = ($total ? (100 / $total) : 0);
                        $a_req_raw = ($perDay ? min(100, max(0, round($perDay * $toNow, 2))) : 0);
                        $a_req_txt = pp_fmt2($a_req_raw);
                    }
                    $delayPct  = max(0, $a_req_raw - $a_act_raw);
                    $totalDays = ($a_start && $a_end) ? pp_days_between_num($a_start, $a_end) : 0;
                    $perDay    = ($totalDays ? (100 / $totalDays) : 0);
                    $delayDays = ($perDay > 0) ? (int)ceil($delayPct / $perDay) : 0;

                    if ($a_end && $a_end != '1970-01-01') {
                        $t = @strtotime($a_end);
                        $expected_end_date = $t ? date('Y-m-d', strtotime("+$delayDays days", $t)) : '';
                    } else {
                        $expected_end_date = '';
                    }
                }

                $exp_days = ($a_actual_start && $a_actual_start != '1970-01-01'
                    && $expected_end_date && $expected_end_date != '1970-01-01')
                    ? pp_days_between_num($a_actual_start, $expected_end_date) : '';

                $pStartIdx = pp_clamped_index($a_start,           $view, $YEARS, $totalPeriods);
                $pEndIdx   = pp_clamped_index($a_end,             $view, $YEARS, $totalPeriods);
                $eStartIdx = pp_clamped_index($a_actual_start,    $view, $YEARS, $totalPeriods);
                $eEndIdx   = pp_clamped_index($expected_end_date, $view, $YEARS, $totalPeriods);

                $starts = array_values(array_filter([$pStartIdx, $eStartIdx], fn($v) => $v !== null));
                $ends   = array_values(array_filter([$pEndIdx,  $eEndIdx], fn($v) => $v !== null));
                $uStart = !empty($starts) ? min($starts) : null;
                $uEnd   = !empty($ends)   ? max($ends)   : null;
                $uCover = ($uStart !== null && $uEnd !== null && $uEnd >= $uStart) ? ($uEnd - $uStart + 1) : 0;

                $plannedLeft  = ($uCover && $pStartIdx !== null && $pEndIdx !== null) ? round((($pStartIdx - $uStart) / $uCover) * 100, 4) : null;
                $plannedWidth = ($uCover && $pStartIdx !== null && $pEndIdx !== null) ? round((($pEndIdx - $pStartIdx + 1) / $uCover) * 100, 4) : null;

                $expLeft      = ($uCover && $eStartIdx !== null && $eEndIdx !== null) ? round((($eStartIdx - $uStart) / $uCover) * 100, 4) : null;
                $expWidth     = ($uCover && $eStartIdx !== null && $eEndIdx !== null) ? round((($eEndIdx - $eStartIdx + 1) / $uCover) * 100, 4) : null;
            ?>
                <tr class="activity-row <?= getActivityRemarkCount($a_id) ?>">
                    <td class="sticky-col sticky-1"><?= htmlspecialchars($idStr) ?> <br><input type="checkbox" <?= ($mark_for_review == 0) ? 'disabled' : '' ?> <?= ($isMarkedForReview == 1) ? 'checked' : '' ?> id="markForReview" name="markForReview" data-taskName="activity" value="<?= $a_id; ?>"></td>

                    <td class="sticky-col sticky-2">
                        <div class="activity-task"><?php
                                                    $countRow = getActivityRemarkCount($a_id);
                                                    $remarkIconView = '';
                                                    if ($countRow > 0) {
                                                        $remarkIconView = '<i title="View Remarks" data-type="project" data-id="' . $a_id . '" class="fas fa-comment openRemarksModelBtn" style="cursor: pointer;color: rgb(0, 92, 175);"></i>';
                                                    }

                                                    ?>
                            <?= ($a_is_critical == 'yes') ? '<sup class="text-danger">*</sup>' : '' ?> <?= htmlspecialchars($a_name) ?> <br><?= $remarkIconView ?>
                            <?php if (!empty($gallery['imageVideos']) && count($gallery['imageVideos']) > 0) { ?>
                                <a href="#" class="viewPhotosBtn" data-activityid="<?= $a_id; ?>" data-title_label='Project Photo & Video'><i class="fa fa-camera" aria-hidden="true"></i> <?= count($gallery['imageVideos']) ?></a>
                            <?php } ?>
                        </div>
                    </td>

                    <td class="sticky-col sticky-3 " colspan="3">
                        <?= htmlspecialchars(($achieved > 0) ? number_format($achieved, 2) . ' /' : '') ?> <?= htmlspecialchars(($target !== '' && $target !== null && $target > 0) ? $target : '') ?> <?= htmlspecialchars(($unit   !== '' && $unit   !== null) ? '('.$unit.')' : '') ?></td>
                    <!-- <td class="sticky-col sticky-4"><= htmlspecialchars(($target !== '' && $target !== null) ? $target : '') ?></td>
                    <td class="sticky-col sticky-5">?= htmlspecialchars(($achieved > 0) ? $achieved : '') ?></td> -->
                    <td> <?= ($act->weightage !='' && $act->weightage!=NULL && $act->weightage > 0)?$act->weightage.'%':''?></td>

                    <td class="inDetailed"><?= ($hasDep == 'Yes') ? $hasDep : '' ?></td>

                    <?php if ($a_actual_start && $a_actual_start != '1970-01-01' && $a_actual_start > $a_start && $a_start && $a_start != '1970-01-01') {
                        $delayStart = 1;
                    } else {
                        $delayStart = 0;
                    } ?>

                    <td class="inDetailed" ><?= $a_start ? date('d-m-Y', strtotime($a_start)) : '' ?> </td>
                    <td class="inDetailed"><?= $a_end   ? date('d-m-Y', strtotime($a_end))   : '' ?> </td>
                    <td class="inDetailed"><?= $days !== '' ? $days : '' ?></td>
                    <td class="inBrief" style="display:none;"> <?= $a_end   ? date('d-m-Y', strtotime($a_end))   : '' ?><br> <?= $days !== '' ? '('.$days.')' : '' ?></td>

                    <td class=" inDetailed <?= ($delayStart == 1) ? 'dep-cell dep-yes' : '' ?>"><?= ($a_actual_start && $a_actual_start != '1970-01-01') ? date('d-m-Y', strtotime($a_actual_start)) : '' ?></td>
                    <td class=" inDetailed <?= ($a_act_txt == 100) ? 'makeitGreen' : '' ?>"><?= ($expected_end_date && $expected_end_date != '1970-01-01') ? date('d-m-Y', strtotime($expected_end_date)) : '' ?></td>

                    <?php if ($a_actual_start != '' && $a_actual_start != '1970-01-01' && $a_actual_start < $a_start && $a_start != '' && $a_start != '1970-01-01' &&  $a_end != '' && $a_end != '1970-01-01' && $a_end > $expected_end_date && $expected_end_date != '' && $expected_end_date != '1970-01-01' && $exp_days > $days) {
                        $yellowClass = 1;
                    } else {
                        $yellowClass = 0;
                    } ?>

                    <td class="inDetailed <?= ($yellowClass == 0 && $exp_days != '' && $days != '' && $exp_days > $days) ? 'dep-cell dep-yes' : '' ?> <?= ($yellowClass == 0 && $exp_days != '' && $days != '' && $days >= $exp_days) ? 'makeitGreen' : '' ?> <?= ($yellowClass == 1) ? 'makeitYellow' : '' ?>">
                        <?= $exp_days !== '' ? $exp_days : '' ?> <?= ($exp_days != '' && $days != '' && $exp_days > $days) ? '(' . $exp_days - $days . ')' : '' ?>
                    </td>

                    <td class="inBrief" style="display:none;">
                        <span style="<?=($exp_days != '' && $days != '' && ($exp_days - $days) > 0)?'color: #ff3b30;font-weight: bold;':''?>">
                        <?= ($expected_end_date && $expected_end_date != '1970-01-01') ? date('d-m-Y', strtotime($expected_end_date)) : '' ?><br>
                        <?= $exp_days !== '' ? '('.$exp_days.')' : '' ?> <br><?= ($exp_days != '' && $days != '' && $exp_days > $days) ? '(' . $exp_days - $days . ')' : '' ?>
                        </span>
                    </td>


                    <?php
                    $Activity7daysbefore = getActivity7DaysBeforeData($a_id);


                    $oldProgress  = isset($Activity7daysbefore->activity_physical_progress)
                        ? (float)$Activity7daysbefore->activity_physical_progress
                        : 0;

                    $oldRequired  = isset($Activity7daysbefore->activity_requiredPhysicalPercentage)
                        ? (float)$Activity7daysbefore->activity_requiredPhysicalPercentage
                        : 0;

                    $progressDiff = (float)$a_act_txt - $oldProgress;
                    $requiredDiff = (float)$a_req_txt - $oldRequired;

                    $progress7daysbeforeStyle = getProgressDiffClass($progressDiff, $requiredDiff);


                    ?>

                    <td class="<?= $progress7daysbeforeStyle ?>" data-activity="<?= 'actual=' . $a_act_txt . ', required=' . $a_req_txt . 'actual7days=' . $oldProgress . ', required7days=' . $oldRequired . '' ?>"><span class="progress-per"><?= $progressDiff ?>% </span>


                    </td>
                    <td class="<?= ($requiredDiff < 0) ? 'makeitYellow' : '' ?>"><span class="progress-per "><?= number_format($requiredDiff,2) ?> %</span></td>

                    <!-- Physical Progress -->

                    <td class="<?= ($a_act_txt == 0 && $a_req_txt == 0) ? 'makeitGray' : '' ?>  <?= ($a_act_txt >=  $a_req_txt && $a_req_txt != 0) ? 'makeitGreen' : '' ?> <?= ($a_req_txt > $a_act_txt) ? 'dep-cell dep-yes' : '' ?>"><span class="progress-per"><?= $a_act_txt ?>%</span></td>
                    <td><span class="progress-per"><?= $a_req_txt ?>%</span></td>

                    <?php $lastUdatedDate = showCreatedOrUpdatedDate($act->created_on, $act->updated_on, 'd-m-Y'); ?>
                    <td><span class="progress-per"><?= $lastUdatedDate ?></span></td>

                    <?php for ($i = 1; $i <= $totalPeriods; $i++): ?>
                        <?php if ($uCover > 0 && $i == $uStart): ?>
                            <td colspan="<?= $uCover ?>" class="no-border taskq<?= $i ?>">
                                <div class="bar-container">
                                    <?php if ($plannedWidth > 0): ?>

                                        <div class="bar-span" style="left:<?= $plannedLeft ?>%; width:<?= $plannedWidth ?>%;">
                                            <div class="bar"
                                                id="bar-<?= htmlspecialchars(preg_replace('/[^A-Za-z0-9_.-]/', '_', $idStr)) ?>"
                                                data-task-id="<?= htmlspecialchars($idStr) ?>"
                                                style="background-color:<?= htmlspecialchars($a_color) ?>;"
                                                data-type="<?= 'Planned Progress'; ?>"
                                                data-name="<?= htmlspecialchars($a_name) ?>"
                                                data-actual="<?= $a_act_txt ?>"
                                                data-required="<?= $a_req_txt ?>"
                                                data-end="<?= ($expected_end_date && $expected_end_date != '1970-01-01') ? date('M d, Y', strtotime($expected_end_date)) : '' ?>">
                                                <div class="bar-fill" style="width:<?= max(0, min(100, $a_req_raw)) ?>%;"></div>
                                                <div class="bar-label"><?= number_format($a_req_raw, 2) ?></div>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <?php if ($expWidth > 0): ?>

                                        <div class="exp-line mt-4" style="left:<?= $expLeft ?>%; width:<?= $expWidth ?>%; background-color:<?= htmlspecialchars($a_color) ?>;">
                                            <div class="bar"
                                                id="bar-<?= htmlspecialchars(preg_replace('/[^A-Za-z0-9_.-]/', '_', $idStr)) ?>"
                                                data-task-id="<?= htmlspecialchars($idStr) ?>"
                                                style="background-color:<?= htmlspecialchars($a_color) ?>;"
                                                data-type="<?= 'Actual Progress'; ?>"
                                                data-name="<?= htmlspecialchars($a_name) ?>"
                                                data-actual="<?= $a_act_txt ?>"
                                                data-required="<?= $a_req_txt ?>"
                                                data-end="<?= ($expected_end_date && $expected_end_date != '1970-01-01') ? date('M d, Y', strtotime($expected_end_date)) : '' ?>">
                                                <div class="bar-fill" style="width:<?= max(0, min(100, $a_act_raw)) ?>%;"></div>
                                                <div class="bar-label"><?= number_format($a_act_txt, 2) ?></div>
                                            </div>
                                        </div>
                                </div>
                            <?php endif; ?>
    </div>
    </td>
    <?php $i = $uEnd; ?>
<?php else: ?>
    <td class="no-border taskq<?= $i ?>"></td>
<?php endif; ?>
<?php endfor; ?>
</tr>
<?php
            }
        }


        $depMap = ['idStr' => [], 'dbId' => []];
        if (!isset($dependencies)) {
            $dependencies = [];
        }

        if (!empty($dependencies)) {
            foreach ((array)$dependencies as $d) {

                $from   = isset($d['from'])         ? (string)$d['from']         : (isset($d->from)         ? (string)$d->from         : '');
                $to     = isset($d['to'])           ? (string)$d['to']           : (isset($d->to)           ? (string)$d->to           : '');
                $fromDb = isset($d['from_db_id'])   ? (string)$d['from_db_id']   : (isset($d->from_db_id)   ? (string)$d->from_db_id   : '');
                $toDb   = isset($d['to_db_id'])     ? (string)$d['to_db_id']     : (isset($d->to_db_id)     ? (string)$d->to_db_id     : '');

                if ($from !== '') $depMap['idStr'][$from] = true;
                if ($to   !== '') $depMap['idStr'][$to]   = true;
                if ($fromDb !== '') $depMap['dbId'][$fromDb] = true;
                if ($toDb   !== '') $depMap['dbId'][$toDb]   = true;
            }
        }


        if (!function_exists('pp_render_node')) {
            function pp_render_node($node, $path, $view, $YEARS, $totalPeriods, $depMap, $mark_for_review)
            {
                $timelines = pp_get_timelines($node);
                if (empty($timelines)) return;
                $multiTl = count($timelines) > 1;
                $tlIdx = 0;
                foreach ($timelines as $tl) {
                    $tlIdx++;
                    $idStr = implode('.', $path) . ($multiTl ? ('.t' . $tlIdx) : '');
                    pp_print_task_row($tl, $idStr, $view, $YEARS, $totalPeriods, $depMap, $mark_for_review);
                    $acts = pp_collect_activities($node);
                    if (!empty($acts)) {
                        $aIdx = 0;
                        foreach (pp_to_array($acts) as $a) {
                            $aIdx++;
                            pp_print_activity_row($a, $idStr . '.' . $aIdx, $view, $YEARS, $totalPeriods, $depMap, $mark_for_review);
                        }
                    }
                    $subs = pp_to_array(pp_val($node, 'subtasks', []));
                    if (!empty($subs)) {
                        $s = 0;
                        foreach ($subs as $sub) {
                            $s++;
                            pp_render_node($sub, array_merge($path, [$s]), $view, $YEARS, $totalPeriods, $depMap, $mark_for_review);
                        }
                    }
                }
            }
        }

        $totalPeriods = pp_total_periods($view, $YEARS);
?>

<div class="project-plan-container">
    <div class="task-table">
        <table class="projectplanTable-columnfixed" id="taskTable" border="1" cellspacing="0" cellpadding="6">
            <?php pp_render_header($view, $YEARS, $mark_for_review); ?>
            <tbody>
                <?php
                $ROOT = isset($projectData) ? $projectData : (isset($tree) ? $tree : []);
                $i = 0;
                foreach (pp_to_array($ROOT) as $node) {
                    $i++;
                    pp_render_node($node, [$i], $view, $YEARS, $totalPeriods, $depMap, $mark_for_review);
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<div class="print-btn btn-toolbar justify-content-center" style="margin-top:15px;">
     <?php if (isset($accessMenu->add_update_project_plan) && $accessMenu->add_update_project_plan == 1){ ?>
        <a href="<?= base_url('taskactivity/add_project_plan/') ?>" target="_blank" class="btn btn-info">Update Project Plan</a>
    <?php } ?>

    <a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($projectDetails->project_id)) ?>" target="_blank" class="btn btn-info">View Project Report</a>

    <button id="printBtn" class="btn btn-info">Print</button>
    
    <?php if (isset($accessMenu->update_project) && $accessMenu->update_project == 1){ ?>
      <a href="<?= base_url('master/insertAndUpdateProjectData/' . encrypt($projectDetails->project_id)) ?>" target="_blank" class="btn btn-info">Edit Project</a>
   <?php } ?>

   <?php if (isset($accessMenu->update_physical_progress) && $accessMenu->update_physical_progress == 1){ ?>
    <a href="<?= base_url('taskactivity/projectprogress') ?>" target="_blank" class="btn btn-info">Update Physical Progress</a>
    <?php } ?>

</div>


</div>


<div id="remarkModal" class="modal fade simastha-modal remarkModal" role="dialog">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="headingpopup">Total Department</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
            </div>
        </div>
    </div>
</div>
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

<script src="<?= base_url('assets/public/js/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/public/js/dashboard.init.js') ?>"></script>
<script src="<?= base_url('assets/public/js/bootstrap.bundle.min.js') ?>"></script>
</script>
<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core/highcharts.js') ?>"></script>
<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core/highcharts-3d.js') ?>"></script>
<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core/modules/gantt.js') ?>"></script>
<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core/modules/data.js') ?>"></script>
<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core/modules/heatmap.js') ?>"></script>
<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core/modules/drilldown.js') ?>">
</script>
<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core/modules/exporting.js') ?>">
</script>
<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core/modules/export-data.js') ?>">
</script>
<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core/modules/accessibility.js') ?>">
</script>
<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core/modules/bullet.js') ?>"></script>
<script src="<?= base_url('assets/public/js/sweetalert2.min.js') ?>"></script>
<script>


</script>
<script>
    const DEPENDENCIES = <?= json_encode(isset($dependencies) ? $dependencies : []) ?>;
</script>

<script>
    $(function() {
        const $container = $('.task-table');
        const $table = $container.find('table');

        const PORT_PAD = 10,
            ENTRY_PAD = 10,
            ROW_GAP = 8;
        const ARROW_SIZE = 10;
        const ARROW_IN = 6;

        function ensureOverlay() {
            let $svg = $container.children('svg.deps-layer');
            if (!$svg.length) {
                $svg = $('<svg class="deps-layer" xmlns="http://www.w3.org/2000/svg"></svg>').appendTo($container);
            }
            const w = Math.max($table[0].scrollWidth, $table.outerWidth());
            const h = Math.max($table[0].scrollHeight, $table.outerHeight());
            $svg.attr({
                width: w,
                height: h,
                viewBox: `0 0 ${w} ${h}`
            });
            $svg.find('path.deps-underlay, path.deps-path, polygon.deps-arrow').remove();
            return $svg;
        }

        function contentRect($el) {
            const el = $el[0];
            if (!el) return null;
            const rEl = el.getBoundingClientRect(),
                rCt = $container[0].getBoundingClientRect();
            return {
                x: rEl.left - rCt.left + $container.scrollLeft(),
                y: rEl.top - rCt.top + $container.scrollTop(),
                w: rEl.width,
                h: rEl.height
            };
        }

        function findBarById(id) {
            let $el = $table.find('.bar[data-task-id="' + id.replace(/"/g, '\\"') + '"]');
            if ($el.length) return $el.first();
            return $table.find('.bar').filter(function() {
                return String($(this).data('task-id')) === String(id);
            }).first();
        }

        function ports(fr, tr, type) {
            const t = String(type || 'FS').toUpperCase();
            let fromSide, toSide;

            switch (t) {
                case 'SS':
                    fromSide = 'left';
                    toSide = 'left';
                    break; // Start → Start
                case 'FF':
                    fromSide = 'right';
                    toSide = 'right';
                    break; // Finish → Finish
                case 'SF':
                    fromSide = 'left';
                    toSide = 'right';
                    break; // Start  → Finish
                case 'FS':
                default:
                    fromSide = 'right';
                    toSide = 'left';
                    break; // Finish → Start
            }

            const sx = (fromSide === 'right') ? fr.x + fr.w : fr.x;
            const sy = fr.y + fr.h / 2;
            const exEdge = (toSide === 'right') ? tr.x + tr.w : tr.x;
            const ex = (toSide === 'right') ? (exEdge - ARROW_IN) : (exEdge + ARROW_IN);
            const ey = tr.y + tr.h / 2;

            return {
                sx,
                sy,
                ex,
                ey,
                fromSide,
                toSide
            };
        }


        function route(fr, tr, type) {
            const {
                sx,
                sy,
                ex,
                ey,
                fromSide,
                toSide
            } = ports(fr, tr, type);
            const toBelow = tr.y > fr.y;
            const sx1 = sx + (fromSide === 'right' ? PORT_PAD : -PORT_PAD);
            const ex1 = ex + (toSide === 'right' ? -ENTRY_PAD : ENTRY_PAD);
            const corridorY = toBelow ? (fr.y + fr.h + ROW_GAP) : (fr.y - ROW_GAP);

            const pts = [
                [sx, sy],
                [sx1, sy],
                [sx1, corridorY],
                [ex1, corridorY],
                [ex1, ey],
                [ex, ey]
            ];
            const dPath = 'M' + pts.map(([x, y]) => `${x},${y}`).join(' L');
            return {
                dPath,
                ex,
                ey,
                toSide
            };
        }

        function drawArrowHead($svg, ex, ey, toSide, color) {

            const half = ARROW_SIZE / 2;
            const points = `0,0 ${ARROW_SIZE},${half} 0,${ARROW_SIZE}`;
            const $poly = $(document.createElementNS('http://www.w3.org/2000/svg', 'polygon'))
                .attr('class', 'deps-arrow')
                .attr('points', points)
                .attr('fill', color)
                .attr('transform', `translate(${ex},${ey - half}) ${toSide==='left' ? 'scale(-1,1) translate(-'+ARROW_SIZE+',0)' : ''}`);
            $svg.append($poly);
        }

        function drawDependencies() {
            const $svg = ensureOverlay();
            if (!Array.isArray(DEPENDENCIES) || !DEPENDENCIES.length) return;

            DEPENDENCIES.forEach(dep => {
                const fromId = (dep.from || '').toString().trim();
                const toId = (dep.to || '').toString().trim();
                const type = (dep.type || 'FS').toUpperCase();
                if (!fromId || !toId) return;

                const $from = findBarById(fromId);
                const $to = findBarById(toId);
                if (!$from.length || !$to.length) return;

                const fr = contentRect($from),
                    tr = contentRect($to);
                if (!fr || !tr) return;

                const {
                    dPath,
                    ex,
                    ey,
                    toSide
                } = route(fr, tr, type);

                const cls = (type === 'SS') ? 'SS' : (type === 'FF') ? 'FF' : (type === 'SF') ? 'SF' : 'FS';

                const color = (cls === 'SS') ? '#22c55e' : (cls === 'FF' ? '#f59e0b' : '#3b82f6');

                const $under = $(document.createElementNS('http://www.w3.org/2000/svg', 'path'))
                    .attr('class', 'deps-underlay').attr('d', dPath);
                const $line = $(document.createElementNS('http://www.w3.org/2000/svg', 'path'))
                    .attr('class', `deps-path ${cls}`).attr('d', dPath).attr('stroke', color);

                $svg.append(
                    $(document.createElementNS('http://www.w3.org/2000/svg', 'path'))
                    .attr('class', 'deps-underlay').attr('d', dPath)[0],
                    $(document.createElementNS('http://www.w3.org/2000/svg', 'path'))
                    .attr('class', 'deps-path').attr('d', dPath).attr('stroke', color)[0]
                );

                drawArrowHead($svg, ex, ey, toSide, color);
            });
        }

        drawDependencies();

        let t = null;
        $(window).on('resize', () => {
            clearTimeout(t);
            t = setTimeout(drawDependencies, 120);
        });
    });
</script>

<script>
    $(function() {
        $('#viewSelect').on('change', function() {
            const url = new URL(window.location.href);
            url.searchParams.set('view', this.value);

            window.location.replace(url.toString());
        });
    });
</script>

<script>
    $(function() {
        var $tip = $('<div class="pp-tooltip" id="ppTooltip"></div>').appendTo(document.body);

        function esc(text) {
            return $('<div>').text(String(text || '')).html();
        }

        function buildHtml($el) {
            var dataType = $el.data('type') || '';
            var name = $el.data('name') || '';
            var a = parseFloat($el.data('actual')) || 0;
            var r = parseFloat($el.data('required')) || 0;
            var d = (r - a);
            var end = $el.data('end') || '';
            var lines = [];
            if (dataType) lines.push('<b>' + esc(dataType) + '</b>');
            if (name) lines.push('Name :' + esc(name));
            lines.push('Actual Progress: ' + a.toFixed(a % 1 ? 2 : 0) + '%');
            lines.push('Required Progress: ' + r.toFixed(r % 1 ? 2 : 0) + '%');
            lines.push('Difference: ' + d.toFixed(2) + '%');
            if (end) lines.push('Expected End Date: ' + esc(end));
            return lines.join('<br>');
        }

        function positionTip(e) {
            var x = e.clientX + 12,
                y = e.clientY + 12;
            $tip.css({
                display: 'block'
            });
            var tw = $tip.outerWidth(),
                th = $tip.outerHeight();
            var vw = window.innerWidth,
                vh = window.innerHeight;
            if (x + tw > vw) x = e.clientX - tw - 12;
            if (y + th > vh) y = e.clientY - th - 12;
            $tip.css({
                left: x,
                top: y
            });
        }
        $(document)
            .on('mouseenter', '.bar', function(e) {
                $tip.html(buildHtml($(this))).show();
                positionTip(e);
            })
            .on('mousemove', '.bar', function(e) {
                positionTip(e);
            })
            .on('mouseleave', '.bar', function() {
                $tip.hide();
            });
    });
</script>
<script>
    $(function() {
        $('#printBtn').on('click', function() {
            var printValue = $('#viewSelect').val();
            if (printValue == 'week') {
                alert('Download PDF option not available with Week Wise Timelines. Please change it to Month, Quarter or Year wise timelines to download PDF.');
            } else {
                window.print();
            }
        });
        $('#viewSelect').on('change', function() {
            const url = new URL(window.location.href);
            url.searchParams.set('view', this.value);
            window.location.href = url.toString();
        });
    });

    function achievedFromProgress(progressPercent, target, decimals = 2) {
        decimals = (typeof decimals === 'number' && isFinite(decimals)) ?
            Math.max(0, Math.min(6, Math.floor(decimals))) :
            2;
        let p = progressPercent;
        if (typeof p === 'string') p = p.replace(/[^\d.+-]/g, '');
        p = Number(p);
        if (!isFinite(p)) p = 0;
        p = Math.max(0, Math.min(100, p));
        let t = Number(target);
        if (!isFinite(t)) t = 0;
        let achieved = (p / 100) * t;
        if (!isFinite(achieved) || isNaN(achieved)) achieved = 0;
        const factor = Math.pow(10, decimals);
        achieved = Math.round((achieved + Number.EPSILON) * factor) / factor;
        return achieved;
    }
    $(document).on('click', '.close', function() {
        $('.remarksModel').modal('hide');
    })
    $(document).on('click', '.openRemarksModelBtn', function() {
        var id = $(this).attr('data-id');
        openRemarksModel(id)
    })

    function openRemarksModel(id) {

        $.ajax({
            type: 'post',
            data: {
                type: 'activity',
                id: id
            },
            dataType: 'json',
            url: '<?= base_url("Dashboard/getActivityRemarksModel/") ?>'
        }).done(function(data) {
            $('#remarkModal').html(data.html);
            $('#remarkModal').modal('show');

        });
    }
</script>

<script>
    $(document).ready(function() {

        checkViewTypeforPlan()
        let $container = $(".stepper-container");
        let scrollSpeed = 2; // px per step
        let direction = 1; // 1 = right, -1 = left
        let interval;
        let autoScrollActive = true;

        // Auto scroll function
        function startScrolling() {
            interval = setInterval(function() {
                let newScrollLeft = $container.scrollLeft() + (scrollSpeed * direction);

                // If scrolling to the right and reached the end
                if (newScrollLeft + $container.innerWidth() >= $container[0].scrollWidth) {
                    direction = -1; // reverse direction
                }

                // If scrolling to the left and reached the start
                if (newScrollLeft <= 0) {
                    direction = 1; // reverse direction
                }

                $container.scrollLeft($container.scrollLeft() + (scrollSpeed * direction));
            }, 20);
        }

        // Start auto scroll
        startScrolling();

        $container.hover(
            function() {
                if (autoScrollActive) clearInterval(interval);
            },
            function() {
                if (autoScrollActive) startScrolling();
            }
        );

        function stopAutoScroll() {
            clearInterval(interval);
            autoScrollActive = false;
        }

        $("#nextStep").on("click", function() {
            stopAutoScroll();
            $container.stop().animate({
                scrollLeft: $container.scrollLeft() + 600
            }, 300);
        });

        $("#prevStep").on("click", function() {
            stopAutoScroll();
            $container.stop().animate({
                scrollLeft: $container.scrollLeft() - 600
            }, 300);
        });
    });

    $(function() {
        $('.step').each(function() {
            const status = $(this).data('status');
            $(this).addClass(status);
        });
    });
</script>

<script>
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
        renderChart('weekly');

        // 🔁 Dropdown change
        document.getElementById('viewMode').addEventListener('change', function() {
            renderChart(this.value);
        });
    });
    $(document).on('click', '.viewPhotosBtn', function() {
        var id = $(this).data('activityid');
        var title_label = $(this).data('title_label');
        loadPhotosAjax(id, title_label);
    });

    function loadPhotosAjax(activityid, title_label) {
        $('#dynamicModal .modal-body').html('Loading...');
        $('#dynamicModal').modal('show');
        const modalContentLabel = title_label;
        $('#dynamicModalLabel').html(modalContentLabel);
        $.post('<?= base_url("Dashboard/getactivitymedia") ?>', {
            activityid: activityid
        }, function(response) {
            $('#dynamicModal .modal-body').html(response);
            $('#dynamicModal').find('.action-btn-ic').hide();
            initProjectLightbox();
        }, 'html').fail(function() {
            $('#dynamicModal .modal-body').html('<p class="text-danger">Error loading photos</p>');
        });
    }
    $(document).on('click', '.dynamicModalClose', function() {
        $('#dynamicModal').modal('hide');
    });


    $(document).on('change', '#markForReview', function() {
        var dataType = $(this).attr('data-taskname');
        var dataID = $(this).val();
        var triggerValue = 0;
        var textOnPopUp = 'you want to mark it for review';
        if ($(this).is(':checked')) {
            triggerValue = 1;
            textOnPopUp = 'you want to mark it for review';
        } else {
            triggerValue = 0;
            textOnPopUp = 'you do not want to mark it for review';
        }
        swal({
            title: 'Are you sure?',
            text: textOnPopUp,
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes'
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    type: 'post',
                    data: {
                        type: dataType,
                        id: dataID,
                        value: triggerValue
                    },
                    dataType: 'json',
                    url: '<?= base_url("Dashboard/markAsReview/") ?>'
                }).done(function(data) {
                    if (data.status == 1) {
                        swal({
                            text: data.msg,
                            type: 'success',
                        })
                    } else {
                        swal({
                            text: data.msg,
                            type: 'error',
                        })
                    }
                });
            }
        });
    })
    $(document).on('click', '#verifyProjectPlan', function() {
        var project_id = $(this).attr('data-project_id');
        var dataValue = $(this).attr('data-verifiedValue');
        swal({
            title: 'Are you sure?',
            text: 'You want to change project plan status',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes'
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    type: 'post',
                    data: {
                        dataValue: dataValue,
                        project_id: project_id
                    },
                    dataType: 'json',
                    url: '<?= base_url("Dashboard/verifyProjectPlan/") ?>'
                }).done(function(data) {
                    if (data.status == 1) {
                        swal({
                            text: data.msg,
                            type: 'success',
                        }).then((result) => {
                            window.location = '';
                        });
                    } else {
                        swal({
                            text: data.msg,
                            type: 'error',
                        })
                    }
                });
            }
        });
    })

$(document).on('click','#markasImportant',function(){
    var ischecked = $(this).is(':checked');
    var dataType = $(this).attr('data-taskname');
        var dataID = $(this).val();
        var triggerValue = 0;
        var textOnPopUp = 'You want to mark it as important!';
        if (ischecked) {
            triggerValue = 1;
            textOnPopUp = 'You want to mark it as important!';
        } else {
            triggerValue = 0;
            textOnPopUp = 'You do not want to mark it as important!';
        }
        swal({
            title: 'Are you sure?',
            text: textOnPopUp,
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes'
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    type: 'post',
                    data: {
                        type: dataType,
                        id: dataID,
                        value: triggerValue
                    },
                    dataType: 'json',
                    url: '<?= base_url("Dashboard/markAsImportant/") ?>'
                }).done(function(data) {
                    if (data.status == 1) {
                        swal({
                            text: data.msg,
                            type: 'success',
                        })
                    } else {
                        swal({
                            text: data.msg,
                            type: 'error',
                        })
                    }
                });
            }
        });
})
$(document).on('change','.unchecmapkall',function(){
    if ($(this).is(':checked')) {
        $(this).parents('#Uncheck').html('Brief View<input type="checkbox" class="unchecmapkall" value="1" checked>');
       
      } else {
        $(this).parents('#Uncheck').html('Detailed View<input type="checkbox" class="unchecmapkall" value="1">');
      }
      checkViewTypeforPlan()
})
function checkViewTypeforPlan(){
    if($('#Uncheck').find('.unchecmapkall').is(':checked')){
        $('#taskTable').find('.colspanClass').attr('colspan',1);
        $('#taskTable').find('.inDetailed').hide();
        $('#taskTable').find('.inBrief').show();
    }else{
        $('#taskTable').find('.colspanClass').attr('colspan',3);
        $('#taskTable').find('.inDetailed').show();
        $('#taskTable').find('.inBrief').hide();
    }
    // CRITICAL: Refresh table layout for print engine
    table.css('width', '100%');
}
</script>
</body>

</html>