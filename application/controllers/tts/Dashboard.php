<?php

defined('BASEPATH') or exit('Not direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__Construct();
        if (!$this->session->userdata('cv_user_id')) {
            redirect('tts/login');
        }
        $this->load->model('CustomMdl');
    }

    public function index()
    {
        $data['userDetail'] = $this->CommonMdl->getRow('tbl_user', '*', array('user_id' => $this->session->userdata('cv_user_id')));

        if ($this->session->userdata('cv_tts_role_id') == 0 || $this->session->userdata('cv_tts_role_id') == 1) {

            // Total Projects count
            $data['projects'] = $this->CustomMdl->getTTSProjectTasksCount($created_by = 0, $project_type = '');
            $data['ttsprojects'] = $this->CustomMdl->getTTSProjectTasksCount($created_by = 0, $project_type = 'tts');
            $data['cvprojects'] = $this->CustomMdl->getTTSProjectTasksCount($created_by = 0, $project_type = 'cv');
            // Total TTS Tasks count
            $data['tts_tasks'] = $this->CustomMdl->getTTSTasksCount($created_by = 0);
            $data['tts_tasks_created'] = $this->CustomMdl->getTTSTasksCountType($this->session->userdata('cv_user_id'), 1);

            $data['tts_tasks_assigned'] = $this->CustomMdl->getTTSTasksCountType($this->session->userdata('cv_user_id'), 2);

        } else {

            // Total Projects count
            $data['projects'] = $this->CustomMdl->getTTSProjectTasksCount($created_by = $this->session->userdata('cv_user_id'), $project_type = '');
            $data['ttsprojects'] = $this->CustomMdl->getTTSProjectTasksCount($created_by = $this->session->userdata('cv_user_id'), $project_type = 'tts');
            //   echo $this->db->last_query();
            //     die;
            $data['cvprojects'] = $this->CustomMdl->getTTSProjectTasksCount($created_by = $this->session->userdata('cv_user_id'), $project_type = 'cv');
            $data['tts_tasks_created'] = $this->CustomMdl->getTTSTasksCountType($this->session->userdata('cv_user_id'), 1);

            $data['tts_tasks_assigned'] = $this->CustomMdl->getTTSTasksCountType($this->session->userdata('cv_user_id'), 2);
            // echo $this->db->last_query();
            // die;
            // Total TTS Tasks count
            $data['tts_tasks'] = $this->CustomMdl->getTTSTasksCount($created_by = $this->session->userdata('cv_user_id'));

        }

        //# USERS WISE GRAPH DATA

        // All Assigned TTS tasks users
        if ($this->session->userdata('cv_tts_role_id') == 1 || $this->session->userdata('cv_tts_role_id') == 0) {
            $created_by = 0;
        } else {
            $created_by = $this->session->userdata('cv_user_id');
        }
        $tts_tasks_users = $this->CustomMdl->getTTSTaskUsers($created_by);

        // Store all assigned task users names for graph

        if (count($tts_tasks_users) > 0) {
            $tts_tasks_users1 = array();
            $tts_tasks_users_name = array();
            $tts_tasks_users_id = array();
            foreach ($tts_tasks_users as $key => $value) {
                $tts_tasks_users_name[] = $value['user_full_name'];
                $tts_tasks_users_id[] = $value['user_id'];
            }

            $tts_tasks_users1['categories'] = $tts_tasks_users_name;
            $tts_tasks_users1['users_id'] = $tts_tasks_users_id;

            $data['tts_tasks_users'] = json_encode($tts_tasks_users1);

            // print_data($data['tts_tasks_users']);
            // Store all users name tasks status for graph

            $series = array();
            $complete = array();
            $ongoing = array();
            $delayed = array();
            $baseurl = base_url('tts/dashboard/usersalltaskslisting?');

            foreach ($tts_tasks_users as $key => $value) {

                $ongoing[] = $this->CommonMdl->fetchNumRows(
                    'tbl_tts_task',
                    array('tts_task_delete_status' => 'no', 'tts_task_status_id' => 1, 'tts_task_assigned_to' => $value['user_id'])
                );

                $delayed[] = $this->CommonMdl->fetchNumRows(
                    'tbl_tts_task',
                    array('tts_task_delete_status' => 'no', 'tts_task_status_id' => 2, 'tts_task_assigned_to' => $value['user_id'])
                );
                $complete[] = $this->CommonMdl->fetchNumRows(
                    'tbl_tts_task',
                    array('tts_task_delete_status' => 'no', 'tts_task_status_id' => 3, 'tts_task_assigned_to' => $value['user_id'])
                );

            }

            $series[] = array(
                "name" => 'Ongoing',
                "data" => $ongoing,
                "color" => '#8eb15a',
                "url" => $baseurl,
                "datatype" => 1,
            );
            $series[] = array(
                "name" => 'Delayed',
                "data" => $delayed,
                "color" => '#fa6f57',
                "url" => $baseurl,
                "datatype" => 2,
            );
            $series[] = array(
                "name" => 'Completed',
                "data" => $complete,
                "color" => '#546de4',
                "url" => $baseurl,
                "datatype" => 3,
            );

            $data['user_series'] = json_encode($series);

        }

        //# PROJECT WISE GRAPH DATA

        // All Assigned TTS tasks projects
        if ($this->session->userdata('cv_tts_role_id') == 1 || $this->session->userdata('cv_tts_role_id') == 0) {
            $created_by = 0;
        } else {
            $created_by = $this->session->userdata('cv_user_id');
        }

        $tts_tasks_projects = $this->CustomMdl->getTTSTaskProjects($created_by);
        //print_data($tts_tasks_projects);

        if (count($tts_tasks_projects) > 0) {
            // Store all TTS task project names for graph
            $tts_tasks_projects1 = array();
            $tts_tasks_project_title = array();
            $tts_tasks_project_id = array();

            foreach ($tts_tasks_projects as $key => $value) {
                $tts_tasks_project_title[] = $value['project_title'];
                $tts_tasks_project_id[] = $value['project_id'];
            }

            $tts_tasks_projects1['categories'] = $tts_tasks_project_title;
            $tts_tasks_projects1['project_id'] = $tts_tasks_project_id;

            $data['tts_tasks_projects'] = json_encode($tts_tasks_projects1);

            // Store all project name for for graph
            $series1 = array();
            $complete = array();
            $ongoing = array();
            $delayed = array();
            $baseurl = base_url('tts/dashboard/projectsalltaskslisting?');

            foreach ($tts_tasks_projects as $key => $value) {
                $ongoing[] =  $this->CustomMdl->getProjectWiseTTSTasksCount($created_by,1,$value['project_id']);

                $delayed[] = $this->CustomMdl->getProjectWiseTTSTasksCount($created_by,2,$value['project_id']);

                $complete[] = $this->CustomMdl->getProjectWiseTTSTasksCount($created_by,3,$value['project_id']);
            }

            $series1[] = array(
                "name" => 'Ongoing',
                "data" => $ongoing,
                "color" => '#8eb15a',
                "url" => $baseurl,
                "datatype" => 1,
            );
            $series1[] = array(
                "name" => 'Delayed',
                "data" => $delayed,
                "color" => '#fa6f57',
                "url" => $baseurl,
                "datatype" => 2,
            );
            $series1[] = array(
                "name" => 'Completed',
                "data" => $complete,
                "color" => '#546de4',
                "url" => $baseurl,
                "datatype" => 3,
            );

            // print_data($tts_tasks_projects);

            $data['project_series'] = json_encode($series1);

        }

        $this->load->view('tts/DashboardView', $data);
    }

    // User Wise Task data from graph
    public function usersAllTasksListing()
    {

        if (!empty($_GET['tts_task_status_id']) && !empty($_GET['agency_id'])) {
            
            // print_data($_GET);

            $whr = array('tts_task_delete_status' => 'no', 'tts_task_status_id' => $_GET['tts_task_status_id'], 'agency_id' => $_GET['agency_id']);

            // if ($this->session->userdata('cv_tts_role_id') == 1 || $this->session->userdata('cv_tts_role_id') == 0) {
            //     $created_by = 0;
            // } else {
            //     $whr['created_by'] = $this->session->userdata('cv_user_id');
            // }



            $data['tasks'] = $this->CommonMdl->getResult('tbl_tts_task', $clms = '*', $whr, array('col_name' => 'tts_task_id', 'order' => 'desc'));

            // $data['tasks'] = $this->CustomMdl->projectsAllTasksListing($created_by, $_GET['tts_task_status_id'], 0);

            $data['page_title'] = 'Partner Wise Ticket List';
            // print_data($data['tasks']);

            if ($data['tasks']) {
                foreach ($data['tasks'] as $key => $value) {

                    $project = $this->CommonMdl->getRow('tbl_project', 'project_id,project_title', array('project_id' => $value->project_id));
                    $data['tasks'][$key]->project_id = $project->project_title;

                    // $category = $this->CommonMdl->getRow('tbl_tts_task_category', 'tts_category_title', array('tts_category_id' => $value->tts_category_id));
                    // $data['tasks'][$key]->tts_category_title = $category->tts_category_title;

                    if($value->agency_id != null){

                    $agency =  $this->CommonMdl->getRow('tbl_agency','agency_name',array('agency_id'=>$value->agency_id));
                     $data['tasks'][$key]->agency_name = $agency->agency_name;

                    }else{
                        $data['tasks'][$key]->agency_name = '-';
                    }
                    $user = $this->CommonMdl->getRow('tbl_user', 'user_full_name', array('user_id' => $value->tts_task_assigned_to));
                    $data['tasks'][$key]->tts_task_assigned_to = $user->user_full_name;

                    $priority = $this->CommonMdl->getRow('tbl_tts_task_priority', 'tts_task_priority_title', array('tts_task_priority_id' => $value->tts_task_priority_id));
                    $data['tasks'][$key]->tts_task_priority_id = $priority->tts_task_priority_title;

                    $tts_task_status = $this->CommonMdl->getRow('tbl_tts_task_status', 'tts_task_status_title', array('tts_task_status_id' => $value->tts_task_status_id));
                    $data['tasks'][$key]->tts_task_status_title = $tts_task_status->tts_task_status_title;

                }
            }

            $this->load->view('tts/TaskListingView', $data);

        } else {
            redirect('tts/dashboard');
        }
    }

    // Project wise task data from graph
    public function projectsAllTasksListing()
    {

        

        if (!empty($_GET['tts_task_status_id']) && !empty($_GET['project_id'])) {
            
            // print_data($_GET);

        // $whr =   array('tts_task_delete_status' => 'no', 'tts_task_status_id' => $_GET['tts_task_status_id'], 'project_id' => $_GET['project_id']);
            
        if ($this->session->userdata('cv_tts_role_id') == 1 || $this->session->userdata('cv_tts_role_id') == 0) {
            $created_by = 0;

        } else {
            // $created_by = $this->session->userdata('cv_user_id');

            $created_by = $this->session->userdata('cv_user_id');
            // $whr['created_by'] = $this->session->userdata('cv_user_id');
            

        }

    

            $data['tasks'] = $this->CustomMdl->projectsAllTasksListing($created_by, $_GET['tts_task_status_id'], $_GET['project_id']);
            
            // echo $this->db->last_query();
            // die;

            $data['page_title'] = 'Suvidha Centre Wise Ticket List';

            if ($data['tasks']) {
                foreach ($data['tasks'] as $key => $value) {

                    $project = $this->CommonMdl->getRow('tbl_project', 'project_id,project_title', array('project_id' => $value->project_id));
                    $data['tasks'][$key]->project_id = $project->project_title;

                    // $category = $this->CommonMdl->getRow('tbl_tts_task_category', 'tts_category_title', array('tts_category_id' => $value->tts_category_id));
                    // $data['tasks'][$key]->tts_category_title = $category->tts_category_title;

                            if($value->agency_id != null){

                    $agency =  $this->CommonMdl->getRow('tbl_agency','agency_name',array('agency_id'=>$value->agency_id));
                     $data['tasks'][$key]->agency_name = $agency->agency_name;

                    }else{
                        $data['tasks'][$key]->agency_name = '-';
                    }

                     if (empty( $agency)) {
                         $data['tasks'][$key]->agency_name = '-';
                     }

                    $user = $this->CommonMdl->getRow('tbl_user', 'user_full_name', array('user_id' => $value->tts_task_assigned_to));
                    $data['tasks'][$key]->tts_task_assigned_to = $user->user_full_name;

                    $priority = $this->CommonMdl->getRow('tbl_tts_task_priority', 'tts_task_priority_title', array('tts_task_priority_id' => $value->tts_task_priority_id));
                    $data['tasks'][$key]->tts_task_priority_id = $priority->tts_task_priority_title;

                    $tts_task_status = $this->CommonMdl->getRow('tbl_tts_task_status', 'tts_task_status_title', array('tts_task_status_id' => $value->tts_task_status_id));
                    $data['tasks'][$key]->tts_task_status_title = $tts_task_status->tts_task_status_title;

                }
            }
            $this->load->view('tts/TaskListingView', $data);

        } else {
            redirect('tts/dashboard');
        }
    }

    // Project wise task status data in dashboard project count
    public function projectListing()
    {

        if (isset($_GET['project-type']) && !empty($_GET['project-type'])) {
            $project_type = $_GET['project-type'];
        } else {
            $project_type = '';
        }

        if ($this->session->userdata('cv_tts_role_id') == 0 || $this->session->userdata('cv_tts_role_id') == 1) {

            $created_by = 0;

        } else {

            $created_by = $this->session->userdata('cv_user_id');

        }

        // && $_GET['project-type'] == 'cv' ||  $_GET['project-type'] == 'tts';

        // print_data($_GET);
        // $data['projects'] = $this->CommonMdl->getResult('tbl_project', 'project_id,project_title,project_type', $whr, array('col_name' => 'project_id', 'order' => 'desc'));

        $data['projects'] = $this->CustomMdl->getTTSProjectTasks($created_by, $project_type);

        // echo $this->db->last_query();
        // die;

        // print_data($data['projects']);

        if ($this->session->userdata('cv_tts_role_id') == 0 || $this->session->userdata('cv_tts_role_id') == 1) {
            $created_by = 0;
        } else {
            $created_by = $this->session->userdata('cv_user_id');
        }


        if ($data['projects']) {
            foreach ($data['projects'] as $key => $value) {

                // Total TTS Tasks count

                $data['projects'][$key]->tts_tasks_count = $this->CustomMdl->getProjectWiseTTSTasksCount($created_by,0,$value->project_id);
                // echo $this->db->last_query();
                // die;

                // Total Completed TTS Task count
                $data['projects'][$key]->tts_tasks_completed_count = $this->CustomMdl->getProjectWiseTTSTasksCount($created_by,3,$value->project_id);

                // echo $this->db->last_query();
                // die;

                // Total Delayed TTS Task count

                $data['projects'][$key]->tts_tasks_delayed_count = $this->CustomMdl->getProjectWiseTTSTasksCount($created_by,2,$value->project_id);

                // Total Ongoing TTS Task count
                $data['projects'][$key]->tts_tasks_ongoing_count = $this->CustomMdl->getProjectWiseTTSTasksCount($created_by,1,$value->project_id);

            }
        }
        // print_data($data);
        $this->load->view('tts/ProjectTaskListingView', $data);

        // }else{
        //     redirect('tts/dashboard');
        // }

    }

    // Project wise all task status data in dashboard project count
    public function allProjectTaskStatus()
    {

        if (isset($_GET['project_id']) && !empty($_GET['project_id'])) {

            if ($this->session->userdata('cv_tts_role_id') == 0 || $this->session->userdata('cv_tts_role_id') == 1) {
                $created_by = 0;
            } else {
                $created_by = $this->session->userdata('cv_user_id');
            }

            $data['tasks'] = $this->CustomMdl->getTTSTasks($created_by,$_GET['project_id']);
            ;

           
            // print_data($data['projects']);

            if (count($data['tasks']) > 0) {
                foreach ($data['tasks'] as $key => $value) {

                    $project = $this->CommonMdl->getRow('tbl_project', 'project_id,project_title', array('project_id' => $value->project_id));
                    $data['tasks'][$key]->project_title = $project->project_title;

                    $category = $this->CommonMdl->getRow('tbl_tts_task_category', 'tts_category_title', array('tts_category_id' => $value->tts_category_id));
                    $data['tasks'][$key]->tts_category_title = $category->tts_category_title;

                    $tts_task_status = $this->CommonMdl->getRow('tbl_tts_task_status', 'tts_task_status_title', array('tts_task_status_id' => $value->tts_task_status_id));
                    $data['tasks'][$key]->tts_task_status_title = $tts_task_status->tts_task_status_title;

                }

                // print_data($data);
                $this->load->view('tts/AllProjectTaskStatusView', $data);
            }
            // print_data($data);

        } else {

            redirect('tts/dashboard');

        }

    }

        public function ttsTasksListAssigned()
    { 
        $data['title'] = "Assigned Ticket List";
        $data['tts_tasks_assigned'] = $this->CustomMdl->getTTSTasksListType($this->session->userdata('cv_user_id'), 2);
        //print_data($data['tts_tasks_assigned']);
        foreach ($data['tts_tasks_assigned'] as $key => $value) {
            $project = $this->CommonMdl->getRow('tbl_project','project_id,project_title',array('project_id'=>$value->project_id));
            $data['tts_tasks_assigned'][$key]->project_title = $project->project_title;
            if($data['tts_tasks_assigned'][$key]->project_track_id != null && $data['tts_tasks_assigned'][$key]->project_track_id != 0){
            $track = $this->CommonMdl->getRow('tbl_project_track','project_track_title',array('project_track_id'=>$value->project_track_id));
            $data['tts_tasks_assigned'][$key]->project_track_title = $track->project_track_title;
            }

            if($data['tts_tasks_assigned'][$key]->project_task_id != null && $data['tts_tasks_assigned'][$key]->project_task_id != 0){
            $taskdata = $this->CommonMdl->getRow('tbl_project_task','task_title',array('project_task_id'=>$value->project_task_id));
            $data['tts_tasks_assigned'][$key]->project_task_title = $taskdata->task_title;
            }

            // $category = $this->CommonMdl->getRow('tbl_tts_task_category','tts_category_title',array('tts_category_id'=>$value->tts_category_id));
            // $data['tts_tasks_assigned'][$key]->tts_category_title = $category->tts_category_title;

            $user = $this->CommonMdl->getRow('tbl_user','user_full_name',array('user_id'=>$value->tts_task_assigned_to));
            $data['tts_tasks_assigned'][$key]->tts_task_assigned_to = $user->user_full_name;

            $assignedByUser =   $this->CommonMdl->getRow('tbl_user','user_full_name',array('user_id'=>$value->created_by));
            $data['tts_tasks_assigned'][$key]->tts_task_assigned_by = $assignedByUser->user_full_name;

            $priority = $this->CommonMdl->getRow('tbl_tts_task_priority','tts_task_priority_title',array('tts_task_priority_id'=>$value->tts_task_priority_id));
            $data['tts_tasks_assigned'][$key]->tts_task_priority_title = $priority->tts_task_priority_title;

            $tts_task_status =  $this->CommonMdl->getRow('tbl_tts_task_status','tts_task_status_title',array('tts_task_status_id'=>$value->tts_task_status_id));
            $data['tts_tasks_assigned'][$key]->tts_task_status_title = $tts_task_status->tts_task_status_title;        
        }
        $this->load->view('tts/TaskViewAssigned',$data);
    }

    public function ttsTasksListCreated()
    { 
        $data['title'] = "Created Ticket List";
        $data['tts_tasks_assigned'] = $this->CustomMdl->getTTSTasksListType($this->session->userdata('cv_user_id'), 1);
        // print_data($data['tts_tasks_assigned']);
        foreach ($data['tts_tasks_assigned'] as $key => $value) {
           
            $project = $this->CommonMdl->getRow('tbl_project','project_id,project_title',array('project_id'=>$value->project_id));
            if(!empty($project)){
            $data['tts_tasks_assigned'][$key]->project_title = $project->project_title;
            }else{
                $data['tts_tasks_assigned'][$key]->project_title ='';
            }

            if($data['tts_tasks_assigned'][$key]->project_track_id != null && $data['tts_tasks_assigned'][$key]->project_track_id != 0){
            $track = $this->CommonMdl->getRow('tbl_project_track','project_track_title',array('project_track_id'=>$value->project_track_id));
            $data['tts_tasks_assigned'][$key]->project_track_title = $track->project_track_title;
            }

            if($data['tts_tasks_assigned'][$key]->project_task_id != null && $data['tts_tasks_assigned'][$key]->project_task_id != 0){
            $taskdata = $this->CommonMdl->getRow('tbl_project_task','task_title',array('project_task_id'=>$value->project_task_id));
            if(!empty($taskdata)){
            $data['tts_tasks_assigned'][$key]->project_task_title = $taskdata->task_title;
            }
            }

            // $category = $this->CommonMdl->getRow('tbl_tts_task_category','tts_category_title',array('tts_category_id'=>$value->tts_category_id));
            // $data['tts_tasks_assigned'][$key]->tts_category_title = $category->tts_category_title;

            $user = $this->CommonMdl->getRow('tbl_user','user_full_name',array('user_id'=>$value->tts_task_assigned_to));
            $data['tts_tasks_assigned'][$key]->tts_task_assigned_to = $user->user_full_name;

            $assignedByUser =   $this->CommonMdl->getRow('tbl_user','user_full_name',array('user_id'=>$value->created_by));
            $data['tts_tasks_assigned'][$key]->tts_task_assigned_by = $assignedByUser->user_full_name;

            $priority = $this->CommonMdl->getRow('tbl_tts_task_priority','tts_task_priority_title',array('tts_task_priority_id'=>$value->tts_task_priority_id));
            $data['tts_tasks_assigned'][$key]->tts_task_priority_title = $priority->tts_task_priority_title;

            $tts_task_status =  $this->CommonMdl->getRow('tbl_tts_task_status','tts_task_status_title',array('tts_task_status_id'=>$value->tts_task_status_id));
            $data['tts_tasks_assigned'][$key]->tts_task_status_title = $tts_task_status->tts_task_status_title;        
        }
        $this->load->view('tts/TaskViewAssigned',$data);
    }

}
