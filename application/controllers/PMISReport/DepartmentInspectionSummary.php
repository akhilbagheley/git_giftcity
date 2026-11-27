<?php
defined('BASEPATH') or exit('Not direct script access allowed');
class DepartmentInspectionSummary extends MY_Controller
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

    public function getDate($user_id, $date = '')
    {
        $this->db->distinct();
        $this->db->select('ins.start_date, DAY(ins.start_date) AS day, MONTHNAME(ins.start_date) as month, YEAR(ins.start_date) as year');
        $this->db->from('tbl_inspection_summary ins');
        $this->db->join('tbl_project p', 'p.project_id=ins.project_id');
        $this->db->join('tbl_user_project up', 'up.project_id=ins.project_id');
        $this->db->where('up.user_id=', $user_id);
        $this->db->where('up.allowed_status=', '1');
        $this->db->where('ins.start_date!=', '0000-00-00');
        $this->db->where('ins.start_date <', date('Y-m-d'));

        if (!empty($date)) {
            $date_list = (array)$date;

            if (count($date_list) > 1) {
                $this->db->where_in('ins.start_date', $date_list);
            } else {
                $this->db->where('ins.start_date', reset($date_list));
            }
        }
        $this->db->order_by('ins.start_date', 'DESC');
        $month = $this->db->get();
        return $month->result();
    }
    public function ajaxDistrictDepartment()
    {
        $user_id = $this->session->userdata('cv_user_id');
        $distric_id = $this->input->post('district_id');
        $department_id = $this->input->post('department_id');
        $type = $this->input->post('type');

        if ($type == 'department') {

            $departmentList = $this->PMISModel->getDepartment($user_id, $distric_id);
            $html = '';
            if (!empty($departmentList)) {
                $html = '<option value="">Select Department</option>';
                foreach ($departmentList as $dataVal) {
                    $html .= '<option value="' . $dataVal->department_id . '">' . $dataVal->department . '</option>';
                }
            } else {
                $html = '<option value="">Department not found </option>';
            }
            $html .= '';
            echo $html;
        } elseif ($type == 'agency') {
            $html = '<option value="">Select Agency</option>';
            if (!empty($department_id)) {
                $agencyList = $this->PMISModel->getAgency($user_id, $distric_id, $department_id);
                if (!empty($agencyList)) {
                    foreach ($agencyList as $dataVal) {
                        $html .= '<option value="' . $dataVal->agency_id . '">' . $dataVal->agency . '</option>';
                    }
                } else {
                    $html = '<option value="">Agency not found for selected criteria</option>';
                }
            }
            echo $html;
        }
    }


    public function index()
    {
        $user_id = $this->session->userdata('cv_user_id');

        $data['departmentList'] = $this->PMISModel->getDepartment($user_id);
        $data['agencyList'] = $this->PMISModel->getAgency($user_id);
        $data['districtList'] = $this->PMISModel->getDistrict($user_id);
        $data['dateList'] = $this->getDate($user_id);
        // $data['inpectionList'] = $this->projectInspectionList($user_id);
        // print_data($data['dateList']);

        $this->load->view('PMISReport/DepartmentWiseInspectionReport/index', $data);
    }



    public function inspectionListAjax()
    {
        $user_id = $this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id');
        $department_id = $this->input->post('department_id');
        $agency_id = $this->input->post('agency_id');
        $start_date = $this->input->post('date');

        $data['inspectionList'] = $this->projectInspectionList($user_id, $district_id, $department_id, $agency_id, $start_date);
        $data['dateList'] = $this->getDate($user_id, $start_date);

        $html['_html'] = $this->load->view('PMISReport/DepartmentWiseInspectionReport/DepartmentInspectionSummaryAjax', $data, true);
        return $this->output->set_content_type('application/json')->set_output(json_encode($html));
    }
    public function projectInspectionList($user_id, $district_id = '', $department_id = '', $agency_id = '', $date = '')
    {
        // Base WHERE clause safely casting the integer
        $wherexyz = "WHERE up.user_id = " . (int)$user_id . " AND up.allowed_status = 1 and p.is_deleted = 0";

        // District Filter
        if (!empty($district_id)) {
            $d_ids = is_array($district_id) ? $district_id : [$district_id];
            $ids = implode(',', array_map('intval', $d_ids));
            $wherexyz .= " AND d.id IN ($ids)";
        }

        // Department Filter
        if (!empty($department_id)) {
            $dept_ids = is_array($department_id) ? $department_id : [$department_id];
            $ids = implode(',', array_map('intval', $dept_ids));
            $wherexyz .= " AND p.project_department_id IN ($ids)";
        }

        // Agency Filter
        if (!empty($agency_id)) {
            $ag_ids = is_array($agency_id) ? $agency_id : [$agency_id];
            $ids = implode(',', array_map('intval', $ag_ids));
            $wherexyz .= " AND p.executing_agency_id IN ($ids)";
        }

        // Date Filter
        if (!empty($date)) {
            $dates = is_array($date) ? $date : [$date];
            $formatted = array_map(function ($d) {
                return "'" . $this->db->escape_str($d) . "'";
            }, $dates);

            $wherexyz .= " AND ins.start_date IN (" . implode(',', $formatted) . ")";
        }

        // Additional static constraints
        $wherexyz .= " AND ins.start_date < CURDATE()";
        $wherexyz .= " AND ins.is_deleted = 0";

        // SQL Query construction
        $sql = "
                    SELECT
            a.agency_name,

            (
                SELECT COUNT(DISTINCT p2.project_id)
                FROM tbl_project p2
                WHERE p2.executing_agency_id = p.executing_agency_id
            ) AS projectCount,

            (
                SELECT COUNT(DISTINCT p2.project_id)
                FROM tbl_project p2
                WHERE p2.executing_agency_id = p.executing_agency_id
                AND p2.work_order_issued = 1
            ) AS workOrderIssuedCount,

            (
                SELECT COUNT(DISTINCT p2.project_id)
                FROM tbl_project p2
                WHERE p2.executing_agency_id = p.executing_agency_id
                AND p2.physical_progress > 0
            ) AS projectsWithProgressCount,

            COUNT(DISTINCT ins.project_id) AS projectsCoveredInInspectionCount,
            COUNT(ins.project_id) AS inspectionCount,

            IFNULL(
                GROUP_CONCAT(
                    DISTINCT CONCAT(ins.start_date, ':',
                        (
                            SELECT COUNT( p3.project_id)
                            FROM tbl_inspection_summary ins2
                            JOIN tbl_project p3 ON p3.project_id = ins2.project_id
                            WHERE ins2.start_date = ins.start_date
                            AND p3.executing_agency_id = p.executing_agency_id
                        )
                    )
                    ORDER BY ins.start_date DESC
                    SEPARATOR '|'
                ),
                ''
            ) AS dayslist

        FROM tbl_project p
        JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
        JOIN tbl_user_project up ON up.project_id = p.project_id
        JOIN tbl_districts d ON d.id = p.project_districts_id
        LEFT JOIN tbl_inspection_summary ins ON p.project_id = ins.project_id
        $wherexyz
        GROUP BY a.agency_id, a.agency_name, p.executing_agency_id
        ORDER BY a.agency_name desc
    ";
    // echo $sql;


        $result = $this->CustomMdl->rawQueryObject($sql);
        // echo '<pre>';
        // print_r($result);
        return $result;
    }
}
