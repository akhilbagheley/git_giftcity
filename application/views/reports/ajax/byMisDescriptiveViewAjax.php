 <div class="table-responsive">
 <table class="table table-bordered" id="table1">
 <thead>
 	<tr>
		<th style="width:4%;">S No.</th>
		<th style="width:7%;">Department</th>
		<th style="width:11%;">Project</th>
		<th style="width:7%;">Physical Progress(%)</th>
		<th style="width:6%;">Expected Completion Date</th>
		<th style="width:6%;">Fund Sanctioned(₹ in Lakhs)</th>
		<th style="width:4%;">Contract Value(₹ in Lakhs)</th>
		<th style="width: 3%;">Fund Released(₹ in Lakhs)</th>
		<th style="width: 3%;">Fund Utilised(₹ in Lakhs)</th>
		<th style="width: 3%;">TPIA Observation</th>
		<th style="width: 6%;">Deviation Identified</th>
		<th style="width: 6%;">ATR Uploaded</th>
		<th style="width: 4%;">Images Uploaded</th>
		<th style="width: 4%;">Videos Uploaded</th>
		<th style="width: 4%;">Contract Document Uploaded</th>
	</tr>
 </thead>
 <tbody>
     <?php 
	if(!empty($dpt_pro_list)){ $i=0;
		foreach($dpt_pro_list as $dataVal){ $i++;	?>
    	<tr>
			
			<td><?php echo $i; ?></td><!--sr no-->
			<td style="text-align:left;padding:5px 7px;"><?php echo $dataVal['department_name']; ?></td><!-- Department-->
			<td><?php echo $dataVal['project_title']; ?></td><!-- Project-->
			<td><?php echo $dataVal['actual_progress']; ?></td><!-- Physical Progress-->
			<td><?php echo $dataVal['expected_completion_date']; ?></td><!-- Expected Completion Date-->
			<td><?php echo $dataVal['total_sanctionde']; ?></td><!-- Fund Sanctioned-->
			<td><?php echo $dataVal['contract_amount']; ?></td><!-- Contract Value-->
			<td><?php echo $dataVal['total_released']; ?></td><!-- Fund Released-->
			<td><?php echo $dataVal['total_spent']; ?></td><!-- Fund Utilised-->
			<td><?php echo $dataVal['tpia_observation']; ?></td><!-- TPIA Observation-->
			<td><?php echo $dataVal['deviation_indentified']; ?></td><!-- Deviation Identified-->
			<td><?php echo $dataVal['atr_uploaded']; ?></td><!-- ATR Uploaded-->
			<td><?php echo $dataVal['image_uploaded']??0; ?></td><!-- Images Uploaded-->
			<td><?php echo $dataVal['videos_uploaded']??0; ?></td><!-- Videos Uploaded-->
			<td><?php echo $dataVal['contract_document_uploaded']; ?></td><!-- Contract Document Uploaded-->
			
		</tr>
     <?php } } ?>
 </tbody>
 
 </table>
 </div>