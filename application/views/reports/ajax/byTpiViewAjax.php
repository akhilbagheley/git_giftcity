 
 <table class="table table-bordered" id="table1">
 <?php if(@$list_type == 'dpt_data'){ ?>
 <thead>
     <tr>
         <th style="width:4%;">S No.</th>
         <th style="width:7%;">Inspection Authority</th>
         <th style="width:11%;">Project Name</th>
         <th style="width:7%;">TPI Conducted Premises</th>
         <th style="width:6%;">Date of Inspection</th>
         <th style="width:6%;">Supervisor's Name</th>
         <th style="width:7%;">Supervisor Contact No.</th>
         <th style="width: 8%;">Inspection Status</th>
         <th style="width: 8%;">Deviation Identified</th>
         <th style="width: 4%;">TPI Doc</th>
         <th style="width: 4%;">ATR Doc</th>
         <th style="width:32.5%;text-align:left;">
		 	<div class="tpiObservations">
				<span>TPI Observations</span>
				<span>Status</span>
				<!-- <span>TPI Document</span> -->
			</div>
		 </th>
         <!-- <th style="width:8%;"></th> -->
     </tr>
 </thead>
 <tbody>
     <?php 
	if(!empty($dpt_pro_list)){ $i=0;
		foreach($dpt_pro_list as $dataVal){ $i++;	?>
     <tr>
         <td><?php echo $i; ?></td>
         <!--<td><?php echo $dataVal['department_name']; ?></td>-->
         <td><?php echo $dataVal['inspection_authority']; ?></td>
         <td><?php echo $dataVal['project_title']; ?></td>
         <td><?php echo $dataVal['tpi_premises']; ?></td>
         <td><?php echo $dataVal['inspection_date']; ?></td>
         <td><?php echo $dataVal['supervisors_name']; ?></td>
         <td><?php echo $dataVal['supervisors_mob']; ?></td>
         <td><?php echo $dataVal['inspection_status']; ?></td>
         <td><?php echo $dataVal['deviation_identified']; ?></td>
         <td><?php echo $dataVal['observationDocCount']; ?></td>
         <td><?php echo $dataVal['childObservationDocCount']; ?></td>
         <td style="padding:0px;">
			
             <table style="width:100%;border:none;" class="insideBorder">
                 <?php if(!empty($dataVal['obsr_comment_arr'])){ $k=0;
					foreach($dataVal['obsr_comment_arr'] as $obsrVal){ $k++; 
						//$calulated_status = 'On Time'; 
						$current_date = strtotime(date('Y-m-d'));	
						$in_days = $obsrVal['response_time'];
						$created_on = $obsrVal['created_on'];
						$calculated_completion_date = strtotime($created_on. ' + '.$in_days.' days');
						// if($current_date > $calculated_completion_date){
						// 	$calulated_status = 'Delayed'; 
						// }if($dataVal['inspection_status'] == 'Verified' || $dataVal['inspection_status'] == 'Completed'){
						// 	$calulated_status = 'Resolved'; 
						// }if($dataVal['inspection_status'] == 'Complaint'){
						// 	$calulated_status = 'Complaint'; 
						// }
						if($current_date > $calculated_completion_date && $obsrVal['observation_status'] == 1){
							$calulated_status = 'Delayed'; 
						}
						else if($obsrVal['observation_status'] == 2){
							$calulated_status ='Action taken'; //Action taken
						}
						else if($obsrVal['observation_status'] == 1 || $obsrVal['observation_status'] == 0){
							$calulated_status = 'On Time';//Ontime
						}
						else if($obsrVal['observation_status'] == 3){
							$calulated_status = 'Resolved'; //Resolved
						}
					?>
                 <tr>
                     <td class="fielsData" style="width:60.4%; text-align:left;border:none;">
                        <p><i title="<?php echo $k .'. '.$obsrVal['description']; ?>"><?php echo $k .'. '.$obsrVal['description']; ?></i><span class="btnPopup" data-toggle="modal" data-target="#exampleModal">Read More</span></p>
                     </td>
					 <td>
                         <span> <?php echo $calulated_status; ?> </span>
                     </td>
					 <!--
                     <td style="width:35%;border-right:none;">
                         <div class="viewdatadoc">
                             <?php if(!empty($obsrVal['docsObj'])){ 
							foreach($obsrVal['docsObj'] as $docVal){ 
								$filename = $docVal->doc_name;
								$arr = explode('/',$filename);
								$actual_file_name = end($arr); 
								$icon='';
								$extColor='green';
								if($filename){
									$ext = pathinfo($filename, PATHINFO_EXTENSION);
									if($ext == 'pdf') {
										$icon = '<i class="fa fa-file-pdf-o" aria-hidden="true"></i>';
									}elseif($ext == 'docx') {
										$icon = '<i class="fa fa-file-word-o" aria-hidden="true"></i>';
										$extColor='blue';
									}else{
										$icon = '<i class="fa fa-file-image-o" aria-hidden="true"></i>';
									}
								} ?>
                             <a href="<?php echo base_url($docVal->doc_name);?>"
                                 title="<?php echo $actual_file_name; ?>" style="color: <?php echo $extColor;?>"
                                 class="downTpi1" download="" target="_blank">
                                 <?php echo $icon; ?>
                             </a>
							 
                             <?php } }else{ echo '--'; }  ?>
                         </div>
                     </td>
					 -->
                 </tr>
                 <?php }  } ?>
                 <!--
					<tr style="border:none;">
						<td class="fielsData" style="width:81.4%;text-align:left;">
							<span>2 Obseravtion Obseravtion Obseravtion Obseravtion  lorem Obseravtion Obseravtion Obseravtion  lorem Obseravtion Obseravtion Obseravtion  lorem Obseravtion Obseravtion Obseravtion  lorem Obseravtion Obseravtion Obseravtion  lorem Obseravtion Obseravtion Obseravtion  lorem Obseravtion Obseravtion Obseravtion  lorem Obseravtion Obseravtion Obseravtion  lorem Obseravtion Obseravtion Obseravtion  lorem </span>
						</td>
						<td style="width:35%;border-right:none;">
							<div class="viewdatadoc">
								<a href="http://4.224.39.171/kumbh/uploads/tpi_doc/MAP-with-client-logos-01-2png11.png" title="MAP-with-client-logos-01-2png11.png" style="color: green" class="downTpi1" download="" target="_blank">
									<i class="fa fa-file-image-o" aria-hidden="true"></i>
								</a>
								<a href="http://4.224.39.171/kumbh/uploads/tpi_doc/invoice-Receipt-Testpdf3.pdf" title="invoice-Receipt-Testpdf3.pdf" style="color: green" class="downTpi1" download="" target="_blank">
									<i class="fa fa-file-pdf-o" aria-hidden="true"></i>
								</a>
								<a href="http://4.224.39.171/kumbh/uploads/tpi_doc/MAP-with-client-logos-01-2png10.png" title="MAP-with-client-logos-01-2png10.png" style="color: green" class="downTpi1" download="" target="_blank">
									<i class="fa fa-file-image-o" aria-hidden="true"></i>
								</a>
							</div>
						</td>
					</tr>
					-->
             </table>
         </td>

		
     </tr>
     <?php } } else{ ?>
     
         <?php } ?>
 </tbody>
 <?php } ?>
 </table>