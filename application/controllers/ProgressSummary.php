<?php
defined('BASEPATH') or exit('Not direct script access allowed');
class ProgressSummary extends MY_Controller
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
        $data['title'] = 'Progress Summary';
        $user_id = $this->session->userdata('cv_user_id');
        $data['districtList'] = $this->PMISModel->getDistrict($user_id);
        $data['departmentList'] = $this->PMISModel->getDepartment($user_id);
        $data['agencyList'] = $this->PMISModel->getAgency($user_id);
        $data['getProjects'] = $this->PMISModel->getProjects($user_id);
        $sql = " select agency_id , agency_name from tbl_agency where agency_role_id=5";
        $data['Budget_type'] = $this->CustomMdl->rawQueryObject($sql);
        $this->load->view('ProgressSummary/ProgressSummary', $data);
    }

    public function progressSummaryAjax()
    {
        $district_id = $this->input->post('district_id');
        $department_id = $this->input->post('department_id');
        $agency_id = $this->input->post('agency_id');
        $delay_type = $this->input->post('delay_type');
        $project_id = $this->input->post('project_id');
        $cost_range = $this->input->post('cost_range');
        $budget_type = $this->input->post('budget_type');
        $mantri_parishad = $this->input->post('mantri_parishad');
        $user_id = $this->session->userdata('cv_user_id');


        $condi = "";

        if (!empty($delay_type)) {
            if ($delay_type == "< 10%") {
                $condi .= " AND ((p.requiredPhysicalPercentage - p.physical_progress) BETWEEN 0 AND 10) ";
            } elseif ($delay_type == "> 10%") {
                $condi .= " AND ((p.requiredPhysicalPercentage - p.physical_progress) > 10) ";
            }

            $condi .= " AND p.work_order_issued = 1";

            $condi .= " AND EXISTS (
                SELECT 1
                FROM tbl_project_task t
                WHERE t.project_id = p.project_id
                AND t.task_delete_status = 'no'
            )";
        }
        if (!empty($district_id)) {
            $districts = (array)$district_id;
            $conditions = [];
            foreach ($districts as $id) {
                $id = (int)$id;
                $conditions[] = "FIND_IN_SET($id, p.project_districts_id)";
            }
            $condi .= " AND (" . implode(" OR ", $conditions) . ")";
        }

        if (!empty($department_id)) {
            $ids = implode(",", array_map('intval', (array)$department_id));
            $condi .= " AND p.project_department_id IN ($ids)";
        }

        if (!empty($agency_id)) {
            $ids = array_filter((array)$agency_id);
            if (!empty($ids)) {
                $ids = implode(",", array_map('intval', $ids));
                $condi .= " AND p.executing_agency_id IN ($ids)";
            }
        }
        if (!empty($project_id)) {
            $ids = array_filter((array)$project_id);
            if (!empty($ids)) {
                $ids = implode(",", array_map('intval', $ids));
                $condi .= " AND p.project_id IN ($ids)";
            }
        }



        if (!empty($budget_type) && in_array('department', $budget_type)) {
            $condi .= " AND p.budget_type IN (
                SELECT DISTINCT abb.agency_id
                FROM tbl_project tp
                JOIN tbl_agency abb ON abb.agency_id = tp.project_department_id
                WHERE abb.agency_status = 1
                AND tp.is_deleted = 0
                AND tp.project_status = 1
            )";
        }elseif (!empty($budget_type)) {
            $budget_types = (array)$budget_type;
            $conditions = [];
            foreach ($budget_types as $id) {
                $id = (int)$id;
                $conditions[] = "FIND_IN_SET($id, p.budget_type)";
            }
            $condi .= " AND (" . implode(" OR ", $conditions) . ")";
        }
        // $whereCondi .= " AND (p.budget_type IS NULL
        //                     OR p.budget_type = ''
        //                     OR FIND_IN_SET($budget_type, p.budget_type) = 0)


        if (!empty($mantri_parishad) && is_array($mantri_parishad)) {
            $ids = array_map('intval', $mantri_parishad);
            $condi .= " AND p.mantri_approval IN (" . implode(',', $ids) . ")";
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
                $condi .= " AND (" . implode(' OR ', $costconditions) . ")";
            }
        }


        $data['condi'] = $condi;

        $data['title'] = 'Progress Summary';
        // echo $condi."<br>";
        // echo "--------------------------------------------";
        $data['projectsData'] = $this->getProjectData($user_id, $condi);
        // echo $this->db->last_query();
        // die;
        $html = $this->load->view('ProgressSummary/ProgressSummaryAjax', $data, true);
        echo $html;
    }


    public function getProjectData($user_id, $condi = '')
    {

        $sql = "
          SELECT p.project_id,
           GROUP_CONCAT(DISTINCT d.district_name SEPARATOR ', ') AS district_name,
          p.project_department_id,
          a.agency_name as department_name,
          b.agency_name as agency_name,
          p.project_title as title,
          p.project_title_hi as title_hi,
          ROUND(p.proposed_tentative_cost / 10000000, 2) AS total_cost,
          p.mantri_approval_date,
            CASE
                WHEN p.mantri_approval = 1 THEN 'Yes'
                WHEN p.mantri_approval = 2 THEN 'No'
                WHEN p.mantri_approval = 3 THEN 'Pending'
                ELSE ''
            END AS mantri_approval_status,
          p.mantri_approval,
          p.mantri_sanctioned_amount,
          p.mantri_approval_date,
        ROUND(p.mantri_sanctioned_amount / 10000000, 2) AS mantri_total_cost,
         CASE
            WHEN p.tender_published = 1 THEN 'Yes'
            ELSE 'No'
        END AS tender_published_status,
        p.tender_published,

        CASE
            WHEN p.work_order_issued = 1 THEN 'Yes'
            ELSE 'No'
        END AS work_order_issued_status,
         DATEDIFF(CURDATE(), p.work_order_issued_date) as work_order_issued_days,
          p.technical_sanction_date,
          p.agreement_amount,
          ROUND(p.agreement_amount / 10000000, 2) AS agreement_amounts,
          DATEDIFF(CURDATE(), p.technical_sanction_date) as technical_sanction_day,
          p.technical_sanction_amount,
          ROUND(p.technical_sanction_amount / 10000000, 2) AS technical_sanction_amounts,
          p.administrative_sanction_date,
          DATEDIFF(CURDATE(), p.administrative_sanction_date) as administrative_sanction_day,
          p.administrative_sanction_amount,
          ROUND(p.administrative_sanction_amount / 10000000, 2) AS administrative_sanction_amounts,
          p.work_order_issued_date,
          DATEDIFF(CURDATE(),p.work_order_issued_date) as work_order_issued_day,
          p.implementation_start,
          p.project_start_date,
          p.project_completion_date,
          p.project_completion_date,
          DATEDIFF(CURDATE(),p.project_completion_date) as project_completion_day,
          p.expected_completion_date,
          p.calculated_actual_end_date,
          p.fund_disbursed,
          ROUND(p.fund_disbursed / 10000000, 2) AS fund_disbursed_amount,
          DATEDIFF(CURDATE(),p.expected_completion_date) as expected_completion_day,
          p.physical_progress as actual_physical_progress,
          p.requiredPhysicalPercentage as expected_physical_progress,
          p.loi_date,
          DATEDIFF(CURDATE(),p.loi_date) as loi_day,
          p.agreement_date,
          DATEDIFF(CURDATE(),p.agreement_date) as agreement_day,
          p.pro_completion_date,
          DATEDIFF(CURDATE(),p.pro_completion_date) as pro_completion_day,
          p.tender_published_date,
          DATEDIFF(CURDATE(),p.tender_published_date) as tender_published_day,
          count(tender_call.project_id) as tender_call,
          p.technical_evaluation,
          p.technical_evaluation_date,
          DATEDIFF(CURDATE(),p.technical_evaluation_date) as technical_evaluation_day,
          p.financial_evaluation,
          p.financial_evaluation_date,
          DATEDIFF(CURDATE(),p.financial_evaluation_date) as financial_evaluation_day,

          p.tender_successful,

          p.land_acquisition_req,
          p.land_acquisition_status,
          p.land_type,
          p.land_description,
          p.land_area,
          p.land_acquisition_amount,
          ROUND(p.land_acquisition_amount / 10000000, 2) AS land_acquisition_amounts,
          p.land_compensation_amount,
          p.la_progress,
          CASE
            WHEN p.land_acquisition_status = 1 THEN 'Started'
            WHEN p.land_acquisition_status = 2 THEN 'To be Started'
            WHEN p.land_acquisition_status = 3 THEN 'Pending for Approval'
            WHEN p.land_acquisition_status = 4 THEN 'Completed'
            ELSE ''
            END AS land_acquisition_status_text,
          p.financial_progress,
          remark.project_remark AS latest_remark,
          remark.creator_name AS remark_by,
          remark.created_date AS remark_date,
          ROUND(IFNULL(d_agg.simhasth_sanctioned, 0) / 10000000, 2) AS simhasth_cost,
            ROUND(IFNULL(d_agg.dept_sanctioned, 0) / 10000000, 2) AS department_cost,
            ROUND(IFNULL(d_agg.pp_sanctioned, 0) / 10000000, 2) AS pp_cost,
            ROUND((IFNULL(d_agg.simhasth_sanctioned, 0) +  IFNULL(d_agg.dept_sanctioned, 0) +  IFNULL(d_agg.pp_sanctioned, 0)) / 10000000, 2) AS total_cost,
         GROUP_CONCAT(DISTINCT
    CASE
        WHEN dam.agency_id = 223 THEN 'simhasth'
        WHEN dam.agency_id = 224 THEN 'ppp'
        WHEN dam.agency_id = 228 THEN 'Amrut'
        WHEN dam.agency_id = 230 THEN 'CSR Fund'
        WHEN dam.agency_id = 231 THEN 'Mandir Fund'
        WHEN dam.agency_id = 331 THEN 'National Clean Air Program (NCAP)'
        WHEN dam.agency_id = p.project_department_id OR dam.agency_id = 258 THEN 'departmental'
        else 'Others'

    END
) AS agency_category,
          p.dpr_status,
          p.financial_sanction,
          p.agreement_amount,
          ROUND(p.agreement_amount / 10000000, 2) AS agreement_amounts,
          p.technical_sanction,
          p.administrative_sanction,
          p.tender_published,
          p.loi_issued,
          p.agreement_signed,
          p.work_order_issued,
          CASE  WHEN EXISTS ( SELECT 1  FROM tbl_project_task t   WHERE t.project_id = p.project_id  AND t.task_delete_status = 'no' ) THEN 'Yes' ELSE 'No'END AS plan_ready
          FROM tbl_project p
          JOIN tbl_user_project up ON up.project_id= p.project_id
          JOIN  tbl_agency b ON b.agency_id=p.executing_agency_id
          JOIN  tbl_agency a ON a.agency_id=p.project_department_id
          JOIN  tbl_districts d ON FIND_IN_SET(d.id, p.project_districts_id)
          Left JOIN tbl_project_donar_agency_mapping dam ON dam.project_id =p.project_id

          Left JOIN tbl_project_add_new_call tender_call ON tender_call.project_id =p.project_id
          LEFT JOIN (
              SELECT r1.fk_project_id, r1.project_remark, u.user_full_name AS creator_name,r1.created_date as created_date
              FROM tbl_project_remark r1
              LEFT JOIN tbl_user u ON u.user_id = r1.created_by
              WHERE r1.id = (
                  SELECT MAX(r2.id)
                  FROM tbl_project_remark r2
                  WHERE r2.fk_project_id = r1.fk_project_id
              )
          )remark ON remark.fk_project_id = p.project_id
          LEFT JOIN (
              SELECT
                  dam.project_id,
                  SUM(CASE WHEN dam.agency_id = 223 THEN dam.fund_sanctioned_amount ELSE 0 END) AS simhasth_sanctioned,
                  SUM(CASE WHEN dam.agency_id = p_inner.project_department_id  OR dam.agency_id=258 THEN dam.fund_sanctioned_amount ELSE 0 END) AS dept_sanctioned,
                  SUM(CASE WHEN dam.agency_id NOT IN (223, p_inner.project_department_id,258) THEN dam.fund_sanctioned_amount ELSE 0 END) AS pp_sanctioned
              FROM tbl_project_donar_agency_mapping dam
              JOIN tbl_project p_inner ON p_inner.project_id = dam.project_id
              GROUP BY dam.project_id
          ) d_agg ON d_agg.project_id = p.project_id
          WHERE  p.is_deleted = 0

            AND p.project_status = 1
            AND up.user_id = {$user_id}
            AND up.allowed_status = 1
            $condi
          GROUP BY p.project_id
          ";
        //    echo $sql;die;

        return  $this->CustomMdl->rawQueryObject($sql);
    }
}
