<div class="table-grid-view table-responsive">
    <table class="table table-bordered">
        <thead class="header-dark">
            <tr>
            <th class="col-sno">Sr. No.</th>
            <th class="col-task-name">Activity Name</th>
            <th class="col-weightage">Weightage %</th>
            <th class="col-dependency">Weightage Type</th>
            <th class="col-start-date">Unit of measurement</th>
            <th class="col-start-date">Target</th>
            <th class="col-start-date">Start Date</th>
            <th class="col-end-date">End Date</th>
            <th class="col-days">Days</th>
            </tr>
        </thead>
        <tbody class="sequenceTaskRow" id="sequenceTaskRow">
            <?php
           
            $i = 0;
            if (!empty($activityList)) {
            foreach ($activityList as $activity) {
                $i++; ?>
                <tr class="task-row parent-tr" data-level="0" data-parent-id="123" data-project_task_activity_id="<?=$activity->project_task_activity_id?>" data-task="<?= $activity->project_task_id ?>" data-sequence_id="<?= $activity->sortOrder ?>"  style="cursor:pointer;">
                <td><?= $i ?></td>
                <td><?= $activity->activity_title; ?></td>
                <td>
                    
                        <input class="form-control decimal" name="weightage" id="weightage" value="<?= $activity->weightage; ?>">
                        
                </td>
                <td>
                    <input class="form-control" type="text" name="updated_type" id="updated_type" placeholder=" " value="<?= $activity->updated_type; ?>" disabled>
                </td>
                <td><?=$activity->unit_of_measurement ?></td>
                <td><?=$activity->target_value?></td>
                <td><?= date('d-m-Y', strtotime($activity->activity_start_date)); ?></td>
                <td><?= date('d-m-Y', strtotime($activity->activity_end_date)); ?></td>
                <td><?=getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date)?></td>
                
                </tr>
            <?php
            }
            } else { ?>
            <tr>
                <td colspan="10">No Activity Available</td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
    <div class="d-flex justify-content-center">
        <div class="text-center mr-2">
            <button id="resetActivityWeightage"
                class="btn btn-primary mb-3">
                Reset
            </button>
        </div>

        <div class="text-center mr-2">
            <button id="updateActivityWeightage"
                class="btn btn-primary mb-3">
                Update Weightage
            </button>
        </div>
        <div class="text-center">
            <button id="cancelActivityWeightage"
                class="btn btn-primary mb-3">
                Cancel
            </button>
        </div>
    </div>
</div>
<script>
    $(document).on('input', 'input[name="weightage"]', function() {
        var $updatedType = $(this).closest('tr').find('input[name="updated_type"]');
        if ($updatedType.val() === 'Default') {
            $updatedType.val('Manual');
        }
        var thisValue = $(this).val();
        $(this).closest('tr').find('#weightage-progress').attr('aria-valuenow', thisValue);
        updateWeightage(this);
    });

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
            $row.find('td').eq(2).append(
                '<div class="weightage-error-row" style="color:red;font-size:11px;margin-top:2px;">' + msg + '</div>'
            );
        } else {
            $row.find('.weightage-error-row').text(msg);
        }
        $row.addClass('invalid-row');   // highlight row
    }

    function clearRowError($row) {
        $row.find('.weightage-error-row').remove();
        $row.removeClass('invalid-row');  // remove highlight
    }

    function showGroupError($firstRowOfGroup, msg) {
        if ($firstRowOfGroup.find('.weightage-error-group').length === 0) {
            $firstRowOfGroup.find('td').eq(2).append('<div class="weightage-error-group" style="color:darkred;font-size:12px;margin-top:4px;font-weight:600;">' + msg + '</div>');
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
        $('#sequenceTaskRow tr').each(function() {
            var $r = $(this);
            var key = ($r.data('level') || 0) + '_' + ($r.data('parent-id') || 'root');
            if (!groups[key]) groups[key] = { rows: $() , firstRow: null };
            groups[key].rows = groups[key].rows.add($r);
            if (!groups[key].firstRow) groups[key].firstRow = $r;
        });
        console.log(groups,' groups groups groups ')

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
            console.log(groupTotal,' groupTotal groupTotal groupTotal groupTotal')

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
            $('#updateActivityWeightage').prop('disabled', true);
        } else {
            $('#updateActivityWeightage').prop('disabled', false);
        }
    }
   
    </script>