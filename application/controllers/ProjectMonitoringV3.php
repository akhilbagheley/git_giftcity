<?php

use Mpdf\Tag\Em;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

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
        // $status     = $this->input->post('status'); // 0, 1, 'all'


        if (!$project_id) {
            show_error('Project ID is required');
        }

        $this->db->select('p.*, t.noc_type_name');
        $this->db->from('tbl_project_noc p');
        $this->db->join('tbl_noc_type t', 'p.noc_type = t.id', 'left');
        $this->db->where('p.project_id', $project_id);

        // if ($status !== 'all') {
        //     $this->db->where('p.noc_status', $status);
        // }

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
        $dd_status  = $this->input->post('ddStatus');

        $statusMap = [
            'Submitted' => 1,
            'Approval Pending' => 2,
            'Approved' => 3,
            'Rejected' => 4
        ];

        $this->db->select('*');
        $this->db->from('tbl_project_design_drawing r');
        $this->db->where('r.project_id', $project_id);

        if ($dd_status === 'Not Updated') {
            $this->db->group_start();
            $this->db->where('r.design_drawing_status', 0);
            $this->db->or_where('r.design_drawing_status', '');
            $this->db->group_end();
        } elseif (isset($statusMap[$dd_status])) {
            $this->db->where('r.design_drawing_status', $statusMap[$dd_status]);
        }
        // $dd_status === 'all' → no status WHERE clause added → returns every status

        $this->db->order_by('r.created_on', 'DESC');
        $query = $this->db->get();
        $projectDesignDrawing = $query->result();

        $data['projectDesignDrawing'] = $projectDesignDrawing;
        // print_data($data['projectDesignDrawing']);
        $this->load->view('project-list-ajax/ajax_design_drawing_table', $data);
    }

    public function ajaxGetInspectionDetails()
    {
        $project_id = $this->input->post('project_id');
        $status = $this->input->post('status'); // 'all', 1 (Completed), or 2 (Pending)

        $this->db->select('p.project_title, u.user_full_name, a.start_date as allotted_date, r.inspection_date as completed_date, r.report_file, r.inspection_status');
        $this->db->from('tbl_project_inspection_allotments a');
        $this->db->join('tbl_project_inspection_reports r', 'a.id = r.inspection_allotments_id', 'left');
        $this->db->join('tbl_project p', 'a.project_id = p.project_id', 'left');
        $this->db->join('tbl_user u', 'a.officer_id = u.user_id', 'left');
        $this->db->where('a.project_id', $project_id);
        $this->db->order_by('a.start_date', 'DESC');
        $query = $this->db->get();
        $rawData = $query->result();

        // FIX: compute a normalized status per row instead of relying only on
        // r.inspection_status, since a LEFT JOIN with no matching report leaves it NULL
        // (i.e. allotted but not yet inspected = Pending, not "unknown").
        $listData = [];
        foreach ($rawData as $row) {
            $isCompleted = (!empty($row->inspection_status) && (int)$row->inspection_status === 1);
            $row->computed_status = $isCompleted ? 'Completed' : 'Pending';
            $row->computed_status_code = $isCompleted ? 1 : 2;

            // Apply status filter here in PHP, now that status is normalized
            if ($status == 1 && $row->computed_status_code != 1) continue; // want Completed only
            if ($status == 2 && $row->computed_status_code != 2) continue; // want Pending only
            // status === 'all' → no filtering, keep every row

            $listData[] = $row;
        }

        $data['listData'] = $listData;
        $this->load->view('project-list-ajax/ajax_inspection_detail_view', $data);
    }


    public function exportMonitoring()
    {
        include_once(FCPATH . 'vendor/excel/autoload.php');
        $spreadsheet = new Spreadsheet();
        $writer = new Xlsx($spreadsheet);
        $writer->setPreCalculateFormulas(false);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Project Details');
        $userId = $this->session->userdata('cv_user_id');

        $department_id  = $this->input->post('department_id') ?? [];
        $project_id  = $this->input->post('project_id');
        $is_critical  = $this->input->post('is_critical');
        $project_category_id  = $this->input->post('project_category_id');
        $project_priority  = $this->input->post('project_priority');
        $national_priority  = $this->input->post('national_priority');
        $infrastructure_type  = $this->input->post('infrastructure_type');
        $monitoring_time  = $this->input->post('monitoring_time');
        $committee_approval  = $this->input->post('committee_approval');
        $mantri_approval  = $this->input->post('mantri_approval');
        $sfc_efc_psc_type  = $this->input->post('sfc_efc_psc_type');
        $sfc_efc_psc_approvals  = $this->input->post('sfc_efc_psc_approvals');
        $dpr_status  = $this->input->post('dpr_status');
        $technical_sanction  = $this->input->post('technical_sanction');
        $administrative_sanction  = $this->input->post('administrative_sanction');
        $tender_published  = $this->input->post('tender_published');
        $technical_evaluation  = $this->input->post('technical_evaluation');
        $financial_evaluation  = $this->input->post('financial_evaluation');
        $financial_sanction  = $this->input->post('financial_sanction');
        $loi_issued  = $this->input->post('loi_issued');
        $agreement_signed  = $this->input->post('agreement_signed');
        $work_order_issued  = $this->input->post('work_order_issued');

        $last_updated = $this->input->post('last_updated');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');

        if ($start_date != '') {
            $start_date = date('Y-m-d', strtotime($start_date));
        }
        if ($end_date != '') {
            $end_date = date('Y-m-d', strtotime($end_date));
        }


        $whereCondi1 = ' AND p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1)  AND p.is_deleted=0';
        $whereCondi = ' AND tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1)  AND tbl_project.is_deleted=0';

        if (!empty($department_id)) {
            $department_id = implode(',', $department_id);
            if ($department_ids != '') {
                $whereCondi .= " AND (tbl_project.project_department_id IN($department_ids) OR tbl_project.executing_agency_id IN($department_ids))";
            }
        }
        $whereCondiTender = '';
        $whereCondisubtenderTender = '';
        if ($project_id > 0) {
            $whereCondi .= " AND tbl_project.project_id='$project_id'";
            $whereCondiTender = " AND p.project_id = '$project_id'";
            $whereCondisubtenderTender = " AND project_id = '$project_id'";

            // if ($project_id > 0) {
            // 	$whereCondi .= " AND tbl_project.project_id='$project_id'";
        }
        // if ($project_id > 0) {
        // 	$whereCondi .= " AND tbl_project.project_id='$project_id'";
        // }
        if (isset($is_critical) && $is_critical != '') {
            $whereCondi .= " AND tbl_project.is_critical_project='$is_critical'";
        }
        if (!empty($project_category) && $project_category > 0) {
            $whereCondi .= " AND tbl_project.project_category_id='$project_category'";
        }

        if ($project_priority != '' && $project_priority != '--Select--') {
            $whereCondi .= " AND tbl_project.project_priority=$project_priority";
        }

        if ($national_priority != '' && $national_priority != '--Select--') {
            $whereCondi .= " AND tbl_project.national_priority=$national_priority";
        }

        if ($infrastructure_type != '' && $infrastructure_type != '--Select--') {
            $whereCondi .= " AND tbl_project.infrastructure_type=$infrastructure_type";
        }

        if ($monitoring_time != '' && $monitoring_time != '--Select--') {
            $whereCondi .= " AND tbl_project.monitoring_time=$monitoring_time";
        }

        if ($committee_approval != '' && $committee_approval != '--Select--') {
            $whereCondi .= " AND tbl_project.committee_approval=$committee_approval";
        }

        if ($mantri_approval != '' && $mantri_approval != '--Select--') {
            $whereCondi .= " AND tbl_project.mantri_approval=$mantri_approval";
        }
        if ($sfc_efc_psc_type != '' && $sfc_efc_psc_type != '--Select--') {
            $whereCondi .= " AND tbl_project.sfc_efc_psc_type=$sfc_efc_psc_type";
        }
        if ($sfc_efc_psc_approvals != '' && $sfc_efc_psc_approvals != '--Select--') {
            $whereCondi .= " AND tbl_project.sfc_efc_psc_approvals=$sfc_efc_psc_approvals";
        }
        if ($dpr_status != '' && $dpr_status != '--Select--') {
            $whereCondi .= " AND tbl_project.dpr_status=$dpr_status";
        }
        if ($technical_sanction != '' && $technical_sanction != '--Select--') {
            $whereCondi .= " AND tbl_project.technical_sanction=$technical_sanction";
        }
        if ($administrative_sanction != '' && $administrative_sanction != '--Select--') {
            $whereCondi .= " AND tbl_project.administrative_sanction=$administrative_sanction";
        }
        if ($tender_published != '' && $tender_published != '--Select--') {
            $whereCondi .= " AND tbl_project.tender_published=$tender_published";
        }
        if ($technical_evaluation != '' && $technical_evaluation != '--Select--') {
            $whereCondi .= " AND tbl_project.technical_evaluation=$technical_evaluation";
        }
        if ($financial_evaluation != '' && $financial_evaluation != '--Select--') {
            $whereCondi .= " AND tbl_project.financial_evaluation=$financial_evaluation";
        }
        if ($financial_sanction != '' && $financial_sanction != '--Select--') {
            $whereCondi .= " AND tbl_project.financial_sanction=$financial_sanction";
        }

        if ($loi_issued != '' && $loi_issued != '--Select--') {
            $whereCondi .= " AND tbl_project.loi_issued=$loi_issued";
        }
        if ($agreement_signed != '' && $agreement_signed != '--Select--') {
            $whereCondi .= " AND tbl_project.agreement_signed=$agreement_signed";
        }
        if ($work_order_issued != '' && $work_order_issued != '--Select--') {
            $whereCondi .= " AND tbl_project.work_order_issued=$work_order_issued";
        }


        if ($start_date != '' && $end_date != '') {
            $whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_completion_date <= '$end_date'";
        } elseif ($start_date != '') {
            $whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_start_date != '0000-00-00'";
        } elseif ($end_date != '') {
            $whereCondi .= " AND tbl_project.project_completion_date <= '$end_date' AND tbl_project.project_completion_date != '0000-00-00'";
        }

        if (!empty($last_updated)) {
            if ($last_updated == '7') {
                $whereCondi .= " AND DATEDIFF(NOW(), tbl_project.updated_on) <= 7 ";
            } elseif ($last_updated == '8-15') {
                $whereCondi .= " AND DATEDIFF(NOW(), tbl_project.updated_on) BETWEEN 8 AND 15 ";
            } elseif ($last_updated == '16-30') {
                $whereCondi .= " AND DATEDIFF(NOW(), tbl_project.updated_on) BETWEEN 16 AND 30 ";
            } elseif ($last_updated == '30+') {
                $whereCondi .= " AND DATEDIFF(NOW(), tbl_project.updated_on) > 30 ";
            }
        }

        // 1st table start
        // $where = array('project_type' => 'cv');
        // if ($this->input->get('status') != '') {
        // 	$where['project_status'] = $this->input->get('status');

        // }
        $whereCondi1 .= $this->_getFilters();


        $sqlUserProject = "SELECT p.* FROM `tbl_project` p WHERE p.project_status=1 AND p.is_deleted = 0 $whereCondi1 ORDER BY p.`project_title` ASC";

        $user_pro_list = $this->CommonMdl->rawQueryObj($sqlUserProject);

        //key value pair
        $proTitleArr = array();
        $dpt_ids = "";
        if (!empty($user_pro_list)) {
            foreach ($user_pro_list as $proVal) {
                if ($proVal->project_department_id != '') {
                    $dpt_ids .= $proVal->project_department_id . ',';
                }
                // $proTitleArr[$proVal->project_id] = $proVal->group_name_id;
                $proTitleArr[$proVal->project_id] = $proVal->group_name_id;
            }
        }
        // $dpt_ids = rtrim($dpt_ids, ',');
        // if ($dpt_ids != '') {
        // 	$data['departentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids)");
        // }
        $budgetMapping = [];


        $departentListArr = $this->CommonMdl->getResult('tbl_agency', '*', array('agency_status' => 1));
        if (!empty($departentListArr)) {
            foreach ($departentListArr as $deptData) {
                $budgetMapping[$deptData->agency_id] = $deptData->agency_name;
            }
        }
        $data['budgetMapping'] = $budgetMapping;

        // tender info for excel downlolad
        // $tenderPublishedArr = $this->CommonMdl->rawQueryObj("SELECT tbl_project.project_id, COUNT(tbl_project_add_new_call.id) AS cntCall, tbl_project_add_new_call.status, tbl_project_add_new_call.tender_successful FROM tbl_project LEFT JOIN  tbl_project_add_new_call ON tbl_project.project_id = tbl_project_add_new_call.project_id AND tbl_project_add_new_call.status = 0 LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_project.project_department_id GROUP BY tbl_project.project_id ORDER BY tbl_project_add_new_call.id DESC");
        $tenderPublishedArr = $this->CommonMdl->rawQueryObj("
				SELECT c.*,
					p.project_title,
					a.agency_name AS department_name,
					cnt.cntCall
				FROM tbl_project_add_new_call c
				LEFT JOIN tbl_project p ON p.project_id = c.project_id
				LEFT JOIN tbl_agency a ON a.agency_id = p.project_department_id
				-- Subquery for last inserted record per project
				INNER JOIN (
					SELECT project_id, MAX(id) AS max_id
					FROM tbl_project_add_new_call
					WHERE status = 0 $whereCondisubtenderTender
					GROUP BY project_id
				) latest ON latest.project_id = c.project_id AND latest.max_id = c.id
				-- Subquery for count of all calls per project
				LEFT JOIN (
					SELECT project_id, COUNT(*) AS cntCall
					FROM tbl_project_add_new_call
					WHERE status = 0 $whereCondisubtenderTender
					GROUP BY project_id
				) cnt ON cnt.project_id = c.project_id
				WHERE c.status = 0 $whereCondiTender
			");

        $tenderCallArr = [];
        $ordinals = [
            " -",
            "First Call",
            "Second Call",
            "Third Call",
            "Fourth Call",
            "Fifth Call",
            "Sixth Call",
            "Seventh Call",
            "Eighth Call",
            "Ninth Call",
            "Tenth Call",
            "Eleventh Call",
            "Twelfth Call",
            "Thirteenth Call",
            "Fourteenth Call",
            "Fifteenth Call",
            "Sixteenth Call",
            "Seventeenth Call",
            "Eighteenth Call",
            "Nineteenth Call",
            "Twentieth Call",
            "Twenty-First Call",
            "Twenty-Second Call",
            "Twenty-Third Call",
            "Twenty-Fourth Call",
            "Twenty-Fifth Call",
            "Twenty-Sixth Call",
            "Twenty-Seventh Call",
            "Twenty-Eighth Call",
            "Twenty-Ninth Call",
            "Thirtieth Call"
        ];


        if (!empty($tenderPublishedArr)) {
            foreach ($tenderPublishedArr as $tenpubDAta) {
                // print_data($tenpubDAta);
                $tenderCallArr[$tenpubDAta->project_id] = ['cntcall' => $ordinals[(int)$tenpubDAta->cntCall], 'callStatus' => $tenpubDAta->tender_successful];
            }
        }
        // print_data($tenderCallArr);
        $data['tenderCallArr'] = $tenderCallArr;

        // $listData1 = $this->CommonMdl->getUsersProjectAllData($this->session->userdata('cv_user_id'), '');
        // print_data($listData1);
        // echo $this->db->last_query();die;

        $sqlProjectAll = "SELECT `p`.* FROM `tbl_project` p  WHERE p.project_status=1 AND p.is_deleted = 0 $whereCondi1 ORDER BY p.`project_title` ASC";
        $listData1 = $this->CommonMdl->rawQueryObj($sqlProjectAll);

        $data['projects'] = [];
        foreach ($listData1 as $key => $project) {
            $res = getProjectStatus($project->project_id);
            $project->districtNames = '';
            $getDistrictIDS = (!empty($project->project_districts_id) && $project->project_districts_id != '') ? explode(",", $project->project_districts_id) : [];
            if (!empty($getDistrictIDS) && count($getDistrictIDS) > 0) {
                foreach ($getDistrictIDS as $dkey => $district) {
                    if ($dkey == 0) {
                        $project->districtNames .= getDistrictName($district);
                    } else {
                        $project->districtNames .= ", " . getDistrictName($district);
                    }
                }
            }
            $getPhotoesOfProject = $this->CommonMdl->getResult('tbl_project_photo', '*', array('project_id' => $project->project_id, 'status' => 0));
            $project->photoesCount =  (!empty($getPhotoesOfProject) && count($getPhotoesOfProject) > 0) ? count($getPhotoesOfProject) : 'No';

            $getKMLOfProject = $this->CommonMdl->getResult('tbl_project_location_mapping', '*', array('project_id' => $project->project_id));

            $project->kmlProjectCount =  (!empty($getKMLOfProject) && count($getKMLOfProject) > 0) ? 'Yes' : 'No';

            if ($res->actualProgress >= 100) {
                $project->project_completed = 1;
            } else {
                $project->project_completed = 0;
            }
            if ($this->input->get('completed') != '' && $this->input->get('completed') == 1) {
                if ($project->project_completed == 1) {
                    array_push($data['projects'], $project);
                }
            } else {
                array_push($data['projects'], $project);
            }
        }
        $physicalProgressArr = $this->projectPhysicalProgress();



        //	print_data($physicalProgressArr);
        $progressArr = [];
        if (!empty($physicalProgressArr)) {
            foreach ($physicalProgressArr as $physiData) {
                $progressArr[$physiData['p_id']]['physical_progress'] = number_format($physiData['actualProgress'], 2);
                $progressArr[$physiData['p_id']]['expected_physical_progress'] = number_format($physiData['requiredPercentage'], 2);
                $progressArr[$physiData['p_id']]['financial_progress'] = number_format($physiData['requiredPercentage'], 2);
                $progressArr[$physiData['p_id']]['actual_end_date'] = !empty($physiData['end']) ? date('Y-m-d', $physiData['end'] / 1000)  : '';
                $progressArr[$physiData['p_id']]['Planned_end_date'] =  !empty($physiData['expectedEndDateValue'])
                    ? date('Y-m-d', strtotime($physiData['expectedEndDateValue'])) :  $progressArr[$physiData['p_id']]['actual_end_date'];
                $progressArr[$physiData['p_id']]['taskDelayedBy'] = $physiData['taskDelayedBy'];
            }
        }
        $data['progressArr'] = $progressArr;

        $tenderPublishedArr = $this->CommonMdl->rawQueryObj("SELECT tbl_project.project_id,tbl_project.project_title,tbl_project_add_new_call.* FROM tbl_project_add_new_call LEFT JOIN  tbl_project ON tbl_project.project_id = tbl_project_add_new_call.project_id AND tbl_project_add_new_call.status = 0 LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_project.project_department_id WHERE tbl_project.project_status=1 AND tbl_project.is_deleted = 0 $whereCondi ORDER BY tbl_project_add_new_call.project_id ASC");
        // print_data($tenderPublishedArr);

        $projectCategoryArr = [];
        $CategoryListArr = $this->CommonMdl->getResult('tbl_project_category', '*', array('category_status' => 1, 'category_delete_status' => 'no'));
        if (!empty($CategoryListArr)) {
            foreach ($CategoryListArr as $deptData) {
                $projectCategoryArr[$deptData->project_category_id] = $deptData->category_name;
            }
        }
        $data['projectCategoryArr'] = $projectCategoryArr;
        $data['CategoryListArr'] = $CategoryListArr;
        // 1st table
        // print_data($listData1);
        if (!empty($listData1)) {
            $counter1 = 6;
            $cnt = 1;
            foreach ($listData1 as $key => $project) {
                if ($key == 0) {


                    $headingElementArr1 = [
                        'Sr No',
                        'Project ID',
                        'Project Code',
                        'Project Name',
                        'Project Name Hindi',
                        'Project Details',
                        'Lead Department',
                        'Executing Department',
                        'Project Category',
                        'Districts',
                        'Proposed Tentative Cost',
                        'Status',
                        'Critical Project',
                        'Expected Completion Date',
                        'Project Priority',
                        'CM Announcement',
                        'National Priority',
                        'Infrastructure Type',
                        'Monitoring Frequency',
                        'Project Features',
                        'Project KPI ',
                        'Is Group Project?',
                        'Group Project Type',
                        'Group Name',
                        //'Physical Progress%',
                        //'Financial Progress%',
                        'CS Committee Approval',
                        'CS Committee Approval Date',
                        'CS Committee Sanctioned Amount (₹)',
                        'Mantri Parishad Approval',
                        'Matri Parishad Approval Date',
                        'Mantri Parishad Sanctioned Amount (₹)',
                        'SFC/EFC/PSC Approval Required',
                        'SFC/EFC/PSC Approval',
                        'SFC/EFC/PSC Application Date',
                        'SFC/EFC/PSC Approval Date',
                        'DPR Status',
                        'DPR Start Date',
                        'DPR Complete Date',
                        'Land Acquisition Required?',
                        'Land Acquisition Status',
                        'Land Type',
                        'Land Acquisition Description',
                        'Land Acquisition Area (In acres)',
                        'Land Acquisition Amount (₹)',
                        'Compensation Amount (₹)',
                        'Technical Sanction',
                        'Technical Sanction Date',
                        'Technical Sanction Amount (₹)',
                        'Administrative Sanction',
                        'Administrative Sanction Date',
                        'Administrative Sanction Amount (₹)',
                        'Tender Published',
                        'Tender Latest Call',
                        'Tender Published Date',
                        'Tender Closing Date',
                        'Technical Evaluation?',
                        'Technical Evaluation Date',
                        'Financial Evaluation?',
                        'Financial Evaluation Date',
                        'Financial Sanction?',
                        'Financial Sanction Date',
                        'Latest Tender Call Status',
                        'Remarks (On Failure) ',
                        'Vendor (Contractor) Onboard?',
                        'Vendor Name',
                        'LOI Issued?',
                        'LOI Date',
                        'Agreement Signed?',
                        'Agreement Date',
                        'Agreement Amount (₹)',
                        'Work Order Issued?',
                        'Work Order Issue Date',
                        'Project Start Date',
                        'Project End Date',
                        'Photos Uploaded',
                        'KML Uploaded',
                        'Project Plan',
                        'Physical Progress%',
                        'Financial Progress%',
                        'Financial Progress In Amount',
                        'NOC Created',
                        'NOC',
                        'Pending NOC',
                        'Budget head',
                        'Project Added On',
                        'Latest Remark',
                        'SFC/EFC/PSC Amount',
                        'DPR Amount',
                        'Last Photo Uploded',
                        'Manpower Uploded',
                        'KPI Uploded',
                        'Feature Uploded',
                        'Design & Drowing Uploded',
                        'Over All Cost',
                        'Actual Physical Progress (As Per Project Plan)',
                        'Expected Physical Progress',

                        'Department Fund',
                        'Simhastha Fund',
                        'Amrut',
                        'Public Private Partnership',
                        'Mandir Fund',
                        'CSR Fund',
                        'National Clean Air Program (NCAP)',

                        'Divisional Committee Approval Document',
                        'CS Committee Approval Document',
                        'Mantri Parishad Approval Document',
                        'Sfc/Efc/Psc Approval Document',
                        'DPR Uploded',
                        'Technical Sanction Document',
                        'Administrative Sanction Document',
                        'Tender Published (Latest Call) Document Uploaded',
                        'LOI Document Uploaded',
                        'Signed Agreement Uploaded',
                        'Work Order Uploaded',

                        'Total Task',
                        'Total Activities',
                        'Is Project Plan Valid',

                        'Divisional Committee Approval',
                        'Divisional Committee Approval Date',
                        'Divisional Committee Sanctioned Amount (₹)',

                        'Actual End Date',
                        'Planned End Date',
                        'No Of Delay In days',
                        'Project Last Updated',


                    ];
                    $column1 = 'A';
                    $sheet->mergeCells('A1:AP1');
                    $sheet->mergeCells('A2:AP2');
                    $sheet->setCellValue($column1 . '2', "Ujjain Simhasth 2028 Active Projects Data (Project Monitoring Module)");
                    $sheet->mergeCells('A3:AP3');
                    $sheet->mergeCells('A4:AP4');

                    $sheet->setCellValue($column1 . '3', "Date & Time: " . date('d/m/Y H:i'));

                    foreach ($headingElementArr1 as $headingEle1) {
                        $sheet->setCellValue($column1 . '5', $headingEle1);
                        $column1++;
                    }
                }

                // Now add project row data (you should create logic here based on $project)
                $col = 'A';
                $sheet->setCellValue($col++ . $counter1, $cnt); // Sr No
                $sheet->setCellValue($col++ . $counter1, $project->project_id); // Project ID
                $sheet->setCellValue($col++ . $counter1, $project->project_code); // Project Code
                $sheet->setCellValue($col++ . $counter1, $project->project_title); // Project Name
                $sheet->setCellValue($col++ . $counter1, $project->project_title_hi); // Project Name Hindi
                $sheet->setCellValue($col++ . $counter1, $project->project_details); // Project Details
                $sheet->setCellValue($col++ . $counter1, getAgencyNameById($project->project_department_id)); // Project Name
                $sheet->setCellValue($col++ . $counter1, getAgencyNameById($project->executing_agency_id)); // Project Name
                $sheet->setCellValue($col++ . $counter1, $projectCategoryArr[$project->project_category_id] ?? '-'); // Project Category
                $sheet->setCellValue($col++ . $counter1, $project->districtNames); // Project district Names
                $sheet->setCellValue($col++ . $counter1, $project->proposed_tentative_cost); // Project proposed_tentative_cost
                $sheet->setCellValue($col++ . $counter1, $project->project_status == 1 ? 'Active' : 'IN-Active'); // Status


                $isCritical = $project->is_critical_project;

                if ($isCritical === null || $isCritical === '') {
                    $sheet->setCellValue($col++ . $counter1, '-');
                } elseif ($isCritical == 1) {
                    $sheet->setCellValue($col++ . $counter1, 'Yes');
                } elseif ($isCritical == 0) {
                    $sheet->setCellValue($col++ . $counter1, 'No');
                } else {
                    $sheet->setCellValue($col++ . $counter1, '-');
                } // Critical Project
                $sheet->setCellValue($col++ . $counter1, $project->expected_completion_date ? date('d-m-Y', strtotime($project->expected_completion_date)) : '-'); // Expected Completion Date


                // Define a map from priority codes to labels
                $priorityMap = [1 => 'High', 2 => 'Medium', 3 => 'Low',];
                // Lookup the label, defaulting to '-'
                $projectPriority = $priorityMap[$project->project_priority] ?? '-';
                // Write the priority to the sheet
                $sheet->setCellValue($col++ . $counter1, $projectPriority);
                // Priority


                $sheet->setCellValue($col++ . $counter1, $project->cm_ghoshna == 1 ? 'Yes' : 'No'); // CM Announcement

                $sheet->setCellValue($col++ . $counter1, $project->national_priority == 1 ? 'Yes' : 'No'); // National Priority

                //==============Infrastructure Type ==================
                $typeMap = [1 => 'Temporary',  2 => 'Permanent',];
                $infrastructureLabel = $typeMap[$project->infrastructure_type] ?? '-';
                $sheet->setCellValue($col++ . $counter1, $infrastructureLabel);

                //==============Monitoring Frequency ===================
                $typeMap = [1 => 'Weekly',  2 => 'Half Monthly',  3 => 'Monthly',];
                $monitoringTimeLabel = $typeMap[$project->monitoring_time] ?? '-';
                $sheet->setCellValue($col++ . $counter1, $monitoringTimeLabel);

                //==============Project Features =================
                $sheet->setCellValue($col++ . $counter1, isProjectFeatures($project->project_id)); // Project PLAN

                //================Project KPI =========================
                $sheet->setCellValue($col++ . $counter1, isProjectKPI($project->project_id)); // Project KPI



                $isGroupProject = $project->is_group_project;

                if ($isGroupProject === null || $isGroupProject === '') {
                    $sheet->setCellValue($col++ . $counter1, '-');
                } elseif ($isGroupProject == 1) {
                    $sheet->setCellValue($col++ . $counter1, 'Yes');
                } elseif ($isGroupProject == 0) {
                    $sheet->setCellValue($col++ . $counter1, 'No');
                } else {
                    $sheet->setCellValue($col++ . $counter1, '-');
                }
                // Is Group Project?
                $groupType = '-';
                $groupName = '-';
                if ($project->is_group_project == 1) {
                    if ($project->pro_group_type == 1) {
                        $groupType = 'Primary';
                        $groupName = $project->group_name_id;
                    } elseif ($project->pro_group_type == 2) {
                        $groupType = 'Secondary';
                        if (!empty($project->group_name_id) && isset($proTitleArr[$project->group_name_id])) {
                            $groupName = $proTitleArr[$project->group_name_id];
                        }
                    }
                }




                $sheet->setCellValue($col++ . $counter1, $groupType); //'Group Project Type'
                $sheet->setCellValue($col++ . $counter1, $groupName); // Group Name

                //$sheet->setCellValue($col++ . $counter1, $progressArr[$project->project_id]['physical_progress'] ?? '0.00'); // Physical Progress%
                //$sheet->setCellValue($col++ . $counter1, $progressArr[$project->project_id]['financial_progress'] ?? '0.00'); // Financial Progress%

                $csCommitteeApproval = '-';
                $csCommitteeApprovalDate = '-';
                $csSanctionedAmount = '-';

                if (isset($project->committee_approval)) {
                    switch ($project->committee_approval) {
                        case 1:
                            $csCommitteeApproval = 'Completed';
                            $csCommitteeApprovalDate = $project->committee_approval_date ? date('d-m-Y', strtotime($project->committee_approval_date)) : '-';
                            $csSanctionedAmount = $project->cs_sanctioned_amount;
                            break;
                        case 2:
                            $csCommitteeApproval = 'Pending';
                            break;
                        case 3:
                            $csCommitteeApproval = 'Not Required';
                            break;
                    }
                }

                $sheet->setCellValue($col++ . $counter1, $csCommitteeApproval); // CS Committee Approval

                $sheet->setCellValue($col++ . $counter1, $csCommitteeApprovalDate); // CS Committee Approval

                $sheet->setCellValue($col++ . $counter1, (!empty($csSanctionedAmount) || $csSanctionedAmount === '0' || $csSanctionedAmount === 0) ? $csSanctionedAmount : '-');
                // CS Committee Sanctioned Amount (₹)
                $mantriCommitteeApproval = '-';
                $mantriCommitteeApprovalDate = '-';
                $mantriSanctionedAmount = '-';
                if (isset($project->mantri_approval)) {
                    switch ($project->mantri_approval) {
                        case 1:
                            $mantriCommitteeApproval = 'Completed';
                            $mantriCommitteeApprovalDate = $project->mantri_approval_date ? date('d-m-Y', strtotime($project->mantri_approval_date)) : '-';
                            $mantriSanctionedAmount = $project->mantri_sanctioned_amount;
                            break;
                        case 2:
                            $mantriCommitteeApproval = 'Pending';
                            break;
                        case 3:
                            $mantriCommitteeApproval = 'Not Required';
                            break;
                    }
                }

                $sheet->setCellValue($col++ . $counter1, $mantriCommitteeApproval); //Mantri Parishad Approval
                $sheet->setCellValue($col++ . $counter1, $mantriCommitteeApprovalDate); // Mantri Parishad Approval Date
                $sheet->setCellValue($col++ . $counter1, $mantriSanctionedAmount); // Mantri Parishad Sanctioned Amount (₹)


                //==============================
                $approvalMap = [1 => 'Completed', 2 => 'Pending', 3 => 'Not Required',];
                $SFCapprovalLabel = $approvalMap[$project->sfc_efc_psc_approvals] ?? '';

                $sheet->setCellValue($col++ . $counter1, $SFCapprovalLabel); // SFC/EFC/PSC Approval Required
                $sheet->setCellValue($col++ . $counter1,  $project->sfc_efc_psc_type); // SFC/EFC/PSC Approval Type

                $SFCEFCPendingDate = $project->efc_psc_pending_date ? date('d-m-Y', strtotime($project->efc_psc_pending_date)) : '-';
                $sheet->setCellValue($col++ . $counter1, $SFCEFCPendingDate); // SFC/EFC/PSC Application Date

                $SFCEFCapprovalDate = $project->efc_psc_approval_date ? date('d-m-Y', strtotime($project->efc_psc_approval_date)) : '-';
                $sheet->setCellValue($col++ . $counter1, $SFCEFCapprovalDate); // SFC/EFC/PSC Approval Date





                $dprStatus = '-';
                $dprStatusStartDate = '-';
                $dprStatusCompletionDate = '-';
                if (isset($project->dpr_status)) {
                    switch ($project->dpr_status) {
                        case 1:
                            $dprStatus = 'Under Preparation';
                            $dprStatusStartDate = $project->pro_start_date ? date('d-m-Y', strtotime($project->pro_start_date)) : '-';
                            break;
                        case 2:
                            $dprStatus = 'Prepared';
                            $dprStatusStartDate = $project->pro_start_date ? date('d-m-Y', strtotime($project->pro_start_date)) : '-';
                            $dprStatusCompletionDate = $project->pro_completion_date ? date('d-m-Y', strtotime($project->pro_completion_date)) : '-';
                            break;
                        case 3:
                            $dprStatus = 'Tender with DPR';
                            break;
                        case 4:
                            $dprStatus = 'DPR Not Required';
                            break;
                    }
                }
                $sheet->setCellValue($col++ . $counter1, $dprStatus);
                $sheet->setCellValue($col++ . $counter1, $dprStatusStartDate); // DPR Start Date
                $sheet->setCellValue($col++ . $counter1, $dprStatusCompletionDate); // DPR Complete Date

                $landAcquisitionReq = $project->land_acquisition_req;
                $landAcquisitionStatus = '-';
                if ($landAcquisitionReq === null || $landAcquisitionReq === '') {
                    $sheet->setCellValue($col++ . $counter1, '-');
                } elseif ($landAcquisitionReq == 1) {
                    $sheet->setCellValue($col++ . $counter1, 'Yes');
                    if ($project->land_acquisition_status == 1) {
                        $landAcquisitionStatus = 'Started';
                    } elseif ($project->land_acquisition_status === 2) {
                        $landAcquisitionStatus = 'To be Started';
                    } elseif ($project->land_acquisition_status === 3) {
                        $landAcquisitionStatus = 'Pending for Approval';
                    }
                } elseif ($landAcquisitionReq == 0) {
                    $sheet->setCellValue($col++ . $counter1, 'No');
                } else {
                    $sheet->setCellValue($col++ . $counter1, '-');
                } // Land Acquisition Required?

                $sheet->setCellValue($col++ . $counter1, $landAcquisitionStatus);
                // Land Acquisition Status
                $landDescription = '-';
                $landArea = '-';
                $landAcquisitionAmount = '-';
                $landCompensationAmount = '-';

                if ($project->land_acquisition_status == 1) {
                    if ($project->land_type == 1) {
                        $sheet->setCellValue($col++ . $counter1, "Public");
                    } elseif ($project->land_type == 2) {
                        $sheet->setCellValue($col++ . $counter1, "Private");
                    } elseif ($project->land_type == 3) {
                        $sheet->setCellValue($col++ . $counter1, "Both");
                    }
                    $landDescription = !empty($project->land_description) ? $project->land_description : '-';
                    $landArea = !empty($project->land_area) ? $project->land_area : '-';
                    $landAcquisitionAmount = $project->land_acquisition_amount;
                    $landCompensationAmount = $project->land_compensation_amount;
                } else {
                    $sheet->setCellValue($col++ . $counter1, "-");
                } // Land Type

                $sheet->setCellValue($col++ . $counter1, $landDescription);
                // Land Acquisition Description
                $sheet->setCellValue($col++ . $counter1, $landArea);
                // Land Acquisition Area (In acres)


                $sheet->setCellValue($col++ . $counter1, $landAcquisitionAmount); // Land Acquisition Amount (₹)
                $sheet->setCellValue($col++ . $counter1, $landCompensationAmount); // Compensation Amount (₹)

                $technicalSanction = '-';
                $technicalSanctionDate = '-';
                $technicalSanctionAmount = '-';

                if (isset($project->technical_sanction)) {
                    switch ($project->technical_sanction) {
                        case 1:
                            $technicalSanction = 'Completed';
                            $technicalSanctionDate = $project->technical_sanction_date ? date('d-m-Y', strtotime($project->technical_sanction_date)) : '-';
                            $technicalSanctionAmount = $project->technical_sanction_amount;
                            break;
                        case 2:
                            $technicalSanction = 'Pending';
                            break;
                        case 3:
                            $technicalSanction = 'Not Required';
                            break;
                    }
                }

                $sheet->setCellValue($col++ . $counter1, $technicalSanction); // Technical Sanction
                $sheet->setCellValue($col++ . $counter1, $technicalSanctionDate); // Technical Sanction Date
                $sheet->setCellValue($col++ . $counter1, $technicalSanctionAmount); // Technical Sanction Amount

                // Technical Sanction Amount (₹)
                $administrativeSanction = '-';
                $administrativeSanctionDate = '';
                $administrativeSanctionAmount = '-';

                if (isset($project->administrative_sanction)) {
                    switch ($project->administrative_sanction) {
                        case 1:
                            $administrativeSanction = 'Completed';
                            $administrativeSanctionDate = $project->administrative_sanction_date ? date('d-m-Y', strtotime($project->administrative_sanction_date)) : '-';
                            $administrativeSanctionAmount = $project->administrative_sanction_amount;
                            break;
                        case 2:
                            $administrativeSanction = 'Pending';
                            break;
                        case 3:
                            $administrativeSanction = 'Not Required';
                            break;
                    }
                }
                $sheet->setCellValue($col++ . $counter1, $administrativeSanction);
                // Administrative Sanction
                $sheet->setCellValue($col++ . $counter1, $administrativeSanctionDate); // Administrative Sanction Date


                $sheet->setCellValue($col++ . $counter1, $administrativeSanctionAmount); //'Administrative Sanction Amount (₹)',

                //============================14-07-2025 ===========================================

                $tenderLabel = $project->tender_published == 1  ? 'Yes' : ($project->tender_published == 0  ? 'No' : '-');
                $sheet->setCellValue($col++ . $counter1, $tenderLabel); //'Tender Published',
                $statustenderdata = '';
                if (isset($tenderCallArr[$project->project_id]) && $project->tender_published == 1) {
                    if ($tenderCallArr[$project->project_id]['cntcall'] == 1) {
                        // 1->yes, 0->no, 2->inprocess
                        //$statustenderdata = "(Successfull)";
                    } elseif ($tenderCallArr[$project->project_id]['cntcall'] == 0) {
                        //$statustenderdata =  "(Failed)";
                    } else {
                        //	$statustenderdata =  "(In-Progress)";
                    }
                    $sheet->setCellValue($col++ . $counter1, $tenderCallArr[$project->project_id]['cntcall'] . ' ' . $statustenderdata);
                } else {
                    $sheet->setCellValue($col++ . $counter1, '-');
                }

                $TenderPublishedDate = $project->tender_published_date ? date('d-m-Y', strtotime($project->tender_published_date)) : '-';
                $sheet->setCellValue($col++ . $counter1, $TenderPublishedDate); //tender_published_date

                $TenderClosingDate = $project->tender_closing_date ? date('d-m-Y', strtotime($project->tender_closing_date)) : '-';
                $sheet->setCellValue($col++ . $counter1, $TenderClosingDate); // tender_closing_date

                $TechnicalEvaluation = $project->technical_evaluation == 1  ? 'Yes' : ($project->technical_evaluation == 0  ? 'No' : '-');
                $sheet->setCellValue($col++ . $counter1, $TechnicalEvaluation); //'technical_evaluation',

                $TechnicalEvaluationDate = $project->technical_evaluation_date ? date('d-m-Y', strtotime($project->technical_evaluation_date)) : '-';
                $sheet->setCellValue($col++ . $counter1, $TechnicalEvaluationDate); // technical_evaluation_date

                $FinancialEvaluation = $project->financial_evaluation == 1  ? 'Yes' : ($project->financial_evaluation == 0  ? 'No' : '-');
                $sheet->setCellValue($col++ . $counter1, $FinancialEvaluation); //'financial_evaluation',

                $FinancialEvaluationDate = $project->financial_evaluation_date ? date('d-m-Y', strtotime($project->financial_evaluation_date)) : '-';
                $sheet->setCellValue($col++ . $counter1, $FinancialEvaluationDate); //'financial_evaluation_date',

                $FinancialSanction = $project->financial_sanction == 1  ? 'Yes' : ($project->financial_sanction == 0  ? 'No' : '-');
                $sheet->setCellValue($col++ . $counter1, $FinancialSanction); //'financial_sanction',

                $FinancialSanctionDate = $project->financial_sanction_date ? date('d-m-Y', strtotime($project->financial_sanction_date)) : '-';
                $sheet->setCellValue($col++ . $counter1, $FinancialSanctionDate);

                if ($project->tender_successful == 1) {
                    $LatestTenderCallStatus = 'Yes';
                } elseif ($project->tender_successful == 0) {
                    $LatestTenderCallStatus = 'No';
                } elseif ($project->tender_successful == 2) {
                    $LatestTenderCallStatus = 'In Progress';
                } else {
                    $LatestTenderCallStatus = '-';
                }
                $sheet->setCellValue($col++ . $counter1, $LatestTenderCallStatus); //'tender_successful',

                $sheet->setCellValue($col++ . $counter1, $project->tender_reason); //'tender_reason',





                //======================================================

                $venderOnboard = $project->vender_onboard;

                $vendorName = '-';
                $loiIssued = '-';
                $agreementSigned = '-';
                $workOrderIssued = '-';
                $implementationStarted = '-';

                if ($venderOnboard === null || $venderOnboard === '') {
                    $sheet->setCellValue($col++ . $counter1, '-');
                } elseif ($venderOnboard == 1) {
                    $sheet->setCellValue($col++ . $counter1, 'Yes');
                    $vendorName = $project->vendor_name;
                    $loiIssued = $project->loi_issued;
                    $agreementSigned = $project->agreement_signed;
                    $workOrderIssued = $project->work_order_issued;
                    $implementationStarted = $project->implementation_start;
                } elseif ($venderOnboard == 0) {
                    $sheet->setCellValue($col++ . $counter1, 'No');
                } else {
                    $sheet->setCellValue($col++ . $counter1, '-');
                }
                // Vendor (Contractor) Onboard?
                $sheet->setCellValue($col++ . $counter1, $vendorName); // Vendor Name

                $loiDate = '-';
                if ($loiIssued === null || $loiIssued === '') {
                    $sheet->setCellValue($col++ . $counter1, '-');
                } elseif ($loiIssued == 1) {
                    $sheet->setCellValue($col++ . $counter1, 'Yes');
                    $loiDate = $project->loi_date ? date('d-m-Y', strtotime($project->loi_date)) : '-';
                } elseif ($loiIssued == 0) {
                    $sheet->setCellValue($col++ . $counter1, 'No');
                } else {
                    $sheet->setCellValue($col++ . $counter1, '-');
                }
                // LOI Issued
                $sheet->setCellValue($col++ . $counter1, $loiDate); //'LOI Date'


                $agreementSignedDate = '-';
                $agreementAmount = '-';
                if ($agreementSigned === null || $agreementSigned === '') {
                    $sheet->setCellValue($col++ . $counter1, '-');
                } elseif ($agreementSigned == 1) {
                    $sheet->setCellValue($col++ . $counter1, 'Yes');
                    $agreementSignedDate = $project->agreement_date ? date('d-m-Y', strtotime($project->agreement_date)) : '-';
                    $agreementAmount = $project->agreement_amount;
                } elseif ($agreementSigned == 0) {
                    $sheet->setCellValue($col++ . $counter1, 'No');
                } else {
                    $sheet->setCellValue($col++ . $counter1, '-');
                }
                //'Agreement Signed?'
                $sheet->setCellValue($col++ . $counter1, $agreementSignedDate); // Agreement Date



                $sheet->setCellValue($col++ . $counter1, $agreementAmount);
                // Agreement Amount (₹)


                $workOrderIssuedDate = '-';
                if ($workOrderIssued === null || $workOrderIssued === '') {
                    $sheet->setCellValue($col++ . $counter1, '-');
                } elseif ($workOrderIssued == 1) {
                    $sheet->setCellValue($col++ . $counter1, 'Yes');
                    $workOrderIssuedDate = $project->work_order_issued_date ? date('d-m-Y', strtotime($project->work_order_issued_date)) : '-';
                } elseif ($workOrderIssued == 0) {
                    $sheet->setCellValue($col++ . $counter1, 'No');
                } else {
                    $sheet->setCellValue($col++ . $counter1, '-');
                }
                //Work Order Issued?

                $implementionStartDate = '-';
                $implementionCompletionDate = '-';

                if ($workOrderIssued === null || $workOrderIssued === '') {
                    $sheet->setCellValue($col++ . $counter1, '-');
                } elseif ($workOrderIssued == 1) {
                    // $sheet->setCellValue($col++ . $counter1, 'Yes');
                    $implementionStartDate = $project->project_start_date ? date('d-m-Y', strtotime($project->project_start_date)) : '-';
                    $implementionCompletionDate    = $project->project_completion_date ? date('d-m-Y', strtotime($project->project_completion_date)) : '-';
                }

                $sheet->setCellValue($col++ . $counter1, $workOrderIssuedDate); // Work Order Issue Date
                $sheet->setCellValue($col++ . $counter1, $implementionStartDate); // Project Start Date
                $sheet->setCellValue($col++ . $counter1, $implementionCompletionDate); // Project End Date



                $sheet->setCellValue($col++ . $counter1, $project->photoesCount); // Project photoes Count
                $sheet->setCellValue($col++ . $counter1, $project->kmlProjectCount); // Project kml Count



                $sheet->setCellValue($col++ . $counter1, isProjectPlanReady($project->project_id)); // Project PLAN

                $sheet->setCellValue($col++ . $counter1, $project->physical_progress ?? '0.00'); // Physical Progress%

                $sheet->setCellValue($col++ . $counter1, $project->financial_progress ?? '0.00'); // Financial Progress%

                $sheet->setCellValue($col++ . $counter1, $project->fund_disbursed ?? '0.00'); // Financial Progress Amount

                $sheet->setCellValue($col++ . $counter1, isProjectNoc($project->project_id, 'NOC_CREATED')); // NOC Created
                $sheet->setCellValue($col++ . $counter1, isProjectNoc($project->project_id, 'NOC_NUMBER')); // NOC  NOC_NUMBER
                $sheet->setCellValue($col++ . $counter1, isProjectNoc($project->project_id, 'NOC_PENDING')); // Pending NOC   NOC_PENDING

                $sheet->setCellValue($col++ . $counter1, getBudgetHeadsCommaSalarated($project->budget_type)); //Budget heads of the project
                $sheet->setCellValue($col++ . $counter1, date('d-m-Y', strtotime($project->created_on))); //Project added on date

                $projectRemark = remark_letest($project->project_id);
                $projectRemarkadded = '';

                if (!empty($projectRemark) && !empty($projectRemark->project_remark)) {
                    $projectRemarkadded = $projectRemark->project_remark;
                }

                $sheet->setCellValue($col++ . $counter1, $projectRemarkadded); //Project remark as on date

                $sfc_efc_psc_sanctioned_amount = $project->sfc_efc_psc_sanctioned_amount;
                $sheet->setCellValue($col++ . $counter1, $sfc_efc_psc_sanctioned_amount); //Project sfc_efc_psc_sanctioned_amount

                $dpr_amount = $project->dpr_amount;
                $sheet->setCellValue($col++ . $counter1, $dpr_amount); //Project dpr_amount

                $Photo_summary = get_project_photo_summary($project->project_id);
                $lastPhotoDateTime = (!empty($Photo_summary->last_uploaded) ? date('d-m-Y H:i:s', strtotime($Photo_summary->last_uploaded)) : '');
                $sheet->setCellValue($col++ . $counter1, $lastPhotoDateTime); //Project Last Photo Uploded

                $ManPowesummary = get_manpower_machinery_summary($project->project_id);
                $ManPowelastDate =  (!empty($ManPowesummary->last_created) ? date('d-m-Y H:i:s', strtotime($ManPowesummary->last_created)) : '');
                $sheet->setCellValue($col++ . $counter1, $ManPowelastDate); //Project Manpower Uploded

                $kpiData = get_kpi_summary($project->project_id);
                $sheet->setCellValue($col++ . $counter1, $kpiData->total_kpi); //Project KPI Uploded

                $featureData = get_project_feature_summary($project->project_id);
                $sheet->setCellValue($col++ . $counter1, $featureData->total_features); //Project Feature Uploded

                $designDrawingData = get_design_drawing_summary($project->project_id);

                $sheet->setCellValue($col++ . $counter1, (isset($designDrawingData->last_status) && $designDrawingData->last_status != '') ? $designDrawingData->last_status : ''); //Project Design & Drowing Uploded


                $projCostCheck = 0;
                if (isset($project->mantri_sanctioned_amount) && $project->mantri_sanctioned_amount != '' && $project->mantri_sanctioned_amount > 0) {
                    $projCostCheck = $project->mantri_sanctioned_amount;
                } else if (isset($project->cs_sanctioned_amount) && $project->cs_sanctioned_amount != '' && $project->cs_sanctioned_amount > 0) {
                    $projCostCheck = $project->cs_sanctioned_amount;
                } else if (isset($project->proposed_tentative_cost) && $project->proposed_tentative_cost != '' && $project->proposed_tentative_cost > 0) {
                    $projCostCheck = $project->proposed_tentative_cost;
                }

                // $calculated_cost = $project->mantri_sanctioned_amount ?? $project->cs_sanctioned_amount ?? $project->proposed_tentative_cost;


                $sheet->setCellValue($col++ . $counter1, $projCostCheck); //Over All Cost


                $sheet->setCellValue($col++ . $counter1, $progressArr[$project->project_id]['physical_progress'] ?? '0.00'); // Actual Physical Progress%
                $sheet->setCellValue($col++ . $counter1, $progressArr[$project->project_id]['expected_physical_progress'] ?? '0.00'); // Expected Physical Progress%





                //print_r($getPhotoesOfProject);die;

                $projectFundData = get_project_fund_sources($project->project_id);

                $fundTypes = [
                    'Department Fund',
                    'Simhastha Fund',
                    'Amrut',
                    'Public Private Partnership',
                    'Mandir Fund',
                    'CSR Fund',
                    'National Clean Air Program (NCAP)',
                ];

                $fundAmountMap = [];
                if (!empty($projectFundData)) {
                    foreach ($projectFundData as $row) {
                        $sourceName = trim($row->fund_source);
                        $fundAmountMap[$sourceName] = $row->fund_sanctioned_amount;
                    }
                }

                foreach ($fundTypes as $fundType) {
                    $value = isset($fundAmountMap[$fundType]) ? $fundAmountMap[$fundType] : '';
                    $sheet->setCellValue($col++ . $counter1, $value);
                }


                $getPhotoesOfProject = $this->CommonMdl->getResult('tbl_project_docs', '*', array('project_id' => $project->project_id, 'is_delete' => 0));


                $hasCSCommitteeDoc = $hasDivisionalCommitteeDoc = $hasMantriParishadDoc = $hasSfcEfcPscDoc = $hasdprUploded = $technical_doc_arr = $administrative_doc_arr = $tender_published_doc_arr = $vendor_doc_arr =  $agreement_doc_arr = $work_order_doc_arr = 'No';
                foreach ($getPhotoesOfProject as $doc) {

                    if ($doc->doc_field_name == 'divisonal_committee_doc_arr') {
                        $hasDivisionalCommitteeDoc = 'Yes';
                        //break; // No need to loop further if found
                    }

                    if ($doc->doc_field_name == 'cs_committee_doc_arr') {
                        $hasCSCommitteeDoc = 'Yes';
                        //break;
                    }

                    if ($doc->doc_field_name == 'mantri_parishad_doc_arr') {
                        $hasMantriParishadDoc =  'Yes';
                        //	break;
                    }

                    if ($doc->doc_field_name == 'sfc_efc_psc_doc_arr') {
                        $hasSfcEfcPscDoc = 'Yes';
                        //	break;
                    }

                    if ($doc->doc_field_name == 'pro_detail_doc_arr') {
                        $hasdprUploded = 'Yes';
                        //	break;
                    }
                    if ($doc->doc_field_name == 'technical_doc_arr') {
                        $technical_doc_arr = 'Yes';
                        //	break;
                    }
                    if ($doc->doc_field_name == 'administrative_doc_arr') {
                        $administrative_doc_arr = 'Yes';
                        //	break;
                    }
                    if ($doc->doc_field_name == 'tender_published_doc_arr') {
                        $tender_published_doc_arr = 'Yes';
                        //	break;
                    }
                    if ($doc->doc_field_name == 'vendor_doc_arr') {
                        $vendor_doc_arr = 'Yes';
                        //	break;
                    }
                    if ($doc->doc_field_name == 'agreement_doc_arr') {
                        $agreement_doc_arr = 'Yes';
                        //	break;
                    }
                    if ($doc->doc_field_name == 'work_order_doc_arr') {
                        $work_order_doc_arr = 'Yes';
                        //	break;
                    }
                }

                $sheet->setCellValue($col++ . $counter1, $hasDivisionalCommitteeDoc); // Divisional Committee Approved Doc
                $sheet->setCellValue($col++ . $counter1, $hasCSCommitteeDoc); // CS Committee Approved Doc
                $sheet->setCellValue($col++ . $counter1, $hasMantriParishadDoc); // Mantri Parishad  Approved Doc
                $sheet->setCellValue($col++ . $counter1, $hasSfcEfcPscDoc); // Sfc/Efc/Psc  Approved Doc
                $sheet->setCellValue($col++ . $counter1, $hasdprUploded); // Sfc/Efc/Psc  Approved Doc
                $sheet->setCellValue($col++ . $counter1, $technical_doc_arr); //Technical Sanction Document
                $sheet->setCellValue($col++ . $counter1, $administrative_doc_arr); //Administrative Sanction Document
                $sheet->setCellValue($col++ . $counter1, $tender_published_doc_arr);  //Tender Published (Latest Call) Document Uploaded
                $sheet->setCellValue($col++ . $counter1, $vendor_doc_arr);  //LOI Document Uploaded
                $sheet->setCellValue($col++ . $counter1, $agreement_doc_arr);  //Signed Agreement Uploaded
                $sheet->setCellValue($col++ . $counter1, $work_order_doc_arr);  // Work Order Uploaded

                $getPlanData = getProjectPlanDetails($project->project_id);

                $sheet->setCellValue($col++ . $counter1, (!empty($getPlanData) && $getPlanData['total_tasks'] > 0) ? $getPlanData['total_tasks'] : 0); // 	'Total Task',
                $sheet->setCellValue($col++ . $counter1, (!empty($getPlanData) && $getPlanData['total_activities'] > 0) ? $getPlanData['total_activities'] : 0); // 	'Total Activities',
                $sheet->setCellValue($col++ . $counter1, (!empty($getPlanData) && $getPlanData['is_valid'] > 0) ? $getPlanData['is_valid'] : ''); // 	'Is Project Plan Valid'


                $DivisionalCommitteeApproval = '-';
                $DivisionalCommitteeApprovalDate = '-';
                $DivisionalSanctionedAmount = '-';

                if (isset($project->division_committee_approval)) {
                    switch ($project->division_committee_approval) {
                        case 1:
                            $DivisionalCommitteeApproval = 'Completed';
                            $DivisionalCommitteeApprovalDate = $project->division_committee_approval_date ? date('d-m-Y', strtotime($project->division_committee_approval_date)) : '-';
                            $DivisionalSanctionedAmount = $project->division_committee_sanctioned_amount;
                            break;
                        case 2:
                            $DivisionalCommitteeApproval = 'Pending';
                            break;
                        case 3:
                            $DivisionalCommitteeApproval = 'Not Required';
                            break;
                    }
                }

                $sheet->setCellValue($col++ . $counter1, $DivisionalCommitteeApproval); // CS Committee Approval
                $sheet->setCellValue($col++ . $counter1, $DivisionalCommitteeApprovalDate); // CS Committee Approval
                $sheet->setCellValue($col++ . $counter1, (!empty($DivisionalSanctionedAmount) || $DivisionalSanctionedAmount === '0' || $DivisionalSanctionedAmount === 0) ? $DivisionalSanctionedAmount : '-');

                $plannedEnd = !empty($progressArr[$project->project_id]['Planned_end_date'])
                    ? date('d-m-Y', strtotime($progressArr[$project->project_id]['Planned_end_date']))
                    : '-';

                $actualEnd = !empty($progressArr[$project->project_id]['actual_end_date'])
                    ? date('d-m-Y', strtotime($progressArr[$project->project_id]['actual_end_date']))
                    : '-';

                $sheet->setCellValue($col++ . $counter1, $plannedEnd); // Planned_end_date
                $sheet->setCellValue($col++ . $counter1, $actualEnd);  // Actual_end_date

                $taskDelayedBy = $progressArr[$project->project_id]['taskDelayedBy'] ?? '';
                $progressArr[$project->project_id]['taskDelayedBy'] = str_replace(['<br>', '<br/>'], '', (string)$taskDelayedBy);

                $sheet->setCellValue($col++ . $counter1, $progressArr[$project->project_id]['taskDelayedBy'] ?? '-'); // taskDelayedBy

                $sheet->setCellValue($col++ . $counter1, $project->updated_on ? date('d-m-Y H:i', strtotime($project->updated_on)) : '-'); // Project Last Updated



                $counter1++;
                $cnt++;
            }
        } else {
            $headingElementArr1 = [
                'Sr No',
                'Project ID',
                'Project Name',
                'Project Details',
                'Lead Department',
                'Executing Department',
                'Project Category',
                'Critical Project',
                'Expected Completion Date',
                'Is Group Project?',
                'Group Name',
                'Physical Progress%',
                'Financial Progress%',
                'Status',
                'CS Committee Approval',
                'CS Committee Approval Date',
                'CS Committee Sanctioned Amount (₹)',
                'Mantri Parishad Approval',
                'Matri Parishad Approval Date',
                'Mantri Parishad Sanctioned Amount (₹)',
                'DPR Status',
                'DPR Start Date',
                'DPR Complete Date',
                'Land Acquisition Required?',
                'Land Acquisition Status',
                'Land Type',
                'Land Acquisition Description',
                'Land Acquisition Area (In acres)',
                'Land Acquisition Amount (₹)',
                'Compensation Amount (₹)',
                'Technical Sanction',
                'Technical Sanction Date',
                'Technical Sanction Amount (₹)',
                'Administrative Sanction',
                'Administrative Sanction Date',
                'Administrative Sanction Amount (₹)',
                'Vendor (Contractor) Onboard?',
                'Vendor Name',
                'LOI Issued?',
                'LOI Date',
                'Agreement Signed?',
                'Agreement Date',
                'Agreement Amount (₹)',
                'Work Order Issued?',
                'Work Order Issue Date',
                'Project Start Date',
                'Project End Date'
            ];
            $column1 = 'A';
            $sheet->mergeCells('A1:AP1');
            $sheet->mergeCells('A2:AP2');
            $sheet->setCellValue($column1 . '2', "Ujjain Simhasth 2028 Active Projects Data (Project Monitoring Module)");
            $sheet->mergeCells('A3:AP3');
            $sheet->mergeCells('A4:AP4');

            $sheet->setCellValue($column1 . '3', "Date & Time: " . date('d/m/Y H:i'));

            foreach ($headingElementArr1 as $headingEle1) {
                $sheet->setCellValue($column1 . '5', $headingEle1);
                $column1++;
            }
            $sheet->setCellValue('A6', "No record found");
        }
        // end 1st table

        // 2nd table start
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(1);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Project Agencies');
        $sheet->mergeCells('A1:AP1');
        $sheet->mergeCells('A2:AP2');
        $sheet->mergeCells('A3:AP3');
        $sheet->mergeCells('A4:AP4');
        $sheet->setCellValue('A2', "Ujjain Simhasth 2028 Active Projects Data (Project Monitoring Module) - Project Agencies");
        $sheet->setCellValue('A3', "Date & Time: " . date('d/m/Y H:i'));
        $headingElementArr2 = [
            'Sr No',
            'Project ID',
            'Project Name',
            'Agency Type',
            'Agency Name',
            'Is Funding Agency?',
            'Fund Sanctioned (₹)',
            'Fund Released (₹)',
            'Fund Utilized (₹)'
        ];

        $sqlAgency = "SELECT tbl_project_agency.project_id,tbl_agency.agency_id,tbl_agency.agency_name FROM `tbl_project_agency` LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_project_agency.agency_id";
        $agencyDataArr = $this->CommonMdl->rawQueryObj($sqlAgency);
        $agencyMappingArr = [];
        $agencyKeyValArr = [];
        $agencyMappingBasedOnAgencyIdArr = [];
        if (!empty($agencyDataArr)) {
            foreach ($agencyDataArr as $agencyData) {
                $agencyMappingArr[$agencyData->project_id][] = $agencyData->agency_name;
                $agencyMappingBasedOnAgencyIdArr[$agencyData->agency_id] = $agencyData->agency_name;
                $agencyKeyValArr[$agencyData->agency_id] = $agencyData->agency_name;
            }
        }

        $sqlDonor = "select * from tbl_project_donar_agency_mapping";
        $donorAgencyArr = $this->CommonMdl->rawQueryObj($sqlDonor);

        $agencyDonorMappingArr = [];
        if (!empty($donorAgencyArr)) {
            foreach ($donorAgencyArr as $agencyData) {
                $agencyDonorMappingArr[$agencyData->project_id][$agencyData->agency_id]['fund_sanctioned_amount'] = $agencyData->fund_sanctioned_amount;
                $agencyDonorMappingArr[$agencyData->project_id][$agencyData->agency_id]['donar_amount_donated'] = $agencyData->donar_amount_donated;
                $agencyDonorMappingArr[$agencyData->project_id][$agencyData->agency_id]['donar_amount_utilised'] = $agencyData->donar_amount_utilised;
            }
        }

        if (!empty($listData1)) {
            $counter2 = 6;
            $cnt2 = 1;
            foreach ($listData1 as $key => $project) {
                if ($key == 0) {
                    $column2 = 'A';
                    foreach ($headingElementArr2 as $headingEle2) {
                        $sheet->setCellValue($column2 . '5', $headingEle2);
                        $column2++;
                    }
                }

                //Lead Department

                if ($project->project_department_id > 0) {

                    $col = 'A';
                    $sheet->setCellValue($col++ . $counter2, $cnt2); // Sr No
                    $sheet->setCellValue($col++ . $counter2, $project->project_id); // Project ID
                    $sheet->setCellValue($col++ . $counter2, $project->project_title); // Project Name
                    $sheet->setCellValue($col++ . $counter2, "Lead Department"); //Agency Type
                    $sheet->setCellValue($col++ . $counter2, $agencyKeyValArr[$project->project_department_id] ?? '-'); // Agency Name
                    $sheet->setCellValue($col++ . $counter2, '-'); // Is Funding Agency?
                    $sheet->setCellValue($col++ . $counter2, '-'); // Fund Sanctioned (₹)
                    $sheet->setCellValue($col++ . $counter2, '-'); // Fund Released (₹)
                    $sheet->setCellValue($col++ . $counter2, '-'); // Fund Utilized (₹)
                    $counter2++;
                    $cnt2++;
                }
                //end Lead Department

                //Executing Agency
                if ($project->executing_agency_id > 0) {

                    $col = 'A';
                    $sheet->setCellValue($col++ . $counter2, $cnt2); // Sr No
                    $sheet->setCellValue($col++ . $counter2, $project->project_id); // Project ID
                    $sheet->setCellValue($col++ . $counter2, $project->project_title); // Project Name
                    $sheet->setCellValue($col++ . $counter2, "Executing Agency"); //Agency Type
                    $sheet->setCellValue($col++ . $counter2, $agencyKeyValArr[$project->executing_agency_id] ?? '-'); // Agency Name
                    $sheet->setCellValue($col++ . $counter2, '-'); // Is Funding Agency?
                    $sheet->setCellValue($col++ . $counter2, '-'); // Fund Sanctioned (₹)
                    $sheet->setCellValue($col++ . $counter2, '-'); // Fund Released (₹)
                    $sheet->setCellValue($col++ . $counter2, '-'); // Fund Utilized (₹)
                    $counter2++;
                    $cnt2++;
                }

                //end Executing Agency

                //Other Agency

                if (!empty($agencyMappingArr[$project->project_id])) {
                    foreach ($agencyMappingArr[$project->project_id] as $agencyName) {
                        $col = 'A';
                        $sheet->setCellValue($col++ . $counter2, $cnt2); // Sr No
                        $sheet->setCellValue($col++ . $counter2, $project->project_id); // Project ID
                        $sheet->setCellValue($col++ . $counter2, $project->project_title); // Project Name
                        $sheet->setCellValue($col++ . $counter2, "Other Agency"); //Agency Type
                        $sheet->setCellValue($col++ . $counter2, $agencyName); // Agency Name
                        $sheet->setCellValue($col++ . $counter2, '-'); // Is Funding Agency?
                        $sheet->setCellValue($col++ . $counter2, '-'); // Fund Sanctioned (₹)
                        $sheet->setCellValue($col++ . $counter2, '-'); // Fund Released (₹)
                        $sheet->setCellValue($col++ . $counter2, '-'); // Fund Utilized (₹)
                        $counter2++;
                        $cnt2++;
                    }
                }
                //end Other Agency

                //Budget start
                if ($project->budget_type != NUll) {
                    if (strpos($project->budget_type, ',') !== false) {
                        $budget_typeArr = explode(',', $project->budget_type);
                        if (!empty($budget_typeArr)) {
                            foreach ($budget_typeArr as $budgeAgencyId) {
                                $col = 'A';
                                $sheet->setCellValue($col++ . $counter2, $cnt2); // Sr No
                                $sheet->setCellValue($col++ . $counter2, $project->project_id); // Project ID
                                $sheet->setCellValue($col++ . $counter2, $project->project_title); // Project Name
                                $sheet->setCellValue($col++ . $counter2, "Budget"); //Agency Type
                                $sheet->setCellValue($col++ . $counter2, $agencyMappingBasedOnAgencyIdArr[$budgeAgencyId] ?? '-'); // Agency Name
                                $value = isset($agencyDonorMappingArr[$project->project_id][$budgeAgencyId]) ? 'Yes' : 'No';
                                $sheet->setCellValue($col++ . $counter2, $value);
                                // Is Funding Agency?
                                $sheet->setCellValue($col++ . $counter2, $agencyDonorMappingArr[$project->project_id][$budgeAgencyId]['fund_sanctioned_amount'] ?? '-'); // Fund Sanctioned (₹)
                                $sheet->setCellValue($col++ . $counter2, $agencyDonorMappingArr[$project->project_id][$budgeAgencyId]['donar_amount_donated'] ?? '-'); // Fund Released (₹)
                                $sheet->setCellValue($col++ . $counter2, $agencyDonorMappingArr[$project->project_id][$budgeAgencyId]['donar_amount_utilised'] ?? '-'); // Fund Utilized (₹)
                                $counter2++;
                                $cnt2++;
                            }
                        }
                    } else {
                        $col = 'A';
                        $sheet->setCellValue($col++ . $counter2, $cnt2); // Sr No
                        $sheet->setCellValue($col++ . $counter2, $project->project_id); // Project ID
                        $sheet->setCellValue($col++ . $counter2, $project->project_title); // Project Name
                        $sheet->setCellValue($col++ . $counter2, "Budget"); //Agency Type
                        $sheet->setCellValue($col++ . $counter2, $agencyMappingBasedOnAgencyIdArr[$project->budget_type] ?? '-'); // Agency Name
                        $sheet->setCellValue($col++ . $counter2, 'Yes'); // Is Funding Agency?
                        $sheet->setCellValue($col++ . $counter2, $agencyDonorMappingArr[$project->project_id][$project->budget_type]['fund_sanctioned_amount'] ?? '-'); // Fund Sanctioned (₹)
                        $sheet->setCellValue($col++ . $counter2, $agencyDonorMappingArr[$project->project_id][$project->budget_type]['donar_amount_donated'] ?? '-'); // Fund Released (₹)
                        $sheet->setCellValue($col++ . $counter2, $agencyDonorMappingArr[$project->project_id][$project->budget_type]['donar_amount_utilised'] ?? '-'); // Fund Utilized (₹)
                        $counter2++;
                        $cnt2++;
                    }
                }
                //end Budget
            }
        } else {
            $headingElementArr2 = [
                'Sr No',
                'Project ID',
                'Project Name',
                'Agency Type',
                'Agency Name',
                'Is Funding Agency?',
                'Fund Sanctioned (₹)',
                'Fund Released (₹)',
                'Fund Utilized (₹)'
            ];

            $column1 = 'A';

            foreach ($headingElementArr2 as $headingEle1) {
                $sheet->setCellValue($column1 . '5', $headingEle1);
                $column1++;
            }

            $sheet->setCellValue('A6', "No record found");
        }

        //end 2nd table

        //3rd table start
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(2);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Project Stages');
        $sheet->mergeCells('A1:AP1');

        $sheet->mergeCells('A2:AP2');

        $sheet->mergeCells('A3:AP3');
        $sheet->mergeCells('A4:AP4');
        $sheet->setCellValue('A2', "Ujjain Simhasth 2028 Active Projects Data (Project Monitoring Module) - Project Monitoring Module");
        $sheet->setCellValue('A3', "Date & Time: " . date('d/m/Y H:i'));
        $headingElementArr3 = [
            'Sr No',
            'Project ID',
            'Project Name',
            'Stage Name',
            'Weightage (%)',
        ];
        $sql3 = "SELECT tbl_project_stage_mapping.project_id,tbl_project_stage_mapping.project_stage_weighted,tbl_project.project_title,tbl_project_stage.stage_name
		FROM tbl_project  LEFT JOIN tbl_project_stage_mapping ON tbl_project.project_id = tbl_project_stage_mapping.project_id
		LEFT JOIN tbl_project_stage ON tbl_project_stage.project_stage_id = tbl_project_stage_mapping.project_stage_id
		WHERE 1 $whereCondi";

        $listDataArr3 = $this->CommonMdl->rawQueryObj($sql3);
        // print_data($listDataArr3);
        if (!empty($listDataArr3)) {
            $counter3 = 6;
            $cnt3 = 1;
            foreach ($listDataArr3 as $key => $project) {
                if ($key == 0) {
                    $column3 = 'A';
                    foreach ($headingElementArr3 as $headingEle3) {
                        $sheet->setCellValue($column3 . '5', $headingEle3);
                        $column3++;
                    }
                }
                // Now add project row data (you should create logic here based on $project)
                $col = 'A';
                $sheet->setCellValue($col++ . $counter3, $cnt3); // Sr No
                $sheet->setCellValue($col++ . $counter3, $project->project_id); // Project ID
                $sheet->setCellValue($col++ . $counter3, $project->project_title); // Project Name
                $sheet->setCellValue($col++ . $counter3, $project->stage_name); // Stage Name
                $sheet->setCellValue($col++ . $counter3, $project->project_stage_weighted); // Weightage (%)
                $counter3++;
                $cnt3++;
            }
        } else {
            $headingElementArr3 = [
                'Sr No',
                'Project ID',
                'Project Name',
                'Stage Name',
                'Weightage (%)',
            ];

            $column1 = 'A';

            foreach ($headingElementArr2 as $headingEle1) {
                $sheet->setCellValue($column1 . '5', $headingEle1);
                $column1++;
            }

            $sheet->setCellValue('A6', "No record found");
        }

        //end 3rd table

        //4th table start
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(3);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Tender Details');
        $sheet->mergeCells('A1:AP1');
        $sheet->mergeCells('A2:AP2');
        $sheet->mergeCells('A3:AP3');
        $sheet->mergeCells('A4:AP4');
        $sheet->setCellValue('A2', "Ujjain Simhasth 2028 Active Projects Data (Project Monitoring Module) - Project Monitoring Module");
        $sheet->setCellValue('A3', "Date & Time: " . date('d/m/Y H:i'));
        $headingElementArr4 = [
            'Sr No',
            'Project ID',
            'Project Name',
            'Tender Process Call',
            'Tender Published',
            'Tender Published Date',
            'Tender Closing Date',
            'Technical Evaluation?',
            'Technical Evaluation Date',
            'Financial Evaluation?',
            'Financial Evaluation Date',
            'Financial Sanction?',
            'Financial Sanction Date',
            'Tender Successful',
            'Reason'
        ];
        $ordinals = [
            1 => "First Call",
            2 => "Second Call",
            3 => "Third Call",
            4 => "Fourth Call",
            5 => "Fifth Call",
            6 => "Sixth Call",
            7 => "Seventh Call",
            8 => "Eighth Call",
            9 => "Ninth Call",
            10 => "Tenth Call",
            11 => "Eleventh Call",
            12 => "Twelfth Call",
            13 => "Thirteenth Call",
            14 => "Fourteenth Call",
            15 => "Fifteenth Call",
            16 => "Sixteenth Call",
            17 => "Seventeenth Call",
            18 => "Eighteenth Call",
            19 => "Nineteenth Call",
            20 => "Twentieth Call",
            21 => "Twenty-First Call",
            22 => "Twenty-Second Call",
            23 => "Twenty-Third Call",
            24 => "Twenty-Fourth Call",
            25 => "Twenty-Fifth Call",
            26 => "Twenty-Sixth Call",
            27 => "Twenty-Seventh Call",
            28 => "Twenty-Eighth Call",
            29 => "Twenty-Ninth Call",
            30 => "Thirtieth Call"
        ];

        // print_data($tenderPublishedArr);
        if (!empty($tenderPublishedArr)) {
            $counter4 = 6;
            $cnt4 = 1;
            $tenderCnt = 1;
            $tenderPublishedCntArr = [];

            foreach ($tenderPublishedArr as $key => $tenderData) {
                if ($key == 0) {
                    $column4 = 'A';
                    foreach ($headingElementArr4 as $headingEle4) {
                        $sheet->setCellValue($column4 . '5', $headingEle4);
                        $column4++;
                    }
                }
                // Now add project row data (you should create logic here based on $project)
                $col = 'A';
                $sheet->setCellValue($col++ . $counter4, $cnt4); // Sr No
                $sheet->setCellValue($col++ . $counter4, $tenderData->project_id); // Project ID
                $sheet->setCellValue($col++ . $counter4, $tenderData->project_title); // Project Name
                if (!in_array($tenderData->project_id, $tenderPublishedCntArr)) {
                    $tenderPublishedCntArr[] = $tenderData->project_id;
                    $tenderCnt = 1;
                }
                $sheet->setCellValue($col++ . $counter4, $ordinals[$tenderCnt]); // Tender Process Call
                $tenderPublished = $tenderData->tender_published;

                if ($tenderPublished === 1 || $tenderPublished === '1') {
                    $sheet->setCellValue($col++ . $counter4, 'Yes');
                } elseif ($tenderPublished === 0 || $tenderPublished === '0') {
                    $sheet->setCellValue($col++ . $counter4, 'No');
                } else {
                    $sheet->setCellValue($col++ . $counter4, '-');
                }
                // Tender Published
                $sheet->setCellValue($col++ . $counter4, $tenderData->tender_published_date ? date('d-m-Y', strtotime($tenderData->tender_published_date)) : '-'); // Tender Published Date
                $sheet->setCellValue($col++ . $counter4, $tenderData->tender_closing_date ? date('d-m-Y', strtotime($tenderData->tender_closing_date)) : '-'); // Tender Closing Date

                $technicalEvaluation = $tenderData->technical_evaluation;

                if ($technicalEvaluation === 1 || $technicalEvaluation === '1') {
                    $sheet->setCellValue($col++ . $counter4, 'Yes');
                } elseif ($technicalEvaluation === 0 || $technicalEvaluation === '0') {
                    $sheet->setCellValue($col++ . $counter4, 'No');
                } else {
                    $sheet->setCellValue($col++ . $counter4, '-');
                }

                // Technical Evaluation?
                $sheet->setCellValue($col++ . $counter4, $tenderData->technical_evaluation_date ? date('d-m-Y', strtotime($tenderData->technical_evaluation_date)) : '-'); // Technical Evaluation Date


                $financialEvaluation = $tenderData->financial_evaluation;

                if ($financialEvaluation === 1 || $financialEvaluation === '1') {
                    $sheet->setCellValue($col++ . $counter4, 'Yes');
                } elseif ($financialEvaluation === 0 || $financialEvaluation === '0') {
                    $sheet->setCellValue($col++ . $counter4, 'No');
                } else {
                    $sheet->setCellValue($col++ . $counter4, '-');
                }

                // Financial Evaluation?
                $sheet->setCellValue($col++ . $counter4, $tenderData->financial_evaluation_date ? date('d-m-Y', strtotime($tenderData->financial_evaluation_date)) :
                    '-'); // Financial Evaluation Date

                $financialSanction = $tenderData->financial_sanction;

                if ($financialSanction === 1 || $financialSanction === '1') {
                    $sheet->setCellValue($col++ . $counter4, 'Yes');
                } elseif ($financialSanction === 0 || $financialSanction === '0') {
                    $sheet->setCellValue($col++ . $counter4, 'No');
                } else {
                    $sheet->setCellValue($col++ . $counter4, '-');
                }
                //Financial Sanction?
                $sheet->setCellValue($col++ . $counter4, $tenderData->financial_sanction_date ? date('d-m-Y', strtotime($tenderData->financial_sanction_date)) : '-'); // Financial Sanction Date

                $tenderSuccessful = $tenderData->tender_successful;

                if ($tenderSuccessful === 1 || $tenderSuccessful === '1') {
                    $sheet->setCellValue($col++ . $counter4, 'Yes');
                } elseif ($tenderSuccessful === 0 || $tenderSuccessful === '0') {
                    $sheet->setCellValue($col++ . $counter4, 'No');
                } elseif ($tenderSuccessful === 2 || $tenderSuccessful === '2') {
                    $sheet->setCellValue($col++ . $counter4, 'InProcess');
                } else {
                    $sheet->setCellValue($col++ . $counter4, '-');
                }
                //Tender Successful
                $sheet->setCellValue($col++ . $counter4, $tenderData->tender_reason); // Reason
                $counter4++;
                $cnt4++;
                $tenderCnt++;
            }
        } else {
            $headingElementArr4 = [
                'Sr No',
                'Project ID',
                'Project Name',
                'Tender Process Call',
                'Tender Published',
                'Tender Published Date',
                'Tender Closing Date',
                'Technical Evaluation?',
                'Technical Evaluation Date',
                'Financial Evaluation?',
                'Financial Evaluation Date',
                'Financial Sanction?',
                'Financial Sanction Date',
                'Tender Successful',
                'Reason'
            ];
            $column1 = 'A';

            foreach ($headingElementArr4 as $headingEle1) {
                $sheet->setCellValue($column1 . '5', $headingEle1);
                $column1++;
            }

            $sheet->setCellValue('A6', "No record found");
        }
        //end 4th table

        //5th table start

        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(4);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Contact Details');
        $sheet->mergeCells('A1:AP1');


        $sheet->mergeCells('A2:AP2');
        $sheet->mergeCells('A3:AP3');

        $sheet->mergeCells('A4:AP4');

        $sheet->setCellValue('A2', "Ujjain Simhasth 2028 Active Projects Data (Project Monitoring Module) - Project Monitoring Module");

        $sheet->setCellValue('A3', "Date & Time: " . date('d/m/Y H:i'));
        $headingElementArr5 = [
            'Sr No',
            'Project ID',
            'Project Name',
            'Designation',
            'Name',
            'Agency',
            'Email ID',
            'Mobile Number'
        ];
        // print_data($listDataArr5);
        $getUserDetails = $this->getUserDetails();
        if (!empty($listData1)) {
            $counter5 = 6;
            $cnt5 = 1;
            foreach ($listData1 as $key => $project) {
                if ($key == 0) {
                    $column5 = 'A';
                    foreach ($headingElementArr5 as $headingEle5) {
                        $sheet->setCellValue($column5 . '5', $headingEle5);
                        $column5++;
                    }
                }
                // Now add project row data (you should create logic here based on $project)

                //Nodel Officer

                if ($project->contact_user_id > 0) {
                    $col = 'A';
                    $sheet->setCellValue($col++ . $counter5, $cnt5); // Sr No
                    $sheet->setCellValue($col++ . $counter5, $project->project_id); // Project ID
                    $sheet->setCellValue($col++ . $counter5, $project->project_title); // Project Name
                    $sheet->setCellValue($col++ . $counter5, "Nodal Officer"); // Designation
                    $sheet->setCellValue($col++ . $counter5, $getUserDetails[$project->contact_user_id]['user_name']); // Name
                    $sheet->setCellValue($col++ . $counter5, $getUserDetails[$project->contact_user_id]['agency'] ?? '-'); // Agency
                    $sheet->setCellValue($col++ . $counter5, $getUserDetails[$project->contact_user_id]['user_email']); // Email ID
                    $sheet->setCellValue($col++ . $counter5, $getUserDetails[$project->contact_user_id]['user_mobile']); // Mobile Number
                    $counter5++;
                    $cnt5++;
                }
                //end Nodel Officer

                //Finance Officer
                if ($project->finance_contact_user_id > 0) {
                    $col = 'A';
                    $sheet->setCellValue($col++ . $counter5, $cnt5); // Sr No
                    $sheet->setCellValue($col++ . $counter5, $project->project_id); // Project ID
                    $sheet->setCellValue($col++ . $counter5, $project->project_title); // Project Name
                    $sheet->setCellValue($col++ . $counter5, "Finance Officer"); // Designation
                    $sheet->setCellValue($col++ . $counter5, $getUserDetails[$project->finance_contact_user_id]['user_name']); // Name
                    $sheet->setCellValue($col++ . $counter5, $getUserDetails[$project->finance_contact_user_id]['agency'] ?? '-'); // Agency
                    $sheet->setCellValue($col++ . $counter5, $getUserDetails[$project->finance_contact_user_id]['user_email']); // Email ID
                    $sheet->setCellValue($col++ . $counter5, $getUserDetails[$project->finance_contact_user_id]['user_mobile']); // Mobile Number
                    $counter5++;
                    $cnt5++;
                }
                //end Finance Officer

                //Contractor Officer
                if ($project->contractor_contact_user_id > 0) {
                    $col = 'A';
                    $sheet->setCellValue($col++ . $counter5, $cnt5); // Sr No
                    $sheet->setCellValue($col++ . $counter5, $project->project_id); // Project ID
                    $sheet->setCellValue($col++ . $counter5, $project->project_title); // Project Name
                    $sheet->setCellValue($col++ . $counter5, "Contractor Officer"); // Designation
                    $sheet->setCellValue($col++ . $counter5, $getUserDetails[$project->contractor_contact_user_id]['user_name']); // Name
                    $sheet->setCellValue($col++ . $counter5, $getUserDetails[$project->contractor_contact_user_id]['agency'] ?? '-'); // Agency
                    $sheet->setCellValue($col++ . $counter5, $getUserDetails[$project->contractor_contact_user_id]['user_email']); // Email ID
                    $sheet->setCellValue($col++ . $counter5, $getUserDetails[$project->contractor_contact_user_id]['user_mobile']); // Mobile Number
                    $counter5++;
                    $cnt5++;
                }
                //end Contractor Officer
            }
        } else {
            $headingElementArr5 = [
                'Sr No',
                'Project ID',
                'Project Name',
                'Designation',
                'Name',
                'Agency',
                'Email ID',
                'Mobile Number'
            ];
            $column1 = 'A';

            foreach ($headingElementArr5 as $headingEle1) {
                $sheet->setCellValue($column1 . '5', $headingEle1);
                $column1++;
            }

            $sheet->setCellValue('A6', "No record found");
        }

        //end 5th table

        //6th Project Location start
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(5);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Project Location');
        $sheet->mergeCells('A1:AP1');
        $sheet->mergeCells('A2:AP2');
        $sheet->mergeCells('A3:AP3');
        $sheet->mergeCells('A4:AP4');
        $sheet->setCellValue('A2', "Ujjain Simhasth 2028 Active Projects Data (Project Monitoring Module) - Project Monitoring Module");
        $sheet->setCellValue('A3', "Date & Time: " . date('d/m/Y H:i'));
        $headingElementArr6 = [
            'Sr No',
            'Project ID',
            'Project Name',
            'Location',
            'Name',
            'Latitude',
            'Longitude'
        ];
        $sql = "SELECT tbl_project_location_mapping.*,tbl_project.project_title FROM tbl_project_location_mapping
		LEFT JOIN tbl_project ON tbl_project.project_id = tbl_project_location_mapping.project_id WHERE tbl_project_location_mapping.name != '' $whereCondi ORDER BY tbl_project_location_mapping.project_id";
        $getLatLngbasedOnPdIdArr = $this->CommonMdl->rawQueryObj($sql);

        // print_data($getLatLngbasedOnPdIdArr);
        if (!empty($getLatLngbasedOnPdIdArr)) {
            $counter6 = 6;
            $cnt6 = 1;
            foreach ($getLatLngbasedOnPdIdArr as $key => $project) {
                if ($key == 0) {
                    $column6 = 'A';
                    foreach ($headingElementArr6 as $headingEle6) {
                        $sheet->setCellValue($column6 . '5', $headingEle6);
                        $column6++;
                    }
                }
                // Now add project row data (you should create logic here based on $project)

                $col = 'A';
                $sheet->setCellValue($col++ . $counter6, $cnt6); // Sr No
                $sheet->setCellValue($col++ . $counter6, $project->project_id); // Project ID
                $sheet->setCellValue($col++ . $counter6, $project->project_title); // Project Name

                $location = 'location ' . $cnt;
                $name = isset($project->name) ? $project->name : "-";
                $latitude = isset($project->lat) ? $project->lat : "-";
                $longitude = isset($project->lng) ? $project->lng : "-";

                $sheet->setCellValue($col++ . $counter6, $location); // Location
                $sheet->setCellValue($col++ . $counter6, $name); // Name
                $sheet->setCellValue($col++ . $counter6, $latitude); // Latitude
                $sheet->setCellValue($col++ . $counter6, $longitude); // Longitude

                $counter6++;
                $cnt6++;
            }
        } else {
            $headingElementArr6 = [
                'Sr No',
                'Project ID',
                'Project Name',
                'Location',
                'Name',
                'Latitude',
                'Longitude'
            ];
            $column1 = 'A';

            foreach ($headingElementArr6 as $headingEle1) {
                $sheet->setCellValue($column1 . '5', $headingEle1);
                $column1++;
            }

            $sheet->setCellValue('A6', "No record found");
        }

        //end 6th Project Location

        //7th Other Project Dependencies start
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(6);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Other Project Dependencies');
        $sheet->mergeCells('A1:AP1');
        $sheet->mergeCells('A2:AP2');
        $sheet->mergeCells('A3:AP3');
        $sheet->mergeCells('A4:AP4');
        $sheet->setCellValue('A2', "Ujjain Simhasth 2028 Active Projects Data (Project Monitoring Module) - Project Monitoring Module");
        $sheet->setCellValue('A3', "Date & Time: " . date('d/m/Y H:i'));
        $headingElementArr7 = [
            'Sr No',
            'Project ID',
            'Project Name',
            'Dependent Project'
        ];
        $getProjectDependencies = $this->getProjectDependencies();
        // print_data($listData1);
        if (!empty($listData1)) {
            $counter7 = 6;
            $cnt7 = 1;
            foreach ($listData1 as $key => $project) {
                if ($key == 0) {
                    $column7 = 'A';
                    foreach ($headingElementArr7 as $headingEle7) {
                        $sheet->setCellValue($column7 . '5', $headingEle7);
                        $column7++;
                    }
                }
                // Now add project row data (you should create logic here based on $project)

                if (!empty($getProjectDependencies[$project->project_id])) {
                    foreach ($getProjectDependencies[$project->project_id] as $dependentProject) {
                        $col = 'A';
                        $sheet->setCellValue($col++ . $counter7, $cnt7); // Sr No
                        $sheet->setCellValue($col++ . $counter7, $project->project_id); // Project ID
                        $sheet->setCellValue($col++ . $counter7, $project->project_title); // Project Name
                        $sheet->setCellValue($col++ . $counter7, $dependentProject); // Dependent Project
                        $counter7++;
                        $cnt7++;
                    }
                }
            }
        } else {
            $headingElementArr7 = [
                'Sr No',
                'Project ID',
                'Project Name',
                'Location',
                'Name',
                'Latitude',
                'Longitude'
            ];
            $column1 = 'A';

            foreach ($headingElementArr7 as $headingEle1) {
                $sheet->setCellValue($column1 . '5', $headingEle1);
                $column1++;
            }

            $sheet->setCellValue('A6', "No record found");
        }
        //end 7th Other Project Dependencies

        // $fileName = "Monitoring.xlsx";
        $fileName = "Monitoring_" . date("Ymd_His") . ".xlsx";
        $link = base_url() . 'uploads/' . $fileName;
        $writer = new Xlsx($spreadsheet);
        ob_end_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
        $writer->save(FCPATH . 'uploads/' . $fileName);
        echo json_encode(['status' => 'success', 'link' => $link]);
        exit;
    }

    public function getProjectDependencies()
    {
        $projectsArr = $this->CommonMdl->getResult('tbl_project', 'project_id,project_title', array());
        $proTitleBasedOnIdArr = [];
        $depenProjectArr = [];

        if (!empty($projectsArr)) {
            foreach ($projectsArr as $key => $value) {
                $proTitleBasedOnIdArr[$value->project_id] = $value->project_title;
            }
        }

        $sql = "SELECT * FROM tbl_project_dependencies";
        $depenArr = $this->CommonMdl->rawQueryObj($sql);

        if (!empty($depenArr)) {
            foreach ($depenArr as $key => $value) {
                if (isset($proTitleBasedOnIdArr[$value->dependent_project_id])) {
                    $depenProjectArr[$value->project_id][] = $proTitleBasedOnIdArr[$value->dependent_project_id];
                }
            }
        }
        return $depenProjectArr;
    }

    public function getUserDetails()
    {
        $sql = "SELECT tbl_user.user_id,tbl_user.user_full_name,tbl_user.user_email,tbl_user.user_mobile,tbl_agency.agency_name,tbl_agency.agency_role_id FROM `tbl_user` LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_user.agency_id";
        $userDetailsArr = $this->CommonMdl->rawQueryObj($sql);

        $userDetailsBasedOnUserIdArr = [];

        if (!empty($userDetailsArr)) {
            foreach ($userDetailsArr as $key => $value) {
                $userDetailsBasedOnUserIdArr[$value->user_id]['user_name'] = $value->user_full_name;
                $userDetailsBasedOnUserIdArr[$value->user_id]['user_email'] = $value->user_email;
                $userDetailsBasedOnUserIdArr[$value->user_id]['user_mobile'] = $value->user_mobile;
                $userDetailsBasedOnUserIdArr[$value->user_id]['agency'] = $value->agency_name;
                $userDetailsBasedOnUserIdArr[$value->user_id]['agency_role_id'] = $value->agency_role_id;
            }
        }
        return $userDetailsBasedOnUserIdArr;
    }
    public function projectPhysicalProgress($pro_id = 0)
    {
        $whereCondi = '';

        $whereCondi .= " AND project_type ='cv' AND project_status=1";
        if ($pro_id != 0) {
            $whereCondi .= " AND project_id = " . $pro_id;
        }


        $projects = $this->CommonMdl->rawQueryObj("SELECT * FROM tbl_project WHERE 1 $whereCondi");
        if (empty($projects)) {
            $projects = array();
        }

        $data = [];
        foreach ($projects as $key => $project) {
            $sql = "SELECT MIN(task_start_date) as startPD, MAX(task_end_date) as endPD FROM tbl_project_task WHERE project_task_parent_id=0 AND task_delete_status='no' AND project_id=" . $project->project_id;
            $projectDats = $this->CustomMdl->rawQuery($sql);
            if ($projectDats[0]['startPD'] == "" || $projectDats[0]['endPD'] == "") {
                continue;
            }
            $project->project_start_date = $projectDats[0]['startPD'];
            $project->project_completion_date = $projectDats[0]['endPD'];
            $activityData['completed'] = [];
            $activityData['delayed'] = [];
            $activityData['notstart'] = [];
            $activityData['ontime'] = [];
            $childType = "Stage";
            $totalWeightageActivityProgress = 0;
            $totalWeightageActivityProgressRequired = 0;
            $total_activites_days = 0;
            $maxDelayedBy = 0;
            $maxUpdatedOn = 0;
            $isCriticalDelay = 0;
            $start = 0;
            $end = 0;
            $stages = $this->CommonMdl->getMappedStage($project->project_id);
            //print_data($stages);
            foreach ($stages as $key => $stage) {
                $tasks = $this->CommonMdl->getRow('tbl_project_task', '*', ['project_stage_id' => $stage->project_stage_id, 'task_delete_status' => 'no', 'project_task_parent_id' => '0']);
                if (empty($tasks)) {
                    continue;
                }
                $sql = "SELECT MIN(activity_start_date) as startD, MAX(activity_end_date) as endD FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_stage_id =" . $stage->project_stage_id;
                $records = $this->CustomMdl->rawQuery($sql);
                if (!empty($records)) {
                    $startD = $records[0]['startD'];
                    $endD = $records[0]['endD'];
                    $total_activites_days = $total_activites_days + getDaysBetween2Dates(date('Y-m-d', strtotime($startD)), date('Y-m-d', strtotime($endD)));
                } else {
                    $startD = 0;
                    $endD = 0;
                    $total_activites_days = 0;
                }
                $taskData = stageProgress($stage, $project);
                //print_data($taskData);
                $activityData['completed'] = array_merge($activityData['completed'], $taskData['child']['completed']);
                $activityData['delayed'] = array_merge($activityData['delayed'], $taskData['child']['delayed']);
                $activityData['notstart'] = array_merge($activityData['notstart'], $taskData['child']['notstart']);
                $activityData['ontime'] = array_merge($activityData['ontime'], $taskData['child']['ontime']);
                if ($taskData['maxUpdatedOn'] > $maxUpdatedOn) {
                    $maxUpdatedOn = $taskData['maxUpdatedOn'];
                }
                if ($taskData['isCriticalDelay']) {
                    $isCriticalDelay = $isCriticalDelay + $taskData['isCriticalDelay'];
                }
                //print_data($taskData);
                $stage->physicalProgress = $taskData;

                //print_data($taskData);
                $totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);
                $totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);
                $stage->totalWeightageProgress = $totalWeightageProgress;
                $daysToCompleteActivity = getDaysBetween2Dates($startD, $endD);
                $weightageActivity = ($stage->project_stage_weighted) ? $stage->project_stage_weighted / 100 : $stage->project_stage_weighted;
                $weightageActivityProgress = $totalWeightageProgress * $weightageActivity;
                $totalWeightageProgress = $totalWeightageProgress + $weightageActivityProgress;
                $totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;

                ## CALCULATION OF REQUIRED %
                $avgWeightageProgress = ($stage->totalWeightageProgress) ? $stage->totalWeightageProgress : 0;
                $avgWeightageProgress = ($avgWeightageProgress > 100) ? 100 : $avgWeightageProgress;
                ## CALCULATION OF REQUIRED %
                $daysDiffWithEndDate = getDaysBetween2Dates($startD, $endD);
                $daysDiffWithCurrentDate = getDaysBetween2Dates($startD, date('Y-m-d'));
                $percentageRequiredInOneDay = 0;
                if ($daysDiffWithEndDate) {
                    $percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
                }
                $requiredPercentage = $totalWeightageRequired;
                $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
                $diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
                $totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + $requiredPercentage * $weightageActivity;
                ## NEW
                $daysDelayedOrBefore = 0;
                if ($percentageRequiredInOneDay) {
                    $daysDelayedOrBefore = round($diffrenceInProgress / $percentageRequiredInOneDay);
                }
                $taskDelayedBy = 0;
                if ($daysDelayedOrBefore > 0) {
                    $delayedByLabel = "Approx. Delayed by :";
                    $taskDelayedBy = $daysDelayedOrBefore;
                    $unit = " days";
                    // if(strtotime($task->task_end_date)<strtotime(date('Y-m-d'))){
                    if ($maxDelayedBy < $taskData['maxDelayedBy']) {
                        $maxDelayedBy = $taskData['maxDelayedBy'];
                    }
                    // }
                } else {
                    $delayedByLabel = "Ahead by :";
                    $taskDelayedBy = $daysDelayedOrBefore * (-1);
                    $unit = " days";
                }
                if ($avgWeightageProgress == 100) {
                    $delayedByLabel = "";
                    $taskDelayedBy = "";
                    $unit = "";
                }
                $stage->avgWeightageProgress = $avgWeightageProgress;
                $stage->diffrenceInProgress = $diffrenceInProgress;
                $stage->taskDelayedBy = $taskDelayedBy;
                ## CALCULATION OF REQUIRED %
                ## STATUS OF TASK
                $current_date = date('Y-m-d');

                if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
                    $currentTaskStatus = "delayed";
                    $color = getStatusColor("delayed");
                    //array_push($activityData['delayed'], $stage);
                } else if ($avgWeightageProgress == 100) {
                    $currentTaskStatus = "completed";
                    $color = getStatusColor("completed");
                    //array_push($activityData['completed'], $stage);
                } else if ($avgWeightageProgress < 100 && (strtotime($endD) < strtotime($current_date))) {
                    $currentTaskStatus = "delayed";
                    $color = getStatusColor("delayed");
                    //array_push($activityData['delayed'], $stage);
                } else if ($avgWeightageProgress == 0 && (strtotime($startD) > strtotime($current_date))) {
                    $currentTaskStatus = "notstart";
                    $color = getStatusColor("notstart");
                    //array_push($activityData['notstart'], $stage);
                } else if ($avgWeightageProgress < 100 && (strtotime($endD) >= strtotime($current_date))) {
                    $currentTaskStatus = "ontime";
                    $color = getStatusColor("ontime");
                    //array_push($activityData['ontime'], $stage);
                }
            }
            $totalWeightageRequired = round(($totalWeightageActivityProgressRequired), 2);
            $totalWeightageProgress = round(($totalWeightageActivityProgress), 2);
            ## CALCULATION OF REQUIRED %
            $avgWeightageProgress = ($totalWeightageProgress) ? $totalWeightageProgress : 0;
            ## CALCULATION OF REQUIRED %
            $daysDiffWithEndDate = getDaysBetween2Dates($project->project_start_date, $project->project_completion_date);
            $daysDiffWithCurrentDate = getDaysBetween2Dates($project->project_start_date, date('Y-m-d'));
            $percentageRequiredInOneDay = 0;
            if ($daysDiffWithEndDate) {
                $percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
            }
            $requiredPercentage = $totalWeightageRequired;
            $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
            $diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
            ## NEW
            $daysDelayedOrBefore = 0;
            if ($percentageRequiredInOneDay) {
                $daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
            }
            $taskDelayedBy = 0;
            if ($daysDelayedOrBefore > 0) {
                $delayedByLabel = "Approx. Delayed by :";
                $taskDelayedBy = $daysDelayedOrBefore;
                $unit = " days<br/>";
                if ($maxDelayedBy == 0) {
                    $expectedEndDateLabel = "Expected End Date :";
                    $expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date . ' + ' . $taskDelayedBy . ' days'));
                } else {
                    // $expectedEndDateLabel = "Expected End Date :";
                    //$expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy'])."<br/>";
                    $expectedEndDateLabel = "Expected End Date :";
                    if (strtotime($project->project_completion_date) < $maxDelayedBy) {

                        $expectedEndDateValue = Date('M j, Y', $maxDelayedBy);
                    } else if (strtotime($project->project_completion_date) > $maxDelayedBy) {

                        $expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date . ' + ' . $taskDelayedBy . ' days'));
                    } else {
                        $expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date));
                    }
                }
            } else {
                $delayedByLabel = "Ahead by :";
                $taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
                $unit = " days<br/>";
                $expectedEndDateLabel = "Expected End Date :";
                $expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date . ' - ' . $taskDelayedBy . ' days'));
            }

            if ($avgWeightageProgress == 100) {
                // $delayedByLabel = "Completed On :";
                // $taskDelayedBy = date('Y-m-d', $task->completed_date);
                $delayedByLabel = "";
                $taskDelayedBy = "";
                $unit = "";
                $expectedEndDateLabel = "";
                $expectedEndDateValue = "";
            }
            ## CALCULATION OF REQUIRED %
            ## STATUS OF TASK
            $current_date = date('Y-m-d');

            if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
                $currentTaskStatus = "delayed";
                $color = getStatusColor("delayed");
            } else if ($avgWeightageProgress == 100) {
                $currentTaskStatus = "completed";
                $color = getStatusColor("completed");
            } else if ($avgWeightageProgress < 100 && (strtotime($project->project_completion_date) < strtotime($current_date))) {
                $currentTaskStatus = "delayed";
                $color = getStatusColor("delayed");
            } else if ($avgWeightageProgress == 0 && (strtotime($project->project_start_date) > strtotime($current_date))) {
                $currentTaskStatus = "notstart";
                $color = getStatusColor("notstart");
                // $expectedEndDateLabel = "Expected End Date : ";
                // $expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date));
                $expectedEndDateValue = "";
                $expectedEndDateLabel = "";
            } else if ($avgWeightageProgress < 100 && (strtotime($project->project_start_date) >= strtotime($current_date))) {
                $currentTaskStatus = "ontime";
                $color = getStatusColor("ontime");
            } else if ($avgWeightageProgress < 100 && $avgWeightageProgress > 0 && $avgWeightageProgress >= $requiredPercentage) {
                $currentTaskStatus = "ontime";
                $color = getStatusColor("ontime");
            }


            $taskData['isCriticalDelay'] = $isCriticalDelay;
            $activityLabel = "Activity";
            if ($taskData['isCriticalDelay'] > 1) {
                $activityLabel = "Activities";
            }
            if (@$currentTaskStatus == 'delayed' && $taskData['isCriticalDelay']) {
                $delayReason = "<br/><b>Reason For Delay : </b> Actual Progress and " . $taskData['isCriticalDelay'] . " Critical " . $activityLabel . " Delayed";
                $currentTaskStatus = "delayed";
                $color = getStatusColor("delayed");
            } else if ($taskData['isCriticalDelay']) {
                //print_data($taskData);
                $delayReason = "<br/><b>Reason For Delay : </b> " . $taskData['isCriticalDelay'] . " Critical " . $activityLabel . " Delayed";
                $currentTaskStatus = "delayed";
                $color = getStatusColor("delayed");
            } else if (@$currentTaskStatus == 'delayed') {
                //print_data($taskData);
                $delayReason = "<br/><b>Reason For Delay : </b> Actual Progress Delayed";
                $currentTaskStatus = "delayed";
                $color = getStatusColor("delayed");
            } else {
                $delayReason = "";
            }
            $finalUserProject = [];
            $usersProject = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
            foreach ($usersProject as $key => $p) {
                array_push($finalUserProject, $p->project_id);
            }
            //CHILD TASKS OR ACTIVITY
            $per = str_replace('.00', '', number_format($avgWeightageProgress, 2, '.', ''));
            $req_per = str_replace('.00', '', number_format($requiredPercentage, 2, '.', ''));
            $text = "Actual: " . $per . "%  , Required: " . $req_per . "% | Timeline: " . date('M j,Y', strtotime($project->project_start_date)) . " - " . date('M j,Y', strtotime($project->project_completion_date)) . '';
            $dataArray = array(
                "p_id" => $project->project_id,
                "hasAccess" => (in_array($project->project_id, $finalUserProject)) ? 1 : 0,
                "name" => $project->project_title,
                "start" => strtotime($project->project_start_date) * 1000,
                "end" => strtotime($project->project_completion_date) * 1000,
                "completed" => $avgWeightageProgress / 100,
                "text" => $text,
                "childType" => $childType,
                'lastModified' => ($maxUpdatedOn) ? date('M j,Y', $maxUpdatedOn) : 'NA',
                'weightageProgress' => round($avgWeightageProgress, 2),
                "actualProgress" => $avgWeightageProgress,
                "requiredPercentage" => $requiredPercentage,
                "diffrenceInProgress" => ($expectedEndDateLabel == "") ? number_format($diffrenceInProgress, 2) . "%" : number_format($diffrenceInProgress, 2) . "%<br/>",
                "delayedByLabel" => $delayedByLabel,
                "taskDelayedBy" => $taskDelayedBy . $unit,
                "expectedEndDateLabel" => $expectedEndDateLabel,
                "expectedEndDateValue" => $expectedEndDateValue,
                "status" => @$currentTaskStatus,
                //"color" => @$color,
                "color" => ($avgWeightageProgress > $requiredPercentage) ? getStatusColor("ontime") : @$color,
                "delayReason" => $delayReason,
                "delayedChild" => $activityData['delayed'],
                "completedChild" => $activityData['completed'],
                "ontimeChild" => $activityData['ontime'],
                "notstartedChild" => $activityData['notstart'],
                'child' => $activityData,
                "childStatusLabel" => "Task Status:",
                "childStatus" => "Not Started " . count($activityData['notstart']) . ", On Time " . count($activityData['ontime']) . ", Delayed " . count($activityData['delayed']) . ", Completed " . count($activityData['completed'])
            );
            array_push($data, $dataArray);
        }
        return $data;
    }
}
