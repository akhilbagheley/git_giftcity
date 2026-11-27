<?php

use Mpdf\Tag\Em;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

defined('BASEPATH') or exit('Not direct script access allowed');

class SystemMasters extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        
        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }
        isUserLoggedIn();
        $this->load->model('CustomMdl');
    }

    public function FinanceDistributionType($editId = 0)
    {
        $data['stage'] = $this->CommonMdl->getResult('tbl_finance_distribution_type', $clms = '*', $whr = '', array('col_name' => 'name', 'order' => 'asc'));
        if ($editId != 0) {
            $data['edit'] = $this->CommonMdl->getRow('tbl_finance_distribution_type', '*', array('id' => $editId));
            if (empty($data['edit'])) {
                redirect('SystemMasters/FinanceDistributionType');
            }
        }
       
        $this->load->view('system-masters/FinanceDistributionType', $data);
    }

    public function insertAndUpdateFinanceDistributionType($stage_id = 0)
    {
        $message = '';
        
        if (isset($_POST['edit_id']) && !empty($_POST['edit_id'])) {
            // --- UPDATE SECTION ---
            $existing_stage = $this->CommonMdl->getRow('tbl_finance_distribution_type', '*', array('name' => trim($this->input->post('name')), 'id !=' => $this->input->post('edit_id')));
            
            if (empty($existing_stage)) {
                $data = array(
                    'name' => trim($this->input->post('name')),
                    'status' => $this->input->post('status'),
                    'updated_date' => date("Y-m-d H:i:s"), // Database table schema ke mutabik updated_date use kiya
                    'updated_by' => $this->session->userdata('cv_user_id')
                );

                $response = $this->CommonMdl->updateData($data, array('id' => $this->input->post('edit_id')), 'tbl_finance_distribution_type');
                
                $message = 'Finance distribution type updated successfully.';
                $this->session->set_flashdata('is_error', 0);
            } else {
                $message = 'Finance distribution type name already exists.';
                $this->session->set_flashdata('name', $this->input->post('name'));
                $this->session->set_flashdata('is_error', 1);
            }
            
        } else {
            // --- INSERT SECTION ---
            $existing_stage = $this->CommonMdl->getRow('tbl_finance_distribution_type', '*', array('name' => trim($this->input->post('name'))));
            
            if (empty($existing_stage)) {
                $data = array(
                    'name' => trim($this->input->post('name')),
                    'status' => $this->input->post('status'),
                    'created_by' => $this->session->userdata('cv_user_id'), // Schema tracking fields match kiye
                    'created_date' => date("Y-m-d H:i:s")
                );

                $response = $this->CommonMdl->insertRow($data, 'tbl_finance_distribution_type');
                
                $message = 'Finance distribution type added successfully.';
                $this->session->set_flashdata('is_error', 0);
            } else {
                $message = 'Finance distribution type name already exists.';
                $this->session->set_flashdata('name', $this->input->post('name'));
                $this->session->set_flashdata('is_error', 1);
            }
        }

        $this->session->set_flashdata('message', $message);
        
        // redirect route spelling fixed: SystemMasters
        redirect('SystemMasters/FinanceDistributionType');
    }
}