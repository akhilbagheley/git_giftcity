<table id="task_table_list" class="datatable table table-striped table-bordered task_table_list table-responsive">
    <thead>
        <tr>
            <th >S.No.</th>
            <th style="width: 29%;">Activity Name</th>
            <th >Start Date</th>
            <th >End Date</th>
            <th >Critical</th>
            <th >Progress (%)</th>
            <th >Action</th>
        </tr>
    </thead>
    <tbody>
        <?php $i=0; if(isset($activiltyList) && !empty($activiltyList)){ 
            foreach ($activiltyList as $activilty) { $i++; ?>

                <tr id="activity_tr_<?=$activilty->project_task_activity_id;?>">
                    <th data-title="S.No."><?=$i?></th>
                    <th data-title="Activity Name"><?=$activilty->activity_title;?></th>
                    <td data-title="Start Date"><?=date('d-m-Y', strtotime($activilty->activity_start_date));?></td>
                    <td data-title="End Date"><?=date('d-m-Y', strtotime($activilty->activity_end_date));?></td>
                    <td data-title="Critical"><?=$activilty->activity_critical;?></td>
                    <td data-title="Progress (%)"><?=$activilty->activity_progress;?></td>
                    <td data-title="Action">
                        <ul class="list-inline actions_btn">
                            <?php if($page==''){ ?>
                                <a target="_blank" href="<?=base_url('taskactivity/editactivity/'.$activilty->enc_project_task_activity_id)?>"><li class="list-inline-item"><i class="fa fa-edit color_green"></i></li></a>
                            <?php } ?>
                                <?php if($page && $page=='assigntts'){ ?>
                                <a target="_blank" href="<?=base_url('tts/task/createtask?project_id='.$activilty->project_id.'&track_id='.$activilty->project_track_id.'&task_id='.$activilty->grand_parent_task_id.'&activity_id='.$activilty->project_task_activity_id)?>" data-toggle="tooltip" title="Assign TTS Task"><li class="list-inline-item"><i class="fas fa-user-cog text-primary"></i></li></a>
                            <?php } ?>
                            </ul>
                    </td>
                </tr>
            <?php } } else{
                echo "<tr><td colspan='6'>No activity available</td></tr>";
            } ?>
        </tbody>
    </table>