<?php

defined('BASEPATH') oR exit('Not direct script access allowed');

class  Login extends CI_Controller{

  public function __construct(){

    parent:: __Construct();
    $this->load->library('form_validation');

  }

  public function index(){
   // echo "string"; die;
    if($this->session->userdata('cv_user_id')){
      redirect('dashboard');
    }

    $this->load->view('tts/LoginView');

  }

  public function user_login(){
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
    echo json_encode($data);
    exit;

  }
  //End Server side validation
  else{

    $userdata = $this->CommonMdl->getRow('tbl_user','*',array('user_name'=>$username,'user_password'=>$user_password, 'user_type'=>'tts','user_delete_status'=>'no'));

    //print_data($userdata);
    if (!empty($userdata) && $userdata->user_status==1 ){
      $this->session->set_userdata(array('cv_user_id' => $userdata->user_id,'cv_user_type' => $userdata->user_type,'cv_user_full_name' => $userdata->user_full_name,'cv_user_name' => $userdata->user_name,'cv_user_mobile' => $userdata->user_mobile,'cv_user_email' => $userdata->user_email,'cv_user_designation'=>$userdata->user_designation,'cv_agency_id' => $userdata->agency_id,'cv_tts_role_id'=>$userdata->tts_role_id));
      if(!empty($this->input->post('remember')))
      {
        setcookie('username',$username, time() + (86400 * 30), "/");
        setcookie('password',$this->input->post('password'), time() + (86400 * 30), "/");
      }
    //print_r($_SESSION);die();
      echo json_encode(['status'=>1, 'message' => 'success']);
      exit;
    }

    else if(!empty($userdata) && $userdata->user_status==0){
      echo json_encode(['status'=>2, 'message' => 'success']);
      exit;

    }

    else{

     echo json_encode(['status'=>0, 'message' => 'try again']);
     exit;

   }
 }
}

public function logout(){

  $this->session->unset_userdata('cv_user_id');
  $this->session->unset_userdata('cv_user_email');
  $this->session->unset_userdata('cv_user_mobile');
  $this->session->unset_userdata('cv_user_full_name');
  $this->session->unset_userdata('cv_usr_role');
  $this->session->unset_userdata('cv_agency_id');
  $this->session->unset_userdata('cv_user_type');
  redirect('login');

}


} 



