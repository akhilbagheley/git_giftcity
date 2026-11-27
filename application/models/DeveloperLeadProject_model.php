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

    public function createRecord($table, array $data)
    {
        $this->db->insert($table, $data);
        return (int) $this->db->insert_id();
    }

    public function upsertRecordBy($table, array $keys, array $data)
    {
        $existing = $this->db->where($keys)->get($table)->row_array();
        if ($existing) {
            $updateData = $data;
            unset($updateData['created_by']);
            $this->db->where('id', $existing['id'])->update($table, $updateData);
            return (int) $existing['id'];
        }
        return $this->createRecord($table, array_merge($data, $keys));
    }

    public function getRecords($table, $projectId, $orderBy = 'created_at')
    {
        return $this->db
            ->where('project_id', $projectId)
            ->order_by($orderBy, 'ASC')
            ->get($table)
            ->result_array();
    }

    public function getRecordsWithDocuments($table, $projectId, $section, $orderBy = 'records.created_at')
    {
        return $this->db
            ->select('records.*, documents.original_name, documents.file_path')
            ->from($table . ' records')
            ->join(
                'dlp_project_documents documents',
                'documents.project_id = records.project_id'
                    . ' AND documents.record_id = records.id'
                    . ' AND documents.section_name = ' . $this->db->escape($section),
                'left'
            )
            ->where('records.project_id', $projectId)
            ->order_by($orderBy, 'ASC')
            ->get()
            ->result_array();
    }

    public function documentExists($projectId, $fieldName)
    {
        return $this->db
            ->where('project_id', $projectId)
            ->where('field_name', $fieldName)
            ->count_all_results('dlp_project_documents') > 0;
    }
}
