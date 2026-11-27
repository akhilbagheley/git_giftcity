 <table class="table table-bordered" id="table1">
 <?php if(@$list_type == 'dpt_data'){ ?>
	<thead>
		<tr>
			<th>S No.</th>
			<th>Name of Department</th>
			<th>Name Of Agency</th>
			<!-- <th>District</th> -->
			<th>Name Of Project</th>
			<th>Project Id</th>
			<th>Project Added Date & Time</th>
			<th>Last Update Dtate & Time</th>
			<th>Days Since last updated</th>
			<th>Last Update by </th>
		</tr>
	</thead>
	<tbody>
	<?php

		$noOfWork 		= 0;
		$noOfcost 		= 0;
		$noOfcostSin 	= 0;
		$noOftotalCostPPPt 		= 0;
		$noOfdepartmentCostAmnt = 0;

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
			<td><?=!empty($dataVal['created_on'])?$dataVal['created_on']:''; ?></td>
			<td><?=!empty($dataVal['updated_on'])?$dataVal['updated_on']:''; ?></td>
			<td><?=!empty($dataVal['duration'])?$dataVal['duration']:''; ?></td>
			<td><?php echo $dataVal['updated_by']; ?></td>
		</tr>
	<?php } } else{ ?>

	<?php } ?>
	</tbody>
	<?php } ?>

</table>