<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ProjectMapAgency extends MY_Controller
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

    public function index()
    {
        if (!$this->_isAdmin()) {
            show_error('You do not have permission to manage project-agency mappings.', 403);
        }

        $data['agencies'] = $this->CommonMdl->getResult(
            'tbl_agency',
            'agency_id, agency_name',
            ['agency_status' => 1],
            ['col_name' => 'agency_name', 'order' => 'asc']
        );
        $data['projects'] = $this->CommonMdl->getResult(
            'tbl_project',
            'project_id, project_title',
            ['project_status' => 1, 'is_deleted' => 0],
            ['col_name' => 'project_title', 'order' => 'asc']
        );

        $this->db->select('pa.project_agency_id AS mapping_id, pa.agency_id, pa.project_id, a.agency_name, p.project_title');
        $this->db->from('tbl_project_agency pa');
        $this->db->join('tbl_agency a', 'a.agency_id = pa.agency_id', 'inner');
        $this->db->join('tbl_project p', 'p.project_id = pa.project_id', 'inner');
        $this->db->order_by('a.agency_name', 'ASC');
        $this->db->order_by('p.project_title', 'ASC');
        $data['mapping_list'] = $this->db->get()->result();

        $this->load->view('portal-master/project-map-agency/index', $data);
    }

    public function saveMapping()
    {
        if (!$this->_isAdmin()) {
            show_error('You do not have permission to manage project-agency mappings.', 403);
        }

        $agencyId = (int)$this->input->post('agency_id');
        $projectIds = array_values(array_unique(array_filter(
            array_map('intval', (array)$this->input->post('project_ids')),
            static function ($id) {
                return $id > 0;
            }
        )));

        $agency = $this->CommonMdl->getRow('tbl_agency', 'agency_id', [
            'agency_id' => $agencyId,
            'agency_status' => 1,
        ]);
        if (empty($agency) || empty($projectIds)) {
            $this->session->set_flashdata('is_error', 1);
            $this->session->set_flashdata('message', 'Select an active agency and at least one project.');
            redirect('PortalMaster/ProjectMapAgency');
            return;
        }

        $validProjects = $this->db
            ->select('project_id')
            ->from('tbl_project')
            ->where_in('project_id', $projectIds)
            ->where('project_status', 1)
            ->where('is_deleted', 0)
            ->get()
            ->result();

        if (count($validProjects) !== count($projectIds)) {
            $this->session->set_flashdata('is_error', 1);
            $this->session->set_flashdata('message', 'One or more selected projects are unavailable. Please select active projects only.');
            redirect('PortalMaster/ProjectMapAgency');
            return;
        }

        $inserted = 0;
        $this->db->trans_begin();
        foreach ($projectIds as $projectId) {
            $exists = $this->db
                ->where('agency_id', $agencyId)
                ->where('project_id', $projectId)
                ->count_all_results('tbl_project_agency') > 0;

            if (!$exists) {
                $this->db->insert('tbl_project_agency', [
                    'agency_id' => $agencyId,
                    'project_id' => $projectId,
                ]);
                $inserted++;
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('is_error', 1);
            $this->session->set_flashdata('message', 'Could not save the project-agency mappings.');
        } else {
            $this->db->trans_commit();
            $this->session->set_flashdata('is_error', 0);
            $this->session->set_flashdata(
                'message',
                $inserted > 0
                    ? $inserted . ' project-agency mapping(s) saved successfully.'
                    : 'All selected projects are already mapped to this agency.'
            );
        }

        redirect('PortalMaster/ProjectMapAgency');
    }

    public function deleteMapping()
    {
        if (!$this->_isAdmin()) {
            show_error('You do not have permission to manage project-agency mappings.', 403);
        }

        $mappingId = (int)$this->input->post('mapping_id');
        if ($mappingId > 0) {
            $this->db->where('project_agency_id', $mappingId)->delete('tbl_project_agency');
            $deleted = $this->db->affected_rows() > 0;
            $this->session->set_flashdata('is_error', $deleted ? 0 : 1);
            $this->session->set_flashdata(
                'message',
                $deleted ? 'Project-agency mapping deleted.' : 'Mapping not found or could not be deleted.'
            );
        } else {
            $this->session->set_flashdata('is_error', 1);
            $this->session->set_flashdata('message', 'Invalid project-agency mapping.');
        }

        redirect('PortalMaster/ProjectMapAgency');
    }

    private function _isAdmin()
    {
        return (int)$this->session->userdata('cv_user_id') === 1;
    }
}
