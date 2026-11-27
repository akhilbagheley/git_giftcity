<?php

defined('BASEPATH') or exit('No direct script access allowed');

class DeveloperLeadProject_model extends CI_Model
{
    public function projectExists($projectId)
    {
        return $this->db->where('id', $projectId)->count_all_results('dlp_projects') === 1;
    }

    public function projectCodeExists($projectCode, $excludeProjectId = null)
    {
        $this->db->where('project_code', $projectCode);
        if ($excludeProjectId) {
            $this->db->where('id !=', $excludeProjectId);
        }
        return $this->db->count_all_results('dlp_projects') > 0;
    }

    public function getProject($projectId)
    {
        return $this->db->where('id', $projectId)->get('dlp_projects')->row_array();
    }

    public function getProjects($search = '')
    {
        $this->db->select([
            'id', 'project_code', 'project_name', 'project_category', 'area_type',
            'building_use', 'building_name', 'approval_status', 'updated_at',
        ]);

        if ($search !== '') {
            $this->db
                ->group_start()
                ->like('project_code', $search)
                ->or_like('project_name', $search)
                ->or_like('building_name', $search)
                ->group_end();
        }

        return $this->db
            ->order_by('updated_at', 'DESC')
            ->order_by('id', 'DESC')
            ->get('dlp_projects')
            ->result_array();
    }

    public function createProject(array $data)
    {
        $this->db->insert('dlp_projects', $data);
        return (int) $this->db->insert_id();
    }

    public function updateProject($projectId, array $data)
    {
        $this->db->where('id', $projectId)->update('dlp_projects', $data);
    }

    public function getOne($table, $projectId)
    {
        return $this->db->where('project_id', $projectId)->get($table)->row_array();
    }

    public function upsertOne($table, $projectId, array $data)
    {
        $existing = $this->getOne($table, $projectId);
        if ($existing) {
            $this->db->where('project_id', $projectId)->update($table, $data);
            return (int) $existing['id'];
        }

        $data['project_id'] = $projectId;
        $data['created_by'] = $data['updated_by'];
        $this->db->insert($table, $data);
        return (int) $this->db->insert_id();
    }

    public function nextTenderCallNumber($projectId)
    {
        $row = $this->db
            ->select_max('call_number', 'last_call')
            ->where('project_id', $projectId)
            ->get('dlp_project_tenders')
            ->row_array();
        return ((int) $row['last_call']) + 1;
    }

    public function createTender(array $data)
    {
        $this->db->insert('dlp_project_tenders', $data);
        return (int) $this->db->insert_id();
    }

    public function getTenders($projectId)
    {
        return $this->db
            ->where('project_id', $projectId)
            ->order_by('call_number', 'ASC')
            ->get('dlp_project_tenders')
            ->result_array();
    }

    public function addDocument(array $data)
    {
        $this->db->insert('dlp_project_documents', $data);
        return (int) $this->db->insert_id();
    }

    public function documentExists($projectId, $fieldName)
    {
        return $this->db
            ->where('project_id', $projectId)
            ->where('field_name', $fieldName)
            ->count_all_results('dlp_project_documents') > 0;
    }
}
