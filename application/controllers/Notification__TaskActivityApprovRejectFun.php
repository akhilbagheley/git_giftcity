<?php

defined('BASEPATH') oR exit('Not direct script access allowed');



class  Notification extends CI_Controller{

  public function __construct(){
    parent:: __Construct();
    if(!$this->session->userdata('cv_user_id')){
		redirect('login');
    }
	$this->load->model('CustomMdl');
  }


	public function index(){
		// echo "sss"; die;
		$data['notifications'] = $this->CustomMdl->user_notification($this->session->userdata('cv_user_id'),'');
		foreach ($data['notifications'] as $key => $notifications) {
			$userDetail = $this->CommonMdl->getRow('tbl_user', 'user_full_name,user_designation', array('user_id' =>$notifications->created_by));
			if($notifications->project_id != null || $notifications->project_id != '' ){
			$projectDetail = $this->CommonMdl->getRow('tbl_project', 'project_title', array('project_id' =>$notifications->project_id));
				$data['notifications'][$key]->project_title = $projectDetail->project_title;
			}
			$data['notifications'][$key]->user_name = $userDetail->user_full_name;
			$data['notifications'][$key]->user_designation = $userDetail->user_designation;
			@$id = decrypt(end(explode('/', $notifications->notification_url)));
            if(@$id!='' && $notifications->notification_for=='Activity'){
            	$activityDetail = $this->CommonMdl->getRow('tbl_project_task_activity', 'activity_title', array('project_task_activity_id' =>@$id));
				$data['notifications'][$key]->title = $activityDetail->activity_title;
            }
           else if(@$id!='' && $notifications->notification_for=='Task'){
            	$taskDetail = $this->CommonMdl->getRow('tbl_project_task', 'task_title', array('project_task_id' =>@$id));
				$data['notifications'][$key]->title = $taskDetail->task_title;
            }
    
		
		}
		//$data['userDetails'] = getUserDetailsByUserId($this->session->userdata('cv_user_id'));
		// print_data($data['notifications']);
		$this->load->view('NotificationListView', $data);
	}

	public function change_notification_status(){
		// $this->post('notification_id');
	// print_data($_POST);


     $res=$this->CommonMdl->updateData(array('read_status'=>1),array('user_id'=>$this->session->userdata('cv_user_id'),'read_status'=>0,'notification_id'=> $_POST['notification_id']),'tbl_notification_recipient');

     return	$this->get_notification($_POST['notification_id']);

}

	public function get_notification($notification_id){
		// print_data($notification_id);
   		$data['notification'] = $this->CustomMdl->user_notification($this->session->userdata('cv_user_id'),'',$notification_id);
   		// print_data($data['notification']);
		foreach ($data['notification'] as $key => $notifications) {
			$userDetail = $this->CommonMdl->getRow('tbl_user', 'user_full_name,user_designation', array('user_id' =>$notifications->created_by));
			if($notifications->project_id != null || $notifications->project_id != '' ){
			$projectDetail = $this->CommonMdl->getRow('tbl_project', 'project_title', array('project_id' =>$notifications->project_id));
				$data['notification'][$key]->project_title = $projectDetail->project_title;
			}
			$data['notification'][$key]->user_name = $userDetail->user_full_name;
			$data['notification'][$key]->user_designation = $userDetail->user_designation;
						

		}
		// print_data($data['notification']);

		$html['_html'] = $this->load->view('ajax/NotificationDetailAjax',$data,true);
		return $this->output->set_content_type('application/json')->set_output(json_encode($html));
}

	public function notification_filter(){

		if($this->input->post('action') == 'unread'){
			$status = 0;
		}else{
			$status = '';
		}


		

		$data['notifications'] = $this->CustomMdl->user_notification($this->session->userdata('cv_user_id'),$status,'');
		foreach ($data['notifications'] as $key => $notifications) {
			$userDetail = $this->CommonMdl->getRow('tbl_user', 'user_full_name,user_designation', array('user_id' =>$notifications->created_by));
			$data['notifications'][$key]->user_name = $userDetail->user_full_name;
			$data['notifications'][$key]->user_designation = $userDetail->user_designation;

			if($notifications->project_id != null || $notifications->project_id != '' ){
			$projectDetail = $this->CommonMdl->getRow('tbl_project', 'project_title', array('project_id' =>$notifications->project_id));
				$data['notifications'][$key]->project_title = $projectDetail->project_title;
			}

			@$id = decrypt(end(explode('/', $notifications->notification_url)));
            if(@$id!='' && $notifications->notification_for=='Activity'){
            	$activityDetail = $this->CommonMdl->getRow('tbl_project_task_activity', 'activity_title', array('project_task_activity_id' =>@$id));
				$data['notifications'][$key]->title = $activityDetail->activity_title;
            }
           else if(@$id!='' && $notifications->notification_for=='Task'){
            	$taskDetail = $this->CommonMdl->getRow('tbl_project_task', 'task_title', array('project_task_id' =>@$id));
				$data['notifications'][$key]->title = $taskDetail->task_title;
            }
		}

		 //print_data($data['notifications']);

		$html['_html'] = $this->load->view('ajax/NotificationListAjax',$data,true);
		return $this->output->set_content_type('application/json')->set_output(json_encode($html));	

	}


	public function markread_notification_status(){

     $res=$this->CommonMdl->updateData(array('read_status'=>1),array('user_id'=>$this->session->userdata('cv_user_id')),'tbl_notification_recipient');


}


	public function notification_excel(){
	   $cv_user_id = $this->session->userdata('cv_user_id');
	   $data['notification_data'] = $this->CustomMdl->notification_excel($cv_user_id);
	   $this->load->view('excel/ExcelView',$data);
	 }
		 
	public function timeline_approval(){
		$timeline_type = $this->input->post('timeline_type');
		$timeline_approval_id = $this->input->post('timeline_approval_id');
		$notification_id = $this->input->post('notification_id');
		if($timeline_type == 'approve'){
			
			$timelineDetail =  $this->CommonMdl->getRow('tbl_timeline_approval','*',array('timeline_approval_id'=> $timeline_approval_id));
			if(!empty($timelineDetail)){
				if($timelineDetail->type == 'task'){
					$updateTaskData = array(
						'task_start_date' => $timelineDetail->new_start_date,
						'task_end_date' => $timelineDetail->new_end_date
					);
					$this->CommonMdl->updateData($updateTaskData,array('project_task_id'=>$timelineDetail->task_activity_id),'tbl_project_task');
				}else if($timelineDetail->type == 'activity'){
					$updateActivityData = array(
						'activity_start_date' => $timelineDetail->new_start_date,
						'activity_end_date' => $timelineDetail->new_end_date
					);
					$this->CommonMdl->updateData($updateActivityData,array('project_task_activity_id'=>$timelineDetail->task_activity_id),'tbl_project_task_activity');
				}
			
				$updateData = array('
					timeline_status' => 'approve',
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $this->session->userdata('cv_user_id')
				);
				$res = $this->CommonMdl->updateData($updateData,array('notification_id'=>$notification_id),'tbl_notification');
				if($res){
					echo 'done'; exit;
				}else{
					echo 'fail';  exit;
				}
			}
			
		}else{
			$updateData = array('
				timeline_status' => 'reject',
				'updated_on' => date("Y-m-d H:i:s"),
				'updated_by' => $this->session->userdata('cv_user_id')
			);
			$res = $this->CommonMdl->updateData($updateData,array('notification_id'=>$notification_id),'tbl_notification');
			if($res){
				echo 'done';  exit;
			}else{
				echo 'fail'; exit;
			}
		}
	}
	 
	

	
	}
	
	


