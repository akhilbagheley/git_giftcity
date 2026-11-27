 <table class="table table-bordered" id="table1">
 <?php if(@$list_type == 'dpt_data'){ ?>
	<thead>
		<tr>
			<th rowspan="2">S No.</th>
			<th rowspan="2">Department</th>
			<th rowspan="2">No. of Works</th>
			<th rowspan="2">Cost (Cr)</th>
			<th rowspan="2"><?= $this->lang->line('simhasth_committee_approval');?></th>
			<th rowspan="2"><?= $this->lang->line('cs_committee_approval');?></th>
			<th rowspan="2"><?= $this->lang->line('mantri_parishad_approval');?></th>
			<th rowspan="2"><?= $this->lang->line('sfc_efc_psc_approvals');?></th>
			<th rowspan="2">DPR Pending</th>
			<th rowspan="2">Tender Status</th>
			<th rowspan="2">Technical Evaluation Pending</th>
			<th rowspan="2">Financial Evaluation Pending</th>
			<th rowspan="2">Financial Sanction Pending</th>
			<th rowspan="2">LOI Pending</th>
			<th rowspan="2">Agreement Pending</th>
			<th rowspan="2">Work Order Pending</th>
			<th rowspan="2">Project Plan Pending</th>
			<th rowspan="2"><?= $this->lang->line('implementation_started') ?></th>
			<th rowspan="2">No Physical Progress</th>
		</tr>
	</thead>
	<tbody>
	<?php 
	
	function setZeroValue($value){
		$val = (float) $value;
		return ($val > 0) ? rtrim(rtrim(number_format($val, 3, '.', ''), '0'), '.') : '';
	}

	
		$noOfWork 		= 0;
		$noOfcost 		= 0;
		
		$arrStatus = [1=>'Completed',2=>'Pending',3=>'Not Required'];
		$arrStatusTend = [1=>'Yes',0=>'No',2=>'In Process'];
		
	if(!empty($dpt_pro_list)){ $i=0;
		foreach($dpt_pro_list as $dataVal){ $i++;	
		
		?>
		<tr  class="viewProjects" style="cursor:pointer" data-id="<?= $dataVal['department_id'] ?>" data-type="<?= $dataVal['type'] ?>">
			<td><?php echo $i; ?></td>
			<td><?php echo $dataVal['department_name']; ?></td>
			<td><?php echo $dataVal['no_of_project']; ?></td>
			<td><?=setZeroValue($dataVal['cost']); ?></td>
			<td><?=setZeroValue($dataVal['division_pending']); ?></td>
			<td><?=setZeroValue($dataVal['cs_pending']); ?></td>
			<td><?=setZeroValue($dataVal['mantri_pending']); ?></td>
			<td><?=setZeroValue($dataVal['sfc_pending']); ?></td>
			<td><?=setZeroValue($dataVal['dpr_pending']); ?></td>
			<td><?=setZeroValue($dataVal['tender_successful_pending']); ?></td>
			<td><?=setZeroValue($dataVal['tech_eval_pending']); ?></td>
			<td><?=setZeroValue($dataVal['fin_eval_pending']); ?></td>
			<td><?=setZeroValue($dataVal['fin_sanction_pending']); ?></td>
			<td><?=setZeroValue($dataVal['loi_pending']); ?></td>
			<td><?=setZeroValue($dataVal['agreement_pending']); ?></td>
			<td><?=setZeroValue($dataVal['work_order_pending']); ?></td>
			<td><?=setZeroValue($dataVal['project_plan_pending']); ?></td>
			<td><?=setZeroValue($dataVal['implementation_started']); ?></td>
			<td><?=setZeroValue($dataVal['no_physical_progress']); ?></td>
			
			
		</tr>
	<?php } } else{ ?>
		
	<?php } ?>
	</tbody>
	<?php } ?>  
		
	
	
	
	
</table>