<?php

defined('BASEPATH') oR exit('Not direct script access allowed');



class  Notification extends MY_Controller{

	public function __construct(){
		parent:: __Construct();
		if(!$this->session->userdata('cv_user_id')){
			redirect('login');
		}
		$this->load->model('CustomMdl');
		isUserLoggedIn();
	}

	public function index(){
		// echo $this->uri->segment(3); die;

		if(!empty($this->uri->segment(3))){
			$timeline_status = decrypt($this->uri->segment(3));
		}else{
			$timeline_status = 'void';
		}

		 $filters = array();
		 $filters['timeline_status'] = $timeline_status;
		 $filters['recipient_user_id'] = $this->session->userdata('cv_user_id');
		 $filters['read_status'] = 'unread';
		 $filters['notification_id'] = 0;
		 $filters['project_id'] = 0;
		 $filters['start_date'] = 0;
		 $filters['end_date'] = 0;
		 $filters['approval_status'] = 0;
		 
		$data['projects'] =  $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
			$userPro = array();
			foreach($data['projects'] as $proVal){
				array_push($userPro,$proVal->project_id);
			}
		$filters['user_porjects']	= $userPro;
		$data['notifications'] = $this->CustomMdl->user_notification($filters);
		// print_data($data['notifications']);
		$data['notification_type'] = $timeline_status;

		foreach ($data['notifications'] as $key => $notifications) {
			$userDetail = $this->CommonMdl->getRow('tbl_user', 'user_full_name,user_designation,mask_user', array('user_id' =>$notifications->created_by));
			if($notifications->project_id != null || $notifications->project_id != '' ){
			$projectDetail = $this->CommonMdl->getRow('tbl_project', 'project_title', array('project_id' =>$notifications->project_id));
				$data['notifications'][$key]->project_title = $projectDetail->project_title;
			}
			$data['notifications'][$key]->user_name = @$userDetail->user_full_name;
			$data['notifications'][$key]->user_designation = @$userDetail->user_designation;
			$data['notifications'][$key]->mask_user = @$userDetail->mask_user;
			@$id = decrypt(end(explode('/', $notifications->notification_url)));
            if(@$id!='' && $notifications->notification_for=='Activity'){
            	$activityDetail = $this->CommonMdl->getRow('tbl_project_task_activity', 'activity_title', array('project_task_activity_id' =>@$id));
				$data['notifications'][$key]->title = @$activityDetail->activity_title;
            }
           else if(@$id!='' && $notifications->notification_for=='Task'){
            	$taskDetail = $this->CommonMdl->getRow('tbl_project_task', 'task_title', array('project_task_id' =>@$id));
				$data['notifications'][$key]->title = @$taskDetail->task_title;
            }
            else if(@$id!='' && $notifications->notification_for=='Ticket'){
            	$tts_TaskDetail = $this->CommonMdl->getRow('tbl_tts_task', 'tts_task_title', array('tts_task_id' =>@$id));
				$data['notifications'][$key]->title = @$tts_TaskDetail->tts_task_title;
            }
            else{
            	$data['notifications'][$key]->title = '';
            }
    
		
		}
		//$data['userDetails'] = getUserDetailsByUserId($this->session->userdata('cv_user_id'));
		// print_data($data['notifications']);
		$this->load->view('NotificationListView', $data);
	}



	public function get_notification(){

		 $this->CommonMdl->updateData(array('read_status'=>1),array('user_id'=>$this->session->userdata('cv_user_id'),'read_status'=>0,'notification_id'=> $_POST['notification_id']),'tbl_notification_recipient');

		 $filters = array();
		 $filters['timeline_status'] = $this->input->post('notification_type');
		 $filters['recipient_user_id'] = $this->session->userdata('cv_user_id');
		 $filters['read_status'] = 'all';
		 $filters['notification_id'] = $_POST['notification_id'];
		 $filters['project_id'] = 0;
		 $filters['start_date'] = 0;
		 $filters['end_date'] = 0;
		 $filters['approval_status'] = 0;
		 
   		$data['notification'] = $this->CustomMdl->user_notification($filters);
   		// print_data($data['notification']);
		foreach ($data['notification'] as $key => $notifications) {
			$userDetail = $this->CommonMdl->getRow('tbl_user', 'user_full_name,user_designation,mask_user', array('user_id' =>$notifications->created_by));
			if($notifications->project_id != null || $notifications->project_id != '' ){
			$projectDetail = $this->CommonMdl->getRow('tbl_project', 'project_title', array('project_id' =>$notifications->project_id));
				$data['notification'][$key]->project_title = $projectDetail->project_title;
			}
			$data['notification'][$key]->user_name = $userDetail->user_full_name;
			$data['notification'][$key]->user_designation = $userDetail->user_designation;
			$data['notification'][$key]->mask_user = $userDetail->mask_user;
						

		}
		// print_data($data['notification']);

		$html['_html'] = $this->load->view('ajax/NotificationDetailAjax',$data,true);
		return $this->output->set_content_type('application/json')->set_output(json_encode($html));
}



	public function notification_filter(){

		// print_data($_POST);

		 $filters = array();
		 $filters['timeline_status'] = $this->input->post('notification_type');
		 $filters['recipient_user_id'] = $this->session->userdata('cv_user_id');
		 $filters['read_status'] = $this->input->post('read_status');
		 $filters['notification_id'] = 0;
		 $filters['project_id'] = $this->input->post('project_id');
		 $filters['start_date'] = $this->input->post('start_date');
		 $filters['end_date'] = $this->input->post('end_date');
		 $filters['approval_status'] = $this->input->post('approval_status');
		 // print_data($filters);

		$data['notifications'] = $this->CustomMdl->user_notification($filters);

			$data['notification_type'] = $this->input->post('notification_type');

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
				$data['notifications'][$key]->title = @$activityDetail->activity_title;
            }
           else if(@$id!='' && $notifications->notification_for=='Task'){
            	$taskDetail = $this->CommonMdl->getRow('tbl_project_task', 'task_title', array('project_task_id' =>@$id));
				$data['notifications'][$key]->title = @$taskDetail->task_title;
            }
             else if(@$id!='' && $notifications->notification_for=='Ticket'){
            	$tts_TaskDetail = $this->CommonMdl->getRow('tbl_tts_task', 'tts_task_title', array('tts_task_id' =>@$id));
				$data['notifications'][$key]->title = @$tts_TaskDetail->tts_task_title;
            }
            else{
            	$data['notifications'][$key]->title = '';
            }
		}


		 //print_data($data['notifications']);
		//  print_data($data);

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
	

	public function timeline_rejected(){
		$notification_id = $this->input->post('notification_id');
		if($notification_id){
			$updateData = array('
				timeline_status' => 'reject',
				'updated_on' => date("Y-m-d H:i:s"),
				'updated_by' => $this->session->userdata('cv_user_id')
			);
			$res = $this->CommonMdl->updateData($updateData,array('notification_id'=>$notification_id),'tbl_notification');
			if($res){

		// Start Insert User activities in user audit log table
		$user_audit_log_data = array(
			'action_on' => 'Timeline Approval',
			'action_type' => 'update',
			'action' => 'You have rejected timeline change request.',
			'description' => 'You have rejected timeline change request.',
		);
		add_user_audit_log($user_audit_log_data);
		// End Insert User activities in user audit log table

				echo 'done';  exit;
			}else{
				echo 'fail'; exit;
			}
		}else{
			echo 'fail'; exit;
		}
	}
	
	public function taskFullPath($task_id){
		$_SESSION['task_titles'] = array();
		$parents = $this->CustomMdl->allParentNames($task_id);
		$parentNames = "";
		$parents = array_reverse($parents);
		foreach ($parents as $key => $value){
			$connector = " -> ";
			$parentNames = ($parentNames!="") ? $parentNames.$connector.$value : $value;
		}
		return $parentNames;
	}
	
	public function impactedTaskActivityData($edit_taskId='', $taskStartDate='', $taskEndDate=''){
		$data=array(); $using='class';
		$timeline_type = $this->input->post('timeline_type');
		$timeline_approval_id = $this->input->post('timeline_approval_id');
		$notification_id = $this->input->post('notification_id');
		if($timeline_type == 'approve'){
			$timelineDetail =  $this->CommonMdl->getRow('tbl_timeline_approval','*',array('timeline_approval_id'=> $timeline_approval_id));
			if(!empty($timelineDetail)){
				if($timelineDetail->type == 'task'){
					$using='form_post';
					$edit_taskId = $timelineDetail->task_activity_id;
					$taskStartDate = $timelineDetail->new_start_date;
					$taskEndDate = $timelineDetail->new_end_date;
					
					$data['notification_id'] = $notification_id;
					$data['edit_taskId'] = $edit_taskId;
					$data['taskStartDate'] = $taskStartDate;
					$data['taskEndDate'] = $taskEndDate;
					$data['edit_reason'] = $timelineDetail->edit_reason;
					$data['edit_doc'] = $timelineDetail->edit_doc;
					$data['title'] = $timelineDetail->title;
				}
			}
		}
		//echo "<pre>"; print_r($timelineDetail); die;
		if($edit_taskId!='' && $taskStartDate!='' && $taskEndDate!=''){ 
			$this->load->model('CustomMdl');
			$editTaskDetail =  $this->CommonMdl->getRow('tbl_project_task','*',array('project_task_id'=> $edit_taskId));
			$_SESSION['parent_task_ids']=array(); $activityDetailArr=array();
			$parentTaskIdArr = $this->CustomMdl->allParentIds($edit_taskId);
			
			if (($key = array_search($edit_taskId, $parentTaskIdArr)) !== false){unset($parentTaskIdArr[$key]);}
			$_SESSION['task_ids']=array();
			$subTaskIdArr = $this->CustomMdl->all_sub_tasks_ids($edit_taskId);
			$activityDetailArr = $this->CustomMdl->getCustomActivity($subTaskIdArr);
			if (($key = array_search($edit_taskId, $subTaskIdArr)) !== false){ unset($subTaskIdArr[$key]);}
			$parentTaskDetailArr = array();
			if(!empty($parentTaskIdArr)){
				$parentTaskDetailArr = $this->CustomMdl->getCustomTask($parentTaskIdArr);
			}
			$subTaskDetailArr = array();
			if(!empty($subTaskIdArr)){
				$subTaskDetailArr = $this->CustomMdl->getCustomTask($subTaskIdArr);
			}
		
			$data['impacted_task_arr']=array();
			$data['impacted_activity_arr']=array();
			$taskStartDate_c = strtotime($taskStartDate);
			$taskEndDate_c = strtotime($taskEndDate);
			$task_start_date = strtotime(date('d-m-Y', strtotime(@$editTaskDetail->task_start_date))); 	
			$task_end_date = strtotime(date('d-m-Y', strtotime(@$editTaskDetail->task_end_date)));
			## Parent task timeline condition here 
			$t=0;
			if(($task_start_date > $taskStartDate_c) || ($task_end_date < $taskEndDate_c)){
				
				if(!empty($parentTaskDetailArr)){ 
					foreach($parentTaskDetailArr as $parentVal){ 
						$task_start_date_p = strtotime(date('d-m-Y', strtotime(@$parentVal['task_start_date']))); 	
						$task_end_date_p = strtotime(date('d-m-Y', strtotime(@$parentVal['task_end_date'])));
						if(($taskStartDate_c < $task_start_date_p) ||  ($taskEndDate_c > $task_end_date_p)){
							$data['impacted_task_arr'][$t] = $parentVal;
							
							$data['impacted_task_arr'][$t]['task_start_date_new'] = '';
							$data['impacted_task_arr'][$t]['task_end_date_new'] = '';
							if(($task_start_date > $taskStartDate_c) && ($task_start_date_p > $taskStartDate_c)){
								$data['impacted_task_arr'][$t]['task_start_date_new'] = date('Y-m-d', $taskStartDate_c);
							}
							if(($task_end_date < $taskEndDate_c) && ($task_end_date_p < $taskEndDate_c)){
								$data['impacted_task_arr'][$t]['task_end_date_new'] = date('Y-m-d', $taskEndDate_c);
							}
							$data['impacted_task_arr'][$t]['path'] = $this->taskFullPath($parentVal['project_task_id']);
							$t++;
						}
					}
				}
			
			}
			
			## Sub task timeline condition here 	
			if(($task_start_date < $taskStartDate_c) || ($task_end_date > $taskEndDate_c)){
				if(!empty($subTaskDetailArr)){ 
					foreach($subTaskDetailArr as $subVal){
						$task_start_date_s = strtotime(date('d-m-Y', strtotime(@$subVal['task_start_date']))); 	
						$task_end_date_s = strtotime(date('d-m-Y', strtotime(@$subVal['task_end_date'])));
						//echo $val = date('d-m-Y', $task_start_date)."<".date('d-m-Y', $taskStartDate_c)."||".date('d-m-Y', $task_end_date).">".date('d-m-Y', $taskEndDate_c);
						if(($taskStartDate_c > $task_start_date_s) || ($taskEndDate_c < $task_end_date_s)){
							$data['impacted_task_arr'][$t] = $subVal;
							
							$data['impacted_task_arr'][$t]['task_start_date_new'] = '';
							$data['impacted_task_arr'][$t]['task_end_date_new'] = '';
							if(($task_start_date < $taskStartDate_c) && ($task_start_date_s < $taskStartDate_c)){
								$data['impacted_task_arr'][$t]['task_start_date_new'] = date('Y-m-d', $taskStartDate_c);
							}
							if(($task_end_date > $taskEndDate_c) && ($task_end_date_s > $taskEndDate_c)){
								$data['impacted_task_arr'][$t]['task_end_date_new'] = date('Y-m-d', $taskEndDate_c);
							}
							if($data['impacted_task_arr'][$t]['task_start_date_new']!='' && (strtotime($data['impacted_task_arr'][$t]['task_start_date_new'])>($task_end_date_s))){
								$data['impacted_task_arr'][$t]['task_end_date_new'] = date('Y-m-d', $taskEndDate_c);
							}
							
							$data['impacted_task_arr'][$t]['path'] = $this->taskFullPath($subVal['project_task_id']);
							$t++;
						}
					}
				}
			}	
			## Activity timeline condtion here
			if(!empty($activityDetailArr)){ $a=0;
				foreach($activityDetailArr as $activityVal){
					$task_start_date_s = strtotime(date('d-m-Y', strtotime(@$activityVal['activity_start_date']))); 	
					$task_end_date_s = strtotime(date('d-m-Y', strtotime(@$activityVal['activity_end_date'])));
					
					if(($taskStartDate_c > $task_start_date_s) || ($taskEndDate_c < $task_end_date_s)){
						$data['impacted_activity_arr'][$a] = $activityVal;
						$data['impacted_activity_arr'][$a]['activity_start_date_new'] = '';
						$data['impacted_activity_arr'][$a]['activity_end_date_new'] = '';
						if(($task_start_date < $taskStartDate_c) && ($task_start_date_s < $taskStartDate_c)){
							$data['impacted_activity_arr'][$a]['activity_start_date_new'] = date('Y-m-d', $taskStartDate_c);
						}
						if(($task_end_date > $taskEndDate_c) && ($task_end_date_s > $taskEndDate_c)){
							$data['impacted_activity_arr'][$a]['activity_end_date_new'] = date('Y-m-d', $taskEndDate_c);
						}
						if($data['impacted_activity_arr'][$a]['activity_start_date_new']!='' && (strtotime($data['impacted_activity_arr'][$a]['activity_start_date_new'])>($task_end_date_s))){
							$data['impacted_activity_arr'][$a]['activity_end_date_new'] = date('Y-m-d', $taskEndDate_c);
						}
						$data['impacted_activity_arr'][$a]['path'] = $this->taskFullPath($activityVal['project_task_id']);
							
						$a++;
					}
				}
			}
		}
		if($using=='form_post'){
			$html['_html'] = $this->load->view('ajax/ImpactedTaskActivityListForAdminAjax',$data,true);
			return $this->output->set_content_type('application/json')->set_output(json_encode($html));
		}else{
			if(!empty($data['impacted_task_arr']) || !empty($data['impacted_activity_arr'])){
				return $data;
				//exit;
			}else{
				$data=array();
				return $data;
				//exit;
			} 
		}
				
	}
	
	Public function approve_task_timeline(){
		$this->load->model('CustomMdl');
		$res=json_encode(['error'=>0, 'row_no' => 0, 'message' => '0']);
		$task_id_arr = array();
		$task_edit_doc_name = '';
		$notification_id = $this->input->post('notification_id');
		$edit_taskId = $this->input->post('edit_taskId');
		$taskStartDate = $this->input->post('taskStartDate');
		$taskEndDate = $this->input->post('taskEndDate');
		$task_edit_doc_name = $this->input->post('edit_doc');
		$task_edit_reason = $this->input->post('edit_reason');
		$task = $this->input->post('title');
		$user_id = @$this->session->userdata('cv_user_id');
		$errorChecks = "";
		//echo "<pre>"; print_r($_POST); die;
		if($notification_id=='' || $edit_taskId=='' || $taskStartDate=='' || $taskEndDate==''){
			$errorChecks = "Please reload and try again.";
		}
		if($errorChecks == ''){
			$editTaskDetail =  $this->CommonMdl->getRow('tbl_project_task','*',array('project_task_id'=> $edit_taskId));
			#### Start Add task log data here #######
			$log_batch_id = strtotime(date('Y-m-d H:i:s'));
			$current_log_data = array(
				'task_id' => $editTaskDetail->project_task_id,
				'title' => $editTaskDetail->task_title,
				'timeline_type' => 'task',
				'remarks' => $task_edit_reason,
				'start_date' => date("Y-m-d", strtotime($editTaskDetail->task_start_date)),
				'end_date' => date("Y-m-d", strtotime($editTaskDetail->task_start_date)),
				'start_date_new' => date("Y-m-d", strtotime($taskStartDate)),
				'end_date_new' => date("Y-m-d", strtotime($taskEndDate)),
				'created_on' => date("Y-m-d H:i:s"),
				'log_batch_id' => $log_batch_id,
				'created_by' => $this->session->userdata('cv_user_id')
			);
			@$this->CommonMdl->insertRow($current_log_data,'tbl_task_activity_timeline_log');
			#### End Add task log data #######
			$impactedData = $this->impactedTaskActivityData($edit_taskId, $taskStartDate, $taskEndDate);
			if(!empty($impactedData)){
				if(!empty(@$impactedData['impacted_task_arr'])){
					$task_log_data=array();
					$n=0;
					foreach($impactedData['impacted_task_arr'] as $impVal){ $n++;
						// Start Log data set here
						$task_log_data[$n] = array(
							'task_id' => $impVal['project_task_id'],
							'title' => $impVal['task_title'],
							'timeline_type' => 'task',
							'remarks' => $task_edit_reason,
							'start_date' => date("Y-m-d", strtotime($impVal['task_start_date'])),
							'end_date' => date("Y-m-d", strtotime($impVal['task_end_date'])),
							'start_date_new' =>date("Y-m-d", strtotime($impVal['task_start_date_new'])),
							'end_date_new' =>date("Y-m-d", strtotime($impVal['task_end_date_new'])),
							'created_on' => date("Y-m-d H:i:s"),
							'log_batch_id' => $log_batch_id,
							'created_by' => $this->session->userdata('cv_user_id')
						);
						if($impVal['task_start_date_new']==''){ unset($task_log_data[$n]['start_date_new']);}
						if($impVal['task_end_date_new']==''){ unset($task_log_data[$n]['end_date_new']);}
						// End Log data set here
						
						$timelineUpdate = array();
						if($impVal['task_start_date_new']!=''){ $timelineUpdate['task_start_date'] = date("Y-m-d", strtotime($impVal['task_start_date_new'])); }
						if($impVal['task_end_date_new']!=''){ $timelineUpdate['task_end_date'] = date("Y-m-d", strtotime($impVal['task_end_date_new'])); }
						if(!empty($timelineUpdate)){		
							$timelineUpdate['updated_by'] = $this->session->userdata('cv_user_id');
							$this->CommonMdl->updateData($timelineUpdate,array('project_task_id'=>$impVal['project_task_id']),'tbl_project_task');
							if(!empty($task_log_data[$n]))@$this->CommonMdl->insertRow($task_log_data[$n],'tbl_task_activity_timeline_log');
								
						}	
					}
					//if(!empty($task_log_data))$this->CommonMdl->insertinBatch($task_log_data,'tbl_task_activity_timeline_log');
						 
				}
				if(!empty(@$impactedData['impacted_activity_arr'])){
					$m=0;
					foreach($impactedData['impacted_activity_arr'] as $impVal){ $m++;
						$activity_log_data[$m] = array(
							'activity_id' => $impVal['project_task_id'],
							'title' => $impVal['activity_title'],
							'timeline_type' => 'activity',
							'remarks' => $task_edit_reason,
							'start_date' => date("Y-m-d", strtotime($impVal['activity_start_date'])),
							'end_date' => date("Y-m-d", strtotime($impVal['activity_end_date'])),
							'start_date_new' =>date("Y-m-d", strtotime($impVal['activity_start_date_new'])),
							'end_date_new' =>date("Y-m-d", strtotime($impVal['activity_end_date_new'])),
							'created_on' => date("Y-m-d H:i:s"),
							'log_batch_id' => $log_batch_id,
							'created_by' => $this->session->userdata('cv_user_id')
						);
						if($impVal['activity_start_date_new']==''){ unset($activity_log_data[$m]['start_date_new']);}
						if($impVal['activity_end_date_new']==''){ unset($activity_log_data[$m]['end_date_new']);}
						// End Log data set here
						
						$timelineUpdate = array();
						if($impVal['activity_start_date_new']!=''){ $timelineUpdate['activity_start_date'] = date("Y-m-d", strtotime($impVal['activity_start_date_new'])); }
						if($impVal['activity_end_date_new']!=''){ $timelineUpdate['activity_end_date'] = date("Y-m-d", strtotime($impVal['activity_end_date_new'])); }
						if(!empty($timelineUpdate)){		
							$timelineUpdate['updated_by'] = $this->session->userdata('cv_user_id');
							$this->CommonMdl->updateData($timelineUpdate,array('project_task_activity_id'=>$impVal['project_task_activity_id']),'tbl_project_task_activity');
							if(!empty($activity_log_data[$m])) @$this->CommonMdl->insertRow($activity_log_data[$m],'tbl_task_activity_timeline_log');
								
						}
					}
					//if(!empty($activity_log_data))$this->CommonMdl->insertinBatch($activity_log_data,'tbl_task_activity_timeline_log');
					
				}
			}
			
			$dataUpdate = array(
				'task_title' => $task,
				'task_start_date' => date("Y-m-d", strtotime($taskStartDate)),
				'task_end_date' => date("Y-m-d", strtotime($taskEndDate)),
				'task_edit_reason' => $task_edit_reason,
				'task_edit_doc' => $task_edit_doc_name,
				'updated_on' => date("Y-m-d H:i:s"),
				'updated_by' => $this->session->userdata('cv_user_id')
			);
			$updateRes = $this->CommonMdl->updateData($dataUpdate,array('project_task_id'=>$edit_taskId),'tbl_project_task');
			$updateData = array('
				timeline_status' => 'approve',
				'updated_on' => date("Y-m-d H:i:s"),
				'updated_by' => $this->session->userdata('cv_user_id')
			);
			$res = $this->CommonMdl->updateData($updateData,array('notification_id'=>$notification_id),'tbl_notification');
				
			if(!$res){
				$res=json_encode(['error'=>1, 'row_no' => 0, 'message' => 'Some technical issue please try again']); $errorChecks = 'yes'; 
				echo $res;
				exit; 
			}else{

			// Start Insert User activities in user audit log table
			$user_audit_log_data = array(
				'action_on' => 'Timeline Approval',
				'action_type' => 'update',
				'action' => 'You have approved task change request for '.$editTaskDetail->task_title,
				'description' => 'You have approved change request.',
			);
			add_user_audit_log($user_audit_log_data);
			// End Insert User activities in user audit log table

				$res=json_encode(['error'=>0, 'row_no' => 0, 'message' => 'Timeline approved']);
				echo $res;
				exit;
			}			
			
		}else{
			echo json_encode(['error'=>1, 'row_no' => 0, 'message' => $errorChecks]);
			exit;
		}
	}
	
	public function impactedTaskOnlyByActId($edit_activityId='', $taskStartDate='', $taskEndDate=''){
		$data=array(); $using='class';
		$timeline_type = $this->input->post('timeline_type');
		$timeline_approval_id = $this->input->post('timeline_approval_id');
		$notification_id = $this->input->post('notification_id');
		if($timeline_type == 'approve'){
			$timelineDetail =  $this->CommonMdl->getRow('tbl_timeline_approval','*',array('timeline_approval_id'=> $timeline_approval_id));
			if(!empty($timelineDetail)){
				if($timelineDetail->type == 'activity'){
					$using='form_post';
					$edit_activityId = $timelineDetail->task_activity_id;
					$edit_taskId = $timelineDetail->task_activity_id;
					$taskStartDate = $timelineDetail->new_start_date;
					$taskEndDate = $timelineDetail->new_end_date;
					
					$data['notification_id'] = $notification_id;
					$data['edit_taskId'] = $edit_activityId;
					$data['taskStartDate'] = $taskStartDate;
					$data['taskEndDate'] = $taskEndDate;
					$data['edit_reason'] = $timelineDetail->edit_reason;
					$data['edit_doc'] = $timelineDetail->edit_doc;
					$data['title'] = $timelineDetail->title;
				}
			}
		}

		$editActivityDetail =  $this->CommonMdl->getRow('tbl_project_task_activity','*',array('project_task_activity_id'=>$edit_activityId));
		$edit_taskId = @$editActivityDetail->project_task_id;
		if($edit_taskId!='' && $taskStartDate!='' && $taskEndDate!=''){ 
			$this->load->model('CustomMdl');
			$editTaskDetail =  $this->CommonMdl->getRow('tbl_project_task','*',array('project_task_id'=> $edit_taskId));
			$_SESSION['parent_task_ids']=array(); $activityDetailArr=array();
			$parentTaskIdArr = $this->CustomMdl->allParentIds($edit_taskId);
		
			$parentTaskDetailArr = array();
			if(!empty($parentTaskIdArr)){
				$parentTaskDetailArr = $this->CustomMdl->getCustomTask($parentTaskIdArr);
			}
			$data['impacted_task_arr']=array();
			$taskStartDate_c = strtotime($taskStartDate);
			$taskEndDate_c = strtotime($taskEndDate);
			$task_start_date = strtotime(date('d-m-Y', strtotime(@$editActivityDetail->activity_start_date))); 	
			$task_end_date = strtotime(date('d-m-Y', strtotime(@$editActivityDetail->activity_end_date)));
			## Parent task timeline condition here 
			$t=0;
			if(($task_start_date > $taskStartDate_c) || ($task_end_date < $taskEndDate_c)){
				if(!empty($parentTaskDetailArr)){ 
					foreach($parentTaskDetailArr as $parentVal){ 
						$task_start_date_p = strtotime(date('d-m-Y', strtotime(@$parentVal['task_start_date']))); 	
						$task_end_date_p = strtotime(date('d-m-Y', strtotime(@$parentVal['task_end_date'])));
						if(($taskStartDate_c < $task_start_date_p) ||  ($taskEndDate_c > $task_end_date_p)){
							$data['impacted_task_arr'][$t] = $parentVal;
							
							$data['impacted_task_arr'][$t]['task_start_date_new'] = '';
							$data['impacted_task_arr'][$t]['task_end_date_new'] = '';
							if(($task_start_date > $taskStartDate_c) && ($task_start_date_p > $taskStartDate_c)){
								$data['impacted_task_arr'][$t]['task_start_date_new'] = date('Y-m-d', $taskStartDate_c);
							}
							if(($task_end_date < $taskEndDate_c) && ($task_end_date_p < $taskEndDate_c)){
								$data['impacted_task_arr'][$t]['task_end_date_new'] = date('Y-m-d', $taskEndDate_c);
							}
							$data['impacted_task_arr'][$t]['path'] = $this->taskFullPath($parentVal['project_task_id']);
							$t++;
						}
					}
				}
			}
		}
		if($using=='form_post'){
			$html['_html'] = $this->load->view('ajax/ImpactedTaskListForAdminAjax',$data,true);
			return $this->output->set_content_type('application/json')->set_output(json_encode($html));
		}else{
			if(!empty($data['impacted_task_arr'])){
				return $data;
				//exit;
			}else{
				$data=array();
				return $data;
				//exit;
			} 
		}
			
	}
	
	Public function approve_activity_timeline(){
		$this->load->model('CustomMdl');
		$res=json_encode(['error'=>0, 'row_no' => 0, 'message' => '0']);
		$task_id_arr = array();
		$task_edit_doc_name = '';
		$notification_id = $this->input->post('notification_id');
		$edit_activityId = $this->input->post('edit_taskId');
		$taskStartDate = $this->input->post('taskStartDate');
		$taskEndDate = $this->input->post('taskEndDate');
		$task_edit_doc_name = $this->input->post('edit_doc');
		$task_edit_reason = $this->input->post('edit_reason');
		$task = $this->input->post('title');
		$user_id = @$this->session->userdata('cv_user_id');
		$errorChecks = "";
		//echo "<pre>"; print_r($_POST); die;
		if($notification_id=='' || $edit_activityId=='' || $taskStartDate=='' || $taskEndDate==''){
			$errorChecks = "Please reload and try again.";
		}
		if($errorChecks == ''){
			$editActivityDetail = $this->CommonMdl->getRow('tbl_project_task_activity','*',array('project_task_activity_id'=>$edit_activityId));
			#### Start Add activity log data here #######
			$log_batch_id = strtotime(date('Y-m-d H:i:s'));
			$current_log_data = array(
				'activity_id' => $editActivityDetail->project_task_activity_id,
				'title' => $editActivityDetail->activity_title,
				'timeline_type' => 'activity',
				'remarks' => $task_edit_reason,
				'start_date' => date("Y-m-d", strtotime($editActivityDetail->activity_start_date)),
				'end_date' => date("Y-m-d", strtotime($editActivityDetail->activity_end_date)),
				'start_date_new' => date("Y-m-d", strtotime($taskStartDate)),
				'end_date_new' => date("Y-m-d", strtotime($taskEndDate)),
				'created_on' => date("Y-m-d H:i:s"),
				'log_batch_id' => $log_batch_id,
				'created_by' => $this->session->userdata('cv_user_id')
			);
			@$this->CommonMdl->insertRow($current_log_data,'tbl_task_activity_timeline_log');
			#### End Add task log data #######
			$impactedData = $this->impactedTaskOnlyByActId($edit_activityId, $taskStartDate, $taskEndDate);
			if(!empty($impactedData)){
				if(!empty(@$impactedData['impacted_task_arr'])){
					$task_log_data=array();
					$n=0;
					foreach($impactedData['impacted_task_arr'] as $impVal){ $n++;
						// Start Log data set here
						$task_log_data[$n] = array(
							'task_id' => $impVal['project_task_id'],
							'title' => $impVal['task_title'],
							'timeline_type' => 'task',
							'remarks' => $task_edit_reason,
							'start_date' => date("Y-m-d", strtotime($impVal['task_start_date'])),
							'end_date' => date("Y-m-d", strtotime($impVal['task_end_date'])),
							'start_date_new' =>date("Y-m-d", strtotime($impVal['task_start_date_new'])),
							'end_date_new' =>date("Y-m-d", strtotime($impVal['task_end_date_new'])),
							'created_on' => date("Y-m-d H:i:s"),
							'log_batch_id' => $log_batch_id,
							'created_by' => $this->session->userdata('cv_user_id')
						);
						if($impVal['task_start_date_new']==''){ unset($task_log_data[$n]['start_date_new']);}
						if($impVal['task_end_date_new']==''){ unset($task_log_data[$n]['end_date_new']);}
						// End Log data set here
						
						$timelineUpdate = array();
						if($impVal['task_start_date_new']!=''){ $timelineUpdate['task_start_date'] = date("Y-m-d", strtotime($impVal['task_start_date_new'])); }
						if($impVal['task_end_date_new']!=''){ $timelineUpdate['task_end_date'] = date("Y-m-d", strtotime($impVal['task_end_date_new'])); }
						if(!empty($timelineUpdate)){		
							$timelineUpdate['updated_by'] = $this->session->userdata('cv_user_id');
							$this->CommonMdl->updateData($timelineUpdate,array('project_task_id'=>$impVal['project_task_id']),'tbl_project_task');
							if(!empty($task_log_data[$n])) @$this->CommonMdl->insertRow($task_log_data[$n],'tbl_task_activity_timeline_log');
							
						}	
					}
					//if(!empty($task_log_data))$this->CommonMdl->insertinBatch($task_log_data,'tbl_task_activity_timeline_log');	 
				}	
			}
			$dataUpdate = array(
				'activity_start_date' => date("Y-m-d", strtotime($taskStartDate)),
				'activity_end_date' => date("Y-m-d", strtotime($taskEndDate)),
				'updated_on' => date("Y-m-d H:i:s"),
				'updated_by' => $this->session->userdata('cv_user_id')
			);
			$updateRes = $this->CommonMdl->updateData($dataUpdate,array('project_task_activity_id'=>$edit_activityId),'tbl_project_task_activity');
			$updateData = array('
				timeline_status' => 'approve',
				'updated_on' => date("Y-m-d H:i:s"),
				'updated_by' => $this->session->userdata('cv_user_id')
			);
			$res = $this->CommonMdl->updateData($updateData,array('notification_id'=>$notification_id),'tbl_notification');
			if(!$res){
				$res=json_encode(['error'=>1, 'row_no' => 0, 'message' => 'Some technical issue please try again']); $errorChecks = 'yes'; 
				echo $res;
				exit; 
			}else{


			// Start Insert User activities in user audit log table
			$user_audit_log_data = array(
				'action_on' => 'Timeline Activity Approval',
				'action_type' => 'update',
				'action' => 'You have approved activity change request for '.$editActivityDetail->activity_title,
				'description' => 'You have approved change request.',
			);
			add_user_audit_log($user_audit_log_data);
			// End Insert User activities in user audit log table

				$res=json_encode(['error'=>0, 'row_no' => 0, 'message' => 'Timeline approved']);
				echo $res;
				exit;
			}
		}else{
			echo json_encode(['error'=>1, 'row_no' => 0, 'message' => $errorChecks]);
			exit;
		}
	}
	
	public function ApprovalRequest(){
		//$timeline_status = decrypt($this->uri->segment(3));
		$cv_user_id = $this->session->userdata('cv_user_id');
		$data['notifications'] = $this->CommonMdl->getResult('tbl_notification', '*', array('created_by' => $cv_user_id, 'timeline_status !=' => 'void'),array('col_name'=>'notification_id','order'=>'desc'));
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
            else if(@$id!='' && $notifications->notification_for=='Ticket'){
            	$tts_TaskDetail = $this->CommonMdl->getRow('tbl_tts_task', 'tts_task_title', array('tts_task_id' =>@$id));
				$data['notifications'][$key]->title = $tts_TaskDetail->tts_task_title;
            }
            else{
            	$data['notifications'][$key]->title = '';
            }
    
		
		}
		
		$this->load->view('ApprovalRequestListView', $data);

	}

}



