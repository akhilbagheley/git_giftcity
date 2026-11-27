<?php
defined('BASEPATH') oR exit('Not direct script access allowed');
class  Reporting extends CI_Controller{
	public function __construct(){
		ini_set('memory_limit', -1);
		parent:: __Construct();
		if(!$this->session->userdata('cv_user_id')){
			redirect('login');
		}
		$this->load->model('CustomMdl');
		isUserLoggedIn();
	}

	public function index(){
		$data['project_id'] = $this->input->get('project_id');
		if($data['project_id']!=''){
			$data['physicalProgress'] = $this->projectPhysicalProgress($data['project_id']);
		}
		$data['usersProjectM'] =  $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		$data['usersProject'] =  $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		//echo $data['project_id'];exit;
		foreach ($data['usersProject'] as $key => $project) {
			if($data['project_id']){
				if($project->project_id!=$data['project_id']){
					unset($data['usersProject'][$key]);
					continue;
				}
			}
			$taskStatus = $this->taskStatus($project->project_id);
			$activityStatus = $this->totalActivity($project->project_id);
			$criticalActivity = $this->criticalActivity($project->project_id);
			
			$data['usersProject'][$key]->taskStatus = $taskStatus;
			$data['usersProject'][$key]->activityStatus = $activityStatus;
			$data['usersProject'][$key]->criticalActivity = $criticalActivity;
			$data['usersProject'][$key]->activityStartedInLast7Days = 0;
			$data['usersProject'][$key]->changeRequestInLast7Days = 0;
			$data['usersProject'][$key]->totalTickets = 0;
			$data['usersProject'][$key]->completedTickets = 0;
			$data['usersProject'][$key]->ontimeTickets = 0;
			$data['usersProject'][$key]->delayedTickets = 0;
			$data['usersProject'][$key]->movedFromDelayedToOntime = 0;
			$data['usersProject'][$key]->movedFromOntimeToDelayed = 0;
			## HIGHLIGHTS
			$data['usersProject'][$key]->current_date = $current_date = date('Y-m-d');
			$data['usersProject'][$key]->dateBack7Days = $dateBack7Days = date('Y-m-d', strtotime('-7 days'));
				## STARTED IN LAST 7 DAYS
			$sql = "SELECT count(project_task_activity_id) as activities FROM tbl_project_task_activity WHERE project_id ='".$project->project_id."' and date(activity_start_date) > '".$dateBack7Days."' and date(activity_start_date) <= '".$current_date."' and activity_delete_status='no'";
			$records = $this->CustomMdl->rawQuery($sql);

			if(!empty($records)){
				$data['usersProject'][$key]->activityStartedInLast7Days = $records[0]['activities'];
			}

				## STARTED IN LAST 7 DAYS

				## CHANGE REQUEST IN LAST 7 DAYS
			$sql = "SELECT count(notification_id) as ncount FROM tbl_notification WHERE project_id ='".$project->project_id."' and timeline_status !='void' and date(created_on) > '".$dateBack7Days."'";
			$records = $this->CustomMdl->rawQuery($sql);
			if(!empty($records)){
				$data['usersProject'][$key]->changeRequestInLast7Days = $records[0]['ncount'];
			}
				## CHANGE REQUEST IN LAST 7 DAYS

				## TTS TICKET
			$sql = "SELECT count(tts_task_id) as ncount FROM tbl_tts_task WHERE project_id ='".$project->project_id."' and tts_task_delete_status='no'";
			$records = $this->CustomMdl->rawQuery($sql);
			if(!empty($records)){
				$data['usersProject'][$key]->totalTickets = $records[0]['ncount'];
			}

			$sql = "SELECT count(tts_task_id) as ncount FROM tbl_tts_task WHERE project_id ='".$project->project_id."' and tts_task_status_id=3 and tts_task_delete_status='no'";
			$records = $this->CustomMdl->rawQuery($sql);
			if(!empty($records)){
				$data['usersProject'][$key]->completedTickets = $records[0]['ncount'];
			}

			$sql = "SELECT count(tts_task_id) as ncount FROM tbl_tts_task WHERE project_id ='".$project->project_id."' and tts_task_status_id=2 and tts_task_delete_status='no'";
			$records = $this->CustomMdl->rawQuery($sql);
			if(!empty($records)){
				$data['usersProject'][$key]->delayedTickets = $records[0]['ncount'];
			}

			$sql = "SELECT count(tts_task_id) as ncount FROM tbl_tts_task WHERE project_id ='".$project->project_id."' and tts_task_status_id=1 and tts_task_delete_status='no'";
			$records = $this->CustomMdl->rawQuery($sql);
			if(!empty($records)){
				$data['usersProject'][$key]->ontimeTickets = $records[0]['ncount'];
			}
				## TTS TICKET
				## MOVED FROM DELAYED TO ONTIME AND VICE VERSA
			$sql = "SELECT project_task_activity_id, activity_start_date, activity_end_date, activity_progress FROM tbl_project_task_activity WHERE project_id ='".$project->project_id."' AND (DATE(activity_start_date)>'".$current_date."' OR activity_progress>0)";
			$records = $this->CustomMdl->rawQuery($sql);
			$movedFromDelayedToOntime = 0;
			$movedFromOntimeToDelayed = 0;
			if(!empty($records)){
				foreach($records as $res){
					$acti = new stdClass();
					$acti->activity_start_date = $res['activity_start_date'];
					$acti->activity_end_date =  $res['activity_end_date'];
					$acti->activity_progress = $res['activity_progress'];
					$recordsC = activitySnapshot($acti);
					$recordsCC = json_decode($recordsC);
					if($recordsCC->status == 'ontime'){
						$sqll = "SELECT project_task_activity_id, activity_start_date, activity_end_date, activity_progress,other_details FROM tbl_project_task_activity_log WHERE project_id ='".$project->project_id."' and project_task_activity_id='".$res['project_task_activity_id']."' and created_on > '".$dateBack7Days."'";
						$recordsl = $this->CustomMdl->rawQuery($sqll);
						if(!empty($recordsl)){
							foreach($recordsl as $resL){
								$actiL = new stdClass();
								$actiL->activity_start_date = $resL['activity_start_date'];
								$actiL->activity_end_date =  $resL['activity_end_date'];
								$actiL->activity_progress = $resL['activity_progress'];
								// $recordsL = activitySnapshot($actiL);
								// $recordsLL = json_decode($recordsL);
								$actiL->other_details = json_decode($resL['other_details']);
								//print_data($actiL->other_details->status);
								if(empty($actiL->other_details)){
									$recordsL = activitySnapshot($actiL);
									$recordsLL = json_decode($recordsL);
								}else{
									$recordsLL = new stdClass();
									$recordsLL->status = $actiL->other_details->status;
								}
								if($recordsLL->status == 'delayed'){
									$movedFromDelayedToOntime++;
									break;
								}
							}
						}
					}
					if($recordsCC->status == 'delayed'){

						$sqll = "SELECT project_task_activity_id, activity_start_date, activity_end_date, activity_progress,other_details FROM tbl_project_task_activity_log WHERE project_id ='".$project->project_id."' and project_task_activity_id='".$res['project_task_activity_id']."' and created_on > '".$dateBack7Days."'";
						$recordsl = $this->CustomMdl->rawQuery($sqll);
						if(!empty($recordsl)){
							foreach($recordsl as $resL){
								$actiL = new stdClass();
								$actiL->activity_start_date = $resL['activity_start_date'];
								$actiL->activity_end_date =  $resL['activity_end_date'];
								$actiL->activity_progress = $resL['activity_progress'];
								//print_data();
								$actiL->other_details = json_decode($resL['other_details']);
								//print_data($actiL->other_details->status);
								if(empty($actiL->other_details)){
									$recordsL = activitySnapshot($actiL);
									$recordsLL = json_decode($recordsL);
								}else{
									$recordsLL = new stdClass();
									$recordsLL->status = $actiL->other_details->status;
								}
								
								if($recordsLL->status == 'ontime'){
									//echo "DELAYED";exit;
									$movedFromOntimeToDelayed++;
									break;
								}
							}
						}
					}
				}
			}
			$data['usersProject'][$key]->movedFromDelayedToOntime = $movedFromDelayedToOntime;
			$data['usersProject'][$key]->movedFromOntimeToDelayed = $movedFromOntimeToDelayed;
				## MOVED FROM DELAYED TO ONTIME AND VICE VERSA
			## HIGHLIGHTS
			$images = $this->CommonMdl->getResult('tbl_task_activity_image_log','*' ,['project_id' => $project->project_id], ['col_name' => 'task_activity_image_log_id', 'order' => 'DESC'], 9);
			$data['usersProject'][$key]->images = $images;
		}
		$this->load->view('reportView', $data);
	}
	
	public function export(){
				
		// include_once(FCPATH.'vendor/mpdf/mpdf.php');
		// $mpdf = new Mpdf();
		include_once(FCPATH . 'vendor/mpdf/lib/autoload.php');
		$mpdf = new \Mpdf\Mpdf();
		$allEncryptedCond = (null!=($this->uri->segment(3))) ? decrypt($this->uri->segment(3)) : '';
		$condtitions = explode('##', $allEncryptedCond);
		$data['project_id'] = (isset($condtitions[0])) ? $condtitions[0] : 0;

		$data['physicalProgress'] = $this->projectPhysicalProgress($data['project_id']);
		$data['usersProject'] =  $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		foreach ($data['usersProject'] as $key => $project) {
			if($data['project_id']){
				if($project->project_id!=$data['project_id']){
					unset($data['usersProject'][$key]);
					continue;
				}
			}

			## IS THE LAST PROJECT 
			$data['usersProject'][$key]->isLast = (isset($data['usersProject'][$key+1])) ? 0 : 1;
			## IS THIS LAST PROJECT
			$taskStatus = $this->taskStatus($project->project_id);
			$activityStatus = $this->totalActivity($project->project_id);
			$criticalActivity = $this->criticalActivity($project->project_id);
			
			$data['usersProject'][$key]->taskStatus = $taskStatus;
			$data['usersProject'][$key]->activityStatus = $activityStatus;
			$data['usersProject'][$key]->criticalActivity = $criticalActivity;
			$data['usersProject'][$key]->activityStartedInLast7Days = 0;
			$data['usersProject'][$key]->changeRequestInLast7Days = 0;
			$data['usersProject'][$key]->totalTickets = 0;
			$data['usersProject'][$key]->completedTickets = 0;
			$data['usersProject'][$key]->ontimeTickets = 0;
			$data['usersProject'][$key]->delayedTickets = 0;
			$data['usersProject'][$key]->movedFromDelayedToOntime = 0;
			$data['usersProject'][$key]->movedFromOntimeToDelayed = 0;
			## HIGHLIGHTS
			$data['usersProject'][$key]->current_date = $current_date = date('Y-m-d');
			$data['usersProject'][$key]->dateBack7Days = $dateBack7Days = date('Y-m-d', strtotime('-7 days'));
				## STARTED IN LAST 7 DAYS
			$sql = "SELECT count(project_task_activity_id) as activities FROM tbl_project_task_activity WHERE project_id ='".$project->project_id."' and date(activity_start_date) > '".$dateBack7Days."' and date(activity_start_date) <= '".$current_date."' and activity_delete_status='no'";
			$records = $this->CustomMdl->rawQuery($sql);

			if(!empty($records)){
				$data['usersProject'][$key]->activityStartedInLast7Days = $records[0]['activities'];
			}

				## STARTED IN LAST 7 DAYS

				## CHANGE REQUEST IN LAST 7 DAYS
			$sql = "SELECT count(notification_id) as ncount FROM tbl_notification WHERE project_id ='".$project->project_id."' and timeline_status !='void' and date(created_on) > '".$dateBack7Days."'";
			$records = $this->CustomMdl->rawQuery($sql);
			if(!empty($records)){
				$data['usersProject'][$key]->changeRequestInLast7Days = $records[0]['ncount'];
			}
				## CHANGE REQUEST IN LAST 7 DAYS

				## TTS TICKET
			$sql = "SELECT count(tts_task_id) as ncount FROM tbl_tts_task WHERE project_id ='".$project->project_id."' and tts_task_delete_status='no'";
			$records = $this->CustomMdl->rawQuery($sql);
			if(!empty($records)){
				$data['usersProject'][$key]->totalTickets = $records[0]['ncount'];
			}

			$sql = "SELECT count(tts_task_id) as ncount FROM tbl_tts_task WHERE project_id ='".$project->project_id."' and tts_task_status_id=3 and tts_task_delete_status='no'";
			$records = $this->CustomMdl->rawQuery($sql);
			if(!empty($records)){
				$data['usersProject'][$key]->completedTickets = $records[0]['ncount'];
			}

			$sql = "SELECT count(tts_task_id) as ncount FROM tbl_tts_task WHERE project_id ='".$project->project_id."' and tts_task_status_id=2 and tts_task_delete_status='no'";
			$records = $this->CustomMdl->rawQuery($sql);
			if(!empty($records)){
				$data['usersProject'][$key]->delayedTickets = $records[0]['ncount'];
			}

			$sql = "SELECT count(tts_task_id) as ncount FROM tbl_tts_task WHERE project_id ='".$project->project_id."' and tts_task_status_id=1 and tts_task_delete_status='no'";
			$records = $this->CustomMdl->rawQuery($sql);
			if(!empty($records)){
				$data['usersProject'][$key]->ontimeTickets = $records[0]['ncount'];
			}
				## TTS TICKET
				## MOVED FROM DELAYED TO ONTIME AND VICE VERSA
			$sql = "SELECT project_task_activity_id, activity_start_date, activity_end_date, activity_progress FROM tbl_project_task_activity WHERE project_id ='".$project->project_id."' AND (DATE(activity_start_date)>'".$current_date."' OR activity_progress>0)";
			$records = $this->CustomMdl->rawQuery($sql);
			$movedFromDelayedToOntime = 0;
			$movedFromOntimeToDelayed = 0;
			if(!empty($records)){
				foreach($records as $res){
					$acti = new stdClass();
					$acti->activity_start_date = $res['activity_start_date'];
					$acti->activity_end_date =  $res['activity_end_date'];
					$acti->activity_progress = $res['activity_progress'];
					$recordsC = activitySnapshot($acti);
					$recordsCC = json_decode($recordsC);
					if($recordsCC->status == 'ontime'){
						$sqll = "SELECT project_task_activity_id, activity_start_date, activity_end_date, activity_progress FROM tbl_project_task_activity_log WHERE project_id ='".$project->project_id."' and project_task_activity_id='".$res['project_task_activity_id']."' and created_on > '".$dateBack7Days."'";
						$recordsl = $this->CustomMdl->rawQuery($sqll);
						if(!empty($recordsl)){
							foreach($recordsl as $resL){
								$actiL = new stdClass();
								$actiL->activity_start_date = $resL['activity_start_date'];
								$actiL->activity_end_date =  $resL['activity_end_date'];
								$actiL->activity_progress = $resL['activity_progress'];
								$recordsL = activitySnapshot($actiL);
								$recordsLL = json_decode($recordsL);
								if($recordsLL->status == 'delayed'){
									$movedFromDelayedToOntime++;
									break;
								}
							}
						}
					}
					if($recordsCC->status == 'delayed'){
						$sqll = "SELECT project_task_activity_id, activity_start_date, activity_end_date, activity_progress FROM tbl_project_task_activity_log WHERE project_id ='".$project->project_id."' and project_task_activity_id='".$res['project_task_activity_id']."' and created_on > '".$dateBack7Days."'";
						$recordsl = $this->CustomMdl->rawQuery($sqll);
						if(!empty($recordsl)){
							foreach($recordsl as $resL){
								$actiL = new stdClass();
								$actiL->activity_start_date = $resL['activity_start_date'];
								$actiL->activity_end_date =  $resL['activity_end_date'];
								$actiL->activity_progress = $resL['activity_progress'];
								$recordsL = activitySnapshot($actiL);
								$recordsLL = json_decode($recordsL);
								if($recordsLL->status == 'ontime'){
									$movedFromOntimeToDelayed++;
									break;
								}
							}
						}
					}
				}
			}
			$data['usersProject'][$key]->movedFromDelayedToOntime = $movedFromDelayedToOntime;
			$data['usersProject'][$key]->movedFromOntimeToDelayed = $movedFromOntimeToDelayed;
				## MOVED FROM DELAYED TO ONTIME AND VICE VERSA
			## HIGHLIGHTS
			$images = $this->CommonMdl->getResult('tbl_task_activity_image_log','*' ,['project_id' => $project->project_id], ['col_name' => 'task_activity_image_log_id', 'order' => 'DESC'], 9);
			$data['usersProject'][$key]->images = $images;
		}
		//print_data();
		$html = $this->load->view('reportPDF', $data, true);
		$mpdf->WriteHTML($html);
		//$mpdf->Output();  /* opens in browser */
		$filename = (!$data['project_id']) ? 'Kumbh Mela Project Progress' : $data['physicalProgress'][0]['name'].' Progress';
		$mpdf->Output($filename.'.pdf','D'); /* it downloads the file into the user system, with give name*/
    }

	public function projectPhysicalProgress($project_id=0){
		if($project_id){
			$cond = ['project_type' => 'cv', 'project_status' => 1, 'project_id' => $project_id];
		}else{
			$cond = ['project_type' => 'cv', 'project_status' => 1];
		}
		$projects = $this->CommonMdl->getResult('tbl_project', '*',$cond, ['col_name' => 'project_title', 'order' => 'ASC']);
		$data = [];
		foreach ($projects as $key => $project) {
			$sql = "SELECT MIN(task_start_date) as startPD, MAX(task_end_date) as endPD FROM tbl_project_task WHERE project_task_parent_id=0 AND task_delete_status='no' AND project_id=".$project->project_id;
			$projectDats = $this->CustomMdl->rawQuery($sql);
			if($projectDats[0]['startPD']=="" || $projectDats[0]['endPD']==""){continue;}
			$project->project_start_date = $projectDats[0]['startPD'];
			$project->project_completion_date = $projectDats[0]['endPD'];
			$activityData['completed'] = [];
			$activityData['delayed'] = [];
			$activityData['notstart'] = [];
			$activityData['ontime'] = [];
			$childType = "Stage";
			$totalWeightageActivityProgress = 0;
			$totalWeightageActivityProgressRequired = 0;
			$total_activites_days = 0;
			$maxDelayedBy = 0;
			$maxUpdatedOn = 0;
			$isCriticalDelay = 0;
			$start = 0;
			$end = 0;
			$stages = $this->CommonMdl->getMappedStage($project->project_id);
			//print_data($stages);
			foreach ($stages as $key => $stage) {
				$tasks = $this->CommonMdl->getRow('tbl_project_task', '*', ['project_stage_id' => $stage->project_stage_id, 'task_delete_status' => 'no', 'project_task_parent_id' => '0']);
				if(empty($tasks)){
					continue;
				}
				$sql = "SELECT MIN(activity_start_date) as startD, MAX(activity_end_date) as endD FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_stage_id =".$stage->project_stage_id;
				$records = $this->CustomMdl->rawQuery($sql);
				if(!empty($records)){
					$startD = $records[0]['startD'];
					$endD = $records[0]['endD'];
					$total_activites_days = $total_activites_days + getDaysBetween2Dates(date('Y-m-d', strtotime($startD)), date('Y-m-d', strtotime($endD)));
				}else{
					$startD = 0;
					$endD = 0;
					$total_activites_days = 0;
				}
				$taskData = stageProgress($stage, $project);
				//print_data($taskData);
				$activityData['completed'] = array_merge($activityData['completed'], $taskData['child']['completed']);
				$activityData['delayed'] = array_merge($activityData['delayed'], $taskData['child']['delayed']);
				$activityData['notstart'] = array_merge($activityData['notstart'], $taskData['child']['notstart']);
				$activityData['ontime'] = array_merge($activityData['ontime'], $taskData['child']['ontime']);
				if($taskData['maxUpdatedOn']>$maxUpdatedOn){
					$maxUpdatedOn = $taskData['maxUpdatedOn'];
				}
				if($taskData['isCriticalDelay']){
					$isCriticalDelay = $isCriticalDelay + $taskData['isCriticalDelay'];
				}
				//print_data($taskData);
				$stage->physicalProgress = $taskData;
				
				//print_data($taskData);
				$totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);
				$totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);
				$stage->totalWeightageProgress = $totalWeightageProgress;
				$daysToCompleteActivity = getDaysBetween2Dates($startD, $endD);
				$weightageActivity = ($stage->project_stage_weighted) ? $stage->project_stage_weighted/100 : $stage->project_stage_weighted;
				$weightageActivityProgress = $totalWeightageProgress * $weightageActivity;
				$totalWeightageProgress = $totalWeightageProgress + $weightageActivityProgress;
				$totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;
				
				## CALCULATION OF REQUIRED %
				$avgWeightageProgress = ($stage->totalWeightageProgress) ? $stage->totalWeightageProgress : 0;
				$avgWeightageProgress = ($avgWeightageProgress>100) ? 100 : $avgWeightageProgress;
				## CALCULATION OF REQUIRED %
				$daysDiffWithEndDate = getDaysBetween2Dates($startD, $endD);
				$daysDiffWithCurrentDate = getDaysBetween2Dates($startD, date('Y-m-d'));
				$percentageRequiredInOneDay = 0;
				if($daysDiffWithEndDate){
					$percentageRequiredInOneDay = 100/$daysDiffWithEndDate;
				}
				$requiredPercentage = $totalWeightageRequired;
				$requiredPercentage = ($requiredPercentage<0) ? 0 : $requiredPercentage;
				$diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
				$totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + $requiredPercentage * $weightageActivity;
				## NEW
				$daysDelayedOrBefore = 0;
				if($percentageRequiredInOneDay){
					$daysDelayedOrBefore = round($diffrenceInProgress/$percentageRequiredInOneDay);
				}
				$taskDelayedBy = 0;
				if($daysDelayedOrBefore>0){
					$delayedByLabel = "Approx. Delayed by :";
					$taskDelayedBy = $daysDelayedOrBefore;
					$unit = " days";
					// if(strtotime($task->task_end_date)<strtotime(date('Y-m-d'))){
						if($maxDelayedBy<$taskData['maxDelayedBy']){
							$maxDelayedBy = $taskData['maxDelayedBy'];
						}
					// }
				}else{
					$delayedByLabel = "Ahead by :";
					$taskDelayedBy = $daysDelayedOrBefore * (-1);
					$unit = " days";
				}
				if($avgWeightageProgress==100){
					$delayedByLabel = "";
					$taskDelayedBy = "";
					$unit = "";
				}
				$stage->avgWeightageProgress = $avgWeightageProgress;
				$stage->diffrenceInProgress = $diffrenceInProgress;
				$stage->taskDelayedBy = $taskDelayedBy;
				## CALCULATION OF REQUIRED %
				## STATUS OF TASK
				$current_date = date('Y-m-d');
				
				if($taskDelayedBy && $avgWeightageProgress!=100 && $diffrenceInProgress>0){
					$currentTaskStatus = "delayed";
					$color = getStatusColor("delayed");
					//array_push($activityData['delayed'], $stage);
				}else if($avgWeightageProgress==100){
					$currentTaskStatus = "completed";
					$color = getStatusColor("completed");
					//array_push($activityData['completed'], $stage);
				}else if($avgWeightageProgress<100 && (strtotime($endD) < strtotime($current_date))){
					$currentTaskStatus = "delayed";
					$color = getStatusColor("delayed");
					//array_push($activityData['delayed'], $stage);
				}else if($avgWeightageProgress==0 && (strtotime($startD) > strtotime($current_date))){
					$currentTaskStatus = "notstart";
					$color = getStatusColor("notstart");
					//array_push($activityData['notstart'], $stage);
				}else if($avgWeightageProgress<100 && (strtotime($endD) >= strtotime($current_date))){
					$currentTaskStatus = "ontime";
					$color = getStatusColor("ontime");
					//array_push($activityData['ontime'], $stage);
				}
			}
			$totalWeightageRequired = round(($totalWeightageActivityProgressRequired), 2);
			$totalWeightageProgress = round(($totalWeightageActivityProgress), 2);
			## CALCULATION OF REQUIRED %
			$avgWeightageProgress = ($totalWeightageProgress) ? $totalWeightageProgress : 0;
			## CALCULATION OF REQUIRED %
			$daysDiffWithEndDate = getDaysBetween2Dates($project->project_start_date, $project->project_completion_date);
			$daysDiffWithCurrentDate = getDaysBetween2Dates($project->project_start_date, date('Y-m-d'));
			$percentageRequiredInOneDay = 0;
			if($daysDiffWithEndDate){
				$percentageRequiredInOneDay = 100/$daysDiffWithEndDate;
			}
			$requiredPercentage = $totalWeightageRequired;
			$requiredPercentage = ($requiredPercentage<0) ? 0 : $requiredPercentage;
			$diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
			## NEW
			$daysDelayedOrBefore = 0;
			if($percentageRequiredInOneDay){
				$daysDelayedOrBefore = ceil($diffrenceInProgress/$percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;
			if($daysDelayedOrBefore>0){
				$delayedByLabel = "Approx. Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days<br/>";
				if($maxDelayedBy==0){
					$expectedEndDateLabel = "Expected End Date :";
					$expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date. ' + '.$taskDelayedBy.' days'));
				}else{
					// $expectedEndDateLabel = "Expected End Date :";
					//$expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy'])."<br/>";
					$expectedEndDateLabel = "Expected End Date :";
					if(strtotime($project->project_completion_date)<$maxDelayedBy){
						$expectedEndDateValue = Date('M j, Y', $maxDelayedBy);
					}else{
						$expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date));
					}
				}
			}else{
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = ($taskDelayedBy!=0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
				$unit = " days<br/>";
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date. ' - '.$taskDelayedBy.' days'));
			}
			
			if($avgWeightageProgress==100){
				// $delayedByLabel = "Completed On :";
				// $taskDelayedBy = date('Y-m-d', $task->completed_date);
				$delayedByLabel = "";
				$taskDelayedBy = "";
				$unit = "";
				$expectedEndDateLabel = "";
				$expectedEndDateValue = "";
			}
			## CALCULATION OF REQUIRED %
			## STATUS OF TASK
			$current_date = date('Y-m-d');
			
			if($taskDelayedBy && $avgWeightageProgress!=100 && $diffrenceInProgress>0){
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
			}else if($avgWeightageProgress==100){
				$currentTaskStatus = "completed";
				$color = getStatusColor("completed");
			}else if($avgWeightageProgress<100 && (strtotime($project->project_completion_date) < strtotime($current_date))){
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");	
			}else if($avgWeightageProgress==0 && (strtotime($project->project_start_date) > strtotime($current_date))){
				$currentTaskStatus = "notstart";
				$color = getStatusColor("notstart");
				// $expectedEndDateLabel = "Expected End Date : ";
				// $expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date));
				$expectedEndDateValue = "";
				$expectedEndDateLabel = "";
	
			}else if($avgWeightageProgress<100 && (strtotime($project->project_start_date) >= strtotime($current_date))){
				$currentTaskStatus = "ontime";
				$color = getStatusColor("ontime");
			}
			$taskData['isCriticalDelay'] = $isCriticalDelay;
			$activityLabel = "Activity";
			if($taskData['isCriticalDelay']>1){
				$activityLabel = "Activities";
			}
			if($currentTaskStatus=='delayed' && $taskData['isCriticalDelay']){
				$delayReason = "<br/><b>Reason For Delay : </b> Actual Progress and ".$taskData['isCriticalDelay']." Critical ".$activityLabel." Delayed";
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
			}else if($taskData['isCriticalDelay']){
				//print_data($taskData);
				$delayReason = "<br/><b>Reason For Delay : </b> ".$taskData['isCriticalDelay']." Critical ".$activityLabel." Delayed";
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
			}else if($currentTaskStatus=='delayed'){
				//print_data($taskData);
				$delayReason = "<br/><b>Reason For Delay : </b> Actual Progress Delayed";
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
			}else{
				$delayReason = "";
			}
			$finalUserProject = [];
			$usersProject = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
			foreach ($usersProject as $key => $p) {
				array_push($finalUserProject, $p->project_id);
			}
			//CHILD TASKS OR ACTIVITY
			$per = str_replace('.00', '',number_format($avgWeightageProgress, 2, '.', ''));
			$text = $per."% (Start: ". date('M j,Y', strtotime($project->project_start_date)).",  End Date: ".date('M j,Y', strtotime($project->project_completion_date)).')';

			if($avgWeightageProgress<$requiredPercentage){
				$stops = [
					[0, 'green'],
					[0.5, 'red'],
					[1, 'red']
					// [($avgWeightageProgress/100), "green"], 
					// [($requiredPercentage/100), 'red'],
					// [(($avgWeightageProgress + $diffrenceInProgress)/100)+0.01, 'gray']
				];
			}else{
				$stops = [
					// [$requiredPercentage/100, 'green'],
					// [$avgWeightageProgress/100, 'blue'], 
					// [($avgWeightageProgress/100)+0.01, 'gray']
				];
			}
			$colorConfig = [
				"linearGradient" => ["x1" => 0, "y1" => 0, "x2" => 1, "y2" => 0] ,
				"stops" => $stops,
			];
			$dataArray = array(
				"p_id" => $project->project_id,
				"hasAccess" => (in_array($project->project_id, $finalUserProject)) ? 1 : 0,
                "name" => $project->project_title,
                "start" => strtotime($project->project_start_date)*1000,
                "end" => strtotime($project->project_completion_date)*1000,
                //"completed" => ["amount" => $avgWeightageProgress/100, "fill" => "#34c38f"],
                "completed" => $avgWeightageProgress/100,
                "text" => $text,
                "childType" => $childType,
                'lastModified' => ($maxUpdatedOn) ? date('M j,Y', $maxUpdatedOn) : 'NA',
                'weightageProgress' => round($avgWeightageProgress, 2),
                "actualProgress" => $avgWeightageProgress,
                "requiredPercentage" => $requiredPercentage,
                "diffrenceInProgress" => ($expectedEndDateLabel=="") ? $diffrenceInProgress."%" : $diffrenceInProgress."%<br/>",
                "delayedByLabel" => $delayedByLabel,
                "taskDelayedBy" => $taskDelayedBy.$unit,
                "expectedEndDateLabel" => $expectedEndDateLabel,
                "expectedEndDateValue" => $expectedEndDateValue,
                "status" => $currentTaskStatus,
                "color" => $color,
                //"color" =>  $colorConfig,
                        
                "delayReason" => $delayReason,
                "delayedChild" => $activityData['delayed'],
                "completedChild" => $activityData['completed'],
                "ontimeChild" => $activityData['ontime'],
                "notstartedChild" => $activityData['notstart'],
                'child' => $activityData,
                "childStatusLabel" => "Task Status:",
                "childStatus" => "Not Started ".count($activityData['notstart']).", On Time ".count($activityData['ontime']).", Delayed ".count($activityData['delayed']).", Completed ".count($activityData['completed'])
            );
            array_push($data, $dataArray);
		}
		return $data;		
	}

	public function taskStatus($project_id){
		$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*',["project_task_parent_id" => 0, "project_id" => $project_id, "task_delete_status" => "no"]);	
		// echo "<pre>";
		// print_r($data['totalTask']);exit;
		$not_startedTaskArr = [];	
		$on_timeTaskArr = [];	
		$completedTaskArr = [];	
		$delayedTaskArr = [];
		$delayedTaskArrCritical = [];
		foreach ($totalTaskArr as $key => $task) {
			$dataS = taskSnapshot($task, '');
			$task->progress = $dataS['totalWeightageActivityProgress'];
			## CALCULATION OF REQUIRED %
			$daysDiffWithEndDate = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
			$daysDiffWithCurrentDate = getDaysBetween2Dates($task->task_start_date, date('Y-m-d'));
			$percentageRequiredInOneDay = 0;
			if($daysDiffWithEndDate){
				$percentageRequiredInOneDay = 100/$daysDiffWithEndDate;
			}
			$requiredPercentage = $dataS['totalWeightageActivityProgressRequired'];
			$task->requiredPercentage = $requiredPercentage = ($requiredPercentage<0) ? 0 : $requiredPercentage;
			$task->diffrenceInProgress = $diffrenceInProgress = round(($requiredPercentage - $task->progress), 2);
			$daysDelayedOrBefore = 0;
			if($percentageRequiredInOneDay){
				$daysDelayedOrBefore = ceil($diffrenceInProgress/$percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;
			if($daysDelayedOrBefore>0){
				$delayedByLabel = "Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days";
			}else{
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = ($taskDelayedBy!=0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
				$unit = " days";
			}
			//echo json_encode($task);echo "<br/>";
			$task->taskDelayedBy = $taskDelayedBy;
			## CALCULATION OF REQUIRED %
			//print_data($task);
			$current_date = date('Y-m-d');
			if($taskDelayedBy && $task->progress!=100 && $diffrenceInProgress>0){
				$task->currentTaskStatus = "delayed";
				$task->color = getStatusColor("delayed");
				array_push($delayedTaskArr, (array)$task);
			}else if($task->progress==100){
				$task->currentTaskStatus = "completed";
				$task->color = getStatusColor("completed");
				array_push($completedTaskArr, (array)$task);
			}else if($task->progress<100 && (strtotime($task->task_end_date) < strtotime($current_date)) && $diffrenceInProgress>0){
				$task->currentTaskStatus = "delayed";
				$task->color = getStatusColor("delayed");
				//array_push($data['delayedTaskArr'], (array)$task);
				array_push($delayedTaskArr, (array)$task);
				
			}else if($task->progress==0 && (strtotime($task->task_start_date) > strtotime($current_date))){
				$task->currentTaskStatus = "notstart";
				$task->color = getStatusColor("notstart");
				array_push($not_startedTaskArr, (array)$task);
				
			}else if($task->progress<100 && (strtotime($task->task_end_date) >= strtotime($current_date))){
				$task->currentTaskStatus = "ontime";
				$task->color = getStatusColor("ontime");
				if($dataS['isCriticalDelay']){
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					array_push($delayedTaskArrCritical, (array)$task);
				}else{
					array_push($on_timeTaskArr, (array)$task);
				}
				
			}
		}

		$data['notstart'] = $not_startedTaskArr;
		$data['ontime'] = $on_timeTaskArr;
		$data['completed'] = $completedTaskArr;
		$data['delayed'] = $delayedTaskArr;
		$data['criticalDelay'] = $delayedTaskArrCritical;
		$data['totalTaskArr'] = $totalTaskArr;

		return $data;
	}
	public function totalActivity($project_id = 0){
		$data['total_activity'] = $this->CommonMdl->fetchNumRows('tbl_project_task_activity', array('project_id'=>$project_id,'activity_delete_status'=>'no'));
		$activities = $this->CommonMdl->getResult('tbl_project_task_activity', '*', array('project_id' => $project_id,'activity_delete_status'=>'no'));
		$data['enc_project_id'] = encrypt($project_id);
		$data['completed'] = [];
		$data['delayed'] = [];
		$data['notstart'] = [];
		$data['ontime'] = [];
		$totalDays = 0;
		$totalWeightageProgress=0;
		foreach ($activities as $key => $activity) {
			$totalDays = $totalDays + getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
			$activity->actualProgress = $activity->activity_progress;
			$daysToComplete = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
			$weightage = ($daysToComplete/$totalDays);
			$activity->weightage = $weightage;
			$activity->weightageProgress = $activity->actualProgress * $weightage;
			$totalWeightageProgress = $totalWeightageProgress + $activity->weightageProgress;
			## CALCULATION OF REQUIRED %
			$daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
			$daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, date('Y-m-d'));
			$percentageRequiredInOneDay = 0;
			if($daysDiffWithEndDate){
				$percentageRequiredInOneDay = 100/$daysDiffWithEndDate;
			}
			$requiredPercentage = (round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2)>100) ? 100 : round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2);
			if($requiredPercentage<0){
				$requiredPercentage = 0;
			}
			$diffrenceInProgress = round(($requiredPercentage - $activity->actualProgress), 2);
			$daysDelayedOrBefore = 0;
			if($percentageRequiredInOneDay){
				$daysDelayedOrBefore = ceil($diffrenceInProgress/$percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;
			// if($daysDelayedOrBefore>=1){
			// 	$taskDelayedBy = $daysDelayedOrBefore;
			// }
			if($daysDelayedOrBefore>0){
				$delayedByLabel = "Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days<br/>";
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($activity->activity_end_date. ' + '.$taskDelayedBy.' days'))."<br/>";
			}else{
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = ($taskDelayedBy!=0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
				$unit = " days<br/>";
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($activity->activity_end_date. ' - '.$taskDelayedBy.' days'))."<br/>";
			}
			if($activity->actualProgress==100){
				$delayedByLabel = "Completed On :";
				$taskDelayedBy = date('Y-m-d', strtotime($activity->activity_completed_on));
				$unit = "";
			}
			$activity->taskDelayedBy = $taskDelayedBy;
			## CALCULATION OF REQUIRED %
			## STATUS OF TASK
			$current_date = date('Y-m-d');
			// if($diffrenceInProgress<0){
			// 	echo $activity->actualProgress;exit;
			// }
			if($taskDelayedBy && $activity->actualProgress!=100 && $diffrenceInProgress>0){
				$activity->status = "delayed";
				$activity->color = getStatusColor("delayed");
				array_push($data['delayed'], $activity);
			}else if($activity->actualProgress==100){
				$activity->status = "completed";
				$activity->color = getStatusColor("completed");
				array_push($data['completed'], $activity);
			}else if($activity->actualProgress<100 && (strtotime($activity->activity_end_date) < strtotime($current_date))){
				$activity->status = "delayed";
				$activity->color = getStatusColor("delayed");
				array_push($data['delayed'], $activity);
			}else if($activity->actualProgress==0 && (strtotime($activity->activity_start_date) > strtotime($current_date))){
				$activity->status = "Not start";
				$delayedByLabel = "";
				$taskDelayedBy = "";
				$unit = "";
				$expectedEndDateLabel = "";
				$expectedEndDateValue = "";
				$activity->color = getStatusColor("notstart");
				array_push($data['notstart'], $activity);
			}else if($activity->actualProgress<100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))){
				$activity->status = "ontime";
				$activity->color = getStatusColor("ontime");
				array_push($data['ontime'], $activity);
			}
				
		}
		return $data;
			
	}
	public function criticalActivity($project_id = 0){
		$data['total_activity'] = $this->CommonMdl->fetchNumRows('tbl_project_task_activity', array('project_id'=>$project_id,'activity_delete_status'=>'no', 'activity_critical'=>'yes'));
		$activities = $this->CommonMdl->getResult('tbl_project_task_activity', '*', array('project_id' => $project_id,'activity_delete_status'=>'no', 'activity_critical'=>'yes'));
		$data['enc_project_id'] = encrypt($project_id);
		$data['completed'] = [];
		$data['delayed'] = [];
		$data['notstart'] = [];
		$data['ontime'] = [];
				$totalDays = 0;
		$totalWeightageProgress=0;
		foreach ($activities as $key => $activity) {
			$totalDays = $totalDays + getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
			$activity->actualProgress = $activity->activity_progress;
			$daysToComplete = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
			$weightage = ($daysToComplete/$totalDays);
			$activity->weightage = $weightage;
			$activity->weightageProgress = $activity->actualProgress * $weightage;
			$totalWeightageProgress = $totalWeightageProgress + $activity->weightageProgress;
			## CALCULATION OF REQUIRED %
			$daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
			$daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, date('Y-m-d'));
			$percentageRequiredInOneDay = 0;
			if($daysDiffWithEndDate){
				$percentageRequiredInOneDay = 100/$daysDiffWithEndDate;
			}
			$requiredPercentage = (round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2)>100) ? 100 : round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2);
			if($requiredPercentage<0){
				$requiredPercentage = 0;
			}
			$diffrenceInProgress = round(($requiredPercentage - $activity->actualProgress), 2);
			$daysDelayedOrBefore = 0;
			if($percentageRequiredInOneDay){
				$daysDelayedOrBefore = ceil($diffrenceInProgress/$percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;
			// if($daysDelayedOrBefore>=1){
			// 	$taskDelayedBy = $daysDelayedOrBefore;
			// }
			if($daysDelayedOrBefore>0){
				$delayedByLabel = "Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days<br/>";
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($activity->activity_end_date. ' + '.$taskDelayedBy.' days'))."<br/>";
			}else{
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = ($taskDelayedBy!=0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
				$unit = " days<br/>";
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($activity->activity_end_date. ' - '.$taskDelayedBy.' days'))."<br/>";
			}
			if($activity->actualProgress==100){
				$delayedByLabel = "Completed On :";
				$taskDelayedBy = date('Y-m-d', strtotime($activity->activity_completed_on));
				$unit = "";
			}
			$activity->taskDelayedBy = $taskDelayedBy;
			## CALCULATION OF REQUIRED %
			## STATUS OF TASK
			$current_date = date('Y-m-d');
			// if($diffrenceInProgress<0){
			// 	echo $activity->actualProgress;exit;
			// }
			if($taskDelayedBy && $activity->actualProgress!=100 && $diffrenceInProgress>0){
				$activity->status = "delayed";
				$activity->color = getStatusColor("delayed");
				array_push($data['delayed'], $activity);
			}else if($activity->actualProgress==100){
				$activity->status = "completed";
				$activity->color = getStatusColor("completed");
				array_push($data['completed'], $activity);
			}else if($activity->actualProgress<100 && (strtotime($activity->activity_end_date) < strtotime($current_date))){
				$activity->status = "delayed";
				$activity->color = getStatusColor("delayed");
				array_push($data['delayed'], $activity);
			}else if($activity->actualProgress==0 && (strtotime($activity->activity_start_date) > strtotime($current_date))){
				$activity->status = "Not start";
				$delayedByLabel = "";
				$taskDelayedBy = "";
				$unit = "";
				$expectedEndDateLabel = "";
				$expectedEndDateValue = "";
				$activity->color = getStatusColor("notstart");
				array_push($data['notstart'], $activity);
			}else if($activity->actualProgress<100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))){
				$activity->status = "ontime";
				$activity->color = getStatusColor("ontime");
				array_push($data['ontime'], $activity);
			}
				
		}
		$data['total_critical'] = count($data['completed']) + count($data['delayed']) + count($data['notstart']) + count($data['ontime']);
		return $data;
			
	}

		public function reportProgressPdf(){
			include_once(FCPATH . 'vendor/mpdf/lib/autoload.php');
			$mpdf = new \Mpdf\Mpdf();
			$data=array();
			$html = $this->load->view('report_progress_pdf',$data, true);
			$mpdf->WriteHTML($html);
			
			$mpdf->Output($filename.'.pdf','I'); /* it downloads the file into the user system, with give name*/
		}
}