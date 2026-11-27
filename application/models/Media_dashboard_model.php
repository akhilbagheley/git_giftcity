<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Media_dashboard_model extends CI_Model
{

    private function _applyFilters($district_id, $department_id, $agency_id, $project_id) {
        if (!empty($district_id)) {
            $districts = is_array($district_id) ? $district_id : array($district_id);
            $this->db->group_start();
            foreach ($districts as $id) {
                $this->db->or_where("FIND_IN_SET('$id', p.project_districts_id) !=", 0);
            }
            $this->db->group_end();
        }
        if (!empty($department_id)) {
            $this->db->where_in('p.project_department_id', (array)$department_id);
        }
        if (!empty($agency_id)) {
            $this->db->where_in('p.executing_agency_id', (array)$agency_id);
        }
        if (!empty($project_id)) {
            $this->db->where_in('p.project_id', (array)$project_id);
        }
    }

   private function _buildFilterSql($district_id, $department_id, $agency_id, $project_id)
    {
        $filterSql = "";

        if (!empty($district_id)) {
            $districts = (array)$district_id;
            $conditions = [];
            foreach ($districts as $id) {
                $id = (int)$id;
                $conditions[] = "FIND_IN_SET($id, p.project_districts_id)";
            }
            $filterSql .= " AND (" . implode(" OR ", $conditions) . ")";
        }

        if (!empty($department_id)) {
            $ids = implode(",", array_map('intval', (array)$department_id));
            $filterSql .= " AND p.project_department_id IN ($ids)";
        }

        if (!empty($agency_id)) {
            $ids = implode(",", array_map('intval', (array)$agency_id));
            $filterSql .= " AND p.executing_agency_id IN ($ids)";
        }

        if (!empty($project_id)) {
            $ids = implode(",", array_map('intval', (array)$project_id));
            $filterSql .= " AND p.project_id IN ($ids)";
        }

        return $filterSql;
    }



    public function getStats($user_id, $district_id = '', $department_id = '', $agency_id = '', $project_id = '')
    {

        // Departments (distinct for this user)
        $this->db->distinct();
        $this->db->select('a.agency_name AS department_name');
        $this->db->from('tbl_project p');
        $this->db->join('tbl_user_project up', 'up.project_id = p.project_id');
        $this->db->join('tbl_agency a', 'a.agency_id = p.project_department_id');
        $this->db->join('tbl_districts d', 'd.id = p.project_districts_id');
        $this->_applyFilters($district_id, $department_id, $agency_id, $project_id);
        $this->db->where(['up.user_id' => $user_id, 'up.allowed_status' => 1,'p.is_deleted' =>0,'p.project_status'=>1 ,'a.agency_status'=>1]);
        $query_dept = $this->db->get();
        $data['departments'] = $query_dept->result();
        $data['total_departments'] = $query_dept->num_rows();


        //  Agencies (distinct for this user)
        $this->db->distinct();
        $this->db->select('a.agency_name');
        $this->db->from('tbl_project p');
        $this->db->join('tbl_user_project up', 'up.project_id = p.project_id');
        $this->db->join('tbl_agency a', 'a.agency_id = p.executing_agency_id');
        $this->_applyFilters($district_id, $department_id, $agency_id, $project_id);
        $this->db->where(['up.user_id' => $user_id, 'up.allowed_status' => 1, 'p.is_deleted' =>0,'p.project_status'=>1,'a.agency_status'=>1]) ;
        $query_agency = $this->db->get();
        $data['agencies'] = $query_agency->result();
        $data['total_agencies'] = $query_agency->num_rows();


        //Total projects for user
        $this->db->distinct();
        $this->db->select('p.project_title');
        $this->db->from('tbl_project p');
        $this->db->join('tbl_user_project up', 'up.project_id = p.project_id');
        $this->db->join('tbl_districts d', 'd.id = p.project_districts_id');
        $this->db->join('tbl_agency a', 'a.agency_id = p.project_department_id');
        $this->db->join('tbl_agency b', 'b.agency_id = p.executing_agency_id');
        $this->_applyFilters($district_id, $department_id, $agency_id, $project_id);
        $this->db->where(['up.user_id' => $user_id, 'up.allowed_status' => 1, 'p.is_deleted' =>0,'p.project_status'=>1,'a.agency_status'=>1,'b.agency_status'=>1]);
        $this->db->group_by('p.project_id');
        $query_project = $this->db->get();
        $data['projects'] = $query_project->result();
        $data['total_projects'] = $query_project->num_rows();


        //project under mexecution
        $this->db->select('d.district_name,a.agency_name as department,b.agency_name as agency, p.*,
         DATEDIFF(CURDATE(), p.work_order_issued_date) AS days_since_issued,DATEDIFF(CURDATE(), p.agreement_date) AS days_since_agreement
        ', FALSE);
        $this->db->from('tbl_project p');
        $this->db->join('tbl_user_project up', 'up.project_id = p.project_id');
        $this->db->join('tbl_agency a', 'a.agency_id = p.project_department_id');
        $this->db->join('tbl_agency b', 'b.agency_id = p.executing_agency_id');
        $this->db->join('tbl_districts d', 'd.id = p.project_districts_id');
        $this->_applyFilters($district_id, $department_id, $agency_id, $project_id);
        $this->db->where(['up.user_id' => $user_id, 'up.allowed_status' => 1, 'p.is_deleted' =>0,'p.project_status'=>1,'a.agency_status'=>1,'b.agency_status'=>1]);
        $this->db->where([
            'p.physical_progress >' => 0,
            'p.physical_progress <' => 100,
            'p.work_order_issued' => 1
        ]);
        $query_execution = $this->db->get();
        $data['projects_under_execution'] = $query_execution->result();
        $data['total_projects_under_exection'] = $query_execution->num_rows();

        //uploaded from web
        // $this->db->select('COUNT(pp.project_id) AS total_web_photos');
        // $this->db->from('tbl_project_photo pp');
        // $this->db->join('tbl_user_project up', 'up.project_id = pp.project_id');
        // $this->db->where([
        //     'up.user_id' => $user_id,
        //     'up.allowed_status' => 1,
        //     'pp.is_deleted' => 0
        // ]);
        // $this->db->where("pp.photo_name !=", '');
        // $this->db->where("(pp.photo_latitude = '' OR pp.photo_longitude = '')", NULL, FALSE);

        // $data['count_photo_web'] = $this->db->get()->row()->total_web_photos;


        //uploaded from web
        $this->db->select('
        pp.project_id,
        pp.photo_name,
        pp.photo_latitude,
        pp.photo_longitude
        ', FALSE);
        $this->db->from('tbl_project_photo pp');
        $this->db->join('tbl_user_project up', 'up.project_id = pp.project_id');
        $this->db->join('tbl_project p','p.project_id=up.project_id');
         $this->_applyFilters($district_id, $department_id, $agency_id, $project_id);
        $this->db->where([
            'up.user_id'        => $user_id,
            'up.allowed_status' => 1,
            'pp.is_deleted'     => 0, 'p.is_deleted' =>0,'p.project_status'=>1
        ]);
        $this->db->where("pp.photo_name !=", '');
        $this->db->where("(pp.photo_latitude = '' OR pp.photo_longitude = '')", NULL, FALSE);

        $query_execution = $this->db->get();
        $data['photo_web_list'] = $query_execution->result();
        $data['count_photo_web'] = $query_execution->num_rows();

        // print_data($data['photo_web_list']);




        //uploaded from mobile app
        // $this->db->select('COUNT(pp.project_id) AS total_mobile_photos');
        // $this->db->from('tbl_project_photo pp');
        // $this->db->join('tbl_user_project up', 'up.project_id = pp.project_id');
        // $this->db->where([
        //     'up.user_id' => $user_id,
        //     'up.allowed_status' => 1,
        //     'pp.is_deleted' => 0
        // ]);
        // $this->db->where("pp.photo_name !=", '');
        // $this->db->where("pp.photo_latitude !=", '');
        // $this->db->where("pp.photo_longitude !=", '');

        // $data['count_photo_mobile'] = $this->db->get()->row()->total_mobile_photos;



        $this->db->select('
        pp.project_id,
        pp.photo_name,
        pp.photo_latitude,
        pp.photo_longitude
        ', FALSE);
        $this->db->from('tbl_project_photo pp');
        $this->db->join('tbl_user_project up', 'up.project_id = pp.project_id');
        $this->db->join('tbl_project p', 'p.project_id=up.project_id');
        $this->_applyFilters($district_id, $department_id, $agency_id, $project_id);
        $this->db->where([
            'up.user_id'        => $user_id,
            'up.allowed_status' => 1,
            'pp.is_deleted'     => 0, 'p.is_deleted' =>0,'p.project_status'=>1
        ]);
        $this->db->where("pp.photo_name !=", '');
        $this->db->where("pp.photo_latitude !=", '');
        $this->db->where("pp.photo_longitude !=", '');

        $query_execution = $this->db->get();
        $data['photo_mobile_list'] = $query_execution->result();
        $data['count_photo_mobile'] = $query_execution->num_rows();


        // print_data($data['photo_mobile_list']);

        //uploaded in task & activity
        $this->db->select("
        SUM(
        (CASE WHEN ta.activity_image1 != '' THEN 1 ELSE 0 END) +
        (CASE WHEN ta.activity_image2 != '' THEN 1 ELSE 0 END) +
        (CASE WHEN ta.activity_image3 != '' THEN 1 ELSE 0 END) +
        (CASE WHEN ta.activity_image4 != '' THEN 1 ELSE 0 END) +
        (CASE WHEN ta.activity_image5 != '' THEN 1 ELSE 0 END)
        ) AS total_activity_photos
        ", FALSE);
        $this->db->from('tbl_project_task_activity ta');
        $this->db->join('tbl_user_project up', 'up.project_id = ta.project_id');
        $this->db->join('tbl_project p', 'p.project_id=up.project_id');
        $this->_applyFilters($district_id, $department_id, $agency_id, $project_id);
        $this->db->where([
            'up.user_id' => $user_id,
            'up.allowed_status' => 1,
            'ta.activity_delete_status' => 'no', 'p.is_deleted' =>0,'p.project_status'=>1
        ]);

        $data['count_photo_activity'] = $this->db->get()->row()->total_activity_photos;
        // print_data($data['count_photo_activity']);

        //total media photos
        $data['total_media'] = $data['count_photo_web'] + $data['count_photo_mobile'] + $data['count_photo_activity'];


        //projects with no photos
        $this->db->select('d.district_name,a.agency_name as department,b.agency_name as agency, p.*,
         DATEDIFF(CURDATE(), p.work_order_issued_date) AS days_since_issued,DATEDIFF(CURDATE(), p.agreement_date) AS days_since_agreement
        ', FALSE);
        $this->db->from('tbl_project p');
        $this->db->join('tbl_user_project up', 'up.project_id = p.project_id');
        $this->db->join('tbl_project_photo pp', 'pp.project_id = p.project_id AND pp.is_deleted = 0', 'left');
        $this->db->join('tbl_agency a', 'a.agency_id = p.project_department_id');
        $this->db->join('tbl_agency b', 'b.agency_id = p.executing_agency_id');
        $this->db->join('tbl_districts d', 'd.id = p.project_districts_id');
        $this->_applyFilters($district_id, $department_id, $agency_id, $project_id);
        $this->db->where([
            'up.user_id' => $user_id,
            'up.allowed_status' => 1,
            'p.work_order_issued' => 1, 'p.is_deleted' =>0,'p.project_status'=>1
        ]);
        $this->db->where('pp.project_id IS NULL', NULL, FALSE);

        $q = $this->db->get();
        $data['list_no_photo'] = $q->result();
        $data['count_no_photo'] = $q->num_rows();

        //photo uploaded today
          $this->db->select('p.project_id,b.agency_name as agency, p.project_title,p.physical_progress, COUNT(pp.project_id) AS total_media,
            SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) <= 7 THEN 1 ELSE 0 END) AS media_0_8_days, 
            SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) > 7 AND DATEDIFF(CURDATE(), pp.created_on) <= 15 THEN 1 ELSE 0 END) AS media_8_15_days,
            SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) > 15 THEN 1 ELSE 0 END) AS media_15_plus_days', FALSE);
        $this->db->from('tbl_project p');
        $this->db->join('tbl_user_project up', 'up.project_id = p.project_id');
        $this->db->join('tbl_project_photo pp', 'pp.project_id = p.project_id');
        $this->db->join('tbl_agency a', 'a.agency_id = p.project_department_id');
        $this->db->join('tbl_agency b', 'b.agency_id = p.executing_agency_id');
        $this->_applyFilters($district_id, $department_id, $agency_id, $project_id);
        $this->db->where([
            'up.user_id' => $user_id,
            'up.allowed_status' => 1,
            'pp.is_deleted' => 0,
            'p.work_order_issued' => 1, 'p.is_deleted' =>0,'p.project_status'=>1
        ]);
        $this->db->where('DATEDIFF(CURDATE(), pp.created_on) <=', 0);
        $this->db->group_by('p.project_id');
         $q = $this->db->get();
        $data['uploaded_today'] = $q->result();
        $data['count_uploaded_today'] = $q->num_rows();

        // photo uploaded yesterday

        $this->db->select('p.project_id,b.agency_name as agency, p.project_title,p.physical_progress, COUNT(pp.project_id) AS total_media,
            SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) <= 7 THEN 1 ELSE 0 END) AS media_0_8_days, 
            SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) > 7 AND DATEDIFF(CURDATE(), pp.created_on) <= 15 THEN 1 ELSE 0 END) AS media_8_15_days,
            SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) > 15 THEN 1 ELSE 0 END) AS media_15_plus_days', FALSE);
        $this->db->from('tbl_project p');
        $this->db->join('tbl_user_project up', 'up.project_id = p.project_id');
        $this->db->join('tbl_project_photo pp', 'pp.project_id = p.project_id');
        $this->db->join('tbl_agency a', 'a.agency_id = p.project_department_id');
        $this->db->join('tbl_agency b', 'b.agency_id = p.executing_agency_id');
        $this->_applyFilters($district_id, $department_id, $agency_id, $project_id);
        $this->db->where([
            'up.user_id' => $user_id,
            'up.allowed_status' => 1,
            'pp.is_deleted' => 0,
            'p.work_order_issued' => 1, 'p.is_deleted' =>0,'p.project_status'=>1
        ]);
        $this->db->where('DATEDIFF(CURDATE(), pp.created_on) =', 1);
        $this->db->group_by('p.project_id');
         $q = $this->db->get();
        $data['uploaded_yesterday'] = $q->result();
        $data['count_uploaded_yesterday'] = $q->num_rows();


        // photo pending since less than 8 days

        $this->db->select('p.project_id,d.district_name,b.agency_name as agency,a.agency_name as department, p.project_title,p.physical_progress, COUNT(pp.project_id) AS total_media,
            SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) <= 7 THEN 1 ELSE 0 END) AS media_0_8_days, 
            SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) > 7 AND DATEDIFF(CURDATE(), pp.created_on) <= 15 THEN 1 ELSE 0 END) AS media_8_15_days,
            SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) > 15 THEN 1 ELSE 0 END) AS media_15_plus_days', FALSE);
        $this->db->from('tbl_project p');
        $this->db->join('tbl_user_project up', 'up.project_id = p.project_id');
        $this->db->join('tbl_project_photo pp', 'pp.project_id = p.project_id');
        $this->db->join('tbl_agency a', 'a.agency_id = p.project_department_id');
        $this->db->join('tbl_agency b', 'b.agency_id = p.executing_agency_id');
        $this->db->join('tbl_districts d', 'd.id = p.project_districts_id');
        $this->_applyFilters($district_id, $department_id, $agency_id, $project_id);
        $this->db->where([
            'up.user_id' => $user_id,
            'up.allowed_status' => 1,
            'pp.is_deleted' => 0,
            'p.work_order_issued' => 1, 'p.is_deleted' =>0,'p.project_status'=>1
        ]);
        $this->db->where('DATEDIFF(CURDATE(), pp.created_on) <=', 7);
        $this->db->group_by('p.project_id');

        $q = $this->db->get();
        $data['list_pending_7_days'] = $q->result();
        $data['count_pending_7_days'] = $q->num_rows();


        //photo pending since more than 8 days
        $this->db->select(' p.project_id,d.district_name,b.agency_name as agency,a.agency_name as department, p.project_title,p.physical_progress, COUNT(pp.project_id) AS total_media,
            SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) <= 7 THEN 1 ELSE 0 END) AS media_0_8_days, 
            SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) > 7 AND DATEDIFF(CURDATE(), pp.created_on) <= 15 THEN 1 ELSE 0 END) AS media_8_15_days,
            SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) > 15 THEN 1 ELSE 0 END) AS media_15_plus_days', FALSE);
        $this->db->from('tbl_project p');
        $this->db->join('tbl_user_project up', 'up.project_id = p.project_id');
        $this->db->join('tbl_project_photo pp', 'pp.project_id = p.project_id');
        $this->db->join('tbl_agency a', 'a.agency_id = p.project_department_id');
        $this->db->join('tbl_agency b', 'b.agency_id = p.executing_agency_id');
        $this->db->join('tbl_districts d', 'd.id = p.project_districts_id');
        $this->_applyFilters($district_id, $department_id, $agency_id, $project_id);
        $this->db->where([
            'up.user_id' => $user_id,
            'up.allowed_status' => 1,
            'pp.is_deleted' => 0,
            'p.work_order_issued' => 1, 'p.is_deleted' =>0,'p.project_status'=>1
        ]);
        // $this->db->where('DATEDIFF(CURDATE(), pp.created_on) >', 7);
        // $this->db->where('DATEDIFF(CURDATE(), pp.created_on) <=', 15);
        $this->db->group_by('p.project_id');
        $this->db->having('media_0_8_days = 0');
        $q = $this->db->get();
        $data['list_pending_15_days'] = $q->result();
        $data['count_pending_15_days'] = $q->num_rows();

        return $data;
    }


    public function agencyWisePhoto($user_id, $district_id = '', $department_id = '', $agency_id = '', $project_id = '')
    {
        $filterSql = $this->_buildFilterSql($district_id, $department_id, $agency_id, $project_id);

            $sql = "
        SELECT 
        a.agency_name AS agency_name,
        (
            SELECT COUNT(*) 
            FROM tbl_project_photo pp
            JOIN tbl_project p2 ON p2.project_id = pp.project_id
            JOIN tbl_user_project up2 ON up2.project_id = p2.project_id
            WHERE p2.executing_agency_id = a.agency_id
                AND up2.user_id = {$user_id} AND up2.allowed_status = 1
                AND pp.is_deleted = 0
        ) +
        (
            SELECT 
                IFNULL(SUM(
                    (CASE WHEN activity_image1 != '' AND activity_delete_status='no' THEN 1 ELSE 0 END) +
                    (CASE WHEN activity_image2 != '' AND activity_delete_status='no' THEN 1 ELSE 0 END) +
                    (CASE WHEN activity_image3 != '' AND activity_delete_status='no' THEN 1 ELSE 0 END) +
                    (CASE WHEN activity_image4 != '' AND activity_delete_status='no' THEN 1 ELSE 0 END) +
                    (CASE WHEN activity_image5 != '' AND activity_delete_status='no' THEN 1 ELSE 0 END)
                ),0)
                FROM tbl_project_task_activity ta
                JOIN tbl_project p3 ON p3.project_id = ta.project_id
                JOIN tbl_user_project up3 ON up3.project_id = p3.project_id
                WHERE p3.executing_agency_id = a.agency_id
                    AND up3.user_id = {$user_id} AND up3.allowed_status = 1
                ) AS total_photos
                FROM tbl_agency a
                WHERE a.agency_id IN (
                SELECT DISTINCT p.executing_agency_id
                FROM tbl_project p
                JOIN tbl_user_project up ON up.project_id = p.project_id
                WHERE up.user_id = {$user_id} AND up.allowed_status = 1 and p.is_deleted =0 and p.project_status=1
                $filterSql
                    )
                ORDER BY a.agency_name;
                ";
        return $this->db->query($sql, [$user_id])->result();
    }


    public function getDepartmentWiseProjectCount($user_id, $district_id = '', $department_id = '', $agency_id = '', $project_id = '')
    {
        $filterSql = $this->_buildFilterSql($district_id, $department_id, $agency_id, $project_id);
        $sql = "
        SELECT 
            a.agency_id AS department_id,
            a.agency_name AS department_name,
            p.physical_progress,
           COUNT(DISTINCT CASE WHEN p.work_order_issued = 1 THEN p.project_id END) AS issued_work_orders,
            COUNT(DISTINCT p.project_id) AS project_count,
            COUNT(pp.project_id) AS total_media,
            SUM(CASE 
                WHEN DATEDIFF(CURDATE(), pp.created_on) <= 7 
                THEN 1 ELSE 0 
            END) AS media_0_8_days,
            SUM(CASE 
                WHEN DATEDIFF(CURDATE(), pp.created_on) > 7 
                 AND DATEDIFF(CURDATE(), pp.created_on) <= 15 
                THEN 1 ELSE 0 
            END) AS media_8_15_days,
            SUM(CASE 
                WHEN DATEDIFF(CURDATE(), pp.created_on) > 15 
                THEN 1 ELSE 0 
            END) AS media_15_plus_days,
            COUNT(DISTINCT CASE WHEN p.work_order_issued = 1 AND pp.project_id IS NULL THEN p.project_id END) AS work_order_no_media,
          COUNT(DISTINCT CASE 
            WHEN p.work_order_issued = 1 AND p.project_id NOT IN (
        SELECT DISTINCT project_id 
        FROM tbl_project_photo 
        WHERE created_on >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) 
        AND is_deleted = 0
            ) THEN p.project_id 
            END) AS projects_with_no_media_last_7_days
        FROM tbl_project p
        JOIN tbl_user_project up ON up.project_id = p.project_id
        JOIN tbl_agency a ON a.agency_id = p.project_department_id
        JOIN tbl_agency b ON b.agency_id = p.executing_agency_id
        JOIN tbl_districts d ON d.id = p.project_districts_id
        LEFT JOIN tbl_project_photo pp ON pp.project_id = p.project_id AND pp.is_deleted = 0
        WHERE 
            up.user_id = $user_id AND up.allowed_status = 1 and p.is_deleted =0 and p.project_status=1 and a.agency_status=1 and b.agency_status=1
            $filterSql
        GROUP BY 
            a.agency_id, a.agency_name
        ORDER BY 
            a.agency_name
            ";
        // echo $sql;

        return $this->db->query($sql, [$user_id])->result();
    }
    public function getProjectsByDepartment($user_id, $department_id1, $district_id='', $department_id='', $agency_id='', $project_id='')
    {
         $filterSql = $this->_buildFilterSql($district_id, $department_id, $agency_id, $project_id);
        
        $sql = "
        SELECT 
            p.project_id,
            p.project_title,
            p.work_order_issued,
            p.physical_progress,
            b.agency_name AS department_name,
            a.agency_name AS agency_name,
            COUNT(pp.project_id) AS total_media,
            SUM(CASE 
                WHEN DATEDIFF(CURDATE(), pp.created_on) <= 7
                THEN 1 ELSE 0 
            END) AS media_0_8_days,
            SUM(CASE 
                WHEN DATEDIFF(CURDATE(), pp.created_on) > 7 
                 AND DATEDIFF(CURDATE(), pp.created_on) <= 15 
                THEN 1 ELSE 0 
            END) AS media_8_15_days,
            SUM(CASE 
                WHEN DATEDIFF(CURDATE(), pp.created_on) > 15 
                THEN 1 ELSE 0 
            END) AS media_15_plus_days,
             CASE 
        WHEN SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) <= 7 THEN 1 ELSE 0 END) > 0 
        THEN 'Yes' 
        ELSE 'No' 
        END AS media_uploaded_last_7_days

        FROM tbl_project p
        JOIN tbl_user_project up 
            ON up.project_id = p.project_id
        JOIN tbl_agency b 
            ON b.agency_id = p.project_department_id
        JOIN tbl_agency a 
            ON a.agency_id = p.executing_agency_id
        LEFT JOIN tbl_project_photo pp 
            ON pp.project_id = p.project_id 
           AND pp.is_deleted = 0

        WHERE 
            up.user_id = $user_id
            AND up.allowed_status = 1 and p.is_deleted =0 and p.project_status=1 and and a.agency_status=1 and b.agency_status=1
            AND p.project_department_id = $department_id1
            $filterSql

        GROUP BY 
            p.project_id
        ORDER BY 
            p.project_title
            ";

        return $this->db->query($sql, [$user_id, $department_id])->result();
    }

    // project having no media but work order issued department wise
    public function getNoMediaProjectByDepartemnt($user_id, $department_id1, $district_id = '', $department_id = '', $agency_id = '', $project_id = '')
    {
         $filterSql = $this->_buildFilterSql($district_id, $department_id, $agency_id, $project_id);
        $sql = "
            SELECT p.project_id, p.project_title,a.agency_name as department, b.agency_name as agency,p.*,
            DATEDIFF(CURDATE(), p.work_order_issued_date) AS days_since_issued,DATEDIFF(CURDATE(), p.agreement_date) AS days_since_agreement
            FROM tbl_project p
            JOIN tbl_user_project up ON up.project_id=p.project_id
            JOIN tbl_agency a ON a.agency_id=p.project_department_id
            JOIN tbl_agency b ON b.agency_id=p.executing_agency_id
            left Join tbl_project_photo pp ON pp.project_id= p.project_id and pp.is_deleted=0
            WHERE
                    up.user_id=$user_id
                    AND up.allowed_status=1 and p.is_deleted =0 and p.project_status=1
                    AND p.project_department_id=$department_id1
                    AND p.work_order_issued=1
                   AND pp.project_id IS NULL
                   $filterSql
            GROUP BY p.project_id
            ORDER BY p.project_title;

        ";
        return $this->db->query($sql, [$user_id, $department_id])->result();
    }
    // project having no media but work order issued agency wise

    public function getNoMediaProjectByAgency($user_id, $agency_id1, $district_id = '', $department_id = '', $agency_id = '', $project_id = '')
    {
        $filterSql = $this->_buildFilterSql($district_id, $department_id, $agency_id, $project_id);
        $sql = "
           SELECT p.project_id, p.project_title,a.agency_name as departement, b.agency_name as agency,p.*,
            DATEDIFF(CURDATE(), p.work_order_issued_date) AS days_since_issued,DATEDIFF(CURDATE(), p.agreement_date) AS days_since_agreement
            FROM tbl_project p
            JOIN tbl_user_project up ON up.project_id=p.project_id
            JOIN tbl_agency a ON a.agency_id=p.project_department_id
            JOIN tbl_agency b ON b.agency_id=p.executing_agency_id
            left Join tbl_project_photo pp ON pp.project_id= p.project_id and pp.is_deleted=0
            WHERE
                    up.user_id=$user_id
                    AND up.allowed_status=1 and p.is_deleted =0 and p.project_status=1
                    AND p.executing_agency_id=$agency_id1
                    AND p.work_order_issued=1
                   AND pp.project_id IS NULL
                   $filterSql
            GROUP BY p.project_id
            ORDER BY p.project_title;

        ";
        return $this->db->query($sql, [$user_id, $agency_id])->result();
    }




    //project having no media uploaded since last 7 days
    public function getNoMediaUploadedSince7DaysDepartmentwise($user_id, $department_id1,$district_id = '', $department_id = '', $agency_id = '', $project_id = '' )
    {
         $filterSql = $this->_buildFilterSql($district_id, $department_id, $agency_id, $project_id);
        $sql = "
        SELECT p.project_id,b.agency_name as agency, p.project_title,p.physical_progress, COUNT(pp.project_id) AS total_media,
            SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) <= 7 THEN 1 ELSE 0 END) AS media_0_8_days, 
            SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) > 7 AND DATEDIFF(CURDATE(), pp.created_on) <= 15 THEN 1 ELSE 0 END) AS media_8_15_days,
            SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) > 15 THEN 1 ELSE 0 END) AS media_15_plus_days
        FROM tbl_project p
        JOIN tbl_user_project up ON up.project_id=p.project_id
        JOIN tbl_agency a ON a.agency_id=p.executing_agency_id
        JOIN tbl_agency b ON b.agency_id=p.project_department_id
        LEFT JOIN tbl_project_photo pp ON pp.project_id= p.project_id and pp.is_deleted=0
        WHERE
            up.user_id=$user_id
                    AND up.allowed_status=1 and p.is_deleted =0 and p.project_status=1
                    AND p.project_department_id=$department_id1
                    AND p.work_order_issued=1
                    $filterSql 
        GROUP BY p.project_id
        ORDER BY p.project_title
        
        ";

        return $this->db->query($sql, [$user_id, $department_id1])->result();
    }
    public function getNoMediaUploadedSince7DaysAgencytwise($user_id, $agency_id1,$district_id = '', $department_id = '', $agency_id = '', $project_id = '' )
    {
        $filterSql = $this->_buildFilterSql($district_id, $department_id, $agency_id, $project_id);
        $sql = "
        SELECT p.project_id,b.agency_name as agency, p.project_title,p.physical_progress, COUNT(pp.project_id) AS total_media,
            SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) <= 7 THEN 1 ELSE 0 END) AS media_0_8_days, 
            SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) > 7 AND DATEDIFF(CURDATE(), pp.created_on) <= 15 THEN 1 ELSE 0 END) AS media_8_15_days,
            SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) > 15 THEN 1 ELSE 0 END) AS media_15_plus_days
        FROM tbl_project p
        JOIN tbl_user_project up ON up.project_id=p.project_id
        JOIN tbl_agency a ON a.agency_id=p.executing_agency_id
        JOIN tbl_agency b ON b.agency_id=p.project_department_id
        LEFT JOIN tbl_project_photo pp ON pp.project_id= p.project_id and pp.is_deleted=0
        WHERE
            up.user_id=$user_id
                    AND up.allowed_status=1
                    AND p.executing_agency_id=$agency_id1
                    AND p.work_order_issued=1 and p.is_deleted =0 and p.project_status=1
                    $filterSql
        GROUP BY p.project_id
        ORDER BY p.project_title
        
        ";

        return $this->db->query($sql, [$user_id, $agency_id1])->result();
    }

    public function getAgencyWiseProjectCount($user_id, $district_id = '', $department_id = '', $agency_id = '', $project_id = '' )
    {
        $filterSql = $this->_buildFilterSql($district_id, $department_id, $agency_id, $project_id);
        $sql = "
        SELECT 
        b.agency_id,
        a.agency_name AS department_name,
        b.agency_name AS agency_name,
        p.physical_progress,
        COUNT(DISTINCT p.project_id) AS project_count,
        COUNT(DISTINCT CASE WHEN p.work_order_issued = 1 THEN p.project_id END) AS issued_work_orders,
        IFNULL(SUM(pp.total_media), 0) AS total_media,
        IFNULL(SUM(pp.media_0_7_days), 0) AS media_0_8_days,
        IFNULL(SUM(pp.media_8_15_days), 0) AS media_8_15_days,
        IFNULL(SUM(pp.media_15_plus_days), 0) AS media_15_plus_days,
        COUNT(DISTINCT CASE WHEN p.work_order_issued = 1 AND pp.project_id IS NULL THEN p.project_id END) AS work_order_no_media,
       COUNT(DISTINCT CASE WHEN p.work_order_issued = 1 AND (pp.last_media_date < DATE_SUB(CURDATE(), INTERVAL 7 DAY) OR pp.project_id IS NULL)THEN p.project_id END) AS projects_with_no_media_last_7_days
        FROM tbl_project p
        JOIN tbl_user_project up ON up.project_id = p.project_id
        JOIN tbl_agency a ON a.agency_id = p.project_department_id
        JOIN tbl_agency b ON b.agency_id = p.executing_agency_id
        JOIN tbl_districts d ON d.id = p.project_districts_id
        LEFT JOIN (
        SELECT 
            project_id,
            COUNT(*) AS total_media,
            MAX(created_on) AS last_media_date,
            SUM(CASE WHEN DATEDIFF(CURDATE(), created_on) <= 7 THEN 1 ELSE 0 END) AS media_0_7_days,
            SUM(CASE WHEN DATEDIFF(CURDATE(), created_on) > 7 AND DATEDIFF(CURDATE(), created_on) <= 15 THEN 1 ELSE 0 END) AS media_8_15_days,
            SUM(CASE WHEN DATEDIFF(CURDATE(), created_on) > 15 THEN 1 ELSE 0 END) AS media_15_plus_days
        FROM tbl_project_photo
        WHERE is_deleted = 0
        GROUP BY project_id
        ) pp ON pp.project_id = p.project_id

        WHERE up.user_id = ?
        AND up.allowed_status = 1 and p.is_deleted =0 and p.project_status=1 and a.agency_status=1 and b.agency_status=1
        $filterSql

        GROUP BY b.agency_id
    
        ORDER BY p.project_title
        ";

        return $this->db->query($sql, [$user_id])->result();
    }



    // public function getAgencyWiseProjectCount($user_id)
    // {
    //     $sql = "
    //     SELECT 

    //         b.agency_id AS agency_id,
    //         a.agency_name AS department_name,
    //         b.agency_name AS agency_name,
    //          COUNT(DISTINCT CASE WHEN p.work_order_issued = 1 THEN p.project_id END) AS issued_work_orders,
    //         COUNT(DISTINCT p.project_id) AS project_count,
    //         COUNT(pp.project_id) AS total_media,
    //         SUM(CASE 
    //             WHEN DATEDIFF(CURDATE(), pp.created_on) <= 7 
    //             THEN 1 ELSE 0 
    //         END) AS media_0_8_days,
    //         SUM(CASE 
    //             WHEN DATEDIFF(CURDATE(), pp.created_on) > 7 
    //              AND DATEDIFF(CURDATE(), pp.created_on) <= 15 
    //             THEN 1 ELSE 0 
    //         END) AS media_8_15_days,
    //         SUM(CASE 
    //             WHEN DATEDIFF(CURDATE(), pp.created_on) > 15 
    //             THEN 1 ELSE 0 
    //         END) AS media_15_plus_days,
    //         COUNT(DISTINCT CASE WHEN p.work_order_issued = 1 AND pp.project_id IS NULL THEN p.project_id END) AS work_order_no_media,
    //         COUNT(DISTINCT CASE WHEN pp.created_on < DATE_SUB(CURDATE(), INTERVAL 7 DAY) THEN p.project_id END) AS projects_with_no_media_last_7_days
    //     FROM tbl_project p
    //     JOIN tbl_user_project up 
    //         ON up.project_id = p.project_id
    //     JOIN tbl_agency a 
    //         ON a.agency_id = p.project_department_id
    //     JOIN tbl_agency b 
    //         ON b.agency_id = p.executing_agency_id
    //     LEFT JOIN tbl_project_photo pp 
    //         ON pp.project_id = p.project_id 
    //        AND pp.is_deleted = 0
    //     WHERE 
    //         up.user_id = $user_id
    //         AND up.allowed_status = 1

    //     GROUP BY 
    //         b.agency_id, b.agency_name
    //     ORDER BY 
    //         b.agency_name
    // ";

    //     return $this->db->query($sql, [$user_id])->result();
    // }
    public function getProjectsByAgency($user_id, $agency_id1,$district_id = '', $department_id = '', $agency_id = '', $project_id = '' )
    {
        $filterSql = $this->_buildFilterSql($district_id, $department_id, $agency_id, $project_id);
        $sql = "
        SELECT 
            
            p.project_id,
            p.project_title,
            p.work_order_issued,
            p.physical_progress,
            b.agency_name AS department_name,
            a.agency_name AS agency_name,
            COUNT(pp.project_id) AS total_media,
            SUM(CASE 
                WHEN DATEDIFF(CURDATE(), pp.created_on) <= 7
                THEN 1 ELSE 0 
            END) AS media_0_8_days,
            SUM(CASE 
                WHEN DATEDIFF(CURDATE(), pp.created_on) > 7 
                 AND DATEDIFF(CURDATE(), pp.created_on) <= 15 
                THEN 1 ELSE 0 
            END) AS media_8_15_days,
            SUM(CASE 
                WHEN DATEDIFF(CURDATE(), pp.created_on) > 15 
                THEN 1 ELSE 0 
            END) AS media_15_plus_days,
             CASE 
        WHEN SUM(CASE WHEN DATEDIFF(CURDATE(), pp.created_on) <= 7 THEN 1 ELSE 0 END) > 0 
        THEN 'Yes' 
        ELSE 'No' 
        END AS media_uploaded_last_7_days

        FROM tbl_project p
        JOIN tbl_user_project up 
            ON up.project_id = p.project_id
        JOIN tbl_agency b 
            ON b.agency_id = p.project_department_id
        JOIN tbl_agency a 
            ON a.agency_id = p.executing_agency_id
        LEFT JOIN tbl_project_photo pp 
            ON pp.project_id = p.project_id 
           AND pp.is_deleted = 0

        WHERE 
            up.user_id = $user_id
            AND up.allowed_status = 1 and p.is_deleted =0 and p.project_status=1 and a.agency_status=1 and b.agency_status=1
            AND p.executing_agency_id = $agency_id1
            $filterSql

        GROUP BY 
            p.project_id
        ORDER BY 
            p.project_title
        ";

        return $this->db->query($sql, [$user_id, $agency_id1])->result();
    }


    public function getProjects($user_id, $district_id = '', $department_id = '', $agency_id = '', $project_id = '')
    {
        $filterSql = $this->_buildFilterSql($district_id, $department_id, $agency_id, $project_id);

        $sql = "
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
            join tbl_user_project up ON up.project_id=p.project_id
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
            WHERE up.user_id = {$user_id} AND up.allowed_status = 1 and p.is_deleted =0 and p.project_status=1 and a.agency_status=1 and b.agency_status=1
            $filterSql
            GROUP BY p.project_id
            ORDER BY  p.project_title
        ";

        return $this->db->query($sql, [$user_id])->result();
    }


    public function getProjectPhotoOverview($user_id,$district_id = '', $department_id = '', $agency_id = '', $project_id = '')
    {
        $filterSql = $this->_buildFilterSql($district_id, $department_id, $agency_id, $project_id);
        $sql = "
            SELECT 
        p.project_id,
        p.project_title,
        d.district_name,
        dep.agency_name AS department,
        ag.agency_name AS agency,

        -- Total photos
        IFNULL(web.uploadedByPMIS,0) + IFNULL(mobile.uploadedByMobile,0) + IFNULL(activity.uploadedInActivityTotal,0) AS total_photos,
        IFNULL(web.uploadedByPMIS,0) AS total_web_photos,
        IFNULL(mobile.uploadedByMobile,0) AS total_mobile_photos,
        IFNULL(activity.uploadedInActivityTotal,0) AS total_activity_photos,

        -- Latest photo per source
        (SELECT photo_name FROM tbl_project_photo 
         WHERE project_id = p.project_id AND is_deleted=0 
         ORDER BY created_on DESC LIMIT 1) AS latest_web_photo,

        (SELECT photo_name FROM tbl_project_photo 
         WHERE project_id = p.project_id AND photo_latitude != '' AND photo_longitude != '' AND is_deleted=0 
         ORDER BY created_on DESC LIMIT 1) AS latest_mobile_photo,

        (SELECT COALESCE(activity_image1, activity_image2, activity_image3, activity_image4, activity_image5)
         FROM tbl_project_task_activity 
         WHERE project_id=p.project_id AND activity_delete_status='no' 
         AND (activity_image1!='' OR activity_image2!='' OR activity_image3!='' OR activity_image4!='' OR activity_image5!='')
         ORDER BY created_on DESC LIMIT 1) AS latest_activity_photo,

             COALESCE(
        (SELECT photo_name 
         FROM tbl_project_photo 
         WHERE project_id = p.project_id AND is_deleted=0 
         ORDER BY created_on DESC LIMIT 1),
        (SELECT photo_name 
         FROM tbl_project_photo 
         WHERE project_id = p.project_id AND photo_latitude != '' AND photo_longitude != '' AND is_deleted=0 
         ORDER BY created_on DESC LIMIT 1),
        (SELECT COALESCE(activity_image1, activity_image2, activity_image3, activity_image4, activity_image5)
         FROM tbl_project_task_activity 
         WHERE project_id=p.project_id AND activity_delete_status='no' 
         AND (activity_image1!='' OR activity_image2!='' OR activity_image3!='' OR activity_image4!='' OR activity_image5!='')
         ORDER BY created_on DESC LIMIT 1)
    ) AS preview_photo

        FROM tbl_project p
        JOIN tbl_user_project up ON up.project_id = p.project_id
        JOIN tbl_agency ag ON ag.agency_id = p.executing_agency_id
        JOIN tbl_agency dep ON dep.agency_id = p.project_department_id
        JOIN tbl_districts d ON d.id = p.project_districts_id

        -- Web photos aggregation
        LEFT JOIN (
        SELECT project_id, COUNT(*) AS uploadedByPMIS
        FROM tbl_project_photo
        WHERE is_deleted=0 AND (photo_latitude='' OR photo_longitude='')
        GROUP BY project_id
        ) web ON web.project_id = p.project_id

        -- Mobile photos aggregation
        LEFT JOIN (
        SELECT project_id, COUNT(*) AS uploadedByMobile
        FROM tbl_project_photo
        WHERE is_deleted=0 AND photo_latitude!='' AND photo_longitude!=''
        GROUP BY project_id
        ) mobile ON mobile.project_id = p.project_id

        -- Activity photos aggregation
        LEFT JOIN (
        SELECT project_id,
               SUM(
                 (CASE WHEN activity_image1!='' AND activity_delete_status='no' THEN 1 ELSE 0 END) +
                 (CASE WHEN activity_image2!='' AND activity_delete_status='no' THEN 1 ELSE 0 END) +
                 (CASE WHEN activity_image3!='' AND activity_delete_status='no' THEN 1 ELSE 0 END) +
                 (CASE WHEN activity_image4!='' AND activity_delete_status='no' THEN 1 ELSE 0 END) +
                 (CASE WHEN activity_image5!='' AND activity_delete_status='no' THEN 1 ELSE 0 END)
               ) AS uploadedInActivityTotal
        FROM tbl_project_task_activity
        GROUP BY project_id
        ) activity ON activity.project_id = p.project_id

        WHERE up.user_id = $user_id and p.is_deleted =0 and p.project_status=1 and ag.agency_status=1 and dep.agency_status=1
        $filterSql 
        GROUP BY p.project_id  -- THIS ENSURES UNIQUE PROJECTS
        ORDER BY ag.agency_name, p.project_title
        ";

        return $this->db->query($sql, [$user_id])->result();
    }

    public function getAllMediaProjectWist($project_id )
    {
        
        $sql = "
            SELECT 
                p.project_id,
                p.project_title,
                'WEB' AS photo_source,
                ph.photo_name AS photo_file,
                ph.created_on AS uploaded_on
            FROM tbl_project_photo ph
            JOIN tbl_project p ON p.project_id = ph.project_id
            WHERE ph.is_deleted = 0
            AND (ph.photo_latitude = '' OR ph.photo_longitude = '')
            AND p.project_id = {$project_id}

            UNION ALL

            SELECT 
                p.project_id,
                p.project_title,
                'MOBILE' AS photo_source,
                ph.photo_name AS photo_file,
                ph.created_on AS uploaded_on
            FROM tbl_project_photo ph
            JOIN tbl_project p ON p.project_id = ph.project_id
            WHERE ph.is_deleted = 0
            AND ph.photo_latitude <> ''
            AND ph.photo_longitude <> ''
            AND p.project_id = {$project_id}

            UNION ALL

            SELECT 
                p.project_id,
                p.project_title,
                'ACTIVITY' AS photo_source,
                ta.activity_image1 AS photo_file,
                ta.created_on AS uploaded_on
            FROM tbl_project_task_activity ta
            JOIN tbl_project p ON p.project_id = ta.project_id
            WHERE ta.activity_delete_status = 'no'
            AND ta.activity_image1 <> ''
            AND p.project_id = {$project_id}

            UNION ALL

            SELECT 
                p.project_id,
                p.project_title,
                'ACTIVITY',
                ta.activity_image2,
                ta.created_on
            FROM tbl_project_task_activity ta
            JOIN tbl_project p ON p.project_id = ta.project_id
            WHERE ta.activity_delete_status = 'no'
            AND ta.activity_image2 <> ''
            AND p.project_id = {$project_id}

            UNION ALL

            SELECT 
                p.project_id,
                p.project_title,
                'ACTIVITY',
                ta.activity_image3,
                ta.created_on
            FROM tbl_project_task_activity ta
            JOIN tbl_project p ON p.project_id = ta.project_id
            WHERE ta.activity_delete_status = 'no'
            AND ta.activity_image3 <> ''
            AND p.project_id = {$project_id}

            UNION ALL

            SELECT 
                p.project_id,
                p.project_title,
                'ACTIVITY',
                ta.activity_image4,
                ta.created_on
            FROM tbl_project_task_activity ta
            JOIN tbl_project p ON p.project_id = ta.project_id
            WHERE ta.activity_delete_status = 'no'
            AND ta.activity_image4 <> ''
            AND p.project_id = {$project_id}

            UNION ALL

            SELECT 
                p.project_id,
                p.project_title,
                'ACTIVITY',
                ta.activity_image5,
                ta.created_on
            FROM tbl_project_task_activity ta
            JOIN tbl_project p ON p.project_id = ta.project_id
            WHERE ta.activity_delete_status = 'no'
            AND ta.activity_image5 <> ''
            AND p.project_id = {$project_id}

            ORDER BY uploaded_on DESC
            ";

        // Execute the query in CodeIgniter
        $result = $this->db->query($sql)->result();
    }
}
