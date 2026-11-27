<?php
defined('BASEPATH') or exit('Not direct script access allowed');
class  projectDelayMonitring extends MY_Controller
{
	public function __construct()
	{
		parent::__Construct();
		if (!$this->session->userdata('cv_user_id')) {
			redirect('login');
		}
		$this->load->model('CustomMdl');
		$this->load->model('CommonMdl');
		isUserLoggedIn();
		$this->load->library('form_validation');
		$this->load->library('upload');
	}


     public function index()	{
        $data=array();
      //  $data =  $this->loadDocumentData('',6);
        $data['department_list'] = $this->CommonMdl->getUsersDepartment();
        $data['project_list'] = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));

		$this->load->view('project-delay-monitoring/index', $data);
	}

    



		





}
 //Meeting function end here