<?php
defined('BASEPATH') or exit('Not direct script access allowed');
class  DMS extends MY_Controller
{
	public function __construct()
	{
		parent::__Construct();
		if (!$this->session->userdata('cv_user_id')) {
			redirect('login');
		}
		$this->load->model('CustomMdl');
		$this->load->model('CommonMdl');
		isUserLoggedIn();
		$this->load->library('form_validation');
		$this->load->library('upload');
	}
	

    public function index()	{
        $data=array();

		$tagArr = $this->CommonMdl->getAlltags(array());
        $data['tagArr']=  $tagArr ;

        $imgArr = $this->CommonMdl->getAlltypeImages(array());
        $data['imgArr']=  $imgArr ;   

		$sql="SELECT tbl_task_activity_image_log.task_activity_image_log_id,tbl_task_activity_image_log.image,tbl_task_activity_image_log.created_on,tbl_task_activity_image_log.created_by,tbl_project_agency.project_id,tbl_agency.agency_name, `tbl_project_stage_mapping`.`project_stage_id`,`tbl_project_stage`.`stage_name` ,tbl_project.project_title, NULL
			FROM `tbl_task_activity_image_log` 
			LEFT JOIN tbl_project ON tbl_project.project_id=tbl_task_activity_image_log.project_id 
			LEFT JOIN tbl_project_agency ON tbl_project_agency.project_id=tbl_task_activity_image_log.project_id 
			LEFT JOIN  tbl_user ON `tbl_task_activity_image_log`.`created_by`= tbl_user.user_id 
			LEFT JOIN tbl_agency ON tbl_user.agency_id  = tbl_agency.agency_id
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
			where document_name!='' and (document_extension='image/jpeg' OR  document_extension='image/png')
			GROUP BY `tbl_images`.`id`
			ORDER BY `created_on` DESC";  
		$query = $this->db->query($sql);
		$data['total_images']= $total_images=count($query->result());
		
		$data_video=array();
		$videoArr = $this->CommonMdl->getAlltypeVideos(array());
		$data_video['videoArr']=  $videoArr ;

		$roddata = $this->CommonMdl->rawQuery("select tbl_document_rod.rod_id,tbl_document_rod.document_rod_id,tbl_master_rod.rod_date,tbl_document_rod.document ,`tbl_document_rod`.`meeting_id`,`tbl_meeting_schedule`.`meeting_date`,`tbl_meeting_schedule`.`meeting_start_time`,`tbl_meeting_schedule`.`meeting_end_time`
		FROM tbl_master_rod 
		LEFT JOIN tbl_document_rod ON tbl_document_rod.rod_id=tbl_master_rod.rod_id 
		LEFT JOIN tbl_meeting_schedule ON `tbl_meeting_schedule`.`meeting_schedule_id`=`tbl_document_rod`.`meeting_id`
		WHERE tbl_document_rod.rod_id!=''
		ORDER BY tbl_master_rod.rod_date DESC");
       
		$data['roddata'] = $roddata;
        
		$docArr = $this->CommonMdl->getAlltypeDocs(array());
		$data['docArr']=  $docArr ;
		$data['departmentArr'] = $this->CommonMdl->getResult('tbl_agency', '*', array('agency_status' => 1));//'agency_role_id' => 4,
		$data['user_pro_list'] = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));

		$this->load->view('dms/index', $data+$data_video);
	}
	
	


	public function upload(){

		if (isset($_POST) && !empty($_POST)) {
			
			if(isset($_FILES['img_name'])){
				$img_name = '';
				$this->upload->initialize(set_upload_options(dms));
				if ($this->upload->do_upload('img_name')){
					$img_name= $this->upload->data();
				}
			}
			$document_tag = implode(',', $_POST['document_tag']);
			$response = ['status' => 0, 'msg' => '', 'data' => '', 'key' => '', 'pid' => ''];
			$succesSaveMsg = "File uploaded successfully.";
            $data = array(
				'document_title' => $this->input->post('document_title'),
				'document_description' => $this->input->post('document_description'),
				'document_name' =>isset($img_name['file_name'])?$img_name['file_name']:'',
				'document_extension' =>isset($img_name['file_type'])?$img_name['file_type']:'',
				'document_tag' => $document_tag,
				'uploaded_on' => date("Y-m-d"),
            	
			);
			$this->load->model('CommonMdl');
			//$data = $this->security->xss_clean($data);
			
			 $insert =  $this->CommonMdl->insertRow($data,'tbl_images');
			if($insert)
			{
					$response['msg'] = $succesSaveMsg;
					$response['status'] = 1;
					foreach ($_POST['document_tag'] as $key => $doc_tag) {
						$tbl_doc_tag_data[] = array(
							'tbl_image_id' => $insert,
							'document_tag' => $doc_tag
						);
					}
					$this->CommonMdl->insertinBatch($tbl_doc_tag_data,'tbl_doc_tag'); 	
					## Create recent activity here start--------
					$document_title = $this->input->post('document_title');
					$action_type='create';
					$user_audit_log_data = array(
					    'action_on' => 'Payment Milestone',
					    'action_type' => $action_type,
					    'action' => "You have added a new document $document_title",
					    'description' => "You have added a new document $document_title"
					);
					add_user_audit_log($user_audit_log_data);
					## Create recent activity here end--------
					echo json_encode($response);

					exit;
			}
			else{
				echo json_encode(array('status' => 'error', 'msg' => 'Getting technical issue please try again !')); 
				exit;
			}
		}
	}

	public function view_all_rods($search=null, $from_date=null, $to_date=null, $search_input=null,$document_tag=null){
		$search=$_GET['search'];
		if($search==1){
			$from_date =$_GET['from_date'];
			$to_date =$_GET['to_date'];
			$search_input =$_GET['search_input'];
			$document_tag=$_GET['document_tag'];
			if($document_tag!=''){
				$document_tag_arr=explode(',', $document_tag);
			}else{
				$document_tag_arr='';
			}
		}else{
			$from_date ='';
			$to_date ='';
			$search_input ='';
			$document_tag='';
		}
		
		$rodcondition="";
		if($from_date!='')
		{
			$rodcondition .=" AND tbl_master_rod.created_on >= '" .$from_date. "' ";
		}
		if($to_date!='')
		{
			$rodcondition .=" AND tbl_master_rod.created_on <= '" .$to_date. "' ";
		}
		if($search_input!='')
		{
			$pattern = '/%20/i';
			$string=preg_replace($pattern, ' ', $search_input);
			$project_id_query= $this->db->query("SELECT project_id FROM `tbl_project` where project_title = '$string' ");
			$row = $project_id_query->row();
			if(isset($row))
			{
				$project_id=$row->project_id;
			}
			else
			{
				$project_id='';
			}
			
			
			$rodcondition .=" AND (tbl_document_rod.document LIKE '%" .$string. "%') ";
		}
		if(!empty($document_tag_arr)){
			$inArrStr='';
			foreach($document_tag_arr as $val){
				$inArrStr .= "'".$val."',";
			}
			$inArrStr=rtrim($inArrStr, ',');
			$rodcondition .=" AND (tbl_document_rod.document IN ($inArrStr)) ";
		}
		$roddata = $this->CommonMdl->rawQuery("select tbl_document_rod.rod_id,tbl_document_rod.document_rod_id,tbl_master_rod.rod_date,tbl_document_rod.document,`tbl_document_rod`.`meeting_id`,`tbl_meeting_schedule`.`meeting_date`,`tbl_meeting_schedule`.`meeting_start_time`,`tbl_meeting_schedule`.`meeting_end_time` from tbl_master_rod Left JOIN tbl_document_rod ON tbl_document_rod.rod_id=tbl_master_rod.rod_id LEFT JOIN tbl_meeting_schedule ON `tbl_meeting_schedule`.`meeting_schedule_id`=`tbl_document_rod`.`meeting_id` where tbl_document_rod.rod_id!='' $rodcondition ORDER BY tbl_master_rod.rod_date DESC");
       
	   $data['roddata'] = $roddata;	
		$this->load->view('dms/rods',$data);
	}

	public function view_all_documents($search=null,$from_date=null, $to_date=null , $search_input=null,$document_tag=null){
		$data=array();
		$search=$_GET['search'];
		if($search==1){
			$from_date =$_GET['from_date'];
			$to_date =$_GET['to_date'];
			$search_input =$_GET['search_input'];
			$document_tag=$_GET['document_tag'];
		}else{
			$from_date ='';
			$to_date ='';
			$search_input ='';
			$document_tag='';
		}
		$docArr = $this->CommonMdl->getAlltypeDocs(array($from_date,$to_date,$search_input,$document_tag));
		$data['docArr']=  $docArr ;
		
		$this->load->view('dms/documents',$data);
	}

	public function view_all_videos($search=null,$from_date=null, $to_date=null , $search_input=null,$document_tag=null){
		$data_video=array();
		$search=$_GET['search'];
		if($search==1){
			$from_date =$_GET['from_date'];
			$to_date =$_GET['to_date'];
			$search_input =$_GET['search_input'];
			$document_tag=$_GET['document_tag'];
		}
		else{
			$from_date ='';
			$to_date ='';
			$search_input ='';
			$document_tag='';
		}
		$videoArr = $this->CommonMdl->getAlltypeVideos(array($from_date,$to_date,$search_input,$document_tag));
		$data_video['videoArr']=  $videoArr ;
		$this->load->view('dms/videos',$data_video);
	}
		
	public function view_all_images($search=null,$from_date=null, $to_date=null , $search_input=null,$document_tag=null){
		$data=array();
		$search=$_GET['search'];
		if($search==1){
			$from_date =$_GET['from_date'];
			$to_date =$_GET['to_date'];
			$search_input =$_GET['search_input'];
			$document_tag=$_GET['document_tag'];
		}else{
			$from_date ='';
			$to_date ='';
			$search_input ='';
			$document_tag='';
		}
        $imgArr = $this->CommonMdl->getAlltypeImagesforlist(array($from_date,$to_date,$search_input,$document_tag));
        $data['imgArr']=  $imgArr ;   
		$this->load->view('dms/images',$data);
	}

	public function searchResult(){
		$data = array();
		$data_video=array();
        $from_date = $this->input->post('from_date');
		$to_date = $this->input->post('to_date');
		$search_input = $this->input->post('search_input');
		$tag = $this->input->post('tag');
		$dpt_id = $this->input->post('dpt_id');
		$project_id = $this->input->post('project_id');

		
		
		if(!empty ($_POST['document_tag'])){
			$document_tag_arr =	$_POST['document_tag'];
		}else{
			$document_tag_arr = ''; 
		}
		if($tag=='1'){
			$document_tag = implode(',', $_POST['document_tag']);
		}else{
			$document_tag ='';
		}
			
        $data['dpt_id']=$dpt_id;
		$data['project_id']=$project_id;
		$data['from_date']=$from_date;
		$data['to_date']=$to_date;
		$data['search_input']=$search_input;
		$data['document_tag']=$document_tag;
		$data['document_tag_arr']=$document_tag_arr;
		$data_video['from_date']=$from_date;
		$data_video['to_date']=$to_date;
		$data_video['search_input']=$search_input;
		$data_video['document_tag']=$document_tag;
		$data_video['document_tag_arr']=$document_tag_arr;
		$condition="";
		$rodcondition="";
		$doccondition="";
		$condition_image1='';
		$condition_image2='';
		$search_condition_doc='';
		$search_condition_doc1='';
		$search_condition_doc2='';
		$search_condition_doc3='';

		if($dpt_id > 0){
			$condition_image1 .=" AND tbl_project_agency.agency_id = '$dpt_id'";
			$condition_image2 .=" AND tbl_project_agency.agency_id = '$dpt_id'";
			$search_condition_doc .=" AND `tbl_project`.`project_department_id` = '$dpt_id' ";
			$search_condition_doc1 .=" AND `tbl_project_agency`.`agency_id` = '$dpt_id' ";
			$search_condition_doc2 .=" AND `tbl_agency`.`agency_id` = '$dpt_id' ";
			//$doccondition .=" AND uploaded_on >= '" .$from_date. "' ";
			$rodcondition .=" AND tbl_meeting_schedule.agency_id = '$dpt_id'";
		}
		
		if($project_id > 0){
			$condition_image1 .=" AND tbl_task_activity_image_log.project_id = '$project_id'";
			$condition_image2 .=" AND tbl_task_activity_video_log.project_id = '$project_id'";
			$search_condition_doc .=" AND `tbl_project`.`project_id` = '$project_id' ";
			$search_condition_doc1 .=" AND `tbl_project_agency`.`project_id` = '$project_id' ";
			//$search_condition_doc2 .=" AND `tbl_meeting_documents`.`created_on` = '" .$from_date. "' ";
			//$doccondition .=" AND uploaded_on = '" .$from_date. "' ";
			//$rodcondition .=" AND tbl_master_rod.created_on = '" .$from_date. "' ";
		}
				

		if($from_date!=''){
			$condition .=" AND created_on >= '" .$from_date. "' ";
			$condition_image1 .=" AND tbl_task_activity_image_log.created_on >= '" .$from_date. "' ";
			$condition_image2 .=" AND tbl_task_activity_video_log.created_on >= '" .$from_date. "' ";
			$search_condition_doc .=" AND `tbl_project`.`created_on` >= '" .$from_date. "' ";
			$search_condition_doc1 .=" AND `tbl_observation_history`.`created_on` >= '" .$from_date. "' ";
			$search_condition_doc2 .=" AND `tbl_meeting_documents`.`created_on` >= '" .$from_date. "' ";
			$doccondition .=" AND uploaded_on >= '" .$from_date. "' ";
			$rodcondition .=" AND tbl_master_rod.created_on >= '" .$from_date. "' ";
		}
		if($to_date!='')
		{
			$condition .=" AND created_on<='" .$to_date. "' ";
			$condition_image1 .=" AND tbl_task_activity_image_log.created_on <= '" .$to_date. "' ";
			$condition_image2 .=" AND tbl_task_activity_video_log.created_on <= '" .$to_date. "' ";
			$search_condition_doc .=" AND `tbl_project`.`created_on` <= '" .$to_date. "' ";
			$search_condition_doc1 .=" AND `tbl_observation_history`.`created_on` <= '" .$to_date. "' ";
			$search_condition_doc2 .=" AND `tbl_meeting_documents`.`created_on` <= '" .$to_date. "' ";
			$doccondition .=" AND uploaded_on <= '" .$to_date. "' ";
			$rodcondition .=" AND tbl_master_rod.created_on <= '" .$to_date. "' ";
		}
		if($search_input!='')
		{
			$project_id_query= $this->db->query("SELECT project_id FROM `tbl_project` where project_title = '$search_input' ");
			$row = $project_id_query->row();
			if(isset($row))
			{
				$project_id=$row->project_id;
			}
			else
			{
				$project_id='';
			}
			
			$condition_image1 .=" AND (tbl_task_activity_image_log.project_id='" .$project_id. "' OR tbl_agency.agency_name LIKE '%" .$search_input. "%' OR tbl_project_stage.stage_name LIKE '%" .$search_input. "%') ";
			$condition_image2 .=" AND (tbl_task_activity_video_log.project_id='" .$project_id. "' OR tbl_agency.agency_name LIKE '%" .$search_input. "%' OR tbl_project_stage.stage_name LIKE '%" .$search_input. "%') ";
			//$condition_image .=" AND (project_id='" .$project_id. "' OR tags LIKE '%" .$search_input. "%') ";
			//$doccondition .=" AND uploaded_on <= '" .$from_date. "' ";
			//$rodcondition .=" AND (tbl_document_rod.document LIKE '%" .$search_input. "%'  OR tbl_document_rod.tags LIKE '%" .$search_input. "%') ";
			$rodcondition .=" AND (tbl_document_rod.document LIKE '%" .$search_input. "%') ";
			$search_condition_doc .=" AND (project_title LIKE '%" .$search_input. "%'  OR project_document LIKE '%" .$search_input. "%'  OR agency_name LIKE '%" .$search_input. "%' OR stage_name LIKE '%" .$search_input. "%'  ) ";
			$search_condition_doc1 .=" AND (remark_document LIKE '%" .$search_input. "%' OR agency_name LIKE '%" .$search_input. "%' OR stage_name LIKE '%" .$search_input. "%') ";
			$search_condition_doc2 .=" AND (document_name LIKE '%" .$search_input. "%' OR agency_name LIKE '%" .$search_input. "%' OR meeting_name LIKE '%" .$search_input. "%' ) ";
			$search_condition_doc3 .=" AND ( document_title LIKE '%" .$search_input. "%'  OR document_name LIKE '%" .$search_input. "%' OR tbl_images.document_tag LIKE '%" .$search_input. "%') ";
		}
		if(!empty($document_tag_arr))
		{
			
			$inArrStr='';
			foreach($document_tag_arr as $val){
				$inArrStr .= "'".$val."',";
			}
			$inArrStr=rtrim($inArrStr, ',');
			$condition_image1 .=" AND((tbl_project.project_title IN ($inArrStr)) OR (tbl_agency.agency_name IN ($inArrStr)) OR (tbl_project_stage.stage_name IN ($inArrStr))) ";

			$condition_image2 .=" AND ((tbl_project.project_title IN ($inArrStr))  OR (tbl_agency.agency_name IN ($inArrStr)) OR (tbl_project_stage.stage_name IN ($inArrStr))) ";
			
			$rodcondition .=" AND ((tbl_document_rod.document IN ($inArrStr))) ";
			$search_condition_doc .=" AND ((project_title IN ($inArrStr))  OR (project_document IN ($inArrStr))  OR (agency_name IN ($inArrStr)) OR (stage_name IN ($inArrStr))) ";
			$search_condition_doc1 .=" AND ((remark_document IN ($inArrStr)) OR (agency_name IN ($inArrStr)) OR (stage_name IN ($inArrStr))) ";
			$search_condition_doc2 .=" AND ((document_name IN ($inArrStr)) OR (agency_name IN ($inArrStr)) OR (meeting_name IN ($inArrStr))) ";
			$search_condition_doc3 .=" AND ((tbl_images.document_title IN ($inArrStr))  OR (tbl_images.document_name IN ($inArrStr)) OR (tbl_doc_tag.document_tag IN ($inArrStr))) ";
		}
		
		//for images
		$imgArr = $this->CommonMdl->rawQuery("SELECT tbl_task_activity_image_log.task_activity_image_log_id,tbl_task_activity_image_log.image,tbl_task_activity_image_log.created_on,tbl_project_agency.project_id,tbl_agency.agency_name, `tbl_project_stage_mapping`.`project_stage_id`,`tbl_project_stage`.`stage_name` ,tbl_project.project_title, NULL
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
			ORDER BY `created_on` DESC LIMIT 0,10");
		$data['imgArr']=  $imgArr ; 
		$imgArr2 = $this->CommonMdl->rawQuery("SELECT tbl_task_activity_image_log.task_activity_image_log_id,tbl_task_activity_image_log.image,tbl_task_activity_image_log.created_on,tbl_project_agency.project_id,tbl_agency.agency_name, `tbl_project_stage_mapping`.`project_stage_id`,`tbl_project_stage`.`stage_name` ,tbl_project.project_title, NULL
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
			ORDER BY `created_on` DESC");
		$data['imgArr2']=  $imgArr2 ; 
		//end image
		
		
		$docArr = $this->CommonMdl->rawQuery("SELECT  tbl_project.project_document, `tbl_project`.`created_on`,`tbl_project`.`project_id`  as tbl_project, NULL as tbl_observation_history, NULL as tbl_meeting_documents,NULL as tbl_images,tbl_agency.agency_name, `tbl_project_stage`.`stage_name`   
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
			ORDER BY `created_on` DESC ");
		$data['docArr']=  $docArr ;
		//end docs

		//for videos
		
		$videoArr = $this->CommonMdl->rawQuery("SELECT tbl_task_activity_video_log.task_activity_video_log_id,tbl_task_activity_video_log.video_name,tbl_task_activity_video_log.created_on,tbl_project_agency.project_id,tbl_agency.agency_name, `tbl_project_stage_mapping`.`project_stage_id`,`tbl_project_stage`.`stage_name` , NULL 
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
			ORDER BY created_on DESC");
		//echo $s="SELECT tbl_task_activity_video_log.task_activity_video_log_id,tbl_task_activity_video_log.video_name,tbl_task_activity_video_log.created_on,tbl_project_agency.project_id,tbl_agency.agency_name, `tbl_project_stage_mapping`.`project_stage_id`,`tbl_project_stage`.`stage_name`  FROM `tbl_task_activity_video_log` INNER JOIN tbl_project_agency ON tbl_project_agency.project_id=tbl_task_activity_video_log.project_id INNER JOIN tbl_agency ON tbl_agency.agency_id=tbl_project_agency.agency_id INNER JOIN tbl_project_stage_mapping ON `tbl_project_stage_mapping`.`project_id`= tbl_task_activity_video_log.project_id INNER JOIN  tbl_project_stage ON `tbl_project_stage`.`project_stage_id`= tbl_project_stage_mapping.project_stage_id WHERE tbl_task_activity_video_log.task_activity_video_log_id !=''   $condition_image2  GROUP BY tbl_task_activity_video_log.task_activity_video_log_id ORDER BY tbl_task_activity_video_log.task_activity_video_log_id DESC";
		$data_video['videoArr']=  $videoArr ;
		//end video

		//for rods
		$roddata = $this->CommonMdl->rawQuery("SELECT tbl_document_rod.rod_id,tbl_document_rod.document_rod_id,tbl_master_rod.rod_date,tbl_document_rod.document ,`tbl_document_rod`.`meeting_id`,`tbl_meeting_schedule`.`meeting_date`,`tbl_meeting_schedule`.`meeting_start_time`,`tbl_meeting_schedule`.`meeting_end_time`
			from tbl_master_rod 
			Left JOIN tbl_document_rod ON tbl_document_rod.rod_id=tbl_master_rod.rod_id 
			LEFT JOIN tbl_meeting_schedule ON `tbl_meeting_schedule`.`meeting_schedule_id`=`tbl_document_rod`.`meeting_id`
			where tbl_document_rod.rod_id!='' $rodcondition  
			ORDER BY tbl_master_rod.rod_date DESC");
			
        //print_data($roddata);
           //$data['roddata'] = []; old rod monthwise data
		$data['roddata'] = $roddata;
       
		//end rods
		//echo $this->db->last_query(); die;
		$html['_html'] = $this->load->view('dms/ajax/images', $data, true);
		$html['_html_doc'] = $this->load->view('dms/ajax/docs', $data, true);   //done
		$html['_html_video'] = $this->load->view('dms/ajax/videos', $data_video, true);
		$html['_html_rod'] = $this->load->view('dms/ajax/rods', $data, true);
        return $this->output->set_content_type('application/json')->set_output(json_encode($html));
	}


	public function test(){
		//$project_id=1;
		$data['meeting_schedule'] = $this->CommonMdl->getResult('tbl_meeting_schedule', '*', array('meeting_schedule_id' => 127), array('col_name' => 'meeting_schedule_id', 'order' => 'ASC'));
		$meeting_date = $data['meeting_schedule'][0]->meeting_date;
		echo $meeting_id = $data['meeting_schedule'][0]->meeting_schedule_id;
		 $rod_date = date("Y-m-d", strtotime($meeting_date));
		$check_rod = $this->CommonMdl->getResult('tbl_master_rod', '*', ['rod_date' => $rod_date]);
		$check_mom_doc = $this->CommonMdl->getResult('tbl_document_rod', '*', ['meeting_id' => $meeting_id]);
		if (!empty($meeting_id)) {
			$data['mom'] = $meeting_id;
			$data['meeting_schedule'] = $this->CommonMdl->getResult('tbl_meeting_schedule', '*', array('meeting_schedule_id' => $meeting_id), array('col_name' => 'meeting_schedule_id', 'order' => 'ASC'));
			$data['attendees'] = $this->CommonMdl->getResult('tbl_custom_attendees', '*', array('schedule_meeting_id' => $meeting_id), array('col_name' => 'attendess_id', 'order' => 'ASC'));
			$data['meeting_point'] = $this->CommonMdl->getResult('tbl_meeting_mom', '*', array('schedule_meeting_id' => $meeting_id), array('col_name' => 'mom_id', 'order' => 'ASC'));

			$meeting_date = $data['meeting_schedule'][0]->meeting_date;
			//include_once(FCPATH . 'vendor/mpdf/mpdf.php');
			//$mpdf = new Mpdf();

			$data['title'] = 'MOM';
			$html = $this->load->view('ajax/momAjax', $data, true);
			//$mpdf->WriteHTML($html);
			//$mpdf->Output();  /* opens in browser */
			$filename = 'MoM_' . str_replace(' ', '_', $data['meeting_schedule'][0]->meeting_name) . '_' . str_replace(',', '_', str_replace(' ', '_', date('M j, Y', strtotime($data['meeting_schedule'][0]->meeting_date))));
			// $mpdf->Output($filename . '.pdf', 'D'); /* it downloads the file into the user system, with give name */
			//$mpdf->Output('uploads/rod/' . $filename . '.pdf', 'F');

			//save rod start here
			$rod_date = date("Y-m-d", strtotime($meeting_date));
			$rod_data = array(
				'rod_date' => $rod_date,
				'created_on' => date("Y-m-d h:i:sa"),
			);
			$check_rod = $this->CommonMdl->getResult('tbl_master_rod', '*', ['rod_date' => $rod_date]);

			if (empty($check_rod)) {
				$insert_rod_date =  $this->CommonMdl->insertRow($rod_data, 'tbl_master_rod');
				if (!empty($insert_rod_date)) {

					$rod_document_data = array(
						'rod_id' => $insert_rod_date,
						'document' => $filename . '.pdf',
						'created_on' => date("Y-m-d h:i:sa"),
						'meeting_id' => $meeting_id,
					);
					$insert_rod_document =  $this->CommonMdl->insertRow($rod_document_data, 'tbl_document_rod');
				}
			} else {
				$check_mom_doc = $this->CommonMdl->getResult('tbl_document_rod', '*', ['meeting_id' => $meeting_id]);

				if (empty($check_mom_doc)) {
					$rod_document_data = array(
						'rod_id' => $check_rod[0]->rod_id,
						'document' => $filename . '.pdf',
						'created_on' => date("Y-m-d h:i:sa"),
						'meeting_id' => $meeting_id,
					);
					$insert_rod_document =  $this->CommonMdl->insertRow($rod_document_data, 'tbl_document_rod');
				} else {
					$rod_document_data = array(
						'document' => $filename . '.pdf',
						'updated_on' => date("Y-m-d h:i:sa"),
					);
					echo $this->db->last_query(); die;
				}
			}
		}
	}

		

		public function iec($category_id = 0,$id = 0){
			$list['category_id'] = $category_id;
			$list['project_lists'] =  $this->CommonMdl->getResult('tbl_project');
			if(($category_id!='') AND ($category_id!='All')){
				$list['iecs'] =  $this->CommonMdl->getResult('tbl_iec',$clms='*',array('category_id'=>$category_id),array('col_name'=>'id','order'=>'desc'));
			}
			else if($category_id=='All'){
				$list['iecs'] =  $this->CommonMdl->getResult('tbl_iec',$clms='*',array(),array('col_name'=>'updated_on','order'=>'desc'));
			}
			//echo  $this->db->last_query(); die();
			///$list['iecs'] =  $this->CommonMdl->getResult('tbl_iec',$clms='*',array('category_id'=>$category_id),array('col_name'=>'id','order'=>'desc'));
			$list['categories'] =  $this->CommonMdl->getResult('tbl_iec_category',$clms='*',array('category_status'=>1),array('col_name'=>'category_id','order'=>'desc'));
			$list['inactive_categories'] =  $this->CommonMdl->getResult('tbl_iec_category',$clms='*',array('category_status'=>0),array('col_name'=>'category_id','order'=>'desc'));
			if($id != 0){
				$list['edit_iec'] = $this->CommonMdl->getRow('tbl_iec','*',array('id'=>$id));
				$list['selected_project'] = $this->CommonMdl->getResult('tbl_iec_projects','*',array('tbl_iec_id'=>$id));
				//echo  $this->db->last_query(); die();
				if(empty($list['edit_iec'])){
						redirect('DMS/iec');
					}
			}
			// foreach($iecs as $iec )
			// {
			// 	$iec_project=$iec->document_project; 
			// 	$projects=explode(',',$iec_project);
			// 	$list['projects']=[];
			// 	for($i=0;$i<sizeof($projects);$i++) 
			// 	{
			// 		$list['projects'][$i] = $this->CommonMdl->getResult('tbl_project',$clms='*',array('project_id'=>$projects[$i]),array('project_id'=>'id','order'=>'desc'));
			// 	}

			// }
			$this->load->view('dms/iec',$list);
		}


		public function insertAndUpdateIecCategory($category_id = 0){

			//$list = $this->CommonMdl->getResult('tbl_iec_category','*',array('category_status'=>1));
				
			
			if(isset($_POST['category_edit_id']) && !empty($_POST['category_edit_id'])){
	
				
				$data = array(
					'category_name' => trim($this->input->post('category_name')),
					'category_status' => $this->input->post('category_status'),
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $this->session->userdata('cv_user_id')
				);
	
				$data = $this->security->xss_clean($data);
				$existing_category = $this->CommonMdl->getRow('tbl_iec_category','*',array('category_id'=>$_POST['category_edit_id']));
				$update =$this->CommonMdl->updateData($data,array('category_id'=>$this->input->post('category_edit_id')),'tbl_iec_category');
				//echo $this->db->last_query(); die();
				$response = ['status' => 0, 'msg' => '', 'data' => '', 'key' => '', 'pid' => '','_html' => '','_html_inactive' => ''];
				if($update){
					$list['categories'] =  $this->CommonMdl->getResult('tbl_iec_category',$clms='*',array('category_status'=>1),array('col_name'=>'category_id','order'=>'desc'));
					$list['inactive_categories'] =  $this->CommonMdl->getResult('tbl_iec_category',$clms='*',array('category_status'=>0),array('col_name'=>'category_id','order'=>'desc'));
					$message = 'Category has been updated successfully.';
					$response['msg'] = $message;
					$response['status'] = 1;
					$response['_html'] = $this->load->view('dms/ajax/category_list', $list, true);
					$response['_html_inactive'] = $this->load->view('dms/ajax/category_inactive_list', $list, true);
					
					$action_count = 0;// Start Insert User activities in user audit log table
					$user_audit_log_action = '';
					if($existing_category->category_name != $data['category_name'] || $existing_category->category_status != $data['category_status']){ 
	
						$break = '';
						$user_audit_log_action = ' fields  ';
	
						if($existing_category->category_name != $data['category_name']){
							$user_audit_log_action.= $break.'Name from '.$existing_category->category_name .' to '.$data['category_name'].' ';
							$break = 'and ';
							$action_count++;
						}
	
	
						if($existing_category->category_status != $data['category_status']){
							$user_audit_log_action.= $break.'Status from '.(($existing_category->category_status == 1)?'Active':'Inactive' ).' to '.(($data['category_status'] == 1)?'Active':'Inactive').' ';
							$break = 'and ';
							$action_count++;
						}
	
						
						$audit_log_msg = 'You have updated the '.$user_audit_log_action.' in the IEC Category '.$data['category_name'].'.';
	
						if($action_count < 2){
							$audit_log_msg = str_replace("fields","",$audit_log_msg);
						}
	
					$user_audit_log_data = array(
						'action_on' => 'IEC Category',
						'action_type' => 'update',
						'action' => $audit_log_msg,
						'description' => json_encode($existing_category),
					);
					add_user_audit_log($user_audit_log_data);
					}
					echo json_encode($response);
					$html['_html'] = $this->load->view('dms/ajax/category_list', $data, true);
					exit;
	
	
				// End Insert User activities in user audit log table
	
				}
				else{
					$message = 'Something Went Wrong';
				}
	
			}
	
			else{
	
				$data = array(
					'category_name' => trim($this->input->post('category_name')),
					'category_status' => $this->input->post('category_status'),
					'created_on' => date("Y-m-d H:i:s"),
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $this->session->userdata('cv_user_id')
				);
				
				$data = $this->security->xss_clean($data);
				
				$insert =  $this->CommonMdl->insertRow($data,'tbl_iec_category');
				$response = ['status' => 0, 'msg' => '', 'data' => '', 'key' => '', 'pid' => '','_html' => '','_html_inactive' => ''];
				if($insert){
					$list['categories'] =  $this->CommonMdl->getResult('tbl_iec_category',$clms='*',array('category_status'=>1),array('col_name'=>'category_id','order'=>'desc'));
					$list['inactive_categories'] =  $this->CommonMdl->getResult('tbl_iec_category',$clms='*',array('category_status'=>0),array('col_name'=>'category_id','order'=>'desc'));
					$message = 'Category has been added successfully.';
					$response['msg'] = $message;
					$response['status'] = 1;
					$response['_html'] = $this->load->view('dms/ajax/category_list', $list, true);
					$response['_html_inactive'] = $this->load->view('dms/ajax/category_inactive_list', $list, true);
					
					
	
				// Start Insert User activities in user audit log table
				$user_audit_log_data = array(
					'action_on' => 'IEC Category',
					'action_type' => 'create',
					'action' => 'You have added new category '.$data['category_name'].'.',
					'description' => json_encode($this->input->post()),
				);
				add_user_audit_log($user_audit_log_data);
				// End Insert User activities in user audit log table
	
				}
				else{
					$message = 'Something Went Wrong';
	
				}
				echo json_encode($response);
				
				exit;
	
			}
	
			$this->session->set_flashdata('message',$message);
			redirect('dashboard/iec');
	
		}


			public function insertAndUpdateIec($iec_id = 0){

								
				if(isset($_POST['edit_iec_id']) && !empty($_POST['edit_iec_id'])){
					$iec_id=$_POST['edit_iec_id'];
					if(isset($_FILES['document_name'])){
						$document_name = '';
						$this->upload->initialize(set_upload_options(iec));
						if ($this->upload->do_upload('document_name')){
							$document_name= $this->upload->data();
						}
					}
						$document_project = implode(',', $_POST['document_project']);
						$category_id = $this->input->post('category_id');
					
						$data = array(
							'category_id' => $this->input->post('category_id'),
							'document_title' => trim($this->input->post('document_title')),
							'document_description' => trim($this->input->post('document_description')),
							'document_link' => $this->input->post('document_link'),
							'document_name' =>isset($document_name['file_name'])?$document_name['file_name']:null,
							'document_project' => $document_project,
							'updated_on' => date("Y-m-d H:i:s"),
							'updated_by' => $this->session->userdata('cv_user_id')
							
						);
		
						$data = $this->security->xss_clean($data);
						if(trim($_POST['edit_iec_id'])!=''){
						if(empty($data['document_name'])){
							unset($data['document_name']);
						}
					}
						//deleting dependent projects in tbl_iec_project 
						$delete =$this->CommonMdl->deleteRecord('tbl_iec_projects',array('tbl_iec_id'=>$this->input->post('edit_iec_id')));
							if($delete){
								//$project_agency_data = array();
								//$agencies = $this->input->post('agency_id');
								foreach ($_POST['document_project'] as $key => $document_project) {
									$tbl_iec_projects_data[] = array(
										'tbl_iec_id' => $this->input->post('edit_iec_id'),
										'tbl_project_id' => $document_project
									);
								}
							}
						$existing_iec = $this->CommonMdl->getRow('tbl_iec','*',array('id'=>$_POST['edit_iec_id']));
						$update =$this->CommonMdl->updateData($data,array('id'=>$this->input->post('edit_iec_id')),'tbl_iec');
						$this->CommonMdl->insertinBatch($tbl_iec_projects_data,'tbl_iec_projects');
						$response = ['status' => 0, 'msg' => '', 'data' => '', 'key' => '', 'pid' => '','_html' => '','_html_inactive' => ''];
						if($update){
								$message = 'IEC has been updated successfully.';
								$response['msg'] = $message;
								$response['status'] = 1;
								if($response['status']==1)
								{
									$res_status="Success";
									$res_type = 'success';
								}
								else
								{
									$res_status = 'Error';
									$res_type = 'error';
								}
								//$response['_html'] = $this->load->view('dms/ajax/category_list', $list, true);
								//$response['_html_inactive'] = $this->load->view('dms/ajax/category_inactive_list', $list, true);
								
								$action_count = 0;// Start Insert User activities in user audit log table
								$user_audit_log_action = '';
								if($existing_iec->document_title != $data['document_title'] || $existing_iec->document_name != $data['document_name'] || $existing_iec->document_project != $data['document_project']){ 
				
									$break = '';
									$user_audit_log_action = ' fields  ';
				
									if($existing_iec->document_title != $data['document_title']){
										$user_audit_log_action.= $break.'Name from '.$existing_iec->document_title .' to '.$data['document_title'].' ';
										$break = 'and ';
										$action_count++;
									}
				
				
									if($existing_iec->document_name != $data['document_name']){
										$user_audit_log_action.= $break.'Status from '.$existing_iec->document_name .' to '.$data['document_name'].' ';
										$break = 'and ';
										$action_count++;
									}

									if($existing_iec->document_project != $data['document_project']){
										$user_audit_log_action.= $break.'Projects from '.$existing_iec->document_project .' to '.$data['document_project'].' ';
										$break = 'and ';
										$action_count++;
									}
				
									
									$audit_log_msg = 'You have updated the '.$user_audit_log_action.' in the IEC Table '.$data['document_title'].'.';
				
									if($action_count < 2){
										$audit_log_msg = str_replace("fields","",$audit_log_msg);
									}
				
									$user_audit_log_data = array(
										'action_on' => 'IEC',
										'action_type' => 'update',
										'action' => $audit_log_msg,
										'description' => json_encode($existing_iec),
									);
									add_user_audit_log($user_audit_log_data);
								}
							
			
			
						// End Insert User activities in user audit log table
						}
					else{
						$message = 'Something Went Wrong';
						$res_status = 'Error';
						$res_type = 'error';
						}
						$this->session->set_flashdata('message',$message);
						$this->session->set_flashdata('status',$res_status);
						$this->session->set_flashdata('res_type',$res_type);
					    //redirect('DMS/iec/'.$category_id.'/'.$iec_id);
						
						redirect('DMS/iec/'.$category_id);
						//echo "";
		
				}
		
				else{
				if(isset($_FILES['document_name'])){
					$document_name = '';
					$this->upload->initialize(set_upload_options(iec));
					if ($this->upload->do_upload('document_name')){
						$document_name= $this->upload->data();
					}
				}
					$document_project = implode(',', $_POST['document_project']);
					$category_id = $this->input->post('category_id');
		
					$data = array(
						'category_id' => $this->input->post('category_id'),
						'document_title' => trim($this->input->post('document_title')),
						'document_description' => trim($this->input->post('document_description')),
						'document_link' => $this->input->post('document_link'),
						'document_name' =>isset($document_name['file_name'])?$document_name['file_name']:'',
						'document_project' => $document_project,
						'created_on' => date("Y-m-d H:i:s"),
						'updated_on' => date("Y-m-d H:i:s"),
						'updated_by' => $this->session->userdata('cv_user_id')
					);
					
					$data = $this->security->xss_clean($data);
					
					$insert =  $this->CommonMdl->insertRow($data,'tbl_iec');
					$response = ['status' => 0, 'msg' => '', 'data' => '', 'key' => '', 'pid' => ''];
					if($insert){
						//$list['categories'] =  $this->CommonMdl->getResult('tbl_iec',$clms='*',array('category_status'=>1),array('col_name'=>'category_id','order'=>'desc'));
				 		//$list['inactive_categories'] =  $this->CommonMdl->getResult('tbl_iec_category',$clms='*',array('category_status'=>0),array('col_name'=>'category_id','order'=>'desc'));
						$message = 'IEC  has been added successfully.';
						$response['msg'] = $message;
						$response['status'] = 1;
						if($response['status']==1)
						{
							$res_status="Success";
							$res_type = 'success';
						}
						else
						{
							$res_status = 'Error';
							$res_type = 'error';
						}
						//$response['_html'] = $this->load->view('dms/ajax/category_list', $list, true);
						//$response['_html_inactive'] = $this->load->view('dms/ajax/category_inactive_list', $list, true);
						foreach ($_POST['document_project'] as $key => $document_project) {
							$tbl_iec_projects_data[] = array(
								'tbl_iec_id' => $insert,
								'tbl_project_id' => $document_project
							);
						}
						$this->CommonMdl->insertinBatch($tbl_iec_projects_data,'tbl_iec_projects'); 	
						
		
					// Start Insert User activities in user audit log table
					$user_audit_log_data = array(
						'action_on' => 'IEC',
						'action_type' => 'create',
						'action' => 'You have added new IEC '.$data['document_title'].'.',
						'description' => json_encode($this->input->post()),
					);
					add_user_audit_log($user_audit_log_data);
					// End Insert User activities in user audit log table
		
					}else{
						$message = 'Something Went Wrong';
						$res_status = 'Error';
						$res_type = 'error';
					}
			
		
				}
				$this->session->set_flashdata('message',$message);
				$this->session->set_flashdata('status',$res_status);
				$this->session->set_flashdata('res_type',$res_type);
				redirect('DMS/iec/'.$category_id);
		
			}

			public function iec1($category_id = 0,$id = 0){
				
				$list['category_id'] = $category_id;
				$list['project_lists'] =  $this->CommonMdl->getResult('tbl_project');
				$list['iecs'] =  $this->CommonMdl->getResult('tbl_iec',$clms='*',array('category_id'=>$category_id),array('col_name'=>'id','order'=>'desc'));
				$list['categories'] =  $this->CommonMdl->getResult('tbl_iec_category',$clms='*',array('category_status'=>1),array('col_name'=>'category_id','order'=>'desc'));
				$list['inactive_categories'] =  $this->CommonMdl->getResult('tbl_iec_category',$clms='*',array('category_status'=>0),array('col_name'=>'category_id','order'=>'desc'));
				if($id != 0){
					$list['edit_iec'] = $this->CommonMdl->getRow('tbl_iec','*',array('id'=>$id));
					$list['selected_project'] = $this->CommonMdl->getResult('tbl_iec_projects','*',array('tbl_iec_id'=>$id));
					//echo  $this->db->last_query(); die();
					if(empty($list['edit_iec'])){
							redirect('DMS/iec');
						}
				}
			
				$this->load->view('dms/iec',$list);
			}


		public function search(){
			$data = array();
			$condition = "";
			$category_id = $this->input->post('category_id');
			$search_word = $this->input->post('search_word');
			//echo $category_id.",".$search_word;
			$list['category_id'] = $category_id;
			$list['categories'] =  $this->CommonMdl->getResult('tbl_iec_category',$clms='*',array('category_status'=>1),array('col_name'=>'category_id','order'=>'desc'));
			$list['inactive_categories'] =  $this->CommonMdl->getResult('tbl_iec_category',$clms='*',array('category_status'=>0),array('col_name'=>'category_id','order'=>'desc'));
			$list['project_lists'] =  $this->CommonMdl->getResult('tbl_project');
			//$list['iecs'] =  $this->CommonMdl->getResult('tbl_iec',$clms='*',array('category_id'=>$category_id),array('col_name'=>'id','order'=>'desc'));
			if(($category_id!='') AND ($category_id!=0))
			{
				$condition .=" AND tbl_iec.category_id='" .$category_id. "'";
			}
		
			if($search_word!='')
			{
				$condition .=" AND (tbl_iec.document_title LIKE '%" .$search_word. "%'  OR tbl_project.project_title LIKE '%" .$search_word. "%') ";
			}
			$iecArr =  $this->CommonMdl->rawQuery("SELECT tbl_iec.id,`tbl_iec`.`category_id`, tbl_iec.document_title,tbl_iec.document_description, tbl_iec.document_name,tbl_iec.document_link,tbl_iec.document_project,`tbl_iec`.`updated_on`,tbl_iec_projects.tbl_project_id,tbl_project.project_title
			FROM `tbl_iec` 
			LEFT JOIN tbl_iec_projects ON tbl_iec_projects.tbl_iec_id=tbl_iec.id
			LEFT JOIN tbl_project ON tbl_project.project_id=tbl_iec_projects.tbl_project_id
			WHERE tbl_iec.document_title!='' $condition GROUP BY tbl_iec.id");
			$list['iecs']=  $iecArr ;
			//echo $this->db->last_query(); die();
			$this->load->view('dms/search',$list);
			
			
	}
			

}
 //Meeting function end here