<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

defined('BASEPATH') oR exit('Not direct script access allowed');
class  ReportsSection extends MY_Controller{
	public function __construct(){
		ini_set('memory_limit', -1);
		parent:: __Construct();
		if(!$this->session->userdata('cv_user_id')){
			redirect('login');
		}
		$this->load->model('CustomMdl');
		isUserLoggedIn();
	}


	public function filter_prolist()
	{
		$projectArr=array();
		$html = '';
		$dpt_id = trim($_POST['dpt_id']);
		if($dpt_id !=0 && $dpt_id !=''){
			$projectArr = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dpt_id);
		}else{
			$projectArr = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		}
		if(!empty($projectArr)){
			$html = '<option value="">Select Project</option>';
			foreach($projectArr as $dataVal){
				$dataVal = (object)$dataVal;
				$html .= '<li class="procls" data-pro_id="'. $dataVal->project_id .'"><a href="javascript:void(0)">'. $dataVal->project_title .'</a></li>';
				$html .= '<option value="'. $dataVal->project_id .'">'. $dataVal->project_title .'</option>';

			}
		}else{
			$html = '<option value="">Project not found </option>';
		}

		$html .= '';
		echo $html;
	}

	

	
	///////////////   WRITEN BY SANOJ START 5 AUG 2025 ///////////////////////
	
	
	public function filter_prolist_with_mantri_aproved()
	{
		$projectArr=array();
		$html = '';
		$dpt_id = !empty($_POST['dpt_id'])?$_POST['dpt_id']:'';
		$mantri = !empty($_POST['mantri'])?$_POST['mantri']:'';
		$type = !empty($_POST['dep_type'])?$_POST['dep_type']:'department';
		
		
		
		$this->db->select('
			tbl_user_project.*,
			tbl_project.project_title,
			tbl_project.group_name_id,
			tbl_project.project_type,
			tbl_project.project_budget_cost,
			tbl_project.project_department_id,
			tbl_project.executing_agency_id,
			tbl_project.is_kumbh,
			tbl_project.contract_amount,
			tbl_project.is_critical_project,
			tbl_project.project_document,
			tbl_project.contact_user_id,
			tbl_project.project_lat,
			tbl_project.project_long,
			tbl_project.project_status
		');
		$this->db->from('tbl_user_project');
		$this->db->join('tbl_project', 'tbl_project.project_id = tbl_user_project.project_id');
		$this->db->where('tbl_user_project.user_id', $this->session->userdata('cv_user_id'));
		$this->db->where('tbl_user_project.allowed_status', 1);

		// Check session user id
		if ($this->session->userdata('cv_user_id') != 1) {
			$this->db->where('tbl_project.project_status', 1);
		}

		
		if(!empty($dpt_id) && is_array($dpt_id) && $type == 'department'){
			$departID = implode(',',$dpt_id);
			$this->db->where_in('tbl_project.project_department_id', $departID);
		}
		if(!empty($dpt_id) && is_array($dpt_id) && $type == 'agency'){
			$departID = implode(',',$dpt_id);
			$this->db->where_in('tbl_project.executing_agency_id', $departID);
		}
		
		if(!empty($dpt_id) && !is_array($dpt_id) && $type == 'department'){
			$this->db->where_in('tbl_project.project_department_id', $dpt_id);
		}
		if(!empty($dpt_id) && !is_array($dpt_id) && $type == 'agency'){
			$this->db->where_in('tbl_project.executing_agency_id', $dpt_id);
		}

		// Check type: department or agency
		if ($type == 'department') {
			$this->db->where('tbl_project.project_department_id IS NOT NULL', null, false);
		}

		if ($type == 'agency') {
			$this->db->where('tbl_project.executing_agency_id IS NOT NULL', null, false);
		}
		if ($mantri != '') {
			$this->db->where('tbl_project.mantri_approval', $mantri_approval);
		}
		// Order & group
		$this->db->order_by('tbl_project.project_title', 'asc');
		$this->db->group_by('tbl_project.project_id');

		$query = $this->db->get();
		$projectArr =  $query->result();
		
		
		if(!empty($projectArr)){
			$html = '<option value="">Select Project</option>';
			foreach($projectArr as $dataVal){
				$dataVal = (object)$dataVal;
				$html .= '<li class="procls" data-pro_id="'. $dataVal->project_id .'"><a href="javascript:void(0)">'. $dataVal->project_title .'</a></li>';
				$html .= '<option value="'. $dataVal->project_id .'">'. $dataVal->project_title .'</option>';

			}
		}else{
			$html = '<option value="">Project not found </option>';
		}

		$html .= '';
		echo $html;
	}
	
	
	public function getDepartmentOrAgency()
    {
		
		$data = array();
		
		$projectArr=array();
		$html = '';
		//$dpt_id = trim($_POST['dpt_id']);
		$mantri = !empty($_POST['mantri'])?trim($_POST['mantri']):'';
		$type = !empty($_POST['type'])?trim($_POST['type']):'department';
		
		
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge($this->session->userdata('cv_user_id'),'','',$mantri,$type);
		
		
		$dpt_ids = "";
		if($type=='department'){
		$dpt_ids_arr = array_column($user_pro_list, 'project_department_id');
		}else{
		$dpt_ids_arr = array_column($user_pro_list, 'executing_agency_id');	
		}
		$dpt_ids = implode(",",$dpt_ids_arr);
		if($dpt_ids != ''){
			$departmentList = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
		
		if(!empty($departmentList)){
			$html = '<option value="">Select '.ucwords($type).'</option>';
			foreach($departmentList as $dataVal){
				
				$html .= '<option value="'. $dataVal->agency_id .'">'. $dataVal->agency_name .'</option>';

			}
		}else{
			$html = '<option value="">No found any data </option>';
		}

		$html .= '';
		echo $html;
		
		
	}
	
	
	
	
		// private  function formatINRToShortForm($amount) {
			 // return !empty($amount)?round($amount / 10000000, 2):'';
		// }
		
	private function formatINRToShortForm($amount) {
		if ($amount === null || $amount === '' || !is_numeric(str_replace(',', '', $amount))) {
			return '';
		}

		// Clean input
		$amount = str_replace(',', '', $amount);

		// Convert to crore
		$value = (float)$amount / 10000000;

		// Round to 2 decimals, but drop trailing zeros
		return rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');
	}

	
	
	public function MinisterialCommitteeDevelopmentWorkStatus()
    {
		
		$data = array();
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge($this->session->userdata('cv_user_id'),'','',1,'department');
		
		
		$dpt_ids = "";
		$dpt_ids_arr = array_column($user_pro_list, 'project_department_id');
		$dpt_ids = implode(",",$dpt_ids_arr);
		if($dpt_ids != ''){
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
		$data['html'] = $this->AjaxMinisterialCommitteeDevelopmentWorkStatus('no_json');
		$this->load->view('reports/MinisterialCommitteeDevelopmentWorksStatus', $data);
		
		
	}
	
	
	
	public function AjaxMinisterialCommitteeDevelopmentWorkStatus($return_type='json_html') {
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->post('dpt_id');
		$main_project_id = $this->input->post('project_id');
		$type = !empty($_POST['dep_type']) ? trim($_POST['dep_type']) : 'department';
		
		if(!empty($dpt_id)){
			$dpt_ids = implode(",", $dpt_id);
		}else{	
			$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge(
				$user_id, '', '', 1, $type
			);

			$dpt_ids_arr = ($type == 'department')
				? array_column($user_pro_list, 'project_department_id')
				: array_column($user_pro_list, 'executing_agency_id');
		
			$dpt_ids = implode(",", $dpt_ids_arr);
			
		}
		$data['dpt_pro_list'] = [];
		$data['list_type'] = 'dpt_data';

		if ($dpt_ids) {
			$dptListRes = $this->CommonMdl->rawQueryObj("
				SELECT * FROM tbl_agency 
				WHERE agency_role_id = 4 AND agency_status = 1 
				AND agency_id IN ($dpt_ids) 
				ORDER BY agency_name ASC
			");

			foreach ($dptListRes as $i => $dptVal) {
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$filters = [
					'user_id' => $user_id,
					'department_id' => $department_id,
					'type' => $type,
					'main_project_id' => $main_project_id,
				];
				$projectCount = $this->getProjectCount($filters);
				$costData = $this->getTotalCost($filters);
				$departmentCostAmnt = $this->getDepartmentCost($department_id);
				$totalCostForPPP    = $this->getSpecialFund($filters, 'Public Private Partnership');
				$totalCostForMandir = $this->getSpecialFund($filters, 'Mandir Fund');
				
				$totalCostForAmrut = $this->getSpecialFund($filters, 'Amrut');
				$totalCostForCSR = $this->getSpecialFund($filters, 'CSR Fund');
				
				$pendingData = $this->getPendingCounts($filters);
				
				
				$data['dpt_pro_list'][$i] = [
					'no_of_project'       => $projectCount,
					'department_id'       => $department_id,
					'type'       		  => $type,
					'department_name'     => $department_name,
					'cost'                => $this->formatINRToShortForm($costData['tentativeAmount']),
					'costSin'             => $this->formatINRToShortForm($costData['csSanctionedAmount']),
					'departmentCostAmnt'  => $this->formatINRToShortForm($departmentCostAmnt),
					'totalCostPPP'        => $this->formatINRToShortForm($totalCostForPPP),
					'totalCostForMandir'  => $this->formatINRToShortForm($totalCostForMandir),
					'totalCostForAmrut'  => $this->formatINRToShortForm($totalCostForAmrut),
					'totalCostForCSR'  => $this->formatINRToShortForm($totalCostForCSR),
				] + $pendingData;
			}
		}

		$final['html'] = $this->load->view('reports/ajax/AjaxMinisterialCommitteeDevelopmentWorksStatus', $data, true);
		if ($return_type == 'json_html') {
			echo json_encode($final);
			exit;
		} else {
			return $final['html'];
		}
	}
	
	
	
	public function PdfMinisterialCommitteeDevelopmentWorkStatus($return_type='json_html') {
		
		include_once(FCPATH . 'vendor/mpdf/lib/autoload.php');
		$mpdf = new \Mpdf\Mpdf([
			'mode' => 'landscape', // Set orientation to landscape
			'format' => 'A4-L' ,  // Set the page format to A4 landscape,
			'margin_left'=> 1,
			'margin_right'=> 1,
			'margin_top'=> 25,
			'margin_bottom'=> 3,
		]);
		$data=array();
		$filename = 'AA_Tender_Work_Order_Status_Report'.date('d_M_Y');
		$data['headTitle'] = 'AA, Tender & Work Order Status Report';
		
		
		
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->get('dpt_id');
		$main_project_id = $this->input->get('project_id');
		$type = !empty($_GET['dep_type']) ? trim($_GET['dep_type']) : 'department';
		
		if(!empty($dpt_id)){
			$dpt_ids = $dpt_id;
		}else{	
			$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge(
				$user_id, '', '', 1, $type
			);

			$dpt_ids_arr = ($type == 'department')
				? array_column($user_pro_list, 'project_department_id')
				: array_column($user_pro_list, 'executing_agency_id');
		
			$dpt_ids = implode(",", $dpt_ids_arr);
			
		}
		$data['dpt_pro_list'] = [];
		$data['list_type'] = 'dpt_data';

		if ($dpt_ids) {
			$dptListRes = $this->CommonMdl->rawQueryObj("
				SELECT * FROM tbl_agency 
				WHERE agency_role_id = 4 AND agency_status = 1 
				AND agency_id IN ($dpt_ids) 
				ORDER BY agency_name ASC
			");

			foreach ($dptListRes as $i => $dptVal) {
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$filters = [
					'user_id' => $user_id,
					'department_id' => $department_id,
					'type' => $type,
					'main_project_id' => $main_project_id,
				];
				$projectCount = $this->getProjectCount($filters);
				$costData = $this->getTotalCost($filters);
				$departmentCostAmnt = $this->getDepartmentCost($department_id);
				$totalCostForPPP    = $this->getSpecialFund($filters, 'Public Private Partnership');
				$totalCostForMandir = $this->getSpecialFund($filters, 'Mandir Fund');
				
				$totalCostForAmrut = $this->getSpecialFund($filters, 'Amrut');
				$totalCostForCSR = $this->getSpecialFund($filters, 'CSR Fund');
				
				$pendingData = $this->getPendingCounts($filters);
				
				
				$data['dpt_pro_list'][$i] = [
					'no_of_project'       => $projectCount,
					'department_id'       => $department_id,
					'type'       		  => $type,
					'department_name'     => $department_name,
					'cost'                => $this->formatINRToShortForm($costData['tentativeAmount']),
					'costSin'             => $this->formatINRToShortForm($costData['csSanctionedAmount']),
					'departmentCostAmnt'  => $this->formatINRToShortForm($departmentCostAmnt),
					'totalCostPPP'        => $this->formatINRToShortForm($totalCostForPPP),
					'totalCostForMandir'  => $this->formatINRToShortForm($totalCostForMandir),
					'totalCostForAmrut'  => $this->formatINRToShortForm($totalCostForAmrut),
					'totalCostForCSR'  => $this->formatINRToShortForm($totalCostForCSR),
				] + $pendingData;
			}
		}

		//print_data($data);
		$html = $this->load->view('reports/PdfMinisterialCommitteeDevelopmentWorkStatus',$data, true);
		$headerpdf=$this->load->view('reports/pdf_header',$data, true);

		$mpdf->SetHTMLHeader($headerpdf);
		$mpdf->WriteHTML($html);
		$mpdf->Output($filename.'.pdf','D'); /* it downloads the file into the user system, with give name*/
	}
	
	
	
	private function getPendingCounts($filters)
	{
		$result = [
			'division_pending' => 0,
			'cs_pending' => 0,
			'mantri_pending' => 0,
			'sfc_pending' => 0,
			'dpr_pending' => 0,
			'tech_sanction_pending' => 0,
			'admin_sanction_pending' => 0,
			'tech_eval_pending' => 0,
			'fin_eval_pending' => 0,
			'fin_sanction_pending' => 0,
			'loi_pending' => 0,
			'agreement_pending' => 0,
			'work_order_pending' => 0,
			'project_plan_pending' => 0,
			'implementation_started' => 0,
			'no_physical_progress' => 0,
			'administrative_sanction_pending' => 0,
			'tender_successful_pending' => 0,
			'physical_progress_pending' => 0
		];

		$this->db->select('*')
			->from('tbl_project')
			->join('tbl_user_project', 'tbl_user_project.project_id = tbl_project.project_id')
			->where('tbl_user_project.user_id', $filters['user_id'])
			->where('tbl_user_project.allowed_status', 1);

		if ($filters['type'] == 'department') {
			$this->db->where('tbl_project.project_department_id', $filters['department_id']);
		} else {
			$this->db->where('tbl_project.executing_agency_id', $filters['department_id']);
		}
		if (!empty($filters['main_project_id'])) {
			//$this->db->where('tbl_project.project_id', $filters['main_project_id']);
		}

		$projects = $this->db->get()->result();

		foreach ($projects as $p) {
			// Division Committee pending
			if ($p->division_committee_approval == 2) $result['division_pending']++;

			// CS Committee pending
			if ($p->committee_approval == 2) $result['cs_pending']++;

			// Mantri pending
			if ($p->mantri_approval == 1) $result['mantri_pending']++;

			// SFC/EFC/PSC pending
			if ($p->sfc_efc_psc_approvals == 2) $result['sfc_pending']++;

			// DPR pending
			if ($p->dpr_status == 1) $result['dpr_pending']++;

			// Tech sanction pending (only for DPR prepared = 2)
			if ($p->dpr_status == 2 && $p->technical_sanction == 2) $result['tech_sanction_pending']++;

			// Admin sanction pending (only for DPR prepared = 2)
			if ($p->dpr_status == 2 && $p->administrative_sanction == 2) $result['admin_sanction_pending']++;

			// Technical evaluation pending (when tender closing date passed and no tech eval yet)
			if (!empty($p->tender_closing_date) && strtotime($p->tender_closing_date) < time() && empty($p->technical_evaluation)) {
				$result['tech_eval_pending']++;
			}

			// Financial evaluation pending (when tech eval completed but financial eval not done)
			if ($p->technical_evaluation == 1 && $p->financial_evaluation == 0) {
				$result['fin_eval_pending']++;
			}

			// Financial sanction pending (when tech eval completed but financial sanction not done)
			if ($p->technical_evaluation == 1 && $p->financial_sanction == 0) {
				$result['fin_sanction_pending']++;
			}

			// LOI pending (when financial sanction done but LOI not issued)
			if ($p->financial_sanction == 1 && $p->loi_issued == 0) {
				$result['loi_pending']++;
			}

			// Agreement pending (when LOI issued but agreement not signed)
			if ($p->loi_issued == 1 && $p->agreement_signed == 0) {
				$result['agreement_pending']++;
			}

			// Work order pending (when agreement signed but work order not issued)
			if ($p->agreement_signed == 1 && $p->work_order_issued == 0) {
				$result['work_order_pending']++;
			}

			// Project plan pending (when work order issued but implementation_start = 0)
			if ($p->work_order_issued == 1 && $p->implementation_start == 0) {
				$result['project_plan_pending']++;
			}

			if ($p->implementation_start == 1) {
				$result['implementation_started']++;
			}

			// No physical progress (when work order issued but physical_progress = 0)
			if ($p->work_order_issued == 1 && (empty($p->physical_progress) || $p->physical_progress == 0)) {
				$result['no_physical_progress']++;
			}
			
			
			if ($p->administrative_sanction == 2) $result['administrative_sanction_pending']++;
			
			if ($p->tender_successful != 1) $result['tender_successful_pending']++;
			
			if ($p->physical_progress < 1) $result['physical_progress_pending']++;
			
			
			
			
			
		}

		return $result;
	}
	
	
	
	private function getPendingCountsProjectWise($filters)
	{
		$result = [
			'division_pending' => 0,
			'cs_pending' => 0,
			'mantri_pending' => 0,
			'sfc_pending' => 0,
			'dpr_pending' => 0,
			'tech_sanction_pending' => 0,
			'admin_sanction_pending' => 0,
			'tech_eval_pending' => 0,
			'fin_eval_pending' => 0,
			'fin_sanction_pending' => 0,
			'loi_pending' => 0,
			'agreement_pending' => 0,
			'work_order_pending' => 0,
			'project_plan_pending' => 0,
			'implementation_started' => 0,
			'no_physical_progress' => 0,
			'administrative_sanction_pending' => 0,
			'tender_successful_pending' => 0,
			'physical_progress_pending' => 0
		];

		$this->db->select('*')
			->from('tbl_project')
			->join('tbl_user_project', 'tbl_user_project.project_id = tbl_project.project_id')
			->where('tbl_user_project.user_id', $filters['user_id'])
			->where('tbl_user_project.allowed_status', 1);

		if ($filters['type'] == 'department') {
			$this->db->where('tbl_project.project_department_id', $filters['department_id']);
		} else {
			$this->db->where('tbl_project.executing_agency_id', $filters['department_id']);
		}
		if (!empty($filters['main_project_id'])) {
			$this->db->where('tbl_project.project_id', $filters['main_project_id']);
		}

		$projects = $this->db->get()->result();
		
		$array_committee_approval= [1=>'Completed',2=>'Pending',3=>'Not Required'];
		$array_dpr_status = [1=>'Under Preparation',2=>'Prepared',3=>'Tender without DPR',4=>'DPR Not Required'];
		$arrStatusTend = [1=>'Yes',0=>'No',2=>'In Process'];
		$arrStatusWorkOrder = [1=>'Yes',0=>'No'];
		$arrTechnicalEvaluation = [1=>'Completed',0=>'Pending',2=>'In Process',3=>'Not Required'];

		foreach ($projects as $p) {
			if(!empty($p->division_committee_approval)){
			$result['division_pending'] = $array_committee_approval[$p->division_committee_approval];
			}else{
			$result['division_pending'] = $array_committee_approval[2];
			}
			
			if(!empty($p->committee_approval)){
			$result['cs_pending']	 =$array_committee_approval[$p->committee_approval];
			}else{
			$result['cs_pending']	 =$array_committee_approval[2];	
			}
			if(!empty($p->mantri_approval)){
			$result['mantri_pending']=$array_committee_approval[$p->mantri_approval];
			}else{
			$result['mantri_pending']	 =$array_committee_approval[2];	
			}
			
			if(!empty($p->sfc_efc_psc_approvals)){
			$result['sfc_pending']=$array_committee_approval[$p->sfc_efc_psc_approvals];
			}else{
			$result['sfc_pending']	 =$array_committee_approval[2];	
			}
			
			if(!empty($p->dpr_status)){
			$result['dpr_pending']=$array_dpr_status[$p->dpr_status];
			}else{
			$result['dpr_pending']	 =$array_dpr_status[1];	
			}
			
			//$result['sfc_pending']	 =$array_committee_approval[$p->sfc_efc_psc_approvals];
			//$result['dpr_pending']	 =$array_dpr_status[$p->dpr_status];
			
			
			if(!empty($p->technical_sanction)){
			$result['tech_sanction_pending']=$array_committee_approval[$p->technical_sanction];
			}else{
			$result['tech_sanction_pending']	 =$array_committee_approval[2];	
			}
			
			if(!empty($p->administrative_sanction)){
			$result['admin_sanction_pending']=$array_committee_approval[$p->administrative_sanction];
			}else{
			$result['admin_sanction_pending']	 =$array_committee_approval[2];	
			}
			
			//$result['tech_sanction_pending']=$array_committee_approval[$p->technical_sanction];
			//$result['admin_sanction_pending']=$array_committee_approval[$p->administrative_sanction];
			
			if(empty($p->technical_evaluation)){
				$result['tech_eval_pending']=$arrTechnicalEvaluation[0];
			}else{
				$result['tech_eval_pending']=$arrTechnicalEvaluation[$p->technical_evaluation];
			}
			
			if(empty($p->financial_evaluation)){
				$result['fin_eval_pending']=$arrTechnicalEvaluation[0];
			}else{
				$result['fin_eval_pending']=$arrTechnicalEvaluation[$p->financial_evaluation];
			}
			
			if(empty($p->financial_sanction)){
				$result['fin_sanction_pending']=$arrTechnicalEvaluation[0];
			}else{
				$result['fin_sanction_pending']=$arrTechnicalEvaluation[$p->financial_sanction];
			}
			
			if(empty($p->loi_issued)){
				$result['loi_pending']=$arrTechnicalEvaluation[0];
			}else{
				$result['loi_pending']=$arrTechnicalEvaluation[$p->loi_issued];
			}
			
			
			
			$result['agreement_pending']=$arrTechnicalEvaluation[!empty($p->agreement_signed)?$p->agreement_signed:0];
			
			$result['work_order_pending']=$arrTechnicalEvaluation[!empty($p->work_order_issued)?$p->work_order_issued:0];
			
			$result['project_plan_pending']=$arrTechnicalEvaluation[!empty($p->implementation_start)?$p->implementation_start:0];

			$result['implementation_started']=$arrTechnicalEvaluation[!empty($p->implementation_start)?$p->implementation_start:0];
			
			
			if ($p->physical_progress<1) {
				$result['no_physical_progress']='Not Started';
			}else if ($p->physical_progress>0 && $p->physical_progress<100) {
				$result['no_physical_progress']='In Progress';
			}else if ($p->physical_progress>=100) {
				$result['no_physical_progress']='Completed';
			}
			
			$result['administrative_sanction_pending']	 =$array_committee_approval[!empty($p->administrative_sanction)?$p->administrative_sanction:2];
			
			$result['tender_successful_pending']=$arrTechnicalEvaluation[!empty($p->tender_successful)?$p->tender_successful:0];
			
			if ($p->physical_progress<1) {
				$result['physical_progress_pending']='Not Started';
			}else if ($p->physical_progress>0 && $p->physical_progress<100) {
				$result['physical_progress_pending']='In Progress';
			}else if ($p->physical_progress>=100) {
				$result['physical_progress_pending']='Completed';
			}
			
			
		}

		return $result;
	}


	
	
	public function getAgencyAndProjectDetail() {
		$user_id        = $this->session->userdata('cv_user_id');
		$dpt_id         = $this->input->post('dpt_id');
		$mantri         = $this->input->post('mantri');
		$main_project_id = $this->input->post('project_id');
		$type           = !empty($_POST['dep_type']) ? trim($_POST['dep_type']) : 'department';

		// Base query
		$this->db->select('tbl_project.*, tbl_agency.agency_name, tbl_agency.agency_id');
		$this->db->from('tbl_project');
		$this->db->join('tbl_user_project', 'tbl_project.project_id = tbl_user_project.project_id');

		// Join based on type
		
		if (!empty($type) && $type == 'department') {
			$this->db->join('tbl_agency', 'tbl_agency.agency_id = tbl_project.project_department_id', 'left');
		} else {
			$this->db->join('tbl_agency', 'tbl_agency.agency_id = tbl_project.executing_agency_id', 'left');
		}
		
		if (!empty($mantri)) {
			$this->db->where('tbl_project.mantri_approval', 1);
		}

		$this->db->where('tbl_agency.agency_id', $dpt_id);
		$this->db->where('tbl_user_project.user_id', $user_id);
		$this->db->where('tbl_user_project.allowed_status', 1);
		$this->db->where('tbl_project.project_status', 1);

		$query    = $this->db->get();
		$projects = $query->result();

		$data['dpt_pro_list'] = [];

		foreach ($projects as $i => $dptVal) {
			$department_id   = $dptVal->agency_id;
			$department_name = $dptVal->agency_name;

			$filters = [
				'user_id'        => $user_id,
				'department_id'  => $department_id,
				'type'           => $type,
				'main_project_id'=> $dptVal->project_id,
			];

			// Get cost and status details
			$costData            = $this->getTotalCost($filters);
			$pendingData         = $this->getPendingCountsProjectWise($filters);

			$data['dpt_pro_list'][$i] = [
				'department_name'    => $department_name,
				'project_title'    	 => $dptVal->project_title,
				'cost'               => $this->formatINRToShortForm($costData['tentativeAmount']),
			] + $pendingData;
		}

		// Build HTML
		$htmlData = '<table class="w-100 mm table table-bordered">';
		$htmlData .= '
			<thead>
			<tr>
				<th colspan="19"><a href="'.base_url('reportsSection/getAgencyAndProjectDetailExcel?dpt_id='.$dpt_id.'&dep_type='.$type.'&mantri=1').'" title="Export Excel" target="_blank" class="btn btn-success btn-sm"><i class="fa fa-file-excel-o" aria-hidden="true"></i> <span class="btn-text">Export Excel</span></a></th>
			</tr>
			<tr>
				<th rowspan="2">S No.</th>
				<th rowspan="2">Department</th>
				<th rowspan="2">Project Name</th>
				<th rowspan="2">Cost (Cr)</th>
				<th rowspan="2">'.$this->lang->line('simhasth_committee_approval').'</th>
				<th rowspan="2">'.$this->lang->line('cs_committee_approval').'</th>
				<th rowspan="2">'.$this->lang->line('mantri_parishad_approval').'</th>
				<th rowspan="2">'.$this->lang->line('sfc_efc_psc_approvals').'</th>
				<th rowspan="2">DPR Pending</th>
				<th rowspan="2">Tender Status</th>
				<th rowspan="2">Technical Evaluation Pending</th>
				<th rowspan="2">Financial Evaluation Pending</th>
				<th rowspan="2">Financial Sanction Pending</th>
				<th rowspan="2">LOI Pending</th>
				<th rowspan="2">Agreement Pending</th>
				<th rowspan="2">Work Order Pending</th>
				<th rowspan="2">Project Plan Pending</th>
				<th rowspan="2">'.$this->lang->line('implementation_started').'</th>
				<th rowspan="2">No Physical Progress</th>
			</tr>
			</thead>
			<tbody>';

		if (!empty($data['dpt_pro_list'])) {
			$i = 0;
			foreach ($data['dpt_pro_list'] as $dataVal) { 
				$i++;
				$htmlData .= '<tr>
					<td>'.$i.'</td>
					<td>'.$dataVal['department_name'].'</td>
					<td>'.$dataVal['project_title'].'</td>
					<td>'.$this->setZeroValue($dataVal['cost']).'</td>
					<td>'.$dataVal['division_pending'].'</td>
					<td>'.$dataVal['cs_pending'].'</td>
					<td>'.$dataVal['mantri_pending'].'</td>
					<td>'.$dataVal['sfc_pending'].'</td>
					<td>'.$dataVal['dpr_pending'].'</td>
					<td>'.$dataVal['tender_successful_pending'].'</td>
					<td>'.$dataVal['tech_eval_pending'].'</td>
					<td>'.$dataVal['fin_eval_pending'].'</td>
					<td>'.$dataVal['fin_sanction_pending'].'</td>
					<td>'.$dataVal['loi_pending'].'</td>
					<td>'.$dataVal['agreement_pending'].'</td>
					<td>'.$dataVal['work_order_pending'].'</td>
					<td>'.$dataVal['project_plan_pending'].'</td>
					<td>'.$dataVal['implementation_started'].'</td>
					<td>'.$dataVal['no_physical_progress'].'</td>
				</tr>';
			}
		}

		$htmlData .= '</tbody></table>';

		echo $htmlData;
	}

	
	
	private function setZeroValue($value){
		$val = (float) $value;
		return ($val > 0) ? rtrim(rtrim(number_format($val, 3, '.', ''), '0'), '.') : '';
	}
	
	
	public function MinisterialCommitteeDevelopmentWorkStatusExcel()
    {
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->get('dpt_id');
		$main_project_id = $this->input->get('project_id');
		$type = !empty($_GET['dep_type']) ? trim($_GET['dep_type']) : 'department';

		include_once(FCPATH . 'vendor/excel/autoload.php');
		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('report');

		$columArr = range('A', 'S');

		$sheet->setCellValue('A1', 'S No.');
		$sheet->setCellValue('B1', 'Department');
		$sheet->setCellValue('C1', 'No. of Works');
		$sheet->setCellValue('D1', 'Cost (Cr)');
		$sheet->setCellValue('E1', $this->lang->line('simhasth_committee_approval'));
		$sheet->setCellValue('F1', $this->lang->line('cs_committee_approval'));
		$sheet->setCellValue('G1', $this->lang->line('mantri_parishad_approval'));
		$sheet->setCellValue('H1', $this->lang->line('sfc_efc_psc_approvals'));
		$sheet->setCellValue('I1', 'DPR Pending');
		$sheet->setCellValue('J1', 'Tender Status');
		$sheet->setCellValue('K1', 'Technical Evaluation Pending');
		$sheet->setCellValue('L1', 'Financial Evaluation Pending');
		$sheet->setCellValue('M1', 'Financial Sanction Pending');
		$sheet->setCellValue('N1', 'LOI Pending');
		$sheet->setCellValue('O1', 'Agreement Pending');
		$sheet->setCellValue('P1', 'Work Order Pending');
		$sheet->setCellValue('Q1', 'Project Plan Pending');
		$sheet->setCellValue('R1', $this->lang->line('implementation_started'));
		$sheet->setCellValue('S1', 'No Physical Progress');
		
		
		$sheet->getStyle("A1:S1")->getFont()->setBold(true);
		$sheet->getStyle('A1:S1')->getFill()
			->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
			->getStartColor()->setARGB('80F5CAAC');
		$sheet->getStyle('A1:S1')->getAlignment()
			->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER)
			->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

		$rowNo = 1;

		if (!empty($dpt_id)) {
			$dpt_ids = $dpt_id;
		} else {
			$user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge($user_id, '', '', 1, $type);
			$dpt_ids_arr = ($type == 'department')
				? array_column($user_pro_list, 'project_department_id')
				: array_column($user_pro_list, 'executing_agency_id');
			$dpt_ids = implode(",", $dpt_ids_arr);
		}

		if ($dpt_ids) {
			$dptListRes = $this->CommonMdl->rawQueryObj("
				SELECT * FROM tbl_agency 
				WHERE agency_role_id = 4 AND agency_status = 1 
				AND agency_id IN ($dpt_ids) 
				ORDER BY agency_name ASC
			");

			$noOfWork = $noOfcost = $noOfcostSin = 0;
			$noOfdepartmentCostAmnt = $noOftotalCostPPP = $noOftotalCostAmrut = 0;
			$noOftotalCostMandir = $noOftotalCostCsr = $allTotal = 0;

			$i = 0;
			
			
		foreach ($dptListRes as $i => $dptVal) {
			
			$rowNo++;
			$i++;
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$filters = [
					'user_id' => $user_id,
					'department_id' => $department_id,
					'type' => $type,
					'main_project_id' => $main_project_id,
				];
				$projectCount = $this->getProjectCount($filters);
				$costData = $this->getTotalCost($filters);
				
				$dataVal = $this->getPendingCounts($filters);
				
				$sheet->setCellValue("A$rowNo", $i);
				$sheet->setCellValue("B$rowNo", $department_name);
				$sheet->setCellValue("C$rowNo", $projectCount);
				$sheet->setCellValue("D$rowNo", $this->formatINRToShortForm($costData['tentativeAmount']));
				$sheet->setCellValue("E$rowNo", $this->setZeroValue($dataVal['division_pending']));
				$sheet->setCellValue("F$rowNo", $this->setZeroValue($dataVal['cs_pending']));
				$sheet->setCellValue("G$rowNo", $this->setZeroValue($dataVal['mantri_pending']));
				$sheet->setCellValue("H$rowNo", $this->setZeroValue($dataVal['sfc_pending']));
				$sheet->setCellValue("I$rowNo", $this->setZeroValue($dataVal['dpr_pending']));
				$sheet->setCellValue("J$rowNo", $this->setZeroValue($dataVal['tender_successful_pending']));
				$sheet->setCellValue("K$rowNo", $this->setZeroValue($dataVal['tech_eval_pending']));
				$sheet->setCellValue("L$rowNo", $this->setZeroValue($dataVal['fin_eval_pending']));
				$sheet->setCellValue("M$rowNo", $this->setZeroValue($dataVal['fin_sanction_pending']));
				$sheet->setCellValue("N$rowNo", $this->setZeroValue($dataVal['loi_pending']));
				$sheet->setCellValue("O$rowNo", $this->setZeroValue($dataVal['agreement_pending']));
				$sheet->setCellValue("P$rowNo", $this->setZeroValue($dataVal['work_order_pending']));
				$sheet->setCellValue("Q$rowNo", $this->setZeroValue($dataVal['project_plan_pending']));
				$sheet->setCellValue("R$rowNo", $this->setZeroValue($dataVal['implementation_started']));
				$sheet->setCellValue("S$rowNo", $this->setZeroValue($dataVal['no_physical_progress']));
				
				
			}

			

		} else {
			
			$sheet->mergeCells('A2:S2');
			$sheet->setCellValue("A2", 'Data not found');
		}

		
		$styleArray = [
			'borders' => [
				'allBorders' => [
					'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
					'color' => ['argb' => '000000'],
				],
			],
		];
		$spreadsheet->getActiveSheet()->getStyle("A1:S$rowNo")->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle("A1:S$rowNo")->getAlignment()
			->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		$style_cell = [
		   'alignment' => [
			   'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
			   'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
		   ]
		];
		$spreadsheet->getActiveSheet()->getStyle("A1:S$rowNo")->applyFromArray($style_cell);

		foreach ($columArr as $col) {
			$spreadsheet->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
		}

		$fileName = "aa_tender_workorder_status_report" . date('d_M_Y') . ".xlsx";
		$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
		ob_end_clean();
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');
		
	}
	
	
	public function getAgencyAndProjectDetailExcel() {
		$user_id        = $this->session->userdata('cv_user_id');
		$dpt_id         = $this->input->get('dpt_id');
		$main_project_id = $this->input->get('project_id');
		$mantri = $this->input->get('mantri');
		$type           = !empty($_GET['dep_type']) ? trim($_GET['dep_type']) : 'department';

		// Base query
		$this->db->select('tbl_project.*, tbl_agency.agency_name, tbl_agency.agency_id');
		$this->db->from('tbl_project');
		$this->db->join('tbl_user_project', 'tbl_project.project_id = tbl_user_project.project_id');

		// Join based on type
		if (!empty($type) && $type == 'department') {
			$this->db->join('tbl_agency', 'tbl_agency.agency_id = tbl_project.project_department_id', 'left');
		} else {
			$this->db->join('tbl_agency', 'tbl_agency.agency_id = tbl_project.executing_agency_id', 'left');
		}
		if (!empty($mantri)) {
			$this->db->where('tbl_project.mantri_approval', 1);
		}

		$this->db->where('tbl_agency.agency_id', $dpt_id);
		$this->db->where('tbl_user_project.user_id', $user_id);
		$this->db->where('tbl_user_project.allowed_status', 1);
		$this->db->where('tbl_project.project_status', 1);

		$query    = $this->db->get();
		$projects = $query->result();

		$data['dpt_pro_list'] = [];
		
		
		include_once(FCPATH . 'vendor/excel/autoload.php');
		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('report');

		$columArr = range('A', 'AA');
		$columArr = array_merge($columArr, ['AA','AB','AC','AD']); // extend for safety

		$sheet->setCellValue('A1', 'S No.');
		$sheet->setCellValue('B1', ucwords($type) . ' Name'); // fixed syntax
		$sheet->setCellValue('C1', 'Project Name');
		$sheet->setCellValue('D1', 'Cost (Cr)');
		$sheet->setCellValue('E1', 'Simhasth');
		$sheet->setCellValue('F1', 'Departmental');
		$sheet->setCellValue('G1', 'PPP Mode');
		$sheet->setCellValue('H1', 'Amrut');
		$sheet->setCellValue('I1', 'Mandir');
		$sheet->setCellValue('J1', 'CSR');
		$sheet->setCellValue('K1', 'CS Committee pending');
		$sheet->setCellValue('L1', 'Mantri parishad pending');
		$sheet->setCellValue('M1', 'SFC/EFC/PSC Pending');
		$sheet->setCellValue('N1', 'DPR Pending');
		$sheet->setCellValue('O1', 'Technical Sanction Pending');
		$sheet->setCellValue('P1', 'Administrative Approval Pending');
		$sheet->setCellValue('Q1', 'Tender Status');
		$sheet->setCellValue('R1', 'Technical Evaluation Pending');
		$sheet->setCellValue('S1', 'Financial Evaluation Pending');
		$sheet->setCellValue('T1', 'Financial Sanction Pending');
		$sheet->setCellValue('U1', 'LOI Pending');
		$sheet->setCellValue('V1', 'Agreement Pending');
		$sheet->setCellValue('W1', 'Work Order Pending');
		$sheet->setCellValue('X1', 'Project Plan Pending');
		$sheet->setCellValue('Y1', 'No Physical Progress');
		$sheet->setCellValue('Z1', 'Work Started Pending');
		
		
		$sheet->getStyle("A1:Z1")->getFont()->setBold(true);
		$sheet->getStyle('A1:Z1')->getFill()
			->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
			->getStartColor()->setARGB('80F5CAAC');
		$sheet->getStyle('A1:Z1')->getAlignment()
			->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER)
			->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

		$rowNo = 1;
		
		

		foreach ($projects as $i => $dptVal) {
			$department_id   = $dptVal->agency_id;
			$department_name = $dptVal->agency_name;

			$filters = [
				'user_id'        => $user_id,
				'department_id'  => $department_id,
				'type'           => $type,
				'main_project_id'=> $dptVal->project_id,
			];
			$costData            = $this->getTotalCost($filters);
			$departmentCostAmnt  = $this->getDepartmentCost($department_id);
			$totalCostForPPP     = $this->getSpecialFund($filters, 'Public Private Partnership');
			$totalCostForMandir  = $this->getSpecialFund($filters, 'Mandir Fund');
			$totalCostForAmrut   = $this->getSpecialFund($filters, 'Amrut');
			$totalCostForCSR     = $this->getSpecialFund($filters, 'CSR Fund');
			$pendingData         = $this->getPendingCountsProjectWise($filters);

			$data['dpt_pro_list'][$i] = [
				'department_name'    => $department_name,
				'project_title'    	 => $dptVal->project_title,
				'cost'               => $this->formatINRToShortForm($costData['tentativeAmount']),
				'costSin'            => $this->formatINRToShortForm($costData['csSanctionedAmount']),
				'departmentCostAmnt' => $this->formatINRToShortForm($departmentCostAmnt),
				'totalCostPPP'       => $this->formatINRToShortForm($totalCostForPPP),
				'totalCostForMandir' => $this->formatINRToShortForm($totalCostForMandir),
				'totalCostForAmrut'  => $this->formatINRToShortForm($totalCostForAmrut),
				'totalCostForCSR'    => $this->formatINRToShortForm($totalCostForCSR),
			] + $pendingData;
		}

		

		if (!empty($data['dpt_pro_list'])) {
			$i = 0;
			foreach ($data['dpt_pro_list'] as $dataVal) { 
			
			
				$rowNo++;
				$i++;
				
				
				$sheet->setCellValue("A$rowNo", $i);
				$sheet->setCellValue("B$rowNo", $dataVal['department_name']);
				$sheet->setCellValue("C$rowNo", $dataVal['project_title']);
				$sheet->setCellValue("D$rowNo", $dataVal['cost']);
				$sheet->setCellValue("E$rowNo", $dataVal['costSin']);
				$sheet->setCellValue("F$rowNo", $dataVal['departmentCostAmnt']);
				$sheet->setCellValue("G$rowNo", $dataVal['totalCostPPP']);
				$sheet->setCellValue("H$rowNo", $dataVal['totalCostForAmrut']);
				$sheet->setCellValue("I$rowNo", $dataVal['totalCostForMandir']);
				$sheet->setCellValue("J$rowNo", $dataVal['totalCostForCSR']);
				$sheet->setCellValue("K$rowNo", $dataVal['cs_pending']);
				$sheet->setCellValue("L$rowNo", $dataVal['mantri_pending']);
				$sheet->setCellValue("M$rowNo", $dataVal['sfc_pending']);
				$sheet->setCellValue("N$rowNo", $dataVal['dpr_pending']);
				$sheet->setCellValue("O$rowNo", $dataVal['tech_sanction_pending']);
				$sheet->setCellValue("P$rowNo", $dataVal['admin_sanction_pending']);
				$sheet->setCellValue("Q$rowNo", $dataVal['tender_successful_pending']);
				$sheet->setCellValue("R$rowNo", $dataVal['tech_eval_pending']);
				$sheet->setCellValue("S$rowNo", $dataVal['fin_eval_pending']);
				$sheet->setCellValue("T$rowNo", $dataVal['fin_sanction_pending']);
				$sheet->setCellValue("U$rowNo", $dataVal['loi_pending']);
				$sheet->setCellValue("V$rowNo", $dataVal['agreement_pending']);
				$sheet->setCellValue("W$rowNo", $dataVal['work_order_pending']);
				$sheet->setCellValue("X$rowNo", $dataVal['project_plan_pending']);
				$sheet->setCellValue("Y$rowNo", $dataVal['no_physical_progress']);
				$sheet->setCellValue("Z$rowNo", $dataVal['physical_progress_pending']);
				
			}
		} else {
			
			$sheet->mergeCells('A2:Z2');
			$sheet->setCellValue("A2", 'Data not found');
		}

		
		$styleArray = [
			'borders' => [
				'allBorders' => [
					'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
					'color' => ['argb' => '000000'],
				],
			],
		];
		$spreadsheet->getActiveSheet()->getStyle("A1:Z$rowNo")->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle("A1:Z$rowNo")->getAlignment()
			->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		$style_cell = [
		   'alignment' => [
			   'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
			   'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
		   ]
		];
		$spreadsheet->getActiveSheet()->getStyle("A1:Z$rowNo")->applyFromArray($style_cell);

		foreach ($columArr as $col) {
			$spreadsheet->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
		}

		$fileName = "aa_tender_work_order_status_report_project_wise" . date('d_M_Y') . ".xlsx";
		$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
		ob_end_clean();
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');

		
	}

	
	
	
		
		
	public function DepartmentWiseProjectSummaryReport()
    {
		
		$data = array();
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge($this->session->userdata('cv_user_id'),'','','','department');
		
		
		$dpt_ids = "";
		$dpt_ids_arr = array_column($user_pro_list, 'project_department_id');
		$dpt_ids = implode(",",$dpt_ids_arr);
		if($dpt_ids != ''){
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
	
		$data['html'] = $this->AjaxDepartmentWiseProjectSummaryReport('no_json');
		$this->load->view('reports/DepartmentWiseProjectSummaryReport', $data);
		
		
	}
	
	
	
	public function AjaxDepartmentWiseProjectSummaryReport($return_type = 'json_html')
	{
		$userID         = $this->session->userdata('cv_user_id');
		$dpt_id         = $this->input->post('dpt_id');
		$main_project_id= $this->input->post('project_id');
		$type = !empty($_POST['dep_type']) ? trim($_POST['dep_type']) : 'department';

		//print_r($main_project_id);
		
		if(!empty($dpt_id)){
			$dpt_ids = implode(",", $dpt_id);
		}else{	
			$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge(
				$userID, '', $main_project_id, '', $type
			);

			$dpt_ids_arr = ($type == 'department')
				? array_column($user_pro_list, 'project_department_id')
				: array_column($user_pro_list, 'executing_agency_id');
		
			$dpt_ids = implode(",", $dpt_ids_arr);
			
		}
		
		$QrCond = $dpt_id ? " AND agency_id IN($dpt_ids)" : "";
		
		

		$data['list_type']     = 'dpt_data';
		$data['dpt_pro_list']  = [];

		// Get department list
		$dptList = $this->CustomMdl->rawQueryObject("
			SELECT agency_id, agency_name, agency_sort_name 
			FROM tbl_agency 
			WHERE agency_status=1 AND agency_role_id=4 $QrCond
		");

		if (!empty($dptList)) {
			foreach ($dptList as $dpt) {
				$this->db->select("
					p.project_id, p.project_title, p.project_department_id,
					p.mantri_sanctioned_amount AS totalCost,
					p.division_committee_sanctioned_amount, p.cs_sanctioned_amount, p.proposed_tentative_cost, p.sfc_efc_psc_sanctioned_amount, p.dpr_amount, p.technical_sanction_amount,
					p.administrative_sanction, p.tender_successful, p.administrative_sanction_amount,p.tender_financial_sanction_amount,
					p.project_start_date, p.project_completion_date,p.loi_date,p.loi_issued, p.agreement_date,p.agreement_signed, p.work_order_issued_date, p.work_order_issued,
					p.physical_progress, d.district_name, a.agency_name, dp.agency_name as dep_name,
					IFNULL(SUM(dm.donar_amount_donated),0) AS donar_amount
				");
				$this->db->from("tbl_user_project up");
				$this->db->join("tbl_project p", "p.project_id = up.project_id");
				
				$this->db->join("tbl_agency dp", "dp.agency_id = p.project_department_id", "left");
			
				$this->db->join("tbl_agency a", "a.agency_id = p.executing_agency_id", "left");
				
				
				$this->db->join("tbl_districts d", "d.id = p.project_districts_id", "left");
				$this->db->join("tbl_project_donar_agency_mapping dm", "dm.project_id = p.project_id", "left");
				$this->db->where("up.user_id", $userID);
				$this->db->where("up.allowed_status", 1);
				if ($userID != 1) $this->db->where("p.project_status", 1);
				
				if ($dpt->agency_id){ 
					if($type=='department'){
						$this->db->where("p.project_department_id", $dpt->agency_id);
					}else{
						$this->db->where("p.executing_agency_id", $dpt->agency_id);
					}
				}
				
				if (!empty($main_project_id) && is_array($main_project_id)){
					$this->db->where_in("p.project_id", $main_project_id);
				}else if(!empty($main_project_id) && !is_array($main_project_id)){
					$this->db->where("p.project_id", $main_project_id);
				}
					
				$this->db->order_by("p.project_title");
				
				$this->db->group_by("p.project_id");

				$projects = $this->db->get()->result();

				foreach ($projects as $prj) {
					$duration = (!empty($prj->project_start_date) && !empty($prj->project_completion_date))
						? $this->getDurationBetweenDates($prj->project_start_date, $prj->project_completion_date)['total_days'] . " Days"
						: "NA";
						
					


					$this->db->select("call.*");
					$this->db->from("tbl_project_add_new_call call");
					$this->db->where("call.project_id", $prj->project_id);
					$this->db->order_by("call.id",'DESC');
					$latestCall = $this->db->get()->result();
					$lastCall = 'Failed';
					if(!empty($latestCall)){
						$index = $latestCall[0]->tender_successful;
						if($index==1){
							$lastCall = 'Failed';
						}else if($index==2){
							$lastCall = 'In Progress';
						}
					}
					
						
					$filters = [
						'user_id'        => $userID,
						'department_id'  => $dpt->agency_id,
						'type'           => $type,
						'main_project_id'=> $prj->project_id,
					];	
						
					$pendingData = $this->getPendingCountsProjectWise($filters);

			$costData            = $this->getTotalCost($filters);
			$departmentCostAmnt  = $this->getDepartmentCost($dpt->agency_id,$prj->project_id);
			$totalCostForPPP     = $this->getSpecialFund($filters, 'Public Private Partnership');
			$totalCostForMandir  = $this->getSpecialFund($filters, 'Mandir Fund');
			$totalCostForAmrut   = $this->getSpecialFund($filters, 'Amrut');
			$totalCostForCSR     = $this->getSpecialFund($filters, 'CSR Fund');	

			$progressArr = $this->projectPhysicalProgressNew($prj->project_id, ['department_id'=> [$dpt->agency_id], 'start_date' => $prj->project_start_date, 'end_date' => $prj->project_completion_date]);			
					

					$data['dpt_pro_list'][] = [
						'department_id'   	=> $dpt->agency_id,
						'department_name' 	=> $prj->dep_name,
						'agency_name'     	=> $prj->agency_name,
						'district_name'   	=> $prj->district_name,
						'project_title'   	=> $prj->project_title,
						'project_id'   		=> $prj->project_id,
						'totalCostTc'    	=> $this->formatINRToShortForm($prj->proposed_tentative_cost),
						'administrative_sanction' => $prj->administrative_sanction,
						'division_pending' 	=> $pendingData['division_pending'],
						'division_cost'     	=> $this->formatINRToShortForm($prj->division_committee_sanctioned_amount),
						'cs_pending' 		=> $pendingData['cs_pending'],
						'costCs'         	=> $this->formatINRToShortForm($prj->cs_sanctioned_amount),
						'mantri_pending'	=> $pendingData['mantri_pending'],
						'mantri_cost'		=> $this->formatINRToShortForm($prj->totalCost),
						'sfc_pending'	=> $pendingData['sfc_pending'],
						'sfc_amount'	=> $this->formatINRToShortForm($prj->sfc_efc_psc_sanctioned_amount),
						'dpr_pending'	=> $pendingData['dpr_pending'],
						'dpr_amount'	=> $this->formatINRToShortForm($prj->dpr_amount),
						'tech_sanction_pending'	=> $pendingData['tech_sanction_pending'],
						'technical_sanction_amount'	=> $this->formatINRToShortForm($prj->technical_sanction_amount),
						'admin_sanction_pending'	=> $pendingData['admin_sanction_pending'],
						'administrative_sanction_amount'	=> $this->formatINRToShortForm($prj->administrative_sanction_amount),
						'tender_successful_pending'	=> $pendingData['tender_successful_pending'],
						'latest_call'	=> $lastCall,
						'tech_eval_pending'	=> $pendingData['tech_eval_pending'],
						'fin_eval_pending'	=> $pendingData['fin_eval_pending'],
						'fin_sanction_pending'	=> $pendingData['fin_sanction_pending'],
						'tender_financial_sanction_amount'	=> $this->formatINRToShortForm($prj->tender_financial_sanction_amount),
						'loi_pending'	=> $pendingData['loi_pending'],
						
						'loi_date'	=> $prj->loi_date,
						'days_loi'	=> ($prj->loi_issued==1)?  $this->getDurationBetweenDates($prj->loi_date,date('Y-m-d'))['total_days']:'',
						
						'agreement_pending'	=> $pendingData['agreement_pending'],
						'agreement_date'       => $prj->agreement_date,
						
						'days_agreement_date'	=> ($prj->agreement_signed==1)?$this->getDurationBetweenDates($prj->agreement_date,date('Y-m-d'))['total_days']:'',
						
						'work_order_pending'	=> $pendingData['work_order_pending'],
						'work_order_issued_date'       => $prj->work_order_issued_date,
						'days_order_date'	=> ($prj->work_order_issued==1)?$this->getDurationBetweenDates($prj->work_order_issued_date,date('Y-m-d'))['total_days']:'',
						'project_start_date'      => $prj->project_start_date,
						'project_completion_date'=> $prj->project_completion_date,
						'duration'       => $duration,
						'tender_successful'       => $prj->tender_successful,
						
						'physical_progress'       => !empty($progressArr['actualProgress'])?$progressArr['actualProgress']:'',
						'physical_progress_expected'       => !empty($progressArr['requiredPercentage'])?$progressArr['requiredPercentage']:'',
						
						'costSin'             => $this->formatINRToShortForm($costData['csSanctionedAmount']),
						'departmentCostAmnt'  => $this->formatINRToShortForm($departmentCostAmnt),
						'totalCostPPP'        => $this->formatINRToShortForm($totalCostForPPP),
						'totalCostForCSR'  => $this->formatINRToShortForm($totalCostForCSR),
						'totalCostForAmrut'  => $this->formatINRToShortForm($totalCostForAmrut),
						'totalCostForMandir'  => $this->formatINRToShortForm($totalCostForMandir),
						
						'donar_amount_donated' => $prj->donar_amount,
						
					];
				}
			}
		}

		// Final response
		$final['html'] = $this->load->view('reports/ajax/AjaxDepartmentWiseProjectSummaryReport', $data, true);
		if ($return_type == 'json_html') {
			echo json_encode($final); exit;
		}
		return $final['html'];
	}
	
	
	public function PdfDepartmentWiseProjectSummaryReport($return_type = 'json_html')
	{
		
		include_once(FCPATH . 'vendor/mpdf/lib/autoload.php');
		$mpdf = new \Mpdf\Mpdf([
			'mode' => 'landscape', // Set orientation to landscape
			'format' => 'A4-L' ,  // Set the page format to A4 landscape,
			'margin_left'=> 1,
			'margin_right'=> 1,
			'margin_top'=> 25,
			'margin_bottom'=> 3,
		]);
		$data=array();
		$filename = 'project_status_wise_summary_'.date('d_M_Y');
		$data['headTitle'] = 'Project Status Wise Summary';
		
		$userID         = $this->session->userdata('cv_user_id');
		$dpt_id         = $this->input->get('dpt_id');
		$main_project_id= $this->input->get('project_id');
		$type = !empty($_GET['dep_type']) ? trim($_GET['dep_type']) : 'department';
		if(!empty($main_project_id)){
		$main_project_id = explode(",",$main_project_id);
		}
		
		if(!empty($dpt_id)){
			$dpt_ids = $dpt_id;
		}else{	
			$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge(
				$userID, '', $main_project_id, '', $type
			);

			$dpt_ids_arr = ($type == 'department')
				? array_column($user_pro_list, 'project_department_id')
				: array_column($user_pro_list, 'executing_agency_id');
		
			$dpt_ids = implode(",", $dpt_ids_arr);
			
		}
		
		$QrCond = $dpt_id ? " AND agency_id IN($dpt_ids)" : "";
		
		

		$data['list_type']     = 'dpt_data';
		$data['dpt_pro_list']  = [];

		// Get department list
		$dptList = $this->CustomMdl->rawQueryObject("
			SELECT agency_id, agency_name, agency_sort_name 
			FROM tbl_agency 
			WHERE agency_status=1 AND agency_role_id=4 $QrCond
		");

		if (!empty($dptList)) {
			foreach ($dptList as $dpt) {
				$this->db->select("
					p.project_id, p.project_title, p.project_department_id,
					p.mantri_sanctioned_amount AS totalCost,
					p.cs_sanctioned_amount, p.proposed_tentative_cost, p.sfc_efc_psc_sanctioned_amount, p.dpr_amount, p.technical_sanction_amount,
					p.administrative_sanction, p.tender_successful, p.administrative_sanction_amount,p.tender_financial_sanction_amount,
					p.project_start_date, p.project_completion_date,p.loi_date,p.loi_issued, p.agreement_date,p.agreement_signed, p.work_order_issued_date, p.work_order_issued,
					p.physical_progress, d.district_name, a.agency_name, dp.agency_name as dep_name,
					IFNULL(SUM(dm.donar_amount_donated),0) AS donar_amount
				");
				$this->db->from("tbl_user_project up");
				$this->db->join("tbl_project p", "p.project_id = up.project_id");
				$this->db->join("tbl_agency dp", "dp.agency_id = p.project_department_id", "left");
			
				$this->db->join("tbl_agency a", "a.agency_id = p.executing_agency_id", "left");
				
				$this->db->join("tbl_districts d", "d.id = p.project_districts_id", "left");
				$this->db->join("tbl_project_donar_agency_mapping dm", "dm.project_id = p.project_id", "left");
				$this->db->where("up.user_id", $userID);
				$this->db->where("up.allowed_status", 1);
				if ($userID != 1) $this->db->where("p.project_status", 1);
				
				if ($dpt->agency_id){ 
					if($type=='department'){
						$this->db->where("p.project_department_id", $dpt->agency_id);
					}else{
						$this->db->where("p.executing_agency_id", $dpt->agency_id);
					}
				}
				
				if (!empty($main_project_id) && is_array($main_project_id)){
					$this->db->where_in("p.project_id", $main_project_id);
				}else if(!empty($main_project_id) && !is_array($main_project_id)){
					$this->db->where("p.project_id", $main_project_id);
				}
					
					
				$this->db->group_by("p.project_id");

				$projects = $this->db->get()->result();

				foreach ($projects as $prj) {
					$duration = (!empty($prj->project_start_date) && !empty($prj->project_completion_date))
						? $this->getDurationBetweenDates($prj->project_start_date, $prj->project_completion_date)['total_days'] . " Days"
						: "NA";
						
					


					$this->db->select("call.*");
					$this->db->from("tbl_project_add_new_call call");
					$this->db->where("call.project_id", $prj->project_id);
					$this->db->order_by("call.id",'DESC');
					$latestCall = $this->db->get()->result();
					$lastCall = 'Failed';
					if(!empty($latestCall)){
						$index = $latestCall[0]->tender_successful;
						if($index==1){
							$lastCall = 'Failed';
						}else if($index==2){
							$lastCall = 'In Progress';
						}
					}
					
						
					$filters = [
						'user_id'        => $userID,
						'department_id'  => $dpt->agency_id,
						'type'           => $type,
						'main_project_id'=> $prj->project_id,
					];	
						
					$pendingData = $this->getPendingCountsProjectWise($filters);

			$costData            = $this->getTotalCost($filters);
			$departmentCostAmnt  = $this->getDepartmentCost($dpt->agency_id,$prj->project_id);
			$totalCostForPPP     = $this->getSpecialFund($filters, 'Public Private Partnership');
			$totalCostForMandir  = $this->getSpecialFund($filters, 'Mandir Fund');
			$totalCostForAmrut   = $this->getSpecialFund($filters, 'Amrut');
			$totalCostForCSR     = $this->getSpecialFund($filters, 'CSR Fund');	

			$progressArr = $this->projectPhysicalProgressNew($prj->project_id, ['department_id'=> [$dpt->agency_id], 'start_date' => $prj->project_start_date, 'end_date' => $prj->project_completion_date]);			
					

					$data['dpt_pro_list'][] = [
						'department_id'   	=> $dpt->agency_id,
						'department_name' 	=> $prj->dep_name,
						'agency_name'     	=> $prj->agency_name,
						'district_name'   	=> $prj->district_name,
						'project_title'   	=> $prj->project_title,
						'project_id'   		=> $prj->project_id,
						'totalCostTc'    	=> $this->formatINRToShortForm($prj->proposed_tentative_cost),
						'administrative_sanction' => $prj->administrative_sanction,
						'cs_pending' 		=> $pendingData['cs_pending'],
						'costCs'         	=> $this->formatINRToShortForm($prj->cs_sanctioned_amount),
						'mantri_pending'	=> $pendingData['mantri_pending'],
						'mantri_cost'		=> $this->formatINRToShortForm($prj->totalCost),
						'sfc_pending'	=> $pendingData['sfc_pending'],
						'sfc_amount'	=> $this->formatINRToShortForm($prj->sfc_efc_psc_sanctioned_amount),
						'dpr_pending'	=> $pendingData['dpr_pending'],
						'dpr_amount'	=> $this->formatINRToShortForm($prj->dpr_amount),
						'tech_sanction_pending'	=> $pendingData['tech_sanction_pending'],
						'technical_sanction_amount'	=> $this->formatINRToShortForm($prj->technical_sanction_amount),
						'admin_sanction_pending'	=> $pendingData['admin_sanction_pending'],
						'administrative_sanction_amount'	=> $this->formatINRToShortForm($prj->administrative_sanction_amount),
						'tender_successful_pending'	=> $pendingData['tender_successful_pending'],
						'latest_call'	=> $lastCall,
						'tech_eval_pending'	=> $pendingData['tech_eval_pending'],
						'fin_eval_pending'	=> $pendingData['fin_eval_pending'],
						'fin_sanction_pending'	=> $pendingData['fin_sanction_pending'],
						'tender_financial_sanction_amount'	=> $this->formatINRToShortForm($prj->tender_financial_sanction_amount),
						'loi_pending'	=> $pendingData['loi_pending'],
						
						'loi_date'	=> $prj->loi_date,
						'days_loi'	=> ($prj->loi_issued==1)?  $this->getDurationBetweenDates($prj->loi_date,date('Y-m-d'))['total_days']:'',
						
						'agreement_pending'	=> $pendingData['agreement_pending'],
						'agreement_date'       => $prj->agreement_date,
						
						'days_agreement_date'	=> ($prj->agreement_signed==1)?$this->getDurationBetweenDates($prj->agreement_date,date('Y-m-d'))['total_days']:'',
						
						'work_order_pending'	=> $pendingData['work_order_pending'],
						'work_order_issued_date'       => $prj->work_order_issued_date,
						'days_order_date'	=> ($prj->work_order_issued==1)?$this->getDurationBetweenDates($prj->work_order_issued_date,date('Y-m-d'))['total_days']:'',
						'project_start_date'      => $prj->project_start_date,
						'project_completion_date'=> $prj->project_completion_date,
						'duration'       => $duration,
						'tender_successful'       => $prj->tender_successful,
						
						'physical_progress'       => !empty($progressArr['actualProgress'])?$progressArr['actualProgress']:'',
						'physical_progress_expected'       => !empty($progressArr['requiredPercentage'])?$progressArr['requiredPercentage']:'',
						
						'costSin'             => $this->formatINRToShortForm($costData['csSanctionedAmount']),
						'departmentCostAmnt'  => $this->formatINRToShortForm($departmentCostAmnt),
						'totalCostPPP'        => $this->formatINRToShortForm($totalCostForPPP),
						'totalCostForCSR'  => $this->formatINRToShortForm($totalCostForCSR),
						'totalCostForAmrut'  => $this->formatINRToShortForm($totalCostForAmrut),
						'totalCostForMandir'  => $this->formatINRToShortForm($totalCostForMandir),
						
						'donar_amount_donated' => $prj->donar_amount,
						
					];
				}
			}
		}

		
		$html = $this->load->view('reports/PdfDepartmentWiseProjectSummaryReport',$data, true);
		$headerpdf=$this->load->view('reports/pdf_header',$data, true);
		$mpdf->SetHTMLHeader($headerpdf);
		$mpdf->WriteHTML($html);
		$mpdf->Output($filename.'.pdf','D');
	}
	
	
	
	public function DepartmentWiseProjectSummaryReportExcel($return_type = 'json_html')
{
    /*
     * ------------------------------------------------------------
     * 1. GET FILTER VALUES
     * ------------------------------------------------------------
     */

    $userID = (int) $this->session->userdata('cv_user_id');

    $dpt_id = $this->input->get('dpt_id', true);
    $main_project_id = $this->input->get('project_id', true);
    $type = $this->input->get('dep_type', true);

    /*
     * Only permitted values are allowed.
     */
    $type = in_array($type, ['department', 'agency'], true)
        ? $type
        : 'department';

    /*
     * Normalize department/agency IDs.
     * Supports:
     * dpt_id=1
     * dpt_id=1,2,3
     * dpt_id[]=1&dpt_id[]=2
     */
    $selectedDepartmentIds = [];

    if (!empty($dpt_id)) {
        $selectedDepartmentIds = is_array($dpt_id)
            ? $dpt_id
            : explode(',', $dpt_id);
    } else {
        /*
         * Get departments/agencies allowed for logged-in user.
         */
        $userProjectList = $this->CommonMdl->getUsersProjectWithDepOrAge(
            $userID,
            '',
            $main_project_id,
            '',
            $type
        );

        if (!empty($userProjectList)) {
            $selectedDepartmentIds = ($type === 'department')
                ? array_column($userProjectList, 'project_department_id')
                : array_column($userProjectList, 'executing_agency_id');
        }
    }

    /*
     * Convert every ID to integer and remove invalid/duplicate IDs.
     */
    $selectedDepartmentIds = array_map(
        'intval',
        (array) $selectedDepartmentIds
    );

    $selectedDepartmentIds = array_values(
        array_unique(
            array_filter($selectedDepartmentIds)
        )
    );

    /*
     * Normalize project IDs.
     */
    $selectedProjectIds = [];

    if (!empty($main_project_id)) {
        $selectedProjectIds = is_array($main_project_id)
            ? $main_project_id
            : explode(',', $main_project_id);

        $selectedProjectIds = array_map(
            'intval',
            $selectedProjectIds
        );

        $selectedProjectIds = array_values(
            array_unique(
                array_filter($selectedProjectIds)
            )
        );
    }

    /*
     * ------------------------------------------------------------
     * 2. GET DEPARTMENT/AGENCY LIST
     * ------------------------------------------------------------
     */

    $this->db->select(
        'agency_id, agency_name, agency_sort_name'
    );

    $this->db->from('tbl_agency');
    $this->db->where('agency_status', 1);
    $this->db->where('agency_role_id', 4);

    if (!empty($selectedDepartmentIds)) {
        $this->db->where_in(
            'agency_id',
            $selectedDepartmentIds
        );
    } else {
        /*
         * If user has no allowed department/agency,
         * do not return all departments accidentally.
         */
        $this->db->where('agency_id', 0);
    }

    $this->db->order_by('agency_name', 'ASC');

    $dptList = $this->db->get()->result();

    /*
     * ------------------------------------------------------------
     * 3. LOAD PHP SPREADSHEET
     * ------------------------------------------------------------
     */

    include_once(FCPATH . 'vendor/excel/autoload.php');

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();

    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Project Report');

    /*
     * ------------------------------------------------------------
     * 4. EXCEL HEADERS
     * Exact same sequence as HTML table.
     * Total columns: 37, A to AK
     * ------------------------------------------------------------
     */

    $simhasthaHeading = $this->lang->line(
        'simhasth_committee_approval'
    );

    $csCommitteeHeading = $this->lang->line(
        'cs_committee_approval'
    );

    $mantriParishadHeading = $this->lang->line(
        'mantri_parishad_approval'
    );

    $sfcHeading = $this->lang->line(
        'sfc_efc_psc_approvals'
    );

    /*
     * Fallback headings if language key does not return a value.
     */
    if (
        empty($simhasthaHeading) ||
        $simhasthaHeading === 'simhasth_committee_approval'
    ) {
        $simhasthaHeading = 'Simhastha Committee Approval';
    }

    if (
        empty($csCommitteeHeading) ||
        $csCommitteeHeading === 'cs_committee_approval'
    ) {
        $csCommitteeHeading = 'CS Committee Approval';
    }

    if (
        empty($mantriParishadHeading) ||
        $mantriParishadHeading === 'mantri_parishad_approval'
    ) {
        $mantriParishadHeading = 'Mantri Parishad Approval';
    }

    if (
        empty($sfcHeading) ||
        $sfcHeading === 'sfc_efc_psc_approvals'
    ) {
        $sfcHeading = 'SFC/EFC/PSC Approval';
    }

    $headers = [
        'A1'  => 'S No.',
        'B1'  => 'Name of Department',
        'C1'  => 'Name Of Agency',
        'D1'  => 'District',
        'E1'  => 'Name Of Project',
        'F1'  => 'Project Id',
        'G1'  => 'Cost (Cr)',

        'H1'  => $simhasthaHeading . ' Status',
        'I1'  => $simhasthaHeading . ' Cost (Cr)',

        'J1'  => $csCommitteeHeading . ' Status',
        'K1'  => $csCommitteeHeading . ' Cost (Cr)',

        'L1'  => $mantriParishadHeading . ' Status',
        'M1'  => $mantriParishadHeading . ' Cost (Cr)',

        'N1'  => $sfcHeading . ' Status',
        'O1'  => $sfcHeading . ' Cost (Cr)',

        'P1'  => 'DPR Status',
        'Q1'  => 'DPR Cost (Cr)',
        'R1'  => 'Tender Published',
        'S1'  => 'Latest Tender Call',
        'T1'  => 'Technical Evaluation Status',
        'U1'  => 'Financial Evaluation Status',
        'V1'  => 'Financial Sanction Status',
        'W1'  => 'Financial Sanction Cost (Cr)',
        'X1'  => 'LOI Status',
        'Y1'  => 'LOI Date',
        'Z1'  => 'Days Since LOI',
        'AA1' => 'Agreement Status',
        'AB1' => 'Agreement Date',
        'AC1' => 'Days Since Agreement',
        'AD1' => 'Work Order Status',
        'AE1' => 'Work Order Date',
        'AF1' => 'Days Since Work Order',
        'AG1' => 'Start Date',
        'AH1' => 'End Date',
        'AI1' => 'Days',
        'AJ1' => 'Physical Progress (Actual)',
        'AK1' => 'Physical Progress (Expected)',
    ];

    foreach ($headers as $cell => $heading) {
        $sheet->setCellValue($cell, $heading);
    }

    /*
     * ------------------------------------------------------------
     * 5. HEADER STYLE
     * ------------------------------------------------------------
     */

    $headerStyle = [
        'font' => [
            'bold' => true,
            'color' => [
                'argb' => 'FF000000',
            ],
        ],
        'fill' => [
            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
            'startColor' => [
                'argb' => 'FFF5CAAC',
            ],
        ],
        'alignment' => [
            'horizontal' =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            'vertical' =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            'wrapText' => true,
        ],
        'borders' => [
            'allBorders' => [
                'borderStyle' =>
                    \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                'color' => [
                    'argb' => 'FF000000',
                ],
            ],
        ],
    ];

    $sheet->getStyle('A1:AK1')
        ->applyFromArray($headerStyle);

    $sheet->getRowDimension(1)
        ->setRowHeight(50);

    /*
     * Freeze first row.
     */
    $sheet->freezePane('A2');

    /*
     * Enable filters.
     */
    $sheet->setAutoFilter('A1:AK1');

    /*
     * ------------------------------------------------------------
     * 6. PROJECT DATA
     * ------------------------------------------------------------
     */

    $rowNo = 1;
    $serialNo = 0;

    if (!empty($dptList)) {
        foreach ($dptList as $dpt) {
            $this->db->select("
                p.project_id,
                p.project_title,
                p.project_department_id,
                p.executing_agency_id,

                p.mantri_sanctioned_amount AS totalCost,
                p.cs_sanctioned_amount,
                p.proposed_tentative_cost,
                p.sfc_efc_psc_sanctioned_amount,
                p.dpr_amount,
                p.technical_sanction_amount,
                p.administrative_sanction,
                p.administrative_sanction_amount,
                p.tender_successful,
                p.tender_financial_sanction_amount,

                p.project_start_date,
                p.project_completion_date,

                p.loi_date,
                p.loi_issued,

                p.agreement_date,
                p.agreement_signed,

                p.work_order_issued_date,
                p.work_order_issued,

                p.physical_progress,

                d.district_name,
                a.agency_name,
                dp.agency_name AS dep_name,

                IFNULL(
                    SUM(dm.donar_amount_donated),
                    0
                ) AS donar_amount
            ");

            $this->db->from('tbl_user_project up');

            $this->db->join(
                'tbl_project p',
                'p.project_id = up.project_id'
            );

            $this->db->join(
                'tbl_agency dp',
                'dp.agency_id = p.project_department_id',
                'left'
            );

            $this->db->join(
                'tbl_agency a',
                'a.agency_id = p.executing_agency_id',
                'left'
            );

            $this->db->join(
                'tbl_districts d',
                'd.id = p.project_districts_id',
                'left'
            );

            $this->db->join(
                'tbl_project_donar_agency_mapping dm',
                'dm.project_id = p.project_id',
                'left'
            );

            $this->db->where(
                'up.user_id',
                $userID
            );

            $this->db->where(
                'up.allowed_status',
                1
            );

            if ($userID !== 1) {
                $this->db->where(
                    'p.project_status',
                    1
                );
            }

            if (!empty($dpt->agency_id)) {
                if ($type === 'department') {
                    $this->db->where(
                        'p.project_department_id',
                        (int) $dpt->agency_id
                    );
                } else {
                    $this->db->where(
                        'p.executing_agency_id',
                        (int) $dpt->agency_id
                    );
                }
            }

            if (!empty($selectedProjectIds)) {
                $this->db->where_in(
                    'p.project_id',
                    $selectedProjectIds
                );
            }

            $this->db->group_by('p.project_id');
            $this->db->order_by('p.project_title', 'ASC');

            $projects = $this->db->get()->result();

            if (empty($projects)) {
                continue;
            }

            foreach ($projects as $prj) {
                /*
                 * ------------------------------------------------
                 * PROJECT DURATION
                 * ------------------------------------------------
                 */

                $duration = 'NA';

                if (
                    !empty($prj->project_start_date) &&
                    $prj->project_start_date !== '0000-00-00' &&
                    !empty($prj->project_completion_date) &&
                    $prj->project_completion_date !== '0000-00-00'
                ) {
                    $durationData = $this->getDurationBetweenDates(
                        $prj->project_start_date,
                        $prj->project_completion_date
                    );

                    $duration = isset($durationData['total_days'])
                        ? $durationData['total_days'] . ' Days'
                        : 'NA';
                }

                /*
                 * ------------------------------------------------
                 * GET LATEST TENDER CALL
                 * ------------------------------------------------
                 */

                $this->db->select(
                    'call.id, call.tender_successful'
                );

                $this->db->from(
                    'tbl_project_add_new_call call'
                );

                $this->db->where(
                    'call.project_id',
                    (int) $prj->project_id
                );

                $this->db->order_by(
                    'call.id',
                    'DESC'
                );

                $this->db->limit(1);

                $latestCall = $this->db->get()->row();

                $lastCall = 'Failed';

                if (!empty($latestCall)) {
                    if ((int) $latestCall->tender_successful === 1) {
                        $lastCall = 'Failed';
                    } elseif (
                        (int) $latestCall->tender_successful === 2
                    ) {
                        $lastCall = 'In Progress';
                    } elseif (
                        (int) $latestCall->tender_successful === 3
                    ) {
                        $lastCall = 'Successful';
                    }
                }

                /*
                 * ------------------------------------------------
                 * COMMON FILTERS
                 * ------------------------------------------------
                 */

                $filters = [
                    'user_id' => $userID,
                    'department_id' => (int) $dpt->agency_id,
                    'type' => $type,
                    'main_project_id' => (int) $prj->project_id,
                ];

                $pendingData = $this->getPendingCountsProjectWise(
                    $filters
                );

                $costData = $this->getTotalCost(
                    $filters
                );

                /*
                 * Ensure methods always return arrays.
                 */
                $pendingData = is_array($pendingData)
                    ? $pendingData
                    : [];

                $costData = is_array($costData)
                    ? $costData
                    : [];

                /*
                 * ------------------------------------------------
                 * PHYSICAL PROGRESS
                 * ------------------------------------------------
                 */

                $progressArr = $this->projectPhysicalProgressNew(
                    $prj->project_id,
                    [
                        'department_id' => [
                            (int) $dpt->agency_id
                        ],
                        'start_date' =>
                            $prj->project_start_date,
                        'end_date' =>
                            $prj->project_completion_date,
                    ]
                );

                $progressArr = is_array($progressArr)
                    ? $progressArr
                    : [];

                /*
                 * ------------------------------------------------
                 * FORMAT COST VALUES
                 * ------------------------------------------------
                 */

                $tentativeAmount = $this->formatINRToShortForm(
                    $prj->proposed_tentative_cost
                );

                $tentativeAmount = !empty($tentativeAmount)
                    ? $tentativeAmount
                    : '';

                /*
                 * Simhastha Committee Approval Cost.
                 *
                 * First preference:
                 * simhasthaSanctionedAmount
                 *
                 * Fallback:
                 * csSanctionedAmount
                 */
                $simhasthaRawAmount =
                    $costData['simhasthaSanctionedAmount']
                    ?? $costData['csSanctionedAmount']
                    ?? 0;

                $simhasthaCostAmount =
                    $this->formatINRToShortForm(
                        $simhasthaRawAmount
                    );

                $simhasthaCostAmount =
                    !empty($simhasthaCostAmount)
                    ? $simhasthaCostAmount
                    : '';

                $csSanctionAmount =
                    $this->formatINRToShortForm(
                        $prj->cs_sanctioned_amount
                    );

                $csSanctionAmount =
                    !empty($csSanctionAmount)
                    ? $csSanctionAmount
                    : '';

                $mantriSanctionAmount =
                    $this->formatINRToShortForm(
                        $prj->totalCost
                    );

                $mantriSanctionAmount =
                    !empty($mantriSanctionAmount)
                    ? $mantriSanctionAmount
                    : '';

                $sfcSanctionAmount =
                    $this->formatINRToShortForm(
                        $prj->sfc_efc_psc_sanctioned_amount
                    );

                $sfcSanctionAmount =
                    !empty($sfcSanctionAmount)
                    ? $sfcSanctionAmount
                    : '';

                $dprAmount =
                    $this->formatINRToShortForm(
                        $prj->dpr_amount
                    );

                $dprAmount =
                    !empty($dprAmount)
                    ? $dprAmount
                    : '';

                $financialSanctionAmount =
                    $this->formatINRToShortForm(
                        $prj->tender_financial_sanction_amount
                    );

                $financialSanctionAmount =
                    !empty($financialSanctionAmount)
                    ? $financialSanctionAmount
                    : '';

                /*
                 * ------------------------------------------------
                 * DAYS SINCE LOI
                 * ------------------------------------------------
                 */

                $sinceLoi = '';

                if (
                    (int) $prj->loi_issued === 1 &&
                    !empty($prj->loi_date) &&
                    $prj->loi_date !== '0000-00-00'
                ) {
                    $loiDuration = $this->getDurationBetweenDates(
                        $prj->loi_date,
                        date('Y-m-d')
                    );

                    $sinceLoi = isset($loiDuration['total_days'])
                        ? $loiDuration['total_days']
                        : '';
                }

                /*
                 * ------------------------------------------------
                 * DAYS SINCE AGREEMENT
                 * ------------------------------------------------
                 */

                $sinceAgreement = '';

                if (
                    (int) $prj->agreement_signed === 1 &&
                    !empty($prj->agreement_date) &&
                    $prj->agreement_date !== '0000-00-00'
                ) {
                    $agreementDuration =
                        $this->getDurationBetweenDates(
                            $prj->agreement_date,
                            date('Y-m-d')
                        );

                    $sinceAgreement =
                        isset($agreementDuration['total_days'])
                        ? $agreementDuration['total_days']
                        : '';
                }

                /*
                 * ------------------------------------------------
                 * DAYS SINCE WORK ORDER
                 * ------------------------------------------------
                 */

                $sinceOrder = '';

                if (
                    (int) $prj->work_order_issued === 1 &&
                    !empty($prj->work_order_issued_date) &&
                    $prj->work_order_issued_date !== '0000-00-00'
                ) {
                    $workOrderDuration =
                        $this->getDurationBetweenDates(
                            $prj->work_order_issued_date,
                            date('Y-m-d')
                        );

                    $sinceOrder =
                        isset($workOrderDuration['total_days'])
                        ? $workOrderDuration['total_days']
                        : '';
                }

                /*
                 * ------------------------------------------------
                 * WRITE EXCEL ROW
                 * ------------------------------------------------
                 */

                $rowNo++;
                $serialNo++;

                $sheet->setCellValue(
                    "A{$rowNo}",
                    $serialNo
                );

                $sheet->setCellValue(
                    "B{$rowNo}",
                    $prj->dep_name ?? ''
                );

                $sheet->setCellValue(
                    "C{$rowNo}",
                    $prj->agency_name ?? ''
                );

                $sheet->setCellValue(
                    "D{$rowNo}",
                    $prj->district_name ?? ''
                );

                $sheet->setCellValue(
                    "E{$rowNo}",
                    $prj->project_title ?? ''
                );

                $sheet->setCellValueExplicit(
                    "F{$rowNo}",
                    (string) ($prj->project_id ?? ''),
                    \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                );

                $sheet->setCellValue(
                    "G{$rowNo}",
                    $tentativeAmount
                );

                /*
                 * Simhastha Committee Approval
                 */
                $sheet->setCellValue(
                    "H{$rowNo}",
                    $pendingData['simhastha_pending']
                    ?? $pendingData['simhasth_pending']
                    ?? ''
                );

                $sheet->setCellValue(
                    "I{$rowNo}",
                    $simhasthaCostAmount
                );

                /*
                 * CS Committee Approval
                 */
                $sheet->setCellValue(
                    "J{$rowNo}",
                    $pendingData['cs_pending'] ?? ''
                );

                $sheet->setCellValue(
                    "K{$rowNo}",
                    $csSanctionAmount
                );

                /*
                 * Mantri Parishad Approval
                 */
                $sheet->setCellValue(
                    "L{$rowNo}",
                    $pendingData['mantri_pending'] ?? ''
                );

                $sheet->setCellValue(
                    "M{$rowNo}",
                    $mantriSanctionAmount
                );

                /*
                 * SFC/EFC/PSC Approval
                 */
                $sheet->setCellValue(
                    "N{$rowNo}",
                    $pendingData['sfc_pending'] ?? ''
                );

                $sheet->setCellValue(
                    "O{$rowNo}",
                    $sfcSanctionAmount
                );

                /*
                 * DPR
                 */
                $sheet->setCellValue(
                    "P{$rowNo}",
                    $pendingData['dpr_pending'] ?? ''
                );

                $sheet->setCellValue(
                    "Q{$rowNo}",
                    $dprAmount
                );

                /*
                 * Tender
                 */
                $sheet->setCellValue(
                    "R{$rowNo}",
                    $pendingData[
                        'tender_successful_pending'
                    ] ?? ''
                );

                $sheet->setCellValue(
                    "S{$rowNo}",
                    $lastCall
                );

                /*
                 * Technical and Financial Evaluation
                 */
                $sheet->setCellValue(
                    "T{$rowNo}",
                    $pendingData['tech_eval_pending'] ?? ''
                );

                $sheet->setCellValue(
                    "U{$rowNo}",
                    $pendingData['fin_eval_pending'] ?? ''
                );

                /*
                 * Financial Sanction
                 */
                $sheet->setCellValue(
                    "V{$rowNo}",
                    $pendingData['fin_sanction_pending'] ?? ''
                );

                $sheet->setCellValue(
                    "W{$rowNo}",
                    $financialSanctionAmount
                );

                /*
                 * LOI
                 */
                $sheet->setCellValue(
                    "X{$rowNo}",
                    $pendingData['loi_pending'] ?? ''
                );

                $sheet->setCellValue(
                    "Y{$rowNo}",
                    (
                        !empty($prj->loi_date) &&
                        $prj->loi_date !== '0000-00-00'
                    )
                        ? $prj->loi_date
                        : ''
                );

                $sheet->setCellValue(
                    "Z{$rowNo}",
                    $sinceLoi
                );

                /*
                 * Agreement
                 */
                $sheet->setCellValue(
                    "AA{$rowNo}",
                    $pendingData['agreement_pending'] ?? ''
                );

                $sheet->setCellValue(
                    "AB{$rowNo}",
                    (
                        !empty($prj->agreement_date) &&
                        $prj->agreement_date !== '0000-00-00'
                    )
                        ? $prj->agreement_date
                        : ''
                );

                $sheet->setCellValue(
                    "AC{$rowNo}",
                    $sinceAgreement
                );

                /*
                 * Work Order
                 */
                $sheet->setCellValue(
                    "AD{$rowNo}",
                    $pendingData['work_order_pending'] ?? ''
                );

                $sheet->setCellValue(
                    "AE{$rowNo}",
                    (
                        !empty($prj->work_order_issued_date) &&
                        $prj->work_order_issued_date !== '0000-00-00'
                    )
                        ? $prj->work_order_issued_date
                        : ''
                );

                $sheet->setCellValue(
                    "AF{$rowNo}",
                    $sinceOrder
                );

                /*
                 * Project dates and duration
                 */
                $sheet->setCellValue(
                    "AG{$rowNo}",
                    (
                        !empty($prj->project_start_date) &&
                        $prj->project_start_date !== '0000-00-00'
                    )
                        ? $prj->project_start_date
                        : ''
                );

                $sheet->setCellValue(
                    "AH{$rowNo}",
                    (
                        !empty($prj->project_completion_date) &&
                        $prj->project_completion_date !== '0000-00-00'
                    )
                        ? $prj->project_completion_date
                        : ''
                );

                $sheet->setCellValue(
                    "AI{$rowNo}",
                    $duration
                );

                /*
                 * Physical Progress
                 */
                $sheet->setCellValue(
                    "AJ{$rowNo}",
                    $progressArr['actualProgress'] ?? ''
                );

                $sheet->setCellValue(
                    "AK{$rowNo}",
                    $progressArr['requiredPercentage'] ?? ''
                );
            }
        }
    }

    /*
     * ------------------------------------------------------------
     * 7. DATA NOT FOUND
     * ------------------------------------------------------------
     */

    if ($serialNo === 0) {
        $rowNo = 2;

        $sheet->mergeCells('A2:AK2');

        $sheet->setCellValue(
            'A2',
            'Data not found'
        );

        $sheet->getStyle('A2:AK2')
            ->getAlignment()
            ->setHorizontal(
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER
            )
            ->setVertical(
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
            );

        $sheet->getStyle('A2:AK2')
            ->getFont()
            ->setBold(true);

        $sheet->getRowDimension(2)
            ->setRowHeight(30);
    }

    /*
     * ------------------------------------------------------------
     * 8. COMPLETE SHEET STYLE
     * ------------------------------------------------------------
     */

    $dataStyle = [
        'borders' => [
            'allBorders' => [
                'borderStyle' =>
                    \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                'color' => [
                    'argb' => 'FF000000',
                ],
            ],
        ],
        'alignment' => [
            'horizontal' =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
            'vertical' =>
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            'wrapText' => true,
        ],
    ];

    if ($rowNo >= 2) {
        $sheet->getStyle("A2:AK{$rowNo}")
            ->applyFromArray($dataStyle);
    }

    /*
     * Center-align specific columns.
     */
    $centerColumns = [
        'A',
        'F',
        'H',
        'J',
        'L',
        'N',
        'P',
        'R',
        'S',
        'T',
        'U',
        'V',
        'X',
        'Z',
        'AA',
        'AC',
        'AD',
        'AF',
        'AI',
        'AJ',
        'AK',
    ];

    foreach ($centerColumns as $column) {
        $sheet->getStyle(
            "{$column}2:{$column}{$rowNo}"
        )->getAlignment()->setHorizontal(
            \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER
        );
    }

    /*
     * ------------------------------------------------------------
     * 9. COLUMN WIDTHS
     * ------------------------------------------------------------
     */

    for ($columnIndex = 1; $columnIndex <= 37; $columnIndex++) {
        $columnName =
            \PhpOffice\PhpSpreadsheet\Cell\Coordinate
                ::stringFromColumnIndex($columnIndex);

        $sheet->getColumnDimension($columnName)
            ->setAutoSize(true);
    }

    /*
     * Fixed widths for large text columns.
     */
    $sheet->getColumnDimension('B')
        ->setAutoSize(false);

    $sheet->getColumnDimension('B')
        ->setWidth(25);

    $sheet->getColumnDimension('C')
        ->setAutoSize(false);

    $sheet->getColumnDimension('C')
        ->setWidth(25);

    $sheet->getColumnDimension('D')
        ->setAutoSize(false);

    $sheet->getColumnDimension('D')
        ->setWidth(18);

    $sheet->getColumnDimension('E')
        ->setAutoSize(false);

    $sheet->getColumnDimension('E')
        ->setWidth(45);

    /*
     * Header columns with long text.
     */
    foreach ([
        'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O',
        'T', 'U', 'V', 'W', 'AJ', 'AK'
    ] as $column) {
        $sheet->getColumnDimension($column)
            ->setAutoSize(false);

        $sheet->getColumnDimension($column)
            ->setWidth(20);
    }

    /*
     * ------------------------------------------------------------
     * 10. PAGE SETUP
     * ------------------------------------------------------------
     */

    $sheet->getPageSetup()
        ->setOrientation(
            \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE
        );

    $sheet->getPageSetup()
        ->setPaperSize(
            \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A3
        );

    $sheet->getPageSetup()
        ->setFitToWidth(1);

    $sheet->getPageSetup()
        ->setFitToHeight(0);

    /*
     * ------------------------------------------------------------
     * 11. DOWNLOAD EXCEL
     * ------------------------------------------------------------
     */

    $fileName = 'Project_Status_Wise_Summary_'
        . date('d_M_Y')
        . '.xlsx';

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx(
        $spreadsheet
    );

    /*
     * Remove previously generated output.
     * This prevents corrupt Excel file errors.
     */
    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    header(
        'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
    );

    header(
        'Content-Disposition: attachment; filename="' .
        $fileName .
        '"'
    );

    header('Cache-Control: max-age=0');
    header('Pragma: public');

    $writer->save('php://output');

    $spreadsheet->disconnectWorksheets();

    exit;
}
	
	

	
	
	
	
	public function AjaxDepartmentWiseProjectSummaryReport_BKP($return_type='json_html') {
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->post('dpt_id');
		$main_project_id = $this->input->post('project_id');
		$QrCond = '';
		if ($dpt_id) {
			$QrCond = " AND agency_id IN($dpt_id)";
		}

		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';

		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name, agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");

		if (!empty($dptListRes)) {
			$i = 0;
			foreach ($dptListRes as $dptVal) {
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;

				$userID = $this->session->userdata('cv_user_id');
				

				// Now get total cost
				$this->db->select('tbl_project.mantri_sanctioned_amount AS totalCost,tbl_project.cs_sanctioned_amount AS csSanctionedAmount,tbl_project.project_title,tbl_project.project_id,tbl_project.administrative_sanction,tbl_project.tender_successful,tbl_project.project_start_date,tbl_project.project_completion_date, tbl_project.cs_sanctioned_amount,tbl_project.physical_progress,tbl_agency.agency_name,tbl_project_donar_agency_mapping.donar_amount_donated');
				$this->db->from('tbl_user_project');
				$this->db->join('tbl_project', 'tbl_project.project_id = tbl_user_project.project_id');
				$this->db->join('tbl_agency', 'tbl_agency.agency_id = tbl_project.executing_agency_id','left');
				$this->db->join('tbl_project_donar_agency_mapping', 'tbl_project_donar_agency_mapping.project_id = tbl_project.project_id','left');
				$this->db->where('tbl_user_project.user_id', $userID);
				$this->db->where('tbl_user_project.allowed_status', 1);
				if ($this->session->userdata('cv_user_id') != 1) {
					$this->db->where('tbl_project.project_status', 1);
				}
				if ($department_id != '') {
					$this->db->where('tbl_project.project_department_id', $department_id);
				}
				$this->db->where('tbl_project.mantri_approval', 1);
				if ($main_project_id != '') {
					$this->db->where('tbl_project.project_id', $main_project_id);
				}
				$query = $this->db->get();
				$usersProjectList = $query->result();
				
			foreach($usersProjectList as $prject){	
				$this->db->select('SUM(donar_amount_donated) AS totalCostDepartment');
				$this->db->from('tbl_project_donar_agency_mapping');
				if ($department_id != '') {
					$this->db->where('agency_id', $department_id);
				}
				if ($prject->project_id != '') {
					$this->db->where('project_id', $prject->project_id);
				}
				$query = $this->db->get();
				$departmentCost = $query->result();
				
				
				
				
				$totalCost = !empty($usersProjectList[0]->totalCost) ? $usersProjectList[0]->totalCost : 0;
				$totalCostCs = !empty($prject->cs_sanctioned_amount) ? $prject->cs_sanctioned_amount : 0;
				$totalCostTc = !empty($prject->proposed_tentative_cost) ? $prject->proposed_tentative_cost : 0;
				$donarAmount = !empty($prject->donar_amount_donated) ? $prject->donar_amount_donated : 0;
				
				$duration = 'NA';
				if(!empty($prject->project_completion_date) && !empty($prject->project_start_date)){
					$duration = $this->getDurationBetweenDates($prject->project_start_date,$prject->project_completion_date);
					$duration = $duration['total_days']." Days";
				}

				// Store data
				$data['dpt_pro_list'][$i]['project_title'] = $prject->project_title;
				$data['dpt_pro_list'][$i]['agency_name']   = $prject->agency_name;
				$data['dpt_pro_list'][$i]['administrative_sanction'] = $prject->administrative_sanction;
				$data['dpt_pro_list'][$i]['tender_successful'] = $prject->tender_successful;
				$data['dpt_pro_list'][$i]['project_start_date'] = $prject->project_start_date;
				$data['dpt_pro_list'][$i]['physical_progress'] = $prject->physical_progress;
				$data['dpt_pro_list'][$i]['department_id'] = $department_id;
				$data['dpt_pro_list'][$i]['department_name'] = $department_name;
				$data['dpt_pro_list'][$i]['duration'] = $duration;
				$data['dpt_pro_list'][$i]['cost'] = $this->formatINRToShortForm($totalCost);
				$data['dpt_pro_list'][$i]['costCs'] = $this->formatINRToShortForm($totalCostCs);
				$data['dpt_pro_list'][$i]['totalCostTc'] = $this->formatINRToShortForm($totalCostTc);
				$data['dpt_pro_list'][$i]['donar_amount_donated'] = $donarAmount;
				$i++;
			}
				
				
			}
		}

		$final['html'] = $this->load->view('reports/ajax/AjaxDepartmentWiseProjectSummaryReport', $data, true);
		if ($return_type == 'json_html') {
			echo json_encode($final);
			exit;
		} else {
			return $final['html'];
		}
	}
	
	
	
	private function getDurationBetweenDates($startDate, $endDate)
{
    // If any date is null/empty, return 0 duration safely
    if (empty($startDate) || empty($endDate)) {
        return [
            'years' => 0,
            'months' => 0,
            'days' => 0,
            'hours' => 0,
            'minutes' => 0,
            'seconds' => 0,
            'total_days' => 0
        ];
    }

    try {
        // Create DateTime objects
        $start = new DateTime($startDate);
        $end   = new DateTime($endDate);

        // Get the difference
        $diff = $start->diff($end);

        // Return as array
        return [
            'years'   => $diff->y,
            'months'  => $diff->m,
            'days'    => $diff->d,
            'hours'   => $diff->h,
            'minutes' => $diff->i,
            'seconds' => $diff->s,
            'total_days' => $diff->days // total days difference
        ];
    } catch (Exception $e) {
        // If date parsing fails, return zero duration
        return [
            'years' => 0,
            'months' => 0,
            'days' => 0,
            'hours' => 0,
            'minutes' => 0,
            'seconds' => 0,
            'total_days' => 0,
            'error' => $e->getMessage()
        ];
    }
}

	
	
	
	
	public function ProjectSummaryReport()
    {
		
		$data = array();
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		$dpt_ids = "";
		$dpt_ids_arr = array_column($user_pro_list, 'project_department_id');
		$dpt_ids = implode(",",$dpt_ids_arr);
		if($dpt_ids != ''){
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
		//$data['html'] = $this->AjaxProjectSummaryReport('no_json');
		$this->load->view('reports/ProjectSummaryReport', $data);
		
		
	}
	
	
	
	public function AjaxProjectSummaryReport($return_type='json_html') {
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->post('dpt_id');
		$main_project_id = $this->input->post('project_id');
		$type = !empty($_POST['dep_type']) ? trim($_POST['dep_type']) : 'department';
		$QrCond = '';
		if ($dpt_id) {
			$QrCond = " AND agency_id IN($dpt_id)";
		}

		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';

		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name, agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");

		if (!empty($dptListRes)) {
			$i = 0;
			foreach ($dptListRes as $dptVal) {
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;

				$userID = $this->session->userdata('cv_user_id');
				

				// Now get total cost
				$this->db->select('tbl_project.mantri_sanctioned_amount AS totalCost,tbl_project.cs_sanctioned_amount AS csSanctionedAmount, ,tbl_agency.agency_name,tbl_project_donar_agency_mapping.donar_amount_donated,tbl_project.*, ');
				$this->db->from('tbl_user_project');
				$this->db->join('tbl_project', 'tbl_project.project_id = tbl_user_project.project_id');
				if($type=='agency'){
				$this->db->join('tbl_agency', 'tbl_agency.agency_id = tbl_project.executing_agency_id','left');
				}else{
				$this->db->join('tbl_agency', 'tbl_agency.agency_id = tbl_project.project_department_id','left');	
				}
				
				
				$this->db->join('tbl_project_donar_agency_mapping', 'tbl_project_donar_agency_mapping.project_id = tbl_project.project_id','left');
				$this->db->where('tbl_user_project.user_id', $userID);
				$this->db->where('tbl_user_project.allowed_status', 1);
				if ($this->session->userdata('cv_user_id') != 1) {
					$this->db->where('tbl_project.project_status', 1);
				}
				if ($department_id != '' && $type=='department') {
					$this->db->where('tbl_project.project_department_id', $department_id);
				}
				if ($department_id != '' && $type=='agency') {
					$this->db->where('tbl_project.executing_agency_id', $department_id);
				}
				
				if ($main_project_id != '') {
					$this->db->where('tbl_project.project_id', $main_project_id);
				}
				$query = $this->db->get();
				$userProjectArr = $query->row_array();
				$userProjectArr['department_name'] = $department_name;
				
			
			$this->db->select('agency_name');
			$this->db->from('tbl_agency');
			$this->db->where('agency_id',$userProjectArr['executing_agency_id']);
			$query = $this->db->get();
			$agencyName = $query->row_array();
			
			$this->db->select('agency_name');
			$this->db->from('tbl_agency');
			$this->db->where('agency_id',$userProjectArr['project_department_id']);
			$query = $this->db->get();
			$departmentNm = $query->row_array();
			
			$userProjectArr['agency_name'] = $agencyName['agency_name'];
			$userProjectArr['department_name'] =  $departmentNm['agency_name'];
			
			$data['dataVal']	 = $userProjectArr;
			
			$this->db->select('tbl_project_remark.*');
			$this->db->from('tbl_project_remark');
			if (!empty($userProjectArr['project_id'])) {
				$this->db->where('fk_project_id', $userProjectArr['project_id']);
			}
			$query = $this->db->get();
			$data['remark'] = $query->result();
			
			
			
			$filters = [
						'user_id'        => $userID,
						'department_id'  => $department_id,
						'type'           => $type,
						'main_project_id'=> $main_project_id,
					];	
						
			$pendingData 		 = $this->getPendingCountsProjectWise($filters);
			$costData            = $this->getTotalCost($filters);
			$totalCostForPPP     = $this->getSpecialFund($filters, 'Public Private Partnership');
			$totalCostForMandir  = $this->getSpecialFund($filters, 'Mandir Fund');
			$totalCostForAmrut   = $this->getSpecialFund($filters, 'Amrut');
			$totalCostForCSR     = $this->getSpecialFund($filters, 'CSR Fund');	
			$progressArr = $this->projectPhysicalProgressNew($userProjectArr['project_id'], [['department_id'=> $department_id], 'start_date' => $userProjectArr['project_start_date'], 'end_date' => $userProjectArr['project_completion_date']]);

			
			
			$data['days_order_date'] = ($userProjectArr['work_order_issued']==1)?$this->getDurationBetweenDates($userProjectArr['work_order_issued_date'],date('Y-m-d'))['total_days']:'';
				
				$data['pendingData'] = $pendingData;
				
			$duration = (!empty($userProjectArr['project_start_date']) && !empty($userProjectArr['project_completion_date']))
						? $this->getDurationBetweenDates($userProjectArr['project_start_date'], $userProjectArr['project_completion_date'])['total_days'] . " Days"
						: "NA";
				$data['pendingData'] = $pendingData;
				$data['duration'] = $duration;
				
				$data['physical_progress'] = !empty($progressArr['actualProgress'])?$progressArr['actualProgress']:'';
				$data['physical_progress_expected'] = !empty($progressArr['requiredPercentage'])?$progressArr['requiredPercentage']:'';
			
			
				
			}
		}

		$final['html'] = $this->load->view('reports/ajax/AjaxProjectSummaryReport', $data, true);
		if ($return_type == 'json_html') {
			echo json_encode($final);
			exit;
		} else {
			return $final['html'];
		}
	}
	
	
	public function PdfProjectSummaryReport($return_type='json_html') {
		
		
		include_once(FCPATH . 'vendor/mpdf/lib/autoload.php');
		$mpdf = new \Mpdf\Mpdf([
			'mode' => 'landscape', // Set orientation to landscape
			'format' => 'A4-L' ,  // Set the page format to A4 landscape,
			'margin_left'=> 1,
			'margin_right'=> 1,
			'margin_top'=> 25,
			'margin_bottom'=> 3,
		]);
		$data=array();
		$filename = 'project_in_a_page_summary_report_'.date('d_M_Y');
		$data['headTitle'] = 'Project in a Page Summary Report';
		
		
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->get('dpt_id');
		$main_project_id = $this->input->get('project_id');
		$type = !empty($_GET['dep_type']) ? trim($_GET['dep_type']) : 'department';
		$QrCond = '';
		if ($dpt_id) {
			$QrCond = " AND agency_id IN($dpt_id)";
		}

		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';

		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name, agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");

		if (!empty($dptListRes)) {
			$i = 0;
			foreach ($dptListRes as $dptVal) {
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;

				$userID = $this->session->userdata('cv_user_id');
				

				// Now get total cost
				$this->db->select('tbl_project.mantri_sanctioned_amount AS totalCost,tbl_project.cs_sanctioned_amount AS csSanctionedAmount, ,tbl_agency.agency_name,tbl_project_donar_agency_mapping.donar_amount_donated,tbl_project.*, ');
				$this->db->from('tbl_user_project');
				$this->db->join('tbl_project', 'tbl_project.project_id = tbl_user_project.project_id');
				if($type=='agency'){
				$this->db->join('tbl_agency', 'tbl_agency.agency_id = tbl_project.executing_agency_id','left');
				}else{
				$this->db->join('tbl_agency', 'tbl_agency.agency_id = tbl_project.project_department_id','left');	
				}
				
				
				$this->db->join('tbl_project_donar_agency_mapping', 'tbl_project_donar_agency_mapping.project_id = tbl_project.project_id','left');
				$this->db->where('tbl_user_project.user_id', $userID);
				$this->db->where('tbl_user_project.allowed_status', 1);
				if ($this->session->userdata('cv_user_id') != 1) {
					$this->db->where('tbl_project.project_status', 1);
				}
				if ($department_id != '' && $type=='department') {
					$this->db->where('tbl_project.project_department_id', $department_id);
				}
				if ($department_id != '' && $type=='agency') {
					$this->db->where('tbl_project.executing_agency_id', $department_id);
				}
				
				if ($main_project_id != '') {
					$this->db->where('tbl_project.project_id', $main_project_id);
				}
				$query = $this->db->get();
				$userProjectArr = $query->row_array();
				$userProjectArr['department_name'] = $department_name;
				
			
			$this->db->select('agency_name');
			$this->db->from('tbl_agency');
			$this->db->where('agency_id',$userProjectArr['executing_agency_id']);
			$query = $this->db->get();
			$agencyName = $query->row_array();
			
			$this->db->select('agency_name');
			$this->db->from('tbl_agency');
			$this->db->where('agency_id',$userProjectArr['project_department_id']);
			$query = $this->db->get();
			$departmentNm = $query->row_array();
			
			$userProjectArr['agency_name'] = $agencyName['agency_name'];
			$userProjectArr['department_name'] =  $departmentNm['agency_name'];
			
			$data['dataVal']	 = $userProjectArr;
			
			$this->db->select('tbl_project_remark.*');
			$this->db->from('tbl_project_remark');
			if (!empty($userProjectArr['project_id'])) {
				$this->db->where('fk_project_id', $userProjectArr['project_id']);
			}
			$query = $this->db->get();
			$data['remark'] = $query->result();
			
			
			
			$filters = [
						'user_id'        => $userID,
						'department_id'  => $department_id,
						'type'           => $type,
						'main_project_id'=> $main_project_id,
					];	
						
			$pendingData 		 = $this->getPendingCountsProjectWise($filters);
			$costData            = $this->getTotalCost($filters);
			$totalCostForPPP     = $this->getSpecialFund($filters, 'Public Private Partnership');
			$totalCostForMandir  = $this->getSpecialFund($filters, 'Mandir Fund');
			$totalCostForAmrut   = $this->getSpecialFund($filters, 'Amrut');
			$totalCostForCSR     = $this->getSpecialFund($filters, 'CSR Fund');	
			$progressArr = $this->projectPhysicalProgressNew($userProjectArr['project_id'], [['department_id'=> $department_id], 'start_date' => $userProjectArr['project_start_date'], 'end_date' => $userProjectArr['project_completion_date']]);

			
			
			$data['days_order_date'] = ($userProjectArr['work_order_issued']==1)?$this->getDurationBetweenDates($userProjectArr['work_order_issued_date'],date('Y-m-d'))['total_days']:'';
				
				$data['pendingData'] = $pendingData;
				
			$duration = (!empty($userProjectArr['project_start_date']) && !empty($userProjectArr['project_completion_date']))
						? $this->getDurationBetweenDates($userProjectArr['project_start_date'], $userProjectArr['project_completion_date'])['total_days'] . " Days"
						: "NA";
				$data['pendingData'] = $pendingData;
				$data['duration'] = $duration;
				
				$data['physical_progress'] = !empty($progressArr['actualProgress'])?$progressArr['actualProgress']:'';
				$data['physical_progress_expected'] = !empty($progressArr['requiredPercentage'])?$progressArr['requiredPercentage']:'';
			
			
				
			}
		}

		$html = $this->load->view('reports/PdfProjectSummaryReport',$data, true);
		$headerpdf=$this->load->view('reports/pdf_header',$data, true);
		$mpdf->SetHTMLHeader($headerpdf);
		$mpdf->WriteHTML($html);
		$mpdf->Output($filename.'.pdf','D');
	}
	
	
	public function ProjectSummaryReportExcel() {
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->get('dpt_id');
		$main_project_id = $this->input->get('project_id');
		$type = !empty($_GET['dep_type']) ? trim($_GET['dep_type']) : 'department';
		$QrCond = '';
		if ($dpt_id) {
			$QrCond = " AND agency_id IN($dpt_id)";
		}

		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';

		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name, agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");

		
		include_once(FCPATH . 'vendor/excel/autoload.php');
		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('report');

		$columArr = range('A', 'AA');
		$columArr = array_merge($columArr, ['AA','AB','AC','AD']); // extend for safety
		
		

		$sheet->setCellValue('A1', 'S No.');
		$sheet->setCellValue('B1', 'Project Name'); // fixed syntax
		$sheet->setCellValue('C1', 'Overview of project');
		$sheet->setCellValue('D1', 'Department');
		$sheet->setCellValue('E1', 'Contractor name');
		$sheet->setCellValue('F1', 'Cost (Cr)');
		$sheet->setCellValue('G1', 'CS Committee Approval Status');
		$sheet->setCellValue('H1', 'CS Committee Approval Date');
		$sheet->setCellValue('I1', 'Mantri Parishad Approval Status');
		$sheet->setCellValue('J1', 'Mantri Parishad Approval Date');
		$sheet->setCellValue('K1', 'SFC/EFC/PSC Approval Status');
		$sheet->setCellValue('L1', 'SFC/EFC/PSC Approval Date');
		$sheet->setCellValue('M1', 'DPR Status');
		$sheet->setCellValue('N1', 'Technical Sanction Status');
		$sheet->setCellValue('O1', 'Technical Sanction date');
		$sheet->setCellValue('P1', 'Administrative Sanction Approval Status');
		$sheet->setCellValue('Q1', 'Administrative Sanction date');
		$sheet->setCellValue('R1', 'Tender Status');
		$sheet->setCellValue('S1', 'Latest Tender call');
		$sheet->setCellValue('T1', 'Technical Evaluation Status');
		$sheet->setCellValue('U1', 'Financial Evaluation Status');
		$sheet->setCellValue('V1', 'Financial Sanction Status');
		$sheet->setCellValue('W1', 'Financial Sanction Cost (Cr)');
		$sheet->setCellValue('X1', 'LOI Status');
		$sheet->setCellValue('Y1', 'LOI Date');
		$sheet->setCellValue('Z1', 'Days Since LOI');
		$sheet->setCellValue('AA1', 'Agreement Status');
		$sheet->setCellValue('AB1', 'Agreement Date');
		$sheet->setCellValue('AC1', 'Days Since Agreement');
		$sheet->setCellValue('AD1', 'Work Order Status');
		$sheet->setCellValue('AE1', 'Work Order Date');
		$sheet->setCellValue('AF1', 'Days Since Work Order');
		$sheet->setCellValue('AG1', 'Start Date');
		$sheet->setCellValue('AH1', 'End Date');
		$sheet->setCellValue('AI1', 'Days');
		$sheet->setCellValue('AJ1', 'Physical progress');
		$sheet->setCellValue('AK1', 'Financial progress');
		$sheet->setCellValue('AL1', 'Timeline');
		$sheet->setCellValue('AM1', 'Physical Progress Actual');
		$sheet->setCellValue('AN1', 'Physical Progress Expected');
		$sheet->setCellValue('AO1', 'Remark');
		$sheet->setCellValue('AP1', 'Remark Date');
		
		
		
		$sheet->getStyle("A1:AP1")->getFont()->setBold(true);
		$sheet->getStyle('A1:AP1')->getFill()
			->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
			->getStartColor()->setARGB('80F5CAAC');
		$sheet->getStyle('A1:AP1')->getAlignment()
			->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER)
			->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

		$rowNo = 1;
		
		
		
		
		
		if (!empty($dptListRes)) {
			$i = 0;
			foreach ($dptListRes as $dptVal) {
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;

				$userID = $this->session->userdata('cv_user_id');
				

				// Now get total cost
				$this->db->select('tbl_project.mantri_sanctioned_amount AS totalCost,tbl_project.cs_sanctioned_amount AS csSanctionedAmount, ,tbl_agency.agency_name,tbl_project_donar_agency_mapping.donar_amount_donated,tbl_project.*, ');
				$this->db->from('tbl_user_project');
				$this->db->join('tbl_project', 'tbl_project.project_id = tbl_user_project.project_id');
				
				if($type=='agency'){
				$this->db->join('tbl_agency', 'tbl_agency.agency_id = tbl_project.executing_agency_id','left');
				}else{
				$this->db->join('tbl_agency', 'tbl_agency.agency_id = tbl_project.project_department_id','left');	
				}
				
				$this->db->join('tbl_project_donar_agency_mapping', 'tbl_project_donar_agency_mapping.project_id = tbl_project.project_id','left');
				$this->db->where('tbl_user_project.user_id', $userID);
				$this->db->where('tbl_user_project.allowed_status', 1);
				if ($this->session->userdata('cv_user_id') != 1) {
					$this->db->where('tbl_project.project_status', 1);
				}
				if ($department_id != '' && $type=='department') {
					$this->db->where('tbl_project.project_department_id', $department_id);
				}else if ($department_id != '' && $type=='agency') {
					$this->db->where('tbl_project.executing_agency_id', $department_id);
				}
				//$this->db->where('tbl_project.mantri_approval', 1);
				if ($main_project_id != '') {
					$this->db->where('tbl_project.project_id', $main_project_id);
				}
				$query = $this->db->get();
				$userProjectArr = $query->row_array();
				$userProjectArr['department_name'] = $department_name;
				
			$dataVal	 = $userProjectArr;
			
			$this->db->select('tbl_project_remark.*');
			$this->db->from('tbl_project_remark');
			if (!empty($userProjectArr['project_id'])) {
				$this->db->where('fk_project_id', $userProjectArr['project_id']);
			}
			$query = $this->db->get();
			$remark = $query->result();
			$textRemark = [];
			$textRemarkDate = [];
			foreach($remark as $row){
				$textRemark[] = !empty($row->project_remark)?$row->project_remark:'';
				$textRemarkDate[] = !empty($row->project_remark)?$row->created_date:'';
			} 
			
			$allRemark = implode(" | ",$textRemark);
			$allRemarkDate = implode(" | ",$textRemarkDate);
			
			
			
			$filters = [
						'user_id'        => $userID,
						'department_id'  => $department_id,
						'type'           => $type,
						'main_project_id'=> $main_project_id,
					];	
						
			$pendingData 		 = $this->getPendingCountsProjectWise($filters);
			$costData            = $this->getTotalCost($filters);
			$totalCostForPPP     = $this->getSpecialFund($filters, 'Public Private Partnership');
			$totalCostForMandir  = $this->getSpecialFund($filters, 'Mandir Fund');
			$totalCostForAmrut   = $this->getSpecialFund($filters, 'Amrut');
			$totalCostForCSR     = $this->getSpecialFund($filters, 'CSR Fund');	
			$progressArr = $this->projectPhysicalProgressNew($userProjectArr['project_id'], [['department_id'=>$department_id], 'start_date' => $userProjectArr['project_start_date'], 'end_date' => $userProjectArr['project_completion_date']]);

			
			
			$data['days_order_date'] = ($userProjectArr['work_order_issued']==1)?$this->getDurationBetweenDates($userProjectArr['work_order_issued_date'],date('Y-m-d'))['total_days']:'';
				
				$data['pendingData'] = $pendingData;
				
			$duration = (!empty($userProjectArr['project_start_date']) && !empty($userProjectArr['project_completion_date']))
						? $this->getDurationBetweenDates($userProjectArr['project_start_date'], $userProjectArr['project_completion_date'])['total_days'] . " Days"
						: "NA";
				$data['pendingData'] = $pendingData;
				$data['duration'] = $duration;
				
				$physical_progress = !empty($progressArr['actualProgress'])?$progressArr['actualProgress']:'';
				$physical_progress_expected = !empty($progressArr['requiredPercentage'])?$progressArr['requiredPercentage']:'';
				
				
				
				$rowNo++;
				$i++;
				
				
				$sheet->setCellValue("A$rowNo", $i);
				$sheet->setCellValue("B$rowNo", $dataVal['project_title']);
				$sheet->setCellValue("C$rowNo", $dataVal['project_details']);
				$sheet->setCellValue("D$rowNo", $dataVal['department_name']);
				$sheet->setCellValue("E$rowNo", $dataVal['vendor_name']);
				$sheet->setCellValue("F$rowNo", $this->formatINRToShortForm($dataVal['proposed_tentative_cost']));
				$sheet->setCellValue("G$rowNo", $pendingData['cs_pending']);
				$sheet->setCellValue("H$rowNo", $dataVal['committee_approval_date']);
				$sheet->setCellValue("I$rowNo", $pendingData['mantri_pending']);
				$sheet->setCellValue("J$rowNo", $dataVal['mantri_approval_date']);
				$sheet->setCellValue("K$rowNo", $pendingData['sfc_pending']);
				$sheet->setCellValue("L$rowNo", $dataVal['efc_psc_approval_date']);
				$sheet->setCellValue("M$rowNo", $pendingData['dpr_pending']);
				$sheet->setCellValue("N$rowNo", $pendingData['tech_sanction_pending']);
				$sheet->setCellValue("O$rowNo", $dataVal['technical_sanction_date']);
				$sheet->setCellValue("P$rowNo", $pendingData['admin_sanction_pending']);
				$sheet->setCellValue("Q$rowNo", $dataVal['administrative_sanction_date']);
				$sheet->setCellValue("R$rowNo", $pendingData['tender_successful_pending']);
				$sheet->setCellValue("S$rowNo", '');
				$sheet->setCellValue("T$rowNo", $pendingData['tech_eval_pending']);
				$sheet->setCellValue("U$rowNo", $pendingData['fin_eval_pending']);
				$sheet->setCellValue("V$rowNo", $pendingData['fin_sanction_pending']);
				$sheet->setCellValue("W$rowNo", $dataVal['tender_financial_sanction_amount']);
				$sheet->setCellValue("X$rowNo", $pendingData['loi_pending']);
				$sheet->setCellValue("Y$rowNo", $dataVal['loi_date']);
				$sheet->setCellValue("Z$rowNo", ($dataVal['loi_issued']==1)?  $this->getDurationBetweenDates($dataVal['loi_date'],date('Y-m-d'))['total_days']:'');	
				$sheet->setCellValue("AA$rowNo", $pendingData['agreement_pending']);	
				$sheet->setCellValue("AB$rowNo", $dataVal['agreement_date']);	
				$sheet->setCellValue("AC$rowNo", ($dataVal['agreement_signed']==1)?$this->getDurationBetweenDates($dataVal['agreement_date'],date('Y-m-d'))['total_days']:'');	
				$sheet->setCellValue("AD$rowNo", $pendingData['work_order_pending']);	
				$sheet->setCellValue("AE$rowNo", $dataVal['work_order_issued_date']);	
				$sheet->setCellValue("AF$rowNo", ($dataVal['work_order_issued']==1)?  $this->getDurationBetweenDates($dataVal['work_order_issued_date'],date('Y-m-d'))['total_days']:'');	
				$sheet->setCellValue("AG$rowNo", $dataVal['project_start_date']);
				$sheet->setCellValue("AH$rowNo", $dataVal['project_completion_date']);	
				$sheet->setCellValue("AI$rowNo", $duration);		
				$sheet->setCellValue("AJ$rowNo", $dataVal['physical_progress']);		
				$sheet->setCellValue("AK$rowNo", $dataVal['financial_progress']);		
				$sheet->setCellValue("AL$rowNo", 'Start Date : '.$dataVal['project_start_date'].' | Completion Date : '.$dataVal['project_completion_date']);		
				$sheet->setCellValue("AM$rowNo", $physical_progress);
				$sheet->setCellValue("AN$rowNo", $physical_progress_expected);
				$sheet->setCellValue("AO$rowNo", $allRemark);		
				$sheet->setCellValue("AP$rowNo", $allRemarkDate);
			}
		} else {
			
			$sheet->mergeCells('A2:AP2');
			$sheet->setCellValue("A2", 'Data not found');
		}

		
		$styleArray = [
			'borders' => [
				'allBorders' => [
					'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
					'color' => ['argb' => '000000'],
				],
			],
		];
		$spreadsheet->getActiveSheet()->getStyle("A1:AP$rowNo")->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle("A1:AP$rowNo")->getAlignment()
			->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		$style_cell = [
		   'alignment' => [
			   'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
			   'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
		   ]
		];
		$spreadsheet->getActiveSheet()->getStyle("A1:AP$rowNo")->applyFromArray($style_cell);

		foreach ($columArr as $col) {
			$spreadsheet->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
		}

		$fileName = "Project_in_a_Page_Summary_Report" . date('d_M_Y') . ".xlsx";
		$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
		ob_end_clean();
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');

	}
	
	
	
	
	
	 private function projectPhysicalProgressNew($project_id = 0, $condArr = array())
    {
        $department_id = [];
        $is_critical = '';
        $start_date = '';
        $end_date = '';
        $project_category_id = '';

        if (!empty($condArr)) {
            if (isset($condArr['department_id'])) {
                $department_id = $condArr['department_id'];
            }
            if (isset($condArr['is_critical'])) {
                $is_critical = $condArr['is_critical'];
            }
            if (isset($condArr['start_date'])) {
                $start_date = $condArr['start_date'];
            }
            if (isset($condArr['end_date'])) {
                $end_date = $condArr['end_date'];
            }
            if (isset($condArr['project_category_id'])) {
                $project_category_id = $condArr['project_category_id'];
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
            $whereCondi .= " AND project_type ='cv' AND project_status =1 AND project_id='$project_id'";
        } else {
            $cond = ['project_type' => 'cv', 'project_status' => 1];
            $whereCondi .= " AND project_type ='cv' AND project_status =1";
        }
        $data = [];
        // print_data($department_id);
        if (!empty($department_id)) {
            $departmentids = implode(',', $department_id);
            $departmentids = str_replace("Select Department,", "", $departmentids);            
            // $projects = $this->CommonMdl->rawQueryObj("SELECT * FROM tbl_project WHERE project_status=1 AND project_department_id=$department_id");
            if ($departmentids != '') {

                $whereCondi .= " AND project_department_id IN($departmentids)";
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

            $projects = $this->CommonMdl->rawQueryObj("SELECT * FROM tbl_project WHERE 1 $whereCondi");
            // echo $this->db->last_query();die;
            if (empty($projects)) {
                $projects = array();
            } else {
                if (!empty($projects)) {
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
                        //print_data($stages);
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
                            //print_data($taskData);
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
                            //print_data($taskData);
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
                            //"color" => @$color,
                            "color" => ($avgWeightageProgress > $requiredPercentage) ? getStatusColor("ontime") : @$color,
                            "delayReason" => $delayReason,
                            "delayedChild" => $activityData['delayed'],
                            "completedChild" => $activityData['completed'],
                            "ontimeChild" => $activityData['ontime'],
                            "notstartedChild" => $activityData['notstart'],
                            'child' => $activityData,
                            "childStatusLabel" => "Task Status:",
                            "childStatus" => "Not Started " . count($activityData['notstart']) . ", On Time " . count($activityData['ontime']) . ", Delayed " . count($activityData['delayed']) . ", Completed " . count($activityData['completed'])
                        );
                        array_push($data, $dataArray);
                    }
                }
            }
        } else {
            // $projects = $this->CommonMdl->getResult('tbl_project', '*', $cond);
        }
        // print_data($data);
        return $data;
    }




	
	
	
	
	
	
	public function ProjectAddedLastUpdated()
    {
		
		$data = array();
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge($this->session->userdata('cv_user_id'),'','','','department');
		
		
		$dpt_ids = "";
		$dpt_ids_arr = array_column($user_pro_list, 'project_department_id');
		$dpt_ids = implode(",",$dpt_ids_arr);
		if($dpt_ids != ''){
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
	
		$data['html'] = $this->AjaxDepartmentWiseProjectSummaryReport('no_json');
		$this->load->view('reports/ProjectAddedLastUpdated', $data);
		
		
	}
	
	
	
	public function AjaxProjectAddedLastUpdated($return_type = 'json_html')
	{
		$userID         = $this->session->userdata('cv_user_id');
		$dpt_id         = $this->input->post('dpt_id');
		$main_project_id= $this->input->post('project_id');
		$from_date= $this->input->post('from_date');
		$to_date= $this->input->post('to_date');
		$type = !empty($_POST['dep_type']) ? trim($_POST['dep_type']) : 'department';

		if(!empty($dpt_id)){
			$dpt_ids = implode(",", $dpt_id);
		}else{	
			$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge(
				$userID, '', $main_project_id, '', $type
			);

			$dpt_ids_arr = ($type == 'department')
				? array_column($user_pro_list, 'project_department_id')
				: array_column($user_pro_list, 'executing_agency_id');
		
			$dpt_ids = implode(",", $dpt_ids_arr);
			
		}
		
		$QrCond = $dpt_id ? " AND agency_id IN($dpt_ids)" : "";
		
		

		$data['list_type']     = 'dpt_data';
		$data['dpt_pro_list']  = [];

		// Get department list
		$dptList = $this->CustomMdl->rawQueryObject("
			SELECT agency_id, agency_name, agency_sort_name 
			FROM tbl_agency 
			WHERE agency_status=1 AND agency_role_id=4 $QrCond
		");

		if (!empty($dptList)) {
			foreach ($dptList as $dpt) {
				$this->db->select("
					p.*, d.district_name, a.agency_name, dp.agency_name as dep_name");
				$this->db->from("tbl_user_project up");
				$this->db->join("tbl_project p", "p.project_id = up.project_id");
				
				$this->db->join("tbl_agency dp", "dp.agency_id = p.project_department_id", "left");
			
				$this->db->join("tbl_agency a", "a.agency_id = p.executing_agency_id", "left");
				
				
				$this->db->join("tbl_districts d", "d.id = p.project_districts_id", "left");
				//$this->db->join("tbl_project_donar_agency_mapping dm", "dm.project_id = p.project_id", "left");
				$this->db->where("up.user_id", $userID);
				$this->db->where("up.allowed_status", 1);
				if ($userID != 1) $this->db->where("p.project_status", 1);
				
				if ($dpt->agency_id){ 
					if($type=='department'){
						$this->db->where("p.project_department_id", $dpt->agency_id);
					}else{
						$this->db->where("p.executing_agency_id", $dpt->agency_id);
					}
				}
				
				if (!empty($main_project_id) && is_array($main_project_id)){
					$this->db->where_in("p.project_id", $main_project_id);
				}else if(!empty($main_project_id) && !is_array($main_project_id)){
					$this->db->where("p.project_id", $main_project_id);
				}
				
				if (!empty($from_date) && !is_array($from_date)) {
					$this->db->where("DATE(p.updated_on) >=", date('Y-m-d', strtotime($from_date)));
				}

				if (!empty($to_date) && !is_array($to_date)) {
					$this->db->where("DATE(p.updated_on) <=", date('Y-m-d', strtotime($to_date)));
				}
			
					
				$this->db->group_by("p.project_id");

				$projects = $this->db->get()->result();

				foreach ($projects as $prj) {
					
						
					$duration =!empty($prj->updated_on)?  $this->getDurationBetweenDates($prj->updated_on,date('Y-m-d'))['total_days']:'';
					
					
					
				$this->db->from('tbl_user');
				$this->db->where('tbl_user.user_id', $prj->updated_by);
				$query = $this->db->get();
				$useranme = $query->row_array();
				$updatedBy = trim(
					(isset($useranme['user_full_name']) ? $useranme['user_full_name'] : '') . ' ' .
					(isset($useranme['user_name']) ? $useranme['user_name'] : '')
				);
				if ($updatedBy === '') {
					$updatedBy = 'Unknown';
				}
					
					

					$data['dpt_pro_list'][] = [
						'department_id'   	=> $dpt->agency_id,
						'department_name' 	=> $prj->dep_name,
						'agency_name'     	=> $prj->agency_name,
						'district_name'   	=> $prj->district_name,
						'project_title'   	=> $prj->project_title,
						'project_id'   		=> $prj->project_id,
						'created_on'   		=> date("d M Y H:i:s", strtotime($prj->created_on)),
						'updated_on'   		=>  date("d M Y H:i:s", strtotime($prj->updated_on)),
						'duration'   		=> $duration,
						'updated_by'   		=> $updatedBy,
						
					];
				}
			}
		}

		// Final response
		$final['html'] = $this->load->view('reports/ajax/AjaxProjectAddedLastUpdated', $data, true);
		if ($return_type == 'json_html') {
			echo json_encode($final); exit;
		}
		return $final['html'];
	}
	
	
	public function PdfProjectAddedLastUpdated($return_type = 'json_html')
	{
		
		include_once(FCPATH . 'vendor/mpdf/lib/autoload.php');
		$mpdf = new \Mpdf\Mpdf([
			'mode' => 'landscape', // Set orientation to landscape
			'format' => 'A4-L' ,  // Set the page format to A4 landscape,
			'margin_left'=> 1,
			'margin_right'=> 1,
			'margin_top'=> 25,
			'margin_bottom'=> 3,
		]);
		$data=array();
		$filename = 'project_added_last_updated_'.date('d_M_Y');
		$data['headTitle'] = 'Project Added/ Last Updated';
		
		$userID         = $this->session->userdata('cv_user_id');
		$dpt_id         = $this->input->get('dpt_id');
		$main_project_id= $this->input->get('project_id');
		$from_date= $this->input->get('from_date');
		$to_date= $this->input->get('to_date');
		$type = !empty($_GET['dep_type']) ? trim($_GET['dep_type']) : 'department';
		if(!empty($main_project_id)){
		$main_project_id = explode(",",$main_project_id);
		}
		
		if(!empty($dpt_id)){
			$dpt_ids = $dpt_id;
		}else{	
			$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge(
				$userID, '', $main_project_id, '', $type
			);

			$dpt_ids_arr = ($type == 'department')
				? array_column($user_pro_list, 'project_department_id')
				: array_column($user_pro_list, 'executing_agency_id');
		
			$dpt_ids = implode(",", $dpt_ids_arr);
			
		}
		
		$QrCond = $dpt_id ? " AND agency_id IN($dpt_ids)" : "";
		
		

		$data['list_type']     = 'dpt_data';
		$data['dpt_pro_list']  = [];

		// Get department list
		$dptList = $this->CustomMdl->rawQueryObject("
			SELECT agency_id, agency_name, agency_sort_name 
			FROM tbl_agency 
			WHERE agency_status=1 AND agency_role_id=4 $QrCond
		");

		if (!empty($dptList)) {
			foreach ($dptList as $dpt) {
				$this->db->select("
					p.*, d.district_name, a.agency_name, dp.agency_name as dep_name");
				$this->db->from("tbl_user_project up");
				$this->db->join("tbl_project p", "p.project_id = up.project_id");
				
				$this->db->join("tbl_agency dp", "dp.agency_id = p.project_department_id", "left");
			
				$this->db->join("tbl_agency a", "a.agency_id = p.executing_agency_id", "left");
				
				$this->db->join("tbl_districts d", "d.id = p.project_districts_id", "left");
				//$this->db->join("tbl_project_donar_agency_mapping dm", "dm.project_id = p.project_id", "left");
				$this->db->where("up.user_id", $userID);
				$this->db->where("up.allowed_status", 1);
				if ($userID != 1) $this->db->where("p.project_status", 1);
				
				if ($dpt->agency_id){ 
					if($type=='department'){
						$this->db->where("p.project_department_id", $dpt->agency_id);
					}else{
						$this->db->where("p.executing_agency_id", $dpt->agency_id);
					}
				}
				
				if (!empty($main_project_id) && is_array($main_project_id)){
					$this->db->where_in("p.project_id", $main_project_id);
				}else if(!empty($main_project_id) && !is_array($main_project_id)){
					$this->db->where("p.project_id", $main_project_id);
				}
				
				if (!empty($from_date) && !is_array($from_date)) {
					$this->db->where("DATE(p.updated_on) >=", date('Y-m-d', strtotime($from_date)));
				}

				if (!empty($to_date) && !is_array($to_date)) {
					$this->db->where("DATE(p.updated_on) <=", date('Y-m-d', strtotime($to_date)));
				}
					
					
				$this->db->group_by("p.project_id");

				$projects = $this->db->get()->result();

				foreach ($projects as $prj) {
					
						
					$duration =!empty($prj->updated_on)?  $this->getDurationBetweenDates($prj->updated_on,date('Y-m-d'))['total_days']:'';
					
					
					
				$this->db->from('tbl_user');
				$this->db->where('tbl_user.user_id', $prj->updated_by);
				$query = $this->db->get();
				$useranme = $query->row_array();
				$updatedBy = trim(
					(isset($useranme['user_full_name']) ? $useranme['user_full_name'] : '') . ' ' .
					(isset($useranme['user_name']) ? $useranme['user_name'] : '')
				);
				if ($updatedBy === '') {
					$updatedBy = 'Unknown';
				}
					
					

					$data['dpt_pro_list'][] = [
						'department_id'   	=> $dpt->agency_id,
						'department_name' 	=> $prj->dep_name,
						'agency_name'     	=> $prj->agency_name,
						'district_name'   	=> $prj->district_name,
						'project_title'   	=> $prj->project_title,
						'project_id'   		=> $prj->project_id,
						'created_on'   		=> date("d M Y H:i:s", strtotime($prj->created_on)),
						'updated_on'   		=>  date("d M Y H:i:s", strtotime($prj->updated_on)),
						'duration'   		=> $duration,
						'updated_by'   		=> $updatedBy,
						
					];
				}
			}
		}

		
		$html = $this->load->view('reports/PdfProjectAddedLastUpdated',$data, true);
		$headerpdf=$this->load->view('reports/pdf_header',$data, true);
		$mpdf->SetHTMLHeader($headerpdf);
		$mpdf->WriteHTML($html);
		$mpdf->Output($filename.'.pdf','D');
	}
	
	
	
	public function ProjectAddedLastUpdatedExcel($return_type = 'json_html')
	{
		$userID         = $this->session->userdata('cv_user_id');
		$dpt_id         = $this->input->get('dpt_id');
		$main_project_id= $this->input->get('project_id');
		$from_date= $this->input->get('from_date');
		$to_date= $this->input->get('to_date');
		$type = !empty($_GET['dep_type']) ? trim($_GET['dep_type']) : 'department';

		
		if(!empty($dpt_id)){
			$dpt_ids =  $dpt_id;
		}else{	
			$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge(
				$userID, '', $main_project_id, '', $type
			);

			$dpt_ids_arr = ($type == 'department')
				? array_column($user_pro_list, 'project_department_id')
				: array_column($user_pro_list, 'executing_agency_id');
		
			$dpt_ids = implode(",", $dpt_ids_arr);
			
		}
		
		$QrCond = $dpt_id ? " AND agency_id IN($dpt_ids)" : "";
		
		

		$data['list_type']     = 'dpt_data';
		$data['dpt_pro_list']  = [];

		// Get department list
		$dptList = $this->CustomMdl->rawQueryObject("
			SELECT agency_id, agency_name, agency_sort_name 
			FROM tbl_agency 
			WHERE agency_status=1 AND agency_role_id=4 $QrCond
		");
		
		
		
		include_once(FCPATH . 'vendor/excel/autoload.php');
		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('report');

		$columArr = range('A', 'AA');
		$columArr = array_merge($columArr, ['AA','AB','AC','AD']); // extend for safety

		$sheet->setCellValue('A1', 'S No.');
		$sheet->setCellValue('B1', 'Name of Department'); // fixed syntax
		$sheet->setCellValue('C1', 'Name Of Agency');
		$sheet->setCellValue('D1', 'District');
		$sheet->setCellValue('E1', 'Name Of Project');
		$sheet->setCellValue('F1', 'Project Id');
		$sheet->setCellValue('G1', 'Project Added Date & Time');
		$sheet->setCellValue('H1', 'Last Update Dtate & Time');
		$sheet->setCellValue('I1', 'Days Since last updated');
		$sheet->setCellValue('J1', 'Last Update by');
		
		$sheet->getStyle("A1:J1")->getFont()->setBold(true);
		$sheet->getStyle('A1:J1')->getFill()
			->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
			->getStartColor()->setARGB('80F5CAAC');
		$sheet->getStyle('A1:J1')->getAlignment()
			->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER)
			->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

		$rowNo = 1;
		
		
		
		

		if (!empty($dptList)) {
			$i = 0;
			foreach ($dptList as $dpt) {
				$this->db->select("
					p.*, d.district_name, a.agency_name, dp.agency_name as dep_name");
				$this->db->from("tbl_user_project up");
				$this->db->join("tbl_project p", "p.project_id = up.project_id");
				
				$this->db->join("tbl_agency dp", "dp.agency_id = p.project_department_id", "left");
			
				$this->db->join("tbl_agency a", "a.agency_id = p.executing_agency_id", "left");
				
				$this->db->join("tbl_districts d", "d.id = p.project_districts_id", "left");
				$this->db->where("up.user_id", $userID);
				$this->db->where("up.allowed_status", 1);
				if ($userID != 1) $this->db->where("p.project_status", 1);
				
				if ($dpt->agency_id){ 
					if($type=='department'){
						$this->db->where("p.project_department_id", $dpt->agency_id);
					}else{
						$this->db->where("p.executing_agency_id", $dpt->agency_id);
					}
				}
				
				if (!empty($main_project_id) && is_array($main_project_id)){
					$this->db->where_in("p.project_id", $main_project_id);
				}else if(!empty($main_project_id) && !is_array($main_project_id)){
					$this->db->where("p.project_id", $main_project_id);
				}
				if (!empty($from_date) && !is_array($from_date)) {
					$this->db->where("DATE(p.updated_on) >=", date('Y-m-d', strtotime($from_date)));
				}

				if (!empty($to_date) && !is_array($to_date)) {
					$this->db->where("DATE(p.updated_on) <=", date('Y-m-d', strtotime($to_date)));
				}
					
					
				$this->db->group_by("p.project_id");

				$projects = $this->db->get()->result();

				foreach ($projects as $prj) {
					$rowNo++;
					$i++;
					
					$duration =!empty($prj->updated_on)?  $this->getDurationBetweenDates($prj->updated_on,date('Y-m-d'))['total_days']:'';
						
					$this->db->from('tbl_user');
					$this->db->where('tbl_user.user_id', $prj->updated_by);
					$query = $this->db->get();
					$useranme = $query->row_array();
					
					$created_on = date("d M Y H:i:s", strtotime($prj->created_on));
					$updated_on =  date("d M Y H:i:s", strtotime($prj->updated_on));
					$updated_by = trim(
						(isset($useranme['user_full_name']) ? $useranme['user_full_name'] : '') . ' ' .
						(isset($useranme['user_name']) ? $useranme['user_name'] : '')
					);
					if ($updated_by === '') {
						$updated_by = 'Unknown';
					}
					
					
					$sheet->setCellValue("A$rowNo", $i);
					$sheet->setCellValue("B$rowNo", $prj->dep_name);
					$sheet->setCellValue("C$rowNo", $prj->agency_name);
					$sheet->setCellValue("D$rowNo", $prj->district_name);
					$sheet->setCellValue("E$rowNo", $prj->project_title);
					$sheet->setCellValue("F$rowNo", $prj->project_id);
					$sheet->setCellValue("G$rowNo", $created_on);
					$sheet->setCellValue("H$rowNo", $updated_on);
					$sheet->setCellValue("I$rowNo", $duration);
					$sheet->setCellValue("J$rowNo", $updated_by);		
					
				}
			}
		} else {
			
			$sheet->mergeCells('A2:J2');
			$sheet->setCellValue("A2", 'Data not found');
		}

		
		$styleArray = [
			'borders' => [
				'allBorders' => [
					'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
					'color' => ['argb' => '000000'],
				],
			],
		];
		$spreadsheet->getActiveSheet()->getStyle("A1:J$rowNo")->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle("A1:J$rowNo")->getAlignment()
			->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		$style_cell = [
		   'alignment' => [
			   'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
			   'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
		   ]
		];
		$spreadsheet->getActiveSheet()->getStyle("A1:J$rowNo")->applyFromArray($style_cell);

		foreach ($columArr as $col) {
			$spreadsheet->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
		}

		$fileName = "project_added_last_updated_" . date('d_M_Y') . ".xlsx";
		$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
		ob_end_clean();
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');

	}
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	public function ProjectLastRemark()
    {
		
		$data = array();
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge($this->session->userdata('cv_user_id'),'','','','agency');
		
		$dpt_ids = "";
		$dpt_ids_arr = array_column($user_pro_list, 'executing_agency_id');
		$dpt_ids = implode(",",$dpt_ids_arr);
		if($dpt_ids != ''){
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
	
		$data['html'] = $this->AjaxDepartmentWiseProjectSummaryReport('no_json');
		$this->load->view('reports/ProjectLastRemark', $data);
		
		
	}
	
	
	
	public function AjaxProjectLastRemark($return_type = 'json_html')
	{
		$userID         = $this->session->userdata('cv_user_id');
		$dpt_id         = $this->input->post('dpt_id');
		$main_project_id= $this->input->post('project_id');
		$from_date= $this->input->post('from_date');
		$to_date= $this->input->post('to_date');
		$type = !empty($_POST['dep_type']) ? trim($_POST['dep_type']) : 'department';

		if(!empty($dpt_id)){
			$dpt_ids = implode(",", $dpt_id);
		}else{	
			$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge(
				$userID, '', $main_project_id, '', $type
			);

			$dpt_ids_arr = ($type == 'department')
				? array_column($user_pro_list, 'project_department_id')
				: array_column($user_pro_list, 'executing_agency_id');
		
			$dpt_ids = implode(",", $dpt_ids_arr);
			
		}
		
		$QrCond = $dpt_id ? " AND agency_id IN($dpt_ids)" : "";

		$data['list_type']     = 'dpt_data';
		$data['type']     = $type;
		$data['dpt_pro_list']  = [];

		// Get department list
		$dptList = $this->CustomMdl->rawQueryObject("
			SELECT agency_id, agency_name, agency_sort_name 
			FROM tbl_agency 
			WHERE agency_status=1 AND agency_role_id=4 $QrCond
		");
		// print_data($dptList);
		if (!empty($dptList)) {
			foreach ($dptList as $dpt) {
				$this->db->select("
					p.*, d.district_name, a.agency_name, dp.agency_name as dep_name");
				$this->db->from("tbl_user_project up");
				$this->db->join("tbl_project p", "p.project_id = up.project_id");
				$this->db->join("tbl_agency dp", "dp.agency_id = p.project_department_id", "left");
				$this->db->join("tbl_agency a", "a.agency_id = p.executing_agency_id", "left");
				$this->db->join("tbl_districts d", "d.id = p.project_districts_id", "left");
				//$this->db->join("tbl_project_donar_agency_mapping dm", "dm.project_id = p.project_id", "left");
				$this->db->where("up.user_id", $userID);
				$this->db->where("up.allowed_status", 1);
				if ($userID != 1) $this->db->where("p.project_status", 1);
				
				if ($dpt->agency_id){ 
					if($type=='department'){
						$this->db->where("p.project_department_id", $dpt->agency_id);
					}else{
						$this->db->where("p.executing_agency_id", $dpt->agency_id);
					}
				}
				
				if (!empty($main_project_id) && is_array($main_project_id)){
					$this->db->where_in("p.project_id", $main_project_id);
				}else if(!empty($main_project_id) && !is_array($main_project_id)){
					$this->db->where("p.project_id", $main_project_id);
				}
				
				if (!empty($from_date) && !is_array($from_date)) {
					$this->db->where("DATE(p.updated_on) >=", date('Y-m-d', strtotime($from_date)));
				}

				if (!empty($to_date) && !is_array($to_date)) {
					$this->db->where("DATE(p.updated_on) <=", date('Y-m-d', strtotime($to_date)));
				}
			
				$this->db->order_by("p.project_title");	
				$this->db->group_by("p.project_id");

				$projects = $this->db->get()->result();

				foreach ($projects as $prj) {
					
				
				$this->db->select('tbl_project_remark.*');
				$this->db->from('tbl_project_remark');
				
				$this->db->where('tbl_project_remark.fk_project_id', $prj->project_id);
				$this->db->order_by('tbl_project_remark.id', 'DESC');
				$this->db->limit(2);
				$query = $this->db->get();

				$remarks = $query->result_array();
				
				$last_remark = !empty($remarks[1]) ? $remarks[1] : null;
				$latest_remark = !empty($remarks[0]) ? $remarks[0] : null;
				
				$durationPrev = (!empty($last_remark['created_date']))
						? $this->getDurationBetweenDates($last_remark['created_date'], date('Y-m-d'))['total_days'] . " Days"
						: "";
				
				$duration = (!empty($latest_remark['created_date']))
						? $this->getDurationBetweenDates($latest_remark['created_date'], date('Y-m-d'))['total_days'] . " Days"
						: "";
						
						
					

		$conArray = array('department_id' => array($prj->project_department_id));
         $getProgressDetails = projectPhysicalProgressNew($prj->project_id, $conArray);
           
         $actualProgress   = isset($getProgressDetails[0]['actualProgress']) ? $getProgressDetails[0]['actualProgress'] : 0.00;
         $expectedProgress = isset($getProgressDetails[0]['requiredPercentage']) ? $getProgressDetails[0]['requiredPercentage'] : 0.00;				

				$data['dpt_pro_list'][] = [
					'department_name'  => $prj->dep_name,
					'agency_name'      => $prj->agency_name,
					'district_name'    => $prj->district_name,
					'project_title'    => $prj->project_title,
					'project_id'       => $prj->project_id,
					'project_cost'     => $prj->proposed_tentative_cost,
					'last_remark_date'       => $last_remark ? date("d M Y H:i:s", strtotime($last_remark['created_date'])) : '',
					'last_remark'       => $last_remark ? $last_remark['project_remark'] : '',
					'latest_remark_date'       => $latest_remark ? date("d M Y H:i:s", strtotime($latest_remark['created_date'])) : '',
					'latest_remark'       => $latest_remark ? $latest_remark['project_remark'] : '',
					'duration'       => $duration,
					'durationPrev'       => $durationPrev,
					'physical_progress'       => $actualProgress,
					'physical_progress_expected'       => $expectedProgress,
				];

				}
			}
		}

		// Final response
		$final['html'] = $this->load->view('reports/ajax/AjaxProjectProjectLastRemark', $data, true);
		if ($return_type == 'json_html') {
			echo json_encode($final); exit;
		}
		return $final['html'];
	}
	
	
	public function PdfProjectLastRemark($return_type = 'json_html')
	{
		
		//include_once(FCPATH . 'vendor/mpdf/lib/autoload.php');
		include_once(FCPATH . 'vendor/mpdfv2/lib/autoload.php');
		// $mpdf = new \Mpdf\Mpdf([
			// 'mode' => 'landscape', // Set orientation to landscape
			// 'format' => 'A4-L' ,  // Set the page format to A4 landscape,
			// 'margin_left'=> 1,
			// 'margin_right'=> 1,
			// 'margin_top'=> 25,
			// 'margin_bottom'=> 3,
		// ]);
		
		
		
		 $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
                    $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
                    $fontDirs = $defaultConfig['fontDir'];

                    $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
                    $fontData = $defaultFontConfig['fontdata'];

                    $mpdf = new \Mpdf\Mpdf([
                        'mode' => 'utf-8',
                        'format' => 'A4-L',
                        'fontDir' => array_merge($fontDirs, [
                            '/var/www/simhasth/public/vendor/mpdfv2/lib/mpdf/mpdf/ttfonts',
                        ]),
                        'fontdata' => $fontData + [
                            'noto' => [
                                'R' => 'NotoSans-Regular.ttf',
                                'B' => 'NotoSans-Regular.ttf',
                                'useOTL' => 0xFF,
                                'useKashida' => 75,
                            ],
                            'notodev' => [
                                'R' => 'NotoSansDevanagari-Regular.ttf',
                                'useOTL' => 0xFF,
                                'useKashida' => 75,
                            ]
                        ],
                        'default_font' => 'noto', // fallback font
                        'autoScriptToLang' => true,
                        'autoLangToFont' => true,
						'margin_left'=> 1,
						'margin_right'=> 1,
						'margin_top'=> 25,
						'margin_bottom'=> 3,
                    ]);
		
		
		
		
		
		$data=array();
		$filename = 'Project Wise Latest Remark Report'.date('d_M_Y');
		$data['headTitle'] = 'Project Wise Latest Remark Report';
		
		$userID         = $this->session->userdata('cv_user_id');
		$dpt_id         = $this->input->get('dpt_id');
		$main_project_id= $this->input->get('project_id');
		$from_date= $this->input->get('from_date');
		$to_date= $this->input->get('to_date');
		$type = !empty($_GET['dep_type']) ? trim($_GET['dep_type']) : 'department';
		if(!empty($main_project_id)){
		$main_project_id = explode(",",$main_project_id);
		}
		
		if(!empty($dpt_id)){
			$dpt_ids = $dpt_id;
		}else{	
			$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge(
				$userID, '', $main_project_id, '', $type
			);

			$dpt_ids_arr = ($type == 'department')
				? array_column($user_pro_list, 'project_department_id')
				: array_column($user_pro_list, 'executing_agency_id');
		
			$dpt_ids = implode(",", $dpt_ids_arr);
			
		}
		
		$QrCond = $dpt_id ? " AND agency_id IN($dpt_ids)" : "";
		
		

		$data['list_type']     = 'dpt_data';
		$data['dpt_pro_list']  = [];
		$data['type']     = $type;

		// Get department list
		$dptList = $this->CustomMdl->rawQueryObject("
			SELECT agency_id, agency_name, agency_sort_name 
			FROM tbl_agency 
			WHERE agency_status=1 AND agency_role_id=4 $QrCond
		");

		if (!empty($dptList)) {
			foreach ($dptList as $dpt) {
				$this->db->select("
					p.*, d.district_name, a.agency_name, dp.agency_name as dep_name");
				$this->db->from("tbl_user_project up");
				$this->db->join("tbl_project p", "p.project_id = up.project_id");
				
				$this->db->join("tbl_agency dp", "dp.agency_id = p.project_department_id", "left");
			
				$this->db->join("tbl_agency a", "a.agency_id = p.executing_agency_id", "left");
				
				$this->db->join("tbl_districts d", "d.id = p.project_districts_id", "left");
				//$this->db->join("tbl_project_donar_agency_mapping dm", "dm.project_id = p.project_id", "left");
				$this->db->where("up.user_id", $userID);
				$this->db->where("up.allowed_status", 1);
				if ($userID != 1) $this->db->where("p.project_status", 1);
				
				if ($dpt->agency_id){ 
					if($type=='department'){
						$this->db->where("p.project_department_id", $dpt->agency_id);
					}else{
						$this->db->where("p.executing_agency_id", $dpt->agency_id);
					}
				}
				
				if (!empty($main_project_id) && is_array($main_project_id)){
					$this->db->where_in("p.project_id", $main_project_id);
				}else if(!empty($main_project_id) && !is_array($main_project_id)){
					$this->db->where("p.project_id", $main_project_id);
				}
				
				if (!empty($from_date) && !is_array($from_date)) {
					$this->db->where("DATE(p.updated_on) >=", date('Y-m-d', strtotime($from_date)));
				}

				if (!empty($to_date) && !is_array($to_date)) {
					$this->db->where("DATE(p.updated_on) <=", date('Y-m-d', strtotime($to_date)));
				}
					
					
				$this->db->group_by("p.project_id");

				$projects = $this->db->get()->result();

				foreach ($projects as $prj) {
					
						
					$this->db->select('tbl_project_remark.*');
					$this->db->from('tbl_project_remark');
					
					$this->db->where('tbl_project_remark.fk_project_id', $prj->project_id);
					$this->db->order_by('tbl_project_remark.id', 'DESC');
					$this->db->limit(2);
					$query = $this->db->get();

					$remarks = $query->result_array();
					
					$last_remark = !empty($remarks[1]) ? $remarks[1] : null;
					$latest_remark = !empty($remarks[0]) ? $remarks[0] : null;
					
					$durationPrev = (!empty($last_remark['created_date']))
						? $this->getDurationBetweenDates($last_remark['created_date'], date('Y-m-d'))['total_days'] . " Days"
						: "";
					
					$duration = (!empty($latest_remark['created_date']))
						? $this->getDurationBetweenDates($latest_remark['created_date'], date('Y-m-d'))['total_days'] . " Days"
						: "";
					// $progressArr = $this->projectPhysicalProgressNew($prj->project_id, ['department_id'=> [$prj->project_department_id], 'start_date' => $prj->project_start_date, 'end_date' => $prj->project_completion_date]);

		 $conArray = array('department_id' => array($prj->project_department_id));
         $getProgressDetails = projectPhysicalProgressNew($prj->project_id, $conArray);
           
         $actualProgress   = isset($getProgressDetails[0]['actualProgress']) ? $getProgressDetails[0]['actualProgress'] : 0.00;
         $expectedProgress = isset($getProgressDetails[0]['requiredPercentage']) ? $getProgressDetails[0]['requiredPercentage'] : 0.00;

					

					$data['dpt_pro_list'][] = [
						'department_name'  => $prj->dep_name,
						'agency_name'      => $prj->agency_name,
						'district_name'    => $prj->district_name,
						'project_title'    => $prj->project_title,
						'project_id'       => $prj->project_id,
						'project_cost'     => $prj->proposed_tentative_cost,
						'last_remark_date'       => $last_remark ? date("d M Y H:i:s", strtotime($last_remark['created_date'])) : '',
						'last_remark'       => $last_remark ? $last_remark['project_remark'] : '',
						'latest_remark_date'       => $latest_remark ? date("d M Y H:i:s", strtotime($latest_remark['created_date'])) : '',
						'latest_remark'       => $latest_remark ? $latest_remark['project_remark'] : '',
						'duration'       => $duration,
						'durationPrev'       => $durationPrev,
						'physical_progress'       => $actualProgress,
						'physical_progress_expected'       => $expectedProgress,
					];
					
				
				}
			}
		}

		
		$html = $this->load->view('reports/PdfProjectLastRemark',$data, true);
		//echo $html; exit;
		$headerpdf=$this->load->view('reports/pdf_header',$data, true);
		$mpdf->SetHTMLHeader($headerpdf);
		$mpdf->WriteHTML($html);
		$mpdf->Output($filename.'.pdf','D');
	}
	
	
	
	public function ProjectLastRemarkExcel($return_type = 'json_html')
	{
		$userID         = $this->session->userdata('cv_user_id');
		$dpt_id         = $this->input->get('dpt_id');
		$main_project_id= $this->input->get('project_id');
		$from_date= $this->input->get('from_date');
		$to_date= $this->input->get('to_date');
		$type = !empty($_GET['dep_type']) ? trim($_GET['dep_type']) : 'department';

		
		if(!empty($dpt_id)){
			$dpt_ids =  $dpt_id;
		}else{	
			$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge(
				$userID, '', $main_project_id, '', $type
			);

			$dpt_ids_arr = ($type == 'department')
				? array_column($user_pro_list, 'project_department_id')
				: array_column($user_pro_list, 'executing_agency_id');
		
			$dpt_ids = implode(",", $dpt_ids_arr);
			
		}
		
		$QrCond = $dpt_id ? " AND agency_id IN($dpt_ids)" : "";
		
		

		$data['list_type']     = 'dpt_data';
		$data['dpt_pro_list']  = [];

		// Get department list
		$dptList = $this->CustomMdl->rawQueryObject("
			SELECT agency_id, agency_name, agency_sort_name 
			FROM tbl_agency 
			WHERE agency_status=1 AND agency_role_id=4 $QrCond
		");
		
		
		
		include_once(FCPATH . 'vendor/excel/autoload.php');
		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('report');
		
		
		$sheet->mergeCells('A1:L1');
		$sheet->setCellValue("A1", 'Simhasth Ujjain 2028 PMIS');

		$sheet->mergeCells('A2:L2');
		$sheet->setCellValue("A2", 'Project Wise Latest Remark Report');

		$sheet->mergeCells('A3:L3');
		$sheet->setCellValue("A3", 'Date : ' . date('d-m-Y'));
		
		
		$sheet->getStyle('A1:A3')->getFont()->setBold(true)->setSize(14);
		$sheet->getStyle('A1:A3')->getAlignment()
			->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
			->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

		// Add some spacing after titles
		$rowNo = 4;
		
		
		

		$columArr = range('A', 'AA');
		$columArr = array_merge($columArr, ['AA','AB','AC','AD']); // extend for safety

		// ---- COLUMN HEADERS ----
		$sheet->setCellValue('A' . $rowNo, 'S No.');
		$sheet->setCellValue('B' . $rowNo, 'Name of Department');
		$sheet->setCellValue('C' . $rowNo, 'Name Of Agency');
		$sheet->setCellValue('D' . $rowNo, 'Name Of Project');
		$sheet->setCellValue('E' . $rowNo, 'Project Cost');
		
		$sheet->setCellValue('F' . $rowNo, 'Actual physical Progress');
		$sheet->setCellValue('G' . $rowNo, 'Expected physical Progress');
		
		$sheet->setCellValue('H' . $rowNo, 'Previous remark');
		$sheet->setCellValue('I' . $rowNo, 'Previous remark Date');
		$sheet->setCellValue('J' . $rowNo, 'Latest Remark');
		$sheet->setCellValue('K' . $rowNo, 'Latest Remark Date');
		$sheet->setCellValue('L' . $rowNo, 'Since Latest Remark Days');

		$sheet->getStyle("A{$rowNo}:L{$rowNo}")->getFont()->setBold(true);
		$sheet->getStyle("A{$rowNo}:L{$rowNo}")->getFill()
			->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
			->getStartColor()->setARGB('80F5CAAC');
		$sheet->getStyle("A{$rowNo}:L{$rowNo}")->getAlignment()
			->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER)
			->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		// Data rows start below headers
		//$rowNo++;
		
		
		
		

		if (!empty($dptList)) {
			$i = 0;
			foreach ($dptList as $dpt) {
				$this->db->select("
					p.*, d.district_name, a.agency_name, dp.agency_name as dep_name");
				$this->db->from("tbl_user_project up");
				$this->db->join("tbl_project p", "p.project_id = up.project_id");
				
				$this->db->join("tbl_agency dp", "dp.agency_id = p.project_department_id", "left");
			
				$this->db->join("tbl_agency a", "a.agency_id = p.executing_agency_id", "left");
				
				$this->db->join("tbl_districts d", "d.id = p.project_districts_id", "left");
				$this->db->where("up.user_id", $userID);
				$this->db->where("up.allowed_status", 1);
				if ($userID != 1) $this->db->where("p.project_status", 1);
				
				if ($dpt->agency_id){ 
					if($type=='department'){
						$this->db->where("p.project_department_id", $dpt->agency_id);
					}else{
						$this->db->where("p.executing_agency_id", $dpt->agency_id);
					}
				}
				
				if (!empty($main_project_id) && is_array($main_project_id)){
					$this->db->where_in("p.project_id", $main_project_id);
				}else if(!empty($main_project_id) && !is_array($main_project_id)){
					$this->db->where("p.project_id", $main_project_id);
				}
				if (!empty($from_date) && !is_array($from_date)) {
					$this->db->where("DATE(p.updated_on) >=", date('Y-m-d', strtotime($from_date)));
				}

				if (!empty($to_date) && !is_array($to_date)) {
					$this->db->where("DATE(p.updated_on) <=", date('Y-m-d', strtotime($to_date)));
				}
					
					
				$this->db->group_by("p.project_id");

				$projects = $this->db->get()->result();

				foreach ($projects as $prj) {
					$rowNo++;
					$i++;
					
					$this->db->select('tbl_project_remark.*');
					$this->db->from('tbl_project_remark');
					
					$this->db->where('tbl_project_remark.fk_project_id', $prj->project_id);
					$this->db->order_by('tbl_project_remark.id', 'DESC');
					$this->db->limit(2);
					$query = $this->db->get();

					$remarks = $query->result_array();
					
					$last_remark = !empty($remarks[1]) ? $remarks[1] : null;
					$latest_remark = !empty($remarks[0]) ? $remarks[0] : null;
					
					
					$duration = (!empty($latest_remark['created_date']))
						? $this->getDurationBetweenDates($latest_remark['created_date'], date('Y-m-d'))['total_days'] . " Days"
						: "";
					

				 $conArray = array('department_id' => array($prj->project_department_id));
				 $getProgressDetails = projectPhysicalProgressNew($prj->project_id, $conArray);
				   
				 $actualProgress   = isset($getProgressDetails[0]['actualProgress']) ? $getProgressDetails[0]['actualProgress'] : 0.00;
				 $expectedProgress = isset($getProgressDetails[0]['requiredPercentage']) ? $getProgressDetails[0]['requiredPercentage'] : 0.00;	
					
					

					$sheet->setCellValue("A$rowNo", $i);
					$sheet->setCellValue("B$rowNo", $prj->dep_name);
					$sheet->setCellValue("C$rowNo", $prj->agency_name);
					$sheet->setCellValue("D$rowNo", $prj->project_title);
					$sheet->setCellValue("E$rowNo", $this->formatINR($prj->proposed_tentative_cost));
					$sheet->setCellValue("F$rowNo", $actualProgress);
					$sheet->setCellValue("G$rowNo", $expectedProgress);
					$sheet->setCellValue("H$rowNo", $last_remark ? $last_remark['project_remark'] : '');
					$sheet->setCellValue("I$rowNo", $last_remark ? date("d M Y H:i:s", strtotime($last_remark['created_date'])) : '');
					$sheet->setCellValue("J$rowNo", $latest_remark ? $latest_remark['project_remark'] : '');
					$sheet->setCellValue("K$rowNo", $latest_remark ? date("d M Y H:i:s", strtotime($latest_remark['created_date'])) : '');	
					$sheet->setCellValue("L$rowNo", $duration);	
					
				}
			}
		} else {
			
			$sheet->mergeCells('A2:I2');
			$sheet->setCellValue("A2", 'Data not found');
		}

		
		$styleArray = [
			'borders' => [
				'allBorders' => [
					'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
					'color' => ['argb' => '000000'],
				],
			],
		];
		$spreadsheet->getActiveSheet()->getStyle("A1:L$rowNo")->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle("A1:L$rowNo")->getAlignment()
			->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		$style_cell = [
		   'alignment' => [
			   'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
			   'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
		   ]
		];
		$spreadsheet->getActiveSheet()->getStyle("A1:L$rowNo")->applyFromArray($style_cell);

		foreach ($columArr as $col) {
			$spreadsheet->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
		}

		$fileName = "project_last_Remark_" . date('d_M_Y') . ".xlsx";
		$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
		ob_end_clean();
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');

	}
	
	
	
	
	
	
	///  LAST LOGIN report
	
	public function LastLoginReport()
    {
		
		$data = array();
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge($this->session->userdata('cv_user_id'),'','','','department');
		
		
		$dpt_ids = "";
		$dpt_ids_arr = array_column($user_pro_list, 'project_department_id');
		$dpt_ids = implode(",",$dpt_ids_arr);
		if($dpt_ids != ''){
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
	
		$data['html'] = $this->AjaxLastLogin('no_json');
		$this->load->view('reports/LastLoginReport', $data);
		
		
	}
	
	
	
	public function AjaxLastLogin($return_type = 'json_html')
	{
		$userID         = $this->session->userdata('cv_user_id');
		$dpt_id         = $this->input->post('dpt_id');
		$main_project_id= $this->input->post('project_id');
		$from_date= $this->input->post('from_date');
		$to_date= $this->input->post('to_date');
		$type = !empty($_POST['dep_type']) ? trim($_POST['dep_type']) : 'department';

		if(!empty($dpt_id)){
			$dpt_ids = implode(",", $dpt_id);
		}else{	
			$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge(
				$userID, '', $main_project_id, '', $type
			);

			$dpt_ids_arr = ($type == 'department')
				? array_column($user_pro_list, 'project_department_id')
				: array_column($user_pro_list, 'executing_agency_id');
		
			$dpt_ids = implode(",", $dpt_ids_arr);
			
		}
		
		$QrCond = $dpt_id ? " AND agency_id IN($dpt_ids)" : "";
		
		

		$data['list_type']     = 'dpt_data';
		$data['dpt_pro_list']  = [];

		// Get department list
		$dptList = $this->CustomMdl->rawQueryObject("
			SELECT agency_id, agency_name, agency_sort_name 
			FROM tbl_agency 
			WHERE agency_status=1 AND agency_role_id=4 $QrCond
		");
		
		
		$query = $this->db->query("
            SELECT 
                u.user_id,
                a.agency_name,
                u.user_full_name,
                u.user_designation,
                u.user_email,
                u.user_name,
                u.user_mobile,
                u.login_time,
                DATEDIFF(CURDATE(), DATE(u.login_time)) AS login_days
            FROM tbl_user u
            LEFT JOIN tbl_agency a ON a.agency_id = u.agency_id
            WHERE u.user_delete_status = 'no'
            ORDER BY u.login_time DESC
        ");

        $data['user_list'] = $query->result_array();
		
		
		


		// Final response
		$final['html'] = $this->load->view('reports/ajax/AjaxLastLoginReport', $data, true);
		if ($return_type == 'json_html') {
			echo json_encode($final); exit;
		}
		return $final['html'];
	}
	
	
	public function PdfLastLogin($return_type = 'json_html')
	{
		
		//include_once(FCPATH . 'vendor/mpdf/lib/autoload.php');
		include_once(FCPATH . 'vendor/mpdfv2/lib/autoload.php');
		// $mpdf = new \Mpdf\Mpdf([
			// 'mode' => 'landscape', // Set orientation to landscape
			// 'format' => 'A4-L' ,  // Set the page format to A4 landscape,
			// 'margin_left'=> 1,
			// 'margin_right'=> 1,
			// 'margin_top'=> 25,
			// 'margin_bottom'=> 3,
		// ]);
		
		
		
		 $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
                    $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
                    $fontDirs = $defaultConfig['fontDir'];

                    $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
                    $fontData = $defaultFontConfig['fontdata'];

                    $mpdf = new \Mpdf\Mpdf([
                        'mode' => 'utf-8',
                        'format' => 'A4',
                        'fontDir' => array_merge($fontDirs, [
                            '/var/www/simhasth/public/vendor/mpdfv2/lib/mpdf/mpdf/ttfonts',
                        ]),
                        'fontdata' => $fontData + [
                            'noto' => [
                                'R' => 'NotoSans-Regular.ttf',
                                'B' => 'NotoSans-Regular.ttf',
                                'useOTL' => 0xFF,
                                'useKashida' => 75,
                            ],
                            'notodev' => [
                                'R' => 'NotoSansDevanagari-Regular.ttf',
                                'useOTL' => 0xFF,
                                'useKashida' => 75,
                            ]
                        ],
                        'default_font' => 'noto', // fallback font
                        'autoScriptToLang' => true,
                        'autoLangToFont' => true,
						'margin_left'=> 1,
						'margin_right'=> 1,
						'margin_top'=> 25,
						'margin_bottom'=> 3,
                    ]);
		
		
		
		
		
		$data=array();
		$filename = 'Last Login Report '.date('d_M_Y');
		$data['headTitle'] = 'Last Login Report';
		
		$userID         = $this->session->userdata('cv_user_id');
		$dpt_id         = $this->input->get('dpt_id');
		$main_project_id= $this->input->get('project_id');
		$from_date= $this->input->get('from_date');
		$to_date= $this->input->get('to_date');
		$type = !empty($_GET['dep_type']) ? trim($_GET['dep_type']) : 'department';
		if(!empty($main_project_id)){
		$main_project_id = explode(",",$main_project_id);
		}
		
		
		
		$QrCond = $dpt_id ? " AND agency_id IN($dpt_ids)" : "";
		
		$query = $this->db->query("
            SELECT 
                u.user_id,
                a.agency_name,
                u.user_full_name,
                u.user_designation,
                u.user_email,
                u.user_name,
                u.user_mobile,
                u.login_time,
                DATEDIFF(CURDATE(), DATE(u.login_time)) AS login_days
            FROM tbl_user u
            LEFT JOIN tbl_agency a ON a.agency_id = u.agency_id
            WHERE u.user_delete_status = 'no'
            ORDER BY u.login_time DESC
        ");
		$data['user_list'] = $query->result_array();
		

		
		$html = $this->load->view('reports/PdfLastLoginReport',$data, true);
		$headerpdf=$this->load->view('reports/pdf_header',$data, true);
		$mpdf->SetHTMLHeader($headerpdf);
		$mpdf->WriteHTML($html);
		$mpdf->Output($filename.'.pdf','D');
	}
	
	
	
	public function LastLoginReportExcel($return_type = 'json_html')
	{
		$userID         = $this->session->userdata('cv_user_id');
		$dpt_id         = $this->input->get('dpt_id');
		$main_project_id= $this->input->get('project_id');
		
		$query = $this->db->query("
            SELECT 
                u.user_id,
                a.agency_name,
                u.user_full_name,
                u.user_designation,
                u.user_email,
                u.user_name,
                u.user_mobile,
                u.login_time,
                DATEDIFF(CURDATE(), DATE(u.login_time)) AS login_days
            FROM tbl_user u
            LEFT JOIN tbl_agency a ON a.agency_id = u.agency_id
            WHERE u.user_delete_status = 'no'
            ORDER BY u.login_time DESC
        ");

        $dptList = $query->result_array();
		
		
		
		include_once(FCPATH . 'vendor/excel/autoload.php');
		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('report');
		
		
		$sheet->mergeCells('A1:I1');
		$sheet->setCellValue("A1", 'Simhasth Ujjain 2028 PMIS');

		$sheet->mergeCells('A2:I2');
		$sheet->setCellValue("A2", 'Last Login Report');

		$sheet->mergeCells('A3:I3');
		$sheet->setCellValue("A3", 'Date : ' . date('d-m-Y'));
		
		
		$sheet->getStyle('A1:A3')->getFont()->setBold(true)->setSize(14);
		$sheet->getStyle('A1:A3')->getAlignment()
			->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
			->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

		// Add some spacing after titles
		$rowNo = 4;
		
		
		

		$columArr = range('A', 'AA');
		$columArr = array_merge($columArr, ['AA','AB','AC','AD']); // extend for safety

		// ---- COLUMN HEADERS ----
		$sheet->setCellValue('A' . $rowNo, 'S No.');
		$sheet->setCellValue('B' . $rowNo, 'Agency Name');
		$sheet->setCellValue('C' . $rowNo, 'User Name');
		$sheet->setCellValue('D' . $rowNo, 'Designation');
		$sheet->setCellValue('E' . $rowNo, 'Email ID');
		$sheet->setCellValue('F' . $rowNo, 'User Name');
		$sheet->setCellValue('G' . $rowNo, 'Mobile No.');
		$sheet->setCellValue('H' . $rowNo, 'Last Login Date & Time');
		$sheet->setCellValue('I' . $rowNo, 'Login Days');

		$sheet->getStyle("A{$rowNo}:I{$rowNo}")->getFont()->setBold(true);
		$sheet->getStyle("A{$rowNo}:I{$rowNo}")->getFill()
			->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
			->getStartColor()->setARGB('80F5CAAC');
		$sheet->getStyle("A{$rowNo}:I{$rowNo}")->getAlignment()
			->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER)
			->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		// Data rows start below headers
		//$rowNo++;
		

		if (!empty($dptList)) {
			$i = 0;
			foreach ($dptList as $user) {
					$rowNo++;
					$i++;
					
				if($user['login_time'] == '0000-00-00 00:00:00' || empty($user['login_time'])){
					$last_login = "Never Logged In";
					$days_since = "-";
				} else {
					$last_login = date("d-m-Y H:i:s", strtotime($user['login_time']));
					$days_since = floor((time() - strtotime($user['login_time'])) / (60*60*24));
				}
				
					$sheet->setCellValue("A$rowNo", $i);
					$sheet->setCellValue("B$rowNo", $user['agency_name']);
					$sheet->setCellValue("C$rowNo", $user['user_full_name']);
					$sheet->setCellValue("D$rowNo", $user['user_designation']);
					$sheet->setCellValue("E$rowNo", $user['user_email']);
					$sheet->setCellValue("F$rowNo", $user['user_name']);
					$sheet->setCellValue("G$rowNo", $user['user_mobile']);
					$sheet->setCellValue("H$rowNo", $last_login);
					$sheet->setCellValue("I$rowNo", $days_since);	
					
			}
		} else {
			
			$sheet->mergeCells('A2:I2');
			$sheet->setCellValue("A2", 'Data not found');
		}

		
		$styleArray = [
			'borders' => [
				'allBorders' => [
					'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
					'color' => ['argb' => '000000'],
				],
			],
		];
		$spreadsheet->getActiveSheet()->getStyle("A1:I$rowNo")->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle("A1:I$rowNo")->getAlignment()
			->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		$style_cell = [
		   'alignment' => [
			   'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
			   'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
		   ]
		];
		$spreadsheet->getActiveSheet()->getStyle("A1:I$rowNo")->applyFromArray($style_cell);

		foreach ($columArr as $col) {
			$spreadsheet->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
		}

		$fileName = "last_login_report_" . date('d_M_Y') . ".xlsx";
		$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
		ob_end_clean();
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');

	}
	
	
	
	
	
	
	
	
	
	
	
	private function formatINR($number) {
    $number = preg_replace('/[^\d]/', '', $number); // remove any non-digit
    $explrestunits = "" ;
    if(strlen($number) > 3) {
        $lastthree = substr($number, -3);
        $restunits = substr($number, 0, -3);
        $restunits = (strlen($restunits) % 2 == 1) ? "0".$restunits : $restunits;
        $expunit = str_split($restunits, 2);
        foreach($expunit as $key => $value){
            if($key == 0){
                $explrestunits .= intval($value).","; 
            } else {
                $explrestunits .= $value.",";
            }
        }
        $thecash = $explrestunits.$lastthree;
    } else {
        $thecash = $number;
    }
    return $thecash;
}
	
	
	
	// Daily Report
	
	
	
	
	public function DailyReport()
    {
		
		$data = array();
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge($this->session->userdata('cv_user_id'),'','','','department');
		
		
		$dpt_ids = "";
		$dpt_ids_arr = array_column($user_pro_list, 'project_department_id');
		$dpt_ids = implode(",",$dpt_ids_arr);
		if($dpt_ids != ''){
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
	
		//$data['html'] = $this->AjaxDepartmentWiseProjectSummaryReport('no_json');
		
		$filters['user_id'] = $this->session->userdata('cv_user_id');
		$db = $this->db;
//administrative_sanction
    $sql = "
    SELECT 
        d.id AS district_id,
        d.district_name,
        SUM(CASE WHEN p.division_committee_approval = 2 THEN 1 ELSE 0 END) AS division_pending,
        SUM(CASE WHEN p.committee_approval = 2 THEN 1 ELSE 0 END) AS cs_pending,
        SUM(CASE WHEN p.mantri_approval = 1 THEN 1 ELSE 0 END) AS mantri_pending,
        SUM(CASE WHEN p.sfc_efc_psc_approvals = 2 THEN 1 ELSE 0 END) AS sfc_pending,
        SUM(CASE WHEN p.dpr_status = 1 THEN 1 ELSE 0 END) AS dpr_pending,
        SUM(CASE WHEN p.dpr_status = 4 THEN 1 ELSE 0 END) AS dpr_not_rquired,
		COUNT(DISTINCT CASE WHEN p.tender_published = 0 OR p.tender_published IS NULL THEN p.project_id END) AS tender_published,
        SUM(CASE WHEN p.dpr_status = 2 AND p.technical_sanction = 2 THEN 1 ELSE 0 END) AS tech_sanction_pending,
        SUM(CASE WHEN p.dpr_status = 2 AND p.technical_sanction = 1 AND p.administrative_sanction = 2 THEN 1 ELSE 0 END) AS admin_sanction_pending,
        SUM(CASE WHEN p.tender_closing_date IS NOT NULL 
                  AND p.tender_closing_date < CURDATE() 
                  AND (p.technical_evaluation IS NULL OR p.technical_evaluation = 0) 
                 THEN 1 ELSE 0 END) AS tech_eval_pending,
        SUM(CASE WHEN p.technical_evaluation = 1 AND (p.financial_evaluation = 0 OR p.financial_evaluation IS NULL)
                 THEN 1 ELSE 0 END) AS fin_eval_pending,
        SUM(CASE WHEN p.technical_evaluation = 1 AND (p.financial_sanction = 0 OR p.financial_sanction IS NULL)
                 THEN 1 ELSE 0 END) AS fin_sanction_pending,
        SUM(CASE WHEN p.financial_sanction = 1 AND (p.loi_issued = 0 OR p.loi_issued IS NULL)
                 THEN 1 ELSE 0 END) AS loi_pending,
        SUM(CASE WHEN p.loi_issued = 1 AND (p.agreement_signed = 0 OR p.agreement_signed IS NULL)
                 THEN 1 ELSE 0 END) AS agreement_pending,
        SUM(CASE WHEN p.agreement_signed = 1 AND (p.work_order_issued = 0 OR p.work_order_issued IS NULL)
                 THEN 1 ELSE 0 END) AS work_order_pending,
		COUNT(DISTINCT CASE WHEN p.work_order_issued = 1 AND (p.implementation_start = 0 OR p.implementation_start IS NULL)
			 THEN p.project_id END) AS project_plan_pending,
		COUNT(DISTINCT CASE WHEN p.work_order_issued = 1 AND (p.physical_progress = 0 OR p.physical_progress IS NULL)
			 THEN p.project_id END) AS no_physical_progress,
        SUM(CASE WHEN p.administrative_sanction = 2 THEN 1 ELSE 0 END) AS administrative_sanction_pending,
       
	   SUM(CASE WHEN p.dpr_status = 4 AND p.tender_successful = 1 THEN 1 ELSE 0 END) AS tender_successful_pending,
        
		SUM(CASE WHEN (p.work_order_issued = 0 OR p.work_order_issued IS NULL) AND p.physical_progress > 0 THEN 1 ELSE 0 END) AS physical_progress
    FROM tbl_districts d
    LEFT JOIN tbl_project p ON FIND_IN_SET(d.id, p.project_districts_id) > 0
    LEFT JOIN tbl_user_project up ON up.project_id = p.project_id
    WHERE up.user_id = " . (int)$filters['user_id'] . " 
      AND up.allowed_status = 1
    GROUP BY d.id
    ORDER BY d.district_name ASC
    ";

    $query = $db->query($sql);
    $data['summary'] =  $query->result_array();
		
		
		
		$this->load->view('reports/DailyReport', $data);
		
		
	}
	
	
	
	
	private function getPendingCountsForDailyReport($filters)
	{
		$result = [
			'cs_pending' => 0,
			'mantri_pending' => 0,
			'sfc_pending' => 0,
			'dpr_pending' => 0,
			'tech_sanction_pending' => 0,
			'admin_sanction_pending' => 0,
			'tech_eval_pending' => 0,
			'fin_eval_pending' => 0,
			'fin_sanction_pending' => 0,
			'loi_pending' => 0,
			'agreement_pending' => 0,
			'work_order_pending' => 0,
			'project_plan_pending' => 0,
			'no_physical_progress' => 0,
			'administrative_sanction_pending' => 0,
			'tender_successful_pending' => 0,
			'physical_progress_pending' => 0
		];

		$this->db->select('*')
			->from('tbl_project')
			->join('tbl_user_project', 'tbl_user_project.project_id = tbl_project.project_id')
			->where('tbl_user_project.user_id', $filters['user_id'])
			->where('tbl_user_project.allowed_status', 1);

		// if ($filters['type'] == 'department') {
			// $this->db->where('tbl_project.project_department_id', $filters['department_id']);
		// } else {
			// $this->db->where('tbl_project.executing_agency_id', $filters['department_id']);
		// }
		// if (!empty($filters['main_project_id'])) {
		//	$this->db->where('tbl_project.project_id', $filters['main_project_id']);
		// }

		$projects = $this->db->get()->result();

		foreach ($projects as $p) {
			// CS Committee pending
			if ($p->committee_approval == 2) $result['cs_pending']++;

			// Mantri pending
			if ($p->mantri_approval == 1) $result['mantri_pending']++;

			// SFC/EFC/PSC pending
			if ($p->sfc_efc_psc_approvals == 2) $result['sfc_pending']++;

			// DPR pending
			if ($p->dpr_status == 1) $result['dpr_pending']++;

			// Tech sanction pending (only for DPR prepared = 2)
			if ($p->dpr_status == 2 && $p->technical_sanction == 2) $result['tech_sanction_pending']++;

			// Admin sanction pending (only for DPR prepared = 2)
			if ($p->dpr_status == 2 && $p->administrative_sanction == 2) $result['admin_sanction_pending']++;

			// Technical evaluation pending (when tender closing date passed and no tech eval yet)
			if (!empty($p->tender_closing_date) && strtotime($p->tender_closing_date) < time() && empty($p->technical_evaluation)) {
				$result['tech_eval_pending']++;
			}

			// Financial evaluation pending (when tech eval completed but financial eval not done)
			if ($p->technical_evaluation == 1 && $p->financial_evaluation == 0) {
				$result['fin_eval_pending']++;
			}

			// Financial sanction pending (when tech eval completed but financial sanction not done)
			if ($p->technical_evaluation == 1 && $p->financial_sanction == 0) {
				$result['fin_sanction_pending']++;
			}

			// LOI pending (when financial sanction done but LOI not issued)
			if ($p->financial_sanction == 1 && $p->loi_issued == 0) {
				$result['loi_pending']++;
			}

			// Agreement pending (when LOI issued but agreement not signed)
			if ($p->loi_issued == 1 && $p->agreement_signed == 0) {
				$result['agreement_pending']++;
			}

			// Work order pending (when agreement signed but work order not issued)
			if ($p->agreement_signed == 1 && $p->work_order_issued == 0) {
				$result['work_order_pending']++;
			}

			// Project plan pending (when work order issued but implementation_start = 0)
			if ($p->work_order_issued == 1 && $p->implementation_start == 0) {
				$result['project_plan_pending']++;
			}

			// No physical progress (when work order issued but physical_progress = 0)
			if ($p->work_order_issued == 1 && (empty($p->physical_progress) || $p->physical_progress == 0)) {
				$result['no_physical_progress']++;
			}
			
			
			if ($p->administrative_sanction == 2) $result['administrative_sanction_pending']++;
			
			if ($p->tender_successful != 1) $result['tender_successful_pending']++;
			
			if ($p->physical_progress < 1) $result['physical_progress_pending']++;
			
		}

		return $result;
	}
	
	public function getReportData(){
		$userID         = $this->session->userdata('cv_user_id');
		$dpt_id         = $this->input->post('dpt_id');
		$keydata	= $this->input->post('keydata');
		
		if($keydata=='division_pending'){
			echo $this->AjaxDailyReport();
		}else if($keydata=='cs_pending'){
			echo $this->AjaxDailyReportCSCommitteeApprovalPending();
		}else if($keydata=='mantri_pending'){
			echo $this->AjaxDailyReportMantriParishadApprovalPending();
		}else if($keydata=='dpr_pending'){
			echo $this->AjaxDailyReportDPRUnderPreparation();
		}else if($keydata=='dpr_not_rquired'){
			echo $this->AjaxDailyReportMarkedDPRNotRequired();
		}else if($keydata=='tender_successful_pending'){
			echo $this->AjaxDailyReportTenderPublishedWithoutDPR();
		}else if($keydata=='tender_published'){
			echo $this->AjaxDailyReportTenderNotPublished();
		}else if($keydata=='project_plan_pending' || $keydata=='no_physical_progress'){
			echo $this->AjaxDailyReportWorkOrderPendingDetails($keydata);
		}
		
		
	}

	public function AjaxDailyReportWorkOrderPendingDetails($keydata)
	{
		$detailConfig = [
			'project_plan_pending' => [
				'condition' => '(p.implementation_start = 0 OR p.implementation_start IS NULL)',
				'heading' => 'Project Plan Not Updated (WO Issued)',
				'status_heading' => 'Implementation Started',
				'status_field' => 'implementation_start'
			],
			'no_physical_progress' => [
				'condition' => '(p.physical_progress = 0 OR p.physical_progress IS NULL)',
				'heading' => 'No Physical Progress (WO Issued)',
				'status_heading' => 'Physical Progress',
				'status_field' => 'physical_progress'
			]
		];

		if (!isset($detailConfig[$keydata])) {
			return '';
		}

		$config = $detailConfig[$keydata];
		$user_id = (int)$this->session->userdata('cv_user_id');
		$sql = "
		SELECT
			d.id AS district_id,
			d.district_name,
			p.*,
			aj.agency_name,
			budg.agency_name AS budget_head
		FROM tbl_districts d
		LEFT JOIN tbl_project p ON FIND_IN_SET(d.id, p.project_districts_id) > 0
		LEFT JOIN tbl_agency aj ON aj.agency_id = p.executing_agency_id
		LEFT JOIN tbl_project_donar_agency_mapping donar ON donar.project_id = p.project_id
		LEFT JOIN tbl_agency budg ON budg.agency_id = donar.agency_id
		LEFT JOIN tbl_user_project up ON up.project_id = p.project_id
		WHERE up.user_id = {$user_id}
		  AND up.allowed_status = 1
		  AND p.work_order_issued = 1
		  AND {$config['condition']}
		GROUP BY d.id, p.project_id
		ORDER BY d.district_name ASC
		";

		$summary = $this->db->query($sql)->result_array();
		$txtHtml = '<table class="table table-bordered table-sm align-middle">';
		$txtHtml .= '<thead>
		<tr><td colspan="7">
			<div class="card shadow">
				<div class="card-header text-center row">
					<div class="w-100 col-md-12"><h2>Ujjain Simhasth 2028</h2></div>
					<div class="w-100 col-md-12">Project Monitoring Information System</div>
					<div class="w-100 mt-4 col-md-12"><h3>'.html_escape($config['heading']).'</h3></div>
				</div>
			</div>
		</td></tr>
		<tr>
			<th>S No</th>
			<th>Districts</th>
			<th>Executing Department</th>
			<th>Project Name</th>
			<th>Proposed Tentative Cost</th>
			<th>Budget Head</th>
			<th>'.html_escape($config['status_heading']).'</th>
		</tr>
		</thead><tbody>';

		$i = 1;
		foreach ($summary as $row) {
			$statusValue = $keydata === 'project_plan_pending' ? 'No' : (float)$row[$config['status_field']].'%';
			$txtHtml .= '<tr>';
			$txtHtml .= '<td>'.($i++).'</td>';
			$txtHtml .= '<td>'.html_escape($row['district_name']).'</td>';
			$txtHtml .= '<td>'.html_escape($row['agency_name']).'</td>';
			$txtHtml .= '<td>'.html_escape($row['project_title']).'</td>';
			$txtHtml .= '<td>'.html_escape($row['proposed_tentative_cost']).'</td>';
			$txtHtml .= '<td>'.html_escape($row['budget_head']).'</td>';
			$txtHtml .= '<td>'.html_escape($statusValue).'</td>';
			$txtHtml .= '</tr>';
		}

		$txtHtml .= '</tbody></table>';
		return $txtHtml;
	}

	public function AjaxDailyReportTenderNotPublished()
	{
		$user_id = (int)$this->session->userdata('cv_user_id');
		$sql = "
		SELECT
			d.id AS district_id,
			d.district_name,
			p.*,
			aj.agency_name,
			budg.agency_name AS budget_head
		FROM tbl_districts d
		LEFT JOIN tbl_project p ON FIND_IN_SET(d.id, p.project_districts_id) > 0
		LEFT JOIN tbl_agency aj ON aj.agency_id = p.executing_agency_id
		LEFT JOIN tbl_project_donar_agency_mapping donar ON donar.project_id = p.project_id
		LEFT JOIN tbl_agency budg ON budg.agency_id = donar.agency_id
		LEFT JOIN tbl_user_project up ON up.project_id = p.project_id
		WHERE up.user_id = {$user_id}
		  AND up.allowed_status = 1
		  AND (p.tender_published = 0 OR p.tender_published IS NULL)
		GROUP BY d.id, p.project_id
		ORDER BY d.district_name ASC
		";

		$summary = $this->db->query($sql)->result_array();
		$txtHtml = '<table class="table table-bordered table-sm align-middle">';
		$txtHtml .= '<thead>
		<tr><td colspan="6">
			<div class="card shadow">
				<div class="card-header text-center row">
					<div class="w-100 col-md-12"><h2>Ujjain Simhasth 2028</h2></div>
					<div class="w-100 col-md-12">Project Monitoring Information System</div>
					<div class="w-100 mt-4 col-md-12"><h3>Tender Not Published</h3></div>
				</div>
			</div>
		</td></tr>
		<tr>
			<th>S No</th>
			<th>Districts</th>
			<th>Executing Department</th>
			<th>Project Name</th>
			<th>Proposed Tentative Cost</th>
			<th>Budget Head</th>
		</tr>
		</thead><tbody>';

		$i = 1;
		foreach ($summary as $row) {
			$txtHtml .= '<tr>';
			$txtHtml .= '<td>'.($i++).'</td>';
			$txtHtml .= '<td>'.html_escape($row['district_name']).'</td>';
			$txtHtml .= '<td>'.html_escape($row['agency_name']).'</td>';
			$txtHtml .= '<td>'.html_escape($row['project_title']).'</td>';
			$txtHtml .= '<td>'.html_escape($row['proposed_tentative_cost']).'</td>';
			$txtHtml .= '<td>'.html_escape($row['budget_head']).'</td>';
			$txtHtml .= '</tr>';
		}

		$txtHtml .= '</tbody></table>';
		echo $txtHtml;
	}

	public function AjaxDailyReport()
    {
		
		$data = array();
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge($this->session->userdata('cv_user_id'),'','','','department');
		
		
		$dpt_ids = "";
		$dpt_ids_arr = array_column($user_pro_list, 'project_department_id');
		$dpt_ids = implode(",",$dpt_ids_arr);
		if($dpt_ids != ''){
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
		
		$filters['user_id'] = $this->session->userdata('cv_user_id');
		$db = $this->db;

		$sql = "
		SELECT 
			d.id AS district_id,
			d.district_name, p.*, aj.agency_name, budg.agency_name as budget_head
			FROM tbl_districts d
			LEFT JOIN tbl_project p ON FIND_IN_SET(d.id, p.project_districts_id) > 0
			LEFT JOIN tbl_agency aj ON aj.agency_id = p.executing_agency_id
			LEFT JOIN tbl_project_donar_agency_mapping donar ON donar.project_id = p.project_id
			LEFT JOIN tbl_agency budg ON budg.agency_id = donar.agency_id
			LEFT JOIN tbl_user_project up ON up.project_id = p.project_id
			WHERE up.user_id = " . (int)$filters['user_id'] . "  AND p.division_committee_approval=2
			  AND up.allowed_status = 1
			GROUP BY p.project_id
			ORDER BY d.district_name ASC
			";

		$query = $db->query($sql);
		$summary =  $query->result_array();
		$i = 1;
		$txtHtml = '<table class="table table-bordered table-sm align-middle">';
		$txtHtml .= '
		
		<thead>
		<tr><td colspan="7">
				<div class="card shadow">
				  <div class="card-header text-center row">
					<div class="w-100 col-md-12"><h2>Ujjain Simhasth 2028</h2></div>
					<div class="w-100 col-md-12">Project Monitoring Information System</div>
					<div class="w-100 mt-4 col-md-12"><h3>Divisional Committee Approval Pending</h3></div>
				  </div>
				</div>
		</td></tr>
			<tr>
				<th>S No</th>
				<th>Districts</th>
				<th>Executing Department</th>
				<th>Project Name</th>
				<th>Proposed Tentative Cost</th>
				<th>Budget Head</th>
				<th>Tender Published</th>
			</tr>
			  </thead>
		';
		foreach($summary as $row){
			$txtHtml .= '<tr>';
			
			$txtHtml .= '<td>'.$i++.'</td>';
			$txtHtml .= '<td>'.$row['district_name'].'</td>';
			$txtHtml .= '<td>'.$row['agency_name'].'</td>';
			$txtHtml .= '<td>'.$row['project_title'].'</td>';
			$txtHtml .= '<td>'.$row['proposed_tentative_cost'].'</td>';
			$txtHtml .= '<td>'.$row['budget_head'].'</td>';
			if($row['tender_published']==1){
			$txtHtml .= '<td>Yes</td>';	
			}else{
			$txtHtml .= '<td>No</td>';
			}
			
			$txtHtml .= '</tr>';
			//print_r($row);
		}
		$txtHtml .= '</table>';
		
		echo $txtHtml;
		
	}
	
	
	
	public function AjaxDailyReportCSCommitteeApprovalPending ()
    {
		
		$data = array();
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge($this->session->userdata('cv_user_id'),'','','','department');
		
		
		$dpt_ids = "";
		$dpt_ids_arr = array_column($user_pro_list, 'project_department_id');
		$dpt_ids = implode(",",$dpt_ids_arr);
		if($dpt_ids != ''){
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
		
		$filters['user_id'] = $this->session->userdata('cv_user_id');
		$db = $this->db;

		$sql = "
		SELECT 
			d.id AS district_id,
			d.district_name, p.*, aj.agency_name, budg.agency_name as budget_head
			FROM tbl_districts d
			LEFT JOIN tbl_project p ON FIND_IN_SET(d.id, p.project_districts_id) > 0
			LEFT JOIN tbl_agency aj ON aj.agency_id = p.executing_agency_id
			LEFT JOIN tbl_project_donar_agency_mapping donar ON donar.project_id = p.project_id
			LEFT JOIN tbl_agency budg ON budg.agency_id = donar.agency_id
			LEFT JOIN tbl_user_project up ON up.project_id = p.project_id
			WHERE up.user_id = " . (int)$filters['user_id'] . "  AND p.committee_approval=2
			  AND up.allowed_status = 1
			GROUP BY p.project_id
			ORDER BY d.district_name ASC
			";

		$query = $db->query($sql);
		$summary =  $query->result_array();
		$i = 1;
		$txtHtml = '<table class="table table-bordered table-sm align-middle">';
		
		$txtHtml .= '
		<thead>
		<tr><td colspan="9">
				<div class="card shadow">
				  <div class="card-header text-center row">
					<div class="w-100 col-md-12"><h2>Ujjain Simhasth 2028</h2></div>
					<div class="w-100 col-md-12">Project Monitoring Information System</div>
					<div class="w-100 mt-4 col-md-12"><h3>CS Committee Approval Pending (Since Divisional Committee Approval)</h3></div>
				  </div>
				</div>
		</td></tr>
			<tr>
				<th>S No</th>
				<th>Districts</th>
				<th>Project Name</th>
				<th>Proposed Tentative Cost</th>
				<th>Budget Head</th>
				<th>Divisional Committee Approval</th>
				<th>Divisional Committee Approval Date</th>
				<th>Days Since Divisional Committee Approval</th>
				<th>Tender Published</th>
			</tr>
			  </thead>
		';
		
		
		foreach($summary as $row){
			$txtHtml .= '<tr>';
			
			$txtHtml .= '<td>'.$i++.'</td>';
			$txtHtml .= '<td>'.$row['district_name'].'</td>';
			//$txtHtml .= '<td>'.$row['agency_name'].'</td>';
			$txtHtml .= '<td>'.$row['project_title'].'</td>';
			$txtHtml .= '<td>'.$row['proposed_tentative_cost'].'</td>';
			$txtHtml .= '<td>'.$row['budget_head'].'</td>';
			
			if($row['division_committee_approval']==1){
				$txtHtml .= '<td>Completed</td>';	
			}else if($row['division_committee_approval']==2){
				$txtHtml .= '<td>Pending</td>';
			}else if($row['division_committee_approval']==3){
				$txtHtml .= '<td>Not Required</td>';
			}
			if($row['division_committee_approval']==1){
				$txtHtml .= '<td>'.(!empty($row['division_committee_approval_date']) ? date('d/m/Y', strtotime($row['division_committee_approval_date'])) : '').'</td>';	
			}else{
				$txtHtml .= '<td></td>';
			}
			
			if($row['division_committee_approval']==1){
				$duration = (!empty($row['division_committee_approval_date']))
						? $this->getDurationBetweenDates($row['division_committee_approval_date'], date('Y-m-d'))['total_days'] . " Days"
						: "NA";
				$txtHtml .= '<td>'.$duration.'</td>';	
			}else{
				$txtHtml .= '<td></td>';
			}
			
			if($row['tender_published']==1){
				$txtHtml .= '<td>Yes</td>';	
			}else{
				$txtHtml .= '<td>No</td>';
			}
			
			$txtHtml .= '</tr>';
		
		}
		$txtHtml .= '</table>';
		
		echo $txtHtml;
		
	}
	
	
	
	
	public function AjaxDailyReportMantriParishadApprovalPending()
    {
		
		$data = array();
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge($this->session->userdata('cv_user_id'),'','','','department');
		
		
		$dpt_ids = "";
		$dpt_ids_arr = array_column($user_pro_list, 'project_department_id');
		$dpt_ids = implode(",",$dpt_ids_arr);
		if($dpt_ids != ''){
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
		
		$filters['user_id'] = $this->session->userdata('cv_user_id');
		$db = $this->db;

		$sql = "
		SELECT 
			d.id AS district_id,
			d.district_name, p.*, aj.agency_name, budg.agency_name as budget_head
			FROM tbl_districts d
			LEFT JOIN tbl_project p ON FIND_IN_SET(d.id, p.project_districts_id) > 0
			LEFT JOIN tbl_agency aj ON aj.agency_id = p.executing_agency_id
			LEFT JOIN tbl_project_donar_agency_mapping donar ON donar.project_id = p.project_id
			LEFT JOIN tbl_agency budg ON budg.agency_id = donar.agency_id
			LEFT JOIN tbl_user_project up ON up.project_id = p.project_id
			WHERE up.user_id = " . (int)$filters['user_id'] . "  AND p.mantri_approval=1
			--  AND p.committee_approval=1
			  AND up.allowed_status = 1
			GROUP BY p.project_id
			ORDER BY d.district_name ASC
			";

		$query = $db->query($sql);
		$summary =  $query->result_array();
		$i = 1;
		$txtHtml = '<table class="table table-bordered table-sm align-middle">';
		
		$txtHtml .= '
		<thead>
		<tr><td colspan="12">
				<div class="card shadow">
				  <div class="card-header text-center row">
					<div class="w-100 col-md-12"><h2>Ujjain Simhasth 2028</h2></div>
					<div class="w-100 col-md-12">Project Monitoring Information System</div>
					<div class="w-100 mt-4 col-md-12"><h3>Mantri Parishad Approval Pending (Since CS Committee Approval)</h3></div>
				  </div>
				</div>
		</td></tr>
			<tr>
				<th>S No</th>
				<th>Districts</th>
				<th>Executing Department</th>
				<th>Project Name</th>
				<th>Proposed Tentative Cost</th>
				<th>Budget Head</th>
				<th>Divisional Committee Approval</th>
				<th>Divisional Committee Approval Date</th>
				<th>Days Since Divisional Committee Approval</th>
				<th>CS Committee Approval</th>
				<th>CS Committee Approval Date</th>
				<th>Days Since CS Committee Approval</th>
			</tr>
			  </thead>
		';
		
		
		foreach($summary as $row){
			$txtHtml .= '<tr>';
			
			$txtHtml .= '<td>'.$i++.'</td>';
			$txtHtml .= '<td>'.$row['district_name'].'</td>';
			$txtHtml .= '<td>'.$row['agency_name'].'</td>';
			$txtHtml .= '<td>'.$row['project_title'].'</td>';
			$txtHtml .= '<td>'.$row['proposed_tentative_cost'].'</td>';
			$txtHtml .= '<td>'.$row['budget_head'].'</td>';
			
			if($row['division_committee_approval']==1){
				$txtHtml .= '<td>Completed</td>';	
			}else if($row['division_committee_approval']==2){
				$txtHtml .= '<td>Pending</td>';
			}else if($row['division_committee_approval']==3){
				$txtHtml .= '<td>Not Required</td>';
			}
			if($row['division_committee_approval']==1){
				$txtHtml .= '<td>'.(!empty($row['division_committee_approval_date']) ? date('d/m/Y', strtotime($row['division_committee_approval_date'])) : '').'</td>';	
			}else{
				$txtHtml .= '<td></td>';
			}
			
			if($row['division_committee_approval']==1){
				$duration = (!empty($row['division_committee_approval_date']))
						? $this->getDurationBetweenDates($row['division_committee_approval_date'], date('Y-m-d'))['total_days'] . " Days"
						: "NA";
				$txtHtml .= '<td>'.$duration.'</td>';	
			}else{
				$txtHtml .= '<td></td>';
			}
			
			// CS C
			
			if($row['committee_approval']==1){
				$txtHtml .= '<td>Completed</td>';	
			}else if($row['committee_approval']==2){
				$txtHtml .= '<td>Pending</td>';
			}else if($row['committee_approval']==3){
				$txtHtml .= '<td>Not Required</td>';
			}
			if($row['committee_approval']==1){
				$txtHtml .= '<td>'.(!empty($row['committee_approval_date']) ? date('d/m/Y', strtotime($row['committee_approval_date'])) : '').'</td>';	
			}else{
				$txtHtml .= '<td></td>';
			}
			
			if($row['committee_approval']==1){
				$duration = (!empty($row['committee_approval_date']))
						? $this->getDurationBetweenDates($row['committee_approval_date'], date('Y-m-d'))['total_days'] . " Days"
						: "NA";
				$txtHtml .= '<td>'.$duration.'</td>';	
			}else{
				$txtHtml .= '<td></td>';
			}
			
			
			
			$txtHtml .= '</tr>';
		
		}
		$txtHtml .= '</table>';
		
		echo $txtHtml;
		
	}
	
	
	
	public function AjaxDailyReportDPRUnderPreparation ()
    {
		
		$data = array();
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge($this->session->userdata('cv_user_id'),'','','','department');
		
		
		$dpt_ids = "";
		$dpt_ids_arr = array_column($user_pro_list, 'project_department_id');
		$dpt_ids = implode(",",$dpt_ids_arr);
		if($dpt_ids != ''){
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
		
		$filters['user_id'] = $this->session->userdata('cv_user_id');
		$db = $this->db;

		$sql = "
		SELECT 
			d.id AS district_id,
			d.district_name, p.*, aj.agency_name, budg.agency_name as budget_head
			FROM tbl_districts d
			LEFT JOIN tbl_project p ON FIND_IN_SET(d.id, p.project_districts_id) > 0
			LEFT JOIN tbl_agency aj ON aj.agency_id = p.executing_agency_id
			LEFT JOIN tbl_project_donar_agency_mapping donar ON donar.project_id = p.project_id
			LEFT JOIN tbl_agency budg ON budg.agency_id = donar.agency_id
			LEFT JOIN tbl_user_project up ON up.project_id = p.project_id
			WHERE up.user_id = " . (int)$filters['user_id'] . "  AND p.mantri_approval=1
			  AND p.dpr_status=1
			  AND up.allowed_status = 1
			GROUP BY p.project_id
			ORDER BY d.district_name ASC
			";

		$query = $db->query($sql);
		$summary =  $query->result_array();
		$i = 1;
		$txtHtml = '<table class="table table-bordered table-sm align-middle">';
		
		$txtHtml .= '
		<thead>
		<tr><td colspan="11">
				<div class="card shadow">
				  <div class="card-header text-center row">
					<div class="w-100 col-md-12"><h2>Ujjain Simhasth 2028</h2></div>
					<div class="w-100 col-md-12">Project Monitoring Information System</div>
					<div class="w-100 mt-4 col-md-12"><h3>DPR Under Preparation (Since Mantri Parishad Approval)</h3></div>
				  </div>
				</div>
		</td></tr>
			<tr>
				<th>S No</th>
				<th>Districts</th>
				<th>Executing Department</th>
				<th>Project Name</th>
				<th>Mantri Parishad Sanctioned Amount (₹)</th>
				<th>Mantri Parishad Approval Date</th>
				<th>Days Since Mantri Parishad Approval</th>
				<th>Budget Head</th>
				<th>Technical Sanction</th>
				<th>Administrative Sanction</th>
				<th>Tender Published</th>
			</tr>
			  </thead>
		';
		
		
		foreach($summary as $row){
			$txtHtml .= '<tr>';
			
			$txtHtml .= '<td>'.$i++.'</td>';
			$txtHtml .= '<td>'.$row['district_name'].'</td>';
			$txtHtml .= '<td>'.$row['agency_name'].'</td>';
			$txtHtml .= '<td>'.$row['project_title'].'</td>';
			$txtHtml .= '<td>'.$row['mantri_sanctioned_amount'].'</td>';
			
			
			/*if($row['division_committee_approval']==1){
				$txtHtml .= '<td>Completed</td>';	
			}else if($row['division_committee_approval']==2){
				$txtHtml .= '<td>Pending</td>';
			}else if($row['division_committee_approval']==3){
				$txtHtml .= '<td>Not Required</td>';
			}*/
			if($row['mantri_approval']==1){
				$txtHtml .= '<td>'.(!empty($row['mantri_approval_date']) ? date('d/m/Y', strtotime($row['mantri_approval_date'])) : '').'</td>';	
			}else{
				$txtHtml .= '<td></td>';
			}
			
			if($row['mantri_approval']==1){
				$duration = (!empty($row['mantri_approval_date']))
						? $this->getDurationBetweenDates($row['mantri_approval_date'], date('Y-m-d'))['total_days'] . " Days"
						: "NA";
				$txtHtml .= '<td>'.$duration.'</td>';	
			}else{
				$txtHtml .= '<td></td>';
			}
			
			$txtHtml .= '<td>'.$row['budget_head'].'</td>';
			
			// CS C
			
			if($row['technical_sanction']==1){
				$txtHtml .= '<td>Completed</td>';	
			}else if($row['technical_sanction']==2){
				$txtHtml .= '<td>Pending</td>';
			}else if($row['technical_sanction']==3){
				$txtHtml .= '<td>Not Required</td>';
			}
			if($row['administrative_sanction']==1){
				$txtHtml .= '<td>Completed</td>';	
			}else if($row['administrative_sanction']==2){
				$txtHtml .= '<td>Pending</td>';
			}else if($row['administrative_sanction']==3){
				$txtHtml .= '<td>Not Required</td>';
			}
			
			
			if($row['tender_published']==1){
				$txtHtml .= '<td>Yes</td>';	
			}else{
				$txtHtml .= '<td>No</td>';
			}
			
			
			
			$txtHtml .= '</tr>';
		
		}
		$txtHtml .= '</table>';
		
		echo $txtHtml;
		
	}
	
	
	
	public function AjaxDailyReportMarkedDPRNotRequired ()
    {
		
		$data = array();
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge($this->session->userdata('cv_user_id'),'','','','department');
		
		
		$dpt_ids = "";
		$dpt_ids_arr = array_column($user_pro_list, 'project_department_id');
		$dpt_ids = implode(",",$dpt_ids_arr);
		if($dpt_ids != ''){
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
		
		$filters['user_id'] = $this->session->userdata('cv_user_id');
		$db = $this->db;

		$sql = "
		SELECT 
			d.id AS district_id,
			d.district_name, p.*, aj.agency_name, budg.agency_name as budget_head
			FROM tbl_districts d
			LEFT JOIN tbl_project p ON FIND_IN_SET(d.id, p.project_districts_id) > 0
			LEFT JOIN tbl_agency aj ON aj.agency_id = p.executing_agency_id
			LEFT JOIN tbl_project_donar_agency_mapping donar ON donar.project_id = p.project_id
			LEFT JOIN tbl_agency budg ON budg.agency_id = donar.agency_id
			LEFT JOIN tbl_user_project up ON up.project_id = p.project_id
			WHERE up.user_id = " . (int)$filters['user_id'] . "  AND p.dpr_status=4 
			  AND up.allowed_status = 1
			GROUP BY p.project_id
			ORDER BY d.district_name ASC
			";

		$query = $db->query($sql);
		$summary =  $query->result_array();
		$i = 1;
		$txtHtml = '<table class="table table-bordered table-sm align-middle">';
		
		$txtHtml .= '
		<thead>
		<tr><td colspan="9">
				<div class="card shadow">
				  <div class="card-header text-center row">
					<div class="w-100 col-md-12"><h2>Ujjain Simhasth 2028</h2></div>
					<div class="w-100 col-md-12">Project Monitoring Information System</div>
					<div class="w-100 mt-4 col-md-12"><h3>Marked DPR Not Required</h3></div>
				  </div>
				</div>
		</td></tr>
			<tr>
				<th>S No</th>
				<th>Districts</th>
				<th>Executing Department</th>
				<th>Project Name</th>
				<th>Proposed Tentative Cost</th>
				<th>Budget Head</th>
				<!--<th>Mantri Parishad Approval Date</th>
				<th>Days Since Mantri Parishad Approval</th>-->
				
				<th>Technical Sanction</th>
				<th>Administrative Sanction</th>
				<th>Tender Published</th>
			</tr>
			  </thead>
		';
		
		
		foreach($summary as $row){
			$txtHtml .= '<tr>';
			
			$txtHtml .= '<td>'.$i++.'</td>';
			$txtHtml .= '<td>'.$row['district_name'].'</td>';
			$txtHtml .= '<td>'.$row['agency_name'].'</td>';
			$txtHtml .= '<td>'.$row['project_title'].'</td>';
			$txtHtml .= '<td>'.$row['proposed_tentative_cost'].'</td>';
			$txtHtml .= '<td>'.$row['budget_head'].'</td>';
			
			
			/*if($row['division_committee_approval']==1){
				$txtHtml .= '<td>Completed</td>';	
			}else if($row['division_committee_approval']==2){
				$txtHtml .= '<td>Pending</td>';
			}else if($row['division_committee_approval']==3){
				$txtHtml .= '<td>Not Required</td>';
			}*/
			/*if($row['mantri_approval']==1){
				$txtHtml .= '<td>'.(!empty($row['mantri_approval_date']) ? date('d/m/Y', strtotime($row['mantri_approval_date'])) : '').'</td>';	
			}else{
				$txtHtml .= '<td></td>';
			}
			
			if($row['mantri_approval']==1){
				$duration = (!empty($row['mantri_approval_date']))
						? $this->getDurationBetweenDates($row['mantri_approval_date'], date('Y-m-d'))['total_days'] . " Days"
						: "NA";
				$txtHtml .= '<td>'.$duration.'</td>';	
			}else{
				$txtHtml .= '<td></td>';
			}
			*/
			
			
			// CS C
			
			if($row['technical_sanction']==1){
				$txtHtml .= '<td>Completed</td>';	
			}else if($row['technical_sanction']==2){
				$txtHtml .= '<td>Pending</td>';
			}else if($row['technical_sanction']==3){
				$txtHtml .= '<td>Not Required</td>';
			}
			
			if($row['administrative_sanction']==1){
				$txtHtml .= '<td>Completed</td>';	
			}else if($row['administrative_sanction']==2){
				$txtHtml .= '<td>Pending</td>';
			}else if($row['administrative_sanction']==3){
				$txtHtml .= '<td>Not Required</td>';
			}
			
			
			if($row['tender_published']==1){
				$txtHtml .= '<td>Yes</td>';	
			}else{
				$txtHtml .= '<td>No</td>';
			}
			
			
			
			$txtHtml .= '</tr>';
		
		}
		$txtHtml .= '</table>';
		
		echo $txtHtml;
		
	}
	
	
	public function AjaxDailyReportTenderPublishedWithoutDPR()
    {
		
		$data = array();
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge($this->session->userdata('cv_user_id'),'','','','department');
		
		
		$dpt_ids = "";
		$dpt_ids_arr = array_column($user_pro_list, 'project_department_id');
		$dpt_ids = implode(",",$dpt_ids_arr);
		if($dpt_ids != ''){
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
		
		$filters['user_id'] = $this->session->userdata('cv_user_id');
		$db = $this->db;

		$sql = "
		SELECT 
			d.id AS district_id,
			d.district_name, p.*, aj.agency_name, budg.agency_name as budget_head
			FROM tbl_districts d
			LEFT JOIN tbl_project p ON FIND_IN_SET(d.id, p.project_districts_id) > 0
			LEFT JOIN tbl_agency aj ON aj.agency_id = p.executing_agency_id
			LEFT JOIN tbl_project_donar_agency_mapping donar ON donar.project_id = p.project_id
			LEFT JOIN tbl_agency budg ON budg.agency_id = donar.agency_id
			LEFT JOIN tbl_user_project up ON up.project_id = p.project_id
			WHERE up.user_id = " . (int)$filters['user_id'] . "  AND  p.dpr_status = 4 AND p.tender_successful = 1 
			  AND up.allowed_status = 1
			GROUP BY p.project_id
			ORDER BY d.district_name ASC
			";

		$query = $db->query($sql);
		$summary =  $query->result_array();
		$i = 1;
		$txtHtml = '<table class="table table-bordered table-sm align-middle">';
		
		$txtHtml .= '
		<thead>
		<tr><td colspan="9">
				<div class="card shadow">
				  <div class="card-header text-center row">
					<div class="w-100 col-md-12"><h2>Ujjain Simhasth 2028</h2></div>
					<div class="w-100 col-md-12">Project Monitoring Information System</div>
					<div class="w-100 mt-4 col-md-12"><h3>Tender Published Without DPR</h3></div>
				  </div>
				</div>
		</td></tr>
			<tr>
				<th>S No</th>
				<th>Districts</th>
				<th>Executing Department</th>
				<th>Project Name</th>
				<th>Proposed Tentative Cost</th>
				<th>Budget Head</th>
				<!--<th>Mantri Parishad Approval Date</th>
				<th>Days Since Mantri Parishad Approval</th>-->
				
				<th>Technical Sanction</th>
				<th>Administrative Sanction</th>
				<th>Tender Published</th>
			</tr>
			  </thead>
		';
		
		
		foreach($summary as $row){
			$txtHtml .= '<tr>';
			
			$txtHtml .= '<td>'.$i++.'</td>';
			$txtHtml .= '<td>'.$row['district_name'].'</td>';
			$txtHtml .= '<td>'.$row['agency_name'].'</td>';
			$txtHtml .= '<td>'.$row['project_title'].'</td>';
			$txtHtml .= '<td>'.$row['proposed_tentative_cost'].'</td>';
			$txtHtml .= '<td>'.$row['budget_head'].'</td>';
			
			
			/*if($row['division_committee_approval']==1){
				$txtHtml .= '<td>Completed</td>';	
			}else if($row['division_committee_approval']==2){
				$txtHtml .= '<td>Pending</td>';
			}else if($row['division_committee_approval']==3){
				$txtHtml .= '<td>Not Required</td>';
			}*/
			/*if($row['mantri_approval']==1){
				$txtHtml .= '<td>'.(!empty($row['mantri_approval_date']) ? date('d/m/Y', strtotime($row['mantri_approval_date'])) : '').'</td>';	
			}else{
				$txtHtml .= '<td></td>';
			}
			
			if($row['mantri_approval']==1){
				$duration = (!empty($row['mantri_approval_date']))
						? $this->getDurationBetweenDates($row['mantri_approval_date'], date('Y-m-d'))['total_days'] . " Days"
						: "NA";
				$txtHtml .= '<td>'.$duration.'</td>';	
			}else{
				$txtHtml .= '<td></td>';
			}
			*/
			
			
			// CS C
			
			if($row['technical_sanction']==1){
				$txtHtml .= '<td>Completed</td>';	
			}else if($row['technical_sanction']==2){
				$txtHtml .= '<td>Pending</td>';
			}else if($row['technical_sanction']==3){
				$txtHtml .= '<td>Not Required</td>';
			}
			
			if($row['administrative_sanction']==1){
				$txtHtml .= '<td>Completed</td>';	
			}else if($row['administrative_sanction']==2){
				$txtHtml .= '<td>Pending</td>';
			}else if($row['administrative_sanction']==3){
				$txtHtml .= '<td>Not Required</td>';
			}
			
			
			if($row['tender_published']==1){
				$txtHtml .= '<td>Yes</td>';	
			}else{
				$txtHtml .= '<td>No</td>';
			}
			
			
			
			$txtHtml .= '</tr>';
		
		}
		$txtHtml .= '</table>';
		
		echo $txtHtml;
		
	}
	
	
	public function AjaxDailyReportTechnicalSanctionPending()
    {
		
		$data = array();
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProjectWithDepOrAge($this->session->userdata('cv_user_id'),'','','','department');
		
		
		$dpt_ids = "";
		$dpt_ids_arr = array_column($user_pro_list, 'project_department_id');
		$dpt_ids = implode(",",$dpt_ids_arr);
		if($dpt_ids != ''){
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
		
		$filters['user_id'] = $this->session->userdata('cv_user_id');
		$db = $this->db;

		$sql = "
		SELECT 
			d.id AS district_id,
			d.district_name, p.*, aj.agency_name, budg.agency_name as budget_head
			FROM tbl_districts d
			LEFT JOIN tbl_project p ON FIND_IN_SET(d.id, p.project_districts_id) > 0
			LEFT JOIN tbl_agency aj ON aj.agency_id = p.executing_agency_id
			LEFT JOIN tbl_project_donar_agency_mapping donar ON donar.project_id = p.project_id
			LEFT JOIN tbl_agency budg ON budg.agency_id = donar.agency_id
			LEFT JOIN tbl_user_project up ON up.project_id = p.project_id
			WHERE up.user_id = " . (int)$filters['user_id'] . " AND p.technical_sanction = 2
			  AND up.allowed_status = 1
			GROUP BY p.project_id
			ORDER BY d.district_name ASC
			";

		$query = $db->query($sql);
		$summary =  $query->result_array();
		$i = 1;
		$txtHtml = '<table class="table table-bordered table-sm align-middle">';
		
		$txtHtml .= '
		<thead>
		<tr><td colspan="9">
				<div class="card shadow">
				  <div class="card-header text-center row">
					<div class="w-100 col-md-12"><h2>Ujjain Simhasth 2028</h2></div>
					<div class="w-100 col-md-12">Project Monitoring Information System</div>
					<div class="w-100 mt-4 col-md-12"><h3>Tender Published Without DPR</h3></div>
				  </div>
				</div>
		</td></tr>
			<tr>
				<th>S No</th>
				<th>Districts</th>
				<th>Executing Department</th>
				<th>Project Name</th>
				<th>Proposed Tentative Cost</th>
				<th>Budget Head</th>
				<th>DPR Status</th>
				<th>DPR Complete Date</th>
				<th>Days Since DPR Completion</th>
				
				<!--<th>Technical Sanction</th>
				<th>Administrative Sanction</th>-->
				<th>Tender Published</th>
			</tr>
			  </thead>
		';
		
		
		foreach($summary as $row){
			$txtHtml .= '<tr>';
			
			$txtHtml .= '<td>'.$i++.'</td>';
			$txtHtml .= '<td>'.$row['district_name'].'</td>';
			$txtHtml .= '<td>'.$row['agency_name'].'</td>';
			$txtHtml .= '<td>'.$row['project_title'].'</td>';
			$txtHtml .= '<td>'.$row['proposed_tentative_cost'].'</td>';
			$txtHtml .= '<td>'.$row['budget_head'].'</td>';
			
			
			if($row['dpr_status']==1){
				$txtHtml .= '<td>Under Preparation</td>';	
			}else if($row['dpr_status']==2){
				$txtHtml .= '<td>Prepared</td>';
			}else if($row['dpr_status']==3){
				$txtHtml .= '<td>Tender with DPR</td>';
			}else if($row['dpr_status']==4){
				$txtHtml .= '<td>DPR Not Required</td>';
			}
			/*if($row['mantri_approval']==1){
				$txtHtml .= '<td>'.(!empty($row['mantri_approval_date']) ? date('d/m/Y', strtotime($row['mantri_approval_date'])) : '').'</td>';	
			}else{
				$txtHtml .= '<td></td>';
			}
			
			if($row['mantri_approval']==1){
				$duration = (!empty($row['mantri_approval_date']))
						? $this->getDurationBetweenDates($row['mantri_approval_date'], date('Y-m-d'))['total_days'] . " Days"
						: "NA";
				$txtHtml .= '<td>'.$duration.'</td>';	
			}else{
				$txtHtml .= '<td></td>';
			}
			*/
			
			
			// CS C
			
			if($row['technical_sanction']==1){
				$txtHtml .= '<td>Completed</td>';	
			}else if($row['technical_sanction']==2){
				$txtHtml .= '<td>Pending</td>';
			}else if($row['technical_sanction']==3){
				$txtHtml .= '<td>Not Required</td>';
			}
			
			if($row['administrative_sanction']==1){
				$txtHtml .= '<td>Completed</td>';	
			}else if($row['administrative_sanction']==2){
				$txtHtml .= '<td>Pending</td>';
			}else if($row['administrative_sanction']==3){
				$txtHtml .= '<td>Not Required</td>';
			}
			
			
			if($row['tender_published']==1){
				$txtHtml .= '<td>Yes</td>';	
			}else{
				$txtHtml .= '<td>No</td>';
			}
			
			
			
			$txtHtml .= '</tr>';
		
		}
		$txtHtml .= '</table>';
		
		echo $txtHtml;
		
	}
	
	
	
	
	/* -----------------------------------------------------------------------
	Helper Methods
	------------------------------------------------------------------------*/

	private function getProjectCount($filters)
	{
		$this->db->select('tbl_project.project_id')
			->from('tbl_user_project')
			->join('tbl_project', 'tbl_project.project_id = tbl_user_project.project_id')
			->where('tbl_user_project.user_id', $filters['user_id'])
			->where('tbl_user_project.allowed_status', 1)
			->where('tbl_project.mantri_approval', 1);

		if ($this->session->userdata('cv_user_id') != 1) {
			$this->db->where('tbl_project.project_status', 1);
		}
		if ($filters['department_id']) {
			$field = ($filters['type'] == 'department') ? 'tbl_project.project_department_id' : 'tbl_project.executing_agency_id';
			$this->db->where($field, $filters['department_id']);
		}
		return $this->db->count_all_results();
	}


	private function getTotalCost($filters)
	{
		$this->db->select('SUM(tbl_project.mantri_sanctioned_amount) AS totalCost,
						   SUM(tbl_project.cs_sanctioned_amount) AS csSanctionedAmount, SUM(tbl_project.proposed_tentative_cost) AS tentativeAmount')
			->from('tbl_user_project')
			->join('tbl_project', 'tbl_project.project_id = tbl_user_project.project_id')
			->where('tbl_user_project.user_id', $filters['user_id'])
			->where('tbl_user_project.allowed_status', 1)
			->where('tbl_project.mantri_approval', 1);

		if ($this->session->userdata('cv_user_id') != 1) {
			$this->db->where('tbl_project.project_status', 1);
		}
		if ($filters['department_id']) {
			$field = ($filters['type'] == 'department') ? 'tbl_project.project_department_id' : 'tbl_project.executing_agency_id';
			$this->db->where($field, $filters['department_id']);
		}
		if (!empty($filters['main_project_id'])) {
			$this->db->where('tbl_project.project_id', $filters['main_project_id']);
		}
		return (array) $this->db->get()->row();
		
	}

	private function getDepartmentCost($department_id,$projectId='')
	{
		$this->db->select('SUM(fund_sanctioned_amount) AS totalCostDepartment')
			->from('tbl_project_donar_agency_mapping');
			
			if(!empty($projectId) && is_array($projectId)){
				$this->db->where_in('project_id', $projectId);
			}else if(!empty($projectId)){
				$this->db->where('project_id', $projectId);
			}else{
				$this->db->where('agency_id', $department_id);
			}
			
		return (float) $this->db->get()->row()->totalCostDepartment ?? 0;
	}

	private function getSpecialFund($filters, $fundName, $mantri='')
	{
		$this->db->select('SUM(tbl_project_donar_agency_mapping.fund_sanctioned_amount) AS fundCost')
			->from('tbl_user_project')
			->join('tbl_project', 'tbl_project.project_id = tbl_user_project.project_id','LEFT')
			->join('tbl_project_donar_agency_mapping', 'tbl_project_donar_agency_mapping.project_id = tbl_project.project_id','LEFT')
			->join('tbl_agency', 'tbl_agency.agency_id = tbl_project_donar_agency_mapping.agency_id')
			->where('tbl_user_project.user_id', $filters['user_id'])
			->where('tbl_user_project.allowed_status', 1)
			->where('tbl_agency.agency_name', $fundName);
			
			
		if(!empty($mantri)){
			$this->db->where('tbl_project.mantri_approval', 1);
		}

		if ($this->session->userdata('cv_user_id') != 1) {
			$this->db->where('tbl_project.project_status', 1);
		}
		if (!empty($filters['main_project_id'])) {
			$this->db->where('tbl_project.project_id', $filters['main_project_id']);
		}
		if ($filters['department_id']) {
			$field = ($filters['type'] == 'department') ? 'tbl_project.project_department_id' : 'tbl_project.executing_agency_id';
			$this->db->where($field, $filters['department_id']);
			//$this->db->where("FIND_IN_SET('{$filters['department_id']}', tbl_project.budget_type) !=", 0, false);
		}
		
		return (float) $this->db->get()->row()->fundCost ?? 0;
	}


	
	
	
	
	
	
	

}

