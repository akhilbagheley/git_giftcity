<?php

use Mpdf\Tag\Em;

defined('BASEPATH') or exit('No direct script access allowed');

class ProjectInspection extends MY_Controller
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
    public function manageAllotment()
    {
        $whereCondi = '';
        $userId = $this->session->userdata('cv_user_id');
        $user_agency_Id = $this->session->userdata('cv_agency_id');
        $whereCondi .= ' AND tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1) ';
        $whereCondi .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0";

        $sqlUserProject = "SELECT tbl_project.project_id,tbl_project.project_title FROM tbl_project  WHERE  1  $whereCondi ORDER BY tbl_project.project_title ASC";
        $data['project_data'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

        //  $data['project_data'] =  $this->CommonMdl->getResult('tbl_project', 'project_id,project_title', array('project_status' =>1,'is_deleted'=>0));
        $data['officers_data'] =  $this->CommonMdl->getResult('tbl_user', 'user_id,user_full_name,agency_id,user_designation', array('tts_role_id' => 2), array('col_name' => 'user_full_name', 'order' => 'asc'));
        $this->load->view('project-inspection/manage_allotment', $data);
    }



    public function addInspectionAllotment()
    {
        $userId = $this->session->userdata('cv_user_id');

        $this->load->library('form_validation');
        $this->form_validation->set_rules('project_id', 'Project', 'trim|required|integer');
        $this->form_validation->set_rules('officer_id', 'Officer', 'trim|required|integer');
        $this->form_validation->set_rules('inspection_frequency', 'Frequency', 'trim|required');
        $this->form_validation->set_rules('start_date', 'Start Date', 'trim|required');
        $this->form_validation->set_rules('end_date', 'End Date', 'trim|required');
        // Add more validation if needed

        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'status' => 'error',
                'message' => validation_errors()
            ]);
            return;
        }

        // Read values
        $project_id = $this->input->post('project_id');
        $officer_id = $this->input->post('officer_id');
        $frequency  = $this->input->post('inspection_frequency');
        $start_date = date('Y-m-d', strtotime($this->input->post('start_date')));
        $end_date   = date('Y-m-d', strtotime($this->input->post('end_date')));

        /* ---------------------------------------------------------
        1️⃣ CHECK SUMMARY TABLE (insert OR update)
        --------------------------------------------------------- */
        $summary = $this->db->select('*')
            ->from('tbl_inspection_summary')
            ->where('project_id', $project_id)
            ->where('start_date', $start_date)
            ->where('end_date', $end_date)
            ->get()
            ->row();

        $summaryData = [
            'project_id' => $project_id,
            'start_date' => $start_date,
            'end_date'   => $end_date,
        ];

        if ($summary) {
            // UPDATE
            $this->db->where('id', $summary->id)->update('tbl_inspection_summary', $summaryData);
            $summary_id = $summary->id;
        } else {
            // INSERT
            $summaryData['created_on'] = date('Y-m-d H:i:s');
            $this->db->insert('tbl_inspection_summary', $summaryData);
            $summary_id = $this->db->insert_id();
        }

        /* ---------------------------------------------------------
        2️⃣ CHECK ALLOTMENT TABLE (insert OR update)
        --------------------------------------------------------- */
        $existingAllot = $this->db->select('*')
            ->from('tbl_project_inspection_allotments')
            ->where('project_id', $project_id)
            ->where('start_date', $start_date)
            ->where('end_date', $end_date)
            ->get()
            ->row();

        $allotData = [
            'project_id' => $project_id,
            'officer_id' => $officer_id,
            'inspection_frequency' => $frequency,
            'start_date' => $start_date,
            'end_date'   => $end_date,
            'updated_on' => date('Y-m-d H:i:s'),
            'updated_by' => $userId,
            'allotment_status' => 1,
            'is_deleted' => 0,
            'inspection_summary_id' => $summary_id  // important!
        ];

        if ($existingAllot) {
            // UPDATE allotment
            $this->db->where('id', $existingAllot->id)->update('tbl_project_inspection_allotments', $allotData);
            $res = true;
        } else {
            // INSERT allotment
            $allotData['created_on'] = date('Y-m-d H:i:s');
            $allotData['created_by'] = $userId;
            $res = $this->db->insert('tbl_project_inspection_allotments', $allotData);
        }

        /* ---------------------------------------------------------
        3️⃣ RESPONSE
        --------------------------------------------------------- */
        if ($res) {
            echo json_encode([
                'status' => '1',
                'message' => 'Inspection allotment saved successfully',
                'summary_id' => $summary_id
            ]);
        } else {
            echo json_encode([
                'status' => '0',
                'message' => 'DB error while saving data'
            ]);
        }
    }

    // public function addInspectionAllotment()
    // {
    //     $userId = $this->session->userdata('cv_user_id');
    //     // Validate inputs server side as well!
    //     $this->load->library('form_validation');
    //     $this->form_validation->set_rules('project_id', 'Project', 'trim|required|integer');
    //     $this->form_validation->set_rules('officer_id', 'Officer', 'trim|required|integer');
    //     $this->form_validation->set_rules('inspection_frequency', 'Frequency', 'trim|required');
    //     $this->form_validation->set_rules('start_date', 'Start Date', 'trim|required');
    //     $this->form_validation->set_rules('end_date', 'End Date', 'trim|required');
    //     // Add more validation if needed

    //     if ($this->form_validation->run() == FALSE) {
    //         echo json_encode([
    //             'status' => 'error',
    //             'message' => validation_errors()
    //         ]);
    //         return;
    //     }

    //     $project_id = $this->input->post('project_id');
    //     $start_date = date('Y-m-d', strtotime($this->input->post('start_date')));
    //     $end_date   = date('Y-m-d', strtotime($this->input->post('end_date')));


    //      $summary_id = $this->db->select('id')
    //     ->from('tbl_inspection_summary')
    //     ->where('project_id', $project_id)
    //     ->where('start_date', $start_date)
    //     ->where('end_date', $end_date)
    //     ->get()
    //     ->row()->id;


    //     // Prepare data to insert
    //     $data = [
    //         'project_id' => $this->input->post('project_id'),
    //         'officer_id' => $this->input->post('officer_id'),
    //         'inspection_frequency' => $this->input->post('inspection_frequency'),
    //         'start_date' => date('Y-m-d', strtotime($this->input->post('start_date'))),
    //         'end_date'   => date('Y-m-d', strtotime($this->input->post('end_date'))),
    //         'created_on' => date('Y-m-d H:i:s'),
    //         'created_by' => $userId,
    //         'updated_on' => date("Y-m-d H:i:s"),
    //         'updated_by' => $userId,
    //         'allotment_status' => '1', // Active by default
    //         'is_deleted' => '0'
    //     ];

    //     $inserted =     $this->CommonMdl->insertRow($data, 'tbl_project_inspection_allotments');
    //     if ($inserted) {
    //         echo json_encode(['status' => '1']);
    //     } else {
    //         echo json_encode(['status' => '0', 'message' => 'Database insert failed.']);
    //     }
    // }


    public function projectAllotmentList()
    {
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi = '';
        //==================Apply Search Filter ==========================
        if (!empty($department_id)) {
            $whereCondi .= " AND (tbl_project.project_department_id = $department_id OR tbl_project.executing_agency_id = $department_id)";
        }
        if ($this->session->userdata('cv_tts_role_id') != 1) {
            //  $whereCondi .= ' AND   tbl_project_inspection_allotments.created_by  = '.$userId;
            $whereCondi .= " AND (tbl_project_inspection_allotments.officer_id = " . $userId . " OR tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = " . $userId . " AND allowed_status = 1))";
        }

        $whereCondi .= " AND tbl_project_inspection_allotments.is_deleted = 0";

        $sqlUserProject = "SELECT tbl_project_inspection_allotments.*,tbl_project.project_title,tbl_user.user_full_name as officer_name,
                            tbl_user.agency_id as officer_agency,tbl_user.user_designation as officer_designation
                          FROM tbl_project_inspection_allotments 
                          JOIN tbl_project on tbl_project.project_id = tbl_project_inspection_allotments.project_id
                          JOIN tbl_user on tbl_user.user_id = tbl_project_inspection_allotments.officer_id
            						  WHERE  1  $whereCondi
						  ORDER BY tbl_project_inspection_allotments.id DESC";
        // echo $sqlUserProject;
        $data['listData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
        //print_data($data);die;
        return  $this->load->view('project-inspection/project_allotment_list', $data);
    }



    public function projectAllotmentdelete($id)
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
            $this->db->update('tbl_project_inspection_allotments', $data);

            echo json_encode(['status' => '1', 'message' => 'Deleted successfully']);
        } else {
            show_404(); // or redirect if needed
        }
    }

    public function myInspectionList()
    {
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi = '';
        //==================Apply Search Filter ==========================           
        $whereCondi .= " AND (tbl_project_inspection_allotments.officer_id = " . $userId . " OR tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = " . $userId . " AND allowed_status = 1))";

        $whereCondi .= " AND tbl_project_inspection_allotments.is_deleted = 0";

        $sqlUserProject = "SELECT tbl_project_inspection_allotments.*,tbl_project.project_title,tbl_user.user_full_name as officer_name,
                                tbl_user.agency_id as officer_agency,tbl_user.user_designation as officer_designation,
                                tbl_project_category.category_name,  tbl_project_category.category_report_format
                              FROM tbl_project_inspection_allotments 
                              JOIN tbl_project on tbl_project.project_id = tbl_project_inspection_allotments.project_id
                              JOIN tbl_project_category on tbl_project.project_category_id = tbl_project_category.project_category_id
                              JOIN tbl_user on tbl_user.user_id = tbl_project_inspection_allotments.officer_id
                              WHERE  1  $whereCondi
                  ORDER BY tbl_project_inspection_allotments.id DESC";
        //echo $sqlUserProject;
        $data['AssignedProjectData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

        $userId = $this->session->userdata('cv_user_id');
        return  $this->load->view('project-inspection/my_inspection_list', $data);
    }


    public function projectAssignedInspection()
    {
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi = '';
        //==================Apply Search Filter ==========================
        // $whereCondi .= " AND tbl_project_inspection_allotments.officer_id = " . $userId;
        $whereCondi .= " AND (tbl_project_inspection_allotments.officer_id = " . $userId . " OR tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = " . $userId . " AND allowed_status = 1))";
        $whereCondi .= " AND tbl_project_inspection_allotments.is_deleted = 0";
        //  $whereCondi .= " AND ( tbl_project_inspection_reports.id IS NULL OR tbl_project_inspection_reports.inspection_status = 0)";
        $sqlUserProject = "SELECT tbl_project_inspection_allotments.*,tbl_project.project_title,tbl_user.user_full_name as officer_name,
                            tbl_user.agency_id as officer_agency,tbl_user.user_designation as officer_designation
                            -- ,tbl_project_inspection_reports.inspection_status 
                          FROM tbl_project_inspection_allotments 
                          JOIN tbl_project on tbl_project.project_id = tbl_project_inspection_allotments.project_id
                          JOIN tbl_user on tbl_user.user_id = tbl_project_inspection_allotments.officer_id
                        --   LEFT JOIN tbl_project_inspection_reports ON tbl_project_inspection_reports.inspection_allotments_id = tbl_project_inspection_allotments.id
            			  WHERE  1  $whereCondi    
                        --   GROUP BY tbl_project_inspection_allotments.project_id, tbl_project_inspection_allotments.start_date,tbl_project_inspection_allotments.end_date 
						  ORDER BY tbl_project_inspection_allotments.id DESC";
        //echo $sqlUserProject;
        $data['AssignedProjectData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
        //echo count($data['AssignedProjectData']);

        $data['category'] =  $this->CommonMdl->getResult('tbl_project_category_report_format', '*', array('category_delete_status' => 'no'), array('col_name' => 'category_name', 'order' => 'asc'));

        return  $this->load->view('project-inspection/project_assigned_inspection', $data);
    }

    public function projectAssignedInspectionList()
    {
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi = '';
        //==================Apply Search Filter ==========================
        $whereCondi .= " AND (tbl_project_inspection_allotments.officer_id = " . $userId . " OR tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = " . $userId . " AND allowed_status = 1))";
        $whereCondi .= " AND tbl_project_inspection_allotments.is_deleted = 0";
        $sqlUserProject = "SELECT tbl_project_inspection_reports.*,tbl_project_inspection_allotments.id as tbl_inspection_allotments_id,
                          tbl_project_inspection_allotments.inspection_frequency,tbl_project.project_id,
                          tbl_project.project_department_id,tbl_project.executing_agency_id,tbl_project.project_title,tbl_user.user_full_name as officer_name,
                            tbl_user.agency_id as officer_agency,tbl_user.user_designation as officer_designation ,
                             tbl_project_inspection_allotments.created_by as assigned_by , 
                              CONCAT(
                                DATE_FORMAT(tbl_project_inspection_allotments.start_date, '%d-%m-%Y'),
                                ' to ',
                                DATE_FORMAT(tbl_project_inspection_allotments.end_date, '%d-%m-%Y')
                            ) AS alloted_date
                          FROM  tbl_project_inspection_allotments
                          JOIN tbl_project_inspection_reports on tbl_project_inspection_allotments.id = tbl_project_inspection_reports.inspection_allotments_id
                          JOIN tbl_project on tbl_project.project_id = tbl_project_inspection_allotments.project_id
                          JOIN tbl_user on tbl_user.user_id = tbl_project_inspection_allotments.officer_id
            			  WHERE  1  $whereCondi
						  ORDER BY tbl_project_inspection_allotments.id DESC";

        $data['listData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
        return  $this->load->view('project-inspection/project_assigned_ispection_list', $data);
    }

    public function loadInspectionForm()
    {

        $userId = $this->session->userdata('cv_user_id');
        $whereCondi = '';
        //==================Apply Search Filter ==========================
        if (!empty($this->input->post('actionType')) && $this->input->post('actionType') == 'add') {
            // $whereCondi .= " AND tbl_project_inspection_allotments.officer_id = " . $userId;
            $whereCondi .= " AND (tbl_project_inspection_allotments.officer_id = " . $userId . " OR tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = " . $userId . " AND allowed_status = 1))";
            $whereCondi .= " AND tbl_project_inspection_allotments.is_deleted = 0";
            $whereCondi .= " AND (tbl_project_inspection_reports.id IS NULL OR tbl_project_inspection_reports.inspection_status = 0)";
            $sqlUserProject = "SELECT tbl_project_inspection_allotments.*,tbl_project.project_title,tbl_user.user_full_name as officer_name,
                            tbl_user.agency_id as officer_agency,tbl_user.user_designation as officer_designation
                             ,tbl_project_inspection_reports.inspection_status 
                          FROM tbl_project_inspection_allotments 
                          JOIN tbl_project on tbl_project.project_id = tbl_project_inspection_allotments.project_id
                          JOIN tbl_user on tbl_user.user_id = tbl_project_inspection_allotments.officer_id
                           LEFT JOIN tbl_project_inspection_reports ON tbl_project_inspection_reports.inspection_allotments_id = tbl_project_inspection_allotments.id
            			  WHERE  1  $whereCondi    
                          GROUP BY tbl_project_inspection_allotments.project_id, tbl_project_inspection_allotments.start_date,tbl_project_inspection_allotments.end_date 
						  ORDER BY tbl_project_inspection_allotments.id DESC";
            //echo $sqlUserProject;
            $data['AssignedProjectData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
            $data['ObservationData'] = [];
        } else {
            $inspection_report_id = $this->input->post('inspection_report_id');
            $whereCondi .= " AND tbl_project_inspection_allotments.is_deleted = 0";
            $whereCondi .= " AND ( tbl_project_inspection_reports.id = $inspection_report_id)";
            $sqlUserProject = "SELECT tbl_project_inspection_allotments.*,tbl_project.project_title,tbl_user.user_full_name as officer_name,
                                tbl_user.agency_id as officer_agency,tbl_user.user_designation as officer_designation,
                                tbl_project_inspection_reports.inspection_status 
                            FROM tbl_project_inspection_allotments 
                            JOIN tbl_project on tbl_project.project_id = tbl_project_inspection_allotments.project_id
                            JOIN tbl_user on tbl_user.user_id = tbl_project_inspection_allotments.officer_id
                            LEFT JOIN tbl_project_inspection_reports ON tbl_project_inspection_reports.inspection_allotments_id = tbl_project_inspection_allotments.id
                            WHERE  1  $whereCondi    
                            ORDER BY tbl_project_inspection_allotments.id DESC";
            //echo $sqlUserProject;
            $data['AssignedProjectData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

            // Load Observations
            $sqlObs = "SELECT * FROM tbl_project_inspection_observations 
                        WHERE inspection_report_id = $inspection_report_id
                        ORDER BY id ASC";

            $data['ObservationData'] = $this->CommonMdl->rawQueryObj($sqlObs);
        }

        return  $this->load->view('project-inspection/inspection_report_add_edit_form', $data);
    }

    public function saveInspectionReportAjax()
    {
        $this->load->library('upload');

        if (!empty($this->input->post('ispection_allocated_id'))) {

            $inspection_summary_id = '';

            $ispection_allocated_id = $this->input->post('ispection_allocated_id');
            $inspection_id = $this->input->post('inspection_id');
            $now = date('Y-m-d H:i:s');
            $user_id = $this->session->userdata('cv_user_id');


            $existingAllot = $this->db->select('*')
                ->from('tbl_project_inspection_allotments')
                ->where('id',  $ispection_allocated_id)
                ->get()
                ->row();

            //print_r( $existingAllot);
            if (isset($existingAllot) && !empty($existingAllot->inspection_summary_id)) {
                $inspection_summary_id = $existingAllot->inspection_summary_id;
            }

            $reportData = [
                'inspection_summary_id' => $inspection_summary_id,
                'inspection_allotments_id' => $this->input->post('ispection_allocated_id'),
                'inspection_date' => $this->input->post('inspection_date'),
                'inspection_remark' => $this->input->post('inspection_remark'),
                'inspection_status' => $this->input->post('inspection_status'),
                'updated_on' => $now,
                'updated_by' => $user_id
            ];

            // === Common Report File Upload ===
            if (!empty($_FILES['report_file']['name'])) {
                $this->upload->initialize(set_upload_options(INSPECTION_DOCUMENT));
                if ($this->upload->do_upload('report_file')) {
                    $uploadData = $this->upload->data();
                    $reportData['report_file'] = $uploadData['file_name'];
                } else {
                    echo json_encode(['status' => 'error', 'message' => $this->upload->display_errors()]);
                    return;
                }
            }

            // === EDIT Mode ===
            if (!empty($inspection_id)) {
                $this->db->where('id', $inspection_id);
                $this->db->update('tbl_project_inspection_reports', $reportData);
                $this->saveInspectionObservations($inspection_id, $inspection_summary_id);  // <<-- ADD THIS
                $this->uploadInspectionPhotos($inspection_id, $user_id, $now);
                echo json_encode(['status' => 'success', 'message' => 'Inspection report updated successfully.']);
                return;
            }

            // === ADD Mode ===
            $reportData['created_on'] = $now;
            $reportData['created_by'] = $user_id;
            $this->db->trans_start();
            $this->db->insert('tbl_project_inspection_reports', $reportData);
            $report_id = $this->db->insert_id();

            $this->saveInspectionObservations($report_id, $inspection_summary_id);  // <<-- ADD THIS
            $this->uploadInspectionPhotos($report_id, $user_id, $now);

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                echo json_encode(['status' => 'error', 'message' => 'Database error occurred.']);
            } else {
                echo json_encode(['status' => 'success', 'message' => 'Inspection report added successfully.']);
            }
            return;
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Something Went Wrong. Please Try Again.']);
        }
    }


    function saveInspectionObservations($report_id, $inspection_summary_id)
    {
        $comments = $this->input->post('comments');
        $obs_ids = $this->input->post('obs_id');
        $critical_obs = $this->input->post('critical_observation'); 
        $now = date('Y-m-d H:i:s');
        $user_id = $this->session->userdata('cv_user_id');

        foreach ($comments as $i => $comment) {

            $comment = trim($comment);
            $obs_id = isset($obs_ids[$i]) ? $obs_ids[$i] : "";


            if ($comment == "") continue;

            // --- SMART CRITICAL VALUE MAPPING ---
            $is_critical = 0; // Default: No
            
            if (!empty($obs_id)) {
                // EDIT MODE: Yahan array index actual database ID hota hai -> critical_observation[105]
                if (isset($critical_obs[$obs_id])) {
                    $is_critical = $critical_obs[$obs_id];
                }
            } else {
                // ADD / DYNAMIC MODE: Yahan array index numerical hota hai -> critical_observation[0]
                if (isset($critical_obs[$i])) {
                    $is_critical = $critical_obs[$i];
                }
            }

            // UPDATE OLD
            if (!empty($obs_id)) {
                $updateData = [
                    'inspection_summary_id' => $inspection_summary_id,
                    'observation_text' => $comment,
                    'critical_observation' => $is_critical,
                    'updated_by' => $user_id,
                    'updated_on' => $now
                ];

                $this->db->where('id', $obs_id);
                $this->db->update('tbl_project_inspection_observations', $updateData);
            } else {

                // INSERT NEW
                $insertData = [
                    'inspection_summary_id' => $inspection_summary_id,
                    'inspection_report_id' => $report_id,
                    'observation_text' => $comment,
                    'critical_observation' => $is_critical,
                    'created_by' => $user_id,
                    'created_on' => $now
                ];

                $this->db->insert('tbl_project_inspection_observations', $insertData);
            }
        }
    }


    public function uploadInspectionPhotos($report_id, $user_id, $now)
    {
        if (!empty($_FILES['photos']['name'][0])) {
            $photo_count = count($_FILES['photos']['name']);
            $configPhoto['upload_path'] = './uploads/inspection_document/';
            $configPhoto['allowed_types'] = 'jpg|jpeg|png|gif';
            $configPhoto['encrypt_name'] = TRUE;

            for ($i = 0; $i < $photo_count; $i++) {
                $_FILES['photo']['name'] = $_FILES['photos']['name'][$i];
                $_FILES['photo']['type'] = $_FILES['photos']['type'][$i];
                $_FILES['photo']['tmp_name'] = $_FILES['photos']['tmp_name'][$i];
                $_FILES['photo']['error'] = $_FILES['photos']['error'][$i];
                $_FILES['photo']['size'] = $_FILES['photos']['size'][$i];

                $this->upload->initialize($configPhoto);
                if ($this->upload->do_upload('photo')) {
                    $photoData = $this->upload->data();
                    $photo_path = $photoData['file_name'];
                    $this->db->insert('tbl_project_inspection_photos', [
                        'inspection_reports_id' => $report_id,
                        'photo_path' => $photo_path,
                        'created_on' => $now,
                        'created_by' => $user_id,
                        'updated_on' => $now,
                        'updated_by' => $user_id
                    ]);
                }
            }
        }
    }


    public function projectInspectionReport()
    {
        $whereCondi = '';
        $userId = $this->session->userdata('cv_user_id');
        $user_agency_Id = $this->session->userdata('cv_agency_id');
        $data['department_agencies'] =  $this->CommonMdl->getResult('tbl_agency', '*', array(), array('col_name' => 'agency_name', 'order' => 'asc'));

        $whereCondi .= ' AND (tp.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND allowed_status = 1) 
        OR tpa.created_by = ' . $userId . ' 
        OR tpa.officer_id = ' . $userId . ')';
        $whereCondi .= " AND tp.project_status = 1 AND tp.is_deleted = 0";

        $sqlUserProject = "SELECT 
            tpa.project_id,
            tp.project_title,
            tp.project_department_id AS department_id,
            tp.executing_agency_id AS agency_id,
            COUNT(CASE WHEN tir.inspection_status = 1 THEN 1 END) AS completed_count,
            MAX(CASE WHEN tir.inspection_status = 1 THEN tir.inspection_date END) AS last_completed_date
        FROM tbl_project_inspection_allotments tpa
        JOIN tbl_project tp ON tp.project_id = tpa.project_id
        LEFT JOIN tbl_project_inspection_reports tir ON tir.inspection_allotments_id = tpa.id
        WHERE tpa.is_deleted = 0 
        AND tpa.allotment_status = 1
        $whereCondi
        GROUP BY tpa.project_id
        ORDER BY tpa.id DESC";
        $data['project_data'] = $this->CommonMdl->rawQueryObj($sqlUserProject);


        $data['officers_data'] =  $this->CommonMdl->getResult('tbl_user', 'user_id,user_full_name,agency_id,user_designation', array('tts_role_id' => 2), array('col_name' => 'user_full_name', 'order' => 'asc'));
        $this->load->view('project-inspection/project_inspection_report', $data);
    }


    public function projectInspectionReportList()
    {
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi = '';

        //==================Apply Search Filter ==========================
        // if ($this->session->userdata('cv_tts_role_id') != 1) {
        //     $whereCondi .= ' AND tpa.created_by = ' . $userId;
        // }

        // You can add more filters here later if needed
        // Example:
        if ($this->input->post('department_id')) {
            $whereCondi .= " AND tp.project_department_id = " . $this->input->post('department_id');
        }
        if ($this->input->post('project_id')) {
            $whereCondi .= " AND tp.project_id = " . $this->input->post('project_id');
        }
        // if($this->input->post('department_id')) {
        //     $whereCondi .= " AND tp.project_department_id = " . $this->input->post('department_id');
        // }

        $whereCondi .= ' AND (tp.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND allowed_status = 1) 
    OR tpa.created_by = ' . $userId . ' 
    OR tpa.officer_id = ' . $userId . ')';
        $whereCondi .= " AND tp.project_status = 1 AND tp.is_deleted = 0";

        $sqlUserProject = "SELECT 
        tpa.project_id,
        tpa.start_date,
        tpa.end_date,
        tp.project_title,
        tp.project_department_id AS department_id,
        tp.executing_agency_id AS agency_id,
        COUNT(DISTINCT tpa.id) AS total_allotted_inspections,  -- Total allotments
        COUNT(CASE WHEN (tir.inspection_status = 1 OR tir.inspection_status = 0) THEN 1 END) AS completed_count,
        (COUNT(tpa.id) - COUNT(tir.id)) AS pending_count,  
        MAX(CASE WHEN (tir.inspection_status = 1 OR tir.inspection_status = 0) THEN tir.inspection_date END) AS last_completed_date,
        COUNT(CASE WHEN (tir.action_taken_status = 1) THEN 1 END) AS action_taken_completed,
        MAX(CASE WHEN (tir.action_taken_status = 1 ) THEN tir.action_taken_date END) AS action_taken_date
    FROM tbl_project_inspection_allotments tpa
    JOIN tbl_project tp ON tp.project_id = tpa.project_id
    LEFT JOIN tbl_project_inspection_reports tir ON tir.inspection_allotments_id = tpa.id
    WHERE tpa.is_deleted = 0   AND tpa.allotment_status = 1 $whereCondi
    GROUP BY tpa.project_id, tpa.start_date,tpa.end_date ORDER BY tpa.id DESC";

        // echo $sqlUserProject;

        $data['listData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

        return $this->load->view('project-inspection/project_inspection_report_list', $data);
    }

    public function userwiseispectionreport()
    {
        $whereCondi = '';
        $userId = $this->session->userdata('cv_user_id');

        $data['department_agencies'] =  $this->CommonMdl->getResult('tbl_agency', '*', array(), array('col_name' => 'agency_name', 'order' => 'asc'));

        $user_agency_Id = $this->session->userdata('cv_agency_id');
        $whereCondi .= ' AND tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1) ';
        $whereCondi .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0";


        $sqlUserProject = "SELECT tbl_project.project_id,tbl_project.project_title FROM tbl_project  WHERE  1  $whereCondi ORDER BY tbl_project.project_title ASC";
        $data['project_data'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

        //  $data['project_data'] =  $this->CommonMdl->getResult('tbl_project', 'project_id,project_title', array('project_status' =>1,'is_deleted'=>0));
        $data['officers_data'] =  $this->CommonMdl->getResult('tbl_user', 'user_id,user_full_name,agency_id,user_designation', array('tts_role_id' => 2), array('col_name' => 'user_full_name', 'order' => 'asc'));
        $this->load->view('project-inspection/user_wise_inspection_report', $data);
    }

    public function userInspectionReportList()
    {
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi = '';



        //==================Apply Search Filter ==========================

        if ($this->input->post('department_id')) {
            $whereCondi .= " AND p.project_department_id = " . $this->input->post('department_id');
        }
        if ($this->input->post('project_id')) {
            $whereCondi .= " AND p.project_id = " . $this->input->post('project_id');
        }
        $whereCondi .= ' AND (p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . (int)$userId . ' AND allowed_status = 1) 
     OR a.created_by = ' . (int)$userId . ' OR a.officer_id = ' . (int)$userId . ')';

        $sqlUserProject = " SELECT a.officer_id,a.project_id,
                u.user_full_name AS officer_name, 
                u.agency_id AS officer_agency,
                u.user_designation AS officer_designation,
                p.project_title,         
                p.project_department_id AS department_id,
                p.executing_agency_id AS agency_id,
                COUNT(DISTINCT r.id) AS total_reports_submitted,
                 COUNT(CASE WHEN (r.action_taken_status = 1) THEN 1 END) AS action_taken_completed
            FROM tbl_project_inspection_allotments a
            JOIN tbl_user u ON u.user_id = a.officer_id
            JOIN tbl_project p ON p.project_id = a.project_id
            LEFT JOIN tbl_project_inspection_reports r ON r.inspection_allotments_id = a.id 
            WHERE 1=1 $whereCondi
            GROUP BY a.officer_id
        ";


        // echo $sqlUserProject;

        $data['listData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

        return $this->load->view('project-inspection/user_wise_inspection_report_list', $data);
    }

    function getInspectionDetails()
    {

        $project_id = $this->input->post('project_id');
        $type = $this->input->post('type');
        $officer = $this->input->post('officer');
        $data['showTable'] = '';
        $whereCondi = '';
        if ($type == 'total') {
            $whereCondi .= " AND (tbl_project_inspection_allotments.project_id = " . $project_id . " ) ";
            $sqlUserProject = "SELECT tbl_project_inspection_allotments.*,tbl_project.project_title,tbl_user.user_full_name as officer_name,
                            tbl_user.agency_id as officer_agency,tbl_user.user_designation as officer_designation
                          FROM tbl_project_inspection_allotments 
                          JOIN tbl_project on tbl_project.project_id = tbl_project_inspection_allotments.project_id
                          JOIN tbl_user on tbl_user.user_id = tbl_project_inspection_allotments.officer_id
            						  WHERE  1  $whereCondi
						  ORDER BY tbl_project_inspection_allotments.id DESC";
            // echo $sqlUserProject;
            $data['records'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
            $data['showTable'] = 'Inspection Data';
        } elseif ($type == 'completed') {

            $whereCondi .= " AND (tpa.project_id = " . $project_id . " ) ";
            if (!empty($officer)) {
                $whereCondi .= " AND (tpa.officer_id = " . $officer . " ) ";
            }
            $sqlUserProject = "SELECT tir.*,tpa.inspection_frequency,tbl_project.project_title,tbl_user.user_full_name as officer_name,
                             tbl_user.agency_id as officer_agency,tbl_user.user_designation as officer_designation
                          FROM tbl_project_inspection_reports tir
                          JOIN tbl_project_inspection_allotments tpa on tir.inspection_allotments_id = tpa.id
                            JOIN tbl_project on tbl_project.project_id = tpa.project_id
                          JOIN tbl_user on tbl_user.user_id = tpa.officer_id
                           WHERE  1  $whereCondi
						  ORDER BY tir.id DESC";
            $data['records'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
            $data['showTable'] = 'Inspection Report Data';
        }

        $this->load->view('project-inspection/inspection_list_details_modal', $data); // Create a separate view

    }

    function addRandomAllotment()
    {

        // $sqlDistrict = "SELECT * FROM tbl_districts ORDER BY tbl_districts.district_name ASC";
        $data['district_data'] = $this->CommonMdl->getProjectDistrictList();
        $this->load->view('project-inspection/add-random-allotment', $data); // Create a separate view

    }

    function get_users_by_district()
    {
        $district_id = $this->input->post('district_id');
        $sqlGetUsers = "SELECT u.user_id, u.user_full_name, u.user_designation ,    a.agency_name
                FROM tbl_user_district_mapping udm
                JOIN tbl_user u ON udm.user_id = u.user_id
                LEFT JOIN tbl_agency a ON u.agency_id = a.agency_id
                WHERE udm.district_id =  $district_id AND udm.status = 1 AND udm.is_deleted = 0 AND u.user_status = 1 AND u.user_delete_status = 'no'";

        $district_user_data = $this->CommonMdl->rawQueryObj($sqlGetUsers);
        echo json_encode($district_user_data);
    }


    public function get_projects_by_district()
    {
        $district_id = $this->input->post('district_id');
        $physical_progress_start = $this->input->post('physical_progress_start');
        $physical_progress_end = $this->input->post('physical_progress_end');

        $sqlProject = "SELECT 
                                tbl_project.project_id, 
                                tbl_project.project_department_id, 
                                tbl_project.project_title,
                                a.agency_name
                            FROM tbl_project
                            LEFT JOIN tbl_agency a ON tbl_project.executing_agency_id = a.agency_id
                            WHERE tbl_project.project_status = 1 
                            AND FIND_IN_SET($district_id, tbl_project.project_districts_id) != 0";
        $projects = $this->CommonMdl->rawQueryObj($sqlProject);

        $projectData = array();

        foreach ($projects as $key => $proVal) {
            $physicalProgressArr = projectPhysicalProgressNew(
                $proVal->project_id,
                array('department_id' => array($proVal->project_department_id))
            );

            $actualProgress = 0.0;
            if (!empty($physicalProgressArr)) {
                $actualProgress = floatval($physicalProgressArr[0]['actualProgress']);
            }

            if ($actualProgress >= floatval($physical_progress_start) && $actualProgress <= floatval($physical_progress_end)) {
                $projectData[$key] = (array) $proVal;

                $projectData[$key]['physical_progress'] = number_format($actualProgress, 2) . '%';
                $projectData[$key]['financial_progress'] = !empty($physicalProgressArr)
                    ? number_format($physicalProgressArr[0]['requiredPercentage'], 2) . '%'
                    : '0.00%';
            }
        }

        // Sort by physical_progress descending
        usort($projectData, function ($a, $b) {
            return floatval(str_replace('%', '', $b['physical_progress'])) <=> floatval(str_replace('%', '', $a['physical_progress']));
        });

        echo json_encode($projectData);
    }

    function saveRandomAllotment()
    {
        $district_id = $this->input->post('district_id');
        $user_ids = $this->input->post('user_id'); // array of user ids
        $project_ids = $this->input->post('project_id'); // array of project ids
        $no_of_project_assign = intval($this->input->post('no_of_project_assign'));
        $inspection_frequency = $this->input->post('inspection_frequency');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $created_by = $this->session->userdata('cv_user_id'); // logged in user

        $delete = $this->CommonMdl->deleteRecord('tbl_temp_project_allotments', array('created_by' => $created_by));
        // 1. Get agencies of users
        // SELECT user_id, agency_id FROM tbl_user WHERE user_id IN (...)
        $users = $this->CommonMdl->rawQuery("SELECT user_id, agency_id FROM tbl_user WHERE user_id IN (" . implode(',', $user_ids) . ")");

        // 2. Get agencies of projects
        // SELECT project_id, executing_agency_id FROM tbl_project WHERE project_id IN (...)
        $projects = $this->CommonMdl->rawQuery("SELECT project_id, executing_agency_id FROM tbl_project WHERE project_id IN (" . implode(',', $project_ids) . ")");


        // 3. Prepare array maps for easy lookup
        $user_agency_map = [];
        foreach ($users as $user) {
            $user_agency_map[$user['user_id']] = $user['agency_id'];
        }

        $project_agency_map = [];
        foreach ($projects as $project) {
            $project_agency_map[$project['project_id']] = $project['executing_agency_id'];
        }

        // 4. Filter projects for each user where user_agency != project_agency (for random allotment)
        $assignments = []; // to hold assignments: [user_id => [project_id, project_id, ...]]

        foreach ($user_ids as $user_id) {
            $allowed_projects = [];
            foreach ($project_ids as $pid) {
                if ($user_agency_map[$user_id] != $project_agency_map[$pid]) {
                    $allowed_projects[] = $pid;
                }
            }

            // 5. Assign up to no_of_project_assign from allowed_projects
            // You can shuffle to randomize
            shuffle($allowed_projects);
            $assigned_projects = array_slice($allowed_projects, 0, $no_of_project_assign);

            $assignments[$user_id] = $assigned_projects;
        }

        // 6. Save assignments to temp table
        $now = date('Y-m-d H:i:s');
        foreach ($assignments as $user_id => $projects) {
            foreach ($projects as $pid) {
                $data = [
                    'project_id' => $pid,
                    'officer_id' => $user_id,
                    'inspection_frequency' => $inspection_frequency,
                    'start_date' => $start_date,
                    'end_date' => $end_date,
                    'inspection_type' => 2, // Random
                    'created_on' => $now,
                    'created_by' => $created_by,
                    'status' => 0
                ];
                $this->db->insert('tbl_temp_project_allotments', $data);
            }
        }

        // 7. Return temp allotments data to frontend to show in popup
        $temp_allotments = $this->CommonMdl->rawQuery("SELECT t.*, p.project_title, u.user_full_name 
                            FROM tbl_temp_project_allotments t 
                            JOIN tbl_project p ON t.project_id = p.project_id 
                            JOIN tbl_user u ON t.officer_id = u.user_id 
                            WHERE t.created_by = $created_by");

        echo json_encode(['status' => 'success', 'data' => $temp_allotments]);
    }

    function confirmAllotments()
    {
        $created_by = $this->session->userdata('cv_user_id');
        $temp_allotments = $this->CommonMdl->rawQuery("SELECT * FROM tbl_temp_project_allotments WHERE created_by = $created_by AND status = 0");

        if (empty($temp_allotments)) {
            echo json_encode(['status' => 'error', 'message' => 'No allotments to confirm.']);
            return;
        }

        $now = date('Y-m-d H:i:s');

        foreach ($temp_allotments as $temp) {

            $summary = $this->db->select('*')
                ->from('tbl_inspection_summary')
                ->where('project_id', $temp['project_id'])
                ->where('start_date',  $temp['start_date'])
                ->where('end_date',  $temp['end_date'])
                ->get()
                ->row();

            $summaryData = [
                'project_id' => $temp['project_id'],
                'start_date' => $temp['start_date'],
                'end_date'   => $temp['end_date'],
            ];

            if ($summary) {
                // UPDATE
                $this->db->where('id', $summary->id)->update('tbl_inspection_summary', $summaryData);
                $summary_id = $summary->id;
            } else {
                // INSERT
                $summaryData['created_on'] = date('Y-m-d H:i:s');
                $summaryData['created_by '] = $created_by;
                $this->db->insert('tbl_inspection_summary', $summaryData);
                $summary_id = $this->db->insert_id();
            }


            $data = [
                'inspection_summary_id' => $summary_id, // important!
                'project_id' => $temp['project_id'],
                'officer_id' => $temp['officer_id'],
                'inspection_frequency' => $temp['inspection_frequency'],
                'start_date' => $temp['start_date'],
                'end_date' => $temp['end_date'],
                'inspection_type' => $temp['inspection_type'],
                'allotment_status' => 1,
                'is_deleted' => 0,
                'created_on' => $now,
                'created_by' => $created_by
            ];
            $this->db->insert('tbl_project_inspection_allotments', $data);
        }

        // delete temp rows status
        $delete = $this->CommonMdl->deleteRecord('tbl_temp_project_allotments', array('created_by' => $created_by));
        echo json_encode(['status' => 'success', 'message' => 'Allotments confirmed successfully.']);
    }




    public function deleteInspectionReport()
    {
        if ($this->input->is_ajax_request()) {
            $id = $this->input->post('id', true);
            // Optional: Sanitize and validate $id
            if (!empty($id)) {
                $sql = "DELETE FROM tbl_project_inspection_reports WHERE id = ?";
                $deleted =  $this->db->query($sql, array($id));
                if ($deleted) {
                    echo json_encode(['status' => 'success']);
                } else {
                    echo json_encode(['status' => 'error']);
                }
            } else {
                echo json_encode(['status' => 'invalid']);
            }
        } else {
            show_error('No direct script access allowed');
        }
    }

    function ordergenration()
    {

        $whereCondi = '';
        $userId = $this->session->userdata('cv_user_id');
        $user_agency_Id = $this->session->userdata('cv_agency_id');
        $whereCondi .= ' AND tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1) ';
        $whereCondi .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0";

        $sqlUserProject = "SELECT tbl_project.project_id,tbl_project.project_title FROM tbl_project  WHERE  1  $whereCondi ORDER BY tbl_project.project_title ASC";
        $data['project_data'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

        //  $data['project_data'] =  $this->CommonMdl->getResult('tbl_project', 'project_id,project_title', array('project_status' =>1,'is_deleted'=>0));
        $data['officers_data'] =  $this->CommonMdl->getResult('tbl_user', 'user_id,user_full_name,agency_id,user_designation', array('tts_role_id' => 2), array('col_name' => 'user_full_name', 'order' => 'asc'));

        $this->load->view('project-inspection/order-genration', $data); // Create a separate view

    }

    public function ordergenrationList()
    {
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi = '';
        //==================Apply Search Filter ==========================
        if (!empty($department_id)) {
            $whereCondi .= " AND (tbl_project.project_department_id = $department_id OR tbl_project.executing_agency_id = $department_id)";
        }
        if ($this->session->userdata('cv_tts_role_id') != 1) {
            //  $whereCondi .= ' AND   tbl_project_inspection_allotments.created_by  = '.$userId;
            $whereCondi .= " AND (tbl_project_inspection_allotments.officer_id = " . $userId . " OR tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = " . $userId . " AND allowed_status = 1))";
        }

        $whereCondi .= " AND tbl_project_inspection_allotments.is_deleted = 0";

        $sqlUserProject = "SELECT tbl_project_inspection_allotments.*,tbl_project.project_title,tbl_user.user_full_name as officer_name,
                            tbl_user.agency_id as officer_agency,tbl_user.user_designation as officer_designation
                          FROM tbl_project_inspection_allotments 
                          JOIN tbl_project on tbl_project.project_id = tbl_project_inspection_allotments.project_id
                          JOIN tbl_user on tbl_user.user_id = tbl_project_inspection_allotments.officer_id
            						  WHERE  1  $whereCondi
						  ORDER BY tbl_project_inspection_allotments.id DESC";
        // echo $sqlUserProject;
        $data['listData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
        //print_data($data);die;
        return  $this->load->view('project-inspection/order-genration-list', $data);
    }


    public function saveReleasedOrders()
    {
        if ($this->input->is_ajax_request()) {
            $ids = $this->input->post('ids');
            $transaction_id = uniqid('txn_');

            if (!empty($ids) && is_array($ids)) {
                // Generate PDF and save to folder

                $saveData = [
                    'inspection_ids'    => json_encode($ids),
                    'transaction_id'    => $transaction_id,
                    'pdf_file_path'     => '', // ✅ Save PDF path
                    'created_on'        => date('Y-m-d H:i:s'),
                    'created_by'        => $this->session->userdata('cv_user_id'),
                    'status'            => 0 // 0 = pending, 1 = released
                ];

                $saved = $this->db->insert('tbl_released_inspections', $saveData);

                if ($saved) {
                    $pdfPath = $this->generateInspectionPDF($transaction_id);
                    echo json_encode(['status' => 'success', 'pdf_url' => base_url($pdfPath), 'transaction_id' => $transaction_id]);
                } else {
                    echo json_encode(['status' => 'error']);
                }
            } else {
                echo json_encode(['status' => 'no_ids']);
            }
        } else {
            show_error('No direct script access allowed');
        }
    }


    function generateInspectionPDF($transaction_id)
    {
        // Step 1: Get inspection_ids from the database based on transaction_id
        $this->db->select('inspection_ids');
        $this->db->where('transaction_id', $transaction_id);
        $row = $this->db->get('tbl_released_inspections')->row();

        if (!$row) {
            log_message('error', 'Transaction ID not found: ' . $transaction_id);
            return false; // Transaction not found
        }

        $inspectionIds = json_decode($row->inspection_ids, true);
        if (empty($inspectionIds)) {
            log_message('error', 'No inspection IDs found for transaction: ' . $transaction_id);
            return false; // No inspection IDs found
        }

        // Step 2: Build WHERE condition
        $whereCondi = '';
        $userId = $this->session->userdata('user_id');
        if ($this->session->userdata('cv_tts_role_id') != 1) {
            $whereCondi .= " AND (tbl_project_inspection_allotments.officer_id = " . intval($userId) . " OR tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = " . intval($userId) . " AND allowed_status = 1))";
        }

        $whereCondi .= " AND tbl_project_inspection_allotments.is_deleted = 0";

        $idsString = implode(',', array_map('intval', $inspectionIds));
        $whereCondi .= " AND tbl_project_inspection_allotments.id IN ($idsString)";

        // Step 3: Get data for PDF
        $sqlUserProject = "SELECT tbl_project_inspection_allotments.*,
                                        tbl_project.project_title,
                                        tbl_project.executing_agency_id,
                                        tbl_project_category.category_name as project_categoryName,
                                        tbl_user.user_full_name as officer_name,
                                        tbl_user.agency_id as officer_agency,
                                        tbl_user.user_designation as officer_designation,
                                        (
                                            SELECT GROUP_CONCAT(d.district_name SEPARATOR ', ')
                                            FROM tbl_districts d
                                            WHERE FIND_IN_SET(d.id, tbl_project.project_districts_id)
                                        ) AS district_names
                                    FROM tbl_project_inspection_allotments
                                    JOIN tbl_project ON tbl_project.project_id = tbl_project_inspection_allotments.project_id
                                    JOIN tbl_project_category ON tbl_project_category.project_category_id = tbl_project.project_category_id
                                    JOIN tbl_user ON tbl_user.user_id = tbl_project_inspection_allotments.officer_id
                                    WHERE 1 $whereCondi
                                    ORDER BY tbl_project_inspection_allotments.id DESC";

        $data['listData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

        include_once(FCPATH . 'vendor/mpdfv2/lib/autoload.php');
        try {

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
                'autoLangToFont' => true
            ]);




            // Footer (Hindi message + page number)
            $mpdf->SetHTMLFooter('<table width="100%" style="font-size: 10px;">
                        <tr>
                            <td><strong>नोट:</strong> उक्त कार्यों का रैण्डमाईज़ेशन PMIS सॉफ्टवेयर के माध्यम से मंत्री परिषद् समिति, मुख्य सचिव समिति एवं सिंहस्थ कार्यों में शामिल सभी विभागों के समक्ष किया गया है।</td>
                            <td align="right">Page {PAGENO} of {nbpg}</td>
                        </tr>
                    </table>');

            // Load your HTML view as string
            $html = $this->load->view('project-inspection/order-genration-pdf', $data, true);

            // Write HTML content to PDF
            $mpdf->WriteHTML($html);
            // Save PDF file to server
            $folderPath = 'uploads/release_order/';
            if (!is_dir(FCPATH . $folderPath)) {
                mkdir(FCPATH . $folderPath, 0777, true);
            }

            $pdfFileName = $transaction_id . '.pdf';
            $pdfFullPath = $folderPath . $pdfFileName;

            $mpdf->Output(FCPATH . $pdfFullPath, 'F'); // Save file

            $this->db->where('transaction_id', $transaction_id);
            $updateData = [
                'pdf_file_path' => $pdfFullPath
            ];
            $updated = $this->db->update('tbl_released_inspections', $updateData);
            return $pdfFullPath; // Return relative path on success

        } catch (\Mpdf\MpdfException $e) {
            log_message('error', 'PDF Generation Exception: ' . $e->getMessage());
            return false;
        }
    }

    public function previewReleasePDF()
    {
        $transaction_id = $this->input->post('transaction_id');
        if (empty($transaction_id)) {
            echo json_encode(['status' => 'error', 'message' => 'Missing transaction ID']);
            return;
        }

        // Generate or fetch PDF file
        $pdfPath = $this->generateInspectionPDF($transaction_id);
        if ($pdfPath) {
            echo json_encode([
                'status' => 'success',
                'pdf_url' => base_url($pdfPath)
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to generate PDF']);
        }
    }
    public function confirmRelease()
    {
        if ($this->input->is_ajax_request()) {
            $transaction_id = $this->input->post('transaction_id', true);

            if (!empty($transaction_id)) {
                $this->db->where('transaction_id', $transaction_id);
                $updateData = [
                    'status' => 1, // Mark as released
                    'released_on' => date('Y-m-d H:i:s')
                ];
                $updated = $this->db->update('tbl_released_inspections', $updateData);

                if ($updated) {
                    // Get PDF URL from DB to send back for download
                    $this->db->select('pdf_file_path');
                    $this->db->where('transaction_id', $transaction_id);
                    $row = $this->db->get('tbl_released_inspections')->row();

                    if ($row) {
                        $pdf_url = base_url($row->pdf_file_path);
                        echo json_encode(['status' => 'success', 'pdf_url' => $pdf_url]);
                        return;
                    }
                }
                echo json_encode(['status' => 'error']);
            } else {
                echo json_encode(['status' => 'invalid']);
            }
        } else {
            show_error('No direct script access allowed');
        }
    }



    function orderRelase()
    {

        $whereCondi = '';
        $userId = $this->session->userdata('cv_user_id');
        $user_agency_Id = $this->session->userdata('cv_agency_id');
        $whereCondi .= ' AND tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1) ';
        $whereCondi .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0";

        $sqlUserProject = "SELECT tbl_project.project_id,tbl_project.project_title FROM tbl_project  WHERE  1  $whereCondi ORDER BY tbl_project.project_title ASC";
        $data['project_data'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

        //  $data['project_data'] =  $this->CommonMdl->getResult('tbl_project', 'project_id,project_title', array('project_status' =>1,'is_deleted'=>0));
        $data['officers_data'] =  $this->CommonMdl->getResult('tbl_user', 'user_id,user_full_name,agency_id,user_designation', array('tts_role_id' => 2), array('col_name' => 'user_full_name', 'order' => 'asc'));

        $this->load->view('project-inspection/order-relase', $data); // Create a separate view

    }

    public function orderRelaseList()
    {
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi = '';

        $sqlUserProject = "SELECT * FROM tbl_released_inspections	  WHERE  1  $whereCondi
						  ORDER BY tbl_released_inspections.id DESC";
        // echo $sqlUserProject;
        $data['listData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
        //print_data($data);die;
        return  $this->load->view('project-inspection/order-relase-list', $data);
    }



    function reportFormatReport($ispectionId)
    {
        include_once(FCPATH . 'vendor/mpdfv2/lib/autoload.php');
        // $mpdf = new \Mpdf\Mpdf();
        // $data['title'] = 'ROD';
        // $mpdf = new \Mpdf\Mpdf(['default_font' => 'noto']);
        // $mpdf->SetFont('noto');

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
            'autoLangToFont' => true
        ]);


        $data = [];
        $whereCondi = '';
        $whereCondi .=  " AND tbl_project_inspection_allotments.id = $ispectionId";

        $sqlUserProject = "SELECT tbl_project_inspection_allotments.*,tbl_project.project_title,tbl_user.user_full_name as officer_name,tbl_user.user_mobile as officer_contact,
                                tbl_user.agency_id as officer_agency,tbl_user.user_designation as officer_designation,
                                tbl_project_category.category_name,  tbl_project_category.category_report_format,tbl_project.project_category_id,tbl_project.project_department_id,tbl_project.executing_agency_id,
                               tbl_project.agreement_date,tbl_project.agreement_amount,tbl_project.project_completion_date,
                               tbl_project.expected_completion_date,tbl_project.administrative_sanction_date,tbl_project.administrative_sanction_amount,tbl_project.technical_sanction_date,tbl_project.technical_sanction_amount,
                                  (
                                            SELECT GROUP_CONCAT(d.district_name SEPARATOR ', ')
                                            FROM tbl_districts d
                                            WHERE FIND_IN_SET(d.id, tbl_project.project_districts_id)
                                        ) AS district_names
                              FROM tbl_project_inspection_allotments 
                              JOIN tbl_project on tbl_project.project_id = tbl_project_inspection_allotments.project_id
                              JOIN tbl_project_category on tbl_project.project_category_id = tbl_project_category.project_category_id
                              JOIN tbl_user on tbl_user.user_id = tbl_project_inspection_allotments.officer_id
                              WHERE  1  $whereCondi
                             ORDER BY tbl_project_inspection_allotments.id DESC";
        //echo $sqlUserProject;
        $inspectionData = $this->CommonMdl->SinglerawQueryObj($sqlUserProject);
        $projectData = projectSnapshot($inspectionData);


        $minStart = null;
        $maxEnd   = null;

        if (!empty($projectData[0]['timelines'])) {
            foreach ($projectData[0]['timelines'] as $timeline) {
                $start = strtotime($timeline['task_start_date']);
                $end   = strtotime($timeline['task_end_date']);

                if ($minStart === null || $start < $minStart) {
                    $minStart = $start;
                }
                if ($maxEnd === null || $end > $maxEnd) {
                    $maxEnd = $end;
                }
            }
        }

        $data['minStartDate'] = $minStart ? date('d-m-Y', $minStart) : null;
        $data['maxEndDate']  = $maxEnd ? date('d-m-Y', $maxEnd) : null;

        $conArray = array('department_id' => array($inspectionData->project_department_id));
        $data['getProgressDetails'] = projectPhysicalProgressNew($inspectionData->project_id, $conArray, 1);


        $data['inspectionData'] = $inspectionData;

        // $this->load->view('downloadPIPpdf', $data);

        // Set footer (date & time on left, page number on right)
        $date = date('d-m-Y h:i A'); // e.g., 16-07-2025 03:45 PM
        $mpdf->SetHTMLFooter('  <table width="100%" style="font-size: 10px; border: none; border-collapse: collapse;">
                        <tr>
                        <td align="left" style="border: none; padding: 0;">System Generated Report ' . $date . '</td>
                        <td align="right" style="border: none; padding: 0;">Page {PAGENO} of {nbpg}</td>
                        </tr>
                        </table>');

         $inspectionData->project_category_id = (int)$inspectionData->project_category_id;

        //========================Road Template=============================
        if ($inspectionData->project_category_id == 2 || $inspectionData->project_category_id == 57) {
            $html = $this->load->view('project-inspection/report-format/road-report-formate-pdf', $data, true);
        }

        //========================Building Template=============================

        $categoryIds = [20, 30, 52, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33];
        if (in_array($inspectionData->project_category_id, $categoryIds, true)) {
            $html = $this->load->view('project-inspection/report-format/buildings-report-formate-pdf', $data, true);
        }


        //========================Bridge Template=============================
        if ($inspectionData->project_category_id == 3) {
            $html = $this->load->view('project-inspection/report-format/bridge-report-formate-pdf', $data, true);
        }

        //========================Museum Template=============================
        if ($inspectionData->project_category_id == 36) {
            $html = $this->load->view('project-inspection/report-format/museum-report-formate-pdf', $data, true);
        }

        //========================Ghat Template=============================
        if ($inspectionData->project_category_id == 15) {
            $html = $this->load->view('project-inspection/report-format/ghat-report-formate-pdf', $data, true);
        }

        //========================Electric Infrastructure Template=============================
        if ($inspectionData->project_category_id == 21) {
            $html = $this->load->view('project-inspection/report-format/electric-report-formate-pdf', $data, true);
        }

        //========================Electric Infrastructure Template=============================
        if ($inspectionData->project_category_id == 54 || $inspectionData->project_category_id == 55) {
            $html = $this->load->view('project-inspection/report-format/dam-report-formate-pdf', $data, true);
        }

        $mpdf->WriteHTML($html);
        $filename = 'report_format';
        ob_end_clean();
        $mpdf->Output($filename . '.pdf', 'D');
    }

    public function actionTacking()
    {
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi = '';

        $data['department_agencies'] =  $this->CommonMdl->getResult('tbl_agency', '*', array(), array('col_name' => 'agency_name', 'order' => 'asc'));

        $whereCondi .= ' AND (tp.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND allowed_status = 1) 
        OR tpa.created_by = ' . $userId . ' 
        OR tpa.officer_id = ' . $userId . ')';
        $whereCondi .= " AND tp.project_status = 1 AND tp.is_deleted = 0";


        $sqlUserProject = "SELECT tpa.project_id, tp.project_title,  tp.project_department_id AS department_id, tp.executing_agency_id AS agency_id,
            COUNT(CASE WHEN tir.inspection_status = 1 THEN 1 END) AS completed_count,
            MAX(CASE WHEN tir.inspection_status = 1 THEN tir.inspection_date END) AS last_completed_date
        FROM tbl_project_inspection_allotments tpa
        JOIN tbl_project tp ON tp.project_id = tpa.project_id
        LEFT JOIN tbl_project_inspection_reports tir ON tir.inspection_allotments_id = tpa.id
        WHERE tpa.is_deleted = 0  AND tpa.allotment_status = 1  $whereCondi
        GROUP BY tpa.project_id
        ORDER BY tpa.id DESC";
        $data['project_data'] = $this->CommonMdl->rawQueryObj($sqlUserProject);


        $whereCondi = '';

        //==================Apply Search Filter ==========================
        $whereCondi .= " AND tbl_project_inspection_allotments.officer_id = " . $userId;
        $whereCondi .= " AND tbl_project_inspection_allotments.is_deleted = 0";
        $sqlUserProject = "SELECT tbl_project_inspection_allotments.*,tbl_project.project_title,tbl_user.user_full_name as officer_name,
                            tbl_user.agency_id as officer_agency,tbl_user.user_designation as officer_designation
                          FROM tbl_project_inspection_allotments 
                          JOIN tbl_project on tbl_project.project_id = tbl_project_inspection_allotments.project_id
                          JOIN tbl_user on tbl_user.user_id = tbl_project_inspection_allotments.officer_id
            						  WHERE  1  $whereCondi
						  ORDER BY tbl_project_inspection_allotments.id DESC";
        //echo $sqlUserProject;
        $data['AssignedProjectData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

        $data['category'] =  $this->CommonMdl->getResult('tbl_project_category_report_format', '*', array('category_delete_status' => 'no'), array('col_name' => 'category_name', 'order' => 'asc'));

        $whereCount = " AND p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = " . $userId . " AND allowed_status = 1)";
        $sqlCount = " SELECT 
                SUM(CASE WHEN pir.action_taken_status = 0 THEN 1 ELSE 0 END) AS pending_action_taken,
                SUM(CASE WHEN pir.action_taken_status = 1 AND pir.action_taken_approved_status = 0 THEN 1 ELSE 0 END) AS pending_approval,
                SUM(CASE WHEN pir.action_taken_approved_status = 1 THEN 1 ELSE 0 END) AS approved
            FROM tbl_project_inspection_reports pir 
            JOIN tbl_project_inspection_allotments pa
                ON pir.inspection_allotments_id = pa.id
            JOIN tbl_project p 
                ON p.project_id = pa.project_id
            WHERE pa.is_deleted = 0 $whereCount";
        $data['actionTakenCount'] = $this->CommonMdl->SinglerawQueryObj($sqlCount);

        $sqlForInspectionDate = " SELECT pia.start_date FROM tbl_project_inspection_allotments pia where pia.start_date !='0000-00-00' GROUP BY pia.start_date";
        $data['InspectionDateData'] = $this->CommonMdl->rawQueryObj($sqlForInspectionDate);

        return  $this->load->view('project-inspection/action-tacking', $data);
    }

    public function actionTackingList()
    {
        $userId = $this->session->userdata('cv_user_id');
        $status = $this->input->post('status');
        $department_id = $this->input->post('department_id');
        $project_id = $this->input->post('project_id');
        $inspection_date = $this->input->post('inspection_date');
        $whereCondi = '';
        //==================Apply Search Filter ==========================

        $whereCount = '';
        $whereCount = " AND p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = " . $userId . " AND allowed_status = 1)";
        if (!empty($department_id)) {
            $whereCount .= " AND (p.project_department_id = $department_id OR p.executing_agency_id  = $department_id)";
        }
        if (!empty($project_id)) {
            $whereCount .= " AND (p.project_id = $project_id )";
        }
        if (!empty($inspection_date)) {
            $whereCount .= " AND (pa.start_date = '$inspection_date')";
        }
        $sqlCount = "SELECT 
                                SUM(CASE 
                                        WHEN t.action_taken_status = 0 
                                        AND t.action_taken_approved_status = 0
                                    THEN 1 ELSE 0 END
                                ) AS pendingForActionTaken,

                                SUM(CASE 
                                        WHEN t.action_taken_status = 1 
                                        AND t.action_taken_approved_status = 0
                                    THEN 1 ELSE 0 END
                                ) AS ActionPendingforApproval,

                                SUM(CASE 
                                        WHEN t.action_taken_approved_status = 1
                                    THEN 1 ELSE 0 END
                                ) AS ActionTakenApproved
                            FROM (
                                    SELECT 
                                        pa.project_id,
                                        pa.start_date,
                                        pa.end_date,
                                        pa.inspection_summary_id,
                                        pir.action_taken_status,
                                        pir.action_taken_approved_status
                                    FROM tbl_project_inspection_allotments pa
                                    JOIN tbl_project p ON p.project_id = pa.project_id
                                    LEFT JOIN tbl_inspection_action_taken_summery ias ON ias.project_id = pa.project_id
                                    LEFT JOIN tbl_project_inspection_reports pir ON pir.inspection_allotments_id = pa.id
                                    WHERE pa.is_deleted = 0 
                                    $whereCount
                                    GROUP BY pa.project_id, pa.start_date, pa.end_date
                                ) AS t";
        $data['actionTakenCount'] = $this->CommonMdl->SinglerawQueryObj($sqlCount);


        $whereCondi .= " AND (pa.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = " . $userId . " AND allowed_status = 1))";

        if ($status == 'pending') {
            $whereCondi .= " AND  pir.action_taken_status = 0 ";
        } elseif ($status == 'approval') {
            $whereCondi .= " AND  pir.action_taken_status = 1 AND   pir.action_taken_approved_status = 0";
        } elseif ($status == 'approved') {
            $whereCondi .= " AND  pir.action_taken_approved_status = 1 ";
        }

        if (!empty($department_id)) {
            $whereCondi .= " AND (p.project_department_id = $department_id OR p.executing_agency_id  = $department_id)";
        }
        if (!empty($project_id)) {
            $whereCondi .= " AND (p.project_id = $project_id )";
        }

        if (!empty($inspection_date)) {
            $whereCondi .= " AND (pa.start_date = '$inspection_date' )";
        }



        $sql = "SELECT pa.project_id,pa.start_date,pa.end_date,pa.inspection_summary_id,p.project_title,  
                    p.project_department_id,
                    p.executing_agency_id,
                    pir.id as inspection_report_id,
                    ias.created_by as action_taken_user_id,
                    ias.signed_document_atr as signed_document_atr,
                    ias.signed_atr_approval_document as signed_atr_approval_document,
                    MAX(pir.action_taken_summary_id) as action_taken_summary_id,
                    pir.inspection_date,
                    pir.report_file,
                    pir.inspection_remark,
                    pir.inspection_status,
                    pir.action_taken_status,
                    pir.action_taken_date,
                    pir.action_taken_approved_remark,
                    pir.action_taken_approved_date,
                    pir.action_taken_approved_status,
                    pir.action_taken_approved_user_id,
                    ias.inspection_review_remark,
                    ias.atr_observation_status,
                    ias.signed_document_atr_date,
                    ias.atr_summery_closer_status,
                    ias.atr_summery_closer_by,
                    ias.atr_summery_closer_date,
                    tis.id as mainATRSummaryId,

                  
                    au.user_full_name AS action_taken_officer_name,
                    au.agency_id AS action_taken_officer_agency,
                    au.user_designation AS action_taken_officer_designation,

                    aua.user_full_name AS action_taken_approved_officer_name,
                    aua.agency_id AS action_taken_approved_officer_agency,
                    aua.user_designation AS action_taken_approved_officer_designation,
                     CONCAT(
                                DATE_FORMAT(pa.start_date, '%d-%m-%Y'),
                                ' to ',
                                DATE_FORMAT(pa.end_date, '%d-%m-%Y')
                            ) AS alloted_date,

                        GROUP_CONCAT(
                            DISTINCT CONCAT(
                                tbl_user.user_full_name, ' (',
                                IFNULL(tbl_user.user_designation, 'N/A'),
                                ') (',
                                IFNULL(agency_inspection.agency_name, 'N/A'),
                                ')'
                            ) SEPARATOR ' | '
                        ) AS inspection_officer_details

                FROM tbl_project_inspection_allotments pa
                JOIN tbl_inspection_summary tis on tis.id = pa.inspection_summary_id
                JOIN tbl_project p ON p.project_id = pa.project_id
                LEFT JOIN tbl_inspection_action_taken_summery ias ON ias.inspection_summary_id = tis.id AND ias.project_id =  pa.project_id
                LEFT JOIN tbl_project_inspection_reports pir ON pir.inspection_allotments_id = pa.id 
                JOIN tbl_user on tbl_user.user_id = pa.officer_id
                LEFT JOIN tbl_user au   ON au.user_id = ias.created_by
                LEFT JOIN tbl_user aua   ON aua.user_id = pir.action_taken_approved_user_id
                LEFT JOIN tbl_agency AS agency_inspection  ON agency_inspection.agency_id = tbl_user.agency_id
                WHERE pa.is_deleted = 0 AND pa.start_date < CURDATE() $whereCondi
                GROUP BY pa.project_id, pa.start_date, pa.end_date
                ORDER BY pa.start_date desc";





        // Run the query
        $query = $this->db->query($sql);

        // Get result
        $result = $query->result(); // Or ->result_array() if you want array
        //  echo "<pre>";
        //  print_r( $result);

        $data['listData'] = $result;
        // print_data( $data['listData']);die;
        return  $this->load->view('project-inspection/action-tacking-list', $data);
    }


    public function actionTackingAdd($projectIdAndDate = NULL)
    {
        $userId = $this->session->userdata('cv_user_id');
        if (!empty($projectIdAndDate)) {

            $projectIdAndDateDe = decrypt($projectIdAndDate);
            $getData = explode('|', $projectIdAndDateDe);


            $project_id = isset($getData[0]) ? $getData[0] : null;
            $start_date = isset($getData[1]) ? $getData[1] : null;
            $end_date = isset($getData[2]) ? $getData[2] : null;

            if (!$project_id || !$start_date || !$end_date) {
                redirect('ProjectInspection/actionTacking');
                exit;
            }

            $this->db->from('tbl_inspection_summary');
            $this->db->where('project_id', $project_id);
            $this->db->where('start_date', $start_date);
            $this->db->where('end_date', $end_date);
            $Inpectionsummary = $this->db->get()->row();

            // echo "<pre>";
            // print_r($Inpectionsummary);

            $inspection_summary_id = '';
            if (!empty($Inpectionsummary)) {
                $inspection_summary_id = $Inpectionsummary->id;
            }


            // Step 1: Check if summary entry exists
            $this->db->from('tbl_inspection_action_taken_summery');
            $this->db->where('project_id', $project_id);
            $this->db->where('start_date', $start_date);
            $this->db->where('end_date', $end_date);
            $summary = $this->db->get()->row();

            // print_r($summary);

            if (!$summary) {
                //  Insert new summary
                $summaryData = [
                    'inspection_summary_id' => $inspection_summary_id,
                    'action_taken_summery_status' => '1',
                    'project_id' => $project_id,
                    'start_date' => $start_date,
                    'end_date' => $end_date,
                    'created_by' => $userId,
                    'created_on' => date('Y-m-d H:i:s')
                ];
                $this->db->insert('tbl_inspection_action_taken_summery', $summaryData);
                $action_summary_id = $this->db->insert_id();
            } else {
                $action_summary_id = $summary->id;
                $updateData = [
                    'inspection_summary_id'      => $inspection_summary_id,
                    'project_id'                 => $project_id,
                    'start_date'                 => $start_date,
                    'end_date'                   => $end_date,

                ];

                $this->db->where('id', $action_summary_id);
                $this->db->update('tbl_inspection_action_taken_summery', $updateData);
            }


            $this->db->from('tbl_project_inspection_allotments');
            $this->db->where('project_id', $project_id);
            $this->db->where('start_date', $start_date);
            $this->db->where('end_date', $end_date);
            $InspectionAllotMentData = $this->db->get()->result();

            // print_r($InspectionAllotMentData);die;

            if (!empty($InspectionAllotMentData)) {

                foreach ($InspectionAllotMentData as $row) {

                    $allotment_id = $row->id;  // allotment id
                    $inspection_summary_id  = $row->inspection_summary_id;  // allotment id

                    // Update report table
                    $this->db->where('inspection_allotments_id', $allotment_id);
                    $this->db->update(
                        'tbl_project_inspection_reports',
                        [
                            'inspection_summary_id' => $inspection_summary_id,
                            'action_taken_summary_id' => $action_summary_id,
                            'updated_on'              => date('Y-m-d H:i:s'),
                            'updated_by'              => $userId
                        ]
                    );
                }
            }

            if ($action_summary_id) {
                $encrypted_id = encrypt($action_summary_id);
                redirect('ProjectInspection/actionTackingEdit/' . $encrypted_id);
                exit;
            }
        }


        $sqlDistrict = "SELECT * FROM tbl_districts ORDER BY tbl_districts.district_name ASC";
        $data['district_data'] = $this->CommonMdl->rawQueryObj($sqlDistrict);
        $whereCondi = '';
        $whereCondi .= " AND (tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = " . $userId . " AND allowed_status = 1))";
        $whereCondi .= " AND tbl_project_inspection_allotments.is_deleted = 0";
        //  $whereCondi .= " AND tbl_project_inspection_reports.inspection_status = 1";


        $sqlUserProject = "SELECT tbl_project_inspection_reports.*,tbl_project_inspection_allotments.inspection_frequency,
        tbl_project.project_department_id,tbl_project.executing_agency_id,tbl_project.project_title,tbl_project.project_id,tbl_user.user_full_name as officer_name,
                            tbl_user.agency_id as officer_agency,tbl_user.user_designation as officer_designation , tbl_project_inspection_allotments.created_by as assigned_by,
                            dept_agency.agency_name AS department_name,exec_agency.agency_name AS executing_agency_name
                          FROM tbl_project_inspection_reports 
                          JOIN tbl_project_inspection_allotments on tbl_project_inspection_allotments.id = tbl_project_inspection_reports.inspection_allotments_id
                          JOIN tbl_project on tbl_project.project_id = tbl_project_inspection_allotments.project_id
                          JOIN tbl_user on tbl_user.user_id = tbl_project_inspection_allotments.officer_id
                          JOIN tbl_agency AS dept_agency ON dept_agency.agency_id = tbl_project.project_department_id
                          JOIN tbl_agency AS exec_agency ON exec_agency.agency_id = tbl_project.executing_agency_id
            			  WHERE  1  $whereCondi
                           GROUP BY tbl_project.project_id
						  ORDER BY tbl_project_inspection_allotments.id DESC";

        $data['inspectionProjectInfo'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

        $whereCondiActionTaken = "";
        $sqlUserProject = " SELECT tbl_inspection_action_taken.*,tbl_user.user_full_name as created_by_user
                            FROM tbl_inspection_action_taken 
                            JOIN tbl_user on tbl_user.user_id = tbl_inspection_action_taken.created_by
                            WHERE  1  $whereCondiActionTaken
						    ORDER BY tbl_inspection_action_taken.id DESC";
        //echo $sqlUserProject;
        $data['InspectionActionTakenReport'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
        return  $this->load->view('project-inspection/action-tacking-add', $data);
    }


    public function getInspectionDatesByActionTakenSummaryId()
    {
        $project_id = $this->input->post('project_id');
        $action_taken_summary_id = $this->input->post('action_taken_summary_id');
        if (empty($project_id) || empty($action_taken_summary_id)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Project ID and Summary ID both are required'
            ]);
            return;
        }
        $this->db->select('start_date, end_date');
        $this->db->from('tbl_inspection_action_taken_summery');
        $this->db->where('project_id', $project_id);
        $this->db->where('id', $action_taken_summary_id);
        $this->db->group_by('start_date'); //  Group by start_date

        $this->db->order_by('start_date', 'ASC');

        $query = $this->db->get();
        $result = $query->result();

        if (!empty($result)) {
            echo json_encode([
                'status' => 'success',
                'data' => $result
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'No inspections found'
            ]);
        }
    }




    public function getInspectionDatesByProject()
    {
        $project_id = $this->input->post('project_id');
        $action_taken_summary_id = $this->input->post('action_taken_summary_id');
        if (!$project_id) {
            echo json_encode([
                'status' => 'error',
                'message' => 'No project selected'
            ]);
            return;
        }
        $this->db->select('start_date, end_date');
        $this->db->from('tbl_project_inspection_allotments');
        $this->db->where('project_id', $project_id);
        $this->db->where('is_deleted', 0);
        $this->db->where('allotment_status', 1); // active records only
        $this->db->group_by('start_date'); //  Group by start_date

        $this->db->order_by('start_date', 'ASC');

        $query = $this->db->get();
        $result = $query->result();

        if (!empty($result)) {
            echo json_encode([
                'status' => 'success',
                'data' => $result
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'No inspections found'
            ]);
        }
    }


    public function getSubmittedInspectionReports($ActionTaeknSummaryId = NULL)
    {
        // ---------------------------
        // CASE 1: Summary ID se data lo
        // ---------------------------
        if (!empty($ActionTaeknSummaryId)) {

            $summary = $this->db
                ->where('id', $ActionTaeknSummaryId)
                ->get('tbl_inspection_action_taken_summery')
                ->row();

            if (!$summary) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Invalid Summary ID'
                ]);
                return;
            }

            $project_id = $summary->project_id;
            $start_date = $summary->start_date;
            $end_date   = $summary->end_date;
        }
        // ---------------------------
        // CASE 2: POST se lo
        // ---------------------------
        else {

            $project_id = $this->input->post('project_id');
            $inspection_range = $this->input->post('start_date');

            if (!$project_id || !$inspection_range) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Project or inspection date missing'
                ]);
                return;
            }

            $start_end = explode('|', $inspection_range);
            $start_date = $start_end[0] ?? null;
            $end_date   = $start_end[1] ?? null;

            if (!$start_date || !$end_date) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Invalid date range format'
                ]);
                return;
            }
        }

        // ---------------------------
        // Common Query Section
        // ---------------------------
        $this->db->select('
        reports.id as inspection_report_id,
        reports.inspection_date,
        reports.report_file,
        reports.inspection_remark,
        reports.action_taken_status,
        reports.action_taken_date,
        users.user_full_name as officer_name,
        users.user_id as officer_id,
        allotments.start_date,
        allotments.end_date,
        allotments.inspection_summary_id,
    ');
        $this->db->from('tbl_project_inspection_reports as reports');
        $this->db->join(
            'tbl_project_inspection_allotments as allotments',
            'allotments.id = reports.inspection_allotments_id',
            'inner'
        );
        $this->db->join(
            'tbl_user as users',
            'users.user_id = allotments.officer_id',
            'left'
        );

        $this->db->where('allotments.project_id', $project_id);
        $this->db->where('allotments.start_date', $start_date);
        $this->db->where('allotments.end_date', $end_date);
        $this->db->where('allotments.is_deleted', 0);
        $this->db->order_by('reports.inspection_date', 'ASC');

        $result = $this->db->get()->result();

        $officers = [];
        $inspectionReportId = [];
        $preselected = [];
        $inspection_summary_id = [];

        foreach ($result as $row) {
            $officers[$row->officer_id] = $row->officer_name;
            $inspectionReportId[] = $row->inspection_report_id;
            $inspection_summary_id[] = $row->inspection_summary_id;

            if ($row->action_taken_status == 1) {
                $preselected[] = $row->officer_id;
            }
        }

        if (!empty($result)) {
            echo json_encode([
                'status' => 'success',
                'inspectionReportId' => $inspectionReportId,
                'inspection_summary_id' => $inspection_summary_id,
                'data' => $result,
                'officers' => $officers,
                'preselected' => array_unique($preselected)
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'No submitted reports found.'
            ]);
        }
    }




    public function actionTackingSave()
    {
        $userId = $this->session->userdata('cv_user_id');
        $response = ['status' => 'error', 'message' => 'Something went wrong'];

        $project_id = $this->input->post('project_id');
        $start_end = explode('|', $this->input->post('inspection_date'));
        $start_date = isset($start_end[0]) ? $start_end[0] : null;
        $end_date = isset($start_end[1]) ? $start_end[1] : null;

        if (!$project_id || !$start_date || !$end_date) {
            echo json_encode(['status' => 'error', 'message' => 'Project and Inspection Date required.']);
            return;
        }

        // Step 1: Check if summary entry exists
        $this->db->from('tbl_inspection_action_taken_summery');
        $this->db->where('project_id', $project_id);
        $this->db->where('start_date', $start_date);
        $this->db->where('end_date', $end_date);
        $summary = $this->db->get()->row();

        if (!$summary) {
            //  Insert new summary
            $summaryData = [
                'project_id' => $project_id,
                'action_taken_summery_status' => 1,
                'start_date' => $start_date,
                'end_date' => $end_date,
                'created_by' => $userId,
                'created_on' => date('Y-m-d H:i:s')
            ];
            $this->db->insert('tbl_inspection_action_taken_summery', $summaryData);
            $action_summary_id = $this->db->insert_id();
        } else {
            $action_summary_id = $summary->id;
        }

        //  Step 2: Insert into tbl_inspection_action_taken
        $Savedata = [
            'action_taken_summary_id' => $action_summary_id,
            'remark_for_inspection_report' => $this->input->post('remark_for_inspection_report'),
            'remark_for_action_taken' => $this->input->post('remark_for_action_taken'),
            'created_by' => $userId,
            'created_on' => date('Y-m-d H:i:s')
        ];

        $this->db->insert('tbl_inspection_action_taken', $Savedata);
        $response = ['status' => 'success', 'message' => 'Action Taken Remark saved successfully.', 'data' => ['summaryId' => $action_summary_id]];
        echo json_encode($response);
        exit;
    }


    public function saveActionDocument()
    {
        $this->load->helper('file');
        $userId = $this->session->userdata('cv_user_id');

        $project_id = $this->input->post('project_id');
        $inspection_date = $this->input->post('inspection_date'); // Format: 2025-10-01|2025-10-10
        $document_name = $this->input->post('document_name');

        $start_end = explode('|', $inspection_date);
        $start_date = isset($start_end[0]) ? $start_end[0] : null;
        $end_date = isset($start_end[1]) ? $start_end[1] : null;

        if (!$project_id || !$start_date || !$end_date || empty($document_name) || empty($_FILES['document_file']['name'])) {
            echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
            return;
        }

        //  Step 1: Get or Insert into tbl_inspection_action_taken_summery
        $this->db->from('tbl_inspection_action_taken_summery');
        $this->db->where('project_id', $project_id);
        $this->db->where('start_date', $start_date);
        $this->db->where('end_date', $end_date);
        $summary = $this->db->get()->row();

        if (!$summary) {
            $summaryData = [
                'project_id' => $project_id,
                'start_date' => $start_date,
                'end_date' => $end_date,
                'created_by' => $userId,
                'created_on' => date('Y-m-d H:i:s')
            ];
            $this->db->insert('tbl_inspection_action_taken_summery', $summaryData);
            $action_summary_id = $this->db->insert_id();
        } else {
            $action_summary_id = $summary->id;
        }


        //  Step 2: Save to tbl_inspection_action_taken_documents
        $documentData = [
            'action_taken_summary_id' => $action_summary_id,
            'document_name' => $document_name,
            'created_by' => $userId,
            'created_on' => date('Y-m-d H:i:s')
        ];

        // Step 3: Upload File

        if (!empty($_FILES['document_file']['name'])) {
            $this->upload->initialize(set_upload_options(INSPECTION_DOCUMENT));
            if ($this->upload->do_upload('document_file')) {
                $uploadData = $this->upload->data();
                $documentData['document_file'] = $uploadData['file_name'];
            } else {
                echo json_encode(['status' => 'error', 'message' => $this->upload->display_errors()]);
                return;
            }
        }

        $this->db->insert('tbl_inspection_action_taken_documents', $documentData);

        echo json_encode([
            'status' => 'success',
            'message' => 'Document uploaded and saved successfully.',
            'data' => ['summaryId' => $action_summary_id]
        ]);
    }



    public function getDocumentsBySummaryId()
    {
        $summary_id = $this->input->post('action_taken_summary_id');

        if (!$summary_id) {
            echo json_encode(['status' => 'error', 'message' => 'Summary ID is missing']);
            return;
        }

        $this->db->select('id, document_name, document_file');
        $this->db->from('tbl_inspection_action_taken_documents'); // Assuming this is your document table
        $this->db->where('action_taken_summary_id', $summary_id);
        $this->db->order_by('id', 'DESC');

        $query = $this->db->get();
        $result = $query->result();

        if (!empty($result)) {
            echo json_encode(['status' => 'success', 'data' => $result]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No documents found.']);
        }
    }

    public function deleteActionTakenDocument()
    {
        $id = $this->input->post('id');

        if (!$id) {
            echo json_encode(['status' => 'error', 'message' => 'Document ID missing']);
            return;
        }

        //  Pehle action_taken_summary_id aur file_name nikale
        $query = $this->db->select('action_taken_summary_id, document_file')
            ->from('tbl_inspection_action_taken_documents')
            ->where('id', $id)
            ->get();

        if ($query->num_rows() == 0) {
            echo json_encode(['status' => 'error', 'message' => 'Document not found']);
            return;
        }

        $row = $query->row();
        $summary_id = $row->action_taken_summary_id;



        //  Database se delete kare
        $this->db->where('id', $id);
        $deleted = $this->db->delete('tbl_inspection_action_taken_documents');

        if ($deleted) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Document deleted successfully',
                'summary_id' => $summary_id
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete document']);
        }
    }


    public function getActionTakenRemarkBySummaryId()
    {
        $summary_id = $this->input->post('action_taken_summary_id');

        if (!$summary_id) {
            echo json_encode(['status' => 'error', 'message' => 'Summary ID is missing']);
            return;
        }

        $whereCondiActionTaken = " AND tbl_inspection_action_taken.action_taken_summary_id = $summary_id";
        $sqlUserProject = "SELECT tbl_inspection_action_taken.*,tbl_user.user_full_name as created_by_user
                                FROM tbl_inspection_action_taken 
                                JOIN tbl_user on tbl_user.user_id = tbl_inspection_action_taken.created_by
                                WHERE  1  $whereCondiActionTaken
                                ORDER BY tbl_inspection_action_taken.id DESC";
        // echo $sqlUserProject;
        $result = $this->CommonMdl->rawQueryObj($sqlUserProject);

        if (!empty($result)) {
            echo json_encode(['status' => 'success', 'data' => $result]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No documents found.']);
        }
    }

    public function deleteActionTakenRemark()
    {
        $id = $this->input->post('id');

        if (!$id) {
            echo json_encode(['status' => 'error', 'message' => 'Remark ID missing']);
            return;
        }

        //  Pehle action_taken_summary_id nikale
        $query = $this->db->select('action_taken_summary_id')
            ->from('tbl_inspection_action_taken')
            ->where('id', $id)
            ->get();

        if ($query->num_rows() == 0) {
            echo json_encode(['status' => 'error', 'message' => 'Remark not found']);
            return;
        }

        $row = $query->row();
        $summary_id = $row->action_taken_summary_id;

        //  Record delete kare
        $this->db->where('id', $id);
        $delete = $this->db->delete('tbl_inspection_action_taken');

        if ($delete) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Remark deleted successfully',
                'summary_id' => $summary_id //  summary id return kar rahe hain
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete remark']);
        }
    }



    public function submitInspectionReviewRemark()
    {
        $userId = $this->session->userdata('cv_user_id');
        $project_id = $this->input->post('project_id');
        $inspection_date = $this->input->post('inspection_date'); // format: "start_date|end_date"
        $inspection_report_id = $this->input->post('inspection_report_id');
        $inspection_review_remark = $this->input->post('inspection_review_remark');

        if (!$project_id || !$inspection_date) {
            echo json_encode(['status' => 'error', 'message' => 'Project and Inspection Date required.']);
            return;
        }

        $dates = explode('|', $inspection_date);
        $start_date = $dates[0] ?? null;
        $end_date   = $dates[1] ?? null;

        if (!$start_date || !$end_date) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid inspection dates.']);
            return;
        }

        // Start DB transaction
        $this->db->trans_start();

        // 1️ Check if summary entry already exists
        $summary = $this->db->get_where('tbl_inspection_action_taken_summery', [
            'project_id' => $project_id,
            'start_date' => $start_date,
            'end_date'   => $end_date
        ])->row();

        $action_summary_id = null;

        // 2️ If not exist → insert summary first
        if (!$summary) {
            // 🔹 INSERT when no record found
            $summaryData = [
                'project_id'                   => $project_id,
                'start_date'                   => $start_date,
                'end_date'                     => $end_date,
                'inspection_review_remark'     => $inspection_review_remark,
                'inspection_review_remark_by'  => $userId,
                'inspection_review_remark_date' => date('Y-m-d H:i:s'),

            ];

            $this->db->insert('tbl_inspection_action_taken_summery', $summaryData);
            $action_summary_id = $this->db->insert_id(); // newly created summary ID

        } else {
            // 🔹 UPDATE when record exists
            $action_summary_id = $summary->id;

            $updateData = [
                'start_date'                   => $start_date,
                'end_date'                     => $end_date,
                'inspection_review_remark'     => $inspection_review_remark,
                'inspection_review_remark_by'  => $userId,
                'inspection_review_remark_date' => date('Y-m-d H:i:s'),
            ];

            $this->db->where('id', $action_summary_id);
            $this->db->update('tbl_inspection_action_taken_summery', $updateData);
        }



        // 5️Complete transaction
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            echo json_encode(['status' => 'error', 'message' => 'Database transaction failed.']);
        } else {
            echo json_encode([
                'status' => 'success',
                'message' => $summary ? 'Action taken summary updated successfully.' : 'Inspection Review Remark saved successfully.'
            ]);
        }
    }
    public function actionTackingReportSubmit()
    {
        $userId = $this->session->userdata('cv_user_id');
        $project_id = $this->input->post('project_id');
        $inspection_date = $this->input->post('inspection_date'); // format: "start_date|end_date"

        if (!$project_id || !$inspection_date) {
            echo json_encode(['status' => 'error', 'message' => 'Project and Inspection Date required.']);
            return;
        }

        $dates = explode('|', $inspection_date);
        $start_date = $dates[0] ?? null;
        $end_date   = $dates[1] ?? null;

        if (!$start_date || !$end_date) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid inspection dates.']);
            return;
        }

        // Start DB transaction

        // 1️ Check if summary entry already exists
        $summary = $this->db->get_where('tbl_inspection_action_taken_summery', [
            'project_id' => $project_id,
            'start_date' => $start_date,
            'end_date'   => $end_date
        ])->row();


        $Inspectionsummary = $this->db->get_where('tbl_inspection_summary', [
            'project_id' => $project_id,
            'start_date' => $start_date,
            'end_date'   => $end_date
        ])->row();

        $this->db->trans_start();

        if (empty($summary)) {
            echo json_encode(['status' => 'error', 'message' => 'Please Add First Inspection Review Remark After that you can submit The Action Taken']);
            return;
        } else {
            $updateDataActionSummary = [
                'inspection_summary_id'        => $Inspectionsummary->id,
                'atr_observation_status'        => 1,
                'project_id'                   => $project_id,
                'start_date'                   => $start_date,
                'end_date'                     => $end_date,
                'created_by'                   => $userId,
                'created_on'                   => date('Y-m-d H:i:s')
            ];
            // 🔹 UPDATE when record exists
            $action_summary_id = $summary->id;
            $this->db->where('id', $action_summary_id);
            $this->db->update('tbl_inspection_action_taken_summery', $updateDataActionSummary);
        }



        // 4 Insert remarks (if provided)
        $remark1 = $this->input->post('remark_for_inspection_report');
        $remark2 = $this->input->post('remark_for_action_taken');

        if (!empty($remark1) && !empty($remark2)) {
            $Savedata = [
                'action_taken_summary_id'      => $action_summary_id,
                'remark_for_inspection_report' => $remark1,
                'remark_for_action_taken'      => $remark2,
                'created_by'                   => $userId,
                'created_on'                   => date('Y-m-d H:i:s')
            ];
            $this->db->insert('tbl_inspection_action_taken', $Savedata);
        }


        $answers = $this->input->post('observation_answers');
        $observation_answer_second = $this->input->post('observation_answer_second');

        if (!empty($observation_answer_second) && (is_array($observation_answer_second) || is_object($observation_answer_second))) {
            foreach ($observation_answer_second as $id => $answer) {
                if (!empty($answer)) {
                    $this->db->where('id', $id);
                    $this->db->update('tbl_project_inspection_observations', array('observation_answer_second' => $answer, 'updated_on' => date('Y-m-d H:i:s')));
                }
            }
        }

        if (!empty($answers)) {
            foreach ($answers as $id => $answerText) {
                $secondAnswer = '';
                if (
                    is_array($observation_answer_second)
                    && array_key_exists($id, $observation_answer_second)
                    && isset($observation_answer_second[$id])
                ) {
                    $candidate = trim((string)$observation_answer_second[$id]);
                    if ($candidate !== '') {
                        $secondAnswer = $candidate;
                    }
                }

                $this->db->where('main_observation_id', $id);
                $this->db->update('tbl_project_inspection_observations', [
                    'observation_answer' => $answerText,
                    'observation_answer_second' => $secondAnswer,
                    'updated_on' => date('Y-m-d H:i:s'),
                    'updated_by' => $userId
                ]);

                $this->db->where('id', $id);
                $this->db->update('tbl_project_inspection_observations', [
                    'observation_answer' => $answerText,
                    'observation_answer_second' => $secondAnswer,
                    'updated_on' => date('Y-m-d H:i:s'),
                    'updated_by' => $userId
                ]);
            }
        }


        // 5️⃣ Complete transaction
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            echo json_encode(['status' => 'error', 'message' => 'Database transaction failed.']);
        } else {
            echo json_encode([
                'status' => 'success',
                'message' => $summary ? 'Action taken summary updated successfully.' : 'Action taken summary saved successfully.'
            ]);
        }
    }


    public function SaveSignedDocumentAtr()
    {
        $this->load->helper('file');
        $userId = $this->session->userdata('cv_user_id');

        $project_id = $this->input->post('project_id');
        $inspection_date = $this->input->post('inspection_date'); // Format: 2025-10-01|2025-10-10
        $inspection_report_id = $this->input->post('inspection_report_id');


        $start_end = explode('|', $inspection_date);
        $start_date = isset($start_end[0]) ? $start_end[0] : null;
        $end_date = isset($start_end[1]) ? $start_end[1] : null;

        if (!$project_id || !$start_date || !$end_date || empty($_FILES['signed_atr_document_file']['name'])) {
            echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
            return;
        }

        //  Step 1: Get or Insert into tbl_inspection_action_taken_summery
        $this->db->from('tbl_inspection_action_taken_summery');
        $this->db->where('project_id', $project_id);
        $this->db->where('start_date', $start_date);
        $this->db->where('end_date', $end_date);
        $summary = $this->db->get()->row();

        $Inspectionsummary = $this->db->get_where('tbl_inspection_summary', [
            'project_id' => $project_id,
            'start_date' => $start_date,
            'end_date'   => $end_date
        ])->row();


        if (!$summary) {
            echo json_encode(['status' => 'error', 'message' => 'Please first Add Action Taken']);
            return;
        } else {
            $action_summary_id = $summary->id;
            if (!empty($inspection_report_id)) {
                $this->db->select('*');
                $this->db->from('tbl_project_inspection_reports');
                $this->db->where_in('id', $inspection_report_id);
                $this->db->group_start();
                $this->db->where('action_taken_date', NULL);
                $this->db->or_where('action_taken_date', '');
                $this->db->group_end();
                $records = $this->db->get()->result();
                if (!empty($records)) {
                    $updateData = [
                        'inspection_summary_id'   => $Inspectionsummary->id,
                        'action_taken_status'     => 1,
                        'action_taken_date'       => date('Y-m-d'),
                        'action_taken_summary_id' => $action_summary_id, //  link to summary
                        'updated_on'              => date('Y-m-d H:i:s'),
                        'updated_by'              => $userId
                    ];
                    $this->db->where_in('id', $inspection_report_id);
                    $this->db->update('tbl_project_inspection_reports', $updateData);
                }
            }

            $SigneddocumentAtr = ['action_taken_summery_status'   => 1,];

            if (!empty($_FILES['signed_atr_document_file']['name'])) {
                $SigneddocumentAtr['signed_document_atr_by'] = $userId;
                $SigneddocumentAtr['signed_document_atr_date'] = date('Y-m-d H:i:s');

                $this->upload->initialize(set_upload_options(INSPECTION_DOCUMENT));
                if ($this->upload->do_upload('signed_atr_document_file')) {
                    $uploadData = $this->upload->data();
                    $SigneddocumentAtr['signed_document_atr'] = $uploadData['file_name'];
                } else {
                    echo json_encode(['status' => 'error', 'message' => $this->upload->display_errors()]);
                    return;
                }
            }
            $this->db->where('id', $action_summary_id);
            $this->db->update('tbl_inspection_action_taken_summery', $SigneddocumentAtr);
        }
        echo json_encode([
            'status' => 'success',
            'message' => 'Signed Document uploaded and saved successfully.',
            'data' => ['summaryId' => $action_summary_id]
        ]);
    }


    public function actionTackingEdit($summaryId)
    {
        $summaryId = decrypt($summaryId);
        $userId = $this->session->userdata('cv_user_id');
        $sqlDistrict = "SELECT * FROM tbl_districts ORDER BY tbl_districts.district_name ASC";
        $data['district_data'] = $this->CommonMdl->rawQueryObj($sqlDistrict);
        $data['ActionTakensummaryId'] = $summaryId;

        $sqlActionSummary = "SELECT * FROM tbl_inspection_action_taken_summery WHERE id=$summaryId";
        $data['ActionSummaryData'] = $this->CommonMdl->SinglerawQueryObj($sqlActionSummary);
        // echo $this->db->last_query();
       
        // print_r( $data['ActionSummaryData']);die;

        $whereCondi = '';
        $whereCondi .= " AND (tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = " . $userId . " AND allowed_status = 1))";
        $whereCondi .= " AND tbl_project_inspection_allotments.is_deleted = 0";
        $whereCondi .= " AND tbl_project_inspection_reports.inspection_status = 1";
        $whereCondi .= " AND tbl_project_inspection_reports.action_taken_summary_id = $summaryId";


        $sqlUserProject = "SELECT tbl_project_inspection_reports.*,tbl_project_inspection_allotments.inspection_frequency,
        tbl_project.project_department_id,tbl_project.executing_agency_id,tbl_project.project_title,tbl_project.project_id,tbl_user.user_full_name as officer_name,
                            tbl_user.agency_id as officer_agency,tbl_user.user_designation as officer_designation , tbl_project_inspection_allotments.created_by as assigned_by,
                            dept_agency.agency_name AS department_name,exec_agency.agency_name AS executing_agency_name
                          FROM tbl_project_inspection_reports 
                          JOIN tbl_project_inspection_allotments on tbl_project_inspection_allotments.id = tbl_project_inspection_reports.inspection_allotments_id
                          JOIN tbl_project on tbl_project.project_id = tbl_project_inspection_allotments.project_id
                          JOIN tbl_user on tbl_user.user_id = tbl_project_inspection_allotments.officer_id
                          JOIN tbl_agency AS dept_agency ON dept_agency.agency_id = tbl_project.project_department_id
                          JOIN tbl_agency AS exec_agency ON exec_agency.agency_id = tbl_project.executing_agency_id
            			  WHERE  1  $whereCondi
                          Group by tbl_project_inspection_reports.action_taken_summary_id
						  ORDER BY tbl_project_inspection_allotments.id DESC";

        $data['inspectionProjectInfo'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

        // echo "<pre>";

        // print_r( $data['inspectionProjectInfo']);die;

        $whereCondiActionTaken = "";
        $sqlUserProject = " SELECT tbl_inspection_action_taken.*,tbl_user.user_full_name as created_by_user
                            FROM tbl_inspection_action_taken 
                            JOIN tbl_user on tbl_user.user_id = tbl_inspection_action_taken.created_by
                            WHERE  1  $whereCondiActionTaken
						    ORDER BY tbl_inspection_action_taken.id DESC";
        //echo $sqlUserProject;
        $data['InspectionActionTakenReport'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
        return  $this->load->view('project-inspection/action-tacking-edit', $data);
    }


    public function actionTackingCloser($summaryId)
    {
        $summaryId = decrypt($summaryId);
        $userId = $this->session->userdata('cv_user_id');
        $sqlDistrict = "SELECT * FROM tbl_districts ORDER BY tbl_districts.district_name ASC";
        $data['district_data'] = $this->CommonMdl->rawQueryObj($sqlDistrict);
        $data['ActionTakensummaryId'] = $summaryId;

        $sqlActionSummary = "SELECT * FROM tbl_inspection_action_taken_summery WHERE id=$summaryId";
        $data['ActionSummaryData'] = $this->CommonMdl->SinglerawQueryObj($sqlActionSummary);

        //  print_r( $data['ActionSummaryData']);die;


        $whereCondi = '';
        $whereCondi .= " AND (tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = " . $userId . " AND allowed_status = 1))";
        $whereCondi .= " AND tbl_project_inspection_allotments.is_deleted = 0";
        $whereCondi .= " AND tbl_project_inspection_reports.inspection_status = 1";
        $whereCondi .= " AND tbl_project_inspection_reports.action_taken_summary_id = $summaryId";



        $sqlUserProject = "SELECT tbl_project_inspection_reports.*,tbl_project_inspection_allotments.inspection_frequency,
        tbl_project.project_department_id,tbl_project.executing_agency_id,tbl_project.project_title,tbl_project.project_id,tbl_user.user_full_name as officer_name,
                            tbl_user.agency_id as officer_agency,tbl_user.user_designation as officer_designation , tbl_project_inspection_allotments.created_by as assigned_by,
                            dept_agency.agency_name AS department_name,exec_agency.agency_name AS executing_agency_name
                          FROM tbl_project_inspection_reports 
                          JOIN tbl_project_inspection_allotments on tbl_project_inspection_allotments.id = tbl_project_inspection_reports.inspection_allotments_id
                          JOIN tbl_project on tbl_project.project_id = tbl_project_inspection_allotments.project_id
                          JOIN tbl_user on tbl_user.user_id = tbl_project_inspection_allotments.officer_id
                          JOIN tbl_agency AS dept_agency ON dept_agency.agency_id = tbl_project.project_department_id
                          JOIN tbl_agency AS exec_agency ON exec_agency.agency_id = tbl_project.executing_agency_id
            			  WHERE  1  $whereCondi
                          Group by tbl_project_inspection_reports.action_taken_summary_id
						  ORDER BY tbl_project_inspection_allotments.id DESC";

        $data['inspectionProjectInfo'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

        // echo "<pre>";

        // print_r( $data['inspectionProjectInfo']);die;

        $whereCondiActionTaken = "";
        $sqlUserProject = " SELECT tbl_inspection_action_taken.*,tbl_user.user_full_name as created_by_user
                            FROM tbl_inspection_action_taken 
                            JOIN tbl_user on tbl_user.user_id = tbl_inspection_action_taken.created_by
                            WHERE  1  $whereCondiActionTaken
						    ORDER BY tbl_inspection_action_taken.id DESC";
        //echo $sqlUserProject;
        $data['InspectionActionTakenReport'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
        return  $this->load->view('project-inspection/action-tacking-closer', $data);
    }



    public function actionTackingReportCloser()
    {
       
   
        $userId = $this->session->userdata('cv_user_id');
        $project_id = $this->input->post('project_id');
        $inspection_date = $this->input->post('inspection_date'); // format: "start_date|end_date"

        if (!$project_id || !$inspection_date) {
            echo json_encode(['status' => 'error', 'message' => 'Project and Inspection Date required.']);
            return;
        }

        $dates = explode('|', $inspection_date);
        $start_date = $dates[0] ?? null;
        $end_date   = $dates[1] ?? null;

        if (!$start_date || !$end_date) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid inspection dates.']);
            return;
        }

        // Start DB transaction

        // 1️ Check if summary entry already exists
        $summary = $this->db->get_where('tbl_inspection_action_taken_summery', [
            'project_id' => $project_id,
            'start_date' => $start_date,
            'end_date'   => $end_date
        ])->row();


        $Inspectionsummary = $this->db->get_where('tbl_inspection_summary', [
            'project_id' => $project_id,
            'start_date' => $start_date,
            'end_date'   => $end_date
        ])->row();

        $this->db->trans_start();

        if (empty($summary)) {
            echo json_encode(['status' => 'error', 'message' => 'Please Add First Inspection Review Remark After that you can submit The Action Taken']);
            return;
        }


        $answers = $this->input->post('observation_answers');
        $qcChecked = $this->input->post('qc_checked');
        $qcComments = $this->input->post('qc_comments');
        $critical_observation = $this->input->post('critical_observation');

        if (!empty($answers)) {

            $totalObservations = count($answers);
            $totalChecked = 0;
            if (!empty($qcChecked)) {
                foreach ($qcChecked as $val) {
                    if ($val == 1) $totalChecked++;
                }
            }
            $allChecked = ($totalChecked === $totalObservations);


            foreach ($answers as $id => $answerText) {
                // Prepare the data array to keep the code DRY
                $updateData = [
                    'inspection_summary_id' => $Inspectionsummary->id,
                    'observation_answer'   => $answerText,
                    'qc_checked'           => isset($qcChecked[$id]) ? $qcChecked[$id] : 0,
                    'qc_comments'          => isset($qcComments[$id]) ? $qcComments[$id] : NULL,
                    'qc_date'              =>  date('Y-m-d H:i:s'),
                    'critical_observation' => isset($critical_observation[$id]) ? $critical_observation[$id] : 0,
                    'updated_by'           => $userId
                ];

                // Update records where this ID is the parent (main_observation_id)
                $this->db->where('main_observation_id', $id);
                $this->db->update('tbl_project_inspection_observations', $updateData);

                // Update the specific record itself (id)
                $this->db->where('id', $id);
                $this->db->update('tbl_project_inspection_observations', $updateData);
            }

            if ($allChecked) {
                $updateDataActionSummary = [
                    'inspection_summary_id'   => $Inspectionsummary->id,
                    'atr_summery_closer_status' => 1,
                    'atr_summery_closer_by'   => $userId,
                    'atr_summery_closer_date' => date('Y-m-d H:i:s'),
                ];

                // Using the ID from your existing $summary object
                $this->db->where('id', $summary->id);
                $this->db->update('tbl_inspection_action_taken_summery', $updateDataActionSummary);
            }
        }


        // 5️⃣ Complete transaction
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            echo json_encode(['status' => 'error', 'message' => 'Database transaction failed.']);
        } else {
            echo json_encode([
                'status' => 'success',
                'message' => $summary ? 'Action taken summary updated successfully.' : 'Action taken summary saved successfully.'
            ]);
        }
    }

    public function actionTackingView($summaryId)
    {
        $userId = $this->session->userdata('cv_user_id');
        $sqlDistrict = "SELECT * FROM tbl_districts ORDER BY tbl_districts.district_name ASC";
        $data['district_data'] = $this->CommonMdl->rawQueryObj($sqlDistrict);
        $summaryId = decrypt($summaryId);
        $sqlActionSummary = "SELECT * FROM tbl_inspection_action_taken_summery WHERE id=$summaryId";
        $data['ActionSummaryData'] = $this->CommonMdl->SinglerawQueryObj($sqlActionSummary);




        $whereCondi = '';
        $whereCondi .= " AND (tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = " . $userId . " AND allowed_status = 1))";
        $whereCondi .= " AND tbl_project_inspection_allotments.is_deleted = 0";
        // $whereCondi .= " AND tbl_project_inspection_reports.inspection_status = 1";


        $sqlUserProject = "SELECT tbl_project_inspection_reports.*,tbl_project_inspection_allotments.inspection_frequency,
        tbl_project.project_department_id,tbl_project.executing_agency_id,tbl_project.project_title,tbl_project.project_id,tbl_user.user_full_name as officer_name,
                            tbl_user.agency_id as officer_agency,tbl_user.user_designation as officer_designation , tbl_project_inspection_allotments.created_by as assigned_by,
                            dept_agency.agency_name AS department_name,exec_agency.agency_name AS executing_agency_name
                          FROM tbl_project_inspection_reports 
                          JOIN tbl_project_inspection_allotments on tbl_project_inspection_allotments.id = tbl_project_inspection_reports.inspection_allotments_id
                          JOIN tbl_project on tbl_project.project_id = tbl_project_inspection_allotments.project_id
                          JOIN tbl_user on tbl_user.user_id = tbl_project_inspection_allotments.officer_id
                          JOIN tbl_agency AS dept_agency ON dept_agency.agency_id = tbl_project.project_department_id
                          JOIN tbl_agency AS exec_agency ON exec_agency.agency_id = tbl_project.executing_agency_id
            			  WHERE  1  $whereCondi
						  ORDER BY tbl_project_inspection_allotments.id DESC";

        $data['inspectionProjectInfo'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

        $whereCondiActionTaken = "";
        $sqlUserProject = " SELECT tbl_inspection_action_taken.*,tbl_user.user_full_name as created_by_user
                            FROM tbl_inspection_action_taken 
                            JOIN tbl_user on tbl_user.user_id = tbl_inspection_action_taken.created_by
                            WHERE  1  $whereCondiActionTaken
						    ORDER BY tbl_inspection_action_taken.id DESC";
        //echo $sqlUserProject;
        $data['InspectionActionTakenReport'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
        return  $this->load->view('project-inspection/action-tacking-view', $data);
    }

    public function downloadAtrCopy($summaryId)
    {


        $data = array();
        include_once(FCPATH . 'vendor/mpdfv2/lib/autoload.php');
        // $mpdf = new \Mpdf\Mpdf();
        // $data['title'] = 'ROD';
        // $mpdf = new \Mpdf\Mpdf(['default_font' => 'noto']);
        // $mpdf->SetFont('noto');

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
            'autoLangToFont' => true
        ]);



        $summaryId = decrypt($summaryId);
        $userId = $this->session->userdata('cv_user_id');
        $sqlDistrict = "SELECT * FROM tbl_districts ORDER BY tbl_districts.district_name ASC";
        $data['district_data'] = $this->CommonMdl->rawQueryObj($sqlDistrict);
        $data['ActionTakensummaryId'] = $summaryId;

        $sqlActionSummary = "SELECT * FROM tbl_inspection_action_taken_summery WHERE id=$summaryId";
        $data['ActionSummaryData'] = $this->CommonMdl->SinglerawQueryObj($sqlActionSummary);


        $whereCondi = '';
        $whereCondi .= " AND (tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = " . $userId . " AND allowed_status = 1))";
        $whereCondi .= " AND tbl_project_inspection_allotments.is_deleted = 0";
        $whereCondi .= " AND tbl_project_inspection_reports.inspection_status = 1";
        $whereCondi .= " AND tbl_project_inspection_reports.action_taken_summary_id = $summaryId";



        $sqlUserProject = "SELECT tbl_project_inspection_reports.*,tbl_project_inspection_allotments.inspection_frequency,
        tbl_project.project_department_id,tbl_project.executing_agency_id,tbl_project.project_title,tbl_project.project_details,tbl_project.project_id,tbl_user.user_full_name as officer_name,
                            tbl_user.agency_id as officer_agency,tbl_user.user_designation as officer_designation , tbl_project_inspection_allotments.created_by as assigned_by,
                            dept_agency.agency_name AS department_name,exec_agency.agency_name AS executing_agency_name
                          FROM tbl_project_inspection_reports 
                          JOIN tbl_project_inspection_allotments on tbl_project_inspection_allotments.id = tbl_project_inspection_reports.inspection_allotments_id
                          JOIN tbl_project on tbl_project.project_id = tbl_project_inspection_allotments.project_id
                          JOIN tbl_user on tbl_user.user_id = tbl_project_inspection_allotments.officer_id
                          JOIN tbl_agency AS dept_agency ON dept_agency.agency_id = tbl_project.project_department_id
                          JOIN tbl_agency AS exec_agency ON exec_agency.agency_id = tbl_project.executing_agency_id
            			  WHERE  1  $whereCondi
                          Group by tbl_project_inspection_reports.action_taken_summary_id
						  ORDER BY tbl_project_inspection_allotments.id DESC";

        $data['inspectionProjectInfo'] = $this->CommonMdl->rawQueryObj($sqlUserProject);



        $whereCondiActionTaken = "";
        $sqlUserProject = " SELECT tbl_inspection_action_taken.*,tbl_user.user_full_name as created_by_user
                            FROM tbl_inspection_action_taken 
                            JOIN tbl_user on tbl_user.user_id = tbl_inspection_action_taken.created_by
                            WHERE  1  $whereCondiActionTaken
						    ORDER BY tbl_inspection_action_taken.id DESC";
        //echo $sqlUserProject;
        $data['InspectionActionTakenReport'] = $this->CommonMdl->rawQueryObj($sqlUserProject);


        ob_start();
        $this->getSubmittedInspectionReports($summaryId);
        $jsonOutput = ob_get_clean();
        $inspectionUserReport = json_decode($jsonOutput, true);
        $data['inspectionUserReport'] = $inspectionUserReport;
        // =================Inspection Observation Data =========================
        $data['observationData'] =  $this->getinspectionObservationDataBySummaryId($summaryId);


        $whereCondiActionTaken = " AND tbl_inspection_action_taken.action_taken_summary_id = $summaryId";
        $sqlUserProject = "SELECT tbl_inspection_action_taken.*,tbl_user.user_full_name as created_by_user
                                FROM tbl_inspection_action_taken 
                                JOIN tbl_user on tbl_user.user_id = tbl_inspection_action_taken.created_by
                                WHERE  1  $whereCondiActionTaken
                                ORDER BY tbl_inspection_action_taken.id DESC";
        // echo $sqlUserProject;
        $data['inspectionRemark']  = $this->CommonMdl->rawQueryObj($sqlUserProject);



        $this->db->select('id, document_name, document_file');
        $this->db->from('tbl_inspection_action_taken_documents'); // Assuming this is your document table
        $this->db->where('action_taken_summary_id', $summaryId);
        $this->db->order_by('id', 'DESC');
        $query = $this->db->get();
        $data['inspectionUploadDocument']  =  $query->result();


        //  return $html = $this->load->view('project-inspection/downloadAtrCopy', $data);
        $html = $this->load->view('project-inspection/downloadAtrCopy', $data, true);
        $mpdf->WriteHTML($html);
        $filename = 'Inspection_Atr_copy';
        ob_end_clean();
        $mpdf->Output($filename . '.pdf', 'D');
    }


    public function approvalActionTaken()
    {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('action_taken_summary_id', 'Action Taken Summary Id', 'required|integer');
        // $this->form_validation->set_rules('inspection_report_id', 'Inspection Report ID', 'required|integer');
        $this->form_validation->set_rules('action_taken_approved_status', 'Approval Status', 'required|in_list[0,1]');
        $this->form_validation->set_rules('action_taken_approved_remark', 'Remark', 'trim');

        if ($this->form_validation->run() === FALSE) {
            echo json_encode(['status' => 'error', 'message' => validation_errors()]);
            return;
        }

        // $reportId = $this->input->post('inspection_report_id');
        $action_taken_summary_id = $this->input->post('action_taken_summary_id');
        $status   = $this->input->post('action_taken_approved_status');
        $remark   = $this->input->post('action_taken_approved_remark');
        $userId   = $this->session->userdata('cv_user_id');

        $updateData = [
            'action_taken_status '           => 1,
            'action_taken_approved_status'   => $status,
            'action_taken_approved_remark'   => $remark,
            'action_taken_approved_date'     => date('Y-m-d'),
            'action_taken_approved_user_id'  => $userId,
            'updated_on'                     => date('Y-m-d H:i:s'),
            'updated_by'                     => $userId
        ];

        $this->db->where('action_taken_summary_id', $action_taken_summary_id);
        $this->db->update('tbl_project_inspection_reports', $updateData);




        $SigneddocumentAtrApproval = [
            'action_taken_approval_summery_status'   => 1,
        ];

        if (!empty($_FILES['signed_atr_approval_document']['name'])) {

            $SigneddocumentAtrApproval['signed_atr_approval_document_by'] = $userId;
            $SigneddocumentAtrApproval['signed_atr_approval_document_date'] = date('Y-m-d H:i:s');

            $this->upload->initialize(set_upload_options(INSPECTION_DOCUMENT));
            if ($this->upload->do_upload('signed_atr_approval_document')) {
                $uploadData = $this->upload->data();
                $SigneddocumentAtrApproval['signed_atr_approval_document'] = $uploadData['file_name'];
            } else {
                echo json_encode(['status' => 'error', 'message' => $this->upload->display_errors()]);
                return;
            }
        }


        $this->db->where('id', $action_taken_summary_id);
        $this->db->update('tbl_inspection_action_taken_summery', $SigneddocumentAtrApproval);


        if ($this->db->affected_rows() > 0) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No changes were made or invalid ID']);
        }
    }

    public function getInspectionSubmitData()
    {

        $projectId = $this->input->post('project_id');
        $startDate = $this->input->post('start_date');

        $reports = $this->db
            ->select('r.id as report_id, r.inspection_date, r.report_file, r.inspection_remark, r.inspection_status,
                            a.officer_id, u.user_full_name, r.inspection_allotments_id')
            ->from('tbl_project_inspection_allotments a')
            ->join('tbl_project_inspection_reports r', 'a.id = r.inspection_allotments_id', 'inner')
            ->join('tbl_user u', 'a.officer_id = u.user_id', 'inner')
            ->where('a.project_id', $projectId)
            ->where('a.start_date', $startDate)
            ->where('r.inspection_status', 1)
            ->where('a.is_deleted', 0)
            ->order_by('r.inspection_date', 'DESC')
            ->get()
            ->result_array();

        // 🔥 NOW FETCH OBSERVATIONS FOR EACH REPORT
        foreach ($reports as &$row) {

            $obs = $this->db->select('observation_text')
                ->from('tbl_project_inspection_observations')
                ->where('inspection_report_id', $row['report_id'])
                ->get()
                ->result_array();

            $row['observations'] = array_column($obs, 'observation_text');
        }

        echo json_encode(['status' => 'success', 'data' => $reports]);
    }

    // public function getInspectionSubmitData() {
    //     $projectId = $this->input->post('project_id');
    //     $startDate = $this->input->post('start_date');

    //     $data = $this->db
    //         ->select('r.inspection_date, r.report_file, r.inspection_remark, r.inspection_status,a.officer_id,u.user_full_name,r.inspection_allotments_id')
    //         ->from('tbl_project_inspection_allotments a')
    //         ->join('tbl_project_inspection_reports r', 'a.id = r.inspection_allotments_id', 'inner')
    //         ->join('tbl_user u', 'a.officer_id = u.user_id', 'inner')
    //         ->where('a.project_id', $projectId)
    //         ->where('a.start_date', $startDate)
    //         ->where('r.inspection_status', 1)
    //         ->where('a.is_deleted', 0)
    //         ->order_by('r.inspection_date', 'DESC')
    //         ->get()
    //         ->result_array();

    //     if (!empty($data)) {
    //         echo json_encode(['status' => 'success', 'data' => $data]);
    //     } else {
    //         echo json_encode(['status' => 'error', 'data' => []]);
    //     }
    // }


    // public function copyInspectionReportData()
    // {
    //     $preferedInspectionId = $this->input->post('prefered_inspection_id');
    //     $currentInspectionId  = $this->input->post('current_inspection_id');
    //     $userId = $this->session->userdata('cv_user_id');
    //     $now = date('Y-m-d H:i:s');

    //     // Step 1: Fetch the preferred inspection report data
    //     $oldData = $this->db->where('inspection_allotments_id', $preferedInspectionId)
    //         ->get('tbl_project_inspection_reports')
    //         ->row_array();

    //     if (empty($oldData)) {
    //         echo json_encode(['status' => 'error', 'message' => 'No report found for the selected inspection.']);
    //         return;
    //     }

    //     $user_id = $this->session->userdata('cv_user_id');

    //     $reportData = [
    //         'inspection_allotments_id' => $currentInspectionId,
    //         'inspection_date' =>  $oldData['inspection_date'],
    //         'inspection_remark' =>  $oldData['inspection_remark'],
    //         'report_file' =>  $oldData['report_file'],
    //         'inspection_status' =>  $oldData['inspection_status'],
    //         'created_on'        => $now,
    //         'created_by'        => $userId,
    //         'updated_on'              => $now,
    //         'updated_by'              => $userId
    //     ];


    //     // Step 3: Insert into tbl_project_inspection_reports
    //     $inserted = $this->db->insert('tbl_project_inspection_reports', $reportData);
    //     $newReportId = $this->db->insert_id(); // Get last inserted ID



    //     if ($inserted) {
    //         echo json_encode(['status' => 'success']);
    //     } else {
    //         echo json_encode(['status' => 'error', 'message' => 'Failed to save copied report.']);
    //     }
    // }


    // public function copyInspectionReportData()
    //     {
    //         $preferedInspectionId = $this->input->post('prefered_inspection_id');
    //         $currentInspectionId  = $this->input->post('current_inspection_id');
    //         $userId = $this->session->userdata('cv_user_id');
    //         $now = date('Y-m-d H:i:s');

    //         // Step 1: Fetch preferred inspection report data
    //         $oldData = $this->db->where('inspection_allotments_id', $preferedInspectionId)
    //                             ->get('tbl_project_inspection_reports')
    //                             ->row_array();

    //         if (empty($oldData)) {
    //             echo json_encode(['status' => 'error', 'message' => 'No report found for the selected inspection.']);
    //             return;
    //         }

    //         // Step 2: Check if currentInspectionId already exists
    //         $existing = $this->db->where('inspection_allotments_id', $currentInspectionId)
    //                             ->get('tbl_project_inspection_reports')
    //                             ->row_array();

    //         // NEW Data (common fields)
    //         $reportData = [
    //             'inspection_date'        => $oldData['inspection_date'],
    //             'inspection_remark'      => $oldData['inspection_remark'],
    //             'report_file'            => $oldData['report_file'],
    //             'inspection_status'      => $oldData['inspection_status'],
    //             'copy_source_report_id'  => $oldData['id'],
    //             'updated_on'             => $now,
    //             'updated_by'             => $userId
    //         ];

    //         // If record does NOT exist → INSERT
    //         if (empty($existing)) {

    //             $reportData['inspection_allotments_id'] = $currentInspectionId;
    //             $reportData['created_on'] = $now;
    //             $reportData['created_by'] = $userId;

    //             $inserted = $this->db->insert('tbl_project_inspection_reports', $reportData);

    //             if ($inserted) {
    //                 echo json_encode(['status' => 'success', 'message' => 'Copied & Inserted']);
    //             } else {
    //                 echo json_encode(['status' => 'error', 'message' => 'Insert failed']);
    //             }

    //         } else {
    //             // Record exists → UPDATE
    //             $this->db->where('inspection_allotments_id', $currentInspectionId);
    //             $updated = $this->db->update('tbl_project_inspection_reports', $reportData);

    //             if ($updated) {
    //                 echo json_encode(['status' => 'success', 'message' => 'Copied & Updated']);
    //             } else {
    //                 echo json_encode(['status' => 'error', 'message' => 'Update failed']);
    //             }
    //         }
    //     }



    public function copyInspectionReportData()
    {
        $preferedInspectionId = $this->input->post('prefered_inspection_id');
        $currentInspectionId  = $this->input->post('current_inspection_id');
        $userId = $this->session->userdata('cv_user_id');
        $now = date('Y-m-d H:i:s');

        // Step 1: Fetch preferred inspection report data (source)
        $sourceReport = $this->db
            ->where('inspection_allotments_id', $preferedInspectionId)
            ->get('tbl_project_inspection_reports')
            ->row_array();

        $checkCurrentData = $this->db
            ->where('inspection_allotments_id', $currentInspectionId)
            ->get('tbl_project_inspection_reports')
            ->row_array();



        if (empty($sourceReport)) {
            echo json_encode(['status' => 'error', 'message' => 'No report found for the selected preferred inspection.']);
            return;
        }

        // Start DB transaction
        $this->db->trans_start();

        // Step 2: Check if a report already exists for currentInspectionId (target)
        $existing = $this->db
            ->where('inspection_allotments_id', $currentInspectionId)
            ->get('tbl_project_inspection_reports')
            ->row_array();

        // Prepare data to insert/update (copied from source)
        $reportData = [
            'inspection_summary_id' => $sourceReport['inspection_summary_id'],
            'inspection_date'       => $sourceReport['inspection_date'],
            'inspection_remark'     => $sourceReport['inspection_remark'],
            'report_file'           => $sourceReport['report_file'],
            'inspection_status'     => $sourceReport['inspection_status'],
            'copy_source_report_id' => $sourceReport['id'], // track source
            'action_taken_summary_id' => $sourceReport['action_taken_summary_id'], // track source
            'updated_on'            => $now,
            'updated_by'            => $userId
        ];

        if (!empty($existing)) {
            // UPDATE existing target report
            $this->db->where('inspection_allotments_id', $currentInspectionId);
            $this->db->update('tbl_project_inspection_reports', $reportData);

            // get target report id
            $targetReportId = $existing['id'];
        } else {
            // INSERT new target report
            $reportData['inspection_allotments_id'] = $currentInspectionId;
            $reportData['created_on'] = $now;
            $reportData['created_by'] = $userId;

            $this->db->insert('tbl_project_inspection_reports', $reportData);
            $targetReportId = $this->db->insert_id();
        }

        // If for any reason targetReportId is not valid, rollback and return error
        if (empty($targetReportId)) {
            $this->db->trans_complete();
            echo json_encode(['status' => 'error', 'message' => 'Failed to determine target report id.']);
            return;
        }

        // Step 3: Copy observations
        //  - Delete existing observations for target report (as requested)
        //  - Insert observations from source report (including observation_answer if present)

        // Fetch source observations (text + answer)
        $sourceObs = $this->db->select('id,observation_text, observation_answer')
            ->from('tbl_project_inspection_observations')
            ->where('inspection_report_id', $sourceReport['id'])
            ->order_by('id', 'ASC')
            ->get()
            ->result_array();

       // echo $this->db->last_query();

        // Delete old observations for target
        $this->db->where('inspection_report_id', $targetReportId)->delete('tbl_project_inspection_observations');

        // Insert copied observations (if any)
      //  print_r($sourceObs);
        if (!empty($sourceObs)) {
            foreach ($sourceObs as $obs) {
                $ins = [
                    'inspection_report_id' => $targetReportId,
                    'main_observation_id'  => $obs['id'],
                    'observation_text'     => $obs['observation_text'],
                    'observation_answer'   => isset($obs['observation_answer']) ? $obs['observation_answer'] : null,
                    'created_by'           => $userId,
                    'created_on'           => $now
                ];
                $this->db->insert('tbl_project_inspection_observations', $ins);
            }
        }

        // Complete transaction
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            echo json_encode(['status' => 'error', 'message' => 'Database error: failed to copy report/observations.']);
            return;
        }

        echo json_encode(['status' => 'success', 'message' => 'Report and observations copied successfully.']);
    }





    public function updateActionTakenSummaryByInspectionReport()
    {
        $sqlUserProject = " SELECT * 
                            FROM tbl_project_inspection_reports 
                            WHERE action_taken_summary_id !=0";
        $inspectionReport = $this->CommonMdl->rawQueryObj($sqlUserProject);


        foreach ($inspectionReport as $inspectionData) {


            $updateData = [
                'inspection_summary_id' =>  $inspectionData->inspection_summary_id,
                'action_taken_status' =>  $inspectionData->action_taken_status,
                'action_taken_date' =>  $inspectionData->action_taken_date,
                'action_taken_approved_status' =>  $inspectionData->action_taken_approved_status,
                'action_taken_approved_date' => $inspectionData->action_taken_approved_date,
                'action_taken_approved_remark' =>  $inspectionData->action_taken_approved_remark,
                'action_taken_approved_user_id' =>  $inspectionData->action_taken_approved_user_id,

            ];

            $this->db->where('id', $inspectionData->action_taken_summary_id);
            $this->db->update('tbl_inspection_action_taken_summery', $updateData);
        }
    }


    public function getinspectionObservationData()
    {
        $userId = $this->session->userdata('cv_user_id');
        $ids = $this->input->post('IspectionReportId');

        if (empty($ids)) {
            echo "<tr><td colspan='3'>No Report Selected</td></tr>";
            return;
        }

        // Fetch all reports
        $reports = $this->db->where_in('id', $ids)->get('tbl_project_inspection_reports')->result_array();


        // SELECT main/original report
        $originalReportIds = [];
        foreach ($reports as $r) {
            if ($r['copy_source_report_id'] === NULL) {
                $originalReportIds[] = $r['id'];
            }
        }

        $data['observations'] = $this->db
            ->where_in('inspection_report_id', $originalReportIds)
            ->order_by('id', 'ASC')
            ->get('tbl_project_inspection_observations')
            ->result_array();

        if (empty($data['observations'])) {
            $originalReportIds = [];
            foreach ($reports as $r) {
                if ($r['copy_source_report_id'] != NULL) {
                    $originalReportIds[] = $r['id'];
                }
            }
            if (!empty($originalReportIds)) {
                $data['observations'] = $this->db
                    ->where_in('inspection_report_id', $originalReportIds)
                    ->order_by('id', 'ASC')
                    ->get('tbl_project_inspection_observations')
                    ->result_array();
            }
        }

        // Pass data to HTML view

        // Return HTML template
        echo $this->load->view('project-inspection/inspection_observation_table', $data, true);
    }


    public function getinspectionObservationCloserData()
    {
        $userId = $this->session->userdata('cv_user_id');
        $ids = $this->input->post('IspectionReportId');

        if (empty($ids)) {
            echo "<tr><td colspan='3'>No Report Selected</td></tr>";
            return;
        }

        // Fetch all reports
        $reports = $this->db->where_in('id', $ids)->get('tbl_project_inspection_reports')->result_array();


        // SELECT main/original report
        $originalReportIds = [];
        foreach ($reports as $r) {
            if ($r['copy_source_report_id'] === NULL) {
                $originalReportIds[] = $r['id'];
            }
        }

        $data['observations'] = $this->db
            ->where_in('inspection_report_id', $originalReportIds)
            ->order_by('id', 'ASC')
            ->get('tbl_project_inspection_observations')
            ->result_array();

        if (empty($data['observations'])) {
            $originalReportIds = [];
            foreach ($reports as $r) {
                if ($r['copy_source_report_id'] != NULL) {
                    $originalReportIds[] = $r['id'];
                }
            }
            if (!empty($originalReportIds)) {
                $data['observations'] = $this->db
                    ->where_in('inspection_report_id', $originalReportIds)
                    ->order_by('id', 'ASC')
                    ->get('tbl_project_inspection_observations')
                    ->result_array();
            }
        }
        echo $this->load->view('project-inspection/inspection_observation_closer', $data, true);
    }






    public function getinspectionObservationDataBySummaryId($inspectionSummaryId = NULL)
    {
        $data['observations'] = [];
        $userId = $this->session->userdata('cv_user_id');
        if (!empty($inspectionSummaryId)) {


            $inspection_summary_id = $inspectionSummaryId;

            $this->db->select(' r.id as id, r.action_taken_summary_id, r.inspection_date,r.report_file,r.copy_source_report_id as copy_source_report_id,
                            o.id as observation_id, o.observation_text, o.observation_answer
                        ');

            $this->db->from('tbl_project_inspection_reports as r');

            $this->db->join(
                'tbl_project_inspection_observations as o',
                'o.inspection_report_id = r.id',
                'left'
            );

            $this->db->where('r.action_taken_summary_id', $inspection_summary_id);

            $query = $this->db->get();
            $reports = $query->result_array();


            // SELECT main/original report
            $originalReportIds = [];
            foreach ($reports as $r) {
                if ($r['copy_source_report_id'] === NULL) {
                    $originalReportIds[] = $r['id'];
                }
            }

            $data['observations'] = $this->db
                ->where_in('inspection_report_id', $originalReportIds)
                ->order_by('id', 'ASC')
                ->get('tbl_project_inspection_observations')
                ->result_array();

            if (empty($data['observations'])) {

                $originalReportIds = [];
                foreach ($reports as $r) {
                    if ($r['copy_source_report_id'] != NULL) {
                        $originalReportIds[] = $r['id'];
                    }
                }

                if (!empty($originalReportIds)) {

                    $data['observations'] = $this->db->where_in('inspection_report_id', $originalReportIds)
                        ->order_by('id', 'ASC')->get('tbl_project_inspection_observations')->result_array();
                } else {
                    $data['observations'] = '';
                }
            }

            return $data['observations'];
        }
    }




    //UPDAte Action taken status and action taken approval status 


    public function syncActionTakenBySummaryId()
    {


        // ✅ Sabse pehle us summary_id ke sab records nikaalo
        $records = $this->db
            ->where('action_taken_status', 1)
            ->where('action_taken_approved_status', 1)
            ->get('tbl_project_inspection_reports')
            ->result();



        foreach ($records as $row) {
            $updateData = [];

            // ✅ Action Taken Status
            $updateData['action_taken_status'] = 1;
            $updateData['action_taken_approved_status'] = 1;
            $updateData['action_taken_date'] = $row->action_taken_date;
            $updateData['action_taken_approved_date'] = $row->action_taken_approved_date;
            $updateData['action_taken_approved_remark'] = $row->action_taken_approved_remark;
            $updateData['action_taken_approved_user_id'] = $row->action_taken_approved_user_id;
            $updateData['inspection_summary_id'] = $row->inspection_summary_id;


            if (!empty($updateData)) {
                $this->db->where('action_taken_summary_id', $row->action_taken_summary_id)
                    ->update('tbl_project_inspection_reports', $updateData);
            }
        }
    }
}
