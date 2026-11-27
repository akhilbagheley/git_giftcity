
   <?php $cDate=0; ?>
   <?php foreach($messages as $keymsg => $msg){ ?>
	  <li>
		 <div class="chat-day-title" style="display:<?=($cDate==strtotime(date("Y-m-d",strtotime($msg->created_on)))) ? 'none' : 'block'?>">
			<span class="title"><?=date("d M, Y",strtotime($msg->created_on))?></span>
		 </div>
		 <?php 
		 $cDate = strtotime(date("Y-m-d",strtotime($msg->created_on)));
		 ?>
	  </li>
	  <?php if($msg->sender_user_id==$user['cv_user_id']){ ?>
	  <li class="right">
		 <div class="conversation-list">
			<div class="ctext-wrap">
			   <div class="conversation-name"><?=$msg->sender_name?></div>
			   	<?php if($msg->attachment!=""){
				   	$fileLoadArray = explode (",", $msg->attachment);
				   	$titleArray = explode(",", $msg->attachment_orginal_name);
				    $imagString = '';
				    foreach ($fileLoadArray as $key => $file_name) { 
				   		$imgArrayExtention = ['jpg', 'jpeg', 'png', 'JPG', 'JPG', 'PNG'];
				        $excelArrayExtention = ['xls', 'xlsx', 'XLS', 'XLSX'];
				        $pdfArrayExtention = ['pdf', 'PDF'];
				        $docArrayExtention = ['doc', 'docx', 'DOC', 'DOCX'];
				        $file = $file_name;
				        $last = explode(".", $file);
				        $ext = end($last);
				        $msg->title = $titleArray[$key];
				        $msg->attachment_orginal_name = $msg->title;
				        if(strlen($msg->attachment_orginal_name)>12){ 
				        	$stringCut = substr($msg->attachment_orginal_name, 0, 12); $endPoint = strrpos($stringCut, ' '); 
					        $string = $endPoint? substr($stringCut, 0, $endPoint) : substr($stringCut, 0); 
					        $string .= '...'; 
					        $msg->attachment_orginal_name = $string; 
					    }else{ 
					    	$msg->attachment_orginal_name; 
					    }
					    $msg->attachment = $file_name; 
				        if(in_array($ext, $imgArrayExtention)){
				        	$width="100";
				        }else if(in_array($ext, $excelArrayExtention)){
				      	  $msg->attachment = 'default/excel.png';
				      	  $width="100";
				        }else if(in_array($ext, $pdfArrayExtention)){
				      	  $msg->attachment = 'default/pdf.png';
				      	  $width="100";
				      	  $action = "1";
				        }else if(in_array($ext, $docArrayExtention)){
				      	  $msg->attachment = 'default/word.png';
				      	  $width="100";
				        }else{
				      	  $msg->attachment = 'default/file.png';
				      	  $width="100";
				        }
				        $imagString .= '<span class="media-chat"><img src="'.base_url('uploads/chat/'.$msg->attachment).'" width="'.$width.'" height="'.$width.'"> <span class="filename" title="'.$msg->title.'">'.$msg->attachment_orginal_name.'</span></span>';
				    }
			   	?>
			   	<div class="allmedia">
			   		<?=$imagString?>
			   	</div>
			   	<?php } ?>
			   	<p>
				<span class="msgText" style="display: block; padding: 3px; text-align: left;"><?=nl2br($msg->chat_message)?></span>
			   </p>
			   <p class="chat-time mb-0"><i class="bx bx-time-five align-middle mr-1"></i><?=date("d M, Y h:i A", strtotime($msg->created_on)); ?></p>
			</div>
		 </div>
	  </li>
	  <?php }else{ ?>
	  <li>
		 <div class="conversation-list">
			<div class="ctext-wrap">
			   <div class="conversation-name"><?=$msg->sender_name?></div>
			   	<?php if($msg->attachment){ 
				   	$fileLoadArray = explode (",", $msg->attachment);
				   	$titleArray = explode(",", $msg->attachment_orginal_name);
				    $imagString = '';
				    foreach ($fileLoadArray as $key => $file_name) { 
				   		$imgArrayExtention = ['jpg', 'jpeg', 'png', 'JPG', 'JPG', 'PNG'];
				        $excelArrayExtention = ['xls', 'xlsx', 'XLS', 'XLSX'];
				        $pdfArrayExtention = ['pdf', 'PDF'];
				        $docArrayExtention = ['doc', 'docx', 'DOC', 'DOCX'];
				        $file = $file_name;
				        $last = explode(".", $file);
				        $ext = end($last);
				        $msg->title = $titleArray[$key];
				        $msg->attachment_orginal_name = $msg->title;
				        if(strlen($msg->attachment_orginal_name)>12){ 
				        	$stringCut = substr($msg->attachment_orginal_name, 0, 12); $endPoint = strrpos($stringCut, ' '); 
					        $string = $endPoint? substr($stringCut, 0, $endPoint) : substr($stringCut, 0); 
					        $string .= '...'; 
					        $msg->attachment_orginal_name = $string; 
					    }else{ 
					    	$msg->attachment_orginal_name; 
					    }
					    $msg->attachment = $file_name; 
					    $action = "";
				        if(in_array($ext, $imgArrayExtention)){
				        	$width="100";
				        	$action = "2";
				        }else if(in_array($ext, $excelArrayExtention)){
				      	  $msg->attachment = 'default/excel.png';
				      	  $width="100";
				        }else if(in_array($ext, $pdfArrayExtention)){
				      	  $msg->attachment = 'default/pdf.png';
				      	  $width="100";
				      	  $action = "1";
				        }else if(in_array($ext, $docArrayExtention)){
				      	  $msg->attachment = 'default/word.png';
				      	  $width="100";
				        }else{
				      	  $msg->attachment = 'default/file.png';
				      	  $width="100";
				        }
				        $imagString .= '<span class="media-chat"><img src="'.base_url('uploads/chat/'.$msg->attachment).'" width="'.$width.'" height="'.$width.'"> <span class="filename" title="'.$msg->title.'">'.$msg->attachment_orginal_name.'</span>';
				        if($action=='1'){
				        	$imagString .= '<div class="media-chat-hover"><a href="'.base_url('uploads/chat/'.$file_name).'"  class="btn btn-success" target="_blank" style="margin-right: 5px"><i class="fa fa-eye"></i></a><a href="'.base_url('uploads/chat/'.$file_name).'"  class="btn btn-info" download><i class="fa fa-download"></i></a></div></span>';
					    }else if($action=="2"){
					    	$imagString .= '<div class="media-chat-hover"><a href="'.base_url('uploads/chat/'.$file_name).'"  class="btn btn-success" data-toggle="modal" data-target="#myModal'.$msg->chat_id.$keymsg.$key.'" download style="margin-right: 5px"><i class="fa fa-eye"></i></a><a href="'.base_url('uploads/chat/'.$file_name).'"  class="btn btn-info" download><i class="fa fa-download"></i></a></div></span>';
					    	$imagString .= '<div class="modal fade" id="myModal'.$msg->chat_id.$keymsg.$key.'" role="dialog"> <div class="modal-dialog modal-lg"> <div class="modal-content"> <div class="modal-header" style="padding: 9px; background: #556ee5;"><div style="width: 100%; font-size: 16px; color: #fff;">'.$msg->title.'<button type="button" class="close" data-dismiss="modal" style="padding: 8px; top: 10px; left: -10px; background: #e86969; position: relative; color: #fff; opacity: 1; border-radius: 5px;">&times;</button></div> </div> <div class="modal-body" style="text-align:center; max-width: 798px; max-height:550px; overflow: auto"> <img src="'.base_url('uploads/chat/'.$file_name).'"> </div> </div> </div> </div>';
					    }else{
					    	$imagString .= '<div class="media-chat-hover"><a href="'.base_url('uploads/chat/'.$file_name).'"  class="btn btn-info" download><i class="fa fa-download"></i></a></div></span>';
					    }
					    
				    }
			   	?>
			   	<div class="allmedia">
			   		<?=$imagString?>
			   	</div>
			   	<?php } ?>
			   	<p>
				<span class="msgText" style="display: block; padding: 3px; text-align: left;"><?=nl2br($msg->chat_message)?></span>
			   </p>
			   <p class="chat-time mb-0"><i class="bx bx-time-five align-middle mr-1"></i> <?=date("d M, Y h:i A", strtotime($msg->created_on)); ?>
				</p>
			</div>
		 </div>
	  </li>
	  <?php } ?>
   <?php } ?>