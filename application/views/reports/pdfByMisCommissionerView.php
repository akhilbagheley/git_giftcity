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
    
         
          
         .table{
            border: 1px solid #dee2e6;
         }
           .table td, .table th {
         /*padding: .75rem;*/
         padding: 4px;
         vertical-align: middle;
         border-right: 1px solid #dee2e6;
         border-bottom: 1px solid #dee2e6;
         font-family: 'Poppins', sans-serif!important;
         /*border-top: 1px solid #dee2e6;*/
         }
          .reportsHeading{
            margin-top: -40px;text-align: center;
          }
          .table thead th {
            background: #501144;
            color: white;
            font-size: 9px;
            text-align: center;
          
        }
        .table tbody td{
          font-size: 9px;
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
       /* .multitable tr th{
        font-size: 11px;
       } */
       .multitable tr td{
        vertical-align: middle;
       }
       /* .mainTable{
         margin:15px 15px 0px;
       } */
      </style>
    </head>
   <body id="">
   <div class="clearfix"></div>
      <div class="wrapper" style="padding: 0;object-fit: contain; width: 100%;overflow: hidden;">
         
         <div class="pageContent" style="margin-top: 0px;padding: 0px ;">
            <section class="reportnumber1">
               
              <table  class="table" id="" style="width:100%;" repeat_header='1' cellpadding="0">
					<thead>
						<tr>
							<th style="width:2%;">S No.</th>
							<th style="width:2%;">Department</th>
							<th style="width:1%;">Project Name</th>
							<th style="width:4%;">Kumbh Project</th>
							<th style="width:6%;">Nodal Officer</th>
							<th style="width:6%;">Project Status</th>
							<th style="width:4%;">Project Type</th>
							<th style="width: 4%;">Fund Sanctioned (₹ in Lakhs)</th>
							<th style="width: 4%;">Fund Released (₹ in Lakhs)</th>
							<th style="width: 4%;">Fund Utilised (₹ in Lakhs)</th>
							<th style="width: 6%;">Required Progress Last Month</th>
                     <th style="width: 6%;">Actual Progress Last Month</th>
							<th style="width: 6%;">Required Progress (%)</th>
							<th style="width: 6%;">Actual Progress</th>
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
                     <td><?php echo $dataVal['actual_progress_month']; ?></td><!-- Actual Progress Month-->
							<td><?php echo $dataVal['required_progress']; ?></td><!-- Required Progress-->
							<td><?php echo $dataVal['actual_progress']??0; ?></td><!-- Actual Progress-->			
						</tr>
				<?php } } else{ ?>
					<tr><td colspan="13">Data Not Found. </td></td>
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