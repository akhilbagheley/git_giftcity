 <?php
 $ReadonlyStyle='style="background-color:#efeeee!important"';
 $ReadonlyStyle2='style="background-color:#efeeee!important;text-align:center;"';
 ?>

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
                            <label class="custom-file-label" for="user_image"> Choose File (Only .jpg, .png )</label>
                            <?php if($Aqi_Record_tab1 && $Aqi_Record_tab1->wk0_img!=''){?>
                            <a href="<?=base_url('uploads/aqi_images/'.$Aqi_Record_tab1->wk0_img)?>" data-fancybox="images3" data-content="Infrastructure Setup" class="fancybox"  data-caption="Title: Air Quality Index <br> Uploaded on: <?=date('M j,Y', strtotime($Aqi_Record_tab1->updated_on))?>" style="">
                                  <img src="<?=base_url('uploads/aqi_images/'.$Aqi_Record_tab1->wk0_img)?>" width="" alt="" style="width: 5%;position: absolute;z-index: 9;right: 78px;top: 6px;height: 24px;object-fit: cover;">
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
                      <input type="text" readonly <?php //echo $ReadonlyStyle;?>  class="form-control" name="wk1_contractual" id="wk1_contractual" value="<?php  // echo $Aqi_Record_tab1 ? $Aqi_Record_tab1->contractual:'';?>" style="padding-left: 110px;">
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
                            <label class="custom-file-label" for="user_image"> Choose File (Only .jpg, .png )</label>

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
                      <input type="text" readonly <?php //echo $ReadonlyStyle;?>  class="form-control" name="wk2_contractual" id="wk2_contractual" value="<?php //echo $Aqi_Record_tab2 ? $Aqi_Record_tab2->contractual:'';?>" style="padding-left: 110px;">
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
                            <label class="custom-file-label" for="user_image"> Choose File (Only .jpg, .png )</label>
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
                      <input type="text" readonly <?php //echo $ReadonlyStyle;?>  class="form-control" name="wk3_contractual" id="wk3_contractual" value="<?php //echo $Aqi_Record_tab3 ? $Aqi_Record_tab3->contractual:'';?>" style="padding-left: 110px;">
                    </div> -->

                    


                    <!-- <div class="col-md-12">
                      <label class="col-form-label">Financial Progress in Cr. <sup>#</sup></label>
                      <input  readonly <?php //echo $ReadonlyStyle;?>  type="text" name="wk3_financial_progress" id="wk3_financial_progress" value="<?php //echo $Aqi_Record_tab3 ? $Aqi_Record_tab3->financial_progress:'';?>" class="form-control">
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
                            <label class="custom-file-label" for="user_image"> Choose File (Only .jpg, .png )</label>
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
                      <input type="text" onkeypress="return onlynumericdot(event);" name="wk4_financial_progress" id="wk4_financial_progress" value="<?php // echo $Aqi_Record_tab4 ? $Aqi_Record_tab4->financial_progress:'';?>" class="form-control">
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
                           <label class="col-form-label col-md-6">C&D Waste  (in MT)</label>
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
              <!-- <div class="col-md-6">
                      <label class="col-form-label" style="padding-top: 0">New technology interventions adopted</label>
                     
                          <div class="form-group">


                           <textarea rows="4" class="form-control" value="" name="wk4_intervention" id="wk4_intervention"><?php echo $projectsHighlights ? $projectsHighlights->wk0_intervention:'';?></textarea>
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

              <script>
                $(".fancybox").fancybox({          
                  afterShow: function() {
                    var imageWidth = $(".fancybox-slide--current .fancybox-content").width();
                    $(".fancybox-caption__body").css("width", imageWidth);
                  }
                });
              </script>
