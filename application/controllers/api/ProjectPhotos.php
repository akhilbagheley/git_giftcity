<?php
defined('BASEPATH') or exit('No direct script access allowed');

require(APPPATH . '/libraries/REST_Controller.php');


class ProjectPhotos extends REST_Controller
{

    private $__queryStatus = FALSE;



    public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('CustomMdl');
        $this->load->model('CommonMdl');
        //$this->load->model(array('api/LoginModal'));
    } //end constructor

    public function index()
    {
        show_404();
    } //end index function





    public function projectPhotoVideo_post()
    {
        $resp = array('status' => 0, 'message' => 'Something went wrong, please try again', 'result' => (object) array());

        $userId         = $this->input->post('userId');
        $main_project_id = $this->input->post('project_id');

        if (empty($userId) || empty($main_project_id)) {
            $resp['message'] = 'Missing required parameters: userId or project_id';
            return $this->response($resp, 400);
        }

        $this->db->select("up.*, p.project_title, u.user_full_name");
        $this->db->select(" CONCAT('" . base_url('uploads/location_document/') . "', up.photo_name) as photo_name,");

        $this->db->from("tbl_project_photo up");
        $this->db->join("tbl_project p", "p.project_id = up.project_id");
        $this->db->join("tbl_user u", "u.user_id = up.created_by");
        $this->db->where("up.is_deleted", 0);
        $this->db->where_in("up.project_id", $main_project_id);
        $this->db->order_by("up.id", "DESC");

        $projects = $this->db->get()->result();

        if (!empty($projects)) {
            $data['projectPhoto_data'] = $projects;
            $data['mode'] = '';

            $resp = array(
                'status' => 1,
                'message' => 'Success',
                'result' => (object) $data
            );
        } else {
            $resp['message'] = 'No project photos found';
        }

        return $this->response($resp, 200);
    }



    public function uploadProjectMedia_post()
    {
        $response = ['status' => 'error', 'message' => 'Something went wrong', 'result' => (object)[]];

        // Get POST data
        $userID         = $this->input->post('userId');
        $project_id     = $this->input->post('project_id');
        // $department_id  = $this->input->post('department_id');
        // $executive_agency_id = $this->input->post('executive_agency_id');
        $photo_title    = $this->input->post('photo_title');
        $photo_id       = $this->input->post('photo_id');
        $latitude       = $this->input->post('photo_latitude');
        $longitude      = $this->input->post('photo_longitude');

        // Validation
        if (empty($userID)) {
            $response['message'] = 'Unauthorized';
            return $this->response($response, 401);
        }
        if (empty($photo_title)) {
            $response['message'] = 'Photo/Video title is required';
            return $this->response($response, 400);
        }
        // print_r($_FILES)
        if (empty($_FILES['photo_name_web']['name']) && empty($_FILES['photo_name_gallery']['name']) && empty($_FILES['photo_name_camera']['name']) && empty($_FILES['video_name_camera']['name'])) {
            $response['message'] = 'File is required';
            return $this->response($response, 400);
        }

        // If updating existing record
        $photo = null;
        if (!empty($photo_id)) {
            $photo = $this->db->get_where('tbl_project_photo', ['id' => $photo_id])->row();
            if (!$photo) {
                $response['message'] = 'Record not found';
                return $this->response($response, 404);
            }
        }

        // Upload config
        $config['upload_path']   = FCPATH . 'uploads/location_document/';
        $config['allowed_types'] = 'jpg|jpeg|png|mp4|mov|avi|webm';
        $config['max_size']      = 51200; // 50MB
        $config['encrypt_name']  = TRUE;

        $this->upload->initialize($config);

        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, true);
        }

        $file_fields = ['photo_name_web'];
        $file_path = null;

        // foreach ($file_fields as $field) {
        //     if (!empty($_FILES[$field]['name'])) {
        //         if ($this->upload->do_upload($field)) {
        //             $uploadData = $this->upload->data();
        //             $file_path =  $uploadData['file_name'];

        //             if (!empty($photo) && !empty($photo->photo_name) && file_exists(FCPATH . $photo->photo_name)) {
        //                 unlink(FCPATH . $photo->photo_name);
        //             }
        //             break; 
        //         } else {
        //             $response['message'] = $this->upload->display_errors('', '');
        //             return $this->response($response, 400);
        //         }
        //     }
        // }
        foreach ($file_fields as $field) {
            if (!empty($_FILES[$field]['name'])) {
                if ($this->upload->do_upload($field)) {
                    $uploadData = $this->upload->data();
                    $originalPath  = $uploadData['full_path'];  // original file full path
                    $fileDir       = $uploadData['file_path'];  
                    $baseName      = $uploadData['raw_name'];   // filename without extension
                    $ext           = strtolower($uploadData['file_ext']); // .jpg/.png/.gif
                    $webpName  = $baseName . '.webp';
                    $webpPath  = $fileDir . $webpName;
                    $img = null;
                    if ($ext == '.jpg' || $ext == '.jpeg')  $img = @imagecreatefromjpeg($originalPath);
                    if ($ext == '.png') {
                        $img = @imagecreatefrompng($originalPath);
                        if ($img) {
                            if (function_exists('imagepalettetotruecolor')) @imagepalettetotruecolor($img);
                            imagealphablending($img, true);
                            imagesavealpha($img, true);
                        }
                    }
                    if ($ext == '.gif') $img = @imagecreatefromgif($originalPath);
                    if ($img && function_exists('imagewebp')) {
                        if (@imagewebp($img, $webpPath, 50)) {    // smaller webp size
                            $file_path = $webpName;              // ← use webp as final saved filename
                            imagedestroy($img);
                        } else {
                            log_message('error',"WebP failed: $webpPath");
                            $file_path = $uploadData['file_name']; // fallback to original
                        }

                    } else {
                        log_message('error',"WebP Creation Function Missing");
                        $file_path = $uploadData['file_name'];
                    }
                    if (!empty($photo) && !empty($photo->photo_name) && file_exists(FCPATH . $photo->photo_name)) {
                        unlink(FCPATH . $photo->photo_name);
                    }
                    break;
                } else {
                    $response['message'] = $this->upload->display_errors('', '');
                    return $this->response($response, 400);
                }
            }
        }


        $data = [
            'project_id'     => $project_id,
            'photo_title'    => $photo_title,
            'photo_latitude' => $latitude,
            'photo_longitude' => $longitude,
            'updated_by'     => $userID,
            'updated_on'     => date('Y-m-d H:i:s')
        ];
        if (!empty($file_path)) {
            $data['photo_name'] = $file_path;
        }
        if (empty($photo_id)) {
            $data['created_by'] = $userID;
            $data['status']     = 1;
            $data['created_on'] = date('Y-m-d H:i:s');
            $updata = $this->db->insert('tbl_project_photo', $data);
        } else {
            $updata = $this->db->where('id', $photo_id)->update('tbl_project_photo', $data);
        }
        if ($updata) {
            $response['status'] = 'success';
            $response['message'] = 'Photo/Video uploaded successfully!';
            $response['result'] = ['photo_id' => !empty($photo_id) ? $photo_id : $this->db->insert_id(), 'file_path' => $file_path];
        } else {
            $response['message'] = 'Database operation failed';
        }
        return $this->response($response, 200);
    }


    public function deletePhoto_post()
    {


        $id = $this->input->post('id');

        if (empty($id)) {
            echo json_encode(['status' => 0, 'message' => 'Photo ID is required']);
            return;
        }

        // Fetch record
        $photo = $this->db->get_where('tbl_project_photo', ['id' => $id, 'is_deleted' => 0])->row();

        if ($photo) {
            // Delete file from server
            if (!empty($photo->uploaded_photo) && file_exists(FCPATH . "uploads/location_document/" . $photo->uploaded_photo)) {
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

      //  echo json_encode(['status' => 1, 'message' => 'File deleted successfully']);
    }
}//end class User