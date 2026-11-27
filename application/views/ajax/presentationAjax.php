<script type="text/javascript" src="https://jeremyfagis.github.io/dropify/dist/js/dropify.min.js"></script>
   <link rel="stylesheet" type="text/css" href="https://jeremyfagis.github.io/dropify/dist/css/dropify.min.css">

<style>
#upload_upcoming .modal-dialog {
	max-width: 671px !important;
}   
.dropify-wrapper .dropify-message p {
	font-size: 13px;opacity: 1;color: #8b8888;
} 
#upload_upcoming input[type="submit"] {
	background-color: #556ee6;font-weight:700;box-shadow:none;color:#fff;transition:.4s;border:none;width:75px;height:69px;
}
.upload_docufile {max-height: 70px;min-height: auto;overflow: auto;overflow-x: hidden;}
.upload_docufile::-webkit-scrollbar {width: 5px;background: #d2d6d7;}
.upload_docufile::-webkit-scrollbar-thumb {border-radius: 2px;background: #0f5298;}
/*#upload_upcoming .modal-body{min-height:195px;}*/
.nodata_found{color: red;position:relative;left:81px;}
.close_crosss a{color: #fff;}
.del_cnl{margin: 1px 0px 0px -3px;
    position: absolute;
    top: -6px;
    right: 0;}
.close_crosss {color: #fff;font-size: 11px !important;background: #000000b8;height: 11px;width: 10px;
    text-align: center;border-radius: 10px; cursor: pointer;text-align: center;line-height: 9px;
}
.swal2-popup .swal2-styled:focus{box-shadow: none!important;}
.swal2-actions button:focus {outline:0;}
.top_flex{display: flex;
  flex-flow: row wrap;
  align-content: space-between;
}
.item {width: 30px;margin-top: 6px;position: relative;}
</style>


<?php if (!empty($existing_presentaion)) { 
    $existing_presentaionfile1=''; 
    $existing_presentaionfile2='';
    $existing_presentaionfile3=''; 
    $existing_presentaionfile4=''; 
    $existing_presentaionfile5=''; 
    foreach ($existing_presentaion as $key => $value) { 
        if($value->file_serial=='1'){ 
            $existing_presentaionfile1=$value->meeting_file;
             } 
        if($value->file_serial=='2'){ 
            $existing_presentaionfile2=$value->meeting_file; 
        } 
        if($value->file_serial=='3'){
         $existing_presentaionfile3=$value->meeting_file;
        } 
        if($value->file_serial=='4'){
        $existing_presentaionfile4=$value->meeting_file; 
        }
        if($value->file_serial=='5'){
        $existing_presentaionfile5=$value->meeting_file; 
        } 
    } 
    }?>

<span id="msg_upcoming_form"></span>


<form action="javascript:(0);" id="upcomingMettingForm" enctype="multipart/form-data">
    <input type="hidden" value="<?= $id; ?>"  name="scedule_upcoming_id" id="scedule_upcoming_id">
    
    <input type="hidden" value=""  name="upcoming_id" id="refreshId">

    <div class="row" style="margin-right: 0px ">

        <div class="col-md-6 d-flex">
              <!-- <input name="meetingDocumentFile" id="meetingDocumentFile" type="file" class="dropify" data-height="" /> -->
              <input name="meetingDocumentFile[]" multiple="multiple" id="meetingDocumentFile" type="file" class="dropify" data-height="" />
          
		<div class="col-md-2a">
                <span id="presentation_msg"></span>
                <div class="text-center" >
                    <div class="presentation_loader_div" style="display: none">  <img class="presentation_loader"  src="<?php echo base_url('assets/public/loading_icon.gif') ?>"> </div>
                    <input type="submit"  name="submit" value="Upload" onclick="addPresentaionNew()" class="presentation_submit">
                </div>
            </div>	
			
        </div>
			
       
        <div class="col-md-6">
          <div style="position: relative; border: 1px dotted #cccccc;padding: 0px;">
            <i class="fa fa-info-circle align-items-center" data-id="7" aria-hidden="true" style="position: absolute;left: 50%;top: 12px;color: #cccccc;font-size: 30px!important;    transform: translate(-50%);"></i>  
            <div class="" style="margin-top: 55px;">
              <ul style="margin-left:-10px;">
                <li>PPT and PDF format supported</li>
                <li>Maximum file size that can be uploaded is 25MB</li>
              </ul>
            </div>
          </div>
        </div>
	</div>
		<div class="row" style="margin-top:-55px">
		
		<div class="col-md-6 text-center">
			<div class="col-md-12 text-center"><p><b>Uploaded documents</b></p></div>
			<div class="upload_docufile">
				<div class="top_flex" id="uploadedMeetingDocuments">
					<!-- <ul style="list-style:none;padding-left: 10px;display:flex;margin-bottom:8px;">
                        <li>
                            <a title="PPT_for_review_meeting_24.08.20214.pptm" class="m-1" href="#" download="" style="margin-top: -65px !important;"> 
                            <i class="fas fa-file-powerpoint" style="font-size: 20px !important;"></i>
                            </a>
                        </li>
                    </ul> -->
				</div>				
            </div>       
		</div>		
		<div class="col-md-6"></div>
        </div>
    </div>
</form>
<script>
    $('.dropify').dropify();
</script>

