<?php
defined('BASEPATH') or exit('Not direct script access allowed');
class UrbanSimhasthReview extends MY_Controller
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
        $data['projectList'] = $this->PMISModel->getProjects($user_id);
        $data['financialYears']  = $this->getFinancialYears($user_id);
        // print_data($querydata);

        $this->load->view('PMISReport/UrbanSimhasthReview/index', $data);
    }

    private function _getFilters()
    {
        $district_id             = $this->input->post('filter_district_id');
        $department_id           = $this->input->post('filter_department_id');
        $agency_id               = $this->input->post('filter_agency_id');
        $project_id              = $this->input->post('project_id');
        $is_critical             = $this->input->post('is_critical');
        $project_category_id     = $this->input->post('project_category_id');
        $project_priority        = $this->input->post('project_priority');
        $infrastructure_type     = $this->input->post('infrastructure_type');
        $monitoring_time         = $this->input->post('monitoring_time');
        $committee_approval      = $this->input->post('committee_approval');
        $mantri_approval         = $this->input->post('mantri_approval');
        $financial_Year         = $this->input->post('financial_Year');
        $budget_type             = $this->input->post('budget_type');
        $sfc_efc_psc_approvals   = $this->input->post('sfc_efc_psc_approvals');
        $dpr_status              = $this->input->post('dpr_status');
        $technical_sanction      = $this->input->post('technical_sanction');
        $administrative_sanction = $this->input->post('administrative_sanction');
        $tender_published        = $this->input->post('tender_published');
        $technical_evaluation    = $this->input->post('technical_evaluation');
        $financial_evaluation    = $this->input->post('financial_evaluation');
        $financial_sanction      = $this->input->post('financial_sanction');
        $loi_issued              = $this->input->post('loi_issued');
        $agreement_signed        = $this->input->post('agreement_signed');
        $work_order_issued       = $this->input->post('work_order_issued');
        $project_plan            = $this->input->post('project_plan');
        $cost_range              = $this->input->post('cost_range');
        $actual_physical              = $this->input->post('actual_physical');
        $expected_physical              = $this->input->post('expected_physical');
        $financial_progress              = $this->input->post('financial_progress');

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
        if (!empty($project_category_id)) {
            $category_ids = implode(",", array_map('intval', (array)$project_category_id));
            if (!empty($category_ids)) {
                $condi .= " AND p.project_category_id IN ($category_ids)";
            }
        }


        if (!empty($sfc_efc_psc_approvals)) {
            $condi .= " AND p.sfc_efc_psc_approvals = " . (int)$sfc_efc_psc_approvals;
        }

       
        if ($is_critical !== '') {
            $condi .= " AND p.is_critical_project = " . $this->db->escape($is_critical);
        }

        if ($committee_approval !== '') {
            $condi .= " AND p.committee_approval = " . $this->db->escape($committee_approval);
        }

        if ($mantri_approval !== '') {
            $condi .= " AND p.mantri_approval = " . $this->db->escape($mantri_approval);
        }

       
        if ($infrastructure_type !== '' && $infrastructure_type !== '--Select--') {
            $condi .= " AND p.infrastructure_type = " . (int)$infrastructure_type;
        }

        if ($monitoring_time !== '' && $monitoring_time !== '--Select--') {
            $condi .= " AND p.monitoring_time = " . (int)$monitoring_time;
        }

        if ($project_priority !== '' && $project_priority !== '--Select--') {
            $condi .= " AND p.project_priority = " . (int)$project_priority;
        }

        if ($budget_type !== '') {
            $condi .= " AND FIND_IN_SET(" . $this->db->escape($budget_type) . ", p.budget_type)";
        }

        if ($sfc_efc_psc_approvals !== '') {
            $condi .= " AND p.sfc_efc_psc_approvals = " . (int)$sfc_efc_psc_approvals;
        }

        if ($dpr_status !== '') {
            $condi .= " AND p.dpr_status = " . (int)$dpr_status;
        }

        if ($technical_sanction !== '') {
            $condi .= " AND p.technical_sanction = " . (int)$technical_sanction;
        }

        if ($administrative_sanction !== '') {
            $condi .= " AND p.administrative_sanction = " . (int)$administrative_sanction;
        }

        if ($tender_published !== '') {
            $condi .= " AND p.tender_published = " . (int)$tender_published;
        }

        if ($technical_evaluation !== '') {
            $condi .= " AND p.technical_evaluation = " . (int)$technical_evaluation;
        }

        if ($financial_evaluation !== '') {
            $condi .= " AND p.financial_evaluation = " . (int)$financial_evaluation;
        }

        if ($financial_sanction !== '') {
            $condi .= " AND p.financial_sanction = " . (int)$financial_sanction;
        }

        if ($loi_issued !== '') {
            $condi .= " AND p.loi_issued = " . (int)$loi_issued;
        }

        if ($agreement_signed !== '') {
            $condi .= " AND p.agreement_signed = " . (int)$agreement_signed;
        }

        if ($work_order_issued !== '') {
            $condi .= " AND p.work_order_issued = " . (int)$work_order_issued;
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
        if (!empty($financial_Year)) {
            $parts = explode('-', $financial_Year);
            $start = $parts[0] . '-04-01';
            $end   = $parts[1] . '-03-31';
            $condi .= " AND p.mantri_approval_date >= '$start'";
            $condi .= " AND p.mantri_approval_date <= '$end'";
        }
        if (!empty($actual_physical)) {
            $conditions = [];
            foreach ((array)$actual_physical as $range) {
                if ($range === '') continue;
                $rangeParts = explode('-', $range);
                $min = (float)$rangeParts[0];
                $max = (float)$rangeParts[1];
                $conditions[] = "(ROUND(p.physical_progress, 2) BETWEEN $min AND $max)";
            }
            if (!empty($conditions)) {
                $condi .= " AND (" . implode(" OR ", $conditions) . ")";
            }
        }

        if (!empty($expected_physical)) {
            $conditions = [];
            foreach ((array)$expected_physical as $range) {
                if ($range === '') continue;
                $rangeParts = explode('-', $range);
                $min = (float)$rangeParts[0];
                $max = (float)$rangeParts[1];
                $conditions[] = "(ROUND(p.requiredPhysicalPercentage, 2) BETWEEN $min AND $max)";
            }
            if (!empty($conditions)) {
                $condi .= " AND (" . implode(" OR ", $conditions) . ")";
            }
        }
        if (!empty($financial_progress)) {
            $conditions = [];
            foreach ((array)$financial_progress as $range) {
                if ($range === '') continue;
                $rangeParts = explode('-', $range);
                $min = (float)$rangeParts[0];
                $max = (float)$rangeParts[1];
                $conditions[] = "(ROUND(p.financial_progress, 2) BETWEEN $min AND $max)";
            }
            if (!empty($conditions)) {
                $condi .= " AND (" . implode(" OR ", $conditions) . ")";
            }
        }


        return $condi;
    }

    public function getFinancialYears($user_id, $district_id = '')
    {
        $this->db->distinct();
        $this->db->select("
        CASE
            WHEN MONTH(p.mantri_approval_date) >= 4
            THEN CONCAT(YEAR(p.mantri_approval_date), '-', YEAR(p.mantri_approval_date) + 1)
            ELSE CONCAT(YEAR(p.mantri_approval_date) - 1, '-', YEAR(p.mantri_approval_date))
        END AS financial_year
        ", FALSE);
        $this->db->from('tbl_project p');
        $this->db->join('tbl_user_project up', 'up.project_id = p.project_id');

        if (!empty($district_id)) {
            $districts = is_array($district_id) ? $district_id : array($district_id);
            $this->db->group_start();
            foreach ($districts as $id) {
                $this->db->or_where("FIND_IN_SET('$id', p.project_districts_id) !=", 0);
            }
            $this->db->group_end();
        }

        $this->db->where('up.user_id', $user_id);
        $this->db->where('up.allowed_status', '1');
        $this->db->where('p.is_deleted', '0');
        $this->db->where('p.project_status', '1');
        $this->db->where('p.mantri_approval_date IS NOT NULL', NULL, FALSE);
        $this->db->order_by('financial_year', 'ASC');

        $result = $this->db->get();
        return $result->result();
    }

    public function UrbanSimhasthReviewAjax()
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
                p.project_completion_date as completionDate,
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

        $html = $this->load->view('PMISReport/UrbanSimhasthReview/UrbanSimhasthReviewAjax', $data, true);
        echo $html;
    }
    //  public function ProjectFinanceReportAjax11()
    // {
    //     // Prevent script timeouts for large data sets
    //     ini_set('max_execution_time', 300);
    //     ini_set('memory_limit', '512M');

    //     $userId = (int)$this->session->userdata('cv_user_id');
    //     $condi  = $this->_getFilters();

    //     $data['title']          = "Project Progress History";
    //     $data['departmentList'] = $this->PMISModel->getDepartment($userId);
    //     $data['agencyList']     = $this->PMISModel->getAgency($userId);
    //     $data['districtList']   = $this->PMISModel->getDistrict($userId);

    //     // ── Level indexes ──────────────────────────────────────────────
    //     $l1 = (int)$this->input->post('reprot_level_1');
    //     $l2 = (int)$this->input->post('reprot_level_2');
    //     $l3 = (int)$this->input->post('reprot_level_3');

    //     // ── Capture raw inputs to check active color selection ──────────
    //     $red_name    = $this->input->post('red_name');
    //     $raw_red     = $this->input->post('red_diff');
    //     $yellow_name = $this->input->post('yellow_name');
    //     $raw_yellow  = $this->input->post('yellow_diff');
    //     $green_name  = $this->input->post('green_name');
    //     $raw_green   = $this->input->post('green_diff');

    //     // Explicitly check if the user selected/filled out each specific filter
    //     $has_red    = ($raw_red !== null && $raw_red !== '');
    //     $has_yellow = ($raw_yellow !== null && $raw_yellow !== '');
    //     $has_green  = ($raw_green !== null && $raw_green !== '');

    //     $red_diff    = $has_red    ? (float)$raw_red    : 0.0;
    //     $yellow_diff = $has_yellow ? (float)$raw_yellow : 0.0;
    //     $green_diff  = $has_green  ? (float)$raw_green  : 0.0;

    //     $data['colorConfig'] = [
    //         'red'    => ['name' => $red_name,    'diff' => $red_diff],
    //         'yellow' => ['name' => $yellow_name, 'diff' => $yellow_diff],
    //         'green'  => ['name' => $green_name,  'diff' => $green_diff],
    //     ];

    //     // ── Run exactly ONE single query globally ───────────────────────
    //     $sql = "
    //     SELECT
    //         p.project_title_hi,
    //         p.project_title,
    //         p.project_id,
    //         p.project_department_id,
    //         p.executing_agency_id,
    //         p.project_districts_id,
    //         DATE_FORMAT(p.mantri_approval_date, '%d-%m-%Y')            AS mantri_approval_date,
    //         ROUND(p.mantri_sanctioned_amount / 10000000, 2)            AS mantri_sanctioned_amount_in_crore,
    //         ROUND(p.administrative_sanction_amount / 10000000, 2)      AS administrative_sanctioned_amount_in_crore,
    //         DATE_FORMAT(p.work_order_issued_date, '%d-%m-%Y')          AS work_order_issued_date,
    //         DATE_FORMAT(p.expected_completion_date, '%d-%m-%Y')        AS completionDateAsPerAgreement,
    //         DATEDIFF(p.expected_completion_date, CURDATE())            AS completionDateAsPerAgreementDays,
    //         DATE_FORMAT(p.calculated_expectedEndDateValue, '%d-%m-%Y') AS expectedCompleteionDateAsPerProjectPlan,
    //         DATEDIFF(p.calculated_expectedEndDateValue, CURDATE())     AS expectedCompleteionDateAsPerProjectPlanDays,
    //         ROUND(p.requiredPhysicalPercentage, 2)                     AS expectedPhysicalProgress,
    //         ROUND(p.physical_progress, 2)                              AS actualPhysicalProgress,
    //         ROUND(p.financial_progress, 2)                             AS financial_progress_percentage,
    //         NULLIF(ROUND(p.fund_disbursed / 10000000, 2), 0)           AS financial_progress_cost,
    //         a.agency_name   AS department,
    //         b.agency_name   AS agency,
    //         d.district_name AS district,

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

    //         GROUP_CONCAT(
    //             IF(
    //                 dam.fund_sanctioned_amount IS NOT NULL AND dam.fund_sanctioned_amount > 0,
    //                 ROUND(dam.fund_sanctioned_amount / 10000000, 2),
    //                 '0.00'
    //             ) ORDER BY dam.donar_agency_mapping_id SEPARATOR ', '
    //         ) AS fund_type_cost,

    //         remark.project_remark  AS latest_remark,
    //         remark.creator_name    AS remark_by,
    //         remark.created_date    AS remark_date,

    //         NULLIF(ROUND(IFNULL(uc_sum.total_uc_amount, 0) / 10000000, 2), 0)     AS total_uc_amount,
    //         NULLIF(ROUND(IFNULL(pwfdp_sum.simhasth_process, 0) / 10000000, 2), 0) AS total_process_amount

    //     FROM tbl_project p
    //     JOIN tbl_agency    a ON a.agency_id = p.project_department_id
    //     JOIN tbl_agency    b ON b.agency_id = p.executing_agency_id
    //     JOIN tbl_districts d ON d.id        = p.project_districts_id

    //     LEFT JOIN tbl_project_donar_agency_mapping dam ON dam.project_id = p.project_id AND dam.agency_id > 0
    //     LEFT JOIN tbl_agency c ON c.agency_id = dam.agency_id

    //     LEFT JOIN (
    //         SELECT project_id, SUM(project_process_amount) AS simhasth_process
    //         FROM tbl_project_wise_fund_demand_process
    //         WHERE is_deleted = 0
    //         GROUP BY project_id
    //     ) pwfdp_sum ON pwfdp_sum.project_id = p.project_id

    //     LEFT JOIN (
    //         SELECT r1.fk_project_id, r1.project_remark,
    //             u.user_full_name AS creator_name,
    //             r1.created_date
    //         FROM tbl_project_remark r1
    //         LEFT JOIN tbl_user u ON u.user_id = r1.created_by
    //         WHERE r1.id = (
    //             SELECT MAX(r2.id) FROM tbl_project_remark r2
    //             WHERE r2.fk_project_id = r1.fk_project_id
    //         )
    //     ) remark ON remark.fk_project_id = p.project_id

    //     LEFT JOIN (
    //         SELECT project_id, SUM(uc_amount) AS total_uc_amount
    //         FROM tbl_project_agency_uc
    //         GROUP BY project_id
    //     ) uc_sum ON uc_sum.project_id = p.project_id

    //     WHERE p.project_status = 1
    //     AND p.is_deleted     = 0
    //     AND EXISTS (
    //         SELECT 1 FROM tbl_user_project up
    //         WHERE up.project_id     = p.project_id
    //             AND up.user_id        = $userId
    //             AND up.allowed_status = 1
    //     )
    //     $condi

    //     GROUP BY p.project_id
    //     ORDER BY d.district_name DESC, a.agency_name, b.agency_name
    //     ";

    //     $projects = $this->CommonMdl->rawQueryObj($sql);
    //     $groupedProgress = [];

    //     if (!empty($projects)) {
    //         foreach ($projects as $proj) {
    //             // ── Structural data parsing ─────────────────────────────────
    //             $ntEmpty      = !empty($proj->expectedPhysicalProgress);
    //             $expectedPhys = isset($proj->expectedPhysicalProgress) ? (float)$proj->expectedPhysicalProgress : 0.0;
    //             $actualPhys   = isset($proj->actualPhysicalProgress)   ? (float)$proj->actualPhysicalProgress   : 0.0;
    //             $actualFin    = isset($proj->financial_progress_percentage) ? (float)$proj->financial_progress_percentage : 0.0;

    //             // Direct tracking metrics
    //             $physicalDiff  = $expectedPhys - $actualPhys;
    //             $financialDiff = $actualPhys - $actualFin;

    //             // Strict evaluation check if financial progress is completely missing/null
    //             $isFinEmpty = (!isset($proj->financial_progress_percentage) || $proj->financial_progress_percentage === null || $proj->financial_progress_percentage === '');

    //             if ($ntEmpty) {
    //                 // RULE: If financial progress is null and actual physical >= expected physical, force Green
    //                 if ($isFinEmpty && $actualPhys >= $expectedPhys) {
    //                     $proj->row_color = 'green';
    //                 } else {
    //                     // Otherwise evaluate standard rules
    //                     if ($physicalDiff < 0) {
    //                         // Physical progress is ahead, check financial deviation
    //                         $effectiveDiff = $financialDiff;
    //                     } else {
    //                         // Find the maximum lag variant
    //                         $effectiveDiff = max($physicalDiff, $financialDiff);
    //                     }

    //                     // ── Dynamic Waterfall Alert Assignment ──────────────────────
    //                     if ($has_red && $effectiveDiff >= $red_diff) {
    //                         $proj->row_color = 'red';
    //                     }
    //                     elseif ($has_yellow && $effectiveDiff >= $yellow_diff) {
    //                         $proj->row_color = 'yellow';
    //                     }
    //                     elseif ($has_green && $effectiveDiff <= $green_diff) {
    //                         $proj->row_color = 'green';
    //                     }
    //                     else {
    //                         $proj->row_color = 'white';
    //                     }
    //                 }
    //             } else {
    //                 $proj->row_color = 'white';
    //             }

    //             // Map keys explicitly based on database references
    //             $idFields = [
    //                 0 => $proj->project_districts_id,
    //                 1 => $proj->project_department_id,
    //                 2 => $proj->executing_agency_id
    //             ];

    //             $nameFields = [
    //                 0 => $proj->district,
    //                 1 => $proj->department,
    //                 2 => $proj->agency
    //             ];

    //             // Build structural dynamic hierarchy mapping index
    //             $groupKey = $idFields[$l1] . '_' . $idFields[$l2] . '_' . $idFields[$l3];

    //             if (!isset($groupedProgress[$groupKey])) {
    //                 $groupedProgress[$groupKey] = [
    //                     'level1'        => $nameFields[$l1],
    //                     'level2'        => $nameFields[$l2],
    //                     'level3'        => $nameFields[$l3],
    //                     'department'    => $proj->department,
    //                     'department_id' => $proj->project_department_id,
    //                     'agency'        => $proj->agency,
    //                     'agency_id'     => $proj->executing_agency_id,
    //                     'district'      => $proj->district,
    //                     'district_id'   => $proj->project_districts_id,
    //                     'projects'      => []
    //                 ];
    //             }

    //             $groupedProgress[$groupKey]['projects'][] = $proj;
    //         }
    //     }

    //     $data['projectProgress'] = array_values($groupedProgress);

    //     // ── Level labels for view components ──────────────────────────────
    //     $labelMap = [
    //         0 => 'District',
    //         1 => 'Department',
    //         2 => 'Agency',
    //     ];

    //     $data['levelLabels'] = [
    //         $labelMap[$l1],
    //         $labelMap[$l2],
    //         $labelMap[$l3],
    //     ];

    //     $data['levelKeys'] = [
    //         $l1 => 'district',
    //         $l2 => 'department',
    //         $l3 => 'agency',
    //     ];

    //     $html = $this->load->view(
    //         'PMISReport/UrbanSimhasthReview/ProjectFinanceReportAjax11',
    //         $data,
    //         true
    //     );
    //     echo $html;
    // }



    public function ProjectFinanceReportAjax11()
    {
        // Prevent script timeouts for large data sets
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', '512M');

        $userId = (int)$this->session->userdata('cv_user_id');
        $condi  = $this->_getFilters();

        $data['title']          = "Project Progress History";
        $data['departmentList'] = $this->PMISModel->getDepartment($userId);
        $data['agencyList']     = $this->PMISModel->getAgency($userId);
        $data['districtList']   = $this->PMISModel->getDistrict($userId);

        $data['filter_report_name'] = $this->input->post('filter_report_name');
        $data['filter_report_date'] = $this->input->post('filter_report_date');

        // ── Level indexes ──────────────────────────────────────────────
        // 0 = district, 1 = department, 2 = agency
        $l1 = (int)$this->input->post('reprot_level_1');
        $l2 = (int)$this->input->post('reprot_level_2');
        $l3 = (int)$this->input->post('reprot_level_3');

        // ── Color thresholds with defaults ────────────────────────────
        $red_name    = $this->input->post('red_name');
        $red_diff    = (float)$this->input->post('red_diff');
        $yellow_name = $this->input->post('yellow_name');
        $yellow_diff = (float)$this->input->post('yellow_diff');
        $green_name  = $this->input->post('green_name');
        $green_diff  = (float)$this->input->post('green_diff');

        $data['colorConfig'] = [
            'red'    => ['name' => $red_name,    'diff' => $red_diff],
            'yellow' => ['name' => $yellow_name, 'diff' => $yellow_diff],
            'green'  => ['name' => $green_name,  'diff' => $green_diff],
        ];

        // ── OPTIMIZATION: Run exactly ONE single query globally ─────────
        $sql = "
        SELECT
            p.project_title_hi,
            p.project_title,
            p.project_id,
            p.project_department_id,
            p.executing_agency_id,
            p.project_districts_id,
            DATE_FORMAT(p.mantri_approval_date, '%d-%m-%Y')            AS mantri_approval_date,
            ROUND(p.mantri_sanctioned_amount / 10000000, 2)            AS mantri_sanctioned_amount_in_crore,
            ROUND(p.administrative_sanction_amount / 10000000, 2)      AS administrative_sanctioned_amount_in_crore,
            DATE_FORMAT(p.work_order_issued_date, '%d-%m-%Y')          AS work_order_issued_date,
            DATE_FORMAT(p.project_completion_date, '%d-%m-%Y')        AS completionDateAsPerAgreement,
            DATEDIFF(p.project_completion_date, CURDATE())            AS completionDateAsPerAgreementDays,
            DATE_FORMAT(p.calculated_expectedEndDateValue, '%d-%m-%Y') AS expectedCompleteionDateAsPerProjectPlan,
            DATEDIFF(p.calculated_expectedEndDateValue, CURDATE())     AS expectedCompleteionDateAsPerProjectPlanDays,
            ROUND(p.requiredPhysicalPercentage, 2)                     AS expectedPhysicalProgress,
            ROUND(p.physical_progress, 2)                              AS actualPhysicalProgress,
            ROUND(p.financial_progress, 2)                             AS financial_progress_percentage,
            NULLIF(ROUND(p.fund_disbursed / 10000000, 2), 0)           AS financial_progress_cost,
            a.agency_name   AS department,
            b.agency_name   AS agency,
            d.district_name AS district,

            GROUP_CONCAT(
                CASE
                    WHEN c.agency_role_id = 4 THEN 'Department'
                    WHEN c.agency_id = 223   THEN 'Simhasth'
                    WHEN c.agency_id = 224   THEN 'PPP'
                    WHEN c.agency_id = 228   THEN 'AMRUT'
                    WHEN c.agency_id = 230   THEN 'CSR'
                    WHEN c.agency_id = 231   THEN 'Mandir'
                    WHEN c.agency_id = 331   THEN 'NCAP'
                    ELSE 'Pending'
                END ORDER BY dam.donar_agency_mapping_id SEPARATOR ', '
            ) AS fund_type,

            GROUP_CONCAT(
                IF(
                    dam.fund_sanctioned_amount IS NOT NULL AND dam.fund_sanctioned_amount > 0,
                    ROUND(dam.fund_sanctioned_amount / 10000000, 2),
                    '0.00'
                ) ORDER BY dam.donar_agency_mapping_id SEPARATOR ', '
            ) AS fund_type_cost,

            remark.project_remark  AS latest_remark,
            remark.creator_name    AS remark_by,
            remark.created_date    AS remark_date,

            NULLIF(ROUND(IFNULL(uc_sum.total_uc_amount, 0) / 10000000, 2), 0)     AS total_uc_amount,
            NULLIF(ROUND(IFNULL(pwfdp_sum.simhasth_process, 0) / 10000000, 2), 0) AS total_process_amount

            FROM tbl_project p
            JOIN tbl_agency    a ON a.agency_id = p.project_department_id
            JOIN tbl_agency    b ON b.agency_id = p.executing_agency_id
            JOIN tbl_districts d ON d.id        = p.project_districts_id

            LEFT JOIN tbl_project_donar_agency_mapping dam ON dam.project_id = p.project_id AND dam.agency_id > 0 and dam.status=1
            LEFT JOIN tbl_agency c ON c.agency_id = dam.agency_id

            LEFT JOIN (
                SELECT project_id, SUM(project_process_amount) AS simhasth_process
                FROM tbl_project_wise_fund_demand_process
                WHERE is_deleted = 0
                GROUP BY project_id
            ) pwfdp_sum ON pwfdp_sum.project_id = p.project_id

            LEFT JOIN (
                SELECT r1.fk_project_id, r1.project_remark,
                    u.user_full_name AS creator_name,
                    r1.created_date
                FROM tbl_project_remark r1
                LEFT JOIN tbl_user u ON u.user_id = r1.created_by
                WHERE r1.id = (
                    SELECT MAX(r2.id) FROM tbl_project_remark r2
                    WHERE r2.fk_project_id = r1.fk_project_id
                )
            ) remark ON remark.fk_project_id = p.project_id

            LEFT JOIN (
                SELECT project_id, SUM(uc_amount) AS total_uc_amount
                FROM tbl_project_agency_uc
                GROUP BY project_id
            ) uc_sum ON uc_sum.project_id = p.project_id

            WHERE p.project_status = 1
            AND p.is_deleted     = 0
            AND EXISTS (
                SELECT 1 FROM tbl_user_project up
                WHERE up.project_id     = p.project_id
                    AND up.user_id        = $userId
                    AND up.allowed_status = 1
            )
            $condi

            GROUP BY p.project_id
            ORDER BY d.district_name DESC, a.agency_name, b.agency_name
        ";

        $projects = $this->CommonMdl->rawQueryObj($sql);
        $groupedProgress = [];

        if (!empty($projects)) {
            foreach ($projects as $proj) {
                // ── Structural color variance math ───────────────────────────
                $ntEmpty = !empty($proj->expectedPhysicalProgress);
                $expectedPhys = isset($proj->expectedPhysicalProgress) ? (float)$proj->expectedPhysicalProgress : 0.0;
                $actualPhys   = isset($proj->actualPhysicalProgress)   ? (float)$proj->actualPhysicalProgress   : 0.0;
                $actualFin    = isset($proj->financial_progress_percentage) ? (float)$proj->financial_progress_percentage : 0.0;

                // 2. Calculate deviations
                $physicalDiff  = $expectedPhys - $actualPhys; // For your case: 100.00 - 100.00 = 0.00
                $financialDiff = $actualPhys - $actualFin;   // For your case: 100.00 - 30.52 = 69.48

                // 3. Top-Down Waterfall Evaluation
                $green_color = ($physicalDiff < 0 || ($physicalDiff == 0 && $financialDiff <= $green_diff) || ($physicalDiff == 0 && (empty($proj->financial_progress_percentage))) || ($physicalDiff <= $green_diff && $financialDiff <= $green_diff) || (empty($proj->financial_progress_percentage) && $physicalDiff <= $green_diff));
                $yellow_color = (($physicalDiff <= $green_diff && $financialDiff <= ($yellow_diff + 1)) || ($physicalDiff == 0 && $financialDiff <= ($yellow_diff + 1)) || ($physicalDiff <= ($yellow_diff + 1) && $financialDiff <= ($yellow_diff + 1)) || (empty($proj->financial_progress_percentage) && $physicalDiff <= ($yellow_diff + 1)));
                $red_color = (($physicalDiff > $red_diff) || ($financialDiff > $red_diff) || ($physicalDiff <= ($yellow_diff + 1) && $financialDiff > $red_diff) || ($physicalDiff == 0 && $financialDiff > $red_diff) || ($physicalDiff > $red_diff  && $financialDiff >  $red_diff) || (empty($proj->financial_progress_percentage) && $physicalDiff > $red_diff));

                if ($ntEmpty && (!empty($green_diff)) && $green_color) {
                    $proj->row_color = 'green';
                } elseif ($ntEmpty && (!empty($yellow_diff)) && $yellow_color) {
                    $proj->row_color = 'yellow';
                } elseif ($ntEmpty && (!empty($red_diff)) && $red_color) {
                    $proj->row_color = 'red';
                } else {
                    $proj->row_color = 'white';
                }




                // if($ntEmpty &&!empty( $green_diff) && ($physicalDiff<=0 ||$physicalDiff==0)){
                //      $proj->row_color = 'green';
                // }
                // elseif ($ntEmpty && !empty( $red_diff)&&($physicalDiff >= $red_diff || $financialDiff >= $red_diff)) {
                //     // If EITHER metric reaches or exceeds the red threshold, mark it Red immediately
                //     $proj->row_color = 'red';
                // } elseif ($ntEmpty && !empty( $yellow_diff)&& ($physicalDiff >= $yellow_diff || $financialDiff >= $yellow_diff)) {
                //     // If it's not red, but exceeds the yellow warning threshold, mark it Yellow
                //     $proj->row_color = 'yellow';
                // } elseif ($ntEmpty && !empty( $green_diff)&& ($physicalDiff <= $green_diff && $financialDiff <= $green_diff)) {
                //     // If both parameters are safely within acceptable green limits
                //     $proj->row_color = 'green';
                // } else {
                //     // Fallback if thresholds are unconfigured or data doesn't match boundaries
                //     $proj->row_color = 'white';
                // }

                // Map keys explicitly based on database references
                $idFields = [
                    0 => $proj->project_districts_id,
                    1 => $proj->project_department_id,
                    2 => $proj->executing_agency_id
                ];

                $nameFields = [
                    0 => $proj->district,
                    1 => $proj->department,
                    2 => $proj->agency
                ];

                // Build structural dynamic hierarchy mapping index
                $groupKey = $idFields[$l1] . '_' . $idFields[$l2] . '_' . $idFields[$l3];

                if (!isset($groupedProgress[$groupKey])) {
                    $groupedProgress[$groupKey] = [
                        'level1'        => $nameFields[$l1],
                        'level2'        => $nameFields[$l2],
                        'level3'        => $nameFields[$l3],
                        'department'    => $proj->department,
                        'department_id' => $proj->project_department_id,
                        'agency'        => $proj->agency,
                        'agency_id'     => $proj->executing_agency_id,
                        'district'      => $proj->district,
                        'district_id'   => $proj->project_districts_id,
                        'projects'      => []
                    ];
                }

                $groupedProgress[$groupKey]['projects'][] = $proj;
            }
        }

        $data['projectProgress'] = array_values($groupedProgress);
        // echo "<pre>";
        // print_r($data['projectProgress']);


        // ── Level labels for view components ──────────────────────────────
        $labelMap = [
            0 => 'District',
            1 => 'Department',
            2 => 'Agency',
        ];

        $data['levelLabels'] = [
            $labelMap[$l1],
            $labelMap[$l2],
            $labelMap[$l3],
        ];

        $data['levelKeys'] = [
            $l1 => 'district',
            $l2 => 'department',
            $l3 => 'agency',
        ];
        $data['districtSummary']   = $this->districtFundSummary();
        $data['departmentSummary'] = $this->departmentWiseFundSummary();
        $data['agencySummary']     = $this->agnecyWiseFundSummary();

        $html = $this->load->view(
            'PMISReport/UrbanSimhasthReview/ProjectFinanceReportAjax11',
            $data,
            true
        );
        echo $html;
    }
    public function ExportPptDirect()
    {
        // ini_set('max_execution_time', 300);
        // ini_set('memory_limit', '512M');
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', '512M');

        // Silence ALL error output for a binary endpoint. Log to file only.
        ini_set('display_errors', '0');
        ini_set('log_errors', '1');
        ini_set('error_log', FCPATH . 'application/logs/pptx_export.log'); // a writable path
        error_reporting(0);


        $this->load->helper('pptx_export');

        $userId = (int)$this->session->userdata('cv_user_id');
        $condi  = $this->_getFilters();

        $l1 = (int)$this->input->post('reprot_level_1');
        $l2 = (int)$this->input->post('reprot_level_2');
        $l3 = (int)$this->input->post('reprot_level_3');

        $red_diff    = (float)($this->input->post('red_diff')    ?: 25);
        $yellow_diff = (float)($this->input->post('yellow_diff') ?: 24);
        $green_diff  = (float)($this->input->post('green_diff')  ?: 10);

        $filter_report_name = $this->input->post('filter_report_name') ?: 'समीक्षा बैठक';
        $filter_report_date = $this->input->post('filter_report_date') ?: date('d.m.Y');

        $labelMap = [0 => 'District', 1 => 'Department', 2 => 'Agency'];

        // ── Project SQL ───────────────────────────────────────────────
        $sql = "SELECT
        p.project_title_hi, p.project_title, p.project_id,
        p.project_department_id, p.executing_agency_id, p.project_districts_id,
        ROUND(p.requiredPhysicalPercentage, 2)                AS expectedPhysicalProgress,
        ROUND(p.physical_progress, 2)                         AS actualPhysicalProgress,
        ROUND(p.financial_progress, 2)                        AS financial_progress_percentage,
        DATE_FORMAT(p.mantri_approval_date, '%d-%m-%Y')       AS mantri_approval_date,
        ROUND(p.mantri_sanctioned_amount / 10000000, 2)       AS mantri_cost,
        ROUND(p.administrative_sanction_amount / 10000000, 2) AS aa_cost,
        DATE_FORMAT(p.work_order_issued_date, '%d-%m-%Y')     AS wo,
        DATE_FORMAT(p.project_completion_date, '%d-%m-%Y')   AS completion,
        a.agency_name   AS department,
        b.agency_name   AS agency,
        d.district_name AS district,
          GROUP_CONCAT(
                CASE
                    WHEN c.agency_role_id = 4 THEN 'Department'
                    WHEN c.agency_id = 223   THEN 'Simhasth'
                    WHEN c.agency_id = 224   THEN 'PPP'
                    WHEN c.agency_id = 228   THEN 'AMRUT'
                    WHEN c.agency_id = 230   THEN 'CSR'
                    WHEN c.agency_id = 231   THEN 'Mandir'
                    WHEN c.agency_id = 331   THEN 'NCAP'
                    ELSE 'Pending'
                END ORDER BY dam.donar_agency_mapping_id SEPARATOR ', '
            ) AS fund_type,

            GROUP_CONCAT(
                IF(
                    dam.fund_sanctioned_amount IS NOT NULL AND dam.fund_sanctioned_amount > 0,
                    ROUND(dam.fund_sanctioned_amount / 10000000, 2),
                    '0.00'
                ) ORDER BY dam.donar_agency_mapping_id SEPARATOR ', '
            ) AS fund_type_cost,
        remark.project_remark AS latest_remark
        FROM tbl_project p
        JOIN tbl_agency    a ON a.agency_id = p.project_department_id
        JOIN tbl_agency    b ON b.agency_id = p.executing_agency_id
        JOIN tbl_districts d ON d.id        = p.project_districts_id
        LEFT JOIN tbl_project_donar_agency_mapping dam ON dam.project_id = p.project_id AND dam.agency_id > 0 and dam.status=1
        LEFT JOIN tbl_agency c ON c.agency_id = dam.agency_id
        LEFT JOIN (
            SELECT r1.fk_project_id, r1.project_remark
            FROM tbl_project_remark r1
            WHERE r1.id = (SELECT MAX(r2.id) FROM tbl_project_remark r2
                        WHERE r2.fk_project_id = r1.fk_project_id)
        ) remark ON remark.fk_project_id = p.project_id
        WHERE p.project_status = 1 AND p.is_deleted = 0
        AND EXISTS (SELECT 1 FROM tbl_user_project up
                    WHERE up.project_id = p.project_id
                    AND up.user_id = $userId AND up.allowed_status = 1)
        $condi
        GROUP BY p.project_id
        ORDER BY d.district_name, a.agency_name, b.agency_name";

        $projects = $this->CommonMdl->rawQueryObj($sql);

        // ── Group rows by district/dept/agency ────────────────────────
        $groupedRows = [];
        $sno         = 1;
        function pctClean($v)
        {
            if ($v === null || $v === '' || (float)$v <= 0) return '-';
            return number_format(round((float)$v, 2), 2, '.', '') . '%';
        }

        foreach ($projects as $proj) {
            $expectedPhys = (float)($proj->expectedPhysicalProgress      ?? 0);
            $actualPhys   = (float)($proj->actualPhysicalProgress        ?? 0);
            $actualFin    = (float)($proj->financial_progress_percentage ?? 0);
            $physDiff     = $expectedPhys - $actualPhys;
            $finDiff      = $actualPhys   - $actualFin;

            if ($expectedPhys > 0) {
                if ($physDiff <= $green_diff  && $finDiff <= $green_diff)  $color = 'green';
                elseif ($physDiff <= $yellow_diff && $finDiff <= $yellow_diff) $color = 'yellow';
                else                                                             $color = 'red';
            } else {
                $color = 'white';
            }

            $budgetLines = [];
            $fundTypes = array_map('trim', explode(',', $proj->fund_type ?? ''));
            $fundCosts = array_map('trim', explode(',', $proj->fund_type_cost ?? ''));
            foreach ($fundTypes as $i => $type) {
                if ($type === '') continue;
                $cost = $fundCosts[$i] ?? '';
                if ($cost !== '' && (float)$cost > 0) {
                    $budgetLines[] = $type . ' (' . $cost . ')';
                } else {
                    $budgetLines[] = $type;
                }
            }
            $budget = !empty($budgetLines) ? implode('<br>', $budgetLines) : '-';

            // ✅ Fix 1: Truncate remark hard at 60 chars
            $remark = trim($proj->latest_remark ?? '');
            if (mb_strlen($remark) > 60) {
                $remark = mb_substr($remark, 0, 57) . '…';
            }

            // ✅ Fix 2: Round percentages to 2 decimal places
            $targetStr = pctClean($expectedPhys);
            $actualStr = pctClean($actualPhys);
            $finStr    = pctClean($actualFin);

            $idFields   = [0 => $proj->project_districts_id, 1 => $proj->project_department_id, 2 => $proj->executing_agency_id];
            $nameFields = [0 => $proj->district, 1 => $proj->department, 2 => $proj->agency];
            $groupKey   = $idFields[$l1] . '_' . $idFields[$l2] . '_' . $idFields[$l3];

            if (!isset($groupedRows[$groupKey])) {
                $groupedRows[$groupKey] = [
                    'level1' => $nameFields[$l1],
                    'level2' => $nameFields[$l2],
                    'level3' => $nameFields[$l3],
                    'rows'   => [],
                ];
            }

            $groupedRows[$groupKey]['rows'][] = [
                'row_color'   => $color,
                '_sno'        => $sno++,
                'name'        => !empty($proj->project_title_hi) ? $proj->project_title_hi : $proj->project_title,
                'mantri'      => $proj->mantri_approval_date ?? '-',
                'budget'      => $budget,
                'mantri_cost' => $proj->mantri_cost > 0 ? number_format($proj->mantri_cost, 2) . ' Cr' : '-',
                'aa_cost'     => $proj->aa_cost     > 0 ? number_format($proj->aa_cost,     2) . ' Cr' : '-',
                'wo'          => $proj->wo          ?? '-',
                'completion'  => $proj->completion  ?? '-',
                'target'      => $targetStr,
                'actual'      => $actualStr,
                'fin'         => $finStr,
                'remark'      => $remark,
            ];
        }

        // ── Summary data ──────────────────────────────────────────────
        $districtSummary   = $this->districtFundSummary();
        $departmentSummary = $this->departmentWiseFundSummary();
        $agencySummary     = $this->agnecyWiseFundSummary();

        $sumKeys = [
            'project_count',
            'total_cost',
            'simhasth_cost',
            'department_cost',
            'pp_cost',
            'dpr_status',
            'technical_sanction_pending',
            'administrative_pending',
            'tender_pending',
            'work_order_count',
        ];

        $calcTotals = function ($data) use ($sumKeys) {
            $t = array_fill_keys($sumKeys, 0);
            foreach ($data as $r) {
                $r = (array)$r;
                foreach ($sumKeys as $k) $t[$k] += (float)($r[$k] ?? 0);
            }
            return array_map(fn($v) => ($v > 0 ? (floor($v) == $v ? (int)$v : round($v, 2)) : '-'), $t);
        };

        // ✅ Fix 3: Add _sno to all summary rows
        $addSno = function ($data) {
            $i = 1;
            return array_map(function ($r) use (&$i) {
                return array_merge(['_sno' => $i++], (array)$r);
            }, $data);
        };

        $districtSummaryN   = $addSno($districtSummary);
        $departmentSummaryN = $addSno($departmentSummary);
        $agencySummaryN     = $addSno($agencySummary);

        // ✅ Fix 3 + Fix 4: Summary column widths
        // District/dept/agency name gets more space, numeric cols shrunk
        // Percentages are integers so they're short — 5% width each
        $districtColumns = [
            '_sno'                       => 'क्र.',   // 4%
            'district'                   => 'जिला',   // 20% — wide
            'project_count'              => 'संख्या', // 5%
            'total_cost'                 => 'लागत',   // 8%
            'simhasth_cost'              => 'सिंहस्थ', // 8%
            'department_cost'            => 'विभागीय', // 8%
            'pp_cost'                    => 'पीपीपी', // 6%
            'dpr_status'                 => 'DPR',    // 5%
            'technical_sanction_pending' => 'तक. स्वी.', // 7%
            'administrative_pending'     => 'प्रशा.',  // 7%
            'tender_pending'             => 'निविदा',  // 7%
            'work_order_count'           => 'कार्य',   // 7%
        ];
        // ✅ widths must sum to 100
        $districtWidths = [4, 20, 5, 8, 8, 8, 6, 5, 7, 7, 7, 7];

        $deptColumns = [
            '_sno'                       => 'क्र.',
            'department'                 => 'विभाग',   // ✅ wide
            'project_count'              => 'संख्या',
            'total_cost'                 => 'लागत',
            'simhasth_cost'              => 'सिंहस्थ',
            'department_cost'            => 'विभागीय',
            'pp_cost'                    => 'पीपीपी',
            'dpr_status'                 => 'DPR',
            'technical_sanction_pending' => 'तक. स्वी.',
            'administrative_pending'     => 'प्रशा.',
            'tender_pending'             => 'निविदा',
            'work_order_count'           => 'कार्य',
        ];
        $deptWidths = [4, 20, 5, 8, 8, 8, 6, 5, 7, 7, 7, 7];

        $agencyColumns = [
            '_sno'                       => 'क्र.',
            'department'                 => 'विभाग',   // ✅ wide
            'agency'                     => 'एजेंसी',  // ✅ wide
            'project_count'              => 'संख्या',
            'total_cost'                 => 'लागत',
            'simhasth_cost'              => 'सिंहस्थ',
            'department_cost'            => 'विभागीय',
            'pp_cost'                    => 'पीपीपी',
            'dpr_status'                 => 'DPR',
            'technical_sanction_pending' => 'तक. स्वी.',
            'administrative_pending'     => 'प्रशा.',
            'tender_pending'             => 'निविदा',
            'work_order_count'           => 'कार्य',
        ];
        $agencyWidths = [3, 22, 15, 5, 7, 7, 7, 5, 5, 5, 5, 5, 5];

        // ✅ Fix 5: Project columns — no district/dept/agency (in dept_bar)
        $projectColumns = [
            '_sno'        => 'क्र.',
            'name'        => 'कार्य का नाम',
            'mantri'      => 'मंत्री मंडलीय समिति द्वारा अनुशंसित',
            'budget'      => 'बजट प्रावधान',
            'mantri_cost' => 'मंत्री मंडलीय समिति द्वारा अनुशंसित लागत (करोड़)',
            'aa_cost'     => 'AA Cost (करोड़)',
            'wo'          => 'कार्यादेश दिनांक',
            'completion'  => 'कार्य पूर्णता की दिनांक',
            'target'      => 'लक्षित भौतिक प्रगति %',
            'actual'      => 'प्राप्त भौतिक प्रगति %',
            'fin'         => 'वित्तीय प्रगति %',
            'remark'      => 'रिमार्क',
        ];
        // $projectWidths = [3, 30, 8, 8, 8, 8, 8, 6, 6, 6, 10];
        $projectWidths = [3, 24, 7, 9, 7, 7, 7, 7, 5, 5, 5, 8];

        // ── Build per-group project sections ─────────────────────────
        $projectSections = [];
        foreach ($groupedRows as $group) {
            $l0Label = ($labelMap[$l1] ?? 'L1') . ' : ' . $group['level1'];
            $l1Label = ($labelMap[$l2] ?? 'L2') . ' : ' . $group['level2'];
            $l2Label = ($labelMap[$l3] ?? 'L3') . ' : ' . $group['level3'];

            $projectSections[] = [
                'section_title'      => 'Project Details',
                'hide_page_in_title' => true,
                'hide_title_bar'     => true,
                'rows'               => $group['rows'],
                'columns'            => $projectColumns,
                'col_widths'         => $projectWidths,
                'color_key'          => 'row_color',
                'header_bg'          => 'FFC000',
                'header_color'       => '1A1A1A',
                'title_bg'           => '1e2130',
                'title_color'        => 'FFFFFF',
                'font_size_td'       => 800,
                'font_size_hd'       => 850,
                'dept_bar'           => [$l0Label, $l1Label, $l2Label],
                'rows_per_slide'     => 5,
                'row_height'         => 650000,  // ← fixed for ALL project slides
            ];
        }

        $allSections = array_merge(
            [
                [
                    'section_title' => ' District Wise Summary',
                    'rows'          => $districtSummaryN,
                    'columns'       => $districtColumns,
                    'col_widths'    => $districtWidths,
                    'header_bg'     => 'FFC000',
                    'header_color' => '1A1A1A',
                    'title_bg'      => '1e2130',
                    'title_color'  => 'FFFFFF',
                    'font_size_td'  => 800,
                    'font_size_hd'  => 850,
                    'totals'        => array_merge(['_sno' => ''], $calcTotals($districtSummary)),
                    'totals_label'  => 'योग',
                    'rows_per_slide' => 10,
                    'row_height'    => 300000,
                ],
                [
                    'section_title' => ' Department Wise Summary',
                    'rows'          => $departmentSummaryN,
                    'columns'       => $deptColumns,
                    'col_widths'    => $deptWidths,
                    'header_bg'     => 'FFC000',
                    'title_bg'      => '1e2130',
                    'title_color' => 'FFFFFF',
                    'font_size_td'  => 800,
                    'font_size_hd' => 850,
                    'totals'        => array_merge(['_sno' => ''], $calcTotals($departmentSummary)),
                    'totals_label'  => 'योग',
                    'rows_per_slide' => 10,
                    'row_height'    => 300000,
                ],
                [
                    'section_title' => ' Agency Wise Summary',
                    'rows'          => $agencySummaryN,
                    'columns'       => $agencyColumns,
                    'col_widths'    => $agencyWidths,
                    'header_bg'     => 'FFC000',
                    'title_bg'      => '1e2130',
                    'title_color' => 'FFFFFF',
                    'font_size_td'  => 800,
                    'font_size_hd' => 850,
                    // 'totals'        => array_merge(['_sno' => '', 'agency' => ''], $calcTotals($agencySummary)),
                    'totals' => array_merge(['_sno' => '', 'department' => '', 'agency' => ''], $calcTotals($agencySummary)),
                    'totals_label'  => 'योग',
                    'rows_per_slide' => 10,
                    'row_height'    => 300000,
                ],
            ],
            $projectSections
        );

        pptx_export_sections($allSections, [
            'title'        => 'Urban Simhasth Review',
            'filename'     => 'UrbanSimhasthReview_' . date('d-m-Y'),
            'slide_width'  => 9144000,
            'slide_height' => 5143500,
            'title_slide'  => [
                'main_title'  => 'सिंहस्थ 2028',
                'subtitle'    => $filter_report_name,
                'date'        => $filter_report_date,
                'footer_text' => 'मध्य प्रदेश शासन',
                'bg_color'    => 'FCD667',
                'text_color'  => '000000',
            ],
        ]);
    }
    public function districtFundSummary()
    {
        $user_id = (int)$this->session->userdata('cv_user_id');
        $condi  = $this->_getFilters();

        $sql = "
        SELECT

        d.district_name AS district,
        COUNT(DISTINCT p.project_id) AS project_count,
        ROUND(SUM(p.proposed_tentative_cost) / 10000000, 2) AS total_cost,
        ROUND(SUM(p.mantri_sanctioned_amount) / 10000000, 2) AS mantri_total_cost,
        ROUND(SUM(IFNULL(d_agg.simhasth_sanctioned, 0)) / 10000000, 2) AS simhasth_cost,
        ROUND(SUM(IFNULL(d_agg.dept_sanctioned, 0)) / 10000000, 2) AS department_cost,
        ROUND(SUM(IFNULL(d_agg.pp_sanctioned, 0)) / 10000000, 2) AS pp_cost,
                ROUND(
            (
                SUM(IFNULL(d_agg.simhasth_sanctioned, 0)) +
                SUM(IFNULL(d_agg.dept_sanctioned, 0)) +
                SUM(IFNULL(d_agg.pp_sanctioned, 0))
            ) / 10000000,
            2
        ) AS total_amount,
        SUM(CASE WHEN p.dpr_status=1 THEN 1 ELSE 0 END) AS dpr_status,
        SUM(CASE WHEN p.technical_sanction=2 THEN 1 ELSE 0 END) AS technical_sanction_pending,
        SUM(CASE WHEN (p.technical_sanction=1 AND p.administrative_sanction = 2 ) OR (p.dpr_status=4 AND p.administrative_sanction = 2) THEN 1 ELSE 0 END) AS administrative_pending,
        SUM(CASE WHEN (p.tender_published = 1 AND (p.tender_successful = 0 OR p.tender_successful = 2)) AND (p.tender_published=1 AND (p.loi_issued=0 OR p.loi_issued IS NULL)) THEN 1 ELSE 0 END) AS tender_pending,
        SUM(CASE WHEN p.loi_issued=1 THEN 1 ELSE 0 END) AS loi_issued,
        SUM(CASE WHEN p.agreement_signed=1 THEN 1 ELSE 0 END) AS agreement_signed,
        SUM(CASE WHEN p.work_order_issued = 1 THEN 1 ELSE 0 END) AS work_order_count,
        ROUND(IFNULL(dept_fd.total_demand, 0) / 10000000, 2) AS fund_demand,
        ROUND(IFNULL(dept_fd.total_process, 0) / 10000000, 2) AS fund_disbursed
        FROM tbl_project p
        JOIN tbl_agency a ON a.agency_id = p.project_department_id
        JOIN tbl_user_project up ON up.project_id = p.project_id
        JOIN tbl_districts d ON d.id        = p.project_districts_id
        LEFT JOIN (
        SELECT
            dam.project_id,
            SUM(CASE WHEN dam.agency_id = 223 THEN dam.fund_sanctioned_amount ELSE 0 END) AS simhasth_sanctioned,
            SUM(CASE WHEN dam.agency_id = p_inner.project_department_id OR dam.agency_id=258 THEN dam.fund_sanctioned_amount ELSE 0 END) AS dept_sanctioned,
            SUM(CASE WHEN dam.agency_id != 223 AND dam.agency_id != p_inner.project_department_id AND dam.agency_id != 258 THEN dam.fund_sanctioned_amount ELSE 0 END) AS pp_sanctioned
        FROM tbl_project_donar_agency_mapping dam
        JOIN tbl_project p_inner ON p_inner.project_id = dam.project_id
        WHERE dam.status=1
        GROUP BY dam.project_id
        ) d_agg ON d_agg.project_id = p.project_id

        LEFT JOIN (
        SELECT
            department_id,
            SUM(demand_amount) AS total_demand,
            SUM(processed_amt) AS total_process
        FROM tbl_fund_demand
        WHERE is_deleted = 0
        GROUP BY department_id
        ) dept_fd ON dept_fd.department_id = a.agency_id

        WHERE p.is_deleted = 0
        AND p.project_status = 1
        AND up.user_id = {$user_id}
        AND up.allowed_status = 1
        $condi

        GROUP BY  d.district_name
        ORDER BY a.agency_name;

        ";
        // echo $sql;

        return $this->CustomMdl->rawQueryObject($sql);
    }
    public function departmentWiseFundSummary()
    {
        $user_id = (int)$this->session->userdata('cv_user_id');
        $condi  = $this->_getFilters();

        $sql = "
        SELECT
        a.agency_id as department_id,
        a.agency_name AS department,
        COUNT(DISTINCT p.project_id) AS project_count,
        ROUND(SUM(p.proposed_tentative_cost) / 10000000, 2) AS total_cost,
        ROUND(SUM(p.mantri_sanctioned_amount) / 10000000, 2) AS mantri_total_cost,
        ROUND(SUM(IFNULL(d_agg.simhasth_sanctioned, 0)) / 10000000, 2) AS simhasth_cost,
        ROUND(SUM(IFNULL(d_agg.dept_sanctioned, 0)) / 10000000, 2) AS department_cost,
        ROUND(SUM(IFNULL(d_agg.pp_sanctioned, 0)) / 10000000, 2) AS pp_cost,
            ROUND(
            (
                SUM(IFNULL(d_agg.simhasth_sanctioned, 0)) +
                SUM(IFNULL(d_agg.dept_sanctioned, 0)) +
                SUM(IFNULL(d_agg.pp_sanctioned, 0))
            ) / 10000000,
            2
        ) AS total_amount,
        SUM(CASE WHEN p.dpr_status=1 THEN 1 ELSE 0 END) AS dpr_status,
        SUM(CASE WHEN p.technical_sanction=2 THEN 1 ELSE 0 END) AS technical_sanction_pending,
        SUM(CASE WHEN (p.technical_sanction=1 AND p.administrative_sanction = 2 ) OR (p.dpr_status=4 AND p.administrative_sanction = 2) THEN 1 ELSE 0 END) AS administrative_pending1,
        SUM(CASE WHEN (p.administrative_sanction = 2) THEN 1 ELSE 0 END) AS administrative_pending,
        SUM(CASE WHEN (p.tender_published = 1 AND (p.tender_successful = 0 OR p.tender_successful = 2)) AND (p.tender_published=1 AND (p.loi_issued=0 OR p.loi_issued IS NULL)) THEN 1 ELSE 0 END) AS tender_pending1,
        SUM(CASE WHEN (p.tender_successful = 0 OR p.tender_successful = 2) THEN 1 ELSE 0 END) AS tender_pending,
        SUM(CASE WHEN p.loi_issued=1 THEN 1 ELSE 0 END) AS loi_issued,
        SUM(CASE WHEN p.agreement_signed=1 THEN 1 ELSE 0 END) AS agreement_signed,
        SUM(CASE WHEN p.work_order_issued = 1 THEN 1 ELSE 0 END) AS work_order_count,
        ROUND(IFNULL(dept_fd.total_demand, 0) / 10000000, 2) AS fund_demand,
        ROUND(IFNULL(dept_fd.total_process, 0) / 10000000, 2) AS fund_disbursed
        FROM tbl_project p
        JOIN tbl_agency a ON a.agency_id = p.project_department_id
        JOIN tbl_user_project up ON up.project_id = p.project_id
        LEFT JOIN (
        SELECT
            dam.project_id,
            SUM(CASE WHEN dam.agency_id = 223 THEN dam.fund_sanctioned_amount ELSE 0 END) AS simhasth_sanctioned,
            SUM(CASE WHEN dam.agency_id = p_inner.project_department_id OR dam.agency_id=258 THEN dam.fund_sanctioned_amount ELSE 0 END) AS dept_sanctioned,
            SUM(CASE WHEN dam.agency_id != 223 AND dam.agency_id != p_inner.project_department_id AND dam.agency_id != 258 THEN dam.fund_sanctioned_amount ELSE 0 END) AS pp_sanctioned
        FROM tbl_project_donar_agency_mapping dam
        JOIN tbl_project p_inner ON p_inner.project_id = dam.project_id
        WHERE dam.status=1
        GROUP BY dam.project_id
        ) d_agg ON d_agg.project_id = p.project_id

        LEFT JOIN (
        SELECT
            department_id,
            SUM(demand_amount) AS total_demand,
            SUM(processed_amt) AS total_process
        FROM tbl_fund_demand
        WHERE is_deleted = 0
        GROUP BY department_id
        ) dept_fd ON dept_fd.department_id = a.agency_id

        WHERE p.is_deleted = 0
        AND p.project_status = 1
        AND up.user_id = {$user_id}
        AND up.allowed_status = 1
        $condi

        GROUP BY a.agency_name
        ORDER BY a.agency_name;

        ";
        // echo $sql;

        return $this->CustomMdl->rawQueryObject($sql);
    }
    public function agnecyWiseFundSummary()
    {
        $user_id = (int)$this->session->userdata('cv_user_id');
        $condi  = $this->_getFilters();

        $sql2 = "
        SELECT
        exec_a.agency_name AS agency,
        exec_a.agency_id AS agency_id,
        a.agency_name AS department,
        COUNT(DISTINCT p.project_id) AS project_count,
        ROUND(SUM(p.proposed_tentative_cost) / 10000000, 2) AS total_cost,
        ROUND(SUM(p.mantri_sanctioned_amount) / 10000000, 2) AS mantri_total_cost,
        SUM(CASE WHEN p.dpr_status=1 THEN 1 ELSE 0 END) AS dpr_status,
        ROUND(SUM(IFNULL(d_agg.simhasth_sanctioned, 0)) / 10000000, 2) AS simhasth_cost,
        ROUND(SUM(IFNULL(d_agg.dept_sanctioned, 0)) / 10000000, 2) AS department_cost,
        ROUND(SUM(IFNULL(d_agg.pp_sanctioned, 0)) / 10000000, 2) AS pp_cost,
            ROUND(
            (
                SUM(IFNULL(d_agg.simhasth_sanctioned, 0)) +
                SUM(IFNULL(d_agg.dept_sanctioned, 0)) +
                SUM(IFNULL(d_agg.pp_sanctioned, 0))
            ) / 10000000,
            2
        ) AS total_amount,
        SUM(CASE WHEN p.dpr_status=1 THEN 1 ELSE 0 END) AS dpr_status,
        SUM(CASE WHEN p.technical_sanction=2 THEN 1 ELSE 0 END) AS technical_sanction_pending,
        SUM(CASE WHEN (p.technical_sanction=1 AND p.administrative_sanction = 2 ) OR (p.dpr_status=4 AND p.administrative_sanction = 2) THEN 1 ELSE 0 END) AS administrative_pending1,
        SUM(CASE WHEN (p.administrative_sanction = 2) THEN 1 ELSE 0 END) AS administrative_pending,
        SUM(CASE WHEN (p.tender_published = 1 AND (p.tender_successful = 0 OR p.tender_successful = 2)) AND (p.tender_published=1 AND (p.loi_issued=0 OR p.loi_issued IS NULL)) THEN 1 ELSE 0 END) AS tender_pending1,
        SUM(CASE WHEN (p.tender_successful = 0 OR p.tender_successful = 2) THEN 1 ELSE 0 END) AS tender_pending,
        SUM(CASE WHEN p.loi_issued=1 THEN 1 ELSE 0 END) AS loi_issued,
        SUM(CASE WHEN p.agreement_signed=1 THEN 1 ELSE 0 END) AS agreement_signed,
        SUM(CASE WHEN p.work_order_issued = 1 THEN 1 ELSE 0 END) AS work_order_count,
        ROUND(IFNULL(exec_fd.total_demand, 0) / 10000000, 2) AS fund_demand,
        ROUND(IFNULL(exec_fd.total_process, 0) / 10000000, 2) AS fund_disbursed

        FROM tbl_project p
        JOIN tbl_agency a ON a.agency_id = p.project_department_id

        JOIN tbl_agency exec_a ON exec_a.agency_id = p.executing_agency_id
        JOIN tbl_user_project up ON up.project_id = p.project_id

        LEFT JOIN (
        SELECT
            dam.project_id,
            SUM(CASE WHEN dam.agency_id = 223 THEN dam.fund_sanctioned_amount ELSE 0 END) AS simhasth_sanctioned,
            SUM(CASE WHEN dam.agency_id = p_inner.project_department_id  OR dam.agency_id=258 THEN dam.fund_sanctioned_amount ELSE 0 END) AS dept_sanctioned,
            SUM(CASE WHEN dam.agency_id != 223 AND dam.agency_id != p_inner.project_department_id AND dam.agency_id != 258 THEN dam.fund_sanctioned_amount ELSE 0 END) AS pp_sanctioned
        FROM tbl_project_donar_agency_mapping dam
        JOIN tbl_project p_inner ON p_inner.project_id = dam.project_id
          WHERE dam.status=1
        GROUP BY dam.project_id
        ) d_agg ON d_agg.project_id = p.project_id

        LEFT JOIN (
        SELECT
            executive_agency_id,
            SUM(demand_amount) AS total_demand,
            SUM(processed_amt) AS total_process
        FROM tbl_fund_demand
        WHERE is_deleted = 0
        GROUP BY executive_agency_id
        ) exec_fd ON exec_fd.executive_agency_id = exec_a.agency_id

        WHERE p.is_deleted = 0

        AND p.project_status = 1
        AND up.user_id = {$user_id}
        AND up.allowed_status = 1
        $condi
        GROUP BY exec_a.agency_name,a.agency_name
        ORDER BY a.agency_name ;

        ";

        return $this->CustomMdl->rawQueryObject($sql2);
    }

    // public function ProjectFinanceReportAjax11()
    // {
    //     $userId = (int)$this->session->userdata('cv_user_id');
    //     $condi  = $this->_getFilters();

    //     $data['title']          = "Project Progress History";
    //     $data['departmentList'] = $this->PMISModel->getDepartment($userId);
    //     $data['agencyList']     = $this->PMISModel->getAgency($userId);
    //     $data['districtList']   = $this->PMISModel->getDistrict($userId);

    //     // ── Level indexes ──────────────────────────────────────────────
    //     // 0 = district, 1 = department, 2 = agency
    //     $l1 = (int)$this->input->post('reprot_level_1');
    //     $l2 = (int)$this->input->post('reprot_level_2');
    //     $l3 = (int)$this->input->post('reprot_level_3');

    //     // ── Color thresholds with defaults ────────────────────────────
    //     // ✅ Cast to float so comparisons work correctly
    //     $red_name    = $this->input->post('red_name');
    //     $red_diff    = (float)($this->input->post('red_diff'));
    //     $yellow_name = $this->input->post('yellow_name') ;
    //     $yellow_diff = (float)($this->input->post('yellow_diff'));
    //     $green_name  = $this->input->post('green_name');
    //     $green_diff  = (float)($this->input->post('green_diff'));

    //     $data['colorConfig'] = [
    //         'red'    => ['name' => $red_name,    'diff' => $red_diff],
    //         'yellow' => ['name' => $yellow_name, 'diff' => $yellow_diff],
    //         'green'  => ['name' => $green_name,  'diff' => $green_diff],
    //     ];

    //     // ── Datasets indexed by level number ──────────────────────────
    //     $datasets = [
    //         0 => $data['districtList'],
    //         1 => $data['departmentList'],
    //         2 => $data['agencyList'],
    //     ];

    //     $nameField = [
    //         0 => 'district_name',
    //         1 => 'department',
    //         2 => 'agency',
    //     ];

    //     $idField = [
    //         0 => 'district_id',
    //         1 => 'department_id',
    //         2 => 'agency_id',
    //     ];

    //     $data['projectProgress'] = [];

    //     // ── Triple nested loop in any order ───────────────────────────
    //     foreach ($datasets[$l1] as $item1) {
    //         foreach ($datasets[$l2] as $item2) {
    //             foreach ($datasets[$l3] as $item3) {

    //                 $items = [
    //                     $l1 => $item1,
    //                     $l2 => $item2,
    //                     $l3 => $item3,
    //                 ];

    //                 $districtItem   = $items[0];
    //                 $departmentItem = $items[1];
    //                 $agencyItem     = $items[2];

    //                 $districtId   = $districtItem->{$idField[0]};
    //                 $departmentId = $departmentItem->{$idField[1]};
    //                 $agencyId     = $agencyItem->{$idField[2]};

    //                 $districtName   = $districtItem->{$nameField[0]};
    //                 $departmentName = $departmentItem->{$nameField[1]};
    //                 $agencyName     = $agencyItem->{$nameField[2]};

    //                 $sql = "
    //                     SELECT
    //                         p.project_title_hi,
    //                         p.project_title,
    //                         p.project_id,
    //                         p.project_department_id,
    //                         DATE_FORMAT(p.mantri_approval_date, '%d-%m-%Y')            AS mantri_approval_date,
    //                         ROUND(p.mantri_sanctioned_amount / 10000000, 2)            AS mantri_sanctioned_amount_in_crore,
    //                         ROUND(p.administrative_sanction_amount / 10000000, 2)      AS administrative_sanctioned_amount_in_crore,
    //                         DATE_FORMAT(p.work_order_issued_date, '%d-%m-%Y')          AS work_order_issued_date,
    //                         DATE_FORMAT(p.expected_completion_date, '%d-%m-%Y')        AS completionDateAsPerAgreement,
    //                         DATEDIFF(p.expected_completion_date, CURDATE())            AS completionDateAsPerAgreementDays,
    //                         DATE_FORMAT(p.calculated_expectedEndDateValue, '%d-%m-%Y') AS expectedCompleteionDateAsPerProjectPlan,
    //                         DATEDIFF(p.calculated_expectedEndDateValue, CURDATE())     AS expectedCompleteionDateAsPerProjectPlanDays,
    //                         ROUND(p.requiredPhysicalPercentage, 2)                     AS expectedPhysicalProgress,
    //                         ROUND(p.physical_progress, 2)                              AS actualPhysicalProgress,
    //                         ROUND(p.financial_progress, 2)                             AS financial_progress_percentage,
    //                         NULLIF(ROUND(p.fund_disbursed / 10000000, 2), 0)           AS financial_progress_cost,
    //                         a.agency_name   AS department,
    //                         b.agency_name   AS agency,
    //                         d.district_name AS district,

    //                         GROUP_CONCAT(
    //                             CASE
    //                                 WHEN c.agency_role_id = 4 THEN 'Department'
    //                                 WHEN c.agency_id = 223   THEN 'Simhasth'
    //                                 WHEN c.agency_id = 224   THEN 'PPP'
    //                                 WHEN c.agency_id = 228   THEN 'AMRUT'
    //                                 WHEN c.agency_id = 230   THEN 'CSR'
    //                                 WHEN c.agency_id = 231   THEN 'Mandir'
    //                                 WHEN c.agency_id = 331   THEN 'NCAP'
    //                                 ELSE 'Other'
    //                             END ORDER BY dam.donar_agency_mapping_id SEPARATOR ', '
    //                         ) AS fund_type,

    //                         GROUP_CONCAT(
    //                             IF(
    //                                 dam.fund_sanctioned_amount IS NOT NULL AND dam.fund_sanctioned_amount > 0,
    //                                 ROUND(dam.fund_sanctioned_amount / 10000000, 2),
    //                                 '0.00'
    //                             ) ORDER BY dam.donar_agency_mapping_id SEPARATOR ', '
    //                         ) AS fund_type_cost,

    //                         remark.project_remark  AS latest_remark,
    //                         remark.creator_name    AS remark_by,
    //                         remark.created_date    AS remark_date,

    //                         NULLIF(ROUND(IFNULL(uc_sum.total_uc_amount, 0) / 10000000, 2), 0)     AS total_uc_amount,
    //                         NULLIF(ROUND(IFNULL(pwfdp_sum.simhasth_process, 0) / 10000000, 2), 0) AS total_process_amount

    //                     FROM tbl_project p
    //                     JOIN tbl_agency    a ON a.agency_id = p.project_department_id
    //                     JOIN tbl_agency    b ON b.agency_id = p.executing_agency_id
    //                     JOIN tbl_districts d ON d.id        = p.project_districts_id

    //                     LEFT JOIN tbl_project_donar_agency_mapping dam ON dam.project_id = p.project_id AND dam.agency_id > 0
    //                     LEFT JOIN tbl_agency c ON c.agency_id = dam.agency_id

    //                     LEFT JOIN (
    //                         SELECT project_id, SUM(project_process_amount) AS simhasth_process
    //                         FROM tbl_project_wise_fund_demand_process
    //                         WHERE is_deleted = 0
    //                         GROUP BY project_id
    //                     ) pwfdp_sum ON pwfdp_sum.project_id = p.project_id

    //                     LEFT JOIN (
    //                         SELECT r1.fk_project_id, r1.project_remark,
    //                             u.user_full_name AS creator_name,
    //                             r1.created_date
    //                         FROM tbl_project_remark r1
    //                         LEFT JOIN tbl_user u ON u.user_id = r1.created_by
    //                         WHERE r1.id = (
    //                             SELECT MAX(r2.id) FROM tbl_project_remark r2
    //                             WHERE r2.fk_project_id = r1.fk_project_id
    //                         )
    //                     ) remark ON remark.fk_project_id = p.project_id

    //                     LEFT JOIN (
    //                         SELECT project_id, SUM(uc_amount) AS total_uc_amount
    //                         FROM tbl_project_agency_uc
    //                         GROUP BY project_id
    //                     ) uc_sum ON uc_sum.project_id = p.project_id

    //                     WHERE p.project_status = 1
    //                     AND p.is_deleted     = 0
    //                     AND EXISTS (
    //                         SELECT 1 FROM tbl_user_project up
    //                         WHERE up.project_id     = p.project_id
    //                             AND up.user_id        = $userId
    //                             AND up.allowed_status = 1
    //                     )
    //                     AND a.agency_id = " . (int)$departmentId . "
    //                     AND b.agency_id = " . (int)$agencyId . "
    //                     AND d.id        = " . (int)$districtId . "
    //                     $condi

    //                     GROUP BY p.project_id
    //                     ORDER BY d.district_name, a.agency_name, b.agency_name
    //                 ";

    //                 $projects = $this->CommonMdl->rawQueryObj($sql);

    //                 // ✅ Skip if no projects for this combination
    //                 if (empty($projects)) continue;

    //                 // ── Color calculation per project row ─────────────────
    //                 $coloredProjects = [];
    //                 foreach ($projects as $proj) {

    //                     $physicalDiff  = (float)($proj->expectedPhysicalProgress     ?? 0)
    //                         - (float)($proj->actualPhysicalProgress        ?? 0);

    //                     $financialDiff = (float)($proj->actualPhysicalProgress        ?? 0)
    //                         - (float)($proj->financial_progress_percentage ?? 0);

    //                     // ✅ Green first (most strict), then yellow, then red
    //                     if (!empty($green_diff) &&$physicalDiff <= $green_diff && $financialDiff <= $green_diff) {
    //                         $proj->row_color = 'green';
    //                     } elseif (!empty($green_diff) && $physicalDiff <= $yellow_diff && $financialDiff <= $yellow_diff) {
    //                         $proj->row_color = 'yellow';
    //                     } elseif (!empty($red_diff) && $physicalDiff <= $red_diff && $financialDiff <= $red_diff) {
    //                         $proj->row_color = 'red';
    //                     }

    //                     $coloredProjects[] = $proj;
    //                 }

    //                 $data['projectProgress'][] = [
    //                     'level1'        => $items[$l1]->{$nameField[$l1]},
    //                     'level2'        => $items[$l2]->{$nameField[$l2]},
    //                     'level3'        => $items[$l3]->{$nameField[$l3]},
    //                     'department'    => $departmentName,
    //                     'department_id' => $departmentId,
    //                     'agency'        => $agencyName,
    //                     'agency_id'     => $agencyId,
    //                     'district'      => $districtName,
    //                     'district_id'   => $districtId,
    //                     'projects'      => $coloredProjects,
    //                 ];
    //             }
    //         }
    //     }

    //     // ── Level labels for view ──────────────────────────────────────
    //     $labelMap = [
    //         0 => 'District',
    //         1 => 'Department',
    //         2 => 'Agency',
    //     ];

    //     $data['levelLabels'] = [
    //         $labelMap[$l1],
    //         $labelMap[$l2],
    //         $labelMap[$l3],
    //     ];

    //     $data['levelKeys'] = [
    //         $l1 => 'district',
    //         $l2 => 'department',
    //         $l3 => 'agency',
    //     ];

    //     $html = $this->load->view(
    //         'PMISReport/UrbanSimhasthReview/ProjectFinanceReportAjax11',
    //         $data,
    //         true
    //     );
    //     echo $html;
    // }

    // public function ProjectFinanceReportAjax11()
    // {
    //     $userId = (int)$this->session->userdata('cv_user_id');
    //     $condi  = $this->_getFilters();


    //     $data['title']          = "Project Progress History";
    //     $data['departmentList'] = $this->PMISModel->getDepartment($userId);
    //     $data['agencyList']     = $this->PMISModel->getAgency($userId);
    //     $data['districtList']   = $this->PMISModel->getDistrict($userId);
    //     $data['projectList']   = $this->PMISModel->getProjects($userId);

    //     // ── Level indexes sent from frontend ──────────────────────────
    //     // 0 = district, 1 = department, 2 = agency
    //     $l1 = (int)$this->input->post('reprot_level_1'); // outermost loop
    //     $l2 = (int)$this->input->post('reprot_level_2'); // middle loop
    //     $l3 = (int)$this->input->post('reprot_level_3'); // innermost loop



    //     // ----this is for color
    //     $red_name = $this->input->post('red_name');
    //     $red_diff = $this->input->post('red_diff');
    //     $yellow_name = $this->input->post('yellow_name');
    //     $yellow_diff = $this->input->post('yellow_diff');
    //     $green_name = $this->input->post('green_name');
    //     $green_diff = $this->input->post('green_diff');
    //     $data['colorConfig'] = [
    //         'red'    => ['name' => $red_name,    'diff' => $red_diff],
    //         'yellow' => ['name' => $yellow_name, 'diff' => $yellow_diff],
    //         'green'  => ['name' => $green_name,  'diff' => $green_diff],
    //     ];

    //     // ── All 3 datasets indexed by level number ─────────────────────
    //     $datasets = [
    //         0 => $data['districtList'],    // index 0 = districts
    //         1 => $data['departmentList'],  // index 1 = departments
    //         2 => $data['agencyList'],      // index 2 = agencies
    //     ];

    //     $nameField = [
    //         0 => 'district_name',
    //         1 => 'department',
    //         2 => 'agency',
    //     ];
    //     $idField = [
    //         0 => 'district_id',
    //         1 => 'department_id',
    //         2 => 'agency_id',
    //     ];

    //     $sqlColumn = [
    //         0 => 'd.id',              // district
    //         1 => 'a.agency_id',       // department
    //         2 => 'b.agency_id',       // agency
    //     ];

    //     $data['projectProgress'] = [];
    //     $data['color'] = [];

    //     // ── Triple nested loop in any order ───────────────────────────
    //     foreach ($datasets[$l1] as $item1) {
    //         foreach ($datasets[$l2] as $item2) {
    //             foreach ($datasets[$l3] as $item3) {

    //                 // ── Map each item to its level ─────────────────────
    //                 $items = [
    //                     $l1 => $item1,
    //                     $l2 => $item2,
    //                     $l3 => $item3,
    //                 ];

    //                 // ── Extract district, department, agency from mapped items
    //                 $districtItem    = $items[0];
    //                 $departmentItem  = $items[1];
    //                 $agencyItem      = $items[2];

    //                 // ── Get IDs for WHERE clause ───────────────────────
    //                 $districtId   = $districtItem->{$idField[0]};
    //                 $departmentId = $departmentItem->{$idField[1]};
    //                 $agencyId     = $agencyItem->{$idField[2]};

    //                 // ── Get names for grouping label ───────────────────
    //                 $districtName   = $districtItem->{$nameField[0]};
    //                 $departmentName = $departmentItem->{$nameField[1]};
    //                 $agencyName     = $agencyItem->{$nameField[2]};

    //                 $sql = "
    //                     SELECT
    //                         p.project_title_hi,
    //                         p.project_title,
    //                         p.project_id,
    //                         p.project_department_id,
    //                         DATE_FORMAT(p.mantri_approval_date, '%d-%m-%Y')            AS mantri_approval_date,
    //                         ROUND(p.mantri_sanctioned_amount / 10000000, 2)            AS mantri_sanctioned_amount_in_crore,
    //                         ROUND(p.administrative_sanction_amount / 10000000, 2)      AS administrative_sanctioned_amount_in_crore,
    //                         DATE_FORMAT(p.work_order_issued_date, '%d-%m-%Y')          AS work_order_issued_date,
    //                         DATE_FORMAT(p.expected_completion_date, '%d-%m-%Y')        AS completionDateAsPerAgreement,
    //                         DATEDIFF(p.expected_completion_date, CURDATE())            AS completionDateAsPerAgreementDays,
    //                         DATE_FORMAT(p.calculated_expectedEndDateValue, '%d-%m-%Y') AS expectedCompleteionDateAsPerProjectPlan,
    //                         DATEDIFF(p.calculated_expectedEndDateValue, CURDATE())     AS expectedCompleteionDateAsPerProjectPlanDays,
    //                         ROUND(p.requiredPhysicalPercentage, 2)                     AS expectedPhysicalProgress,
    //                         ROUND(p.physical_progress, 2)                              AS actualPhysicalProgress,
    //                         ROUND(p.financial_progress, 2)                             AS financial_progress_percentage,
    //                         NULLIF(ROUND(p.fund_disbursed / 10000000, 2), 0)           AS financial_progress_cost,
    //                         a.agency_name   AS department,
    //                         b.agency_name   AS agency,
    //                         d.district_name AS district,

    //                         GROUP_CONCAT(
    //                             CASE
    //                                 WHEN c.agency_role_id = 4 THEN 'Department'
    //                                 WHEN c.agency_id = 223   THEN 'Simhasth'
    //                                 WHEN c.agency_id = 224   THEN 'PPP'
    //                                 WHEN c.agency_id = 228   THEN 'AMRUT'
    //                                 WHEN c.agency_id = 230   THEN 'CSR'
    //                                 WHEN c.agency_id = 231   THEN 'Mandir'
    //                                 WHEN c.agency_id = 331   THEN 'NCAP'
    //                                 ELSE 'Other'
    //                             END ORDER BY dam.donar_agency_mapping_id SEPARATOR ', '
    //                         ) AS fund_type,

    //                         GROUP_CONCAT(
    //                             IF(
    //                                 dam.fund_sanctioned_amount IS NOT NULL AND dam.fund_sanctioned_amount > 0,
    //                                 ROUND(dam.fund_sanctioned_amount / 10000000, 2),
    //                                 '0.00'
    //                             ) ORDER BY dam.donar_agency_mapping_id SEPARATOR ', '
    //                         ) AS fund_type_cost,

    //                         remark.project_remark  AS latest_remark,
    //                         remark.creator_name    AS remark_by,
    //                         remark.created_date    AS remark_date,

    //                         NULLIF(ROUND(IFNULL(uc_sum.total_uc_amount, 0) / 10000000, 2), 0)       AS total_uc_amount,
    //                         NULLIF(ROUND(IFNULL(pwfdp_sum.simhasth_process, 0) / 10000000, 2), 0)   AS total_process_amount

    //                     FROM tbl_project p
    //                     JOIN tbl_agency       a  ON a.agency_id   = p.project_department_id
    //                     JOIN tbl_agency       b  ON b.agency_id   = p.executing_agency_id
    //                     JOIN tbl_districts    d  ON d.id          = p.project_districts_id


    //                     LEFT JOIN tbl_project_donar_agency_mapping dam ON dam.project_id = p.project_id AND dam.agency_id > 0
    //                     LEFT JOIN tbl_agency c ON c.agency_id = dam.agency_id

    //                     LEFT JOIN (
    //                         SELECT project_id, SUM(project_process_amount) AS simhasth_process
    //                         FROM tbl_project_wise_fund_demand_process
    //                         WHERE is_deleted = 0
    //                         GROUP BY project_id
    //                     ) pwfdp_sum ON pwfdp_sum.project_id = p.project_id

    //                     LEFT JOIN (
    //                         SELECT r1.fk_project_id, r1.project_remark,
    //                             u.user_full_name AS creator_name,
    //                             r1.created_date
    //                         FROM tbl_project_remark r1
    //                         LEFT JOIN tbl_user u ON u.user_id = r1.created_by
    //                         WHERE r1.id = (
    //                             SELECT MAX(r2.id) FROM tbl_project_remark r2
    //                             WHERE r2.fk_project_id = r1.fk_project_id
    //                         )
    //                     ) remark ON remark.fk_project_id = p.project_id

    //                     LEFT JOIN (
    //                         SELECT project_id, SUM(uc_amount) AS total_uc_amount
    //                         FROM tbl_project_agency_uc
    //                         GROUP BY project_id
    //                     ) uc_sum ON uc_sum.project_id = p.project_id

    //                     WHERE p.project_status  = 1
    //                     AND p.is_deleted      = 0
    //                     AND EXISTS (
    //                         SELECT 1 FROM tbl_user_project up
    //                         WHERE up.project_id     = p.project_id
    //                             AND up.user_id        = $userId
    //                             AND up.allowed_status = 1
    //                     )
    //                     AND a.agency_id = " . (int)$departmentId . "
    //                     AND b.agency_id = " . (int)$agencyId . "
    //                     AND d.id        = " . (int)$districtId . "
    //                     $condi

    //                     GROUP BY p.project_id
    //                     ORDER BY d.district_name, a.agency_name, b.agency_name
    //                 ";

    //                 $projects = $this->CommonMdl->rawQueryObj($sql);
    //                 $coloredProjects = [];
    //                 foreach ($projects as $proj) {


    //                     $physicalDiff  = ($proj->expectedPhysicalProgress      ?? 0)  - ($proj->actualPhysicalProgress         ?? 0);

    //                     $financialDiff = ($proj->actualPhysicalProgress         ?? 0) - ($proj->financial_progress_percentage  ?? 0);
    //                     if ($physicalDiff <= $green_diff && $financialDiff <= $green_diff) {
    //                         $rowColor = 'green';
    //                     } elseif ($physicalDiff <= $yellow_diff && $financialDiff <= $yellow_diff) {
    //                         $rowColor = 'yellow';
    //                     } else {
    //                         $rowColor = 'red';
    //                     }

    //                     $proj->row_color = $rowColor;
    //                     $coloredProjects[] = $proj;
    //                 }

    //                 // ✅ Only add to output if projects exist for this combination

    //                 if (!empty($projects)) {
    //                     $data['projectProgress'][] = [
    //                         'level1'     => $items[$l1]->{$nameField[$l1]}, // outermost value
    //                         'level2'     => $items[$l2]->{$nameField[$l2]}, // middle value
    //                         'level3'     => $items[$l3]->{$nameField[$l3]}, // innermost value
    //                         'department'    => $departmentName,
    //                         'department_id' => $departmentId,
    //                         'agency'        => $agencyName,
    //                         'agency_id'     => $agencyId,
    //                         'district'      => $districtName,
    //                         'district_id'   => $districtId,
    //                         'projects'      => $coloredProjects,
    //                     ];
    //                     // if (($projects->expectedPhysicalProgress - $projects->actualPhysicalProgress) <= 10 && ($projects->actualPhysicalProgress - $projects->financial_progress_percentage) <= 10) {
    //                     //     $data['projectProgress'][] = [
    //                     //         'color_green' => 'green',
    //                     //     ];
    //                     // } elseif (($projects->expectedPhysicalProgress - $projects->actualPhysicalProgress) <= 25 && ($projects->actualPhysicalProgress - $projects->financial_progress_percentage) <= 25) {
    //                     //     $data['projectProgress'][] = [
    //                     //         'color_yellow' => 'yellow',
    //                     //     ];
    //                     // } elseif (($projects->expectedPhysicalProgress - $projects->actualPhysicalProgress) > 25 && ($projects->actualPhysicalProgress - $projects->financial_progress_percentage) > 25) {
    //                     //     $data['projectProgress'][] = [
    //                     //         'color_red' => 'red',
    //                     //     ];
    //                     // }
    //                 }
    //             }
    //         }
    //     }
    //     $labelMap = [
    //         0 => 'District',
    //         1 => 'Department',
    //         2 => 'Agency',
    //     ];
    //     $data['levelLabels'] = [
    //         $labelMap[$l1], // outermost
    //         $labelMap[$l2], // middle
    //         $labelMap[$l3], // innermost
    //     ];

    //     // ── Also store level keys to know which value to read ─────────
    //     $data['levelKeys'] = [
    //         $l1 => 'district',    // 0 = district
    //         $l2 => 'department',  // 1 = department
    //         $l3 => 'agency',      // 2 = agency
    //     ];

    //     $html = $this->load->view(
    //         'PMISReport/UrbanSimhasthReview/ProjectFinanceReportAjax11',
    //         $data,
    //         true
    //     );
    //     echo $html;
    // }




    // ── Step 2: Browser opens this URL with token to download PPTX ─

}
