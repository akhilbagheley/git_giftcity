 <table class="table table-bordered" id="table1">
 <?php if(@$list_type == 'dpt_data'){ ?>
	<thead>
		<tr>
			<th style="width: 4%;">S No.</th>
			<th style="width:278px;text-align:left;padding:5px 7px;">Department Name</th>
			<th style="width:100px;">Project ID</th>
			<th style="width:290px;text-align:left;padding:5px 7px;">Project Name</th>
			<th style="width: 7%;">Total No. of Activities</th>
			<th>Total No. of Activities not started</th>
			<th>Total No. of Activities in progress</th>
			<th>Total No. of Activities Completed</th>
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
			<td style="width:222px;text-align:left;padding:5px 7px;"><?php echo $dataVal['project_title']; ?></td>
			<td><?php echo $dataVal['total_activity']; ?></td>
			<td><?php echo $dataVal['total_activity_notstarted']; ?></td>
			<td><?php echo $dataVal['total_activity_inprogress']; ?></td>
			<td><?php echo $dataVal['total_activity_completed']; ?></td>
		</tr>
	<?php } } else{ ?>
	<?php } ?>
	</tbody>
	<?php } ?> 
</table>	
	