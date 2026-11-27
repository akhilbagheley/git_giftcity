<?php

use Mpdf\Tag\Em;

defined('BASEPATH') or exit('No direct script access allowed');

class Summarydashboard extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }
        isUserLoggedIn();
        $this->load->model('CustomMdl');
        // $this->load->helper('inspection');
    }

    private function buildProjectFilter()
    {
        $userId = $this->session->userdata('cv_user_id');

        $mantri_approval = ($this->input->post('mantri_approval') != '0') ? $this->input->post('mantri_approval') : '';
        $committee_approval = ($this->input->post('committee_approval') != '0') ? $this->input->post('committee_approval') : '';
        $divisional_approval = ($this->input->post('divisional_approval') != '0') ? $this->input->post('divisional_approval') : '';
        $department_id = ($this->input->post('department_id') != '0') ? $this->input->post('department_id') : '';
        $project_districts_id = ($this->input->post('project_districts_id') != '0') ? $this->input->post('project_districts_id') : '';

        $switchValue = $this->input->post('switchValue');

        $where = " AND p.project_id IN 
                (SELECT project_id FROM tbl_user_project WHERE user_id=$userId AND allowed_status=1)";

        if (!empty($department_id)) {
            $where .= " AND (p.project_department_id = $department_id 
                        OR p.executing_agency_id = $department_id)";
        }

        if ($switchValue == 223) {
            $where .= " AND FIND_IN_SET(223, p.budget_type)";
        }

        if ($switchValue == 0) {
            $where .= " AND NOT FIND_IN_SET(223, p.budget_type)";
        }

        if (!empty($project_districts_id)) {
            $where .= " AND FIND_IN_SET($project_districts_id, p.project_districts_id)";
        }

        if (!empty($mantri_approval)) {
            $where .= " AND p.mantri_approval = '$mantri_approval'";
        }

        if (!empty($committee_approval)) {
            $where .= " AND p.committee_approval = '$committee_approval'";
        }

        if (!empty($divisional_approval)) {
            $where .= " AND p.division_committee_approval = '$divisional_approval'";
        }

        $where .= " AND p.project_status = 1 AND p.is_deleted = 0";

        return $where;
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


        $this->load->view('summary-dashboard/index', $data);
    }


    public function SummarydashboardAjax()
    {

        $whereCondi = '';
        $userId = $this->session->userdata('cv_user_id');
        $user_agency_Id = $this->session->userdata('cv_agency_id');
        // $department_id  = $this->input->post('department_id');
        // $project_districts_id  = $this->input->post('project_districts_id');

        $mantri_approval = ($this->input->post('mantri_approval') != '0') ? $this->input->post('mantri_approval') : '';
        $committee_approval = ($this->input->post('committee_approval') != '0') ? $this->input->post('committee_approval') : '';
        $divisional_approval = ($this->input->post('divisional_approval') != '0') ? $this->input->post('divisional_approval') : '';
        $department_id = ($this->input->post('department_id') != '0') ? $this->input->post('department_id') : '';
        $project_districts_id = ($this->input->post('project_districts_id') != '0') ? $this->input->post('project_districts_id') : '';

        $switchValue = $this->input->post('switchValue');

        $whereCondi = ' AND tbl_project.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . '  AND allowed_status = 1) ';

        if (!empty($department_id)) {
            $whereCondi .= " AND (tbl_project.project_department_id = $department_id OR tbl_project.executing_agency_id  = $department_id)";
        }

        if ($switchValue != '' && $switchValue == 223) {
            $whereCondi .= " AND FIND_IN_SET(223, tbl_project.budget_type) ";
        }
        if ($switchValue != '' && $switchValue == 0) {
            $whereCondi .= " AND NOT FIND_IN_SET(223, tbl_project.budget_type) ";
        }

        if (isset($project_districts_id) && $project_districts_id != '') {
            $whereCondi .= " AND tbl_project.project_districts_id = '$project_districts_id'";
        }

        if (isset($mantri_approval) && $mantri_approval != '') {
            $whereCondi .= " AND tbl_project.mantri_approval = '$mantri_approval'";
        }

        if (isset($committee_approval) && $committee_approval != '') {
            $whereCondi .= " AND tbl_project.committee_approval = '$committee_approval'";
        }

        if (isset($divisional_approval) && $divisional_approval != '') {
            $whereCondi .= " AND tbl_project.division_committee_approval = '$divisional_approval'";
        }

        $whereCondi .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0";

        $sql = "SELECT tbl_project.* 
                FROM tbl_project 
                WHERE 1 $whereCondi 
                ORDER BY tbl_project.project_title ASC";

        $projectsList = $this->CommonMdl->rawQueryObj($sql);

        $data['projectsList'] = $projectsList;

        $res = [
            'alloted'            => 0,
            'ins_completed'      => 0,
            'ins_pending'        => 0,
            'action_completed'   => 0,
            'action_pending'     => 0,
            'approved_completed' => 0,
            'approved_pending'   => 0
        ];

        if (!empty($projectsList)) {
            foreach ($projectsList as $project) {

                $summary = getProjectATRSummaryData($project->project_id);

                if ($summary) {
                    $res['alloted']            += $summary->alloted ?? 0;
                    $res['ins_completed']      += $summary->ins_completed ?? 0;
                    $res['ins_pending']        += $summary->ins_pending ?? 0;
                    $res['action_completed']   += $summary->action_completed ?? 0;
                    $res['action_pending']     += $summary->action_pending ?? 0;
                    $res['approved_completed'] += $summary->approved_completed ?? 0;
                    $res['approved_pending']   += $summary->approved_pending ?? 0;
                }
            }
        }

        $data['inspectionDetails'] = $res;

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
                          WHERE 1 $whereCondi
						  ORDER BY tbl_scn.id DESC";
        $showCauseNotice = $this->CommonMdl->rawQueryObj($sqlUserProject);

        $scn_release_count = 0;
        $scn_response_count = 0;
        if (!empty($showCauseNotice)) {
            foreach ($showCauseNotice as $showCauseNoticeData) {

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
        $data['showCauseNotice'] =  $showCauseNotice;
        $Filter = array();
        $data['countData'] = $this->loadDocumentDataCount('', '', $Filter);


        // $sqlUploadedToday = "SELECT
        //                     SUM(CASE WHEN last_upload IS NULL OR DATEDIFF(CURDATE(), last_upload) > 7 THEN 1 ELSE 0 END) AS no_photo_last_7_days,
        //                     SUM(CASE WHEN DATEDIFF(CURDATE(), last_upload) BETWEEN 8 AND 15 THEN 1 ELSE 0 END) AS no_photo_8_15_days
        //                     FROM (SELECT  p.project_id, MAX(pp.created_on) AS last_upload
        //                     FROM tbl_project p LEFT JOIN tbl_project_photo pp ON pp.project_id = p.project_id AND pp.is_deleted = 0
        //                     WHERE p.is_deleted = 0 AND p.work_order_issued = 1  GROUP BY p.project_id
        //                 ) AS project_last_upload;";

        // $data['mdeiaUplodedData'] = $this->CommonMdl->SinglerawQueryObj($sqlUploadedToday); 


        $whereCondi = $this->buildProjectFilter();

        $data['mediaDashboard'] = $this->mediaDashboard($whereCondi);
        $data['fundSanction'] = $this->fundingAgencyProjectList($whereCondi);
        $data['demandAndProcess'] = $this->demandAndProcess($whereCondi);
        $data['dependencyNOC'] = $this->dependencyNOC($whereCondi);
        $data['remark'] = $this->remark($whereCondi);
        $data['landAcquisition'] = $this->landAcquisition($whereCondi);
        $data['manpowerMachinery'] = $this->manpowerMachinery($whereCondi);
        $data['contactInformation'] = $this->contactInformation($whereCondi);
        $data['invoice'] = $this->invoice($whereCondi);
        $data['designDrawing'] = $this->designDrawing($whereCondi);
        $data['projectPlanProgress'] = $this->projectPlanProgress($whereCondi);
        $data['bhumipoojanLokarpan'] = $this->bhumipoojanLokarpan($whereCondi);
        $data['uc'] = $this->uc($whereCondi);
        $data['kml'] = $this->kml($whereCondi);
        $data['fieldTesting'] = $this->fieldTesting($whereCondi);

        $this->load->view('summary-dashboard/index_List_Ajax', $data);
    }


    public function getDataForModalBox()
    {

        $userId = $this->session->userdata('cv_user_id');
        $department_id = $this->input->post('department_id');
        $project_id = $this->input->post('project_id');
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

        $whereCondiDepartment = $whereCondiProject = '';

        if (!empty($department_id)) {
            $whereCondiDepartment = " AND (tbl_project.project_department_id = $department_id OR tbl_project.executing_agency_id  = $department_id)";
        }
        if (!empty($project_id)) {
            $whereCondiProject = " AND (tbl_project.project_id = $project_id )";
        }

        $whereCondi = '';
        $whereCondi .= ' AND tbl_project.is_deleted=0 and tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1) ';
        // $whereCondi .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0 AND tbl_project.physical_progress > 0";



        if (!empty($this->input->post('type'))) {

            if ($this->input->post('type') == 'allotedProjectList') {

                $data['type'] = 'allotedProjectList';
                $whereallotedProjectCon = $whereCondi . $districtConditions . $whereCondiDepartment . $whereCondiProject;
                $sqlAllotedProject = "SELECT DISTINCT tbl_project.project_id,tbl_project.project_department_id, tbl_project.project_title,a.agency_name
                    , COUNT(DISTINCT tbl_inspection_summary.id) AS inspection_allotment_count
                            FROM tbl_project 
                            JOIN tbl_agency a ON tbl_project.executing_agency_id = a.agency_id
                            JOIN tbl_inspection_summary ON tbl_inspection_summary.project_id = tbl_project.project_id
                            WHERE 1  $whereallotedProjectCon 
                            GROUP BY tbl_project.project_id,tbl_project.project_department_id, tbl_project.project_title,a.agency_name";
                $data['allotedProject'] = $this->CommonMdl->rawQueryObj($sqlAllotedProject);
            }



            if ($this->input->post('type') == 'InspectionCompletedProjectList') {

                $data['type'] = 'InspectionCompletedProjectList';
                $whereallotedpendingProjectCon = $whereCondi . $districtConditions . $whereCondiDepartment . $whereCondiProject;

                $whereInspectionCondi  = " AND tbl_project.is_deleted = 0 AND a.project_id IN (
                                                SELECT project_id 
                                                FROM tbl_user_project 
                                                WHERE user_id = $userId 
                                                AND allowed_status = 1
                                            ) ";

                $whereInspectionCondi .= $districtConditions . $whereCondiDepartment . $whereCondiProject;

                $sqlUserInspection = "
                        SELECT 
                            tbl_project.project_id,
                            tbl_project.project_title,
                            tbl_project.project_department_id,
                            tbl_agency.agency_name,
                            a.start_date,
                            a.end_date,
                            r.*
                        FROM tbl_project_inspection_allotments a
                        JOIN tbl_project 
                            ON tbl_project.project_id = a.project_id
                        JOIN tbl_agency 
                            ON tbl_project.executing_agency_id = tbl_agency.agency_id
                        LEFT JOIN tbl_project_inspection_reports r  
                            ON r.inspection_allotments_id = a.id 
                            AND r.inspection_status = 1
                        WHERE 
                            a.allotment_status = 1
                            AND a.is_deleted = 0
                            $whereInspectionCondi
                    
                    ";

                $data['projectInspectionCompletedData'] = $this->CommonMdl->rawQueryObj($sqlUserInspection);
            }

            if ($this->input->post('type') == 'InspectionPendingProjectList') {

                $data['type'] = 'InspectionPendingProjectList';
                $whereallotedpendingProjectCon = $whereCondi . $districtConditions . $whereCondiDepartment . $whereCondiProject;


                $whereInspectionCondi  = ' AND p.is_deleted = 0 AND a.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1) ';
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


            if ($this->input->post('type') == 'ActionTakenCompletedProjectList') {
                $data['type'] = 'ActionTakenCompletedProjectList';
                $whereActionTakenCondi = $whereCondi . $districtConditions . $whereCondiDepartment . $whereCondiProject;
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

            if ($this->input->post('type') == 'ActionTakenPendingProjectList') {
                $data['type'] = 'ActionTakenPendingProjectList';
                $whereActionTakenCondi = $whereCondi . $districtConditions . $whereCondiDepartment . $whereCondiProject;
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




            if ($this->input->post('type') == 'ActionTakenApprovalCompletedProjectList') {
                $data['type'] = 'ActionTakenApprovalCompletedProjectList';
                $whereActionTakenCondi = $whereCondi . $districtConditions . $whereCondiDepartment . $whereCondiProject;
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

            if ($this->input->post('type') == 'ActionTakenApprovalPendingProjectList') {
                $data['type'] = 'ActionTakenApprovalPendingProjectList';
                $whereActionTakenCondi = $whereCondi . $districtConditions . $whereCondiDepartment . $whereCondiProject;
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



            if ($this->input->post('type') == 'SCN_ISSUED') {
                $data['type'] = 'SCN_ISSUED';

                $scnCon = $whereCondi . $whereCondiProject;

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
            if ($this->input->post('type') == 'SCN_Response_Pending') {
                $data['type'] = 'SCN_Response_Pending';
                $scnCon = $whereCondi . $whereCondiProject;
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

            			   WHERE  1 AND tbl_scn.scn_response_status=0 $scnCon
						  ORDER BY tbl_scn.id DESC";
                $data['listData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
            }

            $whereCondi = $this->buildProjectFilter();
            $type = $this->input->post('type');
            //  $fundSanction = $this->fundSanction();
            //  $fundMap = [
            //             'fundSanctionAllocated' => 'allocated',
            //             'fundSanctionUtilized'  => 'utilized',
            //             'fundSanctionReleased'  => 'released'
            //         ];
            // if (isset($fundMap[$type])) {
            //             $data['type'] = $type;
            //             $key = $fundMap[$type];
            //             $data[$type] = $fundSanction[$key];

            //         }

          
            $documentuploaded = $this->indexList();


          

            if ($this->input->post('type') == 'documentUploaded') {
                $data['type'] = 'documentUploaded';
                $data['Searchtype'] = 'Uploaded';
                $data['documentuploadedList'] = $documentuploaded;
            }

            if ($this->input->post('type') == 'documentPending') {
                $data['type'] = 'documentUploaded';
                $data['Searchtype'] = 'Pending';
                $data['documentuploadedList'] = $documentuploaded;
            }


            // print_data($data['documentuploadedList']);die;


            



            // if (isset($documentuploadedMap[$type])) {
            //     $data['type'] = $documentuploadedMap[$type];
            //     $data['documentuploadedList'] = $documentuploaded[$documentuploadedMap[$type]];
            // }


            $mediaDashboard = $this->mediaDashboard($whereCondi);
            $mediaDashboardMap = [
                'total_project' => 'total_project',
                'projects_under_execution' => 'projects_under_execution',
                'totalMedia' => 'totalMedia',
                'Nophoto' => 'Nophoto',
                'uploaded_today' => 'uploaded_today',
                'list_pending_7_days' => 'list_pending_7_days',
                'list_pending_15_days' => 'list_pending_15_days'
            ];
            if (isset($mediaDashboardMap[$type])) {
                $data['type'] = $mediaDashboardMap[$type];
                $data['mediaDashboardList'] = $mediaDashboard[$mediaDashboardMap[$type]];
            }
            $fundingAgencyProjectList = $this->fundingAgencyProjectList($whereCondi);
            $fundingAgencyProjectListMap = [
                'department' => 'department',
                'simhastha' => 'simhastha',
                'ppp' => 'ppp',
                'amrut' => 'amrut',
                'csr' => 'csr',
                'mandir' => 'mandir',
                'other' => 'other'
            ];
            if (isset($fundingAgencyProjectListMap[$type])) {
                $data['type'] = $fundingAgencyProjectListMap[$type];
                $data['fundingAgencyProjectListList'] = $fundingAgencyProjectList[$fundingAgencyProjectListMap[$type]]['projects'];
            }

            //=================demandAndProcess=============


            $demandAndProcess = $this->demandAndProcess($whereCondi);
            $demandAndProcessMap = [
                'demandRaised' => 'demandRaised',
                'demandProcessed' => 'demandProcessed',
                'noDemandRaised' => 'noDemandRaised',
                'noDemandProcessed' => 'noDemandProcessed'

            ];
            if (isset($demandAndProcessMap[$type])) {
                $data['type'] = $demandAndProcessMap[$type];
                $data['demandAndProcessList'] = $demandAndProcess[$demandAndProcessMap[$type]];
            }
            //=================invoice=============
            $invoice = $this->invoice($whereCondi);
            $invoiceMap = [
                'distinctInvoiceRaised' => 'distinctInvoiceRaised',
                'totalInvoiceRaised' => 'totalInvoiceRaised',
                'distinctInvoiceProcessed' => 'distinctInvoiceProcessed',
                'totalInvoiceProcessed' => 'totalInvoiceProcessed',
                'projectNoInvoiceRaised' => 'projectNoInvoiceRaised',
                'projectNoInvoiceProcessed' => 'projectNoInvoiceProcessed'
            ];
            if (isset($invoiceMap[$type])) {
                $data['type'] = $invoiceMap[$type];
                $data['invoiceList'] = $invoice[$invoiceMap[$type]];
            }

            //=================UC=============
            $uc = $this->uc($whereCondi);
            $ucMap = [
                'distinctUC' => 'distinctUC',
                'TotalUCSubmitted' => 'TotalUCSubmitted',
                'ProjectWhereNoUCSubmitted' => 'ProjectWhereNoUCSubmitted'
            ];
            if (isset($ucMap[$type])) {
                $data['type'] = $ucMap[$type];
                $data['ucList'] = $uc[$ucMap[$type]];
            }
            //=================kml=============
            $kml = $this->kml();
            $kmlMap = [
                'klmUploaded' => 'klmUploaded',
                'klmPending' => 'klmPending'

            ];
            if (isset($kmlMap[$type])) {
                $data['type'] = $kmlMap[$type];
                $data['kmlList'] = $kml[$kmlMap[$type]];
            }

            //=================dependencyNOC=============
            $dependencyNOC = $this->dependencyNOC($whereCondi);
            $dependencyNOCMap = [
                'distinctDependencyCreated' => 'distinctDependencyCreated',
                'totalDependencyCreated' => 'totalDependencyCreated',
                'totalDependencyCompeted' => 'totalDependencyCompeted',
                'totalDependencyPending' => 'totalDependencyPending',
                'projectWithNODependency' => 'projectWithNODependency'
            ];
            if (isset($dependencyNOCMap[$type])) {
                $data['type'] = $dependencyNOCMap[$type];
                $data['dependencyNOCList'] = $dependencyNOC[$dependencyNOCMap[$type]];
            }
            //=================bhumipoojanLokarpan=============
            $bhumipoojanLokarpan = $this->bhumipoojanLokarpan($whereCondi);
            $bhumipoojanLokarpanMap = [
                'projectReadyForBhumipoojan' => 'projectReadyForBhumipoojan',
                'bhumipoojanCompleted' => 'bhumipoojanCompleted',
                'projectReadyforLokarpan' => 'projectReadyforLokarpan',
                'lokarpanCompleted' => 'lokarpanCompleted',
                'projectwhereBhumipoojanLokarpanNotmarked' => 'projectwhereBhumipoojanLokarpanNotmarked'

            ];
            if (isset($bhumipoojanLokarpanMap[$type])) {
                $data['type'] = $bhumipoojanLokarpanMap[$type];
                $data['bhumipoojanLokarpanList'] = $bhumipoojanLokarpan[$bhumipoojanLokarpanMap[$type]];
            }
            //=================projectPlanProgress=============
            $projectPlanProgress = $this->projectPlanProgress($whereCondi);

            $projectPlanProgressMap = [
                'planIncorrect' => 'planIncorrect',
                'planPending' => 'planPending',
                'planCreated' => 'planCreated',
                'workOrderissued' => 'workOrderissued',
                'ImplementStarted' => 'ImplementStarted',
                'Project_plan_verified' => 'Project_plan_verified',
                'physcialProgress7days'        => 'physcialProgress7days',
                'physcialProgress8to15days'    => 'physcialProgress8to15days',
                'physcialProgressMoreThan15days' => 'physcialProgressMoreThan15days'
            ];

           
            if (isset($projectPlanProgressMap[$type])) {
                $data['type'] = $projectPlanProgressMap[$type];
                $key = $projectPlanProgressMap[$type];
                $data['projectPlanProgressList'] = isset($projectPlanProgress['physical_progress'][$key])
                    ? $projectPlanProgress['physical_progress'][$key]
                    : [];
            }
            //=================designDrawing=============
            $designDrawing = $this->designDrawing($whereCondi);
            $designDrawingMap = [
                'distinctDesignDrawing' => 'distinctDesignDrawing',
                'totalDesignDrawing' => 'totalDesignDrawing',
                'pendingDesignDrawing' => 'pendingDesignDrawing',
                'approvedDesignDrawing' => 'approvedDesignDrawing',
                'rejectedDesignDrawing' => 'rejectedDesignDrawing',
                'NoDesignDrawing' => 'NoDesignDrawing'
            ];
            if (isset($designDrawingMap[$type])) {
                $data['type'] = $designDrawingMap[$type];
                $data['designDrawingList'] = $designDrawing[$designDrawingMap[$type]];
            }
            //====================contactInformation=============
            $contactInformation = $this->contactInformation($whereCondi);
            $contactInformationMap = [
                'Directory' => 'Directory',
                'nodalOfficer' => 'nodalOfficer',
                'financeOfficer' => 'financeOfficer',
                'engineer' => 'engineer',
                'contractor' => 'contractor',
                'consultant' => 'consultant'
            ];
            if (isset($contactInformationMap[$type])) {
                $data['type'] = $type;
                $key = $contactInformationMap[$type];
                $data['contactInformationList'] = $contactInformation[$key];
            }

            //===================== Manpower & Machinery =================
            $manpowerMachinery = $this->manpowerMachinery($whereCondi);
            $manpowerMachineryMap = [
                'mMCreated' => 'mMCreated',
                'mMPending' => 'mMPending',
                'mMUpdated7Days' => 'mMUpdated7Days'
            ];
            if (isset($manpowerMachineryMap[$type])) {
                $data['type'] = $type;
                $key = $manpowerMachineryMap[$type];
                $data['manpowerMachineryList'] = $manpowerMachinery[$key];
            }

            //  ======================= Land Acquisition ======================== 
            $landAcquisition = $this->landAcquisition($whereCondi);

            $landAcquisitionMap = [
                'LARequired'         => 'lARequired',
                'LAStatusStarted'    => 'LAStatusStarted',
                'LAStatusToBeStarted' => 'LAStatusToBeStarted',
                'LAStatusPending'    => 'LAStatusPending',
                'LATypePublic'       => 'LATypePublic',
                'LATypePrivate'      => 'LATypePrivate',
                'LATypeBoth'         => 'LATypeBoth',
                'LAArea'             => 'LAArea',
                'AquisitionAmount'   => 'AquisitionAmount',
                'CompensationAmount' => 'CompensationAmount',
                'LAProgress'         => 'LAProgress'
            ];
            if (isset($landAcquisitionMap[$type])) {
                $data['type'] = $type;
                $data['landAcquisitionList'] = $landAcquisition[$landAcquisitionMap[$type]];
            }

            //================ Remark =======================

            $remark = $this->remark($whereCondi);
            $remarkMap = [
                'allRemark' => 'allRemark',
                'NoRemark7'  => 'noRemark7Days',
                'NoRemark15' => 'noRemark15Days'
            ];
            if (isset($remarkMap[$type])) {
                $data['type'] = $type;
                $data['RemarkList'] = $remark[$remarkMap[$type]];
            }
            // if($this->input->post('type')== 'NoRemark7'){
            //     $data['type']='NoRemark7';
            //     $remark = $this->remark();
            //     $data['RemarkList'] = $remark['noRemark7Days'];
            // }
            // if($this->input->post('type')== 'NoRemark15'){
            //     $data['type']='NoRemark15';
            //     $remark = $this->remark();
            //     $data['RemarkList'] = $remark['noRemark15Days'];
            // }
        }

        return  $this->load->view('summary-dashboard/inspection-modal-data', $data);
    }



    public function loadDocumentDataCount($documentType = '', $limit = 6, $Filter = array())
    {  
       
        $userId = $this->session->userdata('cv_user_id');
        // Build WHERE condition safely
        $whereCondi = " AND p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = '$userId' AND allowed_status = 1)";

       if ($this->input->post('department_id')) {
            $deptId = (int)$this->input->post('department_id'); 
            $whereCondi .= " AND (p.project_department_id = {$deptId} OR p.executing_agency_id = {$deptId})";
        }

        // Fix for Project ID block
        if ($this->input->post('project_id')) {
            $projectId = (int)$this->input->post('project_id');
            $whereCondi .= " AND p.project_id = {$projectId}";
        }

        if (isset($Filter['department_id']) && !empty($Filter['department_id'])) {
            $deptId = (int)$Filter['department_id']; // cast to int for safety
            $whereCondi .= " AND (p.project_department_id = {$deptId} OR p.executing_agency_id = {$deptId})";
        }

        if (isset($Filter['project_id']) && !empty($Filter['project_id'])) {
            $projectId = (int)$Filter['project_id']; // cast to int for safety
            $whereCondi .= " AND p.project_id = {$projectId}";
        }
        $sqlAllSummary = " 
                        -- ================= Division Committee =================
                        SELECT 'Division Committee' AS category,
                            COUNT(DISTINCT p.project_id) AS total_projects,
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NOT NULL AND d.doc_field_value != '' THEN p.project_id END) AS uploaded,
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NULL OR d.doc_field_value = '' THEN p.project_id END) AS pending
                        FROM tbl_project p
                        LEFT JOIN tbl_project_docs d 
                            ON p.project_id = d.project_id 
                            AND d.doc_field_name = 'divisonal_committee_doc_arr' 
                            AND d.is_delete = 0
                        WHERE p.division_committee_approval = 1 AND p.is_deleted = 0 $whereCondi

                        UNION ALL

                        -- ================= CS Committee =================
                        SELECT 'CS Committee' AS category,
                            COUNT(DISTINCT p.project_id),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NOT NULL AND d.doc_field_value != '' THEN p.project_id END),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NULL OR d.doc_field_value = '' THEN p.project_id END)
                        FROM tbl_project p
                        LEFT JOIN tbl_project_docs d 
                            ON p.project_id = d.project_id 
                            AND d.doc_field_name = 'cs_committee_doc_arr' 
                            AND d.is_delete = 0
                        WHERE p.committee_approval = 1 AND p.is_deleted = 0 $whereCondi

                        UNION ALL

                        -- ================= Mantri Parishad Approval =================
                        SELECT 'Mantri Parishad Approval' AS category,
                            COUNT(DISTINCT p.project_id),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NOT NULL AND d.doc_field_value != '' THEN p.project_id END),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NULL OR d.doc_field_value = '' THEN p.project_id END)
                        FROM tbl_project p
                        LEFT JOIN tbl_project_docs d 
                            ON p.project_id = d.project_id 
                            AND d.doc_field_name = 'mantri_parishad_doc_arr' 
                            AND d.is_delete = 0
                        WHERE p.mantri_approval = 1 AND p.is_deleted = 0 $whereCondi

                        UNION ALL

                        -- ================= SFC/EFC/PSC Approvals =================
                        SELECT 'SFC/EFC/PSC Approvals' AS category,
                            COUNT(DISTINCT p.project_id),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NOT NULL AND d.doc_field_value != '' AND d.is_delete = 0 THEN p.project_id END),
                            COUNT(DISTINCT CASE WHEN (d.doc_field_value IS NULL OR d.doc_field_value = '' OR d.is_delete = 1) THEN p.project_id END)
                        FROM tbl_project p
                        LEFT JOIN tbl_project_docs d  
                            ON p.project_id = d.project_id  
                            AND d.doc_field_name = 'sfc_efc_psc_doc_arr'
                            AND d.is_delete = 0
                        WHERE p.sfc_efc_psc_approvals = 1 AND p.is_deleted = 0 $whereCondi

                        UNION ALL

                        -- ================= DPR Status =================
                        SELECT 'DPR Status' AS category,
                            COUNT(DISTINCT p.project_id),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NOT NULL AND d.doc_field_value != '' AND d.is_delete = 0 THEN p.project_id END),
                            COUNT(DISTINCT CASE WHEN (d.doc_field_value IS NULL OR d.doc_field_value = '' OR d.is_delete = 1) THEN p.project_id END)
                        FROM tbl_project p
                        LEFT JOIN tbl_project_docs d  
                            ON p.project_id = d.project_id  
                            AND d.doc_field_name = 'pro_detail_doc_arr' 
                            AND d.is_delete = 0
                        WHERE p.dpr_status = 2 AND p.is_deleted = 0 $whereCondi

                        UNION ALL

                        -- ================= Technical Sanction =================
                        SELECT 'Technical Sanction' AS category,
                            COUNT(DISTINCT p.project_id),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NOT NULL AND d.doc_field_value != '' AND d.is_delete = 0 THEN p.project_id END),
                            COUNT(DISTINCT CASE WHEN (d.doc_field_value IS NULL OR d.doc_field_value = '' OR d.is_delete = 1) THEN p.project_id END)
                        FROM tbl_project p
                        LEFT JOIN tbl_project_docs d  
                            ON p.project_id = d.project_id 
                            AND d.doc_field_name = 'technical_doc_arr' 
                            AND d.is_delete = 0
                        WHERE p.technical_sanction = 1 AND p.is_deleted = 0 $whereCondi

                        UNION ALL

                        -- ================= Administrative Sanction =================
                        SELECT 'Administrative Sanction' AS category,
                            COUNT(DISTINCT p.project_id),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NOT NULL AND d.doc_field_value != '' AND d.is_delete = 0 THEN p.project_id END),
                            COUNT(DISTINCT CASE WHEN (d.doc_field_value IS NULL OR d.doc_field_value = '' OR d.is_delete = 1) THEN p.project_id END)
                        FROM tbl_project p
                        LEFT JOIN tbl_project_docs d 
                            ON p.project_id = d.project_id 
                            AND d.doc_field_name = 'administrative_doc_arr' 
                            AND d.is_delete = 0
                        WHERE p.administrative_sanction = 1 AND p.is_deleted = 0 $whereCondi

                        UNION ALL

                        -- ================= Tender Published =================
                        SELECT 'Tender Published' AS category,
                            COUNT(DISTINCT p.project_id),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NOT NULL AND d.doc_field_value != '' AND d.is_delete = 0 THEN p.project_id END),
                            COUNT(DISTINCT CASE WHEN (d.doc_field_value IS NULL OR d.doc_field_value = '' OR d.is_delete = 1) THEN p.project_id END)
                        FROM tbl_project p
                        LEFT JOIN tbl_project_docs d 
                            ON p.project_id = d.project_id 
                            AND d.doc_field_name = 'tender_published_doc_arr' 
                            AND d.is_delete = 0
                        WHERE p.tender_published = 1 AND p.is_deleted = 0 $whereCondi

                        UNION ALL

                        -- ================= Financial Sanction =================
                        SELECT 'Financial Sanction' AS category,
                            COUNT(DISTINCT p.project_id),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NOT NULL AND d.doc_field_value != '' AND d.is_delete = 0 THEN p.project_id END),
                            COUNT(DISTINCT CASE WHEN (d.doc_field_value IS NULL OR d.doc_field_value = '' OR d.is_delete = 1) THEN p.project_id END)
                        FROM tbl_project p
                        LEFT JOIN tbl_project_docs d 
                            ON p.project_id = d.project_id 
                            AND d.doc_field_name = 'financial_doc_arr' 
                            AND d.is_delete = 0
                        WHERE p.financial_evaluation = 1 AND p.is_deleted = 0 $whereCondi

                        UNION ALL

                        -- ================= LOI Issued =================
                        SELECT 'LOI Issued' AS category,
                            COUNT(DISTINCT p.project_id),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NOT NULL AND d.doc_field_value != '' AND d.is_delete = 0 THEN p.project_id END),
                            COUNT(DISTINCT CASE WHEN (d.doc_field_value IS NULL OR d.doc_field_value = '' OR d.is_delete = 1) THEN p.project_id END)
                        FROM tbl_project p
                        LEFT JOIN tbl_project_docs d  
                            ON p.project_id = d.project_id 
                            AND d.doc_field_name = 'vendor_doc_arr' 
                            AND d.is_delete = 0
                        WHERE p.loi_issued = 1 AND p.is_deleted = 0 $whereCondi

                        UNION ALL

                        -- ================= Agreement Signed =================
                        SELECT 'Agreement Signed' AS category,
                            COUNT(DISTINCT p.project_id),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NOT NULL AND d.doc_field_value != '' AND d.is_delete = 0 THEN p.project_id END),
                            COUNT(DISTINCT CASE WHEN (d.doc_field_value IS NULL OR d.doc_field_value = '' OR d.is_delete = 1) THEN p.project_id END)
                        FROM tbl_project p
                        LEFT JOIN tbl_project_docs d  
                            ON p.project_id = d.project_id 
                            AND d.doc_field_name = 'agreement_doc_arr' 
                            AND d.is_delete = 0
                        WHERE p.agreement_signed = 1 AND p.is_deleted = 0 $whereCondi

                        UNION ALL

                        -- ================= Work Order Issued =================
                        SELECT 'Work Order Issued' AS category,
                            COUNT(DISTINCT p.project_id),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NOT NULL AND d.doc_field_value != '' AND d.is_delete = 0 THEN p.project_id END),
                            COUNT(DISTINCT CASE WHEN (d.doc_field_value IS NULL OR d.doc_field_value = '' OR d.is_delete = 1) THEN p.project_id END)
                        FROM tbl_project p
                        LEFT JOIN tbl_project_docs d  
                            ON p.project_id = d.project_id 
                            AND d.doc_field_name = 'work_order_doc_arr' 
                            AND d.is_delete = 0
                        WHERE p.work_order_issued = 1 AND p.is_deleted = 0 $whereCondi
                    ";

        $data['AllSummary'] = $this->CommonMdl->rawQueryObj($sqlAllSummary);


        $sqlProjectPhotoAndVideo = "SELECT
                                            SUM(CASE WHEN dd.project_id IS NOT NULL THEN 1 ELSE 0 END) AS uploaded_count,
                                            SUM(CASE WHEN dd.project_id IS NULL THEN 1 ELSE 0 END) AS pending_count
                                        FROM tbl_project p
                                        JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                                        LEFT JOIN tbl_project_photo dd ON p.project_id = dd.project_id
                                        WHERE p.is_deleted = 0 $whereCondi";
        $data['ProjectPhotoAndVideoData'] = $this->CommonMdl->rawQueryObj($sqlProjectPhotoAndVideo);


        // ========================  Project Location KML    STATUS  ===================================

        $sqlProjectKML = "SELECT p.project_id,p.project_title ,a.agency_name,
                                    CASE WHEN dd.project_id IS NOT NULL THEN 'Uploaded' ELSE 'Pending'
                                    END AS status, dd.location_file_type ,dd.location_data , dd.created_on AS created_on,u.user_full_name AS created_by

                                FROM  tbl_project p
                                 JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                                LEFT JOIN    tbl_project_location_mapping dd    ON p.project_id = dd.project_id
                                 LEFT JOIN tbl_user u ON dd.created_by = u.user_id
                                WHERE    p.is_deleted = 0  $whereCondi";
        $data['ProjectKMLData'] = $this->CommonMdl->rawQueryObj($sqlProjectKML);






        return $data;
    }
    public function OnclickAjax()
    {
        $project_id = $this->input->post('project_id');
        $type = $this->input->post('type');
        $allRemarksUsingProjectId = $this->allRemarksUsingProjectId($project_id);
        if ($type == 'lastRemark') {
            $data['type'] = $type;
            $data['lastRemarkList'] = $allRemarksUsingProjectId;
        }

        $allManMachineryUsingProjectId = $this->allManMachineryUsingProjectId($project_id);
        if ($type == 'manmachinery') {
            $data['type'] = $type;
            $data['ManMachineryList'] = $allManMachineryUsingProjectId;
        }
        $designDrawing = $this->designDrawing($project_id);
        if ($type == 'total_designDrawing') {
            $data['type'] = $type;
            $data['designDrawingList'] = $designDrawing['totalDesignDrawing'];
        }
        if ($type == 'pendingDesignDrawing') {
            $data['type'] = $type;
            $data['designDrawingList'] = $designDrawing['pendingDesignDrawing'];
        }
        if ($type == 'approvedDesignDrawing') {
            $data['type'] = $type;
            $data['designDrawingList'] = $designDrawing['approvedDesignDrawing'];
        }
        if ($type == 'rejectedDesignDrawing') {
            $data['type'] = $type;
            $data['designDrawingList'] = $designDrawing['rejectedDesignDrawing'];
        }


        $allKMLUsingProjectId = $this->allKMLUsingProjectId($project_id);
        if ($type == 'total_kml') {
            $data['type'] = $type;
            $data['totalKMLList'] = $allKMLUsingProjectId;
        }



        return  $this->load->view('summary-dashboard/inspection-modal-data', $data);
    }


    // ===========================Media Dashboard==================================
    public function mediaDashboard($whereCondi = '')
    {
        $this->load->model('Media_dashboard_model');
        $userId = $this->session->userdata('cv_user_id');

        $whereCondi .= " AND p.is_deleted = 0 
                    AND p.project_id IN (
                        SELECT project_id 
                        FROM tbl_user_project 
                        WHERE user_id = " . $this->db->escape($userId) . " 
                        AND allowed_status = 1
                    )";

        // echo $whereCondi;
        $totalProject = "
        SELECT 
            d.district_name,
            p.*,
            b.agency_name as department,
            a.agency_name as agency,
            IFNULL(pp.uploadedByPMIS, 0) AS uploadedByPMIS,
            IFNULL(pp.uploadedByMobile, 0) AS uploadedByMobile,
            IFNULL(pa.uploadedInActivityTotal, 0) AS uploadedInActivityTotal,
            IFNULL(pp.last_photo_date,'N/A') as last_photo_date,
            IFNULL(pp.days_since_last_photo,'No Photos') as days_since_last_photo,
            IFNULL(pp.photos_0_7_days, 0) AS photos_0_7_days,
            IFNULL(pp.photos_7_15_days, 0) AS photos_7_15_days,
            IFNULL(pp.photos_15_plus_days, 0) AS photos_15_plus_days
        FROM tbl_project p
        JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
        JOIN tbl_agency b ON b.agency_id = p.project_department_id
        JOIN tbl_districts d ON d.id = p.project_districts_id
        LEFT JOIN (
            SELECT 
                project_id,
                SUM(CASE WHEN photo_name != '' AND (photo_latitude = '' OR photo_longitude = '') AND is_deleted = 0 THEN 1 ELSE 0 END) AS uploadedByPMIS,
                SUM(CASE WHEN photo_name != '' AND photo_latitude != '' AND photo_longitude != '' AND is_deleted = 0 THEN 1 ELSE 0 END) AS uploadedByMobile,
                 max(created_on) AS last_photo_date,
                 DATEDIFF(CURDATE(),max(created_on)) as days_since_last_Photo,
                 SUM(CASE WHEN DATEDIFF(CURDATE(), created_on) <= 7 THEN 1 ELSE 0 END) AS photos_0_7_days,
                SUM(CASE WHEN DATEDIFF(CURDATE(), created_on) > 7 AND DATEDIFF(CURDATE(), created_on) <= 15 THEN 1 ELSE 0 END) AS photos_7_15_days,
                SUM(CASE WHEN DATEDIFF(CURDATE(), created_on) > 15 THEN 1 ELSE 0 END) AS photos_15_plus_days

            FROM tbl_project_photo
            where is_deleted=0
            GROUP BY project_id
        ) pp ON pp.project_id = p.project_id
        LEFT JOIN (
            SELECT 
                project_id,
                SUM(
                    (CASE WHEN activity_image1 != '' AND activity_delete_status = 'no' THEN 1 ELSE 0 END) +
                    (CASE WHEN activity_image2 != '' AND activity_delete_status = 'no' THEN 1 ELSE 0 END) +
                    (CASE WHEN activity_image3 != '' AND activity_delete_status = 'no' THEN 1 ELSE 0 END) +
                    (CASE WHEN activity_image4 != '' AND activity_delete_status = 'no' THEN 1 ELSE 0 END) +
                    (CASE WHEN activity_image5 != '' AND activity_delete_status = 'no' THEN 1 ELSE 0 END)
                ) AS uploadedInActivityTotal
            FROM tbl_project_task_activity
            GROUP BY project_id
        ) pa ON pa.project_id = p.project_id
        WHERE 1 $whereCondi
        GROUP BY p.project_id
        ORDER BY  p.project_title
        ";
        $data['total_project'] = $this->CommonMdl->rawQueryObj($totalProject);


        // $data['total_project'] = $this->Media_dashboard_model->getProjects($userId); 
        //project under mexecution
        $sql = "
            SELECT dist.district_name,a.agency_name as department,b.agency_name as agency, p.*,
         DATEDIFF(CURDATE(), p.work_order_issued_date) AS days_since_issued,DATEDIFF(CURDATE(), p.agreement_date) AS days_since_agreement
            FROM tbl_project p
            JOIN tbl_agency a on a.agency_id = p.project_department_id
            JOIN tbl_agency b on b.agency_id = p.executing_agency_id
            LEFT JOIN tbl_districts dist ON dist.id = p.project_districts_id
            where p.physical_progress > 0 and 
            p.physical_progress < 100 and
            p.work_order_issued= 1 $whereCondi
        ";
        $data['projects_under_execution'] = $this->CommonMdl->rawQueryObj($sql);

        // no photo 
        $nophoto = "SELECT 
            d.district_name,
            a.agency_name AS department,
            b.agency_name AS agency,
            p.*,
            DATEDIFF(CURDATE(), p.work_order_issued_date) AS days_since_issued,
            DATEDIFF(CURDATE(), p.agreement_date) AS days_since_agreement
        FROM tbl_project p
        LEFT JOIN tbl_project_photo pp ON pp.project_id = p.project_id AND pp.is_deleted = 0
        JOIN tbl_agency a ON a.agency_id = p.project_department_id
        JOIN tbl_agency b ON b.agency_id = p.executing_agency_id
        JOIN tbl_districts d ON d.id = p.project_districts_id
        WHERE p.work_order_issued = 1
        AND pp.project_id IS NULL $whereCondi";
        $data['Nophoto'] = $this->CommonMdl->rawQueryObj($nophoto);



        $data['totalMedia'] = $this->Media_dashboard_model->getProjectPhotoOverview($userId);


        $count_photo_web = "
                    SELECT count(*) as count_photo_web
            FROM tbl_project_photo pp
            JOIN tbl_project p ON p.project_id = pp.project_id
            WHERE pp.is_deleted = 0
            AND pp.photo_name != ''
            AND (pp.photo_latitude = '' OR pp.photo_longitude = '') $whereCondi
        ";
        $data['count_photo_web'] = $this->CommonMdl->rawQueryObj($count_photo_web);

        $count_photo_mobile = "
                    SELECT count(*) as count_photo_mobile
            FROM tbl_project_photo pp
            JOIN tbl_project p ON p.project_id = pp.project_id
            WHERE pp.is_deleted = 0
           AND pp.photo_name != ''
            AND pp.photo_latitude != ''
            AND pp.photo_longitude != '' $whereCondi
        ";
        $data['count_photo_mobile'] = $this->CommonMdl->rawQueryObj($count_photo_mobile);

        // $data['count_photo_mobile'] = $this->Media_dashboard_model->getStats($userId)['count_photo_mobile'];


        $count_photo_activity = "
                    SELECT 
                SUM(
                    (CASE WHEN ta.activity_image1 != '' THEN 1 ELSE 0 END) +
                    (CASE WHEN ta.activity_image2 != '' THEN 1 ELSE 0 END) +
                    (CASE WHEN ta.activity_image3 != '' THEN 1 ELSE 0 END) +
                    (CASE WHEN ta.activity_image4 != '' THEN 1 ELSE 0 END) +
                    (CASE WHEN ta.activity_image5 != '' THEN 1 ELSE 0 END)
                ) AS total_activity_photos
            FROM tbl_project_task_activity ta
            JOIN tbl_project p ON p.project_id = ta.project_id
            WHERE  ta.activity_delete_status = 'no' $whereCondi
        ";
        $data['count_photo_activity'] = $this->CommonMdl->rawQueryObj($count_photo_activity);
        // $data['count_photo_activity'] = $this->Media_dashboard_model->getStats($userId)['count_photo_activity'];

        $data['totalMediaCount'] = (int)$data['count_photo_web'][0]->count_photo_web + (int)$data['count_photo_mobile'][0]->count_photo_mobile + (int)$data['count_photo_activity'][0]->total_activity_photos;

        // media uploaded today
        $uploadedToday = "SELECT 
                d.district_name,
            a.agency_name AS department,
                p.project_id,
                b.agency_name AS agency,
                p.project_title,
                p.physical_progress,
                COUNT(pp.project_id) AS total_media,
                SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) <= 7 THEN 1 ELSE 0 END) AS media_0_8_days,
                SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) > 7 AND DATEDIFF(CURDATE(), pp.created_on) <= 15 THEN 1 ELSE 0 END) AS media_8_15_days,
                SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) > 15 THEN 1 ELSE 0 END) AS media_15_plus_days
            FROM tbl_project p
            JOIN tbl_project_photo pp ON pp.project_id = p.project_id
            JOIN tbl_agency a ON a.agency_id = p.project_department_id
            JOIN tbl_agency b ON b.agency_id = p.executing_agency_id
            JOIN tbl_districts d ON d.id = p.project_districts_id
            WHERE pp.is_deleted = 0
            AND p.work_order_issued = 1
            AND DATEDIFF(CURDATE(), pp.created_on) <= 0 $whereCondi
            GROUP BY p.project_id";
        $data['uploaded_today'] = $this->CommonMdl->rawQueryObj($uploadedToday);

        //list_pending_7_days
        $list_pending_7_days = "SELECT 
                                d.district_name,
                                a.agency_name AS department,
                                p.project_id,
                                b.agency_name AS agency,
                                p.project_title,
                                p.physical_progress,
                                COUNT(pp.project_id) AS total_media,
                                -- Range: 1 to 7 days ago
                                SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) BETWEEN 1 AND 7 THEN 1 ELSE 0 END) AS media_1_7_days,
                                -- Range: 8 to 15 days ago
                                SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) BETWEEN 8 AND 15 THEN 1 ELSE 0 END) AS media_8_15_days,
                                -- Range: More than 15 days ago
                                SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) > 15 THEN 1 ELSE 0 END) AS media_15_plus_days
                            FROM tbl_project p
                            JOIN tbl_project_photo pp ON pp.project_id = p.project_id
                            JOIN tbl_agency a ON a.agency_id = p.project_department_id
                            JOIN tbl_agency b ON b.agency_id = p.executing_agency_id
                            JOIN tbl_districts d ON d.id = p.project_districts_id
                            WHERE pp.is_deleted = 0
                                AND p.work_order_issued = 1
                                -- This line excludes today (0) and limits to the last 7 days excluding today
                                AND DATEDIFF(CURDATE(), pp.created_on) != 0
                                AND DATEDIFF(CURDATE(), pp.created_on) >= 1 
                                AND DATEDIFF(CURDATE(), pp.created_on) <= 6
                                AND NOT EXISTS (
                                    SELECT 1 
                                    FROM tbl_project_photo pp2
                                    WHERE pp2.project_id = p.project_id
                                    AND pp2.is_deleted = 0
                                    AND DATEDIFF(CURDATE(), pp2.created_on) = 0
                                )
                                $whereCondi
                            GROUP BY p.project_id";
        $data['list_pending_7_days'] = $this->CommonMdl->rawQueryObj($list_pending_7_days);

        //list_pending_15_days
        $list_pending_15_days = "SELECT 
                d.district_name,
            a.agency_name AS department,
                p.project_id,
                b.agency_name AS agency,
                p.project_title,
                p.physical_progress,
                COUNT(pp.project_id) AS total_media,
                SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) <= 7 THEN 1 ELSE 0 END) AS media_0_8_days,
                SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) > 7 AND DATEDIFF(CURDATE(), pp.created_on) <= 15 THEN 1 ELSE 0 END) AS media_8_15_days,
                SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) > 15 THEN 1 ELSE 0 END) AS media_15_plus_days
            FROM tbl_project p
            JOIN tbl_project_photo pp ON pp.project_id = p.project_id
            JOIN tbl_agency a ON a.agency_id = p.project_department_id
            JOIN tbl_agency b ON b.agency_id = p.executing_agency_id
            JOIN tbl_districts d ON d.id = p.project_districts_id
            WHERE pp.is_deleted = 0
            AND p.work_order_issued = 1
             
            AND DATEDIFF(CURDATE(), pp.created_on) > 7
            AND NOT EXISTS (
                SELECT 1 
                FROM tbl_project_photo pp2
                WHERE pp2.project_id = p.project_id
                AND pp2.is_deleted = 0
                AND DATEDIFF(CURDATE(), pp2.created_on) BETWEEN 0 AND 6
            )
             $whereCondi
            GROUP BY p.project_id
            HAVING media_0_8_days = 0;";
        $data['list_pending_15_days'] = $this->CommonMdl->rawQueryObj($list_pending_15_days);

        // print_data($data['list_pending_15_days'] );
        return $data;
    }
    // ===========================Fund Summary ==================================

    public function fundingAgencyProjectList($whereCondi = '')
    {
        $userId = $this->session->userdata('cv_user_id');

        $whereCondi .= " AND p.is_deleted = 0 
                            AND p.project_id IN (
                                SELECT project_id 
                                FROM tbl_user_project 
                                WHERE user_id = '$userId' 
                                AND allowed_status = 1
                            )";

        $sql = "
                SELECT 
                    p.project_id,
                    p.project_title,
                    COALESCE(d.fund_sanctioned_amount,0) AS fund_sanctioned_amount,
                    a.agency_name,
                    b.agency_name as agency,
                    a.agency_role_id,
                    dept.agency_name AS department_name,
                    dist.district_name
                FROM tbl_project p
                LEFT JOIN tbl_project_donar_agency_mapping d ON d.project_id = p.project_id AND d.agency_id > 0
                LEFT JOIN tbl_agency a ON a.agency_id = d.agency_id
                LEFT JOIN tbl_agency dept ON dept.agency_id = p.project_department_id
                LEFT JOIN tbl_agency b ON b.agency_id = p.executing_agency_id
                LEFT JOIN tbl_districts dist ON dist.id = p.project_districts_id
                WHERE p.project_status = 1
                $whereCondi
                ORDER BY p.project_id
            ";

        $result = $this->CommonMdl->rawQueryObj($sql);
        // echo($result);

        // ================= INITIALIZE =================

        $data = [
            'department' => ['projects' => [], 'count' => 0, 'amount' => 0],
            'simhastha'  => ['projects' => [], 'count' => 0, 'amount' => 0],
            'ppp'        => ['projects' => [], 'count' => 0, 'amount' => 0],
            'amrut'      => ['projects' => [], 'count' => 0, 'amount' => 0],
            'csr'        => ['projects' => [], 'count' => 0, 'amount' => 0],
            'mandir'     => ['projects' => [], 'count' => 0, 'amount' => 0],
            'other'      => ['projects' => [], 'count' => 0, 'amount' => 0],
        ];

        if (!empty($result)) {

            foreach ($result as $row) {

                $amount = (float)$row->fund_sanctioned_amount;

                $project = [
                    'project_id'    => $row->project_id,
                    'project_title' => $row->project_title,
                    'agency'        => $row->agency_name,
                    'agenceis'      => $row->agency,
                    'department'    => $row->department_name,
                    'district'      => $row->district_name,
                    'amount'        => $amount
                ];

                // ================= DEPARTMENT =================
                if ($row->agency_role_id == 4) {

                    $data['department']['projects'][] = $project;
                    $data['department']['count']++;
                    $data['department']['amount'] += $amount;
                } else {

                    $agencyName = trim((string)$row->agency_name);

                    if ($agencyName == 'Simhastha Fund') {
                        $key = 'simhastha';
                    } elseif ($agencyName == 'Public Private Partnership') {
                        $key = 'ppp';
                    } elseif ($agencyName == 'Amrut') {
                        $key = 'amrut';
                    } elseif ($agencyName == 'CSR Fund') {
                        $key = 'csr';
                    } elseif ($agencyName == 'Mandir Fund') {
                        $key = 'mandir';
                    } else {
                        $key = 'other';
                    }

                    $data[$key]['projects'][] = $project;
                    $data[$key]['count']++;
                    $data[$key]['amount'] += $amount;
                }
            }
        }

        // ================= Convert Amount to Crores =================
        foreach ($data as $key => $value) {
            $data[$key]['amount_crore'] = round($value['amount'] / 10000000, 2);
        }
        // print_data($data);
        return $data;
    }

    public function fundSanction($whereCondi = '')
    {
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi .= " AND p.is_deleted=0 and p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = '$userId' AND allowed_status = 1)";


        $sqlProjects = "
            SELECT 
                p.project_id,
                p.project_title,
                d.fund_sanctioned_amount,
                d.agency_id,
                a.agency_name,
                a.agency_role_id,
                dept.agency_name AS department_name,
                dist.district_name
            FROM tbl_project p
            LEFT JOIN tbl_project_donar_agency_mapping d 
                ON d.project_id = p.project_id AND d.agency_id > 0
            LEFT JOIN tbl_agency a 
                ON a.agency_id = d.agency_id
            LEFT JOIN tbl_agency dept 
                ON dept.agency_id = p.project_department_id
            LEFT JOIN tbl_districts dist 
                ON dist.id = p.project_districts_id
            WHERE p.project_status = 1 
                AND p.is_deleted = 0
                $whereCondi
            ORDER BY a.agency_id, p.project_id
        ";

        $projectDataArr = $this->CommonMdl->rawQueryObj($sqlProjects);

        $fundingAgencyArr = [];
        $fundingAgencyArr['department_cnt'] = 0;
        $fundingAgencyArr['department'] = 0;
        $fundingAgencyArr['department_projects'] = [];
        $fundingAgencyArr['donor_agency'] = [];

        if (!empty($projectDataArr)) {
            foreach ($projectDataArr as $proj) {
                $projArr = [
                    'project_id' => $proj->project_id,
                    'project_title' => $proj->project_title,
                    'fund_sanctioned_amount' => (float)$proj->fund_sanctioned_amount,
                    'department_name' => $proj->department_name,
                    'agency_name' => $proj->agency_name,
                    'district_name' => $proj->district_name
                ];

                if ($proj->agency_role_id == 4) { // Department
                    $fundingAgencyArr['department'] += (float)$proj->fund_sanctioned_amount;
                    $fundingAgencyArr['department_cnt'] += 1;
                    $fundingAgencyArr['department_projects'][] = $projArr;
                } else { // Donor agency
                    $agencyId = $proj->agency_id;
                    if (!isset($fundingAgencyArr['donor_agency'][$agencyId])) {
                        $fundingAgencyArr['donor_agency'][$agencyId] = [
                            'agency_name' => $proj->agency_name,
                            'agency_id' => $agencyId,
                            'agency_amount' => 0,
                            'agency_cnt' => 0,
                            'projects' => []
                        ];
                    }

                    $fundingAgencyArr['donor_agency'][$agencyId]['agency_amount'] += (float)$proj->fund_sanctioned_amount;
                    $fundingAgencyArr['donor_agency'][$agencyId]['agency_cnt'] += 1;
                    $fundingAgencyArr['donor_agency'][$agencyId]['projects'][] = $projArr;
                }
            }
        }

        // Reset donor_agency to numeric array
        $fundingAgencyArr['donor_agency'] = array_values($fundingAgencyArr['donor_agency']);

        // Assign to data
        $data['fundingAgencyArr'] = $fundingAgencyArr;
        print_data($data['fundingAgencyArr']);



        $allocated = "SELECT distinct pdam.project_id, SUM(pdam.fund_sanctioned_amount) AS allocated_amount, p.project_title
                from tbl_project_donar_agency_mapping pdam
                join tbl_project p ON p.project_id = pdam.project_id
                 where 1 $whereCondi group by pdam.project_id";
        $data['allocated'] = $this->CommonMdl->rawQueryObj($allocated);

        $utilized = "SELECT distinct pau.project_id,sum(pau.uc_amount) as utilized_amount
                from tbl_project_agency_uc pau
                join tbl_project p ON p.project_id = pau.project_id
                 where 1 $whereCondi group by pau.project_id";
        $data['utilized'] = $this->CommonMdl->rawQueryObj($utilized);

        $released = "SELECT distinct pfdp.project_id,sum(pfdp.project_process_amount) as released_amount
                from tbl_project_wise_fund_demand_process pfdp
                join tbl_project p ON p.project_id = pfdp.project_id
                 where 1 $whereCondi group by pfdp.project_id";
        $data['released'] = $this->CommonMdl->rawQueryObj($released);


        return $data;
    }

    // =============================Demand / Process===============================

    public function demandAndProcess($whereCondi = '')
    {
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi .= " AND p.is_deleted=0 and p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = '$userId' AND allowed_status = 1)";
        $sql = " SELECT 
                        distinct
                            p.project_id,d.district_name,a.agency_name as agency, b.agency_name as department,p.project_title,
                            SUM(pfdp.project_demand_amount) AS demand_raised,SUM(pfdp.project_process_amount) AS demand_processed
                        FROM tbl_project_wise_fund_demand_process pfdp
                        JOIN tbl_fund_demand fd ON fd.id =pfdp.fund_demand_id and fd.is_deleted=0
                        JOIN tbl_project p ON p.project_id = pfdp.project_id
                        JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                        JOIN tbl_agency b ON b.agency_id = p.project_department_id
                        JOIN tbl_districts d ON d.id = p.project_districts_id";
        $demandRaised = "$sql WHERE fd.status IN (1,2) $whereCondi GROUP BY pfdp.project_id, p.project_title";
        $data['demandRaised'] = $this->CommonMdl->rawQueryObj($demandRaised);

        $demandProcessed = "$sql WHERE fd.status=2 $whereCondi GROUP BY pfdp.project_id, p.project_title ";
        $data['demandProcessed'] = $this->CommonMdl->rawQueryObj($demandProcessed);
        $sql2 = "SELECT p.project_id,d.district_name,a.agency_name as agency, b.agency_name as department,p.project_title,pcu.contact_user_name,pcu.contact_user_mobile
                    FROM tbl_project p
                    LEFT JOIN tbl_project_wise_fund_demand_process pfdp ON p.project_id = pfdp.project_id
                    JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                    JOIN tbl_agency b ON b.agency_id = p.project_department_id
                    JOIN tbl_districts d ON d.id = p.project_districts_id
                    join tbl_project_donar_agency_mapping pdam ON pdam.project_id=p.project_id
                    LEFT JOIN (
                                SELECT project_id, contact_user_name,contact_user_mobile
                                FROM tbl_project_contact_user
                                WHERE contact_user_officer_type = 'Nodal Officer'
                                GROUP BY project_id
                            ) pcu ON pcu.project_id = p.project_id
                    ";
        $noDemandRaised = "$sql2 WHERE pfdp.project_id IS NULL and pdam.agency_id=223 $whereCondi";
        $data['noDemandRaised'] = $this->CommonMdl->rawQueryObj($noDemandRaised);
        $noDemandProcessed = "$sql2 WHERE pfdp.project_id IS NULL and pdam.agency_id=223 $whereCondi";
        $data['noDemandProcessed'] = $this->CommonMdl->rawQueryObj($noDemandProcessed);

        return $data;
    }

    //=================== UC =====================
    public function uc($whereCondi = '')
    {
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi .= " AND p.is_deleted=0 and p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = '$userId' AND allowed_status = 1)";

        $sql = "SELECT  p.project_id,d.district_name,a.agency_name as agency, b.agency_name as department,p.project_title,
                          IFNULL(donor_mapping.total_sanctioned, 0) AS total_fund_sanctioned,
                        (
                            IFNULL(sim_data.sim_demand,0)
                            + IFNULL(non_sim_demand.demand,0)
                        ) AS total_demand,

                        (
                            IFNULL(sim_data.sim_process,0)
                            + IFNULL(non_sim_process.process,0)
                        ) AS total_process,

                        (
                            IFNULL(sim_uc.total_uc,0)
                            + IFNULL(non_sim_uc.total_uc,0)
                        ) AS total_uc_released,

                        IFNULL(uc_count.total_uc_count,0) AS total_uc_count,
                        uc_count.last_uc_created_on AS last_uc_created_on

                    FROM tbl_project p

                    LEFT JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                    LEFT JOIN tbl_agency b ON b.agency_id = p.project_department_id
                    JOIN tbl_districts d ON d.id = p.project_districts_id

                    LEFT JOIN (
                        SELECT 
                            project_id, 
                            SUM(fund_sanctioned_amount) AS total_sanctioned
                        FROM tbl_project_donar_agency_mapping
                        GROUP BY project_id
                    ) donor_mapping ON donor_mapping.project_id = p.project_id


                    /* ========= DEMAND (Simhasth) ========= */
                   LEFT JOIN ( 
                            SELECT 
                                project_id, 
                                SUM(project_demand_amount) AS sim_demand, 
                                SUM(project_process_amount) AS sim_process 
                            FROM tbl_project_wise_fund_demand_process 
                            WHERE is_deleted = 0 
                            GROUP BY project_id 
                        ) sim_data ON sim_data.project_id = p.project_id


                    /* ========= DEMAND (Non-Simhasth) ========= */
                    LEFT JOIN (
                        SELECT project_id,
                            SUM(CASE WHEN fund_request_type = 1 THEN fund_amount ELSE 0 END) AS demand
                        FROM tbl_project_agency_fund_relase
                        WHERE 1=1
                        
                        GROUP BY project_id
                    ) non_sim_demand ON non_sim_demand.project_id = p.project_id


                    /* ========= PROCESS (Non-Simhasth) ========= */
                    LEFT JOIN (
                        SELECT project_id,
                            SUM(CASE WHEN fund_request_type = 2 THEN fund_amount ELSE 0 END) AS process
                        FROM tbl_project_agency_fund_relase
                        WHERE 1=1
                       
                        GROUP BY project_id
                    ) non_sim_process ON non_sim_process.project_id = p.project_id


                    /* ========= UC (Simhasth) ========= */
                    LEFT JOIN (
                        SELECT project_id,
                            SUM(uc_amount) AS total_uc
                        FROM tbl_project_agency_uc
                        WHERE 1=1
                      
                        GROUP BY project_id
                    ) sim_uc ON sim_uc.project_id = p.project_id


                    /* ========= UC (Non-Simhasth) ========= */
                    LEFT JOIN (
                        SELECT project_id,
                            SUM(uc_amount) AS total_uc
                        FROM tbl_project_agency_uc
                        WHERE 1=1
                        
                        GROUP BY project_id
                    ) non_sim_uc ON non_sim_uc.project_id = p.project_id


                    /* ========= UC COUNT (FILTERED SAME AS AMOUNT) ========= */
                        LEFT JOIN (
                            SELECT project_id,
                                COUNT(id) AS total_uc_count,
                                 MAX(created_on) AS last_uc_created_on
                            FROM tbl_project_agency_uc
                            WHERE 1=1
                            
                            GROUP BY project_id
                        ) uc_count ON uc_count.project_id = p.project_id ";

        $distinctUC = "
                    $sql
                    WHERE IFNULL(uc_count.total_uc_count,0) > 0
                    $whereCondi
                    GROUP BY p.project_id
                    ORDER BY a.agency_name, p.project_title
                ";

        $data['distinctUC'] = $this->CommonMdl->rawQueryObj($distinctUC);


        $TotalUCSubmitted = "
                    $sql
                    WHERE IFNULL(uc_count.total_uc_count,0) > 0
                    $whereCondi
                    ORDER BY a.agency_name, p.project_title
                ";

        $data['TotalUCSubmitted'] = $this->CommonMdl->rawQueryObj($TotalUCSubmitted);

        $ProjectWhereNoUCSubmitted = "
                        $sql
                        WHERE uc_count.project_id IS NULL
                        $whereCondi
                        ORDER BY a.agency_name, p.project_title
                    ";

        $data['ProjectWhereNoUCSubmitted'] = $this->CommonMdl->rawQueryObj($ProjectWhereNoUCSubmitted);
        // print_data($data['ProjectWhereNoUCSubmitted'] );
        return $data;
    }
    //======================= Field Testing ==============
    public function fieldTesting($whereCondi = '')
    {
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi .= " AND p.is_deleted=0 and p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = '$userId' AND allowed_status = 1)";
        $fieldTestingReportsSubmitted = "SELECT distinct p.project_id,p.project_title
                                FROM tbl_project p
                                JOIN tbl_project_testing_allotments pta ON p.project_id = pta.project_id 
                                where 1 $whereCondi";
        $data['fieldTestingReportsSubmitted'] = $this->CommonMdl->rawQueryObj($fieldTestingReportsSubmitted);

        $projectWhereNoTestingReportSubmitted = "SELECT distinct p.project_id,p.project_title,p.project_status
                                        FROM tbl_project p
                                        Left JOIN tbl_project_testing_allotments pta ON p.project_id = pta.project_id
                                        where pta.project_id is null $whereCondi";
        $data['projectWhereNoTestingReportSubmitted'] = $this->CommonMdl->rawQueryObj($projectWhereNoTestingReportSubmitted);
        //  print_data($data['projectWhereNoTestingReportSubmitted'] );
        return $data;
    }
    //========================= KLM =========================
    public function kml($whereCondi = '')
    {
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi .= " AND p.is_deleted=0 and  p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = '$userId' AND allowed_status = 1)";
        $klmUploaded = "SELECT distinct p.project_id,d.district_name,a.agency_name as agency, b.agency_name as department,p.project_title,count(pml.location_data) as kml_count
                    FROM tbl_project p
                    JOIN tbl_project_location_mapping pml ON p.project_id = pml.project_id
                    JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                    JOIN tbl_agency b ON b.agency_id = p.project_department_id
                    JOIN tbl_districts d ON d.id = p.project_districts_id
                    where pml.location_file_type= 'KML' $whereCondi group by p.project_id";
        $data['klmUploaded'] = $this->CommonMdl->rawQueryObj($klmUploaded);

        $klmPending = "SELECT p.project_id,d.district_name,a.agency_name as agency, b.agency_name as department,p.project_title,pcu.contact_user_name,pcu.contact_user_mobile
                        FROM tbl_project p
                        LEFT JOIN tbl_project_location_mapping pml 
                            ON p.project_id = pml.project_id AND pml.location_file_type = 'KML'
                        JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                        JOIN tbl_agency b ON b.agency_id = p.project_department_id
                        JOIN tbl_districts d ON d.id = p.project_districts_id
                        LEFT JOIN (
                                SELECT project_id, contact_user_name,contact_user_mobile
                                FROM tbl_project_contact_user
                                WHERE contact_user_officer_type = 'Nodal Officer'
                                GROUP BY project_id
                            ) pcu ON pcu.project_id = p.project_id
                        WHERE pml.project_id IS NULL $whereCondi
                    ";
        $data['klmPending'] = $this->CommonMdl->rawQueryObj($klmPending);
        return $data;
    }
    public function allKMLUsingProjectId($project_id)
    {
        $userId = $this->session->userdata('cv_user_id');

        $whereCondi = " AND p.is_deleted=0 
                        AND p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = '$userId' AND allowed_status = 1)";

        $allRemarkUsingProjectId = "SELECT distinct  pml.name,
                        pml.location_file_type,
                        pml.location_data,
                        pml.updated_on,
                        DATEDIFF(CURDATE(), pml.updated_on) AS kml_days
                    FROM tbl_project p
                    JOIN tbl_project_location_mapping pml ON p.project_id = pml.project_id
                    JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                    JOIN tbl_agency b ON b.agency_id = p.project_department_id
                    JOIN tbl_districts d ON d.id = p.project_districts_id
                    where pml.location_file_type= 'KML' 
            and pml.project_id = '$project_id' $whereCondi
            ";

        return $this->CommonMdl->rawQueryObj($allRemarkUsingProjectId);
    }

    // ==========================Dependency NOC=======================
    public function dependencyNOC($whereCondi = '')
    {
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi .= " AND p.is_deleted=0 and  p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = '$userId' AND allowed_status = 1)";
        $distinctDependencyCreated = "SELECT distinct p.project_id,d.district_name,a.agency_name as agency, b.agency_name as department,p.project_title,nt.noc_type_name,
                c.agency_name as dependency_department, pn.noc_description,pn.noc_target_date, DATEDIFF(CURDATE(), pn.noc_target_date) as application_days,pn.noc_completion_date,
                pn.noc_document_application,pn.noc_document,pn.noc_remark,pn.noc_status
                                    FROM tbl_project_noc pn
                                    JOIN tbl_project p ON p.project_id = pn.project_id
                                    JOIN tbl_noc_type nt ON nt.id=pn.noc_type
                                    JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                                    JOIN tbl_agency b ON b.agency_id = p.project_department_id
                                    JOIN tbl_agency c ON c.agency_id = pn.dependency_department_id
                                    JOIN tbl_districts d ON d.id = p.project_districts_id
                                    where 1 $whereCondi
                                    ";
        $data['distinctDependencyCreated'] = $this->CommonMdl->rawQueryObj($distinctDependencyCreated);
        $totalDependencyCreated = "SELECT p.project_id,d.district_name,a.agency_name as agency, b.agency_name as department,p.project_title,nt.noc_type_name,
                c.agency_name as dependency_department, pn.noc_description,pn.noc_target_date, DATEDIFF(CURDATE(), pn.noc_target_date) as application_days,pn.noc_completion_date,
                pn.noc_document_application,pn.noc_document,pn.noc_remark,pn.noc_status
                                    FROM tbl_project_noc pn
                                    JOIN tbl_project p ON p.project_id = pn.project_id
                                    JOIN tbl_noc_type nt ON nt.id=pn.noc_type
                                    JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                                    JOIN tbl_agency b ON b.agency_id = p.project_department_id
                                    JOIN tbl_agency c ON c.agency_id = pn.dependency_department_id
                                    JOIN tbl_districts d ON d.id = p.project_districts_id
                                    where 1 $whereCondi
                                    ";
        $data['totalDependencyCreated'] = $this->CommonMdl->rawQueryObj($totalDependencyCreated);
        $totalDependencyCompeted = "SELECT p.project_id,d.district_name,a.agency_name as agency, b.agency_name as department,p.project_title,nt.noc_type_name,
                c.agency_name as dependency_department, pn.noc_description,pn.noc_target_date, DATEDIFF(CURDATE(), pn.noc_target_date) as application_days,pn.noc_completion_date,
                pn.noc_document_application,pn.noc_document,pn.noc_remark,pn.noc_status
                                    FROM tbl_project_noc pn
                                    JOIN tbl_project p ON p.project_id = pn.project_id
                                    JOIN tbl_noc_type nt ON nt.id=pn.noc_type
                                    JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                                    JOIN tbl_agency b ON b.agency_id = p.project_department_id
                                    JOIN tbl_agency c ON c.agency_id = pn.dependency_department_id
                                    JOIN tbl_districts d ON d.id = p.project_districts_id
                                where pn.noc_status=1 $whereCondi";
        $data['totalDependencyCompeted'] = $this->CommonMdl->rawQueryObj($totalDependencyCompeted);
        $totalDependencyPending = "SELECT p.project_id,d.district_name,a.agency_name as agency, b.agency_name as department,p.project_title,nt.noc_type_name,
                c.agency_name as dependency_department, pn.noc_description,pn.noc_target_date, DATEDIFF(CURDATE(), pn.noc_target_date) as application_days,pn.noc_completion_date,
                pn.noc_document_application,pn.noc_document,pn.noc_remark,pn.noc_status
                                    FROM tbl_project_noc pn
                                    JOIN tbl_project p ON p.project_id = pn.project_id
                                    JOIN tbl_noc_type nt ON nt.id=pn.noc_type
                                    JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                                    JOIN tbl_agency b ON b.agency_id = p.project_department_id
                                    JOIN tbl_agency c ON c.agency_id = pn.dependency_department_id
                                    JOIN tbl_districts d ON d.id = p.project_districts_id
                                where pn.noc_status=0 $whereCondi ";
        $data['totalDependencyPending'] = $this->CommonMdl->rawQueryObj($totalDependencyPending);
        $projectWithNODependency = "SELECT p.project_id,d.district_name,a.agency_name as agency, b.agency_name as department,p.project_title,pcu.contact_user_name,pcu.contact_user_mobile
                                FROM tbl_project p
                                Left JOIN tbl_project_noc pn ON p.project_id = pn.project_id
                                 JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                                JOIN tbl_agency b ON b.agency_id = p.project_department_id
                                JOIN tbl_districts d ON d.id = p.project_districts_id
                                LEFT JOIN (
                                        SELECT project_id, contact_user_name,contact_user_mobile
                                        FROM tbl_project_contact_user
                                        WHERE contact_user_officer_type = 'Nodal Officer'
                                        GROUP BY project_id
                                    ) pcu ON pcu.project_id = p.project_id
                                where pn.project_id IS NULL $whereCondi";
        $data['projectWithNODependency'] = $this->CommonMdl->rawQueryObj($projectWithNODependency);

        return $data;
    }



    // public function checkconInarray(){

    //      $con = array();
    //      $con['p.project_id'] = 760;
    //      $con['p.district_id'] = 486;

    //      return $this->projectPlanProgress($con);
    // }

    //========================= Bhumipoojan / Lokarpan ==================
    public function bhumipoojanLokarpan($whereCondi = '')
    {
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi .= " AND p.is_deleted=0 and p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = '$userId' AND allowed_status = 1)";
        $sql = "SELECT  distinct p.project_id,d.district_name,a.agency_name as agency, b.agency_name as department,p.project_title,pbr.document,pbr.event_date,pbr.photos,pbr.remark,
                pbr.status,pbr.status_date
                    FROM tbl_project_bhoomipoojan_records pbr
                    JOIN tbl_project p ON p.project_id = pbr.project_id
                    JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                    JOIN tbl_agency b ON b.agency_id = p.project_department_id
                    JOIN tbl_districts d ON d.id = p.project_districts_id";
        $projectReadyForBhumipoojan = "$sql WHERE pbr.event_type=1 and pbr.status=1 $whereCondi";
        $data['projectReadyForBhumipoojan'] = $this->CommonMdl->rawQueryObj($projectReadyForBhumipoojan);

        $bhumipoojanCompleted = "$sql WHERE pbr.event_type=1 and pbr.status=2 $whereCondi";
        $data['bhumipoojanCompleted'] = $this->CommonMdl->rawQueryObj($bhumipoojanCompleted);

        $projectReadyforLokarpan = "$sql WHERE pbr.event_type=2 and pbr.status=1 $whereCondi";
        $data['projectReadyforLokarpan'] = $this->CommonMdl->rawQueryObj($projectReadyforLokarpan);

        $lokarpanCompleted = "$sql WHERE pbr.event_type=2 and pbr.status=2 $whereCondi";
        $data['lokarpanCompleted'] = $this->CommonMdl->rawQueryObj($lokarpanCompleted);

        $projectwhereBhumipoojanLokarpanNotmarked = "SELECT p.project_id,d.district_name,a.agency_name as agency, b.agency_name as department,p.project_title,pcu.contact_user_name,pcu.contact_user_mobile
                    FROM tbl_project p
                    LEFT JOIN tbl_project_bhoomipoojan_records pbr ON p.project_id = pbr.project_id
                    JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                    JOIN tbl_agency b ON b.agency_id = p.project_department_id
                    JOIN tbl_districts d ON d.id = p.project_districts_id
                    LEFT JOIN (
                            SELECT project_id, contact_user_name,contact_user_mobile
                            FROM tbl_project_contact_user
                            WHERE contact_user_officer_type = 'Nodal Officer'
                            GROUP BY project_id
                        ) pcu ON pcu.project_id = p.project_id
                    WHERE pbr.project_id is null $whereCondi";
        $data['projectwhereBhumipoojanLokarpanNotmarked'] = $this->CommonMdl->rawQueryObj($projectwhereBhumipoojanLokarpanNotmarked);

        return $data;
    }





    //=================Project Plan and Project progress ====================
    public function getProjectId($whereCondi = '')
    {
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi .= " AND p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = '$userId' AND allowed_status = 1)";
        $sql = "SELECT p.project_id,d.district_name,a.agency_name as agency, b.agency_name as department,p.project_title,p.work_order_issued,p.implementation_start,ppa.verified_on,
        DATEDIFF(CURDATE(),ppa.verified_on) as verified_day, u.user_full_name
                        FROM tbl_project p 
                        JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                        JOIN tbl_agency b ON b.agency_id = p.project_department_id
                        JOIN tbl_districts d ON d.id = p.project_districts_id
                        Left JOIN tbl_project_plan_approval ppa ON ppa.project_id =p.project_id
                        Left JOIN tbl_user u ON u.user_id = ppa.verified_by
                        where p.work_order_issued=1 $whereCondi ";
        $projectId = $this->CommonMdl->rawQueryObj($sql);
        // print_data($projectId);
        return $projectId;
        // die;

    }


    public function projectPlanProgress($whereCondi = '')
    {
        $projectData = $this->getProjectId($whereCondi);
    
        $counts = [
            'work_order_yes' => count($projectData),
            'implementation_started' => 0,
            'project_plan_created_yes'  => 0,
            'project_plan_created_no'     => 0,
            'project_plan_incorrect' => 0,
            'Project_plan_verified'     => 0,

        ];

        $finalList = [];


        if (!empty($projectData)) {
            foreach ($projectData as $project) {
                $id = $project->project_id;

                // if ($project->work_order_issued == 1) {
                // $counts['work_order_yes']++;
                // }

                $planReady = isProjectPlanReady($id);
                $validProjectPlan = getProjectPlanTaskValidDetails($id);
                $projectPlanApprovalStatus = getProjectPlanApprovalStatus($id);
                if ($planReady == 'Yes') {
                    $counts['project_plan_created_yes']++;
                } else {
                    $counts['project_plan_created_no']++;
                }

                if ($validProjectPlan['is_valid'] == 'Not Valid') {
                    $counts['project_plan_incorrect']++;
                }

                if ($projectPlanApprovalStatus == 1) {
                    $counts['Project_plan_verified']++;
                }



                $finalData[$id] = (object)[
                    'project_id'            => $id,
                    'project_title'         => $project->project_title,
                    'work_order_issued'      => $project->work_order_issued,
                    'project_plan_created_or_pending'    => $planReady,
                    'task_details'    => $validProjectPlan,
                    'approval_status' => $projectPlanApprovalStatus

                ];
            }
        }

        $userId = $this->session->userdata('cv_user_id');
        $whereCondi .= " AND p.is_deleted=0 and p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = '$userId' AND allowed_status = 1)";
        $workOrderissued = "SELECT p.project_id,d.district_name,a.agency_name as agency, b.agency_name as department,p.project_title,p.work_order_issued_date,DATEDIFF(CURDATE(),p.work_order_issued_date) as work_order_days,
                        p.loi_date,DATEDIFF(CURDATE(),p.loi_date) as loi_days,p.agreement_date,DATEDIFF(CURDATE(),p.agreement_date) as agreement_days,ppa.verified_on,
                        DATEDIFF(CURDATE(),ppa.verified_on) as verified_day, u.user_full_name
                        FROM tbl_project p 
                        JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                        JOIN tbl_agency b ON b.agency_id = p.project_department_id
                        JOIN tbl_districts d ON d.id = p.project_districts_id
                        Left JOIN tbl_project_plan_approval ppa ON ppa.project_id =p.project_id
                        Left JOIN tbl_user u ON u.user_id = ppa.verified_by
                        where p.work_order_issued=1 $whereCondi";
        $data['workOrderissued'] = $this->CommonMdl->rawQueryObj($workOrderissued);

        $ImplementStarted = "SELECT p.project_id,d.district_name,a.agency_name as agency, b.agency_name as department,p.project_title,p.project_start_date,DATEDIFF(CURDATE(),p.project_start_date) as implementation_start_days,
                        p.loi_date,DATEDIFF(CURDATE(),p.loi_date) as loi_days,p.agreement_date,DATEDIFF(CURDATE(),p.agreement_date) as agreement_days,ppa.verified_on,
                        DATEDIFF(CURDATE(),ppa.verified_on) as verified_day, u.user_full_name
                        FROM tbl_project p 
                        JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                        JOIN tbl_agency b ON b.agency_id = p.project_department_id
                        JOIN tbl_districts d ON d.id = p.project_districts_id
                        Left JOIN tbl_project_plan_approval ppa ON ppa.project_id =p.project_id
                        Left JOIN tbl_user u ON u.user_id = ppa.verified_by
                        where p.implementation_start=1 $whereCondi";
        $data['ImplementStarted'] = $this->CommonMdl->rawQueryObj($ImplementStarted);
        $counts['implementation_started'] = count($data['ImplementStarted']);

        $Project_plan_verified = "SELECT p.project_id,d.district_name,a.agency_name as agency, b.agency_name as department,p.project_title,p.work_order_issued,ppa.verified_on,
        DATEDIFF(CURDATE(),ppa.verified_on) as verified_day, u.user_full_name
                        FROM tbl_project p 
                        JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                        JOIN tbl_agency b ON b.agency_id = p.project_department_id
                        JOIN tbl_districts d ON d.id = p.project_districts_id
                        JOIN tbl_project_plan_approval ppa ON ppa.project_id =p.project_id
                        JOIN tbl_user u ON u.user_id = ppa.verified_by
                        where p.work_order_issued=1  and ppa.project_plan_status=1 $whereCondi ";
        $data['Project_plan_verified'] = $this->CommonMdl->rawQueryObj($Project_plan_verified);

        $sql = "SELECT p.project_id,d.district_name,a.agency_name as agency, b.agency_name as department,p.project_title,p.work_order_issued,p.physical_progress_last_updated_on,
         DATEDIFF(CURDATE(),p.physical_progress_last_updated_on) as verified_day,u.user_full_name
                        FROM tbl_project p 
                        JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                        JOIN tbl_agency b ON b.agency_id = p.project_department_id
                        JOIN tbl_districts d ON d.id = p.project_districts_id
                        JOIN tbl_user u ON u.user_id = p.physical_progress_last_updated_by
                        where p.work_order_issued=1";

        $physcialProgress7days = "$sql and DATEDIFF(CURDATE(), p.physical_progress_last_updated_on) <= 7 $whereCondi ";
        $data['physcialProgress7days'] = $this->CommonMdl->rawQueryObj($physcialProgress7days);


        $physcialProgress8to15days = "$sql and DATEDIFF(CURDATE(), p.physical_progress_last_updated_on) BETWEEN 8 AND 15 $whereCondi ";
        $data['physcialProgress8to15days'] = $this->CommonMdl->rawQueryObj($physcialProgress8to15days);


        $physcialProgressMoreThan15days = "$sql and DATEDIFF(CURDATE(), p.physical_progress_last_updated_on) > 15 $whereCondi ";
        $data['physcialProgressMoreThan15days'] = $this->CommonMdl->rawQueryObj($physcialProgressMoreThan15days);

        $lists = ['physcialProgress7days', 'physcialProgress8to15days', 'physcialProgressMoreThan15days', 'Project_plan_verified', 'workOrderissued', 'planCreated','ImplementStarted'];


        foreach ($lists as $listName) {
            if (!empty($data[$listName])) {
                foreach ($data[$listName] as &$row) {
                    $id = $row->project_id;
                    if (isset($finalData[$id])) {
                        $row->project_plan_created_or_pending =
                            $finalData[$id]->project_plan_created_or_pending;
                        $row->task_details =
                            $finalData[$id]->task_details;
                        $row->approval_status =
                            $finalData[$id]->approval_status;
                    }
                }
            }
        }
        $data['planCreated']  = [];
        $data['planPending']  = [];
        $data['planIncorrect'] = [];

        if (!empty($data['workOrderissued'])) {
            foreach ($data['workOrderissued'] as &$row) {
                $id = $row->project_id;
                if (isset($finalData[$id])) {
                    $row->project_plan_created_or_pending =
                        $finalData[$id]->project_plan_created_or_pending;
                    $row->task_details =
                        $finalData[$id]->task_details;
                    $row->approval_status =
                        $finalData[$id]->approval_status;
                    $planStatus = $finalData[$id]->project_plan_created_or_pending ?? '';
                    $validStatus = $finalData[$id]->task_details['is_valid'] ?? '';
                    if ($validStatus === 'Not Valid') {
                        $data['planIncorrect'][] = $row;
                    }

                    if ($planStatus === 'Yes') {
                        $data['planCreated'][] = $row;
                    } else {
                        $data['planPending'][] = $row;
                    }
                }
            }
        }

        $result = [
            'counts' => $counts,
            'within_7_days_count' => count($data['physcialProgress7days']),
            'between_8_15_days_count' => count($data['physcialProgress8to15days']),
            'more_than_15_days_count' => count($data['physcialProgressMoreThan15days']),
            'project_list' => $finalData,
            'physical_progress' => [
                'planIncorrect' => $data['planIncorrect'],
                'planPending' => $data['planPending'],
                'planCreated' => $data['planCreated'],
                'workOrderissued' => $data['workOrderissued'],
                'ImplementStarted' => $data['ImplementStarted'],
                'Project_plan_verified' => $data['Project_plan_verified'],
                'physcialProgress7days' => $data['physcialProgress7days'],
                'physcialProgress8to15days' => $data['physcialProgress8to15days'],
                'physcialProgressMoreThan15days' => $data['physcialProgressMoreThan15days']
            ]

        ];

        // print_data($result);
        return $result;
    }
    //================== Invoice =====================
    public function invoice($whereCondi = '')
    {
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi .= " AND p.is_deleted=0 and p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = '$userId' AND allowed_status = 1)";
        $distinctInvoiceRaised = "SELECT distinct p.project_id,p.project_title,d.district_name,a.agency_name as agency, b.agency_name as department,p.agreement_amount,(p.agreement_amount / 10000000) AS sanctioned_amount_crore,
        pir.total_invoice_amount, pipr.process_amount,(pir.total_invoice_amount + pipr.process_amount) AS total_amount
                            FROM tbl_project_invoice_report pir
                            JOIN tbl_project p ON p.project_id = pir.project_id
                            JOIN tbl_project_invoice_process_report pipr ON pipr.project_id =p.project_id
                            JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                            JOIN tbl_agency b ON b.agency_id = p.project_department_id
                            JOIN tbl_districts d ON d.id = p.project_districts_id 
                            where 1  $whereCondi
                            GROUP BY pir.project_id";
        $data['distinctInvoiceRaised'] = $this->CommonMdl->rawQueryObj($distinctInvoiceRaised);
        $totalInvoiceRaised = "SELECT p.project_id,p.project_title,d.district_name,a.agency_name as agency, b.agency_name as department,p.agreement_amount,(p.agreement_amount / 10000000) AS sanctioned_amount_crore,
        pir.total_invoice_amount, pipr.process_amount,(pir.total_invoice_amount + pipr.process_amount) AS total_amount
                            FROM tbl_project_invoice_report pir
                            JOIN tbl_project p ON p.project_id = pir.project_id
                            JOIN tbl_project_invoice_process_report pipr ON pipr.project_id =p.project_id
                            JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                            JOIN tbl_agency b ON b.agency_id = p.project_department_id
                            JOIN tbl_districts d ON d.id = p.project_districts_id 
                              where 1 $whereCondi
                            ";
        $data['totalInvoiceRaised'] = $this->CommonMdl->rawQueryObj($totalInvoiceRaised);
        $distinctInvoiceProcessed = "SELECT distinct p.project_id,p.project_title,d.district_name,a.agency_name as agency, b.agency_name as department,p.agreement_amount,(p.agreement_amount / 10000000) AS sanctioned_amount_crore,
        pir.total_invoice_amount, pipr.process_amount,(pir.total_invoice_amount + pipr.process_amount) AS total_amount
                                FROM tbl_project_invoice_process_report pipr
                                JOIN tbl_project p ON p.project_id = pipr.project_id 
                                JOIN tbl_project_invoice_report pir ON pir.project_id =p.project_id
                                JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                                JOIN tbl_agency b ON b.agency_id = p.project_department_id
                                JOIN tbl_districts d ON d.id = p.project_districts_id
                                where 1  $whereCondi
                                GROUP BY pipr.project_id ";
        $data['distinctInvoiceProcessed'] = $this->CommonMdl->rawQueryObj($distinctInvoiceProcessed);
        $totalInvoiceProcessed = "SELECT  p.project_id,p.project_title,d.district_name,a.agency_name as agency, b.agency_name as department,p.agreement_amount,(p.agreement_amount / 10000000) AS sanctioned_amount_crore,
        pir.total_invoice_amount, pipr.process_amount,(pir.total_invoice_amount + pipr.process_amount) AS total_amount
                                FROM tbl_project_invoice_process_report pipr
                                JOIN tbl_project p ON p.project_id = pipr.project_id 
                                JOIN tbl_project_invoice_report pir ON pir.project_id =p.project_id
                                JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                                JOIN tbl_agency b ON b.agency_id = p.project_department_id
                                JOIN tbl_districts d ON d.id = p.project_districts_id
                                where 1 $whereCondi ";
        $data['totalInvoiceProcessed'] = $this->CommonMdl->rawQueryObj($totalInvoiceProcessed);
        $projectNoInvoiceRaised = "SELECT distinct p.project_id,p.project_title,d.district_name,a.agency_name as agency, b.agency_name as department,pcu.contact_user_name,pcu.contact_user_mobile
                                FROM tbl_project_invoice_report pipr
                                RIGHT JOIN tbl_project p ON p.project_id = pipr.project_id
                                JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                                JOIN tbl_agency b ON b.agency_id = p.project_department_id
                                JOIN tbl_districts d ON d.id = p.project_districts_id
                                LEFT JOIN (
                                    SELECT project_id, contact_user_name,contact_user_mobile
                                    FROM tbl_project_contact_user
                                    WHERE contact_user_officer_type = 'Nodal Officer'
                                    GROUP BY project_id
                                ) pcu ON pcu.project_id = p.project_id
                                where pipr.project_id is null $whereCondi ";
        $data['projectNoInvoiceRaised'] = $this->CommonMdl->rawQueryObj($projectNoInvoiceRaised);
        $projectNoInvoiceProcessed = "SELECT distinct p.project_id,p.project_title,d.district_name,a.agency_name as agency, b.agency_name as department,pcu.contact_user_name,pcu.contact_user_mobile
                                    FROM tbl_project_invoice_process_report pipr
                                    RIGHT JOIN tbl_project p ON p.project_id = pipr.project_id
                                    JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                                    JOIN tbl_agency b ON b.agency_id = p.project_department_id
                                    JOIN tbl_districts d ON d.id = p.project_districts_id
                                    LEFT JOIN (
                                        SELECT project_id, contact_user_name,contact_user_mobile
                                        FROM tbl_project_contact_user
                                        WHERE contact_user_officer_type = 'Nodal Officer'
                                        GROUP BY project_id
                                        ) pcu ON pcu.project_id = p.project_id
                                    where pipr.project_id is null $whereCondi";
        $data['projectNoInvoiceProcessed'] = $this->CommonMdl->rawQueryObj($projectNoInvoiceProcessed);

        return $data;
    }

    //================== Design & Drawing ======================
    public function designDrawing($whereCondi = '')
    {
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi .= " AND p.is_deleted=0 and p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = '$userId' AND allowed_status = 1)";
        $distinctDesignDrawing = "SELECT distinct p.project_id,d.district_name,a.agency_name as agency, b.agency_name as department,p.project_title,
                count( p.project_id ) as total_designDrawing,
                count(case when pdd.design_drawing_status=2 then 1 else null end) as pendingDesignDrawing,
                count(case when pdd.design_drawing_status=3 then 1 else null end) as approvedDesignDrawing,
                count(case when pdd.design_drawing_status=4 then 1 else null end) as rejectedDesignDrawing
                    FROM tbl_project_design_drawing pdd
                    JOIN tbl_project p ON p.project_id = pdd.project_id 
                    JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                    JOIN tbl_agency b ON b.agency_id = p.project_department_id
                    JOIN tbl_districts d ON d.id = p.project_districts_id where 1$whereCondi
                    GROUP BY pdd.project_id";
        $data['distinctDesignDrawing'] = $this->CommonMdl->rawQueryObj($distinctDesignDrawing);
        $sql = "SELECT p.project_id,d.district_name,a.agency_name as agency, b.agency_name as department,p.project_title,
                    pdd.design_drawing_remark,pdd.design_drawing_document,design_drawing_status
                    FROM tbl_project_design_drawing pdd
                    JOIN tbl_project p ON p.project_id = pdd.project_id 
                    JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                    JOIN tbl_agency b ON b.agency_id = p.project_department_id
                    JOIN tbl_districts d ON d.id = p.project_districts_id";

        $baseWhere = " WHERE 1=1 $whereCondi";

        if (!empty($project_id)) {
            $baseWhere .= " AND pdd.project_id = '$project_id'";
        }

        $data['totalDesignDrawing'] =
            $this->CommonMdl->rawQueryObj("$sql $baseWhere");

        $data['pendingDesignDrawing'] =
            $this->CommonMdl->rawQueryObj("$sql $baseWhere AND pdd.design_drawing_status = 2");

        $data['approvedDesignDrawing'] =
            $this->CommonMdl->rawQueryObj("$sql $baseWhere AND pdd.design_drawing_status = 3");

        $data['rejectedDesignDrawing'] =
            $this->CommonMdl->rawQueryObj("$sql $baseWhere AND pdd.design_drawing_status = 4");

        $NoDesignDrawing = "SELECT p.project_id,d.district_name,a.agency_name as agency, b.agency_name as department,p.project_title,pcu.contact_user_name
                        FROM tbl_project p
                        LEFT JOIN tbl_project_design_drawing pdd ON p.project_id = pdd.project_id
                            JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                            JOIN tbl_agency b ON b.agency_id = p.project_department_id
                            JOIN tbl_districts d ON d.id = p.project_districts_id
                            LEFT JOIN (
                                SELECT project_id, contact_user_name
                                FROM tbl_project_contact_user
                                WHERE contact_user_officer_type = 'Nodal Officer'
                                GROUP BY project_id
                            ) pcu ON pcu.project_id = p.project_id
                        WHERE pdd.project_id IS NULL $whereCondi";
        $data['NoDesignDrawing'] = $this->CommonMdl->rawQueryObj($NoDesignDrawing);

        return $data;
    }

    //================== Contact Information =====================
    public function contactInformation($whereCondi = '')
    {
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi .= " AND p.is_deleted=0 and p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = '$userId' AND allowed_status = 1)";
        $Directory = "SELECT p.project_id,d.district_name,a.agency_name as agency, b.agency_name as department,
                        p.project_title,pcu.contact_user_officer_type,pcu.contact_user_designation,pcu.contact_user_name
                        FROM tbl_project_contact_user pcu
                        JOIN tbl_project p ON p.project_id = pcu.project_id
                           JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                        JOIN tbl_agency b ON b.agency_id = p.project_department_id
                        JOIN tbl_districts d ON d.id = p.project_districts_id
                        WHERE 1 $whereCondi
                        ";
        $data['Directory'] = $this->CommonMdl->rawQueryObj($Directory);
        $sql = "SELECT p.project_id,d.district_name,a.agency_name as agency, b.agency_name as department,
                        p.project_title,pcu.contact_user_officer_type,pcu.contact_user_designation,pcu.contact_user_name
                        FROM tbl_project_contact_user pcu
                        JOIN tbl_project p ON p.project_id = pcu.project_id
                         JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                        JOIN tbl_agency b ON b.agency_id = p.project_department_id
                        JOIN tbl_districts d ON d.id = p.project_districts_id";

        $nodalOfficer = "$sql WHERE pcu.contact_user_officer_type = 'Nodal Officer' $whereCondi";
        $data['nodalOfficer'] = $this->CommonMdl->rawQueryObj($nodalOfficer);

        $financeOfficer = "$sql WHERE pcu.contact_user_officer_type = 'Finance Officer' $whereCondi";
        $data['financeOfficer'] = $this->CommonMdl->rawQueryObj($financeOfficer);


        $engineer = "$sql WHERE pcu.contact_user_officer_type = 	'Engineer' $whereCondi";
        $data['engineer'] = $this->CommonMdl->rawQueryObj($engineer);

        $contractor = "$sql WHERE pcu.contact_user_officer_type = 'Contractor' $whereCondi";
        $data['contractor'] = $this->CommonMdl->rawQueryObj($contractor);

        $consultant = "$sql WHERE pcu.contact_user_officer_type = 'Consultant' $whereCondi";
        $data['consultant'] = $this->CommonMdl->rawQueryObj($consultant);
        return $data;
    }
    //==================Manpower & Machinery ======================
    public function manpowerMachinery($whereCondi = '')
    {
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi .= " AND p.is_deleted = 0 AND p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = '$userId' AND allowed_status = 1)";

        $mMCreated = "SELECT DISTINCT p.project_id, p.project_title, d.district_name, a.agency_name AS agency, 
                     b.agency_name AS department, pmm.no_of_manpower, pmm.no_of_machinery, 
                     pmm.manpower_machinery_remark, pmm.manpower_machinery_date, 
                     DATEDIFF(CURDATE(), GREATEST(pmm.created_on, IFNULL(pmm.updated_on, pmm.created_on))) AS mm_days
              FROM tbl_project_manpower_machinery pmm
              LEFT JOIN tbl_project_manpower_machinery t2 ON pmm.project_id = t2.project_id 
                     AND GREATEST(t2.created_on, IFNULL(t2.updated_on, t2.created_on)) > GREATEST(pmm.created_on, IFNULL(pmm.updated_on, pmm.created_on))
              JOIN tbl_project p ON p.project_id = pmm.project_id 
              JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
              JOIN tbl_agency b ON b.agency_id = p.project_department_id
              JOIN tbl_districts d ON d.id = p.project_districts_id
              WHERE t2.project_id IS NULL $whereCondi
              GROUP BY p.project_id
              ORDER BY GREATEST(pmm.created_on, IFNULL(pmm.updated_on, pmm.created_on)) DESC";
        $data['mMCreated'] = $this->CommonMdl->rawQueryObj($mMCreated);
        $mMPending = "SELECT distinct p.project_id,p.project_title,d.district_name,a.agency_name as agency, b.agency_name as department, pcu.contact_user_name
                    FROM tbl_project_manpower_machinery pmm
                    Right JOIN tbl_project p ON p.project_id =pmm.project_id
                     JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                    JOIN tbl_agency b ON b.agency_id = p.project_department_id
                    JOIN tbl_districts d ON d.id = p.project_districts_id
                    LEFT JOIN (
                    SELECT project_id, contact_user_name
                    FROM tbl_project_contact_user
                    WHERE contact_user_officer_type = 'Nodal Officer'
                    GROUP BY project_id
                ) pcu ON pcu.project_id = p.project_id
                    where pmm.project_id is NULL $whereCondi";
        $data['mMPending'] = $this->CommonMdl->rawQueryObj($mMPending);
        $mMUpdated7Days = "SELECT p.project_id, d.district_name, a.agency_name AS agency, b.agency_name AS department,
                    t1.no_of_manpower, t1.no_of_machinery, t1.manpower_machinery_remark, t1.manpower_machinery_date,
                    DATEDIFF(CURDATE(), GREATEST(t1.created_on, IFNULL(t1.updated_on, t1.created_on))) AS mm_days, 
                    p.project_title
                FROM tbl_project_manpower_machinery t1
                LEFT JOIN tbl_project_manpower_machinery t2 
                    ON t1.project_id = t2.project_id 
                    AND GREATEST(t2.created_on, IFNULL(t2.updated_on, t2.created_on)) > GREATEST(t1.created_on, IFNULL(t1.updated_on, t1.created_on))
                JOIN tbl_project p ON p.project_id = t1.project_id
                JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                JOIN tbl_agency b ON b.agency_id = p.project_department_id
                JOIN tbl_districts d ON d.id = p.project_districts_id
                WHERE t2.project_id IS NULL 
                AND DATEDIFF(CURDATE(), GREATEST(t1.created_on, IFNULL(t1.updated_on, t1.created_on))) > 7 
                $whereCondi
                GROUP BY p.project_id
                ORDER BY GREATEST(t1.created_on, IFNULL(t1.updated_on, t1.created_on)) DESC";
        $data['mMUpdated7Days'] = $this->CommonMdl->rawQueryObj($mMUpdated7Days);

        return $data;
    }

    public function allManMachineryUsingProjectId($project_id)
    {
        $userId = $this->session->userdata('cv_user_id');

        $whereCondi = " AND p.is_deleted=0 
                        AND p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = '$userId' AND allowed_status = 1)";

        $allRemarkUsingProjectId = "
            SELECT 
                pmm.no_of_manpower, pmm.no_of_machinery, 
                        pmm.manpower_machinery_remark, pmm.manpower_machinery_date,
                DATEDIFF(CURDATE(), GREATEST(pmm.created_on, IFNULL(pmm.updated_on, pmm.created_on))) AS remark_days,
                GREATEST(pmm.created_on, IFNULL(pmm.updated_on, pmm.created_on)) AS last_remark_date,
                u.user_full_name
            FROM tbl_project_manpower_machinery pmm
            JOIN tbl_user u ON u.user_id = pmm.created_by
            JOIN tbl_project p ON p.project_id = pmm.project_id
            WHERE pmm.project_id = '$project_id' $whereCondi
            ORDER BY GREATEST(pmm.created_on, IFNULL(pmm.updated_on, pmm.created_on)) DESC
        ";

        return $this->CommonMdl->rawQueryObj($allRemarkUsingProjectId);
    }



    //================== Land Acquisition =================
    public function landAcquisition($whereCondi = '')
    {
        $userId = $this->session->userdata('cv_user_id');

        $sql = "SELECT p.project_id,d.district_name,a.agency_name as agency, b.agency_name as department,
                        p.project_title, p.land_acquisition_status, p.land_acquisition_req,ROUND(p.land_acquisition_amount / 10000000.0, 2) AS acquisition_amount,
                        ROUND(p.land_compensation_amount / 10000000.0, 2) AS compensation_amount,
                    p.land_type, p.land_description, p.land_area,ROUND(p.land_area,2) as land_area_roundOff, p.land_acquisition_amount,
                    p.land_compensation_amount, p.la_progress, pcu.contact_user_name
                FROM tbl_project p
                JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                JOIN tbl_agency b ON b.agency_id = p.project_department_id
                JOIN tbl_districts d ON d.id = p.project_districts_id
                LEFT JOIN (
                    SELECT project_id, contact_user_name
                    FROM tbl_project_contact_user
                    WHERE contact_user_officer_type = 'Nodal Officer'
                    GROUP BY project_id
                ) pcu ON pcu.project_id = p.project_id
                WHERE p.land_acquisition_req = 1";

        $whereCondi .= " AND p.is_deleted=0 and p.project_id IN 
                    (SELECT project_id FROM tbl_user_project WHERE user_id = '$userId' AND allowed_status = 1)";
        // echo($whereCondi);

        $lARequired = "$sql $whereCondi";
        $data['lARequired'] = $this->CommonMdl->rawQueryObj($lARequired);

        $LAStatusStarted = "$sql AND p.land_acquisition_status = 1 $whereCondi";
        $data['LAStatusStarted'] = $this->CommonMdl->rawQueryObj($LAStatusStarted);

        $LAStatusToBeStarted = "$sql AND p.land_acquisition_status = 2 $whereCondi";
        $data['LAStatusToBeStarted'] = $this->CommonMdl->rawQueryObj($LAStatusToBeStarted);

        $LAStatusPending = "$sql AND p.land_acquisition_status = 3 $whereCondi";
        $data['LAStatusPending'] = $this->CommonMdl->rawQueryObj($LAStatusPending);

        $LATypePublic = "$sql AND p.land_type = 1 $whereCondi";
        $data['LATypePublic'] = $this->CommonMdl->rawQueryObj($LATypePublic);

        $LATypePrivate = "$sql AND p.land_type = 2 $whereCondi";
        $data['LATypePrivate'] = $this->CommonMdl->rawQueryObj($LATypePrivate);

        $LATypeBoth = "$sql AND p.land_type = 3 $whereCondi";
        $data['LATypeBoth'] = $this->CommonMdl->rawQueryObj($LATypeBoth);

        $LAArea = "$sql AND p.land_area IS NOT NULL $whereCondi";
        $data['LAArea'] = $this->CommonMdl->rawQueryObj($LAArea);

        $AquisitionAmount = "$sql AND p.land_acquisition_amount IS NOT NULL $whereCondi";
        $data['AquisitionAmount'] = $this->CommonMdl->rawQueryObj($AquisitionAmount);

        $CompensationAmount = "$sql AND p.land_compensation_amount IS NOT NULL $whereCondi";
        $data['CompensationAmount'] = $this->CommonMdl->rawQueryObj($CompensationAmount);

        $LAProgress = "$sql AND p.la_progress IS NOT NULL $whereCondi";
        $data['LAProgress'] = $this->CommonMdl->rawQueryObj($LAProgress);


        $lATotal = "SELECT count(p.project_title) as la_project_count, 
                            ROUND(SUM(p.land_area), 2) AS sum_area, 
                            ROUND(SUM(p.land_acquisition_amount) / 10000000.0, 2) AS sum_acquisition_amount,
                            ROUND(SUM(p.land_compensation_amount) / 10000000.0, 2) AS sum_compensation_amount,
                             count(p.la_progress) as count_la_progress,
                             count(case when p.land_acquisition_status= 1 then 1 else null end) as la_status_started,
                             count(case when p.land_acquisition_status= 2 then 1 else null end) as la_status_to_be_started,
                             count(case when p.land_acquisition_status= 3 then 1 else null end) as la_status_pending_for_Approval,
                             count(case when p.land_type= 1 then 1 else null end) as la_land_type_public,
                             count(case when p.land_type= 2 then 1 else null end) as la_land_type_private,
                             count(case when p.land_type= 3 then 1 else null end) as la_land_type_both,
                             ROUND(SUM(CASE WHEN p.land_type = 1 THEN p.land_area ELSE 0 END), 2) AS la_land_area_public,
                            ROUND(SUM(CASE WHEN p.land_type = 2 THEN p.land_area ELSE 0 END), 2) AS la_land_area_private,
                            ROUND(SUM(CASE WHEN p.land_type = 3 THEN p.land_area ELSE 0 END), 2) AS la_land_area_both


                    FROM tbl_project p
                    where p.land_acquisition_req=1 $whereCondi ";

        // echo $lATotal;
        $data['lATotal'] = $this->CommonMdl->SinglerawQueryObj($lATotal);

        return $data;
    }

    // ================== Remark =====================


    public function remark($whereCondi = '')
    {
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi .= " AND p.is_deleted=0 and p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = '$userId' AND allowed_status = 1)";


        $allRemark = "SELECT distinct p.project_id, DATEDIFF( CURDATE(), GREATEST(t1.created_date, IFNULL(t1.updated_on, t1.created_date))) AS remark_days,
                        d.district_name,
                        a.agency_name as agency, 
                        b.agency_name as department,
                        p.project_title,
                        t1.project_remark AS last_remark, 
                        GREATEST(t1.created_date, IFNULL(t1.updated_on, t1.created_date)) AS last_remark_date,
                        u.user_full_name
                    FROM tbl_project_remark t1
                    LEFT JOIN tbl_project_remark t2 ON t1.fk_project_id = t2.fk_project_id AND GREATEST(t2.created_date, IFNULL(t2.updated_on, t2.created_date)) > GREATEST(t1.created_date, IFNULL(t1.updated_on, t1.created_date))
                    join tbl_project p ON p.project_id =t1.fk_project_id
                    JOIN tbl_agency a ON a.agency_id=p.executing_agency_id
                    JOIN tbl_agency b ON b.agency_id=p.project_department_id
                    Join tbl_districts d ON d.id =p.project_districts_id
                    JOIN tbl_user u on u.user_id = t1.created_by
                    WHERE t2.fk_project_id IS NULL $whereCondi
                    group by p.project_id
                    ORDER BY GREATEST(t1.created_date, IFNULL(t1.updated_on, t1.created_date)) DESC";
        $data['allRemark'] = $this->CommonMdl->rawQueryObj($allRemark);
        // print_data($data['allRemark']);

        $noRemark7Days = "SELECT p.project_id, DATEDIFF( CURDATE(), GREATEST(t1.created_date, IFNULL(t1.updated_on, t1.created_date))) AS remark_days,
                        d.district_name,
                        a.agency_name as agency, 
                        b.agency_name as department,
                        p.project_title,
                        t1.project_remark AS last_remark, 
                        GREATEST(t1.created_date, IFNULL(t1.updated_on, t1.created_date)) AS last_remark_date,
                        u.user_full_name
                    FROM tbl_project_remark t1
                    LEFT JOIN tbl_project_remark t2 ON t1.fk_project_id = t2.fk_project_id AND GREATEST(t2.created_date, IFNULL(t2.updated_on, t2.created_date)) > GREATEST(t1.created_date, IFNULL(t1.updated_on, t1.created_date))
                    join tbl_project p ON p.project_id =t1.fk_project_id
                    JOIN tbl_agency a ON a.agency_id=p.executing_agency_id
                    JOIN tbl_agency b ON b.agency_id=p.project_department_id
                    Join tbl_districts d ON d.id =p.project_districts_id
                    JOIN tbl_user u on u.user_id = t1.created_by
                    WHERE t2.fk_project_id IS NULL and  DATEDIFF( CURDATE(), GREATEST(t1.created_date, IFNULL(t1.updated_on, t1.created_date)) ) BETWEEN 7 AND 14 $whereCondi
                    ORDER BY GREATEST(t1.created_date, IFNULL(t1.updated_on, t1.created_date)) DESC";
        $data['noRemark7Days'] = $this->CommonMdl->rawQueryObj($noRemark7Days);
        // print_data($data['noRemark7Days']);
        $noRemark15Days = "SELECT p.project_id,
                        DATEDIFF( CURDATE(), GREATEST(t1.created_date, IFNULL(t1.updated_on, t1.created_date))) AS remark_days,
                        d.district_name,
                        a.agency_name as agency, 
                        b.agency_name as department,
                        p.project_title,
                        t1.project_remark AS last_remark, 
                        GREATEST(t1.created_date, IFNULL(t1.updated_on, t1.created_date)) AS last_remark_date,
                        u.user_full_name
                    FROM tbl_project_remark t1
                    LEFT JOIN tbl_project_remark t2 ON t1.fk_project_id = t2.fk_project_id AND GREATEST(t2.created_date, IFNULL(t2.updated_on, t2.created_date)) > GREATEST(t1.created_date, IFNULL(t1.updated_on, t1.created_date))
                    join tbl_project p ON p.project_id =t1.fk_project_id
                    JOIN tbl_agency a ON a.agency_id=p.executing_agency_id
                    JOIN tbl_agency b ON b.agency_id=p.project_department_id
                    Join tbl_districts d ON d.id =p.project_districts_id
                    JOIN tbl_user u on u.user_id = t1.created_by
                    WHERE t2.fk_project_id IS NULL and  DATEDIFF( CURDATE(), GREATEST(t1.created_date, IFNULL(t1.updated_on, t1.created_date))) >15 $whereCondi
                    
        ";
        $data['noRemark15Days'] = $this->CommonMdl->rawQueryObj($noRemark15Days);


        return $data;
    }

    //========================== all Remark Uisng ProjectId =========================

    public function allRemarksUsingProjectId($project_id)
    {
        $userId = $this->session->userdata('cv_user_id');

        $whereCondi = " AND p.is_deleted=0 
                    AND p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = '$userId' AND allowed_status = 1)";

        $allRemarkUsingProjectId = "
        SELECT 
            pr.project_remark,
            DATEDIFF(CURDATE(), GREATEST(pr.created_date, IFNULL(pr.updated_on, pr.created_date))) AS remark_days,
            GREATEST(pr.created_date, IFNULL(pr.updated_on, pr.created_date)) AS last_remark_date,
            u.user_full_name
        FROM tbl_project_remark pr
        JOIN tbl_user u ON u.user_id = pr.created_by
        JOIN tbl_project p ON p.project_id = pr.fk_project_id
        WHERE pr.fk_project_id = '$project_id' $whereCondi
        ORDER BY GREATEST(pr.created_date, IFNULL(pr.updated_on, pr.created_date)) DESC
    ";

        return $this->CommonMdl->rawQueryObj($allRemarkUsingProjectId);
    }




    // document uploaded
    public function indexList()
    {
        $data = array();
        $Filter = [];
        // $Filter['project_id'] = $this->input->post('project_id');
        // $Filter['department_id'] = $this->input->post('department_id');
        $Filter = array(
            'project_id'           => $this->input->post('project_id'),
            'department_id'        => $this->input->post('department_id'),
            'project_districts_id' => $this->input->post('project_districts_id'),
            'mantri_approval'      => $this->input->post('mantri_approval'),
            'committee_approval'   => $this->input->post('committee_approval'),
            'divisional_approval'  => $this->input->post('divisional_approval'),
            'switchValue'          => $this->input->post('switchValue')
        );
        // print_r($Filter); die;

        $switchValue = $this->input->post('switchValue');

        $data =  $this->loadDocumentData('', 6, $Filter);
        $data['countData'] = $this->loadDocumentDataCount('', '', $Filter);


        $data['department_list'] = $this->CommonMdl->getUsersDepartment();
        $data['project_list'] = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
        // print_data($data);

        return $data;

        // $this->load->view('dmsystem/indexList', $data);
    }
    //   public function viewAll($documentType)	{
    //         $data=array();

    // 		$tagArr = $this->CommonMdl->getAlltags(array());
    //         $data['tagArr']=  $tagArr ;

    //         $imgArr = $this->CommonMdl->getAlltypeImages(array());
    //         $data['imgArr']=  $imgArr;   
    // 		$data =  $this->loadDocumentData($documentType,0);
    // 		$this->load->view('dmsystem/viewAll', $data);
    // 	}


    //   public function viewAllAjax()	{
    //     $data=array();

    // 	$tagArr = $this->CommonMdl->getAlltags(array());
    //     $data['tagArr']=  $tagArr ;

    //     $imgArr = $this->CommonMdl->getAlltypeImages(array());
    //     $data['imgArr']=  $imgArr ;  


    //     $data =  $this->loadDocumentData();
    // 	$this->load->view('dmsystem/viewAllajax', $data);
    // }

    public function ajaxLoadDocumentviewall()
    {
        $documentType = $this->input->post('document_type');

        $filter = array(
            'department_id'          => $this->input->post('department_id'),
            'project_category_id'    => $this->input->post('project_category_id'),
            'is_critical'            => $this->input->post('is_critical'),
            'start_date'             => $this->input->post('start_date'),
            'end_date'               => $this->input->post('end_date'),
            'national_priority'      => $this->input->post('national_priority'),
            'infrastructure_type'    => $this->input->post('infrastructure_type'),
            'monitoring_time'        => $this->input->post('monitoring_time'),
            'project_priority'       => $this->input->post('project_priority'),
            'project_districts_id'   => $this->input->post('project_districts_id'),
            'committee_approval'     => $this->input->post('committee_approval'),
            'mantri_approval'        => $this->input->post('mantri_approval'),
            'switchValue'            => $this->input->post('switchValue'),
            'budget_type'            => $this->input->post('budget_type'),
            'sfc_efc_psc_type'       => $this->input->post('sfc_efc_psc_type'),
            'sfc_efc_psc_approvals'  => $this->input->post('sfc_efc_psc_approvals'),
            'dpr_status'             => $this->input->post('dpr_status'),
            'technical_sanction'     => $this->input->post('technical_sanction'),
            'administrative_sanction' => $this->input->post('administrative_sanction'),
            'tender_published'       => $this->input->post('tender_published'),
            'technical_evaluation'   => $this->input->post('technical_evaluation'),
            'financial_evaluation'   => $this->input->post('financial_evaluation'),
            'financial_sanction'     => $this->input->post('financial_sanction'),
            'loi_issued'             => $this->input->post('loi_issued'),
            'agreement_signed'       => $this->input->post('agreement_signed'),
            'work_order_issued'      => $this->input->post('work_order_issued'),
            'project_plan'           => $this->input->post('project_plan'),
            'cost_range'             => $this->input->post('cost_range'),
            'project_id'           => $this->input->post('project_id'),
            'department_id'        => $this->input->post('department_id'),
            'project_districts_id' => $this->input->post('project_districts_id'),
            'mantri_approval'      => $this->input->post('mantri_approval'),
            'committee_approval'   => $this->input->post('committee_approval'),
            'divisional_approval'  => $this->input->post('divisional_approval'),
            'switchValue'          => $this->input->post('switchValue')
        );

        $data =  $this->loadDocumentData($documentType, 0, $filter);

        $data['documentType'] = $documentType;
        $this->load->view('dmsystem/ajaxLoadDocumentviewall', $data);
    }

    public function loadDocumentData($documentType = '', $limit = 6, $Filter = array())
    {
        $userId = $this->session->userdata('cv_user_id');


        $seachDocumentType = $this->input->post('type');

        // Build WHERE condition safely
        $whereCondi = " AND p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = '$userId' AND allowed_status = 1)";

        if (isset($Filter['department_id']) && is_array($Filter['department_id']) && !empty($Filter['department_id'])) {
            // Only proceed if something remains after cleaning
            $department_id = $Filter['department_id'];
            $departmentIds = '(' . implode(",", $department_id) . ')';
            if (!empty($department_id)) {
                $departmentIds = '(' . implode(",", $department_id) . ')';
                $whereCondi .= " AND (p.project_department_id IN $departmentIds OR p.executing_agency_id IN $departmentIds)";
            }
        } else if (isset($Filter['department_id']) && !empty($Filter['department_id'])) {
            $deptId = (int)$Filter['department_id']; // cast to int for safety
            $whereCondi .= " AND (p.project_department_id = {$deptId} OR p.executing_agency_id = {$deptId})";
        }



        // ✅ is_critical
        if (!empty($Filter['is_critical'])) {
            $whereCondi .= " AND p.is_critical_project = {$Filter['is_critical']}";
        }

        // ✅ committee_approval
        if (!empty($Filter['committee_approval'])) {
            $whereCondi .= " AND p.committee_approval = {$Filter['committee_approval']}";
        }

        // ✅ mantri_approval
        if (!empty($Filter['mantri_approval'])) {
            $whereCondi .= " AND p.mantri_approval = {$Filter['mantri_approval']}";
        }

        // ✅ start_date
        if (!empty($Filter['start_date'])) {
            $whereCondi .= " AND p.project_start_date >= '{$Filter['start_date']}'";
        }

        // ✅ end_date
        if (!empty($Filter['end_date'])) {
            $whereCondi .= " AND p.project_completion_date <= '{$Filter['end_date']}'";
        }

        // ✅ project_category
        if (!empty($Filter['project_category_id']) && $Filter['project_category_id'] != '--Select--') {
            $whereCondi .= " AND p.project_category_id = {$Filter['project_category_id']}";
        }

        // ✅ project_districts_id (array handling)
        if (!empty($Filter['project_districts_id']) && is_array($Filter['project_districts_id'])) {
            $districtConds = [];
            foreach ($Filter['project_districts_id'] as $districtId) {
                $districtConds[] = "FIND_IN_SET(" . (int)$districtId . ", p.project_districts_id)";
            }
            if (!empty($districtConds)) {
                $whereCondi .= " AND (" . implode(" OR ", $districtConds) . ")";
            }
        }

        // ✅ national_priority
        if (!empty($Filter['national_priority']) && $Filter['national_priority'] != '--Select--') {
            $whereCondi .= " AND p.national_priority = {$Filter['national_priority']}";
        }

        // ✅ infrastructure_type
        if (!empty($Filter['infrastructure_type']) && $Filter['infrastructure_type'] != '--Select--') {
            $whereCondi .= " AND p.infrastructure_type = {$Filter['infrastructure_type']}";
        }

        // ✅ monitoring_time
        if (!empty($Filter['monitoring_time']) && $Filter['monitoring_time'] != '--Select--') {
            $whereCondi .= " AND p.monitoring_time = {$Filter['monitoring_time']}";
        }

        // ✅ project_priority
        if (!empty($Filter['project_priority']) && $Filter['project_priority'] != '--Select--') {
            $whereCondi .= " AND p.project_priority = {$Filter['project_priority']}";
        }

        // ✅ budget_type
        if (!empty($Filter['budget_type'])) {
            $whereCondi .= " AND FIND_IN_SET({$Filter['budget_type']}, p.budget_type)";
        }

        // ✅ sfc_efc_psc_type
        if (!empty($Filter['sfc_efc_psc_type'])) {
            $val = $this->db->escape($Filter['sfc_efc_psc_type']);
            $whereCondi .= " AND p.sfc_efc_psc_type = $val";
        }

        if (isset($Filter['project_id']) && !empty($Filter['project_id'])) {
            $projectId = (int)$Filter['project_id']; // cast to int for safety
            $whereCondi .= " AND p.project_id = {$projectId}";
        }


        // 2. Extract and Sanitize Filter Values
        $dept          = $Filter['department_id'] ?? '';
        $districts     = $Filter['project_districts_id'] ?? '';
        $mantri        = $Filter['mantri_approval'] ?? '';
        $committee     = $Filter['committee_approval'] ?? '';
        $divisional    = $Filter['divisional_approval'] ?? '';
        $switch        = $Filter['switchValue'] ?? '';

        // New Filters from ajaxLoadDocumentviewall
        $category      = $Filter['project_category_id'] ?? '';
        $is_critical   = $Filter['is_critical'] ?? '';
        $start_date    = $Filter['start_date'] ?? '';
        $end_date      = $Filter['end_date'] ?? '';
        $priority      = $Filter['project_priority'] ?? '';

        // 3. Apply Logic

        // Department Filter (Handles Single ID or Array)
        if (!empty($dept) && $dept != '0') {
            if (is_array($dept)) {
                $ids = implode(",", array_map('intval', $dept));
                $whereCondi .= " AND (p.project_department_id IN ($ids) OR p.executing_agency_id IN ($ids))";
            } else {
                $whereCondi .= " AND (p.project_department_id = " . (int)$dept . " OR p.executing_agency_id = " . (int)$dept . ")";
            }
        }

        // District Filter (FIND_IN_SET is required for comma-separated strings in DB)
        if (!empty($districts) && $districts != '0') {
            if (is_array($districts)) {
                $distConds = [];
                foreach ($districts as $d) {
                    $distConds[] = "FIND_IN_SET(" . (int)$d . ", p.project_districts_id)";
                }
                $whereCondi .= " AND (" . implode(" OR ", $distConds) . ")";
            } else {
                $whereCondi .= " AND FIND_IN_SET(" . (int)$districts . ", p.project_districts_id)";
            }
        }

        // Status/Approval Filters
        if ($mantri === '1' || $mantri === 1) $whereCondi .= " AND p.mantri_approval = 1";
        if ($committee === '1' || $committee === 1) $whereCondi .= " AND p.committee_approval = 1";
        if ($divisional === '1' || $divisional === 1) $whereCondi .= " AND p.division_committee_approval = 1";

        // Category & Critical
        if (!empty($category) && $category != '--Select--') $whereCondi .= " AND p.project_category_id = " . (int)$category;
        if (!empty($is_critical)) $whereCondi .= " AND p.is_critical_project = " . (int)$is_critical;

        // Date Range
        if (!empty($start_date)) $whereCondi .= " AND p.project_start_date >= " . $this->db->escape($start_date);
        if (!empty($end_date)) $whereCondi .= " AND p.project_completion_date <= " . $this->db->escape($end_date);

        // Switch Logic
        if ($switch !== '') {
            if ($switch == 223) $whereCondi .= " AND FIND_IN_SET(223, p.budget_type)";
            else if ($switch == 0) $whereCondi .= " AND NOT FIND_IN_SET(223, p.budget_type)";
        }

        // echo $whereCondi;

        // Now we’ll dynamically add LIMIT only if needed
        $limitClause = $limit ? " LIMIT $limit" : "";

        $statusFilter = "";
        if ($seachDocumentType == 'documentPending') {
            $statusFilter = "WHERE t.status = 'Pending'";
        } elseif ($seachDocumentType == 'documentUploaded') {
            $statusFilter = "WHERE t.status = 'Uploaded'";
        }

        // ======================== Division Committee committee_approval ===================================

        $sqlDivisionCommittee = "SELECT * FROM (
        SELECT  p.project_id,p.project_title,a.agency_name,'Division Committee' AS category,'Uploaded' AS status,
                        d.doc_field_value AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                    FROM tbl_project p
                    JOIN tbl_project_docs d ON p.project_id = d.project_id
                    JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                    LEFT JOIN tbl_user u ON d.created_by = u.user_id
                    WHERE d.doc_field_name = 'divisonal_committee_doc_arr' AND d.is_delete = 0 AND p.division_committee_approval = 1 AND p.is_deleted = 0 $whereCondi
                    UNION ALL
                    -- Division Committee Pending
                    SELECT p.project_id,p.project_title,a.agency_name,'Division Committee' AS category,'Pending' AS status,
                        NULL AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                    FROM tbl_project p
                    JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                    LEFT JOIN tbl_project_docs d ON p.project_id = d.project_id AND d.is_delete = 0 AND d.doc_field_name = 'divisonal_committee_doc_arr'
                    LEFT JOIN tbl_user u ON d.created_by = u.user_id
                    WHERE p.division_committee_approval = 1 AND p.is_deleted = 0  AND (d.project_id IS NULL OR d.doc_field_value = '')
                        $whereCondi ) AS t
                        $statusFilter
                        $limitClause
                    ";

        $data['divisnalData'] = $this->CommonMdl->rawQueryObj($sqlDivisionCommittee);

        // ======================== committee_approval ===================================
        $sqlCsCommittee = "SELECT * FROM (
                        -- CS Committee Uploaded
                        SELECT p.project_id, p.project_title,a.agency_name, 'CS Committee' AS category, 'Uploaded' AS status,
                            d.doc_field_value AS document_link , d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p
                        JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        JOIN tbl_project_docs d ON p.project_id = d.project_id
                        LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE 
                            d.doc_field_name = 'cs_committee_doc_arr'
                            AND d.is_delete = 0
                            AND p.committee_approval = 1
                            AND p.is_deleted = 0
                            $whereCondi

                        UNION ALL
                        -- CS Committee Pending
                        SELECT  p.project_id,
                            p.project_title,a.agency_name,
                            'CS Committee' AS category,
                            'Pending' AS status,
                            NULL AS document_link , d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p
                        JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        LEFT JOIN tbl_project_docs d ON p.project_id = d.project_id AND d.is_delete = 0 AND d.doc_field_name = 'cs_committee_doc_arr'
                        LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE 
                            p.committee_approval = 1
                            AND p.is_deleted = 0
                            AND (d.project_id IS NULL OR d.doc_field_value = '')
                            $whereCondi  ) AS t
                        $statusFilter
                        $limitClause
                    ";

        $data['csCommitteeData'] = $this->CommonMdl->rawQueryObj($sqlCsCommittee);


        // ======================== Mantri Parishad Approval  ===================================

        $sqlMantri = "SELECT * FROM
                        -- Uploaded Mantri Parishad Approval
                        (SELECT 
                            p.project_id,
                            p.project_title,a.agency_name,
                            'Mantri Parishad Approval' AS category,
                            'Uploaded' AS status,
                            d.doc_field_value AS document_link , d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p                     
                        JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        JOIN tbl_project_docs d  ON p.project_id = d.project_id
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE 
                            d.doc_field_name = 'mantri_parishad_doc_arr'
                            AND d.is_delete = 0
                            AND p.mantri_approval = 1
                            AND p.is_deleted = 0
                            $whereCondi

                        UNION ALL

                        -- Pending Mantri Parishad Approval
                        SELECT 
                            p.project_id,
                            p.project_title,a.agency_name,
                            'Mantri Parishad Approval' AS category,
                            'Pending' AS status,
                            NULL AS document_link , d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p   
                        JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        LEFT JOIN tbl_project_docs d 
                            ON p.project_id = d.project_id 
                            AND d.is_delete = 0
                            AND d.doc_field_name = 'mantri_parishad_doc_arr'
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE 
                            p.mantri_approval = 1
                            AND p.is_deleted = 0
                            AND (d.project_id IS NULL OR d.doc_field_value = '')
                            $whereCondi ) AS t
                        $statusFilter
                        $limitClause
                    ";

        $data['mantriData'] = $this->CommonMdl->rawQueryObj($sqlMantri);


        // ======================== SFC/EFC/PSC Approvals  ===================================

        $sqlSfc = "SELECT * FROM
                    -- Uploaded SFC/EFC/PSC Approvals
                    (SELECT 
                        p.project_id,
                        p.project_title,a.agency_name,
                        'SFC/EFC/PSC Approvals' AS category,
                        'Uploaded' AS status,
                        d.doc_field_value AS document_link , d.created_on AS created_on,u.user_full_name AS created_by
                    FROM tbl_project p
                    JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                    JOIN tbl_project_docs d  ON p.project_id = d.project_id
                     LEFT JOIN tbl_user u ON d.created_by = u.user_id
                    WHERE 
                        d.doc_field_name = 'sfc_efc_psc_doc_arr'
                        AND d.is_delete = 0
                        AND p.sfc_efc_psc_approvals = 1
                        AND p.is_deleted = 0
                        $whereCondi

                    UNION ALL

                    -- Pending SFC/EFC/PSC Approvals
                    SELECT 
                        p.project_id,
                        p.project_title,a.agency_name,
                        'SFC/EFC/PSC Approvals' AS category,
                        'Pending' AS status,
                        NULL AS document_link , d.created_on AS created_on,u.user_full_name AS created_by
                    FROM tbl_project p                    
                     JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                    LEFT JOIN tbl_project_docs d ON p.project_id = d.project_id AND d.is_delete = 0 AND d.doc_field_name = 'sfc_efc_psc_doc_arr'
                     LEFT JOIN tbl_user u ON d.created_by = u.user_id
                    WHERE 
                        p.sfc_efc_psc_approvals = 1
                        AND p.is_deleted = 0
                        AND (d.project_id IS NULL OR d.doc_field_value = '')
                        $whereCondi ) AS t
                        $statusFilter
                        $limitClause
                ";

        $data['sfcData'] = $this->CommonMdl->rawQueryObj($sqlSfc);


        // ======================== DPR STATUS  ===================================

        $sqlDpr = "SELECT * FROM 
                        -- DPR Uploaded
                       ( SELECT p.project_id, p.project_title,a.agency_name,'DPR Status' AS category,'Uploaded' AS status,d.doc_field_value AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  
                        JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        JOIN tbl_project_docs d ON p.project_id = d.project_id
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE d.doc_field_name = 'pro_detail_doc_arr' AND d.is_delete = 0 AND p.dpr_status = 2 AND p.is_deleted = 0
                            $whereCondi

                        UNION ALL

                        -- DPR Pending
                        SELECT  p.project_id,p.project_title,a.agency_name,'DPR Status' AS category,'Pending' AS status, NULL AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p 
                         JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        LEFT JOIN tbl_project_docs d ON p.project_id = d.project_id AND d.is_delete = 0 AND d.doc_field_name = 'pro_detail_doc_arr'
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE  p.dpr_status = 2 AND p.is_deleted = 0  AND (d.project_id IS NULL OR d.doc_field_value = '')
                        $whereCondi) AS t
                        $statusFilter
                        $limitClause
                    ";

        $data['dprData'] = $this->CommonMdl->rawQueryObj($sqlDpr);


        // ========================  Technical Sanction STATUS  ===================================

        $sqlTechnicalSanction = "SELECT * FROM
                        -- Uploaded Technical Sanction
                        (SELECT  p.project_id, p.project_title,a.agency_name, 'Technical Sanction' AS category, 'Uploaded' AS status, d.doc_field_value AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        JOIN tbl_project_docs d ON p.project_id = d.project_id
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE d.doc_field_name = 'technical_doc_arr' AND d.is_delete = 0 AND p.technical_sanction = 1 AND p.is_deleted = 0
                        $whereCondi

                        UNION ALL

                        -- Pending Technical Sanction
                        SELECT p.project_id, p.project_title,a.agency_name, 'Technical Sanction' AS category, 'Pending' AS status,  NULL AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        LEFT JOIN tbl_project_docs d  ON p.project_id = d.project_id  AND d.is_delete = 0 AND d.doc_field_name = 'technical_doc_arr'
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE  p.technical_sanction = 1 AND p.is_deleted = 0 AND (d.project_id IS NULL OR d.doc_field_value = '') 
                        $whereCondi ) AS t
                        $statusFilter
                        $limitClause
                    ";


        $data['TechnicalSanctionData'] = $this->CommonMdl->rawQueryObj($sqlTechnicalSanction);

        // ========================  Administrative Sanction STATUS  ===================================

        $sqlAdministrativeSanction = "SELECT * FROM
                        -- Uploaded Administrative Sanction
                       (SELECT  p.project_id, p.project_title,a.agency_name, 'Administrative Sanction' AS category, 'Uploaded' AS status, d.doc_field_value AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        JOIN tbl_project_docs d ON p.project_id = d.project_id
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE d.doc_field_name = 'administrative_doc_arr' AND d.is_delete = 0 AND p.administrative_sanction = 1 AND p.is_deleted = 0
                        $whereCondi
                        UNION ALL
                        -- Pending Administrative Sanction
                        SELECT p.project_id, p.project_title,a.agency_name, 'Administrative Sanction' AS category, 'Pending' AS status,  NULL AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        LEFT JOIN tbl_project_docs d  ON p.project_id = d.project_id  AND d.is_delete = 0 AND d.doc_field_name = 'administrative_doc_arr'
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE  p.administrative_sanction = 1 AND p.is_deleted = 0 AND (d.project_id IS NULL OR d.doc_field_value = '') 
                        $whereCondi  ) AS t
                        $statusFilter
                        $limitClause
                    ";
        $data['AdministrativeSanctionData'] = $this->CommonMdl->rawQueryObj($sqlAdministrativeSanction);

        // ======================== Tender Published STATUS  ===================================

        $sqlTenderPublished = "SELECT * FROM
                        -- Uploaded Tender Published
                       (SELECT  p.project_id, p.project_title,a.agency_name, 'Tender Published' AS category, 'Uploaded' AS status, d.doc_field_value AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        JOIN tbl_project_docs d ON p.project_id = d.project_id
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE d.doc_field_name = 'tender_published_doc_arr' AND d.is_delete = 0 AND p.tender_published = 1 AND p.is_deleted = 0
                        $whereCondi
                        UNION ALL
                        -- Pending Tender Published
                        SELECT p.project_id, p.project_title ,a.agency_name, 'Tender Published' AS category, 'Pending' AS status,  NULL AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        LEFT JOIN tbl_project_docs d  ON p.project_id = d.project_id  AND d.is_delete = 0 AND d.doc_field_name = 'tender_published_doc_arr'
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE  p.tender_published = 1 AND p.is_deleted = 0 AND (d.project_id IS NULL OR d.doc_field_value = '') 
                        $whereCondi  ) AS t
                        $statusFilter
                        $limitClause
                    ";
        $data['TenderPublishedData'] = $this->CommonMdl->rawQueryObj($sqlTenderPublished);


        // ======================== Financial Sanction STATUS  ===================================

        $sqlFinancialSanction = "
                        -- Uploaded Financial Sanction
                        SELECT  p.project_id, p.project_title ,a.agency_name, 'Financial Sanction' AS category, 'Uploaded' AS status, d.doc_field_value AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        JOIN tbl_project_docs d ON p.project_id = d.project_id
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE d.doc_field_name = 'financial_doc_arr' AND d.is_delete = 0 AND p.financial_evaluation = 1 AND p.is_deleted = 0
                        $whereCondi
                        UNION ALL
                        -- Pending Financial Sanction
                        SELECT p.project_id, p.project_title ,a.agency_name, 'Financial Sanction' AS category, 'Pending' AS status,  NULL AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        LEFT JOIN tbl_project_docs d  ON p.project_id = d.project_id  AND d.is_delete = 0 AND d.doc_field_name = 'financial_doc_arr'
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE  p.financial_evaluation = 1 AND p.is_deleted = 0 AND (d.project_id IS NULL OR d.doc_field_value = '') 
                        $whereCondi  $limitClause
                    ";
        $data['FinancialSanctionData'] = $this->CommonMdl->rawQueryObj($sqlFinancialSanction);

        // ========================  LOI Issued STATUS  ===================================
        $sqlLOIIssued = "
                        -- Uploaded  LOI Issued
                        SELECT  p.project_id, p.project_title ,a.agency_name, ' LOI Issued' AS category, 'Uploaded' AS status, d.doc_field_value AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        JOIN tbl_project_docs d ON p.project_id = d.project_id
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE d.doc_field_name = 'vendor_doc_arr' AND d.is_delete = 0 AND p.loi_issued = 1 AND p.is_deleted = 0
                        $whereCondi
                        UNION ALL
                        -- Pending  LOI Issued
                        SELECT p.project_id, p.project_title ,a.agency_name, ' LOI Issued' AS category, 'Pending' AS status,  NULL AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        LEFT JOIN tbl_project_docs d  ON p.project_id = d.project_id  AND d.is_delete = 0 AND d.doc_field_name = 'vendor_doc_arr'
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE  p.loi_issued = 1 AND p.is_deleted = 0 AND (d.project_id IS NULL OR d.doc_field_value = '') 
                        $whereCondi  $limitClause
                    ";
        $data['LOIIssuedData'] = $this->CommonMdl->rawQueryObj($sqlLOIIssued);

        // ========================  AgreementSigned STATUS  ===================================
        $sqlAgreementSigned = "
                        -- Uploaded  Agreement Signed
                        SELECT  p.project_id, p.project_title ,a.agency_name, ' Agreement Signed' AS category, 'Uploaded' AS status, d.doc_field_value AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        JOIN tbl_project_docs d ON p.project_id = d.project_id
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE d.doc_field_name = 'agreement_doc_arr' AND d.is_delete = 0 AND p.agreement_signed = 1 AND p.is_deleted = 0
                        $whereCondi
                        UNION ALL
                        -- Pending  Agreement Signed
                        SELECT p.project_id, p.project_title ,a.agency_name, ' Agreement Signed' AS category, 'Pending' AS status,  NULL AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        LEFT JOIN tbl_project_docs d  ON p.project_id = d.project_id  AND d.is_delete = 0 AND d.doc_field_name = 'agreement_doc_arr'
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE  p.agreement_signed = 1 AND p.is_deleted = 0 AND (d.project_id IS NULL OR d.doc_field_value = '') 
                        $whereCondi  $limitClause
                    ";
        $data['AgreementSignedData'] = $this->CommonMdl->rawQueryObj($sqlAgreementSigned);

        // ========================  WorkOrderIssued STATUS  ===================================
        $sqlWorkOrderIssued = "
                        -- Uploaded  Work Order Issued
                        SELECT  p.project_id, p.project_title ,a.agency_name, ' Work Order Issued' AS category, 'Uploaded' AS status, d.doc_field_value AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        JOIN tbl_project_docs d ON p.project_id = d.project_id
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE d.doc_field_name = 'work_order_doc_arr' AND d.is_delete = 0 AND p.work_order_issued = 1 AND p.is_deleted = 0
                        $whereCondi
                        UNION ALL
                        -- Pending  Work Order Issued
                        SELECT p.project_id, p.project_title ,a.agency_name, ' Work Order Issued' AS category, 'Pending' AS status,  NULL AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        LEFT JOIN tbl_project_docs d  ON p.project_id = d.project_id  AND d.is_delete = 0 AND d.doc_field_name = 'work_order_doc_arr'
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE  p.work_order_issued = 1 AND p.is_deleted = 0 AND (d.project_id IS NULL OR d.doc_field_value = '') 
                        $whereCondi  $limitClause
                    ";
        $data['WorkOrderIssuedData'] = $this->CommonMdl->rawQueryObj($sqlWorkOrderIssued);


        // ========================  Project Design & Drawing  STATUS  ===================================

        $sqlProjectDesign = "SELECT p.project_id,p.project_title,a.agency_name,
                                    CASE WHEN dd.project_id IS NOT NULL THEN 'Uploaded' ELSE 'Pending'
                                    END AS status, dd.design_drawing_title,dd.design_drawing_remark,
                                    dd.design_drawing_document,dd.design_drawing_status, dd.created_on AS created_on,
                                    u.user_full_name AS created_by

                                FROM  tbl_project p
                                 JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                                LEFT JOIN    tbl_project_design_drawing dd    ON p.project_id = dd.project_id    AND dd.is_deleted = 1 
                                 LEFT JOIN tbl_user u ON dd.created_by = u.user_id
                                WHERE    p.is_deleted = 0  $whereCondi  $limitClause";
        $data['ProjectDesignDrawingData'] = $this->CommonMdl->rawQueryObj($sqlProjectDesign);



        // ========================  Project OtherDocuments   STATUS  ===================================

        $sqlProjectOtherDocuments = "SELECT p.project_id,p.project_title,a.agency_name,
                                    CASE WHEN dd.project_id IS NOT NULL THEN 'Uploaded' ELSE 'Pending'
                                    END AS status , dd.documents_title,dd.document_name, dd.created_on AS created_on,
                                    u.user_full_name AS created_by

                                FROM  tbl_project p
                                 JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                                LEFT JOIN    tbl_project_documents dd    ON p.project_id = dd.project_id   
                                  LEFT JOIN tbl_user u ON dd.created_by = u.user_id
                                WHERE    p.is_deleted = 0  $whereCondi  $limitClause";
        $data['ProjectOtherDocumentsData'] = $this->CommonMdl->rawQueryObj($sqlProjectOtherDocuments);



        // ========================  Project photo & video   STATUS  ===================================

        $sqlProjectPhotoAndVideo = "SELECT  p.project_id, p.project_title, a.agency_name,
                                                CASE   WHEN dd.project_id IS NOT NULL THEN 'Uploaded' 
                                                    ELSE 'Pending'
                                                END AS status,
                                                dd.photo_title,
                                                dd.photo_name,
                                                dd.created_on AS photo_created_on,
                                                u.user_full_name AS created_by
                                            FROM tbl_project p
                                            JOIN tbl_agency a  ON p.executing_agency_id = a.agency_id
                                            LEFT JOIN (SELECT d1.* FROM tbl_project_photo d1
                                                INNER JOIN ( SELECT  project_id, MAX(created_on) AS latest_date
                                                    FROM tbl_project_photo 
                                                    GROUP BY project_id
                                                ) d2 ON d1.project_id = d2.project_id 
                                                    AND d1.created_on = d2.latest_date
                                            ) dd ON p.project_id = dd.project_id
                                            LEFT JOIN tbl_user u 
                                                ON dd.created_by = u.user_id
                                WHERE    p.is_deleted = 0  $whereCondi  GROUP BY p.project_id $limitClause";
        $data['ProjectPhotoAndVideoData'] = $this->CommonMdl->rawQueryObj($sqlProjectPhotoAndVideo);


        // ========================  Project Location KML    STATUS  ===================================

        $sqlProjectKML = "SELECT p.project_id,p.project_title ,a.agency_name,
                                    CASE WHEN dd.project_id IS NOT NULL THEN 'Uploaded' ELSE 'Pending'
                                    END AS status, dd.location_file_type ,dd.location_data , dd.created_on AS created_on,u.user_full_name AS created_by

                                FROM  tbl_project p
                                 JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                                LEFT JOIN    tbl_project_location_mapping dd    ON p.project_id = dd.project_id
                                 LEFT JOIN tbl_user u ON dd.created_by = u.user_id
                                WHERE    p.is_deleted = 0  $whereCondi  $limitClause";
        $data['ProjectKMLData'] = $this->CommonMdl->rawQueryObj($sqlProjectKML);

        return $data;
    }
}
