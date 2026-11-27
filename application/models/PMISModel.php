<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class PMISModel extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function getDistrict($user_id)
    {
        $this->db->distinct();
        $this->db->select('d.id as district_id,d.district_name');
        $this->db->from('tbl_districts d');
        $this->db->join('tbl_project p', 'p.project_districts_id=d.id');
        $this->db->join('tbl_user_project up', 'up.project_id=p.project_id');
        $this->db->where('up.user_id=', $user_id);
        $this->db->where('up.allowed_status=', '1');
        $this->db->where('p.is_deleted', '0');
        $this->db->where('p.project_status', '1');
        $this->db->order_by('d.district_name ', 'DESC');
        $district = $this->db->get();
        return  $district->result();
    }

    public function getDepartment($user_id, $district_id = '')
    {
        $this->db->distinct();
        $this->db->select('a.agency_id as department_id, a.agency_name as department');
        $this->db->from('tbl_agency a');
        $this->db->join('tbl_project p', 'p.project_department_id=a.agency_id');
        $this->db->join('tbl_user_project up', 'up.project_id=p.project_id');
        // if(!empty($district_id)){
        //      $this->db->where("FIND_IN_SET('$district_id', p.project_districts_id) !=", 0, FALSE);
        // }
        if (!empty($district_id)) {
            $districts = is_array($district_id) ? $district_id : array($district_id);
            $this->db->group_start();
            foreach ($districts as $id) {
                $this->db->or_where("FIND_IN_SET('$id', p.project_districts_id) !=", 0);
            }
            $this->db->group_end();
        }
        $this->db->where('up.user_id=', $user_id);
        $this->db->where('up.allowed_status=', '1');
        $this->db->where('p.is_deleted', '0');
        $this->db->where('p.project_status', '1');
        $this->db->order_by('department', 'ASC');
        $department = $this->db->get();
        return $department->result();
    }
    public function getAgency($user_id, $district_id = '', $department_id = '')
    {
        $this->db->distinct();
        $this->db->select('a.agency_id, a.agency_name as agency');
        $this->db->from('tbl_agency a');
        $this->db->join('tbl_project p', 'p.executing_agency_id=a.agency_id');
        $this->db->join('tbl_user_project up ', 'up.project_id=p.project_id');
        if (!empty($district_id)) {
            $districts = is_array($district_id) ? $district_id : array($district_id);
            $this->db->group_start();
            foreach ($districts as $id) {
                $this->db->or_where("FIND_IN_SET('$id', p.project_districts_id) !=", 0);
            }
            $this->db->group_end();
        }
        if (!empty($department_id)) {
            $dept_array = is_array($department_id) ? $department_id : array($department_id);
            $this->db->where_in('p.project_department_id', $dept_array);
        }
        $this->db->where('up.user_id=', $user_id);
        $this->db->where('up.allowed_status=', '1');
        $this->db->where('p.is_deleted', '0');
        $this->db->where('p.project_status', '1');
        $this->db->order_by('agency', 'ASC');
        $agency = $this->db->get();
        return $agency->result();
    }

    // public function getProjects($user_id, $district_id = '', $department_id = '', $agency_id = '')
    // {

    //     $this->db->distinct();
    //     $this->db->select('p.project_id,p.project_title');
    //     $this->db->from('tbl_project p');
    //     $this->db->join('tbl_agency a', 'a.agency_id=p.executing_agency_id');
    //     $this->db->join('tbl_agency b', 'b.agency_id=p.project_department_id');
    //     $this->db->join('tbl_user_project up ', 'up.project_id=p.project_id');
    //      if (!empty($district_id)) {
    //         $districts = is_array($district_id) ? $district_id : array($district_id);
    //         $this->db->group_start();
    //         foreach ($districts as $id) {
    //             $this->db->or_where("FIND_IN_SET('$id', p.project_districts_id) !=", 0);
    //         }
    //         $this->db->group_end();
    //     }
    //     if (!empty($department_id)) {
    //         $dept_array = is_array($department_id) ? $department_id : array($department_id);
    //         $this->db->where_in('p.project_department_id', $dept_array);
    //     }
    //     if (!empty($agency_id)) {
    //         $agency_array = is_array($agency_id) ? $agency_id : array($agency_id);
    //         $this->db->where_in('p.executing_agency_id=', $agency_array);
    //     }

    //     $this->db->where('up.user_id', $user_id);
    //     $this->db->where('up.allowed_status', '1');
    //     $this->db->order_by('p.project_title', 'ASC');
    //     $project = $this->db->get();
    //     return $project->result();
    // }
    public function getProjects($user_id, $district_id = '', $department_id = '', $agency_id = '')
    {
        $this->db->distinct();
        $this->db->select('p.project_id, p.project_title');
        $this->db->from('tbl_project p');
        $this->db->join('tbl_agency a', 'a.agency_id=p.executing_agency_id');
        $this->db->join('tbl_agency b', 'b.agency_id=p.project_department_id');
        $this->db->join('tbl_user_project up', 'up.project_id=p.project_id');

        if (!empty($district_id)) {
            $districts = is_array($district_id) ? $district_id : array($district_id);
            $this->db->group_start();
            foreach ($districts as $id) {
                $this->db->or_where("FIND_IN_SET('$id', p.project_districts_id) !=", 0);
            }
            $this->db->group_end();
        }
        if (!empty($department_id)) {
            $dept_array = is_array($department_id) ? $department_id : array($department_id);
            $this->db->where_in('p.project_department_id', $dept_array);
        }
        if (!empty($agency_id)) {
            $agency_array = is_array($agency_id) ? $agency_id : array($agency_id);
            $this->db->where_in('p.executing_agency_id', $agency_array);
        }
        $this->db->where('up.user_id', $user_id);
        $this->db->where('up.allowed_status', '1');
        $this->db->where('p.is_deleted', '0');
        $this->db->where('p.project_status', '1');

        $this->db->order_by('p.project_title', 'ASC');

        $project = $this->db->get();
        return $project->result();
    }


    public function getUser($user_id)
    {

        //sub query
        $this->db->select('project_id');
        $this->db->from('tbl_user_project');
        $this->db->where('user_id', $user_id);
        $this->db->where('allowed_status=', 1);
        $subquery = $this->db->get_compiled_select();
        $this->db->select();
        $this->db->distinct();
        $this->db->select('u.user_id,u.user_full_name, u.user_designation,u.user_mobile,a.agency_name,p.project_title');
        $this->db->from('tbl_user u');
        $this->db->join('tbl_user_project up', 'up.user_id=u.user_id');
        $this->db->join('tbl_project p', 'p.project_id=up.project_id');
        $this->db->join('tbl_agency a', 'a.agency_id=p.executing_agency_id');
        $this->db->where_in("up.project_id($subquery)", NULL, false);
        $this->db->where('up.allowed_status=', '1');
        $this->db->group_by('u.user_id');
        $this->db->order_by('u.user_full_name');
        $user = $this->db->get();
        return $user->result();
    }

    public function inspectionOfficer($user_id, $agency_id = '')
    {

        $this->db->distinct();
        $this->db->select('ia.officer_id, u.user_full_name, u.user_designation, u.user_mobile,a.agency_name as agency_name');
        $this->db->from('tbl_project_inspection_allotments ia');
        $this->db->join('tbl_user u', " u.user_id = ia.officer_id and u.user_delete_status= 'no'");
        $this->db->join('tbl_agency a', 'a.agency_id = u.agency_id');

        $this->db->join('tbl_user_project up', 'up.project_id = ia.project_id');
        if (!empty($agency_id)) {
            $this->db->where('a.agency_id =', $agency_id);
        }

        // 4. Apply the user dependency filter
        $this->db->where('up.user_id', (int)$user_id);
        $this->db->where('up.allowed_status', 1);
        $officer = $this->db->get();
        return $officer->result();
    }
    public function getCategory($user_id)
    {
        $sql = "SELECT pc.project_category_id, pc.category_name
            FROM tbl_project_category pc
            JOIN tbl_project p ON pc.project_category_id = p.project_category_id
            JOIN tbl_user_project up ON up.project_id = p.project_id
            WHERE p.project_status = 1
            AND p.is_deleted = 0
            AND up.allowed_status = 1
            AND up.user_id = ?
            GROUP BY pc.project_category_id, pc.category_name";

        $query = $this->db->query($sql, array($user_id));

        return $query->result();
    }
}
