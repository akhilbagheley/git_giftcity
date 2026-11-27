 <div class="table-responsive">
 <table class="table table-bordered" id="table1">
 <thead>
 	<tr>
		<th style="width:4%;">S No.</th>
		<th style="width:7%;">Department</th>
		<th style="width:11%;">Project Name</th>
		<th style="width:7%;">Simhasth Project</th>
		<th style="width:6%;">Nodal Officer</th>
		<th style="width:6%;">Project Status</th>
		<th style="width:4%;">Project Type</th>
		<th style="width: 3%;">Fund Sanctioned(₹ in Lakhs)</th>
		<th style="width: 3%;">Fund Released(₹ in Lakhs)</th>
		<th style="width: 3%;">Fund Utilised(₹ in Lakhs)</th>
		<th style="width: 6%;">Required Progress Last Month(%)</th>
		<th style="width: 6%;">Actual Progress Last Month(%)</th>
		<th style="width: 6%;">Required Progress(%)</th>
		<th style="width: 4%;">Actual Progress(%)</th>
	</tr>
 </thead>
 <tbody>
     <?php
	if(!empty($dpt_pro_list)){ $i=0;
		foreach($dpt_pro_list as $dataVal){ $i++;	?>
    	<tr>
			
			<td><?php echo $i; ?></td><!--sr no-->
			<td style="text-align:left;padding:5px 7px;"><?php echo $dataVal['department_name'];?></td><!-- Department-->
			<td><?php echo $dataVal['project_title']; ?></td><!-- Project Name-->
			<td><?php echo $dataVal['is_kumbh_non_kumbh']; ?></td><!-- Kumbh/Non-kumbh-->
			<td><?php echo $dataVal['nodel_officer']; ?></td><!-- Nodal officer-->
			<td><?php echo $dataVal['project_status']; ?></td><!-- Project Status-->
			<td><?php echo $dataVal['project_type']; ?></td><!-- Project Type-->
			<td><?php echo $dataVal['total_sanctionde']; ?></td><!-- Fund Sanctioned-->
			<td><?php echo $dataVal['total_released']; ?></td><!-- Fund Released-->
			<td><?php echo $dataVal['total_spent']; ?></td><!-- Fund Utilised-->
			<td><?php echo $dataVal['required_progress_month']; ?></td><!-- Required Progress Month-->
			<td><?php echo $dataVal['actual_progress_month']; ?></td><!-- Required Progress Month-->
			<td><?php echo $dataVal['required_progress']; ?></td><!-- Required Progress-->
			<td><?php echo $dataVal['actual_progress']??0; ?></td><!-- Actual Progress-->			
		</tr>
     <?php } } ?>
 </tbody>
 
 </table>
 </div>