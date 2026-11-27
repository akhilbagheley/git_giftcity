<?php
// You can move these helper functions to your CodeIgniter helper file if needed.
if (!function_exists('getModernBadgeClass')) {
    function getModernBadgeClass($statusStr)
    {
        if (empty($statusStr)) return 'badge-neutral';
        $s = strtolower(trim(strip_tags((string)$statusStr)));
        if (in_array($s, ['approved', 'completed', 'success', 'yes', 'high', 'critical', 'active'])) return 'badge-success';
        if (in_array($s, ['pending', 'under preparation', 'medium', 'in-progress', 'in_progress', 'under_preparation'])) return 'badge-warning';
        if (in_array($s, ['rejected', 'failed', 'no', 'low', 'inactive', 'not submitted'])) return 'badge-danger';
        if (in_array($s, ['not required', 'not applicable', 'not updated', '-'])) return 'badge-neutral';
        return 'badge-info';
    }
}

if (!function_exists('buildModernProgressBar')) {
    function buildModernProgressBar($actual, $expected)
    {
        $actual = (float)$actual;
        $expected = (float)$expected;
        $color = $actual >= $expected ? '#10B981' : ($actual < $expected - 10 ? '#EF4444' : '#D97706');
        if ($expected == 0 && $actual == 0) $color = 'var(--neutral)';

        return '
            <div class="progress-container">
                <div class="progress-header">
                    <span style="color:' . $color . '; font-weight:600;">' . $actual . '%</span>
                    <span class="sub-label">Exp: ' . $expected . '%</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: ' . $actual . '%; background: ' . $color . '"></div>
                </div>
            </div>
        ';
    }
}

if (!function_exists('buildModernApprovalCell')) {
    function buildModernApprovalCell($title, $type, $status, $date, $days, $amount, $remark)
    {
        $themeClass = "green";

        // Dynamic theme based on status/type
        $s = strtolower(strip_tags($status));

        if (in_array($s, ['approved', 'completed', 'success'])) {
            $themeClass = "green";
        } elseif (in_array($s, ['pending', 'prepared'])) {
            $themeClass = "blue";
        } elseif (in_array($s, ['rejected'])) {
            $themeClass = "purple";
        } else {
            $themeClass = "orange";
        }

        $html = '<div class="project__summary__card__wrapper ' . $themeClass . '">';

        // LEFT LINE
        $html .= '
        <div class="left-line">
            <span></span>
        </div>';

        // LEFT CONTENT
        $html .= '<div class="card-left">';

        // ICON
        $html .= '
            <div class="icon-wrapper">';

        if ($themeClass == "green") {
            $html .= '<i class="fa-solid fa-layer-group"></i>';
        } elseif ($themeClass == "blue") {
            $html .= '<i class="fa-solid fa-cube"></i>';
        } elseif ($themeClass == "purple") {
            $html .= '<i class="fa-solid fa-shield-halved"></i>';
        } else {
            $html .= '<i class="fa-solid fa-file-lines"></i>';
        }

        $html .= '</div>';

        // CONTENT
        $html .= '<div class="card-content">';

        $html .= '
                <h2>
                    ' . $title . '
                    ' . ($type ? '<span class="type-text">(' . $type . ')</span>' : '') . '
                </h2>';

        // DATE
        if ($date) {

            $html .= '
                    <div class="info-row">
                        <i class="fa-regular fa-calendar"></i>
                        <span>
                            ' . $date . '
                            ' . ($days ? '<span class="days">(' . $days . 'd)</span>' : '') . '
                        </span>
                    </div>';
        }

        // AMOUNT
        if ($amount) {

            $html .= '
                    <div class="info-row amount">
                        <i class="fa-solid fa-indian-rupee-sign"></i>
                        ' . $amount . '
                    </div>';
        }

        // REMARK
        if ($remark) {

            $html .= '
                    <div class="remark-box">
                        <i class="fa-solid fa-circle-info"></i>
                        ' . htmlspecialchars(strip_tags($remark)) . '
                    </div>';
        }

        $html .= '</div>';

        $html .= '</div>';


        // STATUS
        $html .= '
        <div class="status-area">
            <div class="status-badge">
                <i class="fa-solid fa-check"></i>
                ' . ($status ? ucfirst(str_replace('_', ' ', strip_tags($status))) : '-') . '
            </div>
        </div>';

        // DOTS
        $html .= '
        <div class="dots">
            <span></span><span></span><span></span><span></span>
            <span></span><span></span><span></span><span></span>
            <span></span><span></span><span></span><span></span>
        </div>';

        $html .= '</div>';

        return $html;
    }
}
?>

<style>
    /* Ultra-Modern Premium Dashboard Theme with Advanced Design System */
    :root {
        --bg-base: #F5F7FB;
        /* Enhanced light background */
        --bg-surface: #e8e8e8;
        /* Pure white panels */
        --bg-surface-glass: rgba(255, 255, 255, 0.98);
        --bg-elevated: #F8FAFC;
        /* Premium light slate for sub-items */
        --primary: #1F3A93;
        /* Deep Navy Blue - Professional */
        --primary-glow: rgba(31, 58, 147, 0.15);
        --primary-light: rgba(31, 58, 147, 0.08);
        --secondary: #2D3E52;
        /* Dark Slate */
        --accent: #3B82F6;
        /* Premium Royal Blue */
        --accent-light: rgba(59, 130, 246, 0.1);
        --text-main: #0F1419;
        /* Ultra-high contrast */
        --text-muted: #64748B;
        /* Soft contrast slate */
        --border-color: #DFE5ED;
        /* Premium gray borders */
        --border-light: #EFF0F5;
        /* Light border */

        /* Premium Status Colors with Gradients */
        --success: #10B981;
        --success-bg: #D1F4EA;
        --success-light: rgba(16, 185, 129, 0.08);
        --warning: #D97706;
        --warning-bg: #FEF0DB;
        --warning-light: rgba(217, 119, 6, 0.08);
        --danger: #EF4444;
        --danger-bg: #FED7D7;
        --danger-light: rgba(239, 68, 68, 0.08);
        --info: #0EA5E9;
        --info-bg: #E0F2FE;
        --info-light: #0ea5e914;
        --neutral: #6B7280;
        --neutral-bg: #F3F4F6;
        --neutral-light: rgba(107, 114, 128, 0.08);
    }


    .super-cell {
        display: flex;
        flex-direction: column;
        gap: 10px;
        width: 100%;
    }

    .sub-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 14px;
        background: linear-gradient(135deg, var(--bg-elevated) 0%, #FCFDFE 100%);
        border-radius: 10px;
        border: 1.5px solid var(--border-light);
        gap: 12px;
        transition: all 0.25s ease;
        box-shadow: 0 2px 6px rgba(31, 58, 147, 0.03);
    }

    .sub-item:hover {
        background: linear-gradient(135deg, #FFFFFF 0%, #F5F7FB 100%);
        border-color: var(--accent-light);
        box-shadow: 0 4px 12px rgba(31, 58, 147, 0.08);
    }

    .sub-item-compact {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px;
        font-size: 12px;
        font-weight: 500;

        border-radius: 4px;
        /* small radius, not pill */

        background-color: var(--primary-light);
        color: var(--primary-dark);
        border: 1px solid var(--border-light);

        gap: 6px;
        white-space: nowrap;

        transition: all 0.2s ease;
    }



    .sub-item-compact.row-mode {
        flex-direction: column;
        align-items: center;
    }

    .sub-item-compact:last-child {
        border-bottom: none;
    }

    .sub-label {
        font-size: 11px;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 6px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .micro-text {
        font-size: 10px;
        color: var(--text-muted);
        line-height: 1.5;
        font-weight: 500;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        text-transform: capitalize;
        transition: all 0.25s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .badge-success {
        background: var(--success-light);
        color: #10B981;
        border: 1.5px solid rgba(16, 185, 129, 0.3);
    }

    .badge-success:hover {
        background: var(--success-bg);
        box-shadow: 0 4px 8px rgba(16, 185, 129, 0.15);
    }

    .badge-warning {
        background: #fef2de;
        color: #f4a324;
        border: 1px solid #fbe4bc;
    }

    .badge-warning:hover {
        background: var(--warning-bg);
        box-shadow: 0 4px 8px rgba(217, 119, 6, 0.15);
    }

    .badge-danger {
        background: var(--danger-light);
        color: #EF4444;
        border: 1.5px solid rgba(239, 68, 68, 0.3);
    }

    .badge-danger:hover {
        background: var(--danger-bg);
        box-shadow: 0 4px 8px rgba(239, 68, 68, 0.15);
    }

    .badge-info {
        background: var(--info-light);
        color: var(--info);
        border: 1.5px solid rgba(14, 165, 233, 0.3);
    }

    .badge-info:hover {
        background: var(--info-bg);
        box-shadow: 0 4px 8px rgba(14, 165, 233, 0.15);
    }

    .badge-neutral {
        background: var(--neutral-light);
        color: var(--neutral);
        border: 1.5px solid rgba(107, 114, 128, 0.3);
    }

    .badge-neutral:hover {
        background: var(--neutral-bg);
        box-shadow: 0 4px 8px rgba(107, 114, 128, 0.15);
    }

    .truncate-remark {
        font-size: 12px;
        color: #444;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.05) 0%, rgba(59, 130, 246, 0.02) 100%);
        padding: 10px 12px;
        border-radius: 8px;
        border-left: 4px solid #0ea5e9;
        transition: all 0.25s ease;
    }

    .truncate-remark:hover {
        background: #0ea5e914;
        box-shadow: 0 4px 12px rgba(14, 165, 233, 0.1);
    }

    .remark-box {
        font-size: 11px;
        color: #D97706;
        background: linear-gradient(135deg, var(--warning-light) 0%, rgba(217, 119, 6, 0.04) 100%);
        padding: 10px 12px;
        border-radius: 8px;
        width: 100%;
        white-space: normal;
        margin-top: 4px;
        border-left: 4px solid #D97706;
        font-weight: 500;
        transition: all 0.25s ease;
    }

    .remark-box:hover {
        box-shadow: 0 4px 12px rgba(217, 119, 6, 0.1);
    }

    .text-green {
        color: #10B981 !important;
        font-weight: 700;
    }

    .text-red {
        color: #EF4444 !important;
        font-weight: 700;
    }

    .text-main {
        color: var(--text-main) !important;
        font-weight: 700;
    }

    .text-accent {
        color: var(--accent) !important;
        font-weight: 700;
    }

    .text-muted {
        color: var(--text-muted) !important;
    }

    .info-pill {
        background: linear-gradient(135deg, var(--primary-light) 0%, rgba(31, 58, 147, 0.04) 100%);
        border: 1.5px solid rgba(31, 58, 147, 0.2);
        border-radius: 6px;
        padding: 4px 10px;
        font-size: 10px;
        display: inline-block;
        margin-top: 2px;
        color: var(--primary);
        font-weight: 700;
        transition: all 0.2s ease;
        box-shadow: 0 2px 4px rgba(31, 58, 147, 0.08);
    }

    .info-pill:hover {
        background: var(--primary-light);
        box-shadow: 0 4px 8px rgba(31, 58, 147, 0.12);
    }

    .progress-container {
        width: 100%;
    }

    .progress-header {
        display: flex;
        justify-content: space-between;
        font-size: 11px;
        margin-bottom: 6px;
        font-weight: 700;
        color: var(--text-main);
    }

    .progress-bar {
        width: 100%;
        height: 8px;
        background: linear-gradient(90deg, #E2E8F0 0%, #EFF0F5 100%);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.04);
    }

    .progress-fill {
        height: 100%;
        border-radius: 12px;
        transition: width 1s cubic-bezier(0.4, 0.0, 0.2, 1);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
    }



    /* Additional Modern Enhancements & Animations */
    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @keyframes glow {

        0%,
        100% {
            box-shadow: 0 20px 50px -15px rgba(31, 58, 147, 0.08);
        }

        50% {
            box-shadow: 0 25px 60px -15px rgba(31, 58, 147, 0.12);
        }
    }

    .modern-dashboard {
        animation: fadeIn 0.5s ease;
        overflow-x: auto;
    }
</style>

<div class="modern-dashboard">
    <div class="modern-table-wrapper table-grid-view primary__dashboard__layout__table">
        <table class="table table-bordered modern-table dataTableSection" >
            <thead class="header-dark">
                <tr>
                    <th><?= $this->lang->line('s_no') ?></th>
                    <th><?= $this->lang->line('project_name') ?></th>
                    <th>Approvals</th>
                    <th>Planning & Finance</th>
                    <th>Procurement</th>
                    <th>Readiness</th>
                    <th>Progress & Timeline</th>
                    <th>Field Activities</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody id="listingTbody">
                <?php
                if (isset($deptProArr) && !empty($deptProArr)) {
                    $i = 1;
                    foreach ($deptProArr as $project) {
                        if (empty($project->project_id)) {
                            $project->project_id = $project->newProjectIDforall;
                        }
                        $pID = $project->project_id;
                        $projectRemark = remark_letest($pID);
                        $priorityStr = project_priority($project->project_priority);
                ?>
                        <tr>
                            <td>
                                <span class="sr__counter_differ">
                                    <?= $i ?>
                                </span>
                            </td>

                            <td>
                                <ul class="project__summary__wrapper">
                                    <?php if ($project->is_critical_project == 1 || !empty($priorityStr)): ?>
                                        <li>
                                            <div class="summary__list__dt">

                                                <?php if ($project->is_critical_project == 1): ?>
                                                    <i class="fa-solid fa-circle text-red" title="Critical"></i>
                                                <?php endif; ?>

                                                <?php if (!empty($priorityStr)): ?>
                                                    <span class="badge <?= getModernBadgeClass($priorityStr) ?>">
                                                        <?= $priorityStr ?>
                                                    </span>
                                                <?php endif; ?>

                                            </div>
                                        </li>
                                    <?php endif; ?>

                                    <li>
                                        <a class="project__link__text" href="<?= base_url('master/insertAndUpdateProjectData/' . encrypt($pID . '-viewOnly')); ?>">
                                            <?= $project->project_title; ?>
                                        </a>
                                    </li>
                                    <?php $ProjectprofilePhoto = get_project_profile_photos($pID); ?>
                                    <?php if (!empty($ProjectprofilePhoto)): ?>
                                        <li>
                                            <a href="<?= base_url('uploads/location_document/' . $ProjectprofilePhoto[0]->photo_path); ?>" class="glightbox-profile">
                                                <i class="fa-solid fa-image"></i> Proposed 2D/3D Profile
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                    <li>
                                        <div class="project__info__wrapper__list">
                                            <div class="project__info__wrapper__data bg__light__info">
                                                <span class="project__info__wrapper__label"><i class="fa-solid fa-location-dot"></i> District</span>
                                                <span class="project__info__wrapper__label__value"><?= $project->districtNames ?></span>
                                            </div>
                                            <div class="project__info__wrapper__data bg__light__success">
                                                <span class="project__info__wrapper__label"><i class="fa-solid fa-building"></i> Department</span>
                                                <span class="project__info__wrapper__label__value">
                                                    <?php
                                                    $dept = $this->CommonMdl->getDptNameById($project->project_department_id);
                                                    echo ($dept === 'Urban Administration and Development Department (UADD)') ? 'UADD' : $dept;
                                                    ?>
                                                </span>
                                            </div>
                                            <div class="project__info__wrapper__data bg__light__purple">
                                                <span class="project__info__wrapper__label"><i class="fa-solid fa-helmet-safety"></i> Agency</span>
                                                <span class="project__info__wrapper__label__value"><?= getAgencyNameById($project->executing_agency_id) ?></span>
                                            </div>
                                            <div class="project__info__wrapper__data bg__light__warning">
                                                <span class="project__info__wrapper__label"><i class="fa-solid fa-tag"></i> Category</span>
                                                <span class="project__info__wrapper__label__value"><?= getcategoryNameById($project->project_category_id) ?></span>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="table-act-toolbar">
                                            <a href="<?= base_url('dashboard/getDetailsOnProjectIdBased/' . encrypt($pID)) ?>"
                                                target="_blank"
                                                class="table-act-btn view"
                                                title="View">
                                                <i class="fa-regular fa-eye"></i>
                                            </a>

                                            <?php if (userPermission('update_project')): ?>
                                                <a href="<?= base_url('master/insertAndUpdateProjectData/' . encrypt($pID)) ?>"
                                                    class="table-act-btn edit"
                                                    title="Edit">
                                                    <i class="fa-regular fa-pen-to-square"></i>
                                                </a>
                                            <?php endif; ?>
                                            <a href="<?= base_url('ProjectMonitoring/downloadPIPpdf/' . encrypt($pID)) ?>"
                                                target="_blank"
                                                class="table-act-btn report"
                                                title="Report">
                                                <i class="fa-regular fa-file-pdf"></i>
                                            </a>
                                        </div>
                                    </li>
                                </ul>
                            </td>

                            <td>
                                <div class="summary__card__wrapper__status">
                                    <?php
                                    // Divisional
                                    $divStatus = cs_committee_approval($project->division_committee_approval);
                                    $divDate = !empty($project->division_committee_approval_date) ? date('d-m-Y', strtotime($project->division_committee_approval_date)) : '';
                                    $divDays = $divDate ? getDaysBetween2Dates($project->division_committee_approval_date, date('Y-m-d')) : '';
                                    $divAmt = !empty($project->division_committee_sanctioned_amount) ? convertToReadableFormatData($project->division_committee_sanctioned_amount) : '';
                                    $divRemark = '';
                                    if ($project->division_committee_approval == 2) $divRemark = $project->division_committee_pending_remark ?? '';
                                    if ($project->division_committee_approval == 3) $divRemark = $project->division_committee_not_required_remark ?? '';
                                    echo buildModernApprovalCell('Div. Comm.', '', $divStatus, $divDate, $divDays, $divAmt, $divRemark);

                                    // CS Committee
                                    $csStatus = cs_committee_approval($project->committee_approval);
                                    $csDate = !empty($project->committee_approval_date) ? date('d-m-Y', strtotime($project->committee_approval_date)) : '';
                                    $csDays = $csDate ? getDaysBetween2Dates($project->committee_approval_date, date('Y-m-d')) : '';
                                    $csAmt = !empty($project->cs_sanctioned_amount) ? convertToReadableFormatData($project->cs_sanctioned_amount) : '';
                                    $csRemark = '';
                                    if ($project->committee_approval == 2) $csRemark = $project->committee_pending_remark ?? '';
                                    if ($project->committee_approval == 3) $csRemark = $project->committee_not_required_remark ?? '';
                                    echo buildModernApprovalCell('CS Comm.', '', $csStatus, $csDate, $csDays, $csAmt, $csRemark);

                                    // Mantri
                                    $manStatus = mantri_parishad_approval($project->mantri_approval);
                                    $manDate = !empty($project->mantri_approval_date) ? date('d-m-Y', strtotime($project->mantri_approval_date)) : '';
                                    $manDays = $manDate ? getDaysBetween2Dates($project->mantri_approval_date, date('Y-m-d')) : '';
                                    $manAmt = !empty($project->mantri_sanctioned_amount) ? convertToReadableFormatData($project->mantri_sanctioned_amount) : '';
                                    $manRemark = '';
                                    if ($project->mantri_approval == 2) $manRemark = $project->mantri_pending_remark ?? '';
                                    if ($project->mantri_approval == 3) $manRemark = $project->mantri_not_required_remark ?? '';
                                    echo buildModernApprovalCell('Mantri Parishad', '', $manStatus, $manDate, $manDays, $manAmt, $manRemark);

                                    // SFC
                                    $sfcStatus = sfc_efc_psc_approvals($project->sfc_efc_psc_approvals);
                                    $sfcType = !empty($project->sfc_efc_psc_type) ? $project->sfc_efc_psc_type : '';
                                    $sfcDate = '';
                                    $sfcDays = '';
                                    $sfcAmt = '';
                                    $sfcRemark = '';
                                    if ($project->sfc_efc_psc_approvals == 1) {
                                        $sfcDate = !empty($project->efc_psc_approval_date) ? date('d-m-Y', strtotime($project->efc_psc_approval_date)) : '';
                                        $sfcDays = $sfcDate ? getDaysBetween2Dates($project->efc_psc_approval_date, date('Y-m-d')) : '';
                                    } else if ($project->sfc_efc_psc_approvals == 2) {
                                        $sfcDate = !empty($project->efc_psc_pending_date) ? date('d-m-Y', strtotime($project->efc_psc_pending_date)) : '';
                                        $sfcDays = $sfcDate ? getDaysBetween2Dates($project->efc_psc_pending_date, date('Y-m-d')) : '';
                                        $sfcRemark = $project->sfc_pending_remark ?? '';
                                    } else if ($project->sfc_efc_psc_approvals == 3) {
                                        $sfcRemark = $project->sfc_not_required_remark ?? '';
                                    }
                                    $sfcAmt = !empty($project->sfc_efc_psc_sanctioned_amount) ? convertToReadableFormatData($project->sfc_efc_psc_sanctioned_amount) : '';
                                    echo buildModernApprovalCell('SFC / EFC', $sfcType, $sfcStatus, $sfcDate, $sfcDays, $sfcAmt, $sfcRemark);
                                    ?>
                                </div>
                            </td>

                            <!-- 6. Stage 2: Planning -->
                            <td>
                                <?php
                                // Total Amount Logic
                                $totalAmt = '0.00 Cr';
                                if ($project->pro_group_type != 2) {
                                    if ((float)$project->mantri_sanctioned_amount > 0) $totalAmt = number_format((float)$project->mantri_sanctioned_amount / 10000000, 2) . ' Cr';
                                    elseif ((float)$project->cs_sanctioned_amount > 0) $totalAmt = number_format((float)$project->cs_sanctioned_amount / 10000000, 2) . ' Cr';
                                    elseif ((float)$project->proposed_tentative_cost > 0) $totalAmt = number_format((float)$project->proposed_tentative_cost / 10000000, 2) . ' Cr';
                                }
                                ?>

                                <div class="financial__summary__wrapper">
                                    <div class="financial__summary__card">
                                        <div class="financial__summary__left">
                                            <div class="summary__icon">
                                                <i class="fa-solid fa-wallet"></i>
                                            </div>
                                            <div class="summary__content">
                                                <h2>Total Sanctioned</h2>
                                            </div>
                                        </div>
                                        <div class="summary__divider"></div>
                                        <div class="summary__amount">
                                            <i class="fa-solid fa-indian-rupee-sign"></i> <?= $totalAmt ?>
                                        </div>
                                    </div>
                                    <div class="financial__heading">
                                        <div class="heading__icon">
                                            <i class="fa-solid fa-building-columns"></i>
                                        </div>
                                        <h3>Budget Sources:</h3>
                                        <div class="heading__line"></div>
                                    </div>
                                    <?php
                                    $donors = getDonorAgenciesAndAmounts($pID);

                                    if (!empty($donors)) {

                                        foreach ($donors as $donor) {

                                            if (!empty($donor->fund_sanctioned_amount)) {

                                                $agencyName = getAgencyNameById($donor->agency_id);
                                                $amount = convertToReadableFormatData($donor->fund_sanctioned_amount);

                                                echo '
                                                    <div class="source__card">

                                                        <div class="source__left">

                                                            <div class="source__icon">
                                                                <i class="fa-solid fa-sack-dollar"></i>
                                                            </div>

                                                            <div class="source__divider"></div>

                                                            <div class="source__content">
                                                                <h4>
                                                                    ' . $agencyName . ':
                                                                    <span><i class="fa-solid fa-indian-rupee-sign"></i>' . $amount . '</span>
                                                                </h4>
                                                            </div>

                                                        </div>

                                                        <div class="source__arrow">
                                                            <i class="fa-solid fa-angle-right"></i>
                                                        </div>

                                                    </div>';
                                            }
                                        }
                                    } else {

                                        echo '
                                            <div class="source__card no-data-card">

                                                <div class="source__left">

                                                    <div class="source__icon">
                                                        <i class="fa-regular fa-folder-open"></i>
                                                    </div>

                                                    <div class="source__divider"></div>

                                                    <div class="source__content">
                                                        <h4>
                                                            <span class="text-muted">No data available</span>
                                                        </h4>
                                                    </div>

                                                </div>

                                            </div>';
                                    }
                                    ?>
                                </div>





                                <div class="summary__card__wrapper__status">
                                    <?php
                                    // DPR Status
                                    $dprStatusStr = 'Not Submitted';
                                    if ($project->dpr_status == 1) $dprStatusStr = 'Under Preparation';
                                    if ($project->dpr_status == 2) $dprStatusStr = 'Prepared';
                                    if ($project->dpr_status == 3) $dprStatusStr = 'Tender without DPR';
                                    if ($project->dpr_status == 4) $dprStatusStr = 'Not Required';

                                    $dprDate = '';
                                    $dprDays = '';
                                    $dprAmt = '';
                                    $dprRemark = '';
                                    if ($project->dpr_status == 1) {
                                        $dprDate = !empty($project->pro_start_date) ? date('d-m-Y', strtotime($project->pro_start_date)) : '';
                                        $dprDays = $dprDate ? getDaysBetween2Dates($project->pro_start_date, date('Y-m-d')) : '';
                                        $dprRemark = $project->dpr_under_preparation_remark ?? '';
                                    } elseif ($project->dpr_status == 2) {
                                        $dprDate = !empty($project->pro_completion_date) ? date('d-m-Y', strtotime($project->pro_completion_date)) : '';
                                        $dprDays = $dprDate ? getDaysBetween2Dates($project->pro_completion_date, date('Y-m-d')) : '';
                                        $dprAmt = !empty($project->dpr_amount) ? convertToReadableFormatData($project->dpr_amount) : '';
                                    } elseif ($project->dpr_status == 3) {
                                        $dprRemark = $project->dpr_tender_with_dpr_remark ?? '';
                                    } elseif ($project->dpr_status == 4) {
                                        $dprRemark = $project->dpr_not_required_remark ?? '';
                                    }

                                    echo buildModernApprovalCell('DPR Status', '', $dprStatusStr, $dprDate, $dprDays, $dprAmt, $dprRemark);

                                    // TS
                                    $tsStatusStr = 'Not Updated';
                                    if ($project->technical_sanction == 1) $tsStatusStr = 'Completed';
                                    if ($project->technical_sanction == 2) $tsStatusStr = 'Pending';
                                    if ($project->technical_sanction == 3) $tsStatusStr = 'Not Required';
                                    $tsDate = !empty($project->technical_sanction_date) ? date('d-m-Y', strtotime($project->technical_sanction_date)) : '';
                                    $tsDays = $tsDate ? getDaysBetween2Dates($project->technical_sanction_date, date('Y-m-d')) : '';
                                    $tsAmt = !empty($project->technical_sanction_amount) ? convertToReadableFormatData(str_replace(',', '', $project->technical_sanction_amount)) : '';
                                    $tsRemark = '';
                                    if ($project->technical_sanction == 2) $tsRemark = $project->technical_sanction_pending_remark ?? '';
                                    if ($project->technical_sanction == 3) $tsRemark = $project->technical_sanction_not_required_remark ?? '';
                                    echo buildModernApprovalCell('Tech Sanction', '', $tsStatusStr, $tsDate, $tsDays, $tsAmt, $tsRemark);

                                    // AS
                                    $asStatusStr = 'Not Updated';
                                    if ($project->administrative_sanction == 1) $asStatusStr = 'Completed';
                                    if ($project->administrative_sanction == 2) $asStatusStr = 'Pending';
                                    if ($project->administrative_sanction == 3) $asStatusStr = 'Not Required';
                                    $asDate = !empty($project->administrative_sanction_date) ? date('d-m-Y', strtotime($project->administrative_sanction_date)) : '';
                                    $asDays = $asDate ? getDaysBetween2Dates($project->administrative_sanction_date, date('Y-m-d')) : '';
                                    $asAmt = !empty($project->administrative_sanction_amount) ? convertToReadableFormatData($project->administrative_sanction_amount) : '';
                                    $asRemark = '';
                                    if ($project->administrative_sanction == 2) $asRemark = $project->administrative_sanction_pending_remark ?? '';
                                    if ($project->administrative_sanction == 3) $asRemark = $project->administrative_sanction_not_required_remark ?? '';
                                    echo buildModernApprovalCell('Admin Sanction', '', $asStatusStr, $asDate, $asDays, $asAmt, $asRemark);
                                    ?>
                                </div>


                            </td>

                            <!-- 7. Stage 3: Procurement -->
                            <td>
                                <div class="super-cell tnd__wrapper">
                                    <?php
                                    $tndCallLabel = !empty($project->latest_tnd_status_label)
                                        ? $project->latest_tnd_status_label
                                        : '';
                                    $tndStatus = 'In-Progress';

                                    $tndBadgeClass  = 'pending-badge';
                                    $tndTextClass   = 'text-warning';
                                    if (strpos($tndCallLabel, 'Success') !== false) {

                                        $tndStatus      = 'Success';
                                        $tndBadgeClass  = 'success-badge';
                                        $tndTextClass   = 'text-success';
                                    } elseif (
                                        strpos($tndCallLabel, 'Failed') !== false ||
                                        $tndCallLabel === 'Failed'
                                    ) {

                                        $tndStatus      = 'Failed';
                                        $tndBadgeClass  = 'failed-badge';
                                        $tndTextClass   = 'text-danger';
                                    } elseif (
                                        $tndCallLabel === 'No Call' ||
                                        $tndCallLabel === ''
                                    ) {

                                        $tndStatus      = 'Pending';
                                        $tndCallLabel   = '-';

                                        $tndBadgeClass  = 'pending-badge';
                                        $tndTextClass   = 'text-muted';
                                    } else {

                                        $tndStatus      = 'In-Progress';
                                        $tndBadgeClass  = 'progress-badge';
                                        $tndTextClass   = 'text-primary';
                                    }
                                    // TE, FE, FS Logic (Existing)
                                    $teHtml = "<span class='text-red'>N/A</span>";
                                    if (!empty($project->technical_evaluation_date)) {
                                        $teD = date('d-m-y', strtotime($project->technical_evaluation_date));
                                        $teDy = getDaysBetween2Dates($project->technical_evaluation_date, date('Y-m-d'));
                                        $teHtml = "$teD <b class='text-main'>({$teDy}d)</b>";
                                    }

                                    $feHtml = "<span class='text-red'>N/A</span>";
                                    if (!empty($project->financial_evaluation_date)) {
                                        $feD = date('d-m-y', strtotime($project->financial_evaluation_date));
                                        $feDy = getDaysBetween2Dates($project->financial_evaluation_date, date('Y-m-d'));
                                        $feHtml = "$feD <b class='text-main'>({$feDy}d)</b>";
                                    }

                                    $fsHtml = "<span class='text-red'>N/A</span>";
                                    if (!empty($project->financial_sanction_date)) {
                                        $fsD = date('d-m-y', strtotime($project->financial_sanction_date));
                                        $fsAmt = !empty($project->tender_financial_sanction_amount) ? '₹ ' . convertToReadableFormatData($project->tender_financial_sanction_amount) : 'N/A';
                                        $fsHtml = "$fsD <b class='text-main'>($fsAmt)</b></div>";
                                    }
                                    ?>

                                    <div class="tender__warapper__list tend__card">
                                        <div class="tender__wrapper__header">
                                            <h2 class="tender__title">Tnd Status <span class="tender__status <?= $tndTextClass; ?>"><?= $tndCallLabel; ?></span></h2>
                                            <div class="tender__call__toolbar">
                                                <span class="badge <?= getModernBadgeClass($tndStatus) ?>">
                                                    <?= ($tndStatus == 'Success') ? 'Done' : $tndStatus; ?>
                                                </span>
                                            </div>
                                        </div>
                                        <?php if ($tndStatus != 'Pending' && $tndStatus != 'Failed'): ?>
                                            <div class="tender__wrapper____list__body">
                                                <div class="tender__wrapper__item">
                                                    <span class="tender__stats__label">TE</span>
                                                    <span class="tender__stats__value"><?= $teHtml ?></span>
                                                </div>
                                                <div class="tender__wrapper__item">
                                                    <span class="tender__stats__label">FE</span>
                                                    <span class="tender__stats__value"><?= $feHtml ?></span>
                                                </div>
                                                <div class="tender__wrapper__item">
                                                    <span class="tender__stats__label">FS</span>
                                                    <span class="tender__stats__value"><?= $fsHtml ?></span>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>


                                    <?php
                                    // --- LOGIC SECTION ---

                                    // Vendor Status
                                    $vndStatus = ($project->vender_onboard == 1) ? 'Yes' : 'No';
                                    $vndBadge = ($vndStatus == 'Yes') ? 'bg-success' : 'bg-secondary';

                                    // LOI Status
                                    $loiStatus = ($project->loi_issued == 1) ? 'Issued' : 'Pending';
                                    $loiBadge = ($project->loi_issued == 1) ? 'bg-success' : 'bg-danger';
                                    $loiDate = !empty($project->loi_date) ? date('d-m-y', strtotime($project->loi_date)) : '-';

                                    // Agreement Status
                                    $agrStatus = ($project->agreement_signed == 1) ? 'Signed' : 'Pending';
                                    $agrBadge = ($project->agreement_signed == 1) ? 'bg-success' : 'bg-danger';
                                    $agrDate = !empty($project->agreement_date) ? date('d-m-y', strtotime($project->agreement_date)) : '-';
                                    $agAmt = (int)str_replace(',', '', (string)$project->agreement_amount);
                                    $agrAmtStr = $agAmt ? '₹' . convertToReadableFormatData($agAmt) : '';

                                    // Work Order Status
                                    $woStatus = ($project->work_order_issued == 1) ? 'Issued' : 'Pending';
                                    $woBadge = ($project->work_order_issued == 1) ? 'bg-success' : 'bg-danger';
                                    $woDate = !empty($project->work_order_issued_date) ? date('d-m-y', strtotime($project->work_order_issued_date)) : '-';
                                    ?>



                                    <div class="vendor-container tnd__wrapper" style="display: flex; flex-direction: column; gap: 4px;">
                                        <?php if ($vndStatus == 'Yes'): ?>
                                            <div class="tnd__card tnd__simple__card">
                                                <div class="tnd__simple__left">
                                                    <div class="tnd__icon blue-bg">
                                                        <i class="fa-solid fa-users"></i>
                                                    </div>
                                                    <div class="tnd__simple__content">
                                                        <h3>Vendor Onboarded</h3>
                                                    </div>
                                                </div>
                                                <div class="tnd__pill <?= $vndBadge ?>">
                                                    <?= $vndStatus ?>
                                                </div>
                                            </div>
                                            <div class="tnd__card tnd__company__card">
                                                <div class="tnd__company__left">
                                                    <div class="tnd__icon blue-bg">
                                                        <i class="fa-solid fa-helmet-safety"></i>
                                                    </div>
                                                    <div class="tnd__company__content">
                                                        <h3><?= $project->vendor_name ?></h3>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- 2. LOI SECTION -->
                                            <div class="tnd__card tnd__process__card">
                                                <div class="tnd__process__left">
                                                    <div class="tnd__icon green-bg">
                                                        <i class="fa-regular fa-file-lines"></i>
                                                    </div>
                                                    <div class="tnd__process__content">
                                                        <h3>LOI Issued</h3>
                                                        <div class="tnd__date mb-0"> <?= $loiDate ?> </div>
                                                    </div>
                                                </div>
                                                <div class="tnd__pill <?= $loiBadge ?>">
                                                    <?= $loiStatus ?>
                                                </div>
                                            </div>
                                            <!-- 3. AGREEMENT SECTION -->
                                            <div class="tnd__card tnd__process__card">

                                                <div class="tnd__process__left">
                                                    <div class="tnd__icon purple-bg">
                                                        <i class="fa-solid fa-signature"></i>
                                                    </div>
                                                    <div class="tnd__process__content">
                                                        <h3>Agreement Signed</h3>
                                                        <div class="tnd__date"><?= $agrDate ?> </div>
                                                        <?php if ($agrAmtStr): ?>
                                                            <div class="tnd__amount"><?= $agrAmtStr ?> </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="tnd__pill <?= $agrBadge ?>">
                                                    <?= $agrStatus ?>
                                                </div>
                                            </div>


                                            <!-- 4. WORK ORDER SECTION -->
                                            <div class="tnd__card tnd__process__card">

                                                <div class="tnd__process__left">

                                                    <div class="tnd__icon blue-bg">
                                                        <i class="fa-regular fa-clipboard"></i>
                                                    </div>

                                                    <div class="tnd__process__content">

                                                        <h3>Work Order</h3>

                                                        <div class="tnd__date"><?= $woDate ?></div>

                                                    </div>

                                                </div>

                                                <div class="tnd__pill <?= $woBadge ?>">
                                                    <?= $woStatus ?>
                                                </div>

                                            </div>


                                        <?php else: ?>
                                            <!-- Remark if Vendor is No -->
                                            <?php if (!empty($project->vender_onboard_no_remark)): ?>
                                                <div class="tnd__card tnd__remark__card">
                                                    <div class="tnd__remark__icon">
                                                        <i class="fa-solid fa-circle-exclamation"></i>
                                                    </div>
                                                    <div class="tnd__remark__content">
                                                        <h4>Remark</h4>
                                                        <p>
                                                            <?= $project->vender_onboard_no_remark ?>
                                                        </p>
                                                    </div>
                                                </div>

                                            <?php endif; ?>
                                        <?php endif; ?>

                                    </div>

                                </div>
                            </td>

                            <!-- 8. Stage 4: Readiness -->
                            <td>
                                <div class="super-cell">
                                    <div class="sub-item" style="flex-direction:column; align-items:flex-start; gap:4px;">
                                        <div style="display:flex; justify-content:space-between; width:100%;">
                                            <span class="sub-label">Project Plan</span>
                                            <span class="badge <?= getModernBadgeClass($project->is_projectPlan) ?>"><?= $project->is_projectPlan ?></span>
                                        </div>
                                        <?php if ($project->is_projectPlan == 'Yes'): ?>
                                            <div class="micro-text" style="display:flex; justify-content:space-between; width:100%;">
                                                <span>Tasks: <b><?= $project->total_tasks ?></b></span>
                                                <span>Activities: <b><?= $project->total_activities ?></b></span>
                                            </div>
                                            <a target="_blank" href="<?= base_url('Dashboard/downloadProjectPlanView/' . encrypt($pID)); ?>" style="font-size:10px; color:var(--info); text-decoration:none;"><i class="fas fa-download"></i> Project Plan</a>
                                        <?php endif; ?>
                                    </div>

                                    <?php
                                    $ddStatus = get_design_drawing_summary($pID);
                                    $ddText = '-';
                                    $ddClass = 'Not Updated';
                                    if ($ddStatus->total_drawings == 0 && ($project->work_order_issued == '' || $project->work_order_issued == 0)) {
                                        $ddClass = 'Not Applicable';
                                        $ddText = 'N/A';
                                    } else if ($ddStatus->total_drawings == 0) {
                                        $ddClass = 'Not Updated';
                                    } elseif ($ddStatus->status_counts['Approved'] == $ddStatus->total_drawings) {
                                        $ddClass = 'Approved';
                                        $ddText = $ddStatus->status_counts['Approved'] . '/' . $ddStatus->total_drawings . ' Appr';
                                    } elseif ($ddStatus->status_counts['Approved'] > 0) {
                                        $ddClass = 'In-Progress';
                                        $ddText = $ddStatus->status_counts['Approved'] . '/' . $ddStatus->total_drawings . ' Appr';
                                    } elseif ($ddStatus->status_counts['Submitted'] > 0) {
                                        $ddClass = 'Pending';
                                        $ddText = $ddStatus->status_counts['Submitted'] . ' Submitted';
                                    }
                                    ?>
                                    <div class="sub-item row-mode " data-projectid="<?= $pID ?>" data-title_label="Design/Drawing List" data-toggle="modal" data-target="#dynamicModal" data-ddstatustype="Submitted">
                                        <span class="sub-label">Design/Drawings</span>
                                        <span class="badge <?= getModernBadgeClass($ddClass) ?>" title="<?= $ddText ?>"><?= $ddClass ?></span>
                                    </div>

                                    <?php $nocData = getProjectNocStatusCount($pID); ?>
                                    <div class="sub-item row-mode viewNocDetail " data-projectid="<?= $pID ?>" data-status="1" data-title_label="Completed NOCs">
                                        <span class="sub-label">NOCs (P/C/T)</span>
                                        <span style="font-size:12px;"><span class="text-red"><?= $nocData['pending'] ?? 0 ?></span> / <span class="text-green"><?= $nocData['completed'] ?? 0 ?></span> / <?= $nocData['total'] ?? 0 ?></span>
                                    </div>

                                    <div class="sub-item row-mode">
                                        <span class="sub-label">KML Uploads</span>
                                        <span style="font-size:12px; color:var(--text-main);"><?= (isset($project->kml_uploads) && $project->kml_uploads > 0) ? $project->kml_uploads : '0' ?></span>
                                    </div>
                                </div>
                            </td>

                            <!-- 9. Stage 5: Progress -->
                            <td>
                                <div class="super-cell">
                                    <?php
                                    $actPhys = isset($project->physical_progress) && $project->physical_progress !== '' ? $project->physical_progress : 0;
                                    $expPhys = isset($project->requiredPhysicalPercentage) && $project->requiredPhysicalPercentage !== '' ? $project->requiredPhysicalPercentage : 0;

                                    $actFin = !empty($project->financial_progress) ? $project->financial_progress : 0;
                                    $expFin = 100; // if you have expected fin, put here
                                    $fsDisbursed = !empty($project->fund_disbursed) ? convertToReadableFormatData($project->fund_disbursed) : '0.00';
                                    ?>
                                    <div style="background:rgba(255,255,255,0.02); padding:8px; border-radius:8px; border:1px solid rgba(255,255,255,0.04);">
                                        <span class="sub-label" style="margin-bottom:4px;">Physical Progress</span>
                                        <?= buildModernProgressBar($actPhys, $expPhys) ?>

                                        <div style="display:flex; justify-content:space-between; margin-bottom:4px; margin-top:12px;">
                                            <span class="sub-label">Financial Progress</span>
                                            <!-- <span style="font-size:10px; color:#10B981;">Disbursed: ₹<?= $fsDisbursed ?> Cr</span> -->
                                        </div>
                                        <?= buildModernProgressBar($actFin, $expFin) ?>

                                    </div>



                                    <div class="project__info__wrapper__list">
                                        <div class="project__info__wrapper__data bg__light__info">
                                            <span class="project__info__wrapper__label"><i class="fa-solid fa-indian-rupee-sign"></i> Disbursed Amount</span>
                                            <span class="project__info__wrapper__label__value">(₹ <?= $fsDisbursed ?> Cr)</span>
                                        </div>
                                        <?php
                                        $actualEnd = !empty($project->calculated_actual_end_date) ? $project->calculated_actual_end_date : '';
                                        $planEnd = !empty($project->calculated_expectedEndDateValue) ? $project->calculated_expectedEndDateValue : '';

                                        $pDateStr = $actualEnd ? date('d-m-Y', strtotime($actualEnd)) : 'N/A';
                                        $pDaysStr = $actualEnd ? getDaysBetween2Dates($actualEnd, date('Y-m-d')) : '-';

                                        $eDateStr = $planEnd ? date('d-m-Y', strtotime($planEnd)) : 'N/A';
                                        $eDaysStr = $planEnd ? getDaysBetween2Dates($planEnd, date('Y-m-d')) : '-';
                                        ?>
                                        <div class="project__info__wrapper__data bg__light__success">
                                            <span class="project__info__wrapper__label"><i class="fa-regular fa-calendar"></i> Planned</span>
                                            <span class="project__info__wrapper__label__value">
                                                <?= $eDateStr ?> <small>(<?= $pDaysStr ?>d)</small></span>
                                        </div>
                                        <div class="project__info__wrapper__data bg__light__purple">
                                            <span class="project__info__wrapper__label"><i class="fa-solid fa-flag-checkered"></i> Expected</span>
                                            <span class="project__info__wrapper__label__value"><?= $eDateStr ?> <small>(<?= $eDaysStr ?>d)</small></span>
                                        </div>
                                        <?php
                                        // $photoInfo = $project->photoInfo;
                                        $lPhotoD = $project->last_date;
                                        $tPhotos = $project->total_photos;
                                        $pDays = $lPhotoD ? getDaysBetween2Dates($lPhotoD, date('Y-m-d')) : '-';
                                        $pDStr = $lPhotoD ? date('d M Y', strtotime($lPhotoD)) : 'No uploads';
                                        ?>
                                        <div class="project__info__wrapper__data bg__light__warning viewPhotosBtn" data-projectid="<?= $pID ?>" data-title_label= "Photos & Videos">
                                            <span class="project__info__wrapper__label "><i class="fa-regular fa-images"></i> Photos</span>
                                            <span class="project__info__wrapper__label__value"><?= $tPhotos ?> <small class="<?= $pDays > 8 ? 'text-red' : 'text-muted' ?>">(<?= $pDStr ?>)</small></span>
                                        </div>
                                    </div>

                                </div>
                            </td>

                            <!-- 10. Stage 6: Field Activities -->
                            <td>
                                <div class="super-cell">
                                    <?php  ?>
                                    <div class="sub-item" style="flex-direction:column; align-items:flex-start;">
                                        <span class="sub-label viewManpowerBtn" data-projectid="<?= $pID ?>" data-title_label="Manpower/Machinery">Manpower/Machinery <span class="text-muted" style="font-size:9px;">(<?= !empty($project->last_manpower_date) ? date('d-m-Y', strtotime($project->last_manpower_date)) : 'N/A' ?>)</span></span>
                                        <?php if (!empty($project->total_manpower)): ?>
                                            <div style="font-size:12px; margin-top:4px;"><i class="fa-solid fa-users text-muted"><span>No. of Manpower</span></i> <?= $project->total_manpower ?> &nbsp;&nbsp; <i class="fa-solid fa-truck text-muted"></i><span>No. of Machinery</span> <?= $project->total_machinery ?></div>
                                        <?php else: ?>
                                            <span class="badge badge-danger" style="margin-top:4px;">No Data</span>
                                        <?php endif; ?>
                                    </div>

                                    <?php $insp = getProjectInspectionSummary($pID); ?>
                                    <div class="sub-item row-mode viewInspectionDetail " data-projectid="<?= $pID ?>" data-status="1">
                                        <span class="sub-label">Inspections (P/C)</span>
                                        <span style="font-size:12px;"><span class="text-red"><?= $insp['pending'] ?? 0 ?></span> / <span class="text-green"><?= $insp['completed'] ?? 0 ?></span></span>
                                    </div>

                                    <?php
                                    $bhoomiRecords = getProjectBhoomiRecords($pID, $this);
                                    $bpD = 'TBD';
                                    $bpS = 'Pending';
                                    $lpD = 'TBD';
                                    $lpS = 'Pending';
                                    if (!empty($bhoomiRecords)) {
                                        foreach ($bhoomiRecords as $rec) {
                                            if ($rec->event_type == 1) {
                                                $bpD = date('d-m-Y', strtotime($rec->event_date));
                                                $bpS = $rec->status == 2 ? 'Completed' : 'Pending';
                                            }
                                            if ($rec->event_type == 2) {
                                                $lpD = date('d-m-Y', strtotime($rec->event_date));
                                                $lpS = $rec->status == 2 ? 'Completed' : 'Pending';
                                            }
                                        }
                                    }
                                    ?>
                                    <div class="sub-item" style="flex-direction:column; align-items:flex-start; gap:6px;">
                                        <div style="display:flex; justify-content:space-between; width:100%; font-size:11px;">
                                            <span class="text-muted">Bhoomi:</span>
                                            <span><?= $bpD ?> <span class="<?= $bpS == 'Completed' ? 'text-green' : 'text-red' ?>">(<?= $bpS ?>)</span></span>
                                        </div>
                                        <div style="display:flex; justify-content:space-between; width:100%; font-size:11px;">
                                            <span class="text-muted">Lokarpan:</span>
                                            <span><?= $lpD ?> <span class="<?= $lpS == 'Completed' ? 'text-green' : 'text-red' ?>">(<?= $lpS ?>)</span></span>
                                        </div>
                                    </div>
                                </div>
                            </td>


                            <td>
                                <ul class="project__summary__wrapper">
                                    <li>
                                        <div class="super-cell remark__wrapper__data">
                                            <?php if (!empty($projectRemark) && !empty($projectRemark->project_remark)): ?>
                                                <div class="truncate-remark" title="<?= htmlspecialchars($projectRemark->project_remark) ?>">
                                                    <b>Latest Remark:</b> <?= nl2br($projectRemark->project_remark) ?>
                                                </div>
                                                <?php if (!empty($projectRemark->created_by)): ?>
                                                    <div class="author-dt-info">
                                                        <span class="auth-name"><i class="fa fa-user"></i><?= $projectRemark->created_by_name ?></span>
                                                        <span class="auth-date"> <i class="fa fa-calendar-alt"></i><?= date('d-m-Y', strtotime($projectRemark->created_date)) ?></span>
                                                    </div>
                                                <?php endif; ?>
                                                <div class="table-toolbar-btn">
                                                    <span class="viewAllRemarkBtn view-all-btn" data-projectid="<?= $pID ?>" data-toggle="modal" data-target="#dynamicModal">
                                                        <i class="fas fa-eye"></i> View All
                                                    </span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </li>
                                    <li>
                                        <?php
                                        $upDate = !empty($project->updated_on) ? date('d-m-Y H:i', strtotime($project->updated_on)) : 'No Update';
                                        $upDays = !empty($project->updated_on) ? getDaysBetween2Dates($project->updated_on, date('Y-m-d')) : '-';
                                        ?>
                                        <div class="project__info__wrapper__list">
                                            <div class="project__info__wrapper__data full-width bg__light__info">
                                                <span class="project__info__wrapper__label"><i class="fa-regular fa-clock"></i> Last Updated Date</span>
                                                <span class="project__info__wrapper__label__value"><?= $upDate ?></span>
                                            </div>
                                            <div class="project__info__wrapper__data full-width bg__light__success">
                                                <span class="project__info__wrapper__label"><i class="fa-solid fa-calendar-check"></i> Last Updated Days</span>
                                                <?php if ($upDays !== '-'): ?>
                                                    <span class="project__info__wrapper__label__value  <?= $upDays > 8 ? 'text-red' : 'text-green' ?>"><?= $upDays ?> Days ago</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </li>
                                </ul>

                            </td>
                        </tr>
                <?php
                        $i++;
                    } // endforeach
                } // endif
                ?>
            </tbody>
        </table>
    </div>
</div>