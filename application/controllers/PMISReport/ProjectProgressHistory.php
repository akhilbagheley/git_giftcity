<?php
defined('BASEPATH') or exit('Not direct script access allowed');
class ProjectProgressHistory extends MY_Controller
{


    public function __construct()
    {
        parent::__Construct();
        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }
        $this->load->model('CustomMdl');
        $this->load->model('PMISModel');
        isUserLoggedIn();
    }


    public function index()
    {
        $user_id = $this->session->userdata('cv_user_id');
        $data['departmentList'] = $this->PMISModel->getDepartment($user_id);
        $data['agencyList'] = $this->PMISModel->getAgency($user_id);
        $data['districtList'] = $this->PMISModel->getDistrict($user_id);

        // print_data($querydata);

        $this->load->view('PMISReport/ProjectProgressHistory/index', $data);
    }

    private function _getFilters()
    {
        $switch_fund_type = $this->input->post('switch_fund_type');
        $district_id             = $this->input->post('filter_district_id');
        $department_id           = $this->input->post('filter_department_id');
        $agency_id               = $this->input->post('filter_agency_id');
        $project_id              = $this->input->post('project_id');
        $cost_range              = $this->input->post('cost_range');

        $condi = "";

        if (!empty($district_id)) {
            $districts = (array)$district_id;
            $conditions = [];
            foreach ($districts as $id) {
                $id = (int)$id;
                if ($id > 0) {
                    $conditions[] = "FIND_IN_SET($id, p.project_districts_id)";
                }
            }
            if (!empty($conditions)) {
                $condi .= " AND (" . implode(" OR ", $conditions) . ")";
            }
        }

        if (!empty($department_id)) {
            $dept_ids = implode(",", array_map('intval', (array)$department_id));
            if (!empty($dept_ids)) {
                $condi .= " AND p.project_department_id IN ($dept_ids)";
            }
        }

        if (!empty($agency_id)) {
            $agency_ids = implode(",", array_map('intval', (array)$agency_id));
            if (!empty($agency_ids)) {
                $condi .= " AND p.executing_agency_id IN ($agency_ids)";
            }
        }
        if (!empty($project_id)) {
            $project_ids = implode(",", array_map('intval', (array)$project_id));
            if (!empty($project_ids)) {
                $condi .= " AND p.project_id IN ($project_ids)";
            }
        }


        if (!empty($cost_range)) {
            $cost_range = (array)$cost_range;
            $costconditions = [];
            foreach ($cost_range as $range) {
                $range = trim($range);
                if ($range !== '') {
                    $costconditions[] = "p.mantri_sanctioned_amount $range";
                }
            }
            if (!empty($costconditions)) {
                $condi .= " AND (" . implode(' OR ', $costconditions) . ")";
            }
        }

        return $condi;
    }

    public function projectProgressHistoryAjax()
    {
        $userId = (int)$this->session->userdata('cv_user_id');
        $condi = $this->_getFilters();
        $data['title'] = "Project Progress History";
        $sql = "
            SELECT
                COALESCE(a.agency_name, '-') AS department,
                COALESCE(b.agency_name, '-') AS agency,
                COALESCE(d.district_name, '-') AS district,
                p.project_id,
                p.project_title,
                COALESCE(DATE_FORMAT(pp.progress_date, '%Y-%m'), DATE_FORMAT(CURDATE(), '%Y-%m')) AS progress_month,
                COALESCE(pp.actual_progress, p.physical_progress, 0) AS actual,
                COALESCE(pp.expected_progress, p.requiredPhysicalPercentage, 0) AS target
            FROM tbl_project p
            LEFT JOIN (
                SELECT progress.project_id,
                       progress.progress_date,
                       progress.actual_progress,
                       progress.expected_progress
                FROM tbl_project_progress progress
                INNER JOIN (
                    SELECT
                        project_id,
                        DATE_FORMAT(progress_date, '%Y-%m') AS ym,
                        MAX(progress_date) AS last_progress_date
                    FROM tbl_project_progress
                    GROUP BY project_id, ym
                ) latest
                    ON latest.project_id = progress.project_id
                    AND latest.last_progress_date = progress.progress_date
            ) pp ON pp.project_id = p.project_id
            LEFT JOIN tbl_agency a ON a.agency_id = p.project_department_id
            LEFT JOIN tbl_agency b ON b.agency_id = p.executing_agency_id
            LEFT JOIN tbl_districts d ON d.id = p.project_districts_id

            WHERE p.project_status = 1
            AND p.is_deleted = 0
            AND p.physical_progress IS NOT NULL
            AND EXISTS (
                SELECT 1
                FROM tbl_user_project up
                WHERE up.project_id = p.project_id
                AND up.user_id = $userId
                AND up.allowed_status = 1
            )
            $condi

            ORDER BY p.project_id ASC, pp.progress_date ASC
        ";

        $data['projectProgress'] = $this->CommonMdl->rawQueryObj($sql);

        $html = $this->load->view('PMISReport/ProjectProgressHistory/ProjectProgressHistoryAjax', $data, true);
        echo $html;
    }
}
