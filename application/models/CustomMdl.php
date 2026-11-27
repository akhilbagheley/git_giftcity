<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class CustomMdl extends CI_Model 
{
	public $ids_arr = array();
	public function __construct()
	{
		parent::__construct(); 
		
		// public sub_tasks_ids2
	}
	
	
	public function getTasksList($task_status='', $project_id=''){
		$curret_date = date("Y-m-d");
		if($task_status=='' || $task_status=='0' || $task_status=='not_started'){
			$this->db->select('tbl_project_task.*');
			$this->db->from('tbl_project_task');
			$this->db->join('tbl_project', 'tbl_project.project_id = tbl_project_task.project_id');
			$this->db->where('tbl_project_task.project_task_parent_id', 0);
			$this->db->where('tbl_project_task.task_delete_status', 'no');
			$this->db->where('tbl_project.project_status', 1);
			if($project_id!=''){ $this->db->where('tbl_project.project_id', $project_id); }
			
			if($task_status == 'not_started'){
				$this->db->where('DATE(tbl_project_task.task_start_date)>', $curret_date);	
			}
			
			/* 
			if($task_status == 'on_time'){
				$this->db->where('DATE(tbl_project_task.task_start_date)<=', $curret_date);
				$this->db->where('DATE(tbl_project_task.task_end_date)>=', $curret_date);	
			} 
			*/
			
			$query = $this->db->get();
			//echo $this->db->last_query(); die;
			return $query->result_array();
		}
		
		if($task_status == 'on_time'){
			$tasksArr = array();
			$this->db->select('tbl_project_task.*');
			$this->db->from('tbl_project_task');
			$this->db->join('tbl_project', 'tbl_project.project_id = tbl_project_task.project_id');
			$this->db->where('tbl_project_task.project_task_parent_id', 0);
			$this->db->where('tbl_project_task.task_delete_status', 'no');
			$this->db->where('tbl_project.project_status', 1);
			if($project_id!=''){ $this->db->where('tbl_project.project_id', $project_id); }
			$this->db->where('DATE(tbl_project_task.task_start_date)<=', $curret_date);
			$this->db->where('DATE(tbl_project_task.task_end_date)>=', $curret_date);
			$query = $this->db->get();
			$taskData = $query->result_array();
			foreach($taskData as $Val){
				$subIds = array();
				if($Val['project_task_id']!=''){
					$_SESSION['task_ids'] = array();
					$subIds = $this->all_sub_tasks_ids($Val['project_task_id']);
				}
				$subIds = '(' . implode(',', $subIds) .')';
				$sql = "SELECT AVG(activity_progress) as progress FROM tbl_project_task_activity WHERE activity_delete_status = 'no' AND project_task_id IN ".$subIds;
				$records = $this->rawQuery($sql);
				if(@$records[0]['progress'] == 100){
					
				}else{
					$tasksArr[]=$Val;
				}
				
				/* if(!empty($subIds)){
					$this->db->select('project_task_activity_id');
					$this->db->from('tbl_project_task_activity');
					$this->db->where('activity_progress', 100);
					$this->db->where_in('project_task_id', $subIds);
					$query = $this->db->get();
					$activityData = $query->result_array();
					if(!empty($activityData)){
						
					}else{
						$tasksArr[]=$Val;
					}
				} */
				
			}
			
			return $tasksArr;
		}
		
		if($task_status == 'completed'){
			$tasksArr = array();
			$this->db->select('tbl_project_task.*');
			$this->db->from('tbl_project_task');
			$this->db->join('tbl_project', 'tbl_project.project_id = tbl_project_task.project_id');
			$this->db->where('tbl_project_task.project_task_parent_id', 0);
			$this->db->where('tbl_project_task.task_delete_status', 'no');
			$this->db->where('tbl_project.project_status', 1);
			if($project_id!=''){ $this->db->where('tbl_project.project_id', $project_id); }
			$query = $this->db->get();
			$taskData = $query->result_array();
			foreach($taskData as $Val){
				$subIds = array();
				if($Val['project_task_id']!=''){
					$_SESSION['task_ids'] = array();
					$subIds = $this->all_sub_tasks_ids($Val['project_task_id']);
				}
				$subIds = '(' . implode(',', $subIds) .')';
				$sql = "SELECT AVG(activity_progress) as progress FROM tbl_project_task_activity WHERE activity_delete_status = 'no' AND project_task_id IN ".$subIds;
				$records = $this->rawQuery($sql);
				if(@$records[0]['progress'] == 100){
					$tasksArr[]=$Val;
				}
				
				/* 
				if(!empty($subIds)){
					$this->db->select('project_task_activity_id');
					$this->db->from('tbl_project_task_activity');
					$this->db->where('activity_progress', 100);
					$this->db->where_in('project_task_id', $subIds);
					$query = $this->db->get();
					$activityData = $query->result_array();
					if(!empty($activityData)){
						$tasksArr[]=$Val;
					}
				}		 
				*/
			}
			
			return $tasksArr;
		}
			
		if($task_status == 'delayed'){
			$tasksArr = array();
			$this->db->select('tbl_project_task.*');
			$this->db->from('tbl_project_task');
			$this->db->join('tbl_project', 'tbl_project.project_id = tbl_project_task.project_id');
			$this->db->where('tbl_project_task.project_task_parent_id', 0);
			$this->db->where('tbl_project_task.task_delete_status', 'no');
			$this->db->where('tbl_project.project_status', 1);
			if($project_id!=''){ $this->db->where('tbl_project.project_id', $project_id); }
			$this->db->where('DATE(tbl_project_task.task_end_date)<', $curret_date);
			$query = $this->db->get();
			$taskData = $query->result_array();
			foreach($taskData as $Val){
				$subIds = array();
				if($Val['project_task_id']!=''){
					$_SESSION['task_ids'] = array();
					$subIds = $this->all_sub_tasks_ids($Val['project_task_id']);
				}
				
				$subIds = '(' . implode(',', $subIds) .')';
				$sql = "SELECT AVG(activity_progress) as progress FROM tbl_project_task_activity WHERE activity_delete_status = 'no' AND project_task_id IN ".$subIds;
				$records = $this->rawQuery($sql);
				if(@$records[0]['progress'] != 100){
					$tasksArr[]=$Val;
				}
				/* 
				if(!empty($subIds)){
					$this->db->select('project_task_activity_id');
					$this->db->from('tbl_project_task_activity');
					$this->db->where('activity_progress ', 100);
					$this->db->where_in('project_task_id', $subIds);
					$query = $this->db->get();
					$activityData = $query->result_array();
					if(!empty($activityData)){
						//$tasksArr[]=$Val;
					}else{	
						$tasksArr[]=$Val;
					}
				} 
				*/		
			}
			
			return $tasksArr;
		}
			
			
	}			

	
	
############-------This function used for all task data  with sub tasks data -------########
	public function getTaskWithSubData($task_id=''){
		$parent_id = 0;	
		if($task_id!=''){ $parent_id = $task_id; }
        $this->db->select('tbl_project_task.*');
        $this->db->from('tbl_project_task');
		$this->db->join('tbl_project', 'tbl_project.project_id = tbl_project_task.project_id');
		$this->db->where('tbl_project_task.project_task_parent_id', $parent_id);
		$this->db->where('tbl_project_task.task_delete_status', 'no');
		$this->db->where('tbl_project.project_status', 1);
        $parent = $this->db->get();       
        $categories = $parent->result();
        $i=0;
        foreach($categories as $p_cat){
            $categories[$i]->sub_task = $this->sub_tasks($p_cat->project_task_id);
            $i++;
        }
        return $categories;
    }
    public function sub_tasks($id){
        $this->db->select('*');
        $this->db->from('tbl_project_task');
        $this->db->where('project_task_parent_id', $id);
		$this->db->where('task_delete_status', 'no');
		$this->db->order_by('sort_order', 'asc');
        $child = $this->db->get();
        $categories = $child->result();
        $i=0;
        foreach($categories as $p_cat){
            $categories[$i]->sub_task = $this->sub_tasks($p_cat->project_task_id);
            $i++;
        }
        return $categories;       
    }
	

	############-------This function used for all task data  with sub tasks data with project id-------########
	public function getTaskWithSubDataByProjectId($project_id='',$project_track_id=''){
		$parent_id = 0;	
		$task_id = '';
		if($task_id!=''){ $parent_id = $task_id; }
        $this->db->select('tbl_project_task.*');
        $this->db->from('tbl_project_task');
		$this->db->join('tbl_project', 'tbl_project.project_id = tbl_project_task.project_id');
		$this->db->where('tbl_project_task.project_task_parent_id', $parent_id);
		$this->db->where('tbl_project_task.task_delete_status', 'no');
		if($project_id!=''){
			$this->db->where('tbl_project_task.project_id', $project_id);
		}
		if($project_track_id!=''){
			$this->db->where('tbl_project_task.project_track_id', $project_track_id);
		}
		//$this->db->where('tbl_project.project_status', 1);
		$this->db->order_by('tbl_project_task.sort_order', 'asc');
        $parent = $this->db->get();       
        $categories = $parent->result();
        $i=0;
        foreach($categories as $p_cat){
            $categories[$i]->sub_task = $this->sub_tasks($p_cat->project_task_id);
            $i++;
        }
        return $categories;
    }
	
	
	
######### ----------- This function used for all task ids  with sub tasks ids ----------- #######
	public function getTaskWithSubIds($task_id=''){
		$parent_id = 0;	
		if($task_id!=''){ $parent_id = $task_id; }
        $this->db->select('tbl_project_task.*');
        $this->db->from('tbl_project_task');
		$this->db->join('tbl_project', 'tbl_project.project_id = tbl_project_task.project_id');
		$this->db->where('tbl_project_task.project_task_parent_id', $parent_id);
		$this->db->where('tbl_project_task.task_delete_status', 'no');
		$this->db->where('tbl_project.project_status', 1);
        $parent = $this->db->get();       
        $categories = $parent->result();
        $i=0;
		$data = array();
        foreach($categories as $p_cat){
			$data[$i]['main_task_id'] = $p_cat->project_task_id;
			$data[$i]['ids'] = $this->sub_tasks_ids($p_cat->project_task_id);
            $i++;
        }
        return $data;
    }

	public function sub_tasks_ids($id){
        $this->db->select('project_task_id');
        $this->db->from('tbl_project_task');
        $this->db->where('project_task_parent_id', $id);
		$this->db->where('task_delete_status', 'no');
        $child = $this->db->get();
        $categories = $child->result();
        $i=0;
		$idsArr=array();
		array_push($idsArr, $id);
        foreach($categories as $p_cat){
			
            $project_task_id = $this->sub_tasks_ids($p_cat->project_task_id);
			array_push($idsArr, $p_cat->project_task_id);
            $i++;
        }
        return $idsArr;       
    }

	
	/* public function all_sub_tasks_ids($id){
        $this->db->select('project_task_id');
        $this->db->from('tbl_project_task');
        $this->db->where('project_task_parent_id', $id);
		$this->db->where('task_delete_status', 'no');
        $child = $this->db->get();
        $resData = $child->result();
		array_push($this->ids_arr, $id);
		foreach($resData as $Val){ array_push($this->ids_arr, $Val->project_task_id); }
        foreach($resData as $Val){
            $project_task_id = $this->all_sub_tasks_ids($Val->project_task_id);
        }
        return array_unique($this->ids_arr);       
    } 
	*/
	
	public function all_sub_tasks_ids($id){
        $this->db->select('project_task_id');
        $this->db->from('tbl_project_task');
        $this->db->where('project_task_parent_id', $id);
		$this->db->where('task_delete_status', 'no');
        $child = $this->db->get();
        $resData = $child->result();
		array_push($_SESSION['task_ids'], $id);
		foreach($resData as $Val){ 
			array_push($_SESSION['task_ids'], $Val->project_task_id); 
		}
        foreach($resData as $Val){
            $project_task_id = $this->all_sub_tasks_ids($Val->project_task_id, $_SESSION['task_ids']);
        }
		$newArr = $_SESSION['task_ids'];
        return array_unique($newArr);       
    } 
	
	
	public function rawQuery($sql){
    	//$sql="Select * from my_table where 1";    
	    $query = $this->db->query($sql);
	    return $query->result_array();
    }
	
	    	public function rawQueryObject($sql){
    	//$sql="Select * from my_table where 1";    
	    $query = $this->db->query($sql);
	    return $query->result();
    }
	

	public function deleteTasksActicity($date_arr,$ids,$tbl){
	 	//print_data($date_arr);
		$this->db->where_in('project_task_id', $ids);
		if($this->db->update($tbl,$date_arr))
			{
				return true;
			} 
		}

		/// Mihir Code For notifications 15-01-2021
	public function user_notification($filters){
			// print_data($filters);
			$this->db->select('*');
			$this->db->from('tbl_notification');
			$this->db->join('tbl_notification_recipient', 'tbl_notification_recipient.notification_id = tbl_notification.notification_id');
			if($filters['read_status'] == 'unread'){
				$this->db->where('tbl_notification_recipient.read_status',0);
			}
			if($filters['project_id'] != 0){
				$this->db->where('tbl_notification.project_id', $filters['project_id']);
			}
			if($filters['start_date'] != 0){
				$this->db->where('DATE(tbl_notification.created_on)>=', date('Y-m-d', strtotime($filters['start_date'])));

			}
			if($filters['end_date'] != 0){
				$this->db->where('DATE(tbl_notification.created_on)<=', date('Y-m-d', strtotime($filters['end_date'])));
			}
			if($filters['recipient_user_id'] != 0){
				$this->db->where('tbl_notification_recipient.user_id',$filters['recipient_user_id']);
			}
			if($filters['notification_id'] != 0){
				$this->db->where('tbl_notification.notification_id',$filters['notification_id']);
			}
			if(!empty($filters['user_porjects'])){
				$this->db->where_in('project_id', $filters['user_porjects']);
			}
			
			if($filters['timeline_status'] == 'void'){

				$this->db->where('tbl_notification.timeline_status',$filters['timeline_status']);

			}elseif($filters['timeline_status'] == 'approval'){

				if($filters['approval_status'] == '0' ){
					$this->db->where("tbl_notification.timeline_status !=",'void');
				}

				if($filters['approval_status'] != '0' ){
					$this->db->where("tbl_notification.timeline_status",$filters['approval_status']);
				} 
			}	

			$this->db->order_by('tbl_notification_recipient.notification_id','desc');
			$qry = $this->db->get();
			// echo $this->db->last_query(); die;	
			// print_data($status);
			// print_data($qry->result());
			return  $qry->result();

		}
  
  ############-------This function used for all task data  with sub tasks data with project id-------########
	public function getProjectTrackTaskByTaskID($task_id){
        $this->db->select('tbl_project_task.project_task_id, tbl_project_task.project_id, tbl_project_task.project_track_id, tbl_project_task.task_title, tbl_project.project_title, tbl_project_track.project_track_title');
        $this->db->from('tbl_project_task');
		$this->db->join('tbl_project', 'tbl_project.project_id = tbl_project_task.project_id');
		$this->db->join('tbl_project_track', 'tbl_project_track.project_track_id = tbl_project_task.project_track_id', 'LEFT');
		$this->db->where('tbl_project_task.project_task_id', $task_id);
        $res = $this->db->get();       
        return $res->row();
        
    }

	 public function user_for_notification($project_id='',$agency_id=''){
		$this->db->select('tbl_user.user_id');
		$this->db->from('tbl_user');
		$this->db->join('tbl_user_project', 'tbl_user_project.user_id = tbl_user.user_id');
		$this->db->where_in('tbl_user.agency_id', $agency_id);
		$this->db->where_in('tbl_user.tts_role_id', [1,2]);
		$this->db->where(array(
			// 'tbl_user.agency_id'=> $agency_id,
			'tbl_user.user_id !='=>$this->session->userdata('cv_user_id'),
			'tbl_user.user_status'=>'1',
			// 'tbl_user.tts_role_id'=>'1',
			'tbl_user.user_delete_status'=>'no',
			'tbl_user_project.project_id'=> $project_id)
		);
		$qry = $this->db->get();
		return  $qry->result();
	}


	public function rootParentTaskId($id){
        $this->db->select('project_task_id,project_task_parent_id');
        $this->db->from('tbl_project_task');
        $this->db->where('project_task_id', $id);
		$this->db->where('task_delete_status', 'no');
        $child = $this->db->get();
        $tasks = $child->result();
        if($tasks[0]->project_task_parent_id==0){
        	$_SESSION['parent_id'] = $tasks[0]->project_task_id;
        	return $tasks[0]->project_task_id;
        }
        else{
        	$this->rootParentTaskId($tasks[0]->project_task_parent_id);
        }
    }

    	public function rootParentTaskIdEcho($id){
		$parent_id = '';
        $this->db->select('project_task_id,project_task_parent_id');
        $this->db->from('tbl_project_task');
        $this->db->where('project_task_id', $id);
		// $this->db->where('task_delete_status', 'no');
        $child = $this->db->get();
        $tasks = $child->result();
		if(!empty($tasks)){
			if($tasks[0]->project_task_parent_id==0){

				return $tasks[0]->project_task_id;
			}else{
				return $this->rootParentTaskIdEcho($tasks[0]->project_task_parent_id);
			}
		}
    }

    public function filterTtsTask($search_condition){

	    $created_by = 0; 
		if(!empty($search_condition['created_by'])){
			$created_by = $search_condition['created_by'];
		}

		$this->db->select('*');
		$this->db->from('tbl_tts_task');
		$this->db->where('tbl_tts_task.tts_task_delete_status','no');
		if(!empty($search_condition['project_id'])){
			$this->db->where_in('project_id', $search_condition['project_id']);
		}
		if($created_by != 0){
			$this->db->group_start();
			$this->db->where('created_by',$created_by);
			$this->db->or_where('tts_task_assigned_to',$created_by);
			$this->db->group_end();
		}
		if(!empty($search_condition['tts_category_id'])){
			$this->db->where('tts_category_id', $search_condition['tts_category_id']);
		}
		if(!empty($search_condition['due_start_date'])){
			$this->db->where('DATE(tts_task_due_date)>=', date('Y-m-d', strtotime($search_condition['due_start_date'])));
		}
		if(!empty($search_condition['due_end_date'])){
			$this->db->where('DATE(tts_task_due_date)<=', date('Y-m-d', strtotime($search_condition['due_end_date'])));
		}
		if(!empty($search_condition['task_status'])){
			$this->db->where('tts_task_status_id', $search_condition['task_status']);
		}
		
		//$this->db->order_by('tts_task_id', 'DESC'); 
		//$this->db->order_by('tts_task_id', 'DESC'); 
		$this->db ->order_by('FIELD ( tbl_tts_task.tts_task_status_id, 2, 1, 3 )');
		$query = $this->db->get();

		//echo $this->db->last_query(); exit;

		return $query->result();

	
  }


 
   	// TTS Dashboard Data

	  public function getTTSProjectTasksCount($created_by = 0, $project_type = ''){
		  
		if($created_by != 0){

			$this->db->select('tbl_project.project_id');
			$this->db->from('tbl_tts_task');
			$this->db->join('tbl_project', 'tbl_tts_task.project_id = tbl_project.project_id');
			$this->db->where('tbl_tts_task.tts_task_delete_status','no');
			$this->db->where('tbl_project.project_status',1);
			if($project_type != ''){
			$this->db->where('tbl_project.project_type',$project_type);
			  }
			if($created_by != 0){
			$this->db->group_start();
			$this->db->where('tbl_tts_task.created_by',$created_by);
			$this->db->or_where('tbl_tts_task.tts_task_assigned_to',$created_by);
			$this->db->group_end();
			}
			$this->db->order_by('tbl_project.project_id','asc');
			$this->db->group_by('tbl_project.project_id');
			$qry = $this->db->get();
		  //   echo $this->db->last_query();
		  //   die;
			return  count($qry->result_array());
		}
		else{

			$this->db->select('tbl_project.project_id');
			$this->db->from('tbl_project');
			if($project_type != ''){
			$this->db->where('tbl_project.project_type',$project_type);
			  }
			$qry = $this->db->get();
		  //   echo $this->db->last_query();
		  //   die;
			return  count($qry->result_array());

		}	

}


	public function getTTSProjectTasks($created_by = 0, $project_type = ''){
		
	if($created_by != 0){	
		$this->db->select('tbl_project.project_id,tbl_project.project_title,tbl_project.project_type');
		$this->db->from('tbl_tts_task');
		$this->db->join('tbl_project', 'tbl_tts_task.project_id = tbl_project.project_id');
		$this->db->where('tbl_tts_task.tts_task_delete_status','no');
		$this->db->where('tbl_project.project_status',1);
		if($project_type != ''){
		$this->db->where('tbl_project.project_type',$project_type);
		  }
		if($created_by != 0){
		$this->db->group_start();
		$this->db->where('tbl_tts_task.created_by',$created_by);
		$this->db->or_where('tbl_tts_task.tts_task_assigned_to',$created_by);
		$this->db->group_end();
		}
		$this->db->order_by('tbl_project.project_id','asc');
		$this->db->group_by('tbl_project.project_id');
		$qry = $this->db->get();
	  //   echo $this->db->last_query();
	  //   die;
		return $qry->result();

	}else{
		// echo "dd"; die;
		$this->db->select('tbl_project.project_id,tbl_project.project_title,tbl_project.project_type');
		$this->db->from('tbl_project');

		if($project_type != ''){
		$this->db->where('tbl_project.project_type',$project_type);
		  }

		$qry = $this->db->get();
	    // echo $this->db->last_query();
	    // die;
		return $qry->result();

	}

// 	$this->db->select('tbl_project.project_id,tbl_project.project_title,tbl_project.project_type');
// 	$this->db->from('tbl_tts_task');
// 	$this->db->join('tbl_project', 'tbl_tts_task.project_id = tbl_project.project_id');
// 	$this->db->where('tbl_tts_task.tts_task_delete_status','no');
// 	$this->db->where('tbl_project.project_status',1);
// 	if($project_type != ''){
// 	$this->db->where('tbl_project.project_type',$project_type);
// 	  }
// 	if($created_by != 0){
// 	$this->db->group_start();
// 	$this->db->where('tbl_tts_task.created_by',$created_by);
// 	$this->db->or_where('tbl_tts_task.tts_task_assigned_to',$created_by);
// 	$this->db->group_end();
// 	}
// 	$this->db->order_by('tbl_project.project_id','asc');
// 	$this->db->group_by('tbl_project.project_id');
// 	$qry = $this->db->get();
//   //   echo $this->db->last_query();
//   //   die;
// 	return $qry->result();
	
	
}


public function getTTSTasksCount($created_by = 0){

	$this->db->select('tbl_tts_task.tts_task_id');
	$this->db->from('tbl_tts_task');
	$this->db->where('tbl_tts_task.tts_task_delete_status','no');
	if($created_by != 0){
	$this->db->group_start();
	$this->db->where('tbl_tts_task.created_by',$created_by);
	$this->db->or_where('tbl_tts_task.tts_task_assigned_to',$created_by);
	$this->db->group_end();
	}
	
	$qry = $this->db->get();
	return  count($qry->result_array());
}



public function getProjectWiseTTSTasksCount($created_by = 0,$tts_task_status_id = 0,$project_id = 0){

	$this->db->select('tbl_tts_task.tts_task_id');
	$this->db->from('tbl_tts_task');
	$this->db->where('tbl_tts_task.tts_task_delete_status','no');
	if($project_id != 0){
		$this->db->where('tbl_tts_task.project_id',$project_id);
	}
	if($tts_task_status_id != 0){
		$this->db->where('tbl_tts_task.tts_task_status_id',$tts_task_status_id);
	}
	if($created_by != 0){
	$this->db->group_start();
	$this->db->where('tbl_tts_task.created_by',$created_by);
	$this->db->or_where('tbl_tts_task.tts_task_assigned_to',$created_by);
	$this->db->group_end();
	}
	
	$qry = $this->db->get();
	return  count($qry->result_array());
}


public function getTTSTasks($ttsCondArr){
	$created_by = 0; $project_ids = array();
	if(!empty($ttsCondArr['created_by'])){
		$created_by = $ttsCondArr['created_by'];
	}
	if(!empty($ttsCondArr['project_ids'])){
		$project_ids = $ttsCondArr['project_ids'];
	}
	
	$this->db->select('*');
	$this->db->from('tbl_tts_task');
	$this->db->where('tbl_tts_task.tts_task_delete_status','no');
	if(!empty($project_ids)){
		$this->db->where_in('tbl_tts_task.project_id',$project_ids);
	}
	if($created_by != 0){
	$this->db->group_start();
	$this->db->where('tbl_tts_task.created_by',$created_by);
	$this->db->or_where('tbl_tts_task.tts_task_assigned_to',$created_by);
	$this->db->group_end();
	}
	//$this->db->order_by('tbl_tts_task.tts_task_status_id','ASC');
	//$this->db->order_by('tbl_tts_task.tts_task_id','desc');
	// custom order logic
	$this->db ->order_by('FIELD ( tbl_tts_task.tts_task_status_id, 2, 1, 3 )');
	$qry = $this->db->get();
	return  $qry->result();
}


	  public function getTTSTaskUsers($created_by = 0){

		$this->db->select('tbl_user.user_id,tbl_user.user_full_name');
	  $this->db->from('tbl_tts_task');
	  $this->db->join('tbl_user', 'tbl_tts_task.tts_task_assigned_to = tbl_user.user_id');
	  $this->db->where('tbl_tts_task.tts_task_delete_status','no');
	  if($created_by != 0){
		$this->db->group_start();
	  $this->db->where('tbl_tts_task.created_by',$created_by);
	  $this->db->or_where('tbl_tts_task.tts_task_assigned_to',$created_by);
	  $this->db->group_end();

	  }
	  $this->db->order_by('tbl_user.user_full_name','asc');
	  $this->db->group_by('tbl_tts_task.tts_task_assigned_to');
	  $qry = $this->db->get();
	  return  $qry->result_array();

}

  public function getTTSTaskProjects($created_by = 0){

		$this->db->select('tbl_project.project_id,tbl_project.project_title');
	  $this->db->from('tbl_tts_task');
	  $this->db->join('tbl_project', 'tbl_tts_task.project_id = tbl_project.project_id');
	  $this->db->where('tbl_tts_task.tts_task_delete_status','no');
	  $this->db->where('tbl_project.project_status',1);
	  if($created_by != 0){
		$this->db->group_start();
	  $this->db->where('tbl_tts_task.created_by',$created_by);
	  $this->db->or_where('tbl_tts_task.tts_task_assigned_to',$created_by);
	  $this->db->group_end();

	  }
	  $this->db->order_by('tbl_project.project_title','asc');
	  $this->db->group_by('tbl_tts_task.project_id');
	  $qry = $this->db->get();
	  return  $qry->result_array();
}

		public function projectsAllTasksListing($created_by = 0, $tts_task_status_id='', $project_id=''){ 

			$this->db->select('*');
			$this->db->from('tbl_tts_task');
			$this->db->where('tbl_tts_task.tts_task_delete_status','no');
			$this->db->where('tbl_tts_task.tts_task_status_id',$tts_task_status_id);
			$this->db->where('tbl_tts_task.project_id',$project_id);
			if($created_by != 0){
			  $this->db->group_start();
			$this->db->where('tbl_tts_task.created_by',$created_by);
			$this->db->or_where('tbl_tts_task.tts_task_assigned_to',$created_by);
			$this->db->group_end();
			}
			$this->db->order_by('tbl_tts_task.tts_task_id','asc');
			$qry = $this->db->get();
			return  $qry->result();
			
		}



   //TTS Notification

  public function tts_user_notification($user_id='',$status='',$notification_id=''){
		 
		$this->db->select('*');
		$this->db->from('tbl_tts_notification');
		$this->db->join('tbl_tts_notification_recipient', 'tbl_tts_notification_recipient.tts_notification_id = tbl_tts_notification.tts_notification_id');
		if($status === 0){
		// print_data($status);
			$this->db->where('tbl_tts_notification_recipient.read_status',$status);
		}

		if($user_id){
			$this->db->where('tbl_tts_notification_recipient.user_id',$user_id);
		}

		if($notification_id){
			$this->db->where('tbl_tts_notification.tts_notification_id',$notification_id);
		}
		$this->db->order_by('tbl_tts_notification_recipient.tts_notification_id','desc');
		$qry = $this->db->get();
		// echo $this->db->last_query(); die;
		// print_data($status);
		// print_data($qry->result());
		return  $qry->result();

	}



	// To get all parent task names from last level task id
	    public function allParentNames($id){
        $this->db->select('task_title, project_task_id, project_task_parent_id');
        $this->db->from('tbl_project_task');
        $this->db->where('project_task_id', $id);
		$this->db->where('task_delete_status', 'no');
        $child = $this->db->get();
        $resData = $child->result();
		
		foreach($resData as $Val){ 
			array_push($_SESSION['task_titles'], $Val->task_title); 
		}
        foreach($resData as $Val){
        	if($Val->project_task_parent_id!=0){
            	$parents = $this->allParentNames($Val->project_task_parent_id);
        	}
        }
		$newArr = $_SESSION['task_titles'];
        return array_unique($newArr);       
    }

     public function getAgencyProject($agency_id, $show_all_pro=''){
		$this->db->select('tbl_project_agency.*,tbl_project.project_id,project_title,project_status');
		$this->db->from('tbl_project_agency');
		$this->db->join('tbl_project', 'tbl_project.project_id = tbl_project_agency.project_id');
		if($show_all_pro != 1){
		$this->db->where('tbl_project_agency.agency_id',$agency_id);
		}
		if($this->session->userdata('cv_user_id') != 1){
		$this->db->where('tbl_project.project_status=',1);
		}
		$this->db->group_by('tbl_project.project_id');
		$this->db->order_by('tbl_project.project_title', 'asc');
		$query=$this->db->get();
		return $query->result();
	}

	public function getTTSTasksCountType($id = 0, $type=1){

		$this->db->select('tbl_tts_task.tts_task_id');
		$this->db->from('tbl_tts_task');
		$this->db->where('tbl_tts_task.tts_task_delete_status','no');
		if($type == 1){
			$this->db->where('tbl_tts_task.created_by',$id);
		}else{
			$this->db->where('tbl_tts_task.tts_task_assigned_to',$id);
		}
		
		$qry = $this->db->get();
		return  count($qry->result_array());
	}
	public function getTTSTasksListType($id = 0, $type=1){

		$this->db->select('*');
		$this->db->from('tbl_tts_task');
		$this->db->where('tbl_tts_task.tts_task_delete_status','no');
		if($type == 1){
			$this->db->where('tbl_tts_task.created_by',$id);
		}else{
			$this->db->where('tbl_tts_task.tts_task_assigned_to',$id);
		}
		$qry = $this->db->get();
		return  $qry->result();

	}
	
	public function getProTrackTaskDetailsByTaskID($task_id){
        $this->db->select('tbl_project_task.*, tbl_project.project_title, tbl_project_track.project_track_title');
        $this->db->from('tbl_project_task');
		$this->db->join('tbl_project', 'tbl_project.project_id = tbl_project_task.project_id');
		$this->db->join('tbl_project_track', 'tbl_project_track.project_track_id = tbl_project_task.project_track_id', 'LEFT');
		$this->db->where('tbl_project_task.project_task_id', $task_id);
        $res = $this->db->get();       
        return $res->row();
        
    }

    public function getResultDependent($tbl,$clms='*',$whr='',$order_by='',$limit=''){
			
		$this->db->select($clms);
		$this->db->from($tbl);
		if($whr!=''){
		$this->db->where($whr);
					}
		if($order_by!=''){
		$this->db->order_by($order_by['col_name'], $order_by['order']);
		}
		if($limit!=''){
		$this->db->limit($limit);
		}
		$query=$this->db->get();
		return $query->result();
	}
	
	public function getTaskWithSubDataByProjectIdNew($inputArr=array()){
		$parent_id = 0;	
		$task_id = '';
		// echo "<pre>";
		// print_r($inputArr); die;
		if($task_id!=''){ $parent_id = $task_id; }
        $this->db->select('tbl_project_task.*, tbl_agency.agency_name');
        $this->db->from('tbl_project_task');
		$this->db->join('tbl_project', 'tbl_project.project_id = tbl_project_task.project_id');
		$this->db->join('tbl_agency', 'tbl_agency.agency_id = tbl_project.project_department_id', 'LEFT');
		$this->db->where('tbl_project_task.project_task_parent_id', $parent_id);
		$this->db->where('tbl_project_task.task_delete_status', 'no');
		if(isset($inputArr['project_id']) && $inputArr['project_id']!='' && $inputArr['project_id']!='0'){
			$this->db->where('tbl_project_task.project_id', $inputArr['project_id']);
		}
		if(isset($inputArr['project_track_id']) && $inputArr['project_track_id']!='' && $inputArr['project_track_id']!='0'){
			$this->db->where('tbl_project_task.project_track_id', $inputArr['project_track_id']);
		}
		if(isset($inputArr['project_stage_id']) && $inputArr['project_stage_id']!='' && $inputArr['project_stage_id']!='0'){
			$this->db->where('tbl_project_task.project_stage_id', $inputArr['project_stage_id']);
		}
		//$this->db->where('tbl_project.project_status', 1);
		$this->db->order_by('tbl_project_task.sort_order', 'asc');
        $parent = $this->db->get();       
        $categories = $parent->result();
		
        $i=0;
        foreach($categories as $p_cat){
            $categories[$i]->sub_task = $this->sub_tasks($p_cat->project_task_id);
            $i++;
        }
        return $categories;
    }
	
	// To get all parent task names from last level task id
		public function allParentIds($id){
        $this->db->select('task_title, project_task_id, project_task_parent_id');
        $this->db->from('tbl_project_task');
        $this->db->where('project_task_id', $id);
		$this->db->where('task_delete_status', 'no');
        $child = $this->db->get();
        $resData = $child->result();
		
		foreach($resData as $Val){ 
			array_push($_SESSION['parent_task_ids'], $Val->project_task_id); 
		}
        foreach($resData as $Val){
        	if($Val->project_task_parent_id!=0){
            	$parents = $this->allParentIds($Val->project_task_parent_id);
        	}
        }
		$newArr = $_SESSION['parent_task_ids'];
        return array_unique($newArr);       
    }
	
		public function getCustomTask($taskIdArr){
			$this->db->select('*');
			$this->db->from('tbl_project_task');
			$this->db->where('task_delete_status', 'no');
			//$this->db->where('project_task_id !=', $task_id);
			$this->db->where_in('project_task_id', $taskIdArr);
			$query = $this->db->get();
			$Data = $query->result_array();
			return $Data;
		}
		public function getCustomActivity($taskIdArr){
			$this->db->select('*');
			$this->db->from('tbl_project_task_activity');
			$this->db->where('activity_delete_status', 'no');
			//$this->db->where('project_task_id !=', $task_id);
			$this->db->where_in('project_task_id', $taskIdArr);
			$query = $this->db->get();
			$Data = $query->result_array();
			return $Data;
		}
		
		public function getApproverList($userPro=array()){
			$this->db->select('tbl_notification.*');
			$this->db->from('tbl_notification');
			$this->db->join('tbl_notification_recipient', 'tbl_notification_recipient.notification_id = tbl_notification.notification_id');
			//$this->db->where('tbl_notification.timeline_status !=', 'void');
			if(!empty($userPro)){
				$this->db->where_in('project_id', $userPro);
			}
			$this->db->where('tbl_notification.timeline_status', 'pending');
			$this->db->where('tbl_notification_recipient.user_id', $this->session->userdata('cv_user_id'));
			$res = $this->db->get();       
			return $res->result();
		}

	public function getActivityObservationHistory($project_task_activity_id,$limit=5){	

		$this->db->select('tbl_observation_history.*,tbl_user.user_full_name,tbl_user.user_email,tbl_user.user_designation,tbl_agency.agency_name');
		$this->db->from('tbl_observation_history');
		$this->db->join('tbl_user', 'tbl_user.user_id = tbl_observation_history.updated_by');
		$this->db->join('tbl_agency', 'tbl_user.agency_id = tbl_agency.agency_id');
		$this->db->where('tbl_observation_history.project_task_activity_id',$project_task_activity_id);
		$this->db->where('tbl_observation_history.remark_message!=','');
		$this->db->where('tbl_observation_history.remark_message IS NOT NULL', null, false);
		$this->db->order_by('tbl_observation_history.remark_id', 'desc');
		$query=$this->db->get();
		//echo $this->db->last_query(); die;
		return $query->result();
	}
	public function getResultActivities($tbl,$clms='*',$whr='',$whrIn='',$order_by='',$limit=''){
			
		$this->db->select($clms);
		$this->db->from($tbl);
		if($whr!=''){
		$this->db->where($whr);
					}
					if($whrIn){
		$this->db->where_in('project_task_id', $whrIn);
					}
		if($order_by!=''){
		$this->db->order_by($order_by['col_name'], $order_by['order']);
		}
		if($limit!=''){
		$this->db->limit($limit);
		}
		$query=$this->db->get();
		//echo $this->db->last_query(); die;
		return $query->result();
	}	 

	  public function rawQuerys($sql){
    	//$sql="Select * from my_table where 1";    
	    $query = $this->db->query($sql);
	  
    }
	
	public function getTPIObservatonHistory($tpi_observation_id){	
		$this->db->select('tbl_tpi_observation_history.*,tbl_user.user_full_name,tbl_user.user_email,tbl_user.user_designation,tbl_user.user_image,tbl_agency.agency_name');
		$this->db->from('tbl_tpi_observation_history');
		$this->db->join('tbl_user', 'tbl_user.user_id = tbl_tpi_observation_history.updated_by');
		$this->db->join('tbl_agency', 'tbl_agency.agency_id = tbl_user.agency_id');
		$this->db->where('tbl_tpi_observation_history.tpi_observation_id',$tpi_observation_id);
		//$this->db->where('tbl_tpi_observation_history.history_of',2);
		$this->db->order_by('tbl_tpi_observation_history.tpi_observation_history_id', 'desc');
		$query=$this->db->get();
		//echo $this->db->last_query(); die;
		return $query->result();
	}
	public function getTPIObservatonHistoryDocs($tpi_observation_history_id){	
		$this->db->select('*');
		$this->db->from('tbl_tpi_observation_history_doc');
		$this->db->where('tpi_observation_history_id',$tpi_observation_history_id);
		$this->db->where('is_delete',0);
		$this->db->order_by('tpi_observation_history_doc_id', 'desc');
		$query=$this->db->get();
		//echo $this->db->last_query(); die;
		return $query->result();
	}
	public function getTPIObservatonHistoryDocsParent($tpi_observation_id){	
		$this->db->select('*');
		$this->db->from('tbl_tpi_observation_doc');
		$this->db->where('tpi_observation_id',$tpi_observation_id);
		$this->db->where('is_delete',0);
		$this->db->order_by('tpi_observation_doc_id', 'desc');
		$query=$this->db->get();
		//echo $this->db->last_query(); die;
		return $query->result();
	}
	public function getTPIObservatonHistoryDocsParentLog($tpi_observation_history_id){	
		$this->db->select('*');
		$this->db->from('tbl_tpi_observation_doc');
		$this->db->where('tpi_observation_history_id',$tpi_observation_history_id);
		$this->db->where('is_delete',0);
		$this->db->order_by('tpi_observation_doc_id', 'desc');
		$query=$this->db->get();
		//echo $this->db->last_query(); die;
		return $query->result();
	}
}