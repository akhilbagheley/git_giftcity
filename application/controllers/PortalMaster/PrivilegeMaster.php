<?php

defined('BASEPATH') or exit('No direct script access allowed');

class PrivilegeMaster extends MY_Controller
{
    private $privilegeTable = 'tbl_user_privilege';

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }

        isUserLoggedIn();

        if ((int) $this->session->userdata('cv_user_id') !== 1) {
            show_error('You are not authorized to manage privileges.', 403);
        }
    }

    public function index()
    {
        $data['privileges'] = $this->getPrivilegeColumns();
        $data['adminPrivileges'] = $this->CommonMdl->getRow(
            $this->privilegeTable,
            '*',
            array('user_id' => 1)
        );
        $this->load->view('portal-master/privilege-master/index', $data);
    }

    public function create()
    {
        if (strtoupper($this->input->method()) !== 'POST') {
            show_404();
        }

        $privilegeName = strtolower(trim((string) $this->input->post('privilege_name', true)));
        $privilegeName = preg_replace('/\s+/', '_', $privilegeName);

        if (!preg_match('/^[a-z][a-z0-9_]{2,63}$/', $privilegeName)) {
            $this->setMessage('Privilege name must be 3-64 characters and contain only lowercase letters, numbers and underscores.', 1);
            redirect('PortalMaster/PrivilegeMaster');
        }

        if ($this->db->field_exists($privilegeName, $this->privilegeTable)) {
            $this->setMessage('This privilege already exists.', 1);
            redirect('PortalMaster/PrivilegeMaster');
        }

        if (!$this->CommonMdl->getRow($this->privilegeTable, 'user_id', array('user_id' => 1))) {
            $this->setMessage('Admin privilege record was not found. Privilege was not created.', 1);
            redirect('PortalMaster/PrivilegeMaster');
        }

        $this->load->dbforge();
        $added = $this->dbforge->add_column(
            $this->privilegeTable,
            array(
                $privilegeName => array(
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'null' => false,
                    'default' => 0
                )
            )
        );

        if (!$added) {
            $this->setMessage('Privilege could not be created.', 1);
            redirect('PortalMaster/PrivilegeMaster');
        }

        $adminUpdated = $this->CommonMdl->updateData(
            array($privilegeName => 1),
            array('user_id' => 1),
            $this->privilegeTable
        );

        if (!$adminUpdated) {
            $this->setMessage('Privilege was created, but admin access could not be enabled. Please set it manually.', 1);
            redirect('PortalMaster/PrivilegeMaster');
        }

        $this->setMessage('Privilege created successfully and enabled for admin.', 0);
        redirect('PortalMaster/PrivilegeMaster');
    }

    private function getPrivilegeColumns()
    {
        $excludedColumns = array(
            'user_id',
            'created_by',
            'created_on',
            'created_date',
            'updated_by',
            'updated_on',
            'updated_date'
        );
        $privileges = array();

        foreach ($this->db->field_data($this->privilegeTable) as $field) {
            if (!in_array($field->name, $excludedColumns, true)) {
                $privileges[] = $field->name;
            }
        }

        return $privileges;
    }

    private function setMessage($message, $isError)
    {
        $this->session->set_flashdata('message', $message);
        $this->session->set_flashdata('is_error', $isError);
    }
}