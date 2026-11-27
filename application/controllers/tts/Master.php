<?php

defined('BASEPATH') oR exit('Not direct script access allowed');

class Master extends CI_Controller
{
	public function __construct()
	{
		parent::__Construct();
		if (!$this->session->userdata('cv_user_id')) {
			redirect('login');
		}
	}

	public function TTSCategories($tts_category_id = 0)
	{
		$data['tts_task_categories'] = $this->CommonMdl->getResult('tbl_tts_task_category', $clms = '*', $whr = '', array('col_name' => 'tts_category_id', 'order' => 'desc'));

		if ($tts_category_id != 0) {
			$data['edit_tts_task_category_data'] = $this->CommonMdl->getRow('tbl_tts_task_category', '*', array('tts_category_id' => $tts_category_id));
			// print_data($data['edit_tts_task_category_data']);
			if (empty($data['edit_tts_task_category_data'])) {
				redirect('tts/master/ttscategories');
			}
		}

		$this->load->view('tts/masters/CategoryManagementView', $data);
	}

	public function addEditTTSCategories($tts_category_id = 0)
	{
		if (isset($_POST['tts_category_id']) && !empty($_POST['tts_category_id'])) {

			// print_data($_POST);

			$data = array(
				'tts_category_title' => trim($this->input->post('tts_category_title')),
				'tts_category_status' => $this->input->post('tts_category_status'),
				'updated_on' => date("Y-m-d H:i:s"),
				'updated_by' => $this->session->userdata('cv_user_id')
			);

			$data = $this->security->xss_clean($data);
			$response = $this->CommonMdl->updateData($data, array('tts_category_id' => $this->input->post('tts_category_id')), 'tbl_tts_task_category');

			if ($response) {
				$message = 'Category has been updated successfully.';
			} else {
				$message = 'Something Went Wrong';
			}
		} else {

// print_data($_POST);
			$data = array(
				'tts_category_title' => trim($this->input->post('tts_category_title')),
				'tts_category_status' => $this->input->post('tts_category_status'),
				'created_on' => date("Y-m-d H:i:s"),
				'updated_on' => date("Y-m-d H:i:s"),
				'created_by' => $this->session->userdata('cv_user_id'),
				'updated_by' => $this->session->userdata('cv_user_id')
			);

			$data = $this->security->xss_clean($data);

			$response = $this->CommonMdl->insertRow($data, 'tbl_tts_task_category');

			if ($response) {
				$message = 'Category has been added successfully.';
			} else {
				$message = 'Something Went Wrong';
			}
		}

		$this->session->set_flashdata('message', $message);
		redirect('tts/master/ttscategories');
	}

	public function TTSTaskStatus($tts_task_status_id = 0)
	{
		$data['tts_task_status'] = $this->CommonMdl->getResult('tbl_tts_task_status', $clms = '*', $whr = '', array('col_name' => 'tts_task_status_id', 'order' => 'desc'));

		if ($tts_task_status_id != 0) {
			$data['edit_tts_task_status_data'] = $this->CommonMdl->getRow('tbl_tts_task_status', '*', array('tts_task_status_id' => $tts_task_status_id));
			// print_data($data['edit_tts_task_category_data']);
			if (empty($data['edit_tts_task_status_data'])) {
				redirect('tts/master/ttstaskstatus');
			}
		}

		$this->load->view('tts/masters/TaskStatusManagementView', $data);
	}

	public function addEditTTSTaskStatus($tts_task_status_id = 0)
	{
		if (isset($_POST['tts_task_status_id']) && !empty($_POST['tts_task_status_id'])) {

			

			$data = array(
				'tts_task_status_title' => trim($this->input->post('tts_task_title')),
				'tts_task_status' => $this->input->post('tts_task_status'),
				'updated_on' => date("Y-m-d H:i:s"),
				'updated_by' => $this->session->userdata('cv_user_id')
			);

			$response = $this->CommonMdl->updateData($data, array('tts_task_status_id' => $this->input->post('tts_task_status_id')), 'tbl_tts_task_status');

			if ($response) {
				$message = 'Status has been updated successfully.';
			} else {
				$message = 'Something Went Wrong';
			}
		} else {

// print_data($_POST);
			$data = array(
				'tts_task_status_title' => trim($this->input->post('tts_task_title')),
				'tts_task_status' => $this->input->post('tts_task_status'),
				'created_on' => date("Y-m-d H:i:s"),
				'updated_on' => date("Y-m-d H:i:s"),
				'created_by' => $this->session->userdata('cv_user_id'),
				'updated_by' => $this->session->userdata('cv_user_id')
			);

			// print_data($data);


			$response = $this->CommonMdl->insertRow($data, 'tbl_tts_task_status');

			if ($response) {
				$message = 'Status has been added successfully.';
			} else {
				$message = 'Something Went Wrong';
			}
		}

		$this->session->set_flashdata('message', $message);
		redirect('tts/master/ttstaskstatus');
	}

	public function Users()
	{
		$data['tts_roles'] = $this->CommonMdl->getResult('tbl_tts_role');

		if ($this->input->get('q')) {
			$data['users'] = $this->CommonMdl->getResult(
				'tbl_user',
				$clms = '*',
				array('user_delete_status' => 'no', 'agency_id' => $this->input->get('agency_id'), 'user_type' => 'tts'),
				array('col_name' => 'user_id', 'order' => 'desc')
			);
			foreach ($data['users'] as $key => $user) {
				$tts_role = $this->CommonMdl->getRow('tbl_tts_role', 'tts_role_title', array('tts_role_id' => $user->tts_role_id));
				$data['users'][$key]->tts_role_id = $tts_role->tts_role_title;
			}
			$html['_html'] = $this->load->view('masters/ajax/UserListAjax', $data, true);
			return $this->output->set_content_type('application/json')->set_output(json_encode($html));
     //print_data($data['users']);
		} else {
			$data['users'] = $this->CommonMdl->getResult(
				'tbl_user',
				$clms = '*',
				array('user_delete_status' => 'no', 'user_type' => 'tts'),
				array('col_name' => 'user_id', 'order' => 'desc')
			);
			foreach ($data['users'] as $key => $user) {
				$tts_role = $this->CommonMdl->getRow('tbl_tts_role', 'tts_role_title', array('tts_role_id' => $user->tts_role_id));
				$data['users'][$key]->tts_role_id = $tts_role->tts_role_title;
			}
		}

		$this->load->view('tts/masters/UserManagementView', $data);
	}

	public function addEditUser($user_id = 0)
	{

		if (isset($_POST['user_submit']) && !empty($_POST['user_submit'])) {
			if (isset($_FILES['user_image'])) {
				$user_image = '';
				$this->upload->initialize(set_upload_options(TTS_PROFILE_IMAGE));
				if ($this->upload->do_upload('user_image')) {
					$user_image = $this->upload->data();
				}
			}

			$data = array(
				'user_full_name' => trim($this->input->post('user_full_name')),
				'user_name' => trim($this->input->post('user_name')),
				'user_email' => trim($this->input->post('user_email')),
				'user_mobile' => trim($this->input->post('user_mobile')),
				'user_password' => md5($this->input->post('user_password')),
				'user_designation' => trim($this->input->post('user_designation')),
				'user_image' => isset($user_image['file_name']) ? $user_image['file_name'] : '',
				'user_status' => $this->input->post('user_status'),
				'user_type' => 'tts',
				'tts_role_id' => $this->input->post('tts_role_id'),
				'created_on' => date("Y-m-d H:i:s"),
				'updated_on' => date("Y-m-d H:i:s"),
				'updated_by' => $this->session->userdata('cv_user_id')
			);
			$data = $this->security->xss_clean($data);

			if (isset($_POST['user_id']) && !empty($_POST['user_id'])) {

		//Update
				if (empty($data['user_image'])) {
					unset($data['user_image']);
				}
				if (empty($this->input->post('user_password'))) {
					unset($data['user_password']);
				}
				unset($data['created_on']);

				$response1 = $this->CommonMdl->updateData($data, array('user_id' => $this->input->post('user_id')), 'tbl_user');
				if ($response1) {
					$message = 'User has been updated successfully.';
				} else {
					$message = 'Something Went Wrong';
				}
			} else {
		//Insert 
				$response = $this->CommonMdl->insertRow($data, 'tbl_user');

				if ($response) {
					$message = 'User has been added successfully.';
				} else {
					$message = 'Something Went Wrong';
				}
			}
			$this->session->set_flashdata('message', $message);
			redirect('tts/master/users');
		} else {
			$data['tts_roles'] = $this->CommonMdl->getResult('tbl_tts_role');

			if (decrypt($user_id) != 0) {
				$data['user'] = $this->CommonMdl->getRow('tbl_user', '*', array('user_id' => decrypt($user_id)));
				$user_projects = $this->CommonMdl->getResult('tbl_user_project', '*', array('user_id' => decrypt($user_id)));
				$projects = $this->CommonMdl->getResult('tbl_project_agency', '*', array('agency_id' => $data['user']->agency_id));

				$projects_data = array();
				foreach ($projects as $key => $value) {
					$projects_data[] = $this->CommonMdl->getRow('tbl_project', 'project_id,project_title', array('project_id' => $value->project_id));
				}
				if (empty($data['user'])) {
					redirect('tts/master/addedituser');
				}
			}

			$this->load->view('tts/masters/AddUserView', $data);
		}
	}

	public function deleteUser()
	{
     	//print_data($_POST);
		$data = array(
			'user_delete_status' => 'yes',
			'updated_on' => date("Y-m-d H:i:s"),
			'updated_by' => $this->session->userdata('cv_user_id')
		);

		$data = $this->security->xss_clean($data);
		$res = $this->CommonMdl->updateData($data, array('user_id' => $this->input->post('user_id')), 'tbl_user');

		if ($res) {
			echo json_encode(['status' => 1, 'message' => 'User deleted successfully.']);
			exit;
		} else {
			echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
			exit;
		}
	}

	public function Projects($project_id = 0)
	{
	$data['projects'] = $this->CommonMdl->getResult('tbl_project','project_id,project_title,project_status',array('project_type' => 'tts'),array('col_name' => 'project_id', 'order' => 'desc')
		);

		if ($project_id != 0) {
			$data['edit_project_data'] = $this->CommonMdl->getRow('tbl_project', '*', array('project_id' => $project_id));
			// print_data($data['edit_tts_task_category_data']);
			if (empty($data['edit_project_data'])) {
				redirect('tts/master/Projects');
			}
		}
		$data['cv_projects'] =  $this->CommonMdl->getResult('tbl_project',$clms='*',array('project_type'=>'cv'),array('col_name'=>'project_id','order'=>'desc'));

		$this->load->view('tts/masters/ProjectManagementView', $data);
	}

	public function addEditProject()
	{
		if (isset($_POST['project_id']) && !empty($_POST['project_id'])) {

		//Update
			$data = array(
				'project_title' => trim($this->input->post('project_title')),
				'project_status' => $this->input->post('project_status'),
				'updated_on' => date("Y-m-d H:i:s"),
				'updated_by' => $this->session->userdata('cv_user_id')
			);

			$response = $this->CommonMdl->updateData($data, array('project_id' => $this->input->post('project_id')), 'tbl_project');

			if ($response) {
				$message = 'Project has been updated successfully.';
			} else {
				$message = 'Something Went Wrong';
			}
		} else {

			//Insert
			$data = array(
				'project_title' => trim($this->input->post('project_title')),
				'project_status' => $this->input->post('project_status'),
				'project_type' => 'tts',
				'created_on' => date("Y-m-d H:i:s"),
				'updated_on' => date("Y-m-d H:i:s"),
				'updated_by' => $this->session->userdata('cv_user_id')
			);

			$response = $this->CommonMdl->insertRow($data, 'tbl_project');

			if ($response) {
				$message = 'Project has been added successfully.';
			} else {
				$message = 'Something Went Wrong';
			}
		}

		$this->session->set_flashdata('message', $message);
		redirect('tts/master/Projects');
	}


	public function check_unique()
	{

		$cond = '';

		if ($this->input->post('user_email') && $this->input->post('user_id') == '') {
			$cond = array('user_email' => $this->input->post('user_email'));
		} else if ($this->input->post('user_email') && $this->input->post('user_id') != '') {
			$cond = array('user_email' => $this->input->post('user_email'), 'user_id!=' => $this->input->post('user_id'));
		} else if ($this->input->post('user_mobile') && $this->input->post('user_id') == '') {
			$cond = array('user_mobile' => $this->input->post('user_mobile'));
		} else if ($this->input->post('user_mobile') && $this->input->post('user_id') != '') {
			$cond = array('user_mobile' => $this->input->post('user_mobile'), 'user_id!=' => $this->input->post('user_id'));
		} else if ($this->input->post('user_name') && $this->input->post('user_id') == '') {
			$cond = array('user_name' => $this->input->post('user_name'));
		} else if ($this->input->post('user_name') && $this->input->post('user_id') != '') {
			$cond = array('user_name' => $this->input->post('user_name'), 'user_id!=' => $this->input->post('user_id'));
		}

		$res = $this->CommonMdl->fetchNumRows('tbl_user', $cond, '');

		if ($res > 0) {
			echo "1";
		} else {
			echo "2";
		}
	}
}
