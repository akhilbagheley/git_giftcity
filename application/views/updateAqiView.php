<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />

    <title>Additional Project Details</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <?php $this->load->view('common/dashhead');?>
      <link rel="stylesheet" href="http://demopwc.in/centralvista/dev-prod/assets/public/css/jquery.fancybox.min.css"/>
      <?php

      $ReadonlyStyle='style="background-color:#efeeee!important"';

      $ReadonlyStyle2='style="background-color:#efeeee!important;text-align:center;"';
      ?>

      <style>
        .aqiImage img{
              width: 100%;
    height: 65px;
    object-fit: contain;
    border: 1px dashed #ccc;
        }

        #supportrequired{height: 36px;}

.bg-primary-200{
box-shadow: 0 0 5px 0 #ddd4d4;
background: #f9f9f9;

}
.custom-file-input:disabled~.custom-file-label, .custom-file-input[disabled]~.custom-file-label {
    background-color: #efeeee;
}
.col_intenal_label{
  position: absolute;
    background: #eff2f7;
    height: 33px;
    width: 100px;
    text-align: center;
    padding-top: 7px;
    margin-top: 1px;
    margin-left: 1px;
    border-right: 1px solid #ccc;
}

.fancybox-caption__body {
    margin: 0 auto;
    text-align: left;
}

        
      </style>

    <body >

        <div id="layout-wrapper">
          
                  <?php $this->load->view('common/dashheader');?>

           
            <div class="main-content">

                <div class="page-content">
                    <div class="container-fluid">

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">

                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <ul class="list-inline project_name_drop">
                                    <li class="list-inline-item"><h4 class="mb-0 font-size-18">Additional Project Details</h4></li>
                                    
                                </ul>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                                            <li class="breadcrumb-item active">Additional Project Details</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->
                        <!-- Start Page-content -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">

                                 <h5 style="float: left;width: 30%;"> Week Wise Progress</h5>
                                 <ul class="list-inline addTask_project_drop" style="width: 70%;float: left;text-align: right;margin-bottom: 0 !important;position: relative;top: -8px;border-bottom: 0;">
                                    <li class="list-inline-item"><h4 class="card-title mb-2">Project Name:</h4></li>
                                    <li class="list-inline-item">
                                        <div class="form-group bmd-form-group">
                                          <select class="form-control"  name="project_id" id="project_id" required="">
                                             <?php foreach ($projectList as $key => $project) { ?>
                                             <option value="<?=$project->project_id;?>"><?=$project->project_title;?></option>
                                            <?php }?>
                                          </select>
                                            </div>
                                        </li>
                                    </ul>
                          <div class="row">
                              <div class="col-md-12">
                              </div>
                          </div>
                          <div id="aqidata">
                  <div class="card bg-primary-200 mt-3 tab-card"  >
                          <div class="card-header tab-card-header">
                            <ul class="nav nav-tabs card-header-tabs" id="myTab" role="tablist">
                              <?php $week1=explode('###', $tab1);?>
                              <li class="nav-item">
                                  <a class="nav-link" id="one-tab" data-toggle="tab" href="#<?php echo $week1[0]; ?>" role="tab" aria-controls="One" aria-selected="true"><?php echo $week1[1].' - '.$week1[2]; ?></a>
                              </li>
                              <?php $week2=explode('###', $tab2);?>
                              <li class="nav-item">
                                  <a class="nav-link" id="one-tab" data-toggle="tab" href="#<?php echo $week2[0]; ?>" role="tab" aria-controls="One" aria-selected="true"><?php echo $week2[1].' - '.$week2[2]; ?></a>
                              </li>
                              <?php $week3=explode('###', $tab3);?>
                              <li class="nav-item">
                                  <a class="nav-link" id="one-tab" data-toggle="tab" href="#<?php echo $week3[0]; ?>" role="tab" aria-controls="One" aria-selected="true"><?php echo $week3[1].' - '.$week3[2]; ?></a>
                              </li>
                              <?php $week4=explode('###', $tab4);?>
                              <li class="nav-item">
                                  <a class="nav-link active" id="one-tab" data-toggle="tab" href="#<?php echo $week4[0]; ?>" role="tab" aria-controls="One" aria-selected="true"><?php echo $week4[1].' - '.$week4[2]; ?></a>
                              </li>
                            </ul>
                          </div>
                        <div class="tab-content" id="myTabContent">
                                                    
                          <div class="tab-pane fade  p-3 " id="wk1" role="tabpanel" aria-labelledby="one-tab">
                            <!-- row1 -->
                            <div class="row">

                 <div class="col-md-6 mb-3">
                   <div class="row">
                        <label class="col-form-label col-lg-12 pr-0">Air Quality Index (AQI) of Project Site at 6 PM  </label>
                        <div class="col-md-12">
                            <input class="form-control" onkeypress="return onlynumericdot(event);" type="text" name="wk1_no" id="wk1_no" placeholder=" " readonly <?php echo $ReadonlyStyle;?> onkeyup="leftTrim(this)"  value="<?php echo $Aqi_Record_tab1 ? $Aqi_Record_tab1->wk0_no:'';?>" >


                        </div>
                   </div>
                </div>  

                <div class="col-md-6 mb-3">
                   <div class="row">
                        <label class="col-form-label col-lg-12">Upload Relevant Image for AQI</label>
                       
                        <div class="col-md-12">
                          
                          <div class=" input-group">
                            <input type="file" class="custom-file-input" disabled name="wk1_img" id="wk1_img" accept=".jpg,.jpeg,.png,.JPG,.JPEG,.PNG" placeholder=".jpg, .png">
                            <label class="custom-file-label" for="user_image" style=""> Choose File (Only .jpg, .png )
                              
                            </label>

                           <?php if($Aqi_Record_tab1 && $Aqi_Record_tab1->wk0_img!=''){?>
                            <a href="<?=base_url('uploads/aqi_images/'.$Aqi_Record_tab1->wk0_img)?>" data-fancybox="images3" data-content="Infrastructure Setup" class="fancybox"  data-caption="Title: Air Quality Index <br> Uploaded on: <?=date('M j,Y', strtotime($Aqi_Record_tab1->updated_on))?>" style="">
                                  <img src="<?=base_url('uploads/aqi_images/'.$Aqi_Record_tab1->wk0_img)?>" width="" alt="" style="width: 5%;position: absolute;z-index: 9;right: 78px;top: 6px;height: 24px;object-fit: cover;">
                                </a>
                              <?php }?>

                            <span>
                              
                            </span><br>
                                                                    
                            </div>

                    

                            
                        </div>
                     
                   </div>
                </div> 

            </div>
            <!-- row1 -->                   
            <div class="row">

              <div class="col-md-6">
                 <div class="row">
                        <label class="col-form-label col-lg-12">Manpower Details</label>
                   </div>
                   <div class="row">


                    <div class="col-md-6 mb-2">
                      <label class="col_intenal_label">Onsite</label>
                      <input type="text" readonly <?php echo $ReadonlyStyle2;?>  class="form-control" name="wk1_onsite" id="wk1_onsite" style="padding-left: 110px;" value="<?php echo $Aqi_Record_tab1 ? $Aqi_Record_tab1->onsite:'';?>">
                    </div>
                    <div class="col-md-6 mb-2">
                      <label class="col_intenal_label">Offsite</label>
                      <input type="text" readonly <?php echo $ReadonlyStyle2;?>  class="form-control" name="wk1_offsite" id="wk1_offsite" value="<?php echo $Aqi_Record_tab1 ? $Aqi_Record_tab1->offsite:'';?>" style="padding-left: 110px;">
                    </div>

                    <div class="col-md-6 mb-2">
                      <label class="col_intenal_label">Skilled</label>
                      <input type="text" readonly <?php echo $ReadonlyStyle2;?>  class="form-control" name="wk1_skilled" id="wk1_skilled" style="padding-left: 110px;" value="<?php echo $Aqi_Record_tab1 ? $Aqi_Record_tab1->skilled:'';?>">
                    </div>
                    <div class="col-md-6 mb-2">
                      <label class="col_intenal_label">Unskilled</label>
                      <input type="text" readonly <?php echo $ReadonlyStyle2;?>  class="form-control" name="wk1_unskilled" id="wk1_unskilled" value="<?php echo $Aqi_Record_tab1 ? $Aqi_Record_tab1->unskilled:'';?>" style="padding-left: 110px;">
                    </div>

                    <div class="col-md-6">
                      <label class="col_intenal_label">Technical Staff</label>
                      <input type="text" readonly <?php echo $ReadonlyStyle2;?>  class="form-control" name="wk1_permanent" id="wk1_permanent" style="padding-left: 110px;" value="<?php echo $Aqi_Record_tab1 ? $Aqi_Record_tab1->permanent:'';?>">
                    </div>

                    <!-- <div class="col-md-6">
                      <label class="col_intenal_label">Contractual</label>
                      <input type="text" readonly <?php //echo $ReadonlyStyle;?>  class="form-control" name="wk1_contractual" id="wk1_contractual" value="<?php //echo $Aqi_Record_tab1 ? $Aqi_Record_tab1->contractual:'';?>" style="padding-left: 110px;">
                    </div> -->

                    <!-- <div class="col-md-12">
                      <label class="col-form-label">Financial Progress in Cr. <sup>#</sup></label>
                      <input type="text" readonly <?php //echo $ReadonlyStyle;?>  name="wk1_financial_progress" id="wk1_financial_progress" value="<?php //echo $Aqi_Record_tab1 ? $Aqi_Record_tab1->financial_progress:'';?>" class="form-control">
                      <span style="font-size: 10px;"><sup>#</sup>Amount of work completed in financial terms</span>
                    </div> -->
                   </div>
              </div>

                <div class="col-md-6 mb-3">
                   <div class="row">
                        <label class="col-form-label col-lg-12">Notable project done in this week</label>
                        <div class="col-md-12">
                            <textarea class="form-control" readonly <?php echo $ReadonlyStyle;?> name="wk1_highlight" rows="6" id="wk1_highlight"><?php echo $Aqi_Record_tab1 ? $Aqi_Record_tab1->wk0_highlight:'';?></textarea>
                        </div>
                   </div>
                </div>                                            
            </div>     
                     
          </div>

          <div class="tab-pane fade  p-3" id="wk2" role="tabpanel" aria-labelledby="one-tab">
                            <!-- row1 -->
                            <div class="row">

                 <div class="col-md-6 mb-3">
                   <div class="row">
                        <label class="col-form-label col-lg-12 pr-0">Air Quality Index (AQI) of Project Site at 6 PM  </label>
                        <div class="col-md-12">
                            <input class="form-control" readonly <?php echo $ReadonlyStyle;?> onkeypress="return onlynumericdot(event);" type="text" name="wk2_no" id="wk2_no" placeholder=" " onkeyup="leftTrim(this)"  value="<?php echo $Aqi_Record_tab2 ? $Aqi_Record_tab2->wk0_no:'';?>" >
                        </div>
                   </div>
                </div>  

                <div class="col-md-6 mb-3">
                   <div class="row">
                        <label class="col-form-label col-lg-12">Upload Relevant Image for AQI</label>
                        <div class="col-md-12">

                         
                          <div class=" input-group">
                            <input type="file" class="custom-file-input" disabled name="wk2_img" id="wk2_img" accept=".jpg,.jpeg,.png,.JPG,.JPEG,.PNG" placeholder=".jpg, .png">
                            <label class="custom-file-label" for="user_image" style=""> Choose File (Only .jpg, .png )
                              
                            </label>
                            <?php if($Aqi_Record_tab2 && $Aqi_Record_tab2->wk0_img!=''){?>
                            <a href="<?=base_url('uploads/aqi_images/'.$Aqi_Record_tab2->wk0_img)?>" data-fancybox="images3" data-content="Infrastructure Setup" class="fancybox"  data-caption="Title: Air Quality Index <br> Uploaded on: <?=date('M j,Y', strtotime($Aqi_Record_tab2->updated_on))?>" style="">
                                  <img src="<?=base_url('uploads/aqi_images/'.$Aqi_Record_tab2->wk0_img)?>" width="" alt="" style="width: 5%;position: absolute;z-index: 9;right: 78px;top: 6px;height: 24px;object-fit: cover;">
                                </a>
                              <?php }?> 
                            <span></span><br>
                                                                    
                            </div>

                      
                           
                        </div>
                   </div>
                </div> 

            </div>
            <!-- row1 -->                   
            <div class="row">

              <div class="col-md-6">
                 <div class="row">
                        <label class="col-form-label col-lg-12">Manpower Details</label>
                   </div>
                    <div class="row">


                    <div class="col-md-6 mb-2">
                      <label class="col_intenal_label">Onsite</label>
                      <input type="text" readonly <?php echo $ReadonlyStyle2;?>  class="form-control" name="wk2_onsite" id="wk2_onsite" style="padding-left: 110px;" value="<?php echo $Aqi_Record_tab2 ? $Aqi_Record_tab2->onsite:'';?>">
                    </div>
                    <div class="col-md-6 mb-2">
                      <label class="col_intenal_label">Offsite</label>
                      <input type="text" readonly <?php echo $ReadonlyStyle2;?>  class="form-control" name="wk2_offsite" id="wk2_offsite" value="<?php echo $Aqi_Record_tab2 ? $Aqi_Record_tab2->offsite:'';?>" style="padding-left: 110px;">
                    </div>

                    <div class="col-md-6 mb-2">
                      <label class="col_intenal_label">Skilled</label>
                      <input type="text" readonly <?php echo $ReadonlyStyle2;?>  class="form-control" name="wk2_skilled" id="wk2_skilled" style="padding-left: 110px;" value="<?php echo $Aqi_Record_tab2 ? $Aqi_Record_tab2->skilled:'';?>">
                    </div>
                    <div class="col-md-6 mb-2">
                      <label class="col_intenal_label">Unskilled</label>
                      <input type="text" readonly <?php echo $ReadonlyStyle2;?>  class="form-control" name="wk2_unskilled" id="wk2_unskilled" value="<?php echo $Aqi_Record_tab2 ? $Aqi_Record_tab2->unskilled:'';?>" style="padding-left: 110px;">
                    </div>

                    <div class="col-md-6">
                      <label class="col_intenal_label">Technical Staff</label>
                      <input type="text" readonly <?php echo $ReadonlyStyle2;?>  class="form-control" name="wk2_permanent" id="wk2_permanent" style="padding-left: 110px;" value="<?php echo $Aqi_Record_tab2 ? $Aqi_Record_tab2->permanent:'';?>">
                    </div>
                    <!-- <div class="col-md-6">
                      <label class="col_intenal_label">Contractual</label>
                      <input type="text" readonly <?php //echo $ReadonlyStyle;?>  class="form-control" name="wk2_contractual" id="wk2_contractual" value="<?php// echo $Aqi_Record_tab2 ? $Aqi_Record_tab2->contractual:'';?>" style="padding-left: 110px;">
                    </div> -->

                    <!-- <div class="col-md-12">
                      <label class="col-form-label">Financial Progress in Cr. <sup>#</sup></label>
                      <input type="text" readonly <?php //echo $ReadonlyStyle;?>  name="wk2_financial_progress" id="wk2_financial_progress" value="<?php //echo $Aqi_Record_tab2 ? $Aqi_Record_tab2->financial_progress:'';?>" class="form-control">
                      <span style="font-size: 10px;"><sup>#</sup>Amount of work completed in financial terms</span>
                    </div> -->
                   </div>
              </div>

                <div class="col-md-6 mb-3">
                   <div class="row">
                        <label class="col-form-label col-lg-12">Notable project done in this week</label>
                        <div class="col-md-12">
                            <textarea class="form-control" readonly <?php echo $ReadonlyStyle;?> name="wk2_highlight" rows="6" id="wk2_highlight"><?php echo $Aqi_Record_tab2 ? $Aqi_Record_tab2->wk0_highlight:'';?></textarea>
                        </div>
                   </div>
                </div>                                            
            </div>      
          </div>

          <div class="tab-pane fade  p-3 " id="wk3" role="tabpanel" aria-labelledby="one-tab">
                            <!-- row1 -->
                            <div class="row">
                 <div class="col-md-6 mb-3">
                   <div class="row">
                        <label class="col-form-label col-lg-12 pr-0">Air Quality Index (AQI) of Project Site at 6 PM  </label>
                        <div class="col-md-12">
                            <input class="form-control" readonly <?php echo $ReadonlyStyle;?> onkeypress="return onlynumericdot(event);" type="text" name="wk3_no" id="wk3_no" placeholder=" " onkeyup="leftTrim(this)"  value="<?php echo $Aqi_Record_tab3 ? $Aqi_Record_tab3->wk0_no:'';?>" >
                        </div>
                   </div>
                </div>  

                <div class="col-md-6 mb-3">
                   <div class="row">
                        <label class="col-form-label col-lg-12">Upload Relevant Image for AQI</label>
                        <div class="col-md-12">
                        
                          <div class=" input-group">
                            <input type="file" class="custom-file-input" disabled name="wk3_img" id="wk3_img" accept=".jpg,.jpeg,.png,.JPG,.JPEG,.PNG" placeholder=".jpg, .png">
                            <label class="custom-file-label" for="user_image" style=""> Choose File (Only .jpg, .png )
                              
                            </label>

                            <?php if($Aqi_Record_tab3 && $Aqi_Record_tab3->wk0_img!=''){?>
                            <a href="<?=base_url('uploads/aqi_images/'.$Aqi_Record_tab3->wk0_img)?>" data-fancybox="images3" data-content="Infrastructure Setup" class="fancybox"  data-caption="Title: Air Quality Index <br> Uploaded on: <?=date('M j,Y', strtotime($Aqi_Record_tab3->updated_on))?>" style="">
                                  <img src="<?=base_url('uploads/aqi_images/'.$Aqi_Record_tab3->wk0_img)?>" width="" alt="" style="width: 5%;position: absolute;z-index: 9;right: 78px;top: 6px;height: 24px;object-fit: cover;">
                                </a>
                              <?php }?> 

                            <span></span><br>                            
                            </div>
                        </div>
                   </div>
                </div> 

            </div>
            <!-- row1 -->                   
            <div class="row">
              <div class="col-md-6">
                 <div class="row">
                        <label class="col-form-label col-lg-12">Manpower Details</label>
                   </div>
                   <div class="row">


                    <div class="col-md-6 mb-2">
                      <label class="col_intenal_label">Onsite</label>
                      <input type="text" readonly <?php echo $ReadonlyStyle2;?>  class="form-control" name="wk3_onsite" id="wk3_onsite" style="padding-left: 110px;" value="<?php echo $Aqi_Record_tab3 ? $Aqi_Record_tab3->onsite:'';?>">
                    </div>
                    <div class="col-md-6 mb-2">
                      <label class="col_intenal_label">Offsite</label>
                      <input type="text" readonly <?php echo $ReadonlyStyle2;?>  class="form-control" name="wk3_offsite" id="wk3_offsite" value="<?php echo $Aqi_Record_tab3 ? $Aqi_Record_tab3->offsite:'';?>" style="padding-left: 110px;">
                    </div>

                    <div class="col-md-6 mb-2">
                      <label class="col_intenal_label">Skilled</label>
                      <input type="text" readonly <?php echo $ReadonlyStyle2;?>  class="form-control" name="wk3_skilled" id="wk3_skilled" style="padding-left: 110px;" value="<?php echo $Aqi_Record_tab3 ? $Aqi_Record_tab3->skilled:'';?>">
                    </div>
                    <div class="col-md-6 mb-2">
                      <label class="col_intenal_label">Unskilled</label>
                      <input type="text" readonly <?php echo $ReadonlyStyle2;?>  class="form-control" name="wk3_unskilled" id="wk3_unskilled" value="<?php echo $Aqi_Record_tab3 ? $Aqi_Record_tab3->unskilled:'';?>" style="padding-left: 110px;">
                    </div>

                    <div class="col-md-6">
                      <label class="col_intenal_label">Technical Staff</label>
                      <input type="text" readonly <?php echo $ReadonlyStyle2;?>  class="form-control" name="wk3_permanent" id="wk3_permanent" style="padding-left: 110px;" value="<?php echo $Aqi_Record_tab3 ? $Aqi_Record_tab3->permanent:'';?>">
                    </div>
                    <!-- <div class="col-md-6">
                      <label class="col_intenal_label">Contractual</label>
                      <input type="text" readonly <?php // echo $ReadonlyStyle;?>  class="form-control" name="wk3_contractual" id="wk3_contractual" value="<?php //echo $Aqi_Record_tab3 ? $Aqi_Record_tab3->contractual:'';?>" style="padding-left: 110px;">
                    </div> -->

                    


                    <!-- <div class="col-md-12">
                      <label class="col-form-label">Financial Progress in Cr. <sup>#</sup></label>
                      <input  readonly <?php // echo $ReadonlyStyle;?>  type="text" name="wk3_financial_progress" id="wk3_financial_progress" value="<?php //echo $Aqi_Record_tab3 ? $Aqi_Record_tab3->financial_progress:'';?>" class="form-control">
                      <span style="font-size: 10px;"><sup>#</sup>Amount of work completed in financial terms</span>
                    </div> -->
                   </div>
              </div>

                <div class="col-md-6 mb-3">
                   <div class="row">
                        <label class="col-form-label col-lg-12">Notable project done in this week</label>
                        <div class="col-md-12">
                            <textarea class="form-control" readonly <?php echo $ReadonlyStyle;?>  name="wk3_highlight" rows="6" id="wk3_highlight"><?php echo $Aqi_Record_tab3 ? $Aqi_Record_tab3->wk0_highlight:'';?></textarea>
                        </div>
                   </div>
                </div>                                            
            </div>   
           
                                          
          </div>
          
          

          <div class="tab-pane fade  p-3 show active" id="wk4" role="tabpanel" aria-labelledby="one-tab">
                            <!-- row1 -->
                            <div class="row">

                 <div class="col-md-6 mb-3">
                   <div class="row">
                        <label class="col-form-label col-lg-12 pr-0">Air Quality Index (AQI) of Project Site at 6 PM  </label>
                        <div class="col-md-12">
                            <input class="form-control" type="text" name="wk4_no" id="wk4_no"  onkeyup="leftTrim(this)" onkeypress="return onlynumericdot(event);" value="<?php echo $Aqi_Record_tab4 ? $Aqi_Record_tab4->wk0_no:'';?>" >

                             <input class="form-control" onkeypress="return onlynumericdot(event);" type="hidden" name="start_day" id="start_day"  onkeyup="leftTrim(this)"  value="<?php echo $week4[1];?>" >

                            <input class="form-control" onkeypress="return onlynumericdot(event);" type="hidden" name="end_day" id="end_day"  onkeyup="leftTrim(this)"  value="<?php echo $week4[2];?>" >

                            <input class="form-control" onkeypress="return onlynumericdot(event);" type="hidden" name="project_id" id="project_id"  onkeyup="leftTrim(this)"  value="<?php echo $project_id;?>" >

                            <input class="form-control" onkeypress="return onlynumericdot(event);" type="hidden" name="aqi_id" id="aqi_id"  onkeyup="leftTrim(this)"  value="<?php echo $aqi_id;?>" >
                        </div>
                   </div>
                </div>  

                <div class="col-md-6 mb-3">
                   <div class="row">
                        <label class="col-form-label col-lg-12">Upload Relevant Image for AQI</label>
                        <div class="col-md-12">
                            <div class=" input-group">
                            <input type="file" class="custom-file-input"  name="wk4_img" id="wk4_img" accept=".jpg,.jpeg,.png,.JPG,.JPEG,.PNG" placeholder=".jpg, .png">
                            <label class="custom-file-label" for="user_image" style=""> Choose File (Only .jpg, .png )
                              
                            </label>
                            <?php if($Aqi_Record_tab4 && $Aqi_Record_tab4->wk0_img!=''){?>
                            <a href="<?=base_url('uploads/aqi_images/'.$Aqi_Record_tab4->wk0_img)?>" data-fancybox="images3" data-content="Infrastructure Setup" class="fancybox"  data-caption="Title: Air Quality Index <br> Uploaded on: <?=date('M j,Y', strtotime($Aqi_Record_tab4->updated_on))?>" style="">
                                  <img src="<?=base_url('uploads/aqi_images/'.$Aqi_Record_tab4->wk0_img)?>" width="" alt="" style="width: 5%;position: absolute;z-index: 9;right: 78px;top: 6px;height: 24px;object-fit: cover;">
                                </a>
                              <?php }?>
                            <span></span><br>
                                                                    
                            </div>
                        </div>
                   </div>
                </div> 
            </div>
            <!-- row1 -->                   
            <div class="row">
              <div class="col-md-6">
                 <div class="row">
                        <label class="col-form-label col-lg-12">Manpower Details</label>
                   </div>
                    <div class="row">
                    <div class="col-md-6 mb-2">
                      <label class="col_intenal_label">Onsite</label>
                      <input type="text" class="form-control" onkeypress="return onlynumericdot(event);" name="wk4_onsite" id="wk4_onsite" style="padding-left: 110px;" value="<?php echo $Aqi_Record_tab4 ? $Aqi_Record_tab4->onsite:'';?>">
                    </div>
                    <div class="col-md-6 mb-2">
                      <label class="col_intenal_label">Offsite</label>
                      <input type="text" class="form-control" onkeypress="return onlynumericdot(event);" name="wk4_offsite" id="wk4_offsite" value="<?php echo $Aqi_Record_tab4 ? $Aqi_Record_tab4->offsite:'';?>" style="padding-left: 110px;">
                    </div>
                    <div class="col-md-6 mb-2">
                      <label class="col_intenal_label">Skilled</label>
                      <input type="text" class="form-control" onkeypress="return onlynumericdot(event);" name="wk4_skilled" id="wk4_skilled" style="padding-left: 110px;" value="<?php echo $Aqi_Record_tab4 ? $Aqi_Record_tab4->skilled:'';?>">
                    </div>
                    <div class="col-md-6 mb-2">
                      <label class="col_intenal_label">Unskilled</label>
                      <input type="text" class="form-control" onkeypress="return onlynumericdot(event);" name="wk4_unskilled" id="wk4_unskilled" value="<?php echo $Aqi_Record_tab4 ? $Aqi_Record_tab4->unskilled:'';?>" style="padding-left: 110px;">
                    </div>
                    <!-- new fields -->
                    <div class="col-md-6">
                      <label class="col_intenal_label">Technical Staff</label>
                      <input type="text" class="form-control" onkeypress="return onlynumericdot(event);" name="wk4_permanent" id="wk4_permanent" style="padding-left: 110px;" value="<?php echo $Aqi_Record_tab4 ? $Aqi_Record_tab4->permanent:'';?>">
                    </div>
                   <!--  <div class="col-md-6">
                      <label class="col_intenal_label">Contractual</label>
                      <input type="text" class="form-control" onkeypress="return onlynumericdot(event);" name="wk4_contractual" id="wk4_contractual" value="<?php //echo $Aqi_Record_tab4 ? $Aqi_Record_tab4->contractual:'';?>" style="padding-left: 110px;">
                    </div> -->
                    
                    <!-- NEW FIELDS ENDS -->
                    <!-- <div class="col-md-12">
                      <label class="col-form-label">Financial Progress in Cr. <sup>#</sup></label>
                      <input type="text" onkeypress="return onlynumericdot(event);" name="wk4_financial_progress" id="wk4_financial_progress" value="<?php //echo $Aqi_Record_tab4 ? $Aqi_Record_tab4->financial_progress:'';?>" class="form-control">
                      <span style="font-size: 10px;"><sup>#</sup>Amount of work completed in financial terms</span>
                    </div> -->
                   </div>
              </div>

                <div class="col-md-6 mb-3">
                   <div class="row">
                        <label class="col-form-label col-lg-12">Notable project done in this week</label>
                        <div class="col-md-12">
                            <textarea class="form-control"  name="wk4_highlight" rows="6" id="wk4_highlight"><?php echo $Aqi_Record_tab4 ? $Aqi_Record_tab4->wk0_highlight:'';?></textarea>
                        </div>
                   </div>
                </div>                                            
            </div> 
             </div>
           </div>
        </div>
             <!-- <h5> Projects Highlights</h5> -->
             <h5> Material Consumption Details</h5>
             <div class="card">
              <div class="card-body" style="padding: 12px 0px;">
            <div class="row">

              <div class="col-md-6">
                <label class="col-form-label">Fly ash used(in Cubic Meter)</label>
                     <input type="text" onkeypress="return onlynumeric(event);" name="wk4_menpower" value="<?=$projectsHighlights->menpower ?$projectsHighlights->menpower:''?>" id="wk4_menpower" class="form-control">
              </div>

              <div class="col-md-6">
                <label class="col-form-label">Amount of Steel Used (in MT)</label>
                     <input type="text" onkeypress="return onlynumeric(event);"  name="wk4_steel_used" value="<?=$projectsHighlights ?$projectsHighlights->steel_used:''?>" id="wk4_steel_used" class="form-control">
              </div>

              <div class="col-md-6">
                <label class="col-form-label">Amount of Cement Used (in MT)</label>
                     <input type="text" onkeypress="return onlynumeric(event);"  name="wk4_cement_used" value="<?=$projectsHighlights ?$projectsHighlights->cement_used:''?>" id="wk4_cement_used" class="form-control">
              </div>

              <div class="col-md-6">
                <label class="col-form-label">C&D Waste (in MT)</label>
                    <input type="text" onkeypress="return onlynumeric(event);"  name="wk4_cnd_waste"  value="<?=$projectsHighlights ?$projectsHighlights->cnd_waste:''?>" id="wk4_cnd_waste" class="form-control">
              </div>

            	<!-- <div class="col-md-6">
                 <div class="row">
                 	<div class="col-md-12 mb-2">
                 		<div class="row">
                      <label class="col-form-label col-md-6">Fly ash used(in Cubic Meter)</label>
                      <div class="col-md-6">
                           <input type="text" onkeypress="return onlynumeric(event);" name="wk4_menpower" value="<?=$projectsHighlights ?$projectsHighlights->menpower:''?>" id="wk4_menpower" class="form-control">
                       </div>
                       </div>
                   </div>
                       <div class="col-md-12 mb-2">
                       	<div class="row">
                      <label class="col-form-label col-md-6">Amount of Steel Used (in MT)</label>
                      <div class="col-md-6">
                           <input type="text" onkeypress="return onlynumeric(event);"  name="wk4_steel_used" value="<?=$projectsHighlights ?$projectsHighlights->steel_used:''?>" id="wk4_steel_used" class="form-control">
                       </div>
                       </div>
                       </div>
                       <div class="col-md-12 mb-2">
                       	<div class="row">
                      <label class="col-form-label col-md-6">Amount of Cement Used (in MT)</label>
                      <div class="col-md-6">
                      <input type="text" onkeypress="return onlynumeric(event);"  name="wk4_cement_used" value="<?=$projectsHighlights ?$projectsHighlights->cement_used:''?>" id="wk4_cement_used" class="form-control">
                  </div>
                  </div>
                       </div>

                       <div class="col-md-12 mb-2">
                        <div class="row">
                           <label class="col-form-label col-md-6">C&D Waste (in MT)</label>
                             <div class="col-md-6">
                                 <input type="text" onkeypress="return onlynumeric(event);"  name="wk4_cnd_waste"  value="<?=$projectsHighlights ?$projectsHighlights->cnd_waste:''?>" id="wk4_cnd_waste" class="form-control">
                             </div>
                          </div>
                       </div>

                       <div class="col-md-12 mb-2">
                        <div class="row">
                           <label class="col-form-label col-md-6">Employment generated till date (in man-days)</label>
                             <div class="col-md-6">
                                 <input type="text" onkeypress="return onlynumeric(event);"  name="wk4_employment_generated" value="<?=$projectsHighlights ?$projectsHighlights->employment_generated:''?>" id="wk4_employment_generated" class="form-control">
                             </div>
                          </div>
                       </div>


                       <div class="col-md-12 mb-2">
                        <div class="row">
                           <label class="col-form-label col-md-6">Workforce Vaccinated</label>
                             <div class="col-md-6">
                                 <input type="text" onkeypress="return onlynumeric(event);"  name="wk4_workforce_vaccinated" value="<?=$projectsHighlights ?$projectsHighlights->workforce_vaccinated:''?>" id="wk4_workforce_vaccinated" class="form-control">
                             </div>
                          </div>
                       </div>


                    <div class="col-md-12">
                        <label class="col-form-label">Expenditure in ₹ Cr.<sup>#</sup></label>
                          <input type="text" onkeypress="return onlynumericdot(event);" name="wk4_financial_progress" id="wk4_financial_progress" value="<?=$projectsHighlights ?$projectsHighlights->financial_progress:''?>" class="form-control">
                    </div>

                       
                      
                 </div>
              </div> -->
              
              </div>

              <div class="row">
                <div class="col-md-12 mt-5 mb-3">
                  <h5> Key Projects Highlights</h5>
                </div>
                <div class="col-md-6">
                  <div class="row">
                    <div class="col-md-12">
                      <label class="col-form-label">Employment generated till date (in man-days)</label>
                           <input type="text" onkeypress="return onlynumeric(event);"  name="wk4_employment_generated" value="<?=$projectsHighlights ?$projectsHighlights->employment_generated:''?>" id="wk4_employment_generated" class="form-control">
                    </div>
                    <div class="col-md-12">
                      <label class="col-form-label">Workforce vaccinated</label>
                           <input type="text" onkeypress="return onlynumeric(event);"  name="wk4_workforce_vaccinated" value="<?=$projectsHighlights ?$projectsHighlights->workforce_vaccinated:''?>" id="wk4_workforce_vaccinated" class="form-control">
                    </div>
                    <div class="col-md-12">
                      <label class="col-form-label">Expenditure incurred till date in ₹ Cr.</label>
                           <input type="text" onkeypress="return onlynumericdot(event);" name="wk4_financial_progress" id="wk4_financial_progress" value="<?=$projectsHighlights ?$projectsHighlights->financial_progress:''?>" class="form-control">
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                 <!-- <div class="row"> -->
                      <label class="col-form-label" style="padding-top: 0">New technology interventions adopted</label>
                      <!-- <div class="col-md-9"> -->
                          <div class="form-group">


                           <textarea rows="9" class="form-control" value="" name="wk4_intervention" id="wk4_intervention"><?php echo $projectsHighlights ? $projectsHighlights->wk0_intervention:'';?></textarea>
                          </div>
                      <!-- </div> -->
                 <!-- </div> -->
              </div>
              </div>
            </div>
              </div>


            </div>
              <!-- <h5> Support Required<small> (Click on plus icon to add more support requirement.)</small></h5> -->
              <!-- <div class="card"> -->
                <!-- <div class="card-body"> -->
            <!-- <div class="row">  -->
                                            <!-- reapeater -->
                                            <?php 
                                            // if($Aqi_Record_tab4 && $Aqi_Record_tab4->support_required){
                                                 ?>
                                               <!--   <div class="col-md-12">
                                                 <div class=" row ">
                                                    <div class="col-md-6">
                                                      <div class="row">
                                                          <label class="col-form-label col-md-12">Required Support Details</label>
                                                      </div>
                                                    </div>
                                                      <div class="col-md-4">
                                                        <div class="row">
                                                            <label class="col-form-label col-md-12">Status</label>
                                                        </div>
                                                      </div>
                                                      <div class="col-md-2 text-center align-items-center py-4 add-support-wrapper">
                                                      </div>
                                                    </div>
                                                  </div>
                                                  </div>
                                                  <div class="row">
                                          <div class="col-md-12 container1">
                                              <div class=" row align-items-top"> --> 
                                                <?php
                                                 // foreach ($Aqi_Record_tab4->support_required as $key => $support4){
                                                 //  if($support4->supp_status!=2 ){
                                                  ?>
                                                <!-- <div class="col-md-6 pb-3">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <textarea  name="supportrequired[]" id="supportrequired" class="form-control" value=""/> -->
                                                            <?php
                                                             // echo $support4->supportrequired;
                                                             ?>
                                                               
                                                             <!-- </textarea>
                                                        </div>

                                                        <input type="hidden" name="supp_id[]" id="supp_id" value="<?php
                                                         // echo $support4->supp_id;
                                                         ?>">
                                                    </div>
                                                </div>

                                                  <div class="col-md-4">
                                                    <div class="row">
                                                   
                                                    <div class="col-md-12">
                                                        <select class="form-control" name="supp_status[]" id="supp_status"> --> 
                                                          <!-- <option <?php 
                                                          // if($support4->supp_status==1){ echo "selected";}
                                                          ?> 
                                                          value="1">WIP</option> -->
                                                          <!-- <option value="2" <?php 
                                                          // if($support4->supp_status==2){ echo "selected";}
                                                          ?>> -->
                                                        <!-- Resolved</option> -->
                                                        <!-- </select>
                                                         
                                                    </div>
                                                </div>
                                                </div> -->
                                                <?php 
                                              // } }
                                               ?>
                                                 <!-- <div class="col-md-12 container">
                                                  <div class=" row align-items-top">
                                                    <div class="col-md-6 pb-3">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <textarea  name="supportrequired[]" id="supportrequired" class="form-control" value=""/> </textarea>
                                                        </div>

                                                        <input type="hidden" name="supp_id[]" id="supp_id" value="">
                                                    </div>
                                                </div>
                                                  <div class="col-md-4">
                                                    <div class="row">
                                                   
                                                    <div class="col-md-12">
                                                        <select class="form-control" name="supp_status[]" id="supp_status"> 
                                                          <option value="1">WIP</option>
                                                          <option value="2" >Resolved</option>
                                                        </select>
                                                         
                                                    </div>
                                                </div>
                                                </div>
                                                <div class="col-md-2 text-center align-items-center py-1 add-support-wrapper">
                                                   <i class="fa fa-plus add-support btn btn-success d-inline" title="Add Requirement Details" ></i>
                                                </div>  
                                             
                                            </div>
                                          </div>
                                           </div>
                                        </div>
                                      </div> -->
                                           <?php
                                            // }else{
                                             ?>
                                            <!-- <div class="col-md-12 container1">
                                              <div class=" row align-items-top"> 
                                                <div class="col-md-6">
                                                    <div class="row">
                                                        <label class="col-form-label col-md-12">Required Support Details </label>
                                                        <div class="col-md-12">
                                                            <textarea  name="supportrequired[]" id="supportrequired" class="form-control"></textarea>

                                                             <input type="hidden" name="supp_id[]" id="supp_id" value="">
                                                        </div>
                                                    </div>
                                                </div>
                                                  <div class="col-md-4">
                                                    <div class="row">
                                                        <label class="col-form-label col-md-12">Status</label>
                                                        <div class="col-md-12">
                                           <select class="form-control" name="supp_status[]" id="supp_status"> 
                                                              <option  value="1">WIP</option>
                                                              <option value="2" >Resolved</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 text-center align-items-center py-5 add-support-wrapper">
                                                   <i class="fa fa-plus add-support btn btn-success d-inline" ></i>
                                                </div>  
                                            </div>
                                          </div>
                                          </div> -->
                                              <?php
                                               // }
                                               ?>
                    <!-- <div class="row my-3">
                        <div class="col-12 text-center">
                          <img id="load_icon" src="http://demopwc.in/centralvista/dev-prod/assets/public/loading_icon.gif" class="menu-icon" style="display: none;">
                            <button class="btn btn-primary submit"  name="wk4_submit" value="Submit" id="wk4_submit"> Update</button>
                        </div>
                    </div> -->
              <!-- </div> -->
<!-- </div>   -->

                    <div class="row">
                        <div class="col-12 text-center">
                          <img id="load_icon" src="http://demopwc.in/centralvista/dev-prod/assets/public/loading_icon.gif" class="menu-icon" style="display: none;">
                            <button class="btn btn-primary submit"  name="wk4_submit" value="Submit" id="wk4_submit"> Update</button>
                        </div>
                    </div>


                                <!-- card end -->

                                <!-- <h5 class="pt-2"> Resolved Support Requirements </h5> -->

                                <!-- <div class="card">
                                  
                                  <div class="card-body">
                                    
                                    <?php if($Aqi_Record_tab4 && $Aqi_Record_tab4->support_required!=''){?>
                                      <div class="col-md-12">
                                        
                                        <table class="table table-striped table-bordered no-footer">
                                          <thead>
                                            <tr>
                                              <th scope="col">Required Support Details</th>
                                              <th scope="col">Created Date</th>
                                              <th scope="col">Resolved Date</th>
                                            </tr>
                                          </thead>
                                          <tbody style="max-height: 300px; overflow: auto;">
                                            <?php foreach($Aqi_Record_tab4->support_required as $key => $support4){
                                              if($support4->supp_status==2){
                                              ?>
                                            <tr>
                                              <td><?php echo $support4->supportrequired;?></td>
                                              <td><?php echo date("d/m/Y",strtotime($support4->created_on));?></td>
                                              <td><?php echo date("d/m/Y",strtotime($support4->updated_on));?></td>
                                            </tr>   
                                          <?php } } ?>
                                          </tbody>
                                        </table>
                                      </div>
                                    <?php }?>

                                  </div>
                                </div>
                                -->
                            </div>
                    
                        </div>

                        <!-- End Page-content -->

                        

                    </div>
                    <!-- end main content-->
                    <?php $this->load->view('common/dashfooter');?>

                </div>
            </div>
                <!-- END layout-wrapper -->

                <!-- JAVASCRIPT -->
                 <?php $this->load->view('common/dashfoot');?>
                 <script src="http://demopwc.in/centralvista/dev-prod/assets/public/js/jquery.fancybox.min.js"></script>
            </body>
            </html>

            <script>
$(".fancybox").fancybox({


          aspectRatio : true,
          'type' : 'image',
          buttons: [
          "slideShow",
          "thumbs",
          "zoom",
          "fullScreen",
          "close"
          ],
          afterShow: function() {
            var imageWidth = $(".fancybox-slide--current .fancybox-content").width();
            $(".fancybox-caption__body").css("width", imageWidth);
          }


        });
</script>

            <script type="text/javascript">

              $("#project_id").change(function () {

                var project_id=$('#project_id').val();
                
                $.ajax({
                        url         : '<?=base_url("dashboard/aqi");?>',   
                        data        : {project_id:project_id},                         
                        type        : 'post',
                        success     : function(output){
                          var output = JSON.parse(output);
                          $('#aqidata').html(output.aqihtml);
                          $(".custom-file-input").on("change", function() {
                                var fileName = $(this).val().split("\\").pop();
                                $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
                            });
                          $('#wk4_no,#wk4_onsite,#wk4_offsite,#wk4_skilled,#wk4_unskilled,#wk4_permanent,#wk4_menpower,#wk4_steel_used,#wk4_cement_used,#wk4_cnd_waste,#wk4_employment_generated,#wk4_workforce_vaccinated,#wk4_financial_progress').bind("cut copy paste",function(e) {
                                e.preventDefault();
                            });
                        }
                 });
                });

     $("#wk4_img").change(function () {

        var validExtensions = ["jpg","JPG","jpeg","JPEG","png","PNG"]
        
          var file = $('#wk4_img').val().split('.').pop();

          if (validExtensions.indexOf(file) == -1) {
            
               swal({

                  title : 'Invalid image format',

                  html : '',

                  type: 'warning'

                              }).then((result) => {

                                  if (result.value) {

                                  }

                              })

              $('#wk4_img').val('');

          }
      });
 

  
$('#wk4_submit').click(function(e){
     var aqi_id=$('#aqi_id').val();
      var project_id=$('#project_id').val();
            var submit=$('#wk4_submit').val();
            var wk4_no =$.trim($('#wk4_no').val());
             var wk4_img =$('#wk4_img').val();
              var wk4_highlight =$.trim($('#wk4_highlight').val());
               var intervention =$.trim($('#wk4_intervention').val());
                var menpower =$.trim($('#wk4_menpower').val());
                var cement_used=$.trim($('#wk4_cement_used').val());
                var steel_used=$.trim($('#wk4_steel_used').val());

                var onsite =$.trim($('#wk4_onsite').val());
                var offsite =$.trim($('#wk4_offsite').val());

                var permanent =$.trim($('#wk4_permanent').val());
                // var contractual =$.trim($('#wk4_contractual').val());

                var skilled =$.trim($('#wk4_skilled').val());
                var unskilled =$.trim($('#wk4_unskilled').val());

                var cnd_waste =$.trim($('#wk4_cnd_waste').val());
                var employment_generated =$.trim($('#wk4_employment_generated').val());
                var workforce_vaccinated =$.trim($('#wk4_workforce_vaccinated').val());
               

                var financial_progress=$.trim($('#wk4_financial_progress').val());

                var start_day =$.trim($('#start_day').val());
            var end_day=$.trim($('#end_day').val());
        var supportrequired = JSON.stringify($("textarea[name='supportrequired[]']").map(function(){return $(this).val();}).get());
        var supp_status = JSON.stringify($("select[name='supp_status[]']").map(function(){return $(this).val();}).get());

        var supp_id = JSON.stringify($("input[name='supp_id[]']").map(function(){return $(this).val();}).get());

         // if(wk4_no==''){
         //        $("#wk4_no").addClass("importantRule");
         //                swal({
         //                  text: "Enter Air Quality Index of Project Site at 6 PM",
         //                  type: 'warning'
         //                })
         //                return false;
         //              }else{
         //                $("#wk4_no").removeClass("importantRule");
         //              }
            // if($.isNumeric(wk4_no)!=true){
            //     $("#wk4_no").addClass("importantRule");
            //             swal({
            //               text: "Enter Air Quality Index of Project Site in numeric value",
            //               type: 'warning'
            //             })
            //             $("#wk4_no").val("");
            //             return false;
            //           }else{
            //             $("#wk4_no").removeClass("importantRule");
            //           }

            // if(permanent==''){
            //          $("#wk4_permanent").addClass("importantRule");
            //               swal({
            //                 text: "Enter permanent",
            //                 type: 'warning'
            //               })
            //               return false;
            //             }else{
            //               $("#wk4_permanent").removeClass("importantRule");
            //             }

            //        if(contractual==''){
            //          $("#wk4_contractual").addClass("importantRule");
            //               swal({
            //                 text: "Enter contractual",
            //                 type: 'warning'
            //               })
            //               return false;
            //             }else{
            //               $("#wk4_contractual").removeClass("importantRule");
            //             }
                  // if(financial_progress==''){
                  //    $("#wk4_financial_progress").addClass("importantRule");
                  //         swal({
                  //           text: "Enter financial progress",
                  //           type: 'warning'
                  //         })
                  //         return false;
                  //       }else{
                  //         $("#wk4_financial_progress").removeClass("importantRule");
                  //       }

                // if(wk4_highlight==''){
                //   $("#wk4_highlight").addClass("importantRule");
                //           swal({
                //             text: "Enter Notable work done in this week",
                //             type: 'warning'
                //           })
                //           return false;
                //         }else{
                //           $("#wk4_highlight").removeClass("importantRule");
                //         }

       
       

              // if(intervention==''){
              //   $("#intervention").addClass("importantRule");
              //           swal({
              //             text: "Enter techonology intervention",
              //             type: 'warning'
              //           })
              //           return false;
              //         }else{
              //           $("#intervention").removeClass("importantRule");
              //         }

               // if(menpower==''){
               //  $("#wk4_menpower").addClass("importantRule");
               //          swal({
               //            text: "Enter Total manpower currently employed",
               //            type: 'warning'
               //          })
               //          return false;
               //        }else{
               //          $("#wk4_menpower").removeClass("importantRule");
               //        }

              // if($.isNumeric(menpower)!=true){
              //   $("#wk4_menpower").addClass("importantRule");
              //           swal({
              //             text: "Enter Total manpower currently employed in numeric value",
              //             type: 'warning'
              //           })
              //           $("#wk4_menpower").val("");
              //           return false;  
              //         }else{
              //           $("#wk4_menpower").removeClass("importantRule");
              //         }

            var form_data = new FormData();

             form_data.append('aqi_id',aqi_id);

              form_data.append('project_id',project_id);

              form_data.append('start_day',start_day);
           
              form_data.append('end_day',end_day);

              form_data.append('intervention',intervention);

              form_data.append('menpower',menpower);
              form_data.append('cement_used',cement_used);
              form_data.append('steel_used',steel_used);

               form_data.append('supportrequired',supportrequired);

               form_data.append('supp_status',supp_status);

               form_data.append('supp_id',supp_id);

              form_data.append('wk4_no',wk4_no);

              form_data.append('wk4_highlight',wk4_highlight);

              form_data.append('wk4_submit',submit);

              form_data.append('file', $('#wk4_img')[0].files[0]); 

              form_data.append('onsite',onsite);

              form_data.append('offsite',offsite);


              form_data.append('permanent',permanent);

              // form_data.append('contractual',contractual);

              form_data.append('skilled',skilled);

              form_data.append('unskilled',unskilled);

              form_data.append('cnd_waste',cnd_waste);

              form_data.append('employment_generated',employment_generated);

              form_data.append('workforce_vaccinated',workforce_vaccinated);

              form_data.append('financial_progress',financial_progress);  

            console.log(form_data);
            $('.submit').css('display', 'none');
            $('.load_icon').css('display', 'block');
        
        $.ajax({
                  url         : '<?=base_url("dashboard/add_aqi");?>',   
                  dataType    : 'text',         
                  cache       : false,
                  contentType : false,
                  processData : false,
                  data        : form_data,                         
                  type        : 'post',
                  async       : true,
                  success     : function(output){
                      var res=JSON.parse(output);
                      
                      if(res.status==1){  
                               swal({
                                  title : res.msg,
                                  html : '',
                                  type: 'success',allowOutsideClick: false,allowEscapeKey : false
                                              }).then((result) => {
                                                  if (result.value) {
                                                    window.location.href="";
                                                  }
                                              })
                              }else{
                                $('.submit').show();
            $('.load_icon').css('display', 'none');
                                 swal({
                                  title : res.msg,
                                  html : '',
                                  type: 'warning'
                                      }).then((result) => {
                                          if (result.value) {
                                             
                                          }
                                      })
                              }             
                  }
           });
    });

            </script>

            <script type="text/javascript">
               function onlynumericdot(evt)
                        {
                          var charCode = (evt.which) ? evt.which : event.keyCode
                          if((charCode >= 48 && charCode <= 57) || charCode == 8  || charCode == 46){
                            return true;
                          }else{
                            return false;      
                          }
                        }

                       

     function addProductSpec1 (clickBtn1, container1) {
                 var i = 1;
                 $(document).on('click',('.'+clickBtn1), function(){
                     i++;
         var totalRows = $('.row').length; 
    
         var data = '<div class=" row align-items-top ' +clickBtn1+'-'+i+' pb-3 "><div class="col-md-6"><div class="row"><div class="col-md-12"><textarea  name="supportrequired[]" id="supportrequired" class="form-control"></textarea><input type="hidden" name="supp_id[]" id="supp_id" value=""></div></div></div><div class="col-md-4"><div class="row"><div class="col-md-12"><select class="form-control" name="supp_status[]" id="supp_status"><option value="1">WIP</option><option value="2">Resolved</option></select></div></div></div><div class="col-md-2 text-center align-items-center py-1 add-support-wrapper"><i class="fa fa-trash btn-delete btn btn-danger mr-1 d-inline" id="'+clickBtn1+'-'+i+'" title="Delete Requirement Details"></i><i class="fa fa-plus add-support btn btn-success d-inline" title="Add Requirement Details" ></i></div></div> ';
                    
                     $('.'+container1).append(data);
                    // console.log($('.add-support') );
                      var totalLength = $('.add-support-wrapper').length;
                       $.each($('.add-support-wrapper'), function(index, value){
                        //console.log(value);
                        if(index!=(totalLength - 1)){
                          $(value).find('.add-support').removeClass('d-inline').hide();
                        }
                       })
                     //  console.log($('.add-support').eq(length));

                      $('.add-support').eq(length - 1).show();

                 });
                 
             }
             $('body').on('click', '.btn-delete', function() {
                 var btnId = $(this).attr('id');
                 $("." +btnId+"").remove();
                 $('.add-support').eq(length - 1).show();

             }); 
             addProductSpec1('add-support','container1');


          $(".custom-file-input").on("change", function() {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
          });






           </script>


           <script>
   
   $(document).ready( function(){
      $('#wk4_no,#wk4_onsite,#wk4_offsite,#wk4_skilled,#wk4_unskilled,#wk4_permanent,#wk4_menpower,#wk4_steel_used,#wk4_cement_used,#wk4_cnd_waste,#wk4_employment_generated,#wk4_workforce_vaccinated,#wk4_financial_progress').bind("cut copy paste",function(e) {
           e.preventDefault();
           console.log('SS')
       });
   })
</script>