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
						<th>Agency Name</th>
						<th>Officer's Name</th>
						<th>Designation</th>
						<th>Mail Id</th>
						<th>User Name</th>
						<th>Mobile no</th>
						<th>Last Login date & Time</th>
						<th>Days Since Last Login</th>
					</tr>
				</thead>
				<tbody>
					<?php 
					$sno = 1;
					foreach($user_list as $user): 
						if($user['login_time'] == '0000-00-00 00:00:00' || empty($user['login_time'])){
							$last_login = "Never Logged In";
							$days_since = "-";
						} else {
							$last_login = date("d-m-Y H:i:s", strtotime($user['login_time']));
							$days_since = floor((time() - strtotime($user['login_time'])) / (60*60*24));
						}
					?>
					<tr>
						<td><?= $sno++; ?></td>
						<td><?= $user['agency_name']; ?></td>
						<td><?= $user['user_full_name']; ?></td>
						<td><?= $user['user_designation']; ?></td>
						<td><?= $user['user_email']; ?></td>
						<td><?= $user['user_name']; ?></td>
						<td><?= $user['user_mobile']; ?></td>
						<td><?= $last_login; ?></td>
						<td><?= $days_since; ?></td>
					</tr>
					<?php endforeach; ?>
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