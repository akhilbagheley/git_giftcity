<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />

    <title>AQI</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <?php $this->load->view('common/dashhead');?>
      <?php

      $ReadonlyStyle='style="background-color:#efeeee!important"';
      ?>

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
                                    <li class="list-inline-item"><h4 class="mb-0 font-size-18">Project Highlights</h4></li>
                                    
                                </ul>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                                            <li class="breadcrumb-item active">Project Highlights</li>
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
                                       <!--  <div class="row">
                                            <div class="col-12">
                                                <h5 class="text-center"> AQI</h5>
                                            </div>
                                        </div> -->


                                      <div class="row">
                                            <div class="col-md-6 ">
                                               <div class="row">
                                                    <label class="col-form-label col-lg-12">New technology interventions adopted</label>
                                                    <div class="col-md-12">
                                                        <div class="form-group">

                                                          <input type="hidden" class="form-control" value="<?php  echo $aqi_id; ?>" name="aqi_id" id="aqi_id" />

                                                          <input type="hidden" class="form-control" value="<?php  echo $project_id; ?>" name="project_id" id="project_id" />

                                                         <textarea class="form-control" value="" name="intervention" id="intervention"></textarea>
                                                        </div>
                                                    </div>
                                               </div>
                                            </div>  

                                             <div class="col-md-6 ">
                                               <div class="row">
                                                    <label class="col-form-label col-md-12">Any Support Required</label>
                                                    <div class="col-md-12">
                                                        <textarea class="form-control" name="supportrequired" id="supportrequired" ></textarea> 
                                                    </div>
                                               </div>
                                            </div>  
                                            
                                            <div class="col-md-6 mb-3">
                                               <div class="row">
                                                    <label class="col-form-label col-lg-12">Total manpower currently employed</label>
                                                    <div class="col-md-12">
                                                         <input type="text" onkeypress="return onlynumeric(event);" name="menpower" value="" id="menpower" class="form-control">
                                                    </div>
                                               </div>
                                            </div>   
                                                                                 
                                      </div>
                          <div class="row">
                              <div class="col-md-12">
                                 <!--  <h5> Month: <php echo date("F")?></h5> -->
                              </div>
                             
                          </div>
                        <div class="card mt-3 tab-card">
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
        <!-- tab1 -->
                        <div class="tab-content" id="myTabContent">
                                                    
                          <div class="tab-pane fade  p-3 " id="wk1" role="tabpanel" aria-labelledby="one-tab">
                            <!-- row1 -->
                            <div class="row">

                 <div class="col-md-6 mb-3">
                   <div class="row">
                        <label class="col-form-label col-lg-12 pr-0">Air Quality Index (AQI)</label>
                        <div class="col-md-12">
                            <input class="form-control" type="text" readonly <?php echo $ReadonlyStyle; ?> onkeypress="return onlynumericdot(event);" name="wk1_no" id="wk1_no" placeholder=" AQI" onkeyup="leftTrim(this)"  value="" >
                        </div>
                   </div>
                </div>  

                <div class="col-md-6 mb-3">
                   <div class="row">
                        <label class="col-form-label col-lg-12">Upload Relevant Image for AQI</label>
                        <div class="col-md-12">
                            <div class=" input-group">
                            <input type="file" class="custom-file-input" disabled  name="wk1_img" id="wk1_img" accept=".jpg,.jpeg,.png,.JPG,.JPEG,.PNG" placeholder=".jpg, .png">
                            <label class="custom-file-label" for="user_image"> Choose File (Only .jpg, .png )</label><span></span><br>
                                                                    
                            </div>
                        </div>
                   </div>
                </div> 

            </div>
            <!-- row1 -->                   
            <div class="row">
                <div class="col-md-12 mb-3">
                   <div class="row">
                        <label class="col-form-label col-lg-12">Notable project done in this week</label>
                        <div class="col-md-12">
                            <textarea class="form-control" readonly <?php echo $ReadonlyStyle; ?> name="wk1_highlight" id="wk1_highlight"></textarea>
                        </div>
                   </div>
                </div>                                            
            </div>                
            <div class="row">
                <div class="col-12 text-center">
                    <button class="btn btn-primary submit" disabled name="wk1_submit" value="Submit" id="wk1_submit"> Submit</button>
                </div>
            </div>
          </div>


          <div class="tab-pane fade  p-3 " id="wk2" role="tabpanel" aria-labelledby="one-tab">
                            <!-- row1 -->
                            <div class="row">

                 <div class="col-md-6 mb-3">
                   <div class="row">
                        <label class="col-form-label col-lg-12 pr-0">Air Quality Index (AQI)</label>
                        <div class="col-md-12">
                            <input class="form-control" readonly <?php echo $ReadonlyStyle; ?> onkeypress="return onlynumericdot(event);" type="text" name="wk2_no" id="wk2_no" placeholder=" AQI" onkeyup="leftTrim(this)" value="" >
                        </div>
                   </div>
                </div>  

                <div class="col-md-6 mb-3">
                   <div class="row">
                        <label class="col-form-label col-lg-12">Upload Relevant Image for AQI</label>
                        <div class="col-md-12">
                            <div class=" input-group">
                            <input type="file" class="custom-file-input" disabled name="wk2_img" id="wk2_img" accept=".jpg,.jpeg,.png,.JPG,.JPEG,.PNG" placeholder=".jpg, .png">
                            <label class="custom-file-label" for="user_image"> Choose File (Only .jpg, .png )</label><span></span><br>
                                                                    
                            </div>
                        </div>
                   </div>
                </div> 

            </div>
            <!-- row1 -->                   
            <div class="row">
                <div class="col-md-12 mb-3">
                   <div class="row">
                        <label class="col-form-label col-lg-12">Notable project done in this week</label>
                        <div class="col-md-12">
                            <textarea class="form-control" readonly <?php echo $ReadonlyStyle; ?>  name="wk2_highlight" id="wk2_highlight"></textarea>
                        </div>
                   </div>
                </div>                                            
            </div>                
            <div class="row">
                <div class="col-12 text-center">
                    <button class="btn btn-primary submit" disabled  name="wk2_submit" value="Submit" id="wk2_submit"> Submit</button>
                </div>
            </div>
          </div>

          <div class="tab-pane fade  p-3 " id="wk3" role="tabpanel" aria-labelledby="one-tab">
                            <!-- row1 -->
                            <div class="row">

                 <div class="col-md-6 mb-3">
                   <div class="row">
                        <label class="col-form-label col-lg-12 pr-0">Air Quality Index (AQI)</label>
                        <div class="col-md-12">
                            <input class="form-control" readonly <?php echo $ReadonlyStyle; ?> onkeypress="return onlynumericdot(event);"  type="text" name="wk3_no" id="wk3_no" placeholder=" AQI" onkeyup="leftTrim(this)"  value="" >
                        </div>
                   </div>
                </div>  

                <div class="col-md-6 mb-3">
                   <div class="row">
                        <label class="col-form-label col-lg-12">Upload Relevant Image for AQI</label>
                        <div class="col-md-12">
                            <div class=" input-group">
                            <input type="file" class="custom-file-input" disabled name="wk3_img" id="wk3_img" accept=".jpg,.jpeg,.png,.JPG,.JPEG,.PNG" placeholder=".jpg, .png">
                            <label class="custom-file-label" for="user_image"> Choose File (Only .jpg, .png )</label><span></span><br>
                                                                    
                            </div>
                        </div>
                   </div>
                </div> 

            </div>
            <!-- row1 -->                   
            <div class="row">
                <div class="col-md-12 mb-3">
                   <div class="row">
                        <label class="col-form-label col-lg-12">Notable project done in this week</label>
                        <div class="col-md-12">
                            <textarea class="form-control" readonly <?php echo $ReadonlyStyle; ?> name="wk3_highlight" id="wk3_highlight"></textarea>
                        </div>
                   </div>
                </div>                                            
            </div>                
            <div class="row">
                <div class="col-12 text-center">
                    <button class="btn btn-primary submit" disabled name="wk3_submit" value="Submit" id="wk3_submit"> Submit</button>
                </div>
            </div>
          </div>

          <div class="tab-pane fade  p-3 show active" id="wk4" role="tabpanel" aria-labelledby="one-tab">
                            <!-- row1 -->
                            <div class="row">

                 <div class="col-md-6 mb-3">
                   <div class="row">
                        <label class="col-form-label col-lg-12 pr-0">Air Quality Index (AQI)</label>
                        <div class="col-md-12">

                           <input class="form-control" onkeypress="return onlynumericdot(event);" type="hidden" name="start_day" id="start_day" placeholder=" AQI" onkeyup="leftTrim(this)"  value="<?php echo $week4[1];?>" >

                            <input class="form-control" onkeypress="return onlynumericdot(event);" type="hidden" name="end_day" id="end_day" placeholder=" AQI" onkeyup="leftTrim(this)"  value="<?php echo $week4[2];?>" >


                            <input class="form-control" onkeypress="return onlynumericdot(event);" type="text" name="wk4_no" id="wk4_no" placeholder=" AQI" onkeyup="leftTrim(this)"  value="" >
                        </div>
                   </div>
                </div>  

                <div class="col-md-6 mb-3">
                   <div class="row">
                        <label class="col-form-label col-lg-12">Upload Relevant Image for AQI</label>
                        <div class="col-md-12">
                            <div class=" input-group">
                            <input type="file" class="custom-file-input"  name="wk4_img" id="wk4_img" accept=".jpg,.jpeg,.png,.JPG,.JPEG,.PNG" placeholder=".jpg, .png">
                            <label class="custom-file-label" for="user_image"> Choose File (Only .jpg, .png )</label><span></span><br>
                                                                    
                            </div>
                        </div>
                   </div>
                </div> 

            </div>
            <!-- row1 -->                   
            <div class="row">
                <div class="col-md-12 mb-3">
                   <div class="row">
                        <label class="col-form-label col-lg-12">Notable project done in this week</label>
                        <div class="col-md-12">
                            <textarea class="form-control" name="wk4_highlight" id="wk4_highlight"></textarea>
                        </div>
                   </div>
                </div>                                            
            </div>                
            <div class="row">
                <div class="col-12 text-center">
                    <button class="btn btn-primary submit" name="wk4_submit" value="Submit" id="wk4_submit"> Submit</button>
                </div>
            </div>
          </div>

          
        </div>
      </div>


                                        <hr/>

                                       
                                    </div>

                                </div>        
                                
                            </div>
                    
                        </div>




                        <!-- End Page-content -->

                        <?php $this->load->view('common/dashfooter');?>

                    </div>
                    <!-- end main content-->

                </div>
            </div>
                <!-- END layout-wrapper -->

                <!-- JAVASCRIPT -->
                 <?php $this->load->view('common/dashfoot');?>
            </body>
            </html>

            <script type="text/javascript">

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
        var submit=$('#wk4_submit').val();
         var project_id=$('#project_id').val();
          var  aqi_id=$('#aqi_id').val();
            var wk4_no =$.trim($('#wk4_no').val());
             var wk4_img =$('#wk4_img').val();
              var wk4_highlight =$.trim($('#wk4_highlight').val());
               var intervention =$.trim($('#intervention').val());
                var menpower =$.trim($('#menpower').val());
                var supportrequired=$.trim($('#supportrequired').val());

                var start_day =$.trim($('#start_day').val());
                var end_day=$.trim($('#end_day').val());

              if(intervention==''){
                $("#intervention").addClass("importantRule");
                        swal({
                          text: "Enter techonology intervention",
                          type: 'warning'
                        })
                        return false;
                      }else{
                        $("#intervention").removeClass("importantRule");
                      }

               if(menpower==''){
                $("#menpower").addClass("importantRule");
                        swal({
                          text: "Enter manpower",
                          type: 'warning'
                        })
                        return false;
                      }else{
                        $("#menpower").removeClass("importantRule");
                      }



               if($.isNumeric(menpower)!=true){
                $("#menpower").addClass("importantRule");
                        swal({
                          text: "Enter manpower in numeric value",
                          type: 'warning'
                        })
                        return false;
                      }else{
                        $("#menpower").removeClass("importantRule");
                      }


              if(wk4_no==''){
                $("#wk4_no").addClass("importantRule");
                        swal({
                          text: "Enter AQI",
                          type: 'warning'
                        })
                        return false;
                      }else{
                        $("#wk4_no").removeClass("importantRule");
                      }


              if($.isNumeric(wk4_no)!=true){
                          $("#wk4_no").addClass("importantRule");
                              swal({
                                text: "Enter AQI in numeric value",
                                type: 'warning'
                              })
                              return false;
                            }else{
                              $("#wk4_no").removeClass("importantRule");
                            }

                if(wk4_highlight==''){
                  $("#wk4_highlight").addClass("importantRule");
                          swal({
                            text: "Enter highlights",
                            type: 'warning'
                          })
                          return false;
                        }else{
                          $("#wk4_highlight").removeClass("importantRule");
                        }


            var form_data = new FormData();

           
             form_data.append('project_id',project_id);
             form_data.append('aqi_id',aqi_id);

             form_data.append('start_day',start_day);
             
             form_data.append('end_day',end_day);

            form_data.append('intervention',intervention);

            form_data.append('menpower',menpower);

             form_data.append('supportrequired',supportrequired);

            form_data.append('wk4_no',wk4_no);

            form_data.append('wk4_highlight',wk4_highlight);

            form_data.append('wk4_submit',submit);

            form_data.append('file', $('#wk4_img')[0].files[0]); 

            console.log(form_data);
        
        $.ajax({
                  url         : '<?=base_url("dashboard/add_aqi");?>',   
                  dataType    : 'text',         
                  cache       : false,
                  contentType : false,
                  processData : false,
                  data        : form_data,                         
                  type        : 'post',
                  success     : function(output){
                      var res=JSON.parse(output);
                     
                      
                      if(res.status==1){  
                               swal({
                                  title : res.msg,
                                  html : '',
                                  type: 'success'
                                              }).then((result) => {
                                                  if (result.value) {
                                                    window.location.href="";
                                                  }
                                              })
                              }else{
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
           </script>