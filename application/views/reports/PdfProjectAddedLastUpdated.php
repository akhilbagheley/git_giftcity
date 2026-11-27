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
        border: 1px solid #dee2e6;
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
    
        /* @page {
          margin: 0px 0px 0px 0px !important;
          padding: 0px 0px 0px 0px !important;
          size: 7.5cm 10cm landscape !important;
         
          } */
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
            background: #6a0d0c;
            color: white;
            font-size: 11px;
            text-align: center;
          
        }
        .table tbody td{
          font-size: 10px;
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
   <body>
   <div class="clearfix"></div>
      <div class="wrapper" style="padding: 0;object-fit: contain; width: 100%;overflow: hidden;">
         <div class="pageContent" style="margin-top: 0px;padding: 0px 12px;">
          <section class="reportnumber1">
             <table class="table" id="" style="width:100%;">
					
				<thead>
					<tr>
						<th>S No.</th>
						<th>Name of Department</th>
						<th>Name Of Agency</th>
						<th>District</th>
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
					
				if(!empty($dpt_pro_list)){ 
					$i=0;
					foreach($dpt_pro_list as $dataVal){
						$i++;
					?>
					<tr>
						<td><?php echo $i; ?></td>
						<td><?php echo $dataVal['department_name']; ?></td>
						<td><?php echo $dataVal['agency_name']; ?></td>
						<td><?php echo $dataVal['district_name']; ?></td>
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
            </table> 

            <div class="text-center endbox" style="text-align:center; margin-top:20px;display:flex; align-item:center;justify-content:center; vertical-align: middle;">
                <div style="vertical-align:middle;"><i style="margin-top:10px;vertical-align:middle;">* * * *</i></div>
            </div>
          </section>
         
            
          </div>
      </div>
     
   </body>
</html>