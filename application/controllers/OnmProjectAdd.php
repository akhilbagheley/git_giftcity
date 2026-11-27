<?php

defined('BASEPATH') or exit('No direct script access allowed');

class OnmProjectAdd extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }

        isUserLoggedIn();
    }

    public function index()
    {
        $this->load->view('onm-project/index');
    }

    public function projectListAjax()
    {
        $onmProjects = array(
            array(
                'project_code' => 'ONM-001',
                'project_name' => 'District Cooling Plant Operations',
                'department' => 'Utility Services',
                'location' => 'GIFT SEZ',
                'contract_period' => '01 Apr 2026 - 31 Mar 2029',
                'kpi_status' => 'On Track',
                'compliance_status' => 'Complied',
                'next_activity' => 'Monthly plant inspection - 25 Nov 2026'
            ),
            array(
                'project_code' => 'ONM-002',
                'project_name' => 'Automated Waste Collection System',
                'department' => 'Solid Waste Management',
                'location' => 'DTA and SEZ',
                'contract_period' => '15 Jun 2026 - 14 Jun 2029',
                'kpi_status' => 'Attention Required',
                'compliance_status' => 'In Progress',
                'next_activity' => 'Pipeline preventive maintenance - 28 Nov 2026'
            ),
            array(
                'project_code' => 'ONM-003',
                'project_name' => 'Smart Street Lighting Maintenance',
                'department' => 'Electrical Infrastructure',
                'location' => 'GIFT City',
                'contract_period' => '01 Jan 2026 - 31 Dec 2028',
                'kpi_status' => 'On Track',
                'compliance_status' => 'Complied',
                'next_activity' => 'Lux level survey - 02 Dec 2026'
            ),
            array(
                'project_code' => 'ONM-004',
                'project_name' => 'Water Treatment and Distribution',
                'department' => 'Water Supply',
                'location' => 'GIFT DTA',
                'contract_period' => '01 Jul 2026 - 30 Jun 2029',
                'kpi_status' => 'On Track',
                'compliance_status' => 'Pending Review',
                'next_activity' => 'Water quality testing - 05 Dec 2026'
            )
        );

        $this->load->view('onm-project/project-list-table', array(
            'onmProjects' => $onmProjects
        ));
    }
}