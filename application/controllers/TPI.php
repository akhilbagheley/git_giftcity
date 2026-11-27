<?php

defined('BASEPATH') or exit('Not direct script access allowed');


class  TPI extends MY_Controller
{
	public function __construct()
	{
		parent::__Construct();
		if (!$this->session->userdata('cv_user_id')) {
			redirect('login');
		}
		ini_set('upload_max_filesize', '100M');
		ini_set('post_max_size', '120M');
		ini_set('memory_limit', '256M');
		ini_set('max_execution_time', '300');
		ini_set('max_input_time', '300');
		isUserLoggedIn();
		$this->load->model('CustomMdl');
	}
	


	public function listing(){
		$cv_user_id = $this->session->userdata('cv_user_id');
		$cv_agency_id = $this->session->userdata('cv_agency_id');
		$accessMenu = userPermissionAllMenue();
		$whr='';
		// if($cv_agency_id == 215){
		// 	$whr = "  AND tbl_tpi.agency_id = $cv_agency_id  ";
		// }
		// $tpiQr = "SELECT tbl_tpi.*, tbl_agency.agency_name, tbl_agency.agency_sort_name, tbl_project.project_title,tbl_project.project_code
		// 	FROM tbl_tpi
		// 	JOIN tbl_agency on tbl_agency.agency_id = tbl_tpi.dpt_id
		// 	JOIN tbl_project on tbl_project.project_id = tbl_tpi.project_id 
		// 	JOIN tbl_user_project on tbl_user_project.project_id = tbl_tpi.project_id 
		// 	WHERE tbl_tpi.is_delete=0 AND tbl_user_project.user_id=$cv_user_id $whr GROUP BY tbl_tpi.tpi_id ORDER BY tbl_tpi.tpi_id DESC";
		// $data['tpiList'] = $this->CustomMdl->rawQueryObject($tpiQr);
		// $this->load->view('TpiListView', $data);

		// 2. Permission Check Filter
    // Agar 'add_tp_qa_plan' ka privilege NAHI hai, toh sirf assigned plans filter honge
    $user_plan_join = "";
   // Restriction TABHI lagegi jab user ke paas ONLY 'add_tpi' ho aur 'add_tp_qa_plan' NA HO
      if (!empty($accessMenu->add_tpi) && $accessMenu->add_tpi == 1 && (empty($accessMenu->add_tp_qa_plan) || $accessMenu->add_tp_qa_plan != 1)) {
        $user_plan_join = " JOIN tbl_quality_audit_plan_users filter_users 
                            ON filter_users.audit_plan_id = qplan.id 
                            AND filter_users.user_id = $cv_user_id ";
    }

    // Main Query
    $tpiQr = "SELECT 
                qplan.id AS plan_id, 
                qplan.start_date AS plan_start_date, 
                qplan.end_date AS plan_end_date, 
                tbl_project.project_code, 
                tbl_project.project_title, 
                tbl_agency.agency_name, 

                -- 1. Assigned Users Count
                COUNT(DISTINCT all_plan_users.user_id) AS total_assigned_users,

                -- 2. Check if current user is assigned in plan_users (Returns 1 or 0)
                SUM(CASE WHEN all_plan_users.user_id = $cv_user_id THEN 1 ELSE 0 END) AS is_assigned_to_me,

                -- 3. Total TPI Reports Submitted Count
                COUNT(DISTINCT tbl_tpi.tpi_id) AS total_reports_submitted,

                -- TPI Data Fields
                tbl_tpi.tpi_id, 
                tbl_tpi.tpi_code, 
                tbl_tpi.tpi_premises, 
                tbl_tpi.inspection_date, 
                tbl_tpi.created_on, 
                tbl_tpi.scada_available, 
                tbl_tpi.material_testing, 
                tbl_tpi.inspection_status, 
                tbl_tpi.deviation_identified, 
                tbl_tpi.updated_on 

              FROM tbl_quality_audit_plan qplan
              JOIN tbl_project ON tbl_project.project_id = qplan.project_id
              JOIN tbl_user_project ON tbl_user_project.project_id = qplan.project_id
              LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_project.project_department_id
              
              -- Restriction Join (Only for 'add_tpi' users)
              $user_plan_join
              
              -- Left Join to check plan assignments
              LEFT JOIN tbl_quality_audit_plan_users all_plan_users ON all_plan_users.audit_plan_id = qplan.id

              -- Left Join to fetch submitted TPI reports
              LEFT JOIN tbl_tpi ON tbl_tpi.tp_qa_plan_id = qplan.id AND tbl_tpi.is_delete = 0

              WHERE qplan.status = 1 
                AND tbl_user_project.user_id = $cv_user_id 
                $whr 

              GROUP BY qplan.id 
              ORDER BY qplan.id DESC";

    $data['tpiList'] = $this->CustomMdl->rawQueryObject($tpiQr);
        $data['accessMenu'] = $accessMenu;
			$data['tpiList'] = $this->CustomMdl->rawQueryObject($tpiQr);
			$this->load->view('TpiListView', $data);
	}




	public function filter_prolist(){
		$projectArr = array();
		$html = '';
		$dpt_id = trim($_POST['dpt_id']);
		if ($dpt_id != 0 && $dpt_id != '') {
			$projectArr = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dpt_id);
		} else {
			$projectArr = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		}
		if (!empty($projectArr)) {
			$html = '<option value="">Select project</option>';
			foreach ($projectArr as $dataVal) {
				$dataVal = (object)$dataVal;
				$html .= '<option value="' . $dataVal->project_id . '">' . $dataVal->project_title . '</option>';
			}
		} else {
			$html = '<option value="">Project not found </option>';
		}

		$html .= '';
		echo $html;
	}

	public function filter_agencylist()
	{
		$listData = array();
		$html = '';
		$project_id = trim($_POST['project_id']);
		if ($project_id != 0 && $project_id != '') {
			$tpiQr = "SELECT tbl_project_agency.*, tbl_agency.agency_name
				FROM tbl_project_agency
				JOIN tbl_agency on tbl_agency.agency_id = tbl_project_agency.agency_id WHERE tbl_agency.agency_role_id=6 AND tbl_project_agency.project_id=$project_id GROUP BY tbl_project_agency.agency_id";
			$listData = $this->CustomMdl->rawQueryObject($tpiQr);
		} else {
			$listData = array();
		}
		if (!empty($listData)) {
			$html = '<option value="">Select agency</option>';
			foreach ($listData as $dataVal) {
				$dataVal = (object)$dataVal;
				$html .= '<option value="' . $dataVal->agency_id . '">' . $dataVal->agency_name . '</option>';
			}
		} else {
			$html = '<option value="">Agency not found </option>';
		}
		$html .= '';
		echo $html;
	}

	public function filter_agency_user_list()
	{
		$listData = array();
		$html = '';
		$agency_id = trim($_POST['agency_id']);
		if ($agency_id != 0 && $agency_id != '') {
			$userQr = "SELECT tbl_user.user_id, tbl_user.user_full_name, tbl_user.user_email, tbl_user.user_mobile
				FROM `tbl_user`
				JOIN tbl_agency on tbl_agency.agency_id = tbl_user.agency_id
				WHERE tbl_agency.agency_id=$agency_id";
			$listData = $this->CustomMdl->rawQueryObject($userQr);
		} else {
			$listData = array();
		}
		if (!empty($listData)) {
			$html = '<option value="">Select user</option>';
			foreach ($listData as $dataVal) {
				$dataVal = (object)$dataVal;
				$html .= '<option data-user_email="' . $dataVal->user_email . '" data-user_mobile="' . $dataVal->user_mobile . '" value="' . $dataVal->user_id . '">' . $dataVal->user_full_name . '</option>';
			}
		} else {
			$html = '<option value="">User not found </option>';
		}
		$html .= '';
		echo $html;
	}

	public function view_only_tpi()
	{
		$data['departmentList'] = $this->CommonMdl->getResult('tbl_agency', $clms = '*', array('agency_status' => 1, 'agency_role_id' => 4), array('col_name' => 'agency_name', 'order' => 'asc'));
		$data['agencyList'] = $this->CommonMdl->getResult('tbl_agency', $clms = '*', array('agency_status' => 1), array('col_name' => 'agency_name', 'order' => 'asc'));
		$data['usersProjectList'] = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		$userQr = "SELECT tbl_user.user_id, tbl_user.user_full_name, tbl_user.user_email, tbl_user.user_mobile
			FROM `tbl_user`
			JOIN tbl_agency on tbl_agency.agency_id = tbl_user.agency_id
			WHERE tbl_agency.agency_role_id !=''";
		$data['userList'] = $this->CustomMdl->rawQueryObject($userQr);

		$set_defalut_tpi_id = '12345';
        $set_user_tpi = $this->session->userdata('cv_user_id');
		$this->CommonMdl->updateData(array('is_delete' => 1), array('tpi_id' => $set_defalut_tpi_id.$set_user_tpi), 'tbl_tpi_observation');
		
		$tpi_id = $this->uri->segment(3);
		if ($tpi_id) {
			$observationArr = array();

			$observationArr['observationList'] = $this->CommonMdl->getResult('tbl_tpi_observation', $clms = '*', array('is_delete' => 0, 'tpi_id' => $tpi_id), array('col_name' => 'tpi_observation_id', 'order' => 'asc'));
			if (!empty($observationArr['observationList'])) {
				$totalObservatonCount = 0;
				$totalObservatonCompletedCount = 0;
				$totalObservatonDelayedCount = 0;
				foreach ($observationArr['observationList'] as $obrVal) {
					$totalObservatonCount = $totalObservatonCount + 1;
					if ($obrVal->observation_status == 2) {
						$totalObservatonCompletedCount = $totalObservatonCompletedCount + 1;
					}

					$current_date = strtotime(date('Y-m-d'));
					$in_days = $obrVal->response_time;
					$created_on = $obrVal->created_on;
					$calculated_completion_date = strtotime($created_on . ' + ' . $in_days . ' days');
					if ($current_date > $calculated_completion_date) {
						$totalObservatonDelayedCount = $totalObservatonDelayedCount + 1;;
					}
				}
				if ($totalObservatonCount == $totalObservatonCompletedCount) {
					$this->CommonMdl->updateData(array('inspection_status' => 2), array('inspection_status !=' => 3, 'tpi_id' => $tpi_id), 'tbl_tpi'); // mark as completed
				} else if ($totalObservatonDelayedCount > 0) {
					$this->CommonMdl->updateData(array('inspection_status' => 4), array('inspection_status !=' => 3, 'tpi_id' => $tpi_id), 'tbl_tpi'); // mark as completed
				} else {
					$this->CommonMdl->updateData(array('inspection_status' => 1), array('tpi_id' => $tpi_id), 'tbl_tpi'); // mark as in-progress
				}
			}
			$data['tpiDetails'] = $this->CommonMdl->getRow('tbl_tpi', '*', array('tpi_id' => $tpi_id));
			$project_id = $data['tpiDetails']->project_id;
			$tpiQr = "SELECT tbl_project_agency.*, tbl_agency.agency_name
				FROM tbl_project_agency
				JOIN tbl_agency on tbl_agency.agency_id = tbl_project_agency.agency_id WHERE tbl_project_agency.project_id=$project_id GROUP BY tbl_project_agency.agency_id";
			$observationArr['agencyList'] = $this->CustomMdl->rawQueryObject($tpiQr);
			$observationArr['tpiDetails'] = $data['tpiDetails'];
			$data['html'] = $this->load->view('ajax/TpiObservationAccordianViewAjax', $observationArr, true);
			$data['deviation_doc_list'] = $this->CommonMdl->getResult('tbl_tpi_deviation_doc', $clms = '*', array('is_delete' => 0,'doc_type' => 1, 'tpi_id' => $tpi_id), array('col_name' => 'deviaton_doc_id', 'order' => 'asc'));
			$data['labreport_doc_list'] = $this->CommonMdl->getResult('tbl_tpi_deviation_doc', $clms = '*', array('is_delete' => 0,'doc_type' => 2, 'tpi_id' => $tpi_id), array('col_name' => 'deviaton_doc_id', 'order' => 'asc'));
		}
		//print_data($userList);
		$this->load->view('TpiAddUpdateViewOnly', $data);
	}

	
	public function manage_tpi($QA_Plan_ID=NULL)
	{
		$data['departmentList'] = $this->CommonMdl->getResult('tbl_agency', $clms = '*', array('agency_status' => 1, 'agency_role_id' => 4), array('col_name' => 'agency_name', 'order' => 'asc'));
		$data['agencyList'] = $this->CommonMdl->getResult('tbl_agency', $clms = '*', array('agency_status' => 1), array('col_name' => 'agency_name', 'order' => 'asc'));
		$data['usersProjectList'] = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		$userQr = "SELECT tbl_user.user_id, tbl_user.user_full_name, tbl_user.user_email, tbl_user.user_mobile
			FROM `tbl_user`
			JOIN tbl_agency on tbl_agency.agency_id = tbl_user.agency_id
			WHERE tbl_agency.agency_role_id !=''";
		$data['userList'] = $this->CustomMdl->rawQueryObject($userQr);

		$set_defalut_tpi_id = '12345';
        $set_user_tpi = $this->session->userdata('cv_user_id');

		$this->CommonMdl->updateData(array('is_delete' => 1), array('tpi_id' => $set_defalut_tpi_id.$set_user_tpi), 'tbl_tpi_observation');
		$tpi_id = $this->uri->segment(3);
		/*if ($tpi_id) {
			$data['tpiDetails'] = $this->CommonMdl->getRow('tbl_tpi', '*', array('tpi_id' => $tpi_id));
			if (@$data['tpiDetails']->inspection_status == 3) {
				redirect('TPI/view_only_tpi/' . $tpi_id);
			}

			$observationArr = array();
			$observationArr['observationList'] = $this->CommonMdl->getResult('tbl_tpi_observation', $clms = '*', array('is_delete' => 0, 'tpi_id' => $tpi_id), array('col_name' => 'tpi_observation_id', 'order' => 'asc'));
			if (!empty($observationArr['observationList'])) {
				$totalObservatonCount = 0;
				$totalObservatonCompletedCount = 0;
				$totalObservatonDelayedCount = 0;
				foreach ($observationArr['observationList'] as $obrVal) {
					$totalObservatonCount = $totalObservatonCount + 1;
					if ($obrVal->observation_status == 4 || $obrVal->observation_status == 5) {
						$totalObservatonCompletedCount = $totalObservatonCompletedCount + 1;
					}
					// if ($obrVal->observation_status != 4 && $obrVal->observation_status != 5) {
					$current_date = strtotime(date('Y-m-d'));
					$in_days = $obrVal->response_time;
					$created_on = $obrVal->created_on;
					$calculated_completion_date = strtotime($created_on . ' + ' . $in_days . ' days');
					if ($current_date > $calculated_completion_date) {
						$totalObservatonDelayedCount = $totalObservatonDelayedCount + 1;
						// }
					}
				}
				if ($totalObservatonCount == $totalObservatonCompletedCount) {
					$this->CommonMdl->updateData(array('inspection_status' => 2), array('inspection_status !=' => 3, 'tpi_id' => $tpi_id), 'tbl_tpi'); // mark as completed
				} else if ($totalObservatonDelayedCount > 0) {
					$this->CommonMdl->updateData(array('inspection_status' => 4), array('inspection_status !=' => 3, 'tpi_id' => $tpi_id), 'tbl_tpi'); // mark as completed
				} else {
					$this->CommonMdl->updateData(array('inspection_status' => 1), array('tpi_id' => $tpi_id), 'tbl_tpi'); // mark as in-progress
				}
			}
			$project_id = $data['tpiDetails']->project_id;
			$tpiQr = "SELECT tbl_project_agency.*, tbl_agency.agency_name
				FROM tbl_project_agency
				JOIN tbl_agency on tbl_agency.agency_id = tbl_project_agency.agency_id WHERE tbl_project_agency.project_id=$project_id GROUP BY tbl_project_agency.agency_id";
			$observationArr['agencyList'] = $this->CustomMdl->rawQueryObject($tpiQr);
			$observationArr['tpiDetails'] = $data['tpiDetails'];
			// print_data($observationArr);
			$data['html'] = $this->load->view('ajax/TpiObservationAccordianViewAjax', $observationArr, true);

			$data['deviation_doc_list'] = $this->CommonMdl->getResult('tbl_tpi_deviation_doc', $clms = '*', array('is_delete' => 0,'doc_type' => 1, 'tpi_id' => $tpi_id), array('col_name' => 'deviaton_doc_id', 'order' => 'asc'));

			$data['labreport_doc_list'] = $this->CommonMdl->getResult('tbl_tpi_deviation_doc', $clms = '*', array('is_delete' => 0,'doc_type' => 2, 'tpi_id' => $tpi_id), array('col_name' => 'deviaton_doc_id', 'order' => 'asc'));
			
		}
			*/
		// print_data($data);
		$this->load->view('TpiAddUpdateView', $data);
	}

	public function observation_accordion_view_ajax()
	{
		$tpi_id = trim($_POST['tpi_id']);
		$project_id = trim(@$_POST['project_id']);
		if ($tpi_id) {
			$observationArr = array();
			$observationArr['observationList'] = $this->CommonMdl->getResult('tbl_tpi_observation', $clms = '*', array('is_delete' => 0, 'tpi_id' => $tpi_id), array('col_name' => 'tpi_observation_id', 'order' => 'asc'));
			
			$tpiQr = "SELECT tbl_project_agency.*, tbl_agency.agency_name
				FROM tbl_project_agency
				JOIN tbl_agency on tbl_agency.agency_id = tbl_project_agency.agency_id WHERE tbl_project_agency.project_id=$project_id GROUP BY tbl_project_agency.agency_id";
			$observationArr['agencyList'] = $this->CustomMdl->rawQueryObject($tpiQr);

			$observationArr['tpiDetails'] = $this->CommonMdl->getRow('tbl_tpi', 'inspection_status,supervisor_user_id,created_by', array('tpi_id' => $tpi_id));
			$data['html'] = $this->load->view('ajax/TpiObservationAccordianViewAjax', $observationArr, true);
		}
		echo json_encode($data);
		exit;
	}

	public function observation_form_view_ajax(){
		$data = array();
		$observation_id = trim($_POST['observation_id']);
		$project_id = trim($_POST['project_id']);
		$data['departmentList'] = $this->CommonMdl->getResult('tbl_agency', $clms = '*', array('agency_status' => 1, 'agency_role_id' => 4), array('col_name' => 'agency_name', 'order' => 'asc'));
		if ($project_id != 0 && $project_id != '') {
			$tpiQr = "SELECT tbl_project_agency.*, tbl_agency.agency_name
				FROM tbl_project_agency
				JOIN tbl_agency on tbl_agency.agency_id = tbl_project_agency.agency_id WHERE tbl_project_agency.project_id=$project_id GROUP BY tbl_project_agency.agency_id";
			$data['departmentList'] = $this->CustomMdl->rawQueryObject($tpiQr);
		} else {
			$data['departmentList'] = array();
		}

		if ($observation_id) {
			$data['obrDetails'] = $this->CommonMdl->getRow('tbl_tpi_observation', '*', array('tpi_observation_id' => $observation_id));
			$data['obrDocs'] = $this->CommonMdl->getResult('tbl_tpi_observation_doc', '*', array('is_delete' => 0, 'tpi_observation_id' => $observation_id));

		}
		$data['html'] = $this->load->view('ajax/TpiObservationFormViewAjax', $data, true);
		echo json_encode($data);
		exit;
	}

	public function progressBuilder()
	{
		$this->load->view('progressbuilder');
	}

	public function progressReport()
	{
		$this->load->view('report_progress_view');
	}

	public function uploadMasterRelevantDoc()
	{
		
		$document_type = $_POST['upload_master_doc'];
		$html = "";
		$sewerageImageDataToADD = array();
		$total_sewerageImageFiles = count($_FILES['file']['name']);
		for ($i = 0; $i < $total_sewerageImageFiles; $i++) {
			if (!empty($_FILES['file']['name'][$i])) {
				$_FILES['file1']['name'] = $_FILES['file']['name'][$i];
				$_FILES['file1']['type'] = $_FILES['file']['type'][$i];
				$_FILES['file1']['tmp_name'] = $_FILES['file']['tmp_name'][$i];
				$_FILES['file1']['error'] = $_FILES['file']['error'][$i];
				$_FILES['file1']['size'] = $_FILES['file']['size'][$i];
				$config['upload_path'] = 'uploads/tpi_doc/';
				$uploadedFiles = uploadFile('file1', $config);
				if ($uploadedFiles['status'] == 1) {
					$filename = $uploadedFiles['data'];
					$img = base_url() . $uploadedFiles['data'];
					$ext = pathinfo($filename, PATHINFO_EXTENSION);
					if ($ext == 'pdf') {
						$icon = '<i class="fa fa-file-pdf-o" aria-hidden="true"></i>';
					} elseif ($ext == 'docx') {
						$icon = '<i class="fa fa-file-word-o" aria-hidden="true"></i>';
					} else {
						//$icon = '<i class="fa fa-file-o"></i>';
						$icon = '<i class="fa fa-file-image-o" aria-hidden="true"></i>';
					}
					$html .= '<li class="box_styles relative img_top"><span class="img_bottom section_area"><div><input type="hidden" name="master_doc_name[]" value="' . $uploadedFiles['data'] . '" ><a href="' . $img . '" target="_balnk">' . $icon . '</a><a href="javascript:void(0)" class="crossIocn11"><i class="fa fa-times" id="removeRelevantDoc" data-uniqueDocId="0" aria-hidden="true"></i></a></div></span></li>';
				}
			}
		}
		$html .= '';
		echo $html;
	}

	public function uploadDeviationDoc()
	{
		$document_type = $_POST['upload_master_doc'];
		$doc_type = $_POST['doc_type'];
		$html = "";
		$sewerageImageDataToADD = array();
		$total_sewerageImageFiles = count($_FILES['file']['name']);
		for ($i = 0; $i < $total_sewerageImageFiles; $i++) {
			if (!empty($_FILES['file']['name'][$i])) {
				$_FILES['file1']['name'] = $_FILES['file']['name'][$i];
				$_FILES['file1']['type'] = $_FILES['file']['type'][$i];
				$_FILES['file1']['tmp_name'] = $_FILES['file']['tmp_name'][$i];
				$_FILES['file1']['error'] = $_FILES['file']['error'][$i];
				$_FILES['file1']['size'] = $_FILES['file']['size'][$i];
				$config['upload_path'] = 'uploads/tpi_doc/';
				$uploadedFiles = uploadFile('file1', $config);
				if ($uploadedFiles['status'] == 1) {
					$filename = $uploadedFiles['data'];
					$img = base_url() . $uploadedFiles['data'];
					$ext = pathinfo($filename, PATHINFO_EXTENSION);
					if ($ext == 'pdf') {
						$icon = '<i class="fa fa-file-pdf-o" aria-hidden="true"></i>';
					} elseif ($ext == 'docx') {
						$icon = '<i class="fa fa-file-word-o" aria-hidden="true"></i>';
					} else {
						//$icon = '<i class="fa fa-file-o"></i>';
						$icon = '<i class="fa fa-file-image-o" aria-hidden="true"></i>';
					}
					if($doc_type==1){
					$html .= '<li class="box_styles relative img_deviation"><span class="img_bottom section_area"><div><input type="hidden" name="deviation_doc_name[]" value="' . $uploadedFiles['data'] . '" ><a href="' . $img . '" target="_balnk">' . $icon . '</a><a href="javascript:void(0)" class="crossIocn11"><i class="fa fa-times" id="removeDeviationDoc" data-uniqueDocId="0" aria-hidden="true"></i></a></div></span></li>';
					}
					if($doc_type==2){
						$html .= '<li class="box_styles relative img_deviation"><span class="img_bottom section_area"><div><input type="hidden" name="labreport_doc_name[]" value="' . $uploadedFiles['data'] . '" ><a href="' . $img . '" target="_balnk">' . $icon . '</a><a href="javascript:void(0)" class="crossIocn11"><i class="fa fa-times" id="removeDeviationDoc" data-uniqueDocId="0" aria-hidden="true"></i></a></div></span></li>';

					}
				}
			}
		}
		$html .= '';
		echo $html;
	}

	public function uploadObservationChildDoc()
	{
		ini_set('upload_max_filesize', '100M');
		ini_set('post_max_size', '120M');
		ini_set('memory_limit', '256M');
		ini_set('max_execution_time', '300');
		ini_set('max_input_time', '300');
		$html = "";
		$sewerageImageDataToADD = array();
		$tpi_observation_id = $_POST['tpi_observation_id'];
		$total_ImageFiles = count($_FILES['file']['name']);
		for ($i = 0; $i < $total_ImageFiles; $i++) {
			if (!empty($_FILES['file']['name'][$i])) {
				$_FILES['file1']['name'] = $_FILES['file']['name'][$i];
				$_FILES['file1']['type'] = $_FILES['file']['type'][$i];
				$_FILES['file1']['tmp_name'] = $_FILES['file']['tmp_name'][$i];
				$_FILES['file1']['error'] = $_FILES['file']['error'][$i];
				$_FILES['file1']['size'] = $_FILES['file']['size'][$i];
				$config['upload_path'] = 'uploads/tpi_doc/';

				$config['max_size'] = 102400;

				$uploadedFiles = uploadFile('file1', $config);
				if ($uploadedFiles['status'] == 1) {
					$filename = $uploadedFiles['data'];
					$img = base_url() . $uploadedFiles['data'];
					$ext = pathinfo($filename, PATHINFO_EXTENSION);
					if ($ext == 'pdf') {
						$icon = '<i class="fa fa-file-pdf-o" aria-hidden="true"></i>';
					} elseif ($ext == 'docx') {
						$icon = '<i class="fa fa-file-word-o" aria-hidden="true"></i>';
					} else {
						//$icon = '<i class="fa fa-file-o"></i>';
						$icon = '<i class="fa fa-file-image-o" aria-hidden="true"></i>';
					}

					$html .= '<li class="box_styles relative img_top child_doc_li"><span class="img_bottom section_area"><div><input type="hidden" name="child_oservation_doc_name_' . $tpi_observation_id . '[]" value="' . $uploadedFiles['data'] . '" ><a href="" target="_balnk">' . $icon . '</a><a href="javascript:void(0)" class="crossIocn11"><i class="fa fa-times" id="removeObrChildDoc"  aria-hidden="true"></i></a> </div></span></li>';
				}
			}
		}
		$html .= '';
		echo $html;
	}

	public function submit_tpi()
	{
		//print_data($_POST);
		if (isset($_POST) && count($_POST) > 0 && !empty($_POST)) {
			$response = ['status' => 0, 'msg' => '', 'data' => '', 'key' => '', 'pid' => ''];
			$succesSaveMsg = "TPI Report Submitted Successfully";
			$succesUpdateMsg = "TPI Report Update Successfully";

			## ASSIGNING VARIABLES ##
			$cv_user_id = $this->session->userdata('cv_user_id');
			$edit_id = trim($_POST['edit_id']);
			$set_tpi_id = trim($_POST['set_tpi_id']);
			$dpt_id = trim($_POST['dpt_id']);
			$project_id = trim($_POST['project_id']);
			$agency_id = trim($_POST['agency_id']);
			$inspection_date = trim($_POST['inspection_date']);
			$supervisor_user_id = trim($_POST['supervisor_user_id']);
			$tpi_premises = trim($_POST['tpi_premises']);
			$inspection_status = trim($_POST['inspection_status']);
			$deviation_identified = trim($_POST['deviation_identified']);
			$scada_available = trim($_POST['scada_available']);

			$material_testing = trim($_POST['material_testing']);


			if ($inspection_status == 3) {
				$succesUpdateMsg = "TPI Report Verified Successfully";
			}
			if ($edit_id != '') {
				$proDetails = $this->CommonMdl->getRow('tbl_project', 'project_title', array('project_id' => $project_id));
				$current_date = date("Y-m-d H:i:s");
				$updateVal = array(
					'dpt_id' => $dpt_id,
					'project_id' => $project_id,
					'agency_id' => $agency_id,
					'inspection_date' => date('Y-m-d', strtotime($inspection_date)),
					'supervisor_user_id' => $supervisor_user_id,
					'tpi_premises' => $tpi_premises,
					'inspection_status' => $inspection_status,
					'deviation_identified' => $deviation_identified,
					'scada_available' => $scada_available,
					'material_testing' => $material_testing,
					'updated_on' => $current_date,
					'updated_by' => $cv_user_id
				);
				$res = $this->CommonMdl->updateData($updateVal, array('tpi_id ' => $edit_id), 'tbl_tpi');
				//echo $this->db->last_query(); die;
				if ($res) {
					## add more daviation identified document here----------------
					// if($deviation_identified == 0){
					if (!empty($_POST['deleteDeviationIdArr'])) {
						$deleteDeviationIdArr = $_POST['deleteDeviationIdArr'];
						for ($i = 0; $i < count($deleteDeviationIdArr); $i++) {
							$deleteData = array('is_delete' => 1);
							$this->CommonMdl->updateData($deleteData, array('deviaton_doc_id' => $deleteDeviationIdArr[$i],'doc_type' => 1), 'tbl_tpi_deviation_doc');
						}
					}
					if (!empty($_POST['deviation_doc_name'])) {
						$deviation_doc_name = $_POST['deviation_doc_name'];
						for ($i = 0; $i < count($deviation_doc_name); $i++) {
							$deviationDocData = array(
								'tpi_id' => $edit_id,
								'doc_type' => 1,
								'file_name' => $deviation_doc_name[$i],
								'created_on' => $current_date
							);
							$this->CommonMdl->insertRow($deviationDocData, 'tbl_tpi_deviation_doc');
						}
					}
					if (!empty($_POST['labreport_doc_name'])) {
						$labreport_doc_name = $_POST['labreport_doc_name'];
						for ($i = 0; $i < count($labreport_doc_name); $i++) {
							$deviationDocData = array(
								'tpi_id' => $edit_id,
								'doc_type' => 2,
								'file_name' => $labreport_doc_name[$i],
								'created_on' => $current_date
							);
							$this->CommonMdl->insertRow($deviationDocData, 'tbl_tpi_deviation_doc');
						}
					}
					// }

					## update complaince data into observation table here ------
					if ($inspection_status == 3 && $deviation_identified == 1) {
						if (!empty($_POST['edit_id_complaint_type'])) {
							$edit_id_complaint_type = $_POST['edit_id_complaint_type'];
							$complaint_type = $_POST['complaint_type'];
							for ($i = 0; $i < count($edit_id_complaint_type); $i++) {
								$updateType = array('compliant_type' => $complaint_type[$i]);
								$this->CommonMdl->updateData($updateType, array('tpi_observation_id' => $edit_id_complaint_type[$i]), 'tbl_tpi_observation');
							}
						}
					}

					## set notification logic here-----------------------------
					if ($inspection_status == 3) {
						$tpiObsrList = $this->CommonMdl->rawQueryObj("SELECT * FROM tbl_tpi_observation WHERE tpi_id=$edit_id GROUP BY agency_id");
						if (!empty($tpiObsrList)) {
							foreach ($tpiObsrList as $dataVal) {
								$tpi_id = $edit_id;
								$tpi_observation_id = $dataVal->tpi_observation_id;
								$agency_id = $dataVal->agency_id;

								$dataArr['notification_subject'] = 'Third Party Inspection';
								$link_url = base_url('TPI/view_only_tpi/' . $tpi_id);
								$dataArr['notification_message'] = 'The TPI agency has verified the observation assigned to you . <br> <a href="' . $link_url . '" >Click here</a> to view.';
								$dataArr['notification_url'] = $link_url;
								$dataArr['project_id'] = $project_id;
								$dataArr['tpi_observation_id'] = $tpi_observation_id;
								$dataArr['from_id'] = $this->session->userdata('cv_user_id');
								$dataArr['to_agency_id'] = $agency_id;
								$this->sentObservationNotification($dataArr);
							}
						}
					}

					## Create recent activity here start--------
					$action_type = 'update';
					$user_audit_log_data = array(
						'action_on' => 'TPI',
						'action_type' => $action_type,
						'action' => 'You have ' . $action_type . ' TPI for project ' . @$proDetails->project_title,
						'description' => 'You have ' . $action_type . ' TPI for project ' . @$proDetails->project_title,
					);
					add_user_audit_log($user_audit_log_data);
					## Create recent activity here end--------
					$response['msg'] = $succesUpdateMsg;
					$response['edit_id'] = $edit_id;
					$response['status'] = 1;
					echo json_encode($response);
					exit;
				} else {
					echo json_encode(array('status' => 'error', 'msg' => 'Getting technical issue please try again !'));
					exit;
				}
			} else {
				//$proDetails = $this->CommonMdl->getRow('tbl_project','project_title', array('project_id'=>$project_id));
				$current_date = date("Y-m-d H:i:s");
				$insertData = array(
					'dpt_id' => $dpt_id,
					'project_id' => $project_id,
					'agency_id' => $agency_id,
					'inspection_date' => date('Y-m-d', strtotime($inspection_date)),
					'supervisor_user_id' => $supervisor_user_id,
					'tpi_premises' => $tpi_premises,
					'inspection_status' => $inspection_status,
					'deviation_identified' => $deviation_identified,
					'scada_available' => $scada_available,
					'material_testing' => $material_testing,
					'created_on' => $current_date,
					'created_by' => $cv_user_id,
					'updated_on' => $current_date,
					'updated_by' => $cv_user_id
				);
				$insert_id = $this->CommonMdl->insertRow($insertData, 'tbl_tpi');
				if ($insert_id) {

					$this->CommonMdl->updateData(array('tpi_id' => $insert_id), array('tpi_id' => $set_tpi_id), 'tbl_tpi_observation');

					$this->CommonMdl->updateData(array('tpi_id' => $insert_id), array('tpi_id' => $set_tpi_id), 'tbl_tpi_observation_doc');

					
					## set notification logic here-----------------------------
					$tpiObsrList = $this->CommonMdl->rawQueryObj("SELECT * FROM tbl_tpi_observation WHERE tpi_id = $insert_id GROUP BY agency_id");

					if (!empty($tpiObsrList)) {
						$update = generateTPIandNCRids($insert_id);
						foreach ($tpiObsrList as $dataVal) {
							$tpi_id = $insert_id;
							$tpi_observation_id = $dataVal->tpi_observation_id;
							$agency_id = $dataVal->agency_id;

							$dataArr['notification_subject'] = 'TPI Observation Assigned';
							$link_url = base_url('TPI/manage_tpi/' . $tpi_id);
							$dataArr['notification_message'] = 'Third Party Observation has been assigned for your clarifications. <br> <a href="' . $link_url . '" >Click here</a> to update the report.';
							$dataArr['notification_url'] = $link_url;
							$dataArr['project_id'] = $project_id;
							$dataArr['tpi_observation_id'] = $tpi_observation_id;
							$dataArr['from_id'] = $this->session->userdata('cv_user_id');
							$dataArr['to_agency_id'] = $agency_id;
							$this->sentObservationNotification($dataArr);
						}
					}

					## add more daviation identified document here----------------
					// if($deviation_identified == 0){
						if (!empty($_POST['deleteDeviationIdArr'])) {
							$deleteDeviationIdArr = $_POST['deleteDeviationIdArr'];
							for ($i = 0; $i < count($deleteDeviationIdArr); $i++) {
								$deleteData = array('is_delete' => 1);
								$this->CommonMdl->updateData($deleteData, array('deviaton_doc_id' => $deleteDeviationIdArr[$i]), 'tbl_tpi_deviation_doc');
							}
						}
						if (!empty($_POST['deviation_doc_name'])) {
							$deviation_doc_name = $_POST['deviation_doc_name'];
							for ($i = 0; $i < count($deviation_doc_name); $i++) {
								$deviationDocData = array(
									'tpi_id' => $insert_id,
									'doc_type' => 1,
									'file_name' => $deviation_doc_name[$i],
									'created_on' => $current_date
								);
								$this->CommonMdl->insertRow($deviationDocData, 'tbl_tpi_deviation_doc');
							}
						}
						if (!empty($_POST['labreport_doc_name'])) {
							$labreport_doc_name = $_POST['labreport_doc_name'];
							for ($i = 0; $i < count($labreport_doc_name); $i++) {
								$deviationDocData1 = array(
									'tpi_id' => $insert_id,
									'doc_type' => 2,
									'file_name' => $labreport_doc_name[$i],
									'created_on' => $current_date
								);
								$this->CommonMdl->insertRow($deviationDocData1, 'tbl_tpi_deviation_doc');
							}
						}
					// }

					## Create recent activity here start--------
					$action_type = 'create';
					$user_audit_log_data = array(
						'action_on' => 'TPI',
						'action_type' => $action_type,
						'action' => 'You have ' . $action_type . ' TPI for project ' . @$proDetails->project_title,
						'description' => 'You have ' . $action_type . ' TPI for project ' . @$proDetails->project_title,
					);
					add_user_audit_log($user_audit_log_data);
					## Create recent activity here end--------
					$response['msg'] = $succesSaveMsg;
					$response['status'] = 1;
					echo json_encode($response);
					exit;
				}
			}
		} else {
			echo json_encode(array('status' => 'error', 'msg' => 'Invalid request !'));
			exit;
		}
	}

	public function insertTpiLog($arr){

		if (!empty($arr)) {
			$tpi_id = @$arr['tpi_id'];
			$action_info = @$arr['action_info'];
			$oldDetail = $this->CommonMdl->getRow('tbl_tpi', '*', array('tpi_id' => $tpi_id));
			if (!empty($oldDetail)) {
				$insertLog = array(
					'tpi_id' => $oldDetail->tpi_id,
					'dpt_id' => $oldDetail->dpt_id,
					'project_id' => $oldDetail->project_id,
					'inspection_date' => $oldDetail->inspection_date,
					'supervisor_user_id' => $oldDetail->supervisor_user_id,
					'tpi_premises' => $oldDetail->tpi_premises,
					'inspection_status' => $oldDetail->inspection_status,
					'comments' => $oldDetail->comments,
					'created_on' => date("Y-m-d H:i:s"),
					'action_info' => $action_info,
					'created_by' => $this->session->userdata('cv_user_id')
				);
				$this->CommonMdl->insertRow($insertLog, 'tbl_tpi_log');
			}
		}
		return true;
	}

	public function getTpiHistory($tpi_id)
	{
		//$invoice_id=25;
		$logArr = array();
		$customQry = "SELECT tbl_tpi_log.tpi_log_id, tbl_tpi_log.tpi_id, tbl_tpi_log.comments,tbl_tpi_log.inspection_status, tbl_tpi_log.action_info,tbl_tpi_log.created_on, 
					tbl_user.user_full_name,tbl_user.user_email, tbl_user.user_designation, tbl_user.mask_user, tbl_user.user_image, tbl_agency.agency_name 
			FROM tbl_tpi_log
			LEFT JOIN tbl_user ON tbl_user.user_id = tbl_tpi_log.created_by
			LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_user.agency_id
			WHERE tbl_tpi_log.tpi_id=$tpi_id ORDER BY tbl_tpi_log.tpi_id ASC";
		$logList = $this->CommonMdl->rawQueryObj($customQry);
		if (!empty($logList)) {
			$i = 0;
			foreach ($logList as $val) {
				$logArr[$i]['tpi_log_id'] = $val->tpi_log_id;
				$logArr[$i]['tpi_id'] = $val->tpi_id;
				$logArr[$i]['inspection_status'] = $val->inspection_status;
				$logArr[$i]['action_info'] = $val->action_info;
				$logArr[$i]['created_on'] = $val->created_on;
				$logArr[$i]['user_full_name'] = $val->user_full_name;
				$logArr[$i]['user_email'] = $val->user_email;
				$logArr[$i]['user_designation'] = $val->user_designation;
				$logArr[$i]['mask_user'] = $val->mask_user;
				$logArr[$i]['user_image'] = $val->user_image;
				$logArr[$i]['agency_name'] = $val->agency_name;
				$custom_msg = '';
				$comments = '';
				if ($val->action_info == 'add') {
					$custom_msg = 'Third Party Inspection has been submitted by the Inspection Supervisor ' . $val->user_full_name;
					$comments = $val->comments;
				}
				if ($val->action_info == 'update') {
					$custom_msg = 'Third Party Inspection has been updated by the Inspection Supervisor ' . $val->user_full_name;
					$comments = $val->comments;
				}

				$logArr[$i]['custom_msg'] = $custom_msg;
				$logArr[$i]['comments'] = $comments;
				$i++;
			}
		}
		//print_data($logArr);
		return $logArr;
	}

	public function submit_tpi_observation()
	{
		//print_data($_POST);
		if (isset($_POST) && count($_POST) > 0 && !empty($_POST)) {
			$response = ['status' => 0, 'msg' => '', 'data' => '', 'key' => '', 'pid' => ''];
			$succesSaveMsg = "Observation Added Successfully";
			$succesUpdateMsg = "Observation Updated Successfully";
			## ASSIGNING VARIABLES ##
			$cv_user_id = $this->session->userdata('cv_user_id');
			$edit_id = trim($_POST['edit_tpi_observation_id']);
			$tpi_id = trim($_POST['tpi_id']);
			$project_id = trim(@$_POST['project_id']);
			$agency_id = trim($_POST['observation_agency_id']);
			$description = trim($_POST['description']);
			$response_time = trim($_POST['response_time']);
			$observation_Type = trim($_POST['observation_Type']);
			$current_date = date("Y-m-d H:i:s");
			$observation_status = isset($_POST['observation_status']) ? $_POST['observation_status'] : 1;
			if ($edit_id != '') {
				$observationDeatils = $this->CommonMdl->getRow('tbl_tpi_observation', '*', array('tpi_observation_id' => $edit_id));
				$updateVal = array(
					'tpi_id' => $tpi_id,
					'agency_id' => $agency_id,
					'description' => $description,
					'response_time' => $response_time,
					'observation_Type'=>$observation_Type,
					'updated_on' => $current_date,
					'observation_status' => $observation_status,
					'updated_by' => $cv_user_id
				);
				$res = $this->CommonMdl->updateData($updateVal, array('tpi_observation_id ' => $edit_id), 'tbl_tpi_observation');
				if ($res) {
					// for relevent document insert here

					// insert log data hereeeeeeeee----------------
					$insertLog = 0;
					$insertData = array(
						'tpi_id' => $tpi_id,
						'tpi_observation_id' => $edit_id,
						'response_time' => $response_time,
						'observation_Type'=>$observation_Type,
						'created_on' => $current_date,
						'history_of' => 1,
						'created_by' => $cv_user_id,
						'updated_on' => $current_date,
						'observation_status' => $observation_status,
						'updated_by' => $cv_user_id
					);
					if ($observationDeatils->agency_id != $agency_id) {
						$insertData['agency_id'] =  $agency_id;
						$insertLog = 1;
						// sent notification here start------------------------------------------
						$dataArr['notification_subject'] = 'TPI Observation Assigned';
						$link_url = base_url('TPI/manage_tpi/' . $tpi_id);
						$dataArr['notification_message'] = 'has submitted TPI Observation for your review & action. <br> <a href="' . $link_url . '" >Click here</a> to view.';
						$dataArr['notification_url'] = $link_url;
						$dataArr['project_id'] = $project_id;
						$dataArr['tpi_observation_id'] = $edit_id;
						$dataArr['from_id'] = $this->session->userdata('cv_user_id');
						$dataArr['to_agency_id'] = $agency_id;
						$this->sentObservationNotification($dataArr);
						// Sent notification end---------------------

					}
					if ($observationDeatils->description != $description) {
						$insertData['description'] =  $description;
						$insertLog = 1;
					}
					if (!empty($_POST['deleteObservationIdArr'])) {
						$insertData['action_type'] = "User has deleted " . count($_POST['deleteObservationIdArr']) . " document";
						$insertLog = 1;
					}
					if (!empty($_POST['master_doc_name'])) {
						$insertLog = 1;
					}
					$insert_id = 0;
					if ($insertLog) {
						$insert_id = $this->CommonMdl->insertRow($insertData, 'tbl_tpi_observation_history');
					}

					if (!empty($_POST['deleteObservationIdArr'])) {
						$deleteObservationIdArr = $_POST['deleteObservationIdArr'];
						for ($i = 0; $i < count($deleteObservationIdArr); $i++) {
							$deleteData = array('is_delete' => 1);
							$this->CommonMdl->updateData($deleteData, array('tpi_observation_doc_id' => $deleteObservationIdArr[$i]), 'tbl_tpi_observation_doc');
						}
					}
					if (!empty($_POST['master_doc_name'])) {
						$master_doc_name = $_POST['master_doc_name'];
						for ($i = 0; $i < count($master_doc_name); $i++) {
							$RelevantDocData = array(
								'tpi_observation_id' => $edit_id,
								'tpi_observation_history_id' => $insert_id,
								'tpi_id' => $tpi_id,
								'doc_name' => $master_doc_name[$i],
								'created_on' => $current_date
							);
							$this->CommonMdl->insertRow($RelevantDocData, 'tbl_tpi_observation_doc');
						}
					}


					## Create recent activity here end--------
					$response['msg'] = $succesUpdateMsg;
					$response['edit_id'] = $edit_id;
					$response['status'] = 1;
					echo json_encode($response);
					exit;
				} else {
					echo json_encode(array('status' => 'error', 'msg' => 'Getting technical issue please try again !'));
					exit;
				}
			} else {

				$insertData = array(
					'tpi_id' => $tpi_id,
					'agency_id' => $agency_id,
					'description' => $description,
					'response_time' => $response_time,
					'observation_Type' => $observation_Type,
					'created_on' => $current_date,
					'created_by' => $cv_user_id,
					'updated_on' => $current_date,
					'observation_status' => 1,
					'updated_by' => $cv_user_id
				);
				$insert_id = $this->CommonMdl->insertRow($insertData, 'tbl_tpi_observation');
				if ($insert_id) {
					// insert log data hereeeeeeeee----------------
					$insertData = array(
						'tpi_id' => $tpi_id,
						'tpi_observation_id' => $insert_id,
						'agency_id' => $agency_id,
						'description' => $description,
						'response_time' => $response_time,
						'observation_Type' => $observation_Type,
						'created_on' => $current_date,
						'history_of' => 1,
						'action_type' => 'add',
						'created_by' => $cv_user_id,
						'updated_on' => $current_date,
						'updated_by' => $cv_user_id
					);
					$tpi_observation_history_id = $this->CommonMdl->insertRow($insertData, 'tbl_tpi_observation_history');

					if (!empty($_POST['master_doc_name'])) {
						$master_doc_name = $_POST['master_doc_name'];
						for ($i = 0; $i < count($master_doc_name); $i++) {
							$RelevantDocData = array(
								'tpi_observation_id' => $insert_id,
								'tpi_observation_history_id' => $tpi_observation_history_id,
								'tpi_id' => $tpi_id,
								'doc_name' => $master_doc_name[$i],
								'created_on' => $current_date
							);
							$this->CommonMdl->insertRow($RelevantDocData, 'tbl_tpi_observation_doc');
						}
					}
					$set_defalut_tpi_id = '12345';
        			$set_user_tpi = $this->session->userdata('cv_user_id');
					if ($tpi_id != $set_defalut_tpi_id.$set_user_tpi) {
						// sent notification here start------------------------------------------
						$dataArr['notification_subject'] = 'TPI Observation Assigned';
						$link_url = base_url('TPI/manage_tpi/' . $tpi_id);
						$dataArr['notification_message'] = 'Third Party Observation has been assigned for your clarifications. <br> <a href="' . $link_url . '" >Click here</a> to update the report.';
						$dataArr['notification_url'] = $link_url;
						$dataArr['project_id'] = $project_id;
						$dataArr['tpi_observation_id'] = $edit_id;
						$dataArr['from_id'] = $this->session->userdata('cv_user_id');
						$dataArr['to_agency_id'] = $agency_id;
						$this->sentObservationNotification($dataArr);
						// Sent notification end---------------------
					}
					$response['msg'] = $succesSaveMsg;
					$response['edit_id'] = $insert_id;
					$response['status'] = 1;
					echo json_encode($response);
					exit;
				}
			}
		} else {
			echo json_encode(array('status' => 'error', 'msg' => 'Invalid request !'));
			exit;
		}
	}

	// public function submit_observation_child_history()
	// {
	// 	//print_data($_POST);
	// 	if (isset($_POST) && count($_POST) > 0 && !empty($_POST)) {
	// 		$response = ['status' => 0, 'msg' => '', 'data' => '', 'key' => '', 'pid' => ''];
	// 		$succesSaveMsg = "Data updated successfully";
	// 		$succesUpdateMsg = "Data Updated successfully";
	// 		## ASSIGNING VARIABLES ##
	// 		$cv_user_id = $this->session->userdata('cv_user_id');
	// 		$tpi_id = trim($_POST['tpi_id']);
	// 		$project_id = trim($_POST['project_id']);
	// 		$supervisor_user_id = trim($_POST['supervisor_user_id']);
	// 		$observation_id = trim($_POST['observation_id']);
	// 		$description = trim($_POST['description']);
	// 		$agency_id = trim($_POST['agency_id']);
	// 		$observation_status = trim($_POST['observation_status']);
	// 		$current_date = date("Y-m-d H:i:s");
	// 		$insertData = array(
	// 			'tpi_id' => $tpi_id,
	// 			'tpi_observation_id' => $observation_id,
	// 			'description' => $description,
	// 			'created_on' => $current_date,
	// 			'history_of' => 2,
	// 			'action_type' => 'add',
	// 			'created_by' => $cv_user_id,
	// 			'updated_on' => $current_date,
	// 			'updated_by' => $cv_user_id
	// 		);
	// 		$latRecord = $this->CommonMdl->rawQueryObj("SELECT observation_status,agency_id FROM tbl_tpi_observation_history WHERE observation_status!= '' AND tpi_observation_id=$observation_id ORDER BY tpi_observation_history_id DESC LIMIT 1");
	// 		if (!empty($latRecord)) {
	// 			if (@$latRecord[0]->observation_status != $observation_status) {
	// 				$insertData['observation_status'] = $observation_status;
	// 			}
	// 		}
	// 		$latRecord2 = $this->CommonMdl->rawQueryObj("SELECT observation_status,agency_id FROM tbl_tpi_observation_history WHERE agency_id!= '' AND tpi_observation_id=$observation_id ORDER BY tpi_observation_history_id DESC LIMIT 1");
	// 		if (!empty($latRecord2)) {
	// 			if (@$latRecord2[0]->agency_id != $agency_id) {
	// 				$insertData['agency_id'] = $agency_id;
	// 			}
	// 		}
	// 		$insert_id = $this->CommonMdl->insertRow($insertData, 'tbl_tpi_observation_history');
	// 		if ($insert_id) {
	// 			$res = $this->CommonMdl->updateData(array('agency_id' => $agency_id, 'observation_status' => $observation_status), array('tpi_observation_id ' => $observation_id), 'tbl_tpi_observation');
	// 			if (!empty($_POST['child_oservation_doc_name_arr'])) {
	// 				$child_oservation_doc_name_arr = $_POST['child_oservation_doc_name_arr'];
	// 				for ($i = 0; $i < count($child_oservation_doc_name_arr); $i++) {
	// 					$RelevantDocData = array(
	// 						'tpi_observation_history_id' => $insert_id,
	// 						'tpi_observation_id' => $observation_id,
	// 						'doc_name' => $child_oservation_doc_name_arr[$i],
	// 						'created_on' => $current_date
	// 					);
	// 					$this->CommonMdl->insertRow($RelevantDocData, 'tbl_tpi_observation_history_doc');
	// 				}
	// 			}
	// 			if ($observation_status == 2) {
	// 				$inprogressObservationlist = $this->CommonMdl->getResult('tbl_tpi_observation', $clms = '*', array('is_delete' => 0, 'observation_status' => 1, 'tpi_id' => $tpi_id));
	// 				if (empty($inprogressObservationlist)) {
	// 					// sent notification here start------------------------------------------
	// 					$dataArr['notification_subject'] = 'TPI Observation Completed';
	// 					$link_url = base_url('TPI/manage_tpi/' . $tpi_id);
	// 					$dataArr['notification_message'] = 'Third Party Observation has been completed. <br> <a href="' . $link_url . '" >Click here</a> to update the report.';
	// 					$dataArr['notification_url'] = $link_url;
	// 					$dataArr['project_id'] = $project_id;
	// 					$dataArr['tpi_observation_id'] = $tpi_id;
	// 					$dataArr['from_id'] = $this->session->userdata('cv_user_id');
	// 					$dataArr['to_id'] = $supervisor_user_id;
	// 					$this->sentObservationNotificationToUser($dataArr);
	// 					// Sent notification end---------------------
	// 				}
	// 			} else {
	// 				// sent notification here start------------------------------------------
	// 				$dataArr['notification_subject'] = 'TPI Observation Update';
	// 				$link_url = base_url('TPI/manage_tpi/' . $tpi_id);
	// 				$dataArr['notification_message'] = 'Third Party Observation has been update. <br> <a href="' . $link_url . '" >Click here</a> to view the report.';
	// 				$dataArr['notification_url'] = $link_url;
	// 				$dataArr['project_id'] = $project_id;
	// 				$dataArr['tpi_observation_id'] = $tpi_id;
	// 				$dataArr['from_id'] = $this->session->userdata('cv_user_id');
	// 				$dataArr['to_id'] = $supervisor_user_id;
	// 				$this->sentObservationNotificationToUser($dataArr);
	// 				// Sent notification end---------------------
	// 			}
	// 			$response['msg'] = $succesSaveMsg;
	// 			$response['edit_id'] = $insert_id;
	// 			$response['status'] = 1;
	// 			echo json_encode($response);
	// 			exit;
	// 		}
	// 	} else {
	// 		echo json_encode(array('status' => 'error', 'msg' => 'Invalid request !'));
	// 		exit;
	// 	}
	// }
	public function submit_observation_child_history(){
		//print_data($_POST);
		if (isset($_POST) && count($_POST) > 0 && !empty($_POST)) {
			$response = ['status' => 0, 'msg' => '', 'data' => '', 'key' => '', 'pid' => ''];
			$succesSaveMsg = "Data updated successfully";
			$succesUpdateMsg = "Data Updated successfully";
			## ASSIGNING VARIABLES ##
			$cv_user_id = $this->session->userdata('cv_user_id');
			$tpi_id = trim($_POST['tpi_id']);
			$project_id = trim($_POST['project_id']);
			$supervisor_user_id = trim($_POST['supervisor_user_id']);
			$observation_id = trim($_POST['observation_id']);
			$description = trim($_POST['description']);
			$agency_id = trim($_POST['agency_id']);
			$observation_status = trim($_POST['observation_status']);
			$user_role_id = $this->session->userdata('cv_agency_role_id');
			if ($user_role_id == 4) {
				$observation_status = 2;
			}
			$current_date = date("Y-m-d H:i:s");

			$insertData = array(
				'tpi_id' => $tpi_id,
				'tpi_observation_id' => $observation_id,
				'description' => $description,
				'created_on' => $current_date,
				'observation_status' => $observation_status,
				'history_of' => 2,
				'action_type' => 'add',
				'created_by' => $cv_user_id,
				'updated_on' => $current_date,
				'updated_by' => $cv_user_id
			);

			$latRecord = $this->CommonMdl->rawQueryObj("SELECT observation_status,agency_id FROM tbl_tpi_observation_history WHERE observation_status!= '' AND tpi_observation_id=$observation_id ORDER BY tpi_observation_history_id DESC LIMIT 1");
			if (!empty($latRecord)) {
				if (@$latRecord[0]->observation_status != $observation_status) {
					$insertData['observation_status'] = $observation_status;
				}
			}
			$latRecord2 = $this->CommonMdl->rawQueryObj("SELECT observation_status,agency_id FROM tbl_tpi_observation_history WHERE agency_id!= '' AND tpi_observation_id=$observation_id ORDER BY tpi_observation_history_id DESC LIMIT 1");

			if (!empty($latRecord2)) {
				if (@$latRecord2[0]->agency_id != $agency_id) {
					$insertData['agency_id'] = $agency_id;
				}
			}

			$insert_id = $this->CommonMdl->insertRow($insertData, 'tbl_tpi_observation_history');
			if ($insert_id) {


				$res = $this->CommonMdl->updateData(array('agency_id' => $agency_id, 'observation_status' => $observation_status), array('tpi_observation_id ' => $observation_id), 'tbl_tpi_observation');
				if (!empty($_POST['child_oservation_doc_name_arr'])) {
					$child_oservation_doc_name_arr = $_POST['child_oservation_doc_name_arr'];
					for ($i = 0; $i < count($child_oservation_doc_name_arr); $i++) {
						$RelevantDocData = array(
							'tpi_observation_history_id' => $insert_id,
							'tpi_observation_id' => $observation_id,
							'doc_name' => $child_oservation_doc_name_arr[$i],
							'created_on' => $current_date
						);
						$this->CommonMdl->insertRow($RelevantDocData, 'tbl_tpi_observation_history_doc');
					}
				}

				if ($observation_status == 2 || $observation_status == 3 || $observation_status == 4) {
					$inprogressObservationlist = $this->CommonMdl->getResult('tbl_tpi_observation', $clms = '*', array('is_delete' => 0, 'observation_status' => 1, 'tpi_id' => $tpi_id));
					if (empty($inprogressObservationlist)) {
						// sent notification here start------------------------------------------
						$dataArr['notification_subject'] = 'TPI Observation Completed';
						$link_url = base_url('TPI/manage_tpi/' . $tpi_id);
						$dataArr['notification_message'] = 'Third Party Observation has been completed. <br> <a href="' . $link_url . '" >Click here</a> to update the report.';
						$dataArr['notification_url'] = $link_url;
						$dataArr['project_id'] = $project_id;
						$dataArr['tpi_observation_id'] = $tpi_id;
						$dataArr['from_id'] = $this->session->userdata('cv_user_id');
						$dataArr['to_id'] = $supervisor_user_id;
						$this->sentObservationNotificationToUser($dataArr);
						// Sent notification end---------------------
					}
				} else {
					// sent notification here start------------------------------------------
					$dataArr['notification_subject'] = 'TPI Observation Update';
					$link_url = base_url('TPI/manage_tpi/' . $tpi_id);
					$dataArr['notification_message'] = 'Third Party Observation has been update. <br> <a href="' . $link_url . '" >Click here</a> to view the report.';
					$dataArr['notification_url'] = $link_url;
					$dataArr['project_id'] = $project_id;
					$dataArr['tpi_observation_id'] = $tpi_id;
					$dataArr['from_id'] = $this->session->userdata('cv_user_id');
					$dataArr['to_id'] = $supervisor_user_id;
					$this->sentObservationNotificationToUser($dataArr);
					// Sent notification end---------------------
				}

				$response['msg'] = $succesSaveMsg;
				$response['edit_id'] = $insert_id;
				$response['status'] = 1;
				echo json_encode($response);
				exit;
			}
		} else {
			echo json_encode(array('status' => 'error', 'msg' => 'Invalid request !'));
			exit;
		}
	}

	public function delete_observation()
	{
		//print_data($_POST);
		if (isset($_POST) && count($_POST) > 0 && !empty($_POST)) {
			$response = ['status' => 0, 'msg' => '', 'data' => '', 'key' => '', 'pid' => ''];
			$succesUpdateMsg = "Record deleted successfully";
			## ASSIGNING VARIABLES ##
			$cv_user_id = $this->session->userdata('cv_user_id');
			$tpi_id = trim($_POST['tpi_id']);
			$project_id = trim(@$_POST['project_id']);
			$delete_observation_id = trim($_POST['delete_observation_id']);
			$current_date = date("Y-m-d H:i:s");
			$updateData = array(
				'is_delete' => 1,
				'updated_on' => $current_date,
				'updated_by' => $cv_user_id
			);
			$res = $this->CommonMdl->updateData($updateData, array('tpi_observation_id' => $delete_observation_id), 'tbl_tpi_observation');
			if ($res) {

				$details = $this->CommonMdl->getRow('tbl_tpi_observation', '*', array('tpi_observation_id' => $delete_observation_id));
				// sent notification here start------------------------------------------
				$dataArr['notification_subject'] = 'TPI Observation Deleted';
				$link_url = base_url('TPI/manage_tpi/' . $tpi_id);
				$dataArr['notification_message'] = 'Third Party Observation has been deleted. <br> <a href="' . $link_url . '" >Click here</a> to update the report.';
				$dataArr['notification_url'] = $link_url;
				$dataArr['project_id'] = $project_id;
				$dataArr['tpi_observation_id'] = $delete_observation_id;
				$dataArr['from_id'] = $this->session->userdata('cv_user_id');
				$dataArr['to_agency_id'] = @$details->agency_id;
				$this->sentObservationNotification($dataArr);
				// Sent notification end---------------------

				$response['msg'] = $succesUpdateMsg;
				$response['edit_id'] = $delete_observation_id;
				$response['status'] = 1;
				echo json_encode($response);
				exit;
			}
		} else {
			echo json_encode(array('status' => 'error', 'msg' => 'Invalid request !'));
			exit;
		}
	}

	public function delete_tpi()
	{
		//print_data($_POST);
		if (isset($_POST) && count($_POST) > 0 && !empty($_POST)) {
			$response = ['status' => 0, 'msg' => '', 'data' => '', 'key' => '', 'pid' => ''];
			$succesUpdateMsg = "Record deleted successfully";
			## ASSIGNING VARIABLES ##
			$cv_user_id = $this->session->userdata('cv_user_id');
			$tpi_id = trim($_POST['tpi_id']);
			$current_date = date("Y-m-d H:i:s");
			$updateData = array(
				'is_delete' => 1,
				'updated_on' => $current_date,
				'updated_by' => $cv_user_id
			);
			$res = $this->CommonMdl->updateData($updateData, array('tpi_id' => $tpi_id), 'tbl_tpi');
			if ($res) {
				$response['msg'] = $succesUpdateMsg;
				$response['edit_id'] = $tpi_id;
				$response['status'] = 1;
				echo json_encode($response);
				exit;
			}
		} else {
			echo json_encode(array('status' => 'error', 'msg' => 'Invalid request !'));
			exit;
		}
	}

	public function observation_doc_model_ajax()
	{
		$data = array();
		$ajaxArr = array();
		$tpi_id = trim(@$_POST['tpi_id']);
		if ($tpi_id) {
			$observationArr = array();
			$observationList = $this->CommonMdl->getResult('tbl_tpi_observation', $clms = 'tpi_observation_id, description, compliant_type', array('is_delete' => 0, 'tpi_id' => $tpi_id), array('col_name' => 'tpi_observation_id', 'order' => 'asc'));
			if (!empty($observationList)) {
				$i = 0;
				foreach ($observationList as $dataVal) {
					$ajaxArr['docs'][$i]['description'] = $dataVal->description;
					$ajaxArr['docs'][$i]['complaint_type'] = $dataVal->compliant_type;
					$ajaxArr['docs'][$i]['observationDocObj'] = $this->CommonMdl->getResult('tbl_tpi_observation_doc', $clms = 'tpi_observation_doc_id, doc_name', array('is_delete' => 0, 'tpi_observation_id' => $dataVal->tpi_observation_id), array('col_name' => 'tpi_observation_doc_id', 'order' => 'desc'));
					$ajaxArr['docs'][$i]['childObservationDocObj'] = $this->CommonMdl->getResult('tbl_tpi_observation_history_doc', $clms = 'tpi_observation_history_doc_id, doc_name', array('is_delete' => 0, 'tpi_observation_id' => $dataVal->tpi_observation_id), array('col_name' => 'tpi_observation_history_doc_id', 'order' => 'desc'));
					$i++;
				}
			}
		}
		$data['html'] = $this->load->view('ajax/TpiObservationDocViewAjax', $ajaxArr, true);
		echo json_encode($data);
		exit;
	}

	public function sentObservationNotification($dataArr)
	{
		if (!empty($dataArr)) {
			if (isset($dataArr['notification_subject'])) {
				$notification_subject = $dataArr['notification_subject'];
			} else {
				$notification_subject = '';
			}
			if (isset($dataArr['notification_message'])) {
				$notification_message = $dataArr['notification_message'];
			} else {
				$notification_message = '';
			}
			if (isset($dataArr['reject_reason'])) {
				$reject_reason = $dataArr['reject_reason'];
			} else {
				$reject_reason = '';
			}
			if (isset($dataArr['notification_url'])) {
				$notification_url = $dataArr['notification_url'];
			} else {
				$notification_url = '';
			}
			if (isset($dataArr['project_id'])) {
				$project_id = $dataArr['project_id'];
			} else {
				$project_id = 0;
			}
			if (isset($dataArr['tpi_observation_id'])) {
				$tpi_observation_id = $dataArr['tpi_observation_id'];
			} else {
				$tpi_observation_id = 0;
			}
			if (isset($dataArr['from_id'])) {
				$from_id = $dataArr['from_id'];
			} else {
				$from_id = 0;
			}
			if (isset($dataArr['to_agency_id'])) {
				$to_agency_id = $dataArr['to_agency_id'];
			} else {
				$to_agency_id = 0;
			}
			$userList = $this->CommonMdl->getResult('tbl_user', 'user_id', array('user_type' => 'cv', 'user_delete_status' => 'no', 'user_status' => 1, 'agency_id' => $to_agency_id), array('col_name' => 'user_id', 'order' => 'asc'));
			// $customQry = "SELECT tbl_user.user_id FROM tbl_user
			// JOIN tbl_user_project ON tbl_user_project.user_id = tbl_user.user_id
			// WHERE tbl_user.user_status=1 AND tbl_user.user_type='cv' AND tbl_user.user_delete_status='no' AND tbl_user.agency_id=$agency_id AND tbl_user_project.project_id=$project_id";
			// $userList = $this->CommonMdl->rawQueryObj($customQry);

			if (!empty($userList)) {
				$notificationData = array(
					'notification_subject' => $notification_subject,
					'notification_message' => $notification_message,
					'reject_reason' => $reject_reason,
					'notification_url' => $notification_url,
					'project_id' => $project_id,
					'other_module_id' => $tpi_observation_id,
					'notification_for' => 'tpi',
					'created_on' => date("Y-m-d H:i:s"),
					'created_by' => $from_id
				);
				$notification_id = $this->CommonMdl->insertRow($notificationData, 'tbl_notification');
				foreach ($userList as $userVal) {
					if ($notification_id) {
						$user_notify_data = array(
							'user_id' => $userVal->user_id,
							'notification_id' => $notification_id,
							'read_status' => 0
						);
						$this->CommonMdl->insertRow($user_notify_data, 'tbl_notification_recipient');
					}
				}
			}
			return true;
		}
	}

	public function sentObservationNotificationToUser($dataArr)
	{
		if (!empty($dataArr)) {
			if (isset($dataArr['notification_subject'])) {
				$notification_subject = $dataArr['notification_subject'];
			} else {
				$notification_subject = '';
			}
			if (isset($dataArr['notification_message'])) {
				$notification_message = $dataArr['notification_message'];
			} else {
				$notification_message = '';
			}
			if (isset($dataArr['reject_reason'])) {
				$reject_reason = $dataArr['reject_reason'];
			} else {
				$reject_reason = '';
			}
			if (isset($dataArr['notification_url'])) {
				$notification_url = $dataArr['notification_url'];
			} else {
				$notification_url = '';
			}
			if (isset($dataArr['project_id'])) {
				$project_id = $dataArr['project_id'];
			} else {
				$project_id = 0;
			}
			if (isset($dataArr['tpi_observation_id'])) {
				$tpi_observation_id = $dataArr['tpi_observation_id'];
			} else {
				$tpi_observation_id = 0;
			}
			if (isset($dataArr['from_id'])) {
				$from_id = $dataArr['from_id'];
			} else {
				$from_id = 0;
			}
			if (isset($dataArr['to_id'])) {
				$to_id = $dataArr['to_id'];
			} else {
				$to_id = 0;
			}
			$notificationData = array(
				'notification_subject' => $notification_subject,
				'notification_message' => $notification_message,
				'reject_reason' => $reject_reason,
				'notification_url' => $notification_url,
				'project_id' => $project_id,
				'other_module_id' => $tpi_observation_id,
				'notification_for' => 'tpi',
				'created_on' => date("Y-m-d H:i:s"),
				'created_by' => $from_id
			);
			$notification_id = $this->CommonMdl->insertRow($notificationData, 'tbl_notification');
			if ($notification_id) {
				$user_notify_data = array(
					'user_id' => $to_id,
					'notification_id' => $notification_id,
					'read_status' => 0
				);
				$this->CommonMdl->insertRow($user_notify_data, 'tbl_notification_recipient');
			}
			return true;
		}
	}



	// start dashboard function here----------------------
	public function dashboard()
	{
		$user_id = $this->session->userdata('cv_user_id');
		$department_id = $this->input->post('department_id');
		$agency_id = $this->input->post('agency_id');
		$project_id = $this->input->post('project_id');
		$vendor_name = $this->input->post('vendor_id');
		$status = $this->input->post('status_id');
		$data = array();
		$data['departmentList'] = $this->CommonMdl->getResult('tbl_agency', $clms = '*', array('agency_status' => 1, 'agency_role_id' => 4), array('col_name' => 'agency_name', 'order' => 'asc'));
		$data['agencyList'] = $this->CommonMdl->getResult('tbl_agency', $clms = '*', array('agency_status' => 1), array('col_name' => 'agency_name', 'order' => 'asc'));
		$data['usersProjectList'] = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		$vendorList = " Select p.project_id, p.vendor_name
		from tbl_project p
		join tbl_agency a ON a.agency_id = p.project_department_id
		join tbl_agency b ON b.agency_id = p.executing_agency_id
		where p.is_deleted = 0 and p.project_status=1  AND p.vendor_name IS NOT NULL AND p.vendor_name != 'NULL'
		";
		$data['vendorList'] = $this->CustomMdl->rawQueryObject($vendorList);
		//pie graph data
		$data['pending'] = 0;
		$data['ongoing'] = 0;
		$data['closed'] = 0;
		$data['inspection_chart'] = [];
		//////NCR ATR wise graph 
		$data['ncr_atr_chart'] = [];
		///ATR pending chart
		$data['atr_full_chart'] = [];
		$data['agency_wise_chart'] = [];
		$data['ProjectPhotoAndVideoData'] = [];

		$this->load->view('DashboardTPIView/DashboardTPIView', $data);
	}

	private function applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status)
	{
		if (!empty($department_id)) {
			$this->db->where_in('p.project_department_id', $department_id);
		}

		if (!empty($agency_id)) {
			$this->db->where_in('p.executing_agency_id', $agency_id);
		}

		if (!empty($project_id)) {
			$this->db->where_in('t.project_id', $project_id);
		}

		if (!empty($vendor_name)) {
			$this->db->where_in('p.vendor_name', $vendor_name);
		}

		if (!empty($status)) {
			$this->db->where_in('t.inspection_status', $status);
		}
	}

	public function DashboardTPIViewAjax(){

		$department_id = $this->input->post('department_id');
		$agency_id = $this->input->post('agency_id');
		$project_id = $this->input->post('project_id');
		$vendor_name = $this->input->post('vendor_id');
		$status = $this->input->post('status_id');
		$condi = '';
		$user_id = $this->session->userdata('cv_user_id');

		if (!empty($department_id) && is_array($department_id)) {
			$ids = array_map('intval', $department_id);
			$condi .= " AND ( p.project_department_id IN (" . implode(',', $ids) . ") OR p.executing_agency_id IN(" . implode(',', $ids) . ") )";
		}
		// atr_pending
		if (!empty($agency_id) && is_array($agency_id)) {
			$agency_ids = array_map('intval', $agency_id);
			$condi .= " AND ( p.project_department_id IN(" . implode(',', $agency_ids) . ") OR p.executing_agency_id IN(" . implode(',', $agency_ids) . ") )";
		}

		if (!empty($project_id) && is_array($project_id)) {
			$ids = array_map('intval', $project_id);
			$condi .= " AND p.project_id IN (" . implode(',', $ids) . ")";
		}

		if (!empty($vendor_name) && is_array($vendor_name)) {
			$ids = array_map(function ($val) {
				return "'" . addslashes($val) . "'";
			}, $vendor_name);
			$condi .= " AND p.vendor_name IN (" . implode(',', $ids) . ")";
		}

		// tbl_tpi_observation tto"
		if (!empty($status) && is_array($status)) {
			$ids = array_map('intval', $status);
			$condi .= " AND t.inspection_status IN (" . implode(',', $ids) . ")";
		}
	
		$sqlProjectPhotoAndVideo = "
				SELECT  
					d.doc_name AS photo_name,
					d.created_on AS photo_created_on

				FROM tbl_tpi_observation_doc d

				JOIN tbl_tpi t 
					ON d.tpi_id = t.tpi_id

				JOIN tbl_agency a  
					ON a.agency_id = t.dpt_id

				JOIN tbl_project p  
					ON p.project_id = t.project_id

				JOIN tbl_user_project up 
            		ON up.user_id = $user_id AND up.allowed_status = 1

				WHERE 
					p.is_deleted = 0
					AND t.is_delete = 0
					$condi
				GROUP BY p.project_id
				";
		$data['ProjectPhotoAndVideoData'] = $this->CommonMdl->rawQueryObj($sqlProjectPhotoAndVideo);



		$user_id = $this->session->userdata('cv_user_id');

		$this->db->select('COUNT(DISTINCT t.project_id) as total');
		$this->db->from('tbl_tpi t');
		$this->db->join('tbl_project p', 'p.project_id=t.project_id');
		$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');
		$this->db->where('t.is_delete', 0);
		$this->db->where('p.is_deleted', 0);
		$this->db->where('up.user_id', $user_id);
		$this->db->where('p.project_status', 1);
		$this->db->where('up.allowed_status', 1);
		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);
		$data['total'] = $this->db->get()->row()->total;

		/*$this->db->select('COUNT(t.tts_task_id) as total');
					$this->db->from('tbl_tts_task t');
					$this->db->join('tbl_project p', 'p.project_id = t.project_id', 'left');
					$this->db->join('tbl_agency a', 'a.agency_id = t.agency_id', 'left');
					$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');
					$this->db->join('tbl_tts_task_status s', 's.tts_task_status_id = t.tts_task_status_id', 'inner');

					//$this->db->where('t.ticket_type', 'Inspection');
					$this->db->where('t.tts_task_status_id', 3); 
					$this->db->where('a.agency_role_id', 4);
					$this->db->where('p.is_deleted', 0);
					$this->db->where('p.project_status', 1);
					$this->db->where('t.tts_task_delete_status', 'no');
					$this->db->where('up.user_id', $user_id);
					$this->db->where('up.allowed_status', 1);

					$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);

             $data['total'] = $this->db->get()->row()->total ?? 0;*/

		$this->db->select('COUNT(t.tts_task_id) as total');
		$this->db->from('tbl_tts_task t');
		$this->db->join('tbl_project p', 'p.project_id = t.project_id', 'left');
		$this->db->join('tbl_agency a', 'a.agency_id = t.agency_id', 'left');
		$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');
		//$this->db->join('tbl_tts_task_status s', 's.tts_task_status_id = t.tts_task_status_id', 'inner');
		$this->db->where_in('t.ticket_type', ['Inspection', 'inspection']);
		$this->db->where_in('t.tts_task_status_id ', [1, 3]);
		//$this->db->where('a.agency_role_id', 4);
		$this->db->where('p.is_deleted', 0);
		$this->db->where('p.project_status', 1);
		$this->db->where('t.tts_task_delete_status', 'no');
		$this->db->where('up.user_id', $user_id);
		$this->db->where('up.allowed_status', 1);
		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);
		$data['inspection_raised'] = $this->db->get()->row()->total ?? 0;


		$this->db->select('COUNT(DISTINCT t.tts_task_id) as total');
		$this->db->from('tbl_tts_task t');
		$this->db->join('tbl_project p', 'p.project_id = t.project_id', 'left');
		$this->db->join('tbl_agency a', 'a.agency_id = t.agency_id', 'left');
		$this->db->join('tbl_user_project up', 'up.project_id = t.project_id');
		$this->db->join('tbl_tpi tt', 'tt.project_id = t.project_id AND tt.is_delete = 0', 'left');
		$this->db->where_in('t.ticket_type', ['Inspection', 'inspection']);
		$this->db->where('t.tts_task_status_id', 1);
		$this->db->where('tt.tpi_id IS NULL', NULL, FALSE);
		//$this->db->where('a.agency_role_id', 4);
		$this->db->where('t.tts_task_delete_status', 'no');
		$this->db->where('p.is_deleted', 0);
		$this->db->where('p.project_status', 1);
		$this->db->where('up.user_id', $user_id);
		$this->db->where('up.allowed_status', 1);
		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);
		$data['inspection_pending'] = $this->db->get()->row()->total ?? 0;


		$this->db->select('COUNT(t.tts_task_id) as total');
		$this->db->from('tbl_tts_task t');
		$this->db->join('tbl_tts_task_status s', 's.tts_task_status_id = t.tts_task_status_id', 'inner');
		$this->db->join('tbl_tpi tt', 'tt.project_id = t.project_id AND tt.is_delete = 0', 'left');
		$this->db->join('tbl_project p', 'p.project_id = t.project_id', 'left');
		$this->db->join('tbl_agency a', 'a.agency_id = t.agency_id', 'left');
		$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');
		$this->db->where_in('t.ticket_type', ['Inspection', 'inspection']);
		$this->db->where('t.tts_task_status_id ', 1);
		$this->db->where('tt.tpi_id IS NULL', NULL, FALSE);
		$this->db->where('t.tts_task_due_date >=', date('Y-m-d'));
		$this->db->where('t.tts_task_delete_status', 'no');
		$this->db->where('p.is_deleted', 0);
		$this->db->where('p.project_status', 1);
		$this->db->where('up.user_id', $user_id);
		$this->db->where('up.allowed_status', 1);
		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);
		$data['inspection_upcoming'] = $this->db->get()->row()->total ?? 0;


		$this->db->select('COUNT(t.tts_task_id) as total');
		$this->db->from('tbl_tts_task t');
		$this->db->join('tbl_tts_task_status s', 's.tts_task_status_id = t.tts_task_status_id', 'inner');
		$this->db->join('tbl_tpi tt', 'tt.project_id = t.project_id AND tt.is_delete = 0', 'left');
		$this->db->join('tbl_project p', 'p.project_id = t.project_id', 'left');
		$this->db->join('tbl_agency a', 'a.agency_id = t.agency_id', 'left');
		$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');
		$this->db->where_in('t.ticket_type', ['Inspection', 'inspection']);
		$this->db->where('t.tts_task_status_id ', 1);
		$this->db->where('tt.tpi_id IS NULL', NULL, FALSE);
		$this->db->where('t.tts_task_due_date <', date('Y-m-d'));
		$this->db->where('t.tts_task_delete_status', 'no');
		$this->db->where('p.is_deleted', 0);
		$this->db->where('p.project_status', 1);
		$this->db->where('up.user_id', $user_id);
		$this->db->where('up.allowed_status', 1);
		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);
		$data['inspection_delayed'] = $this->db->get()->row()->total ?? 0;


		// $this->db->select('COUNT(t.tts_task_id) as total');
		// $this->db->from('tbl_tts_task t');
		// $this->db->join('tbl_tts_task_status s', 's.tts_task_status_id = t.tts_task_status_id', 'inner');
		// $this->db->join('tbl_project p', 'p.project_id = t.project_id', 'left');
		// $this->db->join('tbl_agency a', 'a.agency_id = t.agency_id', 'left');
		// $this->db->join('tbl_user_project up', 'up.project_id=t.project_id');
		// $this->db->where_in('t.ticket_type', ['Inspection', 'inspection']);
		// $this->db->where('t.tts_task_status_id !=', 3);
		// $this->db->where('t.tts_task_due_date <', date('Y-m-d'));
		// $this->db->where('t.tts_task_delete_status', 'no');
		// $this->db->where('p.is_deleted', 0);
		// $this->db->where('p.project_status', 1);
		// $this->db->where('up.user_id', $user_id);
		// $this->db->where('up.allowed_status', 1);
		// $this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);
		// $data['inspection_delayed'] = $this->db->get()->row()->total ?? 0;



		$this->db->select('COUNT(DISTINCT t.tpi_id) as total , 
				COUNT(DISTINCT t.tpi_id) as total,

				COUNT(DISTINCT CASE 
					WHEN DATEDIFF(t.created_on, t.inspection_date) <= 3 
					THEN t.tpi_id END) as within_3_days,

				COUNT(DISTINCT CASE 
					WHEN DATEDIFF(t.created_on, t.inspection_date) BETWEEN 4 AND 10 
					THEN t.tpi_id END) as days_4_10,

				COUNT(DISTINCT CASE 
					WHEN DATEDIFF(t.created_on, t.inspection_date) BETWEEN 11 AND 30 
					THEN t.tpi_id END) as days_11_30,

				COUNT(DISTINCT CASE 
					WHEN DATEDIFF(t.created_on, t.inspection_date) > 30 
					THEN t.tpi_id END) as above_30_days');

		$this->db->from('tbl_tpi t');
		$this->db->join('tbl_project p', 'p.project_id = t.project_id', 'left');
		$this->db->join('tbl_tpi_observation o', 'o.tpi_id = t.tpi_id', 'left');
		//$this->db->where('t.inspection_status', 2);
		$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');
		$this->db->where('t.is_delete', 0);
		$this->db->where('p.is_deleted', 0);
		$this->db->where('up.user_id', $user_id);
		$this->db->where('p.project_status', 1);
		$this->db->where('up.allowed_status', 1);
		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);
		$result = $this->db->get()->row();
		$data['inspection_report_submitted'] = (!empty($result) && $result->total) ? $result->total : 0;
		$data['inspection_report_within_3_days'] = (!empty($result) && $result->within_3_days) ? $result->within_3_days : 0;
		$data['inspection_report_days_4_10'] = (!empty($result) && $result->days_4_10) ? $result->days_4_10 : 0;
		$data['inspection_report_days_11_30'] = (!empty($result) && $result->days_11_30) ? $result->days_11_30 : 0;
		$data['inspection_report_above_30_days'] = (!empty($result) && $result->above_30_days) ? $result->above_30_days : 0;

		$this->db->select('COUNT( DISTINCT o.tpi_observation_id) as total,
				COUNT(DISTINCT CASE 
					WHEN o.response_time = 7 
					THEN o.tpi_observation_id END) as compliance_in_7_days,

				COUNT(DISTINCT CASE 
					WHEN o.response_time = 15 
					THEN o.tpi_observation_id END) as compliance_in_15_days,

				COUNT(DISTINCT CASE 
					WHEN o.response_time = 30 
					THEN o.tpi_observation_id END) as compliance_in_30_days
				');
		$this->db->from('tbl_tpi_observation o');
		$this->db->join('tbl_tpi t', 't.tpi_id = o.tpi_id', 'left');
		$this->db->join('tbl_project p', 'p.project_id = t.project_id', 'left');
		$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');
		$this->db->where_in('o.observation_status', [1, 2, 3, 4, 5]);
		// $this->db->where('t.inspection_status!=', 3);
		$this->db->where('o.is_delete', 0);
		$this->db->where('t.is_delete', 0);
		$this->db->where('p.is_deleted', 0);
		$this->db->where('p.project_status', 1);
		$this->db->where('up.allowed_status', 1);
		$this->db->where('up.user_id', $user_id);
		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);
		$result = $this->db->get()->row();
		$data['ncr_raised'] = (!empty($result) && $result->total) ? $result->total : 0;
		$data['compliance_in_7_days'] = (!empty($result) && $result->compliance_in_7_days) ? $result->compliance_in_7_days : 0;
		$data['compliance_in_15_days'] = (!empty($result) && $result->compliance_in_15_days) ? $result->compliance_in_15_days : 0;
		$data['compliance_in_30_days'] = (!empty($result) && $result->compliance_in_30_days) ? $result->compliance_in_30_days : 0;



		$this->db->select('COUNT(DISTINCT o.tpi_observation_id) as total');
		$this->db->from('tbl_tpi_observation o');
		$this->db->join('tbl_tpi t', 't.tpi_id = o.tpi_id', 'left');
		$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');
		$this->db->join('tbl_project p', 'p.project_id = t.project_id', 'left');
		$this->db->where_in('o.observation_status', [1, 2, 3]);
		$this->db->where('t.inspection_status!=', 3);
		$this->db->where('o.is_delete', 0);
		$this->db->where('t.is_delete', 0);
		$this->db->where('p.is_deleted', 0);
		$this->db->where('p.project_status', 1);
		$this->db->where('up.allowed_status', 1);
		$this->db->where('up.user_id', $user_id);
		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);
		$result = $this->db->get()->row();
		$data['in_progress'] = (!empty($result) && $result->total) ? $result->total : 0;


		$this->db->select('COUNT(DISTINCT o.tpi_observation_id) as total,
				COUNT(DISTINCT CASE 
					WHEN o.response_time = 7 AND DATEDIFF(CURDATE(), o.created_on ) > 7 
					THEN  o.tpi_observation_id END) as delay_7_days,

				COUNT(DISTINCT CASE 
					WHEN  o.response_time = 15 AND DATEDIFF(CURDATE(), o.created_on ) > 15 
					THEN  o.tpi_observation_id END) as delay_15_days,

				COUNT(DISTINCT CASE 
					WHEN o.response_time = 30 AND DATEDIFF(CURDATE(), o.created_on ) >  30  
					THEN  o.tpi_observation_id END) as delay_30_days');

		$this->db->from('tbl_tpi_observation o');
		$this->db->join('tbl_tpi t', 't.tpi_id = o.tpi_id');
		$this->db->join('tbl_project p', 'p.project_id = t.project_id');
		$this->db->join('tbl_user_project up', 'up.project_id = t.project_id');
		$this->db->where('o.observation_status', 1);
		$this->db->where('t.inspection_status!=', 3);
		$this->db->where('o.is_delete', 0);
		$this->db->where('t.is_delete', 0);
		$this->db->where('p.is_deleted', 0);
		$this->db->where('p.project_status', 1);
		$this->db->where('up.allowed_status', 1);
		$this->db->where('up.user_id', $user_id);
		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);
		$result = $this->db->get()->row();
		$data['atr_pending'] = (int)($result->total ?? 0);
		$data['delay_data'] = [
			'delay_7_days'  => (int) ($result->delay_7_days ?? 0),
			'delay_15_days' => (int) ($result->delay_15_days ?? 0),
			'delay_30_days' => (int) ($result->delay_30_days ?? 0)
		];

		$this->db->select('COUNT(DISTINCT o.tpi_observation_id) as atr_submitted,
			COUNT(DISTINCT CASE 
				WHEN (o.observation_status = 2 OR o.observation_status = 4 OR o.observation_status = 5) AND o.tpi_observation_id NOT IN( SELECT tbl_tpi_observation_history.tpi_observation_id FROM tbl_tpi_observation_history WHERE tbl_tpi_observation_history.observation_status = 3 )
				THEN  o.tpi_observation_id END) as atr_submitted_not_verified,

			COUNT(DISTINCT CASE 
				WHEN o.observation_status = 3 
				THEN  o.tpi_observation_id END) as atr_submitted_atr_rejected,

			COUNT(DISTINCT CASE 
				WHEN (o.observation_status = 2 OR o.observation_status = 4 OR o.observation_status = 5) AND o.tpi_observation_id IN( SELECT tbl_tpi_observation_history.tpi_observation_id FROM tbl_tpi_observation_history WHERE tbl_tpi_observation_history.observation_status = 3 )
				THEN  o.tpi_observation_id END) as atr_submitted_Reverification');

		$this->db->from('tbl_tpi_observation o');
		$this->db->join('tbl_tpi t', 't.tpi_id = o.tpi_id', 'left');
		$this->db->join('tbl_project p', 'p.project_id = t.project_id', 'left');
		$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');
		$this->db->where_in('o.observation_status', [2, 3]);
		$this->db->where('t.inspection_status!=', 3);
		$this->db->where('o.is_delete', 0);
		$this->db->where('t.is_delete', 0);
		$this->db->where('p.is_deleted', 0);
		$this->db->where('p.project_status', 1);
		$this->db->where('up.allowed_status', 1);
		$this->db->where('up.user_id', $user_id);
		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);
		$result = $this->db->get()->row();
		$data['atr_submitted'] = $result->atr_submitted ?? 0;
		$data['atr_submitted_not_verified'] = $result->atr_submitted_not_verified ?? 0;
		$data['atr_submitted_atr_rejected'] = $result->atr_submitted_atr_rejected ?? 0;
		$data['atr_submitted_Reverification'] = $result->atr_submitted_Reverification ?? 0;
		

		$this->db->select('COUNT(DISTINCT o.tpi_observation_id) as total,
				COUNT(DISTINCT CASE 
					WHEN o.observation_status = 5
					THEN  o.tpi_observation_id END) as ncr_resolved_atr_closed,

				COUNT(DISTINCT CASE 
					WHEN o.observation_status = 4
					THEN  o.tpi_observation_id END) as ncr_resolved_atr_complied');
		$this->db->from('tbl_tpi_observation o');
		$this->db->join('tbl_tpi t', 't.tpi_id = o.tpi_id', 'left');
		$this->db->join('tbl_project p', 'p.project_id = t.project_id', 'left');
		$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');
		$this->db->where_in('o.observation_status', [4, 5]);
		// $this->db->where('t.inspection_status', 3);
		$this->db->where('o.is_delete', 0);
		$this->db->where('t.is_delete', 0);
		$this->db->where('p.is_deleted', 0);
		$this->db->where('p.project_status', 1);
		$this->db->where('up.allowed_status', 1);
		$this->db->where('up.user_id', $user_id);
		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);
		$result = $this->db->get()->row();
		$data['ncr_Resolved'] = $result->total ?? 0;
		$data['ncr_resolved_atr_closed'] = $result->ncr_resolved_atr_closed ?? 0;
		$data['ncr_resolved_atr_complied'] = $result->ncr_resolved_atr_complied ?? 0;




		

		// $this->db->select("
		// 	COUNT(DISTINCT CASE 
		// 		WHEN DATEDIFF(CURDATE(), DATE_ADD(o.created_on, INTERVAL o.response_time DAY)) BETWEEN 1 AND 7
		// 		THEN o.tpi_observation_id END) AS delay_7_days,

		// 	COUNT(DISTINCT CASE 
		// 		WHEN DATEDIFF(CURDATE(), DATE_ADD(o.created_on, INTERVAL o.response_time DAY)) BETWEEN 8 AND 15
		// 		THEN o.tpi_observation_id END) AS delay_15_days,

		// 	COUNT(DISTINCT CASE 
		// 		WHEN DATEDIFF(CURDATE(), DATE_ADD(o.created_on, INTERVAL o.response_time DAY)) > 15
		// 		THEN o.tpi_observation_id END) AS delay_30_days
		// ", FALSE);

		
		$this->db->select('COUNT(DISTINCT o.tpi_observation_id) as total');
		$this->db->from('tbl_tpi_observation o');
		$this->db->join('tbl_tpi t', 't.tpi_id = o.tpi_id', 'left');
		$this->db->join('tbl_project p', 'p.project_id = t.project_id', 'left');
		$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');
		$this->db->where('o.observation_status', 5);
		$this->db->where('o.is_delete', 0);
		$this->db->where('t.is_delete', 0);
		$this->db->where('p.is_deleted', 0);
		$this->db->where('up.user_id', $user_id);
		$this->db->where('p.project_status', 1);
		$this->db->where('up.allowed_status', 1);
		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);

		$data['atr_closed'] = $this->db->get()->row()->total ?? 0;

		////ATR Rejected


		$this->db->select('COUNT(DISTINCT o.tpi_observation_id) as total');
		$this->db->from('tbl_tpi_observation o');
		$this->db->join('tbl_tpi t', 't.tpi_id = o.tpi_id', 'left');
		$this->db->join('tbl_project p', 'p.project_id = t.project_id', 'left');
		$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');
		$this->db->where('o.observation_status', 3);
		$this->db->where('o.is_delete', 0);
		$this->db->where('t.is_delete', 0);
		$this->db->where('p.is_deleted', 0);
		$this->db->where('up.user_id', $user_id);
		$this->db->where('p.project_status', 1);
		$this->db->where('up.allowed_status', 1);
		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);
		$data['atr_rejected'] = $this->db->get()->row()->total ?? 0;
		/////NCR Complied

		$this->db->select('COUNT(DISTINCT o.tpi_observation_id) as total');
		$this->db->from('tbl_tpi_observation o');
		$this->db->join('tbl_tpi t', 't.tpi_id = o.tpi_id', 'left');
		$this->db->join('tbl_project p', 'p.project_id = t.project_id', 'left');
		$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');
		$this->db->where('o.observation_status', 4);
		$this->db->where('o.is_delete', 0);
		$this->db->where('t.is_delete', 0);
		$this->db->where('p.is_deleted', 0);
		$this->db->where('up.user_id', $user_id);
		$this->db->where('p.project_status', 1);
		$this->db->where('up.allowed_status', 1);
		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);
		$data['ncr_complied'] = $this->db->get()->row()->total ?? 0;




		/////atr resubmit
		$this->db->select('COUNT(DISTINCT h1.tpi_observation_id) as total');
		$this->db->from('tbl_tpi_observation_history h1');
		$this->db->join(
			'tbl_tpi_observation_history h2',
			'h1.tpi_observation_id = h2.tpi_observation_id'
		);
		$this->db->join('tbl_tpi_observation o', 'o.tpi_observation_id = h1.tpi_observation_id', 'left');
		$this->db->join('tbl_tpi t', 't.tpi_id = o.tpi_id', 'left');
		$this->db->join('tbl_project p', 'p.project_id = t.project_id', 'left');
		$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');
		$this->db->where('h1.observation_status', 3); // rejected
		$this->db->where('h2.observation_status', 2); // resubmitted
		$this->db->where_not_in('o.observation_status', [4, 5]);
		$this->db->where('h2.tpi_observation_history_id > h1.tpi_observation_history_id');

		$this->db->where('o.is_delete', 0);
		$this->db->where('p.is_deleted', 0);
		$this->db->where('up.user_id', $user_id);
		$this->db->where('p.project_status', 1);
		$this->db->where('up.allowed_status', 1);

		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);

		$data['atr_resubmitted'] = $this->db->get()->row()->total ?? 0;



		///inspection closed
		$this->db->select('COUNT(DISTINCT t.tpi_id) as total');
		$this->db->from('tbl_tpi t');
		$this->db->join('tbl_project p', 'p.project_id = t.project_id', 'left');
		$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');
		$this->db->where('t.inspection_status', 3);
		$this->db->where('t.is_delete', 0);
		$this->db->where('p.is_deleted', 0);
		$this->db->where('up.user_id', $user_id);
		$this->db->where('p.project_status', 1);
		$this->db->where('up.allowed_status', 1);
		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);
		$data['inspection_closed'] = $this->db->get()->row()->total ?? 0;

		$this->db->select("
			p.project_code as pmis_id,
			p.project_title,
			a.agency_name as department,
			t.tpi_premises,
			DATE_FORMAT(t.inspection_date,'%d-%m-%Y') as inspection_date,
			o.description,

			CASE 

			WHEN o.observation_status = 3 THEN 'ATR Rejected'

				WHEN o.observation_status = 2 AND EXISTS (
					SELECT 1 FROM tbl_tpi_observation_history h1
					JOIN tbl_tpi_observation_history h2 
					ON h1.tpi_observation_id = h2.tpi_observation_id
					WHERE h1.observation_status = 3
					AND h2.observation_status = 2
					AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
					AND h1.tpi_observation_id = o.tpi_observation_id
				) THEN 'ATR Resubmitted'

				WHEN o.observation_status = 5 THEN 'ATR Closed'
				WHEN o.observation_status = 4 THEN 'NCR Complied'

				ELSE 'NCR Raised'   
			END as ncr_atr_status,

			DATE_FORMAT(o.updated_on,'%d-%m-%Y') as last_updated
		");
		$this->db->from('tbl_tpi_observation o');
		$this->db->join('tbl_tpi t', 't.tpi_id=o.tpi_id');
		$this->db->join('tbl_project p', 'p.project_id=t.project_id');
		$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');
		$this->db->join('tbl_agency a', 'a.agency_id=t.dpt_id');
		$this->db->where('t.is_delete', 0);
		$this->db->where('o.is_delete', 0);

		$this->db->where('p.is_deleted', 0);
		$this->db->where('up.allowed_status', 1);
		$this->db->where('up.user_id', $user_id);

		$this->db->group_by('p.project_id');
		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);

		$data['ncr_atr_list'] = $this->db->get()->result();


		///status wise list
		$this->db->select("
		COUNT(*) as total,

		COUNT(DISTINCT o.tpi_observation_id) as ncr_raised,
		SUM(CASE WHEN observation_status=2 THEN 1 ELSE 0 END) as atr_submitted,
		SUM(CASE WHEN observation_status=3 THEN 1 ELSE 0 END) as atr_rejected,
		SUM(CASE WHEN observation_status=4 THEN 1 ELSE 0 END) as complied,
		SUM(CASE WHEN observation_status=5 THEN 1 ELSE 0 END) as closed
		");

		$this->db->from('tbl_tpi_observation o');
		$this->db->join('tbl_tpi t', 't.tpi_id=o.tpi_id');
		$this->db->join('tbl_project p', 'p.project_id=t.project_id');
		$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');
		$this->db->where('o.is_delete', 0);
		$this->db->where('p.is_deleted', 0);
		$this->db->where('up.allowed_status', 1);
		$this->db->where('up.user_id', $user_id);
		// $this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);
		$data['status_table'] = $this->db->get()->result();

		/////project wise list
		$this->db->select("
		p.project_code as pmis_id,
		p.project_title,
		a.agency_name,

		CASE 
			WHEN t.inspection_status = 1 THEN 'In Progress'
			WHEN t.inspection_status = 2 THEN 'Completed'
			WHEN t.inspection_status = 3 THEN 'Verified'
			WHEN t.inspection_status = 4 THEN 'Delayed'
		END as status,

		COUNT(DISTINCT o.tpi_observation_id) as total_obs,

		COUNT(DISTINCT CASE WHEN o.observation_status = 3 THEN o.tpi_observation_id END) as rejected,

		COUNT(DISTINCT CASE WHEN o.observation_status = 4 THEN o.tpi_observation_id END) as complied
		");

		$this->db->from('tbl_tpi t');

		$this->db->join('tbl_project p', 'p.project_id = t.project_id');
		$this->db->join('tbl_agency a', 'a.agency_id = t.dpt_id');
		$this->db->join('tbl_tpi_observation o', 'o.tpi_id = t.tpi_id');
		$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');

		$this->db->where('o.is_delete', 0);
		$this->db->where('t.is_delete', 0);
		$this->db->where('p.is_deleted', 0);
		$this->db->where('up.allowed_status', 1);
		$this->db->where('up.user_id', $user_id);
		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);
		$this->db->group_by('t.project_id');

		$data['project_table'] = $this->db->get()->result();




		////inspection wise list
		// $this->db->select("
		// t.tpi_id,
		// t.inspection_date,
		// a.agency_name,

		// COUNT(DISTINCT o.tpi_observation_id) as total_obs,
		// COUNT(DISTINCT CASE WHEN o.observation_status = 5 THEN o.tpi_observation_id END) as closed_obs
		// ");

		// $this->db->from('tbl_tpi t');
		// $this->db->join('tbl_tpi_observation o', 'o.tpi_id=t.tpi_id');
		// $this->db->join('tbl_agency a', 'a.agency_id=t.dpt_id');

		// $this->db->where('o.is_delete', 0);
		// $this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);

		// $this->db->group_by('t.tpi_id');

		// $data['inspection_table'] = $this->db->get()->result();

		$this->db->select("
			t.tpi_id,
			p.project_code as pmis_id,
			p.project_title,
			a.agency_name as department,
			t.tpi_premises,
			DATE_FORMAT(t.inspection_date,'%d-%m-%Y') as inspection_date,

			CASE 
				WHEN t.inspection_status = 1 THEN 'In Progress'
				WHEN t.inspection_status = 2 THEN 'Completed'
				WHEN t.inspection_status = 3 THEN 'Verified'
				WHEN t.inspection_status = 4 THEN 'Delayed'
			END as inspection_status,

			COUNT(DISTINCT o.tpi_observation_id) as ncr_raised,

			

            
			COUNT(CASE WHEN o.observation_status = 3 THEN 1 END) as atr_rejected,

			COUNT(CASE 
				WHEN o.observation_status = 2 AND EXISTS (
					SELECT 1 FROM tbl_tpi_observation_history h1
					JOIN tbl_tpi_observation_history h2 
					ON h1.tpi_observation_id = h2.tpi_observation_id
					WHERE h1.observation_status = 3
					AND h2.observation_status = 2
					AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
					AND h1.tpi_observation_id = o.tpi_observation_id
				)
			THEN 1 END) as atr_resubmitted,

			COUNT(CASE WHEN o.observation_status = 5 THEN 1 END) as atr_closed
			");

		$this->db->from('tbl_tpi t');
		$this->db->join('tbl_project p', 'p.project_id=t.project_id');
		$this->db->join('tbl_agency a', 'a.agency_id=t.dpt_id');
		$this->db->join('tbl_tpi_observation o', 'o.tpi_id=t.tpi_id', 'left');
		$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');

		$this->db->where('o.is_delete', 0);
		$this->db->where('t.is_delete', 0);
		$this->db->where('p.is_deleted', 0);
		$this->db->where('up.allowed_status', 1);
		$this->db->where('up.user_id', $user_id);
		$this->db->group_by('t.tpi_id');
		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);
		$data['inspection_list'] = $this->db->get()->result();

		//grpah data
		///////////pie graph - WITH FILTERS
		$this->db->select('COUNT(DISTINCT t.tpi_id) as total');
		$this->db->from('tbl_tpi t');
		$this->db->join('tbl_project p', 'p.project_id = t.project_id', 'left');
		$this->db->join('tbl_tpi_observation o', 'o.tpi_id = t.tpi_id', 'left');
		$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');
		$this->db->where('t.inspection_status', 1);
		$this->db->where('t.is_delete', 0);
		$this->db->where('p.is_deleted', 0);
		$this->db->where('up.user_id', $user_id);
		$this->db->where('p.project_status', 1);
		$this->db->where('up.allowed_status', 1);
		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);
		$data['pending'] = $this->db->get()->row()->total ?? 0;

		$this->db->select('COUNT(DISTINCT t.tpi_id) as total');
		$this->db->from('tbl_tpi t');
		$this->db->join('tbl_project p', 'p.project_id = t.project_id', 'left');
		$this->db->join('tbl_tpi_observation o', 'o.tpi_id = t.tpi_id', 'left');
		$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');
		$this->db->where('t.inspection_status', 4);
		$this->db->where('t.is_delete', 0);
		$this->db->where('p.is_deleted', 0);
		$this->db->where('up.user_id', $user_id);
		$this->db->where('p.project_status', 1);
		$this->db->where('up.allowed_status', 1);
		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);
		$data['ongoing'] = $this->db->get()->row()->total ?? 0;

		$this->db->select('COUNT(DISTINCT t.tpi_id) as total');
		$this->db->from('tbl_tpi t');
		$this->db->join('tbl_project p', 'p.project_id = t.project_id', 'left');
		$this->db->join('tbl_tpi_observation o', 'o.tpi_id = t.tpi_id', 'left');
		$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');
		$this->db->where_in('t.inspection_status', [2, 3]);
		$this->db->where('t.is_delete', 0);
		$this->db->where('p.is_deleted', 0);
		$this->db->where('up.user_id', $user_id);
		$this->db->where('p.project_status', 1);
		$this->db->where('up.allowed_status', 1);
		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);
		$data['closed'] = $this->db->get()->row()->total ?? 0;

		///inspection chart - WITH FILTERS
		$this->db->select('
				a.agency_name as department_name,

				COUNT(DISTINCT t.tpi_id) as submitted,

				COUNT(DISTINCT CASE 
					WHEN t.inspection_status = 3 THEN t.tpi_id 
				END) as closed
			');

		$this->db->from('tbl_tpi t');
		$this->db->join('tbl_agency a', 'a.agency_id = t.dpt_id');
		$this->db->join('tbl_project p', 'p.project_id = t.project_id', 'left');
		$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');

		$this->db->where('t.is_delete', 0);
		$this->db->where('p.is_deleted', 0);
		$this->db->where('up.user_id', $user_id);
		$this->db->where('p.project_status', 1);
		$this->db->where('up.allowed_status', 1);

		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);

		$this->db->group_by('t.dpt_id');

		$data['inspection_chart'] = $this->db->get()->result();

		//////////NCR ATR CHART
		$this->db->select("
			a.agency_name as department_name,

			COUNT(DISTINCT o.tpi_observation_id ) as ncr_raised,

			COUNT(CASE WHEN o.observation_status = 1 THEN 1 END ) as atr_pending,

			COUNT(DISTINCT CASE 
				WHEN o.observation_status = 3 THEN o.tpi_observation_id 
			END) as rejected,

			COUNT(DISTINCT CASE 
				WHEN o.observation_status = 2 AND EXISTS (
					SELECT 1 FROM tbl_tpi_observation_history h1
					JOIN tbl_tpi_observation_history h2 
						ON h1.tpi_observation_id = h2.tpi_observation_id
					WHERE h1.observation_status = 3
					AND h2.observation_status = 2
					AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
					AND h1.tpi_observation_id = o.tpi_observation_id
				)
			THEN o.tpi_observation_id END) as resubmitted,

			COUNT(DISTINCT CASE 
				WHEN o.observation_status = 5 THEN o.tpi_observation_id 
			END) as closed,

			COUNT(DISTINCT CASE 
				WHEN o.observation_status = 4 THEN o.tpi_observation_id 
			END) as complied
		");

		$this->db->from('tbl_tpi_observation o');
		$this->db->join('tbl_tpi t', 't.tpi_id = o.tpi_id');
		$this->db->join('tbl_project p', 'p.project_id = t.project_id', 'left');
		$this->db->join('tbl_agency a', 'a.agency_id = t.dpt_id');
		$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');
		$this->db->where('o.is_delete', 0);
		$this->db->where('t.is_delete', 0);
		$this->db->where('p.is_deleted', 0);
		$this->db->where('up.user_id', $user_id);
		$this->db->where('p.project_status', 1);
		$this->db->where('up.allowed_status', 1);
		$this->db->group_by('t.dpt_id');
		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);



		$data['ncr_atr_chart'] = $this->db->get()->result();



		///ATR pending chart
		$this->db->select("
			a.agency_name as department_name,

			COUNT(DISTINCT CASE WHEN o.observation_status = 1 THEN o.tpi_observation_id END) as pending,

			COUNT(DISTINCT CASE WHEN o.observation_status = 3 THEN o.tpi_observation_id END) as rejected,

			COUNT(DISTINCT CASE 
				WHEN o.observation_status = 2 
				AND EXISTS (
					SELECT 1 FROM tbl_tpi_observation_history h2
					WHERE h2.tpi_observation_id = o.tpi_observation_id
					AND h2.observation_status = 3
				)
			THEN o.tpi_observation_id END) as resubmitted,

			COUNT(DISTINCT CASE WHEN o.observation_status = 5 THEN o.tpi_observation_id END) as closed,

			COUNT(DISTINCT CASE WHEN o.observation_status = 4 THEN o.tpi_observation_id END) as complied
		");

		$this->db->from('tbl_tpi_observation o');

		$this->db->join('tbl_tpi t', 't.tpi_id = o.tpi_id');
		$this->db->join('tbl_project p', 'p.project_id = t.project_id', 'left');
		$this->db->join('tbl_agency a', 'a.agency_id = t.dpt_id');
		$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');
		$this->db->where('o.is_delete', 0);
		$this->db->where('t.is_delete', 0);
		$this->db->where('p.is_deleted', 0);
		$this->db->where('up.user_id', $user_id);
		$this->db->where('p.project_status', 1);
		$this->db->where('up.allowed_status', 1);

		$this->db->group_by('t.dpt_id');

		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);

		$data['atr_full_chart'] = $this->db->get()->result();


		//////agency wise graph

		$this->db->select("
		a.agency_name,

		SUM(CASE WHEN o.observation_status = 3 THEN 1 ELSE 0 END) as rejected,

		SUM(CASE 
			WHEN o.observation_status = 2 
			AND EXISTS (
				SELECT 1 FROM tbl_tpi_observation_history h2 
				WHERE h2.tpi_observation_id = o.tpi_observation_id 
				AND h2.observation_status = 3
			)
		THEN 1 ELSE 0 END) as resubmitted,

		SUM(CASE WHEN o.observation_status = 5 THEN 1 ELSE 0 END) as closed,

		SUM(CASE WHEN o.observation_status = 4 THEN 1 ELSE 0 END) as complied
		");

		$this->db->from('tbl_tpi_observation o');
		$this->db->join('tbl_tpi t', 't.tpi_id = o.tpi_id');
		$this->db->join('tbl_project p', 'p.project_id = t.project_id', 'left');
		$this->db->join('tbl_user_project up', 'up.project_id=t.project_id');
		$this->db->join('tbl_agency a', 'a.agency_id = t.dpt_id');
		$this->db->where('o.is_delete', 0);
		$this->db->where('t.is_delete', 0);
		$this->db->where('p.is_deleted', 0);
		$this->db->where('up.allowed_status', 1);
		$this->db->where('up.user_id', $user_id);
		$this->applyFilters($department_id, $agency_id, $project_id, $vendor_name, $status);
		$this->db->group_by('t.dpt_id');
		$data['agency_wise_chart'] = $this->db->get()->result();




		//photo
		$sqlProjectPhotoAndVideo = "
				SELECT  
					d.doc_name AS photo_name,
					d.created_on AS photo_created_on

				FROM tbl_tpi_observation_doc d

				JOIN tbl_tpi t 
					ON d.tpi_id = t.tpi_id

				JOIN tbl_agency a  
					ON a.agency_id = t.dpt_id

				JOIN tbl_project p  
					ON p.project_id = t.project_id

				JOIN tbl_user_project up 
            		ON up.project_id = t.project_id 

				WHERE 
					p.is_deleted = 0
					AND t.is_delete = 0
					AND up.user_id = $user_id AND up.allowed_status = 1
					$condi
				GROUP BY p.project_id
				";

		$data['ProjectPhotoAndVideoData'] = $this->CommonMdl->rawQueryObj($sqlProjectPhotoAndVideo);
		// print_data($data);



		$html = $this->load->view('DashboardTPIView/DashboardTPIViewAjax', $data, true);
		echo $html;
	}

	function modalPopUpData(){
		$department_id = $this->input->post('department_id');
		$agency_id = $this->input->post('agency_id');
		$project_id = $this->input->post('project_id');
		$vendor_name = $this->input->post('vendor_id');
		$status = $this->input->post('status_id');
		$condi = '';

		if (!empty($department_id) && is_array($department_id)) {
			$ids = array_map('intval', $department_id);
			$condi .= " AND p.project_department_id IN (" . implode(',', $ids) . ")";
		}

		if (!empty($agency_id) && is_array($agency_id)) {
			$agency_ids = array_map('intval', $agency_id);
			$condi .= " AND p.executive_agency_id IN (" . implode(',', $agency_ids) . ")";
		}

		if (!empty($project_id) && is_array($project_id)) {
			$ids = array_map('intval', $project_id);
			$condi .= " AND p.project_id IN (" . implode(',', $ids) . ")";
		}

		if (!empty($vendor_name) && is_array($vendor_name)) {
			$ids = array_map(function ($val) {
				return "'" . addslashes($val) . "'";
			}, $vendor_name);
			$condi .= " AND p.vendor_name IN (" . implode(',', $ids) . ")";
		}

		// tbl_tpi_observation tto"
		if (!empty($status) && is_array($status)) {
			$ids = array_filter(array_map('intval', $status));
			if (!empty($ids)) {
				$condi .= " AND t.inspection_status IN (" . implode(',', $ids) . ")";
			}
		}

		$type = $this->input->post('type');
		$user_id = $this->session->userdata('cv_user_id');

		switch ($type) {

			case 'totalproject':

				$sql = "SELECT DISTINCT t.project_id,
									p.project_id as pmis_id,
									p.project_code ,
									p.project_title,
								a.agency_name as department,
							     t.tpi_premises,
							DATE_FORMAT(t.inspection_date,'%d-%m-%Y') as inspection_date,
							o.description,
							CASE 
							WHEN o.observation_status = 3 THEN 'ATR Rejected'

							WHEN o.observation_status = 2 AND EXISTS (
								SELECT 1 FROM tbl_tpi_observation_history h1
								JOIN tbl_tpi_observation_history h2 
									ON h1.tpi_observation_id = h2.tpi_observation_id
								WHERE h1.observation_status = 3
								AND h2.observation_status = 2
								AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
								AND h1.tpi_observation_id = o.tpi_observation_id
							) THEN 'ATR Resubmitted'
							 WHEN o.observation_status = 2 THEN 'ATR Submitted' 

							WHEN o.observation_status = 5 THEN 'ATR Closed'
							WHEN o.observation_status = 4 THEN 'NCR Complied'

							ELSE 'NCR Raised'   
						END as ncr_atr_status,
						
                         CASE WHEN t.inspection_status= 1 THEN 'In Progress'
						      WHEN t.inspection_status= 2 THEN 'Completed'
							  WHEN t.inspection_status= 3 THEN 'Verified'
							  WHEN t.inspection_status= 4 THEN 'Delay' END AS inspection_wise_status,

						DATE_FORMAT(o.updated_on,'%d-%m-%Y') as last_updated

						FROM tbl_tpi_observation o
								JOIN tbl_tpi t ON t.tpi_id = o.tpi_id
								JOIN tbl_project p ON p.project_id = t.project_id
								JOIN tbl_agency a ON a.agency_id = t.dpt_id
								JOIN tbl_user_project up ON up.project_id = t.project_id

								WHERE t.is_delete = 0
								AND o.is_delete = 0
								AND p.is_deleted = 0
								AND p.project_status = 1
								AND up.user_id = $user_id
								AND up.allowed_status = 1

								$condi

								GROUP BY p.project_id
								ORDER BY o.updated_on DESC
								";

				break;

			case 'inspection_raised':

				$sql = "SELECT 
						p.project_id as pmis_id,
						p.project_code ,
						p.project_title,
						a.agency_name as department,
						t.*,
						DATE_FORMAT(t.tts_task_due_date,'%d-%m-%Y') as due_date,
					
						t.tts_task_assigned_to,
						u.user_full_name as assigned_to,
						t.created_by,
						u2.user_full_name as created_by_name,
						
						pr.tts_task_priority_title as priority,
						DATE_FORMAT(t.created_on,'%d-%m-%Y') as created_date,
						s.tts_task_status_title as task_status

					FROM tbl_tts_task t

					
					

					JOIN tbl_project p ON p.project_id = t.project_id
					JOIN tbl_agency a ON a.agency_id = t.agency_id
					JOIN tbl_user_project up ON up.project_id = t.project_id
                    JOIN tbl_user u ON u.user_id=t.tts_task_assigned_to
					JOIN tbl_user u2 ON u2.user_id=t.created_by
					LEFT JOIN tbl_tts_task_status s 
						ON s.tts_task_status_id = t.tts_task_status_id

					LEFT JOIN tbl_tts_task_priority pr 
						ON pr.tts_task_priority_id = t.tts_task_priority_id

					WHERE t.ticket_type IN ('Inspection','inspection')
					
					AND p.is_deleted = 0
					AND p.project_status = 1
					AND t.tts_task_delete_status = 'no'
					AND t.tts_task_status_id IN (1,3)
				
					AND up.user_id = $user_id
					AND up.allowed_status = 1

					$condi

					ORDER BY t.created_on DESC
					";
				break;
				


			case 'inspection_pending':

				$sql = "SELECT  
							p.project_id as pmis_id,
							p.project_code,
							p.project_title,
							a.agency_name as department,
							t.*,
							DATE_FORMAT(t.tts_task_due_date,'%d-%m-%Y') as due_date,
							t.tts_task_title,
							t.tts_task_assigned_to,
							u.user_full_name as assigned_to,
							t.created_by,
							u2.user_full_name as created_by_name,
							pr.tts_task_priority_title as priority,
							DATE_FORMAT(t.created_on,'%d-%m-%Y') as created_date,
							s.tts_task_status_title as task_status
						FROM tbl_tts_task t

						INNER JOIN tbl_tts_task_status s 
							ON s.tts_task_status_id = t.tts_task_status_id
						LEFT JOIN tbl_project p 
							ON p.project_id = t.project_id
						LEFT JOIN tbl_agency a 
							ON a.agency_id = t.agency_id
						JOIN tbl_user_project up 
							ON up.project_id = t.project_id
						LEFT JOIN tbl_user u 
							ON u.user_id = t.tts_task_assigned_to
						LEFT JOIN tbl_user u2 
							ON u2.user_id = t.created_by
						LEFT JOIN tbl_tts_task_priority pr 
							ON pr.tts_task_priority_id = t.tts_task_priority_id
						LEFT JOIN tbl_tpi tt ON tt.project_id = t.project_id 
							AND tt.is_delete = 0
						WHERE t.ticket_type IN ('Inspection','inspection')
						AND t.tts_task_status_id = 1  
						AND tt.tpi_id IS NULL
						AND t.tts_task_delete_status = 'no'
						AND p.is_deleted = 0
						AND p.project_status = 1
						AND up.user_id = $user_id
						AND up.allowed_status = 1
						$condi
						ORDER BY t.created_on DESC
					";
				break;

			case 'inspection_upcoming':
					$sql = "SELECT 
							p.project_id as pmis_id,
							p.project_code,
							p.project_title,
							a.agency_name as department,
							t.*,
							
							DATE_FORMAT(t.tts_task_due_date,'%d-%m-%Y') as due_date,
							t.tts_task_assigned_to,
							t.created_by,
							t.tts_task_title,
							u2.user_full_name as created_by_name,
							u.user_full_name as assigned_to,

							pr.tts_task_priority_title as priority,
							DATE_FORMAT(t.created_on,'%d-%m-%Y') as created_date,
							s.tts_task_status_title as task_status

						FROM tbl_tts_task t

						JOIN tbl_project p ON p.project_id = t.project_id
						JOIN tbl_agency a ON a.agency_id = t.agency_id
						LEFT JOIN tbl_tpi tt ON tt.project_id = t.project_id AND tt.is_delete = 0
						JOIN tbl_user_project up ON up.project_id = t.project_id
						JOIN tbl_user u ON u.user_id = t.tts_task_assigned_to
						JOIN tbl_user u2 ON u2.user_id = t.created_by

						LEFT JOIN tbl_tts_task_status s 
							ON s.tts_task_status_id = t.tts_task_status_id

						LEFT JOIN tbl_tts_task_priority pr 
							ON pr.tts_task_priority_id = t.tts_task_priority_id

						WHERE t.ticket_type IN ('Inspection','inspection')
						AND tt.tpi_id IS NULL
						AND p.is_deleted = 0
						AND p.project_status = 1
						AND t.tts_task_status_id = 1
						AND t.tts_task_delete_status = 'no'
						AND t.tts_task_due_date >= CURDATE()   
						AND up.user_id = $user_id
						AND up.allowed_status = 1

						$condi

						ORDER BY t.created_on DESC
					";
				break;
			case 'inspection_delayed':
				$sql = "SELECT 
										p.project_id as pmis_id,
										p.project_code,
										p.project_title,
										a.agency_name as department,
										t.*,
										
										DATE_FORMAT(t.tts_task_due_date,'%d-%m-%Y') as due_date,
										t.tts_task_assigned_to,
										t.created_by,
										t.tts_task_title,
										u2.user_full_name as created_by_name,
										u.user_full_name as assigned_to,

										pr.tts_task_priority_title as priority,
										DATE_FORMAT(t.created_on,'%d-%m-%Y') as created_date,
										s.tts_task_status_title as task_status

									FROM tbl_tts_task t

									JOIN tbl_project p ON p.project_id = t.project_id
									JOIN tbl_agency a ON a.agency_id = t.agency_id
									LEFT JOIN tbl_tpi tt ON tt.project_id = t.project_id AND tt.is_delete = 0
									JOIN tbl_user_project up ON up.project_id = t.project_id
									JOIN tbl_user u ON u.user_id = t.tts_task_assigned_to
									JOIN tbl_user u2 ON u2.user_id = t.created_by

									LEFT JOIN tbl_tts_task_status s 
										ON s.tts_task_status_id = t.tts_task_status_id

									LEFT JOIN tbl_tts_task_priority pr 
										ON pr.tts_task_priority_id = t.tts_task_priority_id

									WHERE t.ticket_type IN ('Inspection','inspection')
									AND tt.tpi_id IS NULL
									AND p.is_deleted = 0
									AND p.project_status = 1
									AND t.tts_task_status_id = 1
									AND t.tts_task_delete_status = 'no'
									AND t.tts_task_due_date < CURDATE()   
									AND up.user_id = $user_id
									AND up.allowed_status = 1

									$condi

									ORDER BY t.created_on DESC
									";
				break;












			case 'inspection_report_submitted':
				$sql = "SELECT 
						p.project_id as pmis_id,
						p.project_code ,
						p.project_title,
						a.agency_name as department,
						t.tpi_premises,
						DATE_FORMAT(t.inspection_date,'%d-%m-%Y') as inspection_date,
						o.description,
						h.description AS latest_remark,
						u.user_full_name AS remark_by,

						CASE 
							WHEN o.tpi_observation_id IS NULL THEN 'No Observation'
							WHEN o.observation_status = 3 THEN 'ATR Rejected'

							WHEN o.observation_status = 2 AND EXISTS (
								SELECT 1 FROM tbl_tpi_observation_history h1
								JOIN tbl_tpi_observation_history h2 
									ON h1.tpi_observation_id = h2.tpi_observation_id
								WHERE h1.observation_status = 3
								AND h2.observation_status = 2
								AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
								AND h1.tpi_observation_id = o.tpi_observation_id
							) THEN 'ATR Resubmitted'
							 WHEN o.observation_status = 2 THEN 'ATR Submitted' 

							WHEN o.observation_status = 5 THEN 'ATR Closed'
							WHEN o.observation_status = 4 THEN 'NCR Complied'

							ELSE 'NCR Raised'   
						END as ncr_atr_status,

						DATE_FORMAT(o.updated_on,'%d-%m-%Y') as last_updated

					FROM tbl_tpi t

					JOIN tbl_project p 
						ON p.project_id = t.project_id

					LEFT JOIN tbl_tpi_observation o 
						ON o.tpi_id = t.tpi_id 
						AND o.is_delete = 0

					JOIN tbl_agency a 
						ON a.agency_id = t.dpt_id

					JOIN tbl_user_project up 
						ON up.project_id = t.project_id

					LEFT JOIN tbl_tpi_observation_history h 
								ON h.tpi_observation_id = o.tpi_observation_id
								AND h.tpi_observation_history_id = (
									SELECT MAX(h2.tpi_observation_history_id)
									FROM tbl_tpi_observation_history h2
									WHERE h2.tpi_observation_id = o.tpi_observation_id
								)

					LEFT JOIN tbl_user u ON u.user_id = h.created_by	

					WHERE t.is_delete = 0
					AND p.is_deleted = 0
					AND p.project_status = 1
					AND up.user_id = $user_id
					AND up.allowed_status = 1

					$condi

					GROUP BY t.tpi_id   
					ORDER BY t.updated_on DESC";
				break;

			case 'inspection_report_within_3_days':
				$sql = "SELECT 
						p.project_id as pmis_id,
						p.project_code ,
						p.project_title,
						a.agency_name as department,
						t.tpi_premises,
						DATE_FORMAT(t.inspection_date,'%d-%m-%Y') as inspection_date,
						
						o.description,
						h.description AS latest_remark,
						u.user_full_name AS remark_by,

						CASE 
							WHEN o.tpi_observation_id IS NULL THEN 'No Observation'
							WHEN o.observation_status = 3 THEN 'ATR Rejected'

							WHEN o.observation_status = 2 AND EXISTS (
								SELECT 1 FROM tbl_tpi_observation_history h1
								JOIN tbl_tpi_observation_history h2 
									ON h1.tpi_observation_id = h2.tpi_observation_id
								WHERE h1.observation_status = 3
								AND h2.observation_status = 2
								AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
								AND h1.tpi_observation_id = o.tpi_observation_id
							) THEN 'ATR Resubmitted'
							 WHEN o.observation_status = 2 THEN 'ATR Submitted' 

							WHEN o.observation_status = 5 THEN 'ATR Closed'
							WHEN o.observation_status = 4 THEN 'NCR Complied'

							ELSE 'NCR Raised'   
						END as ncr_atr_status,

						DATE_FORMAT(o.updated_on,'%d-%m-%Y') as last_updated

					FROM tbl_tpi t

					JOIN tbl_project p 
						ON p.project_id = t.project_id

					LEFT JOIN tbl_tpi_observation o 
						ON o.tpi_id = t.tpi_id 
						AND o.is_delete = 0

					JOIN tbl_agency a 
						ON a.agency_id = t.dpt_id

					JOIN tbl_user_project up 
						ON up.project_id = t.project_id

					LEFT JOIN tbl_tpi_observation_history h 
								ON h.tpi_observation_id = o.tpi_observation_id
								AND h.tpi_observation_history_id = (
									SELECT MAX(h2.tpi_observation_history_id)
									FROM tbl_tpi_observation_history h2
									WHERE h2.tpi_observation_id = o.tpi_observation_id
								)

					LEFT JOIN tbl_user u ON u.user_id = h.created_by	

					WHERE t.is_delete = 0 AND DATEDIFF(t.created_on, t.inspection_date) <= 3
					AND p.is_deleted = 0
					AND p.project_status = 1
					AND up.user_id = $user_id
					AND up.allowed_status = 1

					$condi

					GROUP BY t.tpi_id   
					ORDER BY t.updated_on DESC";
				break;
			case 'inspection_report_days_4_10':
				$sql = "SELECT 
						p.project_id as pmis_id,
						p.project_code ,
						p.project_title,
						a.agency_name as department,
						t.tpi_premises,
						DATE_FORMAT(t.inspection_date,'%d-%m-%Y') as inspection_date,
						
						o.description,
						h.description AS latest_remark,
						u.user_full_name AS remark_by,

						CASE 
							WHEN o.tpi_observation_id IS NULL THEN 'No Observation'
							WHEN o.observation_status = 3 THEN 'ATR Rejected'

							WHEN o.observation_status = 2 AND EXISTS (
								SELECT 1 FROM tbl_tpi_observation_history h1
								JOIN tbl_tpi_observation_history h2 
									ON h1.tpi_observation_id = h2.tpi_observation_id
								WHERE h1.observation_status = 3
								AND h2.observation_status = 2
								AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
								AND h1.tpi_observation_id = o.tpi_observation_id
							) THEN 'ATR Resubmitted'
							 WHEN o.observation_status = 2 THEN 'ATR Submitted' 

							WHEN o.observation_status = 5 THEN 'ATR Closed'
							WHEN o.observation_status = 4 THEN 'NCR Complied'

							ELSE 'NCR Raised'   
						END as ncr_atr_status,

						DATE_FORMAT(o.updated_on,'%d-%m-%Y') as last_updated

					FROM tbl_tpi t

					JOIN tbl_project p 
						ON p.project_id = t.project_id

					LEFT JOIN tbl_tpi_observation o 
						ON o.tpi_id = t.tpi_id 
						AND o.is_delete = 0

					JOIN tbl_agency a 
						ON a.agency_id = t.dpt_id

					JOIN tbl_user_project up 
						ON up.project_id = t.project_id

					LEFT JOIN tbl_tpi_observation_history h 
								ON h.tpi_observation_id = o.tpi_observation_id
								AND h.tpi_observation_history_id = (
									SELECT MAX(h2.tpi_observation_history_id)
									FROM tbl_tpi_observation_history h2
									WHERE h2.tpi_observation_id = o.tpi_observation_id
								)

					LEFT JOIN tbl_user u ON u.user_id = h.created_by	

					WHERE t.is_delete = 0 AND DATEDIFF(t.created_on, t.inspection_date) BETWEEN 4 AND 10 
					AND p.is_deleted = 0
					AND p.project_status = 1
					AND up.user_id = $user_id
					AND up.allowed_status = 1

					$condi

					GROUP BY t.tpi_id   
					ORDER BY t.updated_on DESC";
				break;
			case 'inspection_report_days_11_30':
				$sql = "SELECT 
						p.project_id as pmis_id,
						p.project_code ,
						p.project_title,
						a.agency_name as department,
						t.tpi_premises,
						DATE_FORMAT(t.inspection_date,'%d-%m-%Y') as inspection_date,
						
						o.description,
						h.description AS latest_remark,
						u.user_full_name AS remark_by,

						CASE 
							WHEN o.tpi_observation_id IS NULL THEN 'No Observation'
							WHEN o.observation_status = 3 THEN 'ATR Rejected'

							WHEN o.observation_status = 2 AND EXISTS (
								SELECT 1 FROM tbl_tpi_observation_history h1
								JOIN tbl_tpi_observation_history h2 
									ON h1.tpi_observation_id = h2.tpi_observation_id
								WHERE h1.observation_status = 3
								AND h2.observation_status = 2
								AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
								AND h1.tpi_observation_id = o.tpi_observation_id
							) THEN 'ATR Resubmitted'
							 WHEN o.observation_status = 2 THEN 'ATR Submitted' 

							WHEN o.observation_status = 5 THEN 'ATR Closed'
							WHEN o.observation_status = 4 THEN 'NCR Complied'

							ELSE 'NCR Raised'   
						END as ncr_atr_status,

						DATE_FORMAT(o.updated_on,'%d-%m-%Y') as last_updated

					FROM tbl_tpi t

					JOIN tbl_project p 
						ON p.project_id = t.project_id

					LEFT JOIN tbl_tpi_observation o 
						ON o.tpi_id = t.tpi_id 
						AND o.is_delete = 0

					JOIN tbl_agency a 
						ON a.agency_id = t.dpt_id

					JOIN tbl_user_project up 
						ON up.project_id = t.project_id

					LEFT JOIN tbl_tpi_observation_history h 
								ON h.tpi_observation_id = o.tpi_observation_id
								AND h.tpi_observation_history_id = (
									SELECT MAX(h2.tpi_observation_history_id)
									FROM tbl_tpi_observation_history h2
									WHERE h2.tpi_observation_id = o.tpi_observation_id
								)

					LEFT JOIN tbl_user u ON u.user_id = h.created_by	

					WHERE t.is_delete = 0 AND DATEDIFF(t.created_on, t.inspection_date) BETWEEN 11 AND 30 
					AND p.is_deleted = 0
					AND p.project_status = 1
					AND up.user_id = $user_id
					AND up.allowed_status = 1

					$condi

					GROUP BY t.tpi_id   
					ORDER BY t.updated_on DESC";
				break;
			case 'inspection_report_above_30_days':
				$sql = "SELECT 
						p.project_id as pmis_id,
						p.project_code ,
						p.project_title,
						a.agency_name as department,
						t.tpi_premises,
						DATE_FORMAT(t.inspection_date,'%d-%m-%Y') as inspection_date,
						
						o.description,
						h.description AS latest_remark,
						u.user_full_name AS remark_by,

						CASE 
							WHEN o.tpi_observation_id IS NULL THEN 'No Observation'
							WHEN o.observation_status = 3 THEN 'ATR Rejected'

							WHEN o.observation_status = 2 AND EXISTS (
								SELECT 1 FROM tbl_tpi_observation_history h1
								JOIN tbl_tpi_observation_history h2 
									ON h1.tpi_observation_id = h2.tpi_observation_id
								WHERE h1.observation_status = 3
								AND h2.observation_status = 2
								AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
								AND h1.tpi_observation_id = o.tpi_observation_id
							) THEN 'ATR Resubmitted'
							 WHEN o.observation_status = 2 THEN 'ATR Submitted' 

							WHEN o.observation_status = 5 THEN 'ATR Closed'
							WHEN o.observation_status = 4 THEN 'NCR Complied'

							ELSE 'NCR Raised'   
						END as ncr_atr_status,

						DATE_FORMAT(o.updated_on,'%d-%m-%Y') as last_updated

					FROM tbl_tpi t

					JOIN tbl_project p 
						ON p.project_id = t.project_id

					LEFT JOIN tbl_tpi_observation o 
						ON o.tpi_id = t.tpi_id 
						AND o.is_delete = 0

					JOIN tbl_agency a 
						ON a.agency_id = t.dpt_id

					JOIN tbl_user_project up 
						ON up.project_id = t.project_id

					LEFT JOIN tbl_tpi_observation_history h 
								ON h.tpi_observation_id = o.tpi_observation_id
								AND h.tpi_observation_history_id = (
									SELECT MAX(h2.tpi_observation_history_id)
									FROM tbl_tpi_observation_history h2
									WHERE h2.tpi_observation_id = o.tpi_observation_id
								)

					LEFT JOIN tbl_user u ON u.user_id = h.created_by	

					WHERE t.is_delete = 0 AND DATEDIFF(t.created_on, t.inspection_date) > 30 
					AND p.is_deleted = 0
					AND p.project_status = 1
					AND up.user_id = $user_id
					AND up.allowed_status = 1

					$condi

					GROUP BY t.tpi_id   
					ORDER BY t.updated_on DESC";
				break;


			case 'ncr_raised':
				$sql = " SELECT DISTINCT o.tpi_observation_id,
			 			p.project_id as pmis_id,
						p.project_code ,
						p.project_title,
						a.agency_name as department,
						t.tpi_premises,
						DATE_FORMAT(t.inspection_date,'%d-%m-%Y') as inspection_date,
						o.description, 
						h.description AS latest_remark,
						 u.user_full_name AS remark_by,
						CASE 
							WHEN o.tpi_observation_id IS NULL THEN 'No Observation'
							WHEN o.observation_status = 3 THEN 'ATR Rejected'
							 WHEN o.observation_status = 2 THEN 'ATR Submitted' 
							WHEN o.observation_status = 2 AND EXISTS (
								SELECT 1 FROM tbl_tpi_observation_history h1
								JOIN tbl_tpi_observation_history h2 
									ON h1.tpi_observation_id = h2.tpi_observation_id
								WHERE h1.observation_status = 3
								AND h2.observation_status = 2
								AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
								AND h1.tpi_observation_id = o.tpi_observation_id
							) THEN 'ATR Resubmitted'
							WHEN o.observation_status = 5 THEN 'ATR Closed'
							WHEN o.observation_status = 4 THEN 'NCR Complied'
							ELSE 'NCR Raised'   
						END as ncr_atr_status,
						DATE_FORMAT(o.updated_on,'%d-%m-%Y') as last_updated
						FROM tbl_tpi_observation o
							JOIN tbl_tpi t ON t.tpi_id=o.tpi_id
							JOIN tbl_project p ON p.project_id=t.project_id
							JOIN tbl_agency a ON a.agency_id=t.dpt_id
							JOIN tbl_user_project up ON up.project_id=t.project_id
							LEFT JOIN tbl_tpi_observation_history h 
								ON h.tpi_observation_id = o.tpi_observation_id
								AND h.tpi_observation_history_id = (
									SELECT MAX(h2.tpi_observation_history_id)
									FROM tbl_tpi_observation_history h2
									WHERE h2.tpi_observation_id = o.tpi_observation_id
								)

							LEFT JOIN tbl_user u ON u.user_id = h.created_by
							WHERE t.is_delete = 0
							AND o.observation_status IN(1, 2, 3, 4, 5)
							AND p.is_deleted = 0
							AND p.project_status = 1 
							AND up.user_id=$user_id
							AND up.allowed_status=1
							AND o.is_delete=0
							
							$condi 
							ORDER BY o.updated_on DESC";

				break;
			case 'compliance_in_7_days':
				$sql = " SELECT DISTINCT o.tpi_observation_id,
			 			p.project_id as pmis_id,
						p.project_code ,
						p.project_title,
						a.agency_name as department,
						t.tpi_premises,
						DATE_FORMAT(t.inspection_date,'%d-%m-%Y') as inspection_date,
						o.description, 
						h.description AS latest_remark,
						 u.user_full_name AS remark_by,
						CASE 
							WHEN o.tpi_observation_id IS NULL THEN 'No Observation'
							WHEN o.observation_status = 3 THEN 'ATR Rejected'
							 WHEN o.observation_status = 2 THEN 'ATR Submitted' 
							WHEN o.observation_status = 2 AND EXISTS (
								SELECT 1 FROM tbl_tpi_observation_history h1
								JOIN tbl_tpi_observation_history h2 
									ON h1.tpi_observation_id = h2.tpi_observation_id
								WHERE h1.observation_status = 3
								AND h2.observation_status = 2
								AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
								AND h1.tpi_observation_id = o.tpi_observation_id
							) THEN 'ATR Resubmitted'
							WHEN o.observation_status = 5 THEN 'ATR Closed'
							WHEN o.observation_status = 4 THEN 'NCR Complied'
							ELSE 'NCR Raised'   
						END as ncr_atr_status,
						DATE_FORMAT(o.updated_on,'%d-%m-%Y') as last_updated
						FROM tbl_tpi_observation o
							JOIN tbl_tpi t ON t.tpi_id=o.tpi_id
							JOIN tbl_project p ON p.project_id=t.project_id
							JOIN tbl_agency a ON a.agency_id=t.dpt_id
							JOIN tbl_user_project up ON up.project_id=t.project_id
							LEFT JOIN tbl_tpi_observation_history h 
								ON h.tpi_observation_id = o.tpi_observation_id
								AND h.tpi_observation_history_id = (
									SELECT MAX(h2.tpi_observation_history_id)
									FROM tbl_tpi_observation_history h2
									WHERE h2.tpi_observation_id = o.tpi_observation_id
								)

							LEFT JOIN tbl_user u ON u.user_id = h.created_by
							WHERE t.is_delete = 0 AND o.response_time = 7 
							AND o.observation_status IN(1, 2, 3, 4, 5)
							AND p.is_deleted = 0
							AND p.project_status = 1 
							AND up.user_id=$user_id
							AND up.allowed_status=1
							AND o.is_delete=0
							
							$condi 
							ORDER BY o.updated_on DESC";

				break;
			case 'compliance_in_15_days':
				$sql = " SELECT DISTINCT o.tpi_observation_id,
			 			p.project_id as pmis_id,
						p.project_code ,
						p.project_title,
						a.agency_name as department,
						t.tpi_premises,
						DATE_FORMAT(t.inspection_date,'%d-%m-%Y') as inspection_date,
						o.description, 
						h.description AS latest_remark,
						 u.user_full_name AS remark_by,
						CASE 
							WHEN o.tpi_observation_id IS NULL THEN 'No Observation'
							WHEN o.observation_status = 3 THEN 'ATR Rejected'
							 WHEN o.observation_status = 2 THEN 'ATR Submitted' 
							WHEN o.observation_status = 2 AND EXISTS (
								SELECT 1 FROM tbl_tpi_observation_history h1
								JOIN tbl_tpi_observation_history h2 
									ON h1.tpi_observation_id = h2.tpi_observation_id
								WHERE h1.observation_status = 3
								AND h2.observation_status = 2
								AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
								AND h1.tpi_observation_id = o.tpi_observation_id
							) THEN 'ATR Resubmitted'
							WHEN o.observation_status = 5 THEN 'ATR Closed'
							WHEN o.observation_status = 4 THEN 'NCR Complied'
							ELSE 'NCR Raised'   
						END as ncr_atr_status,
						DATE_FORMAT(o.updated_on,'%d-%m-%Y') as last_updated
						FROM tbl_tpi_observation o
							JOIN tbl_tpi t ON t.tpi_id=o.tpi_id
							JOIN tbl_project p ON p.project_id=t.project_id
							JOIN tbl_agency a ON a.agency_id=t.dpt_id
							JOIN tbl_user_project up ON up.project_id=t.project_id
							LEFT JOIN tbl_tpi_observation_history h 
								ON h.tpi_observation_id = o.tpi_observation_id
								AND h.tpi_observation_history_id = (
									SELECT MAX(h2.tpi_observation_history_id)
									FROM tbl_tpi_observation_history h2
									WHERE h2.tpi_observation_id = o.tpi_observation_id
								)

							LEFT JOIN tbl_user u ON u.user_id = h.created_by
							WHERE t.is_delete = 0 AND o.response_time = 15 
							AND o.observation_status IN(1, 2, 3, 4, 5)
							AND p.is_deleted = 0
							AND p.project_status = 1 
							AND up.user_id=$user_id
							AND up.allowed_status=1
							AND o.is_delete=0
							
							$condi 
							ORDER BY o.updated_on DESC";

				break;
			case 'compliance_in_30_days':
				$sql = " SELECT DISTINCT o.tpi_observation_id,
			 			p.project_id as pmis_id,
						p.project_code ,
						p.project_title,
						a.agency_name as department,
						t.tpi_premises,
						DATE_FORMAT(t.inspection_date,'%d-%m-%Y') as inspection_date,
						o.description, 
						h.description AS latest_remark,
						 u.user_full_name AS remark_by,
						CASE 
							WHEN o.tpi_observation_id IS NULL THEN 'No Observation'
							WHEN o.observation_status = 3 THEN 'ATR Rejected'
							 WHEN o.observation_status = 2 THEN 'ATR Submitted' 
							WHEN o.observation_status = 2 AND EXISTS (
								SELECT 1 FROM tbl_tpi_observation_history h1
								JOIN tbl_tpi_observation_history h2 
									ON h1.tpi_observation_id = h2.tpi_observation_id
								WHERE h1.observation_status = 3
								AND h2.observation_status = 2
								AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
								AND h1.tpi_observation_id = o.tpi_observation_id
							) THEN 'ATR Resubmitted'
							WHEN o.observation_status = 5 THEN 'ATR Closed'
							WHEN o.observation_status = 4 THEN 'NCR Complied'
							ELSE 'NCR Raised'   
						END as ncr_atr_status,
						DATE_FORMAT(o.updated_on,'%d-%m-%Y') as last_updated
						FROM tbl_tpi_observation o
							JOIN tbl_tpi t ON t.tpi_id=o.tpi_id
							JOIN tbl_project p ON p.project_id=t.project_id
							JOIN tbl_agency a ON a.agency_id=t.dpt_id
							JOIN tbl_user_project up ON up.project_id=t.project_id
							LEFT JOIN tbl_tpi_observation_history h 
								ON h.tpi_observation_id = o.tpi_observation_id
								AND h.tpi_observation_history_id = (
									SELECT MAX(h2.tpi_observation_history_id)
									FROM tbl_tpi_observation_history h2
									WHERE h2.tpi_observation_id = o.tpi_observation_id
								)

							LEFT JOIN tbl_user u ON u.user_id = h.created_by
							WHERE t.is_delete = 0 AND o.response_time = 30 
							AND o.observation_status IN(1, 2, 3, 4, 5)
							AND p.is_deleted = 0
							AND p.project_status = 1 
							AND up.user_id=$user_id
							AND up.allowed_status=1
							AND o.is_delete=0
							
							$condi 
							ORDER BY o.updated_on DESC";

				break;
			case 'in_progress': 
				$sql = "SELECT p.project_id as pmis_id,
						p.project_code ,
						p.project_title,
						a.agency_name as department,
						t.tpi_premises,
						h.description AS latest_remark,
						    u.user_full_name AS remark_by,

						DATE_FORMAT(t.inspection_date,'%d-%m-%Y') as inspection_date,
						o.description, CASE 
							WHEN o.tpi_observation_id IS NULL THEN 'No Observation'

							WHEN o.observation_status = 3 THEN 'ATR Rejected'

							WHEN o.observation_status = 2 AND EXISTS (
								SELECT 1 FROM tbl_tpi_observation_history h1
								JOIN tbl_tpi_observation_history h2 
									ON h1.tpi_observation_id = h2.tpi_observation_id
								WHERE h1.observation_status = 3
								AND h2.observation_status = 2
								AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
								AND h1.tpi_observation_id = o.tpi_observation_id
							) THEN 'ATR Resubmitted'
							 WHEN o.observation_status = 2 THEN 'ATR Submitted' 

							WHEN o.observation_status = 5 THEN 'ATR Closed'
							WHEN o.observation_status = 4 THEN 'NCR Complied'

							ELSE 'NCR Raised'   
						END as ncr_atr_status,
						DATE_FORMAT(o.updated_on,'%d-%m-%Y') as last_updated
						FROM tbl_tpi_observation o
							JOIN tbl_tpi t ON t.tpi_id=o.tpi_id
							JOIN tbl_project p ON p.project_id=t.project_id
							JOIN tbl_agency a ON a.agency_id=t.dpt_id
							JOIN tbl_user_project up ON up.project_id=t.project_id
							LEFT JOIN tbl_tpi_observation_history h 
								ON h.tpi_observation_id = o.tpi_observation_id
								AND h.tpi_observation_history_id = (
									SELECT MAX(h2.tpi_observation_history_id)
									FROM tbl_tpi_observation_history h2
									WHERE h2.tpi_observation_id = o.tpi_observation_id
								)

							LEFT JOIN tbl_user u ON u.user_id = h.created_by
							WHERE t.is_delete = 0 AND t.inspection_status!= 3
							AND t.status = 1
							AND p.is_deleted = 0
							AND p.project_status = 1 
							AND up.user_id=$user_id
							AND up.allowed_status=1
							AND o.is_delete=0
							AND o.observation_status IN (1, 2, 3)
							AND t.inspection_status<>3
							
							$condi 
							ORDER BY o.updated_on DESC";

				break;
				

			case 'atr_pending':
				$sql = "SELECT DISTINCT 
					o.tpi_observation_id,
					t.tpi_id,
					p.project_id as pmis_id,
					p.project_code,
					p.project_title,
					a.agency_name as department,
					t.tpi_premises,
					DATE_FORMAT(t.inspection_date,'%d-%m-%Y') as inspection_date,
					o.description,

					CASE 
							WHEN o.tpi_observation_id IS NULL THEN 'No Observation'

							WHEN o.observation_status = 3 THEN 'ATR Rejected'

							WHEN o.observation_status = 2 AND EXISTS (
								SELECT 1 FROM tbl_tpi_observation_history h1
								JOIN tbl_tpi_observation_history h2 
									ON h1.tpi_observation_id = h2.tpi_observation_id
								WHERE h1.observation_status = 3
								AND h2.observation_status = 2
								AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
								AND h1.tpi_observation_id = o.tpi_observation_id
							) THEN 'ATR Resubmitted'

							 WHEN o.observation_status = 2 THEN 'ATR Submitted' 

							WHEN o.observation_status = 5 THEN 'ATR Closed'
							WHEN o.observation_status = 4 THEN 'NCR Complied'

							ELSE 'NCR Raised'   
						END as ncr_atr_status,

                	DATE_FORMAT(o.updated_on,'%d-%m-%Y') as last_updated

					FROM tbl_tpi_observation o

					JOIN tbl_tpi t 
						ON t.tpi_id = o.tpi_id

					JOIN tbl_project p 
						ON p.project_id = t.project_id

					JOIN tbl_user_project up 
						ON up.project_id = t.project_id

					LEFT JOIN tbl_agency a 
						ON a.agency_id = t.dpt_id

					WHERE o.observation_status = 1
					AND o.observation_status NOT IN (2,3,4,5)

					AND o.is_delete = 0
					AND t.is_delete = 0
					AND p.project_status = 1

					AND up.user_id = $user_id
					AND up.allowed_status = 1

					$condi

					ORDER BY o.updated_on DESC";

				break;
			case 'delay_7_days':
				$sql = "SELECT DISTINCT
					o.tpi_observation_id,
					p.project_id as pmis_id,
					p.project_code,
					p.project_title,
					a.agency_name as department,
					t.tpi_premises,
					DATE_FORMAT(t.inspection_date,'%d-%m-%Y') as inspection_date,
					o.description,
					CASE 
					WHEN o.observation_status = 3 THEN 'ATR Rejected'
					WHEN o.observation_status = 2 AND EXISTS (
						SELECT 1 FROM tbl_tpi_observation_history h1
						JOIN tbl_tpi_observation_history h2 
							ON h1.tpi_observation_id = h2.tpi_observation_id
						WHERE h1.observation_status = 3
						AND h2.observation_status = 2
						AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
						AND h1.tpi_observation_id = o.tpi_observation_id
					) THEN 'ATR Resubmitted'
					WHEN o.observation_status = 2 THEN 'ATR Submitted' 
					WHEN o.observation_status = 5 THEN 'ATR Closed'
					WHEN o.observation_status = 4 THEN 'NCR Complied'

					ELSE 'NCR Raised'   
					END as ncr_atr_status,

					DATE_FORMAT(o.updated_on,'%d-%m-%Y') as last_updated

					FROM tbl_tpi_observation o

					JOIN tbl_tpi t ON t.tpi_id = o.tpi_id
					JOIN tbl_project p ON p.project_id = t.project_id
					JOIN tbl_user_project up ON up.project_id = t.project_id
					LEFT JOIN tbl_agency a ON a.agency_id = t.dpt_id

					WHERE o.is_delete = 0
					AND o.observation_status=1
					AND t.inspection_status!=3
					AND t.is_delete = 0
					AND p.project_status = 1
					AND up.user_id = $user_id
					AND up.allowed_status = 1
					AND  o.response_time = 7 AND DATEDIFF(CURDATE(), o.created_on ) > 7 
					$condi

					ORDER BY o.updated_on DESC";
					


				break;
			case 'delay_15_days':
				$sql = "SELECT DISTINCT
					o.tpi_observation_id,
					p.project_id as pmis_id,
					p.project_code,
					p.project_title,
					a.agency_name as department,
					t.tpi_premises,
					DATE_FORMAT(t.inspection_date,'%d-%m-%Y') as inspection_date,
					o.description,

					CASE 
						WHEN o.tpi_observation_id IS NULL THEN 'No Observation'


						WHEN o.observation_status = 3 THEN 'ATR Rejected'

						WHEN o.observation_status = 2 AND EXISTS (
							SELECT 1 FROM tbl_tpi_observation_history h1
							JOIN tbl_tpi_observation_history h2 
								ON h1.tpi_observation_id = h2.tpi_observation_id
							WHERE h1.observation_status = 3
							AND h2.observation_status = 2
							AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
							AND h1.tpi_observation_id = o.tpi_observation_id
						) THEN 'ATR Resubmitted'
							WHEN o.observation_status = 2 THEN 'ATR Submitted' 

						WHEN o.observation_status = 5 THEN 'ATR Closed'
						WHEN o.observation_status = 4 THEN 'NCR Complied'

						ELSE 'NCR Raised'   
					END as ncr_atr_status,
					DATE_FORMAT(o.updated_on,'%d-%m-%Y') as last_updated

					FROM tbl_tpi_observation o

					JOIN tbl_tpi t ON t.tpi_id = o.tpi_id
					JOIN tbl_project p ON p.project_id = t.project_id
					JOIN tbl_user_project up ON up.project_id = t.project_id
					LEFT JOIN tbl_agency a ON a.agency_id = t.dpt_id

					WHERE o.is_delete = 0

					AND t.inspection_status!=3
					AND t.is_delete = 0
					AND p.project_status = 1

					AND up.user_id = $user_id
					AND up.allowed_status = 1

					AND o.observation_status = 1
					AND o.response_time = 15 AND DATEDIFF(CURDATE(), o.created_on ) > 15 


					$condi

					ORDER BY o.updated_on DESC";

				break;
			case 'delay_30_days':

				$sql = "SELECT DISTINCT
					o.tpi_observation_id,
					p.project_id as pmis_id,
					p.project_code,
					p.project_title,
					a.agency_name as department,
					t.tpi_premises,
					DATE_FORMAT(t.inspection_date,'%d-%m-%Y') as inspection_date,
					o.description,
					CASE WHEN o.tpi_observation_id IS NULL THEN 'No Observation'
					WHEN o.observation_status = 3 THEN 'ATR Rejected'
					WHEN o.observation_status = 2 AND EXISTS (
						SELECT 1 FROM tbl_tpi_observation_history h1
						JOIN tbl_tpi_observation_history h2 
							ON h1.tpi_observation_id = h2.tpi_observation_id
						WHERE h1.observation_status = 3
						AND h2.observation_status = 2
						AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
						AND h1.tpi_observation_id = o.tpi_observation_id
					) THEN 'ATR Resubmitted'
						WHEN o.observation_status = 2 THEN 'ATR Submitted' 
					WHEN o.observation_status = 5 THEN 'ATR Closed'
					WHEN o.observation_status = 4 THEN 'NCR Complied'
					ELSE 'NCR Raised'   
					END as ncr_atr_status,
					DATE_FORMAT(o.updated_on,'%d-%m-%Y') as last_updated
					FROM tbl_tpi_observation o
					JOIN tbl_tpi t ON t.tpi_id = o.tpi_id
					JOIN tbl_project p ON p.project_id = t.project_id
					JOIN tbl_user_project up ON up.project_id = t.project_id
					LEFT JOIN tbl_agency a ON a.agency_id = t.dpt_id
					WHERE o.is_delete = 0
					AND t.inspection_status!=3
					AND t.is_delete = 0
					AND p.project_status = 1
					AND up.user_id = $user_id
					AND up.allowed_status = 1
					AND o.observation_status = 1
					AND o.response_time = 30 AND DATEDIFF(CURDATE(), o.created_on ) > 30

					$condi

					ORDER BY o.updated_on DESC";

				break;


			case 'atr_submitted':
				$sql = "SELECT p.project_id as pmis_id,
						p.project_code ,
						p.project_title,
						a.agency_name as department,
						t.tpi_premises,
						h.description AS latest_remark,
						    u.user_full_name AS remark_by,

						DATE_FORMAT(t.inspection_date,'%d-%m-%Y') as inspection_date,
						o.description, CASE 
							WHEN o.tpi_observation_id IS NULL THEN 'No Observation'

							
							WHEN o.observation_status = 3 THEN 'ATR Rejected'

							WHEN o.observation_status = 2 AND EXISTS (
								SELECT 1 FROM tbl_tpi_observation_history h1
								JOIN tbl_tpi_observation_history h2 
									ON h1.tpi_observation_id = h2.tpi_observation_id
								WHERE h1.observation_status = 3
								AND h2.observation_status = 2
								AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
								AND h1.tpi_observation_id = o.tpi_observation_id
							) THEN 'ATR Resubmitted'

							 WHEN o.observation_status = 2 THEN 'ATR Submitted' 
                           
							WHEN o.observation_status = 5 THEN 'ATR Closed'
							WHEN o.observation_status = 4 THEN 'NCR Complied'

							ELSE 'NCR Raised'   
						END as ncr_atr_status,
						DATE_FORMAT(h.created_on,'%d-%m-%Y') as last_updated
						FROM tbl_tpi_observation o
							JOIN tbl_tpi t ON t.tpi_id=o.tpi_id
							JOIN tbl_project p ON p.project_id=t.project_id
							JOIN tbl_agency a ON a.agency_id=t.dpt_id
							JOIN tbl_user_project up ON up.project_id=t.project_id
							LEFT JOIN tbl_tpi_observation_history h 
								ON h.tpi_observation_id = o.tpi_observation_id
								AND h.tpi_observation_history_id = (
									SELECT MAX(h2.tpi_observation_history_id)
									FROM tbl_tpi_observation_history h2
									WHERE h2.tpi_observation_id = o.tpi_observation_id
								)

							LEFT JOIN tbl_user u ON u.user_id = h.created_by
							WHERE t.is_delete = 0 AND o.observation_status IN(2, 3) AND t.inspection_status!= 3
							AND p.is_deleted = 0
							AND p.project_status = 1 
							AND up.user_id=$user_id
							AND up.allowed_status=1
							AND o.is_delete=0							
							
							$condi 
							ORDER BY o.updated_on DESC ";
				break;
			case 'atr_submitted_not_verified':
				$sql = "SELECT p.project_id as pmis_id,
						p.project_code ,
						p.project_title,
						a.agency_name as department,
						t.tpi_premises,
						h.description AS latest_remark,
						    u.user_full_name AS remark_by,

						DATE_FORMAT(t.inspection_date,'%d-%m-%Y') as inspection_date,
						o.description, CASE 
							WHEN o.tpi_observation_id IS NULL THEN 'No Observation'
							
							WHEN o.observation_status = 3 THEN 'ATR Rejected'

							WHEN o.observation_status = 2 AND EXISTS (
								SELECT 1 FROM tbl_tpi_observation_history h1
								JOIN tbl_tpi_observation_history h2 
									ON h1.tpi_observation_id = h2.tpi_observation_id
								WHERE h1.observation_status = 3
								AND h2.observation_status = 2
								AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
								AND h1.tpi_observation_id = o.tpi_observation_id
							) THEN 'ATR Resubmitted'

							 WHEN o.observation_status = 2 THEN 'ATR Submitted' 
                           
							WHEN o.observation_status = 5 THEN 'ATR Closed'
							WHEN o.observation_status = 4 THEN 'NCR Complied'

							ELSE 'NCR Raised'   
						END as ncr_atr_status,
						DATE_FORMAT(h.created_on,'%d-%m-%Y') as last_updated
						FROM tbl_tpi_observation o
							JOIN tbl_tpi t ON t.tpi_id=o.tpi_id
							JOIN tbl_project p ON p.project_id=t.project_id
							JOIN tbl_agency a ON a.agency_id=t.dpt_id
							JOIN tbl_user_project up ON up.project_id=t.project_id
							LEFT JOIN tbl_tpi_observation_history h 
								ON h.tpi_observation_id = o.tpi_observation_id
								AND h.tpi_observation_history_id = (
									SELECT MAX(h2.tpi_observation_history_id)
									FROM tbl_tpi_observation_history h2
									WHERE h2.tpi_observation_id = o.tpi_observation_id
								)

							LEFT JOIN tbl_user u ON u.user_id = h.created_by
							WHERE t.is_delete = 0 AND o.observation_status IN(2, 3) AND t.inspection_status!= 3
							AND  o.tpi_observation_id NOT IN( SELECT tbl_tpi_observation_history.tpi_observation_id FROM tbl_tpi_observation_history WHERE tbl_tpi_observation_history.observation_status = 3 )
							AND p.is_deleted = 0
							AND p.project_status = 1 
							AND up.user_id=$user_id
							AND up.allowed_status=1
							AND o.is_delete=0							
							$condi 
							ORDER BY o.updated_on DESC ";
				break;

			case 'atr_submitted_atr_rejected':
				$sql = "SELECT p.project_id as pmis_id,
						p.project_code ,
						p.project_title,
						a.agency_name as department,
						t.tpi_premises,
						h.description AS latest_remark,
						    u.user_full_name AS remark_by,

						DATE_FORMAT(t.inspection_date,'%d-%m-%Y') as inspection_date,
						o.description, CASE 
							WHEN o.tpi_observation_id IS NULL THEN 'No Observation'

							
							WHEN o.observation_status = 3 THEN 'ATR Rejected'

							WHEN o.observation_status = 2 AND EXISTS (
								SELECT 1 FROM tbl_tpi_observation_history h1
								JOIN tbl_tpi_observation_history h2 
									ON h1.tpi_observation_id = h2.tpi_observation_id
								WHERE h1.observation_status = 3
								AND h2.observation_status = 2
								AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
								AND h1.tpi_observation_id = o.tpi_observation_id
							) THEN 'ATR Resubmitted'

							 WHEN o.observation_status = 2 THEN 'ATR Submitted' 
                           
							WHEN o.observation_status = 5 THEN 'ATR Closed'
							WHEN o.observation_status = 4 THEN 'NCR Complied'

							ELSE 'NCR Raised'   
						END as ncr_atr_status,
						DATE_FORMAT(h.created_on,'%d-%m-%Y') as last_updated
						FROM tbl_tpi_observation o
							JOIN tbl_tpi t ON t.tpi_id=o.tpi_id
							JOIN tbl_project p ON p.project_id=t.project_id
							JOIN tbl_agency a ON a.agency_id=t.dpt_id
							JOIN tbl_user_project up ON up.project_id=t.project_id
							LEFT JOIN tbl_tpi_observation_history h 
								ON h.tpi_observation_id = o.tpi_observation_id
								AND h.tpi_observation_history_id = (
									SELECT MAX(h2.tpi_observation_history_id)
									FROM tbl_tpi_observation_history h2
									WHERE h2.tpi_observation_id = o.tpi_observation_id
								)

							LEFT JOIN tbl_user u ON u.user_id = h.created_by
							WHERE t.is_delete = 0 AND o.observation_status IN(2, 3) AND t.inspection_status!= 3
							AND  o.observation_status = 3

							AND p.is_deleted = 0
							AND p.project_status = 1 
							AND up.user_id=$user_id
							AND up.allowed_status=1
							AND o.is_delete=0							
							$condi 
							ORDER BY o.updated_on DESC ";
				break;
			case 'atr_submitted_Reverification':
				$sql = "SELECT p.project_id as pmis_id,
						p.project_code ,
						p.project_title,
						a.agency_name as department,
						t.tpi_premises,
						h.description AS latest_remark,
						    u.user_full_name AS remark_by,
						DATE_FORMAT(t.inspection_date,'%d-%m-%Y') as inspection_date,
						o.description, CASE 
						WHEN o.tpi_observation_id IS NULL THEN 'No Observation'
						WHEN o.observation_status = 3 THEN 'ATR Rejected'
						WHEN o.observation_status = 2 AND EXISTS (
							SELECT 1 FROM tbl_tpi_observation_history h1
							JOIN tbl_tpi_observation_history h2 
								ON h1.tpi_observation_id = h2.tpi_observation_id
							WHERE h1.observation_status = 3
							AND h2.observation_status = 2
							AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
							AND h1.tpi_observation_id = o.tpi_observation_id
						) THEN 'ATR Resubmitted'
						WHEN o.observation_status = 2 THEN 'ATR Submitted' 
						WHEN o.observation_status = 5 THEN 'ATR Closed'
						WHEN o.observation_status = 4 THEN 'NCR Complied'
						ELSE 'NCR Raised'   
						END as ncr_atr_status,
						DATE_FORMAT(h.created_on,'%d-%m-%Y') as last_updated
						FROM tbl_tpi_observation o
						JOIN tbl_tpi t ON t.tpi_id=o.tpi_id
						JOIN tbl_project p ON p.project_id=t.project_id
						JOIN tbl_agency a ON a.agency_id=t.dpt_id
						JOIN tbl_user_project up ON up.project_id=t.project_id
						LEFT JOIN tbl_tpi_observation_history h 
							ON h.tpi_observation_id = o.tpi_observation_id
							AND h.tpi_observation_history_id = (
								SELECT MAX(h2.tpi_observation_history_id)
								FROM tbl_tpi_observation_history h2
								WHERE h2.tpi_observation_id = o.tpi_observation_id
							)
						LEFT JOIN tbl_user u ON u.user_id = h.created_by
						WHERE t.is_delete = 0 AND o.observation_status IN(2) AND t.inspection_status!= 3
						AND  o.tpi_observation_id IN( SELECT tbl_tpi_observation_history.tpi_observation_id FROM tbl_tpi_observation_history WHERE tbl_tpi_observation_history.observation_status = 3 )
						AND p.is_deleted = 0
						AND p.project_status = 1 
						AND up.user_id=$user_id
						AND up.allowed_status=1
						AND o.is_delete=0							
						$condi 
						GROUP BY o.tpi_observation_id
						ORDER BY o.updated_on DESC ";
				break;


			case 'ncr_Resolved':
				$sql = "SELECT p.project_id as pmis_id,
						p.project_code ,
						p.project_title,
						a.agency_name as department,
						t.tpi_premises,
						h.description AS latest_remark,
						    u.user_full_name AS remark_by,
						DATE_FORMAT(t.inspection_date,'%d-%m-%Y') as inspection_date,
						o.description, CASE 
							WHEN o.tpi_observation_id IS NULL THEN 'No Observation'
							WHEN o.observation_status = 3 THEN 'ATR Rejected'
							WHEN o.observation_status = 2 AND EXISTS (
								SELECT 1 FROM tbl_tpi_observation_history h1
								JOIN tbl_tpi_observation_history h2 
									ON h1.tpi_observation_id = h2.tpi_observation_id
								WHERE h1.observation_status = 3
								AND h2.observation_status = 2
								AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
								AND h1.tpi_observation_id = o.tpi_observation_id
							) THEN 'ATR Resubmitted'
							 WHEN o.observation_status = 2 THEN 'ATR Submitted' 
							WHEN o.observation_status = 5 THEN 'ATR Closed'
							WHEN o.observation_status = 4 THEN 'NCR Complied'
							ELSE 'NCR Raised'   
						END as ncr_atr_status,
						DATE_FORMAT(h.created_on,'%d-%m-%Y') as last_updated
						FROM tbl_tpi_observation o
							JOIN tbl_tpi t ON t.tpi_id=o.tpi_id
							JOIN tbl_project p ON p.project_id=t.project_id
							JOIN tbl_agency a ON a.agency_id=t.dpt_id
							JOIN tbl_user_project up ON up.project_id=t.project_id
							LEFT JOIN tbl_tpi_observation_history h 
								ON h.tpi_observation_id = o.tpi_observation_id
								AND h.tpi_observation_history_id = (
									SELECT MAX(h2.tpi_observation_history_id)
									FROM tbl_tpi_observation_history h2
									WHERE h2.tpi_observation_id = o.tpi_observation_id
								)
							LEFT JOIN tbl_user u ON u.user_id = h.created_by
							WHERE t.is_delete = 0
							AND o.observation_status IN(4, 5)
							-- AND t.inspection_status= 3
							AND p.is_deleted = 0
							AND p.project_status = 1 
							AND up.user_id=$user_id
							AND up.allowed_status=1
							AND o.is_delete=0
							$condi 
							ORDER BY o.updated_on DESC ";

				break;

			case 'ncr_resolved_atr_closed':
				$sql = "SELECT p.project_id as pmis_id,
						p.project_code ,
						p.project_title,
						a.agency_name as department,
						t.tpi_premises,
						h.description AS latest_remark,
						    u.user_full_name AS remark_by,
						DATE_FORMAT(t.inspection_date,'%d-%m-%Y') as inspection_date,
						o.description, CASE 
							WHEN o.tpi_observation_id IS NULL THEN 'No Observation'
							WHEN o.observation_status = 3 THEN 'ATR Rejected'
							WHEN o.observation_status = 2 AND EXISTS (
								SELECT 1 FROM tbl_tpi_observation_history h1
								JOIN tbl_tpi_observation_history h2 
									ON h1.tpi_observation_id = h2.tpi_observation_id
								WHERE h1.observation_status = 3
								AND h2.observation_status = 2
								AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
								AND h1.tpi_observation_id = o.tpi_observation_id
							) THEN 'ATR Resubmitted'
							 WHEN o.observation_status = 2 THEN 'ATR Submitted' 
							WHEN o.observation_status = 5 THEN 'ATR Closed'
							WHEN o.observation_status = 4 THEN 'NCR Complied'
							ELSE 'NCR Raised'   
						END as ncr_atr_status,
						DATE_FORMAT(h.created_on,'%d-%m-%Y') as last_updated
						FROM tbl_tpi_observation o
							JOIN tbl_tpi t ON t.tpi_id=o.tpi_id
							JOIN tbl_project p ON p.project_id=t.project_id
							JOIN tbl_agency a ON a.agency_id=t.dpt_id
							JOIN tbl_user_project up ON up.project_id=t.project_id
							LEFT JOIN tbl_tpi_observation_history h 
								ON h.tpi_observation_id = o.tpi_observation_id
								AND h.tpi_observation_history_id = (
									SELECT MAX(h2.tpi_observation_history_id)
									FROM tbl_tpi_observation_history h2
									WHERE h2.tpi_observation_id = o.tpi_observation_id
								)
							LEFT JOIN tbl_user u ON u.user_id = h.created_by
							WHERE t.is_delete = 0
							AND o.observation_status = 5
							-- AND t.inspection_status= 3
							AND p.is_deleted = 0
							AND p.project_status = 1 
							AND up.user_id=$user_id
							AND up.allowed_status=1
							AND o.is_delete=0
							$condi 
							ORDER BY o.updated_on DESC ";

				break;

			case 'ncr_resolved_atr_complied':
				$sql = "SELECT p.project_id as pmis_id,
						p.project_code ,
						p.project_title,
						a.agency_name as department,
						t.tpi_premises,
						h.description AS latest_remark,
						    u.user_full_name AS remark_by,
						DATE_FORMAT(t.inspection_date,'%d-%m-%Y') as inspection_date,
						o.description, CASE 
							WHEN o.tpi_observation_id IS NULL THEN 'No Observation'
							WHEN o.observation_status = 3 THEN 'ATR Rejected'
							WHEN o.observation_status = 2 AND EXISTS (
								SELECT 1 FROM tbl_tpi_observation_history h1
								JOIN tbl_tpi_observation_history h2 
									ON h1.tpi_observation_id = h2.tpi_observation_id
								WHERE h1.observation_status = 3
								AND h2.observation_status = 2
								AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
								AND h1.tpi_observation_id = o.tpi_observation_id
							) THEN 'ATR Resubmitted'
							 WHEN o.observation_status = 2 THEN 'ATR Submitted' 
							WHEN o.observation_status = 5 THEN 'ATR Closed'
							WHEN o.observation_status = 4 THEN 'NCR Complied'
							ELSE 'NCR Raised'   
						END as ncr_atr_status,
						DATE_FORMAT(h.created_on,'%d-%m-%Y') as last_updated
						FROM tbl_tpi_observation o
							JOIN tbl_tpi t ON t.tpi_id=o.tpi_id
							JOIN tbl_project p ON p.project_id=t.project_id
							JOIN tbl_agency a ON a.agency_id=t.dpt_id
							JOIN tbl_user_project up ON up.project_id=t.project_id
							LEFT JOIN tbl_tpi_observation_history h 
								ON h.tpi_observation_id = o.tpi_observation_id
								AND h.tpi_observation_history_id = (
									SELECT MAX(h2.tpi_observation_history_id)
									FROM tbl_tpi_observation_history h2
									WHERE h2.tpi_observation_id = o.tpi_observation_id
								)
							LEFT JOIN tbl_user u ON u.user_id = h.created_by
							WHERE t.is_delete = 0
							AND o.observation_status = 4
							-- AND t.inspection_status= 3
							AND p.is_deleted = 0
							AND p.project_status = 1 
							AND up.user_id=$user_id
							AND up.allowed_status=1
							AND o.is_delete=0
							$condi 
							ORDER BY o.updated_on DESC ";

				break;

			case 'inspection_closed':
				$sql = "SELECT 
									t.tpi_id,
									p.project_id as pmis_id,
									p.project_code,
									p.project_title,
									a.agency_name as department,
									t.tpi_premises,
									DATE_FORMAT(t.inspection_date,'%d-%m-%Y') as inspection_date,

									o.description,

									CASE 
										WHEN o.observation_status = 3 THEN 'ATR Rejected'

										WHEN o.observation_status = 2 AND EXISTS (
											SELECT 1 
											FROM tbl_tpi_observation_history h1
											JOIN tbl_tpi_observation_history h2 
												ON h1.tpi_observation_id = h2.tpi_observation_id
											WHERE h1.observation_status = 3
											AND h2.observation_status = 2
											AND h2.tpi_observation_history_id > h1.tpi_observation_history_id
											AND h1.tpi_observation_id = o.tpi_observation_id
										) THEN 'ATR Resubmitted'

										WHEN o.observation_status = 2 THEN 'ATR Submitted'
										WHEN o.observation_status = 5 THEN 'ATR Closed'
										WHEN o.observation_status = 4 THEN 'NCR Complied'
										ELSE 'NCR Raised'   
									END as ncr_atr_status,

									CASE 
										WHEN t.inspection_status=1 THEN 'In Progress'
										WHEN t.inspection_status=2 THEN 'Completed'
										WHEN t.inspection_status=3 THEN 'Verified'
										WHEN t.inspection_status=4 THEN 'Delay' 
									END AS inspection_wise_status,

									DATE_FORMAT(o.updated_on,'%d-%m-%Y') as last_updated

								FROM tbl_tpi t

								JOIN tbl_project p ON p.project_id = t.project_id
								JOIN tbl_agency a ON a.agency_id = t.dpt_id
								JOIN tbl_user_project up ON up.project_id = t.project_id
							
								LEFT JOIN tbl_tpi_observation o 
									ON o.tpi_id = t.tpi_id
									AND o.is_delete = 0
									AND o.tpi_observation_id = (
										SELECT MAX(o2.tpi_observation_id)
										FROM tbl_tpi_observation o2
										WHERE o2.tpi_id = t.tpi_id
										AND o2.is_delete = 0
									)

								WHERE t.is_delete = 0
								AND p.is_deleted = 0
								AND p.project_status = 1
								AND up.user_id = $user_id
								AND up.allowed_status = 1
								AND t.inspection_status = 3
								$condi
								ORDER BY o.updated_on DESC
							";
							break;
			default:
				$sql = "";
		}
		$data['list'] = !empty($sql) ? $this->CustomMdl->rawQueryObject($sql) : [];
		$data['type'] = $type;
		return  $this->load->view('DashboardTPIView/TPIModalPopup', $data);
	}


	public function createTPIcodeUnique(){
		$tpiData = $this->CommonMdl->getResult('tbl_tpi',  '*', array('tpi_code' => NULL));
		if(!empty($tpiData)){
			foreach($tpiData as $key=>$tpi){
				$tpiCode = NULL;
				$getproject_code = $this->CommonMdl->getRow('tbl_project','project_code',array('project_id'=>$tpi->project_id));
				$getcountNCR = $this->CommonMdl->getResult('tbl_tpi_observation','*',array('tpi_id'=>$tpi->tpi_id,'is_delete'=>0));
				if(!empty($getproject_code) && empty($getcountNCR)){
					$tpiCode = $getproject_code->project_code.'/IR/'.$tpi->tpi_id;
					$res = $this->CommonMdl->updateData(array('tpi_code' => $tpiCode), array('tpi_id' => $tpi->tpi_id), 'tbl_tpi');
				}
				if(!empty($getproject_code) && !empty($getcountNCR)){
					$tpiCode = $getproject_code->project_code.'/IR/'.$tpi->tpi_id;
					$res = $this->CommonMdl->updateData(array('tpi_code' => $tpiCode), array('tpi_id' => $tpi->tpi_id), 'tbl_tpi');
					if($res){
						foreach($getcountNCR as $nkey=>$ncr){
							$count = '';
							if($nkey < 10){
								$count = '0'.($nkey + 1);
							}else{
								$count = ($nkey + 1);
							}
							echo $tpiCode."<br>";

							$res2 = $this->CommonMdl->updateData(array('ncr_code' => $tpiCode.'/'.$count), array('tpi_observation_id' => $ncr->tpi_observation_id), 'tbl_tpi_observation');
							if($res2){
								echo $tpiCode.'/'.$count.' <br>';
							}else{
								echo $tpiCode.'/'.$count.' <br>';
							}
						}
					}else{
						echo $tpi->tpi_id.' not Updated.<br>';
					}
				}
			}
		}else{
			echo "no record to update !!";
		}
	}


	public function projectTPIAjax(){
		$project_id = $this->input->post('project_id');
		$selectoptionHtml = '<option value="0">Select Inspection</option>';
		if($project_id > 0 && $project_id!=''){
			$tbl_tpi_records = $this->CommonMdl->getResult('tbl_tpi','*',array('project_id'=>$project_id,'is_delete'=>0));
			if(!empty($tbl_tpi_records)){
				foreach($tbl_tpi_records as $key=>$tpi){
					$selectoptionHtml .= '<option value="'.$tpi->tpi_id.'" data-inspection_date="'.date('d-m-Y',strtotime($tpi->inspection_date)).'" data-inspection_report_date="'.date('d-m-Y',strtotime($tpi->created_on)).'">'.$tpi->tpi_code.'</option>';
				}
			}
		}else{
			$selectoptionHtml = '<option value="0">No Inspection available</option>';
		}
		echo $selectoptionHtml;
		exit;
	}


}
