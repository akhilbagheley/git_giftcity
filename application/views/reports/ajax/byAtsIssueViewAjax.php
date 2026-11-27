 <table class="table table-bordered" id="table1"> 
 <?php if(@$list_type == 'dpt_data'){ ?>
	<thead>
		<tr>
			<th>S No.</th>
			<th style="width:278px;text-align:left;padding:5px 7px;">Department Name	</th>
			<th style="width:100px;">Project ID</th>
			<th style="width:278px;text-align:left;padding:5px 7px;">Project Name</th>
			<th>Total no. of issues</th>
			<th>Total no. of issues pending</th>
			<th>Total no. of issues closed</th>
		</tr>
	</thead>
	<tbody>
	<?php 
	$k=0;
	if(!empty($dpt_pro_list)){ 
		foreach($dpt_pro_list as $dataVal){ 
		if($dataVal['total_issues'] > 0 || $dataVal['total_pending'] > 0 || $dataVal['total_completed'] > 0){
			$k++;
		?>
		<tr>
			<td><?php echo $k; ?></td>
			<td style="text-align:left;padding:5px 7px;"><?php echo $dataVal['department_name']; ?></td>
			<td><?php echo $dataVal['project_id']; ?></td>
			<td style="text-align:left;padding:5px 7px;"><?php echo $dataVal['project_title']; ?></td>
			<td><?php echo $dataVal['total_issues']; ?></td>
			<td><?php echo $dataVal['total_pending']; ?></td>
			<td><?php echo $dataVal['total_completed']; ?></td>
		</tr>
	<?php } } } else{ ?>
	<?php } ?>
	</tbody>
	<?php } ?>  
</table>	
	