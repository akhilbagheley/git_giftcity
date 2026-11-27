<?php $cDate = 0; ?>
<?php foreach ($messages as $keymsg => $msg) { ?>
	<li>
		<div class="chat-day-titles chat-history-date" style="display:<?= ($cDate == strtotime(date("Y-m-d", strtotime($msg->created_on)))) ? 'none' : 'block' ?>">
			<span class="title"><?= date("d M, Y", strtotime($msg->created_on)) ?></span>
		</div>
		<?php
		$cDate = strtotime(date("Y-m-d", strtotime($msg->created_on)));
		?>
	</li>
	 <?php
$isOutgoing = ($msg->sender_user_id == $user['cv_user_id']);
?>

<li class="<?= $isOutgoing ? 'chat-box-right right' : 'chat-box-default' ?>">
    <div class="conversation-list">
        <div class="ctext-wrap">

            <!-- Sender name (hide for outgoing via CSS) -->
            <div class="conversation-name"><?= $msg->sender_name ?></div>

            <!-- Attachments -->
            <?php
            if (!empty($msg->attachment)) {
                $fileLoadArray = explode(",", $msg->attachment);
                $titleArray = explode(",", $msg->attachment_orginal_name);
                $imagString = '';

                foreach ($fileLoadArray as $key => $file_name) {
                    $imgArrayExtention = ['jpg','jpeg','png','JPG','PNG'];
                    $excelArrayExtention = ['xls','xlsx','XLS','XLSX'];
                    $pdfArrayExtention = ['pdf','PDF'];
                    $docArrayExtention = ['doc','docx','DOC','DOCX'];

                    $ext = pathinfo($file_name, PATHINFO_EXTENSION);
                    $msg->title = $titleArray[$key];
                    $msg->attachment_orginal_name = strlen($msg->title) > 12 ? substr($msg->title, 0, 12).'...' : $msg->title;
                    $msg->attachment = $file_name;
                    $action = '';

                    if (in_array($ext, $imgArrayExtention)) {
                        $width = 100;
                        $action = 'image';
                    } elseif (in_array($ext, $excelArrayExtention)) {
                        $msg->attachment = 'default/excel.png';
                        $width = 100;
                    } elseif (in_array($ext, $pdfArrayExtention)) {
                        $msg->attachment = 'default/pdf.png';
                        $width = 100;
                        $action = 'pdf';
                    } elseif (in_array($ext, $docArrayExtention)) {
                        $msg->attachment = 'default/word.png';
                        $width = 100;
                    } else {
                        $msg->attachment = 'default/file.png';
                        $width = 100;
                    }

                    $imagString .= '<span class="media-chat">
                        <img src="'.base_url('uploads/chat/'.$msg->attachment).'" width="'.$width.'" height="'.$width.'">
                        <span class="filename" title="'.$msg->title.'">'.$msg->attachment_orginal_name.'</span>';

                    if ($action === 'pdf') {
                        $imagString .= '
                        <div class="media-chat-hover">
                            <a href="'.base_url('uploads/chat/'.$file_name).'" target="_blank" class="btn btn-success"><i class="fa fa-eye"></i></a>
                            <a href="'.base_url('uploads/chat/'.$file_name).'" download class="btn btn-info"><i class="fa fa-download"></i></a>
                        </div>';
                    } elseif ($action === 'image') {
                        $imagString .= '
                        <div class="media-chat-hover">
                            <a href="'.base_url('uploads/chat/'.$file_name).'" target="_blank" class="btn btn-success"><i class="fa fa-eye"></i></a>
                            <a href="'.base_url('uploads/chat/'.$file_name).'" download class="btn btn-info"><i class="fa fa-download"></i></a>
                        </div>';
                    } else {
                        $imagString .= '
                        <div class="media-chat-hover">
                            <a href="'.base_url('uploads/chat/'.$file_name).'" download class="btn btn-info"><i class="fa fa-download"></i></a>
                        </div>';
                    }

                    $imagString .= '</span>';
                }
                echo '<div class="allmedia">'.$imagString.'</div>';
            }
            ?>

            <!-- Message text -->
            <div class="msgText"><?= nl2br($msg->chat_message) ?></div>

            <!-- Time -->
            <div class="chat-time">
                <i class="bx bx-time-five"></i>
                <?= date("d M, Y h:i A", strtotime($msg->created_on)); ?>
            </div>

        </div>
    </div>
</li>

<?php } ?>