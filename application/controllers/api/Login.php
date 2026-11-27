<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require(APPPATH.'/libraries/REST_Controller.php');


class Login extends REST_Controller {
	
	private $__queryStatus = FALSE;
	
	
	
	public function __construct(){
		parent::__construct();
		 $this->load->library('form_validation');
		//$this->load->model(array('api/LoginModal'));
	}//end constructor

	public function index(){		
		show_404();
	}//end index function



	public function user_login_post(){
        $resp=array('status'=>0,'message'=>'Something went wrong please try again','result'=>(object) array());
		 // echo "user_login reached"; die;
		   //  print_data($_POST);
			$username = $this->input->post('username');
			$user_password = md5($this->input->post('password'));
			//Server Side validation
			$data = array('success'=> false, 'message' => array());
			$this->form_validation->set_rules('username', 'Username', 'trim|required');
			$this->form_validation->set_rules('password', 'Password', 'trim|required');
			$this->form_validation->set_error_delimiters('','');
			if($this->form_validation->run() == FALSE){
			 foreach($_POST as $key => $val){
			  $data['message'][$key] = form_error($key);
			}
			 $resp=array('status'=>0,'message'=>'Invalid Login Details','result'=>(object)$data);

		  }
		  //End Server side validation
		  else{

			$userdata = $this->CommonMdl->getRow('tbl_user','*',array('user_name'=>$username,'user_password'=>$user_password, 'user_type'=>'cv','user_delete_status'=>'no'));

			//print_data($userdata);
			if (!empty($userdata) && $userdata->user_status==1){
			 $userdataAgency = $this->CommonMdl->getRow('tbl_agency','*',array('agency_id'=>$userdata->agency_id));
			 $this->session->set_userdata(array('newcv_user_id' => $userdata->user_id, 'cv_user_id' => $userdata->user_id,'cv_user_type' => $userdata->user_type,'cv_user_full_name' => $userdata->user_full_name,'cv_user_name' => $userdata->user_name,'cv_user_mobile' => $userdata->user_mobile,'cv_user_email' => $userdata->user_email,'cv_user_designation'=>$userdata->user_designation,'cv_agency_id' => $userdata->agency_id,'cv_agency_role_id' => $userdataAgency->agency_role_id,'cv_tts_role_id'=>$userdata->tts_role_id));
			 $UserLoginData =  array('newcv_user_id' => $userdata->user_id, 'cv_user_id' => $userdata->user_id,'cv_user_type' => $userdata->user_type,'cv_user_full_name' => $userdata->user_full_name,'cv_user_name' => $userdata->user_name,'cv_user_mobile' => $userdata->user_mobile,'cv_user_email' => $userdata->user_email,'cv_user_designation'=>$userdata->user_designation,'cv_agency_id' => $userdata->agency_id,'cv_agency_role_id' => $userdataAgency->agency_role_id,'cv_tts_role_id'=>$userdata->tts_role_id,'LoginBy'=>'MobileApp');
			 $this->CommonMdl->updateData(['login_time' => date('Y-m-d H:i:s'), 'is_login' => 'yes'],['user_id' => $userdata->user_id], 'tbl_user' );
			 $userName = encrypt($userdata->user_name);
			 $redirectUrl = base_url('RedirectByApp/SessionSetByAPP/'.$userName);
			  $resp=array('status'=>1,'message'=>'success',
			              'result'=>(object)$UserLoginData,
			              'afterLoginUrl'=>$redirectUrl);
			}
			else{
			 $resp = array('status'=>0,'message'=>'Faild','result'=>(object)array());
		   }
		 }
		$this->response($resp, 200);	
	}



	public function user_data_get(){

	  $resp=array('status'=>0,'message'=>'Something went wrong please try again','result'=>(object) array());
		 // echo "user_login reached"; die;
		    // print_data($_GET);

			 $id = $_GET['id'];

		   $userdataAgency = $this->CommonMdl->getRow('tbl_agency','*',array('agency_id'=>$id));

		   if(!empty( $userdataAgency)){
			   $resp = array('status'=>1,'message'=>'Success','result'=>(object)$userdataAgency);

		   }else{
			 $resp = array('status'=>0,'message'=>'Faild','result'=>(object)$userdataAgency);

		   }



		   

		   $this->response($resp, 200);
		


	}


	

}//end class User