<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <title><?= $this->lang->line('project_meta_tittle'); ?> Report</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,300&family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
       <link rel="icon" href="http://4.224.39.171/kumbh/assets/images/favicon.png" type="image/x-icon" />
       <style>
         table{
          border-collapse:collapse;
          padding:0px 0 0 0;
        }
       *,
    ::after,
    ::before {
        box-sizing: border-box;
    }

    a,
    a:hover {
        color: #000;
        text-decoration: none;
        transition: 0.3s all ease-in-out;
    }

    body {
        margin: 0;
        padding: 0;
        overflow-x: hidden;
        font-size: 15px;
        font-weight: 400;
        line-height: 1.5;
        background: #f6f8fc;
        color: #2f3146;
        /*font-family: "Roboto";*/
        font-family: 'Poppins', sans-serif;
        -moz-osx-font-smoothing: antialiased;
        -webkit-font-smoothing: antialiased;
        background: #fff url(<?php echo base_url('assets/images/pattern.png');
        ?>);
        background-size: 50%;
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
        margin: 0;
        font-family: "Poppins";
    }

    img {
        max-width: 100%;
    }

    /* @page {
        margin: 0px 0px 0px 0px !important;
        padding: 0px 0px 0px 0px !important;
        size: 7.5cm 10cm landscape !important;

    } */

    .table td,
    .table th {
        /*padding: .75rem;*/
        padding: 8px;
        vertical-align: top;
        border: 1px solid #dee2e6 !important;
        /*border-top: 1px solid #dee2e6;*/
    }

    .reportsHeading {
        margin-top: -40px;
        text-align: center;
    }

    .table thead th {
        background: #6a0d0c;
        color: white;
        font-size: 10px;
        text-align: center;
    }
    .table tbody td{
        font-size: 9px;
        text-align: center;
    }

    .table {
        border-collapse: separate;
        white-space: normal;
        line-height: normal;
        font-weight: 200;
        font-style: normal;
        color: -internal-quirk-inherit;
        text-align: start;
        border-spacing: 0px !important;
        font-variant: normal;
    }

    .multitable tr th {
        font-size: 13px;
    }
    .titles{
         border:red solid 1px; 
     }
     .banner{
       border:red solid 1px;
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
         body {
         margin: 0;
         padding: 0;
         overflow-x: hidden;
         font-size: 15px;
         font-weight: 400;
         line-height: 1.5;
         background: #f6f8fc;
         color: #2f3146;
         /*font-family: "Roboto";*/
         font-family: "Poppins";
         -moz-osx-font-smoothing: antialiased;
         -webkit-font-smoothing: antialiased;
         background: #fff url(<?php echo base_url('assets/images/pattern.png');?>);
         background-size: 50%;
         }
         h1, h2, h3, h4, h5, h6 {
         margin: 0;
         font-family: 'Poppins', sans-serif!important;
         }
         img {
         max-width: 100%;
         }
    
       
        .table td, .table th {
			 padding: 8px;
			 vertical-align: top;
			 border: 1px solid #dee2e6 !important;
			 font-family: 'Poppins', sans-serif!important;
         }
          .reportsHeading{
            margin-top: -40px;text-align: center;
          }
          .table thead th {
            background: #131789;
            color: white;
            font-size: 11px;
            text-align: center;
          
        }
        .table tbody td{
          font-size: 10px;
         text-align: center;
		  border: 1px solid #dee2e6 !important;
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
   <body>
   <div class="clearfix"></div>
      <div class="wrapper" style="padding: 0;object-fit: contain; width: 100%;overflow: hidden;">
         <div class="pageContent" style="margin-top: 0px;padding: 0px 12px;">
          <section class="reportnumber1">
             
					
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
 
			<table class="table" id="" style="width:100%;">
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
				
					
				if(!empty($dpt_pro_list)){ 
				$i=0;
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

            <div class="text-center endbox" style="text-align:center; margin-top:20px;display:flex; align-item:center;justify-content:center; vertical-align: middle;">
                <div style="vertical-align:middle;"><i style="margin-top:10px;vertical-align:middle;">* * * *</i></div>
            </div>
          </section>
         
            
          </div>
      </div>
     
   </body>
</html>