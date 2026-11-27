<?php

use Mpdf\Tag\Em;

defined('BASEPATH') or exit('Not direct script access allowed');

class ProjectMonitoringV2 extends MY_Controller
{

    public function __construct()
    {
        parent::__Construct();
        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }
        $this->load->model('CustomMdl');
        $this->load->model('PMISModel');
        isUserLoggedIn();
    }

    protected function getBaseProjectSQL()
    {
        $userId = (int)$this->session->userdata('cv_user_id');

        return " p.project_status = 1
             AND p.is_deleted = 0
             AND p.project_id IN (
                 SELECT project_id FROM tbl_user_project
                 WHERE user_id = $userId AND allowed_status = 1
             ) ";
    }
    private function _getFilters()
    {
        $switch_fund_type = $this->input->post('switch_fund_type');
        $district_id             = $this->input->post('district_id');
        $department_id           = $this->input->post('department_id');
        $agency_id               = $this->input->post('agency_id');
        $project_id              = $this->input->post('project_id');
        $is_critical             = $this->input->post('is_critical');
        $project_category_id     = $this->input->post('project_category_id');
        $project_priority        = $this->input->post('project_priority');
        $national_priority       = $this->input->post('national_priority');
        $infrastructure_type     = $this->input->post('infrastructure_type');
        $monitoring_time         = $this->input->post('monitoring_time');
        $committee_approval      = $this->input->post('committee_approval');
        $mantri_approval         = $this->input->post('mantri_approval');
        $budget_type             = $this->input->post('budget_type');
        $sfc_efc_psc_type        = $this->input->post('sfc_efc_psc_type');
        $sfc_efc_psc_approvals   = $this->input->post('sfc_efc_psc_approvals');
        $dpr_status              = $this->input->post('dpr_status');
        $technical_sanction      = $this->input->post('technical_sanction');
        $administrative_sanction = $this->input->post('administrative_sanction');
        $tender_published        = $this->input->post('tender_published');
        $technical_evaluation    = $this->input->post('technical_evaluation');
        $financial_evaluation    = $this->input->post('financial_evaluation');
        $financial_sanction      = $this->input->post('financial_sanction');
        $loi_issued              = $this->input->post('loi_issued');
        $agreement_signed        = $this->input->post('agreement_signed');
        $work_order_issued       = $this->input->post('work_order_issued');
        $project_plan            = $this->input->post('project_plan');
        $cost_range              = $this->input->post('cost_range');

        $condi = "";

        if (!empty($district_id)) {
            $districts = (array)$district_id;
            $conditions = [];
            foreach ($districts as $id) {
                $id = (int)$id;
                if ($id > 0) {
                    $conditions[] = "FIND_IN_SET($id, p.project_districts_id)";
                }
            }
            if (!empty($conditions)) {
                $condi .= " AND (" . implode(" OR ", $conditions) . ")";
            }
        }

        if (!empty($department_id)) {
            $dept_ids = implode(",", array_map('intval', (array)$department_id));
            if (!empty($dept_ids)) {
                $condi .= " AND p.project_department_id IN ($dept_ids)";
            }
        }

        if (!empty($agency_id)) {
            $agency_ids = implode(",", array_map('intval', (array)$agency_id));
            if (!empty($agency_ids)) {
                $condi .= " AND p.executing_agency_id IN ($agency_ids)";
            }
        }
        if (!empty($project_id)) {
            $project_ids = implode(",", array_map('intval', (array)$project_id));
            if (!empty($project_ids)) {
                $condi .= " AND p.project_id IN ($project_ids)";
            }
        }
        if (!empty($project_category_id)) {
            $category_ids = implode(",", array_map('intval', (array)$project_category_id));
            if (!empty($category_ids)) {
                $condi .= " AND p.project_category_id IN ($category_ids)";
            }
        }

        if (!empty($sfc_efc_psc_type)) {
            $condi .= " AND p.sfc_efc_psc_type = " . $this->db->escape($sfc_efc_psc_type);
        }

        if (!empty($sfc_efc_psc_approvals)) {
            $condi .= " AND p.sfc_efc_psc_approvals = " . (int)$sfc_efc_psc_approvals;
        }

        if ($switch_fund_type == '223') {
            $condi .= " AND FIND_IN_SET('223', p.budget_type) > 0";
        } elseif ($switch_fund_type === '0') {
            $condi .= " AND (FIND_IN_SET('223', p.budget_type) = 0 OR p.budget_type IS NULL OR p.budget_type = '')";
        }
        if ($is_critical !== '') {
            $condi .= " AND p.is_critical_project = " . $this->db->escape($is_critical);
        }

        if ($committee_approval !== '') {
            $condi .= " AND p.committee_approval = " . $this->db->escape($committee_approval);
        }

        if ($mantri_approval !== '') {
            $condi .= " AND p.mantri_approval = " . $this->db->escape($mantri_approval);
        }

        if ($national_priority !== '' && $national_priority !== '--Select--') {
            $condi .= " AND p.national_priority = " . (int)$national_priority;
        }

        if ($infrastructure_type !== '' && $infrastructure_type !== '--Select--') {
            $condi .= " AND p.infrastructure_type = " . (int)$infrastructure_type;
        }

        if ($monitoring_time !== '' && $monitoring_time !== '--Select--') {
            $condi .= " AND p.monitoring_time = " . (int)$monitoring_time;
        }

        if ($project_priority !== '' && $project_priority !== '--Select--') {
            $condi .= " AND p.project_priority = " . (int)$project_priority;
        }

        if ($budget_type !== '') {
            $condi .= " AND FIND_IN_SET(" . $this->db->escape($budget_type) . ", p.budget_type)";
        }

        if ($sfc_efc_psc_type !== '') {
            $condi .= " AND p.sfc_efc_psc_type = " . $this->db->escape($sfc_efc_psc_type);
        }

        if ($sfc_efc_psc_approvals !== '') {
            $condi .= " AND p.sfc_efc_psc_approvals = " . (int)$sfc_efc_psc_approvals;
        }

        if ($dpr_status !== '') {
            $condi .= " AND p.dpr_status = " . (int)$dpr_status;
        }

        if ($technical_sanction !== '') {
            $condi .= " AND p.technical_sanction = " . (int)$technical_sanction;
        }

        if ($administrative_sanction !== '') {
            $condi .= " AND p.administrative_sanction = " . (int)$administrative_sanction;
        }

        if ($tender_published !== '') {
            $condi .= " AND p.tender_published = " . (int)$tender_published;
        }

        if ($technical_evaluation !== '') {
            $condi .= " AND p.technical_evaluation = " . (int)$technical_evaluation;
        }

        if ($financial_evaluation !== '') {
            $condi .= " AND p.financial_evaluation = " . (int)$financial_evaluation;
        }

        if ($financial_sanction !== '') {
            $condi .= " AND p.financial_sanction = " . (int)$financial_sanction;
        }

        if ($loi_issued !== '') {
            $condi .= " AND p.loi_issued = " . (int)$loi_issued;
        }

        if ($agreement_signed !== '') {
            $condi .= " AND p.agreement_signed = " . (int)$agreement_signed;
        }

        if ($work_order_issued !== '') {
            $condi .= " AND p.work_order_issued = " . (int)$work_order_issued;
        }

        if (!empty($cost_range)) {
            $cost_range = (array)$cost_range;
            $costconditions = [];
            foreach ($cost_range as $range) {
                $range = trim($range);
                if ($range !== '') {
                    $costconditions[] = "p.mantri_sanctioned_amount $range";
                }
            }
            if (!empty($costconditions)) {
                $condi .= " AND (" . implode(' OR ', $costconditions) . ")";
            }
        }

        return $condi;
    }


    public function index()
    {
        $userId = (int)$this->session->userdata('cv_user_id');
        $data['title'] = 'Primary Dashboard';
        $data['content'] = 'primary_dashboard';
        $data['district_list'] = $this->PMISModel->getDistrict($userId);
        $data['department_list'] = $this->PMISModel->getDepartment($userId);
        $data['agency_list'] = $this->PMISModel->getAgency($userId);
        $data['project_list'] = $this->PMISModel->getProjects($userId);
        $data['Category_List'] = $this->PMISModel->getCategory($userId);
        $this->load->view('ProjectMonitoringV2/index', $data);
    }

    public function projectMonitoringAjax()
    {
        $userId      = (int)$this->session->userdata('cv_user_id');
        $whereCondi  = " AND p.is_deleted = 0 AND p.project_status = 1";
        $whereCondi .= $this->_getFilters();

        $projecttype = $this->input->post('type');
        $view_mode   = $this->input->post('view_mode');
        $depttype    = $this->input->post('depttype');

        // $typeFilter  = $this->_getProjectTypeFilter($projecttype);
        $view_type   = '';

        if (!empty($view_mode) && !empty($depttype) && $depttype != 'ViewAllProjectData') {
            if ($view_mode == 'department') {
                $view_type .= " AND p.project_department_id = " . (int)$depttype;
            } elseif ($view_mode == 'agency') {
                $view_type .= " AND p.executing_agency_id = " . (int)$depttype;
            } elseif ($view_mode == 'category') {
                $view_type .= " AND p.project_category_id = " . (int)$depttype;
            }
        }

        $sql = " SELECT p.*,
            p.project_id AS newProjectIDforall,
            d.district_name AS districtNames,

            IFNULL(photoInfo.total_photos, 0) AS total_photos,
            photoInfo.last_date,

            IFNULL(manpowerInfo.total_manpower, 0) AS total_manpower,
            IFNULL(manpowerInfo.total_machinery, 0) AS total_machinery,
            manpowerInfo.last_manpower_date,

            IFNULL(kmlInfo.kml_uploads, 0) AS kml_uploads,

            CASE WHEN taskInfo.total_tasks > 0 THEN 'Yes' ELSE 'No' END AS is_projectPlan,
            IFNULL(taskInfo.total_tasks, 0) AS total_tasks,
            IFNULL(taskInfo.total_activities, 0) AS total_activities,

            r.is_critical_yes_remark, r.is_critical_no_remark,
            r.committee_completed_remark, r.committee_pending_remark, r.committee_not_required_remark,
            r.mantri_completed_remark, r.mantri_pending_remark, r.mantri_not_required_remark,
            r.sfc_completed_remark, r.sfc_pending_remark, r.sfc_not_required_remark,
            r.dpr_under_preparation_remark, r.dpr_prepared_remark, r.dpr_tender_with_dpr_remark, r.dpr_not_required_remark,
            r.technical_sanction_completed_remark, r.technical_sanction_pending_remark, r.technical_sanction_not_required_remark,
            r.administrative_sanction_completed_remark, r.administrative_sanction_pending_remark, r.administrative_sanction_not_required_remark,
            r.vender_onboard_yes_remark, r.vender_onboard_no_remark,
            r.loi_issued_yes_remark, r.loi_issued_no_remark,
            r.agreement_signed_yes_remark, r.agreement_signed_no_remark,
            r.work_order_issued_yes_remark, r.work_order_issued_no_remark,
            r.implementation_start_yes_remark, r.implementation_start_no_remark,

            fundInfo.agency_ids,
            fundInfo.agency_role_ids,

            IFNULL(nocInfo.total_noc, 0) AS total_noc,
            IFNULL(nocInfo.noc_completed, 0) AS noc_completed,
            IFNULL(nocInfo.noc_pending, 0) AS noc_pending,

            IFNULL(ddInfo.total_drawing, 0) AS total_drawing,
            IFNULL(ddInfo.pending_drawing, 0) AS pending_drawing,
            IFNULL(ddInfo.approved_drawing, 0) AS approved_drawing,
            IFNULL(ddInfo.rejected_drawing, 0) AS rejected_drawing,

            IFNULL(inspInfo.total_inspection, 0) AS total_inspection,
            IFNULL(inspInfo.atr_submitted, 0) AS atr_submitted,

            IFNULL(scnInfo.total_scn, 0) AS total_scn,
            IFNULL(scnInfo.scn_closed, 0) AS scn_closed,

            CASE
                WHEN tender.tender_successful = 1 THEN 'Successful'
                WHEN tender.tender_successful = 0 THEN 'Failed'
                WHEN tender.tender_successful = 2 OR tender.tender_successful IS NULL THEN
                    CASE
                        WHEN t1.cntCall = 1 THEN 'First Call'
                        WHEN t1.cntCall = 2 THEN 'Second Call'
                        WHEN t1.cntCall = 3 THEN 'Third Call'
                        WHEN t1.cntCall > 3 THEN CONCAT(t1.cntCall, 'th Call')
                        ELSE 'No Call'
                    END
                ELSE 'Failed'
            END AS latest_tnd_status_label

        FROM tbl_project p

        LEFT JOIN tbl_districts d
            ON d.id = p.project_districts_id

        LEFT JOIN (
            SELECT project_id,
                COUNT(*) AS total_photos,
                MAX(DATE(created_on)) AS last_date
            FROM tbl_project_photo
            WHERE is_deleted = 0
            GROUP BY project_id
        ) photoInfo ON photoInfo.project_id = p.project_id

        LEFT JOIN (
            SELECT project_id,
                SUM(no_of_manpower) AS total_manpower,
                SUM(no_of_machinery) AS total_machinery,
                MAX(manpower_machinery_date) AS last_manpower_date
            FROM tbl_project_manpower_machinery
            GROUP BY project_id
        ) manpowerInfo ON manpowerInfo.project_id = p.project_id

        LEFT JOIN (
            SELECT project_id, COUNT(*) AS kml_uploads
            FROM tbl_project_location_mapping
            GROUP BY project_id
        ) kmlInfo ON kmlInfo.project_id = p.project_id

        LEFT JOIN (
            SELECT t.project_id,
                COUNT(DISTINCT t.project_task_id) AS total_tasks,
                COUNT(DISTINCT a.project_task_activity_id) AS total_activities
            FROM tbl_project_task t
            LEFT JOIN tbl_project_task_activity a
                ON a.project_id = t.project_id
                AND a.activity_delete_status = 'no'
            WHERE t.task_delete_status = 'no'
            GROUP BY t.project_id
        ) taskInfo ON taskInfo.project_id = p.project_id

        LEFT JOIN tbl_project_input_wise_remark r
            ON r.project_id = p.project_id

        LEFT JOIN (
            SELECT dam.project_id,
                GROUP_CONCAT(DISTINCT c.agency_id) AS agency_ids,
                GROUP_CONCAT(DISTINCT c.agency_role_id) AS agency_role_ids
            FROM tbl_project_donar_agency_mapping dam
            JOIN tbl_agency c ON c.agency_id = dam.agency_id
            WHERE dam.agency_id > 0
            GROUP BY dam.project_id
        ) fundInfo ON fundInfo.project_id = p.project_id

        LEFT JOIN (
            SELECT project_id,
                COUNT(*) AS total_noc,
                COUNT(CASE WHEN noc_status = 1 THEN 1 END) AS noc_completed,
                COUNT(CASE WHEN noc_status = 0 THEN 1 END) AS noc_pending
            FROM tbl_project_noc
            GROUP BY project_id
        ) nocInfo ON nocInfo.project_id = p.project_id

        LEFT JOIN (
            SELECT project_id,
                COUNT(*) AS total_drawing,
                COUNT(CASE WHEN design_drawing_status = 2 THEN 1 END) AS pending_drawing,
                COUNT(CASE WHEN design_drawing_status = 3 THEN 1 END) AS approved_drawing,
                COUNT(CASE WHEN design_drawing_status = 4 THEN 1 END) AS rejected_drawing
            FROM tbl_project_design_drawing
            GROUP BY project_id
        ) ddInfo ON ddInfo.project_id = p.project_id

        LEFT JOIN (
            SELECT project_id,
                COUNT(*) AS total_inspection,
                COUNT(CASE WHEN summary_action_taken_status = 1 THEN 1 END) AS atr_submitted
            FROM tbl_inspection_summary
            WHERE summary_inspection_status = 1
            GROUP BY project_id
        ) inspInfo ON inspInfo.project_id = p.project_id

        LEFT JOIN (
            SELECT project_id,
                COUNT(*) AS total_scn,
                COUNT(CASE WHEN scn_response_status = 1 THEN 1 END) AS scn_closed
            FROM tbl_scn
            GROUP BY project_id
        ) scnInfo ON scnInfo.project_id = p.project_id

        LEFT JOIN (
            SELECT project_id,
                MAX(id) AS latest_id,
                COUNT(id) AS cntCall
            FROM tbl_project_add_new_call
            WHERE status = 0
            GROUP BY project_id
        ) t1 ON t1.project_id = p.project_id
        LEFT JOIN tbl_project_add_new_call tender
            ON tender.id = t1.latest_id

        WHERE p.project_status = 1
            AND p.is_deleted = 0
            AND p.project_id IN (
                SELECT project_id FROM tbl_user_project
                WHERE user_id = $userId AND allowed_status = 1
            )
         $whereCondi $view_type

        ORDER BY p.project_title ASC ";

        $projectResults = $this->CommonMdl->rawQueryObj($sql);
        $data['deptProArr'] = $projectResults;

        $htmlReporting = $this->load->view('ProjectMonitoringV2/ProjectMonitoringAjax', $data, TRUE);
        echo $htmlReporting;
    }

    public function ajaxGetProjectPhotos()
    {
        $this->load->helper('project_plan_helper');
        $project_id = $this->input->post('project_id');
        $projectData = $this->CommonMdl->getRow('tbl_project', '*', array('project_id' =>  $project_id));
        if (!empty($projectData)) {

            //  $conArray = array('department_id' => array($projectData->project_department_id));
            // $getProgressDetails = projectPhysicalProgressNew($project_id, $conArray);
            $conArray = array('department_id' => array($projectData->project_department_id));
            $projectProgressResult = projectPhysicalProgressNew($project_id, $conArray);

            if (!empty($projectProgressResult)) {
                $projectData->project_start_date = $projectProgressResult[0]['project_start_date'];
                $projectData->project_completion_date = $projectProgressResult[0]['project_completion_date'];
            } else {
                $projectData->project_start_date = '';
                $projectData->project_completion_date = '';
            }



            $actualProgress   = isset($projectProgressResult[0]['actualProgress']) ? $projectProgressResult[0]['actualProgress'] : 0.00;
            $expectedProgress = isset($projectProgressResult[0]['requiredPercentage']) ? $projectProgressResult[0]['requiredPercentage'] : 0.00;

            $actualEndDate = !empty($projectProgressResult[0]['end']) ? date('Y-m-d', $projectProgressResult[0]['end'] / 1000)  : '';

            $calculateEndDateWithDelay = !empty($projectProgressResult[0]['expectedEndDateValue'])
                ? date('Y-m-d', strtotime($projectProgressResult[0]['expectedEndDateValue']))
                :  $actualEndDate;

            $NumberOfDayDelay = getDaysBetween2Dates($actualEndDate, $calculateEndDateWithDelay);

            $result['actualProgress'] =  $actualProgress;
            $result['expectedProgress'] =  $expectedProgress;


            if (!empty($projectProgressResult) && count($projectProgressResult[0])) {
                $projectData->actualProgress = $projectProgressResult[0]['actualProgress'];
                $projectData->requiredPercentage = $projectProgressResult[0]['requiredPercentage'];
            } else {
                $projectData->actualProgress = 0;
                $projectData->requiredPercentage = 0;
            }
        }

        $data['projectDetails'] = $projectData;





        $data['combined_media'] = get_project_combined_media($project_id);
        $this->load->view('project-list-ajax/ajax_photo_modal_view', $data);
    }
    public function ajaxGetManpowerData()
    {
        $project_id = $this->input->post('project_id');
        $data['manpower_list'] =  $this->CommonMdl->getResult('tbl_project_manpower_machinery', '*', ['project_id' => $project_id], array('col_name' => 'id', 'order' => 'asc'));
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
}
