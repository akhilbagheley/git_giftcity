<style type="text/css">
    #momData .table-bordered td, .table-bordered th{
    border: 1px solid white !important;
    vertical-align: middle !important;
    }
    #discussion_1{
    margin-left: 0px;
    font-weight: 500;
    }
    
    
    .mom_loader_div{
    
    left: 49%;
    top: 92%;
    }
    
    .plusnew{
    
    margin-left: 0;
    margin-top: 10px;
    position: absolute;
    right:-50px;
    bottom: 15px;
    width: 25px;
    height: 25px;
    text-align: center;
    padding: 0;
    border-radius: 50%;
    line-height: 25px;
    }
    
    .task_table_list thead tr th:nth-child(odd) {

   /* background: #045DB1 !important;*/
    color: white;
}

.task_table_list thead tr th {

    background: #2DC1FE !important;
    color: white;
}
input.form-control {
    background: white !important;
  /*  background-image: linear-gradient(0deg,#bfbfbf 2px,rgba(0, 150, 136, 0) 0),linear-gradient(0deg,#aba9a9 1px,transparent 0) !important;*/
}
input.form-control{    border: 1px solid #6a0d0c !important;}
textarea.form-control{    border: 1px solid #6a0d0c !important;}

#meeting_conclusion .modal-body {
    height: auto !important;
    overflow: hidden !important;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice{
    background-color: #6a0d0c!important;
}

</style>

<style>
    .table td, .table th {
    padding: 0.25rem !important;
    }
    .sno{line-height: 55px;}
    .snattendees{
    text-align: center;
    
    }
    .sndiscussion{
    padding-left: 0px;
    }
    
hr.Projecthr {
    border: 1px solid #ff9f00;
    z-index: 0;
    width: 97%;
    
}
h5.meetingDiscuss {
    margin-bottom: 0px !important;
}

.conclusion-box {
    margin-top: 19px;
}
.firstMom h5 span {
    background: white !important;
    z-index: 1;
    position: relative;
    padding-right: 6px;
}
.meetingDiscuss span {
    background: white;
    z-index: 1;
    position: relative;
    padding-right: 5px;
}
.conclusion-box hr.Projecthr {
    top: 19px;
}
.btn-success.focus, .btn-success:focus {
    box-shadow: none;
}
.addpointerForaction .tooltip {
    width: 121px;
    left: 406px !important;
}
/*.plusnew {
    right: -21px;
}

.actionDelAdd {
    right: -46px;
}

.trashnew {
    right: 22px;
}*/


@media screen and (min-width: 1920px) {
  
  a.btn.btn-info.adddiscussedpoint {

    left: 52px;
  }
  .plusnew {
    right: -23px;
  }

  .trashnew {
    right: 39px;
  }
  .actionDelAdd {
    right: -54px;
  }
}



</style>
<span id="msg_mom_form"></span>
<form action="javascript:(0);" id="momForm" enctype="multipart/form-data">
    <div id="momData">
        
        <div class="firstMom" style="position: relative;">
            <h5>
            <span>Meeting Attendees</span>
        </h5>
              <hr class="Projecthr">
        </div>
        
      
        
        <table class="table table-striped table-bordered attendeesTable task_table_list">
            <thead>
                
                <tr class="bg-light">
                    <th>
                        S.No.
                    </th>
                    <th>
                        Name 
                    </th>
                    <th>
                        Designation 
                    </th>
                    <th>
                        Organization 
                    </th>
                    <th style="    width: 3%;    background: white !important;">
                         
                    </th>
                    
                </tr>
            </thead>
            <tbody>
                
                <?php if (!empty($viewAttendees)) { ?>
                    <?php
                        $i = 1;
                        foreach ($viewAttendees as $key => $value) {
                        ?>
                        <tr class="rowAttendees">
                            <td class="snattendees"><?= $i; ?></td>
                            <td><input class="form-control" type="text" value="<?= $value->attendess_name; ?>" name="attendess_name[]"></td>
                            <td><input class="form-control" type="text" value="<?= $value->attendess_designation; ?>" name="attendess_designation[]"></td> 
                            <td><input class="form-control" type="text" value="<?= $value->attendess_organisation; ?>" name="attendess_organisation[]"></td>
                            <?php if($i == count($viewAttendees)){?>
                                <td><a href="javascript:void(0)" title="Add attendees"> <i class="fa fa-plus-circle addAttendeesRow" style="color:green; font-size: 24px;"> </i></a><a href="javascript:void(0)"> </td>
                                    <?php }else{?>
                                    
                                    <td><a href="javascript:void(0)" title="Delete"> <i class="fa fa-trash " onclick="deleteAttendees(<?= ($value->attendess_id != '') ? $value->attendess_id : ''; ?>, $(this),<?= ($value->schedule_meeting_id != '') ? $value->schedule_meeting_id : ''; ?>)" style="color:red; font-size: 24px;"> </i></a></td>
                                    
                                <?php }?>
                            </tr>
                            <?php
                            $i++; }
                            }else{
                        ?>
                        <tr class="rowAttendees">
                            <td class="snattendees">1</td>
                            <td><input class="form-control" type="text" value="" name="attendess_name[]"></td>
                            <td><input class="form-control" type="text" value="" name="attendess_designation[]"></td> 
                            <td><input class="form-control" type="text" value="" name="attendess_organisation[]"></td>
                            <td><a href="javascript:void(0)" title="Add Attendees"> <i class="fa fa-plus-circle addAttendeesRow" style="color:green; font-size: 24px;"> </i></a><a href="javascript:void(0)"> </td>
                            </tr>
                        <?php }?>
                        
                    </tbody>
                </table>
            </div>
            
            
            
            <div class="conclusion-box">
                
                
                <div style="position: relative;">
                    <div class="row" style="align-items: center;">
                        <div class="col-md-9"><h5 class="meetingDiscuss"><span>Meeting Discussion</span></h5></div>
                             <div class="col-md-3 text-center">
                                <a class="btn btn-info adddiscussedpoint" title="Click to add discussion point"> + Add discussion point</a>
                            </div>
                    </div>
                    <hr class="Projecthr">
                </div>


                <div class="row mt-2" id="discussion_1" style="font-weight: 500;">
                    <div class="col-md-1 snattendees" style="background: #6a0d0c !important;font-weight: 600;padding: 4px 10px;border-right: 1px solid white;text-align: left !important;color: white;font-size: 12px;">
                        <span>S.No.</span>                        
                    </div>
                    <div class="col-md-5 sndiscussion" style="background:#6a0d0c !important;font-weight: 600;padding: 4px 10px;border-right: 1px solid white;color: white;font-size: 12px;">
                        <span><span>Discussion Points</span></span>                        
                    </div>
                    <div class="col-md-6 actionendDiscus" style="background: #6a0d0c !important;font-weight: 600;padding: 4px 10px;border-right: 1px solid white;text-align: left !important;color: white;font-size: 12px;">
                        <span>Action Point</span>                        
                    </div>
                   
                    
                </div>
                
                <?php
                    if (empty(!$existing_mom)) {
                        $i = 1;
                    foreach ($existing_mom as $keyA =>$val ) { 
                    ?>
                    <div class="row mt-2" id="discussion_1">
                    <div class="col-md-1 sno snattendees">
                    <span style="position: absolute;left:50%;"><?= $i; ?></span>                        
                    </div>
                    <div class="col-md-5 sndiscussion" style="margin-top: 7px;">
                    <input type="hidden" value="<?= $id ? $id : ''; ?>" id="momId" name="scedule_mom_id" >
                    <span>
                    <textarea class="form-control" rows="2" placeholder="Discussion Points" name="meeting_point[]" value="<?= ($val->point != '') ? $val->point : ''; ?>"><?= $val->point ? $val->point : ''; ?></textarea>
                    </span>  
                    </div>
                    <div class="col-md-6 bht sndiscussion" >
                    <?php
                    
                    $action= json_decode($val->action);
                    if(!empty($action)){
                    foreach (@$action as $key => $value) {?>
                    <div class="row1"style="margin-left: -11px;" >
                    <div class="col-md-11 " style="margin-top: 7px;">
                    <span><textarea class="form-control actionendDiscus" rows="2" placeholder="Action Point"  name="action_taken[<?=$i?>][]" value="<?= ($val->action != '') ? $val->action : ''; ?>" ><?= $value ? $value : ''; ?></textarea></span> 
                    <?php if($keyA !='0' && $key =='0'){?>
                    <span><a href="javascript:void(0)" title="Delete"> <i class="fa fa-trash " onclick="deleteMom(<?= ($val->mom_id != '') ? $val->mom_id : ''; ?>, $(this),<?=$val->schedule_meeting_id?>)" style="color: red;
                    position: absolute;    right: -21px;    top: 17px;"> </i></a></span>
                    <?php }?>
                    <?php if($key =='0'){?>
                    
                    <div class="btn btn-default btn-sm level-add plusnew" title="Add Action Point" ><span class="fa fa-plus-circle addactionpoint" style="color:green;" data-ser="<?=$i?>"></span></div>
                    <?php }else{?>
                    <span><a href="javascript:void(0)" title="Delete Action Point" ><i onclick="deleteAction(<?= $key;?>, $(this),<?=$val->mom_id;?>)" class="fa fa-trash " style="color:red;font-size:24px;margin-left:0px !important;position: absolute;right: -21px;bottom: 15px;"></i></a></span>
                    <?php }
                    //}
                    ?>
                    
                    
                    
                    </div>  
                    
                    </div>
                    <?php } }  ?>
                    </div>
                    
                    </div>
                    
                    <?php $i++;
                    }
                    }else{ ?>
                    
                    <div class="row mt-2" id="discussion_1" >
                    <div class="col-md-1 sno snattendees">
                    <span style="position: absolute;left:50%;">1</span>                        
                    </div>
                    <div class="col-md-5 sndiscussion">
                    <input type="hidden" value="<?= $id; ?>" id="momId" name="scedule_mom_id" >
                    <span><textarea class="form-control " placeholder="Discussion Points" name="meeting_point[]" value="" ></textarea></span>  
                    
                    
                    </div>
                    <div class="col-md-6 bht sndiscussion">
                    <div class="row1" style="margin-left: -11px;">
                    <div class="col-md-11 addpointerForaction">
                    <span><textarea class="form-control actionendDiscus " rows="2" placeholder="Action Point"  name="action_taken[1][]" value=""></textarea></span> 
                    <div class="btn btn-default btn-sm level-add plusnew" title="Add Action Point"><span class="fa fa-plus-circle addactionpoint" style="color:green" data-ser="1"></span></div>
                    
                    </div>  
                    <!--                        <div class="col-md-2">
                    <div class="btn btn-default btn-sm level-add" data-toggle="tooltip" title="Add Action Point" data-original-title="" style="border-color: #e3e5ef !important;margin-left: -20px;margin-top: 10px;    position: absolute;left: 322px;bottom: 15px;"><span class="fa fa-plus addactionpoint" data-ser="1"></span></div>
                    <span><a href="javascript:void(0)"> <i class="fa fa-plus-circle addactionpoint" style="color:green; font-size: 24px;margin-left: 13px;"> </i></a></span>  
                    </div>                        -->
                    </div>
                    </div>
                    <!--            <div class="col-md-1">
                    
                    <span><a href="javascript:void(0)"> <i class="fa fa-plus-circle adddiscussedpoint" style="color:green; font-size: 24px;margin-left: 13px;"> </i></a></span>                        
                    </div>                        -->
                    </div>
                    <?php }?>
                    </div>
                    
                    
                    <div class="row text-center">
                    
                    <div class="col-md-12 col-sm-12 mt-3" style="text-align: center;">
                    <div class="mom_loader_div" style="display: none">  <img class="presentation_loader"  src="<?php echo base_url('assets/public/loading_icon.gif')?>"> </div>
                    <input title="Click to save MoM" class="btn btn-primary mom_submit" type="submit" name="Save" onclick="addMom(<?= $id ? $id : ''; ?>)" value="Save">
                    <input title="Click to download MoM"  class="btn btn-success report_download_btn" type="submit" name="Save" onclick="saveAndDownload(<?= $id ? $id : ''; ?>)" value="Download">
                    <input title="Click to upload MoM" class="btn btn-primary report_download_btn" type="submit" name="MoM" onclick="saverod(<?= $id ? $id : ''; ?>)" value="Upload MoM">
                    
                    </div>
                    </div>
                    </form>
                    
                    
                    
                    
                    <script>
                        $(document).ready(function(){
                        $('[data-toggle="tooltip"]').tooltip();   
                        });
                    </script>                        