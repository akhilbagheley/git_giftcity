<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ProjectMapCategory extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }
        isUserLoggedIn();
        $this->load->model('CommonMdl');
    }

    public function index($editMappingId = 0)
    {
        // 1. Fetch All Active Projects for Dropdown
        $data['projects'] = $this->CommonMdl->getResult('tbl_project', 'project_id, project_title', array('project_status' => 1,'is_deleted' => 0), array('col_name' => 'project_title', 'order' => 'asc'));

        // 2. Fetch All Audit Categories for Dropdown
        $data['categories'] = $this->CommonMdl->getResult('tbl_quality_audit_category', '*', array('status' => 1), array('col_name' => 'name', 'order' => 'asc'));

        // 3. JOIN Query to fetch Mapping List
        $this->db->select('pac.id as mapping_id, pac.category_id, pac.project_id, pac.status, qac.name as category_name, p.project_title');
        $this->db->from('tbl_project_quality_audit_category pac');
        $this->db->join('tbl_project p', 'p.project_id = pac.project_id', 'inner');
        $this->db->join('tbl_quality_audit_category qac', 'qac.id = pac.category_id', 'inner');
        $this->db->order_by('pac.id', 'DESC');
        $data['mapping_list'] = $this->db->get()->result();



        $data['selected_project_ids'] = array();

        // 4. Edit Mode Handling
        if ($editMappingId != 0) {
            $data['edit'] = $this->CommonMdl->getRow('tbl_project_quality_audit_category', '*', array('id' => $editMappingId));
            if (!empty($data['edit'])) {
                $data['selected_project_ids'] = array($data['edit']->project_id);
            }
        }

        $this->load->view('portal-master/project-map-category/index', $data);
    }

    public function saveMapping()
    {
        $mapping_id  = $this->input->post('edit_id');
        $category_id = $this->input->post('category_id');
        $project_ids = $this->input->post('project_ids'); // Array from Select2 Multiple

        if (!empty($category_id) && !empty($project_ids)) {

            if (!empty($mapping_id)) {
                // --- EDIT / UPDATE SINGLE MAPPING ---
                $update_data = array(
                    'category_id'  => $category_id,
                    'project_id'   => is_array($project_ids) ? $project_ids[0] : $project_ids,
                    'status'       => $this->input->post('status'),
                    'updated_by'   => $this->session->userdata('cv_user_id'),
                    'updated_date' => date('Y-m-d H:i:s')
                );
                $this->CommonMdl->updateData($update_data, array('id' => $mapping_id), 'tbl_project_quality_audit_category');

                $this->session->set_flashdata('message', 'Project Audit Category Mapping updated successfully.');
            } else {
                // --- INSERT NEW MAPPINGS (Multiple Projects Supported) ---
                foreach ($project_ids as $p_id) {
                    // Check if already mapped to prevent duplicate entries
                    $existing = $this->CommonMdl->getRow('tbl_project_quality_audit_category', 'id', array('category_id' => $category_id, 'project_id' => $p_id));

                    if (empty($existing)) {
                        $insert_data = array(
                            'category_id'  => $category_id,
                            'project_id'   => $p_id,
                            'status'       => $this->input->post('status') ? $this->input->post('status') : 1,
                            'created_by'   => $this->session->userdata('cv_user_id'),
                            'created_date' => date('Y-m-d H:i:s')
                        );
                        $this->CommonMdl->insertRow($insert_data, 'tbl_project_quality_audit_category');
                    }
                }
                $this->session->set_flashdata('message', 'Project Audit Category Mapping saved successfully.');
            }

            $this->session->set_flashdata('is_error', 0);
        } else {
            $this->session->set_flashdata('is_error', 1);
            $this->session->set_flashdata('message', 'Please select Category and at least one Project.');
        }

        redirect('PortalMaster/ProjectMapCategory');
    }


    public function deleteMappingAjax()
    {
        $id = $this->input->post('id');

        if (!empty($id)) {
            $deleted = $this->CommonMdl->deleteRecord('tbl_project_quality_audit_category', array('id' => $id));
            if ($deleted) {
                echo json_encode([
                    'status'   => 'success',
                    'message'  => 'Mapping deleted successfully.',
                    'csrfHash' => $this->security->get_csrf_hash()
                ]);
                return;
            }
        }

        echo json_encode([
            'status'   => 'error',
            'message'  => 'Something went wrong while deleting.',
            'csrfHash' => $this->security->get_csrf_hash()
        ]);
    }
}
