<?php if (! defined('BASEPATH')) exit('No direct script access allowed');
class CommonMdl extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}
	public function insertRow($data_arr, $tbl)
	{
		$this->db->insert($tbl, $data_arr);
		return $this->db->insert_id();
	}
	
	public function insertinBatch($arr, $tbl)
	{
		return $this->db->insert_batch($tbl, $arr);
	}

	public function fetchNumRows($tbl, $cond = '', $groupby = '')
	{
		$this->db->select('*');
		$this->db->from($tbl);
		if ($cond != '') {
			$this->db->where($cond);
		}
		if ($groupby != '') {
			$this->db->group_by($groupby);
		}
		$query = $this->db->get();
		//echo $this->db->last_query();die();
		return $query->num_rows();
	}
	public function getRow($tbl, $clms = '*', $whr = '', $order_by = '')
	{
		$this->db->select($clms);
		$this->db->from($tbl);
		if ($whr) {
			$this->db->where($whr);
		}
		if ($order_by != '') {
			$this->db->order_by($order_by['col_name'], $order_by['order']);
		}
		$q =	$this->db->get();
		//echo $this->db->last_query();die();
		return $q->num_rows() ? $q->row() : '';
	}
	public function getResult($tbl, $clms = '*', $whr = '', $order_by = '', $limit = '')
	{

		$this->db->select($clms);
		$this->db->from($tbl);
		if ($whr != '') {
			$this->db->where($whr);
		}
		if ($order_by != '') {
			$this->db->order_by($order_by['col_name'], $order_by['order']);
		}
		if ($limit != '') {
			$this->db->limit($limit);
		}
		$query = $this->db->get();
		return $query->result();
	}
	public function getResultpaingnation($tbl, $clms = '*', $whr = '', $order_by = '', $limit = '', $start = '')
	{
		$this->db->select($clms);
		$this->db->from($tbl);
		if ($whr != '') {
			$this->db->where($whr);
		}
		if ($order_by != '') {
			$this->db->order_by($order_by['col_name'], $order_by['order']);
		}
		if ($limit != '') {
			$this->db->limit($limit, $start);
		}
		$query = $this->db->get();
		return $query->result();
	}
	public function deleteRecord($tbl, $whr)
	{
		if ($this->db->delete($tbl, $whr)) {
			return true;
		}
	}
	public function updateData($date_arr, $whr, $tbl)
	{
		$this->db->where($whr);
		if ($this->db->update($tbl, $date_arr)) {
			return true;
		}
	}
	public function select_avg($tbl, $clms = '*', $whr = '')
	{
		$this->db->select_avg($clms);
		$this->db->from($tbl);
		$this->db->where($whr);
		$query = $this->db->get();
		return $query->result();
	}
	public function select_dynamic_columns($tbl, $clms = '*', $condArr = '')
	{
		$this->db->select($clms);
		$this->db->from($tbl);
		if (isset($condArr['zone']) && $condArr['zone'] != 0) {
			$this->db->where('zone_id', $condArr['zone']);
		}
		if (isset($condArr['city']) && $condArr['city'] != 0) {
			$this->db->where('city_id', $condArr['city']);
		}
		if (isset($condArr['saap_year']) && $condArr['saap_year'] != 0) {
			$this->db->where('saap_year_id', $condArr['saap_year']);
		}
		$query = $this->db->get();
		return $query->result_array();
	}
	public function selectSum($tbl, $clms = '*', $whr = '')
	{
		$this->db->select_sum($clms);
		$this->db->from($tbl);
		$query = $this->db->get();
		return $query->row();
	}
	public function getResultArray($tbl, $clms = '*', $whr = '', $order_by = '', $limit = '')
	{
		$this->db->select($clms);
		$this->db->from($tbl);
		if ($whr != '') {
			$this->db->where($whr);
		}
		if ($order_by != '') {
			$this->db->order_by($order_by['col_name'], $order_by['order']);
		}
		if ($limit != '') {
			$this->db->limit($limit);
		}
		$query = $this->db->get();
		return $query->result_array();
	}

	public function getUsersProjectCount($user_id, $department_id = '', $project_id = '', $mantri_approval = '',$limit = null, $offset = null, $filter=array()) {
    $this->db->from('tbl_user_project');
    $this->db->join('tbl_project', 'tbl_project.project_id = tbl_user_project.project_id');
    $this->db->where('tbl_user_project.user_id', $user_id);
    $this->db->where('tbl_user_project.allowed_status', 1);
    $this->db->where('tbl_project.is_deleted', 0);

	if (!empty($filters['likes']) && is_array($filters['likes'])) {
        foreach ($filters['likes'] as $column => $value) {
            if ($value !== '') {
                $this->db->like($column, $value);
            }
        }
    }

    // 2. WHERE Filters (Exact match ke liye)
    if (!empty($filters['wheres']) && is_array($filters['wheres'])) {
        foreach ($filters['wheres'] as $column => $value) {
            if ($value !== '') {
                $this->db->where($column, $value);
            }
        }
    }
    
    // Baaki filters bhi apply karein taaki sahi count mile
    if($department_id != '') $this->db->where('tbl_project.project_department_id', $department_id);
    
    return $this->db->count_all_results();
  }

	public function getUsersProject($user_id, $department_id = '', $project_id = '', $mantri_approval = '',$limit = null, $offset = null,$filter=array()){
		$this->db->select('tbl_user_project.*,tbl_project.project_department_id,tbl_project.project_title,tbl_project.group_name_id,tbl_project.project_type,tbl_project.project_budget_cost,tbl_project.project_department_id, tbl_project.is_kumbh,tbl_project.contract_amount,tbl_project.is_critical_project,tbl_project.project_document,tbl_project.contact_user_id,tbl_project.project_lat,tbl_project.project_long,tbl_project.project_status,tbl_project.proposed_tentative_cost');
		$this->db->from('tbl_user_project');
		$this->db->join('tbl_project', 'tbl_project.project_id = tbl_user_project.project_id');
		$this->db->where('tbl_user_project.user_id', $user_id);
		$this->db->where('tbl_user_project.allowed_status',1);


		if($this->session->userdata('cv_user_id') != 1){
			$this->db->where('tbl_project.project_status=', 1);
		}
		if ($department_id != '') {
			$this->db->where('tbl_project.project_department_id=', $department_id);
		}if ($mantri_approval != '') {
			$this->db->where('tbl_project.mantri_approval=', $mantri_approval);
		}
		if ($project_id != '') {
			$this->db->where('tbl_project.project_id=', $project_id);
		}
		$this->db->where('tbl_project.is_deleted', 0);
        
		if (!empty($filters['likes']) && is_array($filters['likes'])) {
			foreach ($filters['likes'] as $column => $value) {
				if ($value !== '') {
					$this->db->like($column, $value);
				}
			}
		}

		// 2. WHERE Filters (Exact match ke liye)
		if (!empty($filters['wheres']) && is_array($filters['wheres'])) {
			foreach ($filters['wheres'] as $column => $value) {
				if ($value !== '') {
					$this->db->where($column, $value);
				}
			}
		}

		$this->db->order_by('tbl_project.project_title', 'asc');
		$this->db->group_by('tbl_project.project_id');
		// --- Pagination Logic ---
		if ($limit !== null && $offset !== null) {
			$this->db->limit($limit, $offset);
		}
		$query = $this->db->get();
		return $query->result();
	}
	public function getActivityObservationHistory($project_task_activity_id)
	{
		$this->db->select('tbl_observation_history.*,tbl_user.user_full_name,tbl_user.user_email,tbl_user.user_designation,tbl_user.user_image,tbl_agency.agency_name');
		$this->db->from('tbl_observation_history');
		$this->db->join('tbl_user', 'tbl_user.user_id = tbl_observation_history.updated_by');
		$this->db->join('tbl_agency', 'tbl_user.agency_id = tbl_agency.agency_id');
		$this->db->where('tbl_observation_history.project_task_activity_id', $project_task_activity_id);
		$this->db->order_by('tbl_observation_history.remark_id', 'desc');
		$query = $this->db->get();
		return $query->result();
	}
	public function getTTSTaskObservationHistory($tts_task_id)
	{
		$this->db->select('tbl_tts_task_status_history.*,tbl_user.user_full_name,tbl_user.user_email,tbl_user.user_designation,tbl_agency.agency_name');
		$this->db->from('tbl_tts_task_status_history');
		$this->db->join('tbl_user', 'tbl_user.user_id = tbl_tts_task_status_history.created_by');
		$this->db->join('tbl_agency', 'tbl_user.agency_id = tbl_agency.agency_id');
		$this->db->where('tbl_tts_task_status_history.tts_task_id', $tts_task_id);
		$this->db->order_by('tbl_tts_task_status_history.tts_task_status_history_id', 'desc');
		$query = $this->db->get();
		return $query->result();
	}
	## ANKUR 11-01-2020 CHAT 
	// public function getUserChats($user_id, $cond='', $order_by='', $like=""){
	// 	$this->db->select('tbl_user_chat.*,sender.user_full_name as sender_name, sender.user_designation as sender_designation,sender.login_time as sender_login_time,sender.is_login as sender_is_login, receiever.user_full_name as reciever_name, receiever.user_designation as receiever_designation,receiever.login_time as receiever_login_time,receiever.is_login as receiever_is_login');
	// 	$this->db->from('tbl_user_chat');
	// 	$this->db->join('tbl_user sender', 'sender.user_id = tbl_user_chat.sender_user_id', 'left');
	// 	$this->db->join('tbl_user as receiever', 'receiever.user_id = tbl_user_chat.receiver_user_id', 'left');
	// 	## LOGIN USER CHECK
	// 	$this->db->group_start();
	// 	$this->db->where('tbl_user_chat.sender_user_id',$user_id);
	// 	$this->db->or_where('tbl_user_chat.receiver_user_id=',$user_id);
	// 	## LOGIN USER CHECK
	// 	if($cond!=""){
	// 		$this->db->where($cond);
	// 	}
	// 	$this->db->group_end();
	// 	if($order_by!=""){
	// 		$this->db->order_by($order_by);
	// 	}else{
	// 		$this->db->order_by('tbl_user_chat.chat_id', 'DESC');
	// 	}
	// 	## SEARCH USERS
	// 	if($like!=""){
	// 		$this->db->group_start();
	// 		$this->db->like('sender.user_full_name', $like);
	// 		$this->db->or_like('receiever.user_full_name', $like);
	// 		$this->db->group_end();
	// 	}
	// 	## SEARCH USERS
	// 	//$this->db->where('sender.user_status', 1);
	// 	$query=$this->db->get();
	// 	$results = $query->result();
	// 	//echo $this->db->last_query();exit;
	// 	## USERS WITH THEIR MESSAGES
	// 	$existing = [];
	//   	$userMessages = [];
	//   	foreach ($results as $key => $user) {
	//   		$user1 = [];
	//   		if($user->sender_user_id!=$user_id){
	//   			if(!in_array($user->sender_user_id, $existing)){
	//   				$user1['chat_id'] = $user->chat_id;
	//   				$user1['chat_message'] = $user->chat_message;
	//   				$user1['is_read'] = $user->is_read;
	//   				$user1['created_on'] = $user->created_on;
	//   				$user1['user_name'] = $user->sender_name;
	//   				$user1['user_id'] = $user->sender_user_id;
	//   				$user1['user_designation'] = $user->sender_designation;
	// 				$user1['login_time'] = $user->sender_login_time;
	// 				$user1['is_login'] = $user->sender_is_login;
	// 				$user1['is_received'] = 1;
	//   				array_push($existing, $user->sender_user_id);
	//   				array_push($userMessages, $user1);
	//   			}
	//   		}else{
	//   			if(!in_array($user->receiver_user_id, $existing)){
	//   				$user1['chat_id'] = $user->chat_id;
	//   				$user1['chat_message'] = $user->chat_message;
	//   				$user1['is_read'] = $user->is_read;
	//   				$user1['created_on'] = $user->created_on;
	//   				$user1['user_name'] = $user->reciever_name;
	//   				$user1['user_id'] = $user->receiver_user_id;
	//   				$user1['user_designation'] = $user->receiever_designation;
	// 				$user1['login_time'] = $user->receiever_login_time;
	// 				$user1['is_login'] = $user->receiever_is_login;
	// 				$user1['is_received'] = 0;
	//   				array_push($existing, $user->receiver_user_id);
	//   				array_push($userMessages, $user1);
	//   			}
	//   		}
	//   	}
	//   	## USERS WITH THEIR MESSAGES
	//   	## ALL REMAINING USERS
	//   	array_push($existing, $user_id);
	//   	$this->db->select('*');
	// 	$this->db->from('tbl_user');
	// 	$this->db->where_not_in('tbl_user.user_id', $existing);
	// 	$this->db->where('tbl_user.user_status', 1);
	// 	$this->db->order_by('tbl_user.is_login', 'DESC');
	// 	if($like!=""){
	// 		$this->db->like('tbl_user.user_full_name', $like);
	// 	}
	// 	$query=$this->db->get();
	// 	$usersList = $query->result();
	// 	foreach ($usersList as $key => $user) {
	// 		$user1 = [];
	// 		$user1['chat_id'] = 0;
	// 		$user1['chat_message'] = "Click here to start chat.";
	// 		$user1['is_read'] = 0;
	// 		$user1['created_on'] = '';
	// 		$user1['user_name'] = $user->user_full_name;
	// 		$user1['user_id'] = $user->user_id;
	// 		$user1['user_designation'] = $user->user_designation;
	// 		$user1['login_time'] = $user->login_time;
	// 		$user1['is_login'] = $user->is_login;
	// 		$user1['is_received'] = 0;
	// 		array_push($userMessages, $user1);
	// 	}
	//   	return $userMessages;
	// }
	## ANKUR 11-01-2020 CHAT 
	public function getUserChats($user_id, $cond = '', $order_by = '', $like = "")
	{
		$this->db->select('tbl_user_chat.*,sender.user_full_name as sender_name, sender.user_designation as sender_designation,sender.login_time as sender_login_time,sender.is_login as sender_is_login, receiever.user_full_name as reciever_name, receiever.user_designation as receiever_designation,receiever.login_time as receiever_login_time,receiever.is_login as receiever_is_login');
		$this->db->from('tbl_user_chat');
		$this->db->join('tbl_user sender', 'sender.user_id = tbl_user_chat.sender_user_id', 'left');
		$this->db->join('tbl_user as receiever', 'receiever.user_id = tbl_user_chat.receiver_user_id', 'left');
		## LOGIN USER CHECK
		$this->db->group_start();
		$this->db->where('tbl_user_chat.sender_user_id', $user_id);
		$this->db->or_where('tbl_user_chat.receiver_user_id=', $user_id);
		## LOGIN USER CHECK
		if ($cond != "") {
			$this->db->where($cond);
		}
		$this->db->group_end();
		$this->db->group_start();
		$this->db->where(['sender.user_delete_status' => 'no', 'receiever.user_delete_status' => 'no', 'sender.user_type' => 'cv', 'receiever.user_type' => 'cv', 'sender.user_status' => 1, 'receiever.user_status' => 1]);
		//$this->db->where(['sender.user_status' => 1, 'receiever.user_status' => 1]);
		$this->db->group_end();
		if ($order_by != "") {
			$this->db->order_by($order_by);
		} else {
			$this->db->order_by('tbl_user_chat.chat_id', 'DESC');
		}
		## SEARCH USERS
		if ($like != "") {
			$this->db->group_start();
			$this->db->like('sender.user_full_name', $like);
			$this->db->or_like('receiever.user_full_name', $like);
			$this->db->group_end();
		}
		## SEARCH USERS
		//$this->db->where('sender.user_status', 1);
		$query = $this->db->get();
		$results = $query->result();
		//echo $this->db->last_query();exit;
		## USERS WITH THEIR MESSAGES
		$existing = [];
		$userMessages = [];
		foreach ($results as $key => $user) {
			$user1 = [];
			if ($user->sender_user_id != $user_id) {
				if (!in_array($user->sender_user_id, $existing)) {
					$user1['chat_id'] = $user->chat_id;
					$user1['chat_message'] = $user->chat_message;
					$user1['is_read'] = $user->is_read;
					$user1['created_on'] = $user->created_on;
					$user1['user_name'] = $user->sender_name;
					$user1['user_id'] = $user->sender_user_id;
					$user1['user_designation'] = $user->sender_designation;
					$user1['login_time'] = $user->sender_login_time;
					$user1['is_login'] = $user->sender_is_login;
					$user1['is_received'] = 1;
					array_push($existing, $user->sender_user_id);
					array_push($userMessages, $user1);
				}
			} else {
				if (!in_array($user->receiver_user_id, $existing)) {
					$user1['chat_id'] = $user->chat_id;
					$user1['chat_message'] = $user->chat_message;
					$user1['is_read'] = $user->is_read;
					$user1['created_on'] = $user->created_on;
					$user1['user_name'] = $user->reciever_name;
					$user1['user_id'] = $user->receiver_user_id;
					$user1['user_designation'] = $user->receiever_designation;
					$user1['login_time'] = $user->receiever_login_time;
					$user1['is_login'] = $user->receiever_is_login;
					$user1['is_received'] = 0;
					array_push($existing, $user->receiver_user_id);
					array_push($userMessages, $user1);
				}
			}
		}
		## USERS WITH THEIR MESSAGES
		## ALL REMAINING USERS
		array_push($existing, $user_id);
		$this->db->select('*');
		$this->db->from('tbl_user');
		$this->db->where_not_in('tbl_user.user_id', $existing);
		$this->db->where('tbl_user.user_status', 1);
		$this->db->where('user_delete_status', 'no');
		$this->db->where('user_type', 'cv');
		$this->db->order_by('tbl_user.is_login', 'DESC');
		if ($like != "") {
			$this->db->like('tbl_user.user_full_name', $like);
		}
		$query = $this->db->get();
		$usersList = $query->result();
		foreach ($usersList as $key => $user) {
			$user1 = [];
			$user1['chat_id'] = 0;
			$user1['chat_message'] = "Click here to start chat.";
			$user1['is_read'] = 0;
			$user1['created_on'] = '';
			$user1['user_name'] = $user->user_full_name;
			$user1['user_id'] = $user->user_id;
			$user1['user_designation'] = $user->user_designation;
			$user1['login_time'] = $user->login_time;
			$user1['is_login'] = $user->is_login;
			$user1['is_received'] = 0;
			array_push($userMessages, $user1);
		}
		return $userMessages;
	}
	public function getUserChatThread($user_id, $active_user_id, $limit = "", $start = "", $minId = "")
	{
		$this->db->select('tbl_user_chat.*,sender.user_full_name as sender_name, sender.user_designation as sender_designation,sender.login_time as sender_login_time,sender.is_login as sender_is_login, receiever.user_full_name as reciever_name, receiever.user_designation as receiever_designation,receiever.login_time as receiever_login_time,receiever.is_login as receiever_is_login');
		$this->db->from('tbl_user_chat');
		$this->db->join('tbl_user sender', 'sender.user_id = tbl_user_chat.sender_user_id', 'left');
		$this->db->join('tbl_user as receiever', 'receiever.user_id = tbl_user_chat.receiver_user_id', 'left');
		## LOGIN USER CHECK
		$this->db->group_start();
		$this->db->where('tbl_user_chat.sender_user_id', $user_id);
		$this->db->or_where('tbl_user_chat.receiver_user_id=', $user_id);
		$this->db->group_end();
		## LOGIN USER CHECK
		## ACTIVE USER CHECK
		$this->db->group_start();
		$this->db->where('tbl_user_chat.sender_user_id', $active_user_id);
		$this->db->or_where('tbl_user_chat.receiver_user_id=', $active_user_id);
		$this->db->group_end();
		## ACTIVE USER CHECK
		if ($minId != '') {
			$this->db->where('tbl_user_chat.chat_id >', $minId);
		}
		if ($limit != '' && $start != '') {
			$this->db->limit($limit, $start);
		}
		$this->db->order_by('tbl_user_chat.chat_id', 'ASC');
		//$this->db->where('sender.user_status', 1);
		$query = $this->db->get();
		return $query->result();
	}

	// Get Meeting Schedule Users
	public function getMeetingUsers($meeting_schedule_id)
	{
		$this->db->select('tbl_meeting_schedule_user.meeting_schedule_user_id, tbl_meeting_schedule_user.status, tbl_user.user_id, tbl_user.user_full_name, tbl_user.user_image');
		$this->db->from('tbl_meeting_schedule_user');
		$this->db->join('tbl_user', 'tbl_meeting_schedule_user.user_id = tbl_user.user_id');
		$this->db->where('tbl_meeting_schedule_user.meeting_schedule_id', $meeting_schedule_id);
		$query = $this->db->get();
		return $query->result();
	}

	public function updateDataOrCond($date_arr, $whr, $orWhr, $tbl)
	{

		$this->db->group_start();
		$this->db->where($whr);
		$this->db->or_where($orWhr);
		$this->db->group_end();
		if ($this->db->update($tbl, $date_arr)) {
			return true;
		}
	}

	public function getDependenciesByProId($project_id)
	{
		$ids = array();
		$this->db->select('dependent_project_id');
		$this->db->from('tbl_project_dependencies');
		$this->db->where('project_id', $project_id);
		$query = $this->db->get();
		$result = $query->result();
		foreach ($result as $val) {
			array_push($ids, $val->dependent_project_id);
		}
		return $ids;
	}
	public function getDependenciesDetailByProId($project_id)
	{
		$this->db->select('tbl_project_dependencies.dependent_project_id,tbl_project.*');
		$this->db->from('tbl_project_dependencies');
		$this->db->join('tbl_project', 'tbl_project.project_id = tbl_project_dependencies.dependent_project_id');
		$this->db->where('tbl_project_dependencies.project_id', $project_id);
		$this->db->where('tbl_project.project_type', 'cv');
		$this->db->where('tbl_project.project_status', 1);
		$query = $this->db->get();
		return $result = $query->result();
	}

	public function getTaskDependenciesList($project_task_id)
	{
		$this->db->select('tbl_project_task_dependencies.*,tbl_project.project_title, tbl_project_track.project_track_title,tbl_project_task.task_title,tbl_project_stage.stage_name');
		$this->db->from('tbl_project_task_dependencies');
		$this->db->join('tbl_project', 'tbl_project.project_id = tbl_project_task_dependencies.dependent_project_id');
		$this->db->join('tbl_project_stage', 'tbl_project_stage.project_stage_id = tbl_project_task_dependencies.dependent_project_stage_id', 'LEFT');
		$this->db->join('tbl_project_track', 'tbl_project_track.project_track_id = tbl_project_task_dependencies.dependent_project_track_id', 'LEFT');
		$this->db->join('tbl_project_task', 'tbl_project_task.project_task_id = tbl_project_task_dependencies.dependent_project_task_id', 'LEFT');
		$this->db->where('tbl_project_task_dependencies.project_task_id', $project_task_id);
		$this->db->where('tbl_project_task.task_delete_status', 'no');
		$query = $this->db->get();
		return $result = $query->result();
	}

	public function getResultTask($tbl, $clms = '*', $whr = '', $order_by = '', $limit = '')
	{
		$project_id_arr = array();
		if (!array_key_exists("project_id", $whr)) {
			//unset($a['project_id']);
			$proArr = $this->getUsersProject($this->session->userdata('cv_user_id'));
			foreach ($proArr as $proVal) {
				array_push($project_id_arr, $proVal->project_id);
			}
		}
		$this->db->select($clms);
		$this->db->from($tbl);
		if ($whr != '') {
			$this->db->where($whr);
		}
		if (!empty($project_id_arr)) {
			$this->db->where_in('project_id', $project_id_arr);
		}
		if ($order_by != '') {
			$this->db->order_by($order_by['col_name'], $order_by['order']);
		}
		if ($limit != '') {
			$this->db->limit($limit);
		}
		$query = $this->db->get();
		//echo $this->db->last_query(); die; exit;
		return $query->result();
	}
	public function getResultTaskCustom($tbl, $clms = '*', $whr = '', $department_id = '')
	{
		$project_id_arr = array();
		if (!array_key_exists("project_id", $whr)) {
			//unset($a['project_id']);
			$proArr = $this->getUsersProject($this->session->userdata('cv_user_id'), $department_id);
			foreach ($proArr as $proVal) {
				array_push($project_id_arr, $proVal->project_id);
			}
		}
		$this->db->select($clms);
		$this->db->from($tbl);
		if ($whr != '') {
			$this->db->where($whr);
		}
		if (!empty($project_id_arr)) {
			$this->db->where_in('project_id', $project_id_arr);
		}

		$query = $this->db->get();
		//echo $this->db->last_query(); die; exit;
		return $query->result();
	}

	 public function SinglerawQueryObj($sql)
	{
		$query = $this->db->query($sql);
		return $query->row(); 
	}
	
	
	public function rawQuery($sql)
	{
		//$sql="Select * from my_table where 1";    
		$query = $this->db->query($sql);
		return $query->result_array();
	}
	public function rawQueryObj($sql)
	{
		//$sql="Select * from my_table where 1";    
		$query = $this->db->query($sql);
		return $query->result();
	}
	function getLastModifiedActivityByTrackID($project_track_id)
	{
		$sql = "SELECT MAX(updated_on) as last_modified_date FROM tbl_project_task_activity WHERE activity_delete_status = 'no' AND project_track_id =" . $project_track_id;
		$records = $this->rawQuery($sql);
		return @$records[0]['last_modified_date'];
	}
	public function getLastUpdateImg($project_id, $activity_limit = 5, $date_month = 0, $date_year = 0)
	{
		//$no_of_images_per_activity = 20;
		if ($activity_limit == 20) {
			$no_of_images_per_activity = 2;
		} else {
			$no_of_images_per_activity = $activity_limit;
		}
		$retrunArr = array();
		$whr = '';
		if ($date_month != 0 && $date_year != 0) {
			$whr = 'AND MONTH(created_on) = ' . $date_month . ' AND YEAR(created_on) = ' . $date_year;
		}
		$sql = "SELECT *, MONTH(created_on) as updated_month,YEAR(created_on) as updated_year from tbl_task_activity_image_log WHERE project_id = $project_id " . $whr . " order by created_on DESC";
		$query = $this->db->query($sql);
		$dataArr = $query->result_array();
		if (!empty($dataArr)) {
			$image_no = array();
			$k = 0;
			$activities = array();
			foreach ($dataArr as $val) {
				$activity_id = $val['project_task_activity_id'];
				$counts = array_count_values($activities);
				if (!isset($image_no[$activity_id])) {
					$image_no[$activity_id] = array();
				}

				if ($activity_limit == 20) {
					if (!in_array($val['image_no'], $image_no[$activity_id]) && (@$counts[$activity_id] < $no_of_images_per_activity)) {
						$k++;
						array_push($image_no[$activity_id], $val['image_no']);
						array_push($activities, $val['project_task_activity_id']);
						$retrunArr[] = $val;
						if ($activity_limit != 'no') {
							if ($k == $activity_limit) {
								break;
							}
						}
					}
				} else {
					$k++;
					array_push($image_no[$activity_id], $val['image_no']);
					array_push($activities, $val['project_task_activity_id']);
					$retrunArr[] = $val;
					if ($activity_limit != 'no') {
						if ($k == $activity_limit) {
							break;
						}
					}
				}
			}
		}
		return $retrunArr;
	}
	public function getLastUpdateImgtwoactivity($project_id, $activity_limit = 20)
	{
		if ($activity_limit == 20) {
			$no_of_images_per_activity = 2;
		} else {
			$no_of_images_per_activity = $activity_limit;
		}
		$this->db->select('project_id');
		$this->db->from('tbl_user_project');
		$this->db->where('user_id', $this->session->userdata('cv_user_id'));
		$query = $this->db->get();
		//echo $this->db->last_query(); die; exit;
		$r = $query->result_array();
		$simple_array = array(); //simple array
		foreach ($r as $d) {
			$simple_array[] = $d['project_id'];
		}
		$project_ids = implode(',', $simple_array);

		if($project_ids=='' || !empty($project_ids)){
			$project_ids = '(0)';
		}else{
			$project_ids = '(' . $project_ids . ')';
		}

		// $array = array_values($array);
		// WHERE column_name IN (value1, value2, ...)
		// $project_ids = '(' . $project_ids . ')';
		// print_data($project_ids);

		$retrunArr = array();
		$sql = "SELECT *, MONTH(created_on) as updated_month,YEAR(created_on) as updated_year from tbl_task_activity_image_log WHERE project_id IN " . $project_ids . " order by created_on DESC";
		$query = $this->db->query($sql);
		$dataArr = $query->result_array();
		// echo $this->db->last_query();
		// die;
		if (!empty($dataArr)) {
			$image_no = array();
			$k = 0;
			$activities = array();
			foreach ($dataArr as $val) {
				$activity_id = $val['project_task_activity_id'];
				$counts = array_count_values($activities);
				if (!isset($image_no[$activity_id])) {
					$image_no[$activity_id] = array();
				}
				if ($activity_limit == 20) {
					if (!in_array($val['image_no'], $image_no[$activity_id]) && (@$counts[$activity_id] < $no_of_images_per_activity)) {
						$k++;
						array_push($image_no[$activity_id], $val['image_no']);
						array_push($activities, $val['project_task_activity_id']);
						$retrunArr[] = $val;
						if ($k == $activity_limit) {
							break;
						}
					}
				} else {
					$k++;
					array_push($image_no[$activity_id], $val['image_no']);
					array_push($activities, $val['project_task_activity_id']);
					$retrunArr[] = $val;
					if ($k == $activity_limit) {
						break;
					}
				}
			}
		}
		return $retrunArr;
	}




	public function trackListByTaskIds($taskIds)
	{
		$this->db->select('tbl_project_track.*');
		$this->db->from('tbl_project_task');
		$this->db->join('tbl_project_track', 'tbl_project_track.project_track_id = tbl_project_task.project_track_id');
		$this->db->where_in('tbl_project_task.project_task_id', $taskIds);
		$this->db->group_by("tbl_project_task.project_track_id");
		$query = $this->db->get();
		//echo $this->db->last_query(); die;
		return $query->result_array();
	}

	public function taskListByTrakId($taskIds, $trakId)
	{
		$taskIdsData = array();
		$this->db->select('tbl_project_task.project_task_id');
		$this->db->from('tbl_project_task');
		$this->db->join('tbl_project_track', 'tbl_project_track.project_track_id = tbl_project_task.project_track_id');
		$this->db->where('tbl_project_task.project_track_id', $trakId);
		$this->db->where_in('tbl_project_task.project_task_id', $taskIds);
		$query = $this->db->get();
		//echo $this->db->last_query(); die;
		$data = $query->result_array();
		foreach ($data as $val) {
			array_push($taskIdsData, $val['project_task_id']);
		}
		return $taskIdsData;
	}
	public function getMappedStage($project_id)
	{
		$this->db->select('tbl_project_stage_mapping.*,tbl_project_stage.stage_name');
		$this->db->from('tbl_project_stage_mapping');
		$this->db->join('tbl_project_stage', 'tbl_project_stage.project_stage_id = tbl_project_stage_mapping.project_stage_id');
		$this->db->where('tbl_project_stage.stage_status', 1);
		$this->db->where('tbl_project_stage_mapping.project_id', $project_id);
		$query = $this->db->get();
		return $query->result();
	}
	public function getAgencyListByProjectId($project_id)
	{
		$this->db->select('tbl_agency.*');
		$this->db->from('tbl_agency');
		$this->db->join('tbl_project_agency', 'tbl_project_agency.agency_id = tbl_agency.agency_id');
		$this->db->where('tbl_project_agency.project_id', $project_id);
		$query = $this->db->get();
		$data = $query->result();
		return $data;
	}
	public function multpleProjects($project_ids)
	{
		$this->db->select('*');
		$this->db->from('tbl_project');
		$this->db->where_in('project_id', $project_ids);
		$query = $this->db->get();
		return $query->result();
	}
	public function getUserNames($user_ids)
	{
		$this->db->select('user_full_name');
		$this->db->from('tbl_user');
		$this->db->where_in('user_id', $user_ids);
		$query = $this->db->get();
		return $query->result_array();
	}
	public function getUserProjectNames($project_ids = 0)
	{
		$this->db->select('project_title');
		$this->db->from('tbl_project');
		$this->db->where('tbl_project.project_status=', 1);
		$this->db->where_in('project_id', $project_ids);
		$query = $this->db->get();
		return $query->result_array();
	}
	public function getUsersOfAgencyByProject($agency_id, $project_id, $same_user)
	{
		$this->db->select('tbl_user.user_id, tbl_user.user_full_name, tbl_user.user_designation');
		$this->db->from('tbl_user');
		$this->db->join('tbl_user_project', 'tbl_user.user_id = tbl_user_project.user_id AND tbl_user_project.allowed_status = 1');
		$this->db->where('tbl_user.user_status', 1);
		$this->db->where('tbl_user.user_type', 'cv');
		$this->db->where('tbl_user.user_delete_status', 'no');
		if (!$same_user) {
			// $this->db->where('tbl_user.user_id!=',$this->session->userdata('cv_user_id'));
		}
		$this->db->where('tbl_user.agency_id', $agency_id);
		$this->db->where('tbl_user_project.project_id', $project_id);
		$query = $this->db->get();
		return $query->result();
	}
	#### This function use for showing two videos per each activity for one or more project ####
	public function getDasVideos($condArr = array())
	{
		// calling ex---
		// $condArr['project_ids']=array(2);
		// $this->CommonMdl->getDasVideos($condArr);

		$retrunArr = array();
		$item_limit = 5;
		$no_of_video_per_activity = 2;
		if (empty($condArr['project_ids'][0])) {
			$condArr['project_ids'] = array();
			$this->db->select('tbl_user_project.project_id');
			$this->db->from('tbl_user_project');
			$this->db->join('tbl_project', 'tbl_project.project_id = tbl_user_project.project_id');
			$this->db->where('tbl_user_project.user_id', $this->session->userdata('cv_user_id'));
			$this->db->where('tbl_project.project_status=', 1);
			$query = $this->db->get();
			$projectData = $query->result_array();
			foreach ($projectData as $proVal) {
				array_push($condArr['project_ids'], $proVal['project_id']);
			}
		}

		$this->db->select('tbl_task_activity_video_log.*');
		$this->db->from('tbl_task_activity_video_log');
		$this->db->join('tbl_project_task_activity', 'tbl_project_task_activity.project_task_activity_id = tbl_task_activity_video_log.project_task_activity_id');
		$this->db->where('tbl_project_task_activity.activity_delete_status', 'no');
		if (!empty($condArr['project_ids'])) {
			$this->db->where_in('tbl_task_activity_video_log.project_id', $condArr['project_ids']);
		}
		$query = $this->db->get();
		$videoData = $query->result_array();
		if (!empty($videoData)) {
			$video_no = array();
			$k = 0;
			$activities = array();
			foreach ($videoData as $val) {
				$activity_id = $val['project_task_activity_id'];
				$counts = array_count_values($activities);
				if (!isset($video_no[$activity_id])) {
					$video_no[$activity_id] = array();
				}
				if (!in_array($val['video_no'], $video_no[$activity_id]) && (@$counts[$activity_id] <= $no_of_video_per_activity)) {
					$k++;
					array_push($video_no[$activity_id], $val['video_no']);
					array_push($activities, $val['project_task_activity_id']);
					$retrunArr[] = $val;
					if ($k == $item_limit) {
						break;
					}
				}
			}
		}
		return $retrunArr;
	}
	#### This function use for showing all videos per each activity for one or more project ####
	public function getAllVideos($condArr = array())
	{
		$retrunArr = array();
		$item_limit_per_page = 8;
		$page_no = 0;
		if (!empty($condArr['page_no'])) {
			$page_no = $condArr['page_no'];
		}
		$start_limit = $page_no * $item_limit_per_page;
		$end_limit = $start_limit + $item_limit_per_page;
		if (empty($condArr['project_ids'][0])) {
			$condArr['project_ids'] = array();
			$this->db->select('tbl_user_project.project_id');
			$this->db->from('tbl_user_project');
			$this->db->join('tbl_project', 'tbl_project.project_id = tbl_user_project.project_id');
			$this->db->where('tbl_user_project.user_id', $this->session->userdata('cv_user_id'));
			$this->db->where('tbl_project.project_status=', 1);
			$query = $this->db->get();
			$projectData = $query->result_array();
			foreach ($projectData as $proVal) {
				array_push($condArr['project_ids'], $proVal['project_id']);
			}
		}

		$this->db->select('tbl_task_activity_video_log.*');
		$this->db->from('tbl_task_activity_video_log');
		$this->db->join('tbl_project_task_activity', 'tbl_project_task_activity.project_task_activity_id = tbl_task_activity_video_log.project_task_activity_id');
		$this->db->where('tbl_project_task_activity.activity_delete_status', 'no');
		$this->db->where_in('tbl_task_activity_video_log.project_id', $condArr['project_ids']);
		$this->db->limit($item_limit_per_page, $start_limit);
		$query = $this->db->get();
		// echo $this->db->last_query(); die;
		$retrunArr = $query->result_array();
		return $retrunArr;
	}

	public function getLatestAQIImages($project_id = '')
	{
		$this->db->select('tbl_aqi.project_id, tbl_aqi.agency_id, tbl_aqi.wk0_img, tbl_aqi.updated_on, tbl_project.project_title');
		$this->db->from('tbl_aqi');
		$this->db->join('tbl_project', 'tbl_project.project_id = tbl_aqi.project_id', 'LEFT');

		$this->db->where('tbl_aqi.wk0_img !=', '');
		if ($project_id != '') {
			$this->db->where('tbl_aqi.project_id', $project_id);
		}
		$this->db->order_by('tbl_aqi.aqi_id', 'DESC');
		$this->db->limit(5);
		$query = $this->db->get();
		return $query->result_array();
	}
	public function getLastUpdateAqiImg($project_id)
	{

		$d_n = date('d');
		$dname = date('D');
		/*Four*/
		if ($dname == 'Mon') {
			$date = DATE('Y-m-d');
			$t4s = $d_n . " " . date("M");
			$t4_e = date('Y-m-d', strtotime('6 days'));
			$t4e = date('d', strtotime($t4_e)) . " " . date('M', strtotime($t4_e));
		} else if ($dname == 'Tue') {
			$date = $t4_s = date('Y-m-d', strtotime('-1 days'));
			$t4s = date('d', strtotime($t4_s)) . " " . date('M', strtotime($t4_s));
			$t4_e = date('Y-m-d', strtotime('5 days'));
			$t4e = date('d', strtotime($t4_e)) . " " . date('M', strtotime($t4_e));
		} else if ($dname == 'Wed') {
			$date = $t4_s = date('Y-m-d', strtotime('-2 days'));
			$t4s = date('d', strtotime($t4_s)) . " " . date('M', strtotime($t4_s));
			$t4_e = date('Y-m-d', strtotime('4 days'));
			$t4e = date('d', strtotime($t4_e)) . " " . date('M', strtotime($t4_e));
		} else if ($dname == 'Thu') {
			$date = $t4_s = date('Y-m-d', strtotime('-3 days'));
			$t4s = date('d', strtotime($t4_s)) . " " . date('M', strtotime($t4_s));
			$t4_e = date('Y-m-d', strtotime('3 days'));
			$t4e = date('d', strtotime($t4_e)) . " " . date('M', strtotime($t4_e));
		} else if ($dname == 'Fri') {
			$date = $t4_s = date('Y-m-d', strtotime('-4 days'));
			$t4s = date('d', strtotime($t4_s)) . " " . date('M', strtotime($t4_s));
			$t4_e = date('Y-m-d', strtotime('2 days'));
			$t4e = date('d', strtotime($t4_e)) . " " . date('M', strtotime($t4_e));
		} else if ($dname == 'Sat') {
			$date = $t4_s = date('Y-m-d', strtotime('-5 days'));
			$t4s = date('d', strtotime($t4_s)) . " " . date('M', strtotime($t4_s));
			$t4_e = date('Y-m-d', strtotime('1 days'));
			$t4e = date('d', strtotime($t4_e)) . " " . date('M', strtotime($t4_e));
		} else if ($dname == 'Sun') {
			$date = $t4_s = date('Y-m-d', strtotime('-6 days'));
			$t4s = date('d', strtotime($t4_s)) . " " . date('M', strtotime($t4_s));
			$t4e = date('d') . " " . date('M');
		}
		$Y = DATE('Y', strtotime($date));
		$pro_id = array();
		$project_ids = $this->getUsersProject($this->session->userdata('cv_user_id'));
		foreach ($project_ids as $key => $project) {
			array_push($pro_id, $project->project_id);
		}
		$this->db->select('tbl_aqi.project_id,tbl_aqi.wk0_img,tbl_aqi.created_on ,tbl_aqi.updated_on , tbl_project.project_title');
		$this->db->from('tbl_aqi');
		$this->db->join('tbl_project', 'tbl_project.project_id = tbl_aqi.project_id');
		if ($project_id != 0) {
			$this->db->where('tbl_aqi.project_id', $project_id);
		} else {
			if (!empty($pro_id)) {
				$this->db->where_in('tbl_aqi.project_id', $pro_id);
			}
		}

		$this->db->where('tbl_aqi.wk0_img !=', '');
		$this->db->where('tbl_aqi.start_day', $t4s);
		$this->db->where('tbl_aqi.end_day', $t4e);
		$this->db->group_by('tbl_aqi.project_id');
		$query = $this->db->get();
		// echo $this->db->last_query(); die;
		$retrunArr = $query->result_array();
		return $retrunArr;
	}
	public function getAllAqiImges($project_id)
	{
		$pro_id = array();
		$project_ids = $this->getUsersProject($this->session->userdata('cv_user_id'));
		foreach ($project_ids as $key => $project) {
			array_push($pro_id, $project->project_id);
		}
		$this->db->select('tbl_aqi_history.project_id,tbl_aqi_history.wk0_img,tbl_aqi_history.created_on , tbl_project.project_title, MONTH(tbl_aqi_history.created_on) as updated_month,YEAR(tbl_aqi_history.created_on) as updated_year');
		$this->db->from('tbl_aqi_history');
		$this->db->join('tbl_project', 'tbl_project.project_id = tbl_aqi_history.project_id');
		if ($project_id != 0) {
			$this->db->where('tbl_aqi_history.project_id', $project_id);
		} else {
			$this->db->where_in('tbl_aqi_history.project_id', $pro_id);
		}
		$this->db->where('tbl_aqi_history.wk0_img !=', '');
		$this->db->order_by('tbl_aqi_history.id', 'DESC');

		$query = $this->db->get();
		// echo $this->db->last_query(); die;
		$retrunArr = $query->result_array();
		return $retrunArr;
	}


	public function checkInvoiceStatus($invoice_id)
	{
		$returnStatus = '';
		$totalCount = 0;
		$pending = 0;
		$rejected = 0;
		$approved = 0;
		if ($invoice_id != '') {
			$this->db->select('*');
			$this->db->from('tbl_project_invoice_approver');
			$this->db->where('invoice_id', $invoice_id);
			$this->db->where('is_delete', 0);
			$query = $this->db->get();
			//echo $this->db->last_query(); die;
			$result = $query->result();
			if (!empty($result)) {
				foreach ($result as $VAL) {
					$totalCount = $totalCount + 1;
					if ($VAL->approver_status == 'pending') {
						$pending = $pending + 1;
					}
					if ($VAL->approver_status == 'rejected') {
						$rejected = $rejected + 1;
					}
					if ($VAL->approver_status == 'approved') {
						$approved = $approved + 1;
					}
				}


				if (($totalCount) == ($approved + $pending)) {
					$returnStatus = 'partially_approved';
				}
				if ($totalCount == $pending) {
					$returnStatus = 'pending';
				}
				if ($totalCount == $approved) {
					$returnStatus = 'approved';
				}
			}
		}
		return $returnStatus;
	}
	//for DMS and IEC Modules
	public function getAlltypeImages($arr)
	{
		$retrunArr = array();

		//$sql="SELECT * from tbl_task_activity_image_log WHERE project_id !='' order by task_activity_image_log_id  DESC LIMIT 0,10"; 
		//  SELECT tbl_task_activity_image_log.task_activity_image_log_id,tbl_task_activity_image_log.image,tbl_task_activity_image_log.created_on,tbl_project_agency.project_id,tbl_agency.agency_name, `tbl_project_stage_mapping`.`project_stage_id`,`tbl_project_stage`.`stage_name` ,tbl_project.project_title, NULL as document_tag FROM `tbl_task_activity_image_log` LEFT JOIN tbl_project ON tbl_project.project_id=tbl_task_activity_image_log.project_id LEFT JOIN tbl_project_agency ON tbl_project_agency.project_id=tbl_task_activity_image_log.project_id LEFT JOIN  tbl_user ON `tbl_task_activity_image_log`.`created_by`= tbl_user.user_id LEFT JOIN tbl_agency  ON tbl_agency.agency_id=tbl_project_agency.agency_id LEFT JOIN tbl_project_stage_mapping ON `tbl_project_stage_mapping`.`project_id`= tbl_task_activity_image_log.project_id LEFT JOIN  tbl_project_stage ON `tbl_project_stage`.`project_stage_id`= tbl_project_stage_mapping.project_stage_id WHERE tbl_task_activity_image_log.task_activity_image_log_id !=''GROUP BY tbl_task_activity_image_log.task_activity_image_log_id  UNION ALL SELECT `tbl_images`.`id`,tbl_images.document_name, tbl_images.uploaded_on, NULL,NULL,NULL,NULL,NULL, tbl_images.document_tag FROM `tbl_images` LEFT JOIN tbl_doc_tag ON tbl_doc_tag.tbl_image_id=tbl_images.id  where document_name!='' and (document_extension='image/jpeg' OR document_extension='image/png') GROUP BY `tbl_images`.`id`ORDER BY `created_on` DESC  LIMIT 0,10
		$sql = "SELECT tbl_task_activity_image_log.task_activity_image_log_id,tbl_task_activity_image_log.image,tbl_task_activity_image_log.created_on,tbl_task_activity_image_log.created_by,tbl_project_agency.project_id,tbl_agency.agency_name, `tbl_project_stage_mapping`.`project_stage_id`,`tbl_project_stage`.`stage_name` ,tbl_project.project_title, NULL as document_tag
		FROM `tbl_task_activity_image_log` 
		LEFT JOIN tbl_project ON tbl_project.project_id=tbl_task_activity_image_log.project_id 
		LEFT JOIN tbl_project_agency ON tbl_project_agency.project_id=tbl_task_activity_image_log.project_id 
		LEFT JOIN  tbl_user ON `tbl_task_activity_image_log`.`created_by`= tbl_user.user_id 
		LEFT JOIN tbl_agency    ON tbl_user.agency_id  = tbl_agency.agency_id
		LEFT JOIN tbl_project_stage_mapping ON `tbl_project_stage_mapping`.`project_id`= tbl_task_activity_image_log.project_id 
		LEFT JOIN  tbl_project_stage ON `tbl_project_stage`.`project_stage_id`= tbl_project_stage_mapping.project_stage_id 
		WHERE tbl_task_activity_image_log.task_activity_image_log_id !=''GROUP BY tbl_task_activity_image_log.task_activity_image_log_id  
		UNION ALL SELECT `tbl_images`.`id`,
		tbl_images.document_name, 
		tbl_images.uploaded_on, 
		NULL,
		NULL,
		NULL,
		NULL,
		NULL,
		NULL,
		tbl_images.document_tag
		FROM `tbl_images` 
		LEFT JOIN tbl_doc_tag ON tbl_doc_tag.tbl_image_id=tbl_images.id 
		where document_name!='' and (document_extension='image/jpeg' OR document_extension='image/png')
		GROUP BY `tbl_images`.`id`
		ORDER BY `created_on` DESC  LIMIT 0,10";
		$query = $this->db->query($sql);
		$imgArr = $query->result();
		$imgData = array();
		if (!empty($imgArr)) {
			$i = 0;
			foreach ($imgArr as $imgVal) {
				$imgData[$i] = $imgVal;
				$project_id = $imgData[$i]->project_id = $imgVal->project_id;
				$imgData[$i]->img_path = base_url(ACTIVITY_IMAGE . "/" . $imgVal->image);
				$imgData[$i]->img_extension = base_url(ACTIVITY_IMAGE . "/" . $imgVal->image);

				$i++;
			}
		}
		return $imgData;
	}

	public function getAlltypeImagesforlist($arr)
	{
		$retrunArr = array();
		if ($arr) {
			$from_date = $arr[0];
			$to_date = $arr[1];
			$search_input = $arr[2];
			$document_tag = $arr[3];
			if ($document_tag != '') {
				$document_tag_arr = explode(',', $document_tag);
			} else {
				$document_tag_arr = '';
			}
		} else {
			$from_date = '';
			$to_date = '';
			$search_input = '';
			$document_tag = '';
		}
		$condition = "";
		$condition_image1 = "";
		$doccondition = "";
		$search_condition_doc3 = "";
		if ($from_date != '') {
			$condition .= "AND created_on >= '" . $from_date . "' ";
			$condition_image1 .= "AND tbl_task_activity_image_log.created_on >= '" . $from_date . "' ";
			$doccondition .= "AND uploaded_on >= '" . $from_date . "' ";
		}
		if ($to_date != '') {
			$condition .= "AND created_on<='" . $to_date . "' ";
			$condition_image1 .= "AND tbl_task_activity_image_log.created_on <= '" . $to_date . "' ";
			$doccondition .= "AND uploaded_on <= '" . $to_date . "' ";
		}
		if ($search_input != '') {
			$pattern = '/%20/i';
			$string = preg_replace($pattern, ' ', $search_input);
			$project_id_query = $this->db->query("SELECT project_id FROM `tbl_project` where project_title = '$string' ");
			$row = $project_id_query->row();
			if (isset($row)) {
				$project_id = $row->project_id;
			} else {
				$project_id = '';
			}

			$condition_image1 .= "AND (tbl_task_activity_image_log.project_id='" . $project_id . "' OR tbl_agency.agency_name LIKE '%" . $search_input . "%' OR tbl_project_stage.stage_name LIKE '%" . $search_input . "%') ";
			$search_condition_doc3 .= "AND ( document_title LIKE '%" . $search_input . "%'  OR document_name LIKE '%" . $search_input . "%' OR tbl_images.document_tag LIKE '%" . $search_input . "%') ";
		}
		if (!empty($document_tag_arr)) {
			//print_r($document_tag_arr); die;
			$inArrStr = '';
			foreach ($document_tag_arr as $val) {
				$inArrStr .= "'" . $val . "',";
			}
			$inArrStr = rtrim($inArrStr, ',');
			$condition_image1 .= "AND ((tbl_project.project_title IN ($inArrStr))  OR (tbl_agency.agency_name IN ($inArrStr)) OR (tbl_project_stage.stage_name IN ($inArrStr))) ";
			$search_condition_doc3 .= "AND ((tbl_images.document_title IN ($inArrStr))  OR (tbl_images.document_name IN ($inArrStr)) OR (tbl_doc_tag.document_tag IN ($inArrStr))) ";
		}
		// $sql="SELECT * from tbl_task_activity_image_log WHERE project_id !='' $condition order by task_activity_image_log_id  DESC";  
		$sql = "SELECT tbl_task_activity_image_log.task_activity_image_log_id,tbl_task_activity_image_log.image,tbl_task_activity_image_log.created_on,tbl_project_agency.project_id,tbl_agency.agency_name, `tbl_project_stage_mapping`.`project_stage_id`,`tbl_project_stage`.`stage_name` ,tbl_project.project_title, NULL as document_tag
	   FROM `tbl_task_activity_image_log` 
	   LEFT JOIN tbl_project ON tbl_project.project_id=tbl_task_activity_image_log.project_id 
	   LEFT JOIN tbl_project_agency ON tbl_project_agency.project_id=tbl_task_activity_image_log.project_id 
	   LEFT JOIN tbl_agency ON tbl_agency.agency_id=tbl_project_agency.agency_id 
	   LEFT JOIN tbl_project_stage_mapping ON `tbl_project_stage_mapping`.`project_id`= tbl_task_activity_image_log.project_id 
	   LEFT JOIN  tbl_project_stage ON `tbl_project_stage`.`project_stage_id`= tbl_project_stage_mapping.project_stage_id 
	   WHERE tbl_task_activity_image_log.task_activity_image_log_id !=''  $condition_image1 
		GROUP BY tbl_task_activity_image_log.task_activity_image_log_id 
	   UNION ALL SELECT `tbl_images`.`id`,
	   tbl_images.document_name, 
	   tbl_images.uploaded_on, 
	   NULL,
	   NULL,
	   NULL,
	   NULL,
	   NULL,
	   tbl_images.document_tag
	   FROM `tbl_images` 
	   LEFT JOIN tbl_doc_tag ON tbl_doc_tag.tbl_image_id=tbl_images.id 
	   where document_name!='' and ((document_extension='image/jpeg') OR (document_extension='image/jpg') OR (document_extension='image/png')) $doccondition $search_condition_doc3 
	   GROUP BY `tbl_images`.`id`
	   ORDER BY `created_on` DESC";
		$query = $this->db->query($sql);
		$imgArr = $query->result();
		$imgData = array();
		if (!empty($imgArr)) {
			$i = 0;
			foreach ($imgArr as $imgVal) {
				$imgData[$i] = $imgVal;
				$imgData[$i]->img_path = base_url(ACTIVITY_IMAGE . "/" . $imgVal->image);
				$imgData[$i]->img_extension = base_url(ACTIVITY_IMAGE . "/" . $imgVal->image);
				$i++;
			}
		}
		return $imgData;
	}

	public function getAlltypeVideos($arr)
	{
		$retrunArr = array();
		if ($arr) {
			$from_date = $arr[0];
			$to_date = $arr[1];
			$search_input = $arr[2];
			$document_tag = $arr[3];
			if ($document_tag != '') {
				$document_tag_arr = explode(',', $document_tag);
			} else {
				$document_tag_arr = '';
			}
		} else {
			$from_date = '';
			$to_date = '';
			$search_input = '';
			$document_tag = '';
		}
		$condition = "";
		$condition_image2 = '';
		$doccondition = "";
		$search_condition_doc3 = "";
		if ($from_date != '') {
			$condition .= "AND created_on >= '" . $from_date . "' ";
			$condition_image2 .= "AND tbl_task_activity_video_log.created_on >= '" . $from_date . "' ";
			$doccondition .= "AND uploaded_on >= '" . $from_date . "' ";
		}
		if ($to_date != '') {
			$condition .= "AND created_on<='" . $to_date . "' ";
			$condition_image2 .= "AND tbl_task_activity_video_log.created_on <= '" . $to_date . "' ";
			$doccondition .= "AND uploaded_on <= '" . $to_date . "' ";
		}
		if ($search_input != '') {
			$pattern = '/%20/i';
			$string = preg_replace($pattern, ' ', $search_input);
			//echo $string=trim($search_input,"%20");
			$project_id_query = $this->db->query("SELECT project_id FROM `tbl_project` where project_title = '$string' ");

			$row = $project_id_query->row();
			if (isset($row)) {
				$project_id = $row->project_id;
			} else {
				$project_id = '';
			}
			$condition_image2 .= "AND (tbl_task_activity_video_log.project_id='" . $project_id . "' OR tbl_agency.agency_name LIKE '%" . $search_input . "%' OR tbl_project_stage.stage_name LIKE '%" . $search_input . "%') ";
			$search_condition_doc3 .= "AND ( document_title LIKE '%" . $search_input . "%'  OR document_name LIKE '%" . $search_input . "%' OR tbl_images.document_tag LIKE '%" . $search_input . "%') ";
		}
		if (!empty($document_tag_arr)) {
			//print_r($document_tag_arr); die;
			$inArrStr = '';
			foreach ($document_tag_arr as $val) {
				$inArrStr .= "'" . $val . "',";
			}
			$inArrStr = rtrim($inArrStr, ',');
			$condition_image2 .= "AND ((tbl_project.project_title IN ($inArrStr))  OR (tbl_agency.agency_name IN ($inArrStr)) OR (tbl_project_stage.stage_name IN ($inArrStr))) ";
			$search_condition_doc3 .= "AND ((tbl_images.document_title IN ($inArrStr))  OR (tbl_images.document_name IN ($inArrStr)) OR (tbl_doc_tag.document_tag IN ($inArrStr))) ";
		}
		//$sql="SELECT * from tbl_task_activity_video_log WHERE project_id !='' $condition order by task_activity_video_log_id  DESC ";    
		// $sql="SELECT tbl_task_activity_video_log.task_activity_video_log_id,tbl_task_activity_video_log.video_name,tbl_task_activity_video_log.created_on,tbl_project_agency.project_id,tbl_agency.agency_name, `tbl_project_stage_mapping`.`project_stage_id`,`tbl_project_stage`.`stage_name`  FROM `tbl_task_activity_video_log` INNER JOIN tbl_project_agency ON tbl_project_agency.project_id=tbl_task_activity_video_log.project_id INNER JOIN tbl_agency ON tbl_agency.agency_id=tbl_project_agency.agency_id INNER JOIN tbl_project_stage_mapping ON `tbl_project_stage_mapping`.`project_id`= tbl_task_activity_video_log.project_id INNER JOIN  tbl_project_stage ON `tbl_project_stage`.`project_stage_id`= tbl_project_stage_mapping.project_stage_id WHERE tbl_task_activity_video_log.task_activity_video_log_id !=''   $condition_image2  GROUP BY tbl_task_activity_video_log.task_activity_video_log_id ORDER BY tbl_task_activity_video_log.task_activity_video_log_id DESC";
		$sql = "SELECT tbl_task_activity_video_log.task_activity_video_log_id,tbl_task_activity_video_log.video_name,tbl_task_activity_video_log.created_on,tbl_project_agency.project_id,tbl_agency.agency_name, `tbl_project_stage_mapping`.`project_stage_id`,`tbl_project_stage`.`stage_name` , NULL
		FROM `tbl_task_activity_video_log` 
		LEFT JOIN tbl_project ON tbl_project.project_id=tbl_task_activity_video_log.project_id 
		LEFT JOIN tbl_project_agency ON tbl_project_agency.project_id=tbl_task_activity_video_log.project_id 
		LEFT JOIN tbl_agency ON tbl_agency.agency_id=tbl_project_agency.agency_id 
		LEFT JOIN tbl_project_stage_mapping ON `tbl_project_stage_mapping`.`project_id`= tbl_task_activity_video_log.project_id 
		LEFT JOIN  tbl_project_stage ON `tbl_project_stage`.`project_stage_id`= tbl_project_stage_mapping.project_stage_id 
		WHERE tbl_task_activity_video_log.task_activity_video_log_id !=''   $condition_image2 
		GROUP BY tbl_task_activity_video_log.task_activity_video_log_id 
		UNION ALL SELECT `tbl_images`.`id`,tbl_images.document_name, tbl_images.uploaded_on, NULL,NULL,NULL,NULL,tbl_images.document_tag
		FROM `tbl_images` 
		LEFT JOIN tbl_doc_tag ON tbl_doc_tag.tbl_image_id=tbl_images.id 
		where document_name!='' and document_extension='video/mp4' $doccondition $search_condition_doc3 
		GROUP BY `tbl_images`.`id`
		ORDER BY created_on DESC";
		$query = $this->db->query($sql);
		//echo $this->db->last_query(); die();
		$videoArr = $query->result();
		$videoData = array();
		if (!empty($videoArr)) {
			$i = 0;
			foreach ($videoArr as $videoVal) {
				$videoData[$i] = $videoVal;
				$created_on = $videoData[$i]->created_on = $videoVal->created_on;

				//$videoData[$i]->path = base_url(ACTIVITY_VIDEO."/".$videoVal->video_name);
				//$videoData[$i]->extension = base_url(ACTIVITY_VIDEO."/".$videoVal->created_on);
				$i++;
			}
		}
		return $videoData;
	}

	public function getAlltypeDocs($arr = null)
	{
		$retrunArr = array();
		//$from_date=$from_date;
		if ($arr) {
			$from_date = $arr[0];
			$to_date = $arr[1];
			$search_input = $arr[2];
			$document_tag = $arr[3];
			if ($document_tag != '') {
				$document_tag_arr = explode(',', $document_tag);
			} else {
				$document_tag_arr = '';
			}
		} else {
			$from_date = '';
			$to_date = '';
			$search_input = '';
			$document_tag = '';
		}
		//$sql="SELECT  tbl_project.project_document, `tbl_project`.`created_on`, `tbl_project`.`created_on`  FROM `tbl_project` where project_document!='' UNION ALL SELECT tbl_observation_history.remark_document,`tbl_observation_history`.`created_on` FROM tbl_observation_history where remark_document!='' UNION ALL SELECT tbl_meeting_documents.document_name, `tbl_meeting_documents`.`created_on` FROM tbl_meeting_documents where document_name!='' ORDER BY created_on DESC"; 
		//$sql = "SELECT tbl_project.project_document, `tbl_project`.`created_on`,`tbl_project`.`project_id` as tbl_project, NULL as tbl_observation_history, NULL as tbl_meeting_documents FROM `tbl_project` where project_document!='' UNION ALL SELECT tbl_observation_history.remark_document,`tbl_observation_history`.`created_on`, NULL, `tbl_observation_history`.`remark_id`, NULL FROM tbl_observation_history where remark_document!='' UNION ALL SELECT tbl_meeting_documents.document_name, `tbl_meeting_documents`.`created_on`, NULL,NULL ,`tbl_meeting_documents`.`id` FROM tbl_meeting_documents where document_name!='' ORDER BY `created_on` DESC";
		$condition = "";
		$doccondition = "";
		$search_condition_doc = "";
		$search_condition_doc1 = "";
		$search_condition_doc2 = "";
		$search_condition_doc3 = "";
		if ($from_date != '') {
			$condition .= "AND created_on >= '" . $from_date . "' ";
			$search_condition_doc .= "AND `tbl_project`.`created_on` >= '" . $from_date . "' ";
			$search_condition_doc1 .= "AND `tbl_observation_history`.`created_on` >= '" . $from_date . "' ";
			$search_condition_doc2 .= "AND `tbl_meeting_documents`.`created_on` >= '" . $from_date . "' ";
			$doccondition .= "AND uploaded_on >= '" . $from_date . "' ";
			//$sql="SELECT  tbl_project.project_document, `tbl_project`.`created_on`,`tbl_project`.`project_id`  as tbl_project, NULL as tbl_observation_history, NULL as tbl_meeting_documents,NULL as tbl_images  FROM `tbl_project` where project_document!='' AND created_on LIKE '" .$from_date.'%'."' UNION ALL SELECT tbl_observation_history.remark_document,`tbl_observation_history`.`created_on`, NULL, `tbl_observation_history`.`remark_id`, NULL, NULL FROM tbl_observation_history where remark_document!='' AND created_on LIKE '" .$from_date.'%'."' UNION ALL SELECT tbl_meeting_documents.document_name, `tbl_meeting_documents`.`created_on`, NULL,NULL ,`tbl_meeting_documents`.`id`, NULL FROM tbl_meeting_documents where document_name!='' AND created_on LIKE '" .$from_date.'%'."' UNION ALL SELECT tbl_images.document_name, tbl_images.uploaded_on, NULL,NULL,NULL,`tbl_images`.`id` FROM `tbl_images` where document_name!='' and document_extension!='video/mp4' AND uploaded_on ='" .$from_date. "' ORDER BY `created_on` DESC";
		}
		if ($to_date != '') {
			$condition .= "AND created_on<='" . $to_date . "' ";
			$search_condition_doc .= "AND `tbl_project`.`created_on` <= '" . $to_date . "' ";
			$search_condition_doc1 .= "AND `tbl_observation_history`.`created_on` <= '" . $to_date . "' ";
			$search_condition_doc2 .= "AND `tbl_meeting_documents`.`created_on` <= '" . $to_date . "' ";
			$doccondition .= "AND uploaded_on <= '" . $to_date . "' ";
		}
		if ($search_input != '') {
			$pattern = '/%20/i';
			$string = preg_replace($pattern, ' ', $search_input);
			//echo $string=trim($search_input,"%20");
			$project_id_query = $this->db->query("SELECT project_id FROM `tbl_project` where project_title = '$string' ");

			$row = $project_id_query->row();
			if (isset($row)) {
				$project_id = $row->project_id;
			} else {
				$project_id = '';
			}
			$search_condition_doc .= "AND (project_title LIKE '%" . $search_input . "%'  OR project_document LIKE '%" . $search_input . "%'  OR agency_name LIKE '%" . $search_input . "%' OR stage_name LIKE '%" . $search_input . "%'  ) ";
			$search_condition_doc1 .= "AND (remark_document LIKE '%" . $search_input . "%' OR agency_name LIKE '%" . $search_input . "%' OR stage_name LIKE '%" . $search_input . "%') ";
			$search_condition_doc2 .= "AND (document_name LIKE '%" . $search_input . "%' OR agency_name LIKE '%" . $search_input . "%' OR meeting_name LIKE '%" . $search_input . "%' ) ";
			$search_condition_doc3 .= "AND ( document_title LIKE '%" . $search_input . "%'  OR document_name LIKE '%" . $search_input . "%' OR tbl_images.document_tag LIKE '%" . $search_input . "%') ";
		}
		if (!empty($document_tag_arr)) {
			//print_r($document_tag_arr); die;
			$inArrStr = '';
			foreach ($document_tag_arr as $val) {
				$inArrStr .= "'" . $val . "',";
			}
			$inArrStr = rtrim($inArrStr, ',');
			$search_condition_doc .= "AND ((project_title IN ($inArrStr))  OR (project_document IN ($inArrStr))  OR (agency_name IN ($inArrStr)) OR (stage_name IN ($inArrStr))) ";
			$search_condition_doc1 .= "AND ((remark_document IN ($inArrStr)) OR (agency_name IN ($inArrStr)) OR (stage_name IN ($inArrStr))) ";
			$search_condition_doc2 .= "AND ((document_name IN ($inArrStr)) OR (agency_name IN ($inArrStr)) OR (meeting_name IN ($inArrStr))) ";
			$search_condition_doc3 .= "AND ((tbl_images.document_title IN ($inArrStr))  OR (tbl_images.document_name IN ($inArrStr)) OR (tbl_doc_tag.document_tag IN ($inArrStr))) ";
		}
		// else
		// {
		// $sql="SELECT  tbl_project.project_document, `tbl_project`.`created_on`,`tbl_project`.`project_id`  as tbl_project, NULL as tbl_observation_history, NULL as tbl_meeting_documents,NULL as tbl_images  FROM `tbl_project` where project_document!='' UNION ALL SELECT tbl_observation_history.remark_document,`tbl_observation_history`.`created_on`, NULL, `tbl_observation_history`.`remark_id`, NULL, NULL FROM tbl_observation_history where remark_document!='' UNION ALL SELECT tbl_meeting_documents.document_name, `tbl_meeting_documents`.`created_on`, NULL,NULL ,`tbl_meeting_documents`.`id`, NULL FROM tbl_meeting_documents where document_name!='' UNION ALL SELECT tbl_images.document_name, tbl_images.uploaded_on, NULL,NULL,NULL,`tbl_images`.`id` FROM `tbl_images` where document_name!='' and document_extension!='video/mp4' 
		// ORDER BY `created_on` DESC";
		// }
		//$sql="SELECT  tbl_project.project_document, `tbl_project`.`created_on`,`tbl_project`.`project_id`  as tbl_project, NULL as tbl_observation_history, NULL as tbl_meeting_documents,NULL as tbl_images  FROM `tbl_project` where project_document!=''$condition UNION ALL SELECT tbl_observation_history.remark_document,`tbl_observation_history`.`created_on`, NULL, `tbl_observation_history`.`remark_id`, NULL, NULL FROM tbl_observation_history where remark_document!=''$condition  UNION ALL SELECT tbl_meeting_documents.document_name, `tbl_meeting_documents`.`created_on`, NULL,NULL ,`tbl_meeting_documents`.`id`, NULL FROM tbl_meeting_documents where document_name!='' $condition UNION ALL SELECT tbl_images.document_name, tbl_images.uploaded_on, NULL,NULL,NULL,`tbl_images`.`id` FROM `tbl_images` where document_name!='' and document_extension!='video/mp4' $doccondition ORDER BY `created_on` DESC";
		//$sql="SELECT  tbl_project.project_document, `tbl_project`.`created_on`,`tbl_project`.`project_id`  as tbl_project, NULL as tbl_observation_history, NULL as tbl_meeting_documents,NULL as tbl_images,tbl_agency.agency_name, `tbl_project_stage`.`stage_name`   FROM `tbl_project` INNER JOIN tbl_project_agency ON tbl_project_agency.project_id=tbl_project.project_id INNER JOIN tbl_agency ON tbl_agency.agency_id=tbl_project_agency.agency_id INNER JOIN tbl_project_stage_mapping ON `tbl_project_stage_mapping`.`project_id`= tbl_project.project_id INNER JOIN  tbl_project_stage ON `tbl_project_stage`.`project_stage_id`= tbl_project_stage_mapping.project_stage_id   where project_document!='' $search_condition_doc GROUP BY tbl_project UNION ALL SELECT tbl_observation_history.remark_document,`tbl_observation_history`.`created_on`, NULL, `tbl_observation_history`.`remark_id`, NULL, NULL, tbl_agency.agency_name , `tbl_project_stage`.`stage_name`  FROM tbl_observation_history INNER JOIN `tbl_project_task_activity` ON tbl_project_task_activity.project_task_activity_id=`tbl_observation_history`.`project_task_activity_id` INNER JOIN tbl_project_stage ON tbl_project_stage.project_stage_id=tbl_project_task_activity.project_stage_id INNER JOIN tbl_project_agency ON tbl_project_agency.project_id=tbl_project_task_activity.project_id INNER JOIN tbl_agency ON tbl_agency.agency_id=tbl_project_agency.agency_id  where remark_document!='' $search_condition_doc1 GROUP BY `tbl_observation_history`.`remark_id` UNION ALL SELECT tbl_meeting_documents.document_name, `tbl_meeting_documents`.`created_on`, NULL,NULL ,`tbl_meeting_documents`.`id`, NULL, tbl_agency.agency_name , `tbl_meeting_schedule`.`meeting_name` FROM tbl_meeting_documents INNER JOIN tbl_meeting_schedule ON  `tbl_meeting_schedule`.`meeting_schedule_id` = `tbl_meeting_documents`.`meeting_id` INNER JOIN tbl_agency ON tbl_agency.agency_id=tbl_meeting_schedule.agency_id  where document_name!='' $search_condition_doc2  GROUP BY `tbl_meeting_documents`.`id` UNION ALL SELECT tbl_images.document_name, tbl_images.uploaded_on, NULL,NULL,NULL,`tbl_images`.`id`,NULL,tbl_images.document_tag FROM `tbl_images` where document_name!='' and document_extension!='video/mp4' $doccondition $search_condition_doc3 ORDER BY `created_on` DESC ";
		$sql = "SELECT  tbl_project.project_document, `tbl_project`.`created_on`,`tbl_project`.`project_id`  as tbl_project, NULL as tbl_observation_history, NULL as tbl_meeting_documents,NULL as tbl_images,tbl_agency.agency_name, `tbl_project_stage`.`stage_name`   
		FROM `tbl_project` 
		INNER JOIN tbl_project_agency ON tbl_project_agency.project_id=tbl_project.project_id 
		INNER JOIN tbl_agency ON tbl_agency.agency_id=tbl_project_agency.agency_id 
		INNER JOIN tbl_project_stage_mapping ON `tbl_project_stage_mapping`.`project_id`= tbl_project.project_id 
		INNER JOIN  tbl_project_stage ON `tbl_project_stage`.`project_stage_id`= tbl_project_stage_mapping.project_stage_id   
		where project_document!='' $search_condition_doc 
		GROUP BY tbl_project 
		UNION ALL SELECT tbl_observation_history.remark_document,`tbl_observation_history`.`created_on`, NULL, `tbl_observation_history`.`remark_id`, NULL, NULL, tbl_agency.agency_name , `tbl_project_stage`.`stage_name`  
		FROM tbl_observation_history 
		INNER JOIN `tbl_project_task_activity` ON tbl_project_task_activity.project_task_activity_id=`tbl_observation_history`.`project_task_activity_id` 
		INNER JOIN tbl_project_stage ON tbl_project_stage.project_stage_id=tbl_project_task_activity.project_stage_id 
		INNER JOIN tbl_project_agency ON tbl_project_agency.project_id=tbl_project_task_activity.project_id 
		INNER JOIN tbl_agency ON tbl_agency.agency_id=tbl_project_agency.agency_id  
		where remark_document!='' $search_condition_doc1 
		GROUP BY `tbl_observation_history`.`remark_id` 
		UNION ALL SELECT tbl_meeting_documents.document_name, `tbl_meeting_documents`.`created_on`, NULL,NULL ,`tbl_meeting_documents`.`id`, NULL, tbl_agency.agency_name , `tbl_meeting_schedule`.`meeting_name` 
		FROM tbl_meeting_documents 
		INNER JOIN tbl_meeting_schedule ON  `tbl_meeting_schedule`.`meeting_schedule_id` = `tbl_meeting_documents`.`meeting_id` 
		INNER JOIN tbl_agency ON tbl_agency.agency_id=tbl_meeting_schedule.agency_id  
		where document_name!='' $search_condition_doc2  
		GROUP BY `tbl_meeting_documents`.`id` 
		UNION ALL SELECT tbl_images.document_name, tbl_images.uploaded_on, NULL,NULL,NULL,`tbl_images`.`id`,NULL,tbl_images.document_tag 
		FROM `tbl_images` 
		LEFT JOIN tbl_doc_tag ON tbl_doc_tag.tbl_image_id=tbl_images.id 
		where document_name!='' and document_extension='application/pdf' $doccondition $search_condition_doc3 
		GROUP BY `tbl_images`.`id` 
		ORDER BY `created_on` DESC";
		//echo $this->db->last_query(); die;
		//$data['docArr']=  $docArr ;"
		//echo $sql;
		$query = $this->db->query($sql);
		$docArr = $query->result();
		$docData = array();
		if (!empty($docArr)) {
			$i = 0;
			foreach ($docArr as $docVal) {
				$docData[$i] = $docVal;
				$docData[$i]->doc_name = $docVal->project_document;
				$docData[$i]->created_on = $docVal->created_on;
				$docData[$i]->tbl_project = $docVal->tbl_project;
				$docData[$i]->tbl_observation_history = $docVal->tbl_observation_history;
				$docData[$i]->tbl_meeting_documents = $docVal->tbl_meeting_documents;
				$docData[$i]->tbl_images = $docVal->tbl_images;
				$i++;
			}
		}
		return $docData;
	}

	public function getAlltypeRod($arr)
	{
		$retrunArr = array();

		$sql = "SELECT * from tbl_document_rod WHERE rod_id !='' order by document_rod_id  DESC";
		$query = $this->db->query($sql);
		$rodArr = $query->result();
		$rodData = array();
		if (!empty($rodArr)) {
			$i = 0;
			foreach ($rodArr as $rodVal) {
				$rodData[$i] = $rodVal;
				$rodData[$i]->path = base_url(ACTIVITY_VIDEO . "/" . $rodVal->video_name);
				//$videoData[$i]->extension = base_url(ACTIVITY_VIDEO."/".$videoVal->created_on);
				$i++;
			}
		}
		return $videoData;
	}

	public function getAlltags()
	{
		$retrunArr = array();

		//$sql="SELECT  tbl_project.project_document, `tbl_project`.`created_on`, `tbl_project`.`created_on`  FROM `tbl_project` where project_document!='' UNION ALL SELECT tbl_observation_history.remark_document,`tbl_observation_history`.`created_on` FROM tbl_observation_history where remark_document!='' UNION ALL SELECT tbl_meeting_documents.document_name, `tbl_meeting_documents`.`created_on` FROM tbl_meeting_documents where document_name!='' ORDER BY created_on DESC"; 
		//$sql = "SELECT tbl_project.project_document, `tbl_project`.`created_on`,`tbl_project`.`project_id` as tbl_project, NULL as tbl_observation_history, NULL as tbl_meeting_documents FROM `tbl_project` where project_document!='' UNION ALL SELECT tbl_observation_history.remark_document,`tbl_observation_history`.`created_on`, NULL, `tbl_observation_history`.`remark_id`, NULL FROM tbl_observation_history where remark_document!='' UNION ALL SELECT tbl_meeting_documents.document_name, `tbl_meeting_documents`.`created_on`, NULL,NULL ,`tbl_meeting_documents`.`id` FROM tbl_meeting_documents where document_name!='' ORDER BY `created_on` DESC";
		//$sql="SELECT tbl_agency.agency_name FROM `tbl_agency` UNION ALL SELECT tbl_project.project_title FROM `tbl_project` UNION ALL SELECT tbl_user.user_full_name FROM `tbl_user` UNION ALL SELECT tbl_project_stage.stage_name FROM `tbl_project_stage` ORDER BY `agency_name` ASC";
		$sql = "SELECT tbl_agency.agency_name FROM `tbl_agency` UNION ALL SELECT tbl_project.project_title FROM `tbl_project` UNION ALL  SELECT tbl_project_stage.stage_name FROM `tbl_project_stage` ORDER BY `agency_name` ASC";

		$query = $this->db->query($sql);
		$tagArr = $query->result();
		$tagData = array();
		if (!empty($tagArr)) {
			$i = 0;
			foreach ($tagArr as $tagVal) {
				$tagData[$i] = $tagVal;
				$tagData[$i]->tag = $tagVal->agency_name;
				$i++;
			}
		}
		return $tagData;
	}

	public function getSearchImages($project_id)
	{

		$pro_id = array();
		$project_ids = $this->getUsersProject($this->session->userdata('cv_user_id'));
		foreach ($project_ids as $key => $project) {
			array_push($pro_id, $project->project_id);
		}
		$this->db->select('tbl_aqi_history.project_id,tbl_aqi_history.wk0_img,tbl_aqi_history.created_on , tbl_project.project_title, MONTH(tbl_aqi_history.created_on) as updated_month,YEAR(tbl_aqi_history.created_on) as updated_year');
		$this->db->from('tbl_aqi_history');

		if ($project_id != 0) {
			$this->db->where('tbl_aqi_history.project_id', $project_id);
		} else {
			$this->db->where_in('tbl_aqi_history.project_id', $pro_id);
		}
		$this->db->where('tbl_aqi_history.wk0_img !=', '');
		$this->db->order_by('tbl_aqi_history.id', 'DESC');

		$query = $this->db->get();
		// echo $this->db->last_query(); die;
		$retrunArr = $query->result_array();
		return $retrunArr;
	}

	public function getAgencyName($project_id)
	{
		$this->db->select('tbl_project_agency.agency_id, tbl_project.project_id,tbl_project.project_title, tbl_agency.agency_name');

		$this->db->from('tbl_project_agency');

		$this->db->join('tbl_project', 'tbl_project_agency.project_id=tbl_project.project_id');

		$this->db->join('tbl_agency', 'tbl_project_agency.agency_id=tbl_agency.agency_id');

		$this->db->where('tbl_project.project_id', $project_id);

		$this->db->order_by('tbl_agency.agency_name', 'ASC');

		$query = $this->db->get();

		return $query->result();
	}

	public function getStage($project_id)
	{
		$this->db->select('tbl_project_stage_mapping.project_stage_id, tbl_project_stage.stage_name,tbl_project.project_title');

		$this->db->from('tbl_project_stage_mapping');

		$this->db->join('tbl_project_stage', 'tbl_project_stage_mapping.project_stage_id=tbl_project_stage.project_stage_id');

		$this->db->join('tbl_project', 'tbl_project_stage_mapping.project_id=tbl_project.project_id');

		$this->db->where('tbl_project.project_id', $project_id);

		$this->db->order_by('tbl_project_stage.stage_name', 'ASC');

		$query = $this->db->get();

		return $query->result();
	}

	public function getNextApprover($invoice_id)
	{
		if ($invoice_id) {
			$this->db->select('*');
			$this->db->from('tbl_project_invoice_approver');
			$this->db->where('invoice_id', $invoice_id);
			$this->db->where('is_delete', 0);
			$this->db->where('approver_status', 'pending');
			//$this->db->where('is_mask_user', 1);
			$this->db->order_by('pro_invoce_approver_id', 'asc');
			//$this->db->limit(1);
			$query = $this->db->get();
			//return $result = $query->result();
			return $query->num_rows() ? $query->row() : '';
		}
	}
	public function getDonarAgencyAmountUtlized($project_id, $agency_id)
	{
		$returnVal = 0;
		if ($project_id != '' && $agency_id != '') {
			$total_release_amount = 0;
			$total_release_tds_amount = 0;
			$availableAmount = $this->rawQuery("SELECT SUM(release_amount) as total_release_amount, SUM(release_tds_amount) as total_release_tds_amount FROM tbl_project_invoice_donar_agency_payment_release where is_delete=0 AND project_id=$project_id AND agency_id=$agency_id");
			if (!empty($availableAmount)) {
				$total_release_amount = $availableAmount[0]['total_release_amount'];
				$total_release_tds_amount = $availableAmount[0]['total_release_tds_amount'];
				$returnVal = $total_release_amount + $total_release_tds_amount;
			}
		}
		return $returnVal;
	}

	public function getProjectAmountUtlized($project_id)
	{
		$returnVal = 0;
		if ($project_id != '') {
			$total_release_amount = 0;
			$total_release_tds_amount = 0;
			$availableAmount = $this->rawQuery("SELECT SUM(release_amount) as total_release_amount, SUM(release_tds_amount) as total_release_tds_amount FROM tbl_project_invoice_donar_agency_payment_release where is_delete=0 AND project_id=$project_id");
			if (!empty($availableAmount)) {
				$total_release_amount = $availableAmount[0]['total_release_amount'];
				$total_release_tds_amount = $availableAmount[0]['total_release_tds_amount'];
				//$returnVal = $total_release_amount+$total_release_tds_amount;
				$returnVal = $total_release_amount;
			}
		}
		return $returnVal;
	}

	public function getUsersProjectAllData($user_id, $status = '',$project_id='')
	{
		$this->db->select('tbl_project.*');
		$this->db->from('tbl_user_project');
		$this->db->join('tbl_project', 'tbl_project.project_id = tbl_user_project.project_id');
		$this->db->where('tbl_user_project.user_id', $user_id);
		if($this->session->userdata('cv_user_id') != 1){
		if ($status == '') {
			$this->db->where('tbl_project.project_status=', 1);
		}
		}
		if ($project_id != '') {
			$this->db->where('tbl_project.project_id=', $project_id);
		}

		$this->db->order_by('tbl_project.project_title', 'asc');
		$query = $this->db->get();
		return $query->result();
	}

	function getDptNameById($dpt_id)
	{
		$dpt_name = '';
		if ($dpt_id) {
			$sql = "SELECT agency_name FROM tbl_agency WHERE agency_id =" . $dpt_id;
			$records = $this->rawQuery($sql);
			if (!empty($records)) {
				$dpt_name = @$records[0]['agency_name'];
			}
		}
		return $dpt_name;
	}

	function observationDocCount($tpi_id)
	{
		$total_doc = 0;
		if ($tpi_id) {
			$sql = "SELECT tpi_observation_doc_id FROM tbl_tpi_observation_doc WHERE is_delete=0 AND tpi_id =" . $tpi_id;
			$records = $this->rawQuery($sql);
			if (!empty($records)) {
				$total_doc = count(@$records);
			}
		}
		return $total_doc;
	}
	function childObservationDocCount($tpi_id)
	{
		$total_doc = 0;
		if ($tpi_id) {
			$sql = "SELECT tbl_tpi_observation_history_doc.tpi_observation_history_doc_id FROM tbl_tpi_observation_history_doc
				JOIN tbl_tpi_observation_doc on tbl_tpi_observation_doc.tpi_observation_id = tbl_tpi_observation_history_doc.tpi_observation_id
				WHERE tbl_tpi_observation_doc.is_delete=0 AND tbl_tpi_observation_doc.tpi_id =" . $tpi_id . " GROUP BY tbl_tpi_observation_history_doc.tpi_observation_history_doc_id";
			$records = $this->rawQuery($sql);
			if (!empty($records)) {
				$total_doc = count(@$records);
			}
		}
		return $total_doc;
	}

	public function getUsersPort($user_id, $orderBySpecfic = '')
	{

		$this->db->select('tbl_user_project.*,tbl_project.project_title,tbl_project.project_type,tbl_project.port_id,tbl_port.port');

		$this->db->from('tbl_user_project');

		$this->db->join('tbl_project', 'tbl_project.project_id = tbl_user_project.project_id');

		$this->db->join('tbl_port', 'tbl_project.port_id = tbl_port.id');

		$this->db->where('tbl_user_project.user_id', $user_id);

		$this->db->where('tbl_project.project_status=', 1);

		if ($orderBySpecfic != '') {
			$this->db->order_by('tbl_port.port', 'asc');
		} else {
			$this->db->order_by('tbl_project.project_title', 'asc');
		}

		$this->db->group_by('tbl_port.id');

		$query = $this->db->get();

		return $query->result();
	}

	public function getUsersDepartment() {
		$user_id = $this->session->userdata('cv_user_id');
		$user_agency_id = $this->session->userdata('cv_agency_id');

		$this->db->select('tts_admin');
		$this->db->from('tbl_user_privilege');
		$this->db->where('user_id', $user_id);
		$query = $this->db->get();
		$is_admin = $query->row() && $query->row()->tts_admin == 1;

		if ($is_admin || $user_agency_id=222) {
			$this->db->select('tbl_agency.agency_id, tbl_agency.agency_name');
			$this->db->from('tbl_agency');
			$this->db->where('agency_status', 1);
			$this->db->where('agency_role_id', 4);
			$this->db->order_by('agency_name', 'ASC');
			$result = $this->db->get()->result();
		} else {
			$this->db->select('tbl_agency.agency_id, tbl_agency.agency_name');
			$this->db->from('tbl_agency');
			$this->db->join('tbl_user', 'tbl_user.agency_id = tbl_agency.agency_id');
			$this->db->where('tbl_user.user_id', $user_id);
			$this->db->where('tbl_agency.agency_status', 1);
			$this->db->where('tbl_agency.agency_role_id', 4);
			$this->db->order_by('tbl_agency.agency_name', 'ASC');
			$result = $this->db->get()->result();
		}
		return $result;
	}

	public function isAdmin() {
		$user_id = $this->session->userdata('cv_user_id');
		$this->db->select('tts_admin');
		$this->db->from('tbl_user_privilege');
		$this->db->where('user_id', $user_id);
		$query = $this->db->get();
		return $query->row() && $query->row()->tts_admin == 1;
	}

	public function getAlldistrictList(){
			$this->db->select('tbl_districts.district_name, tbl_districts.id');
			$this->db->from('tbl_districts');
			$this->db->order_by('district_name', 'ASC');
			$result = $this->db->get()->result();
			return $result;
	}


	public function getProjectDistrictList()
		{
			$this->db->select('DISTINCT(d.id), d.district_name');
			$this->db->from('tbl_districts d');
			$this->db->join('tbl_project p', 'FIND_IN_SET(d.id, p.project_districts_id) > 0', 'inner');
			$this->db->where('p.project_status', 1); // optional: only active projects
			$this->db->order_by('d.district_name', 'ASC');
			$query = $this->db->get();
			return $query->result();
		}
	
	
	
	
	######   By Sanoj Singh #############
	
	
	public function getUsersProjectWithDepOrAge($user_id, $department_id = '', $project_id = '', $mantri_approval = '', $type = 'department')
	{
		
		$this->db->select('
			tbl_user_project.*,
			tbl_project.project_title,
			tbl_project.group_name_id,
			tbl_project.project_type,
			tbl_project.project_budget_cost,
			tbl_project.project_department_id,
			tbl_project.executing_agency_id,
			tbl_project.is_kumbh,
			tbl_project.contract_amount,
			tbl_project.is_critical_project,
			tbl_project.project_document,
			tbl_project.contact_user_id,
			tbl_project.project_lat,
			tbl_project.project_long,
			tbl_project.project_status
		');
		$this->db->from('tbl_user_project');
		$this->db->join('tbl_project', 'tbl_project.project_id = tbl_user_project.project_id');
		$this->db->where('tbl_user_project.user_id', $user_id);
		$this->db->where('tbl_user_project.allowed_status', 1);

		// Check session user id
		if ($this->session->userdata('cv_user_id') != 1) {
			$this->db->where('tbl_project.project_status', 1);
		}

		// Filter by department if provided
		if ($department_id != '') {
			$this->db->where('tbl_project.project_department_id', $department_id);
		}

		// Check type: department or agency
		if ($type == 'department') {
			$this->db->where('tbl_project.project_department_id IS NOT NULL', null, false);
		}

		if ($type == 'agency') {
			$this->db->where('tbl_project.executing_agency_id IS NOT NULL', null, false);
		}

		// Filter by mantri approval
		if ($mantri_approval != '') {
			$this->db->where('tbl_project.mantri_approval', $mantri_approval);
		}

		// Filter by project id
		if ($project_id != '') {
			$this->db->where('tbl_project.project_id', $project_id);
		}

		// Order & group
		$this->db->order_by('tbl_project.project_title', 'asc');
		$this->db->group_by('tbl_project.project_id');

		$query = $this->db->get();
		return $query->result();
	}
	
}