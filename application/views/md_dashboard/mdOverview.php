<?php
$delayed_projects = isset($delayed_projects) && is_array($delayed_projects) ? $delayed_projects : [];
$physical_progress = isset($physical_progress) && is_array($physical_progress) ? $physical_progress : [];
$performance_kpis = isset($performance_kpis) && is_array($performance_kpis) ? $performance_kpis : [];
$department_summary = isset($department_summary) && is_array($department_summary) ? $department_summary : [];
$pre_implementation_sla = isset($pre_implementation_sla) && is_array($pre_implementation_sla) ? $pre_implementation_sla : [];
$lifecycle = isset($lifecycle) && is_array($lifecycle) ? $lifecycle : [];
$totalProjects = (int)($overview->total_projects ?? 0);
$totalCost = (float)($overview->total_cost ?? 0);
$delayedProjectsCount = (int)($overview->delayed_projects ?? 0);
$valueAtRisk = (float)($overview->value_at_risk ?? 0);
$plannedProgress = (float)($overview->planned_progress ?? 0);
$actualProgress = (float)($overview->actual_progress ?? 0);
$delayedProjectTotal = count($delayed_projects);
$delayedProjectPreviewCount = min(5, $delayedProjectTotal);
$delayPercentage = $totalProjects > 0 ? round(($delayedProjectsCount / $totalProjects) * 100) : 0;
$riskPercentage = $totalCost > 0 ? round(($valueAtRisk / $totalCost) * 100) : 0;
$progressGap = max(0, round($plannedProgress - $actualProgress, 2));
$formatDecimal = static function ($value) {
    $formattedValue = formatNumberIntl((float)$value);
    return $formattedValue === '' ? '0' : $formattedValue;
};

$lifecycleCards = [
    ['key' => 'under_dpr', 'popup' => 'underDpr', 'label' => 'Under DPR', 'icon' => 'fa-file-alt', 'tone' => 'grey'],
    ['key' => 'under_tendering', 'popup' => 'underTendering', 'label' => 'Under Tendering', 'icon' => 'fa-gavel', 'tone' => 'orange'],
    ['key' => 'work_order_issued', 'popup' => 'woIssued', 'label' => 'Work Order Issued', 'icon' => 'fa-file-signature', 'tone' => 'blue'],
    ['key' => 'pending_to_start', 'popup' => 'pendingToStart', 'label' => 'Pending To Start', 'icon' => 'fa-pause', 'tone' => 'red'],
    ['key' => 'under_execution', 'popup' => 'IMPLEMENTSTARTEDYes', 'label' => 'Under Execution', 'icon' => 'fa-play', 'tone' => 'yellow'],
    ['key' => 'completed', 'popup' => 'completed', 'label' => 'Completed', 'icon' => 'fa-flag-checkered', 'tone' => 'green'],
];

$progressTones = ['danger', 'pale', 'mint', 'lime', 'leaf', 'forest', 'deep'];
$progressPopupTypes = ['no_progress', 'progress_1_10', 'progress_11_25', 'progress_26_50', 'progress_51_75', 'progress_above_75', 'progress_100'];
?>

<div class="md-overview">
    <div class="md-grid md-kpis">
        <div class="md-card md-kpi md-kpi-projects md-clickable" onclick="handleListPopup('project', this)" data-card_title="Projects">
            <div class="md-kpi-icon"><i class="fas fa-folder"></i></div>
            <div>
                <p class="md-label">Total Projects</p>
                <p class="md-value"><?= $totalProjects ?></p>
                <p class="md-subtext">Active projects in your scope</p>
            </div><i class="fas fa-arrow-up-right-from-square md-kpi-action"></i>
        </div>
        <div class="md-card md-kpi md-kpi-cost md-clickable" onclick="handleListPopup('project', this)" data-card_title="Project Amounts">
            <div class="md-kpi-icon"><i class="fas fa-indian-rupee-sign"></i></div>
            <div>
                <p class="md-label">Total Cost</p>
                <p class="md-value">₹<?= $formatDecimal($totalCost) ?> Cr</p>
                <p class="md-subtext">Allocated project cost</p>
            </div><i class="fas fa-arrow-up-right-from-square md-kpi-action"></i>
        </div>
        <div class="md-card md-kpi md-kpi-delayed md-clickable" onclick="handleListPopup('delayedProjects', this)" data-card_title="Delayed Projects">
            <div class="md-kpi-icon"><i class="fas fa-triangle-exclamation"></i></div>
            <div>
                <p class="md-label">Delayed Projects</p>
                <p class="md-value"><?= $delayedProjectsCount ?></p>
                <p class="md-subtext"><?= $delayPercentage ?>% behind planned progress</p>
            </div><i class="fas fa-arrow-up-right-from-square md-kpi-action"></i>
        </div>
        <div class="md-card md-kpi md-kpi-risk md-clickable" onclick="handleListPopup('delayedProjects', this)" data-card_title="Value At Risk">
            <div class="md-kpi-icon"><i class="fas fa-shield-halved"></i></div>
            <div>
                <p class="md-label">Value At Risk</p>
                <p class="md-value">₹<?= $formatDecimal($valueAtRisk) ?> Cr</p>
                <p class="md-subtext"><?= $riskPercentage ?>% of cost is in delayed projects</p>
            </div><i class="fas fa-arrow-up-right-from-square md-kpi-action"></i>
        </div>
    </div>

    <div class="md-grid md-lifecycle">
        <?php foreach ($lifecycleCards as $stageIndex => $card): $stage = $lifecycle[$card['key']] ?? null; ?>
            <div class="md-card md-stage md-clickable <?= $card['tone'] ?>" onclick="handleListPopup('<?= $card['popup'] ?>', this)" data-card_title="<?= html_escape($card['label']) ?>" data-step="<?= $stageIndex + 1 ?>">
                <div class="md-stage-icon"><i class="fas <?= $card['icon'] ?>"></i></div>
                <p class="md-value"><?= (int)($stage->project_count ?? 0) ?></p>
                <p class="md-label"><?= html_escape($card['label']) ?></p>
                <p class="md-subtext">₹<?= $formatDecimal(((float)($stage->amount ?? 0)) / 10000000) ?> Cr</p>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="md-card md-physical-progress-card" aria-labelledby="mdPhysicalProgressTitle">
        <div class="md-physical-progress-header">
            <i class="fas fa-chart-line md-physical-progress-icon" aria-hidden="true"></i>
            <div>
                <h2 class="md-physical-progress-title" id="mdPhysicalProgressTitle">Physical Progress</h2>
            </div>
        </div>
        <div class="md-grid md-progress-summary">
            <?php if (!empty($physical_progress)): ?>
                <?php $progressIndex = 0;
                foreach ($physical_progress as $label => $count): ?>
                    <button type="button" class="md-progress-cell md-clickable <?= $progressTones[$progressIndex] ?>" onclick="handleListPopup('<?= $progressPopupTypes[$progressIndex] ?>', this)" data-card_title="Physical Progress: <?= html_escape($label) ?>">
                        <i class="fas <?= $progressIndex === 0 ? 'fa-times' : ($progressIndex === 6 ? 'fa-check' : 'fa-chart-pie') ?> md-progress-status" aria-hidden="true"></i>
                        <strong><?= (int)$count ?></strong>
                        <span><?= html_escape($label) ?></span>
                        <i class="md-progress-range-track" aria-hidden="true"></i>
                    </button>
                    <?php $progressIndex++; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="md-progress-empty" role="status">Physical progress data is not available.</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="md-card md-physical-progress-card md-table-card md-delay-card" aria-labelledby="mdDelayedProjectsTitle">
        <div class="md-physical-progress-header md-delay-panel-header">
            <i class="fas fa-chart-column md-physical-progress-icon" aria-hidden="true"></i>
            <div class="md-delay-panel-copy">
                <h2 class="md-physical-progress-title" id="mdDelayedProjectsTitle">Delayed Projects</h2>
            </div>
            <span class="md-delay-attention"><i class="fas fa-triangle-exclamation" aria-hidden="true"></i> Portfolio attention</span>
        </div>
        <div class="md-delay-toolbar">
            <strong class="md-delay-count-label" data-preview="<?= $delayedProjectPreviewCount ?>" data-total="<?= $delayedProjectTotal ?>">Top <?= $delayedProjectPreviewCount ?> of <?= $delayedProjectTotal ?> delayed projects</strong>
            <div class="md-progress-legend" aria-label="Progress bar legend">
                <span><i class="md-legend-swatch planned" aria-hidden="true"></i> Planned</span>
                <span><i class="md-legend-swatch actual" aria-hidden="true"></i> Actual</span>
            </div>
        </div>
        <div class="table-responsive md-delay-table-wrap" role="region" aria-label="Delayed projects table, scroll horizontally to view all columns" tabindex="0">
            <table class="table md-delay-table">
                <thead>
                    <tr>
                        <th scope="col" class="md-delay-col-project">Project</th>
                        <th scope="col" class="md-delay-col-progress">Physical Progress</th>
                        <th scope="col" class="md-delay-col-comparison">Plan → Actual</th>
                        <th scope="col" class="md-delay-col-gap">Gap</th>
                        <th scope="col" class="md-delay-col-days">Delay in Days</th>
                        <th scope="col" class="md-delay-col-remark">Delay Remark</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($delayed_projects)): foreach ($delayed_projects as $projectIndex => $project):
                            $planned = round(min(100, max(0, (float)$project->planned_progress)), 2);
                            $actual = round(min(100, max(0, (float)$project->actual_progress)), 2);
                            $gap = (float)$project->progress_gap;
                            $severity = $gap > 30 ? 'critical' : ($gap > 10 ? 'high' : 'moderate'); ?>
                            <tr class="md-delay-row md-delay-row-<?= $severity ?> <?= $projectIndex >= 5 ? 'md-delayed-extra' : '' ?>" <?= $projectIndex >= 5 ? 'hidden' : '' ?>>
                                <td>
                                    <div class="md-project-cell"><span class="md-project-rank"><?= $projectIndex + 1 ?></span>
                                        <div>
                                            <a class="md-project-name" href="<?= base_url('Dashboard/downloadProjectPlanView/' . encrypt($project->project_id)) ?>" target="_blank" rel="noopener noreferrer"><?= html_escape($project->project_title) ?></a>
                                            <div class="md-project-dept"><?= html_escape($project->department_name ?: 'Department not assigned') ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="md-delay-progress-line">
                                        <span>Plan</span>
                                        <div class="md-progress-track" role="progressbar" aria-label="Planned progress" aria-valuenow="<?= $planned ?>" aria-valuemin="0" aria-valuemax="100">
                                            <div class="md-progress-plan" style="width:<?= $planned ?>%"></div>
                                        </div>
                                    </div>
                                    <div class="md-delay-progress-line">
                                        <span>Actual</span>
                                        <div class="md-progress-track" role="progressbar" aria-label="Actual progress" aria-valuenow="<?= $actual ?>" aria-valuemin="0" aria-valuemax="100">
                                            <div class="md-progress-actual" style="width:<?= $actual ?>%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td><div class="md-delay-comparison"><span><?= $formatDecimal($planned) ?>%</span><i class="fas fa-arrow-right" aria-hidden="true"></i><strong><?= $formatDecimal($actual) ?>%</strong></div></td>
                                <td><span class="md-gap md-gap-<?= $severity ?>">−<?= $formatDecimal($project->progress_gap) ?> pts</span><small class="md-gap-severity"><?= ucfirst($severity) ?></small></td>
                                <td><span class="md-delay-days md-delay-days-<?= $severity ?>"><i class="fas fa-clock" aria-hidden="true"></i><?= $project->delay_days !== null ? (int)$project->delay_days . ' days' : '-' ?></span></td>
                                <td class="md-delay-remark"><?= !empty($project->delay_remark) ? nl2br(html_escape($project->delay_remark)) : '-' ?></td>
                            </tr>
                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4">No delayed projects found for the selected filters.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if ($delayedProjectTotal > 5): ?>
            <div class="md-table-actions">
                <button type="button" class="md-view-all-btn" data-total="<?= $delayedProjectTotal ?>" aria-expanded="false" onclick="toggleDelayedProjects(this)">
                    <span>View all <?= $delayedProjectTotal ?> delayed projects</span><i class="fas fa-arrow-down" aria-hidden="true"></i>
                </button>
            </div>
        <?php endif; ?>
    </div>


 
    <div class="md-card md-physical-progress-card md-performance-section" aria-labelledby="mdPerformanceTitle">
        <div class="md-physical-progress-header">
            <i class="fas fa-arrow-trend-up md-physical-progress-icon" aria-hidden="true"></i>
            <div>
                <h2 class="md-physical-progress-title" id="mdPerformanceTitle">Key Performance Indicators</h2>
            </div>
        </div>
        <div class="md-grid md-performance md-performance-kpis">
            <div class="md-card md-performance-card md-performance-plan">
                <div class="md-performance-icon"><i class="fas fa-chart-simple"></i></div>
                <div>
                    <p class="md-label">Work Done vs Plan</p>
                    <p class="md-value"><?= $formatDecimal($actualProgress) ?>% <small>vs <?= $formatDecimal($plannedProgress) ?>%</small></p>
                    <p class="md-subtext"><?= $formatDecimal($progressGap) ?> points behind plan</p>
                </div>
            </div>
            <div class="md-card md-performance-card md-performance-schedule">
                <div class="md-performance-icon"><i class="fas fa-calendar-check"></i></div>
                <div>
                    <p class="md-label">Projects On Schedule</p>
                    <p class="md-value"><?= (int)($performance_kpis['on_schedule_count'] ?? 0) ?> <small>of <?= (int)($performance_kpis['execution_count'] ?? 0) ?></small></p>
                    <p class="md-subtext"><?= (int)($performance_kpis['on_schedule_percent'] ?? 0) ?>% at or ahead of plan</p>
                </div>
            </div>
            <div class="md-card md-performance-card md-performance-risk">
                <div class="md-performance-icon"><i class="fas fa-file-contract"></i></div>
                <div>
                    <p class="md-label">Budget Contracted</p>
                    <p class="md-value">₹<?= $formatDecimal($performance_kpis['contracted_crore'] ?? 0) ?> <small>Cr</small></p>
                    <p class="md-subtext">of ₹<?= $formatDecimal($totalCost) ?> Cr budget · <?= (int)($performance_kpis['contracted_percent'] ?? 0) ?>%</p>
                </div>
            </div>
            <div class="md-card md-performance-card md-performance-payments">
                <div class="md-performance-icon"><i class="fas fa-money-bill-transfer"></i></div>
                <div>
                    <p class="md-label">Payments Released</p>
                    <p class="md-value">₹<?= $formatDecimal($performance_kpis['released_crore'] ?? 0) ?> <small>Cr</small></p>
                    <p class="md-subtext">₹<?= $formatDecimal($performance_kpis['released_this_month_crore'] ?? 0) ?> Cr this month · <?= (int)($performance_kpis['released_percent'] ?? 0) ?>% of contract</p>
                </div>
            </div>
            <div class="md-card md-performance-card md-performance-delay">
                <div class="md-performance-icon"><i class="fas fa-calendar-plus"></i></div>
                <div>
                    <p class="md-label">Delay Added This Month</p>
                    <p class="md-value">+<?= (int)($performance_kpis['delay_added_days'] ?? 0) ?> <small>days</small></p>
                    <p class="md-subtext">Across <?= (int)($performance_kpis['projects_slipped_further'] ?? 0) ?> projects slipped further</p>
                </div>
            </div>
            <div class="md-card md-performance-card md-performance-completion">
                <div class="md-performance-icon"><i class="fas fa-flag-checkered"></i></div>
                <div>
                    <p class="md-label">Completions Due in 90 Days</p>
                    <p class="md-value"><?= (int)($performance_kpis['due_project_count'] ?? 0) ?></p>
                    <p class="md-subtext"><?= (int)($performance_kpis['likely_to_slip_count'] ?? 0) ?> likely to slip<?php if (!empty($performance_kpis['due_project_names'])): ?> · <?= html_escape(implode(', ', $performance_kpis['due_project_names'])) ?><?php endif; ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="md-card md-physical-progress-card md-table-card md-sla-card" aria-labelledby="mdSlaTitle">
        <div class="md-physical-progress-header md-sla-header">
            <i class="fas fa-list-check md-physical-progress-icon" aria-hidden="true"></i>
            <div class="md-sla-heading-copy">
                <h2 class="md-physical-progress-title" id="mdSlaTitle">Pre-Implementation Delay - Stage-wise SLA</h2>
            </div>
            <div class="md-sla-legend">
                <span><span class="md-sla-legend-swatch" aria-hidden="true"></span>Within SLA</span>
                <span><span class="md-sla-legend-swatch breached" aria-hidden="true"></span>Over SLA</span>
                <span><span class="md-sla-legend-target" aria-hidden="true"></span>SLA target</span>
            </div>
        </div>
        <div class="table-responsive md-sla-table-wrap">
            <table class="table md-sla-table">
                <thead>
                    <tr>
                        <th>Stage</th>
                        <th>SLA (days)</th>
                        <th>Avg days taken</th>
                        <th>Avg time vs SLA</th>
                        <th>Projects now at stage</th>
                        <th>SLA breached</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($pre_implementation_sla)):

                        foreach ($pre_implementation_sla as $index => $stage):
                            $slaDays = (int)$stage['sla_days'];
                            $avgDays = $stage['avg_days'] !== null ? (int)$stage['avg_days'] : null;
                            $barScale = max(1, (int)ceil($slaDays * 1.2), (int)$avgDays);
                            $averageWidth = $avgDays !== null ? min(100, round(($avgDays / $barScale) * 100, 2)) : 0;
                            $slaMarker = min(100, round(($slaDays / $barScale) * 100, 2));
                            $isBreached = $avgDays !== null && $avgDays > $slaDays;
                            $missingDates = (int)$stage['missing_dates']; ?>
                            <tr class="<?= $isBreached ? 'md-sla-row-breached' : '' ?>">
                                <td>
                                    <button type="button" class="md-sla-stage-link" onclick="handleListPopup('<?= html_escape($stage['popup']) ?>', this)" data-card_title="<?= html_escape($stage['label']) ?>">
                                        <span class="md-sla-step"><?= $index + 1 ?></span>
                                        <?= html_escape($stage['label']) ?>
                                    </button>
                                </td>
                                <td><span class="md-sla-target"><?= $slaDays ?></span></td>
                                <td class="<?= $isBreached ? 'md-sla-danger' : 'md-sla-success' ?>">
                                    <?= $avgDays !== null ? $avgDays : '-' ?>
                                    <?php if ($missingDates > 0): ?><span class="md-data-warning" title="<?= $missingDates ?> current project(s) have missing or invalid stage dates"><i class="fas fa-triangle-exclamation"></i></span><?php endif; ?>
                                </td>
                                <td>
                                    <div class="md-sla-track" title="SLA target: <?= $slaDays ?> days; average: <?= $avgDays !== null ? $avgDays . ' days' : 'Not available' ?>">
                                        <div class="md-sla-fill <?= $isBreached ? 'breached' : '' ?>" style="width:<?= $averageWidth ?>%"></div>
                                        <span class="md-sla-marker" style="left:<?= $slaMarker ?>%"></span>
                                    </div>
                                </td>
                                <td><span class="md-sla-project-count"><?= (int)$stage['projects_now'] ?></span></td>
                                <td><span class="md-sla-count <?= (int)$stage['sla_breached'] > 0 ? 'breached' : '' ?>"><?= (int)$stage['sla_breached'] ?></span></td>
                            </tr>
                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4">No pre-implementation data found for the selected filters.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="md-card md-physical-progress-card md-departments-section" aria-labelledby="mdDepartmentsTitle">
        <div class="md-physical-progress-header">
            <i class="fas fa-layer-group md-physical-progress-icon" aria-hidden="true"></i>
            <div>
                <h2 class="md-physical-progress-title" id="mdDepartmentsTitle">Department-wise Delay &amp; Progress</h2>
            </div>
        </div>
        <div class="md-grid md-departments">
            <?php if (!empty($department_summary)): foreach ($department_summary as $department):
                    $departmentProgress = round(min(100, max(0, (float)$department->physical_progress)), 2); ?>
                <div class="md-card md-department md-clickable <?= (int)$department->delayed_projects > 0 ? 'md-department-delayed' : '' ?>" role="button" tabindex="0" data-department-id="<?= (int)$department->department_id ?>" data-card-title="<?= html_escape($department->department_name ?: 'Department not assigned') ?> Projects" onclick="handleDepartmentProjectList(this)" onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); this.click(); }">
                    <div class="md-department-title">
                        <span><i class="fas fa-building" aria-hidden="true"></i></span>
                        <h4><?= html_escape($department->department_name ?: 'Department not assigned') ?></h4>
                        <i class="fas fa-arrow-right md-department-open" aria-hidden="true"></i>
                    </div>
                    <div class="md-dept-stats">
                        <div><span>Projects</span><strong><?= (int)$department->total_projects ?></strong></div>
                        <div><span>Project Cost</span><strong>₹<?= $formatDecimal($department->total_cost) ?> <small>Cr</small></strong></div>
                    </div>
                    <div class="md-dept-status <?= (int)$department->delayed_projects > 0 ? 'has-delay' : '' ?>">
                        <i class="fas <?= (int)$department->delayed_projects > 0 ? 'fa-exclamation-circle' : 'fa-check-circle' ?>" aria-hidden="true"></i>
                        <?= (int)$department->delayed_projects > 0 ? (int)$department->delayed_projects . ' delayed' : 'No delay' ?>
                    </div>
                    <div class="md-dept-meta"><span>Physical progress</span><strong><?= $formatDecimal($department->physical_progress) ?>%</strong></div>
                    <div class="md-dept-progress" role="progressbar" aria-label="Physical progress" aria-valuenow="<?= $departmentProgress ?>" aria-valuemin="0" aria-valuemax="100"><span style="width:<?= $departmentProgress ?>%"></span></div>
                </div>
            <?php endforeach;
            else: ?>
                <div class="md-departments-empty" role="status">No department data found for the selected filters.</div>
            <?php endif; ?>
        </div>
    </div>
</div>