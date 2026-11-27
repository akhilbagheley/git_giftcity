<?php

defined('BASEPATH') or exit('No direct script access allowed');

class DeveloperLeadProject extends MY_Controller
{
    public function __construct(){
        parent::__construct();
        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }
        isUserLoggedIn();
    }

    public function index(){
        $this->load->view('developer_lead_project/index');
    }
}
