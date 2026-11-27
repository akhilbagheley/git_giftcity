<?php
/*
 * AJAX PARTIAL – loaded into #pdmDetail by ProjectDelayMonitring/projectDetailAjax.
 * Variables: $project (decorated row), $plan (rows, total_days, today_pct),
 *            $timeline (contract, plan, progress, actual_progress, expected_progress, delay_days, revised_end)
 */
$pdmStatus = [
  'track'   => ['On Track', 'pdm-badge--track'],
  'delayed' => ['Delayed', 'pdm-badge--delayed'],
  'pending' => ['Reason Pending', 'pdm-badge--pending'],
];

// same colours as the GPProjectPlan Gantt
$stateMap = [
  'on_time'           => ['ON TIME', '#0E7C6B'],
  'at_risk'           => ['AT RISK', '#C98A2E'],
  'delayed'           => ['DELAYED', '#BC4749'],
  'completed'         => ['COMPLETED', '#2E86AB'],
  'completed_early'   => ['COMPLETED EARLY', '#0E7C6B'],
  'completed_on_time' => ['COMPLETED ON TIME', '#2E86AB'],
  'completed_late'    => ['COMPLETED LATE', '#C98A2E'],
  'started_early'     => ['STARTED EARLY', '#2E86AB'],
  'upcoming'          => ['UPCOMING', '#999999'],
  'no_dates'          => ['NO DATES', '#999999'],
  'no_data'           => ['NO DATA', '#999999'],
];

// colours per row type: [label, solid colour, light tint]
$kindMap = [
  'task'     => ['Task', '#1D4E89', '#BCD2EA'],
  'subtask'  => ['Sub-task', '#7B4FB8', '#D9CBEE'],
  'activity' => ['Activity', '#E07A1F', '#F6D3B0'],
];

$validDate = fn($d) => !empty($d) && strpos((string) $d, '0000') !== 0 && strtotime((string) $d) !== false;
$fmtDate   = fn($d) => $validDate($d) ? date('d M Y', strtotime($d)) : '&ndash;';

// header numbers: dynamic, same source as the timeline chart and the Project Review page
$delayDays  = max(0, (int) $timeline['delay_days']);
$delayText  = $delayDays . ' day' . ($delayDays === 1 ? '' : 's');
$delayTitle = !empty($timeline['revised_end']) ? 'Expected completion: ' . date('d M Y', strtotime($timeline['revised_end'])) : '';

$required = max(0, min(100, $project['required']));
$actual   = max(0, min(100, $project['actual']));
$physical = [
  ['Planned', $required, 'blue'],
  ['Actual', $actual, 'green'],
  ['Delay', max(0, $required - $actual), 'red'],
];

$rows      = $plan['rows'];
$totalDays = $plan['total_days'];
$toPct     = fn($v) => max(0, min(100, ($v / $totalDays) * 100));
?>
<div class="pdm-panel pdm-panel--flat" id="pdmPlanPanel">
  <div class="pdm-panel__head pdm-detail__head">
    <h3 id="pdmDetailTitle"><?= html_escape($project['project_title']); ?></h3>
    <span class="pdm-badge <?= $pdmStatus[$project['status']][1]; ?>" id="pdmDetailBadge"><?= $pdmStatus[$project['status']][0]; ?></span>
  </div>

  <div class="pdm-meta">
    <div class="pdm-meta__item">
      <i class="fas fa-file-alt"></i>
      <span>Project Code<strong><?= html_escape($project['project_code'] ?: '–'); ?></strong></span>
    </div>
    <div class="pdm-meta__item">
      <i class="fas fa-user-tie"></i>
      <span>Department<strong id="pdmDetailDept"><?= html_escape($project['department_name'] ?: '–'); ?></strong></span>
    </div>
    <div class="pdm-meta__item">
      <i class="far fa-calendar-alt"></i>
      <span>Start Date<strong><?= $fmtDate($project['project_start_date']); ?></strong></span>
    </div>
    <div class="pdm-meta__item">
      <i class="far fa-calendar-check"></i>
      <span>Expected End Date<strong><?= $fmtDate($project['project_completion_date']); ?></strong></span>
    </div>
    <div class="pdm-meta__item">
      <i class="fas fa-coins"></i>
      <span>
        Project Cost
        <strong>
          ₹ <?= number_format((float) $project['proposed_tentative_cost'] / 10000000, 2); ?> Cr
        </strong>
      </span>
    </div>
    <div class="pdm-meta__item">
      <i class="fas fa-tachometer-alt"></i>
      <span>Actual Progress<strong><?= number_format($timeline['actual_progress'], 2); ?> %</strong></span>
    </div>
    <div class="pdm-meta__item">
      <i class="fas fa-bullseye"></i>
      <span>Expected Progress<strong><?= number_format($timeline['expected_progress'], 2); ?> %</strong></span>
    </div>
    <div class="pdm-meta__item"<?= $delayTitle !== '' ? ' title="' . html_escape($delayTitle) . '"' : ''; ?>>
      <i class="fas fa-hourglass-half"></i>
      <span>Delay Days<strong><?= $delayText; ?></strong></span>
    </div>

    <div class="pdm-dropdown pdm-meta__action" id="pdmActions">
      <button type="button" class="pdm-btn pdm-btn--orange" aria-haspopup="true" aria-expanded="false">
        <i class="fas fa-cog"></i> Actions <i class="fas fa-chevron-down pdm-dropdown__caret"></i>
      </button>
      <ul class="pdm-dropdown__menu" role="menu">
        <li><a href="<?= base_url('GPProjectPlan/projectPlan/' . encrypt($project['project_id'])); ?>" target="_blank" rel="noopener" role="menuitem"><i class="fas fa-chart-bar"></i> Open Project Plan (Gantt)</a></li>
        <li><a href="javascript:window.print();" role="menuitem"><i class="fas fa-print"></i> Print</a></li>
      </ul>
    </div>
  </div>

  <div class="pdm-tl">
    <div class="pdm-tl__box">
      <div class="pdm-tl__head">
        <h2 class="pdm-tl__title">
          <span class="pdm-tl__icon"><i class="fas fa-history"></i></span>
          Timeline
        </h2>
        <div class="pdm-tl-legend" aria-hidden="true">
          <span><i style="background:#775DD0"></i>Contract</span>
          <span><i style="background:#00E396"></i>Plan</span>
          <span><i style="background:#006400"></i>Actual</span>
          <span><i style="background:#A9A9A9"></i>Remaining</span>
        </div>
      </div>
      <!-- drawn by renderTimeline() in index.php from this JSON -->
      <div id="timelineContainer" class="pdm-tl__body" data-timeline='<?= html_escape(json_encode($timeline)); ?>'></div>
    </div>
  </div>

  <div class="pdm-tabs-row">
    <div class="pdm-tabs" role="tablist">
      <button type="button" class="pdm-tab is-active" role="tab" aria-selected="true" data-tab="plan"><i class="fas fa-tasks"></i> Project Plan</button>
      <!-- <button type="button" class="pdm-tab" role="tab" aria-selected="false" data-tab="physical"><i class="fas fa-chart-bar"></i> Physical Progress</button> -->
      <!-- <button type="button" class="pdm-tab" role="tab" aria-selected="false" data-tab="financial"><i class="fas fa-chart-line"></i> Financial Progress</button> -->
      <!-- <button type="button" class="pdm-tab" role="tab" aria-selected="false" data-tab="documents"><i class="fas fa-folder-open"></i> Documents</button> -->
      <!-- <button type="button" class="pdm-tab" role="tab" aria-selected="false" data-tab="stakeholders"><i class="fas fa-users"></i> Stakeholders</button> -->
      <button type="button" class="pdm-tab" role="tab" aria-selected="false" data-tab="photos"><i class="fas fa-images"></i> Photos</button>
    </div>
    <button type="button" class="pdm-zoom" data-zoom="#pdmPlanPanel">Zoom</button>
  </div>

  <!-- ===================== TASK / START DATE / END DATE / BOARD ===================== -->
  <div class="pdm-tabpanel is-active" data-panel="plan">
    <div class="pdm-tasks__bar">
      <h4>Task &ndash; State, Start Date, End Date &amp; Board</h4>
      <div class="gantt-legend-mini">
        <span><i style="background:#d8d2c0"></i> Planned</span>
        <span><i style="background:#0E7C6B"></i> Actual</span>
        <span><i style="background:<?= $kindMap['task'][1]; ?>"></i> Task</span>
        <span><i style="background:<?= $kindMap['subtask'][1]; ?>"></i> Sub-task</span>
        <span><i style="background:<?= $kindMap['activity'][1]; ?>"></i> Activity</span>
        <span><i class="pdm-today-key"></i> Today</span>
      </div>
    </div>
    <div class="pdm-table-wrap">
      <table class="pdm-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Task / Activity</th>
            <th>State</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Board</th>
            <th>Progress</th>
            <?php if (!empty($canAddDelayMonitoringRemark)) : ?>
              <th class="text-center">Add Remark</th>
            <?php endif; ?>
            <th class="text-center">View</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rows)) : ?>
            <tr>
              <td colspan="<?= !empty($canAddDelayMonitoringRemark) ? 9 : 8; ?>" class="text-center">No tasks have been added to this project plan yet.</td>
            </tr>
          <?php endif; ?>
          <?php foreach ($rows as $r) : ?>
            <?php
            [$stateLabel, $accent] = $stateMap[$r['status']] ?? $stateMap['no_data'];
            $progress = max(0, min(100, $r['progress']));

            // row type: activity / sub-task (task with level > 0) / task
            $kind = $r['ref_type'] === 'activity' ? 'activity' : ($r['level'] > 0 ? 'subtask' : 'task');
            [$kindLabel, $kindColor, $kindTint] = $kindMap[$kind];
            ?>
            <tr data-task="<?= html_escape($r['label']); ?>" data-ref="<?= $r['ref_type'] . '_' . $r['ref_id']; ?>"
              data-ref-type="<?= $r['ref_type']; ?>" data-ref-id="<?= $r['ref_id']; ?>">
              <td><?= html_escape($r['serial']); ?></td>
              <td style="padding-left: <?= 10 + $r['level'] * 18; ?>px; border-left: 4px solid <?= $kindColor; ?>;">
                <span style="display:inline-block;margin-right:6px;padding:1px 6px;border-radius:3px;font-size:9px;font-weight:700;letter-spacing:.3px;text-transform:uppercase;color:#fff;background:<?= $kindColor; ?>;"><?= $kindLabel; ?></span>
                <span class="pdm-task-name<?= $r['ref_type'] === 'task' ? ' pdm-task-name--task' : ''; ?>"><?= html_escape($r['label']); ?></span>
              </td>
              <td><span class="pdm-state" style="background:<?= $accent; ?>"><?= $stateLabel; ?></span></td>
              <td><?= $fmtDate($r['start']); ?></td>
              <td><?= $fmtDate($r['end']); ?></td>
              <td>
                <?php if ($r['planned'] !== null) :
                  $pl = $toPct($r['planned'][0]);
                  $pw = max(0.6, $toPct($r['planned'][1]) - $pl);
                  $al = $toPct($r['actual'][0]);
                  $aw = max(0.6, $toPct($r['actual'][1]) - $al);
                  $plannedTitle = 'Planned: ' . $fmtDate($r['start']) . ' → ' . $fmtDate($r['end']);
                ?>
                  <div class="pdm-board" title="<?= html_escape(strip_tags($plannedTitle)); ?>">
                    <span class="pdm-board__planned" style="left:<?= $pl; ?>%;width:<?= $pw; ?>%;background:<?= $kindTint; ?>"></span>
                    <span class="pdm-board__actual" style="left:<?= $al; ?>%;width:<?= $aw; ?>%;background:<?= $accent; ?>"></span>
                    <?php if ($plan['today_pct'] !== null) : ?>
                      <span class="pdm-board__today" style="left:<?= $plan['today_pct']; ?>%"></span>
                    <?php endif; ?>
                  </div>
                <?php else : ?>
                  &ndash;
                <?php endif; ?>
              </td>
              <td>
                <div class="pdm-progress">
                  <span class="pdm-progress__value"><?= number_format($progress, 1); ?>%</span>
                  <div class="pdm-bar"><span class="pdm-bar__fill <?= $progress >= 100 ? 'pdm-bar__fill--green' : 'pdm-bar__fill--blue'; ?>" style="width: <?= $progress; ?>%"></span></div>
                </div>
              </td>
              <?php if (!empty($canAddDelayMonitoringRemark)) : ?>
                <td class="text-center"><button type="button" class="pdm-btn pdm-btn--blue pdm-btn--xs pdm-row-add">Add</button></td>
              <?php endif; ?>
              <td class="text-center"><button type="button" class="pdm-icon-btn pdm-icon-btn--plain pdm-row-view" aria-label="View remarks"><i class="far fa-eye"></i></button></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <?php foreach (['physical' => 'Physical Progress', 'financial' => 'Financial Progress', 'documents' => 'Documents', 'stakeholders' => 'Stakeholders'] as $key => $label) : ?>
    <div class="pdm-tabpanel" data-panel="<?= $key; ?>">
      <div class="pdm-empty">
        <span class="pdm-empty__icon"><i class="fas fa-tools"></i></span>
        <h4><?= $label; ?> is under development</h4>
        <p>This section is being built and will be available soon.</p>
      </div>
    </div>
  <?php endforeach; ?>

  <!-- Photos: filled on first click of the tab (projectPhotosAjax) -->
  <div class="pdm-tabpanel" data-panel="photos">
    <div id="pdmPhotosBody" data-project-id="<?= (int) $project['project_id']; ?>"></div>
  </div>
</div>

<!-- <div class="pdm-lower">
  <div class="pdm-panel pdm-box" id="pdmPhysicalBox">
    <div class="pdm-box__head">
      <h4 class="pdm-box__title">Physical Project (Actual / Expected / Delay)</h4>
      <button type="button" class="pdm-zoom" data-zoom="#pdmPhysicalBox">Zoom</button>
    </div>
    <ul class="pdm-physical">
      <?php foreach ($physical as $r) : ?>
        <li>
          <span><?= $r[0]; ?></span>
          <div class="pdm-bar pdm-bar--lg"><span class="pdm-bar__fill pdm-bar__fill--<?= $r[2]; ?>" style="width: <?= round($r[1], 1); ?>%"></span></div>
          <em><?= round($r[1], 1); ?>%</em>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</div> -->