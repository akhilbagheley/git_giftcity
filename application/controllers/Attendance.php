<?php
defined('BASEPATH') or exit('Not direct script access allowed');

class Attendance extends MY_Controller
{
    public function __construct()
    {
        parent::__Construct();
        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }
        $this->load->model('CustomMdl');
        $this->load->model('CommonMdl');
        $this->load->model('PMISModel');
        isUserLoggedIn();
    }

    public function index()
    {
        $user_id = $this->session->userdata('cv_user_id');
        $filters = [
            'districts' => [],
            'agency' => [],
            'project_id' => [],
            'months' => [],
            'user_id' => [],
            'user_designation' => []
        ];

        $m = date('m');
        $y = date('Y');
        $data['days_in_month'] = cal_days_in_month(CAL_GREGORIAN, $m, $y);
        $data['current_month_name'] = date('M');

        // Initial Data Load (Base Lists)
        $data['List'] = $this->List($user_id);

        // Pass user_id to restrict initial load
        $data['fetch_filtered_data'] = $this->filter_data_model($filters, $user_id);
        $this->load->view('attendance/Attendance', $data);
    }
    public function Prabhat()
    {
        $user_id = $this->session->userdata('cv_user_id');
        $filters = [
            'districts' => [],
            'agency' => [],
            'project_id' => [],
            'months' => [],
            'user_id' => [],
            'user_designation' => []
        ];

        $m = date('m');
        $y = date('Y');
        $data['days_in_month'] = cal_days_in_month(CAL_GREGORIAN, $m, $y);
        $data['current_month_name'] = date('M');

        // Initial Data Load (Base Lists)
        $data['List'] = $this->List($user_id);

        // Pass user_id to restrict initial load
        $data['fetch_filtered_data'] = $this->filter_data_model($filters, $user_id);
        $this->load->view('attendance/Attendance1', $data);
    }


    public function List($user_id)
    {
        // Base Query constraint
        $where = " JOIN tbl_user_project up ON up.project_id=p.project_id WHERE up.user_id = {$user_id} AND up.allowed_status = 1";

        // 1. Districts
        $districtsql = "select distinct d.id, d.district_name FROM tbl_districts d JOIN tbl_project p ON p.project_districts_id= d.id " . $where . " order by d.district_name ";
        $data['district'] = $this->CustomMdl->rawQueryObject($districtsql);

        // 2. Agencies
        $agency = "SELECT distinct a.agency_id, a.agency_name FROM tbl_agency a JOIN tbl_project p ON p.executing_agency_id= a.agency_id " . $where . " order by a.agency_name";
        $data['agency'] = $this->CustomMdl->rawQueryObject($agency);

        // 3. Projects
        $project = "SELECT p.project_id, p.project_title FROM tbl_project p " . $where . " order by p.project_title";
        $data['projects'] = $this->CustomMdl->rawQueryObject($project);

        // 4. Months
        $month = "SELECT distinct MONTHNAME(pp.updated_on) as month_name, MONTH(pp.updated_on) as month_num, YEAR(pp.updated_on) as year_num FROM tbl_project_photo pp JOIN tbl_project p ON p.project_id= pp.project_id " . $where . " group by month_num, year_num ORDER BY year_num DESC, month_num DESC";
        $data['month'] = $this->CustomMdl->rawQueryObject($month);

        // 5. Users
        $user = "SELECT DISTINCT u.user_id, u.user_full_name, u.user_designation 
        FROM tbl_user u 
        JOIN tbl_user_project up_others ON up_others.user_id = u.user_id 
        JOIN tbl_user_privilege upriv ON upriv.user_id = u.user_id 
        WHERE up_others.allowed_status = 1 AND upriv.view_photo_video=1 AND upriv.upload_photo_video=1 AND upriv.edit_photo_video=1 AND upriv.delete_photo_video=1
        AND up_others.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = {$user_id} AND allowed_status = 1) 
        ORDER BY u.user_full_name";
        $data['users'] = $this->CustomMdl->rawQueryObject($user);

        // 6. Designations
        // $designationSql = "SELECT DISTINCT u.user_designation 
        // FROM tbl_user u 
        // JOIN tbl_user_project up_others ON up_others.user_id = u.user_id 
        // JOIN tbl_user_privilege upriv ON upriv.user_id = u.user_id
        // WHERE up_others.allowed_status = 1  AND upriv.view_photo_video=1 AND upriv.upload_photo_video=1 AND upriv.edit_photo_video=1 AND upriv.delete_photo_video=1
        // AND u.user_designation IS NOT NULL AND u.user_designation != '' AND up_others.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = {$user_id} AND allowed_status = 1) ORDER BY u.user_designation ASC";
        // $data['designations'] = $this->CustomMdl->rawQueryObject($designationSql);
        $designationSql = "
                    SELECT DISTINCT u.user_designation
                    FROM tbl_user u
                    JOIN tbl_user_project up_others 
                        ON up_others.user_id = u.user_id 
                        AND up_others.allowed_status = 1
                    JOIN tbl_user_project up_current
                        ON up_current.project_id = up_others.project_id
                        AND up_current.user_id = {$user_id}
                        AND up_current.allowed_status = 1
                    JOIN tbl_user_privilege upriv 
                        ON upriv.user_id = u.user_id
                    WHERE 
                        upriv.view_photo_video = 1
                        AND upriv.upload_photo_video = 1
                        AND upriv.edit_photo_video = 1
                        AND upriv.delete_photo_video = 1
                        AND u.user_designation IS NOT NULL
                        AND u.user_designation != ''
                    ORDER BY u.user_designation ASC
                    ";

        $data['designations'] = $this->CustomMdl->rawQueryObject($designationSql);

        return $data;

    }

    public function fetch_filtered_data()
    {
        $user_id = $this->session->userdata('cv_user_id');
        $post_months = $this->input->post('months');

        $filters = [
            'districts'      => $this->input->post('districts'),
            'agency'         => $this->input->post('agency'),
            'project_id'     => $this->input->post('project_id'),
            'months'         => $this->input->post('months'),
            'user_id'        => $this->input->post('user_id'),
            'user_designation' => $this->input->post('user_designation')
        ];

        if (!empty($post_months)) {
            $m_y = is_array($post_months) ? $post_months[0] : $post_months;
            list($m, $y) = explode('-', $m_y);
        } else {
            $m = date('m');
            $y = date('Y');
        }

        $days_in_month = cal_days_in_month(CAL_GREGORIAN, $m, $y);
        $month_label = date("M", mktime(0, 0, 0, $m, 10));

        $results = $this->filter_data_model($filters, $user_id);

        $html = '';
        if (!empty($results)) {
            $i = 0;
            foreach ($results as $row) {
                $i++;
                
                $day_counts = [];
                if (!empty($row->day_list)) {
                    $days_array = explode(',', $row->day_list);
                    $day_counts = array_count_values($days_array);
                }

                $html .= '<tr>
                <td>' . $i . '</td>
                <td>' . htmlspecialchars($row->user_full_name) . '</td>
                <td>' . htmlspecialchars($row->user_designation) . '</td>
                <td>' . (!empty($row->agency_name) ? htmlspecialchars($row->agency_name) : '') . '</td>
                <td>' . (!empty($row->project_title) ? htmlspecialchars($row->project_title) : '') . '</td>
                <td class="text-center font-weight-bold">' . ($row->total_days ?: 0) . '</td>
                <td class="text-center font-weight-bold">' . ($row->photo_count ?: 0) . '</td>';

                for ($d = 1; $d <= $days_in_month; $d++) {
                    $count = $day_counts[$d] ?? 0;
                    if ($count > 0) {
                        $html .= '<td class="text-center bg-success text-white"><strong>' . $count . '</strong></td>';
                    } else {
                        $html .= '<td class="text-center bg-white">-</td>';
                    }
                }
                $html .= '</tr>';
            }
        }

        echo json_encode([
            'status' => !empty($results),
            'html' => $html,
            'days' => $days_in_month,
            'month_label' => $month_label,
            'year_label' => $y
        ]);
        exit;
    }

    
    private function filter_data_model($filters, $logged_in_user_id)
    {
        
        // We build the SQL string for allowed projects first.
        $this->db->select('project_id');
        $this->db->from('tbl_user_project');
        $this->db->where('user_id', $logged_in_user_id);
        $this->db->where('allowed_status', 1);
        // This generates the string and RESETS the query builder automatically
        $valid_projects_query = $this->db->get_compiled_select();

        // ---------------------------------------------------------
        // 2. PREPARE DATE VARIABLES
        // ---------------------------------------------------------
        if (!empty($filters['months'])) {
            $month_val = is_array($filters['months']) ? $filters['months'][0] : $filters['months'];
            $parts = explode('-', $month_val);
            $m = (int)$parts[0];
            $y = (int)$parts[1];
        } else {
            $m = (int)date('m');
            $y = (int)date('Y');
        }

        $photo_subquery = "
            SELECT 
                pp.project_id, 
                pp.updated_by as user_id,
                COUNT(pp.id) as total_photo_count,
                COUNT(DISTINCT DATE(pp.updated_on)) as total_upload_days,
                GROUP_CONCAT(DAY(pp.updated_on) ORDER BY pp.updated_on ASC) as raw_day_list
            FROM tbl_project_photo pp
            WHERE pp.is_deleted = 0 
              AND MONTH(pp.updated_on) = $m 
              AND YEAR(pp.updated_on) = $y
              AND (pp.photo_latitude != '' OR pp.photo_longitude != '')
            GROUP BY pp.project_id, pp.updated_by
        ";

        $this->db->select('
            u.user_id,
            u.user_full_name, 
            u.user_designation,
            p.project_id,
            p.project_title, 
            a.agency_name,
            COALESCE(photo_data.total_photo_count, 0) as photo_count, 
            COALESCE(photo_data.total_upload_days, 0) as total_days,
            photo_data.raw_day_list as day_list
        ', FALSE);


        $this->db->from('tbl_user_project up');
        $this->db->join('tbl_user u', 'u.user_id = up.user_id', 'inner');
        $this->db->join('tbl_project p', 'p.project_id = up.project_id', 'left');
        $this->db->join('tbl_agency a', 'a.agency_id = p.executing_agency_id', 'left');
        $this->db->join('tbl_user_privilege upriv', 'upriv.user_id = u.user_id', 'left');


        $this->db->join(
            "($photo_subquery) as photo_data",
            'p.project_id = photo_data.project_id AND u.user_id = photo_data.user_id',
            'left'
        );

        $this->db->where('up.allowed_status', 1);
        $this->db->group_start();
        $this->db->where('upriv.view_photo_video', 1);
        $this->db->or_where('upriv.upload_photo_video', 1);
        $this->db->or_where('upriv.edit_photo_video', 1);
        $this->db->or_where('upriv.delete_photo_video', 1);
        $this->db->group_end();

        $this->db->where("up.project_id IN ($valid_projects_query)", NULL, FALSE);


        if (!empty($filters['districts'])) {
            $this->db->where_in('p.project_districts_id', $filters['districts']);
        }
        if (!empty($filters['agency'])) {
            $this->db->where_in('p.executing_agency_id', $filters['agency']);
        }
        if (!empty($filters['project_id'])) {
            $this->db->where_in('p.project_id', $filters['project_id']);
        }
        if (!empty($filters['user_id'])) {
            $this->db->where_in('u.user_id', $filters['user_id']);
        }
        if (!empty($filters['user_designation'])) {
            $this->db->where_in('u.user_designation', $filters['user_designation']);
        }

        $this->db->order_by('u.user_full_name', 'ASC');
        $this->db->order_by('p.project_title', 'ASC');

        return $this->db->get()->result();
    }

    public function filterAjax()
    {
        $user_id = $this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id');
        // print_data($district_id);
        $agency_id = $this->input->post('agency_id');
        $month_id = $this->input->post('month_id');
        $project_id = $this->input->post('project_id');
        $designation_id = $this->input->post('designation_id');
        $type = $this->input->post('type');
        
        $response = [];

        if ($type == 'reset') {

            header('Content-Type: application/json');

            $districtList   = $this->PMISModel->getDistrict($user_id);
            $departmentList = $this->PMISModel->getDepartment($user_id, null);
            $agencyList     = $this->PMISModel->getAgency($user_id, null, null);

            // District
            $districtHtml = '<option value="">Select District</option>';
            foreach ($districtList as $row) {
                $districtHtml .= '<option value="' . $row->district_id . '">' . $row->district_name . '</option>';
            }

            // Department
            $departmentHtml = '<option value="">Select Department</option>';
            foreach ($departmentList as $row) {
                $departmentHtml .= '<option value="' . $row->department_id . '">' . $row->department . '</option>';
            }

            // Agency
            $agencyHtml = '<option value="">Select Agency</option>';
            foreach ($agencyList as $row) {
                $agencyHtml .= '<option value="' . $row->agency_id . '">' . $row->agency . '</option>';
            }


            echo json_encode([
                'success'    => true,
                'district'   => $districtHtml,
                'department' => $departmentHtml,
                'agency'     => $agencyHtml,
            ]);
            exit;
        }


        if ($type == 'agency') {
            $agencyList = $this->PMISModel->getAgency($user_id, $district_id,'');

            // echo $this->db->last_query();die;
            $projectList = $this->PMISModel->getProjects($user_id, $district_id);
            $userList=$this->getUser($user_id,$district_id);
            $designationList =$this->getDesignation($user_id,$district_id);
            // echo $this->db->last_query();die;
            // print_data($projectList);

            $agencyHtml = '';
            if (!empty($agencyList)) {
                $agencyHtml = '<option value="">Select Agency</option>';
                foreach ($agencyList as $dataVal) {
                    $agencyHtml .= '<option value="' . htmlspecialchars($dataVal->agency_id) . '">' . htmlspecialchars($dataVal->agency) . '</option>';
                }
            } else {
                $agencyHtml = '<option value="">Agency not found</option>';
            }
            $projectHtml='';
             if (!empty($projectList)) {
                $projectHtml = '<option value="">Select Project</option>';
                foreach ($projectList as $dataVal) {
                    $projectHtml .= '<option value="' . htmlspecialchars($dataVal->project_id) . '">' . htmlspecialchars($dataVal->project_title) . '</option>';
                }
            } else {
                $projectHtml = '<option value="">Project not found</option>';
            }
            $userHtml='';
              if (!empty($userList)) {
                $userHtml = '<option value="">Select User</option>';
                foreach ($userList as $dataVal) {
                    $userHtml .= '<option value="' . htmlspecialchars($dataVal->user_id) . '">' . htmlspecialchars($dataVal->user_full_name) . '</option>';
                }
            } else {
                $userHtml = '<option value="">User not found</option>';
            }
            $designationHtml='';
              if (!empty($designationList)) {
                $designationHtml = '<option value="">Select Designation</option>';
                foreach ($designationList as $dataVal) {
                    $designationHtml .= '<option value="' . htmlspecialchars($dataVal->user_designation) . '">' . htmlspecialchars($dataVal->user_designation) . '</option>';
                }
            } else {
                $designationHtml = '<option value="">Designation not found</option>';
            }

            $response = [
                'agency' => $agencyHtml,
                'project' => $projectHtml,
                'user' =>$userHtml,
                'designation' => $designationHtml
            ];

            echo json_encode($response);
        } elseif ($type == 'project') {
            $projectList = $this->PMISModel->getProjects($user_id, $district_id,'',$agency_id);
            $userList=$this->getUser($user_id,$district_id,$agency_id);
            $designationList =$this->getDesignation($user_id,$district_id,$agency_id);

            $projectHtml='';
             if (!empty($projectList)) {
                $projectHtml = '<option value="">Select Agency</option>';
                foreach ($projectList as $dataVal) {
                    $projectHtml .= '<option value="' . htmlspecialchars($dataVal->project_id) . '">' . htmlspecialchars($dataVal->project_title) . '</option>';
                }
            } else {
                $projectHtml = '<option value="">Project not found</option>';
            }

                $userHtml='';
              if (!empty($userList)) {
                $userHtml = '<option value="">Select User</option>';
                foreach ($userList as $dataVal) {
                    $userHtml .= '<option value="' . htmlspecialchars($dataVal->user_id) . '">' . htmlspecialchars($dataVal->user_full_name) . '</option>';
                }
            } else {
                $userHtml = '<option value="">User not found</option>';
            }
            $designationHtml='';
              if (!empty($designationList)) {
                $designationHtml = '<option value="">Select Designation</option>';
                foreach ($designationList as $dataVal) {
                    $designationHtml .= '<option value="' . htmlspecialchars($dataVal->user_designation) . '">' . htmlspecialchars($dataVal->user_designation) . '</option>';
                }
            } else {
                $designationHtml = '<option value="">Designation not found</option>';
            }



            $response = [
                'project' => $projectHtml,
                 'user' =>$userHtml,
                'designation' => $designationHtml
            ];

            echo json_encode($response);
        }
    }
    
   public function getUser($user_id,$district_id='', $agency_id='', $project_id=''){
    $sql="SELECT DISTINCT u.user_id, u.user_full_name, u.user_designation 
        FROM tbl_user u 
        JOIN tbl_user_project up_others ON up_others.user_id = u.user_id 
        JOIN tbl_user_privilege upriv ON upriv.user_id = u.user_id 
        JOIN tbl_user_project up ON up.user_id = u.user_id
        JOIN tbl_project p ON p.project_id =up.project_id
        WHERE up_others.allowed_status = 1 AND upriv.view_photo_video=1 AND upriv.upload_photo_video=1 AND upriv.edit_photo_video=1 AND upriv.delete_photo_video=1
        AND up_others.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = {$user_id} AND allowed_status = 1) 
        ";
        if (!empty($district_id)) {
            $districts = is_array($district_id) ? $district_id : array($district_id);

            $district_conditions = array();
            foreach ($districts as $id) {
                $district_conditions[] = "FIND_IN_SET('$id', p.project_districts_id) != 0";
            }

            $sql .= " AND (" . implode(" OR ", $district_conditions) . ")";
        }
        if (!empty($agency_id)) {
            $agency_array = is_array($agency_id) ? $agency_id : array($agency_id);
            $agency_list = implode(",", $agency_array);

            $sql .= " AND p.executing_agency_id IN ($agency_list)";
        }
        if (!empty($project_id)) {
            $project_array = is_array($project_id) ? $project_id : array($project_id);
            $project_list = implode(",", $project_array);

            $sql .= " AND p.executing_agency_id IN ($project_list)";
        }
        $sql .= " ORDER BY u.user_full_name";
        return $this->CustomMdl->rawQueryObject($sql);
   }
   public function getDesignation($user_id,$district_id='', $agency_id='', $project_id=''){
    $sql = "SELECT DISTINCT u.user_designation 
        FROM tbl_user u 
        JOIN tbl_user_project up_others ON up_others.user_id = u.user_id 
        JOIN tbl_project p ON p.project_id =up_others.project_id
        JOIN tbl_user_privilege upriv ON upriv.user_id = u.user_id
        WHERE up_others.allowed_status = 1  AND upriv.view_photo_video=1 AND upriv.upload_photo_video=1 AND upriv.edit_photo_video=1 AND upriv.delete_photo_video=1
        AND u.user_designation IS NOT NULL AND u.user_designation != '' AND up_others.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = {$user_id} AND allowed_status = 1) ";
        
                    if (!empty($district_id)) {
            $districts = is_array($district_id) ? $district_id : array($district_id);

            $district_conditions = array();
            foreach ($districts as $id) {
                $district_conditions[] = "FIND_IN_SET('$id', p.project_districts_id) != 0";
            }

            $sql .= " AND (" . implode(" OR ", $district_conditions) . ")";
        }
        if (!empty($agency_id)) {
            $agency_array = is_array($agency_id) ? $agency_id : array($agency_id);
            $agency_list = implode(",", $agency_array);

            $sql .= " AND p.executing_agency_id IN ($agency_list)";
        }
        if (!empty($project_id)) {
            $project_array = is_array($project_id) ? $project_id : array($project_id);
            $project_list = implode(",", $project_array);

            $sql .= " AND p.executing_agency_id IN ($project_list)";
        }
        $sql .= " ORDER BY u.user_designation ASC";

        return $this->CustomMdl->rawQueryObject($sql);
   }
    public function get_dependent_filters()
    {
        $user_id = $this->session->userdata('cv_user_id');

        // Get raw POST inputs
        $districts = $this->input->post('districts');
        $agencies  = $this->input->post('agency');
        $projects  = $this->input->post('project_id');

        // Start building query for Projects based on User permissions
        $this->db->select('p.project_id, p.project_title, p.project_districts_id, p.executing_agency_id, a.agency_name, d.district_name');
        $this->db->from('tbl_project p');
        $this->db->join('tbl_user_project up', 'up.project_id = p.project_id');
        $this->db->join('tbl_agency a', 'a.agency_id = p.executing_agency_id', 'left');
        $this->db->join('tbl_districts d', 'd.id = p.project_districts_id', 'left');
        $this->db->where('up.user_id', $user_id);
        $this->db->where('up.allowed_status', 1);

        // Apply Logic: If District is selected, filter available Agencies and Projects
        if (!empty($districts)) {
            $this->db->where_in('p.project_districts_id', $districts);
        }
        // If Agency is selected, filter available Projects
        if (!empty($agencies)) {
            $this->db->where_in('p.executing_agency_id', $agencies);
        }

        $query_result = $this->db->get()->result();

        // Process results to get unique lists
        $out_districts = [];
        $out_agencies = [];
        $out_projects = [];

        // We re-fetch districts only if NO district is selected (to keep the list full), 
        // OR we return only relevant ones. Usually, dependent filters narrow down.
        // Strategy: Return options valid for the CURRENT selection state.

        foreach ($query_result as $row) {
            $out_districts[$row->project_districts_id] = $row->district_name;
            $out_agencies[$row->executing_agency_id]   = $row->agency_name;
            $out_projects[$row->project_id]            = $row->project_title;
        }

        // Also fetch Users belonging to these filtered projects
        $filtered_project_ids = array_keys($out_projects);
        $out_users = [];
        $out_designations = [];

        if (!empty($filtered_project_ids)) {
            $this->db->select('u.user_id, u.user_full_name, u.user_designation');
            $this->db->from('tbl_user u');
            $this->db->join('tbl_user_project up', 'up.user_id = u.user_id');
            $this->db->where_in('up.project_id', $filtered_project_ids);
            $this->db->where('up.allowed_status', 1);
            $this->db->group_by('u.user_id'); // Ensure unique users
            $user_res = $this->db->get()->result();

            foreach ($user_res as $u) {
                $out_users[$u->user_id] = $u->user_full_name;
                if (!empty($u->user_designation)) {
                    $out_designations[$u->user_designation] = $u->user_designation;
                }
            }
        }

        echo json_encode([
            'districts' => $out_districts,
            'agencies'  => $out_agencies,
            'projects'  => $out_projects,
            'users'     => $out_users,
            'designations' => $out_designations
        ]);
        exit;
    }
}
