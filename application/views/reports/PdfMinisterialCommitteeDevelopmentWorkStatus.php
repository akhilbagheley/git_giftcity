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
							<th rowspan="2">S No.</th>
							<th rowspan="2">Department</th>
							<th rowspan="2">No. of Works</th>
							<th rowspan="2">Cost (Cr)</th>
							<th colspan="6" class="text-center">Budget (Cr)</th>
							
							<th rowspan="2">CS Committee Pending</th>
							<th rowspan="2">Mantri Parishad Approved</th>
							<th rowspan="2">SFC/EFC/PSC Pending</th>
							<th rowspan="2">DPR Pending</th>
							<th rowspan="2">Technical Sanction Pending</th>
							<th rowspan="2">Administrative Approval Pending</th>
							<th rowspan="2">Tender Status</th>
							<th rowspan="2">Technical Evaluation Pending</th>
							<th rowspan="2">Financial Evaluation Pending</th>
							<th rowspan="2">Financial Sanction Pending</th>
							<th rowspan="2">LOI Pending</th>
							<th rowspan="2">Agreement Pending</th>
							<th rowspan="2">Work Order Pending</th>
							<th rowspan="2">Project Plan Pending</th>
							<th rowspan="2">No Physical Progress</th>
							
							<!--<th rowspan="2">Administrative Approval Pending</th>-->
							
							<th rowspan="2">Work Started Pending</th>
						</tr>
						<tr>
							<th>Simhasth</th>
							<th>Departmental</th>
							<th>PPP Mode</th>
							<th>Amrut</th>
							<th>Mandir</th>
							<th>CSR</th>
							
						</tr>
					</thead>
					<tbody>
					<?php 
					
					function setZeroValue($value){
						$val = (float) $value;
						return ($val > 0) ? rtrim(rtrim(number_format($val, 3, '.', ''), '0'), '.') : '';
					}

					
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
						<tr  class="viewProjects" style="cursor:pointer" data-id="<?= $dataVal['department_id'] ?>" data-type="<?= $dataVal['type'] ?>">
							<td><?php echo $i; ?></td>
							<td><?php echo $dataVal['department_name']; ?></td>
							<td><?php echo $dataVal['no_of_project']; ?></td>
							<td><?=setZeroValue($dataVal['cost']); ?></td>
							<td><?=setZeroValue($dataVal['costSin']); ?></td>
							<td><?=setZeroValue($dataVal['departmentCostAmnt']); ?></td>
							<td><?=setZeroValue($dataVal['totalCostPPP']); ?></td>
							<td><?=setZeroValue($dataVal['totalCostForAmrut']); ?></td>
							<td><?=setZeroValue($dataVal['totalCostForMandir']); ?></td>
							<td><?=setZeroValue($dataVal['totalCostForCSR']); ?></td>
							<td><?=setZeroValue($dataVal['cs_pending']); ?></td>
							<td><?=setZeroValue($dataVal['mantri_pending']); ?></td>
							<td><?=setZeroValue($dataVal['sfc_pending']); ?></td>
							<td><?=setZeroValue($dataVal['dpr_pending']); ?></td>
							<td><?=setZeroValue($dataVal['tech_sanction_pending']); ?></td>
							<td><?=setZeroValue($dataVal['admin_sanction_pending']); ?></td>
							<td><?=setZeroValue($dataVal['tender_successful_pending']); ?></td>
							<td><?=setZeroValue($dataVal['tech_eval_pending']); ?></td>
							<td><?=setZeroValue($dataVal['fin_eval_pending']); ?></td>
							<td><?=setZeroValue($dataVal['fin_sanction_pending']); ?></td>
							<td><?=setZeroValue($dataVal['loi_pending']); ?></td>
							<td><?=setZeroValue($dataVal['agreement_pending']); ?></td>
							<td><?=setZeroValue($dataVal['work_order_pending']); ?></td>
							<td><?=setZeroValue($dataVal['project_plan_pending']); ?></td>
							<td><?=setZeroValue($dataVal['no_physical_progress']); ?></td>
							<!--<td><?=setZeroValue($dataVal['administrative_sanction_pending']); ?></td>-->
							
							<td><?=setZeroValue($dataVal['physical_progress_pending']); ?></td>
							
							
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