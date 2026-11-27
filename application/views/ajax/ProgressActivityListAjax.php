<style>
	.task_table_list thead tr th:nth-child(even) {
    width: 30%;
    background: #6a0d0c !important;
	color: white;
	}
	.table-bordered thead td, .table-bordered thead th {font-size: 12px;padding: 10px 1px;}
	.table-bordered td, .table-bordered th { font-size:12px;padding:10px 2px;}
	span.Task_Title {
    background: #ff9f00;
    padding: 5px;
	}
	td{background:white;}
	col:nth-child(odd) {
	background:red;
	}
	
	
	.task_table_list thead tr th:nth-child(odd) {
    width: 8%;
    background: #6a0d0c !important;
	color: white;
	}
	.tooltip + .tooltip > .tooltip-inner {background-color: #000;}
	.col-lg-12.text-right {
    height: 15px !important;
}
.pagetitletext{
	background: #999999;color: #fff;font-size: 12px;
}

@media screen and (min-width: 1920px) {
.pagetitletext {
    font-size: 16px;
}

.task_table_list thead tr th {
    font-size: 15px !important;
}

.table-bordered td {
    font-size: 16px;
}
.task_table_list thead tr th {
    font-size: 16px !important;
    font-weight:  500 !important;
}

table.table-bordered.dataTable tbody th, table.table-bordered.dataTable tbody td {
    font-size: 15px !important;
}
.filter_prodcuts .filter_products_list li .title {
    font-size: 16px;
}

.bmd-form-group .bmd-label-floating {
    font-size: 14px;
}


.filter_prodcuts select, .filter_prodcuts input {
    height: 40px !important;
    font-size: 14px !important;
}


.prefix1 {
    top: 35px;
}

.prefix {
    top: 35px !important;
    left: 254px !important;
}

.filter_prodcuts .filter_products_list li .btn-container .search_btn {
    font-size: 16px;
    margin-top: -3px;
    border-radius: 4px;
}

div.dataTables_wrapper div.dataTables_filter label {
    font-size: 16px;
}

div#project_filter input {
    font-size: 15px !important;
    height: 40px;
}

div.dataTables_wrapper div.dataTables_length label {
    font-size: 16px !important;
}

div.dataTables_wrapper div.dataTables_length select {
    font-size: 15px !important;
}
}
a#next1 {
    margin-top: -10px !important;
    color: #6a0d0c !important;
}

</style>
<div class="col-md-12 pb-2 pt-2 pagetitletext" style="">
    
	<span> <strong>Task Title:</strong> <?php echo substr($taskDetail->task_title,0,40);?><?php if(strlen($taskDetail->task_title)>40){ ?><span title="<?=$taskDetail->task_title?>">...</span><?php } ?> </span>  <span class="float-right"> <strong> Start Date:</strong> <?=date('d-m-Y', strtotime($taskDetail->task_start_date))?> / <strong> End Date:</strong> <?=date('d-m-Y', strtotime($taskDetail->task_end_date))?></span>   
    
</div>

<!-- getEditActivityDetails -->
<table id="task_table_list" class="datatable table table-striped table-bordered task_table_list table-responsive">
    <thead>
        <tr>
            <th class="text-center" style="width: 6%" >S.No.</th>
            <th style="width:20% " class="text-left" >Activity Name</th>
			<th style="width:10% " class="text-left" >Weightage</th>
            <th style="width:10% " class="text-left" >Unit</th>
			<th style="width:7% " class="text-left" >Target</th>
            <th style="width:12% " class="text-center" >Planned Start Date</th>
            <th style="width:12% " class="text-center">Planned End Date</th>
			<th style="width:12% " class="text-center" >Actual Start Date</th>
            <th style="width:12% " class="text-center">Actual End Date</th>
			<!--  <th >Critical</th> -->
            <!-- <th style="width:15% " class="text-center">Cost Allocated(₹)</th> -->
			<th style="width:9% " class="text-center">Physical Progress (%)</th>
			<th style="width:13% " class="text-center">Updated on</th>
			<!-- <th style="width:17% " class="text-center">Financial Progress (%)</th> -->
            <?php if($page=='assigntts' || userPermission('edit_activity') || userPermission('decrease_progress')){ ?>
				<th style="width:10% " class="text-center">Action</th>
			<?php } ?>
		</tr>
	</thead>
    <tbody >
        <?php $i=0; if(isset($activiltyList) && !empty($activiltyList)){ 
            foreach ($activiltyList as $activilty) { $i++; ?>
			
			<tr id="activity_tr_<?=$activilty->project_task_activity_id;?>">
				<td  style="width:6% "class="text-center"><?=$i?></td>
				<td  style="width:20% " class="text-left"><?=$activilty->activity_title;?></td>
				<td  style="width:10% " class="text-left"><?=($activilty->weightage!='' && $activilty->weightage > 0)?$activilty->weightage.'%':'';?></td>
				<td  style="width:10% " class="text-left"><?=$activilty->unit_of_measurement;?></td>
				<td  style="width:7% " class="text-left"><?=$activilty->target_value;?></td>

				<td  style="width:12% " class="text-center" ><?=date('d-m-Y', strtotime($activilty->activity_start_date));?></td>
				<td  style="width:12% " class="text-center"><?=date('d-m-Y', strtotime($activilty->activity_end_date));?></td>
				<td  style="width:12% " class="text-center" ><?=($activilty->actual_start_date!='' && $activilty->actual_start_date!='0000-00-00' && $activilty->actual_start_date!='1970-01-01')?date('d-m-Y', strtotime($activilty->actual_start_date)):'';?></td>
				<td  style="width:12% " class="text-center"><?=($activilty->activity_completed_on!='' && $activilty->activity_completed_on!='0000-00-00'  && $activilty->activity_completed_on!='1970-01-01')?date('d-m-Y', strtotime($activilty->activity_completed_on)):'';?></td>
				<!-- <td><?=ucfirst($activilty->activity_critical);?></td> -->
				<!-- <td  style="width:15% " class="text-center"></?php if($activilty->cost_allocated!=''){ ?></?=moneyFormatIndia($activilty->cost_allocated);?> </?php } ?></td> -->
				<td style="width:9% " class="text-center"><?=$activilty->activity_progress;?>%</td>
				<td style="width:13% " class="text-center"><?=($activilty->updated_on!='' && $activilty->updated_on!='0000-00-00 00:00:00')?date('d-m-Y',strtotime($activilty->updated_on)):''?> </td>
				<?php 
					// $financial_progress=0;
					// if($activilty->expenditure_incurred!=0 && $activilty->cost_allocated!=0){
					// 	$financial_progress = (($activilty->expenditure_incurred/$activilty->cost_allocated)*100);
					// 	if($financial_progress>100)$financial_progress=100;
					// }
					
				?>
				<!-- <td style="width:17% " class="text-center"></?php if($activilty->expenditure_incurred!=''){ ?></?=round($financial_progress, 2);?>% </?php } ?></td> -->
				<?php if($page=='assigntts'|| userPermission('edit_activity') || userPermission('decrease_progress')){ ?>
                    <td class="text-center" style="width:10% " >
                        <!--<ul class="list-inline actions_btn">-->
						<?php if($page=='' && (userPermission('edit_activity') || userPermission('decrease_progress'))){ ?>

							<!-- target="_blank" href="</?=base_url('taskactivity/editactivity/'.$activilty->enc_project_task_activity_id)?>" -->
							<a href='#' id="editActivityProgress" data-activityId="<?=$activilty->enc_project_task_activity_id?>"><i class="fa fa-edit color_green red-tooltip" title="Edit Progress"></i></a>
						<?php } ?>
						<?php if($page && $page=='assigntts'){ ?>
							<a target="_blank" href="<?=base_url('tts/task/createtask?project_id='.$activilty->project_id.'&track_id='.$activilty->project_track_id.'&task_id='.$activilty->grand_parent_task_id.'&activity_id='.$activilty->project_task_activity_id)?>" title="Assign ATS Ticket"><i class="fas fa-user-cog text-primary red-tooltip"></i></a>
						<?php } ?>
						<!-- </ul> -->
					</td>
				<?php } ?>
			</tr>
            <?php } } else{
			echo "<tr><td colspan='6'>No activity available</td></tr>";
		} ?>
	</tbody>
</table>


