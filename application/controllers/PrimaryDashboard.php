<?php

use Mpdf\Tag\Em;

defined('BASEPATH') or exit('Not direct script access allowed');

class PrimaryDashboard extends MY_Controller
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

    protected function getBaseProjectSQL()
    {
        $userId = (int)$this->session->userdata('cv_user_id');

        return " WHERE p.project_status = 1
             AND p.is_deleted = 0
             AND p.project_id IN (
                 SELECT project_id FROM tbl_user_project
                 WHERE user_id = $userId AND allowed_status = 1
             ) ";
    }
    private function _getFilters()
    {
        $switch_fund_type = $this->input->post('switch_fund_type');
        $district_id             = $this->input->post('district_id');
        $department_id           = $this->input->post('department_id');
        $agency_id               = $this->input->post('agency_id');
        $project_id              = $this->input->post('project_id');
        $is_critical             = $this->input->post('is_critical');
        $project_category_id     = $this->input->post('project_category_id');
        $project_priority        = $this->input->post('project_priority');
        $national_priority       = $this->input->post('national_priority');
        $infrastructure_type     = $this->input->post('infrastructure_type');
        $monitoring_time         = $this->input->post('monitoring_time');
        $committee_approval      = $this->input->post('committee_approval');
        $mantri_approval         = $this->input->post('mantri_approval');
        $budget_type             = $this->input->post('budget_type');
        $sfc_efc_psc_type        = $this->input->post('sfc_efc_psc_type');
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

        if (!empty($sfc_efc_psc_type)) {
            $condi .= " AND p.sfc_efc_psc_type = " . $this->db->escape($sfc_efc_psc_type);
        }

        if (!empty($sfc_efc_psc_approvals)) {
            $condi .= " AND p.sfc_efc_psc_approvals = " . (int)$sfc_efc_psc_approvals;
        }

        if ($switch_fund_type == '223') {
            $condi .= " AND FIND_IN_SET('223', p.budget_type) > 0";
        } elseif ($switch_fund_type === '0') {
            $condi .= " AND (FIND_IN_SET('223', p.budget_type) = 0 OR p.budget_type IS NULL OR p.budget_type = '')";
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

        // if ($national_priority !== '' && $national_priority !== '--Select--') {
        //     $condi .= " AND p.national_priority = " . (int)$national_priority;
        // }

        // if ($infrastructure_type !== '' && $infrastructure_type !== '--Select--') {
        //     $condi .= " AND p.infrastructure_type = " . (int)$infrastructure_type;
        // }

        // if ($monitoring_time !== '' && $monitoring_time !== '--Select--') {
        //     $condi .= " AND p.monitoring_time = " . (int)$monitoring_time;
        // }

        if ($project_priority !== '' && $project_priority !== '--Select--') {
            $condi .= " AND p.project_priority = " . (int)$project_priority;
        }

        // if ($budget_type !== '') {
        //     $condi .= " AND FIND_IN_SET(" . $this->db->escape($budget_type) . ", p.budget_type)";
        // }

        // if ($sfc_efc_psc_type !== '') {
        //     $condi .= " AND p.sfc_efc_psc_type = " . $this->db->escape($sfc_efc_psc_type);
        // }

        if ($sfc_efc_psc_approvals !== '') {
            $condi .= " AND p.sfc_efc_psc_approvals = " . (int)$sfc_efc_psc_approvals;
        }

        if ($dpr_status !== '') {
            $condi .= " AND p.dpr_status = " . (int)$dpr_status;
        }

        // if ($technical_sanction !== '') {
        //     $condi .= " AND p.technical_sanction = " . (int)$technical_sanction;
        // }

        // if ($administrative_sanction !== '') {
        //     $condi .= " AND p.administrative_sanction = " . (int)$administrative_sanction;
        // }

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

        return $condi;
    }


    public function index()
    {
        $userId = (int)$this->session->userdata('cv_user_id');
        $data['title'] = 'Primary Dashboard';
        $data['content'] = 'primary_dashboard';
        $data['district_list'] = $this->PMISModel->getDistrict($userId);
        $data['department_list'] = $this->PMISModel->getDepartment($userId);
        $data['agency_list'] = $this->PMISModel->getAgency($userId);
        $data['project_list'] = $this->PMISModel->getProjects($userId);
        $data['Category_List'] = $this->PMISModel->getCategory($userId);
        $this->load->view('primary_dashboard/index', $data);
    }
    public function summaryTabViewPageAjax()
    {

        $condi = $this->_getFilters();

        $data['title'] = 'AjaxView';

        $getDepartmentAgency = $this->getDepartmentAgency($condi);
        $data['getDepartment'] = $getDepartmentAgency['getDepartment'];
        $data['getAgency'] = $getDepartmentAgency['getAgency'];


        $totalProjects = $this->getTotalProject($condi);
        $data['total_project'] = $totalProjects['totalProject'];
        $data['totalAmount'] = $totalProjects['totalAmount'];
       

        $getSimhasthProject = $this->getSimhasthProject($condi);
        $data['simhasthProject'] = $getSimhasthProject['simhasthProject'];
        $data['nonSimhasthProject'] = $getSimhasthProject['nonSimhasthProject'];

        $getInfrastructureTypeProject = $this->getInfrastructureTypeProject($condi);
        $data['infrastructureTemporaryProject'] = $getInfrastructureTypeProject['infrastructureTemporaryProject'];
        $data['infrastructurePermanentProject'] = $getInfrastructureTypeProject['infrastructurePermanentProject'];

        $getMonitoringFrequery = $this->getMonitoringFrequery($condi);
        $data['weeklyMonitoring'] = $getMonitoringFrequery['weeklyMonitoring'];
        $data['halfMonthMonitoring'] = $getMonitoringFrequery['halfMonthMonitoring'];
        $data['MonthltMonitoring'] = $getMonitoringFrequery['MonthltMonitoring'];


        $getProjectPriority = $this->getProjectPriority($condi);
        $data['high_priority'] = $getProjectPriority['high_priority'];
        $data['medium_priority'] = $getProjectPriority['medium_priority'];
        $data['low_priority'] = $getProjectPriority['low_priority'];

        $getProjectCritical = $this->getProjectCritical($condi);
        $data['ProjectCriticalYes'] = $getProjectCritical['ProjectCriticalYes'];
        $data['ProjectCriticalNo'] = $getProjectCritical['ProjectCriticalNo'];


        $getProjectLifecycleFunnel = $this->getProjectLifecycleFunnel($condi);
        $data['underDpr'] = $getProjectLifecycleFunnel['underDpr'];
        $data['underTendering'] = $getProjectLifecycleFunnel['underTendering'];
        $data['woIssued'] = $getProjectLifecycleFunnel['woIssued'];
        $data['pendingToStart'] = $getProjectLifecycleFunnel['pendingToStart'];
        $data['implementation'] = $getProjectLifecycleFunnel['implementation'];
        $data['completed'] = $getProjectLifecycleFunnel['completed'];
        $data['projectsTendered'] = $getProjectLifecycleFunnel['projectsTendered'];
        $data['technicalEvaluationCompleted'] = $getProjectLifecycleFunnel['technicalEvaluationCompleted'];
        $data['financialEvaluationCompleted'] = $getProjectLifecycleFunnel['financialEvaluationCompleted'];
        $data['financialSanctionCompleted'] = $getProjectLifecycleFunnel['financialSanctionCompleted'];
        $data['tenderSuccessful'] = $getProjectLifecycleFunnel['tenderSuccessful'];
        $data['loaIssued'] = $getProjectLifecycleFunnel['loaIssued'];
        $data['agreementSigned'] = $getProjectLifecycleFunnel['agreementSigned'];
        $data['implementStart'] = $getProjectLifecycleFunnel['implementStart'];



        $getProjectFeature = $this->getProjectFeature($condi);
        $data['criticalProject'] = $getProjectFeature['criticalProject'];
        $data['CMProject'] = $getProjectFeature['CMProject'];
        $data['nationalPriorityProject'] = $getProjectFeature['nationalPriorityProject'];

        $getFundDistribution = $this->getFundDistribution1($condi);
        // $getFundDistribution = $this->getFundDistribution($condi);
        $data['totalProjects'] = $getFundDistribution['totalProjects'];
        $data['department']    = $getFundDistribution['department'];
        $data['agencyWise']    = $getFundDistribution['agencyWise'];
        $data['noAgency']      = $getFundDistribution['noAgency'];
        // print_data($getFundDistribution1);
        $getFundDistribution1 = $this->getFundDistribution($condi);
        // $data['department'] = $getFundDistribution['department'];
        // $data['simhasth'] = $getFundDistribution['simhasth'];
        // $data['ppp'] = $getFundDistribution['ppp'];
        // $data['amrut'] = $getFundDistribution['amrut'];
        // $data['csr'] = $getFundDistribution['csr'];
        // $data['mandir'] = $getFundDistribution['mandir'];
        // $data['ncap'] = $getFundDistribution['ncap'];
        // $data['noAgency'] = $getFundDistribution['noAgency'];
        // echo "<pre>";
        // print_r($data['getFundDistribution']);

        $getDivisionalCommittee = $this->getDivisionalCommittee($condi);
        $data['dcCompleted'] = $getDivisionalCommittee['dcCompleted'];
        $data['dcPending'] = $getDivisionalCommittee['dcPending'];
        $data['dcNotRequired'] = $getDivisionalCommittee['dcNotRequired'];
        $data['dcNotUpdated'] = $getDivisionalCommittee['dcNotUpdated'];

        $getCSCommittee = $this->getCSCommittee($condi);
        $data['csCompleted'] = $getCSCommittee['csCompleted'];
        $data['divisionalCompleted'] = $getCSCommittee['divisionalCompleted'];
        $data['csPending'] = $getCSCommittee['csPending'];
        $data['DivisionalPending'] = $getCSCommittee['DivisionalPending'];
        $data['DivisionalNotRequired'] = $getCSCommittee['DivisionalNotRequired'];
        $data['csNotRequired'] = $getCSCommittee['csNotRequired'];
        $data['csNotUpdated'] = $getCSCommittee['csNotUpdated'];

        $getMantri_approval = $this->getMantri_approval($condi);
        $data['mantriCompleted'] = $getMantri_approval['mantriCompleted'];
        $data['mantriPending'] = $getMantri_approval['mantriPending'];
        $data['mantricsPending'] = $getMantri_approval['mantricsPending'];
        $data['mantriDivisionalPending'] = $getMantri_approval['mantriDivisionalPending'];
        $data['mantriNotRequired'] = $getMantri_approval['mantriNotRequired'];
        $data['mantriNotUpdated'] = $getMantri_approval['mantriNotUpdated'];

        $getDPR = $this->getDPR($condi);
        $data['dprCompleted'] = $getDPR['dprCompleted'];
        $data['dprPending'] = $getDPR['dprPending'];
        $data['dprTenderWithoutDpr'] = $getDPR['dprTenderWithoutDpr'];
        $data['dprNotRequired'] = $getDPR['dprNotRequired'];
        $data['dprNotUpdated'] = $getDPR['dprNotUpdated'];


        $get_sfc_efc_psc_approvals = $this->get_sfc_efc_psc_approvals($condi);
        $data['sfcCompleted'] = $get_sfc_efc_psc_approvals['sfcCompleted'];
        $data['sfcPending'] = $get_sfc_efc_psc_approvals['sfcPending'];
        $data['sfcNotRequired'] = $get_sfc_efc_psc_approvals['sfcNotRequired'];
        $data['sfcNotUpdated'] = $get_sfc_efc_psc_approvals['sfcNotUpdated'];

        $getProjectCategory = $this->getProjectCategory($condi);
        $data['projectCategory'] = $getProjectCategory['projectCategory'];

        $getProjectBasicType = $this->getProjectBasicType($condi);
        $data['ProjectBasicType'] = $getProjectBasicType['projectBasicType'];

        $getProjectAreaType = $this->getProjectAreaType($condi);
        $data['ProjectAreaType'] = $getProjectAreaType['projectAreaType'];

        $getContractorOnboarding = $this->getContractorOnboarding($condi);
        $data['venderOnboardYes'] = $getContractorOnboarding['venderOnboardYes'];
        $data['venderOnboardNo'] = $getContractorOnboarding['venderOnboardNo'];
        $data['venderOnboardNotUpdated'] = $getContractorOnboarding['venderOnboardNotUpdated'];

        $data['loiIssuedYes'] = $getContractorOnboarding['loiIssuedYes'];
        $data['loiPendingFsCompleted'] = $getContractorOnboarding['loiPendingFsCompleted'];
        $data['loiPendingFsPending'] = $getContractorOnboarding['loiPendingFsPending'];
        $data['loiIssuedNotUpdated'] = $getContractorOnboarding['loiIssuedNotUpdated'];

        $data['agreementSignedYes'] = $getContractorOnboarding['agreementSignedYes'];
        $data['agreementPendingLOICompleted'] = $getContractorOnboarding['agreementPendingLOICompleted'];
        $data['agreementPendingLOIPending'] = $getContractorOnboarding['agreementPendingLOIPending'];
        $data['agreementSignedNotUpdated'] = $getContractorOnboarding['agreementSignedNotUpdated'];

        $data['workOrderIssuedYes'] = $getContractorOnboarding['workOrderIssuedYes'];
        $data['workOrderPending'] = $getContractorOnboarding['workOrderPending'];
        $data['workOrderPendingAgreementeIssued'] = $getContractorOnboarding['workOrderPendingAgreementeIssued'];
        $data['workOrderPendingLOAIssued'] = $getContractorOnboarding['workOrderPendingLOAIssued'];
        $data['workOrderIssuedNotUpdated'] = $getContractorOnboarding['workOrderIssuedNotUpdated'];

        // IMPLEMENT STARTED 
        $data['IMPLEMENTSTARTEDYes']        = $getContractorOnboarding['IMPLEMENTSTARTEDYes'];
        $data['IMPLEMENTSTARTEDNO']        = $getContractorOnboarding['IMPLEMENTSTARTEDNO'];
        $data['IMPLEMENTSTARTEDNotRequried']        = $getContractorOnboarding['IMPLEMENTSTARTEDNotRequried'];
        $data['IMPLEMENTSTARTEDNotUpdated']        = $getContractorOnboarding['IMPLEMENTSTARTEDNotUpdated'];





        $getTechnicalSanction = $this->getTechnicalSanction($condi);
        $data['TechnicalCompleted'] = $getTechnicalSanction['TechnicalCompleted'];
        $data['TechnicalPending'] = $getTechnicalSanction['TechnicalPending'];
        $data['TechnicalDPRPending'] = $getTechnicalSanction['TechnicalDPRPending'];
        $data['TechnicalNotRequired'] = $getTechnicalSanction['TechnicalNotRequired'];
        $data['TechnicalNotUpdated'] = $getTechnicalSanction['TechnicalNotUpdated'];

        $getAdministrativeApproval = $this->getAdministrativeApproval($condi);
        $data['asCompleted'] = $getAdministrativeApproval['asCompleted'];
        $data['asPending'] = $getAdministrativeApproval['asPending'];
        $data['asNotRequired'] = $getAdministrativeApproval['asNotRequired'];
        $data['asNotUpdated'] = $getAdministrativeApproval['asNotUpdated'];

        $getTenderCall = $this->getTenderCall($condi);
        $data['tender_published'] = $getTenderCall['tender_published'];
        $data['tenderSummary'] = $getTenderCall['tenderSummary'];

        $getTechinalEvaluation = $this->getTechinalEvaluation($condi);
        $data['technical_evaluationCompleted'] = $getTechinalEvaluation['technical_evaluationCompleted'];
        $data['technical_evaluationPending'] = $getTechinalEvaluation['technical_evaluationPending'];
        $data['technical_evaluationNotUpdated'] = $getTechinalEvaluation['technical_evaluationNotUpdated'];

        $data['financial_evaluationCompleted'] = $getTechinalEvaluation['financial_evaluationCompleted'];
        $data['financial_evaluationPendingTeCompleted'] = $getTechinalEvaluation['financial_evaluationPendingTeCompleted'];
        $data['financial_evaluationPendingTePending'] = $getTechinalEvaluation['financial_evaluationPendingTePending'];
        $data['financial_evaluationNotUpdated'] = $getTechinalEvaluation['financial_evaluationNotUpdated'];

        $data['financial_sanctionCompleted'] = $getTechinalEvaluation['financial_sanctionCompleted'];
        $data['financial_sanctionPendingFeCompleted'] = $getTechinalEvaluation['financial_sanctionPendingFeCompleted'];
        $data['financial_sanctionPendingTePending'] = $getTechinalEvaluation['financial_sanctionPendingTePending'];
        $data['financial_sanctionPendingFePending'] = $getTechinalEvaluation['financial_sanctionPendingFePending'];
        $data['financial_sanctionNotUpdated'] = $getTechinalEvaluation['financial_sanctionNotUpdated'];

        $getProjectPlan = $this->getProjectPlan($condi);
        $data['planCreated'] = $getProjectPlan['planCreated'];
        $data['planPending'] = $getProjectPlan['planPending'];
        // $data['planPendingWoIssued'] = $getProjectPlan['planPendingWoIssued'];
        // $data['planPendingWoNotIssued'] = $getProjectPlan['planPendingWoNotIssued'];

        $getImplementation = $this->getImplementation($condi);
        $data['implementationStart'] = $getImplementation['implementationStart'];
        $data['implementationPendingWoIssued'] = $getImplementation['implementationPendingWoIssued'];
        $data['implementationPendingWoPending'] = $getImplementation['implementationPendingWoPending'];

        $getNoc = $this->getNoc($condi);
        $data['nocDistinct'] = $getNoc['nocDistinct'];
        $data['nocTotal'] = $getNoc['nocTotal'];
        $data['nocCompleted'] = $getNoc['nocCompleted'];
        $data['nocPending'] = $getNoc['nocPending'];
        $data['nocNotRequired'] = $getNoc['nocNotRequired'];
        $data['sqlRequired'] = $getNoc['sqlRequired'];



        $getSimhasthFundDemand = $this->getSimhasthFundDemand($condi);
        $data['simhasthDemand'] = $getSimhasthFundDemand['simhasthDemand'];
        $data['simhasthProcessed'] = $getSimhasthFundDemand['simhasthProcessed'];
        $data['simhasthPending'] = $getSimhasthFundDemand['simhasthPending'];

        $getLAFundDemand = $this->getLAFundDemand($condi);
        $data['LADemand'] = $getLAFundDemand['LADemand'];
        $data['LAProcessed'] = $getLAFundDemand['LAProcessed'];
        $data['LAPending'] = $getLAFundDemand['LAPending'];


        $invoice = $this->invoice($condi);
        $data['distinctInvoiceRaised'] = $invoice['distinctInvoiceRaised'];
        $data['totalInvoiceRaised'] = $invoice['totalInvoiceRaised'];
        $data['distinctInvoiceProcessed'] = $invoice['distinctInvoiceProcessed'];
        $data['totalInvoiceProcessed'] = $invoice['totalInvoiceProcessed'];
        $data['projectNoInvoiceRaised'] = $invoice['projectNoInvoiceRaised'];
        $data['projectNoInvoiceProcessed'] = $invoice['projectNoInvoiceProcessed'];

        $uc = $this->uc($condi);
        $data['ucCreatedCount'] = $uc['ucCreatedCount'];
        $data['ucNotCreatedCount'] = $uc['ucNotCreatedCount'];
        // $data['ProjectWhereNoUCSubmittedCount'] = $uc['ProjectWhereNoUCSubmittedCount'];
        // $data['UCPendingCount'] = $uc['UCPendingCount'];


        $insepctionStatus = $this->insepctionStatus($condi);
        $data['inspectionCover'] = $insepctionStatus['inspectionCover'];
        $data['inspectionYetCover'] = $insepctionStatus['inspectionYetCover'];
        $data['noPhysicalProgress'] = $insepctionStatus['noPhysicalProgress'];
        $data['Totalinspection'] = $insepctionStatus['Totalinspection'];
        $data['ATRSubmitted'] = $insepctionStatus['ATRSubmitted'];
        $data['scnIssued'] = $insepctionStatus['scnIssued'];
        $data['scnClosed'] = $insepctionStatus['scnClosed'];

        $getDesignDrawing = $this->getDesignDrawing($condi);
        $data['totalDesignDrawing'] = $getDesignDrawing['totalDesignDrawing'];
        $data['pendingDesignDrawing'] = $getDesignDrawing['pendingDesignDrawing'];
        $data['approvedDesignDrawing'] = $getDesignDrawing['approvedDesignDrawing'];
        $data['rejectedDesignDrawing'] = $getDesignDrawing['rejectedDesignDrawing'];
        $data['distinctDesignDrawing'] = $getDesignDrawing['distinctDesignDrawing'];
        $data['noDesignDrawing'] = $getDesignDrawing['noDesignDrawing'];

        $getlandAquisition = $this->getlandAquisition($condi);
        $data['laRequired'] = $getlandAquisition['laRequired'];
        $data['laNotRequired'] = $getlandAquisition['laNotRequired'];
        $data['laNotUpdated'] = $getlandAquisition['laNotUpdated'];
        $data['laAreaTotal'] = $getlandAquisition['laAreaTotal'];
        $data['laAcquisitionAmount'] = $getlandAquisition['laAcquisitionAmount'];
        $data['laCompensationAmount'] = $getlandAquisition['laCompensationAmount'];


        $kml = $this->kml($condi);
        $data['kmlProjectsCreated'] = $kml['kmlProjectsCreated'];
        $data['kmlNotUpdated'] = $kml['kmlNotUpdated'];
        $data['kmlTotalCreated'] = $kml['kmlTotalCreated'];
        $data['klmUploadedCount'] = $kml['klmUploadedCount'];
        $data['klmPendingCount'] = $kml['klmPendingCount'];

        $getPhysicalProgress = $this->getPhysicalProgress($condi);
        $data['noProgress']      = $getPhysicalProgress['noProgress'];
        $data['progress1to10']   = $getPhysicalProgress['progress1to10'];
        $data['progress11to25']  = $getPhysicalProgress['progress11to25'];
        $data['progress26to50']  = $getPhysicalProgress['progress26to50'];
        $data['progress51to75']  = $getPhysicalProgress['progress51to75'];
        $data['progress76to99']  = $getPhysicalProgress['progress76to99'];
        $data['progress100']     = $getPhysicalProgress['progress100'];

        $data['noDifference']    = $getPhysicalProgress['noDifference'];
        $data['diff1to10']       = $getPhysicalProgress['diff1to10'];
        $data['diff11to25']      = $getPhysicalProgress['diff11to25'];
        $data['diff26to50']      = $getPhysicalProgress['diff26to50'];
        $data['diff51to75']      = $getPhysicalProgress['diff51to75'];
        $data['diff76to100']     = $getPhysicalProgress['diff76to100'];



        // print_r($data['getFundDistribution']);
        // print_r($getTenderCall);



        $html = $this->load->view('primary_dashboard/summaryTabViewPage', $data, true);
        echo $html;
    }

    public function photoAndVideoAjax()
    {
        $condi = $this->_getFilters();

        $data['ProjectPhotoAndVideoData'] = $this->getPhotoAndVideo($condi);


        $data['title'] = 'Photo and Video Ajax';
        $html = $this->load->view('primary_dashboard/photoAndVideo', $data, true);
        echo $html;
    }

    public function departmentWiseSummaryTabAjax()
    {
        $data = array();
        $department_id = $this->input->post('department_id') ?? [];
        $is_critical = $this->input->post('is_critical');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $whichpopup = ($this->input->post('whichpopup') && $this->input->post('whichpopup') != '') ? $this->input->post('whichpopup') : 'total_departments';
        $project_category_id = $this->input->post('project_category');
        $projectCategoryName = $this->input->post('projectCategoryName');
        $switchValue = $this->input->post('switchValue');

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
        $whereCondi .= ' AND p.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND allowed_status = 1 ) ';

        $whereCondi .= $this->_getFilters();

        if ($whichpopup == 'total_departments' || $whichpopup == 'total_executing_departments') {

            $sql = "SELECT p.project_id,tbl_agency.agency_id,tbl_agency.agency_name,count(p.project_id) as totalProjectCnt,
            SUM(CASE WHEN p.is_critical_project = 1 THEN 1 ELSE 0 END) AS totalCritialCnt,
            SUM(CASE WHEN p.technical_sanction = 2 THEN 1 ELSE 0 END) AS technicalPending,
            SUM(CASE WHEN p.project_approval_status = 1 THEN 1 ELSE 0 END) AS totalSanctionProject,
            SUM(CASE WHEN p.administrative_sanction = 2 THEN 1 ELSE 0 END) AS totalAAPending,
            SUM(CASE WHEN p.tender_published = 0 THEN 1 ELSE 0 END) AS tenderPending,
            SUM(CASE WHEN p.work_order_issued = 0 THEN 1 ELSE 0 END) AS workOrderPending,

            SUM(p.project_budget_cost) as totalAmt,
            p.project_title,tbl_agency.agency_role_id,p.project_department_id FROM `tbl_agency` LEFT JOIN tbl_project p ON p.project_department_id = tbl_agency.agency_id WHERE tbl_agency.agency_status=1 AND p.project_status=1 AND p.is_deleted = 0  $whereCondi GROUP BY tbl_agency.agency_id";
        } else {

            $sql = "SELECT p.project_id, p.technical_sanction,p.administrative_sanction,p.tender_published,p.work_order_issued, tbl_agency.agency_id,tbl_agency.agency_name,p.project_title,p.project_budget_cost,p.is_critical_project,tbl_agency.agency_role_id,p.mantri_sanctioned_amount,p.cs_sanctioned_amount,p.project_department_id,p.project_category_id,tbl_project_category.category_name FROM tbl_project p LEFT JOIN tbl_agency ON p.project_department_id = tbl_agency.agency_id LEFT JOIN tbl_project_category ON tbl_project_category.project_category_id = p.project_category_id WHERE tbl_agency.agency_status=1 AND p.project_status=1 AND p.is_deleted = 0  $whereCondi";
        }

        $data['departmentWiseDataList'] = $this->CommonMdl->rawQueryObj($sql);
        // print_data($data);
        // $data['whichpopup'] = $whichpopup;
        // $data['categoryId'] = $project_category_id;
        // $data['deptAmtkeyValArr'] = $deptAmounts;
        // return $data;
        $html = $this->load->view('primary_dashboard/departmentWiseSummaryTabViewPage', $data, true);
        echo $html;
    }
    public function gettenderCallWiseSummaryTabAjax()
    {
        $condi = $this->_getFilters();

        $getTechnicalSanction = $this->getTechnicalSanction($condi);
        $data['TechnicalCompleted'] = $getTechnicalSanction['TechnicalCompleted'];
        $data['TechnicalPending'] = $getTechnicalSanction['TechnicalPending'];
        $data['TechnicalDPRPending'] = $getTechnicalSanction['TechnicalDPRPending'];
        $data['TechnicalNotRequired'] = $getTechnicalSanction['TechnicalNotRequired'];
        $data['TechnicalNotUpdated'] = $getTechnicalSanction['TechnicalNotUpdated'];

        $getAdministrativeApproval = $this->getAdministrativeApproval($condi);
        $data['asCompleted'] = $getAdministrativeApproval['asCompleted'];
        $data['asPending'] = $getAdministrativeApproval['asPending'];
        $data['asNotRequired'] = $getAdministrativeApproval['asNotRequired'];
        $data['asNotUpdated'] = $getAdministrativeApproval['asNotUpdated'];

        $getTenderCall = $this->getTenderCall($condi);
        $data['tender_published'] = $getTenderCall['tender_published'];
        $data['tenderSummary'] = $getTenderCall['tenderSummary'];

        $getTechinalEvaluation = $this->getTechinalEvaluation($condi);
        $data['technical_evaluationCompleted'] = $getTechinalEvaluation['technical_evaluationCompleted'];
        $data['technical_evaluationPending'] = $getTechinalEvaluation['technical_evaluationPending'];
        $data['technical_evaluationNotUpdated'] = $getTechinalEvaluation['technical_evaluationNotUpdated'];

        $data['financial_evaluationCompleted'] = $getTechinalEvaluation['financial_evaluationCompleted'];
        $data['financial_evaluationPendingTeCompleted'] = $getTechinalEvaluation['financial_evaluationPendingTeCompleted'];
        $data['financial_evaluationPendingTePending'] = $getTechinalEvaluation['financial_evaluationPendingTePending'];
        $data['financial_evaluationNotUpdated'] = $getTechinalEvaluation['financial_evaluationNotUpdated'];

        $userCondi = $this->getBaseProjectSQL();
        $tableTenderSummary = " SELECT
                p.project_id,
                p.project_title,
                a.agency_name AS department_name,
                anc.*,
                t.tender_call

            FROM tbl_project p

            JOIN tbl_agency a
                ON a.agency_id = p.project_department_id

            JOIN (
                SELECT project_id, COUNT(*) AS tender_call
                FROM tbl_project_add_new_call
                GROUP BY project_id
            ) t ON t.project_id = p.project_id

            LEFT JOIN tbl_project_add_new_call anc
                ON anc.id = (
                    SELECT id
                    FROM tbl_project_add_new_call
                    WHERE project_id = p.project_id
                    ORDER BY created_on DESC
                    LIMIT 1
                )

            $userCondi
            $condi

            ORDER BY p.project_title;";
        $data['tableTenderSummary'] = $this->CommonMdl->rawQueryObj($tableTenderSummary);







        $html = $this->load->view('primary_dashboard/tenderCallWiseSummaryTabViewPage', $data, true);
        echo $html;
    }
    public function projectPlanTimelineTabAjax()
    {
        $data['title'] = 'Photo and Video Ajax';
        $html = $this->load->view('primary_dashboard/projectPlanTimelineTabViewPage', $data, true);
        echo $html;
    }

    public function getDepartmentAgency($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();

        $getDepartment = "Select a.agency_id , a.agency_name, count(p.project_id) as project_count, sum(p.fund_disbursed) as total_cost
        from tbl_project p
        join tbl_agency a ON a.agency_id = p.project_department_id
        $userCondi $condi and a.agency_status=1
        group by a.agency_id
        ";
        $data['getDepartment'] = $this->CommonMdl->rawQueryObj($getDepartment);

        $getAgency = "Select a.agency_id , a.agency_name, count(p.project_id) as project_count, sum(p.fund_disbursed) as total_cost
        from tbl_project p
        join tbl_agency a ON a.agency_id = p.executing_agency_id
        $userCondi $condi and a.agency_status=1
        group by a.agency_id
        ";
        $data['getAgency'] = $this->CommonMdl->rawQueryObj($getAgency);

        return $data;
    }

    public function getdepartmentWiseProjedtProgressData()
    {
        $this->load->helper('report_helper');
        $userCondi = $this->getBaseProjectSQL();
        $condi     = $this->_getFilters();

        $projectData = $this->CommonMdl->rawQuery("
        SELECT
            a.agency_name AS department_name,
            a.agency_id,
            COUNT(p.project_id) AS total_projects,
            ROUND(SUM(
                CASE
                    WHEN p.mantri_sanctioned_amount > 0 THEN p.mantri_sanctioned_amount
                    WHEN p.cs_sanctioned_amount > 0 THEN p.cs_sanctioned_amount
                    ELSE p.proposed_tentative_cost
                END
            ) / 10000000, 2) AS totalAmt,

            COUNT(CASE WHEN p.physical_progress IS NULL OR p.physical_progress = 0 THEN 1 END) AS no_progress,
            COUNT(CASE WHEN p.physical_progress >= 1  AND p.physical_progress <= 10  THEN 1 END) AS progress_1_10,
            COUNT(CASE WHEN p.physical_progress >= 11 AND p.physical_progress <= 25  THEN 1 END) AS progress_11_25,
            COUNT(CASE WHEN p.physical_progress >= 26 AND p.physical_progress <= 50  THEN 1 END) AS progress_26_50,
            COUNT(CASE WHEN p.physical_progress >= 51 AND p.physical_progress <= 75  THEN 1 END) AS progress_51_75,
            COUNT(CASE WHEN p.physical_progress >  75 AND p.physical_progress < 100  THEN 1 END) AS progress_above_75,
            COUNT(CASE WHEN p.physical_progress = 100 THEN 1 END) AS progress_100

        FROM tbl_project p
        JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
        $userCondi $condi AND p.work_order_issued = 1
        GROUP BY p.executing_agency_id, a.agency_name, a.agency_id
        ORDER BY no_progress DESC
        ");

        $data['projectData'] = !empty($projectData) ? $projectData : [];

        $res = $this->load->view('primary_dashboard/departmentWiseProjedtProgressData', $data, true);
        echo $res;
    }

    public function getdepartmentWiseProjectDelayProgressData()
    {
        $this->load->helper('report_helper');
        $userCondi = $this->getBaseProjectSQL();
        $condi     = $this->_getFilters();

        $projectData = $this->CommonMdl->rawQuery("
        SELECT
            a.agency_name AS department_name,
            a.agency_id,
            COUNT(p.project_id) AS total_projects,
            ROUND(SUM(
                CASE
                    WHEN p.mantri_sanctioned_amount > 0 THEN p.mantri_sanctioned_amount
                    WHEN p.cs_sanctioned_amount > 0 THEN p.cs_sanctioned_amount
                    ELSE p.proposed_tentative_cost
                END
            ) / 10000000, 2) AS totalAmt,

            COUNT(CASE
                WHEN (p.requiredPhysicalPercentage - p.physical_progress) IS NULL
                    OR (p.requiredPhysicalPercentage - p.physical_progress) = 0
                    OR (p.physical_progress - p.requiredPhysicalPercentage) > 0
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
            END) AS diff_76_100,

            COUNT(CASE
                WHEN (p.physical_progress IS NULL OR p.physical_progress = 0)
                    AND p.requiredPhysicalPercentage = 100
                THEN 1
            END) AS diff_0_100

        FROM tbl_project p
        JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
        $userCondi $condi AND p.work_order_issued = 1
        GROUP BY p.executing_agency_id, a.agency_name, a.agency_id
        ORDER BY no_difference DESC
        ");

        $data['projectData'] = !empty($projectData) ? $projectData : [];

        $res = $this->load->view('primary_dashboard/departmentWiseProjectDelayProgressData', $data, true);
        echo $res;
    }
    public function getTotalProject($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
        $totalProject = "Select p.project_id
        from tbl_project p
        $userCondi $condi";
        $data['totalProject'] = $this->CommonMdl->rawQueryObj($totalProject);

        $totalAmount = "
        SELECT ROUND(SUM(proposed_tentative_cost) / 10000000, 2) AS total_cost_cr
        FROM (
            SELECT DISTINCT p.project_id, p.proposed_tentative_cost
            FROM tbl_project p
            $userCondi
            $condi
        ) t";
        $data['totalAmount'] = $this->CommonMdl->rawQueryObj($totalAmount);
        // print_data($data['totalAmount']);

        return $data;
    }
    public function getSimhasthProject($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
        $sql = " SELECT count(p.project_id) as project_count, ROUND(SUM(p.proposed_tentative_cost)/10000000, 2) AS amount
        FROM tbl_project p
        $userCondi $condi ";

        // SIMHASTH - projects with agency_id = 223
        $data['simhasthProject'] = $this->CommonMdl->rawQueryObj("
        $sql AND p.project_id IN (
            SELECT project_id FROM tbl_project_donar_agency_mapping
            WHERE agency_id = 223 AND status = 1
            )
        ");

        // NON SIMHASTH - projects NOT linked to agency_id = 223
        $data['nonSimhasthProject'] = $this->CommonMdl->rawQueryObj("
        $sql AND p.project_id NOT IN (
            SELECT project_id FROM tbl_project_donar_agency_mapping
            WHERE agency_id = 223 AND status = 1
        )
        ");

        return $data;
    }
    public function getInfrastructureTypeProject($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
        $infrastructureTemporaryProject = " select count(p.project_id)as project_count
         from tbl_project p
         $userCondi $condi and p.infrastructure_type=1 ";
        $data['infrastructureTemporaryProject'] = $this->CommonMdl->SinglerawQueryObj($infrastructureTemporaryProject);
        $infrastructurePermanentProject = " select count(p.project_id)as project_count
         from tbl_project p
         $userCondi $condi and p.infrastructure_type=2 ";
        $data['infrastructurePermanentProject'] = $this->CommonMdl->SinglerawQueryObj($infrastructurePermanentProject);
        return $data;
    }
    public function getProjectFeature($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
        $criticalProject = " select count(p.project_id)as project_count , ROUND(SUM(p.proposed_tentative_cost) / 10000000, 2) AS total_cost_cr
         from tbl_project p
         $userCondi $condi and p.is_critical_project=1 ";
        $data['criticalProject'] = $this->CommonMdl->rawQueryObj($criticalProject);

        $CMProject = " select count(p.project_id)as project_count , ROUND(SUM(p.proposed_tentative_cost) / 10000000, 2) AS total_cost_cr
         from tbl_project p
         $userCondi $condi and p.cm_ghoshna=1 ";
        $data['CMProject'] = $this->CommonMdl->rawQueryObj($CMProject);

        $nationalPriorityProject = " select count(p.project_id)as project_count , ROUND(SUM(p.proposed_tentative_cost) / 10000000, 2) AS total_cost_cr
         from tbl_project p
         $userCondi $condi and p.national_priority=1 ";
        $data['nationalPriorityProject'] = $this->CommonMdl->rawQueryObj($nationalPriorityProject);
        return $data;
    }

    public function getProjectLifecycleFunnel($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
        $sql = " Select count(p.project_id) as project_count, Sum(p.proposed_tentative_cost) as amount
        from tbl_project p
        $userCondi $condi ";

        // UNDER DPR - dpr not yet completed
        $data['underDpr'] = $this->CommonMdl->rawQueryObj(" $sql and (p.dpr_status is not null and p.dpr_status=1) ");

        // UNDER TENDERING - dpr completed, tender published but WO not issued
        $sqlTendering = " Select count(distinct p.project_id) as project_count, Sum(p.proposed_tentative_cost) as amount
                from tbl_project p
                left join (
                    select project_id, MAX(id) as latest_id
                    from tbl_project_add_new_call
                    group by project_id
                ) t1 on t1.project_id = p.project_id
                left join tbl_project_add_new_call anc on anc.id = t1.latest_id
                 $userCondi $condi
                and p.tender_published = 1
                and (anc.tender_successful = 2 or anc.tender_successful=0)
               ";
        $data['underTendering'] = $this->CommonMdl->rawQueryObj($sqlTendering);

        // WO ISSUED - work order issued but implementation not started
        $data['woIssued'] = $this->CommonMdl->rawQueryObj(" $sql and p.work_order_issued=1 ");

        // PENDING TO START - work order issued, implementation not started (same as woIssued, shown separately if needed)
        $data['pendingToStart'] = $this->CommonMdl->rawQueryObj(" $sql and p.work_order_issued=1 and (p.physical_progress is null or p.physical_progress=0)");

        // IMPLEMENTATION - implementation started but not completed
        $data['implementation'] = $this->CommonMdl->rawQueryObj(" $sql and p.implementation_start=1 ");

        // COMPLETED - project finished
        $data['completed'] = $this->CommonMdl->rawQueryObj(" $sql and p.physical_progress=100");

        $data['projectsTendered'] = $this->CommonMdl->rawQueryObj(" $sql and p.tender_published=1");

        // TECHNICAL EVALUATION COMPLETED
        $data['technicalEvaluationCompleted'] = $this->CommonMdl->rawQueryObj(" $sql and p.tender_published=1 and p.technical_evaluation=1");

        // FINANCIAL EVALUATION COMPLETED
        $data['financialEvaluationCompleted'] = $this->CommonMdl->rawQueryObj(" $sql and p.tender_published=1 and p.financial_evaluation=1");

        // FINANCIAL SANCTION COMPLETED
        $data['financialSanctionCompleted'] = $this->CommonMdl->rawQueryObj(" $sql and p.tender_published=1 and p.financial_sanction=1");

        // TENDER SUCCESSFUL
        $data['tenderSuccessful'] = $this->CommonMdl->rawQueryObj(" $sql and p.tender_successful=1");

        $data['loaIssued'] = $this->CommonMdl->rawQueryObj(" $sql and p.loi_issued=1");

        // AGREEMENT SIGNED
        $data['agreementSigned'] = $this->CommonMdl->rawQueryObj(" $sql and p.agreement_signed=1");

        $data['implementStart'] = $this->CommonMdl->rawQueryObj(" $sql and p.implementation_start=1");


        return $data;
    }

    public function getMonitoringFrequery($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
        $weeklyMonitoring = " select count(p.project_id)as project_count
         from tbl_project p
         $userCondi $condi and p.monitoring_time=1";
        $data['weeklyMonitoring'] = $this->CommonMdl->SinglerawQueryObj($weeklyMonitoring);
        $MonthltMonitoring = " select count(p.project_id)as project_count
         from tbl_project p
         $userCondi $condi and p.monitoring_time=3";
        $data['MonthltMonitoring'] = $this->CommonMdl->SinglerawQueryObj($MonthltMonitoring);
        $halfMonthMonitoring = " select count(p.project_id)as project_count
         from tbl_project p
         $userCondi $condi and p.monitoring_time=2";
        $data['halfMonthMonitoring'] = $this->CommonMdl->SinglerawQueryObj($halfMonthMonitoring);
        return $data;
    }
    public function getProjectPriority($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
        $high_priority = " select count(p.project_id)as project_count
         from tbl_project p
         $userCondi $condi and p.project_priority=1";
        $data['high_priority'] = $this->CommonMdl->SinglerawQueryObj($high_priority);
        $medium_priority = " select count(p.project_id)as project_count
         from tbl_project p
         $userCondi $condi and p.project_priority=3";
        $data['medium_priority'] = $this->CommonMdl->SinglerawQueryObj($medium_priority);
        $low_priority = " select count(p.project_id)as project_count
         from tbl_project p
         $userCondi $condi and p.project_priority=2";
        $data['low_priority'] = $this->CommonMdl->SinglerawQueryObj($low_priority);
        return $data;
    }
    public function getProjectCritical($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
        $ProjectCriticalYes = " select count(p.project_id)as project_count
         from tbl_project p
         $userCondi $condi and p.is_critical_project=1";
        $data['ProjectCriticalYes'] = $this->CommonMdl->SinglerawQueryObj($ProjectCriticalYes);
        $ProjectCriticalNo = " select count(p.project_id)as project_count
         from tbl_project p
         $userCondi $condi and p.is_critical_project=0";
        $data['ProjectCriticalNo'] = $this->CommonMdl->SinglerawQueryObj($ProjectCriticalNo);

        return $data;
    }

    public function getFundDistribution($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
        $sql = " Select count(p.project_id) as project_count, Sum(d.fund_sanctioned_amount) as amount
        from tbl_project p
        left join tbl_project_donar_agency_mapping d on d.project_id = p.project_id and d.agency_id > 0 and d.status=1
        left join tbl_agency c on c.agency_id = d.agency_id
        $userCondi $condi ";

        // FUND DISTRIBUTION
        $data['totalProjects']  = $this->CommonMdl->rawQueryObj(" $sql");
        $data['department']     = $this->CommonMdl->rawQueryObj(" $sql and c.agency_role_id=4");
        $data['simhasth']      = $this->CommonMdl->rawQueryObj(" $sql and c.agency_id=223");
        $data['ppp']            = $this->CommonMdl->rawQueryObj(" $sql and c.agency_id=224");
        $data['amrut']          = $this->CommonMdl->rawQueryObj(" $sql and c.agency_id=228");
        $data['csr']            = $this->CommonMdl->rawQueryObj(" $sql and c.agency_id=230");
        $data['mandir']         = $this->CommonMdl->rawQueryObj(" $sql and c.agency_id=231");
        $data['ncap']           = $this->CommonMdl->rawQueryObj(" $sql and c.agency_id=331");
        $data['sdrf']           = $this->CommonMdl->rawQueryObj(" $sql and c.agency_id=336");
        $data['noAgency']       = $this->CommonMdl->rawQueryObj(" $sql and (c.agency_id is null or c.agency_role_id is null or (c.agency_role_id != 4 and c.agency_id not in (223,224,228,230,231,331,336)))");

        return $data;
    }

    public function getFundDistribution1($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();

        // Base query: total projects matching filters (independent of donor mapping)
        $sqlBase = " Select count(distinct p.project_id) as project_count,
        Sum(p.proposed_tentative_cost) as amount
        from tbl_project p
        $userCondi $condi ";
        $data['totalProjects'] = $this->CommonMdl->rawQueryObj($sqlBase);

        // Department bucket stays special-cased since it groups multiple agencies under role_id = 4
        $sqlDept = " Select count(distinct p.project_id) as project_count, Sum(d.fund_sanctioned_amount) as amount
        from tbl_project p
        join tbl_project_donar_agency_mapping d on d.project_id = p.project_id and d.agency_id > 0 and d.status = 1
        join tbl_agency c on c.agency_id = d.agency_id
        $userCondi $condi
        and c.agency_role_id = 4 ";
        $data['department'] = $this->CommonMdl->rawQueryObj($sqlDept);

        // DYNAMIC: one row per agency (excluding department-role agencies), auto-updates as agencies are added
        $sqlAgencyWise = " Select c.agency_id, c.agency_name,
        count(distinct p.project_id) as project_count,
        Sum(d.fund_sanctioned_amount) as amount
        from tbl_project p
        join tbl_project_donar_agency_mapping d on d.project_id = p.project_id and d.agency_id > 0 and d.status = 1
        join tbl_agency c on c.agency_id = d.agency_id
        $userCondi $condi
        and (c.agency_role_id is null or c.agency_role_id != 4)
        group by c.agency_id, c.agency_name
        order by project_count desc ";
        $data['agencyWise'] = $this->CommonMdl->rawQueryObj($sqlAgencyWise);

        // No agency mapped at all (or mapping has no active/valid agency)
        // amount = total proposed cost of these unfunded projects (kept in raw rupees,
        // same units as fund_sanctioned_amount above, so the bar scale matches the others)
        $sqlNoAgency = " Select count(distinct p.project_id) as project_count,
            Sum(p.proposed_tentative_cost) as amount
            from tbl_project p
            $userCondi $condi
            and p.project_id not in (
            select project_id from tbl_project_donar_agency_mapping
            where agency_id > 0 and status = 1
        ) ";
        $data['noAgency'] = $this->CommonMdl->rawQueryObj($sqlNoAgency);

        return $data;
    }
    public function insepctionStatus($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();

        // INSPECTION COVERED
        $inspectionCover = " select count(distinct p.project_id) as project_count, ROUND(SUM(p.proposed_tentative_cost)/10000000,2) as amount
        from tbl_project_inspection_allotments ins
        left join tbl_project p on ins.project_id = p.project_id
        $userCondi $condi and ins.is_deleted=0 ";
        $data['inspectionCover'] = $this->CommonMdl->rawQueryObj(" $inspectionCover and ins.is_deleted=0 ");

        // ATR SUBMITTED
        $ATRSubmitted = " select count(p.project_id) as project_count, ROUND(SUM(p.proposed_tentative_cost)/10000000,2) as amount
        from tbl_inspection_summary ins
        left join tbl_project p on ins.project_id = p.project_id
        $userCondi $condi ";
        $data['ATRSubmitted'] = $this->CommonMdl->rawQueryObj(" $ATRSubmitted and ins.summary_action_taken_status=0");

        // TOTAL INSPECTION
        $Totalinspection = " select count(p.project_id) as project_count, ROUND(SUM(p.proposed_tentative_cost)/10000000,2) as amount
        from tbl_project_inspection_allotments ins
        left join tbl_project p on ins.project_id = p.project_id
        $userCondi $condi and ins.is_deleted=0 ";
        $data['Totalinspection'] = $this->CommonMdl->rawQueryObj($Totalinspection);

        // INSPECTION YET TO COVER
        $inspectionYetCover = " select count(distinct p.project_id) as project_count, ROUND(SUM(p.proposed_tentative_cost)/10000000,2) as amount
        from tbl_project p
        left join tbl_inspection_summary ins on ins.project_id = p.project_id
        $userCondi $condi and ins.project_id is null and p.physical_progress > 0 ";
        $data['inspectionYetCover'] = $this->CommonMdl->rawQueryObj($inspectionYetCover);

        // NO PHYSICAL PROGRESS
        $noPhysicalProgress = " select count(distinct p.project_id) as project_count, ROUND(SUM(p.proposed_tentative_cost)/10000000,2) as amount
        from tbl_project p
        $userCondi $condi and ( p.physical_progress = 0 or  p.physical_progress is null)";
        $data['noPhysicalProgress'] = $this->CommonMdl->rawQueryObj($noPhysicalProgress);

        // SCN ISSUED
        $scnIssued = " select count(p.project_id) as project_count, ROUND(SUM(p.proposed_tentative_cost)/10000000,2) as amount
        from tbl_scn ts
        left join tbl_project p on ts.project_id = p.project_id
        $userCondi $condi ";
        $data['scnIssued'] = $this->CommonMdl->rawQueryObj($scnIssued);

        // SCN CLOSED
        $data['scnClosed'] = $this->CommonMdl->rawQueryObj(" $scnIssued and ts.scn_response_status=1");

        return $data;
    }

    public function getDesignDrawing($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
        $sql = " Select count(p.project_id) as project_count, Round(Sum(p.proposed_tentative_cost)/10000000,2) as amount
        from tbl_project p
        $userCondi $condi ";

        $sqlDrawing = " Select count(p.project_id) as project_count, Round(Sum(p.proposed_tentative_cost)/10000000,2) as amount
        from tbl_project_design_drawing pdd
        join tbl_project p on p.project_id = pdd.project_id
        $userCondi $condi ";

        // TOTAL DESIGN DRAWING
        $data['totalDesignDrawing']    = $this->CommonMdl->rawQueryObj(" $sqlDrawing");

        // PENDING DESIGN DRAWING
        $data['pendingDesignDrawing']  = $this->CommonMdl->rawQueryObj(" $sqlDrawing and pdd.design_drawing_status=2");

        // APPROVED DESIGN DRAWING
        $data['approvedDesignDrawing'] = $this->CommonMdl->rawQueryObj(" $sqlDrawing and pdd.design_drawing_status=3");

        // REJECTED DESIGN DRAWING
        $data['rejectedDesignDrawing'] = $this->CommonMdl->rawQueryObj(" $sqlDrawing and pdd.design_drawing_status=4");

        // DISTINCT PROJECTS WITH DRAWING
        $data['distinctDesignDrawing'] = $this->CommonMdl->rawQueryObj(" Select count(distinct p.project_id) as project_count, Round(Sum(p.proposed_tentative_cost)/10000000,2) as amount from tbl_project_design_drawing pdd join tbl_project p on p.project_id = pdd.project_id $userCondi $condi");

        // NO DESIGN DRAWING - projects with no drawing uploaded
        $data['noDesignDrawing']       = $this->CommonMdl->rawQueryObj(" $sql and p.project_id not in (select distinct project_id from tbl_project_design_drawing)");

        return $data;
    }

    public function getDivisionalCommittee($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
        $sql = " Select count(p.project_id) as project_count, Round(Sum(p.proposed_tentative_cost)/10000000,2) as amount
        from tbl_project p
        $userCondi $condi ";
        $data['dcCompleted'] = $this->CommonMdl->rawQueryObj(" $sql and p.division_committee_approval=1");
        $data['dcPending'] = $this->CommonMdl->rawQueryObj(" $sql and p.division_committee_approval=2");
        $data['dcNotRequired'] = $this->CommonMdl->rawQueryObj(" $sql and p.division_committee_approval=3");
        $data['dcNotUpdated'] = $this->CommonMdl->rawQueryObj(" $sql and p.division_committee_approval is null");
        return $data;
    }

    public function getProjectCategory($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();

        $sql = " SELECT pc.project_category_id, pc.category_name,
             COUNT(p.project_id) AS project_count,
             ROUND(SUM(p.proposed_tentative_cost)/10000000, 2) AS amount
             FROM tbl_project p
             LEFT JOIN tbl_project_category pc ON pc.project_category_id = p.project_category_id
             $userCondi $condi
             AND p.project_category_id IS NOT NULL
             GROUP BY p.project_category_id, pc.category_name
             ORDER BY project_count DESC ";


        $data['projectCategory'] = $this->CommonMdl->rawQueryObj($sql);


        return $data;
    }

    public function getProjectBasicType($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();

        $sql = "SELECT
                    pbt.id AS project_basic_type,
                    pbt.type_name,
                    COUNT(p.project_id) AS project_count
                FROM tbl_project p
                INNER JOIN tbl_project_basic_type pbt
                    ON pbt.id = p.project_basic_type
                    AND pbt.status = 1
                    AND pbt.is_deleted = 0
                $userCondi $condi
                GROUP BY pbt.id, pbt.type_name
                ORDER BY project_count DESC, pbt.type_name ASC";

        $data['projectBasicType'] = $this->CommonMdl->rawQueryObj($sql);

        return $data;
    }

    public function getProjectAreaType($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();

        $sql = "SELECT
                    p.project_area_type,
                    COUNT(p.project_id) AS project_count
                FROM tbl_project p
                $userCondi $condi
                AND p.project_area_type IN ('SEZ', 'DTA', 'Both')
                GROUP BY p.project_area_type
                ORDER BY FIELD(p.project_area_type, 'SEZ', 'DTA', 'Both')";

        $data['projectAreaType'] = $this->CommonMdl->rawQueryObj($sql);

        return $data;
    }

    public function get_sfc_efc_psc_approvals($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
        $sql = " Select count(p.project_id) as project_count, Round(Sum(p.proposed_tentative_cost)/10000000,2) as amount
        from tbl_project p
        $userCondi $condi ";
        $data['sfcCompleted'] = $this->CommonMdl->rawQueryObj(" $sql and p.sfc_efc_psc_approvals=1");
        $data['sfcPending'] = $this->CommonMdl->rawQueryObj(" $sql and p.sfc_efc_psc_approvals=2");
        $data['sfcNotRequired'] = $this->CommonMdl->rawQueryObj(" $sql and p.sfc_efc_psc_approvals=3");
        $data['sfcNotUpdated'] = $this->CommonMdl->rawQueryObj(" $sql and p.sfc_efc_psc_approvals=0");
        return $data;
    }
    public function getCSCommittee($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
        $sql = " Select count(p.project_id) as project_count,Sum(p.proposed_tentative_cost) as amount
        from tbl_project p
        $userCondi $condi ";
        $data['csCompleted'] = $this->CommonMdl->rawQueryObj(" $sql and p.committee_approval=1");
        $data['divisionalCompleted'] = $this->CommonMdl->rawQueryObj(" $sql and p.division_committee_approval=1 and p.committee_approval=1");
        $data['csPending'] = $this->CommonMdl->rawQueryObj(" $sql and p.committee_approval=2");
        $data['DivisionalPending'] = $this->CommonMdl->rawQueryObj(" $sql and p.division_committee_approval=2");
        $data['DivisionalNotRequired'] = $this->CommonMdl->rawQueryObj(" $sql and p.division_committee_approval=3 and p.committee_approval=1");
        $data['csNotRequired'] = $this->CommonMdl->rawQueryObj(" $sql and p.committee_approval=3");
        $data['csNotUpdated'] = $this->CommonMdl->rawQueryObj(" $sql and p.committee_approval is null");

        return $data;
    }
    public function getMantri_approval($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
        $sql = " Select count(p.project_id) as project_count,Sum(p.proposed_tentative_cost) as amount
        from tbl_project p
        $userCondi $condi ";
        $data['mantriCompleted'] = $this->CommonMdl->rawQueryObj(" $sql and p.mantri_approval=1");
        // $data['divisionalCompleted'] = $this->CommonMdl->rawQueryObj(" $sql and p.mantri_approval=1 and p.committee_approval=1");
        $data['mantriPending'] = $this->CommonMdl->rawQueryObj(" $sql and p.mantri_approval=2");
        $data['mantricsPending'] = $this->CommonMdl->rawQueryObj(" $sql and p.committee_approval=2");
        $data['mantriDivisionalPending'] = $this->CommonMdl->rawQueryObj(" $sql and p.division_committee_approval=2 and p.mantri_approval=1");
        $data['mantriNotRequired'] = $this->CommonMdl->rawQueryObj(" $sql and p.mantri_approval=3");
        $data['mantriNotUpdated'] = $this->CommonMdl->rawQueryObj(" $sql and p.mantri_approval is null");

        return $data;
    }

    public function getDPR($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
        $sql = " Select count(p.project_id) as project_count, Round(Sum(p.proposed_tentative_cost)/10000000,2) as amount
        from tbl_project p
        $userCondi $condi ";

        $data['dprCompleted']          = $this->CommonMdl->rawQueryObj(" $sql and p.dpr_status=2");
        $data['dprPending']            = $this->CommonMdl->rawQueryObj(" $sql and p.dpr_status=1");
        $data['dprTenderWithoutDpr']   = $this->CommonMdl->rawQueryObj(" $sql and p.dpr_status=3");
        $data['dprNotRequired']        = $this->CommonMdl->rawQueryObj(" $sql and p.dpr_status=4");
        $data['dprNotUpdated']         = $this->CommonMdl->rawQueryObj(" $sql and p.dpr_status is null");

        return $data;
    }
    public function getTechnicalSanction($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
        $sql = " Select count(p.project_id) as project_count,Round(Sum(p.proposed_tentative_cost)/10000000,2) as amount
        from tbl_project p
        $userCondi $condi ";
        $data['TechnicalCompleted'] = $this->CommonMdl->rawQueryObj(" $sql and p.technical_sanction=1");
        // $data['divisionalCompleted'] = $this->CommonMdl->rawQueryObj(" $sql and p.mantri_approval=1 and p.committee_approval=1");
        $data['TechnicalPending'] = $this->CommonMdl->rawQueryObj(" $sql and p.technical_sanction=2 ");
        // $data['mantricsPending'] = $this->CommonMdl->rawQueryObj(" $sql and p.committee_approval=2 and p.technical_sanction=1");
        $data['TechnicalDPRPending'] = $this->CommonMdl->rawQueryObj(" $sql and p.dpr_status=1 and (p.technical_sanction=2 or p.technical_sanction is null) ");
        $data['TechnicalNotRequired'] = $this->CommonMdl->rawQueryObj(" $sql and p.technical_sanction=3");
        $data['TechnicalNotUpdated'] = $this->CommonMdl->rawQueryObj(" $sql and p.technical_sanction is null ");

        return $data;
    }

    public function getAdministrativeApproval($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
        $sql = " Select count(p.project_id) as project_count, Round(Sum(p.proposed_tentative_cost)/10000000,2) as amount
        from tbl_project p
        $userCondi $condi ";

        $data['asCompleted']   = $this->CommonMdl->rawQueryObj(" $sql and p.administrative_sanction=1");
        $data['asPending']     = $this->CommonMdl->rawQueryObj(" $sql and p.administrative_sanction=2");
        $data['asNotRequired'] = $this->CommonMdl->rawQueryObj(" $sql and p.administrative_sanction=3");
        $data['asNotUpdated']  = $this->CommonMdl->rawQueryObj(" $sql and p.administrative_sanction is null");

        return $data;
    }

    public function getTechinalEvaluation($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
        $sql = " Select count(p.project_id) as project_count, Round(Sum(p.proposed_tentative_cost)/10000000,2) as amount
            from tbl_project p
            $userCondi $condi ";

        // TECHNICAL EVALUATION
        $data['technical_evaluationCompleted']  = $this->CommonMdl->rawQueryObj(" $sql and p.technical_evaluation=1");
        $data['technical_evaluationPending']    = $this->CommonMdl->rawQueryObj(" $sql and p.technical_evaluation=0");
        $data['technical_evaluationNotUpdated'] = $this->CommonMdl->rawQueryObj(" $sql and p.technical_evaluation is null");

        // FINANCIAL EVALUATION
        $data['financial_evaluationCompleted']        = $this->CommonMdl->rawQueryObj(" $sql and p.financial_evaluation=1");
        $data['financial_evaluationPendingTeCompleted'] = $this->CommonMdl->rawQueryObj(" $sql and p.financial_evaluation=0 and p.technical_evaluation=1");
        $data['financial_evaluationPendingTePending'] = $this->CommonMdl->rawQueryObj(" $sql and p.financial_evaluation=0 and p.technical_evaluation=0");
        $data['financial_evaluationNotUpdated']       = $this->CommonMdl->rawQueryObj(" $sql and p.financial_evaluation is null");

        // FINANCIAL SANCTION
        $data['financial_sanctionCompleted']        = $this->CommonMdl->rawQueryObj(" $sql and p.financial_sanction=1");
        $data['financial_sanctionPendingFeCompleted'] = $this->CommonMdl->rawQueryObj(" $sql and p.financial_sanction=0 and p.financial_evaluation=1");
        $data['financial_sanctionPendingTePending'] = $this->CommonMdl->rawQueryObj(" $sql and p.financial_sanction=0 and p.technical_evaluation=0");
        $data['financial_sanctionPendingFePending'] = $this->CommonMdl->rawQueryObj(" $sql and p.financial_evaluation=0 and p.technical_evaluation=1");
        $data['financial_sanctionNotUpdated']       = $this->CommonMdl->rawQueryObj(" $sql and p.financial_sanction is null");

        return $data;
    }

    public function getProjectPlan($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();

        $baseSql = " from tbl_project p
        $userCondi $condi ";

        // Present in tbl_project_task (active task exists)
        $data['planCreated'] = $this->CommonMdl->rawQueryObj("
        Select count(distinct p.project_id) as project_count,
               Round(Sum(p.proposed_tentative_cost)/10000000,2) as amount
        $baseSql
        and exists (select 1 from tbl_project_task pt where pt.project_id = p.project_id and pt.task_delete_status = 'no')
        ");

        // Not present in tbl_project_task (no active task)
        $data['planPending'] = $this->CommonMdl->rawQueryObj("
        Select count(distinct p.project_id) as project_count,
               Round(Sum(p.proposed_tentative_cost)/10000000,2) as amount
        $baseSql
        and not exists (select 1 from tbl_project_task pt where pt.project_id = p.project_id and pt.task_delete_status = 'no')
        ");

        return $data;
    }

    public function getContractorOnboarding($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
        $sql = " Select count(p.project_id) as project_count, Round(Sum(p.proposed_tentative_cost)/10000000,2) as amount
        from tbl_project p
        $userCondi $condi ";

        // VENDOR ONBOARD
        $data['venderOnboardYes']        = $this->CommonMdl->rawQueryObj(" $sql and p.vender_onboard=1");
        $data['venderOnboardNo']         = $this->CommonMdl->rawQueryObj(" $sql and p.vender_onboard=0");
        $data['venderOnboardNotUpdated'] = $this->CommonMdl->rawQueryObj(" $sql and p.vender_onboard is null");

        // LOI ISSUED
        $data['loiIssuedYes']        = $this->CommonMdl->rawQueryObj(" $sql and p.loi_issued=1");
        $data['loiPendingFsCompleted']         = $this->CommonMdl->rawQueryObj(" $sql and p.loi_issued=0 and p.financial_sanction=1");
        $data['loiPendingFsPending']         = $this->CommonMdl->rawQueryObj(" $sql and p.loi_issued=0 and ( p.financial_sanction=0 or p.financial_sanction is null ) ");
        $data['loiIssuedNotUpdated'] = $this->CommonMdl->rawQueryObj(" $sql and p.loi_issued is null");

        // AGREEMENT SIGNED
        $data['agreementSignedYes']        = $this->CommonMdl->rawQueryObj(" $sql and p.agreement_signed=1");
        $data['agreementPendingLOICompleted']         = $this->CommonMdl->rawQueryObj(" $sql and p.agreement_signed=0 and p.loi_issued=1");
        $data['agreementPendingLOIPending']         = $this->CommonMdl->rawQueryObj(" $sql and p.agreement_signed=0 and p.loi_issued=0");
        $data['agreementSignedNotUpdated'] = $this->CommonMdl->rawQueryObj(" $sql and p.agreement_signed is null");

        // WORK ORDER ISSUED
        $data['workOrderIssuedYes']        = $this->CommonMdl->rawQueryObj(" $sql and p.work_order_issued=1");
        $data['workOrderPending']        = $this->CommonMdl->rawQueryObj(" $sql and p.work_order_issued=0");
        $data['workOrderPendingAgreementeIssued']         = $this->CommonMdl->rawQueryObj(" $sql and p.work_order_issued=0 and p.agreement_signed=1");
        $data['workOrderPendingLOAIssued']         = $this->CommonMdl->rawQueryObj(" $sql and p.work_order_issued=0 and p.loi_issued=1");
        $data['workOrderIssuedNotUpdated'] = $this->CommonMdl->rawQueryObj(" $sql and p.work_order_issued is null");


         // IMPLEMENT STARTED 
        $data['IMPLEMENTSTARTEDYes']        = $this->CommonMdl->rawQueryObj(" $sql and p.implementation_start=1");
        $data['IMPLEMENTSTARTEDNO']        = $this->CommonMdl->rawQueryObj(" $sql and p.implementation_start=0");
        $data['IMPLEMENTSTARTEDNotRequried']        = $this->CommonMdl->rawQueryObj(" $sql and p.implementation_start=3");
        $data['IMPLEMENTSTARTEDNotUpdated']        = $this->CommonMdl->rawQueryObj(" $sql and implementation_start IS NULL");

        return $data;
    }


    public function getImplementation($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
        $sql = " Select count(p.project_id) as project_count, Round(Sum(p.proposed_tentative_cost)/10000000,2) as amount
        from tbl_project p
        $userCondi $condi ";

        // IMPLEMENTATION
        $data['implementationStart']          = $this->CommonMdl->rawQueryObj(" $sql and p.implementation_start=1");
        $data['implementationPendingWoIssued'] = $this->CommonMdl->rawQueryObj(" $sql and p.implementation_start=0 ");
        $data['implementationPendingWoPending'] = $this->CommonMdl->rawQueryObj(" $sql and p.implementation_start is null");

        return $data;
    }

    public function invoice($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();

        $distinctInvoiceRaised = "SELECT distinct p.project_id,p.project_title,d.district_name,a.agency_name as agency, b.agency_name as department,p.agreement_amount,(p.agreement_amount / 10000000) AS sanctioned_amount_crore,
        pir.total_invoice_amount, pipr.process_amount,(pir.total_invoice_amount + pipr.process_amount) AS total_amount
                        FROM tbl_project_invoice_report pir
                        JOIN tbl_project p ON p.project_id = pir.project_id
                        JOIN tbl_project_invoice_process_report pipr ON pipr.project_id = p.project_id
                        JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                        JOIN tbl_agency b ON b.agency_id = p.project_department_id
                        JOIN tbl_districts d ON d.id = p.project_districts_id
                        $userCondi $condi
                        GROUP BY pir.project_id";
        $data['distinctInvoiceRaised'] = $this->CommonMdl->rawQueryObj($distinctInvoiceRaised);

        $totalInvoiceRaised = "SELECT p.project_id,p.project_title,d.district_name,a.agency_name as agency, b.agency_name as department,p.agreement_amount,(p.agreement_amount / 10000000) AS sanctioned_amount_crore,
        pir.total_invoice_amount, pipr.process_amount,(pir.total_invoice_amount + pipr.process_amount) AS total_amount
                        FROM tbl_project_invoice_report pir
                        JOIN tbl_project p ON p.project_id = pir.project_id
                        JOIN tbl_project_invoice_process_report pipr ON pipr.project_id = p.project_id
                        JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                        JOIN tbl_agency b ON b.agency_id = p.project_department_id
                        JOIN tbl_districts d ON d.id = p.project_districts_id
                        $userCondi $condi
                        ";
        $data['totalInvoiceRaised'] = $this->CommonMdl->rawQueryObj($totalInvoiceRaised);

        $distinctInvoiceProcessed = "SELECT distinct p.project_id,p.project_title,d.district_name,a.agency_name as agency, b.agency_name as department,p.agreement_amount,(p.agreement_amount / 10000000) AS sanctioned_amount_crore,
        pir.total_invoice_amount, pipr.process_amount,(pir.total_invoice_amount + pipr.process_amount) AS total_amount
                            FROM tbl_project_invoice_process_report pipr
                            JOIN tbl_project p ON p.project_id = pipr.project_id
                            JOIN tbl_project_invoice_report pir ON pir.project_id = p.project_id
                            JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                            JOIN tbl_agency b ON b.agency_id = p.project_department_id
                            JOIN tbl_districts d ON d.id = p.project_districts_id
                            $userCondi $condi
                            GROUP BY pipr.project_id ";
        $data['distinctInvoiceProcessed'] = $this->CommonMdl->rawQueryObj($distinctInvoiceProcessed);

        $totalInvoiceProcessed = "SELECT  p.project_id,p.project_title,d.district_name,a.agency_name as agency, b.agency_name as department,p.agreement_amount,(p.agreement_amount / 10000000) AS sanctioned_amount_crore,
        pir.total_invoice_amount, pipr.process_amount,(pir.total_invoice_amount + pipr.process_amount) AS total_amount
                            FROM tbl_project_invoice_process_report pipr
                            JOIN tbl_project p ON p.project_id = pipr.project_id
                            JOIN tbl_project_invoice_report pir ON pir.project_id = p.project_id
                            JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                            JOIN tbl_agency b ON b.agency_id = p.project_department_id
                            JOIN tbl_districts d ON d.id = p.project_districts_id
                           $userCondi $condi ";
        $data['totalInvoiceProcessed'] = $this->CommonMdl->rawQueryObj($totalInvoiceProcessed);

        // FIX: getBaseProjectSQL() returns "JOIN ... WHERE ...", so it must come
        // BEFORE any other "where" clause, not after.
        $projectNoInvoiceRaised = "SELECT distinct p.project_id,p.project_title,d.district_name,a.agency_name as agency, b.agency_name as department,pcu.contact_user_name,pcu.contact_user_mobile
                            FROM tbl_project_invoice_report pipr
                            RIGHT JOIN tbl_project p ON p.project_id = pipr.project_id
                            JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                            JOIN tbl_agency b ON b.agency_id = p.project_department_id
                            JOIN tbl_districts d ON d.id = p.project_districts_id
                            LEFT JOIN (
                                SELECT project_id, contact_user_name,contact_user_mobile
                                FROM tbl_project_contact_user
                                WHERE contact_user_officer_type = 'Nodal Officer'
                                GROUP BY project_id
                            ) pcu ON pcu.project_id = p.project_id
                            $userCondi $condi and pipr.project_id is null ";
        $data['projectNoInvoiceRaised'] = $this->CommonMdl->rawQueryObj($projectNoInvoiceRaised);

        $projectNoInvoiceProcessed = "SELECT distinct p.project_id,p.project_title,d.district_name,a.agency_name as agency, b.agency_name as department,pcu.contact_user_name,pcu.contact_user_mobile
                                FROM tbl_project_invoice_process_report pipr
                                RIGHT JOIN tbl_project p ON p.project_id = pipr.project_id
                                JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                                JOIN tbl_agency b ON b.agency_id = p.project_department_id
                                JOIN tbl_districts d ON d.id = p.project_districts_id
                                LEFT JOIN (
                                    SELECT project_id, contact_user_name,contact_user_mobile
                                    FROM tbl_project_contact_user
                                    WHERE contact_user_officer_type = 'Nodal Officer'
                                    GROUP BY project_id
                                    ) pcu ON pcu.project_id = p.project_id
                                $userCondi $condi and pipr.project_id is null";
        $data['projectNoInvoiceProcessed'] = $this->CommonMdl->rawQueryObj($projectNoInvoiceProcessed);

        return $data;
    }

    public function getTenderCall($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
        //pending
        $tender_published = "Select count(p.project_id) as project_count,
        Round(sum(p.proposed_tentative_cost)/10000000,2) as amount,
        Case when tender_call.tender_published =1 then 'Completed'
        when tender_call.tender_published = 0  or tender_call.tender_published ='' or tender_call.tender_published is null then 'Pending'
        else 'Not Updated'
        end as status
        From tbl_project p
        Left JOIN tbl_project_add_new_call tender_call ON tender_call.project_id =p.project_id
        $userCondi $condi
        group by status
        ";
        $data['tender_published'] = $this->CommonMdl->SinglerawQueryObj($tender_published);

        //tender Successful
        $tender_successful = "Select count(p.project_id) as project_count
        From tbl_project p
        $userCondi $condi AND p.tender_successful =1
        GROUP BY p.tender_successful
        ";
        $data['tender_successful'] = $this->CommonMdl->rawQueryObj($tender_successful);
        //tender floated
        $floated = "Select count( distinct p.project_id) as project_count
        From tbl_project p
        Left JOIN tbl_project_add_new_call tender_call ON tender_call.project_id =p.project_id
        $userCondi $condi AND tender_call.tender_published =1
        GROUP BY tender_call.tender_published
        ";
        $data['floated'] = $this->CommonMdl->rawQueryObj($floated);
        //tender ongoing
        $tenderOngoing = "SELECT
                COUNT(p.project_id) AS project_count
            FROM tbl_project p
            JOIN tbl_project_add_new_call tender_call
                ON tender_call.project_id = p.project_id
                $userCondi
                $condi
                AND (p.tender_successful = 2 OR p.tender_successful = 0)
                AND p.tender_published = 1
            ;
        ";
        $data['tenderOngoing'] = $this->CommonMdl->rawQueryObj($tenderOngoing);


        $tenderSummary = "SELECT
                SUM(CASE WHEN p.tender_published = 1 THEN 1 ELSE 0 END)                                                          AS tender_status_total_tenders,
                SUM(CASE WHEN p.tender_published = 0 OR p.tender_published IS NULL THEN 1 ELSE 0 END)                            AS tender_status_tender_pending,
                SUM(CASE WHEN p.tender_published = 1 AND t.tender_successful = 1 THEN 1 ELSE 0 END)                              AS tender_status_tender_successful,
                SUM(CASE WHEN t.tender_successful = 1 THEN 1 ELSE 0 END)                                                         AS total_tender_successful_yes,
                SUM(CASE WHEN c.cntCall > 0 AND p.tender_published = 1 AND (t.tender_successful =2 or t.tender_successful=3 OR t.tender_successful IS NULL) THEN 1 ELSE 0 END) AS tender_status_tender_ongoing,
                SUM(CASE WHEN t.tender_successful = 3 THEN 1 ELSE 0 END)                                                         AS total_tender_successful_in_progress,
                SUM(CASE WHEN c.cntCall = 1 AND t.tender_successful = 2 THEN 1 ELSE 0 END)                                       AS tender_status_tender_firstCall,
                SUM(CASE WHEN c.cntCall = 2 AND t.tender_successful = 2 THEN 1 ELSE 0 END)                                       AS tender_status_tender_secondCall,
                SUM(CASE WHEN c.cntCall = 3 AND t.tender_successful = 2 THEN 1 ELSE 0 END)                                       AS tender_status_tender_ThirdCall,
                SUM(CASE WHEN c.cntCall > 0 AND t.tender_successful = 0 THEN 1 ELSE 0 END)                                       AS tender_status_tender_failed
            FROM tbl_project p

            LEFT JOIN (
                SELECT project_id, MAX(id) AS latest_id, COUNT(id) AS cntCall
                FROM tbl_project_add_new_call
                WHERE status = 0
                GROUP BY project_id
            ) c ON p.project_id = c.project_id
            LEFT JOIN tbl_project_add_new_call t ON t.id = c.latest_id
           $userCondi
            $condi";

        $data['tenderSummary'] = $this->CommonMdl->SinglerawQueryObj($tenderSummary);
        // print_data($data['tenderSummary']);

        return $data;
    }

    public function getSimhasthFundDemand($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();

        $sql = " Select count(p.project_id) as project_count, Round(Sum(pwfdp.project_demand_amount)/ 10000000, 2) as amount
        from tbl_project_wise_fund_demand_process pwfdp
        left join tbl_project p on pwfdp.project_id = p.project_id
        left join tbl_fund_demand fd on fd.id = pwfdp.fund_demand_id
        $userCondi $condi and pwfdp.project_demand_amount!=0 and pwfdp.is_deleted = 0";

        $data['simhasthDemand'] = $this->CommonMdl->rawQueryObj(" $sql and fd.project_amount_type=1");

        $sql2 = " Select count(p.project_id) as project_count,  Round(Sum(pwfdp.project_process_amount)/ 10000000, 2) as amount
        from tbl_project_wise_fund_demand_process pwfdp
        left join tbl_project p on pwfdp.project_id = p.project_id
        left join tbl_fund_demand fd on fd.id = pwfdp.fund_demand_id
        $userCondi $condi and pwfdp.project_process_amount!=0 and pwfdp.is_deleted = 0";
        // echo $sql2;
        $data['simhasthProcessed'] = $this->CommonMdl->rawQueryObj(" $sql2 and fd.project_amount_type=1");

        $demandCount   = isset($data['simhasthDemand'][0]->project_count) ? $data['simhasthDemand'][0]->project_count : 0;
        $demandAmount  = isset($data['simhasthDemand'][0]->amount) ? $data['simhasthDemand'][0]->amount : 0;

        $processedCount  = isset($data['simhasthProcessed'][0]->project_count) ? $data['simhasthProcessed'][0]->project_count : 0;
        $processedAmount = isset($data['simhasthProcessed'][0]->amount) ? $data['simhasthProcessed'][0]->amount : 0;

        $pending = new stdClass();
        $pending->project_count = $demandCount - $processedCount;
        $pending->amount        = $demandAmount - $processedAmount;

        $data['simhasthPending'] = [$pending];

        return $data;
    }

    public function getLAFundDemand($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();

        $sql = " Select count(p.project_id) as project_count, Round(Sum(pwfdp.project_demand_amount)/ 10000000, 2) as amount
        from tbl_project_wise_fund_demand_process pwfdp
        left join tbl_project p on pwfdp.project_id = p.project_id
        left join tbl_fund_demand fd on fd.id = pwfdp.fund_demand_id
        $userCondi $condi and pwfdp.project_demand_amount!=0 and pwfdp.is_deleted = 0";

        $data['LADemand'] = $this->CommonMdl->rawQueryObj(" $sql and fd.project_amount_type=2");

        $sql2 = " Select count(p.project_id) as project_count,  Round(Sum(pwfdp.project_process_amount)/ 10000000, 2) as amount
        from tbl_project_wise_fund_demand_process pwfdp
        left join tbl_project p on pwfdp.project_id = p.project_id
        left join tbl_fund_demand fd on fd.id = pwfdp.fund_demand_id
        $userCondi $condi and pwfdp.project_process_amount!=0 and pwfdp.is_deleted = 0";
        // echo $sql2;
        $data['LAProcessed'] = $this->CommonMdl->rawQueryObj(" $sql2 and fd.project_amount_type=2");

        $demandCount   = isset($data['LADemand'][0]->project_count) ? $data['LADemand'][0]->project_count : 0;
        $demandAmount  = isset($data['LADemand'][0]->amount) ? $data['LADemand'][0]->amount : 0;

        $processedCount  = isset($data['LAProcessed'][0]->project_count) ? $data['LAProcessed'][0]->project_count : 0;
        $processedAmount = isset($data['LAProcessed'][0]->amount) ? $data['LAProcessed'][0]->amount : 0;

        $pending = new stdClass();
        $pending->project_count = $demandCount - $processedCount;
        $pending->amount        = $demandAmount - $processedAmount;

        $data['LAPending'] = [$pending];

        return $data;
    }

    public function uc($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();

        // ── 1. Projects WHERE UC IS CREATED ──────────────────────────────────
        $ucCreatedSql = "SELECT p.project_id,
            IFNULL(uc_count.total_uc_count, 0) AS total_uc_count
        FROM tbl_project p
        LEFT JOIN (
            SELECT project_id, COUNT(id) AS total_uc_count
            FROM tbl_project_agency_uc
            GROUP BY project_id
        ) uc_count ON uc_count.project_id = p.project_id
        $userCondi $condi
        AND IFNULL(uc_count.total_uc_count, 0) > 0
        GROUP BY p.project_id";

        // ── 2. Projects WHERE UC IS NOT CREATED (directly from tbl_project) ──
        $ucNotCreatedSql = "SELECT p.project_id
        FROM tbl_project p
        LEFT JOIN tbl_project_agency_uc uc ON uc.project_id = p.project_id
        $userCondi $condi
        AND uc.project_id IS NULL
        GROUP BY p.project_id";

        // ── 3. Total UC count (all UC records) ───────────────────────────────
        $totalUCSql = "SELECT COUNT(uc.id) AS total_uc
        FROM tbl_project p
        LEFT JOIN tbl_project_agency_uc uc ON uc.project_id = p.project_id
        $userCondi $condi";

        // ── Fetch counts ──────────────────────────────────────────────────────
        $ucCreatedCount    = $this->CommonMdl->rawQueryObj("SELECT COUNT(*) AS cnt FROM ($ucCreatedSql) t");
        $ucNotCreatedCount = $this->CommonMdl->rawQueryObj("SELECT COUNT(*) AS cnt FROM ($ucNotCreatedSql) t");
        $totalUC           = $this->CommonMdl->rawQueryObj($totalUCSql);

        // ── Fetch rows ────────────────────────────────────────────────────────
        $ucCreatedRows    = $this->CommonMdl->rawQueryObj("$ucCreatedSql ORDER BY p.project_id");
        $ucNotCreatedRows = $this->CommonMdl->rawQueryObj("$ucNotCreatedSql ORDER BY p.project_id");

        $data = [
            // Projects with UC created
            'ucCreatedRows'         => $ucCreatedRows,
            'ucCreatedCount'        => isset($ucCreatedCount[0]->cnt)    ? (int)$ucCreatedCount[0]->cnt    : 0,

            // Projects with NO UC created
            'ucNotCreatedRows'      => $ucNotCreatedRows,
            'ucNotCreatedCount'     => isset($ucNotCreatedCount[0]->cnt) ? (int)$ucNotCreatedCount[0]->cnt : 0,

            // Total number of UC records across all projects
            'totalUCCount'          => isset($totalUC[0]->total_uc)      ? (int)$totalUC[0]->total_uc      : 0,
        ];
        // print_data($data);

        return $data;
    }

    public function getNoc($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
        $sql = " Select count(p.project_id) as project_count, Round(Sum(p.proposed_tentative_cost)/10000000,2) as amount
        from tbl_project p
        join tbl_project_noc pn on pn.project_id = p.project_id
        $userCondi $condi ";

        $sqlDistinct = " Select count(distinct p.project_id) as project_count, Round(Sum(p.proposed_tentative_cost)/10000000,2) as amount
        from tbl_project p
        join tbl_project_noc pn on pn.project_id = p.project_id
        $userCondi $condi ";

        $sqlRequired = " Select count(p.project_id) as project_count, Round(Sum(p.proposed_tentative_cost)/10000000,2) as amount
        from tbl_project p
        $userCondi $condi
        and p.is_noc_dependency_requried = 1
         ";

        $sqlNotRequired = " Select count(p.project_id) as project_count, Round(Sum(p.proposed_tentative_cost)/10000000,2) as amount
        from tbl_project p
        $userCondi $condi
        and p.is_noc_dependency_requried = 0
        ";

        // NOC dependency required but no NOC record created yet
        $sqlNotUpdated = " Select count(p.project_id) as project_count, Round(Sum(p.proposed_tentative_cost)/10000000,2) as amount
        from tbl_project p
        $userCondi $condi
        and p.is_noc_dependency_requried = 1
        and p.project_id NOT IN (Select distinct project_id from tbl_project_noc) ";


        // NOC
        $data['nocDistinct']    = $this->CommonMdl->rawQueryObj(" $sqlDistinct");
        $data['nocTotal']       = $this->CommonMdl->rawQueryObj(" $sql");
        $data['nocCompleted']   = $this->CommonMdl->rawQueryObj(" $sql and pn.noc_status=1");
        $data['nocPending']     = $this->CommonMdl->rawQueryObj(" $sql and pn.noc_status=0");
        $data['nocNotRequired'] = $this->CommonMdl->rawQueryObj(" $sqlNotRequired");
        $data['sqlRequired'] = $this->CommonMdl->rawQueryObj(" $sqlRequired");
        $data['nocNotUpdated']  = $this->CommonMdl->rawQueryObj(" $sqlNotUpdated");

        return $data;
    }
    public function kml($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();

        $sql = " SELECT count(p.project_id) as project_count, Round(Sum(p.proposed_tentative_cost)/10000000,2) as amount
        FROM tbl_project p
        $userCondi $condi ";

        // PROJECTS WHERE KML CREATED - distinct projects with at least one KML
        $data['kmlProjectsCreated'] = $this->CommonMdl->rawQueryObj("
        SELECT count(distinct p.project_id) as project_count, Round(Sum(p.proposed_tentative_cost)/10000000,2) as amount
        FROM tbl_project p
        JOIN tbl_project_location_mapping pml ON pml.project_id = p.project_id AND pml.location_file_type = 'KML'
        $userCondi $condi
        ");

        // PROJECTS KML NOT UPDATED - no KML uploaded at all
        $data['kmlNotUpdated'] = $this->CommonMdl->rawQueryObj("
        $sql AND p.project_id NOT IN (SELECT DISTINCT project_id FROM tbl_project_location_mapping WHERE location_file_type = 'KML')
        ");

        // TOTAL KML CREATED - all KML records count (not distinct projects)
        $data['kmlTotalCreated'] = $this->CommonMdl->rawQueryObj("
        SELECT count(pml.id) as project_count, Round(Sum(p.proposed_tentative_cost)/10000000,2) as amount
        FROM tbl_project p
        JOIN tbl_project_location_mapping pml ON pml.project_id = p.project_id AND pml.location_file_type = 'KML'
        $userCondi $condi
        ");

        // DETAILED ROWS - projects with KML uploaded (with per-project kml_count)
        $klmUploadedRows = $this->CommonMdl->rawQueryObj("
        SELECT p.project_id, d.district_name,
               a.agency_name as agency, b.agency_name as department,
               p.project_title,
               COUNT(pml.id) as kml_count
        FROM tbl_project p
        JOIN tbl_project_location_mapping pml ON pml.project_id = p.project_id AND pml.location_file_type = 'KML'
        JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
        JOIN tbl_agency b ON b.agency_id = p.project_department_id
        JOIN tbl_districts d ON d.id = p.project_districts_id
        $userCondi $condi
        GROUP BY p.project_id, d.district_name, a.agency_name, b.agency_name, p.project_title
        ORDER BY a.agency_name, p.project_title
        ");

        $data['klmUploaded']      = $klmUploadedRows;
        $data['klmUploadedCount'] = count($klmUploadedRows ?? []);

        // DETAILED ROWS - projects with no KML uploaded
        $klmPendingRows = $this->CommonMdl->rawQueryObj("
            SELECT p.project_id, p.project_title
            FROM tbl_project p
            $userCondi $condi
            AND p.project_id NOT IN (
                SELECT DISTINCT project_id FROM tbl_project_location_mapping WHERE location_file_type = 'KML'
            )
            ORDER BY p.project_title
        ");

        $data['klmPending']      = $klmPendingRows;
        $data['klmPendingCount'] = count($klmPendingRows ?? []);



        return $data;
    }

    public function getlandAquisition($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
        $sql = " Select count(p.project_id) as project_count, Round(Sum(p.proposed_tentative_cost)/10000000,2) as amount
        from tbl_project p
        $userCondi $condi ";

        // LAND ACQUISITION REQUIRED
        $data['laRequired']    = $this->CommonMdl->rawQueryObj(" $sql and p.land_acquisition_req=1");
        $data['laNotRequired'] = $this->CommonMdl->rawQueryObj(" $sql and p.land_acquisition_req=0");
        $data['laNotUpdated'] = $this->CommonMdl->rawQueryObj(" $sql and p.land_acquisition_req is null");

        // LAND ACQUISITION STATUS
        $data['laStatusStarted']           = $this->CommonMdl->rawQueryObj(" $sql and p.land_acquisition_req=1 and p.land_acquisition_status=1");
        $data['laStatusToBeStarted']       = $this->CommonMdl->rawQueryObj(" $sql and p.land_acquisition_req=1 and p.land_acquisition_status=2");
        $data['laStatusPendingForApproval'] = $this->CommonMdl->rawQueryObj(" $sql and p.land_acquisition_req=1 and p.land_acquisition_status=3");

        // LAND TYPE
        $data['laLandTypePublic']  = $this->CommonMdl->rawQueryObj(" $sql and p.land_acquisition_req=1 and p.land_type=1");
        $data['laLandTypePrivate'] = $this->CommonMdl->rawQueryObj(" $sql and p.land_acquisition_req=1 and p.land_type=2");
        $data['laLandTypeBoth']    = $this->CommonMdl->rawQueryObj(" $sql and p.land_acquisition_req=1 and p.land_type=3");

        // LAND AREA
        $data['laAreaTotal']   = $this->CommonMdl->rawQueryObj(" Select Round(Sum(p.land_area),2) as land_area from tbl_project p $userCondi $condi and p.land_acquisition_req=1");
        $data['laAreaPublic']  = $this->CommonMdl->rawQueryObj(" Select Round(Sum(p.land_area),2) as land_area from tbl_project p $userCondi $condi and p.land_acquisition_req=1 and p.land_type=1");
        $data['laAreaPrivate'] = $this->CommonMdl->rawQueryObj(" Select Round(Sum(p.land_area),2) as land_area from tbl_project p $userCondi $condi and p.land_acquisition_req=1 and p.land_type=2");
        $data['laAreaBoth']    = $this->CommonMdl->rawQueryObj(" Select Round(Sum(p.land_area),2) as land_area from tbl_project p $userCondi $condi and p.land_acquisition_req=1 and p.land_type=3");

        // LAND ACQUISITION AMOUNT
        $data['laAcquisitionAmount']  = $this->CommonMdl->rawQueryObj(" Select count(p.project_id) as project_count, Round(Sum(p.land_acquisition_amount)/10000000,2) as amount from tbl_project p $userCondi $condi and p.land_acquisition_req=1 and p.land_acquisition_amount > 0");

        // LAND COMPENSATION AMOUNT
        $data['laCompensationAmount'] = $this->CommonMdl->rawQueryObj(" Select count(p.project_id) as project_count, Round(Sum(p.land_compensation_amount)/10000000,2) as amount from tbl_project p $userCondi $condi and p.land_acquisition_req=1 and p.land_compensation_amount > 0");

        return $data;
    }
    public function getPhysicalProgress($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
        $sql = " SELECT count(p.project_id) as project_count, Round(Sum(p.proposed_tentative_cost)/10000000,2) as amount
        FROM tbl_project p
        $userCondi $condi and p.work_order_issued=1 ";

        // PHYSICAL PROGRESS - matching getdepartmentWiseProjedtProgressData conditions exactly
        $data['noProgress']     = $this->CommonMdl->rawQueryObj(" $sql AND (p.physical_progress IS NULL OR p.physical_progress = 0)");
        $data['progress1to10']  = $this->CommonMdl->rawQueryObj(" $sql AND p.physical_progress >= 1  AND p.physical_progress <= 10");
        $data['progress11to25'] = $this->CommonMdl->rawQueryObj(" $sql AND p.physical_progress >= 11 AND p.physical_progress <= 25");
        $data['progress26to50'] = $this->CommonMdl->rawQueryObj(" $sql AND p.physical_progress >= 26 AND p.physical_progress <= 50");
        $data['progress51to75'] = $this->CommonMdl->rawQueryObj(" $sql AND p.physical_progress >= 51 AND p.physical_progress <= 75");
        $data['progress76to99'] = $this->CommonMdl->rawQueryObj(" $sql AND p.physical_progress > 75  AND p.physical_progress < 100");
        $data['progress100']    = $this->CommonMdl->rawQueryObj(" $sql AND p.physical_progress = 100");

        // DELAYED PROGRESS - matching getdepartmentWiseProjectDelayProgressData conditions exactly
        $data['noDifference']   = $this->CommonMdl->rawQueryObj(" $sql AND (
                                    (p.requiredPhysicalPercentage - p.physical_progress) IS NULL
                                    OR (p.requiredPhysicalPercentage - p.physical_progress) = 0
                                    OR (p.physical_progress - p.requiredPhysicalPercentage) > 0
                                )");
        $data['diff1to10']      = $this->CommonMdl->rawQueryObj(" $sql AND (p.requiredPhysicalPercentage - p.physical_progress) > 0   AND (p.requiredPhysicalPercentage - p.physical_progress) <= 10");
        $data['diff11to25']     = $this->CommonMdl->rawQueryObj(" $sql AND (p.requiredPhysicalPercentage - p.physical_progress) > 10  AND (p.requiredPhysicalPercentage - p.physical_progress) <= 25");
        $data['diff26to50']     = $this->CommonMdl->rawQueryObj(" $sql AND (p.requiredPhysicalPercentage - p.physical_progress) > 25  AND (p.requiredPhysicalPercentage - p.physical_progress) <= 50");
        $data['diff51to75']     = $this->CommonMdl->rawQueryObj(" $sql AND (p.requiredPhysicalPercentage - p.physical_progress) > 50  AND (p.requiredPhysicalPercentage - p.physical_progress) <= 75");
        $data['diff76to100']    = $this->CommonMdl->rawQueryObj(" $sql AND (p.requiredPhysicalPercentage - p.physical_progress) > 75  AND (p.requiredPhysicalPercentage - p.physical_progress) <= 100");

        return $data;
    }
    public function getPhotoAndVideo($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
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
                        $userCondi $condi AND dd.photo_name !=''   GROUP BY p.project_id ";
        $data['ProjectPhotoAndVideoData'] = $this->CommonMdl->rawQueryObj($sqlProjectPhotoAndVideo);
        return $data;
    }

    public function getDelayMonitoringDataAjax()
    {
        $whereCondi = $this->_getFilters();

        $userId = $this->session->userdata('cv_user_id');

        $whereCondi .= ' AND p.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND allowed_status = 1 ) ';





        $sql = "SELECT
            SUM(CASE WHEN p.division_committee_approval = 2 AND p.created_on !='' THEN 1 ELSE 0 END) AS division_committee_pending,
            SUM(CASE WHEN p.division_committee_approval = 2 AND DATEDIFF(NOW(), p.created_on) < 30 THEN 1 ELSE 0 END) AS division_committee_pending_lt_30,
            SUM(CASE WHEN p.division_committee_approval = 2 AND DATEDIFF(NOW(), p.created_on) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS division_committee_pending_30_45,
            SUM(CASE WHEN p.division_committee_approval = 2 AND DATEDIFF(NOW(), p.created_on) BETWEEN 45 AND 60 THEN 1 ELSE 0 END) AS division_committee_pending_45_60,
            SUM(CASE WHEN p.division_committee_approval = 2 AND DATEDIFF(NOW(), p.created_on) > 60 THEN 1 ELSE 0 END) AS division_committee_pending_gt_60,

            SUM(CASE WHEN p.committee_approval = 2 AND p.division_committee_approval_date!='' THEN 1 ELSE 0 END) AS committee_approvale_pending,
            SUM(CASE WHEN p.committee_approval = 2 AND DATEDIFF(NOW(), p.division_committee_approval_date) < 30 THEN 1 ELSE 0 END) AS committee_approval_lt_30,
            SUM(CASE WHEN p.committee_approval = 2 AND DATEDIFF(NOW(), p.division_committee_approval_date) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS committee_approval_30_45,
            SUM(CASE WHEN p.committee_approval = 2 AND DATEDIFF(NOW(), p.division_committee_approval_date) BETWEEN 45 AND 60 THEN 1 ELSE 0 END) AS committee_approval_45_60,
            SUM(CASE WHEN p.committee_approval = 2 AND DATEDIFF(NOW(), p.division_committee_approval_date) > 60 THEN 1 ELSE 0 END) AS committee_approval_gt_60,

            SUM(CASE WHEN p.mantri_approval = 2 AND p.committee_approval_date!='' THEN 1 ELSE 0 END) AS mantri_approval_pending,
            SUM(CASE WHEN p.mantri_approval = 2 AND DATEDIFF(NOW(), p.committee_approval_date) < 30 THEN 1 ELSE 0 END) AS mantri_approval_pending_lt_30,
            SUM(CASE WHEN p.mantri_approval = 2 AND DATEDIFF(NOW(), p.committee_approval_date) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS mantri_approval_pending_30_45,
            SUM(CASE WHEN p.mantri_approval = 2 AND DATEDIFF(NOW(), p.committee_approval_date) BETWEEN 45 AND 60 THEN 1 ELSE 0 END) AS mantri_approval_pending_45_60,
            SUM(CASE WHEN p.mantri_approval = 2 AND DATEDIFF(NOW(), p.committee_approval_date) > 60 THEN 1 ELSE 0 END) AS mantri_approval_pending_gt_60,

            SUM(CASE WHEN p.sfc_efc_psc_approvals = 2 AND p.sfc_efc_psc_type='SFC' AND p.created_on!='' THEN 1 ELSE 0 END) AS sfc_approvals_pending,
            SUM(CASE WHEN p.sfc_efc_psc_approvals = 2 AND p.sfc_efc_psc_type='SFC' AND DATEDIFF(NOW(), p.created_on) < 30 THEN 1 ELSE 0 END) AS sfc_approvals_pending_lt_30,
            SUM(CASE WHEN p.sfc_efc_psc_approvals = 2 AND p.sfc_efc_psc_type='SFC' AND DATEDIFF(NOW(), p.created_on) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS sfc_approvals_pending_30_45,
            SUM(CASE WHEN p.sfc_efc_psc_approvals = 2 AND p.sfc_efc_psc_type='SFC' AND DATEDIFF(NOW(), p.created_on) BETWEEN 45 AND 60 THEN 1 ELSE 0 END) AS sfc_approvals_pending_45_60,
            SUM(CASE WHEN p.sfc_efc_psc_approvals = 2 AND p.sfc_efc_psc_type='SFC' AND DATEDIFF(NOW(), p.created_on) > 60 THEN 1 ELSE 0 END) AS sfc_approvals_pending_gt_60,

            SUM(CASE WHEN p.sfc_efc_psc_approvals = 2 AND p.sfc_efc_psc_type='EFC' AND p.created_on!='' THEN 1 ELSE 0 END) AS efc_approvals_pending,
            SUM(CASE WHEN p.sfc_efc_psc_approvals = 2 AND p.sfc_efc_psc_type='EFC' AND DATEDIFF(NOW(), p.created_on) < 30 THEN 1 ELSE 0 END) AS efc_approvals_pending_lt_30,
            SUM(CASE WHEN p.sfc_efc_psc_approvals = 2 AND p.sfc_efc_psc_type='EFC' AND DATEDIFF(NOW(), p.created_on) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS efc_approvals_pending_30_45,
            SUM(CASE WHEN p.sfc_efc_psc_approvals = 2 AND p.sfc_efc_psc_type='EFC' AND DATEDIFF(NOW(), p.created_on) BETWEEN 45 AND 60 THEN 1 ELSE 0 END) AS efc_approvals_pending_45_60,
            SUM(CASE WHEN p.sfc_efc_psc_approvals = 2 AND p.sfc_efc_psc_type='EFC' AND DATEDIFF(NOW(), p.created_on) > 60 THEN 1 ELSE 0 END) AS efc_approvals_pending_gt_60,

            SUM(CASE WHEN p.sfc_efc_psc_approvals = 2 AND p.sfc_efc_psc_type='PSC' AND p.created_on!='' THEN 1 ELSE 0 END) AS psc_approvals_pending,
            SUM(CASE WHEN p.sfc_efc_psc_approvals = 2 AND p.sfc_efc_psc_type='PSC' AND DATEDIFF(NOW(), p.created_on) < 30 THEN 1 ELSE 0 END) AS psc_approvals_pending_lt_30,
            SUM(CASE WHEN p.sfc_efc_psc_approvals = 2 AND p.sfc_efc_psc_type='PSC' AND DATEDIFF(NOW(), p.created_on) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS psc_approvals_pending_30_45,
            SUM(CASE WHEN p.sfc_efc_psc_approvals = 2 AND p.sfc_efc_psc_type='PSC' AND DATEDIFF(NOW(), p.created_on) BETWEEN 45 AND 60 THEN 1 ELSE 0 END) AS psc_approvals_pending_45_60,
            SUM(CASE WHEN p.sfc_efc_psc_approvals = 2 AND p.sfc_efc_psc_type='PSC' AND DATEDIFF(NOW(), p.created_on) > 60 THEN 1 ELSE 0 END) AS psc_approvals_pending_gt_60,

            SUM(CASE WHEN p.dpr_status = 1  AND p.committee_approval_date!='' THEN 1 ELSE 0 END) AS dpr_status_pending,
            SUM(CASE WHEN p.dpr_status = 1  AND DATEDIFF(NOW(), p.committee_approval_date) < 30 THEN 1 ELSE 0 END) AS dpr_status_pending_lt_30,
            SUM(CASE WHEN p.dpr_status = 1  AND DATEDIFF(NOW(), p.committee_approval_date) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS dpr_status_pending_30_45,
            SUM(CASE WHEN p.dpr_status = 1  AND DATEDIFF(NOW(), p.committee_approval_date) BETWEEN 45 AND 60 THEN 1 ELSE 0 END) AS dpr_status_pending_45_60,
            SUM(CASE WHEN p.dpr_status = 1  AND DATEDIFF(NOW(), p.committee_approval_date) > 60 THEN 1 ELSE 0 END) AS dpr_status_pending_gt_60,

            SUM(CASE WHEN p.technical_sanction = 2  AND p.pro_completion_date!='' THEN 1 ELSE 0 END) AS technical_sanction_pending,
            SUM(CASE WHEN p.technical_sanction = 2  AND DATEDIFF(NOW(), p.pro_completion_date) < 15 THEN 1 ELSE 0 END) AS technical_sanction_pending_lt_15,
            SUM(CASE WHEN p.technical_sanction = 2  AND DATEDIFF(NOW(), p.pro_completion_date) BETWEEN 15 AND 30 THEN 1 ELSE 0 END) AS technical_sanction_pending_15_30,
            SUM(CASE WHEN p.technical_sanction = 2  AND DATEDIFF(NOW(), p.pro_completion_date) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS technical_sanction_pending_30_45,
            SUM(CASE WHEN p.technical_sanction = 2  AND DATEDIFF(NOW(), p.pro_completion_date) > 45 THEN 1 ELSE 0 END) AS technical_sanction_pending_gt_45,

            SUM(CASE WHEN p.administrative_sanction = 2  AND p.pro_completion_date!='' THEN 1 ELSE 0 END) AS administrative_sanction_pending,
            SUM(CASE WHEN p.administrative_sanction = 2  AND DATEDIFF(NOW(), p.pro_completion_date) < 30 THEN 1 ELSE 0 END) AS administrative_sanction_pending_lt_30,
            SUM(CASE WHEN p.administrative_sanction = 2  AND DATEDIFF(NOW(), p.pro_completion_date) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS administrative_sanction_pending_30_45,
            SUM(CASE WHEN p.administrative_sanction = 2  AND DATEDIFF(NOW(), p.pro_completion_date) BETWEEN 45 AND 60 THEN 1 ELSE 0 END) AS administrative_sanction_pending_45_60,
            SUM(CASE WHEN p.administrative_sanction = 2  AND DATEDIFF(NOW(), p.pro_completion_date) > 60 THEN 1 ELSE 0 END) AS administrative_sanction_pending_gt_60,

            SUM(CASE WHEN p.tender_successful = 0  AND p.committee_approval_date !='' THEN 1 ELSE 0 END) AS tender_successful_pending,
            SUM(CASE WHEN p.tender_successful = 0  AND DATEDIFF(NOW(), p.committee_approval_date) < 60 THEN 1 ELSE 0 END) AS tender_successful_pending_lt_60,
            SUM(CASE WHEN p.tender_successful = 0  AND DATEDIFF(NOW(), p.committee_approval_date) BETWEEN 60 AND 90 THEN 1 ELSE 0 END) AS tender_successful_pending_60_90,
            SUM(CASE WHEN p.tender_successful = 0  AND DATEDIFF(NOW(), p.committee_approval_date) BETWEEN 90 AND 120 THEN 1 ELSE 0 END) AS tender_successful_pending_90_120,
            SUM(CASE WHEN p.tender_successful = 0  AND DATEDIFF(NOW(), p.committee_approval_date) > 120 THEN 1 ELSE 0 END) AS tender_successful_pending_gt_120,

            SUM(CASE WHEN p.technical_evaluation = 0  AND p.tender_closing_date!='' THEN 1 ELSE 0 END) AS technical_evaluation_pending,
            SUM(CASE WHEN p.technical_evaluation = 0  AND DATEDIFF(NOW(), p.tender_closing_date) < 8 THEN 1 ELSE 0 END) AS technical_evaluation_pending_lt_8,
            SUM(CASE WHEN p.technical_evaluation = 0  AND DATEDIFF(NOW(), p.tender_closing_date) BETWEEN 8 AND 15 THEN 1 ELSE 0 END) AS technical_evaluation_pending_8_15,
            SUM(CASE WHEN p.technical_evaluation = 0  AND DATEDIFF(NOW(), p.tender_closing_date) BETWEEN 15 AND 30 THEN 1 ELSE 0 END) AS technical_evaluation_pending_15_30,
            SUM(CASE WHEN p.technical_evaluation = 0  AND DATEDIFF(NOW(), p.tender_closing_date) > 30 THEN 1 ELSE 0 END) AS technical_evaluation_pending_gt_30,

            SUM(CASE WHEN p.financial_evaluation = 0  AND p.technical_evaluation_date !='' THEN 1 ELSE 0 END) AS financial_evaluation_pending,
            SUM(CASE WHEN p.financial_evaluation = 0  AND DATEDIFF(NOW(), p.technical_evaluation_date) < 8 THEN 1 ELSE 0 END) AS financial_evaluation_pending_lt_8,
            SUM(CASE WHEN p.financial_evaluation = 0  AND DATEDIFF(NOW(), p.technical_evaluation_date) BETWEEN 8 AND 15 THEN 1 ELSE 0 END) AS financial_evaluation_pending_8_15,
            SUM(CASE WHEN p.financial_evaluation = 0  AND DATEDIFF(NOW(), p.technical_evaluation_date) BETWEEN 15 AND 30 THEN 1 ELSE 0 END) AS financial_evaluation_pending_15_30,
            SUM(CASE WHEN p.financial_evaluation = 0  AND DATEDIFF(NOW(), p.technical_evaluation_date) > 30 THEN 1 ELSE 0 END) AS financial_evaluation_pending_gt_30,

            SUM(CASE WHEN p.financial_sanction = 0  AND p.financial_evaluation_date !='' THEN 1 ELSE 0 END) AS financial_sanction_pending,
            SUM(CASE WHEN p.financial_sanction = 0  AND DATEDIFF(NOW(), p.financial_evaluation_date) < 15 THEN 1 ELSE 0 END) AS financial_sanction_pending_lt_15,
            SUM(CASE WHEN p.financial_sanction = 0  AND DATEDIFF(NOW(), p.financial_evaluation_date) BETWEEN 15 AND 30 THEN 1 ELSE 0 END) AS financial_sanction_pending_15_30,
            SUM(CASE WHEN p.financial_sanction = 0  AND DATEDIFF(NOW(), p.financial_evaluation_date) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS financial_sanction_pending_30_45,
            SUM(CASE WHEN p.financial_sanction = 0  AND DATEDIFF(NOW(), p.financial_evaluation_date) > 45 THEN 1 ELSE 0 END) AS financial_sanction_pending_gt_45,

            SUM(CASE WHEN p.loi_issued = 0  AND p.financial_sanction_date !='' THEN 1 ELSE 0 END) AS loi_issued_pending,
            SUM(CASE WHEN p.loi_issued = 0  AND DATEDIFF(NOW(), p.financial_sanction_date) < 3 THEN 1 ELSE 0 END) AS loi_issued_pending_lt_3,
            SUM(CASE WHEN p.loi_issued = 0  AND DATEDIFF(NOW(), p.financial_sanction_date) BETWEEN 3 AND 10 THEN 1 ELSE 0 END) AS loi_issued_pending_3_10,
            SUM(CASE WHEN p.loi_issued = 0  AND DATEDIFF(NOW(), p.financial_sanction_date) BETWEEN 10 AND 15 THEN 1 ELSE 0 END) AS loi_issued_pending_10_15,
            SUM(CASE WHEN p.loi_issued = 0  AND DATEDIFF(NOW(), p.financial_sanction_date) > 15 THEN 1 ELSE 0 END) AS loi_issued_pending_gt_15,

            SUM(CASE WHEN p.agreement_signed = 0  AND p.loi_date !='' THEN 1 ELSE 0 END) AS agreement_signed_pending,
            SUM(CASE WHEN p.agreement_signed = 0  AND DATEDIFF(NOW(), p.loi_date) < 15 THEN 1 ELSE 0 END) AS agreement_signed_pending_lt_15,
            SUM(CASE WHEN p.agreement_signed = 0  AND DATEDIFF(NOW(), p.loi_date) BETWEEN 15 AND 30 THEN 1 ELSE 0 END) AS agreement_signed_pending_15_30,
            SUM(CASE WHEN p.agreement_signed = 0  AND DATEDIFF(NOW(), p.loi_date) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) AS agreement_signed_pending_30_45,
            SUM(CASE WHEN p.agreement_signed = 0  AND DATEDIFF(NOW(), p.loi_date) > 45 THEN 1 ELSE 0 END) AS agreement_signed_pending_gt_45,

            SUM(CASE WHEN p.work_order_issued = 0  AND p.agreement_date!='' THEN 1 ELSE 0 END) AS work_order_issued_pending,
            SUM(CASE WHEN p.work_order_issued = 0  AND DATEDIFF(NOW(), p.agreement_date) < 3 THEN 1 ELSE 0 END) AS work_order_issued_pending_lt_3,
            SUM(CASE WHEN p.work_order_issued = 0  AND DATEDIFF(NOW(), p.agreement_date) BETWEEN 3 AND 10 THEN 1 ELSE 0 END) AS work_order_issued_pending_3_10,
            SUM(CASE WHEN p.work_order_issued = 0  AND DATEDIFF(NOW(), p.agreement_date) BETWEEN 10 AND 15 THEN 1 ELSE 0 END) AS work_order_issued_pending_10_15,
            SUM(CASE WHEN p.work_order_issued = 0  AND DATEDIFF(NOW(), p.agreement_date) > 15 THEN 1 ELSE 0 END) AS work_order_issued_pending_gt_15

            FROM `tbl_agency`
            LEFT JOIN tbl_project p ON p.executing_agency_id = tbl_agency.agency_id WHERE
            tbl_agency.agency_status=1 AND p.project_status=1 AND p.is_deleted = 0  $whereCondi";

        $summaryData = $this->CommonMdl->rawQueryObj($sql);
        $res['summaryData'] = $summaryData[0];
        $res['summaryhtml'] = $this->load->view('delayMonitoringTabsPages/summaryViewTab', $res, true);
        $data['completeDelayedMonitoringAjaxPage'] = $this->load->view('dashboardDelayTabView', $res, true);

        echo json_encode($data);
        exit;
    }

    public function tenderCallDetails()
    {

        $data = array();

        $department_id = $this->input->post('department_id') ?? [];
        $is_critical = $this->input->post('is_critical');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $project_id = $this->input->post('project_id');
        $project_category_id = $this->input->post('project_category_id');

        $userId = $this->session->userdata('cv_user_id');

        if ($start_date != '') {
            $start_date = date('Y-m-d', strtotime($start_date));
        }
        if ($end_date != '') {
            $end_date = date('Y-m-d', strtotime($end_date));
        }

        $whereCondi = ' AND tbl_project.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND allowed_status = 1 ) ';
        if (!empty($department_id)) {
            $departmentIds = implode(',', $department_id);
            $departmentIds = str_replace("Select Department,", "", $departmentIds);

            if ($departmentIds != '') {
                $whereCondi .= " AND tbl_project.project_department_id IN($departmentIds)";
            }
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
        if ($project_category_id != '') {
            $whereCondi .= " AND tbl_project.project_category_id='$project_category_id'";
        }

        $sql = "SELECT tbl_agency.agency_id,tbl_agency.agency_name,tbl_project.project_id,tbl_agency.agency_role_id,tbl_project_add_new_call.*,tbl_project.project_title FROM `tbl_project_add_new_call`
        LEFT JOIN tbl_project ON tbl_project_add_new_call.project_id = tbl_project.project_id
        LEFT JOIN tbl_agency ON tbl_project.project_department_id = tbl_agency.agency_id
        WHERE tbl_agency.agency_status=1 AND tbl_project.project_status=1 AND tbl_project.is_deleted = 0 AND tbl_project_add_new_call.status=0 AND tbl_project_add_new_call.project_id=$project_id $whereCondi";

        $data = [];
        $data['tenderCallArr'] = $this->CommonMdl->rawQueryObj($sql);
        // print_data($data);
        $data['project_id'] = $project_id;

        //for image section
        $sqlImageDocs = "SELECT tbl_project_docs.*  FROM `tbl_project_docs`
           LEFT JOIN tbl_project ON tbl_project.project_id = tbl_project_docs.project_id WHERE tbl_project_docs.`is_delete` = 0 AND tbl_project.project_status=1 AND tbl_project.is_deleted = 0  AND tender_id > 0 AND tbl_project_docs.project_id=$project_id";

        $tenderImgAr = $this->CommonMdl->rawQueryObj($sqlImageDocs);
        $tenderImgKeyValArr = [];
        if (!empty($tenderImgAr)) {
            foreach ($tenderImgAr as $key => $imgData) {
                $tenderImgKeyValArr[$imgData->tender_id][$imgData->doc_field_name][] = base_url() .  $imgData->doc_field_value;
            }
        }

        // print_data($tenderImgKeyValAr);
        $data['tenderImgKeyValArr'] = $tenderImgKeyValArr;

        $htmlReporting = $this->load->view('dashboard/popupModal/TenderCall', $data, TRUE);
        echo $htmlReporting;
        die;
    }

    public function projectPhysicalProgress($project_id = 0, $condArr = array())
    {
        $department_id = 0;
        $is_critical = '';
        $start_date = '';
        $end_date = '';
        $project_category_id = '';
        $national_priority = '';
        $infrastructure_type = '';
        $monitoring_time = '';
        $project_priority = '';
        $project_districts_id = 0;
        $switchValue = '';
        $budget_type = '';
        $sfc_efc_psc_type = '';
        $sfc_efc_psc_approvals = '';
        $dpr_status = '';
        $technical_sanction = '';
        $administrative_sanction = '';
        $tender_published = '';
        $technical_evaluation = '';
        $financial_evaluation = '';
        $financial_sanction = '';
        $loi_issued = '';
        $agreement_signed = '';
        $work_order_issued = '';
        $cost_range = '';

        if (!empty($condArr)) {
            if (isset($condArr['department_id'])) {
                $department_id = @$condArr['department_id'];
            }
            if (isset($condArr['is_critical'])) {
                $is_critical = @$condArr['is_critical'];
            }
            if (isset($condArr['start_date'])) {
                $start_date = @$condArr['start_date'];
            }
            if (isset($condArr['end_date'])) {
                $end_date = @$condArr['end_date'];
            }
            if (isset($condArr['project_category_id'])) {
                $project_category_id = @$condArr['project_category_id'];
            }

            if (isset($condArr['national_priority'])) {
                $national_priority = @$condArr['national_priority'];
            }
            if (isset($condArr['infrastructure_type'])) {
                $infrastructure_type = @$condArr['infrastructure_type'];
            }
            if (isset($condArr['monitoring_time'])) {
                $monitoring_time = @$condArr['monitoring_time'];
            }
            if (isset($condArr['project_priority'])) {
                $project_priority = @$condArr['project_priority'];
            }
            if (isset($condArr['project_districts_id'])) {
                $project_districts_id = @$condArr['project_districts_id'];
            }
            if (isset($condArr['switchValue'])) {
                $switchValue = @$condArr['switchValue'];
            }
            if (isset($condArr['budget_type'])) {
                $budget_type = $condArr['budget_type'];
            }
            if (isset($condArr['sfc_efc_psc_type'])) {
                $sfc_efc_psc_type = $condArr['sfc_efc_psc_type'];
            }
            if (isset($condArr['sfc_efc_psc_approvals'])) {
                $sfc_efc_psc_approvals = $condArr['sfc_efc_psc_approvals'];
            }
            if (isset($condArr['dpr_status'])) {
                $dpr_status = $condArr['dpr_status'];
            }
            if (isset($condArr['technical_sanction'])) {
                $technical_sanction = $condArr['technical_sanction'];
            }
            if (isset($condArr['administrative_sanction'])) {
                $administrative_sanction = $condArr['administrative_sanction'];
            }
            if (isset($condArr['tender_published'])) {
                $tender_published = $condArr['tender_published'];
            }
            if (isset($condArr['technical_evaluation'])) {
                $technical_evaluation = $condArr['technical_evaluation'];
            }
            if (isset($condArr['financial_evaluation'])) {
                $financial_evaluation = $condArr['financial_evaluation'];
            }
            if (isset($condArr['financial_sanction'])) {
                $financial_sanction = $condArr['financial_sanction'];
            }
            if (isset($condArr['loi_issued'])) {
                $loi_issued = $condArr['loi_issued'];
            }
            if (isset($condArr['agreement_signed'])) {
                $agreement_signed = $condArr['agreement_signed'];
            }
            if (isset($condArr['work_order_issued'])) {
                $work_order_issued = $condArr['work_order_issued'];
            }
            $cost_range = '';
            if (isset($condArr['cost_range'])) {
                $cost_rangeArr = $condArr['cost_range'];
                if (!empty($cost_rangeArr) && is_array($cost_rangeArr)) {
                    $costconditions2 = [];
                    foreach ($cost_rangeArr as $range) {
                        $range = trim($range);
                        if ($range !== '') {
                            $costconditions2[] = "tbl_project.mantri_sanctioned_amount $range";
                        }
                    }
                    if (!empty($costconditions2)) {
                        $cost_range .= " AND (" . implode(' OR ', $costconditions2) . ")";
                    }
                }
            }
        }

        if ($start_date != '') {
            $start_date = date('Y-m-d', strtotime($start_date));
        }
        if ($end_date != '') {
            $end_date = date('Y-m-d', strtotime($end_date));
        }

        $user_id = $this->session->userdata('cv_user_id');

        $whereCondi = ' AND tbl_project.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $user_id . ' AND allowed_status = 1) ';
        if ($project_id > 0) {
            $cond = ['project_type' => 'cv', 'project_status' => 1, 'project_id' => $project_id];
            $whereCondi .= " AND project_type ='cv' AND project_status=1 AND is_deleted = 0 AND project_id='$project_id'";
        } else {
            $cond = ['project_type' => 'cv', 'project_status' => 1];
            $whereCondi .= " AND project_type ='cv' AND project_status=1 AND is_deleted = 0 ";
        }
        if (!empty($department_id)) {
            $departmentids = implode(',', $department_id);
            $departmentids = str_replace("Select Department,", "", $departmentids);
            if ($departmentids != '') {

                $whereCondi .= " AND (project_department_id IN($departmentids) OR executing_agency_id IN($departmentids))";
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


        if ($is_critical != '') {
            $whereCondi .= " AND tbl_project.is_critical_project = $is_critical";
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
        // if ($national_priority != '' && $national_priority != '--Select--') {
        //     $whereCondi .= " AND tbl_project.national_priority=$national_priority";
        // }
        if ($infrastructure_type != '' && $infrastructure_type != '--Select--') {
            $whereCondi .= " AND tbl_project.infrastructure_type=$infrastructure_type";
        }
        if ($monitoring_time != '' && $monitoring_time != '--Select--') {
            $whereCondi .= " AND tbl_project.monitoring_time=$monitoring_time";
        }
        if ($project_priority != '' && $project_priority != '--Select--') {
            $whereCondi .= " AND tbl_project.project_priority=$project_priority";
        }

        // if ($budget_type != '' && $budget_type != '--Select--') {
        //     $whereCondi .= " AND FIND_IN_SET(" . $budget_type . ", tbl_project.budget_type) ";
        // }
        // if ($sfc_efc_psc_type != '') {
        //     $whereCondi .= " AND tbl_project.sfc_efc_psc_type = '$sfc_efc_psc_type'";
        // }
        if ($sfc_efc_psc_approvals != '') {
            $whereCondi .= " AND tbl_project.sfc_efc_psc_approvals = $sfc_efc_psc_approvals";
        }
        if ($dpr_status != '') {
            $whereCondi .= " AND tbl_project.dpr_status = $dpr_status";
        }
        // if ($technical_sanction != '') {
        //     $whereCondi .= " AND tbl_project.technical_sanction = $technical_sanction";
        // }
        // if ($administrative_sanction != '') {
        //     $whereCondi .= " AND tbl_project.administrative_sanction = $administrative_sanction";
        // }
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

        if ($cost_range != '') {
            $whereCondi .= " AND tbl_project.proposed_tentative_cost $cost_range ";
        }


        $projects = $this->CommonMdl->rawQueryObj("SELECT * FROM tbl_project WHERE 1 $whereCondi");
        if (empty($projects)) {
            $projects = array();
        }

        $data = [];
        foreach ($projects as $key => $project) {
            $sql = "SELECT MIN(task_start_date) as startPD, MAX(task_end_date) as endPD FROM tbl_project_task WHERE project_task_parent_id=0 AND task_delete_status='no' AND project_id=" . $project->project_id;
            $projectDats = $this->CustomMdl->rawQuery($sql);
            if ($projectDats[0]['startPD'] == "" || $projectDats[0]['endPD'] == "") {
                continue;
            }
            $project->project_start_date = $projectDats[0]['startPD'];
            $project->project_completion_date = $projectDats[0]['endPD'];
            $activityData['completed'] = [];
            $activityData['delayed'] = [];
            $activityData['notstart'] = [];
            $activityData['ontime'] = [];
            $childType = "Stage";
            $totalWeightageActivityProgress = 0;
            $totalWeightageActivityProgressRequired = 0;
            $total_activites_days = 0;
            $maxDelayedBy = 0;
            $maxUpdatedOn = 0;
            $isCriticalDelay = 0;
            $start = 0;
            $end = 0;
            $stages = $this->CommonMdl->getMappedStage($project->project_id);

            foreach ($stages as $key => $stage) {
                $tasks = $this->CommonMdl->getRow('tbl_project_task', '*', ['project_stage_id' => $stage->project_stage_id, 'task_delete_status' => 'no', 'project_task_parent_id' => '0']);
                if (empty($tasks)) {
                    continue;
                }
                $sql = "SELECT MIN(activity_start_date) as startD, MAX(activity_end_date) as endD FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_stage_id =" . $stage->project_stage_id;
                $records = $this->CustomMdl->rawQuery($sql);
                if (!empty($records)) {
                    $startD = $records[0]['startD'];
                    $endD = $records[0]['endD'];
                    $total_activites_days = $total_activites_days + getDaysBetween2Dates(date('Y-m-d', strtotime($startD)), date('Y-m-d', strtotime($endD)));
                } else {
                    $startD = 0;
                    $endD = 0;
                    $total_activites_days = 0;
                }
                $taskData = stageProgress($stage, $project);
                $activityData['completed'] = array_merge($activityData['completed'], $taskData['child']['completed']);
                $activityData['delayed'] = array_merge($activityData['delayed'], $taskData['child']['delayed']);
                $activityData['notstart'] = array_merge($activityData['notstart'], $taskData['child']['notstart']);
                $activityData['ontime'] = array_merge($activityData['ontime'], $taskData['child']['ontime']);
                if ($taskData['maxUpdatedOn'] > $maxUpdatedOn) {
                    $maxUpdatedOn = $taskData['maxUpdatedOn'];
                }
                if ($taskData['isCriticalDelay']) {
                    $isCriticalDelay = $isCriticalDelay + $taskData['isCriticalDelay'];
                }

                $stage->physicalProgress = $taskData;

                //print_data($taskData);
                $totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);
                $totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);
                $stage->totalWeightageProgress = $totalWeightageProgress;
                $daysToCompleteActivity = getDaysBetween2Dates($startD, $endD);
                $weightageActivity = ($stage->project_stage_weighted) ? $stage->project_stage_weighted / 100 : $stage->project_stage_weighted;
                $weightageActivityProgress = $totalWeightageProgress * $weightageActivity;
                $totalWeightageProgress = $totalWeightageProgress + $weightageActivityProgress;
                $totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;

                ## CALCULATION OF REQUIRED %
                $avgWeightageProgress = ($stage->totalWeightageProgress) ? $stage->totalWeightageProgress : 0;
                $avgWeightageProgress = ($avgWeightageProgress > 100) ? 100 : $avgWeightageProgress;
                ## CALCULATION OF REQUIRED %
                $daysDiffWithEndDate = getDaysBetween2Dates($startD, $endD);
                $daysDiffWithCurrentDate = getDaysBetween2Dates($startD, date('Y-m-d'));
                $percentageRequiredInOneDay = 0;
                if ($daysDiffWithEndDate) {
                    $percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
                }
                $requiredPercentage = $totalWeightageRequired;
                $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
                $diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
                $totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + $requiredPercentage * $weightageActivity;
                ## NEW
                $daysDelayedOrBefore = 0;
                if ($percentageRequiredInOneDay) {
                    $daysDelayedOrBefore = round($diffrenceInProgress / $percentageRequiredInOneDay);
                }
                $taskDelayedBy = 0;
                if ($daysDelayedOrBefore > 0) {
                    $delayedByLabel = "Approx. Delayed by :";
                    $taskDelayedBy = $daysDelayedOrBefore;
                    $unit = " days";
                    // if(strtotime($task->task_end_date)<strtotime(date('Y-m-d'))){
                    if ($maxDelayedBy < $taskData['maxDelayedBy']) {
                        $maxDelayedBy = $taskData['maxDelayedBy'];
                    }
                    // }
                } else {
                    $delayedByLabel = "Ahead by :";
                    $taskDelayedBy = $daysDelayedOrBefore * (-1);
                    $unit = " days";
                }
                if ($avgWeightageProgress == 100) {
                    $delayedByLabel = "";
                    $taskDelayedBy = "";
                    $unit = "";
                }
                $stage->avgWeightageProgress = $avgWeightageProgress;
                $stage->diffrenceInProgress = $diffrenceInProgress;
                $stage->taskDelayedBy = $taskDelayedBy;
                ## CALCULATION OF REQUIRED %
                ## STATUS OF TASK
                $current_date = date('Y-m-d');

                if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
                    $currentTaskStatus = "delayed";
                    $color = getStatusColor("delayed");
                    //array_push($activityData['delayed'], $stage);
                } else if ($avgWeightageProgress == 100) {
                    $currentTaskStatus = "completed";
                    $color = getStatusColor("completed");
                    //array_push($activityData['completed'], $stage);
                } else if ($avgWeightageProgress < 100 && (strtotime($endD) < strtotime($current_date))) {
                    $currentTaskStatus = "delayed";
                    $color = getStatusColor("delayed");
                    //array_push($activityData['delayed'], $stage);
                } else if ($avgWeightageProgress == 0 && (strtotime($startD) > strtotime($current_date))) {
                    $currentTaskStatus = "notstart";
                    $color = getStatusColor("notstart");
                    //array_push($activityData['notstart'], $stage);
                } else if ($avgWeightageProgress < 100 && (strtotime($endD) >= strtotime($current_date))) {
                    $currentTaskStatus = "ontime";
                    $color = getStatusColor("ontime");
                    //array_push($activityData['ontime'], $stage);
                }
            }
            $totalWeightageRequired = round(($totalWeightageActivityProgressRequired), 2);
            $totalWeightageProgress = round(($totalWeightageActivityProgress), 2);
            ## CALCULATION OF REQUIRED %
            $avgWeightageProgress = ($totalWeightageProgress) ? $totalWeightageProgress : 0;
            ## CALCULATION OF REQUIRED %
            $daysDiffWithEndDate = getDaysBetween2Dates($project->project_start_date, $project->project_completion_date);
            $daysDiffWithCurrentDate = getDaysBetween2Dates($project->project_start_date, date('Y-m-d'));
            $percentageRequiredInOneDay = 0;
            if ($daysDiffWithEndDate) {
                $percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
            }
            $requiredPercentage = $totalWeightageRequired;
            $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
            $diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
            ## NEW
            $daysDelayedOrBefore = 0;
            if ($percentageRequiredInOneDay) {
                $daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
            }
            $taskDelayedBy = 0;
            if ($daysDelayedOrBefore > 0) {
                $delayedByLabel = "Approx. Delayed by :";
                $taskDelayedBy = $daysDelayedOrBefore;
                $unit = " days<br/>";
                if ($maxDelayedBy == 0) {
                    $expectedEndDateLabel = "Expected End Date :";
                    $expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date . ' + ' . $taskDelayedBy . ' days'));
                } else {
                    // $expectedEndDateLabel = "Expected End Date :";
                    //$expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy'])."<br/>";
                    $expectedEndDateLabel = "Expected End Date :";
                    if (strtotime($project->project_completion_date) < $maxDelayedBy) {
                        $expectedEndDateValue = Date('M j, Y', $maxDelayedBy);
                    } else if (strtotime($project->project_completion_date) > $maxDelayedBy) {

                        $expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date . ' + ' . $taskDelayedBy . ' days'));
                    } else {
                        $expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date));
                    }
                }
            } else {
                $delayedByLabel = "Ahead by :";
                $taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
                $unit = " days<br/>";
                $expectedEndDateLabel = "Expected End Date :";
                $expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date . ' - ' . $taskDelayedBy . ' days'));
            }

            if ($avgWeightageProgress == 100) {
                // $delayedByLabel = "Completed On :";
                // $taskDelayedBy = date('Y-m-d', $task->completed_date);
                $delayedByLabel = "";
                $taskDelayedBy = "";
                $unit = "";
                $expectedEndDateLabel = "";
                $expectedEndDateValue = "";
            }
            ## CALCULATION OF REQUIRED %
            ## STATUS OF TASK
            $current_date = date('Y-m-d');

            if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
                $currentTaskStatus = "delayed";
                $color = getStatusColor("delayed");
            } else if ($avgWeightageProgress == 100) {
                $currentTaskStatus = "completed";
                $color = getStatusColor("completed");
            } else if ($avgWeightageProgress < 100 && (strtotime($project->project_completion_date) < strtotime($current_date))) {
                $currentTaskStatus = "delayed";
                $color = getStatusColor("delayed");
            } else if ($avgWeightageProgress == 0 && (strtotime($project->project_start_date) > strtotime($current_date))) {
                $currentTaskStatus = "notstart";
                $color = getStatusColor("notstart");
                // $expectedEndDateLabel = "Expected End Date : ";
                // $expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date));
                $expectedEndDateValue = "";
                $expectedEndDateLabel = "";
            } else if ($avgWeightageProgress < 100 && (strtotime($project->project_start_date) >= strtotime($current_date))) {
                $currentTaskStatus = "ontime";
                $color = getStatusColor("ontime");
            } else if ($avgWeightageProgress < 100 && $avgWeightageProgress > 0 && $avgWeightageProgress >= $requiredPercentage) {
                $currentTaskStatus = "ontime";
                $color = getStatusColor("ontime");
            }

            $taskData['isCriticalDelay'] = $isCriticalDelay;
            $activityLabel = "Activity";
            if ($taskData['isCriticalDelay'] > 1) {
                $activityLabel = "Activities";
            }
            if (@$currentTaskStatus == 'delayed' && $taskData['isCriticalDelay']) {
                $delayReason = "<br/><b>Reason For Delay : </b> Actual Progress and " . $taskData['isCriticalDelay'] . " Critical " . $activityLabel . " Delayed";
                $currentTaskStatus = "delayed";
                $color = getStatusColor("delayed");
            } else if ($taskData['isCriticalDelay']) {
                //print_data($taskData);
                $delayReason = "<br/><b>Reason For Delay : </b> " . $taskData['isCriticalDelay'] . " Critical " . $activityLabel . " Delayed";
                $currentTaskStatus = "delayed";
                $color = getStatusColor("delayed");
            } else if (@$currentTaskStatus == 'delayed') {
                //print_data($taskData);
                $delayReason = "<br/><b>Reason For Delay : </b> Actual Progress Delayed";
                $currentTaskStatus = "delayed";
                $color = getStatusColor("delayed");
            } else {
                $delayReason = "";
            }
            $finalUserProject = [];
            $usersProject = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
            foreach ($usersProject as $key => $p) {
                array_push($finalUserProject, $p->project_id);
            }
            //CHILD TASKS OR ACTIVITY
            $per = str_replace('.00', '', number_format($avgWeightageProgress, 2, '.', ''));
            $req_per = str_replace('.00', '', number_format($requiredPercentage, 2, '.', ''));
            $text = "Actual: " . $per . "%  , Required: " . $req_per . "% | Timeline: " . date('M j,Y', strtotime($project->project_start_date)) . " - " . date('M j,Y', strtotime($project->project_completion_date)) . '';

            $dataArray = array(
                "p_id" => $project->project_id,
                "p_id_en" => encrypt($project->project_id),
                "hasAccess" => (in_array($project->project_id, $finalUserProject)) ? 1 : 0,
                "name" => $project->project_title,
                "start" => strtotime($project->project_start_date) * 1000,
                "end" => strtotime($project->project_completion_date) * 1000,
                "completed" => $avgWeightageProgress / 100,
                "text" => $text,
                "childType" => $childType,
                'lastModified' => ($maxUpdatedOn) ? date('M j,Y', $maxUpdatedOn) : 'NA',
                'weightageProgress' => round($avgWeightageProgress, 2),
                "actualProgress" => $avgWeightageProgress,
                "requiredPercentage" => $requiredPercentage,
                "diffrenceInProgress" => ($expectedEndDateLabel == "") ? number_format($diffrenceInProgress, 2) . "%" : number_format($diffrenceInProgress, 2) . "%<br/>",
                "delayedByLabel" => $delayedByLabel,
                "taskDelayedBy" => $taskDelayedBy . $unit,
                "expectedEndDateLabel" => $expectedEndDateLabel,
                "expectedEndDateValue" => $expectedEndDateValue,
                "status" => @$currentTaskStatus,
                "color" => ($avgWeightageProgress > $requiredPercentage) ? getStatusColor("ontime") : @$color,
                "delayReason" => $delayReason,
                "delayedChild" => $activityData['delayed'],
                "completedChild" => $activityData['completed'],
                "ontimeChild" => $activityData['ontime'],
                "notstartedChild" => $activityData['notstart'],
                'child' => $activityData,
                "childStatusLabel" => "Task Status:",
                "childStatus" => "Not Started " . count($activityData['notstart']) . ", On Time " . count($activityData['ontime']) . ", Delayed " . count($activityData['delayed']) . ", Completed " . count($activityData['completed']),
                'project_code' => $project->project_code,
                'project_title' =>  $project->project_title,
                'project_details' => $project->project_details,
                'project_start_date' => $project->project_start_date,
                'project_completion_date' => $project->project_completion_date,
                'expected_completion_date' => $project->expected_completion_date,
                'project_budget_cost' => $project->project_budget_cost,
                'project_document' => $project->project_document,
                'contact_user_id' => $project->contact_user_id,
                'finance_contact_user_id' => $project->finance_contact_user_id,
                'contractor_contact_user_id' => $project->contractor_contact_user_id,
                'project_status' => $project->project_status,
                'project_dependency' => $project->project_dependency,
                'project_type' => $project->project_type,
                'is_kumbh' => $project->is_kumbh,
                'project_scheme' => $project->project_scheme,
                'payment_mode' => $project->payment_mode,
                'payment_frequency' => $project->payment_frequency,
                'pro_timeline' => $project->pro_timeline,
                'project_districts_id' => $project->project_districts_id,
                'project_department_id' => $project->project_department_id,
                'executing_agency_id' => $project->executing_agency_id,
                'project_lat' => $project->project_lat,
                'project_long' => $project->project_long,
                'contract_amount' => $project->contract_amount,
                'is_critical_project' => $project->is_critical_project,
                'committee_approval' => $project->committee_approval,
                'committee_approval_date' => $project->committee_approval_date,
                'cs_sanctioned_amount' => $project->cs_sanctioned_amount,
                'mantri_approval' => $project->mantri_approval,
                'mantri_approval_date' => $project->mantri_approval_date,
                'mantri_sanctioned_amount' => $project->mantri_sanctioned_amount,
                'sfc_efc_psc_approvals' => $project->sfc_efc_psc_approvals,
                'sfc_efc_psc_type' => $project->sfc_efc_psc_type,
                'efc_psc_approval_date' => $project->efc_psc_approval_date,
                'efc_psc_pending_date' => $project->efc_psc_pending_date,
                'budget_type' => $project->budget_type,
                'dpr_status' => $project->dpr_status,
                'pro_start_date' => $project->pro_start_date,
                'pro_completion_date' => $project->pro_completion_date,
                'land_acquisition_req' => $project->land_acquisition_req,
                'land_acquisition_status' => $project->land_acquisition_status,
                'land_type' => $project->land_description,
                'land_description' => $project->land_description,
                'land_area' => $project->land_area,
                'land_acquisition_amount' => $project->land_acquisition_amount,
                'land_compensation_amount' => $project->land_compensation_amount,
                'technical_sanction' => $project->technical_sanction,
                'technical_sanction_date' => $project->technical_sanction_date,
                'technical_sanction_amount' => $project->technical_sanction_amount,
                'administrative_sanction' => $project->administrative_sanction,
                'administrative_sanction_date' => $project->administrative_sanction_date,
                'administrative_sanction_amount' => $project->administrative_sanction_amount,
                'tender_published' => $project->tender_published,
                'tender_published_date' => $project->tender_published_date,
                'tender_closing_date' => $project->tender_closing_date,
                'technical_evaluation' => $project->technical_evaluation,
                'technical_evaluation_date' => $project->technical_evaluation_date,
                'financial_evaluation' => $project->financial_evaluation,
                'financial_evaluation_date' => $project->financial_evaluation_date,
                'financial_sanction' => $project->financial_sanction,
                'financial_sanction_date' => $project->financial_sanction_date,
                'tender_successful' => $project->tender_successful,
                'tender_reason' => $project->tender_reason,
                'vender_onboard' => $project->vender_onboard,
                'vendor_name' => $project->vendor_name,
                'loi_issued' => $project->loi_issued,
                'loi_date' => $project->loi_date,
                'agreement_signed' => $project->agreement_signed,
                'agreement_date' => $project->agreement_date,
                'agreement_amount' => $project->agreement_amount,
                'work_order_issued' => $project->work_order_issued,
                'work_order_issued_date' => $project->work_order_issued_date,
                'implementation_start' => $project->implementation_start,
                'is_group_project' => $project->is_group_project,
                'pro_group_type' => $project->pro_group_type,
                'group_name_id' => $project->group_name_id,
                'created_on' => $project->created_on,
                'updated_on' => $project->updated_on,
                'updated_by' => $project->updated_by,
                'project_category_id' => $project->project_category_id,
                'project_approval_status' => $project->project_approval_status,
                'physical_progress' => $project->physical_progress,
                'financial_progress' => $project->financial_progress,
                'fund_disbursed' => $project->fund_disbursed,
                'project_priority' => $project->project_priority,
                'cm_ghoshna' => $project->cm_ghoshna,
                'national_priority' => $project->national_priority,
                'infrastructure_type' => $project->infrastructure_type,
                'monitoring_time' => $project->monitoring_time,
                'proposed_tentative_cost' => $project->proposed_tentative_cost

            );
            array_push($data, $dataArray);
        }
        return $data;
    }

    public function basicDetailsData()
    {
        $data = array();
        $progressArr = array();
        $tenderCallArr = array();

        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $whichpopup = $this->input->post('whichpopup');
        $project_category_id = $this->input->post('project_category');

        if ($start_date != '') {
            $start_date = date('Y-m-d', strtotime($start_date));
        }
        if ($end_date != '') {
            $end_date = date('Y-m-d', strtotime($end_date));
        }

        // 1. Using p alias for simple sum query
        $sql = "SELECT p.project_department_id, SUM(p.mantri_sanctioned_amount) AS total_amount FROM tbl_project p WHERE p.project_status=1 AND p.is_deleted = 0 GROUP BY p.project_department_id";
        $deptAmtArr = $this->CommonMdl->rawQueryObj($sql);

        $deptAmounts = [];
        if (!empty($deptAmtArr)) {
            foreach ($deptAmtArr as $row) {
                $deptAmounts[$row->project_department_id] = $row->total_amount;
            }
        }

        $userId = $this->session->userdata('cv_user_id');
        $whereCondi = "";
        // 2. Applying p alias to filters
        $whereCondi .= ' AND p.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND allowed_status = 1) ';
        $whereCondi .= $this->_getFilters(); // Note: Ensure _getFilters() handles the alias or use bare names if distinct

        if ($whichpopup == 'total_proposed_projects') {
            $whereCondi .= " AND p.project_approval_status=2";
        }
        if ($whichpopup == 'total_sanctioned_project') {
            $whereCondi .= " AND p.project_approval_status=1";
        }
        if ($whichpopup == 'dpr_Completed') {
            $whichpopup = 'dpr_completed';
            $whereCondi .= " AND p.dpr_status=2";
        }
        if ($whichpopup == 'dpr_Pending') {
            $whichpopup = 'dpr_pending';
            $whereCondi .= " AND p.dpr_status= 1";
        }
        if ($whichpopup == 'dpr_Tender Without DPR') {
            $whichpopup == 'tender_without_dpr';
            $whereCondi .= " AND p.dpr_status=3";
        }
        if ($whichpopup == 'dpr_DPR Not Required') {
            $whichpopup == 'dpr_not_required';
            $whereCondi .= " AND p.dpr_status=4";
        }
        if ($whichpopup == 'dpr_Not Updated') {
            $whichpopup == 'dpr_not_updated';
            $whereCondi .= " AND (p.dpr_status='' OR p.dpr_status IS NULL)";
        }
        if ($whichpopup == 'simhasth_fund_project') {
            $whereCondi .= " AND p.budget_type !='' AND FIND_IN_SET('223', p.budget_type) ";
        }
        if ($whichpopup == 'departments_fund_project') {
            $whereCondi .= " AND p.budget_type !='' AND NOT FIND_IN_SET('223', p.budget_type) ";
        }
        if ($whichpopup == 'critical_projects') {
            $whereCondi .= " AND p.is_critical_project=1";
        }
        if ($whichpopup == 'fund_agency_not_updated_project') {
            $whereCondi .= " AND (p.budget_type ='' OR p.budget_type IS NULL )";
        }
        if ($whichpopup == 'cm__announcement_projects') {
            $whereCondi .= " AND p.cm_ghoshna=1";
        }
        // if ($whichpopup == 'national_priority_projects') {
        //     $whereCondi .= " AND p.national_priority=1";
        // }

        // 3. Main SQL Queries using p alias
        if ($whichpopup == 'total_departments' || $whichpopup == 'total_executing_departments') {
            $sql = "SELECT p.*, p.pro_start_date, p.pro_completion_date, a.agency_id, a.agency_name,
                count(p.project_id) as totalProjectCnt,
                SUM(CASE WHEN p.is_critical_project = 1 THEN 1 ELSE 0 END) AS totalCritialCnt,
                SUM(CASE
                    WHEN p.mantri_sanctioned_amount > 0 THEN p.mantri_sanctioned_amount
                    WHEN p.cs_sanctioned_amount > 0 THEN p.cs_sanctioned_amount
                    ELSE p.proposed_tentative_cost
                END) AS totalAmt
                FROM tbl_agency a
                LEFT JOIN tbl_project p ON p.project_department_id = a.agency_id
                WHERE a.agency_status=1 AND p.project_status=1 AND p.is_deleted = 0 $whereCondi
                GROUP BY a.agency_id";
        } elseif ($whichpopup == 'total_agencies') {
            $sql = "SELECT p.*, p.pro_start_date, p.pro_completion_date, a.agency_id, a.agency_name,
                count(p.project_id) as totalProjectCnt,
                SUM(CASE WHEN p.is_critical_project = 1 THEN 1 ELSE 0 END) AS totalCritialCnt,
                SUM(CASE WHEN p.implementation_start = 1 THEN 1 ELSE 0 END) AS totalImplementation,
                SUM(CASE WHEN p.tender_published = 0 THEN 1 ELSE 0 END) AS totalTenderpublished,
                SUM(CASE
                    WHEN p.mantri_sanctioned_amount > 0 THEN p.mantri_sanctioned_amount
                    WHEN p.cs_sanctioned_amount > 0 THEN p.cs_sanctioned_amount
                    ELSE p.proposed_tentative_cost
                END) AS totalAmt
                FROM tbl_agency a
                LEFT JOIN tbl_project p ON p.executing_agency_id = a.agency_id
                WHERE a.agency_status=1 AND p.project_status=1 AND p.is_deleted = 0 $whereCondi
                GROUP BY a.agency_id";
        } else {
            // $sql = "SELECT tbl_project.*,tbl_project.project_id as newProjectIDforall,tbl_project.pro_start_date,tbl_project.pro_completion_date,tbl_agency.agency_id,tbl_agency.agency_name,tbl_project.project_title,tbl_project.project_budget_cost,tbl_project.is_critical_project,tbl_agency.agency_role_id,tbl_project.mantri_sanctioned_amount,tbl_project.cs_sanctioned_amount,tbl_project.project_department_id,tbl_project.project_category_id,tbl_project_category.category_name FROM `tbl_project` LEFT JOIN tbl_agency ON tbl_project.project_department_id = tbl_agency.agency_id LEFT JOIN tbl_project_category ON tbl_project_category.project_category_id = tbl_project.project_category_id WHERE tbl_agency.agency_status=1 AND tbl_project.project_status=1 $whereCondi";
            $sql = "SELECT p.* ,p.project_id as newProjectIDforall,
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
    			FROM tbl_project p
    			LEFT JOIN tbl_project_task t
    			ON t.project_id = p.project_id AND t.task_delete_status = 'no'

    			LEFT JOIN tbl_project_task_activity a
    			ON a.project_id = p.project_id AND a.activity_delete_status = 'no'

    			LEFT JOIN tbl_project_input_wise_remark r  ON r.project_id = p.project_id
    			WHERE 1 AND p.is_deleted = 0 $whereCondi
    			GROUP BY p.project_id
    			ORDER BY p.project_title ASC";
        }


        $data = [];
        $data['deptProArr'] = $this->CommonMdl->rawQueryObj($sql);
        if (!empty($data["deptProArr"])) {
            foreach ($data["deptProArr"] as $proVal) {
                $proTitleArr[$proVal->project_id] = $proVal->project_title;
                $physicalProgressArr = $this->projectPhysicalProgress($proVal->project_id);

                $getKMLOfProject = $this->CommonMdl->getResult('tbl_project_location_mapping', '*', array('project_id' => $proVal->project_id));

                $proVal->kmlProjectCount =  (!empty($getKMLOfProject) && count($getKMLOfProject) > 0) ? count($getKMLOfProject) : 'No';
                if (!empty($physicalProgressArr)) {
                    $progressArr[$physicalProgressArr[0]['p_id']]['physical_progress'] = number_format($physicalProgressArr[0]['actualProgress'], 2);
                    $progressArr[$physicalProgressArr[0]['p_id']]['financial_progress'] = number_format($physicalProgressArr[0]['requiredPercentage'], 2);
                    $progressArr[$physicalProgressArr[0]['p_id']]['actual_end_date'] = !empty($physicalProgressArr[0]['end']) ? date('Y-m-d', $physicalProgressArr[0]['end'] / 1000)  : '';
                    $progressArr[$physicalProgressArr[0]['p_id']]['Planned_end_date'] =  !empty($physicalProgressArr[0]['expectedEndDateValue'])
                        ? date('Y-m-d', strtotime($physicalProgressArr[0]['expectedEndDateValue'])) :  $progressArr[$physicalProgressArr[0]['p_id']]['actual_end_date'];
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
            $data['progressArr'] = $progressArr;
            $data['tenderCallArr'] = $tenderCallArr;
        }
        $data['whichpopup'] = $whichpopup;
        $data['categoryId'] = $project_category_id;
        $data['deptAmtkeyValArr'] = $deptAmounts;
        if ($whichpopup == 'total_projects' || $whichpopup == 'total_projects_amout' || $whichpopup == 'simhasth_fund_project' || $whichpopup == 'departments_fund_project' || $whichpopup == 'fund_agency_not_updated_project' || $whichpopup == 'cm__announcement_projects' || $whichpopup == 'national_priority_projects' || $whichpopup == 'critical_projects' || $whichpopup == 'dpr_completed' || $whichpopup == 'dpr_not_required' || $whichpopup == 'dpr_not_required' || $whichpopup == 'tender_without_dpr' || $whichpopup == 'dpr_pending' || $whichpopup == 'dpr_not_updated') {
            $htmlReporting = $this->load->view('dashboard/popupModal/monitorTableListingForDashboardPopUps', $data, TRUE);
        } else {
            $htmlReporting = $this->load->view('dashboard/popupModal/basic_details_tbl', $data, TRUE);
        }

        echo $htmlReporting;
    }

    public function funcdingAgenciesData()
    {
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
            $whereCondi .= " AND FIND_IN_SET(" . $budget_type . ", tbl_project.budget_type) ";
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
        if ($whichpopup == 'funcdingAgency' && $agency_id != '') {
            $whereCondi .= " AND tbl_project_donar_agency_mapping.agency_id=$agency_id";
        }

        if ($whichpopup == 'total_departments_fund') {
            $whereCondi .= ' AND tbl_agency.agency_role_id = 4 ';
        }

        if ($whichpopup == 'funcdingAgency' && $agency_id == '') {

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
                LEFT JOIN tbl_project_donar_agency_mapping  ON tbl_project_donar_agency_mapping.project_id = tbl_project.project_id AND tbl_project_donar_agency_mapping.agency_id > 0 WHERE tbl_project.project_status=1 AND tbl_project.is_deleted = 0 AND tbl_project_donar_agency_mapping.project_id IS NULL $whereCondi GROUP BY tbl_project.project_id ORDER BY tbl_project.project_title ASC";
        } else {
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

        if (!empty($data["deptProArr"])) {
            foreach ($data["deptProArr"] as $proVal) {
                $proTitleArr[$proVal->project_id] = $proVal->project_title;
                $physicalProgressArr = $this->projectPhysicalProgress($proVal->project_id);

                $getKMLOfProject = $this->CommonMdl->getResult('tbl_project_location_mapping', '*', array('project_id' => $proVal->project_id));

                $proVal->kmlProjectCount =  (!empty($getKMLOfProject) && count($getKMLOfProject) > 0) ? count($getKMLOfProject) : 'No';

                if (!empty($physicalProgressArr)) {
                    $progressArr[$physicalProgressArr[0]['p_id']]['physical_progress'] = number_format($physicalProgressArr[0]['actualProgress'], 2);
                    $progressArr[$physicalProgressArr[0]['p_id']]['financial_progress'] = number_format($physicalProgressArr[0]['requiredPercentage'], 2);
                    $progressArr[$physicalProgressArr[0]['p_id']]['actual_end_date'] = !empty($physicalProgressArr[0]['end']) ? date('Y-m-d', $physicalProgressArr[0]['end'] / 1000)  : '';
                    $progressArr[$physicalProgressArr[0]['p_id']]['Planned_end_date'] =  !empty($physicalProgressArr[0]['expectedEndDateValue'])
                        ? date('Y-m-d', strtotime($physicalProgressArr[0]['expectedEndDateValue'])) :  $progressArr[$physicalProgressArr[0]['p_id']]['actual_end_date'];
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
            $data['progressArr'] = $progressArr;
            $data['tenderCallArr'] = $tenderCallArr;
        }

        $data['whichpopup'] = $whichpopup;
        $data['agencyid'] = $agency_id;
        $data['categoryId'] = $project_category_id;
        $data['deptAmtkeyValArr'] = $deptAmounts;
        if ($whichpopup == 'funcdingAgency' || $whichpopup == 'total_departments_fund') {

            $htmlReporting = $this->load->view('dashboard/popupModal/monitorTableListingForDashboardPopUps', $data, TRUE);
        } else {
            $htmlReporting = $this->load->view('dashboard/popupModal/basic_details_tbl', $data, TRUE);
        }
        echo $htmlReporting;
    }

    public function demo($condi = '')
    {
        $userCondi = $this->getBaseProjectSQL();
        $funding_agency = '';
        $data['funding_agency'] = $this->CommonMdl->rawQueryObj($funding_agency);
        return $data;
    }


    public function newdetail()
    {
        $userId      = (int)$this->session->userdata('cv_user_id');
        $whereCondi  = " AND p.is_deleted = 0 AND p.project_status = 1";
        $whereCondi .= $this->_getFilters();

        $projecttype = $this->input->post('type');
        $view_mode   = $this->input->post('view_mode');
        $depttype    = $this->input->post('depttype');

        $typeFilter  = $this->_getProjectTypeFilter($projecttype);
        $view_type   = '';

        if (!empty($view_mode) && !empty($depttype) && $depttype != 'ViewAllProjectData') {
            if ($view_mode == 'department') {
                $view_type .= " AND p.project_department_id = " . (int)$depttype;
            } elseif ($view_mode == 'agency') {
                $view_type .= " AND p.executing_agency_id = " . (int)$depttype;
            } elseif ($view_mode == 'category') {
                $view_type .= " AND p.project_category_id = " . (int)$depttype;
            }
        }

        $sql = " SELECT p.*,
            p.project_id AS newProjectIDforall,
            d.district_name AS districtNames,

            IFNULL(photoInfo.total_photos, 0) AS total_photos,
            photoInfo.last_date,

            IFNULL(manpowerInfo.total_manpower, 0) AS total_manpower,
            IFNULL(manpowerInfo.total_machinery, 0) AS total_machinery,
            manpowerInfo.last_manpower_date,

            IFNULL(kmlInfo.kml_uploads, 0) AS kml_uploads,

            CASE WHEN taskInfo.total_tasks > 0 THEN 'Yes' ELSE 'No' END AS is_projectPlan,
            IFNULL(taskInfo.total_tasks, 0) AS total_tasks,
            IFNULL(taskInfo.total_activities, 0) AS total_activities,

            r.is_critical_yes_remark, r.is_critical_no_remark,
            r.committee_completed_remark, r.committee_pending_remark, r.committee_not_required_remark,
            r.mantri_completed_remark, r.mantri_pending_remark, r.mantri_not_required_remark,
            r.sfc_completed_remark, r.sfc_pending_remark, r.sfc_not_required_remark,
            r.dpr_under_preparation_remark, r.dpr_prepared_remark, r.dpr_tender_with_dpr_remark, r.dpr_not_required_remark,
            r.technical_sanction_completed_remark, r.technical_sanction_pending_remark, r.technical_sanction_not_required_remark,
            r.administrative_sanction_completed_remark, r.administrative_sanction_pending_remark, r.administrative_sanction_not_required_remark,
            r.vender_onboard_yes_remark, r.vender_onboard_no_remark,
            r.loi_issued_yes_remark, r.loi_issued_no_remark,
            r.agreement_signed_yes_remark, r.agreement_signed_no_remark,
            r.work_order_issued_yes_remark, r.work_order_issued_no_remark,
            r.implementation_start_yes_remark, r.implementation_start_no_remark,

            fundInfo.agency_ids,
            fundInfo.agency_role_ids,

            IFNULL(nocInfo.total_noc, 0) AS total_noc,
            IFNULL(nocInfo.noc_completed, 0) AS noc_completed,
            IFNULL(nocInfo.noc_pending, 0) AS noc_pending,

            IFNULL(ddInfo.total_drawing, 0) AS total_drawing,
            IFNULL(ddInfo.pending_drawing, 0) AS pending_drawing,
            IFNULL(ddInfo.approved_drawing, 0) AS approved_drawing,
            IFNULL(ddInfo.rejected_drawing, 0) AS rejected_drawing,

            IFNULL(inspInfo.total_inspection, 0) AS total_inspection,
            IFNULL(inspInfo.atr_submitted, 0) AS atr_submitted,

            IFNULL(scnInfo.total_scn, 0) AS total_scn,
            IFNULL(scnInfo.scn_closed, 0) AS scn_closed,

            CASE
                WHEN tender.tender_successful = 1 THEN 'Successful'
                WHEN tender.tender_successful = 0 THEN 'Failed'
                WHEN tender.tender_successful = 2 OR tender.tender_successful IS NULL THEN
                    CASE
                        WHEN t1.cntCall = 1 THEN 'First Call'
                        WHEN t1.cntCall = 2 THEN 'Second Call'
                        WHEN t1.cntCall = 3 THEN 'Third Call'
                        WHEN t1.cntCall > 3 THEN CONCAT(t1.cntCall, 'th Call')
                        ELSE 'No Call'
                    END
                ELSE 'Failed'
            END AS latest_tnd_status_label

        FROM tbl_project p

        LEFT JOIN tbl_districts d
            ON d.id = p.project_districts_id

        LEFT JOIN (
            SELECT project_id,
                COUNT(*) AS total_photos,
                MAX(DATE(created_on)) AS last_date
            FROM tbl_project_photo
            WHERE is_deleted = 0
            GROUP BY project_id
        ) photoInfo ON photoInfo.project_id = p.project_id

        LEFT JOIN (
            SELECT project_id,
                SUM(no_of_manpower) AS total_manpower,
                SUM(no_of_machinery) AS total_machinery,
                MAX(manpower_machinery_date) AS last_manpower_date
            FROM tbl_project_manpower_machinery
            GROUP BY project_id
        ) manpowerInfo ON manpowerInfo.project_id = p.project_id

        LEFT JOIN (
            SELECT project_id, COUNT(*) AS kml_uploads
            FROM tbl_project_location_mapping
            GROUP BY project_id
        ) kmlInfo ON kmlInfo.project_id = p.project_id

        LEFT JOIN (
            SELECT t.project_id,
                COUNT(DISTINCT t.project_task_id) AS total_tasks,
                COUNT(DISTINCT a.project_task_activity_id) AS total_activities
            FROM tbl_project_task t
            LEFT JOIN tbl_project_task_activity a
                ON a.project_id = t.project_id
                AND a.activity_delete_status = 'no'
            WHERE t.task_delete_status = 'no'
            GROUP BY t.project_id
        ) taskInfo ON taskInfo.project_id = p.project_id

        LEFT JOIN tbl_project_input_wise_remark r
            ON r.project_id = p.project_id

        LEFT JOIN (
            SELECT dam.project_id,
                GROUP_CONCAT(DISTINCT c.agency_id) AS agency_ids,
                GROUP_CONCAT(DISTINCT c.agency_role_id) AS agency_role_ids
            FROM tbl_project_donar_agency_mapping dam
            JOIN tbl_agency c ON c.agency_id = dam.agency_id
            WHERE dam.agency_id > 0
            GROUP BY dam.project_id
        ) fundInfo ON fundInfo.project_id = p.project_id

        LEFT JOIN (
            SELECT project_id,
                COUNT(*) AS total_noc,
                COUNT(CASE WHEN noc_status = 1 THEN 1 END) AS noc_completed,
                COUNT(CASE WHEN noc_status = 0 THEN 1 END) AS noc_pending
            FROM tbl_project_noc
            GROUP BY project_id
        ) nocInfo ON nocInfo.project_id = p.project_id

        LEFT JOIN (
            SELECT project_id,
                COUNT(*) AS total_drawing,
                COUNT(CASE WHEN design_drawing_status = 2 THEN 1 END) AS pending_drawing,
                COUNT(CASE WHEN design_drawing_status = 3 THEN 1 END) AS approved_drawing,
                COUNT(CASE WHEN design_drawing_status = 4 THEN 1 END) AS rejected_drawing
            FROM tbl_project_design_drawing
            GROUP BY project_id
        ) ddInfo ON ddInfo.project_id = p.project_id

        LEFT JOIN (
            SELECT project_id,
                COUNT(*) AS total_inspection,
                COUNT(CASE WHEN summary_action_taken_status = 1 THEN 1 END) AS atr_submitted
            FROM tbl_inspection_summary
            WHERE summary_inspection_status = 1
            GROUP BY project_id
        ) inspInfo ON inspInfo.project_id = p.project_id

        LEFT JOIN (
            SELECT project_id,
                COUNT(*) AS total_scn,
                COUNT(CASE WHEN scn_response_status = 1 THEN 1 END) AS scn_closed
            FROM tbl_scn
            GROUP BY project_id
        ) scnInfo ON scnInfo.project_id = p.project_id

        LEFT JOIN (
            SELECT project_id,
                MAX(id) AS latest_id,
                COUNT(id) AS cntCall
            FROM tbl_project_add_new_call
            WHERE status = 0
            GROUP BY project_id
        ) t1 ON t1.project_id = p.project_id
        LEFT JOIN tbl_project_add_new_call tender
            ON tender.id = t1.latest_id

        WHERE p.project_status = 1
            AND p.is_deleted = 0
            AND p.project_id IN (
                SELECT project_id FROM tbl_user_project
                WHERE user_id = $userId AND allowed_status = 1
            )
            $whereCondi $typeFilter $view_type

        ORDER BY p.project_title ASC ";

        $projectResults = $this->CommonMdl->rawQueryObj($sql);
        $data['deptProArr'] = $projectResults;

        $htmlReporting = $this->load->view('primary_dashboard/demobasic', $data, TRUE);
        echo $htmlReporting;
    }

    public function DepartmentList()
    {
        $data['title']      = 'Department List';
        $card_title         = $this->input->post('card_title');
        $data['card_title'] = $card_title;
        $data['view_mode']  = 'department';
        $type               = $this->input->post('type');
        $userCondi          = $this->getBaseProjectSQL();
        $condi              = $this->_getFilters();
        $typeFilter         = $this->_getProjectTypeFilter($type);

        $fundTypes = ['Department', 'simhastha_fund', 'ppp', 'Amrut', 'CSR_Fund', 'Mandir_Fund', 'ncap', 'sdrf', 'No_agency_mapped'];
        $nocTypes  = ['nocDistinct', 'nocTotal', 'nocCompleted', 'nocPending', 'nocNotRequired'];
        $planTypes = ['planCreated', 'planPendingWoIssued', 'planPendingWoNotIssued'];

        if (in_array($type, $fundTypes)) {
            $sql = "SELECT a.agency_name, a.agency_id, COUNT(DISTINCT p.project_id) as project_count, SUM(p.proposed_tentative_cost) as cost
        FROM tbl_project p
        LEFT JOIN tbl_project_donar_agency_mapping d ON d.project_id = p.project_id AND d.agency_id > 0
        LEFT JOIN tbl_agency c ON c.agency_id = d.agency_id
        LEFT JOIN tbl_agency a ON a.agency_id = p.project_department_id
        $userCondi $condi $typeFilter
        GROUP BY a.agency_id
        ORDER BY project_count DESC";
        } elseif (in_array($type, $nocTypes)) {
            $sql = "SELECT a.agency_name, a.agency_id, COUNT(DISTINCT p.project_id) as project_count, SUM(p.proposed_tentative_cost) as cost
        FROM tbl_project p
        LEFT JOIN tbl_project_noc pn ON pn.project_id = p.project_id
        LEFT JOIN tbl_agency a ON a.agency_id = p.project_department_id
        $userCondi $condi $typeFilter
        GROUP BY a.agency_id
        ORDER BY project_count DESC";
        } elseif (in_array($type, $planTypes)) {
            $sql = "SELECT a.agency_name, a.agency_id, COUNT(DISTINCT p.project_id) as project_count, SUM(p.proposed_tentative_cost) as cost
        FROM tbl_project p
        LEFT JOIN tbl_project_task t ON t.project_id = p.project_id AND t.task_delete_status = 'no'
        LEFT JOIN tbl_agency a ON a.agency_id = p.project_department_id
        $userCondi $condi $typeFilter
        GROUP BY a.agency_id
        ORDER BY project_count DESC";
        } elseif (is_numeric($type)) {
            // CATEGORY - filter by project_category_id, group by department
            $sql = "SELECT a.agency_name, a.agency_id, COUNT(DISTINCT p.project_id) as project_count, SUM(p.proposed_tentative_cost) as cost
        FROM tbl_project p
        LEFT JOIN tbl_agency a ON a.agency_id = p.project_department_id
        $userCondi $condi AND p.project_category_id = " . (int)$type . "
        GROUP BY a.agency_id
        ORDER BY project_count DESC";
        } else {
            $sql = "SELECT a.agency_name, a.agency_id, COUNT(DISTINCT p.project_id) as project_count, SUM(p.proposed_tentative_cost) as cost
        FROM tbl_project p
        LEFT JOIN tbl_agency a ON a.agency_id = p.project_department_id
        $userCondi $condi $typeFilter
        GROUP BY a.agency_id
        ORDER BY project_count DESC";
        }

        $data['department'] = $this->CommonMdl->rawQueryObj($sql);

        $html = $this->load->view('primary_dashboard/popup/departmentListPopup', $data, TRUE);
        echo $html;
    }

    public function AgencyList()
    {
        $data['title']      = 'Agency List';
        $card_title         = $this->input->post('card_title');
        $data['card_title'] = $card_title;
        $data['view_mode']  = 'agency';
        $type               = $this->input->post('type');
        $userCondi          = $this->getBaseProjectSQL();
        $condi              = $this->_getFilters();
        $typeFilter         = $this->_getProjectTypeFilter($type);

        $fundTypes = ['Department', 'simhastha_fund', 'ppp', 'Amrut', 'CSR_Fund', 'Mandir_Fund', 'ncap', 'sdrf', 'No_agency_mapped'];
        $nocTypes  = ['nocDistinct', 'nocTotal', 'nocCompleted', 'nocPending', 'nocNotRequired'];
        $planTypes = ['planCreated', 'planPendingWoIssued', 'planPendingWoNotIssued'];

        if (in_array($type, $fundTypes)) {
            $sql = "SELECT a.agency_name, a.agency_id, COUNT(DISTINCT p.project_id) as project_count, SUM(p.proposed_tentative_cost) as cost
        FROM tbl_project p
        LEFT JOIN tbl_project_donar_agency_mapping d ON d.project_id = p.project_id AND d.agency_id > 0
        LEFT JOIN tbl_agency c ON c.agency_id = d.agency_id
        LEFT JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
        $userCondi $condi $typeFilter
        GROUP BY a.agency_id
        ORDER BY project_count DESC";
        } elseif (in_array($type, $nocTypes)) {
            $sql = "SELECT a.agency_name, a.agency_id, COUNT(DISTINCT p.project_id) as project_count, SUM(p.proposed_tentative_cost) as cost
        FROM tbl_project p
        LEFT JOIN tbl_project_noc pn ON pn.project_id = p.project_id
        LEFT JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
        $userCondi $condi $typeFilter
        GROUP BY a.agency_id
        ORDER BY project_count DESC";
        } elseif (in_array($type, $planTypes)) {
            $sql = "SELECT a.agency_name, a.agency_id, COUNT(DISTINCT p.project_id) as project_count, SUM(p.proposed_tentative_cost) as cost
        FROM tbl_project p
        LEFT JOIN tbl_project_task t ON t.project_id = p.project_id AND t.task_delete_status = 'no'
        LEFT JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
        $userCondi $condi $typeFilter
        GROUP BY a.agency_id
        ORDER BY project_count DESC";
        } elseif (is_numeric($type)) {
            // CATEGORY - filter by project_category_id, group by agency
            $sql = "SELECT a.agency_name, a.agency_id, COUNT(DISTINCT p.project_id) as project_count, SUM(p.proposed_tentative_cost) as cost
        FROM tbl_project p
        LEFT JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
        $userCondi $condi AND p.project_category_id = " . (int)$type . "
        GROUP BY a.agency_id
        ORDER BY project_count DESC";
        } else {
            $sql = "SELECT a.agency_name, a.agency_id, COUNT(DISTINCT p.project_id) as project_count, SUM(p.proposed_tentative_cost) as cost
        FROM tbl_project p
        LEFT JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
        $userCondi $condi $typeFilter
        GROUP BY a.agency_id
        ORDER BY project_count DESC";
        }

        $data['department'] = $this->CommonMdl->rawQueryObj($sql);

        $html = $this->load->view('primary_dashboard/popup/departmentListPopup', $data, TRUE);
        echo $html;
    }

    private function _getProjectTypeFilter($type)
    {
        if (strpos($type, 'area_type_') === 0) {
            $areaType = str_replace('area_type_', '', $type);
            $allowedAreaTypes = ['SEZ', 'DTA', 'Both'];

            return in_array($areaType, $allowedAreaTypes, true)
                ? " AND p.project_area_type = " . $this->db->escape($areaType)
                : " AND 1 = 0";
        }

        if (strpos($type, 'basic_type_') === 0) {
            $basicTypeId = (int) str_replace('basic_type_', '', $type);
            return $basicTypeId > 0
                ? " AND p.project_basic_type = $basicTypeId"
                : " AND 1 = 0";
        }

        if (strpos($type, 'agency_') === 0) {
            $agencyId = (int) str_replace('agency_', '', $type);
            return " AND p.project_id IN (SELECT project_id FROM tbl_project_donar_agency_mapping WHERE agency_id = $agencyId AND status = 1)";
        }
        $filters = [
            'project'                   => "",
            'critical_projects'         => " AND p.is_critical_project = 1",
            'cm__announcement_projects' => " AND p.cm_ghoshna = 1",
            'weeklyMonitoring'             => " AND p.monitoring_time = 1",
            'MonthltMonitoring'             => " AND p.monitoring_time = 3",
            'halfMonthMonitoring'             => " AND p.monitoring_time = 2",
            'infrastructureTemporaryProject'             => " AND p.infrastructure_type = 1",
            'infrastructurePermanentProject'             => " AND p.infrastructure_type = 2",

            // SIMHASTH vs NON-SIMHASTH projects
            'simhasthProject'    => " AND p.project_id IN (SELECT project_id FROM tbl_project_donar_agency_mapping WHERE agency_id = 223 AND status = 1)",
            'nonSimhasthProject' => " AND p.project_id NOT IN (SELECT project_id FROM tbl_project_donar_agency_mapping WHERE agency_id = 223 AND status = 1)",

            // FUND DISTRIBUTION - use subqueries since c. alias not always available
            'Department'       => " AND p.project_id IN (SELECT dam.project_id FROM tbl_project_donar_agency_mapping dam JOIN tbl_agency c ON c.agency_id = dam.agency_id WHERE dam.agency_id > 0 AND c.agency_role_id = 4)",
            'simhastha_fund'   => " AND p.project_id IN (SELECT project_id FROM tbl_project_donar_agency_mapping WHERE agency_id = 223 and status=1)",
            'ppp'              => " AND p.project_id IN (SELECT project_id FROM tbl_project_donar_agency_mapping WHERE agency_id = 224)",
            'Amrut'            => " AND p.project_id IN (SELECT project_id FROM tbl_project_donar_agency_mapping WHERE agency_id = 228)",
            'CSR_Fund'         => " AND p.project_id IN (SELECT project_id FROM tbl_project_donar_agency_mapping WHERE agency_id = 230)",
            'Mandir_Fund'      => " AND p.project_id IN (SELECT project_id FROM tbl_project_donar_agency_mapping WHERE agency_id = 231)",
            'ncap'             => " AND p.project_id IN (SELECT project_id FROM tbl_project_donar_agency_mapping WHERE agency_id = 331)",
            'sdrf'             => " AND p.project_id IN (SELECT project_id FROM tbl_project_donar_agency_mapping WHERE agency_id = 336)",
            'No_agency_mapped' => " AND p.project_id NOT IN (SELECT project_id FROM tbl_project_donar_agency_mapping WHERE agency_id > 0)",


            // DIVISIONAL COMMITTEE
            'dcCompleted'               => " AND p.division_committee_approval = 1",
            'dcPending'                 => " AND p.division_committee_approval = 2",
            'dcNotRequired'             => " AND p.division_committee_approval = 3",
            'dcNotUpdated'              => " AND (p.division_committee_approval IS NULL OR p.division_committee_approval = 0)",

            // CS COMMITTEE
            'csCompleted'               => " AND p.committee_approval = 1",
            'divisionalCompleted'       => " AND p.division_committee_approval = 1 AND p.committee_approval = 1",
            'csPending'                 => " AND p.committee_approval = 2",
            'DivisionalPending'         => " AND p.division_committee_approval = 2 AND p.committee_approval = 1",
            'DivisionalNotRequired'     => " AND p.division_committee_approval = 3 AND p.committee_approval = 1",
            'csNotRequired'             => " AND p.committee_approval = 3",
            'csNotUpdated'              => " AND p.committee_approval IS NULL",

            // MANTRI APPROVAL
            'mantriCompleted'           => " AND p.mantri_approval = 1",
            'mantriPending'             => " AND p.mantri_approval = 2",
            'mantricsPending'           => " AND p.committee_approval = 1",
            'mantriDivisionalPending'   => " AND p.mantri_approval = 2 AND p.division_committee_approval = 1",
            'mantriNotRequired'         => " AND p.mantri_approval = 3",
            'mantriNotUpdated'          => " AND p.mantri_approval IS NULL",

            // SFC/EFC/PSC
            'sfcCompleted'              => " AND p.sfc_efc_psc_approvals = 1",
            'sfcPending'                => " AND p.sfc_efc_psc_approvals = 2",
            'sfcNotRequired'            => " AND p.sfc_efc_psc_approvals = 3",
            'sfcNotUpdated'             => " AND p.sfc_efc_psc_approvals = 0",

            // DPR
            'dprCompleted'              => " AND p.dpr_status = 2",
            'dprPending'                => " AND p.dpr_status = 1",
            'dprTenderWithoutDpr'       => " AND p.dpr_status = 3",
            'dprNotRequired'            => " AND p.dpr_status = 4",
            'dprNotUpdated'             => " AND p.dpr_status IS NULL",

            // TECHNICAL SANCTION
            'TechnicalCompleted'        => " AND p.technical_sanction = 1",
            'TechnicalPending'          => " AND p.dpr_status = 2 AND p.technical_sanction = 2",
            'TechnicalDPRPending'       => " AND p.dpr_status = 1 AND p.technical_sanction = 2",
            'TechnicalNotRequired'      => " AND p.technical_sanction = 3",
            'TechnicalNotUpdated'       => " AND p.technical_sanction IS NULL",

            // ADMINISTRATIVE APPROVAL
            'asCompleted'               => " AND p.administrative_sanction = 1",
            'asPending'                 => " AND p.administrative_sanction = 2",
            'asNotRequired'             => " AND p.administrative_sanction = 3",
            'asNotUpdated'              => " AND p.administrative_sanction IS NULL",

            // TECHNICAL EVALUATION
            'teCompleted'               => " AND p.technical_evaluation = 1 AND p.tender_published = 1",
            'tePending'                 => " AND p.technical_evaluation = 0 AND p.tender_published = 1",
            'teNotUpdated'              => " AND p.technical_evaluation IS NULL AND p.tender_published = 1",

            // FINANCIAL EVALUATION
            'feCompleted'               => " AND p.financial_evaluation = 1 AND p.tender_published = 1",
            'fePendingTeCompleted'      => " AND p.financial_evaluation = 0 AND p.technical_evaluation = 1 AND p.tender_published = 1",
            'fePendingTePending'        => " AND p.financial_evaluation = 0 AND p.technical_evaluation = 0 AND p.tender_published = 1",
            'feNotUpdated'              => " AND p.financial_evaluation IS NULL AND p.tender_published = 1",

            // FINANCIAL SANCTION
            'fsCompleted'               => " AND p.financial_sanction = 1 AND p.tender_published = 1",
            'fsPendingFeCompleted'      => " AND p.financial_sanction = 0 AND p.financial_evaluation = 1 AND p.tender_published = 1",
            'fsPendingTePending'        => " AND p.financial_sanction = 0 AND p.technical_evaluation = 0 AND p.tender_published = 1",
            'fsPendingFePending'        => " AND p.financial_sanction = 0 AND p.financial_evaluation = 0 AND p.tender_published = 1",
            'fsNotUpdated'              => " AND p.financial_sanction IS NULL AND p.tender_published = 1",

            // CONTRACTOR ONBOARDING - VENDOR ONBOARD
            'venderOnboardYes'          => " AND p.vender_onboard = 1",
            'venderOnboardNo'           => " AND p.vender_onboard = 0",
            'venderOnboardNotUpdated'   => " AND p.vender_onboard IS NULL",

            // LOI ISSUED
            'loiIssuedYes'              => " AND p.loi_issued = 1",
            'loiPendingFsCompleted'     => " AND p.loi_issued = 0 AND p.financial_sanction = 1",
            'loiPendingFsPending'       => " AND p.loi_issued = 0 AND (p.financial_sanction = 0 or p.financial_sanction is null)",
            'loiIssuedNotUpdated'       => " AND p.loi_issued IS NULL",

            // AGREEMENT SIGNED
            'agreementSignedYes'           => " AND p.agreement_signed = 1",
            'agreementPendingLOICompleted' => " AND p.agreement_signed = 0 AND p.loi_issued = 1",
            'agreementPendingLOIPending'   => " AND p.agreement_signed = 0 AND p.loi_issued = 0",
            'agreementSignedNotUpdated'    => " AND p.agreement_signed IS NULL",

            // WORK ORDER ISSUED
            'workOrderIssuedYes'               => " AND p.work_order_issued = 1",
            'workOrderPending'               => " AND p.work_order_issued = 0",
            'workOrderPendingAgreementeIssued' => " AND p.work_order_issued = 0 AND p.agreement_signed = 1",
            'workOrderPendingLOAIssued'        => " AND p.work_order_issued = 0 AND p.loi_issued = 1",
            'workOrderIssuedNotUpdated'        => " AND p.work_order_issued IS NULL",



            // Implemet Started
            'IMPLEMENTSTARTEDYes'               => " AND p.implementation_start = 1",
            'IMPLEMENTSTARTEDNO'               => " AND p.implementation_start = 0",
            'IMPLEMENTSTARTEDNotRequried'               => " AND p.implementation_start = 3",
            'IMPLEMENTSTARTEDNotUpdated'               => " AND p.implementation_start IS NULL",






            // PROJECT LIFECYCLE FUNNEL
            'underDpr'       => " AND (p.dpr_status IS NOT NULL and p.dpr_status = 1)",
            'underTendering' => " AND p.tender_published = 1 AND p.project_id IN (
                    SELECT t1.project_id
                    FROM (
                        SELECT project_id, MAX(id) as latest_id
                        FROM tbl_project_add_new_call
                        GROUP BY project_id
                    ) t1
                    JOIN tbl_project_add_new_call anc ON anc.id = t1.latest_id
                    WHERE anc.tender_successful = 2 OR anc.tender_successful = 0
                )",
            'woIssued'       => " AND p.work_order_issued = 1",
            'pendingToStart' => " AND p.work_order_issued = 1 AND (p.physical_progress IS NULL OR p.physical_progress = 0)",
            'implementation' => " AND p.implementation_start = 1 AND p.physical_progress > 0 AND p.physical_progress < 100",
            'completed'      => " AND p.physical_progress = 100",

            // TENDERING FUNNEL
            'projectsTendered'             => " AND p.tender_published = 1",
            'technicalEvaluationCompleted' => " AND p.tender_published = 1 AND p.technical_evaluation = 1",
            'financialEvaluationCompleted' => " AND p.tender_published = 1 AND p.financial_evaluation = 1",
            'financialSanctionCompleted'   => " AND p.tender_published = 1 AND p.financial_sanction = 1",
            'tenderSuccessful'             => " AND p.tender_successful = 1",
            'loaIssued'                    => " AND p.loi_issued = 1",
            'agreementSigned'              => " AND p.agreement_signed = 1",

            // TENDER CALL
            'tender_status_total_tenders'         => " AND p.tender_published = 1",
            'tender_status_tender_pending'        => " AND (p.tender_published = 0 OR p.tender_published IS NULL)",
            'tender_status_tender_ongoing' => " AND p.tender_published = 1
                AND (
                    SELECT COUNT(id)
                    FROM tbl_project_add_new_call
                    WHERE project_id = p.project_id AND status = 0
                ) > 0
                AND (
                    (
                        SELECT tender_successful
                        FROM tbl_project_add_new_call
                        WHERE project_id = p.project_id AND status = 0
                        ORDER BY id DESC LIMIT 1
                    ) IN (2, 3)
                    OR (
                        SELECT tender_successful
                        FROM tbl_project_add_new_call
                        WHERE project_id = p.project_id AND status = 0
                        ORDER BY id DESC LIMIT 1
                    ) IS NULL
                )",
            'total_tender_successful_in_progress' => " AND p.tender_successful = 3",
            'tender_status_tender_firstCall'      => " AND p.tender_published = 1 AND p.tender_successful = 2 AND p.project_id IN (SELECT project_id FROM tbl_project_add_new_call WHERE status = 0 GROUP BY project_id HAVING COUNT(id) = 1)",
            'tender_status_tender_secondCall'     => " AND p.tender_published = 1 AND p.tender_successful = 2 AND p.project_id IN (SELECT project_id FROM tbl_project_add_new_call WHERE status = 0 GROUP BY project_id HAVING COUNT(id) = 2)",
            'tender_status_tender_ThirdCall'      => " AND p.tender_published = 1 AND p.tender_successful = 2 AND p.project_id IN (SELECT project_id FROM tbl_project_add_new_call WHERE status = 0 GROUP BY project_id HAVING COUNT(id) = 3)",
            'tender_status_tender_failed'         => " AND p.tender_successful = 0 AND p.project_id IN (SELECT project_id FROM tbl_project_add_new_call WHERE status = 0 GROUP BY project_id HAVING COUNT(id) > 0)",
            'tender_status_tender_successful'     => " AND p.tender_published = 1 AND p.tender_successful = 1",

            // PROJECT PLAN
            'planCreated' => " AND EXISTS (SELECT 1 FROM tbl_project_task pt WHERE pt.project_id = p.project_id AND pt.task_delete_status = 'no')",
            'planPending' => " AND NOT EXISTS (SELECT 1 FROM tbl_project_task pt WHERE pt.project_id = p.project_id AND pt.task_delete_status = 'no')",
            'planPendingWoIssued'    => " AND p.project_id NOT IN (SELECT DISTINCT project_id FROM tbl_project_task WHERE task_delete_status = 'no') AND p.tender_successful = 1 AND p.work_order_issued = 1",
            'planPendingWoNotIssued' => " AND p.project_id NOT IN (SELECT DISTINCT project_id FROM tbl_project_task WHERE task_delete_status = 'no') AND p.tender_successful = 1 AND p.work_order_issued = 0",

            // IMPLEMENTATION
            'implementationStart'            => " AND p.implementation_start = 1",
            'implementationPendingWoIssued'  => " AND p.implementation_start = 0 ",
            'implementationPendingWoPending' => " AND p.implementation_start is null",

            // NOC
            'nocDistinct'    => " AND p.project_id IN (SELECT DISTINCT project_id FROM tbl_project_noc)",
            'nocTotal'       => " AND p.project_id IN (SELECT project_id FROM tbl_project_noc)",
            'nocCompleted'   => " AND p.project_id IN (SELECT project_id FROM tbl_project_noc WHERE noc_status = 1)",
            'nocPending'     => " AND p.project_id IN (SELECT project_id FROM tbl_project_noc WHERE noc_status = 0)",
            'nocNotRequired' => " AND p.is_noc_dependency_requried = 0 ",
            'sqlRequired' => " AND p.is_noc_dependency_requried = 1 ",
            'nocNotUpdated'  => " AND p.is_noc_dependency_requried is null AND p.project_id NOT IN (SELECT DISTINCT project_id FROM tbl_project_noc)",

            // LAND ACQUISITION
            'laRequired'                => " AND p.land_acquisition_req = 1",
            'laNotRequired'             => " AND p.land_acquisition_req = 0",
            'laNotUpdated'             => " AND p.land_acquisition_req is null",
            'laStatusStarted'           => " AND p.land_acquisition_req = 1 AND p.land_acquisition_status = 1",
            'laStatusToBeStarted'       => " AND p.land_acquisition_req = 1 AND p.land_acquisition_status = 2",
            'laStatusPendingForApproval' => " AND p.land_acquisition_req = 1 AND p.land_acquisition_status = 3",
            'laLandTypePublic'          => " AND p.land_acquisition_req = 1 AND p.land_type = 1",
            'laLandTypePrivate'         => " AND p.land_acquisition_req = 1 AND p.land_type = 2",
            'laLandTypeBoth'            => " AND p.land_acquisition_req = 1 AND p.land_type = 3",
            'laAcquisitionAmount'       => " AND p.land_acquisition_req = 1 AND p.land_acquisition_amount > 0",
            'laCompensationAmount'      => " AND p.land_acquisition_req = 1 AND p.land_compensation_amount > 0",
            'laAreaTotal'               => " AND p.land_acquisition_req = 1",

            // SIMHASTH FUND DEMAND
            'simhasthDemand'    => " AND p.project_id IN (SELECT DISTINCT pwfdp.project_id FROM tbl_project_wise_fund_demand_process pwfdp JOIN tbl_fund_demand fd ON fd.id = pwfdp.fund_demand_id WHERE fd.project_amount_type = 1 AND pwfdp.project_demand_amount != 0 AND pwfdp.is_deleted = 0)",
            'simhasthProcessed' => " AND p.project_id IN (SELECT DISTINCT pwfdp.project_id FROM tbl_project_wise_fund_demand_process pwfdp JOIN tbl_fund_demand fd ON fd.id = pwfdp.fund_demand_id WHERE fd.project_amount_type = 1 AND pwfdp.project_process_amount != 0 AND pwfdp.is_deleted = 0)",
            'simhasthPending'   => " AND p.project_id IN (SELECT DISTINCT pwfdp.project_id FROM tbl_project_wise_fund_demand_process pwfdp JOIN tbl_fund_demand fd ON fd.id = pwfdp.fund_demand_id WHERE fd.project_amount_type = 1 AND pwfdp.is_deleted = 0 AND pwfdp.project_demand_amount > pwfdp.project_process_amount)",

            // LA FUND DEMAND
            'LADemand'    => " AND p.project_id IN (SELECT DISTINCT pwfdp.project_id FROM tbl_project_wise_fund_demand_process pwfdp JOIN tbl_fund_demand fd ON fd.id = pwfdp.fund_demand_id WHERE fd.project_amount_type = 2 AND pwfdp.project_demand_amount != 0 AND pwfdp.is_deleted = 0)",
            'LAProcessed' => " AND p.project_id IN (SELECT DISTINCT pwfdp.project_id FROM tbl_project_wise_fund_demand_process pwfdp JOIN tbl_fund_demand fd ON fd.id = pwfdp.fund_demand_id WHERE fd.project_amount_type = 2 AND pwfdp.project_process_amount != 0 AND pwfdp.is_deleted = 0)",
            'LAPending'   => " AND p.project_id IN (SELECT DISTINCT pwfdp.project_id FROM tbl_project_wise_fund_demand_process pwfdp JOIN tbl_fund_demand fd ON fd.id = pwfdp.fund_demand_id WHERE fd.project_amount_type = 2 AND pwfdp.is_deleted = 0 AND pwfdp.project_demand_amount > pwfdp.project_process_amount)",

            // UC SUBMISSION
            // UC SUBMISSION
            'ucCreatedCount'        => " AND p.project_id IN (SELECT DISTINCT project_id FROM tbl_project_agency_uc)",
            'ucNotCreatedCount'     => " AND p.project_id NOT IN (SELECT DISTINCT project_id FROM tbl_project_agency_uc)",
            'distinctUCCount'                => " AND p.project_id IN (SELECT DISTINCT project_id FROM tbl_project_agency_uc)",
            'TotalUCSubmittedCount'          => " AND p.project_id IN (SELECT project_id FROM tbl_project_agency_uc)",
            'ProjectWhereNoUCSubmittedCount' => " AND p.project_id NOT IN (SELECT DISTINCT project_id FROM tbl_project_agency_uc)",
            'UCPendingCount'                 => " AND p.project_id IN (SELECT project_id FROM tbl_project_agency_uc GROUP BY project_id HAVING SUM(uc_amount) < (SELECT IFNULL(SUM(CASE WHEN fund_request_type = 2 THEN fund_amount ELSE 0 END), 0) FROM tbl_project_agency_fund_relase WHERE project_id = tbl_project_agency_uc.project_id))",

            // DESIGN DRAWING
            'totalDesignDrawing'    => " AND p.project_id IN (SELECT project_id FROM tbl_project_design_drawing)",
            'pendingDesignDrawing'  => " AND p.project_id IN (SELECT project_id FROM tbl_project_design_drawing WHERE design_drawing_status = 2)",
            'approvedDesignDrawing' => " AND p.project_id IN (SELECT project_id FROM tbl_project_design_drawing WHERE design_drawing_status = 3)",
            'rejectedDesignDrawing' => " AND p.project_id IN (SELECT project_id FROM tbl_project_design_drawing WHERE design_drawing_status = 4)",
            'distinctDesignDrawing' => " AND p.project_id IN (SELECT DISTINCT project_id FROM tbl_project_design_drawing)",
            'noDesignDrawing'       => " AND p.project_id NOT IN (SELECT DISTINCT project_id FROM tbl_project_design_drawing)",

            // INSPECTION
            'inspectionCover'    => " AND p.project_id IN (SELECT project_id FROM tbl_inspection_summary WHERE summary_inspection_status = 1)",
            'inspectionYetCover' => " AND p.project_id NOT IN (SELECT project_id FROM tbl_inspection_summary) AND p.physical_progress > 0",
            'noPhysicalProgress' => " AND p.physical_progress = 0",
            'ATRSubmitted'       => " AND p.project_id IN (SELECT project_id FROM tbl_inspection_summary WHERE summary_action_taken_status = 1)",
            'scnIssued'          => " AND p.project_id IN (SELECT project_id FROM tbl_scn)",
            'scnClosed'          => " AND p.project_id IN (SELECT project_id FROM tbl_scn WHERE scn_response_status = 1)",

            // KML

            'kmlProjectsCreated' => " AND p.project_id IN (SELECT DISTINCT project_id FROM tbl_project_location_mapping WHERE location_file_type = 'KML')",
            'kmlNotUpdated'      => " AND p.project_id NOT IN (SELECT DISTINCT project_id FROM tbl_project_location_mapping WHERE location_file_type = 'KML')",
            'kmlTotalCreated'    => " AND p.project_id IN (SELECT project_id FROM tbl_project_location_mapping WHERE location_file_type = 'KML')",
            'kmlTotalPending'    => " AND p.project_id NOT IN (SELECT DISTINCT project_id FROM tbl_project_location_mapping WHERE location_file_type = 'KML')",

            // PHYSICAL PROGRESS
            'no_progress'       => " AND p.work_order_issued = 1 AND (p.physical_progress IS NULL OR p.physical_progress = 0)",
            'progress_1_10'     => " AND p.work_order_issued = 1 AND p.physical_progress >= 1  AND p.physical_progress <= 10",
            'progress_11_25'    => " AND p.work_order_issued = 1 AND p.physical_progress >= 11 AND p.physical_progress <= 25",
            'progress_26_50'    => " AND p.work_order_issued = 1 AND p.physical_progress >= 26 AND p.physical_progress <= 50",
            'progress_51_75'    => " AND p.work_order_issued = 1 AND p.physical_progress >= 51 AND p.physical_progress <= 75",
            'progress_above_75' => " AND p.work_order_issued = 1 AND p.physical_progress > 75  AND p.physical_progress < 100",
            'progress_100'      => " AND p.work_order_issued = 1 AND p.physical_progress = 100",

            // DELAYED PROGRESS
            'no_difference' => " AND p.work_order_issued = 1 AND (
                                (p.requiredPhysicalPercentage - p.physical_progress) IS NULL
                                OR (p.requiredPhysicalPercentage - p.physical_progress) = 0
                                OR (p.physical_progress - p.requiredPhysicalPercentage) > 0
                            )",
            'diff_1_10'   => " AND p.work_order_issued = 1 AND (p.requiredPhysicalPercentage - p.physical_progress) > 0   AND (p.requiredPhysicalPercentage - p.physical_progress) <= 10",
            'diff_11_25'  => " AND p.work_order_issued = 1 AND (p.requiredPhysicalPercentage - p.physical_progress) > 10  AND (p.requiredPhysicalPercentage - p.physical_progress) <= 25",
            'diff_26_50'  => " AND p.work_order_issued = 1 AND (p.requiredPhysicalPercentage - p.physical_progress) > 25  AND (p.requiredPhysicalPercentage - p.physical_progress) <= 50",
            'diff_51_75'  => " AND p.work_order_issued = 1 AND (p.requiredPhysicalPercentage - p.physical_progress) > 50  AND (p.requiredPhysicalPercentage - p.physical_progress) <= 75",
            'diff_76_100' => " AND p.work_order_issued = 1 AND (p.requiredPhysicalPercentage - p.physical_progress) > 75  AND (p.requiredPhysicalPercentage - p.physical_progress) <= 100",
            'delayedProjects' => " AND p.work_order_issued = 1 AND (p.requiredPhysicalPercentage - p.physical_progress) > 0",

            // PROJECT CATEGORY - static fallback only; dynamic filtering handled via view_mode='category' in newdetail()
            'projectCategory' => " AND p.project_category_id IS NOT NULL",

            '' => "",
        ];

        // DYNAMIC PROJECT CATEGORY - if type is numeric, treat as category ID
        if (is_numeric($type) && !isset($filters[$type])) {
            return " AND p.project_category_id = " . (int)$type;
        }
      

        return $filters[$type] ?? '';
    }

    public function physicalDataPopUP()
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
        // if ($national_priority != '' && $national_priority != '--Select--') {
        //     $whereCondi .= " AND tbl_project.national_priority=$national_priority";
        // }
        if ($infrastructure_type != '' && $infrastructure_type != '--Select--') {
            $whereCondi .= " AND tbl_project.infrastructure_type=$infrastructure_type";
        }
        if ($monitoring_time != '' && $monitoring_time != '--Select--') {
            $whereCondi .= " AND tbl_project.monitoring_time=$monitoring_time";
        }
        if ($project_priority != '' && $project_priority != '--Select--') {
            $whereCondi .= " AND tbl_project.project_priority=$project_priority";
        }

        if ($budget_type != '') {
            $whereCondi .= " AND FIND_IN_SET(" . $budget_type . ", tbl_project.budget_type) ";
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
        if ($mantri_approval != '' && $mantri_approval != '--Select--') {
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
        if ($whichpopup == 'started_11_25' || $whichpopup == 'not_started' || $whichpopup == 'started_1_10' || $whichpopup == 'started_26_50' || $whichpopup == 'started_51_75' || $whichpopup == 'started_76_99' || $whichpopup == 'completed' || $whichpopup == 'no_difference' || $whichpopup == 'diff_1_10' || $whichpopup == 'diff_11_25' || $whichpopup == 'diff_26_50' || $whichpopup == 'diff_51_75' || $whichpopup == 'diff_76_100' || $whichpopup == 'diff_0_100') {

            if (!empty($data['deptProArr'])) {
                foreach ($data['deptProArr'] as $proVal) {
                    $proTitleArr[$proVal->project_id] = $proVal->project_title;
                    $physicalProgressArr = $this->projectPhysicalProgress($proVal->project_id);

                    $getKMLOfProject = $this->CommonMdl->getResult('tbl_project_location_mapping', '*', array('project_id' => $proVal->project_id));

                    $proVal->kmlProjectCount =  (!empty($getKMLOfProject) && count($getKMLOfProject) > 0) ? count($getKMLOfProject) : 'No';

                    if (!empty($physicalProgressArr)) {
                        $progressArr[$physicalProgressArr[0]['p_id']]['physical_progress'] = number_format($physicalProgressArr[0]['actualProgress'], 2);
                        $progressArr[$physicalProgressArr[0]['p_id']]['financial_progress'] = number_format($physicalProgressArr[0]['requiredPercentage'], 2);
                        $progressArr[$physicalProgressArr[0]['p_id']]['actual_end_date'] = !empty($physicalProgressArr[0]['end']) ? date('Y-m-d', $physicalProgressArr[0]['end'] / 1000)  : '';
                        $progressArr[$physicalProgressArr[0]['p_id']]['Planned_end_date'] =  !empty($physicalProgressArr[0]['expectedEndDateValue'])
                            ? date('Y-m-d', strtotime($physicalProgressArr[0]['expectedEndDateValue'])) :  $progressArr[$physicalProgressArr[0]['p_id']]['actual_end_date'];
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
                $data['progressArr'] = $progressArr;
                $data['tenderCallArr'] = $tenderCallArr;
            }
            $htmlReporting = $this->load->view('dashboard/popupModal/monitorTableListingForDashboardPopUps', $data, TRUE);
        } else {

            $htmlReporting = $this->load->view('dashboard/popupModal/physical_progress_tbl', $data, TRUE);
        }
        echo $htmlReporting;
    }


    public function hello()
    {
        // ======================================================
        // STEP 1: Get the single target project_id first
        // This is a tiny, fast query — no heavy joins at all
        // ======================================================
        $projectIdSql = "
        SELECT p.project_id
        FROM tbl_project p
        INNER JOIN tbl_user_project up
            ON up.project_id = p.project_id
            AND up.allowed_status = 1
        WHERE p.executing_agency_id = 232
          AND p.project_status = 1
          AND p.is_deleted = 0
        ORDER BY p.project_title ASC
        LIMIT 1
        ";

        $projectIdResult = $this->CommonMdl->rawQueryObj($projectIdSql);

        // If no project found, return empty
        if (empty($projectIdResult) || !isset($projectIdResult[0]->project_id)) {
            $this->load->view('primary_dashboard/demobasic', ['deptProArr' => []]);
            return;
        }

        // Cast to int to prevent SQL injection
        $projectId = (int) $projectIdResult[0]->project_id;

        // ======================================================
        // STEP 2: Run the full query with $projectId hardcoded
        // Every subquery now has WHERE project_id = $projectId
        // So each table scan returns ONLY rows for this project
        // This is fast even without any indexes
        // ======================================================
        $sql = "
        SELECT
            p.*,
            p.project_id AS newProjectIDforall,
            d.district_name AS districtNames,

            IFNULL(photoInfo.total_photos, 0)       AS total_photos,
            photoInfo.last_date,

            IFNULL(manpowerInfo.total_manpower, 0)  AS total_manpower,
            IFNULL(manpowerInfo.total_machinery, 0) AS total_machinery,
            manpowerInfo.last_manpower_date,

            IFNULL(kmlInfo.kml_uploads, 0)          AS kml_uploads,

            CASE WHEN IFNULL(taskInfo.total_tasks, 0) > 0
                 THEN 'Yes' ELSE 'No'
            END AS is_projectPlan,

            IFNULL(taskInfo.total_tasks, 0)         AS total_tasks,
            IFNULL(actInfo.total_activities, 0)     AS total_activities,

            r.is_critical_yes_remark,
            r.is_critical_no_remark,
            r.committee_completed_remark,
            r.committee_pending_remark,
            r.committee_not_required_remark,
            r.mantri_completed_remark,
            r.mantri_pending_remark,
            r.mantri_not_required_remark,
            r.sfc_completed_remark,
            r.sfc_pending_remark,
            r.sfc_not_required_remark,
            r.dpr_under_preparation_remark,
            r.dpr_prepared_remark,
            r.dpr_tender_with_dpr_remark,
            r.dpr_not_required_remark,
            r.technical_sanction_completed_remark,
            r.technical_sanction_pending_remark,
            r.technical_sanction_not_required_remark,
            r.administrative_sanction_completed_remark,
            r.administrative_sanction_pending_remark,
            r.administrative_sanction_not_required_remark,
            r.vender_onboard_yes_remark,
            r.vender_onboard_no_remark,
            r.loi_issued_yes_remark,
            r.loi_issued_no_remark,
            r.agreement_signed_yes_remark,
            r.agreement_signed_no_remark,
            r.work_order_issued_yes_remark,
            r.work_order_issued_no_remark,
            r.implementation_start_yes_remark,
            r.implementation_start_no_remark,

            CASE
                WHEN tender.tender_successful = 1 THEN 'Successful'
                WHEN tender.tender_successful = 0 THEN 'Failed'
                WHEN tender.tender_successful = 2 OR tender.tender_successful IS NULL THEN
                    CASE
                        WHEN t1.cntCall = 1 THEN 'First Call'
                        WHEN t1.cntCall = 2 THEN 'Second Call'
                        WHEN t1.cntCall = 3 THEN 'Third Call'
                        WHEN t1.cntCall > 3 THEN CONCAT(t1.cntCall, 'th Call')
                        ELSE 'No Call'
                    END
                ELSE 'Failed'
            END AS latest_tnd_status_label

        FROM tbl_project p

        -- Simple direct joins — 1 row each since project_id is fixed
        LEFT JOIN tbl_districts d
            ON d.id = p.project_districts_id

        LEFT JOIN tbl_project_input_wise_remark r
            ON r.project_id = p.project_id

        LEFT JOIN tbl_project_noc pn
            ON pn.project_id = p.project_id

        LEFT JOIN tbl_project_donar_agency_mapping dam
            ON dam.project_id = p.project_id
            AND dam.agency_id > 0

        LEFT JOIN tbl_agency c
            ON c.agency_id = dam.agency_id

        -- ✅ Each subquery WHERE is scoped to $projectId — no full table scan
        LEFT JOIN (
            SELECT project_id,
                   COUNT(*) AS total_photos,
                   MAX(DATE(created_on)) AS last_date
            FROM tbl_project_photo
            WHERE is_deleted = 0
              AND project_id = $projectId
            GROUP BY project_id
        ) photoInfo ON photoInfo.project_id = p.project_id

        LEFT JOIN (
            SELECT project_id,
                   SUM(no_of_manpower)        AS total_manpower,
                   SUM(no_of_machinery)       AS total_machinery,
                   MAX(manpower_machinery_date) AS last_manpower_date
            FROM tbl_project_manpower_machinery
            WHERE project_id = $projectId
            GROUP BY project_id
        ) manpowerInfo ON manpowerInfo.project_id = p.project_id

        LEFT JOIN (
            SELECT project_id,
                   COUNT(*) AS kml_uploads
            FROM tbl_project_location_mapping
            WHERE project_id = $projectId
            GROUP BY project_id
        ) kmlInfo ON kmlInfo.project_id = p.project_id

        LEFT JOIN (
            SELECT project_id,
                   COUNT(*) AS total_tasks
            FROM tbl_project_task
            WHERE task_delete_status = 'no'
              AND project_id = $projectId
            GROUP BY project_id
        ) taskInfo ON taskInfo.project_id = p.project_id

        LEFT JOIN (
            SELECT project_id,
                   COUNT(*) AS total_activities
            FROM tbl_project_task_activity
            WHERE activity_delete_status = 'no'
              AND project_id = $projectId
            GROUP BY project_id
        ) actInfo ON actInfo.project_id = p.project_id

        LEFT JOIN (
            SELECT project_id,
                   MAX(id)    AS latest_id,
                   COUNT(id)  AS cntCall
            FROM tbl_project_add_new_call
            WHERE status = 0
              AND project_id = $projectId
            GROUP BY project_id
        ) t1 ON t1.project_id = p.project_id

        LEFT JOIN tbl_project_add_new_call tender
            ON tender.id = t1.latest_id

        WHERE p.project_id = $projectId
        LIMIT 1
        ";

        $projectResults = $this->CommonMdl->rawQueryObj($sql);

        $data['deptProArr'] = $projectResults;

        $htmlReporting = $this->load->view('primary_dashboard/demobasic', $data, TRUE);
        echo $htmlReporting;
    }


    public function newdetail111()
    {
        $userId = (int)$this->session->userdata('cv_user_id');
        $whereCondi = " AND p.is_deleted = 0 AND p.project_status = 1";
        $whereCondi .= $this->_getFilters();
        $projecttype = $this->input->post('type');
        $view_mode = $this->input->post('view_mode');
        $depttype = $this->input->post('depttype');
        $typeFilter = $this->_getProjectTypeFilter($depttype);
        $view_type = '';


        if (!empty($view_mode) && $projecttype != 'ViewAllProjectData' && $view_mode == 'department') {
            $view_type .= " AND p.project_department_id = " . (int)$projecttype;
        } elseif (!empty($view_mode) && $projecttype != 'ViewAllProjectData' && $view_mode == 'agency') {
            $view_type .= " AND p.executing_agency_id = " . (int)$projecttype;
        }
        $sql = " Select p.*,
            p.project_id AS newProjectIDforall,
                d.district_name as districtNames,
                photoInfo.total_photos,
               photoInfo.last_date,
               IFNULL(manpowerInfo.total_manpower, 0) AS total_manpower,
               IFNULL(manpowerInfo.total_machinery, 0) AS total_machinery,
               manpowerInfo.last_manpower_date,
                COUNT(DISTINCT kml.id) AS kml_uploads,
                CASE WHEN COUNT(DISTINCT t.project_task_id) > 0 THEN 'Yes' ELSE 'No' END AS is_projectPlan,
                COUNT(DISTINCT t.project_task_id) AS total_tasks,
                COUNT(DISTINCT a.project_task_activity_id) AS total_activities,
                r.is_critical_yes_remark, r.is_critical_no_remark,
                r.committee_completed_remark, r.committee_pending_remark, r.committee_not_required_remark,
                r.mantri_completed_remark, r.mantri_pending_remark, r.mantri_not_required_remark,
                r.sfc_completed_remark, r.sfc_pending_remark, r.sfc_not_required_remark,
                r.dpr_under_preparation_remark, r.dpr_prepared_remark, r.dpr_tender_with_dpr_remark, r.dpr_not_required_remark,
                r.technical_sanction_completed_remark, r.technical_sanction_pending_remark, r.technical_sanction_not_required_remark,
                r.administrative_sanction_completed_remark, r.administrative_sanction_pending_remark, r.administrative_sanction_not_required_remark,
                r.vender_onboard_yes_remark, r.vender_onboard_no_remark,
                r.loi_issued_yes_remark, r.loi_issued_no_remark,
                r.agreement_signed_yes_remark, r.agreement_signed_no_remark,
                r.work_order_issued_yes_remark, r.work_order_issued_no_remark,
                r.implementation_start_yes_remark, r.implementation_start_no_remark,
                CASE
                    WHEN tender.tender_successful = 1 THEN 'Successful'
                    WHEN tender.tender_successful = 0 THEN 'Failed'

                    WHEN tender.tender_successful = 2 OR tender.tender_successful IS NULL THEN
                        CASE
                            WHEN t1.cntCall = 1 THEN 'First Call'
                            WHEN t1.cntCall = 2 THEN 'Second Call'
                            WHEN t1.cntCall = 3 THEN 'Third Call'
                            WHEN t1.cntCall > 3 THEN CONCAT(t1.cntCall, 'th Call')
                            ELSE 'No Call'
                        END

                    ELSE 'Failed'
                END AS latest_tnd_status_label
                From tbl_project p
                LEFT JOIN (
                    SELECT
                        project_id,
                        COUNT(*) AS total_photos,
                        MAX(DATE(created_on)) AS last_date
                    FROM tbl_project_photo
                    WHERE is_deleted = 0
                    GROUP BY project_id
                ) photoInfo ON photoInfo.project_id = p.project_id
                LEFT JOIN (
                    SELECT
                        project_id,
                        SUM(no_of_manpower) AS total_manpower,
                        SUM(no_of_machinery) AS total_machinery,
                        MAX(manpower_machinery_date) AS last_manpower_date
                    FROM tbl_project_manpower_machinery
                    GROUP BY project_id
                ) manpowerInfo ON manpowerInfo.project_id = p.project_id
            LEFT JOIN tbl_project_task t ON t.project_id = p.project_id AND t.task_delete_status = 'no'
            LEFT JOIN tbl_project_task_activity a ON a.project_id = p.project_id AND a.activity_delete_status = 'no'
            LEFT JOIN tbl_project_location_mapping kml ON kml.project_id = p.project_id
            LEFT JOIN tbl_project_input_wise_remark r ON r.project_id = p.project_id
            LEFT JOIN tbl_districts d ON d.id = p.project_districts_id
            LEFT JOIN tbl_project_donar_agency_mapping dam ON dam.project_id = p.project_id AND dam.agency_id > 0
            LEFT JOIN tbl_agency c ON c.agency_id = dam.agency_id
            Left Join tbl_project_add_new_call anc ON anc.project_id = p.project_id
             LEFT JOIN (
                SELECT project_id, MAX(id) AS latest_id, COUNT(id) AS cntCall
                FROM tbl_project_add_new_call
                WHERE status = 0
                GROUP BY project_id
            ) t1 ON p.project_id = t1.project_id
            LEFT JOIN tbl_project_add_new_call tender ON tender.id = t1.latest_id
            LEFT join tbl_project_noc pn ON pn.project_id =p.project_id
           LEFT  JOIN tbl_user_project up ON up.project_id = p.project_id
                 WHERE p.project_status = 1
                 AND p.is_deleted = 0
                 AND up.user_id = $userId
                 AND up.allowed_status = 1 $whereCondi $typeFilter $view_type
            GROUP BY p.project_id
            ORDER BY p.project_title ASC";

        // echo $sql;
        $projectResults = $this->CommonMdl->rawQueryObj($sql);
        $data['deptProArr'] = $projectResults;
        //  print_data($data['deptProArr']);

        $htmlReporting = $this->load->view('primary_dashboard/demobasic', $data, TRUE);
        echo $htmlReporting;
    }

    // private function _getProjectTypeFilter($type)
    // {
    //     $filters = [
    //         'project'                   => "",
    //         'critical_projects'          => " AND p.is_critical_project = 1",
    //         'cm__announcement_projects'  => " AND p.cm_ghoshna = 1",
    //         'national_priority_projects' => " AND p.national_priority = 1",
    //         'Department' => " AND c.agency_role_id = 4 AND c.agency_id IS NOT NULL",
    //         'simhastha_fund'             => " AND c.agency_id = 223",
    //         'ppp' => " AND c.agency_id = 224",
    //         'Amrut'                      => " AND c.agency_id = 228",
    //         'CSR_Fund'                   => " AND c.agency_id = 230",
    //         'Mandir_Fund'                => " AND c.agency_id = 231",
    //         'ncap' => " AND c.agency_id = 331",
    //         'No_agency_mapped'           => " AND (c.agency_id IS NULL OR (c.agency_role_id != 4 AND c.agency_id NOT IN (223, 224, 228, 230, 231, 331)))",
    //         'dc_completed'               => " AND p.division_committee_approval = 1",
    //         'dc_pending'                 => " AND p.division_committee_approval = 2",
    //         'dc_not_required'            => " AND p.division_committee_approval = 3",
    //         'dc_not_updated'             => " AND (p.division_committee_approval IS NULL OR p.division_committee_approval = 0)",
    //         'cs_committee_completed_cnt' => " AND p.committee_approval = 1",
    //         'dc_and_cs_committee_completed_cnt' => " AND p.division_committee_approval = 1 AND p.committee_approval = 1",
    //         'cs_committee_pending_cnt'   => " AND p.committee_approval = 2",
    //         'division_committee_approval_pending_cnt' => " AND p.division_committee_approval = 2 AND p.committee_approval = 1",
    //         'dc_not_and_cs_committee_completed_cnt'   => " AND p.division_committee_approval = 3 AND p.committee_approval = 1",
    //         'cs_committee_not_required_cnt' => " AND p.committee_approval = 3",
    //         'cs_committee_not_updated_cnt'  => " AND p.committee_approval IS NULL",
    //         'mantri_completed_cnt'       => " AND p.mantri_approval = 1",
    //         'mantri_pending_cnt'         => " AND p.mantri_approval = 2",
    //         'mantri_not_required_cnt'    => " AND p.mantri_approval = 3",
    //         'mantri_not_updated_cnt'     => " AND p.mantri_approval IS NULL",
    //         'sfc_efc_psc_completed_cnt'  => " AND p.sfc_efc_psc_approvals = 1",
    //         'sfc_efc_psc_pending_cnt'    => " AND p.sfc_efc_psc_approvals = 2",
    //         'sfc_efc_psc_not_required_cnt' => " AND p.sfc_efc_psc_approvals = 3",
    //         'sfc_efc_psc_not_updated_cnt'  => " AND p.sfc_efc_psc_approvals = 0",
    //         'dpr_completed' => " AND p.dpr_status = 2",
    //         'dpr_pending' => " AND p.dpr_status = 1",
    //         'tender_without_dpr' => " AND p.dpr_status = 3",
    //         'dpr_not_required' => " AND p.dpr_status = 4",
    //         'dpr_not_updated' => " AND p.dpr_status IS NULL",
    //         'technical_sanction_completed' => " AND p.technical_sanction=1",
    //         'technical_sanction_pending' => " AND  p.dpr_status=2 and p.technical_sanction=2",
    //         'technical_sanction_pending_dpr' => " AND p.dpr_status=1 and p.technical_sanction=2",
    //         'technical_sanction_not_required' => " AND p.technical_sanction=3",
    //         'technical_sanction_not_updated' => " AND p.technical_sanction is null",
    //         'administrative_sanction_completed' => " AND p.administrative_sanction = 1",
    //         'administrative_sanction_pending' => " AND p.administrative_sanction = 2",
    //         'administrative_sanction_no_required' => " AND p.administrative_sanction = 3",
    //         'administrative_sanction_not_updated' => " AND p.administrative_sanction IS NULL",
    //         'tender_status_tender_pending' => " AND tender.tender_published = 0 OR tender.tender_published IS NULL",
    //         'tender_status_total_tenders' => " AND p.tender_published = 2",
    //         'total_tender_successful_yes' => " AND tender.tender_successful = 1",
    //         'total_tender_successful_in_progress' => " AND tender.tender_successful = 3",
    //         'tender_status_tender_firstCall' => " AND t1.cntCall = 1 AND tender.tender_successful = 2",
    //         'tender_status_tender_secondCall' => " AND t1.cntCall = 2 AND tender.tender_successful = 2",
    //         'tender_status_tender_ThirdCall' => " AND t1.cntCall = 3 AND tender.tender_successful = 2",
    //         'tender_status_tender_failed' => " AND t1.cntCall > 0 AND tender.tender_successful = 0 ",
    //         'technical_evaluation_completed' => " AND p.technical_evaluation = 1",
    //         'technical_evaluation_pending' => " AND p.technical_evaluation = 0",
    //         'technical_evaluation_not_updated' => " AND p.technical_evaluation IS NULL",
    //         'financial_evaluation_completed' => " AND p.financial_evaluation = 1",
    //         'financial_evaluation_pending' => " AND p.financial_evaluation = 0 AND p.technical_evaluation = 1",
    //         'financial_evaluation_pending_te_pendnig' => " AND p.financial_evaluation = 0 AND p.technical_evaluation = 0",
    //         'financial_evaluation_not_updated' => " AND p.financial_evaluation IS NULL",
    //         'financial_sanction_completed' => " AND p.financial_sanction = 1",
    //         'financial_sanction_pending' => " AND p.financial_sanction = 0 AND p.financial_evaluation = 1",
    //         'financial_sanction_pending_fe_pending' => " AND p.financial_sanction = 0 AND p.financial_evaluation = 0",
    //         'financial_sanction_pending_Te_pending' => " AND p.financial_sanction = 0 AND p.technical_evaluation = 0",
    //         'financial_sanction_not_updated' => " AND p.financial_sanction IS NULL",
    //         'vender_on_board_yes' => " AND p.vender_onboard = 1",
    //         'loi_issued_yes' => " AND p.loi_issued = 1",
    //         'loi_issued_awaiting' => " AND p.loi_issued = 0",
    //         'loi_not_updated' => " AND p.loi_issued IS NULL",
    //         'agreement_signed_yes' => " AND p.agreement_signed = 1",
    //         'agreement_signed_awaiting' => " AND p.agreement_signed = 0",
    //         'agreement_not_updated' => " AND p.agreement_signed",
    //         'work_order_issued_yes' => " AND p.work_order_issued = 1",
    //         'work_order_issued_awaiting' => " AND p.work_order_issued = 0",
    //         'work_order_not_updated' => " AND p.work_order_issued IS NULL",
    //         'projectplanCreated' => " AND t.project_id IS NOT NULL",
    //         'projectPlanPending' => " AND t.project_id IS NULL AND p.tender_successful = 1",
    //         'implementation_start' => " AND p.implementation_start = 1",
    //         'implementation_pending' => " AND p.implementation_start = 0",
    //         'implementation_not_updated' => " AND p.implementation_start IS NULL",
    //         'distinct_noc' => " AND pn.project_id IS NOT NULL",
    //         'totol_noc' => " AND pn.project_id IS NOT NULL",
    //         'noc_completed' => " AND pn.noc_status=1",
    //         'noc_pending' => " AND pn.noc_status=0",
    //         'la_project_count'               => " AND p.land_acquisition_req = 1",
    //         'la_project_count_No'            => " AND p.land_acquisition_req = 0",
    //         'la_status_started'              => " AND p.land_acquisition_status = 1",
    //         'la_status_to_be_started'        => " AND p.land_acquisition_status = 2",
    //         'la_status_pending_for_Approval' => " AND p.land_acquisition_status = 3",
    //         'la_land_type_public'            => " AND p.land_type = 1",
    //         'la_land_type_private'           => " AND p.land_type = 2",
    //         'la_land_type_both'              => " AND p.land_type = 3",
    //         'sum_acquisition_amount'         => " AND p.land_acquisition_amount > 0",
    //         'sum_compensation_amount'        => " AND p.land_compensation_amount > 0",
    //         'no_progress' => " AND p.physical_progress >= 0 AND p.physical_progress < 1",
    //         'progress_1_10' => " AND p.physical_progress >= 1 AND p.physical_progress <= 10",
    //         'progress_11_25' => " AND p.physical_progress >= 11 AND p.physical_progress <= 25",
    //         'progress_26_50' => " AND p.physical_progress >= 26 AND p.physical_progress <= 50",
    //         'progress_51_75' => " AND p.physical_progress >= 51 AND p.physical_progress <= 75",
    //         'progress_above_75' => " AND p.physical_progress > 75 AND p.physical_progress < 100",
    //         'progress_100' => " AND p.physical_progress = 100",
    //         'no_difference' => " AND p.physical_progress >= p.requiredPhysicalPercentage",
    //         'diff_1_10' => " AND (p.requiredPhysicalPercentage - p.physical_progress) > 0 AND (p.requiredPhysicalPercentage - p.physical_progress) <= 10",
    //         'diff_11_25' => " AND (p.requiredPhysicalPercentage - p.physical_progress) > 10 AND (p.requiredPhysicalPercentage - p.physical_progress) <= 25",
    //         'diff_26_50' => " AND (p.requiredPhysicalPercentage - p.physical_progress) > 25 AND (p.requiredPhysicalPercentage - p.physical_progress) <= 50",
    //         'diff_51_75' => " AND (p.requiredPhysicalPercentage - p.physical_progress) > 50 AND (p.requiredPhysicalPercentage - p.physical_progress) <= 75 ",
    //         'diff_76_100' => " AND (p.requiredPhysicalPercentage - p.physical_progress) > 75 AND (p.requiredPhysicalPercentage - p.physical_progress) <= 100",
    //         '' => " AND",
    //     ];

    //     return $filters[$type] ?? '';
    // }
}
