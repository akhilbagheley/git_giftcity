<?php
defined('BASEPATH') or exit('Not direct script access allowed');
class Apppages extends MY_Controller
{

    public function __construct()
    {

        parent::__Construct();

        $this->load->model('CustomMdl');
    }

    public function index()
    {
        $data['title'] = 'Progress Summary';
        $this->load->view('app-pages/index', $data);
    }

   
}
