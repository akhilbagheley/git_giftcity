<?php

use Mpdf\Tag\Em;

defined('BASEPATH') or exit('Not direct script access allowed');

class PSdashboard extends MY_Controller
{

    public function __construct()
    {
        parent::__Construct();
        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }
        $this->load->model('CustomMdl');
        isUserLoggedIn();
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

        // PROJECT PLAN CREATED HERE
        $sqlPending = "SELECT COUNT(DISTINCT tbl_project.project_id) AS planCreatedCnt FROM tbl_project LEFT JOIN tbl_project_task pt ON tbl_project.project_id = pt.project_id  WHERE tbl_project.project_status = 1 AND tbl_project.is_deleted=0  AND pt.project_id IS NOT NULL $whereCondipendingplan";
        $pendingProjectCountArr = $this->CommonMdl->rawQueryObj($sqlPending);
        if (!empty($pendingProjectCountArr)) {
            $data['projectPlanDetailsCreated'] = $pendingProjectCountArr[0]->planCreatedCnt;
        }
        //PROJECT PLAN CREATED  ENDS HERE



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
        $fundingAgencyArr['donor_agency'] = array();
        if (!empty($fundingDataArr)) {
            foreach ($fundingDataArr as $fundData) {
                if ($fundData->agency_role_id == 4) {
                    $fundingAgencyArr['department'] += (float)$fundData->amt;
                    $fundingAgencyArr['department_cnt'] += $fundData->cnt;
                } else {
              
                    $arr['agency_name'] = $fundData->agency_name;
                    $arr['agency_id'] = $fundData->agency_id;
                    $arr['agency_amount'] = (float)$fundData->amt;
                    $arr['agency_cnt'] = $fundData->cnt;
                    array_push($fundingAgencyArr['donor_agency'], $arr);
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
                END) AS diff_76_100,
                COUNT( CASE 
                    WHEN (physical_progress IS NULL OR  physical_progress = 0) AND requiredPhysicalPercentage = 100 
                    THEN 1 
                END) AS diff_0_100

            FROM tbl_project AS p 
            WHERE p.project_status=1 AND p.is_deleted = 0 
            AND p.work_order_issued = 1 
            $whereCondi
        ");
       
        if(!empty($projectdelayaProgresspercent)){
            $data['projectdelayaProgresspercent'] = $projectdelayaProgresspercent[0];
        }else{
            $data['projectdelayaProgresspercent'] = [];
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
        $ProjectApprovalArr['cs_committee_pending_amt'] = 0;
        $ProjectApprovalArr['cs_committee_not_required_cnt'] = 0;
        $ProjectApprovalArr['cs_committee_not_required_amt'] = 0;
        $ProjectApprovalArr['cs_committee_not_updated_cnt'] = 0;


        $ProjectApprovalArr['sfc_efc_psc_completed_cnt'] = 0;
        $ProjectApprovalArr['sfc_efc_psc_completed_amt'] = 0;
        $ProjectApprovalArr['sfc_efc_psc_pending_cnt'] = 0;
        $ProjectApprovalArr['sfc_efc_psc_pending_amt'] = 0;
        $ProjectApprovalArr['sfc_efc_psc_not_required_cnt'] = 0;
        $ProjectApprovalArr['sfc_efc_psc_not_required_amt'] = 0;
        $ProjectApprovalArr['sfc_efc_psc_not_updated_cnt'] = 0;

        $ProjectApprovalArr['mantri_completed_cnt'] = 0;
        $ProjectApprovalArr['mantri_completed_amt'] = 0;
        $ProjectApprovalArr['mantri_pending_cnt'] = 0;
        $ProjectApprovalArr['mantri_pending_amt'] = 0;
        $ProjectApprovalArr['mantri_not_required_cnt'] = 0;
        $ProjectApprovalArr['mantri_not_required_amt'] = 0;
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
               
                if ($deptProData->committee_approval == 1) { //completed
                    $ProjectApprovalArr['cs_committee_completed_cnt'] += 1;
                    if ($deptProData->pro_group_type != 2) {
                        $ProjectApprovalArr['cs_committee_completed_amt'] += (float)$deptProData->cs_sanctioned_amount;
                    }
                } else if ($deptProData->committee_approval == 2) { //pending
                    $ProjectApprovalArr['cs_committee_pending_cnt'] += 1;
                    $projCostCheck = 0;
                        if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                            $projCostCheck =$deptProData->mantri_sanctioned_amount;
                        }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){
                            $projCostCheck =$deptProData->cs_sanctioned_amount;
                        }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                            $projCostCheck =$deptProData->proposed_tentative_cost;
                        }
                        $ProjectApprovalArr['cs_committee_pending_amt'] =  $ProjectApprovalArr['cs_committee_pending_amt']+(Int) $projCostCheck;
                   
                } else if ($deptProData->committee_approval == 3) { //not required
                    $ProjectApprovalArr['cs_committee_not_required_cnt'] += 1;
                    $projCostCheck = 0;
                        if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                            $projCostCheck =$deptProData->mantri_sanctioned_amount;
                        }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){
                            $projCostCheck =$deptProData->cs_sanctioned_amount;
                        }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                            $projCostCheck =$deptProData->proposed_tentative_cost;
                        }
                        $ProjectApprovalArr['cs_committee_not_required_amt'] =  $ProjectApprovalArr['cs_committee_not_required_amt']+(Int) $projCostCheck;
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
                    $projCostCheck = 0;
                        if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                            $projCostCheck =$deptProData->mantri_sanctioned_amount;
                        }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){
                            $projCostCheck =$deptProData->cs_sanctioned_amount;
                        }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                            $projCostCheck =$deptProData->proposed_tentative_cost;
                        }
                        $ProjectApprovalArr['sfc_efc_psc_pending_amt'] =  $ProjectApprovalArr['sfc_efc_psc_pending_amt']+(Int) $projCostCheck;

                } else if ($deptProData->sfc_efc_psc_approvals == 3) { //not required
                    $ProjectApprovalArr['sfc_efc_psc_not_required_cnt'] += 1;
                    $projCostCheck = 0;
                        if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                            $projCostCheck =$deptProData->mantri_sanctioned_amount;
                        }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){
                            $projCostCheck =$deptProData->cs_sanctioned_amount;
                        }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                            $projCostCheck =$deptProData->proposed_tentative_cost;
                        }
                        $ProjectApprovalArr['sfc_efc_psc_not_required_amt'] =  $ProjectApprovalArr['sfc_efc_psc_not_required_amt']+(Int) $projCostCheck;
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
                    $projCostCheck = 0;
                        if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                            $projCostCheck =$deptProData->mantri_sanctioned_amount;
                        }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){
                            $projCostCheck =$deptProData->cs_sanctioned_amount;
                        }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                            $projCostCheck =$deptProData->proposed_tentative_cost;
                        }
                        $ProjectApprovalArr['mantri_pending_amt'] =  $ProjectApprovalArr['mantri_pending_amt']+(Int) $projCostCheck;


                } else if ($deptProData->mantri_approval == 3) { //not required
                    $ProjectApprovalArr['mantri_not_required_cnt'] += 1;
                    $projCostCheck = 0;
                        if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                            $projCostCheck =$deptProData->mantri_sanctioned_amount;
                        }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){
                            $projCostCheck =$deptProData->cs_sanctioned_amount;
                        }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                            $projCostCheck =$deptProData->proposed_tentative_cost;
                        }
                        $ProjectApprovalArr['mantri_not_required_amt'] =  $ProjectApprovalArr['mantri_not_required_amt']+(Int) $projCostCheck;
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
                } else if ($deptProData->agreement_signed == 0 && $deptProData->agreement_signed != NULL) {
                    $workProcessArr['agreement_signed_awaiting'] += 1;
                }
                 else if ($deptProData->agreement_signed == NULL) {
                    $workProcessArr['agreement_not_updated'] += 1;
                }
                //end Agreement Signed
                //Agreement Amount (In Cr.​)
                $workProcessArr['agreement_amount'] += (float)$deptProData->agreement_amount;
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
        // $DashboardReportingAjaxReqArr = $this->DashboardReportingAjaxReq('array');

        // $data['projectPlanDetailsCreated'] = $DashboardReportingAjaxReqArr['createdCnt'];
        
        $data['basicDetails'] = $basicDetailsArr;
        $data['fundingAgency'] = $fundingAgencyArr;
        $data['ProjectApproval'] = $ProjectApprovalArr;
        $data['detailedProjectReport'] = $detailedProjectReportArr;
        $data['landAcquisition'] = $landAcquisitionArr;
        $data['techAdministrativeApproval'] = $techAdministrativeApprovalArr;
        $data['tenderDetail'] = $tenderDetailArr;
        $data['tenderPublished'] = $tenderPublishedArr;
        $data['workProcess'] = $workProcessArr;
      
        $this->load->view('psDashboard',$data);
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
            $whereCondipendingplan .= " AND (tbl_project.project_department_id IN($departmentIds) OR tbl_project.executing_agency_id IN($departmentIds))";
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
                $districtConds[] = " FIND_IN_SET(" . (int)$districtId . ", tbl_project.project_districts_id)";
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
            $whereCondipendingplan .= " AND NOT FIND_IN_SET(223, tbl_project.budget_type)";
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
        
        $fundingDataArr = $this->CommonMdl->rawQueryObj($sqlFunding);

        // print_data($fundingDataArr);

        // PROJECT PLAN CREATED HERE
        $sqlPending = "SELECT COUNT(DISTINCT tbl_project.project_id) AS planCreatedCnt FROM tbl_project LEFT JOIN tbl_project_task pt ON tbl_project.project_id = pt.project_id  WHERE tbl_project.project_status = 1 AND tbl_project.is_deleted=0  AND pt.project_id IS NOT NULL $whereCondipendingplan";
        // print_data($sqlPending);
        $pendingProjectCountArr = $this->CommonMdl->rawQueryObj($sqlPending);


        if (!empty($pendingProjectCountArr)) {
            $data['projectPlanDetailsCreated'] = $pendingProjectCountArr[0]->planCreatedCnt;
        }
        //PROJECT PLAN CREATED  ENDS HERE


        // PROJECT PLAN NOT CREATED HERE
        $sqlPending = "SELECT COUNT(DISTINCT tbl_project.project_id) AS pendingCnt FROM tbl_project LEFT JOIN tbl_project_task pt ON tbl_project.project_id = pt.project_id  WHERE tbl_project.project_status = 1 AND tbl_project.is_deleted=0 AND tbl_project.tender_successful = 1 AND pt.project_id IS NULL $whereCondipendingplan";
      
        $pendingProjectCountArr = $this->CommonMdl->rawQueryObj($sqlPending);
        if (!empty($pendingProjectCountArr)) {
            $data['projectPlanPending'] = $pendingProjectCountArr[0]->pendingCnt;
        }
        // PROJECT PLAN NOT CREATED  ENDS HERE
        
        $fundingAgencyArr = [];
        $fundingAgencyArr['department_cnt'] = 0;
        $fundingAgencyArr['department'] = 0;
        $fundingAgencyArr['donor_agency'] = array();
        if (!empty($fundingDataArr)) {
            foreach ($fundingDataArr as $fundData) {
                if ($fundData->agency_role_id == 4) {
                    $fundingAgencyArr['department'] += (float)$fundData->amt;
                    $fundingAgencyArr['department_cnt'] += $fundData->cnt;
                } else {
              
                    $arr['agency_name'] = $fundData->agency_name;
                    $arr['agency_id'] = $fundData->agency_id;
                    $arr['agency_amount'] = (float)$fundData->amt;
                    $arr['agency_cnt'] = $fundData->cnt;
                    array_push($fundingAgencyArr['donor_agency'], $arr);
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
                END) AS diff_76_100,
                COUNT( CASE 
                    WHEN (physical_progress IS NULL OR  physical_progress = 0) AND requiredPhysicalPercentage = 100 
                    THEN 1 
                END) AS diff_0_100

            FROM tbl_project AS p 
            WHERE p.project_status=1 AND p.is_deleted = 0 
            AND p.work_order_issued = 1 
            $whereCondi
        ");
       
        if(!empty($projectdelayaProgresspercent)){
            $data['projectdelayaProgresspercent'] = $projectdelayaProgresspercent[0];
        }else{
            $data['projectdelayaProgresspercent'] = [];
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
        $ProjectApprovalArr['cs_committee_pending_amt'] = 0;
        $ProjectApprovalArr['cs_committee_not_required_cnt'] = 0;
        $ProjectApprovalArr['cs_committee_not_required_amt'] = 0;
        $ProjectApprovalArr['cs_committee_not_updated_cnt'] = 0;

        $ProjectApprovalArr['sfc_efc_psc_completed_cnt'] = 0;
        $ProjectApprovalArr['sfc_efc_psc_completed_amt'] = 0;
        $ProjectApprovalArr['sfc_efc_psc_pending_cnt'] = 0;
        $ProjectApprovalArr['sfc_efc_psc_pending_amt'] = 0;
        $ProjectApprovalArr['sfc_efc_psc_not_required_cnt'] = 0;
        $ProjectApprovalArr['sfc_efc_psc_not_required_amt'] = 0;
        $ProjectApprovalArr['sfc_efc_psc_not_updated_cnt'] = 0;

        $ProjectApprovalArr['mantri_completed_cnt'] = 0;
        $ProjectApprovalArr['mantri_completed_amt'] = 0;
        $ProjectApprovalArr['mantri_pending_cnt'] = 0;
        $ProjectApprovalArr['mantri_pending_amt'] = 0;
        $ProjectApprovalArr['mantri_not_required_cnt'] = 0;
        $ProjectApprovalArr['mantri_not_required_amt'] = 0;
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
                        $basicDetailsArr['total_project_cost'] = $basicDetailsArr['total_project_cost'] +(Int) $projCostCheck;;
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
               
                if ($deptProData->committee_approval == 1) { //completed
                    $ProjectApprovalArr['cs_committee_completed_cnt'] += 1;
                    if ($deptProData->pro_group_type != 2) {
                        $ProjectApprovalArr['cs_committee_completed_amt'] += (float)$deptProData->cs_sanctioned_amount;
                    }
                } else if ($deptProData->committee_approval == 2) { //pending
                    $ProjectApprovalArr['cs_committee_pending_cnt'] += 1;
                    $projCostCheck = 0;
                        if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                            $projCostCheck =$deptProData->mantri_sanctioned_amount;
                        }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){
                            $projCostCheck =$deptProData->cs_sanctioned_amount;
                        }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                            $projCostCheck =$deptProData->proposed_tentative_cost;
                        }
                        $ProjectApprovalArr['cs_committee_pending_amt'] =  $ProjectApprovalArr['cs_committee_pending_amt']+(Int) $projCostCheck;
                   
                } else if ($deptProData->committee_approval == 3) { //not required
                    $ProjectApprovalArr['cs_committee_not_required_cnt'] += 1;
                    $projCostCheck = 0;
                        if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                            $projCostCheck =$deptProData->mantri_sanctioned_amount;
                        }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){
                            $projCostCheck =$deptProData->cs_sanctioned_amount;
                        }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                            $projCostCheck =$deptProData->proposed_tentative_cost;
                        }
                        $ProjectApprovalArr['cs_committee_not_required_amt'] =  $ProjectApprovalArr['cs_committee_not_required_amt']+(Int) $projCostCheck;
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
                    $projCostCheck = 0;
                        if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                            $projCostCheck =$deptProData->mantri_sanctioned_amount;
                        }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){
                            $projCostCheck =$deptProData->cs_sanctioned_amount;
                        }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                            $projCostCheck =$deptProData->proposed_tentative_cost;
                        }
                        $ProjectApprovalArr['sfc_efc_psc_pending_amt'] =  $ProjectApprovalArr['sfc_efc_psc_pending_amt']+(Int) $projCostCheck;

                } else if ($deptProData->sfc_efc_psc_approvals == 3) { //not required
                    $ProjectApprovalArr['sfc_efc_psc_not_required_cnt'] += 1;
                    $projCostCheck = 0;
                        if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                            $projCostCheck =$deptProData->mantri_sanctioned_amount;
                        }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){
                            $projCostCheck =$deptProData->cs_sanctioned_amount;
                        }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                            $projCostCheck =$deptProData->proposed_tentative_cost;
                        }
                        $ProjectApprovalArr['sfc_efc_psc_not_required_amt'] =  $ProjectApprovalArr['sfc_efc_psc_not_required_amt']+(Int) $projCostCheck;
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
                    $projCostCheck = 0;
                        if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                            $projCostCheck =$deptProData->mantri_sanctioned_amount;
                        }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){
                            $projCostCheck =$deptProData->cs_sanctioned_amount;
                        }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                            $projCostCheck =$deptProData->proposed_tentative_cost;
                        }
                        $ProjectApprovalArr['mantri_pending_amt'] =  $ProjectApprovalArr['mantri_pending_amt']+(Int) $projCostCheck;


                } else if ($deptProData->mantri_approval == 3) { //not required
                    $ProjectApprovalArr['mantri_not_required_cnt'] += 1;
                    $projCostCheck = 0;
                        if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                            $projCostCheck =$deptProData->mantri_sanctioned_amount;
                        }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){
                            $projCostCheck =$deptProData->cs_sanctioned_amount;
                        }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                            $projCostCheck =$deptProData->proposed_tentative_cost;
                        }
                        $ProjectApprovalArr['mantri_not_required_amt'] =  $ProjectApprovalArr['mantri_not_required_amt']+(Int) $projCostCheck;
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
                } else if ($deptProData->agreement_signed == 0 && $deptProData->agreement_signed != NULL) {
                    $workProcessArr['agreement_signed_awaiting'] += 1;
                }
                 else if ($deptProData->agreement_signed == NULL) {
                    $workProcessArr['agreement_not_updated'] += 1;
                }
                //end Agreement Signed
                //Agreement Amount (In Cr.​)
                $workProcessArr['agreement_amount'] += (float)$deptProData->agreement_amount;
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
        // $DashboardReportingAjaxReqArr = $this->DashboardReportingAjaxReq('array');
        // $data['projectPlanDetailsCreated'] = $DashboardReportingAjaxReqArr['createdCnt'];
        
        $data['basicDetails'] = $basicDetailsArr;
        $data['fundingAgency'] = $fundingAgencyArr;
        $data['ProjectApproval'] = $ProjectApprovalArr;
        $data['detailedProjectReport'] = $detailedProjectReportArr;
        $data['landAcquisition'] = $landAcquisitionArr;
        $data['techAdministrativeApproval'] = $techAdministrativeApprovalArr;
        $data['tenderDetail'] = $tenderDetailArr;
        $data['tenderPublished'] = $tenderPublishedArr;
        $data['workProcess'] = $workProcessArr;
               
        $filterView = $this->load->view('ajax/PsDashboardAjaxView',$data,true);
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
        if($committee_approval!='' ){
              $whereCondi .= " AND tbl_project.committee_approval=$committee_approval";
        }
        if($mantri_approval!='' ){
            $whereCondi .= " AND tbl_project.mantri_approval=$mantri_approval";
        }
        if($divisional_approval!='' ){
            $whereCondi .= " AND tbl_project.division_committee_approval=$divisional_approval";
        }


        if($whichpopup=='otherAgency'){
            $whereCondi .= " AND (FIND_IN_SET(224, tbl_project.budget_type) OR FIND_IN_SET(228, tbl_project.budget_type) OR FIND_IN_SET(230, tbl_project.budget_type) OR FIND_IN_SET(231, tbl_project.budget_type) )";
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

        $sql = "SELECT tbl_project.* FROM tbl_project  WHERE tbl_project.project_status = 1 AND tbl_project.is_deleted=0 AND  tbl_project.work_order_issued=1 $whereCondi ";
       
        $data = [];
        $data['deptProArr'] = $this->CommonMdl->rawQueryObj($sql);
       
        $data['whichpopup'] = $whichpopup;
        $data['categoryId'] = $project_category_id;
        $data['deptAmtkeyValArr'] = $deptAmounts;
        
        $htmlReporting = $this->load->view('dashboard/popupModal/physical_progress_tbl', $data, TRUE);
        echo $htmlReporting;
        
    }
    

}

//Meeting function end here