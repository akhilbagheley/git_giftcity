<?php

use Mpdf\Tag\Em;

defined('BASEPATH') or exit('No direct script access allowed');

class ProjectInspectionReview extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }
        isUserLoggedIn();
        $this->load->model('CustomMdl');
        $this->load->helper('inspection');
    }

    // Add Allotment Form
    public function index()
    {
        $whereCondi = '';
        $userId = $this->session->userdata('cv_user_id');
        $user_agency_Id = $this->session->userdata('cv_agency_id');
        $data['departentList'] = $this->CommonMdl->rawQueryObj("SELECT a.agency_id, a.agency_name	FROM tbl_agency a
                                    WHERE a.agency_status = 1 AND a.agency_role_id = 4
                                    AND (	a.agency_id IN (SELECT project_department_id FROM tbl_project)
                                            OR 
                                            a.agency_id IN (SELECT executing_agency_id FROM tbl_project)
                                        )
                                    ORDER BY a.agency_name ASC
                                ");
         $data['district_list'] = $this->CommonMdl->getProjectDistrictList();

         $data['project_list'] = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));

      
        $this->load->view('project-inspection-review/index', $data);
    }


      public function indexListLoadAjax(){
        
        $whereCondi = '';
        $userId = $this->session->userdata('cv_user_id');
        $user_agency_Id = $this->session->userdata('cv_agency_id');
        // $department_id  = $this->input->post('department_id');
        // $project_districts_id  = $this->input->post('project_districts_id');
        $department_id = ($this->input->post('department_id') != '0') ? $this->input->post('department_id') : '';
        $project_districts_id = ($this->input->post('project_districts_id') != '0') ? $this->input->post('project_districts_id') : '';
        $whereCondi = ' AND tbl_project.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . '  AND allowed_status = 1) ';

		if (!empty($department_id)) {
			$whereCondi .= " AND (tbl_project.project_department_id = $department_id OR tbl_project.executing_agency_id  = $department_id)";
		}

        if (isset($project_districts_id) && $project_districts_id != '') {
			$whereCondi .= " AND tbl_project.project_districts_id = '$project_districts_id'";
		}

        

                
        /*  Project ID Filter */
        if (!empty($project_ids) && is_array($project_ids)) {
            $project_ids = array_map('intval', $project_ids);
            $whereCondi .= " AND tbl_project.project_id IN (" . implode(',', $project_ids) . ")";
        }

        $whereCondi .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0";

         $sql = "SELECT   COUNT(`tbl_inspection_summary`.`id`) AS `total_inspections`,`tbl_project`.*
        FROM   tbl_inspection_summary
        LEFT JOIN 
            `tbl_project` ON `tbl_project`.`project_id` = `tbl_inspection_summary`.`project_id`
        WHERE 
            1 $whereCondi
        GROUP BY 
            `tbl_project`.`project_id`
        ORDER BY 
            `tbl_project`.`project_title` ASC";
        $dataList= $this->CommonMdl->rawQueryObj($sql);
       
        $data['dataList']= $dataList; 
       $this->load->view('project-inspection-review/indexListLoadAjax', $data);
    }



      public function ProjectDetailsAjax()
    {
       
        $dataArrayForReview=array();
        $whereCondi = '';
        $userId = $this->session->userdata('cv_user_id');
        $user_agency_Id = $this->session->userdata('cv_agency_id');
        $ProjectId  = $this->input->post('project_id');
        $department_id = $this->input->post('department_id') ?? [];
        $is_critical = $this->input->post('is_critical');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $project_category_id = $this->input->post('project_category_id');


        if ($start_date != '') {
            $start_date = date('Y-m-d', strtotime($start_date));
        }
        if ($end_date != '') {
            $end_date = date('Y-m-d', strtotime($end_date));
        }

      
         $project = $this->CommonMdl->getRow('tbl_project', '*', ['project_type' => 'cv', 'project_id' => $ProjectId]);

         
         $conArray = array('department_id' => array($project->project_department_id));
        $getProgressDetails = projectPhysicalProgressNew($ProjectId, $conArray);


        if(!empty($getProgressDetails)){
            $expectedEndDateValue = $getProgressDetails[0]['expectedEndDateValue'];
        }else{
            $expectedEndDateValue = '';
        }

        $data['currentProjectData'] =  $getProgressDetails;

        if(!empty($getProgressDetails)){
            $project->project_start_date = $getProgressDetails[0]['project_start_date'];
            $project->project_completion_date= $getProgressDetails[0]['project_completion_date'];
        }else{
            $project->project_start_date='';
            $project->project_completion_date='';
        }
           
         
        $data['proDetails']=$project;
   
         $actualProgress   = isset($getProgressDetails[0]['actualProgress']) ? $getProgressDetails[0]['actualProgress'] : 0.00;
         $expectedProgress = isset($getProgressDetails[0]['requiredPercentage']) ? $getProgressDetails[0]['requiredPercentage'] : 0.00;

         $actualEndDate = !empty($getProgressDetails[0]['end'])?date('Y-m-d', $getProgressDetails[0]['end']/1000)  : '';

         $calculateEndDateWithDelay = !empty($getProgressDetails[0]['expectedEndDateValue']) 
            ? date('Y-m-d', strtotime($getProgressDetails[0]['expectedEndDateValue'])) 
            :  $actualEndDate;
       
         $NumberOfDayDelay = getDaysBetween2Dates($actualEndDate,$calculateEndDateWithDelay);

         $data['actualProgressText'] =  $actualProgress;
         $data['expectedProgressText'] =  $expectedProgress;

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
            			   WHERE  tbl_scn.project_id = $ProjectId
						  ORDER BY tbl_scn.id DESC";
         $showCauseNotice = $this->CommonMdl->rawQueryObj($sqlUserProject);

       

            $scn_release_count = 0;
            $scn_response_count = 0;
            $scn_close_status_count = 0;

            if (!empty($showCauseNotice)) {
                foreach ($showCauseNotice as $showCauseNoticeData) {

                    if ($showCauseNoticeData->scn_status == 1) {
                        $scn_release_count++;   // Release count
                    }

                     if ($showCauseNoticeData->scn_close_status == 1) {
                        $scn_close_status_count++;   // Release count
                    }

                    if ($showCauseNoticeData->scn_response_status == '' or $showCauseNoticeData->scn_response_status == '') {
                        $scn_response_count++;  // Response count
                    }
                }
            }

            // अब इन counts को view में भेज दो
            $data['scn_release_count'] = $scn_release_count;
            $data['scn_response_count'] = $scn_response_count;
            $data['scn_close_status_count'] = $scn_close_status_count;
            $data['showCauseNotice'] =  $showCauseNotice;
            $data['inspectionSummaryData'] = getProjectATRSummaryData($ProjectId);
            $data['projectFundSummaryData'] = getProjectFundSummary($ProjectId);

             
            
            $sql = "SELECT pa.project_id,pa.start_date,pa.end_date,pa.inspection_summary_id,tbl_project.project_title,  
                    tbl_project.project_department_id,
                    tbl_project.executing_agency_id,
                    pir.id as inspection_report_id,
                    ias.created_by as action_taken_user_id,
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
                JOIN tbl_project tbl_project ON tbl_project.project_id = pa.project_id
                LEFT JOIN tbl_inspection_action_taken_summery ias ON ias.inspection_summary_id = tis.id AND ias.project_id =  pa.project_id
                LEFT JOIN tbl_project_inspection_reports pir ON pir.inspection_allotments_id = pa.id 
                JOIN tbl_user on tbl_user.user_id = pa.officer_id
                LEFT JOIN tbl_user au   ON au.user_id = ias.created_by
                LEFT JOIN tbl_user aua   ON aua.user_id = pir.action_taken_approved_user_id
                LEFT JOIN tbl_agency AS agency_inspection  ON agency_inspection.agency_id = tbl_user.agency_id
                WHERE pa.is_deleted = 0  AND pa.start_date < CURDATE()  AND pa.project_id = $ProjectId
                GROUP BY pa.project_id, pa.start_date, pa.end_date
                ORDER BY pa.start_date DESC
            ";
           
            $query = $this->db->query($sql);

            // Get result
            $result = $query->result(); 
           
            $data['InspectionAllotmentactionTaken'] = $result;

         $data['projectData'] = $project;
      

      //  $this->output->enable_profiler(TRUE);
        $this->load->view('project-inspection-review/project-inspection-pip', $data);
    }

   

    


}
