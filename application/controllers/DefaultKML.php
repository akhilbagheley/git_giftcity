<?php

use Mpdf\Tag\Em;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

defined('BASEPATH') or exit('Not direct script access allowed');

class  DefaultKML extends MY_Controller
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
	


	public function category($kml_category_id = 0)
	{

		$data['category'] =  $this->CommonMdl->getResult('tbl_kml_category', $clms = '*', array('category_delete_status' => 'no'), array('col_name' => 'kml_category_id', 'order' => 'asc'));
		if ($kml_category_id != 0) {
			//echo $kml_category_id; die;
			$data['edit_category'] = $this->CommonMdl->getRow('tbl_kml_category', '*', array('kml_category_id' => $kml_category_id));
			//echo $this->db->last_query(); die;
			if (empty($data['edit_category'])) {
				redirect('DefaultKML/category');
			}
		}
		
		$this->load->view('masters/kml/CategoryAddEditView', $data);
	}

	public function insertAndUpdateCategoryData($category_id = 0)
	{
		if (isset($_POST['category_edit_id']) && !empty($_POST['category_edit_id'])) {
			$existing_category = $this->CommonMdl->getRow('tbl_kml_category', '*', array('category_name' => $this->input->post('category_name'), 'kml_category_id !=' => $this->input->post('category_edit_id')));
			if (empty($existing_category)) {
				$data = array(
					'category_name' => trim($this->input->post('category_name')),
					'category_status' => $this->input->post('category_status'),
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $this->session->userdata('cv_user_id')
				);
				if (isset($_FILES['category_icon'])) {
						$category_icon = '';
						$this->upload->initialize(set_upload_options(CATEGORY_ICON));
						if ($this->upload->do_upload('category_icon')) {
							$fileNmae = $this->upload->data();
							$category_icon =  $fileNmae['file_name'];
							$data['category_icon'] = $category_icon;
						}
					}

				$existing_category = $this->CommonMdl->getRow('tbl_kml_category', '*', array('kml_category_id' => $_POST['category_edit_id']));

				$response = $this->CommonMdl->updateData($data, array('kml_category_id' => $this->input->post('category_edit_id')), 'tbl_kml_category');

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
							'action_on' => 'KML Category',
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

			$existing_category = $this->CommonMdl->getRow('tbl_kml_category', '*', array('category_name' => trim($this->input->post('category_name'))));
			if (empty($existing_category)) {
				$data = array(
					'category_name' => trim($this->input->post('category_name')),
					'category_status' => $this->input->post('category_status'),
					'created_on' => date("Y-m-d H:i:s"),
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $this->session->userdata('cv_user_id')
				);
				
				if (isset($_FILES['category_icon'])) {
						$category_icon = '';
						$this->upload->initialize(set_upload_options(CATEGORY_ICON));
						if ($this->upload->do_upload('category_icon')) {
							$fileNmae = $this->upload->data();
							$category_icon =  $fileNmae['file_name'];
							$data['category_icon'] = $category_icon;
						}
					}

				$response =  $this->CommonMdl->insertRow($data, 'tbl_kml_category');

				if ($response) {

					// Start Insert User activities in user audit log table
					$user_audit_log_data = array(
						'action_on' => 'KML Category',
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
		redirect('DefaultKML/category');
	}

	public function deleteCategory()
	{
		$data = array(
			'category_delete_status' => 'yes',
			'updated_on' => date("Y-m-d H:i:s"),
			'updated_by' => $this->session->userdata('cv_user_id')
		);
		$data = $this->security->xss_clean($data);

		$res = $this->CommonMdl->updateData($data, array('kml_category_id' => $this->input->post('category_id')), 'tbl_kml_category');
		if ($res) {


			// Start Insert User activities in user audit log table
			$category = $this->CommonMdl->getRow('tbl_kml_category', '*', array('kml_category_id' => $this->input->post('category_id')));
			$user_audit_log_data = array(
				'action_on' => 'KML Category',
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

    public function kml($kml_id = 0){
	
		$data['category'] =  $this->CommonMdl->getResult('tbl_kml_category', $clms = '*', array('category_delete_status' => 'no'), array('col_name' => 'kml_category_id', 'order' => 'asc'));
        $data['kmlList'] =  $this->CommonMdl->getResult('tbl_kml', $clms = '*', array('category_delete_status' => 'no'), array('col_name' => 'id', 'order' => 'desc'));
		if ($kml_id != 0) {
			$data['edit_kml_data'] = $this->CommonMdl->getRow('tbl_kml', '*', array('id' => $kml_id));
			if (empty($data['edit_kml_data'])) {
				redirect('DefaultKML/kml');
			}
		}
		$this->load->view('masters/kml/KmlAddEditView', $data);
	}

	public function insertAndUpdateKmlData(){
		if (isset($_POST['kml_id']) && !empty($_POST['kml_id'])) {
				$data = array(
					'name' => trim($this->input->post('name')),
					'kml_category_id'=>$this->input->post('kml_category_id'),
					'kml_status' => $this->input->post('kml_status'),
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $this->session->userdata('cv_user_id')
				);

				if (isset($_FILES['location_data'])) {
						$location_data = '';
						$this->upload->initialize(set_upload_options(LOCATION_DOCUMENT));
						if ($this->upload->do_upload('location_data')) {
							$fileNmae = $this->upload->data();
							$location_data =  $fileNmae['file_name'];
							$data['location_data'] = $location_data;
						}
					}

				$existing_category = $this->CommonMdl->getRow('tbl_kml', '*', array('id' => $_POST['kml_id']));

				$response = $this->CommonMdl->updateData($data, array('id' => $this->input->post('kml_id')), 'tbl_kml');

				if ($response) {

					$action_count = 0;
					$user_audit_log_action = '';
					if ($existing_category->name != $data['name'] || $existing_category->kml_status != $data['kml_status']) {

						$break = '';
						$user_audit_log_action = ' fields ';

						if ($existing_category->name != $data['name']) {
							$user_audit_log_action .= $break . 'Name from ' . $existing_category->name . ' to ' . $data['name'] . ' ';
							$break = 'and ';
							$action_count++;
						}
						if ($existing_category->kml_status != $data['kml_status']) {
							$user_audit_log_action .= $break . 'Status from ' . (($existing_category->kml_status == 1) ? 'Active' : 'Inactive') . ' to ' . (($data['kml_status'] == 1) ? 'Active' : 'Inactive') . ' ';
							$break = 'and ';
							$action_count++;
						}

						$audit_log_msg = 'You have updated the ' . $user_audit_log_action . ' in the Default KML ' . $existing_category->name . '.';

						if ($action_count < 2) {
							$audit_log_msg = str_replace("fields", "", $audit_log_msg);
						}
						$user_audit_log_data = array(
							'action_on' => ' Default KML',
							'action_type' => 'update',
							'action' => $audit_log_msg,
							'description' => json_encode($existing_category),
						);
						add_user_audit_log($user_audit_log_data);
					}
					$message = 'KML has been updated successfully.';
				} else {
					$message = 'Something Went Wrong';
				}
		} else {
				$data = array(
					'name' => trim($this->input->post('name')),
					'kml_category_id'=>$this->input->post('kml_category_id'),
					'kml_status' => $this->input->post('kml_status'),
					'created_on' => date("Y-m-d H:i:s"),
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $this->session->userdata('cv_user_id')
				);
				if (isset($_FILES['location_data'])) {
					$location_data = '';
					$this->upload->initialize(set_upload_options(LOCATION_DOCUMENT));
					if ($this->upload->do_upload('location_data')) {
						$fileNmae = $this->upload->data();
						$location_data =  $fileNmae['file_name'];
						$data['location_data'] = $location_data;
					}
				}
				
				$response =  $this->CommonMdl->insertRow($data, 'tbl_kml');

				if ($response) {

					$user_audit_log_data = array(
						'action_on' => 'Default KML ',
						'action_type' => 'create',
						'action' => 'You have added new category ' . $data['name'] . '.',
						'description' => json_encode($data),
					);
					add_user_audit_log($user_audit_log_data);
					$message = 'KML has been added successfully';
				} else {
					$message = 'Something Went Wrong';
				}
		}

		$this->session->set_flashdata('message', $message);
		redirect('DefaultKML/kml');
	}

	public function deleteKml()
	{
		$data = array(
			'category_delete_status' => 'yes',
			'updated_on' => date("Y-m-d H:i:s"),
			'updated_by' => $this->session->userdata('cv_user_id')
		);
		$data = $this->security->xss_clean($data);

		$res = $this->CommonMdl->updateData($data, array('id' => $this->input->post('kml_id')), 'tbl_kml');
		if ($res) {


			// Start Insert User activities in user audit log table
			$category = $this->CommonMdl->getRow('tbl_kml', '*', array('id' => $this->input->post('kml_id')));
			$user_audit_log_data = array(
				'action_on' => ' Default KML',
				'action_type' => 'delete',
				'action' => 'You have deleted the activity ' . $category->name . '.',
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
