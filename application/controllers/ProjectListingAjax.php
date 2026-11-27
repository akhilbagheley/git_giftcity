<?php


defined('BASEPATH') or exit('Not direct script access allowed');

class  ProjectListingAjax extends MY_Controller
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

public function ajaxGetManpowerData()
{
    $project_id = $this->input->post('project_id');
	$data['manpower_list'] =  $this->CommonMdl->getResult('tbl_project_manpower_machinery' ,'*',['project_id' => $project_id], array('col_name' => 'id', 'order' => 'asc'));
    $this->load->view('project-list-ajax/ajax_manpower_modal_view', $data); // This view returns HTML
}


public function ajaxGetNocDetails()
{
    $project_id = $this->input->post('project_id');
    $status     = $this->input->post('status'); // 0, 1, 'all'
 
    if (!$project_id) {
        show_error('Project ID is required');
    }

    $this->db->select('p.*, t.noc_type_name');
    $this->db->from('tbl_project_noc p');
    $this->db->join('tbl_noc_type t', 'p.noc_type = t.id', 'left');
    $this->db->where('p.project_id', $project_id);

    if ($status !== 'all') {
        $this->db->where('p.noc_status', $status);
    }

    $this->db->order_by('p.id', 'asc');
    $query = $this->db->get();
    $data['noc_list'] = $query->result();

    $this->load->view('project-list-ajax/ajax_noc_detail_view', $data);

}

public function ajaxGetProjectRemarks()
{
    $project_id = $this->input->post('project_id');

    $this->db->select('r.project_remark, r.created_date, u.user_full_name');
    $this->db->from('tbl_project_remark r');
    $this->db->join('tbl_user u', 'u.user_id = r.created_by', 'left');
    $this->db->where('r.fk_project_id', $project_id);
    $this->db->order_by('r.created_date', 'DESC');
    $query = $this->db->get();
    $remarks = $query->result();

    // Load view for remarks table
    $data['remarks'] = $remarks;
    $this->load->view('project-list-ajax/ajax_remarks_table', $data);
}


public function ajaxGetProjectPhotos(){
    $this->load->helper('project_plan_helper');
    $project_id = $this->input->post('project_id');
      $projectData = $this->CommonMdl->getRow('tbl_project', '*', array('project_id' =>  $project_id));
       if(!empty($projectData)){

            //  $conArray = array('department_id' => array($projectData->project_department_id));
            // $getProgressDetails = projectPhysicalProgressNew($project_id, $conArray);
             $conArray = array('department_id' => array($projectData->project_department_id));
            $projectProgressResult = projectPhysicalProgressNew($project_id,$conArray);

            if(!empty($projectProgressResult)){
                $projectData->project_start_date = $projectProgressResult[0]['project_start_date'];
                $projectData->project_completion_date= $projectProgressResult[0]['project_completion_date'];
            }else{
                $projectData->project_start_date='';
                $projectData->project_completion_date='';
            }

           
            
            $actualProgress   = isset($projectProgressResult[0]['actualProgress']) ? $projectProgressResult[0]['actualProgress'] : 0.00;
            $expectedProgress = isset($projectProgressResult[0]['requiredPercentage']) ? $projectProgressResult[0]['requiredPercentage'] : 0.00;

            $actualEndDate = !empty($projectProgressResult[0]['end'])?date('Y-m-d', $projectProgressResult[0]['end']/1000)  : '';

            $calculateEndDateWithDelay = !empty($projectProgressResult[0]['expectedEndDateValue']) 
                ? date('Y-m-d', strtotime($projectProgressResult[0]['expectedEndDateValue'])) 
                :  $actualEndDate;
        
            $NumberOfDayDelay = getDaysBetween2Dates($actualEndDate,$calculateEndDateWithDelay);

            $result['actualProgress'] =  $actualProgress;
            $result['expectedProgress'] =  $expectedProgress;
            

            if(!empty($projectProgressResult) && count($projectProgressResult[0])){
                $projectData->actualProgress =$projectProgressResult[0]['actualProgress'];
                $projectData->requiredPercentage =$projectProgressResult[0]['requiredPercentage'];
            }else{
                $projectData->actualProgress =0;
                $projectData->requiredPercentage =0;
            }
           
        }
       
        $data['projectDetails'] = $projectData;
     
            
   


    $data['combined_media'] = get_project_combined_media($project_id);
    $this->load->view('project-list-ajax/ajax_photo_modal_view', $data);
}


public function ajaxGetProjectDesignDrawing()
{
    $project_id = $this->input->post('project_id');
    $dd_status = $this->input->post('ddStatus');

    $statusMap = [
        'Submitted' => 1,
        'Approval Pending' => 2,
        'Approved' => 3,
        'Rejected' => 4
    ];


    $this->db->select('*');
    $this->db->from('tbl_project_design_drawing r');
     if ($dd_status === 'Not Updated') {
        $this->db->where('r.design_drawing_status', 0);
        $this->db->or_where('r.design_drawing_status', '');
    } elseif (isset($statusMap[$dd_status])) {
        // Match numeric status
        $this->db->where('r.design_drawing_status', $statusMap[$dd_status]);
    }
    $this->db->where('r.project_id', $project_id);
    $this->db->order_by('r.created_on', 'DESC');
    $query = $this->db->get();
    $projectDesignDrawing = $query->result();

    // Load view for remarks table
    $data['projectDesignDrawing'] = $projectDesignDrawing;
    $this->load->view('project-list-ajax/ajax_design_drawing_table', $data);
}



public function ajaxGetInspectionDetails()
{
    $project_id = $this->input->post('project_id');
    $status = $this->input->post('status');

    $this->db->select('p.project_title, u.user_full_name, a.start_date as allotted_date, r.inspection_date as completed_date, r.report_file');
    $this->db->from('tbl_project_inspection_allotments a');
    $this->db->join('tbl_project_inspection_reports r', 'a.id = r.inspection_allotments_id', 'left');
    $this->db->join('tbl_project p', 'a.project_id = p.project_id', 'left');
    $this->db->join('tbl_user u', 'a.officer_id = u.user_id', 'left');
    $this->db->where('a.project_id', $project_id);

    if($status == 1){ // Completed
        $this->db->where('r.inspection_status', 1);
    } else if($status == 2){ // Pending
        $this->db->where('r.inspection_status', 2);
    }
    $query = $this->db->get();
    $data['listData'] = $query->result();
   
    $this->load->view('project-list-ajax/ajax_inspection_detail_view', $data);

}


public function ajaxGetLaDetails()
{
    $project_id = $this->input->post('project_id');
 
    if (!$project_id) {
        show_error('Project ID is required');
    }

    $this->db->select('tbl_project_la_entity_affected.*, tbl_la_entity_affected.name as la_type_name');
    $this->db->from('tbl_project_la_entity_affected ');
    $this->db->join('tbl_la_entity_affected', 'tbl_la_entity_affected.id = tbl_project_la_entity_affected.la_entity_affected_type', 'left');
    $this->db->where('tbl_project_la_entity_affected.project_id', $project_id);

    $this->db->order_by('tbl_project_la_entity_affected.id', 'asc');
    $query = $this->db->get();
    $data['la_details_list'] = $query->result();

    $this->load->view('project-list-ajax/ajax_la_detail_view', $data);

}




}