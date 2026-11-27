<?php
/*
 * AJAX PARTIAL – <li> items injected into #pdmTimeline by ProjectDelayMonitring/remarkListAjax.
 * Source table: tbl_project_remark (add_on_page = 'delay_monitoring')
 * data-type : project | task   (used by the Project Wise / Task Wise toggle)
 * data-ref  : task_12 | activity_7  (matches the data-ref of a task-table row; used by the per-row "View" modal)
 */
$colorByType = [
  'Delay Reason'         => 'blue',
  'Progress Update'      => 'green',
  'Clearance / Approval' => 'grey',
  'Other'                => 'grey',
];

// same colours as the task table: [label, colour]
$kindMap  = [
  'task'     => ['Task', '#1D4E89'],
  'subtask'  => ['Sub-task', '#7B4FB8'],
  'activity' => ['Activity', '#E07A1F'],
];
$hasValue = fn($v) => $v !== null && $v !== '';
?>
<?php foreach ((array) $remarkList as $r) : ?>
  <?php
  // the most specific id wins: activity > sub-task > task > (none = project-wise remark)
  if ((int) $r->activity_id > 0) {
    $ref  = 'activity_' . (int) $r->activity_id;
    $kind = 'activity';
  } elseif ((int) $r->sub_task_id > 0) {
    $ref  = 'task_' . (int) $r->sub_task_id;
    $kind = 'subtask';
  } elseif ((int) $r->task_id > 0) {
    $ref  = 'task_' . (int) $r->task_id;
    $kind = 'task';
  } else {
    $ref  = '';
    $kind = '';
  }
  $isTask = $ref !== '';
  ?>
  <li class="pdm-timeline__item pdm-timeline__item--<?= $colorByType[$r->remark_type] ?? 'grey'; ?>"
    data-type="<?= $isTask ? 'task' : 'project'; ?>" data-ref="<?= $ref; ?>">
    <div class="pdm-timeline__card">
      <time><?= date('d M Y', strtotime($r->created_date)); ?></time>
      <strong><?= html_escape(getUserNameById($r->created_by)); ?><?= !empty($r->remark_type) ? ' &middot; ' . html_escape($r->remark_type) : ''; ?></strong>
      <?php if ($isTask && !empty($r->ref_label)) : ?>
        <span class="pdm-timeline__task">
          <span style="display:inline-block;margin-right:4px;padding:1px 6px;border-radius:3px;font-size:9px;font-weight:700;letter-spacing:.3px;text-transform:uppercase;color:#fff;background:<?= $kindMap[$kind][1]; ?>;"><?= $kindMap[$kind][0]; ?></span>
          <?= html_escape($r->ref_label); ?>
        </span>
      <?php endif; ?>
      <?php if ($isTask && ($hasValue($r->plan_progress) || $hasValue($r->actual_progress))) : ?>
        <span style="display:block;margin:3px 0;font-size:11px;color:#64738c;">
          Expected: <b><?= $hasValue($r->plan_progress) ? number_format((float) $r->plan_progress, 2) . '%' : '–'; ?></b>
          &middot; Actual: <b><?= $hasValue($r->actual_progress) ? number_format((float) $r->actual_progress, 2) . '%' : '–'; ?></b>
        </span>
      <?php endif; ?>
      <p><?= nl2br(html_escape($r->project_remark)); ?></p>
    </div>
  </li>
<?php endforeach; ?>
<li class="pdm-timeline__empty" id="pdmTimelineEmpty" hidden>No remarks found.</li>