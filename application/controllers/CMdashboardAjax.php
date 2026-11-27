<?php

use Mpdf\Tag\Em;

defined('BASEPATH') or exit('Not direct script access allowed');

class CMdashboardAjax extends MY_Controller
{

    public function __construct()
    {
        parent::__Construct();
        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }
        $this->load->model('CustomMdl');
        isUserLoggedIn();
        $this->SimhastFundagencyId = 223;
    }



    public function basicDetailsData()
    {
        $data = array();
        $progressArr = array();
        $tenderCallArr = array();
        $department_id = $this->input->post('department_id') ?? [];
        $project_id = $this->input->post('project_id');
        $is_critical = $this->input->post('is_critical');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $whichpopup = $this->input->post('whichpopup');
        $project_category_id = $this->input->post('project_category');
        $projectCategoryName = $this->input->post('projectCategoryName');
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

        $sql = "SELECT project_department_id,SUM(mantri_sanctioned_amount) AS total_amount FROM tbl_project WHERE project_status=1 AND is_deleted = 0  GROUP BY project_department_id";
        $deptAmtArr = $this->CommonMdl->rawQueryObj($sql);

        $deptAmounts = [];
        if (!empty($deptAmtArr)) {
            foreach ($deptAmtArr as $row) {
                $deptAmounts[$row->project_department_id] = $row->total_amount;
            }
        }

        $userId = $this->session->userdata('cv_user_id');
        $whereCondi = "";
        $whereCondi .= ' AND tbl_project.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . '  AND allowed_status = 1) ';

        if (!empty($department_id)) {
            // Ensure it's an array
            $deptArray = is_array($department_id) ? $department_id : [$department_id];
            // Remove empty values or placeholders like "Select Department"
            $filteredIds = array_filter($deptArray, function($val) {
                return !empty($val) && $val !== "Select Department";
            });

            if (!empty($filteredIds)) {
                $departmentIds = implode(',', $filteredIds);
                $whereCondi .= " AND (tbl_project.project_department_id IN($departmentIds) OR tbl_project.executing_agency_id IN($departmentIds))";
            }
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
       
        if ($switchValue === '223') {
            $whereCondi .= " AND FIND_IN_SET('223', tbl_project.budget_type) > 0 ";
        } elseif ($switchValue === '0') {
            $whereCondi .= " AND (tbl_project.budget_type IS NULL 
                                OR tbl_project.budget_type = '' 
                                OR FIND_IN_SET('223', tbl_project.budget_type) = 0)";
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

        if ($budget_type != '') {
            $whereCondi .= " AND FIND_IN_SET(".$budget_type.", tbl_project.budget_type) ";
        }
        if ($sfc_efc_psc_type != '') {
            $whereCondi .= " AND tbl_project.sfc_efc_psc_type = '$sfc_efc_psc_type'";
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
        if ($project_id != '') {
            $whereCondi .= " AND tbl_project.project_id  = $project_id";
        }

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



        if ($whichpopup == 'total_proposed_projects') {
            $whereCondi .= " AND tbl_project.project_approval_status=2";
        }
        if ($whichpopup == 'implementation_started') {
            $whereCondi .= " AND tbl_project.implementation_start=1";
        }
        if ($whichpopup == 'implementation_not_started') {
            $whereCondi .= " AND (tbl_project.implementation_start = 0 
                OR tbl_project.implementation_start = '' 
                OR tbl_project.implementation_start IS NULL)";
        }
        if ($whichpopup == 'total_sanctioned_project') {
            $whereCondi .= " AND tbl_project.project_approval_status=1";
        }

        if ($whichpopup == 'technical_sanction_completed') {
            $whereCondi .= " AND tbl_project.technical_sanction = 1 ";
        }

         if ($whichpopup == 'administrative_sanction_completed') {
            $whereCondi .= " AND tbl_project.administrative_sanction = 1";
        }

        if ($whichpopup == 'dpr_completed') {
            $whereCondi .= " AND tbl_project.dpr_status=2";
        }

        if ($whichpopup == 'dpr_pending') {
            $whereCondi .= " AND tbl_project.dpr_status= 1";
        }
        if ($whichpopup == 'tender_without_dpr') {
            $whereCondi .= " AND  tbl_project.dpr_status=3";
        }
        
        if ($whichpopup == 'dpr_not_required') {
            $whereCondi .= " AND  tbl_project.dpr_status=4";
        }

        if ($whichpopup == 'dpr_not_updated') {
            $whereCondi .= " AND  (tbl_project.dpr_status='' OR tbl_project.dpr_status IS NULL)";
        }

        if ($whichpopup == 'simhasth_fund_project') {
            $whereCondi .= " AND  tbl_project.budget_type !='' AND FIND_IN_SET('223', tbl_project.budget_type) ";
        }

        if ($whichpopup == 'departments_fund_project') {
            $whereCondi .= " AND  tbl_project.budget_type !='' AND NOT FIND_IN_SET('223', tbl_project.budget_type) ";
        }

        if ($whichpopup == 'critical_projects') {
            $whereCondi .= "  AND tbl_project.is_critical_project=1";
        }

        if ($whichpopup == 'fund_agency_not_updated_project') {
            $whereCondi .= " AND (  tbl_project.budget_type ='' OR tbl_project.budget_type IS NULL )";
        }

        if ($whichpopup=='cm__announcement_projects'){
            $whereCondi .= "  AND tbl_project.cm_ghoshna=1";
        }
        if ($whichpopup=='national_priority_projects'){
            $whereCondi .= "  AND tbl_project.national_priority=1";
        }

        if($whichpopup=='total_tender_successful_in_progress'){
            $whereCondi .= " AND (tbl_project.tender_successful=2 || tbl_project.tender_successful=0 )  AND tbl_project.tender_published = 1";  
        }
        if($whichpopup=='total_tender_successful_yes'){
            $whereCondi .= " AND  tbl_project.tender_successful = 1";  
        }
        if($whichpopup=='work_order_issued_yes'){
            $whereCondi .= " AND  tbl_project.work_order_issued = 1";  
        }

        if ($whichpopup == 'total_departments' || $whichpopup == 'total_executing_departments' || $whichpopup == 'implementation_started' || $whichpopup == 'implementation_not_started' || $whichpopup == 'dpr_completed'  || $whichpopup == 'technical_sanction_completed'|| $whichpopup == 'administrative_sanction_completed'|| $whichpopup == 'total_tender_successful_in_progress' || $whichpopup == 'total_tender_successful_yes' || $whichpopup == 'work_order_issued_yes') {

            $sql = "SELECT tbl_project.*,tbl_project.pro_start_date,tbl_project.pro_completion_date,tbl_agency.agency_id,tbl_agency.agency_name,count(tbl_project.project_id) as totalProjectCnt, SUM(CASE WHEN tbl_project.is_critical_project = 1 THEN 1 ELSE 0 END) AS totalCritialCnt,
            SUM(
                CASE 
                    WHEN tbl_project.mantri_sanctioned_amount > 0 THEN tbl_project.mantri_sanctioned_amount
                    WHEN tbl_project.cs_sanctioned_amount > 0 THEN tbl_project.cs_sanctioned_amount
                    ELSE tbl_project.proposed_tentative_cost
                END
                ) AS totalAmt,
            tbl_project.project_title,tbl_agency.agency_role_id,tbl_project.project_department_id 
            FROM `tbl_agency` 
            LEFT JOIN tbl_project ON tbl_project.project_department_id = tbl_agency.agency_id 
            WHERE tbl_agency.agency_status=1 AND tbl_project.project_status=1 AND tbl_project.is_deleted = 0  
            $whereCondi GROUP BY tbl_agency.agency_id";

        } elseif ($whichpopup == 'total_agencies') { 

            $sql = "SELECT tbl_project.*,tbl_project.pro_start_date,tbl_project.pro_completion_date,tbl_agency.agency_id,tbl_agency.agency_name,
            dept.agency_name as department_name,
            count(tbl_project.project_id) as totalProjectCnt, 
            SUM(CASE WHEN tbl_project.is_critical_project = 1 THEN 1 ELSE 0 END) AS totalCritialCnt,
            SUM(CASE WHEN tbl_project.implementation_start = 1 THEN 1 ELSE 0 END) AS totalImplementation,
            SUM(CASE WHEN tbl_project.tender_published = 0  THEN 1 ELSE 0 END) AS totalTenderpublished,
            SUM(
                CASE 
                    WHEN tbl_project.mantri_sanctioned_amount > 0 THEN tbl_project.mantri_sanctioned_amount
                    WHEN tbl_project.cs_sanctioned_amount > 0 THEN tbl_project.cs_sanctioned_amount
                    ELSE tbl_project.proposed_tentative_cost
                END
                ) AS totalAmt,
            tbl_project.project_title,tbl_agency.agency_role_id,tbl_project.executing_agency_id 
            FROM `tbl_agency` 
            LEFT JOIN tbl_project ON tbl_project.executing_agency_id = tbl_agency.agency_id 
           LEFT JOIN tbl_agency as dept ON tbl_project.project_department_id = dept.agency_id
            
            WHERE   tbl_agency.agency_status=1 AND tbl_project.project_status=1 AND tbl_project.is_deleted = 0  $whereCondi GROUP BY tbl_agency.agency_id";

            
        } else {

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
        }

         $fundAmount = $this->loadDemandProcessUCData();
         $data['allFundAmount'] = $fundAmount;
        
        $data['deptProArr'] = $this->CommonMdl->rawQueryObj($sql);
        if(!empty($data["deptProArr"])){
            foreach ($data["deptProArr"] as $proVal) {
                $proTitleArr[$proVal->project_id] = $proVal->project_title;
               // $physicalProgressArr = $this->projectPhysicalProgress($proVal->project_id);
                $getKMLOfProject = $this->CommonMdl->getResult('tbl_project_location_mapping','*', array('project_id' =>$proVal->project_id));
                $proVal->kmlProjectCount =  (!empty($getKMLOfProject) && count($getKMLOfProject) > 0)?count($getKMLOfProject):'No';
               
                $progressArr[$proVal->project_id]['physical_progress'] =($proVal->physical_progress!='' && $proVal->physical_progress > 0)? number_format($proVal->physical_progress, 2):0;

				$progressArr[$proVal->project_id]['requiredPhysicalPercentage'] = ($proVal->requiredPhysicalPercentage!='' && $proVal->requiredPhysicalPercentage > 0)?number_format($proVal->requiredPhysicalPercentage, 2):0;

				$progressArr[$proVal->project_id]['actual_end_date'] = !empty($proVal->calculated_actual_end_date)?date('Y-m-d', strtotime($proVal->calculated_actual_end_date))  : '';

				$progressArr[$proVal->project_id]['Planned_end_date'] =  !empty($proVal->calculated_expectedEndDateValue)? date('Y-m-d', strtotime($proVal->calculated_expectedEndDateValue)) :  $progressArr[$proVal->project_id]['actual_end_date'];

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
            $data['progressArr'] = $progressArr;
            $data['tenderCallArr'] = $tenderCallArr;
        }
        $data['whichpopup'] = $whichpopup;
        $data['categoryId'] = $project_category_id;
        $data['deptAmtkeyValArr'] = $deptAmounts;
        // print_data($whichpopup);


        if ($whichpopup == 'total_projects' || $whichpopup == 'total_projects_amout' ||$whichpopup == 'simhasth_fund_project' || $whichpopup == 'departments_fund_project'|| $whichpopup == 'fund_agency_not_updated_project' || $whichpopup == 'cm__announcement_projects' || $whichpopup == 'national_priority_projects' || $whichpopup=='critical_projects' || $whichpopup =='dpr_not_required' || $whichpopup=='dpr_not_required'|| $whichpopup=='tender_without_dpr' || $whichpopup=='dpr_pending' || $whichpopup=='dpr_not_updated') {
            $htmlReporting = $this->load->view('cm_dashboard/popupModal/monitorTableListingForDashboardPopUps', $data, TRUE);
        }else{
            $htmlReporting = $this->load->view('cm_dashboard/popupModal/basic_details_tbl', $data, TRUE);
        }
        
        echo $htmlReporting;
    }

 public function techAdministrativeApproval()
    {
        $data = array();
        $progressArr = array();
        $tenderCallArr = array();
        $department_id = $this->input->post('department_id') ?? [];
        $project_id = $this->input->post('project_id');
        $is_critical = $this->input->post('is_critical');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $whichpopup = $this->input->post('whichpopup');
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

        // if($switchValue!='' && $switchValue==223){
        //     $whereCondi .= " AND FIND_IN_SET(223, tbl_project.budget_type) ";
        // }
        // if($switchValue!='' && $switchValue==0){
        //     $whereCondi .= " AND NOT FIND_IN_SET(223, tbl_project.budget_type) ";
        // }
        if ($switchValue === '223') {
            $whereCondi .= " AND FIND_IN_SET('223', tbl_project.budget_type) > 0 ";
        } elseif ($switchValue === '0') {
            $whereCondi .= " AND (tbl_project.budget_type IS NULL 
                                OR tbl_project.budget_type = '' 
                                OR FIND_IN_SET('223', tbl_project.budget_type) = 0)";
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
            $whereCondi .= " AND tbl_project.sfc_efc_psc_type = '$sfc_efc_psc_type'";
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
        if ($project_id != '') {
            $whereCondi .= " AND tbl_project.project_id  = $project_id";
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



        //Technical/Administrative Approval
        //Technical Sanction
        if ($whichpopup == 'technical_sanction_completed') {
            $whereCondi .= " AND technical_sanction = 1 ";
        } else if ($whichpopup == 'technical_sanction_pending') {
            $whereCondi .= " AND technical_sanction = 2 AND dpr_status=2";
        } else if ($whichpopup == 'technical_sanction_not_required') {
            $whereCondi .= " AND technical_sanction = 3";
        } else if ($whichpopup == 'technical_sanction_not_updated') {
            $whereCondi .= " AND (technical_sanction = '' OR technical_sanction IS NULL)";
        }else if ($whichpopup =='technical_sanction_pending_dpr'){
            $whereCondi .= " AND technical_sanction = 2 AND (dpr_status =1 OR dpr_status IS NULL OR dpr_status ='') ";

        }


        //end Technical Sanction

        //Administrative Sanction
        if ($whichpopup == 'administrative_sanction_completed') {
            $whereCondi .= " AND administrative_sanction = 1";
        } else if ($whichpopup == 'administrative_sanction_pending') {
            $whereCondi .= " AND administrative_sanction = 2 AND administrative_sanction IS NOT NULL";
            // $tenderPubData->administrative_sanction == 2 && $tenderPubData->administrative_sanction != NULL
        } else if ($whichpopup == 'administrative_sanction_no_required') {
            $whereCondi .= " AND administrative_sanction = 3";
        } else if ($whichpopup == 'administrative_sanction_not_updated') {
            $whereCondi .= " AND (administrative_sanction = '' OR administrative_sanction IS NULL )";
        }
        //end Administrative Sanction
        //end Technical/Administrative Approval dpr_status


        $sql = "SELECT tbl_agency.agency_id,tbl_agency.agency_name,tbl_agency.agency_role_id,
        tbl_project.* ,tbl_project.project_id as newProjectIDforall,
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
        
        FROM `tbl_agency`
        LEFT JOIN tbl_project ON tbl_project.project_department_id = tbl_agency.agency_id 
        LEFT JOIN tbl_project_task t ON t.project_id = tbl_project.project_id AND t.task_delete_status = 'no'
		LEFT JOIN tbl_project_task_activity a ON a.project_id = tbl_project.project_id AND a.activity_delete_status = 'no'
		LEFT JOIN tbl_project_input_wise_remark r  ON r.project_id = tbl_project.project_id
        WHERE tbl_agency.agency_status=1 AND tbl_project.project_status=1 AND tbl_project.is_deleted = 0  $whereCondi GROUP BY tbl_project.project_id ORDER BY tbl_project.project_title ASC";
        $ArrResult = $this->CommonMdl->rawQueryObj($sql);
        if(!empty($ArrResult)){
            foreach ($ArrResult as $proVal) {
                $proTitleArr[$proVal->project_id] = $proVal->project_title;
              //  $physicalProgressArr = $this->projectPhysicalProgress($proVal->project_id);

                $getKMLOfProject = $this->CommonMdl->getResult('tbl_project_location_mapping','*', array('project_id' =>$proVal->project_id));
			
                $proVal->kmlProjectCount =  (!empty($getKMLOfProject) && count($getKMLOfProject) > 0)?count($getKMLOfProject):'No';
                 $progressArr[$proVal->project_id]['physical_progress'] =($proVal->physical_progress!='' && $proVal->physical_progress > 0)? number_format($proVal->physical_progress, 2):0;

				$progressArr[$proVal->project_id]['requiredPhysicalPercentage'] = ($proVal->requiredPhysicalPercentage!='' && $proVal->requiredPhysicalPercentage > 0)?number_format($proVal->requiredPhysicalPercentage, 2):0;

				$progressArr[$proVal->project_id]['actual_end_date'] = !empty($proVal->calculated_actual_end_date)?date('Y-m-d', strtotime($proVal->calculated_actual_end_date))  : '';

				$progressArr[$proVal->project_id]['Planned_end_date'] =  !empty($proVal->calculated_expectedEndDateValue)? date('Y-m-d', strtotime($proVal->calculated_expectedEndDateValue)) :  $progressArr[$proVal->project_id]['actual_end_date'];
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
            $data['progressArr'] = $progressArr;
            $data['tenderCallArr'] = $tenderCallArr;
        }
        
        $data = [];
        $data['technicalAdministrativeApprovalArr'] = $ArrResult;
        $data['whichpopup'] = $whichpopup;
        $budgetMapping = [];


        $departentListArr = $this->CommonMdl->getResult('tbl_agency', '*', array('agency_status' => 1));
        if (!empty($departentListArr)) {
            foreach ($departentListArr as $deptData) {
                $budgetMapping[$deptData->agency_id] = $deptData->agency_name;
            }
        }
        $data['budgetMapping'] = $budgetMapping;
        
        if ($whichpopup == 'technical_sanction_completed' || $whichpopup == 'technical_sanction_pending' ||$whichpopup == 'technical_sanction_pending_dpr' || $whichpopup == 'technical_sanction_not_required'|| $whichpopup == 'technical_sanction_not_updated' || $whichpopup == 'administrative_sanction_completed' || $whichpopup == 'administrative_sanction_pending' || $whichpopup=='administrative_sanction_no_required' || $whichpopup=='administrative_sanction_not_updated') {
            $data['deptProArr']=$ArrResult;
            $htmlReporting = $this->load->view('cm_dashboard/popupModal/monitorTableListingForDashboardPopUps', $data, TRUE);
        }else{
            $htmlReporting = $this->load->view('cm_dashboard/popupModal/technical_administrative_tbl', $data, TRUE);
        }
        // print_data($htmlReporting);
        echo $htmlReporting;
        // exit;
    }


    public function tenderDetails(){
        $data = array();
        
        $progressArr = array();
        $tenderCallArr = array();
        $department_id = $this->input->post('department_id') ?? [];
        $project_id = $this->input->post('project_id');
        $is_critical = $this->input->post('is_critical');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $whichpopup = $this->input->post('whichpopup');
        $project_category_id = $this->input->post('project_category');
        $national_priority = $this->input->post('national_priority');
        $infrastructure_type = $this->input->post('infrastructure_type');
        $monitoring_time = $this->input->post('monitoring_time');
        $project_priority = $this->input->post('project_priority');
        $project_districts_id = $this->input->post('project_districts_id');
        $switchValue = $this->input->post('switchValue');
        $projectCategoryName = $this->input->post('projectCategoryName');
        $tenderType = $this->input->post('tenderType');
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

        $sql = "SELECT project_department_id,SUM(mantri_sanctioned_amount) AS total_amount FROM tbl_project WHERE project_status=1 AND is_deleted = 0  GROUP BY project_department_id";
        $deptAmtArr = $this->CommonMdl->rawQueryObj($sql);

        $deptAmounts = [];
        if (!empty($deptAmtArr)) {
            foreach ($deptAmtArr as $row) {
                $deptAmounts[$row->project_department_id] = $row->total_amount;
            }
        }

        $userId = $this->session->userdata('cv_user_id');
        $whereCondi = "";
        $whereCondi .= ' AND p.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . '  AND allowed_status = 1 ) ';

        if (!empty($department_id)) {
            $departmentIds = implode(',', $department_id);
            $departmentIds = str_replace("Select Department,", "", $departmentIds);
            
            if ($departmentIds != '') {
                $whereCondi .= " AND (p.project_department_id IN($departmentIds) OR p.executing_agency_id IN($departmentIds))";
            }
        }

        // if($switchValue!='' && $switchValue==223){
        //     $whereCondi .= " AND FIND_IN_SET(223, p.budget_type) ";
        // }
        // if($switchValue!='' && $switchValue==0){
        //     $whereCondi .= " AND NOT FIND_IN_SET(223, p.budget_type) ";
        // }
        if ($switchValue === '223') {
            $whereCondi .= " AND FIND_IN_SET('223', p.budget_type) > 0 ";
        } elseif ($switchValue === '0') {
            $whereCondi .= " AND (p.budget_type IS NULL 
                                OR p.budget_type = '' 
                                OR FIND_IN_SET('223', p.budget_type) = 0)";
        }

        if ($is_critical != '') {
            $whereCondi .= " AND p.is_critical_project='$is_critical'";
        }

        if ($committee_approval != '') {
                $whereCondi .= " AND p.committee_approval='$committee_approval'";
        }
        if ($mantri_approval != '') {
                $whereCondi .= " AND p.mantri_approval='$mantri_approval'";
        }


        if ($start_date != '' && $end_date != '') {
            $whereCondi .= " AND p.project_start_date >= '$start_date' AND p.project_completion_date <= '$end_date'";
        } elseif ($start_date != '') {
            $whereCondi .= " AND p.project_start_date >= '$start_date' AND p.project_start_date != '0000-00-00'";
        } elseif ($end_date != '') {
            $whereCondi .= " AND p.project_completion_date <= '$end_date' AND p.project_completion_date != '0000-00-00'";
        }
        if ($project_category_id != '' && $project_category_id != 'Select Categories') {
            $whereCondi .= " AND p.project_category_id='$project_category_id'";
        }
        if (!empty($project_districts_id)) {
            $whereCondi .= " AND (";
            $districtConds = [];
            foreach ($project_districts_id as $districtId) {
                $districtConds[] = "FIND_IN_SET(" . (int)$districtId . ", p.project_districts_id)";
            }
            $whereCondi .= implode(" OR ", $districtConds) . ")";
        }
        if ($national_priority != '' && $national_priority != '--Select--' ) {
            $whereCondi .= " AND p.national_priority=$national_priority";
        }
        if ($infrastructure_type != '' && $infrastructure_type != '--Select--' ) {
            $whereCondi .= " AND p.infrastructure_type=$infrastructure_type";
        }
        if ($monitoring_time != '' && $monitoring_time != '--Select--' ) {
            $whereCondi .= " AND p.monitoring_time=$monitoring_time";
        }
        if ($project_priority != '' && $project_priority != '--Select--' ) {
            $whereCondi .= " AND p.project_priority=$project_priority";
        }


        if ($budget_type != '') {
            $whereCondi .= " AND FIND_IN_SET(".$budget_type.", p.budget_type) ";
        }
        if ($sfc_efc_psc_type != '') {
            $whereCondi .= " AND p.sfc_efc_psc_type = $sfc_efc_psc_type";
        }
        if ($sfc_efc_psc_approvals != '') {
            $whereCondi .= " AND p.sfc_efc_psc_approvals = $sfc_efc_psc_approvals";
        }
        if ($dpr_status != '') {
            $whereCondi .= " AND p.dpr_status = $dpr_status";
        }
        if ($technical_sanction != '') {
            $whereCondi .= " AND p.technical_sanction = $technical_sanction";
        }
        if ($administrative_sanction != '') {
            $whereCondi .= " AND p.administrative_sanction = $administrative_sanction";
        }
        if ($tender_published != '') {
            $whereCondi .= " AND p.tender_published = $tender_published";
        }
        if ($technical_evaluation != '') {
            $whereCondi .= " AND p.technical_evaluation = $technical_evaluation";
        }
        if ($financial_evaluation != '') {
            $whereCondi .= " AND p.financial_evaluation = $financial_evaluation";
        }
        if ($financial_sanction != '') {
            $whereCondi .= " AND p.financial_sanction = $financial_sanction";
        }
        if ($loi_issued != '') {
            $whereCondi .= " AND p.loi_issued = $loi_issued";
        }
        if ($agreement_signed != '') {
            $whereCondi .= " AND p.agreement_signed = $agreement_signed";
        }
        if ($work_order_issued != '') {
            $whereCondi .= " AND p.work_order_issued = $work_order_issued";
        }
        if ($work_order_issued != '') {
            $whereCondi .= " AND p.work_order_issued = $work_order_issued";
        }
        if ($project_id != '') {
            $whereCondi .= " AND p.project_id  = $project_id";
        }
        // if ($cost_range != '') {
        //     $whereCondi .= " AND p.proposed_tentative_cost $cost_range";
        // }
        if (!empty($cost_range) && is_array($cost_range)) {
            $costconditions = [];
            foreach ($cost_range as $range) {
                $range = trim($range);
                if ($range !== '') {
                    $costconditions[] = "p.mantri_sanctioned_amount $range";
                }
            }
            if (!empty($costconditions)) {
                $whereCondi .= " AND (" . implode(' OR ', $costconditions) . ")";
            }
        }
       
        $recordArray = array();

        $tenderPublishedArr = $this->CommonMdl->rawQueryObj("SELECT p.*,p.project_id as newProjectIDforall, CASE WHEN COUNT(t.project_task_id) > 0 THEN 'Yes'	ELSE 'No' END AS is_projectPlan,
                COUNT(DISTINCT t.project_task_id) AS total_tasks,
                COUNT(DISTINCT tpa.project_task_activity_id) AS total_activities,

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
						r.implementation_start_no_remark  AS implementation_start_no_remark,
        
                     a.agency_name AS department_name, c.cntCall, ta.*,ta.status as tenderStatus FROM tbl_project p 
                LEFT JOIN tbl_project_task t ON t.project_id = p.project_id AND t.task_delete_status = 'no'
				LEFT JOIN tbl_project_task_activity tpa ON tpa.project_id = p.project_id AND tpa.activity_delete_status = 'no'
				LEFT JOIN tbl_project_input_wise_remark r  ON r.project_id = p.project_id LEFT JOIN (SELECT project_id, MAX(id) AS latest_id, COUNT(id) AS cntCall FROM tbl_project_add_new_call WHERE status = 0 GROUP BY project_id) c ON p.project_id = c.project_id LEFT JOIN tbl_project_add_new_call ta ON ta.id = c.latest_id LEFT JOIN tbl_agency a ON a.agency_id = p.project_department_id WHERE p.project_status=1 AND p.is_deleted = 0 $whereCondi  GROUP BY p.project_id ORDER BY p.project_title asc");
               
        if(!empty($tenderPublishedArr)){
            foreach($tenderPublishedArr as $key=>$tenderDetailArr){

                if($tenderType=='tender_status_total_tenders'){
                        if ($tenderDetailArr->tender_published == 1) { //yes
                            array_push($recordArray,$tenderDetailArr);
                        } 
                }

                if($tenderType=='tender_status_tender_pending'){
                        if ($tenderDetailArr->tender_published == 0 || $tenderDetailArr->tender_published == '' || $tenderDetailArr->tender_published == NULL) { //yes
                            array_push($recordArray,$tenderDetailArr);
                        } 
                }

                if($tenderType=='total_tender_successful_yes'){
                        
                        if ($tenderDetailArr->tender_successful == 1) { //yes
                            array_push($recordArray,$tenderDetailArr);
                        } 
                }
                
                if($tenderType=='total_tender_successful_in_progress'){
                        
                        if (($tenderDetailArr->tender_successful == 2 || $tenderDetailArr->tender_successful == 0) && $tenderDetailArr->tender_published == 1) { 
                            array_push($recordArray,$tenderDetailArr);
                        }
                }
                
                if($tenderType=='tender_status_tender_firstCall'){
                        
                        if ($tenderDetailArr->cntCall ==1 && $tenderDetailArr->tender_successful == 2) { 
                            array_push($recordArray,$tenderDetailArr);
                        }
                }
                if($tenderType=='tender_status_tender_secondCall'){
                        
                        if ($tenderDetailArr->cntCall ==2 && $tenderDetailArr->tender_successful == 2) { 
                            array_push($recordArray,$tenderDetailArr);
                        }
                }
                if($tenderType=='tender_status_tender_ThirdCall'){
                        
                        if ($tenderDetailArr->cntCall ==3 && $tenderDetailArr->tender_successful == 2) { 
                            array_push($recordArray,$tenderDetailArr);
                        }
                }
                if($tenderType=='tender_status_tender_failed'){
                
                    if ($tenderDetailArr->cntCall > 0 && $tenderDetailArr->tender_successful == 0) { 
                            array_push($recordArray,$tenderDetailArr);
                        }
                }

                if($tenderType=='technical_evaluation_completed'){
                
                    if ($tenderDetailArr->technical_evaluation == 1 && $tenderDetailArr->cntCall > 0 ) { 
                            array_push($recordArray,$tenderDetailArr);
                        }
                }
                if($tenderType=='technical_evaluation_pending'){
                
                    if ($tenderDetailArr->technical_evaluation == 0 &&  $tenderDetailArr->technical_evaluation !=NULL  && $tenderDetailArr->cntCall > 0) { 
                            array_push($recordArray,$tenderDetailArr);
                        }
                }
                if($tenderType=='technical_evaluation_not_updated'){
                
                    if (($tenderDetailArr->technical_evaluation ==NULL || $tenderDetailArr->technical_evaluation ==null)  && $tenderDetailArr->cntCall > 0 ) { 
                            array_push($recordArray,$tenderDetailArr);
                        }
                }
                
                if($tenderType ==  'financial_evaluation_completed'){
                    if($tenderDetailArr->financial_evaluation == 1  && $tenderDetailArr->cntCall > 0){
                        array_push($recordArray,$tenderDetailArr);
                    }
                } 
                if($tenderType ==  'financial_evaluation_pending'){
                    if($tenderDetailArr->technical_evaluation == 1 &&  $tenderDetailArr->financial_evaluation == 0  &&  $tenderDetailArr->financial_evaluation !=NULL   && $tenderDetailArr->cntCall > 0){
                        array_push($recordArray,$tenderDetailArr);
                    }
                }
                if($tenderType ==  'financial_evaluation_pending_te_pendnig'){
                    if($tenderDetailArr->technical_evaluation == 0 &&  $tenderDetailArr->technical_evaluation !=NULL && $tenderDetailArr->financial_evaluation == 0  &&  $tenderDetailArr->financial_evaluation !=NULL   && $tenderDetailArr->cntCall > 0){
                        array_push($recordArray,$tenderDetailArr);
                    }
                } 
                if($tenderType ==  'financial_evaluation_not_updated'){
                    if(($tenderDetailArr->financial_evaluation == '' || $tenderDetailArr->financial_evaluation ==null)  && $tenderDetailArr->cntCall > 0 ){
                        array_push($recordArray,$tenderDetailArr);
                    }
                }
                if($tenderType ==  'financial_sanction_completed'){
                    if($tenderDetailArr->financial_sanction == 1  && $tenderDetailArr->cntCall > 0){
                        array_push($recordArray,$tenderDetailArr);
                    }
                }
                if($tenderType ==  'financial_sanction_pending'){
                    if($tenderDetailArr->technical_evaluation == 1  && $tenderDetailArr->financial_evaluation==1 && $tenderDetailArr->financial_sanction == 0  &&  $tenderDetailArr->financial_sanction !=NULL  && $tenderDetailArr->cntCall > 0  ){
                        array_push($recordArray,$tenderDetailArr);
                    }
                }
                if($tenderType ==  'financial_sanction_pending_fe_pending'){
                    if($tenderDetailArr->technical_evaluation==1 && $tenderDetailArr->financial_evaluation == 0 && $tenderDetailArr->financial_evaluation !=null  && $tenderDetailArr->financial_sanction == 0  &&  $tenderDetailArr->financial_sanction !=NULL  && $tenderDetailArr->cntCall > 0  ){
                        array_push($recordArray,$tenderDetailArr);
                    }
                } 
                if($tenderType ==  'financial_sanction_pending_Te_pending'){
                    if($tenderDetailArr->technical_evaluation == 0 &&  $tenderDetailArr->technical_evaluation !=NULL && $tenderDetailArr->financial_evaluation == 0 && $tenderDetailArr->financial_evaluation !=null  && $tenderDetailArr->financial_sanction == 0  &&  $tenderDetailArr->financial_sanction !=NULL  && $tenderDetailArr->cntCall > 0  ){
                        array_push($recordArray,$tenderDetailArr);
                    }
                }
                if($tenderType ==  'financial_sanction_not_updated'){
                    if(($tenderDetailArr->financial_sanction == '' || $tenderDetailArr->financial_sanction ==null ) && $tenderDetailArr->cntCall > 0  ){
                        array_push($recordArray,$tenderDetailArr);
                    }
                }
            }
        }
        

        if(!empty($recordArray)){
            foreach ($recordArray as $proVal) {
                $proTitleArr[$proVal->project_id] = $proVal->project_title;
               // $physicalProgressArr = $this->projectPhysicalProgress($proVal->newProjectIDforall);

                $getKMLOfProject = $this->CommonMdl->getResult('tbl_project_location_mapping','*', array('project_id' =>$proVal->project_id));
			
                $proVal->kmlProjectCount =  (!empty($getKMLOfProject) && count($getKMLOfProject) > 0)?count($getKMLOfProject):'No';

                 $progressArr[$proVal->project_id]['physical_progress'] =($proVal->physical_progress!='' && $proVal->physical_progress > 0)? number_format($proVal->physical_progress, 2):0;

				$progressArr[$proVal->project_id]['requiredPhysicalPercentage'] = ($proVal->requiredPhysicalPercentage!='' && $proVal->requiredPhysicalPercentage > 0)?number_format($proVal->requiredPhysicalPercentage, 2):0;

				$progressArr[$proVal->project_id]['actual_end_date'] = !empty($proVal->calculated_actual_end_date)?date('Y-m-d', strtotime($proVal->calculated_actual_end_date))  : '';

				$progressArr[$proVal->project_id]['Planned_end_date'] =  !empty($proVal->calculated_expectedEndDateValue)? date('Y-m-d', strtotime($proVal->calculated_expectedEndDateValue)) :  $progressArr[$proVal->project_id]['actual_end_date'];

               
                $proVal->districtNames = '';
                $getDistrictIDS = (!empty($proVal->project_districts_id) && $proVal->project_districts_id != '') ? explode(",", $proVal->project_districts_id) : [];
                if (!empty($getDistrictIDS)) {
                    foreach ($getDistrictIDS as $dkey => $district) {
                        $proVal->districtNames .= ($dkey == 0 ? '' : ', ') . getDistrictName($district);
                    }
                }
                $proVal->mp_data = getLatestManpowerMachineryData($proVal->newProjectIDforall);
                $proVal->photoInfo = get_last_photo_info($proVal->newProjectIDforall);
                $tenderPublishedArr = getTenderUpdatedCallByProjectId($proVal->newProjectIDforall);
                if (!empty($tenderPublishedArr)) {
                    $tenderCallArr[$proVal->newProjectIDforall] = [
                        'cntcall' => (isset($tenderPublishedArr->cntCall) && $tenderPublishedArr->cntCall!=='')?$tenderPublishedArr->cntCall:'',
                        'callStatus' => (isset($tenderPublishedArr->tender_successful) && $tenderPublishedArr->tender_successful!='')?$tenderPublishedArr->tender_successful:''
                    ];
                }
                
            }
            $data['progressArr'] = $progressArr;
            $data['tenderCallArr'] = $tenderCallArr;
        }
        // print_data($recordArray);
               
        $data['deptProArr'] =$recordArray;
        $data['whichpopup'] = $whichpopup;
        $data['categoryId'] = $project_category_id;
        $data['deptAmtkeyValArr'] = $deptAmounts;

        if ($whichpopup == 'tender_status_tender_pending' || $whichpopup == 'tender_status_total_tenders' ||$whichpopup == 'total_tender_successful_yes' || $whichpopup == 'tender_status_tender_firstCall' || $whichpopup == 'tender_status_tender_secondCall' || $whichpopup == 'tender_status_tender_ThirdCall' || $whichpopup=='tender_status_tender_failed' || $whichpopup=='technical_evaluation_completed'|| $whichpopup=='technical_evaluation_pending'|| $whichpopup=='technical_evaluation_not_updated'|| $whichpopup=='financial_evaluation_completed' || $whichpopup=='financial_evaluation_pending' || $whichpopup=='financial_evaluation_pending_te_pendnig' || $whichpopup=='financial_evaluation_not_updated' || $whichpopup =='financial_sanction_completed' || $whichpopup =='financial_sanction_pending' || $whichpopup =='financial_sanction_pending_fe_pending' || $whichpopup =='financial_sanction_pending_Te_pending' || $whichpopup =='financial_sanction_not_updated' ) {
            $htmlReporting = $this->load->view('cm_dashboard/popupModal/monitorTableListingForDashboardPopUps', $data, TRUE);
        }else{
            $htmlReporting = $this->load->view('cm_dashboard/popupModal/basic_details_tbl', $data, TRUE);
        }
        echo $htmlReporting;
    }


     public function workProcess()
    {
        $data = array();
        $progressArr = array();
        $tenderCallArr = array();
        $department_id = $this->input->post('department_id') ?? [];
        $project_id = $this->input->post('project_id');
        $is_critical = $this->input->post('is_critical');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $whichpopup = $this->input->post('whichpopup');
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

        // if($switchValue!='' && $switchValue==223){
        //     $whereCondi .= " AND FIND_IN_SET(223, tbl_project.budget_type) ";
        // }
        // if($switchValue!='' && $switchValue==0){
        //     $whereCondi .= " AND NOT FIND_IN_SET(223, tbl_project.budget_type) ";
        // }
        if ($switchValue === '223') {
            $whereCondi .= " AND FIND_IN_SET('223', tbl_project.budget_type) > 0 ";
        } elseif ($switchValue === '0') {
            $whereCondi .= " AND (tbl_project.budget_type IS NULL 
                                OR tbl_project.budget_type = '' 
                                OR FIND_IN_SET('223', tbl_project.budget_type) = 0)";
        }

        if ($committee_approval != '') {
                $whereCondi .= " AND tbl_project.committee_approval='$committee_approval'";
        }
        if ($mantri_approval != '') {
                $whereCondi .= " AND tbl_project.mantri_approval='$mantri_approval'";
        }



        if ($is_critical != '') {
            $whereCondi .= " AND tbl_project.is_critical_project='$is_critical'";
        }
        if ($start_date != '' && $end_date != '') {
            $whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_completion_date <= '$end_date'";
        } elseif ($start_date != '') {
            $whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_start_date != '0000-00-00'";
        } elseif ($end_date != '') {
            $whereCondi .= " AND tbl_project.project_completion_date <= '$end_date' AND tbl_project.project_completion_date != '0000-00-00'";
        }
        if ($project_category_id != '' && $project_category_id != 'Select Categories') {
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

        if ($budget_type != '') {
            $whereCondi .= " AND FIND_IN_SET(".$budget_type.", tbl_project.budget_type) ";
        }
        if ($sfc_efc_psc_type != '') {
            $whereCondi .= " AND tbl_project.sfc_efc_psc_type = '$sfc_efc_psc_type'";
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

        if ($project_id != '') {
            $whereCondi .= " AND tbl_project.project_id  = $project_id";
        }
        // if ($cost_range != '') {
        // $whereCondi .= " AND tbl_project.proposed_tentative_cost $cost_range";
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

        //vendor on board
        if ($whichpopup == 'vender_on_board_yes') {
            $whereCondi .= " AND vender_onboard = 1";
        } else if ($whichpopup == 'vender_on_board_no') {
            $whereCondi .= " AND vender_onboard = 0";
        }
        if($whichpopup =='vendor_onboarded'){
            $whereCondi .= " AND vender_onboard = 1";
        }
        //end vendor on board

        //loi issuse
        if ($whichpopup == 'loi_issued_yes') {

            $whereCondi .= " AND loi_issued = 1";

        } else if ($whichpopup == 'loi_issued_awaiting') {

            $whereCondi .= " AND loi_issued = 0 AND loi_issued IS NOT NULL";

        } else if ($whichpopup == 'loi_not_updated') {

            $whereCondi .= " AND loi_issued IS NULL  ";
        }
       

        //Agreement Signed
        if ($whichpopup == 'agreement_signed_yes') {
            $whereCondi .= " AND agreement_signed = 1";

        } else if ($whichpopup == 'agreement_signed_awaiting') {
            $whereCondi .= " AND agreement_signed = 0 AND agreement_signed IS NOT NULL";

        } else if ($whichpopup == 'agreement_not_updated') {
            $whereCondi .= " AND agreement_signed IS NULL";
        }
        //end Agreement Signed

        //Agreement
        if ($whichpopup == 'agreement_amount') {
            $whereCondi .= " AND technical_sanction = 1";
        }
        //end Agreement

        //Work Order Issued
        if ($whichpopup == 'work_order_issued_yes') {
            $whereCondi .= " AND work_order_issued = 1";
        } else if ($whichpopup == 'work_order_issued_awaiting') {
            $whereCondi .= " AND work_order_issued = 0 AND work_order_issued IS NOT NULL";
        } else if ($whichpopup == 'work_order_not_updated') {
            $whereCondi .= " AND work_order_issued IS NULL";
        }
        //end Work Order Issued

        //Implementation
        if ($whichpopup == 'implementation_yes') {
            $whereCondi .= " AND implementation_start = 1";
        } else if ($whichpopup == 'implementation_awaiting') {
            $whereCondi .= " AND (implementation_start = 0 OR implementation_start IS NULL OR implementation_start = '') ";
        }
        //end Implementation

        // $sql = "SELECT 
        //     tbl_agency.agency_id,
        //     tbl_agency.agency_name,
        //     tbl_agency.agency_role_id,
        //     tbl_project.* FROM `tbl_agency`
        // LEFT JOIN tbl_project ON tbl_project.project_department_id = tbl_agency.agency_id 
        // WHERE tbl_agency.agency_status=1 AND tbl_project.project_status=1 $whereCondi";
         $sql = "SELECT tbl_agency.agency_id,tbl_agency.agency_name,tbl_agency.agency_role_id,
        tbl_project.* ,tbl_project.project_id as newProjectIDforall,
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
                FROM `tbl_agency`
                LEFT JOIN tbl_project ON tbl_project.project_department_id = tbl_agency.agency_id 
                LEFT JOIN tbl_project_task t ON t.project_id = tbl_project.project_id AND t.task_delete_status = 'no'
                LEFT JOIN tbl_project_task_activity a ON a.project_id = tbl_project.project_id AND a.activity_delete_status = 'no'
                LEFT JOIN tbl_project_input_wise_remark r  ON r.project_id = tbl_project.project_id
                WHERE tbl_agency.agency_status=1 AND tbl_project.project_status=1 AND tbl_project.is_deleted = 0  $whereCondi GROUP BY tbl_project.project_id ORDER BY tbl_project.project_title ASC";


        $data = [];
        $data['workProcessArr'] = $this->CommonMdl->rawQueryObj($sql);
        // print_data(count($data['workProcessArr']));
        
        
        $data['whichpopup'] = $whichpopup;
       

        if ($whichpopup == 'vender_on_board_yes' || $whichpopup == 'loi_issued_yes' ||$whichpopup == 'loi_issued_awaiting' || $whichpopup == 'loi_not_updated'|| $whichpopup == 'agreement_signed_yes' || $whichpopup == 'agreement_signed_awaiting' || $whichpopup == 'agreement_not_updated' || $whichpopup=='work_order_issued_yes' || $whichpopup=='work_order_issued_awaiting' || $whichpopup=='work_order_not_updated'  || $whichpopup=='implementation_yes' || $whichpopup=='implementation_awaiting') {
            $data['deptProArr']=$data['workProcessArr'] ;

            if(!empty($data['deptProArr'])){
                foreach ($data['deptProArr'] as $proVal) {
                    $proTitleArr[$proVal->project_id] = $proVal->project_title;
                   // $physicalProgressArr = $this->projectPhysicalProgress($proVal->project_id);

                    $getKMLOfProject = $this->CommonMdl->getResult('tbl_project_location_mapping','*', array('project_id' =>$proVal->project_id));
			
                $proVal->kmlProjectCount =  (!empty($getKMLOfProject) && count($getKMLOfProject) > 0)?count($getKMLOfProject):'No';

                    $progressArr[$proVal->project_id]['physical_progress'] =($proVal->physical_progress!='' && $proVal->physical_progress > 0)? number_format($proVal->physical_progress, 2):0;

				$progressArr[$proVal->project_id]['requiredPhysicalPercentage'] = ($proVal->requiredPhysicalPercentage!='' && $proVal->requiredPhysicalPercentage > 0)?number_format($proVal->requiredPhysicalPercentage, 2):0;

				$progressArr[$proVal->project_id]['actual_end_date'] = !empty($proVal->calculated_actual_end_date)?date('Y-m-d', strtotime($proVal->calculated_actual_end_date))  : '';

				$progressArr[$proVal->project_id]['Planned_end_date'] =  !empty($proVal->calculated_expectedEndDateValue)? date('Y-m-d', strtotime($proVal->calculated_expectedEndDateValue)) :  $progressArr[$proVal->project_id]['actual_end_date'];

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
                $data['progressArr'] = $progressArr;
                $data['tenderCallArr'] = $tenderCallArr;
            }

            $htmlReporting = $this->load->view('cm_dashboard/popupModal/monitorTableListingForDashboardPopUps', $data, TRUE);
        }else{
            $htmlReporting = $this->load->view('cm_dashboard/popupModal/work_progress_tbl', $data, TRUE);
        }
        echo $htmlReporting;
    }



     public function physicalDataPopUP(){
        $data = array();
        $progressArr = array();
        $tenderCallArr = array();
        $department_id = $this->input->post('department_id') ?? [];
        $project_id = $this->input->post('project_id');
        $is_critical = $this->input->post('is_critical');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $whichpopup = $this->input->post('whichpopup');
        $project_category_id = $this->input->post('project_category');
        $projectCategoryName = $this->input->post('projectCategoryName');
        $national_priority = $this->input->post('national_priority');
        $infrastructure_type = $this->input->post('infrastructure_type');
        $monitoring_time = $this->input->post('monitoring_time');
        $project_priority = $this->input->post('project_priority');
        $project_districts_id = $this->input->post('project_districts_id');
        $switchValue = $this->input->post('switchValue');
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
        $mantri_approval = $this->input->post('mantri_approval');
        $sql = "SELECT project_department_id,SUM(mantri_sanctioned_amount) AS total_amount FROM tbl_project WHERE project_status=1 AND is_deleted = 0  GROUP BY project_department_id";
        $deptAmtArr = $this->CommonMdl->rawQueryObj($sql);

        $deptAmounts = [];
        if (!empty($deptAmtArr)) {
            foreach ($deptAmtArr as $row) {
                $deptAmounts[$row->project_department_id] = $row->total_amount;
            }
        }

        $userId = $this->session->userdata('cv_user_id');
        $whereCondi = "";
        $whereCondi .= ' AND tbl_project.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . '  AND allowed_status = 1) ';

        if (!empty($department_id)) {
            $departmentIds = implode(',', $department_id);
            $departmentIds = str_replace("Select Department,", "", $departmentIds);
            
            
            if ($departmentIds != '') {
                $whereCondi .= " AND (tbl_project.project_department_id IN($departmentIds) OR tbl_project.executing_agency_id IN($departmentIds))";
            }
        }
        // print_data( $whereCondi);
        if ($is_critical != '') {
            $whereCondi .= " AND tbl_project.is_critical_project='$is_critical'";
        }
    
        if ($project_category_id != '') {
            $whereCondi .= " AND tbl_project.project_category_id='$project_category_id'";
        }

        // if($switchValue!='' && $switchValue==223){
        //     $whereCondi .= " AND FIND_IN_SET(223, tbl_project.budget_type) ";
        // }
        // if($switchValue!='' && $switchValue==0){
        //     $whereCondi .= " AND NOT FIND_IN_SET(223, tbl_project.budget_type) ";
        // }
        if ($switchValue === '223') {
            $whereCondi .= " AND FIND_IN_SET('223', tbl_project.budget_type) > 0 ";
        } elseif ($switchValue === '0') {
            $whereCondi .= " AND (tbl_project.budget_type IS NULL 
                                OR tbl_project.budget_type = '' 
                                OR FIND_IN_SET('223', tbl_project.budget_type) = 0)";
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

        if ($budget_type != '') {
            $whereCondi .= " AND FIND_IN_SET(".$budget_type.", tbl_project.budget_type) ";
        }
        if ($sfc_efc_psc_type != '') {
            $whereCondi .= " AND tbl_project.sfc_efc_psc_type = '$sfc_efc_psc_type'";
        }
        if ($sfc_efc_psc_approvals != '') {
            $whereCondi .= " AND tbl_project.sfc_efc_psc_approvals = $sfc_efc_psc_approvals";
        }
        if ($dpr_status != '') {
            $whereCondi .= " AND tbl_project.dpr_status = $dpr_status";
        }
        if ($mantri_approval != '' && $mantri_approval != '--Select--' ) {
            $whereCondi .= " AND tbl_project.mantri_approval=$mantri_approval";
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
        if ($project_id != '') {
            $whereCondi .= " AND tbl_project.project_id  = $project_id";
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

        if ($whichpopup == 'not_started') {
            $whereCondi .= " AND (tbl_project.physical_progress='' OR tbl_project.physical_progress=0 OR tbl_project.physical_progress IS NULL)";
        }

        if ($whichpopup == 'started_1_10') {
            $whereCondi .= " AND tbl_project.physical_progress > 0 AND tbl_project.physical_progress <= 10";
        }

        if ($whichpopup == 'started_11_25') {
            $whereCondi .= " AND tbl_project.physical_progress > 10 AND tbl_project.physical_progress <= 25";
        }

        if ($whichpopup == 'started_26_50') {
            $whereCondi .= " AND tbl_project.physical_progress > 25 AND tbl_project.physical_progress <= 50";
        }

        if ($whichpopup == 'started_51_75') {
            $whereCondi .= " AND tbl_project.physical_progress > 50 AND tbl_project.physical_progress <= 75";
        }

        if ($whichpopup == 'started_76_99') {
            $whereCondi .= " AND tbl_project.physical_progress > 75 AND tbl_project.physical_progress < 100 ";
        }

        if ($whichpopup == 'completed') {
            $whereCondi .= " AND tbl_project.physical_progress=100 ";
        }

        if ($whichpopup == 'no_difference') {
            $whereCondi .= " AND ( (tbl_project.requiredPhysicalPercentage - tbl_project.physical_progress) IS NULL  OR (tbl_project.requiredPhysicalPercentage - tbl_project.physical_progress) = 0  OR ( tbl_project.physical_progress - tbl_project.requiredPhysicalPercentage) > 0 )";
            
        }
       


        if ($whichpopup == 'diff_1_10') {
            $whereCondi .= " AND (tbl_project.requiredPhysicalPercentage - tbl_project.physical_progress) > 0 AND (tbl_project.requiredPhysicalPercentage - tbl_project.physical_progress) <= 10 ";
        }

        if ($whichpopup == 'diff_11_25') {
            $whereCondi .= " AND (tbl_project.requiredPhysicalPercentage - tbl_project.physical_progress) > 10 AND (tbl_project.requiredPhysicalPercentage - tbl_project.physical_progress) <= 25 ";
        }

        if ($whichpopup == 'diff_26_50') {
            $whereCondi .= " AND  (tbl_project.requiredPhysicalPercentage - tbl_project.physical_progress) > 25 AND (tbl_project.requiredPhysicalPercentage - tbl_project.physical_progress) <= 50";
        }

        if ($whichpopup == 'diff_51_75') {
            $whereCondi .= " AND (tbl_project.requiredPhysicalPercentage - tbl_project.physical_progress) > 50 AND (tbl_project.requiredPhysicalPercentage - tbl_project.physical_progress) <= 75";
        }

        if ($whichpopup == 'diff_76_100') {
            $whereCondi .= " AND (tbl_project.requiredPhysicalPercentage - tbl_project.physical_progress) > 75 AND (tbl_project.requiredPhysicalPercentage - tbl_project.physical_progress) <= 100  ";
        }

        if ($whichpopup == 'diff_0_100') {
            $whereCondi .= " AND (tbl_project.physical_progress IS NULL OR  tbl_project.physical_progress = 0 ) AND tbl_project.requiredPhysicalPercentage = 100 ";
        }

        $sql = "SELECT tbl_agency.agency_id,tbl_agency.agency_name,tbl_agency.agency_role_id,
        tbl_project.* ,tbl_project.project_id as newProjectIDforall,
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
                FROM `tbl_project`
                LEFT JOIN tbl_agency ON tbl_agency.agency_id =tbl_project.project_department_id
                LEFT JOIN tbl_project_task t ON t.project_id = tbl_project.project_id AND t.task_delete_status = 'no'
                LEFT JOIN tbl_project_task_activity a ON a.project_id = tbl_project.project_id AND a.activity_delete_status = 'no'
                LEFT JOIN tbl_project_input_wise_remark r  ON r.project_id = tbl_project.project_id
                WHERE tbl_agency.agency_status=1 AND tbl_project.project_status=1 AND tbl_project.is_deleted=0 AND  tbl_project.work_order_issued=1 $whereCondi GROUP BY tbl_project.project_id ORDER BY tbl_project.project_title ASC";
       
        $data = [];
        $data['deptProArr'] = $this->CommonMdl->rawQueryObj($sql);
               
        $data['whichpopup'] = $whichpopup;
        $data['categoryId'] = $project_category_id;
        $data['deptAmtkeyValArr'] = $deptAmounts;
        if ($whichpopup == 'started_11_25' || $whichpopup == 'not_started' ||$whichpopup == 'started_1_10' || $whichpopup == 'started_26_50'|| $whichpopup == 'started_51_75' || $whichpopup == 'started_76_99' || $whichpopup == 'completed' || $whichpopup == 'no_difference' || $whichpopup == 'diff_1_10' ||$whichpopup == 'diff_11_25' || $whichpopup == 'diff_26_50'|| $whichpopup == 'diff_51_75' || $whichpopup == 'diff_76_100' || $whichpopup == 'diff_0_100' ) {
            
            if(!empty($data['deptProArr'])){
                foreach ($data['deptProArr'] as $proVal) {
                    $proTitleArr[$proVal->project_id] = $proVal->project_title;
                    //$physicalProgressArr = $this->projectPhysicalProgress($proVal->project_id);

                    $getKMLOfProject = $this->CommonMdl->getResult('tbl_project_location_mapping','*', array('project_id' =>$proVal->project_id));
			
                $proVal->kmlProjectCount =  (!empty($getKMLOfProject) && count($getKMLOfProject) > 0)?count($getKMLOfProject):'No';

                  $progressArr[$proVal->project_id]['physical_progress'] =($proVal->physical_progress!='' && $proVal->physical_progress > 0)? number_format($proVal->physical_progress, 2):0;

				$progressArr[$proVal->project_id]['requiredPhysicalPercentage'] = ($proVal->requiredPhysicalPercentage!='' && $proVal->requiredPhysicalPercentage > 0)?number_format($proVal->requiredPhysicalPercentage, 2):0;

				$progressArr[$proVal->project_id]['actual_end_date'] = !empty($proVal->calculated_actual_end_date)?date('Y-m-d', strtotime($proVal->calculated_actual_end_date))  : '';

				$progressArr[$proVal->project_id]['Planned_end_date'] =  !empty($proVal->calculated_expectedEndDateValue)? date('Y-m-d', strtotime($proVal->calculated_expectedEndDateValue)) :  $progressArr[$proVal->project_id]['actual_end_date'];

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
                $data['progressArr'] = $progressArr;
                $data['tenderCallArr'] = $tenderCallArr;
            }
            $htmlReporting = $this->load->view('cm_dashboard/popupModal/monitorTableListingForDashboardPopUps', $data, TRUE);
        }else{
        
            $htmlReporting = $this->load->view('cm_dashboard/popupModal/physical_progress_tbl', $data, TRUE);
        }
        echo $htmlReporting;
        
    }

     public function getProjectByDepartmentId($user_id, $department_id1, $district_id = '', $department_id = '', $agency_id = '', $sfc_efc_psc_type = '', $sfc_efc_psc_approvals = '',$switchValue='', $type = '',$agencyId='',$whichpopup='')
    {


        // echo $department_id1; die;
        $filterSql = $this->_buildFilterSql($district_id, $department_id, $agency_id, $sfc_efc_psc_type, $sfc_efc_psc_approvals,$switchValue,$whichpopup);
        $pedingSection = $this->_buildPendingSql($type);
        $agencyFilter = !empty($agencyId) ? " AND p.executing_agency_id = ".intval($agencyId)." " : "";

        $sql = "
          SELECT p.project_id,
          p.project_department_id,
          b.agency_name as agency_name,
          p.project_title as title,
          p.project_title_hi as title_hi,
          ROUND(p.proposed_tentative_cost / 10000000, 2) AS total_cost, 
          p.mantri_approval_date,
          p.technical_sanction_date,
          DATEDIFF(CURDATE(), p.technical_sanction_date) as technical_sanction_day,
          p.technical_sanction_amount,
          ROUND(p.technical_sanction_amount / 10000000, 2) AS technical_sanction_amounts,
          p.administrative_sanction_date,
          DATEDIFF(CURDATE(), p.administrative_sanction_date) as administrative_sanction_day,
          p.administrative_sanction_amount,
          ROUND(p.administrative_sanction_amount / 10000000, 2) AS administrative_sanction_amounts,
          p.work_order_issued_date,
          DATEDIFF(CURDATE(),p.work_order_issued_date) as work_order_issued_day,
          p.project_completion_date,
          DATEDIFF(CURDATE(),p.project_completion_date) as project_completion_day,
          p.expected_completion_date,
          DATEDIFF(CURDATE(),p.expected_completion_date) as expected_completion_day,
          p.physical_progress, 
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
          p.requiredPhysicalPercentage,
          p.land_acquisition_req,
          p.land_acquisition_status,
          p.land_type,
          p.land_description,
          p.land_area,
          p.land_acquisition_amount,
          p.land_compensation_amount,
          p.la_progress,
          p.financial_progress,
          remark.project_remark AS latest_remark,
          remark.creator_name AS remark_by,
          remark.created_date AS remark_date,
          ROUND(IFNULL(d_agg.simhasth_sanctioned, 0) / 10000000, 2) AS simhasth_cost,
            ROUND(IFNULL(d_agg.dept_sanctioned, 0) / 10000000, 2) AS department_cost, 
            ROUND(IFNULL(d_agg.pp_sanctioned, 0) / 10000000, 2) AS pp_cost,
            ROUND((IFNULL(d_agg.simhasth_sanctioned, 0) +  IFNULL(d_agg.dept_sanctioned, 0) +  IFNULL(d_agg.pp_sanctioned, 0)) / 10000000, 2) AS total_cost,
          Max(CASE 
                  WHEN dam.agency_id = 223 THEN 'simhasth'
                  WHEN dam.agency_id = p.project_department_id OR dam.agency_id = 258 THEN 'departmental'
                  ELSE 'ppp'
              END ) AS agency_category,
          p.dpr_status,
          p.financial_sanction,
          p.agreement_amount,
          ROUND(p.agreement_amount / 10000000, 2) AS agreement_amounts,
          p.technical_sanction,
          p.administrative_sanction,
          p.tender_published,
          p.loi_issued,
          p.agreement_signed,
          p.work_order_issued
          FROM tbl_project p
          JOIN tbl_user_project up ON up.project_id= p.project_id
          JOIN  tbl_agency b ON b.agency_id=p.executing_agency_id
          JOIN  tbl_agency a ON a.agency_id=p.project_department_id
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
            AND a.agency_id={$department_id1}
            $agencyFilter
            $filterSql
            $pedingSection
          GROUP BY p.project_id

          ";
        //    echo $sql;die;

        return  $this->CustomMdl->rawQueryObject($sql);
    }

     public function deptProjectDataAjax()
    {
        $user_id = $this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id_f');
        $department_id = $this->input->post('department_id_f');
        $agency_id = $this->input->post('agency_id_f');
        $type = $this->input->post('type');
        $departmentId = $this->input->post('departmentId');
        $agencyId = $this->input->post('agencyId');
        $sfc_efc_psc_type = ($this->input->post('sfc_efc_psc_type') != '') ? $this->input->post('sfc_efc_psc_type') : '';
        $sfc_efc_psc_approvals = ($this->input->post('sfc_efc_psc_approvals') != 0) ? $this->input->post('sfc_efc_psc_approvals') : '';
        $switchValue = $this->input->post('switchValue');
        $whichpopup = $this->input->post('whichpopup');



        // Fetch projects for each department
       
        $data['projectList'] = $this->getProjectByDepartmentId(
            $user_id,
            $departmentId,
            $district_id,
            $department_id,
            $agency_id,
            $sfc_efc_psc_type,
            $sfc_efc_psc_approvals,$switchValue,
            $type,
            $agencyId,
            $whichpopup
            
        );


        $response = [
            'status' => true,
            '_html' => $this->load->view('ReportPMIS/SimhasthFundSummaryProjectTableDataAjax', $data, true),
        ];

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

     public function deptProjectAjax()
    {
        $user_id = $this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id_f');
        $department_id = $this->input->post('department_id_f');
        $agency_id = $this->input->post('agency_id_f');
        $type = $this->input->post('type');
        $departmentId = $this->input->post('departmentId');
        $agencyId = $this->input->post('agencyId');
        $sfc_efc_psc_type = ($this->input->post('sfc_efc_psc_type') != '') ? $this->input->post('sfc_efc_psc_type') : '';
        $sfc_efc_psc_approvals = ($this->input->post('sfc_efc_psc_approvals') != 0) ? $this->input->post('sfc_efc_psc_approvals') : '';
        $switchValue = $this->input->post('switchValue');
        $whichpopup = $this->input->post('whichpopup');



        // Fetch projects for each department
        $data['departmentName'] = $this->getDepartment($user_id, $district_id, $department_id, $agency_id, $sfc_efc_psc_type, $sfc_efc_psc_approvals,$switchValue, $departmentId);
        $data['agencyName'] = $this->getAgencyDepartmentWise($user_id, $district_id, $department_id, $agency_id, $sfc_efc_psc_type, $sfc_efc_psc_approvals, $departmentId,$switchValue);

        $data['projectList'] = $this->getProjectByDepartmentId(
            $user_id,
            $departmentId,
            $district_id,
            $department_id,
            $agency_id,
            $sfc_efc_psc_type,
            $sfc_efc_psc_approvals,$switchValue,
            $type,
            $agencyId,
            $whichpopup
            
        );

       
       
        $response = [
            'status' => true,
            '_html' => $this->load->view('ReportPMIS/SimhasthFundSummaryDeptProjectListAjax', $data, true)
        ];

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    public function getDepartment($user_id, $district_id = '', $department_id = '', $agency_id = '', $sfc_efc_psc_type = '', $sfc_efc_psc_approvals = '',$switchValue='', $departmentId = '',$whichpopup='')
    {
        $filterSql = $this->_buildFilterSql($district_id, $department_id, $agency_id, $sfc_efc_psc_type, $sfc_efc_psc_approvals,$switchValue,$whichpopup);
        $wherecond = "";
        if (!empty($departmentId)) {
            $wherecond .= " AND p.project_department_id = $departmentId";
        }

        $sql = "
      SELECT DISTINCT p.project_department_id as deprt_id,a.agency_name as department
      FROM tbl_project p
      JOIN tbl_agency a ON a.agency_id=p.project_department_id
      JOIN tbl_user_project up ON up.project_id = p.project_id
      AND p.project_status = 1
      AND up.user_id = {$user_id} 
      AND up.allowed_status = 1
      $filterSql $wherecond
      
      ";
        // echo $sql;
        // die;
        return  $this->CustomMdl->rawQueryObject($sql);
    }
     private function _buildFilterSql($district_id, $department_id, $agency_id, $sfc_efc_psc_type, $sfc_efc_psc_approvals,$switchValue,$whichpopup)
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

        if ($switchValue == 223) {
            $filterSql .= " AND FIND_IN_SET(223, p.budget_type)";
        }

        if ($whichpopup == 'implementation_started') {
            $filterSql .= " AND p.implementation_start=1";
        }

         if ($whichpopup == 'implementation_not_started') {
            $filterSql .= " AND (p.implementation_start = 0 
                OR p.implementation_start = '' 
                OR p.implementation_start IS NULL)";
        }

         if ($whichpopup == 'dpr_completed') {
            $filterSql .= " AND p.dpr_status=2";
        }

         if ($whichpopup == 'technical_sanction_completed') {
            $filterSql .= " AND p.technical_sanction = 1 ";
        }

         if ($whichpopup == 'administrative_sanction_completed') {
            $filterSql .= " AND p.administrative_sanction = 1";
        }

         if($whichpopup=='total_tender_successful_in_progress'){
            $filterSql .= " AND (p.tender_successful=2 || p.tender_successful=0 )  AND p.tender_published = 1";  
        }

         if($whichpopup=='total_tender_successful_yes'){
            $filterSql .= " AND  p.tender_successful = 1";  
        }
        if($whichpopup=='work_order_issued_yes'){
            $filterSql .= " AND  p.work_order_issued = 1";  
        }
         if ($whichpopup == 'not_started') {
            $filterSql .= " AND (p.physical_progress='' OR p.physical_progress=0 OR p.physical_progress IS NULL) AND p.work_order_issued=1";
        }
       

        if ($whichpopup == 'started_1_10') {
            $filterSql .= " AND p.physical_progress > 0 AND p.physical_progress <= 10 AND p.work_order_issued=1";
        }

        if ($whichpopup == 'started_11_25') {
            $filterSql .= " AND p.physical_progress > 10 AND p.physical_progress <= 25 AND p.work_order_issued=1";
        }

        if ($whichpopup == 'started_26_50') {
            $filterSql .= " AND p.physical_progress > 25 AND p.physical_progress <= 50 AND p.work_order_issued=1";
        }

        if ($whichpopup == 'started_51_75') {
            $filterSql .= " AND p.physical_progress > 50 AND p.physical_progress <= 75 AND p.work_order_issued=1";
        }

        if ($whichpopup == 'started_76_99') {
            $filterSql .= " AND p.physical_progress > 75 AND p.physical_progress < 100 AND p.work_order_issued=1";
        }

        if ($whichpopup == 'completed') {
            $filterSql .= " AND p.physical_progress=100 AND p.work_order_issued=1";
        }

         if ($whichpopup == 'no_difference') {
            $filterSql .= " AND ( (p.requiredPhysicalPercentage - p.physical_progress) IS NULL  OR (p.requiredPhysicalPercentage - p.physical_progress) = 0  OR ( p.physical_progress - p.requiredPhysicalPercentage) > 0 ) AND p.work_order_issued=1";
            
        }
       
        if ($whichpopup == 'diff_1_10') {
            $filterSql .= " AND (p.requiredPhysicalPercentage - p.physical_progress) > 0 AND (p.requiredPhysicalPercentage - p.physical_progress) <= 10 AND p.work_order_issued=1";
        }

        if ($whichpopup == 'diff_11_25') {
            $filterSql .= " AND (p.requiredPhysicalPercentage - p.physical_progress) > 10 AND (p.requiredPhysicalPercentage - p.physical_progress) <= 25 AND p.work_order_issued=1";
        }

        if ($whichpopup == 'diff_26_50') {
            $filterSql .= " AND  (p.requiredPhysicalPercentage - p.physical_progress) > 25 AND (p.requiredPhysicalPercentage - p.physical_progress) <= 50 AND p.work_order_issued=1";
        }

        if ($whichpopup == 'diff_51_75') {
            $filterSql .= " AND (p.requiredPhysicalPercentage - p.physical_progress) > 50 AND (p.requiredPhysicalPercentage - p.physical_progress) <= 75 AND p.work_order_issued=1";
        }

        if ($whichpopup == 'diff_76_100') {
            $filterSql .= " AND (p.requiredPhysicalPercentage - p.physical_progress) > 75 AND (p.requiredPhysicalPercentage - p.physical_progress) <= 100 AND p.work_order_issued=1 ";
        }

        if ($whichpopup == 'diff_0_100') {
            $filterSql .= " AND (p.physical_progress IS NULL OR  p.physical_progress = 0 ) AND p.requiredPhysicalPercentage = 100 AND p.work_order_issued=1";
        }
       

        return $filterSql;
    }
     private function _buildPendingSql($type)
    {
        $whereCondi = "";

        
        if (!empty($type) && $type == 'dpr_pending') {
            $whereCondi .= " AND p.dpr_status = 1";
        }

        
        if (!empty($type) && $type == 'technical_pending') {
            $whereCondi .= " AND p.dpr_status = 2 AND p.technical_sanction = 2";
        }

        if (!empty($type) && $type == 'administrative_pending') {
            $whereCondi .= " AND ((p.technical_sanction=1 AND p.administrative_sanction = 2) OR (p.dpr_status= 4 AND p.administrative_sanction = 2))";
        }

        if (!empty($type) && $type == 'tender_pending') {
            $whereCondi .= "  AND (p.administrative_sanction=1 and p.tender_published = 0 )";
        }

        if (!empty($type) && $type == 'techncialEvaluation_pending') {
            $whereCondi .= " AND p.tender_published = 1 AND p.technical_evaluation = 0";
        }

        if (!empty($type) && $type == 'financialEvaluation_pending') {
            $whereCondi .= " AND p.tender_published = 1 AND p.financial_evaluation = 0";
        }

        if (!empty($type) && $type == 'financialSanction_pending') {
            $whereCondi .= " AND p.tender_published = 1 AND p.financial_sanction = 0";
        }

        if (!empty($type) && $type == 'loa_pending') {
            $whereCondi .= " AND p.loi_issued = 0";
        }

        if (!empty($type) && $type == 'agreement_pending') {
            $whereCondi .= " AND p.agreement_signed = 0";
        }

        if (!empty($type) && $type == 'workorder_pending') {
            $whereCondi .= " AND p.work_order_issued = 0";
        }

        return $whereCondi;
    }
     public function getAgencyDepartmentWise($user_id, $district_id = '', $department_id = '', $agency_id = '', $sfc_efc_psc_type = '', $sfc_efc_psc_approvals = '', $departmentId = '',$switchValue='',$whichpopup='')
    {
        $filterSql = $this->_buildFilterSql($district_id, $department_id, $agency_id, $sfc_efc_psc_type, $sfc_efc_psc_approvals,$switchValue,$whichpopup);
        $wherecond = "";
        if (!empty($departmentId)) {
            $wherecond .= " AND p.project_department_id = $departmentId";
        }

        $sql = "
      SELECT DISTINCT p.executing_agency_id as agency_id,a.agency_name as agency
      FROM tbl_project p
      JOIN tbl_agency a ON a.agency_id=p.executing_agency_id
      JOIN tbl_user_project up ON up.project_id = p.project_id
      WHERE  p.is_deleted = 0            
      
      AND p.project_status = 1
      AND up.user_id = {$user_id} 
      AND up.allowed_status = 1
      $filterSql $wherecond
      
      ";
        // echo $sql;
        // die;
        return  $this->CustomMdl->rawQueryObject($sql);
    }
     public function statusKeyAjax(){
         $user_id = $this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id_f');
        $department_id = $this->input->post('department_id_f');
        $agency_id = $this->input->post('agency_id_f');
        $type = $this->input->post('type');
        $departmentId = $this->input->post('departmentId');
        $agencyId = $this->input->post('agencyId');
        $sfc_efc_psc_type = ($this->input->post('sfc_efc_psc_type') != '') ? $this->input->post('sfc_efc_psc_type') : '';
        $sfc_efc_psc_approvals = ($this->input->post('sfc_efc_psc_approvals') != 0) ? $this->input->post('sfc_efc_psc_approvals') : '';
         $switchValue = $this->input->post('switchValue');



        // Fetch projects for each department
        $data['departmentName'] = $this->getDepartment($user_id, $district_id, $department_id, $agency_id, $sfc_efc_psc_type, $sfc_efc_psc_approvals,$switchValue, $departmentId);
        $data['agencyName'] = $this->getAgencyDepartmentWise($user_id, $district_id, $department_id, $agency_id, $sfc_efc_psc_type, $sfc_efc_psc_approvals, $departmentId,$switchValue);

        $data['projectList'] = $this->getProjectByDepartmentId(
            $user_id,
            $departmentId,
            $district_id,
            $department_id,
            $agency_id,
            $sfc_efc_psc_type,
            $sfc_efc_psc_approvals,$switchValue,
            $type,
            $agencyId
            
        );


        $response = [
            'status' => true,
            '_html' => $this->load->view('ReportPMIS/SimhasthFundSummaryStatusKeyAjax', $data, true)
        ];

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));

    }

  public function funcdingAgenciesData(){
        $data = array();
        $progressArr = array();
        $tenderCallArr = array();
        $department_id = $this->input->post('department_id') ?? [];
        $project_id = $this->input->post('project_id');
        $project_districts_id = $this->input->post('project_districts_id');
        $is_critical = $this->input->post('is_critical');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $whichpopup = $this->input->post('whichpopup');
        $project_category_id = $this->input->post('project_category');
        $projectCategoryName = $this->input->post('projectCategoryName');
        $agency_id = $this->input->post('agency_id');      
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

        $sql = "SELECT project_department_id,SUM(mantri_sanctioned_amount) AS total_amount FROM tbl_project WHERE project_status=1 AND is_deleted = 0  GROUP BY project_department_id";
        $deptAmtArr = $this->CommonMdl->rawQueryObj($sql);

        $deptAmounts = [];
        if (!empty($deptAmtArr)) {
            foreach ($deptAmtArr as $row) {
                $deptAmounts[$row->project_department_id] = $row->total_amount;
            }
        }


        $userId = $this->session->userdata('cv_user_id');
        $whereCondi = "";
        $whereCondi .= ' AND tbl_project.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . '  AND allowed_status = 1 ) ';

        if (!empty($department_id)) {
            $departmentIds = implode(',', $department_id);
            $departmentIds = str_replace("Select Department,", "", $departmentIds);
            
            if ($departmentIds != '') {
                $whereCondi .= " AND (tbl_project.project_department_id IN($departmentIds) OR tbl_project.executing_agency_id IN($departmentIds))";
            }
        }


        if (!empty($project_districts_id)) {
            $whereCondi .= " AND (";
            $districtConds = [];
            foreach ($project_districts_id as $districtId) {
                $districtConds[] = "FIND_IN_SET(" . (int)$districtId . ", tbl_project.project_districts_id)";
            }
            $whereCondi .= implode(" OR ", $districtConds) . ")";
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
            $whereCondi .= " AND tbl_project.sfc_efc_psc_type = '$sfc_efc_psc_type'";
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
        if ($project_id != '') {
            $whereCondi .= " AND tbl_project.project_id  = $project_id";
        }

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

        // if($switchValue!='' && $switchValue==223){
        //     $whereCondi .= " AND FIND_IN_SET(223, tbl_project.budget_type) ";
        // }
        // if($switchValue!='' && $switchValue==0){
        //     $whereCondi .= " AND NOT FIND_IN_SET(223, tbl_project.budget_type) ";
        // }
        if ($switchValue === '223') {
            $whereCondi .= " AND FIND_IN_SET('223', tbl_project.budget_type) > 0 ";
        } elseif ($switchValue === '0') {
            $whereCondi .= " AND (tbl_project.budget_type IS NULL 
                                OR tbl_project.budget_type = '' 
                                OR FIND_IN_SET('223', tbl_project.budget_type) = 0)";
        }

        if ($whichpopup == 'total_proposed_projects') {
            $whereCondi .= " AND tbl_project.project_approval_status=2";
        }

        if ($whichpopup == 'total_projects') {
            $whereCondi .= " AND (tbl_project.project_approval_status != 1 OR tbl_project.project_approval_status IS NULL)";
        }
       
        if ($whichpopup == 'total_sanctioned_project') {
            $whereCondi .= " AND tbl_project.project_approval_status=1";
        }
        if ($whichpopup == 'funcdingAgency' && $agency_id!='') {
            $whereCondi .= " AND tbl_project_donar_agency_mapping.agency_id=$agency_id";
        }

        if ($whichpopup =='total_departments_fund'){
            $whereCondi.= ' AND tbl_agency.agency_role_id = 4 ';
        }
               
        if($whichpopup == 'funcdingAgency' && $agency_id==''){
            
            $sqlFunding = "SELECT tbl_project.* ,tbl_project.project_id as newProjectIDforall,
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
				LEFT JOIN tbl_project_task t ON t.project_id = tbl_project.project_id AND t.task_delete_status = 'no'
				LEFT JOIN tbl_project_task_activity a ON a.project_id = tbl_project.project_id AND a.activity_delete_status = 'no'
				LEFT JOIN tbl_project_input_wise_remark r  ON r.project_id = tbl_project.project_id
                LEFT JOIN tbl_project_donar_agency_mapping  ON tbl_project_donar_agency_mapping.project_id = tbl_project.project_id AND tbl_project_donar_agency_mapping.agency_id > 0 WHERE tbl_project.project_status=1 AND tbl_project.is_deleted = 0  $whereCondi GROUP BY tbl_project.project_id ORDER BY tbl_project.project_title ASC";

        }else{
            $sqlFunding = "SELECT tbl_project_donar_agency_mapping.fund_sanctioned_amount,tbl_project_donar_agency_mapping.agency_id, tbl_agency.agency_role_id, tbl_agency.agency_name, tbl_project.* ,tbl_project.project_id as newProjectIDforall,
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
			FROM tbl_project_donar_agency_mapping
			LEFT JOIN tbl_project  ON tbl_project.project_id = tbl_project_donar_agency_mapping.project_id 
            LEFT JOIN tbl_project_task t ON t.project_id = tbl_project.project_id AND t.task_delete_status = 'no'
			LEFT JOIN tbl_project_task_activity a ON a.project_id = tbl_project.project_id AND a.activity_delete_status = 'no'
			LEFT JOIN tbl_project_input_wise_remark r  ON r.project_id = tbl_project.project_id
			LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_project_donar_agency_mapping.agency_id 
			WHERE tbl_project.project_status=1 AND tbl_project.is_deleted = 0 AND tbl_project_donar_agency_mapping.project_id IS NOT NULL $whereCondi GROUP BY tbl_project.project_id	ORDER BY tbl_project.project_title ASC";
            
        }
        
        $data = [];
        $data['deptProArr'] = $this->CommonMdl->rawQueryObj($sqlFunding);

        if(!empty($data["deptProArr"])){
            foreach ($data["deptProArr"] as $proVal) {
                $proTitleArr[$proVal->project_id] = $proVal->project_title;
                //$physicalProgressArr = $this->projectPhysicalProgress($proVal->project_id);

                $getKMLOfProject = $this->CommonMdl->getResult('tbl_project_location_mapping','*', array('project_id' =>$proVal->project_id));
			
                $proVal->kmlProjectCount =  (!empty($getKMLOfProject) && count($getKMLOfProject) > 0)?count($getKMLOfProject):'No';

                 $progressArr[$proVal->project_id]['physical_progress'] =($proVal->physical_progress!='' && $proVal->physical_progress > 0)? number_format($proVal->physical_progress, 2):0;

				$progressArr[$proVal->project_id]['requiredPhysicalPercentage'] = ($proVal->requiredPhysicalPercentage!='' && $proVal->requiredPhysicalPercentage > 0)?number_format($proVal->requiredPhysicalPercentage, 2):0;

				$progressArr[$proVal->project_id]['actual_end_date'] = !empty($proVal->calculated_actual_end_date)?date('Y-m-d', strtotime($proVal->calculated_actual_end_date))  : '';

				$progressArr[$proVal->project_id]['Planned_end_date'] =  !empty($proVal->calculated_expectedEndDateValue)? date('Y-m-d', strtotime($proVal->calculated_expectedEndDateValue)) :  $progressArr[$proVal->project_id]['actual_end_date'];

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
            $data['progressArr'] = $progressArr;
            $data['tenderCallArr'] = $tenderCallArr;
        }
                   
        $data['whichpopup'] = $whichpopup;
        $data['agencyid'] = $agency_id;
        $data['categoryId'] = $project_category_id;
        $data['deptAmtkeyValArr'] = $deptAmounts;
         if ($whichpopup == 'funcdingAgency' || $whichpopup == 'total_departments_fund' ) {

            $htmlReporting = $this->load->view('cm_dashboard/popupModal/monitorTableListingForDashboardPopUps', $data, TRUE);
        }else{
            $htmlReporting = $this->load->view('cm_dashboard/popupModal/basic_details_tbl', $data, TRUE);
        }
        echo $htmlReporting;
    }



         public function loadDemandProcessUCData()
        {
            // print_r($this->input->post()); die; // Debugging ke liye
            
            $district_id = $this->input->post('district_id');
            $call_by = $this->input->post('call_by');
            $department_id = $this->input->post('department_id');
            $agency_id = $this->input->post('agency_id');
            $project_id = $this->input->post('project_id');
            $project_category = $this->input->post('project_category');
            $is_critical = $this->input->post('is_critical');
            $switchValue = $this->input->post('switchValue');
            $user_id = $this->session->userdata('cv_user_id');
            $reportType = $this->input->post('graphdeptFilter');

            // 1. Initial Project Level Filters
             $whereCondi = "";
             $whereCondi .= ' AND p.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $user_id . '  AND allowed_status = 1 ) ';
             $whereCondi .= " AND p.project_status=1 AND p.is_deleted=0 ";
            
            if (!empty($district_id)) {
                $whereCondi .= " AND p.project_districts_id = $district_id";
            }


            if (!empty($department_id)) {
               
                $dept_array = is_array($department_id) ? $department_id : explode(',', $department_id);
                $clean_dept_ids = array_map('intval', $dept_array);
                $clean_dept_ids = array_filter($clean_dept_ids);
                if (!empty($clean_dept_ids)) {
                    // Array ko SQL ke liye comma-separated string banayein (e.g., "209,210")
                    $dept_ids_string = implode(',', $clean_dept_ids);
                    $whereCondi .= " AND (p.project_department_id IN ($dept_ids_string) OR p.executing_agency_id IN ($dept_ids_string))"; 
                }
            }
            // if ($department_id != '') {
            //     $whereCondi .= " AND (p.project_department_id=$department_id OR p.executing_agency_id=$department_id)";
            // }
            if ($agency_id != '') {
                $whereCondi .= " AND p.executing_agency_id=$agency_id";
            }
            if ($project_id != '') {
                $whereCondi .= " AND p.project_id=$project_id";
            }
            if ($is_critical != '') {
                $whereCondi .= " AND p.is_critical_project=$is_critical";
            }
            if ($project_category != '') {
                $whereCondi .= " AND p.project_category_id=$project_category";
            }

            // 2. Switch Value Logic for Subqueries
            // donor_agency_id aur agency_id columns ko apni DB table ke according check kar lein
            $donorFilter = "";
            $ucFilter = "";

            if ($switchValue != '' && $switchValue == 223) {
                $whereCondi .= " AND FIND_IN_SET(223, p.budget_type) ";
                $donorFilter = " AND agency_id = 223 "; 
                $ucFilter = " AND agency_id = 223 ";
            } elseif ($switchValue != '' && $switchValue == 0) {
                $whereCondi .= " AND NOT FIND_IN_SET(223, p.budget_type) ";
                $donorFilter = " AND agency_id != 223 ";
                $ucFilter = " AND agency_id != 223 ";
            }

            // 3. Report Type Logic
            // if ($reportType === 'Department') {
               
            // } elseif ($reportType === 'Agency') {
            //     $selectCols = "d.agency_name as department_name, a.agency_name";
            //     $groupBy    = "base.project_department_id, base.executing_agency_id";
            //     $orderBy    = "d.agency_name ASC, a.agency_name ASC";
            // } else { 
            //     $selectCols = "d.agency_name as department_name, a.agency_name, p.project_title, 
            //                 base.agreement_amount, base.financial_progress, base.project_financial_amount";
            //     $groupBy = "base.project_id";
            //     $orderBy = "d.agency_name ASC, a.agency_name ASC, p.project_title ASC";
            // }
            if ($reportType === 'By_agency') {

                  $selectCols = "d.agency_name as department_name, a.agency_name";
                 $groupBy    = "base.project_department_id, base.executing_agency_id";
                 $orderBy    = "d.agency_name ASC, a.agency_name ASC";
              
            }else{
                $selectCols = "d.agency_name as department_name";
                $groupBy    = "base.project_department_id";
                $orderBy    = "d.agency_name ASC";

            }

            // 4. Final SQL Construction
            $sql = " SELECT
                        $selectCols,
                        base.project_department_id,
                        base.executing_agency_id,
                        COUNT(DISTINCT base.project_id) AS project_count,
                        base.project_id,
                        SUM(base.project_financial_amount) AS total_financial_amount,
                        SUM(base.project_la_progress_amount) AS total_la_progress_amount,
                        SUM(IFNULL(donor_mapping.total_sanctioned,0)) AS total_sanctioned_amount,
                        SUM(IFNULL(pwfdp_sum.simhasth_demand,0)) AS total_demand_amount,
                        SUM(IFNULL(pwfdp_sum.simhasth_process,0)) AS total_process_amount,
                        SUM(IFNULL(pwfdp_sum.simhasth_demand,0) - IFNULL(pwfdp_sum.simhasth_process,0)) AS total_pending_amount,
                        SUM(IFNULL(uc_sum.total_uc_amount,0)) AS total_uc_amount,
                        SUM(IFNULL(uc_sum.total_uc_count,0)) AS total_uc_count
                    FROM (
                        SELECT 
                            p.project_id,
                            p.project_department_id,
                            p.executing_agency_id,
                            p.agreement_amount,
                            p.financial_progress,
                            ROUND(p.fund_disbursed) AS project_financial_amount,
                            ROUND((CAST(REPLACE(p.land_acquisition_amount, ',', '') AS DECIMAL(18,2)) * IFNULL(p.la_progress,0)) / 100 ) AS project_la_progress_amount
                        FROM tbl_project p
                        INNER JOIN tbl_user_project up ON up.project_id = p.project_id
                        WHERE up.user_id = $user_id AND up.allowed_status = 1 
                        $whereCondi
                        GROUP BY p.project_id
                    ) base
                    LEFT JOIN tbl_project p ON p.project_id = base.project_id
                    LEFT JOIN tbl_agency a ON a.agency_id = base.executing_agency_id
                    LEFT JOIN tbl_agency d ON d.agency_id = base.project_department_id
                    
                    LEFT JOIN ( 
                        SELECT project_id, SUM(fund_sanctioned_amount) AS total_sanctioned
                        FROM tbl_project_donar_agency_mapping
                        WHERE 1=1 $donorFilter
                        GROUP BY project_id
                    ) donor_mapping ON donor_mapping.project_id = base.project_id

                    LEFT JOIN (
                        SELECT project_id, SUM(project_demand_amount) AS simhasth_demand, SUM(project_process_amount) AS simhasth_process
                        FROM tbl_project_wise_fund_demand_process
                        WHERE is_deleted = 0
                        GROUP BY project_id
                    ) pwfdp_sum ON pwfdp_sum.project_id = base.project_id

                    LEFT JOIN (
                        SELECT project_id, SUM(uc_amount) AS total_uc_amount, COUNT(id) AS total_uc_count
                        FROM tbl_project_agency_uc
                        WHERE 1=1 $ucFilter
                        GROUP BY project_id
                    ) uc_sum ON uc_sum.project_id = base.project_id

                    GROUP BY $groupBy
                    ORDER BY $orderBy";
                    $DemandAndProcessData = $this->CommonMdl->rawQueryObj($sql);

                    if(isset($call_by) && $call_by = 'ajax'){
                       $agencies = [];
                        $sanctionedData = [];
                        $processData = [];
                        $disbursedData = [];

                        foreach ($DemandAndProcessData as $row) {
                            if ($row->total_sanctioned_amount > 0) {
                                if ($reportType === 'By_agency') {
                                    $agency_name = $row->agency_name;
                                    if (empty($agency_name) || is_null($agency_name)) {
                                        $agencies[] = "No Agency Mapped";
                                    } else {
                                        $agencies[] = $agency_name;
                                    }
                                }else{
                                    $deptName = $row->department_name;
                                        if (empty($deptName) || is_null($deptName)) {
                                            $agencies[] = "No Agency Mapped";
                                        } else {
                                            $agencies[] = $deptName;
                                        } 
                                }
                                $sanctionedData[] = round($row->total_sanctioned_amount / 10000000, 2);
                                $processData[]    = round($row->total_process_amount / 10000000, 2);
                                $disbursedData[]  = round($row->total_financial_amount / 10000000, 2);
                            }
                        }
                        $response = [
                            'agencies' => $agencies,
                            'sanc'     => $sanctionedData,
                            'proc'     => $processData,
                            'disb'     => $disbursedData
                        ];

                        header('Content-Type: application/json');
                        echo json_encode($response);
                        exit; 
                    }else{
                         return  $DemandAndProcessData;
                    }

             

           


           
        }

}

?>