<!doctype html>
<html lang="en">
<head>
   <meta charset="utf-8" />
   <title>Report</title>
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <!-- App favicon -->
   <link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>
   <link rel="stylesheet" href="<?=base_url('assets/public/css/theme1.css');?>"/>
   <link rel="stylesheet" href="<?=base_url('assets/public/css/owl.carousel.min.css');?>"/>
   <link rel="stylesheet" href="<?=base_url('assets/public/css/owl.theme.default.min.css');?>"/>
   <link rel="stylesheet" href="<?=base_url('assets/public/css/jquery.fancybox.min.css');?>"/>
   <?php $this->load->view('common/dashhead');?>
   <?php $this->load->view('common/dashheader');?>
   <style>
   .btn-info.focus, .btn-info:focus {
    color: #fff;
    background-color: #f46a6a !important;
    border: none !important;
    -webkit-box-shadow: none !important;
    box-shadow: none !important;
}
   .btn-info:hover {
    color: #fff;
    background-color: #6a0d0c !important;
    border: none;
}
   .btn-info {
    color: #fff;
    background-color: #6a0d0c !important;
    border: none !important;
}
      body{
         overflow-x: hidden;
      }
      /*bhavika 20-03-21*/
      .bg-gray{
	     background: #6a0d0c;
	    color: #fff;
	    text-align: left;
	    margin-bottom: 0;
	    border-radius: 0px;
      }
      .bg-gray h5{
         text-align: center;
         color: #fff;
         margin-bottom: 0;
             padding: 7px 1px;
      }
      /*.main-block div {
         background: #f7f7f7;
         position: absolute;
         top: -35px;
         width: 196px;
         padding: 8px;
         left: -8px;
         border-radius: 4px;
         text-align: center;
      }*/
     /* .progressProject{
         border: 1px dashed #ccc;
         padding: 8px;
         margin: 0;
      }*/
      .addTask_project_drop{
         text-align: center;
      }
      .activity_topEdit{
         margin-bottom: 7px !important;
         margin-top: 7px;
      }
      .projectGallery img{
         height: 150px;
         /*width: 100%;*/
         object-fit: cover;
         margin: 0 auto;
         text-align: center;
         display: block;
      }
      .report_download_btn{
         display: block;
      }
      .sideStickySummary{
         max-height: 49vh;
         overflow-y: scroll;
         padding-top: 10px;
      }
      .sideStickySummary h1.sideViewHeading{
        text-align: left;
        font-size: 20px;
        /*border-bottom: 1px dashed #ccc;*/
        /*padding-bottom: 7px;*/
        /*margin-bottom: 12px;*/
            margin-top: 7px;
        font-weight: 600;
        letter-spacing: .77px;
        color: #282874;
        text-transform: uppercase;
     }
     .sideViewHeading img{
       width: 20px;
       margin-right: 3px;
    }
    .projectGallery {
     background: #f5f5f5;
  }
  .card-body.message_data {
     color: #ccc;
     text-align: center;
     font-size: 17px;
     width: 100%;
     margin: auto;
  }
  .card-body.message_data img{
   width: 32%;
  }
  .customLeft{
    position: relative;
    left: 26px;
  }
  @media (min-width: 1440px){
   .sideStickySummary{
      max-height: 74vh;
   }
}
@media (min-width: 1200px){
   body[data-layout=horizontal] .container-fluid, body[data-layout=horizontal] .navbar-header {
    max-width: 100%;
 }
}


.projectSnapshots {
    /*background: #5b5b7a;*/
    background: #ffffff;
}
.highlights_info {
    /* background: #5b5b7a; */
    position: relative;
    padding: 10px;
    /*margin-top: 12px;*/
    /*border: 1px dashed #ccc;
    border-top: 0;*/
}
.projectDetailsNew {
    box-shadow: 0 0px 7px 0 rgb(0 0 0 / 4%), 0 0px 15px 0 rgb(218 218 218 / 8%);
    -webkit-transition: all 0.3s ease-in-out;
    -moz-transition: all 0.3s ease-in-out;
    -o-transition: all 0.3s ease-in-out;
    transition: all 0.3s ease-in-out;
   text-align: center;
    max-height: 162px;
    background: white;
    height: 162px;
}
/*.highlights_info .project_icon {
    width: 50px;
    float: left;
}
.project_icon .avatar-sm img {
    width: 45px;
    position: relative;
    top: 4px;
}
.highlights_info .project_name {
    float: left;
 
    margin-left: 0;
    margin-top: 5px;
}*/
.project_name h5 {
    font-weight: 400;
        font-size: 12px !important;
}

.highlight_counts a {
    display: block;
}

span.date_duration{
    font-size: 11px;
    color: #8e8e8e;
    font-weight: 700;
}
span.date_duration i{
  margin-right: 3px;
}
.customLeft1{
  position: relative;
    left: -10px;
}
.orDivider {
    position: relative;
        margin-bottom: 0;
            border-top: 1px dashed #556ee6;
}
.snapshots_heading h5{
    /*position: absolute;*/
    color: #6a0d0c;
    /*top: 50%;*/
    background: #fff;
    /*left: 50%;*/
    /*transform: translate(-50%, -50%);*/
    /*height: 26px;*/
    font-size: 15px;
    padding: 0 8px;
        margin-bottom: 0;
    font-weight: 600;
    letter-spacing: .77px;
    top: 27px;
}
.snapshots_heading{
      margin-top: 20px;
}
.activeTotalTickets li {
    border-right: 1px dashed #ccc;
    font-size: 17px;
    padding-right: 8px;
}
.activeTotalTickets li:last-child{
  border-right: 0;
}
.project_name h5 a{
  line-height: 17px;
}

.completed {
    background: #6a0d0c;
}
.ontime {
    background: #6a0d0c;
}
.delayed {
    background: #6a0d0c;
}
.notstarted {
    background: #6a0d0c;
}
ul.list-inline.addTask_project_drop {
    margin-bottom: 0px;
}
.innerFinancial {
    display: grid;
    grid-template-columns: repeat(5,161px);
    grid-column-gap: 10px
}

.primageBorder {
    text-align: center;
    box-shadow: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);
    transition: all 0.3s cubic-bezier(.25,.8,.25,1);
}

.primageBorder .card-body {
        background: #6a0d0c17;
}
.selectProjectsQui {
    border-bottom: 1px solid #ccc;
}
.newBorderAdd .card-body img {
    background: #ede8ee!important;
    padding: 4px !important;
}
.newBorderAdd .card-body h3 {
    font-size: 17px;
    margin-top: 7px;
}

.progressProject {
    border: 1px solid #6a0d0c;
    border-radius: 5px;
    background: #f4f4f4;
    padding: 6px 5px;
}
.main-block div {
    background: #f3f3f3;
    position: absolute;
    top: -28px;
    width: 194px;
    padding: 0px;
    left: 0px;
    border-radius: 4px;
    text-align: center;
}
.suvidhaCenterHead .snapshots_heading h5 {
    background: #6a0d0c;
    color: white;
    padding: 6px 8px;
    display: inline-block;
    border-radius: 12px;
    font-size: 12px;

}

.suvidhaCenterHead .projectSnapshots {
    border: 1px solid #6a0d0c;
    position: relative;
    border-radius: 8px;
    background: #f3f3f3;
}

.suvidhaCenterHead .snapshots_heading {
    margin-top: 0px;
    position: absolute;
    top: -16px;
    left: 0px;
}
.dataCount a {
    background: none;
    color: #6a0d0c !important;
    font-size: 34px;
    padding: 0px;
    line-height: 30px;
}
.projectDetailsNew .avatar-sm {
    width: 43px;
    margin: 0 auto;
    height: 43px;
}
.atsTicket .projectDetailsNew {
    height: auto;
}
.atsTicket .project_name h5 {
    font-size: 16px !important;
}
.row.suvidhaCenterHead {
    margin: 0px;
}

.row.suvidhaCenterHead {
    margin: 0px;
}

.financialHighlight {
    border: 1px solid #6a0d0c;
    margin-top: 23px;
    border-radius: 8px;
    position: relative;
}

.financialHighlight .snapshots_heading {
    position: absolute;
    top: -13px;
    margin-top: 0px;
}

.financialHighlight .snapshots_heading h5 {
    background: #6a0d0c;
    color: white;
    padding: 6px 8px;
    display: inline-block;
    border-radius: 12px;
    font-size: 12px;
}

.innerFinancial {
    margin-bottom: 9px;
    margin-left: 6px;
    margin-top: 21px;
}
.row.progressProject {
    margin: 0px;
}
.row.projectImgs {
    border-radius: 7px;
    margin: 0px;
    border: 1px solid #6a0d0c;
    position: relative;
    padding-bottom: 10px;
}
.projectImgs .snapshots_heading {position: absolute !important;top: -14px;}

.projectImgs .snapshots_heading h5 {
    background: #6a0d0c;
    color: white;
    padding: 6px 8px;
    display: inline-block;
    border-radius: 12px;
    font-size: 12px;
}

.projectImgs .col-md-12 {
    padding-left: 0px;
    margin-bottom: 21px;
}
hr.dropMainline {
    border-top: 2px solid #6a0d0c;
    position: absolute;
    top: 4px;
    width: 100%;
}

.dropMainTitle {
    position: relative;
}

.addTask_project_drop li.list-inline-item {
    background: white;
    position: relative;
    z-index: 1;
}

h4.card-title.activity_topEdit {
}

.addTask_project_drop li.list-inline-item:first-child {
    margin-right: -7px;
    padding: 0px 9px;
}

.dropMainTitle::before {
    position: absolute;
    content: "";
    height: 11px;
    width: 11px;
    background: #ff9f00;
    left: -1px;
    border-radius: 13px;
    top: 15px;
}

.dropMainTitle::after {
    position: absolute;
    content: "";
    height: 11px;
    width: 11px;
    background: #ff9f00;
    right: -1px;
    border-radius: 13px;
    top: 15px;
}

.progressNewTb .card.boxshadow {
    background: none !important;
    border: 1px solid #005caf !important;
}

.progressNewTb .card.boxshadow h3 {
    color: #4f4f4f !important;
}

.progressNewTb .card.boxshadow p {
    color: #2b2b2b;
}
h4.card-title.activity_topEdit {
    padding-left: 0px;
    font-weight: 600;
}
</style>
</head>
<body>
   <div class="dark-overlay"></div>
   <div class="box">
   </div>
   <!-- Begin page -->
   <div id="layout-wrapper">
      <!-- ============================================================== -->
      <!-- Start right Content here -->
      <!-- ============================================================== -->
      <div class="main-content">
         <div class="page-content">
            <div class="container-fluid">
               <!-- start page title -->
               <div class="row">
                  <div class="col-12">
                     <div class="page-title-box d-flex align-items-center justify-content-between">
                        <h4 class="mb-0 font-size-18">Reports</h4>
                        <div class="page-title-right">
                           <ol class="breadcrumb m-0">
                              <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                              <li class="breadcrumb-item active">Reports</li>
                           </ol>
                        </div>
                     </div>
                  </div>
               </div>
               <!-- end page title -->
               <div class="row">
                  <div class="col-md-3 justify-content-center">
                     <div class="row">
                        <div class="col-md-12 mb-3">
                           <form action="<?=base_url('reporting/index')?>">
                              <select class="col-md-12 form-control mb-2" name="project_id">
                                 <option value="">Select Project</option>
                                 <option <?=(isset($project_id) && $project_id==0 && $project_id!='') ? 'selected' : '' ?> value="0">All Projects</option>
                                 <?php foreach($usersProjectM as $key => $project){ ?>
                                    <option  <?=(isset($project_id) && $project_id==$project->project_id) ? 'selected' : '' ?> value="<?=$project->project_id?>"><?=$project->project_title?></option>
                                 <?php } ?>
                              </select>
                              <button type="submit" class="col-md-12 btn btn-info">Generate Report</button>
                           </form>
                        </div>
                        <!-- <div class="col-md-12">
                           <a class="btn btn-success report_download_btn" href="<?=base_url('reporting/export/'.encrypt($project_id))?>"><i class="fa fa-file-pdf"></i>&nbsp;Download</a>
                        </div> -->
                     </div>
                  </div>
                  <!-- NO DATA SELECTED -->
                  <?php if($project_id==''){ ?>
                     <div class="col-md-9">
                        <div class="card">
                           <div class="card-body message_data text-center">
                              <img src="https://cdn.dribbble.com/users/1516183/screenshots/5630986/drawinsights.gif">
                              <!-- <p><i class="fas fa-info-circle fa-4x"></i></p> -->
                              <p>Please select project name from dropdown to generate report</p>
                           </div>
                        </div>
                     </div>
                  <?php }else if($project_id==0){?>
                     <!-- NO DATA SELECTED -->
                     <div class="col-md-9">
                        <div class="card">
                           <div class="card-body sideStickySummary">
                              <div class="row" style="margin-left: 0px; margin-right:0px;border-bottom: 1px dashed #ccc;margin-bottom: 12px; ">
                                <div class="col-md-6">
                                 <!-- <h1 class="sideViewHeading"><img src="<?=base_url('assets/public/images/preview.png') ?>"> Preview</h1> -->
                               </div>
                                <div class="col-md-6">
                                 <a class="btn btn-success report_download_btn" style="text-align: right; font-size: 12px;  padding-bottom: 7px; margin-bottom: 12px; font-weight: 600; letter-spacing: .77px;right: 34px;display: inline-block;float: right;" href="<?=base_url('reporting/export/'.encrypt($project_id))?>"><i class="fa fa-file-pdf"></i>&nbsp;Download Report</a>
                               </div>
                              </div>
                              <div class="bg-gray">
                                 <h5>Project Summary</h5>
                              </div>
                              <table id="agency" class="datatable table table-striped table-bordered task_table_list">
                                 <thead>
                                    <tr>
                                       <th>S.No.</th>
                                       <th>Project Name</th>
                                       <th class="text-center">Actual Progress</th>
                                       <th class="text-center">Required Progress</th>
                                       <th class="text-center">Difference</th>
                                       <th class="text-center">Expected End Date</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php $i=1; foreach($physicalProgress as $key=> $project){ ?>
                                       <tr>
                                          <td><?=$i?></td>
                                          <td><?=$project['name']?></td>
                                          <td class="text-center"><?=number_format((float)$project['weightageProgress'], 2, '.', '')?>%</td>
                                          <td class="text-center"><?=number_format((float)$project['requiredPercentage'], 2, '.', '')?>%</td>
                                          <td class="text-center" style="color: <?=(number_format((float)$project['diffrenceInProgress'], 2, '.', '')>0) ? 'red' : '' ?>"><?=number_format((float)$project['diffrenceInProgress'], 2, '.', '')?>%</td>
                                          <td class="text-center"><?=$project['expectedEndDateValue']?></td>
                                       </tr>
                                       <?php $i=$i+1; } ?>
                                    </tbody>
                                 </table>
                                 <div class="bg-gray">
                                    <h5>Project Wise Progress</h5>
                                 </div>
                                 <?php $i=1; foreach($usersProject as $key=> $project){ $project = (array)$project?>
                                    <!-- <div class="col-md-12"> -->
                                       <div class="card">
                                          <div class="card-body" style="padding-top: 0px;padding-left: 2px;padding-right: 2px; ">
                                            <div class="dropMainTitle">
                                              <ul class="list-inline addTask_project_drop">
                                                <li class="list-inline-item">
                                                   <h4 class="card-title">Project Name:</h4>
                                                </li>
                                                <li class="list-inline-item">
                                                   <h4 class="card-title activity_topEdit"><?=$project['project_title']?></h4>
                                                </li>
                                              </ul>
                                              <hr class="dropMainline">
                                            </div>
                                             
                                             <div class="row align-items-center progressProject">
                                                <div class="col-md-3 main-block">
                                                   <div>
                                                      <span>Total Tasks<br> 
                                                         <strong style="font-size: 23px"> <?=count($project['taskStatus']['totalTaskArr'])?> </strong> </span>
                                                      </div>
                                                   </div>
                                                   <div class="col-md-2 col-sm-6">
                                                      <div class="card completed text-light mb-0 boxshadow">
                                                         <div class="card-body  p-1  text-center">
                                                            <a style="color: white;"  href="javascript:void(0)">
                                                               <p class="mb-0">Completed</p>
                                                               <h3 class="mb-0 text-light"><span> <?=count($project['taskStatus']['completed'])?> </span> </h3>
                                                            </a>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div class="col-md-2 col-sm-6">
                                                      <div class="card ontime text-light mb-0 boxshadow">
                                                         <div class="card-body  p-1  text-center">
                                                            <a style="color: white;"  href="javascript:void(0)">
                                                               <p class="mb-0">Ontime </p>
                                                               <h3 class="mb-0 text-light"><span> <?=count($project['taskStatus']['ontime'])?> </span> </h3>
                                                            </a>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div class="col-md-2 col-sm-6">
                                                      <div class="card delayed text-light mb-0 boxshadow">
                                                         <div class="card-body  p-1  text-center">
                                                            <a style="color: white;"  href="javascript:void(0)">
                                                               <p class="mb-0">Delayed </p>
                                                               <h3 class="mb-0 text-light"><span> <?=count($project['taskStatus']['delayed']) + count($project['taskStatus']['criticalDelay'])?></span> </h3>
                                                            </a>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div class="col-md-2 col-sm-6">
                                                      <div class="card notstarted text-light mb-0 boxshadow">
                                                         <div class="card-body  p-1  text-center">
                                                            <a style="color: white;"  href="javascript:void(0)">
                                                               <p class="mb-0">Not Started</p>
                                                               <h3 class="mb-0 text-light"><span> <?=count($project['taskStatus']['notstart'])?> </span> </h3>
                                                            </a>
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row align-items-center progressProject mt-3">
                                                   <div class="col-md-3 main-block">
                                                      <div>
                                                         <span>Total Activities<br> 
                                                            <strong style="font-size: 23px"> <?=$project['activityStatus']['total_activity']?> </strong> </span>
                                                         </div>
                                                      </div>
                                                      <div class="col-md-2 col-sm-6">
                                                         <div class="card completed text-light mb-0 boxshadow">
                                                            <div class="card-body  p-1  text-center">
                                                               <a style="color: white;"  href="javascript:void(0)">
                                                                  <p class="mb-0">Completed</p>
                                                                  <h3 class="mb-0 text-light"><span> <?=count($project['activityStatus']['completed'])?> </span> </h3>
                                                               </a>
                                                            </div>
                                                         </div>
                                                      </div>
                                                      <div class="col-md-2 col-sm-6">
                                                         <div class="card ontime text-light mb-0 boxshadow">
                                                            <div class="card-body  p-1  text-center">
                                                               <a style="color: white;"  href="javascript:void(0)">
                                                                  <p class="mb-0">Ontime </p>
                                                                  <h3 class="mb-0 text-light"><span> <?=count($project['activityStatus']['ontime'])?> </span> </h3>
                                                               </a>
                                                            </div>
                                                         </div>
                                                      </div>
                                                      <div class="col-md-2 col-sm-6">
                                                         <div class="card delayed text-light mb-0 boxshadow">
                                                            <div class="card-body  p-1  text-center">
                                                               <a style="color: white;"  href="javascript:void(0)">
                                                                  <p class="mb-0">Delayed </p>
                                                                  <h3 class="mb-0 text-light"><span> <?=count($project['activityStatus']['delayed'])?> </span> </h3>
                                                               </a>
                                                            </div>
                                                         </div>
                                                      </div>
                                                      <div class="col-md-2 col-sm-6">
                                                         <div class="card notstarted text-light mb-0 boxshadow">
                                                            <div class="card-body  p-1  text-center">
                                                               <a style="color: white;"  href="javascript:void(0)">
                                                                  <p class="mb-0">Not Started</p>
                                                                  <h3 class="mb-0 text-light"><span> <?=count($project['activityStatus']['notstart'])?> </span> </h3>
                                                               </a>
                                                            </div>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div class="row align-items-center progressProject mt-3">
                                                      <div class="col-md-3 main-block">
                                                         <div>
                                                            <span>Total Critical Activities<br> 
                                                               <strong style="font-size: 23px"> <?=$project['criticalActivity']['total_critical']?> </strong> </span>
                                                            </div>
                                                         </div>
                                                         <div class="col-md-2 col-sm-6">
                                                            <div class="card completed text-light mb-0 boxshadow">
                                                               <div class="card-body  p-1  text-center">
                                                                  <a style="color: white;"  href="javascript:void(0)">
                                                                     <p class="mb-0">Completed</p>
                                                                     <h3 class="mb-0 text-light"><span> <?=count($project['criticalActivity']['completed'])?> </span> </h3>
                                                                  </a>
                                                               </div>
                                                            </div>
                                                         </div>
                                                         <div class="col-md-2 col-sm-6">
                                                            <div class="card ontime text-light mb-0 boxshadow">
                                                               <div class="card-body  p-1  text-center">
                                                                  <a style="color: white;"  href="javascript:void(0)">
                                                                     <p class="mb-0">Ontime </p>
                                                                     <h3 class="mb-0 text-light"><span> <?=count($project['criticalActivity']['ontime'])?> </span> </h3>
                                                                  </a>
                                                               </div>
                                                            </div>
                                                         </div>
                                                         <div class="col-md-2 col-sm-6">
                                                            <div class="card delayed text-light mb-0 boxshadow">
                                                               <div class="card-body  p-1  text-center">
                                                                  <a style="color: white;"  href="javascript:void(0)">
                                                                     <p class="mb-0">Delayed </p>
                                                                     <h3 class="mb-0 text-light"><span> <?=count($project['criticalActivity']['delayed'])?> </span> </h3>
                                                                  </a>
                                                               </div>
                                                            </div>
                                                         </div>
                                                         <div class="col-md-2 col-sm-6">
                                                            <div class="card notstarted text-light mb-0 boxshadow">
                                                               <div class="card-body  p-1  text-center">
                                                                  <a style="color: white;"  href="javascript:void(0)">
                                                                     <p class="mb-0">Not Started</p>
                                                                     <h3 class="mb-0 text-light"><span> <?=count($project['criticalActivity']['notstart'])?> </span> </h3>
                                                                  </a>
                                                               </div>
                                                            </div>
                                                         </div>
                                                      </div>
                                                      <div class="row suvidhaCenterHead">
                                                <!-- bhavika 23-03-21 starts-->
                                                     <div class="card mt-4" style="margin-bottom: 0;">
                                                     
                                                        <div class="card-body highlights_info projectSnapshots">
                                                           <div class="snapshots_heading">
                                                              <h5>Project Highlights</h5>
                                                          </div>
                                                          <div class="row mt-2" >
                                                            <div class="col-md-4">
                                                              <div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                                                                <div class="project_icon">
                                                                  <div class="avatar-sm">
                                                                    <img src="<?=base_url('assets/public/images/dashboard/icons-01.svg') ?>" alt="">
                                                                  </div>
                                                                </div>
                                                                <div class="project_name">
                                                                  <h5 class="font-size-14 mb-1 mt-2"><a href="javascript:void(0)" class="text-dark">No. of activities started in the last 7 days  <span class="date_duration">(<?=date('M j, Y',strtotime($project['dateBack7Days']))?> - <?=date('M j, Y',strtotime($project['current_date']))?>)</span></a></h5>
                                                                  <!-- <span class="date_duration"><i class="fas fa-calendar-alt"></i> 23/03/2021 - 30/03/2021</span> -->
                                                                </div>
                                                                <div class="dataCount highlight_counts">
                                                                  <div class="text-center">
                                                                    <a href="javascript:void(0)" class="text-dark"><?=$project['movedFromDelayedToOntime']?></a>
                                                                  </div>
                                                                </div>
                                                              </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                              <div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                                                                <div class="project_icon">
                                                                  <div class="avatar-sm">
                                                                    <img src="<?=base_url('assets/public/images/dashboard/icons-05.svg') ?>" alt="">
                                                                  </div>
                                                                </div>
                                                                <div class="project_name">
                                                                  <h5 class="font-size-14 mb-1 mt-2"><a href="javascript:void(0)" class="text-dark">No. of activities that moved from on-time to delayed in the last 7 days   <span class="date_duration">(<?=date('M j, Y',strtotime($project['dateBack7Days']))?> - <?=date('M j, Y',strtotime($project['current_date']))?>)</span></a></h5>
                                                                  <!-- <span class="date_duration"><i class="fas fa-calendar-alt"></i> 23/03/2021 - 30/03/2021</span> -->
                                                                </div>
                                                                <div class="dataCount highlight_counts">
                                                                  <div class="text-center">
                                                                    <a href="javascript:void(0)" class="text-dark"><?=$project['movedFromOntimeToDelayed']?></a>
                                                                  </div>
                                                                </div>
                                                              </div>
                                                            </div>

                                                            <div class="col-md-4">
                                                              <div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                                                                <div class="project_icon">
                                                                  <div class="avatar-sm">
                                                                    <img src="<?=base_url('assets/public/images/dashboard/icons-04.svg') ?>" alt="">
                                                                  </div>
                                                                </div>
                                                                <div class="project_name" >
                                                                  <h5 class="font-size-14 mb-1 mt-2"><a href="#" class="text-dark">No. of activities that moved from delayed to on-time in the last 7 days  <span class="date_duration">(<?=date('M j, Y',strtotime($project['dateBack7Days']))?> - <?=date('M j, Y',strtotime($project['current_date']))?>)</span></a></h5>
                                                                  <!-- <span class="date_duration"><i class="fas fa-calendar-alt"></i> 23/03/2021 - 30/03/2021</span> -->
                                                                </div>
                                                                <div class="dataCount highlight_counts">
                                                                  <div class="text-center">
                                                                    <a href="javascript:void(0)" class="text-dark"><?=$project['activityStartedInLast7Days']?></a>
                                                                  </div>
                                                                </div>
                                                              </div>
                                                            </div>
                                                            <div class="col-md-4 mt-3">
                                                              <div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                                                                <div class="project_icon">
                                                                  <div class="avatar-sm">
                                                                    <img src="<?=base_url('assets/public/images/dashboard/icons-03.svg') ?>" alt="">
                                                                  </div>
                                                                </div>
                                                                <div class="project_name" >
                                                                  <h5 class="font-size-14 mb-1 mt-2"><a href="javascript:void(0)" class="text-dark">No. of activities delayed more than 7 days<span class="date_duration">(<?=date('M j, Y',strtotime($project['dateBack7Days']))?> - <?=date('M j, Y',strtotime($project['current_date']))?>)</span></a></h5>
                                                                  <!-- <span class="date_duration"><i class="fas fa-calendar-alt"></i> 23/03/2021 - 30/03/2021</span> -->
                                                                </div>
                                                                <div class="dataCount highlight_counts">
                                                                  <div class="text-center">
                                                                    <a href="javascript:void(0)" class="text-dark"><?=$project['changeRequestInLast7Days']?></a>
                                                                  </div>
                                                                </div>
                                                              </div>
                                                            </div>
                                                            <div class="col-md-4 mt-3">
                                                              <div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                                                                <div class="project_icon">
                                                                  <div class="avatar-sm">
                                                                    <img src="<?=base_url('assets/public/images/dashboard/icons-06.svg') ?>" alt="">
                                                                  </div>
                                                                </div>
                                                                <div class="project_name" >
                                                                  <h5 class="font-size-14 mb-1 mt-2"><a href="javascript:void(0)" class="text-dark">No. of task/ activity timeline update request in the last 7 days <span class="date_duration">(<?=date('M j, Y',strtotime($project['dateBack7Days']))?> - <?=date('M j, Y',strtotime($project['current_date']))?>)</span></a></h5>
                                                                  <!-- <span class="date_duration"><i class="fas fa-calendar-alt"></i> 23/03/2021 - 30/03/2021</span> -->
                                                                </div>
                                                                <div class="dataCount highlight_counts">
                                                                  <div class="text-center">
                                                                    <a href="javascript:void(0)" class="text-dark"><?=$project['changeRequestInLast7Days']?></a>
                                                                  </div>
                                                                </div>
                                                              </div>
                                                            </div>
                                                            <div class="col-md-4 mt-3">
                                                              <div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                                                                <div class="project_icon">
                                                                  <div class="avatar-sm">
                                                                    <img src="<?=base_url('assets/public/images/dashboard/icons-02.svg') ?>" alt="">
                                                                  </div>
                                                                </div>
                                                                <div class="project_name">
                                                                  <h5 class="font-size-14 mb-1 mt-2"><a href="javascript:void(0)" class="text-dark">Activities didn't start but were scheduled to start in last <span class="date_duration">(<?=date('M j, Y',strtotime($project['dateBack7Days']))?> - <?=date('M j, Y',strtotime($project['current_date']))?>)</span></a></h5>
                                                                </div>
                                                                <div class="dataCount highlight_counts">
                                                                  <div class="text-center">
                                                                    <a href="javascript:void(0)" class="text-dark"><?=$project['changeRequestInLast7Days']?></a>
                                                                  </div>
                                                                </div>
                                                              </div>
                                                            </div>

                                                            <div class="col-md-12 mt-3 atsTicket">
                                                              <div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;min-height: auto;">
                                                                
                                                                <div class="row project_name" style="align-items: center;justify-content: space-between;">
                                                                <div class="col-md-5">
                                                                  <h5 class="font-size-14 mb-1" style=""><a href="javascript:void(0)" class="text-dark">Total Tickets Created<span class="date_duration">(<?=date('M j, Y',strtotime($project['current_date']))?>)</span></a>
                                                                   <div class="dataCount" style="position: relative;top: 3px;">
                                                                        <div class="text-center">
                                                                          <a href="javascript:void(0)" class="text-dark" style="display: inline-block;top: -2px;margin-left: 7px;font-size: 21px;"><?=$project['totalTickets']?></a>
                                                                        </div>
                                                                      </div>
                                                                    </h5>
                                                                </div>
                                                               <!--  <div class="col-md-2">
                                                                  <div class="project_icon">
                                                                    <div class="avatar-sm">
                                                                      <img src="<?=base_url('assets/public/images/dashboard/icons-02.svg') ?>" alt="" style="top: 0 !important;">
                                                                    </div>
                                                                  </div>
                                                                </div> -->
                                                                <div class="col-md-5 text-right">
                                                                    <ul class="list-inline mb-0 activeTotalTickets">
                                                                      <li class="list-inline-item">Completed
                                                                        <div class="dataCount">
                                                                          <div class="text-center">
                                                                            <a href="javascript:void(0)" class="text-dark" style="display: inline-block;top: -2px;margin-left: 7px;font-size: 21px;"><?=$project['completedTickets']?></a>
                                                                          </div>
                                                                        </div>
                                                                      </li>
                                                                      <li class="list-inline-item">Ontime
                                                                        <div class="dataCount">
                                                                          <div class="text-center">
                                                                            <a href="javascript:void(0)" class="text-dark" style="display: inline-block;top: -2px;margin-left: 7px;font-size: 21px;"><?=$project['ontimeTickets']?></a>
                                                                          </div>
                                                                        </div>
                                                                      </li>
                                                                      <li class="list-inline-item">Delayed
                                                                        <div class="dataCount">
                                                                          <div class="text-center">
                                                                            <a href="javascript:void(0)" class="text-dark" style="display: inline-block;top: -2px;margin-left: 7px;font-size: 21px;"><?=$project['delayedTickets']?></a>
                                                                          </div>
                                                                        </div>
                                                                      </li>
                                                                    </ul>
                                                                </div>
                                                               </div>
                                                              </div>
                                                            </div>
                                                          </div>
                                                        </div>
                                                      </div>
                                                   <!-- bhavika 23-03-21 ends -->
                                                    </div>
                                                    <div class="financialHighlight">
                                                        <div class="snapshots_heading">
                                                           <h5>Financial Highlights</h5>
                                                        </div>
                                                        <div class="innerFinancial">
                                                            <div class="primageBorder">
                                                                <div class="card newBorderAdd">
                                                                  <div class="card-body p-2 col_fourth m-0">
                                                                    <div class="">
                                                                      <img src="<?= base_url('assets/public/images/dashboard/icons-07.svg'); ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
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
                                                                    <a href="#"><h3 class="timer count-title open_delayed_tickets"> 12</h3></a>
                                                                  </div>
                                                                </div>
                                                              </div>
                                                              <div class="primageBorder">
                                                                <div class="card newBorderAdd">
                                                                  <div class="card-body p-2 col_fourth m-0">
                                                                    <div class="">
                                                                      <img src="<?= base_url('assets/public/images/dashboard/icons-10.svg'); ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
                                                                      <p class="mb-0"> Cost Allocated </p>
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
                                                                      <p class="mb-0 "> Expenditure Incurred  </p>
                                                                    </div>
                                                                    <a href="#"><h3 class="timer count-title open_delayed_tickets"> 12</h3></a>
                                                                  </div>
                                                                </div>
                                                              </div>
                                                        </div>
                                                    </div>
                                                      <div class="row align-items-center mt-4 projectImgs">
                                                        <div class="col-md-12">
                                                            <div class="snapshots_heading" style="position: relative;margin-top: 0;margin-bottom: 10px;">
                                                                <h5 style="top: 0;">Project Images</h5>
                                                            </div>
                                                        </div>
                                                         <?php $j=1; foreach($project['images'] as $key=> $image){ if($j>6){break;} ?>
                                                       
                                                            <div class="col-md-4 <?=($j>3) ? 'mt-3' : ''?>">
                                                               <div class="projectGallery" style="border: 1px solid #b9b4b4;">
                                                                  <img src="<?=base_url(ACTIVITY_IMAGE.'/'.$image->image)?>" class="img-fluid">
                                                               </div>
                                                            </div>
                                                            <?php $j=$j+1; } ?>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <!-- </div> -->
                                                   <?php $i=$i+1; } ?>

                                                   
                                                </div>
                                             </div>
                                          </div>
                                       <?php }else{?>
                                          <div class="col-md-9">
                                             <div class="card">
                                                <div class="card-body sideStickySummary">
                                                   <div class="row" style="margin-left: 0px; margin-right:0px;border-bottom: 1px dashed #ccc;margin-bottom: 12px; ">
                                                      <div class="col-md-6">
                                                       <!-- <h1 class="sideViewHeading"><img src="<?=base_url('assets/public/images/preview.png') ?>"> Preview</h1> -->
                                                     </div>
                                                      <div class="col-md-6">
                                                       <a class="btn btn-success report_download_btn" style="text-align: right; font-size: 12px;  padding-bottom: 7px; margin-bottom: 12px; font-weight: 600; letter-spacing: .77px;right: 34px;display: inline-block;float: right;" href="<?=base_url('reporting/export/'.encrypt($project_id))?>"><i class="fa fa-file-pdf"></i>&nbsp;Download Report</a>
                                                     </div>
                                                    </div>
                                                   
                                                   <?php $i=1; foreach($physicalProgress as $key=> $project){ ?>
                                                      <div class="bg-gray mb-3">
                                                         <h5><?=$project['name']?> Project Progress</h5>
                                                      </div>
                                                      <div class="row" style="margin-left: 0px; margin-right:0px;padding-top: 5px ">
                                                         <div class="col-md-3 col-sm-6">
                                                            <div class="card bg-success text-light mb-0 boxshadow" style="background: #8B6191!important;">
                                                               <div class="card-body  p-1  text-center">
                                                                  <a style="color: white;" href="javascript:void(0)">
                                                                     <p class="mb-0">Actual Progress</p>
                                                                     <h3 class="mb-0 text-light"><span> <?=number_format((float)$project['weightageProgress'], 2, '.', '')?>% </span> </h3>
                                                                  </a>
                                                               </div>
                                                            </div>
                                                         </div>
                                                         <div class="col-md-3 col-sm-6">
                                                            <div class="card bg-primary text-light mb-0 boxshadow" style="background: #8B6191!important;">
                                                               <div class="card-body  p-1  text-center">
                                                                  <a style="color: white;" href="javascript:void(0)">
                                                                     <p class="mb-0">Required Progress </p>
                                                                     <h3 class="mb-0 text-light"><span> <?=number_format((float)$project['requiredPercentage'], 2, '.', '')?>% </span> </h3>
                                                                  </a>
                                                               </div>
                                                            </div>
                                                         </div>
                                                         <div class="col-md-3 col-sm-6">
                                                            <div class="card bg-danger text-light mb-0 boxshadow" style="background: #8B6191!important;">
                                                               <div class="card-body  p-1  text-center">
                                                                  <a style="color: white" href="javascript:void(0)">
                                                                     <p class="mb-0">Difference </p>
                                                                     <h3 class="mb-0 text-light" style="color: <?=(number_format((float)$project['diffrenceInProgress'], 2, '.', '')>0) ? '#a90707' : '' ?> !important"><span> <?=number_format((float)$project['diffrenceInProgress'], 2, '.', '')?>%</span> </h3>
                                                                  </a>
                                                               </div>
                                                            </div>
                                                         </div>
                                                         <div class="col-md-3 col-sm-6">
                                                            <div class="card bg-dark text-light mb-0 boxshadow" style="background: #8B6191!important;">
                                                               <div class="card-body  p-1  text-center">
                                                                  <a style="color: white;" href="javascript:void(0)">
                                                                     <p class="mb-0">Expected End Date</p>
                                                                     <h3 class="mb-0 text-light"><span> <?=$project['expectedEndDateValue']?> </span> </h3>
                                                                  </a>
                                                               </div>
                                                            </div>
                                                         </div>
                                                      </div>
                                                      <?php $i=$i+1; } ?>
                           <!-- <div class="bg-gray">
                              <h5>Project Wise Progress</h5>
                           </div> -->
                           <?php $i=1; foreach($usersProject as $key=> $project){ $project = (array)$project?>
                              <!-- <div class="col-md-12"> -->
                                  <div class="card">
                                    <div class="card-body" >
                                       <div class="row align-items-center progressProject">
                                          <div class="col-md-3 main-block">
                                             <div>
                                                <span>Total Tasks<br> 
                                                   <strong style="font-size: 23px"> <?=count($project['taskStatus']['totalTaskArr'])?> </strong> </span>
                                                </div>
                                             </div>
                                             <div class="col-md-2 col-sm-6 customLeft">
                                                <div class="card completed text-light mb-0 boxshadow">
                                                   <div class="card-body  p-1  text-center">
                                                      <a style="color: white;"  href="javascript:void(0)">
                                                         <p class="mb-0">Completed</p>
                                                         <h3 class="mb-0 text-light"><span> <?=count($project['taskStatus']['completed'])?> </span> </h3>
                                                      </a>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="col-md-2 col-sm-6 customLeft">
                                                <div class="card ontime text-light mb-0 boxshadow">
                                                   <div class="card-body  p-1  text-center">
                                                      <a style="color: white;"  href="javascript:void(0)">
                                                         <p class="mb-0">Ontime </p>
                                                         <h3 class="mb-0 text-light"><span> <?=count($project['taskStatus']['ontime'])?> </span> </h3>
                                                      </a>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="col-md-2 col-sm-6 customLeft">
                                                <div class="card delayed text-light mb-0 boxshadow">
                                                   <div class="card-body  p-1  text-center">
                                                      <a style="color: white;"  href="javascript:void(0)">
                                                         <p class="mb-0">Delayed </p>
                                                         <h3 class="mb-0 text-light"><span> <?=count($project['taskStatus']['delayed']) + count($project['taskStatus']['criticalDelay'])?></span> </h3>
                                                      </a>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="col-md-2 col-sm-6 customLeft">
                                                <div class="card notstarted text-light mb-0 boxshadow">
                                                   <div class="card-body  p-1  text-center">
                                                      <a style="color: white;"  href="javascript:void(0)">
                                                         <p class="mb-0">Not Started</p>
                                                         <h3 class="mb-0 text-light"><span> <?=count($project['taskStatus']['notstart'])?> </span> </h3>
                                                      </a>
                                                   </div>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="row align-items-center progressProject mt-3">
                                             <div class="col-md-3 main-block">
                                                <div>
                                                   <span>Total Activities<br> 
                                                      <strong style="font-size: 23px"> <?=$project['activityStatus']['total_activity']?> </strong> </span>
                                                   </div>
                                                </div>
                                                <div class="col-md-2 col-sm-6 customLeft">
                                                   <div class="card completed text-light mb-0 boxshadow">
                                                      <div class="card-body  p-1  text-center">
                                                         <a style="color: white;"  href="javascript:void(0)">
                                                            <p class="mb-0">Completed</p>
                                                            <h3 class="mb-0 text-light"><span> <?=count($project['activityStatus']['completed'])?> </span> </h3>
                                                         </a>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="col-md-2 col-sm-6 customLeft">
                                                   <div class="card ontime text-light mb-0 boxshadow">
                                                      <div class="card-body  p-1  text-center">
                                                         <a style="color: white;"  href="javascript:void(0)">
                                                            <p class="mb-0">Ontime </p>
                                                            <h3 class="mb-0 text-light"><span> <?=count($project['activityStatus']['ontime'])?> </span> </h3>
                                                         </a>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="col-md-2 col-sm-6 customLeft">
                                                   <div class="card delayed text-light mb-0 boxshadow">
                                                      <div class="card-body  p-1  text-center">
                                                         <a style="color: white;"  href="javascript:void(0)">
                                                            <p class="mb-0">Delayed </p>
                                                            <h3 class="mb-0 text-light"><span> <?=count($project['activityStatus']['delayed'])?> </span> </h3>
                                                         </a>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="col-md-2 col-sm-6 customLeft">
                                                   <div class="card notstarted text-light mb-0 boxshadow">
                                                      <div class="card-body  p-1  text-center">
                                                         <a style="color: white;"  href="javascript:void(0)">
                                                            <p class="mb-0">Not Started</p>
                                                            <h3 class="mb-0 text-light"><span> <?=count($project['activityStatus']['notstart'])?> </span> </h3>
                                                         </a>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <?php if($project['criticalActivity']['total_critical']){ ?>
                                             <div class="row align-items-center progressProject mt-3">
                                                <div class="col-md-3 main-block">
                                                   <div>
                                                      <span>Total Critical Activities<br> 
                                                         <strong style="font-size: 23px"> <?=$project['criticalActivity']['total_critical']?> </strong> </span>
                                                      </div>
                                                   </div>
                                                   <div class="col-md-2 col-sm-6 customLeft">
                                                      <div class="card completed text-light mb-0 boxshadow">
                                                         <div class="card-body  p-1  text-center">
                                                            <a style="color: white;"  href="javascript:void(0)">
                                                               <p class="mb-0">Completed</p>
                                                               <h3 class="mb-0 text-light"><span> <?=count($project['criticalActivity']['completed'])?> </span> </h3>
                                                            </a>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div class="col-md-2 col-sm-6 customLeft">
                                                      <div class="card ontime text-light mb-0 boxshadow">
                                                         <div class="card-body  p-1  text-center">
                                                            <a style="color: white;"  href="javascript:void(0)">
                                                               <p class="mb-0">Ontime </p>
                                                               <h3 class="mb-0 text-light"><span> <?=count($project['criticalActivity']['ontime'])?> </span> </h3>
                                                            </a>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div class="col-md-2 col-sm-6 customLeft">
                                                      <div class="card delayed text-light mb-0 boxshadow">
                                                         <div class="card-body  p-1  text-center">
                                                            <a style="color: white;"  href="javascript:void(0)">
                                                               <p class="mb-0">Delayed </p>
                                                               <h3 class="mb-0 text-light"><span> <?=count($project['criticalActivity']['delayed'])?> </span> </h3>
                                                            </a>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div class="col-md-2 col-sm-6 customLeft">
                                                      <div class="card notstarted text-light mb-0 boxshadow">
                                                         <div class="card-body  p-1  text-center">
                                                            <a style="color: white;"  href="javascript:void(0)">
                                                               <p class="mb-0">Not Started</p>
                                                               <h3 class="mb-0 text-light"><span> <?=count($project['criticalActivity']['notstart'])?> </span> </h3>
                                                            </a>
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                
                                              <?php } ?>

                                              <div class="row suvidhaCenterHead">
                                                <!-- bhavika 23-03-21 starts-->
                                                   <div class="card mt-4" style="margin-bottom: 0;">
                                                   
                                                  
                                                      <div class="card-body highlights_info projectSnapshots">
                                                         <div class="snapshots_heading">
                                                            <h5>Suvidha Centre Highlights</h5>
                                                        </div>
                                                       <div class="row mt-2" >
                                                            <div class="col-md-4">
                                                              <div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                                                                <div class="project_icon">
                                                                  <div class="avatar-sm">
                                                                    <img src="<?=base_url('assets/public/images/dashboard/icons-01.svg') ?>" alt="">
                                                                  </div>
                                                                </div>
                                                                <div class="project_name">
                                                                  <h5 class="font-size-14 mb-1 mt-2"><a href="javascript:void(0)" class="text-dark">No. of activities started in the last 7 days  <span class="date_duration">(<?=date('M j, Y',strtotime($project['dateBack7Days']))?> - <?=date('M j, Y',strtotime($project['current_date']))?>)</span></a></h5>
                                                                  <!-- <span class="date_duration"><i class="fas fa-calendar-alt"></i> 23/03/2021 - 30/03/2021</span> -->
                                                                </div>
                                                                <div class="dataCount highlight_counts">
                                                                  <div class="text-center">
                                                                    <a href="javascript:void(0)" class="text-dark"><?=$project['movedFromDelayedToOntime']?></a>
                                                                  </div>
                                                                </div>
                                                              </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                              <div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                                                                <div class="project_icon">
                                                                  <div class="avatar-sm">
                                                                    <img src="<?=base_url('assets/public/images/dashboard/icons-05.svg') ?>" alt="">
                                                                  </div>
                                                                </div>
                                                                <div class="project_name">
                                                                  <h5 class="font-size-14 mb-1 mt-2"><a href="javascript:void(0)" class="text-dark">No. of activities that moved from on-time to delayed in the last 7 days   <span class="date_duration">(<?=date('M j, Y',strtotime($project['dateBack7Days']))?> - <?=date('M j, Y',strtotime($project['current_date']))?>)</span></a></h5>
                                                                  <!-- <span class="date_duration"><i class="fas fa-calendar-alt"></i> 23/03/2021 - 30/03/2021</span> -->
                                                                </div>
                                                                <div class="dataCount highlight_counts">
                                                                  <div class="text-center">
                                                                    <a href="javascript:void(0)" class="text-dark"><?=$project['movedFromOntimeToDelayed']?></a>
                                                                  </div>
                                                                </div>
                                                              </div>
                                                            </div>

                                                            <div class="col-md-4">
                                                              <div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                                                                <div class="project_icon">
                                                                  <div class="avatar-sm">
                                                                    <img src="<?=base_url('assets/public/images/dashboard/icons-04.svg') ?>" alt="">
                                                                  </div>
                                                                </div>
                                                                <div class="project_name" >
                                                                  <h5 class="font-size-14 mb-1 mt-2"><a href="#" class="text-dark">No. of activities that moved from delayed to on-time in the last 7 days  <span class="date_duration">(<?=date('M j, Y',strtotime($project['dateBack7Days']))?> - <?=date('M j, Y',strtotime($project['current_date']))?>)</span></a></h5>
                                                                  <!-- <span class="date_duration"><i class="fas fa-calendar-alt"></i> 23/03/2021 - 30/03/2021</span> -->
                                                                </div>
                                                                <div class="dataCount highlight_counts">
                                                                  <div class="text-center">
                                                                    <a href="javascript:void(0)" class="text-dark"><?=$project['activityStartedInLast7Days']?></a>
                                                                  </div>
                                                                </div>
                                                              </div>
                                                            </div>
                                                            <div class="col-md-4 mt-3">
                                                              <div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                                                                <div class="project_icon">
                                                                  <div class="avatar-sm">
                                                                    <img src="<?=base_url('assets/public/images/dashboard/icons-03.svg') ?>" alt="">
                                                                  </div>
                                                                </div>
                                                                <div class="project_name" >
                                                                  <h5 class="font-size-14 mb-1 mt-2"><a href="javascript:void(0)" class="text-dark">No. of activities delayed more than 7 days<span class="date_duration">(<?=date('M j, Y',strtotime($project['dateBack7Days']))?> - <?=date('M j, Y',strtotime($project['current_date']))?>)</span></a></h5>
                                                                  <!-- <span class="date_duration"><i class="fas fa-calendar-alt"></i> 23/03/2021 - 30/03/2021</span> -->
                                                                </div>
                                                                <div class="dataCount highlight_counts">
                                                                  <div class="text-center">
                                                                    <a href="javascript:void(0)" class="text-dark"><?=$project['changeRequestInLast7Days']?></a>
                                                                  </div>
                                                                </div>
                                                              </div>
                                                            </div>
                                                            <div class="col-md-4 mt-3">
                                                              <div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                                                                <div class="project_icon">
                                                                  <div class="avatar-sm">
                                                                    <img src="<?=base_url('assets/public/images/dashboard/icons-06.svg') ?>" alt="">
                                                                  </div>
                                                                </div>
                                                                <div class="project_name" >
                                                                  <h5 class="font-size-14 mb-1 mt-2"><a href="javascript:void(0)" class="text-dark">No. of task/ activity timeline update request in the last 7 days <span class="date_duration">(<?=date('M j, Y',strtotime($project['dateBack7Days']))?> - <?=date('M j, Y',strtotime($project['current_date']))?>)</span></a></h5>
                                                                  <!-- <span class="date_duration"><i class="fas fa-calendar-alt"></i> 23/03/2021 - 30/03/2021</span> -->
                                                                </div>
                                                                <div class="dataCount highlight_counts">
                                                                  <div class="text-center">
                                                                    <a href="javascript:void(0)" class="text-dark"><?=$project['changeRequestInLast7Days']?></a>
                                                                  </div>
                                                                </div>
                                                              </div>
                                                            </div>
                                                            <div class="col-md-4 mt-3">
                                                              <div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">
                                                                <div class="project_icon">
                                                                  <div class="avatar-sm">
                                                                    <img src="<?=base_url('assets/public/images/dashboard/icons-02.svg') ?>" alt="">
                                                                  </div>
                                                                </div>
                                                                <div class="project_name">
                                                                  <h5 class="font-size-14 mb-1 mt-2"><a href="javascript:void(0)" class="text-dark">Activities didn't start but were scheduled to start in last <span class="date_duration">(<?=date('M j, Y',strtotime($project['dateBack7Days']))?> - <?=date('M j, Y',strtotime($project['current_date']))?>)</span></a></h5>
                                                                </div>
                                                                <div class="dataCount highlight_counts">
                                                                  <div class="text-center">
                                                                    <a href="javascript:void(0)" class="text-dark"><?=$project['changeRequestInLast7Days']?></a>
                                                                  </div>
                                                                </div>
                                                              </div>
                                                            </div>

                                                            <div class="col-md-12 mt-3 atsTicket">
                                                              <div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;min-height: auto;">
                                                                
                                                                <div class="row project_name" style="align-items: center;justify-content: space-between;">
                                                                <div class="col-md-5">
                                                                  <h5 class="font-size-14 mb-1" style=""><a href="javascript:void(0)" class="text-dark">Total Tickets Created<span class="date_duration">(<?=date('M j, Y',strtotime($project['current_date']))?>)</span></a>
                                                                   <div class="dataCount" style="position: relative;top: 3px;">
                                                                        <div class="text-center">
                                                                          <a href="javascript:void(0)" class="text-dark" style="display: inline-block;top: -2px;margin-left: 7px;font-size: 21px;"><?=$project['totalTickets']?></a>
                                                                        </div>
                                                                      </div>
                                                                    </h5>
                                                                </div>
                                                               <!--  <div class="col-md-2">
                                                                  <div class="project_icon">
                                                                    <div class="avatar-sm">
                                                                      <img src="<?=base_url('assets/public/images/dashboard/icons-02.svg') ?>" alt="" style="top: 0 !important;">
                                                                    </div>
                                                                  </div>
                                                                </div> -->
                                                                <div class="col-md-5 text-right">
                                                                    <ul class="list-inline mb-0 activeTotalTickets">
                                                                      <li class="list-inline-item">Completed
                                                                        <div class="dataCount">
                                                                          <div class="text-center">
                                                                            <a href="javascript:void(0)" class="text-dark" style="display: inline-block;top: -2px;margin-left: 7px;font-size: 21px;"><?=$project['completedTickets']?></a>
                                                                          </div>
                                                                        </div>
                                                                      </li>
                                                                      <li class="list-inline-item">Ontime
                                                                        <div class="dataCount">
                                                                          <div class="text-center">
                                                                            <a href="javascript:void(0)" class="text-dark" style="display: inline-block;top: -2px;margin-left: 7px;font-size: 21px;"><?=$project['ontimeTickets']?></a>
                                                                          </div>
                                                                        </div>
                                                                      </li>
                                                                      <li class="list-inline-item">Delayed
                                                                        <div class="dataCount">
                                                                          <div class="text-center">
                                                                            <a href="javascript:void(0)" class="text-dark" style="display: inline-block;top: -2px;margin-left: 7px;font-size: 21px;"><?=$project['delayedTickets']?></a>
                                                                          </div>
                                                                        </div>
                                                                      </li>
                                                                    </ul>
                                                                </div>
                                                               </div>
                                                              </div>
                                                            </div>
                                                          </div>
                                                      </div>
                                                    </div>
                                                   <!-- bhavika 23-03-21 ends -->
                                              </div>

                                               <div class="financialHighlight">
                                                        <div class="snapshots_heading">
                                                           <h5>Financial Highlights</h5>
                                                        </div>
                                                        <div class="innerFinancial">
                                                            <div class="primageBorder">
                                                                <div class="card newBorderAdd">
                                                                  <div class="card-body p-2 col_fourth m-0">
                                                                    <div class="">
                                                                      <img src="<?= base_url('assets/public/images/dashboard/icons-07.svg'); ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
                                                                      <p class="mb-0  font-weight-bold"> Invoices raised </p>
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
                                                                      <p class="mb-0  font-weight-bold"> Invoice Amount </p>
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
                                                                      <p class="mb-0  font-weight-bold"> Invoice Approved  </p>
                                                                    </div>
                                                                    <a href="#"><h3 class="timer count-title open_delayed_tickets"> 12</h3></a>
                                                                  </div>
                                                                </div>
                                                              </div>
                                                              <div class="primageBorder">
                                                                <div class="card newBorderAdd">
                                                                  <div class="card-body p-2 col_fourth m-0">
                                                                    <div class="">
                                                                      <img src="<?= base_url('assets/public/images/dashboard/icons-10.svg'); ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
                                                                      <p class="mb-0  font-weight-bold"> Cost Allocated </p>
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
                                                                      <p class="mb-0  font-weight-bold"> Expenditure Incurred  </p>
                                                                    </div>
                                                                    <a href="#"><h3 class="timer count-title open_delayed_tickets"> 12</h3></a>
                                                                  </div>
                                                                </div>
                                                              </div>
                                                        </div>
                                                    </div>
                                              
                                                <div class="row align-items-center mt-4 projectImgs">
                                                  <div class="col-md-12">
                                                  <div class="snapshots_heading" style="position: relative;margin-top: 0;margin-bottom: 10px;">
                                                      
                                                      <h5 style="top: 0;">Suvidha Centre Images</h5>
                                                    </div>
                                                  </div>
                                                   <?php $j=1; foreach($project['images'] as $key=> $image){ if($j>6){break;} ?>
                                                   
                                                      <div class="col-md-4 <?=($j>3) ? 'mt-3' : ''?>">
                                                         <div class="projectGallery" style="border: 1px solid #b9b4b4;">
                                                            <img src="<?=base_url(ACTIVITY_IMAGE.'/'.$image->image)?>" class="img-fluid">
                                                         </div>
                                                      </div>
                                                      <?php $j=$j+1; } ?>
                                                   </div>
                                                </div>
                                             </div>
                                             <!-- </div> -->
                                             <?php $i=$i+1; } ?>

                                            
                                          </div>
                                       </div>
                                    </div>
                                 <?php } ?>
                              </div>
                              <!-- end row -->
                           </div>
                           <!-- container-fluid -->
                        </div>
                        <!-- End Page-content -->
                        <?php $this->load->view('common/dashfooter');?>
                        <?php $this->load->view('common/dashfoot');?>
                     </div>
                     <!-- end main content-->
                  </div>
               </div>
            </body>
            </html>