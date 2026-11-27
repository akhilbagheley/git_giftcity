<head>
    <style>
        a#next1 {
            position: relative;
            top: -473px;
            left: -20px;
            color: orange;
            display: none;
        }

        .datepicker table tr td .active.disabled,
        .datepicker table tr td.active,
        .datepicker table tr td.active.disabled:hover,
        .datepicker table tr td.active:hover,
        .datepicker table tr td.selected,
        .datepicker table tr td.selected.disabled,
        .datepicker table tr td.selected.disabled:hover,
        .datepicker table tr td.selected:hover,
        .datepicker table tr td.today,
        .datepicker table tr td.today.disabled,
        .datepicker table tr td.today.disabled:hover,
        .datepicker table tr td.today:hover {
            background-color: #ff9f00 !important;
            background-image: none;
            -webkit-box-shadow: none;
            box-shadow: none;
            color: #fff !important;
        }

        a#add_grneral {
            background: none !important;
        }





        .pref1,
        .pref2 {
            position: relative;
            width: 46%;
        }

        .pref1 .prefix1 {
            position: absolute;
            top: 10px;
            right: 11px;
        }

        .pref2 .prefix2 {
            position: absolute;
            top: 10px;
            right: 11px;
        }

        .input-group.activityLinecontrol {
            justify-content: space-between;
        }

        select.form-control.activityCriticalOpt {
            height: 35px;
        }

        .Left_Panel .card {
            box-shadow: 0px 0px 0px 0px !important;
        }

        .input-group.activityLinecontrol {
            justify-content: flex-start;
            gap: 10px;
        }
    </style>
</head>
<div class='d-flex justify-content-end'>
        <div class="btn-toolbar justify-content-end mb-2 mr-2">
            <button id="resetWeightage" class="btn btn-primary btn-sm"><i class="fas fa-bars"></i><span class="btn-text">Update Weightage</span></button>
        </div>

        <div class="btn-toolbar justify-content-end mb-2">
            <button id="resetSequence" class="btn btn-primary btn-sm"><i class="fas fa-bars"></i><span class="btn-text">Change Sequence</span></button>
        </div>
</div>

<div class="col-md-12 pb-2 pt-2" style="background:#162f6a;color: #fff;font-size: 12px;border-radius: 10px;position: relative;left: -4px;">

    <span> <strong>Task Title:</strong> <?php echo substr($taskDetail->task_title, 0, 40); ?><?php if (strlen($taskDetail->task_title) > 40) { ?><span title="<?= $taskDetail->task_title ?>">...</span><?php } ?></span>

    <?php
    $isProjectPlanVerified = getProjectPlanApprovalStatus($taskDetail->project_id);
    ?>



    <span class="float-right"> <strong> Start Date:</strong> <?= date('d-m-Y', strtotime($taskDetail->task_start_date)) ?> / <strong> End Date:</strong> <?= date('d-m-Y', strtotime($taskDetail->task_end_date)) ?></span>

</div>

<?php if (isset($activiltyList) && !empty($activiltyList)) { ?>
    <div class="mr-2">
        <div class="card-body bg-gray" style="margin-top: -25px;">
            <div class="mb-4">
                <div class="form-group mb-0 add_multiple_task add_project_plan_multiple_task" style="margin-bottom: -40px !important;">
                    <div class="row " style="display: flex;align-items: center;">
                        
                        <div class="col-md-1 px-1">
                            <label class="col-form-label add_label">Activity Name</label>
                        </div>
                        <div class="col-md-1 px-1">
                            <label class="col-form-label add_label">Weightage %</label>
                        </div>
                        <div class="col-md-2 px-1">
                            <label class="col-form-label add_label">Unit of Measurement</label>
                        </div>
                        <div class="col-md-1 px-1">
                            <label class="col-form-label add_label">Target</label>
                        </div>
                        <div class="col-md-2 px-1">
                            <label class="col-form-label add_label">Start Date</label>
                        </div>
                        <div class="col-md-2 px-1">
                            <label class="col-form-label add_label">End Date</label>
                        </div>
                        <div class="col-md-1 px-1">
                            <label class="col-form-label add_label">Critical</label>
                        </div>
                        <div class="col-md-1 px-1"> 
                            <label class="col-form-label add_label text-center">Action</label>
                        </div>
                    </div>
                    <div id="activitySequenceUpdateCheck">
                        <?php foreach ($activiltyList as $key => $activilty) { ?>
                            <li class="mb-1">
                                <div class="row updatedSequenceForRow" data-updatedSequenceForRow="<?= $key + 1 ?>" data-activity_id="<?= $activilty->project_task_activity_id ?>" style="display: flex;align-items: center;">
                                    <?= ' ' . $key + 1 ?>.
                                    <div class="col-md-1 px-1">
                                        <input type="text" class="inner form-control activity_title" value="<?= $activilty->activity_title; ?>" readonly />
                                    </div>
                                    <div class="col-md-1 px-1">
                                        <input type="text" class="inner form-control activity_title <?=($activilty->weightage==NULL || $activilty->weightage=='')?'is-invalid':''?>" value="<?= ($activilty->weightage!='')?$activilty->weightage.'%':''; ?>" readonly />
                                    </div>
                                    <div class="col-md-2 px-1">
                                        <input type="text" class="inner form-control activity_title" value="<?= $activilty->unit_of_measurement; ?>" readonly />
                                    </div>
                                    <div class="col-md-1 px-1">
                                        <input type="text" class="inner form-control activity_title" value="<?= $activilty->target_value; ?>" readonly />
                                    </div>

                                    <div class="col-md-4 px-1">
                                        <div class="input-group activityLinecontrol">
                                            <div class="pref1">
                                                <input type="text" class="form-control text-left" value="<?= date('d-m-Y', strtotime($activilty->activity_start_date)); ?>" readonly />
                                                <i class="far fa-calendar-alt prefix1"></i>
                                            </div>

                                            <div class="pref2">
                                                <input type="text" class="form-control text-left" value="<?= date('d-m-Y', strtotime($activilty->activity_end_date)); ?>" readonly />
                                                <i class="far fa-calendar-alt prefix2"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-1 px-1">
                                        <select class="form-control activityCriticalOpt">
                                            <option value="no" <?= ($activilty->activity_critical == "no") ? 'selected' : '' ?> disabled> No</option>
                                            <option value="yes" <?= ($activilty->activity_critical == "yes") ? 'selected' : '' ?> disabled> Yes</option>
                                        </select>
                                    </div>
                                    <?php if (userPermission('delete_activity') || userPermission('edit_activity')) { ?>
                                        <div class="col-md-1 px-1 text-center" id="actionableData">
                                            <ul class="list-inline actionButtonChecked" style="margin-bottom: 20px;">
                                                <a href="<?= base_url('taskactivity/editactivetimeLine/' . encrypt($activilty->project_task_activity_id)) ?>" target="_blank" title="Edit Activity" type="button">
                                                    <span class="list-inline-item">
                                                        <i class="fas fa-edit" style="color:green;"></i>
                                                    </span>
                                                </a>
                                                <?php if (userPermission('delete_activity')) {

                                                    if($activilty->weightage==NULL || $activilty->weightage=='' || $activilty->weightage==0){
                                                        $functioncheck = 'delete_activity'; 
                                                    }else{
                                                        $functioncheck = 'cant_delete_activity';
                                                    }
                                                    
                                                    ?>
                                                    <a href="javascript:void(0);" id="deleteActivitypopup" data-toggle="tooltip" title="Delete Activity" type="button" onclick="<?=$functioncheck?>('<?= $activilty->project_task_activity_id; ?>','<?= $activilty->project_task_id; ?>')">
                                                        <span class="list-inline-item"><i class="fas fa-trash color_red"></i></span>
                                                    </a>
                                                <?php } ?>
                                            </ul>
                                        </div>
                                    <?php } ?>
                                    <div class="col-md-1 px-1 text-center dragdropIconForchange  mt-2" style="display:none;">
                                        <ul class="list-inline actionButtonChecked" style="margin-bottom: 20px;">
                                            <a href="javascript:void(0);" data-toggle="tooltip" title="Chnage Sequence" type="button">
                                                <span class="list-inline-item"><i class="fa-solid fa-bars" style="color:black;"></i></span>
                                            </a>
                                        </ul>
                                    </div>
                                </div>
                            </li>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
<?php if (empty($activiltyList)) {
    echo '<div><center> No Activity Available </center></div>';
} ?>
<?php if (userPermission('add_activity')) { ?>
    <div class="btn-toolbar justify-content-center mt-2">
        <?php if( $isProjectPlanVerified==0){ ?>
            <a href="javascript:void(0);" class="btn btn-primary filter_btn mb-5" id="toggleAddActivities">Add Activity</a>
        <?php }?>


        <a href="javascript:void(0);" class="btn btn-primary filter_btn " style="display:none;" id="updateActivitySequence">Update Sequence</a>
    </div>
<?php } ?>
<form class="" id="insert_activity" style="display: none;">
    <div class="mr-2">
        <div class="card-body bg-gray" style="margin-top: -30px;">
            <div class="" style="margin-bottom: -40px;">
                <div class="form-group mb-0 add_multiple_task" id="add_grneral_data">
                    <div class="container-fluid">
                    <div class="row " style="display: flex;">
                        <div class="col-md-2 mb-3 d-none">
                            <input type="text" class="inner form-control activity_ref_id" id="activity_ref_id1" name="activity_ref_id[]" placeholder="Reference Id" />
                            <span id="error_activity_ref_id1" class="text-danger"></span>
                        </div>
                        <div class="col-md-2 mb-3">
                            <input type="text" class="inner form-control activity_title" rowcount="1" id="activity_title1" name="activity_title[]" placeholder="Activity Name" />
                            <input type="hidden" name="rowcount[]" value="1">
                            <span id="error_activity_title1" style="white-space: nowrap;font-size: 11px;top:5px;position: relative;" class="text-danger"></span>
                        </div>

                        <div class="col-md-2 mb-2">
                            <input type="text" class="inner form-control unit_of_measurement" id="unit_of_measurement1" name="unit_of_measurement[]" placeholder="unit of measurement" />
                            <span id="error_unit_of_measurement1" style="white-space: nowrap;font-size: 11px;top:5px;position: relative;" class="text-danger"></span>
                        </div>

                        <div class="col-md-2 mb-2">
                            <input type="text" class="inner form-control target_value decimal" id="target_value1" name="target_value[]" placeholder="Enter Target " />
                            <span id="error_target_value1" style="white-space: nowrap;font-size: 11px;top:5px;position: relative;" class="text-danger"></span>
                        </div>

                        <div class="col-md-3 mb-3">
                            <div class="input-daterange input-group activityLinecontrol" data-provide="datepicker">
                                <div class="pref1">
                                    <input type="text" class="form-control mr-3 text-left" placeholder="Start Date" id="activity_start_date1" name="activity_start_date[]" readonly />
                                    <i class="far fa-calendar-alt prefix1"></i>
                                </div>
                                <div class="pref2">
                                    <input type="text" class="form-control text-left" placeholder="End Date" id="activity_end_date1" name="activity_end_date[]" readonly />
                                    <i class="far fa-calendar-alt prefix2"></i>
                                </div>
                            </div>
                            <span id="error_date1" class="text-danger"></span>
                        </div>
                        <div class="col-md-2 mb-3">
                            <select class="form-control " class="activity_critical" name="activity_critical[]" id="activity_critical1">
                                <option value="no"> No</option>
                                <option value="yes"> Yes</option>
                            </select>
                        </div>
                        <div class="col-md-1 d-none" style="padding: 0px;">
                            <ul class="list-inline add_delete_activity" style="margin-bottom: 20px;">
                                <li class="list-inline-item mt-1">

                                    <a href="javascript:void(0)" data-toggle="tooltip" title="Add Activity" class="btn add_subTask" id="add_grneral" style="color:green;font-size: 14px;"><i class="fas fa-plus"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row justify-content-end">
        <div class="col-lg-12 text-center">
            <ul class="list-inline">
                <li class="list-inline-item w-100">
                    <img id="load_icon" src="<?= base_url('assets/public/loading_icon.gif'); ?>" class="menu-icon">
                    <a class="btn btn-primary saveActivity mt-3 w-25">Save</a>
                </li>
            </ul>
        </div>
    </div>
</form>

<script>
    $(".saveActivity").show();
    $("#load_icon").hide();
</script>

<script>
    $(document).ready(function() {
        
        function addProductSpec(clickBtn, container) {
            var i = 1;
            $('#' + clickBtn).click(function(event) {
                i++;
                var data = '<div class="row row_append ' + clickBtn + '-' + i + '"> <div class="col-lg-12 ml-md-auto padd-0"> <div class=" row align-items-center appendRow"><div class="col-md-2 mb-3"><input type="text" class="inner form-control activity_ref_id" id="activity_ref_id' + i + '" name="activity_ref_id[]" placeholder="Refrence Id"/><span id="error_activity_ref_id' + i + '" class="text-danger"></span></div> <div class="col-md-3 mb-3"> <input type="text" class="inner form-control activity_title" rowcount="' + i + '" id="activity_title' + i + '" name="activity_title[]" placeholder="Activity Name"/> <input type="hidden" name="rowcount[]" value="' + i + '"><span id="error_activity_title' + i + '" class="text-danger"></span> </div> <div class="col-lg-4 mb-3"> <div class="input-daterange input-group activityLinecontrol" data-provide="datepicker"><div class="pref1"> <input type="text" class="form-control mr-3 text-left" placeholder="Start Date" id="activity_start_date' + i + '" name="activity_start_date[]" />  <i class="far fa-calendar-alt prefix1"></i></div><div class="pref2"><input type="text" class="form-control text-left" placeholder="End Date" id="activity_end_date' + i + '" name="activity_end_date[]" /> <i class="far fa-calendar-alt prefix2"></i></div> </div> <span id="error_date' + i + '" class="text-danger"></span> </div> <div class="col-md-2 mb-3"> <select class="form-control" class="activity_critical" id="activity_critical' + i + '" name="activity_critical[]"> <option value="no"> No</option> <option value="yes"> Yes</option> </select> </div><div class="col-md-1" style="padding:0px;"><ul class="list-inline add_delete_activity" style="margin-bottom: 20px;"><li  class="list-inline-item"><a  style="font-size: 14px;color: red;" href="javascript:void(0)" data-toggle="tooltip" title="Delete Activity"  class="btn delete_subTask btn-block btn_del_sm btn-delete" id="' + clickBtn + '-' + i + '"><i class="fas fa-trash"></i></a></li></ul></div> </div> </div> </div>';
                // var data ='<div class="row row_append ' +clickBtn+'-'+i+'"> <div class="col-lg-12 ml-md-auto padd-0"> <div class=" row align-items-center appendRow"><div class="col-md-2 mb-3 d-none"><input type="text" class="inner form-control activity_ref_id" id="activity_ref_id'+i+'" name="activity_ref_id[]" placeholder="Refrence Id"/><span id="error_activity_ref_id'+i+'" class="text-danger"></span></div> <div class="col-md-3 mb-3"><input type="text" class="inner form-control activity_title" rowcount="'+i+'" id="activity_title'+i+'" name="activity_title[]" placeholder="Activity Name"/><input type="hidden" name="rowcount[]" value="'+i+'"><span id="error_activity_title'+i+'" class="text-danger"></span> </div><div class="col-md-2 mb-3"> <input type="text" class="inner form-control unit_of_measurement" rowcount="'+i+'" id="unit_of_measurement'+i+'" name="unit_of_measurement[]" placeholder="unit of measurement"/> <input type="hidden" name="rowcount[]" value="'+i+'"><span id="error_unit_of_measurement'+i+'" class="text-danger"></span></div><div class="col-md-2 mb-3"> <input type="text" class="inner form-control target_value" rowcount="'+i+'" id="target_value'+i+'" name="target_value[]" placeholder="unit of measurement"/> <input type="hidden" name="rowcount[]" value="'+i+'"><span id="error_target_value'+i+'" class="text-danger"></span> </div> <div class="col-lg-3 mb-3"> <div class="input-daterange input-group activityLinecontrol" data-provide="datepicker"><div class="pref1"> <input type="text" class="form-control mr-3 text-left" placeholder="Start Date" id="activity_start_date'+i+'" name="activity_start_date[]" /><i class="far fa-calendar-alt prefix1"></i></div><div class="pref2"><input type="text" class="form-control text-left" placeholder="End Date" id="activity_end_date'+i+'" name="activity_end_date[]" /><i class="far fa-calendar-alt prefix2"></i></div></div><span id="error_date'+i+'" class="text-danger"></span></div> <div class="col-md-2 mb-3"><select class="form-control" class="activity_critical" id="activity_critical'+i+'" name="activity_critical[]"><option value="no"> No</option><option value="yes"> Yes</option></select> </div><div class="col-md-1" style="padding:0px;"><ul class="list-inline add_delete_activity" style="margin-bottom: 20px;"><li  class="list-inline-item"><a  style="font-size: 14px;color: red;" href="javascript:void(0)" data-toggle="tooltip" title="Delete Activity"  class="btn delete_subTask btn-block btn_del_sm btn-delete" id="'+clickBtn+'-'+i+'"><i class="fas fa-trash"></i></a></li></ul></div></div></div></div>';
                $('#' + container).append(data);
            });
        }
        $('body').on('click', '.btn-delete', function() {
            var btnId = $(this).attr('id');
            $("." + btnId + "").remove();
        });

        addProductSpec('add_grneral', 'add_grneral_data');

    });
</script>

<script>
    $('#toggleAddActivities').click(function(event) {
        $('#insert_activity').slideToggle();


    });

    $.fn.toggleHTML = function(a, b) {
        this.html(function(_, html) {
            return html === a ? b : a;
        })
    }

    $('#toggleAddActivities').click(function() {
        $('#toggleAddActivities').toggleHTML('Add Activity', 'Remove Activity');
    })
    
</script>