<?php
defined('BASEPATH') or exit('No direct script access allowed');
error_reporting(1);

class Cronjobs extends CI_Controller
{
 
    public function __construct()
    {
        parent::__construct();
       $this->load->model('CustomMdl');
	   $this->load->model('CommonMdl');
    }
	
    public function index()
    { 
		
    }
	function sent_invoice_sla_email(){
		$currntDate = date('Y-m-d'); //15-01-2024 
			$afterReminderDays = '3';
			$customQry = "SELECT tbl_project_invoice.invoice_id,tbl_project_invoice.total_amount, tbl_project_invoice.updated_on, tbl_project.project_title,tbl_project_fund_milestone.milestone_name,tbl_project_invoice.project_id
				FROM tbl_project_invoice
				LEFT JOIN tbl_project ON tbl_project.project_id = tbl_project_invoice.project_id
				LEFT JOIN tbl_project_invoice_paid_milestone ON tbl_project_invoice_paid_milestone.invoice_id = tbl_project_invoice.invoice_id
				LEFT JOIN tbl_project_fund_milestone ON tbl_project_fund_milestone.fund_milestone_id = tbl_project_invoice_paid_milestone.fund_milestone_id
				WHERE tbl_project_invoice.invoice_status=2 ORDER BY tbl_project_invoice.updated_on DESC ";
			$invoiceList = $this->CommonMdl->rawQueryObj($customQry);

			if(!empty($invoiceList)){
				foreach($invoiceList as $invVal){
					$invoice_id = $invVal->invoice_id;
					$project_id= $invVal->project_id;
					$approverDate = $this->CustomMdl->rawQuery("SELECT updated_on FROM tbl_project_invoice_approver WHERE is_delete=0 AND invoice_id=$invoice_id and approver_status='approved' ORDER BY updated_on desc Limit 1");		
					if(!empty($approverDate)) {
						$invoiceSubmitDate =  Date('Y-m-d', strtotime($approverDate[0]['updated_on']));	
					}
					else{
						$invoiceSubmitDate =  Date('Y-m-d', strtotime($invVal->updated_on));
					}
					$approverList = $this->CommonMdl->rawQueryObj("SELECT * FROM tbl_project_invoice_approver WHERE is_delete=0 AND invoice_id=$invoice_id and approver_status ='pending' ORDER BY pro_invoce_approver_id ASC Limit 1");
					if(!empty($approverList)){ $i=0;
						foreach($approverList as $aprVal){ $i++;
								$difference = abs(strtotime($currntDate) - strtotime($invoiceSubmitDate));
								$days_difference = floor($difference / (60 * 60 * 24));	
								
								if(($days_difference == 3) || ($days_difference == 6) || ($days_difference == 9)) {
									## Notification code here
									$nextApprover = $this->CommonMdl->getNextApprover($invoice_id);
									$current_date = date("Y-m-d H:i:s");
									$reference_id = 'IN'.date('dmy', strtotime(@$current_date)).'0'.($invoice_id); 
									if(!empty($nextApprover)){
										$dataArr['notification_subject'] = 'Invoice Pending Approval';
										$link_url = base_url('ProjectInvoice/view_invoice/'.$invoice_id);
										$dataArr['notification_message'] = 'has submitted Invoice with reference ID ('.$reference_id.') for your review & is pending for your approval. <br> <a href="'.$link_url.'" >Click here</a> to Approve or Reject the Invoice.';
										$dataArr['notification_url'] = $link_url;
										$dataArr['project_id'] = $project_id;
										$dataArr['invoice_id'] = $invoice_id;
										$dataArr['from_id'] = $this->session->userdata('cv_user_id');
										$dataArr['to_id'] = $nextApprover->approver_id;
										$this->sentInvoiceNotification($dataArr); // Sent notification to next approver here---------------------
									}
									break;
								}	
						}//foreach
					}//if
				}//foreach end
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


	public function userAlertNotification_backToManageStorage(){
		$projectList = $this->CommonMdl->getResult('tbl_project', '*', array('project_status'=>1,'is_deleted'=>0));
		$alertArray = array();
		if (!empty($projectList)) {
            foreach ($projectList as $deptProData){
				// Detailed Project Report (DPR)
                if ($deptProData->dpr_status == 1 || $deptProData->dpr_status == '' || $deptProData->dpr_status == null || $deptProData->dpr_status == 0) {
					$recordArray=array(
						'project_id'=>$deptProData->project_id,
						'action_type'=>'DPR Pending',
						'action'=>"DPR Pending for <a target='_blank' href='".base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($deptProData->project_id))."'>".$deptProData->project_title."</a> of ".getAgencyNameById($deptProData->executing_agency_id),
						'is_read'=>0,
						'created_on'=>date('Y-m-d h:i:s')
					);
                    array_push($alertArray,$recordArray);
                }
				// end Detailed Project Report (DPR)

                if ($deptProData->committee_approval == 2 || $deptProData->committee_approval == '' || $deptProData->committee_approval ==null  || $deptProData->committee_approval ==0) { //pending
                    $recordArray=array(
						'project_id'=>$deptProData->project_id,
						'action_type'=>'CS Committee Approval Pending',
						'action'=>"CS Committee Approval Pending for <a target='_blank' href='".base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($deptProData->project_id))."'>".$deptProData->project_title."</a> of ".getAgencyNameById($deptProData->executing_agency_id),
						'is_read'=>0,
						'created_on'=>date('Y-m-d h:i:s')
					);
                    array_push($alertArray,$recordArray);
                } 


                if ($deptProData->sfc_efc_psc_approvals == 2 || $deptProData->sfc_efc_psc_approvals == '' || $deptProData->sfc_efc_psc_approvals == null || $deptProData->sfc_efc_psc_approvals == 0) { //pending
                    $recordArray=array(
						'project_id'=>$deptProData->project_id,
						'action_type'=>'SFC/EFC/PSC Approval Pending',
						'action'=>"SFC/EFC/PSC Approval Pending for <a target='_blank' href='".base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($deptProData->project_id))."'>".$deptProData->project_title."</a> of ".getAgencyNameById($deptProData->executing_agency_id),
						'is_read'=>0,
						'created_on'=>date('Y-m-d h:i:s')
					);
                    array_push($alertArray,$recordArray);
                } 
                //end CS Committee Approval

                //Mantri Parishad Samiti Approval
                if ($deptProData->mantri_approval == 2) { 
                    $recordArray=array(
						'project_id'=>$deptProData->project_id,
						'action_type'=>'Mantri Parishad Approval Pending',
						'action'=>"Mantri Parishad Approval Pending for <a target='_blank' href='".base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($deptProData->project_id))."'>".$deptProData->project_title."</a> of ".getAgencyNameById($deptProData->executing_agency_id),
						'is_read'=>0,
						'created_on'=>date('Y-m-d h:i:s')
					);
                    array_push($alertArray,$recordArray);
                }

                //Technical Sanction
             	if ( $deptProData->technical_sanction == 2  && $deptProData->dpr_status==2 ) { 
					// || $deptProData->technical_sanction == null ) && $deptProData->dpr_status==2 pending and dpr done

                    $recordArray=array(
						'project_id'=>$deptProData->project_id,
						'action_type'=>'Technical Sanction Pending',
						'action'=>"Technical Sanction Pending for <a target='_blank' href='".base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($deptProData->project_id))."'>".$deptProData->project_title."</a> of ".getAgencyNameById($deptProData->executing_agency_id),
						'is_read'=>0,
						'created_on'=>date('Y-m-d h:i:s')
					);
                    array_push($alertArray,$recordArray);

                }
                //end Technical Sanction


                //Administrative Sanction
                if ($deptProData->administrative_sanction == 2) { //pending
                    $recordArray=array(
						'project_id'=>$deptProData->project_id,
						'action_type'=>'Administrative Sanction Pending',
						'action'=>"Administrative Sanction Pending for <a target='_blank' href='".base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($deptProData->project_id))."'>".$deptProData->project_title."</a> of ".getAgencyNameById($deptProData->executing_agency_id),
						'is_read'=>0,
						'created_on'=>date('Y-m-d h:i:s')
					);
                    array_push($alertArray,$recordArray);
                } 
				//Administrative Sanction
               
                //LOI Issued
                if ( ($deptProData->loi_issued == 0 && $deptProData->loi_issued != NULL && $deptProData->loi_issued != '') || ($deptProData->loi_issued == NULL || $deptProData->loi_issued == '')) {
                    $recordArray=array(
						'project_id'=>$deptProData->project_id,
						'action_type'=>'LOI Pending',
						'action'=>"LOI Pending for <a target='_blank' href='".base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($deptProData->project_id))."'>".$deptProData->project_title."</a> of ".getAgencyNameById($deptProData->executing_agency_id),
						'is_read'=>0,
						'created_on'=>date('Y-m-d h:i:s')
					);
                    array_push($alertArray,$recordArray);
                }
                //end LOI Issued

                //Agreement Signed
                if (($deptProData->agreement_signed == 0 && $deptProData->agreement_signed != NULL) || $deptProData->agreement_signed == NULL) {
                    $recordArray=array(
						'project_id'=>$deptProData->project_id,
						'action_type'=>'Agreement Pending',
						'action'=>"Agreement Pending for <a target='_blank' href='".base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($deptProData->project_id))."'>".$deptProData->project_title."</a> of ".getAgencyNameById($deptProData->executing_agency_id),
						'is_read'=>0,
						'created_on'=>date('Y-m-d h:i:s')
					);
                    array_push($alertArray,$recordArray);
                }
                //end Agreement Signed

                //Work Order Issued
                if (($deptProData->work_order_issued == 0 && $deptProData->work_order_issued != NULL) || $deptProData->work_order_issued == NULL) {
                    $recordArray=array(
						'project_id'=>$deptProData->project_id,
						'agency_id'=>$deptProData->executing_agency_id,
						'action_type'=>'Work Order Pending',
						'action'=>"Work Order Pending for <a target='_blank' href='".base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($deptProData->project_id))."'>".$deptProData->project_title."</a> of ".getAgencyNameById($deptProData->executing_agency_id),
						'is_read'=>0,
						'created_on'=>date('Y-m-d h:i:s')
					);
                    array_push($alertArray,$recordArray);
                } 
                //end Work Order Issued
            }
        }
		## ASSIGNE ALERT TO USER HOW HAVE THE ACCESS TO THIS PROJECT
		if(!empty($alertArray) && count($alertArray) > 0){
			foreach($alertArray as $key=>$record){
				$userData = $this->CommonMdl->getResult('tbl_user_project', '*', array('project_id'=>$record['project_id'],'allowed_status'=>1));
				if(!empty($userData)){
					foreach($userData as $ukey=>$user){
						$record['user_id']=$user->user_id;
						$this->CommonMdl->insertRow($record,'tbl_user_alert_log');
					}
				}
			}
		}
		echo "all alert pushed to users!";
		exit;
	}


	public function projectActvsExpProgress(){
		ini_set('memory_limit', '512M');
		ini_set('max_execution_time', '-1');
		$projectList = $this->CommonMdl->getResult('tbl_project', '*', array('project_status'=>1,'is_deleted'=>0));
		$alertArray = array();

		if (!empty($projectList)) {
			foreach ($projectList as $deptProData){
				if (!empty($deptProData->project_id)) {
					$conArray = array('department_id' => array($deptProData->project_department_id));
					$getProgressDetails = projectPhysicalProgressNew($deptProData->project_id, $conArray);

					if (!empty($getProgressDetails)) {
						$actualProgress   = isset($getProgressDetails[0]['actualProgress']) ? $getProgressDetails[0]['actualProgress'] : 0;
						$expectedProgress = isset($getProgressDetails[0]['requiredPercentage']) ? $getProgressDetails[0]['requiredPercentage'] : 0;

						$calculated_actual_end_date = !empty($getProgressDetails[0]['end'])?date('Y-m-d', $getProgressDetails[0]['end']/1000)  : '';
						$calculated_expectedEndDateValue =  !empty($getProgressDetails[0]['expectedEndDateValue']) 
							? date('Y-m-d', strtotime($getProgressDetails[0]['expectedEndDateValue'])) : $calculated_actual_end_date;
						

						// Insert Data into tbl_project_progress
						$progress_date = date('Y-m-d');
						$ProgressData = $this->CommonMdl->getRow('tbl_project_progress', '*', array('project_id'=>$deptProData->project_id,'progress_date'=>$progress_date));

						$insertData = array(
							'project_id'        => $deptProData->project_id,
							'actual_progress'   => $actualProgress,
							'expected_progress' => $expectedProgress,
							'progress_date'     => $progress_date,
						);

						if(empty($ProgressData)){
						       $this->CommonMdl->insertRow( $insertData,'tbl_project_progress');
						}else{
							$this->CommonMdl->updateData($insertData, array('project_id' => $deptProData->project_id,'progress_date'=>$progress_date), 'tbl_project_progress');

						}

						$updateDataArray = array(
							'physical_progress'   => $actualProgress,
							'requiredPhysicalPercentage' => $expectedProgress,
							'calculated_actual_end_date' => $calculated_actual_end_date,
							'calculated_expectedEndDateValue' => $calculated_expectedEndDateValue

						);
						
						$this->CommonMdl->updateData($updateDataArray, array('project_id' => $deptProData->project_id), 'tbl_project');

						// physical_progress	financial_progress	

						// For Debugging
						$alertArray[] = $insertData;
					}
				}
			}
		}
		$records = getActivityUpWardHierarchy();
		echo "<pre>"; print_r($alertArray);
	}
	
	public function sandNotificationOnWhatsApp(){	
		$sql = "SELECT tbl_user.* FROM tbl_user 
						JOIN tbl_user_privilege on tbl_user_privilege.user_id=tbl_user.user_id
						WHERE  tbl_user_privilege.daily_status_report= 1 AND tbl_user.is_mobile_updated= 1 ";

		$sql .=" AND tbl_user.user_mobile IN ('9058018880')";
		// $sql .=" AND tbl_user.user_mobile IN ('9999999902','9907755406')";
						
				
		$getusersDetails = $this->CommonMdl->rawQuery($sql);
		if(!empty($getusersDetails) && count($getusersDetails)> 0){
			foreach($getusersDetails as $key=>$userdetail){
				$user = (object)$userdetail;
				$today  = encrypt(date('Y-m-d'));
				// if($user->user_id==1){
					$mobile = $user->user_mobile;
					$enMobile = encrypt($user->user_mobile);
					$enUserId = encrypt($user->user_id);
					$templateId = "download_daily_status_pdf_report_v2";

					$templateArgs = [
						$user->user_full_name,
						$user->user_designation,
						date('d-m-Y'),
						''.$enMobile.'/'.$enUserId.'/'.$today,
					];


					echo base_url('cron/Cronjobs/dailyStatusReport/'.$enMobile.'/'.$enUserId.'/'.$today).'<br>';
					// $response = sendWhatsappTemplate($mobile, $templateId, $templateArgs);
				// }
			}
			
			echo "msg sent !!";
		}
		echo "no data fount";
		exit;
	}

	public function getPhotoNotificationToUser(){
			
			$notifyUserData = array();
			$check_date = date('Y-m-d', strtotime('-6 days'));

			$sub = "(SELECT DISTINCT project_id 
					FROM tbl_project_photo 
					WHERE DATE(created_on) BETWEEN " . $this->db->escape($check_date) . " AND CURDATE()
					) uploaded";
			$this->db->select("
				u.user_id,
				u.user_full_name,
				u.user_mobile,
				u.user_designation,
				GROUP_CONCAT(DISTINCT p.project_id ORDER BY p.project_id SEPARATOR ',') AS project_ids
			", false);
			$this->db->from('tbl_project p');
			$this->db->join('tbl_user_project up', 'up.project_id = p.project_id');
			$this->db->join('tbl_user u', 'u.user_id = up.user_id');
			$this->db->join('tbl_user_privilege priv', 'priv.user_id = u.user_id AND priv.project_photos_notification = 1');
			
			$this->db->join($sub, 'uploaded.project_id = p.project_id', 'left');

			$this->db->where('uploaded.project_id IS NULL', null, false);

			$this->db->where('up.allowed_status', 1);
			$this->db->where('p.project_status', 1);
			$this->db->where('p.work_order_issued', 1);
			$this->db->where('p.implementation_start', 1);
			$this->db->where('p.physical_progress <', 100);
			$this->db->where('p.is_deleted', 0);
			// $this->db->where_in('u.user_mobile', array('9058018880','9589304197','9907755406'));
			$this->db->where('u.user_delete_status', 'no');

			$this->db->group_by('u.user_id, u.user_full_name, u.user_mobile, u.user_designation');
			$this->db->order_by('u.user_id');

			$query = $this->db->get();
			$notificationData = $query->result();

			if(!empty($notificationData)){
				foreach($notificationData as $key=>$notic){
					$projectIDs = explode(",",$notic->project_ids);
					if(count($projectIDs) > 6){
						$user=array(
							'user_full_name' => $notic->user_full_name,
							'user_mobile' => $notic->user_mobile,
							'user_designation' => $notic->user_designation,
							'project_titles' => count($projectIDs).' '
						);
						array_push($notifyUserData,$user);
					}else{
						$projectName='';
						foreach($projectIDs as $pkey=>$puser){
							if($pkey < 6){
								if($puser!='' && $pkey==0){
									$projectName .= ($pkey+1).') '.getProjectNameById($puser);
								}else if($puser!=''){
									$projectName .= ', '.($pkey+1).') '.getProjectNameById($puser);
								}
								
							}
						}
						$user=array(
							'user_full_name' => $notic->user_full_name,
							'user_mobile' => $notic->user_mobile,
							'user_designation' => $notic->user_designation,
							'project_titles' => $projectName
						);
						array_push($notifyUserData,$user);
					}
				}
			}
			// print_data($notifyUserData);

			if(!empty($notifyUserData) && count($notifyUserData)> 0){
			foreach($notifyUserData as $key=>$user){
					$user = (object)$user;
					$mobile = $user->user_mobile;
					$templateId = "photos_notification_v2";
					$templateArgs = [
					$user->user_full_name,
					$user->user_designation,
					$user->project_titles,
					date('d-m-Y',strtotime($check_date)),
					'9589304197'
					];
					$response = sendWhatsappTemplate($mobile, $templateId, $templateArgs);
					// echo "<pre>";
					// print_r($response);
			}
			echo "msg sent !!";
		}
		exit;
	}

	public function sandInspectionAlertOnWhatsApp(){	
		$usersForNotificationArray=array();
		$sql = "SELECT a.*, p.executing_agency_id,
				r.*,
				u.user_full_name,
				u.user_mobile,
				u.user_email,
				u.user_designation,
				CASE 
					WHEN r.id IS NOT NULL THEN 'Submitted'
					ELSE 'Pending'
				END AS report_status
			FROM tbl_project_inspection_allotments a
			LEFT JOIN tbl_project_inspection_reports r 
				ON r.inspection_allotments_id = a.id
			JOIN tbl_project p 
				ON p.project_id = a.project_id
			JOIN tbl_user u 
				ON u.user_id = a.officer_id
				AND u.user_delete_status = 'no'
				AND u.user_status = 1
			WHERE a.is_deleted = 0
			AND ( r.action_taken_approved_status = 0 OR r.id IS NULL )
			ORDER BY a.id;";
		$getusersDetails = $this->CommonMdl->rawQuery($sql);

		
		if(!empty($getusersDetails) && count($getusersDetails) > 0){
			foreach($getusersDetails as $key=>$userDetails){

					$getusersDetails[$key]['project_title'] = getProjectNameById($userDetails['project_id']);
				
				if(strtotime($userDetails['end_date']) >= strtotime(date('Y-m-d')) && $userDetails['report_status']=='Pending'){

					$getusersDetails[$key]['templateName']='inspection_allotment_notification';
					array_push($usersForNotificationArray,$getusersDetails[$key]);
					
				}else if(strtotime($userDetails['end_date']) < strtotime(date('Y-m-d')) && $userDetails['report_status']=='Pending'){

					$getusersDetails[$key]['templateName']='inspection_report_notification_v1';
					array_push($usersForNotificationArray,$getusersDetails[$key]);

				}else if($userDetails['report_status']=='Submitted' && $userDetails['action_taken_status']=='0'){
					$getusersDetails[$key]['templateName']='';
				}else if($userDetails['report_status']=='Submitted' && $userDetails['action_taken_status']=='1' && $userDetails['action_taken_approved_status']=='0'){
					$getusersDetails[$key]['templateName']='';
				}else{
					$getusersDetails[$key]['templateName']='';
				}
			}
		}

		//print_data($usersForNotificationArray);
		
		if(!empty($usersForNotificationArray)){
			foreach($usersForNotificationArray as $key1=>$user){
						$user = (object)$user;
						$lastDate = $user->end_date;
						if($user->templateName=='inspection_allotment_notification'){
							$lastDate = $user->end_date;
						}else if($user->templateName=='inspection_report_notification_v1'){
							$lastDate = ' तत्काल '; 
						}
						if($user->templateName!=''){
							//$mobile = $user->user_mobile;
							$mobile = 8357015674;
							$templateId = $user->templateName;
							$templateArgs = [
							$user->user_full_name,
							$user->user_designation,
							$user->end_date,
							$user->project_title,
							$lastDate,
							'9589304197'
							];
							$response = sendWhatsappTemplate($mobile, $templateId, $templateArgs);
						}
			}
			echo 'msg sent !!';
			die;
		}
	}

	

public function dailyStatusReport(){
	$enMobile = $this->uri->segment(4);
	$enUserID = $this->uri->segment(5);
	$decryptReportDate= decrypt($this->uri->segment(6));

	try {
		if ($decryptReportDate != '') {
			$timestamp = strtotime($decryptReportDate);
			if ($timestamp === false) {
				echo "Authentication failed.";
				exit;
			}
			$current_date = date('Y-m-d');
			$currentDate = new DateTime($current_date);
			$reportDate = new DateTime(date('Y-m-d', $timestamp));
			$diff = $reportDate->diff($currentDate)->days;
			if ($diff > 2) {
				echo "Link Expired";
				exit;
			}
		} else {
			echo "Authentication failed.";
			exit;
		}
	} catch (Exception $e) {
		echo "Authentication failed.";
		exit;
	}

	if(decrypt($enMobile)!='' || decrypt($enUserID)!='' ){
		$user_id =decrypt($enUserID);
		$user_mobile =decrypt($enMobile);

		$statusViewed = viewedDailyStausReport($user_id);
		
		$userData = getUserDetailsByUserId($user_id);
		$departmentAndDistrictData = getDepartmentAndDistrictByusersProject($user_id);
		$uniqueDisAndDepartData = [];
		foreach ($departmentAndDistrictData as $row) {
			$deptId = $row['department_id'];
			$districts = explode(',', $row['district_id']);
			foreach ($districts as $districtId) {
				$districtId = trim($districtId);
				if (!isset($uniqueDisAndDepartData[$districtId])) {
					$uniqueDisAndDepartData[$districtId] = [];
				}
				$uniqueDisAndDepartData[$districtId][] = $deptId;
			}
		}
		foreach ($uniqueDisAndDepartData as $districtId => $departments) {
			$uniqueDisAndDepartData[$districtId] = array_values(array_unique($departments));
		}

		$data['dailyData']=array();
		$data['userData']=$userData;
		if(!empty($uniqueDisAndDepartData)){
			foreach($uniqueDisAndDepartData as $district=>$departments){
				if($district!='' && $district > 0){
					foreach($departments as $dkey=>$department){
						$departmentid = $department;
						$projectList = getProjectByDepartmentId(
							$user_id,
							$departmentid,
							$district
						);
						array_push($data['dailyData'],['department_id'=>$departmentid,'district_id'=>$district,'projectList'=>$projectList]);
					}
				}
			}
		}
		$data['reportData'] = $this->getDepartmentWiseProjectProgressReport($user_id,[
				'department_id' => $department_id ?? '',
				'district_id'   => $district_id ?? '',
				'agency_id'     => $agency_id ?? ''
			]);

		$res['dailyStausReportHtmlsummary'] = $this->load->view('ReportPMIS/DailyStatusReportSummary',$data,true);			
		$res['dailyStausReportHtml'] = $this->load->view('ReportPMIS/DailyStatusReportForPdfView', $data,true);

		$this->load->view('dailyStausReportHtml',$res);
	}else{
		echo " Authentication failed.";
	}
}

public function getDepartmentWiseProjectProgressReport($user_id,$filters = [])
{
    $CI =& get_instance();
	$db = $CI->db;

    $db->from('tbl_project p');
    $db->join('tbl_agency d', 'd.agency_id = p.project_department_id');
    $db->join('tbl_agency a', 'a.agency_id = p.executing_agency_id');
	$db->join('tbl_user_project up', 'up.project_id = p.project_id  AND up.allowed_status = 1');
    $db->select("p.*,
        p.project_districts_id,
        d.agency_name as department_name,
        a.agency_name,

        COUNT(p.project_id) as total_projects,

        ROUND(SUM(
            CASE 
                WHEN p.mantri_sanctioned_amount IS NULL OR p.mantri_sanctioned_amount = '' 
                THEN 0 
                ELSE p.mantri_sanctioned_amount 
            END
        ),2) as total_cost,

        SUM(
            CASE 
                WHEN p.mantri_approval = 1 
                THEN 1 
                ELSE 0 
            END
        ) as mantri_parishad_projects,

        ROUND(SUM(
            CASE 
                WHEN p.mantri_approval = 1 
                THEN p.mantri_sanctioned_amount 
                ELSE 0 
            END
        ),2) as mantri_parishad_cost,

        SUM(
            CASE 
                WHEN p.dpr_status = 1
                THEN 1 
                ELSE 0 
            END
        ) as dpr_pending,

        SUM(
            CASE 
                WHEN p.tender_published = 0
                THEN 1 
                ELSE 0 
            END
        ) as tender_pending,

        SUM(
            CASE 
                WHEN p.loi_issued = 0
                THEN 1 
                ELSE 0 
            END
        ) as loi_pending,

        SUM(
            CASE 
                WHEN p.work_order_issued = 0
                THEN 1 
                ELSE 0 
            END
        ) as wo_pending,

        SUM(
            CASE 
                WHEN p.project_id NOT IN( SELECT project_id FROM tbl_project_task WHERE task_delete_status = 'no')
                THEN 1 
                ELSE 0 
            END
        ) as project_plan_pending,

        SUM(
            CASE 
                WHEN p.project_id IN( SELECT project_id FROM tbl_project_task WHERE task_delete_status = 'no')
                THEN 1 
                ELSE 0 
            END
        ) as project_plan_created,

        SUM(
            CASE 
                WHEN p.project_id IN( SELECT project_id FROM tbl_project_plan_approval WHERE project_plan_status = 1)
                THEN 1 
                ELSE 0 
            END
        ) as project_plan_approved,

        SUM(
            CASE 
                WHEN p.implementation_start = 0
                THEN 1 
                ELSE 0 
            END
        ) as work_not_started,

        SUM(
            CASE 
                WHEN p.physical_progress >= 0 
                     AND p.physical_progress <= 10
                THEN 1 
                ELSE 0 
            END
        ) as progress_0_10,

        SUM(
            CASE 
                WHEN p.physical_progress >= 11 
                     AND p.physical_progress <= 25
                THEN 1 
                ELSE 0 
            END
        ) as progress_11_25,

        SUM(
            CASE 
                WHEN p.physical_progress >= 26 
                     AND p.physical_progress <= 50
                THEN 1 
                ELSE 0 
            END
        ) as progress_26_50,

        SUM(
            CASE 
                WHEN p.physical_progress >= 51 
                     AND p.physical_progress <= 75
                THEN 1 
                ELSE 0 
            END
        ) as progress_51_75,

        SUM(
            CASE 
                WHEN p.physical_progress >= 76 
                     AND p.physical_progress <= 99
                THEN 1 
                ELSE 0 
            END
        ) as progress_76_99,

        SUM(
            CASE 
                WHEN p.physical_progress = 100
                THEN 1 
                ELSE 0 
            END
        ) as progress_100,

        SUM(
            CASE 
                WHEN (
                    p.physical_progress_last_updated_on IS NULL
                    OR DATE(p.physical_progress_last_updated_on) < DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                )
                THEN 1 
                ELSE 0 
            END
        ) as progress_not_updated_7_days
    ");


    if (!empty($filters['department_id'])) {
        $db->where('p.project_department_id', $filters['department_id']);
    }

    if (!empty($filters['district_id'])) {
        $db->like('p.project_districts_id', $filters['district_id']);
    }

    if (!empty($filters['agency_id'])) {
        $db->where('p.executing_agency_id', $filters['agency_id']);
    }

    if (!empty($filters['project_status'])) {
        $db->where('p.project_status', $filters['project_status']);
    }
	$db->where('up.user_id', $user_id);

    // $db->group_by('p.project_districts_id');
	$db->group_by('p.project_department_id');
	$db->group_by('p.executing_agency_id');

    $db->order_by('department_name ASC, a.agency_name ASC');

    $result = $db->get()->result_array();
	

    foreach ($result as &$row) {

        $districtIds = explode(',', $row['project_districts_id']);

        $districtNames = [];

        if (!empty($districtIds)) {

            $districtBuilder = $db->from('tbl_districts');

            $districtData = $districtBuilder
                ->select('district_name')
                ->where_in('id', $districtIds)
                ->get()
                ->result_array();

            foreach ($districtData as $district) {
                $districtNames[] = $district['district_name'];
            }
        }

        $row['district_names'] = implode(', ', $districtNames);

       $row['project_plan_text'] =
				'<div class="text-wise-status">
					<span class="text-warning">Pending : <b>' . $row['project_plan_pending'] . '</b></span>
					<span class="text-orange">Created : <b>' . $row['project_plan_created'] . '</b></span>
					<span class="text-success">Approved : <b>' . $row['project_plan_approved'] . '</b></span>
				</div>';

        $row['mantri_parishad_text'] =
            $row['mantri_parishad_projects'] .
            ' Projects<br>INR ' .
            convertToReadableFormatData($row['mantri_parishad_cost']) .
            '';
    }

    return $result;
}
	
}



