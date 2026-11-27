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
		$data['notifications'] = $this->CustomMdl->tts_user_notification($this->session->userdata('cv_user_id'),'');
		foreach ($data['notifications'] as $key => $notifications) {
			$userDetail = $this->CommonMdl->getRow('tbl_user', 'user_full_name,user_designation', array('user_id' =>$notifications->created_by));
			$data['notifications'][$key]->user_name = $userDetail->user_full_name;
			$data['notifications'][$key]->user_designation = $userDetail->user_designation;

			if($notifications->project_id != null || $notifications->project_id != '' ){
			$projectDetail = $this->CommonMdl->getRow('tbl_project', 'project_title', array('project_id' =>$notifications->project_id));
				$data['notifications'][$key]->project_title = $projectDetail->project_title;
			}
			
          
            	$taskDetail = $this->CommonMdl->getRow('tbl_tts_task', '*', array('tts_task_id' =>$notifications->tts_task_id));
				$data['notifications'][$key]->tts_task_title_title = $taskDetail->tts_task_title;
            
    
		
		}
		//$data['userDetails'] = getUserDetailsByUserId($this->session->userdata('cv_user_id'));
		//print_data($data['notifications']);
		$this->load->view('tts/NotificationListView', $data);
	}

	public function change_notification_status(){
		// $this->post('notification_id');
	// print_data($_POST);


     $res=$this->CommonMdl->updateData(array('read_status'=>1),array('user_id'=>$this->session->userdata('cv_user_id'),'read_status'=>0,'tts_notification_id'=> $_POST['notification_id']),'tbl_tts_notification_recipient');

     return	$this->get_notification($_POST['notification_id']);

}

	public function get_notification($notification_id){
		// print_data($notification_id);
   		$data['notification'] = $this->CustomMdl->tts_user_notification($this->session->userdata('cv_user_id'),'',$notification_id);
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

		$html['_html'] = $this->load->view('tts/ajax/NotificationDetailAjax',$data,true);
			return $this->output->set_content_type('application/json')->set_output(json_encode($html));
}

	public function notification_filter(){

		if($this->input->post('action') == 'unread'){
			$status = 0;
		}else{
			$status = '';
		}


		

		$data['notifications'] = $this->CustomMdl->tts_user_notification($this->session->userdata('cv_user_id'),'');
		foreach ($data['notifications'] as $key => $notifications) {
			$userDetail = $this->CommonMdl->getRow('tbl_user', 'user_full_name,user_designation', array('user_id' =>$notifications->created_by));
			$data['notifications'][$key]->user_name = $userDetail->user_full_name;
			$data['notifications'][$key]->user_designation = $userDetail->user_designation;

			if($notifications->project_id != null || $notifications->project_id != '' ){
			$projectDetail = $this->CommonMdl->getRow('tbl_project', 'project_title', array('project_id' =>$notifications->project_id));
				$data['notifications'][$key]->project_title = $projectDetail->project_title;
			}
			
          
            	$taskDetail = $this->CommonMdl->getRow('tbl_tts_task', '*', array('tts_task_id' =>$notifications->tts_task_id));
				$data['notifications'][$key]->tts_task_title_title = $taskDetail->tts_task_title;
            
    
		
		}

		 //print_data($data['notifications']);

		$html['_html'] = $this->load->view('tts/ajax/NotificationListAjax',$data,true);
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


}



