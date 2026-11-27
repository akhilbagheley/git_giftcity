<!DOCTYPE html>
<html lang="en">
<head>
      <meta charset="utf-8">
      <title><?= $this->lang->line('project_meta_tittle'); ?> Report</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&family=Tinos:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
      <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300i,400,400i,500,700,900">
       <link rel="icon" href="http://4.224.39.171/kumbh/assets/images/favicon.png" type="image/x-icon" />
       <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
      <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Poppins:400,600,500,700|Roboto:100,300,400,500,700&display=swap">
      <style>

   
table{
  border-collapse:collapse;
  /* padding: 100px 0 0 0; */
}
table.insideBorder tr, table.insideBorder tr td {
	/* border-bottom: #ccc solid 1px!important; */
   border:none!important;
}
/* table.insideBorder tr td{
   border-right: #ccc solid 1px!important; 
} */
table.insideBorder tr:last-child, {
    /* border-bottom: none!important;
    border-left: none!important;
    border-top: none!important; */
    border:none!important;
}
*, ::after, ::before {
         box-sizing: border-box;
         font-family: 'Poppins', sans-serif!important;
         }
         a, a:hover {
         color: #000;
         text-decoration: none;
         transition: 0.3s all ease-in-out;
         }
         /* body {
         margin: 0;
         padding: 0;
         overflow-x: hidden;
         font-size: 15px;
         font-weight: 400;
         line-height: 1.5;
         background: #f6f8fc;
         color: #2f3146;
         /*font-family: "Roboto";
         font-family: "Poppins";
         -moz-osx-font-smoothing: antialiased;
         -webkit-font-smoothing: antialiased;
         background: #fff url(<?php echo base_url('assets/images/pattern.png');?>);
         background-size: 50%;
         } */
         h1, h2, h3, h4, h5, h6 {
         margin: 0;
         font-family: 'Poppins', sans-serif!important;
         }
         img {
         max-width: 100%;
         }
    
         
          
           .table td, .table th {
         /*padding: .75rem;*/
         padding: 8px;
         vertical-align: top;
         border: 1px solid #dee2e6;
         font-family: 'Poppins', sans-serif!important;
         /*border-top: 1px solid #dee2e6;*/
         }
          .reportsHeading{
            margin-top: -40px;text-align: center;
          }
          .table thead th {
            background: #501144;
            color: white;
            font-size: 13px;
            text-align: center;
          
        }
        .table tbody td{
          font-size: 12px;
         text-align: center;
        }
       
       .table{
            border-collapse: separate;
            white-space: normal;
            line-height: normal;
            font-weight: 200;
            
            font-style: normal;
            color: -internal-quirk-inherit;
            text-align: start;
            border-spacing: 0px!important;
            font-variant: normal;  
       }
       .multitable tr th{
        font-size: 13px;
       }
       .mainTable{
         margin:15px 15px 0px;
       }
      </style>
    </head>
   <body id="">
   <div class="clearfix"></div>
      <div class="wrapper" style="padding: 0;object-fit: contain; width: 100%;overflow: hidden;">
         <!-- <div class="imageHeader">
            <div class="banner">
                <img src="<php echo base_url('assets/public/images/kumbh_header_banner.png');?>">
            </div>
            <div class="reportsHeading" style="">
               <h4>Reports By Third Party Inspection</h4>
            </div>
         </div> -->

         <!-- <div class="imageHeader mainTable"  style="margin-top:15px;">
            <div class="banner" style="padding-bottom:0.5px;">
               <img style="height:390px;margin-top:15px;padding-bottom:0.5px;border-bottom:1px solid #000;" src="<?php echo base_url('assets/public/images/kumbh_header_banner.png');?>">
            </div>
            <div class="reportsHeading" style="">
               <h4 style="color: #6a0d0c;font-style: italic;font-family: 'Tinos', serif;">
                  <?php if(@$list_type == 'dpt_data'){ 
                     echo 'Kumbh Mela 2025'; }else{ echo 'Reports By Project'; }?>
               </h4>
            </div>
        </div> -->
        <!-- <div class="secHeader" style="margin:35px 0px 22px 0px;text-align:center">
            <h3 style="font-size:13px;border:red solid 21px;">Third Party Inspection Report</h3>
        </div> -->
         <div class="pageContent" style="margin-top: 0px;padding: 0px 12px;">
            <section class="reportnumber1">
                <!-- <table class="table" id="" style="width:100%;">
				 <php if(@$list_type == 'dpt_data'){ ?>
					<thead>
						<tr>
							<th>S No.</th>
							<th>Department Name	</th>
							<th>Work ID</th>
							<th>Work Name</th>
							<th>Inspection Authority</th>
							<th>TPI Conducted Premises</th>
							<th>Date of Inspection</th>
							<th>Supervisors Name</th>
							<th>Supervisors Contact Number</th>
							<th>Inspection Status</th>
						</tr>
					</thead>
					<tbody>
			<php 
				if(!empty($dpt_pro_list)){ $i=0;
					foreach($dpt_pro_list as $dataVal){ $i++;	?>
					<tr>
						<td><php echo $i; ?></td>
						<td><php echo $dataVal['department_name']; ?></td>
						<td><php echo $dataVal['project_id']; ?></td>
						<td><php echo $dataVal['project_title']; ?></td>
						<td><php echo $dataVal['inspection_authority']; ?></td>
						<td><php echo $dataVal['tpi_premises']; ?></td>
						<td><php echo $dataVal['inspection_date']; ?></td>
						<td><php echo $dataVal['supervisors_name']; ?></td>
						<td><php echo $dataVal['supervisors_mob']; ?></td>
						<td><php echo $dataVal['inspection_status']; ?></td>
					</tr>
				<php } } else{ ?>
					<tr><td colspan="10">Data Not Found. </td></td>
				<php } ?>
				</tbody>
				<php } ?>   
                </table>  -->
              <table  class="table" id="" style="width:100%;" repeat_header='1'>
					<thead>
						<tr>
							<th rowspan="2" style="width:4%;">S No.</th>
							<th rowspan="2" style="width:8%;">Inspection Authority</th>
							<th rowspan="2" style="width:11%;">Project Name</th>
							<th rowspan="2" style="width:10%;">TPI Conducted Premises</th>
							<th rowspan="2" style="width:8%;">Date of Inspection</th>
							<th rowspan="2" style="width:9%;">Supervisor's Name</th>
							<th rowspan="2" style="width:9%;">Supervisor Contact No.</th>
							<th rowspan="2" style="width: 8%;">Inspection Status</th>
							<th rowspan="2" style="width: 8%;">Deviation Identified</th>
							<th rowspan="2" style="width: 8%;">Total TPI Doc</th>
							<th rowspan="2" style="width: 8%;">Total ATR Doc</th>
							<th colspan="3" style="" rowspan="1">TPI Comments</th>
						</tr>
						<tr>
							<th style="width:20%;text-align:left;">Observations</th>
							<th style="width:110px;">Status</span>
							<th style="width:1px;"><!-- Document --></th>
						</tr>
					</thead>
					<tbody>
				<?php 
				if(!empty($dpt_pro_list)){ $i=0;
					foreach($dpt_pro_list as $dataVal){ $i++;	?>
						<tr>
							<td><?php echo $i; ?></td>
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
							<td colspan="3" rowspan="1" style="padding:0px;">
								<table style="width:100%;" class="insideBorder">
									<tbody>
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
											<td class="fielsData" style="width:81.4%; text-align:left;">
												<span><?php echo $k .'. '.$obsrVal['description']; ?></span>
											</td>
											<td>
												<span> <?php echo $calulated_status; ?> </span>
											</td>
											<!--
											<td style="width:94.5px;text-align:left;">
												<div class="viewdatadoc" style="text-align:left;">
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
																$icon = base_url('assets/public/images/icons-01.jpg');
															}elseif($ext == 'docx') {
																$icon = base_url('assets/public/images/icons-03.jpg');
																$extColor='blue';
															}else{
																$icon = base_url('assets/public/images/icons-02.jpg');
															}
														} ?>
													<a target="_blank" href="<?php echo base_url($docVal->doc_name);?>" title="<?php echo $actual_file_name; ?>" style="color: green" class="downTpi1" download="" target="_blank">
														<img width="20" height="20" src="<?php echo $icon; ?>"/>
													</a>
												<?php } }else{ echo '--'; }  ?>
													
												</div>
											</td>
											-->
										</tr>
								<?php }  } ?>
								</tbody></table>
							</td>
						</tr>
				<?php } } else{ ?>
					<tr><td colspan="10">Data Not Found. </td></td>
				<?php } ?>
						
						</tbody>
				</table>
            <div class="text-center endbox" style="text-align:center; margin-top:20px;display:flex; align-item:center;justify-content:center; vertical-align: middle;">
                <div style="vertical-align:middle;"><i style="margin-top:10px;vertical-align:middle;">* * * *</i></div>
            </div>
            </section>
          </div>
      </div>
   </body>
</html>