 <table class="table table-bordered" id="table1">
 <?php if(@$list_type == 'dpt_data'){ ?>
	<thead>
		<tr>
			<th>S No.</th>
			<th style="width:222px;text-align:left;padding:5px 7px;">Department Name</th>
			<th style="width:278px;text-align:left;padding:5px 7px;">Project Name</th>
			<th>Actual Physical Progress (%)</th>
			<th>Required Progress (%)</th>
			<th>Total Funds Approved <br>( ₹ in Lakhs)</th>
			<th>Total Funds Spent <br>( ₹ in Lakhs)</th>
		</tr>
	</thead>
	<tbody>
	<?php 
	if(!empty($dpt_pro_list)){ $i=0;
		foreach($dpt_pro_list as $dataVal){ $i++;	?>
		<tr>
			<td><?php echo $i; ?></td>
			<td style="text-align:left;padding:5px 7px;"><?php echo $dataVal['department_name']; ?></td>
			<td style="text-align:left;padding:5px 7px;"><?php echo $dataVal['project_title']; ?></td>
			<td><?php echo $dataVal['actual_progress']; ?></td>
			<td><?php echo $dataVal['required_progress']; ?></td>
			<td><?php echo $dataVal['total_sanctionde']; ?></td>
			<td><?php echo $dataVal['total_spent']; ?></td>
		</tr>
	<?php } } else{ ?>
		
	<?php } ?>
	</tbody>
	<?php } ?>   
	
	
	
	<?php if(@$list_type == 'pro_data'){ ?>
	<thead>
		<tr>
			<th>S No.</th>
			<th>Physical progress (%)</th>
			<th>Total Funds Approved <br>( ₹ in Lakhs)</th>
			<th>Total Funds Released <br>( ₹ in Lakhs)</th>
			<th>Total Funds Spent <br>( ₹ in Lakhs)</th>
		</tr>
	</thead>
	<tbody>
	<?php 
	if(!empty($pro_data)){ $i=0;
		foreach($pro_data as $dataVal){ $i++;	?>
		<tr>
			<td><?php echo $i; ?></td>
			<td><?php echo $dataVal['actual_progress']; ?></td>
			<td><?php echo $dataVal['total_sanctionde']; ?></td>
			<td><?php echo $dataVal['total_released']; ?></td>
			<td><?php echo $dataVal['total_spent']; ?></td>
		</tr>
	<?php } } else{ ?>
		
	<?php } ?>
	</tbody>
	<?php } ?> 
</table>