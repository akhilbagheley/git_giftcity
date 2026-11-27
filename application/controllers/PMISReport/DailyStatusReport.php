<?php
defined('BASEPATH') or exit('Not direct script access allowed');
class DailyStatusReport extends MY_Controller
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
        $data['title'] = "Daily Status Report(Summary)";
        $data['departmentList'] = $this->PMISModel->getDepartment($user_id);
        $data['agencyList'] = $this->PMISModel->getAgency($user_id);
        $data['districtList'] = $this->PMISModel->getDistrict($user_id);
        $data['projectList'] = $this->PMISModel->getProjects($user_id);

        // print_data($querydata);

        $this->load->view('PMISReport/DailyStatusReport/index', $data);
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
     public function DailyStatusReportAjax() {
         
        $FilterCondition = $this->_getFilters();
       $user_id = $this->session->userdata('cv_user_id');
        $whereCondi = ' AND p.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $user_id . ' AND allowed_status = 1) ';
        $sql = "
        SELECT
            p.*,
            a.agency_name,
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
        FROM tbl_project p
        LEFT JOIN tbl_project_input_wise_remark r  ON r.project_id = p.project_id
        JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
        WHERE p.project_status=1 AND p.is_deleted = 0 $whereCondi $FilterCondition
        ORDER BY a.agency_name DESC";
        $dataList = $this->CommonMdl->rawQueryObj($sql);
        if(!empty($dataList)){
            foreach($dataList as $key=>$porject){
                $dataList[$key]->is_plan_ready= isProjectPlanReady($porject->project_id);

                $dataList[$key]->fundingData = $this->getProjectWisefundingData($porject->project_id);

                $dataList[$key]->tenderUpdatedCallDetails = getTenderUpdatedCallByProjectId($porject->project_id);

                $dataList[$key]->projectRemark = remark_letest($porject->project_id);

                $progressDetails = getProjectProgressDetails($porject->project_id);
                if(!empty($progressDetails)){
                    $dataList[$key]->lastProgressUpdated = $progressDetails->updated_on;
                }else{
                    $dataList[$key]->lastProgressUpdated = '';
                }
                $planVerificationStatus = getProjectPlanApprovalDetails($porject->project_id);

                if(!empty($planVerificationStatus)){
                    $dataList[$key]->is_plan_verified = $planVerificationStatus->project_plan_status;
                    $dataList[$key]->plan_verified_date = $planVerificationStatus->verified_on;
                }else{
                    $dataList[$key]->is_plan_verified = '';
                    $dataList[$key]->plan_verified_date = '';
                }
                $taskAndActivityCount = getProjectTaskAndActivityCount($porject->project_id);
                $dataList[$key]->totalTask =$taskAndActivityCount['totalTask'];
                $dataList[$key]->totalActivity =$taskAndActivityCount['totalActivity'];
            }
        }      
        
        $data['dataList']= $dataList;
        $html=$this->load->view('PMISReport/DailyStatusReport/DailyStatusReportAjax', $data,true);
        echo $html;
    }


       public function getProjectWisefundingData($project_id){

        $whereCondi = " AND tbl_project.project_id = $project_id";
        $sqlFunding = "SELECT COUNT(tbl_project_donar_agency_mapping.donar_agency_mapping_id) as cnt,SUM(tbl_project_donar_agency_mapping.fund_sanctioned_amount) as amt,tbl_project_donar_agency_mapping.agency_id, tbl_agency.agency_role_id, tbl_agency.agency_name
        FROM `tbl_project_donar_agency_mapping`
        LEFT JOIN tbl_project ON tbl_project.project_id = tbl_project_donar_agency_mapping.project_id
        LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_project_donar_agency_mapping.agency_id
        WHERE tbl_project.project_status=1 AND tbl_project.is_deleted = 0 AND tbl_project_donar_agency_mapping.agency_id > 0 $whereCondi GROUP BY tbl_project_donar_agency_mapping.agency_id";
        $fundingDataArr = $this->CommonMdl->rawQueryObj($sqlFunding);
        $fundingAgencyArr = [];
        $fundingAgencyArr['department'] = array();
        $fundingAgencyArr['donor_agency'] = array();
        if (!empty($fundingDataArr)) {
            foreach ($fundingDataArr as $fundData) {
                if ($fundData->agency_role_id == 4) {
                    array_push($fundingAgencyArr['department'],['dept_amount'=>$fundData->amt,'agency_name'=>$fundData->agency_name,'agency_id'=>$fundData->agency_id]);
                } else {
                    $arr['agency_name'] = $fundData->agency_name;
                    $arr['agency_amount'] = (float)$fundData->amt;
                    $arr['agency_id'] = $fundData->agency_id;
                    array_push($fundingAgencyArr['donor_agency'], $arr);
                }
            }
        }
        return $fundingAgencyArr;
        exit;
    }




}
