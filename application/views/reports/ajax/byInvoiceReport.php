<table class="table table-bordered" id="table1">
	<thead>
	<tr>
		<th>S No.</th>
		<th style="width:278px;text-align:left;padding:5px 7px;">Department Name	</th>
		<th style="width:278px;text-align:left;padding:5px 7px;">Project Name</th>
		<th>Miltestone</th>
		<th>No. of Invoice Submitted</th>
		<th>Invoice Amount Submitted</th>
		<th>No. of Invoice Approved</th>
		<th>Invoice Amount Approved</th>
		<th>No. of Invoice Payment Released</th>
		<th>Invoice Amount Payment Released</th>
		<th>Penalties</th>
	</tr>
    </thead>
	<tbody>
		<?php 
		$k=0;
		if(!empty($dpt_pro_list)){ 
			foreach($dpt_pro_list as $dataVal){ $k++;
            ?>
				<tr>
					<td><?php echo $k; ?></td>
					<td style="text-align:left;padding:5px 7px;"><?php echo $dataVal['department_name']; ?></td>
					<td style="text-align:left;padding:5px 7px;"><?php echo $dataVal['project_title']; ?></td>
					<td><?php echo $dataVal['miltestone']; ?></td>
					<td><?php echo $dataVal['invoice_submitted_count']; ?></td>
					<td><?php echo $dataVal['invoice_submitted_amount']; ?></td>
					<td><?php echo $dataVal['approved_invoice_count']; ?></td>
					<td><?php echo $dataVal['approved_invoice_amount']; ?></td>
					<td><?php echo $dataVal['payment_rel_invoice_count']; ?></td>
					<td><?php echo $dataVal['payment_rel_invoice_amount']; ?></td>
					<td><?php echo $dataVal['relese_penalty_amount']; ?></td>

				
				</tr>
			<?php
           
			}
		}	
			?>
	</tbody>	
</table>