<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

defined('BASEPATH') oR exit('Not direct script access allowed');
class  ProjectPhotos extends MY_Controller{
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
			$html = '<option value="">Select Project</option>';
			foreach($departmentList as $dataVal){
				
				$html .= '<option value="'. $dataVal->agency_id .'">'. $dataVal->agency_name .'</option>';

			}
		}else{
			$html = '<option value="">No found any data </option>';
		}

		$html .= '';
		echo $html;
		
		
	}
	
	
	

	
	
	
		
		
	public function ProjectPhotoVideo()
    {
		
		
		//$data['ProjectList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_project WHERE project_status	 = 1 order by project_title asc");
		
		$data['ProjectList'] = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		
		$data['mode'] = '';
		
		$this->load->view('porject-photos-video/porject-photos-video', $data);
		
	}
	
	
	
	public function AjaxProjectPhotoVideo($return_type = 'json_html')
	{
		$userID         = $this->session->userdata('cv_user_id');
		$main_project_id= $this->input->post('project_id');
			$this->db->select("up.*,p.project_title, u.user_full_name");
			$this->db->from("tbl_project_photo up");
			$this->db->join("tbl_project p", "p.project_id = up.project_id");
			$this->db->join("tbl_user u", "u.user_id = up.created_by");
			//$this->db->where("up.status", 1);
			$this->db->where("up.is_deleted", 0);				
			$this->db->where_in("up.project_id", $main_project_id);
			$this->db->order_by("up.id", "DESC");
			$projects = $this->db->get()->result();
			
			$data['projectPhoto_data'] = $projects;
			$data['mode'] = '';
		$final['html'] = $this->load->view('porject-photos-video/ajax/ajax-project-photo-video', $data, true);
		echo  $final['html'];
	}
	
	
	
	
	
	public function store() {
        $response = ['status' => 'error', 'message' => 'Something went wrong'];
		$userID         = $this->session->userdata('cv_user_id');
        $project_id          = $this->input->post('project_id');
        $department_id       = $this->input->post('department_id');
        $executive_agency_id = $this->input->post('executive_agency_id');
        $photo_title         = $this->input->post('photo_title');
		$photo_id          	 = $this->input->post('photo_id');

        if (empty($photo_title)) {
            echo json_encode(['status' => 'error', 'message' => 'Title is required']);
            return;
        }
		if(!empty($photo_id)){
			$photo = $this->db->get_where('tbl_project_photo', ['id' => $photo_id])->row();
			if (!$photo) {
				echo json_encode(['status' => 'error', 'message' => 'Record not found']);
				return;
			}
		}else if (empty($_FILES['photo_name_web']['name']) && empty($_FILES['photo_name_gallery']['name'])  && empty($_FILES['photo_name_camera']['name']) && empty($_FILES['video_name_camera']['name'])) {
			 echo json_encode(['status' => 'error', 'message' => 'File is required']);
            return;
		}

        // File upload handling  uploads/location_document/
		
		$config['upload_path']   = FCPATH . 'uploads/location_document/';
		$config['allowed_types'] = 'jpg|jpeg|png|mp4|mov|avi|webm';
		$config['max_size']      = 51200; // 50 MB
		$config['encrypt_name']  = TRUE;

        $this->upload->initialize($config);
		
		if (!is_dir($config['upload_path'])) {
			mkdir($config['upload_path'], 0777, true);
		}
		
		
        $uploadFileName = null;
        if (!empty($_FILES['photo_name_web']['name'])) {
            if ($this->upload->do_upload('photo_name_web')) {
                $uploadData = $this->upload->data();
                $file_path = $uploadData['file_name'];
				//$file_path = 'uploads/location_document/' . $uploadFileName;
				
				if (!empty($photo->uploaded_photo) && file_exists(FCPATH . $photo->uploaded_photo)) {
					unlink(FCPATH . $photo->uploaded_photo);
				}
            } else {
                echo json_encode(['status' => 'error', 'message' => $this->upload->display_errors()]);
                return;
            }
        }
		 if (isset($_FILES['photo_name_gallery']) && !empty($_FILES['photo_name_gallery']['name'])){
			if ($this->upload->do_upload('photo_name_gallery')) {
                $uploadData = $this->upload->data();
                $file_path = $uploadData['file_name'];
				//$file_path = 'uploads/location_document/' . $uploadFileName;
				
				if (!empty($photo->uploaded_photo) && file_exists(FCPATH . $photo->uploaded_photo)) {
					unlink(FCPATH . $photo->uploaded_photo);
				}
            } else {
                echo json_encode(['status' => 'error', 'message' => $this->upload->display_errors()]);
                return;
            }
		}

		// if (isset($_FILES['photo_name_camera']) && !empty($_FILES['photo_name_camera']['name'])){
		// 	if ($this->upload->do_upload('photo_name_camera')) {
        //         $uploadData = $this->upload->data();
        //         $file_path = $uploadData['file_name'];
		// 		//$file_path = 'uploads/location_document/' . $uploadFileName;
				
		// 		if (!empty($photo->uploaded_photo) && file_exists(FCPATH . $photo->uploaded_photo)) {
		// 			unlink(FCPATH . $photo->uploaded_photo);
		// 		}
        //     } else {
        //         echo json_encode(['status' => 'error', 'message' => $this->upload->display_errors()]);
        //         return;
        //     }
		// }

		if (isset($_FILES['photo_name_camera']) && !empty($_FILES['photo_name_camera']['name'])) {
			if ($this->upload->do_upload('photo_name_camera')) {
				$uploadData = $this->upload->data();
				$sourcePath = $uploadData['full_path'];       
				$fileDir    = $uploadData['file_path'];       
				$baseName   = $uploadData['raw_name'];       
				$fileExt    = strtolower($uploadData['file_ext']); 
				
				$webpName = $baseName . '.webp';
				$webpPath = $fileDir . $webpName;

				$img = null;
				if ($fileExt === '.jpg' || $fileExt === '.jpeg' || $fileExt === '.jfif') {
					$img = @imagecreatefromjpeg($sourcePath);
				} elseif ($fileExt === '.png') {
					$img = @imagecreatefrompng($sourcePath);
					if ($img) {
						if (function_exists('imagepalettetotruecolor'))
							@imagepalettetotruecolor($img);
						imagealphablending($img, true);
						imagesavealpha($img, true);
					}
				} elseif ($fileExt === '.gif') {
					$img = @imagecreatefromgif($sourcePath);
				}

				if ($img && function_exists('imagewebp')) {

					if (@imagewebp($img, $webpPath, 50)) {

						$file_path = $webpName;

					} else {

						$file_path = $uploadData['file_name'];
					}

					imagedestroy($img);

				} else {
					$file_path = $uploadData['file_name']; 
				}

				if (!empty($photo->uploaded_photo) && file_exists(FCPATH . $photo->uploaded_photo)) {
					unlink(FCPATH . $photo->uploaded_photo);
				}

			} else {
				echo json_encode(['status' => 'error', 'message' => $this->upload->display_errors()]);
				return;
			}
		}

		
		if (isset($_FILES['video_name_camera']) && !empty($_FILES['video_name_camera']['name'])){
			if ($this->upload->do_upload('video_name_camera')) {
                $uploadData = $this->upload->data();
                $file_path = $uploadData['file_name'];
				//$file_path = 'uploads/location_document/' . $uploadFileName;
				
				if (!empty($photo->uploaded_photo) && file_exists(FCPATH . $photo->uploaded_photo)) {
					unlink(FCPATH . $photo->uploaded_photo);
				}
            } else {
                echo json_encode(['status' => 'error', 'message' => $this->upload->display_errors()]);
                return;
            }
		}
		

        // Insert into DB
        $data = [
            'project_id'        => $project_id,
			'photo_latitude' 	=> $this->input->post('photo_latitude'),
			'photo_longitude' 	=> @$this->input->post('photo_longitude'),
            'photo_title'             => $photo_title
        ];
		if(!empty($file_path)){
			$data['photo_name']=$file_path;
		}
		
		if(!empty($photo_id)){
			$data['updated_by']=$userID;
			$data['updated_on']=date('Y-m-d H:i:s');
			$updata = $this->db->where('id', $photo_id)->update('tbl_project_photo', $data);
		}else{
			$data['updated_by']=$userID;
			$data['updated_on']=date('Y-m-d H:i:s');
			$data['created_by']=$userID;
			$data['status']=1;
			$data['created_on']=date('Y-m-d H:i:s');
			$updata = $this->db->insert('tbl_project_photo', $data);
		}
		
        if ($updata) {
            $response = ['status' => 'success', 'message' => 'Photo/Video uploaded successfully!'];
        } else {
            $response = ['status' => 'error', 'message' => 'Database insert failed'];
        }

        echo json_encode($response);
    }
	
	
	
	public function delete() {
		$id = $this->input->post('id');
		$photo = $this->db->get_where('tbl_project_photo', ['id' => $id])->row();

		if ($photo) {
			// Delete file from server
			if (!empty($photo->uploaded_photo) && file_exists(FCPATH . "uploads/location_document/".$photo->uploaded_photo)) {
				//unlink(FCPATH . "uploads/location_document/".$photo->uploaded_photo);
			}
			// Mark deleted
			$this->db->where('id', $id)->update('tbl_project_photo', [
				'status' => 0,
				'is_deleted' => 1
			]);
			echo json_encode(['status' => 1, 'message' => 'File deleted successfully']);
		} else {
			echo json_encode(['status' => 0, 'message' => 'Record not found']);
		}
	}
	
	


	
	
	
	
	
	
	
	/////////////// END CODE BY SANOJ ////////////////////////

}