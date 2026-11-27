<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Updatetabledata extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }
        isUserLoggedIn();

        $this->load->model('commonMdl');
    }


   public function tbl_project() {

    // Projects fetch karein
    $projects = $this->CommonMdl->getResult('tbl_project', $clms = '*', '', array('col_name' => 'project_id', 'order' => 'desc'));

    // Updated data store karne ke liye empty array
    $update_data = array();

    // Array check karein aur loop chalayein
    if (!empty($projects)) {
        foreach ($projects as $project) {

        $i=1;

            // Single item ($project) object hai ya array, uske hisaab se values access karein:
            // (Aapke getResult() ke return type ke anusar: agar object hai toh -> use karein, agar array hai toh ['column_name'])
            
            $project_id = is_object($project) ? $project->project_id : $project['project_id'];
            $current_title = 'project title ' . $i;
            $current_title_hi = 'project title Hindi' . $i;
            $current_details = 'project Details ' . $i;

            // Array me updated dynamic values set karein
            $update_data[] = array(
                'project_id'       => $project_id,
                'project_title'    => $current_title ,
                'project_title_hi' => $current_title_hi,
                'project_details'  => $current_details,
                'land_description'  => '',
            );

             $i++;
        }

        // Single query me loop ka poora data batch update karein
        if (!empty($update_data)) {
            $affected_rows = $this->db->update_batch('tbl_project', $update_data, 'project_id');
            echo $affected_rows . " records successfully update ho gaye.";
        }
    } else {
        echo "Koi record nahi mila.";
    }
}
   public function tbl_districts() {
    // Districts fetch karein
    $districts = $this->CommonMdl->getResult('tbl_districts', $clms = '*', '', '');

    // Updated data store karne ke liye empty array
    $update_data = array();

    // Array check karein aur loop chalayein
    if (!empty($districts)) {

        // Counter ko loop ke bahar initialize karein
        $i = 1;

        foreach ($districts as $district) {

            // Primary Key (id) access karein
            $district_id = is_object($district) ? $district->id : $district['id'];

            // Dynamic district name banayein (e.g., "district 1", "district 2")
            $district_name = 'district ' . $i;

            // Batch update ke liye array prepare karein
            $update_data[] = array(
                'id'            => $district_id,
                'district_name' => $district_name
            );

            $i++; // Counter increment
        }

        // Single query me batch update karein
        if (!empty($update_data)) {
            $affected_rows = $this->db->update_batch('tbl_districts', $update_data, 'id');
            echo $affected_rows . " districts successfully update ho gaye.";
        }
    } else {
        echo "Koi record nahi mila.";
    }
}
   public function tbl_user() {
    // Districts fetch karein
    $user = $this->CommonMdl->getResult('tbl_user', $clms = '*', '', '');

    // Updated data store karne ke liye empty array
    $update_data = array();

    // Array check karein aur loop chalayein
    if (!empty($user)) {

        // Counter ko loop ke bahar initialize karein
        $i = 1;

        foreach ($user as $user) {

            // Primary Key (id) access karein
            $user_id = is_object($user) ? $user->user_id : $user['user_id'];

            $user_full_name = 'user_full_name ' . $i;
            $user_name = 'user_name_'.$i;
            $user_email = 'user_email'.$i.'@gmail.com';

            // Batch update ke liye array prepare karein
            $update_data[] = array(
                'user_id'            => $user_id,
                'user_full_name' => $user_full_name,
                'user_name' => $user_name,
                'user_email' => $user_email,
                'user_mobile' => '',
            );

            $i++; // Counter increment
        }

        // Single query me batch update karein
        if (!empty($update_data)) {
            $affected_rows = $this->db->update_batch('tbl_user', $update_data, 'user_id');
            echo $affected_rows . " user successfully update ho gaye.";
        }
    } else {
        echo "Koi record nahi mila.";
    }
}


    

}
