<?php

defined('BASEPATH') oR exit('Not direct script access allowed');



class ProjectFund extends MY_Controller{

	public function __construct(){
		parent:: __Construct();
		if(!$this->session->userdata('cv_user_id')){
			redirect('login');
		}
		isUserLoggedIn();
	}


	public function milestone(){
		$projects =  $this->CommonMdl->getResult('tbl_project',$clms='*',array('project_type'=>'cv', 'project_status'=>1),array('col_name'=>'project_id','order'=>'desc'));
		$data['projects'] = [];
		foreach ($projects as $key => $project) {
			$this->load->model('CustomMdl');
			$sql = "SELECT MIN(task_start_date) as startPD, MAX(task_end_date) as endPD FROM tbl_project_task WHERE project_task_parent_id=0 AND task_delete_status='no' AND project_id=".$project->project_id;
			$projectDats = $this->CustomMdl->rawQuery($sql);

			if($projectDats[0]['startPD']=="" || $projectDats[0]['endPD']==""){
				
				$project->project_start_date = 'NA';
				$project->project_completion_date = 'NA';
			}else{
				$project->project_start_date = $projectDats[0]['startPD'];
				$project->project_completion_date = $projectDats[0]['endPD'];
				//$daysDiffWithEndDate = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
			}
			array_push($data['projects'], $project);
		}
		//print_data($data['projects']);
		$this->load->view('masters/ProjectMilestoneView', $data);
	}
	
	public function manage_milestone(){
		$project_id = decrypt($this->uri->segment(3));
		//$project_id = $this->uri->segment(3);
		unset($_SESSION['selected_tasks_activitys_ids']);
		$this->load->model('CustomMdl');
		//$userList = $this->CommonMdl->getResult('tbl_user','user_id, user_full_name',array('user_status'=>1,'user_type'=>'cv', 'agency_role_id'=>3));
		$data=array();
			// $govAgencyUsersql = "SELECT tbl_user.user_id, tbl_user.user_full_name
				// FROM `tbl_user`
				// JOIN tbl_agency on tbl_agency.agency_id=tbl_user.agency_id
				// WHERE tbl_user.user_status=1 AND tbl_user.user_type='cv' AND tbl_agency.agency_role_id=3";
			$govAgencyUsersql = "SELECT tbl_user.user_id, tbl_user.user_full_name
				FROM `tbl_user`
				JOIN tbl_user_privilege on tbl_user_privilege.user_id =tbl_user.user_id
				JOIN tbl_user_project on tbl_user_project.user_id =tbl_user.user_id
				WHERE tbl_user.user_status=1 AND tbl_user.user_type='cv' AND tbl_user.mask_user=0 AND tbl_user_privilege.approve_reject_invoice=1 AND tbl_user_project.project_id=$project_id";
		$userList = $this->CustomMdl->rawQueryObject($govAgencyUsersql);
		$projectDetails = $this->CommonMdl->getRow('tbl_project','*',array('project_id'=>$project_id));
		if(!empty($projectDetails)){
			
			$sql = "SELECT MIN(task_start_date) as startPD, MAX(task_end_date) as endPD FROM tbl_project_task WHERE project_task_parent_id=0 AND task_delete_status='no' AND project_id=".$projectDetails->project_id;
			$projectDats = $this->CustomMdl->rawQuery($sql);
			if($projectDats[0]['startPD']=="" || $projectDats[0]['endPD']==""){
				$projectDetails->project_start_date = 'NA';
				$projectDetails->project_completion_date = 'NA';
			}else{
				$projectDetails->project_start_date = $projectDats[0]['startPD'];
				$projectDetails->project_completion_date = $projectDats[0]['endPD'];
				$projectDetails->project_timeline_days = getDaysBetween2Dates($projectDats[0]['startPD'], $projectDats[0]['endPD']);
			}
		}
		
		$approverList = $this->CommonMdl->getResult('tbl_project_fund_milestone_approver','*',array('is_delete'=>0,'project_id'=>$project_id));
		$milestoneList = $this->CommonMdl->getResult('tbl_project_fund_milestone','*',array('is_delete'=>0,'project_id'=>$project_id));
		//echo $this->db->last_query();
		//print_data($milestoneList);
		$data['projectDetails']=$projectDetails;
		$data['userList']=$userList;
		$data['approverList']=$approverList;
		$data['milestoneList']=$milestoneList;
		
		$this->load->view('masters/ManageMilestoneView', $data);	
	}
	
	public function payment_frequency_tbl()
	{
		
		
		$html = "";
		$total_month=0;
		$payment_frequency = trim($_POST['payment_frequency']);
		$project_timeline_days = (float)trim($_POST['project_timeline_days']);
		if($project_timeline_days>0){
			$total_month=ceil($project_timeline_days/30);
		}
		if($payment_frequency=='bimonthly'){ $total_month =  $total_month/2;}
		if($payment_frequency=='monthly'){ $total_month =  $total_month;}
		if($payment_frequency=='quarterly'){ $total_month =  ceil($total_month/3);}
		if($payment_frequency=='biannually'){ $total_month =  ceil($total_month/6);}
		if($payment_frequency=='annually'){ $total_month =  ceil($total_month/12);}
		for ($i = 0; $i < $total_month; $i++) {
			
			$html .= '<tr>
					<th scope="col" class="sno" width="5%">'.($i+1) .'</th>
					<td><input type="text" name="milestone_name[]" placeholder="Milestone 1" class="form-control milestone_name"><div class="err_cls_txt" id="err_milestone_name"></div></td>
					<td><input type="text" name="pay_milestone_amount_tm[]" placeholder="Payment Amount" class="form-control decimaltwo pay_milestone_amount_tm "><div class="err_cls_txt" id="err_pay_milestone_amount_tm"></div></td>
					<td class="grayoutcls" ><input type="text" name="milestone_per[]" placeholder="10" class="form-control decimaltwo milestone_per pay_milestone_per " readonly><div class="err_cls_txt" id="err_milestone_per"></div></td>
				</tr>';

		}
		$html .= '';
		echo $html;
	}
	
	public function submit_project_fund(){
		//print_data($_POST);
		if (isset($_POST) && count($_POST) > 0 && !empty($_POST)) {
			$response = ['status' => 0, 'msg' => '', 'data' => '', 'key' => '', 'pid' => ''];
			$succesSaveMsg = "Save successfully.";
			$succesUpdateMsg = "Updated successfully.";
			## ASSIGNING VARIABLES ##
			$cv_user_id= $this->session->userdata('cv_user_id');
			$project_id = trim($_POST['project_id']);
			$project_timeline_days = trim($_POST['project_timeline_days']);
			$payment_mode = trim($_POST['payment_mode']);
			$approver_id_arr = $_POST['approver_id'];
			$approver_used_status = @$_POST['approver_used_status'];
			$payment_frequency='other';
			
			
			
			
			if($payment_mode=='tm'){
				$payment_frequency = trim($_POST['payment_frequency']);
				$milestone_name_arr = $_POST['milestone_name'];
				$milestone_per_arr = $_POST['milestone_per'];
				$milestone_amount_arr = $_POST['pay_milestone_amount_tm'];
				$edit_id_arr = @$_POST['milestone_edit_id'];
			}
			if($payment_mode=='other'){
				$milestone_name_arr = $_POST['pay_milestone_name'];
				$milestone_per_arr = $_POST['pay_milestone_per'];
				$milestone_desc_arr = $_POST['pay_milestone_desc'];
				$milestone_amount_arr = $_POST['pay_milestone_amount'];
				$edit_id_arr = @$_POST['pay_milestone_edit_id'];
			}
			if($payment_mode=='milestone_based'){
				$milestone_name_arr = $_POST['milestone_based_name'];
				$milestone_per_arr = $_POST['milestone_based_per'];
				$parent_unique_id = $_POST['parent_unique_id'];
				$edit_id_arr = @$_POST['milestone_based_edit_id'];
				$milestone_amount_arr = $_POST['pay_milestone_amount_mb'];
				
				// $milestone_label_arr = $_POST['milestone_label'];
				// $tasks_activitys_arr = $_POST['tasks_activitys_ids'];
				// $tasks_activitys_name_arr = $_POST['tasks_activitys'];
				// $monitor_progress_arr = $_POST['monitor_progress'];
				// $target_progress_arr = $_POST['target_progress'];
			}
			$whereNotIn = '0';
			$locked_fund_milestone_id_arr=array();
			if(!empty($_POST['locked_fund_milestone_id'])){
				$locked_fund_milestone_id_arr = @$_POST['locked_fund_milestone_id'];
				$whereNotIn = implode(", ",$locked_fund_milestone_id_arr);
			}
			

			if($project_id){
				if($payment_mode=='tm' || $payment_mode=='other' || $payment_mode=='milestone_based'){
					$updateVal=array(
						'payment_mode' => $payment_mode,
						'payment_frequency' => $payment_frequency,
						'pro_timeline' => $project_timeline_days,
						'updated_on' => date("Y-m-d H:i:s"),
						'updated_by' => $cv_user_id
						);
					$res = $this->CommonMdl->updateData($updateVal, array('project_id '=>$project_id), 'tbl_project');
					if($res){
						if (count($milestone_name_arr) > 0) {
							
							//$this->CommonMdl->updateData(array('is_delete'=>1), array('project_id '=>$project_id), 'tbl_project_fund_milestone');
							$this->db->query("UPDATE tbl_project_fund_milestone set is_delete=1 WHERE project_id = $project_id AND fund_milestone_id NOT IN ($whereNotIn)");
							//echo $this->db->last_query(); die;
							//$this->CommonMdl->updateData(array('is_delete'=>1), array('project_id '=>$project_id), 'tbl_project_fund_milestone_criteria');
							$this->db->query("UPDATE tbl_project_fund_milestone_criteria set is_delete=1 WHERE project_id = $project_id AND fund_milestone_id NOT IN ($whereNotIn)");			
							for ($i = 0; $i < count($milestone_name_arr); $i++) {
								$edit_id = (isset($edit_id_arr[$i])) ? $edit_id_arr[$i] : 0;
								if(!in_array($edit_id, $locked_fund_milestone_id_arr)){ 
						
									$milestoneData = array(
										'project_id' => $project_id,
										'milestone_name' => $milestone_name_arr[$i],
										'milestone_per' => $milestone_per_arr[$i],
										'milestone_amount' => $milestone_amount_arr[$i],
										'created_on' => date("Y-m-d H:i:s"),
										'created_by' => $cv_user_id,
									);
									if($payment_mode=='other'){
										$milestoneData['milestone_desc']=$milestone_desc_arr[$i];
									}
									$fund_milestone_id = $this->CommonMdl->insertRow($milestoneData, 'tbl_project_fund_milestone');
									
									## Criteria based payment milestone data insert here---------------------------------
									if($payment_mode=='milestone_based' && @$parent_unique_id[$i] !=''){
										$pid = $parent_unique_id[$i];
										$milestone_label_arr = @$_POST['milestone_label_'.$pid];
										$tasks_activitys_arr = @$_POST['tasks_activitys_ids_'.$pid];
										$tasks_activitys_name_arr = @$_POST['tasks_activitys_'.$pid];
										$monitor_progress_arr = @$_POST['monitor_progress_'.$pid];
										$target_progress_arr = @$_POST['target_progress_'.$pid];
										if (count($milestone_label_arr) > 0) {
											for ($k = 0; $k < count($milestone_label_arr); $k++) {
												$milestoneCriteriaData['fund_milestone_id']=$fund_milestone_id;
												$milestoneCriteriaData['project_id']=$project_id;
												$milestoneCriteriaData['milestone_label']=@$milestone_label_arr[$k];
												$milestoneCriteriaData['tasks_activity_ids']=@$tasks_activitys_arr[$k];
												$milestoneCriteriaData['tasks_activity_name']=@$tasks_activitys_name_arr[$k];
												$milestoneCriteriaData['monitor_progress']=@$monitor_progress_arr[$k];
												$milestoneCriteriaData['target_progress']=@$target_progress_arr[$k];
												$milestoneCriteriaData['created_on']=date("Y-m-d H:i:s");
												$milestoneCriteriaData['created_by']=$cv_user_id;
												$insert_id = $this->CommonMdl->insertRow($milestoneCriteriaData, 'tbl_project_fund_milestone_criteria');
											}
											
										}
										
									}
								}
							}
						}
						if (count($approver_id_arr) > 0) {
							$oldApproverList =  $this->CommonMdl->getResult('tbl_project_fund_milestone_approver','approver_id',array('is_delete'=>0,'project_id'=>$project_id));
							$this->CommonMdl->updateData(array('is_delete'=>1), array('project_id '=>$project_id), 'tbl_project_fund_milestone_approver');
							for ($i = 0; $i < count($approver_id_arr); $i++) {
								$milestoneData = array(
									'project_id' => $project_id,
									'approver_id' => $approver_id_arr[$i],
									'created_on' => date("Y-m-d H:i:s"),
									'created_by' => $this->session->userdata('cv_user_id'),
								);
								$this->CommonMdl->insertRow($milestoneData, 'tbl_project_fund_milestone_approver');
							}
							
							## if change approver and invoce allready submitted then invocie approver update with notificaion heree
							 if($approver_used_status>0){
								$old_approver_id_arr = array();
								foreach($oldApproverList as $valId){
									array_push($old_approver_id_arr,$valId->approver_id);
								}
								$diffIdArr=array_diff($approver_id_arr,$old_approver_id_arr);
								$diffIdArr2=array_diff($old_approver_id_arr,$approver_id_arr);
								if(empty($diffIdArr) || empty($diffIdArr2)){
									// if not diffrance but approver order change -----
									if(count($approver_id_arr) == count($old_approver_id_arr)) { array_push($diffIdArr,0); }
								}

								if(!empty($diffIdArr) || !empty($diffIdArr2)){
									$pendingInvoiceList =  $this->CommonMdl->getResult('tbl_project_invoice','invoice_id, project_id, invoice_status, created_on, updated_on',array('invoice_status'=>2,'project_id'=>$project_id));
									if(!empty($pendingInvoiceList)){
										foreach($pendingInvoiceList as $InvoicelistVal){
											$approverPendigList =  $this->CommonMdl->getResult('tbl_project_invoice_approver','invoice_id, 	approver_status',array('is_delete'=>0,'is_mask_user'=>0, 'invoice_id'=>$InvoicelistVal->invoice_id));
											if(!empty($approverPendigList)){
												$total_approver = count($approverPendigList);
												$total_approved = 0;
												$total_pending = 0;
												foreach($approverPendigList as $approverData){
													if($approverData->approver_status == 'approved'){
														$total_approved = $total_approved+1;
													}
													if($approverData->approver_status == 'pending'){
														$total_pending = $total_pending+1;
													}
												}
												if($total_pending>0){
													## Old approver remove and new approver add-on hereeeeee
													$this->CommonMdl->updateData(array('is_delete'=>1), array('is_mask_user'=>0, 'invoice_id'=>$InvoicelistVal->invoice_id), 'tbl_project_invoice_approver');
													for ($i = 0; $i < count($approver_id_arr); $i++) {
														if($i<$total_approved) { $insert_approver_status = 'approved'; }else{ $insert_approver_status = 'pending'; }
														$insertApprover = array(
															'approver_id' => $approver_id_arr[$i],
															'invoice_id' => $InvoicelistVal->invoice_id,
															'project_id' => $InvoicelistVal->project_id,
															'approver_status' => $insert_approver_status,
															'updated_on' => $InvoicelistVal->updated_on
														);
														$this->CommonMdl->insertRow($insertApprover, 'tbl_project_invoice_approver');
													}
													
													## Sent notification for next approver heree-----------------------
													$reference_id = 'IN'.date('dmy', strtotime(@$InvoicelistVal->created_on)).'0'.($InvoicelistVal->invoice_id); 
													$nextApprover = $this->CommonMdl->getNextApprover($InvoicelistVal->invoice_id);
													if(!empty($nextApprover)){
														$dataArr['notification_subject'] = 'Invoice Submitted';
														$link_url = base_url('ProjectInvoice/view_invoice/'.$InvoicelistVal->invoice_id);
														$dataArr['notification_message'] = 'Invoice with reference ID ('.$reference_id.') has been submitted for review & action. <br> <a href="'.$link_url.'" >Click here</a> Approve or Reject the Invoice.';
														$dataArr['notification_url'] = $link_url;
														$dataArr['project_id'] = $InvoicelistVal->project_id;
														$dataArr['invoice_id'] = $InvoicelistVal->invoice_id;
														
														if(@$userDetails->mask_user == 1){	
															$dataArr['from_id'] = $InvoicelistVal->created_by;
														}else{
															$dataArr['from_id'] = $this->session->userdata('cv_user_id');
														}
														$dataArr['to_id'] = $nextApprover->approver_id;
														$this->sentInvoiceNotification($dataArr); // Sent notification to next approver here---------------------
													}else{
														## Sent notification for finance user heree-----------------------
														$invoiceStatus = $this->CommonMdl->checkInvoiceStatus($InvoicelistVal->invoice_id);
														if($invoiceStatus=='approved'){
															$this->CommonMdl->updateData(array('invoice_status' =>5), array('invoice_id'=>$InvoicelistVal->invoice_id), 'tbl_project_invoice');
															$financeUser = $this->CommonMdl->getRow('tbl_project','finance_contact_user_id',array('project_id'=>$InvoicelistVal->project_id));
															if(!empty($financeUser) && ($financeUser->finance_contact_user_id !='')){
																$dataArr['notification_subject'] = 'Invoice Approved';
																$link_url = base_url('ProjectInvoice/view_invoice/'.$InvoicelistVal->invoice_id);
																$dataArr['notification_message'] = 'Invoice with reference ID ('.$reference_id.') has been submitted for review & action.<br> <a href="'.$link_url.'" >Click here</a> to release payment.';
																$dataArr['notification_url'] = $link_url;
																$dataArr['project_id'] = $InvoicelistVal->project_id;
																$dataArr['invoice_id'] = $InvoicelistVal->invoice_id;
																$dataArr['from_id'] = @$InvoicelistVal->created_by;
																$dataArr['to_id'] = $financeUser->finance_contact_user_id;
																$this->sentInvoiceNotification($dataArr); // Sent notification to finance person here---------------------
															}
														}
													}
												
												}
											}
										}
									} 
								}
								// echo "<pre>";
								// print_r($approver_id_arr);
								// echo "<pre>";
								// print_r($old_approver_id_arr);
								// print_data($diffIdArr);
							}

							
						}
						$response['project_id'] = $project_id;
						$response['status'] = 1;
						echo json_encode($response);
						exit;
					}else{
						echo json_encode(array('status' => 'error', 'message' => 'Getting technical issue please try again !')); exit;
					}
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
	
	
	
	
	public function task_activity_modal()
	{
		$html = "";
		$total_month=0; $selected_project_stage_id=0; $selected_project_track_id=0;
		$slected_milestone_lbl = trim($_POST['slected_milestone_lbl']);
		$row_uniqid = trim($_POST['row_uniqid']);
		$project_id = trim($_POST['milestone_project_id']);
		$_SESSION['selected_tasks_activitys_ids'] = (isset($_POST['selected_tasks_activitys_ids'])) ? trim($_POST['selected_tasks_activitys_ids']) : '';
		$data['stage_list'] =  $this->CommonMdl->getResult('tbl_project_stage_mapping','project_stage_id,project_id',array('project_id'=>$project_id));
		if(!empty($data['stage_list'])){
			foreach ($data['stage_list']  as $key => $project_stage) {
				$stageDetail = $this->CommonMdl->getRow('tbl_project_stage','stage_name,',array('project_stage_id'=>$project_stage->project_stage_id));
				$data['stage_list'][$key]->stage_name=$stageDetail->stage_name;
			}
        }
		if(isset($_SESSION['selected_tasks_activitys_ids'])){
			$selected_tasks_activitys_ids= $_SESSION['selected_tasks_activitys_ids'];
			$selected_tasks_activitys_ids_arr = explode(",", $selected_tasks_activitys_ids);
			if(!empty($selected_tasks_activitys_ids_arr)){
				$single_id = $selected_tasks_activitys_ids_arr[0];
				if($slected_milestone_lbl=='task'){
					$stageTrackData = $this->CommonMdl->getRow('tbl_project_task','project_stage_id,project_track_id ',array('project_task_id'=>$single_id));
					if(!empty($stageTrackData)){  
						$selected_project_stage_id = @$stageTrackData->project_stage_id;
						$selected_project_track_id = @$stageTrackData->project_track_id;
					}
				}	
				if($slected_milestone_lbl=='activity'){
					$stageTrackData = $this->CommonMdl->getRow('tbl_project_task_activity','project_stage_id,project_track_id ',array('project_task_activity_id'=>$single_id));
					if(!empty($stageTrackData)){  
						$selected_project_stage_id = @$stageTrackData->project_stage_id;
						$selected_project_track_id = @$stageTrackData->project_track_id;
					}
				}
				if($selected_project_stage_id!=0 && $selected_project_track_id!=0){
					$data['project_tracks'] =  $this->CommonMdl->getResult('tbl_project_track','project_track_id,project_track_title',array('project_id'=>$project_id,'project_stage_id'=>$selected_project_stage_id));
				}
			}
		}
		
		$data['selected_tasks_activitys_ids_arr']=$selected_tasks_activitys_ids_arr;
		$data['selected_project_stage_id']=$selected_project_stage_id;
		$data['selected_project_track_id']=$selected_project_track_id;
		$data['slected_milestone_type']=$slected_milestone_lbl;		
		$data['row_uniqid']=$row_uniqid;		
		$data['html'] = $this->load->view('fund_ajax/taskActivityModelAjax',$data, true);
		echo json_encode($data); exit;
		
	}
	
	public function projectTracksAjax(){
		$project_id = $this->input->post('project_id');
		$project_stage_id = $this->input->post('project_stage_id');
		//print_data($_POST);
		$data['project_tracks'] =  $this->CommonMdl->getResult('tbl_project_track','*',array('project_id'=>$project_id,'project_stage_id'=>$project_stage_id));
		//echo $this->db->last_query(); die;
		if(!empty($data['project_tracks'])){
			$html['_html'] = $this->load->view('fund_ajax/TrackDropdownAjax',$data,true);
			return $this->output->set_content_type('application/json')->set_output(json_encode($html));
        }
        else{
        	 echo "0";
        }
	}
	
	public function projectTasksAjax(){
		//print_data($_POST);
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

		$options = array(
			'parent_id_column_name' => 'project_task_parent_id',
			'children_key_name' => 'sub_task',
			'id_column_name' => 'project_task_id' );
		$data1 = $this->buildTree($data['project_tasks'],$options,0);
		$final_data['tasks'] = $data1;
		$final_data['page'] = $this->input->post('page');
		$final_data['slected_milestone_type'] = @$this->input->post('slected_milestone_type');
		 // print_data($data1);
		$html['_html'] = $this->load->view('fund_ajax/TaskSidebarAjax',$final_data,true);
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
	public function getProgressActivityListAjax(){

		$data['activiltyList'] =  $this->CommonMdl->getResult('tbl_project_task_activity','*',array('project_task_id'=> $this->input->post('task_id'), 'activity_delete_status'=>'no'),array('col_name'=>'project_task_activity_id','order'=>'asc'));
		foreach ($data['activiltyList'] as $key => $activiltyList) {
		  	$data['activiltyList'][$key]->enc_project_task_activity_id = encrypt($activiltyList->project_task_activity_id);
		  	$data['activiltyList'][$key]->grand_parent_task_id = $this->input->post('grand_parent_task_id');
		}
		$data['page'] = $this->input->post('page');

		$data['taskDetail'] = $this->CommonMdl->getRow('tbl_project_task','task_title,task_start_date,task_end_date',array('project_task_id'=>$this->input->post('task_id')));
		
		//print_data($data['taskDetail']);
		
		$data['slected_milestone_type'] = @$this->input->post('slected_milestone_type');
		$html['_html'] = $this->load->view('fund_ajax/ProgressActivityListAjax',$data,true);
        return $this->output->set_content_type('application/json')->set_output(json_encode($html));
	}
	
	public function saveSelectedTaskActivity(){
		$slected_milestone_type = $this->input->post('slected_milestone_type');
		$selectedTaskArr = $this->input->post('selectedTaskArr');
		$taskIdString='';
		$taskString='';
		if(!empty($selectedTaskArr)){
			if($slected_milestone_type=='task'){
				foreach($selectedTaskArr as $idVal){
					$taskArr =  $this->CommonMdl->getResult('tbl_project_task','project_task_id, task_title',array('project_task_id'=>$idVal));
					//print_data($taskArr);
					$taskString .= @$taskArr[0]->task_title .', ';
					$taskIdString .= @$taskArr[0]->project_task_id .', ';
				}
			}if($slected_milestone_type=='activity'){
				foreach($selectedTaskArr as $idVal){
					$taskArr =  $this->CommonMdl->getResult('tbl_project_task_activity','project_task_activity_id, activity_title',array('project_task_activity_id'=>$idVal));
					//print_data($taskArr);
					$taskString .= @$taskArr[0]->activity_title .', ';
					$taskIdString .= @$taskArr[0]->project_task_activity_id .', ';
				}
			}				
		}
		$data['slected_milestone_type']=$slected_milestone_type;
		$data['taskIdString']=rtrim($taskIdString, ', ');
		$data['taskString']=rtrim($taskString, ', ');
		echo json_encode($data); exit;
	}
	


}
