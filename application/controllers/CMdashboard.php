<?php

use Mpdf\Tag\Em;

defined('BASEPATH') or exit('Not direct script access allowed');

class CMdashboard extends MY_Controller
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
    
    public function index(){
       
        
        unset($_SESSION['SEP_CASE']);
        unset($_SESSION['filter_project_id']);
        $data['dpt_progress'] = array();
        $user_id = $this->session->userdata('cv_user_id');

        $data['department_list'] = $this->CommonMdl->getUsersDepartment();

        $data['project_list'] = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
        $data['district_list'] = $this->CommonMdl->getAlldistrictList();
      
        $projectListArr = $this->CommonMdl->rawQueryObj("SELECT tbl_project.project_category_id FROM tbl_project WHERE tbl_project.project_status=1 AND tbl_project.is_deleted=0 ");
        
        $categoryIdArr = [];
        if (!empty($projectListArr)) {
            foreach ($projectListArr as $key => $project) {
                if ($project->project_category_id > 0) {
                    $categoryIdArr[] = $project->project_category_id;
                }
            }
        }
       
        $projectCategoryArr = [];
        $cateIds = '';
        $whereCate = '';
        $CategoryListArr = [];
        
        if (!empty($categoryIdArr)) {
            $categoryIduqiArr = array_unique($categoryIdArr);
            $cateIds = implode(',', $categoryIduqiArr);
            $whereCate .= " AND project_category_id IN ($cateIds)";
            $sqlCate = "SELECT * FROM `tbl_project_category` WHERE `category_status` = 1 AND `category_delete_status` = 'no' $whereCate";
            $CategoryListArr = $this->CommonMdl->rawQueryObj($sqlCate);
            if (!empty($CategoryListArr)) {
                foreach ($CategoryListArr as $deptData) {
                    $projectCategoryArr[$deptData->project_category_id] = $deptData->category_name;
                }
            }
        }
        $data['projectCategoryArr'] = $projectCategoryArr;
        $data['CategoryListArr'] = $CategoryListArr;
        $data['activityStatusData'] = array();
        ## unset filtered project id from session here
        $_SESSION['filter_project_id'] = '';
        unset($_SESSION['filter_project_id']);

        $department_id = $this->input->post('department_id');
        $project_category = $this->input->post('project_category');
        $is_critical = $this->input->post('is_critical');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $user_id = $this->session->userdata('cv_user_id');
        

        $whereCondi = ' AND p.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $user_id . ' AND allowed_status = 1) ';
        $whereCondipendingplan = ' AND tbl_project.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $user_id . ' AND allowed_status = 1) ';
        
        $whereCondiTender = '';
		$whereCondisubtenderTender = '';

        if ($department_id != '') {
            $whereCondi .= " AND p.project_department_id=$department_id";
            $whereCondipendingplan .= " AND tbl_project.project_department_id=$department_id";
        }
        if ($is_critical != '') {
            $whereCondi .= " AND p.is_critical_project=$is_critical";
            $whereCondipendingplan .= " AND tbl_project.is_critical_project=$is_critical";
        }
        if ($start_date != '') {
            $whereCondi .= " AND p.project_start_date='$start_date'";
            $whereCondipendingplan .= " AND tbl_project.project_start_date='$start_date'";
        }
        if ($end_date != '') {
            $whereCondi .= " AND p.project_completion_date='$end_date'";
            $whereCondipendingplan .= " AND tbl_project.project_completion_date='$end_date'";
        }
        if ($project_category != '') {
            $whereCondi .= " AND p.project_category_id=$project_category";
            $whereCondipendingplan .= " AND tbl_project.project_category_id=$project_category";
        }

        $sql = "SELECT tbl_agency.agency_id,tbl_agency.agency_name,p.project_id,p.national_priority,p.cm_ghoshna,p.tender_published,p.loi_date,p.is_critical_project,tbl_agency.agency_role_id,p.project_budget_cost,p.budget_type,p.committee_approval,p.mantri_approval,p.dpr_status,p.dpr_amount,p.land_acquisition_req,p.land_acquisition_status,p.land_type,p.land_area,p.land_acquisition_amount,p.land_compensation_amount,p.technical_sanction,p.administrative_sanction,p.vender_onboard,p.loi_issued,p.agreement_signed,p.agreement_amount,p.work_order_issued,p.implementation_start,p.administrative_sanction_amount,p.technical_sanction_amount,p.cs_sanctioned_amount,p.mantri_sanctioned_amount,p.project_status,p.pro_group_type,p.project_category_id,p.project_approval_status,p.project_department_id,p.executing_agency_id,p.sfc_efc_psc_approvals,p.proposed_tentative_cost,p.sfc_efc_psc_sanctioned_amount,p.technical_evaluation,p.financial_evaluation,p.financial_sanction FROM `tbl_agency`
        LEFT JOIN tbl_project p ON p.project_department_id = tbl_agency.agency_id
        WHERE tbl_agency.agency_status=1 AND p.project_status=1 AND p.is_deleted=0 $whereCondi";
        // print_data($sql);

        $deptProArr = $this->CommonMdl->rawQueryObj($sql);


        $sqlFunding = " SELECT  COUNT(DISTINCT p.project_id) AS cnt, SUM(d.fund_sanctioned_amount) AS amt, d.agency_id, a.agency_role_id, COALESCE(a.agency_name, 'No Agency Mapped') AS agency_name FROM tbl_project p LEFT JOIN tbl_project_donar_agency_mapping d ON d.project_id = p.project_id AND d.agency_id > 0 LEFT JOIN tbl_agency a ON a.agency_id = d.agency_id WHERE p.project_status = 1 AND p.is_deleted = 0 $whereCondi GROUP BY d.agency_id ORDER BY amt DESC";
        
        $fundingDataArr = $this->CommonMdl->rawQueryObj($sqlFunding);
        // print_data($fundingDataArr);

        // PROJECT PLAN NOT CREATED HERE
        $sqlPending = "SELECT COUNT(DISTINCT tbl_project.project_id) AS pendingCnt FROM tbl_project LEFT JOIN tbl_project_task pt ON tbl_project.project_id = pt.project_id  WHERE tbl_project.project_status = 1 AND tbl_project.is_deleted=0 AND tbl_project.tender_successful = 1 AND pt.project_id IS NULL $whereCondipendingplan";
        $pendingProjectCountArr = $this->CommonMdl->rawQueryObj($sqlPending);
        if (!empty($pendingProjectCountArr)) {
            $data['projectPlanPending'] = $pendingProjectCountArr[0]->pendingCnt;
        }
        //PROJECT PLAN NOT CREATED  ENDS HERE
        
        $fundingAgencyArr = [];
        $fundingAgencyArr['department_cnt'] = 0;
        $fundingAgencyArr['department'] = 0;
        // $fundingAgencyArr['donor_agency'] = array();
        $fundingAgencyArr['department_cnt']=0;
        $fundingAgencyArr['Other_fund'] = 0;
        $fundingAgencyArr['Other_cnt'] = 0;
        $fundingAgencyArr['simhastha_fund'] = 0;
        $fundingAgencyArr['simhastha_cnt'] = 0;
        if (!empty($fundingDataArr)) {
            foreach ($fundingDataArr as $fundData) {
                if ($fundData->agency_role_id == 4) {
                    $fundingAgencyArr['department'] += (float)$fundData->amt;
                    $fundingAgencyArr['department_cnt'] += $fundData->cnt;
                } else if($fundData->agency_name=='Simhastha Fund'){
                    $fundingAgencyArr['simhastha_fund'] += (float)$fundData->amt;
                    $fundingAgencyArr['simhastha_cnt'] += $fundData->cnt;
                    // $arr['agency_name'] = $fundData->agency_name;
                    // $arr['agency_id'] = $fundData->agency_id;
                    // $arr['agency_amount'] = (float)$fundData->amt;
                    // $arr['agency_cnt'] = $fundData->cnt;
                    // array_push($fundingAgencyArr['donor_agency'], $arr);
                }else if($fundData->agency_name!='No Agency Mapped'){
                    $fundingAgencyArr['Other_fund'] += (float)$fundData->amt;
                    $fundingAgencyArr['Other_cnt'] += $fundData->cnt;
                }
            }
        }
        
        $data['fundingAgencyArr'] = $fundingAgencyArr;

        $projectProgresspercentWise = $this->CommonMdl->rawQueryObj("SELECT  COUNT(CASE  WHEN physical_progress IS NULL OR physical_progress = 0 THEN 1  END) AS 'no_Progress',
        COUNT(CASE WHEN physical_progress = 100 THEN 1 END) AS 'progress_100',
        COUNT(CASE  WHEN physical_progress > 75 AND physical_progress < 100 THEN 1 END) AS 'progress_76_99',
        COUNT(CASE WHEN physical_progress > 50 AND physical_progress <= 75 THEN 1  END) AS 'progress_51_75',
        COUNT(CASE WHEN physical_progress > 25 AND physical_progress <= 50 THEN 1 END) AS 'progress_26_50',
        COUNT(CASE WHEN physical_progress > 10 AND physical_progress <= 25 THEN 1  END) AS 'progress_11_25',
        COUNT(CASE  WHEN physical_progress > 0 AND physical_progress <= 10 THEN 1  END) AS 'progress_1_10',
        FROM tbl_project as p WHERE p.project_status = 1 AND p.is_deleted=0 AND  p.work_order_issued=1 $whereCondi ");
        if(!empty($projectProgresspercentWise)){
            $data['projectProgresspercentWise'] = $projectProgresspercentWise[0];
        }else{
            $data['projectProgresspercentWise'] = [];
        }


        $projectNocCounttWise = $this->CommonMdl->rawQueryObj("SELECT
                COUNT(DISTINCT tbl_project_noc.project_id) AS total_projects_with_noc,
                COUNT(*) AS total_noc_created,
                SUM(CASE WHEN noc_status = 1 THEN 1 ELSE 0 END) AS total_noc_completed,
                SUM(CASE WHEN noc_status = 0 THEN 1 ELSE 0 END) AS total_noc_pending
            FROM tbl_project_noc JOIN tbl_project as p ON p.project_id = tbl_project_noc.project_id WHERE p.project_status = 1 AND p.is_deleted=0 $whereCondi ");
        if(!empty($projectNocCounttWise)){
            $data['projectNocCounttWise'] = $projectNocCounttWise[0];
        }else{
            $data['projectNocCounttWise'] = [];
        }
       

        

        $tenderPublishedArr = $this->CommonMdl->rawQueryObj("SELECT p.*,p.project_id as newProjectIDforall,t.tender_financial_sanction_amount ,a.agency_name AS department_name, c.cntCall, t.*,t.status as tenderStatus FROM tbl_project p LEFT JOIN (SELECT project_id, MAX(id) AS latest_id, COUNT(id) AS cntCall FROM tbl_project_add_new_call WHERE status = 0 GROUP BY project_id) c ON p.project_id = c.project_id LEFT JOIN tbl_project_add_new_call t ON t.id = c.latest_id LEFT JOIN tbl_agency a ON a.agency_id = p.project_department_id WHERE p.project_status = 1 AND p.is_deleted=0 $whereCondi ORDER BY c.cntCall DESC");


        $tenderDetailArr = [];
        $basicDetailsArr =[];

        $tenderDetailArr['total_tender_successful_yes'] = 0;
        $tenderDetailArr['total_tender_successful_no'] = 0;
        $tenderDetailArr['total_tender_successful_in_progress'] = 0;
        $tenderDetailArr['call_count'] = 0;

        $tenderDetailArr['tender_status_total_tenders'] = 0;
        $tenderDetailArr['tender_status_tender_pending'] = 0;
        $tenderDetailArr['tender_status_tender_successful']=0;

        $tenderDetailArr['tender_status_tender_ongoing']=0;
        $tenderDetailArr['tender_status_tender_firstCall']=0;
        $tenderDetailArr['tender_status_tender_secondCall']=0;
        $tenderDetailArr['tender_status_tender_ThirdCall']=0;
        $tenderDetailArr['tender_status_tender_fourthCall']=0;
        $tenderDetailArr['tender_status_tender_fifthCall']=0;
        $tenderDetailArr['tender_status_tender_sixCall']=0;
        $tenderDetailArr['tender_status_tender_failed']=0;

        $tenderDetailArr['technical_sanction_complete'] = 0;
        $tenderDetailArr['technical_sanction_pending'] = 0;
        
        $tenderDetailArr['administrative_sanction_complete']=0;
        $tenderDetailArr['administrative_sanction_pending']=0;

        $tenderDetailArr['technical_evaluation_complete'] = 0;
        $tenderDetailArr['technical_evaluation_pending'] = 0;

        $tenderDetailArr['financial_evaluation_complete'] = 0;
        $tenderDetailArr['financial_evaluation_pending'] = 0;

        $basicDetailsArr['technical_evaluation_completed']=0;
        $basicDetailsArr['technical_evaluation_pending']=0;
        $basicDetailsArr['technical_evaluation_not_updated']=0;
        $basicDetailsArr['financial_evaluation_completed']=0;
        $basicDetailsArr['financial_evaluation_pending']=0;
        $basicDetailsArr['financial_evaluation_pending_te_pendnig']=0;
        $basicDetailsArr['financial_evaluation_not_updated']=0;
        $basicDetailsArr['financial_sanction_completed']=0;
        $basicDetailsArr['financial_sanction_completed_amount']=0;
        $basicDetailsArr['financial_sanction_pending']=0;
        $basicDetailsArr['financial_sanction_pending_fe_pending']= 0;
        $basicDetailsArr['financial_sanction_pending_Te_pending']= 0;
        $basicDetailsArr['financial_sanction_not_updated']=0;

        if(!empty($tenderPublishedArr)){
                $i = 1;
            foreach ($tenderPublishedArr as $tenderPubData){
                if ($tenderPubData->technical_sanction == 1) { //yes
                    $tenderDetailArr['technical_sanction_complete'] += 1;
                } else if ($tenderPubData->technical_sanction == 2 && $tenderPubData->technical_sanction != NULL) { //no
                    $tenderDetailArr['technical_sanction_pending'] += 1;
                }

                if ($tenderPubData->administrative_sanction == 1) { //yes
                    $tenderDetailArr['administrative_sanction_complete'] += 1;
                } else if ($tenderPubData->administrative_sanction == 2 && $tenderPubData->administrative_sanction != NULL) { //no
                    $tenderDetailArr['administrative_sanction_pending'] += 1;
                }

                if ($tenderPubData->tender_published == 1) { //yes
                    $tenderDetailArr['tender_status_total_tenders'] += 1;
                } else if ($tenderPubData->tender_published == 0 || $tenderPubData->tender_published =='' || $tenderPubData->tender_published == NULL) { //no
                    $tenderDetailArr['tender_status_tender_pending'] += 1;
                }
                if($tenderPubData->tender_published == 1 && $tenderPubData->tender_successful == 1){
                    $tenderDetailArr['tender_status_tender_successful'] += 1;
                }
                
                if ($tenderPubData->technical_evaluation == 1) { //yes
                    $tenderDetailArr['technical_evaluation_complete'] += 1;
                } else if ($tenderPubData->technical_evaluation == 0 && $tenderPubData->technical_evaluation != NULL) { //no
                    $tenderDetailArr['technical_evaluation_pending'] += 1;
                }
                if ($tenderPubData->financial_evaluation == 1) { //yes
                    $tenderDetailArr['financial_evaluation_complete'] += 1;
                } else if ($tenderPubData->financial_evaluation == 0 && $tenderPubData->financial_evaluation != NULL) { //no
                    $tenderDetailArr['financial_evaluation_pending'] += 1;
                }

                if ($tenderPubData->tender_successful == 1) { // yes
                    $tenderDetailArr['total_tender_successful_yes'] += 1;
                } else if (($tenderPubData->tender_successful == 2 || $tenderPubData->tender_successful == 0) && $tenderPubData->tender_published == 1) { // no
                    $tenderDetailArr['tender_status_tender_ongoing'] +=1;
                    $tenderDetailArr['total_tender_successful_no'] += 1;
                } else if ($tenderPubData->tender_successful == 3) { // in progress
                    $tenderDetailArr['total_tender_successful_in_progress'] += 1;
                }
                
                if ($tenderPubData->cntCall == 1 && $tenderPubData->tender_successful == 2) { // in progress
                    $tenderDetailArr['tender_status_tender_firstCall'] += 1;
                }
                if ($tenderPubData->cntCall == 2 && $tenderPubData->tender_successful == 2) { // in progress
                    $tenderDetailArr['tender_status_tender_secondCall'] += 1;
                }
                if ($tenderPubData->cntCall == 3 && $tenderPubData->tender_successful == 2) { // in progress
                    $tenderDetailArr['tender_status_tender_ThirdCall'] += 1;
                }
                

                if ($tenderPubData->cntCall > 0 && $tenderPubData->tender_successful == 0) { // in progress
                    $tenderDetailArr['tender_status_tender_failed'] += 1;
                }

                if ($tenderPubData->technical_evaluation == 1 && $tenderPubData->cntCall > 0 ) {
                    $basicDetailsArr['technical_evaluation_completed'] = $basicDetailsArr['technical_evaluation_completed'] + 1;
                }
                if($tenderPubData->technical_evaluation == 0 &&  $tenderPubData->technical_evaluation !=NULL  && $tenderPubData->cntCall > 0){
                    $basicDetailsArr['technical_evaluation_pending'] = $basicDetailsArr['technical_evaluation_pending'] + 1;
                }
                if(($tenderPubData->technical_evaluation ==NULL || $tenderPubData->technical_evaluation ==null)  && $tenderPubData->cntCall > 0 ){
                    $basicDetailsArr['technical_evaluation_not_updated'] = $basicDetailsArr['technical_evaluation_not_updated'] + 1;
                }

                if($tenderPubData->financial_evaluation == 1  && $tenderPubData->cntCall > 0){
                    $basicDetailsArr['financial_evaluation_completed'] =  $basicDetailsArr['financial_evaluation_completed'] + 1;
                }

                if($tenderPubData->technical_evaluation == 1 &&  $tenderPubData->financial_evaluation == 0  &&  $tenderPubData->financial_evaluation !=NULL   && $tenderPubData->cntCall > 0){
                    $basicDetailsArr['financial_evaluation_pending']  = $basicDetailsArr['financial_evaluation_pending'] + 1;
                }

                if($tenderPubData->technical_evaluation == 0 &&  $tenderPubData->technical_evaluation !=NULL && $tenderPubData->financial_evaluation == 0  &&  $tenderPubData->financial_evaluation !=NULL   && $tenderPubData->cntCall > 0){
                    $basicDetailsArr['financial_evaluation_pending_te_pendnig']  = $basicDetailsArr['financial_evaluation_pending_te_pendnig'] + 1;
                }

                if(($tenderPubData->financial_evaluation == '' || $tenderPubData->financial_evaluation ==null)  && $tenderPubData->cntCall > 0 ){
                    $basicDetailsArr['financial_evaluation_not_updated'] = $basicDetailsArr['financial_evaluation_not_updated'] + 1;
                }

                if($tenderPubData->financial_sanction == 1  && $tenderPubData->cntCall > 0){
                    $basicDetailsArr['financial_sanction_completed'] = $basicDetailsArr['financial_sanction_completed'] + 1;
                    $basicDetailsArr['financial_sanction_completed_amount'] = $basicDetailsArr['financial_sanction_completed_amount'] + $tenderPubData->tender_financial_sanction_amount;
                }

                if($tenderPubData->technical_evaluation == 1  && $tenderPubData->financial_evaluation==1 && $tenderPubData->financial_sanction == 0  &&  $tenderPubData->financial_sanction !=NULL  && $tenderPubData->cntCall > 0  ){
                    $basicDetailsArr['financial_sanction_pending'] = $basicDetailsArr['financial_sanction_pending']  +1;
                }

                if($tenderPubData->technical_evaluation==1 && $tenderPubData->financial_evaluation == 0 && $tenderPubData->financial_evaluation !=null  && $tenderPubData->financial_sanction == 0  &&  $tenderPubData->financial_sanction !=NULL  && $tenderPubData->cntCall > 0  ){
                    $basicDetailsArr['financial_sanction_pending_fe_pending'] = $basicDetailsArr['financial_sanction_pending_fe_pending']  +1;
                }

                if($tenderPubData->technical_evaluation == 0 &&  $tenderPubData->technical_evaluation !=NULL && $tenderPubData->financial_evaluation == 0 && $tenderPubData->financial_evaluation !=null  && $tenderPubData->financial_sanction == 0  &&  $tenderPubData->financial_sanction !=NULL  && $tenderPubData->cntCall > 0  ){
                    $basicDetailsArr['financial_sanction_pending_Te_pending'] = $basicDetailsArr['financial_sanction_pending_Te_pending']  +1;
                }

                if(($tenderPubData->financial_sanction == '' || $tenderPubData->financial_sanction ==null ) && $tenderPubData->cntCall > 0  ){
                    $basicDetailsArr['financial_sanction_not_updated'] = $basicDetailsArr['financial_sanction_not_updated'] + 1;
                }
            }
        }
       
        $basicDetailsArr['total_critical_project'] = 0;
        

        $ProjectApprovalArr = [];
        $ProjectApprovalArr['cs_committee_completed_cnt'] = 0;
        $ProjectApprovalArr['cs_committee_completed_amt'] = 0;
        $ProjectApprovalArr['cs_committee_pending_cnt'] = 0;
        $ProjectApprovalArr['cs_committee_not_required_cnt'] = 0;
        $ProjectApprovalArr['cs_committee_not_updated_cnt'] = 0;


        $ProjectApprovalArr['sfc_efc_psc_completed_cnt'] = 0;
        $ProjectApprovalArr['sfc_efc_psc_completed_amt'] = 0;
        $ProjectApprovalArr['sfc_efc_psc_pending_cnt'] = 0;
        $ProjectApprovalArr['sfc_efc_psc_not_required_cnt'] = 0;
        $ProjectApprovalArr['sfc_efc_psc_not_updated_cnt'] = 0;

        $ProjectApprovalArr['mantri_completed_cnt'] = 0;
        $ProjectApprovalArr['mantri_completed_amt'] = 0;
        $ProjectApprovalArr['mantri_pending_cnt'] = 0;
        $ProjectApprovalArr['mantri_not_required_cnt'] = 0;
        $ProjectApprovalArr['mantri_not_updated_cnt'] = 0;

        $detailedProjectReportArr = [];
        $detailedProjectReportArr['under_preparation'] = 0;
        $detailedProjectReportArr['prepared'] = 0;
        $detailedProjectReportArr['tendor_without_dpr'] = 0;
        $detailedProjectReportArr['dpr_not_required'] = 0;

        //Land Acquisition Details
        $landAcquisitionArr = [];
        $landAcquisitionArr['land_acquisition_required_yes'] = 0;
        $landAcquisitionArr['land_acquisition_required_no'] = 0;
        //end Land Acquisition Details

        // Land Acquisition Status
        $landAcquisitionArr['land_acquisition_status_started'] = 0;
        $landAcquisitionArr['land_acquisition_status_to_be_started'] = 0;
        $landAcquisitionArr['land_acquisition_status_pending_for_approval'] = 0;
        //end Land Acquisition Status

        //Land Acquisition Type
        $landAcquisitionArr['land_acquisition_type_public'] = 0;
        $landAcquisitionArr['land_acquisition_type_private'] = 0;
        $landAcquisitionArr['land_acquisition_type_both'] = 0;
        //end Land Acquisition Type

        //Total Land Acquisition Area/Amount
        $landAcquisitionArr['land_acquisition_area_area'] = 0;
        $landAcquisitionArr['land_acquisition_area_amt'] = 0;
        $landAcquisitionArr['land_acquisition_area_compensation_amt'] = 0;
        //end Total Land Acquisition Area/Amount

        $techAdministrativeApprovalArr = [];
        $techAdministrativeApprovalArr['technical_sanction_completed_cnt'] = 0;
        $techAdministrativeApprovalArr['technical_sanction_completed_amt'] = 0;
        $techAdministrativeApprovalArr['technical_sanction_pending'] = 0;
        $techAdministrativeApprovalArr['technical_sanction_pending_dpr']=0;
        $techAdministrativeApprovalArr['technical_sanction_not_required'] = 0;
        $techAdministrativeApprovalArr['technical_sanction_not_updated'] = 0;

        $techAdministrativeApprovalArr['administrative_sanction_completed_cnt'] = 0;
        $techAdministrativeApprovalArr['administrative_sanction_completed_amt'] = 0;
        $techAdministrativeApprovalArr['administrative_sanction_pending'] = 0;
        $techAdministrativeApprovalArr['administrative_sanction_no_required'] = 0;
        $techAdministrativeApprovalArr['administrative_sanction_not_updated'] = 0;
        $workProcessArr = [];
        $workProcessArr['vender_on_board_yes'] = 0;
        $workProcessArr['vender_on_board_no'] = 0;
        $workProcessArr['vender_not_updated'] =0;
        $workProcessArr['loi_issued_yes'] = 0;
        $workProcessArr['loi_issued_awaiting'] = 0;
        $workProcessArr['loi_not_updated'] =0;
        $workProcessArr['vendor_onboarded'] = 0;
        $workProcessArr['agreement_signed_yes'] = 0;
        $workProcessArr['agreement_signed_awaiting'] = 0;
        $workProcessArr['agreement_amount'] = 0;
        $workProcessArr['agreement_signed_awaiting_amount'] = 0;
        $workProcessArr['agreement_not_updated_amount'] = 0;
        $workProcessArr['agreement_not_updated']=0;
        $workProcessArr['work_order_issued_yes'] = 0;
        $workProcessArr['work_order_issued_awaiting'] = 0;
        $workProcessArr['work_order_not_updated']=0;

        $workProcessArr['implementation_yes'] = 0;
        $workProcessArr['implementation_awaiting'] = 0;
        $basicDetailsArr['total_sanctioned_cost'] = 0;
        $basicDetailsArr['total_sanctioned_Outlay'] = 0;
        $basicDetailsArr['total_project_cost']=0;
        $basicDetailsArr['critical_projects'] = 0;
        $basicDetailsArr['critical_projects_cost']=0;

        $basicDetailsArr['dpr_pending']=0;
        $basicDetailsArr['dpr_completed']=0;
        $basicDetailsArr['dpr_amount'] =0;
        $basicDetailsArr['tender_without_dpr']=0;
        $basicDetailsArr['dpr_not_required']=0;
        $basicDetailsArr['dpr_not_updated']=0;

        $basicDetailsArr['simhasth_fund_project']=0;
        $basicDetailsArr['simhasth_fund_amount']=0;
        $basicDetailsArr['departments_fund_project']=0;
        $basicDetailsArr['departments_fund_amount']=0;
        $basicDetailsArr['fund_agency_not_updated_project'] = 0;
        $basicDetailsArr['fund_agency_not_updated_amount']=0;

        $basicDetailsArr['cm__announcement_projects'] = 0;
        $basicDetailsArr['national_priority_projects']=0;
      
        if (!empty($deptProArr)) {
            foreach ($deptProArr as $deptProData){
                $basicDetailsArr['total_department'][$deptProData->agency_id] = $deptProData->agency_id;
                $basicDetailsArr['total_executing_agency'][$deptProData->executing_agency_id] = $deptProData->executing_agency_id;
                if($deptProData->budget_type!='' && $deptProData->budget_type!=null){
                    $budgetHeads = explode(',',$deptProData->budget_type);
                    $projCostCheck = 0;
                    if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                        $projCostCheck =$deptProData->mantri_sanctioned_amount;
                    }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){
                        $projCostCheck =$deptProData->cs_sanctioned_amount;
                    }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                        $projCostCheck =$deptProData->proposed_tentative_cost;
                    }
                    if(!empty($budgetHeads) && in_array('223',$budgetHeads)){
                        $basicDetailsArr['simhasth_fund_project'] += 1;
                        $basicDetailsArr['simhasth_fund_amount'] = $basicDetailsArr['simhasth_fund_amount'] +(Int) $projCostCheck;
                    }else{
                        $basicDetailsArr['departments_fund_project'] += 1;
                        $basicDetailsArr['departments_fund_amount'] = $basicDetailsArr['departments_fund_amount'] +(Int) $projCostCheck;
                    }
                }
                if($deptProData->budget_type=='' || $deptProData->budget_type==null){
                    $projCostCheck = 0;
                    if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                        $projCostCheck =$deptProData->mantri_sanctioned_amount;
                    }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){
                        $projCostCheck =$deptProData->cs_sanctioned_amount;
                    }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                        $projCostCheck =$deptProData->proposed_tentative_cost;
                    }
                    $basicDetailsArr['fund_agency_not_updated_project'] += 1;
                    $basicDetailsArr['fund_agency_not_updated_amount'] = $basicDetailsArr['fund_agency_not_updated_amount'] +(Int) $projCostCheck;
                }


                if($deptProData->is_critical_project==1){
                    $projCostCheck = 0;
                    if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                        $projCostCheck =$deptProData->mantri_sanctioned_amount;
                    }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){
                        $projCostCheck =$deptProData->cs_sanctioned_amount;
                    }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                        $projCostCheck =$deptProData->proposed_tentative_cost;
                    }
                    $basicDetailsArr['critical_projects'] += 1;
                    $basicDetailsArr['critical_projects_cost'] = $basicDetailsArr['critical_projects_cost'] +(Int) $projCostCheck;
                }


                if ($deptProData->cm_ghoshna == 1) {
                    $basicDetailsArr['cm__announcement_projects'] += 1;
                }
                if ($deptProData->national_priority == 1) {
                    $basicDetailsArr['national_priority_projects'] += 1;
                }


                




                if ($deptProData->agency_role_id == 4) {
                    $basicDetailsArr['total_executing_departments'][$deptProData->agency_id] = $deptProData->agency_id;
                }
                if ($deptProData->project_approval_status == 1) {
                        $basicDetailsArr['total_sanctioned_project'][$deptProData->project_id] = $deptProData->project_id;
                        if ($deptProData->pro_group_type == 1 || $deptProData->pro_group_type == 0) {

                            $basicDetailsArr['total_sanctioned_cost'] = $basicDetailsArr['total_sanctioned_cost'] + (Int)$deptProData->mantri_sanctioned_amount;

                            $basicDetailsArr['total_sanctioned_Outlay'] = $basicDetailsArr['total_sanctioned_Outlay'] + (Int)$deptProData->mantri_sanctioned_amount;
                        }
                }
                

                if (!empty($deptProData)) {

                        $basicDetailsArr['total_project'][$deptProData->project_id] = $deptProData->project_id;

                        $projCostCheck = 0;
                        if(isset($deptProData->administrative_sanction_amount) && $deptProData->administrative_sanction_amount!='' && $deptProData->administrative_sanction_amount > 0){

                            $projCostCheck =$deptProData->administrative_sanction_amount;

                        }else if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                            $projCostCheck =$deptProData->mantri_sanctioned_amount;

                        }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){

                            $projCostCheck =$deptProData->cs_sanctioned_amount;

                        }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                            $projCostCheck =$deptProData->proposed_tentative_cost;
                        }
                        // if(isset($deptProData->administrative_sanction_amount) && $deptProData->administrative_sanction_amount!='' && $deptProData->administrative_sanction_amount >0){
                        //     $projCostCheck = $deptProData->administrative_sanction_amount;
                        // }
                        $basicDetailsArr['total_project_cost'] = $basicDetailsArr['total_project_cost'] +(Int) $projCostCheck;
                        // $basicDetailsArr['total_project_cost'] = $basicDetailsArr['total_project_cost'] +(Int) $projCostCheck;
                }


                if ($deptProData->dpr_status == 2) {
                        $basicDetailsArr['dpr_completed'] += 1; 
                        $basicDetailsArr['dpr_amount'] = $basicDetailsArr['dpr_amount'] + $deptProData->dpr_amount;
                       
                }

                if ($deptProData->dpr_status == 1) {

                        $basicDetailsArr['dpr_pending'] += 1;
                }
                if( $deptProData->dpr_status == 3){
                    $basicDetailsArr['tender_without_dpr'] += 1;
                }
                if( $deptProData->dpr_status == 4){
                    $basicDetailsArr['dpr_not_required'] += 1;
                }
                if( $deptProData->dpr_status == '' || $deptProData->dpr_status == null || $deptProData->dpr_status == 0){
                    $basicDetailsArr['dpr_not_updated'] += 1;
                }

                if ($deptProData->loi_issued == 1) {
                        $basicDetailsArr['total_loi_issued'][$deptProData->project_id] = $deptProData->project_id;
                    }

                if ($deptProData->is_critical_project == 1) {
                    $basicDetailsArr['total_critical_project'] += 1;
                }
                
                $budgetTypes = [];

               
                if ($deptProData->committee_approval == 1) { //completed
                    $ProjectApprovalArr['cs_committee_completed_cnt'] += 1;
                    if ($deptProData->pro_group_type != 2) {
                        $ProjectApprovalArr['cs_committee_completed_amt'] += (float)$deptProData->cs_sanctioned_amount;
                    }
                } else if ($deptProData->committee_approval == 2) { //pending
                    $ProjectApprovalArr['cs_committee_pending_cnt'] += 1;
                } else if ($deptProData->committee_approval == 3) { //not required
                    $ProjectApprovalArr['cs_committee_not_required_cnt'] += 1;
                } else if ($deptProData->committee_approval == '' || $deptProData->committee_approval ==null  || $deptProData->committee_approval ==0) { //not updated
                    $ProjectApprovalArr['cs_committee_not_updated_cnt'] += 1;
                }



                 if ($deptProData->sfc_efc_psc_approvals == 1) { //completed
                    $ProjectApprovalArr['sfc_efc_psc_completed_cnt'] += 1;
                    
                    if ($deptProData->pro_group_type != 2) {
                        $ProjectApprovalArr['sfc_efc_psc_completed_amt'] += (float)$deptProData->sfc_efc_psc_sanctioned_amount;
                    }
                } else if ($deptProData->sfc_efc_psc_approvals == 2) { //pending
                    $ProjectApprovalArr['sfc_efc_psc_pending_cnt'] += 1;
                } else if ($deptProData->sfc_efc_psc_approvals == 3) { //not required
                    $ProjectApprovalArr['sfc_efc_psc_not_required_cnt'] += 1;
                } else if ($deptProData->sfc_efc_psc_approvals == '' || $deptProData->sfc_efc_psc_approvals == null || $deptProData->sfc_efc_psc_approvals == 0) { //not updated
                    $ProjectApprovalArr['sfc_efc_psc_not_updated_cnt'] += 1;
                }
                //end CS Committee Approval

                //Mantri Parishad Samiti Approval
                if ($deptProData->mantri_approval == 1) { //completed
                    $ProjectApprovalArr['mantri_completed_cnt'] += 1;
                    if ($deptProData->pro_group_type != 2) {
                        $ProjectApprovalArr['mantri_completed_amt'] += (float)$deptProData->mantri_sanctioned_amount;
                    }
                } else if ($deptProData->mantri_approval == 2) { //pending
                    $ProjectApprovalArr['mantri_pending_cnt'] += 1;
                } else if ($deptProData->mantri_approval == 3) { //not required
                    $ProjectApprovalArr['mantri_not_required_cnt'] += 1;
                } else if ($deptProData->mantri_approval == '' || $deptProData->mantri_approval == null  || $deptProData->mantri_approval == 0) { //not updated
                    $ProjectApprovalArr['mantri_not_updated_cnt'] += 1;
                }
                

                if ($deptProData->dpr_status == 1) { //under_preparation
                    $detailedProjectReportArr['under_preparation'] += 1;
                } else if ($deptProData->dpr_status == 2) { //prepared
                    $detailedProjectReportArr['prepared'] += 1;
                }
                if ($deptProData->dpr_status == 3) { //tendor_without_dpr
                    $detailedProjectReportArr['tendor_without_dpr'] += 1;
                }
                if ($deptProData->dpr_status == 4) { //dpr_not_required
                    $detailedProjectReportArr['dpr_not_required'] += 1;
                }

                //end Detailed Project Report (DPR)

                //Land Acquisition Details
                if ($deptProData->land_acquisition_req == 1) { //yes
                    $landAcquisitionArr['land_acquisition_required_yes'] += 1;
                } else if ($deptProData->land_acquisition_req == 0 && $deptProData->land_acquisition_req != NULL) { //no
                    $landAcquisitionArr['land_acquisition_required_no'] += 1;
                }
                //end Land Acquisition Details

                // Land Acquisition Status
                if ($deptProData->land_acquisition_status == 1) { //started
                    $landAcquisitionArr['land_acquisition_status_started'] += 1;
                } else if ($deptProData->land_acquisition_status == 2) { //to_be_started
                    $landAcquisitionArr['land_acquisition_status_to_be_started'] += 1;
                } else if ($deptProData->land_acquisition_status == 3) { //pending_for_approval
                    $landAcquisitionArr['land_acquisition_status_pending_for_approval'] += 1;
                }
                //end Land Acquisition Status

                //Land Acquisition Type
                if ($deptProData->land_type == 1) { //public
                    $landAcquisitionArr['land_acquisition_type_public'] += 1;
                } else if ($deptProData->land_type == 2) { //private
                    $landAcquisitionArr['land_acquisition_type_private'] += 1;
                } else if ($deptProData->land_type == 3) { //both
                    $landAcquisitionArr['land_acquisition_type_both'] += 1;
                }

                //end Land Acquisition Type
                //Total Land Acquisition Area/Amount
                $landAcquisitionArr['land_acquisition_area_area'] += (float)$deptProData->land_area;
                $landAcquisitionArr['land_acquisition_area_amt'] += (float)$deptProData->land_acquisition_amount;
                $landAcquisitionArr['land_acquisition_area_compensation_amt'] += (float)$deptProData->land_compensation_amount;
                //end Total Land Acquisition Area/Amount
                //Technical/Administrative Approval


                //Technical Sanction
                if ($deptProData->technical_sanction == 1 ) { //completed
                    $techAdministrativeApprovalArr['technical_sanction_completed_cnt'] += 1;
                    $techAdministrativeApprovalArr['technical_sanction_completed_amt'] += (float)$deptProData->technical_sanction_amount;

                } else if ( $deptProData->technical_sanction == 2  && $deptProData->dpr_status==2 ) { // || $deptProData->technical_sanction == null ) && $deptProData->dpr_status==2 pending and dpr done

                    $techAdministrativeApprovalArr['technical_sanction_pending'] += 1;

                } else if ( $deptProData->technical_sanction == 2 && ($deptProData->dpr_status==1 || $deptProData->dpr_status==null || $deptProData->dpr_status=='')) { // || $deptProData->technical_sanction == null ) && $deptProData->dpr_status==2 pending and dpr done

                    $techAdministrativeApprovalArr['technical_sanction_pending_dpr'] += 1;

                }  else if ($deptProData->technical_sanction == 3) { //not required
                    $techAdministrativeApprovalArr['technical_sanction_not_required'] += 1;
                    
                } else if ($deptProData->technical_sanction == ''|| $deptProData->technical_sanction == null || $deptProData->technical_sanction == 0) { //not required
                    $techAdministrativeApprovalArr['technical_sanction_not_updated'] += 1;
                }

                //end Technical Sanction


                //Administrative Sanction
                if ($deptProData->administrative_sanction == 1) { //completed
                    $techAdministrativeApprovalArr['administrative_sanction_completed_cnt'] += 1;
                    $techAdministrativeApprovalArr['administrative_sanction_completed_amt'] += (float)$deptProData->administrative_sanction_amount;
                } else if ($deptProData->administrative_sanction == 2) { //pending
                    $techAdministrativeApprovalArr['administrative_sanction_pending'] += 1;
                } else if ($deptProData->administrative_sanction == 3) { //not required
                    $techAdministrativeApprovalArr['administrative_sanction_no_required'] += 1;
                } else if ($deptProData->administrative_sanction== '' || $deptProData->administrative_sanction == null || $deptProData->administrative_sanction == 0) { //not required
                    $techAdministrativeApprovalArr['administrative_sanction_not_updated'] += 1;
                }
                //end Administrative Sanction
                //end Technical/Administrative Approval
                //Work Process
                //Vender On Boarded
                if ($deptProData->vender_onboard == 1) {
                    $workProcessArr['vender_on_board_yes'] += 1;
                } elseif ($deptProData->vender_onboard == 0 && $deptProData->vender_onboard != NULL) {
                    $workProcessArr['vender_on_board_no'] += 1;
                } elseif ($deptProData->vender_onboard== NULL) {
                    $workProcessArr['vender_not_updated'] += 1;
                }
                //end Vender On Boarded

                
                
                if ( $deptProData->loi_issued == 1) {
                    $workProcessArr['loi_issued_yes'] += 1;
                } else if ( $deptProData->loi_issued == 0 && $deptProData->loi_issued != NULL && $deptProData->loi_issued != '') {
                    $workProcessArr['loi_issued_awaiting'] += 1;
                }else   if ( ($deptProData->loi_issued == NULL || $deptProData->loi_issued == '')) {
                    $workProcessArr['loi_not_updated'] += 1;
                }
                if($deptProData->vender_onboard==1){
                    $workProcessArr['vendor_onboarded'] +=1;
                }
                //end LOI Issued

                //Agreement Signed
                if ($deptProData->agreement_signed == 1) {
                      $workProcessArr['agreement_signed_yes'] += 1;
                      $workProcessArr['agreement_amount'] += (float)$deptProData->agreement_amount;

                } else if ($deptProData->agreement_signed == 0 && $deptProData->agreement_signed != NULL) {

                     $workProcessArr['agreement_signed_awaiting'] += 1;
                     $workProcessArr['agreement_signed_awaiting_amount'] += (float)$deptProData->proposed_tentative_cost;
                }
                 else if ($deptProData->agreement_signed == NULL) {

                     $workProcessArr['agreement_not_updated'] += 1;
                     $workProcessArr['agreement_not_updated_amount'] += (float)$deptProData->proposed_tentative_cost;
                }
                //end Agreement Signed 
                //Agreement Amount (In Cr.​)
               
                //emd Agreement Amount (In Cr.​)

                //Work Order Issued
                if ($deptProData->work_order_issued == 1) {
                    $workProcessArr['work_order_issued_yes'] += 1;
                } else if ($deptProData->work_order_issued == 0 && $deptProData->work_order_issued != NULL) {
                    $workProcessArr['work_order_issued_awaiting'] += 1;
                } else if ($deptProData->work_order_issued == NULL) {
                    $workProcessArr['work_order_not_updated'] += 1;
                }
                //end Work Order Issued
                //Implementation
                if ($deptProData->implementation_start == 1) {
                    $workProcessArr['implementation_yes'] += 1;
                } else if ($deptProData->implementation_start == 0 || $deptProData->implementation_start == '' || $deptProData->implementation_start == NULL) {
                    $workProcessArr['implementation_awaiting'] += 1;
                }
            }
        }

      
        
        $data['basicDetails'] = $basicDetailsArr;
        $data['fundingAgency'] = $fundingAgencyArr;
        $data['ProjectApproval'] = $ProjectApprovalArr;
        $data['detailedProjectReport'] = $detailedProjectReportArr;
        $data['landAcquisition'] = $landAcquisitionArr;
        $data['techAdministrativeApproval'] = $techAdministrativeApprovalArr;
        $data['tenderDetail'] = $tenderDetailArr;
        $data['tenderPublished'] = $tenderPublishedArr;
        $data['workProcess'] = $workProcessArr;

        // $sqlCategory = "SELECT tbl_project_category.category_name,tbl_project_category.project_category_id, COUNT(p.project_category_id) AS project_category_count FROM tbl_project_category LEFT JOIN tbl_project p ON p.project_category_id = tbl_project_category.project_category_id AND p.project_status = 1 WHERE tbl_project_category.category_status = 1 AND tbl_project_category.category_delete_status = 'no' $whereCondi GROUP BY tbl_project_category.category_name";

        // $categoryProjectArr = $this->CommonMdl->rawQueryObj($sqlCategory);
        // $data['categoryProjectArr'] = $categoryProjectArr;
        // $data['departmentWiseDataList'] = $this->departmentWiseDataList();
       
        $this->load->view('cmDashboard',$data);
    }



    public function cmdashboardAjaxfilter(){
       
        unset($_SESSION['SEP_CASE']);
        unset($_SESSION['filter_project_id']);
        $data['dpt_progress'] = array();
        $user_id = $this->session->userdata('cv_user_id');

        $data['department_list'] = $this->CommonMdl->getUsersDepartment();

        $data['district_list'] = $this->CommonMdl->getAlldistrictList();
      
        $projectListArr = $this->CommonMdl->rawQueryObj("SELECT tbl_project.project_category_id FROM tbl_project WHERE tbl_project.project_status=1 AND tbl_project.is_deleted=0 ");
        
        $categoryIdArr = [];
        if (!empty($projectListArr)) {
            foreach ($projectListArr as $key => $project) {
                if ($project->project_category_id > 0) {
                    $categoryIdArr[] = $project->project_category_id;
                }
            }
        }
       
        $projectCategoryArr = [];
        $cateIds = '';
        $whereCate = '';
        $CategoryListArr = [];
        
        if (!empty($categoryIdArr)) {
            $categoryIduqiArr = array_unique($categoryIdArr);
            $cateIds = implode(',', $categoryIduqiArr);
            $whereCate .= " AND project_category_id IN ($cateIds)";
            $sqlCate = "SELECT * FROM `tbl_project_category` WHERE `category_status` = 1 AND `category_delete_status` = 'no' $whereCate";
            $CategoryListArr = $this->CommonMdl->rawQueryObj($sqlCate);
            if (!empty($CategoryListArr)) {
                foreach ($CategoryListArr as $deptData) {
                    $projectCategoryArr[$deptData->project_category_id] = $deptData->category_name;
                }
            }
        }
        $data['projectCategoryArr'] = $projectCategoryArr;
        $data['CategoryListArr'] = $CategoryListArr;
        $data['activityStatusData'] = array();
        
        $_SESSION['filter_project_id'] = '';
        unset($_SESSION['filter_project_id']);

        $department_id = $this->input->post('department_id') ?? [];

        $switchValue = $this->input->post('switchValue');

        $is_critical = $this->input->post('is_critical');

        $project_districts_id = $this->input->post('project_districts_id');
                
        $user_id = $this->session->userdata('cv_user_id');

        $committee_approval  = $this->input->post('committee_approval');
        $mantri_approval  = $this->input->post('mantri_approval');
        $divisional_approval  = $this->input->post('divisional_approval');


        
        $whereCondi = ' AND p.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $user_id . ' AND allowed_status = 1) ';
        $whereCondipendingplan = ' AND tbl_project.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $user_id . ' AND allowed_status = 1) ';
        
        $whereCondiTender = '';
		$whereCondisubtenderTender = '';

        if (!empty($department_id)) {
            $departmentIds = implode(',', $department_id);
            $whereCondi .= " AND (p.project_department_id IN($departmentIds) OR p.executing_agency_id IN($departmentIds))";
            $whereCondipendingplan .= " AND (tbl_project.project_department_id IN($departmentIds) OR p.executing_agency_id IN($departmentIds))";
        }

        if (!empty($project_districts_id)) {
            $whereCondi .= " AND (";
            $districtConds = [];
            foreach ($project_districts_id as $districtId) {
                $districtConds[] = "FIND_IN_SET(" . (int)$districtId . ", p.project_districts_id)";
            }
            $whereCondi .= implode(" OR ", $districtConds) . ")";
        }

        if (!empty($project_districts_id)) {
            $whereCondipendingplan .= " AND (";
            $districtConds = [];
            foreach ($project_districts_id as $districtId) {
                $districtConds[] = "FIND_IN_SET(" . (int)$districtId . ", tbl_project.project_districts_id)";
            }
            $whereCondipendingplan .= implode(" OR ", $districtConds) . ")";
        }

        if ($is_critical != '') {
            $whereCondi .= " AND p.is_critical_project=$is_critical";
            $whereCondipendingplan .= " AND tbl_project.is_critical_project=$is_critical";
        }

        if($switchValue!='' && $switchValue==223){
            $whereCondi .= " AND FIND_IN_SET(223, p.budget_type) ";
            $whereCondipendingplan .= " AND FIND_IN_SET(223, tbl_project.budget_type) ";
        }
        if($switchValue!='' && $switchValue==0){
            $whereCondi .= " AND NOT FIND_IN_SET(223, p.budget_type) ";
            $whereCondipendingplan .= "AND NOT FIND_IN_SET(223, tbl_project.budget_type)";
        }


        if($committee_approval!='' ){
            $whereCondi .= " AND p.committee_approval=$committee_approval";
            $whereCondipendingplan .= " AND tbl_project.committee_approval=$committee_approval";
        }
        if($mantri_approval!='' ){
            $whereCondi .= " AND p.mantri_approval=$mantri_approval";
            $whereCondipendingplan .= " AND tbl_project.mantri_approval=$mantri_approval";
        }
        if($divisional_approval!='' ){
            $whereCondi .= " AND p.division_committee_approval=$divisional_approval";
            $whereCondipendingplan .= " AND tbl_project.division_committee_approval=$divisional_approval";
        }

        $sql = "SELECT tbl_agency.agency_id,tbl_agency.agency_name,p.project_id,p.national_priority,p.cm_ghoshna,p.tender_published,p.loi_date,p.is_critical_project,tbl_agency.agency_role_id,p.project_budget_cost,p.budget_type,p.committee_approval,p.mantri_approval,p.dpr_status,p.dpr_amount,p.land_acquisition_req,p.land_acquisition_status,p.land_type,p.land_area,p.land_acquisition_amount,p.land_compensation_amount,p.technical_sanction,p.administrative_sanction,p.vender_onboard,p.loi_issued,p.agreement_signed,p.agreement_amount,p.work_order_issued,p.implementation_start,p.administrative_sanction_amount,p.technical_sanction_amount,p.cs_sanctioned_amount,p.mantri_sanctioned_amount,p.project_status,p.pro_group_type,p.project_category_id,p.project_approval_status,p.project_department_id,p.executing_agency_id,p.sfc_efc_psc_approvals,p.proposed_tentative_cost,p.sfc_efc_psc_sanctioned_amount,p.technical_evaluation,p.financial_evaluation,p.financial_sanction FROM `tbl_agency`
        LEFT JOIN tbl_project p ON p.project_department_id = tbl_agency.agency_id
        WHERE tbl_agency.agency_status=1 AND p.project_status=1 AND p.is_deleted=0 $whereCondi";
        

        $deptProArr = $this->CommonMdl->rawQueryObj($sql);

        $sqlFunding = " SELECT  COUNT(DISTINCT p.project_id) AS cnt, SUM(d.fund_sanctioned_amount) AS amt, d.agency_id, a.agency_role_id, COALESCE(a.agency_name, 'No Agency Mapped') AS agency_name FROM tbl_project p LEFT JOIN tbl_project_donar_agency_mapping d ON d.project_id = p.project_id AND d.agency_id > 0 LEFT JOIN tbl_agency a ON a.agency_id = d.agency_id WHERE p.project_status = 1 AND p.is_deleted = 0 $whereCondi GROUP BY d.agency_id ORDER BY amt DESC";

       // echo $sqlFunding;die;
        
        $fundingDataArr = $this->CommonMdl->rawQueryObj($sqlFunding);
       
        
        $fundingAgencyArr = [];
        $fundingAgencyArr['department_cnt'] = 0;
        $fundingAgencyArr['department'] = 0;
        // $fundingAgencyArr['donor_agency'] = array();
        $fundingAgencyArr['department_cnt']=0;
        $fundingAgencyArr['Other_fund'] = 0;
        $fundingAgencyArr['Other_cnt'] = 0;
        $fundingAgencyArr['simhastha_fund'] = 0;
        $fundingAgencyArr['simhastha_cnt'] = 0;
        if (!empty($fundingDataArr)) {
            foreach ($fundingDataArr as $fundData) {
                if ($fundData->agency_role_id == 4) {
                    $fundingAgencyArr['department'] += (float)$fundData->amt;
                    $fundingAgencyArr['department_cnt'] += $fundData->cnt;
                } else if($fundData->agency_name=='Simhastha Fund'){
                    $fundingAgencyArr['simhastha_fund'] += (float)$fundData->amt;
                    $fundingAgencyArr['simhastha_cnt'] += $fundData->cnt;
                    // $arr['agency_name'] = $fundData->agency_name;
                    // $arr['agency_id'] = $fundData->agency_id;
                    // $arr['agency_amount'] = (float)$fundData->amt;
                    // $arr['agency_cnt'] = $fundData->cnt;
                    // array_push($fundingAgencyArr['donor_agency'], $arr);
                }else if($fundData->agency_name!='No Agency Mapped'){
                    $fundingAgencyArr['Other_fund'] += (float)$fundData->amt;
                    $fundingAgencyArr['Other_cnt'] += $fundData->cnt;
                }
            }
        }
        
        $data['fundingAgencyArr'] = $fundingAgencyArr;

        $projectProgresspercentWise = $this->CommonMdl->rawQueryObj("SELECT  COUNT(CASE  WHEN physical_progress IS NULL OR physical_progress = 0 THEN 1  END) AS 'no_Progress',
        COUNT(CASE  WHEN physical_progress > 0 AND physical_progress <= 10 THEN 1  END) AS 'progress_1_10',
        COUNT(CASE WHEN physical_progress > 10 AND physical_progress <= 25 THEN 1  END) AS 'progress_11_25',
        COUNT(CASE WHEN physical_progress > 25 AND physical_progress <= 50 THEN 1 END) AS 'progress_26_50',
        COUNT(CASE WHEN physical_progress > 50 AND physical_progress <= 75 THEN 1  END) AS 'progress_51_75',
        COUNT(CASE  WHEN physical_progress > 75 AND physical_progress < 100 THEN 1 END) AS 'progress_76_99',
        COUNT(CASE WHEN physical_progress = 100 THEN 1 END) AS 'progress_100'
        FROM tbl_project as p WHERE p.project_status = 1 AND p.is_deleted=0 AND  p.work_order_issued=1 $whereCondi ");
        if(!empty($projectProgresspercentWise)){
            $data['projectProgresspercentWise'] = $projectProgresspercentWise[0];
        }else{
            $data['projectProgresspercentWise'] = [];
        }


        $projectNocCounttWise = $this->CommonMdl->rawQueryObj("SELECT
                COUNT(DISTINCT tbl_project_noc.project_id) AS total_projects_with_noc,
                COUNT(*) AS total_noc_created,
                SUM(CASE WHEN noc_status = 1 THEN 1 ELSE 0 END) AS total_noc_completed,
                SUM(CASE WHEN noc_status = 0 THEN 1 ELSE 0 END) AS total_noc_pending
            FROM tbl_project_noc JOIN tbl_project as p ON p.project_id = tbl_project_noc.project_id WHERE p.project_status = 1 AND p.is_deleted=0 $whereCondi ");
        if(!empty($projectNocCounttWise)){
            $data['projectNocCounttWise'] = $projectNocCounttWise[0];
        }else{
            $data['projectNocCounttWise'] = [];
        }

        $tenderPublishedArr = $this->CommonMdl->rawQueryObj("SELECT p.*,p.project_id as newProjectIDforall,t.tender_financial_sanction_amount ,a.agency_name AS department_name, c.cntCall, t.*,t.status as tenderStatus FROM tbl_project p LEFT JOIN (SELECT project_id, MAX(id) AS latest_id, COUNT(id) AS cntCall FROM tbl_project_add_new_call WHERE status = 0 GROUP BY project_id) c ON p.project_id = c.project_id LEFT JOIN tbl_project_add_new_call t ON t.id = c.latest_id LEFT JOIN tbl_agency a ON a.agency_id = p.project_department_id WHERE p.project_status = 1 AND p.is_deleted=0 $whereCondi ORDER BY c.cntCall DESC");


        $tenderDetailArr = [];
        $basicDetailsArr =[];

        $tenderDetailArr['total_tender_successful_yes'] = 0;
        $tenderDetailArr['total_tender_successful_no'] = 0;
        $tenderDetailArr['total_tender_successful_in_progress'] = 0;
        $tenderDetailArr['call_count'] = 0;

        $tenderDetailArr['tender_status_total_tenders'] = 0;
        $tenderDetailArr['tender_status_tender_pending'] = 0;
        $tenderDetailArr['tender_status_tender_successful']=0;

        $tenderDetailArr['tender_status_tender_ongoing']=0;
        $tenderDetailArr['tender_status_tender_firstCall']=0;
        $tenderDetailArr['tender_status_tender_secondCall']=0;
        $tenderDetailArr['tender_status_tender_ThirdCall']=0;
        $tenderDetailArr['tender_status_tender_fourthCall']=0;
        $tenderDetailArr['tender_status_tender_fifthCall']=0;
        $tenderDetailArr['tender_status_tender_sixCall']=0;
        $tenderDetailArr['tender_status_tender_failed']=0;

        $tenderDetailArr['technical_sanction_complete'] = 0;
        $tenderDetailArr['technical_sanction_pending'] = 0;
        
        $tenderDetailArr['administrative_sanction_complete']=0;
        $tenderDetailArr['administrative_sanction_pending']=0;

        $tenderDetailArr['technical_evaluation_complete'] = 0;
        $tenderDetailArr['technical_evaluation_pending'] = 0;

        $tenderDetailArr['financial_evaluation_complete'] = 0;
        $tenderDetailArr['financial_evaluation_pending'] = 0;

        $basicDetailsArr['technical_evaluation_completed']=0;
        $basicDetailsArr['technical_evaluation_pending']=0;
        $basicDetailsArr['technical_evaluation_not_updated']=0;
        $basicDetailsArr['financial_evaluation_completed']=0;
        $basicDetailsArr['financial_evaluation_pending']=0;
        $basicDetailsArr['financial_evaluation_pending_te_pendnig']=0;
        $basicDetailsArr['financial_evaluation_not_updated']=0;
        $basicDetailsArr['financial_sanction_completed']=0;
        $basicDetailsArr['financial_sanction_completed_amount']=0;
        $basicDetailsArr['financial_sanction_pending']=0;
        $basicDetailsArr['financial_sanction_pending_fe_pending']= 0;
        $basicDetailsArr['financial_sanction_pending_Te_pending']= 0;
        $basicDetailsArr['financial_sanction_not_updated']=0;

        if(!empty($tenderPublishedArr)){
                $i = 1;
            foreach ($tenderPublishedArr as $tenderPubData){
                if ($tenderPubData->technical_sanction == 1) { //yes
                    $tenderDetailArr['technical_sanction_complete'] += 1;
                } else if ($tenderPubData->technical_sanction == 2 && $tenderPubData->technical_sanction != NULL) { //no
                    $tenderDetailArr['technical_sanction_pending'] += 1;
                }

                if ($tenderPubData->administrative_sanction == 1) { //yes
                    $tenderDetailArr['administrative_sanction_complete'] += 1;
                } else if ($tenderPubData->administrative_sanction == 2 && $tenderPubData->administrative_sanction != NULL) { //no
                    $tenderDetailArr['administrative_sanction_pending'] += 1;
                }

                if ($tenderPubData->tender_published == 1) { //yes
                    $tenderDetailArr['tender_status_total_tenders'] += 1;
                } else if ($tenderPubData->tender_published == 0 || $tenderPubData->tender_published =='' || $tenderPubData->tender_published == NULL) { //no
                    $tenderDetailArr['tender_status_tender_pending'] += 1;
                }
                if($tenderPubData->tender_published == 1 && $tenderPubData->tender_successful == 1){
                    $tenderDetailArr['tender_status_tender_successful'] += 1;
                }
                
                if ($tenderPubData->technical_evaluation == 1) { //yes
                    $tenderDetailArr['technical_evaluation_complete'] += 1;
                } else if ($tenderPubData->technical_evaluation == 0 && $tenderPubData->technical_evaluation != NULL) { //no
                    $tenderDetailArr['technical_evaluation_pending'] += 1;
                }
                if ($tenderPubData->financial_evaluation == 1) { //yes
                    $tenderDetailArr['financial_evaluation_complete'] += 1;
                } else if ($tenderPubData->financial_evaluation == 0 && $tenderPubData->financial_evaluation != NULL) { //no
                    $tenderDetailArr['financial_evaluation_pending'] += 1;
                }

                if ($tenderPubData->tender_successful == 1) { // yes
                    $tenderDetailArr['total_tender_successful_yes'] += 1;
                } else if (($tenderPubData->tender_successful == 2 || $tenderPubData->tender_successful == 0) && $tenderPubData->tender_published == 1) { // no
                    $tenderDetailArr['tender_status_tender_ongoing'] +=1;
                    $tenderDetailArr['total_tender_successful_no'] += 1;
                } else if ($tenderPubData->tender_successful == 3) { // in progress
                    $tenderDetailArr['total_tender_successful_in_progress'] += 1;
                }
                
                if ($tenderPubData->cntCall == 1 && $tenderPubData->tender_successful == 2) { // in progress
                    $tenderDetailArr['tender_status_tender_firstCall'] += 1;
                }
                if ($tenderPubData->cntCall == 2 && $tenderPubData->tender_successful == 2) { // in progress
                    $tenderDetailArr['tender_status_tender_secondCall'] += 1;
                }
                if ($tenderPubData->cntCall == 3 && $tenderPubData->tender_successful == 2) { // in progress
                    $tenderDetailArr['tender_status_tender_ThirdCall'] += 1;
                }
                

                if ($tenderPubData->cntCall > 0 && $tenderPubData->tender_successful == 0) { // in progress
                    $tenderDetailArr['tender_status_tender_failed'] += 1;
                }

                if ($tenderPubData->technical_evaluation == 1 && $tenderPubData->cntCall > 0 ) {
                    $basicDetailsArr['technical_evaluation_completed'] = $basicDetailsArr['technical_evaluation_completed'] + 1;
                }
                if($tenderPubData->technical_evaluation == 0 &&  $tenderPubData->technical_evaluation !=NULL  && $tenderPubData->cntCall > 0){
                    $basicDetailsArr['technical_evaluation_pending'] = $basicDetailsArr['technical_evaluation_pending'] + 1;
                }
                if(($tenderPubData->technical_evaluation ==NULL || $tenderPubData->technical_evaluation ==null)  && $tenderPubData->cntCall > 0 ){
                    $basicDetailsArr['technical_evaluation_not_updated'] = $basicDetailsArr['technical_evaluation_not_updated'] + 1;
                }

                if($tenderPubData->financial_evaluation == 1  && $tenderPubData->cntCall > 0){
                    $basicDetailsArr['financial_evaluation_completed'] =  $basicDetailsArr['financial_evaluation_completed'] + 1;
                }

                if($tenderPubData->technical_evaluation == 1 &&  $tenderPubData->financial_evaluation == 0  &&  $tenderPubData->financial_evaluation !=NULL   && $tenderPubData->cntCall > 0){
                    $basicDetailsArr['financial_evaluation_pending']  = $basicDetailsArr['financial_evaluation_pending'] + 1;
                }

                if($tenderPubData->technical_evaluation == 0 &&  $tenderPubData->technical_evaluation !=NULL && $tenderPubData->financial_evaluation == 0  &&  $tenderPubData->financial_evaluation !=NULL   && $tenderPubData->cntCall > 0){
                    $basicDetailsArr['financial_evaluation_pending_te_pendnig']  = $basicDetailsArr['financial_evaluation_pending_te_pendnig'] + 1;
                }

                if(($tenderPubData->financial_evaluation == '' || $tenderPubData->financial_evaluation ==null)  && $tenderPubData->cntCall > 0 ){
                    $basicDetailsArr['financial_evaluation_not_updated'] = $basicDetailsArr['financial_evaluation_not_updated'] + 1;
                }

                if($tenderPubData->financial_sanction == 1  && $tenderPubData->cntCall > 0){
                    $basicDetailsArr['financial_sanction_completed'] = $basicDetailsArr['financial_sanction_completed'] + 1;
                    $basicDetailsArr['financial_sanction_completed_amount'] = $basicDetailsArr['financial_sanction_completed_amount'] + $tenderPubData->tender_financial_sanction_amount;
                }

                if($tenderPubData->technical_evaluation == 1  && $tenderPubData->financial_evaluation==1 && $tenderPubData->financial_sanction == 0  &&  $tenderPubData->financial_sanction !=NULL  && $tenderPubData->cntCall > 0  ){
                    $basicDetailsArr['financial_sanction_pending'] = $basicDetailsArr['financial_sanction_pending']  +1;
                }

                if($tenderPubData->technical_evaluation==1 && $tenderPubData->financial_evaluation == 0 && $tenderPubData->financial_evaluation !=null  && $tenderPubData->financial_sanction == 0  &&  $tenderPubData->financial_sanction !=NULL  && $tenderPubData->cntCall > 0  ){
                    $basicDetailsArr['financial_sanction_pending_fe_pending'] = $basicDetailsArr['financial_sanction_pending_fe_pending']  +1;
                }

                if($tenderPubData->technical_evaluation == 0 &&  $tenderPubData->technical_evaluation !=NULL && $tenderPubData->financial_evaluation == 0 && $tenderPubData->financial_evaluation !=null  && $tenderPubData->financial_sanction == 0  &&  $tenderPubData->financial_sanction !=NULL  && $tenderPubData->cntCall > 0  ){
                    $basicDetailsArr['financial_sanction_pending_Te_pending'] = $basicDetailsArr['financial_sanction_pending_Te_pending']  +1;
                }

                if(($tenderPubData->financial_sanction == '' || $tenderPubData->financial_sanction ==null ) && $tenderPubData->cntCall > 0  ){
                    $basicDetailsArr['financial_sanction_not_updated'] = $basicDetailsArr['financial_sanction_not_updated'] + 1;
                }
            }
        }
       
        $basicDetailsArr['total_critical_project'] = 0;
        

        $ProjectApprovalArr = [];
        $ProjectApprovalArr['cs_committee_completed_cnt'] = 0;
        $ProjectApprovalArr['cs_committee_completed_amt'] = 0;
        $ProjectApprovalArr['cs_committee_pending_cnt'] = 0;
        $ProjectApprovalArr['cs_committee_not_required_cnt'] = 0;
        $ProjectApprovalArr['cs_committee_not_updated_cnt'] = 0;


        $ProjectApprovalArr['sfc_efc_psc_completed_cnt'] = 0;
        $ProjectApprovalArr['sfc_efc_psc_completed_amt'] = 0;
        $ProjectApprovalArr['sfc_efc_psc_pending_cnt'] = 0;
        $ProjectApprovalArr['sfc_efc_psc_not_required_cnt'] = 0;
        $ProjectApprovalArr['sfc_efc_psc_not_updated_cnt'] = 0;

        $ProjectApprovalArr['mantri_completed_cnt'] = 0;
        $ProjectApprovalArr['mantri_completed_amt'] = 0;
        $ProjectApprovalArr['mantri_pending_cnt'] = 0;
        $ProjectApprovalArr['mantri_not_required_cnt'] = 0;
        $ProjectApprovalArr['mantri_not_updated_cnt'] = 0;

        $detailedProjectReportArr = [];
        $detailedProjectReportArr['under_preparation'] = 0;
        $detailedProjectReportArr['prepared'] = 0;
        $detailedProjectReportArr['tendor_without_dpr'] = 0;
        $detailedProjectReportArr['dpr_not_required'] = 0;

        //Land Acquisition Details
        $landAcquisitionArr = [];
        $landAcquisitionArr['land_acquisition_required_yes'] = 0;
        $landAcquisitionArr['land_acquisition_required_no'] = 0;
        //end Land Acquisition Details

        // Land Acquisition Status
        $landAcquisitionArr['land_acquisition_status_started'] = 0;
        $landAcquisitionArr['land_acquisition_status_to_be_started'] = 0;
        $landAcquisitionArr['land_acquisition_status_pending_for_approval'] = 0;
        //end Land Acquisition Status

        //Land Acquisition Type
        $landAcquisitionArr['land_acquisition_type_public'] = 0;
        $landAcquisitionArr['land_acquisition_type_private'] = 0;
        $landAcquisitionArr['land_acquisition_type_both'] = 0;
        //end Land Acquisition Type

        //Total Land Acquisition Area/Amount
        $landAcquisitionArr['land_acquisition_area_area'] = 0;
        $landAcquisitionArr['land_acquisition_area_amt'] = 0;
        $landAcquisitionArr['land_acquisition_area_compensation_amt'] = 0;
        //end Total Land Acquisition Area/Amount

        $techAdministrativeApprovalArr = [];
        $techAdministrativeApprovalArr['technical_sanction_completed_cnt'] = 0;
        $techAdministrativeApprovalArr['technical_sanction_completed_amt'] = 0;
        $techAdministrativeApprovalArr['technical_sanction_pending'] = 0;
        $techAdministrativeApprovalArr['technical_sanction_pending_dpr']=0;
        $techAdministrativeApprovalArr['technical_sanction_not_required'] = 0;
        $techAdministrativeApprovalArr['technical_sanction_not_updated'] = 0;

        $techAdministrativeApprovalArr['administrative_sanction_completed_cnt'] = 0;
        $techAdministrativeApprovalArr['administrative_sanction_completed_amt'] = 0;
        $techAdministrativeApprovalArr['administrative_sanction_pending'] = 0;
        $techAdministrativeApprovalArr['administrative_sanction_no_required'] = 0;
        $techAdministrativeApprovalArr['administrative_sanction_not_updated'] = 0;
        $workProcessArr = [];
        $workProcessArr['vender_on_board_yes'] = 0;
        $workProcessArr['vender_on_board_no'] = 0;
        $workProcessArr['vender_not_updated'] =0;
        $workProcessArr['loi_issued_yes'] = 0;
        $workProcessArr['loi_issued_awaiting'] = 0;
        $workProcessArr['loi_not_updated'] =0;
        $workProcessArr['vendor_onboarded'] = 0;
        $workProcessArr['agreement_signed_yes'] = 0;
        $workProcessArr['agreement_signed_awaiting'] = 0;
        $workProcessArr['agreement_amount'] = 0;
        $workProcessArr['agreement_signed_awaiting_amount'] = 0;
        $workProcessArr['agreement_not_updated_amount'] = 0;
        $workProcessArr['agreement_not_updated']=0;
        $workProcessArr['work_order_issued_yes'] = 0;
        $workProcessArr['work_order_issued_awaiting'] = 0;
        $workProcessArr['work_order_not_updated']=0;

        $workProcessArr['implementation_yes'] = 0;
        $workProcessArr['implementation_awaiting'] = 0;
        $basicDetailsArr['total_sanctioned_cost'] = 0;
        $basicDetailsArr['total_sanctioned_Outlay'] = 0;
        $basicDetailsArr['total_project_cost']=0;
        $basicDetailsArr['critical_projects'] = 0;
        $basicDetailsArr['critical_projects_cost']=0;

        $basicDetailsArr['dpr_pending']=0;
        $basicDetailsArr['dpr_completed']=0;
        $basicDetailsArr['dpr_amount'] =0;
        $basicDetailsArr['tender_without_dpr']=0;
        $basicDetailsArr['dpr_not_required']=0;
        $basicDetailsArr['dpr_not_updated']=0;

        $basicDetailsArr['simhasth_fund_project']=0;
        $basicDetailsArr['simhasth_fund_amount']=0;
        $basicDetailsArr['departments_fund_project']=0;
        $basicDetailsArr['departments_fund_amount']=0;
        $basicDetailsArr['fund_agency_not_updated_project'] = 0;
        $basicDetailsArr['fund_agency_not_updated_amount']=0;

        $basicDetailsArr['cm__announcement_projects'] = 0;
        $basicDetailsArr['national_priority_projects']=0;
      
        if (!empty($deptProArr)) {
            foreach ($deptProArr as $deptProData){
                $basicDetailsArr['total_department'][$deptProData->agency_id] = $deptProData->agency_id;
                $basicDetailsArr['total_executing_agency'][$deptProData->executing_agency_id] = $deptProData->executing_agency_id;
                if($deptProData->budget_type!='' && $deptProData->budget_type!=null){
                    $budgetHeads = explode(',',$deptProData->budget_type);
                    $projCostCheck = 0;
                    if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                        $projCostCheck =$deptProData->mantri_sanctioned_amount;
                    }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){
                        $projCostCheck =$deptProData->cs_sanctioned_amount;
                    }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                        $projCostCheck =$deptProData->proposed_tentative_cost;
                    }
                    if(!empty($budgetHeads) && in_array('223',$budgetHeads)){
                        $basicDetailsArr['simhasth_fund_project'] += 1;
                        $basicDetailsArr['simhasth_fund_amount'] = $basicDetailsArr['simhasth_fund_amount'] +(Int) $projCostCheck;
                    }else{
                        $basicDetailsArr['departments_fund_project'] += 1;
                        $basicDetailsArr['departments_fund_amount'] = $basicDetailsArr['departments_fund_amount'] +(Int) $projCostCheck;
                    }
                }
                if($deptProData->budget_type=='' || $deptProData->budget_type==null){
                    $projCostCheck = 0;
                    if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                        $projCostCheck =$deptProData->mantri_sanctioned_amount;
                    }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){
                        $projCostCheck =$deptProData->cs_sanctioned_amount;
                    }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                        $projCostCheck =$deptProData->proposed_tentative_cost;
                    }
                    $basicDetailsArr['fund_agency_not_updated_project'] += 1;
                    $basicDetailsArr['fund_agency_not_updated_amount'] = $basicDetailsArr['fund_agency_not_updated_amount'] +(Int) $projCostCheck;
                }


                if($deptProData->is_critical_project==1){
                    $projCostCheck = 0;
                    if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                        $projCostCheck =$deptProData->mantri_sanctioned_amount;
                    }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){
                        $projCostCheck =$deptProData->cs_sanctioned_amount;
                    }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                        $projCostCheck =$deptProData->proposed_tentative_cost;
                    }
                    $basicDetailsArr['critical_projects'] += 1;
                    $basicDetailsArr['critical_projects_cost'] = $basicDetailsArr['critical_projects_cost'] +(Int) $projCostCheck;
                }


                if ($deptProData->cm_ghoshna == 1) {
                    $basicDetailsArr['cm__announcement_projects'] += 1;
                }
                if ($deptProData->national_priority == 1) {
                    $basicDetailsArr['national_priority_projects'] += 1;
                }


                




                if ($deptProData->agency_role_id == 4) {
                    $basicDetailsArr['total_executing_departments'][$deptProData->agency_id] = $deptProData->agency_id;
                }
                if ($deptProData->project_approval_status == 1) {
                        $basicDetailsArr['total_sanctioned_project'][$deptProData->project_id] = $deptProData->project_id;
                        if ($deptProData->pro_group_type == 1 || $deptProData->pro_group_type == 0) {

                            $basicDetailsArr['total_sanctioned_cost'] = $basicDetailsArr['total_sanctioned_cost'] + (Int)$deptProData->mantri_sanctioned_amount;

                            $basicDetailsArr['total_sanctioned_Outlay'] = $basicDetailsArr['total_sanctioned_Outlay'] + (Int)$deptProData->mantri_sanctioned_amount;
                        }
                }
                

                if (!empty($deptProData)) {

                        $basicDetailsArr['total_project'][$deptProData->project_id] = $deptProData->project_id;

                        $projCostCheck = 0;
                        if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                            $projCostCheck =$deptProData->mantri_sanctioned_amount;
                        }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){
                            $projCostCheck =$deptProData->cs_sanctioned_amount;
                        }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                            $projCostCheck =$deptProData->proposed_tentative_cost;
                        }
                        $basicDetailsArr['total_project_cost'] = $basicDetailsArr['total_project_cost'] +(Int) $projCostCheck;
                }


                if ($deptProData->dpr_status == 2) {
                        $basicDetailsArr['dpr_completed'] += 1; 
                        $basicDetailsArr['dpr_amount'] = $basicDetailsArr['dpr_amount'] + $deptProData->dpr_amount;
                       
                }

                if ($deptProData->dpr_status == 1) {

                        $basicDetailsArr['dpr_pending'] += 1;
                }
                if( $deptProData->dpr_status == 3){
                    $basicDetailsArr['tender_without_dpr'] += 1;
                }
                if( $deptProData->dpr_status == 4){
                    $basicDetailsArr['dpr_not_required'] += 1;
                }
                if( $deptProData->dpr_status == '' || $deptProData->dpr_status == null || $deptProData->dpr_status == 0){
                    $basicDetailsArr['dpr_not_updated'] += 1;
                }

                if ($deptProData->loi_issued == 1) {
                        $basicDetailsArr['total_loi_issued'][$deptProData->project_id] = $deptProData->project_id;
                    }

                if ($deptProData->is_critical_project == 1) {
                    $basicDetailsArr['total_critical_project'] += 1;
                }
                
                $budgetTypes = [];

               
                if ($deptProData->committee_approval == 1) { //completed
                    $ProjectApprovalArr['cs_committee_completed_cnt'] += 1;
                    if ($deptProData->pro_group_type != 2) {
                        $ProjectApprovalArr['cs_committee_completed_amt'] += (float)$deptProData->cs_sanctioned_amount;
                    }
                } else if ($deptProData->committee_approval == 2) { //pending
                    $ProjectApprovalArr['cs_committee_pending_cnt'] += 1;
                } else if ($deptProData->committee_approval == 3) { //not required
                    $ProjectApprovalArr['cs_committee_not_required_cnt'] += 1;
                } else if ($deptProData->committee_approval == '' || $deptProData->committee_approval ==null  || $deptProData->committee_approval ==0) { //not updated
                    $ProjectApprovalArr['cs_committee_not_updated_cnt'] += 1;
                }



                 if ($deptProData->sfc_efc_psc_approvals == 1) { //completed
                    $ProjectApprovalArr['sfc_efc_psc_completed_cnt'] += 1;
                    
                    if ($deptProData->pro_group_type != 2) {
                        $ProjectApprovalArr['sfc_efc_psc_completed_amt'] += (float)$deptProData->sfc_efc_psc_sanctioned_amount;
                    }
                } else if ($deptProData->sfc_efc_psc_approvals == 2) { //pending
                    $ProjectApprovalArr['sfc_efc_psc_pending_cnt'] += 1;
                } else if ($deptProData->sfc_efc_psc_approvals == 3) { //not required
                    $ProjectApprovalArr['sfc_efc_psc_not_required_cnt'] += 1;
                } else if ($deptProData->sfc_efc_psc_approvals == '' || $deptProData->sfc_efc_psc_approvals == null || $deptProData->sfc_efc_psc_approvals == 0) { //not updated
                    $ProjectApprovalArr['sfc_efc_psc_not_updated_cnt'] += 1;
                }
                //end CS Committee Approval

                //Mantri Parishad Samiti Approval
                if ($deptProData->mantri_approval == 1) { //completed
                    $ProjectApprovalArr['mantri_completed_cnt'] += 1;
                    if ($deptProData->pro_group_type != 2) {
                        $ProjectApprovalArr['mantri_completed_amt'] += (float)$deptProData->mantri_sanctioned_amount;
                    }
                } else if ($deptProData->mantri_approval == 2) { //pending
                    $ProjectApprovalArr['mantri_pending_cnt'] += 1;
                } else if ($deptProData->mantri_approval == 3) { //not required
                    $ProjectApprovalArr['mantri_not_required_cnt'] += 1;
                } else if ($deptProData->mantri_approval == '' || $deptProData->mantri_approval == null  || $deptProData->mantri_approval == 0) { //not updated
                    $ProjectApprovalArr['mantri_not_updated_cnt'] += 1;
                }
                

                if ($deptProData->dpr_status == 1) { //under_preparation
                    $detailedProjectReportArr['under_preparation'] += 1;
                } else if ($deptProData->dpr_status == 2) { //prepared
                    $detailedProjectReportArr['prepared'] += 1;
                }
                if ($deptProData->dpr_status == 3) { //tendor_without_dpr
                    $detailedProjectReportArr['tendor_without_dpr'] += 1;
                }
                if ($deptProData->dpr_status == 4) { //dpr_not_required
                    $detailedProjectReportArr['dpr_not_required'] += 1;
                }

                //end Detailed Project Report (DPR)

                //Land Acquisition Details
                if ($deptProData->land_acquisition_req == 1) { //yes
                    $landAcquisitionArr['land_acquisition_required_yes'] += 1;
                } else if ($deptProData->land_acquisition_req == 0 && $deptProData->land_acquisition_req != NULL) { //no
                    $landAcquisitionArr['land_acquisition_required_no'] += 1;
                }
                //end Land Acquisition Details

                // Land Acquisition Status
                if ($deptProData->land_acquisition_status == 1) { //started
                    $landAcquisitionArr['land_acquisition_status_started'] += 1;
                } else if ($deptProData->land_acquisition_status == 2) { //to_be_started
                    $landAcquisitionArr['land_acquisition_status_to_be_started'] += 1;
                } else if ($deptProData->land_acquisition_status == 3) { //pending_for_approval
                    $landAcquisitionArr['land_acquisition_status_pending_for_approval'] += 1;
                }
                //end Land Acquisition Status

                //Land Acquisition Type
                if ($deptProData->land_type == 1) { //public
                    $landAcquisitionArr['land_acquisition_type_public'] += 1;
                } else if ($deptProData->land_type == 2) { //private
                    $landAcquisitionArr['land_acquisition_type_private'] += 1;
                } else if ($deptProData->land_type == 3) { //both
                    $landAcquisitionArr['land_acquisition_type_both'] += 1;
                }

                //end Land Acquisition Type
                //Total Land Acquisition Area/Amount
                $landAcquisitionArr['land_acquisition_area_area'] += (float)$deptProData->land_area;
                $landAcquisitionArr['land_acquisition_area_amt'] += (float)$deptProData->land_acquisition_amount;
                $landAcquisitionArr['land_acquisition_area_compensation_amt'] += (float)$deptProData->land_compensation_amount;
                //end Total Land Acquisition Area/Amount
                //Technical/Administrative Approval


                //Technical Sanction
                if ($deptProData->technical_sanction == 1 ) { //completed
                    $techAdministrativeApprovalArr['technical_sanction_completed_cnt'] += 1;
                    $techAdministrativeApprovalArr['technical_sanction_completed_amt'] += (float)$deptProData->technical_sanction_amount;

                } else if ( $deptProData->technical_sanction == 2  && $deptProData->dpr_status==2 ) { // || $deptProData->technical_sanction == null ) && $deptProData->dpr_status==2 pending and dpr done

                    $techAdministrativeApprovalArr['technical_sanction_pending'] += 1;

                } else if ( $deptProData->technical_sanction == 2 && ($deptProData->dpr_status==1 || $deptProData->dpr_status==null || $deptProData->dpr_status=='')) { // || $deptProData->technical_sanction == null ) && $deptProData->dpr_status==2 pending and dpr done

                    $techAdministrativeApprovalArr['technical_sanction_pending_dpr'] += 1;

                }  else if ($deptProData->technical_sanction == 3) { //not required
                    $techAdministrativeApprovalArr['technical_sanction_not_required'] += 1;
                    
                } else if ($deptProData->technical_sanction == ''|| $deptProData->technical_sanction == null || $deptProData->technical_sanction == 0) { //not required
                    $techAdministrativeApprovalArr['technical_sanction_not_updated'] += 1;
                }

                //end Technical Sanction


                //Administrative Sanction
                if ($deptProData->administrative_sanction == 1) { //completed
                    $techAdministrativeApprovalArr['administrative_sanction_completed_cnt'] += 1;
                    $techAdministrativeApprovalArr['administrative_sanction_completed_amt'] += (float)$deptProData->administrative_sanction_amount;
                } else if ($deptProData->administrative_sanction == 2) { //pending
                    $techAdministrativeApprovalArr['administrative_sanction_pending'] += 1;
                } else if ($deptProData->administrative_sanction == 3) { //not required
                    $techAdministrativeApprovalArr['administrative_sanction_no_required'] += 1;
                } else if ($deptProData->administrative_sanction== '' || $deptProData->administrative_sanction == null || $deptProData->administrative_sanction == 0) { //not required
                    $techAdministrativeApprovalArr['administrative_sanction_not_updated'] += 1;
                }
                //end Administrative Sanction
                //end Technical/Administrative Approval
                //Work Process
                //Vender On Boarded
                if ($deptProData->vender_onboard == 1) {
                    $workProcessArr['vender_on_board_yes'] += 1;
                } elseif ($deptProData->vender_onboard == 0 && $deptProData->vender_onboard != NULL) {
                    $workProcessArr['vender_on_board_no'] += 1;
                } elseif ($deptProData->vender_onboard== NULL) {
                    $workProcessArr['vender_not_updated'] += 1;
                }
                //end Vender On Boarded

                
                
                if ( $deptProData->loi_issued == 1) {
                    $workProcessArr['loi_issued_yes'] += 1;
                } else if ( $deptProData->loi_issued == 0 && $deptProData->loi_issued != NULL && $deptProData->loi_issued != '') {
                    $workProcessArr['loi_issued_awaiting'] += 1;
                }else   if ( ($deptProData->loi_issued == NULL || $deptProData->loi_issued == '')) {
                    $workProcessArr['loi_not_updated'] += 1;
                }
                if($deptProData->vender_onboard==1){
                    $workProcessArr['vendor_onboarded'] +=1;
                }
                //end LOI Issued

                //Agreement Signed
                if ($deptProData->agreement_signed == 1) {
                    $workProcessArr['agreement_signed_yes'] += 1;
                     $workProcessArr['agreement_amount'] += (float)$deptProData->agreement_amount;

                } else if ($deptProData->agreement_signed == 0 && $deptProData->agreement_signed != NULL) {
                    $workProcessArr['agreement_signed_awaiting'] += 1;
                    $workProcessArr['agreement_signed_awaiting_amount'] += (float)$deptProData->proposed_tentative_cost;

                }
                 else if ($deptProData->agreement_signed == NULL) {
                    $workProcessArr['agreement_not_updated'] += 1;
                   $workProcessArr['agreement_not_updated_amount'] += (float)$deptProData->proposed_tentative_cost;

                }
                //end Agreement Signed
                //Agreement Amount (In Cr.​)
                //emd Agreement Amount (In Cr.​)

                //Work Order Issued
                if ($deptProData->work_order_issued == 1) {
                    $workProcessArr['work_order_issued_yes'] += 1;
                } else if ($deptProData->work_order_issued == 0 && $deptProData->work_order_issued != NULL) {
                    $workProcessArr['work_order_issued_awaiting'] += 1;
                } else if ($deptProData->work_order_issued == NULL) {
                    $workProcessArr['work_order_not_updated'] += 1;
                }
                //end Work Order Issued
                //Implementation
                if ($deptProData->implementation_start == 1) {
                    $workProcessArr['implementation_yes'] += 1;
                } else if ($deptProData->implementation_start == 0 || $deptProData->implementation_start == '' || $deptProData->implementation_start == NULL) {
                    $workProcessArr['implementation_awaiting'] += 1;
                }
            }
        }

        
        $data['basicDetails'] = $basicDetailsArr;
        $data['fundingAgency'] = $fundingAgencyArr;
        $data['ProjectApproval'] = $ProjectApprovalArr;
        $data['detailedProjectReport'] = $detailedProjectReportArr;
        $data['landAcquisition'] = $landAcquisitionArr;
        $data['techAdministrativeApproval'] = $techAdministrativeApprovalArr;
        $data['tenderDetail'] = $tenderDetailArr;
        $data['tenderPublished'] = $tenderPublishedArr;
        $data['workProcess'] = $workProcessArr;
               
        $filterView = $this->load->view('ajax/CmDashboardAjaxView',$data,true);
        $res =  array('filterView'=>$filterView);
        echo json_encode($res);
        exit;
    }


    public function fundingAgenciesData(){
        $data = array();
        $department_id = $this->input->post('department_id') ?? [];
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
        $divisional_approval  = $this->input->post('divisional_approval');

        if ($start_date != '') {
            $start_date = date('Y-m-d', strtotime($start_date));
        }
        if ($end_date != '') {
            $end_date = date('Y-m-d', strtotime($end_date));
        }

        $sql = "SELECT project_department_id,SUM(mantri_sanctioned_amount) AS total_amount FROM tbl_project WHERE project_status = 1 GROUP BY project_department_id";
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

        if($switchValue!='' && $switchValue==223){
            $whereCondi .= " AND FIND_IN_SET(223, tbl_project.budget_type) ";
        }
        if($switchValue!='' && $switchValue==0){
            $whereCondi .= " AND NOT FIND_IN_SET(223, tbl_project.budget_type) ";
        }


        if($whichpopup=='otherAgency'){
            $whereCondi .= " AND (FIND_IN_SET(224, tbl_project.budget_type) OR FIND_IN_SET(228, tbl_project.budget_type) OR FIND_IN_SET(230, tbl_project.budget_type) OR FIND_IN_SET(231, tbl_project.budget_type) )";
        }

        if($committee_approval!='' ){
            $whereCondi .= " AND tbl_project.committee_approval=$committee_approval";
        
        }
        if($mantri_approval!='' ){
            $whereCondi .= " AND tbl_project.mantri_approval=$mantri_approval";
        
        }
        if($divisional_approval!='' ){
            $whereCondi .= " AND tbl_project.division_committee_approval=$divisional_approval";
        
        }
       
        $sqlFunding = "SELECT tbl_project_donar_agency_mapping.fund_sanctioned_amount,tbl_project.*, tbl_project.project_title, tbl_project_donar_agency_mapping.agency_id, tbl_agency.agency_role_id, tbl_agency.agency_name
			FROM `tbl_project_donar_agency_mapping` 
			LEFT JOIN tbl_project  ON tbl_project.project_id = tbl_project_donar_agency_mapping.project_id 
			LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_project_donar_agency_mapping.agency_id 
			WHERE tbl_project.project_status = 1 AND tbl_project.is_deleted = 0  $whereCondi ";
        
                
        $data = [];
        $data['deptProArr'] = $this->CommonMdl->rawQueryObj($sqlFunding);
        
        // print_data($whichpopup);            
        $data['whichpopup'] = $whichpopup;
        $data['agencyid'] = $agency_id;
        $data['categoryId'] = $project_category_id;
        $data['deptAmtkeyValArr'] = $deptAmounts;
        
        $htmlReporting = $this->load->view('dashboard/popupModal/other_funding_agency', $data, TRUE);
        echo $htmlReporting;
    }


    public function physicalDataPopUP(){

        $data = array();
        $department_id = $this->input->post('department_id') ?? [];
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
        $divisional_approval  = $this->input->post('divisional_approval');
       

        $sql = "SELECT project_department_id,SUM(mantri_sanctioned_amount) AS total_amount FROM tbl_project WHERE project_status = 1 GROUP BY project_department_id";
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
        if ($is_critical != '') {
            $whereCondi .= " AND tbl_project.is_critical_project='$is_critical'";
        }
       
        if ($project_category_id != '') {
            $whereCondi .= " AND tbl_project.project_category_id='$project_category_id'";
        }
        if($switchValue!='' && $switchValue==223){
            $whereCondi .= " AND FIND_IN_SET(223, tbl_project.budget_type) ";
        }
        if($switchValue!='' && $switchValue==0){
            $whereCondi .= " AND NOT FIND_IN_SET(223, tbl_project.budget_type) ";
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

        if($committee_approval!='' ){
            $whereCondi .= " AND tbl_project.committee_approval=$committee_approval";
        }
        if($mantri_approval!='' ){
            $whereCondi .= " AND tbl_project.mantri_approval=$mantri_approval";
        }
        if($divisional_approval!='' ){
            $whereCondi .= " AND tbl_project.division_committee_approval=$divisional_approval";
        }

        // COUNT(CASE  WHEN physical_progress > 0 AND physical_progress <= 10 THEN 1  END) AS 'progress_1_10',
        // COUNT(CASE WHEN physical_progress > 10 AND physical_progress <= 25 THEN 1  END) AS 'progress_11_25',
        // COUNT(CASE WHEN physical_progress > 25 AND physical_progress <= 50 THEN 1 END) AS 'progress_26_50',
        // COUNT(CASE WHEN physical_progress > 50 AND physical_progress <= 75 THEN 1  END) AS 'progress_51_75',
        // COUNT(CASE  WHEN physical_progress > 75 AND physical_progress < 100 THEN 1 END) AS 'progress_76_99',

        if ($whichpopup == 'not_started') {
            $whereCondi .= " AND (tbl_project.physical_progress='' OR tbl_project.physical_progress=0 OR tbl_project.physical_progress IS NULL)";
        }

        if ($whichpopup == 'stated_1_10') {
            $whereCondi .= " AND tbl_project.physical_progress > 0 AND tbl_project.physical_progress <= 10";
        }

        if ($whichpopup == 'stated_11_24') {
            $whereCondi .= " AND tbl_project.physical_progress > 10 AND tbl_project.physical_progress <= 25";
        }

        if ($whichpopup == 'stated_26_50') {
            $whereCondi .= " AND tbl_project.physical_progress > 25 AND tbl_project.physical_progress <= 50";
        }

        if ($whichpopup == 'stated_51_75') {
            $whereCondi .= " AND tbl_project.physical_progress > 50 AND tbl_project.physical_progress <= 75";
        }

        if ($whichpopup == 'stated_76_99') {
            $whereCondi .= " AND tbl_project.physical_progress > 75 AND tbl_project.physical_progress < 100 ";
        }

        if ($whichpopup == 'completed') {
            $whereCondi .= " AND tbl_project.physical_progress=100 ";
        }

        $sql = "SELECT tbl_project.* FROM tbl_project  WHERE tbl_project.project_status = 1 AND tbl_project.is_deleted=0 AND  tbl_project.vender_onboard=1 $whereCondi ";
       
        $data = [];
        $data['deptProArr'] = $this->CommonMdl->rawQueryObj($sql);

        $data['whichpopup'] = $whichpopup;
        $data['categoryId'] = $project_category_id;
        $data['deptAmtkeyValArr'] = $deptAmounts;
        
        $htmlReporting = $this->load->view('dashboard/popupModal/physical_progress_tbl', $data, TRUE);
        echo $htmlReporting;
        
    }

    public function newCMDashboard(){ 
          unset($_SESSION['SEP_CASE']);
        unset($_SESSION['filter_project_id']);
       // print_r($_SESSION);
        $data['dpt_progress'] = array();
        $user_id = $this->session->userdata('cv_user_id');

        $data['department_list'] = $this->CommonMdl->getUsersDepartment();

        $data['project_list'] = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
        $data['district_list'] = $this->CommonMdl->getProjectDistrictList();
      
        
        return $this->load->view('cm_dashboard/newCMDashboard',$data);
    }

    public function newCMDashboardAjax(){ 
        unset($_SESSION['SEP_CASE']);
        unset($_SESSION['filter_project_id']);
        $data['dpt_progress'] = array();
        $kmlFIlesData=array();
        $user_id = $this->session->userdata('cv_user_id');

       
        $projectListArr = $this->CommonMdl->rawQueryObj("SELECT tbl_project.project_category_id FROM tbl_project WHERE tbl_project.project_status=1 AND tbl_project.is_deleted=0 ");
        
        $categoryIdArr = [];
        if (!empty($projectListArr)) {
            foreach ($projectListArr as $key => $project) {
                if ($project->project_category_id > 0) {
                    $categoryIdArr[] = $project->project_category_id;
                }
            }
        }
       
        $projectCategoryArr = [];
        $cateIds = '';
        $whereCate = '';
        $CategoryListArr = [];
        
        if (!empty($categoryIdArr)) {
            $categoryIduqiArr = array_unique($categoryIdArr);
            $cateIds = implode(',', $categoryIduqiArr);
            $whereCate .= " AND project_category_id IN ($cateIds)";
            $sqlCate = "SELECT * FROM `tbl_project_category` WHERE `category_status` = 1 AND `category_delete_status` = 'no' $whereCate";
            $CategoryListArr = $this->CommonMdl->rawQueryObj($sqlCate);
            if (!empty($CategoryListArr)) {
                foreach ($CategoryListArr as $deptData) {
                    $projectCategoryArr[$deptData->project_category_id] = $deptData->category_name;
                }
            }
        }
        $data['projectCategoryArr'] = $projectCategoryArr;
        $data['CategoryListArr'] = $CategoryListArr;
        $data['activityStatusData'] = array();
        ## unset filtered project id from session here
        $_SESSION['filter_project_id'] = '';
        unset($_SESSION['filter_project_id']);
        $map_agency_id = 232;
        $is_filterApplied = 1;

        $district_id = $this->input->post('district_id');
        $department_id = $this->input->post('department_id');
        $agency_id = $this->input->post('agency_id');
        $project_id = $this->input->post('project_id');
        $project_category = $this->input->post('project_category');
        $is_critical = $this->input->post('is_critical');
        $switchValue = $this->input->post('switchValue');
        $user_id = $this->session->userdata('cv_user_id');
        $committee_approval = $this->input->post('committee_approval');
        $mantri_approval = $this->input->post('mantri_approval');
        $divisional_approval = $this->input->post('divisional_approval');

        if($district_id=='' && $department_id=='' && $agency_id=='' && $project_id=='' && $project_category=='' && $is_critical=='' && $switchValue=='' ){
            $is_filterApplied = 0;
        }
        $whereCondi = ' AND p.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $user_id . ' AND allowed_status = 1) ';
        $whereCondi .= ' AND p.project_status=1 AND p.is_deleted=0';
        $whereCondipendingplan = ' AND tbl_project.project_status=1 AND tbl_project.is_deleted=0 AND tbl_project.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $user_id . ' AND allowed_status = 1) ';
        
        $whereCondiTender = '';
		$whereCondisubtenderTender = '';
       if (!empty($district_id)) {
            $id_array = is_array($district_id) ? $district_id : explode(',', $district_id);
            $clean_ids = array_map('intval', $id_array);
            $clean_ids = array_filter($clean_ids);
            if (!empty($clean_ids)) {
                $ids_string = implode(',', $clean_ids);               
                $whereCondi .= " AND p.project_districts_id IN ($ids_string)";
                $whereCondipendingplan .= " AND tbl_project.project_districts_id IN ($ids_string)";
            }
        }
      

        // --- Department Filter ---
           if (!empty($department_id)) {
                $dept_array = is_array($department_id) ? $department_id : explode(',', $department_id);
                $clean_dept_ids = array_map('intval', $dept_array);
                $clean_dept_ids = array_filter($clean_dept_ids);
                if (!empty($clean_dept_ids)) {
                    $dept_ids_string = implode(',', $clean_dept_ids);
                    $whereCondi .= " AND (p.project_department_id IN ($dept_ids_string) OR p.executing_agency_id IN ($dept_ids_string))";
                    $whereCondipendingplan .= " AND tbl_project.project_department_id IN ($dept_ids_string)";
                }
            }
          
            // --- Agency Filter ---
            if (!empty($agency_id)) {
                $agency_array = is_array($agency_id) ? $agency_id : explode(',', $agency_id);
                $clean_agency_ids = array_map('intval', $agency_array);
                $clean_agency_ids = array_filter($clean_agency_ids);
                if (!empty($clean_agency_ids)) {
                    $agency_ids_string = implode(',', $clean_agency_ids);
                    $whereCondi .= " AND p.executing_agency_id IN ($agency_ids_string)";
                    $whereCondipendingplan .= " AND tbl_project.executing_agency_id IN ($agency_ids_string)";
                }
            }

            // --- Project Filter ---
            if (!empty($project_id)) {
                $proj_array = is_array($project_id) ? $project_id : explode(',', $project_id); 
                $clean_proj_ids = array_map('intval', $proj_array);
                $clean_proj_ids = array_filter($clean_proj_ids);
                if (!empty($clean_proj_ids)) {
                    $proj_ids_string = implode(',', $clean_proj_ids);
                    $whereCondi .= " AND p.project_id IN ($proj_ids_string)";
                    $whereCondipendingplan .= " AND tbl_project.project_id IN ($proj_ids_string)";
                }
            }


            if ($is_critical != '') {
                $whereCondi .= " AND p.is_critical_project=$is_critical";
                $whereCondipendingplan .= " AND tbl_project.is_critical_project=$is_critical";
            }

            if($committee_approval!='' ){
                $whereCondi .= " AND p.committee_approval=$committee_approval";
                $whereCondipendingplan .= " AND tbl_project.committee_approval=$committee_approval";
            }
            if($mantri_approval!='' ){
                $whereCondi .= " AND p.mantri_approval=$mantri_approval";
                $whereCondipendingplan .= " AND tbl_project.mantri_approval=$mantri_approval";
            }
            if($divisional_approval!='' ){
                $whereCondi .= " AND p.division_committee_approval=$divisional_approval";
                $whereCondipendingplan .= " AND tbl_project.division_committee_approval=$divisional_approval";
            }
        
            if ($project_category != '') {
                $whereCondi .= " AND p.project_category_id=$project_category";
                $whereCondipendingplan .= " AND tbl_project.project_category_id=$project_category";
            }

            if($switchValue!='' && $switchValue==223){
                $whereCondi .= " AND FIND_IN_SET(223, p.budget_type) ";
                $whereCondi .= " AND p.mantri_approval = 1 ";
                $whereCondipendingplan .= " AND FIND_IN_SET(223, tbl_project.budget_type) ";

            }
            if($switchValue!='' && $switchValue==0){
                $whereCondi .= " AND NOT FIND_IN_SET(223, p.budget_type) ";
                $whereCondipendingplan .= "AND NOT FIND_IN_SET(223, tbl_project.budget_type)";
            }

      //  echo  $whereCondi;

        $sql = "SELECT tbl_agency.agency_id,tbl_agency.agency_name,p.project_id,p.national_priority,p.cm_ghoshna,p.tender_published,p.loi_date,p.is_critical_project,tbl_agency.agency_role_id,p.project_budget_cost,p.budget_type,p.committee_approval,p.mantri_approval,p.dpr_status,p.dpr_amount,p.land_acquisition_req,p.land_acquisition_status,p.land_type,p.land_area,p.land_acquisition_amount,p.land_compensation_amount,p.technical_sanction,p.administrative_sanction,p.vender_onboard,p.loi_issued,p.agreement_signed,p.agreement_amount,p.work_order_issued,p.implementation_start,p.administrative_sanction_amount,p.technical_sanction_amount,p.cs_sanctioned_amount,p.mantri_sanctioned_amount,p.project_status,p.pro_group_type,p.project_category_id,p.project_approval_status,p.project_department_id,p.executing_agency_id,p.sfc_efc_psc_approvals,p.proposed_tentative_cost,p.sfc_efc_psc_sanctioned_amount,p.technical_evaluation,p.financial_evaluation,p.financial_sanction,
        SUM(CASE WHEN pdam.status = 1 THEN pdam.fund_sanctioned_amount ELSE 0 END) AS total_fund_sanctioned
        
        FROM `tbl_agency`
        LEFT JOIN tbl_project p ON p.project_department_id = tbl_agency.agency_id
        LEFT JOIN tbl_project_donar_agency_mapping pdam ON p.project_id = pdam.project_id
        WHERE tbl_agency.agency_status=1  $whereCondi 
        group by p.project_id";
      // echo  $sql;
        $deptProArr = $this->CommonMdl->rawQueryObj($sql);
        

         // PROJECT PLAN NOT CREATED HERE
        $sqlPending = "SELECT COUNT(DISTINCT tbl_project.project_id) AS pendingCnt FROM tbl_project LEFT JOIN tbl_project_task pt ON tbl_project.project_id = pt.project_id  WHERE  tbl_project.tender_successful = 1 AND pt.project_id IS NULL $whereCondipendingplan";
        $pendingProjectCountArr = $this->CommonMdl->rawQueryObj($sqlPending);
        if (!empty($pendingProjectCountArr)) {
            $data['projectPlanPending'] = $pendingProjectCountArr[0]->pendingCnt;
        }
        //PROJECT PLAN NOT CREATED  ENDS HERE

                    $simCond = '';
                    $nonSimCond = '';
                    $ucCountCond = '';

                    if ($switchValue == '223') {
                        $simCond = "AND agency_id = 223";
                        $nonSimCond = "AND 1 = 0";
                        $ucCountCond = "AND agency_id = 223";
                        
                    } elseif ($switchValue == '0') {
                        $simCond = "AND 1 = 0";
                        $nonSimCond = "AND agency_id != 223";
                        $ucCountCond = "AND agency_id != 223";
                    }

          $sqlBudget = "SELECT 
            /* ================= BUDGET TYPE INFO ================= */
            dm.agency_id AS budget_type_id,
            ba.agency_role_id,
            ba.agency_name AS budget_type_name,
            COUNT(DISTINCT p.project_id) AS project_count,
            /* ================= FUND SANCTIONED ================= */
            SUM(IFNULL(dm.total_sanctioned, 0)) AS total_fund_sanctioned,
            /* ================= TOTAL DEMAND (Sim + Non-Sim) ================= */
            SUM(
                IFNULL(sim_data.sim_demand, 0) + IFNULL(non_sim_demand.demand, 0)
            ) AS total_demand,
            /* ================= TOTAL PROCESS (Sim + Non-Sim) ================= */
            SUM(
                IFNULL(sim_data.sim_process, 0) + IFNULL(non_sim_process.process, 0)
               ) AS total_process ,

            SUM(IFNULL(p.fund_disbursed, 0)) AS total_fund_disbursed

        FROM tbl_project p
        /* 1. Donor Mapping Join (Budget Type wise grouping ke liye) */
        INNER JOIN (
            SELECT 
                project_id, 
                agency_id, 
                SUM(fund_sanctioned_amount) AS total_sanctioned
            FROM tbl_project_donar_agency_mapping WHERE  1 $simCond AND tbl_project_donar_agency_mapping.status = 1 
            GROUP BY project_id, agency_id
        ) dm ON dm.project_id = p.project_id

        /* 2. Budget Agency Name Join */
        LEFT JOIN tbl_agency ba ON ba.agency_id = dm.agency_id

        /* 3. Executing Agency Name Join (Optional) */
        LEFT JOIN tbl_agency a ON a.agency_id = p.executing_agency_id

        /* 4. Demand & Process (Simhasth) */
        LEFT JOIN ( 
            SELECT 
                project_id, 
                SUM(project_demand_amount) AS sim_demand, 
                SUM(project_process_amount) AS sim_process 
            FROM tbl_project_wise_fund_demand_process 
            WHERE is_deleted = 0  
            GROUP BY project_id 
        ) sim_data ON sim_data.project_id = p.project_id 

        /* 5. Demand (Non-Simhasth) */
        LEFT JOIN (
            SELECT project_id,
                SUM(CASE WHEN fund_request_type = 1 THEN fund_amount ELSE 0 END) AS demand
            FROM tbl_project_agency_fund_relase
            WHERE 1=1 $nonSimCond  
            GROUP BY project_id
        ) non_sim_demand ON non_sim_demand.project_id = p.project_id

        /* 6. Process (Non-Simhasth) */
        LEFT JOIN (
            SELECT project_id,
                SUM(CASE WHEN fund_request_type = 2 THEN fund_amount ELSE 0 END) AS process
            FROM tbl_project_agency_fund_relase 
            WHERE 1=1 $nonSimCond  
            GROUP BY project_id
        ) non_sim_process ON non_sim_process.project_id = p.project_id

        WHERE 1 AND p.is_deleted=0  $whereCondi    
        
        /* GROUP BY Budget Type (Agency ID from Mapping Table) */
        GROUP BY dm.agency_id
        ORDER BY ba.agency_name ASC";
        
        //echo $sqlBudget;
        $BudgetTypeData = $this->CommonMdl->rawQueryObj($sqlBudget);

        
        $projectProgresspercentWise = $this->CommonMdl->rawQueryObj("SELECT  COUNT(CASE  WHEN physical_progress IS NULL OR physical_progress = 0 THEN 1  END) AS 'no_Progress',
        COUNT(CASE  WHEN physical_progress > 0 AND physical_progress <= 10 THEN 1  END) AS 'progress_1_10',
        COUNT(CASE WHEN physical_progress > 10 AND physical_progress <= 25 THEN 1  END) AS 'progress_11_25',
        COUNT(CASE WHEN physical_progress > 25 AND physical_progress <= 50 THEN 1 END) AS 'progress_26_50',
        COUNT(CASE WHEN physical_progress > 50 AND physical_progress <= 75 THEN 1  END) AS 'progress_51_75',
        COUNT(CASE  WHEN physical_progress > 75 AND physical_progress < 100 THEN 1 END) AS 'progress_76_99',
        COUNT(CASE WHEN physical_progress = 100 THEN 1 END) AS 'progress_100'
        FROM tbl_project as p WHERE p.project_status = 1 AND p.is_deleted=0 AND  p.work_order_issued=1 $whereCondi ");
        if(!empty($projectProgresspercentWise)){
            $data['projectProgresspercentWise'] = json_encode($projectProgresspercentWise[0]);
        }else{
            $data['projectProgresspercentWise'] = [];
        }

         $fundAmount = $this->loadDemandProcessUCData();

         $data['allFundAmount'] = $fundAmount;
      
        $projectData = $this->CustomMdl->rawQuery(" SELECT tbl_agency.agency_name AS department_name,tbl_agency.agency_name_hi AS department_name_hi,tbl_agency.agency_id,
        COUNT(p.project_id) AS total_projects,p.project_department_id, 
        SUM(
            CASE 
                WHEN p.mantri_sanctioned_amount > 0 THEN p.mantri_sanctioned_amount
                WHEN p.cs_sanctioned_amount > 0 THEN p.cs_sanctioned_amount
                ELSE p.proposed_tentative_cost
            END
        ) AS totalAmt,
        COUNT(CASE  WHEN p.physical_progress IS NULL OR p.physical_progress = 0 THEN 1  END) no_progress,
        COUNT(CASE WHEN p.physical_progress >= 1 AND p.physical_progress <= 10 THEN 1 END) AS progress_1_10,
        COUNT(CASE WHEN p.physical_progress >= 11 AND p.physical_progress <= 25 THEN 1 END) AS progress_11_25,
        COUNT(CASE WHEN p.physical_progress >= 26 AND p.physical_progress <= 50 THEN 1 END) AS progress_26_50,
        COUNT(CASE WHEN p.physical_progress >= 51 AND p.physical_progress <= 75 THEN 1 END) AS progress_51_75,
        COUNT(CASE WHEN p.physical_progress > 75 AND p.physical_progress < 100 THEN 1 END) AS progress_above_75,
        COUNT(CASE WHEN p.physical_progress = 100 THEN 1 END) AS progress_100 
        FROM tbl_project p 
        INNER JOIN tbl_agency ON p.executing_agency_id = tbl_agency.agency_id  WHERE p.project_status= 1 AND p.is_deleted =0 AND p.work_order_issued=1  $whereCondi GROUP BY p.executing_agency_id ORDER BY no_progress DESC");
        if(!empty($projectData)){
            $data['projectProgressListData'] = $projectData;
        }else{
            $data['projectProgressListData'] = [];
        }

        $projectdelayaProgresspercent = $this->CommonMdl->rawQueryObj("SELECT  
                COUNT(CASE 
                    WHEN (requiredPhysicalPercentage - physical_progress) IS NULL 
                        OR (requiredPhysicalPercentage - physical_progress) = 0 
                        OR ( physical_progress - requiredPhysicalPercentage) > 0 
                    THEN 1 
                END) AS no_difference,

                COUNT(CASE  
                    WHEN (requiredPhysicalPercentage - physical_progress) > 0 
                        AND (requiredPhysicalPercentage - physical_progress) <= 10 
                    THEN 1  
                END) AS diff_1_10,

                COUNT(CASE 
                    WHEN (requiredPhysicalPercentage - physical_progress) > 10 
                        AND (requiredPhysicalPercentage - physical_progress) <= 25 
                    THEN 1  
                END) AS diff_11_25,

                COUNT(CASE 
                    WHEN (requiredPhysicalPercentage - physical_progress) > 25 
                        AND (requiredPhysicalPercentage - physical_progress) <= 50 
                    THEN 1 
                END) AS diff_26_50,

                COUNT(CASE 
                    WHEN (requiredPhysicalPercentage - physical_progress) > 50 
                        AND (requiredPhysicalPercentage - physical_progress) <= 75 
                    THEN 1  
                END) AS diff_51_75,

                COUNT(CASE  
                    WHEN (requiredPhysicalPercentage - physical_progress) > 75 
                        AND (requiredPhysicalPercentage - physical_progress) <= 100 
                    THEN 1 
                END) AS diff_76_100

            FROM tbl_project AS p 
            WHERE p.project_status = 1 
            AND p.work_order_issued = 1 
            $whereCondi
        ");
       
        if(!empty($projectdelayaProgresspercent)){
            $data['projectdelayaProgresspercent'] = json_encode($projectdelayaProgresspercent[0]);
        }else{
            $data['projectdelayaProgresspercent'] = [];
        }

        $projectData1 = $this->CustomMdl->rawQuery(" SELECT tbl_agency.agency_name AS department_name,tbl_agency.agency_id,
                COUNT(p.project_id) AS total_projects,p.project_department_id,
                SUM(
                    CASE 
                        WHEN p.mantri_sanctioned_amount > 0 THEN p.mantri_sanctioned_amount
                        WHEN p.cs_sanctioned_amount > 0 THEN p.cs_sanctioned_amount
                        ELSE p.proposed_tentative_cost
                    END
                ) AS totalAmt,
                COUNT(CASE 
                    WHEN (p.requiredPhysicalPercentage - p.physical_progress) IS NULL 
                        OR (p.requiredPhysicalPercentage - p.physical_progress) = 0 
                        OR ( p.physical_progress - p.requiredPhysicalPercentage) > 0
                    THEN 1 
                END) AS no_difference,

                COUNT(CASE  
                    WHEN (p.requiredPhysicalPercentage - p.physical_progress) > 0 
                        AND (p.requiredPhysicalPercentage - p.physical_progress) <= 10 
                    THEN 1  
                END) AS diff_1_10,

                COUNT(CASE 
                    WHEN (p.requiredPhysicalPercentage - p.physical_progress) > 10 
                        AND (p.requiredPhysicalPercentage - p.physical_progress) <= 25 
                    THEN 1  
                END) AS diff_11_25,

                COUNT(CASE 
                    WHEN (p.requiredPhysicalPercentage - p.physical_progress) > 25 
                        AND (p.requiredPhysicalPercentage - p.physical_progress) <= 50 
                    THEN 1 
                END) AS diff_26_50,

                COUNT(CASE 
                    WHEN (p.requiredPhysicalPercentage - p.physical_progress) > 50 
                        AND (p.requiredPhysicalPercentage - p.physical_progress) <= 75 
                    THEN 1  
                END) AS diff_51_75,

                COUNT(CASE  
                    WHEN (p.requiredPhysicalPercentage - p.physical_progress) > 75 
                        AND (p.requiredPhysicalPercentage - p.physical_progress) <= 100 
                    THEN 1 
                END) AS diff_76_100
        FROM tbl_project p INNER JOIN tbl_agency ON p.executing_agency_id = tbl_agency.agency_id  WHERE p.project_status= 1 AND p.is_deleted =0 AND p.work_order_issued=1  $whereCondi GROUP BY p.executing_agency_id ORDER BY no_difference DESC");
        if(!empty($projectData1)){
            $data['projectdelayaProgressData'] = $projectData1;
        }else{
            $data['projectdelayaProgressData'] = [];
        }
        


        $projectNocCounttWise = $this->CommonMdl->rawQueryObj("SELECT
                COUNT(DISTINCT tbl_project_noc.project_id) AS total_projects_with_noc,
                COUNT(*) AS total_noc_created,
                SUM(CASE WHEN noc_status = 1 THEN 1 ELSE 0 END) AS total_noc_completed,
                SUM(CASE WHEN noc_status = 0 THEN 1 ELSE 0 END) AS total_noc_pending
            FROM tbl_project_noc JOIN tbl_project as p ON p.project_id = tbl_project_noc.project_id WHERE p.project_status = 1 AND p.is_deleted=0 $whereCondi ");
        if(!empty($projectNocCounttWise)){
            $data['projectNocCounttWise'] = $projectNocCounttWise[0];
        }else{
            $data['projectNocCounttWise'] = [];
        }
       

        

        $tenderPublishedArr = $this->CommonMdl->rawQueryObj("SELECT p.*,p.project_id as newProjectIDforall,t.tender_financial_sanction_amount ,a.agency_name AS department_name, c.cntCall, t.*,t.status as tenderStatus 
        FROM tbl_project p 
        LEFT JOIN (SELECT project_id, MAX(id) AS latest_id, COUNT(id) AS cntCall FROM tbl_project_add_new_call
        WHERE status = 0 GROUP BY project_id) c ON p.project_id = c.project_id 
        LEFT JOIN tbl_project_add_new_call t ON t.id = c.latest_id 
        LEFT JOIN tbl_agency a ON a.agency_id = p.project_department_id WHERE p.project_status = 1 AND p.is_deleted=0 $whereCondi ORDER BY c.cntCall DESC");


        $tenderDetailArr = [];
        $basicDetailsArr =[];

        $tenderDetailArr['total_tender_successful_yes'] = 0;
        $tenderDetailArr['total_tender_successful_no'] = 0;
        $tenderDetailArr['total_tender_successful_in_progress'] = 0;
        $tenderDetailArr['call_count'] = 0;

        $tenderDetailArr['tender_status_total_tenders'] = 0;
        $tenderDetailArr['tender_status_tender_pending'] = 0;
        $tenderDetailArr['tender_status_tender_successful']=0;

        $tenderDetailArr['tender_status_tender_ongoing']=0;
        $tenderDetailArr['tender_status_tender_firstCall']=0;
        $tenderDetailArr['tender_status_tender_secondCall']=0;
        $tenderDetailArr['tender_status_tender_ThirdCall']=0;
        $tenderDetailArr['tender_status_tender_fourthCall']=0;
        $tenderDetailArr['tender_status_tender_fifthCall']=0;
        $tenderDetailArr['tender_status_tender_sixCall']=0;
        $tenderDetailArr['tender_status_tender_failed']=0;

        $tenderDetailArr['technical_sanction_complete'] = 0;
        $tenderDetailArr['technical_sanction_pending'] = 0;
        
        $tenderDetailArr['administrative_sanction_complete']=0;
        $tenderDetailArr['administrative_sanction_pending']=0;

        $tenderDetailArr['technical_evaluation_complete'] = 0;
        $tenderDetailArr['technical_evaluation_pending'] = 0;

        $tenderDetailArr['financial_evaluation_complete'] = 0;
        $tenderDetailArr['financial_evaluation_pending'] = 0;

        $basicDetailsArr['technical_evaluation_completed']=0;
        $basicDetailsArr['technical_evaluation_pending']=0;
        $basicDetailsArr['technical_evaluation_not_updated']=0;
        $basicDetailsArr['financial_evaluation_completed']=0;
        $basicDetailsArr['financial_evaluation_pending']=0;
        $basicDetailsArr['financial_evaluation_pending_te_pendnig']=0;
        $basicDetailsArr['financial_evaluation_not_updated']=0;
        $basicDetailsArr['financial_sanction_completed']=0;
        $basicDetailsArr['financial_sanction_completed_amount']=0;
        $basicDetailsArr['financial_sanction_pending']=0;
        $basicDetailsArr['financial_sanction_pending_fe_pending']= 0;
        $basicDetailsArr['financial_sanction_pending_Te_pending']= 0;
        $basicDetailsArr['financial_sanction_not_updated']=0;

        if(!empty($tenderPublishedArr)){
                $i = 1;
            foreach ($tenderPublishedArr as $tenderPubData){
                if ($tenderPubData->technical_sanction == 1) { //yes
                    $tenderDetailArr['technical_sanction_complete'] += 1;
                } else if ($tenderPubData->technical_sanction == 2 && $tenderPubData->technical_sanction != NULL) { //no
                    $tenderDetailArr['technical_sanction_pending'] += 1;
                }

                if ($tenderPubData->administrative_sanction == 1) { //yes
                    $tenderDetailArr['administrative_sanction_complete'] += 1;
                } else if ($tenderPubData->administrative_sanction == 2 && $tenderPubData->administrative_sanction != NULL) { //no
                    $tenderDetailArr['administrative_sanction_pending'] += 1;
                }

                if ($tenderPubData->tender_published == 1) { //yes
                    $tenderDetailArr['tender_status_total_tenders'] += 1;
                } else if ($tenderPubData->tender_published == 0 || $tenderPubData->tender_published =='' || $tenderPubData->tender_published == NULL) { //no
                    $tenderDetailArr['tender_status_tender_pending'] += 1;
                }
                if($tenderPubData->tender_published == 1 && $tenderPubData->tender_successful == 1){
                    $tenderDetailArr['tender_status_tender_successful'] += 1;
                }
                
                if ($tenderPubData->technical_evaluation == 1) { //yes
                    $tenderDetailArr['technical_evaluation_complete'] += 1;
                } else if ($tenderPubData->technical_evaluation == 0 && $tenderPubData->technical_evaluation != NULL) { //no
                    $tenderDetailArr['technical_evaluation_pending'] += 1;
                }
                if ($tenderPubData->financial_evaluation == 1) { //yes
                    $tenderDetailArr['financial_evaluation_complete'] += 1;
                } else if ($tenderPubData->financial_evaluation == 0 && $tenderPubData->financial_evaluation != NULL) { //no
                    $tenderDetailArr['financial_evaluation_pending'] += 1;
                }

                if ($tenderPubData->tender_successful == 1) { // yes
                    $tenderDetailArr['total_tender_successful_yes'] += 1;
                } else if (($tenderPubData->tender_successful == 2 || $tenderPubData->tender_successful == 0) && $tenderPubData->tender_published == 1) { // no
                    $tenderDetailArr['tender_status_tender_ongoing'] +=1;
                    $tenderDetailArr['total_tender_successful_no'] += 1;
                } else if ($tenderPubData->tender_successful == 3) { // in progress
                    $tenderDetailArr['total_tender_successful_in_progress'] += 1;
                }
                
                if ($tenderPubData->cntCall == 1 && $tenderPubData->tender_successful == 2) { // in progress
                    $tenderDetailArr['tender_status_tender_firstCall'] += 1;
                }
                if ($tenderPubData->cntCall == 2 && $tenderPubData->tender_successful == 2) { // in progress
                    $tenderDetailArr['tender_status_tender_secondCall'] += 1;
                }
                if ($tenderPubData->cntCall == 3 && $tenderPubData->tender_successful == 2) { // in progress
                    $tenderDetailArr['tender_status_tender_ThirdCall'] += 1;
                }
                

                if ($tenderPubData->cntCall > 0 && $tenderPubData->tender_successful == 0) { // in progress
                    $tenderDetailArr['tender_status_tender_failed'] += 1;
                }

                if ($tenderPubData->technical_evaluation == 1 && $tenderPubData->cntCall > 0 ) {
                    $basicDetailsArr['technical_evaluation_completed'] = $basicDetailsArr['technical_evaluation_completed'] + 1;
                }
                if($tenderPubData->technical_evaluation == 0 &&  $tenderPubData->technical_evaluation !=NULL  && $tenderPubData->cntCall > 0){
                    $basicDetailsArr['technical_evaluation_pending'] = $basicDetailsArr['technical_evaluation_pending'] + 1;
                }
                if(($tenderPubData->technical_evaluation ==NULL || $tenderPubData->technical_evaluation ==null)  && $tenderPubData->cntCall > 0 ){
                    $basicDetailsArr['technical_evaluation_not_updated'] = $basicDetailsArr['technical_evaluation_not_updated'] + 1;
                }

                if($tenderPubData->financial_evaluation == 1  && $tenderPubData->cntCall > 0){
                    $basicDetailsArr['financial_evaluation_completed'] =  $basicDetailsArr['financial_evaluation_completed'] + 1;
                }

                if($tenderPubData->technical_evaluation == 1 &&  $tenderPubData->financial_evaluation == 0  &&  $tenderPubData->financial_evaluation !=NULL   && $tenderPubData->cntCall > 0){
                    $basicDetailsArr['financial_evaluation_pending']  = $basicDetailsArr['financial_evaluation_pending'] + 1;
                }

                if($tenderPubData->technical_evaluation == 0 &&  $tenderPubData->technical_evaluation !=NULL && $tenderPubData->financial_evaluation == 0  &&  $tenderPubData->financial_evaluation !=NULL   && $tenderPubData->cntCall > 0){
                    $basicDetailsArr['financial_evaluation_pending_te_pendnig']  = $basicDetailsArr['financial_evaluation_pending_te_pendnig'] + 1;
                }

                if(($tenderPubData->financial_evaluation == '' || $tenderPubData->financial_evaluation ==null)  && $tenderPubData->cntCall > 0 ){
                    $basicDetailsArr['financial_evaluation_not_updated'] = $basicDetailsArr['financial_evaluation_not_updated'] + 1;
                }

                if($tenderPubData->financial_sanction == 1  && $tenderPubData->cntCall > 0){
                    $basicDetailsArr['financial_sanction_completed'] = $basicDetailsArr['financial_sanction_completed'] + 1;
                    $basicDetailsArr['financial_sanction_completed_amount'] = $basicDetailsArr['financial_sanction_completed_amount'] + $tenderPubData->tender_financial_sanction_amount;
                }

                if($tenderPubData->technical_evaluation == 1  && $tenderPubData->financial_evaluation==1 && $tenderPubData->financial_sanction == 0  &&  $tenderPubData->financial_sanction !=NULL  && $tenderPubData->cntCall > 0  ){
                    $basicDetailsArr['financial_sanction_pending'] = $basicDetailsArr['financial_sanction_pending']  +1;
                }

                if($tenderPubData->technical_evaluation==1 && $tenderPubData->financial_evaluation == 0 && $tenderPubData->financial_evaluation !=null  && $tenderPubData->financial_sanction == 0  &&  $tenderPubData->financial_sanction !=NULL  && $tenderPubData->cntCall > 0  ){
                    $basicDetailsArr['financial_sanction_pending_fe_pending'] = $basicDetailsArr['financial_sanction_pending_fe_pending']  +1;
                }

                if($tenderPubData->technical_evaluation == 0 &&  $tenderPubData->technical_evaluation !=NULL && $tenderPubData->financial_evaluation == 0 && $tenderPubData->financial_evaluation !=null  && $tenderPubData->financial_sanction == 0  &&  $tenderPubData->financial_sanction !=NULL  && $tenderPubData->cntCall > 0  ){
                    $basicDetailsArr['financial_sanction_pending_Te_pending'] = $basicDetailsArr['financial_sanction_pending_Te_pending']  +1;
                }

                if(($tenderPubData->financial_sanction == '' || $tenderPubData->financial_sanction ==null ) && $tenderPubData->cntCall > 0  ){
                    $basicDetailsArr['financial_sanction_not_updated'] = $basicDetailsArr['financial_sanction_not_updated'] + 1;
                }
            }
        }
       
        $basicDetailsArr['total_critical_project'] = 0;
        

        $ProjectApprovalArr = [];
        $ProjectApprovalArr['cs_committee_completed_cnt'] = 0;
        $ProjectApprovalArr['cs_committee_completed_amt'] = 0;
        $ProjectApprovalArr['cs_committee_pending_cnt'] = 0;
        $ProjectApprovalArr['cs_committee_not_required_cnt'] = 0;
        $ProjectApprovalArr['cs_committee_not_updated_cnt'] = 0;


        $ProjectApprovalArr['sfc_efc_psc_completed_cnt'] = 0;
        $ProjectApprovalArr['sfc_efc_psc_completed_amt'] = 0;
        $ProjectApprovalArr['sfc_efc_psc_pending_cnt'] = 0;
        $ProjectApprovalArr['sfc_efc_psc_not_required_cnt'] = 0;
        $ProjectApprovalArr['sfc_efc_psc_not_updated_cnt'] = 0;

        $ProjectApprovalArr['mantri_completed_cnt'] = 0;
        $ProjectApprovalArr['mantri_completed_amt'] = 0;
        $ProjectApprovalArr['mantri_pending_cnt'] = 0;
        $ProjectApprovalArr['mantri_not_required_cnt'] = 0;
        $ProjectApprovalArr['mantri_not_updated_cnt'] = 0;

        $detailedProjectReportArr = [];
        $detailedProjectReportArr['under_preparation'] = 0;
        $detailedProjectReportArr['prepared'] = 0;
        $detailedProjectReportArr['tendor_without_dpr'] = 0;
        $detailedProjectReportArr['dpr_not_required'] = 0;

        //Land Acquisition Details
        $landAcquisitionArr = [];
        $landAcquisitionArr['land_acquisition_required_yes'] = 0;
        $landAcquisitionArr['land_acquisition_required_no'] = 0;
        //end Land Acquisition Details

        // Land Acquisition Status
        $landAcquisitionArr['land_acquisition_status_started'] = 0;
        $landAcquisitionArr['land_acquisition_status_to_be_started'] = 0;
        $landAcquisitionArr['land_acquisition_status_pending_for_approval'] = 0;
        //end Land Acquisition Status

        //Land Acquisition Type
        $landAcquisitionArr['land_acquisition_type_public'] = 0;
        $landAcquisitionArr['land_acquisition_type_private'] = 0;
        $landAcquisitionArr['land_acquisition_type_both'] = 0;
        //end Land Acquisition Type

        //Total Land Acquisition Area/Amount
        $landAcquisitionArr['land_acquisition_area_area'] = 0;
        $landAcquisitionArr['land_acquisition_area_amt'] = 0;
        $landAcquisitionArr['land_acquisition_area_compensation_amt'] = 0;
        //end Total Land Acquisition Area/Amount

        $techAdministrativeApprovalArr = [];
        $techAdministrativeApprovalArr['technical_sanction_completed_cnt'] = 0;
        $techAdministrativeApprovalArr['technical_sanction_completed_amt'] = 0;
        $techAdministrativeApprovalArr['technical_sanction_pending'] = 0;
        $techAdministrativeApprovalArr['technical_sanction_pending_dpr']=0;
        $techAdministrativeApprovalArr['technical_sanction_not_required'] = 0;
        $techAdministrativeApprovalArr['technical_sanction_not_updated'] = 0;

        $techAdministrativeApprovalArr['administrative_sanction_completed_cnt'] = 0;
        $techAdministrativeApprovalArr['administrative_sanction_completed_amt'] = 0;
        $techAdministrativeApprovalArr['administrative_sanction_pending'] = 0;
        $techAdministrativeApprovalArr['administrative_sanction_no_required'] = 0;
        $techAdministrativeApprovalArr['administrative_sanction_not_updated'] = 0;
        $workProcessArr = [];
        $workProcessArr['vender_on_board_yes'] = 0;
        $workProcessArr['vender_on_board_no'] = 0;
        $workProcessArr['vender_not_updated'] =0;
        $workProcessArr['loi_issued_yes'] = 0;
        $workProcessArr['loi_issued_awaiting'] = 0;
        $workProcessArr['loi_not_updated'] =0;
        $workProcessArr['vendor_onboarded'] = 0;
        $workProcessArr['agreement_signed_yes'] = 0;
        $workProcessArr['agreement_signed_awaiting'] = 0;
        $workProcessArr['agreement_amount'] = 0;
        $workProcessArr['agreement_signed_awaiting_amount'] = 0;
        $workProcessArr['agreement_not_updated_amount'] = 0;
        $workProcessArr['agreement_not_updated']=0;

        $workProcessArr['agreement_fund_senction_amount']=0;
        $workProcessArr['agreement_proposed_tentative_cost_amount']=0;

        $workProcessArr['work_order_issued_yes'] = 0;
        $workProcessArr['work_order_issued_awaiting'] = 0;
        $workProcessArr['work_order_not_updated']=0;

        $workProcessArr['implementation_yes'] = 0;
        $workProcessArr['implementation_yes_amount'] = 0;
        $workProcessArr['implementation_awaiting'] = 0;
        $workProcessArr['implementation_awaiting_amount'] = 0;
        // implementation_awaiting
        $basicDetailsArr['total_sanctioned_cost'] = 0;
        $basicDetailsArr['total_sanctioned_Outlay'] = 0;
        $basicDetailsArr['total_project_cost']=0;
        $basicDetailsArr['critical_projects'] = 0;
        $basicDetailsArr['critical_projects_cost']=0;

        $basicDetailsArr['dpr_pending']=0;
        $basicDetailsArr['dpr_completed']=0;
        $basicDetailsArr['dpr_amount'] =0;
        $basicDetailsArr['tender_without_dpr']=0;
        $basicDetailsArr['dpr_not_required']=0;
        $basicDetailsArr['dpr_not_updated']=0;

        $basicDetailsArr['simhasth_fund_project']=0;
        $basicDetailsArr['simhasth_fund_amount']=0;
        $basicDetailsArr['departments_fund_project']=0;
        $basicDetailsArr['departments_fund_amount']=0;
        $basicDetailsArr['fund_agency_not_updated_project'] = 0;
        $basicDetailsArr['fund_agency_not_updated_amount']=0;

        $basicDetailsArr['cm__announcement_projects'] = 0;
        $basicDetailsArr['national_priority_projects']=0;
      
        if (!empty($deptProArr)) {
            foreach ($deptProArr as $deptProData){

                  

               
                $basicDetailsArr['total_department'][$deptProData->agency_id] = $deptProData->agency_id;
                $basicDetailsArr['total_executing_agency'][$deptProData->executing_agency_id] = $deptProData->executing_agency_id;
                
                if($deptProData->budget_type!='' && $deptProData->budget_type!=null){
                    $budgetHeads = explode(',',$deptProData->budget_type);
                    $projCostCheck = 0;
                   
                    if(!empty($budgetHeads) && in_array('223',$budgetHeads)){

                        $projCostCheck =$deptProData->mantri_sanctioned_amount;
                        $basicDetailsArr['simhasth_fund_project'] += 1;
                        $basicDetailsArr['simhasth_fund_amount'] = $basicDetailsArr['simhasth_fund_amount'] +(Int) $projCostCheck;
                    }else{
                        if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                            $projCostCheck =$deptProData->mantri_sanctioned_amount;
                        }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){
                            $projCostCheck =$deptProData->cs_sanctioned_amount;
                        }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                            $projCostCheck =$deptProData->proposed_tentative_cost;
                        }
                        $basicDetailsArr['departments_fund_project'] += 1;
                        $basicDetailsArr['departments_fund_amount'] = $basicDetailsArr['departments_fund_amount'] +(Int) $projCostCheck;
                    }
                }
                if($deptProData->budget_type=='' || $deptProData->budget_type==null){
                    $projCostCheck = 0;
                    if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                        $projCostCheck =$deptProData->mantri_sanctioned_amount;
                    }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){
                        $projCostCheck =$deptProData->cs_sanctioned_amount;
                    }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                        $projCostCheck =$deptProData->proposed_tentative_cost;
                    }
                    $basicDetailsArr['fund_agency_not_updated_project'] += 1;
                    $basicDetailsArr['fund_agency_not_updated_amount'] = $basicDetailsArr['fund_agency_not_updated_amount'] +(Int) $projCostCheck;
                }


                if($deptProData->is_critical_project==1){
                    $projCostCheck = 0;
                    if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                        $projCostCheck =$deptProData->mantri_sanctioned_amount;
                    }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){
                        $projCostCheck =$deptProData->cs_sanctioned_amount;
                    }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                        $projCostCheck =$deptProData->proposed_tentative_cost;
                    }
                    $basicDetailsArr['critical_projects'] += 1;
                    $basicDetailsArr['critical_projects_cost'] = $basicDetailsArr['critical_projects_cost'] +(Int) $projCostCheck;
                }


                if ($deptProData->cm_ghoshna == 1) {
                    $basicDetailsArr['cm__announcement_projects'] += 1;
                }
                if ($deptProData->national_priority == 1) {
                    $basicDetailsArr['national_priority_projects'] += 1;
                }

                if ($deptProData->agency_role_id == 4) {
                    $basicDetailsArr['total_executing_departments'][$deptProData->agency_id] = $deptProData->agency_id;
                }
                if ($deptProData->project_approval_status == 1) {
                        $basicDetailsArr['total_sanctioned_project'][$deptProData->project_id] = $deptProData->project_id;
                        if ($deptProData->pro_group_type == 1 || $deptProData->pro_group_type == 0) {

                            $basicDetailsArr['total_sanctioned_cost'] = $basicDetailsArr['total_sanctioned_cost'] + (Int)$deptProData->mantri_sanctioned_amount;

                            $basicDetailsArr['total_sanctioned_Outlay'] = $basicDetailsArr['total_sanctioned_Outlay'] + (Int)$deptProData->mantri_sanctioned_amount;
                        }
                }
                

                if (!empty($deptProData)) {

                        $basicDetailsArr['total_project'][$deptProData->project_id] = $deptProData->project_id;

                        $projCostCheck = 0;
                        // if(isset($deptProData->administrative_sanction_amount) && $deptProData->administrative_sanction_amount!='' && $deptProData->administrative_sanction_amount > 0){

                        //     $projCostCheck =$deptProData->administrative_sanction_amount;

                        // }else if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                            $projCostCheck =$deptProData->mantri_sanctioned_amount;

                        // }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){

                        //     $projCostCheck =$deptProData->cs_sanctioned_amount;

                        // }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                        //     $projCostCheck =$deptProData->proposed_tentative_cost;
                        // }
                       
                        $basicDetailsArr['total_project_cost'] = $basicDetailsArr['total_project_cost'] +(Int) $projCostCheck;

                       // print_r($basicDetailsArr['total_project_cost']);
                       // print_r($projCostCheck);

                }


                if ($deptProData->dpr_status == 2) {
                        $basicDetailsArr['dpr_completed'] += 1; 
                        $basicDetailsArr['dpr_amount'] = $basicDetailsArr['dpr_amount'] + $deptProData->dpr_amount;
                       
                }

                if ($deptProData->dpr_status == 1) {

                        $basicDetailsArr['dpr_pending'] += 1;
                }
                if( $deptProData->dpr_status == 3){
                    $basicDetailsArr['tender_without_dpr'] += 1;
                }
                if( $deptProData->dpr_status == 4){
                    $basicDetailsArr['dpr_not_required'] += 1;
                }
                if( $deptProData->dpr_status == '' || $deptProData->dpr_status == null || $deptProData->dpr_status == 0){
                    $basicDetailsArr['dpr_not_updated'] += 1;
                }

                if ($deptProData->loi_issued == 1) {
                        $basicDetailsArr['total_loi_issued'][$deptProData->project_id] = $deptProData->project_id;
                    }

                if ($deptProData->is_critical_project == 1) {
                    $basicDetailsArr['total_critical_project'] += 1;
                }
                
                $budgetTypes = [];

               
                if ($deptProData->committee_approval == 1) { //completed
                    $ProjectApprovalArr['cs_committee_completed_cnt'] += 1;
                    if ($deptProData->pro_group_type != 2) {
                        $ProjectApprovalArr['cs_committee_completed_amt'] += (float)$deptProData->cs_sanctioned_amount;
                    }
                } else if ($deptProData->committee_approval == 2) { //pending
                    $ProjectApprovalArr['cs_committee_pending_cnt'] += 1;
                } else if ($deptProData->committee_approval == 3) { //not required
                    $ProjectApprovalArr['cs_committee_not_required_cnt'] += 1;
                } else if ($deptProData->committee_approval == '' || $deptProData->committee_approval ==null  || $deptProData->committee_approval ==0) { //not updated
                    $ProjectApprovalArr['cs_committee_not_updated_cnt'] += 1;
                }



                 if ($deptProData->sfc_efc_psc_approvals == 1) { //completed
                    $ProjectApprovalArr['sfc_efc_psc_completed_cnt'] += 1;
                    
                    if ($deptProData->pro_group_type != 2) {
                        $ProjectApprovalArr['sfc_efc_psc_completed_amt'] += (float)$deptProData->sfc_efc_psc_sanctioned_amount;
                    }
                } else if ($deptProData->sfc_efc_psc_approvals == 2) { //pending
                    $ProjectApprovalArr['sfc_efc_psc_pending_cnt'] += 1;
                } else if ($deptProData->sfc_efc_psc_approvals == 3) { //not required
                    $ProjectApprovalArr['sfc_efc_psc_not_required_cnt'] += 1;
                } else if ($deptProData->sfc_efc_psc_approvals == '' || $deptProData->sfc_efc_psc_approvals == null || $deptProData->sfc_efc_psc_approvals == 0) { //not updated
                    $ProjectApprovalArr['sfc_efc_psc_not_updated_cnt'] += 1;
                }
                //end CS Committee Approval

                //Mantri Parishad Samiti Approval
                if ($deptProData->mantri_approval == 1) { //completed
                    $ProjectApprovalArr['mantri_completed_cnt'] += 1;
                    if ($deptProData->pro_group_type != 2) {
                        $ProjectApprovalArr['mantri_completed_amt'] += (float)$deptProData->mantri_sanctioned_amount;
                    }
                } else if ($deptProData->mantri_approval == 2) { //pending
                    $ProjectApprovalArr['mantri_pending_cnt'] += 1;
                } else if ($deptProData->mantri_approval == 3) { //not required
                    $ProjectApprovalArr['mantri_not_required_cnt'] += 1;
                } else if ($deptProData->mantri_approval == '' || $deptProData->mantri_approval == null  || $deptProData->mantri_approval == 0) { //not updated
                    $ProjectApprovalArr['mantri_not_updated_cnt'] += 1;
                }
                

                if ($deptProData->dpr_status == 1) { //under_preparation
                    $detailedProjectReportArr['under_preparation'] += 1;
                } else if ($deptProData->dpr_status == 2) { //prepared
                    $detailedProjectReportArr['prepared'] += 1;
                }
                if ($deptProData->dpr_status == 3) { //tendor_without_dpr
                    $detailedProjectReportArr['tendor_without_dpr'] += 1;
                }
                if ($deptProData->dpr_status == 4) { //dpr_not_required
                    $detailedProjectReportArr['dpr_not_required'] += 1;
                }

                //end Detailed Project Report (DPR)

                //Land Acquisition Details
                if ($deptProData->land_acquisition_req == 1) { //yes
                    $landAcquisitionArr['land_acquisition_required_yes'] += 1;
                } else if ($deptProData->land_acquisition_req == 0 && $deptProData->land_acquisition_req != NULL) { //no
                    $landAcquisitionArr['land_acquisition_required_no'] += 1;
                }
                //end Land Acquisition Details

                // Land Acquisition Status
                if ($deptProData->land_acquisition_status == 1) { //started
                    $landAcquisitionArr['land_acquisition_status_started'] += 1;
                } else if ($deptProData->land_acquisition_status == 2) { //to_be_started
                    $landAcquisitionArr['land_acquisition_status_to_be_started'] += 1;
                } else if ($deptProData->land_acquisition_status == 3) { //pending_for_approval
                    $landAcquisitionArr['land_acquisition_status_pending_for_approval'] += 1;
                }
                //end Land Acquisition Status

                //Land Acquisition Type
                if ($deptProData->land_type == 1) { //public
                    $landAcquisitionArr['land_acquisition_type_public'] += 1;
                } else if ($deptProData->land_type == 2) { //private
                    $landAcquisitionArr['land_acquisition_type_private'] += 1;
                } else if ($deptProData->land_type == 3) { //both
                    $landAcquisitionArr['land_acquisition_type_both'] += 1;
                }

                //end Land Acquisition Type
                //Total Land Acquisition Area/Amount
                $landAcquisitionArr['land_acquisition_area_area'] += (float)$deptProData->land_area;
                $landAcquisitionArr['land_acquisition_area_amt'] += (float)$deptProData->land_acquisition_amount;
                $landAcquisitionArr['land_acquisition_area_compensation_amt'] += (float)$deptProData->land_compensation_amount;
                //end Total Land Acquisition Area/Amount
                //Technical/Administrative Approval


                //Technical Sanction
                if ($deptProData->technical_sanction == 1 ) { //completed
                    $techAdministrativeApprovalArr['technical_sanction_completed_cnt'] += 1;
                    $techAdministrativeApprovalArr['technical_sanction_completed_amt'] += (float)$deptProData->technical_sanction_amount;

                } else if ( $deptProData->technical_sanction == 2  && $deptProData->dpr_status==2 ) { // || $deptProData->technical_sanction == null ) && $deptProData->dpr_status==2 pending and dpr done

                    $techAdministrativeApprovalArr['technical_sanction_pending'] += 1;

                } else if ( $deptProData->technical_sanction == 2 && ($deptProData->dpr_status==1 || $deptProData->dpr_status==null || $deptProData->dpr_status=='')) { // || $deptProData->technical_sanction == null ) && $deptProData->dpr_status==2 pending and dpr done

                    $techAdministrativeApprovalArr['technical_sanction_pending_dpr'] += 1;

                }  else if ($deptProData->technical_sanction == 3) { //not required
                    $techAdministrativeApprovalArr['technical_sanction_not_required'] += 1;
                    
                } else if ($deptProData->technical_sanction == ''|| $deptProData->technical_sanction == null || $deptProData->technical_sanction == 0) { //not required
                    $techAdministrativeApprovalArr['technical_sanction_not_updated'] += 1;
                }

                //end Technical Sanction


                //Administrative Sanction
                if ($deptProData->administrative_sanction == 1) { //completed
                    $techAdministrativeApprovalArr['administrative_sanction_completed_cnt'] += 1;
                    $techAdministrativeApprovalArr['administrative_sanction_completed_amt'] += (float)$deptProData->administrative_sanction_amount;
                } else if ($deptProData->administrative_sanction == 2) { //pending
                    $techAdministrativeApprovalArr['administrative_sanction_pending'] += 1;
                } else if ($deptProData->administrative_sanction == 3) { //not required
                    $techAdministrativeApprovalArr['administrative_sanction_no_required'] += 1;
                } else if ($deptProData->administrative_sanction== '' || $deptProData->administrative_sanction == null || $deptProData->administrative_sanction == 0) { //not required
                    $techAdministrativeApprovalArr['administrative_sanction_not_updated'] += 1;
                }
                //end Administrative Sanction
                //end Technical/Administrative Approval
                //Work Process
                //Vender On Boarded
                if ($deptProData->vender_onboard == 1) {
                    $workProcessArr['vender_on_board_yes'] += 1;
                } elseif ($deptProData->vender_onboard == 0 && $deptProData->vender_onboard != NULL) {
                    $workProcessArr['vender_on_board_no'] += 1;
                } elseif ($deptProData->vender_onboard== NULL) {
                    $workProcessArr['vender_not_updated'] += 1;
                }
                //end Vender On Boarded

                
                
                if ( $deptProData->loi_issued == 1) {
                    $workProcessArr['loi_issued_yes'] += 1;
                } else if ( $deptProData->loi_issued == 0 && $deptProData->loi_issued != NULL && $deptProData->loi_issued != '') {
                    $workProcessArr['loi_issued_awaiting'] += 1;
                }else   if ( ($deptProData->loi_issued == NULL || $deptProData->loi_issued == '')) {
                    $workProcessArr['loi_not_updated'] += 1;
                }
                if($deptProData->vender_onboard==1){
                    $workProcessArr['vendor_onboarded'] +=1;
                }
                //end LOI Issued

                //Agreement Signed

                 if ($deptProData->agreement_signed == 1) {
                    $workProcessArr['agreement_signed_yes'] += 1;
                     $workProcessArr['agreement_amount'] += (float)$deptProData->agreement_amount;
                     $workProcessArr['agreement_fund_senction_amount'] += (float)$deptProData->total_fund_sanctioned;
                     $workProcessArr['agreement_proposed_tentative_cost_amount'] += (float)$deptProData->proposed_tentative_cost;

                } else if ($deptProData->agreement_signed == 0 && $deptProData->agreement_signed != NULL) {
                    $workProcessArr['agreement_signed_awaiting'] += 1;
                    $workProcessArr['agreement_signed_awaiting_amount'] += (float)$deptProData->proposed_tentative_cost;


                     $workProcessArr['agreement_not_updated'] += 1;
                     $workProcessArr['agreement_not_updated_amount'] += (float)$deptProData->proposed_tentative_cost;


                }
                 else if ($deptProData->agreement_signed == NULL) {
                    $workProcessArr['agreement_not_updated'] += 1;
                    $workProcessArr['agreement_not_updated_amount'] += (float)$deptProData->proposed_tentative_cost;

                }
                //emd Agreement Amount (In Cr.​)

                //Work Order Issued
                if ($deptProData->work_order_issued == 1) {
                    $workProcessArr['work_order_issued_yes'] += 1;
                } else if ($deptProData->work_order_issued == 0 && $deptProData->work_order_issued != NULL) {
                    $workProcessArr['work_order_issued_awaiting'] += 1;
                } else if ($deptProData->work_order_issued == NULL) {
                    $workProcessArr['work_order_not_updated'] += 1;
                }
                //end Work Order Issued


                //Implementation
                $projCostCheck = 0;
                if(isset($deptProData->administrative_sanction_amount) && $deptProData->administrative_sanction_amount!='' && $deptProData->administrative_sanction_amount > 0){

                    $projCostCheck =$deptProData->administrative_sanction_amount;

                }else if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                    $projCostCheck =$deptProData->mantri_sanctioned_amount;

                }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){

                    $projCostCheck =$deptProData->cs_sanctioned_amount;

                }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                    $projCostCheck =$deptProData->proposed_tentative_cost;
                }

                if ($deptProData->implementation_start == 1) {
                    $workProcessArr['implementation_yes'] += 1;
                    $workProcessArr['implementation_yes_amount'] = $workProcessArr['implementation_yes_amount'] + (int)$projCostCheck;
                } else if ($deptProData->implementation_start == 0 || $deptProData->implementation_start == '' || $deptProData->implementation_start == NULL) {
                    $workProcessArr['implementation_awaiting'] += 1;
                    $workProcessArr['implementation_awaiting_amount'] =$workProcessArr['implementation_awaiting_amount'] + (int)$projCostCheck;
                }


                $this->db->select('tbl_project_location_mapping.*');
                $this->db->from('tbl_project_location_mapping');
                $this->db->where('tbl_project_location_mapping.project_id',$deptProData->project_id);
                $this->db->where('tbl_project_location_mapping.location_file_type','KML');
                // $this->db->where_in('tbl_project_location_mapping.id', $kmlIDs);
                $query = $this->db->get();
                $getKMLdata= $query->result_array();
                if(!empty($getKMLdata)){
                    foreach($getKMLdata as $kkey=>$kml){
                        if($kkey < 5){
                            $kml['project_title'] =getProjectNameById($kml['project_id']);
                           // array_push($kmlFIlesData,$kml);
                        }
                    }
                }
            }
        }


        if($is_filterApplied == 0 ){
            $kmlFIlesData = array();
            $this->db->select('tbl_project_location_mapping.*');
            $this->db->from('tbl_project_location_mapping');
            $this->db->join('tbl_project','tbl_project.project_id = tbl_project_location_mapping.project_id');
            $this->db->where('tbl_project.executing_agency_id',232);
            $this->db->where('tbl_project_location_mapping.location_file_type','KML');
            $query = $this->db->get();
            $getKMLdata= $query->result_array();
            
            if(!empty($getKMLdata)){
                foreach($getKMLdata as $kkey=>$kml){
                    if($kkey < 5){
                        $kml['project_title'] =getProjectNameById($kml['project_id']);
                       // array_push($kmlFIlesData,$kml);
                    }
                }
            }

        }
        
        $res['kmlLocationData'] = json_encode($kmlFIlesData);
        $sqlProjectPhotoAndVideo = "SELECT  p.project_id, p.project_title, a.agency_name,
                                    CASE   WHEN dd.project_id IS NOT NULL THEN 'Uploaded' 
                                        ELSE 'Pending'
                                    END AS status,
                                    dd.photo_title,
                                    dd.photo_name,
                                    dd.created_on AS photo_created_on,
                                    u.user_full_name AS created_by
                                FROM tbl_project p
                                JOIN tbl_agency a  ON p.executing_agency_id = a.agency_id
                                LEFT JOIN (SELECT d1.* FROM tbl_project_photo d1
                                    INNER JOIN ( SELECT  project_id, MAX(created_on) AS latest_date
                                        FROM tbl_project_photo 
                                        GROUP BY project_id
                                    ) d2 ON d1.project_id = d2.project_id 
                                        AND d1.created_on = d2.latest_date
                                ) dd ON p.project_id = dd.project_id
                                LEFT JOIN tbl_user u 
                                    ON dd.created_by = u.user_id
                    WHERE    p.is_deleted = 0  AND dd.photo_name !='' $whereCondi  GROUP BY p.project_id ";
        $data['ProjectPhotoAndVideoData'] = $this->CommonMdl->rawQueryObj($sqlProjectPhotoAndVideo);
        $data['basicDetails'] = $basicDetailsArr;
        $data['fundingAgency'] = $BudgetTypeData;
        $data['ProjectApproval'] = $ProjectApprovalArr;
        $data['detailedProjectReport'] = $detailedProjectReportArr;
        $data['landAcquisition'] = $landAcquisitionArr;
        $data['techAdministrativeApproval'] = $techAdministrativeApprovalArr;
        $data['tenderDetail'] = $tenderDetailArr;
        $data['tenderPublished'] = $tenderPublishedArr;
        $data['workProcess'] = $workProcessArr;
       
        $res['htmlFilterView'] = $this->load->view('cm_dashboard/newCMDashboardAjax',$data,true);
       
        echo json_encode($res);
        exit;


    }



    public function loadDemandProcessUCData()
        {
            // print_r($this->input->post()); die; // Debugging ke liye
            
            $district_id = $this->input->post('district_id');
            $department_id = $this->input->post('department_id');
            $agency_id = $this->input->post('agency_id');
            $project_id = $this->input->post('project_id');
            $project_category = $this->input->post('project_category');
            $is_critical = $this->input->post('is_critical');
            $switchValue = $this->input->post('switchValue');
            $user_id = $this->session->userdata('cv_user_id');
            $reportType = $this->input->post('report_type');

            // 1. Initial Project Level Filters
             $whereCondi = "";
             $whereCondi .= ' AND p.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $user_id . '  AND allowed_status = 1 ) ';
             $whereCondi .= " AND p.project_status=1 AND p.is_deleted=0 ";
            
            if (!empty($district_id) && is_array($district_id)) {
                    $clean_ids = array_map('intval', $district_id);
                    $ids_string = implode(',', $clean_ids);
                    $whereCondi .= " AND p.project_districts_id IN ($ids_string)";
                    $whereCondipendingplan .= " AND tbl_project.project_districts_id IN ($ids_string)";
                }
                        if (!empty($department_id) && is_array($department_id)) {
                $dept_ids = implode(',', array_map('intval', $department_id));
                
                // Using IN for multiple IDs
                $whereCondi .= " AND (p.project_department_id IN ($dept_ids) OR p.executing_agency_id IN ($dept_ids))";
                $whereCondipendingplan .= " AND tbl_project.project_department_id IN ($dept_ids)";
            }

            // --- Agency Filter ---
            if (!empty($agency_id) && is_array($agency_id)) {
                $agency_ids = implode(',', array_map('intval', $agency_id));
                
                $whereCondi .= " AND p.executing_agency_id IN ($agency_ids)";
                $whereCondipendingplan .= " AND tbl_project.executing_agency_id IN ($agency_ids)";
            }

            // --- Project Filter ---
            if (!empty($project_id) && is_array($project_id)) {
                $proj_ids = implode(',', array_map('intval', $project_id));
                
                $whereCondi .= " AND p.project_id IN ($proj_ids)";
                $whereCondipendingplan .= " AND tbl_project.project_id IN ($proj_ids)";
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
                $whereCondi .= " AND p.mantri_approval = 1 ";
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

             $selectCols = "d.agency_name as department_name";
             $groupBy    = "base.project_department_id";
             $orderBy    = "d.agency_name ASC";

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
                        WHERE 1=1 $donorFilter AND status=1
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

              return  $DemandAndProcessData = $this->CommonMdl->rawQueryObj($sql);

           


           
        }


   }