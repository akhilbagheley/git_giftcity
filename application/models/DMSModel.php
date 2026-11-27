<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class DMSModel extends CI_Model
{

	public function __construct()
	{
		parent::__construct();
	}

	public function getDMSDocuments($projectIds = [], $userId = 0, $filters = [],$limit=4,$start=0, $isAll = true){		
		$response = ['count' => 0, 'data' => []];
		/**
		 *  Attachments sections
		 ***/
		$attachments 			= 	$this->db->select("tbl_images.id as id,tbl_images.document_title,tbl_images.document_description,tbl_images.document_name,tbl_images.uploaded_on as created_on,tbl_images.uploaded_by as created_by,'dms' as type,tbl_user.user_full_name as user_name,tbl_project.project_title")
			->from('tbl_images')
			->join('tbl_user', "tbl_user.user_id = tbl_images.uploaded_by")
			->join('tbl_project_doc', "tbl_project_doc.doc_id = tbl_images.id", "LEFT")
			->join('tbl_project', "tbl_project.project_id = tbl_project_doc.project_id", "LEFT")
			->where('tbl_images.is_deleted', 0);
		
		if (array_key_exists("document_type", $filters) && $filters['document_type']) {
			$this->db->where('document_type', $filters['document_type']);
		}

		if (array_key_exists("from_date", $filters) && $filters['from_date']) {
			$this->db->where('DATE(tbl_images.uploaded_on) >=', date('Y-m-d', strtotime($filters['from_date'])));
		}
		if (array_key_exists("to_date", $filters) && $filters['to_date']) {
			$this->db->where('DATE(tbl_images.uploaded_on) <=', date('Y-m-d', strtotime($filters['to_date'])));
		}
		
		if ($userId && $isAll == false) {		
			$this->db->where('tbl_images.uploaded_by', $userId);
		}

		if (array_key_exists("search_input", $filters) && $filters['search_input']) {
			$this->db->group_start();
			$this->db->like('document_title', $filters['search_input']);
			$this->db->or_like('document_name', $filters['search_input']);
			$this->db->or_like('document_tag', $filters['search_input']);
			$this->db->group_end();
		}

		if (array_key_exists("document_tag", $filters) && $filters['document_tag'] && is_array($filters['document_tag'])) {
			$tags = array_diff($filters['document_tag'], ["internal"]);
			if($tags){
				$this->db->group_start();
				foreach ($tags as $key => $value) {
					if ($key == 0) {
						$this->db->where("FIND_IN_SET('$value', document_tag) > 0");
					} else {
						$this->db->or_where("FIND_IN_SET('$value', document_tag) > 0");
					}
				}
				$this->db->group_end();
			}
		}

		if (array_key_exists("document_tag", $filters) && $filters['document_tag'] && is_array($filters['document_tag']) && in_array('internal',$filters['document_tag'])) {
			$this->db->where('tbl_images.is_internal', $this->session->userdata('cv_agency_id'));
		}else{
			$this->db->where('tbl_images.is_internal', 0);
		}

		$this->db->order_by("tbl_images.uploaded_on", "DESC");
		$this->db->group_by('tbl_images.id');
		if($limit > 0){
			$this->db->limit($limit, $start);
		}		
		
		$attahmentQuery 		= $this->db->get_compiled_select();
		$finalUnionQuery        = $attahmentQuery;
		$unionQuery 			= $this->db->query($finalUnionQuery);
		$response['count'] 		= $unionQuery->num_rows();
		$response['data']  		= $unionQuery->result();
		return $response;
	}

	public function getDMSOtherDocuments($projectIds = [], $userId = 0, $filters = [],$limit=4,$start=0, $isAll = true){
		$response = ['count' => 0, 'data' => []];
		/**
		 *  Attachments sections
		 ***/
		$attachments 			= 	$this->db->select("tbl_images.id as id,tbl_images.document_title,tbl_images.document_description,tbl_images.document_name,tbl_images.uploaded_on as created_on,tbl_images.uploaded_by as created_by,'dms' as type,tbl_user.user_full_name as user_name,tbl_project.project_title")
			->from('tbl_images')
			->join('tbl_user', "tbl_user.user_id = tbl_images.uploaded_by")
			->join('tbl_project_doc', "tbl_project_doc.doc_id = tbl_images.id", "LEFT")
			->join('tbl_project', "tbl_project.project_id = tbl_project_doc.project_id", "LEFT")
			->where('tbl_images.is_deleted', 0);

		if (array_key_exists("document_type", $filters) && $filters['document_type']) {
			$this->db->where('tbl_images.document_type', $filters['document_type']);
		}
		if (array_key_exists("from_date", $filters) && $filters['from_date']) {
			$this->db->where('DATE(tbl_images.uploaded_on) >=', date('Y-m-d', strtotime($filters['from_date'])));
		}
		if (array_key_exists("to_date", $filters) && $filters['to_date']) {
			$this->db->where('DATE(tbl_images.uploaded_on) <=', date('Y-m-d', strtotime($filters['to_date'])));
		}

		if (array_key_exists("project_id", $filters) && $filters['project_id']) {
			$this->db->where('tbl_project_doc.project_id', $filters['project_id']);
		}

		if ($userId && $isAll == false) {
			$this->db->where('tbl_images.uploaded_by', $userId);
		}
		
		if (array_key_exists("search_input", $filters) && $filters['search_input']) {
			$this->db->group_start();
			$this->db->like('tbl_images.document_title', $filters['search_input']);
			$this->db->or_like('tbl_images.document_name', $filters['search_input']);
			$this->db->or_like('tbl_images.document_tag', $filters['search_input']);
			$this->db->or_like('tbl_images.document_name', $filters['search_input']);
			$this->db->group_end();
		}
		
		if (array_key_exists("document_tag", $filters) && $filters['document_tag'] && is_array($filters['document_tag'])) {
			$tags = array_diff($filters['document_tag'], ["internal"]);
			if($tags){
				$this->db->group_start();
				foreach ($tags as $key => $value) {
					if ($key == 0) {
						$this->db->where("FIND_IN_SET('$value', document_tag) > 0");
					} else {
						$this->db->or_where("FIND_IN_SET('$value', document_tag) > 0");
					}
				}
				$this->db->group_end();
			}
		}

		if (array_key_exists("document_tag", $filters) && $filters['document_tag'] && is_array($filters['document_tag']) && in_array('internal',$filters['document_tag'])) {
			$this->db->where('tbl_images.is_internal',$this->session->userdata('cv_agency_id'));
		}else{
			$this->db->where('tbl_images.is_internal', 0);
		}


		$this->db->group_by('tbl_images.id');
		$attahmentQuery 		= $this->db->get_compiled_select();
		/**
		 *  Project sections
		 ***/
		$projects 	 			= $this->db->select("tbl_project.project_id as id,tbl_project.project_title AS document_title, '' AS document_description,tbl_project.project_document AS document_name,tbl_project.created_on,tbl_project.updated_by AS created_by,'project' as type,tbl_user.user_full_name as user_name,tbl_project.project_title")
			->from('tbl_project')
			->join('tbl_user', "tbl_user.user_id = tbl_project.updated_by")
			->where_in('project_id', $projectIds)
			->where('project_document!=', NULL)
			->where('project_document!=', "");
		
		if ($userId && $isAll == false) {
			$this->db->where('tbl_project.updated_by', $userId);
		}
		if (array_key_exists("from_date", $filters) && $filters['from_date']) {
			$this->db->where('DATE(tbl_project.updated_on) >=', date('Y-m-d', strtotime($filters['from_date'])));
		}
		if (array_key_exists("to_date", $filters) && $filters['to_date']) {
			$this->db->where('DATE(tbl_project.updated_on) <=', date('Y-m-d', strtotime($filters['to_date'])));
		}
		if (array_key_exists("search_input", $filters) && $filters['search_input']) {
			$this->db->like('tbl_project.project_title', $filters['search_input']);
		}		
		if (array_key_exists("project_id", $filters) && $filters['project_id']) {
			$this->db->where('tbl_project.project_id', $filters['project_id']);
		}
		$ProjectQuery 			= $this->db->get_compiled_select();	
		
		/**
		 *  Project activity sections
		 ***/
		$projectActivityLog 		= $this->db->select("tbl_task_activity_image_log.task_activity_image_log_id as id, tbl_project.project_title AS document_title, '' AS document_description,tbl_task_activity_image_log.image AS document_name,tbl_task_activity_image_log.created_on,tbl_task_activity_image_log.created_by,'activity_image' as type,tbl_user.user_full_name as user_name,tbl_project.project_title")
			->from('tbl_task_activity_image_log')
			->join('tbl_user', "tbl_user.user_id = tbl_task_activity_image_log.created_by")
			->join('tbl_project', "tbl_project.project_id = tbl_task_activity_image_log.project_id")
			->where_in('tbl_task_activity_image_log.project_id', $projectIds)
			->where('tbl_task_activity_image_log.image!=', NULL)
			->where('tbl_task_activity_image_log.image!=', "");
		if ($userId && $isAll == false) {
			$this->db->where('tbl_task_activity_image_log.created_by', $userId);
		}
		if (array_key_exists("from_date", $filters) && $filters['from_date']) {
			$this->db->where('DATE(tbl_task_activity_image_log.created_on) >=', date('Y-m-d', strtotime($filters['from_date'])));
		}
		if (array_key_exists("to_date", $filters) && $filters['to_date']) {
			$this->db->where('DATE(tbl_task_activity_image_log.created_on) <=', date('Y-m-d', strtotime($filters['to_date'])));
		}
		if (array_key_exists("search_input", $filters) && $filters['search_input']) {
			$this->db->like('tbl_project.project_title', $filters['search_input']);
		}
		if (array_key_exists("project_id", $filters) && $filters['project_id']) {
			$this->db->where('tbl_project.project_id', $filters['project_id']);
		}
		$projectActivityLogQuery = $this->db->get_compiled_select();

		/**
		 *  Project task activity sections
		 ***/
		$projectActivityvideoLog 		= $this->db->select("tbl_task_activity_video_log.task_activity_video_log_id as id,tbl_project.project_title AS document_title, '' AS document_description,tbl_task_activity_video_log.video_name AS document_name,tbl_task_activity_video_log.created_on,tbl_task_activity_video_log.created_by,'activity_video' as type,tbl_user.user_full_name as user_name,tbl_project.project_title")
			->from('tbl_task_activity_video_log')
			->join('tbl_user', "tbl_user.user_id = tbl_task_activity_video_log.created_by")
			->join('tbl_project', "tbl_project.project_id = tbl_task_activity_video_log.project_id")
			->where_in('tbl_task_activity_video_log.project_id', $projectIds)
			->where('tbl_task_activity_video_log.video_name!=', NULL)
			->where('tbl_task_activity_video_log.video_name!=', "");
		if ($userId && $isAll == false) {
			$this->db->where('tbl_task_activity_video_log.created_by', $userId);
		}
		if (array_key_exists("from_date", $filters) && $filters['from_date']) {
			$this->db->where('DATE(tbl_task_activity_video_log.created_on) >=', date('Y-m-d', strtotime($filters['from_date'])));
		}
		if (array_key_exists("to_date", $filters) && $filters['to_date']) {
			$this->db->where('DATE(tbl_task_activity_video_log.created_on) <=', date('Y-m-d', strtotime($filters['to_date'])));
		}
		if (array_key_exists("search_input", $filters) && $filters['search_input']) {
			$this->db->like('tbl_project.project_title', $filters['search_input']);
		}
		if (array_key_exists("project_id", $filters) && $filters['project_id']) {
			$this->db->where('tbl_project.project_id', $filters['project_id']);
		}
		$projectActivityLogVideoQuery = $this->db->get_compiled_select();

		/**
		 * Meeting Document sections
		 ***/
		$meetingDocument 		= $this->db->select("tbl_meeting_documents.id as id, '' AS document_title, '' AS document_description,tbl_meeting_documents.document_name AS document_name,tbl_meeting_documents.created_on,tbl_meeting_documents.created_by,'meeting' as type,tbl_user.user_full_name as user_name,'' as project_title")
			->from('tbl_meeting_documents')
			->join('tbl_user', "tbl_user.user_id = tbl_meeting_documents.created_by")
			->join('tbl_meeting_schedule', "tbl_meeting_schedule.meeting_schedule_id = tbl_meeting_documents.meeting_id")
			->join('tbl_meeting_schedule_user', "tbl_meeting_schedule_user.meeting_schedule_id = tbl_meeting_schedule.meeting_schedule_id", "LEFT")
			->where('tbl_meeting_documents.document_name!=', NULL)
			->where('tbl_meeting_documents.document_name!=', "");
		$this->db->group_start();
		$this->db->where("tbl_meeting_schedule_user.user_id", $userId);
		$this->db->or_where("tbl_meeting_schedule.user_id", $userId);
		$this->db->group_end();
		if ($userId && $isAll == false) {
			$this->db->where('tbl_meeting_documents.created_by', $userId);
		}
		if (array_key_exists("from_date", $filters) && $filters['from_date']) {
			$this->db->where('DATE(tbl_meeting_documents.updated_on) >=', date('Y-m-d', strtotime($filters['from_date'])));
		}
		if (array_key_exists("to_date", $filters) && $filters['to_date']) {
			$this->db->where('DATE(tbl_meeting_documents.updated_on) <=', date('Y-m-d', strtotime($filters['to_date'])));
		}
		if (array_key_exists("search_input", $filters) && $filters['search_input']) {
			$this->db->like('tbl_meeting_documents.document_name', $filters['search_input']);
		}	
		$meetingDocumentQuery 	= $this->db->get_compiled_select();
		/**
		 * Observation History sections
		 ***/
		$observationHistory 		= $this->db->select("tbl_observation_history.remark_id as id, '' AS document_title, '' AS document_description,tbl_observation_history.remark_document AS document_name,tbl_observation_history.created_on,tbl_observation_history.updated_by AS created_by,'activity_history' as type,tbl_user.user_full_name as user_name,tbl_project.project_title")
			->from('tbl_observation_history')
			->join('tbl_user', "tbl_user.user_id = tbl_observation_history.updated_by")
			->join('tbl_project_task_activity', "tbl_project_task_activity.project_task_activity_id = tbl_observation_history.project_task_activity_id")
			->join('tbl_project', "tbl_project.project_id = tbl_project_task_activity.project_id")
			->where('remark_document!=', NULL)
			->where('remark_document!=', "")
			->where_in('tbl_project_task_activity.project_id', $projectIds);
		if ($userId && $isAll == false) {
			$this->db->where('tbl_observation_history.updated_by', $userId);
		}
		if (array_key_exists("from_date", $filters) && $filters['from_date']) {
			$this->db->where('DATE(tbl_observation_history.created_on) >=', date('Y-m-d', strtotime($filters['from_date'])));
		}
		if (array_key_exists("to_date", $filters) && $filters['to_date']) {
			$this->db->where('DATE(tbl_observation_history.created_on) <=', date('Y-m-d', strtotime($filters['to_date'])));
		}
		if (array_key_exists("search_input", $filters) && $filters['search_input']) {
			$this->db->like('tbl_observation_history.remark_document', $filters['search_input']);
		}
		if (array_key_exists("project_id", $filters) && $filters['project_id']) {
			$this->db->where('tbl_project.project_id', $filters['project_id']);
		}
		$observationHistoryQuery 	= $this->db->get_compiled_select();

		if((array_key_exists("document_type", $filters) && $filters['document_type'] && $filters['document_type']==6) || (!array_key_exists("document_type", $filters))) {
			$finalUnionQuery   = implode(' UNION ALL ', [$attahmentQuery, $ProjectQuery, $meetingDocumentQuery, $observationHistoryQuery,$projectActivityLogQuery,$projectActivityLogVideoQuery]);
		}else  {
			$finalUnionQuery   = $attahmentQuery;
		}
		$finalUnionQuery   = $finalUnionQuery. " ORDER BY `created_on` DESC";
		$unionQuery 	   = $this->db->query($finalUnionQuery);
		$response['count'] = $unionQuery->num_rows();
		if($limit > 0){
			$finalUnionQuery   = $finalUnionQuery ." LIMIT ".$start.",".$limit;
		}		
		$unionQuery 	   = $this->db->query($finalUnionQuery);
		$response['data']  = $unionQuery->result();
		return $response;
	}
}
