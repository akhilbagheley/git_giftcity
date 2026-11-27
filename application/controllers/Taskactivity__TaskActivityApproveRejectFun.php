<?php
defined('BASEPATH') oR exit('Not direct script access allowed');
class  Taskactivity extends CI_Controller{
	public function __construct(){
		parent:: __Construct();
		if(!$this->session->userdata('cv_user_id')){
			redirect('login');
		}
	}
	public function createActivity(){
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
		$this->load->view('AddActvityView',$data);
	}
	public function projectTracksAjax(){
		$project_id = $this->input->post('project_id');
		$data['project_tracks'] =  $this->CommonMdl->getResult('tbl_project_track','*',array('project_id'=>$project_id));
		if(!empty($data['project_tracks'])){
			$html['_html'] = $this->load->view('ajax/TrackDropdownAjax',$data,true);
			return $this->output->set_content_type('application/json')->set_output(json_encode($html));
        }
        else{
        	 echo "0";
        }
	}
	public function projectTasksAjax(){
		//print_data($_POST);
		$project_id=''; $project_track_id='';
		$data['project_tasks']=array();
		if($this->input->post('project_id')){
			$project_id = $this->input->post('project_id');
			$data['project_tasks'] =  $this->CommonMdl->getResultArray('tbl_project_task','*',array('project_id'=>$project_id,'task_delete_status'=>'no'),array('col_name'=>'sort_order','order'=>'asc'));
		}
		if($this->input->post('project_track_id')){
			$project_track_id = $this->input->post('project_track_id');
			$data['project_tasks'] =  $this->CommonMdl->getResultArray('tbl_project_task','*',array('project_track_id'=>$project_track_id,'task_delete_status'=>'no'),array('col_name'=>'sort_order','order'=>'asc'));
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
		//print_data($_POST);
			$activity_data = array();
			$errorCheck='no';
			//echo count($activity_title); die;
			if($this->input->post('action') =='insert_activity'){
			$taskDetails = $this->CommonMdl->getRow('tbl_project_task','task_start_date,task_end_date,',array('project_task_id'=>$this->input->post('project_task_id')));
			//echo $taskDetails->task_start_date; die;
			for ($i=0; $i<count($this->input->post('activity_title')); $i++) {
				$task_start_date_p = strtotime($taskDetails->task_start_date);
			    $task_end_date_p = strtotime($taskDetails->task_end_date);
			    $activity_start_date_c = strtotime($this->input->post('activity_start_date')[$i]);
			    $activity_end_date_c = strtotime($this->input->post('activity_end_date')[$i]);
			if(($activity_start_date_c < $task_start_date_p) ||  ($activity_end_date_c > $task_end_date_p)){
				echo json_encode(['status'=>0, 'row_no' => $this->input->post('rowcount')[$i], 'message' => 'Select the date range between the task date']); $errorCheck='yes'; break;
				}
				
				
				$activity_data[] = array(
					'activity_title' => $this->input->post('activity_title')[$i],
					'activity_start_date' =>date('Y-m-d',strtotime($this->input->post('activity_start_date')[$i])),
					'activity_end_date' => date('Y-m-d', strtotime($this->input->post('activity_end_date')[$i])),
					'project_id' => $this->input->post('project_id'),
					'project_track_id' => $this->input->post('project_track_id'),
					'project_task_id' => $this->input->post('project_task_id'),
					'created_on' => date("Y-m-d H:i:s"),
					'created_by' => $this->session->userdata('cv_user_id'),
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $this->session->userdata('cv_user_id')
				);
				}
				//print_data($activity_data);
				if($errorCheck=='no'){
					$res = $this->CommonMdl->insertinBatch($activity_data,'tbl_project_task_activity'); 
					if($res){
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
	/*	$data['user_projects'] =  $this->CommonMdl->getResult('tbl_user_project','project_id',array('user_id'=> $this->session->userdata('cv_user_id')),array('col_name'=>'project_id','order'=>'desc'));
		
		foreach ($data['user_projects'] as $key => $user_projects) {
			 $projectDetail = $this->CommonMdl->getRow('tbl_project','project_id,project_title,',array('project_id'=>$user_projects->project_id));
			 $data['user_projects'][$key]->project_title = $projectDetail->project_title;
			 $data['user_projects'][$key]->project_id = $projectDetail->project_id;
		}*/
		//print_data($data);
		$this->load->view('AddTaskView', $data);
	}
	
	/* ============Tasks bulk add/save heree===============*/	
	public function save_bulk_task(){
		$res=json_encode(['error'=>0, 'row_no' => 0, 'message' => '0']);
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
		$errorChecks = "";
		if($project_id==''){
			$errorChecks = "Please select a project name";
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
	//print_data($_POST);
	$data['activiltyList'] =  $this->CommonMdl->getResult('tbl_project_task_activity','*',array('project_task_id'=> $this->input->post('task_id'),'activity_delete_status'=>'no'),array('col_name'=>'project_task_activity_id','order'=>'asc'));
	$data['delete_edit_option'] = $this->input->post('delete_edit_option');
	//print_data($data);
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
		    echo json_encode(['status'=>1, 'message' => 'Activity deleted successfully.']);
		    exit;
		   }
		   else{
		    echo json_encode(['status'=>2, 'message' => 'Something went wrong!']);
		    exit;
		   }
}
	public function projectProgress(){
		 $data['user_projects'] =  $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
	$this->load->view('ProjectProgressView',$data);
}
public function getProgressActivityListAjax(){
		$data['activiltyList'] =  $this->CommonMdl->getResult('tbl_project_task_activity','*',array('project_task_id'=> $this->input->post('task_id')),array('col_name'=>'project_task_activity_id','order'=>'asc'));
		  foreach ($data['activiltyList'] as $key => $activiltyList) {
		  	 $data['activiltyList'][$key]->enc_project_task_activity_id = encrypt($activiltyList->project_task_activity_id);
		  	  $data['activiltyList'][$key]->grand_parent_task_id = $this->input->post('grand_parent_task_id');
      }
      $data['page'] = $this->input->post('page');
		
	//print_data($data);
	$html['_html'] = $this->load->view('ajax/ProgressActivityListAjax',$data,true);
        return $this->output->set_content_type('application/json')->set_output(json_encode($html));
}


	public function editactivity($project_task_activity_id){
		$data['activityDetails'] = $this->CommonMdl->getRow('tbl_project_task_activity','*',array('project_task_activity_id'=>decrypt($project_task_activity_id)));
		$project = $this->CommonMdl->getRow('tbl_project','project_title',array('project_id'=>$data['activityDetails']->project_id));
		$data['activityDetails']->project_name = $project->project_title;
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
		// print_data($data['activityDetails']);
		$this->load->view('EditActivityView',$data);
	}
	
	public function updateactivity(){
		$this->load->model('CustomMdl');
		$notification_id = '';
		if(isset($_POST['activity_update_submit']) && !empty($_POST['activity_update_submit'])){
			if(isset($_FILES['activity_image1'])){
				$activity_image1 = '';
				$this->upload->initialize(set_upload_options(ACTIVITY_IMAGE));
				if ($this->upload->do_upload('activity_image1')){
					$activity_image1= $this->upload->data();
				}
			}
			if(isset($_FILES['activity_image2'])){
				$activity_image2 = '';
				$this->upload->initialize(set_upload_options(ACTIVITY_IMAGE));
				if ($this->upload->do_upload('activity_image2')){
					$activity_image2= $this->upload->data();
				}
			}
			if(isset($_FILES['activity_image3'])){
				$activity_image3 = '';
				$this->upload->initialize(set_upload_options(ACTIVITY_IMAGE));
				if ($this->upload->do_upload('activity_image3')){
					$activity_image3= $this->upload->data();
				}
			}
			if(isset($_FILES['activity_image4'])){
				$activity_image4 = '';
				$this->upload->initialize(set_upload_options(ACTIVITY_IMAGE));
				if ($this->upload->do_upload('activity_image4')){
					$activity_image4= $this->upload->data();
				}
			}
			if(isset($_FILES['activity_image5'])){
				$activity_image5 = '';
				$this->upload->initialize(set_upload_options(ACTIVITY_IMAGE));
				if ($this->upload->do_upload('activity_image5')){
					$activity_image5= $this->upload->data();
				}
			}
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
			
			
			$activity_data = array(
				'activity_title' => trim($this->input->post('activity_title')),
				'activity_start_date' =>  date('Y-m-d', strtotime($this->input->post('activity_start_date'))),
				'activity_end_date' =>  date('Y-m-d', strtotime($this->input->post('activity_end_date'))),
				'activity_progress' => trim($this->input->post('activity_progress')),
				'activity_completed_on' => $activity_completed_on,
				'activity_image1' =>isset($activity_image1['file_name'])?$activity_image1['file_name']:'',
				'activity_image2' =>isset($activity_image2['file_name'])?$activity_image2['file_name']:'',
				'activity_image3' =>isset($activity_image3['file_name'])?$activity_image3['file_name']:'',
				'activity_image4' =>isset($activity_image4['file_name'])?$activity_image4['file_name']:'',
				'activity_image5' =>isset($activity_image5['file_name'])?$activity_image5['file_name']:'',
				'updated_on' => date("Y-m-d H:i:s"),
				'updated_by' => $this->session->userdata('cv_user_id')
			);
       // print_data($activity_data);
			if(empty($activity_image1['file_name'])){
				unset($activity_data['activity_image1']);
			}
			if(empty($activity_image2['file_name'])){
				unset($activity_data['activity_image2']);
			}
			if(empty($activity_image3['file_name'])){
				unset($activity_data['activity_image3']);
			}
			if(empty($activity_image4['file_name'])){
				unset($activity_data['activity_image4']);
			}
			if(empty($activity_image5['file_name'])){
				unset($activity_data['activity_image5']);
			}
			
				$activity_start_date = $this->input->post('activity_start_date');
				$activity_end_date = $this->input->post('activity_end_date');
				## Activity timeline change then insert data into timeline approval table ##
				$timeline_status = 'void';
				$cv_agency_id = @$this->session->userdata('cv_agency_id');
				if((CPWD_AGENCY_ID != $cv_agency_id) && ((strtotime($activity_start_date) != strtotime($activity->activity_start_date)) || (strtotime($activity_end_date) != strtotime($activity->activity_end_date)))){
					$timeline_status = 'pending';
					unset($activity_data['activity_start_date']);
					unset($activity_data['activity_end_date']);
					$timelineAprRegtData = array(
						'project_id' => $activity->project_id,
						'project_track_id' => $activity->project_track_id,
						'task_activity_id' => $activity->project_task_activity_id,
						'type' => 'activity',
						'title' => $activity->activity_title,
						'old_start_date' => date("Y-m-d", strtotime($activity->activity_start_date)),
						'old_end_date' => date("Y-m-d", strtotime($activity->activity_end_date)),
						'new_start_date' =>  date('Y-m-d', strtotime($this->input->post('activity_start_date'))),
						'new_end_date' =>  date('Y-m-d', strtotime($this->input->post('activity_end_date'))),
						'edit_reason' => trim($this->input->post('remark_message')),
						'created_on' => date("Y-m-d H:i:s"),
						'created_by' => $this->session->userdata('cv_user_id'),
						'updated_on' => date("Y-m-d H:i:s"),
						'updated_by' => $this->session->userdata('cv_user_id')
					);
					$timelineId = @$this->CommonMdl->insertRow($timelineAprRegtData,'tbl_timeline_approval');
				}	
				
				$response =$this->CommonMdl->updateData($activity_data,array('project_task_activity_id'=>$this->input->post('project_task_activity_id')),'tbl_project_task_activity');
				if($response){
					
					if($timeline_status == 'pending'){ 
					$message = 'Time line update request sent successfully.';
					}else{
					$message = 'Activity has been updated successfully.';
					}
					
					#### Start Insert Notification data #######	
					$edit_activity_id = $this->input->post('project_task_activity_id');
					$activity_start_date = $this->input->post('activity_start_date');
					$activity_end_date = $this->input->post('activity_end_date');
					$activity_progress = trim($this->input->post('activity_progress'));
					$activity_title = trim($this->input->post('activity_title'));
					
					if((strtotime($activity_start_date) != strtotime($activity->activity_start_date)) || (strtotime($activity_end_date) != strtotime($activity->activity_end_date)) || ($activity_progress != $activity->activity_progress || $activity->activity_title!=$activity_title)){
						$break = '';
						$notification_message = 'has updated the ';

						if($activity->activity_title!=$activity_title){
							$notification_message.= 'name from '.$activity->activity_title .' to '.$activity_title.' ';
							$break = 'and ';
						}

						if($activity_progress != $activity->activity_progress){ 
							$notification_message.=$activity->activity_title.' ';
							$notification_message.= $break.'progress from '.$activity->activity_progress .'% to '.$activity_progress.'% ';
							$break = 'and ';
						}
						if((strtotime($activity_start_date) != strtotime($activity->activity_start_date))){ 
							$notification_message.=$activity->activity_title.' ';
							$notification_message.= $break.'start date from '.date('d-m-Y', strtotime($activity->activity_start_date)) .' to '.date('d-m-Y', strtotime($activity_start_date)).' ';
							$break = 'and ';
						}
						if((strtotime($activity_end_date) != strtotime($activity->activity_end_date))){ 
							$notification_message.=$activity->activity_title.' ';
							$notification_message.= $break.'end date from '.date('d-m-Y', strtotime($activity->activity_end_date)) .' to '.date('d-m-Y', strtotime($activity_end_date)).' ';
						}
						$notification_url = 'taskactivity/editactivity/'.encrypt($edit_activity_id);
						$notificationData = array(
							'notification_subject' => 'Updated actvity',
							'notification_message' => $notification_message,
							'notification_url' => $notification_url,
							'project_id' => $activity->project_id,
							'notification_for' => 'Activity',
							'timeline_status' => $timeline_status,
							'timeline_approval_id' => (isset($timelineId)) ? $timelineId : 0,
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
					
				}
				else{
					$message = 'Something Went Wrong';
				}
		}
		// Remark Insert
		if(isset($_POST['remark_message']) && !empty($_POST['remark_message']) && isset($_FILES['remark_document'])){
		// 			echo "<pre>";
		// print_r($_FILES);
		// print_data($_POST);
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
						// print_data($message);
		}
		
		$this->session->set_flashdata('message',$message);
		$id =	encrypt($this->input->post('project_task_activity_id'));
		redirect('Taskactivity/editactivity/'.$id);
	}



public function EditTaskList(){
	//$data['tasklist']=$this->CustomMdl->getTaskWithSubData();
	 $data['user_projects'] =  $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
	$this->load->view('EditTaskListView',$data);
}
public function editTasksAjaxList(){
	$this->load->model('CustomMdl');
		$project_id=''; $project_track_id='';
		$project_id = $this->input->post('project_id');
		$project_track_id = $this->input->post('project_track_id');
		$data['taskList']=$this->CustomMdl->getTaskWithSubDataByProjectId($project_id,$project_track_id);
		$data['linkedProList'] = $this->CommonMdl->getDependenciesDetailByProId($project_id);	
		$html['_html'] = $this->load->view('ajax/EditTaskListAjax',$data,true);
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
				$data['edit_task_title'] = $ediTaskDetail->task_title;
				$data['edit_task_start_date'] = date('d-m-Y', strtotime($ediTaskDetail->task_start_date));
				$data['edit_task_end_date'] = date('d-m-Y', strtotime($ediTaskDetail->task_end_date));
				$data['edit_project_task_parent_id'] = $ediTaskDetail->project_task_parent_id;
				
				if($ediTaskDetail->project_task_parent_id != 0){
					$taskDetail = $this->CommonMdl->getRow('tbl_project_task','*',array('project_task_id'=>$ediTaskDetail->project_task_parent_id));
					$data['project_task_id_p'] = $taskDetail->project_task_id;
					$data['task_start_date_p'] = $taskDetail->task_start_date;
					$data['task_end_date_p'] = $taskDetail->task_end_date;
				}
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
					$r_count=0; $task_edit_doc_name = ''; $timeline_status = 'void';
					foreach($taskId as $k=>$topVal)
					{ 	$r_count=$r_count + 1;
						if($r_count==1){
							#### Start Add task log data here #######
							$log_data = array(
								'project_task_id' => $editTaskDetail->project_task_id,
								'task_title' => $editTaskDetail->task_title,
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
							## Task timeline change then insert data into timeline approval table ##
							$cv_agency_id = @$this->session->userdata('cv_agency_id');
							if((CPWD_AGENCY_ID != $cv_agency_id) && ((strtotime(@$taskStartDate[0]) != strtotime($editTaskDetail->task_start_date)) || (strtotime(@$taskEndDate[0]) != strtotime($editTaskDetail->task_end_date)))){
								$timeline_status = 'pending';
								$timelineAprRegtData = array(
									'project_id' => $editTaskDetail->project_id,
									'project_track_id' => $editTaskDetail->project_track_id,
									'task_activity_id' => $editTaskDetail->project_task_id,
									'type' => 'task',
									'title' => $editTaskDetail->task_title,
									'old_start_date' => date("Y-m-d", strtotime($editTaskDetail->task_start_date)),
									'old_end_date' => date("Y-m-d", strtotime($editTaskDetail->task_end_date)),
									'new_start_date' => date("Y-m-d", strtotime($taskStartDate[$k])),
									'new_end_date' => date("Y-m-d", strtotime($taskEndDate[$k])),
									'edit_reason' => $task_edit_reason,
									'edit_doc' => $task_edit_doc_name,
									'created_on' => date("Y-m-d H:i:s"),
									'created_by' => $this->session->userdata('cv_user_id'),
									'updated_on' => date("Y-m-d H:i:s"),
									'updated_by' => $this->session->userdata('cv_user_id')
								);
								$timelineId = @$this->CommonMdl->insertRow($timelineAprRegtData,'tbl_timeline_approval');
								if(!$timelineId){
									$res=json_encode(['error'=>1, 'row_no' => $taskId[$key], 'message' => 'Some technical issue please try again']); $errorChecks = 'yes'; break; 
								}
							}else{
								$dataUpdate = array(
									'task_title' => $task[$k],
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
					
				}
				if($errorChecks == ''){
					// commit query heree---
					$this->db->trans_commit();
					if($timeline_status == 'pending'){ $msg = 'Task updated request sent successfully.';}else{ $msg = 'Task updated successfully.'; }
					echo $res=json_encode(['error'=>0, 'row_no' => 0, 'message' => $msg]);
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
		//$data['projects'] = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		$html['_header'] = $this->load->view('ajax/TaskDependenciesHeader',$data,true);
		$html['_body'] = $this->load->view('ajax/TaskDependenciesBody',$data,true);
        return $this->output->set_content_type('application/json')->set_output(json_encode($html));
	}


	public function taskandtrackdata(){
		$type = $this->input->post('type');
		$project_id = $this->input->post('project_id');
		$track_id = $this->input->post('track_id');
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
				$tasks = $this->CommonMdl->getResult('tbl_project_task','*', ['project_id' => $project_id, 'task_delete_status' => 'no']);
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
			$tasks = $this->CommonMdl->getResult('tbl_project_task', '*', ['project_track_id' => $track_id, 'task_delete_status' => 'no']);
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
	    $res = json_encode(['error' => 0, 'row_no' => 0, 'message' => '0']);
	    $user_id = @$this->session->userdata('cv_user_id');
	    $project_id = trim($this->input->post('project_id'));
	    $project_task_id = trim($this->input->post('project_task_id'));

	    $dependent_project_id_arr = $this->input->post('project');
	    $dependent_project_track_id_arr = $this->input->post('track');
	    $dependent_project_task_id_arr = $this->input->post('task');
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
							'dependent_project_task_id' => 0,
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
									'dependent_project_task_id' => $taskVal,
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
	
	
}