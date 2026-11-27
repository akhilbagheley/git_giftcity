<?php

use Mpdf\Tag\Em;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

defined('BASEPATH') or exit('Not direct script access allowed');

class  Training extends MY_Controller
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

	public function manual()
	{
		$this->load->view('masters/trainning/category');
	}

	public function get_all()
	{
		// $categories = $this->db->order_by('sequence', 'ASC')->get('tbl_categories')->result_array();
		$categories = $this->db
			->where('is_deleted !=', 1)
			->order_by('sequence', 'ASC')
			->get('tbl_categories')
			->result_array();


		echo json_encode([
			'status' => true,
			'data'   => $categories,
			'token'  => $this->security->get_csrf_hash()
		]);
	}

	public function save()
	{
		$this->load->library('form_validation');

		$this->form_validation->set_rules(
			'category_name',
			'Category Name',
			'required|trim|is_unique[tbl_categories.category_name]',
			['is_unique' => 'This category name already exists.']
		);

		$this->form_validation->set_rules(
			'sequence',
			'Sequence',
			'required|numeric|is_unique[tbl_categories.sequence]',
			['is_unique' => 'This sequence number is already used.']
		);

		if ($this->form_validation->run() == FALSE) {
			$response = [
				'status' => false,
				'errors' => [
					'category_name' => form_error('category_name'),
					'sequence'      => form_error('sequence')
				],
				'token' => $this->security->get_csrf_hash()
			];
		} else {
			$data = [
				'category_name'   => $this->input->post('category_name'),
				'sequence'        => $this->input->post('sequence'),
				'category_status' => $this->input->post('category_status')
			];

			$this->db->insert('tbl_categories', $data);

			// return all tbl_categories again
			$categories = $this->db->order_by('sequence', 'ASC')->get('tbl_categories')->result_array();

			$response = [
				'status' => true,
				'message' => 'Category saved successfully',
				'data' => $categories,
				'token' => $this->security->get_csrf_hash()
			];
		}

		echo json_encode($response);
	}
	//
	public function edit($id)
	{
		$category = $this->db->get_where('tbl_categories', ['id' => $id])->row_array();

		echo json_encode([
			'status' => $category ? true : false,
			'data'   => $category,
			'token'  => $this->security->get_csrf_hash()
		]);
	}

	public function update()
	{
		$id = $this->input->post('id');

		$this->form_validation->set_rules(
			'category_name',
			'Category Name',
			'required|callback_unique_category_name[' . $id . ']'
		);

		$this->form_validation->set_rules(
			'sequence',
			'Sequence',
			'required|callback_unique_sequence[' . $id . ']'
		);


		if ($this->form_validation->run() == FALSE) {
			$response = [
				'status' => false,
				'errors' => [
					'category_name' => form_error('category_name'),
					'sequence'      => form_error('sequence')
				],
				'token' => $this->security->get_csrf_hash()
			];
		} else {
			$data = [
				'category_name'   => $this->input->post('category_name'),
				'sequence'        => $this->input->post('sequence'),
				'category_status' => $this->input->post('category_status')
			];

			$this->db->where('id', $id)->update('tbl_categories', $data);

			// return all tbl_categories again
			$categories = $this->db->order_by('sequence', 'ASC')->get('tbl_categories')->result_array();

			$response = [
				'status' => true,
				'message' => 'Category updated successfully',
				'data' => $categories,
				'token' => $this->security->get_csrf_hash()
			];
		}

		echo json_encode($response);
	}

	public function unique_category_name($category_name, $id)
	{
		$this->db->where('category_name', $category_name);
		$this->db->where('id !=', $id); // ignore current row
		$exists = $this->db->get('tbl_categories')->num_rows();

		if ($exists > 0) {
			$this->form_validation->set_message(
				'unique_category_name',
				'The {field} field must contain a unique value.'
			);
			return FALSE;
		}
		return TRUE;
	}

	public function unique_sequence($sequence, $id)
	{
		$this->db->where('sequence', $sequence);
		$this->db->where('id !=', $id);
		$exists = $this->db->get('tbl_categories')->num_rows();

		if ($exists > 0) {
			$this->form_validation->set_message(
				'unique_sequence',
				'The {field} field must contain a unique value.'
			);
			return FALSE;
		}
		return TRUE;
	}
	//addmanual
	public function addmanual()
	{

		$this->load->view('masters/trainning/manual');
	}

	public function getCategories()
	{
		$categories = $this->db
			->select('id, category_name, sequence')
			->from('tbl_categories')
			->where('category_status !=', 0)
			->where('is_deleted !=', 1)
			->order_by('sequence', 'ASC')
			->get()
			->result_array();

		echo json_encode($categories);
	}



	// public function insert_manual()
	// {
	// 	$id = $this->input->post('id'); // hidden id for edit

	// 	// ====== VALIDATION ======
	// 	$this->load->library('form_validation');

	// 	$this->form_validation->set_rules('category_id', 'Category', 'required|integer');
	// 	$this->form_validation->set_rules('sequence', 'Sequence', 'required|integer');
	// 	$this->form_validation->set_rules('h_name', 'Hindi Name', 'required|trim');
	// 	$this->form_validation->set_rules('e_name', 'English Name', 'required|trim');
	// 	$this->form_validation->set_rules('category_status', 'Status', 'required|in_list[0,1]');

	// 	// If new insert, file is required
	// 	if (empty($id) && empty($_FILES['manual_file']['name'])) {
	// 		echo json_encode([
	// 			'status' => false,
	// 			'errors' => ['manual_file' => 'Manual PDF is required']
	// 		]);
	// 		return;
	// 	}

	// 	if ($this->form_validation->run() === FALSE) {
	// 		// Return field-wise errors instead of one big HTML string
	// 		$errors = [];
	// 		foreach ($_POST as $key => $val) {
	// 			if (form_error($key)) {
	// 				$errors[$key] = strip_tags(form_error($key));
	// 			}
	// 		}

	// 		echo json_encode([
	// 			'status' => false,
	// 			'errors' => $errors
	// 		]);
	// 		return;
	// 	}

	// 	// ====== CHECK UNIQUE SEQUENCE ======
	// 	$this->db->where('category_id', $this->input->post('category_id'));
	// 	$this->db->where('sequence', $this->input->post('sequence'));
	// 	if ($id) {
	// 		$this->db->where('id !=', $id); // skip self on update
	// 	}
	// 	$exists = $this->db->get('tbl_manuals')->row();
	// 	if ($exists) {
	// 		echo json_encode([
	// 			'status' => false,
	// 			'errors' => ['sequence' => 'This sequence is already used in this category.']
	// 		]);
	// 		return;
	// 	}

	// 	$document_name = '';

	// 	// ====== FILE UPLOAD CONFIG ======
	// 	$config['upload_path']   = 'uploads/manuals/';
	// 	$config['allowed_types'] = 'pdf';
	// 	$config['max_size']      = 20480;
	// 	$config['encrypt_name']  = TRUE;

	// 	$this->load->library('upload', $config);
	// 	$this->upload->initialize($config);

	// 	if (!empty($_FILES['manual_file']['name'])) {
	// 		if (!$this->upload->do_upload('manual_file')) {
	// 			echo json_encode([
	// 				'status' => false,
	// 				'errors' => ['manual_file' => $this->upload->display_errors('', '')]
	// 			]);
	// 			return;
	// 		}

	// 		$file = $this->upload->data();
	// 		$document_name = $file['file_name'];

	// 		// Delete old file if editing
	// 		if ($id) {
	// 			$oldFile = $this->db->select('file_path')
	// 				->where('id', $id)
	// 				->get('tbl_manuals')
	// 				->row();
	// 			if ($oldFile && !empty($oldFile->file_path) && file_exists(FCPATH . $oldFile->file_path)) {
	// 				unlink(FCPATH . $oldFile->file_path);
	// 			}
	// 		}
	// 	}

	// 	// ====== DATA PREP ======
	// 	$data = [
	// 		'category_id'         => $this->input->post('category_id'),
	// 		'sequence'            => $this->input->post('sequence'),
	// 		'manual_name_hindi'   => $this->input->post('h_name'),
	// 		'manual_name_english' => $this->input->post('e_name'),
	// 		'category_status'     => $this->input->post('category_status'),
	// 	];

	// 	if ($document_name) {
	// 		$data['file_path'] = 'uploads/manuals/' . $document_name;
	// 	}

	// 	// ====== INSERT OR UPDATE ======
	// 	if ($id) {
	// 		$this->db->where('id', $id)->update('tbl_manuals', $data);
	// 	} else {
	// 		$data['created_at'] = date('Y-m-d H:i:s');
	// 		$this->db->insert('tbl_manuals', $data);
	// 	}

	// 	$result = $this->db->select('m.*, c.category_name')
	// 		->from('tbl_manuals m')
	// 		->join('tbl_categories c', 'c.id = m.category_id', 'left')
	// 		->order_by('m.id', 'DESC')
	// 		->get()
	// 		->result_array();

	// 	echo json_encode([
	// 		'status' => true,
	// 		'data'   => $result
	// 	]);
	// }


	public function insert_manual()
	{
		$id = $this->input->post('id'); // hidden id for edit

		// ====== VALIDATION ======
		$this->load->library('form_validation');

		$this->form_validation->set_rules('category_id', 'Category', 'required|integer');
		$this->form_validation->set_rules('sequence', 'Sequence', 'required|integer');
		$this->form_validation->set_rules('h_name', 'Hindi Name', 'required|trim');
		$this->form_validation->set_rules('e_name', 'English Name', 'required|trim');
		$this->form_validation->set_rules('category_status', 'Status', 'required|in_list[0,1]');

		// If new insert, manual file is required
		if (empty($id) && empty($_FILES['manual_file']['name'])) {
			echo json_encode([
				'status' => false,
				'errors' => ['manual_file' => 'Manual PDF is required']
			]);
			return;
		}

		if ($this->form_validation->run() === FALSE) {
			$errors = [];
			foreach ($_POST as $key => $val) {
				if (form_error($key)) {
					$errors[$key] = strip_tags(form_error($key));
				}
			}
			echo json_encode([
				'status' => false,
				'errors' => $errors
			]);
			return;
		}

		// ====== CHECK UNIQUE SEQUENCE ======
		$this->db->where('category_id', $this->input->post('category_id'));
		$this->db->where('sequence', $this->input->post('sequence'));
		if ($id) {
			$this->db->where('id !=', $id); // skip self on update
		}
		$exists = $this->db->get('tbl_manuals')->row();
		if ($exists) {
			echo json_encode([
				'status' => false,
				'errors' => ['sequence' => 'This sequence is already used in this category.']
			]);
			return;
		}

		$document_name = '';
		$thumb_name    = '';

		// ====== UPLOAD CONFIG ======
		$this->load->library('upload');

		// --- Upload Manual PDF ---
		if (!empty($_FILES['manual_file']['name'])) {
			$config['upload_path']   = 'uploads/manuals/';
		    $config['allowed_types'] = '*';   // All file types allowed
            $config['max_size']      = 1024000; // 1 GB = 1024 MB = 1024000 KB
			$config['encrypt_name']  = TRUE;

			$this->upload->initialize($config);
			if (!$this->upload->do_upload('manual_file')) {
				echo json_encode([
					'status' => false,
					'errors' => ['manual_file' => $this->upload->display_errors('', '')]
				]);
				return;
			}
			$file = $this->upload->data();
			$document_name = $file['file_name'];

			// Delete old manual if editing
			if ($id) {
				$oldFile = $this->db->select('file_path')->where('id', $id)->get('tbl_manuals')->row();
				if ($oldFile && !empty($oldFile->file_path) && file_exists(FCPATH . $oldFile->file_path)) {
					unlink(FCPATH . $oldFile->file_path);
				}
			}
		}

		// --- Upload Thumbnail (JPG/JPEG) ---
		if (!empty($_FILES['thumb_file']['name'])) {
			$config['upload_path']   = 'uploads/manuals/thumbs/';
			$config['allowed_types'] = 'jpg|jpeg|png';
			$config['max_size']      = 5120; // 5 MB
			$config['encrypt_name']  = TRUE;

			$this->upload->initialize($config);
			if (!$this->upload->do_upload('thumb_file')) {
				echo json_encode([
					'status' => false,
					'errors' => ['thumb_file' => $this->upload->display_errors('', '')]
				]);
				return;
			}
			$thumb = $this->upload->data();
			$thumb_name = $thumb['file_name'];

			// Delete old thumbnail if editing
			if ($id) {
				$oldThumb = $this->db->select('thumbnail_path')->where('id', $id)->get('tbl_manuals')->row();
				if ($oldThumb && !empty($oldThumb->thumbnail_path) && file_exists(FCPATH . $oldThumb->thumbnail_path)) {
					unlink(FCPATH . $oldThumb->thumbnail_path);
				}
			}
		}

		// ====== DATA PREP ======
		$data = [
			'category_id'         => $this->input->post('category_id'),
			'sequence'            => $this->input->post('sequence'),
			'manual_name_hindi'   => $this->input->post('h_name'),
			'manual_name_english' => $this->input->post('e_name'),
			'category_status'     => $this->input->post('category_status'),
		];

		if ($document_name) {
			$data['file_path'] = 'uploads/manuals/' . $document_name;
		}
		if ($thumb_name) {
			$data['thumbnail_path'] = 'uploads/manuals/thumbs/' . $thumb_name;
		}

		// ====== INSERT OR UPDATE ======
		if ($id) {
			$this->db->where('id', $id)->update('tbl_manuals', $data);
		} else {
			$data['created_at'] = date('Y-m-d H:i:s');
			$this->db->insert('tbl_manuals', $data);
		}

		$result = $this->db->select('m.*, c.category_name')
			->from('tbl_manuals m')
			->join('tbl_categories c', 'c.id = m.category_id', 'left')
			->order_by('m.id', 'DESC')
			->get()
			->result_array();

		echo json_encode([
			'status' => true,
			'data'   => $result
		]);
	}




	public function get_manuals()
	{
		$result = $this->db->select('m.*, c.category_name')
			->from('tbl_manuals m')
			->join('tbl_categories c', 'c.id = m.category_id', 'left')
			->order_by('m.id', 'DESC')
			->where('m.is_deleted !=', 1)
			->get()
			->result_array();

		echo json_encode([
			'status' => true,
			'data'   => $result
		]);
	}

	//view manual
	public function manualView()
	{

		$this->load->view('masters/trainning/manual-view');
	}


	public function getManuals()
	{
		$categoryIds = $this->input->get('category_ids');

		$this->db->select('m.*, c.category_name')
			->from('tbl_manuals m')
			->join('tbl_categories c', 'c.id = m.category_id', 'left')
			->where('m.category_status !=', 0)
			->where('m.is_deleted !=', 1);
		if (!empty($categoryIds)) {
			if (is_array($categoryIds)) {
				$this->db->where_in('m.category_id', $categoryIds);
			} else {
				$this->db->where('m.category_id', $categoryIds);
			}
		}

		$this->db->order_by('m.sequence', 'ASC');
		$result = $this->db->get()->result_array();

		echo json_encode($result);
	}

	//
	public function categorydelete($id)
	{
		// Soft delete
		$this->db->where('id', $id);
		$update = $this->db->update('tbl_categories', ['is_deleted' => 1]);

		if ($update) {
			// Get updated categories list (excluding deleted)
			$categories = $this->db
				->where('is_deleted !=', 1)
				->order_by('sequence', 'ASC')
				->get('tbl_categories')
				->result_array();

			$response = [
				'status' => true,
				'message' => 'Category deleted successfully',
				'data' => $categories,
				'token' => $this->security->get_csrf_hash()
			];
		} else {
			$response = [
				'status' => false,
				'message' => 'Failed to delete category',
				'data' => [],
				'token' => $this->security->get_csrf_hash()
			];
		}

		echo json_encode($response);
	}
	//
	public function manualdelete($id)
	{
		// Soft delete
		$this->db->where('id', $id);
		$update = $this->db->update('tbl_manuals', ['is_deleted' => 1]);

		if ($update) {
			// Get updated manual list (excluding deleted)
			$result = $this->db->select('m.*, c.category_name')
				->from('tbl_manuals m')
				->join('tbl_categories c', 'c.id = m.category_id', 'left')
				->order_by('m.id', 'DESC')
				->where('m.is_deleted !=', 1)
				->get()
				->result_array();

			$response = [
				'status' => true,
				'message' => 'Manual deleted successfully',
				'data' => $result,
				'token' => $this->security->get_csrf_hash()
			];
		} else {
			$response = [
				'status' => false,
				'message' => 'Failed to delete manual',
				'data' => [],
				'token' => $this->security->get_csrf_hash()
			];
		}

		echo json_encode($response);
	}
}
