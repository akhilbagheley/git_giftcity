<?php

use Mpdf\Tag\Em;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

defined('BASEPATH') or exit('Not direct script access allowed');

class  Fieldtestmaster extends MY_Controller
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



    
	public function fieldtestingCategory($id = 0)
	{

		$data['category'] =  $this->CommonMdl->getResult('tbl_project_field_test_category', $clms = '*', array('is_deleted' => 'no'), array('col_name' => 'id', 'order' => 'asc'));
		if ($id != 0) {
			//echo $id; die;
			$data['edit_category'] = $this->CommonMdl->getRow('tbl_project_field_test_category', '*', array('id' => $id));
			//echo $this->db->last_query(); die;
			if (empty($data['edit_category'])) {
				redirect('fieldtestmaster/fieldtestingCategory');
			}
		}
		// print_data($data);
		$this->load->view('field-test-master/fieldTestCategoryAddEditView', $data);
	}

	public function insertAndUpdateFieldtestingCategory($category_id = 0)
	{
		if (isset($_POST['filed_test_category_id']) && !empty($_POST['filed_test_category_id'])) {
			$existing_category = $this->CommonMdl->getRow('tbl_project_field_test_category', '*', array('field_test_category_name' => $this->input->post('field_test_category_name'), 'id !=' => $this->input->post('filed_test_category_id')));
			if (empty($existing_category)) {
				$data = array(
					'field_test_category_name' => trim($this->input->post('field_test_category_name')),
					'field_test_category_status' => $this->input->post('field_test_category_status'),
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $this->session->userdata('cv_user_id')
				);
				//$data = $this->security->xss_clean($data);
				

				$existing_category = $this->CommonMdl->getRow('tbl_project_field_test_category', '*', array('id' => $_POST['filed_test_category_id']));

				$response = $this->CommonMdl->updateData($data, array('id' => $this->input->post('filed_test_category_id')), 'tbl_project_field_test_category');

				if ($response) {

					// Start Insert User activities in user audit log table
					$action_count = 0;
					$user_audit_log_action = '';
					if ($existing_category->field_test_category_name != $data['field_test_category_name'] || $existing_category->field_test_category_status != $data['field_test_category_status']) {

						$break = '';
						$user_audit_log_action = ' fields ';

						if ($existing_category->field_test_category_name != $data['field_test_category_name']) {
							$user_audit_log_action .= $break . 'Name from ' . $existing_category->field_test_category_name . ' to ' . $data['field_test_category_name'] . ' ';
							$break = 'and ';
							$action_count++;
						}


						if ($existing_category->field_test_category_status != $data['field_test_category_status']) {
							$user_audit_log_action .= $break . 'Status from ' . (($existing_category->field_test_category_status == 1) ? 'Active' : 'Inactive') . ' to ' . (($data['field_test_category_status'] == 1) ? 'Active' : 'Inactive') . ' ';
							$break = 'and ';
							$action_count++;
						}

						$audit_log_msg = 'You have updated the ' . $user_audit_log_action . ' in the Category ' . $existing_category->field_test_category_name . '.';

						if ($action_count < 2) {
							$audit_log_msg = str_replace("fields", "", $audit_log_msg);
						}

						$user_audit_log_data = array(
							'action_on' => 'Filed Test Category',
							'action_type' => 'update',
							'action' => $audit_log_msg,
							'description' => json_encode($existing_category),
						);
						add_user_audit_log($user_audit_log_data);
					}

					// End Insert User activities in user audit log table
					$message = 'Field Category has been updated successfully.';
				} else {
					$message = 'Something Went Wrong';
				}
			} else {
				$message = 'category name already exists';
				$this->session->set_flashdata('field_test_category_name', $this->input->post('field_test_category_name'));
				$this->session->set_flashdata('is_error', 1);
			}
		} else {

			$existing_category = $this->CommonMdl->getRow('tbl_project_field_test_category', '*', array('field_test_category_name' => trim($this->input->post('field_test_category_name'))));
			if (empty($existing_category)) {
				$data = array(
					'field_test_category_name' => trim($this->input->post('field_test_category_name')),
					'field_test_category_status' => $this->input->post('field_test_category_status'),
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

				$response =  $this->CommonMdl->insertRow($data, 'tbl_project_field_test_category');

				if ($response) {

					// Start Insert User activities in user audit log table
					$user_audit_log_data = array(
						'action_on' => 'Category',
						'action_type' => 'create',
						'action' => 'You have added new category ' . $data['field_test_category_name'] . '.',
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
				$this->session->set_flashdata('field_test_category_name', $this->input->post('field_test_category_name'));
				$this->session->set_flashdata('is_error', 1);
			}
		}

		$this->session->set_flashdata('message', $message);
		redirect('fieldtestmaster/fieldtestingCategory');
	}

	public function deleteFieldtestingCategory()
	{
		$data = array(
			'is_deleted' => 'yes',
			'updated_on' => date("Y-m-d H:i:s"),
			'updated_by' => $this->session->userdata('cv_user_id')
		);
		$data = $this->security->xss_clean($data);

		$res = $this->CommonMdl->updateData($data, array('id' => $this->input->post('category_id')), 'tbl_project_field_test_category');
		if ($res) {


			// Start Insert User activities in user audit log table
			$category = $this->CommonMdl->getRow('tbl_project_field_test_category', '*', array('id' => $this->input->post('category_id')));
			$user_audit_log_data = array(
				'action_on' => 'Category',
				'action_type' => 'delete',
				'action' => 'You have deleted the activity ' . $category->field_test_category_name . '.',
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

}