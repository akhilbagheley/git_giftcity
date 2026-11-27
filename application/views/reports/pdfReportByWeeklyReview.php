<!DOCTYPE html>
<html lang="en">
    <head>
      <meta charset="utf-8">
      <title><?= $this->lang->line('project_meta_tittle'); ?> Report</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;1,900&display=swap" rel="stylesheet">

      <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300i,400,400i,500,700,900">
       <link rel="icon" href="http://4.224.39.171/kumbh/assets/images/favicon.png" type="image/x-icon" />
      <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Poppins:400,600,500,700|Roboto:100,300,400,500,700&display=swap">
      <style>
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
    
        @page {
          margin: 0px 0px 0px 0px !important;
          padding: 0px 0px 0px 0px !important;
          size: 7.5cm 10cm landscape !important;
         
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
    </head>
   <body>
   <div class="clearfix"></div>
      <div class="wrapper" style="padding: 0;object-fit: contain; width: 100%;overflow: hidden;">
      <div class="imageHeader mainTable"  style="margin-top:15px;">
            <div class="banner" style="padding-bottom:0.5px;">
               <img style="height:390px;margin-top:15px;padding-bottom:0.5px;border-bottom:1px solid #000;" src="<?php echo base_url('assets/public/images/kumbh_header_banner.png');?>">
            </div>
            <div class="reportsHeading" style="">
               <h4>Reports By Weekly Review</h4>
            </div>
         </div>
         <div class="pageContent" style="margin-top: 30px;padding: 0px 12px;">
            <section class="reportnumber1">
                <table class="table" id="" style="width:100%;">
                    <thead>
                        <tr>
                            <th rowspan="2" style="width: 4%;">S No.</th>
                            <th rowspan="2" >Department Name</th>
                            <th rowspan="2" style="width: 9%;">Source of Funding </th>
                            <th rowspan="2" style="width: 5%;">Total No. of Projects</th>
                            <th rowspan="2" style="    width: 7%;">Approved amount of project</th>
                            <th rowspan="2">Available Amount</th>
                            <th rowspan="2">Expended Amount</th>
                            <th colspan="2" rowspan="1" style="width: 19%;text-align: center;border-bottom: 1px solid grey;">Physical Progress as on Date<br>(26-June-2023)(in %)</th>
                            <th colspan="4" rowspan="1" style="text-align: center;border-bottom: 1px solid grey;">Progress as on (26-June-2023)</th>
                        </tr>
                        <tr>
                            <th>No. of Projects lagging behind</th>
                            <th>Total No. of activities planned</th>
                            <th style="width: 10%;">Target Activities which should have been started </th>
                            <th style="width: 12%;">Actual Activities which are actually in progress or completed </th>
                            <th style="width: 13%;">Target Monthly Milestone which should have been completed</th>
                            <th>Actual Milestones Completed</th>
                        </tr>
                    </thead>
					<tbody>
                        <tr>
                            <td>1</td>
                            <td style="text-align: left;">U.P State Bridge Corperation </td>
                            <td>Khumbh Mela </td>
                            <td>21</td>
                            <td>45091</td>
                            <td>45091</td>
                            <td>45091</td>
                            <td>34%</td>
                            <td>12%</td>
                            <td>1</td>
                            <td>133</td>
                            <td>244</td>
                            <td>121</td>
                        </tr>
						<tr>
                            <td colspan="13">Data Not Found. </td>
                        </tr>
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