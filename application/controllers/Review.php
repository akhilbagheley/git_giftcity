<?php

use Mpdf\Tag\Em;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

defined('BASEPATH') or exit('Not direct script access allowed');

class  Review extends MY_Controller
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
        return $this->load->view('ReviewProject');

    }
	
}
