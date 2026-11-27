<?php

use Mpdf\Tag\Em;

defined('BASEPATH') or exit('No direct script access allowed');

class ATRDashboard extends MY_Controller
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

        $sqlForInspectionDate = " SELECT pia.start_date FROM tbl_project_inspection_allotments pia where pia.start_date !='0000-00-00' GROUP BY pia.start_date";
        $data['InspectionDateData'] = $this->CommonMdl->rawQueryObj($sqlForInspectionDate);
        //  $data['project_data'] =  $this->CommonMdl->getResult('tbl_project', 'project_id,project_title', array('project_status' =>1,'is_deleted'=>0));
       return $this->load->view('atr-dashboard/index', $data);
    }



      public function indexAjaxGraph()
    {
       
        $userId = $this->session->userdata('cv_user_id');
        $user_agency_Id = $this->session->userdata('cv_agency_id');
        $department_id = $this->input->post('department_id');
        $project_id = $this->input->post('project_id');
        $inspection_date = $this->input->post('inspection_date');
        $districtConditions = '';
        $districtIds = $this->input->post('district_id'); 
        
         if (!empty($districtIds)) {
            $districtConditions .= " AND (";
            $orArr = [];
            foreach ($districtIds as $dId) {
                $orArr[] = "FIND_IN_SET(" . (int)$dId . ", tbl_project.project_districts_id)";
            }
            $districtConditions .= implode(" OR ", $orArr) . ")";
        }

        $whereCondiDepartment = $whereCondiProject = $whereCondiInspectionDate = '';

         if (!empty($department_id)) {	
				$whereCondiDepartment = " AND (tbl_project.project_department_id = $department_id OR tbl_project.executing_agency_id  = $department_id)";
		    }
             if (!empty($project_id)) {	
				$whereCondiProject = " AND (tbl_project.project_id = $project_id )";
		    }

            
             if (!empty($inspection_date)) {	
				$whereCondiInspectionDate = " AND (pa.start_date = '$inspection_date')";
		    }
        $whereCondi = '';
        $whereCondi .= ' AND tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1) ';
        $whereCondi .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0 AND tbl_project.physical_progress > 0";
        $whereCondi .= $districtConditions . $whereCondiDepartment . $whereCondiProject;



            $sqlAssignedProject= "SELECT COUNT(DISTINCT tbl_project.project_id) AS total_assigned_projects
                        FROM tbl_project 
                        WHERE 1  $whereCondi";
            $data['assignedProject'] = $this->CommonMdl->SinglerawQueryObj($sqlAssignedProject);


            $sqlAllotedProject= "SELECT COUNT(DISTINCT tbl_project.project_id) AS allotted_projects
                    FROM tbl_project 
                    JOIN tbl_inspection_summary ON tbl_inspection_summary.project_id = tbl_project.project_id
                    WHERE 1  $whereCondi";
            $data['allotedProject'] = $this->CommonMdl->SinglerawQueryObj($sqlAllotedProject);


            $sqlallotedPendingProject = "SELECT COUNT(DISTINCT tbl_project.project_id) AS pending_projects
                                            FROM tbl_project
                                            LEFT JOIN tbl_inspection_summary ON tbl_inspection_summary.project_id = tbl_project.project_id                                                 AND tbl_inspection_summary.is_deleted = 0
                                            WHERE tbl_project.is_deleted = 0 AND tbl_inspection_summary.id IS NULL
                                            $whereCondi
                                        ";
              $data['allotedPendingProject'] = $this->CommonMdl->SinglerawQueryObj($sqlallotedPendingProject);
        
             

        


        //=============== Inspection Data ======================================
         $whereInspectionCondi  = ' AND a.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1) ';
         $whereInspectionCondi .= $districtConditions . $whereCondiDepartment . $whereCondiProject;
         $sqlUserInspection = "SELECT SUM(CASE WHEN r.inspection_status = 1 THEN 1 ELSE 0 END) AS completed_count,
                            SUM(CASE WHEN r.inspection_status IS NULL OR r.inspection_status = 0 THEN 1 ELSE 0 END) AS pending_count
                        FROM tbl_project_inspection_allotments a
                        JOIN tbl_project  ON tbl_project.project_id = a.project_id
                        LEFT JOIN tbl_project_inspection_reports r  ON r.inspection_allotments_id = a.id
                        WHERE a.allotment_status = 1 AND a.is_deleted = 0 $whereInspectionCondi";
         $data['projectInspectionData'] = $this->CommonMdl->SinglerawQueryObj($sqlUserInspection);


        //=============== Action Taken  Data ======================================
         $whereActionTakenCondi = ' AND a.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1) ';
         $whereActionTakenCondi .= $districtConditions . $whereCondiDepartment .$whereCondiProject;

         $sqlactionTaken = "SELECT 
                            SUM(CASE WHEN group_status = 1 THEN 1 ELSE 0 END) AS total_action_taken_completed_groups,
                            SUM(CASE WHEN group_status = 0 THEN 1 ELSE 0 END) AS total_action_taken_pending_groups
                            FROM ( SELECT  a.project_id,  a.start_date,
                                CASE 
                                    WHEN SUM(CASE WHEN (r.inspection_status = 1 AND  r.action_taken_status = 1) THEN 1 ELSE 0 END) > 0 
                                        THEN 1
                                    ELSE 0
                                END AS group_status
                            FROM tbl_project_inspection_allotments a
                            JOIN tbl_project  ON tbl_project.project_id = a.project_id
                            LEFT JOIN tbl_project_inspection_reports r ON r.inspection_allotments_id = a.id  AND r.inspection_status = 1
                            WHERE a.allotment_status = 1 AND r.inspection_status = 1   AND a.is_deleted = 0 $whereActionTakenCondi
                            GROUP BY a.project_id, a.start_date
                        ) AS grouped;";

        $data['projectActionTakenData'] = $this->CommonMdl->SinglerawQueryObj($sqlactionTaken);

        //=============== Action Taken Approval  Data ======================================

     $whereActionTakenApprovalCondi = "AND a.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = $userId AND allowed_status = 1)";
     $whereActionTakenApprovalCondi .= $districtConditions . $whereCondiDepartment . $whereCondiProject;

     $sqlActionTakenApprove = "SELECT 
                SUM(CASE WHEN group_status = 1 THEN 1 ELSE 0 END) AS total_action_taken_approval_completed,
                SUM(CASE WHEN group_status = 0 THEN 1 ELSE 0 END) AS total_action_taken_approval_pending
            FROM (
                SELECT a.project_id, a.start_date,
                    CASE 
                        WHEN SUM(CASE WHEN (r.inspection_status = 1 AND  r.action_taken_status = 1 AND r.action_taken_approved_status = 1) THEN 1 ELSE 0 END) > 0
                        THEN 1
                        ELSE 0
                    END AS group_status
                FROM tbl_project_inspection_allotments a
                JOIN tbl_project  ON tbl_project.project_id = a.project_id
                LEFT JOIN tbl_project_inspection_reports r ON r.inspection_allotments_id = a.id AND r.inspection_status = 1 AND r.action_taken_status = 1
                WHERE a.allotment_status = 1 AND r.inspection_status = 1 AND r.action_taken_status = 1  AND a.is_deleted = 0 $whereActionTakenApprovalCondi
                GROUP BY a.project_id, a.start_date
                HAVING SUM(CASE WHEN r.action_taken_status = 1 THEN 1 ELSE 0 END) > 0
            ) AS grouped
            ";

            $data['projectActionTakenApprovalData'] = $this->CommonMdl->SinglerawQueryObj($sqlActionTakenApprove);



             //=============== Show Cause Notice Data ======================================

        $whereSoCauseNoticeCondi = "AND tbl_scn.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = $userId AND allowed_status = 1)";
        $whereSoCauseNoticeCondi .= $districtConditions . $whereCondiDepartment . $whereCondiProject;


        $sqlSoCauseNotice = "SELECT tbl_scn.* FROM tbl_scn
                                JOIN tbl_project  ON tbl_project.project_id = tbl_scn.project_id
                                WHERE 1 $whereSoCauseNoticeCondi";
        $projectSoCauseNoticeData = $this->CommonMdl->rawQueryObj($sqlSoCauseNotice);


            $scn_release_count = 0;
            $scn_response_count = 0;
            
          //  print_r($projectSoCauseNoticeData);

            if (!empty($projectSoCauseNoticeData)) {
                foreach ($projectSoCauseNoticeData as $showCauseNoticeData) {

                    if ($showCauseNoticeData->scn_status == 1) {
                        $scn_release_count++;   // Release count
                    }

                    if ($showCauseNoticeData->scn_response_status == '' or $showCauseNoticeData->scn_response_status == 0) {
                        $scn_response_count++;  // Response count
                    }
                }
            }

            // अब इन counts को view में भेज दो 
            $data['scn_release_count'] = $scn_release_count;
            $data['scn_response_count'] = $scn_response_count;
            $data['showCauseNotice'] =  $projectSoCauseNoticeData;





        $whereHighChartCondi = "AND a.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = $userId AND allowed_status = 1)";
        $whereHighChartCondi .= $districtConditions . $whereCondiDepartment . $whereCondiProject;
        $sqlHighChart = "SELECT a.start_date AS date,
                        COUNT(DISTINCT a.project_id) AS total_alloted,
                        COUNT(DISTINCT CASE WHEN r.inspection_status = 1 THEN r.id END) AS total_inspection,
                        COUNT(DISTINCT CASE WHEN r.action_taken_status = 1 THEN r.id END) AS total_action_taken,
                        COUNT(DISTINCT CASE WHEN r.action_taken_approved_status = 1 THEN r.id END) AS total_approval
                    FROM tbl_project_inspection_allotments a
                    JOIN tbl_project ON tbl_project.project_id = a.project_id
                    LEFT JOIN tbl_project_inspection_reports r 
                        ON r.inspection_allotments_id = a.id
                    WHERE 
                        a.allotment_status = 1 
                        AND a.is_deleted = 0  $whereHighChartCondi
                       
                    GROUP BY a.start_date
                    ORDER BY a.start_date";
          //  echo  $sqlHighChart;

            $data['HighchartData'] = $this->CommonMdl->rawQueryObj($sqlHighChart);

           
            $this->load->view('atr-dashboard/index-ajax-graph', $data);

      
    }


    
    public function AllotmentinspectionAtrData()
    {
        $userId = $this->session->userdata('cv_user_id');
        $department_id = $this->input->post('department_id');
        $project_id = $this->input->post('project_id');
        $inspection_date = $this->input->post('inspection_date');

         $districtConditions = '';
        $districtIds = $this->input->post('district_id'); 

         if (!empty($districtIds)) {
            $districtConditions .= " AND (";
            $orArr = [];
            foreach ($districtIds as $dId) {
                $orArr[] = "FIND_IN_SET(" . (int)$dId . ", tbl_project.project_districts_id)";
            }
            $districtConditions .= implode(" OR ", $orArr) . ")";
        }


        $whereCondi = '';

        //==================Apply Search Filter ==========================

            $whereCondi .= " AND tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = " . $userId . " AND allowed_status = 1)";
            $whereCondi .= $districtConditions;

            if (!empty($department_id)) {	
				$whereCondi .= " AND (tbl_project.project_department_id = $department_id OR tbl_project.executing_agency_id  = $department_id)";
		    }
             if (!empty($project_id)) {	
				$whereCondi .= " AND (tbl_project.project_id = $project_id )";
		    }
             if (!empty($inspection_date)) {	
				$whereCondi .= " AND (pa.start_date = '$inspection_date')";
		    }
          
          

            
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
                WHERE pa.is_deleted = 0  AND pa.start_date < CURDATE() $whereCondi 
                GROUP BY pa.project_id, pa.start_date, pa.end_date
                ORDER BY pa.start_date DESC
            ";

           
            $query = $this->db->query($sql);

            // Get result
            $result = $query->result(); // Or ->result_array() if you want array
          //  echo "<pre>";
          //  print_r( $result);

         $data['listData'] = $result;
      // print_data( $data['listData']);die;
        return  $this->load->view('atr-dashboard/inspection-table-data', $data);
    }



    public function getDataForModalBox()  {

        $userId = $this->session->userdata('cv_user_id');
        $department_id = $this->input->post('department_id');
        $project_id = $this->input->post('project_id');
        $inspection_date = $this->input->post('inspection_date');
        $districtConditions = '';
        $districtIds = $this->input->post('district_id'); 
        
         if (!empty($districtIds)) {
            $districtConditions .= " AND (";
            $orArr = [];
            foreach ($districtIds as $dId) {
                $orArr[] = "FIND_IN_SET(" . (int)$dId . ", tbl_project.project_districts_id)";
            }
            $districtConditions .= implode(" OR ", $orArr) . ")";
        }

        $whereCondiDepartment = $whereCondiProject = $whereCondiInspectionDate = '';

         if (!empty($department_id)) {	
				$whereCondiDepartment = " AND (tbl_project.project_department_id = $department_id OR tbl_project.executing_agency_id  = $department_id)";
		    }
             if (!empty($project_id)) {	
				$whereCondiProject = " AND (tbl_project.project_id = $project_id )";
		    }

            
             if (!empty($inspection_date)) {	
				$whereCondiInspectionDate = " AND (pa.start_date = '$inspection_date')";
		    }


            $whereCondi = '';
            $whereCondi .= ' AND tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1) ';
            $whereCondi .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0 AND tbl_project.physical_progress > 0";



        if(!empty($this->input->post('type'))){

            if($this->input->post('type')=='allotedProjectList'){
                      
                    $data['type'] = 'allotedProjectList';
                    $whereallotedProjectCon = $whereCondi.$districtConditions . $whereCondiDepartment . $whereCondiProject;
                    $sqlAllotedProject= "SELECT DISTINCT tbl_project.project_id,tbl_project.project_department_id, tbl_project.project_title,a.agency_name
                            FROM tbl_project 
                            JOIN tbl_agency a ON tbl_project.executing_agency_id = a.agency_id
                            JOIN tbl_inspection_summary ON tbl_inspection_summary.project_id = tbl_project.project_id
                            WHERE 1  $whereallotedProjectCon";
                    $data['allotedProject'] = $this->CommonMdl->rawQueryObj($sqlAllotedProject);
                  
            }

            if($this->input->post('type')=='allotmentPendingProjectList'){
                      
                    $data['type'] = 'allotmentPendingProjectList';
                    $whereallotedpendingProjectCon = $whereCondi.$districtConditions . $whereCondiDepartment . $whereCondiProject;


                      $sqlallotedPendingProject = "SELECT  DISTINCT tbl_project.project_id,tbl_project.project_department_id, tbl_project.project_title,a.agency_name
                                            FROM tbl_project
                                            JOIN tbl_agency a ON tbl_project.executing_agency_id = a.agency_id
                                            LEFT JOIN tbl_inspection_summary ON tbl_inspection_summary.project_id = tbl_project.project_id                                                 AND tbl_inspection_summary.is_deleted = 0
                                            WHERE tbl_project.is_deleted = 0 AND tbl_inspection_summary.id IS NULL
                                            $whereallotedpendingProjectCon
                                        ";
              $data['allotedPendingProject'] = $this->CommonMdl->rawQueryObj($sqlallotedPendingProject);
                  
                  
            }

            if($this->input->post('type')=='InspectionCompletedProjectList'){
                      
                    $data['type'] = 'InspectionCompletedProjectList';
                    $whereallotedpendingProjectCon = $whereCondi.$districtConditions . $whereCondiDepartment . $whereCondiProject;


                      $whereInspectionCondi  = ' AND a.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1) ';
                        $whereInspectionCondi .= $districtConditions . $whereCondiDepartment . $whereCondiProject;
                        
                        $sqlUserInspection = "SELECT tbl_project.project_id,tbl_project.project_title,tbl_project.project_department_id,tbl_agency.agency_name,
                                             a.start_date,a.end_date,r.*
                                        FROM tbl_project_inspection_allotments a
                                        JOIN tbl_project  ON tbl_project.project_id = a.project_id
                                        JOIN tbl_agency  ON tbl_project.executing_agency_id = tbl_agency.agency_id

                                        LEFT JOIN tbl_project_inspection_reports r  ON r.inspection_allotments_id = a.id
                                        WHERE a.allotment_status = 1 and r.inspection_status = 1 AND a.is_deleted = 0 $whereInspectionCondi";
                            echo $sqlUserInspection;
                        $data['projectInspectionCompletedData'] = $this->CommonMdl->rawQueryObj($sqlUserInspection);
                  
                  
            }

            if($this->input->post('type')=='InspectionPendingProjectList'){
                      
                    $data['type'] = 'InspectionPendingProjectList';
                    $whereallotedpendingProjectCon = $whereCondi.$districtConditions . $whereCondiDepartment . $whereCondiProject;


                      $whereInspectionCondi  = ' AND a.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1) ';
                        $whereInspectionCondi .= $districtConditions . $whereCondiDepartment . $whereCondiProject;
                        
                        $sqlUserInspection = "SELECT tbl_project.project_id,tbl_project.project_title,tbl_project.project_department_id,tbl_agency.agency_name,
                                             a.start_date,a.end_date,r.*
                                        FROM tbl_project_inspection_allotments a
                                        JOIN tbl_project  ON tbl_project.project_id = a.project_id
                                        JOIN tbl_agency  ON tbl_project.executing_agency_id = tbl_agency.agency_id

                                        LEFT JOIN tbl_project_inspection_reports r  ON r.inspection_allotments_id = a.id
                                        WHERE a.allotment_status = 1 and (r.inspection_status IS NULL OR r.inspection_status = 0 ) AND a.is_deleted = 0 $whereInspectionCondi";
                        $data['InspectionPendingProjectData'] = $this->CommonMdl->rawQueryObj($sqlUserInspection);
                  
                  
            }


            if($this->input->post('type')=='ActionTakenCompletedProjectList'){   
                    $data['type'] = 'ActionTakenCompletedProjectList';
                    $whereActionTakenCondi = $whereCondi.$districtConditions . $whereCondiDepartment . $whereCondiProject;
                     $sqlactionTaken = "SELECT 
                                    g.project_title,
                                    g.project_department_id,
                                    g.agency_name,
                                    g.project_id,
                                    g.start_date,
                                    g.inspection_summary_id,
                                    g.inspection_date,
                                    g.report_file,
                                    g.action_taken_date
                                FROM (
                                    SELECT  
                                        tbl_project.project_title,
                                        tbl_project.project_department_id,
                                        ag.agency_name,
                                        a.project_id,
                                        a.start_date,
                                        a.inspection_summary_id,
                                        r.inspection_date,
                                        r.report_file,
                                        r.action_taken_date,

                                        /* ✅ if ANY action_taken_status = 1 in same summary */
                                        MAX(
                                            CASE 
                                                WHEN r.inspection_status = 1 
                                                    AND r.action_taken_status = 1
                                                THEN 1 ELSE 0 
                                            END
                                        ) AS has_action_taken

                                    FROM tbl_project_inspection_allotments a
                                    JOIN tbl_project  ON tbl_project.project_id = a.project_id
                                    JOIN tbl_agency ag ON ag.agency_id = tbl_project.executing_agency_id
                                    LEFT JOIN tbl_project_inspection_reports r 
                                        ON r.inspection_allotments_id = a.id
                                    WHERE 
                                        a.allotment_status = 1
                                        AND a.is_deleted = 0
                                        AND r.inspection_status = 1
                                        $whereActionTakenCondi
                                    GROUP BY a.inspection_summary_id
                                ) g
                                WHERE g.has_action_taken = 1";
                        $data['actionTakenCompletedData'] = $this->CommonMdl->rawQueryObj($sqlactionTaken);
                  
                  
            }

            if($this->input->post('type')=='ActionTakenPendingProjectList'){   
                    $data['type'] = 'ActionTakenPendingProjectList';
                    $whereActionTakenCondi = $whereCondi.$districtConditions . $whereCondiDepartment . $whereCondiProject;
                     $sqlactionTakenPending = "SELECT 
                                                g.project_title,
                                                g.project_department_id,
                                                g.agency_name,
                                                g.project_id,
                                                g.start_date,
                                                g.inspection_summary_id,
                                                g.inspection_date,
                                                g.report_file,
                                                g.action_taken_date,
                                                g.action_taken_status
                                            FROM (
                                                SELECT  
                                                    tbl_project.project_title,
                                                    tbl_project.project_department_id,
                                                    ag.agency_name,
                                                    a.project_id,
                                                    a.inspection_summary_id,
                                                    a.start_date,
                                                    r.inspection_date,
                                                    r.report_file,
                                                    r.action_taken_date,
                                                    r.action_taken_status,

                                                    /*  if ANY action_taken_status = 1 → group rejected */
                                                    MAX(CASE 
                                                            WHEN r.action_taken_status = 1 THEN 1 
                                                            ELSE 0 
                                                        END) AS has_completed,

                                                    /*  if ANY pending exists */
                                                    MAX(CASE 
                                                            WHEN r.inspection_status = 1 
                                                                AND COALESCE(r.action_taken_status, 0) = 0
                                                            THEN 1 
                                                            ELSE 0 
                                                        END) AS has_pending

                                                FROM tbl_project_inspection_allotments a
                                                JOIN tbl_project ON tbl_project.project_id = a.project_id
                                                JOIN tbl_agency ag ON ag.agency_id = tbl_project.executing_agency_id
                                                LEFT JOIN tbl_project_inspection_reports r   ON r.inspection_allotments_id = a.id
                                                WHERE a.allotment_status = 1 AND a.is_deleted = 0 AND r.inspection_status = 1
                                                    $whereActionTakenCondi
                                                GROUP BY a.inspection_summary_id
                                            ) g
                                            WHERE   g.has_completed = 0    AND g.has_pending = 1 ";
                        $data['actionTakenPendingData'] = $this->CommonMdl->rawQueryObj($sqlactionTakenPending);
                  
                  
            }




              if($this->input->post('type')=='ActionTakenApprovalCompletedProjectList'){   
                    $data['type'] = 'ActionTakenApprovalCompletedProjectList';
                    $whereActionTakenCondi = $whereCondi.$districtConditions . $whereCondiDepartment . $whereCondiProject;
                     $sqlactionTakenApprovalCompleted = "SELECT 
                                    g.project_title,
                                    g.project_department_id,
                                    g.agency_name,
                                    g.project_id,
                                    g.start_date,
                                    g.inspection_summary_id,
                                    g.inspection_date,
                                    g.report_file,
                                    g.action_taken_date
                                FROM (
                                    SELECT  
                                        tbl_project.project_title,
                                        tbl_project.project_department_id,
                                        ag.agency_name,
                                        a.project_id,
                                        a.start_date,
                                        a.inspection_summary_id,
                                        r.inspection_date,
                                        r.report_file,
                                        r.action_taken_date,

                                        /* ✅ if ANY action_taken_status = 1 in same summary */
                                        MAX(
                                            CASE 
                                                WHEN r.inspection_status = 1 
                                                    AND r.action_taken_status = 1 AND  r.action_taken_approved_status = 1
                                                THEN 1 ELSE 0 
                                            END
                                        ) AS has_action_taken

                                    FROM tbl_project_inspection_allotments a
                                    JOIN tbl_project  ON tbl_project.project_id = a.project_id
                                    JOIN tbl_agency ag ON ag.agency_id = tbl_project.executing_agency_id
                                    LEFT JOIN tbl_project_inspection_reports r 
                                        ON r.inspection_allotments_id = a.id
                                    WHERE 
                                        a.allotment_status = 1
                                        AND a.is_deleted = 0
                                        AND r.inspection_status = 1
                                        AND r.action_taken_status = 1
                                         AND  r.action_taken_approved_status = 1
                                        $whereActionTakenCondi
                                    GROUP BY a.inspection_summary_id
                                ) g
                                WHERE g.has_action_taken = 1";
                        $data['ActionTakenApprovalCompletedProjectData'] = $this->CommonMdl->rawQueryObj($sqlactionTakenApprovalCompleted);
                  
                  
            }

            if($this->input->post('type')=='ActionTakenApprovalPendingProjectList'){   
                    $data['type'] = 'ActionTakenApprovalPendingProjectList';
                    $whereActionTakenCondi = $whereCondi.$districtConditions . $whereCondiDepartment . $whereCondiProject;
                     $sqlactionTakenPending = "SELECT  g.project_title,  g.project_department_id, g.agency_name, g.project_id,
                                                g.start_date,
                                                g.inspection_summary_id,
                                                g.inspection_date,
                                                g.report_file,
                                                g.action_taken_date,
                                                g.action_taken_status
                                            FROM (
                                                SELECT  
                                                    tbl_project.project_title,
                                                    tbl_project.project_department_id,
                                                    ag.agency_name,
                                                    a.project_id,
                                                    a.inspection_summary_id,
                                                    a.start_date,
                                                    r.inspection_date,
                                                    r.report_file,
                                                    r.action_taken_date,
                                                    r.action_taken_status,

                                                    /*  if ANY action_taken_status = 1 → group rejected */
                                                    MAX(CASE 
                                                            WHEN r.action_taken_approved_status = 1 THEN 1 
                                                            ELSE 0 
                                                        END) AS has_completed,

                                                    /*  if ANY pending exists */
                                                    MAX(CASE 
                                                            WHEN r.inspection_status = 1 AND  r.action_taken_status=1 
                                                                AND COALESCE(r.action_taken_approved_status, 0) = 0
                                                            THEN 1 
                                                            ELSE 0 
                                                        END) AS has_pending

                                                FROM tbl_project_inspection_allotments a
                                                JOIN tbl_project ON tbl_project.project_id = a.project_id
                                                JOIN tbl_agency ag ON ag.agency_id = tbl_project.executing_agency_id
                                                LEFT JOIN tbl_project_inspection_reports r   ON r.inspection_allotments_id = a.id
                                                WHERE a.allotment_status = 1 AND a.is_deleted = 0 AND r.inspection_status = 1 AND r.action_taken_status = 1
                                                    $whereActionTakenCondi
                                                GROUP BY a.inspection_summary_id
                                            ) g
                                            WHERE   g.has_completed = 0    AND g.has_pending = 1 ";
                        $data['actionTakenApprovalPendingData'] = $this->CommonMdl->rawQueryObj($sqlactionTakenPending);                  
                }



                 if($this->input->post('type')=='showCauseNoticeTable'){   
                    $data['type'] = 'showCauseNoticeTable';

                    $scnCon = $whereCondi.$whereCondiProject;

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

            			   WHERE  1  $scnCon
						  ORDER BY tbl_scn.id DESC";
                        $data['listData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);



                 }

                







        }

        return  $this->load->view('atr-dashboard/inspection-modal-data', $data); 
    }





    public function InspectionReportDetailsBySummaryId(){

        $InspectionSummaryId = $this->input->post('inspectionSummaryId');

        // Get all inspection reports under the summary
        $sqlAllotmentProjectDetails = "SELECT tbl_project.project_title,tbl_inspection_summary.*
                                       FROM tbl_inspection_summary
                                       join tbl_project ON tbl_project.project_id = tbl_inspection_summary.project_id
                                       WHERE id = $InspectionSummaryId";
        $AllotmentProjectDetailsData = $this->CommonMdl->SinglerawQueryObj($sqlAllotmentProjectDetails);

        $data['AllotmentProjectDetailsData'] = $AllotmentProjectDetailsData;
        // Get all inspection reports under the summary
        $sqlInspection = "SELECT tbl_project_inspection_allotments.officer_id, tbl_project_inspection_reports.*,
                        CONCAT(tbl_user.user_full_name, ' (', IFNULL(tbl_user.user_designation, 'N/A'), ')') AS inspection_officer_details
                    FROM tbl_project_inspection_reports
                    JOIN tbl_project_inspection_allotments  ON tbl_project_inspection_allotments.id = tbl_project_inspection_reports.inspection_allotments_id
                    JOIN tbl_user   ON tbl_user.user_id = tbl_project_inspection_allotments.officer_id
                    WHERE tbl_project_inspection_reports.inspection_summary_id = $InspectionSummaryId";
        $InspectionReport = $this->CommonMdl->rawQueryObj($sqlInspection);
        $finalData = [];
        if(!empty($InspectionReport)){
            foreach($InspectionReport as $report){
                // Fetch Observations for this report
                $sqlObservation = "SELECT * FROM tbl_project_inspection_observations 
                                WHERE inspection_report_id = $report->id";
                $observations = $this->CommonMdl->rawQueryObj($sqlObservation);
                // Convert objects to array + add sub array
                $finalData[] = [
                    "report" => $report,
                    "observations" => $observations
                ];
            }
        }

        // Debug
        // echo "<pre>"; print_r($finalData); die;

        // Send to view
        $data['reports'] = $finalData;

       $this->load->view('atr-dashboard/inspection-report-details', $data);
    }


    public function insert_tbl_inspection_summary(){
         $sql = "SELECT project_id, start_date, end_date , is_deleted
        FROM tbl_project_inspection_allotments 
        GROUP BY project_id, start_date, end_date";

                $query = $this->db->query($sql);
                $result = $query->result();

                foreach ($result as $row) {

                    // check if already exists in summary table
                    $this->db->where('project_id', $row->project_id);
                    $this->db->where('start_date', $row->start_date);
                    $this->db->where('end_date', $row->end_date);
                    $check = $this->db->get('tbl_inspection_summary')->row();

                    // prepare data
                    $data = array(
                        'project_id' => $row->project_id,
                        'start_date' => $row->start_date,
                        'end_date'   => $row->end_date,
                        'is_deleted' => $row->is_deleted,
                        'created_on' => date('Y-m-d H:i:s'),
                        'created_by' => 1
                    );

                    if ($check) {
                        // UPDATE
                        $this->db->where('id', $check->id);
                        $this->db->update('tbl_inspection_summary', $data);
                    } else {
                        // INSERT
                        $this->db->insert('tbl_inspection_summary', $data);
                    }
                }
        
   }


    public function insert_tbl_inspection_allotment_inspection_summary_id(){
       // Step 1: Get all summary records
                $sql = "SELECT *  FROM tbl_inspection_summary ";
                $query = $this->db->query($sql);
                $summaryList = $query->result();
        foreach ($summaryList as $summary) {
            // Step 2: Find matching allotments
            $this->db->where('project_id', $summary->project_id);
            $this->db->where('start_date', $summary->start_date);
            $this->db->where('end_date', $summary->end_date);
            $allotments = $this->db->get('tbl_project_inspection_allotments')->result();
            // Step 3: Update allotments with summary ID
            foreach ($allotments as $allot) {
                $this->db->where('id', $allot->id);
                $this->db->update('tbl_project_inspection_allotments', [
                    'inspection_summary_id' => $summary->id
                ]);
            }
        }
    }


      public function insert_tbl_inspection_report_inspection_summary_id(){
       // Step 1: Get all summary records
                $sql = "SELECT *  FROM tbl_project_inspection_allotments ";
                $query = $this->db->query($sql);
                $summaryList = $query->result();
        foreach ($summaryList as $summary) {
            // Step 2: Find matching allotment
            $this->db->where('inspection_allotments_id', $summary->id);
            $allotments = $this->db->get('tbl_project_inspection_reports')->result();
            // Step 3: Update allotments with summary ID
            foreach ($allotments as $allot) {
            //     echo "<pre>";
            //    print_r($summary);
            //    print_r($allot);
            //    die;
                $this->db->where('inspection_allotments_id', $summary->id);
                $this->db->update('tbl_project_inspection_reports', [
                    'inspection_summary_id' => $summary->inspection_summary_id
                ]);
            }
        }
    }

      public function insert_tbl_action_taken_summary_summary_id(){


             $sql = "SELECT *  FROM tbl_inspection_summary ";
                $query = $this->db->query($sql);
                $summaryList = $query->result();

            foreach ($summaryList as $s) {

                // Step 2: Update action_taken_summery where project_id + start_date + end_date match
                $this->db->where('project_id', $s->project_id);
                $this->db->where('start_date', $s->start_date);
                $this->db->where('end_date', $s->end_date);

                $this->db->update('tbl_inspection_action_taken_summery', [
                    'inspection_summary_id' => $s->id
                ]);
            }

    }



   public function update_inspection_summary_from_reports()
{
    // Step 1: Get all summaries
    $summaryList = $this->db
    ->select('s.id AS inspection_summary_id, ats.created_by')
    ->from('tbl_inspection_summary s')
    ->join(
        'tbl_inspection_action_taken_summery ats',
        'ats.inspection_summary_id = s.id',
        'left'
    )
    ->where('s.is_deleted', 0)
    ->get()
    ->result();

    foreach ($summaryList as $s) {

        // Step 2: Get aggregated values from reports
        $agg = $this->db->query("
            SELECT
                MAX(inspection_status) AS inspection_status,
                MAX(action_taken_status) AS action_taken_status,
                MAX(action_taken_date) AS action_taken_date,
                MAX(action_taken_approved_status) AS action_taken_approved_status,
                MAX(action_taken_approved_date) AS action_taken_approved_date,
                MAX(action_taken_approved_user_id) AS action_taken_approved_user_id
            FROM tbl_project_inspection_reports
            WHERE inspection_summary_id = {$s->id}
        ")->row();

        if (!$agg) {
            continue;
        }

        // Step 3: Get NOT EMPTY approval remark (latest)
        $remarkRow = $this->db
            ->where('inspection_summary_id', $s->id)
            ->where('action_taken_approved_remark IS NOT NULL', null, false)
            ->where('action_taken_approved_remark !=', '')
            ->order_by('action_taken_approved_date', 'DESC')
            ->get('tbl_project_inspection_reports')
            ->row();
        // Step 4: Prepare update data
        
        $updateData = [
            'summary_inspection_status'               => $agg->inspection_status ?? 0,
            'summary_action_taken_status'             => $agg->action_taken_status ?? 0,
            'summary_action_taken_date'               => $agg->action_taken_date,
            'summary_action_taken_by'                 => $s->created_by,
            'summary_action_taken_approval_status'    => $agg->action_taken_approved_status ?? 0,
            'summary_action_taken_approval_date'      => $agg->action_taken_approved_date,
            'summary_action_taken_approval_by'        => $agg->action_taken_approved_user_id,
        ];

        if ($remarkRow) {
            $updateData['summary_action_taken_approval_remark'] = $remarkRow->action_taken_approved_remark;
          //  $updateData['summary_action_taken_approval_by']     = $remarkRow->action_taken_approved_user_id;
        }

        // Step 5: Update summary
        $this->db
            ->where('id', $s->id)
            ->update('tbl_inspection_summary', $updateData);
    }

    echo "Inspection summary updated successfully";
}


}