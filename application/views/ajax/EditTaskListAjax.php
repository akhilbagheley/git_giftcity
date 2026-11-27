<div class="table-grid-view table-responsive mobile-table-view">
  <button id="resetTaskSequence" class="btn-primary btn mb-2  float-right" data-project_task_parent_id="0"> Reset Task Sequence</button>
  <table class="table table-bordered task-list-table" style="table-layout: fixed;">
    <thead class="header-dark">
      <tr>
        <th class="col-sno" style="width: 6%">Sr. No.</th>
        <th class="col-task-name" style="width: 24%">Task Name</th>
        <th class="col-unit" style="width: 10%">Unit of Measurement</th>
        <th class="col-target" style="width: 8%">Target</th>
        <th class="col-subtask" style="width: 10%">Total Sub Task</th>
        <th class="col-weightage" style="width: 8%">Weightage %</th>
        <th class="col-dependency" style="width: 11%">Has Dependency</th>
        <th class="col-start-date" style="width: 9%">Start Date</th>
        <th class="col-end-date" style="width: 9%">End Date</th>
        <th class="col-days" style="width: 7%">Days</th>
        <th class="col-action" style="width: 8%">Action</th>
      </tr>
    </thead>
    <tbody >
      <?php
      $is_depand = !empty($linkedProList) ? 1 : 0;
      $i = 0;
      if (!empty($taskList)) {
        foreach ($taskList as $tasks) {
          $i++; ?>

          <tr class="task-row parent-tr" data-task="<?= $tasks->project_task_id ?>" data-sequence_id="<?= $tasks->sort_order ?>"  style="cursor:pointer;">
             <td data-title="Sr. No."><?= $i ?></td>
            <td data-title="Task Name"><?= $tasks->task_title; ?></td>
            <td data-title="Unit of Measurement"><?= $tasks->task_unit_of_measurement; ?></td>
            <td data-title="Target"><?= $tasks->task_target; ?></td>
            <td data-title="Total Sub Task"><?= count($tasks->sub_task) ?></td>
            <!-- <td data-title=""></td> -->
            <td data-title="Weightage %"><?= $tasks->weightage; ?></td>
            <td data-title="Has Dependency"><?=taskDependsOn($tasks->project_task_id)?></td>
            <td data-title="Start Date"><?= date('d-m-Y', strtotime($tasks->task_start_date)); ?></td>
            <td data-title="End Date"><?= date('d-m-Y', strtotime($tasks->task_end_date)); ?></td>
            <td data-title="Days"><?=getDaysBetween2Dates($tasks->task_start_date, $tasks->task_end_date)?></td>
            <td data-title="Action">
              <div class="btn-toolbar action-btn-ic justify-content-start" id="actionableData">
                <?php if (userPermission('add_task')) { ?>
                  <a href="javascript:void(0)" class="text-btn text-info " id="addnewtaskpopup" data-toggle="modal" data-target="#add_task_model" onclick="addTaskPopup('<?= $tasks->project_task_id; ?>','<?= $i; ?>')" title="Edit Task Structure"><i class="fas fa-plus"></i></a>
                <?php } ?>
                <?php if (userPermission('edit_task')) { ?>
                  <a href="<?= base_url('taskactivity/edittaskview/' . encrypt($tasks->project_task_id)) ?>" target="_blank" class="text-btn text-success" title="Update Task Details"><i class="fas fa-edit"></i></a>
                <?php } ?>
                <?php if (userPermission('delete_task')) { ?>
                  <a class="text-btn text-danger" onclick="deleteTask('<?= $tasks->project_task_id; ?>')" id="deletetaskpopup" title="Delete Task"><i class="fas fa-trash"></i></a>
                <?php } ?>
                <?php if ($is_depand) { ?>
                  <a href="javascript:void(0)" data-toggle="modal" data-target="#dependencies" id="showtaskdependenciespopup" onclick="showDependencies('<?= $tasks->project_task_id; ?>')" title="Dependencies" class="text-btn text-primary"><i class="fa fa-code-branch"></i></a>
                <?php } ?>
              </div>

              <div class="btn-toolbar action-btn-ic justify-content-start" id="dragdropIconForchange" style="display:none;">
                  <a href="javascript:void(0)" class="text-btn text-info" title="Update Task Structure"><i class="fa-solid fa-bars" style="color:black;"></i></a>
                
              </div>
            </td>
          </tr>
        <?php
          if (!empty($tasks->sub_task)) {
            print_subtasks($tasks->sub_task, $i, $is_depand, $tasks->project_task_id);
          }
        }
      } else { ?>
        <tr>
          <td colspan="11">No Tasks Available</td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
<?php
// Recursive function to print subtasks
function print_subtasks($arr, $ind, $is_depand, $parent_id)
{
  $j = 0;
  ?>
  <tr>
    <td colspan="11">
      <button id="resetTaskSequence"  class="btn-primary btn mb-2 resetTaskSequence" data-project_task_parent_id="<?=$parent_id?>"> Reset Sub Task Sequence</button>
    <table id="" class="table table-bordered">
    <tbody >
    <?php
    foreach ($arr as $key => $value) {
      $j++; ?>
      <tr class="subtask-row subtask-of-<?= $parent_id ?>"  data-task="<?=$value->project_task_id ?>" data-sequence_id="<?=$value->sort_order ?>">
        <td data-title="Sub Sr. No."><?= ($ind > 0) ? $ind . '.' . $j : $j ?></td>
        <td data-title="Task Name"><?= $value->task_title; ?></td>
        <td data-title="Unit of Measurement"><?= $value->task_unit_of_measurement; ?></td>
        <td data-title="Target"><?= $value->task_target; ?></td>
        <td data-title="Total Sub Task"><?= count($value->sub_task) ?></td>
        <td data-title="Weightage %"><?= $value->weightage; ?></td>
        <td data-title="Has Dependency"><?=taskDependsOn($value->project_task_id)?></td>
        <td data-title="Start Date"><?= date('d-m-Y', strtotime($value->task_start_date)); ?></td>
        <td data-title="End Date"><?= date('d-m-Y', strtotime($value->task_end_date)); ?></td>
        <td data-title="Days"><?=getDaysBetween2Dates($value->task_start_date, $value->task_end_date)?></td>
        <td data-title="Action">
          <div class="btn-toolbar action-btn-ic justify-content-start" id="actionableData" >
          <?php if (userPermission('add_task')) { ?>
            <a href="javascript:void(0)" class="text-btn text-info" data-toggle="modal" data-target="#add_task_model" onclick="addTaskPopup('<?= $value->project_task_id; ?>','<?= $j; ?>')" title="Edit Task Structure"><i class="fas fa-plus"></i></a>
          <?php } ?>
          <?php if (userPermission('edit_task')) { ?>
            <a href="<?= base_url('taskactivity/edittaskview/' . encrypt($value->project_task_id)) ?>" target="_blank" class="text-btn text-success" title="Update Task Details"><i class="fas fa-edit"></i></a>
          <?php } ?>
          <?php if (userPermission('delete_task')) { ?>
            <a class="text-btn text-danger" onclick="deleteTask('<?= $value->project_task_id; ?>')" title="Delete Task"><i class="fas fa-trash"></i></a>
          <?php } ?>
          <?php if ($is_depand) { ?>
            <a href="javascript:void(0)" data-toggle="modal" data-target="#dependencies" onclick="showDependencies('<?= $value->project_task_id; ?>')" title="Dependencies" class="text-btn text-primary"><i class="fa fa-code-branch"></i></a>
          <?php } ?>
          </div>
          <div class="btn-toolbar action-btn-ic justify-content-start" id="dragdropIconForchange" style="display:none;">
                <a href="javascript:void(0)" class="text-btn text-info" title="Update Task Structure"><i class="fa-solid fa-bars" style="color:black;"></i></a>
            </div>
        </td>
      </tr>
    <?php
      if (!empty($value->sub_task)) {
        $parent_id = $value->project_task_id;
        print_subtasks($value->sub_task, $j, $is_depand, $parent_id);
      }
    }?>
        </tbody>
      </table>
    </td>
  </tr>

  <?php
}
?>
<script>
  $(document).ready(function() {
    $(".task-row").each(function() {
      var taskId = $(this).data("task");
      if ($(".subtask-of-" + taskId).is(":visible")) {
        $(this).addClass("active");
      }
    });
    $(document).on("click", ".task-row", function() {
      var taskId = $(this).data("task");
      var subtasks = $(".subtask-of-" + taskId);
      subtasks.slideToggle(200, function() {
        if (subtasks.is(":visible")) {
          $(".task-row[data-task='" + taskId + "']").addClass("active");
          $('.resetsubTaskSequence').show()
        } else {
          $(".task-row[data-task='" + taskId + "']").removeClass("active");
          $('.resetsubTaskSequence').hide()
        }
      });
    });
  });
</script>