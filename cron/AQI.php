<?php
date_default_timezone_set('Asia/Kolkata');
$connect_link=mysqli_connect("localhost","demopwc_cvistaur","cv@20-21#","demopwc_cvistadb");
$date = date('Y-m-d H:i:s');
echo $line = date('Y-m-d H:i:s') . " - "."STARTED AQI STORE"."\n";
file_put_contents('AQI_LOG.log', $line . PHP_EOL, FILE_APPEND);
echo "<br>";

## CALLING API
$data = callAPI('GET', 'https://api.waqi.info/feed/geo:28.6342;77.2005/?token=f327499ed3a50f2085261aff767a576ab9653725');
$result = json_decode($data, true);

if($result['status']== 'ok'){
   $d_n = date('d');
   $dname = date('D');
   if($dname == 'Mon'){
      $date = DATE('Y-m-d');
      $t4s = $d_n." ".date("M"); 
      $t4_e = date('Y-m-d', strtotime('6 days'));
      $t4e = date('d', strtotime($t4_e))." ".date('M', strtotime($t4_e));
   }else if($dname=='Tue'){
      $date = $t4_s = date('Y-m-d', strtotime('-1 days'));
      $t4s = date('d', strtotime($t4_s))." ".date('M', strtotime($t4_s));  
      $t4_e = date('Y-m-d', strtotime('5 days'));
      $t4e = date('d', strtotime($t4_e))." ".date('M', strtotime($t4_e));  
   }else if($dname=='Wed'){
      $date = $t4_s = date('Y-m-d', strtotime('-2 days'));
      $t4s = date('d', strtotime($t4_s))." ".date('M', strtotime($t4_s));  
      $t4_e = date('Y-m-d', strtotime('4 days'));
      $t4e = date('d', strtotime($t4_e))." ".date('M', strtotime($t4_e));  
   }else if($dname=='Thu'){
      $date = $t4_s = date('Y-m-d', strtotime('-3 days'));
      $t4s = date('d', strtotime($t4_s))." ".date('M', strtotime($t4_s));  
      $t4_e = date('Y-m-d', strtotime('3 days'));
      $t4e = date('d', strtotime($t4_e))." ".date('M', strtotime($t4_e));  
   }else if($dname=='Fri'){
      $date = $t4_s = date('Y-m-d', strtotime('-4 days'));
      $t4s = date('d', strtotime($t4_s))." ".date('M', strtotime($t4_s));  
      $t4_e = date('Y-m-d', strtotime('2 days'));
      $t4e = date('d', strtotime($t4_e))." ".date('M', strtotime($t4_e));  
   }else if($dname=='Sat'){
      $date = $t4_s = date('Y-m-d', strtotime('-5 days'));
      $t4s = date('d', strtotime($t4_s))." ".date('M', strtotime($t4_s));  
      $t4_e = date('Y-m-d', strtotime('1 days'));
      $t4e = date('d', strtotime($t4_e))." ".date('M', strtotime($t4_e));  
   }else if($dname=='Sun'){
      $date = $t4_s = date('Y-m-d', strtotime('-6 days'));
      $t4s = date('d', strtotime($t4_s))." ".date('M', strtotime($t4_s));
      $t4e = date('d')." ".date('M');  
   }  
   $Y = DATE('Y', strtotime($date));
   $tab4 = $t4s."###".$t4e."###".$Y;
   $aqi = $result['data']['aqi'];
   $result = mysqli_query($connect_link,"INSERT INTO tbl_aqi_mandir_marg (aqi, start_date, end_date,year, created_on) VALUES ('".$aqi."', '".$t4s."', '".$t4e."', '".$Y."', '".date('Y-m-d H:i:s')."')");


   if($result){
      $msg = "Successfully inserted data";
   }else{
      $msg = "Query is failed";

   }

   echo $line = date('Y-m-d H:i:s') . " - ". $msg."\n";
   file_put_contents('AQI_LOG.log', $line . PHP_EOL, FILE_APPEND);
   echo "<br>";

}else{

   $msg = "Failed to get response from https://api.waqi.info";
   echo $line = date('Y-m-d H:i:s') . " - ". $msg."\n";
   file_put_contents('AQI_LOG.log', $line . PHP_EOL, FILE_APPEND);
   echo "<br>";

}

echo $line = date('Y-m-d H:i:s') . " - ". "END OF CRON PROCESS "."\n";
file_put_contents('AQI_LOG.log', $line . PHP_EOL, FILE_APPEND);

echo "<br>";


function callAPI($method, $url, $data=array()){
   $curl = curl_init();
   switch ($method){
      case "GET":
         curl_setopt($curl, CURLOPT_POST, 0);
      case "POST":
         curl_setopt($curl, CURLOPT_POST, 1);
         if ($data)
            curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
         break;
      case "PUT":
         curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");
         if ($data)
            curl_setopt($curl, CURLOPT_POSTFIELDS, $data);			 					
         break;
      default:
         if ($data)
            $url = sprintf("%s?%s", $url, http_build_query($data));
   }
   ## OPTIONS:
   curl_setopt($curl, CURLOPT_URL, $url);
   //curl_setopt($ch, CURLOPT_PORT, 443);
   curl_setopt($curl, CURLOPT_HTTPHEADER, array(
      'Content-Type: application/x-www-form-urlencoded',
      // 'Authorization : Bearer d5f2d9a0-becb-407b-876f-c244d1b339aa'
   ));
   curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
   curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
   $result = curl_exec($curl);
   $statusCode = curl_getinfo($curl);
   // print_r($statusCode);
   // echo "</br>RESULT</br>";
   // print_r($result);exit;

   if(!$result){
      echo $line = date('Y-m-d H:i:s') . " - ". $msg."\n";
      file_put_contents('AQI_LOG.log', $line . PHP_EOL, FILE_APPEND);
   }
   curl_close($curl);
   return $result;
}