<div class="table-grid-view table-responsive">
    <table class="table table-bordered">
        <thead class="header-dark">
            <tr>
            <th class="col-sno">Sr. No.</th>
            <th class="col-task-name">Task Name</th>
            <th class="col-weightage">Weightage %</th>
            <th class="col-dependency">Has Dependency</th>
            <th class="col-start-date">Start Date</th>
            <th class="col-end-date">End Date</th>
            <th class="col-days">Days</th>
            <th class="col-action">Action</th>
            </tr>
        </thead>
        <tbody class="sequenceTaskRow" id="sequenceTaskRow">
            <?php
            $is_depand = !empty($linkedProList) ? 1 : 0;
            $i = 0;
            if (!empty($taskList)) {
            foreach ($taskList as $tasks) {
                $i++; ?>
                <tr class="task-row parent-tr" data-task="<?= $tasks->project_task_id ?>" data-sequence_id="<?= $tasks->sort_order ?>"  style="cursor:pointer;">
                <td><?= $i ?></td>
                <td><?= $tasks->task_title; ?></td>
                <!-- <td></td> -->
                <td><?= $tasks->weightage; ?></td>
                <td><?=taskDependsOn($tasks->project_task_id)?></td>
                <td><?= date('d-m-Y', strtotime($tasks->task_start_date)); ?></td>
                <td><?= date('d-m-Y', strtotime($tasks->task_end_date)); ?></td>
                <td><?=getDaysBetween2Dates($tasks->task_start_date, $tasks->task_end_date)?></td>
                <td>
                    <div class="btn-toolbar action-btn-ic justify-content-start" id="actionableData">
                    <?php if (userPermission('add_task')) { ?>
                        <a href="javascript:void(0)" class="text-btn text-info" data-toggle="modal" data-target="#add_task_model" onclick="addTaskPopup('<?= $tasks->project_task_id; ?>','<?= $i; ?>')" title="Edit Task Structure"><i class="fas fa-plus"></i></a>
                    <?php } ?>
                    <?php if (userPermission('edit_task')) { ?>
                        <a href="<?= base_url('taskactivity/edittaskview/' . encrypt($tasks->project_task_id)) ?>" target="_blank" class="text-btn text-success" title="Update Task Details"><i class="fas fa-edit"></i></a>
                    <?php } ?>
                    <?php if (userPermission('delete_task')) { ?>
                        <a class="text-btn text-danger" onclick="deleteTask('<?= $tasks->project_task_id; ?>')" title="Delete Task"><i class="fas fa-trash"></i></a>
                    <?php } ?>
                    <?php if ($is_depand) { ?>
                        <a href="javascript:void(0)" data-toggle="modal" data-target="#dependencies" onclick="showDependencies('<?= $tasks->project_task_id; ?>')" title="Dependencies" class="text-btn text-primary"><i class="fa fa-code-branch"></i></a>
                    <?php } ?>
                    </div>
                    <div class="btn-toolbar action-btn-ic justify-content-start" id="dragdropIconForchange" style="display:none;">
                        <a href="javascript:void(0)" class="text-btn text-info" title="Update Task Structure"><i class="fa-solid fa-bars" style="color:black;"></i></a>
                    </div>
                </td>
                </tr>
            <?php
            }
            } else { ?>
            <tr>
                <td colspan="10">No Tasks Available</td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
    <div class="text-center">
        <button id="updateTaskSequence"
            class="btn btn-primary mb-3">
            Update Sequence
        </button>
    </div>
</div>