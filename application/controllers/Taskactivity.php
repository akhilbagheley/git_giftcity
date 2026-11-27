<?php
defined('BASEPATH') oR exit('Not direct script access allowed');
class  Taskactivity extends MY_Controller{
	public function __construct(){
		parent:: __Construct();
		if(!$this->session->userdata('cv_user_id')){
			redirect('login');
		}
		isUserLoggedIn();
	}
	public function createActivity(){
		$data['stage_list'] =  $this->CommonMdl->getResult('tbl_project_stage','*',array('stage_status'=> 1));
		$data['user_projects'] =  $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		$this->load->view('AddActvityView',$data);
	}
	public function projectStageAjax(){
		$project_id = $this->input->post('project_id');
		$data['stage_list'] =  $this->CommonMdl->getResult('tbl_project_stage_mapping','project_stage_id,project_id',array('project_id'=>$project_id));
		if(!empty($data['stage_list'])){
			foreach ($data['stage_list']  as $key => $project_stage) {
				$stageDetail = $this->CommonMdl->getRow('tbl_project_stage','stage_name,',array('project_stage_id'=>$project_stage->project_stage_id));
				$data['stage_list'][$key]->stage_name=$stageDetail->stage_name;
			}
			$html['_html'] = $this->load->view('ajax/StageDropdownAjax',$data,true);
			return $this->output->set_content_type('application/json')->set_output(json_encode($html));
        }
        else{
        	 echo "0";
        }
	}

	public function projectTracksAjax(){
		$project_id = $this->input->post('project_id');
		$project_stage_id = $this->input->post('project_stage_id');
		
		$data['project_tracks'] =  $this->CommonMdl->getResult('tbl_project_track','*',array('project_id'=>$project_id,'project_stage_id'=>$project_stage_id));
		if(!empty($data['project_tracks'])){
			$html['_html'] = $this->load->view('ajax/TrackDropdownAjax',$data,true);
			return $this->output->set_content_type('application/json')->set_output(json_encode($html));
        }
        else{
        	 echo "0";
        }
	}
	public function projectTasksAjax(){
		
		$project_id=''; $project_stage_id=''; $project_track_id='';
		$data['project_tasks']=array(); 
		$cond=array();
		if($this->input->post('project_id')){
			$project_id = $this->input->post('project_id');
			$cond['project_id']=$project_id;
			//$data['project_tasks'] =  $this->CommonMdl->getResultArray('tbl_project_task','*',array('project_id'=>$project_id,'task_delete_status'=>'no'),array('col_name'=>'sort_order','order'=>'asc'));
		}
	
		if($this->input->post('project_track_id')){
			$project_track_id = $this->input->post('project_track_id');
			$cond['project_track_id']=$project_track_id;
			//$data['project_tasks'] =  $this->CommonMdl->getResultArray('tbl_project_task','*',array('project_track_id'=>$project_track_id,'task_delete_status'=>'no'),array('col_name'=>'sort_order','order'=>'asc'));
		}
		if($this->input->post('project_stage_id')){
			$project_stage_id = $this->input->post('project_stage_id');
			$cond['project_stage_id']=$project_stage_id;
			$cond['task_delete_status']='no';
		}
		if(!empty($cond) && $project_id!='' && $project_stage_id!=''){
			$data['project_tasks'] =  $this->CommonMdl->getResultArray('tbl_project_task','*',$cond,array('col_name'=>'sort_order','order'=>'asc'));
		}
		
		//$data['project_tasks'] =  $this->CommonMdl->getResultArray('tbl_project_task','*',array('project_track_id'=>$project_track_id),array('col_name'=>'project_task_parent_id','order'=>'asc'));
		// SELECT `project_task_id`, `project_task_parent_id`, `project_id`, `track_id`, `task_title`, `task_start_date`, `task_end_date`, `created_on`, `created_by`, `updated_on`, `updated_by` FROM `tbl_project_task` WHERE 1
		// print_data($data['project_tasks'][0]->task_title);
		 // print_data($data['project_tasks']);
		// foreach ($data['project_tasks'] as $key => $value) {
		// 	$data['project_tasks'];
		// 	if($data['project_tasks'][$key]->project_task_parent_id ==  $data['project_tasks'][$key]->project_task_parent_id){
		// 	}
		// }
		$options = array(
			'parent_id_column_name' => 'project_task_parent_id',
			'children_key_name' => 'sub_task',
			'id_column_name' => 'project_task_id' );
		$data1 = $this->buildTree($data['project_tasks'],$options,0);
		$final_data['tasks'] = $data1;
		$final_data['page'] = $this->input->post('page');
		 // print_data($data1);
		$html['_html'] = $this->load->view('ajax/TaskSidebarAjax',$final_data,true);
        return $this->output->set_content_type('application/json')->set_output(json_encode($html));
	}
	public	function buildTree(array $elements, $options = [
		'parent_id_column_name' => 'parent_id',
		'children_key_name' => 'children',
		'id_column_name' => 'id'], $parentId = 0)
	{
		$branch = array();
    // print_data($elements);
     // print_data($options);
		foreach ($elements as $element) {
			if ($element[$options['parent_id_column_name']] == $parentId) {
				$children = $this->buildTree($elements, $options, $element[$options['id_column_name']]);
				if ($children) {
					$element[$options['children_key_name']] = $children;
				}
				$branch[] = $element;
			}
		}
		return $branch;
	}
		public function insert_activity(){
		
			$activity_data = array();
			$errorCheck='no';
			//echo count($activity_title); die;
			if($this->input->post('action') =='insert_activity'){
			$taskDetails = $this->CommonMdl->getRow('tbl_project_task','task_title,task_start_date,task_end_date,project_stage_id,',array('project_task_id'=>$this->input->post('project_task_id')));
			
			for ($i=0; $i<count($this->input->post('activity_title')); $i++) {
				$task_start_date_p = strtotime($taskDetails->task_start_date);
			    $task_end_date_p = strtotime($taskDetails->task_end_date);
			    $activity_start_date_c = strtotime($this->input->post('activity_start_date')[$i]);
			    $activity_end_date_c = strtotime($this->input->post('activity_end_date')[$i]);
			if(($activity_start_date_c < $task_start_date_p) ||  ($activity_end_date_c > $task_end_date_p)){
				echo json_encode(['status'=>0, 'row_no' => $this->input->post('rowcount')[$i], 'message' => 'Select the date range between the task date']); $errorCheck='yes'; break;
				}

				$getLastSortOrder = $this->CommonMdl->getRow('tbl_project_task_activity','MAX(sortOrder) as sortOrder,',array('project_task_id'=>$this->input->post('project_task_id'),'project_id' => $this->input->post('project_id'),'project_track_id' => $this->input->post('project_track_id'),'project_stage_id' => $taskDetails->project_stage_id,'activity_delete_status'=>'no'));
				if(!empty($getLastSortOrder) && $getLastSortOrder->sortOrder > 0){
					$newOrder = $getLastSortOrder->sortOrder + 1;
				}else{
					$newOrder=1;
				}
				
					$activity_data[] = array(
						'activity_title' => $this->input->post('activity_title')[$i],
						'unit_of_measurement' => $this->input->post('unit_of_measurement')[$i],
						'target_value' => $this->input->post('target_value')[$i],
						'activity_ref_id' => $this->input->post('activity_ref_id')[$i],
						'activity_start_date' =>date('Y-m-d',strtotime($this->input->post('activity_start_date')[$i])),
						'activity_end_date' => date('Y-m-d', strtotime($this->input->post('activity_end_date')[$i])),
						'activity_critical' => $this->input->post('activity_critical')[$i],
						'project_id' => $this->input->post('project_id'),
						'project_track_id' => $this->input->post('project_track_id'),
						'project_stage_id' => $taskDetails->project_stage_id,
						'project_task_id' => $this->input->post('project_task_id'),
						'sortOrder'=>$newOrder,
						'created_on' => date("Y-m-d H:i:s"),
						'created_by' => $this->session->userdata('cv_user_id'),
						'updated_on' => date("Y-m-d H:i:s"),
						'updated_by' => $this->session->userdata('cv_user_id')
					);
				}
				
				if($errorCheck=='no'){
					$res = $this->CommonMdl->insertinBatch($activity_data,'tbl_project_task_activity'); 
					if($res){
						$project = $this->CommonMdl->getRow('tbl_project','project_title',array('project_id'=> $this->input->post('project_id')));
						$activity_count = 0;
						$activity_count = count($activity_data);
						$activity_count_msg = '';

					if($activity_count > 1){
						$activity_count_msg = $activity_count.' activities ';
					}else{
						$activity_count_msg = $activity_count.' activity ';
					}

					$user_audit_log_data = array(
						'action_on' => 'Activity',
						'action_type' => 'create',
						'action' => 'You have created the '.$activity_count_msg.'in Task '.$taskDetails->task_title.' in the project '.$project->project_title,
						'description' => 'You have created the '.$activity_count_msg.' in Task '.$taskDetails->task_title.' in the project '.$project->project_title,
					);
					add_user_audit_log($user_audit_log_data);
					    echo json_encode(['status'=>1, 'message' => 'Activity added successfully.']);
					    exit;
				  	}
				    else{
				   	 	echo json_encode(['status'=>2, 'message' => 'Something went wrong!']);
				   	 	exit;
				    }
				}
	}
	}
	
	
	/* ============Tasks bulk Form here===============*/
	public function add_task_view(){
		//print_data($_SESSION);
		$data['user_projects'] =  $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		$data['stage_list'] =  $this->CommonMdl->getResult('tbl_project_stage','*',array('stage_status'=> 1));
		
		/*	
		$data['user_projects'] =  $this->CommonMdl->getResult('tbl_user_project','project_id',array('user_id'=> $this->session->userdata('cv_user_id')),array('col_name'=>'project_id','order'=>'desc'));
		foreach ($data['user_projects'] as $key => $user_projects) {
			 $projectDetail = $this->CommonMdl->getRow('tbl_project','project_id,project_title,',array('project_id'=>$user_projects->project_id));
			 $data['user_projects'][$key]->project_title = $projectDetail->project_title;
			 $data['user_projects'][$key]->project_id = $projectDetail->project_id;
		}
		*/
		//print_data($data);
		$this->load->view('AddTaskView', $data);
	}
	
	
	
	public function createmilestone(){
		$this->load->view('AddUpdateMilestoneView');	
	}
	public function createmilestone_TnM(){
		$this->load->view('AddUpdateMilestoneView-TnM');	
	}
	public function createmilestone_others(){
		$this->load->view('AddUpdateMilestoneView-others');	
	}
	
	
	
	/* ============Tasks bulk add/save heree===============*/	
	public function save_bulk_task(){
		$res=json_encode(['error'=>0, 'row_no' => 0, 'message' => '0']);
		$task_id_arr = array();
		$user_id = @$this->session->userdata('cv_user_id');
		$project_id = trim($this->input->post('project_id'));
		$project_stage_id = trim($this->input->post('project_stage_id'));
		$project_track_id = '';
		if($project_track_id == ''){ $project_track_id = 0; }
		$taskId = $this->input->post('taskId');
		$task = $this->input->post('task');
		$task_unit_of_measurement = $this->input->post('task_unit_of_measurement');
		$task_target = $this->input->post('task_target');
		$taskParent = $this->input->post('taskParent');
		$taskStartDate = $this->input->post('taskStartDate');
		$taskEndDate = $this->input->post('taskEndDate');
		$errorChecks = "";
		if($project_id==''){
			$errorChecks = "Please select a project name";
		}
		if($project_stage_id==''){
			$errorChecks = "Please select a stage name";
		}
		
		if($errorChecks == ''){
			if(!empty($taskId)){
				$this->db->trans_begin();
				foreach($taskId as $k=>$topVal)
				{
					if($errorChecks != ''){ break;}
					if((!in_array($taskId[$k], $task_id_arr))){
						if($task[$k]==''){ $res=json_encode(['error'=>1, 'row_no' => $taskId[$k], 'message' => 'Please enter task name']); $errorChecks = 'yes'; break; }
						if($taskStartDate[$k]=='' || $taskEndDate[$k]==''){ $res=json_encode(['error'=>1, 'row_no' => $taskId[$k], 'message' => 'Please select start date']); $errorChecks = 'yes'; break; }
						$data = array(
							'project_id' => $project_id,
							'project_stage_id' => $project_stage_id,
							'project_track_id' => $project_track_id,
							'task_title' => $task[$k],
							'task_unit_of_measurement' => $task_unit_of_measurement[$k],
							'task_target' => $task_target[$k],
							'task_start_date' => date("Y-m-d", strtotime($taskStartDate[$k])),
							'task_end_date' => date("Y-m-d", strtotime($taskEndDate[$k])),
							'created_on' => date("Y-m-d H:i:s"),
							'created_by' => $this->session->userdata('cv_user_id'),
							'updated_on' => date("Y-m-d H:i:s"),
							'updated_by' => $this->session->userdata('cv_user_id')
						);
						$insert_id =  $this->CommonMdl->insertRow($data,'tbl_project_task');
						array_push($task_id_arr, $taskId[$k]);
						if($insert_id){
							$this->CommonMdl->updateData(array('sort_order' => $insert_id),array('project_task_id'=>$insert_id),'tbl_project_task');
						}
					}
					foreach($taskParent as $key=> $value)
					{
						if($value == $topVal)
						{	
							if((!in_array($taskId[$key], $task_id_arr))){
								$getData = $this->CommonMdl->getRow('tbl_project_task','*',array('created_by'=>$user_id, 'task_title'=>$task[$k], 'project_id'=>$project_id), array('col_name'=>'project_task_id','order'=>'desc'));
								$insert_id = 0;
								if($task[$key]==''){ $res=json_encode(['error'=>1, 'row_no' => $taskId[$key], 'message' => 'Please enter task name']); $errorChecks = 'yes'; break; }
								if($taskStartDate[$key]=='' || $taskEndDate[$key]==''){ $res=json_encode(['error'=>1, 'row_no' => $taskId[$key], 'message' => 'Please select start date']); $errorChecks = 'yes'; break; }
						
								if(!empty($getData)){ 
									$insert_id = @$getData->project_task_id; 	
									$task_start_date_p = strtotime(@$getData->task_start_date); 	
									$task_end_date_p = strtotime(@$getData->task_end_date);
									$taskStartDate_c = strtotime($taskStartDate[$key]);
									$taskEndDate_c = strtotime($taskEndDate[$key]);
									
									if(($taskStartDate_c < $task_start_date_p) ||  ($taskStartDate_c > $task_end_date_p)){
										$res=json_encode(['error'=>1, 'row_no' => $taskId[$key], 'message' => 'Kindly select the date range between the above-selected date']); $errorChecks = 'yes'; break; 
									}
									if(($taskEndDate_c > $task_end_date_p)){
										$res=json_encode(['error'=>1, 'row_no' => $taskId[$key], 'message' => 'Kindly select the date range between the above-selected date']); $errorChecks = 'yes'; break; 
									}
								}
								$data = array(
									'project_id' => $project_id,
									'project_stage_id' => $project_stage_id,
									'project_track_id' => $project_track_id,
									'project_task_parent_id' => $insert_id,
									'task_title' => $task[$key],
									'task_unit_of_measurement' => $task_unit_of_measurement[$k],
							        'task_target' => $task_target[$k],
									'task_start_date' => date("Y-m-d", strtotime($taskStartDate[$key])),
									'task_end_date' => date("Y-m-d", strtotime($taskEndDate[$key])),
									'created_on' => date("Y-m-d H:i:s"),
									'created_by' => $this->session->userdata('cv_user_id'),
									'updated_on' => date("Y-m-d H:i:s"),
									'updated_by' => $this->session->userdata('cv_user_id')
								);
								$insert_id_2 =  $this->CommonMdl->insertRow($data,'tbl_project_task');
								array_push($task_id_arr, $taskId[$key]);
								if($insert_id){
									$this->CommonMdl->updateData(array('sort_order' => $insert_id_2),array('project_task_id'=>$insert_id_2),'tbl_project_task');
								}
							}	
						}
					}
					
				}


		// Start Insert User activities in user audit log table
		$tasks_count = 0;
		$project = $this->CommonMdl->getRow('tbl_project','project_title',array('project_id'=>$project_id));
		$tasks_count = count($taskParent);	
		$tasks_count_msg = '';
		if($tasks_count > 1){
			$tasks_count_msg = $tasks_count.' tasks  ';
		}else{
			$tasks_count_msg = $tasks_count.' task  ';
		}
		$user_audit_log_data = array(
			'action_on' => 'Task',
			'action_type' => 'create',
			'action' => 'You have created '.$tasks_count_msg.' in the project '.$project->project_title.'.',
			'description' => 'You have created '.$tasks_count_msg.' in the project '.$project->project_title.'.',
		);
		add_user_audit_log($user_audit_log_data);
		// End Insert User activities in user audit log table


				/*
				// $resDecode = json_decode($res);
				// $resDecode->error;
				*/
				if($errorChecks == ''){
					// commit query heree---
					$this->db->trans_commit();
					echo $res;
					exit;
				}else{
					// roll back query here----
					$this->db->trans_rollback();
					echo $res;
					exit;
				}
			
			}else{
				echo json_encode(['error'=>1, 'row_no' => 0, 'message' => 'Please add atleast one task']);
				exit;
			}	
		}else{
			echo json_encode(['error'=>1, 'row_no' => 0, 'message' => $errorChecks]);
			exit;
		}
	}
	
	
	public function save_bulk_task_old(){
		$task_id_arr = array();
		$user_id = @$this->session->userdata('cv_user_id');
		$project_id = trim($this->input->post('project_id'));
		$project_track_id = trim($this->input->post('project_track_id'));
		if($project_track_id == ''){ $project_track_id = 0; }
		$taskId = $this->input->post('taskId');
		$task = $this->input->post('task');
		$taskParent = $this->input->post('taskParent');
		$taskStartDate = $this->input->post('taskStartDate');
		$taskEndDate = $this->input->post('taskEndDate');
		$error = "";
		if($project_id==''){
			$error = "Please select any project";
		}
		if($error == ''){
			if(!empty($taskId)){
				foreach($taskId as $k=>$topVal)
				{
					if((!in_array($taskId[$k], $task_id_arr))){
						$data = array(
							'project_id' => $project_id,
							'project_track_id' => $project_track_id,
							'task_title' => $task[$k],
							'task_start_date' => date("Y-m-d", strtotime($taskStartDate[$k])),
							'task_end_date' => date("Y-m-d", strtotime($taskEndDate[$k])),
							'created_on' => date("Y-m-d H:i:s"),
							'created_by' => $this->session->userdata('cv_user_id'),
							'updated_on' => date("Y-m-d H:i:s"),
							'updated_by' => $this->session->userdata('cv_user_id')
						);
						$insert_id =  $this->CommonMdl->insertRow($data,'tbl_project_task');
						array_push($task_id_arr, $taskId[$k]);
					}
					foreach($taskParent as $key=> $value)
					{
						if($value == $topVal)
						{	
							if((!in_array($taskId[$key], $task_id_arr))){
								$getData = $this->CommonMdl->getRow('tbl_project_task','project_task_id',array('created_by'=>$user_id, 'task_title'=>$task[$k], 'project_id'=>$project_id));
								$insert_id = 0;
								if(!empty($getData)){  $insert_id = @$getData->project_task_id; }
								$data = array(
									'project_id' => $project_id,
									'project_track_id' => $project_track_id,
									'project_task_parent_id' => $insert_id,
									'task_title' => $task[$key],
									'task_start_date' => date("Y-m-d", strtotime($taskStartDate[$key])),
									'task_end_date' => date("Y-m-d", strtotime($taskEndDate[$key])),
									'created_on' => date("Y-m-d H:i:s"),
									'created_by' => $this->session->userdata('cv_user_id'),
									'updated_on' => date("Y-m-d H:i:s"),
									'updated_by' => $this->session->userdata('cv_user_id')
								);
								$insert_id_2 =  $this->CommonMdl->insertRow($data,'tbl_project_task');
								array_push($task_id_arr, $taskId[$key]);
							}	
						}
					}
					
				}	
				echo "done";	
			}else{
				echo "Please fill all mandatory fields";
			}	
		}else{
			echo $error;
		}
	}
	
	
	public function getActivityListAjax(){
		
		$data['activiltyList'] =  $this->CommonMdl->getResult('tbl_project_task_activity','*',array('project_task_id'=> $this->input->post('task_id'),'activity_delete_status'=>'no'),array('col_name'=>'sortOrder','order'=>'asc'));
		$data['delete_edit_option'] = $this->input->post('delete_edit_option');
		$data['taskDetail'] = $this->CommonMdl->getRow('tbl_project_task','task_title,task_start_date,task_end_date,project_id',array('project_task_id'=>$this->input->post('task_id')));
		// print_data($data);
		$html['_html'] = $this->load->view('ajax/ActivityListAjaxView',$data,true);
			return $this->output->set_content_type('application/json')->set_output(json_encode($html));
	}
	
	
public function deleteActivity(){
	//print_data($_POST);
	//$res = $this->CommonMdl->deleteRecord('tbl_project_task_activity',array('project_task_activity_id'=>$this->input->post('activity_id')));
	 $data = array(
				'activity_delete_status' => 'yes',
				'updated_on' => date("Y-m-d H:i:s"),
				'updated_by' => $this->session->userdata('cv_user_id')
			);
			$data = $this->security->xss_clean($data);
			//$res =$this->CustomMdl->deleteTasksActicity($Activitydata,$all_sub_tasks_ids,'tbl_project_task_activity');

			$res = $this->CommonMdl->updateData($data,array('project_task_activity_id'=>$this->input->post('activity_id')),'tbl_project_task_activity');
	if($res){


		// Start Insert User activities in user audit log table
		$activity = $this->CommonMdl->getRow('tbl_project_task_activity','*',array('project_task_activity_id'=>$this->input->post('activity_id')));
		$user_audit_log_data = array(
			'action_on' => 'Activity',
			'action_type' => 'delete',
			'action' => 'You have deleted the activity '.$activity->activity_title.'.',
			'description' => json_encode((array) $activity),
		);
		add_user_audit_log($user_audit_log_data);
		// End Insert User activities in user audit log table

		    echo json_encode(['status'=>1, 'message' => 'Activity deleted successfully.']);
		    exit;
		   }
		   else{
		    echo json_encode(['status'=>2, 'message' => 'Something went wrong!']);
		    exit;
		   }
}
	public function projectProgress(){
		$data['stage_list'] =  $this->CommonMdl->getResult('tbl_project_stage','*',array('stage_status'=> 1));
		$data['user_projects'] =  $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		$this->load->view('ProjectProgressView',$data);
	}
	
public function getProgressActivityListAjax(){
		$data['activiltyList'] =  $this->CommonMdl->getResult('tbl_project_task_activity','*',array('project_task_id'=> $this->input->post('task_id'), 'activity_delete_status'=>'no'),array('col_name'=>'sortOrder','order'=>'asc'));
		foreach ($data['activiltyList'] as $key => $activiltyList) {
		  	$data['activiltyList'][$key]->enc_project_task_activity_id = encrypt($activiltyList->project_task_activity_id);
		  	$data['activiltyList'][$key]->grand_parent_task_id = $this->input->post('grand_parent_task_id');
		}
      $data['page'] = $this->input->post('page');

      $data['taskDetail'] = $this->CommonMdl->getRow('tbl_project_task','task_title,task_start_date,task_end_date',array('project_task_id'=>$this->input->post('task_id')));
		
	$html['_html'] = $this->load->view('ajax/ProgressActivityListAjax',$data,true);
        return $this->output->set_content_type('application/json')->set_output(json_encode($html));
}

	public function editactivity($project_task_activity_id){
		$activity_id = decrypt($project_task_activity_id);
		$data['activityDetails'] = $this->CommonMdl->getRow('tbl_project_task_activity','*',array('project_task_activity_id'=>decrypt($project_task_activity_id)));
		$project = $this->CommonMdl->getRow('tbl_project','project_title, project_budget_cost',array('project_id'=>$data['activityDetails']->project_id));
		$project_id = $data['activityDetails']->project_id;
		$proFundData = $this->CommonMdl->rawQuery("SELECT SUM(cost_allocated) as total_cost_allocated, SUM(expenditure_incurred) as total_expenditure_incurred FROM tbl_project_task_activity where activity_delete_status='no' AND project_id=$project_id AND project_task_activity_id !=$activity_id");
		$allowCostAllocated=0;
		if(!empty($proFundData)){
			$total_cost_allocated = $proFundData[0]['total_cost_allocated'];
			if($project->project_budget_cost){ $allowCostAllocated = ($project->project_budget_cost-$total_cost_allocated); }
		}
		
		$data['activityDetails']->project_name = $project->project_title;
		$data['activityDetails']->allowCostAllocated = $allowCostAllocated;
		
		if(!empty($data['activityDetails']->project_track_id) || $data['activityDetails']->project_track_id!=0){
			$track = $this->CommonMdl->getRow('tbl_project_track','project_track_title',array('project_track_id'=>$data['activityDetails']->project_track_id));
			$data['activityDetails']->track_name = $track->project_track_title;
		}else{
			$data['activityDetails']->track_name = 'No';
		}
		$data['task'] = $this->CommonMdl->getRow('tbl_project_task','*',array('project_task_id'=>$data['activityDetails']->project_task_id));
		if($data['task']->project_task_parent_id == 0){
			$data['activityDetails']->taskt = 'Task Name';
		}
		else{
			$data['activityDetails']->taskt = 'Subtask Name';
		}
		
		$data['activityDetails']->task_name = $data['task']->task_title;
		$data['activityProgressHistory'] = $this->CommonMdl->getActivityObservationHistory(decrypt($project_task_activity_id));
		//print_data($data);
		$this->load->view('EditActivityView',$data);
	}


	public function getEditActivityDetails(){
		$project_task_activity_id = decrypt($this->input->post('activity_id'));
		//echo $project_task_activity_id;
		$data['activityDetails'] = $this->CommonMdl->getRow('tbl_project_task_activity','*',array('project_task_activity_id'=>$project_task_activity_id));
		$project = $this->CommonMdl->getRow('tbl_project','project_title, project_budget_cost',array('project_id'=>$data['activityDetails']->project_id));
		$project_id = $data['activityDetails']->project_id;
		$proFundData = $this->CommonMdl->rawQuery("SELECT SUM(cost_allocated) as total_cost_allocated, SUM(expenditure_incurred) as total_expenditure_incurred FROM tbl_project_task_activity where activity_delete_status='no' AND project_id=$project_id AND project_task_activity_id !=$project_task_activity_id");
		$allowCostAllocated=0;
		if(!empty($proFundData)){
			$total_cost_allocated = $proFundData[0]['total_cost_allocated'];
			if($project->project_budget_cost){ $allowCostAllocated = ($project->project_budget_cost-$total_cost_allocated); }
		}
		
		$data['activityDetails']->project_name = $project->project_title;
		$data['activityDetails']->allowCostAllocated = $allowCostAllocated;
		
		if(!empty($data['activityDetails']->project_track_id) || $data['activityDetails']->project_track_id!=0){
			$track = $this->CommonMdl->getRow('tbl_project_track','project_track_title',array('project_track_id'=>$data['activityDetails']->project_track_id));
			$data['activityDetails']->track_name = $track->project_track_title;
		}else{
			$data['activityDetails']->track_name = 'No';
		}
		$data['task'] = $this->CommonMdl->getRow('tbl_project_task','*',array('project_task_id'=>$data['activityDetails']->project_task_id));
		if($data['task']->project_task_parent_id == 0){
			$data['activityDetails']->taskt = 'Task Name';
		}
		else{
			$data['activityDetails']->taskt = 'Subtask Name';
		}
		$data['activityDetails']->task_name = $data['task']->task_title;
		$data['activityProgressHistory'] = $this->CommonMdl->getActivityObservationHistory($project_task_activity_id);
		$htmlData['editActivityHtml']= $this->load->view('ajax/updateProgressActivityDetailsAjax',$data,true);
		echo  json_encode($htmlData);
		exit;
		// $this->load->view('EditActivityView',$data);
	}
	
	
public function updateactivity(){
		$this->load->model('CustomMdl');
		$notification_id = '';
		$status = 0;

		if(isset($_POST['activity_update_submit']) && !empty($_POST['activity_update_submit'])){

				$imageFields = ['activity_image1','activity_image2','activity_image3','activity_image4','activity_image5'];
				
				foreach($imageFields as $field){
					
					if(isset($_FILES[$field]) && !empty($_FILES[$field]['name'])){
						$this->upload->initialize(set_upload_options(ACTIVITY_IMAGE));
						if($this->upload->do_upload($field)){
							$data = $this->upload->data();
							if($field=='activity_image1'){
								$activity_image1 = $data;
							}
							if($field=='activity_image2'){
								$activity_image2 = $data;
							}
							if($field=='activity_image3'){
								$activity_image3 = $data;
							}
							if($field=='activity_image4'){
								$activity_image4 = $data;
							}
							if($field=='activity_image5'){
								$activity_image5 = $data;
							}
							
							$sourcePath = $data['full_path'];
							$fileDir    = $data['file_path'];
							$fileName   = $data['raw_name'];   
							$fileExt    = strtolower($data['file_ext']);
							$webpName = $fileName . '.webp';
							$webpPath = $fileDir . $webpName;
							$img = null;
							if($fileExt == '.jpg' || $fileExt == '.jpeg')  $img = @imagecreatefromjpeg($sourcePath);
							elseif($fileExt == '.png'){
								$img = @imagecreatefrompng($sourcePath);
								if($img){
									if(function_exists('imagepalettetotruecolor')) @imagepalettetotruecolor($img);
									imagealphablending($img,true);
									imagesavealpha($img,true);
								}
							}
							elseif($fileExt == '.gif') $img = @imagecreatefromgif($sourcePath);
							if($img && function_exists('imagewebp')){
								if(@imagewebp($img,$webpPath,50)){
									$$field = $data;
								} else {
									$$field = $data; 
								}
								imagedestroy($img);
							} else {
								$$field = $data; 
							}
						} else {
							$$field = ''; 
						}
					} else {
						$$field = ''; 
					}
				}

				// if(isset($_FILES['activity_image1'])){
				// 	$activity_image1 = '';
				// 	$this->upload->initialize(set_upload_options(ACTIVITY_IMAGE));
				// 	if ($this->upload->do_upload('activity_image1')){
				// 		$activity_image1= $this->upload->data();
				// 	}
				// }
				// if(isset($_FILES['activity_image2'])){
				// 	$activity_image2 = '';
				// 	$this->upload->initialize(set_upload_options(ACTIVITY_IMAGE));
				// 	if ($this->upload->do_upload('activity_image2')){
				// 		$activity_image2= $this->upload->data();
				// 	}
				// }
				// if(isset($_FILES['activity_image3'])){
				// 	$activity_image3 = '';
				// 	$this->upload->initialize(set_upload_options(ACTIVITY_IMAGE));
				// 	if ($this->upload->do_upload('activity_image3')){
				// 		$activity_image3= $this->upload->data();
				// 	}
				// }
				// if(isset($_FILES['activity_image4'])){
				// 	$activity_image4 = '';
				// 	$this->upload->initialize(set_upload_options(ACTIVITY_IMAGE));
				// 	if ($this->upload->do_upload('activity_image4')){
				// 		$activity_image4= $this->upload->data();
				// 	}
				// }
				// if(isset($_FILES['activity_image5'])){
				// 	$activity_image5 = '';
				// 	$this->upload->initialize(set_upload_options(ACTIVITY_IMAGE));
				// 	if ($this->upload->do_upload('activity_image5')){
				// 		$activity_image5= $this->upload->data();
				// 	}
				// }
				if(isset($_FILES['document'])){
					$document = '';
					$this->upload->initialize(set_upload_options(OBSERVATION_DOCUMENT));
					if ($this->upload->do_upload('document')){
						$document= $this->upload->data();
					}
				}
				$activity = $this->CommonMdl->getRow('tbl_project_task_activity','*',array('project_task_activity_id'=>$this->input->post('project_task_activity_id')));
				
				
				if(trim($this->input->post('activity_progress'))==100 && ($activity->activity_completed_on!='' && $activity->activity_completed_on!='0000-00-00')){
					$activity_completed_on = $activity->activity_completed_on;
				}
				else if(trim($this->input->post('activity_progress'))==100 && ($activity->activity_completed_on=='' || $activity->activity_completed_on=='0000-00-00')){
					$activity_completed_on = date("Y-m-d");
				}
				else{
					$activity_completed_on='';
				}				


				if($this->input->post('activity_completed_on') && $this->input->post('activity_completed_on')!='' && !empty($this->input->post('activity_completed_on'))){
					$activity_completed_on = date('Y-m-d', strtotime($this->input->post('activity_completed_on')));
				}
				
				$activity_data = array(
					'activity_title' => trim($this->input->post('activity_title')),
					'activity_ref_id' => trim($this->input->post('activity_ref_id')),
					'activity_start_date' =>  date('Y-m-d', strtotime($this->input->post('activity_start_date'))),
					'activity_end_date' =>  date('Y-m-d', strtotime($this->input->post('activity_end_date'))),
					'activity_critical' => trim($this->input->post('activity_critical')),
					'activity_progress' => trim($this->input->post('activity_progress')),
					'expenditure_incurred' => trim($this->input->post('expenditure_incurred')),
					'cost_allocated' => trim($this->input->post('cost_allocated')),
					'activity_completed_on' => $activity_completed_on,
					'unit_of_measurement' => trim($this->input->post('unit_of_measurement', TRUE)),
					'actual_start_date' => date('Y-m-d', strtotime($this->input->post('actual_start_date'))),
					'target_value' => trim($this->input->post('target_value')),
					'activity_image1' =>isset($activity_image1['file_name'])?$activity_image1['file_name']:'',
					'activity_image2' =>isset($activity_image2['file_name'])?$activity_image2['file_name']:'',
					'activity_image3' =>isset($activity_image3['file_name'])?$activity_image3['file_name']:'',
					'activity_image4' =>isset($activity_image4['file_name'])?$activity_image4['file_name']:'',
					'activity_image5' =>isset($activity_image5['file_name'])?$activity_image5['file_name']:'',
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $this->session->userdata('cv_user_id')
				);
				// print_data($activity_data);
					$activity_img_log_data=array();
				// print_data($activity_data);
				if(empty($activity_image1['file_name'])){
					unset($activity_data['activity_image1']);
				}else{
					$img_log = array(
						'project_id'=>$activity->project_id,
						'project_track_id'=>$activity->project_track_id,
						'project_task_id'=>$activity->project_task_id,
						'project_task_activity_id'=>$activity->project_task_activity_id,
						'image' =>isset($activity_image1['file_name'])?$activity_image1['file_name']:'',
						'image_no' => 1,
						'created_on' => date("Y-m-d H:i:s"),
						'created_by' => $this->session->userdata('cv_user_id')
					);
					array_push($activity_img_log_data, $img_log);
				}
				if(empty($activity_image2['file_name'])){
					unset($activity_data['activity_image2']);
				}else{
					$img_log = array(
						'project_id'=>$activity->project_id,
						'project_track_id'=>$activity->project_track_id,
						'project_task_id'=>$activity->project_task_id,
						'project_task_activity_id'=>$activity->project_task_activity_id,
						'image' =>isset($activity_image2['file_name'])?$activity_image2['file_name']:'',
						'image_no' => 2,
						'created_on' => date("Y-m-d H:i:s"),
						'created_by' => $this->session->userdata('cv_user_id')
					);
					array_push($activity_img_log_data, $img_log);
				}

				if(empty($activity_image3['file_name'])){
					unset($activity_data['activity_image3']);
				}else{
					$img_log = array(
						'project_id'=>$activity->project_id,
						'project_track_id'=>$activity->project_track_id,
						'project_task_id'=>$activity->project_task_id,
						'project_task_activity_id'=>$activity->project_task_activity_id,
						'image' =>isset($activity_image3['file_name'])?$activity_image3['file_name']:'',
						'image_no' => 3,
						'created_on' => date("Y-m-d H:i:s"),
						'created_by' => $this->session->userdata('cv_user_id')
					);
					array_push($activity_img_log_data, $img_log);
				}
				if(empty($activity_image4['file_name'])){
					unset($activity_data['activity_image4']);
				}else{
					$img_log = array(
						'project_id'=>$activity->project_id,
						'project_track_id'=>$activity->project_track_id,
						'project_task_id'=>$activity->project_task_id,
						'project_task_activity_id'=>$activity->project_task_activity_id,
						'image' =>isset($activity_image4['file_name'])?$activity_image4['file_name']:'',
						'image_no' => 4,
						'created_on' => date("Y-m-d H:i:s"),
						'created_by' => $this->session->userdata('cv_user_id')
					);
					array_push($activity_img_log_data, $img_log);
				}
				if(empty($activity_image5['file_name'])){
					unset($activity_data['activity_image5']);

				}else{
					$img_log = array(
						'project_id'=>$activity->project_id,
						'project_track_id'=>$activity->project_track_id,
						'project_task_id'=>$activity->project_task_id,
						'project_task_activity_id'=>$activity->project_task_activity_id,
						'image' =>isset($activity_image5['file_name'])?$activity_image5['file_name']:'',
						'image_no' => 5,
						'created_on' => date("Y-m-d H:i:s"),
						'created_by' => $this->session->userdata('cv_user_id')
					);
					array_push($activity_img_log_data, $img_log);
				}
				if(!empty($activity_img_log_data)){
					$this->CommonMdl->insertinbatch($activity_img_log_data,'tbl_task_activity_image_log');
				}


				
				$activity_exist_data= $this->CommonMdl->getRow('tbl_project_task_activity','*',array('project_task_activity_id'=>$this->input->post('project_task_activity_id')));
				
				######## Start Activity all type log here #############
				$oldData = (array)$activity_exist_data;
				$formData = $activity_data;
				$logData['project_task_activity_id']=$oldData['project_task_activity_id'];
				$logData['activity_ref_id']=$oldData['activity_ref_id'];
				$logData['project_id']=$oldData['project_id'];
				$logData['project_stage_id']=$oldData['project_stage_id'];
				$logData['project_track_id']=$oldData['project_track_id'];
				$logData['project_task_id']=$oldData['project_task_id'];
				$logData['activity_title']=$oldData['activity_title'];
				$logData['activity_start_date']=$oldData['activity_start_date'];
				$logData['activity_end_date']=$oldData['activity_end_date'];
				$logData['activity_critical']=$oldData['activity_critical'];
				$logData['activity_progress']=$oldData['activity_progress'];
				$logData['cost_allocated']=$oldData['cost_allocated'];
				$logData['expenditure_incurred']=$oldData['expenditure_incurred'];
				$logData['activity_completed_on']=$oldData['activity_completed_on'];
				$logData['activity_image1']=$oldData['activity_image1'];
				$logData['activity_image2']=$oldData['activity_image2'];
				$logData['activity_image3']=$oldData['activity_image3'];
				$logData['activity_image4']=$oldData['activity_image4'];
				$logData['activity_image5']=$oldData['activity_image5'];
				$logData['activity_delete_status']=$oldData['activity_delete_status'];
		
				$change_attributes = '';	
				if($oldData['activity_title']!= @$formData['activity_title']){
					$change_attributes .= '1,'; $logData['activity_delete_status']=@$formData['activity_title'];
				}
				if(strtotime($oldData['activity_start_date'])!= strtotime(@$formData['activity_start_date'])){
					$change_attributes .= '2,'; $logData['activity_start_date']=@$formData['activity_start_date'];
				}
				if(strtotime($oldData['activity_end_date'])!= strtotime(@$formData['activity_end_date'])){
					$change_attributes .= '3,'; $logData['activity_end_date']=@$formData['activity_end_date'];
				}
				if($oldData['activity_critical']!= @$formData['activity_critical']){
					$change_attributes .= '4,'; $logData['activity_critical']=@$formData['activity_critical'];
				}
				if($oldData['activity_progress']!= @$formData['activity_progress']){
					$change_attributes .= '5,'; $logData['activity_progress']=@$formData['activity_progress'];
				}
				if(!empty($oldData['activity_completed_on']) && strtotime($oldData['activity_completed_on'])!= strtotime(@$formData['activity_completed_on'])){
					$change_attributes .= '6,'; $logData['activity_completed_on']=@$formData['activity_completed_on'];
				}
				if(isset($formData['activity_image1'])){
					$change_attributes .= '7,'; $logData['activity_image1']=@$formData['activity_image1'];
				}
				if(isset($formData['activity_image2'])){
					$change_attributes .= '8,'; $logData['activity_image2']=@$formData['activity_image2'];
				}
				if(isset($formData['activity_image3'])){
					$change_attributes .= '9,'; $logData['activity_image3']=@$formData['activity_image3'];
				}
				if(isset($formData['activity_image4'])){
					$change_attributes .= '10,'; $logData['activity_image4']=@$formData['activity_image4'];
				}
				if(isset($formData['activity_image5'])){
					$change_attributes .= '11,'; $logData['activity_image5']=@$formData['activity_image5'];
				}
				if($oldData['activity_ref_id']!= @$formData['activity_ref_id']){
					$change_attributes .= '13,'; $logData['activity_ref_id']=@$formData['activity_ref_id'];
				}
				if($oldData['cost_allocated']!= @$formData['cost_allocated']){
					$change_attributes .= '16,'; $logData['cost_allocated']=@$formData['cost_allocated'];
				}
				if($oldData['expenditure_incurred']!= @$formData['expenditure_incurred']){
					$change_attributes .= '17,'; $logData['expenditure_incurred']=@$formData['expenditure_incurred'];
				}
				$logData['change_attributes']=trim($change_attributes, ',');
				$logData['remark_message']=@$this->input->post('remark_message');
				$logData['other_details']=activitySnapshot((object)$logData);
				$logData['created_on']=date("Y-m-d H:i:s");
				$logData['created_by']=$this->session->userdata('cv_user_id');
				$this->CommonMdl->insertRow($logData,'tbl_project_task_activity_log');
				######## Start Activity all type log here #############
				
				// Start storing activity update changes for message column of observation history
				$activity_update_message = '';
				$break = '';
				
				if($activity_data['activity_ref_id'] != $activity_exist_data->activity_ref_id || $activity_data['activity_title'] != $activity_exist_data->activity_title || strtotime($activity_data['activity_start_date']) != strtotime($activity_exist_data->activity_start_date) || strtotime($activity_data['activity_end_date']) != strtotime($activity_exist_data->activity_end_date)  || $activity_data['activity_critical'] != $activity_exist_data->activity_critical || $activity_data['activity_progress'] != $activity_exist_data->activity_progress || $activity_data['cost_allocated'] != $activity_exist_data->cost_allocated || $activity_data['expenditure_incurred'] != $activity_exist_data->expenditure_incurred || isset($activity_data['activity_image1']) || isset($activity_data['activity_image2']) || isset($activity_data['activity_image3']) || isset($activity_data['activity_image4']) || isset($activity_data['activity_image5'])){
					$break = '';
					$activity_update_message = 'updated ';

					if($activity_data['activity_ref_id'] != $activity_exist_data->activity_ref_id){

					if($activity_exist_data->activity_ref_id == ''){
						$activity_update_message.= 'Refrence Id from blank to '.$activity_data['activity_ref_id'].' ';
						$break = 'and ';

					}elseif($activity_data['activity_ref_id'] == ''){

					$activity_update_message.= 'Refrence Id from '.$activity_exist_data->activity_ref_id .' to blank ';
					$break = 'and ';

					}
					else{
					$activity_update_message.= 'Refrence Id from '.$activity_exist_data->activity_ref_id.' to '.$activity_data['activity_ref_id'].' ';
						$break = 'and ';

					}
					}

					if($activity_data['activity_title'] != $activity_exist_data->activity_title){
					$activity_update_message.= $break.'Activity Title from '.$activity_exist_data->activity_title.' to '.$activity_data['activity_title'].' ';
						$break = 'and ';
					}


					if(strtotime($activity_data['activity_start_date']) != strtotime($activity_exist_data->activity_start_date)){

					$activity_update_message.= $break.'Start date from '.date('d-m-Y', strtotime($activity_exist_data->activity_start_date)).' to '.date('d-m-Y', strtotime($activity_data['activity_start_date'])).' ';
						$break = 'and ';
					}

					if(strtotime($activity_data['activity_end_date']) != strtotime($activity_exist_data->activity_end_date)){

					$activity_update_message.= $break.'End date from '.date('d-m-Y', strtotime($activity_exist_data->activity_end_date)).' to '.date('d-m-Y', strtotime($activity_data['activity_end_date'])).' ';
						$break = 'and ';
					}

					if($activity_data['activity_critical'] != $activity_exist_data->activity_critical){
					$activity_update_message.= $break.' critical from '.$activity_exist_data->activity_critical.' to '.$activity_data['activity_critical'].' ';
						$break = 'and ';
					}

					if($activity_data['activity_progress'] != $activity_exist_data->activity_progress){
					$activity_update_message.= $break.'Progress from '.$activity_exist_data->activity_progress.' to '.$activity_data['activity_progress'].' ';
						$break = 'and ';


						 $lastUpdatedProgress = $this->CommonMdl->getRow('tbl_project_progress_updated','*',array('project_id'=>$activity->project_id)); 

						 if(!empty($lastUpdatedProgress)){
						 	$activity_progress_updated = array(
						 		'updated_on'=>date('Y-m-d H:i:s'),
						 		'updated_by'=>$this->session->userdata('cv_user_id')
						 	);
						 	$response =$this->CommonMdl->updateData($activity_progress_updated,array('id'=>$lastUpdatedProgress->id),'tbl_project_progress_updated');
						 }else{
							$activity_progress_updated = array(
								'project_id'=>$activity->project_id,
								'updated_on'=>date('Y-m-d H:i:s'),
								'updated_by'=>$this->session->userdata('cv_user_id')
							);
							$this->CommonMdl->insertRow($activity_progress_updated,'tbl_project_progress_updated');
						 }

					}
					if($activity_data['cost_allocated'] != $activity_exist_data->cost_allocated){
					$activity_update_message.= $break.'Cost Allocated from '.$activity_exist_data->cost_allocated.' to '.$activity_data['cost_allocated'].' ';
						$break = 'and ';
					}
					if($activity_data['expenditure_incurred'] != $activity_exist_data->expenditure_incurred){
					$activity_update_message.= $break.'Expenditure Incurred from '.$activity_exist_data->expenditure_incurred.' to '.$activity_data['expenditure_incurred'].' ';
						$break = 'and ';
					}
					

					// if(isset($activity_data['activity_image1']) || isset($activity_data['activity_image2']) || isset($activity_data['activity_image3']) || isset($activity_data['activity_image4']) || isset($activity_data['activity_image5'])){
					// $activity_update_message.= $break.'Activity image is updated ';
					// 	$break = 'and ';
					// }

					$image_count = 1;

					if(isset($activity_data['activity_image1']) || isset($activity_data['activity_image2']) || isset($activity_data['activity_image3']) || isset($activity_data['activity_image4']) || isset($activity_data['activity_image5'])){
						$break = $break.' Image ';
					}


					if(isset($activity_data['activity_image1']) ){

						$url = base_url(ACTIVITY_IMAGE."/".$activity_data['activity_image1']);
						$image_url = '<a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="'.$url.'">'.$activity_data['activity_image1'].'</a>';
						$activity_update_message.= $break." ".$image_url;
						$break = ', ';
						$image_count++;
					}

					if(isset($activity_data['activity_image2']) ){
							$url = base_url(ACTIVITY_IMAGE."/".$activity_data['activity_image2']);
							$image_url = '<a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="'.$url.'">'.$activity_data['activity_image2'].'</a>';
						$activity_update_message.= $break." ".$image_url;
							$break = ', ';
							$image_count++;
					}

					if(isset($activity_data['activity_image3']) ){
							$url = base_url(ACTIVITY_IMAGE."/".$activity_data['activity_image3']);
							$image_url = '<a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="'.$url.'">'.$activity_data['activity_image3'].'</a>';
						$activity_update_message.= $break." ".$image_url;
							$break = ', ';
							$image_count++;
					}

					if(isset($activity_data['activity_image4']) ){
							$url = base_url(ACTIVITY_IMAGE."/".$activity_data['activity_image4']);
							$image_url = '<a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="'.$url.'">'.$activity_data['activity_image4'].'</a>';
						$activity_update_message.= $break." ".$image_url;
							$break = ', ';
							$image_count++;
					}

					if(isset($activity_data['activity_image5']) ){
							$url = base_url(ACTIVITY_IMAGE."/".$activity_data['activity_image5']);
							$image_url = '<a class="activity_image" data-toggle="modal" data-target=".modal" target="_blank" href="'.$url.'">'.$activity_data['activity_image5'].'</a>';
						$activity_update_message.= $break." ".$image_url;
							$break = ', ';
							$image_count++;
					}




					if(empty($_POST['remark_message'])){
						$remark_data = array(
							'project_task_activity_id' => $this->input->post('project_task_activity_id'),
							'remark_message' => '',	
							'message' => $activity_update_message,		
							'remark_document' => '',
							'created_on' => date("Y-m-d H:i:s"),
							'updated_by' => $this->session->userdata('cv_user_id'),
						);
						$this->CommonMdl->insertRow($remark_data,'tbl_observation_history');

					}

				}

				// End storing activity update changes for message column of observation history

				$response =$this->CommonMdl->updateData($activity_data,array('project_task_activity_id'=>$this->input->post('project_task_activity_id')),'tbl_project_task_activity');
				if($response){
					$status = 1;

					$projectData = $this->CommonMdl->getRow('tbl_project','*',array('project_id'=>$oldData['project_id'])); 
					$conArray = array('department_id' => array($projectData->project_department_id));
					$physicalProgressArr = projectPhysicalProgressNew($oldData['project_id'], $conArray);
					
					$actualProgress = 0;
					$requiredPercentage = 0;
					$calculated_actual_end_date ='';
					$calculated_expectedEndDateValue ='';
					if(!empty($physicalProgressArr) && isset($physicalProgressArr[0])){
						$actualProgress =  number_format($physicalProgressArr[0]['actualProgress'], 2);
						$requiredPercentage = number_format($physicalProgressArr[0]['requiredPercentage'], 2);
						$calculated_actual_end_date =!empty($physicalProgressArr[0]['end'])?date('Y-m-d', $physicalProgressArr[0]['end']/1000)  : '';
						$calculated_expectedEndDateValue =!empty($physicalProgressArr[0]['expectedEndDateValue']) 
						? date('Y-m-d', strtotime($physicalProgressArr[0]['expectedEndDateValue'])) :  $progressArr[$physicalProgressArr[0]['p_id']]['actual_end_date'];
					}
					$projectUPdateArray=array(
						'physical_progress_last_updated_on'=>date('Y-m-d H:i:s'),
						'physical_progress_last_updated_by'=>$this->session->userdata('cv_user_id'),
						'physical_progress' =>$actualProgress,
						'requiredPhysicalPercentage' =>$requiredPercentage,
						'calculated_actual_end_date'=>$calculated_actual_end_date,
						'calculated_expectedEndDateValue'=>$calculated_expectedEndDateValue
					);
					$this->CommonMdl->updateData($projectUPdateArray,array('project_id'=>$oldData['project_id']),'tbl_project');

						// $progress_data = array(
						// 	'project_id'=>$activity->project_id,
						// 	'activity_id'=>$activity->project_task_activity_id,
						// 	'physical_progress' =>$actualProgress,
						//     'requiredPhysicalPercentage' =>$requiredPercentage,
						// 	'updated_on'=>date('Y-m-d H:i:s'),
						// 	'updated_by'=>$this->session->userdata('cv_user_id')
						// );
						// $this->CommonMdl->insertRow($progress_data,'tbl_project_progress_history');
						getActivityUpWardHierarchy($activity->project_task_activity_id);
					
					
					$message = 'Activity has been updated successfully.';
					#### Start Insert Notification data #######	
					$edit_activity_id = $this->input->post('project_task_activity_id');
					$activity_start_date = $this->input->post('activity_start_date');
					$activity_end_date = $this->input->post('activity_end_date');
					$activity_progress = trim($this->input->post('activity_progress'));
					$activity_title = trim($this->input->post('activity_title'));
					//echo "<br>";
					//echo $activity->activity_progress; die;
					if((strtotime($activity_start_date) != strtotime($activity->activity_start_date)) || (strtotime($activity_end_date) != strtotime($activity->activity_end_date)) || ($activity_progress != $activity->activity_progress || $activity->activity_title!=$activity_title)){
						$break = '';
						$notification_message = 'has updated the ';

						if($activity->activity_title!=$activity_title){
							$notification_message.= 'name from '.$activity->activity_title .' to '.$activity_title.' ';
							$break = 'and ';
						}else{
							$notification_message.=$activity->activity_title.' ';
						}

						if($activity_progress != $activity->activity_progress){ 
							//$notification_message.=$activity->activity_title.' ';
							$notification_message.= $break.'progress from '.$activity->activity_progress .'% to '.$activity_progress.'% ';
							$break = 'and ';
						}
						if((strtotime($activity_start_date) != strtotime($activity->activity_start_date))){ 
							//$notification_message.=$activity->activity_title.' ';
							$notification_message.= $break.'start date from '.date('d-m-Y', strtotime($activity->activity_start_date)) .' to '.date('d-m-Y', strtotime($activity_start_date)).' ';
							$break = 'and ';
						}
						if((strtotime($activity_end_date) != strtotime($activity->activity_end_date))){ 
							//$notification_message.=$activity->activity_title.' ';
							$notification_message.= $break.'end date from '.date('d-m-Y', strtotime($activity->activity_end_date)) .' to '.date('d-m-Y', strtotime($activity_end_date)).' ';
						}
						$notification_url = 'taskactivity/editactivity/'.encrypt($edit_activity_id);
						$notificationData = array(
							'notification_subject' => 'Updated actvity',
							'notification_message' => $notification_message,
							'notification_url' => $notification_url,
							'project_id' => $activity->project_id,
							'notification_for' => 'Activity',
							'created_on' => date("Y-m-d H:i:s"),
							'created_by' => $this->session->userdata('cv_user_id')
						);
						$notification_id = $this->CommonMdl->insertRow($notificationData,'tbl_notification');
						/*$notifyUserList =  $this->CommonMdl->getResult('tbl_user','user_id',array('agency_id'=> CPWD_AGENCY_ID,'user_id!='=>$this->session->userdata('cv_user_id'), 'user_status'=>'1', 'user_delete_status'=>'no'));*/
						$notifyUserList =  $this->CustomMdl->user_for_notification($activity->project_id,CPWD_AGENCY_ID);
						if(!empty($notifyUserList)){
							$user_notify_data = array();
							foreach($notifyUserList as $userVal){
								$user_notify_data[] = array(
									'user_id' => $userVal->user_id,
									'notification_id' => $notification_id,
									'read_status' => 0 );
								}
							$this->CommonMdl->insertinBatch($user_notify_data,'tbl_notification_recipient'); 
						}
					
					} 
					#### End Insert Notification data #######

					// Start Insert User activities in user audit log table
					$action_count = 0;
					$user_audit_log_message = '';
					$break = '';

					if($activity_data['activity_ref_id'] != $activity_exist_data->activity_ref_id || $activity_data['activity_title'] != $activity_exist_data->activity_title || strtotime($activity_data['activity_start_date']) != strtotime($activity_exist_data->activity_start_date) || strtotime($activity_data['activity_end_date']) != strtotime($activity_exist_data->activity_end_date) || $activity_data['activity_critical'] != $activity_exist_data->activity_critical || $activity_data['activity_progress'] != $activity_exist_data->activity_progress || $activity_data['cost_allocated'] != $activity_exist_data->cost_allocated || $activity_data['expenditure_incurred'] != $activity_exist_data->expenditure_incurred){
						$break = '';

						$user_audit_log_message = ' fields ';

						if($activity_data['activity_ref_id'] != $activity_exist_data->activity_ref_id){

							if($activity_exist_data->activity_ref_id == ''){
								$user_audit_log_message.= 'Refrence Id from blank to to '.$activity_data['activity_ref_id'].' ';
								$break = 'and ';
								$action_count++;

							}elseif($activity_data['activity_ref_id'] == ''){

								$user_audit_log_message.= 'Refrence Id from '.$activity_exist_data->activity_ref_id.' to blank ';
								$break = 'and ';
								$action_count++;

							}
							else{
								$user_audit_log_message.= 'Refrence Id from '.$activity_exist_data->activity_ref_id.' to '.$activity_data['activity_ref_id'].' ';
								$break = 'and ';
								$action_count++;

							}
						}

						if($activity_data['activity_title'] != $activity_exist_data->activity_title){
							$user_audit_log_message.= $break.'Activity Title from '.$activity_exist_data->activity_title.' to '.$activity_data['activity_title'].' ';
							$break = 'and ';
							$action_count++;
						}


						if(strtotime($activity_data['activity_start_date']) != strtotime($activity_exist_data->activity_start_date)){

							$user_audit_log_message.= $break.'Start date from '.date('d-m-Y', strtotime($activity_exist_data->activity_start_date)).' to '.date('d-m-Y', strtotime($activity_data['activity_start_date'])).' ';
							$break = 'and ';
							$action_count++;
						}

						if(strtotime($activity_data['activity_end_date']) != strtotime($activity_exist_data->activity_end_date)){

							$user_audit_log_message.= $break.'End date from '.date('d-m-Y', strtotime($activity_exist_data->activity_end_date)).' to '.date('d-m-Y', strtotime($activity_data['activity_end_date'])).' ';
							$break = 'and ';
							$action_count++;
						}

						if($activity_data['activity_critical'] != $activity_exist_data->activity_critical){
							$user_audit_log_message.= $break.' critical from '.$activity_exist_data->activity_critical.' to '.$activity_data['activity_critical'].' ';
							$break = 'and ';
							$action_count++;
						}

						if($activity_data['activity_progress'] != $activity_exist_data->activity_progress){
							if($activity_exist_data->activity_progress == '' || $activity_exist_data->activity_progress == null){ $activity_exist_data->activity_progress =0;}
							$user_audit_log_message.= $break.'Progress from '.$activity_exist_data->activity_progress.' to '.$activity_data['activity_progress'].' ';
							$break = 'and ';
							$action_count++;
						}
						if($activity_data['cost_allocated'] != $activity_exist_data->cost_allocated){
							if($activity_exist_data->cost_allocated == '' || $activity_exist_data->cost_allocated == null){ $activity_exist_data->cost_allocated =0; }
							$user_audit_log_message.= $break.'Cost Allocated from '.$activity_exist_data->cost_allocated.' to '.$activity_data['cost_allocated'].' ';
							$break = 'and ';
						}
						if($activity_data['expenditure_incurred'] != $activity_exist_data->expenditure_incurred){
							if($activity_exist_data->expenditure_incurred == '' || $activity_exist_data->expenditure_incurred == null){ $activity_exist_data->expenditure_incurred =0; }
							$user_audit_log_message.= $break.'Expenditure Incurred from '.$activity_exist_data->expenditure_incurred.' to '.$activity_data['expenditure_incurred'].' ';
							$break = 'and ';
						}
			

						$audit_log_msg = 'You have updated the '.$user_audit_log_message.' in the activity '.$activity_data['activity_title'];

						if($action_count < 2){
								$audit_log_msg = str_replace("fields","",$audit_log_msg);
							}


						$user_audit_log_data = array(
							'action_on' => 'Activity Progress',
							'action_type' => 'update',
							'action' => $audit_log_msg,
							'description' => json_encode($activity_data),
						);
			
						add_user_audit_log($user_audit_log_data);

					}

					
				}
				else{
					$status = 0;
					$message = 'Something Went Wrong';
				}
		}
		// Remark Insert
		if(isset($_POST['remark_message']) && !empty($_POST['remark_message']) && isset($_FILES['remark_document'])){
		
			if(isset($_FILES['remark_document'])){
				$remark_document = '';
				$this->upload->initialize(set_upload_options(OBSERVATION_DOCUMENT));
				if ($this->upload->do_upload('remark_document')){
					$remark_document= $this->upload->data();
				}
			}
			$remark_data = array(
				'project_task_activity_id' => $this->input->post('project_task_activity_id'),
				'remark_message' => trim($this->input->post('remark_message')),
				'message' => $activity_update_message,				
				'remark_document' => isset($remark_document['file_name'])?$remark_document['file_name']:'',
				'created_on' => date("Y-m-d H:i:s"),
				'updated_by' => $this->session->userdata('cv_user_id'),
			);
			$response1 = $this->CommonMdl->insertRow($remark_data,'tbl_observation_history');
				if($response1){
					$message .= '';
					#### Start Update notification reason data #######	
					if($notification_id!=''){
						$notificationData = array(
							'notification_other' => trim($this->input->post('remark_message')),
							'notification_doc' => isset($remark_document['file_name'])?$remark_document['file_name']:'',
							'created_by' => $this->session->userdata('cv_user_id')
						);
						$this->CommonMdl->updateData($notificationData, array('notification_id'=>$notification_id),'tbl_notification');
					}
					#### End Update notification reason data #######	
					
				}
				else{
					$message .= '';
				}
						
		}
		// $this->session->set_flashdata('message',$message);
		// $id =	encrypt($this->input->post('project_task_activity_id'));
		// redirect('Taskactivity/editactivity/'.$id);
		echo json_encode(array('status'=>$status,'message'=>$message));
		exit;
}



	
public function EditTaskList(){
	//$data['tasklist']=$this->CustomMdl->getTaskWithSubData();
	$data['user_projects'] =  $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
	$data['stage_list'] =  $this->CommonMdl->getResult('tbl_project_stage','*',array('stage_status'=> 1));	
	$this->load->view('EditTaskListView',$data);
}
	public function editTasksAjaxList(){
		$this->load->model('CustomMdl');
		$is_task='no';
		$data['taskList'] = array();
		$project_id=''; $project_stage_id=''; $project_track_id='';
		$project_id = $this->input->post('project_id');
		$project_stage_id = $this->input->post('project_stage_id');
		$project_track_id = $this->input->post('project_track_id');

		$inputArr['project_id']=$project_id;
		$inputArr['project_stage_id']=$project_stage_id;
		$inputArr['project_track_id']=$project_track_id;
		
		if($project_id!='' && $project_stage_id!=''){
			$data['taskList']=$this->CustomMdl->getTaskWithSubDataByProjectIdNew($inputArr);
			if(!empty($data['taskList']) && count($data['taskList'])> 0){
				$is_task='yes';
			}
		}
		$data['linkedProList'] = $this->CommonMdl->getDependenciesDetailByProId($project_id);
		$html['_html'] = $this->load->view('ajax/EditTaskListAjax',$data,true);
		$html['is_task'] = $is_task;
        return $this->output->set_content_type('application/json')->set_output(json_encode($html));
	}
	
	/* ============Tasks edit form here===============*/
	public function editTaskView(){
		$edit_enc_id = @$this->uri->segment(3);
		$edit_task_id = decrypt($edit_enc_id);
		$data=array();
		//$edit_task_id = 56;
		if($edit_task_id!=''){
			$ediTaskDetail = $this->CommonMdl->getRow('tbl_project_task','*',array('project_task_id'=>$edit_task_id));
			if(!empty($ediTaskDetail)){
				$data['edit_project_task_id'] = $ediTaskDetail->project_task_id;
				$data['edit_project_id'] = $ediTaskDetail->project_id;
				$data['edit_task_title'] = $ediTaskDetail->task_title;
				$data['edit_task_unit_of_measurement'] = $ediTaskDetail->task_unit_of_measurement;
				$data['edit_task_target'] = $ediTaskDetail->task_target;
				$data['edit_task_start_date'] = date('d-m-Y', strtotime($ediTaskDetail->task_start_date));
				$data['edit_task_end_date'] = date('d-m-Y', strtotime($ediTaskDetail->task_end_date));
				$data['edit_project_task_parent_id'] = $ediTaskDetail->project_task_parent_id;
				
				if($ediTaskDetail->project_task_parent_id != 0){
					$taskDetail = $this->CommonMdl->getRow('tbl_project_task','*',array('project_task_id'=>$ediTaskDetail->project_task_parent_id));
					$data['project_task_id_p'] = $taskDetail->project_task_id;
					$data['task_start_date_p'] = $taskDetail->task_start_date;
					$data['task_end_date_p'] = $taskDetail->task_end_date;
				}
				// print_data($data);
				$this->load->view('EditTaskView', $data);
			}else{
				redirect('dashboard/dashboardreporting');
			}
		}else{
			redirect('dashboard/dashboardreporting');
		}
	}
	
	/* ============Tasks update  here===============*/	
	public function update_bulk_task(){
		$this->load->model('CustomMdl');
		$res=json_encode(['error'=>0, 'row_no' => 0, 'message' => '0']);
		$task_id_arr = array();
		$user_id = @$this->session->userdata('cv_user_id');
		$edit_taskId = trim($this->input->post('edit_taskId'));
		$edit_taskParent = trim($this->input->post('edit_taskParent'));
		$task_edit_reason = trim($this->input->post('task_edit_reason'));
		$taskId = $this->input->post('taskId');
		$task = $this->input->post('task');
		$task_unit_of_measurement = $this->input->post('task_unit_of_measurement');
		$task_target = $this->input->post('task_target');
		$taskParent = $this->input->post('taskParent');
		$taskStartDate = $this->input->post('taskStartDate');
		$taskEndDate = $this->input->post('taskEndDate');
		$errorChecks = "";
		if($edit_taskId==''){
			$errorChecks = "Please select a project name";
		}
		if($errorChecks == ''){
			if(!empty($taskId)){
				$editTaskDetail =  $this->CommonMdl->getRow('tbl_project_task','*',array('project_task_id'=> $edit_taskId));
				
				$TaskParentDetail = $this->CommonMdl->getRow('tbl_project_task','*',array('project_task_id'=>@$editTaskDetail->project_task_parent_id));
				$subTaskList =  $this->CommonMdl->getResult('tbl_project_task','*',array('project_task_parent_id'=> $edit_taskId));
				$n=0;
				foreach($taskId as $key=>$topVal)
				{ 	$n = $n+1;
				
					if($task[$key]==''){ $res=json_encode(['error'=>1, 'row_no' => $taskId[$key], 'message' => 'Please enter task name']); $errorChecks = 'yes'; break; }
					if($taskStartDate[$key]=='' || $taskEndDate[$key]==''){ $res=json_encode(['error'=>1, 'row_no' => $taskId[$key], 'message' => 'Please select start date']); $errorChecks = 'yes'; break; }
					if(($n==1) && (!empty($subTaskList))){
						$taskStartDate_c = strtotime($taskStartDate[$key]);
						$taskEndDate_c = strtotime($taskEndDate[$key]);
						$task_start_date_sub = strtotime(@$subTaskList[0]->task_start_date); 	
						$task_end_date_sub = strtotime(@$subTaskList[0]->task_end_date);
						if(($task_start_date_sub < $taskStartDate_c) || ($task_end_date_sub > $taskEndDate_c)){
							$message = 'Start date should be less than '.date('d-m-Y', $task_start_date_sub).' & end date should be greater than '.date('d-m-Y', $task_end_date_sub);
							$res=json_encode(['error'=>1, 'row_no' => $taskId[$key], 'message' => $message]); $errorChecks = 'yes'; break; 
						}
					}
				
					if(!empty($TaskParentDetail)){ 
						$task_start_date_p = strtotime(@$TaskParentDetail->task_start_date); 	
						$task_end_date_p = strtotime(@$TaskParentDetail->task_end_date);
						$taskStartDate_c = strtotime($taskStartDate[$key]);
						$taskEndDate_c = strtotime($taskEndDate[$key]);
						
						if(($taskStartDate_c < $task_start_date_p) ||  ($taskStartDate_c > $task_end_date_p)){
							$message = 'Valid date range between '.date('d-m-Y', $task_start_date_p).' and '.date('d-m-Y', $task_end_date_p);
							$res=json_encode(['error'=>1, 'row_no' => $taskId[$key], 'message' => $message]); $errorChecks = 'yes'; break; 
						}
						if(($taskEndDate_c > $task_end_date_p)){
							$message = 'Valid date range between '.date('d-m-Y', $task_start_date_p).' and '.date('d-m-Y', $task_end_date_p);
							$res=json_encode(['error'=>1, 'row_no' => $taskId[$key], 'message' => $message]); $errorChecks = 'yes'; break; 
						}
					}
					
				}
				
				if($task_edit_reason == '' && $errorChecks == ''){
					$message = 'Please enter remarks';
					$res=json_encode(['error'=>1, 'row_no' => 0, 'message' => $message]); $errorChecks = 'yes';
				}
				
				if($errorChecks == ''){
					$this->db->trans_begin();
					$r_count=0; $task_edit_doc_name = '';
					foreach($taskId as $k=>$topVal)
					{ 	$r_count=$r_count + 1;
						if($r_count==1){
							#### Start Add task log data here #######
							$log_data = array(
								'project_task_id' => $editTaskDetail->project_task_id,
								'task_title' => $editTaskDetail->task_title,
								'task_unit_of_measurement' => $editTaskDetail->task_unit_of_measurement,
								'task_target' => $editTaskDetail->task_target,
								'task_edit_reason' => $editTaskDetail->task_edit_reason,
								'task_edit_doc' => $editTaskDetail->task_edit_doc,
								'task_start_date' => date("Y-m-d", strtotime($editTaskDetail->task_start_date)),
								'task_end_date' => date("Y-m-d", strtotime($editTaskDetail->task_end_date)),
								'created_on' => date("Y-m-d H:i:s"),
								'created_by' => $this->session->userdata('cv_user_id')
							);
							@$this->CommonMdl->insertRow($log_data,'tbl_task_edit_log');
							#### End Add task log data #######
							if(isset($_FILES['task_edit_doc'])){
								$this->upload->initialize(set_upload_options(TASK_DOCUMENT));
								if ($this->upload->do_upload('task_edit_doc')){
									$uploadDocArr = $this->upload->data();
									$task_edit_doc_name = $uploadDocArr['file_name'];
								}
							}
							$dataUpdate = array(
								'task_title' => $task[$k],
								'task_unit_of_measurement' => $task_unit_of_measurement[$k],
								'task_target' => $task_target[$k],
								'task_start_date' => date("Y-m-d", strtotime($taskStartDate[$k])),
								'task_end_date' => date("Y-m-d", strtotime($taskEndDate[$k])),
								'task_edit_reason' => $task_edit_reason,
								'task_edit_doc' => $task_edit_doc_name,
								'updated_on' => date("Y-m-d H:i:s"),
								'updated_by' => $this->session->userdata('cv_user_id')
							);
							$updateRes = $this->CommonMdl->updateData($dataUpdate,array('project_task_id'=>$edit_taskId),'tbl_project_task');
							if(!$updateRes){
								$res=json_encode(['error'=>1, 'row_no' => $taskId[$key], 'message' => 'Some technical issue please try again']); $errorChecks = 'yes'; break; 
							}
						}else{
							$data = array(
								'project_id' => $editTaskDetail->project_id,
								'project_track_id' => $editTaskDetail->project_track_id,
								'project_task_parent_id' => $editTaskDetail->project_task_parent_id,
								'task_title' => $task[$k],
								'task_start_date' => date("Y-m-d", strtotime($taskStartDate[$k])),
								'task_end_date' => date("Y-m-d", strtotime($taskEndDate[$k])),
								'created_on' => date("Y-m-d H:i:s"),
								'created_by' => $this->session->userdata('cv_user_id'),
								'updated_on' => date("Y-m-d H:i:s"),
								'updated_by' => $this->session->userdata('cv_user_id')
							);
							$insert_id =  $this->CommonMdl->insertRow($data,'tbl_project_task');
							if($insert_id){
								## For Custom sort order logic here ##
								$this->db->set('sort_order', 'sort_order+1', FALSE);
								$this->db->where('project_id', @$editTaskDetail->project_id);
								$this->db->where('project_track_id', @$editTaskDetail->project_track_id);
								$this->db->where('project_task_parent_id', @$editTaskDetail->project_task_parent_id);
								$this->db->where('task_delete_status', 'no');
								$this->db->where('sort_order >', @$editTaskDetail->sort_order);
								$this->db->update('tbl_project_task'); 
								//echo $this->db->last_query('tbl_project_task'); 
								//exit;
								$sort_order = @$editTaskDetail->sort_order;
								$sort_order = (($sort_order+$r_count)-1);
								$this->CommonMdl->updateData(array('sort_order' => $sort_order),array('project_task_id'=>$insert_id),'tbl_project_task');
								
							}
							
						}
					}
					#### Start Insert Notification data #######		
					
					if((@$task[0] != $editTaskDetail->task_title) || (strtotime(@$taskStartDate[0]) != strtotime($editTaskDetail->task_start_date)) || (strtotime(@$taskEndDate[0]) != strtotime($editTaskDetail->task_end_date))){
						//$notification_message = $editTaskDetail->task_title .'Updated taskd successfully.';
						$break = '';
						$notification_message = 'has updated the ';
						if(@$task[0] != $editTaskDetail->task_title){ 
							$notification_message.= 'name from '.$editTaskDetail->task_title .' to '.@$task[0].' ';
							$break = 'and ';
						}
						if(strtotime(@$taskStartDate[0]) != strtotime($editTaskDetail->task_start_date)){ 
							$notification_message.=$editTaskDetail->task_title.' ';
							$notification_message.= $break.'start date from '.date('d-m-Y', strtotime($editTaskDetail->task_start_date)) .' to '.date('d-m-Y', strtotime(@$taskStartDate[0])).' ';
							$break = 'and ';
						}
						if(strtotime(@$taskEndDate[0]) != strtotime($editTaskDetail->task_end_date)){ 
							$notification_message.=$editTaskDetail->task_title.' ';
							$notification_message.= $break.'end date from '.date('d-m-Y', strtotime($editTaskDetail->task_end_date)) .' to '.date('d-m-Y', strtotime(@$taskEndDate[0])).' ';
						}
						$notification_url = 'taskactivity/edittaskview/'.encrypt($edit_taskId);
						$notificationData = array(
							'notification_subject' => 'Updated task',
							'notification_message' => $notification_message,
							'notification_url' => $notification_url,
							'project_id' => $editTaskDetail->project_id,
							'notification_for' => 'Task',
							'notification_other' => $task_edit_reason,
							'notification_doc' => $task_edit_doc_name,
							'created_on' => date("Y-m-d H:i:s"),
							'created_by' => $this->session->userdata('cv_user_id')
						);
						$notification_id = $this->CommonMdl->insertRow($notificationData,'tbl_notification');
						
						/*$notifyUserList =  $this->CommonMdl->getResult('tbl_user','user_id',array('agency_id'=> CPWD_AGENCY_ID,'user_id !='=>$this->session->userdata('cv_user_id'), 'user_status'=>'1', 'user_delete_status'=>'no'));*/
						$notifyUserList =  $this->CustomMdl->user_for_notification($editTaskDetail->project_id,CPWD_AGENCY_ID);
						if(!empty($notifyUserList)){
							$user_notify_data = array();
							foreach($notifyUserList as $userVal){
								$user_notify_data[] = array(
									'user_id' => $userVal->user_id,
									'notification_id' => $notification_id,
									'read_status' => 0 );
								}
							$this->CommonMdl->insertinBatch($user_notify_data,'tbl_notification_recipient'); 
						}
					}
					#### End Insert Notification data #######
					
				}
				if($errorChecks == ''){
					// commit query heree---
					$this->db->trans_commit();
					echo $res;
					exit;
				}else{
					// roll back query here----
					$this->db->trans_rollback();
					echo $res;
					exit;
				}
			}else{
				echo json_encode(['error'=>1, 'row_no' => 0, 'message' => 'Please add atleast one task']);
				exit;
			}	
		}else{
			echo json_encode(['error'=>1, 'row_no' => 0, 'message' => $errorChecks]);
			exit;
		}
	}
	
	public function deleteTasks(){
		$this->load->model('CustomMdl');
		//print_data($_POST);
		$data = array(
				'task_delete_status' => 'yes',
				'updated_on' => date("Y-m-d H:i:s"),
				'updated_by' => $this->session->userdata('cv_user_id')
			);
			$Activitydata = array(
				'activity_delete_status' => 'yes',
				'updated_on' => date("Y-m-d H:i:s"),
				'updated_by' => $this->session->userdata('cv_user_id')
			);
			$data = $this->security->xss_clean($data);
			$Activitydata = $this->security->xss_clean($Activitydata);
			$_SESSION['task_ids'] = array();
			$all_sub_tasks_ids=$this->CustomMdl->all_sub_tasks_ids($this->input->post('project_task_id'));
			//print_data($all_sub_tasks_ids);
			$res=$this->CustomMdl->deleteTasksActicity($data,$all_sub_tasks_ids,'tbl_project_task');
			$this->CustomMdl->deleteTasksActicity($Activitydata,$all_sub_tasks_ids,'tbl_project_task_activity');
		/*	$res =$this->CommonMdl->updateData($data,array('project_task_id'=>$this->input->post('project_task_id')),'tbl_project_task');*/
			if($res){


		// Start Insert User activities in user audit log table
		$task = $this->CommonMdl->getRow('tbl_project_task','*',array('project_task_id'=>$this->input->post('project_task_id')));
		$sub_tasks = $this->CustomMdl->sub_tasks($this->input->post('project_task_id'));
		$task->sub_tasks = (array) $sub_tasks;

		$user_audit_log_data = array(
			'action_on' => 'Task',
			'action_type' => 'delete',
			'action' => 'You have deleted the task '.$task->task_title.'.',
			'description' => json_encode((array) $task),
		);
		add_user_audit_log($user_audit_log_data);
		// End Insert User activities in user audit log table


				echo json_encode(['status'=>1, 'message' => 'Task deleted successfully.']);
				exit;
			}
			else{
				echo json_encode(['status'=>1, 'message' => 'Something went wrong']);
				exit;
			}
	}
	
	
public function taskDependenciesPopup(){
		$this->load->model('CustomMdl');
		$data = array();
		$project_task_id = $this->input->post('task_id');
		$data['taskDetail']=$this->CustomMdl->getProjectTrackTaskByTaskID($project_task_id);		
		$data['dependentTaskList'] = $this->CommonMdl->getTaskDependenciesList(@$data['taskDetail']->project_task_id);
		$data['projects'] = $this->CommonMdl->getDependenciesDetailByProId(@$data['taskDetail']->project_id);
		// $data['stage_list'] =  $this->CommonMdl->getResult('tbl_project_stage','*',array('stage_status'=> 1));
		$html['_projects'] = '<option value="0">Select Project</option>';

		foreach ($data['projects'] as $key => $project) {
			$html['_projects'] .= '<option value="'.$project->project_id.'">'.$project->project_title.'</option>';
		}
		$html['_stages'] = '<option value="0">Select Stage</option>';
		// foreach ($data['stage_list'] as $key => $stage) {
		// 	$html['_stages'] .= '<option value="'.$stage->project_stage_id.'">'.$stage->stage_name.'</option>';
		// }		
		//$data['projects'] = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		// print_data($data);	
		$html['_header'] = $this->load->view('ajax/TaskDependenciesHeader',$data,true);
		$html['_body'] = $this->load->view('ajax/TaskDependenciesBody',$data,true);
        return $this->output->set_content_type('application/json')->set_output(json_encode($html));
	}


	public function taskandtrackdata(){
		$type = $this->input->post('type');
		$project_id = $this->input->post('project_id');
		$track_id = $this->input->post('track_id');
		$selectedTask = $this->input->post('selectedTask');
		$trackHTML = "";
		$taskHTML = 0;
		if($type=="TASKANDTRACK"){
			$tracks = $this->CommonMdl->getResult('tbl_project_track', '*', ['project_id' => $project_id]);
			$trackHTML = "<option>Select Track</option>";
			foreach ($tracks as $key => $track) {
				$trackHTML .= "<option value='".$track->project_track_id."'>".$track->project_track_title."</option>"; 
			}
			if(empty($tracks)){
				$trackHTML = 0;
				$tasks = $this->CommonMdl->getResult('tbl_project_task','*', ['project_id' => $project_id, 'task_delete_status' => 'no', 'project_task_parent_id' => '0']);
				$taskHTML = "<option>Select Task</option>";
				foreach ($tasks as $key => $task) {
					$taskHTML .= "<option value='".$task->project_task_id."'>".$task->task_title."</option>"; 
				}
			}
			$data['status'] = 1;
			$data['trackHTML'] = $trackHTML;
			$data['taskHTML'] = $taskHTML;
			echo json_encode($data);
		}else if($type=="TASK"){
			$tasks = $this->CommonMdl->getResult('tbl_project_task', '*', ['task_delete_status' => 'no', 'project_id' =>$project_id,'project_task_id !='=>$selectedTask],array('col_name'=>'sort_order','order'=>'asc'));
			$taskHTML = "<option>Select Task/Sub-Tasks</option>";
			foreach ($tasks as $key => $task) {
				$taskHTML .= "<option value='".$task->project_task_id."'>".$task->task_title."</option>"; 
			}
			$data['status'] = 1;
			$data['taskHTML'] = $taskHTML;
			echo json_encode($data);
		}else if($type=="TASKANDTRACKSTAGE"){
			$tasks = $this->CommonMdl->getMappedStage($project_id);
			$stages = [];
			foreach ($tasks as $key => $value) {
				$stage = $this->CommonMdl->getRow('tbl_project_stage', '*', ['project_stage_id' => $value->project_stage_id]);
				array_push($stages, $stage);
			}
			$taskHTML = "<option>Select Stage</option>";
			foreach ($stages as $key => $stage) {
				$taskHTML .= "<option value='".$stage->project_stage_id."' selected>".$stage->stage_name."</option>"; 
			}
			$data['status'] = 1;
			$data['stageHTML'] = $taskHTML;
			echo json_encode($data);
		}
	}


	    public function taskandtrackdatabystage(){
		$type = $this->input->post('type');
		$project_id = $this->input->post('project_id');
		$track_id = $this->input->post('track_id');
		$stage_id = $this->input->post('stage_id');
		$trackHTML = "";
		$taskHTML = 0;
		if($type=="TASKANDTRACK"){
			$tracks = $this->CommonMdl->getResult('tbl_project_track', '*', ['project_id' => $project_id]);
			$trackHTML = "<option>Select Track</option>";
			foreach ($tracks as $key => $track) {
				$trackHTML .= "<option value='".$track->project_track_id."'>".$track->project_track_title."</option>"; 
			}
			if(empty($tracks)){
				$trackHTML = 0;
				$tasks = $this->CommonMdl->getResult('tbl_project_task','*', ['project_id' => $project_id, 'task_delete_status' => 'no', 'project_task_parent_id' => '0']);
				$taskHTML = "<option>Select Task</option>";
				foreach ($tasks as $key => $task) {
					$taskHTML .= "<option value='".$task->project_task_id."'>".$task->task_title."</option>"; 
				}
			}
			$data['status'] = 1;
			$data['trackHTML'] = $trackHTML;
			$data['taskHTML'] = $taskHTML;
			echo json_encode($data);
		}else if($type=="TASK"){
			$tasks = $this->CommonMdl->getResult('tbl_project_task', '*', ['project_id'=>$project_id,'project_stage_id'=>$stage_id, 'task_delete_status' => 'no', 'project_task_parent_id' => '0']);
			// print_data($this->db->last_query());
			// print_data($tasks);
			
			$taskHTML = "<option>Select Task</option>";
			foreach ($tasks as $key => $task) {
				$taskHTML .= "<option value='".$task->project_task_id."'>".$task->task_title."</option>"; 
			}
			$data['status'] = 1;
			$data['taskHTML'] = $taskHTML;
			echo json_encode($data);
		}
	}


	public function save_task_dependencies()
	{

		// print_data($_POST);
	    $res = json_encode(['error' => 0, 'row_no' => 0, 'message' => '0']);
	    $user_id = @$this->session->userdata('cv_user_id');
	    $project_id = trim($this->input->post('project_id'));
	    $project_task_id = trim($this->input->post('project_task_id_new'));

	    $dependent_project_id_arr = $this->input->post('project');
	    $dependent_project_track_id_arr = $this->input->post('track');
	    $dependent_project_stage_id_arr = $this->input->post('stage');
	    $dependent_project_task_id_arr = $this->input->post('task');
		$flow_type_arr = $this->input->post('flow_type');
	    $unique_ref_arr = $this->input->post('unique_ref');
		
		//echo "<pre>"; print_r($_POST); die;
	    $errorChecks = "";
	    if ($project_id == '' || $project_task_id == '')
	    {
	        $errorChecks = "Something went wrong. Please reload page";
	    }
	    if ($errorChecks == '')
	    {
	        if (!empty($dependent_project_id_arr))
	        {
	            //$this->db->trans_begin();
	            $row_no = 0;
	            
				foreach ($dependent_project_id_arr as $k => $proVal)
	            {
	                if ($dependent_project_id_arr[$k] == '')
	                {
	                    $res = json_encode(['error' => 1, 'row_no' => $row_no, 'message' => 'Please remove extra rows']);
	                    $errorChecks = 'yes';
	                    break;
	                }
					$row_no = $row_no + 1;
				}	
				
				if ($errorChecks == '')
	            {
					$dependent_data = array();
					foreach ($dependent_project_id_arr as $k => $proVal)
					{
						$dependent_data = array(
							'project_id' => $project_id,
							'project_task_id' => $project_task_id,
							'dependent_project_id' => $dependent_project_id_arr[$k],
							'dependent_project_track_id' => $dependent_project_track_id_arr[$k],
							'dependent_project_stage_id' => 0,
							'dependent_project_task_id' => 0,
							'flow_type'=>$flow_type_arr,
							'created_on' => date("Y-m-d H:i:s") ,
							'created_by' => $this->session->userdata('cv_user_id')
						);
						$unq_ref_no = $unique_ref_arr[$k];
						
						#### Logic set for multiple task selected here ####
						$dependent_task_data = array();
						if(!empty($dependent_project_task_id_arr[$unq_ref_no])){
							foreach($dependent_project_task_id_arr[$unq_ref_no] as $key => $taskVal){	
								$dependent_task_data[] = array(
									'project_id' => $project_id,
									'project_task_id' => $project_task_id,
									'dependent_project_id' => $dependent_project_id_arr[$k],
									'dependent_project_track_id' => $dependent_project_track_id_arr[$k],
									'dependent_project_stage_id' => (empty($taskVal))?0:$dependent_project_stage_id_arr[$k],
									'dependent_project_task_id' => $taskVal,
									'flow_type'=>$flow_type_arr,
									'created_on' => date("Y-m-d H:i:s") ,
									'created_by' => $this->session->userdata('cv_user_id')
								);
							}	
						}
						if(!empty($dependent_task_data)){
							$this->CommonMdl->insertinBatch($dependent_task_data, 'tbl_project_task_dependencies');
						}else{
							$this->CommonMdl->insertRow($dependent_data, 'tbl_project_task_dependencies');
						}

					}	
				}	
	            if ($errorChecks == '')
	            {

					echo $res = json_encode(['error' => 0, 'row_no' => 0, 'message' => 'Task dependencies added successfully']);
	                exit;
	            }
	            else
	            {
	                echo $res;
	                exit;
	            }

	        }
	        else
	        {
	            echo json_encode(['error' => 1, 'row_no' => 0, 'message' => 'Please add atleast one']);
	            exit;
	        }
	    }
	    else
	    {
	        echo json_encode(['error' => 1, 'row_no' => 0, 'message' => $errorChecks]);
	        exit;
	    }
	}

#### Delete task dependencies data here ####
	public function remove_task_dependencies()
	{
	    if ($this->input->post('project_task_dependencies_id'))
	    {
	        $project_task_dependencies_id = $this->input->post('project_task_dependencies_id');
	        $res = $this->CommonMdl->deleteRecord('tbl_project_task_dependencies', array('project_task_dependencies_id' => $project_task_dependencies_id));
	        if ($res)
	        {
	            echo 'done';
	        }
	        else
	        {
	            echo 'fail';
	        }
		}
	}
	
	 public function check_unique_activity_ref_id(){

	 	//print_data($_POST);
      $cond = '';

     if($this->input->post('activity_ref_id') && $this->input->post('project_task_activity_id')==''){
        $cond = array('activity_ref_id' => $this->input->post('activity_ref_id'));
      }
       else if($this->input->post('activity_ref_id') && $this->input->post('project_task_activity_id')!=''){

        $cond = array('activity_ref_id' => $this->input->post('activity_ref_id'),'project_task_activity_id!=' => $this->input->post('project_task_activity_id'));

      }

      $res=$this->CommonMdl->fetchNumRows('tbl_project_task_activity',$cond,'');
     
      if($res>0){
        echo "1";
      }
      else{
        echo "2";
      }
    }
	
	public function addTaskFromPopup(){
		$this->load->model('CustomMdl');
		$data = array();
		$project_task_id = $this->input->post('task_id');
		$data['position'] = $this->input->post('position');
		$data['taskDetail'] = $this->CustomMdl->getProTrackTaskDetailsByTaskID($project_task_id);		
		$data['taskActivityCount'] = $this->CommonMdl->fetchNumRows('tbl_project_task_activity',array('project_task_id' => $project_task_id,'activity_delete_status=' => 'no'),'');
		$html['_html'] = $this->load->view('ajax/TaskAddPopupAjax',$data,true);
        return $this->output->set_content_type('application/json')->set_output(json_encode($html));
	}
	
	/* ============Popup Tasks bulk add/save heree===============*/	
	public function popup_save_bulk_task(){
		$res=json_encode(['error'=>0, 'row_no' => 0, 'message' => '0']);
		$task_id_arr = array();
		$user_id = @$this->session->userdata('cv_user_id');

		$position_on = $this->input->post('position_on');
		$taskId = $this->input->post('taskId');
		$task = $this->input->post('task');
		$task_unit_of_measurement = $this->input->post('task_unit_of_measurement');
		$task_target = $this->input->post('task_target'); 
		$taskParent = $this->input->post('taskParent');
		$taskStartDate = $this->input->post('taskStartDate');
		$taskEndDate = $this->input->post('taskEndDate');
		array_shift($taskId); array_shift($task); array_shift($taskParent); array_shift($taskStartDate); array_shift($taskEndDate);

		$edit_taskId = $this->input->post('edit_taskId');
		$editTaskDetail =  $this->CommonMdl->getRow('tbl_project_task','*',array('project_task_id'=> $edit_taskId));
				
		$errorChecks = "";
		if(empty($editTaskDetail)){
			$errorChecks = "Network issue reload page";
		}
		if($errorChecks == ''){
			if(!empty($taskId)){
				
				$project_id = @$editTaskDetail->project_id;
				$project_stage_id = @$editTaskDetail->project_stage_id;
				$project_track_id = @$editTaskDetail->project_track_id;
				$parentTaskDetail =  $this->CommonMdl->getRow('tbl_project_task','*',array('project_task_id'=> @$editTaskDetail->project_task_parent_id));
		
				$this->db->trans_begin();
				foreach($taskId as $k=>$topVal)
				{
					if($errorChecks != ''){ break;}
					if((!in_array($taskId[$k], $task_id_arr))){
						if($task[$k]==''){ $res=json_encode(['error'=>1, 'row_no' => $taskId[$k], 'message' => 'Please enter task name']); $errorChecks = 'yes'; break; }
						if($taskStartDate[$k]=='' || $taskEndDate[$k]==''){ $res=json_encode(['error'=>1, 'row_no' => $taskId[$k], 'message' => 'Please select start date']); $errorChecks = 'yes'; break; }
						$project_task_parent_id=0;
						if($taskParent[$k]=='01'){ 
							$project_task_parent_id = @$editTaskDetail->project_task_id; 
							if(!empty($editTaskDetail)){
								$task_start_date_p = strtotime(@$editTaskDetail->task_start_date); 	
								$task_end_date_p = strtotime(@$editTaskDetail->task_end_date);
								$taskStartDate_c = strtotime($taskStartDate[$k]);
								$taskEndDate_c = strtotime($taskEndDate[$k]);
								if(($taskStartDate_c < $task_start_date_p) || ($taskStartDate_c > $task_end_date_p) || ($taskEndDate_c > $task_end_date_p)){
									$res=json_encode(['error'=>1, 'row_no' => $taskId[$k], 'message' => 'Kindly select the date range between the above-selected date']); $errorChecks = 'yes'; break; 
								}
							}	
						}
						if($taskParent[$k]==''){ 
							$project_task_parent_id = @$editTaskDetail->project_task_parent_id; 
							if(!empty($parentTaskDetail)){
								$task_start_date_p = strtotime(@$parentTaskDetail->task_start_date); 	
								$task_end_date_p = strtotime(@$parentTaskDetail->task_end_date);
								$taskStartDate_c = strtotime($taskStartDate[$k]);
								$taskEndDate_c = strtotime($taskEndDate[$k]);
								if(($taskStartDate_c < $task_start_date_p) ||  ($taskStartDate_c > $task_end_date_p) || ($taskEndDate_c > $task_end_date_p)){
									$res=json_encode(['error'=>1, 'row_no' => $taskId[$k], 'message' => 'Kindly select the date range between the parent task date']); $errorChecks = 'yes'; break; 
								}
							}	
						}
						$data = array(
							'project_id' => $project_id,
							'project_stage_id' => $project_stage_id,
							'project_track_id' => $project_track_id,
							'project_task_parent_id' => $project_task_parent_id,
							'task_title' => $task[$k],
							'task_unit_of_measurement' => $task_unit_of_measurement[$k],
							'task_target' => $task_target[$k],
							'task_start_date' => date("Y-m-d", strtotime($taskStartDate[$k])),
							'task_end_date' => date("Y-m-d", strtotime($taskEndDate[$k])),
							'created_on' => date("Y-m-d H:i:s"),
							'created_by' => $this->session->userdata('cv_user_id'),
							'updated_on' => date("Y-m-d H:i:s"),
							'updated_by' => $this->session->userdata('cv_user_id')
						);
						$insert_id =  $this->CommonMdl->insertRow($data,'tbl_project_task');
						array_push($task_id_arr, $taskId[$k]);
						if($insert_id){
							if($taskParent[$k]==''){ 
								## For Custom sort order logic here ##
								$this->db->set('sort_order', 'sort_order+1', FALSE);
								$this->db->where('project_id', @$editTaskDetail->project_id);
								$this->db->where('project_track_id', @$editTaskDetail->project_track_id);
								$this->db->where('project_task_parent_id', @$editTaskDetail->project_task_parent_id);
								$this->db->where('task_delete_status', 'no');
								if($position_on=='Up'){
									$this->db->where('sort_order >=', @$editTaskDetail->sort_order);
								}else{
									$this->db->where('sort_order >', @$editTaskDetail->sort_order);
								}
								$this->db->update('tbl_project_task'); 
								$sort_order = @$editTaskDetail->sort_order;
								$sort_order = ($sort_order+1);
								if($position_on=='Up'){ $sort_order = @$editTaskDetail->sort_order; }
								$this->CommonMdl->updateData(array('sort_order' => $sort_order),array('project_task_id'=>$insert_id),'tbl_project_task');	
							}else{
								$this->CommonMdl->updateData(array('sort_order' => $insert_id),array('project_task_id'=>$insert_id),'tbl_project_task');
							}
						}
					}
					foreach($taskParent as $key=> $value)
					{
						if($value == $topVal)
						{	
							if((!in_array($taskId[$key], $task_id_arr))){
								$getData = $this->CommonMdl->getRow('tbl_project_task','*',array('created_by'=>$user_id, 'task_title'=>$task[$k], 'project_id'=>$project_id), array('col_name'=>'project_task_id','order'=>'desc'));
								$insert_id = 0;
								if($task[$key]==''){ $res=json_encode(['error'=>1, 'row_no' => $taskId[$key], 'message' => 'Please enter task name']); $errorChecks = 'yes'; break; }
								if($taskStartDate[$key]=='' || $taskEndDate[$key]==''){ $res=json_encode(['error'=>1, 'row_no' => $taskId[$key], 'message' => 'Please select start date']); $errorChecks = 'yes'; break; }
						
								if(!empty($getData)){ 
									$insert_id = @$getData->project_task_id; 	
									$task_start_date_p = strtotime(@$getData->task_start_date); 	
									$task_end_date_p = strtotime(@$getData->task_end_date);
									$taskStartDate_c = strtotime($taskStartDate[$key]);
									$taskEndDate_c = strtotime($taskEndDate[$key]);
									
									if(($taskStartDate_c < $task_start_date_p) ||  ($taskStartDate_c > $task_end_date_p) || ($taskEndDate_c > $task_end_date_p)){
										$res=json_encode(['error'=>1, 'row_no' => $taskId[$key], 'message' => 'Kindly select the date range between the above-selected date']); $errorChecks = 'yes'; break; 
									}
									if(($taskEndDate_c > $task_end_date_p)){
										$res=json_encode(['error'=>1, 'row_no' => $taskId[$key], 'message' => 'Kindly select the date range between the above-selected date']); $errorChecks = 'yes'; break; 
									}
								}
								$data = array(
									'project_id' => $project_id,
									'project_stage_id' => $project_stage_id,
									'project_track_id' => $project_track_id,
									'project_task_parent_id' => $insert_id,
									'task_title' => $task[$key],
									'task_unit_of_measurement' => $task_unit_of_measurement[$key],
							        'task_target' => $task_target[$key],
									'task_start_date' => date("Y-m-d", strtotime($taskStartDate[$key])),
									'task_end_date' => date("Y-m-d", strtotime($taskEndDate[$key])),
									'created_on' => date("Y-m-d H:i:s"),
									'created_by' => $this->session->userdata('cv_user_id'),
									'updated_on' => date("Y-m-d H:i:s"),
									'updated_by' => $this->session->userdata('cv_user_id')
								);
								$insert_id_2 =  $this->CommonMdl->insertRow($data,'tbl_project_task');
								array_push($task_id_arr, $taskId[$key]);
								if($insert_id){
									$this->CommonMdl->updateData(array('sort_order' => $insert_id_2),array('project_task_id'=>$insert_id_2),'tbl_project_task');
								}
							}	
						}
					}
					
				}
				/*
				// $resDecode = json_decode($res);
				// $resDecode->error;
				*/

		// Start Insert User activities in user audit log table
		$tasks_count = 0;
		$project = $this->CommonMdl->getRow('tbl_project','project_title',array('project_id'=>$project_id));
		$tasks_count = count($taskParent);	
		$tasks_count_msg = '';
		if($tasks_count > 1){
			$tasks_count_msg = $tasks_count.' tasks ';
		}else{
			$tasks_count_msg = $tasks_count.' task ';
		}

		$user_audit_log_data = array(
			'action_on' => 'Task',
			'action_type' => 'create',
			'action' => 'You have created '.$tasks_count_msg.' in the project '.$project->project_title.'.',
			'description' => 'You have created '.$tasks_count_msg.' in the project '.$project->project_title.'.',
		);
		add_user_audit_log($user_audit_log_data);
		// End Insert User activities in user audit log table

				if($errorChecks == ''){
					// commit query heree---
					$this->db->trans_commit();
					echo $res;
					exit;
				}else{
					// roll back query here----
					$this->db->trans_rollback();
					echo $res;
					exit;
				}
			
			}else{
				echo json_encode(['error'=>1, 'row_no' => 0, 'message' => 'Please add atleast one task']);
				exit;
			}	
		}else{
			echo json_encode(['error'=>1, 'row_no' => 0, 'message' => $errorChecks]);
			exit;
		}
	}
	
	public function delete_image(){
		$project_task_activity_id = $this->input->post('project_task_activity_id');
		$image_no = $this->input->post('image_no');
		$image_name = $this->input->post('image_name');
		$image_orig_name = $this->input->post('image_orig_name');
		$data = array(
			$image_name => '',
			'updated_on' => date("Y-m-d H:i:s"),
			'updated_by' => $this->session->userdata('cv_user_id')
		);
		//print_data($data);
		$url = base_url(ACTIVITY_IMAGE."/".$image_orig_name);
		$image_url = '<a class="activity_image" data-toggle="modal" data-target=".modal" href="'.$url.'">'.$image_orig_name.'</a>';
		$message= 'deleted Image '.$image_url;
		$remark_data = array(
			'project_task_activity_id' => $project_task_activity_id,
			'remark_message' =>'' ,
			'message' => $message,
			'created_on' => date("Y-m-d H:i:s"),
			'updated_by' => $this->session->userdata('cv_user_id'),
		);
		//print_data($remark_data);
		$this->CommonMdl->insertRow($remark_data,'tbl_observation_history');
		
			$res  = $this->CommonMdl->updateData($data,array('project_task_activity_id'=>$project_task_activity_id),'tbl_project_task_activity');
			$this->CommonMdl->deleteRecord('tbl_task_activity_image_log',array('project_task_activity_id'=>$project_task_activity_id,'image_no'=>$image_no));

			  if ($res)
	            {
					echo  json_encode(['status' => 1, 'message' => 'Image deleted successfully']);
	                exit;
	            }
	            else{
	            	echo  json_encode(['status' => 0, 'message' => 'Some error occurred']);
	                exit;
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
		if($edit_taskId==''){
			$using='form_post';
			$edit_taskId = trim($this->input->post('edit_taskId'));
		}
		if($taskStartDate==''){
			$taskStartDate = $this->input->post('taskStartDate');
		}
		if($taskEndDate==''){
			$taskEndDate = $this->input->post('taskEndDate');
		}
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
			$html['_html'] = $this->load->view('ajax/ImpactedTaskActivityListAjax',$data,true);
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
	
	Public function update_bulk_task_new(){
		$this->load->model('CustomMdl');
		$res=json_encode(['error'=>0, 'row_no' => 0, 'message' => '0']);
		$task_id_arr = array();
		$user_id = @$this->session->userdata('cv_user_id');
		$edit_taskId = trim($this->input->post('edit_taskId'));
		$edit_taskParent = trim($this->input->post('edit_taskParent'));
		$task_edit_reason = trim($this->input->post('task_edit_reason'));
		$taskId = $this->input->post('taskId');
		$task = $this->input->post('task');
		$task_unit_of_measurement = $this->input->post('task_unit_of_measurement');
		$task_target = $this->input->post('task_target'); 
		$taskParent = $this->input->post('taskParent');
		$taskStartDate = $this->input->post('taskStartDate');
		$taskEndDate = $this->input->post('taskEndDate');
		$errorChecks = "";
		if($edit_taskId==''){
			$errorChecks = "Please select a project name";
		}
		if($errorChecks == ''){
			$log_batch_id = strtotime(date('Y-m-d H:i:s'));
			$r_count=1; $task_edit_doc_name = ''; $timeline_status = 'void';
			$editTaskDetail =  $this->CommonMdl->getRow('tbl_project_task','*',array('project_task_id'=> $edit_taskId));
			
				#### Start Add task log data here #######
				$log_data = array(
					'project_task_id' => $editTaskDetail->project_task_id,
					'task_title' => $editTaskDetail->task_title,
					'task_unit_of_measurement' => $editTaskDetail->task_unit_of_measurement,
					'task_target' => $editTaskDetail->task_target,
					'task_edit_reason' => $editTaskDetail->task_edit_reason,
					'task_edit_doc' => $editTaskDetail->task_edit_doc,
					'task_start_date' => date("Y-m-d", strtotime($editTaskDetail->task_start_date)),
					'task_end_date' => date("Y-m-d", strtotime($editTaskDetail->task_end_date)),
					'created_on' => date("Y-m-d H:i:s"),
					'created_by' => $this->session->userdata('cv_user_id')
				);
				@$this->CommonMdl->insertRow($log_data,'tbl_task_edit_log');
				
				$current_log_data = array(
					'task_id' => $editTaskDetail->project_task_id,
					'title' => $editTaskDetail->task_title,
					'task_unit_of_measurement' => $editTaskDetail->task_unit_of_measurement,
					'task_target' => $editTaskDetail->task_target,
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
				
				if(isset($_FILES['task_edit_doc'])){
					$this->upload->initialize(set_upload_options(TASK_DOCUMENT));
					if ($this->upload->do_upload('task_edit_doc')){
						$uploadDocArr = $this->upload->data();
						$task_edit_doc_name = $uploadDocArr['file_name'];
					}
				}
				## Task timeline change then insert data into timeline approval table ##
				$cv_agency_id = @$this->session->userdata('cv_agency_id');
				//if($cv_agency_id==36){ $cv_agency_id=34;}
				if(!in_array($cv_agency_id, CPWD_AGENCY_ID) && ((strtotime(@$taskStartDate) != strtotime($editTaskDetail->task_start_date)) || (strtotime(@$taskEndDate) != strtotime($editTaskDetail->task_end_date))))
				{
					$timeline_status = 'pending';
					$timelineAprRegtData = array(
						'project_id' => $editTaskDetail->project_id,
						'project_track_id' => $editTaskDetail->project_track_id,
						'task_activity_id' => $editTaskDetail->project_task_id,
						'type' => 'task',
						'title' => $editTaskDetail->task_title,
						'task_unit_of_measurement' => $editTaskDetail->task_unit_of_measurement,
					    'task_target' => $editTaskDetail->task_target,
						'old_start_date' => date("Y-m-d", strtotime($editTaskDetail->task_start_date)),
						'old_end_date' => date("Y-m-d", strtotime($editTaskDetail->task_end_date)),
						'new_start_date' => date("Y-m-d", strtotime($taskStartDate)),
						'new_end_date' => date("Y-m-d", strtotime($taskEndDate)),
						'edit_reason' => $task_edit_reason,
						'edit_doc' => $task_edit_doc_name,
						'created_on' => date("Y-m-d H:i:s"),
						'created_by' => $this->session->userdata('cv_user_id'),
						'updated_on' => date("Y-m-d H:i:s"),
						'updated_by' => $this->session->userdata('cv_user_id')
					);
					$timelineId = @$this->CommonMdl->insertRow($timelineAprRegtData,'tbl_timeline_approval');
					if(!$timelineId){
						$res=json_encode(['error'=>1, 'row_no' => 0, 'message' => 'Some technical issue please try again']); $errorChecks = 'yes';  
					}
				}else{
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
									'task_unit_of_measurement' => $impVal['task_unit_of_measurement'],
									'task_target' => $impVal['task_target'],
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
						if(!empty(@$impactedData['impacted_activity_arr'])){
							$m=0;
							$activity_log_data=array();
							foreach($impactedData['impacted_activity_arr'] as $impVal){ $m = $m+1;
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
					
							//if(!empty($activity_log_data)) @$this->CommonMdl->insertinBatch($activity_log_data,'tbl_task_activity_timeline_log');
						}
					}
					
					$dataUpdate = array(
						'task_title' => $task,
						'task_unit_of_measurement' => $task_unit_of_measurement,
						'task_target' => $task_target,
						'task_start_date' => date("Y-m-d", strtotime($taskStartDate)),
						'task_end_date' => date("Y-m-d", strtotime($taskEndDate)),
						'task_edit_reason' => $task_edit_reason,
						'task_edit_doc' => $task_edit_doc_name,
						'updated_on' => date("Y-m-d H:i:s"),
						'updated_by' => $this->session->userdata('cv_user_id')
					);
					$updateRes = $this->CommonMdl->updateData($dataUpdate,array('project_task_id'=>$edit_taskId),'tbl_project_task');
					if(!$updateRes){
						$res=json_encode(['error'=>1, 'row_no' => 0, 'message' => 'Some technical issue please try again']); $errorChecks = 'yes'; 
					}
				}	
			
			#### Start Insert Notification data #######		
					
			if((@$task != $editTaskDetail->task_title) || (strtotime(@$taskStartDate) != strtotime($editTaskDetail->task_start_date)) || (strtotime(@$taskEndDate) != strtotime($editTaskDetail->task_end_date))){
				//$notification_message = $editTaskDetail->task_title .'Updated taskd successfully.';
				$break = '';
				$notification_message = 'has updated the ';
				if(@$task != $editTaskDetail->task_title){ 
					$notification_message.= 'name from '.$editTaskDetail->task_title .' to '.@$task[0].' ';
					$break = 'and ';
				}else{
					$notification_message.=$editTaskDetail->task_title .' ';
				}
				if(strtotime(@$taskStartDate) != strtotime($editTaskDetail->task_start_date)){ 
					//$notification_message.=$editTaskDetail->task_title.' ';
					$notification_message.= $break.'start date from '.date('d-m-Y', strtotime($editTaskDetail->task_start_date)) .' to '.date('d-m-Y', strtotime(@$taskStartDate)).' ';
					$break = 'and ';
				}
				if(strtotime(@$taskEndDate) != strtotime($editTaskDetail->task_end_date)){ 
					//$notification_message.=$editTaskDetail->task_title.' ';
					$notification_message.= $break.'end date from '.date('d-m-Y', strtotime($editTaskDetail->task_end_date)) .' to '.date('d-m-Y', strtotime(@$taskEndDate)).' ';
				}
				$notification_url = 'taskactivity/edittaskview/'.encrypt($edit_taskId);
				$notificationData = array(
					'notification_subject' => 'Updated task',
					'notification_message' => $notification_message,
					'notification_url' => $notification_url,
					'project_id' => $editTaskDetail->project_id,
					'notification_for' => 'Task',
					'notification_other' => $task_edit_reason,
					'notification_doc' => $task_edit_doc_name,
					'timeline_status' => $timeline_status,
					'timeline_approval_id' => (isset($timelineId)) ? $timelineId : 0,
					'created_on' => date("Y-m-d H:i:s"),
					'created_by' => $this->session->userdata('cv_user_id')
				);
				$notification_id = $this->CommonMdl->insertRow($notificationData,'tbl_notification');
				
				/*$notifyUserList =  $this->CommonMdl->getResult('tbl_user','user_id',array('agency_id'=> CPWD_AGENCY_ID,'user_id !='=>$this->session->userdata('cv_user_id'), 'user_status'=>'1', 'user_delete_status'=>'no'));*/
				$notifyUserList =  $this->CustomMdl->user_for_notification($editTaskDetail->project_id,CPWD_AGENCY_ID);
				if(!empty($notifyUserList)){
					$user_notify_data = array();
					foreach($notifyUserList as $userVal){
						$user_notify_data[] = array(
							'user_id' => $userVal->user_id,
							'notification_id' => $notification_id,
							'read_status' => 0 );
						}
					$this->CommonMdl->insertinBatch($user_notify_data,'tbl_notification_recipient'); 
				}
			}
			#### End Insert Notification data #######
			if($errorChecks == ''){
				// commit query heree---
				//$this->db->trans_commit();
				if($timeline_status == 'pending'){ $msg = 'Request to update timeline has been submitted successfully.';}else{ $msg = 'Timeline has been updated successfully.'; }

			
				$project = $this->CommonMdl->getRow('tbl_project','project_title',array('project_id'=>$editTaskDetail->project_id));

				$user_audit_log_action = '';
				$action_count = 0;
				if($editTaskDetail->task_title != $task || strtotime($editTaskDetail->task_start_date) != strtotime($taskStartDate) || strtotime($editTaskDetail->task_end_date) != strtotime($taskEndDate)){ 

					$break = '';
					$user_audit_log_action = ' fields ';

					if($editTaskDetail->task_title != $task){
						$user_audit_log_action.= $break.'Name from '.$editTaskDetail->task_title .' to '.$task.' ';
						$break = 'and ';
						$action_count++;
					}
				if(strtotime($editTaskDetail->task_start_date) != strtotime($taskStartDate)){
					$user_audit_log_action.= $break.'Start date from '.date('d-m-Y', strtotime($editTaskDetail->task_start_date)) .' to '.$taskStartDate.' ';
					$break = 'and ';
					$action_count++;
				}

				if(strtotime($editTaskDetail->task_end_date) != strtotime($taskEndDate)){
					$user_audit_log_action.= $break.'End date from '.date('d-m-Y', strtotime($editTaskDetail->task_end_date)) .' to '.$taskEndDate.' ';
					$break = 'and ';
					$action_count++;
				}
				}


			if($timeline_status == 'pending'){
				$timeline_msg = 'You have request to update task timeline ';
				
			}
			else{ 
					$timeline_msg = 'You have updated task timeline ';
				 }

			$audit_log_msg = $timeline_msg.$user_audit_log_action.' in the task '.$editTaskDetail->task_title.' of the project '.$project->project_title;

			if($action_count < 2){
				$audit_log_msg = str_replace("fields","",$audit_log_msg);
			}


				$user_audit_log_data = array(
					'action_on' => 'Task',
					'action_type' => 'update',
					'action' => $audit_log_msg,
					'description' => $audit_log_msg,
				);
				add_user_audit_log($user_audit_log_data);
				echo $res=json_encode(['error'=>0, 'row_no' => 0, 'message' => $msg]);
				exit;
			}else{
				echo $res;
				exit;
			}
		}else{
			echo json_encode(['error'=>1, 'row_no' => 0, 'message' => $errorChecks]);
			exit;
		}
	}
	
	
	
/* ============Activity timeline edit here===============*/
	public function editActiveTimeLine(){
		$project_task_activity_id = @$this->uri->segment(3);
		$project_task_activity_id = decrypt($project_task_activity_id);
		$data=array();
		//$edit_task_id = 56;
		if($project_task_activity_id!=''){
			$data['activityDetail'] = $this->CommonMdl->getRow('tbl_project_task_activity','*',array('project_task_activity_id'=>$project_task_activity_id));
			
			//echo "<pre>"; print_r($data['activityDetail']); die;
			if(!empty($data['activityDetail'])){
				$this->load->view('EditActivityTimeLineView', $data);
			}else{
				redirect('dashboard/dashboardreporting');
			}
		}else{
			redirect('dashboard/dashboardreporting');
		}
	}
	
	public function impactedTaskOnlyByActId($edit_activityId='', $taskStartDate='', $taskEndDate=''){
		$data=array(); $using='class';
		
		if($edit_activityId==''){
			$using='form_post';
			$edit_activityId = trim($this->input->post('edit_taskId'));
		}
		if($taskStartDate==''){
			$taskStartDate = $this->input->post('taskStartDate');
		}
		if($taskEndDate==''){
			$taskEndDate = $this->input->post('taskEndDate');
		}
		$editActivityDetail =  $this->CommonMdl->getRow('tbl_project_task_activity','*',array('project_task_activity_id'=>$edit_activityId));
		$edit_taskId = $editActivityDetail->project_task_id;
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
			$html['_html'] = $this->load->view('ajax/ImpactedTaskListAjax',$data,true);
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
	
	Public function updateActivityTimeLine(){
		$this->load->model('CustomMdl');
		$res=json_encode(['error'=>0, 'row_no' => 0, 'message' => '0']);
		$task_id_arr = array();
		$user_id = @$this->session->userdata('cv_user_id');
		$edit_activityId = trim($this->input->post('edit_taskId'));
		$task_edit_reason = trim($this->input->post('task_edit_reason'));

		$unit_of_measurement = $this->input->post('unit_of_measurement');
		$target_value = $this->input->post('target_value');

		$taskStartDate = $this->input->post('taskStartDate');
		$taskEndDate = $this->input->post('taskEndDate');

		$errorChecks = "";
		if($edit_activityId==''){
			$errorChecks = "Please try again some technical issue";
		}
		if($errorChecks == ''){
			$task_edit_doc_name = ''; $timeline_status = 'void';
			$log_batch_id = strtotime(date('Y-m-d H:i:s'));
			//$editTaskDetail =  $this->CommonMdl->getRow('tbl_project_task','*',array('project_task_id'=> $edit_taskId));
			$editActivityDetail = $this->CommonMdl->getRow('tbl_project_task_activity','*',array('project_task_activity_id'=>$edit_activityId));
			
				#### Start Add activity log data here #######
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
				
				if(isset($_FILES['task_edit_doc'])){
					$this->upload->initialize(set_upload_options(TASK_DOCUMENT));
					if ($this->upload->do_upload('task_edit_doc')){
						$uploadDocArr = $this->upload->data();
						$task_edit_doc_name = $uploadDocArr['file_name'];
					}
				}
				
				## Task timeline change then insert data into timeline approval table ##
				$cv_agency_id = @$this->session->userdata('cv_agency_id');
				//if($cv_agency_id==36){ $cv_agency_id=34;}

				if( !in_array($cv_agency_id, CPWD_AGENCY_ID) && ((strtotime(@$taskStartDate) != strtotime($editActivityDetail->activity_start_date)) || (strtotime(@$taskEndDate) != strtotime($editActivityDetail->activity_end_date))))
				{
					$timeline_status = 'pending';
					$timelineAprRegtData = array(
						'project_id' => $editActivityDetail->project_id,
						'project_track_id' => $editActivityDetail->project_track_id,
						'task_activity_id' => $editActivityDetail->project_task_activity_id,
						'type' => 'activity',
						'title' => $editActivityDetail->activity_title,
						'old_start_date' => date("Y-m-d", strtotime($editActivityDetail->activity_start_date)),
						'old_end_date' => date("Y-m-d", strtotime($editActivityDetail->activity_end_date)),
						'new_start_date' =>  date('Y-m-d', strtotime($taskStartDate)),
						'new_end_date' =>  date('Y-m-d', strtotime($taskEndDate)),
						'edit_reason' => trim($task_edit_reason),
						'edit_doc' => $task_edit_doc_name,
						'created_on' => date("Y-m-d H:i:s"),
						'created_by' => $this->session->userdata('cv_user_id'),
						'updated_on' => date("Y-m-d H:i:s"),
						'updated_by' => $this->session->userdata('cv_user_id')
					);
					$timelineId = @$this->CommonMdl->insertRow($timelineAprRegtData,'tbl_timeline_approval');
					if(!$timelineId){
						$res=json_encode(['error'=>1, 'row_no' => 0, 'message' => 'Some technical issue please try again']); $errorChecks = 'yes';  
					}
				}else{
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
									if(!empty($task_log_data[$n]))@$this->CommonMdl->insertRow($task_log_data[$n],'tbl_task_activity_timeline_log');
								
								}	
							}
							//if(!empty($task_log_data))$this->CommonMdl->insertinBatch($task_log_data,'tbl_task_activity_timeline_log');	 
						}	
					}
					
					$dataUpdate = array(
						'unit_of_measurement'=>$unit_of_measurement,
						'target_value'=>$target_value,
						'activity_start_date' => date("Y-m-d", strtotime($taskStartDate)),
						'activity_end_date' => date("Y-m-d", strtotime($taskEndDate)),
						'updated_on' => date("Y-m-d H:i:s"),
						'updated_by' => $this->session->userdata('cv_user_id')
					);
					$updateRes = $this->CommonMdl->updateData($dataUpdate,array('project_task_activity_id'=>$edit_activityId),'tbl_project_task_activity');
					if(!$updateRes){
						$res=json_encode(['error'=>1, 'row_no' => 0, 'message' => 'Some technical issue please try again']); $errorChecks = 'yes'; 
					}
				}	
			
				#### Start Insert Notification data #######	
				$edit_activity_id = $edit_activityId;
				$activity_start_date = $taskStartDate;
				$activity_end_date = $taskEndDate;
				if((strtotime($activity_start_date) != strtotime($editActivityDetail->activity_start_date)) || (strtotime($activity_end_date) != strtotime($editActivityDetail->activity_end_date))){
					$break = '';
					$notification_message = 'has updated the ';
					$notification_message.=$editActivityDetail->activity_title .' ';
					if((strtotime($activity_start_date) != strtotime($editActivityDetail->activity_start_date))){ 
						//$notification_message.=$editActivityDetail->activity_title.' ';
						$notification_message.= $break.'start date from '.date('d-m-Y', strtotime($editActivityDetail->activity_start_date)) .' to '.date('d-m-Y', strtotime($activity_start_date)).' ';
						$break = 'and ';
					}
					if((strtotime($activity_end_date) != strtotime($editActivityDetail->activity_end_date))){ 
						//$notification_message.=$editActivityDetail->activity_title.' ';
						$notification_message.= $break.'end date from '.date('d-m-Y', strtotime($editActivityDetail->activity_end_date)) .' to '.date('d-m-Y', strtotime($activity_end_date)).' ';
					}
					$notification_url = 'taskactivity/editactivity/'.encrypt($edit_activity_id);
					$notificationData = array(
						'notification_subject' => 'Updated actvity',
						'notification_message' => $notification_message,
						'notification_url' => $notification_url,
						'project_id' => $editActivityDetail->project_id,
						'notification_for' => 'Activity',
						'notification_other' => $task_edit_reason,
						'timeline_status' => $timeline_status,
						'timeline_approval_id' => (isset($timelineId)) ? $timelineId : 0,
						'created_on' => date("Y-m-d H:i:s"),
						'created_by' => $this->session->userdata('cv_user_id')
					);
					$notification_id = $this->CommonMdl->insertRow($notificationData,'tbl_notification');
					
					/*$notifyUserList =  $this->CommonMdl->getResult('tbl_user','user_id',array('agency_id'=> CPWD_AGENCY_ID,'user_id!='=>$this->session->userdata('cv_user_id'), 'user_status'=>'1', 'user_delete_status'=>'no'));*/
					$notifyUserList =  $this->CustomMdl->user_for_notification($editActivityDetail->project_id,CPWD_AGENCY_ID);
					if(!empty($notifyUserList)){
						$user_notify_data = array();
						foreach($notifyUserList as $userVal){
							$user_notify_data[] = array(
								'user_id' => $userVal->user_id,
								'notification_id' => $notification_id,
								'read_status' => 0 );
							}
						$this->CommonMdl->insertinBatch($user_notify_data,'tbl_notification_recipient'); 
					}
				
				} 
			#### End Insert Notification data #######		

			if($errorChecks == ''){
				// commit query heree---
				//$this->db->trans_commit();
				if($timeline_status == 'pending'){ $msg = 'Request to update Activity has been submitted successfully.';}else{ $msg = 'Timeline has been updated successfully.'; }

				$project = $this->CommonMdl->getRow('tbl_project','project_title',array('project_id'=>$editActivityDetail->project_id));

				$user_audit_log_action = '';
				$action_count = 0;
				$edit_activity_id = $edit_activityId;
				$activity_start_date = $taskStartDate;
				$activity_end_date = $taskEndDate;
				if((strtotime($activity_start_date) != strtotime($editActivityDetail->activity_start_date)) || (strtotime($activity_end_date) != strtotime($editActivityDetail->activity_end_date))){ 

					$break = '';
					$user_audit_log_action = ' fields ';

					if((strtotime($activity_start_date) != strtotime($editActivityDetail->activity_start_date))){ 
						//$notification_message.=$editActivityDetail->activity_title.' ';
						$user_audit_log_action.= $break.'start date from '.date('d-m-Y', strtotime($editActivityDetail->activity_start_date)) .' to '.date('d-m-Y', strtotime($activity_start_date)).' ';
						$break = 'and ';
						$action_count++;
					}
					if((strtotime($activity_end_date) != strtotime($editActivityDetail->activity_end_date))){ 
						//$notification_message.=$editActivityDetail->activity_title.' ';
						$user_audit_log_action.= $break.'end date from '.date('d-m-Y', strtotime($editActivityDetail->activity_end_date)) .' to '.date('d-m-Y', strtotime($activity_end_date)).' ';
						$break = 'and ';
						$action_count++;
					}

				}


			if($timeline_status == 'pending'){
				$timeline_msg = 'You have request to update activity timeline ';
				
			}
			else{ 
					$timeline_msg = 'You have updated activity timeline ';
				 }

			$audit_log_msg = $timeline_msg.$user_audit_log_action.' in the activity '.$editActivityDetail->activity_title.' of the project '.$project->project_title;

			if($action_count < 2){
				$audit_log_msg = str_replace("fields","",$audit_log_msg);
			}


				$user_audit_log_data = array(
					'action_on' => 'Activity',
					'action_type' => 'update',
					'action' => $audit_log_msg,
					'description' => $audit_log_msg,
				);
				add_user_audit_log($user_audit_log_data);
				// End Insert User activities in user audit log table

				echo $res=json_encode(['error'=>0, 'row_no' => 0, 'message' => $msg]);
				exit;
			}else{
				// roll back query here----
				//$this->db->trans_rollback();
				echo $res;
				exit;
			}
		}else{
			echo json_encode(['error'=>1, 'row_no' => 0, 'message' => $errorChecks]);
			exit;
		}
	}
	
	public function updateactivityvideo(){
			$this->load->model('CustomMdl');
			$notification_id = '';
	        if(isset($_POST['activity_update_video']) && !empty($_POST['activity_update_video'])){
				if(isset($_FILES['file-input-video1'])){
					$activity_video1 = array();
					$this->upload->initialize(set_upload_options(ACTIVITY_VIDEO));
					if ($this->upload->do_upload('file-input-video1')){
						$activity_video1= $this->upload->data();
					}
				}
				if(isset($_FILES['file-input-video2'])){
					$activity_video2 = array();
					$this->upload->initialize(set_upload_options(ACTIVITY_VIDEO));
					if ($this->upload->do_upload('file-input-video2')){
						$activity_video2= $this->upload->data();
					}
				}
				$activity = $this->CommonMdl->getRow('tbl_project_task_activity','*',array('project_task_activity_id'=>$this->input->post('project_task_activity_id')));
					$activity_data = array(
					'activity_video1' =>isset($activity_video1['file_name'])?$activity_video1['file_name']:'',
					'activity_video2' =>isset($activity_video2['file_name'])?$activity_video2['file_name']:'',
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $this->session->userdata('cv_user_id')
					);
					$activity_video_log_data=array();
				if(empty($activity_video1['file_name'])){
					unset($activity_data['activity_video1']);
				}else{
					$video_log = array(
						'project_id'=>$activity->project_id,
						'project_track_id'=>$activity->project_track_id,
						'project_task_id'=>$activity->project_task_id,
						'project_task_activity_id'=>$activity->project_task_activity_id,
						'video_name' =>isset($activity_video1['file_name'])?$activity_video1['file_name']:'',
						'video_no' =>1,
						'created_on' => date("Y-m-d H:i:s"),
						'created_by' => $this->session->userdata('cv_user_id')
					);
					array_push($activity_video_log_data, $video_log);
				}
				if(empty($activity_video2['file_name'])){
					unset($activity_data['activity_video2']);
				}else{
					$video_log = array(
						'project_id'=>$activity->project_id,
						'project_track_id'=>$activity->project_track_id,
						'project_task_id'=>$activity->project_task_id,
						'project_task_activity_id'=>$activity->project_task_activity_id,
						'video_name' =>isset($activity_video2['file_name'])?$activity_video2['file_name']:'',
						'video_no' =>2,
						'created_on' => date("Y-m-d H:i:s"),
						'created_by' => $this->session->userdata('cv_user_id')
					);
					array_push($activity_video_log_data, $video_log);
				}
				if(!empty($activity_video_log_data)){
					$this->CommonMdl->insertinbatch($activity_video_log_data,'tbl_task_activity_video_log');
				}
				$activity_exist_data= $this->CommonMdl->getRow('tbl_project_task_activity','*',array('project_task_activity_id'=>$this->input->post('project_task_activity_id')));
				######## Start Activity all type log here #############
				$oldData = (array)$activity_exist_data;
				$formData = $activity_data;
				$logData['project_task_activity_id']=$oldData['project_task_activity_id'];
				$logData['activity_ref_id']=$oldData['activity_ref_id'];
				$logData['project_id']=$oldData['project_id'];
				$logData['project_stage_id']=$oldData['project_stage_id'];  
				$logData['project_track_id']=$oldData['project_track_id'];
				$logData['project_task_id']=$oldData['project_task_id'];
				$logData['activity_title']=$oldData['activity_title'];
				$logData['activity_start_date']=$oldData['activity_start_date'];
				$logData['activity_end_date']=$oldData['activity_end_date'];
				$logData['activity_critical']=$oldData['activity_critical'];
				$logData['activity_progress']=$oldData['activity_progress'];
				$logData['activity_completed_on']=$oldData['activity_completed_on'];
				$logData['activity_image1']=$oldData['activity_image1'];
				$logData['activity_image2']=$oldData['activity_image2'];
				$logData['activity_image3']=$oldData['activity_image3'];
				$logData['activity_image4']=$oldData['activity_image4'];
				$logData['activity_image5']=$oldData['activity_image5'];
				$logData['activity_video1']=$oldData['activity_video1'];
				$logData['activity_video2']=$oldData['activity_video2'];
				$logData['activity_delete_status']=$oldData['activity_delete_status'];
				$change_attributes = '';	
				if(isset($formData['activity_video1'])){
					$change_attributes = '14'; $logData['activity_video1']=@$formData['activity_video1'];
				}
				if(isset($formData['activity_video2'])){
					$change_attributes = '15'; $logData['activity_video2']=@$formData['activity_video2'];
				}
				$logData['change_attributes']=trim($change_attributes, ',');
				$logData['remark_message']='';
				$logData['other_details']=activitySnapshot((object)$logData);
				$logData['created_on']=date("Y-m-d H:i:s");
				$logData['created_by']=$this->session->userdata('cv_user_id');
				$this->CommonMdl->insertRow($logData,'tbl_project_task_activity_log');
				$activity_update_message = '';
				$break = '';
				if((isset($activity_data['activity_video1']) && $activity_data['activity_video1']!= $activity_exist_data->activity_video1) ||  (isset($activity_data['activity_video2']) && $activity_data['activity_video2']!= $activity_exist_data->activity_video2) ){
					$break = '';
					$activity_update_message = 'Updated ';

					if(isset($activity_data['activity_video1']) ){
						$break = $break.' Video ';
					}
					if(isset($activity_data['activity_video1']) ){
					$url = base_url(ACTIVITY_VIDEO."/".$activity_data['activity_video1']);
					$video_url = '<a data-fancybox class="activity_video1" data-width="640" data-height="360" href="'.$url.'">'.$activity_data['activity_video1'].'</a>';
					$activity_update_message.= $break." ".$video_url;
						$break = ', ';
					}
					if(isset($activity_data['activity_video2']) ){
					$url = base_url(ACTIVITY_VIDEO."/".$activity_data['activity_video2']);
					$video_url = '<a data-fancybox class="activity_video2" data-width="640" data-height="360" href="'.$url.'">'.$activity_data['activity_video2'].'</a>';
					$activity_update_message.= $break." ".$video_url;
						$break = ', ';
					}
					if(empty($_POST['remark_message'])){
						$remark_data = array(
						'project_task_activity_id' => $this->input->post('project_task_activity_id'),
						'remark_message' => '',	
						'message' => $activity_update_message,		
						'remark_document' => '',
						'created_on' => date("Y-m-d H:i:s"),
						'updated_by' => $this->session->userdata('cv_user_id'),
					);
					$this->CommonMdl->insertRow($remark_data,'tbl_observation_history');
					}
				}
	  			// End storing activity update changes for message column of observation history
				$response =$this->CommonMdl->updateData($activity_data,array('project_task_activity_id'=>$this->input->post('project_task_activity_id')),'tbl_project_task_activity');
				if($response){
						$message = 'Video has been updated successfully.';
						$edit_activity_id = $this->input->post('project_task_activity_id');
						$activity_video1 = $activity_exist_data->activity_video1;
						$activity_video2 = $activity_exist_data->activity_video2;
						$break = '';
						$notification_message = 'has updated the ';
						
						if(isset($activity_data['activity_video1'])){
							if($activity->activity_video1!='' && $activity->activity_video1!=$activity_data['activity_video1']){
								$notification_message.= 'video from '.$activity->activity_video1 .' to '.$activity_data['activity_video1'].' ';
								$break = 'and ';
							}else{
								$notification_message.=$activity_data['activity_video1'].' ';
							}
						}

						if(isset($activity_data['activity_video2'])){
							if($activity->activity_video2!='' && $activity->activity_video2!=$activity_data['activity_video2']){
								$notification_message.= 'video from '.$activity->activity_video2 .' to '.$activity_data['activity_video2'].' ';
								$break = 'and ';
							}else{
								$notification_message.=$activity_data['activity_video2'].' ';
							}
						}
						$notification_url = 'taskactivity/editactivity/'.encrypt($edit_activity_id);
						$notificationData = array(
							'notification_subject' => 'Updated actvity',
							'notification_message' => $notification_message,
							'notification_url' => $notification_url,
							'project_id' => $activity->project_id,
							'notification_for' => 'Activity',
							'created_on' => date("Y-m-d H:i:s"),
							'created_by' => $this->session->userdata('cv_user_id')
						);
						$notification_id = $this->CommonMdl->insertRow($notificationData,'tbl_notification');
						$notifyUserList =  $this->CustomMdl->user_for_notification($activity->project_id,CPWD_AGENCY_ID);
						if(!empty($notifyUserList)){
							$user_notify_data = array();
							foreach($notifyUserList as $userVal){
								$user_notify_data[] = array(
									'user_id' => $userVal->user_id,
									'notification_id' => $notification_id,
									'read_status' => 0 );
								}
							$this->CommonMdl->insertinBatch($user_notify_data,'tbl_notification_recipient'); 
						}
						$action_count = 0;
						$user_audit_log_message = '';
						$break = '';
						if((isset($activity_data['activity_video1']) && $activity_data['activity_video1']!= $activity_exist_data->activity_video1) ||  (isset($activity_data['activity_video2']) && $activity_data['activity_video2']!= $activity_exist_data->activity_video2)){
							$break = '';
							$user_audit_log_message = ' fields ';
							if(isset($activity_data['activity_video1'])){
								if($activity_data['activity_video1'] != $activity_exist_data->activity_video1 && $activity_exist_data->activity_video1!=null){
									$user_audit_log_message.= $break.'Video from '.$activity_exist_data->activity_video1.' to '.$activity_data['activity_video1'].' ';
									$break = 'and ';
									$action_count++;
								}else{
									$user_audit_log_message.= $break.'Video '.$activity_data['activity_video1'].' ';
								}
							}
							if(isset($activity_data['activity_video2'])){
								if( $activity_data['activity_video2'] != $activity_exist_data->activity_video2 && $activity_exist_data->activity_video2!=null){
									$user_audit_log_message.= $break.'Video from '.$activity_exist_data->activity_video2.' to '.$activity_data['activity_video2'].' ';
									$break = 'and ';
									$action_count++;
									}else{
										$user_audit_log_message.= $break.'Video '.$activity_data['activity_video2'].' ';
									}
								}
							}

						$audit_log_msg = 'You have updated the '.$user_audit_log_message.' in the activity '.$activity_exist_data->activity_title;
						if($action_count < 2){
							$audit_log_msg = str_replace("fields","",$audit_log_msg);
						}
						$user_audit_log_data = array(
							'action_on' => 'Activity Progress',
							'action_type' => 'update',
							'action' => $audit_log_msg,
							'description' => json_encode($activity_data),
						);
						add_user_audit_log($user_audit_log_data);

						if($response){
							echo json_encode(['status' => 1, 'message' => $message]);
							exit;
						}
					}else{
						echo json_encode(['status' => 2, 'message' => 'Something Went Wrong']);
						exit;
					}
				}else{
					echo json_encode(['status' => 2, 'message' => 'Something Went Wrong']);
		            exit;
				}
			
	}
	
	public function invoice_management_edit(){
		$this->load->view('InvoiceEditActivity');
	}
	
	public function invoice_management_edit_2(){
		$this->load->view('InvoiceEditActivity2');
	}
	public function invoice_management_update_activity(){
		$this->load->view('InvoiceUpdateActivity');
	}
	public function invoice_management_update_activity_approver(){
		$this->load->view('InvoiceUpdateActivity_Approver');
	}
	public function invoice_management_view_approver(){
		$this->load->view('InvoiceViewActivity_Approver');
	}public function addl_project_details(){
		$this->load->view('Addl-Project-Details');
	}

	public function delete_video(){
		$project_task_activity_id = $this->input->post('project_task_activity_id');
		$video_no = $this->input->post('video_no');
		$video_name = $this->input->post('video_name');
		$video_orig_name = $this->input->post('video_orig_name');
		// creating observation history here //
		$data = array(
			$video_name => '',
			'updated_on' => date("Y-m-d H:i:s"),
			'updated_by' => $this->session->userdata('cv_user_id')
		);
		$url = base_url(ACTIVITY_VIDEO."/".$video_orig_name);
		$video_url = '<a data-fancybox class="activity_video1" data-width="640" data-height="360" href="'.$url.'">'.$video_orig_name.'</a>';
		$message= 'deleted video '.$video_url;
		$remark_data = array(
			'project_task_activity_id' => $project_task_activity_id,
			'remark_message' =>'',
			'message' => $message,
			'created_on' => date("Y-m-d H:i:s"),
			'updated_by' => $this->session->userdata('cv_user_id'),
		);
		$this->CommonMdl->insertRow($remark_data,'tbl_observation_history');
		// creating observation history ends here //
		// deleting video log here //
		$res  = $this->CommonMdl->updateData($data,array('project_task_activity_id'=>$project_task_activity_id),'tbl_project_task_activity');
		$this->CommonMdl->deleteRecord('tbl_task_activity_video_log',array('project_task_activity_id'=>$project_task_activity_id,'video_no'=>$video_no));
		// deleting video log ends here //
		if ($res)
		{
			echo  json_encode(['status' => 1, 'message' => 'Video deleted successfully']);
			exit;
		}
		else{
			echo  json_encode(['status' => 0, 'message' => 'Some error occurred']);
			exit;
		}
	}

	public function add_project_plan(){
		$data['stage_list'] =  $this->CommonMdl->getResult('tbl_project_stage','*',array('stage_status'=> 1));
		$data['user_projects'] =  $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		/*	
		$data['user_projects'] =  $this->CommonMdl->getResult('tbl_user_project','project_id',array('user_id'=> $this->session->userdata('cv_user_id')),array('col_name'=>'project_id','order'=>'desc'));
		foreach ($data['user_projects'] as $key => $user_projects) {
			 $projectDetail = $this->CommonMdl->getRow('tbl_project','project_id,project_title,',array('project_id'=>$user_projects->project_id));
			 $data['user_projects'][$key]->project_title = $projectDetail->project_title;
			 $data['user_projects'][$key]->project_id = $projectDetail->project_id;
		}
		*/
		//print_data($data['user_projects']);
		// $this->load->view('add_project_plan_view');
		$this->load->view('add_project_plan',$data);
		
	}

	public function updateWeightage(){
		$this->load->model('CustomMdl');
		$en_project_id = @$this->uri->segment(3);
		$project_id = decrypt($en_project_id);
		$data['taskList'] = array();
		
		$project_stage_id = 195;
		$project_track_id =0;
		$inputArr['project_id']=$project_id;
		$inputArr['project_stage_id']=$project_stage_id;
		$inputArr['project_track_id']=$project_track_id;
				
		if($project_id!='' && $project_stage_id!=''){
			$data['projectData'] = $this->CommonMdl->getRow('tbl_project', '*', ['project_id' => $project_id]);
			$data['taskList']=$this->CustomMdl->getTaskWithSubDataByProjectIdNew($inputArr);
			if(!empty($data['taskList']) && count($data['taskList'])> 0){
				$is_task='yes';
			}
		}
		$data['linkedProList'] = $this->CommonMdl->getDependenciesDetailByProId($project_id);
		
		$this->load->view('UpdateWeightageView',$data);
	}

	public function update_Task_Weightage(){
		 $tasks = $this->input->post('tasks'); 
		if(!empty($tasks)){
			foreach($tasks as $task){
				$data = [
					'weightage' => $task['weightage'],
					'updated_type' => $task['updated_type']
				];
				$this->db->where('project_task_id', $task['task_id']);
				$this->db->update('tbl_project_task', $data);
			}
			echo json_encode(['status' => 'success','message' => 'Weightage updated successfully!']);
		} else {
			echo json_encode(['status' => 'error', 'message' => 'No task data received']);
		}
	}

	public function reset_Task_Weightage(){
		$project_id = $this->input->post('project_id'); 
		if(!empty($project_id)){
				$data = [
					'weightage' => NULL,
					'updated_type'=>'Default'
				];
				$this->db->where('project_id', $project_id);
				$this->db->update('tbl_project_task', $data);

			echo json_encode(['status' => '1','message' => 'Weightage updated successfully!']);
		} else {
			echo json_encode(['status' => '0', 'message' => 'No task data received']);
		}
	}

	public function getTaskToUpdateSequence(){
		$this->load->model('CustomMdl');
		$is_task='no';
		$data['taskList'] = array();
		$project_id=''; $project_stage_id=''; $project_track_id='';$project_task_parent_id='';
		
		$project_id = $this->input->post('project_id');
		$project_stage_id = $this->input->post('project_stage_id');
		$project_track_id = $this->input->post('project_track_id');
		$project_task_parent_id = $this->input->post('project_task_parent_id');

		$whr=array('task_delete_status'=>'no');
		if($project_id!=''){
			$whr['project_id'] = $project_id;
		}
		if($project_stage_id!=''){
			$whr['project_stage_id'] = $project_stage_id;
		}
		if($project_track_id!='' && $project_track_id!=null){
			$whr['project_track_id'] = $project_track_id;
		}
		if($project_task_parent_id!=''){
			$whr['project_task_parent_id'] = $project_task_parent_id;
		}

		$data['taskList'] =$this->CommonMdl->getResult('tbl_project_task','*',$whr,array('col_name'=>'sort_order','order'=>'asc'));
		
		$html['_html'] = $this->load->view('ajax/resetTaskSubTaskSequenceAjax',$data,true);
		$html['is_task'] = $is_task;
        return $this->output->set_content_type('application/json')->set_output(json_encode($html));
	}

	public function updateActivitySequence(){
		$postData = json_decode($this->input->post('dataArray'), true);
		if(!empty($postData) && count($postData) > 0){
			foreach($postData as $key=>$activity){
				$data = [
					'sortOrder' => $activity['sortOrder']
				];
				$this->db->where('project_task_activity_id', $activity['project_task_activity_id']);
				$this->db->update('tbl_project_task_activity', $data);
			}
			$res=array('status'=>1,'msg'=>'Sequence updated successfully!!','data'=>[]);
			echo json_encode($res);
			exit;

		}else{
			$res=array('status'=>0,'msg'=>'something went wronge!!','data'=>[]);
			echo json_encode($res);
			exit;
		}
	}

	public function updateTaskSequence(){
		$postData = json_decode($this->input->post('dataArray'), true);
		if(!empty($postData) && count($postData) > 0){
			foreach($postData as $key=>$activity){
				$data = [
					'sort_order' => $activity['sort_order']
				];
				$this->db->where('project_task_id', $activity['project_task_id']);
				$this->db->update('tbl_project_task', $data);
			}
			$res=array('status'=>1,'msg'=>'Sequence updated successfully!!','data'=>[]);
			echo json_encode($res);
			exit;

		}else{
			$res=array('status'=>0,'msg'=>'something went wronge!!','data'=>[]);
			echo json_encode($res);
			exit;
		}
	}



	public function getActivityToUpdateWeightage(){
		$this->load->model('CustomMdl');
		$task_id = $this->input->post('task_id');
		$data['activityList']=  $this->CommonMdl->getResult('tbl_project_task_activity','*',array('project_task_id'=> $this->input->post('task_id'),'activity_delete_status'=>'no'),array('col_name'=>'sortOrder','order'=>'asc'));
		$data['taskDetail'] = $this->CommonMdl->getRow('tbl_project_task','task_title,task_start_date,task_end_date,project_id',array('project_task_id'=>$this->input->post('task_id')));
		$html['_html'] = $this->load->view('ajax/getActivityToUpdateWeightageAjax',$data,true);
        return $this->output->set_content_type('application/json')->set_output(json_encode($html));
	}


	public function update_activity_Weightage(){
		$activities = $this->input->post('activities');
		if(!empty($activities)){
			foreach($activities as $activity){
				$data = [
					'weightage' => $activity['weightage'],
					'updated_type' => $activity['updated_type']
				];
				$this->db->where('project_task_activity_id', $activity['activity_id']);
				$this->db->update('tbl_project_task_activity', $data);
			}
			echo json_encode(['status' => 'success','message' => 'Weightage updated successfully!']);
		} else {
			echo json_encode(['status' => 'error', 'message' => 'No task data received']);
		}
	}
}