<?php
defined('BASEPATH') or exit('Not direct script access allowed');

class  Adminmaster extends MY_Controller
{

	public function __construct()
	{
		parent::__Construct();
		if (!$this->session->userdata('cv_user_id')) {
			redirect('login');
		}
		isUserLoggedIn();
		$this->load->model('CustomMdl');
	}


    public function index(){ 
            $data = [];
       		$this->load->view('admin-masters/index', $data);


            $data['title'] = 'Add New Project';
            // Body page ka path jo sirf form content contain karta ho
            $data['main_content'] = 'admin-masters/index'; 
            
            // Sab kuch master layout ke through load hoga
            $this->load->view('layout/master-layout', $data);


    }





}