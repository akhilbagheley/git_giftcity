<?php

use Mpdf\Tag\Em;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

defined('BASEPATH') or exit('Not direct script access allowed');

class  Master extends MY_Controller
{

	public function __construct()
	{
		parent::__Construct();

		if (!$this->session->userdata('cv_user_id')) {

			redirect('login');
		}
		isUserLoggedIn();
		$this->load->model('CustomMdl');
	}

	public function Agencies($agency_id = 0)
	{

		$data['agency_roles'] =  $this->CommonMdl->getResult('tbl_agency_role');
		$data['agencies'] =  $this->CommonMdl->getResult('tbl_agency', $clms = '*', $whr = '', array('col_name' => 'agency_name', 'order' => 'acs'));


		foreach ($data['agencies'] as $key => $agency) {
			$agency_role = $this->CommonMdl->getRow('tbl_agency_role', 'agency_role_name', array('agency_role_id' => $agency->agency_role_id));
			$data['agencies'][$key]->agency_role_id = @$agency_role->agency_role_name;
		}

		if ($agency_id != 0) {
			$data['edit_agency'] = $this->CommonMdl->getRow('tbl_agency', '*', array('agency_id' => $agency_id));
			$data['agenciesMapped'] = getStackHolderIdsByAgencyId($agency_id);
			if (empty($data['edit_agency'])) {
				redirect('master/agencies');
			}
		}

		$this->load->view('masters/AgencyAddEditView', $data);
	}

	public function insertAndUpdateAgencyData($agency_id = 0)
	{

		if (isset($_POST['agency_edit_id']) && !empty($_POST['agency_edit_id'])) {
			$mappedAgencies = $this->input->post('mappedAgencies') ?? [];

			$financial_year = '';
			$donor_amount = '';
			if ($this->input->post('agency_role_id') == 5) {
				$agency_edit_id = $_POST['agency_edit_id'];
				$financial_year = $this->input->post('financial_year');
				$donor_amount = $this->input->post('donor_amount');
				$this->CommonMdl->deleteRecord('tbl_agency_fy_amount', array('financial_year' => $financial_year, 'agency_id' => $agency_edit_id));
				$FYData = array(
					'agency_id' => $agency_edit_id,
					'donor_amount' => $donor_amount,
					'financial_year' => $financial_year,
					'created_on' => date("Y-m-d H:i:s"),
					'created_by' => $this->session->userdata('cv_user_id')
				);
				$this->CommonMdl->insertRow($FYData, 'tbl_agency_fy_amount');
				$AgencyAmount = $this->db->query("SELECT SUM(donor_amount) as total_donor_amount FROM tbl_agency_fy_amount where agency_id=$agency_edit_id")->result();
				if (!empty($AgencyAmount)) {
					$donor_amount = $AgencyAmount[0]->total_donor_amount;
				}
			}

			$data = array(
				'agency_name' => trim($this->input->post('agency_name')),
				'agency_name_hi' => trim($this->input->post('agency_name_hi')),
				'agency_sort_name' => strtoupper(trim($this->input->post('agency_sort_name'))),
				'agency_status' => $this->input->post('agency_status'),
				'agency_role_id' => $this->input->post('agency_role_id'),
				'financial_year' => $financial_year,
				'donor_amount' => $donor_amount,
				'updated_on' => date("Y-m-d H:i:s"),
				'updated_by' => $this->session->userdata('cv_user_id')
			);
			$response1 = $this->CommonMdl->updateData($data, array('agency_id' => $_POST['agency_edit_id']), 'tbl_agency');

			$existing_agency = $this->CommonMdl->getRow('tbl_agency', '*', array('agency_id' => $_POST['agency_edit_id']));

			if ($response1) {
				$newStacks = [];
				if (!empty($mappedAgencies)) {
					foreach ($mappedAgencies as $key => $stackholder) {
						array_push($newStacks, ['executing_agency_id' => $this->input->post('agency_edit_id'), 'project_department_id' => $stackholder, 'created_on' => date('Y-m-d H:i:s'), 'is_mapped' => 1]);
					}
				}
				if (!empty($newStacks) && count($newStacks) > 0) {
					$response = $this->CommonMdl->updateData(['is_mapped' => 0], array('executing_agency_id' => $this->input->post('agency_edit_id')), 'tbl_agency_mapped_stackholders');
					$this->CommonMdl->insertinBatch($newStacks, 'tbl_agency_mapped_stackholders');
				}

				$LogData = array(
					'agency_id' => $this->input->post('agency_edit_id'),
					'agency_name' => trim($this->input->post('agency_name')),
					'agency_status' => $this->input->post('agency_status'),
					'agency_role_id' => $this->input->post('agency_role_id'),
					'donor_amount' => $this->input->post('donor_amount'),
					'financial_year' => $this->input->post('financial_year'),
					'created_on' => date("Y-m-d H:i:s"),
					'created_by' => $this->session->userdata('cv_user_id')
				);
				$this->CommonMdl->insertRow($LogData, 'tbl_agency_log');
				$message = 'Agency has been updated successfully.';
				$action_count = 0; // Start Insert User activities in user audit log table
				$user_audit_log_action = '';
				if ($existing_agency->agency_name != $data['agency_name'] || $existing_agency->agency_status != $data['agency_status'] || $existing_agency->agency_role_id != $data['agency_role_id']) {

					$break = '';
					$user_audit_log_action = ' fields  ';

					if ($existing_agency->agency_name != $data['agency_name']) {
						$user_audit_log_action .= $break . 'Name from ' . $existing_agency->agency_name . ' to ' . $data['agency_name'] . ' ';
						$break = 'and ';
						$action_count++;
					}


					if ($existing_agency->agency_status != $data['agency_status']) {
						$user_audit_log_action .= $break . 'Status from ' . (($existing_agency->agency_status == 1) ? 'Active' : 'Inactive') . ' to ' . (($data['agency_status'] == 1) ? 'Active' : 'Inactive') . ' ';
						$break = 'and ';
						$action_count++;
					}

					if ($existing_agency->agency_role_id != $data['agency_role_id']) {
						$existing_agency_role = $this->CommonMdl->getRow('tbl_agency_role', 'agency_role_name', array('agency_role_id' => $existing_agency->agency_role_id));

						$new_agency_role = $this->CommonMdl->getRow('tbl_agency_role', 'agency_role_name', array('agency_role_id' => $data['agency_role_id']));

						$user_audit_log_action .= $break . 'Role from ' . $existing_agency_role->agency_role_name . ' to ' . $new_agency_role->agency_role_name . ' ';
						$break = 'and ';
						$action_count++;
					}
					$audit_log_msg = 'You have updated the ' . $user_audit_log_action . ' in the agency ' . $data['agency_name'] . '.';

					if ($action_count < 2) {
						$audit_log_msg = str_replace("fields", "", $audit_log_msg);
					}

					$user_audit_log_data = array(
						'action_on' => 'Agency',
						'action_type' => 'update',
						'action' => $audit_log_msg,
						'description' => json_encode($existing_agency),
					);
					add_user_audit_log($user_audit_log_data);
				}



				// End Insert User activities in user audit log table

			} else {
				$message = 'Something Went Wrong';
			}
		} else {
			$mappedAgencies = $this->input->post('mappedAgencies') ?? [];
			$existing_agency = $this->CommonMdl->getRow('tbl_agency', '*', array('agency_name' => trim($this->input->post('agency_name')), 'agency_role_id' => trim($this->input->post('agency_role_id'))));
			if (empty($existing_agency)) {
				$existing_agency = $this->CommonMdl->getRow('tbl_agency', '*', array('agency_name' => trim($this->input->post('agency_name')), 'agency_role_id' => trim($this->input->post('agency_role_id'))));
				if (empty($existing_agency)) {
					$data = array(
						'agency_name' => trim($this->input->post('agency_name')),
						'agency_name_hi' => trim($this->input->post('agency_name_hi')),
						'agency_sort_name' => strtoupper(trim($this->input->post('agency_sort_name'))),
						'agency_status' => $this->input->post('agency_status'),
						'agency_role_id' => $this->input->post('agency_role_id'),
						'donor_amount' => $this->input->post('donor_amount'),
						'financial_year' => $this->input->post('financial_year'),
						'created_on' => date("Y-m-d H:i:s"),
						'updated_on' => date("Y-m-d H:i:s"),
						'updated_by' => $this->session->userdata('cv_user_id')
					);

					//$data = $this->security->xss_clean($data);

					$response =  $this->CommonMdl->insertRow($data, 'tbl_agency');

					if ($response) {
						$newStacks = [];
						if (!empty($mappedAgencies)) {
							foreach ($mappedAgencies as $key => $stackholder) {
								array_push($newStacks, ['executing_agency_id' => $response, 'project_department_id' => $stackholder, 'created_on' => date('Y-m-d H:i:s'), 'is_mapped' => 1]);
							}
						}
						if (!empty($newStacks) && count($newStacks) > 0) {
							$this->CommonMdl->updateData(['is_mapped' => 0], array('executing_agency_id' => $response), 'tbl_agency_mapped_stackholders');
							$this->CommonMdl->insertinBatch($newStacks, 'tbl_agency_mapped_stackholders');
						}
						if ($this->input->post('agency_role_id') == 4) {
							$FYData = array(
								'agency_id' => $response,
								'donor_amount' => $this->input->post('donor_amount'),
								'financial_year' => $this->input->post('financial_year'),
								'created_on' => date("Y-m-d H:i:s"),
								'created_by' => $this->session->userdata('cv_user_id')
							);
							$this->CommonMdl->insertRow($FYData, 'tbl_agency_fy_amount');
						}

						$LogData = array(
							'agency_id' => $response,
							'agency_name' => trim($this->input->post('agency_name')),
							'agency_name_hi' => trim($this->input->post('agency_name_hi')),
							'agency_status' => $this->input->post('agency_status'),
							'agency_role_id' => $this->input->post('agency_role_id'),
							'donor_amount' => $this->input->post('donor_amount'),
							'financial_year' => $this->input->post('financial_year'),
							'created_on' => date("Y-m-d H:i:s"),
							'created_by' => $this->session->userdata('cv_user_id')
						);
						$this->CommonMdl->insertRow($LogData, 'tbl_agency_log');

						$message = '<span>Stakeholder has been added successfully</span> <i class="fa fa-check-circle alert-dismissable" aria-hidden="true"></i>';

						// Start Insert User activities in user audit log table
						$user_audit_log_data = array(
							'action_on' => 'Agency',
							'action_type' => 'create',
							'action' => 'You have added new stakeholder ' . $data['agency_name'] . '.',
							'description' => json_encode($this->input->post()),
						);
						add_user_audit_log($user_audit_log_data);
						// End Insert User activities in user audit log table

					} else {
						$message = 'Something Went Wrong';
					}
				} else {
					$message = '<span>Stakeholder short name with same role already exists</span>';
					$this->session->set_flashdata('agency_name', $this->input->post('agency_name'));
					$this->session->set_flashdata('agency_name_hi', $this->input->post('agency_name_hi'));
					$this->session->set_flashdata('agency_sort_name', $this->input->post('agency_sort_name'));
					$this->session->set_flashdata('agency_role_id', $this->input->post('agency_role_id'));
					$this->session->set_flashdata('is_error', 1);
				}
			} else {
				$message = '<span>Stakeholder with same role already exists</span>';
				$this->session->set_flashdata('agency_name', $this->input->post('agency_name'));
				$this->session->set_flashdata('agency_name_hi', $this->input->post('agency_name_hi'));
				$this->session->set_flashdata('agency_sort_name', $this->input->post('agency_sort_name'));
				$this->session->set_flashdata('agency_role_id', $this->input->post('agency_role_id'));
				$this->session->set_flashdata('is_error', 1);
			}
		}

		$this->session->set_flashdata('message', $message);
		redirect('master/agencies');
	}


	public function Projects()
	{
		$department_id = $this->input->get('department_id');

		$project_id = $this->input->get('project_id');
		$is_critical = $this->input->get('is_critical');
		$project_category = $this->input->get('project_category');
		$start_date = $this->input->get('start_date');
		$end_date = $this->input->get('end_date');
		$user_id = $this->session->userdata('cv_user_id');

		if ($start_date != '') {
			$start_date = date('Y-m-d', strtotime($start_date));
		}
		if ($end_date != '') {
			$end_date = date('Y-m-d', strtotime($end_date));
		}
		//print_data($_SESSION);
		$data = [];
		$where = array('project_type' => 'cv');
		if ($this->input->get('status') != '') {
			$where['project_status'] = $this->input->get('status');
		}
		$data['user_pro_list'] = $user_pro_list = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		
		$proTitleArr = array();
		$dpt_ids = "";
		if (!empty($user_pro_list)) {
			foreach ($user_pro_list as $proVal) {
				if ($proVal->project_department_id != '') {
					$dpt_ids .= $proVal->project_department_id . ',';
				}
				$proTitleArr[$proVal->project_id] = $proVal->group_name_id;
			}
		}
		$dpt_ids = rtrim($dpt_ids, ',');

		if ($dpt_ids != '') {
			$data['departentList'] = $this->CommonMdl->rawQueryObj("
										SELECT a.agency_id, a.agency_name
										FROM tbl_agency a
										WHERE a.agency_status = 1
										AND a.agency_role_id = 4
										AND (
												a.agency_id IN (SELECT project_department_id FROM tbl_project)
												OR
												a.agency_id IN (SELECT executing_agency_id FROM tbl_project)
											)
										ORDER BY a.agency_name ASC
									");
		}
		$budgetMapping = [];


		$departentListArr = $this->CommonMdl->getResult('tbl_agency', '*', array('agency_status' => 1));
		if (!empty($departentListArr)) {
			foreach ($departentListArr as $deptData) {
				$budgetMapping[$deptData->agency_id] = $deptData->agency_name;
			}
		}
		$data['budgetMapping'] = $budgetMapping;
		$whereCondi = ' AND tbl_project.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $user_id . '  AND allowed_status = 1) ';

		if (!empty($department_id)) {
			$department_ids = implode(',', $department_id);
			if ($department_ids != '') {
				$whereCondi .= " AND (tbl_project.project_department_id IN($department_ids) OR tbl_project.executing_agency_id IN($department_ids))";
			}
		}


		// $whereCondi = '';
		$whereCondiTender = '';
		$whereCondisubtenderTender = '';
		if ($project_id > 0) {
			$whereCondi .= " AND tbl_project.project_id='$project_id'";
			$whereCondiTender = " AND p.project_id = '$project_id'";
			$whereCondisubtenderTender = " AND project_id = '$project_id'";

			// if ($project_id > 0) {
			// 	$whereCondi .= " AND tbl_project.project_id='$project_id'";
		}
		if (isset($is_critical) && $is_critical != '') {
			$whereCondi .= " AND tbl_project.is_critical_project='$is_critical'";
		}
		if ($project_category > 0) {
			$whereCondi .= " AND tbl_project.project_category_id='$project_category'";
		}
		if ($start_date != '' && $end_date != '') {
			$whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_completion_date <= '$end_date'";
		} elseif ($start_date != '') {
			$whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_start_date != '0000-00-00'";
		} elseif ($end_date != '') {
			$whereCondi .= " AND tbl_project.project_completion_date <= '$end_date' AND tbl_project.project_completion_date != '0000-00-00'";
		}

		$whereCondi .= " AND tbl_project.is_deleted = 0 ";
		$sql = "SELECT  `tbl_project`.* FROM  `tbl_project` WHERE 1 $whereCondi ORDER BY `tbl_project`.`project_title` ASC";
		//  echo $sql;
		$projects = $this->CommonMdl->rawQueryObj($sql);
		
		$data['projects'] = [];
		$categoryIdArr = [];
		foreach ($projects as $key => $project) {
			$project->districtNames = '';
			$getDistrictIDS = (!empty($project->project_districts_id) && $project->project_districts_id != '') ? explode(",", $project->project_districts_id) : [];
			if (!empty($getDistrictIDS) && count($getDistrictIDS) > 0) {
				foreach ($getDistrictIDS as $dkey => $district) {
					if ($dkey == 0) {
						$project->districtNames .= getDistrictName($district);
					} else {
						$project->districtNames .= ", " . getDistrictName($district);
					}
				}
			}

			
			if ($project->project_category_id > 0) {
				$categoryIdArr[] = $project->project_category_id;
			}

			$res = getProjectStatus($project->project_id);

			if ($res->actualProgress >= 100) {
				$project->project_completed = 1;
			} else {
				$project->project_completed = 0;
			}

		

			if ($this->input->get('completed') != '' && $this->input->get('completed') == 1) {
				if ($project->project_completed == 1) {
					array_push($data['projects'], $project);
				}
			} else {
				array_push($data['projects'], $project);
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
		$data['district_list'] = $this->CommonMdl->getAlldistrictList();

		// print_data($data);
		$this->load->view('masters/ProjectListView', $data);
	}

	public function Project_list()
	{
		$department_id = $this->input->get('department_id');

		$project_id = $this->input->get('project_id');
		$is_critical = $this->input->get('is_critical');
		$project_category = $this->input->get('project_category');
		$start_date = $this->input->get('start_date');
		$end_date = $this->input->get('end_date');
		$user_id = $this->session->userdata('cv_user_id');

		if ($start_date != '') {
			$start_date = date('Y-m-d', strtotime($start_date));
		}
		if ($end_date != '') {
			$end_date = date('Y-m-d', strtotime($end_date));
		}
		//print_data($_SESSION);
		$data = [];
		$where = array('project_type' => 'cv');
		if ($this->input->get('status') != '') {
			$where['project_status'] = $this->input->get('status');
		}
		$data['user_pro_list'] = $user_pro_list = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		
		$proTitleArr = array();
		$dpt_ids = "";
		if (!empty($user_pro_list)) {
			foreach ($user_pro_list as $proVal) {
				if ($proVal->project_department_id != '') {
					$dpt_ids .= $proVal->project_department_id . ',';
				}
				$proTitleArr[$proVal->project_id] = $proVal->group_name_id;
			}
		}
		$dpt_ids = rtrim($dpt_ids, ',');

		if ($dpt_ids != '') {
			$data['departentList'] = $this->CommonMdl->rawQueryObj("
										SELECT a.agency_id, a.agency_name
										FROM tbl_agency a
										WHERE a.agency_status = 1
										AND a.agency_role_id = 4
										AND (
												a.agency_id IN (SELECT project_department_id FROM tbl_project)
												OR
												a.agency_id IN (SELECT executing_agency_id FROM tbl_project)
											)
										ORDER BY a.agency_name ASC
									");
		}
		$budgetMapping = [];


		$departentListArr = $this->CommonMdl->getResult('tbl_agency', '*', array('agency_status' => 1));
		if (!empty($departentListArr)) {
			foreach ($departentListArr as $deptData) {
				$budgetMapping[$deptData->agency_id] = $deptData->agency_name;
			}
		}
		$data['budgetMapping'] = $budgetMapping;

		$whereCondi = ' AND tbl_project.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $user_id . '  AND allowed_status = 1) ';

		if (!empty($department_id)) {
			$department_ids = implode(',', $department_id);
			if ($department_ids != '') {
				$whereCondi .= " AND (tbl_project.project_department_id IN($department_ids) OR tbl_project.executing_agency_id IN($department_ids))";
			}
		}


		// $whereCondi = '';
		$whereCondiTender = '';
		$whereCondisubtenderTender = '';
		if ($project_id > 0) {
			$whereCondi .= " AND tbl_project.project_id='$project_id'";
			$whereCondiTender = " AND p.project_id = '$project_id'";
			$whereCondisubtenderTender = " AND project_id = '$project_id'";

			
		}
		if (isset($is_critical) && $is_critical != '') {
			$whereCondi .= " AND tbl_project.is_critical_project='$is_critical'";
		}
		if ($project_category > 0) {
			$whereCondi .= " AND tbl_project.project_category_id='$project_category'";
		}
		if ($start_date != '' && $end_date != '') {
			$whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_completion_date <= '$end_date'";
		} elseif ($start_date != '') {
			$whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_start_date != '0000-00-00'";
		} elseif ($end_date != '') {
			$whereCondi .= " AND tbl_project.project_completion_date <= '$end_date' AND tbl_project.project_completion_date != '0000-00-00'";
		}

		$whereCondi .= " AND tbl_project.is_deleted = 0 ";
		$sql = "SELECT  `tbl_project`.* FROM  `tbl_project` WHERE 1 $whereCondi ORDER BY `tbl_project`.`project_title` ASC";
		$projects = $this->CommonMdl->rawQueryObj($sql);
		$data['projects'] = $projects;
		$this->load->view('masters/Project_List_View', $data);
	}


	public function proCommanSection()
	{

		$group_pro_id = $this->input->post('group_pro_id');
		if ($group_pro_id) {
			$data['is_readonly_section'] = 1;
			$data['project'] = $this->CommonMdl->getRow('tbl_project', '*', array('project_id' => $group_pro_id));
			$html['collapse2'] = $this->load->view('masters/add-project/ProjectApprovals', $data, true);
			$html['collapse3'] = $this->load->view('masters/add-project/DPRReport', $data, true);
			$html['collapse5'] = $this->load->view('masters/add-project/Tech_Admin_Approval', $data, true);
			echo json_encode($html);
			exit;
			//return $this->output->set_content_type('application/json')->set_output(json_encode($html));
		}
	}



	public function insertAndUpdateProjectData($project_id = NULL)
	{

		$res = json_encode(['error' => 0, 'row_no' => 0, 'message' => '0']);

		if (isset($_POST['action'])) {

			$isError = 'no';
			$donar_amount_donated_sum = 0;
			$donar_agency_ids_arr = array();

			$projectTitle = trim($this->input->post('project_title'));
			$currentProjectId = decrypt($this->input->post('project_id'));
			if ($projectTitle !== '') {
				$this->db->where('project_title', $projectTitle);
				if (!empty($currentProjectId)) {
					$this->db->where('project_id !=', $currentProjectId);
				}
				$duplicateProject = $this->db->get('tbl_project')->row();

				if (!empty($duplicateProject)) {
					echo json_encode([
						'error' => 1,
						'row_no' => 0,
						'message' => 'Project title already exists.'
					]);
					exit;
				}
			}

			
			if (isset($_FILES['project_document'])) {
				$project_document = '';
				$this->upload->initialize(set_upload_options(PROJECT_DOCUMENT));
				if ($this->upload->do_upload('project_document')) {
					$project_document = $this->upload->data();
				}
			}

			$projectAreaType = $this->input->post('project_area_type');
			$postedSubAreaType = $this->input->post('project_sub_area_type');
			
			if ($postedSubAreaType === 'Both' || $postedSubAreaType === 'SEZ & DTA') {
				$postedSubAreaType = 'Processing & Non Processing';
			} elseif ($postedSubAreaType === 'Non-Processing') {
				$postedSubAreaType = 'Non Processing';
			}
			$projectSubAreaType = in_array($projectAreaType, array('SEZ', 'SEZ & DTA'), true)
				&& in_array($postedSubAreaType, array('Processing', 'Non Processing', 'Processing & Non Processing'), true)
				? $postedSubAreaType
				: '';

			$data = array(
				'project_code' => $this->input->post('project_code'),
				'is_noc_dependency_requried' => $this->input->post('noc_not_required'),
				'project_title' => trim($this->input->post('project_title')),
				'project_title_hi' => trim($this->input->post('project_title_hi')),
				'project_details' => trim($this->input->post('project_details')),
				'project_start_date' => ($this->input->post("project_start_date") != '') ? date('Y-m-d', strtotime($this->input->post("project_start_date"))) : null,

				'project_completion_date' => ($this->input->post("project_completion_date") != '') ? date('Y-m-d', strtotime($this->input->post("project_completion_date"))) : null,

				'expected_completion_date' => ($this->input->post("expected_completion_date") != '') ? date('Y-m-d', strtotime($this->input->post("expected_completion_date"))) : null,

				'project_budget_cost' => $this->input->post('project_budget_cost'),
				'project_document' => isset($project_document['file_name']) ? $project_document['file_name'] : null,
				// 'project_status' => $this->input->post('project_status'),
				"is_kumbh" => ($this->input->post("is_kumbh") != '') ? $this->input->post("is_kumbh") : null,
				"project_basic_type" => ($this->input->post("project_basic_type") != '') ? $this->input->post("project_basic_type") : '',
				"project_area_type" => ($projectAreaType != '') ? $projectAreaType : '',
				"project_sub_area_type" => $projectSubAreaType,
				'project_dependency' => $this->input->post('project_dependency'),
				'contact_user_id' => $this->input->post('contact_user_id') != '' ? trim($this->input->post('contact_user_id')) : '',
				'finance_contact_user_id' => $this->input->post('finance_contact_user_id') != '' ? trim($this->input->post('finance_contact_user_id')) : '',
				'contractor_contact_user_id' => $this->input->post('contractor_contact_user_id') != '' ? trim($this->input->post('contractor_contact_user_id')) : '',

				'project_department_id' => $this->input->post('project_department_id') != '' ? trim($this->input->post('project_department_id')) : '',
				'executing_agency_id' => $this->input->post('executing_agency_id'),

				'project_category_id' => $this->input->post('project_category_id') != '' ? trim($this->input->post('project_category_id')) : '',

				"project_districts_id" => (is_array($this->input->post("project_districts_id")) && count($this->input->post("project_districts_id")) > 0) ? implode(",", $this->input->post("project_districts_id")) : '',

				'created_on' => date("Y-m-d H:i:s"),
				'updated_on' => date("Y-m-d H:i:s"),
				'updated_by' => $this->session->userdata('cv_user_id'),
				'contract_amount' => $this->input->post('contract_amount'),

				"division_committee_approval" => ($this->input->post("division_committee_approval") != '') ? $this->input->post("division_committee_approval") : null,
				"division_committee_approval_date" => ($this->input->post("division_committee_approval_date") != '') ? date('Y-m-d', strtotime($this->input->post("division_committee_approval_date"))) : null,
				"division_committee_sanctioned_amount" => $this->input->post("division_committee_sanctioned_amount"),


				"committee_approval" => ($this->input->post("committee_approval") != '') ? $this->input->post("committee_approval") : null,
				"committee_approval_date" => ($this->input->post("committee_approval_date") != '') ? date('Y-m-d', strtotime($this->input->post("committee_approval_date"))) : null,
				"cs_sanctioned_amount" => $this->input->post("cs_sanctioned_amount"),


				"mantri_approval" => ($this->input->post("mantri_approval") != '') ? $this->input->post("mantri_approval") : null,
				"mantri_approval_date" => ($this->input->post("mantri_approval_date") != '') ? date('Y-m-d', strtotime($this->input->post("mantri_approval_date"))) : null,
				"mantri_sanctioned_amount" => $this->input->post("mantri_sanctioned_amount"),

				"sfc_efc_psc_type"     => ($this->input->post("sfc_efc_psc_type") != '') ? $this->input->post("sfc_efc_psc_type") : '',
				"sfc_efc_psc_approvals" => ($this->input->post("sfc_efc_psc_approvals") != '') ? $this->input->post("sfc_efc_psc_approvals") : '',
				"sfc_efc_psc_sanctioned_amount" => ($this->input->post("sfc_efc_psc_sanctioned_amount") != '') ? $this->input->post("sfc_efc_psc_sanctioned_amount") : '0',
				"efc_psc_approval_date" => ($this->input->post("efc_psc_approval_date") != '') ? date('Y-m-d', strtotime($this->input->post("efc_psc_approval_date"))) : null,
				"efc_psc_pending_date" => ($this->input->post("efc_psc_pending_date") != '') ? date('Y-m-d', strtotime($this->input->post("efc_psc_pending_date"))) : null,

				"budget_type" => (is_array($this->input->post("budget_type")) && count($this->input->post("budget_type")) > 0) ? implode(",", $this->input->post("budget_type")) : NULL,

				"dpr_status" => ($this->input->post("dpr_status") != '') ? $this->input->post("dpr_status") : NULL,
				"dpr_amount" => ($this->input->post("dpr_amount") != '') ? $this->input->post("dpr_amount") : 0,
				"pro_start_date" => ($this->input->post("pro_start_date") != '') ? date('Y-m-d', strtotime($this->input->post("pro_start_date"))) : NULL,
				"pro_completion_date" => ($this->input->post("pro_completion_date") != '') ? date('Y-m-d', strtotime($this->input->post("pro_completion_date"))) : NULL,
				"land_acquisition_req" => ($this->input->post("land_acquisition_req") != '') ? $this->input->post("land_acquisition_req") : NULL,
				"land_acquisition_status" => ($this->input->post("land_acquisition_status") != '') ? $this->input->post("land_acquisition_status") : NULL,
				"land_type" => ($this->input->post("land_type") != '') ? $this->input->post("land_type") : NULL,
				"land_description" => $this->input->post("land_description"),
				"la_area_unit" => $this->input->post("la_area_unit"),
				"land_area" => $this->input->post("land_area"),
				"land_acquisition_amount" => $this->input->post("land_acquisition_amount"),
				"land_compensation_amount" => $this->input->post("land_compensation_amount"),
				"la_paid_amount" => $this->input->post("la_paid_amount"),
				"la_progress" => $this->input->post("la_progress"),
				"technical_sanction" => ($this->input->post("technical_sanction") != '') ? $this->input->post("technical_sanction") : NULL,
				"technical_sanction_date" => ($this->input->post("technical_sanction_date") != '') ? date('Y-m-d', strtotime($this->input->post("technical_sanction_date"))) : NULL,
				"technical_sanction_amount" => ($this->input->post("technical_sanction_amount") != '') ? $this->input->post("technical_sanction_amount") : NULL,
				"administrative_sanction" => ($this->input->post("administrative_sanction") != '') ? $this->input->post("administrative_sanction") : NULL,
				"administrative_sanction_date" => ($this->input->post("administrative_sanction_date") != '') ? date('Y-m-d', strtotime($this->input->post("administrative_sanction_date"))) : NULL,
				"administrative_sanction_amount" => ($this->input->post("administrative_sanction_amount") != '') ? $this->input->post("administrative_sanction_amount") : NULL,


				"vender_onboard" => ($this->input->post("vender_onboard") != '') ? $this->input->post("vender_onboard") : null,
				"physical_progress" => ($this->input->post("physical_progress") != '') ? $this->input->post("physical_progress") : null,
				"financial_progress" => ($this->input->post("financial_progress") != '') ? $this->input->post("financial_progress") : null,
				"fund_disbursed" => ($this->input->post("fund_disbursed") != '') ? $this->input->post("fund_disbursed") : '',
				"vendor_name" => ($this->input->post("vendor_name") != '') ? $this->input->post("vendor_name") : null,
				"loi_issued" => ($this->input->post("loi_issued") != '') ? $this->input->post("loi_issued") : null,
				"loi_date" => ($this->input->post("loi_date") != '') ? date('Y-m-d', strtotime($this->input->post("loi_date"))) : null,
				"agreement_signed" => ($this->input->post("agreement_signed") != '') ? $this->input->post("agreement_signed") : null,
				"agreement_date" => ($this->input->post("agreement_date") != '') ? date('Y-m-d', strtotime($this->input->post("agreement_date"))) : null,

				"agreement_amount" => ($this->input->post("agreement_amount") != '') ? $this->input->post("agreement_amount") : null,
				"work_order_issued" => ($this->input->post("work_order_issued") != '') ? $this->input->post("work_order_issued") : null,
				"work_order_issued_date" => ($this->input->post("work_order_issued_date") != '') ? date('Y-m-d', strtotime($this->input->post("work_order_issued_date"))) : null,
				"implementation_start" => ($this->input->post("implementation_start") != '') ? $this->input->post("implementation_start") : null,

				'project_priority' => trim($this->input->post('project_priority')),
				'infrastructure_type' => trim($this->input->post('infrastructure_type')),
				'monitoring_time' => trim($this->input->post('monitoring_time')),

				//'is_critical_project' => $this->input->post("is_critical_project") != '' ? $this->input->post("is_critical_project") : null,
				// 'project_approval_status' => $this->input->post("project_approval_status") != '' ? $this->input->post("project_approval_status") : null,
				'project_status' => ($this->input->post('project_status') == 1) ? $this->input->post('project_status') : 1,
				'proposed_tentative_cost' => $this->input->post("proposed_tentative_cost") != '' ? $this->input->post("proposed_tentative_cost") : '',
				'tender_tentative_amount' => $this->input->post("tender_tentative_amount") != '' ? $this->input->post("tender_tentative_amount") : '',

			);

			if ($this->input->post("is_critical_project") !== '' && $this->input->post("is_critical_project") !== null) {
				$data['is_critical_project'] = $this->input->post("is_critical_project");
			}

			if ($this->input->post("is_vibrant_gujarat") !== '' && $this->input->post("is_vibrant_gujarat") !== null) {
				$data['is_vibrant_gujarat'] = $this->input->post("is_vibrant_gujarat");
			}

			$dataInputRemark = array(
				'is_critical_yes_remark' => ($this->input->post("is_critical_yes_remark") != '') ? trim($this->input->post("is_critical_yes_remark")) : '',
				'is_critical_no_remark' => ($this->input->post("is_critical_no_remark") != '') ? trim($this->input->post("is_critical_no_remark")) : '',

				'division_committee_completed_remark' => ($this->input->post("division_committee_completed_remark") != '') ? trim($this->input->post("division_committee_completed_remark")) : '',
				'division_committee_pending_remark' => ($this->input->post("division_committee_pending_remark") != '') ? trim($this->input->post("division_committee_pending_remark")) : '',
				'division_committee_not_required_remark' => ($this->input->post("division_committee_not_required_remark") != '') ? trim($this->input->post("division_committee_not_required_remark")) : '',

				'committee_completed_remark' => ($this->input->post("committee_completed_remark") != '') ? trim($this->input->post("committee_completed_remark")) : '',
				'committee_pending_remark' => ($this->input->post("committee_pending_remark") != '') ? trim($this->input->post("committee_pending_remark")) : '',
				'committee_not_required_remark' => ($this->input->post("committee_not_required_remark") != '') ? trim($this->input->post("committee_not_required_remark")) : '',


				'mantri_completed_remark' => ($this->input->post("mantri_completed_remark") != '') ? trim($this->input->post("mantri_completed_remark")) : '',
				'mantri_pending_remark' => ($this->input->post("mantri_pending_remark") != '') ? trim($this->input->post("mantri_pending_remark")) : '',
				'mantri_not_required_remark' => ($this->input->post("mantri_not_required_remark") != '') ? trim($this->input->post("mantri_not_required_remark")) : '',
				'sfc_completed_remark' => ($this->input->post("sfc_completed_remark") != '') ? trim($this->input->post("sfc_completed_remark")) : '',
				'sfc_pending_remark' => ($this->input->post("sfc_pending_remark") != '') ? trim($this->input->post("sfc_pending_remark")) : '',
				'sfc_not_required_remark' => ($this->input->post("sfc_not_required_remark") != '') ? trim($this->input->post("sfc_not_required_remark")) : '',
				'dpr_under_preparation_remark' => ($this->input->post("dpr_under_preparation_remark") != '') ? trim($this->input->post("dpr_under_preparation_remark")) : '',
				'dpr_prepared_remark' => ($this->input->post("dpr_prepared_remark") != '') ? trim($this->input->post("dpr_prepared_remark")) : '',
				'dpr_tender_with_dpr_remark' => ($this->input->post("dpr_tender_with_dpr_remark") != '') ? trim($this->input->post("dpr_tender_with_dpr_remark")) : '',
				'dpr_not_required_remark' => ($this->input->post("dpr_not_required_remark") != '') ? trim($this->input->post("dpr_not_required_remark")) : '',
				'technical_sanction_completed_remark' => ($this->input->post("technical_sanction_completed_remark") != '') ? trim($this->input->post("technical_sanction_completed_remark")) : '',
				'technical_sanction_pending_remark' => ($this->input->post("technical_sanction_pending_remark") != '') ? trim($this->input->post("technical_sanction_pending_remark")) : '',
				'technical_sanction_not_required_remark' => ($this->input->post("technical_sanction_not_required_remark") != '') ? trim($this->input->post("technical_sanction_not_required_remark")) : '',
				'administrative_sanction_completed_remark' => ($this->input->post("administrative_sanction_completed_remark") != '') ? trim($this->input->post("administrative_sanction_completed_remark")) : '',
				'administrative_sanction_pending_remark' => ($this->input->post("administrative_sanction_pending_remark") != '') ? trim($this->input->post("administrative_sanction_pending_remark")) : '',
				'administrative_sanction_not_required_remark' => ($this->input->post("administrative_sanction_not_required_remark") != '') ? trim($this->input->post("administrative_sanction_not_required_remark")) : '',
				'vender_onboard_yes_remark' => ($this->input->post("vender_onboard_yes_remark") != '') ? trim($this->input->post("vender_onboard_yes_remark")) : '',
				'vender_onboard_no_remark' => ($this->input->post("vender_onboard_no_remark") != '') ? trim($this->input->post("vender_onboard_no_remark")) : '',
				'loi_issued_yes_remark' => ($this->input->post("loi_issued_yes_remark") != '') ? trim($this->input->post("loi_issued_yes_remark")) : '',
				'loi_issued_no_remark' => ($this->input->post("loi_issued_no_remark") != '') ? trim($this->input->post("loi_issued_no_remark")) : '',
				'agreement_signed_yes_remark' => ($this->input->post("agreement_signed_yes_remark") != '') ? trim($this->input->post("agreement_signed_yes_remark")) : '',
				'agreement_signed_no_remark' => ($this->input->post("agreement_signed_no_remark") != '') ? trim($this->input->post("agreement_signed_no_remark")) : '',
				'work_order_issued_yes_remark' => ($this->input->post("work_order_issued_yes_remark") != '') ? trim($this->input->post("work_order_issued_yes_remark")) : '',
				'work_order_issued_no_remark' => ($this->input->post("work_order_issued_no_remark") != '') ? trim($this->input->post("work_order_issued_no_remark")) : '',
				'implementation_start_yes_remark' => ($this->input->post("implementation_start_yes_remark") != '') ? trim($this->input->post("implementation_start_yes_remark")) : '',
				'implementation_start_no_remark' => ($this->input->post("implementation_start_no_remark") != '') ? trim($this->input->post("implementation_start_no_remark")) : '',
				'created_on' => date("Y-m-d H:i:s"),
				'created_by' => $this->session->userdata('cv_user_id'),
				'updated_on' => date("Y-m-d H:i:s"),
				'updated_by' => $this->session->userdata('cv_user_id'),
			);

			$projectApprovalStatus = $this->input->post("project_approval_status");
			if (!empty($projectApprovalStatus)) {
				$data['project_approval_status'] = $projectApprovalStatus;
			}
			if (userPermission('tts_admin') == 1) {
				$data['is_critical_project'] = $this->input->post("is_critical_project") != '' ? $this->input->post("is_critical_project") : null;
				if (!empty($projectApprovalStatus)) {
					$data['project_approval_status'] = $projectApprovalStatus;
				}
				$data['proposed_tentative_cost'] = $this->input->post("proposed_tentative_cost") != '' ? $this->input->post("proposed_tentative_cost") : '';
				$data['project_status'] = ($this->input->post('project_status') == 1) ? $this->input->post('project_status') : 0;
			}


			if (decrypt($this->input->post('project_id'))) {
				$currentProjectId = decrypt($this->input->post('project_id'));
				$agencies = $this->input->post('agency_id');
				if (userPermission('add_project') != 1) {
					$existingAgencies = $this->CommonMdl->getResult('tbl_project_agency', 'agency_id', array('project_id' => $currentProjectId));
					$agencies = array_map(function ($agency) {
						return $agency->agency_id;
					}, (array) $existingAgencies);
				}

				$projectDetails = $this->CommonMdl->getRow('tbl_project', 'project_status', array('project_id' => decrypt($this->input->post('project_id'))));

				if (empty($data['project_document'])) {
					unset($data['project_document']);
				}
				unset($data['created_on']);

				$delete = $this->CommonMdl->deleteRecord('tbl_project_agency', array('project_id' => decrypt($this->input->post('project_id'))));
				if ($delete) {
					$project_agency_data = array();

					if (!empty($agencies) && !in_array(207, $agencies)) {
						array_push($agencies, 207);
					}
					if (!empty($agencies) && !in_array(222, $agencies)) {
						array_push($agencies, 222);
					}
					if (!empty($agencies) && !in_array($this->input->post('project_department_id'), $agencies)) {
						array_push($agencies, $this->input->post('project_department_id'));
					}
					if (!empty($agencies) && !in_array($this->input->post('executing_agency_id'), $agencies)) {
						array_push($agencies, $this->input->post('executing_agency_id'));
					}


					// AUTO ASSIGN THIS PROJECT TO ALL USERS OF EACH AGENCY ADDED IN THIS PROJECT ON 07-07-2025
					$usersIDS = array();
					$userProjectArray = array();
					if (!empty($agencies)) {
						foreach ($agencies as $key => $agency) {
							$userList =  $this->CommonMdl->getResult('tbl_user', $clms = 'user_id', array('user_type' => 'cv', 'user_delete_status' => 'no', 'agency_id' => $agency, 'auto_update_projects' => 1), array('col_name' => 'user_id', 'order' => 'desc'));
							if (!empty($userList) && count($userList) > 0) {
								foreach ($userList as $ukey => $userData) {
									array_push($usersIDS, $userData->user_id);
								}
							}
						}
					}
					if (!empty($usersIDS)) {
						$usersIDS = array_unique($usersIDS);
						$update_allowed_status = array(
							'allowed_status' => 0
						);

						foreach ($usersIDS as $uikey => $uId) {

							$this->CommonMdl->updateData($update_allowed_status, array('project_id' => decrypt($this->input->post('project_id')), 'user_id' => $uId), 'tbl_user_project');

							array_push($userProjectArray, ['user_id' => $uId, 'project_id' => decrypt($this->input->post('project_id'))]);
						}
						if (!empty($userProjectArray) && count($userProjectArray) > 0) {
							$this->CommonMdl->insertinBatch($userProjectArray, 'tbl_user_project');
						}
					}
					// AUTO ASSIGN THIS PROJECT TO ALL USERS OF EACH AGENCY ADDED IN THIS PROJECT ON 07-07-2025

					foreach ($agencies as $key => $value) {
						$project_agency_data[] = array(
							'project_id' => decrypt($this->input->post('project_id')),
							'agency_id' => $value
						);
					}


					$this->projectAddStages(decrypt($this->input->post('project_id')));

					$existing_project = $this->CommonMdl->getRow('tbl_project', '*', array('project_id' => decrypt($this->input->post('project_id'))));

					$this->saveProjectAmountsLogs();

					$response1 = $this->CommonMdl->updateData($data, array('project_id' => decrypt($this->input->post('project_id'))), 'tbl_project');

					// print_r($data);
					// echo $this->db->last_query();

					$projectInputRemarkDetails = $this->CommonMdl->getRow('tbl_project_input_wise_remark', '*', array('project_id' => decrypt($this->input->post('project_id'))));
					if (empty($projectInputRemarkDetails)) {
						$dataInputRemark['project_id'] = decrypt($this->input->post('project_id'));
						$inputRemarkDataInsert =  $this->CommonMdl->insertRow($dataInputRemark, 'tbl_project_input_wise_remark');
					} else {
						$dataInputRemark['project_id'] = decrypt($this->input->post('project_id'));
						$this->CommonMdl->updateData($dataInputRemark, array('project_id' => decrypt($this->input->post('project_id'))), 'tbl_project_input_wise_remark');
					}

					$this->SaveFundDistributionTypeData();
					$this->SaveUpdateKPI();
					$this->SaveFundProgressData();



					$remarkId = $this->input->post('project_remark_id');
					$remarkText = strip_tags($this->input->post('project_Remark'));

					// Ensure both fields are present and not empty
					if (!empty($remarkId) && trim($remarkText) !== '') {
						$data = ['project_remark' => $remarkText];
						$where = ['id' => $remarkId];
						$res = $this->CommonMdl->updateData($data, $where, 'tbl_project_remark');
					} else if (!empty($this->input->post('project_id')) && !empty($this->input->post('project_Remark'))) {
						$dataProjectRemark = [
							'fk_project_id'   => decrypt($this->input->post('project_id')),
							'project_remark'  => $remarkText,
							'created_by'      => $this->session->userdata('cv_user_id'),
							'created_date'    => date("Y-m-d H:i:s"),
						];

						$projectRemarkSave =  $this->CommonMdl->insertRow($dataProjectRemark, 'tbl_project_remark');
					}


					$response2 = $this->CommonMdl->insertinBatch($project_agency_data, 'tbl_project_agency');

					### Manage donar agency data here start -----------------------

					$projectId = decrypt($this->input->post('project_id'));
					$donorAgencies = $this->input->post('budget_type');


					if (!empty($donorAgencies)) {

						// Make only removed agencies inactive
						$this->db->where('project_id', $projectId);
						$this->db->where_not_in('agency_id', $donorAgencies);
						$this->db->update('tbl_project_donar_agency_mapping', array(
							'status'     => 0,
							'updated_on' => date('Y-m-d H:i:s'),
							'updated_by' => $this->session->userdata('cv_user_id')
						));

						foreach ($donorAgencies as $i => $agencyId) {

							$sanctionAmount = @$this->input->post('sanction_amount')[$i];
							$where = array(
								'project_id' => $projectId,
								'agency_id'  => $agencyId
							);

							$existing = $this->CommonMdl->getRow(
								'tbl_project_donar_agency_mapping',
								'*',
								$where
							);

							$data = array(
								'fund_sanctioned_amount' => $sanctionAmount,
								'status'                 => 1,
								'updated_on'             => date('Y-m-d H:i:s'),
								'updated_by'             => $this->session->userdata('cv_user_id')
							);

							if (!empty($existing)) {

								// Record exists -> Update and keep active
								$this->CommonMdl->updateData(
									$data,
									array('donar_agency_mapping_id' => $existing->donar_agency_mapping_id),
									'tbl_project_donar_agency_mapping'
								);
							} else {

								// New record -> Insert
								$data['project_id'] = $projectId;
								$data['agency_id'] = $agencyId;
								$data['created_on'] = date('Y-m-d H:i:s');
								$data['created_by'] = $this->session->userdata('cv_user_id');

								$this->CommonMdl->insertRow(
									$data,
									'tbl_project_donar_agency_mapping'
								);
							}
						}
					} else {

						// No agencies selected -> Make all inactive
						$this->CommonMdl->updateData(
							array(
								'status'     => 0,
								'updated_on' => date('Y-m-d H:i:s'),
								'updated_by' => $this->session->userdata('cv_user_id')
							),
							array('project_id' => $projectId),
							'tbl_project_donar_agency_mapping'
						);
					}


					//===================== project_LA_ENTITY_AFFETED Start ====================
					if (!empty($this->input->post('la_entity_affected_type')) && !empty($this->input->post('la_entity_affected_value'))) {

						$la_entity_affected = [];
						$projectLAENTITYArray = $this->input->post('la_entity_affected_type');
						if (!is_countable($projectLAENTITYArray)) {
							// convert or default
							$projectLAENTITYArray = $projectLAENTITYArray !== null
								? [$projectLAENTITYArray]
								: [];
						}

						for ($i = 0; $i < count($projectLAENTITYArray); $i++) {

							if (
								!empty($this->input->post('la_entity_affected_type')[$i]) && $this->input->post('la_entity_affected_type')[$i] != ''
								&& !empty($this->input->post('la_entity_affected_value')[$i]) && $this->input->post('la_entity_affected_value')[$i] != ''
							) {

								if (!empty($this->input->post('la_entity_affected_id')[$i]) && $this->input->post('la_entity_affected_id')[$i] != '') {

									$LaAffetedId = $this->input->post('la_entity_affected_id')[$i];
									$la_entity_affected = array(
										'project_id' => decrypt($this->input->post('project_id')),
										'status' => 1,
										'updated_on' => date("Y-m-d H:i:s"),
										'created_on' => date("Y-m-d H:i:s"),
										'created_by' => $this->session->userdata('cv_user_id'),
										'updated_by' => $this->session->userdata('cv_user_id'),
										'la_entity_affected_type' => @$this->input->post('la_entity_affected_type')[$i],
										'la_entity_affected_value' => @$this->input->post('la_entity_affected_value')[$i],
										'la_entity_affected_value_completed' => @$this->input->post('la_entity_affected_value_completed')[$i],
									);

									$result = $this->CommonMdl->updateData($la_entity_affected, array('id' => $LaAffetedId), 'tbl_project_la_entity_affected');
								} else {

									$la_entity_affected = array(
										'project_id' => decrypt($this->input->post('project_id')),
										'status' => 1,
										'updated_on' => date("Y-m-d H:i:s"),
										'created_on' => date("Y-m-d H:i:s"),
										'created_by' => $this->session->userdata('cv_user_id'),
										'updated_by' => $this->session->userdata('cv_user_id'),
										'la_entity_affected_type' => @$this->input->post('la_entity_affected_type')[$i],
										'la_entity_affected_value' => @$this->input->post('la_entity_affected_value')[$i],
										'la_entity_affected_value_completed' => @$this->input->post('la_entity_affected_value_completed')[$i],
									);
									$result =  $this->CommonMdl->insertRow($la_entity_affected, 'tbl_project_la_entity_affected');
								}
							}
						}
					}

					//===================== project_LA_ENTITY_AFFETED END ====================



					//===================== project_features Start ====================
					if (!empty($this->input->post('project_features'))) {
						$project_features = [];
						$projectFeaturesArray = $this->input->post('project_features');
						if (!is_countable($projectFeaturesArray)) {
							// convert or default
							$projectFeaturesArray = $projectFeaturesArray !== null
								? [$projectFeaturesArray]
								: [];
						}

						for ($i = 0; $i < count($projectFeaturesArray); $i++) {
							if (!empty($this->input->post('project_features')[$i]) && $this->input->post('project_features')[$i] != '') {
								$project_features[] = array(
									'project_id' => decrypt($this->input->post('project_id')),
									'updated_on' => date("Y-m-d H:i:s"),
									'created_on' => date("Y-m-d H:i:s"),
									'created_by' => $this->session->userdata('cv_user_id'),
									'updated_by' => $this->session->userdata('cv_user_id'),
									'project_features' => @$this->input->post('project_features')[$i],
								);
							}
						}

						if (!empty($project_features)) {
							$this->CommonMdl->insertinBatch($project_features, 'tbl_project_features');
						}
					}

					//===================== project_features END ====================

					//=====================Start Fund Relase section ================
					if (!empty($this->input->post('fund_relase_agency_id'))) {
						$fund_relase_mapping_data = [];
						$fundRelaseAray = $this->input->post('fund_relase_agency_id');

						if (!is_countable($fundRelaseAray)) {
							// convert or default
							$fundRelaseAray = $fundRelaseAray !== null
								? [$fundRelaseAray]
								: [];
						}

						for ($i = 0; $i < count($fundRelaseAray); $i++) {

							/* -------------------- Upload FUND DEMAND Document -------------------- */
							if (isset($_FILES['fund_demand_document']['name'][$i]) && $_FILES['fund_demand_document']['name'][$i] != '') {
								$_FILES['fund_demand_document_single']['name']     = $_FILES['fund_demand_document']['name'][$i];
								$_FILES['fund_demand_document_single']['type']     = $_FILES['fund_demand_document']['type'][$i];
								$_FILES['fund_demand_document_single']['tmp_name'] = $_FILES['fund_demand_document']['tmp_name'][$i];
								$_FILES['fund_demand_document_single']['error']    = $_FILES['fund_demand_document']['error'][$i];
								$_FILES['fund_demand_document_single']['size']     = $_FILES['fund_demand_document']['size'][$i];

								$this->upload->initialize(set_upload_options(LOCATION_DOCUMENT));
								$fund_demand_data = $this->upload->do_upload('fund_demand_document_single')
									? $this->upload->data()['file_name']
									: '';
							} else {
								$fund_demand_data = $this->input->post('fund_demand_document')[$i] ?? '';
							}

							if (isset($_FILES['fund_relase_document']['name'][$i]) && $_FILES['fund_relase_document']['name'][$i] != '') {
								// Re-structure the $_FILES array for the specific file
								$_FILES['fund_relase_document_single']['name']     = $_FILES['fund_relase_document']['name'][$i];
								$_FILES['fund_relase_document_single']['type']     = $_FILES['fund_relase_document']['type'][$i];
								$_FILES['fund_relase_document_single']['tmp_name'] = $_FILES['fund_relase_document']['tmp_name'][$i];
								$_FILES['fund_relase_document_single']['error']    = $_FILES['fund_relase_document']['error'][$i];
								$_FILES['fund_relase_document_single']['size']     = $_FILES['fund_relase_document']['size'][$i];
								$fund_relase_data = '';

								$this->upload->initialize(set_upload_options(LOCATION_DOCUMENT));
								if ($this->upload->do_upload('fund_relase_document_single')) {
									$fileName = $this->upload->data();
									$fund_relase_data =  $fileName['file_name'];
								} else {
									// Handle upload error if needed
									$fund_relase_data = '';
								}
							} else {
								$fund_relase_data = $this->input->post('fund_relase_document')[$i] ?? '';
							}

							if (!empty(@$this->input->post('fund_relase_amount')[$i])) {
								$fund_relase_mapping_data[] = array(
									'project_id' => decrypt($this->input->post('project_id')),
									'updated_on' => date("Y-m-d H:i:s"),
									'created_on' => date("Y-m-d H:i:s"),
									'created_by' => $this->session->userdata('cv_user_id'),
									'updated_by' => $this->session->userdata('cv_user_id'),
									'agency_id' => @$this->input->post('fund_relase_agency_id')[$i],
									'fund_relase_amount' => @$this->input->post('fund_relase_amount')[$i],
									'fund_relase_date' => date("Y-m-d", strtotime($this->input->post('fund_relase_date')[$i])),
									'fund_relase_document' => $fund_relase_data,

									// NEW: FUND DEMAND FIELDS
									'fund_demand_amount'    => $this->input->post('fund_demand_amount')[$i],
									'fund_demand_date'      => date("Y-m-d", strtotime($this->input->post('fund_demand_date')[$i])),
									'fund_demand_document'  => $fund_demand_data,
								);
							}
						}

						if (!empty($fund_relase_mapping_data)) {
							$this->CommonMdl->insertinBatch($fund_relase_mapping_data, 'tbl_project_agency_fund_relase');
						}
					}
					//===================== end Fund Relase section =======================


					//======================= Start Project Design & Drawing Section ============================
					if (!empty($this->input->post('design_drawing_title'))) {
						$design_drawing_data_array = [];
						$titleArray = $this->input->post('design_drawing_title');

						if (!is_countable($titleArray)) {
							$titleArray = $titleArray !== null ? [$titleArray] : [];
						}

						for ($i = 0; $i < count($titleArray); $i++) {

							// Handle file upload
							if (isset($_FILES['design_drawing_document']['name'][$i]) && $_FILES['design_drawing_document']['name'][$i] != '') {
								$_FILES['design_drawing_file_single']['name']     = $_FILES['design_drawing_document']['name'][$i];
								$_FILES['design_drawing_file_single']['type']     = $_FILES['design_drawing_document']['type'][$i];
								$_FILES['design_drawing_file_single']['tmp_name'] = $_FILES['design_drawing_document']['tmp_name'][$i];
								$_FILES['design_drawing_file_single']['error']    = $_FILES['design_drawing_document']['error'][$i];
								$_FILES['design_drawing_file_single']['size']     = $_FILES['design_drawing_document']['size'][$i];

								$file_name = '';
								$this->upload->initialize(set_upload_options(LOCATION_DOCUMENT));

								if ($this->upload->do_upload('design_drawing_file_single')) {
									$uploaded = $this->upload->data();
									$file_name = $uploaded['file_name'];
								} else {
									$file_name = '';
								}
							} else {
								$file_name = $this->input->post('existing_design_drawing_document')[$i] ?? '';
							}

							// Build row data if file or other inputs exist
							if (!empty($titleArray[$i]) || !empty($file_name)) {
								$design_drawing_data_array[] = array(
									'project_id'             => decrypt($this->input->post('project_id')),
									'design_drawing_title'   => $this->input->post('design_drawing_title')[$i],
									'design_drawing_remark'  => $this->input->post('design_drawing_remark')[$i],
									'design_drawing_status'  => $this->input->post('design_drawing_status')[$i],
									'design_drawing_document' => $file_name,
									'is_deleted'             => 1,
									'created_on'             => date("Y-m-d H:i:s"),
									'updated_on'             => date("Y-m-d H:i:s"),
									'created_by'             => $this->session->userdata('cv_user_id'),
									'updated_by'             => $this->session->userdata('cv_user_id'),
								);
							}
						}

						// Insert data in batch
						if (!empty($design_drawing_data_array)) {
							$this->CommonMdl->insertinBatch($design_drawing_data_array, 'tbl_project_design_drawing');
						}
					}
					//======================= End Project Design & Drawing Section ============================

					//=========================Start Project Document section ==================
					$titles = $this->input->post('documents_title') ?: [];
					foreach ($titles as $i => $title) {
						$title = trim($title);
						if ($title === '') {
							continue; // skip empty titles
						}

						// Handle single file upload
						$document_name_data = '';
						if (!empty($_FILES['document_name']['name'][$i])) {
							// Copy file entry into a new single index
							$_FILES['single']['name']     = $_FILES['document_name']['name'][$i];
							$_FILES['single']['type']     = $_FILES['document_name']['type'][$i];
							$_FILES['single']['tmp_name'] = $_FILES['document_name']['tmp_name'][$i];
							$_FILES['single']['error']    = $_FILES['document_name']['error'][$i];
							$_FILES['single']['size']     = $_FILES['document_name']['size'][$i];


							$this->upload->initialize(set_upload_options(LOCATION_DOCUMENT));
							if ($this->upload->do_upload('single')) {
								$fileName = $this->upload->data();
								$document_name_data =  $fileName['file_name'];
								//$document_name_data = $this->upload->data('file_name');
							} else {
								$error = $this->upload->display_errors('', '');
								echo 'Upload error: ' . $error;
							}
						}

						// Only include if something has been uploaded or title exists
						if ($title !== '' || $document_name_data !== '') {
							$project_document_data_array[] = [
								'project_id'      => decrypt($this->input->post('project_id')),
								'created_on'      => date("Y-m-d H:i:s"),
								'updated_on'      => date("Y-m-d H:i:s"),
								'created_by'      => $this->session->userdata('cv_user_id'),
								'updated_by'      => $this->session->userdata('cv_user_id'),
								'documents_title' => $title,
								'document_name'   => $document_name_data,
							];
						}
					}

					if (!empty($project_document_data_array)) {
						$this->CommonMdl->insertinBatch($project_document_data_array, 'tbl_project_documents');
					}
					//==================================  end Project Document section===============================

					//=================================== Start Project Profile Photo section ================================

					if (isset($_FILES['project_profile_photo_name']) && !empty($_FILES['project_profile_photo_name']['name'])) {
						$project_profile_photo_name = '';
						$this->upload->initialize(set_upload_options(LOCATION_DOCUMENT));
						if ($this->upload->do_upload('project_profile_photo_name')) {
							$project_profile_photo_name = $this->upload->data();
						}
						$project_profile_photo_data_array[] = array(
							'project_id' => decrypt($this->input->post('project_id')),
							'updated_on' => date("Y-m-d H:i:s"),
							'created_on' => date("Y-m-d H:i:s"),
							'created_by' => $this->session->userdata('cv_user_id'),
							'updated_by' => $this->session->userdata('cv_user_id'),
							'photo_path' => isset($project_profile_photo_name['file_name']) ? $project_profile_photo_name['file_name'] : '',
						);

						if (!empty($project_profile_photo_data_array)) {
							$this->CommonMdl->insertinBatch($project_profile_photo_data_array, 'tbl_project_profile_photos');
						}
					}



					//==================================  end Project Profile Photo section===============================


					//=================================== Start Project Photo section ================================


					if (isset($_FILES['photo_name_web']) && !empty($_FILES['photo_name_web']['name'])) {

						$photo_name = '';
						$this->upload->initialize(set_upload_options(LOCATION_DOCUMENT));

						if ($this->upload->do_upload('photo_name_web')) {

							// CI upload data array (keep this as-is so rest of your code still works)
							$photo_name = $this->upload->data();

							// ---- WebP creation starts here ----

							// Full path of uploaded file, e.g. /var/www/html/uploads/image.jpg
							$sourcePath = $photo_name['full_path'];

							// Directory where file is stored, e.g. /var/www/html/uploads/
							$fileDir    = $photo_name['file_path'];

							// Extension with dot, e.g. ".jpg"
							$fileExt    = strtolower($photo_name['file_ext']);

							// Filename without extension, CI already gives this
							$baseName   = $photo_name['raw_name']; // e.g. "image"

							// WebP file name + full path
							$webpName   = $baseName . '.webp';
							$webpPath   = $fileDir . $webpName;

							$img = null;

							// Create GD image resource based on original type
							if ($fileExt === '.jpg' || $fileExt === '.jpeg' || $fileExt === '.JPG' || $fileExt === '.JPEG') {

								$img = @imagecreatefromjpeg($sourcePath);
							} elseif ($fileExt === '.png' || $fileExt === '.PNG') {
								$img = @imagecreatefrompng($sourcePath);
								if ($img) {
									if (function_exists('imagepalettetotruecolor')) {
										@imagepalettetotruecolor($img); // avoid palette issues
									}
									imagealphablending($img, true);
									imagesavealpha($img, true);
								}
							} elseif ($fileExt === '.gif' || $fileExt === '.GIF') {
								$img = @imagecreatefromgif($sourcePath);
							}

							if ($img && function_exists('imagewebp')) {
								// Quality 0–100 (80 is usually a good balance)
								$ok = @imagewebp($img, $webpPath, 50);
								imagedestroy($img);

								if (!$ok) {
									log_message('error', 'WebP creation failed for: ' . $webpPath);
								} else {
									// Attach webp info into upload data so you can use it later if needed
									$photo_name['webp_file_name'] = $webpName;
									$photo_name['webp_full_path'] = $webpPath;
								}
							} else {
								log_message('error', 'WebP generation failed: image resource missing or imagewebp() not available.');
							}
						} else {
							log_message('error', 'Upload error for photo_name_gallery: ' . $this->upload->display_errors('', ''));
						}
					}



					if (isset($_FILES['photo_name_camera']) && !empty($_FILES['photo_name_camera']['name'])) {

						$photo_name = '';
						$this->upload->initialize(set_upload_options(LOCATION_DOCUMENT));

						if ($this->upload->do_upload('photo_name_camera')) {

							$photo_name = $this->upload->data();

							$sourcePath = $photo_name['full_path'];
							$fileDir    = $photo_name['file_path'];
							$fileExt    = strtolower($photo_name['file_ext']);
							$baseName   = $photo_name['raw_name'];

							$webpName   = $baseName . '.webp';
							$webpPath   = $fileDir . $webpName;

							$img = null;
							if ($fileExt === '.jpg' || $fileExt === '.jpeg' || $fileExt === '.JPG' || $fileExt === '.JPEG') {

								$img = @imagecreatefromjpeg($sourcePath);
							} elseif ($fileExt === '.png') {
								$img = @imagecreatefrompng($sourcePath);
								if ($img) {
									if (function_exists('imagepalettetotruecolor')) @imagepalettetotruecolor($img);
									imagealphablending($img, true);
									imagesavealpha($img, true);
								}
							} elseif ($fileExt === '.gif') $img = @imagecreatefromgif($sourcePath);

							if ($img && function_exists('imagewebp')) {

								if (@imagewebp($img, $webpPath, 50)) {

									$photo_name['file_name']      = $webpName;
									$photo_name['full_path']      = $webpPath;
									$photo_name['file_ext']       = '.webp';
									$photo_name['webp_created']   = true;
								} else log_message('error', "WebP conversion failed: $webpPath");

								imagedestroy($img);
							} else log_message('error', 'WebP conversion failed — No resource or imagewebp() missing.');
						} else log_message('error', 'Upload Failed: ' . $this->upload->display_errors('', ''));
					}




					if (!empty($this->input->post('photo_title')) && isset($photo_name['file_name']) && !empty($photo_name['file_name'])) {
						$project_photo_data_array[] = array(
							'project_id' => decrypt($this->input->post('project_id')),
							'updated_on' => date("Y-m-d H:i:s"),
							'created_on' => date("Y-m-d H:i:s"),
							'created_by' => $this->session->userdata('cv_user_id'),
							'updated_by' => $this->session->userdata('cv_user_id'),
							'photo_title' => @$this->input->post('photo_title'),
							'photo_latitude' => $this->input->post('photo_latitude'),
							'photo_longitude' => @$this->input->post('photo_longitude'),
							'photo_name' => isset($photo_name['file_name']) ? $photo_name['file_name'] : '',
						);
					}
					if (!empty($project_photo_data_array)) {
						$this->CommonMdl->insertinBatch($project_photo_data_array, 'tbl_project_photo');
					}



					$contact_user_officer_id = $this->input->post('contact_user_officer_id');
					$contact_user_officer_type = $this->input->post('contact_user_officer_type');
					$contact_user_designation = $this->input->post('contact_user_designation');
					$contact_user_name = $this->input->post('contact_user_name');
					$contact_user_agency = $this->input->post('contact_user_agency');
					$contact_user_email = $this->input->post('contact_user_email');
					$contact_user_mobile = $this->input->post('contact_user_mobile');

					$project_id = decrypt($this->input->post('project_id'));
					$user_id = $this->session->userdata('cv_user_id');

					$num_records = count($contact_user_officer_type);

					for ($i = 0; $i < $num_records; $i++) {

						if (!empty($contact_user_officer_type[$i]) && !empty($contact_user_designation[$i])) {
							$dataContractUser = [
								'contact_user_officer_type' => $contact_user_officer_type[$i],
								'contact_user_designation' => $contact_user_designation[$i],
								'contact_user_name' => $contact_user_name[$i],
								'contact_user_agency' => $contact_user_agency[$i],
								'contact_user_email' => $contact_user_email[$i],
								'contact_user_mobile' => $contact_user_mobile[$i],
								'project_id' => $project_id,
							];

							if (!empty($contact_user_officer_id[$i])) {

								$dataContractUser['updated_on'] = date("Y-m-d H:i:s");
								$dataContractUser['updated_by'] = $user_id;
								$rowUpdateId = $contact_user_officer_id[$i];

								$this->CommonMdl->updateData($dataContractUser, ['id' => $rowUpdateId], 'tbl_project_contact_user');
							} else {

								$dataContractUser['created_on'] = date("Y-m-d H:i:s");
								$dataContractUser['created_by'] = $user_id;

								$this->CommonMdl->insertRow($dataContractUser, 'tbl_project_contact_user');
							}
						}
					}

					//=============================  END Project Contact Details ========================


					if (!empty($this->input->post('location_name'))) {
						$location_mapping_data = [];

						$locationNames = $this->input->post('location_name');

						if (!is_countable($locationNames)) {
							// convert or default
							$locationNames = $locationNames !== null
								? [$locationNames]
								: [];
						}

						for ($i = 0; $i < count($locationNames); $i++) {

							if (isset($_FILES['location_data']['name'][$i]) && $_FILES['location_data']['name'][$i] != '') {
								// Re-structure the $_FILES array for the specific file
								$_FILES['location_document_single']['name']     = $_FILES['location_data']['name'][$i];
								$_FILES['location_document_single']['type']     = $_FILES['location_data']['type'][$i];
								$_FILES['location_document_single']['tmp_name'] = $_FILES['location_data']['tmp_name'][$i];
								$_FILES['location_document_single']['error']    = $_FILES['location_data']['error'][$i];
								$_FILES['location_document_single']['size']     = $_FILES['location_data']['size'][$i];
								$location_data = '';
								//print_r($_FILES['location_document_single']);
								$this->upload->initialize(set_upload_options(LOCATION_DOCUMENT));
								if ($this->upload->do_upload('location_document_single')) {
									$fileName = $this->upload->data();
									$location_data =  $fileName['file_name'];
									$filename = $fileName['file_name'];
									$filepath = $fileName['full_path'];
									$filetype = $fileName['file_type'];
									// Push file to Development Server By AVLOK
									// $resKMLUpload = $this->pushToDevServer($filepath, $filename, $filetype);
									// print_data($resKMLUpload);

								} else {
									// Handle upload error if needed
									$location_data = '';
								}
							} else {
								$location_data = $this->input->post('location_data')[$i] ?? '';
							}

							if (!empty($location_data)) {
								$location_mapping_data[] = array(
									'project_id' => decrypt($this->input->post('project_id')),
									'updated_on' => date("Y-m-d H:i:s"),
									'created_by' => $this->session->userdata('cv_user_id'),
									'updated_by' => $this->session->userdata('cv_user_id'),
									'name' => @$this->input->post('location_name')[$i],
									'location_upload_type' => @$this->input->post('location_upload_type')[$i],
									'location_file_type' => @$this->input->post('location_file_type')[$i],
									'location_data' => $location_data,
								);
							}
						}

						if (!empty($location_mapping_data)) {
							$this->CommonMdl->insertinBatch($location_mapping_data, 'tbl_project_location_mapping');
						}
					}
					//end location section


					$edit_id = $this->input->post('edit_id');

					$project_id = decrypt($this->input->post('project_id'));
					$user_id = $this->session->userdata('cv_user_id');

					## Srart Project dependencies record insert or delete here #####
					if (decrypt($this->input->post('project_id'))) {
						$project_dependency = $this->input->post('project_dependency');
						$this->CommonMdl->deleteRecord('tbl_project_dependencies', array('project_id' => decrypt($this->input->post('project_id'))));
						if ($project_dependency == 'yes') {
							$project_dependency_data = array();
							$project_dependency_ids = $this->input->post('project_dependency_ids');
							foreach ($project_dependency_ids as $key => $proId) {
								$project_dependency_data[] = array(
									'project_id' => decrypt($this->input->post('project_id')),
									'dependent_project_id' => $proId,
									'created_on' => date("Y-m-d H:i:s"),
									'created_by' => $this->session->userdata('cv_user_id')
								);
							}
							$this->CommonMdl->insertinBatch($project_dependency_data, 'tbl_project_dependencies');
						}
					}



					## add section wise documents data add start ------------------------------
					if (decrypt($this->input->post('project_id'))) {

						$this->CommonMdl->updateData(array('is_delete' => 1), array('project_id' => decrypt($this->input->post('project_id')), 'is_delete' => 0, 'tender_id' => 0), 'tbl_project_docs');
						$project_doc_data = [];
						$addNewKeyValArr = $this->input->post('add_new_key_val');
						if (!empty($addNewKeyValArr)) {
							foreach ($addNewKeyValArr as $val) {
								// Define suffix fields once
								$suffix_fields = [
									'tender_code',
									'radio_tender_published',
									'tender_published_date',
									'tender_closing_date',
									'radio_technical_evaluation',
									'technical_evaluation_date',
									'radio_financial_evaluation',
									'financial_evaluation_date',
									'radio_financial_sanction',
									'financial_sanction_date',
									'tender_financial_sanction_amount',
									'radio_tender_successful',
									'tender_reason'
								];
								$edit_id = $val;


								// Extract post values dynamically
								$tenderData = [];
								foreach ($suffix_fields as $field) {
									if ($field == 'radio_tender_published') {
										// echo "first->".$val;
										//echo $this->input->post("{$field}_$val");die;
										$tenderData[$field] = $this->input->post("{$field}_$val") ?? null;
									}
									$tenderData[$field] = $this->input->post("{$field}_$val") ?? null;
								}
								//print_data($tenderData);
								// Format dates safely
								$formatDate = fn($date) => !empty($date) ? date('Y-m-d', strtotime($date)) : null;

								// Build and insert tender record
								// if (in_array($tenderData['radio_tender_published'], [0, 1], true)) {
								// echo "Je]eee";print_data($tenderData);
								if (isset($tenderData['radio_tender_published']) && ($tenderData['radio_tender_published'] == 1)) {
									$tenderDataInsert = [
										'project_id' => $project_id,
										'updated_on' => date("Y-m-d H:i:s"),
										'created_by' => $user_id,
										'updated_by' => $user_id,
										'tender_published' => $tenderData['radio_tender_published'],
										'tender_code' => $tenderData['tender_code'],
										'tender_published_date' => $formatDate($tenderData['tender_published_date']),
										'tender_closing_date' => $formatDate($tenderData['tender_closing_date']),
										'technical_evaluation' => in_array($tenderData['radio_technical_evaluation'], ['0', '1']) ? (int)$tenderData['radio_technical_evaluation'] : null,
										'technical_evaluation_date' => $formatDate($tenderData['technical_evaluation_date']),
										'financial_evaluation' => in_array($tenderData['radio_financial_evaluation'], ['0', '1'], true) ? (int)$tenderData['radio_financial_evaluation'] : null,
										'financial_evaluation_date' => $formatDate($tenderData['financial_evaluation_date']),
										'financial_sanction' => in_array($tenderData['radio_financial_sanction'], ['0', '1'], true) ? (int)$tenderData['radio_financial_sanction'] : null,
										'financial_sanction_date' => $formatDate($tenderData['financial_sanction_date']),
										'tender_financial_sanction_amount' => $tenderData['tender_financial_sanction_amount'],
										'tender_successful' => is_numeric($tenderData['radio_tender_successful']) ? (int)$tenderData['radio_tender_successful'] : null,
										'tender_reason' => $tenderData['tender_reason'] ?? '',
									];


									if ($edit_id > 0) {
										$tender_id = $edit_id;
										//delete first and then insert
										$this->db->where('tender_id', $tender_id);
										$this->db->update('tbl_project_docs', ['is_delete' => 1]);
										$this->CommonMdl->updateData($tenderDataInsert, ['id' => $edit_id], 'tbl_project_add_new_call');
									} else {
										$this->db->insert('tbl_project_add_new_call', $tenderDataInsert);
										$tender_id = $this->db->insert_id();
									}
								}

								if ($tenderData['radio_tender_published'] == 0) {
									$this->CommonMdl->updateData(array('tender_published' => $tenderData['radio_tender_published']), array('project_id' => decrypt($this->input->post('project_id'))), 'tbl_project');
								}


								// Loop through document types to save
								foreach (['tender_published_doc_arr', 'financial_doc_arr'] as $docField) {
									$docs = $this->input->post("{$docField}_$val");
									if (!empty($docs) && !empty($tender_id)) {
										foreach ($docs as $doc) {
											$project_doc_data[] = [
												'project_id' => $project_id,
												'tender_id' => $tender_id,
												'doc_field_name' => $docField,
												'doc_field_value' => $doc,
												'created_on' => date("Y-m-d H:i:s"),
												'created_by' => $user_id
											];
										}
									}
								}
								// }
							}
							// Insert all docs in one go
							if (!empty($project_doc_data)) {
								$this->db->insert_batch('tbl_project_docs', $project_doc_data);
							}
						}

						$project_doc_data = array();

						$divisonal_committee_doc_arr = $this->input->post('divisonal_committee_doc_arr');
						if (!empty($divisonal_committee_doc_arr)) {
							foreach ($divisonal_committee_doc_arr as $key => $docVal) {
								$project_doc_data[] = array(
									'project_id' => decrypt($this->input->post('project_id')),
									'doc_field_name' => 'divisonal_committee_doc_arr',
									'doc_field_value' => $docVal,
									'created_on' => date("Y-m-d H:i:s"),
									'created_by' => $user_id
								);
							}
						}


						$cs_committee_doc_arr = $this->input->post('cs_committee_doc_arr');
						if (!empty($cs_committee_doc_arr)) {
							foreach ($cs_committee_doc_arr as $key => $docVal) {
								$project_doc_data[] = array(
									'project_id' => decrypt($this->input->post('project_id')),
									'doc_field_name' => 'cs_committee_doc_arr',
									'doc_field_value' => $docVal,
									'created_on' => date("Y-m-d H:i:s"),
									'created_by' => $user_id
								);
							}
						}

						$mantri_parishad_doc_arr = $this->input->post('mantri_parishad_doc_arr');
						if (!empty($mantri_parishad_doc_arr)) {
							foreach ($mantri_parishad_doc_arr as $key => $docVal) {
								$project_doc_data[] = array(
									'project_id' => decrypt($this->input->post('project_id')),
									'doc_field_name' => 'mantri_parishad_doc_arr',
									'doc_field_value' => $docVal,
									'created_on' => date("Y-m-d H:i:s"),
									'created_by' => $user_id
								);
							}
						}

						$sfc_efc_psc_doc_arr = $this->input->post('sfc_efc_psc_doc_arr');
						if (!empty($sfc_efc_psc_doc_arr)) {
							foreach ($sfc_efc_psc_doc_arr as $key => $docVal) {
								$project_doc_data[] = array(
									'project_id' => decrypt($this->input->post('project_id')),
									'doc_field_name' => 'sfc_efc_psc_doc_arr',
									'doc_field_value' => $docVal,
									'created_on' => date("Y-m-d H:i:s"),
									'created_by' => $user_id
								);
							}
						}

						$pro_detail_doc_arr = $this->input->post('pro_detail_doc_arr');
						if (!empty($pro_detail_doc_arr)) {
							foreach ($pro_detail_doc_arr as $key => $docVal) {
								$project_doc_data[] = array(
									'project_id' => decrypt($this->input->post('project_id')),
									'doc_field_name' => 'pro_detail_doc_arr',
									'doc_field_value' => $docVal,
									'created_on' => date("Y-m-d H:i:s"),
									'created_by' => $user_id
								);
							}
						}

						$technical_doc_arr = $this->input->post('technical_doc_arr');
						if (!empty($technical_doc_arr)) {
							foreach ($technical_doc_arr as $key => $docVal) {
								$project_doc_data[] = array(
									'project_id' => decrypt($this->input->post('project_id')),
									'doc_field_name' => 'technical_doc_arr',
									'doc_field_value' => $docVal,
									'created_on' => date("Y-m-d H:i:s"),
									'created_by' => $user_id
								);
							}
						}

						$administrative_doc_arr = $this->input->post('administrative_doc_arr');
						if (!empty($administrative_doc_arr)) {
							foreach ($administrative_doc_arr as $key => $docVal) {
								$project_doc_data[] = array(
									'project_id' => decrypt($this->input->post('project_id')),
									'doc_field_name' => 'administrative_doc_arr',
									'doc_field_value' => $docVal,
									'created_on' => date("Y-m-d H:i:s"),
									'created_by' => $user_id
								);
							}
						}
						$tender_published_doc_arr = $this->input->post('tender_published_doc_arr');
						if (!empty($tender_published_doc_arr)) {
							foreach ($tender_published_doc_arr as $key => $docVal) {
								$project_doc_data[] = array(
									'project_id' => decrypt($this->input->post('project_id')),
									'doc_field_name' => 'tender_published_doc_arr',
									'doc_field_value' => $docVal,
									'created_on' => date("Y-m-d H:i:s"),
									'created_by' => $user_id
								);
							}
						}
						$financial_doc_arr = $this->input->post('financial_doc_arr');
						if (!empty($financial_doc_arr)) {
							foreach ($financial_doc_arr as $key => $docVal) {
								$project_doc_data[] = array(
									'project_id' => decrypt($this->input->post('project_id')),
									'doc_field_name' => 'financial_doc_arr',
									'doc_field_value' => $docVal,
									'created_on' => date("Y-m-d H:i:s"),
									'created_by' => $user_id
								);
							}
						}
						$vendor_doc_arr = $this->input->post('vendor_doc_arr');
						if (!empty($vendor_doc_arr)) {
							foreach ($vendor_doc_arr as $key => $docVal) {
								$project_doc_data[] = array(
									'project_id' => decrypt($this->input->post('project_id')),
									'doc_field_name' => 'vendor_doc_arr',
									'doc_field_value' => $docVal,
									'created_on' => date("Y-m-d H:i:s"),
									'created_by' => $user_id
								);
							}
						}
						$agreement_doc_arr = $this->input->post('agreement_doc_arr');
						if (!empty($agreement_doc_arr)) {
							foreach ($agreement_doc_arr as $key => $docVal) {
								$project_doc_data[] = array(
									'project_id' => decrypt($this->input->post('project_id')),
									'doc_field_name' => 'agreement_doc_arr',
									'doc_field_value' => $docVal,
									'created_on' => date("Y-m-d H:i:s"),
									'created_by' => $user_id
								);
							}
						}
						$work_order_doc_arr = $this->input->post('work_order_doc_arr');
						if (!empty($work_order_doc_arr)) {
							foreach ($work_order_doc_arr as $key => $docVal) {
								$project_doc_data[] = array(
									'project_id' => decrypt($this->input->post('project_id')),
									'doc_field_name' => 'work_order_doc_arr',
									'doc_field_value' => $docVal,
									'created_on' => date("Y-m-d H:i:s"),
									'created_by' => $user_id
								);
							}
						}

						$implementation_start_doc_arr = $this->input->post('implementation_start_doc_arr');
						if (!empty($implementation_start_doc_arr)) {
							foreach ($implementation_start_doc_arr as $key => $docVal) {
								$project_doc_data[] = array(
									'project_id' => decrypt($this->input->post('project_id')),
									'doc_field_name' => 'implementation_start_doc_arr',
									'doc_field_value' => $docVal,
									'created_on' => date("Y-m-d H:i:s"),
									'created_by' => $user_id
								);
							}
						}


						if (!empty($project_doc_data)) {
							$this->CommonMdl->insertinBatch($project_doc_data, 'tbl_project_docs');
						}
						## add section wise documents data add end ------------------------------
					}

					if ($response1 && $response2) {
						// Start Insert User activities in user audit log table
						$action_count = 0;
						$user_audit_log_action = '';



						if ((isset($existing_project->project_title) && isset($data['project_title']) && $existing_project->project_title != $data['project_title']) ||
							(strtotime($existing_project->project_start_date ?? '') != strtotime($data['project_start_date'] ?? '')) ||
							(strtotime($existing_project->project_completion_date ?? '') != strtotime($data['project_completion_date'] ?? '')) ||
							(isset($existing_project->project_budget_cost) && isset($data['project_budget_cost']) && $existing_project->project_budget_cost != $data['project_budget_cost']) ||
							(isset($existing_project->contract_amount) && isset($data['contract_amount']) && $existing_project->contract_amount != $data['contract_amount']) ||
							(isset($existing_project->is_critical_project) && isset($data['is_critical_project']) && $existing_project->is_critical_project != $data['is_critical_project']) ||
							(isset($existing_project->project_status) && isset($data['project_status']) && $existing_project->project_status != $data['project_status'])
						) {


							$break = '';
							$user_audit_log_action = '';
							$action_count = 0;

							if (isset($existing_project->project_title, $data['project_title']) && $existing_project->project_title != $data['project_title']) {
								$user_audit_log_action .= $break . 'Name from ' . $existing_project->project_title . ' to ' . $data['project_title'] . ' ';
								$break = 'and ';
								$action_count++;
							}

							if (!empty($existing_project->project_start_date) && !empty($data['project_start_date']) && strtotime($existing_project->project_start_date) != strtotime($data['project_start_date'])) {
								$user_audit_log_action .= $break . 'Start Date from ' . date('d-m-Y', strtotime($existing_project->project_start_date)) . ' to ' . date('d-m-Y', strtotime($data['project_start_date'])) . ' ';
								$break = 'and ';
								$action_count++;
							}

							if (!empty($existing_project->project_completion_date) && !empty($data['project_completion_date']) && strtotime($existing_project->project_completion_date) != strtotime($data['project_completion_date'])) {
								$user_audit_log_action .= $break . 'End Date from ' . date('d-m-Y', strtotime($existing_project->project_completion_date)) . ' to ' . date('d-m-Y', strtotime($data['project_completion_date'])) . ' ';
								$break = 'and ';
								$action_count++;
							}

							if (isset($existing_project->project_budget_cost, $data['project_budget_cost']) && $existing_project->project_budget_cost != $data['project_budget_cost']) {
								$user_audit_log_action .= $break . 'Sanctioned cost from ' . $existing_project->project_budget_cost . ' to ' . $data['project_budget_cost'] . ' ';
								$break = 'and ';
								$action_count++;
							}

							if (isset($existing_project->contract_amount, $data['contract_amount']) && $existing_project->contract_amount != $data['contract_amount']) {
								$user_audit_log_action .= $break . 'Contract amount from ' . $existing_project->contract_amount . ' to ' . $data['contract_amount'] . ' ';
								$break = 'and ';
								$action_count++;
							}
							if (isset($existing_project->is_critical_project, $data['is_critical_project']) && $existing_project->is_critical_project != $data['is_critical_project']) {
								$user_audit_log_action .= $break . 'Project IS Critical Change FROM ' . $existing_project->is_critical_project . ' to ' . $data['is_critical_project'] . ' ';
								$break = 'and ';
								$action_count++;
							}

							if (isset($existing_project->project_status, $data['project_status']) && $existing_project->project_status != $data['project_status']) {
								$user_audit_log_action .= $break . 'Status from ' . (($existing_project->project_status == 1) ? 'Active' : 'Inactive') . ' to ' . (($data['project_status'] == 1) ? 'Active' : 'Inactive') . ' ';
								$break = 'and ';
								$action_count++;
							}

							$audit_log_msg = 'You have updated the ' . $user_audit_log_action . ' in the project ' . ($data['project_title'] ?? 'N/A') . '.';

							if ($action_count < 2) {
								$audit_log_msg = str_replace("fields", "", $audit_log_msg);
							}

							$user_audit_log_data = array(
								'action_on' => 'Project',
								'action_type' => 'update',
								'action' => $audit_log_msg,
								'description' => json_encode($existing_project),
							);

							add_user_audit_log($user_audit_log_data);
						}



						$message = 'Project has been updated successfully.';
						$res = json_encode(['error' => 0, 'row_no' => 0, 'message' => $message]);
						echo $res;
						exit;
					} else {
						$message = 'Something Went Wrong';
						$res = json_encode(['error' => 1, 'row_no' => 0, 'message' => $message]);
						echo $res;
						exit;
					}
				} else {
					$message = 'Something Went Wrong';
					$res = json_encode(['error' => 1, 'row_no' => 0, 'message' => $message]);
					echo $res;
					exit;
				}
			} else {

				$last_insert_id =  $this->CommonMdl->insertRow($data, 'tbl_project');

				$this->projectAddStages($last_insert_id);



				//======================Other Dependency Add===========================
				if (!empty($last_insert_id)) {
					$dataProjectDependency['project_id'] = $last_insert_id;
					$dataProjectDependency['dependent_project_id'] = $last_insert_id;
					$dataProjectDependency['created_on'] = date("Y-m-d H:i:s");
					$dataProjectDependency['created_by'] = $this->session->userdata('cv_user_id');
					$this->CommonMdl->insertRow($dataProjectDependency, 'tbl_project_dependencies');
				}


				if (!empty($last_insert_id)) {
					$dataInputRemark['project_id'] = $last_insert_id;
					$inputRemarkId =  $this->CommonMdl->insertRow($dataInputRemark, 'tbl_project_input_wise_remark');
				}

				//add new call tender secition start here
				$project_doc_data = [];
				$addNewKeyValArr = $this->input->post('add_new_key_val');
				$user_id = $this->session->userdata('cv_user_id');

				if (!empty($addNewKeyValArr)) {
					foreach ($addNewKeyValArr as $val) {
						// Define suffix fields once
						$suffix_fields = [
							'radio_tender_published',
							'tender_published_date',
							'tender_closing_date',
							'radio_technical_evaluation',
							'technical_evaluation_date',
							'radio_financial_evaluation',
							'financial_evaluation_date',
							'radio_financial_sanction',
							'financial_sanction_date',
							'radio_tender_successful',
							'tender_reason'
						];

						// Extract post values dynamically
						$tenderData = [];
						foreach ($suffix_fields as $field) {
							$tenderData[$field] = $this->input->post("{$field}_$val") ?? null;
						}

						// Format dates safely
						$formatDate = fn($date) => !empty($date) ? date('Y-m-d', strtotime($date)) : null;

						// Build and insert tender record
						if (isset($tenderData['radio_tender_published']) && $tenderData['radio_tender_published'] == 1) {

							$tenderData = [
								'project_id' => $last_insert_id,
								'updated_on' => date("Y-m-d H:i:s"),
								'created_by' => $user_id,
								'updated_by' => $user_id,
								'tender_published' => $tenderData['radio_tender_published'] ?? 'NULL',
								'tender_published_date' => $formatDate($tenderData['tender_published_date']),
								'tender_closing_date' => $formatDate($tenderData['tender_closing_date']),
								'technical_evaluation' => in_array($tenderData['radio_technical_evaluation'], ['0', '1'], true) ? (int)$tenderData['radio_technical_evaluation'] : null,
								'technical_evaluation_date' => $formatDate($tenderData['technical_evaluation_date']),
								'financial_evaluation' => in_array($tenderData['radio_financial_evaluation'], ['0', '1'], true) ? (int)$tenderData['radio_financial_evaluation'] : null,
								'financial_evaluation_date' => $formatDate($tenderData['financial_evaluation_date']),
								'financial_sanction' => in_array($tenderData['radio_financial_sanction'], ['0', '1'], true) ? (int)$tenderData['radio_financial_sanction'] : null,
								'financial_sanction_date' => $formatDate($tenderData['financial_sanction_date']),
								'tender_successful' => is_numeric($tenderData['radio_tender_successful']) ? (int)$tenderData['radio_tender_successful'] : null,
								'tender_reason' => $tenderData['tender_reason'] ?? '',
							];

							$this->db->insert('tbl_project_add_new_call', $tenderData);
							$tender_id = $this->db->insert_id();

							// Loop through document types to save
							foreach (['tender_published_doc_arr', 'financial_doc_arr'] as $docField) {
								$docs = $this->input->post("{$docField}_$val");
								if (!empty($docs)) {
									foreach ($docs as $doc) {
										$project_doc_data[] = [
											'project_id' => $last_insert_id,
											'tender_id' => $tender_id,
											'doc_field_name' => $docField,
											'doc_field_value' => $doc,
											'created_on' => date("Y-m-d H:i:s"),
											'created_by' => $user_id
										];
									}
								}
							}
						}
					}
					// Insert all docs in one go
					if (!empty($project_doc_data)) {
						$this->db->insert_batch('tbl_project_docs', $project_doc_data);
					}
				}
				//end add new call tender secition here

				## Srart Project dependencies record insert here #####
				if ($last_insert_id) {
					$project_dependency = $this->input->post('project_dependency');
					if ($project_dependency == 'yes') {
						$project_dependency_data = array();
						$project_dependency_ids = $this->input->post('project_dependency_ids');
						foreach ($project_dependency_ids as $key => $proId) {
							$project_dependency_data[] = array(
								'project_id' => $last_insert_id,
								'dependent_project_id' => $proId,
								'created_on' => date("Y-m-d H:i:s"),
								'created_by' => $this->session->userdata('cv_user_id')
							);
						}

						$this->CommonMdl->insertinBatch($project_dependency_data, 'tbl_project_dependencies');
					}

					
				}

				## End Project dependencies record insert here #####
				$project_agency_data = array();
				$agencies = $this->input->post('agency_id');
				if (!empty($agencies) && !in_array(207, $agencies)) {
					array_push($agencies, 207);
				}
				if (!empty($agencies) && !in_array(222, $agencies)) {
					array_push($agencies, 222);
				}


				foreach ($agencies as $key => $value) {
					$project_agency_data[] = array(
						'project_id' => $last_insert_id,
						'agency_id' => $value
					);
				}
				//print_data($project_agency_data);
				// AUTO ASSIGN THIS PROJECT TO ALL USERS OF EACH AGENCY ADDED IN THIS PROJECT ON 25-06-2025
				$usersIDS = array();
				$userProjectArray = array();
				if (!empty($agencies)) {
					foreach ($agencies as $key => $agency) {
						$userList =  $this->CommonMdl->getResult('tbl_user', $clms = 'user_id', array('user_type' => 'cv', 'user_delete_status' => 'no', 'agency_id' => $agency, 'auto_update_projects' => 1), array('col_name' => 'user_id', 'order' => 'desc'));
						if (!empty($userList) && count($userList) > 0) {
							foreach ($userList as $ukey => $userData) {
								array_push($usersIDS, $userData->user_id);
							}
						}
					}
				}
				if (!empty($usersIDS)) {
					$usersIDS = array_unique($usersIDS);
					// array_push($userProjectArray,['user_id'=>1,'project_id'=>$last_insert_id]);
					foreach ($usersIDS as $uikey => $uId) {
						array_push($userProjectArray, ['user_id' => $uId, 'project_id' => $last_insert_id]);
					}
					if (!empty($userProjectArray) && count($userProjectArray) > 0) {
						$this->CommonMdl->insertinBatch($userProjectArray, 'tbl_user_project');
					}
				}
				// AUTO ASSIGN THIS PROJECT TO ALL USERS OF EACH AGENCY ADDED IN THIS PROJECT ON 25-06-2025





				$response = $this->CommonMdl->insertinBatch($project_agency_data, 'tbl_project_agency');
				## add section wise documents data add start ------------------------------
				$project_doc_data = array();
				$cs_committee_doc_arr = $this->input->post('cs_committee_doc_arr');
				if (!empty($cs_committee_doc_arr)) {
					foreach ($cs_committee_doc_arr as $key => $docVal) {
						$project_doc_data[] = array(
							'project_id' => $last_insert_id,
							'doc_field_name' => 'cs_committee_doc_arr',
							'doc_field_value' => $docVal,
							'created_on' => date("Y-m-d H:i:s"),
							'created_by' => $user_id
						);
					}
				}

				$mantri_parishad_doc_arr = $this->input->post('mantri_parishad_doc_arr');
				if (!empty($mantri_parishad_doc_arr)) {
					foreach ($mantri_parishad_doc_arr as $key => $docVal) {
						$project_doc_data[] = array(
							'project_id' => $last_insert_id,
							'doc_field_name' => 'mantri_parishad_doc_arr',
							'doc_field_value' => $docVal,
							'created_on' => date("Y-m-d H:i:s"),
							'created_by' => $user_id
						);
					}
				}
				$sfc_efc_psc_doc_arr = $this->input->post('sfc_efc_psc_doc_arr');
				if (!empty($sfc_efc_psc_doc_arr)) {
					foreach ($sfc_efc_psc_doc_arr as $key => $docVal) {
						$project_doc_data[] = array(
							'project_id' => decrypt($this->input->post('project_id')),
							'doc_field_name' => 'sfc_efc_psc_doc_arr',
							'doc_field_value' => $docVal,
							'created_on' => date("Y-m-d H:i:s"),
							'created_by' => $user_id
						);
					}
				}

				$pro_detail_doc_arr = $this->input->post('pro_detail_doc_arr');
				if (!empty($pro_detail_doc_arr)) {
					foreach ($pro_detail_doc_arr as $key => $docVal) {
						$project_doc_data[] = array(
							'project_id' => $last_insert_id,
							'doc_field_name' => 'pro_detail_doc_arr',
							'doc_field_value' => $docVal,
							'created_on' => date("Y-m-d H:i:s"),
							'created_by' => $user_id
						);
					}
				}
				$technical_doc_arr = $this->input->post('technical_doc_arr');
				if (!empty($technical_doc_arr)) {
					foreach ($technical_doc_arr as $key => $docVal) {
						$project_doc_data[] = array(
							'project_id' => $last_insert_id,
							'doc_field_name' => 'technical_doc_arr',
							'doc_field_value' => $docVal,
							'created_on' => date("Y-m-d H:i:s"),
							'created_by' => $user_id
						);
					}
				}
				$administrative_doc_arr = $this->input->post('administrative_doc_arr');
				if (!empty($administrative_doc_arr)) {
					foreach ($administrative_doc_arr as $key => $docVal) {
						$project_doc_data[] = array(
							'project_id' => $last_insert_id,
							'doc_field_name' => 'administrative_doc_arr',
							'doc_field_value' => $docVal,
							'created_on' => date("Y-m-d H:i:s"),
							'created_by' => $user_id
						);
					}
				}
				$tender_published_doc_arr = $this->input->post('tender_published_doc_arr');
				if (!empty($tender_published_doc_arr)) {
					foreach ($tender_published_doc_arr as $key => $docVal) {
						$project_doc_data[] = array(
							'project_id' => $last_insert_id,
							'doc_field_name' => 'tender_published_doc_arr',
							'doc_field_value' => $docVal,
							'created_on' => date("Y-m-d H:i:s"),
							'created_by' => $user_id
						);
					}
				}
				$financial_doc_arr = $this->input->post('financial_doc_arr');
				if (!empty($financial_doc_arr)) {
					foreach ($financial_doc_arr as $key => $docVal) {
						$project_doc_data[] = array(
							'project_id' => $last_insert_id,
							'doc_field_name' => 'financial_doc_arr',
							'doc_field_value' => $docVal,
							'created_on' => date("Y-m-d H:i:s"),
							'created_by' => $user_id
						);
					}
				}
				$vendor_doc_arr = $this->input->post('vendor_doc_arr');
				if (!empty($vendor_doc_arr)) {
					foreach ($vendor_doc_arr as $key => $docVal) {
						$project_doc_data[] = array(
							'project_id' => $last_insert_id,
							'doc_field_name' => 'vendor_doc_arr',
							'doc_field_value' => $docVal,
							'created_on' => date("Y-m-d H:i:s"),
							'created_by' => $user_id
						);
					}
				}
				$agreement_doc_arr = $this->input->post('agreement_doc_arr');
				if (!empty($agreement_doc_arr)) {
					foreach ($agreement_doc_arr as $key => $docVal) {
						$project_doc_data[] = array(
							'project_id' => $this->input->post('project_id'),
							'doc_field_name' => 'agreement_doc_arr',
							'doc_field_value' => $docVal,
							'created_on' => date("Y-m-d H:i:s"),
							'created_by' => $user_id
						);
					}
				}
				$work_order_doc_arr = $this->input->post('work_order_doc_arr');
				if (!empty($work_order_doc_arr)) {
					foreach ($work_order_doc_arr as $key => $docVal) {
						$project_doc_data[] = array(
							'project_id' => $last_insert_id,
							'doc_field_name' => 'work_order_doc_arr',
							'doc_field_value' => $docVal,
							'created_on' => date("Y-m-d H:i:s"),
							'created_by' => $user_id
						);
					}
				}
				if (!empty($project_doc_data)) {
					$this->CommonMdl->insertinBatch($project_doc_data, 'tbl_project_docs');
				}
				## add section wise documents data add end ------------------------------

				//location section
				if (!empty($this->input->post('location_name'))) {
					$location_mapping_data = [];
					for ($i = 0; $i < count($this->input->post('location_name')); $i++) {
						if (trim($this->input->post('location_name')[$i]) != '') {
							$location_mapping_data[] = array(
								'project_id' => $last_insert_id,
								'updated_on' => date("Y-m-d H:i:s"),
								'created_by' => $this->session->userdata('cv_user_id'),
								'updated_by' => $this->session->userdata('cv_user_id'),
								'name' => @$this->input->post('location_name')[$i],
								'lat' => @$this->input->post('location_lat')[$i],
								'lng' => @$this->input->post('location_lng')[$i],
							);
						}
					}
					if (!empty($location_mapping_data)) {
						$this->CommonMdl->insertinBatch($location_mapping_data, 'tbl_project_location_mapping');
					}
				}
				//end location section

				if ($response) {
					### Manage donar agency data here start -----------------------
					$donor_agency_mapping_data = array();
					if (!empty($this->input->post('donar_agency_id'))) {
						for ($i = 0; $i < count($this->input->post('donar_agency_id')); $i++) {
							$donor_agency_mapping_data[] = array(
								'project_id' => $last_insert_id,
								'updated_on' => date("Y-m-d H:i:s"),
								'created_by' => $this->session->userdata('cv_user_id'),
								'updated_by' => $this->session->userdata('cv_user_id'),
								'agency_id' => @$this->input->post('donar_agency_id')[$i],
								'donar_amount_donated' => @$this->input->post('donar_amount_donated')[$i],
								'donar_amount_utilised' => @$this->input->post('donar_amount_utilised')[$i]
							);
						}
						if (!empty($donor_agency_mapping_data)) {
							$responseDonor = $this->CommonMdl->insertinBatch($donor_agency_mapping_data, 'tbl_project_donar_agency_mapping');
						}
					}


					### Manage donar agency data here end -----------------------

					## Project assigne to admin users-----------------------------
					// $adminUsersql = "SELECT tbl_user.user_id FROM tbl_user JOIN tbl_user_privilege on tbl_user_privilege.user_id=tbl_user.user_id
					// 		WHERE tbl_user.user_status=1 AND tbl_user_privilege.tts_admin=1";
					$adminUsersql = "SELECT tbl_user.user_id FROM tbl_user WHERE tbl_user.user_status = 1 AND tbl_user.show_all_pro = 1";
					$adminUserList = $this->CommonMdl->rawQueryObj($adminUsersql);
					if (!empty($adminUserList)) {
						foreach ($adminUserList as $userVal) {
							$this->CommonMdl->insertRow(array('project_id' => $last_insert_id, 'user_id' => $userVal->user_id), 'tbl_user_project');
						}
					}

					// Start Insert User activities in user audit log table
					$user_audit_log_data = array(
						'action_on' => 'Project',
						'action_type' => 'create',
						'action' => 'You have added new Project ' . $data['project_title'] . '.',
						'description' => json_encode($data),
					);
					add_user_audit_log($user_audit_log_data);
					// End Insert User activities in user audit log table

					$message = 'Project has been added successfully.';
					$res = json_encode(['error' => 0, 'row_no' => 0, 'message' => $message]);
					echo $res;
					exit;
				} else {
					$message = 'Something Went Wrong';
					$res = json_encode(['error' => 1, 'row_no' => 0, 'message' => $message]);
					echo $res;
					exit;
				}
			}
			//$this->session->set_flashdata('message',$message);
			//redirect('master/projects');
		} else {
			if ($project_id != NULL) {
				$project_id = decrypt($project_id);
			}
			$data['mode'] = '';
			if (!empty($project_id) && strpos($project_id, '-') !== false) {
				$parts = explode('-', $project_id);

				$project_id = $parts[0];
				$mode = $parts[1];
				$data['mode'] = $mode;
				// print_data($data['mode']);

			} elseif (!(userPermission('update_project'))) { //if update permission not available then only view mode
				$data['mode'] = 'viewOnly';
			}
			$data['nocType'] =  $this->CommonMdl->getResult('tbl_noc_type');
			$data['agencies'] =  $this->CommonMdl->getResult('tbl_agency', '*', '', array('col_name' => 'agency_name', 'order' => 'asc'));
			$data['laUnit'] =  $this->CommonMdl->getResult('tbl_la_unit', '*', '', array('col_name' => 'name', 'order' => 'asc'));
			$data['laEntityAffected'] =  $this->CommonMdl->getResult('tbl_la_entity_affected', '*', '', array('col_name' => 'name', 'order' => 'asc'));
			$data['districts'] =  $this->CommonMdl->getResult('tbl_districts');
			$data['stages'] =  $this->CommonMdl->getResult('tbl_project_stage', '*', array('stage_status' => 1));
			$data['stage_weighteds'] =  $this->CommonMdl->getResult('tbl_project_stage_mapping', '*', array('project_id' => $project_id));
			$data['projectAmountRevisionList'] =  $this->CommonMdl->getResult('tbl_project_revision', '*', array('project_id' => $project_id));

			$data['projectLaEntityAffected'] =  $this->CommonMdl->getResult('tbl_project_la_entity_affected', '*', array('project_id' => $project_id));
			$data['project_list'] =  $this->CommonMdl->getResult('tbl_project', 'project_id, project_title', array('project_type' => 'cv', 'project_status' => 1), array('col_name' => 'project_id', 'order' => 'desc'));
			$data['dependent_ids'] = array();
			$data['selectedAgenciesList'] = array();
			if ($project_id != 0) {

				$data['project_milestoneList'] = $this->CommonMdl->getResult('tbl_project_milestone', '*', array('project_id' => $project_id, 'is_deleted' => 0));
				$data['saved_finances'] = $this->CommonMdl->getResult('tbl_project_finance_distribution', '*', array('project_id' => $project_id, 'status' => 1));
				$data['project'] = $this->CommonMdl->getRow('tbl_project', '*', array('project_id' => $project_id));
				$data['projectInputRemark'] = $this->CommonMdl->getRow('tbl_project_input_wise_remark', '*', array('project_id' => $project_id));
				$sql = "SELECT tbl_project_remark.*,tbl_user.user_full_name FROM tbl_project_remark
						JOIN tbl_user on tbl_user.user_id=tbl_project_remark.created_by
						WHERE  tbl_project_remark.fk_project_id=$project_id ORDER BY tbl_project_remark.id DESC";

				$data['projectRemark'] = $this->CommonMdl->rawQuery($sql);


				$sql = "SELECT tbl_project_kpis.*,tbl_user.user_full_name FROM tbl_project_kpis
						JOIN tbl_user on tbl_user.user_id=tbl_project_kpis.created_by
						WHERE  tbl_project_kpis.project_id=$project_id ORDER BY tbl_project_kpis.id ASC";

				$data['projectKpi'] = $this->CommonMdl->rawQuery($sql);

				$sql = "SELECT tbl_project_design_drawing.*,tbl_user.user_full_name FROM tbl_project_design_drawing
						JOIN tbl_user on tbl_user.user_id=tbl_project_design_drawing.created_by
						WHERE  tbl_project_design_drawing.project_id=$project_id and tbl_project_design_drawing.is_deleted='1' ORDER BY tbl_project_design_drawing.id DESC";

				$data['projectDesignDrawing'] = $this->CommonMdl->rawQuery($sql);

				$this->db->select("tbl_fund_demand.*,
									ag.agency_name as department_name,
									a.agency_name,
									tbl_user.user_full_name,
									tbl_user.user_name,
									tbl_user.user_designation,
									processBy.user_full_name as process_by_name,
									processBy.user_name as process_by_last_name,
									processBy.user_designation as process_by_designation,
									fromDep.agency_name as requestFrom
								");
				$this->db->from("tbl_fund_demand");
				$this->db->join("tbl_agency ag", "ag.agency_id = tbl_fund_demand.department_id");
				$this->db->join("tbl_agency a", "a.agency_id = tbl_fund_demand.executive_agency_id", "left");
				$this->db->join("tbl_agency fromDep", "fromDep.agency_id = tbl_fund_demand.requesting_from_department", "left");
				$this->db->join("tbl_user", "tbl_user.user_id = tbl_fund_demand.demand_raised_by", "left");
				$this->db->join("tbl_user processBy", "processBy.user_id = tbl_fund_demand.processing_by", "left");
				$this->db->where('tbl_fund_demand.is_deleted', 0);
				$this->db->where("FIND_IN_SET($project_id, tbl_fund_demand.project_id) !=", 0);

				$this->db->order_by("tbl_fund_demand.id", 'DESC');
				$data['SimhasthDemandList'] = $this->db->get()->result();

				$this->db->select("*");
				$this->db->from("tbl_project_wise_fund_demand_process");
				$this->db->join("tbl_fund_demand", "tbl_fund_demand.id = tbl_project_wise_fund_demand_process.fund_demand_id");
				$this->db->where('tbl_project_wise_fund_demand_process.project_id', $project_id);
				$this->db->where('tbl_fund_demand.is_deleted', 0);
				$this->db->order_by("tbl_project_wise_fund_demand_process.id", 'DESC');
				$data['ProjectSimhasthDemandList'] = $this->db->get()->result();

				if (empty($data['project'])) {
					redirect('master/projects');
				}
				if ($data['project']->pro_group_type == 2) {
					$data['is_readonly_section'] = 1;
				}
				$data['selected_agencies'] = $this->CommonMdl->getResult('tbl_project_agency', '*', array('project_id' => $project_id));
				$data['selected_stages'] = $this->CommonMdl->getResult('tbl_project_stage_mapping', '*', array('project_id' => $project_id));
				$data['project_revisions'] = $this->CommonMdl->getResult('tbl_project_revision', '*', array('project_id' => $project_id), array('col_name' => 'revision_id', 'order' => 'DESC'));

				$data['location_data'] = $this->CommonMdl->getResult('tbl_project_location_mapping', '*', array('project_id' => $project_id));
				$data['projectDocument_data'] = $this->CommonMdl->getResult('tbl_project_documents', '*', array('project_id' => $project_id));
				$data['projectProfilePhoto_data'] = $this->CommonMdl->getResult('tbl_project_profile_photos', '*', array('project_id' => $project_id));

				$sql = "SELECT tbl_project_photo.*,tbl_user.user_full_name FROM tbl_project_photo
						JOIN tbl_user on tbl_user.user_id=tbl_project_photo.created_by
						WHERE  tbl_project_photo.project_id=$project_id AND   tbl_project_photo.is_deleted = 0 ORDER BY tbl_project_photo.id DESC";
				$data['projectPhoto_data'] = json_decode(json_encode($this->CommonMdl->rawQuery($sql)));

				$sql = "SELECT tbl_project_contact_user.*,tbl_user.user_full_name FROM tbl_project_contact_user
						JOIN tbl_user on tbl_user.user_id=tbl_project_contact_user.created_by
						WHERE  tbl_project_contact_user.project_id=$project_id ORDER BY tbl_project_contact_user.id DESC";
				$data['projectContact_data'] = json_decode(json_encode($this->CommonMdl->rawQuery($sql)));

				//$data['projectNoc_data'] = $this->CommonMdl->getResult('tbl_project_noc', '*', array('project_id' => $project_id));

				$data['add_new_call_data'] = $this->CommonMdl->getResult('tbl_project_add_new_call', '*', array('project_id' => $project_id, 'status' => 0), array('col_name' => 'id', 'order' => 'ASC'));

				$sqlNoc = "SELECT tbl_project_noc.*,tbl_noc_type.noc_type_name,tbl_agency.agency_name  FROM tbl_project_noc
				           LEFT JOIN tbl_noc_type on tbl_noc_type.id=tbl_project_noc.noc_type
						   LEFT JOIN tbl_agency on tbl_agency.agency_id=tbl_project_noc.dependency_department_id
						    WHERE  tbl_project_noc.project_id=$project_id
						ORDER BY tbl_project_noc.id DESC";
				$data['projectNoc_data'] = $this->CommonMdl->rawQuery($sqlNoc);

				$data['pro_doc_list'] = $this->CommonMdl->getResult('tbl_project_docs', '*', array('project_id' => $project_id, 'is_delete' => 0));

				foreach ($data['selected_stages'] as $key => $value) {

					$tracks = $this->CommonMdl->getResult('tbl_project_track', '*', array('project_id' => $project_id, 'project_stage_id' => $value->project_stage_id));
					$data['selected_stages'][$key]->selected_stage_tracks = $tracks;
				}


				$sqlFund = "SELECT  dam.*,ag.agency_id,ag.agency_name
						    FROM tbl_agency ag
						    LEFT JOIN tbl_project_donar_agency_mapping dam ON dam.agency_id = ag.agency_id
							AND dam.project_id = $project_id
						    WHERE FIND_IN_SET(ag.agency_id, (SELECT budget_type FROM tbl_project WHERE project_id = $project_id));";
				$data['AgencyFundData'] = $this->CommonMdl->rawQuery($sqlFund);



				$sqlUC = "SELECT a.agency_id, a.agency_name,

							-- Sanctioned amount
							(
								SELECT COALESCE(SUM(d.fund_sanctioned_amount), 0)
								FROM tbl_project_donar_agency_mapping d
								WHERE d.agency_id = a.agency_id
								AND d.project_id = $project_id
								AND FIND_IN_SET(d.agency_id, IFNULL(p.budget_type,''))
							) AS total_fund_sanctioned,

							-- Demand Amount
							(
								SELECT COALESCE(SUM(f.fund_amount), 0)
								FROM tbl_project_agency_fund_relase f
								WHERE f.agency_id = a.agency_id
								AND f.project_id = $project_id
								AND f.fund_request_type = 1
								AND FIND_IN_SET(f.agency_id, IFNULL(p.budget_type,''))
							) AS total_fund_demanded,

							-- Received Amount
							(
								SELECT COALESCE(SUM(f.fund_amount), 0)
								FROM tbl_project_agency_fund_relase f
								WHERE f.agency_id = a.agency_id
								AND f.project_id = $project_id
								AND f.fund_request_type = 2
								AND FIND_IN_SET(f.agency_id, IFNULL(p.budget_type,''))
							) AS total_fund_received,

							-- UC SUM
							(
								SELECT COALESCE(SUM(u.uc_amount), 0)
								FROM tbl_project_agency_uc u
								WHERE u.agency_id = a.agency_id
								AND u.project_id = $project_id
								AND FIND_IN_SET(u.agency_id, IFNULL(p.budget_type,''))
							) AS total_uc_amount

						FROM tbl_agency a
						JOIN tbl_project p
							ON p.project_id = $project_id
						LEFT JOIN tbl_project_donar_agency_mapping d
							ON a.agency_id = d.agency_id
						AND d.project_id = $project_id

						WHERE FIND_IN_SET(a.agency_id, IFNULL(p.budget_type,''))

						GROUP BY a.agency_id, a.agency_name
						ORDER BY a.agency_name;
						";

				$data['FundUcData'] = $this->CommonMdl->rawQuery($sqlUC);




				$data['fund_relase_agency'] = $this->CommonMdl->getResult('tbl_project_agency_fund_relase', '*', array('project_id' => $project_id));
				if (!empty($data['fund_relase_agency'])) {
					foreach ($data['fund_relase_agency'] as $key => $value) {
						$res = $this->CommonMdl->getRow('tbl_agency', 'agency_id, agency_name', array('agency_id' => $value->agency_id));
						if (!empty($res)) {
							$data['fund_relase_agency'][$key]->agency_name = $res->agency_name;
						}
					}
				}

				if (!empty($data['selected_agencies'])) {
					$new_agency_ids_arr = array();
					foreach ($data['selected_agencies'] as $VAL) {
						array_push($new_agency_ids_arr, $VAL->agency_id);
					}

					if (!empty($new_agency_ids_arr)) {
						$acency_ids = implode(",", $new_agency_ids_arr);
						$sql = "SELECT tbl_user.user_id,tbl_user.user_id,tbl_user.user_full_name, tbl_user.user_email, tbl_user.user_mobile, tbl_agency.agency_name FROM tbl_user
						JOIN tbl_agency on tbl_agency.agency_id=tbl_user.agency_id
						WHERE user_status=1 AND user_type='cv' AND tbl_user.agency_id IN ($acency_ids)";
						$userList = $this->CommonMdl->rawQuery($sql);
						$data['userList'] = $userList;
						// for donor agency listing here
						$budgetType = $data['project']->budget_type;
						if ($budgetType != '') {
							$sql = "SELECT tbl_agency.agency_id, tbl_agency.agency_name FROM tbl_agency WHERE (tbl_agency.agency_role_id=5 OR tbl_agency.agency_role_id=4) AND tbl_agency.agency_id IN ($budgetType)";
						} else {
							$sql = "SELECT tbl_agency.agency_id, tbl_agency.agency_name FROM tbl_agency WHERE (tbl_agency.agency_role_id=5)";
						}
						//$sql = "SELECT tbl_agency.agency_id, tbl_agency.agency_name FROM tbl_agency WHERE (tbl_agency.agency_role_id=5 OR tbl_agency.agency_role_id=4) AND tbl_agency.agency_id IN ($budgetType)";
						$selectedAgenciesList = $this->CommonMdl->rawQueryObj($sql);
						$data['selectedAgenciesList'] = $selectedAgenciesList;
					}
				}
				//print_data($data['userList']);

				$data['dependent_ids'] = $this->CommonMdl->getDependenciesByProId($project_id);
				$data['project_feature'] = $this->CommonMdl->getResult('tbl_project_features', '*', array('project_id' => $project_id, 'is_deleted' => 1));
				$data['manpower_machinery'] = $this->CommonMdl->getResult('tbl_project_manpower_machinery', '*', array('project_id' => $project_id), array('col_name' => 'manpower_machinery_date', 'order' => 'desc'));

				$this->UpdateTenderColoumInTblProject($project_id);
			}

			$departmentList = $this->CommonMdl->rawQueryObj("
				SELECT a.agency_id, a.agency_name
				FROM tbl_agency a
				WHERE a.agency_status = 1
				AND a.agency_role_id = 4
				ORDER BY a.agency_name ASC;
			");
			$data['departmentList'] = $departmentList;
			$data['groupName'] = $this->CommonMdl->getResult('tbl_project', 'project_id, group_name_id', array('project_status' => 1, 'is_group_project' => 1, 'pro_group_type' => 1));
			$data['ProjectBasicType'] = $this->CommonMdl->getResult('tbl_project_basic_type', 'id, type_name', array('is_deleted' => 0, 'status' => 1));
			$data['groupName'] = $this->CommonMdl->getResult('tbl_project', 'project_id, group_name_id', array('project_status' => 1, 'is_group_project' => 1, 'pro_group_type' => 1));
			$data['projectCategory'] = $this->CommonMdl->getResult('tbl_project_category', '*', array('category_status' => 1, 'category_delete_status' => 'no'), array('col_name' => 'category_name', 'order' => 'asc'));
			$data['FundDistributionType'] = $this->CommonMdl->getResult('tbl_finance_distribution_type', '*', array(
				'status' => 1,
				'id NOT IN (1, 2)' => NULL // Yeh dono ko handle kar lega safe side ke liye
			), array('col_name' => 'name', 'order' => 'asc'));


			$data['FundProgressType'] = $this->CommonMdl->getResult('tbl_finance_distribution_type', '*', array('status' => 1), array('col_name' => 'name', 'order' => 'asc'));


			if (!empty($data['saved_finances']) && is_array($data['saved_finances'])) {

				// 1. Saved finances se saari 'finance_distribution_type_id' nikal kar ek simple array banao
				$saved_type_ids = array_column($data['saved_finances'], 'finance_distribution_type_id');

				// 2. Master array ko filter karo (sirf wo rakho jo saved_type_ids mein NAHI hain)
				$filtered_data = array_filter($data['FundDistributionType'], function ($type) use ($saved_type_ids) {
					// Agar $type object hai toh $type->id, agar array hai toh $type['id']
					$type_id = is_object($type) ? $type->id : $type['id'];
					return !in_array($type_id, $saved_type_ids);
				});

				// 3. array_values() se keys reset ho jayengi takki API response mein JSON object ki jagah clean array ([]) mile
				$data['UnsavedFundDistribution'] = array_values($filtered_data);
			} else {
				// Agar saved_finances empty ya null hai, toh blank array populate hoga
				$data['UnsavedFundDistribution'] = array();
			}





			$this->load->view('masters/ProjectAddView', $data);
		}
	}

	//=========================Tender Coloumn Latest Record Updated in tbl_project_add_new_call ===================================

	public function UpdateTenderColoumInTblProject($projectId)
	{
		if (!empty($projectId)) {
			$tenderPublishedRecord = $this->CommonMdl->SinglerawQueryObj("SELECT tbl_project_add_new_call.* FROM tbl_project_add_new_call WHERE project_id = $projectId ORDER BY id DESC limit 1 ");
			if (!empty($tenderPublishedRecord)) {
				$updateDataArray = array(
					'tender_code' => $tenderPublishedRecord->tender_code,
					'tender_published' => $tenderPublishedRecord->tender_published,
					'tender_published_date' => $tenderPublishedRecord->tender_published_date,
					'tender_closing_date' => $tenderPublishedRecord->tender_closing_date,
					'technical_evaluation' => $tenderPublishedRecord->technical_evaluation,
					'technical_evaluation_date' => $tenderPublishedRecord->technical_evaluation_date,
					'financial_evaluation' => $tenderPublishedRecord->financial_evaluation,
					'financial_evaluation_date' => $tenderPublishedRecord->financial_evaluation_date,
					'financial_sanction' => $tenderPublishedRecord->financial_sanction,
					'tender_financial_sanction_amount' => $tenderPublishedRecord->tender_financial_sanction_amount,
					'financial_sanction_date' => $tenderPublishedRecord->financial_sanction_date,
					'tender_successful' => $tenderPublishedRecord->tender_successful,
					'tender_reason' => $tenderPublishedRecord->tender_reason
				);
				$this->CommonMdl->updateData($updateDataArray, array('project_id' => $tenderPublishedRecord->project_id), 'tbl_project');
			}
		}
	}

	//=========================Tender Coloumn Latest Record Updated in tbl_project_add_new_call ===================================

	//=========================Fund Distribution Type Data ADD & Update Start ===================================
	public function SaveFundDistributionTypeData()
	{
		$project_id = decrypt($this->input->post('project_id'));

		// Dynamic Arrays ko POST data se fetch karna
		$type_ids     = $this->input->post('finance_distribution_type_id');
		$amounts      = $this->input->post('finance_distribution_amount');
		$gst_percents = $this->input->post('finance_distribution_gst_percent');
		$gst_amounts  = $this->input->post('finance_distribution_gst_amount');
		$totals       = $this->input->post('finance_distribution_total');

		// Default values ko float me cast kar lijiye taaki calculation me error na aaye
		$agreement_amount         = (float)($this->input->post('agreement_amount') ?? 0.00);
		$agreement_gst_percent         = (float)($this->input->post('agreement_gst_percent') ?? 0.00);
		$agreement_gst_amount         = (float)($this->input->post('agreement_gst_amount') ?? 0.00);
		$land_acquisition_amount = (float)($this->input->post('land_acquisition_amount') ?? 0.00);

		// Loop chala kar check aur save/update karenge
		if (!empty($type_ids) && is_array($type_ids)) {

			for ($i = 0; $i < count($type_ids); $i++) {
				if (!empty($type_ids[$i])) {
					if ($type_ids[$i] == 1) {
						// Land Compensation:
						$final_amount =  $land_acquisition_amount;
						$gst_per = (!empty($gst_percents[$i]) && (float)$gst_percents[$i] > 0) ? (float)$gst_percents[$i] : 0.00;
					} else if ($type_ids[$i] == 2) {
						// Agreement Amount:
						$final_amount = $agreement_amount;
						$gst_per = $agreement_gst_percent;
					} else {
						// Baaki sabhi dynamic rows ke liye
						$final_amount = (!empty($amounts[$i]) && (float)$amounts[$i] > 0) ? (float)$amounts[$i] : 0.00;
						$gst_per = (!empty($gst_percents[$i]) && (float)$gst_percents[$i] > 0) ? (float)$gst_percents[$i] : 0.00;
					}

					// Formula: GST Amount = (Amount * GST Percent) / 100
					$final_gst_amount = ($final_amount * $gst_per) / 100;
					// Formula: Total = Amount + GST Amount
					$final_total = $final_amount + $final_gst_amount;
					// Formatting decimals up to 2 places
					$final_gst_amount = round($final_gst_amount, 2);
					$final_total      = round($final_total, 2);

					$row_data = array(
						'finance_distribution_type_id' => $type_ids[$i],
						'amount'                       => $final_amount,
						'gst_percent'                  => $gst_per,
						'gst_amount'                   => $final_gst_amount,
						'total_amount'                 => $final_total,
						'status'                       => 1
					);


					// WHERE condition: project_id aur finance_distribution_type_id dono match hone chahiye
					$where_condition = array(
						'project_id'                   => $project_id,
						'finance_distribution_type_id' => $type_ids[$i]
					);
					// Database me check karein ki kya yeh combination pehle se exist karta hai?
					$this->db->where($where_condition);
					$query = $this->db->get('tbl_project_finance_distribution');
					if ($query->num_rows() > 0) {
						// Agar pehle se record hai, toh UPDATE karein
						$row_data['updated_by']   = $this->session->userdata('cv_user_id');
						$row_data['updated_date'] = date('Y-m-d H:i:s');
						$this->db->where($where_condition);
						$this->db->update('tbl_project_finance_distribution', $row_data);
					} else {
						// Agar record nahi hai, toh INSERT karein
						$row_data['project_id']   = $project_id;
						$row_data['created_by']   = $this->session->userdata('cv_user_id');
						$row_data['created_date'] = date('Y-m-d H:i:s');
						$this->db->insert('tbl_project_finance_distribution', $row_data);
					}
				}
			}

			// Tbl_project ko update karein main standard values ke sath
			$res = $this->CommonMdl->updateData(
				array('agreement_amount' => $agreement_amount, 'land_acquisition_amount' => $land_acquisition_amount),
				array('project_id' => $project_id),
				'tbl_project'
			);
		}

		// Success response ya redirection yahan handle karein
	}
	//=========================Fund Distribution Type Data ADD & Update Start ===================================

	public function SaveFundProgressData()
	{
		$distribution_ids = $this->input->post('finance_distribution_id'); // Hidden Array IDs
		$expenses         = $this->input->post('financial_progress_total'); // Expense Array Inputs
		$session_user_id  = $this->session->userdata('cv_user_id'); //
		$current_datetime = date('Y-m-d H:i:s');

		if (!empty($distribution_ids)) {
			foreach ($distribution_ids as $index => $id) {
				$expense_amt = isset($expenses[$index]) ? (float)$expenses[$index] : 0.00;
				$current_finance = $this->db->get_where('tbl_project_finance_distribution', array('id' => $id))->row();
				if ($current_finance) {
					$total_amount = (float)$current_finance->total_amount;

					// Safe Check Server-side backend validation
					if ($expense_amt > $total_amount) {
						// Agar raw data manipulation karke total se zyada bheja ho toh strict fail
						continue;
					}

					// Percentage Calculate karein
					$expense_percentage = 0.00;
					if ($expense_amt > 0 && $total_amount > 0) {
						$expense_percentage = ($expense_amt / $total_amount) * 100;
						// 2. MAIN TABLE UPDATE DATA (Yahan latest record overwrite/update hoga)
						$update_main_data = array(
							'expense_total_amount' => $expense_amt,
							'expense_percentage'   => round($expense_percentage, 2),
							'expense_updated_by'   => $session_user_id,
							'expense_updated_date' => $current_datetime
						);

						$this->db->where('id', $id);
						$this->db->update('tbl_project_finance_distribution', $update_main_data);

						if ($current_finance->finance_distribution_type_id == 2) {
							$projectFinProgUpdate = array();
							$projectFinProgUpdate['financial_progress'] = round($expense_percentage, 2);
							$projectFinProgUpdate['fund_disbursed'] = $expense_amt;
							$this->db->where('project_id', $current_finance->project_id);
							$this->db->update('tbl_project', $projectFinProgUpdate);
						}



						// 3. HISTORY TABLE INSERT DATA (Har genuine click/submit pe history entry banegi)
						if ($expense_amt != $current_finance->expense_total_amount) {
							$insert_history_data = array(
								'finance_distribution_id'       => $id,
								'project_id'                    => $current_finance->project_id,
								'finance_distribution_type_id'  => $current_finance->finance_distribution_type_id,
								'total_amount'                  => $total_amount,
								'expense_amount'                => $expense_amt,
								'expense_percentage'            => round($expense_percentage, 2),
								'created_by'                    => $session_user_id,
								'created_date'                  => $current_datetime
							);

							$this->db->insert('tbl_project_finance_history', $insert_history_data);
						}
					} else {
						// Agar input khali hai ya 0 hai, toh koi entry save ya update nahi hogi
						continue;
					}
				}
			}
		}
	}

	public function SaveUpdateKPI()
	{
		if (isset($_POST['action_kpi']) && $_POST['action_kpi'] == 'Edit Kpi' &&  !empty($this->input->post('kpi_id'))) {

			$project_id = decrypt($this->input->post('project_id'));
			$kpi_id = $this->input->post('kpi_id');
			$dataKpiUpdate = array(
				'project_id'    => $project_id,
				'kpi_name'      => $this->input->post('kpi_name'),
				'kpi_target'   => $this->input->post('kpi_target'),
				'last_7_days_achieved_kpi'   => $this->input->post('last_7_days_achieved_kpi'),
				'kpi_achieved'   => $this->input->post('kpi_achieved'),
				'kpi_achieved_percent'   => $this->input->post('kpi_achieved_percent'),
				'updated_on'   => date("Y-m-d H:i:s"),
				'updated_by'   => $this->session->userdata('cv_user_id')
			);
			$result = $this->CommonMdl->updateData($dataKpiUpdate, array('id' => $kpi_id), 'tbl_project_kpis');
		} else {
			$project_id = decrypt($this->input->post('project_id'));
			if (!empty($project_id) && !empty($this->input->post('kpi_name'))) {
				$dataKpi = array(
					'project_id'    => $project_id,
					'kpi_name'      => $this->input->post('kpi_name'),
					'kpi_target'   => $this->input->post('kpi_target'),
					'created_on'   => date("Y-m-d H:i:s"),
					'created_by'   => $this->session->userdata('cv_user_id'),
					'updated_on'   => date("Y-m-d H:i:s"),
					'updated_by'   => $this->session->userdata('cv_user_id')
				);
				$result =  $this->CommonMdl->insertRow($dataKpi, 'tbl_project_kpis');
			}
		}
	}



	public function FundDemandAndRecivedDetails()
	{
		$project_id = $this->input->post('project_id');
		$agency_id = $this->input->post('agency_id');

		$this->db->select('a.agency_id,a.agency_name,d.project_id, SUM(d.fund_sanctioned_amount) AS total_fund_sanctioned');
		$this->db->from('tbl_project_donar_agency_mapping d');
		$this->db->join('tbl_agency a', 'a.agency_id = d.agency_id', 'inner');
		$this->db->where('d.project_id', $project_id);
		$this->db->where('d.agency_id', $agency_id);
		$this->db->group_by('d.agency_id');

		$query = $this->db->get();
		$data['AgencyData'] = $query->row();

		$sqlFund = "SELECT * FROM tbl_project_agency_fund_relase WHERE project_id = $project_id AND agency_id=$agency_id";

		$data['FundDemandAndRecived'] = $this->CommonMdl->rawQuery($sqlFund);
		$this->load->view('masters/add-project/FundDemandAndRecivedList', $data);
	}

	public function saveProjectAmountsLogs()
	{

		$projectId = decrypt($this->input->post('project_id'));
		// 1. Database se purana data nikalen compare karne ke liye
		$oldProject = $this->db->where('project_id', $projectId)->get('tbl_project')->row();

		// 2. Jin fields ka log banana hai unki list ready karein
		$amountFields = array(
			'proposed_tentative_cost',
			'division_committee_sanctioned_amount',
			'cs_sanctioned_amount',
			'mantri_sanctioned_amount',
			'sfc_efc_psc_sanctioned_amount',
			'dpr_amount',
			'technical_sanction_amount',
			'administrative_sanction_amount',
			'agreement_amount',
		);

		$logBatchData = array();
		$updateProjectData = array();

		foreach ($amountFields as $field) {
			// Post data se clean float value nikalen
			$newAmount = $this->input->post($field) !== null ? (float)$this->input->post($field) : 0.00;
			$oldAmount = isset($oldProject->$field) ? (float)$oldProject->$field : 0.00;

			// Agar purana amount aur naya amount alag hai, toh log banayein
			if ($newAmount !== $oldAmount) {
				$logBatchData[] = array(
					'project_id'   => $projectId,
					'amount_type'  => $field,
					'old_amount'   => $oldAmount,
					'new_amount'   => $newAmount,
					'created_by'   => $this->session->userdata('cv_user_id') ?? 1, // Logged in user ID
					'created_date' => date('Y-m-d H:i:s')
				);
			}

			// Main project table ko update karne ke liye array ready karein
		}

		// 3. Agar koi changes hain toh Logs Insert karein aur Main Table Update karein
		$this->db->trans_start(); // Transaction use kiya taaki dono entry safe rahein
		if (!empty($logBatchData)) {
			$this->db->insert_batch('tbl_project_amount_logs', $logBatchData);
		}

		$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
			// Failed
			return false;
		} else {
			// Success
			return true;
		}
	}

	public function save_project_revision()
	{
		$this->db->trans_start();

		$project_id    = $this->input->post('project_id');
		$type          = $this->input->post('revision_type');
		$amount        = $this->input->post('amount');
		$gst_percent   = $this->input->post('gst_percent');
		$sanction_date = $this->input->post('sanction_date');

		$created_by = $this->session->userdata('cv_user_id') ? $this->session->userdata('cv_user_id') : 1;

		// 1. CHECK CURRENT REVISION
		$current_revs = $this->db->where('project_id', $project_id)->where('revision_type', $type)->count_all_results('tbl_project_revision');

		// 2. FIRST TIME: SAVE OLD PROJECT DATA AS V1
		if ($current_revs == 0) {
			$project = $this->db->where('project_id', $project_id)->get('tbl_project')->row();

			$old_amount = 0;
			$old_date   = null;
			$old_gst_percent   = '';
			$old_gst_amount   = '';
			$old_total_amount   = '';

			if ($type == 'agreement') {
				$old_amount = $project->agreement_amount;
				$old_date   = $project->agreement_date;

				$old_gst_percent   = 18;
				$old_gst_amount   = ($old_amount * $old_gst_percent) / 100;
				$old_total_amount   = $old_amount + $old_gst_amount;
			} elseif ($type == 'technical') {
				$old_amount = $project->technical_sanction_amount;
				$old_date   = $project->technical_sanction_date;
				$old_total_amount = $old_amount;
			} elseif ($type == 'administrative') {
				$old_amount = $project->administrative_sanction_amount;
				$old_date   = $project->administrative_sanction_date;
				$old_total_amount = $old_amount;
			} elseif ($type == 'simhasth_committee_revised') {
				$old_amount = $project->division_committee_sanctioned_amount;
				$old_date   = $project->division_committee_approval_date;
				$old_total_amount = $old_amount;
			} elseif ($type == 'cs_committee_revised') {
				$old_amount = $project->cs_sanctioned_amount;
				$old_date   = $project->committee_approval_date;
				$old_total_amount = $old_amount;
			} elseif ($type == 'mantri_parishad_revised') { // Naya Type Mapping
				$old_amount = isset($project->mantri_sanctioned_amount) ? $project->mantri_sanctioned_amount : 0;
				$old_date   = isset($project->mantri_approval_date) ? $project->mantri_approval_date : null;
				$old_total_amount = $old_amount;
			} elseif ($type == 'sfc_efc_psc_revised') { // Naya Type Mapping
				$old_amount = isset($project->sfc_efc_psc_sanctioned_amount) ? $project->sfc_efc_psc_sanctioned_amount : 0;
				$old_date   = isset($project->efc_psc_approval_date) ? $project->efc_psc_approval_date : null;
				$old_total_amount = $old_amount;
			}

			// Save original data as V1
			$old_revision_data = [
				'project_id'      => $project_id,
				'revision_type'   => $type,
				'revision_number' => 1,
				'sanction_date'   => $old_date,
				'amount'          => $old_amount,
				'gst_percent'     => $old_gst_percent,
				'gst_amount'      => $old_gst_amount,
				'total_amount'    => $old_total_amount,
				'remarks'         => 'Original Data',
				'document_path'   => null,
				'created_on'      => date('Y-m-d H:i:s'),
				'created_by'      => $created_by
			];

			$this->db->insert('tbl_project_revision', $old_revision_data);

			// Form data will be V2
			$next_version = 2;
		} else {
			// Next revision V3, V4, V5...
			$next_version = $current_revs + 1;
		}

		// 3. CALCULATE GST (Naye types ke liye baseline 0 rakhi hai jaise baaki calculations me hai)
		if ($type == 'agreement') {
			if (!empty($amount) && is_numeric($amount) && $amount > 0) {
				$gst_percent  = (!empty($gst_percent) && is_numeric($gst_percent)) ? $gst_percent : 0;
				$gst_amount   = ($amount * $gst_percent) / 100;
				$total_amount = $amount + $gst_amount;
			} else {
				$gst_percent  = 0;
				$gst_amount   = 0;
				$total_amount = $amount;
			}
		} else {
			// Baaki sabhi types (technical, administrative, committee, mantri_parishad, sfc_efc_psc) ke liye default handling
			$gst_percent  = 0;
			$gst_amount   = 0;
			$total_amount = $amount;
		}

		// 4. FILE UPLOAD
		$revision_doc = null;
		$file_name    = null;

		if (!empty($_FILES['revision_doc']['name'])) {
			$uploadPath = FCPATH . 'uploads/pro-doc/';

			if (!is_dir($uploadPath)) {
				mkdir($uploadPath, 0755, true);
			}

			if (!is_writable($uploadPath)) {
				echo json_encode([
					'status'  => 'error',
					'message' => 'Upload folder is not writable.'
				]);
				return;
			}

			$config = [
				'upload_path'   => $uploadPath,
				'allowed_types' => 'pdf|jpg|jpeg|png|doc|docx',
				'max_size'      => 5120,
				'encrypt_name'  => true
			];

			$this->load->library('upload');
			$this->upload->initialize($config);

			if ($this->upload->do_upload('revision_doc')) {
				$uploadData   = $this->upload->data();
				$file_name    = $uploadData['file_name'];
				$revision_doc = 'uploads/pro-doc/' . $file_name;
			} else {
				echo json_encode([
					'status'  => 'error',
					'message' => strip_tags($this->upload->display_errors('', ''))
				]);
				return;
			}
		}

		// 5. SAVE NEW FORM DATA AS REVISION
		$revision_data = [
			'project_id'      => $project_id,
			'revision_type'   => $type,
			'revision_number' => $next_version,
			'sanction_date'   => $sanction_date,
			'amount'          => $amount,
			'gst_percent'     => $gst_percent,
			'gst_amount'      => $gst_amount,
			'total_amount'    => $total_amount,
			'remarks'         => $this->input->post('remarks'),
			'document_path'   => $revision_doc,
			'created_on'      => date('Y-m-d H:i:s'),
			'created_by'      => $created_by
		];

		$this->db->insert('tbl_project_revision', $revision_data);

		// 6. UPDATE MAIN PROJECT DATA
		$update_project               = [];
		$FinanceDistributionData       = [];
		$finance_distribution_type_id = '';
		$documnetType                  = '';

		if ($type == 'agreement') {
			$update_project['agreement_amount'] = $amount;
			$update_project['agreement_date']   = $sanction_date;

			$FinanceDistributionData['amount']       = $amount;
			$FinanceDistributionData['gst_percent']  = $gst_percent;
			$FinanceDistributionData['gst_amount']   = $gst_amount;
			$FinanceDistributionData['total_amount'] = $total_amount;

			$finance_distribution_type_id = 2;
			$documnetType                 = 'agreement_doc_arr';
		} elseif ($type == 'technical') {
			$update_project['technical_sanction_amount'] = $amount;
			$update_project['technical_sanction_date']   = $sanction_date;
			$documnetType                                = 'technical_doc_arr';
		} elseif ($type == 'administrative') {
			$update_project['administrative_sanction_amount'] = $amount;
			$update_project['administrative_sanction_date']   = $sanction_date;
			$documnetType                                     = 'administrative_doc_arr';
		} elseif ($type == 'simhasth_committee_revised') {
			$update_project['division_committee_sanctioned_amount'] = $amount;
			$update_project['division_committee_approval_date']   = $sanction_date;
			$documnetType                                     = 'divisonal_committee_doc_arr';
		} elseif ($type == 'cs_committee_revised') {
			$update_project['cs_sanctioned_amount'] = $amount;
			$update_project['committee_approval_date']   = $sanction_date;
			$documnetType                                = 'divisonal_committee_doc_arr';
		} elseif ($type == 'mantri_parishad_revised') { // Naya Block
			$update_project['mantri_sanctioned_amount'] = $amount;
			$update_project['mantri_approval_date']   = $sanction_date;
			$documnetType                             = 'mantri_parishad_doc_arr';
		} elseif ($type == 'sfc_efc_psc_revised') { // Naya Block

			$update_project['sfc_efc_psc_sanctioned_amount'] = $amount;
			$update_project['efc_psc_approval_date']   = $sanction_date;
			$documnetType                         = 'sfc_efc_psc_doc_arr';
		}

		// Update Project
		if (!empty($update_project)) {
			$this->db
				->where('project_id', $project_id)
				->update('tbl_project', $update_project);
		}

		// 7. UPDATE FINANCE DISTRIBUTION
		if (!empty($finance_distribution_type_id) && !empty($FinanceDistributionData)) {
			$this->db
				->where('project_id', $project_id)
				->where('finance_distribution_type_id', $finance_distribution_type_id)
				->update('tbl_project_finance_distribution', $FinanceDistributionData);
		}

		// 8. SAVE DOCUMENT IN PROJECT DOCS
		if (!empty($revision_doc) && !empty($documnetType)) {
			$project_doc_data = [
				'project_id'      => $project_id,
				'doc_field_name'  => $documnetType,
				'doc_field_value' => $revision_doc,
				'created_on'      => date('Y-m-d H:i:s'),
				'created_by'      => $created_by
			];

			$this->db->insert('tbl_project_docs', $project_doc_data);
		}

		// 9. COMPLETE TRANSACTION
		$this->db->trans_complete();

		if ($this->db->trans_status() === false) {
			echo json_encode([
				'status'  => 'error',
				'message' => 'Revision integration failed'
			]);
		} else {
			echo json_encode([
				'status'  => 'success',
				'message' => 'Revision added successfully & master synced'
			]);
		}
	}

	public function getFundDemandAndRecivedById()
	{
		$id = $this->input->post('fund_relase_id');

		$data = $this->CommonMdl->getResult('tbl_project_agency_fund_relase', '*', array('fund_relase_id' => $id));
		echo json_encode($data[0]);  // return single row
	}

	public function saveFundDemandRecived()
	{

		$response = ['status' => 'error', 'message' => 'Something went wrong!'];
		$project_id = $this->input->post('project_id');
		$financial_year = $this->input->post('financial_year');
		$agency_id = $this->input->post('agency_id');
		$fund_amount = $this->input->post('fund_amount');
		$fund_date = $this->input->post('fund_date');
		$fund_request_type = $this->input->post('fund_request_type');
		$fund_remark = $this->input->post('fund_remark');


		$id = $this->input->post('fund_relase_id'); // check if update

		$data = [
			'project_id'         => $project_id,
			'agency_id'          => $agency_id,
			'financial_year'          => $financial_year,
			'fund_request_type'  => $fund_request_type,
			'fund_amount'        => $fund_amount,
			'fund_date'          => $fund_date,
			'remark'          => $fund_remark,
		];

		if (isset($_FILES['fund_document'])) {
			$this->upload->initialize(set_upload_options(PROJECT_DOCUMENT));
			if ($this->upload->do_upload('fund_document')) {
				$data['fund_document'] = $this->upload->data('file_name');
			}
		}

		if ($id) {
			// UPDATE
			$data['updated_on'] = date("Y-m-d H:i:s");
			$data['updated_by'] =  $this->session->userdata('cv_user_id'); // replace with actual session user ID
			$where = ['fund_relase_id' => $id];
			$res = $this->CommonMdl->updateData($data, $where, 'tbl_project_agency_fund_relase');
			$msg = "Fund Data Updated Successfully!";
		} else {
			// INSERT
			$data['created_on'] = date("Y-m-d H:i:s");
			$data['created_by'] = $this->session->userdata('cv_user_id'); // replace with actual session user ID
			$this->CommonMdl->insertRow($data, 'tbl_project_agency_fund_relase');
			$msg = "Fund Data Saved Successfully!";
		}

		echo json_encode(['status' => 'success', 'message' => $msg]);
	}


	public function SaveUtilizationCertificate()
	{
		$uc_id     = $this->input->post('uc_id');
		$project_id = decrypt($this->input->post('project_id'));
		$agency_id  = $this->input->post('uc_agency_id');
		$uc_amount  = $this->input->post('uc_amount');
		$uc_date    = $this->input->post('uc_date');
		$remark     = $this->input->post('remark');
		$data = [
			'project_id' => $project_id,
			'agency_id'  => $agency_id,
			'uc_amount'  => $uc_amount,
			'uc_date'    => $uc_date,
			'remark'     => $remark,
		];

		if (!empty($_FILES['uc_document']['name'])) {
			$this->upload->initialize(set_upload_options(PROJECT_DOCUMENT));
			if ($this->upload->do_upload('uc_document')) {
				$data['uc_document'] = $this->upload->data('file_name');
			}
		}

		if (empty($uc_id)) {
			// INSERT (ADD)
			$data['created_on'] = date('Y-m-d H:i:s');
			$data['created_by'] = $this->session->userdata('cv_user_id');
			$this->db->insert('tbl_project_agency_uc', $data);
			echo json_encode(['status' => 'success', 'message' => 'UC added successfully!']);
		} else {
			// UPDATE
			$data['updated_on'] = date('Y-m-d H:i:s');
			$data['updated_by'] = $this->session->userdata('cv_user_id');
			$this->db->where('id', $uc_id);
			$this->db->update('tbl_project_agency_uc', $data);
			echo json_encode(['status' => 'success', 'message' => 'UC updated successfully!']);
		}
	}



	public function getUtilizationCertificateDetails()
	{
		$project_id = $this->input->post('project_id');
		$agency_id  = $this->input->post('agency_id');
		$conArray = array();
		if (!empty($agency_id)) {
			$conArray['agency_id'] = $agency_id;
		}

		if (!empty($project_id)) {
			$conArray['project_id'] = $project_id;
		}

		$data['ucList'] = $this->CommonMdl->getResult('tbl_project_agency_uc', '*', $conArray);

		$this->load->view('masters/add-project/utilization-certificate-detail', $data);
	}


	public function addMilestone()
	{
		$response = [
			'status'  => false,
			'message' => 'Something went wrong.'
		];

		$project_id = decrypt($this->input->post('project_id'));

		$milestone_id = $this->input->post('milestone_id');
		$milestone_name = trim($this->input->post('milestone_name'));
		$milestone_date = $this->input->post('milestone_date');
		$milestone_amount = $this->input->post('milestone_amount');

		$user_id = $this->session->userdata('cv_user_id');
		$current_date = date('Y-m-d H:i:s');

		if (empty($project_id) || empty($milestone_name) || empty($milestone_date) || $milestone_amount === '') {
			$response['message'] = 'All fields are required.';
			echo json_encode($response);
			return;
		}

		if (!is_numeric($milestone_amount) || $milestone_amount <= 0) {
			$response['message'] = 'Progress must be greater than 0.';
			echo json_encode($response);
			return;
		}



		$this->db->trans_begin();

			/*
		|--------------------------------------------------------------------------
		| EDIT MILESTONE
		|--------------------------------------------------------------------------
		*/

		if (!empty($milestone_id)) {

			$oldMilestone = $this->db->where('id', $milestone_id)->where('project_id', $project_id)->get('tbl_project_milestone')->row();
			if (empty($oldMilestone)) {
				$this->db->trans_rollback();
				$response['message'] = 'Milestone not found.';
				echo json_encode($response);
				return;
			}
			$old_amount = $oldMilestone->milestone_amount;
			/*
        | Update milestone
        */

			$milestoneData = [
				'milestone_name'   => $milestone_name,
				'milestone_date'   => $milestone_date,
				'milestone_amount' => $milestone_amount,
				'updated_on'       => $current_date,
				'updated_by'       => $user_id
			];

			$this->db->where('id', $milestone_id)->where('project_id', $project_id)->update('tbl_project_milestone', $milestoneData);

			/*
        | Insert amount log only if amount changed
        */

			if ((float) $old_amount !== (float) $milestone_amount) {
				$logData = [
					'project_id'   => $project_id,
					'related_id'   => $milestone_id,
					'amount_type'  => 'mile_stone',
					'old_amount'   => $old_amount,
					'new_amount'   => $milestone_amount,
					'created_date' => $current_date,
					'created_by'   => $user_id
				];

				$this->db->insert('tbl_project_amount_logs', $logData);
			}

			$message = 'Milestone updated successfully.';
		}

		/*
		|--------------------------------------------------------------------------
		| ADD MILESTONE
		|--------------------------------------------------------------------------
		*/ else {
			$milestoneData = [
				'project_id'        => $project_id,
				'milestone_name'    => $milestone_name,
				'milestone_date'    => $milestone_date,
				'milestone_amount'  => $milestone_amount,
				'status'            => 0,
				'achive_status'     => 0,
				'created_on'        => $current_date,
				'created_by'        => $user_id,
				'updated_on'        => $current_date,
				'updated_by'        => $user_id
			];
			$this->db->insert('tbl_project_milestone', $milestoneData);
			$milestone_id = $this->db->insert_id();
			/*
			| Add amount log
			*/
			$logData = [
				'project_id'   => $project_id,
				'related_id'   => $milestone_id,
				'amount_type'  => 'mile_stone',
				'old_amount'   => 0,
				'new_amount'   => $milestone_amount,
				'created_date' => $current_date,
				'created_by'   => $user_id
			];

			$this->db->insert('tbl_project_amount_logs', $logData);
			$message = 'Milestone added successfully.';
		}

		/*
		|--------------------------------------------------------------------------
		| Transaction Result
		|--------------------------------------------------------------------------
		*/
		if ($this->db->trans_status() === false) {
			$this->db->trans_rollback();
			$response['message'] = 'Milestone could not be saved.';
		} else {
			$this->db->trans_commit();
			$response = [
				'status'       => true,
				'message'      => $message,
				'milestone_id' => $milestone_id
			];
		}
		echo json_encode($response);
	}


	public function projectAddStages($project_id){

	    $project_id = $project_id;
		$project_stage_id = 195;
			// Check existing stage
			$existing_stage = $this->CommonMdl->getRow('tbl_project_stage_mapping', '*', array('project_id' => $project_id,'project_stage_id' => $project_stage_id));
			// Agar existing nahi hai tabhi insert karo
			if (empty($existing_stage)) {
				$stage_mapping_data = array(
					'project_id' => $project_id,
					'updated_on' => date("Y-m-d H:i:s"),
					'created_by' => $this->session->userdata('cv_user_id'),
					'updated_by' => $this->session->userdata('cv_user_id'),
					'project_stage_id' => $project_stage_id,
					'project_stage_weighted' => 100
				);

				$this->db->insert('tbl_project_stage_mapping', $stage_mapping_data);
			}
	}

	// CURL TO UPLOAD FILE TO DEV SERVER BY AVLOK

	private function pushToDevServer($filePath, $filename, $filetype)
	{
		$devUploadUrl = 'https://147.93.108.36/Master/uploadfromproduction';

		$cfile = new CURLFile($filePath, $filetype, $filename);
		$postData = ['kml_file' => $cfile];

		$ch = curl_init($devUploadUrl);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

		// Disable SSL certificate check (ONLY for testing!)
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

		curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); // seconds to connect
		curl_setopt($ch, CURLOPT_TIMEOUT, 120);

		$response = curl_exec($ch);
		$err = curl_error($ch);
		curl_close($ch);

		if ($err) {
			return $err;
		} else {
			return  $response;
		}
		exit;
	}

	public function deleteLAEntityAffected()
	{

		$id = $this->input->post('id');
		if ($id) {
			// Load your model and delete the record
			$deleted = $this->CommonMdl->deleteRecord('tbl_project_la_entity_affected', array('id' => $id));
			// echo $this->db->last_query();die;

			if ($deleted) {
				echo json_encode(['status' => 1, 'message' => 'LA Entity row deleted successfully.']);
				exit;
			} else {
				echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
				exit;
			}
		} else {
			echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
			exit;
		}
	}

	public function deleteFundrelaseData()
	{

		$id = $this->input->post('id');
		if ($id) {
			// Load your model and delete the record
			$deleted = $this->CommonMdl->deleteRecord('tbl_project_agency_fund_relase', array('fund_relase_id' => $id));
			// echo $this->db->last_query();die;

			if ($deleted) {
				echo json_encode(['status' => 1, 'message' => 'Fund relase row deleted successfully.']);
				exit;
			} else {
				echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
				exit;
			}
		} else {
			echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
			exit;
		}
	}

	public function deleteProjectNocRow()
	{

		$id = $this->input->post('id');
		if ($id) {
			// Load your model and delete the record
			$deleted = $this->CommonMdl->deleteRecord('tbl_project_noc', array('id' => $id));
			// echo $this->db->last_query();die;

			if ($deleted) {
				echo json_encode(['status' => 1, 'message' => 'Project Noc row deleted successfully.']);
				exit;
			} else {
				echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
				exit;
			}
		} else {
			echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
			exit;
		}
	}


	public function deleteProjectContactUserDataRow()
	{

		$id = $this->input->post('id');
		if ($id) {
			// Load your model and delete the record
			$deleted = $this->CommonMdl->deleteRecord('tbl_project_contact_user', array('id' => $id));
			// echo $this->db->last_query();die;

			if ($deleted) {
				echo json_encode(['status' => 1, 'message' => 'Project Contact row deleted successfully.']);
				exit;
			} else {
				echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
				exit;
			}
		} else {
			echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
			exit;
		}
	}

	public function deleteProjectFeature()
	{

		$id = $this->input->post('id');
		if ($id) {
			// Load your model and delete the record

			$data = ['is_deleted' => 2];
			$where = ['id' => $id];
			$res = $this->CommonMdl->updateData($data, $where, 'tbl_project_features');
			// echo $this->db->last_query();die;

			if ($res) {
				echo json_encode(['status' => 1, 'message' => 'Project Feature row deleted successfully.']);
				exit;
			} else {
				echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
				exit;
			}
		} else {
			echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
			exit;
		}
	}


	public function deleteProjectDocumentData()
	{

		$id = $this->input->post('id');
		if ($id) {
			// Load your model and delete the record
			$deleted = $this->CommonMdl->deleteRecord('tbl_project_documents', array('id' => $id));
			// echo $this->db->last_query();die;

			if ($deleted) {
				echo json_encode(['status' => 1, 'message' => 'Project Document row deleted successfully.']);
				exit;
			} else {
				echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
				exit;
			}
		} else {
			echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
			exit;
		}
	}

	public function deleteProjectProfilePhotoData()
	{

		$id = $this->input->post('id');
		if ($id) {
			// Load your model and delete the record
			$deleted = $this->CommonMdl->deleteRecord('tbl_project_profile_photos', array('id' => $id));
			// echo $this->db->last_query();die;

			if ($deleted) {
				echo json_encode(['status' => 1, 'message' => 'Project Photo row deleted successfully.']);
				exit;
			} else {
				echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
				exit;
			}
		} else {
			echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
			exit;
		}
	}

	public function deleteProjectPhotoData()
	{

		$id = $this->input->post('id');
		if ($id) {
			// Load your model and delete the record
			$deleted = $this->CommonMdl->deleteRecord('tbl_project_photo', array('id' => $id));
			// echo $this->db->last_query();die;

			if ($deleted) {
				echo json_encode(['status' => 1, 'message' => 'Project Photo row deleted successfully.']);
				exit;
			} else {
				echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
				exit;
			}
		} else {
			echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
			exit;
		}
	}

	public function deleteLocationData()
	{

		$id = $this->input->post('id');
		if ($id) {
			// Load your model and delete the record
			$deleted = $this->CommonMdl->deleteRecord('tbl_project_location_mapping', array('id' => $id));
			// echo $this->db->last_query();die;

			if ($deleted) {
				echo json_encode(['status' => 1, 'message' => 'Location deleted successfully.']);
				exit;
			} else {
				echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
				exit;
			}
		} else {
			echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
			exit;
		}
	}

	public function projectremarkedit()
	{
		$remarkId = $this->input->post('project_remark_id');
		$remarkText = $this->input->post('project_Remark');

		// Ensure both fields are present and not empty
		if (!empty($remarkId) && trim($remarkText) !== '') {
			$data = [
				'project_remark' => $remarkText
			];
			$where = ['id' => $remarkId];

			$res = $this->CommonMdl->updateData($data, $where, 'tbl_project_remark');

			if ($res) {
				echo json_encode(['status' => 1, 'message' => 'Remark updated successfully.']);
			} else {
				echo json_encode(['status' => 2, 'message' => 'Failed to update remark.']);
			}
		} else {
			echo json_encode(['status' => 3, 'message' => 'Invalid or missing input values.']);
		}
		exit;
	}



	public function projectnocAdd()
	{
		//print_r($this->input->post());
		$id                         = $this->input->post('noc_id');
		$dependency_type            = $this->input->post('dependency_type');
		$dependency_department_id   = $this->input->post('dependency_department_id');
		$noc_target_date            = $this->input->post('noc_target_date');
		$noc_description            = $this->input->post('noc_description');
		$noc_remark                 = $this->input->post('noc_remark');
		$noc_status                 = $this->input->post('noc_status');
		$project_id                 = decrypt($this->input->post('project_id'));
		$noc_completion_date        = $this->input->post('noc_completion_date');
		$noc_document = '';
		$noc_document_application = '';

		if (isset($_FILES['noc_document'])) {
			$noc_document = '';
			$this->upload->initialize(set_upload_options(LOCATION_DOCUMENT));
			if ($this->upload->do_upload('noc_document')) {
				$noc_document = $this->upload->data();
				$noc_document = $noc_document['file_name'];
			}
		}
		if (isset($_FILES['noc_document_application'])) {
			$noc_document_application = '';
			$this->upload->initialize(set_upload_options(LOCATION_DOCUMENT));
			if ($this->upload->do_upload('noc_document_application')) {
				$noc_document_application = $this->upload->data();
				$noc_document_application = $noc_document_application['file_name'];
			}
		}

		if ($id == '') {
			$data = [
				'project_id'                  => $project_id,
				'noc_type'                    => $dependency_type,
				'dependency_department_id'    => $dependency_department_id,
				'noc_description'             => $noc_description,
				'noc_target_date'             => $noc_target_date,
				'noc_remark'                  => $noc_remark,
				'noc_status'                  => $noc_status,
				'noc_completion_date'         => $noc_completion_date,
				'noc_document_application'    => $noc_document_application,
				'noc_document'                => $noc_document,
				'created_on'       => date('Y-m-d H:i:s'),
				'created_by'       =>  $this->session->userdata('cv_user_id'), // replace with actual session user ID
			];

			$res = $this->CommonMdl->insertRow($data, 'tbl_project_noc');
		} else {
			$data = [
				'noc_type'                      => $dependency_type,
				'dependency_department_id'      => $dependency_department_id,
				'noc_description'               => $noc_description,
				'noc_target_date'               => $noc_target_date,
				'noc_remark'                   =>  $noc_remark,
				'noc_status'                  => $noc_status,
				'noc_completion_date'         => $noc_completion_date,
				'updated_on'                   => date('Y-m-d H:i:s'),
				'updated_by'                    =>  $this->session->userdata('cv_user_id')  // replace with actual session user ID
			];

			if (!empty($noc_document)) {
				$data['noc_document'] = $noc_document;
			}

			if (!empty($noc_document_application)) {
				$data['noc_document_application'] = $noc_document_application;
			}

			$res = $this->CommonMdl->updateData($data, array('id' => $id), 'tbl_project_noc');
		}
		if ($res) {
			echo json_encode(['status' => 1, 'message' => 'Project NOC/Other Dependency Updated successfully.']);
		} else {
			echo json_encode(['status' => 2, 'message' => 'Failed to add Project NOC.']);
		}

		exit;
	}





	public function deleteTrack($project_track_id = 0)
	{


		$res = $this->CommonMdl->deleteRecord('tbl_project_track', array('project_track_id' => $this->input->post('project_track_id')));

		$this->CommonMdl->updateData(array('task_delete_status' => 'yes', 'updated_on' => date("Y-m-d H:i:s"), 'updated_by' => $this->session->userdata('cv_user_id')), array('project_track_id' => $this->input->post('project_track_id')), 'tbl_project_task');

		if ($res) {
			echo json_encode(['status' => 1, 'message' => 'Track deleted successfully.']);
			exit;
		} else {
			echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
			exit;
		}
	}


	public function deleteProject()
	{

		$project_id =  decrypt($this->input->post('project_id'));

		$data = [
			'is_deleted' => 1,
			'updated_on'   => date("Y-m-d H:i:s"),
			'updated_by'   => $this->session->userdata('cv_user_id')
		];
		$where = ['project_id' => $project_id];
		$deleteProjectDetails = $this->CommonMdl->updateData($data, $where, 'tbl_project');

		//	$deleteProjectDetails = $this->CommonMdl->getResult('tbl_project', '*', array('project_id' => $project_id));

		if ($deleteProjectDetails) {
			echo json_encode(['status' => 1, 'message' => 'Project deleted successfully.']);
			exit;
		} else {
			echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
			exit;
		}
		/*
			if ($deleteProjectDetails) {

				$DeleteProjectData = array('is_deleted' => 1,
				                           'updated_on' => date("Y-m-d H:i:s"),
										   'updated_by' => $this->session->userdata('cv_user_id'));

				$this->CommonMdl->updateData($DeleteProjectData, array('project_id' => $project_id), 'tbl_project');

				$DeleteProjectData['project_id'] = $project_id;

					// Start Insert User activities in user audit log table
					$user_audit_log_data = array(
						'action_on' => 'Project',
						'action_type' => 'Delete',
						'action' => 'You have Deleted Project ' . $deleteProjectDetails[0]->project_title . '.',
						'description' => json_encode($DeleteProjectData),
					);
					add_user_audit_log($user_audit_log_data);
					// End Insert User activities in user audit log table

				echo json_encode(['status' => 1, 'message' => 'Project deleted successfully.']);
				exit;
			} else {
				echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
				exit;
			}
				*/
	}



	public function deleteStage()
	{

		$res = $this->CommonMdl->deleteRecord('tbl_project_stage_mapping', array('project_stage_mapping_id' => $this->input->post('project_stage_mapping_id'), 'project_id' => $this->input->post('project_id')));
		## DELETE Track
		$tracks = $this->CommonMdl->getResult('tbl_project_track', '*', array('project_stage_id' => $this->input->post('project_stage_id'), 'project_id' => $this->input->post('project_id')));

		foreach ($tracks as $track) {
			$this->CommonMdl->updateData(array('task_delete_status' => 'yes', 'updated_on' => date("Y-m-d H:i:s"), 'updated_by' => $this->session->userdata('cv_user_id')), array('project_track_id' => $track->project_track_id), 'tbl_project_task');
		}

		$res2 = $this->CommonMdl->deleteRecord('tbl_project_track', array('project_id' => $this->input->post('project_id'), 'project_stage_id' => $this->input->post('project_stage_id')));

		if ($res) {
			$this->CommonMdl->updateData(array('task_delete_status' => 'yes', 'updated_on' => date("Y-m-d H:i:s"), 'updated_by' => $this->session->userdata('cv_user_id')), array('project_id' => $this->input->post('project_id'), 'project_stage_id' => $this->input->post('project_stage_id')), 'tbl_project_task');
			$this->CommonMdl->updateData(array('activity_delete_status' => 'yes', 'updated_on' => date("Y-m-d H:i:s"), 'updated_by' => $this->session->userdata('cv_user_id')), array('project_id' => $this->input->post('project_id'), 'project_stage_id' => $this->input->post('project_stage_id')), 'tbl_project_task_activity');
			echo json_encode(['status' => 1, 'message' => 'Stage deleted successfully.']);
			exit;
		} else {
			echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
			exit;
		}
	}

	

	


	public function Stage($project_stage_id = 0)
	{

		$data['stage'] =  $this->CommonMdl->getResult('tbl_project_stage', $clms = '*', $whr = '', array('col_name' => 'project_stage_id', 'order' => 'asc'));
		if ($project_stage_id != 0) {
			//echo $project_stage_id; die;
			$data['edit_stage'] = $this->CommonMdl->getRow('tbl_project_stage', '*', array('project_stage_id' => $project_stage_id));
			//echo $this->db->last_query(); die;
			if (empty($data['edit_stage'])) {
				redirect('master/stage');
			}
		}
		//print_data($data['edit_stage']);
		$this->load->view('masters/StageAddEditView', $data);
	}

	public function insertAndUpdateStageData($stage_id = 0)
	{
		//print_data($_POST);

		if (isset($_POST['stage_edit_id']) && !empty($_POST['stage_edit_id'])) {
			$existing_stage = $this->CommonMdl->getRow('tbl_project_stage', '*', array('stage_name' => $this->input->post('stage_name'), 'project_stage_id !=' => $this->input->post('stage_edit_id')));
			if (empty($existing_stage)) {
				if ($this->input->post('stage_status') == 0) {
					$stage_edit_id = $_POST['stage_edit_id'];
					$customQry = "SELECT tbl_project.project_title
						FROM tbl_project_stage_mapping
						LEFT JOIN tbl_project ON tbl_project.project_id = tbl_project_stage_mapping.project_id
						WHERE tbl_project_stage_mapping.project_stage_id=$stage_edit_id AND tbl_project.project_type='cv' GROUP BY tbl_project.project_id";
					$proListArr = $this->CommonMdl->rawQueryObj($customQry);
					//echo $this->db->last_query(); die;
					if (!empty($proListArr)) {
						$message = 'Stage mapped to below Project. Kindly inactivate these Centres to proceed';
						$this->session->set_flashdata('pro_list', $proListArr);
						$this->session->set_flashdata('is_error', 1);
						$this->session->set_flashdata('message', $message);
						redirect('master/stage/' . $stage_edit_id);
						exit;
					}
				}

				$data = array(
					'stage_name' => trim($this->input->post('stage_name')),
					'stage_status' => $this->input->post('stage_status'),
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $this->session->userdata('cv_user_id')
				);

				//$data = $this->security->xss_clean($data);

				$existing_stage = $this->CommonMdl->getRow('tbl_project_stage', '*', array('project_stage_id' => $_POST['stage_edit_id']));

				$response = $this->CommonMdl->updateData($data, array('project_stage_id' => $this->input->post('stage_edit_id')), 'tbl_project_stage');

				if ($response) {

					// Start Insert User activities in user audit log table
					$action_count = 0;
					$user_audit_log_action = '';
					if ($existing_stage->stage_name != $data['stage_name'] || $existing_stage->stage_status != $data['stage_status']) {

						$break = '';
						$user_audit_log_action = ' fields ';

						if ($existing_stage->stage_name != $data['stage_name']) {
							$user_audit_log_action .= $break . 'Name from ' . $existing_stage->stage_name . ' to ' . $data['stage_name'] . ' ';
							$break = 'and ';
							$action_count++;
						}


						if ($existing_stage->stage_status != $data['stage_status']) {
							$user_audit_log_action .= $break . 'Status from ' . (($existing_stage->stage_status == 1) ? 'Active' : 'Inactive') . ' to ' . (($data['stage_status'] == 1) ? 'Active' : 'Inactive') . ' ';
							$break = 'and ';
							$action_count++;
						}

						$audit_log_msg = 'You have updated the ' . $user_audit_log_action . ' in the stage ' . $existing_stage->stage_name . '.';

						if ($action_count < 2) {
							$audit_log_msg = str_replace("fields", "", $audit_log_msg);
						}

						$user_audit_log_data = array(
							'action_on' => 'Stage',
							'action_type' => 'update',
							'action' => $audit_log_msg,
							'description' => json_encode($existing_stage),
						);
						add_user_audit_log($user_audit_log_data);
					}

					// End Insert User activities in user audit log table
					$message = 'Stage has been updated successfully.';
				} else {
					$message = 'Something Went Wrong';
				}
			} else {
				$message = 'Stage name already exists';
				$this->session->set_flashdata('stage_name', $this->input->post('stage_name'));
				$this->session->set_flashdata('is_error', 1);
			}
		} else {

			$existing_stage = $this->CommonMdl->getRow('tbl_project_stage', '*', array('stage_name' => trim($this->input->post('stage_name'))));
			if (empty($existing_stage)) {
				$data = array(
					'stage_name' => trim($this->input->post('stage_name')),
					'stage_status' => $this->input->post('stage_status'),
					'created_on' => date("Y-m-d H:i:s"),
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $this->session->userdata('cv_user_id')
				);

				//$data = $this->security->xss_clean($data);

				$response =  $this->CommonMdl->insertRow($data, 'tbl_project_stage');

				if ($response) {

					// Start Insert User activities in user audit log table
					$user_audit_log_data = array(
						'action_on' => 'Stage',
						'action_type' => 'create',
						'action' => 'You have added new stage ' . $data['stage_name'] . '.',
						'description' => json_encode($data),
					);
					add_user_audit_log($user_audit_log_data);
					// End Insert User activities in user audit log table

					$message = 'Stage has been added successfully';
				} else {
					$message = 'Something Went Wrong';
				}
			} else {
				$message = 'Stage name already exists';
				$this->session->set_flashdata('stage_name', $this->input->post('stage_name'));
				$this->session->set_flashdata('is_error', 1);
			}
		}

		$this->session->set_flashdata('message', $message);
		redirect('master/stage');
	}



	function getArrKey($value, $array)
	{
		return (array_search($value, $array, true));
	}


	public function selectedAgencyUserListAjax()
	{
		//print_data($_POST);
		$new_agency_ids_arr = $this->input->post('new_agency_ids');
		$contact_user_id = $this->input->post('contact_user_id');
		$finance_contact_user_id = $this->input->post('finance_contact_user_id');
		$contractor_contact_user_id = $this->input->post('contractor_contact_user_id');

		$donorAgencyArrEdit = array();
		$donorAgencyArr = array();
		$userList = array();
		if (!empty($new_agency_ids_arr)) {
			$acency_ids = implode(",", $new_agency_ids_arr);
			$sql = "SELECT tbl_user.user_id,tbl_user.user_id,tbl_user.user_full_name, tbl_user.user_email, tbl_user.user_mobile, tbl_agency.agency_name
			FROM tbl_user
			JOIN tbl_agency on tbl_agency.agency_id=tbl_user.agency_id
			WHERE user_status=1 AND user_type='cv' AND tbl_user.agency_id IN ($acency_ids)";
			$userList = $this->CommonMdl->rawQuery($sql);
			//echo $this->db->last_query($sql);
		}
		$nodal_user_option_html = '<option value="">--Select User-- </option>';
		$finance_user_option_html = '<option value="">--Select User-- </option>';
		$contractor_user_option_html =  '<option value="">--Select User-- </option>';
		$i = 0;
		$nodal_user_option_blank = '';
		$finance_user_option_blank = '';
		$contractor_user_option_blank = '';

		if (!empty($userList)) {
			$i = 0;
			foreach ($userList as $userVal) {
				$i++;
				$user_id = $userVal['user_id'];
				$user_full_name = $userVal['user_full_name'];
				$agency_name = $userVal['agency_name'];
				$user_email = $userVal['user_email'];
				$user_mobile = $userVal['user_mobile'];
				$selected = '';
				if ($contact_user_id == $user_id) {
					$selected = 'selected';
				} else {
					$nodal_user_option_blank = 'yes';
				}
				$nodal_user_option_html .= '<option data-agency="' . $agency_name . '" data-email="' . $user_email . '" data-mobile="' . $user_mobile . '"  value="' . $user_id . '" ' . $selected . '>' . $user_full_name . '</option>';
				$selected2 = '';
				if ($finance_contact_user_id == $user_id) {
					$selected2 = 'selected';
				} else {
					$finance_user_option_blank = 'yes';
				}
				$finance_user_option_html .= '<option data-agency="' . $agency_name . '" data-email="' . $user_email . '" data-mobile="' . $user_mobile . '"  value="' . $user_id . '" ' . $selected2 . '>' . $user_full_name . '</option>';

				$selected3 = '';
				if ($contractor_contact_user_id == $user_id) {
					$selected2 = 'selected';
				} else {
					$contractor_user_option_blank = 'yes';
				}
				$contractor_user_option_html .= '<option data-agency="' . $agency_name . '" data-email="' . $user_email . '" data-mobile="' . $user_mobile . '"  value="' . $user_id . '" ' . $selected3 . '>' . $user_full_name . '</option>';
			}
		}

		$data['option_count'] = $i;
		$data['nodal_user_option_html'] = ($i > 0) ? $nodal_user_option_html : '';
		$data['nodal_user_option_blank'] = ($i > 0) ? $nodal_user_option_blank : '';
		$data['finance_user_option_html'] = ($i > 0) ? $finance_user_option_html : '';
		$data['finance_user_option_blank'] = ($i > 0) ? $finance_user_option_blank : '';
		$data['contractor_user_option_html'] = ($i > 0) ? $contractor_user_option_html : '';
		$data['contractor_user_option_blank'] = ($i > 0) ? $contractor_user_option_blank : '';
		echo json_encode($data);
		exit;
	}


	public function FundBreakUpAjax()
	{
		$project_id = decrypt($this->input->post('project_id'));
		$new_agency_ids_arr = $this->input->post('new_agency_ids');
		$proj = $this->db->query("SELECT budget_type FROM tbl_project WHERE project_id = $project_id")->row();

		if (!empty($proj->budget_type)) {
			$db_budget_types = explode(',', $proj->budget_type);
		} else {
			$db_budget_types = [];
		}

		if (isset($new_agency_ids_arr) && !empty($new_agency_ids_arr)) {
			$final_agency_ids = array_unique(array_merge($db_budget_types, $new_agency_ids_arr));
		} else {
			$final_agency_ids = $db_budget_types; // only DB values
		}
		$agencyIdString = implode(',', $final_agency_ids);


		$sqlFund = "SELECT dam.*,  ag.agency_id,  ag.agency_name
					FROM tbl_agency ag
					LEFT JOIN tbl_project_donar_agency_mapping dam ON dam.agency_id = ag.agency_id AND dam.project_id = $project_id
					WHERE FIND_IN_SET(ag.agency_id, '$agencyIdString')";

		$data['AgencyFundData'] = $this->CommonMdl->rawQuery($sqlFund);
		return $this->load->view('masters/add-project/FundBreakUpAjax', $data);
	}


	public function saveFundBreak()
	{
		$mapping_id     = $this->input->post("mapping_id");
		$project_id     =  decrypt($this->input->post("project_id"));
		$agency_id      = $this->input->post("agency_id");
		$sanction_amount = $this->input->post("sanction_amount");
		$new_agency_ids = $this->input->post("new_agency_ids");

		$now = date("Y-m-d H:i:s");
		$userId = $this->session->userdata('cv_user_id'); // logged user ID

		$budget_type = implode(",", $new_agency_ids);

		if (empty($new_agency_ids) || empty($project_id)) {
			echo json_encode(["status" => "error", "message" => "Invalid Data"]);
			return;
		}

		// Convert array to comma separated string
		$budget_type = implode(",", $new_agency_ids);
		// Update project table
		$this->db->where("project_id", $project_id)->update("tbl_project", ["budget_type" => $budget_type]);



		// ----------- UPDATE -------------
		if (!empty($mapping_id)) {

			$data = ["fund_sanctioned_amount" => $sanction_amount, "updated_on" => $now, "updated_by" => $userId];

			$this->db->where("donar_agency_mapping_id", $mapping_id)
				->update("tbl_project_donar_agency_mapping", $data);

			echo json_encode(["status" => "success", "message" => "Fund Update Successfully"]);
			return;
		}

		// ----------- INSERT -------------
		$data = [
			"project_id" => $project_id,
			"agency_id" => $agency_id,
			"fund_sanctioned_amount" => $sanction_amount,
			"created_on" => $now,
			"created_by" => $userId
		];

		$this->db->insert("tbl_project_donar_agency_mapping", $data);
		$new_id = $this->db->insert_id();

		echo json_encode([
			"status" => "success",
			"message" => "Fund Add Successfully",
			"new_mapping_id" => $new_id
		]);
	}



	// =========Backup 17-11-2025==================
	public function donorTableDataAjax()
	{

		$new_agency_ids_arr = $this->input->post('new_agency_ids');

		$donar_agency_id_arr = array();
		$donar_amount_donated_arr = array();
		$donar_amount_utilised_arr = array();
		$fund_sanctioned_amount_arr = array();
		$agencies = array();
		if (!empty($this->input->post('donar_agency_id_arr'))) {
			$donar_agency_id_arr = $this->input->post('donar_agency_id_arr');
		}
		if (!empty($this->input->post('donar_amount_donated_arr'))) {
			$donar_amount_donated_arr = $this->input->post('donar_amount_donated_arr');
		}
		if (!empty($this->input->post('fund_sanctioned_amount_arr'))) {
			$fund_sanctioned_amount_arr = $this->input->post('fund_sanctioned_amount_arr');
		}

		if (!empty($this->input->post('donar_amount_utilised_arr'))) {
			$donar_amount_utilised_arr = $this->input->post('donar_amount_utilised_arr');
		}
		if (!empty($new_agency_ids_arr)) {
			$acency_ids = 0;
			if (is_array($new_agency_ids_arr)) {
				$acency_ids = implode(",", $new_agency_ids_arr);
			}

			//$sql = "SELECT tbl_agency.agency_id, tbl_agency.agency_name FROM tbl_agency WHERE (tbl_agency.agency_role_id=5 OR tbl_agency.agency_role_id=4) AND tbl_agency.agency_id IN ($acency_ids)";
			$sql = "SELECT tbl_agency.agency_id, tbl_agency.agency_name FROM tbl_agency WHERE tbl_agency.agency_id IN ($acency_ids)";
			$agencies = $this->CommonMdl->rawQueryObj($sql);
		}
		// print_data($fund_sanctioned_amount_arr);
		$donorHTML_tr = '';
		$i = 0;
		if (!empty($donar_agency_id_arr)) {
			for ($k = 0; count($donar_agency_id_arr) > $k; $k++) {
				$i++;
				$donar_agency_id = @$donar_agency_id_arr[$k];
				$donar_amount_donated = @$donar_amount_donated_arr[$k];
				$donar_amount_utilised = @$donar_amount_utilised_arr[$k];
				$fund_sanctioned_amount = @$fund_sanctioned_amount_arr[$k];;

				$option_html = '';
				if (!empty($agencies)) {
					$emptyFlag = 'yes';
					foreach ($agencies as $agencyVal) {
						$selected = '';
						if ($agencyVal->agency_id == $donar_agency_id) {
							$selected = 'selected';
							$emptyFlag = 'no';
						}
						$option_html .= '<option value="' . $agencyVal->agency_id . '" ' . $selected . '> ' . $agencyVal->agency_name . '</option>';
					}
					if ($emptyFlag == 'yes' && $donar_agency_id != '') {
						$donar_amount_donated = '';
						$donar_amount_utilised = '';
						// $fund_sanctioned_amount = '';
					}
				}
				if (count($donar_agency_id_arr) == $i) {
					$mile_based_add = "block";
				} else {
					$mile_based_add = "none";
				}
				if (count($donar_agency_id_arr) != $i) {
					$mile_based_remove = "block";
				} else {
					$mile_based_remove = "";
				}
				$donorHTML_tr .= '
					 <tr class="tr_donor_agency">
						<td><span class="donor_sr">' . $i . '</span></td>
						<td>
							<select class="inner form-control nameofAgecy donar_agency_id" id="donar_agency_id" name="donar_agency_id[]">
								<option value="">  Select Funding Agency</option>
								' . $option_html . '
							</select>
							<span class="err_cls" id="err_donar_agency_id"></span>
						</td>
						<td>
							<input type="text" class="fund_sanctioned_amount form-control" id="fund_sanctioned_amount" name="fund_sanctioned_amount[]" value="' . $fund_sanctioned_amount . '" onkeypress="onlynumeric(event)">
							<span class="err_cls" id="err_fund_sanctioned_amount"></span>
						</td>
						<td  class="d-none">
							<input type="text" class="donar_amount_donated form-control" id="donar_amount_donated" name="donar_amount_donated[]" value="' . $donar_amount_donated . '" onkeypress="onlynumeric(event)">
							<span class="err_cls" id="err_donar_amount_donated"></span>
						</td>
						<td style="border-bottom: 1px solid #d5d5d5;border-right: 1px solid #d5d5d5;" class="d-none">
							<input type="text" class="disableCls donar_amount_utilised form-control" id="donar_amount_utilised" name="donar_amount_utilised[]" value="' . $donar_amount_utilised . '" onkeypress="onlynumeric(event)" readonly />
							<span class="err_cls" id="err_donar_amount_utilised"></span>
						</td>
						<td>
							<div class="flexRow">
								<div class="input-field add_sec_txt_tool mile_based_add" style="display:' . $mile_based_add . '">
									<span class="tooltips_hover relative" id="">
										 <i class="fa fa-plus-circle" style="color: #28a319;" aria-hidden="true"></i>
									</span>
								</div>
								<div class="input-field add_sec_txt_tool mile_based_remove" style="display:' . $mile_based_remove . '">
									<span class=" tooltips_hover relative">
										<i class="fas fa-trash-alt" style="color:red;"></i>
									</span>
								</div>
							</div>
						</td>
					</tr>';
			}
		}

		$data['no_of_rows'] = $i;
		$data['donorHTML_tr'] = ($i > 0) ? $donorHTML_tr : '';
		echo json_encode($data);
		exit;
	}


	public function sentInvoiceNotification($dataArr)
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
			if (isset($dataArr['invoice_id'])) {
				$invoice_id = $dataArr['invoice_id'];
			} else {
				$invoice_id = 0;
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
				'other_module_id' => $invoice_id,
				'notification_for' => 'invoice',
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

	public function getAgencyFYAmount()
	{
		if (isset($_POST) && !empty($_POST)) {
			$agency_edit_id = $_POST['agency_edit_id'];
			$financial_year = $_POST['financial_year'];
			$FYAmount = $this->db->query("SELECT donor_amount FROM tbl_agency_fy_amount WHERE agency_id=$agency_edit_id AND financial_year='" . $financial_year . "'")->row();
			//echo $this->db->last_query();
			//print_Data($FYAmount);
			if (!empty($FYAmount)) {
				echo $FYAmount->donor_amount;
				exit;
			} else {
				echo '';
				exit;
			}
		}
	}


	public function uploadProRelevantDoc()
	{
		$document_type = $_POST['upload_master_doc'];
		$field_name = $_POST['field_name'];
		$temp_doc_id = rand(0000, 9999);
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
				$config['upload_path'] = 'uploads/pro-doc/';
				$uploadedFiles = uploadFile('file1', $config);
				if ($uploadedFiles['status'] == 1) {
					$sewerageImageFiles_detail['project_image_name'] = $uploadedFiles['data'];
					$img = base_url() . $uploadedFiles['data'];
					$label_icon = '<i class="fa fa-file-pdf-o" aria-hidden="true"></i>';
					if ($document_type == 'jpg' || $document_type == 'jpeg' || $document_type == 'png') {
						$label_icon = '<i class="fa fa-image" aria-hidden="true"></i>';
					} else if ($document_type == 'docx' || $document_type == 'doc' || $document_type == 'dox' || $document_type == 'docs' || $document_type == 'DOX' || $document_type == 'DOCS') {
						$label_icon = '<i class="fa fa-file-word-o" aria-hidden="true"></i>';
					}
					//$html .='<div class=" mb-1 dummy_images"><div class="relative "><div class="boxs1"><li class="box_styles relative"><input type="hidden" name="selected_master_doc_id[]" value="' . $master_doc_id .'" ><input type="hidden" name="master_doc_name[]" value="' . $uploadedFiles['data'] . '" ><a href="' . $img . '" target="_balnk">'. $label_icon .'</a><i class="fa fa-close close_crosssa" id="removeRelevantDoc" data-uniqueDocId="0" style="display: block;"></i></li></div></div></div>';
					$html .= '<li class=" p-0 bg-transparent border-0"><input type="hidden" name="' . $field_name . '[]" value="' . $uploadedFiles['data'] . '"> <div class="relative boxs_doc rounded-2 "> <div class="boxs_doc border border-1 rounded-2 px-2 py-1"> <a href="' . $img . '" target="_blank">' . $label_icon . '</a> <i class="fa fa-close close_crosssa" id="removeRelevantDoc" data-uniqueDocId="' . $temp_doc_id . '" data-fieldname="' . $field_name . '" style="display: block;"></i></div> </div> </li>';
				}
			}
		}
		$html .= '';
		echo $html;
	}

	public function Groups()
	{
		$this->load->view('masters/add-group-project/GroupAddViewList');
	}

	public function addGroupProject()
	{
		$where = array('project_type' => 'cv');
		if ($this->input->get('status') != '') {
			$where['project_status'] = $this->input->get('status');
		}
		$projects =  $this->CommonMdl->getResult('tbl_project', $clms = '*', $where, array('col_name' => 'project_title', 'order' => 'ASC'));
		$data = [];
		$data['projectsArr'] = $projects;
		$data['agencies'] =  $this->CommonMdl->getResult('tbl_agency');
		$this->load->view('masters/add-group-project/AddGroupProject', $data);
	}

	public function insertAndUpdateGroupProjectData()
	{

		$group_edit_id = $this->input->post('group_edit_id');
		if (null !== $group_edit_id && $group_edit_id) {
			//update section
			$group_name = $this->input->post('group_name');
			$primary_project_id = $this->input->post('primary_project_id');
			$secondary_project_ids = $this->input->post('seconday_project_ids');
		} else {
			//insert section
			$group_name = $this->input->post('group_name');
			$primary_project_id = $this->input->post('primary_project_id');
			$secondary_project_ids = $this->input->post('seconday_project_ids');

			// Fetch primary project data
			$primary_project = $this->db->get_where('tbl_project', ['project_id' => $primary_project_id])->row_array();

			if (!empty($primary_project)) {
				// Remove project_id from primary project data
				unset($primary_project['project_id']);

				// Duplicate for each secondary project ID
				foreach ($secondary_project_ids as $secondary_id) {
					$new_project_data = $primary_project;
					$new_project_data['project_id'] = $secondary_id;
					$this->db->insert('tbl_project', $new_project_data);
				}
				echo "Secondary projects copied successfully!";
			} else {
				echo "Primary project not found.";
			}
		}
	}
	//get budget type option
	public function getBudgetTypeOptionDynamic()
	{
		$selectedAgencyIdsArr = $this->input->post('selected_agency_ids');
		$alreadyAgencyIdsSelectedArr = $this->input->post('already_agency_ids_selected');

		$agencyIds = !empty($selectedAgencyIdsArr) ? implode(',', $selectedAgencyIdsArr) : '';

		$sql = "SELECT * FROM `tbl_agency` WHERE `agency_role_id` = 5 AND `agency_status` = 1";

		if (!empty($agencyIds)) {
			$sql .= " OR agency_id IN ($agencyIds)";
		}
		$budgetAgencies = $this->CommonMdl->rawQueryObj($sql);

		$optionHtml = '';
		if (!empty($budgetAgencies)) {
			if (!empty($alreadyAgencyIdsSelectedArr) && !is_array($alreadyAgencyIdsSelectedArr)) {
				$alreadyAgencyIdsSelectedArr = explode(',', $alreadyAgencyIdsSelectedArr);
			}

			foreach ($budgetAgencies as $agency) {
				$selected = (!empty($alreadyAgencyIdsSelectedArr) && in_array($agency->agency_id, $alreadyAgencyIdsSelectedArr)) ? 'selected' : '';
				$optionHtml .= '<option value="' . $agency->agency_id . '" ' . $selected . '>' . $agency->agency_name . '</option>';
			}
		}
		echo $optionHtml;
	}

	
	public function getMonitoringListingTable()
	{
		$department_id  = $this->input->post('department_id') ?? [];
		$project_id  = $this->input->post('project_id');
		$is_critical  = $this->input->post('is_critical');
		$project_districts_id  = $this->input->post('project_districts_id');
		$project_category_id  = $this->input->post('project_category_id');
		$project_priority  = $this->input->post('project_priority');
		$national_priority  = $this->input->post('national_priority');
		$infrastructure_type  = $this->input->post('infrastructure_type');
		$monitoring_time  = $this->input->post('monitoring_time');
		$committee_approval  = $this->input->post('committee_approval');
		$mantri_approval  = $this->input->post('mantri_approval');
		$sfc_efc_psc_type  = $this->input->post('sfc_efc_psc_type');
		$sfc_efc_psc_approvals  = $this->input->post('sfc_efc_psc_approvals');
		$dpr_status  = $this->input->post('dpr_status');
		$technical_sanction  = $this->input->post('technical_sanction');
		$administrative_sanction  = $this->input->post('administrative_sanction');
		$tender_published  = $this->input->post('tender_published');
		$technical_evaluation  = $this->input->post('technical_evaluation');
		$financial_evaluation  = $this->input->post('financial_evaluation');
		$financial_sanction  = $this->input->post('financial_sanction');
		$loi_issued  = $this->input->post('loi_issued');
		$agreement_signed  = $this->input->post('agreement_signed');
		$work_order_issued  = $this->input->post('work_order_issued');

		$last_updated  = $this->input->post('last_updated');
		$start_date  = $this->input->post('start_date');
		$end_date  = $this->input->post('end_date');
		$pageSize = $this->input->post('pageSize');

		if ($start_date != '') {
			$start_date = date('Y-m-d', strtotime($start_date));
		}
		if ($end_date != '') {
			$end_date = date('Y-m-d', strtotime($end_date));
		}

		$progressArr = [];
		$tenderCallArr = [];

		$whereCondi = "";
		$userId = $this->session->userdata('cv_user_id');
		$whereCondi .= " AND tbl_project.project_id IN (
			SELECT project_id FROM tbl_user_project
			WHERE user_id = '$userId' AND allowed_status = 1
		) ";

		if (!empty($department_id)) {
			$department_ids = implode(',', $department_id);
			if ($department_ids != '') {
				$whereCondi .= " AND (tbl_project.project_department_id IN($department_ids) OR tbl_project.executing_agency_id IN($department_ids))";
			}
		}

		if ($project_id > 0) {
			$whereCondi .= " AND tbl_project.project_id='$project_id'";
		}

		if (isset($is_critical) && $is_critical != '') {
			$whereCondi .= " AND tbl_project.is_critical_project = '$is_critical'";
		}

		if (isset($project_districts_id) && $project_districts_id != '') {
			$whereCondi .= " AND tbl_project.project_districts_id = '$project_districts_id'";
		}

		if ($project_category_id != '') {
			$whereCondi .= " AND tbl_project.project_category_id = '$project_category_id'";
		}

		if ($project_priority != '' && $project_priority != '--Select--') {
			$whereCondi .= " AND tbl_project.project_priority=$project_priority";
		}

		if ($national_priority != '' && $national_priority != '--Select--') {
			$whereCondi .= " AND tbl_project.national_priority=$national_priority";
		}

		if ($infrastructure_type != '' && $infrastructure_type != '--Select--') {
			$whereCondi .= " AND tbl_project.infrastructure_type=$infrastructure_type";
		}

		if ($monitoring_time != '' && $monitoring_time != '--Select--') {
			$whereCondi .= " AND tbl_project.monitoring_time=$monitoring_time";
		}

		if ($committee_approval != '' && $committee_approval != '--Select--') {
			$whereCondi .= " AND tbl_project.committee_approval=$committee_approval";
		}

		if ($mantri_approval != '' && $mantri_approval != '--Select--') {
			$whereCondi .= " AND tbl_project.mantri_approval=$mantri_approval";
		}
		if ($sfc_efc_psc_type != '' && $sfc_efc_psc_type != '--Select--') {
			$whereCondi .= " AND tbl_project.sfc_efc_psc_type=$sfc_efc_psc_type";
		}
		if ($sfc_efc_psc_approvals != '' && $sfc_efc_psc_approvals != '--Select--') {
			$whereCondi .= " AND tbl_project.sfc_efc_psc_approvals=$sfc_efc_psc_approvals";
		}
		if ($dpr_status != '' && $dpr_status != '--Select--') {
			$whereCondi .= " AND tbl_project.dpr_status=$dpr_status";
		}
		if ($technical_sanction != '' && $technical_sanction != '--Select--') {
			$whereCondi .= " AND tbl_project.technical_sanction=$technical_sanction";
		}
		if ($administrative_sanction != '' && $administrative_sanction != '--Select--') {
			$whereCondi .= " AND tbl_project.administrative_sanction=$administrative_sanction";
		}
		if ($tender_published != '' && $tender_published != '--Select--') {
			$whereCondi .= " AND tbl_project.tender_published=$tender_published";
		}
		if ($technical_evaluation != '' && $technical_evaluation != '--Select--') {
			$whereCondi .= " AND tbl_project.technical_evaluation=$technical_evaluation";
		}
		if ($financial_evaluation != '' && $financial_evaluation != '--Select--') {
			$whereCondi .= " AND tbl_project.financial_evaluation=$financial_evaluation";
		}
		if ($financial_sanction != '' && $financial_sanction != '--Select--') {
			$whereCondi .= " AND tbl_project.financial_sanction=$financial_sanction";
		}

		if ($loi_issued != '' && $loi_issued != '--Select--') {
			$whereCondi .= " AND tbl_project.loi_issued=$loi_issued";
		}
		if ($agreement_signed != '' && $agreement_signed != '--Select--') {
			$whereCondi .= " AND tbl_project.agreement_signed=$agreement_signed";
		}
		if ($work_order_issued != '' && $work_order_issued != '--Select--') {
			$whereCondi .= " AND tbl_project.work_order_issued=$work_order_issued";
		}

		if ($start_date != '' && $end_date != '') {
			$whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_completion_date <= '$end_date'";
		} elseif ($start_date != '') {
			$whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_start_date != '0000-00-00'";
		} elseif ($end_date != '') {
			$whereCondi .= " AND tbl_project.project_completion_date <= '$end_date' AND tbl_project.project_completion_date != '0000-00-00'";
		}

		if (!empty($last_updated)) {
			if ($last_updated == '7') {
				$whereCondi .= " AND DATEDIFF(NOW(), tbl_project.updated_on) <= 7 ";
			} elseif ($last_updated == '8-15') {
				$whereCondi .= " AND DATEDIFF(NOW(), tbl_project.updated_on) BETWEEN 8 AND 15 ";
			} elseif ($last_updated == '16-30') {
				$whereCondi .= " AND DATEDIFF(NOW(), tbl_project.updated_on) BETWEEN 16 AND 30 ";
			} elseif ($last_updated == '30+') {
				$whereCondi .= " AND DATEDIFF(NOW(), tbl_project.updated_on) > 30 ";
			}
		}

		$whereCondi .= " AND tbl_project.is_deleted = 0";

		$count_sql = "SELECT COUNT(DISTINCT tbl_project.project_id) as total
					FROM tbl_project
					LEFT JOIN tbl_project_task t
						ON t.project_id = tbl_project.project_id AND t.task_delete_status = 'no'
					WHERE 1 $whereCondi";
		$total_rows = $this->CommonMdl->rawQueryObj($count_sql)[0]->total ?? 0;

		$limit = $pageSize;
		$page = $this->input->get('page');
		$page = (!empty($page) && is_numeric($page) && $page > 0) ? (int)$page : 1;

		$offset = ($page - 1) * $limit;

		$this->load->helper('paginator_helper');

		$pagination_links = generate_pagination($this, 'master/getMonitoringListingTable', $total_rows, $limit);

		$sql = "SELECT tbl_project.* ,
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
				ORDER BY tbl_project.project_title ASC
				LIMIT $offset, $limit";

		$data["projects"] = $this->CommonMdl->rawQueryObj($sql);




		$data["offset"] = $offset;

		if (!empty($data["projects"])) {
			foreach ($data["projects"] as $proVal) {


				$proTitleArr[$proVal->project_id] = $proVal->project_title;

				$getKMLOfProject = $this->CommonMdl->getResult('tbl_project_location_mapping', '*', array('project_id' => $proVal->project_id));

				$proVal->kmlProjectCount =  (!empty($getKMLOfProject) && count($getKMLOfProject) > 0) ? count($getKMLOfProject) : 'No';

				

				$progressArr[$proVal->project_id]['physical_progress'] = ($proVal->physical_progress != '' && $proVal->physical_progress > 0) ? number_format($proVal->physical_progress, 2) : 0;

				$progressArr[$proVal->project_id]['requiredPhysicalPercentage'] = ($proVal->requiredPhysicalPercentage != '' && $proVal->requiredPhysicalPercentage > 0) ? number_format($proVal->requiredPhysicalPercentage, 2) : 0;

				$progressArr[$proVal->project_id]['actual_end_date'] = !empty($proVal->calculated_actual_end_date) ? date('Y-m-d', strtotime($proVal->calculated_actual_end_date))  : '';

				$progressArr[$proVal->project_id]['Planned_end_date'] =  !empty($proVal->calculated_expectedEndDateValue) ? date('Y-m-d', strtotime($proVal->calculated_expectedEndDateValue)) :  $progressArr[$proVal->project_id]['actual_end_date'];




				$proVal->districtNames = '';
				$getDistrictIDS = (!empty($proVal->project_districts_id) && $proVal->project_districts_id != '') ? explode(",", $proVal->project_districts_id) : [];
				if (!empty($getDistrictIDS)) {
					foreach ($getDistrictIDS as $dkey => $district) {
						$proVal->districtNames .= ($dkey == 0 ? '' : ', ') . getDistrictName($district);
					}
				}
				$proVal->mp_data = getLatestManpowerMachineryData($proVal->project_id);
				$proVal->photoInfo = get_last_photo_task_activity_info($proVal->project_id);
				$tenderPublishedArr = getTenderUpdatedCallByProjectId($proVal->project_id);
				if (!empty($tenderPublishedArr)) {
					$tenderCallArr[$proVal->project_id] = [
						'cntcall' => $tenderPublishedArr->cntCall,
						'callStatus' => $tenderPublishedArr->tender_successful
					];
				}
			}
			$data['proTitleArr'] = $proTitleArr ?? [];
			$data['progressArr'] = $progressArr;
			$data['tenderCallArr'] = $tenderCallArr;
		} else {
			$data['projects'] = [];
			$data['proTitleArr'] = [];
			$data['progressArr'] = [];
		}

		$data['pagination'] = '<div id="ajaxPagination" >' . $this->pagination->create_links() . '</div>';


		echo $this->load->view('masters/ajax/monitorTableListing', $data, TRUE);
	}


	public function downloadMonitoringPDF()
	{

		$department_id  = $this->input->post('department_id') ?? [];
		$project_id  = $this->input->post('project_id');
		$is_critical  = $this->input->post('is_critical');
		$project_category_id  = $this->input->post('project_category_id');
		$last_updated  = $this->input->post('last_updated');
		$start_date  = $this->input->post('start_date');
		$end_date  = $this->input->post('end_date');

		if ($start_date != '') {
			$start_date = date('Y-m-d', strtotime($start_date));
		}
		if ($end_date != '') {
			$end_date = date('Y-m-d', strtotime($end_date));
		}

		$progressArr = [];
		$tenderCallArr = [];

		$whereCondi = "";
		$userId = $this->session->userdata('cv_user_id');
		$whereCondi .= " AND tbl_project.project_id IN (
			SELECT project_id FROM tbl_user_project
			WHERE user_id = '$userId' AND allowed_status = 1
		) ";

		if (!empty($department_id)) {
			$department_ids = implode(',', $department_id);
			if ($department_ids != '') {
				$whereCondi .= " AND (tbl_project.project_department_id IN($department_ids) OR tbl_project.executing_agency_id IN($department_ids))";
			}
		}

		if ($project_id > 0) {
			$whereCondi .= " AND tbl_project.project_id='$project_id'";
		}

		if (isset($is_critical) && $is_critical != '') {
			$whereCondi .= " AND tbl_project.is_critical_project = '$is_critical'";
		}

		if ($project_category_id != '') {
			$whereCondi .= " AND tbl_project.project_category_id = '$project_category_id'";
		}

		if ($start_date != '' && $end_date != '') {
			$whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_completion_date <= '$end_date'";
		} elseif ($start_date != '') {
			$whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_start_date != '0000-00-00'";
		} elseif ($end_date != '') {
			$whereCondi .= " AND tbl_project.project_completion_date <= '$end_date' AND tbl_project.project_completion_date != '0000-00-00'";
		}

		if (!empty($last_updated)) {
			if ($last_updated == '7') {
				$whereCondi .= " AND DATEDIFF(NOW(), tbl_project.updated_on) <= 7 ";
			} elseif ($last_updated == '8-15') {
				$whereCondi .= " AND DATEDIFF(NOW(), tbl_project.updated_on) BETWEEN 8 AND 15 ";
			} elseif ($last_updated == '16-30') {
				$whereCondi .= " AND DATEDIFF(NOW(), tbl_project.updated_on) BETWEEN 16 AND 30 ";
			} elseif ($last_updated == '30+') {
				$whereCondi .= " AND DATEDIFF(NOW(), tbl_project.updated_on) > 30 ";
			}
		}

		$whereCondi .= " AND tbl_project.is_deleted = 0";






		$sql = "SELECT tbl_project.* ,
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
		//  echo $sql; die;
		$data["projects"] = $this->CommonMdl->rawQueryObj($sql);

		if (!empty($data["projects"])) {
			foreach ($data["projects"] as $proVal) {
				$proTitleArr[$proVal->project_id] = $proVal->project_title;


				$physicalProgressArr = projectPhysicalProgressNew($proVal->project_id);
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
			$data['proTitleArr'] = $proTitleArr ?? [];
			$data['progressArr'] = $progressArr;
			$data['tenderCallArr'] = $tenderCallArr;
		} else {
			$data['projects'] = [];
			$data['proTitleArr'] = [];
			$data['progressArr'] = [];
		}


		// Tumhara jo HTML table ban raha tha (monitorTableListing.php), wahi load karo
		echo	$html = $this->load->view('masters/ajax/pdf-monitorTableListing', $data, TRUE);
		//  include_once(FCPATH . 'vendor/mpdfv2/lib/autoload.php');
		// //  mPDF Load karo
		// $mpdf = new \Mpdf\Mpdf();
		// $mpdf->WriteHTML('<h2 style="text-align:center;">Monitoring Project Report</h2>');
		// $mpdf->WriteHTML($html);
		// ob_end_clean();
		// // PDF Download karao
		// $mpdf->Output("Monitoring_Report.pdf", "I");  // "D" = download, "I" = browser me open
	}


	public function department_pro_list()
	{
		$data = array();

		$department_idArr = $this->input->post('department_id') ?? [];
		$project_id = $this->input->post('project_id');
		$is_critical = $this->input->post('is_critical');
		$project_category_id = $this->input->post('project_category_id');
		$start_date = $this->input->post('start_date');
		$end_date = $this->input->post('end_date');

		if ($start_date != '') {
			$start_date = date('Y-m-d', strtotime($start_date));
		}
		if ($end_date != '') {
			$end_date = date('Y-m-d', strtotime($end_date));
		}
		// $project_list = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $department_id);

		$userId = $this->session->userdata('cv_user_id');

		$whereCondi = ' AND tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1 ) ';

		if (!empty($department_idArr)) {
			$department_ids = implode(',', $department_idArr);
			if ($department_ids != '') {
				$whereCondi .= " AND (tbl_project.project_department_id IN ($department_ids) OR tbl_project.executing_agency_id IN ($department_ids))";
			}
		}
		if ($project_id > 0) {
			$whereCondi .= " AND tbl_project.project_id='$project_id'";
		}
		if (isset($is_critical) && $is_critical != '') {
			$whereCondi .= " AND tbl_project.is_critical_project=$is_critical";
		}
		if ($project_category_id > 0) {
			$whereCondi .= " AND tbl_project.project_category_id='$project_category_id'";
		}
		if ($start_date != '' && $end_date != '') {
			$whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_completion_date <= '$end_date'";
		} elseif ($start_date != '') {
			$whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_start_date != '0000-00-00'";
		} elseif ($end_date != '') {
			$whereCondi .= " AND tbl_project.project_completion_date <= '$end_date' AND tbl_project.project_completion_date != '0000-00-00'";
		}

		$sql = "SELECT  tbl_project.* FROM  `tbl_project` WHERE 1 $whereCondi ORDER BY `tbl_project`.`project_title` ASC";
		// echo $sql;
		// die;

		$project_list = $this->CommonMdl->rawQueryObj($sql);

		$project_list_option = '<option value="" data-id="0">All Projects</option>';
		if (!empty($project_list)) {
			$selectedProjectId = '';
			foreach ($project_list as $proVal) {
				$selected = ($project_id == $proVal->project_id) ? ' selected' : '';

				$project_list_option .= '<option value="' . $proVal->project_id . '" data-id="' . $proVal->project_id . '"' . $selectedProjectId . '>' . $proVal->project_title . '</option>';
			}
		}
		$data['project_list_option'] = $project_list_option;


		$sqlCate = "SELECT tbl_project_category.project_category_id,tbl_project_category.category_name FROM `tbl_project_category` LEFT JOIN tbl_project ON tbl_project.project_category_id = tbl_project_category.project_category_id WHERE tbl_project_category.`category_status` = 1 AND tbl_project_category.`category_delete_status` = 'no' $whereCondi";
		$CategoryListArr = $this->CommonMdl->rawQueryObj($sqlCate);
		// echo $sqlCate;die;
		$project_category_option = '<option value="" data-id="0">All Category</option>';
		if (!empty($CategoryListArr)) {
			$selectedCate = '';
			foreach ($CategoryListArr as $deptData) {
				$projectCategoryArr[$deptData->project_category_id] = $deptData->category_name;

				// Add selected attribute if $projectCategoryId matches
				$selectedCate = ($project_category_id == $deptData->project_category_id) ? ' selected' : '';

				$project_category_option .= '<option value="' . $deptData->project_category_id . '" data-id="' . $deptData->project_category_id . '"' . $selectedCate . '>' . $deptData->category_name . '</option>';
			}
		}
		$data['project_category_option'] = $project_category_option;


		echo json_encode($data);
		exit;
	}

	

	public function saveTenderSuccessfullNo()
	{
		// echo "<pre>";print_r($_POST);
		$project_id = decrypt($this->input->post('project_id'));
		$user_id = $this->session->userdata('cv_user_id');


		$suffix_fields = [
			'tender_code',
			'radio_tender_published',
			'tender_published_date',
			'tender_closing_date',
			'radio_technical_evaluation',
			'technical_evaluation_date',
			'radio_financial_evaluation',
			'financial_evaluation_date',
			'radio_financial_sanction',
			'tender_financial_sanction_amount',
			'financial_sanction_date',
			'radio_tender_successful',
			'tender_reason'
		];

		$tenderData = [];
		foreach ($suffix_fields as $field) {
			$tenderData[$field] = $this->input->post($field) ?? null;
		}

		// Date formatting helper
		$formatDate = fn($date) => !empty($date) ? date('Y-m-d', strtotime($date)) : null;
		if (isset($tenderData['radio_tender_published']) && $tenderData['radio_tender_published'] == 1) {

			// Final insert/update array
			$dataToSave = [
				'project_id' => $project_id,
				'updated_on' => date("Y-m-d H:i:s"),
				'created_by' => $user_id,
				'updated_by' => $user_id,
				'tender_published' => $tenderData['radio_tender_published'] ?? null,
				'tender_code' => $tenderData['tender_code'] ?? '',
				'tender_financial_sanction_amount' => $tenderData['tender_financial_sanction_amount'] ?? '',
				'tender_published_date' => $formatDate($tenderData['tender_published_date']),
				'tender_closing_date' => $formatDate($tenderData['tender_closing_date']),
				'technical_evaluation' => in_array($tenderData['radio_technical_evaluation'], ['0', '1']) ? (int)$tenderData['radio_technical_evaluation'] : null,
				'technical_evaluation_date' => $formatDate($tenderData['technical_evaluation_date']),
				'financial_evaluation' => in_array($tenderData['radio_financial_evaluation'], ['0', '1']) ? (int)$tenderData['radio_financial_evaluation'] : null,
				'financial_evaluation_date' => $formatDate($tenderData['financial_evaluation_date']),
				'financial_sanction' => in_array($tenderData['radio_financial_sanction'], ['0', '1']) ? (int)$tenderData['radio_financial_sanction'] : null,
				'financial_sanction_date' => $formatDate($tenderData['financial_sanction_date']),
				'tender_successful' => is_numeric($tenderData['radio_tender_successful']) ? (int)$tenderData['radio_tender_successful'] : null,
				'tender_reason' => $tenderData['tender_reason'] ?? ''
			];

			//	print_r($dataToSave);die;
			$edit_id = $this->input->post('edit_id');

			$tender_id = 0;
			if (!empty($edit_id)) {
				$tender_id = $edit_id;
				// echo $tender_id;die;
				//delete first and then insert
				$this->db->where('tender_id', $tender_id);
				$this->db->update('tbl_project_docs', [
					'is_delete' => 1
				]);

				$this->CommonMdl->updateData($dataToSave, ['id' => $edit_id], 'tbl_project_add_new_call');
			} else {
				$this->db->insert('tbl_project_add_new_call', $dataToSave);
				$tender_id = $this->db->insert_id();
			}

			// Save document values
			$project_doc_data = [];

			foreach (['tender_published_doc_arr', 'financial_doc_arr'] as $docField) {
				$docs = $this->input->post($docField);
				if (!empty($docs)) {
					foreach ($docs as $doc) {
						$project_doc_data[] = [
							'project_id' => $project_id,
							'tender_id' => $tender_id,
							'doc_field_name' => $docField,
							'doc_field_value' => $doc,
							'created_on' => date("Y-m-d H:i:s"),
							'created_by' => $user_id
						];
					}
				}
			}
			if (!empty($project_doc_data)) {
				$this->db->insert_batch('tbl_project_docs', $project_doc_data);
			}
		}
		echo json_encode(['status' => true, 'message' => 'Tender data saved successfully.']);
	}

	public function category($project_category_id = 0)
	{

		$data['category'] =  $this->CommonMdl->getResult('tbl_project_category', $clms = '*', array('category_delete_status' => 'no'), array('col_name' => 'project_category_id', 'order' => 'asc'));
		if ($project_category_id != 0) {
			//echo $project_category_id; die;
			$data['edit_category'] = $this->CommonMdl->getRow('tbl_project_category', '*', array('project_category_id' => $project_category_id));
			//echo $this->db->last_query(); die;
			if (empty($data['edit_category'])) {
				redirect('master/category');
			}
		}
		// print_data($data);
		$this->load->view('masters/CategoryAddEditView', $data);
	}

	public function insertAndUpdateCategoryData($category_id = 0)
	{
		if (isset($_POST['category_edit_id']) && !empty($_POST['category_edit_id'])) {
			$existing_category = $this->CommonMdl->getRow('tbl_project_category', '*', array('category_name' => $this->input->post('category_name'), 'project_category_id !=' => $this->input->post('category_edit_id')));
			if (empty($existing_category)) {
				$data = array(
					'category_name' => trim($this->input->post('category_name')),
					'category_status' => $this->input->post('category_status'),
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $this->session->userdata('cv_user_id')
				);
				//$data = $this->security->xss_clean($data);
				if (isset($_FILES['category_icon'])) {
					$category_icon = '';
					$this->upload->initialize(set_upload_options(CATEGORY_ICON));
					if ($this->upload->do_upload('category_icon')) {
						$fileNmae = $this->upload->data();
						$category_icon =  $fileNmae['file_name'];
						$data['category_icon'] = $category_icon;
					}
				}


				if (isset($_FILES['category_report_format'])) {
					$category_report_format = '';
					$this->upload->initialize(set_upload_options(CATEGORY_ICON));
					if ($this->upload->do_upload('category_report_format')) {
						$fileNmae = $this->upload->data();
						$category_report_format =  $fileNmae['file_name'];
						$data['category_report_format'] = $category_report_format;
					}
				}

				//print_r($data);die;

				$existing_category = $this->CommonMdl->getRow('tbl_project_category', '*', array('project_category_id' => $_POST['category_edit_id']));

				$response = $this->CommonMdl->updateData($data, array('project_category_id' => $this->input->post('category_edit_id')), 'tbl_project_category');

				if ($response) {

					// Start Insert User activities in user audit log table
					$action_count = 0;
					$user_audit_log_action = '';
					if ($existing_category->category_name != $data['category_name'] || $existing_category->category_status != $data['category_status']) {

						$break = '';
						$user_audit_log_action = ' fields ';

						if ($existing_category->category_name != $data['category_name']) {
							$user_audit_log_action .= $break . 'Name from ' . $existing_category->category_name . ' to ' . $data['category_name'] . ' ';
							$break = 'and ';
							$action_count++;
						}


						if ($existing_category->category_status != $data['category_status']) {
							$user_audit_log_action .= $break . 'Status from ' . (($existing_category->category_status == 1) ? 'Active' : 'Inactive') . ' to ' . (($data['category_status'] == 1) ? 'Active' : 'Inactive') . ' ';
							$break = 'and ';
							$action_count++;
						}

						$audit_log_msg = 'You have updated the ' . $user_audit_log_action . ' in the Category ' . $existing_category->category_name . '.';

						if ($action_count < 2) {
							$audit_log_msg = str_replace("fields", "", $audit_log_msg);
						}

						$user_audit_log_data = array(
							'action_on' => 'Category',
							'action_type' => 'update',
							'action' => $audit_log_msg,
							'description' => json_encode($existing_category),
						);
						add_user_audit_log($user_audit_log_data);
					}

					// End Insert User activities in user audit log table
					$message = 'Category has been updated successfully.';
				} else {
					$message = 'Something Went Wrong';
				}
			} else {
				$message = 'category name already exists';
				$this->session->set_flashdata('category_name', $this->input->post('category_name'));
				$this->session->set_flashdata('is_error', 1);
			}
		} else {

			$existing_category = $this->CommonMdl->getRow('tbl_project_category', '*', array('category_name' => trim($this->input->post('category_name'))));
			if (empty($existing_category)) {
				$data = array(
					'category_name' => trim($this->input->post('category_name')),
					'category_status' => $this->input->post('category_status'),
					'created_on' => date("Y-m-d H:i:s"),
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $this->session->userdata('cv_user_id')
				);

				//$data = $this->security->xss_clean($data);

				if (isset($_FILES['category_icon'])) {
					$category_icon = '';
					$this->upload->initialize(set_upload_options(CATEGORY_ICON));
					if ($this->upload->do_upload('category_icon')) {
						$fileNmae = $this->upload->data();
						$category_icon =  $fileNmae['file_name'];
						$data['category_icon'] = $category_icon;
					}
				}

				if (isset($_FILES['category_report_format'])) {
					$category_report_format = '';
					$this->upload->initialize(set_upload_options(CATEGORY_ICON));
					if ($this->upload->do_upload('category_report_format')) {
						$fileNmae = $this->upload->data();
						$category_report_format =  $fileNmae['file_name'];
						$data['category_report_format'] = $category_report_format;
					}
				}

				$response =  $this->CommonMdl->insertRow($data, 'tbl_project_category');

				if ($response) {

					// Start Insert User activities in user audit log table
					$user_audit_log_data = array(
						'action_on' => 'Category',
						'action_type' => 'create',
						'action' => 'You have added new category ' . $data['category_name'] . '.',
						'description' => json_encode($data),
					);
					add_user_audit_log($user_audit_log_data);
					// End Insert User activities in user audit log table

					$message = 'Category has been added successfully';
				} else {
					$message = 'Something Went Wrong';
				}
			} else {
				$message = 'Category name already exists';
				$this->session->set_flashdata('category_name', $this->input->post('category_name'));
				$this->session->set_flashdata('is_error', 1);
			}
		}

		$this->session->set_flashdata('message', $message);
		redirect('master/category');
	}

	public function deleteCategory()
	{
		$data = array(
			'category_delete_status' => 'yes',
			'updated_on' => date("Y-m-d H:i:s"),
			'updated_by' => $this->session->userdata('cv_user_id')
		);
		$data = $this->security->xss_clean($data);

		$res = $this->CommonMdl->updateData($data, array('project_category_id' => $this->input->post('category_id')), 'tbl_project_category');
		if ($res) {


			// Start Insert User activities in user audit log table
			$category = $this->CommonMdl->getRow('tbl_project_category', '*', array('project_category_id' => $this->input->post('category_id')));
			$user_audit_log_data = array(
				'action_on' => 'Category',
				'action_type' => 'delete',
				'action' => 'You have deleted the activity ' . $category->category_name . '.',
				'description' => json_encode((array) $category),
			);
			add_user_audit_log($user_audit_log_data);
			// End Insert User activities in user audit log table

			echo json_encode(['status' => 1, 'message' => 'Category deleted successfully.']);
			exit;
		} else {
			echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
			exit;
		}
	}


	public function Csrcategory($project_category_id = 0)
	{

		$data['category'] =  $this->CommonMdl->getResult('tbl_csr_item_category', $clms = '*', array(), array('col_name' => 'category_name', 'order' => 'asc'));
		if ($project_category_id != 0) {
			//echo $project_category_id; die;
			$data['edit_category'] = $this->CommonMdl->getRow('tbl_csr_item_category', '*', array('id' => $project_category_id));
			//echo $this->db->last_query(); die;
			if (empty($data['edit_category'])) {
				redirect('master/Csrcategory');
			}
		}
		// print_data($data);
		$this->load->view('masters/csr-category', $data);
	}

	public function insertUpdateCsrCategoryData($category_id = 0)
	{
		print_r($_POST);
		if (isset($_POST['id']) && !empty($_POST['id'])) {
			$existing_category = $this->CommonMdl->getRow('tbl_csr_item_category', '*', array('category_name' => $this->input->post('category_name'), 'id !=' => $this->input->post('id')));
			if (empty($existing_category)) {
				$data = array(
					'category_name' => trim($this->input->post('category_name')),
					'status' => $this->input->post('status'),
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $this->session->userdata('cv_user_id')
				);


				if (isset($_FILES['category_icon'])) {
					$category_icon = '';
					$this->upload->initialize(set_upload_options('uploads/csr_images'));
					if ($this->upload->do_upload('category_icon')) {
						$fileNmae = $this->upload->data();
						$category_icon =  $fileNmae['file_name'];
						$data['category_icon'] = $category_icon;
					}
				}


				$existing_category = $this->CommonMdl->getRow('tbl_csr_item_category', '*', array('id' => $_POST['id']));

				$response = $this->CommonMdl->updateData($data, array('id' => $this->input->post('id')), 'tbl_csr_item_category');
			} else {
				$message = 'category name already exists';
				$this->session->set_flashdata('category_name', $this->input->post('category_name'));
				$this->session->set_flashdata('is_error', 1);
			}
		} else {
			$existing_category = $this->CommonMdl->getRow('tbl_csr_item_category', '*', array('category_name' => trim($this->input->post('category_name'))));
			if (empty($existing_category)) {
				$data = array(
					'category_name' => trim($this->input->post('category_name')),
					'status' => $this->input->post('status'),
					'created_on' => date("Y-m-d H:i:s"),
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $this->session->userdata('cv_user_id')
				);

				//$data = $this->security->xss_clean($data);

				if (isset($_FILES['category_icon'])) {
					$category_icon = '';
					$this->upload->initialize(set_upload_options('uploads/csr_images'));
					if ($this->upload->do_upload('category_icon')) {
						$fileNmae = $this->upload->data();
						$category_icon =  $fileNmae['file_name'];
						$data['category_icon'] = $category_icon;
					}
				}

				$response =  $this->CommonMdl->insertRow($data, 'tbl_csr_item_category');
			} else {
				$message = 'Category name already exists';
				$this->session->set_flashdata('category_name', $this->input->post('category_name'));
				$this->session->set_flashdata('is_error', 1);
			}
		}

		$this->session->set_flashdata('message', $message);
		redirect('master/Csrcategory');
	}


	public function reportFormatecategory($project_category_id = 0)
	{

		$data['category'] =  $this->CommonMdl->getResult('tbl_project_category_report_format', $clms = '*', array('category_delete_status' => 'no'), array('col_name' => 'project_category_id', 'order' => 'asc'));
		if ($project_category_id != 0) {
			//echo $project_category_id; die;
			$data['edit_category'] = $this->CommonMdl->getRow('tbl_project_category_report_format', '*', array('project_category_id' => $project_category_id));
			//echo $this->db->last_query(); die;
			if (empty($data['edit_category'])) {
				redirect('master/reportFormatecategory');
			}
		}
		// print_data($data);
		$this->load->view('masters/reportFormateCategoryAddEditView', $data);
	}

	public function insertAndUpdatereportFormatecategoryData($category_id = 0)
	{
		if (isset($_POST['category_edit_id']) && !empty($_POST['category_edit_id'])) {
			$existing_category = $this->CommonMdl->getRow('tbl_project_category_report_format', '*', array('category_name' => $this->input->post('category_name'), 'project_category_id !=' => $this->input->post('category_edit_id')));
			if (empty($existing_category)) {
				$data = array(
					'category_name' => trim($this->input->post('category_name')),
					'category_status' => $this->input->post('category_status'),
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $this->session->userdata('cv_user_id')
				);
				//$data = $this->security->xss_clean($data);
				if (isset($_FILES['category_icon'])) {
					$category_icon = '';
					$this->upload->initialize(set_upload_options(CATEGORY_ICON));
					if ($this->upload->do_upload('category_icon')) {
						$fileNmae = $this->upload->data();
						$category_icon =  $fileNmae['file_name'];
						$data['category_icon'] = $category_icon;
					}
				}


				if (isset($_FILES['category_report_format'])) {
					$category_report_format = '';
					$this->upload->initialize(set_upload_options(CATEGORY_ICON));
					if ($this->upload->do_upload('category_report_format')) {
						$fileNmae = $this->upload->data();
						$category_report_format =  $fileNmae['file_name'];
						$data['category_report_format'] = $category_report_format;
					}
				}

				//print_r($data);die;

				$existing_category = $this->CommonMdl->getRow('tbl_project_category_report_format', '*', array('project_category_id' => $_POST['category_edit_id']));

				$response = $this->CommonMdl->updateData($data, array('project_category_id' => $this->input->post('category_edit_id')), 'tbl_project_category_report_format');

				if ($response) {

					// Start Insert User activities in user audit log table
					$action_count = 0;
					$user_audit_log_action = '';
					if ($existing_category->category_name != $data['category_name'] || $existing_category->category_status != $data['category_status']) {

						$break = '';
						$user_audit_log_action = ' fields ';

						if ($existing_category->category_name != $data['category_name']) {
							$user_audit_log_action .= $break . 'Name from ' . $existing_category->category_name . ' to ' . $data['category_name'] . ' ';
							$break = 'and ';
							$action_count++;
						}


						if ($existing_category->category_status != $data['category_status']) {
							$user_audit_log_action .= $break . 'Status from ' . (($existing_category->category_status == 1) ? 'Active' : 'Inactive') . ' to ' . (($data['category_status'] == 1) ? 'Active' : 'Inactive') . ' ';
							$break = 'and ';
							$action_count++;
						}

						$audit_log_msg = 'You have updated the ' . $user_audit_log_action . ' in the Category ' . $existing_category->category_name . '.';

						if ($action_count < 2) {
							$audit_log_msg = str_replace("fields", "", $audit_log_msg);
						}

						$user_audit_log_data = array(
							'action_on' => 'Category',
							'action_type' => 'update',
							'action' => $audit_log_msg,
							'description' => json_encode($existing_category),
						);
						add_user_audit_log($user_audit_log_data);
					}

					// End Insert User activities in user audit log table
					$message = 'Report Formate Category has been updated successfully.';
				} else {
					$message = 'Something Went Wrong';
				}
			} else {
				$message = 'category name already exists';
				$this->session->set_flashdata('category_name', $this->input->post('category_name'));
				$this->session->set_flashdata('is_error', 1);
			}
		} else {

			$existing_category = $this->CommonMdl->getRow('tbl_project_category_report_format', '*', array('category_name' => trim($this->input->post('category_name'))));
			if (empty($existing_category)) {
				$data = array(
					'category_name' => trim($this->input->post('category_name')),
					'category_status' => $this->input->post('category_status'),
					'created_on' => date("Y-m-d H:i:s"),
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $this->session->userdata('cv_user_id')
				);

				//$data = $this->security->xss_clean($data);

				if (isset($_FILES['category_icon'])) {
					$category_icon = '';
					$this->upload->initialize(set_upload_options(CATEGORY_ICON));
					if ($this->upload->do_upload('category_icon')) {
						$fileNmae = $this->upload->data();
						$category_icon =  $fileNmae['file_name'];
						$data['category_icon'] = $category_icon;
					}
				}

				if (isset($_FILES['category_report_format'])) {
					$category_report_format = '';
					$this->upload->initialize(set_upload_options(CATEGORY_ICON));
					if ($this->upload->do_upload('category_report_format')) {
						$fileNmae = $this->upload->data();
						$category_report_format =  $fileNmae['file_name'];
						$data['category_report_format'] = $category_report_format;
					}
				}

				$response =  $this->CommonMdl->insertRow($data, 'tbl_project_category_report_format');

				if ($response) {

					// Start Insert User activities in user audit log table
					$user_audit_log_data = array(
						'action_on' => 'Category',
						'action_type' => 'create',
						'action' => 'You have added new category ' . $data['category_name'] . '.',
						'description' => json_encode($data),
					);
					add_user_audit_log($user_audit_log_data);
					// End Insert User activities in user audit log table

					$message = 'Category has been added successfully';
				} else {
					$message = 'Something Went Wrong';
				}
			} else {
				$message = 'Category name already exists';
				$this->session->set_flashdata('category_name', $this->input->post('category_name'));
				$this->session->set_flashdata('is_error', 1);
			}
		}

		$this->session->set_flashdata('message', $message);
		redirect('master/reportFormatecategory');
	}

	public function deletereportFormatecategory()
	{
		$data = array(
			'category_delete_status' => 'yes',
			'updated_on' => date("Y-m-d H:i:s"),
			'updated_by' => $this->session->userdata('cv_user_id')
		);
		$data = $this->security->xss_clean($data);

		$res = $this->CommonMdl->updateData($data, array('project_category_id' => $this->input->post('category_id')), 'tbl_project_category_report_format');
		if ($res) {


			// Start Insert User activities in user audit log table
			$category = $this->CommonMdl->getRow('tbl_project_category_report_format', '*', array('project_category_id' => $this->input->post('category_id')));
			$user_audit_log_data = array(
				'action_on' => 'Category',
				'action_type' => 'delete',
				'action' => 'You have deleted the activity ' . $category->category_name . '.',
				'description' => json_encode((array) $category),
			);
			add_user_audit_log($user_audit_log_data);
			// End Insert User activities in user audit log table

			echo json_encode(['status' => 1, 'message' => 'Category deleted successfully.']);
			exit;
		} else {
			echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
			exit;
		}
	}


	public function noctype($noc_type_id = 0)
	{

		$data['NocTypeData'] =  $this->CommonMdl->getResult('tbl_noc_type', $clms = '*', array(), array('col_name' => 'id', 'order' => 'asc'));
		if ($noc_type_id != 0) {
			//echo $noc_type_id; die;
			$data['edit_noctype'] = $this->CommonMdl->getRow('tbl_noc_type', '*', array('id' => $noc_type_id));
			//echo $this->db->last_query(); die;
			if (empty($data['edit_noctype'])) {
				redirect('master/noctype');
			}
		}
		// print_data($data);
		$this->load->view('masters/NoctypeAddEditView', $data);
	}


	public function insertAndUpdateNocTypeData($edit_id = 0)
	{
		if (isset($_POST['noc_type_id']) && !empty($_POST['noc_type_id'])) {
			$existing_noctype = $this->CommonMdl->getRow('tbl_noc_type', '*', array('noc_type_name' => $this->input->post('noc_type_name'), 'id !=' => $this->input->post('noc_type_id')));
			if (empty($existing_noctype)) {
				$data = array(
					'noc_type_name' => trim($this->input->post('noc_type_name')),
					'noc_type_status' => $this->input->post('noc_type_status'),
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $this->session->userdata('cv_user_id')
				);
				//$data = $this->security->xss_clean($data);


				$existing_noctype = $this->CommonMdl->getRow('tbl_noc_type', '*', array('id' => $_POST['noc_type_id']));

				$response = $this->CommonMdl->updateData($data, array('id' => $this->input->post('noc_type_id')), 'tbl_noc_type');

				if ($response) {

					// Start Insert User activities in user audit log table
					$action_count = 0;
					$user_audit_log_action = '';
					if ($existing_noctype->noc_type_name != $data['noc_type_name'] || $existing_noctype->noc_type_status != $data['noc_type_status']) {

						$break = '';
						$user_audit_log_action = ' fields ';

						if ($existing_noctype->noc_type_name != $data['noc_type_name']) {
							$user_audit_log_action .= $break . 'Name from ' . $existing_noctype->noc_type_name . ' to ' . $data['noc_type_name'] . ' ';
							$break = 'and ';
							$action_count++;
						}


						if ($existing_noctype->noc_type_status != $data['noc_type_status']) {
							$user_audit_log_action .= $break . 'Status from ' . (($existing_noctype->noc_type_status == 1) ? 'Active' : 'Inactive') . ' to ' . (($data['noc_type_status'] == 1) ? 'Active' : 'Inactive') . ' ';
							$break = 'and ';
							$action_count++;
						}

						$audit_log_msg = 'You have updated the ' . $user_audit_log_action . ' in the Noc Type ' . $existing_noctype->noc_type_name . '.';

						if ($action_count < 2) {
							$audit_log_msg = str_replace("fields", "", $audit_log_msg);
						}

						$user_audit_log_data = array(
							'action_on' => 'Noc Type',
							'action_type' => 'update',
							'action' => $audit_log_msg,
							'description' => json_encode($existing_noctype),
						);
						add_user_audit_log($user_audit_log_data);
					}

					// End Insert User activities in user audit log table
					$message = 'Noc Type has been updated successfully.';
				} else {
					$message = 'Something Went Wrong';
				}
			} else {
				$message = 'Noc Type name already exists';
				$this->session->set_flashdata('noc_type_name', $this->input->post('noc_type_name'));
				$this->session->set_flashdata('is_error', 1);
			}
		} else {

			$existing_noctype = $this->CommonMdl->getRow('tbl_noc_type', '*', array('noc_type_name' => trim($this->input->post('noc_type_name'))));
			if (empty($existing_noctype)) {
				$data = array(
					'noc_type_name' => trim($this->input->post('noc_type_name')),
					'noc_type_status' => $this->input->post('noc_type_status'),
					'created_on' => date("Y-m-d H:i:s"),
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $this->session->userdata('cv_user_id')
				);

				//$data = $this->security->xss_clean($data);

				$response =  $this->CommonMdl->insertRow($data, 'tbl_noc_type');

				if ($response) {

					// Start Insert User activities in user audit log table
					$user_audit_log_data = array(
						'action_on' => 'Noc Type',
						'action_type' => 'create',
						'action' => 'You have added new Noc Type ' . $data['noc_type_name'] . '.',
						'description' => json_encode($data),
					);
					add_user_audit_log($user_audit_log_data);
					// End Insert User activities in user audit log table

					$message = 'Noc Type has been added successfully';
				} else {
					$message = 'Something Went Wrong';
				}
			} else {
				$message = 'Noc Type name already exists';
				$this->session->set_flashdata('noc_type_name', $this->input->post('noc_type_name'));
				$this->session->set_flashdata('is_error', 1);
			}
		}

		$this->session->set_flashdata('message', $message);
		redirect('master/noctype');
	}



	public function getProjectDependencies()
	{
		$projectsArr = $this->CommonMdl->getResult('tbl_project', 'project_id,project_title', array());
		$proTitleBasedOnIdArr = [];
		$depenProjectArr = [];

		if (!empty($projectsArr)) {
			foreach ($projectsArr as $key => $value) {
				$proTitleBasedOnIdArr[$value->project_id] = $value->project_title;
			}
		}

		$sql = "SELECT * FROM tbl_project_dependencies";
		$depenArr = $this->CommonMdl->rawQueryObj($sql);

		if (!empty($depenArr)) {
			foreach ($depenArr as $key => $value) {
				if (isset($proTitleBasedOnIdArr[$value->dependent_project_id])) {
					$depenProjectArr[$value->project_id][] = $proTitleBasedOnIdArr[$value->dependent_project_id];
				}
			}
		}
		return $depenProjectArr;
	}

	public function getUserDetails()
	{
		$sql = "SELECT tbl_user.user_id,tbl_user.user_full_name,tbl_user.user_email,tbl_user.user_mobile,tbl_agency.agency_name,tbl_agency.agency_role_id FROM `tbl_user` LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_user.agency_id";
		$userDetailsArr = $this->CommonMdl->rawQueryObj($sql);

		$userDetailsBasedOnUserIdArr = [];

		if (!empty($userDetailsArr)) {
			foreach ($userDetailsArr as $key => $value) {
				$userDetailsBasedOnUserIdArr[$value->user_id]['user_name'] = $value->user_full_name;
				$userDetailsBasedOnUserIdArr[$value->user_id]['user_email'] = $value->user_email;
				$userDetailsBasedOnUserIdArr[$value->user_id]['user_mobile'] = $value->user_mobile;
				$userDetailsBasedOnUserIdArr[$value->user_id]['agency'] = $value->agency_name;
				$userDetailsBasedOnUserIdArr[$value->user_id]['agency_role_id'] = $value->agency_role_id;
			}
		}
		return $userDetailsBasedOnUserIdArr;
	}

	

	public function updateUserProjectAndProjectAgency()
	{
		$data['projects'] =  $this->CommonMdl->getResult('tbl_project', 'project_id', ['project_status' => 1]);
		// ?THIS IS THE CODE TO ASSIGN ALL PROJECT TO ANY USER ALSO FOR ASSIGN UADD AND GT AGENCY TO ALL PROJECT GTAGENCY=222 AND UDHD=207
		if (!empty($data['projects'])) {
			foreach ($data['projects'] as $pkey => $project) {
				$getRecord = $this->CommonMdl->getRow('tbl_user_project', '*', array('user_id' => 357, 'project_id' => $project->project_id));
				if (empty($getRecord)) {
					$this->CommonMdl->insertRow(array('user_id' => 357, 'project_id' => $project->project_id), 'tbl_user_project');
				}
				$getRecordForGTAGENCY = $this->CommonMdl->getRow('tbl_project_agency', '*', array('agency_id' => 222, 'project_id' => $project->project_id));
				if (empty($getRecordForGTAGENCY)) {
					$this->CommonMdl->insertRow(array('agency_id' => 222, 'project_id' => $project->project_id), 'tbl_project_agency');
				}
				$getRecordForUDHD = $this->CommonMdl->getRow('tbl_project_agency', '*', array('agency_id' => 207, 'project_id' => $project->project_id));
				if (empty($getRecordForUDHD)) {
					$this->CommonMdl->insertRow(array('agency_id' => 207, 'project_id' => $project->project_id), 'tbl_project_agency');
				}
			}
			echo "Done";
		}
		// ?THIS IS THE CODE TO ASSIGN ALL PROJECT TO ANY USER ALSO FOR ASSIGN UADD AND GT AGENCY TO ALL PROJECT GTAGENCY=222 AND UDHD=207
	}

	public function updateMobileNumer()
	{
		$user_mobile = $this->input->post('user_mobile');
		$user_id = $this->session->userdata('cv_user_id');
		$res = array('status' => 0, 'msg' => 'Something went wronge!!');
		if ($user_mobile != '' && $user_id > 0) {
			$updateUser = array(
				'user_mobile' => $user_mobile,
				'is_mobile_updated' => 1
			);
			$check = $this->CommonMdl->updateData($updateUser, array('user_id' => $user_id), 'tbl_user');
			$userdata = $this->CommonMdl->getRow('tbl_user', '*', array('user_id' => $user_id));
			$this->session->set_userdata(array('cv_user_mobile' => $userdata->user_mobile, 'is_mobile_updated' => $userdata->is_mobile_updated));
			if ($check) {
				$res = array('status' => 1, 'msg' => 'Mobile number updated successfully for WhatsApp notification!!');
			}
		}
		echo json_encode($res);
		exit;
	}

	public function getagencyWiseProjectPhotosData()
	{
		$sql = "
        SELECT
            p.*,
            a.agency_name,

            IFNULL(pp.uploadedByPMIS, 0) AS uploadedByPMIS,
            IFNULL(pp.uploadedByMobile, 0) AS uploadedByMobile,
            IFNULL(pa.uploadedInActivityTotal, 0) AS uploadedInActivityTotal

        FROM tbl_project p
        JOIN tbl_agency a ON a.agency_id = p.executing_agency_id

        LEFT JOIN (
            SELECT
                project_id,
                SUM(CASE WHEN photo_name != '' AND (photo_latitude = '' OR photo_longitude = '') AND is_deleted = 0 THEN 1 ELSE 0 END) AS uploadedByPMIS,
                SUM(CASE WHEN photo_name != '' AND photo_latitude != '' AND photo_longitude != '' AND is_deleted = 0 THEN 1 ELSE 0 END) AS uploadedByMobile
            FROM tbl_project_photo
            GROUP BY project_id
        ) pp ON pp.project_id = p.project_id

        LEFT JOIN (
            SELECT
                project_id,
                SUM(
                    (CASE WHEN activity_image1 != '' AND activity_delete_status != 'no' THEN 1 ELSE 0 END) +
                    (CASE WHEN activity_image2 != '' AND activity_delete_status != 'no' THEN 1 ELSE 0 END) +
                    (CASE WHEN activity_image3 != '' AND activity_delete_status != 'no' THEN 1 ELSE 0 END) +
                    (CASE WHEN activity_image4 != '' AND activity_delete_status != 'no' THEN 1 ELSE 0 END) +
                    (CASE WHEN activity_image5 != '' AND activity_delete_status != 'no' THEN 1 ELSE 0 END)
                ) AS uploadedInActivityTotal
            FROM tbl_project_task_activity
            GROUP BY project_id
        ) pa ON pa.project_id = p.project_id

        WHERE p.project_status=1 AND p.is_deleted = 0
        ORDER BY a.agency_name, p.project_title
        ";
		$data['dataList'] = $this->CommonMdl->rawQueryObj($sql);
		$this->load->view('agency_project_Wise_photo_view', $data);
	}


	public function exportUserWithPrivileges()
	{
		include_once(FCPATH . 'vendor/excel/autoload.php');
		$spreadsheet = new Spreadsheet();
		$writer = new Xlsx($spreadsheet);
		$writer->setPreCalculateFormulas(false);
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('User Details');
		$sqlUserProject = "SELECT tbl_user.agency_id, tbl_user.user_full_name, tbl_user.user_name, tbl_user.user_email, tbl_user.user_mobile, tbl_user.user_designation, tbl_user_privilege.* FROM tbl_user
		JOIN tbl_user_privilege ON tbl_user_privilege.user_id = tbl_user.user_id
		WHERE tbl_user.user_status=1 AND user_delete_status ='no' ";
		$user_pro_list = $this->CommonMdl->rawQueryObj($sqlUserProject);
		if (!empty($user_pro_list)) {
			$counter1 = 6;
			$cnt = 1;
			foreach ($user_pro_list as $key => $user) {
				if ($key == 0) {
					$headingElementArr1 = [
						'Sr No',
						'Agency Name',
						'User Full Name',
						'User Name',
						'Email',
						'Mobile',
						'Designation',
						'User ID',
						'add_task',
						'edit_task',
						'delete_task',
						'add_activity',
						'edit_activity',
						'delete_activity',
						'decrease_progress',
						'increase_progress',
						'add_agency',
						'update_agency',
						'delete_agency',
						'monitoring',
						'project_list',
						'add_project',
						'update_project',
						'delete_project',
						'add_user',
						'update_user',
						'delete_user',
						'add_stage',
						'update_stage',
						'create_tts_task',
						'update_tts_task',
						'delete_tts_task',
						'tts_admin',
						'add_update_milestone',
						'add_update_invoice',
						'approve_reject_invoice',
						'add_tp_qa_plan',
						'edit_tp_qa_plan',
						'delete_tp_qa_plan',
						'add_tp_qa_category',
						'add_tp_qa_map_project_cat',
						'add_tpi',
						'edit_tpi',
						'view_tpi',
						'delete_tpi',
						'view_report',
						'download_report',
						'dashboard',
						'officer_dashboard',
						'add_project_approval',
						'add_project_detailed_report',
						'add_project_land_acquisition',
						'add_project_tech_adminstrative',
						'add_project_tender',
						'add_project_work_process',
						'add_fund_breakup',
						'add_project_dependencies',
						'add_project_contact_info',
						'add_project_location_coordinate',
						'add_project_oth_dependencies',
						'add_dms',
						'view_dms',
						'download_dms',
						'add_category',
						'update_category',
						'update_project_feature',
						'project_remarks',
						'project_docuemnts',
						'project_photos',
						'project_nocs',
						'project_is_critical_input',
						'view_mom',
						'add_mom',
						'edit_mom',
						'delete_mom',
						'raised_demand',
						'edit_raised_demand',
						'delete_raised_demand',
						'process_demand',
						'edit_process_demand',
						'demand_view_demand_summary',
						'edit_raise_process_demand_summary',
						'view_demand',
						'inspection',
						'add_new_inspection',
						'allotted_inspection',
						'submit_inspection_report',
						'project_wise_inspection_summary',
						'officer_wise_inspection_summary',
						'action_taken_inspection',
						'action_taken_approval_inspection',
						'action_taken_inspection_review',
						'view_map',
						'view_default_kml',
						'add_default_kml',
						'edit_default_kml',
						'delete_default_kml',
						'add_kml_category',
						'edit_kml_category',
						'delete_kml_category',
						'field_testing',
						'allot_testing_projects',
						'view_testing_allotment_report',
						'testing_summary',
						'view_photo_video',
						'upload_photo_video',
						'edit_photo_video',
						'delete_photo_video',
						'view_bhumipoojan',
						'add_bhumipoojan',
						'edit_bhumipoojan',
						'delete_bhumipoojan',
						'manuals',
						'daily_status_report',
						'project_photos_notification',
						'add_project_review_menu',
						'add_project_review_comment',
						'delete_category',
						'csr_menu',
						'csr_add_item',
						'csr_edit_item',
						'csr_item_list',
						'csr_sponser_list',
						'csr_contactus_list',
					];
					$column1 = 'A';
					$sheet->mergeCells('A1:AP1');
					$sheet->mergeCells('A2:AP2');
					$sheet->setCellValue($column1 . '2', "Ujjain Simhasth 2028 Active Users Data");
					$sheet->mergeCells('A3:AP3');
					$sheet->mergeCells('A4:AP4');

					$sheet->setCellValue($column1 . '3', "Date & Time: " . date('d/m/Y H:i'));

					foreach ($headingElementArr1 as $headingEle1) {
						$sheet->setCellValue($column1 . '5', $headingEle1);
						$column1++;
					}
				}

				$col = 'A';
				$sheet->setCellValue($col++ . $counter1, $cnt); // Sr No
				$sheet->setCellValue($col++ . $counter1, getAgencyNameById($user->agency_id));
				$sheet->setCellValue($col++ . $counter1, $user->user_full_name);
				$sheet->setCellValue($col++ . $counter1, $user->user_name);
				$sheet->setCellValue($col++ . $counter1, $user->user_email);
				$sheet->setCellValue($col++ . $counter1, $user->user_mobile);
				$sheet->setCellValue($col++ . $counter1, $user->user_designation);
				$sheet->setCellValue($col++ . $counter1, $user->user_id);
				$sheet->setCellValue($col++ . $counter1, $user->add_task);
				$sheet->setCellValue($col++ . $counter1, $user->edit_task);
				$sheet->setCellValue($col++ . $counter1, $user->delete_task);
				$sheet->setCellValue($col++ . $counter1, $user->add_activity);
				$sheet->setCellValue($col++ . $counter1, $user->edit_activity);
				$sheet->setCellValue($col++ . $counter1, $user->delete_activity);
				$sheet->setCellValue($col++ . $counter1, $user->decrease_progress);
				$sheet->setCellValue($col++ . $counter1, $user->increase_progress);
				$sheet->setCellValue($col++ . $counter1, $user->add_agency);
				$sheet->setCellValue($col++ . $counter1, $user->update_agency);
				$sheet->setCellValue($col++ . $counter1, $user->delete_agency);
				$sheet->setCellValue($col++ . $counter1, $user->monitoring);
				$sheet->setCellValue($col++ . $counter1, $user->project_list);
				$sheet->setCellValue($col++ . $counter1, $user->add_project);
				$sheet->setCellValue($col++ . $counter1, $user->update_project);
				$sheet->setCellValue($col++ . $counter1, $user->delete_project);
				$sheet->setCellValue($col++ . $counter1, $user->add_user);
				$sheet->setCellValue($col++ . $counter1, $user->update_user);
				$sheet->setCellValue($col++ . $counter1, $user->delete_user);
				$sheet->setCellValue($col++ . $counter1, $user->add_stage);
				$sheet->setCellValue($col++ . $counter1, $user->update_stage);
				$sheet->setCellValue($col++ . $counter1, $user->create_tts_task);
				$sheet->setCellValue($col++ . $counter1, $user->update_tts_task);
				$sheet->setCellValue($col++ . $counter1, $user->delete_tts_task);
				$sheet->setCellValue($col++ . $counter1, $user->tts_admin);
				$sheet->setCellValue($col++ . $counter1, $user->add_update_milestone);
				$sheet->setCellValue($col++ . $counter1, $user->add_update_invoice);
				$sheet->setCellValue($col++ . $counter1, $user->approve_reject_invoice);
				$sheet->setCellValue($col++ . $counter1, $user->add_tp_qa_plan);
				$sheet->setCellValue($col++ . $counter1, $user->edit_tp_qa_plan);
				$sheet->setCellValue($col++ . $counter1, $user->delete_tp_qa_plan);
				$sheet->setCellValue($col++ . $counter1, $user->add_tp_qa_category);
				$sheet->setCellValue($col++ . $counter1, $user->add_tp_qa_map_project_cat);
				$sheet->setCellValue($col++ . $counter1, $user->add_tpi);
				$sheet->setCellValue($col++ . $counter1, $user->edit_tpi);
				$sheet->setCellValue($col++ . $counter1, $user->view_tpi);
				$sheet->setCellValue($col++ . $counter1, $user->delete_tpi);
				$sheet->setCellValue($col++ . $counter1, $user->view_report);
				$sheet->setCellValue($col++ . $counter1, $user->download_report);
				$sheet->setCellValue($col++ . $counter1, $user->dashboard);
				$sheet->setCellValue($col++ . $counter1, $user->officer_dashboard);
				$sheet->setCellValue($col++ . $counter1, $user->add_project_approval);
				$sheet->setCellValue($col++ . $counter1, $user->add_project_detailed_report);
				$sheet->setCellValue($col++ . $counter1, $user->add_project_land_acquisition);
				$sheet->setCellValue($col++ . $counter1, $user->add_project_tech_adminstrative);
				$sheet->setCellValue($col++ . $counter1, $user->add_project_tender);
				$sheet->setCellValue($col++ . $counter1, $user->add_project_work_process);
				$sheet->setCellValue($col++ . $counter1, $user->add_fund_breakup);
				$sheet->setCellValue($col++ . $counter1, $user->add_project_dependencies);
				$sheet->setCellValue($col++ . $counter1, $user->add_project_contact_info);
				$sheet->setCellValue($col++ . $counter1, $user->add_project_location_coordinate);
				$sheet->setCellValue($col++ . $counter1, $user->add_project_oth_dependencies);
				$sheet->setCellValue($col++ . $counter1, $user->add_dms);
				$sheet->setCellValue($col++ . $counter1, $user->view_dms);
				$sheet->setCellValue($col++ . $counter1, $user->download_dms);
				$sheet->setCellValue($col++ . $counter1, $user->add_category);
				$sheet->setCellValue($col++ . $counter1, $user->update_category);
				$sheet->setCellValue($col++ . $counter1, $user->update_project_feature);
				$sheet->setCellValue($col++ . $counter1, $user->project_remarks);
				$sheet->setCellValue($col++ . $counter1, $user->project_docuemnts);
				$sheet->setCellValue($col++ . $counter1, $user->project_photos);
				$sheet->setCellValue($col++ . $counter1, $user->project_nocs);
				$sheet->setCellValue($col++ . $counter1, $user->project_is_critical_input);
				$sheet->setCellValue($col++ . $counter1, $user->view_mom);
				$sheet->setCellValue($col++ . $counter1, $user->add_mom);
				$sheet->setCellValue($col++ . $counter1, $user->edit_mom);
				$sheet->setCellValue($col++ . $counter1, $user->delete_mom);
				$sheet->setCellValue($col++ . $counter1, $user->raised_demand);
				$sheet->setCellValue($col++ . $counter1, $user->edit_raised_demand);
				$sheet->setCellValue($col++ . $counter1, $user->delete_raised_demand);
				$sheet->setCellValue($col++ . $counter1, $user->process_demand);
				$sheet->setCellValue($col++ . $counter1, $user->edit_process_demand);
				$sheet->setCellValue($col++ . $counter1, $user->demand_view_demand_summary);
				$sheet->setCellValue($col++ . $counter1, $user->edit_raise_process_demand_summary);
				$sheet->setCellValue($col++ . $counter1, $user->view_demand);
				$sheet->setCellValue($col++ . $counter1, $user->inspection);
				$sheet->setCellValue($col++ . $counter1, $user->add_new_inspection);
				$sheet->setCellValue($col++ . $counter1, $user->allotted_inspection);
				$sheet->setCellValue($col++ . $counter1, $user->submit_inspection_report);
				$sheet->setCellValue($col++ . $counter1, $user->project_wise_inspection_summary);
				$sheet->setCellValue($col++ . $counter1, $user->officer_wise_inspection_summary);
				$sheet->setCellValue($col++ . $counter1, $user->action_taken_inspection);
				$sheet->setCellValue($col++ . $counter1, $user->action_taken_approval_inspection);
				$sheet->setCellValue($col++ . $counter1, $user->action_taken_inspection_review);
				$sheet->setCellValue($col++ . $counter1, $user->action_taken_closure);
				$sheet->setCellValue($col++ . $counter1, $user->view_map);
				$sheet->setCellValue($col++ . $counter1, $user->view_default_kml);
				$sheet->setCellValue($col++ . $counter1, $user->add_default_kml);
				$sheet->setCellValue($col++ . $counter1, $user->edit_default_kml);
				$sheet->setCellValue($col++ . $counter1, $user->delete_default_kml);
				$sheet->setCellValue($col++ . $counter1, $user->add_kml_category);
				$sheet->setCellValue($col++ . $counter1, $user->edit_kml_category);
				$sheet->setCellValue($col++ . $counter1, $user->delete_kml_category);
				$sheet->setCellValue($col++ . $counter1, $user->field_testing);
				$sheet->setCellValue($col++ . $counter1, $user->allot_testing_projects);
				$sheet->setCellValue($col++ . $counter1, $user->view_testing_allotment_report);
				$sheet->setCellValue($col++ . $counter1, $user->testing_summary);
				$sheet->setCellValue($col++ . $counter1, $user->view_photo_video);
				$sheet->setCellValue($col++ . $counter1, $user->upload_photo_video);
				$sheet->setCellValue($col++ . $counter1, $user->edit_photo_video);
				$sheet->setCellValue($col++ . $counter1, $user->delete_photo_video);
				$sheet->setCellValue($col++ . $counter1, $user->view_bhumipoojan);
				$sheet->setCellValue($col++ . $counter1, $user->add_bhumipoojan);
				$sheet->setCellValue($col++ . $counter1, $user->edit_bhumipoojan);
				$sheet->setCellValue($col++ . $counter1, $user->delete_bhumipoojan);
				$sheet->setCellValue($col++ . $counter1, $user->manuals);
				$sheet->setCellValue($col++ . $counter1, $user->daily_status_report);
				$sheet->setCellValue($col++ . $counter1, $user->project_photos_notification);
				$sheet->setCellValue($col++ . $counter1, $user->add_project_review_menu);
				$sheet->setCellValue($col++ . $counter1, $user->add_project_review_comment);
				$sheet->setCellValue($col++ . $counter1, $user->delete_category);
				$sheet->setCellValue($col++ . $counter1, $user->csr_menu);
				$sheet->setCellValue($col++ . $counter1, $user->csr_add_item);
				$sheet->setCellValue($col++ . $counter1, $user->csr_edit_item);
				$sheet->setCellValue($col++ . $counter1, $user->csr_item_list);
				$sheet->setCellValue($col++ . $counter1, $user->csr_sponser_list);
				$sheet->setCellValue($col++ . $counter1, $user->csr_contactus_list);
				$counter1++;
				$cnt++;
			}
		}

		// $fileName = "Users_" . date("Ymd_His") . ".xlsx";
		// $link = base_url() . 'uploads/' . $fileName;
		// $writer = new Xlsx($spreadsheet);
		// ob_end_clean();
		// header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		// header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		// $writer->save(FCPATH . 'uploads/' . $fileName);
		// echo json_encode(['status' => 'success', 'link' => $link]);
		// exit;
		$fileName = "Users_" . date("Ymd_His") . ".xlsx";
		$link = base_url() . 'uploads/' . $fileName;
		$writer = new Xlsx($spreadsheet);
		ob_end_clean(); // MUST
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		header('Cache-Control: max-age=0');

		$writer = new Xlsx($spreadsheet);
		$writer->save("php://output");
	}

	public function convert_existing_images_to_webp()
	{
		$baseDir = LOCATION_DOCUMENT;
		// $baseDir = 'uploads/activity_images';
		if (!is_dir($baseDir)) {
			echo "Directory not found: " . $baseDir;
			return;
		}
		$extensions = ['jpg', 'jpeg', 'png', 'gif', 'jfif'];
		$maxWidth = 1280;
		$webpQuality = 50;
		$rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($baseDir));
		foreach ($rii as $file) {
			if ($file->isDir()) continue;
			$filePath  = $file->getPathname();
			$ext       = strtolower($file->getExtension());
			if (!in_array($ext, $extensions)) {
				continue;
			}
			$dirName   = $file->getPath();
			$fileName  = $file->getBasename('.' . $ext);
			$webpPath  = $dirName . DIRECTORY_SEPARATOR . $fileName . '.webp';
			if (file_exists($webpPath)) {
				continue;
			}
			$img = null;
			if ($ext === 'jpg' || $ext === 'jpeg' || $ext === 'jfif') {
				$img = @imagecreatefromjpeg($filePath);
			} elseif ($ext === 'png') {
				$img = @imagecreatefrompng($filePath);
				if ($img) {
					if (function_exists('imagepalettetotruecolor')) {
						@imagepalettetotruecolor($img);
					}
					imagealphablending($img, true);
					imagesavealpha($img, true);
				}
			} elseif ($ext === 'gif') {
				$img = @imagecreatefromgif($filePath);
			}
			if (!$img) {
				log_message('error', 'Could not create image from: ' . $filePath);
				continue;
			}
			$origWidth  = imagesx($img);
			$origHeight = imagesy($img);
			if ($origWidth > $maxWidth) {
				$newWidth  = $maxWidth;
				$newHeight = (int) round(($origHeight / $origWidth) * $maxWidth);
				$resized = imagecreatetruecolor($newWidth, $newHeight);
				imagecopyresampled(
					$resized,
					$img,
					0,
					0,
					0,
					0,
					$newWidth,
					$newHeight,
					$origWidth,
					$origHeight
				);

				imagedestroy($img);
				$img = $resized;
			}
			if (function_exists('imagewebp')) {
				$ok = @imagewebp($img, $webpPath, $webpQuality);
				imagedestroy($img);
				if ($ok) {
					echo "Created WebP: $webpPath<br>";
				} else {
					echo "FAILED creating WebP: $webpPath<br>";
					log_message('error', 'Failed to create WebP for: ' . $filePath);
				}
			} else {
				imagedestroy($img);
				echo "imagewebp() not available on server<br>";
				log_message('error', 'imagewebp() not available.');
				break;
			}
		}
		echo "Conversion finished.";
	}


	public function getsenctionDemandProcessFund()
	{

		$agencyId = $this->input->post('uc_agency_id');
		$ProjectId = decrypt($this->input->post('ProjectId'));


		if (!empty($ProjectId) && !empty($agencyId)) {

			$this->db->select("*");
			$this->db->from("tbl_project");
			$this->db->where('tbl_project.project_id', $ProjectId);
			$this->db->where("FIND_IN_SET($agencyId, tbl_project.budget_type) !=", 0);
			$projectData = $this->db->get()->result();

			if (!empty($projectData)) {

				$this->db->select("SUM(tbl_project_donar_agency_mapping.fund_sanctioned_amount) as total_sanction_amount");
				$this->db->from("tbl_project_donar_agency_mapping");
				$this->db->where('tbl_project_donar_agency_mapping.project_id', $ProjectId);
				$this->db->where('tbl_project_donar_agency_mapping.agency_id', $agencyId);
				$sensactionAmount = $this->db->get()->row();

				$this->db->select('SUM(uc_amount) AS total_uc_amount');
				$this->db->from('tbl_project_agency_uc');
				$this->db->where('project_id', $ProjectId);
				$this->db->where('agency_id', $agencyId);
				$this->db->where('status', 1); // active records only

				$result = $this->db->get()->row();
				$totalUcAmount = $result->total_uc_amount ?? 0;

				if (!empty($agencyId) && $agencyId == '223') {
					//===============Simhasth Fund ============================

					$this->db->select('SUM(pfdp.project_demand_amount) as total_demand_amount,SUM(pfdp.project_process_amount) as total_process_amount');
					$this->db->from('tbl_project_wise_fund_demand_process pfdp');
					$this->db->join('tbl_fund_demand fd', 'fd.id = pfdp.fund_demand_id', 'inner');
					$this->db->where('pfdp.project_id', $ProjectId);

					$result = $this->db->get()->row();

					$totalDemandAmount  = $result->total_demand_amount ?? 0;
					$totalProcessAmount = $result->total_process_amount ?? 0;
				} else {
					//===============Other Then Simhasth Fund ============================
					$this->db->select("SUM(CASE WHEN fund_request_type = 1 THEN fund_amount ELSE 0 END) AS total_demand_amount,
											SUM(CASE WHEN fund_request_type = 2 THEN fund_amount ELSE 0 END) AS total_process_amount");
					$this->db->from('tbl_project_agency_fund_relase');
					$this->db->where('project_id', $ProjectId);
					$this->db->where('agency_id', $agencyId);

					$OthetThenSimhasthFund = $this->db->get()->row();
					$totalDemandAmount  = $OthetThenSimhasthFund->total_demand_amount ?? 0;
					$totalProcessAmount = $OthetThenSimhasthFund->total_process_amount ?? 0;
				}

				echo json_encode([
					'status' => true,
					'demand_amount'  => number_format($totalDemandAmount, 2),
					'process_amount' => number_format($totalProcessAmount, 2),
					'sensactionAmount' => number_format($sensactionAmount->total_sanction_amount, 2),
					'totalUcAmount' => number_format($totalUcAmount, 2)
				]);
			}
		}
	}


	public function deleteNonSimhasthFundDemadAndProcess()
	{
		$res = $this->CommonMdl->deleteRecord('tbl_project_agency_fund_relase', array('fund_relase_id' => $this->input->post('id')));

		if ($res) {

			echo json_encode(['status' => 1, 'message' => 'Record deleted successfully.']);
			exit;
		} else {
			echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
			exit;
		}
	}
	public function deleteUC()
	{
		$res = $this->CommonMdl->deleteRecord('tbl_project_agency_uc', array('id' => $this->input->post('uc_id')));

		if ($res) {

			echo json_encode(['status' => 1, 'message' => 'Record deleted successfully.']);
			exit;
		} else {
			echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
			exit;
		}
	}



}
