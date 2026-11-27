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

    <div class="md-section-title"><i class="fas fa-chart-line"></i> Physical Progress</div>
    <div class="md-card md-grid md-progress-summary">
        <?php $progressIndex = 0;
        foreach ($physical_progress as $label => $count): ?>
            <div class="md-progress-cell md-clickable <?= $progressTones[$progressIndex] ?>" onclick="handleListPopup('<?= $progressPopupTypes[$progressIndex] ?>', this)" data-card_title="Physical Progress: <?= html_escape($label) ?>"><strong><?= (int)$count ?></strong><span><?= html_escape($label) ?></span></div>
            <?php $progressIndex++; ?>
        <?php endforeach; ?>
    </div>

    <div class="md-section-title"><i class="fas fa-chart-column"></i> Delayed Projects</div>
    <div class="md-card md-table-card md-delay-card">
        <div class="md-table-heading md-delay-heading">
            <div class="md-delay-heading-copy">
                <span class="md-delay-eyebrow"><i class="fas fa-triangle-exclamation"></i> Portfolio attention</span>
                <strong class="md-delay-count-label" data-preview="<?= $delayedProjectPreviewCount ?>" data-total="<?= $delayedProjectTotal ?>">Top <?= $delayedProjectPreviewCount ?> of <?= $delayedProjectTotal ?> delayed projects</strong>
                <small>Projects with actual progress behind the approved plan</small>
            </div>
            <div class="md-progress-legend" aria-label="Progress bar legend">
                <span><i class="md-legend-swatch planned"></i> Planned</span>
                <span><i class="md-legend-swatch actual"></i> Actual</span>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table md-delay-table">
                <thead>
                    <tr>
                        <th style="width:27%">Project</th>
                        <th style="width:23%">Physical Progress</th>
                        <th style="width:12%">Plan → Actual</th>
                        <th style="width:8%">Gap</th>
                        <th style="width:10%">Delay in Days</th>
                        <th style="width:20%">Delay Remark</th>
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
                                    <div class="md-progress-track">
                                        <div class="md-progress-plan" style="width:<?= $planned ?>%"></div>
                                    </div>
                                    <div class="md-progress-track">
                                        <div class="md-progress-actual" style="width:<?= $actual ?>%"></div>
                                    </div>
                                </td>
                                <td><?= $formatDecimal($planned) ?>% → <?= $formatDecimal($actual) ?>%</td>
                                <td><span class="md-gap md-gap-<?= $severity ?>">−<?= $formatDecimal($project->progress_gap) ?> pts</span></td>
                                <td><span class="md-delay-days md-delay-days-<?= $severity ?>"><?= $project->delay_days !== null ? (int)$project->delay_days . ' days' : '-' ?></span></td>
                                <td style="min-width:220px; white-space:normal; overflow-wrap:anywhere"><?= !empty($project->delay_remark) ? nl2br(html_escape($project->delay_remark)) : '-' ?></td>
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



    <style>
        .md-overview .md-performance-kpis {
            grid-template-columns: repeat(6, minmax(0, 1fr));
        }

        @media (max-width: 1199px) {
            .md-overview .md-performance-kpis {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 767px) {
            .md-overview .md-performance-kpis {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
    </style>
    <div class="md-section-title"><i class="fas fa-arrow-trend-up"></i> Key Performance Indicators</div>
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

    <div class="md-section-title"><i class="fas fa-list-check"></i> Pre-Implementation Delay - Stage-wise SLA</div>
    <div class="md-card md-table-card md-sla-card">
        <div class="table-responsive">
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
                            <tr>
                                <td>
                                    <button type="button" class="md-sla-stage-link" onclick="handleListPopup('<?= html_escape($stage['popup']) ?>', this)" data-card_title="<?= html_escape($stage['label']) ?>">
                                        <?= $index + 1 ?>. <?= html_escape($stage['label']) ?>
                                    </button>
                                </td>
                                <td><?= $slaDays ?></td>
                                <td class="<?= $isBreached ? 'md-sla-danger' : 'md-sla-success' ?>">
                                    <?= $avgDays !== null ? $avgDays : '-' ?>
                                    <?php if ($missingDates > 0): ?><span class="md-data-warning" title="<?= $missingDates ?> current project(s) have missing or invalid stage dates"><i class="fas fa-triangle-exclamation"></i></span><?php endif; ?>
                                </td>
                                <td>
                                    <div class="md-sla-track">
                                        <div class="md-sla-fill <?= $isBreached ? 'breached' : '' ?>" style="width:<?= $averageWidth ?>%"></div>
                                        <span class="md-sla-marker" style="left:<?= $slaMarker ?>%"></span>
                                    </div>
                                </td>
                                <td><?= (int)$stage['projects_now'] ?></td>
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

    <div class="md-section-title"><i class="fas fa-layer-group"></i> Department-wise Delay & Progress</div>
    <div class="md-grid md-departments">
        <?php if (!empty($department_summary)): foreach ($department_summary as $department):
                $departmentProgress = round(min(100, max(0, (float)$department->physical_progress)), 2); ?>
            <div class="md-card md-department md-clickable" data-department-id="<?= (int)$department->department_id ?>" data-card-title="<?= html_escape($department->department_name ?: 'Department not assigned') ?> Projects" onclick="handleDepartmentProjectList(this)">
                    <div class="md-department-title"><span><i class="fas fa-building"></i></span>
                        <h4><?= html_escape($department->department_name ?: 'Department not assigned') ?></h4>
                    </div>
                    <div class="md-dept-meta"><span>Projects <strong><?= (int)$department->total_projects ?></strong></span><span>Cost <strong>₹<?= $formatDecimal($department->total_cost) ?> Cr</strong></span></div>
                    <div class="md-dept-status <?= (int)$department->delayed_projects > 0 ? 'has-delay' : '' ?>"><?= (int)$department->delayed_projects > 0 ? (int)$department->delayed_projects . ' delayed' : 'No delay' ?></div>
                    <div class="md-dept-meta"><span>Physical progress</span><strong><?= $formatDecimal($department->physical_progress) ?>%</strong></div>
                    <div class="md-dept-progress"><span style="width:<?= $departmentProgress ?>%"></span></div>
                </div>
            <?php endforeach;
        else: ?>
            <div class="md-card md-department">No department data found for the selected filters.</div>
        <?php endif; ?>
    </div>
</div>