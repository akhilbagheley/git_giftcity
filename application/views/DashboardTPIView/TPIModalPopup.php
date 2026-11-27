<?php if(!empty($list)){ ?>

<table class="table table-bordered datatable">
    <thead class="bg-primary text-white">
        <tr>
            <th># </th>

            <?php if(($type == 'totalproject' || $type=='inspection_report_within_3_days' || $type=='inspection_report_days_4_10' || $type=='inspection_report_days_11_30' || $type=='inspection_report_above_30_days' || $type=='inspection_report_submitted' || $type =='compliance_in_7_days' || $type =='compliance_in_15_days' || $type =='compliance_in_30_days' || $type=='ncr_raised'|| $type=='in_progress' || $type=='atr_submitted' || $type=='atr_submitted_not_verified'|| $type=='atr_submitted_atr_rejected'|| $type=='ncr_resolved_atr_complied' || $type=='atr_submitted_Reverification' || $type=='atr_rejected' || $type=='ncr_Resolved' || $type=='ncr_resolved_atr_closed' || $type=='ncr_resolved_atr_closed' || $type=='ncr_complied' || $type=='inspection_closed' || $type=='atr_resubmitted' || $type=='atr_pending'
            || $type=='delay_7_days' || $type=='delay_15_days' || $type=='delay_30_days' ) && $type != 'inspection_raised'){ ?>
                <th>Project</th>
                 <th>Project ID</th>
                <th>Department</th>
                <th>Premises</th>
                <th>Inspection Date</th>
                <th>Observation</th>
                <th>Observation Type</th>
                <?php if( 
                $type=='atr_rejected' || $type=='atr_resubmitted' ||  $type=='ncr_complied' || $type=='atr_submitted' || $type=='atr_submitted_not_verified'|| $type=='atr_submitted_atr_rejected'|| $type=='ncr_resolved_atr_complied' || $type=='atr_submitted_Reverification' ||  $type=='ncr_Resolved' || $type=='ncr_resolved_atr_closed' || $type=='ncr_resolved_atr_closed' || $type=='in_progress' ||  $type =='compliance_in_7_days' || $type =='compliance_in_15_days' || $type =='compliance_in_30_days' || $type=='ncr_raised' || $type=='inspection_report_submitted'){ ?>
                <th>Remark</th>
                <?php } ?>
                <th>Status</th>
                <?php if( $type== 'totalproject' || $type=='inspection_closed' ){ ?>
                <th>Inspection Wise Status</th>
                 <?php } ?>
                <th>Last Updated</th>

            <?php } else if($type == 'inspection_raised' || $type == 'inspection_pending' || $type=='inspection_delayed' || $type=='inspection_upcoming'){ ?>
                <th> Project</th>
                <th> Project ID</th>
                <th> Department</th>

                <th> Task Refrence</th>
                <th> Ticket Name</th>
                <th> Description</th>
                <th> Due Date</th>
                <th> Assigned To</th>
               
                <!-- <th>Priority</th> -->
                <th> Created By</th>
                <th> Created Date</th>
                
                <th> Status</th>

                <th> Site Visit Done</th>
                <th> Site Inspection Date</th>
                <th> Inspection Report ID</th>
            <?php } ?>

        </tr>
    </thead>

    <tbody>
        <?php foreach($list as $i=>$row){ ?>
            <tr>
                <td><?= $i+1 ?></td>

                <?php if(($type == 'totalproject' || $type=='inspection_report_within_3_days' || $type=='inspection_report_days_4_10' || $type=='inspection_report_days_11_30' || $type=='inspection_report_above_30_days' || $type=='inspection_report_submitted' || $type =='compliance_in_7_days' || $type =='compliance_in_15_days' || $type =='compliance_in_30_days' || $type=='ncr_raised' || $type=='in_progress' || $type=='atr_submitted' || $type=='atr_submitted_not_verified'|| $type=='atr_submitted_atr_rejected'|| $type=='ncr_resolved_atr_complied' || $type=='atr_submitted_Reverification' || $type=='atr_rejected'|| $type=='ncr_Resolved' || $type=='ncr_resolved_atr_closed' || $type=='ncr_resolved_atr_closed' || $type=='ncr_complied' || $type=='inspection_closed' || $type=='atr_resubmitted' || $type=='atr_pending' || $type=='delay_7_days' || $type=='delay_15_days' || $type=='delay_30_days') && $type != 'inspection_raised'){ ?>
                    <td><?= $row->project_title ?? '-' ?></td>
                    <td><?= $row->project_code ?? '-' ?></td>
                    <td><?= $row->department ?? '-' ?></td>
                    <td><?= $row->tpi_premises ?? '-' ?></td>
                    <td><?= $row->inspection_date ?? '-' ?></td>
                    <td><?= $row->description ?? '-' ?></td>
                    <td><?= $row->observation_Type ?? '-' ?></td>
                     <?php if( 
                      $type=='atr_rejected' ||  $type=='atr_resubmitted'|| $type=='ncr_complied' || $type=='atr_submitted' || $type=='atr_submitted_not_verified'|| $type=='atr_submitted_atr_rejected'|| $type=='ncr_resolved_atr_complied' || $type=='atr_submitted_Reverification'
                     || $type=='ncr_Resolved' || $type=='ncr_resolved_atr_closed' || $type=='ncr_resolved_atr_closed' || $type=='in_progress' ||  $type =='compliance_in_7_days' || $type =='compliance_in_15_days' || $type =='compliance_in_30_days' || $type=='ncr_raised' ||$type=='inspection_report_submitted'){ ?>
                    <td> <small style="color:#555;">
                        <?= !empty($row->latest_remark) ? $row->latest_remark : '-' ?>
                    </small><br>

                    <small style="color:#777;">
                       <b> <?= !empty($row->remark_by) ? 'By: '.$row->remark_by : '' ?></b>
                    </small></td>
                    <?php } ?>
                    <td><?= $row->ncr_atr_status ?? '-' ?></td>
                    
                   <?php if( $type== 'totalproject'  || $type=='inspection_closed'){ ?>
                   <td><?= $row->inspection_wise_status ?? '-' ?></td>
                     <?php } ?>
                    <td><?= $row->last_updated ?? '-' ?></td>

                <?php } else if($type == 'inspection_raised' || $type == 'inspection_pending' || $type=='inspection_delayed' || $type=='inspection_upcoming'){ ?>
                    <td> <?= $row->project_title ?? '-' ?></td>
                    <td> <?= $row->project_code ?? '-' ?></td>
                    <td> <?= $row->department ?? '-' ?></td>
                    <td> <?= getTaskNameByTaskId($row->project_task_id) ?? '-' ?></td>
                    <td> <?= $row->tts_task_title ?? '-' ?></td>
                    <td> <?= $row->tts_task_description ?? '-' ?></td>
                    <td> <?= $row->due_date ?? '-' ?></td>
                    <td> <?= $row->assigned_to ?? '-' ?></td>
                    <!-- <td><= $row->priority ?? '-' ?></td> -->
                    <td> <?= $row->created_by_name ?? '-' ?></td>
                    <td> <?= $row->created_date ?? '-' ?></td>
                    <td> <?= $row->task_status ?? '-' ?></td>
                    <td> <?php if($row->tts_task_status_id_type==1){echo 'Yes';}else if($row->tts_task_status_id_type==0){echo 'No';}else{echo '';}?></td>
                    <td> <?= ($row->inspection_date!='' && $row->inspection_date!='0000-00-00' && $row->inspection_date!=NULL && $row->inspection_date!='1970-01-01' )?date('d-m-Y',strtotime($row->inspection_date)):''?></td>
                    <td> <?= ($row->inspection_id!='' && $row->inspection_id!=NULL && $row->inspection_id!='0' )?gettpiCodeByTPIid($row->inspection_id):''?></td>
                <?php } ?>

            </tr>
        <?php } ?>
    </tbody>
</table>

<?php } else { ?>
    <p>No data found</p>
<?php } ?>