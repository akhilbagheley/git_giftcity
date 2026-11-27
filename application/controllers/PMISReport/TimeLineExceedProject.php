<?php
defined('BASEPATH') or exit('Not direct script access allowed');
class TimeLineExceedProject extends MY_Controller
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
    private function _buildFilterSql($district_id, $department_id, $agency_id, $sfc_efc_psc_type, $sfc_efc_psc_approvals, $switchValue, $cost_range = '')
    {
        $filterSql = "";

        if (!empty($district_id)) {
            $districts = (array)$district_id;
            $conditions = [];
            foreach ($districts as $id) {
                $id = (int)$id;
                $conditions[] = "FIND_IN_SET($id, p.project_districts_id)";
            }
            $filterSql .= " AND (" . implode(" OR ", $conditions) . ")";
        }

        if (!empty($department_id)) {
            $ids = implode(",", array_map('intval', (array)$department_id));
            $filterSql .= " AND p.project_department_id IN ($ids)";
        }

        // if (!empty($agency_id)) {
        //     $ids = implode(",", array_map('intval', (array)$agency_id));
        //     $filterSql .= " AND p.executing_agency_id IN ($ids)";
        // }
        if (!empty($agency_id)) {
            $ids = array_filter((array)$agency_id);
            if (!empty($ids)) {
                $ids = implode(",", array_map('intval', $ids));
                $filterSql .= " AND p.executing_agency_id IN ($ids)";
            }
        }

        // ✅ SFC / EFC / PSC (STRING)
        if (!empty($sfc_efc_psc_type)) {
            $type = $this->db->escape($sfc_efc_psc_type);
            $filterSql .= " AND p.sfc_efc_psc_type = $type";
        }

        // ✅ Approval (INT)
        if (!empty($sfc_efc_psc_approvals)) {
            $approval = (int)$sfc_efc_psc_approvals;
            $filterSql .= " AND p.sfc_efc_psc_approvals = $approval";
        }
        if ($switchValue == 1) {
            $filterSql .= " AND FIND_IN_SET(1, p.mantri_approval)";
        }

        if ($switchValue == 2) {
            $filterSql .= " AND FIND_IN_SET(2, p.mantri_approval)";
        }
        if ($switchValue == 0) {
            $filterSql .= " AND NOT FIND_IN_SET(3, p.mantri_approval)";
        }

        if (!empty($cost_range) && is_array($cost_range)) {
            $costconditions = [];
            foreach ($cost_range as $range) {
                $range = trim($range);
                if ($range !== '') {
                    $costconditions[] = "p.mantri_sanctioned_amount $range";
                }
            }
            if (!empty($costconditions)) {
                $filterSql .= " AND (" . implode(' OR ', $costconditions) . ")";
            }
        }


        return $filterSql;
    }





    public function index()
    {
        $user_id = $this->session->userdata('cv_user_id');
        $data['departmentList'] = $this->PMISModel->getDepartment($user_id);
        $data['agencyList'] = $this->PMISModel->getAgency($user_id);
        $data['districtList'] = $this->PMISModel->getDistrict($user_id);




        // print_data($querydata);

        $this->load->view('PMISReport/TimeLineExceedProject/index', $data);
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

    public function TimeLineExceedProjectAjax()
    {
        $userId = (int)$this->session->userdata('cv_user_id');
        $condi = $this->_getFilters();
        $data['title'] = "Project Progress History";
        $sql = "
            SELECT
                a.agency_name   AS department,
                b.agency_name   AS agency,
                d.district_name AS district,
                p.project_id,
                p.project_title,
                p.project_department_id,
                p.physical_progress                        AS actual,
                p.requiredPhysicalPercentage                      AS target,
                p.expected_completion_date as completionDate,
                p.calculated_expectedEndDateValue as expectedCompleteionDate,
                CASE WHEN p.work_order_issued IS NOT NULL AND p.work_order_issued <> '' THEN 'Yes' ELSE 'No' END AS work_order_issued_status
            FROM tbl_project p
            JOIN tbl_agency       a  ON a.agency_id     = p.project_department_id
            JOIN tbl_agency       b  ON b.agency_id     = p.executing_agency_id
            JOIN tbl_user_project up ON up.project_id   = p.project_id
            join tbl_districts d ON d.id =p.project_districts_id
            WHERE p.project_status = 1
            and p.work_order_issued=1
            AND p.is_deleted      = 0
            AND up.user_id        = $userId
            AND up.allowed_status = 1
            $condi


        ";

        $data['projectProgress'] = $this->CommonMdl->rawQueryObj($sql);

        $html = $this->load->view('PMISReport/TimeLineExceedProject/TimeLineExceedProjectAjax', $data, true);
        echo $html;
    }
}
