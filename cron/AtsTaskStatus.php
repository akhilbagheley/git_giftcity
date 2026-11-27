<?php
date_default_timezone_set('Asia/Kolkata');
$connect_link=mysqli_connect("localhost","demopwc_cvistaur","cv@20-21#","demopwc_cvistadb");
$date = date('Y-m-d');
$result = mysqli_query($connect_link,"UPDATE tbl_tts_task
SET tts_task_status_id = '2' WHERE DATE(tts_task_due_date) < '$date' and tts_task_status_id!='3'");

if($result){
	$msg = "Query is successfully executed and ".mysqli_affected_rows($connect_link)." records are affected";
}else{
	$msg = "Query is failed";

}


echo $line = date('Y-m-d H:i:s') . " - ". $msg."\n";
file_put_contents('tts_task_status_update.log', $line . PHP_EOL, FILE_APPEND);

echo "<br>";

?>