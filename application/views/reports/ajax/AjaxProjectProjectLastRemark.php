 <center> Simhasth Ujjain 2028 PMIS</center>
 <center> Project Wise Latest Remark Report</center>
 <center> Date : <?=date('d/m/Y')?></center>
 
 <?php
 
 function formatINR($number) {
    $number = preg_replace('/[^\d]/', '', $number); // remove any non-digit
    $explrestunits = "" ;
    if(strlen($number) > 3) {
        $lastthree = substr($number, -3);
        $restunits = substr($number, 0, -3);
        $restunits = (strlen($restunits) % 2 == 1) ? "0".$restunits : $restunits;
        $expunit = str_split($restunits, 2);
        foreach($expunit as $key => $value){
            if($key == 0){
                $explrestunits .= intval($value).","; 
            } else {
                $explrestunits .= $value.",";
            }
        }
        $thecash = $explrestunits.$lastthree;
    } else {
        $thecash = $number;
    }
    return $thecash;
}
 
 ?>
 
 <table class="table table-bordered" id="table1">
 <?php if(@$list_type == 'dpt_data'){ ?>
	<thead>
		<tr>
			<th>S No.</th>
			<?php if($type=='agency'){ ?>
			<th>Name Of Agency</th>
			<?php }else{ ?>
			<th>Name of Department</th>
			<?php } ?>
			<th>Name Of Project</th>
			<th>Project Cost (In INR)</th>
			<th>Actual Physical Progress</th>
			<th>Expected Physical Progress</th>
			<th>Previous Remark</th>
			<th>Previous Remark Date</th>
			<th>Latest Remark</th>
			<th>Latest Remark Date</th>
			
		</tr>
	</thead>
	<tbody>
	<?php 
	
		
	if(!empty($dpt_pro_list)){ $i=0;
		foreach($dpt_pro_list as $dataVal){ $i++;	
		
			
		
		?>
		<tr>
			<td><?php echo $i; ?></td>
			<?php if($type=='agency'){ ?>
			<td><?php echo $dataVal['agency_name']; ?></td>
			<?php }else{ ?>
			<td><?php echo $dataVal['department_name']; ?></td>
			<?php } ?>
			
			<td><?php echo $dataVal['project_title']; ?></td>
			<td><?php echo formatINR($dataVal['project_cost']); ?></td>
			
			</td>
			<td><?=!empty($dataVal['physical_progress'])?$dataVal['physical_progress'].'%':''; ?></td>
			<td><?=!empty($dataVal['physical_progress_expected'])?$dataVal['physical_progress_expected'].'%':''; ?></td>
			
			
			<td><div style="width:300px;"><?php echo $dataVal['last_remark']; ?></div></td>
			<td><?=!empty($dataVal['last_remark_date'])?$dataVal['last_remark_date']:''; ?>
			<br>
						<small><?=$dataVal['durationPrev']?></small>
			</td>
			<td><div style="width:300px;"><?php echo $dataVal['latest_remark']; ?></div></td>
			<td><?=!empty($dataVal['latest_remark_date'])?$dataVal['latest_remark_date']:''; ?>
			<br>
			<small><?=$dataVal['duration']?></small>
			
			</td>
			
			
			
		</tr>
	<?php } } else{ ?>
		
	<?php } ?>
	</tbody>
	<?php } ?>  
	
</table>