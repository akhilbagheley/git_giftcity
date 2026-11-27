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
        table{
          border-collapse:collapse;
          padding:0px 0 0 0;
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
         td,th{
          font-family: 'Poppins', sans-serif!important;
         }
        /* @page {
          margin: 0px 0px 0px 0px !important;
          padding: 0px 0px 0px 0px !important;
          size: 7.5cm 10cm landscape !important;

          } */

          .reportsHeading{
            margin-top: -40px;text-align: center;
          }
       .text-center{
        text-align: center;
       }
       .text-right{
        text-align: right;
       }
       .text-left{
        text-align: left;
       }
       .text-justify{
        text-align: justify;
       }
       .mb-3{
        margin-bottom: 30pt;;
       }

      </style>
    </head>
   <body>
   <div class="clearfix"></div>
      <div class="wrapper" style="padding: 0;object-fit: contain; width: 100%;overflow: hidden;">
      <!-- <div class="imageHeader mainTable"  style="margin-top:15px;">
            <div class="banner" style="padding-bottom:0.5px;">
               <img style="height:390px;margin-top:15px;padding-bottom:0.5px;border-bottom:1px solid #000;" src="<?php echo base_url('assets/public/images/kumbh_header_banner.png');?>">
            </div>
                <div class="reportsHeading" style="">
                  <h4 style="color: #6a0d0c;font-style: italic;font-family: 'Tinos', serif;"><?php if(@$list_type == 'dpt_data'){ echo 'Kumbh Mela 2025'; }else{ echo 'Reports By Department'; }?></h4>
                </div>
            </div>
            <div class="secHeader" style="margin:35px 0px 22px 0px;text-align:center">
                <h3 style="font-size:13px;border:red solid 21px;">Fund Wise Progress Report</h3>
            </div> -->
         <div class="pageContent" style="margin-top: 60px;padding: 40px 12px 30px;">
            <section class="reportnumber1">
                <h3 class="text-center mb-3"> Utilization Certificate</h3>

                <div class="row" style="padding: 0px 50px;">
                  <table cellpadding='12px'>
                    <tr>
                      <th class="text-left">Project Name </th>
                      <td><?= $dpt_pro_list[0]['project_title'] ?></td>
                    </tr>
                    <tr>
                      <th class="text-left">Department Name </th>
                      <td><?= $dpt_pro_list[0]['department_name'] ?></td>
                    </tr>
                    <tr>
                      <th class="text-left">Fund Senctioned</th>
                      <td><?= $dpt_pro_list[0]['total_sanctionde'] ? $dpt_pro_list[0]['total_sanctionde'] : '0.00' ?> </td>
                    </tr>
                    <tr>
                      <th class="text-left">Fund Released</th>
                      <td> <?= $dpt_pro_list[0]['total_released'] ? $dpt_pro_list[0]['total_released'] : '0.00' ?> </td>
                    </tr>
                    <tr>
                      <th class="text-left">Fund Spent</th>
                      <td> <?= $dpt_pro_list[0]['project_budget_cost'] ? $dpt_pro_list[0]['project_budget_cost'] : '0.00' ?> </td>
                    </tr>
                  </table>

                </div>


                <div class="row" style="padding: 100px 50px;" >
                <!-- <div style="vertical-align:middle;"><i style="margin-top:10px;vertical-align:middle;">* * * *</i></div> -->

                  <h4 class="mb-3 text-right">Authorized Signatory</h4>

                </div>
            </section>
          </div>
      </div>
   </body>
</html>