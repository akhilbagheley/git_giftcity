 <table class="table table-bordered" id="table1">
 <?php if(@$list_type == 'dpt_data'){ ?>
	<thead>
		<tr>
			<th rowspan="2">S No.</th>
			<th rowspan="2">Name of Department</th>
			<th rowspan="2">Name Of Agency</th>
			<!-- <th rowspan="2">District</th> -->
			<th rowspan="2">Name Of Project</th>
			<th rowspan="2">Project Id</th>
			<th rowspan="2">Cost (Cr)</th>
			<th rowspan="2"><?= $this->lang->line('simhasth_committee_approval'); ?> Status</th>
			<th rowspan="2"><?= $this->lang->line('simhasth_committee_approval'); ?> Cost (Cr)</th>
			<th rowspan="2"><?= $this->lang->line('cs_committee_approval'); ?> Status</th>
			<th rowspan="2"><?= $this->lang->line('cs_committee_approval'); ?> Cost (Cr)</th>
			<th rowspan="2"><?= $this->lang->line('mantri_parishad_approval'); ?> Status</th>
			<th rowspan="2"><?= $this->lang->line('mantri_parishad_approval'); ?> Cost (Cr)</th>
			<th rowspan="2"><?= $this->lang->line('sfc_efc_psc_approvals'); ?> Status</th>
			<th rowspan="2"><?= $this->lang->line('sfc_efc_psc_approvals'); ?> Cost (Cr)</th>
			<th rowspan="2">DPR Status</th>
			<th rowspan="2">DPR Cost (Cr)</th>
			<th rowspan="2">Tender Published</th>
			<th rowspan="2">Latest Tender Call </th>
			<th rowspan="2">Technical Evaluation Status </th>
			<th rowspan="2">Financial Evaluation Status </th>
			<th rowspan="2">Financial Sanction staus</th>
			<th rowspan="2">Financial Sanction Cost (Cr)</th>
			<th rowspan="2">LOI Status</th>
			<th rowspan="2">LOI Date</th>
			<th rowspan="2">Days Since LOI</th>
			<th rowspan="2">Agreement Status</th>
			<th rowspan="2">Agreement Date</th>
			<th rowspan="2">Days Since Agreement</th>
			<th rowspan="2">Work Order Status</th>
			<th rowspan="2">Work Order date</th>
			<th rowspan="2">Days Since Work Order</th>
			<th rowspan="2">Start Date</th>
			<th rowspan="2">End Date</th>
			<th rowspan="2">Days</th>
			<th rowspan="2">Physical Progress ( Actual)</th>
			<th rowspan="2">Physical Progress (Expected)</th>
		</tr>

	</thead>
	<tbody>
	<?php

		$arrStatus = [1=>'Completed',2=>'Pending',3=>'Not Required'];
		$arrStatusTend = [1=>'Yes',0=>'No',2=>'In Process'];

	if(!empty($dpt_pro_list)){ $i=0;
		foreach($dpt_pro_list as $dataVal){ $i++;

		?>
		<tr>
			<td><?php echo $i; ?></td>
			<td><?php echo $dataVal['department_name']; ?></td>
			<td><?php echo $dataVal['agency_name']; ?></td>
			<!-- <td><?php echo $dataVal['district_name']; ?></td> -->
			<td><?php echo $dataVal['project_title']; ?></td>
			<td><?php echo $dataVal['project_id']; ?></td>
			<td><?=!empty($dataVal['totalCostTc'])?$dataVal['totalCostTc']:''; ?></td>
			<td><?php echo $dataVal['division_pending']; ?></td>
			<td><?=!empty($dataVal['division_cost'])?$dataVal['division_cost']:''; ?></td>
			<td><?php echo $dataVal['cs_pending']; ?></td>
			<td><?=!empty($dataVal['costCs'])?$dataVal['costCs']:''; ?></td>
			<td><?php echo $dataVal['mantri_pending']; ?></td>
			<td><?=!empty($dataVal['mantri_cost'])?$dataVal['mantri_cost']:''; ?></td>
			<td><?php echo $dataVal['sfc_pending']; ?></td>
			<td><?=!empty($dataVal['sfc_amount'])?$dataVal['sfc_amount']:''; ?></td>
			<td><?php echo $dataVal['dpr_pending']; ?></td>
			<td><?=!empty($dataVal['dpr_amount'])?$dataVal['dpr_amount']:''; ?></td>
			<td><?php echo $dataVal['tender_successful_pending']; ?></td>
			<td><?php echo $dataVal['latest_call']; ?></td>
			<td><?php echo $dataVal['tech_eval_pending']; ?></td>
			<td><?php echo $dataVal['fin_eval_pending']; ?></td>
			<td><?php echo $dataVal['fin_sanction_pending']; ?></td>
			<td><?=!empty($dataVal['tender_financial_sanction_amount'])?$dataVal['tender_financial_sanction_amount']:''; ?></td>
			<td><?php echo $dataVal['loi_pending']; ?></td>
			<td><?php echo $dataVal['loi_date']; ?></td>
			<td><?php echo !empty($dataVal['days_loi'])?$dataVal['days_loi']:''; ?></td>
			<td><?php echo $dataVal['agreement_pending']; ?></td>
			<td><?php echo $dataVal['agreement_date']; ?></td>
			<td><?php echo !empty($dataVal['days_agreement_date'])?$dataVal['days_agreement_date']:''; ?></td>
			<td><?php echo $dataVal['work_order_pending']; ?></td>
			<td><?php echo $dataVal['work_order_issued_date']; ?></td>
			<td><?php echo !empty($dataVal['days_order_date'])?$dataVal['days_order_date']:''; ?></td>
			<td><?php echo $dataVal['project_start_date']; ?></td>
			<td><?php echo $dataVal['project_completion_date']; ?></td>
			<td><?php echo $dataVal['duration']; ?></td>
			<td><?php echo $dataVal['physical_progress']; ?></td>
			<td><?php echo $dataVal['physical_progress_expected']; ?></td>

		</tr>
	<?php } } else{ ?>

	<?php } ?>
	</tbody>
	<?php } ?>

</table>