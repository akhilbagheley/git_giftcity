<?php
defined('BASEPATH') or exit('Not direct script access allowed');
class ProjectPlanStatus extends MY_Controller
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






    public function index()
    {
        $user_id = $this->session->userdata('cv_user_id');
        $data['title'] = "Project Plan Status Report";
        $data['departmentList'] = $this->PMISModel->getDepartment($user_id);
        $data['agencyList'] = $this->PMISModel->getAgency($user_id);
        $data['districtList'] = $this->PMISModel->getDistrict($user_id);
        $data['projectList'] = $this->PMISModel->getProjects($user_id);

        // print_data($querydata);

        $this->load->view('PMISReport/ProjectPlanStatus/index', $data);
    }

    private function _getFilters()
    {

        $district_id             = $this->input->post('filter_district_id');
        $department_id           = $this->input->post('filter_department_id');
        $agency_id               = $this->input->post('filter_agency_id');
        $project_id              = $this->input->post('filter_project_id');
        $fund_type               = $this->input->post('filter_fund_type');
        $mantri_approval_status   = $this->input->post('filter_mantri_parishad');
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
        if (!empty($fund_type)) {
            $fund_types = (array)$fund_type;
            $fund_conditions = [];

            foreach ($fund_types as $type) {
                if ($type === 'dept') {
                    // If user selects "Department", look for agency_role_id 4
                    $fund_conditions[] = "c.agency_role_id = 4";
                } elseif (is_numeric($type)) {
                    // If user selects a specific Agency (Simhastha, PPP, etc.)
                    $val = (int)$type;
                    $fund_conditions[] = "c.agency_id = $val";
                }
            }

            if (!empty($fund_conditions)) {
                $condi .= " AND (" . implode(" OR ", $fund_conditions) . ")";
            }
        }
        if (!empty($mantri_approval_status)) {
            $mantri_approval = implode(",", array_map('intval', (array)$mantri_approval_status));
            if (!empty($mantri_approval)) {
                $condi .= " AND p.mantri_approval IN ($mantri_approval)";
            }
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
    public function ProjectPlanStatusAjax()
    {

        $FilterCondition = $this->_getFilters();
        $user_id = $this->session->userdata('cv_user_id');

        $whereCondi = ' AND p.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $user_id . ' AND allowed_status = 1) ';


        $sql = "
        SELECT
            p.*,COUNT(ta.project_task_activity_id) AS total_activity,
            SUM(CASE WHEN ta.activity_progress = 0 THEN 1 ELSE 0 END) AS notstarted,
            SUM(CASE WHEN ta.activity_progress > 0 AND ta.activity_progress < 100 THEN 1 ELSE 0 END) AS inprogress,
            SUM(CASE WHEN ta.activity_progress >= 100 THEN 1 ELSE 0 END) AS completed,
            a.agency_name
        FROM tbl_project p
        JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
        LEFT JOIN tbl_project_task_activity ta ON ta.project_id = p.project_id  AND ta.activity_delete_status = 'no'
        WHERE p.project_status=1 AND p.is_deleted = 0 $whereCondi $FilterCondition
        GROUP BY p.project_id
        ORDER BY a.agency_name, p.project_title
        ";
        $dataList = $this->CommonMdl->rawQueryObj($sql);
        if (!empty($dataList)) {
            foreach ($dataList as $key => $porject) {
                $dataList[$key]->is_plan_ready = isProjectPlanReady($porject->project_id);

                $progressDetails = getProjectProgressDetails($porject->project_id);
                if (!empty($progressDetails)) {
                    $dataList[$key]->lastProgressUpdated = $progressDetails->updated_on;
                } else {
                    $dataList[$key]->lastProgressUpdated = '';
                }
                $planVerificationStatus = getProjectPlanApprovalDetails($porject->project_id);
                if (!empty($planVerificationStatus)) {
                    $dataList[$key]->is_plan_verified = $planVerificationStatus->project_plan_status;
                    $dataList[$key]->plan_verified_date = $planVerificationStatus->verified_on;
                } else {
                    $dataList[$key]->is_plan_verified = '';
                    $dataList[$key]->plan_verified_date = '';
                }

                $taskAndActivityCount = getProjectTaskAndActivityCount($porject->project_id);

                $dataList[$key]->totalTask = $taskAndActivityCount['totalTask'];
                $dataList[$key]->totalActivity = $taskAndActivityCount['totalActivity'];
            }
        }
        $data['dataList'] = $dataList;
        // $data['dataList'] = $this->CommonMdl->rawQueryObj($sql);
        $html = $this->load->view('PMISReport/ProjectPlanStatus/ProjectPlanStatusAjax', $data, true);
        echo $html;
    }





    public function exportPDFprojectPlanStatus()
    {
        ini_set('memory_limit', '512M');
        ini_set('max_execution_time', '300');

        include_once(FCPATH . 'vendor/mpdfv2/lib/autoload.php');

        $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $FilterCondition = $this->_getFilters();
        $user_id = $this->session->userdata('cv_user_id');

        $whereCondi = ' AND p.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $user_id . ' AND allowed_status = 1) ';


        $sql = "
        SELECT
            p.*,COUNT(ta.project_task_activity_id) AS total_activity,
            SUM(CASE WHEN ta.activity_progress = 0 THEN 1 ELSE 0 END) AS notstarted,
            SUM(CASE WHEN ta.activity_progress > 0 AND ta.activity_progress < 100 THEN 1 ELSE 0 END) AS inprogress,
            SUM(CASE WHEN ta.activity_progress >= 100 THEN 1 ELSE 0 END) AS completed,
            a.agency_name
        FROM tbl_project p
        JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
        LEFT JOIN tbl_project_task_activity ta ON ta.project_id = p.project_id  AND ta.activity_delete_status = 'no'
        WHERE p.project_status=1 AND p.is_deleted = 0 $whereCondi $FilterCondition
        GROUP BY p.project_id
        ORDER BY a.agency_name, p.project_title
        ";
        $dataList = $this->CommonMdl->rawQueryObj($sql);
        if (!empty($dataList)) {
            foreach ($dataList as $key => $porject) {
                $dataList[$key]->is_plan_ready = isProjectPlanReady($porject->project_id);

                $progressDetails = getProjectProgressDetails($porject->project_id);
                if (!empty($progressDetails)) {
                    $dataList[$key]->lastProgressUpdated = $progressDetails->updated_on;
                } else {
                    $dataList[$key]->lastProgressUpdated = '';
                }
                $planVerificationStatus = getProjectPlanApprovalDetails($porject->project_id);
                if (!empty($planVerificationStatus)) {
                    $dataList[$key]->is_plan_verified = $planVerificationStatus->project_plan_status;
                    $dataList[$key]->plan_verified_date = $planVerificationStatus->verified_on;
                } else {
                    $dataList[$key]->is_plan_verified = '';
                    $dataList[$key]->plan_verified_date = '';
                }

                $taskAndActivityCount = getProjectTaskAndActivityCount($porject->project_id);

                $dataList[$key]->totalTask = $taskAndActivityCount['totalTask'];
                $dataList[$key]->totalActivity = $taskAndActivityCount['totalActivity'];
            }
        }

        $data['dataList'] = $dataList;

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A3',
            'orientation' => 'L',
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
            'default_font' => 'noto',
            'autoScriptToLang' => true,
            'autoLangToFont' => true
        ]);

        $dateOfreport = date('j_F_Y');

        $html = $this->load->view(
            'PMISReport/ProjectPlanStatus/project_plan_status_pdf',
            $data,
            true
        );

        $mpdf->WriteHTML($html);

        ob_end_clean();

        $mpdf->Output(
            'Project_Plan_Status_Report_' . $dateOfreport . '.pdf',
            'D'
        );
    }
}
