<?php if(!empty($list)){ ?>

<table class="table table-bordered datatable">
    <thead class="bg-primary text-white">
        <tr>
            <th>#</th>

            <?php if($type == 'totalproject' || $type=='inspection_report_submitted' || $type=='ncr_raised'|| $type=='in_progress' || $type=='atr_submitted' || $type=='atr_rejected' || $type=='atr_closed' || $type=='ncr_complied' || $type=='inspection_closed' || $type=='atr_resubmitted' || $type=='atr_pending'
            || $type=='delay_7_days' || $type=='delay_15_days' || $type=='delay_30_days'){ ?>
                <th>Project</th>
                 <th>Project ID</th>
                <th>Department</th>
                <th>Premises</th>
                <th>Inspection Date</th>
                <th>Observation</th>
                <?php if( 
                $type=='atr_rejected' || $type=='atr_resubmitted' ||  $type=='ncr_complied' || $type=='atr_submitted' ||  $type=='atr_closed' || $type=='in_progress' ||  $type=='ncr_raised' || $type=='inspection_report_submitted'){ ?>
                <th>Remark</th>
                <?php } ?>
                <th>Status</th>
                <?php if( $type== 'totalproject' || $type=='inspection_closed' ){ ?>
                <th>Inspection Wise Status</th>
                 <?php } ?>
                <th>Last Updated</th>

            <?php } else if($type == 'inspection_raised' || $type == 'inspection_pending' || $type=='inspection_delayed'){ ?>
                <th>Project</th>
                 <th>Project ID</th>
                <th>Department</th>
                <th>Ticket Name</th>
                <th>Due Date</th>
                <th>Assigned To</th>
               
                <th>Priority</th>
                <th>Created By</th>
                <th>Created Date</th>
                
                <th>Status</th>
            <?php } ?>

        </tr>
    </thead>

    <tbody>
        <?php foreach($list as $i=>$row){ ?>
            <tr>
                <td><?= $i+1 ?></td>

                <?php if($type == 'totalproject' || $type=='inspection_report_submitted' || $type=='ncr_raised' || $type=='in_progress' || $type=='atr_submitted' || $type=='atr_rejected'|| $type=='atr_closed' || $type=='ncr_complied' || $type=='inspection_closed' || $type=='atr_resubmitted' || $type=='atr_pending' || $type=='delay_7_days' || $type=='delay_15_days' || $type=='delay_30_days'){ ?>
                    <td><?= $row->project_title ?? '-' ?></td>
                    <td><?= $row->project_code ?? '-' ?></td>
                    <td><?= $row->department ?? '-' ?></td>
                    <td><?= $row->tpi_premises ?? '-' ?></td>
                    <td><?= $row->inspection_date ?? '-' ?></td>
                    <td><?= $row->description ?? '-' ?></td>
                     <?php if( 
                      $type=='atr_rejected' ||  $type=='atr_resubmitted'|| $type=='ncr_complied' || $type=='atr_submitted'
                     || $type=='atr_closed' || $type=='in_progress' ||  $type=='ncr_raised' ||$type=='inspection_report_submitted'){ ?>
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

                <?php } else if($type == 'inspection_raised' || $type == 'inspection_pending' || $type=='inspection_delayed'){ ?>
                    <td><?= $row->project_title ?? '-' ?></td>
                    <td><?= $row->project_code ?? '-' ?></td>
                    <td><?= $row->department ?? '-' ?></td>
                    <td><?= $row->tts_task_title ?? '-' ?></td>
                    <td><?= $row->due_date ?? '-' ?></td>
                    <td><?= $row->assigned_to ?? '-' ?></td>
                    
                    <td><?= $row->priority ?? '-' ?></td>
                    <td><?= $row->created_by_name ?? '-' ?></td>
                    <td><?= $row->created_date ?? '-' ?></td>
                    <td><?= $row->task_status ?? '-' ?></td>
                <?php } ?>

            </tr>
        <?php } ?>
    </tbody>
</table>

<?php } else { ?>
    <p>No data found</p>
<?php } ?>