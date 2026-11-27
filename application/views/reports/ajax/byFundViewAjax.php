 <table class="table table-bordered" id="table1">
 <?php if(@$list_type == 'dpt_data'){ ?>
	<thead>
		<tr>
			<th>S No.</th>
			<th style="width:200px;text-align:left;padding:5px 7px;">Department Name	</th>
			<th style="width:68px;">Project ID</th>
			<th style="width:250px;text-align:left;padding:5px 7px;">Project Name</th>
			<th>Simhasth Sanctioned</th>
			<th>Fund Sanctioned <br>( ₹ in Lakhs)</th>
			<th style="width:100px;">Fund Released <br>( ₹ in Lakhs)</th>
			<th  style="width:100px;">Fund Spent<br>( ₹ in Lakhs)</th>
			<th>% Fund Spent by Fund Released</th>
			<th>% Fund Spent by Fund Sanctioned</th>
		</tr>
	</thead>
	<tbody>
	<?php 
	if(!empty($dpt_pro_list)){ $i=0;
		foreach($dpt_pro_list as $dataVal){ $i++;	?>
		<tr>
			<td><?php echo $i; ?></td>
			<td style="text-align:left;padding:5px 7px;"><?php echo $dataVal['department_name']; ?></td>
			<td><?php echo $dataVal['project_id']; ?></td>
			<td style="text-align:left;padding:5px 7px;"><?php echo $dataVal['project_title']; ?></td>
			<td><?php echo $dataVal['is_kumbh']; ?></td>
			<td><?php echo $dataVal['project_budget_cost']; ?></td>
			<td><?php echo $dataVal['total_sanctionde']; ?></td>
			<td><?php echo $dataVal['total_released']; ?></td>
			<td><?php echo $dataVal['spent_per']; ?></td>
			<td><?php echo $dataVal['release_per']; ?></td>
		</tr>
	<?php } } else{ ?>
	<?php } ?>
	</tbody>
	<?php } ?>  
</table>	
	