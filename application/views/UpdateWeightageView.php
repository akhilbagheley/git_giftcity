<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Update Weightage</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/dashhead'); ?>
    <style>
.invalid-row {
    background-color: rgba(255, 0, 0, 0.1); /* light red */
}
</style>
</head>

<body>

    <?php $this->load->view('common/dashheader'); ?>
    <main>
        <div class="page-header-view py-2 mb-2">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2>Update Weightage</h2>
                    <div class="btn-toolbar">
                        <a href="<?=base_url('taskactivity/add_project_plan')?>" class="btn btn-secondary btn-sm ">
                            <i class="fa fa-arrow-left"></i><span class="btn-text">Go Back</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <input type="hidden" id="prev_department_id">
        <input type="hidden" id="prev_project_id">
        <div class="dms-page-view mb-4">
            <div class="container-fluid">
                <div class="project-dt-v mb-2">
                    <div class="project-update__timeline">
                        <h2 class="project-name__title"><?=(isset($projectData) && !empty($projectData))?$projectData->project_title:''?> </h2>
                    </div>
                    <p class="last__update d-none">
                        <span class="update_icon"><i class="fas fa-clock"></i> Last Updated: </span>
                        <span class="update__time">11 Sep 2025, 09:20 PM</span>

                        <span class="update_icon"><i class="fas fa-user"></i> Last Updated By: </span>
                        <span class="update__time">
                            Simhasth (Mela Administrator) </span>
                    </p>
                </div>
                <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar">
                    <div class="ajaxDataPopulate">
                        <table id="monitoringListingTable" class="table table-bordered table-stripped">
                            <thead class="dark-header">
                                <tr>
                                    <th class="text-center">S.No</th>
                                    <th class="text-center">Task Name</th>
                                    <th class="text-center">Total Sub Task</th>
                                    <th class="text-center">Weightage (%)</th>
                                    <th class="text-center">Updation Type</th>
                                    <th class="text-center">Planned Start Date</th>
                                    <th class="text-center">Planned End Date</th>
                                    <th class="text-center">Days</th>
                                </tr>
                            </thead>
                            <tbody id="listingTbody">

                                <?php
                                if (!empty($linkedProList)) {
                                    $is_depand = 1;
                                } else {
                                    $is_depand = 0;
                                }
                                $i = 0;
                                if (isset($taskList) && !empty($taskList)) {
                                    foreach ($taskList as $tasks) {
                                        $i++; ?>
                                        <tr class="task-dynamic-<?= $tasks->project_task_id ?>" data-level="0" data-parent-id="<?= $tasks->project_task_parent_id; ?>" data-task-id="<?= $tasks->project_task_id; ?>">
                                            <td class="text-center">
                                                <b> <?= $i ?></b>
                                            </td>
                                            <td class="text-center">
                                                <?= $tasks->task_title; ?>
                                            </td>
                                            <td class="text-center">
                                                <?= count($tasks->sub_task) ?>
                                            </td>
                                            <td class="text-center">
                                                <div class="percentage-textbox">
                                                    <input class="form-control decimal" type="text" name="weightage" id="weightage" placeholder=" " value="<?= $tasks->weightage; ?>">
                                                    <div class="progress mt-1" style="height: 4px;">
                                                        <div id="weightage-progress" class="progress-bar bg-info" role="progressbar" style="width: <?= $tasks->weightage; ?>%;" aria-valuenow="<?= $tasks->weightage; ?>" aria-valuemin="0" aria-valuemax="100">
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <input class="form-control" type="text" name="updated_type" id="updated_type" placeholder=" " value="<?= $tasks->updated_type; ?>" disabled>
                                            </td>
                                            <td class="text-center">
                                                <?= date('d-m-Y', strtotime($tasks->task_start_date)); ?>
                                            </td>
                                            <td class="text-center">
                                                <?= date('d-m-Y', strtotime($tasks->task_end_date)); ?>
                                            </td>
                                            <td class="text-center"> <?=getDaysBetween2Dates($tasks->task_start_date,$tasks->task_end_date)?> </td>
                                            <?php if (isset($tasks->sub_task) && !empty($tasks->sub_task)) {

                                                print_subtasks($tasks->sub_task, $i, $is_depand);
                                            } ?>


                                        <?php echo '</tr>';
                                    }
                                } else { ?>
                                        <div class="card alert bg-gradient-light">
                                            <div class="row">
                                                <div class="col-lg-12 text-center"><?= 'No Tasks Available' ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>

                                    <?php

                                    function print_subtasks($arr, $ind, $is_depand)
                                    {
                                        $j = 0;
                                        foreach ($arr as $key => $value) {
                                            $j++;
                                    ?>
                                        <tr class="text-center task-dynamic-<?= $value->project_task_id ?>" data-level="<?= ($ind > 0) ? 1 : 0 ?>" data-parent-id="<?= $value->project_task_parent_id; ?>" data-task-id="<?= $value->project_task_id; ?>">
                                            <td>
                                                <b> <?= ($ind > 0) ? $ind . '.' . $j : $j ?></b>
                                            </td>
                                            <td class="text-center">
                                                <?= $value->task_title; ?>
                                            </td>
                                            <td class="text-center">
                                                <?= count($value->sub_task) ?>
                                            </td>
                                            <td class="text-center">
                                                <div class="percentage-textbox">
                                                    <input class="form-control decimal" type="text" name="weightage" id="weightage" placeholder=" " value="<?= $value->weightage; ?>">
                                                    <div class="progress mt-1" style="height: 4px;">
                                                        <div id="weightage-progress" class="progress-bar bg-info"
                                                            role="progressbar"
                                                            style="width: <?= $value->weightage; ?>%;"
                                                            aria-valuenow="<?= $value->weightage; ?>"
                                                            aria-valuemin="0"
                                                            aria-valuemax="100">
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <input class="form-control" type="text" name="updated_type" id="updated_type" placeholder=" " value="<?= $value->updated_type; ?>" readonly disabled />
                                            </td>
                                            <td class="text-center">
                                                <?= date('d-m-Y', strtotime($value->task_start_date)); ?>
                                            </td>
                                            <td class="text-center">
                                                <?= date('d-m-Y', strtotime($value->task_end_date)); ?>
                                            </td>
                                            <td class="text-center">  <?=getDaysBetween2Dates($value->task_start_date,$value->task_end_date)?>    </td>
                                        </tr>
                                        <?php if (isset($value->sub_task) && !empty($value->sub_task)) {
                                                print_subtasks($value->sub_task, $j, $is_depand);
                                            }
                                        ?>
                                <?php
                                        }
                                    }  ?>
                            </tbody>
                        </table>
                        <div class="btn-toolbar justify-content-center">
                            <button id="saveWeightageBtn" class="btn btn-primary ">Save Weightage</button>
                            <button id="resetWeightageBtn" class="btn btn-primary ">Reset Weightage</button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php $this->load->view('common/dashfooter'); ?>
    <?php $this->load->view('common/dashfoot'); ?>
    <script>
$(document).ready(function() {

    var EPS = 0.005;

    function updateWeightage(input) {
        var $row = $(input).closest('tr');
        var level = $row.data('level');
        var parentId = $row.data('parent-id');

        var currentVal = parseFloat($row.find('input[name="weightage"]').val()) || 0;

        if (currentVal < 0) {
            showRowError($row, "Weightage cannot be negative");
            $row.find('input[name="weightage"]').val(0);
            currentVal = 0;
        } else if (currentVal > 100) {
            showRowError($row, "Cannot exceed 100%");
            $row.find('input[name="weightage"]').val(100);
            currentVal = 100;
        } else {
            clearRowError($row);
        }

        var $groupRows = $('tr').filter(function() {
            return $(this).data('level') === level &&
                   $(this).data('parent-id') === parentId;
        });

        var $manualRows = $groupRows.filter(function() {
            return $(this).find('input[name="updated_type"]').val() === 'Manual';
        });
        var $defaultRows = $groupRows.filter(function() {
            return $(this).find('input[name="updated_type"]').val() === 'Default';
        });
        var totalManual = 0;
        $manualRows.each(function() {
            totalManual += parseFloat($(this).find('input[name="weightage"]').val()) || 0;
        });

        var remaining = 100 - totalManual;
        if (remaining < 0) {
            
            remaining = 0;
        }
        console.log($defaultRows.length,' total defau')
        var perDefault = $defaultRows.length > 0 ? remaining / $defaultRows.length : 0;
        perDefault = parseFloat(perDefault.toFixed(2));

        $defaultRows.each(function() {
            $(this).find('input[name="weightage"]').val(perDefault);
            $(this).find('#weightage-progress').css('width', perDefault + '%');
            $(this).find('#weightage-progress').attr('aria-valuenow', perDefault);
            clearRowError($(this)); 
        });

        validateAllGroups();
    }

    function showRowError($row, msg) {
        if ($row.find('.weightage-error-row').length === 0) {
            $row.find('td').eq(3).append(
                '<div class="weightage-error-row" style="color:red;font-size:11px;margin-top:2px;">' + msg + '</div>'
            );
        } else {
            $row.find('.weightage-error-row').text(msg);
        }
        $row.addClass('invalid-row');   // highlight row
    }

    // function showRowError($row, msg) {
    //     if ($row.find('.weightage-error-row').length === 0) {
    //         $row.find('td').eq(3).append('<div class="weightage-error-row" style="color:red;font-size:11px;margin-top:2px;">' + msg + '</div>');
    //     } else {
    //         $row.find('.weightage-error-row').text(msg);
    //     }
    // }
    // function clearRowError($row) {
    //     $row.find('.weightage-error-row').remove();
    // }
    function clearRowError($row) {
        $row.find('.weightage-error-row').remove();
        $row.removeClass('invalid-row');  // remove highlight
    }

    function showGroupError($firstRowOfGroup, msg) {
        if ($firstRowOfGroup.find('.weightage-error-group').length === 0) {
            $firstRowOfGroup.find('td').eq(3).append('<div class="weightage-error-group" style="color:darkred;font-size:12px;margin-top:4px;font-weight:600;">' + msg + '</div>');
        } else {
            $firstRowOfGroup.find('.weightage-error-group').text(msg);
        }
    }
    function clearGroupError($firstRowOfGroup) {
        $firstRowOfGroup.find('.weightage-error-group').remove();
    }

    function validateAllGroups() {
        var anyError = false;

        var groups = {}; 
        $('#monitoringListingTable tbody tr').each(function() {
            var $r = $(this);
            var key = ($r.data('level') || 0) + '_' + ($r.data('parent-id') || 'root');
            if (!groups[key]) groups[key] = { rows: $() , firstRow: null };
            groups[key].rows = groups[key].rows.add($r);
            if (!groups[key].firstRow) groups[key].firstRow = $r;
        });

        $.each(groups, function(key, group) {
            var $rows = group.rows;
            var $firstRow = group.firstRow;

            clearGroupError($firstRow);

            var groupTotal = 0;
            var rowHasRowError = false;
            $rows.each(function() {
                var r = $(this);
                if (r.find('.weightage-error-row').length > 0) {
                    rowHasRowError = true;
                }
                var v = parseFloat(r.find('input[name="weightage"]').val()) || 0;
                groupTotal += v;
            });

            groupTotal = parseFloat(groupTotal.toFixed(2));

            if (rowHasRowError) {
                anyError = true;
                showGroupError($firstRow, "Fix row errors in this group");
                return;
            }

            if (Math.abs(groupTotal - 100) > EPS) {
                anyError = true;
                showGroupError($firstRow, "Group total must be 100%. Current: " + groupTotal + "%");
                group.rows.addClass('invalid-row');   // all rows in this group highlighted
            } else {
                clearGroupError($firstRow);
                group.rows.removeClass('invalid-row'); // remove highlight when fixed
            }
        });

        if (anyError) {
            $('#saveWeightageBtn').prop('disabled', true);
        } else {
            $('#saveWeightageBtn').prop('disabled', false);
        }
    }
    $(document).on('input', 'input[name="weightage"]', function() {
        
        var $updatedType = $(this).closest('tr').find('input[name="updated_type"]');

        if ($updatedType.val() === 'Default') {
            $updatedType.val('Manual');
        }

        var thisValue = $(this).val();
        $(this).closest('tr').find('#weightage-progress').css('width', thisValue + '%');
        $(this).closest('tr').find('#weightage-progress').attr('aria-valuenow', thisValue);

        updateWeightage(this);
    });

    validateAllGroups();

});
</script>

    <!-- <script>
        $(document).ready(function() {
            function updateWeightage(input) {
                var $row = $(input).closest('tr');
                var level = $row.data('level');
                var parentId = $row.data('parent-id');

                var currentVal = parseFloat($row.find('input[name="weightage"]').val()) || 0;
                if (currentVal < 0) {
                    showError($row, "Weightage cannot be negative");
                    $row.find('input[name="weightage"]').val(0);
                    currentVal = 0;
                } else if (currentVal > 100) {
                    showError($row, "Cannot exceed 100%");
                    $row.find('input[name="weightage"]').val(100);
                    currentVal = 100;
                } else {
                    clearError($row);
                }
                var $sameLevelRows = $('tr').filter(function() {
                    return $(this).data('level') === level &&
                        $(this).data('parent-id') === parentId;
                });
                var $manualRows = $sameLevelRows.filter(function() {
                    return $(this).find('input[name="updated_type"]').val() === 'Manual';
                });
                var $defaultRows = $sameLevelRows.filter(function() {
                    return $(this).find('input[name="updated_type"]').val() === 'Default';
                });
                var totalManual = 0;
                $manualRows.each(function() {
                    totalManual += parseFloat($(this).find('input[name="weightage"]').val()) || 0;
                });
                var remaining = 100 - totalManual;
                if (remaining < 0) {
                    showError($row, "Total weightage exceeded 100%");
                    remaining = 0;
                }
                var perDefault = $defaultRows.length > 0 ? remaining / $defaultRows.length : 0;
                perDefault = parseFloat(perDefault.toFixed(2));

                $defaultRows.each(function() {
                    $(this).find('input[name="weightage"]').val(perDefault);
                    $(this).find('#weightage-progress').css('width',perDefault+'%');
                    $(this).find('#weightage-progress').attr('aria-valuenow',perDefault);
                });
                validateAllRows();
            }

            function showError($row, msg) {
                if ($row.find('.weightage-error').length === 0) {
                    $row.find('td').eq(3).append('<div class="weightage-error" style="color:red;font-size:11px;margin-top:2px;">' + msg + '</div>');
                } else {
                    $row.find('.weightage-error').text(msg);
                }
            }
            function clearError($row) {
                $row.find('.weightage-error').remove();
            }
            function validateAllRows() {
                var hasError = false;
                $('#monitoringListingTable tbody tr').each(function() {
                    if ($(this).find('.weightage-error').length > 0) {
                        hasError = true;
                        return false; 
                    }
                });

                if (hasError) {
                    $('#saveWeightageBtn').prop('disabled', true);
                } else {
                    $('#saveWeightageBtn').prop('disabled', false);
                }
            }
            $(document).on('input', 'input[name="weightage"]', function() {
                var thisValue = $(this).val();
                var $updatedType = $(this).closest('tr').find('input[name="updated_type"]');
                if ($updatedType.val() === 'Default') {
                    $updatedType.val('Manual');
                }
                $(this).closest('tr').find('#weightage-progress').css('width',thisValue+'%');
                $(this).closest('tr').find('#weightage-progress').attr('aria-valuenow',thisValue);
                updateWeightage(this);
            });
        });
    </script> -->
    <script>
        $(document).ready(function() {
            $('#saveWeightageBtn').click(function() {
                var tasksData = [];
                $('#monitoringListingTable tbody tr').each(function() {
                    var taskId = $(this).data('task-id');
                    var weightage = parseFloat($(this).find('input[name="weightage"]').val()) || 0;
                    var updatedType = $(this).find('input[name="updated_type"]').val();
                    tasksData.push({
                        task_id: taskId,
                        weightage: weightage,
                        updated_type: updatedType
                    });
                });
                loader(1)
                $.ajax({
                    url: '<?= base_url("Taskactivity/update_Task_Weightage"); ?>',
                    method: 'POST',
                    data: {
                        tasks: tasksData
                    },
                    dataType: 'json',
                    success: function(response) {
                        loader(0)
                        if (response.status === 'success') {
                            swal(
                                '',
                                response.message,
                                'success'
                            )
                            // alert('Weightage updated successfully!');
                        } else {
                            swal(
                                '',
                                response.message,
                                ''
                            )
                            // alert('Something went wrong: ' + response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        alert('AJAX error: ' + error);
                    }
                });

            });

        });
$(document).on('click','#resetWeightageBtn',function(){
    var project_id = '<?=(isset($projectData) && !empty($projectData))?$projectData->project_id:''?>';
    if(project_id!=''){
        swal({
            title: 'Are you sure you want to reset the weightage to Null Values? This will remove all the custom weigthage from project plan. <br>Please confirm.',
            text: "",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Reset'
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    url: '<?=base_url("Taskactivity/reset_Task_Weightage")?>',
                    type: 'POST',
                    data: {
                        project_id: project_id
                    },
                    success: function(response) {
                        var res = JSON.parse(response);
                        if (res.status == 1) {
                            swal(
                                '',
                                res.message,
                                'success'
                            ).then((result) => {
                                window.location="";
                            })
                        } else {
                            swal("", res.message);
                        }
                    }
                });
            }
        })
    }
})
$(document).on("keypress", ".decimal", function(event) {
    var $this = $(this);
    if ((event.which != 46 || $this.val().indexOf('.') != -1) && ((event.which < 48 || event.which > 57) && (event.which != 0 && event.which != 8))) {
        event.preventDefault();
    }
    var text = $(this).val();
    if ((event.which == 46) && (text.indexOf('.') == -1)) {
        setTimeout(function() {
            if ($this.val().substring($this.val().indexOf('.')).length > 6) {
                $this.val($this.val().substring(0, $this.val().indexOf('.') + 20));
            }
        }, 1);
    }
    if ((text.indexOf('.') != -1) && (text.substring(text.indexOf('.')).length > 2) && (event.which != 0 && event.which != 8) && ($(this)[0].selectionStart >= text.length - 2)) {
        event.preventDefault();
    }
});
    

    </script>

</body>

</html>