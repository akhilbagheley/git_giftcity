<?php
defined('BASEPATH') or exit('Not direct script access allowed');
class ProjectFinanceReport extends MY_Controller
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


    public function getFundTypeList()
    {
        $sql = "
        SELECT DISTINCT
            c.agency_id,
            CASE
                WHEN c.agency_role_id = 4 THEN CONCAT(c.agency_name, ' (Department)')
                WHEN c.agency_id = 223   THEN 'Simhasth'
                WHEN c.agency_id = 224   THEN 'PPP'
                WHEN c.agency_id = 228   THEN 'AMRUT'
                WHEN c.agency_id = 230   THEN 'CSR'
                WHEN c.agency_id = 231   THEN 'Mandir'
                WHEN c.agency_id = 331   THEN 'NCAP'
                ELSE c.agency_name
            END AS agency
        FROM tbl_project_donar_agency_mapping dam
        JOIN tbl_agency c ON c.agency_id = dam.agency_id
        WHERE dam.agency_id > 0

        ORDER BY c.agency_id ASC
    ";

        return $this->CommonMdl->rawQueryObj($sql);
    }


    public function index()
    {
        $user_id = $this->session->userdata('cv_user_id');
        $data['departmentList'] = $this->PMISModel->getDepartment($user_id);
        $data['agencyList'] = $this->PMISModel->getAgency($user_id);
        $data['districtList'] = $this->PMISModel->getDistrict($user_id);
        $data['projectList'] = $this->PMISModel->getProjects($user_id);
        $data['fund_type'] = $this->getFundTypeList();




        // print_data($querydata);

        $this->load->view('PMISReport/ProjectFinanceReport/index', $data);
    }

    private function _getFilters()
    {

        $district_id             = $this->input->post('filter_district_id');
        $department_id           = $this->input->post('filter_department_id');
        $agency_id               = $this->input->post('filter_agency_id');
        $project_id              = $this->input->post('filter_project_id');
        $fund_type               = $this->input->post('filter_fund_type');
        $mantri_approval_status   = $this->input->post('filter_mantri_parishad');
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
        if (!empty($fund_type)) {
            $fund_types = (array)$fund_type;
            $fund_conditions = [];

            foreach ($fund_types as $type) {
                if ($type === 'dept') {
                    // If user selects "Department", look for agency_role_id 4
                    $fund_conditions[] = "c.agency_role_id = 4";
                } elseif (is_numeric($type)) {
                    // If user selects a specific Agency (Simhastha, PPP, etc.)
                    $val = (int)$type;
                    $fund_conditions[] = "c.agency_id = $val";
                }
            }

            if (!empty($fund_conditions)) {
                $condi .= " AND (" . implode(" OR ", $fund_conditions) . ")";
            }
        }
        if (!empty($mantri_approval_status)) {
            $mantri_approval = implode(",", array_map('intval', (array)$mantri_approval_status));
            if (!empty($mantri_approval)) {
                $condi .= " AND p.mantri_approval IN ($mantri_approval)";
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
    public function ProjectFinanceReportAjax()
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
        p.physical_progress              AS actual_physical_progress,
        p.requiredPhysicalPercentage     AS target,
        p.expected_completion_date       AS completionDate,
        p.calculated_expectedEndDateValue AS expectedCompleteionDate,
        CASE
            WHEN p.work_order_issued IS NOT NULL AND p.work_order_issued <> '' THEN 'Yes'
            ELSE 'No'
        END AS work_order_issued_status,

        p.mantri_approval,

        NULLIF(ROUND(p.proposed_tentative_cost / 10000000, 2), 0)          AS tentative_cost,
        NULLIF(ROUND(p.division_committee_sanctioned_amount / 10000000, 2), 0) AS div_comm_cost,
        NULLIF(ROUND(p.cs_sanctioned_amount / 10000000, 2), 0)             AS cs_comm_cost,
        NULLIF(ROUND(p.mantri_sanctioned_amount / 10000000, 2), 0)         AS mantri_parishad_cost,
        NULLIF(ROUND(p.sfc_efc_psc_sanctioned_amount / 10000000, 2), 0)     AS sfc_efc_psc_cost,
        NULLIF(ROUND(p.dpr_amount / 10000000, 2), 0)                       AS dpr_cost,
        NULLIF(ROUND(p.technical_sanction_amount / 10000000, 2), 0)        AS technical_approval_cost,
        NULLIF(ROUND(p.administrative_sanction_amount / 10000000, 2), 0)   AS administrative_approval_cost,
        NULLIF(ROUND(p.tender_financial_sanction_amount / 10000000, 2), 0) AS tender_cost,
        NULLIF(ROUND(p.agreement_amount / 10000000, 2), 0)                 AS agreement_cost,

        p.financial_progress                                               AS financial_progress_percentage,
        NULLIF(ROUND(p.fund_disbursed / 10000000, 2), 0)                   AS financial_progress_cost,

        -- Integrated metric targets (Converted safely to Cr, hiding 0.00 items)
        NULLIF(ROUND(IFNULL(uc_sum.total_uc_amount, 0) / 10000000, 2), 0)  AS total_uc_amount,
        NULLIF(ROUND(IFNULL(pwfdp_sum.simhasth_process, 0) / 10000000, 2), 0) AS total_process_amount,

        -- 1. Keeps individual Fund Types separated by commas
        GROUP_CONCAT(
            CASE
                WHEN c.agency_role_id = 4 THEN 'Department'
                WHEN c.agency_id = 223   THEN 'Simhasth'
                WHEN c.agency_id = 224   THEN 'PPP'
                WHEN c.agency_id = 228   THEN 'AMRUT'
                WHEN c.agency_id = 230   THEN 'CSR'
                WHEN c.agency_id = 231   THEN 'Mandir'
                WHEN c.agency_id = 331   THEN 'NCAP'
                ELSE 'Other'
            END ORDER BY dam.donar_agency_mapping_id SEPARATOR ', '
        ) AS fund_type,

        -- 2. Keeps individual Fund Amounts separated by commas in the exact same order
        GROUP_CONCAT(
            IF(
                dam.fund_sanctioned_amount IS NOT NULL AND dam.fund_sanctioned_amount > 0,
                ROUND(dam.fund_sanctioned_amount / 10000000, 2),
                '0.00'
            ) ORDER BY dam.donar_agency_mapping_id SEPARATOR ', '
        ) AS fund_type_cost

    FROM tbl_project p
    JOIN tbl_agency       a  ON a.agency_id     = p.project_department_id
    JOIN tbl_agency       b  ON b.agency_id     = p.executing_agency_id
    JOIN tbl_user_project up ON up.project_id   = p.project_id
    JOIN tbl_districts    d  ON d.id            = p.project_districts_id

    LEFT JOIN tbl_project_donar_agency_mapping dam ON dam.project_id = p.project_id AND dam.agency_id > 0 and dam.status=1
    LEFT JOIN tbl_agency c ON c.agency_id = dam.agency_id

    -- SAFE FIX SUBQUERY 1: Aggregates process amount safely to protect project mapping boundaries
    LEFT JOIN (
        SELECT
            project_id,
            SUM(project_process_amount) AS simhasth_process
        FROM tbl_project_wise_fund_demand_process
        WHERE is_deleted = 0
        GROUP BY project_id
    ) pwfdp_sum ON pwfdp_sum.project_id = p.project_id

    -- SAFE FIX SUBQUERY 2: Aggregates total project items submitted across matching validation maps
    LEFT JOIN (
        SELECT
            project_id,
            SUM(uc_amount) AS total_uc_amount
        FROM tbl_project_agency_uc
        GROUP BY project_id
    ) uc_sum ON uc_sum.project_id = p.project_id

    WHERE p.project_status = 1
      AND p.is_deleted = 0
      AND up.user_id = $userId
      AND up.allowed_status = 1
      $condi
    GROUP BY p.project_id
    ";

    $data['projectProgress'] = $this->CommonMdl->rawQueryObj($sql);

    $html = $this->load->view('PMISReport/ProjectFinanceReport/ProjectFinanceReportAjax', $data, true);
    echo $html;
}





//   public function ProjectFinanceReportAjax()
// {
//     $userId = (int)$this->session->userdata('cv_user_id');
//     $condi = $this->_getFilters();
//     $data['title'] = "Project Progress History";

//     $sql = "
//     SELECT
//         a.agency_name   AS department,
//         b.agency_name   AS agency,
//         d.district_name AS district,
//         p.project_id,
//         p.project_title,
//         p.project_department_id,
//         p.physical_progress              AS actual_physical_progress,
//         p.requiredPhysicalPercentage     AS target,
//         p.expected_completion_date       AS completionDate,
//         p.calculated_expectedEndDateValue AS expectedCompleteionDate,
//         CASE
//             WHEN p.work_order_issued IS NOT NULL AND p.work_order_issued <> '' THEN 'Yes'
//             ELSE 'No'
//         END AS work_order_issued_status,

//         p.mantri_approval,

//         NULLIF(ROUND(p.proposed_tentative_cost / 10000000, 2), 0)          AS tentative_cost,
//         NULLIF(ROUND(p.division_committee_sanctioned_amount / 10000000, 2), 0) AS div_comm_cost,
//         NULLIF(ROUND(p.cs_sanctioned_amount / 10000000, 2), 0)             AS cs_comm_cost,
//         NULLIF(ROUND(p.mantri_sanctioned_amount / 10000000, 2), 0)         AS mantri_parishad_cost,
//         NULLIF(ROUND(p.sfc_efc_psc_sanctioned_amount / 10000000, 2), 0)     AS sfc_efc_psc_cost,
//         NULLIF(ROUND(p.dpr_amount / 10000000, 2), 0)                       AS dpr_cost,
//         NULLIF(ROUND(p.technical_sanction_amount / 10000000, 2), 0)        AS technical_approval_cost,
//         NULLIF(ROUND(p.administrative_sanction_amount / 10000000, 2), 0)   AS administrative_approval_cost,
//         NULLIF(ROUND(p.tender_financial_sanction_amount / 10000000, 2), 0) AS tender_cost,
//         NULLIF(ROUND(p.agreement_amount / 10000000, 2), 0)                 AS agreement_cost,

//         p.financial_progress                                               AS financial_progress_percentage,
//         NULLIF(ROUND(p.fund_disbursed / 10000000, 2), 0)                   AS financial_progress_cost,
//         NULLIF(ROUND(pauc.uc_amount / 10000000, 2), 0)                   AS uc_received,

//         -- 1. Keeps individual Fund Types separated by commas
//         GROUP_CONCAT(
//             CASE
//                 WHEN c.agency_role_id = 4 THEN 'Department'
//                 WHEN c.agency_id = 223   THEN 'Simhasth'
//                 WHEN c.agency_id = 224   THEN 'PPP'
//                 WHEN c.agency_id = 228   THEN 'AMRUT'
//                 WHEN c.agency_id = 230   THEN 'CSR'
//                 WHEN c.agency_id = 231   THEN 'Mandir'
//                 WHEN c.agency_id = 331   THEN 'NCAP'
//                 ELSE 'Other'
//             END ORDER BY dam.donar_agency_mapping_id SEPARATOR ', '
//         ) AS fund_type,

//         -- 2. Keeps individual Fund Amounts separated by commas in the exact same order
//         GROUP_CONCAT(
//             IF(
//                 dam.fund_sanctioned_amount IS NOT NULL AND dam.fund_sanctioned_amount > 0,
//                 ROUND(dam.fund_sanctioned_amount / 10000000, 2),
//                 '0.00'
//             ) ORDER BY dam.donar_agency_mapping_id SEPARATOR ', '
//         ) AS fund_type_cost

//     FROM tbl_project p
//     JOIN tbl_agency       a  ON a.agency_id     = p.project_department_id
//     JOIN tbl_agency       b  ON b.agency_id     = p.executing_agency_id
//     JOIN tbl_user_project up ON up.project_id   = p.project_id
//     JOIN tbl_districts    d  ON d.id            = p.project_districts_id

//     LEFT JOIN tbl_project_donar_agency_mapping dam ON dam.project_id = p.project_id AND dam.agency_id > 0
//     LEFT JOIN tbl_agency c ON c.agency_id = dam.agency_id
//     LEFT JOIN tbl_project_agency_uc pauc ON pauc.project_id = p.project_id AND pauc.agency_id = dam.agency_id

//     WHERE p.project_status = 1
//       AND p.is_deleted = 0
//       AND up.user_id = $userId
//       AND up.allowed_status = 1
//       $condi
//     GROUP BY p.project_id
//     ";

//     $data['projectProgress'] = $this->CommonMdl->rawQueryObj($sql);

//     $html = $this->load->view('PMISReport/ProjectFinanceReport/ProjectFinanceReportAjax', $data, true);
//     echo $html;
// }




}
