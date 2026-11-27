<?php

defined('BASEPATH') oR exit('Not direct script access allowed');



class ProjectInvoice extends CI_Controller{

	public function __construct(){
		parent:: __Construct();
		if(!$this->session->userdata('cv_user_id')){
			redirect('login');
		}
		isUserLoggedIn();
	}
	
	public function test(){
		$taskObj = $this->CommonMdl->getRow('tbl_project_task','*',array('project_task_id'=>697));
		$TaskStatus = taskSnapshot($taskObj);
		print_data($TaskStatus);
	}

	public function index(){
		$data=array();
		$project_list =  $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		//print_data($project_list);
		$proIds='';
		if(!empty($project_list)){
			foreach($project_list as $proVal){
				$proIds .= $proVal->project_id .',';
			}
			$proIds = rtrim($proIds, ',');
		}
		if($proIds!=''){
		$customQry = "SELECT tbl_project_invoice.*,tbl_project.project_title, tbl_project.finance_contact_user_id
			FROM tbl_project_invoice
				LEFT JOIN tbl_project ON tbl_project.project_id = tbl_project_invoice.project_id
				WHERE tbl_project_invoice.invoice_id!='' AND tbl_project.project_id IN ($proIds)
			ORDER BY tbl_project_invoice.updated_on DESC ";
		$data['invoiceList'] = $this->CommonMdl->rawQuery($customQry);
		}
		//print_data($data['invoiceList']);		
		$this->load->view('invoice/InvoiceListView', $data);
	}
	
	public function view_only_invoice(){
		$this->load->model('CustomMdl');
		$reference_id='IN'.date('dmy').'01';
		//$project_id = decrypt($this->uri->segment(3));
		$invoice_id = @$this->uri->segment(3);
		$pro_cost_allocated =0;
		$project_payment_mode = '';
		$data['showApproverBtnSection']='no';
		$data['is_finance_approver']='no';
		$data['user_projects'] =  $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		$sql = "SELECT invoice_id FROM tbl_project_invoice WHERE invoice_id !='' order by invoice_id desc limit 1";
		$last_invoice_id = $this->CommonMdl->rawQuery($sql);
		if(empty($last_invoice_id)){ $reference_id = 'IN'.date('dmy').'0'.(1+@$last_invoice_id[0]['invoice_id']); }
		
		$invoiceDetail = $this->CommonMdl->getRow('tbl_project_invoice','*',array('invoice_id'=>$invoice_id));
		if(!empty($invoiceDetail)){
			
			$proMilestoneData = $this->CommonMdl->getResult('tbl_project_fund_milestone','*',array('is_delete'=>0, 'project_id'=>$invoiceDetail->project_id));
			$activityArr =  $this->CommonMdl->getResult('tbl_project_task_activity','project_task_activity_id,cost_allocated, activity_title',array('activity_delete_status '=>'no', 'project_id'=>$invoiceDetail->project_id,));
			foreach($activityArr as $activityVal){
				$pro_cost_allocated = $pro_cost_allocated+(float)$activityVal->cost_allocated;
			}
			
			$project_id = $invoiceDetail->project_id;
			$proStageSql = "SELECT tbl_project_stage_mapping.project_stage_id, tbl_project_stage_mapping.project_stage_amount, tbl_project_stage_mapping.project_stage_weighted, tbl_project_stage.stage_name
					FROM `tbl_project_stage_mapping`
					JOIN tbl_project_stage on tbl_project_stage.project_stage_id=tbl_project_stage_mapping.project_stage_id
					WHERE tbl_project_stage_mapping.project_id=$project_id";
			$data['proStageList'] = $this->CustomMdl->rawQueryObject($proStageSql);
			
			$reference_id = 'IN'.date('dmy', strtotime($invoiceDetail->created_on)).'0'.($invoice_id); 
			$data['pro_cost_allocated']=$pro_cost_allocated;
			$data['proMilestoneData']=$proMilestoneData;
			$data['invoiceDetail']=$invoiceDetail;
			
			$approverArrWithMaskUser =  $this->CommonMdl->getResult('tbl_project_invoice_approver','*',array('is_delete'=>0, 'invoice_id'=>$invoice_id));
			$approverArr =  $this->CommonMdl->getResult('tbl_project_invoice_approver','*',array('is_delete'=>0, 'invoice_id'=>$invoice_id, 'is_mask_user'=>0));
			$data['approverArr'] = $approverArr;
			
			// this logic used for all approver action manage on form here-----------------------------
			foreach($approverArrWithMaskUser as $approverVal){
				if($approverVal->approver_status == 'pending'){
					if($approverVal->approver_id == @$this->session->userdata('cv_user_id')){
						$data['showApproverBtnSection']='yes';
						break;
					}else{
						break;
					}
				}elseif($approverVal->approver_status == 'rejected'){
					break;
				}
			}
		}
		if($invoice_id !=''){
			$customQry = "SELECT tbl_project_invoice_rejection.*,tbl_user.user_full_name
				FROM tbl_project_invoice_rejection
					LEFT JOIN tbl_user ON tbl_user.user_id = tbl_project_invoice_rejection.approver_id
					WHERE tbl_project_invoice_rejection.is_delete='0' AND tbl_project_invoice_rejection.invoice_id=$invoice_id
				ORDER BY tbl_project_invoice_rejection.rejection_id ASC ";
			$data['invoiceRejectionList'] = $this->CommonMdl->rawQuery($customQry);
			$data['milestoneWiseInvoiceData'] = $this->CommonMdl->getResult('tbl_project_invoice_paid_milestone','*',array('is_delete'=>0, 'invoice_id'=>$invoice_id));
			$project_id = @$invoiceDetail->project_id;
			$customQry = "SELECT tbl_project_donar_agency_mapping.*,tbl_agency.agency_name, tbl_agency.agency_name FROM tbl_project_donar_agency_mapping
					LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_project_donar_agency_mapping.agency_id
					WHERE tbl_project_donar_agency_mapping.project_id=$project_id";
			// $customQry = "SELECT tbl_project_agency.*,tbl_agency.agency_name FROM tbl_project_agency
				// LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_project_agency.agency_id
				// WHERE tbl_project_agency.project_id=$project_id ";
			$projectDonorAgency = $this->CommonMdl->rawQueryObj($customQry);
			if(!empty($projectDonorAgency)){
				foreach($projectDonorAgency as $key => $value){
					$agency_id = $value->agency_id;
					$donar_amount_donated = @$value->donar_amount_donated;
					//$donar_amount_donated = 5000;
					
					/* 
					$total_release_amount=0;
					$total_release_tds_amount=0;
					$availableAmount = $this->CommonMdl->rawQuery("SELECT SUM(release_amount) as total_release_amount, SUM(release_tds_amount) as total_release_tds_amount FROM tbl_project_invoice_donar_agency_payment_release where is_delete=0 AND project_id=$project_id AND agency_id=$agency_id");
					if(!empty($availableAmount)){
						$total_release_amount = $availableAmount[0]['total_release_amount'];
						$total_release_tds_amount = $availableAmount[0]['total_release_tds_amount'];
					} 
					*/
					$amountUtilized = $this->CommonMdl->getDonarAgencyAmountUtlized($project_id, $agency_id);
					$projectDonorAgency[$key]->donar_amount_available = ($donar_amount_donated-$amountUtilized);
				}
			}
			$data['projectDonorAgency'] = $projectDonorAgency;
			//print_data($data['projectDonorAgency']);
			
			$data['projectDonorAgencyByPayRelese'] =  $this->CommonMdl->getResult('tbl_project_invoice_donar_agency_payment_release','*',array('is_delete '=>0, 'invoice_id'=>$invoice_id));
			$data['invoiceReleseDocList'] =  $this->CommonMdl->getResult('tbl_project_invoice_relese_docs','*',array('is_delete'=>0, 'invoice_id'=>$invoice_id));
			
			$proDetail = $this->CommonMdl->getRow('tbl_project','finance_contact_user_id, payment_mode',array('project_id'=>$project_id));
			if(!empty($proDetail) && ($proDetail->finance_contact_user_id == @$this->session->userdata('cv_user_id'))){
				$data['is_finance_approver']='yes';
				$project_payment_mode = $proDetail->payment_mode;
			}
			
			$customDocQry = "SELECT tbl_project_invoice_other_docs.*,tbl_master_activity_doc.doc_title
				FROM tbl_project_invoice_other_docs
					LEFT JOIN tbl_master_activity_doc ON tbl_master_activity_doc.master_doc_id = tbl_project_invoice_other_docs.master_doc_id
					WHERE tbl_project_invoice_other_docs.is_delete=0 AND tbl_project_invoice_other_docs.invoice_id=$invoice_id";
			$data['relevantDocList'] = $this->CommonMdl->rawQueryObj($customDocQry);
			
		}		
		$data['reference_id']=$reference_id;
		$data['project_payment_mode'] = $project_payment_mode;
		$data['invoiceLogArr']=$this->getInvoiceHistory($invoice_id);
		//print_data($data['invoiceLogArr']);
		$this->load->view('invoice/InvoiceViewOnly', $data);
	}
	
	public function view_invoice(){
		$this->load->model('CustomMdl');
		$reference_id='IN'.date('dmy').'01';
		//$project_id = decrypt($this->uri->segment(3));
		$invoice_id = @$this->uri->segment(3);
		$pro_cost_allocated =0;
		$project_payment_mode = '';
		$data['showApproverBtnSection']='no';
		$data['is_finance_approver']='no';
		$data['user_projects'] =  $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		$sql = "SELECT invoice_id FROM tbl_project_invoice WHERE invoice_id !='' order by invoice_id desc limit 1";
		$last_invoice_id = $this->CommonMdl->rawQuery($sql);
		if(empty($last_invoice_id)){ $reference_id = 'IN'.date('dmy').'0'.(1+@$last_invoice_id[0]['invoice_id']); }
		
		$invoiceDetail = $this->CommonMdl->getRow('tbl_project_invoice','*',array('invoice_id'=>$invoice_id));
		if(empty($invoiceDetail)){
			redirect('ProjectInvoice');
		}
		if(!empty($invoiceDetail)){
			$proMilestoneData = $this->CommonMdl->getResult('tbl_project_fund_milestone','*',array('is_delete'=>0, 'project_id'=>$invoiceDetail->project_id));
			$activityArr =  $this->CommonMdl->getResult('tbl_project_task_activity','project_task_activity_id,cost_allocated, activity_title',array('activity_delete_status '=>'no', 'project_id'=>$invoiceDetail->project_id,));
			foreach($activityArr as $activityVal){
				$pro_cost_allocated = $pro_cost_allocated+(float)$activityVal->cost_allocated;
			}
			
			$project_id = $invoiceDetail->project_id;
			$proStageSql = "SELECT tbl_project_stage_mapping.project_stage_id, tbl_project_stage_mapping.project_stage_amount, tbl_project_stage_mapping.project_stage_weighted, tbl_project_stage.stage_name
					FROM `tbl_project_stage_mapping`
					JOIN tbl_project_stage on tbl_project_stage.project_stage_id=tbl_project_stage_mapping.project_stage_id
					WHERE tbl_project_stage_mapping.project_id=$project_id";
			$data['proStageList'] = $this->CustomMdl->rawQueryObject($proStageSql);
			
			$reference_id = 'IN'.date('dmy', strtotime($invoiceDetail->created_on)).'0'.($invoice_id); 
			$data['pro_cost_allocated']=$pro_cost_allocated;
			$data['proMilestoneData']=$proMilestoneData;
			$data['invoiceDetail']=$invoiceDetail;
			
			$approverArrWithMaskUser =  $this->CommonMdl->getResult('tbl_project_invoice_approver','*',array('is_delete'=>0, 'invoice_id'=>$invoice_id));
			$approverArr =  $this->CommonMdl->getResult('tbl_project_invoice_approver','*',array('is_delete'=>0, 'invoice_id'=>$invoice_id, 'is_mask_user'=>0));
			$data['approverArr'] = $approverArr;
			
			// this logic used for all approver action manage on form here-----------------------------
			foreach($approverArrWithMaskUser as $approverVal){
				if($approverVal->approver_status == 'pending'){
					if($approverVal->approver_id == @$this->session->userdata('cv_user_id')){
						$data['showApproverBtnSection']='yes';
						break;
					}else{
						break;
					}
				}elseif($approverVal->approver_status == 'rejected'){
					break;
				}
			}
		}
		if($invoice_id !=''){
			$customQry = "SELECT tbl_project_invoice_rejection.*,tbl_user.user_full_name
				FROM tbl_project_invoice_rejection
					LEFT JOIN tbl_user ON tbl_user.user_id = tbl_project_invoice_rejection.approver_id
					WHERE tbl_project_invoice_rejection.is_delete='0' AND tbl_project_invoice_rejection.invoice_id=$invoice_id
				ORDER BY tbl_project_invoice_rejection.rejection_id ASC ";
			$data['invoiceRejectionList'] = $this->CommonMdl->rawQuery($customQry);

			$data['milestoneWiseInvoiceData'] = $this->CommonMdl->getResult('tbl_project_invoice_paid_milestone','*',array('is_delete'=>0, 'invoice_id'=>$invoice_id));
			
			$project_id = @$invoiceDetail->project_id;
			$customQry = "SELECT tbl_project_donar_agency_mapping.*,tbl_agency.agency_name, tbl_agency.agency_name FROM tbl_project_donar_agency_mapping
					LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_project_donar_agency_mapping.agency_id
					WHERE tbl_project_donar_agency_mapping.project_id=$project_id";
			// $customQry = "SELECT tbl_project_agency.*,tbl_agency.agency_name FROM tbl_project_agency
				// LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_project_agency.agency_id
				// WHERE tbl_project_agency.project_id=$project_id ";
			$projectDonorAgency = $this->CommonMdl->rawQueryObj($customQry);
			if(!empty($projectDonorAgency)){
				foreach($projectDonorAgency as $key => $value){
					$agency_id = $value->agency_id;
					$donar_amount_donated = @$value->donar_amount_donated;
					//$donar_amount_donated = 5000;
					
					/* 
					$total_release_amount=0;
					$total_release_tds_amount=0;
					$availableAmount = $this->CommonMdl->rawQuery("SELECT SUM(release_amount) as total_release_amount, SUM(release_tds_amount) as total_release_tds_amount FROM tbl_project_invoice_donar_agency_payment_release where is_delete=0 AND project_id=$project_id AND agency_id=$agency_id");
					if(!empty($availableAmount)){
						$total_release_amount = $availableAmount[0]['total_release_amount'];
						$total_release_tds_amount = $availableAmount[0]['total_release_tds_amount'];
					} 
					*/
					$amountUtilized = $this->CommonMdl->getDonarAgencyAmountUtlized($project_id, $agency_id);
					$projectDonorAgency[$key]->donar_amount_available = ($donar_amount_donated-$amountUtilized);
				}
			}
			$data['projectDonorAgency'] = $projectDonorAgency;
			//print_data($data['projectDonorAgency']);
			
			$data['projectDonorAgencyByPayRelese'] =  $this->CommonMdl->getResult('tbl_project_invoice_donar_agency_payment_release','*',array('is_delete '=>0, 'invoice_id'=>$invoice_id));
			$data['invoiceReleseDocList'] =  $this->CommonMdl->getResult('tbl_project_invoice_relese_docs','*',array('is_delete'=>0, 'invoice_id'=>$invoice_id));
			
			$proDetail = $this->CommonMdl->getRow('tbl_project','finance_contact_user_id, payment_mode',array('project_id'=>$project_id));
			if(!empty($proDetail) && ($proDetail->finance_contact_user_id == @$this->session->userdata('cv_user_id'))){
				$data['is_finance_approver']='yes';
				$project_payment_mode = $proDetail->payment_mode;
			}
			$customDocQry = "SELECT tbl_project_invoice_other_docs.*,tbl_master_activity_doc.doc_title
				FROM tbl_project_invoice_other_docs
					LEFT JOIN tbl_master_activity_doc ON tbl_master_activity_doc.master_doc_id = tbl_project_invoice_other_docs.master_doc_id
					WHERE tbl_project_invoice_other_docs.is_delete=0 AND tbl_project_invoice_other_docs.invoice_id=$invoice_id";
			$data['relevantDocList'] = $this->CommonMdl->rawQueryObj($customDocQry);
		}		
		$data['reference_id']=$reference_id;
		$data['project_payment_mode'] = $project_payment_mode;
		$data['invoiceLogArr']=$this->getInvoiceHistory($invoice_id);
		//print_data($data);
		$this->load->view('invoice/InvoiceView', $data);
	}
	
	public function getInvoiceHistory($invoice_id){
		//$invoice_id=25;
		$logArr=array();
		$customQry = "SELECT tbl_project_invoice_log.invoice_log_id, tbl_project_invoice_log.invoice_id,tbl_project_invoice_log.invoice_desc, tbl_project_invoice_log.invoice_status, tbl_project_invoice_log.action_type, tbl_project_invoice_log.action_info, tbl_project_invoice_log.created_on, tbl_user.user_full_name,tbl_user.user_email, tbl_user.user_designation, tbl_user.mask_user, tbl_user.user_image, tbl_agency.agency_name 
			FROM tbl_project_invoice_log
			LEFT JOIN tbl_user ON tbl_user.user_id = tbl_project_invoice_log.created_by
			LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_user.agency_id
			WHERE tbl_project_invoice_log.invoice_status!=1 AND tbl_project_invoice_log.invoice_id=$invoice_id ORDER BY tbl_project_invoice_log.invoice_log_id ASC";
		$logList = $this->CommonMdl->rawQueryObj($customQry);
		if(!empty($logList)){ $i=0;
			foreach($logList as $val){
				$logArr[$i]['invoice_log_id']= $val->invoice_log_id;
				$logArr[$i]['invoice_id']= $val->invoice_id;
				$logArr[$i]['invoice_status']= $val->invoice_status;
				$logArr[$i]['action_type']= $val->action_type;
				$logArr[$i]['action_info']= $val->action_info;
				$logArr[$i]['created_on']= $val->created_on;
				$logArr[$i]['user_full_name']= $val->user_full_name;
				$logArr[$i]['user_email']= $val->user_email;
				$logArr[$i]['user_designation']= $val->user_designation;
				$logArr[$i]['mask_user']= $val->mask_user;
				$logArr[$i]['user_image']= $val->user_image;
				$logArr[$i]['agency_name']= $val->agency_name;
				$custom_msg=''; $invoice_comments=''; 
				if($val->action_type == 'submit'){ $custom_msg=' Invoice has been submitted by '. $val->user_full_name;  
					$invoice_comments = $val->invoice_desc; }
				if($val->action_type == 're-submit'){ $custom_msg=' Additional information provided by '. $val->user_full_name;  
					$invoice_comments = $val->invoice_desc; }	
				if($val->action_type == 'withdrawn'){ $custom_msg=' Invoice withdrawn by '. $val->user_full_name; 
					$invoice_comments = $val->action_info; }
				if($val->action_type == 'approve'){ $custom_msg=' Invoice has been approved by '. $val->user_full_name; 
					$invoice_comments = $val->action_info; }
				if($val->action_type == 'return'){ $custom_msg=' Invoice has been returned by '. $val->user_full_name .' requesting additional information as listed below';}
				if($val->action_type == 'payment released'){ $custom_msg=' Payment has been released by '. $val->user_full_name; 
					$invoice_comments = $val->action_info; }
				
				$logArr[$i]['custom_msg']= $custom_msg;
				$logArr[$i]['invoice_comments']= $invoice_comments;
				$logArr[$i]['return_data_arr']= array();
				if($val->action_type == 'return'){
					$tbl_project_invoice_rejection_id_arr = explode('#', @$val->action_info);
					if(!empty($tbl_project_invoice_rejection_id_arr)){ $k=0;
						foreach($tbl_project_invoice_rejection_id_arr as $childVal)
						if($childVal){
							$rejectDetails = $this->CommonMdl->getRow('tbl_project_invoice_rejection','invoice_id, rejection_type, is_delete, rejection_comment, clarification_comment, clarification_doc',array('rejection_id'=>$childVal));
							$logArr[$i]['return_data_arr'][$k]['rejection_id'] = @$rejectDetails->rejection_id; 
							$logArr[$i]['return_data_arr'][$k]['rejection_type'] = @$rejectDetails->rejection_type; 
							$logArr[$i]['return_data_arr'][$k]['rejection_comment'] = @$rejectDetails->rejection_comment; 
							$logArr[$i]['return_data_arr'][$k]['clarification_comment'] = @$rejectDetails->clarification_comment; 
							$logArr[$i]['return_data_arr'][$k]['clarification_doc'] = @$rejectDetails->clarification_doc; 
							$k++;							
						}
					}
				}
				$i++;
			}
		}
		//print_data($logArr);
		return $logArr;
		
	}
	
	
	public function manage_invoice(){
		$this->load->model('CustomMdl');
		$reference_id='IN'.date('dmy').'01';
		//$project_id = decrypt($this->uri->segment(3));
		$invoice_id = @$this->uri->segment(3);
		$pro_cost_allocated =0;
		$project_payment_mode = '';
		$data['user_projects'] = array();
		$user_projects =  $this->CommonMdl->getUsersProjectAllData($this->session->userdata('cv_user_id'));
		//print_Data($user_projects);
		if(!empty($user_projects)){
			foreach($user_projects as $proVal){
				$numRows = $this->CommonMdl->fetchNumRows('tbl_project_fund_milestone', array('is_delete'=>0, 'project_id'=>$proVal->project_id));
				if($numRows>0){
					$data['user_projects'][]=$proVal;
				}
			}
		}
		
		$sql = "SELECT invoice_id FROM tbl_project_invoice WHERE invoice_id !='' order by invoice_id desc limit 1";
		$last_invoice_id = $this->CommonMdl->rawQuery($sql);
		if(empty($last_invoice_id)){ $reference_id = 'IN'.date('dmy').'0'.(1+@$last_invoice_id[0]['invoice_id']); }
		
		$invoiceDetail = $this->CommonMdl->getRow('tbl_project_invoice','*',array('invoice_id'=>$invoice_id));
		if(!empty($invoiceDetail)){
			$proMilestoneData = $this->CommonMdl->getResult('tbl_project_fund_milestone','*',array('is_delete'=>0, 'project_id'=>$invoiceDetail->project_id));
			$activityArr =  $this->CommonMdl->getResult('tbl_project_task_activity','project_task_activity_id,cost_allocated, activity_title',array('activity_delete_status '=>'no', 'project_id'=>$invoiceDetail->project_id,));
			foreach($activityArr as $activityVal){
				$pro_cost_allocated = $pro_cost_allocated+(float)$activityVal->cost_allocated;
			}
			
			$project_id = $invoiceDetail->project_id;
			$proDetail = $this->CommonMdl->getRow('tbl_project','payment_mode',array('project_id'=>$project_id));
			$proStageSql = "SELECT tbl_project_stage_mapping.project_stage_id, tbl_project_stage_mapping.project_stage_amount, tbl_project_stage_mapping.project_stage_weighted, tbl_project_stage.stage_name
					FROM `tbl_project_stage_mapping`
					JOIN tbl_project_stage on tbl_project_stage.project_stage_id=tbl_project_stage_mapping.project_stage_id
					WHERE tbl_project_stage_mapping.project_id=$project_id";
			$data['proStageList'] = $this->CustomMdl->rawQueryObject($proStageSql);
			$project_payment_mode = $proDetail->payment_mode;
			
			$reference_id = 'IN'.date('dmy').'0'.($invoice_id); 
			$data['pro_cost_allocated']=$pro_cost_allocated;
			$data['proMilestoneData']=$proMilestoneData;
			$data['invoiceDetail']=$invoiceDetail;
			
		}	
		if($invoice_id !=''){
			$customQry = "SELECT tbl_project_invoice_rejection.*,tbl_user.user_full_name
				FROM tbl_project_invoice_rejection
					LEFT JOIN tbl_user ON tbl_user.user_id = tbl_project_invoice_rejection.approver_id
					WHERE tbl_project_invoice_rejection.is_delete='0' AND tbl_project_invoice_rejection.invoice_id=$invoice_id
				ORDER BY tbl_project_invoice_rejection.rejection_id ASC ";
			$data['invoiceRejectionList'] = $this->CommonMdl->rawQuery($customQry);

			$data['milestoneWiseInvoiceData'] = $this->CommonMdl->getResult('tbl_project_invoice_paid_milestone','*',array('is_delete'=>0, 'invoice_id'=>$invoice_id));
			$approverArr =  $this->CommonMdl->getResult('tbl_project_invoice_approver','*',array('is_delete'=>0, 'invoice_id'=>$invoice_id, 'is_mask_user'=>0));
			$data['approverArr'] = $approverArr;
			
			$customDocQry = "SELECT tbl_project_invoice_other_docs.*,tbl_master_activity_doc.doc_title
				FROM tbl_project_invoice_other_docs
					LEFT JOIN tbl_master_activity_doc ON tbl_master_activity_doc.master_doc_id = tbl_project_invoice_other_docs.master_doc_id
					WHERE tbl_project_invoice_other_docs.is_delete=0 AND tbl_project_invoice_other_docs.invoice_id=$invoice_id";
			$data['relevantDocList'] = $this->CommonMdl->rawQueryObj($customDocQry);
			//print_data($data['relevantDocList']);
		}
		
		//print_data($data);
		$data['activiltyDocList'] =  $this->CommonMdl->getResult('tbl_master_activity_doc','*',array('status'=>1));
		$data['reference_id']=$reference_id;
		$data['project_payment_mode'] = $project_payment_mode;
		$this->load->view('invoice/ManageInvoiceView', $data);
	}
	
	public function getProjectStages(){
		$this->load->model('CustomMdl');
		$project_id = $this->input->post('project_id');
		$proStageOption = '<option value=""> Select Stage </option>';
		if($project_id){
			$proStageSql = "SELECT tbl_project_stage_mapping.project_stage_id, tbl_project_stage_mapping.project_stage_amount, tbl_project_stage_mapping.project_stage_weighted, tbl_project_stage.stage_name
					FROM `tbl_project_stage_mapping`
					JOIN tbl_project_stage on tbl_project_stage.project_stage_id=tbl_project_stage_mapping.project_stage_id
					WHERE tbl_project_stage_mapping.project_id=$project_id";
			$proStageList = $this->CustomMdl->rawQueryObject($proStageSql);
			if(!empty($proStageList)){
				foreach($proStageList as $stageVal){
					$proStageOption .= '<option  data-pro_stage_amount="'.$stageVal->project_stage_amount .'" value="'.$stageVal->project_stage_id .'">'.$stageVal->stage_name.'</option>';
				}
			}
		}
		echo $proStageOption; exit;
	}
	
	public function pro_milestone_ajax(){
		$project_id = $this->input->post('project_id');
		$action_on = $this->input->post('action_on');
		$pro_cost_allocated=0;
		if($project_id){
			if(isset($_POST['project_stage_id']) && @$_POST['project_stage_id']!=''){
				$project_stage_id = $_POST['project_stage_id'];
				$proMilestoneData = $this->CommonMdl->getResult('tbl_project_fund_milestone','*',array('is_delete'=>0, 'project_id'=>$project_id, 'project_stage_id'=>$project_stage_id));
			}else{
				$proMilestoneData = $this->CommonMdl->getResult('tbl_project_fund_milestone','*',array('is_delete'=>0, 'project_id'=>$project_id));
			}
			if($action_on != 'add_more'){
				// $activityArr =  $this->CommonMdl->getResult('tbl_project_task_activity','project_task_activity_id,cost_allocated, activity_title',array('activity_delete_status '=>'no', 'project_id'=>$project_id,));
				// foreach($activityArr as $activityVal){
					// $pro_cost_allocated = $pro_cost_allocated+(float)$activityVal->cost_allocated;
				// }
				$projectObj = $this->CommonMdl->getRow('tbl_project','project_budget_cost',array('project_id'=>$project_id));
				$pro_cost_allocated = $projectObj->project_budget_cost;
			}	
		}	
		$proMilestoneListOption = '<option value=""> --select--</option>';
		if(!empty($proMilestoneData)){
			foreach($proMilestoneData as $mileVal){
				$proMilestoneListOption .= '<option value="'.$mileVal->fund_milestone_id .'">'.$mileVal->milestone_name.'</option>';
			}
		}
		
		if($action_on == 'add_more'){			
			$proMilestoneList = '<table class="table"><tbody><tr class="milestone_based_cls" id="milestone_based_tbl">
						<td style="width: 6%; vertical-align: middle !important; text-align: center;"><span class="mile_based_sr"> </span><label for="taskname" class="form-label"></label>
						</td>
						<td style="width: 23%;">
							<select class="activity_critical form-control" name="fund_milestone_id[]" id="fund_milestone_id">
										'.$proMilestoneListOption.'
							</select>
							<span id="err_fund_milestone_id" class="text-danger"></span>
						</td>
						<td style="width: 20%;">
							<input type="hidden" id="milestone_per" name="milestone_per[]" value="">
							<input id="milestone_payable_amount" name="milestone_payable_amount[]" type="text" class="form-control" value="" readonly>
							<span id="err_fund_milestone_id" class="text-danger"></span>
							<input type="hidden" id="milestone_criteria_error" name="milestone_criteria_error[]" value="">
						</td>
						<td style="width: 21%;">
						<input onkeypress="onlynumeric(event)" id="net_amount" name="net_amount[]" type="text" class="form-control net_amount" value="" min="">
								<span id="err_net_amount" class="text-danger"> </span>
						</td>
						<td style="width: 23%;">
						<input onkeypress="onlynumeric(event)" id="tax_amount" name="tax_amount[]" type="text" class="form-control tax_amount" value="" min="">
								<span id="err_tax_amount" class="text-danger"> </span>
						</td>
						<td style="">
						<div class="flexRow">
						<div class="input-field add_sec_txt_tool mile_based_add">
							<span class="tooltips_hover relative" id="" style="">
								<i class="fa fa-plus-circle" style="color: #28a319;" aria-hidden="true"></i>
								<div class="tooltiptext">Add Milestone Payable Amount</div>
							</span>
						</div>
						<div class="input-field add_sec_txt_tool mile_based_remove">
							<span class=" tooltips_hover relative">
								<i class="fas fa-trash-alt" style="color:red;"></i> 
								<div class="tooltiptext">Delete Milestone Payable Amount</div>
							</span>
						</div>
					</div></td>
					</tr></tbody></table>';	
		}else{
			$proMilestoneList = '<div>
			<table class="table">
				<thead class="thead-dark text-center">
				  <tr>
					 <th scope="col" style="width: 5%;">S.No.</th>
					 <th scope="col" style="text-align: left;width: 17%;">Select Payment Milestone</th>
					 <th style="width: 16%;text-align: left;" scope="col">Milestone Payable Amount</th>
					 <th style="width: 16%;text-align: left;">Base Amount</th>
					 <th style="width: 16%;text-align: left;border-right: 0px !important;">Taxes</th>
					 <th style="width: 7%;text-align: left;"></th>
				  </tr>
				</thead>
				<tbody style="    margin-top: 8px;">
					<tr class=" milestone_based_cls" id="milestone_based_tbl">
						<td style="width: 6%; vertical-align: middle !important; text-align: center;"><span class="mile_based_sr">1 </span><label for="taskname" class="form-label"></label>
						</td>
						<td style="width: 23%;">
							<select class="activity_critical form-control" name="fund_milestone_id[]" id="fund_milestone_id">
										'.$proMilestoneListOption.'
							</select>
							<span id="err_fund_milestone_id" class="text-danger"></span>
						</td>
						<td style="width: 20%;">
						<input type="hidden" id="milestone_per" name="milestone_per[]" value="">
								<input id="milestone_payable_amount" name="milestone_payable_amount[]" type="text" class="form-control" value="" readonly>
								<span id="err_fund_milestone_id" class="text-danger"></span>
								<input type="hidden" id="milestone_criteria_error" name="milestone_criteria_error[]" value="">
						</td>
						<td style="width: 21%;">
						<input onkeypress="onlynumeric(event)" id="net_amount" name="net_amount[]" type="text" class="form-control net_amount" value="" min="">
								<span id="err_net_amount" class="text-danger"> </span>
						</td>
						<td style="width: 23%;">
						<input onkeypress="onlynumeric(event)" id="tax_amount" name="tax_amount[]" type="text" class="form-control tax_amount" value="" min="">
								<span id="err_tax_amount" class="text-danger"> </span>
						</td>
						<td style="">
						<div class="flexRow">
						<div class="input-field add_sec_txt_tool mile_based_add">
							<span class="tooltips_hover relative" id="" style="">
								<i class="fa fa-plus-circle" style="color: #28a319;" aria-hidden="true"></i>
								<div class="tooltiptext">Add Milestone Payable Amount</div>
							</span>
						</div>
						<div class="input-field add_sec_txt_tool mile_based_remove" style="display:none;">
							<span class=" tooltips_hover relative">
								<i class="fas fa-trash-alt" style="color:red;"></i> 
								<div class="tooltiptext">Delete Milestone Payable Amount</div>
							</span>
						</div>
					</div></td>
					</tr>
				</tbody>
			</table>
			</div>';
		}
		
		
		$data['proMilestoneList']=$proMilestoneList;
		$data['pro_cost_allocated']=$pro_cost_allocated;
		echo json_encode($data); exit;
	}
	
	public function pro_milestone_criteria_modal(){
		$fund_milestone_id = $this->input->post('fund_milestone_id');
		$project_id = $this->input->post('project_id');
		## Get milestone wise required/ectual progress here ---------------------------
		 $criteria_error=0;
		 $criteria_html='';
		if($fund_milestone_id){
			$milestoneCriteriaList =  $this->CommonMdl->getResult('tbl_project_fund_milestone_criteria','*',array('is_delete'=>0,'fund_milestone_id'=>$fund_milestone_id));
			if(!empty($milestoneCriteriaList)){
				
				foreach($milestoneCriteriaList as $index=>$criteriaVal){ 
						$milestoneCriteriaList[$index]->actual_val = 0;
						$milestoneCriteriaList[$index]->is_error = 0;
						if($criteriaVal->monitor_progress == 'physical'){
							if($criteriaVal->milestone_label == 'project'){
								// $ProjectStatus = getProjectStatus($project_id);
								// $milestoneCriteriaList[$index]->actual_val = round($ProjectStatus->actualProgress, 2);
								// if($criteriaVal->target_progress > $milestoneCriteriaList[$index]->actual_val){
									// $milestoneCriteriaList[$index]->is_error = $criteria_error = 1;
								// }
							}else if($criteriaVal->milestone_label == 'task'){
								$taskObj = $this->CommonMdl->getRow('tbl_project_task','*',array('project_task_id'=>$criteriaVal->tasks_activity_ids));
								$TaskStatus = taskSnapshot($taskObj);
								$milestoneCriteriaList[$index]->actual_val = $TaskStatus['totalWeightageActivityProgress'];
								if($criteriaVal->target_progress > $milestoneCriteriaList[$index]->actual_val){
									$milestoneCriteriaList[$index]->is_error = $criteria_error = 1; 
								}
							}else if($criteriaVal->milestone_label == 'activity'){
								$activityObj = $this->CommonMdl->getRow('tbl_project_task_activity','activity_progress',array('project_task_activity_id'=>$criteriaVal->tasks_activity_ids));
								$milestoneCriteriaList[$index]->actual_val = $activityObj->activity_progress;
								if($criteriaVal->target_progress > $milestoneCriteriaList[$index]->actual_val){
									$milestoneCriteriaList[$index]->is_error = $criteria_error = 1; 
								}
							}
						}
						if($criteriaVal->monitor_progress == 'financial'){
							if($criteriaVal->milestone_label == 'project'){
								$cost_allocated = 0; $expenditure_incurred = 0;
								// $activityArr =  $this->CommonMdl->getResult('tbl_project_task_activity','project_task_activity_id,cost_allocated, expenditure_incurred',array('activity_delete_status '=>'no', 'project_id'=>$project_id,));
								// foreach($activityArr as $activityVal){
									// $cost_allocated = $cost_allocated+(float)$activityVal->cost_allocated;
									// $expenditure_incurred = $expenditure_incurred+(float)$activityVal->expenditure_incurred;
								// }
								// if($cost_allocated>0 && $expenditure_incurred>0){
									// $milestoneCriteriaList[$index]->actual_val = (($expenditure_incurred/$cost_allocated)*100);
								// }else{
									// $milestoneCriteriaList[$index]->actual_val = 0;
								// }
								// if($criteriaVal->target_progress > $milestoneCriteriaList[$index]->actual_val){
									// $milestoneCriteriaList[$index]->is_error = $criteria_error = 1;
								// }
							}else if($criteriaVal->milestone_label == 'task'){
								$taskObj = $this->CommonMdl->getRow('tbl_project_task','*',array('project_task_id'=>$criteriaVal->tasks_activity_ids));
								$TaskStatus = taskSnapshot($taskObj);
								$cost_allocated = $TaskStatus['cost_allocated'];
								$expenditure_incurred = $TaskStatus['expenditure_incurred'];
								if($cost_allocated>0 && $expenditure_incurred>0){
									$milestoneCriteriaList[$index]->actual_val = (($expenditure_incurred/$cost_allocated)*100);
								}else{
									$milestoneCriteriaList[$index]->actual_val = 0;
								}
								if($criteriaVal->target_progress > $milestoneCriteriaList[$index]->actual_val){
									$milestoneCriteriaList[$index]->is_error = $criteria_error = 1;
								}
							}else if($criteriaVal->milestone_label == 'activity'){
								$activityObj = $this->CommonMdl->getRow('tbl_project_task_activity','*',array('project_task_activity_id'=>$criteriaVal->tasks_activity_ids));
								$cost_allocated = $activityObj->cost_allocated;
								$expenditure_incurred = $activityObj->expenditure_incurred;
								if($cost_allocated>0 && $expenditure_incurred>0){
									$milestoneCriteriaList[$index]->actual_val = (($expenditure_incurred/$cost_allocated)*100);
								}else{
									$milestoneCriteriaList[$index]->actual_val = 0;
								}
								if($criteriaVal->target_progress > $milestoneCriteriaList[$index]->actual_val){
									$milestoneCriteriaList[$index]->is_error = $criteria_error = 1; 
								}
								
							}
						}						
						
					}
					
					//print_data($milestoneCriteriaList);
					$table_tr = '';
					$row_css='';
					if(!empty($milestoneCriteriaList)){ $i=0;
						foreach($milestoneCriteriaList as $mileVal){ $i++; 
							if($mileVal->target_progress > @$mileVal->actual_val){ $row_css='color:#ff5200e3';}
							if($mileVal->tasks_activity_name == ''){ $mileVal->tasks_activity_name= '---'; }
							$table_tr .= '<tr style="'.$row_css.'">
							   <td width="8%" class="">'. $i .'</td>
							   <td width="12%" class="">'. ucfirst($mileVal->milestone_label) .'</td>
							   <td class="text-left">'. $mileVal->tasks_activity_name .'</td>
							   <td width="13%" class="">'. ucfirst($mileVal->monitor_progress) .'</td>
							   <td width="17%" class="">'. round($mileVal->target_progress, 2) .'</td>
							   <td width="16%" class="">'. round(@$mileVal->actual_val, 2) .'</td>
							</tr>';
						}
					}
					
					$criteria_html = '<table class="table table-hover table-sm list_of_customer_table" id="listCustomerTable">
                        <thead>
                            <tr>
                                <th width="8%" class="">Criteria</th>
                                <th width="12%" class="">Milestone Level</th>
                                <th class="">Task/Activities </th>
                                <th width="13%" class="">Monitor Progress</th>
                                <th width="17%" class="">Required Progress(in %)</th>
                                <th width="16%" class="">Actual Progress(in %)</th>
                            </tr>
                        </thead>
                        <tbody>
                            '.$table_tr.'
                          </tbody>
                    </table>';
				}

			}
		$data['criteria_error']= $criteria_error;
		$data['criteria_html']= $criteria_html;
		echo json_encode($data); exit;
	}
	
	
	public function pro_milestone_cost_ajax(){
		$fund_milestone_id = $this->input->post('fund_milestone_id');
		$project_cost = $this->input->post('project_cost');
		$project_id = $this->input->post('project_id');
		$milestone_per=0;
		$milestone_payable_amount=0;
		if($fund_milestone_id){	
			// $milestoneDetail = $this->CommonMdl->getRow('tbl_project_fund_milestone','*',array('fund_milestone_id'=>$fund_milestone_id));
			// $milestone_per = $milestoneDetail->milestone_per;
			
			$customQry = "SELECT tbl_project_fund_milestone.milestone_per,tbl_project.payment_mode FROM tbl_project_fund_milestone
				LEFT JOIN tbl_project ON tbl_project.project_id = tbl_project_fund_milestone.project_id
				WHERE tbl_project_fund_milestone.fund_milestone_id=$fund_milestone_id ";
			$milestoneDetail = $this->CommonMdl->rawQueryObj($customQry);
			$milestone_per = $milestoneDetail[0]->milestone_per; 
			if($milestoneDetail[0]->payment_mode == 'milestone_based'){
				$project_cost = $this->input->post('pro_stage_amount');
			}
		}
		if($project_cost>0 && $milestone_per>0){
			$milestone_payable_amount = round((($project_cost*$milestone_per)/100), 2);
		}
		
		
		$total_milestone_paid_amount=0;
		if($project_id!=''){
			$customQu = "SELECT SUM(net_amount) as total_milestone_paid_amount
				FROM tbl_project_invoice_paid_milestone 
				JOIN tbl_project_invoice on tbl_project_invoice.invoice_id = tbl_project_invoice_paid_milestone.invoice_id
				where tbl_project_invoice_paid_milestone.is_delete=0 AND (tbl_project_invoice.invoice_status=2 OR tbl_project_invoice.invoice_status=4 OR tbl_project_invoice.invoice_status=5 OR tbl_project_invoice.invoice_status=6) AND tbl_project_invoice.project_id=$project_id AND tbl_project_invoice_paid_milestone.fund_milestone_id=$fund_milestone_id";
			$resData = $this->CommonMdl->rawQuery($customQu);
			if(!empty($resData)){
				$total_milestone_paid_amount = $resData[0]['total_milestone_paid_amount']; 
			} 
		}
		
		$data['milestone_per']=$milestone_per;
		//if($total_milestone_paid_amount>$milestone_payable_amount){ $milestone_payable_amount=0;}else{ $milestone_payable_amount = $milestone_payable_amount-$total_milestone_paid_amount; }
		
		## Get milestone wise required/ectual progress here ---------------------------
		 $criteria_error=0;
		 $criteria_html='';
		if(!empty($milestoneDetail) && (@$milestoneDetail[0]->payment_mode == 'milestone_based') && ($milestone_payable_amount >0)){
			$milestoneCriteriaList =  $this->CommonMdl->getResult('tbl_project_fund_milestone_criteria','*',array('is_delete'=>0,'fund_milestone_id'=>$fund_milestone_id));
			if(!empty($milestoneCriteriaList)){
				foreach($milestoneCriteriaList as $index=>$criteriaVal){
						$milestoneCriteriaList[$index]->actual_val = 0;
						$milestoneCriteriaList[$index]->is_error = 0;
						
						if($criteriaVal->monitor_progress == 'physical'){
							if($criteriaVal->milestone_label == 'project'){
								$ProjectStatus = getProjectStatus($project_id);
								// $milestoneCriteriaList[$index]->actual_val = $ProjectStatus->actualProgress;
								// if($criteriaVal->target_progress > $milestoneCriteriaList[$index]->actual_val){
									// $milestoneCriteriaList[$index]->is_error = $criteria_error = 1; break;
								// }
							}else if($criteriaVal->milestone_label == 'task'){
								$taskObj = $this->CommonMdl->getRow('tbl_project_task','*',array('project_task_id'=>$criteriaVal->tasks_activity_ids));
								$TaskStatus = taskSnapshot($taskObj);
								$milestoneCriteriaList[$index]->actual_val = $TaskStatus['totalWeightageActivityProgress'];
								if($criteriaVal->target_progress > $milestoneCriteriaList[$index]->actual_val){
									$milestoneCriteriaList[$index]->is_error = $criteria_error = 1; break;
								}
							}else if($criteriaVal->milestone_label == 'activity'){
								$activityObj = $this->CommonMdl->getRow('tbl_project_task_activity','*',array('project_task_activity_id'=>$criteriaVal->tasks_activity_ids));
								$milestoneCriteriaList[$index]->actual_val = $activityObj->activity_progress;
								if($criteriaVal->target_progress > $milestoneCriteriaList[$index]->actual_val){
									$milestoneCriteriaList[$index]->is_error = $criteria_error = 1; break;
								}
							}
						}
						
						if($criteriaVal->monitor_progress == 'financial'){
							if($criteriaVal->milestone_label == 'project'){
								$cost_allocated = 0; $expenditure_incurred = 0;
								// $activityArr =  $this->CommonMdl->getResult('tbl_project_task_activity','project_task_activity_id,cost_allocated, expenditure_incurred',array('activity_delete_status '=>'no', 'project_id'=>$project_id,));
								// foreach($activityArr as $activityVal){
									// $cost_allocated = $cost_allocated+(float)$activityVal->cost_allocated;
									// $expenditure_incurred = $expenditure_incurred+(float)$activityVal->expenditure_incurred;
								// }
								// if($cost_allocated>0 && $expenditure_incurred>0){
									// $milestoneCriteriaList[$index]->actual_val = (($expenditure_incurred/$cost_allocated)*100);
								// }else{
									// $milestoneCriteriaList[$index]->actual_val = 0;
								// }
								// if($criteriaVal->target_progress > $milestoneCriteriaList[$index]->actual_val){
									// $milestoneCriteriaList[$index]->is_error = $criteria_error = 1; break;
								// }
							}else if($criteriaVal->milestone_label == 'task'){
								$taskObj = $this->CommonMdl->getRow('tbl_project_task','*',array('project_task_id'=>$criteriaVal->tasks_activity_ids));
								$TaskStatus = taskSnapshot($taskObj);
								$cost_allocated = $TaskStatus['cost_allocated'];
								$expenditure_incurred = $TaskStatus['expenditure_incurred'];
								if($cost_allocated>0 && $expenditure_incurred>0){
									$milestoneCriteriaList[$index]->actual_val = (($expenditure_incurred/$cost_allocated)*100);
								}else{
									$milestoneCriteriaList[$index]->actual_val = 0;
								}
								if($criteriaVal->target_progress > $milestoneCriteriaList[$index]->actual_val){
									$milestoneCriteriaList[$index]->is_error = $criteria_error = 1; break;
								}
								
							}else if($criteriaVal->milestone_label == 'activity'){
								$activityObj = $this->CommonMdl->getRow('tbl_project_task_activity','*',array('project_task_activity_id'=>$criteriaVal->tasks_activity_ids));
								$cost_allocated = $activityObj->cost_allocated;
								$expenditure_incurred = $activityObj->expenditure_incurred;
								if($cost_allocated>0 && $expenditure_incurred>0){
									$milestoneCriteriaList[$index]->actual_val = (($expenditure_incurred/$cost_allocated)*100);
								}else{
									$milestoneCriteriaList[$index]->actual_val = 0;
								}
								if($criteriaVal->target_progress > $milestoneCriteriaList[$index]->actual_val){
									$milestoneCriteriaList[$index]->is_error = $criteria_error = 1; break;
								}
								
							}
						}
					}
				}

			//print_data($milestoneCriteriaList);
		}
		
		
		$data['milestone_payable_amount']= round($milestone_payable_amount, 2);
		$data['criteria_error']= $criteria_error;
		$data['criteria_html']= $criteria_html;
		echo json_encode($data); exit;
	}
	
	
	public function insertInvoiceLog($arr){
			if(!empty($arr)){
				$invoice_id = @$arr['invoice_id'];
				$action_type = @$arr['action_type'];
				$action_info = @$arr['action_info'];
				$oldDetail = $this->CommonMdl->getRow('tbl_project_invoice','*',array('invoice_id'=>$invoice_id));
				if(!empty($oldDetail)){
					$insertLog=array(
						'invoice_id' => $oldDetail->invoice_id,
						'project_id' => $oldDetail->project_id,
						'project_cost' => $oldDetail->project_cost,
						'total_net_amount' => $oldDetail->total_net_amount,
						'other_amount' => $oldDetail->other_amount,
						'taxes' => $oldDetail->taxes,
						'total_amount' => $oldDetail->total_amount,
						'invoice_date' => $oldDetail->invoice_date,
						'invoice_doc' => $oldDetail->invoice_doc,
						'invoice_desc' => $oldDetail->invoice_desc,
						'transaction_no' => $oldDetail->transaction_no,
						'release_date' => $oldDetail->release_date,
						'total_release_amount' => $oldDetail->total_release_amount,
						'total_release_tds_amount' => $oldDetail->total_release_tds_amount,
						'relese_penalty_amount' => $oldDetail->relese_penalty_amount,
						'pay_relese_remarks' => $oldDetail->pay_relese_remarks,
						'invoice_status' => $oldDetail->invoice_status,
						'withdrawn_reason' => $oldDetail->withdrawn_reason,
						'action_type' => $action_type,
						'action_info' => $action_info,
						'created_on' => date("Y-m-d H:i:s"),
						'created_by' => $this->session->userdata('cv_user_id')
						);
					$this->CommonMdl->insertRow($insertLog, 'tbl_project_invoice_log');
				}
			}
			return true;
	}
	
	public function submit_invoice(){
		//print_data($_POST);
		if (isset($_POST) && count($_POST) > 0 && !empty($_POST)) {
			$response = ['status' => 0, 'msg' => '', 'data' => '', 'key' => '', 'pid' => ''];
			$succesSaveMsg = "Invoice Saved Successfully";
			$succesUpdateMsg = "Invoice Submitted successfully";
			## ASSIGNING VARIABLES ##
			$cv_user_id = $this->session->userdata('cv_user_id');
			$edit_id = trim($_POST['edit_id']);
			$invoice_date = trim($_POST['invoice_date']);
			$project_id = trim($_POST['project_id']);
			$project_cost = trim($_POST['project_cost']);
			$total_net_amount = trim($_POST['total_net_amount']);
			//$other_amount = trim($_POST['other_amount']);
			$taxes = trim($_POST['taxes']);
			$total_amount = trim($_POST['total_amount']);
			$invoice_desc = trim($_POST['invoice_desc']);
			$invoice_doc = trim(@$_POST['invoice_doc']);
			$invoice_status = trim($_POST['invoice_status']);
			
			$fund_milestone_id_arr = @$_POST['fund_milestone_id'];
			$milestone_payable_amount_arr = @$_POST['milestone_payable_amount'];
			$net_amount_arr = @$_POST['net_amount'];
			$tax_amount_arr = @$_POST['tax_amount'];
			if(isset($_POST['project_stage_id']) && @$_POST['project_stage_id']!=''){ $project_stage_id = @$_POST['project_stage_id']; }else{ $project_stage_id = 0;}
			
			
			if($invoice_status==3){ $invoice_status=2; $succesSaveMsg = "Invoice Submitted successfully"; } // if case any approver user return to invoice
			if($invoice_date=='' || $project_id=='' || $project_cost=='' || $total_net_amount==''){
				//echo json_encode(array('status' => 'error', 'message' => 'Please enter all required paramerter')); exit;
			}
			if($invoice_status==1){ $succesSaveMsg = "Invoice Saved successfully"; $succesUpdateMsg = "Invoice Saved successfully"; }
			if($invoice_status==2){ $succesSaveMsg = "Invoice Submitted successfully"; $succesUpdateMsg = "Invoice Submitted successfully"; }
			
			if($edit_id!=''){
				$current_date = date("Y-m-d H:i:s");
				$updateVal=array(
					'project_id' => $project_id,
					'project_stage_id' => $project_stage_id,
					'invoice_date' => date('Y-m-d',strtotime($invoice_date)),
					'project_cost' => $project_cost,
					'total_net_amount' => $total_net_amount,
					'taxes' => $taxes,
					'total_amount' => $total_amount,
					'invoice_desc' => $invoice_desc,
					'invoice_doc' => $invoice_doc,
					'invoice_status' => $invoice_status,
					'updated_on' => $current_date,
					'updated_by' => $cv_user_id
					);
				$res = $this->CommonMdl->updateData($updateVal, array('invoice_id'=>$edit_id), 'tbl_project_invoice');
				if($res){
					if(!empty($fund_milestone_id_arr)){
						$this->CommonMdl->updateData(array('is_delete'=>1), array('invoice_id '=>$edit_id), 'tbl_project_invoice_paid_milestone');
						for ($i = 0; $i < count($fund_milestone_id_arr); $i++) {
							$invoicePaidMilestoneData = array(
								'invoice_id' => $edit_id,
								'project_id' => $project_id,
								'project_stage_id' => $project_stage_id,
								'fund_milestone_id' => $fund_milestone_id_arr[$i],
								'milestone_payable_amount' => $milestone_payable_amount_arr[$i],
								'net_amount' => $net_amount_arr[$i],
								'tax_amount' => $tax_amount_arr[$i],
								'created_on' => $current_date
								);
							$this->CommonMdl->insertRow($invoicePaidMilestoneData, 'tbl_project_invoice_paid_milestone');
						}
					}
					
					// for relevent document insert here
					if(!empty($_POST['selected_master_doc_id'])){
						$selected_master_doc_id = $_POST['selected_master_doc_id'];
						$master_doc_name = $_POST['master_doc_name'];
						$this->CommonMdl->updateData(array('is_delete'=>1), array('invoice_id '=>$edit_id), 'tbl_project_invoice_other_docs');
						for ($i = 0; $i < count($selected_master_doc_id); $i++) {
							$invoiceRelevantDocData = array(
								'invoice_id' => $edit_id,
								'master_doc_id' => $selected_master_doc_id[$i],
								'doc_name' => $master_doc_name[$i],
								'updated_on' => $current_date
								);
							$this->CommonMdl->insertRow($invoiceRelevantDocData, 'tbl_project_invoice_other_docs');
						}
					}
					if($invoice_status==2){
						// for mask user approval here---------------
						$this->CommonMdl->updateData(array('is_delete'=>1), array('invoice_id '=>$edit_id), 'tbl_project_invoice_approver');
						$maskApproverList =  $this->CommonMdl->getResult('tbl_user','user_id, agency_id',array('user_delete_status'=>'no','user_status'=>1, 'mask_user'=>1), array('col_name'=>'mask_user_order', 'order'=>'asc'));
						/*
						if(!empty($maskApproverList)){
							foreach($maskApproverList as $approverListVal){
								$res = $this->CommonMdl->getRow('tbl_user_project','*',array('project_id'=>$project_id, 'user_id'=>$approverListVal->user_id));
								if(!empty($res)){
									$insertApprover=array(
										'project_id' => $project_id,
										'approver_id' => $approverListVal->user_id,
										'invoice_id' => $edit_id,
										'is_mask_user' => 1,
										'approver_status' => 'pending'
										);
									$this->CommonMdl->insertRow($insertApprover, 'tbl_project_invoice_approver');
								}
							}
						}
						*/						
						
						$approverList =  $this->CommonMdl->getResult('tbl_project_fund_milestone_approver','approver_id, project_id',array('is_delete '=>0, 'project_id'=>$project_id,));
						if(!empty($approverList)){ $k=0;
							foreach($approverList as $approverListVal){ $k = $k+1;
								$pro_cost_allocated = $approverListVal->approver_id;
								$insertApprover=array(
									'project_id' => $approverListVal->project_id,
									'approver_id' => $approverListVal->approver_id,
									'invoice_id' => $edit_id,
									'approver_status' => 'pending'
									);
								$this->CommonMdl->insertRow($insertApprover, 'tbl_project_invoice_approver');
								// After approver then insert mask user approval here---------------
								if(!empty($maskApproverList) && $k==1){
									foreach($maskApproverList as $approverListVal){
										$res = $this->CommonMdl->getRow('tbl_user_project','*',array('project_id'=>$project_id, 'user_id'=>$approverListVal->user_id));
										if(!empty($res)){
											$insertApprover=array(
												'project_id' => $project_id,
												'approver_id' => $approverListVal->user_id,
												'invoice_id' => $edit_id,
												'is_mask_user' => 1,
												'approver_status' => 'pending'
												);
											$this->CommonMdl->insertRow($insertApprover, 'tbl_project_invoice_approver');
										}
									}
								}
							}
							
							/***  Invoice Rejection document update here  ***/
							if(!empty($_POST['rejection_id'])){
								$rejection_id_arr = $_POST['rejection_id'];
								$rejection_type_arr = $_POST['rejection_type'];
								$clarification_comment_arr = $_POST['clarification_comment'];
								$clarification_doc_name_arr = $_POST['clarification_doc_name'];
								if(count($rejection_id_arr)>0){
									for ($i = 0; $i < count($rejection_id_arr); $i++) {
										$rejectionData = array(
											'clarification_comment' => $clarification_comment_arr[$i],
											'clarification_doc' => $clarification_doc_name_arr[$i],
											'updated_on' => date("Y-m-d H:i:s"),
										);
										$this->CommonMdl->updateData($rejectionData, array('rejection_id'=>$rejection_id_arr[$i]), 'tbl_project_invoice_rejection');
									}
								}
							}							
							$nextApprover = $this->CommonMdl->getNextApprover($edit_id);
							$reference_id = 'IN'.date('dmy', strtotime(@$current_date)).'0'.($edit_id); 
							if(!empty($nextApprover)){
								$dataArr['notification_subject'] = 'Invoice Submitted';
								//$dataArr['notification_message'] = 'New Invoice is submitted for review';
								$link_url = base_url('ProjectInvoice/view_invoice/'.$edit_id);
								$dataArr['notification_message'] = 'has submitted Invoice with reference ID ('.$reference_id.') for your review & action. <br> <a href="'.$link_url.'" >Click here</a> to Approve or Reject the Invoice.';
								$dataArr['notification_url'] = $link_url;
								$dataArr['project_id'] = $project_id;
								$dataArr['invoice_id'] = $edit_id;
								$dataArr['from_id'] = $this->session->userdata('cv_user_id');
								$dataArr['to_id'] = $nextApprover->approver_id;
								$this->sentInvoiceNotification($dataArr); // Sent notification to next approver here---------------------
							}
						}
					}
					if(@$_POST['invoice_status']==2){ $action_type = 'submit'; }else if(@$_POST['invoice_status']==3){ $action_type = 're-submit'; } else{ $action_type = 'save'; }
					$this->insertInvoiceLog(array('invoice_id'=>$edit_id, 'action_type'=>$action_type, 'action_info'=>''));
					## Create recent activity here start--------
					$proDetails = $this->CommonMdl->getRow('tbl_project','project_title', array('project_id'=>$project_id));
					$action_type='update';
					$user_audit_log_data = array(
						'action_on' => 'Invoice',
						'action_type' => $action_type,
						'action' => 'You have '.$action_type.' invoice for project '.@$proDetails->project_title,
						'description' => 'You have '.$action_type.' invoice for project '.@$proDetails->project_title,
					);
					add_user_audit_log($user_audit_log_data);
					## Create recent activity here end--------
					$response['msg'] = $succesUpdateMsg;
					$response['edit_id'] = $edit_id;
					$response['status'] = 1;
					echo json_encode($response);
					exit;
				}else{
					echo json_encode(array('status' => 'error', 'msg' => 'Getting technical issue please try again !')); exit;
				}
			}else{
				$current_date = date("Y-m-d H:i:s");
				$insertData = array(
					'project_id' => $project_id,
					'project_stage_id' => $project_stage_id,
					'invoice_date' => date('Y-m-d',strtotime($invoice_date)),
					'project_cost' => $project_cost,
					'total_net_amount' => $total_net_amount,
					'taxes' => $taxes,
					'total_amount' => $total_amount,
					'invoice_desc' => $invoice_desc,
					'invoice_doc' => $invoice_doc,
					'invoice_status' => $invoice_status,
					'created_on' => $current_date,
					'created_by' => $cv_user_id,
					'updated_on' => $current_date,
					'updated_by' => $cv_user_id
				);
				$insert_id = $this->CommonMdl->insertRow($insertData, 'tbl_project_invoice');
				if($insert_id){
					if(!empty($fund_milestone_id_arr)){
						for ($i = 0; $i < count($fund_milestone_id_arr); $i++) {
							$invoicePaidMilestoneData = array(
								'invoice_id' => $insert_id,
								'project_id' => $project_id,
								'project_stage_id' => $project_stage_id,
								'fund_milestone_id' => $fund_milestone_id_arr[$i],
								'milestone_payable_amount' => $milestone_payable_amount_arr[$i],
								'net_amount' => $net_amount_arr[$i],
								'tax_amount' => $tax_amount_arr[$i],
								'created_on' => $current_date
								);
							$this->CommonMdl->insertRow($invoicePaidMilestoneData, 'tbl_project_invoice_paid_milestone');
						}
					}
					// for relevent document insert here
					if(!empty($_POST['selected_master_doc_id'])){
						$selected_master_doc_id = $_POST['selected_master_doc_id'];
						$master_doc_name = $_POST['master_doc_name'];
						for ($i = 0; $i < count($selected_master_doc_id); $i++) {
							$invoiceRelevantDocData = array(
								'invoice_id' => $insert_id,
								'master_doc_id' => $selected_master_doc_id[$i],
								'doc_name' => $master_doc_name[$i],
								'updated_on' => $current_date
								);
							$this->CommonMdl->insertRow($invoiceRelevantDocData, 'tbl_project_invoice_other_docs');
						}
					}
					if($invoice_status==2){
						$maskApproverList =  $this->CommonMdl->getResult('tbl_user','user_id, agency_id',array('user_delete_status'=>'no','user_status'=>1, 'mask_user'=>1), array('col_name'=>'mask_user_order', 'order'=>'asc'));
						/*
						if(!empty($maskApproverList)){
							foreach($maskApproverList as $approverListVal){
								$res = $this->CommonMdl->getRow('tbl_user_project','*',array('project_id'=>$project_id, 'user_id'=>$approverListVal->user_id));
								if(!empty($res)){
									$insertApprover=array(
										'project_id' => $project_id,
										'approver_id' => $approverListVal->user_id,
										'invoice_id' => $insert_id,
										'is_mask_user' => 1,
										'approver_status' => 'pending'
										);
									$this->CommonMdl->insertRow($insertApprover, 'tbl_project_invoice_approver');
								}
							}
						}
						*/
					
						$approverList =  $this->CommonMdl->getResult('tbl_project_fund_milestone_approver','approver_id, project_id',array('is_delete '=>0, 'project_id'=>$project_id,));
						if(!empty($approverList)){ $k=0;
							foreach($approverList as $approverListVal){ $k = $k+1;
								$pro_cost_allocated = $approverListVal->approver_id;
								$insertApprover=array(
									'project_id' => $approverListVal->project_id,
									'approver_id' => $approverListVal->approver_id,
									'invoice_id' => $insert_id,
									'approver_status' => 'pending'
									);
								$this->CommonMdl->insertRow($insertApprover, 'tbl_project_invoice_approver');
								// After approver then insert mask user approval here---------------
								if(!empty($maskApproverList) && $k==1){
									foreach($maskApproverList as $approverListVal){
										$res = $this->CommonMdl->getRow('tbl_user_project','*',array('project_id'=>$project_id, 'user_id'=>$approverListVal->user_id));
										if(!empty($res)){
											$insertApprover=array(
												'project_id' => $project_id,
												'approver_id' => $approverListVal->user_id,
												'invoice_id' => $insert_id,
												'is_mask_user' => 1,
												'approver_status' => 'pending'
												);
											$this->CommonMdl->insertRow($insertApprover, 'tbl_project_invoice_approver');
										}
									}
								}
							}
						}
						$nextApprover = $this->CommonMdl->getNextApprover($insert_id);
						$reference_id = 'IN'.date('dmy', strtotime(@$current_date)).'0'.($insert_id); 
						if(!empty($nextApprover)){
							$dataArr['notification_subject'] = 'Invoice Submitted';
							//$dataArr['notification_message'] = 'New Invoice is submitted for review';
							$link_url = base_url('ProjectInvoice/view_invoice/'.$insert_id);
							$dataArr['notification_message'] = 'Invoice with reference ID ('.$reference_id.') has been submitted for review & action. <br> <a href="'.$link_url.'" >Click here</a> to Approve or Reject the Invoice.';
							$dataArr['notification_url'] = $link_url;
							$dataArr['project_id'] = $project_id;
							$dataArr['invoice_id'] = $insert_id;
							$dataArr['from_id'] = $this->session->userdata('cv_user_id');
							$dataArr['to_id'] = $nextApprover->approver_id;
							$this->sentInvoiceNotification($dataArr); // Sent notification to next approver here---------------------
						}
					}
					if($invoice_status==2){ $action_type = 'submit'; }else{ $action_type = 'save'; }
					$this->insertInvoiceLog(array('invoice_id'=>$insert_id, 'action_type'=>$action_type, 'action_info'=>''));
					
					## Create recent activity here start--------
					$proDetails = $this->CommonMdl->getRow('tbl_project','project_title', array('project_id'=>$project_id));
					$action_type='create';
					$user_audit_log_data = array(
						'action_on' => 'Invoice',
						'action_type' => $action_type,
						'action' => 'You have '.$action_type.' invoice for project '.@$proDetails->project_title,
						'description' => 'You have '.$action_type.' invoice for project '.@$proDetails->project_title,
					);
					add_user_audit_log($user_audit_log_data);
					## Create recent activity here end--------
					
					$response['msg'] = $succesSaveMsg;
					$response['status'] = 1;
					echo json_encode($response);
					exit;
				}	
				
			}

		} else {
			echo json_encode(array('status' => 'error', 'msg' => 'Invalid request !')); exit;
		}
	}
	
	public function uploadInvoiceDoc()
	{
		$document_type = $_POST['document_type'];
		$html = "";
		$sewerageImageDataToADD = array();
		$total_sewerageImageFiles = count($_FILES['file']['name']);
		for ($i = 0; $i < $total_sewerageImageFiles; $i++) {
			if (!empty($_FILES['file']['name'][$i])) {
				$_FILES['file1']['name'] = $_FILES['file']['name'][$i];
				$_FILES['file1']['type'] = $_FILES['file']['type'][$i];
				$_FILES['file1']['tmp_name'] = $_FILES['file']['tmp_name'][$i];
				$_FILES['file1']['error'] = $_FILES['file']['error'][$i];
				$_FILES['file1']['size'] = $_FILES['file']['size'][$i];
				$config['upload_path'] = 'uploads/invoice_doc/';
				$uploadedFiles = uploadFile('file1', $config);
				if ($uploadedFiles['status'] == 1) {
					$sewerageImageFiles_detail['project_image_name'] = $uploadedFiles['data'];
					$img = base_url() . $uploadedFiles['data'];
					$html .= '<input type="hidden" value="' . $uploadedFiles['data'] . '" id="invoice_doc" name="invoice_doc"><a href="' . $img . '"><i class="fa fa-download"></i> Download </a>';
				}
			}
		}
		$html .= '';
		echo $html;
	}
	
	
	public function uploadRejectionDoc()
	{
		$document_type = $_POST['document_type'];
		$html = "";
		$sewerageImageDataToADD = array();
		$total_sewerageImageFiles = count($_FILES['file']['name']);
		for ($i = 0; $i < $total_sewerageImageFiles; $i++) {
			if (!empty($_FILES['file']['name'][$i])) {
				$_FILES['file1']['name'] = $_FILES['file']['name'][$i];
				$_FILES['file1']['type'] = $_FILES['file']['type'][$i];
				$_FILES['file1']['tmp_name'] = $_FILES['file']['tmp_name'][$i];
				$_FILES['file1']['error'] = $_FILES['file']['error'][$i];
				$_FILES['file1']['size'] = $_FILES['file']['size'][$i];
				$config['upload_path'] = 'uploads/invoice_doc/';
				$uploadedFiles = uploadFile('file1', $config);
				if ($uploadedFiles['status'] == 1) {
					$sewerageImageFiles_detail['project_image_name'] = $uploadedFiles['data'];
					$img = base_url() . $uploadedFiles['data'];
					$html .= '<input type="hidden" value="' . $uploadedFiles['data'] . '" id="clarification_doc_name" name="clarification_doc_name[]"><a href="' . $img . '"><i class="fa fa-download"></i> Download </a>';
				}
			}
		}
		$html .= '';
		echo $html;
	}
	
	public function withdraw_invoice(){
		//print_data($_POST);
		if (isset($_POST) && count($_POST) > 0 && !empty($_POST)) {
			$response = ['status' => 0, 'msg' => '', 'data' => '', 'key' => '', 'pid' => ''];
			$succesUpdateMsg = "Updated successfully.";
			## ASSIGNING VARIABLES ##
			$cv_user_id = $this->session->userdata('cv_user_id');
			$edit_id = trim($_POST['withdraw_invoice_id']);
			$withdrawn_reason = $_POST['withdrawn_reason'];

			if($withdrawn_reason==''){
				echo json_encode(array('status' => 'error', 'message' => 'Please enter any reason')); exit;
			}
			if($edit_id!=''){
				$updateVal=array(
					'invoice_status' => 3,
					'withdrawn_reason' => $withdrawn_reason,
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $cv_user_id
					);
				$res = $this->CommonMdl->updateData($updateVal, array('invoice_id'=>$edit_id), 'tbl_project_invoice');
				if($res){
					$this->insertInvoiceLog(array('invoice_id'=>$edit_id, 'action_type'=>'withdrawn', 'action_info'=>$withdrawn_reason));
					$response['msg'] = $succesUpdateMsg;
					$response['edit_id'] = $edit_id;
					$response['status'] = 1;
					echo json_encode($response);
					exit;
				}else{
					echo json_encode(array('status' => 'error', 'msg' => 'Getting technical issue please try again !')); exit;
				}
			}
		} else {
			echo json_encode(array('status' => 'error', 'msg' => 'Invalid request !')); exit;
		}
		
	}
	
	public function approveInvoice(){
		//print_data($_POST);
		if (isset($_POST) && count($_POST) > 0 && !empty($_POST)) {
			$response = ['status' => 0, 'msg' => '', 'data' => '', 'key' => '', 'pid' => ''];
			$succesUpdateMsg = "Invoice approved successfully.";
			## ASSIGNING VARIABLES ##
			$cv_user_id = $this->session->userdata('cv_user_id');
			$edit_id = $invoice_id = trim($_POST['invoice_id']);
			$user_id = $_POST['cv_user_id'];
			$approver_comments = @$_POST['approver_comments'];
			if($edit_id!=''){
				
				$approverCount = $this->CommonMdl->fetchNumRows('tbl_project_invoice_approver', array('invoice_id'=>0, 'is_mask_user'=>0, 'invoice_id !='=>'pending', 'invoice_id'=>$invoice_id));
				$updateVal=array(
					'approver_status' => 'approved',
					'approver_comments' => $approver_comments,
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $cv_user_id
					);
				$res = $this->CommonMdl->updateData($updateVal, array('invoice_id'=>$edit_id,'approver_id'=>$user_id), 'tbl_project_invoice_approver');
				if($res){
					$userDetails = $this->CommonMdl->getRow('tbl_user','mask_user', array('user_id'=>$this->session->userdata('cv_user_id')));
					$invoiceDetails = $this->CommonMdl->getRow('tbl_project_invoice','project_id, invoice_id, created_by', array('invoice_id'=>$invoice_id));
					$nextApprover = $this->CommonMdl->getNextApprover($invoice_id);
					$reference_id = 'IN'.date('dmy', strtotime(@$invoiceDetails->created_on)).'0'.($invoice_id); 
					// Logic for send notification for -----------
					if($approverCount>0 && @$userDetails->mask_user != 1){
						$dataArr['notification_subject'] = 'Invoice Approved';
						//$dataArr['notification_message'] = 'Invoice approved by Approver '.$approverCount;
						$link_url = base_url('ProjectInvoice/view_only_invoice/'.$invoiceDetails->invoice_id);
						$dataArr['notification_message'] = 'Invoice with reference ID ('.$reference_id.') has been approved. <br> <a href="'.$link_url.'" >Click here</a> to view invoice .';
						$dataArr['notification_url'] = $link_url;
						$dataArr['project_id'] = $invoiceDetails->project_id;
						$dataArr['invoice_id'] = $invoiceDetails->invoice_id;
						$dataArr['from_id'] = $this->session->userdata('cv_user_id');
						$dataArr['to_id'] = $invoiceDetails->created_by;
						$this->sentInvoiceNotification($dataArr); // Sent notification to invoice submiter here---------------------
					}
					
					if(!empty($nextApprover)){
						$dataArr['notification_subject'] = 'Invoice Submitted';
						//$dataArr['notification_message'] = 'New Invoice is submitted for review';
						$link_url = base_url('ProjectInvoice/view_invoice/'.$invoiceDetails->invoice_id);
						$dataArr['notification_message'] = 'has submitted Invoice with reference ID ('.$reference_id.') for your review & action. <br> <a href="'.$link_url.'" >Click here</a> to Approve or Reject the Invoice.';	
						$dataArr['notification_url'] = $link_url;
						$dataArr['project_id'] = $invoiceDetails->project_id;
						$dataArr['invoice_id'] = $invoiceDetails->invoice_id;
						
						if(@$userDetails->mask_user == 1){	
							$dataArr['from_id'] = $invoiceDetails->created_by;
						}else{
							$dataArr['from_id'] = $this->session->userdata('cv_user_id');
						}
						$dataArr['to_id'] = $nextApprover->approver_id;
						$this->sentInvoiceNotification($dataArr); // Sent notification to next approver here---------------------
					}
					$invoiceStatus = $this->CommonMdl->checkInvoiceStatus($edit_id);
					if($invoiceStatus=='approved'){
						$this->CommonMdl->updateData(array('invoice_status' =>5), array('invoice_id'=>$edit_id), 'tbl_project_invoice');
						$financeUser = $this->CommonMdl->getRow('tbl_project','finance_contact_user_id',array('project_id'=>$invoiceDetails->project_id));
						if(!empty($financeUser) && ($financeUser->finance_contact_user_id !='')){
							$dataArr['notification_subject'] = ' Invoice Pending Release';
							//$dataArr['notification_message'] = 'New Invoice is submitted for payment release';
							$link_url = base_url('ProjectInvoice/view_invoice/'.$invoiceDetails->invoice_id);
							$dataArr['notification_message'] = 'Invoice with reference ID ('.$reference_id.') has been submitted for review & action. <br> <a href="'.$link_url.'" >Click here</a> to release payment.';
							$dataArr['notification_url'] = $link_url;
							$dataArr['project_id'] = $invoiceDetails->project_id;
							$dataArr['invoice_id'] = $invoiceDetails->invoice_id;
							$dataArr['from_id'] = $this->session->userdata('cv_user_id');
							$dataArr['to_id'] = $financeUser->finance_contact_user_id;
							$this->sentInvoiceNotification($dataArr); // Sent notification to finance person here---------------------
						}
					}
					$this->insertInvoiceLog(array('invoice_id'=>$invoice_id, 'action_type'=>'approve', 'action_info'=>$approver_comments));
					$response['msg'] = $succesUpdateMsg;
					$response['edit_id'] = $edit_id;
					$response['status'] = 1;
					echo json_encode($response);
					exit;
				}else{
					echo json_encode(array('status' => 'error', 'msg' => 'Getting technical issue please try again !')); exit;
				}
			}
		} else {
			echo json_encode(array('status' => 'error', 'msg' => 'Invalid request !')); exit;
		}
		
	}
	
	public function returnInvoice(){
		//print_data($_POST);
		if (isset($_POST) && count($_POST) > 0 && !empty($_POST)) {
			$response = ['status' => 0, 'msg' => '', 'data' => '', 'key' => '', 'pid' => ''];
			$succesUpdateMsg = "Invoice approved successfully.";
			## ASSIGNING VARIABLES ##
			$cv_user_id = $this->session->userdata('cv_user_id');
			$invoice_id = trim($_POST['invoice_id']);
			$project_id = trim($_POST['project_id']);
			$approver_comments = @$_POST['approver_comments'];
			$return_type_arr = $_POST['return_type'];
			$return_description_arr = $_POST['return_description'];
			if (($invoice_id!='') && (count($return_type_arr) > 0)) {
				$updateVal=array(
					'approver_status' => 'rejected',
					'approver_comments' => $approver_comments,
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $cv_user_id
					);
				$updateInvoiceVal=array(
					'invoice_status' => '4', // return to user
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $cv_user_id
					);
				$res = $this->CommonMdl->updateData($updateInvoiceVal, array('invoice_id'=>$invoice_id), 'tbl_project_invoice');
				$res = $this->CommonMdl->updateData($updateVal, array('invoice_id'=>$invoice_id,'approver_id'=>$cv_user_id), 'tbl_project_invoice_approver');
				if($res){
					$reject_reason = '';
					$rejectionArr=array();
					//$this->CommonMdl->updateData(array('is_delete'=>1), array('project_id '=>$project_id), 'tbl_project_fund_milestone');
					for ($i = 0; $i < count($return_type_arr); $i++) {
						$reject_reason .= $return_description_arr[$i]. ' ';
						$rejectionData = array(
							'project_id' => $project_id,
							'invoice_id' => $invoice_id,
							'rejection_type' => $return_type_arr[$i],
							'rejection_comment' => $return_description_arr[$i],
							'created_on' => date("Y-m-d H:i:s"),
							'updated_on' => date("Y-m-d H:i:s"),
							'approver_id' => $cv_user_id,
						);
						
						$in_id = $this->CommonMdl->insertRow($rejectionData, 'tbl_project_invoice_rejection');
						array_push($rejectionArr,$in_id);
					}
					
					## sent notificaton here to ----------------
					$invoiceDetails = $this->CommonMdl->getRow('tbl_project_invoice','project_id, invoice_id, created_by', array('invoice_id'=>$invoice_id));
					$reference_id = 'IN'.date('dmy', strtotime(@$invoiceDetails->created_on)).'0'.($invoice_id); 
					$dataArr['notification_subject'] = 'Additional information requested ';
					//$dataArr['notification_message'] = 'Invoice hasbeen return to user';
					$link_url = base_url('ProjectInvoice/manage_invoice/'.$invoiceDetails->invoice_id);
					$dataArr['notification_message'] = 'Invoice with reference ID ('.$reference_id.') has been sent back with comments. <br> <a href="'.$link_url.'" >Click here</a> to take action on the invoice.';
					$dataArr['reject_reason'] = $reject_reason;
					$dataArr['notification_other'] = $reject_reason;
					$dataArr['notification_url'] = $link_url;
					$dataArr['project_id'] = $invoiceDetails->project_id;
					$dataArr['invoice_id'] = $invoiceDetails->invoice_id;
					$dataArr['from_id'] = $this->session->userdata('cv_user_id');
					$dataArr['to_id'] = $invoiceDetails->created_by;
					$this->sentInvoiceNotification($dataArr); // Sent notification to invoice submitter here---------------------
					
					if(!empty($rejectionArr)){ $action_info = implode("#",$rejectionArr); }else{ $action_info = ''; }
					$this->insertInvoiceLog(array('invoice_id'=>$invoice_id, 'action_type'=>'return', 'action_info'=>$action_info));	
					$response['invoice_id'] = $invoice_id;
					$response['status'] = 1;
					echo json_encode($response);
					exit;
				}	
			}else{
				echo json_encode(array('status' => 'error', 'msg' => 'Invalid request !')); exit;
			}
			
		} else {
			echo json_encode(array('status' => 'error', 'msg' => 'Invalid request !')); exit;
		}
		
	}

	public function uploadDonarAgencyDoc()
	{
		$document_type = $_POST['document_type'];
		$html = "";
		$sewerageImageDataToADD = array();
		$total_sewerageImageFiles = count($_FILES['file']['name']);
		for ($i = 0; $i < $total_sewerageImageFiles; $i++) {
			if (!empty($_FILES['file']['name'][$i])) {
				$_FILES['file1']['name'] = $_FILES['file']['name'][$i];
				$_FILES['file1']['type'] = $_FILES['file']['type'][$i];
				$_FILES['file1']['tmp_name'] = $_FILES['file']['tmp_name'][$i];
				$_FILES['file1']['error'] = $_FILES['file']['error'][$i];
				$_FILES['file1']['size'] = $_FILES['file']['size'][$i];
				//$config['upload_path'] = '/uploads/monitering/';
				$config['upload_path'] = 'uploads/invoice_doc/';
				$uploadedFiles = uploadFile('file1', $config);
				if ($uploadedFiles['status'] == 1) {
					$sewerageImageFiles_detail['project_image_name'] = $uploadedFiles['data'];
					$img = base_url() . $uploadedFiles['data'];
					if ($document_type == 'pdf' || $document_type == 'PDF') {
						$html .= '<li class="doc_li_cls"><a href="' . $img . '" target="_blank"><i class="fa fa-file-pdf-o" aria-hidden="true"></i>doc</a><i class="fa fa-times" aria-hidden="true" id="pay_release_doc_remove"></i><input type="hidden" id="pay_release_donar_agency_document" name="pay_release_donar_agency_document[]" value="' . $uploadedFiles['data'] . '" ></li>';
					} else {
						$html .= '<li class="doc_li_cls"><a href="' . $img . '" target="_blank"><i class="fa fa-file-word mr-3" aria-hidden="true"></i>doc</a><i class="fa fa-times" aria-hidden="true" id="pay_release_doc_remove"></i><input type="hidden" id="pay_release_donar_agency_document" name="pay_release_donar_agency_document[]" value="' . $uploadedFiles['data'] . '" ></li>';
					}
				}
			}
		}
		$html .= '';
		echo $html;
	}
	
	public function submit_payment_release(){
		//print_data($_POST);
		if (isset($_POST) && count($_POST) > 0 && !empty($_POST)) {
			$response = ['status' => 0, 'msg' => '', 'data' => '', 'key' => '', 'pid' => ''];
			$succesSaveMsg = "Save successfully.";
			$succesUpdateMsg = "Updated successfully.";
			## ASSIGNING VARIABLES ##
			$cv_user_id= $this->session->userdata('cv_user_id');
			$transaction_no = trim($_POST['transaction_no']);
			$invoice_edit_id = trim($_POST['invoice_edit_id']);
			$release_date = trim($_POST['release_date']);
			$total_release_amount = trim($_POST['total_release_amount']);
			$total_release_tds_amount = trim($_POST['total_release_tds_amount']);
			$relese_penalty_amount = trim($_POST['relese_penalty_amount']);
			$pay_relese_remarks = trim($_POST['pay_relese_remarks']);
			
			$pay_release_donar_agency_id_arr = $_POST['pay_release_donar_agency_id'];
			$pay_release_donar_agency_amount_arr = $_POST['pay_release_donar_agency_amount'];
			$pay_relese_tds_amount_arr = $_POST['pay_relese_tds_amount'];
			$pay_release_donar_agency_document_arr = @$_POST['pay_release_donar_agency_document'];
	
			if($invoice_edit_id){
				$updateVal=array(
					'invoice_status' => 6, // Payment Released
					'transaction_no' => $transaction_no,
					'release_date' => date('Y-m-d', strtotime($release_date)),
					'total_release_amount' => $total_release_amount,
					'total_release_tds_amount' => $total_release_tds_amount,
					'relese_penalty_amount' => $relese_penalty_amount,
					'pay_relese_remarks' => $pay_relese_remarks,
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $cv_user_id
					);
					$res = $this->CommonMdl->updateData($updateVal, array('invoice_id'=>$invoice_edit_id), 'tbl_project_invoice');
					if($res){
						$invoiceDetails = $this->CommonMdl->getRow('tbl_project_invoice','project_id, invoice_id, created_by, created_on', array('invoice_id'=>$invoice_edit_id));
						
						if (count($pay_release_donar_agency_id_arr) > 0) {
							$this->db->query("UPDATE tbl_project_invoice_donar_agency_payment_release set is_delete=1 WHERE invoice_id = $invoice_edit_id");
							for ($i = 0; $i < count($pay_release_donar_agency_id_arr); $i++) {
								$milestoneData = array(
									'invoice_id' => $invoice_edit_id,
									'project_id' => $invoiceDetails->project_id,
									'agency_id' => $pay_release_donar_agency_id_arr[$i],
									'release_amount' => $pay_release_donar_agency_amount_arr[$i],
									'release_tds_amount' => $pay_relese_tds_amount_arr[$i],
									'created_on' => date("Y-m-d H:i:s"),
									'created_by' => $cv_user_id,
								);
								$fund_milestone_id = $this->CommonMdl->insertRow($milestoneData, 'tbl_project_invoice_donar_agency_payment_release');
							}
						}
						
						if(is_array($pay_release_donar_agency_document_arr)){
							if (count($pay_release_donar_agency_document_arr) > 0) {
								$this->db->query("UPDATE tbl_project_invoice_relese_docs set is_delete=1 WHERE invoice_id = $invoice_edit_id");
								for ($i = 0; $i < count($pay_release_donar_agency_document_arr); $i++) {
									$milestoneData = array(
										'invoice_id' => $invoice_edit_id,
										'doc_name' => $pay_release_donar_agency_document_arr[$i],
										'created_on' => date("Y-m-d H:i:s"),
										'created_by' => $cv_user_id,
									);
									$release_doc_id = $this->CommonMdl->insertRow($milestoneData, 'tbl_project_invoice_relese_docs');
								}
							}
						}
						
						## sent notificaton here to ----------------
						$reference_id = 'IN'.date('dmy', strtotime(@$invoiceDetails->created_on)).'0'.($invoice_edit_id); 
						$dataArr['notification_subject'] = 'Payment Released';
						$link_url = base_url('ProjectInvoice/view_only_invoice/'.$invoiceDetails->invoice_id);
						$dataArr['notification_message'] = 'Payment released against Invoice ID ('.$reference_id.')<br> <a href="'.$link_url.'" >Click here</a> to view invoice.';
						$dataArr['notification_url'] = $link_url;
						$dataArr['project_id'] = $invoiceDetails->project_id;
						$dataArr['invoice_id'] = $invoiceDetails->invoice_id;
						$dataArr['from_id'] = $this->session->userdata('cv_user_id');
						$dataArr['to_id'] = $invoiceDetails->created_by;
						$this->sentInvoiceNotification($dataArr); // Sent notification to invoice submitter here---------------------
						$this->insertInvoiceLog(array('invoice_id'=>$invoice_edit_id, 'action_type'=>'payment released', 'action_info'=>$pay_relese_remarks));
						
						$response['invoice_edit_id'] = $invoice_edit_id;
						$response['status'] = 1;
						echo json_encode($response);
						exit;
					}else{
						echo json_encode(array('status' => 'error', 'message' => 'Getting technical issue please try again !')); exit;
					}
			}else{
				echo json_encode(array('status' => 'error', 'message' => 'Required parameter is mission !')); exit;
			}
			
		} else {
			echo json_encode(array('status' => 'error', 'message' => 'Invalid request !')); exit;
		}
	}
	
	public function sentInvoiceNotification($dataArr){
		if(!empty($dataArr)){
			if(isset($dataArr['notification_subject'])){ $notification_subject = $dataArr['notification_subject']; }else{ $notification_subject='';}
			if(isset($dataArr['notification_message'])){ $notification_message = $dataArr['notification_message']; }else{ $notification_message='';}
			if(isset($dataArr['reject_reason'])){ $reject_reason = $dataArr['reject_reason']; }else{ $reject_reason='';}
			if(isset($dataArr['notification_url'])){ $notification_url = $dataArr['notification_url']; }else{ $notification_url='';}
			if(isset($dataArr['project_id'])){ $project_id = $dataArr['project_id']; }else{ $project_id=0;}
			if(isset($dataArr['invoice_id'])){ $invoice_id = $dataArr['invoice_id']; }else{ $invoice_id=0;}
			if(isset($dataArr['from_id'])){ $from_id = $dataArr['from_id']; }else{ $from_id=0;}
			if(isset($dataArr['to_id'])){ $to_id = $dataArr['to_id']; }else{ $to_id=0;}
			$notificationData = array(
				'notification_subject' => $notification_subject,
				'notification_message' => $notification_message,
				'reject_reason' => $reject_reason,
				'notification_url' => $notification_url,
				'project_id' => $project_id,
				'other_module_id' => $invoice_id,
				'notification_for' => 'invoice',
				'created_on' => date("Y-m-d H:i:s"),
				'created_by' => $from_id
			);
			$notification_id = $this->CommonMdl->insertRow($notificationData,'tbl_notification');
			if($notification_id){
				$user_notify_data = array(
					'user_id' => $to_id,
					'notification_id' => $notification_id,
					'read_status' => 0 );
				$this->CommonMdl->insertRow($user_notify_data,'tbl_notification_recipient'); 
			}
			return true;
		}
	}
	
	
	public function uploadMasterRelevantDoc()
	{
		$document_type = $_POST['upload_master_doc'];
		$master_doc_id = $_POST['master_doc_id'];
		$html = "";
		$sewerageImageDataToADD = array();
		$total_sewerageImageFiles = count($_FILES['file']['name']);
		for ($i = 0; $i < $total_sewerageImageFiles; $i++) {
			if (!empty($_FILES['file']['name'][$i])) {
				$_FILES['file1']['name'] = $_FILES['file']['name'][$i];
				$_FILES['file1']['type'] = $_FILES['file']['type'][$i];
				$_FILES['file1']['tmp_name'] = $_FILES['file']['tmp_name'][$i];
				$_FILES['file1']['error'] = $_FILES['file']['error'][$i];
				$_FILES['file1']['size'] = $_FILES['file']['size'][$i];
				$config['upload_path'] = 'uploads/invoice_doc/';
				$uploadedFiles = uploadFile('file1', $config);
				if ($uploadedFiles['status'] == 1) {
					$sewerageImageFiles_detail['project_image_name'] = $uploadedFiles['data'];
					$img = base_url() . $uploadedFiles['data'];
					/*
					if ($document_type == 'pdf' || $document_type == 'PDF') {
						$html .= '<div class="relative "><div class="boxs_doc"><a href="' . $img . '" target="_balnk"><i class="fa fa-file-pdf-o" aria-hidden="true"></i></a><input type="hidden" value="' . $uploadedFiles['data'] . '" id="tender_document" name="tender_document[]"><i class="fa fa-close close_crosssa" data-tenderDocId="0" id="removeTenderDoc" style="display: block;"></i></div></div>';
					} else if ($document_type == 'docx' || $document_type == 'doc' || $document_type == 'dox' || $document_type == 'docs' || $document_type == 'DOX' || $document_type == 'DOCS') {
						$html .= '<div class="relative "><div class="boxs_doc"><a href="' . $img . '" ><i class="fa fa-file-word-o" aria-hidden="true"></i></a><input type="hidden" value="' . $uploadedFiles['data'] . '" id="tender_document" name="tender_document[]"><i class="fa fa-close close_crosssa" data-tenderDocId="0" id="removeTenderDoc" style="display: block;"></i></div></div>';
					}
					*/
					$html .='<div class=" mb-1 dummy_images"><div class="relative "><div class="boxs1"><li class="box_styles relative"><input type="hidden" name="selected_master_doc_id[]" value="' . $master_doc_id .'" ><input type="hidden" name="master_doc_name[]" value="' . $uploadedFiles['data'] . '" ><a href="' . $img . '" target="_balnk"><i class="fa fa-file-pdf-o" aria-hidden="true"></i></a><i class="fa fa-close close_crosssa" id="removeRelevantDoc" data-uniqueDocId="0" style="display: block;"></i></li></div></div></div>';
				}
			}
		}
		$html .= '';
		echo $html;
	}
	
	public function invoice_management_approver(){
		$this->load->view('masters/InvoiceManagement_Approver');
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
	}

}
