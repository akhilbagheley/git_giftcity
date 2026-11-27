<?php
defined('BASEPATH') or exit('Not direct script access allowed');
class PhotoCount extends MY_Controller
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
        $data['title'] = "Photo Count Report";
        $data['departmentList'] = $this->PMISModel->getDepartment($user_id);
        $data['agencyList'] = $this->PMISModel->getAgency($user_id);
        $data['districtList'] = $this->PMISModel->getDistrict($user_id);
        $data['projectList'] = $this->PMISModel->getProjects($user_id);

        // print_data($querydata);

        $this->load->view('PMISReport/PhotoCount/index', $data);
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
    public function PhotoCountAjax()
    {
        $user_id = $this->session->userdata('cv_user_id');
        $condi = $this->_getFilters();
        $whereCondi = ' AND p.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $user_id . ' AND allowed_status = 1) ';
        $sql = "
        SELECT
            p.*,
            a.agency_name,

            IFNULL(pp.uploadedByPMIS, 0) AS uploadedByPMIS,
            IFNULL(pp.uploadedByMobile, 0) AS uploadedByMobile,
            IFNULL(pa.uploadedInActivityTotal, 0) AS uploadedInActivityTotal

        FROM tbl_project p
        JOIN tbl_agency a ON a.agency_id = p.executing_agency_id

        LEFT JOIN (
            SELECT
                project_id,
                SUM(CASE WHEN photo_name != '' AND (photo_latitude = '' OR photo_longitude = '') AND is_deleted = 0 THEN 1 ELSE 0 END) AS uploadedByPMIS,
                SUM(CASE WHEN photo_name != '' AND photo_latitude != '' AND photo_longitude != '' AND is_deleted = 0 THEN 1 ELSE 0 END) AS uploadedByMobile
            FROM tbl_project_photo
            GROUP BY project_id
        ) pp ON pp.project_id = p.project_id

        LEFT JOIN (
            SELECT
                project_id,
                SUM(
                    (CASE WHEN activity_image1 != '' AND activity_delete_status != 'no' THEN 1 ELSE 0 END) +
                    (CASE WHEN activity_image2 != '' AND activity_delete_status != 'no' THEN 1 ELSE 0 END) +
                    (CASE WHEN activity_image3 != '' AND activity_delete_status != 'no' THEN 1 ELSE 0 END) +
                    (CASE WHEN activity_image4 != '' AND activity_delete_status != 'no' THEN 1 ELSE 0 END) +
                    (CASE WHEN activity_image5 != '' AND activity_delete_status != 'no' THEN 1 ELSE 0 END)
                ) AS uploadedInActivityTotal
            FROM tbl_project_task_activity
            GROUP BY project_id
        ) pa ON pa.project_id = p.project_id

        WHERE p.project_status=1 AND p.is_deleted = 0 $whereCondi $condi
        ORDER BY a.agency_name, p.project_title
        ";
        $data['dataList'] = $this->CommonMdl->rawQueryObj($sql);
        $html = $this->load->view('PMISReport/PhotoCount/PhotoCountAjax', $data, true);
        echo $html;
    }


    public function exportPDFPhotoCount()
    {
        ini_set('memory_limit', '512M');
        ini_set('max_execution_time', '300');

        include_once(FCPATH . 'vendor/mpdfv2/lib/autoload.php');

        $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $user_id = $this->session->userdata('cv_user_id');

        $whereCondi = " AND p.project_id IN (
                        SELECT project_id
                        FROM tbl_user_project
                        WHERE user_id = $user_id
                        AND allowed_status = 1
                    )";

        // Uncomment if you want PDF with filters
        $condi = $this->_getFilters();
        //$condi = "";

        $sql = "
        SELECT
            p.*,
            a.agency_name,

            IFNULL(pp.uploadedByPMIS, 0) AS uploadedByPMIS,
            IFNULL(pp.uploadedByMobile, 0) AS uploadedByMobile,
            IFNULL(pa.uploadedInActivityTotal, 0) AS uploadedInActivityTotal

        FROM tbl_project p
        JOIN tbl_agency a ON a.agency_id = p.executing_agency_id

        LEFT JOIN (
            SELECT
                project_id,
                SUM(CASE WHEN photo_name != '' AND (photo_latitude = '' OR photo_longitude = '') AND is_deleted = 0 THEN 1 ELSE 0 END) AS uploadedByPMIS,
                SUM(CASE WHEN photo_name != '' AND photo_latitude != '' AND photo_longitude != '' AND is_deleted = 0 THEN 1 ELSE 0 END) AS uploadedByMobile
            FROM tbl_project_photo
            GROUP BY project_id
        ) pp ON pp.project_id = p.project_id

        LEFT JOIN (
            SELECT
                project_id,
                SUM(
                    (CASE WHEN activity_image1 != '' AND activity_delete_status != 'no' THEN 1 ELSE 0 END) +
                    (CASE WHEN activity_image2 != '' AND activity_delete_status != 'no' THEN 1 ELSE 0 END) +
                    (CASE WHEN activity_image3 != '' AND activity_delete_status != 'no' THEN 1 ELSE 0 END) +
                    (CASE WHEN activity_image4 != '' AND activity_delete_status != 'no' THEN 1 ELSE 0 END) +
                    (CASE WHEN activity_image5 != '' AND activity_delete_status != 'no' THEN 1 ELSE 0 END)
                ) AS uploadedInActivityTotal
            FROM tbl_project_task_activity
            GROUP BY project_id
        ) pa ON pa.project_id = p.project_id

        WHERE p.project_status=1 AND p.is_deleted = 0 $whereCondi $condi
        ORDER BY a.agency_name, p.project_title
        ";

        $data['dataList'] = $this->CommonMdl->rawQueryObj($sql);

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

        $dateOfReport = date('j_F_Y');

        $html = $this->load->view(
            'PMISReport/PhotoCount/photo_count_pdf',
            $data,
            true
        );

        $mpdf->WriteHTML($html);

        if (ob_get_length()) {
            ob_end_clean();
        }

        $mpdf->Output(
            'Photo_Count_Report_' . $dateOfReport . '.pdf',
            'D'
        );
    }
}
