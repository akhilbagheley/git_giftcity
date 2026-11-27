<?php

use Mpdf\Tag\Em;

defined('BASEPATH') or exit('Not direct script access allowed');

class Auth extends MY_Controller{

    public function __construct(){
        parent::__Construct(); 
        $this->load->model('CustomMdl');
    }
    
    public function authenticator(){
        if($this->uri->segment(3) && $this->uri->segment(3)!=''){
            $user_email=decrypt($this->uri->segment(3));
            $userdata = $this->CommonMdl->getRow('tbl_user','*',array('user_email'=>$user_email, 'user_type'=>'cv','user_delete_status'=>'no'));

            if (!empty($userdata) && $userdata->user_status==1){

                $userdataAgency = $this->CommonMdl->getRow('tbl_agency','*',array('agency_id'=>$userdata->agency_id));

                $this->session->set_userdata(array('newcv_user_id' => $userdata->user_id, 'cv_user_id' => $userdata->user_id,'cv_user_type' => $userdata->user_type,'cv_user_full_name' => $userdata->user_full_name,'cv_user_name' => $userdata->user_name,'cv_user_mobile' => $userdata->user_mobile,'cv_user_email' => $userdata->user_email,'cv_user_designation'=>$userdata->user_designation,'cv_agency_id' => $userdata->agency_id,'cv_agency_role_id' => $userdataAgency->agency_role_id,'cv_tts_role_id'=>$userdata->tts_role_id,
                'cv_user_last_login' => $userdata->login_time,
                ));
                
                $this->CommonMdl->updateData(['login_time' => date('Y-m-d H:i:s'), 'is_login' => 'yes'],['user_id' => $userdata->user_id], 'tbl_user' );

                $ua = $this->input->server('HTTP_USER_AGENT');
                $ip = $this->get_client_ip();
                $ua = $this->input->server('HTTP_USER_AGENT');
                $parsedUA = $this->parse_user_agent($ua);
                $geo = $this->get_geo_by_ip($ip);
                $updatedData['ip']=$ip;
                $updatedData['platform']=(!empty($parsedUA) && isset($parsedUA['platform']) && isset($parsedUA['browser']))?$parsedUA['platform']:'';
                $updatedData['browser']=(!empty($parsedUA) && isset($parsedUA['platform']) && isset($parsedUA['browser']))?$parsedUA['browser']:'';
                $updatedData['version']=(!empty($parsedUA) && isset($parsedUA['platform']) && isset($parsedUA['browser']))?$parsedUA['version']:'';
                $updatedData['regionName']=(!empty($geo) && isset($geo['regionName']) && isset($geo['country']))?$geo['regionName']:'';
                $updatedData['country']=(!empty($geo) && isset($geo['regionName']) && isset($geo['country']))?$geo['country']:'';
                $updatedData['isp']=(!empty($geo) && isset($geo['isp']) && isset($geo['country']))?$geo['isp']:'';
                // $updatedData['query']=(!empty($geo) && isset($geo['query']) && isset($geo['country']))?$geo['query']:'';
                $updatedData['created_on']=date('Y-m-d H:i:s ');
              
                $this->CommonMdl->insertRow($updatedData, 'tbl_cm_dashobard_api_hit');

                redirect('CMdashboard');

            }else{
                echo "authentication failed !!";
                die;
            }
        }else{
            echo "Invalid Request";
            die;
        }
    }
    
    public function parse_user_agent($ua) {
        $data = [
            'user_agent' => $ua,
            'platform'   => 'Unknown',
            'browser'    => 'Unknown',
            'version'    => ''
        ];

        // platform
        if (preg_match('/linux/i', $ua)) $data['platform'] = 'Linux';
        elseif (preg_match('/macintosh|mac os x/i', $ua)) $data['platform'] = 'Mac';
        elseif (preg_match('/windows|win32/i', $ua)) $data['platform'] = 'Windows';

        // browser & version (very simplified)
        if (preg_match('/MSIE/i', $ua) && !preg_match('/Opera/i', $ua)) {
            $data['browser'] = 'Internet Explorer';
            preg_match('/MSIE ([0-9.]+)/i', $ua, $m);
            $data['version'] = $m[1] ?? '';
        } elseif (preg_match('/Firefox/i', $ua)) {
            $data['browser'] = 'Firefox';
            preg_match('/Firefox\/([0-9.]+)/i', $ua, $m);
            $data['version'] = $m[1] ?? '';
        } elseif (preg_match('/Chrome/i', $ua)) {
            $data['browser'] = 'Chrome';
            preg_match('/Chrome\/([0-9.]+)/i', $ua, $m);
            $data['version'] = $m[1] ?? '';
        } elseif (preg_match('/Safari/i', $ua)) {
            $data['browser'] = 'Safari';
            preg_match('/Version\/([0-9.]+)/i', $ua, $m);
            $data['version'] = $m[1] ?? '';
        } elseif (preg_match('/Opera/i', $ua)) {
            $data['browser'] = 'Opera';
            preg_match('/Opera\/([0-9.]+)/i', $ua, $m);
            $data['version'] = $m[1] ?? '';
        }

        return $data;
    }
    public function get_geo_by_ip($ip) {
        $url = "http://ip-api.com/json/{$ip}?fields=status,country,regionName,city,zip,lat,lon,isp,query";
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        $resp = curl_exec($ch);
        curl_close($ch);

        if (!$resp) return null;
        $data = json_decode($resp, true);
        if (!empty($data) && isset($data['status']) && $data['status'] === 'success') {
            return $data;
        }
        return null;
    }
    public function get_client_ip() {
       
        $keys = [
            'HTTP_CLIENT_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_FORWARDED',
            'HTTP_X_CLUSTER_CLIENT_IP',
            'HTTP_FORWARDED_FOR',
            'HTTP_FORWARDED',
            'REMOTE_ADDR'
        ];

        foreach ($keys as $key) {
            if (!empty($_SERVER[$key])) {
                $ipList = explode(',', $_SERVER[$key]); 
                foreach ($ipList as $ip) {
                    $ip = trim($ip);
                    if (filter_var($ip, FILTER_VALIDATE_IP,
                        FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                        return $ip;
                    }
                }
            }
        }
        return isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '0.0.0.0';
    }
}

//Meeting function end here