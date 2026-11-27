<?php
defined('BASEPATH') or exit('No direct script access allowed');


        function agency_wise_cs_committee_approval($agencyId){
        $CI = &get_instance();
        $csCommitteeData = '';
            $sql = "SELECT 
            SUM(CASE WHEN committee_approval = 1 THEN 1 ELSE 0 END) AS completed_projects,
            SUM(CASE WHEN committee_approval = 1 AND cs_sanctioned_amount REGEXP '^[0-9]+(\.[0-9]+)?$' 
                    THEN cs_sanctioned_amount + 0 ELSE 0 END) AS completed_amount,
            SUM(CASE WHEN committee_approval = 2 THEN 1 ELSE 0 END) AS pending_projects,
            SUM(CASE WHEN committee_approval = 3 THEN 1 ELSE 0 END) AS not_required_projects,
            SUM(CASE WHEN committee_approval IS NULL OR committee_approval = '' THEN 1 ELSE 0 END) AS no_status_marked_projects
            FROM tbl_project
            WHERE executing_agency_id =$agencyId";
            $csCommitteeData =  $CI->CommonMdl->SinglerawQueryObj($sql);
            return  $csCommitteeData;
        }


    function agency_wise_mantri_approval($agencyId){
            $CI = &get_instance();
            $returnData = '';
                $sql = "SELECT 
                -- Completed
                SUM(CASE WHEN mantri_approval = 1 THEN 1 ELSE 0 END) AS completed_projects,
                SUM(CASE WHEN mantri_approval = 1 AND mantri_sanctioned_amount REGEXP '^[0-9]+(\.[0-9]+)?$' 
                        THEN mantri_sanctioned_amount + 0 ELSE 0 END) AS completed_amount,

                -- Pending
                SUM(CASE WHEN mantri_approval = 2 THEN 1 ELSE 0 END) AS pending_projects,

                -- Not Required
                SUM(CASE WHEN mantri_approval = 3 THEN 1 ELSE 0 END) AS not_required_projects,

                -- No Status Marked (NULL or empty)
                SUM(CASE WHEN mantri_approval IS NULL OR mantri_approval = '' THEN 1 ELSE 0 END) AS no_status_marked_projects

                FROM tbl_project
                WHERE executing_agency_id =$agencyId";
                $returnData =  $CI->CommonMdl->SinglerawQueryObj($sql);
                return  $returnData;
    }


    function agency_wise_sfc_efc_psc_approvals($agencyId){
            $CI = &get_instance();
            $returnData = '';
                $sql = "SELECT 
                 -- Completed
                    SUM(CASE WHEN sfc_efc_psc_approvals = 1 THEN 1 ELSE 0 END) AS completed_projects,

                    -- Pending
                    SUM(CASE WHEN sfc_efc_psc_approvals = 2 THEN 1 ELSE 0 END) AS pending_projects,

                    -- Not Required
                    SUM(CASE WHEN sfc_efc_psc_approvals = 3 THEN 1 ELSE 0 END) AS not_required_projects,

                    -- No Status Marked (NULL or empty)
                    SUM(CASE WHEN sfc_efc_psc_approvals IS NULL OR sfc_efc_psc_approvals = '' THEN 1 ELSE 0 END) AS no_status_marked_projects

                FROM tbl_project
                WHERE executing_agency_id =$agencyId";
                $returnData =  $CI->CommonMdl->SinglerawQueryObj($sql);
                return  $returnData;
    }

      function agency_wise_dpr_status($agencyId){
            $CI = &get_instance();
            $returnData = '';
                $sql = "SELECT 
                -- Under Preparation
                    SUM(CASE WHEN dpr_status = 1 THEN 1 ELSE 0 END) AS under_preparation_projects,

                    -- Prepared
                    SUM(CASE WHEN dpr_status = 2 THEN 1 ELSE 0 END) AS prepared_projects,

                    -- Tender with DPR
                    SUM(CASE WHEN dpr_status = 3 THEN 1 ELSE 0 END) AS tender_without_dpr_projects,

                    -- DPR Not Required
                    SUM(CASE WHEN dpr_status = 4 THEN 1 ELSE 0 END) AS dpr_not_required_projects,

                    -- No Status Marked (NULL or empty)
                    SUM(CASE WHEN dpr_status IS NULL OR dpr_status = '' THEN 1 ELSE 0 END) AS no_status_marked_projects

                FROM tbl_project
                WHERE executing_agency_id =$agencyId";
                $returnData =  $CI->CommonMdl->SinglerawQueryObj($sql);
                return  $returnData;
    }


      function agency_wise_technical_sanction($agencyId){
            $CI = &get_instance();
            $returnData = '';
                $sql = "SELECT 
               -- Completed
                SUM(CASE WHEN technical_sanction = 1 THEN 1 ELSE 0 END) AS completed_projects,
                SUM(CASE WHEN technical_sanction = 1 THEN CAST(technical_sanction_amount AS DECIMAL(20,2)) ELSE 0 END) AS completed_amount,

                -- Pending
                SUM(CASE WHEN technical_sanction = 2 THEN 1 ELSE 0 END) AS pending_projects,

                -- Not Required
                SUM(CASE WHEN technical_sanction = 3 THEN 1 ELSE 0 END) AS not_required_projects,

                -- No Status Marked
                SUM(CASE WHEN technical_sanction IS NULL OR technical_sanction = '' THEN 1 ELSE 0 END) AS no_status_marked_projects
                FROM tbl_project
                WHERE executing_agency_id =$agencyId";
                $returnData =  $CI->CommonMdl->SinglerawQueryObj($sql);
                return  $returnData;
    }

      function agency_wise_administrative_sanction($agencyId){
            $CI = &get_instance();
            $returnData = '';
                $sql = "SELECT 
               -- Completed
                SUM(CASE WHEN administrative_sanction = 1 THEN 1 ELSE 0 END) AS completed_projects,
                SUM(CASE 
                        WHEN administrative_sanction = 1 
                        THEN CAST(administrative_sanction_amount AS DECIMAL(20,2)) 
                        ELSE 0 
                    END) AS completed_amount,

                -- Pending
                SUM(CASE WHEN administrative_sanction = 2 THEN 1 ELSE 0 END) AS pending_projects,

                -- Not Required
                SUM(CASE WHEN administrative_sanction = 3 THEN 1 ELSE 0 END) AS not_required_projects,

                -- No Status Marked
                SUM(CASE WHEN administrative_sanction IS NULL OR administrative_sanction = '' THEN 1 ELSE 0 END) AS no_status_marked_projects

                FROM tbl_project
                WHERE executing_agency_id =$agencyId";
                $returnData =  $CI->CommonMdl->SinglerawQueryObj($sql);
                return  $returnData;
    }
     
    
    function agency_wise_physical_progress($agencyId){
            $CI = &get_instance();
            $returnData = '';
                $sql = "SELECT 
                SUM(CASE 
                        WHEN CAST(physical_progress AS UNSIGNED) BETWEEN 1 AND 10 THEN 1
                        ELSE 0
                    END) AS `progress_1_10`,
                SUM(CASE 
                        WHEN CAST(physical_progress AS UNSIGNED) BETWEEN 11 AND 25 THEN 1
                        ELSE 0
                    END) AS `progress_11_25`,
                SUM(CASE 
                        WHEN CAST(physical_progress AS UNSIGNED) BETWEEN 26 AND 50 THEN 1
                        ELSE 0
                    END) AS `progress_26_50`,
                SUM(CASE 
                        WHEN CAST(physical_progress AS UNSIGNED) BETWEEN 51 AND 75 THEN 1
                        ELSE 0
                    END) AS `progress_51_75`,
                SUM(CASE 
                        WHEN CAST(physical_progress AS UNSIGNED) BETWEEN 76 AND 99 THEN 1
                        ELSE 0
                    END) AS `progress_76_99`,
                SUM(CASE 
                        WHEN CAST(physical_progress AS UNSIGNED) = 100 THEN 1
                        ELSE 0
                    END) AS `progress_100`,
                SUM(CASE 
                        WHEN physical_progress IS NULL OR physical_progress = '' OR NOT physical_progress REGEXP '^[0-9]+$' THEN 1
                        ELSE 0
                    END) AS `no_status`
                FROM tbl_project
                WHERE executing_agency_id =$agencyId";
                $returnData =  $CI->CommonMdl->SinglerawQueryObj($sql);
                return  $returnData;
    }


    function agency_wise_noc_status($agencyId){
            $CI = &get_instance();
            $returnData = '';
                $sql = "SELECT 
                    COUNT(DISTINCT pn.project_id) AS total_noc_created,
                    COUNT(DISTINCT CASE WHEN pn.noc_status = 0 THEN pn.project_id END) AS noc_pending,
                    COUNT(DISTINCT CASE WHEN pn.project_id IS NULL THEN p.project_id END) AS no_noc_mentioned
                FROM tbl_project p
                LEFT JOIN tbl_project_noc pn ON pn.project_id = p.project_id
                WHERE p.executing_agency_id =$agencyId";
                $returnData =  $CI->CommonMdl->SinglerawQueryObj($sql);
                return  $returnData;
    }


    function agency_wise_photo_status($agencyId){
            $CI = &get_instance();
            $returnData = '';
                $sql = "SELECT 
                    COUNT(DISTINCT pp.project_id) AS total_photos_uploaded,
                    COUNT(DISTINCT CASE WHEN pp.project_id IS NULL THEN p.project_id END) AS photos_pending
                FROM tbl_project p
                LEFT JOIN tbl_project_photo pp ON pp.project_id = p.project_id
                WHERE p.executing_agency_id =$agencyId";
                $returnData =  $CI->CommonMdl->SinglerawQueryObj($sql);
                return  $returnData;
    }

    function agency_wise_kml_file_status($agencyId){
            $CI = &get_instance();
            $returnData = '';
                $sql = "SELECT 
                    COUNT(DISTINCT plm.project_id) AS kml_uploaded_projects,
                    COUNT(DISTINCT CASE WHEN plm.project_id IS NULL THEN p.project_id END) AS kml_pending_projects
                FROM tbl_project p
                LEFT JOIN tbl_project_location_mapping plm  ON plm.project_id = p.project_id 
                WHERE p.executing_agency_id =$agencyId";
                $returnData =  $CI->CommonMdl->SinglerawQueryObj($sql);
                return  $returnData;
    }


    function agency_wise_project_plan_status($agencyId){
            $CI = &get_instance();
            $returnData = '';
                $sql = "SELECT
                    COUNT(DISTINCT t1.project_id) AS task_created_projects,
                    COUNT(DISTINCT CASE WHEN t2.project_id IS NULL AND t1.vender_onboard = 1 THEN t1.project_id END) AS task_pending_projects
                FROM tbl_project t1
                LEFT JOIN tbl_project_task t2 ON t1.project_id = t2.project_id
                WHERE t1.executing_agency_id =$agencyId";
                $returnData =  $CI->CommonMdl->SinglerawQueryObj($sql);
                return  $returnData;
    }

    function agency_wise_vender_loi_agreement_woi_status($agencyId){
            $CI = &get_instance();
            $returnData = '';
                $sql = "SELECT
                COUNT(CASE WHEN vender_onboard = 1 THEN 1 END) AS contractor_onboarded,
                COUNT(CASE WHEN vender_onboard = 1 AND (loi_issued IS NULL OR loi_issued = 0) THEN 1 END) AS loi_pending,
                COUNT(CASE WHEN vender_onboard = 1 AND (agreement_signed IS NULL OR agreement_signed = 0) THEN 1 END) AS agreement_pending,
                COUNT(CASE WHEN vender_onboard = 1 AND (work_order_issued IS NULL OR work_order_issued = 0) THEN 1 END) AS work_order_pending
               FROM tbl_project
                WHERE executing_agency_id =$agencyId";
                $returnData =  $CI->CommonMdl->SinglerawQueryObj($sql);
                return  $returnData;
    }


    function agency_wise_tender_status($agencyId){
            $CI = &get_instance();
            $returnData = '';
                $sql = "SELECT
                -- Tender Issued / Pending
                SUM(CASE WHEN p.tender_published = 1 THEN 1 ELSE 0 END) AS tender_issued,
                SUM(CASE WHEN p.tender_published = 0 OR p.tender_published IS NULL THEN 1 ELSE 0 END) AS tender_pending,

                -- Tender Successful / In Progress
                SUM(CASE WHEN p.tender_successful = 1 THEN 1 ELSE 0 END) AS tender_successful,
                SUM(CASE WHEN p.tender_successful = 2 THEN 1 ELSE 0 END) AS tender_in_progress,

                -- Technical Evaluation Pending
                SUM(CASE WHEN p.technical_evaluation = '0' OR p.technical_evaluation IS NULL THEN 1 ELSE 0 END) AS technical_eval_pending,

                -- Financial Evaluation Pending
                SUM(CASE WHEN p.financial_evaluation = 0 OR p.financial_evaluation IS NULL THEN 1 ELSE 0 END) AS financial_eval_pending,

                -- Financial Sanction Pending
                SUM(CASE WHEN p.financial_sanction = 0 OR p.financial_sanction IS NULL THEN 1 ELSE 0 END) AS financial_sanction_pending

                FROM tbl_project p
                WHERE p.executing_agency_id =$agencyId";
                $returnData =  $CI->CommonMdl->SinglerawQueryObj($sql);
                return  $returnData;
    }


    function agency_wise_TenderUpdatedCall($agencyId){
	$CI = &get_instance();
            $query = "SELECT 
                    a.agency_id,
                    a.agency_name,
                    
                    SUM(CASE WHEN cnt.call_count = 1 THEN 1 ELSE 0 END) AS first_call_ongoing,
                    SUM(CASE WHEN cnt.call_count = 2 THEN 1 ELSE 0 END) AS second_call_ongoing,
                    SUM(CASE WHEN cnt.call_count = 3 THEN 1 ELSE 0 END) AS third_call_ongoing,
                    SUM(CASE WHEN cnt.call_count = 4 THEN 1 ELSE 0 END) AS fourth_call_ongoing,
                    SUM(CASE WHEN cnt.call_count = 5 THEN 1 ELSE 0 END) AS fifth_call_ongoing,
                    SUM(CASE WHEN cnt.call_count = 6 THEN 1 ELSE 0 END) AS six_call_ongoing

                FROM (
                    SELECT project_id, COUNT(*) AS call_count
                    FROM tbl_project_add_new_call
                    WHERE status = 0 AND tender_successful = 2
                    GROUP BY project_id
                ) cnt

                LEFT JOIN tbl_project p ON p.project_id = cnt.project_id
                LEFT JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                WHERE p.executing_agency_id =$agencyId";

        $result = $CI->CommonMdl->SinglerawQueryObj($query);


    return $result;
	
}



    if (!function_exists('getAgencyName')) {
        function getAgencyName($id,$type){
            	$CI = &get_instance();
                $CI->load->database();

            // Case 1: If project_id is provided
                if ($type=='Project') {
                    $CI->db->select('A.agency_name');
                    $CI->db->from('tbl_project P');
                    $CI->db->join('tbl_agency A', 'P.executing_agency_id = A.agency_id', 'left');
                    $CI->db->where('P.project_id', $id);
                    $CI->db->where('A.agency_status', 1);
                    $result = $CI->db->get()->row();
                    return $result ? $result->agency_name : '';
                }

                if ($type=='Department') {
                    
                    $CI->db->distinct();
                    $CI->db->select('A.agency_name,A.agency_id');
                    $CI->db->from('tbl_project P');
                    $CI->db->join('tbl_agency A', 'P.executing_agency_id = A.agency_id', 'left');
                    $CI->db->where('P.project_department_id', $id);
                    $CI->db->where('A.agency_status', 1);
                    $CI->db->where('P.is_deleted', 0);
                    $query = $CI->db->get();
                    $agencies = $query->result();
                    return json_encode(!empty($agencies) ? $agencies : []);

                }

                return '';
        }
    }




   function dailyreportadata($condition = [])
        {
            $CI = &get_instance();
            $CI->load->database();

        $userId = $CI->session->userdata('cv_user_id');

            $CI->db->select("
                tbl_agency.agency_name AS department_name,
                COUNT(tbl_project.project_id) AS total_projects,
                
                SUM(
                    CASE 
                        WHEN tbl_project.mantri_sanctioned_amount > 0 THEN tbl_project.mantri_sanctioned_amount
                        WHEN tbl_project.cs_sanctioned_amount > 0 THEN tbl_project.cs_sanctioned_amount
                        ELSE tbl_project.proposed_tentative_cost
                    END
                ) AS totalAmt,


                COUNT(CASE WHEN tbl_project.dpr_status = 1 THEN 1 END) AS under_preparation_count,
                COUNT(CASE WHEN tbl_project.dpr_status = 2 THEN 1 END) AS prepared_count,
                COUNT(CASE WHEN tbl_project.dpr_status = 3 THEN 1 END) AS tender_with_dpr_count,
                COUNT(CASE WHEN tbl_project.dpr_status = 4 THEN 1 END) AS dpr_not_required_count,
                COUNT(CASE WHEN tbl_project.dpr_status IS NULL OR tbl_project.dpr_status = '' THEN 1 END) AS not_updated_count,
                            
                COUNT(CASE WHEN tbl_project.administrative_sanction = 1 THEN 1 END) AS completed_sanction_count,
                COUNT(CASE WHEN tbl_project.tender_successful  IN (0, 2)  THEN 1 END) AS tender_inprogress_count,
                COUNT(CASE WHEN tbl_project.loi_issued = 1 THEN 1 END) AS loi_issued_count,
                COUNT(CASE WHEN tbl_project.agreement_signed = 1 THEN 1 END) AS agreement_signed_count,
                COUNT(CASE WHEN tbl_project.work_order_issued = 1 THEN 1 END) AS work_order_issued_count,
                COUNT(CASE WHEN tbl_project.implementation_start = 1 THEN 1 END) AS project_work_started,
                COUNT(CASE WHEN tbl_project.vender_onboard = 1 AND (tbl_project.physical_progress = 0 OR tbl_project.physical_progress ='' OR tbl_project.physical_progress IS NULL ) THEN 1 END) AS no_progress_contractor_onboarded,

                COUNT(CASE WHEN tbl_project.physical_progress >= 1 AND tbl_project.physical_progress <= 10 THEN 1 END) AS progress_1_10,
                COUNT(CASE WHEN tbl_project.physical_progress >= 11 AND tbl_project.physical_progress <= 25 THEN 1 END) AS progress_11_25,
                COUNT(CASE WHEN tbl_project.physical_progress >= 26 AND tbl_project.physical_progress <= 50 THEN 1 END) AS progress_26_50,
                COUNT(CASE WHEN tbl_project.physical_progress >= 51 AND tbl_project.physical_progress <= 75 THEN 1 END) AS progress_51_75,
                COUNT(CASE WHEN tbl_project.physical_progress > 75 AND tbl_project.physical_progress < 100 THEN 1 END) AS progress_above_75,
                COUNT(CASE WHEN tbl_project.physical_progress = 100 THEN 1 END) AS progress_100

            ", false);  // use false to allow SQL functions

            $CI->db->from('tbl_project');
            $CI->db->join('tbl_agency', 'tbl_project.project_department_id = tbl_agency.agency_id', 'inner');
        //    $CI->db->join('tbl_project_add_new_call', 'tbl_project_add_new_call.project_id = tbl_project.project_id', 'LEFT');

            // Apply dynamic conditions
           
            $CI->db->where('tbl_project.project_status',1);
            $CI->db->where('tbl_project.is_deleted',0);
            $CI->db->where("tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = {$userId} AND allowed_status = 1)", null, false);

             if (!empty($condition)) {
                $CI->db->where($condition);
              
            }
            $CI->db->group_by('tbl_project.project_department_id');
            $CI->db->order_by('tbl_agency.agency_name', 'ASC');



            $query = $CI->db->get();
            $projectData = $query->row();

            return !empty($projectData) ? $projectData : [];
        }





            function getTenderStatusCount($filter = []) {
                $CI =& get_instance();
                 $userId = $CI->session->userdata('cv_user_id');
                $CI->db->select("
                    COUNT(DISTINCT CASE 
                        WHEN tbl_project.tender_successful = 2 THEN tbl_project.project_id
                    END) AS tender_inprogress,

                    COUNT(DISTINCT CASE 
                        WHEN tbl_project.tender_successful = 1 THEN tbl_project.project_id
                    END) AS tender_successful,

                    COUNT(DISTINCT CASE 
                        WHEN tbl_project.tender_successful = 0 
                            AND tbl_project_add_new_call.project_id IS NOT NULL
                        THEN tbl_project.project_id
                    END) AS last_call_failed,

                    COUNT(DISTINCT CASE 
                        WHEN tbl_project.tender_successful = 0 
                            AND tbl_project_add_new_call.project_id IS NULL
                        THEN tbl_project.project_id
                    END) AS failed_no_call,

                    COUNT(DISTINCT CASE 
                        WHEN tbl_project.tender_successful IS NULL THEN tbl_project.project_id
                    END) AS tender_null

                ", false);

                $CI->db->from('tbl_project');
                $CI->db->join('tbl_agency', 'tbl_project.project_department_id = tbl_agency.agency_id', 'inner');
                $CI->db->join('tbl_project_add_new_call', 'tbl_project.project_id = tbl_project_add_new_call.project_id', 'left');

                // Common Conditions
                $CI->db->where('tbl_project.project_status', 1);
                $CI->db->where('tbl_project.is_deleted', 0);

                // User project restriction
                if (!empty($userId)) {
                    $CI->db->where("tbl_project.project_id IN (
                        SELECT project_id FROM tbl_user_project 
                        WHERE user_id = {$userId} AND allowed_status = 1
                    )", null, false);
                }

                // Dynamic filter
                if (!empty($filter)) {
                    $CI->db->where($filter);
                }

                $CI->db->group_by('tbl_project.project_department_id');
                $CI->db->order_by('tbl_agency.agency_name', 'ASC');

                $query = $CI->db->get();
                return $query->row(); // you can convert to array if needed
            }



            if (!function_exists('is_user_allowed_for_project')) {
            function is_user_allowed_for_project($project_id)
            {

                $CI =& get_instance();
                $user_id = $CI->session->userdata('cv_user_id');
                $CI->db->where('user_id', $user_id);
                $CI->db->where('project_id', $project_id);
                $CI->db->where('allowed_status', 1);
                $query = $CI->db->get('tbl_user_project');

                return $query->num_rows() > 0;
            }
        }


if (!function_exists('getDependencyCount')) {
    /**
     * Get total dependency count from noc_type, dependency_department_id, and executing_agency_id
     *
     * @param int $noc_type
     * @param int $dependency_department_id
     * @param int $executing_agency_id
     * @return int
     */
    function getDependencyCount($noc_type, $dependency_department_id, $executing_agency_id)
    {
        $CI = &get_instance();
        $CI->load->database();

        $CI->db->select('COUNT(*) AS total_dependencies');
        $CI->db->from('tbl_project_noc pn');
        $CI->db->join('tbl_project p', 'p.project_id = pn.project_id');
        $CI->db->where('pn.noc_type', $noc_type);
        $CI->db->where('pn.dependency_department_id', $dependency_department_id);
        $CI->db->where('p.executing_agency_id', $executing_agency_id);

        $query = $CI->db->get();

        if ($query->num_rows() > 0) {
            return (int) $query->row()->total_dependencies;
        }

        return 0;
    }
    function getProjectDependencyCount($noc_type, $projectId)
    {
        $CI = &get_instance();
        $CI->load->database();

        $CI->db->select('COUNT(*) AS total_dependencies');
        $CI->db->from('tbl_project_noc pn');
        $CI->db->join('tbl_project p', 'p.project_id = pn.project_id');
        $CI->db->where('pn.noc_type', $noc_type);
        $CI->db->where('pn.project_id', $projectId);

        $query = $CI->db->get();

        if ($query->num_rows() > 0) {
            return (int) $query->row()->total_dependencies;
        }

        return 0;
    }
}


// function taskDependsOn($task_id){
// 	$ci = &get_instance();
// 	$taskName ='';
// 	$ci->db->select('dependent_project_task_id');
// 	$ci->db->from('tbl_project_task_dependencies');
// 	$ci->db->where('project_task_id', $task_id);
// 	$query = $ci->db->get();
// 	$depandent =  $query->result();
	
// 	if(!empty($depandent) && count($depandent)> 0){
// 		foreach($depandent as $key=>$task){
// 			if($key==0){
// 				$taskName .=''.getTaskNameByTaskId($task->dependent_project_task_id);
// 			}else{
// 				$taskName .=', '.getTaskNameByTaskId($task->dependent_project_task_id);
// 			}
// 		}
// 	}
// 	return $taskName;
// }

// function getTaskNameByTaskId($id){
// 	$CI = &get_instance();
// 	$CI->db->select('task_title');
// 	$CI->db->from('tbl_project_task');
// 	$CI->db->where('project_task_id', $id);
// 	$CI->db->where('task_delete_status', 'no');
// 	$query = $CI->db->get();
// 	$result =  $query->result();
// 	if(!empty($result) && !empty($id)){
// 		return $result[0]->task_title;
// 	}else{
// 		return '';
// 	}
// }



?>