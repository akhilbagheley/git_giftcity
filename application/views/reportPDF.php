<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <title>Kumbh Mela 2025 Report</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300i,400,400i,500,700,900">
       <link rel="icon" href="http://4.224.39.171/kumbh/assets/images/favicon.png" type="image/x-icon" />
      <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Poppins:400,600,500,700|Roboto:100,300,400,500,700&display=swap">
      <style>
    *, ::after, ::before {
         box-sizing: border-box;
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
         font-family: "Poppins";
         }
         img {
         max-width: 100%;
         }
         .form-input .row .col-md-6{
         text-align: center;
         }
         .menu_container .media .media-body .product_title:hover {
         color: #000;
         }
         .table-bordered thead td, .table-bordered thead th{
         vertical-align: inherit;
         }
         .table td, .table th {
         /*padding: .75rem;*/
         padding: 8px;
         vertical-align: top;
         border: 1px solid #dee2e6;
         /*border-top: 1px solid #dee2e6;*/
         }
         .primageBorder{
           width: 19%;
           float: left;
           text-align: center;
          box-shadow: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);
           margin: 0px 7px;
        }
        .primageBorder .card-body {
            background: #fff;
           padding:10px 0px;
            border-radius: 7px;
        }
        .primageBorder .newBorderAdd p{
           font-size: 11px;
           margin-bottom: 0px;
           margin-top: 0px;
        }
        .primageBorder .newBorderAdd h3{
           margin-top: 0px;
        }
        .projectDetailsNew{
          height: 100px !important;
          margin-bottom: 12px;
        }
        @page {
          margin: 0px 0px 0px 0px !important;
          padding: 0px 0px 0px 0px !important;
          size: 7.5cm 10cm landscape !important;
         
          }
          .eventListing td{
            font-size: 14px;
          }
          .eventListing th{
            font-size: 12px;
          }
          .projectDetailsNew .project_name {
    height: 59px;
}
      </style>
   <body>
   <div class="clearfix"></div>
      <?php if($project_id==0){?>
      <div class="wrapper" style="padding: 0;object-fit: contain; width: 100%;overflow: hidden;">
         <div class="wizard-content-1 pos-flex clearfix" style="padding: 8px 0;display: flex;margin: 20px;margin-top: 0;">
            <div class="step-inner-content clearfix position-relative">
               <section class="multi_step_form" style="display: block;overflow: hidden;border-radius: 0;background-position: bottom;width: 100%;page-break-after:always">
                  <div class="full_width_photo parallax-window transparent">
                     <div class="page-title">
                        <div class="title" style="position: relative;border-bottom: 1px dashed #fff;">
                           <div class="container" style="margin-left: 0;width: 100%;max-width: 100%;">
                              <h4 style="display: inline-block;position: relative;font-size: 16px;color:#fff;text-transform: capitalize;margin:0;padding:7px 0 7px 0;background-color: #6a0d0c;min-width: 100%;padding-right: 10px;z-index: 2;letter-spacing: .77px;height: 27px;text-align: center;"><strong>Summary</strong></h4>
                           </div>
                        </div>
                     </div>
                  </div>
                  <table id="example" class="datatable table table-striped table-bordered eventListing" style="    margin-bottom: 0;" style="background: #f7f7f7;border-collapse: collapse;text-indent: initial;border-spacing: 2px;width: 100%;">
                     <thead>
                        <tr style="border-bottom: 1px solid #fff;">
                           <th style="">S.No.</th>
                           <th style="">Project Name</th>
                           <th style="">Actual Progress</th>
                           <th>Required Progress</th>
                           <th>Difference</th>
                           <th>Expected End Date</th>
                        </tr>
                     </thead>
                     <tbody>
                        <?php $i=1; foreach($physicalProgress as $key=> $project){ ?>
                        <tr>
                           <td style="display: table-cell;"><?=$i?></td>
                           <td style="text-align: center;display: table-cell;"><?=$project['name']?></td>
                           <td style="text-align: center;display: table-cell;"><?=number_format((float)$project['weightageProgress'], 2, '.', '')?>%</td>
                           <td style="text-align: center;display: table-cell;"><?=number_format((float)$project['requiredPercentage'], 2, '.', '')?>%</td>
                           <td style="text-align: center;display: table-cell;color: <?=(number_format((float)$project['diffrenceInProgress'], 2, '.', '')>0) ? '#a90707' : '' ?>"><?=number_format((float)$project['diffrenceInProgress'], 2, '.', '')?>%</td>
                           <td style="text-align: center;display: table-cell;"><?=$project['expectedEndDateValue']?></td>
                        </tr>
                        <?php $i=$i+1; } ?>
                     </tbody>
                  </table>
               </section>
               
               <?php $i=1; foreach($usersProject as $key=> $project){ $project = (array)$project?>
               <section class="multi_step_form" style="display: block;overflow: hidden;background-position: bottom;width: 100%;margin-top: 20px;">
                  <div class="full_width_photo parallax-window transparent" style="">
                     <div class="page-title">
                        <div class="title" style="position: relative;border-bottom: 1px dashed #fff;">
                           <div class="container" style="margin-left: 0;width: 100%;max-width: 100%;display: <?=($i!=1)? 'none' : ''?>">
                              <h4 style="display: inline-block;position: relative;font-size: 16px;color:#fff;text-transform: capitalize;margin:0;padding:7px 0 7px 0;background-color: #6a0d0c;min-width: 100%;padding-right: 10px;z-index: 2;letter-spacing: .77px;height: 27px;text-align: center;"><strong>Project Wise Progress</strong></h4>
                           </div>
                           <div class="project_name" style="border: 1px dashed #ccc;height: 20px;margin: 12px 0;text-align: center;padding-top: 0;line-height: 20px;">
                              <p style="height: 20px;line-height: 20px;margin: 7px;display: inline;">Project Name: <span style="text-align: center;"><strong><?=$project['project_title']?></strong></span></p>
                           </div>
                        </div>
                     </div>
                  </div>

                  <table id="example" class="datatable table table-striped table-bordered eventListing" style="    margin-bottom: 0;" style="border-collapse: collapse;text-indent: initial;border-spacing: 2px;width: 100%;">
                     <tbody>
                        <tr style="margin-top: 15px;">
                           <td style="text-align: center;display: table-cell;background: #f7f7f7;width: 28%;">Total Tasks <br><span style="font-size: 18px;padding-top: 10px;"><strong><?=count($project['taskStatus']['totalTaskArr'])?></strong></span></td>
                           <td style="text-align: center;display: table-cell;background: #6a0d0c !important;color: #fff;width: 22%;">Completed <br><span style="font-size: 18px;margin-top: 10px;"><strong><?=count($project['taskStatus']['completed'])?></strong></span></td>
                           <td style="text-align: center;display: table-cell;background-color: #6a0d0c !important;color: #fff;width: 22%;">Ontime <br><span style="font-size: 18px;padding-top: 10px;"><strong><?=count($project['taskStatus']['ontime'])?></strong></span></td>
                           <td style="text-align: center;display: table-cell;background: #6a0d0c !important;color: #fff;width: 22%;">Delayed <br><span style="font-size: 18px;padding-top: 10px;"><strong><?=count($project['taskStatus']['delayed']) + count($project['taskStatus']['criticalDelay'])?></strong></span></td>
                           <td style="text-align: center;display: table-cell;background-color: #6a0d0c !important;color: #fff;width: 22%;">Not Started <br><span style="font-size: 18px;padding-top: 10px;"><strong><?=count($project['taskStatus']['notstart'])?></strong></span></td>
                        </tr>
                        <tr style="padding-top: 15px;">
                           <td style="text-align: center;display: table-cell;background: #f7f7f7;width: 28%;">Total Activities <br><span style="font-size: 18px;padding-top: 10px;"><strong><?=$project['activityStatus']['total_activity']?></strong></span></td>
                           <td style="text-align: center;display: table-cell;background: #6a0d0c !important;color: #fff;width: 22%;">Completed <br><span style="font-size: 18px;margin-top: 10px;"><strong><?=count($project['activityStatus']['completed'])?></strong></span></td>
                           <td style="text-align: center;display: table-cell;background-color: #6a0d0c !important;color: #fff;width: 22%;">Ontime <br><span style="font-size: 18px;padding-top: 10px;"><strong><?=count($project['activityStatus']['ontime'])?></strong></span></td>
                           <td style="text-align: center;display: table-cell;background: #6a0d0c !important;color: #fff;width: 22%;">Delayed <br><span style="font-size: 18px;padding-top: 10px;"><strong><?=count($project['activityStatus']['delayed'])?></strong></span></td>
                           <td style="text-align: center;display: table-cell;background-color: #6a0d0c!important;color: #fff;width: 22%;">Not Started <br><span style="font-size: 18px;padding-top: 10px;"><strong><?=count($project['activityStatus']['notstart'])?></strong></span></td>
                        </tr>
                        <tr style="padding-top: 15px;">
                           <td style="text-align: center;display: table-cell;background: #f7f7f7;width: 28%;">Total Critical Activities <br><span style="font-size: 18px;padding-top: 10px;"><strong><?=$project['criticalActivity']['total_activity']?></strong></span></td>
                           <td style="text-align: center;display: table-cell;background: #6a0d0c !important;color: #fff;width: 22%;">Completed <br><span style="font-size: 18px;margin-top: 10px;"><strong><?=count($project['criticalActivity']['completed'])?></strong></span></td>
                           <td style="text-align: center;display: table-cell;background-color: #6a0d0c !important;color: #fff;width: 22%;">Ontime <br><span style="font-size: 18px;padding-top: 10px;"><strong><?=count($project['criticalActivity']['ontime'])?></strong></span></td>
                           <td style="text-align: center;display: table-cell;background: #6a0d0c !important;color: #fff;width: 22%;">Delayed <br><span style="font-size: 18px;padding-top: 10px;"><strong><?=count($project['criticalActivity']['delayed'])?></strong></span></td>
                           <td style="text-align: center;display: table-cell;background-color: #6a0d0c !important;color: #fff;width: 22%;">Not Started <br><span style="font-size: 18px;padding-top: 10px;"><strong><?=count($project['criticalActivity']['notstart'])?></strong></span></td>
                        </tr>
                     </tbody>
                  </table>
               </section>
               <!-- bhavika 23-03-21 starts -->
               <section class="multi_step_form" style="display: block;overflow: hidden;background-position: bottom;width: 100%;margin-top: 25px;">
                  <div class="full_width_photo parallax-window transparent" style="border: 1px solid #6a0d0c;position: relative;border-radius: 8px;background: #f3f3f3;">
                     <div class="page-title" >
                       <div class="project_name">
                              <p style="background:#6a0d0c;padding: 0px;width:25%;color: white;margin-top: -13px;border-radius: 12px;z-index: 9;position: relative;padding: 0px 8px;text-align: center;">Project Highlights</p>
                           </div>
                      </div>

                     <div class="project_snapshots" style="padding-left: 6px;">
                        <div class="single_snapshot" style="width: 31.33%;float: left;margin-left: 8px;">
                           <div class="projectDetailsNew" style="box-shadow: 0 3px 6px rgba(0,0,0,0.16), 0 3px 6px rgba(0,0,0,0.23);border-radius: 6px;padding: 12px;background: #fff;">
                             <div class="project_icon" style="width: 50px;float: left;">
                               <div class="avatar-sm" style="">
                                 <img src="<?=base_url('assets/public/images/dashboard/icons-01.svg') ?>" alt="" style="width: 45px;position: relative;top: 4px;">
                               </div>
                             </div>
                             <div class="project_name" style="margin-top:0;width: 70%;float: left;margin-left: 0;">
                               <h5 style="font-weight: 400;font-size: 11px;"><a href="javascript:void(0)" class="" style="line-height: 22px;color: #343a40!important;">No. of activities started in the last 7 days <br><span style="font-size: 11px;color: #8e8e8e;font-weight: 700;">(<?=date('M j, Y',strtotime($project['dateBack7Days']))?> - <?=date('M j, Y',strtotime($project['current_date']))?>)</span></a></h5>
                             </div>
                             <div class="dataCount" style="float: right;min-width: 7%;">
                               <div class="text-center" style="text-align: center;">
                                 <span class="text-dark" style="padding: 15px;font-size: 20px;color: #000 !important;"><strong><?=$project['movedFromDelayedToOntime']?></strong></span>
                               </div>
                             </div>
                           </div>
                        </div>

                        <div class="single_snapshot" style="width:31.99%;float: left;margin-left: 8px;">
                           <div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;background: #fff;box-shadow: 0 3px 6px rgba(0,0,0,0.16), 0 3px 6px rgba(0,0,0,0.23);">
                             <div class="project_icon" style="width: 50px;float: left;">
                               <div class="avatar-sm">
                                 <img src="<?=base_url('assets/public/images/dashboard/icons-05.svg') ?>" alt="" style="width: 45px;position: relative;top: 4px;">
                               </div>
                             </div>
                             <div class="project_name" style="margin-top:0;width: 70%;float: left;margin-left: 0;">
                               <h5 style="font-weight: 400;font-size: 11px;"><a href="javascript:void(0)" class="" style="line-height: 22px;color: #343a40!important;">Activities that moved from on-time to delayed in the last 7 days<span style="font-size: 11px;color: #8e8e8e;font-weight: 700;">(<?=date('M j, Y',strtotime($project['dateBack7Days']))?> - <?=date('M j, Y',strtotime($project['current_date']))?>)</span></a></h5>
                             </div>
                             <div class="dataCount" style="float: right;min-width: 7%;">
                               <div class="text-center" style="text-align: center;">
                                 <a href="#" class="text-dark" style="border-radius: 20px;font-size: 20px;color: #000 !important;"><strong><?=$project['movedFromOntimeToDelayed']?></strong></a>
                               </div>
                             </div>
                           </div>
                        </div>

                        <div class="single_snapshot" style="width: 31.99%;float: left;margin-left: 8px;">
                           <div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;background: #fff;box-shadow: 0 3px 6px rgba(0,0,0,0.16), 0 3px 6px rgba(0,0,0,0.23);">
                             <div class="project_icon" style="width: 50px;float: left;">
                               <div class="avatar-sm" >
                                 <img src="<?=base_url('assets/public/images/dashboard/icons-04.svg') ?>" alt="" style="width: 45px;position: relative;top: 4px;">
                               </div>
                             </div>
                             <div class="project_name" style="margin-top:0;width: 70%;float: left;margin-left: 0;">
                               <h5 style="font-weight: 400;font-size: 11px;"><a href="javascript:void(0)" class="" style="line-height: 22px;color: #343a40!important;">Activities that moved from delayed to on-time in the last 7 days<span style="font-size: 11px;color: #8e8e8e;font-weight: 700;">(<?=date('M j, Y',strtotime($project['dateBack7Days']))?> - <?=date('M j, Y',strtotime($project['current_date']))?>)</span></a></h5>
                             </div>
                             <div class="dataCount" style="float: right;min-width: 7%;">
                               <div class="text-center" style="text-align: center;">
                                 <a href="#" class="text-dark" style="border-radius: 20px;font-size: 20px;color: #000 !important;"><strong><?=$project['activityStartedInLast7Days']?></strong></a>
                               </div>
                             </div>
                           </div>
                        </div>
                        <div class="single_snapshot" style="width: 31.33%;float: left;margin-left: 8px;">
                           <div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;background: #fff;box-shadow: 0 3px 6px rgba(0,0,0,0.16), 0 3px 6px rgba(0,0,0,0.23);">
                             <div class="project_icon" style="width: 50px;float: left;">
                               <div class="avatar-sm" >
                                 <img src="<?=base_url('assets/public/images/dashboard/icons-03.svg') ?>" alt="" style="width: 45px;">
                               </div>
                             </div>
                             <div class="project_name" style="margin-top:0;width: 70%;float: left;margin-left: 0;">
                               <h5 style="font-weight: 400;font-size: 11px;"><a href="javascript:void(0)" class="" style="line-height: 22px;color: #343a40!important;">Activities delayed more than 7 days<br> <span style="font-size: 11px;color: #8e8e8e;font-weight: 700;">(<?=date('M j, Y',strtotime($project['dateBack7Days']))?> - <?=date('M j, Y',strtotime($project['current_date']))?>)</span></a></h5>
                             </div>
                             <div class="dataCount" style="float: right;min-width: 7%;">
                               <div class="text-center" style="text-align: center;">
                                 <a href="#" class="text-dark" style="border-radius: 20px;font-size: 20px;color: #000 !important;"><strong><?=$project['changeRequestInLast7Days']?></strong></a>
                               </div>
                             </div>
                           </div>
                        </div>
                        <div class="single_snapshot" style="width: 31.99%;float: left;margin-left: 8px;">
                           <div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;background: #fff;box-shadow: 0 3px 6px rgba(0,0,0,0.16), 0 3px 6px rgba(0,0,0,0.23);">
                             <div class="project_icon" style="width: 50px;float: left;">
                               <div class="avatar-sm">
                                 <img src="<?=base_url('assets/public/images/dashboard/icons-02.svg') ?>" alt="" style="width: 45px;">
                               </div>
                             </div>
                             <div class="project_name" style="margin-top:0;width: 70%;float: left;margin-left: 0;">
                               <h5 style="font-weight: 400;font-size: 11px;"><a href="javascript:void(0)" class="" style="line-height: 22px;color: #343a40!important;">Activities didn't start but were scheduled to start in last 7 days <span style="font-size: 11px;color: #8e8e8e;font-weight: 700;">(<?=date('M j, Y',strtotime($project['dateBack7Days']))?> - <?=date('M j, Y',strtotime($project['current_date']))?>)</span></a></h5>
                             </div>
                             <div class="dataCount" style="float: right;min-width: 7%;">
                               <div class="text-center" style="text-align: center;">
                                 <a href="#" class="text-dark" style="border-radius: 20px;font-size: 20px;color: #000 !important;"><strong><?=$project['changeRequestInLast7Days']?></strong></a>
                               </div>
                             </div>
                           </div>
                        </div>
                        <div class="single_snapshot" style="width: 31.99%;float: left;margin-left: 8px;">
                           <div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;background: #fff; box-shadow: 0 3px 6px rgba(0,0,0,0.16), 0 3px 6px rgba(0,0,0,0.23);">
                             <div class="project_icon" style="width: 50px;float: left;">
                               <div class="avatar-sm" >
                                 <img src="<?=base_url('assets/public/images/dashboard/icons-06.svg') ?>" alt="" style="width: 45px;">
                               </div>
                             </div>
                             <div class="project_name" style="margin-top:0;width: 70%;float: left;margin-left: 0;">
                               <h5 style="font-weight: 400;font-size: 11px;"><a href="javascript:void(0)" class="" style="line-height: 22px;color: #343a40!important;">No. of task/ activity timeline update request in the last 7 days<span style="font-size: 11px;color: #8e8e8e;font-weight: 700;">(<?=date('M j, Y',strtotime($project['dateBack7Days']))?> - <?=date('M j, Y',strtotime($project['current_date']))?>)</span></a></h5>
                             </div>
                             <div class="dataCount" style="float: right;min-width: 7%;">
                               <div class="text-center" style="text-align: center;">
                                 <a href="#" class="text-dark" style="border-radius: 20px;font-size: 20px;color: #000 !important;"><strong><?=$project['changeRequestInLast7Days']?></strong></a>
                               </div>
                             </div>
                           </div>
                        </div>
                     </div>

                     <table id="example" class="datatable table table-striped table-bordered eventListing" style="border-collapse: collapse;text-indent: initial;border-spacing: 2px;width: 100%;margin: 0px 10px;background: #fff;border: 0;border-radius: 10px;max-width: 100%;display: block;margin-bottom: 5px;">
                     <tbody>
                        <tr style="border-right: 6px;">
                           <td style="border-right: 0;">
                              <img src="http://demopwc.in/centralvista/dev/assets/public/images/ticket.png" alt="" style="width: 45px;">
                           </td>
                           <td style="border-right: 0;">
                              <h5 style="display: flex;align-items: center;font-weight: 400;font-size: 13px;"><a href="#" style="line-height: 22px;color: #343a40!important;">Total Tickets created till <span style="font-size: 11px;color: #8e8e8e;font-weight: 700;">(<?=date('M j, Y',strtotime($project['current_date']))?>)</span> </a>
                              
                                 </h5>
                                 <span style="border-radius: 20px;font-size: 20px;color: #000 !important;"><strong><?=$project['totalTickets']?></strong></span>
                           </td>
                           <td style="border-right: 0;text-align: center;width: 18%;">
                              <span class="list-inline-item" style="">Completed
                                   <!-- <div class="dataCount">
                                     <div class="text-center"> -->
                                       <p class="text-dark" style="border-radius: 20px;font-size: 20px;color: #000;"><strong><?=$project['completedTickets']?></strong></p>
                                     <!-- </div>
                                   </div> -->
                                 </span>
                           </td>
                            <td style="border-right: 0;text-align: center;width: 18%;">
                              <span class="list-inline-item" style="">Ontime
                                   <!-- <div class="dataCount">
                                     <div class="text-center"> -->
                                       <p class="text-dark" style="border-radius: 20px;font-size: 20px;color: #000;"><strong><?=$project['ontimeTickets']?></strong></p>
                                     <!-- </div>
                                   </div> -->
                                 </span>
                           </td>
                            <td style="border-right: 0;text-align: center;width: 18%;">
                              <span class="list-inline-item" style="">Delayed
                                   <!-- <div class="dataCount">
                                     <div class="text-center"> -->
                                       <p class="text-dark" style="border-radius: 20px;font-size: 20px;color: #000;"><strong><?=$project['delayedTickets']?></strong></p>
                                     <!-- </div>
                                   </div> -->
                                 </span>
                           </td>
                        </tr>
                     </tbody>
                  </table>
                  </div>
               </section>


               <section class="financial-highlights" style="border: 1px solid #6a0d0c;position: relative;border-radius: 8px;background: #f3f3f3;margin-top: 25px;page-break-after:<?php if(!count($project['images'])){ if($project['isLast']){echo "avoid";}else{echo "always";} }?>;">
                    <div class="page-title">
                       
                           <div class="project_name">
                              <p style="background:#6a0d0c;padding: 0px;width:20%;color: white;margin-top: -13px;border-radius: 12px;z-index: 9;position: relative;padding: 0px 8px;text-align: center;">Financial Highlights</p>
                           </div>
                       
                     </div>
                   
                     <div class="innerFinancial" style="padding:0px 5px;margin-top: -5px;margin-bottom: 10px;">
                        <div class="primageBorder" style="margin-left: 0px;">
                            <div class="card newBorderAdd">
                              <div class="card-body p-2 col_fourth m-0">
                                <div class="">
                                  <img src="<?= base_url('assets/public/images/dashboard/icons-07.svg'); ?>" height="50px" class="mr-2 p-2 bg-light rounded">
                                  <p class="mb-0"> Invoices raised </p>
                                </div>
                                <a href="#"><h3 class="timer count-title open_delayed_tickets">12 </h3></a>
                              </div>
                            </div>
                        </div>
                        <div class="primageBorder">
                            <div class="card newBorderAdd">
                              <div class="card-body p-2 col_fourth m-0">
                                <div class="">
                                  <img src="<?= base_url('assets/public/images/dashboard/icons-08.svg'); ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
                                  <p class="mb-0 "> Invoice Amount </p>
                                </div>
                                <a href="#"><h3 class="timer count-title open_delayed_tickets"> 12</h3></a>
                              </div>
                            </div>
                        </div>
                        <div class="primageBorder">
                            <div class="card newBorderAdd">
                              <div class="card-body p-2 col_fourth m-0">
                                <div class="">
                                  <img src="<?= base_url('assets/public/images/dashboard/icons-09.svg'); ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
                                  <p class="mb-0"> Invoice Approved  </p>
                                </div>
                                <a href="#"><h3 class="timer count-title open_delayed_tickets">12</h3></a>
                              </div>
                            </div>
                        </div>
                        <div class="primageBorder">
                            <div class="card newBorderAdd">
                              <div class="card-body p-2 col_fourth m-0">
                                <div class="">
                                  <img src="<?= base_url('assets/public/images/dashboard/icons-11.svg'); ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
                                  <p class="mb-0"> Cost Allocated </p>
                                </div>
                                <a href="#"><h3 class="timer count-title open_delayed_tickets">12</h3></a>
                              </div>
                            </div>
                        </div>
                        <div class="primageBorder" style="margin-right: 0px;">
                            <div class="card newBorderAdd">
                              <div class="card-body p-2 col_fourth m-0">
                                <div class="">
                                  <img src="<?= base_url('assets/public/images/dashboard/icons-11.svg'); ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
                                  <p class="mb-0 "> Expenditure Incurred  </p>
                                </div>
                                <a href="#"><h3 class="timer count-title open_delayed_tickets">12</h3></a>
                              </div>
                            </div>
                        </div>
                    </div>
               </section>
               <!-- bhavika 23-03-21 ends -->
               <?php if(count($project['images'])){ ?>
               <section class="multi_step_form" style="display: block;overflow: hidden;background-position: bottom;width: 100%;margin-top: 25px;border: 1px solid #6a0d0c;position: relative;border-radius: 8px;background: #f3f3f3;margin-top: 25px;page-break-after:<?php if($project['isLast']){echo "avoid";}else{echo "always";} ?>">
                       <div class="full_width_photo parallax-window transparent">
                             <div class="page-title">
                                <div>
                                  <p style="background:#6a0d0c;padding: 0px;width:25%;color: white;margin-top: -13px;border-radius: 12px;z-index: 9;position: relative;padding: 0px 8px;text-align: center;">Project Images</p>
                                </div>
                              
                             </div>
                      </div>
                  <table id="example" class="datatable table table-striped table-bordered eventListing" style="    margin-bottom: 0;" style="border-collapse: collapse;text-indent: initial;border-spacing: 2px;width: 100%;">
                     <tbody>
                        <tr style="padding-top: 15px;">
                           <?php 
                           for($img=0; $img<=2; $img++){ 
                              if(!isset($project['images'][$img])){
                                 break;
                              }
                              ?>
                           <td><img src="<?=base_url(ACTIVITY_IMAGE.'/'.$project['images'][$img]->image)?>" style="width: 250px;height: 150px;object-fit: cover;"></td>
                           <?php } ?>
                        </tr>
                        <tr style="padding-top: 15px;">
                           <?php 
                           for($img=3; $img<=5; $img++){ 
                              if(!isset($project['images'][$img])){
                                 break;
                              }
                              ?>
                           <td><img src="<?=base_url(ACTIVITY_IMAGE.'/'.$project['images'][$img]->image)?>" style="width: 250px;height: 150px;object-fit: cover;"></td>
                           <?php } ?>
                        </tr>
                        <!-- <tr style="padding-top: 15px;">
                           <?php 
                           for($img=6; $img<=9; $img++){ 
                              if(!isset($project['images'][$img])){
                                 break;
                              }
                              ?>
                           <td><img src="<?=base_url(ACTIVITY_IMAGE.'/'.$project['images'][$img]->image)?>" style="width: 250px;height: 150px;object-fit: cover;"></td>
                           <?php } ?>
                        </tr> -->
                        <?php ?>
                     </tbody>
                  </table>

               </section>
            <?php } ?>
                <?php $i=$i+1; } ?>
            </div>
         </div>
      </div>
      <?php }else{?>
      <div class="wrapper" style="padding: 0;object-fit: contain; width: 100%;overflow: hidden;">
         <div class="wizard-content-1 pos-flex clearfix" style="padding: 8px 0;display: flex;margin: 20px;margin-top: 0;">
            <div class="step-inner-content clearfix position-relative">
               <section class="multi_step_form" style="display: block;overflow: hidden;border-radius: 0;background-position: bottom;width: 100%;">
                  <div class="full_width_photo parallax-window transparent">
                     <?php foreach($physicalProgress as $key=> $project){ ?>
                     <div class="page-title">
                        <div class="title" style="position: relative;border-bottom: 1px dashed #fff;">
                           <div class="container" style="margin-left: 0;width: 100%;max-width: 100%;">
                              <h4 style="display: inline-block;position: relative;font-size: 16px;color:#fff;text-transform: capitalize;margin:0;padding:7px 0 7px 0;background-color: #6a0d0c;min-width: 100%;padding-right: 10px;z-index: 2;letter-spacing: .77px;height: 27px;text-align: center;"><strong><?=$project['name']?>  Project Progress</strong></h4>
                           </div>
                        </div>
                     </div>
                     <?php } ?>

                  </div>
                  <table id="example" class="datatable table table-striped table-bordered eventListing" style="    margin-bottom: 0;" style="background: #f7f7f7;border-collapse: separate;text-indent: initial;border-spacing: 20px;width: 100%;">
                     <tbody>

                        <?php foreach($physicalProgress as $key=> $project){ ?>
                        <tr style="margin-top: 15px;">
                           <td style="text-align: center;width: 22%;border: 1px solid #0159aa;background: white;border-radius: 5px;">Actual Progress <br><span style="font-size: 18px;margin-top: 10px;"><strong><?=number_format((float)$project['weightageProgress'], 2, '.', '')?>%</strong></span></td>
                           <td style="text-align: center;width: 22%;border: 1px solid #0159aa;background: white;border-radius: 5px;">Required Progress <br><span style="font-size: 18px;padding-top: 10px;"><strong><?=number_format((float)$project['requiredPercentage'], 2, '.', '')?>%</strong></span></td>
                           <td style="text-align: center;width: 22%;border: 1px solid #0159aa;background: white;border-radius: 5px;">Difference <br><span style="font-size: 18px;padding-top: 10px;color: <?=(number_format((float)$project['diffrenceInProgress'], 2, '.', '')<0) ? '#f90606' : '' ?>"><strong><?=number_format((float)$project['diffrenceInProgress'], 2, '.', '')?>%</strong></span></td>
                           <td style="text-align: center;width: 22%;border: 1px solid #0159aa;background: white;border-radius: 5px;">Expected End Date <br><span style="font-size: 18px;padding-top: 10px;"><strong><?=$project['expectedEndDateValue']?></strong></span></td>
                        </tr>
                        <?php  } ?>
                     </tbody>
                  </table>
               </section>
               <?php $i=1; foreach($usersProject as $key=> $project){$project = (array)$project?>
               <section class="multi_step_form" style="display: block;overflow: hidden;background-position: bottom;width: 100%;margin-top: 20px;">
                  <table id="example" class="datatable table table-striped table-bordered eventListing" style="    margin-bottom: 0;" style="border-collapse: collapse;text-indent: initial;border-spacing: 2px;width: 100%;">
                     <tbody>
                        <tr style="margin-top: 15px;">
                           <td style="text-align: center;display: table-cell;background: #f7f7f7;width: 28%;">Total Tasks <br><span style="font-size: 18px;padding-top: 10px;"><strong><?=count($project['taskStatus']['totalTaskArr'])?></strong></span></td>
                           <td style="text-align: center;display: table-cell;background: #6a0d0c!important;color: #fff;width: 22%;">Completed <br><span style="font-size: 20px;margin-top: 10px;"><strong><?=count($project['taskStatus']['completed'])?></strong></span></td>
                           <td style="text-align: center;display: table-cell;background-color: #6a0d0c !important;color: #fff;width: 22%;">Ontime <br><span style="font-size: 20px;padding-top: 10px;"><strong><?=count($project['taskStatus']['ontime'])?></strong></span></td>
                           <td style="text-align: center;display: table-cell;background: #6a0d0c !important;color: #fff;width: 22%;">Delayed <br><span style="font-size: 20px;padding-top: 10px;"><strong><?=count($project['taskStatus']['delayed']) + count($project['taskStatus']['criticalDelay'])?></strong></span></td>
                           <td style="text-align: center;display: table-cell;background-color: #6a0d0c !important;color: #fff;width: 22%;">Not Started <br><span style="font-size: 20px;padding-top: 10px;"><strong><?=count($project['taskStatus']['notstart'])?></strong></span></td>
                        </tr>
                        <tr style="padding-top: 15px;">
                           <td style="text-align: center;display: table-cell;background: #f7f7f7;width: 28%;">Total Activities <br><span style="font-size: 18px;padding-top: 10px;"><strong><?=$project['activityStatus']['total_activity']?></strong></span></td>
                           <td style="text-align: center;display: table-cell;background: #6a0d0c !important;color: #fff;width: 22%;">Completed <br><span style="font-size: 20px;margin-top: 10px;"><strong><?=count($project['activityStatus']['completed'])?></strong></span></td>
                           <td style="text-align: center;display: table-cell;background-color: #6a0d0c !important;color: #fff;width: 22%;">Ontime <br><span style="font-size: 20px;padding-top: 10px;"><strong><?=count($project['activityStatus']['ontime'])?></strong></span></td>
                           <td style="text-align: center;display: table-cell;background: #6a0d0c !important;color: #fff;width: 22%;">Delayed <br><span style="font-size: 20px;padding-top: 10px;"><strong><?=count($project['activityStatus']['delayed'])?></strong></span></td>
                           <td style="text-align: center;display: table-cell;background-color: #6a0d0c !important;color: #fff;width: 22%;">Not Started <br><span style="font-size: 20px;padding-top: 10px;"><strong><?=count($project['activityStatus']['notstart'])?></strong></span></td>
                        </tr>
                        <?php if($project['criticalActivity']['total_critical']){ ?>
                        <tr style="padding-top: 15px;">
                           <td style="text-align: center;display: table-cell;background: #f7f7f7;width: 28%;">Total Critical Activities <br><span style="font-size: 18px;padding-top: 10px;"><strong><?=$project['criticalActivity']['total_activity']?></strong></span></td>
                           <td style="text-align: center;display: table-cell;background: #6a0d0c !important;color: #fff;width: 22%;">Completed <br><span style="font-size: 20px;margin-top: 10px;"><strong><?=count($project['criticalActivity']['completed'])?></strong></span></td>
                           <td style="text-align: center;display: table-cell;background-color: #6a0d0c !important;color: #fff;width: 22%;">Ontime <br><span style="font-size: 20px;padding-top: 10px;"><strong><?=count($project['criticalActivity']['ontime'])?></strong></span></td>
                           <td style="text-align: center;display: table-cell;background: #6a0d0c !important;color: #fff;width: 22%;">Delayed <br><span style="font-size: 20px;padding-top: 10px;"><strong><?=count($project['criticalActivity']['delayed'])?></strong></span></td>
                           <td style="text-align: center;display: table-cell;background-color: #6a0d0c !important;color: #fff;width: 22%;">Not Started <br><span style="font-size: 20px;padding-top: 10px;"><strong><?=count($project['criticalActivity']['notstart'])?></strong></span></td>
                        </tr>
                        <?php } ?>
                     </tbody>
                  </table>
               </section>

               <!-- bhavika 23-03-21 starts -->
               <section class="multi_step_form" style="display: block;overflow: hidden;background-position: bottom;width: 100%;margin-top: 25px;page-break-after:avoid;">
                <div class="full_width_photo parallax-window transparent" style="border: 1px solid #6a0d0c;position: relative;border-radius: 8px;background: #f3f3f3;">
                     <div class="page-title" >
                       <div class="project_name">
                              <p style="background:#6a0d0c;padding: 0px;width:25%;color: white;margin-top: -13px;border-radius: 12px;z-index: 9;position: relative;padding: 0px 8px;text-align: center;">Project Highlight</p>
                           </div>
                      </div>

                     <div class="project_snapshots" style="padding-left: 6px;">
                        <div class="single_snapshot" style="width: 31.33%;float: left;margin-left: 8px;">
                           <div class="projectDetailsNew" style="box-shadow: 0 3px 6px rgba(0,0,0,0.16), 0 3px 6px rgba(0,0,0,0.23);border-radius: 6px;padding: 12px;background: #fff;">
                             <div class="project_icon" style="width: 50px;float: left;">
                               <div class="avatar-sm" style="">
                                 <img src="<?=base_url('assets/public/images/dashboard/icons-01.svg') ?>" alt="" style="width: 45px;position: relative;top: 4px;">
                               </div>
                             </div>
                             <div class="project_name" style="margin-top:0;width: 70%;float: left;margin-left: 0;">
                               <h5 style="font-weight: 400;font-size: 11px;"><a href="javascript:void(0)" class="" style="line-height: 22px;color: #343a40!important;">No. of activities started in the last 7 days <br><span style="font-size: 11px;color: #8e8e8e;font-weight: 700;">(<?=date('M j, Y',strtotime($project['dateBack7Days']))?> - <?=date('M j, Y',strtotime($project['current_date']))?>)</span></a></h5>
                             </div>
                             <div class="dataCount" style="float: right;min-width: 7%;">
                               <div class="text-center" style="text-align: center;">
                                 <span class="text-dark" style="padding: 15px;font-size: 20px;color: #000 !important;"><strong><?=$project['movedFromDelayedToOntime']?></strong></span>
                               </div>
                             </div>
                           </div>
                        </div>

                        <div class="single_snapshot" style="width:31.99%;float: left;margin-left: 8px;">
                           <div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;background: #fff;box-shadow: 0 3px 6px rgba(0,0,0,0.16), 0 3px 6px rgba(0,0,0,0.23);">
                             <div class="project_icon" style="width: 50px;float: left;">
                               <div class="avatar-sm">
                                 <img src="<?=base_url('assets/public/images/dashboard/icons-05.svg') ?>" alt="" style="width: 45px;position: relative;top: 4px;">
                               </div>
                             </div>
                             <div class="project_name" style="margin-top:0;width: 70%;float: left;margin-left: 0;">
                               <h5 style="font-weight: 400;font-size: 11px;"><a href="javascript:void(0)" class="" style="line-height: 22px;color: #343a40!important;">Activities that moved from on-time to delayed in the last 7 days<span style="font-size: 11px;color: #8e8e8e;font-weight: 700;">(<?=date('M j, Y',strtotime($project['dateBack7Days']))?> - <?=date('M j, Y',strtotime($project['current_date']))?>)</span></a></h5>
                             </div>
                             <div class="dataCount" style="float: right;min-width: 7%;">
                               <div class="text-center" style="text-align: center;">
                                 <a href="#" class="text-dark" style="border-radius: 20px;font-size: 20px;color: #000 !important;"><strong><?=$project['movedFromOntimeToDelayed']?></strong></a>
                               </div>
                             </div>
                           </div>
                        </div>

                        <div class="single_snapshot" style="width: 31.99%;float: left;margin-left: 8px;">
                           <div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;background: #fff;box-shadow: 0 3px 6px rgba(0,0,0,0.16), 0 3px 6px rgba(0,0,0,0.23);">
                             <div class="project_icon" style="width: 50px;float: left;">
                               <div class="avatar-sm" >
                                 <img src="<?=base_url('assets/public/images/dashboard/icons-04.svg') ?>" alt="" style="width: 45px;position: relative;top: 4px;">
                               </div>
                             </div>
                             <div class="project_name" style="margin-top:0;width: 70%;float: left;margin-left: 0;">
                               <h5 style="font-weight: 400;font-size: 11px;"><a href="javascript:void(0)" class="" style="line-height: 22px;color: #343a40!important;">Activities that moved from delayed to on-time in the last 7 days<span style="font-size: 11px;color: #8e8e8e;font-weight: 700;">(<?=date('M j, Y',strtotime($project['dateBack7Days']))?> - <?=date('M j, Y',strtotime($project['current_date']))?>)</span></a></h5>
                             </div>
                             <div class="dataCount" style="float: right;min-width: 7%;">
                               <div class="text-center" style="text-align: center;">
                                 <a href="#" class="text-dark" style="border-radius: 20px;font-size: 20px;color: #000 !important;"><strong><?=$project['activityStartedInLast7Days']?></strong></a>
                               </div>
                             </div>
                           </div>
                        </div>
                        <div class="single_snapshot" style="width: 31.33%;float: left;margin-left: 8px;"">
                           <div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;background: #fff;box-shadow: 0 3px 6px rgba(0,0,0,0.16), 0 3px 6px rgba(0,0,0,0.23);">
                             <div class="project_icon" style="width: 50px;float: left;">
                               <div class="avatar-sm" >
                                 <img src="<?=base_url('assets/public/images/dashboard/icons-03.svg') ?>" alt="" style="width: 45px;">
                               </div>
                             </div>
                             <div class="project_name" style="margin-top:0;width: 70%;float: left;margin-left: 0;">
                               <h5 style="font-weight: 400;font-size: 11px;"><a href="javascript:void(0)" class="" style="line-height: 22px;color: #343a40!important;">Activities delayed more than 7 days<br> <span style="font-size: 11px;color: #8e8e8e;font-weight: 700;">(<?=date('M j, Y',strtotime($project['dateBack7Days']))?> - <?=date('M j, Y',strtotime($project['current_date']))?>)</span></a></h5>
                             </div>
                             <div class="dataCount" style="float: right;min-width: 7%;">
                               <div class="text-center" style="text-align: center;">
                                 <a href="#" class="text-dark" style="border-radius: 20px;font-size: 20px;color: #000 !important;"><strong><?=$project['changeRequestInLast7Days']?></strong></a>
                               </div>
                             </div>
                           </div>
                        </div>
                        <div class="single_snapshot" style="width: 31.99%;float: left;margin-left: 8px;">
                           <div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;background: #fff;box-shadow: 0 3px 6px rgba(0,0,0,0.16), 0 3px 6px rgba(0,0,0,0.23);">
                             <div class="project_icon" style="width: 50px;float: left;">
                               <div class="avatar-sm">
                                 <img src="<?=base_url('assets/public/images/dashboard/icons-02.svg') ?>" alt="" style="width: 45px;">
                               </div>
                             </div>
                             <div class="project_name" style="margin-top:0;width: 70%;float: left;margin-left: 0;">
                               <h5 style="font-weight: 400;font-size: 11px;"><a href="javascript:void(0)" class="" style="line-height: 22px;color: #343a40!important;">Activities didn't start but were scheduled to start in last 7 days<span style="font-size: 11px;color: #8e8e8e;font-weight: 700;">(<?=date('M j, Y',strtotime($project['dateBack7Days']))?> - <?=date('M j, Y',strtotime($project['current_date']))?>)</span></a></h5>
                             </div>
                             <div class="dataCount" style="float: right;min-width: 7%;">
                               <div class="text-center" style="text-align: center;">
                                 <a href="#" class="text-dark" style="border-radius: 20px;font-size: 20px;color: #000 !important;"><strong><?=$project['changeRequestInLast7Days']?></strong></a>
                               </div>
                             </div>
                           </div>
                        </div>
                        <div class="single_snapshot" style="width: 31.99%;float: left;margin-left: 8px;">
                           <div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;background: #fff; box-shadow: 0 3px 6px rgba(0,0,0,0.16), 0 3px 6px rgba(0,0,0,0.23);">
                             <div class="project_icon" style="width: 50px;float: left;">
                               <div class="avatar-sm" >
                                 <img src="<?=base_url('assets/public/images/dashboard/icons-06.svg') ?>" alt="" style="width: 45px;">
                               </div>
                             </div>
                             <div class="project_name" style="margin-top:0;width: 70%;float: left;margin-left: 0;">
                               <h5 style="font-weight: 400;font-size: 11px;"><a href="javascript:void(0)" class="" style="line-height: 22px;color: #343a40!important;">No. of task/ activity timeline update request in the last 7 days<span style="font-size: 11px;color: #8e8e8e;font-weight: 700;">(<?=date('M j, Y',strtotime($project['dateBack7Days']))?> - <?=date('M j, Y',strtotime($project['current_date']))?>)</span></a></h5>
                             </div>
                             <div class="dataCount" style="float: right;min-width: 7%;">
                               <div class="text-center" style="text-align: center;">
                                 <a href="#" class="text-dark" style="border-radius: 20px;font-size: 20px;color: #000 !important;"><strong><?=$project['changeRequestInLast7Days']?></strong></a>
                               </div>
                             </div>
                           </div>
                        </div>
                     </div>

                     <table id="example" class="datatable table table-striped table-bordered eventListing" style="border-collapse: collapse;text-indent: initial;border-spacing: 2px;width: 100%;margin: 0px 10px;background: #fff;border: 0;border-radius: 10px;max-width: 100%;display: block;margin-bottom: 5px;">
                     <tbody>
                        <tr style="border-right: 6px;">
                           <td style="border-right: 0;">
                              <img src="http://demopwc.in/centralvista/dev/assets/public/images/ticket.png" alt="" style="width: 45px;">
                           </td>
                           <td style="border-right: 0;">
                              <h5 style="display: flex;align-items: center;font-weight: 400;font-size: 13px;"><a href="#" style="line-height: 22px;color: #343a40!important;">Total Tickets created till <span style="font-size: 11px;color: #8e8e8e;font-weight: 700;">(<?=date('M j, Y',strtotime($project['current_date']))?>)</span> </a>
                              
                                 </h5>
                                 <span style="border-radius: 20px;font-size: 20px;color: #000 !important;"><strong><?=$project['totalTickets']?></strong></span>
                           </td>
                           <td style="border-right: 0;text-align: center;width: 18%;">
                              <span class="list-inline-item" style="">Completed
                                   <!-- <div class="dataCount">
                                     <div class="text-center"> -->
                                       <p class="text-dark" style="border-radius: 20px;font-size: 20px;color: #000;"><strong><?=$project['completedTickets']?></strong></p>
                                     <!-- </div>
                                   </div> -->
                                 </span>
                           </td>
                            <td style="border-right: 0;text-align: center;width: 18%;">
                              <span class="list-inline-item" style="">Ontime
                                   <!-- <div class="dataCount">
                                     <div class="text-center"> -->
                                       <p class="text-dark" style="border-radius: 20px;font-size: 20px;color: #000;"><strong><?=$project['ontimeTickets']?></strong></p>
                                     <!-- </div>
                                   </div> -->
                                 </span>
                           </td>
                            <td style="border-right: 0;text-align: center;width: 18%;">
                              <span class="list-inline-item" style="">Delayed
                                   <!-- <div class="dataCount">
                                     <div class="text-center"> -->
                                       <p class="text-dark" style="border-radius: 20px;font-size: 20px;color: #000;"><strong><?=$project['delayedTickets']?></strong></p>
                                     <!-- </div>
                                   </div> -->
                                 </span>
                           </td>
                        </tr>
                     </tbody>
                  </table>
                  </div>
               </section>
                <section class="financial-highlights" style="border: 1px solid #6a0d0c;position: relative;border-radius: 8px;background: #f3f3f3;margin-top: 25px;">
                    <div class="page-title">
                       
                           <div class="project_name">
                              <p style="background:#6a0d0c;padding: 0px;width:20%;color: white;margin-top: -13px;border-radius: 12px;z-index: 9;position: relative;padding: 0px 8px;text-align: center;">Financial Highlights</p>
                           </div>
                       
                     </div>
                   
                     <div class="innerFinancial" style="padding:0px 5px;margin-top: -5px;margin-bottom: 10px;">
                        <div class="primageBorder" style="margin-left: 0px;">
                            <div class="card newBorderAdd">
                              <div class="card-body p-2 col_fourth m-0">
                                <div class="">
                                  <img src="<?= base_url('assets/public/images/dashboard/icons-07.svg'); ?>" height="50px" class="mr-2 p-2 bg-light rounded">
                                  <p class="mb-0"> Invoices raised </p>
                                </div>
                                <a href="#"><h3 class="timer count-title open_delayed_tickets">12</h3></a>
                              </div>
                            </div>
                        </div>
                        <div class="primageBorder">
                            <div class="card newBorderAdd">
                              <div class="card-body p-2 col_fourth m-0">
                                <div class="">
                                  <img src="<?= base_url('assets/public/images/dashboard/icons-08.svg'); ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
                                  <p class="mb-0 "> Invoice Amount </p>
                                </div>
                                <a href="#"><h3 class="timer count-title open_delayed_tickets">12</h3></a>
                              </div>
                            </div>
                        </div>
                        <div class="primageBorder">
                            <div class="card newBorderAdd">
                              <div class="card-body p-2 col_fourth m-0">
                                <div class="">
                                  <img src="<?= base_url('assets/public/images/dashboard/icons-09.svg'); ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
                                  <p class="mb-0"> Invoice Approved  </p>
                                </div>
                                <a href="#"><h3 class="timer count-title open_delayed_tickets"> 12</h3></a>
                              </div>
                            </div>
                        </div>
                        <div class="primageBorder">
                            <div class="card newBorderAdd">
                              <div class="card-body p-2 col_fourth m-0">
                                <div class="">
                                  <img src="<?= base_url('assets/public/images/dashboard/icons-11.svg'); ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
                                  <p class="mb-0"> Cost Allocated </p>
                                </div>
                                <a href="#"><h3 class="timer count-title open_delayed_tickets"> <?=$project['cost_allocated']?></h3></a>
                              </div>
                            </div>
                        </div>
                        <div class="primageBorder" style="margin-right: 0px;">
                            <div class="card newBorderAdd">
                              <div class="card-body p-2 col_fourth m-0">
                                <div class="">
                                  <img src="<?= base_url('assets/public/images/dashboard/icons-11.svg'); ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
                                  <p class="mb-0 "> Expenditure Incurred  </p>
                                </div>
                                <a href="#"><h3 class="timer count-title open_delayed_tickets"> 12</h3></a>
                              </div>
                            </div>
                        </div>
                    </div>
               </section>
               <!-- bhavika 23-03-21 ends -->
               <?php if(count($project['images'])){ ?>
               <section class="multi_step_form" style="display: block;overflow: hidden;background-position: bottom;width: 100%;margin-top: 25px;border: 1px solid #6a0d0c;position: relative;border-radius: 8px;background: #f3f3f3;margin-top: 25px;page-break-after:<?php if($project['isLast']){echo "avoid";}else{echo "always";} ?>">
                                    <div class="full_width_photo parallax-window transparent">
                             <div class="page-title">
                                <div>
                                  <p style="background:#6a0d0c;padding: 0px;width:25%;color: white;margin-top: -13px;border-radius: 12px;z-index: 9;position: relative;padding: 0px 8px;text-align: center;">Project Images</p>
                                </div>
                              
                             </div>
                      </div>
                  <table id="example" class="datatable table table-striped table-bordered eventListing" style="    margin-bottom: 0;" style="border-collapse: collapse;text-indent: initial;border-spacing: 2px;width: 100%;">
                     <tbody>
                        <tr style="padding-top: 15px;">
                           <?php 
                           for($img=0; $img<=2; $img++){ 
                              if(!isset($project['images'][$img])){
                                 break;
                              }
                              ?>
                           <td><img src="<?=base_url(ACTIVITY_IMAGE.'/'.$project['images'][$img]->image)?>" style="width: 250px;height: 150px;object-fit: cover;"></td>
                           <?php } ?>
                        </tr>
                        <tr style="padding-top: 15px;">
                           <?php 
                           for($img=3; $img<=5; $img++){ 
                              if(!isset($project['images'][$img])){
                                 break;
                              }
                              ?>
                           <td><img src="<?=base_url(ACTIVITY_IMAGE.'/'.$project['images'][$img]->image)?>" style="width: 250px;height: 150px;object-fit: cover;"></td>
                           <?php } ?>
                        </tr>
                        <!-- <tr style="padding-top: 15px;">
                           <?php 
                           for($img=6; $img<=9; $img++){ 
                              if(!isset($project['images'][$img])){
                                 break;
                              }
                              ?>
                           <td><img src="<?=base_url(ACTIVITY_IMAGE.'/'.$project['images'][$img]->image)?>" style="width: 250px;height: 150px;object-fit: cover;"></td>
                           <?php } ?>
                        </tr> -->
                        <?php ?>
                     </tbody>
                  </table>
               </section>
            <?php } ?>
                <?php $i=$i+1; } ?>
            </div>
         </div>
      </div> 
      <?php } ?>
   </body>
</html>