<?php

use Mpdf\Tag\Em;

defined('BASEPATH') or exit('No direct script access allowed');

class BhoomipoojanAndLokarpan extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }
        isUserLoggedIn();
        $this->load->model('CustomMdl');
    }

    // Add Allotment Form
    public function index()
    {
        $whereCondi = '';
        $userId = $this->session->userdata('cv_user_id');
        $user_agency_Id = $this->session->userdata('cv_agency_id');
        $whereCondi .= ' AND tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1) ';
        $whereCondi .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0";

        $sqlUserProject = "SELECT tbl_project.project_id,tbl_project.project_title FROM tbl_project  WHERE  1  $whereCondi ORDER BY tbl_project.project_title ASC";
        $data['project_data'] = $this->CommonMdl->rawQueryObj($sqlUserProject);


             $whereCondiCount = '';

            //==================Apply Search Filter ==========================
            $whereCondiCount .= ' AND tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1) ';
            $whereCondiCount .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0";


            $whereCondiCount .= " AND tbl_project_bhoomipoojan_records.is_deleted = 0";

            $sqlCounts = "
                SELECT 
                    SUM(CASE WHEN event_type = 1 AND status = 1 THEN 1 ELSE 0 END) AS bhoomi_pending,
                    SUM(CASE WHEN event_type = 1 AND status = 2 THEN 1 ELSE 0 END) AS bhoomi_completed,
                    SUM(CASE WHEN event_type = 2 AND status = 1 THEN 1 ELSE 0 END) AS lokarpan_pending,
                    SUM(CASE WHEN event_type = 2 AND status = 2 THEN 1 ELSE 0 END) AS lokarpan_completed
                FROM tbl_project_bhoomipoojan_records
                JOIN tbl_project ON tbl_project.project_id = tbl_project_bhoomipoojan_records.project_id
                WHERE 1 $whereCondiCount ";

            // Run Query
            $data['eventCounts'] = $this->CommonMdl->SinglerawQueryObj($sqlCounts);

        $data['officers_data'] =  $this->CommonMdl->getResult('tbl_user', 'user_id,user_full_name,agency_id,user_designation', array('tts_role_id' => 2), array('col_name' => 'user_full_name', 'order' => 'asc'));
        $this->load->view('bhoomipoojan-lokarpan/index', $data);
    }


    public function BhoomipoojanAndLokarpanList()
    {
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi = '';
        //==================Apply Search Filter ==========================
        if (!empty($department_id)) {
            $whereCondi .= " AND (tbl_project.project_department_id = $department_id OR tbl_project.executing_agency_id = $department_id)";
        }
       

        $whereCondi .= " AND tbl_project_bhoomipoojan_records.is_deleted = 0";

        $sqlUserProject = "SELECT tbl_project_bhoomipoojan_records.*,tbl_project.project_title
                          FROM tbl_project_bhoomipoojan_records 
                          JOIN tbl_project on tbl_project.project_id = tbl_project_bhoomipoojan_records.project_id
            						  WHERE  1  $whereCondi
						  ORDER BY tbl_project_bhoomipoojan_records.id DESC";
       // echo $sqlUserProject;
        $data['listData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
        //print_data($data);die;
        return  $this->load->view('bhoomipoojan-lokarpan/list-page', $data);
    }


       public function BhoomipoojanAndLokarpanAddEdit($id = null)
        {
            $userId = $this->session->userdata('cv_user_id');
            if ($this->input->post()) {
                // Form submitted - process save
                $post = $this->input->post();
                // Prepare data array for insert/update
                $recordData = [
                    'project_id'  => $post['project_id'],
                    'event_type'  => $post['event_type'],
                    'event_date'  => date('Y-m-d', strtotime($post['event_date'])),
                    'remark'      => $post['remark'],
                    'status'      => !empty($post['status']) ? $post['status'] : 1,
                    'status_date' => !empty($post['status_date']) ? date('Y-m-d', strtotime($post['status_date'])) : null,
                    'updated_on'  => date('Y-m-d H:i:s'),
                    'updated_by'  => $userId,
                ];

                // Handle document upload (if any)

                    if (isset($_FILES['document'])) {
                    $project_document = '';
                        $this->upload->initialize(set_upload_options(PROJECT_DOCUMENT));
                        if ($this->upload->do_upload('document')) {
                            $document = $this->upload->data();
                             $recordData['document'] =  $document['file_name'];
                        }
                    }

                if ($id) {
                    // Update existing record
                    $Rowid = decrypt($id);
                    $this->db->where('id',  $Rowid);
                    $this->db->update('tbl_project_bhoomipoojan_records', $recordData);
                    $this->session->set_flashdata('success', 'Record updated successfully!');
                } else {
                    // New record - set created info
                    $recordData['created_on'] = date('Y-m-d H:i:s');
                    $recordData['created_by'] = $userId;
                    $recordData['is_deleted'] = 0;

                    $this->db->insert('tbl_project_bhoomipoojan_records', $recordData);
                    $id = $this->db->insert_id();
                    $this->session->set_flashdata('success', 'Record added successfully!');
                }
                // Handle photos upload similarly here (insert with $id as bhoomipoojan_id)


               if (isset($_FILES['photos'])) {
                    $photosDataArray = [];
                    $bhoomipoojan_id = $id; // Yeh aapke insert/update ke baad ka record ID hona chahiye

                    $photosCount = count($_FILES['photos']['name']);
                    // Upload config
                    $config['upload_path']   = './uploads/project_document/';
                    $config['allowed_types'] = 'jpg|jpeg|png|gif';
                    $config['max_size']      = 20480; // max 20MB
                    $this->load->library('upload', $config);
                    for ($i = 0; $i < $photosCount; $i++) {
                        if ($_FILES['photos']['name'][$i] != '') {
                            $_FILES['photo_single']['name']     = $_FILES['photos']['name'][$i];
                            $_FILES['photo_single']['type']     = $_FILES['photos']['type'][$i];
                            $_FILES['photo_single']['tmp_name'] = $_FILES['photos']['tmp_name'][$i];
                            $_FILES['photo_single']['error']    = $_FILES['photos']['error'][$i];
                            $_FILES['photo_single']['size']     = $_FILES['photos']['size'][$i];
                            $this->upload->initialize($config);

                            if ($this->upload->do_upload('photo_single')) {
                                $uploadedData = $this->upload->data();

                                $photosDataArray[] = [
                                    'bhoomipoojan_id' => $bhoomipoojan_id,
                                    'photo'           => $uploadedData['file_name'],
                                ];
                            } 
                            // Optional: else handle errors here
                        }
                    }
                    // Batch insert photos
                    if (!empty($photosDataArray)) {
                        $this->db->insert_batch('tbl_project_bhoomipoojan_photos', $photosDataArray);
                    }
                }

                redirect('BhoomipoojanAndLokarpan');
            }

            // If GET request, load form with existing data if $id exists
            // Projects query (same as before)
            $whereCondi = '';
            $whereCondi .= ' AND tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1) ';
            $whereCondi .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0";

            $sqlUserProject = "SELECT tbl_project.project_id,tbl_project.project_title FROM tbl_project  WHERE  1  $whereCondi ORDER BY tbl_project.project_title ASC";
            $data['project_data'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

            // Officers data
            $data['officers_data'] = $this->CommonMdl->getResult('tbl_user', 'user_id,user_full_name,agency_id,user_designation', array('tts_role_id' => 2), array('col_name' => 'user_full_name', 'order' => 'asc'));

            if ($id) {
                // Fetch existing record data for edit form
                 $Rowid = decrypt($id);
                $data['record'] = $this->CommonMdl->getRow('tbl_project_bhoomipoojan_records', '*', ['id' =>  $Rowid]);
                // Optionally fetch photos for this record
                $data['photos'] = $this->CommonMdl->getResult('tbl_project_bhoomipoojan_photos', '*', ['bhoomipoojan_id' =>  $Rowid]);
            }

            $this->load->view('bhoomipoojan-lokarpan/add-edit', $data);
        }



   



    public function BhoomipoojanAndLokarpandelete($id)
    {
        $userId = $this->session->userdata('cv_user_id');
        if ($this->input->is_ajax_request()) {
            $id = (int)$id;
            $data = [
                'is_deleted' => 1,
                'updated_on' => date("Y-m-d H:i:s"),
                'updated_by' => $userId,
            ];
            $this->db->where('id', $id);
            $this->db->update('tbl_project_bhoomipoojan_records', $data);

            echo json_encode(['status' => '1', 'message' => 'Deleted successfully']);
        } else {
            show_404(); // or redirect if needed
        }
    }

    public function getPhotosByRecordId()
        {
            $id = $this->input->post('id');
            if(!$id){
            echo json_encode(['status' => 'error', 'message' => 'Invalid ID']);
            return;
            }

            $this->load->model('CommonMdl'); // Assuming model loaded here
            $photos = $this->CommonMdl->getResult('tbl_project_bhoomipoojan_photos', '*', ['bhoomipoojan_id' => $id]);

            echo json_encode([
            'status' => 'success',
            'photos' => $photos
            ]);
        }
public function GetEventDetails()
{
    $type   = $this->input->post('type');   // bhoomi/lokarpan
    $status = $this->input->post('status'); // pending/completed

    $eventType = ($type == 'bhoomi') ? 1 : 2;
    $statusVal = ($status == 'pending') ? 1 : 2;

    $sql = "SELECT r.*, p.project_title 
            FROM tbl_project_bhoomipoojan_records r
            JOIN tbl_project p ON p.project_id = r.project_id
            WHERE r.is_deleted = 0 
              AND r.event_type = $eventType 
              AND r.status = $statusVal
            ORDER BY r.id DESC";

     $data['records'] = $this->CommonMdl->rawQueryObj($sql);
    $this->load->view('bhoomipoojan-lokarpan/event-details', $data);

}


}
