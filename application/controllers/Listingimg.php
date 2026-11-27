<?php


defined('BASEPATH') oR exit('Not direct script access allowed');
class Listingimg extends CI_Controller{

	public function __construct(){
		parent:: __Construct();
		if(!$this->session->userdata('cv_user_id')){
			redirect('login');
		}
		$this->load->model('CustomMdl');
		isUserLoggedIn();
	}

	public function index(){
		$data=array();
		$this->load->view('ActivityListingView',$data);
	}


	public function activityImages(){
		$project_id = $this->uri->segment(3);
		$data['selected'] = $project_id;
		$data['projects'] = $this->CommonMdl->getResult('tbl_project','*', ['project_status' => 1]);
		if($project_id){
			$data['activities'] = [];
			$activities = $this->CommonMdl->getResult('tbl_task_activity_image_log','*', ['project_id' => $project_id]);
			foreach ($activities as $key => $activity) {
				$project = $this->CommonMdl->getRow('tbl_project','*', ['project_id' => $activity->project_id]);
				$task = $this->CommonMdl->getRow('tbl_project_task','*', ['project_task_id' => $activity->project_task_id]);
				//print_data($task);
				$act = $this->CommonMdl->getRow('tbl_project_task_activity','*', ['project_task_activity_id' => $activity->project_task_activity_id]);
				$activity->project_title = $project->project_title;
				$activity->task_title = $task->task_title;
				$activity->activity_title = $act->activity_title;
				array_push($data['activities'], $activity);
			}
			$ids = [];
			$activitiesIds = $this->CommonMdl->getResult('tbl_project_task_activity','*', ['project_id' => $project_id]);
			foreach ($activitiesIds as $key => $activitiesIds) {
				array_push($ids, $activitiesIds->project_task_activity_id);
			}
			$ids = '(' . implode(',', $ids) .')';
			$data['deletedImages'] = [];
			$sql = "SELECT * FROM `tbl_observation_history` WHERE `message` LIKE '%deleted Image%' AND project_task_activity_id IN ".$ids;
			$records = $this->CustomMdl->rawQuery($sql);
			foreach ($records as $key => $record) {
				$activity = $this->CommonMdl->getRow('tbl_project_task_activity','*', ['project_task_activity_id' => $record['project_task_activity_id']]);
				$project = $this->CommonMdl->getRow('tbl_project','*', ['project_id' => $activity->project_id]);
				$task = $this->CommonMdl->getRow('tbl_project_task','*', ['project_task_id' => $activity->project_task_id]);
				$activity->project_title = $project->project_title;
				$activity->task_title = $task->task_title;
				$activity->activity_title = $act->activity_title;
				$activity->message = $record['message'];
				$activity->created_on = $record['created_on'];
				array_push($data['deletedImages'], $activity);
			}
			

		}else{
			$data['activities'] = [];
			$activities = $this->CommonMdl->getResult('tbl_task_activity_image_log');
			foreach ($activities as $key => $activity) {
				$project = $this->CommonMdl->getRow('tbl_project','*', ['project_id' => $activity->project_id]);
				$task = $this->CommonMdl->getRow('tbl_project_task','*', ['project_task_id' => $activity->project_task_id]);
				//print_data($task);
				$act = $this->CommonMdl->getRow('tbl_project_task_activity','*', ['project_task_activity_id' => $activity->project_task_activity_id]);
				$activity->project_title = $project->project_title;
				$activity->task_title = $task->task_title;
				$activity->activity_title = $act->activity_title;
				array_push($data['activities'], $activity);
			}
		}
		$this->load->view('ActivityImageView',$data);
		


	}

}

?>