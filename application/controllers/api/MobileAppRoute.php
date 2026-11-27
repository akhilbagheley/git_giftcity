<?php
defined('BASEPATH') or exit('No direct script access allowed');

require(APPPATH . '/libraries/REST_Controller.php');


class MobileAppRoute extends REST_Controller
{

    private $__queryStatus = FALSE;



    public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('CustomMdl');
        $this->load->model('CommonMdl');
        //$this->load->model(array('api/LoginModal'));
    } //end constructor

    public function index()
    {
        show_404();
    } //end index function


    public function appRoute_post()
    {
        $resp = array('status' => 0, 'message' => 'Something went wrong please try again', 'result' => (object) array());
         $data = array();
        $AppVersion = $this->input->post('AppVersion');
        $deviceType = $this->input->post('deviceType');
        if(empty($AppVersion) && empty($deviceType)){
             $resp = array('status' => 0, 'message' => 'Please Try Again', 'result' => (object) $data);
             $this->response($resp, 200);

        }
         $dbRealseVersion = $this->CommonMdl->getRow('tbl_mobile_manage');

        if($deviceType=='ANDROID' && (isset($dbRealseVersion->relase_android_version) && $AppVersion==$dbRealseVersion->relase_android_version)){

       
        $data['base_url'] = 'https://simhasthpmis.in';
        $data['AppType'] = 'ANDROID';
         $resp = array('status' => 1, 'message' => 'Success', 'result' => (object) $data);
        }else if($deviceType=='IOS' && (isset($dbRealseVersion->relase_ios_version) && $AppVersion==$dbRealseVersion->relase_ios_version)){
        $data['base_url'] = 'https://simhasthpmis.in';
         $data['AppType'] = 'IOS';
        $resp = array('status' => 1, 'message' => 'Success', 'result' => (object) $data);
        }else{
         $data['base_url'] = 'https://www.simhasthpmis.mp.gov.in';
         $resp = array('status' => 1, 'message' => 'Success', 'result' => (object) $data);

        } 

        $this->response($resp, 200);
    }
}
