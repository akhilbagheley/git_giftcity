<?php

use Mpdf\Tag\Em;

defined('BASEPATH') or exit('No direct script access allowed');

class SoCauseNotice extends MY_Controller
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
        $this->load->view('so-cause-notice/index', $data);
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
            $whereCondi .= " AND (tbl_scn.scn_created_by = " . $userId . " OR tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = " . $userId . " AND allowed_status = 1))";
        }

       
        $sqlCount = "SELECT  COUNT(*) AS total_scn, 
        SUM(CASE WHEN scn_response_status = 1 THEN 1 ELSE 0 END) AS completed_scn,
        SUM(CASE WHEN scn_close_status = 1 THEN 1 ELSE 0 END) AS scn_closer_count
        FROM tbl_scn
        JOIN tbl_project on tbl_project.project_id = tbl_scn.project_id
        WHERE 1 $whereCondi";

       $data['countData'] = $this->CommonMdl->SinglerawQueryObj($sqlCount);


        $sqlUserProject = "SELECT tbl_scn.*,tbl_scn_categories.scn_category,tbl_project.project_title,tbl_user.user_full_name as scn_created_officer_name,
                            tbl_user.agency_id as scn_created_officer_agency,tbl_user.user_designation as scn_created_officer_designation,
                            CONCAT(inspection_user.user_full_name, ' - ', inspection_user.user_designation) AS inspection_user_details,
                            CONCAT(scn_response_user.user_full_name, ' - ', scn_response_user.user_designation) AS scn_response_user_details

                          FROM tbl_scn 
                          JOIN tbl_project on tbl_project.project_id = tbl_scn.project_id
                          JOIN tbl_user on tbl_user.user_id = tbl_scn.scn_created_by
                          JOIN tbl_scn_categories on tbl_scn_categories.id = tbl_scn.scn_category_id
                          LEFT JOIN tbl_user AS inspection_user ON inspection_user.user_id = tbl_scn.user_id
                          LEFT JOIN tbl_user AS scn_response_user ON scn_response_user.user_id = tbl_scn.scn_response_updated_by

            			   WHERE  1  $whereCondi
						  ORDER BY tbl_scn.id DESC";
        $data['listData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
        //print_data($data);die;
        return  $this->load->view('so-cause-notice/so-cause-notice-list', $data);
    }


      public function addnewsocausenoticelist($encoded_id = null)
     {
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi = '';
        
         $sqlscnCategory = "SELECT id,scn_category FROM tbl_scn_categories where status=1";
         $data['scn_categories'] = $this->CommonMdl->rawQueryObj($sqlscnCategory);

        $data['department_agencies'] =  $this->CommonMdl->getResult('tbl_agency', '*', array(), array('col_name' => 'agency_name', 'order' => 'asc'));

        $sql = "SELECT CONCAT(
                DATE_FORMAT(pia.start_date, '%d-%m-%Y'),
                ' - ',
                DATE_FORMAT(pia.end_date, '%d-%m-%Y') ) AS inspection_period 
                FROM tbl_project_inspection_allotments pia
                WHERE pia.start_date != '0000-00-00'
                GROUP BY pia.start_date, pia.end_date
                ORDER BY pia.start_date DESC";

        $data['InspectionDateData'] = $this->CommonMdl->rawQueryObj($sql);


        if($encoded_id){
            $scn_id = decrypt($encoded_id); // decode ID
             $sqlSCN = "SELECT * FROM tbl_scn WHERE id=$scn_id";
            $data['scn_data']= $this->CommonMdl->SinglerawQueryObj($sqlSCN);
        } else {
            $data['scn_data'] = null;
        }


        return  $this->load->view('so-cause-notice/add-new-so-cause-notice', $data);
    }

    public function SaveEditsocausenotice()
        {
                $userId = $this->session->userdata('cv_user_id');
                $scn_id = $this->input->post('scn_id'); // For Edit
                $data = array();
                // Add fields only if not empty
                if($this->input->post('scn_category_id') != ''){
                    $data['scn_category_id'] = $this->input->post('scn_category_id');
                }
                if($this->input->post('allotment_date') != '') {
                    $allotment_date = $this->input->post('allotment_date'); // "2025-09-25 - 2025-09-25"
                    $dates = explode(' - ', $allotment_date); // array with 2 values

                    if(count($dates) == 2) {
                        $data['allotment_start_date'] = $dates[0];
                        $data['allotment_end_date']   = $dates[1];
                    } 
                }
                if($this->input->post('agency_id') != ''){
                    $data['agency_id'] = $this->input->post('agency_id');
                }
                if($this->input->post('project_id') != ''){
                    $data['project_id'] = $this->input->post('project_id');
                }
                if($this->input->post('scn_release_date') != ''){
                    $data['scn_release_date'] = $this->input->post('scn_release_date');
                }
                if($this->input->post('subject') != ''){
                    $data['subject'] = $this->input->post('subject');
                }
                if($this->input->post('scn_remark') != ''){
                    $data['scn_remark'] = $this->input->post('scn_remark');
                }
                if($this->input->post('inspection_user_id') != ''){
                    $data['user_id'] = $this->input->post('inspection_user_id');
                }

                 // === Common Report File Upload ===
                    if (!empty($_FILES['scn_document']['name'])) {
                        $this->upload->initialize(set_upload_options(INSPECTION_DOCUMENT));
                        if ($this->upload->do_upload('scn_document')) {
                            $uploadData = $this->upload->data();
                            $data['scn_document'] = $uploadData['file_name'];
                        }
                    }

               if($scn_id){ // Update
                    $data['updated_at'] = date('Y-m-d H:i:s');
                    $data['updated_by'] = $userId;
                    $this->db->where('id',$scn_id);
                    $result = $this->db->update('tbl_scn',$data);
                    $message = $result ? 'SCN updated successfully!' : 'Failed to update SCN.';
                } else { // Insert
                    $data['scn_created_by'] = $userId;
                    $data['scn_status'] = 1;
                    $data['created_at'] = date('Y-m-d H:i:s');
                    $data['created_by'] = $userId;
                    $result = $this->db->insert('tbl_scn',$data);
                    $message = $result ? 'SCN saved successfully!' : 'Failed to save SCN.';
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
          //  $whereCondi .= " AND tp.project_status = 1 AND tp.is_deleted = 0";
            $whereCondi .= " AND tbl_project_inspection_allotments.is_deleted = 0";

            if(!empty($agencyId)){
                 $whereCondi .= " AND (tp.project_department_id = $agencyId OR tp.executing_agency_id = $agencyId)";
            }

            if(!empty($allotmentDate)){
                $dates = explode(' - ', $allotmentDate);
                    if (count($dates) == 2) {
                    // Convert dd-mm-yyyy to yyyy-mm-dd
                    $startDate = date('Y-m-d', strtotime($dates[0]));
                    $endDate   = date('Y-m-d', strtotime($dates[1]));

                    $whereCondi .= " AND tbl_project_inspection_allotments.start_date = '".$startDate."'
                                    AND tbl_project_inspection_allotments.end_date = '".$endDate."'";
                    }
            }

            $sql = "SELECT tbl_project_inspection_allotments.*,
                        tp.project_title,
                        tbl_user.user_full_name as officer_name,
                        tbl_user.agency_id as officer_agency,
                        tbl_user.user_designation as officer_designation
                    FROM tbl_project_inspection_allotments 
                    JOIN tbl_project tp on tp.project_id = tbl_project_inspection_allotments.project_id
                    JOIN tbl_user on tbl_user.user_id = tbl_project_inspection_allotments.officer_id
                    WHERE 1 $whereCondi
                    GROUP BY tp.project_id
                    ORDER BY tbl_project_inspection_allotments.id DESC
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

      public function GetInspectionUserByDate()
        {
            $whereCondi = "";
            $allotment_date = $this->input->post('allotment_date');
            $project_id = $this->input->post('project_id');
            $selected_inspection_user = $this->input->post('selected_inspection_user');
              if(!empty($allotment_date)){
                $dates = explode(' - ', $allotment_date);
                $startDate = date("Y-m-d", strtotime($dates[0]));
                $endDate   = date("Y-m-d", strtotime($dates[1]));
                $whereCondi .= " AND tbl_project_inspection_allotments.start_date = '".$startDate."' AND tbl_project_inspection_allotments.end_date = '".$endDate."'";
              }
              if(!empty($project_id)){
                $whereCondi .= " AND tbl_project_inspection_allotments.project_id = '".$project_id."' ";
              }
             // echo $whereCondi;die;

               $sql = "SELECT tbl_project_inspection_allotments.*, CONCAT(tbl_user.user_full_name, ' (', tbl_user.user_designation, ')')  AS officer_details
                    FROM tbl_project_inspection_allotments 
                    JOIN tbl_user on tbl_user.user_id = tbl_project_inspection_allotments.officer_id
                    WHERE 1 $whereCondi
                    ORDER BY tbl_project_inspection_allotments.id DESC
                   ";

               $InspectionUser = $this->CommonMdl->rawQueryObj($sql);

                // Directly generate <option> HTML
                $options = '<option value="">Select Inspection Users</option>';
                if(!empty($InspectionUser)){
                    foreach($InspectionUser as $userData){
                        $selected = ($selected_inspection_user == $userData->officer_id) ? 'selected' : '';
                        $options .= '<option value="'.$userData->officer_id.'" '.$selected.'>'. $userData->officer_details.'</option>';
                    }
                }

                echo $options; // Send back to AJAX
        }


public function UpdateScnResponse()
{
    $userId = $this->session->userdata('cv_user_id');
    $scn_id = $this->input->post('scn_id');
    $response_date = $this->input->post('scn_response_date');
    $response_remark = $this->input->post('scn_response_remark');


     // Prepare data to update
    $updateData = [
        'scn_response_status' => 1,
        'scn_response_updated_by' =>  $userId,
        'scn_response_date' => $response_date,
        'scn_response_remark' => $response_remark,
        'updated_at' => date('Y-m-d H:i:s'),
        'updated_by' => $userId
    ];

    // File upload
    $file_name = '';
    
     // === Common Report File Upload ===
        if (!empty($_FILES['scn_response_document']['name'])) {
            $this->upload->initialize(set_upload_options(INSPECTION_DOCUMENT));
            if ($this->upload->do_upload('scn_response_document')) {
                $uploadData = $this->upload->data();
                $updateData['scn_response_document'] = $uploadData['file_name'];
            } else {
                echo json_encode(['status'=>'error','message'=>$this->upload->display_errors()]);
                return;
           }
        }

    // Update tbl_scn

    $this->db->where('id', $scn_id);
    $updated = $this->db->update('tbl_scn', $updateData);

    if($updated){
        echo json_encode(['status'=>'success','message'=>'SCN Response updated successfully.']);
    } else {
        echo json_encode(['status'=>'error','message'=>'Failed to update SCN Response.']);
    }
}





function scncloserform(){
      
      $userId = $this->session->userdata('cv_user_id');
      $scn_id = $this->input->post('scn_id');
      $whereCondi = '';
        //==================Apply Search Filter ==========================
       
        if ($this->session->userdata('cv_user_id') != 1) {
            $whereCondi .= " AND (tbl_scn.scn_created_by = " . $userId . " OR tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = " . $userId . " AND allowed_status = 1))";
        }

         $whereCondi .= " AND tbl_scn.id = $scn_id";

       
        $sqlCount = "SELECT tbl_scn.*,tbl_scn_categories.scn_category,tbl_project.project_title,tbl_user.user_full_name as scn_created_officer_name,
                            tbl_user.agency_id as scn_created_officer_agency,tbl_user.user_designation as scn_created_officer_designation,
                            CONCAT(inspection_user.user_full_name, ' - ', inspection_user.user_designation) AS inspection_user_details,
                            CONCAT(scn_response_user.user_full_name, ' - ', scn_response_user.user_designation) AS scn_response_user_details

                          FROM tbl_scn 
                          JOIN tbl_project on tbl_project.project_id = tbl_scn.project_id
                          JOIN tbl_user on tbl_user.user_id = tbl_scn.scn_created_by
                          JOIN tbl_scn_categories on tbl_scn_categories.id = tbl_scn.scn_category_id
                          LEFT JOIN tbl_user AS inspection_user ON inspection_user.user_id = tbl_scn.user_id
                          LEFT JOIN tbl_user AS scn_response_user ON scn_response_user.user_id = tbl_scn.scn_response_updated_by
        WHERE 1 $whereCondi";

      $data['scnInfo'] = $this->CommonMdl->SinglerawQueryObj($sqlCount);

       return  $this->load->view('so-cause-notice/scn-closer', $data);



}

public function ScnColserSave(){

        $userId = $this->session->userdata('cv_user_id');
        $scn_id = $this->input->post('scn_id');
        $closed_date = $this->input->post('closed_date');
        $closed_by = $this->input->post('closed_by');
        $scn_close_remark = $this->input->post('scn_close_remark');


        // Prepare data to update
        $updateData = [
            'scn_close_status' => 1,
            'closed_date' => $closed_date,
            'closed_by' => $closed_by,
            'scn_close_remark' => $scn_close_remark,
            'scn_closed_updated_at' => date('Y-m-d H:i:s'),
            'scn_closed_updated_by' => $userId
        ];

        // File upload
        $file_name = '';
        
        // === Common Report File Upload ===
            if (!empty($_FILES['upload_signed_document']['name'])) {
                $this->upload->initialize(set_upload_options(INSPECTION_DOCUMENT));
                if ($this->upload->do_upload('upload_signed_document')) {
                    $uploadData = $this->upload->data();
                    $updateData['upload_signed_document'] = $uploadData['file_name'];
                } else {
                    echo json_encode(['status'=>'error','message'=>$this->upload->display_errors()]);
                    return;
            }
            }

        // Update tbl_scn

        $this->db->where('id', $scn_id);
        $updated = $this->db->update('tbl_scn', $updateData);

        if($updated){
            echo json_encode(['status'=>'success','message'=>'SCN Response updated successfully.']);
        } else {
            echo json_encode(['status'=>'error','message'=>'Failed to update SCN Response.']);
        }

}






}