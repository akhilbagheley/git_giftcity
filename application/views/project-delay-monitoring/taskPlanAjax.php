<?php
// Define the recursive function for rendering Task and Activity rows
if (!function_exists('renderPdmTaskRow')) {
    function renderPdmTaskRow($task, $level = 0, $serial = '1') {
        $id = $task['project_task_id'] ?? $task['project_task_activity_id'];
        $title = $task['task_title'] ?? $task['activity_title'];
        $start = $task['task_start_date'] ?? $task['activity_start_date'];
        $end = $task['task_end_date'] ?? $task['activity_end_date'];

        $startIso = !empty($start) ? date('Y-m-d', strtotime($start)) : '';
        $endIso = !empty($end) ? date('Y-m-d', strtotime($end)) : '';
        $startDisplay = !empty($start) ? date('d M Y', strtotime($start)) : '-';
        $endDisplay = !empty($end) ? date('d M Y', strtotime($end)) : '-';

        $progress = isset($task['progress']) ? $task['progress'] : ($task['activity_progress'] ?? 0);
        $progress = (int)$progress;

        // Map backend statuses to UI terminology
        $stateRaw = $task['status'] ?? 'unknown';
        $statusLabels = [
            'delayed'           => 'Delayed',
            'on_time'           => 'On Track',
            'completed'         => 'Completed',
            'completed_early'   => 'Completed',
            'completed_on_time' => 'Completed',
            'completed_late'    => 'Completed',
            'started_early'     => 'On Track',
            'upcoming'          => 'Upcoming',
            'at_risk'           => 'At Risk',
            'no_data'           => 'Pending',
            'no_dates'          => 'Pending'
        ];
        $state = $statusLabels[$stateRaw] ?? 'Pending';

        // Placeholder for board (expand this if you add board relations to DB)
        $board = 'Board A';

        // Indentation for subtasks/activities
        $indent = str_repeat('&nbsp;&nbsp;&nbsp;&nbsp;', $level);
        ?>
        <tr data-task="<?= html_escape($title); ?>" data-start="<?= $startIso; ?>" data-end="<?= $endIso; ?>" data-board="<?= html_escape($board); ?>" data-progress="<?= $progress; ?>">
            <td><?= $serial; ?></td>
            <td data-f="name">
                <span class="pdm-task-name"><?= $indent . html_escape($title); ?></span>
                <span class="pdm-frozen-tag" hidden><i class="fas fa-lock"></i> Frozen</span>
            </td>
            <td data-f="state"><?= html_escape($state); ?></td>
            <td data-f="start"><?= html_escape($startDisplay); ?></td>
            <td data-f="end"><?= html_escape($endDisplay); ?></td>
            <td data-f="board"><?= html_escape($board); ?></td>
            <td data-f="progress">
                <div class="pdm-progress">
                    <span class="pdm-progress__value"><?= $progress; ?>%</span>
                    <div class="pdm-bar">
                        <span class="pdm-bar__fill <?= $progress >= 100 ? 'pdm-bar__fill--green' : 'pdm-bar__fill--blue'; ?>" style="width: <?= $progress; ?>%"></span>
                    </div>
                </div>
            </td>
            <td class="text-center"><button type="button" class="pdm-btn pdm-btn--blue pdm-btn--xs pdm-row-add">Add</button></td>
            <td class="text-center"><button type="button" class="pdm-icon-btn pdm-icon-btn--plain pdm-row-more" aria-label="Task actions" aria-haspopup="true"><i class="fas fa-ellipsis-v"></i></button></td>
        </tr>
        <?php

        // Recurse into subtasks
        if (!empty($task['sub_tasks'])) {
            $sIdx = 1;
            foreach ($task['sub_tasks'] as $sub) {
                renderPdmTaskRow($sub, $level + 1, $serial . '.' . $sIdx++);
            }
        }

        // Recurse into activities
        if (!empty($task['activities'])) {
            $aIdx = count($task['sub_tasks'] ?? []) + 1;
            foreach ($task['activities'] as $act) {
                renderPdmTaskRow($act, $level + 1, $serial . '.' . $aIdx++);
            }
        }
    }
}

// -------------------------------------------------------------
// MAIN RENDER LOOP
// -------------------------------------------------------------
if (!empty($taskTree)) {
    foreach ($taskTree as $i => $t) {
        renderPdmTaskRow($t, 0, $i + 1);
    }
} else {
    echo '<tr><td colspan="9" class="text-center py-4 text-muted">No tasks available for this project.</td></tr>';
}
?>