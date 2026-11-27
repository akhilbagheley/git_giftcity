<?php

use Mpdf\Tag\Em;

defined('BASEPATH') or exit('No direct script access allowed');

class AgencyOfficersInspection extends MY_Controller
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


     public function index()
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
        $this->load->view('agency-officers-inspection/index', $data);
    }



      public function socausenoticelist()
    {
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi = '';
        //==================Apply Search Filter ==========================
        if (!empty($department_id)) {
            $whereCondi .= " AND (tbl_project.project_department_id = $department_id OR tbl_project.executing_agency_id = $department_id)";
        }
        if ($this->session->userdata('cv_user_id') != 1) {
            $whereCondi .= " AND (tbl_agency_officer_inspection.created_by = " . $userId . " OR tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = " . $userId . " AND allowed_status = 1))";
        }

         $whereCondi .= " AND tbl_agency_officer_inspection.is_deleted = 0";



        $sqlUserProject = "SELECT tbl_agency_officer_inspection.*,tbl_inspection_type.label as inspection_type_name,tbl_project.         project_title
                          FROM tbl_agency_officer_inspection 
                          JOIN tbl_project on tbl_project.project_id = tbl_agency_officer_inspection.project_id
                          JOIN tbl_inspection_type on tbl_inspection_type.id = tbl_agency_officer_inspection.inspection_type

            			   WHERE  1  $whereCondi
						  ORDER BY tbl_agency_officer_inspection.inspection_date DESC";
        $data['listData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
        $data['pmuOfficerInspectionEdit'] = 'Yes';
        //print_data($data);die;
        return  $this->load->view('agency-officers-inspection/agency-officers-inspection-list', $data);
    }


      public function addnewinspection($encoded_id = null)
     {
        $userId = $this->session->userdata('cv_user_id');
        $inspection_id = $encoded_id ? decrypt($encoded_id) : null;
        $whereCondi = '';
        
         $sqlscnCategory = "SELECT * FROM tbl_inspection_type where status=1";
         $data['inspectionType'] = $this->CommonMdl->rawQueryObj($sqlscnCategory);

         $sqlscnCategory = "SELECT id,scn_category FROM tbl_scn_categories where status=1";
         $data['scn_categories'] = $this->CommonMdl->rawQueryObj($sqlscnCategory);


        $data['department_agencies'] =  $this->CommonMdl->getResult('tbl_agency', '*', array(), array('col_name' => 'agency_name', 'order' => 'asc'));


        if($inspection_id){
        // MAIN DATA
            $data['inspection_data'] = $this->db->where('id', $inspection_id)->get('tbl_agency_officer_inspection')->row();
            // OBSERVATIONS
            $data['observations'] = $this->db->where('inspection_id', $inspection_id)->get('tbl_agency_officer_inspection_observation')->result();
            $data['inspection_photo'] = $this->db->where('inspection_id', $inspection_id)->get('tbl_agency_officer_inspection_photo')->result();

        } else {
            $data['inspection_data'] = null;
        }


        return  $this->load->view('agency-officers-inspection/add-new-agency-officers-inspection', $data);
    }

    public function SaveEditsocausenotice()
        {
                $userId = $this->session->userdata('cv_user_id');
                $inspection_id = $this->input->post('inspection_id'); // For Edit
                $data = array();
                // Add fields only if not empty


                if($this->input->post('inspection_type') != ''){
                    $data['inspection_type'] = $this->input->post('inspection_type');
                }
                if($this->input->post('inspection_by') != ''){
                    $data['inspection_by'] = $this->input->post('inspection_by');
                }
               
                if($this->input->post('agency_id') != ''){
                    $data['agency_id'] = $this->input->post('agency_id');
                }
                if($this->input->post('project_id') != ''){
                    $data['project_id'] = $this->input->post('project_id');
                }
                if($this->input->post('inspection_date') != ''){
                    $data['inspection_date'] = $this->input->post('inspection_date');
                }

              
                
                 // === Common Report File Upload ===
                    if (!empty($_FILES['inspection_report']['name'])) {
                        $this->upload->initialize(set_upload_options(INSPECTION_DOCUMENT));
                        if ($this->upload->do_upload('inspection_report')) {
                            $uploadData = $this->upload->data();
                            $data['inspection_report'] = $uploadData['file_name'];
                        }
                    }

               if($inspection_id){ // Update
                    $data['updated_on'] = date('Y-m-d H:i:s');
                    $data['updated_by'] = $userId;
                    $this->db->where('id',$inspection_id);
                    $result = $this->db->update('tbl_agency_officer_inspection',$data);
                    $message = $result ? 'Inspection updated successfully!' : 'Failed to update Inspection.';
                } else { // Insert
                    $data['created_by'] = $userId;
                    $data['created_on'] = date('Y-m-d H:i:s');
                    $data['created_by'] = $userId;
                    $result = $this->db->insert('tbl_agency_officer_inspection',$data);
                    $inspection_id = $this->db->insert_id();
                    $message = $result ? 'Inspection saved successfully!' : 'Failed to save Inspection.';
                }



                 // ===== Save OBSERVATIONS =====
                    if (!empty($this->input->post('inspection_observation')) && $inspection_id) {
                        // (Optional) edit mode me purana delete
                        if ($inspection_id) {
                            $this->db->where('inspection_id', $inspection_id)->delete('tbl_agency_officer_inspection_observation');
                        }

                        foreach ($this->input->post('inspection_observation') as $obs) {
                            if (trim($obs) != '') {
                                $this->db->insert('tbl_agency_officer_inspection_observation',
                                    [
                                        'inspection_id' => $inspection_id,
                                        'observation'   => $obs,
                                        'created_on'    => date('Y-m-d H:i:s')
                                    ]
                                );
                            }
                        }
                    }

                    // ===== Save PHOTOS (Multiple) =====
                    if (!empty($_FILES['inspection_photo']['name'][0]) && $inspection_id) {
                        $files = $_FILES['inspection_photo'];
                        foreach ($files['name'] as $key => $value) {

                            $_FILES['photo']['name']     = $files['name'][$key];
                            $_FILES['photo']['type']     = $files['type'][$key];
                            $_FILES['photo']['tmp_name'] = $files['tmp_name'][$key];
                            $_FILES['photo']['error']    = $files['error'][$key];
                            $_FILES['photo']['size']     = $files['size'][$key];
                            $this->upload->initialize(set_upload_options(INSPECTION_DOCUMENT));

                            if ($this->upload->do_upload('photo')) {
                                $uploadData = $this->upload->data();

                                $this->db->insert(
                                    'tbl_agency_officer_inspection_photo',
                                    [
                                        'inspection_id' => $inspection_id,
                                        'photo_path'    => $uploadData['file_name'],
                                        'created_on'    => date('Y-m-d H:i:s')
                                    ]
                                );
                            }
                        }
                    }

                if($result){
                    echo json_encode(['status'=>'success','message'=>$message]);
                } else {
                    echo json_encode(['status'=>'error','message'=>$message]);
                }

            
        }






    public function filter_assigned_projects()
        {
            $userId = $this->session->userdata('cv_user_id');
            $agencyId = $this->input->post('agency_id');
            $allotmentDate = $this->input->post('allotment_date');
            $selected_project = $this->input->post('selected_project');

            $whereCondi = ' AND (tp.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND allowed_status = 1) )';
            $whereCondi .= " AND tp.project_status = 1 AND tp.is_deleted = 0";
          
            if(!empty($agencyId)){
                 $whereCondi .= " AND (tp.project_department_id = $agencyId OR tp.executing_agency_id = $agencyId)";
            }

           
            $sql = "SELECT tp.*
                       
                    FROM tbl_project tp 
                    WHERE 1 $whereCondi
                    GROUP BY tp.project_id
                    ORDER BY tp.project_title DESC
                   ";

               $AssignedProjectData = $this->CommonMdl->rawQueryObj($sql);

                // Directly generate <option> HTML
                $options = '<option value="">Select Project</option>';
                if(!empty($AssignedProjectData)){
                    foreach($AssignedProjectData as $project){
                        $selected = ($selected_project == $project->project_id) ? 'selected' : '';
                        $options .= '<option value="'.$project->project_id.'" '.$selected.'>'. $project->project_title.'</option>';
                    }
                }

                echo $options; // Send back to AJAX
        }



      public function getAgencyOfficerInspectionPhotos()
        {
            $id = $this->input->post('id');

            $data['photos'] = get_agency_0fficer_inspection_photos($id);

            // JSON nahi, sirf HTML return
            $this->load->view('agency-officers-inspection/photo_modal_view', $data);
        }


        public function getInspectionObservation()
            {
                if (!$this->input->is_ajax_request()) {
                    show_404();
                }

                $inspection_id = $this->input->post('inspection_id');

                $data['observations'] = $this->db
                    ->where('inspection_id', $inspection_id)
                    ->order_by('created_on', 'DESC')
                    ->get('tbl_agency_officer_inspection_observation')
                    ->result();

                $this->load->view('agency-officers-inspection/inspection_observation_view', $data);
            }


        public function deleteInspectionReport()
        {
             if ($this->input->is_ajax_request()) {
                    $id = $this->input->post('id', true);
                    if (!empty($id)) {
                        $sql = "UPDATE tbl_agency_officer_inspection  SET is_deleted = 1   WHERE id = ?";
                        $updated = $this->db->query($sql, array($id));
                        if ($updated) {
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



}