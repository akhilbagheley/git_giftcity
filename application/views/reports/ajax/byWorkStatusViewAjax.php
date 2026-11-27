  <table class="table table-bordered" id="table1">
 <?php if(@$list_type == 'dpt_data'){ ?>
	<thead>
		<tr>
			<th>S No.</th>
			<th style="width: 278px;text-align:left;padding:5px 7px;">Department Name</th>
			<th>Total No. of projects</th>
			<th>Project not started</th>
			<th>Project in progress</th>
			<th>0%</th>
			<th>1 to 25%</th>
			<th>26 to 50%</th>
			<th>51 to 75%</th>
			<th>76 to 99%</th>
			<th>100% completed</th>
			<th>Fund Approved (₹ in Lakhs)</th>
			<th>Fund Released (₹ in Lakhs)</th>
			<th>Fund Spent (₹ in Lakhs)</th>
			
		</tr>
	</thead>
	<tbody>
	<?php 
	if(!empty($dpt_pro_list)){ $i=0;
		foreach($dpt_pro_list as $dataVal){ $i++;	?>
		<tr>
			<td><?php echo $i; ?></td>
			<td style="text-align:left;padding:5px 7px;"><?php echo $dataVal['department_name']; ?></td>
			<td><?php echo $dataVal['total_project']; ?></td>
			<td><?php echo $dataVal['total_project_notstarted']; ?></td>
			<td><?php echo $dataVal['total_project_inprogress']; ?></td>
			<td><?php echo $dataVal['per0']; ?></td>
			<td><?php echo $dataVal['per1_25']; ?></td>
			<td><?php echo $dataVal['per26_50']; ?></td>
			<td><?php echo $dataVal['per51_75']; ?></td>
			<td><?php echo $dataVal['per76_99']; ?></td>
			<td><?php echo $dataVal['total_project_completed']; ?></td>
			<td><?php echo $dataVal['total_approved']; ?></td>
			<td><?php echo $dataVal['total_sanctionde_fund']; ?></td>
			<td><?php echo $dataVal['total_released_fund']; ?></td>

		</tr>
	<?php } } else{ ?>
	<?php } ?>
	</tbody>
	<?php } ?>   
	
	
	
	<?php if(@$list_type == 'pro_data'){ ?>
	<thead>
		<tr>
			<th>S No.</th>
			<th style="width: 278px;text-align:left;padding:5px 7px;">Department Name</th>
			<th style="width: 100px;">Project ID</th>
			<th style="text-align:left;padding:5px 7px;">Project Title</th>
			<th>Actual Progress (%)</th>
			<th>Required Progress (%)</th>
			<th>Fund Approved (₹ in Lakhs)</th>
			<th>Fund Released (₹ in Lakhs)</th>
			<th>Fund Spent (₹ in Lakhs)</th>
		</tr>
	</thead>
	<tbody>
	<?php 
	if(!empty($pro_data)){ $i=0;
		foreach($pro_data as $dataVal){ $i++;	?>
		<tr>
			<td><?php echo $i; ?></td>
			<td style="text-align:left;padding:5px 7px;"><?php echo $dataVal['department_name']; ?></td>
			<td><?php echo $dataVal['project_id']; ?></td>
			<td style="text-align:left;padding:5px 7px;"><?php echo $dataVal['project_title']; ?></td>
			<td><?php echo $dataVal['actual_progress']; ?></td>
			<td><?php echo $dataVal['required_progress']; ?></td>
			<td><?php echo $dataVal['total_approved']; ?></td>
			<td><?php echo $dataVal['total_sanctionde_fund']; ?></td>
			<td><?php echo $dataVal['total_released_fund']; ?></td>
		</tr>
	<?php } } else{ ?>
	<?php } ?>
	</tbody>
	<?php } ?> 
	
	</table>