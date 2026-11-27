<?php

use Mpdf\Tag\Em;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

defined('BASEPATH') or exit('Not direct script access allowed');

class QualityAuditCategory extends MY_Controller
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

    public function index($editId = 0)
    {
        // Category List Fetch
        $data['categories'] = $this->CommonMdl->getResult('tbl_quality_audit_category', $clms = '*', $whr = '', array('col_name' => 'name', 'order' => 'asc'));
        
        // Fetch Steps for each category to show in list table
        if (!empty($data['categories'])) {
            foreach ($data['categories'] as &$cat) {
                $cat->steps = $this->CommonMdl->getResult('tbl_quality_audit_cat_step', '*', array('category_id' => $cat->id), array('col_name' => 'stage_number', 'order' => 'asc'));
            }
        }

        if ($editId != 0) {
            $data['edit'] = $this->CommonMdl->getRow('tbl_quality_audit_category', '*', array('id' => $editId));
            if (empty($data['edit'])) {
                redirect('PortalMaster/QualityAuditCategory');
            }
            // Fetch steps for edit mode
            $data['edit_steps'] = $this->CommonMdl->getResult('tbl_quality_audit_cat_step', '*', array('category_id' => $editId), array('col_name' => 'stage_number', 'order' => 'asc'));
        }
       
        $this->load->view('portal-master/quality-audit-category/index', $data);
    }

    public function insertAndUpdateQualityAuditCategory()
    {
        $message = '';
        
        if (isset($_POST['edit_id']) && !empty($_POST['edit_id'])) {
            $edit_id = $this->input->post('edit_id');
            
            // Duplicate Name Check
            $existing = $this->CommonMdl->getRow('tbl_quality_audit_category', '*', array('name' => trim($this->input->post('name')), 'id !=' => $edit_id));
            
            if (empty($existing)) {
                // Update Primary Table
                $data = array(
                    'name'         => trim($this->input->post('name')),
                    'status'       => $this->input->post('status'),
                    'updated_date' => date("Y-m-d H:i:s"),
                    'updated_by'   => $this->session->userdata('cv_user_id')
                );

                $this->CommonMdl->updateData($data, array('id' => $edit_id), 'tbl_quality_audit_category');
                
                // Secondary Table Steps Handling (WITHOUT DELETE-ALL)
                $step_ids   = $this->input->post('step_id');   // Existing Row Primary Keys
                $step_names = $this->input->post('step_name');
                $remarks    = $this->input->post('remark');

                $submitted_step_ids = array();

                if (!empty($step_names)) {
                    foreach ($step_names as $key => $s_name) {
                        if (trim($s_name) !== '') {
                            $s_id = isset($step_ids[$key]) ? $step_ids[$key] : 0;

                            if ($s_id > 0) {
                                // --- UPDATE EXISTING STEP ---
                                $update_step = array(
                                    'stage_number' => ($key + 1),
                                    'step_name'    => trim($s_name),
                                    'remark'       => isset($remarks[$key]) ? trim($remarks[$key]) : ''
                                );
                                $this->CommonMdl->updateData($update_step, array('id' => $s_id, 'category_id' => $edit_id), 'tbl_quality_audit_cat_step');
                                $submitted_step_ids[] = $s_id;
                            } else {
                                // --- INSERT NEWLY ADDED STEP ---
                                $insert_step = array(
                                    'category_id'  => $edit_id,
                                    'stage_number' => ($key + 1),
                                    'step_name'    => trim($s_name),
                                    'remark'       => isset($remarks[$key]) ? trim($remarks[$key]) : '',
                                    'status'       => 1,
                                    'created_by'   => $this->session->userdata('cv_user_id'),
                                    'created_date' => date("Y-m-d H:i:s")
                                );
                                $new_step_id = $this->CommonMdl->insertRow($insert_step, 'tbl_quality_audit_cat_step');
                                if ($new_step_id) {
                                    $submitted_step_ids[] = $new_step_id;
                                }
                            }
                        }
                    }
                }

                // Agar UI par koi row trash icon se remove ki gayi ho tabhi sirf woh specific row remove hogi
                if (!empty($submitted_step_ids)) {
                    $this->db->where('category_id', $edit_id);
                    $this->db->where_not_in('id', $submitted_step_ids);
                    $this->db->delete('tbl_quality_audit_cat_step');
                }

                $message = 'Quality Audit Category updated successfully.';
                $this->session->set_flashdata('is_error', 0);
            } else {
                $message = 'Quality Audit Category name already exists.';
                $this->session->set_flashdata('name', $this->input->post('name'));
                $this->session->set_flashdata('is_error', 1);
            }
            
        } else {
            // --- INSERT SECTION ---
            $existing = $this->CommonMdl->getRow('tbl_quality_audit_category', '*', array('name' => trim($this->input->post('name'))));
            
            if (empty($existing)) {
                $data = array(
                    'name'         => trim($this->input->post('name')),
                    'status'       => $this->input->post('status'),
                    'created_by'   => $this->session->userdata('cv_user_id'),
                    'created_date' => date("Y-m-d H:i:s")
                );

                $category_id = $this->CommonMdl->insertRow($data, 'tbl_quality_audit_category');

                // Secondary Table Steps Insertion
                $step_names = $this->input->post('step_name');
                $remarks    = $this->input->post('remark');

                if (!empty($step_names) && $category_id) {
                    foreach ($step_names as $key => $s_name) {
                        if (trim($s_name) !== '') {
                            $step_data = array(
                                'category_id'  => $category_id,
                                'stage_number' => ($key + 1),
                                'step_name'    => trim($s_name),
                                'remark'       => isset($remarks[$key]) ? trim($remarks[$key]) : '',
                                'status'       => 1,
                                'created_by'   => $this->session->userdata('cv_user_id'),
                                'created_date' => date("Y-m-d H:i:s")
                            );
                            $this->CommonMdl->insertRow($step_data, 'tbl_quality_audit_cat_step');
                        }
                    }
                }

                $message = 'Quality Audit Category added successfully.';
                $this->session->set_flashdata('is_error', 0);
            } else {
                $message = 'Quality Audit Category name already exists.';
                $this->session->set_flashdata('name', $this->input->post('name'));
                $this->session->set_flashdata('is_error', 1);
            }
        }

        $this->session->set_flashdata('message', $message);
        redirect('PortalMaster/QualityAuditCategory');
    }
}