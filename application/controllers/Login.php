<?php

defined('BASEPATH') oR exit('Not direct script access allowed');

class  Login extends MY_Controller{

  public function __construct(){

    parent:: __Construct();
    $this->load->library('form_validation');
   // $this->load->library('encryption');

  }
	public function doc_view(){
		$this->load->view('docView');
	}

  public function index(){
  
    if($this->session->userdata('cv_user_id')){
      redirect(getLandingPage());
      // print_data();
    }

    $this->load->view('LoginView');

  }

  public function user_login(){
    // echo "user_login reached"; die;
   //  print_data($_POST);

    $this->load->library('encryption');

    $username = $this->input->post('username');
   
   
    $landingPage='';
    //Server Side validation
    $data = array('success'=> false, 'message' => array());
    $this->form_validation->set_rules('username', 'Username', 'trim|required');
    $this->form_validation->set_rules('password', 'Password', 'trim|required');
    $this->form_validation->set_error_delimiters('','');
      if($this->form_validation->run() == FALSE){
      foreach($_POST as $key => $val){
        $data['message'][$key] = form_error($key);
      }
      echo json_encode($data);
      exit;

    }
    //End Server side validation
    else{

   $plainPassword = $this->cryptoJsAesDecrypt('SIMHASTH@2025', $this->input->post('password'));
    $user_password = md5($plainPassword);


   // $userdata = $this->CommonMdl->getRow('tbl_user','*',array('user_name'=>$username,'user_password'=>$user_password, 'user_type'=>'cv','user_delete_status'=>'no'));
    $userdata = $this->CommonMdl->getRow('tbl_user','*',array('user_name'=>$username,'user_password'=>$user_password, 'user_type'=>'cv','user_delete_status'=>'no'));

  //  print_data($userdata);
    if (!empty($userdata) && $userdata->user_status==1){

      $userdataAgency = $this->CommonMdl->getRow('tbl_agency','*',array('agency_id'=>$userdata->agency_id));

      $this->session->set_userdata(array('newcv_user_id' => $userdata->user_id, 'cv_user_id' => $userdata->user_id,'cv_user_type' => $userdata->user_type,'cv_user_full_name' => $userdata->user_full_name,'cv_user_name' => $userdata->user_name,'cv_user_mobile' => $userdata->user_mobile,'cv_user_email' => $userdata->user_email,'cv_user_designation'=>$userdata->user_designation,'cv_agency_id' => $userdata->agency_id,'cv_agency_role_id' => $userdataAgency->agency_role_id,'cv_tts_role_id'=>$userdata->tts_role_id,
      'cv_user_last_login' => $userdata->login_time,'is_mobile_updated' => $userdata->is_mobile_updated,'LoginBy'=>'WebView'
     ));
    
      $this->CommonMdl->updateData(['login_time' => date('Y-m-d H:i:s'), 'is_login' => 'yes'],['user_id' => $userdata->user_id], 'tbl_user' );
      //print_r($this->session->userdata());exit;
      if(!empty($this->input->post('remember')))
      {
        setcookie('username',$username, time() + (86400 * 30), "/");
        setcookie('password',$this->input->post('password'), time() + (86400 * 30), "/");
      }

      // $ua = $this->input->server('HTTP_USER_AGENT');
      // $ip = $this->get_client_ip();
      // $parsedUA = $this->parse_user_agent($ua);
      // $geo = $this->get_geo_by_ip($ip);
      // $updatedData['user_id']=$userdata->user_id;
      // $updatedData['ip']=$ip;
      // $updatedData['platform']=(!empty($parsedUA) && isset($parsedUA['platform']) && isset($parsedUA['browser']))?$parsedUA['platform']:'';
      // $updatedData['browser']=(!empty($parsedUA) && isset($parsedUA['platform']) && isset($parsedUA['browser']))?$parsedUA['browser']:'';
      // $updatedData['version']=(!empty($parsedUA) && isset($parsedUA['platform']) && isset($parsedUA['browser']))?$parsedUA['version']:'';
      // $updatedData['regionName']=(!empty($geo) && isset($geo['regionName']) && isset($geo['country']))?$geo['regionName']:'';
      // $updatedData['country']=(!empty($geo) && isset($geo['regionName']) && isset($geo['country']))?$geo['country']:'';
      // $updatedData['isp']=(!empty($geo) && isset($geo['isp']) && isset($geo['country']))?$geo['isp']:'';
      // $updatedData['created_on']=date('Y-m-d H:i:s ');
      // $this->CommonMdl->insertRow($updatedData, 'tbl_login_history');
      //print_r($_SESSION);die();
      $landingPage = getLandingPage();
      echo json_encode(['status'=>1, 'message' => 'success','landingPage'=>$landingPage]);
      exit;
    }

    else if(!empty($userdata) && $userdata->user_status==0){
      echo json_encode(['status'=>2, 'message' => 'success','landingPage'=>$landingPage]);
      exit;

    }

    else{

     echo json_encode(['status'=>0, 'message' => 'try again','landingPage'=>$landingPage]);
     exit;

   }
 }
}

public function logout(){

  $this->CommonMdl->updateData(['login_time' => date('Y-m-d H:i:s', strtotime('1970-01-01')), 'is_login' => 'no'],['user_id' => $this->session->userdata('cv_user_id')], 'tbl_user' );
  $this->session->unset_userdata('cv_user_id');
  $this->session->unset_userdata('cv_user_email');
  $this->session->unset_userdata('cv_user_mobile');
  $this->session->unset_userdata('cv_user_full_name');
  $this->session->unset_userdata('cv_usr_role');
  $this->session->unset_userdata('cv_agency_id');
  $this->session->unset_userdata('cv_user_type');
  $this->session->unset_userdata('newcv_user_id');

  redirect('login');

}
## create by Natwar sharma
	// public function getSBMAPIData(){
	// 	$curl = curl_init();
	// 	curl_setopt_array($curl, array(
	// 		CURLOPT_URL => 'https://admin.sbmurban.org/api/v1/websiteapi/websiteapi/dashbaord_api',
	// 		CURLOPT_RETURNTRANSFER => true,
	// 		CURLOPT_ENCODING => '',
	// 		CURLOPT_MAXREDIRS => 10,
	// 		CURLOPT_TIMEOUT => 0,
	// 		CURLOPT_FOLLOWLOCATION => true,
	// 		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	// 		CURLOPT_CUSTOMREQUEST => 'GET',
	// 		CURLOPT_HTTPHEADER => array(
	// 			'Content-Type: application/json'
	// 		),
	// 	));
	// 	$response = curl_exec($curl);
	// 	curl_close($curl);
	// 	header('Content-Type: application/json; charset=utf-8');
	// 	echo $response;
	// 	//return json_decode($response);
	// }
  // public function parse_user_agent($ua) {
  //     $data = [
  //         'user_agent' => $ua,
  //         'platform'   => 'Unknown',
  //         'browser'    => 'Unknown',
  //         'version'    => ''
  //     ];

  //     // platform
  //     if (preg_match('/linux/i', $ua)) $data['platform'] = 'Linux';
  //     elseif (preg_match('/macintosh|mac os x/i', $ua)) $data['platform'] = 'Mac';
  //     elseif (preg_match('/windows|win32/i', $ua)) $data['platform'] = 'Windows';

  //     // browser & version (very simplified)
  //     if (preg_match('/MSIE/i', $ua) && !preg_match('/Opera/i', $ua)) {
  //         $data['browser'] = 'Internet Explorer';
  //         preg_match('/MSIE ([0-9.]+)/i', $ua, $m);
  //         $data['version'] = $m[1] ?? '';
  //     } elseif (preg_match('/Firefox/i', $ua)) {
  //         $data['browser'] = 'Firefox';
  //         preg_match('/Firefox\/([0-9.]+)/i', $ua, $m);
  //         $data['version'] = $m[1] ?? '';
  //     } elseif (preg_match('/Chrome/i', $ua)) {
  //         $data['browser'] = 'Chrome';
  //         preg_match('/Chrome\/([0-9.]+)/i', $ua, $m);
  //         $data['version'] = $m[1] ?? '';
  //     } elseif (preg_match('/Safari/i', $ua)) {
  //         $data['browser'] = 'Safari';
  //         preg_match('/Version\/([0-9.]+)/i', $ua, $m);
  //         $data['version'] = $m[1] ?? '';
  //     } elseif (preg_match('/Opera/i', $ua)) {
  //         $data['browser'] = 'Opera';
  //         preg_match('/Opera\/([0-9.]+)/i', $ua, $m);
  //         $data['version'] = $m[1] ?? '';
  //     }

  //     return $data;
  // }
  // public function get_geo_by_ip($ip) {
  //     $url = "http://ip-api.com/json/{$ip}?fields=status,country,regionName,city,zip,lat,lon,isp,query";
  //     $ch = curl_init($url);
  //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  //     curl_setopt($ch, CURLOPT_TIMEOUT, 5);
  //     $resp = curl_exec($ch);
  //     curl_close($ch);

  //     if (!$resp) return null;
  //     $data = json_decode($resp, true);
  //     if (!empty($data) && isset($data['status']) && $data['status'] === 'success') {
  //         return $data;
  //     }
  //     return null;
  // }
  // public function get_client_ip() {
      
  //     $keys = [
  //         'HTTP_CLIENT_IP',
  //         'HTTP_X_FORWARDED_FOR',
  //         'HTTP_X_FORWARDED',
  //         'HTTP_X_CLUSTER_CLIENT_IP',
  //         'HTTP_FORWARDED_FOR',
  //         'HTTP_FORWARDED',
  //         'REMOTE_ADDR'
  //     ];

  //     foreach ($keys as $key) {
  //         if (!empty($_SERVER[$key])) {
  //             $ipList = explode(',', $_SERVER[$key]); 
  //             foreach ($ipList as $ip) {
  //                 $ip = trim($ip);
  //                 if (filter_var($ip, FILTER_VALIDATE_IP,
  //                     FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
  //                     return $ip;
  //                 }
  //             }
  //         }
  //     }
  //     return isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '0.0.0.0';
  // }


  function cryptoJsAesDecrypt($passphrase, $encrypted)
{
    $data = base64_decode($encrypted);

    if (substr($data, 0, 8) !== "Salted__") {
        return false;
    }

    $salt = substr($data, 8, 8);
    $ciphertext = substr($data, 16);

    $keyIv = '';
    $prev = '';
    while (strlen($keyIv) < 48) {
        $prev = md5($prev . $passphrase . $salt, true);
        $keyIv .= $prev;
    }

    $key = substr($keyIv, 0, 32);
    $iv  = substr($keyIv, 32, 16);

    return openssl_decrypt(
        $ciphertext,
        'AES-256-CBC',
        $key,
        OPENSSL_RAW_DATA,
        $iv
    );
}


} 



