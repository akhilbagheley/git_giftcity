 <table class="table table-bordered" id="table1">
 <?php if(@$list_type == 'dpt_data'){ ?>
	<thead>
		<tr>
			<th>S No.</th>
			<th style="width:200px;">Department Name	</th>
			<th style="width:68px;">Project ID</th>
			<th style="width:250px;">Project Name</th>
			<th>Kumbh Sanctioned</th>
			<th>Fund Sanctioned <br>( ₹ in Lakhs)</th>
			<th style="width:100px;">Fund Released <br>( ₹ in Lakhs)</th>
			<th  style="width:100px;">Fund Spent<br>( ₹ in Lakhs)</th>
			<!-- <th>% Fund Spent by Fund Released</th>
			<th>% Fund Spent by Fund Sanctioned</th> -->
			<th>Download Report</th>
		</tr>
	</thead>
	<tbody>
	<?php
	if(!empty($dpt_pro_list)){ $i=0;
		foreach($dpt_pro_list as $dataVal){ $i++;	?>
		<tr>
			<td><?php echo $i; ?></td>
			<td><?php echo $dataVal['department_name']; ?></td>
			<td><?php echo $dataVal['project_id']; ?></td>
			<td><?php echo $dataVal['project_title']; ?></td>
			<td><?php echo $dataVal['is_kumbh']; ?></td>
			<td><?php echo $dataVal['project_budget_cost']; ?></td>
			<td><?php echo $dataVal['total_sanctionde']; ?></td>
			<td><?php echo $dataVal['total_released']; ?></td>
			<!-- <td><?php echo $dataVal['spent_per']; ?></td>
			<td><?php echo $dataVal['release_per']; ?></td> -->
			<td> <a type="button" class="border border-white btn-light font-size-16 px-3 py-1 rounded"  href="<?= base_url('Reports/ucReportsPdf?project_id='.$dataVal['pro_id']) ?>"><span class="fa fa-file-pdf-o text-danger"></span></a> </td>
		</tr>
	<?php } } else{ ?>
	<?php } ?>
	</tbody>
	<?php } ?>
</table>
