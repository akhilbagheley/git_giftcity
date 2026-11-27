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
          padding: 0px 0 0 0;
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
            font-size: 10px;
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
         <!-- <div class="imageHeader"> 
            <div class="banner">
                <img src="<php echo base_url('assets/public/images/kumbh_header_banner.png');?>">
            </div>
            <div class="reportsHeading" style="">
               <h4><php if(@$list_type == 'dpt_data'){ echo 'Reports By Department'; }else{ echo 'Reports By Department'; }?></h4>
            </div>
         </div> -->

         <!-- <div class="imageHeader mainTable"  style="margin-top:15px;">
            <div class="banner" style="padding-bottom:0.5px;">
               <img style="height:390px;margin-top:15px;padding-bottom:0.5px;border-bottom:1px solid #000;" src="<?php echo base_url('assets/public/images/kumbh_header_banner.png');?>">
            </div>
            <div class="reportsHeading" style="">
               <h4 style="color: #6a0d0c;font-style: italic;font-family: 'Tinos', serif;"><?php if(@$list_type == 'dpt_data'){ echo 'Kumbh Mela 2025'; }else{ echo 'Reports By Department'; }?></h4>
            </div>
        </div>
        <div class="secHeader" style="margin:35px 0px 22px 0px;text-align:center">
            <h3 style="font-size:13px;border:red solid 21px;">Department Wise Progress Report</h3>
        </div> -->


         <div class="pageContent" style="margin-top:0px;padding: 0px 12px;">
          <section class="reportnumber1">
             <table class="table" id="" style="width:100%;">
			<?php if(@$list_type == 'dpt_data'){ ?>
					<thead>
						<tr>
							<th>S No.</th>
							<th style="text-align:left;padding:8px 7px;">Department Name</th>
							<th style="text-align: left;">Project Id</th>
							<th style="text-align:left;padding:8px 7px;">Project Name</th>
							<th>Actual Physical Progress(%)</th>
							<th>Required Progress(%)</th>
							<th>Total Funds Approved <br>( ₹ in Lakhs)</th>
							<th>Total Funds Released <br>( ₹ in Lakhs)</th>
							<th>Total Funds Spent <br>( ₹ in Lakhs)</th>
						</tr>
					</thead>
					<tbody>
					<?php 
					if(!empty($dpt_pro_list)){ $i=0;
						foreach($dpt_pro_list as $dataVal){ $i++;	?>
						<tr>
							<td><?php echo $i; ?></td>
							<td style="text-align:left;padding:8px 7px;"><?php echo $dataVal['department_name']; ?></td>
							<td><?php echo $dataVal['project_id']; ?></td>
							<td style="text-align:left;padding:8px 7px;"><?php echo $dataVal['project_title']; ?></td>
							<td><?php echo $dataVal['actual_progress']; ?></td>
							<td><?php echo $dataVal['required_progress']; ?></td>
							<td><?php echo $dataVal['total_sanctionde']; ?></td>
							<td><?php echo $dataVal['total_released']; ?></td>
							<td><?php echo $dataVal['total_spent']; ?></td>
						</tr>
					<?php } } else{ ?>
						<tr><td colspan="7">Data Not Found. </td></td>
					<?php } ?>
					</tbody>
			<?php } ?>
			
			<?php if(@$list_type == 'pro_data'){ ?>
					<thead>
						<tr>
							<th>S No.</th>
							<th>Physical progress(%)</th>
							<th>Total Funds Approved <br>( ₹ in Lakhs)</th>
							<th>Total Funds Released <br>( ₹ in Lakhs)</th>
							<th>Total Funds Spent <br>( ₹ in Lakhs)</th>
						</tr>
					</thead>
					<tbody>
					<?php 
					if(!empty($pro_data)){ $i=0;
						foreach($pro_data as $dataVal){ $i++;	?>
						<tr>
							<td><?php echo $i; ?></td>
							<td><?php echo $dataVal['actual_progress']; ?></td>
							<td><?php echo $dataVal['total_sanctionde']; ?></td>
							<td><?php echo $dataVal['total_released']; ?></td>
							<td><?php echo $dataVal['total_spent']; ?></td>
						</tr>
					<?php } } else{ ?>
						<tr><td colspan="5">Data Not Found. </td></td>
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