<?php

defined('BASEPATH') or exit('Not direct script access allowed');
class InventaryManagement extends CI_Controller {

    public function __construct(){
		parent:: __Construct();
		if(!$this->session->userdata('cv_user_id')){
			redirect('login');
		}
		isUserLoggedIn();
	}

    public function index(){
        $data['agencies'] =  $this->CommonMdl->getResult('tbl_agency',$clms='*',$whr='',array('col_name'=>'agency_id','order'=>'desc'));
        $this->load->view('inventary_Management',$data);
    }
}
