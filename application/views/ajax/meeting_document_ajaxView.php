<!-- <ul class="text-center" style="list-style:none;padding-left: 10px;display:flex;margin-bottom:8px;"> -->

<?php

if(isset($existing_meeting_presentaion) && !empty($existing_meeting_presentaion)) {

foreach ($existing_meeting_presentaion as $presentaionDetails) {

$fileExt=isset($presentaionDetails->document_ext)?$presentaionDetails->document_ext:'';

$fileName=isset($presentaionDetails->document_name)?$presentaionDetails->document_name:'';

$pid=isset($presentaionDetails->id)?$presentaionDetails->id:'';

if($fileExt=="pdf"){

$download="download";

}else{

$download="";	

}

?>



<?php if($fileExt=="ppt" || $fileExt=="pptx"){ ?>

<div class="item"><a title="<?php echo $fileName; ?>" class="m-1" onclick="pptModalClick('https://view.officeapps.live.com/op/view.aspx?src=<?= base_url('uploads/meeting_file/') . trim($fileName); ?>')" style="margin-top: -65px !important;">

<i class="fas fa-file-powerpoint text-warning" style="font-size: 20px !important;"></i></a>

<div class="del_cnl"><span class="fa fa-close removeEdit close_crosss" style="display: block;"><a href="javascript:void(0)" onclick="deleteMeetingPresentation('<?php echo $pid; ?>');">&times;</a></span></div></div>

<?php } ?>



<?php if($fileExt=="pptm"){ ?>

<div class="item"><a title="<?php echo $fileName; ?>" class="m-1" href="<?= base_url('uploads/meeting_file/') . trim($fileName); ?>" download style="margin-top: -65px !important;">

<i class="fas fa-file-powerpoint text-warning" style="font-size: 20px !important;"></i></a>

<div class="del_cnl"><span class="fa fa-close removeEdit close_crosss" style="display: block;"><a href="javascript:void(0)" onclick="deleteMeetingPresentation('<?php echo $pid; ?>');">&times;</a></span></div></div>

<?php } ?>



<?php if($fileExt=="pdf"){ ?>

<div class="item"><a title="<?php echo $fileName; ?>" class="m-1" href="<?= base_url('uploads/meeting_file/') . trim($fileName); ?>" target="_blank" style="margin-top: -65px !important;">

<i class="fas fa-file-pdf text-danger" style="font-size: 20px !important;"></i></a>

<div class="del_cnl"><span class="fa fa-close removeEdit close_crosss" style="display: block;"><a href="javascript:void(0)" onclick="deleteMeetingPresentation('<?php echo $pid; ?>');">&times;</a></span></div></div>

<?php } ?>





<?php } }else{ ?>

	<span class="nodata_found">No File Found!</span>

<?php } ?>

