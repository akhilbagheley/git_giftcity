<?php

use Mpdf\Tag\Em;

defined('BASEPATH') or exit('Not direct script access allowed');

class DelayMonitoring extends MY_Controller
{

    public function __construct(){
        parent::__Construct();
        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }
        $this->load->model('CustomMdl');
        isUserLoggedIn();
    }
    public function index(){
        $department_id = $this->input->post('department_id') ?? [];
        $is_critical = $this->input->post('is_critical');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $project_category_id = $this->input->post('project_category');
        $national_priority = $this->input->post('national_priority');
        $infrastructure_type = $this->input->post('infrastructure_type');
        $monitoring_time = $this->input->post('monitoring_time');
        $project_priority = $this->input->post('project_priority');
        $project_districts_id = $this->input->post('project_districts_id');
        $switchValue = $this->input->post('switchValue');
        $committee_approval  = $this->input->post('committee_approval');
        $mantri_approval  = $this->input->post('mantri_approval');
        $budget_type = $this->input->post('budget_type');
        $sfc_efc_psc_type = $this->input->post('sfc_efc_psc_type');
        $sfc_efc_psc_approvals = $this->input->post('sfc_efc_psc_approvals');
        $dpr_status = $this->input->post('dpr_status');
        $technical_sanction = $this->input->post('technical_sanction');
        $administrative_sanction = $this->input->post('administrative_sanction');
        $tender_published = $this->input->post('tender_published');
        $technical_evaluation = $this->input->post('technical_evaluation');
        $financial_evaluation = $this->input->post('financial_evaluation');
        $financial_sanction = $this->input->post('financial_sanction');
        $loi_issued = $this->input->post('loi_issued');
        $agreement_signed = $this->input->post('agreement_signed');
        $work_order_issued = $this->input->post('work_order_issued');
        $cost_range = $this->input->post('cost_range');
        if ($start_date != '') {
            $start_date = date('Y-m-d', strtotime($start_date));
        }
        if ($end_date != '') {
            $end_date = date('Y-m-d', strtotime($end_date));
        }

        $userId = $this->session->userdata('cv_user_id');

        $whereCondi = ' AND tbl_project.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND allowed_status = 1 ) ';
        if (!empty($department_id)) {
            $departmentIds = implode(',', $department_id);
            $departmentIds = str_replace("Select Department,", "", $departmentIds);
            if ($departmentIds != '') {
                $whereCondi .= " AND (tbl_project.project_department_id IN($departmentIds) OR tbl_project.executing_agency_id IN($departmentIds))";
            }
        }

        if($switchValue!='' && $switchValue==223){
            $whereCondi .= " AND FIND_IN_SET(223, tbl_project.budget_type) ";
        }
        if($switchValue!='' && $switchValue==0){
            $whereCondi .= " AND NOT FIND_IN_SET(223, tbl_project.budget_type) ";
        }

        if ($project_category_id != '') {
            $whereCondi .= " AND tbl_project.project_category_id='$project_category_id'";
        }
        if ($is_critical != '') {
            $whereCondi .= " AND tbl_project.is_critical_project='$is_critical'";
        }

        if ($committee_approval != '') {
                $whereCondi .= " AND tbl_project.committee_approval='$committee_approval'";
        }
        if ($mantri_approval != '') {
                $whereCondi .= " AND tbl_project.mantri_approval='$mantri_approval'";
        }

        if ($budget_type != '') {
            $whereCondi .= " AND FIND_IN_SET(".$budget_type.", tbl_project.budget_type) ";
        }
        if ($sfc_efc_psc_type != '') {
            $whereCondi .= " AND tbl_project.sfc_efc_psc_type = $sfc_efc_psc_type";
        }
        if ($sfc_efc_psc_approvals != '') {
            $whereCondi .= " AND tbl_project.sfc_efc_psc_approvals = $sfc_efc_psc_approvals";
        }
        if ($dpr_status != '') {
            $whereCondi .= " AND tbl_project.dpr_status = $dpr_status";
        }
        if ($technical_sanction != '') {
            $whereCondi .= " AND tbl_project.technical_sanction = $technical_sanction";
        }
        if ($administrative_sanction != '') {
            $whereCondi .= " AND tbl_project.administrative_sanction = $administrative_sanction";
        }
        if ($tender_published != '') {
            $whereCondi .= " AND tbl_project.tender_published = $tender_published";
        }
        if ($technical_evaluation != '') {
            $whereCondi .= " AND tbl_project.technical_evaluation = $technical_evaluation";
        }
        if ($financial_evaluation != '') {
            $whereCondi .= " AND tbl_project.financial_evaluation = $financial_evaluation";
        }
        if ($financial_sanction != '') {
            $whereCondi .= " AND tbl_project.financial_sanction = $financial_sanction";
        }
        if ($loi_issued != '') {
            $whereCondi .= " AND tbl_project.loi_issued = $loi_issued";
        }
        if ($agreement_signed != '') {
            $whereCondi .= " AND tbl_project.agreement_signed = $agreement_signed";
        }
        if ($work_order_issued != '') {
            $whereCondi .= " AND tbl_project.work_order_issued = $work_order_issued";
        }
        if ($work_order_issued != '') {
            $whereCondi .= " AND tbl_project.work_order_issued = $work_order_issued";
        }
        // if ($cost_range != '') {
        //     $whereCondi .= " AND tbl_project.proposed_tentative_cost $cost_range";
        // }
        if (!empty($cost_range) && is_array($cost_range)) {
            $costconditions = [];
            foreach ($cost_range as $range) {
                $range = trim($range);
                if ($range !== '') {
                    $costconditions[] = "tbl_project.mantri_sanctioned_amount $range";
                }
            }
            if (!empty($costconditions)) {
                $whereCondi .= " AND (" . implode(' OR ', $costconditions) . ")";
            }
        }

        if ($start_date != '' && $end_date != '') {
            $whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_completion_date <= '$end_date'";
        } elseif ($start_date != '') {
            $whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_start_date != '0000-00-00'";
        } elseif ($end_date != '') {
            $whereCondi .= " AND tbl_project.project_completion_date <= '$end_date' AND tbl_project.project_completion_date != '0000-00-00'";
        }
        if ($project_category_id != '') {
            $whereCondi .= " AND tbl_project.project_category_id='$project_category_id'";
        }
        if (!empty($project_districts_id)) {
            $whereCondi .= " AND (";
            $districtConds = [];
            foreach ($project_districts_id as $districtId) {
                $districtConds[] = "FIND_IN_SET(" . (int)$districtId . ", tbl_project.project_districts_id)";
            }
            $whereCondi .= implode(" OR ", $districtConds) . ")";
        }
        if ($national_priority != '' && $national_priority != '--Select--' ) {
            $whereCondi .= " AND tbl_project.national_priority=$national_priority";
        }
        if ($infrastructure_type != '' && $infrastructure_type != '--Select--' ) {
            $whereCondi .= " AND tbl_project.infrastructure_type=$infrastructure_type";
        }
        if ($monitoring_time != '' && $monitoring_time != '--Select--' ) {
            $whereCondi .= " AND tbl_project.monitoring_time=$monitoring_time";
        }
        if ($project_priority != '' && $project_priority != '--Select--' ) {
            $whereCondi .= " AND tbl_project.project_priority=$project_priority";
        }

        $sql = "SELECT 
            SUM(CASE WHEN tbl_project.division_committee_approval = 2 AND tbl_project.created_on !='' THEN 1 ELSE 0 END) AS division_committee_pending,
            SUM(CASE WHEN tbl_project.division_committee_approval = 2 AND DATEDIFF(NOW(), tbl_project.created_on) < 30 THEN 1 ELSE 0 END) AS division_committee_pending_lt_30,
            SUM(CASE WHEN tbl_project.division_committee_approval = 2 AND DATEDIFF(NOW(), tbl_project.created_on) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS division_committee_pending_30_45,
            SUM(CASE WHEN tbl_project.division_committee_approval = 2 AND DATEDIFF(NOW(), tbl_project.created_on) BETWEEN 45 AND 60 THEN 1 ELSE 0 END) AS division_committee_pending_45_60,
            SUM(CASE WHEN tbl_project.division_committee_approval = 2 AND DATEDIFF(NOW(), tbl_project.created_on) > 60 THEN 1 ELSE 0 END) AS division_committee_pending_gt_60,

            SUM(CASE WHEN tbl_project.committee_approval = 2 AND tbl_project.division_committee_approval_date!='' THEN 1 ELSE 0 END) AS committee_approvale_pending,
            SUM(CASE WHEN tbl_project.committee_approval = 2 AND DATEDIFF(NOW(), tbl_project.division_committee_approval_date) < 30 THEN 1 ELSE 0 END) AS committee_approval_lt_30,
            SUM(CASE WHEN tbl_project.committee_approval = 2 AND DATEDIFF(NOW(), tbl_project.division_committee_approval_date) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS committee_approval_30_45,
            SUM(CASE WHEN tbl_project.committee_approval = 2 AND DATEDIFF(NOW(), tbl_project.division_committee_approval_date) BETWEEN 45 AND 60 THEN 1 ELSE 0 END) AS committee_approval_45_60,
            SUM(CASE WHEN tbl_project.committee_approval = 2 AND DATEDIFF(NOW(), tbl_project.division_committee_approval_date) > 60 THEN 1 ELSE 0 END) AS committee_approval_gt_60,

            SUM(CASE WHEN tbl_project.mantri_approval = 2 AND tbl_project.committee_approval_date!='' THEN 1 ELSE 0 END) AS mantri_approval_pending,
            SUM(CASE WHEN tbl_project.mantri_approval = 2 AND DATEDIFF(NOW(), tbl_project.committee_approval_date) < 30 THEN 1 ELSE 0 END) AS mantri_approval_pending_lt_30,
            SUM(CASE WHEN tbl_project.mantri_approval = 2 AND DATEDIFF(NOW(), tbl_project.committee_approval_date) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS mantri_approval_pending_30_45,
            SUM(CASE WHEN tbl_project.mantri_approval = 2 AND DATEDIFF(NOW(), tbl_project.committee_approval_date) BETWEEN 45 AND 60 THEN 1 ELSE 0 END) AS mantri_approval_pending_45_60,
            SUM(CASE WHEN tbl_project.mantri_approval = 2 AND DATEDIFF(NOW(), tbl_project.committee_approval_date) > 60 THEN 1 ELSE 0 END) AS mantri_approval_pending_gt_60,

            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='SFC' AND tbl_project.created_on!='' THEN 1 ELSE 0 END) AS sfc_approvals_pending,
            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='SFC' AND DATEDIFF(NOW(), tbl_project.created_on) < 30 THEN 1 ELSE 0 END) AS sfc_approvals_pending_lt_30,
            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='SFC' AND DATEDIFF(NOW(), tbl_project.created_on) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS sfc_approvals_pending_30_45,
            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='SFC' AND DATEDIFF(NOW(), tbl_project.created_on) BETWEEN 45 AND 60 THEN 1 ELSE 0 END) AS sfc_approvals_pending_45_60,
            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='SFC' AND DATEDIFF(NOW(), tbl_project.created_on) > 60 THEN 1 ELSE 0 END) AS sfc_approvals_pending_gt_60,

            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='EFC' AND tbl_project.created_on!='' THEN 1 ELSE 0 END) AS efc_approvals_pending,
            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='EFC' AND DATEDIFF(NOW(), tbl_project.created_on) < 30 THEN 1 ELSE 0 END) AS efc_approvals_pending_lt_30,
            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='EFC' AND DATEDIFF(NOW(), tbl_project.created_on) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS efc_approvals_pending_30_45,
            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='EFC' AND DATEDIFF(NOW(), tbl_project.created_on) BETWEEN 45 AND 60 THEN 1 ELSE 0 END) AS efc_approvals_pending_45_60,
            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='EFC' AND DATEDIFF(NOW(), tbl_project.created_on) > 60 THEN 1 ELSE 0 END) AS efc_approvals_pending_gt_60,

            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='PSC' AND tbl_project.created_on!='' THEN 1 ELSE 0 END) AS psc_approvals_pending,
            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='PSC' AND DATEDIFF(NOW(), tbl_project.created_on) < 30 THEN 1 ELSE 0 END) AS psc_approvals_pending_lt_30,
            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='PSC' AND DATEDIFF(NOW(), tbl_project.created_on) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS psc_approvals_pending_30_45,
            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='PSC' AND DATEDIFF(NOW(), tbl_project.created_on) BETWEEN 45 AND 60 THEN 1 ELSE 0 END) AS psc_approvals_pending_45_60,
            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='PSC' AND DATEDIFF(NOW(), tbl_project.created_on) > 60 THEN 1 ELSE 0 END) AS psc_approvals_pending_gt_60,

            SUM(CASE WHEN tbl_project.dpr_status = 1  AND tbl_project.committee_approval_date!='' THEN 1 ELSE 0 END) AS dpr_status_pending,
            SUM(CASE WHEN tbl_project.dpr_status = 1  AND DATEDIFF(NOW(), tbl_project.committee_approval_date) < 30 THEN 1 ELSE 0 END) AS dpr_status_pending_lt_30,
            SUM(CASE WHEN tbl_project.dpr_status = 1  AND DATEDIFF(NOW(), tbl_project.committee_approval_date) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS dpr_status_pending_30_45,
            SUM(CASE WHEN tbl_project.dpr_status = 1  AND DATEDIFF(NOW(), tbl_project.committee_approval_date) BETWEEN 45 AND 60 THEN 1 ELSE 0 END) AS dpr_status_pending_45_60,
            SUM(CASE WHEN tbl_project.dpr_status = 1  AND DATEDIFF(NOW(), tbl_project.committee_approval_date) > 60 THEN 1 ELSE 0 END) AS dpr_status_pending_gt_60,

            SUM(CASE WHEN tbl_project.technical_sanction = 2  AND tbl_project.pro_completion_date!='' THEN 1 ELSE 0 END) AS technical_sanction_pending,
            SUM(CASE WHEN tbl_project.technical_sanction = 2  AND DATEDIFF(NOW(), tbl_project.pro_completion_date) < 15 THEN 1 ELSE 0 END) AS technical_sanction_pending_lt_15,
            SUM(CASE WHEN tbl_project.technical_sanction = 2  AND DATEDIFF(NOW(), tbl_project.pro_completion_date) BETWEEN 15 AND 30 THEN 1 ELSE 0 END) AS technical_sanction_pending_15_30,
            SUM(CASE WHEN tbl_project.technical_sanction = 2  AND DATEDIFF(NOW(), tbl_project.pro_completion_date) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS technical_sanction_pending_30_45,
            SUM(CASE WHEN tbl_project.technical_sanction = 2  AND DATEDIFF(NOW(), tbl_project.pro_completion_date) > 45 THEN 1 ELSE 0 END) AS technical_sanction_pending_gt_45,

            SUM(CASE WHEN tbl_project.administrative_sanction = 2  AND tbl_project.pro_completion_date!='' THEN 1 ELSE 0 END) AS administrative_sanction_pending,
            SUM(CASE WHEN tbl_project.administrative_sanction = 2  AND DATEDIFF(NOW(), tbl_project.pro_completion_date) < 30 THEN 1 ELSE 0 END) AS administrative_sanction_pending_lt_30,
            SUM(CASE WHEN tbl_project.administrative_sanction = 2  AND DATEDIFF(NOW(), tbl_project.pro_completion_date) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS administrative_sanction_pending_30_45,
            SUM(CASE WHEN tbl_project.administrative_sanction = 2  AND DATEDIFF(NOW(), tbl_project.pro_completion_date) BETWEEN 45 AND 60 THEN 1 ELSE 0 END) AS administrative_sanction_pending_45_60,
            SUM(CASE WHEN tbl_project.administrative_sanction = 2  AND DATEDIFF(NOW(), tbl_project.pro_completion_date) > 60 THEN 1 ELSE 0 END) AS administrative_sanction_pending_gt_60,

            SUM(CASE WHEN tbl_project.tender_successful = 0  AND tbl_project.committee_approval_date !='' THEN 1 ELSE 0 END) AS tender_successful_pending,
            SUM(CASE WHEN tbl_project.tender_successful = 0  AND DATEDIFF(NOW(), tbl_project.committee_approval_date) < 60 THEN 1 ELSE 0 END) AS tender_successful_pending_lt_60,
            SUM(CASE WHEN tbl_project.tender_successful = 0  AND DATEDIFF(NOW(), tbl_project.committee_approval_date) BETWEEN 60 AND 90 THEN 1 ELSE 0 END) AS tender_successful_pending_60_90,
            SUM(CASE WHEN tbl_project.tender_successful = 0  AND DATEDIFF(NOW(), tbl_project.committee_approval_date) BETWEEN 90 AND 120 THEN 1 ELSE 0 END) AS tender_successful_pending_90_120,
            SUM(CASE WHEN tbl_project.tender_successful = 0  AND DATEDIFF(NOW(), tbl_project.committee_approval_date) > 120 THEN 1 ELSE 0 END) AS tender_successful_pending_gt_120,

            SUM(CASE WHEN tbl_project.technical_evaluation = 0  AND tbl_project.tender_closing_date!='' THEN 1 ELSE 0 END) AS technical_evaluation_pending,
            SUM(CASE WHEN tbl_project.technical_evaluation = 0  AND DATEDIFF(NOW(), tbl_project.tender_closing_date) < 8 THEN 1 ELSE 0 END) AS technical_evaluation_pending_lt_8,
            SUM(CASE WHEN tbl_project.technical_evaluation = 0  AND DATEDIFF(NOW(), tbl_project.tender_closing_date) BETWEEN 8 AND 15 THEN 1 ELSE 0 END) AS technical_evaluation_pending_8_15,
            SUM(CASE WHEN tbl_project.technical_evaluation = 0  AND DATEDIFF(NOW(), tbl_project.tender_closing_date) BETWEEN 15 AND 30 THEN 1 ELSE 0 END) AS technical_evaluation_pending_15_30,
            SUM(CASE WHEN tbl_project.technical_evaluation = 0  AND DATEDIFF(NOW(), tbl_project.tender_closing_date) > 30 THEN 1 ELSE 0 END) AS technical_evaluation_pending_gt_30,

            SUM(CASE WHEN tbl_project.financial_evaluation = 0  AND tbl_project.technical_evaluation_date !='' THEN 1 ELSE 0 END) AS financial_evaluation_pending,
            SUM(CASE WHEN tbl_project.financial_evaluation = 0  AND DATEDIFF(NOW(), tbl_project.technical_evaluation_date) < 8 THEN 1 ELSE 0 END) AS financial_evaluation_pending_lt_8,
            SUM(CASE WHEN tbl_project.financial_evaluation = 0  AND DATEDIFF(NOW(), tbl_project.technical_evaluation_date) BETWEEN 8 AND 15 THEN 1 ELSE 0 END) AS financial_evaluation_pending_8_15,
            SUM(CASE WHEN tbl_project.financial_evaluation = 0  AND DATEDIFF(NOW(), tbl_project.technical_evaluation_date) BETWEEN 15 AND 30 THEN 1 ELSE 0 END) AS financial_evaluation_pending_15_30,
            SUM(CASE WHEN tbl_project.financial_evaluation = 0  AND DATEDIFF(NOW(), tbl_project.technical_evaluation_date) > 30 THEN 1 ELSE 0 END) AS financial_evaluation_pending_gt_30,

            SUM(CASE WHEN tbl_project.financial_sanction = 0  AND tbl_project.financial_evaluation_date !='' THEN 1 ELSE 0 END) AS financial_sanction_pending,
            SUM(CASE WHEN tbl_project.financial_sanction = 0  AND DATEDIFF(NOW(), tbl_project.financial_evaluation_date) < 15 THEN 1 ELSE 0 END) AS financial_sanction_pending_lt_15,
            SUM(CASE WHEN tbl_project.financial_sanction = 0  AND DATEDIFF(NOW(), tbl_project.financial_evaluation_date) BETWEEN 15 AND 30 THEN 1 ELSE 0 END) AS financial_sanction_pending_15_30,
            SUM(CASE WHEN tbl_project.financial_sanction = 0  AND DATEDIFF(NOW(), tbl_project.financial_evaluation_date) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS financial_sanction_pending_30_45,
            SUM(CASE WHEN tbl_project.financial_sanction = 0  AND DATEDIFF(NOW(), tbl_project.financial_evaluation_date) > 45 THEN 1 ELSE 0 END) AS financial_sanction_pending_gt_45,

            SUM(CASE WHEN tbl_project.loi_issued = 0  AND tbl_project.financial_sanction_date !='' THEN 1 ELSE 0 END) AS loi_issued_pending,
            SUM(CASE WHEN tbl_project.loi_issued = 0  AND DATEDIFF(NOW(), tbl_project.financial_sanction_date) < 3 THEN 1 ELSE 0 END) AS loi_issued_pending_lt_3,
            SUM(CASE WHEN tbl_project.loi_issued = 0  AND DATEDIFF(NOW(), tbl_project.financial_sanction_date) BETWEEN 3 AND 10 THEN 1 ELSE 0 END) AS loi_issued_pending_3_10,
            SUM(CASE WHEN tbl_project.loi_issued = 0  AND DATEDIFF(NOW(), tbl_project.financial_sanction_date) BETWEEN 10 AND 15 THEN 1 ELSE 0 END) AS loi_issued_pending_10_15,
            SUM(CASE WHEN tbl_project.loi_issued = 0  AND DATEDIFF(NOW(), tbl_project.financial_sanction_date) > 15 THEN 1 ELSE 0 END) AS loi_issued_pending_gt_15,

            SUM(CASE WHEN tbl_project.agreement_signed = 0  AND tbl_project.loi_date !='' THEN 1 ELSE 0 END) AS agreement_signed_pending,
            SUM(CASE WHEN tbl_project.agreement_signed = 0  AND DATEDIFF(NOW(), tbl_project.loi_date) < 15 THEN 1 ELSE 0 END) AS agreement_signed_pending_lt_15,
            SUM(CASE WHEN tbl_project.agreement_signed = 0  AND DATEDIFF(NOW(), tbl_project.loi_date) BETWEEN 15 AND 30 THEN 1 ELSE 0 END) AS agreement_signed_pending_15_30,
            SUM(CASE WHEN tbl_project.agreement_signed = 0  AND DATEDIFF(NOW(), tbl_project.loi_date) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS agreement_signed_pending_30_45,
            SUM(CASE WHEN tbl_project.agreement_signed = 0  AND DATEDIFF(NOW(), tbl_project.loi_date) > 45 THEN 1 ELSE 0 END) AS agreement_signed_pending_gt_45,

            SUM(CASE WHEN tbl_project.work_order_issued = 0  AND tbl_project.agreement_date!='' THEN 1 ELSE 0 END) AS work_order_issued_pending,
            SUM(CASE WHEN tbl_project.work_order_issued = 0  AND DATEDIFF(NOW(), tbl_project.agreement_date) < 3 THEN 1 ELSE 0 END) AS work_order_issued_pending_lt_3,
            SUM(CASE WHEN tbl_project.work_order_issued = 0  AND DATEDIFF(NOW(), tbl_project.agreement_date) BETWEEN 3 AND 10 THEN 1 ELSE 0 END) AS work_order_issued_pending_3_10,
            SUM(CASE WHEN tbl_project.work_order_issued = 0  AND DATEDIFF(NOW(), tbl_project.agreement_date) BETWEEN 10 AND 15 THEN 1 ELSE 0 END) AS work_order_issued_pending_10_15,
            SUM(CASE WHEN tbl_project.work_order_issued = 0  AND DATEDIFF(NOW(), tbl_project.agreement_date) > 15 THEN 1 ELSE 0 END) AS work_order_issued_pending_gt_15

            FROM `tbl_agency` 
            LEFT JOIN tbl_project ON tbl_project.executing_agency_id = tbl_agency.agency_id WHERE  
            tbl_agency.agency_status=1 AND tbl_project.project_status=1 AND tbl_project.is_deleted = 0  $whereCondi";

        $summaryData = $this->CommonMdl->rawQueryObj($sql);
        $res['summaryData'] = $summaryData[0];
        $res['summaryhtml'] =$this->load->view('delayMonitoringTabsPages/summaryViewTab', $res, true);
        $data['completeDelayedMonitoringAjaxPage'] = $this->load->view('dashboardDelayTabView', $res, true);
        echo json_encode($data);
        exit;       
    }



    public function getStageWiseDelayedMonitoringData(){
        $department_id = $this->input->post('department_id') ?? [];
        $is_critical = $this->input->post('is_critical');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $project_category_id = $this->input->post('project_category');
        $national_priority = $this->input->post('national_priority');
        $infrastructure_type = $this->input->post('infrastructure_type');
        $monitoring_time = $this->input->post('monitoring_time');
        $project_priority = $this->input->post('project_priority');
        $project_districts_id = $this->input->post('project_districts_id');
        $switchValue = $this->input->post('switchValue');
        $committee_approval  = $this->input->post('committee_approval');
        $mantri_approval  = $this->input->post('mantri_approval');
        $budget_type = $this->input->post('budget_type');
        $sfc_efc_psc_type = $this->input->post('sfc_efc_psc_type');
        $sfc_efc_psc_approvals = $this->input->post('sfc_efc_psc_approvals');
        $dpr_status = $this->input->post('dpr_status');
        $technical_sanction = $this->input->post('technical_sanction');
        $administrative_sanction = $this->input->post('administrative_sanction');
        $tender_published = $this->input->post('tender_published');
        $technical_evaluation = $this->input->post('technical_evaluation');
        $financial_evaluation = $this->input->post('financial_evaluation');
        $financial_sanction = $this->input->post('financial_sanction');
        $loi_issued = $this->input->post('loi_issued');
        $agreement_signed = $this->input->post('agreement_signed');
        $work_order_issued = $this->input->post('work_order_issued');
        $cost_range = $this->input->post('cost_range');
        $stage_name = $this->input->post('stage_name');


        if ($start_date != '') {
            $start_date = date('Y-m-d', strtotime($start_date));
        }
        if ($end_date != '') {
            $end_date = date('Y-m-d', strtotime($end_date));
        }

        $userId = $this->session->userdata('cv_user_id');

        $whereCondi = ' AND tbl_project.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND allowed_status = 1 ) ';
        if (!empty($department_id)) {
            $departmentIds = implode(',', $department_id);
            $departmentIds = str_replace("Select Department,", "", $departmentIds);
            if ($departmentIds != '') {
                $whereCondi .= " AND (tbl_project.project_department_id IN($departmentIds) OR tbl_project.executing_agency_id IN($departmentIds))";
            }
        }

        if($switchValue!='' && $switchValue==223){
            $whereCondi .= " AND FIND_IN_SET(223, tbl_project.budget_type) ";
        }
        if($switchValue!='' && $switchValue==0){
            $whereCondi .= " AND NOT FIND_IN_SET(223, tbl_project.budget_type) ";
        }

        if ($project_category_id != '') {
            $whereCondi .= " AND tbl_project.project_category_id='$project_category_id'";
        }
        if ($is_critical != '') {
            $whereCondi .= " AND tbl_project.is_critical_project='$is_critical'";
        }

        if ($committee_approval != '') {
                $whereCondi .= " AND tbl_project.committee_approval='$committee_approval'";
        }
        if ($mantri_approval != '') {
                $whereCondi .= " AND tbl_project.mantri_approval='$mantri_approval'";
        }

        if ($budget_type != '') {
            $whereCondi .= " AND FIND_IN_SET(".$budget_type.", tbl_project.budget_type) ";
        }
        if ($sfc_efc_psc_type != '') {
            $whereCondi .= " AND tbl_project.sfc_efc_psc_type = $sfc_efc_psc_type";
        }
        if ($sfc_efc_psc_approvals != '') {
            $whereCondi .= " AND tbl_project.sfc_efc_psc_approvals = $sfc_efc_psc_approvals";
        }
        if ($dpr_status != '') {
            $whereCondi .= " AND tbl_project.dpr_status = $dpr_status";
        }
        if ($technical_sanction != '') {
            $whereCondi .= " AND tbl_project.technical_sanction = $technical_sanction";
        }
        if ($administrative_sanction != '') {
            $whereCondi .= " AND tbl_project.administrative_sanction = $administrative_sanction";
        }
        if ($tender_published != '') {
            $whereCondi .= " AND tbl_project.tender_published = $tender_published";
        }
        if ($technical_evaluation != '') {
            $whereCondi .= " AND tbl_project.technical_evaluation = $technical_evaluation";
        }
        if ($financial_evaluation != '') {
            $whereCondi .= " AND tbl_project.financial_evaluation = $financial_evaluation";
        }
        if ($financial_sanction != '') {
            $whereCondi .= " AND tbl_project.financial_sanction = $financial_sanction";
        }
        if ($loi_issued != '') {
            $whereCondi .= " AND tbl_project.loi_issued = $loi_issued";
        }
        if ($agreement_signed != '') {
            $whereCondi .= " AND tbl_project.agreement_signed = $agreement_signed";
        }
        if ($work_order_issued != '') {
            $whereCondi .= " AND tbl_project.work_order_issued = $work_order_issued";
        }
        if ($work_order_issued != '') {
            $whereCondi .= " AND tbl_project.work_order_issued = $work_order_issued";
        }
        // if ($cost_range != '') {
        //     $whereCondi .= " AND tbl_project.proposed_tentative_cost $cost_range";
        // }

        if (!empty($cost_range) && is_array($cost_range)) {
            $costconditions = [];
            foreach ($cost_range as $range) {
                $range = trim($range);
                if ($range !== '') {
                    $costconditions[] = "tbl_project.mantri_sanctioned_amount $range";
                }
            }
            if (!empty($costconditions)) {
                $whereCondi .= " AND (" . implode(' OR ', $costconditions) . ")";
            }
        }

        if ($start_date != '' && $end_date != '') {
            $whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_completion_date <= '$end_date'";
        } elseif ($start_date != '') {
            $whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_start_date != '0000-00-00'";
        } elseif ($end_date != '') {
            $whereCondi .= " AND tbl_project.project_completion_date <= '$end_date' AND tbl_project.project_completion_date != '0000-00-00'";
        }
        if ($project_category_id != '') {
            $whereCondi .= " AND tbl_project.project_category_id='$project_category_id'";
        }
        if (!empty($project_districts_id)) {
            $whereCondi .= " AND (";
            $districtConds = [];
            foreach ($project_districts_id as $districtId) {
                $districtConds[] = "FIND_IN_SET(" . (int)$districtId . ", tbl_project.project_districts_id)";
            }
            $whereCondi .= implode(" OR ", $districtConds) . ")";
        }
        if ($national_priority != '' && $national_priority != '--Select--' ) {
            $whereCondi .= " AND tbl_project.national_priority=$national_priority";
        }
        if ($infrastructure_type != '' && $infrastructure_type != '--Select--' ) {
            $whereCondi .= " AND tbl_project.infrastructure_type=$infrastructure_type";
        }
        if ($monitoring_time != '' && $monitoring_time != '--Select--' ) {
            $whereCondi .= " AND tbl_project.monitoring_time=$monitoring_time";
        }
        if ($project_priority != '' && $project_priority != '--Select--' ) {
            $whereCondi .= " AND tbl_project.project_priority=$project_priority";
        }

        $sql = "SELECT tbl_agency.agency_id,tbl_agency.agency_name, ";
        if($stage_name=='division_committee_pending'){
            
            $sql .=" SUM(CASE WHEN tbl_project.division_committee_approval = 2 AND tbl_project.created_on !='' THEN 1 ELSE 0 END) AS division_committee_pending,
            SUM(CASE WHEN tbl_project.division_committee_approval = 2 AND DATEDIFF(NOW(), tbl_project.created_on) < 30 THEN 1 ELSE 0 END) AS division_committee_pending_lt_30,
            SUM(CASE WHEN tbl_project.division_committee_approval = 2 AND DATEDIFF(NOW(), tbl_project.created_on) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS division_committee_pending_30_45,
            SUM(CASE WHEN tbl_project.division_committee_approval = 2 AND DATEDIFF(NOW(), tbl_project.created_on) BETWEEN 45 AND 60 THEN 1 ELSE 0 END) AS division_committee_pending_45_60,
            SUM(CASE WHEN tbl_project.division_committee_approval = 2 AND DATEDIFF(NOW(), tbl_project.created_on) > 60 THEN 1 ELSE 0 END) AS division_committee_pending_gt_60, ";
        }
        if($stage_name=='committee_approvale_pending'){

            $sql .=" SUM(CASE WHEN tbl_project.committee_approval = 2 AND tbl_project.division_committee_approval_date!='' THEN 1 ELSE 0 END) AS committee_approvale_pending,
            SUM(CASE WHEN tbl_project.committee_approval = 2 AND DATEDIFF(NOW(), tbl_project.division_committee_approval_date) < 30 THEN 1 ELSE 0 END) AS committee_approvale_pending_lt_30,
            SUM(CASE WHEN tbl_project.committee_approval = 2 AND DATEDIFF(NOW(), tbl_project.division_committee_approval_date) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS committee_approvale_pending_30_45,
            SUM(CASE WHEN tbl_project.committee_approval = 2 AND DATEDIFF(NOW(), tbl_project.division_committee_approval_date) BETWEEN 45 AND 60 THEN 1 ELSE 0 END) AS committee_approvale_pending_45_60,
            SUM(CASE WHEN tbl_project.committee_approval = 2 AND DATEDIFF(NOW(), tbl_project.division_committee_approval_date) > 60 THEN 1 ELSE 0 END) AS committee_approvale_pending_gt_60,  ";
        }
        if($stage_name=='mantri_approval_pending'){

            $sql .=" SUM(CASE WHEN tbl_project.mantri_approval = 2 AND tbl_project.committee_approval_date!='' THEN 1 ELSE 0 END) AS mantri_approval_pending,
            SUM(CASE WHEN tbl_project.mantri_approval = 2 AND DATEDIFF(NOW(), tbl_project.committee_approval_date) < 30 THEN 1 ELSE 0 END) AS mantri_approval_pending_lt_30,
            SUM(CASE WHEN tbl_project.mantri_approval = 2 AND DATEDIFF(NOW(), tbl_project.committee_approval_date) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS mantri_approval_pending_30_45,
            SUM(CASE WHEN tbl_project.mantri_approval = 2 AND DATEDIFF(NOW(), tbl_project.committee_approval_date) BETWEEN 45 AND 60 THEN 1 ELSE 0 END) AS mantri_approval_pending_45_60,
            SUM(CASE WHEN tbl_project.mantri_approval = 2 AND DATEDIFF(NOW(), tbl_project.committee_approval_date) > 60 THEN 1 ELSE 0 END) AS mantri_approval_pending_gt_60, ";
        }
        if($stage_name=='sfc_approvals_pending'){
            $sql .=" SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='SFC' AND tbl_project.created_on!='' THEN 1 ELSE 0 END) AS sfc_approvals_pending,
            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='SFC' AND DATEDIFF(NOW(), tbl_project.created_on) < 30 THEN 1 ELSE 0 END) AS sfc_approvals_pending_lt_30,
            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='SFC' AND DATEDIFF(NOW(), tbl_project.created_on) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS sfc_approvals_pending_30_45,
            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='SFC' AND DATEDIFF(NOW(), tbl_project.created_on) BETWEEN 45 AND 60 THEN 1 ELSE 0 END) AS sfc_approvals_pending_45_60,
            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='SFC' AND DATEDIFF(NOW(), tbl_project.created_on) > 60 THEN 1 ELSE 0 END) AS sfc_approvals_pending_gt_60, ";
        }
        if($stage_name=='efc_approvals_pending'){
            $sql .=" SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='EFC' AND tbl_project.created_on!='' THEN 1 ELSE 0 END) AS efc_approvals_pending,
            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='EFC' AND DATEDIFF(NOW(), tbl_project.created_on) < 30 THEN 1 ELSE 0 END) AS efc_approvals_pending_lt_30,
            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='EFC' AND DATEDIFF(NOW(), tbl_project.created_on) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS efc_approvals_pending_30_45,
            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='EFC' AND DATEDIFF(NOW(), tbl_project.created_on) BETWEEN 45 AND 60 THEN 1 ELSE 0 END) AS efc_approvals_pending_45_60,
            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='EFC' AND DATEDIFF(NOW(), tbl_project.created_on) > 60 THEN 1 ELSE 0 END) AS efc_approvals_pending_gt_60, ";
        }
        if($stage_name=='psc_approvals_pending'){
            $sql .=" SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='PSC' AND tbl_project.created_on!='' THEN 1 ELSE 0 END) AS psc_approvals_pending,
            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='PSC' AND DATEDIFF(NOW(), tbl_project.created_on) < 30 THEN 1 ELSE 0 END) AS psc_approvals_pending_lt_30,
            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='PSC' AND DATEDIFF(NOW(), tbl_project.created_on) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS psc_approvals_pending_30_45,
            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='PSC' AND DATEDIFF(NOW(), tbl_project.created_on) BETWEEN 45 AND 60 THEN 1 ELSE 0 END) AS psc_approvals_pending_45_60,
            SUM(CASE WHEN tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='PSC' AND DATEDIFF(NOW(), tbl_project.created_on) > 60 THEN 1 ELSE 0 END) AS psc_approvals_pending_gt_60, ";
        }
        if($stage_name=='dpr_status_pending'){
            $sql .=" SUM(CASE WHEN tbl_project.dpr_status = 1  AND tbl_project.committee_approval_date!='' THEN 1 ELSE 0 END) AS dpr_status_pending,
            SUM(CASE WHEN tbl_project.dpr_status = 1  AND DATEDIFF(NOW(), tbl_project.committee_approval_date) < 30 THEN 1 ELSE 0 END) AS dpr_status_pending_lt_30,
            SUM(CASE WHEN tbl_project.dpr_status = 1  AND DATEDIFF(NOW(), tbl_project.committee_approval_date) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS dpr_status_pending_30_45,
            SUM(CASE WHEN tbl_project.dpr_status = 1  AND DATEDIFF(NOW(), tbl_project.committee_approval_date) BETWEEN 45 AND 60 THEN 1 ELSE 0 END) AS dpr_status_pending_45_60,
            SUM(CASE WHEN tbl_project.dpr_status = 1  AND DATEDIFF(NOW(), tbl_project.committee_approval_date) > 60 THEN 1 ELSE 0 END) AS dpr_status_pending_gt_60, ";
        }
        if($stage_name=='technical_sanction_pending'){
           $sql .="  SUM(CASE WHEN tbl_project.technical_sanction = 2  AND tbl_project.pro_completion_date!='' THEN 1 ELSE 0 END) AS technical_sanction_pending,
            SUM(CASE WHEN tbl_project.technical_sanction = 2  AND DATEDIFF(NOW(), tbl_project.pro_completion_date) < 15 THEN 1 ELSE 0 END) AS technical_sanction_pending_lt_15,
            SUM(CASE WHEN tbl_project.technical_sanction = 2  AND DATEDIFF(NOW(), tbl_project.pro_completion_date) BETWEEN 15 AND 30 THEN 1 ELSE 0 END) AS technical_sanction_pending_15_30,
            SUM(CASE WHEN tbl_project.technical_sanction = 2  AND DATEDIFF(NOW(), tbl_project.pro_completion_date) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS technical_sanction_pending_30_45,
            SUM(CASE WHEN tbl_project.technical_sanction = 2  AND DATEDIFF(NOW(), tbl_project.pro_completion_date) > 45 THEN 1 ELSE 0 END) AS technical_sanction_pending_gt_45, ";
        }
        if($stage_name=='administrative_sanction_pending'){
           $sql .="  SUM(CASE WHEN tbl_project.administrative_sanction = 2  AND tbl_project.pro_completion_date!='' THEN 1 ELSE 0 END) AS administrative_sanction_pending,
            SUM(CASE WHEN tbl_project.administrative_sanction = 2  AND DATEDIFF(NOW(), tbl_project.pro_completion_date) < 30 THEN 1 ELSE 0 END) AS administrative_sanction_pending_lt_30,
            SUM(CASE WHEN tbl_project.administrative_sanction = 2  AND DATEDIFF(NOW(), tbl_project.pro_completion_date) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS administrative_sanction_pending_30_45,
            SUM(CASE WHEN tbl_project.administrative_sanction = 2  AND DATEDIFF(NOW(), tbl_project.pro_completion_date) BETWEEN 45 AND 60 THEN 1 ELSE 0 END) AS administrative_sanction_pending_45_60,
            SUM(CASE WHEN tbl_project.administrative_sanction = 2  AND DATEDIFF(NOW(), tbl_project.pro_completion_date) > 60 THEN 1 ELSE 0 END) AS administrative_sanction_pending_gt_60, ";
        }
        if($stage_name=='tender_successful_pending'){
           $sql .="  SUM(CASE WHEN tbl_project.tender_successful = 0  AND tbl_project.committee_approval_date !='' THEN 1 ELSE 0 END) AS tender_successful_pending,
            SUM(CASE WHEN tbl_project.tender_successful = 0  AND DATEDIFF(NOW(), tbl_project.committee_approval_date) < 60 THEN 1 ELSE 0 END) AS tender_successful_pending_lt_60,
            SUM(CASE WHEN tbl_project.tender_successful = 0  AND DATEDIFF(NOW(), tbl_project.committee_approval_date) BETWEEN 60 AND 90 THEN 1 ELSE 0 END) AS tender_successful_pending_60_90,
            SUM(CASE WHEN tbl_project.tender_successful = 0  AND DATEDIFF(NOW(), tbl_project.committee_approval_date) BETWEEN 90 AND 120 THEN 1 ELSE 0 END) AS tender_successful_pending_90_120,
            SUM(CASE WHEN tbl_project.tender_successful = 0  AND DATEDIFF(NOW(), tbl_project.committee_approval_date) > 120 THEN 1 ELSE 0 END) AS tender_successful_pending_gt_120, ";
        }
        if($stage_name=='technical_evaluation_pending'){
           $sql .="  SUM(CASE WHEN tbl_project.technical_evaluation = 0  AND tbl_project.tender_closing_date!='' THEN 1 ELSE 0 END) AS technical_evaluation_pending,
            SUM(CASE WHEN tbl_project.technical_evaluation = 0  AND DATEDIFF(NOW(), tbl_project.tender_closing_date) < 8 THEN 1 ELSE 0 END) AS technical_evaluation_pending_lt_8,
            SUM(CASE WHEN tbl_project.technical_evaluation = 0  AND DATEDIFF(NOW(), tbl_project.tender_closing_date) BETWEEN 8 AND 15 THEN 1 ELSE 0 END) AS technical_evaluation_pending_8_15,
            SUM(CASE WHEN tbl_project.technical_evaluation = 0  AND DATEDIFF(NOW(), tbl_project.tender_closing_date) BETWEEN 15 AND 30 THEN 1 ELSE 0 END) AS technical_evaluation_pending_15_30,
            SUM(CASE WHEN tbl_project.technical_evaluation = 0  AND DATEDIFF(NOW(), tbl_project.tender_closing_date) > 30 THEN 1 ELSE 0 END) AS technical_evaluation_pending_gt_30, ";
        }
        if($stage_name=='financial_evaluation_pending'){
            $sql .=" 

            SUM(CASE WHEN tbl_project.financial_evaluation = 0  AND tbl_project.technical_evaluation_date !='' THEN 1 ELSE 0 END) AS financial_evaluation_pending,
            SUM(CASE WHEN tbl_project.financial_evaluation = 0  AND DATEDIFF(NOW(), tbl_project.technical_evaluation_date) < 8 THEN 1 ELSE 0 END) AS financial_evaluation_pending_lt_8,
            SUM(CASE WHEN tbl_project.financial_evaluation = 0  AND DATEDIFF(NOW(), tbl_project.technical_evaluation_date) BETWEEN 8 AND 15 THEN 1 ELSE 0 END) AS financial_evaluation_pending_8_15,
            SUM(CASE WHEN tbl_project.financial_evaluation = 0  AND DATEDIFF(NOW(), tbl_project.technical_evaluation_date) BETWEEN 15 AND 30 THEN 1 ELSE 0 END) AS financial_evaluation_pending_15_30,
            SUM(CASE WHEN tbl_project.financial_evaluation = 0  AND DATEDIFF(NOW(), tbl_project.technical_evaluation_date) > 30 THEN 1 ELSE 0 END) AS financial_evaluation_pending_gt_30, ";
        }
        if($stage_name=='financial_sanction_pending'){
            $sql .=" SUM(CASE WHEN tbl_project.financial_sanction = 0  AND tbl_project.financial_evaluation_date !='' THEN 1 ELSE 0 END) AS financial_sanction_pending,
            SUM(CASE WHEN tbl_project.financial_sanction = 0  AND DATEDIFF(NOW(), tbl_project.financial_evaluation_date) < 15 THEN 1 ELSE 0 END) AS financial_sanction_pending_lt_15,
            SUM(CASE WHEN tbl_project.financial_sanction = 0  AND DATEDIFF(NOW(), tbl_project.financial_evaluation_date) BETWEEN 15 AND 30 THEN 1 ELSE 0 END) AS financial_sanction_pending_15_30,
            SUM(CASE WHEN tbl_project.financial_sanction = 0  AND DATEDIFF(NOW(), tbl_project.financial_evaluation_date) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS financial_sanction_pending_30_45,
            SUM(CASE WHEN tbl_project.financial_sanction = 0  AND DATEDIFF(NOW(), tbl_project.financial_evaluation_date) > 45 THEN 1 ELSE 0 END) AS financial_sanction_pending_gt_45, ";
        }
        if($stage_name=='loi_issued_pending'){
            $sql .=" SUM(CASE WHEN tbl_project.loi_issued = 0  AND tbl_project.financial_sanction_date !='' THEN 1 ELSE 0 END) AS loi_issued_pending,
            SUM(CASE WHEN tbl_project.loi_issued = 0  AND DATEDIFF(NOW(), tbl_project.financial_sanction_date) < 3 THEN 1 ELSE 0 END) AS loi_issued_pending_lt_3,
            SUM(CASE WHEN tbl_project.loi_issued = 0  AND DATEDIFF(NOW(), tbl_project.financial_sanction_date) BETWEEN 3 AND 10 THEN 1 ELSE 0 END) AS loi_issued_pending_3_10,
            SUM(CASE WHEN tbl_project.loi_issued = 0  AND DATEDIFF(NOW(), tbl_project.financial_sanction_date) BETWEEN 10 AND 15 THEN 1 ELSE 0 END) AS loi_issued_pending_10_15,
            SUM(CASE WHEN tbl_project.loi_issued = 0  AND DATEDIFF(NOW(), tbl_project.financial_sanction_date) > 15 THEN 1 ELSE 0 END) AS loi_issued_pending_gt_15, ";
        }
        if($stage_name=='agreement_signed_pending'){
            $sql .=" SUM(CASE WHEN tbl_project.agreement_signed = 0  AND tbl_project.loi_date !='' THEN 1 ELSE 0 END) AS agreement_signed_pending,
            SUM(CASE WHEN tbl_project.agreement_signed = 0  AND DATEDIFF(NOW(), tbl_project.loi_date) < 15 THEN 1 ELSE 0 END) AS agreement_signed_pending_lt_15,
            SUM(CASE WHEN tbl_project.agreement_signed = 0  AND DATEDIFF(NOW(), tbl_project.loi_date) BETWEEN 15 AND 30 THEN 1 ELSE 0 END) AS agreement_signed_pending_15_30,
            SUM(CASE WHEN tbl_project.agreement_signed = 0  AND DATEDIFF(NOW(), tbl_project.loi_date) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS agreement_signed_pending_30_45,
            SUM(CASE WHEN tbl_project.agreement_signed = 0  AND DATEDIFF(NOW(), tbl_project.loi_date) > 45 THEN 1 ELSE 0 END) AS agreement_signed_pending_gt_45, ";
        }
        if($stage_name=='work_order_issued_pending'){
           $sql .="  SUM(CASE WHEN tbl_project.work_order_issued = 0  AND tbl_project.agreement_date!='' THEN 1 ELSE 0 END) AS work_order_issued_pending,
            SUM(CASE WHEN tbl_project.work_order_issued = 0  AND DATEDIFF(NOW(), tbl_project.agreement_date) < 3 THEN 1 ELSE 0 END) AS work_order_issued_pending_lt_3,
            SUM(CASE WHEN tbl_project.work_order_issued = 0  AND DATEDIFF(NOW(), tbl_project.agreement_date) BETWEEN 3 AND 10 THEN 1 ELSE 0 END) AS work_order_issued_pending_3_10,
            SUM(CASE WHEN tbl_project.work_order_issued = 0  AND DATEDIFF(NOW(), tbl_project.agreement_date) BETWEEN 10 AND 15 THEN 1 ELSE 0 END) AS work_order_issued_pending_10_15,
            SUM(CASE WHEN tbl_project.work_order_issued = 0  AND DATEDIFF(NOW(), tbl_project.agreement_date) > 15 THEN 1 ELSE 0 END) AS work_order_issued_pending_gt_15,  ";
        }
        
        $sql .=" tbl_agency.agency_name FROM `tbl_agency` 
            LEFT JOIN tbl_project ON tbl_project.executing_agency_id = tbl_agency.agency_id WHERE  
            tbl_agency.agency_status=1 AND tbl_project.project_status=1 AND tbl_project.is_deleted = 0 $whereCondi GROUP BY tbl_agency.agency_id  HAVING $stage_name > 0 ORDER BY $stage_name DESC";
        
        $stageWiseData = $this->CommonMdl->rawQueryObj($sql);
        $res['stage_name']=$stage_name;
        $res['stageWiseData'] = $stageWiseData;
        $data['stage_name']=$stage_name;
        $data['stageWiseProjectCountTableData'] = $this->load->view('delayMonitoringTabsPages/csCommitteePendingViewTab', $res, true);
        echo json_encode($data);
        exit;       
    }

    public function getDelayMonitoringStageRowdata(){
        $department_id = $this->input->post('department_id') ?? [];
        $is_critical = $this->input->post('is_critical');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $project_category_id = $this->input->post('project_category');
        $national_priority = $this->input->post('national_priority');
        $infrastructure_type = $this->input->post('infrastructure_type');
        $monitoring_time = $this->input->post('monitoring_time');
        $project_priority = $this->input->post('project_priority');
        $project_districts_id = $this->input->post('project_districts_id');
        $switchValue = $this->input->post('switchValue');
        $committee_approval  = $this->input->post('committee_approval');
        $mantri_approval  = $this->input->post('mantri_approval');
        $budget_type = $this->input->post('budget_type');
        $sfc_efc_psc_type = $this->input->post('sfc_efc_psc_type');
        $sfc_efc_psc_approvals = $this->input->post('sfc_efc_psc_approvals');
        $dpr_status = $this->input->post('dpr_status');
        $technical_sanction = $this->input->post('technical_sanction');
        $administrative_sanction = $this->input->post('administrative_sanction');
        $tender_published = $this->input->post('tender_published');
        $technical_evaluation = $this->input->post('technical_evaluation');
        $financial_evaluation = $this->input->post('financial_evaluation');
        $financial_sanction = $this->input->post('financial_sanction');
        $loi_issued = $this->input->post('loi_issued');
        $agreement_signed = $this->input->post('agreement_signed');
        $work_order_issued = $this->input->post('work_order_issued');
        $cost_range = $this->input->post('cost_range');
        $stage_name = $this->input->post('stage_name');
        $duration = $this->input->post('duration');
        $agency_id = $this->input->post('agency_id');
        
        $sqlDuration ='';

        if($duration=='_lt_30'){
            $sqlDuration = "  < 30";
        }
        if($duration=='_30_45'){
            $sqlDuration = " BETWEEN 30 AND 45";
        }
        if($duration=='_45_60'){
            $sqlDuration = "  BETWEEN 45 AND 60";
        }
        if($duration=='_gt_60'){
            $sqlDuration = "  > 60";
        }

        if($duration=='_lt_15'){
            $sqlDuration = "  < 50";
        }
        if($duration=='_15_30'){
            $sqlDuration = "  BETWEEN 15 AND 30";
        }
        if($duration=='_30_45'){
            $sqlDuration = "   BETWEEN 30 AND 45";
        }
        if($duration=='_gt_45'){
            $sqlDuration = "  > 45";
        }


        if($duration=='_lt_60'){
            $sqlDuration = "  < 60";
        }
        if($duration=='_60_90'){
            $sqlDuration = "  BETWEEN 60 AND 90";
        }
        if($duration=='_90_120'){
            $sqlDuration = "  BETWEEN 90 AND 120";
        }
        if($duration=='_gt_120'){
            $sqlDuration = "  > 120";
        }

        if($duration=='_lt_8'){
            $sqlDuration = "  < 8 ";
        }
        if($duration=='_8_15'){
            $sqlDuration = "  BETWEEN 8 AND 15";
        }
        if($duration=='_15_30'){
            $sqlDuration = "   BETWEEN 15 AND 30";
        }
        if($duration=='_gt_30'){
            $sqlDuration = "  > 30";
        }

        if($duration=='_lt_3'){
            $sqlDuration = "  < 3";
        }
        if($duration=='_3_10'){
            $sqlDuration = "  BETWEEN 3 AND 10";
        }
        if($duration=='_10_15'){
            $sqlDuration = "  BETWEEN 10 AND 15";
        }
        if($duration=='_gt_15'){
            $sqlDuration = "  > 15";
        }

        if ($start_date != '') {
            $start_date = date('Y-m-d', strtotime($start_date));
        }
        if ($end_date != '') {
            $end_date = date('Y-m-d', strtotime($end_date));
        }

        $userId = $this->session->userdata('cv_user_id');

        $whereCondi = ' AND tbl_project.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND allowed_status = 1 ) ';
        if (!empty($department_id)) {
            $departmentIds = implode(',', $department_id);
            $departmentIds = str_replace("Select Department,", "", $departmentIds);
            if ($departmentIds != '') {
                $whereCondi .= " AND (tbl_project.project_department_id IN($departmentIds) OR tbl_project.executing_agency_id IN($departmentIds))";
            }
        }
        if($agency_id!='' && $agency_id > 0){
            $whereCondi .= " AND tbl_project.executing_agency_id = $agency_id";
        }

        if($switchValue!='' && $switchValue==223){
            $whereCondi .= " AND FIND_IN_SET(223, tbl_project.budget_type) ";
        }
        if($switchValue!='' && $switchValue==0){
            $whereCondi .= " AND NOT FIND_IN_SET(223, tbl_project.budget_type) ";
        }

        if ($project_category_id != '') {
            $whereCondi .= " AND tbl_project.project_category_id='$project_category_id'";
        }
        if ($is_critical != '') {
            $whereCondi .= " AND tbl_project.is_critical_project='$is_critical'";
        }

        if ($committee_approval != '') {
                $whereCondi .= " AND tbl_project.committee_approval='$committee_approval'";
        }
        if ($mantri_approval != '') {
                $whereCondi .= " AND tbl_project.mantri_approval='$mantri_approval'";
        }

        if ($budget_type != '') {
            $whereCondi .= " AND FIND_IN_SET(".$budget_type.", tbl_project.budget_type) ";
        }
        if ($sfc_efc_psc_type != '') {
            $whereCondi .= " AND tbl_project.sfc_efc_psc_type = $sfc_efc_psc_type";
        }
        if ($sfc_efc_psc_approvals != '') {
            $whereCondi .= " AND tbl_project.sfc_efc_psc_approvals = $sfc_efc_psc_approvals";
        }
        if ($dpr_status != '') {
            $whereCondi .= " AND tbl_project.dpr_status = $dpr_status";
        }
        if ($technical_sanction != '') {
            $whereCondi .= " AND tbl_project.technical_sanction = $technical_sanction";
        }
        if ($administrative_sanction != '') {
            $whereCondi .= " AND tbl_project.administrative_sanction = $administrative_sanction";
        }
        if ($tender_published != '') {
            $whereCondi .= " AND tbl_project.tender_published = $tender_published";
        }
        if ($technical_evaluation != '') {
            $whereCondi .= " AND tbl_project.technical_evaluation = $technical_evaluation";
        }
        if ($financial_evaluation != '') {
            $whereCondi .= " AND tbl_project.financial_evaluation = $financial_evaluation";
        }
        if ($financial_sanction != '') {
            $whereCondi .= " AND tbl_project.financial_sanction = $financial_sanction";
        }
        if ($loi_issued != '') {
            $whereCondi .= " AND tbl_project.loi_issued = $loi_issued";
        }
        if ($agreement_signed != '') {
            $whereCondi .= " AND tbl_project.agreement_signed = $agreement_signed";
        }
        if ($work_order_issued != '') {
            $whereCondi .= " AND tbl_project.work_order_issued = $work_order_issued";
        }
        if ($work_order_issued != '') {
            $whereCondi .= " AND tbl_project.work_order_issued = $work_order_issued";
        }
        // if ($cost_range != '') {
        //     $whereCondi .= " AND tbl_project.proposed_tentative_cost $cost_range";
        // }
        if (!empty($cost_range) && is_array($cost_range)) {
            $costconditions = [];
            foreach ($cost_range as $range) {
                $range = trim($range);
                if ($range !== '') {
                    $costconditions[] = "tbl_project.mantri_sanctioned_amount $range";
                }
            }
            if (!empty($costconditions)) {
                $whereCondi .= " AND (" . implode(' OR ', $costconditions) . ")";
            }
        }

        if ($start_date != '' && $end_date != '') {
            $whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_completion_date <= '$end_date'";
        } elseif ($start_date != '') {
            $whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_start_date != '0000-00-00'";
        } elseif ($end_date != '') {
            $whereCondi .= " AND tbl_project.project_completion_date <= '$end_date' AND tbl_project.project_completion_date != '0000-00-00'";
        }

        if ($project_category_id != '') {
            $whereCondi .= " AND tbl_project.project_category_id='$project_category_id'";
        }

        if (!empty($project_districts_id)) {
            $whereCondi .= " AND (";
            $districtConds = [];
            foreach ($project_districts_id as $districtId) {
                $districtConds[] = "FIND_IN_SET(" . (int)$districtId . ", tbl_project.project_districts_id)";
            }
            $whereCondi .= implode(" OR ", $districtConds) . ")";
        }
        if ($national_priority != '' && $national_priority != '--Select--' ) {
            $whereCondi .= " AND tbl_project.national_priority=$national_priority";
        }
        if ($infrastructure_type != '' && $infrastructure_type != '--Select--' ) {
            $whereCondi .= " AND tbl_project.infrastructure_type=$infrastructure_type";
        }
        if ($monitoring_time != '' && $monitoring_time != '--Select--' ) {
            $whereCondi .= " AND tbl_project.monitoring_time=$monitoring_time";
        }
        if ($project_priority != '' && $project_priority != '--Select--' ) {
            $whereCondi .= " AND tbl_project.project_priority=$project_priority";
        }
        if($stage_name=='division_committee_pending'){
            $whereCondi .=" AND tbl_project.division_committee_approval = 2 AND DATEDIFF(NOW(), tbl_project.created_on) $sqlDuration";
        }
        if($stage_name=='committee_approvale_pending'){
            $whereCondi .=" AND tbl_project.committee_approval = 2 AND DATEDIFF(NOW(), tbl_project.division_committee_approval_date) $sqlDuration";
        }
        if($stage_name=='mantri_approval_pending'){
            $whereCondi .=" AND tbl_project.mantri_approval = 2 AND DATEDIFF(NOW(), tbl_project.committee_approval_date) $sqlDuration";
        }
        if($stage_name=='sfc_approvals_pending'){
            $whereCondi .=" AND tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='SFC' AND DATEDIFF(NOW(), tbl_project.created_on) $sqlDuration";
        }
        if($stage_name=='efc_approvals_pending'){
            $whereCondi .=" AND tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='EFC' AND DATEDIFF(NOW(), tbl_project.created_on) $sqlDuration";
            
        }
        if($stage_name=='psc_approvals_pending'){
            $whereCondi .=" AND tbl_project.sfc_efc_psc_approvals = 2 AND tbl_project.sfc_efc_psc_type='PSC' AND DATEDIFF(NOW(), tbl_project.created_on) $sqlDuration";
            
        }
        if($stage_name=='dpr_status_pending'){
            $whereCondi .=" AND tbl_project.dpr_status = 1  AND DATEDIFF(NOW(), tbl_project.committee_approval_date) $sqlDuration";
        }
        if($stage_name=='technical_sanction_pending'){
            $whereCondi .=" AND tbl_project.technical_sanction = 2  AND DATEDIFF(NOW(), tbl_project.pro_completion_date) $sqlDuration";
        }
        if($stage_name=='administrative_sanction_pending'){
            $whereCondi .=" AND tbl_project.administrative_sanction = 2  AND DATEDIFF(NOW(), tbl_project.pro_completion_date) $sqlDuration";
        }
        if($stage_name=='tender_successful_pending'){
            $whereCondi .=" AND tbl_project.tender_successful = 0  AND DATEDIFF(NOW(), tbl_project.committee_approval_date) $sqlDuration";
           
        }
        if($stage_name=='technical_evaluation_pending'){
            $whereCondi .=" AND tbl_project.technical_evaluation = 0  AND DATEDIFF(NOW(), tbl_project.tender_closing_date) $sqlDuration";
        }
        if($stage_name=='financial_evaluation_pending'){
            $whereCondi .=" AND tbl_project.financial_evaluation = 0  AND DATEDIFF(NOW(), tbl_project.technical_evaluation_date) $sqlDuration";
        }
        if($stage_name=='financial_sanction_pending'){
            $whereCondi .=" AND tbl_project.financial_sanction = 0  AND DATEDIFF(NOW(), tbl_project.financial_evaluation_date) $sqlDuration";
        }
        if($stage_name=='loi_issued_pending'){
            $whereCondi .=" AND tbl_project.loi_issued = 0  AND DATEDIFF(NOW(), tbl_project.financial_sanction_date) $sqlDuration";
        }
        if($stage_name=='agreement_signed_pending'){
            $whereCondi .=" AND tbl_project.agreement_signed = 0  AND DATEDIFF(NOW(), tbl_project.loi_date) $sqlDuration";
        }
        if($stage_name=='work_order_issued_pending'){
            $whereCondi .=" AND tbl_project.work_order_issued = 0  AND DATEDIFF(NOW(), tbl_project.agreement_date) $sqlDuration";
        }
        
        $sql = "SELECT tbl_project.* ,tbl_project.project_id as newProjectIDforall,
				CASE 	WHEN COUNT(t.project_task_id) > 0 THEN 'Yes'	ELSE 'No' END AS is_projectPlan,
                COUNT(DISTINCT t.project_task_id) AS total_tasks,
                COUNT(DISTINCT a.project_task_activity_id) AS total_activities,

						r.is_critical_yes_remark       AS is_critical_yes_remark,
						r.is_critical_no_remark        AS is_critical_no_remark,
						r.committee_completed_remark   AS committee_completed_remark,
						r.committee_pending_remark     AS committee_pending_remark,
						r.committee_not_required_remark AS committee_not_required_remark,
						r.mantri_completed_remark      AS mantri_completed_remark,
						r.mantri_pending_remark        AS mantri_pending_remark,
						r.mantri_not_required_remark   AS mantri_not_required_remark,
						r.sfc_completed_remark         AS sfc_completed_remark,
						r.sfc_pending_remark           AS sfc_pending_remark,
						r.sfc_not_required_remark      AS sfc_not_required_remark,
						r.dpr_under_preparation_remark AS dpr_under_preparation_remark,
						r.dpr_prepared_remark          AS dpr_prepared_remark,
						r.dpr_tender_with_dpr_remark   AS dpr_tender_with_dpr_remark,
						r.dpr_not_required_remark      AS dpr_not_required_remark,
						r.technical_sanction_completed_remark AS technical_sanction_completed_remark,
						r.technical_sanction_pending_remark   AS technical_sanction_pending_remark,
						r.technical_sanction_not_required_remark AS technical_sanction_not_required_remark,
						r.administrative_sanction_completed_remark AS administrative_sanction_completed_remark,
						r.administrative_sanction_pending_remark   AS administrative_sanction_pending_remark,
						r.administrative_sanction_not_required_remark AS administrative_sanction_not_required_remark,
						r.vender_onboard_yes_remark    AS vender_onboard_yes_remark,
						r.vender_onboard_no_remark     AS vender_onboard_no_remark,
						r.loi_issued_yes_remark        AS loi_issued_yes_remark,
						r.loi_issued_no_remark         AS loi_issued_no_remark,
						r.agreement_signed_yes_remark  AS agreement_signed_yes_remark,
						r.agreement_signed_no_remark   AS agreement_signed_no_remark,
						r.work_order_issued_yes_remark AS work_order_issued_yes_remark,
						r.work_order_issued_no_remark  AS work_order_issued_no_remark,
						r.implementation_start_yes_remark AS implementation_start_yes_remark,
						r.implementation_start_no_remark  AS implementation_start_no_remark
				FROM tbl_project
				LEFT JOIN tbl_project_task t 
				ON t.project_id = tbl_project.project_id AND t.task_delete_status = 'no'

				LEFT JOIN tbl_project_task_activity a 
				ON a.project_id = tbl_project.project_id AND a.activity_delete_status = 'no'

				LEFT JOIN tbl_project_input_wise_remark r  ON r.project_id = tbl_project.project_id
				WHERE 1 $whereCondi
				GROUP BY tbl_project.project_id
				ORDER BY tbl_project.project_title ASC";
        
        $stageWiseData = $this->CommonMdl->rawQueryObj($sql);
      
        if(!empty($stageWiseData)){
            foreach ($stageWiseData as $proVal) {
                $proTitleArr[$proVal->project_id] = $proVal->project_title;
                $physicalProgressArr = projectPhysicalProgressNew($proVal->project_id);
                if (!empty($physicalProgressArr)) {
                        $progressArr[$physicalProgressArr[0]['p_id']]['physical_progress'] = number_format($physicalProgressArr[0]['actualProgress'], 2);
                        $progressArr[$physicalProgressArr[0]['p_id']]['financial_progress'] = number_format($physicalProgressArr[0]['requiredPercentage'], 2);
                }
                $proVal->districtNames = '';
                $getDistrictIDS = (!empty($proVal->project_districts_id) && $proVal->project_districts_id != '') ? explode(",", $proVal->project_districts_id) : [];
                if (!empty($getDistrictIDS)) {
                    foreach ($getDistrictIDS as $dkey => $district) {
                        $proVal->districtNames .= ($dkey == 0 ? '' : ', ') . getDistrictName($district);
                    }
                }
                $proVal->mp_data = getLatestManpowerMachineryData($proVal->project_id);
                $proVal->photoInfo = get_last_photo_info($proVal->project_id);
                $tenderPublishedArr = getTenderUpdatedCallByProjectId($proVal->project_id);
                if (!empty($tenderPublishedArr)) {
                    $tenderCallArr[$proVal->project_id] = [
                        'cntcall' => $tenderPublishedArr->cntCall,
                        'callStatus' => $tenderPublishedArr->tender_successful
                    ];
                }
            }
        }
        $res['stage_name']=$stage_name;
        $res['deptProArr'] = $stageWiseData;
        $htmlReporting = $this->load->view('dashboard/popupModal/monitorTableListingForDashboardPopUps', $res, TRUE);
        echo $htmlReporting;

    }

}