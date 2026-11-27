<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

defined('BASEPATH') oR exit('Not direct script access allowed');
class  Reports extends MY_Controller{
	public function __construct(){
		ini_set('memory_limit', -1);
		parent:: __Construct();
		if(!$this->session->userdata('cv_user_id')){
			redirect('login');
		}
		$this->load->model('CustomMdl');
		isUserLoggedIn();
	}



	public function by_tparty(){
		$this->load->view('reports/reportBytpartyView');
	}

	public function by_weekly(){
		$this->load->view('reports/reportByweeklyView');
	}


	public function filter_prolist()
	{
		$projectArr=array();
		$html = '';
		$dpt_id = trim($_POST['dpt_id']);
		if($dpt_id !=0 && $dpt_id !=''){
			$projectArr = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dpt_id);
		}else{
			$projectArr = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		}
		if(!empty($projectArr)){
			$html = '<option value="">Select Project</option>';
			foreach($projectArr as $dataVal){
				$dataVal = (object)$dataVal;
				$html .= '<li class="procls" data-pro_id="'. $dataVal->project_id .'"><a href="javascript:void(0)">'. $dataVal->project_title .'</a></li>';
				$html .= '<option value="'. $dataVal->project_id .'">'. $dataVal->project_title .'</option>';

			}
		}else{
			$html = '<option value="">Project not found </option>';
		}

		$html .= '';
		echo $html;
	}

	public function projectPhysicalProgress($project_id = 0, $department_id = 0) {
        if ($project_id) {
            $cond = ['project_type' => 'cv', 'project_status' => 1, 'project_id' => $project_id];
        } else {
            $cond = ['project_type' => 'cv', 'project_status' => 1];
        }
        if ($department_id) {
            $projects = $this->CommonMdl->rawQueryObj("SELECT * FROM tbl_project WHERE project_status=1 AND project_department_id=$department_id");
        } else {
            $projects = $this->CommonMdl->getResult('tbl_project', '*', $cond);
        }
        if (empty($projects)) {
            $projects = array();
        }

        $data = [];
        foreach ($projects as $key => $project) {
            $sql = "SELECT MIN(task_start_date) as startPD, MAX(task_end_date) as endPD FROM tbl_project_task WHERE project_task_parent_id=0 AND task_delete_status='no' AND project_id=" . $project->project_id;
            $projectDats = $this->CustomMdl->rawQuery($sql);
            if ($projectDats[0]['startPD'] == "" || $projectDats[0]['endPD'] == "") {
                continue;
            }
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
            // print_data($stages);
            foreach ($stages as $key => $stage) {
                $tasks = $this->CommonMdl->getRow('tbl_project_task', '*', ['project_stage_id' => $stage->project_stage_id, 'task_delete_status' => 'no', 'project_task_parent_id' => '0']);
                if (empty($tasks)) {
                    continue;
                }

                $sql = "SELECT MIN(activity_start_date) as startD, MAX(activity_end_date) as endD FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_stage_id =" . $stage->project_stage_id;
                $records = $this->CustomMdl->rawQuery($sql);
				// echo $sql;die;
                if (!empty($records)) {
                    $startD = $records[0]['startD'];
                    $endD = $records[0]['endD'];
                    $total_activites_days = $total_activites_days + getDaysBetween2Dates(date('Y-m-d', @strtotime($startD)), date('Y-m-d', @strtotime($endD)));
                } else {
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
                if ($taskData['maxUpdatedOn'] > $maxUpdatedOn) {
                    $maxUpdatedOn = $taskData['maxUpdatedOn'];
                }
                if ($taskData['isCriticalDelay']) {
                    $isCriticalDelay = $isCriticalDelay + $taskData['isCriticalDelay'];
                }
                //print_data($taskData);
                $stage->physicalProgress = $taskData;

                //print_data($taskData);
                $totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);
                $totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);
                $stage->totalWeightageProgress = $totalWeightageProgress;
                $daysToCompleteActivity = getDaysBetween2Dates($startD, $endD);
                $weightageActivity = ($stage->project_stage_weighted) ? $stage->project_stage_weighted / 100 : $stage->project_stage_weighted;
                $weightageActivityProgress = $totalWeightageProgress * $weightageActivity;
                $totalWeightageProgress = $totalWeightageProgress + $weightageActivityProgress;
                $totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;

                ## CALCULATION OF REQUIRED %
                $avgWeightageProgress = ($stage->totalWeightageProgress) ? $stage->totalWeightageProgress : 0;
                $avgWeightageProgress = ($avgWeightageProgress > 100) ? 100 : $avgWeightageProgress;
                ## CALCULATION OF REQUIRED %
                $daysDiffWithEndDate = getDaysBetween2Dates($startD, $endD);
                $daysDiffWithCurrentDate = getDaysBetween2Dates($startD, date('Y-m-d'));
                $percentageRequiredInOneDay = 0;
                if ($daysDiffWithEndDate) {
                    $percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
                }
                $requiredPercentage = $totalWeightageRequired;
                $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
                $diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
                $totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + $requiredPercentage * $weightageActivity;
                ## NEW
                $daysDelayedOrBefore = 0;
                if ($percentageRequiredInOneDay) {
                    $daysDelayedOrBefore = round($diffrenceInProgress / $percentageRequiredInOneDay);
                }
                $taskDelayedBy = 0;
                if ($daysDelayedOrBefore > 0) {
                    $delayedByLabel = "Approx. Delayed by :";
                    $taskDelayedBy = $daysDelayedOrBefore;
                    $unit = " days";
                    // if(@strtotime($task->task_end_date)<@strtotime(date('Y-m-d'))){
                    if ($maxDelayedBy < $taskData['maxDelayedBy']) {
                        $maxDelayedBy = $taskData['maxDelayedBy'];
                    }
                    // }
                } else {
                    $delayedByLabel = "Ahead by :";
                    $taskDelayedBy = $daysDelayedOrBefore * (-1);
                    $unit = " days";
                }
                if ($avgWeightageProgress == 100) {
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

                if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
                    $currentTaskStatus = "delayed";
                    $color = getStatusColor("delayed");
                    //array_push($activityData['delayed'], $stage);
                } else if ($avgWeightageProgress == 100) {
                    $currentTaskStatus = "completed";
                    $color = getStatusColor("completed");
                    //array_push($activityData['completed'], $stage);
                } else if ($avgWeightageProgress < 100 && (@strtotime($endD) < @strtotime($current_date))) {
                    $currentTaskStatus = "delayed";
                    $color = getStatusColor("delayed");
                    //array_push($activityData['delayed'], $stage);
                } else if ($avgWeightageProgress == 0 && (@strtotime($startD) > @strtotime($current_date))) {
                    $currentTaskStatus = "notstart";
                    $color = getStatusColor("notstart");
                    //array_push($activityData['notstart'], $stage);
                } else if ($avgWeightageProgress < 100 && (@strtotime($endD) >= @strtotime($current_date))) {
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
            if ($daysDiffWithEndDate) {
                $percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
            }
            $requiredPercentage = $totalWeightageRequired;
            $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
            $diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
            ## NEW
            $daysDelayedOrBefore = 0;
            if ($percentageRequiredInOneDay) {
                $daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
            }
            $taskDelayedBy = 0;
            if ($daysDelayedOrBefore > 0) {
                $delayedByLabel = "Approx. Delayed by :";
                $taskDelayedBy = $daysDelayedOrBefore;
                $unit = " days<br/>";
                if ($maxDelayedBy == 0) {
                    $expectedEndDateLabel = "Expected End Date :";
                    $expectedEndDateValue = Date('M j, Y', @strtotime($project->project_completion_date . ' + ' . $taskDelayedBy . ' days'));
                } else {
                    // $expectedEndDateLabel = "Expected End Date :";
                    //$expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy'])."<br/>";
                    $expectedEndDateLabel = "Expected End Date :";
                    if (@strtotime($project->project_completion_date) < $maxDelayedBy) {
                        $expectedEndDateValue = Date('M j, Y', $maxDelayedBy);
                    } else {
                        $expectedEndDateValue = Date('M j, Y', @strtotime($project->project_completion_date));
                    }
                }
            } else {
                $delayedByLabel = "Ahead by :";
                $taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
                $unit = " days<br/>";
                $expectedEndDateLabel = "Expected End Date :";
                $expectedEndDateValue = Date('M j, Y', @strtotime($project->project_completion_date . ' - ' . $taskDelayedBy . ' days'));
            }

            if ($avgWeightageProgress == 100) {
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

            if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
                $currentTaskStatus = "delayed";
                $color = getStatusColor("delayed");
            } else if ($avgWeightageProgress == 100) {
                $currentTaskStatus = "completed";
                $color = getStatusColor("completed");
            } else if ($avgWeightageProgress < 100 && (@strtotime($project->project_completion_date) < @strtotime($current_date))) {
                $currentTaskStatus = "delayed";
                $color = getStatusColor("delayed");
            } else if ($avgWeightageProgress == 0 && (@strtotime($project->project_start_date) > @strtotime($current_date))) {
                $currentTaskStatus = "notstart";
                $color = getStatusColor("notstart");
                // $expectedEndDateLabel = "Expected End Date : ";
                // $expectedEndDateValue = Date('M j, Y', @strtotime($project->project_completion_date));
                $expectedEndDateValue = "";
                $expectedEndDateLabel = "";
            } else if ($avgWeightageProgress < 100 && (@strtotime($project->project_start_date) >= @strtotime($current_date))) {
                $currentTaskStatus = "ontime";
                $color = getStatusColor("ontime");
            }
            $taskData['isCriticalDelay'] = $isCriticalDelay;
            $activityLabel = "Activity";
            if ($taskData['isCriticalDelay'] > 1) {
                $activityLabel = "Activities";
            }
            if (@$currentTaskStatus == 'delayed' && $taskData['isCriticalDelay']) {
                $delayReason = "<br/><b>Reason For Delay : </b> Actual Progress and " . $taskData['isCriticalDelay'] . " Critical " . $activityLabel . " Delayed";
                $currentTaskStatus = "delayed";
                $color = getStatusColor("delayed");
            } else if ($taskData['isCriticalDelay']) {
                //print_data($taskData);
                $delayReason = "<br/><b>Reason For Delay : </b> " . $taskData['isCriticalDelay'] . " Critical " . $activityLabel . " Delayed";
                $currentTaskStatus = "delayed";
                $color = getStatusColor("delayed");
            } else if (@$currentTaskStatus == 'delayed') {
                //print_data($taskData);
                $delayReason = "<br/><b>Reason For Delay : </b> Actual Progress Delayed";
                $currentTaskStatus = "delayed";
                $color = getStatusColor("delayed");
            } else {
                $delayReason = "";
            }
            $finalUserProject = [];
            $usersProject = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
            foreach ($usersProject as $key => $p) {
                array_push($finalUserProject, $p->project_id);
            }
            //CHILD TASKS OR ACTIVITY
            $per = str_replace('.00', '', number_format($avgWeightageProgress, 2, '.', ''));
            $text = $per . "% (Start: " . date('M j,Y', @strtotime($project->project_start_date)) . ",  End Date: " . date('M j,Y', @strtotime($project->project_completion_date)) . ')';
            $dataArray = array(
                "p_id" => $project->project_id,
                "hasAccess" => (in_array($project->project_id, $finalUserProject)) ? 1 : 0,
                "name" => $project->project_title,
                "start" => @strtotime($project->project_start_date) * 1000,
                "end" => @strtotime($project->project_completion_date) * 1000,
                "completed" => $avgWeightageProgress / 100,
                "text" => $text,
                "childType" => $childType,
                'lastModified' => ($maxUpdatedOn) ? date('M j,Y', $maxUpdatedOn) : 'NA',
                'weightageProgress' => round($avgWeightageProgress, 2),
                "actualProgress" => $avgWeightageProgress,
                "requiredPercentage" => $requiredPercentage,
                "diffrenceInProgress" => ($expectedEndDateLabel == "") ? number_format($diffrenceInProgress, 2) . "%" : number_format($diffrenceInProgress, 2) . "%<br/>",
                "delayedByLabel" => $delayedByLabel,
                "taskDelayedBy" => $taskDelayedBy . $unit,
                "expectedEndDateLabel" => $expectedEndDateLabel,
                "expectedEndDateValue" => $expectedEndDateValue,
                "status" => @$currentTaskStatus,
                //"color" => @$color,
                "color" => ($avgWeightageProgress > $requiredPercentage) ? getStatusColor("ontime") : @$color,
                "delayReason" => $delayReason,
                "delayedChild" => $activityData['delayed'],
                "completedChild" => $activityData['completed'],
                "ontimeChild" => $activityData['ontime'],
                "notstartedChild" => $activityData['notstart'],
                'child' => $activityData,
                "childStatusLabel" => "Task Status:",
                "childStatus" => "Not Started " . count($activityData['notstart']) . ", On Time " . count($activityData['ontime']) . ", Delayed " . count($activityData['delayed']) . ", Completed " . count($activityData['completed']),
				"expected_completion_date"=>$project->project_completion_date
            );
            array_push($data, $dataArray);
        }
        return $data;
    }



	// Department reports---------------------------
	public function by_department(){
		$data = array();
		//$data['departmentList'] = $this->CommonMdl->getResult('tbl_agency',$clms='*',array('agency_status'=>1, 'agency_role_id'=>4),array('col_name'=>'agency_name','order'=>'asc'));
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		$dpt_ids = "";
		if(!empty($user_pro_list)){
			foreach($user_pro_list as $proVal){
				if($proVal->project_department_id !=''){
				$dpt_ids .= $proVal->project_department_id .',';
				}
			}
		}
		$dpt_ids = rtrim($dpt_ids, ',');
		if($dpt_ids != ''){
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
		$data['html'] = $this->ajax_by_dpt_data('no_json');
		$this->load->view('reports/reportByDepartmentView', $data);
	}

	public function ajax_by_dpt_data($return_type='json_html'){
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->post('dpt_id');
		$main_project_id = $this->input->post('project_id');
		$QrCond = '';
		if($dpt_id){ $QrCond = " AND agency_id IN($dpt_id)"; }
		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';
		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name, agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");
		if (!empty($dptListRes)){ $i=0;
			foreach ($dptListRes as $dptVal) {
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id, $main_project_id);
				if (!empty($usersProjectList)){
					foreach ($usersProjectList as $proVal) {
						$total_approved=0;
						$total_sanctionde=0;
						$total_released=0;
						$total_spent=0;
						$actual_progress = 0;
						$required_progress = 0;

						$project_id = $proVal->project_id;
						$project_title = $proVal->project_title;
						$total_approved = ($proVal->project_budget_cost!='' && $proVal->project_budget_cost > 0)?($proVal->project_budget_cost / 100000):0;
						// $activityQr = "SELECT SUM(expenditure_incurred) as total_spent FROM tbl_project_task_activity WHERE activity_delete_status = 'no' AND project_id = $project_id";
						// $activityRes = $this->CustomMdl->rawQueryObject($activityQr);
						// if(!empty($activityRes) && (@$activityRes[0]->total_spent)){
							// $total_spent = $activityRes[0]->total_spent;
							// if($total_spent>0){ $total_spent = formatDecimalNumberNoRound(($total_spent/100000), 2); }
						// }

						$sanctionQr = "SELECT SUM(donar_amount_donated) as total_sanctionde FROM tbl_project_donar_agency_mapping WHERE project_id = $project_id";
						$sanctionRes = $this->CustomMdl->rawQueryObject($sanctionQr);
						if(!empty($sanctionRes) && (@$sanctionRes[0]->total_sanctionde)){
							$total_sanctionde = $sanctionRes[0]->total_sanctionde;
							if($total_sanctionde>0){ $total_sanctionde = formatDecimalNumberNoRound(($total_sanctionde/100000), 2); }
						}
						$releasedQr = "SELECT SUM(release_amount) as total_released FROM tbl_project_invoice_donar_agency_payment_release WHERE project_id = $project_id";
						$releasedRes = $this->CustomMdl->rawQueryObject($releasedQr);
						if(!empty($releasedRes) && (@$releasedRes[0]->total_released)){
							$total_released = $releasedRes[0]->total_released;
							if($total_released>0){ $total_released = formatDecimalNumberNoRound(($total_released/100000), 2); }
						}
						$projectRes = $this->projectPhysicalProgress($project_id);

						if(!empty($projectRes)){
							$actual_progress = $projectRes[0]['actualProgress'];
							$required_progress = $projectRes[0]['requiredPercentage'];
						}
						if($agency_sort_name !=''){
							$project_id = $agency_sort_name.'_'.$proVal->project_id;
						}else{
							$project_id = $proVal->project_id;
						}
						$data['dpt_pro_list'][$i]['department_id'] = $department_id;
						$data['dpt_pro_list'][$i]['department_name'] = $department_name;
						$data['dpt_pro_list'][$i]['project_id'] = $project_id;
						$data['dpt_pro_list'][$i]['project_title'] = $project_title;
						$data['dpt_pro_list'][$i]['total_sanctionde'] = formatDecimalNumberNoRound($total_approved, 2);
						$data['dpt_pro_list'][$i]['total_released'] = formatDecimalNumberNoRound($total_sanctionde, 2);
						$data['dpt_pro_list'][$i]['total_spent'] = formatDecimalNumberNoRound($total_released, 2);
						$data['dpt_pro_list'][$i]['actual_progress'] = formatDecimalNumberNoRound($actual_progress, 2);
						$data['dpt_pro_list'][$i]['required_progress'] = formatDecimalNumberNoRound($required_progress, 2);
						$i++;
					}
				}
			}
		}
		$final['html'] = $this->load->view('reports/ajax/byDepartmentViewAjax', $data, true);
		if($return_type == 'json_html'){
			echo json_encode($final);
			exit;
		}else{
			return $final['html'];
		}


	}

	public function reportsByDptPdf(){
		include_once(FCPATH . 'vendor/mpdf/lib/autoload.php');
		$mpdf = new \Mpdf\Mpdf([
			'mode' => 'landscape', // Set orientation to landscape
			'format' => 'A4-L'  ,
			'margin_left'=> 1,
			'margin_right'=> 1,
			'margin_top'=> 25,
			'margin_bottom'=> 3,
		]);
		$data=array();
		$filename = 'report_department_'.date('d_M_Y');
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->get('dpt_id');
		$main_project_id = $this->input->get('project_id');
		$QrCond = '';
		if($dpt_id){ $QrCond = " AND agency_id IN($dpt_id)"; }
		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';
		$data['headTitle'] = 'Department Wise Progress Report';

		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name, agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");
		if (!empty($dptListRes)){ $i=0;
			foreach ($dptListRes as $dptVal) {
				//if($project_id !='' && ($proVal->project_id != $project_id){ continue; }

				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id, $main_project_id);
				if (!empty($usersProjectList)){
					foreach ($usersProjectList as $proVal) {
						$total_approved=0;
						$total_sanctionde=0;
						$total_released=0;
						$total_spent=0;
						$actual_progress = 0;
						$required_progress = 0;
						$project_id = $proVal->project_id;
						$project_title = $proVal->project_title;
						$total_approved = ($proVal->project_budget_cost!='' && $proVal->project_budget_cost > 0)?($proVal->project_budget_cost / 100000):0;
						// $activityQr = "SELECT SUM(expenditure_incurred) as total_spent FROM tbl_project_task_activity WHERE activity_delete_status = 'no' AND project_id = $project_id";
						// $activityRes = $this->CustomMdl->rawQueryObject($activityQr);
						// if(!empty($activityRes) && (@$activityRes[0]->total_spent)){
							// $total_spent = $activityRes[0]->total_spent;
							// if($total_spent>0){ $total_spent = formatDecimalNumberNoRound(($total_spent/100000), 2); }
						// }

						$sanctionQr = "SELECT SUM(donar_amount_donated) as total_sanctionde FROM tbl_project_donar_agency_mapping WHERE project_id = $project_id";
						$sanctionRes = $this->CustomMdl->rawQueryObject($sanctionQr);
						if(!empty($sanctionRes) && (@$sanctionRes[0]->total_sanctionde)){
							$total_sanctionde = $sanctionRes[0]->total_sanctionde;
							if($total_sanctionde>0){ $total_sanctionde = formatDecimalNumberNoRound(($total_sanctionde/100000), 2); }
						}
						$releasedQr = "SELECT SUM(release_amount) as total_released FROM tbl_project_invoice_donar_agency_payment_release WHERE project_id = $project_id";
						$releasedRes = $this->CustomMdl->rawQueryObject($releasedQr);
						if(!empty($releasedRes) && (@$releasedRes[0]->total_released)){
							$total_released = $releasedRes[0]->total_released;
							if($total_released>0){ $total_released = formatDecimalNumberNoRound(($total_released/100000), 2); }
						}
						$projectRes = $this->projectPhysicalProgress($project_id);
						if(!empty($projectRes)){
							$actual_progress = $projectRes[0]['actualProgress'];
							$required_progress = $projectRes[0]['requiredPercentage'];
						}
						if($agency_sort_name !=''){
							$project_id = $agency_sort_name.'_'.$proVal->project_id;
						}else{
							$project_id = $proVal->project_id;
						}
						$data['dpt_pro_list'][$i]['department_id'] = $department_id;
						$data['dpt_pro_list'][$i]['department_name'] = $department_name;
						$data['dpt_pro_list'][$i]['project_id'] = $project_id;
						$data['dpt_pro_list'][$i]['project_title'] = $project_title;
						$data['dpt_pro_list'][$i]['total_sanctionde'] = formatDecimalNumberNoRound($total_approved, 2);
						$data['dpt_pro_list'][$i]['total_released'] = formatDecimalNumberNoRound($total_sanctionde, 2);
						$data['dpt_pro_list'][$i]['total_spent'] = formatDecimalNumberNoRound($total_released, 2);
						$data['dpt_pro_list'][$i]['actual_progress'] = formatDecimalNumberNoRound($actual_progress, 2);
						$data['dpt_pro_list'][$i]['required_progress'] = formatDecimalNumberNoRound($required_progress, 2);
						$i++;
					}
				}
			}
		}
		//print_data($data);
		$html = $this->load->view('reports/pdfDepartmentView',$data, true);
		$headerpdf=$this->load->view('reports/pdf_header',$data, true);

		$mpdf->SetHTMLHeader($headerpdf);
		$mpdf->WriteHTML($html);
		$mpdf->Output($filename.'.pdf','D'); /* it downloads the file into the user system, with give name*/
	}

	public function reportsByDptExcel()
	{
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->get('dpt_id');
		$main_project_id = $this->input->get('project_id');
		$QrCond = '';
		if($dpt_id){ $QrCond = " AND agency_id IN($dpt_id)"; }
		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';
		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name, agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");
		if (!empty($dptListRes)){ $i=0;
			foreach ($dptListRes as $dptVal) {
				//if($project_id !='' && ($proVal->project_id != $project_id){ continue; }

				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id, $main_project_id);
				if (!empty($usersProjectList)){
					foreach ($usersProjectList as $proVal) {
						$total_approved=0;
						$total_sanctionde=0;
						$total_released=0;
						$total_spent=0;
						$actual_progress = 0;
						$project_id = $proVal->project_id;
						$project_title = $proVal->project_title;
						$total_approved = ($proVal->project_budget_cost!='' && $proVal->project_budget_cost > 0)?($proVal->project_budget_cost / 100000):0;
						// $activityQr = "SELECT SUM(expenditure_incurred) as total_spent FROM tbl_project_task_activity WHERE activity_delete_status = 'no' AND project_id = $project_id";
						// $activityRes = $this->CustomMdl->rawQueryObject($activityQr);
						// if(!empty($activityRes) && (@$activityRes[0]->total_spent)){
							// $total_spent = $activityRes[0]->total_spent;
							// if($total_spent>0){ $total_spent = formatDecimalNumberNoRound(($total_spent/100000), 2); }
						// }

						$sanctionQr = "SELECT SUM(donar_amount_donated) as total_sanctionde FROM tbl_project_donar_agency_mapping WHERE project_id = $project_id";
						$sanctionRes = $this->CustomMdl->rawQueryObject($sanctionQr);
						if(!empty($sanctionRes) && (@$sanctionRes[0]->total_sanctionde)){
							$total_sanctionde = $sanctionRes[0]->total_sanctionde;
							if($total_sanctionde>0){ $total_sanctionde = formatDecimalNumberNoRound(($total_sanctionde/100000), 2); }
						}
						$releasedQr = "SELECT SUM(release_amount) as total_released FROM tbl_project_invoice_donar_agency_payment_release WHERE project_id = $project_id";
						$releasedRes = $this->CustomMdl->rawQueryObject($releasedQr);
						if(!empty($releasedRes) && (@$releasedRes[0]->total_released)){
							$total_released = $releasedRes[0]->total_released;
							if($total_released>0){ $total_released = formatDecimalNumberNoRound(($total_released/100000), 2); }
						}
						$projectRes = $this->projectPhysicalProgress($project_id);
						if(!empty($projectRes)){
							$actual_progress = $projectRes[0]['actualProgress'];
							$required_progress = $projectRes[0]['requiredPercentage'];
						}
						if($agency_sort_name !=''){
							$project_id = $agency_sort_name.'_'.$proVal->project_id;
						}else{
							$project_id = $proVal->project_id;
						}
						$data['dpt_pro_list'][$i]['department_id'] = $department_id;
						$data['dpt_pro_list'][$i]['department_name'] = $department_name;
						$data['dpt_pro_list'][$i]['project_id'] = $project_id;
						$data['dpt_pro_list'][$i]['project_title'] = $project_title;
						$data['dpt_pro_list'][$i]['total_sanctionde'] = formatDecimalNumberNoRound($total_approved, 2);
						$data['dpt_pro_list'][$i]['total_released'] = formatDecimalNumberNoRound($total_sanctionde, 2);
						$data['dpt_pro_list'][$i]['total_spent'] = formatDecimalNumberNoRound($total_released, 2);
						$data['dpt_pro_list'][$i]['actual_progress'] = formatDecimalNumberNoRound($actual_progress, 2);
						$data['dpt_pro_list'][$i]['required_progress'] = formatDecimalNumberNoRound($required_progress, 2);
						$i++;
					}
				}
			}
		}

		include_once(FCPATH . 'vendor/excel/autoload.php');
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('report');
		$sheet->setCellValue('A1',  'S No.');
		$sheet->setCellValue('B1',  'Department Name');
		$sheet->setCellValue('C1',  'Project Id');
		$sheet->setCellValue('D1',  'Project Name');
		$sheet->setCellValue('E1',  'Actual Physical Progress (%)');
		$sheet->setCellValue('F1',  'Required Progresss (%)');
		$sheet->setCellValue('G1',  'Total Funds Approved(in Lakhs)');
		$sheet->setCellValue('H1',  'Total Funds Released(in Lakhs)');
		$sheet->setCellValue('I1',  'Total Funds Spent(in Lakhs)');
		//$spreadsheet->getActiveSheet()->mergeCells('B3:K3');
		$sheet->getStyle("A1:H1")->getFont()->setBold(true);
		$spreadsheet->getActiveSheet()->getStyle('A1:H1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('80F5CAAC');
		$spreadsheet->getActiveSheet()->getStyle('A1:H1')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
		$spreadsheet->getActiveSheet()->getStyle('A1:H1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

		$rowNo = 1;
		$rowCount = 1;
		$columArr = array(1=>'A',2=>'B',3=>'C',4=>'D',5=>'E',6=>'F',7=>'G',8=>'H',9=>'I',10=>'J',11=>'K',12=>'L',13=>'M',14=>'N',15=>'O',16=>'P',17=>'Q',18=>'R',19=>'S',20=>'T',21=>'U',22=>'V',23=>'W',24=>'X',25=>'Y',26=>'Z',27=>'AA',28=>'AB',29=>'AC',30=>'AD');

		if(!empty($data['dpt_pro_list'])){ $i=0;
			foreach($data['dpt_pro_list'] as $dataVal){ $i++; $rowCount = $rowNo = $rowNo+1;

				$sheet->setCellValue("A$rowNo", $i);
				$sheet->setCellValue("B$rowNo", $dataVal['department_name']);
				$sheet->setCellValue("C$rowNo", $dataVal['project_id']);
				$sheet->setCellValue("D$rowNo", $dataVal['project_title']);
				$sheet->setCellValue("E$rowNo", $dataVal['actual_progress']);
				$sheet->setCellValue("F$rowNo", $dataVal['required_progress']);
				$sheet->setCellValue("G$rowNo", $dataVal['total_sanctionde']);
				$sheet->setCellValue("H$rowNo", $dataVal['total_released']);
				$sheet->setCellValue("I$rowNo", $dataVal['total_spent']);
			}
		}else{
			$spreadsheet->getActiveSheet()->mergeCells('A2:I2');
			$sheet->setCellValue("A2", 'Data not found');
		}
		$styleArray = ['borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['argb' => '000000'],],],];
		$spreadsheet->getActiveSheet()->getStyle("A1:I$rowCount")->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle("A1:I$rowCount")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
		$style_cell = array(
		   'alignment' => array(
			   'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
			   'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
		   )
		);
		$spreadsheet->getActiveSheet()->getStyle("A1:I$rowCount")->applyFromArray($style_cell);
		foreach($columArr as $col){
			$spreadsheet->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
		}
		$fileName = "report_by_department_" . date('d_M_Y') . ".xlsx";
		$writer = new Xlsx($spreadsheet);
		ob_end_clean();
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');
	}


	public function by_work_status(){
		$data = array();
		//$data['departmentList'] = $this->CommonMdl->getResult('tbl_agency',$clms='*',array('agency_status'=>1, 'agency_role_id'=>4),array('col_name'=>'agency_name','order'=>'asc'));
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		$dpt_ids = "";
		if(!empty($user_pro_list)){
			foreach($user_pro_list as $proVal){
				if($proVal->project_department_id !=''){
				$dpt_ids .= $proVal->project_department_id .',';
				}
			}
		}
		$dpt_ids = rtrim($dpt_ids, ',');
		if($dpt_ids != ''){
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
		$data['html'] = $this->ajax_by_work_status_data('no_json');
		$this->load->view('reports/reportByWorkStatusView', $data);
	}

	public function ajax_by_work_status_data($return_type='json_html'){
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->post('dpt_id');
		$project_id = $this->input->post('project_id');
		if($project_id){
			$data['pro_data'] = array();
			$data['list_type'] = 'pro_data';
			$actual_progress = 0;
			$required_progress = 0;
			$project_title = '';
			$is_kumbh = '';
			$department_name = '';
			$agency_sort_name = '';

			$total_approved = 0;
			$total_sanctionde_fund = 0;
			$total_released_fund = 0;
			$i=0;
			$proDetails = $this->CommonMdl->getRow('tbl_project', 'project_title, project_budget_cost, is_kumbh', ['project_id' => $project_id]);
			if(!empty($proDetails)){
				$is_kumbh = ($proDetails->is_kumbh)? ' Yes' : 'No';
				$project_title = $proDetails->project_title;
				$total_approved = $proDetails->project_budget_cost;
			}
			$dptDetails = $this->CommonMdl->getRow('tbl_agency', 'agency_name,agency_sort_name', ['agency_id' => $dpt_id]);
			if(!empty($dptDetails)){
				$department_name = $dptDetails->agency_name;
				$agency_sort_name = $dptDetails->agency_sort_name;
			}

			$projectRes = $this->projectPhysicalProgress($project_id);
			if(!empty($projectRes)){
				$actual_progress = $projectRes[0]['actualProgress'];
				$required_progress = $projectRes[0]['requiredPercentage'];
			}
			if($agency_sort_name !=''){
				$project_id = $agency_sort_name.'_'.$project_id;
			}

			$sanctionQr = "SELECT SUM(donar_amount_donated) as total_sanctionde FROM tbl_project_donar_agency_mapping WHERE project_id = $project_id";
			$sanctionRes = $this->CustomMdl->rawQueryObject($sanctionQr);
			if(!empty($sanctionRes) && (@$sanctionRes[0]->total_sanctionde)){
				$total_sanctionde = $sanctionRes[0]->total_sanctionde;
				if($total_sanctionde>0){ $total_sanctionde = formatDecimalNumberNoRound(($total_sanctionde/100000), 2);
					$total_sanctionde_fund = $total_sanctionde;
				}
			}

			$releasedQr = "SELECT SUM(release_amount) as total_released FROM tbl_project_invoice_donar_agency_payment_release WHERE project_id = $project_id";
			$releasedRes = $this->CustomMdl->rawQueryObject($releasedQr);
			if(!empty($releasedRes) && (@$releasedRes[0]->total_released)){
				$total_released = $releasedRes[0]->total_released;
				if($total_released>0){ $total_released = formatDecimalNumberNoRound(($total_released/100000), 2);
					$total_released_fund = $total_released;
				}
			}

			$data['pro_data'][$i]['department_name'] = $department_name;
			$data['pro_data'][$i]['project_title'] = $project_title;
			$data['pro_data'][$i]['is_kumbh'] = $is_kumbh;
			$data['pro_data'][$i]['project_id'] = $project_id;
			$data['pro_data'][$i]['actual_progress'] = formatDecimalNumberNoRound($actual_progress, 2);
			$data['pro_data'][$i]['required_progress'] = formatDecimalNumberNoRound($required_progress, 2);
			if($total_approved>0){ $total_approved = formatDecimalNumberNoRound(($total_approved/100000), 2); }

			$data['pro_data'][$i]['total_approved'] = $total_approved;
			$data['pro_data'][$i]['total_sanctionde_fund'] = $total_sanctionde_fund;
			$data['pro_data'][$i]['total_released_fund'] = $total_released_fund;

			$final['html'] = $this->load->view('reports/ajax/byWorkStatusViewAjax', $data, true);
			if($return_type == 'json_html'){
				echo json_encode($final);
				exit;
			}else{
				return $final['html'];
			}
		}else{
			$QrCond = '';
			if($dpt_id){ $QrCond = " AND agency_id IN($dpt_id)"; }
			$data['dpt_pro_list'] = array();
			$data['list_type'] = 'dpt_data';
			$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");
			if(!empty($dptListRes)){ $i=0;
				foreach($dptListRes as $dptVal){

					$actual_progress = 0;
					$department_id = $dptVal->agency_id;
					$department_name = $dptVal->agency_name;
					$total_project=0;
					$total_project_completed=0;
					$total_project_notstarted=0;
					$total_project_inprogress=0;
					$per0 = 0;
					$per1_25 = 0;
					$per26_50 = 0;
					$per51_75 = 0;
					$per76_99 = 0;

					$total_approved = 0;
					$total_sanctionde_fund = 0;
					$total_released_fund = 0;

					$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id);
					if (!empty($usersProjectList)){
						foreach ($usersProjectList as $proVal) {

							$project_id = $proVal->project_id;
							$project_title = $proVal->project_title;
							$projectRes = $this->projectPhysicalProgress($project_id);

							if(!empty($projectRes)){
								$actual_progress = $projectRes[0]['actualProgress'];
								$requiredPercentage = $projectRes[0]['requiredPercentage'];
								if($actual_progress >= 100){ $total_project_completed = $total_project_completed+1; }
								if($actual_progress == 0){ $total_project_notstarted = $total_project_notstarted+1; }
								if($actual_progress > 0 && $actual_progress < 100){ $total_project_inprogress = $total_project_inprogress+1; }

								if($actual_progress == 0){ $per0 = $per0+1; }
								if($actual_progress >= 1 && $actual_progress <= 25){ $per1_25 = $per1_25+1; }
								if($actual_progress >= 26 && $actual_progress <= 50){ $per26_50 = $per26_50+1; }
								if($actual_progress >= 51 && $actual_progress <= 75){ $per51_75 = $per51_75+1; }
								if($actual_progress >= 76 && $actual_progress <= 99){ $per76_99 = $per76_99+1; }
							}
							$total_project = $total_project+1;
							$total_approved = ($total_approved+ ($proVal->project_budget_cost!='' && $proVal->project_budget_cost > 0)?$proVal->project_budget_cost:0);

							$sanctionQr = "SELECT SUM(donar_amount_donated) as total_sanctionde FROM tbl_project_donar_agency_mapping WHERE project_id = $project_id";
							$sanctionRes = $this->CustomMdl->rawQueryObject($sanctionQr);
							if(!empty($sanctionRes) && (@$sanctionRes[0]->total_sanctionde)){
								$total_sanctionde = $sanctionRes[0]->total_sanctionde;
								$total_sanctionde_fund = ($total_sanctionde_fund + $total_sanctionde);
							}

							$releasedQr = "SELECT SUM(release_amount) as total_released FROM tbl_project_invoice_donar_agency_payment_release WHERE project_id = $project_id";
							$releasedRes = $this->CustomMdl->rawQueryObject($releasedQr);
							if(!empty($releasedRes) && (@$releasedRes[0]->total_released)){
								$total_released = $releasedRes[0]->total_released;
								$total_released_fund = ($total_released_fund + $total_released);
							}

						}
					}

					$data['dpt_pro_list'][$i]['department_id'] = $department_id;
					$data['dpt_pro_list'][$i]['department_name'] = $department_name;
					$data['dpt_pro_list'][$i]['total_project'] = $total_project;
					$data['dpt_pro_list'][$i]['total_project_completed'] = $total_project_completed;
					$data['dpt_pro_list'][$i]['total_project_notstarted'] = $total_project_notstarted;
					$data['dpt_pro_list'][$i]['total_project_inprogress'] = $total_project_inprogress;
					$data['dpt_pro_list'][$i]['per0'] = $per0;
					$data['dpt_pro_list'][$i]['per1_25'] = $per1_25;
					$data['dpt_pro_list'][$i]['per26_50'] = $per26_50;
					$data['dpt_pro_list'][$i]['per51_75'] = $per51_75;
					$data['dpt_pro_list'][$i]['per76_99'] = $per76_99;
					if($total_approved>0){ $total_approved = formatDecimalNumberNoRound(($total_approved/100000), 2); }
					if($total_sanctionde_fund>0){ $total_sanctionde_fund = formatDecimalNumberNoRound(($total_sanctionde_fund/100000), 2); }
					if($total_released_fund>0){ $total_released_fund = formatDecimalNumberNoRound(($total_released_fund/100000), 2); }
					$data['dpt_pro_list'][$i]['total_approved'] = $total_approved;
					$data['dpt_pro_list'][$i]['total_sanctionde_fund'] = $total_sanctionde_fund;
					$data['dpt_pro_list'][$i]['total_released_fund'] = $total_released_fund;
					$i++;

				}
			}
			//print_data($data);
			$final['html'] = $this->load->view('reports/ajax/byWorkStatusViewAjax', $data, true);
			// echo json_encode($final);
			// exit;
			if($return_type == 'json_html'){
				echo json_encode($final);
				exit;
			}else{
				return $final['html'];
			}
		}
	}

	public function reportsByWorkStatusPdf(){
		include_once(FCPATH . 'vendor/mpdf/lib/autoload.php');
		$mpdf = new \Mpdf\Mpdf([
			'mode' => 'landscape', // Set orientation to landscape
			'format' => 'A4-L',   // Set the page format to A4 landscape,
			'margin_left'=> 1,
			'margin_right'=> 1,
			'margin_top'=> 25,
			'margin_bottom'=> 3,
		]);
		$data=array();
		$filename = 'report_work_status_'.date('d_M_Y');
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->get('dpt_id');
		$project_id = $this->input->get('project_id');
		$data['headTitle'] = 'Project status wise Report';

		if($project_id){
			$data['pro_data'] = array();
			$data['list_type'] = 'pro_data';
			$actual_progress = 0;
			$required_progress = 0;
			$project_title = '';
			$department_name = '';
			$agency_sort_name = '';

			$total_approved = 0;
			$total_sanctionde_fund = 0;
			$total_released_fund = 0;
			$i=0;
			$proDetails = $this->CommonMdl->getRow('tbl_project', 'project_title, project_budget_cost', ['project_id' => $project_id]);
			if(!empty($proDetails)){
				$project_title = $proDetails->project_title;
				$total_approved = $proDetails->project_budget_cost;
			}
			$dptDetails = $this->CommonMdl->getRow('tbl_agency', 'agency_name,agency_sort_name', ['agency_id' => $dpt_id]);
			if(!empty($dptDetails)){
				$department_name = $dptDetails->agency_name;
				$agency_sort_name = $dptDetails->agency_sort_name;
			}

			$projectRes = $this->projectPhysicalProgress($project_id);
			if(!empty($projectRes)){
				$actual_progress = $projectRes[0]['actualProgress'];
				$required_progress = $projectRes[0]['requiredPercentage'];
			}
			if($agency_sort_name !=''){
				$project_id = $agency_sort_name.'_'.$project_id;
			}

			$sanctionQr = "SELECT SUM(donar_amount_donated) as total_sanctionde FROM tbl_project_donar_agency_mapping WHERE project_id = $project_id";
			$sanctionRes = $this->CustomMdl->rawQueryObject($sanctionQr);
			if(!empty($sanctionRes) && (@$sanctionRes[0]->total_sanctionde)){
				$total_sanctionde = $sanctionRes[0]->total_sanctionde;
				if($total_sanctionde>0){ $total_sanctionde = formatDecimalNumberNoRound(($total_sanctionde/100000), 2);
					$total_sanctionde_fund = $total_sanctionde;
				}
			}

			$releasedQr = "SELECT SUM(release_amount) as total_released FROM tbl_project_invoice_donar_agency_payment_release WHERE project_id = $project_id";
			$releasedRes = $this->CustomMdl->rawQueryObject($releasedQr);
			if(!empty($releasedRes) && (@$releasedRes[0]->total_released)){
				$total_released = $releasedRes[0]->total_released;
				if($total_released>0){ $total_released = formatDecimalNumberNoRound(($total_released/100000), 2);
					$total_released_fund = $total_released;
				}
			}

			$data['pro_data'][$i]['department_name'] = $department_name;
			$data['pro_data'][$i]['project_title'] = $project_title;
			$data['pro_data'][$i]['project_id'] = $project_id;
			$data['pro_data'][$i]['actual_progress'] = formatDecimalNumberNoRound($actual_progress, 2);
			$data['pro_data'][$i]['required_progress'] = formatDecimalNumberNoRound($required_progress, 2);
			if($total_approved>0){ $total_approved = formatDecimalNumberNoRound(($total_approved/100000), 2); }

			$data['pro_data'][$i]['total_approved'] = $total_approved;
			$data['pro_data'][$i]['total_sanctionde_fund'] = $total_sanctionde_fund;
			$data['pro_data'][$i]['total_released_fund'] = $total_released_fund;

		}else{
			$QrCond = '';
			if($dpt_id){ $QrCond = " AND agency_id IN($dpt_id)"; }
			$data['dpt_pro_list'] = array();
			$data['list_type'] = 'dpt_data';
			$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");
			if(!empty($dptListRes)){ $i=0;
				foreach($dptListRes as $dptVal){

					$actual_progress = 0;
					$department_id = $dptVal->agency_id;
					$department_name = $dptVal->agency_name;
					$total_project=0;
					$total_project_completed=0;
					$total_project_notstarted=0;
					$total_project_inprogress=0;
					$per0 = 0;
					$per1_25 = 0;
					$per26_50 = 0;
					$per51_75 = 0;
					$per76_99 = 0;

					$total_approved = 0;
					$total_sanctionde_fund = 0;
					$total_released_fund = 0;

					$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id);
					if (!empty($usersProjectList)){
						foreach ($usersProjectList as $proVal) {

							$project_id = $proVal->project_id;
							$project_title = $proVal->project_title;
							$projectRes = $this->projectPhysicalProgress($project_id);

							if(!empty($projectRes)){
								$actual_progress = $projectRes[0]['actualProgress'];
								$requiredPercentage = $projectRes[0]['requiredPercentage'];
								if($actual_progress >= 100){ $total_project_completed = $total_project_completed+1; }
								if($actual_progress == 0){ $total_project_notstarted = $total_project_notstarted+1; }
								if($actual_progress > 0 && $actual_progress < 100){ $total_project_inprogress = $total_project_inprogress+1; }

								if($actual_progress == 0){ $per0 = $per0+1; }
								if($actual_progress >= 1 && $actual_progress <= 25){ $per1_25 = $per1_25+1; }
								if($actual_progress >= 26 && $actual_progress <= 50){ $per26_50 = $per26_50+1; }
								if($actual_progress >= 51 && $actual_progress <= 75){ $per51_75 = $per51_75+1; }
								if($actual_progress >= 76 && $actual_progress <= 99){ $per76_99 = $per76_99+1; }
							}
							$total_project = $total_project+1;
							$total_approved = ($total_approved+$proVal->project_budget_cost);

							$sanctionQr = "SELECT SUM(donar_amount_donated) as total_sanctionde FROM tbl_project_donar_agency_mapping WHERE project_id = $project_id";
							$sanctionRes = $this->CustomMdl->rawQueryObject($sanctionQr);
							if(!empty($sanctionRes) && (@$sanctionRes[0]->total_sanctionde)){
								$total_sanctionde = $sanctionRes[0]->total_sanctionde;
								$total_sanctionde_fund = ($total_sanctionde_fund + $total_sanctionde);
							}

							$releasedQr = "SELECT SUM(release_amount) as total_released FROM tbl_project_invoice_donar_agency_payment_release WHERE project_id = $project_id";
							$releasedRes = $this->CustomMdl->rawQueryObject($releasedQr);
							if(!empty($releasedRes) && (@$releasedRes[0]->total_released)){
								$total_released = $releasedRes[0]->total_released;
								$total_released_fund = ($total_released_fund + $total_released);
							}

						}
					}

					$data['dpt_pro_list'][$i]['department_id'] = $department_id;
					$data['dpt_pro_list'][$i]['department_name'] = $department_name;
					$data['dpt_pro_list'][$i]['total_project'] = $total_project;
					$data['dpt_pro_list'][$i]['total_project_completed'] = $total_project_completed;
					$data['dpt_pro_list'][$i]['total_project_notstarted'] = $total_project_notstarted;
					$data['dpt_pro_list'][$i]['total_project_inprogress'] = $total_project_inprogress;
					$data['dpt_pro_list'][$i]['per0'] = $per0;
					$data['dpt_pro_list'][$i]['per1_25'] = $per1_25;
					$data['dpt_pro_list'][$i]['per26_50'] = $per26_50;
					$data['dpt_pro_list'][$i]['per51_75'] = $per51_75;
					$data['dpt_pro_list'][$i]['per76_99'] = $per76_99;
					if($total_approved>0){ $total_approved = formatDecimalNumberNoRound(($total_approved/100000), 2); }
					if($total_sanctionde_fund>0){ $total_sanctionde_fund = formatDecimalNumberNoRound(($total_sanctionde_fund/100000), 2); }
					if($total_released_fund>0){ $total_released_fund = formatDecimalNumberNoRound(($total_released_fund/100000), 2); }
					$data['dpt_pro_list'][$i]['total_approved'] = $total_approved;
					$data['dpt_pro_list'][$i]['total_sanctionde_fund'] = $total_sanctionde_fund;
					$data['dpt_pro_list'][$i]['total_released_fund'] = $total_released_fund;
					$i++;

				}
			}
		}

		$html = $this->load->view('reports/pdfWorkStatusView',$data, true);
		$headerpdf=$this->load->view('reports/pdf_header',$data, true);

		$mpdf->SetHTMLHeader($headerpdf);
		$mpdf->WriteHTML($html);
		$mpdf->Output($filename.'.pdf','D'); /* it downloads the file into the user system, with give name*/
	}

	public function reportsByWorkStatusExcel()
	{
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->get('dpt_id');
		$project_id = $this->input->get('project_id');
		if($project_id){
			$data['pro_data'] = array();
			$data['list_type'] = 'pro_data';
			$actual_progress = 0;
			$required_progress = 0;
			$project_title = '';
			$department_name = '';
			$agency_sort_name = '';

			$total_approved = 0;
			$total_sanctionde_fund = 0;
			$total_released_fund = 0;
			$i=0;
			$proDetails = $this->CommonMdl->getRow('tbl_project', 'project_title, project_budget_cost', ['project_id' => $project_id]);
			if(!empty($proDetails)){
				$project_title = $proDetails->project_title;
				$total_approved = $proDetails->project_budget_cost;
			}
			$dptDetails = $this->CommonMdl->getRow('tbl_agency', 'agency_name,agency_sort_name', ['agency_id' => $dpt_id]);
			if(!empty($dptDetails)){
				$department_name = $dptDetails->agency_name;
				$agency_sort_name = $dptDetails->agency_sort_name;
			}

			$projectRes = $this->projectPhysicalProgress($project_id);
			if(!empty($projectRes)){
				$actual_progress = $projectRes[0]['actualProgress'];
				$required_progress = $projectRes[0]['requiredPercentage'];
			}
			if($agency_sort_name !=''){
				$project_id = $agency_sort_name.'_'.$project_id;
			}

			$sanctionQr = "SELECT SUM(donar_amount_donated) as total_sanctionde FROM tbl_project_donar_agency_mapping WHERE project_id = $project_id";
			$sanctionRes = $this->CustomMdl->rawQueryObject($sanctionQr);
			if(!empty($sanctionRes) && (@$sanctionRes[0]->total_sanctionde)){
				$total_sanctionde = $sanctionRes[0]->total_sanctionde;
				if($total_sanctionde>0){ $total_sanctionde = formatDecimalNumberNoRound(($total_sanctionde/100000), 2);
					$total_sanctionde_fund = $total_sanctionde;
				}
			}

			$releasedQr = "SELECT SUM(release_amount) as total_released FROM tbl_project_invoice_donar_agency_payment_release WHERE project_id = $project_id";
			$releasedRes = $this->CustomMdl->rawQueryObject($releasedQr);
			if(!empty($releasedRes) && (@$releasedRes[0]->total_released)){
				$total_released = $releasedRes[0]->total_released;
				if($total_released>0){ $total_released = formatDecimalNumberNoRound(($total_released/100000), 2);
					$total_released_fund = $total_released;
				}
			}

			$data['pro_data'][$i]['department_name'] = $department_name;
			$data['pro_data'][$i]['project_title'] = $project_title;
			$data['pro_data'][$i]['project_id'] = $project_id;
			$data['pro_data'][$i]['actual_progress'] = formatDecimalNumberNoRound($actual_progress, 2);
			$data['pro_data'][$i]['required_progress'] = formatDecimalNumberNoRound($required_progress, 2);
			if($total_approved>0){ $total_approved = formatDecimalNumberNoRound(($total_approved/100000), 2); }

			$data['pro_data'][$i]['total_approved'] = $total_approved;
			$data['pro_data'][$i]['total_sanctionde_fund'] = $total_sanctionde_fund;
			$data['pro_data'][$i]['total_released_fund'] = $total_released_fund;

		}else{
			$QrCond = '';
			if($dpt_id){ $QrCond = " AND agency_id IN($dpt_id)"; }
			$data['dpt_pro_list'] = array();
			$data['list_type'] = 'dpt_data';
			$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");
			if(!empty($dptListRes)){ $i=0;
				foreach($dptListRes as $dptVal){

					$actual_progress = 0;
					$department_id = $dptVal->agency_id;
					$department_name = $dptVal->agency_name;
					$total_project=0;
					$total_project_completed=0;
					$total_project_notstarted=0;
					$total_project_inprogress=0;
					$per0 = 0;
					$per1_25 = 0;
					$per26_50 = 0;
					$per51_75 = 0;
					$per76_99 = 0;

					$total_approved = 0;
					$total_sanctionde_fund = 0;
					$total_released_fund = 0;

					$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id);
					if (!empty($usersProjectList)){
						foreach ($usersProjectList as $proVal) {

							$project_id = $proVal->project_id;
							$project_title = $proVal->project_title;
							$projectRes = $this->projectPhysicalProgress($project_id);

							if(!empty($projectRes)){
								$actual_progress = $projectRes[0]['actualProgress'];
								$requiredPercentage = $projectRes[0]['requiredPercentage'];
								if($actual_progress >= 100){ $total_project_completed = $total_project_completed+1; }
								if($actual_progress == 0){ $total_project_notstarted = $total_project_notstarted+1; }
								if($actual_progress > 0 && $actual_progress < 100){ $total_project_inprogress = $total_project_inprogress+1; }

								if($actual_progress == 0){ $per0 = $per0+1; }
								if($actual_progress >= 1 && $actual_progress <= 25){ $per1_25 = $per1_25+1; }
								if($actual_progress >= 26 && $actual_progress <= 50){ $per26_50 = $per26_50+1; }
								if($actual_progress >= 51 && $actual_progress <= 75){ $per51_75 = $per51_75+1; }
								if($actual_progress >= 76 && $actual_progress <= 99){ $per76_99 = $per76_99+1; }
							}
							$total_project = $total_project+1;
							$total_approved = ($total_approved+$proVal->project_budget_cost);

							$sanctionQr = "SELECT SUM(donar_amount_donated) as total_sanctionde FROM tbl_project_donar_agency_mapping WHERE project_id = $project_id";
							$sanctionRes = $this->CustomMdl->rawQueryObject($sanctionQr);
							if(!empty($sanctionRes) && (@$sanctionRes[0]->total_sanctionde)){
								$total_sanctionde = $sanctionRes[0]->total_sanctionde;
								$total_sanctionde_fund = ($total_sanctionde_fund + $total_sanctionde);
							}

							$releasedQr = "SELECT SUM(release_amount) as total_released FROM tbl_project_invoice_donar_agency_payment_release WHERE project_id = $project_id";
							$releasedRes = $this->CustomMdl->rawQueryObject($releasedQr);
							if(!empty($releasedRes) && (@$releasedRes[0]->total_released)){
								$total_released = $releasedRes[0]->total_released;
								$total_released_fund = ($total_released_fund + $total_released);
							}

						}
					}

					$data['dpt_pro_list'][$i]['department_id'] = $department_id;
					$data['dpt_pro_list'][$i]['department_name'] = $department_name;
					$data['dpt_pro_list'][$i]['total_project'] = $total_project;
					$data['dpt_pro_list'][$i]['total_project_completed'] = $total_project_completed;
					$data['dpt_pro_list'][$i]['total_project_notstarted'] = $total_project_notstarted;
					$data['dpt_pro_list'][$i]['total_project_inprogress'] = $total_project_inprogress;
					$data['dpt_pro_list'][$i]['per0'] = $per0;
					$data['dpt_pro_list'][$i]['per1_25'] = $per1_25;
					$data['dpt_pro_list'][$i]['per26_50'] = $per26_50;
					$data['dpt_pro_list'][$i]['per51_75'] = $per51_75;
					$data['dpt_pro_list'][$i]['per76_99'] = $per76_99;
					if($total_approved>0){ $total_approved = formatDecimalNumberNoRound(($total_approved/100000), 2); }
					if($total_sanctionde_fund>0){ $total_sanctionde_fund = formatDecimalNumberNoRound(($total_sanctionde_fund/100000), 2); }
					if($total_released_fund>0){ $total_released_fund = formatDecimalNumberNoRound(($total_released_fund/100000), 2); }
					$data['dpt_pro_list'][$i]['total_approved'] = $total_approved;
					$data['dpt_pro_list'][$i]['total_sanctionde_fund'] = $total_sanctionde_fund;
					$data['dpt_pro_list'][$i]['total_released_fund'] = $total_released_fund;
					$i++;

				}
			}
		}

		include_once(FCPATH . 'vendor/excel/autoload.php');
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('report');
		$columArr = array(1=>'A',2=>'B',3=>'C',4=>'D',5=>'E',6=>'F',7=>'G',8=>'H',9=>'I',10=>'J',11=>'K',12=>'L',13=>'M',14=>'N',15=>'O',16=>'P',17=>'Q',18=>'R',19=>'S',20=>'T',21=>'U',22=>'V',23=>'W',24=>'X',25=>'Y',26=>'Z',27=>'AA',28=>'AB',29=>'AC',30=>'AD');

		// filter by department wise data here--------
		if(@$data['list_type'] == 'dpt_data'){
			$sheet->setCellValue('A1',  'S No.');
			$sheet->setCellValue('B1',  'Department Name');
			$sheet->setCellValue('C1',  'Total No. of Projects');
			$sheet->setCellValue('D1',  'Project not started');
			$sheet->setCellValue('E1',  'Project in progress (%)');
			$sheet->setCellValue('F1',  '0%');
			$sheet->setCellValue('G1',  '1 to 25%');
			$sheet->setCellValue('H1',  '26 to 50%');
			$sheet->setCellValue('I1',  '51 to 75%');
			$sheet->setCellValue('J1',  '76 to 99%');
			$sheet->setCellValue('K1',  '100% completed');
			$sheet->setCellValue('L1',  'Fund Approved (₹ in Lakhs');
			$sheet->setCellValue('M1',  'Fund Released (₹ in Lakhs)');
			$sheet->setCellValue('N1',  'Fund Spent (₹ in Lakhs)');
			//$spreadsheet->getActiveSheet()->mergeCells('B3:K3');
			$sheet->getStyle("A1:N1")->getFont()->setBold(true);
			$spreadsheet->getActiveSheet()->getStyle('A1:N1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('80F5CAAC');
			$spreadsheet->getActiveSheet()->getStyle('A1:N1')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
			$spreadsheet->getActiveSheet()->getStyle('A1:N1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

			$rowNo = 1;
			$rowCount = 1;
			if(!empty($data['dpt_pro_list'])){ $i=0;
				foreach($data['dpt_pro_list'] as $dataVal){ $i++; $rowCount = $rowNo = $rowNo+1;
					$sheet->setCellValue("A$rowNo", $i);
					$sheet->setCellValue("B$rowNo", $dataVal['department_name']);
					$sheet->setCellValue("C$rowNo", $dataVal['total_project']);
					$sheet->setCellValue("D$rowNo", $dataVal['total_project_notstarted']);
					$sheet->setCellValue("E$rowNo", $dataVal['total_project_inprogress']);
					$sheet->setCellValue("F$rowNo", $dataVal['per0']);
					$sheet->setCellValue("G$rowNo", $dataVal['per1_25']);
					$sheet->setCellValue("H$rowNo", $dataVal['per26_50']);
					$sheet->setCellValue("I$rowNo", $dataVal['per51_75']);
					$sheet->setCellValue("J$rowNo", $dataVal['per76_99']);
					$sheet->setCellValue("K$rowNo", $dataVal['total_project_completed']);
					$sheet->setCellValue("L$rowNo", $dataVal['total_approved']);
					$sheet->setCellValue("M$rowNo", $dataVal['total_sanctionde_fund']);
					$sheet->setCellValue("N$rowNo", $dataVal['total_released_fund']);
				}
			}else{
				$spreadsheet->getActiveSheet()->mergeCells('A2:N2');
				$sheet->setCellValue("A2", 'Data not found');
			}
		}
		// filter by project wise data here--------
		if(@$data['list_type'] == 'pro_data'){
			$sheet->setCellValue('A1',  'S No.');
			$sheet->setCellValue('B1',  'Department Name');
			$sheet->setCellValue('C1',  'Project ID');
			$sheet->setCellValue('D1',  'Project Title');
			$sheet->setCellValue('E1',  'Actual Progress (%)');
			$sheet->setCellValue('F1',  'Required Progress (%)');
			$sheet->setCellValue('G1',  'Fund Approved (₹ in Lakhs');
			$sheet->setCellValue('H1',  'Fund Released (₹ in Lakhs)');
			$sheet->setCellValue('I1',  'Fund Spent (₹ in Lakhs)');
			//$spreadsheet->getActiveSheet()->mergeCells('B3:K3');
			$sheet->getStyle("A1:J1")->getFont()->setBold(true);
			$spreadsheet->getActiveSheet()->getStyle('A1:N1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('80F5CAAC');
			$spreadsheet->getActiveSheet()->getStyle('A1:N1')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
			$spreadsheet->getActiveSheet()->getStyle('A1:N1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

			$rowNo = 1;
			$rowCount = 1;
			if(!empty($data['pro_data'])){ $i=0;
				foreach($data['pro_data'] as $dataVal){ $i++; $rowCount = $rowNo = $rowNo+1;
					$sheet->setCellValue("A$rowNo", $i);
					$sheet->setCellValue("B$rowNo", $dataVal['department_name']);
					$sheet->setCellValue("C$rowNo", $dataVal['project_id']);
					$sheet->setCellValue("D$rowNo", $dataVal['project_title']);
					$sheet->setCellValue("E$rowNo", $dataVal['actual_progress']);
					$sheet->setCellValue("F$rowNo", $dataVal['required_progress']);
					$sheet->setCellValue("G$rowNo", $dataVal['total_approved']);
					$sheet->setCellValue("H$rowNo", $dataVal['total_sanctionde_fund']);
					$sheet->setCellValue("I$rowNo", $dataVal['total_released_fund']);
				}
			}else{
				$spreadsheet->getActiveSheet()->mergeCells('A2:I2');
				$sheet->setCellValue("A2", 'Data not found');
			}
		}

		$styleArray = ['borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['argb' => '000000'],],],];
		$spreadsheet->getActiveSheet()->getStyle("A1:N$rowCount")->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle("A1:N$rowCount")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
		$style_cell = array(
		   'alignment' => array(
			   'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
			   'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
		   )
		);
		$spreadsheet->getActiveSheet()->getStyle("A1:N$rowCount")->applyFromArray($style_cell);
		foreach($columArr as $col){
			$spreadsheet->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
		}
		$fileName = "report_by_work_status_" . date('d_M_Y') . ".xlsx";
		$writer = new Xlsx($spreadsheet);
		ob_end_clean();
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');
	}



	// Activity reports---------------------------
	public function by_activity(){
		$data = array();
		//$data['departmentList'] = $this->CommonMdl->getResult('tbl_agency',$clms='*',array('agency_status'=>1, 'agency_role_id'=>4),array('col_name'=>'agency_name','order'=>'asc'));
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		$dpt_ids = "";
		if(!empty($user_pro_list)){
			foreach($user_pro_list as $proVal){
				if($proVal->project_department_id !=''){
				$dpt_ids .= $proVal->project_department_id .',';
				}
			}
		}
		$dpt_ids = rtrim($dpt_ids, ',');
		if($dpt_ids != ''){
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
		$data['html'] = $this->ajax_by_activity_data('no_json');
		$this->load->view('reports/reportByActivityView', $data);
	}

	public function ajax_by_activity_data($return_type='json_html'){
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->post('dpt_id');
		$project_id_filter = $this->input->post('project_id');

		$QrCond = '';
		if($dpt_id){ $QrCond = " AND agency_id IN($dpt_id)"; }
		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';
		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name, agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");
		// echo $this->db->last_query(); die;
		if(!empty($dptListRes)){ $i=0;
			foreach($dptListRes as $dptVal){
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id, $project_id_filter);
				if (!empty($usersProjectList)){
					foreach ($usersProjectList as $proVal) {
						$project_id = $proVal->project_id;
						$project_title = $proVal->project_title;
						$total_activity = 0;
						$total_activity_notstarted = 0;
						$total_activity_inprogress = 0;
						$total_activity_completed = 0;

						$activityQr = "SELECT activity_progress FROM tbl_project_task_activity WHERE activity_delete_status = 'no' AND project_id = $project_id";
						$activityRes = $this->CustomMdl->rawQueryObject($activityQr);
						if(!empty($activityRes)){
							foreach($activityRes as $dataVal){
								$total_activity = $total_activity+1;
								$activity_progress = $dataVal->activity_progress;
								if($activity_progress == 0){
									$total_activity_notstarted = $total_activity_notstarted+1;
								}
								if($activity_progress < 100 && $activity_progress > 0){
									$total_activity_inprogress = $total_activity_inprogress+1;
								}
								if($activity_progress >= 100){
									$total_activity_completed = $total_activity_completed+1;
								}
							}
						}
						if($agency_sort_name !=''){
							$project_id = $agency_sort_name.'_'.$project_id;
						}
						$data['dpt_pro_list'][$i]['department_id'] = $department_id;
						$data['dpt_pro_list'][$i]['department_name'] = $department_name;
						$data['dpt_pro_list'][$i]['project_id'] = $project_id;
						$data['dpt_pro_list'][$i]['project_title'] = $project_title;
						$data['dpt_pro_list'][$i]['total_activity'] = $total_activity;
						$data['dpt_pro_list'][$i]['total_activity_notstarted'] = $total_activity_notstarted;
						$data['dpt_pro_list'][$i]['total_activity_inprogress'] = $total_activity_inprogress;
						$data['dpt_pro_list'][$i]['total_activity_completed'] = $total_activity_completed;
						$i++;

					}
				}
			}
		}
		//print_data($data);
		$final['html'] = $this->load->view('reports/ajax/byActivityViewAjax', $data, true);
		// echo json_encode($final);
		// exit;
		if($return_type == 'json_html'){
			echo json_encode($final);
			exit;
		}else{
			return $final['html'];
		}

	}

	public function reportsByActivityPdf(){
		include_once(FCPATH . 'vendor/mpdf/lib/autoload.php');
		$mpdf = new \Mpdf\Mpdf([
			'mode' => 'landscape', // Set orientation to landscape
			'format' => 'A4-L',   // Set the page format to A4 landscape
			'margin_left'=> 1,
			'margin_right'=> 1,
			'margin_top'=> 25,
			'margin_bottom'=> 3,
		]);
		$data=array();
		$filename = 'report_activity_'.date('d_M_Y');
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->get('dpt_id');
		$project_id_filter = $this->input->get('project_id');
		$data['headTitle'] = 'Activity Wise Progress Report';

		$QrCond = '';
		if($dpt_id){ $QrCond = " AND agency_id IN($dpt_id)"; }
		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';
		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name,agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");
		// echo $this->db->last_query(); die;
		if(!empty($dptListRes)){ $i=0;
			foreach($dptListRes as $dptVal){
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id, $project_id_filter);
				if (!empty($usersProjectList)){
					foreach ($usersProjectList as $proVal) {
						$project_id = $proVal->project_id;
						$project_title = $proVal->project_title;
						$total_activity = 0;
						$total_activity_notstarted = 0;
						$total_activity_inprogress = 0;
						$total_activity_completed = 0;

						$activityQr = "SELECT activity_progress FROM tbl_project_task_activity WHERE activity_delete_status = 'no' AND project_id = $project_id";
						$activityRes = $this->CustomMdl->rawQueryObject($activityQr);
						if(!empty($activityRes)){
							foreach($activityRes as $dataVal){
								$total_activity = $total_activity+1;
								$activity_progress = $dataVal->activity_progress;
								if($activity_progress == 0){
									$total_activity_notstarted = $total_activity_notstarted+1;
								}
								if($activity_progress < 100 && $activity_progress > 0){
									$total_activity_inprogress = $total_activity_inprogress+1;
								}
								if($activity_progress >= 100){
									$total_activity_completed = $total_activity_completed+1;
								}
							}
						}
						if($agency_sort_name !=''){
							$project_id = $agency_sort_name.'_'.$project_id;
						}
						$data['dpt_pro_list'][$i]['department_id'] = $department_id;
						$data['dpt_pro_list'][$i]['department_name'] = $department_name;
						$data['dpt_pro_list'][$i]['project_id'] = $project_id;
						$data['dpt_pro_list'][$i]['project_title'] = $project_title;
						$data['dpt_pro_list'][$i]['total_activity'] = $total_activity;
						$data['dpt_pro_list'][$i]['total_activity_notstarted'] = $total_activity_notstarted;
						$data['dpt_pro_list'][$i]['total_activity_inprogress'] = $total_activity_inprogress;
						$data['dpt_pro_list'][$i]['total_activity_completed'] = $total_activity_completed;
						$i++;

					}
				}
			}
		}
		$html = $this->load->view('reports/pdfByActivityView',$data, true);
		$headerpdf=$this->load->view('reports/pdf_header',$data, true);

		$mpdf->SetHTMLHeader($headerpdf);
		$mpdf->WriteHTML($html);
		$mpdf->Output($filename.'.pdf','D'); /* it downloads the file into the user system, with give name*/
	}

	public function reportsByActivityExcel(){
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->get('dpt_id');
		$project_id_filter = $this->input->get('project_id');

		$QrCond = '';
		if($dpt_id){ $QrCond = " AND agency_id IN($dpt_id)"; }
		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';
		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name,agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");
		// echo $this->db->last_query(); die;
		if(!empty($dptListRes)){ $i=0;
			foreach($dptListRes as $dptVal){
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id, $project_id_filter);
				if (!empty($usersProjectList)){
					foreach ($usersProjectList as $proVal) {
						$project_id = $proVal->project_id;
						$project_title = $proVal->project_title;
						$total_activity = 0;
						$total_activity_notstarted = 0;
						$total_activity_inprogress = 0;
						$total_activity_completed = 0;

						$activityQr = "SELECT activity_progress FROM tbl_project_task_activity WHERE activity_delete_status = 'no' AND project_id = $project_id";
						$activityRes = $this->CustomMdl->rawQueryObject($activityQr);
						if(!empty($activityRes)){
							foreach($activityRes as $dataVal){
								$total_activity = $total_activity+1;
								$activity_progress = $dataVal->activity_progress;
								if($activity_progress == 0){
									$total_activity_notstarted = $total_activity_notstarted+1;
								}
								if($activity_progress < 100 && $activity_progress > 0){
									$total_activity_inprogress = $total_activity_inprogress+1;
								}
								if($activity_progress >= 100){
									$total_activity_completed = $total_activity_completed+1;
								}
							}
						}
						if($agency_sort_name !=''){
							$project_id = $agency_sort_name.'_'.$project_id;
						}
						$data['dpt_pro_list'][$i]['department_id'] = $department_id;
						$data['dpt_pro_list'][$i]['department_name'] = $department_name;
						$data['dpt_pro_list'][$i]['project_id'] = $project_id;
						$data['dpt_pro_list'][$i]['project_title'] = $project_title;
						$data['dpt_pro_list'][$i]['total_activity'] = $total_activity;
						$data['dpt_pro_list'][$i]['total_activity_notstarted'] = $total_activity_notstarted;
						$data['dpt_pro_list'][$i]['total_activity_inprogress'] = $total_activity_inprogress;
						$data['dpt_pro_list'][$i]['total_activity_completed'] = $total_activity_completed;
						$i++;

					}
				}
			}
		}

		include_once(FCPATH . 'vendor/excel/autoload.php');
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('report');
		$sheet->setCellValue('A1',  'S No.');
		$sheet->setCellValue('B1',  'Department Name');
		$sheet->setCellValue('C1',  'Project Id');
		$sheet->setCellValue('D1',  'Project Name');
		$sheet->setCellValue('E1',  'Total No. of Activities');
		$sheet->setCellValue('F1',  'Total No. of Activities not started');
		$sheet->setCellValue('G1',  'Total No. of Activities in progress');
		$sheet->setCellValue('H1',  'Total No. of Activities Completed');
		//$spreadsheet->getActiveSheet()->mergeCells('B3:K3');
		$sheet->getStyle("A1:H1")->getFont()->setBold(true);
		$spreadsheet->getActiveSheet()->getStyle('A1:H1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('80F5CAAC');
		$spreadsheet->getActiveSheet()->getStyle('A1:H1')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
		$spreadsheet->getActiveSheet()->getStyle('A1:H1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

		$rowNo = 1;
		$rowCount = 1;
		$columArr = array(1=>'A',2=>'B',3=>'C',4=>'D',5=>'E',6=>'F',7=>'G',8=>'H',9=>'I',10=>'J',11=>'K',12=>'L',13=>'M',14=>'N',15=>'O',16=>'P',17=>'Q',18=>'R',19=>'S',20=>'T',21=>'U',22=>'V',23=>'W',24=>'X',25=>'Y',26=>'Z',27=>'AA',28=>'AB',29=>'AC',30=>'AD');

		if(!empty($data['dpt_pro_list'])){ $i=0;
			foreach($data['dpt_pro_list'] as $dataVal){ $i++; $rowCount = $rowNo = $rowNo+1;

				$sheet->setCellValue("A$rowNo", $i);
				$sheet->setCellValue("B$rowNo", $dataVal['department_name']);
				$sheet->setCellValue("C$rowNo", $dataVal['project_id']);
				$sheet->setCellValue("D$rowNo", $dataVal['project_title']);
				$sheet->setCellValue("E$rowNo", $dataVal['total_activity']);
				$sheet->setCellValue("F$rowNo", $dataVal['total_activity_notstarted']);
				$sheet->setCellValue("G$rowNo", $dataVal['total_activity_inprogress']);
				$sheet->setCellValue("H$rowNo", $dataVal['total_activity_completed']);
			}
		}else{
			$spreadsheet->getActiveSheet()->mergeCells('A2:H2');
			$sheet->setCellValue("A2", 'Data not found');
		}
		$styleArray = ['borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['argb' => '000000'],],],];
		$spreadsheet->getActiveSheet()->getStyle("A1:H$rowCount")->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle("A1:H$rowCount")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
		$style_cell = array(
		   'alignment' => array(
			   'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
			   'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
		   )
		);
		$spreadsheet->getActiveSheet()->getStyle("A1:H$rowCount")->applyFromArray($style_cell);
		foreach($columArr as $col){
			$spreadsheet->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
		}
		$fileName = "report_by_activity_" . date('d_M_Y') . ".xlsx";
		$writer = new Xlsx($spreadsheet);
		ob_end_clean();
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');
	}




	// Funds reports---------------------------
	public function by_fund(){
		$data = array();
		//$data['departmentList'] = $this->CommonMdl->getResult('tbl_agency',$clms='*',array('agency_status'=>1, 'agency_role_id'=>4),array('col_name'=>'agency_name','order'=>'asc'));
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		$dpt_ids = "";
		if(!empty($user_pro_list)){
			foreach($user_pro_list as $proVal){
				if($proVal->project_department_id !=''){
				$dpt_ids .= $proVal->project_department_id .',';
				}
			}
		}
		$dpt_ids = rtrim($dpt_ids, ',');
		if($dpt_ids != ''){
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
		$data['html'] = $this->ajax_by_fund_data('no_json');
		$this->load->view('reports/reportByFundView', $data);
	}
	public function uc_report(){
		$data = array();
		//$data['departmentList'] = $this->CommonMdl->getResult('tbl_agency',$clms='*',array('agency_status'=>1, 'agency_role_id'=>4),array('col_name'=>'agency_name','order'=>'asc'));
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		$dpt_ids = "";
		if(!empty($user_pro_list)){
			foreach($user_pro_list as $proVal){
				if($proVal->project_department_id !=''){
				$dpt_ids .= $proVal->project_department_id .',';
				}
			}
		}
		
		$dpt_ids = rtrim($dpt_ids, ',');
		if($dpt_ids != ''){
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
		$data['html'] = $this->ajax_uc_report_data('no_json');
		$this->load->view('reports/ucReportView', $data);
	}

	public function ajax_by_fund_data($return_type='json_html'){
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->post('dpt_id');
		$project_id_filter = $this->input->post('project_id');

		$QrCond = '';
		if($dpt_id){ $QrCond = " AND agency_id IN($dpt_id)"; }
		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';
		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name,agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");
		// echo $this->db->last_query(); die;
		if(!empty($dptListRes)){ $i=0;
			foreach($dptListRes as $dptVal){
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id, $project_id_filter);
				//print_data($usersProjectList);
				if (!empty($usersProjectList)){
					foreach ($usersProjectList as $proVal) {
						$project_id = $proVal->project_id;
						$project_title = $proVal->project_title;
						$is_kumbh = $proVal->is_kumbh;
						$project_budget_cost = ($proVal->project_budget_cost!='' && $proVal->project_budget_cost > 0)?($proVal->project_budget_cost/100000):0;
						$total_spent = 0;
						$total_sanctionde = 0;
						$total_released = 0;

						$spent_per = 0;
						$release_per = 0;


						// $activityQr = "SELECT SUM(expenditure_incurred) as total_spent FROM tbl_project_task_activity WHERE activity_delete_status = 'no' AND project_id = $project_id";
						// $activityRes = $this->CustomMdl->rawQueryObject($activityQr);
						// if(!empty($activityRes) && (@$activityRes[0]->total_spent)){
							// $total_spent = $activityRes[0]->total_spent;
							// if($total_spent>0){ $total_spent = formatDecimalNumberNoRound(($total_spent/100000), 2); }
						// }
						$sanctionQr = "SELECT SUM(donar_amount_donated) as total_sanctionde FROM tbl_project_donar_agency_mapping WHERE project_id = $project_id";
						$sanctionRes = $this->CustomMdl->rawQueryObject($sanctionQr);
						if(!empty($sanctionRes) && (@$sanctionRes[0]->total_sanctionde)){
							$total_sanctionde = $sanctionRes[0]->total_sanctionde;
							if($total_sanctionde>0){ $total_sanctionde = formatDecimalNumberNoRound(($total_sanctionde/100000), 2); }
						}
						$releasedQr = "SELECT SUM(release_amount) as total_released FROM tbl_project_invoice_donar_agency_payment_release WHERE project_id = $project_id";
						$releasedRes = $this->CustomMdl->rawQueryObject($releasedQr);
						if(!empty($releasedRes) && (@$releasedRes[0]->total_released)){
							$total_released = $releasedRes[0]->total_released;
							if($total_released>0){ $total_released = formatDecimalNumberNoRound(($total_released/100000), 2); }
						}

						if($total_released>0 && $total_sanctionde>0){  $spent_per = (($total_released*100)/$total_sanctionde); }
						if($total_released>0 && $project_budget_cost>0){  $release_per = (($total_released*100)/$project_budget_cost); }

						if($agency_sort_name !=''){
							$project_id = $agency_sort_name.'_'.$project_id;
						}
						$data['dpt_pro_list'][$i]['department_id'] = $department_id;
						$data['dpt_pro_list'][$i]['department_name'] = $department_name;
						$data['dpt_pro_list'][$i]['project_id'] = $project_id;
						$data['dpt_pro_list'][$i]['project_title'] = $project_title;
						$data['dpt_pro_list'][$i]['is_kumbh'] = ($is_kumbh) ? 'Yes' : 'No';
						//$data['dpt_pro_list'][$i]['total_spent'] = formatDecimalNumberNoRound($total_spent, 2);
						$data['dpt_pro_list'][$i]['total_released'] = formatDecimalNumberNoRound($total_released, 2);
						$data['dpt_pro_list'][$i]['total_sanctionde'] = formatDecimalNumberNoRound($total_sanctionde, 2);
						$data['dpt_pro_list'][$i]['project_budget_cost'] = formatDecimalNumberNoRound($project_budget_cost, 2);

						$data['dpt_pro_list'][$i]['spent_per'] = formatDecimalNumberNoRound($spent_per, 2);
						$data['dpt_pro_list'][$i]['release_per'] = formatDecimalNumberNoRound($release_per, 2);
						$i++;

					}
				}
			}
		}
		$final['html'] = $this->load->view('reports/ajax/byFundViewAjax', $data, true);
		if($return_type == 'json_html'){
			echo json_encode($final);
			exit;
		}else{
			return $final['html'];
		}

	}

	public function ajax_uc_report_data($return_type='json_html'){
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->post('dpt_id');
		$project_id_filter = $this->input->post('project_id');

		$QrCond = '';
		if($dpt_id){ $QrCond = " AND agency_id IN($dpt_id)"; }
		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';
		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name,agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");
		// echo $this->db->last_query(); die;
		if(!empty($dptListRes)){ $i=0;
			foreach($dptListRes as $dptVal){
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id, $project_id_filter);
				//print_data($usersProjectList);
				if (!empty($usersProjectList)){
					foreach ($usersProjectList as $proVal) {
						$project_id =$pro_id= $proVal->project_id;
						$project_title = $proVal->project_title;
						$is_kumbh = $proVal->is_kumbh;
						$project_budget_cost = ($proVal->project_budget_cost!='' && $proVal->project_budget_cost > 0)?($proVal->project_budget_cost/100000):0;
						$total_spent = 0;
						$total_sanctionde = 0;
						$total_released = 0;

						$spent_per = 0;
						$release_per = 0;


						// $activityQr = "SELECT SUM(expenditure_incurred) as total_spent FROM tbl_project_task_activity WHERE activity_delete_status = 'no' AND project_id = $project_id";
						// $activityRes = $this->CustomMdl->rawQueryObject($activityQr);
						// if(!empty($activityRes) && (@$activityRes[0]->total_spent)){
							// $total_spent = $activityRes[0]->total_spent;
							// if($total_spent>0){ $total_spent = formatDecimalNumberNoRound(($total_spent/100000), 2); }
						// }
						$sanctionQr = "SELECT SUM(donar_amount_donated) as total_sanctionde FROM tbl_project_donar_agency_mapping WHERE project_id = $project_id";
						$sanctionRes = $this->CustomMdl->rawQueryObject($sanctionQr);
						if(!empty($sanctionRes) && (@$sanctionRes[0]->total_sanctionde)){
							$total_sanctionde = $sanctionRes[0]->total_sanctionde;
							if($total_sanctionde>0){ $total_sanctionde = formatDecimalNumberNoRound(($total_sanctionde/100000), 2); }
						}
						$releasedQr = "SELECT SUM(release_amount) as total_released FROM tbl_project_invoice_donar_agency_payment_release WHERE project_id = $project_id";
						$releasedRes = $this->CustomMdl->rawQueryObject($releasedQr);
						if(!empty($releasedRes) && (@$releasedRes[0]->total_released)){
							$total_released = $releasedRes[0]->total_released;
							if($total_released>0){ $total_released = formatDecimalNumberNoRound(($total_released/100000), 2); }
						}

						if($total_released>0 && $total_sanctionde>0){  $spent_per = (($total_released*100)/$total_sanctionde); }
						if($total_released>0 && $project_budget_cost>0){  $release_per = (($total_released*100)/$project_budget_cost); }

						if($agency_sort_name !=''){
							$project_id = $agency_sort_name.'_'.$project_id;
						}
						$data['dpt_pro_list'][$i]['department_id'] = $department_id;
						$data['dpt_pro_list'][$i]['department_name'] = $department_name;
						$data['dpt_pro_list'][$i]['project_id'] = $project_id;
						$data['dpt_pro_list'][$i]['pro_id'] = $pro_id;
						$data['dpt_pro_list'][$i]['project_title'] = $project_title;
						$data['dpt_pro_list'][$i]['is_kumbh'] = ($is_kumbh) ? 'Yes' : 'No';
						//$data['dpt_pro_list'][$i]['total_spent'] = formatDecimalNumberNoRound($total_spent, 2);
						$data['dpt_pro_list'][$i]['total_released'] = formatDecimalNumberNoRound($total_released, 2);
						$data['dpt_pro_list'][$i]['total_sanctionde'] = formatDecimalNumberNoRound($total_sanctionde, 2);
						$data['dpt_pro_list'][$i]['project_budget_cost'] = formatDecimalNumberNoRound($project_budget_cost, 2);

						$data['dpt_pro_list'][$i]['spent_per'] = formatDecimalNumberNoRound($spent_per, 2);
						$data['dpt_pro_list'][$i]['release_per'] = formatDecimalNumberNoRound($release_per, 2);
						$i++;

					}
				}
			}
		}
		$final['html'] = $this->load->view('reports/ajax/ucReportViewAjax', $data, true);
		if($return_type == 'json_html'){
			echo json_encode($final);
			exit;
		}else{
			return $final['html'];
		}

	}

	public function reportsByFundPdf(){
		include_once(FCPATH . 'vendor/mpdf/lib/autoload.php');
		$mpdf = new \Mpdf\Mpdf([
			'mode' => 'landscape', // Set orientation to landscape
			'format' => 'A4-L',   // Set the page format to A4 landscape
			'margin_left'=> 1,
			'margin_right'=> 1,
			'margin_top'=> 25,
			'margin_bottom'=> 3,
		]);
		$data=array();
		$filename = 'report_fund_'.date('d_M_Y');
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->get('dpt_id');
		$project_id_filter = $this->input->get('project_id');
		$data['headTitle'] = 'Fund Wise Progress Report';

		$QrCond = '';
		if($dpt_id){ $QrCond = " AND agency_id IN($dpt_id)"; }
		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';
		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name,agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");
		// echo $this->db->last_query(); die;
		if(!empty($dptListRes)){ $i=0;
			foreach($dptListRes as $dptVal){
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id, $project_id_filter);
				if (!empty($usersProjectList)){
					foreach ($usersProjectList as $proVal) {
						$project_id = $proVal->project_id;
						$project_title = $proVal->project_title;
						$is_kumbh = $proVal->is_kumbh;
						$project_budget_cost = ($proVal->project_budget_cost!='' && $proVal->project_budget_cost > 0)?($proVal->project_budget_cost/100000):0;
						$total_spent = 0;
						$total_sanctionde = 0;
						$total_released = 0;

						$spent_per = 0;
						$release_per = 0;


						// $activityQr = "SELECT SUM(expenditure_incurred) as total_spent FROM tbl_project_task_activity WHERE activity_delete_status = 'no' AND project_id = $project_id";
						// $activityRes = $this->CustomMdl->rawQueryObject($activityQr);
						// if(!empty($activityRes) && (@$activityRes[0]->total_spent)){
							// $total_spent = $activityRes[0]->total_spent;
							// if($total_spent>0){ $total_spent = formatDecimalNumberNoRound(($total_spent/100000), 2); }
						// }
						$sanctionQr = "SELECT SUM(donar_amount_donated) as total_sanctionde FROM tbl_project_donar_agency_mapping WHERE project_id = $project_id";
						$sanctionRes = $this->CustomMdl->rawQueryObject($sanctionQr);
						if(!empty($sanctionRes) && (@$sanctionRes[0]->total_sanctionde)){
							$total_sanctionde = $sanctionRes[0]->total_sanctionde;
							if($total_sanctionde>0){ $total_sanctionde = formatDecimalNumberNoRound(($total_sanctionde/100000), 2); }
						}
						$releasedQr = "SELECT SUM(release_amount) as total_released FROM tbl_project_invoice_donar_agency_payment_release WHERE project_id = $project_id";
						$releasedRes = $this->CustomMdl->rawQueryObject($releasedQr);
						if(!empty($releasedRes) && (@$releasedRes[0]->total_released)){
							$total_released = $releasedRes[0]->total_released;
							if($total_released>0){ $total_released = formatDecimalNumberNoRound(($total_released/100000), 2); }
						}

						if($total_released>0 && $total_sanctionde>0){  $spent_per = (($total_released*100)/$total_sanctionde); }
						if($total_released>0 && $project_budget_cost>0){  $release_per = (($total_released*100)/$project_budget_cost); }

						if($agency_sort_name !=''){
							$project_id = $agency_sort_name.'_'.$project_id;
						}
						$data['dpt_pro_list'][$i]['department_id'] = $department_id;
						$data['dpt_pro_list'][$i]['department_name'] = $department_name;
						$data['dpt_pro_list'][$i]['project_id'] = $project_id;
						$data['dpt_pro_list'][$i]['project_title'] = $project_title;
						$data['dpt_pro_list'][$i]['is_kumbh'] = ($is_kumbh) ? 'Yes' : 'No';
						//$data['dpt_pro_list'][$i]['total_spent'] = formatDecimalNumberNoRound($total_spent, 2);
						$data['dpt_pro_list'][$i]['total_released'] = formatDecimalNumberNoRound($total_released, 2);
						$data['dpt_pro_list'][$i]['total_sanctionde'] = formatDecimalNumberNoRound($total_sanctionde, 2);
						$data['dpt_pro_list'][$i]['project_budget_cost'] = formatDecimalNumberNoRound($project_budget_cost, 2);

						$data['dpt_pro_list'][$i]['spent_per'] = formatDecimalNumberNoRound($spent_per, 2);
						$data['dpt_pro_list'][$i]['release_per'] = formatDecimalNumberNoRound($release_per, 2);
						$i++;

					}
				}

			}
		}
		$headerpdf=$this->load->view('reports/pdf_header',$data, true);
		// $html =  $this->load->view('reports/pdfByTpiView',$data, true);

		$mpdf->SetHTMLHeader($headerpdf);
		$html = $this->load->view('reports/pdfByFundView',$data, true);
		$mpdf->WriteHTML($html);
		$mpdf->Output($filename.'.pdf','D'); /* it downloads the file into the user system, with give name*/
	}

	public function ucReportsPdf(){
		include_once(FCPATH . 'vendor/mpdf/lib/autoload.php');
		$mpdf = new \Mpdf\Mpdf([
			'mode' => 'landscape', // Set orientation to landscape
			'format' => 'A4-P',   // Set the page format to A4 landscape
			'margin_left'=> 1,
			'margin_right'=> 1,
			'margin_top'=> 25,
			'margin_bottom'=> 3,
		]);
		$data=array();
		$filename = 'report_fund_'.date('d_M_Y');
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->get('dpt_id');
		$project_id_filter = $this->input->get('project_id');
		$data['headTitle'] = 'Fund Wise Progress Report';

		$QrCond = '';
		if($dpt_id){ $QrCond = " AND agency_id IN($dpt_id)"; }
		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';
		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name,agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");
		// echo $this->db->last_query(); die;
		if(!empty($dptListRes)){ $i=0;
			foreach($dptListRes as $dptVal){
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id, $project_id_filter);
				if (!empty($usersProjectList)){
					foreach ($usersProjectList as $proVal) {
						$project_id = $proVal->project_id;
						$project_title = $proVal->project_title;
						$is_kumbh = $proVal->is_kumbh;
						$project_budget_cost = ($proVal->project_budget_cost!='' && $proVal->project_budget_cost > 0)?($proVal->project_budget_cost/100000):0;
						$total_spent = 0;
						$total_sanctionde = 0;
						$total_released = 0;

						$spent_per = 0;
						$release_per = 0;


						// $activityQr = "SELECT SUM(expenditure_incurred) as total_spent FROM tbl_project_task_activity WHERE activity_delete_status = 'no' AND project_id = $project_id";
						// $activityRes = $this->CustomMdl->rawQueryObject($activityQr);
						// if(!empty($activityRes) && (@$activityRes[0]->total_spent)){
							// $total_spent = $activityRes[0]->total_spent;
							// if($total_spent>0){ $total_spent = formatDecimalNumberNoRound(($total_spent/100000), 2); }
						// }
						$sanctionQr = "SELECT SUM(donar_amount_donated) as total_sanctionde FROM tbl_project_donar_agency_mapping WHERE project_id = $project_id";
						$sanctionRes = $this->CustomMdl->rawQueryObject($sanctionQr);
						if(!empty($sanctionRes) && (@$sanctionRes[0]->total_sanctionde)){
							$total_sanctionde = $sanctionRes[0]->total_sanctionde;
							if($total_sanctionde>0){ $total_sanctionde = formatDecimalNumberNoRound(($total_sanctionde/100000), 2); }
						}
						$releasedQr = "SELECT SUM(release_amount) as total_released FROM tbl_project_invoice_donar_agency_payment_release WHERE project_id = $project_id";
						$releasedRes = $this->CustomMdl->rawQueryObject($releasedQr);
						if(!empty($releasedRes) && (@$releasedRes[0]->total_released)){
							$total_released = $releasedRes[0]->total_released;
							if($total_released>0){ $total_released = formatDecimalNumberNoRound(($total_released/100000), 2); }
						}

						if($total_released>0 && $total_sanctionde>0){  $spent_per = (($total_released*100)/$total_sanctionde); }
						if($total_released>0 && $project_budget_cost>0){  $release_per = (($total_released*100)/$project_budget_cost); }

						if($agency_sort_name !=''){
							$project_id = $agency_sort_name.'_'.$project_id;
						}
						$data['dpt_pro_list'][$i]['department_id'] = $department_id;
						$data['dpt_pro_list'][$i]['department_name'] = $department_name;
						$data['dpt_pro_list'][$i]['project_id'] = $project_id;
						$data['dpt_pro_list'][$i]['project_title'] = $project_title;
						$data['dpt_pro_list'][$i]['is_kumbh'] = ($is_kumbh) ? 'Yes' : 'No';
						//$data['dpt_pro_list'][$i]['total_spent'] = formatDecimalNumberNoRound($total_spent, 2);
						$data['dpt_pro_list'][$i]['total_released'] = formatDecimalNumberNoRound($total_released, 2);
						$data['dpt_pro_list'][$i]['total_sanctionde'] = formatDecimalNumberNoRound($total_sanctionde, 2);
						$data['dpt_pro_list'][$i]['project_budget_cost'] = formatDecimalNumberNoRound($project_budget_cost, 2);

						$data['dpt_pro_list'][$i]['spent_per'] = formatDecimalNumberNoRound($spent_per, 2);
						$data['dpt_pro_list'][$i]['release_per'] = formatDecimalNumberNoRound($release_per, 2);
						$i++;

					}
				}

			}
		}
		$headerpdf=$this->load->view('reports/pdf_header',$data, true);
		// $html =  $this->load->view('reports/pdfByTpiView',$data, true);

		$mpdf->SetHTMLHeader($headerpdf);
		$html = $this->load->view('reports/pdfUcReportView',$data, true);
		$mpdf->WriteHTML($html);
		$mpdf->Output($filename.'.pdf','i'); /* it downloads the file into the user system, with give name*/
	}

	public function reportsByFundExcel(){
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->get('dpt_id');
		$project_id_filter = $this->input->get('project_id');

		$QrCond = '';
		if($dpt_id){ $QrCond = " AND agency_id IN($dpt_id)"; }
		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';
		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name,agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");
		// echo $this->db->last_query(); die;
		if(!empty($dptListRes)){ $i=0;
			foreach($dptListRes as $dptVal){
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id, $project_id_filter);
				if (!empty($usersProjectList)){
					foreach ($usersProjectList as $proVal) {
						$project_id = $proVal->project_id;
						$project_title = $proVal->project_title;
						$is_kumbh = $proVal->is_kumbh;
						$project_budget_cost = ($proVal->project_budget_cost!='' && $proVal->project_budget_cost > 0)?($proVal->project_budget_cost/100000):0;
						$total_spent = 0;
						$total_sanctionde = 0;
						$total_released = 0;

						$spent_per = 0;
						$release_per = 0;


						// $activityQr = "SELECT SUM(expenditure_incurred) as total_spent FROM tbl_project_task_activity WHERE activity_delete_status = 'no' AND project_id = $project_id";
						// $activityRes = $this->CustomMdl->rawQueryObject($activityQr);
						// if(!empty($activityRes) && (@$activityRes[0]->total_spent)){
							// $total_spent = $activityRes[0]->total_spent;
							// if($total_spent>0){ $total_spent = formatDecimalNumberNoRound(($total_spent/100000), 2); }
						// }
						$sanctionQr = "SELECT SUM(donar_amount_donated) as total_sanctionde FROM tbl_project_donar_agency_mapping WHERE project_id = $project_id";
						$sanctionRes = $this->CustomMdl->rawQueryObject($sanctionQr);
						if(!empty($sanctionRes) && (@$sanctionRes[0]->total_sanctionde)){
							$total_sanctionde = $sanctionRes[0]->total_sanctionde;
							if($total_sanctionde>0){ $total_sanctionde = formatDecimalNumberNoRound(($total_sanctionde/100000), 2); }
						}
						$releasedQr = "SELECT SUM(release_amount) as total_released FROM tbl_project_invoice_donar_agency_payment_release WHERE project_id = $project_id";
						$releasedRes = $this->CustomMdl->rawQueryObject($releasedQr);
						if(!empty($releasedRes) && (@$releasedRes[0]->total_released)){
							$total_released = $releasedRes[0]->total_released;
							if($total_released>0){ $total_released = formatDecimalNumberNoRound(($total_released/100000), 2); }
						}

						if($total_released>0 && $total_sanctionde>0){  $spent_per = (($total_released*100)/$total_sanctionde); }
						if($total_released>0 && $project_budget_cost>0){  $release_per = (($total_released*100)/$project_budget_cost); }

						if($agency_sort_name !=''){
							$project_id = $agency_sort_name.'_'.$project_id;
						}
						$data['dpt_pro_list'][$i]['department_id'] = $department_id;
						$data['dpt_pro_list'][$i]['department_name'] = $department_name;
						$data['dpt_pro_list'][$i]['project_id'] = $project_id;
						$data['dpt_pro_list'][$i]['project_title'] = $project_title;
						$data['dpt_pro_list'][$i]['is_kumbh'] = ($is_kumbh) ? 'Yes' : 'No';
						//$data['dpt_pro_list'][$i]['total_spent'] = formatDecimalNumberNoRound($total_spent, 2);
						$data['dpt_pro_list'][$i]['total_released'] = formatDecimalNumberNoRound($total_released, 2);
						$data['dpt_pro_list'][$i]['total_sanctionde'] = formatDecimalNumberNoRound($total_sanctionde, 2);
						$data['dpt_pro_list'][$i]['project_budget_cost'] = formatDecimalNumberNoRound($project_budget_cost, 2);

						$data['dpt_pro_list'][$i]['spent_per'] = formatDecimalNumberNoRound($spent_per, 2);
						$data['dpt_pro_list'][$i]['release_per'] = formatDecimalNumberNoRound($release_per, 2);
						$i++;

					}
				}
			}
		}

		include_once(FCPATH . 'vendor/excel/autoload.php');
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('report');
		$sheet->setCellValue('A1',  'S No.');
		$sheet->setCellValue('B1',  'Department Name');
		$sheet->setCellValue('C1',  'Project Id');
		$sheet->setCellValue('D1',  'Project Name');
		$sheet->setCellValue('E1',  'Fund Sanctioned(in Lakhs)');
		$sheet->setCellValue('F1',  'Fund Released(in Lakhs)');
		$sheet->setCellValue('G1',  'Fund Spent(in Lakhs)');
		$sheet->setCellValue('H1',  '% Fund Spent by Fund Released');
		$sheet->setCellValue('I1',  '% Fund Spent by Fund Sanctioned');
		$sheet->setCellValue('J1',  'Kumbh Sanctioned');
		//$spreadsheet->getActiveSheet()->mergeCells('B3:K3');
		$sheet->getStyle("A1:I1")->getFont()->setBold(true);
		$spreadsheet->getActiveSheet()->getStyle('A1:J1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('80F5CAAC');
		$spreadsheet->getActiveSheet()->getStyle('A1:J1')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
		$spreadsheet->getActiveSheet()->getStyle('A1:J1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

		$rowNo = 1;
		$rowCount = 1;
		$columArr = array(1=>'A',2=>'B',3=>'C',4=>'D',5=>'E',6=>'F',7=>'G',8=>'H',9=>'I',10=>'J',11=>'K',12=>'L',13=>'M',14=>'N',15=>'O',16=>'P',17=>'Q',18=>'R',19=>'S',20=>'T',21=>'U',22=>'V',23=>'W',24=>'X',25=>'Y',26=>'Z',27=>'AA',28=>'AB',29=>'AC',30=>'AD');

		if(!empty($data['dpt_pro_list'])){ $i=0;
			foreach($data['dpt_pro_list'] as $dataVal){ $i++; $rowCount = $rowNo = $rowNo+1;

				$sheet->setCellValue("A$rowNo", $i);
				$sheet->setCellValue("B$rowNo", $dataVal['department_name']);
				$sheet->setCellValue("C$rowNo", $dataVal['project_id']);
				$sheet->setCellValue("D$rowNo", $dataVal['project_title']);
				$sheet->setCellValue("E$rowNo", $dataVal['project_budget_cost']);
				$sheet->setCellValue("F$rowNo", $dataVal['total_sanctionde']);
				$sheet->setCellValue("G$rowNo", $dataVal['total_released']);
				$sheet->setCellValue("H$rowNo", $dataVal['spent_per']);
				$sheet->setCellValue("I$rowNo", $dataVal['release_per']);
				$sheet->setCellValue("J$rowNo", $dataVal['is_kumbh']);
			}
		}else{
			$spreadsheet->getActiveSheet()->mergeCells('A2:J2');
			$sheet->setCellValue("A2", 'Data not found');
		}
		$styleArray = ['borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['argb' => '000000'],],],];
		$spreadsheet->getActiveSheet()->getStyle("A1:J$rowCount")->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle("A1:J$rowCount")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
		$style_cell = array(
		   'alignment' => array(
			   'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
			   'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
		   )
		);
		$spreadsheet->getActiveSheet()->getStyle("A1:J$rowCount")->applyFromArray($style_cell);
		foreach($columArr as $col){
			$spreadsheet->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
		}
		$fileName = "report_by_fund_" . date('d_M_Y') . ".xlsx";
		$writer = new Xlsx($spreadsheet);
		ob_end_clean();
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');
	}




	// Funds reports---------------------------
	public function by_tpi(){
		$data = array();
		$data['departmentList'] = $this->CommonMdl->getResult('tbl_agency',$clms='*',array('agency_status'=>1, 'agency_role_id'=>4),array('col_name'=>'agency_name','order'=>'asc'));
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		$dpt_ids = "";
		if(!empty($user_pro_list)){
			foreach($user_pro_list as $proVal){
				if($proVal->project_department_id !=''){
				$dpt_ids .= $proVal->project_department_id .',';
				}
			}
		}
		$dpt_ids = rtrim($dpt_ids, ',');
		if($dpt_ids != ''){
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
		$data['html'] = $this->ajax_by_tpi_data('no_json');
		$this->load->view('reports/reportByTpiView', $data);
	}

	public function ajax_by_tpi_data($return_type='json_html'){
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->post('dpt_id');
		$project_id = $this->input->post('project_id');

		$QrCond = '';
		$ProQrCond = '';
		if($dpt_id){ $QrCond = " AND agency_id IN($dpt_id)"; }
		if($project_id){ $ProQrCond = " AND tbl_project.project_id=$project_id"; }
		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';
		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name,agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");
		if(!empty($dptListRes)){ $i=0;
			foreach($dptListRes as $dptVal){
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;

				//$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id, $project_id);
				$tpiQr = "SELECT tbl_tpi.*, tbl_agency.agency_name, tbl_project.project_title, tbl_user.user_full_name, tbl_user.user_mobile
					FROM tbl_tpi
					JOIN tbl_agency on tbl_agency.agency_id = tbl_tpi.agency_id
					JOIN tbl_project on tbl_project.project_id = tbl_tpi.project_id
					JOIN tbl_user on tbl_user.user_id = tbl_tpi.supervisor_user_id
					JOIN tbl_user_project on tbl_user_project.project_id = tbl_tpi.project_id
					WHERE tbl_tpi.is_delete=0 AND  tbl_project.project_department_id=$department_id AND tbl_user_project.user_id=$user_id And tbl_project.project_status=1 $ProQrCond GROUP BY tbl_tpi.tpi_id ORDER BY tbl_tpi.tpi_id DESC";
				$tpiList = $this->CustomMdl->rawQueryObject($tpiQr);
				//echo $this->db->last_query(); die;
				// print_data($dptListRes);
				if (!empty($tpiList)){
					foreach ($tpiList as $proVal) {
						$tpi_id = $proVal->tpi_id;
						$project_id = $proVal->project_id;
						$project_title = $proVal->project_title;
						$inspection_authority = $proVal->agency_name;
						$tpi_premises = $proVal->tpi_premises;
						$supervisors_name = $proVal->user_full_name;
						$supervisors_mob = $proVal->user_mobile;
						$inspection_date = $proVal->inspection_date;
						$inspection_status='';
						if($proVal->inspection_status == 1){ $inspection_status = 'In-progress'; }
						elseif($proVal->inspection_status == 2){$inspection_status = 'Completed By Department'; }
						// else if($proVal->inspection_status == 3){ $inspection_status = 'Verified'; }
						// elseif($proVal->inspection_status == 4){$inspection_status = 'Delayed'; }
						elseif($proVal->inspection_status == 5){$inspection_status = 'Complaint'; }
						if($agency_sort_name !=''){
							$project_id = $agency_sort_name.'_'.$project_id;
						}
						$data['dpt_pro_list'][$i]['department_id'] = $department_id;
						$data['dpt_pro_list'][$i]['department_name'] = $department_name;
						$data['dpt_pro_list'][$i]['project_id'] = $project_id;
						$data['dpt_pro_list'][$i]['project_title'] = $project_title;
						$data['dpt_pro_list'][$i]['inspection_authority'] = $inspection_authority;
						$data['dpt_pro_list'][$i]['tpi_premises'] = $tpi_premises;
						$data['dpt_pro_list'][$i]['supervisors_name'] = $supervisors_name;
						$data['dpt_pro_list'][$i]['supervisors_mob'] = $supervisors_mob;
						$data['dpt_pro_list'][$i]['inspection_date'] = date('d-m-Y', @strtotime($inspection_date));
						$data['dpt_pro_list'][$i]['inspection_status'] = $inspection_status;

						if($proVal->deviation_identified ==1){ $deviation_identified = 'Yes'; }else{ $deviation_identified = 'No';}
						$data['dpt_pro_list'][$i]['deviation_identified'] = $deviation_identified;
						$data['dpt_pro_list'][$i]['observationDocCount'] = $this->CommonMdl->observationDocCount($proVal->tpi_id);
						$data['dpt_pro_list'][$i]['childObservationDocCount'] = $this->CommonMdl->childObservationDocCount($proVal->tpi_id);

						$data['dpt_pro_list'][$i]['obsr_comment_arr'] = array();
						$observationList = $this->CommonMdl->getResult('tbl_tpi_observation',$clms='tpi_observation_id, description, response_time, created_on,observation_status',array('is_delete'=>0, 'tpi_id' => $tpi_id),array('col_name'=>'tpi_observation_id','order'=>'asc'));
						if(!empty($observationList)){ $j=0;
							foreach($observationList as $dataVal){
								$data['dpt_pro_list'][$i]['obsr_comment_arr'][$j]['description']  = $dataVal->description;
								$data['dpt_pro_list'][$i]['obsr_comment_arr'][$j]['response_time']  = $dataVal->response_time;
								$data['dpt_pro_list'][$i]['obsr_comment_arr'][$j]['created_on']  = $dataVal->created_on;
								$data['dpt_pro_list'][$i]['obsr_comment_arr'][$j]['observation_status']  = $dataVal->observation_status;
								$data['dpt_pro_list'][$i]['obsr_comment_arr'][$j]['docsObj'] = []; //$this->CommonMdl->getResult('tbl_tpi_observation_doc',$clms='tpi_observation_doc_id, doc_name',array('is_delete'=>0, 'tpi_observation_id' => $dataVal->tpi_observation_id),array('col_name'=>'tpi_observation_doc_id','order'=>'desc'));
								$j++;
							}
						}
						$i++;

					}
				}
			}
		}
		//print_data($data);
		$final['html'] = $this->load->view('reports/ajax/byTpiViewAjax', $data, true);
		if($return_type == 'json_html'){
			echo json_encode($final);
			exit;
		}else{
			return $final['html'];
		}

	}

	public function reportsByTpiPdf(){
		include_once(FCPATH . 'vendor/mpdf/lib/autoload.php');
		// $mpdf = new \Mpdf\Mpdf();
		$mpdf = new \Mpdf\Mpdf([
			'mode' => 'landscape', // Set orientation to landscape
			'format' => 'A4-L',   // Set the page format to A4 landscape
			'margin_left'=> 1,
			'margin_right'=> 1,
			'margin_top'=> 25,
			'margin_bottom'=> 3,
		]);
		$data=array();
		$filename = 'report_tpi_'.date('d_M_Y');
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->get('dpt_id');
		$project_id = $this->input->get('project_id');
		$data['headTitle'] = 'Third Party Inspection Report';

		$QrCond = '';
		$ProQrCond = '';

		if($dpt_id){ $QrCond = " AND agency_id IN($dpt_id)"; }
		if($project_id){ $ProQrCond = " AND tbl_project.project_id=$project_id"; }
		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';

		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name,agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");
		if(!empty($dptListRes)){ $i=0;
			foreach($dptListRes as $dptVal){
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;
				//$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id, $project_id);
				$tpiQr = "SELECT tbl_tpi.*, tbl_agency.agency_name, tbl_project.project_title, tbl_user.user_full_name, tbl_user.user_mobile
					FROM tbl_tpi
					JOIN tbl_agency on tbl_agency.agency_id = tbl_tpi.agency_id
					JOIN tbl_project on tbl_project.project_id = tbl_tpi.project_id
					JOIN tbl_user on tbl_user.user_id = tbl_tpi.supervisor_user_id
					JOIN tbl_user_project on tbl_user_project.project_id = tbl_tpi.project_id
					WHERE tbl_tpi.is_delete=0 AND  tbl_project.project_department_id=$department_id AND tbl_user_project.user_id=$user_id And tbl_project.project_status=1 $ProQrCond GROUP BY tbl_tpi.tpi_id ORDER BY tbl_tpi.tpi_id DESC";
				$tpiList = $this->CustomMdl->rawQueryObject($tpiQr);
				if (!empty($tpiList)){
					foreach ($tpiList as $proVal) {
						$tpi_id = $proVal->tpi_id;
						$project_id = $proVal->project_id;
						$project_title = $proVal->project_title;
						$inspection_authority = $proVal->agency_name;
						$tpi_premises = $proVal->tpi_premises;
						$supervisors_name = $proVal->user_full_name;
						$supervisors_mob = $proVal->user_mobile;
						$inspection_date = $proVal->inspection_date;
						$inspection_status='';
						if($proVal->inspection_status == 1){ $inspection_status = 'In-progress'; }
						elseif($proVal->inspection_status == 2){$inspection_status = 'Completed By Department'; }
						// else if($proVal->inspection_status == 3){ $inspection_status = 'Verified'; }
						// elseif($proVal->inspection_status == 4){$inspection_status = 'Delayed'; }
						elseif($proVal->inspection_status == 5){$inspection_status = 'Complaint'; }
						if($agency_sort_name !=''){
							$project_id = $agency_sort_name.'_'.$project_id;
						}
						$data['dpt_pro_list'][$i]['department_id'] = $department_id;
						$data['dpt_pro_list'][$i]['department_name'] = $department_name;
						$data['dpt_pro_list'][$i]['project_id'] = $project_id;
						$data['dpt_pro_list'][$i]['project_title'] = $project_title;
						$data['dpt_pro_list'][$i]['inspection_authority'] = $inspection_authority;
						$data['dpt_pro_list'][$i]['tpi_premises'] = $tpi_premises;
						$data['dpt_pro_list'][$i]['supervisors_name'] = $supervisors_name;
						$data['dpt_pro_list'][$i]['supervisors_mob'] = $supervisors_mob;
						$data['dpt_pro_list'][$i]['inspection_date'] = date('d-m-Y', @strtotime($inspection_date));
						$data['dpt_pro_list'][$i]['inspection_status'] = $inspection_status;
						if($proVal->deviation_identified ==1){ $deviation_identified = 'Yes'; }else{ $deviation_identified = 'No';}
						$data['dpt_pro_list'][$i]['deviation_identified'] = $deviation_identified;
						$data['dpt_pro_list'][$i]['observationDocCount'] = $this->CommonMdl->observationDocCount($proVal->tpi_id);
						$data['dpt_pro_list'][$i]['childObservationDocCount'] = $this->CommonMdl->childObservationDocCount($proVal->tpi_id);

						$data['dpt_pro_list'][$i]['obsr_comment_arr'] = array();
						$observationList = $this->CommonMdl->getResult('tbl_tpi_observation',$clms='tpi_observation_id, description, response_time, created_on,observation_status',array('is_delete'=>0, 'tpi_id' => $tpi_id),array('col_name'=>'tpi_observation_id','order'=>'asc'));
						if(!empty($observationList)){ $j=0;
							foreach($observationList as $dataVal){
								$data['dpt_pro_list'][$i]['obsr_comment_arr'][$j]['description']  = $dataVal->description;
								$data['dpt_pro_list'][$i]['obsr_comment_arr'][$j]['response_time']  = $dataVal->response_time;
								$data['dpt_pro_list'][$i]['obsr_comment_arr'][$j]['created_on']  = $dataVal->created_on;
								$data['dpt_pro_list'][$i]['obsr_comment_arr'][$j]['observation_status']  = $dataVal->observation_status;
								$data['dpt_pro_list'][$i]['obsr_comment_arr'][$j]['docsObj'] = []; //$this->CommonMdl->getResult('tbl_tpi_observation_doc',$clms='tpi_observation_doc_id, doc_name',array('is_delete'=>0, 'tpi_observation_id' => $dataVal->tpi_observation_id),array('col_name'=>'tpi_observation_doc_id','order'=>'desc'));
								$j++;
							}
						}
						$i++;

					}
				}
			}
		}

		$headerpdf=$this->load->view('reports/pdf_header',$data, true);
		$html =  $this->load->view('reports/pdfByTpiView',$data, true);

		$mpdf->SetHTMLHeader($headerpdf);

		$mpdf->WriteHTML($html);
		$mpdf->Output($filename.'.pdf','D'); /* it downloads the file into the user system, with give name*/
	}

	public function reportsByTpiExcel(){
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->get('dpt_id');
		$project_id = $this->input->get('project_id');
		$QrCond = '';
		$ProQrCond = '';
		if($dpt_id){ $QrCond = " AND agency_id IN($dpt_id)"; }
		if($project_id){ $ProQrCond = " AND tbl_project.project_id=$project_id"; }
		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';
		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name,agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");
		if(!empty($dptListRes)){ $i=0;
			foreach($dptListRes as $dptVal){
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;
				//$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id, $project_id);
				$tpiQr = "SELECT tbl_tpi.*, tbl_agency.agency_name, tbl_project.project_title, tbl_user.user_full_name, tbl_user.user_mobile
					FROM tbl_tpi
					JOIN tbl_agency on tbl_agency.agency_id = tbl_tpi.agency_id
					JOIN tbl_project on tbl_project.project_id = tbl_tpi.project_id
					JOIN tbl_user on tbl_user.user_id = tbl_tpi.supervisor_user_id
					JOIN tbl_user_project on tbl_user_project.project_id = tbl_tpi.project_id
					WHERE tbl_tpi.is_delete=0 AND  tbl_project.project_department_id=$department_id AND tbl_user_project.user_id=$user_id  And tbl_project.project_status=1 $ProQrCond GROUP BY tbl_tpi.tpi_id ORDER BY tbl_tpi.tpi_id DESC";
				$tpiList = $this->CustomMdl->rawQueryObject($tpiQr);
				if (!empty($tpiList)){
					foreach ($tpiList as $proVal) {
						$tpi_id = $proVal->tpi_id;
						$project_id = $proVal->project_id;
						$project_title = $proVal->project_title;
						$inspection_authority = $proVal->agency_name;
						$tpi_premises = $proVal->tpi_premises;
						$supervisors_name = $proVal->user_full_name;
						$supervisors_mob = $proVal->user_mobile;
						$inspection_date = $proVal->inspection_date;
						$inspection_status='';
						if($proVal->inspection_status == 1){ $inspection_status = 'In-progress'; }
						elseif($proVal->inspection_status == 2){$inspection_status = 'Completed By Department'; }
						// else if($proVal->inspection_status == 3){ $inspection_status = 'Verified'; }
						// elseif($proVal->inspection_status == 4){$inspection_status = 'Delayed'; }
						elseif($proVal->inspection_status == 5){$inspection_status = 'Complaint'; }
						if($agency_sort_name !=''){
							$project_id = $agency_sort_name.'_'.$project_id;
						}
						$data['dpt_pro_list'][$i]['department_id'] = $department_id;
						$data['dpt_pro_list'][$i]['department_name'] = $department_name;
						$data['dpt_pro_list'][$i]['project_id'] = $project_id;
						$data['dpt_pro_list'][$i]['project_title'] = $project_title;
						$data['dpt_pro_list'][$i]['inspection_authority'] = $inspection_authority;
						$data['dpt_pro_list'][$i]['tpi_premises'] = $tpi_premises;
						$data['dpt_pro_list'][$i]['supervisors_name'] = $supervisors_name;
						$data['dpt_pro_list'][$i]['supervisors_mob'] = $supervisors_mob;
						$data['dpt_pro_list'][$i]['inspection_date'] = date('d-m-Y', @strtotime($inspection_date));
						$data['dpt_pro_list'][$i]['inspection_status'] = $inspection_status;
						if($proVal->deviation_identified ==1){ $deviation_identified = 'Yes'; }else{ $deviation_identified = 'No';}
						$data['dpt_pro_list'][$i]['deviation_identified'] = $deviation_identified;
						$data['dpt_pro_list'][$i]['observationDocCount'] = $this->CommonMdl->observationDocCount($proVal->tpi_id);
						$data['dpt_pro_list'][$i]['childObservationDocCount'] = $this->CommonMdl->childObservationDocCount($proVal->tpi_id);
						$data['dpt_pro_list'][$i]['obsr_comment_arr'] = array();
						$observationList = $this->CommonMdl->getResult('tbl_tpi_observation',$clms='tpi_observation_id, description, response_time, created_on,observation_status',array('is_delete'=>0, 'tpi_id' => $tpi_id),array('col_name'=>'tpi_observation_id','order'=>'asc'));
						if(!empty($observationList)){ $j=0;
							foreach($observationList as $dataVal){
								$data['dpt_pro_list'][$i]['obsr_comment_arr'][$j]['description']  = $dataVal->description;
								$data['dpt_pro_list'][$i]['obsr_comment_arr'][$j]['response_time']  = $dataVal->response_time;
								$data['dpt_pro_list'][$i]['obsr_comment_arr'][$j]['created_on']  = $dataVal->created_on;
								$data['dpt_pro_list'][$i]['obsr_comment_arr'][$j]['observation_status']  = $dataVal->observation_status;
								$data['dpt_pro_list'][$i]['obsr_comment_arr'][$j]['docsObj'] = []; //$this->CommonMdl->getResult('tbl_tpi_observation_doc',$clms='tpi_observation_doc_id, doc_name',array('is_delete'=>0, 'tpi_observation_id' => $dataVal->tpi_observation_id),array('col_name'=>'tpi_observation_doc_id','order'=>'desc'));
								$j++;
							}
						}
						$i++;

					}
				}
			}
		}
		//print_data($data);
		include_once(FCPATH . 'vendor/excel/autoload.php');
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('report');
		$sheet->setCellValue('A1',  'S No.');
		$sheet->setCellValue('B1',  'Inspection Authority');
		$sheet->setCellValue('C1',  'Project Name');
		$sheet->setCellValue('D1',  'TPI Conducted Premises');
		$sheet->setCellValue('E1',  'Date of Inspection');
		$sheet->setCellValue('F1',  'Supervisor Name');
		$sheet->setCellValue('G1',  'Supervisor Contact No.');
		$sheet->setCellValue('H1',  'Inspection Status');
		$sheet->setCellValue('I1',  'Deviation Identified');
		$sheet->setCellValue('J1',  'Total TPI Doc');
		$sheet->setCellValue('K1',  'Total ATR Doc');
		$sheet->setCellValue('L1',  'Observations');
		$sheet->setCellValue('M1',  'Observation Status');

		//$sheet->setCellValue('N1',  'Document');
		//$spreadsheet->getActiveSheet()->mergeCells('B3:K3');
		$sheet->getStyle("A1:K1")->getFont()->setBold(true);
		$spreadsheet->getActiveSheet()->getStyle('A1:M1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('80F5CAAC');
		$spreadsheet->getActiveSheet()->getStyle('A1:M1')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
		$spreadsheet->getActiveSheet()->getStyle('A1:M1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

		$rowNo = 2;
		$rowCount = 2;
		$max_column_put = 14;
		$columArr = array(1=>'A',2=>'B',3=>'C',4=>'D',5=>'E',6=>'F',7=>'G',8=>'H',9=>'I',10=>'J',11=>'K',12=>'L',13=>'M',14=>'N',15=>'O',16=>'P',17=>'Q',18=>'R',19=>'S',20=>'T',21=>'U',22=>'V',23=>'W',24=>'X',25=>'Y',26=>'Z',27=>'AA',28=>'AB',29=>'AC',30=>'AD');
		if(!empty($data['dpt_pro_list'])){ $i=0;
			foreach($data['dpt_pro_list'] as $dataVal){ $i++; //$rowCount = $rowNo = $rowNo+1;
				$sheet->setCellValue("A$rowNo", $i);
				$sheet->setCellValue("B$rowNo", $dataVal['inspection_authority']);
				$sheet->setCellValue("C$rowNo", $dataVal['project_title']);
				$sheet->setCellValue("D$rowNo", $dataVal['tpi_premises']);
				$sheet->setCellValue("E$rowNo", $dataVal['inspection_date']);
				$sheet->setCellValue("F$rowNo", $dataVal['supervisors_name']);
				$sheet->setCellValue("G$rowNo", $dataVal['supervisors_mob']);
				$sheet->setCellValue("H$rowNo", $dataVal['inspection_status']);
				$sheet->setCellValue("I$rowNo", $dataVal['deviation_identified']);
				$sheet->setCellValue("J$rowNo", $dataVal['observationDocCount']);
				$sheet->setCellValue("K$rowNo", $dataVal['childObservationDocCount']);
				if(!empty($dataVal['obsr_comment_arr'])){ $k=0;
					$from = $rowNo;
					$to = (($rowNo+count($dataVal['obsr_comment_arr']))-1);
					foreach($dataVal['obsr_comment_arr'] as $obsrVal){ $k++;
						//$calulated_status = 'On Time';
						$current_date = @strtotime(date('Y-m-d'));
						$in_days = $obsrVal['response_time'];
						$created_on = $obsrVal['created_on'];
						$calculated_completion_date = @strtotime($created_on. ' + '.$in_days.' days');
						if($current_date > $calculated_completion_date && $obsrVal['observation_status'] == 1){
							$calulated_status = 'Delayed';
						}
						else if($obsrVal['observation_status'] == 2){
							$calulated_status ='Action taken'; //Action taken
						}
						else if($obsrVal['observation_status'] == 1 || $obsrVal['observation_status'] == 0){
							$calulated_status = 'On Time';//Ontime
						}
						else if($obsrVal['observation_status'] == 3){
							$calulated_status = 'Resolved'; //Resolved
						}

						$description = $k .'. '.$obsrVal['description'];
						$sheet->setCellValue("L$rowNo", $description);
						$sheet->setCellValue("M$rowNo", $calulated_status);
						//$sheet->setCellValue("J$rowNo", '=Hyperlink("https://www.someurl.com/","My doc")');
						//$sheet->setCellValue("K$rowNo", "Hello\nWorld");
						// if(!empty($obsrVal['docsObj'])){ $clm=14;
							// foreach($obsrVal['docsObj'] as $docVal){
								// $doc_name = $docVal->doc_name;
								// $arr = explode('/',$doc_name);
								// $actual_file_name = end($arr);
								// $doc_path = base_url($docVal->doc_name);
								// $clm_charactor = $columArr[$clm];
								// $sheet->setCellValue($clm_charactor."$rowNo", '=Hyperlink("'.$doc_path.'","'.$actual_file_name.'")');
								// $spreadsheet->getActiveSheet()->getStyle($clm_charactor."$rowNo",)->getFont()->getColor()->setRGB('556ee6');
								// $clm = $clm+1;
								// if($clm>$max_column_put){ $max_column_put = $clm; }
							// }
						// }
						$rowCount = $rowNo = $rowNo+1;
					}

					$spreadsheet->getActiveSheet()->mergeCells("A$from:A$to");
					$spreadsheet->getActiveSheet()->mergeCells("B$from:B$to");
					$spreadsheet->getActiveSheet()->mergeCells("C$from:C$to");
					$spreadsheet->getActiveSheet()->mergeCells("D$from:D$to");
					$spreadsheet->getActiveSheet()->mergeCells("E$from:E$to");
					$spreadsheet->getActiveSheet()->mergeCells("F$from:F$to");
					$spreadsheet->getActiveSheet()->mergeCells("G$from:G$to");
					$spreadsheet->getActiveSheet()->mergeCells("H$from:H$to");
					$spreadsheet->getActiveSheet()->mergeCells("I$from:I$to");
					$spreadsheet->getActiveSheet()->mergeCells("J$from:J$to");
					$spreadsheet->getActiveSheet()->mergeCells("K$from:K$to");
				}else{
					$from = $rowNo;
					$to = (($rowNo+1)-1);
					$rowCount = $rowNo = $rowNo+1;
				}

			}
		}else{
			$spreadsheet->getActiveSheet()->mergeCells('A2:K2');
			$sheet->setCellValue("A2", 'Data not found');
		}

		$clm_charactor = $columArr[$max_column_put];
		$spreadsheet->getActiveSheet()->mergeCells("N1:$clm_charactor"."1");
		$styleArray = ['borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['argb' => '000000'],],],];
		$spreadsheet->getActiveSheet()->getStyle("A1:$clm_charactor"."$rowCount")->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle("A1:$clm_charactor"."$rowCount")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
		$style_cell = array(
		   'alignment' => array(
			   'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
			   'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
		   )
		);
		$spreadsheet->getActiveSheet()->getStyle("A1:$clm_charactor"."$rowCount")->applyFromArray($style_cell);

		foreach($columArr as $col){
			$spreadsheet->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
		}

		$fileName = "report_by_TPI_" . date('d_M_Y') . ".xlsx";
		$writer = new Xlsx($spreadsheet);
		ob_end_clean();
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');
	}




	// Funds ATS Issues ---------------------------
	public function by_ats_issue(){
		$data = array();
		//$data['departmentList'] = $this->CommonMdl->getResult('tbl_agency',$clms='*',array('agency_status'=>1, 'agency_role_id'=>4),array('col_name'=>'agency_name','order'=>'asc'));
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		$dpt_ids = "";
		if(!empty($user_pro_list)){
			foreach($user_pro_list as $proVal){
				if($proVal->project_department_id !=''){
				$dpt_ids .= $proVal->project_department_id .',';
				}
			}
		}
		$dpt_ids = rtrim($dpt_ids, ',');
		if($dpt_ids != ''){
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
		$data['html'] = $this->ajax_by_ats_issue_data('no_json');
		$this->load->view('reports/reportByAtsIssueView', $data);
	}

	public function ajax_by_ats_issue_data($return_type='json_html'){

		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->post('dpt_id');
		$project_id = $this->input->post('project_id');
		$QrCond = '';
		if($dpt_id){ $QrCond = " AND agency_id IN($dpt_id)"; }
		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';
		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name,agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");
		//  echo "tbl_agency<br><br>".$this->db->last_query();

		if(!empty($dptListRes)){ $i=0;
			foreach($dptListRes as $dptVal){

				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;

				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id, $project_id);
				// echo "<br>user project listing-><br><br>".$this->db->last_query();
				// print_data($usersProjectList);
				$ttsCondArr['project_ids'] = array();
				if (!empty($usersProjectList)){
					foreach ($usersProjectList as $proVal) {
						$project_id = $proVal->project_id;
						$project_title = $proVal->project_title;
						$total_issues = 0;
						$total_inprogress = 0;
						$total_delayed = 0;
						$total_completed = 0;

						$atsQr = "SELECT * FROM tbl_tts_task WHERE tts_task_delete_status='no' AND project_id=$project_id";
						$atsList = $this->CustomMdl->rawQueryObject($atsQr);
						// echo "<br>atsQr:-><br><br>".$atsQr;
						array_push($ttsCondArr['project_ids'], $proVal->project_id);
						if(!empty($atsList)){
							foreach($atsList as $atsVal){
								$total_issues = $total_issues+1;

								if($atsVal->tts_task_status_id == 1){ $total_inprogress = $total_inprogress+1;}
								if($atsVal->tts_task_status_id == 2){ $total_delayed = $total_delayed+1;}
								if($atsVal->tts_task_status_id == 1){ $total_completed = $total_completed+1;}
							}
						}

						// if($agency_sort_name !=''){
						// 	$project_id = $agency_sort_name.'_'.$project_id;
						// }

						$data['dpt_pro_list'][$project_id]['department_id'] = $department_id;
						$data['dpt_pro_list'][$project_id]['department_name'] = $department_name;
						$data['dpt_pro_list'][$project_id]['project_id'] = $project_id;
						$data['dpt_pro_list'][$project_id]['project_title'] = $project_title;
						$data['dpt_pro_list'][$project_id]['total_issues'] = $total_issues;
						$data['dpt_pro_list'][$project_id]['total_pending'] = ($total_issues+$total_delayed);
						$data['dpt_pro_list'][$project_id]['total_completed'] = $total_completed;
						$i++;

					}
				}
			}
		}



		$tasksArr   = $this->CustomMdl->getTTSTasks($ttsCondArr);
		$projectIds = array_unique(array_column($tasksArr,'project_id'));
		// print_data($projectIds) ;
		$total_issues_task = [];

		$total_inprogress_task = [];
		$total_delayed_task = [];
		$total_completed_task = [];

		foreach($projectIds as $projectId){
			$total_issues_task[$projectId] = count(array_filter($tasksArr, function ($var) use ($projectId) {
					return ($var->tts_task_status_id ==1 && $var->project_id == $projectId);
			}));

			$total_inprogress_task[$projectId] = count(array_filter($tasksArr, function ($var) use ($projectId) {
				return ($var->tts_task_status_id ==2 && $var->project_id == $projectId);
			}));

			$total_delayed_task[$projectId] = count(array_filter($tasksArr, function ($var) use ($projectId) {
				return ($var->tts_task_status_id ==2 && $var->project_id == $projectId);
			}));

			$total_completed_task[$projectId] = count(array_filter($tasksArr, function ($var) use ($projectId) {
				return ($var->tts_task_status_id ==2 && $var->project_id ==$projectId);
			}));
		}
		// echo "<pre>";print_r($total_issues_task);
		// echo "<pre>";print_r($total_delayed_task);



	//    print_data($new);



		// if(!empty($tasksArr)){
		// 	foreach($tasksArr as $taskData){
		// 		// array_search
		// 		$project_id = $taskData->project_id;
		// 		$total_issues_task[$project_id] = $total_issues_task[$project_id]+1;

		// 		if($taskData->tts_task_status_id == 1){ $total_inprogress_task[$project_id] = $total_inprogress_task[$project_id]+1;}
		// 		if($taskData->tts_task_status_id == 2){ $total_delayed_task[$project_id] = $total_delayed_task[$project_id]+1;}
		// 		if($taskData->tts_task_status_id == 1){ $total_completed_task[$project_id] = $total_completed_task[$project_id]+1;}
		// 	}
		// }
		// echo "<pre>total_issues_task";print_r($total_issues_task);
		// echo "<pre>total_inprogress_task";print_r($total_inprogress_task);
		// echo "<pre>total_delayed_task";print_r($total_delayed_task);
		// echo "<pre>total_completed_task";print_r($total_completed_task);die;

		// print_data($data);
		$final['html'] = $this->load->view('reports/ajax/byAtsIssueViewAjax', $data, true);
		if($return_type == 'json_html'){
			echo json_encode($final);
			exit;
		}else{
			return $final['html'];
		}
	}

	public function reportsByAtsIsssuePdf(){
		include_once(FCPATH . 'vendor/mpdf/lib/autoload.php');
		$mpdf = new \Mpdf\Mpdf([
			'mode' => 'landscape', // Set orientation to landscape
			'format' => 'A4-L',  // Set the page format to A4 landscape
			'margin_left'=> 1,
			'margin_right'=> 1,
			'margin_top'=> 25,
			'margin_bottom'=> 3,
		]);
		$data=array();
		$filename = 'report_issues_'.date('d_M_Y');
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->get('dpt_id');
		$project_id = $this->input->get('project_id');
		$data['headTitle'] = 'Reports By Issues';

		$QrCond = '';
		if($dpt_id){ $QrCond = " AND agency_id IN($dpt_id)"; }
		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';
		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name,agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");
		// echo $this->db->last_query(); die;
		if(!empty($dptListRes)){ $i=0;
			foreach($dptListRes as $dptVal){
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id, $project_id);
				if (!empty($usersProjectList)){
					foreach ($usersProjectList as $proVal) {
						$project_id = $proVal->project_id;
						$project_title = $proVal->project_title;
						$total_issues = 0;
						$total_inprogress = 0;
						$total_delayed = 0;
						$total_completed = 0;

						$atsQr = "SELECT * FROM tbl_tts_task WHERE tts_task_delete_status='no' AND project_id=$project_id";
						$atsList = $this->CustomMdl->rawQueryObject($atsQr);
						if(!empty($atsList)){
							foreach($atsList as $atsVal){
								$total_issues = $total_issues+1;

								if($atsVal->tts_task_status_id == 1){ $total_inprogress = $total_inprogress+1;}
								if($atsVal->tts_task_status_id == 2){ $total_delayed = $total_delayed+1;}
								if($atsVal->tts_task_status_id == 1){ $total_completed = $total_completed+1;}
							}
						}
						if($agency_sort_name !=''){
							$project_id = $agency_sort_name.'_'.$project_id;
						}
						$data['dpt_pro_list'][$i]['department_id'] = $department_id;
						$data['dpt_pro_list'][$i]['department_name'] = $department_name;
						$data['dpt_pro_list'][$i]['project_id'] = $project_id;
						$data['dpt_pro_list'][$i]['project_title'] = $project_title;
						$data['dpt_pro_list'][$i]['total_issues'] = $total_issues;
						$data['dpt_pro_list'][$i]['total_pending'] = ($total_issues+$total_delayed);
						$data['dpt_pro_list'][$i]['total_completed'] = $total_completed;
						$i++;

					}
				}
			}
		}
		$html = $this->load->view('reports/pdfByAtsIssueView',$data, true);
		$headerpdf=$this->load->view('reports/pdf_header',$data, true);

		$mpdf->SetHTMLHeader($headerpdf);
		$mpdf->WriteHTML($html);
		$mpdf->Output($filename.'.pdf','D'); /* it downloads the file into the user system, with give name*/
	}

	public function reportsByAtsIsssueExcel(){
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->get('dpt_id');
		$project_id = $this->input->get('project_id');

		$QrCond = '';
		if($dpt_id){ $QrCond = " AND agency_id IN($dpt_id)"; }
		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';
		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name,agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");
		// echo $this->db->last_query(); die;
		if(!empty($dptListRes)){ $i=0;
			foreach($dptListRes as $dptVal){
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id, $project_id);
				if (!empty($usersProjectList)){
					foreach ($usersProjectList as $proVal) {
						$project_id = $proVal->project_id;
						$project_title = $proVal->project_title;
						$total_issues = 0;
						$total_inprogress = 0;
						$total_delayed = 0;
						$total_completed = 0;
						$atsQr = "SELECT * FROM tbl_tts_task WHERE tts_task_delete_status='no' AND project_id=$project_id";
						$atsList = $this->CustomMdl->rawQueryObject($atsQr);
						if(!empty($atsList)){
							foreach($atsList as $atsVal){
								$total_issues = $total_issues+1;
								if($atsVal->tts_task_status_id == 1){ $total_inprogress = $total_inprogress+1;}
								if($atsVal->tts_task_status_id == 2){ $total_delayed = $total_delayed+1;}
								if($atsVal->tts_task_status_id == 1){ $total_completed = $total_completed+1;}
							}
						}
						if($agency_sort_name !=''){
							$project_id = $agency_sort_name.'_'.$project_id;
						}
						$data['dpt_pro_list'][$i]['department_id'] = $department_id;
						$data['dpt_pro_list'][$i]['department_name'] = $department_name;
						$data['dpt_pro_list'][$i]['project_id'] = $project_id;
						$data['dpt_pro_list'][$i]['project_title'] = $project_title;
						$data['dpt_pro_list'][$i]['total_issues'] = $total_issues;
						$data['dpt_pro_list'][$i]['total_pending'] = ($total_issues+$total_delayed);
						$data['dpt_pro_list'][$i]['total_completed'] = $total_completed;
						$i++;

					}
				}
			}
		}

		include_once(FCPATH . 'vendor/excel/autoload.php');
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('report');
		$sheet->setCellValue('A1',  'S No.');
		$sheet->setCellValue('B1',  'Department Name');
		$sheet->setCellValue('C1',  'Project Id');
		$sheet->setCellValue('D1',  'Project Name');
		$sheet->setCellValue('E1',  'Total no. of issues');
		$sheet->setCellValue('F1',  'Total no. of issues pending');
		$sheet->setCellValue('G1',  'Total no. of issues closed');
		//$spreadsheet->getActiveSheet()->mergeCells('B3:K3');
		$sheet->getStyle("A1:H1")->getFont()->setBold(true);
		$spreadsheet->getActiveSheet()->getStyle('A1:G1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('80F5CAAC');
		$spreadsheet->getActiveSheet()->getStyle('A1:G1')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
		$spreadsheet->getActiveSheet()->getStyle('A1:G1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

		$rowNo = 1;
		$rowCount = 1;
		$columArr = array(1=>'A',2=>'B',3=>'C',4=>'D',5=>'E',6=>'F',7=>'G',8=>'H',9=>'I',10=>'J',11=>'K',12=>'L',13=>'M',14=>'N',15=>'O',16=>'P',17=>'Q',18=>'R',19=>'S',20=>'T',21=>'U',22=>'V',23=>'W',24=>'X',25=>'Y',26=>'Z',27=>'AA',28=>'AB',29=>'AC',30=>'AD');

		if(!empty($data['dpt_pro_list'])){ $i=0;
			foreach($data['dpt_pro_list'] as $dataVal){ $i++; $rowCount = $rowNo = $rowNo+1;

				$sheet->setCellValue("A$rowNo", $i);
				$sheet->setCellValue("B$rowNo", $dataVal['department_name']);
				$sheet->setCellValue("C$rowNo", $dataVal['project_id']);
				$sheet->setCellValue("D$rowNo", $dataVal['project_title']);
				$sheet->setCellValue("E$rowNo", $dataVal['total_issues']);
				$sheet->setCellValue("F$rowNo", $dataVal['total_pending']);
				$sheet->setCellValue("G$rowNo", $dataVal['total_completed']);
			}
		}else{
			$spreadsheet->getActiveSheet()->mergeCells('A2:I2');
			$sheet->setCellValue("A2", 'Data not found');
		}
		$styleArray = ['borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['argb' => '000000'],],],];
		$spreadsheet->getActiveSheet()->getStyle("A1:G$rowCount")->applyFromArray($styleArray);

		$spreadsheet->getActiveSheet()->getStyle("A1:G$rowCount")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
		$style_cell = array(
		   'alignment' => array(
			   'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
			   'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
		   )
		);
		$spreadsheet->getActiveSheet()->getStyle("A1:G$rowCount")->applyFromArray($style_cell);
		foreach($columArr as $col){
			$spreadsheet->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
		}

		$fileName = "report_by_Issues_" . date('d_M_Y') . ".xlsx";
		$writer = new Xlsx($spreadsheet);
		ob_end_clean();
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');
	}


	// Projects details ---------------------------
	public function by_project(){
		$data = array();
		//$data['departmentList'] = $this->CommonMdl->getResult('tbl_agency',$clms='*',array('agency_status'=>1, 'agency_role_id'=>4),array('col_name'=>'agency_name','order'=>'asc'));
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		$dpt_ids = "";
		if(!empty($user_pro_list)){
			foreach($user_pro_list as $proVal){
				if($proVal->project_department_id !=''){
				$dpt_ids .= $proVal->project_department_id .',';
				}
			}
		}
		$dpt_ids = rtrim($dpt_ids, ',');
		if($dpt_ids != ''){
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
		$data['html'] = $this->ajax_by_ats_issue_data('no_json');
		$this->load->view('reports/reportByDptProjectView', $data);
	}

	//MIS Report Section


	// Funds reports---------------------------
	public function by_mis_descriptive(){
		$data = array();
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		$dpt_ids = "";
		if(!empty($user_pro_list)){
			foreach($user_pro_list as $proVal){
				if($proVal->project_department_id !=''){
				$dpt_ids .= $proVal->project_department_id .',';
				}
			}
		}
		$dpt_ids = rtrim($dpt_ids, ',');
		if($dpt_ids != ''){
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
		$data['html'] = $this->ajax_by_mis_descriptive_data('no_json');
		// print_data($data);/
		$this->load->view('reports/reportByMisDescriptiveView', $data);
	}

	public function ajax_by_mis_descriptive_data($return_type='json_html'){

		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->post('dpt_id');
		$main_project_id = $this->input->post('project_id');
		$QrCond = '';
		$ProQrCond = '';
		if($dpt_id){
			$QrCond = " AND agency_id = $dpt_id";
		}

		if($main_project_id > 0){
			$ProQrCond = " AND tbl_project.project_id=$main_project_id";
	   }

		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';
		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name, agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");


		$sqlImages = "SELECT project_id, count(*) as cnt FROM `tbl_task_activity_image_log` GROUP BY project_id";
		$imageCountArr = $this->CustomMdl->rawQueryObject($sqlImages);

		$imageKeyValArr = [];
		if($imageCountArr){
			foreach($imageCountArr as $imageData){
				$imageKeyValArr[$imageData->project_id] = $imageData->cnt;
			}
		}

		$sqlVideo = "SELECT project_id, count(*) as cnt FROM `tbl_task_activity_video_log` GROUP BY project_id";
		$videoCountArr = $this->CustomMdl->rawQueryObject($sqlVideo);

		$videoKeyValArr = [];

		if($videoCountArr){
			foreach($videoCountArr as $videoData){
				$videoKeyValArr[$videoData->project_id] = $videoData->cnt;
			}
		}

		//tpi section start
		$tpiQr = "SELECT tbl_tpi.*, tbl_agency.agency_name, tbl_project.project_title
		FROM tbl_tpi
		JOIN tbl_agency on tbl_agency.agency_id = tbl_tpi.dpt_id
		JOIN tbl_project on tbl_project.project_id = tbl_tpi.project_id
		JOIN tbl_user_project on tbl_user_project.project_id = tbl_tpi.project_id
		WHERE tbl_tpi.is_delete=0 AND tbl_user_project.user_id=$user_id $ProQrCond GROUP BY tbl_tpi.tpi_id ORDER BY tbl_tpi.tpi_id DESC";
		$tpiListArr = $this->CustomMdl->rawQueryObject($tpiQr);


		if($tpiListArr){
			$tpiCntArr['tpia_observation'] = [];
			$tpiCntArr['deviation_indentified'] = [];
			$tpiCntArr['atr_uploaded'] = [];

			foreach($tpiListArr as $tpiData){
				$param = $tpiData->dpt_id.'_'.$tpiData->project_id;

				if(!array_key_exists($param,$tpiCntArr['tpia_observation'])){
					$tpiCntArr['tpia_observation'][$param] = 0;
				}
				if(!array_key_exists($param,$tpiCntArr['deviation_indentified'])){
					$tpiCntArr['deviation_indentified'][$param] = 0;
				}
				if(!array_key_exists($param,$tpiCntArr['atr_uploaded'])){
					$tpiCntArr['atr_uploaded'][$param] = 0;
				}

				$tpiCntArr['tpia_observation'][$param] += 1;
				if($tpiData->deviation_identified == 1){
					$tpiCntArr['deviation_indentified'][$param] +=1;
				}
				$childObservationDocCount = $this->CommonMdl->childObservationDocCount($tpiData->tpi_id);
				$tpiCntArr['atr_uploaded'][$param] += $childObservationDocCount;
			}
		}
		// print_data($tpiCntArr);

		if (!empty($dptListRes)){ $i=0;
			foreach ($dptListRes as $dptVal) {
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id, $main_project_id);
				if (!empty($usersProjectList)){
					foreach ($usersProjectList as $proVal) {
						$total_approved=0;
						$total_sanctionde=0;
						$total_released=0;
						$total_spent=0;
						$actual_progress = 0;
						$required_progress = 0;
						$expected_completion_date = '';
						$contract_amount=0;

						$project_id = $proVal->project_id;
						$project_title = $proVal->project_title;
						$contract_amount = $proVal->contract_amount;
						$is_critical_project = $proVal->is_critical_project;
						$total_approved = ($proVal->project_budget_cost!='' && $proVal->project_budget_cost > 0)?($proVal->project_budget_cost / 100000):0;
						$projectDocument = ($proVal->project_document!='' && $proVal->project_document!=null)?trim($proVal->project_document):'';
						$param = $department_id.'_'.$project_id;

						$tpia_observation = $tpiCntArr['tpia_observation'][$param]?? '';
						$deviation_indentified = $tpiCntArr['tpia_observation'][$param]?? '';
						$atr_uploaded = $tpiCntArr['atr_uploaded'][$param] ?? '';
						$contract_document_uploaded = 'contract_document_uploaded';



						$sanctionQr = "SELECT SUM(donar_amount_donated) as total_sanctionde FROM tbl_project_donar_agency_mapping WHERE project_id = $project_id";
						$sanctionRes = $this->CustomMdl->rawQueryObject($sanctionQr);
						if(!empty($sanctionRes) && (@$sanctionRes[0]->total_sanctionde)){
							$total_sanctionde = $sanctionRes[0]->total_sanctionde;
							if($total_sanctionde>0){ $total_sanctionde = formatDecimalNumberNoRound(($total_sanctionde/100000), 2); }
						}
						$releasedQr = "SELECT SUM(release_amount) as total_released FROM tbl_project_invoice_donar_agency_payment_release WHERE project_id = $project_id";
						$releasedRes = $this->CustomMdl->rawQueryObject($releasedQr);
						if(!empty($releasedRes) && (@$releasedRes[0]->total_released)){
							$total_released = $releasedRes[0]->total_released;
							if($total_released>0){ $total_released = formatDecimalNumberNoRound(($total_released/100000), 2); }
						}
						$projectRes = $this->projectPhysicalProgress($project_id);

						if(!empty($projectRes)){
							$actual_progress = $projectRes[0]['actualProgress'];
							$required_progress = $projectRes[0]['requiredPercentage'];
							$expected_completion_date = $projectRes[0]['expectedEndDateValue'];

						}
						if($agency_sort_name !=''){
							$project = $agency_sort_name.'_'.$project_id;

						}else{
							$project = $proVal->project_id;
						}

						if($contract_amount>0){ $contract_amount = formatDecimalNumberNoRound(($contract_amount/100000), 2); }

						$data['dpt_pro_list'][$i]['department_id'] = $department_id;
						$data['dpt_pro_list'][$i]['department_name'] = $department_name;
						$data['dpt_pro_list'][$i]['project_id'] = $project_id;
						$data['dpt_pro_list'][$i]['project'] = $project;
						$data['dpt_pro_list'][$i]['project_title'] = $project_title;
						$data['dpt_pro_list'][$i]['is_crittcal_project'] = $is_critical_project;
						$data['dpt_pro_list'][$i]['contract_amount'] =  formatDecimalNumberNoRound($contract_amount, 2);
						$data['dpt_pro_list'][$i]['total_sanctionde'] = formatDecimalNumberNoRound($total_approved, 2);
						$data['dpt_pro_list'][$i]['total_released'] = formatDecimalNumberNoRound($total_sanctionde, 2);
						$data['dpt_pro_list'][$i]['total_spent'] = formatDecimalNumberNoRound($total_released, 2);
						$data['dpt_pro_list'][$i]['actual_progress'] = formatDecimalNumberNoRound($actual_progress, 2);
						$data['dpt_pro_list'][$i]['required_progress'] = formatDecimalNumberNoRound($required_progress, 2);
						$data['dpt_pro_list'][$i]['expected_completion_date'] = $expected_completion_date;
						$data['dpt_pro_list'][$i]['tpia_observation'] = $tpia_observation;
						$data['dpt_pro_list'][$i]['deviation_indentified'] = $deviation_indentified;
						$data['dpt_pro_list'][$i]['atr_uploaded'] = $atr_uploaded;
						$data['dpt_pro_list'][$i]['image_uploaded'] = $imageKeyValArr[$project_id]??0;
						$data['dpt_pro_list'][$i]['videos_uploaded'] = $videoKeyValArr[$project_id]??0;
						$data['dpt_pro_list'][$i]['contract_document_uploaded'] = $projectDocument ? 'yes':'no';

						$i++;
					}
				}
			}
		}
		// print_data($data);
		$final['html'] = $this->load->view('reports/ajax/byMisDescriptiveViewAjax', $data, true);
		if($return_type == 'json_html'){
			echo json_encode($final);
			exit;
		}else{
			return $final['html'];
		}
	}
	//end MIS Report Section

	//start mis second report section

	public function by_mis_commissioner(){



		$data = array();
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		$dpt_ids = "";
		if(!empty($user_pro_list)){
			foreach($user_pro_list as $proVal){
				if($proVal->project_department_id !=''){
				$dpt_ids .= $proVal->project_department_id .',';
				}
			}
		}
		$dpt_ids = rtrim($dpt_ids, ',');
		if($dpt_ids != ''){
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
		$data['html'] = $this->ajax_by_mis_commissioner_data('no_json');
		$this->load->view('reports/reportByMisCommissionerView', $data);
	}

	public function ajax_by_mis_commissioner_data($return_type='json_html'){

		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->post('dpt_id');
		$main_project_id = $this->input->post('project_id');
		$QrCond = '';
		if($dpt_id > 0){
			$QrCond = " AND agency_id =$dpt_id";
		}

		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';
		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name, agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");


		$sqlImages = "SELECT project_id, count(*) as cnt FROM `tbl_task_activity_image_log` GROUP BY project_id";
		$imageCountArr = $this->CustomMdl->rawQueryObject($sqlImages);

		$imageKeyValArr = [];
		if($imageCountArr){
			foreach($imageCountArr as $imageData){
				$imageKeyValArr[$imageData->project_id] = $imageData->cnt;
			}
		}

		$sqlVideo = "SELECT project_id, count(*) as cnt FROM `tbl_task_activity_video_log` GROUP BY project_id";
		$videoCountArr = $this->CustomMdl->rawQueryObject($sqlVideo);

		$videoKeyValArr = [];

		if($videoCountArr){
			foreach($videoCountArr as $videoData){
				$videoKeyValArr[$videoData->project_id] = $videoData->cnt;
			}
		}

		$sqlUser = "SELECT user_id,user_full_name FROM `tbl_user`";
		$userArr = $this->CustomMdl->rawQueryObject($sqlUser);

		$userKeyValArr = [];

		if($userArr){
			foreach($userArr as $userData){
				$userKeyValArr[$userData->user_id] = $userData->user_full_name;
			}
		}

		//tpi section start
		$tpiQr = "SELECT tbl_tpi.*, tbl_agency.agency_name, tbl_project.project_title,tbl_project.contact_user_id
		FROM tbl_tpi
		JOIN tbl_agency on tbl_agency.agency_id = tbl_tpi.dpt_id
		JOIN tbl_project on tbl_project.project_id = tbl_tpi.project_id
		JOIN tbl_user_project on tbl_user_project.project_id = tbl_tpi.project_id
		WHERE tbl_tpi.is_delete=0 AND tbl_user_project.user_id=$user_id GROUP BY tbl_tpi.tpi_id ORDER BY tbl_tpi.tpi_id DESC";
		$tpiListArr = $this->CustomMdl->rawQueryObject($tpiQr);

		if($tpiListArr){
			$tpiCntArr['tpia_observation'] = [];
			$tpiCntArr['deviation_indentified'] = [];
			$tpiCntArr['atr_uploaded'] = [];

			foreach($tpiListArr as $tpiData){
				$param = $tpiData->dpt_id.'_'.$tpiData->project_id;

				if(!array_key_exists($param,$tpiCntArr['tpia_observation'])){
					$tpiCntArr['tpia_observation'][$param] = 0;
				}
				if(!array_key_exists($param,$tpiCntArr['deviation_indentified'])){
					$tpiCntArr['deviation_indentified'][$param] = 0;
				}
				if(!array_key_exists($param,$tpiCntArr['atr_uploaded'])){
					$tpiCntArr['atr_uploaded'][$param] = 0;
				}

				$tpiCntArr['tpia_observation'][$param] += 1;
				if($tpiData->deviation_identified == 1){
					$tpiCntArr['deviation_indentified'][$param] +=1;
				}
				$childObservationDocCount = $this->CommonMdl->childObservationDocCount($tpiData->tpi_id);
				$tpiCntArr['atr_uploaded'][$param] += $childObservationDocCount;
			}
		}
		if (!empty($dptListRes)){ $i=0;
			foreach ($dptListRes as $dptVal) {
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id, $main_project_id);
				if (!empty($usersProjectList)){
					foreach ($usersProjectList as $proVal) {
						$total_approved=0;
						$total_sanctionde=0;
						$total_released=0;
						$actual_progress = 0;
						$required_progress = 0;
						$expected_completion_date = '';
						$projectStatus = '';
						// $required_progress_week = '';
						$nodel_officer = '';

						$project_id = $proVal->project_id;
						$project_title = $proVal->project_title;
						$contract_amount = $proVal->contract_amount;
						$contact_user_id = $proVal->contact_user_id;
						$is_critical_project = $proVal->is_critical_project;
						$total_approved = ($proVal->project_budget_cost!='' && $proVal->project_budget_cost > 0)?($proVal->project_budget_cost / 100000):0;
						$projectDocument = ($proVal->project_document!='' && $proVal->project_document!=null)?trim($proVal->project_document):'';

						$requiredProgressMonth= 0;
						$actualProgressMonth= 0;
						$requiredProgressMonthArr = $this->projectPhysicalProgressMonth($project_id);
						if(!empty($requiredProgressMonthArr)){
							if($requiredProgressMonthArr[0]['requiredPercentage'] >0){
								$requiredProgressMonth = number_format((float)$requiredProgressMonthArr[0]['requiredPercentage'], 2, '.', '');
							}
							if($requiredProgressMonthArr[0]['actualProgress'] >0){
								$actualProgressMonth = number_format((float)$requiredProgressMonthArr[0]['actualProgress'], 2, '.', '');
							}
						}


						$kumbhNonKumbh = 'no';
						if($proVal->is_kumbh == 1){
							$kumbhNonKumbh = 'yes';
						}
						$isCriticalProjectMsg = 'Non-Critical';
						if($is_critical_project == 1){
							$isCriticalProjectMsg = 'Critical';
						}
						$param = $department_id.'_'.$project_id;

						$tpia_observation = $tpiCntArr['tpia_observation'][$param]?? '';
						$deviation_indentified = $tpiCntArr['tpia_observation'][$param]?? '';
						$atr_uploaded = $tpiCntArr['atr_uploaded'][$param] ?? '';
						$nodel_officer = $userKeyValArr[$contact_user_id]?? '';

						$sanctionQr = "SELECT SUM(donar_amount_donated) as total_sanctionde FROM tbl_project_donar_agency_mapping WHERE project_id = $project_id";
						$sanctionRes = $this->CustomMdl->rawQueryObject($sanctionQr);
						if(!empty($sanctionRes) && (@$sanctionRes[0]->total_sanctionde)){
							$total_sanctionde = $sanctionRes[0]->total_sanctionde;
							if($total_sanctionde>0){ $total_sanctionde = formatDecimalNumberNoRound(($total_sanctionde/100000), 2); }
						}
						$releasedQr = "SELECT SUM(release_amount) as total_released FROM tbl_project_invoice_donar_agency_payment_release WHERE project_id = $project_id";
						$releasedRes = $this->CustomMdl->rawQueryObject($releasedQr);
						if(!empty($releasedRes) && (@$releasedRes[0]->total_released)){
							$total_released = $releasedRes[0]->total_released;
							if($total_released>0){ $total_released = formatDecimalNumberNoRound(($total_released/100000), 2); }
						}
						$projectRes = $this->projectPhysicalProgress($project_id);

						if(!empty($projectRes)){
							$actual_progress = $projectRes[0]['actualProgress'];
							$required_progress = $projectRes[0]['requiredPercentage'];
							$expected_completion_date = $projectRes[0]['expected_completion_date'];
							$projectStatus = $projectRes[0]['status'];

						}
						if($agency_sort_name !=''){
							$project = $agency_sort_name.'_'.$project_id;

						}else{
							$project = $proVal->project_id;
						}

						$data['dpt_pro_list'][$i]['department_id'] = $department_id;
						$data['dpt_pro_list'][$i]['department_name'] = $department_name;
						$data['dpt_pro_list'][$i]['project_id'] = $project_id;
						$data['dpt_pro_list'][$i]['project'] = $project;
						$data['dpt_pro_list'][$i]['project_title'] = $project_title;
						$data['dpt_pro_list'][$i]['is_crittcal_project'] = $is_critical_project;
						$data['dpt_pro_list'][$i]['contract_amount'] = $contract_amount;
						$data['dpt_pro_list'][$i]['total_sanctionde'] = formatDecimalNumberNoRound($total_approved, 2);
						$data['dpt_pro_list'][$i]['total_released'] = formatDecimalNumberNoRound($total_sanctionde, 2);
						$data['dpt_pro_list'][$i]['total_spent'] = formatDecimalNumberNoRound($total_released, 2);
						$data['dpt_pro_list'][$i]['actual_progress'] = formatDecimalNumberNoRound($actual_progress, 2);
						$data['dpt_pro_list'][$i]['required_progress'] = formatDecimalNumberNoRound($required_progress, 2);
						$data['dpt_pro_list'][$i]['expected_completion_date'] = $expected_completion_date;
						$data['dpt_pro_list'][$i]['tpia_observation'] = $tpia_observation;
						$data['dpt_pro_list'][$i]['deviation_indentified'] = $deviation_indentified;
						$data['dpt_pro_list'][$i]['atr_uploaded'] = $atr_uploaded;
						$data['dpt_pro_list'][$i]['image_uploaded'] = $imageKeyValArr[$project_id]??0;
						$data['dpt_pro_list'][$i]['videos_uploaded'] = $videoKeyValArr[$project_id]??0;
						$data['dpt_pro_list'][$i]['contract_document_uploaded'] = $projectDocument ? 'yes':'no';
						$data['dpt_pro_list'][$i]['is_kumbh_non_kumbh'] = $kumbhNonKumbh;
						$data['dpt_pro_list'][$i]['project_type'] = $isCriticalProjectMsg;
						$data['dpt_pro_list'][$i]['required_progress_month'] = $requiredProgressMonth;
						$data['dpt_pro_list'][$i]['actual_progress_month'] = $actualProgressMonth;
						$data['dpt_pro_list'][$i]['nodel_officer'] = $nodel_officer;
						$data['dpt_pro_list'][$i]['project_status'] = $projectStatus;
						$i++;
					}
				}
			}
		}
		// print_data($data);
		$final['html'] = $this->load->view('reports/ajax/byMisCommissionerViewAjax', $data, true);
		if($return_type == 'json_html'){
			echo json_encode($final);
			exit;
		}else{
			return $final['html'];
		}
	}
	//end MIS Report Section


	public function reportsByMisDescriptiveExcel(){
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->get('dpt_id');
		$project_id = $main_project_id = $this->input->get('project_id');
		$QrCond = '';
		$ProQrCond = '';
		if($dpt_id > 0){
			 $QrCond = " AND agency_id = $dpt_id";
		}
		if($project_id > 0){
			 $ProQrCond = " AND tbl_project.project_id=$project_id";
		}
		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';
		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name, agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");


		$sqlImages = "SELECT project_id, count(*) as cnt FROM `tbl_task_activity_image_log` GROUP BY project_id";
		$imageCountArr = $this->CustomMdl->rawQueryObject($sqlImages);

		$imageKeyValArr = [];
		if($imageCountArr){
			foreach($imageCountArr as $imageData){
				$imageKeyValArr[$imageData->project_id] = $imageData->cnt;
			}
		}

		$sqlVideo = "SELECT project_id, count(*) as cnt FROM `tbl_task_activity_video_log` GROUP BY project_id";
		$videoCountArr = $this->CustomMdl->rawQueryObject($sqlVideo);

		$videoKeyValArr = [];

		if($videoCountArr){
			foreach($videoCountArr as $videoData){
				$videoKeyValArr[$videoData->project_id] = $videoData->cnt;
			}
		}

		//tpi section start
		$tpiQr = "SELECT tbl_tpi.*, tbl_agency.agency_name, tbl_project.project_title
		FROM tbl_tpi
		JOIN tbl_agency on tbl_agency.agency_id = tbl_tpi.dpt_id
		JOIN tbl_project on tbl_project.project_id = tbl_tpi.project_id
		JOIN tbl_user_project on tbl_user_project.project_id = tbl_tpi.project_id
		WHERE tbl_tpi.is_delete=0 AND tbl_user_project.user_id=$user_id $ProQrCond GROUP BY tbl_tpi.tpi_id ORDER BY tbl_tpi.tpi_id DESC";
		$tpiListArr = $this->CustomMdl->rawQueryObject($tpiQr);

		if($tpiListArr){
			$tpiCntArr['tpia_observation'] = [];
			$tpiCntArr['deviation_indentified'] = [];
			$tpiCntArr['atr_uploaded'] = [];

			foreach($tpiListArr as $tpiData){
				$param = $tpiData->dpt_id.'_'.$tpiData->project_id;

				if(!array_key_exists($param,$tpiCntArr['tpia_observation'])){
					$tpiCntArr['tpia_observation'][$param] = 0;
				}
				if(!array_key_exists($param,$tpiCntArr['deviation_indentified'])){
					$tpiCntArr['deviation_indentified'][$param] = 0;
				}
				if(!array_key_exists($param,$tpiCntArr['atr_uploaded'])){
					$tpiCntArr['atr_uploaded'][$param] = 0;
				}

				$tpiCntArr['tpia_observation'][$param] += 1;
				if($tpiData->deviation_identified == 1){
					$tpiCntArr['deviation_indentified'][$param] +=1;
				}
				$childObservationDocCount = $this->CommonMdl->childObservationDocCount($tpiData->tpi_id);
				$tpiCntArr['atr_uploaded'][$param] += $childObservationDocCount;
			}
		}

		if (!empty($dptListRes)){ $i=0;
			foreach ($dptListRes as $dptVal) {
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id, $main_project_id);
				if (!empty($usersProjectList)){
					foreach ($usersProjectList as $proVal) {
						$total_approved=0;
						$total_sanctionde=0;
						$total_released=0;
						$total_spent=0;
						$actual_progress = 0;
						$required_progress = 0;
						$expected_completion_date = '';
						$contract_amount=0;

						$project_id = $proVal->project_id;
						$project_title = $proVal->project_title;
						$contract_amount = $proVal->contract_amount;
						$is_critical_project = $proVal->is_critical_project;
						$total_approved = ($proVal->project_budget_cost!='' && $proVal->project_budget_cost > 0)?($proVal->project_budget_cost / 100000):0;
						$projectDocument =($proVal->project_document!='' && $proVal->project_document!=null)?trim($proVal->project_document):'';

						$param = $department_id.'_'.$project_id;
						$tpia_observation = $tpiCntArr['tpia_observation'][$param]?? '';
						$deviation_indentified = $tpiCntArr['tpia_observation'][$param]?? '';
						$atr_uploaded = $tpiCntArr['atr_uploaded'][$param] ?? '';
						$contract_document_uploaded = 'contract_document_uploaded';



						$sanctionQr = "SELECT SUM(donar_amount_donated) as total_sanctionde FROM tbl_project_donar_agency_mapping WHERE project_id = $project_id";
						$sanctionRes = $this->CustomMdl->rawQueryObject($sanctionQr);
						if(!empty($sanctionRes) && (@$sanctionRes[0]->total_sanctionde)){
							$total_sanctionde = $sanctionRes[0]->total_sanctionde;
							if($total_sanctionde>0){ $total_sanctionde = formatDecimalNumberNoRound(($total_sanctionde/100000), 2); }
						}
						$releasedQr = "SELECT SUM(release_amount) as total_released FROM tbl_project_invoice_donar_agency_payment_release WHERE project_id = $project_id";
						$releasedRes = $this->CustomMdl->rawQueryObject($releasedQr);
						if(!empty($releasedRes) && (@$releasedRes[0]->total_released)){
							$total_released = $releasedRes[0]->total_released;
							if($total_released>0){ $total_released = formatDecimalNumberNoRound(($total_released/100000), 2); }
						}
						$projectRes = $this->projectPhysicalProgress($project_id);

						if(!empty($projectRes)){
							$actual_progress = $projectRes[0]['actualProgress'];
							$required_progress = $projectRes[0]['requiredPercentage'];
							$expected_completion_date = $projectRes[0]['expected_completion_date'];

						}
						if($agency_sort_name !=''){
							$project = $agency_sort_name.'_'.$project_id;

						}else{
							$project = $proVal->project_id;
						}

						if($contract_amount>0){ $contract_amount = formatDecimalNumberNoRound(($contract_amount/100000), 2); }

						$data['dpt_pro_list'][$i]['department_id'] = $department_id;
						$data['dpt_pro_list'][$i]['department_name'] = $department_name;
						$data['dpt_pro_list'][$i]['project_id'] = $project_id;
						$data['dpt_pro_list'][$i]['project'] = $project;
						$data['dpt_pro_list'][$i]['project_title'] = $project_title;
						$data['dpt_pro_list'][$i]['is_crittcal_project'] = $is_critical_project;
						$data['dpt_pro_list'][$i]['contract_amount'] =  formatDecimalNumberNoRound($contract_amount, 2);
						$data['dpt_pro_list'][$i]['total_sanctionde'] = formatDecimalNumberNoRound($total_approved, 2);
						$data['dpt_pro_list'][$i]['total_released'] = formatDecimalNumberNoRound($total_sanctionde, 2);
						$data['dpt_pro_list'][$i]['total_spent'] = formatDecimalNumberNoRound($total_released, 2);
						$data['dpt_pro_list'][$i]['actual_progress'] = formatDecimalNumberNoRound($actual_progress, 2);
						$data['dpt_pro_list'][$i]['required_progress'] = formatDecimalNumberNoRound($required_progress, 2);
						$data['dpt_pro_list'][$i]['expected_completion_date'] = $expected_completion_date;
						$data['dpt_pro_list'][$i]['tpia_observation'] = $tpia_observation;
						$data['dpt_pro_list'][$i]['deviation_indentified'] = $deviation_indentified;
						$data['dpt_pro_list'][$i]['atr_uploaded'] = $atr_uploaded;
						$data['dpt_pro_list'][$i]['image_uploaded'] = $imageKeyValArr[$project_id]??0;
						$data['dpt_pro_list'][$i]['videos_uploaded'] = $videoKeyValArr[$project_id]??0;
						$data['dpt_pro_list'][$i]['contract_document_uploaded'] = $projectDocument ? 'yes':'no';

						$i++;
					}
				}
			}
		}
		//print_data($data);
		include_once(FCPATH . 'vendor/excel/autoload.php');
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('report');
		$sheet->setCellValue('A1',  'S No.');
		$sheet->setCellValue('B1',  'Department');
		$sheet->setCellValue('C1',  'Project');
		$sheet->setCellValue('D1',  'Physical Progress(%)');
		$sheet->setCellValue('E1',  'Expected Completion Date');
		$sheet->setCellValue('F1',  'Fund Sanctioned(₹ in Lakhs)');
		$sheet->setCellValue('G1',  'Contract Value(₹ in Lakhs)');
		$sheet->setCellValue('H1',  'Fund Released(₹ in Lakhs)');
		$sheet->setCellValue('I1',  'Fund Utilised(₹ in Lakhs)');
		$sheet->setCellValue('J1',  'TPIA Observation');
		$sheet->setCellValue('K1',  'Deviation Identified');
		$sheet->setCellValue('L1',  'ATR Uploaded');
		$sheet->setCellValue('M1',  'Images Uploaded');
		$sheet->setCellValue('N1',  'Videos Uploaded');
		$sheet->setCellValue('O1',  'Contract Document Uploaded');

		$sheet->getStyle("A1:K1")->getFont()->setBold(true);
		$spreadsheet->getActiveSheet()->getStyle('A1:O1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('80F5CAAC');
		$spreadsheet->getActiveSheet()->getStyle('A1:O1')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
		$spreadsheet->getActiveSheet()->getStyle('A1:O1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

		$rowNo = 2;
		$rowCount = 2;
		$max_column_put = 14;
		$columArr = array(1=>'A',2=>'B',3=>'C',4=>'D',5=>'E',6=>'F',7=>'G',8=>'H',9=>'I',10=>'J',11=>'K',12=>'L',13=>'M',14=>'N',15=>'O',16=>'P',17=>'Q',18=>'R',19=>'S',20=>'T',21=>'U',22=>'V',23=>'W',24=>'X',25=>'Y',26=>'Z',27=>'AA',28=>'AB',29=>'AC',30=>'AD');
		if(!empty($data['dpt_pro_list'])){ $i=0;
			foreach($data['dpt_pro_list'] as $dataVal){ $i++; //$rowCount = $rowNo = $rowNo+1;
				// print_data($dataVal);
				$sheet->setCellValue("A$rowNo", $i);
				$sheet->setCellValue("B$rowNo", $dataVal['department_name'] ?? '');
				$sheet->setCellValue("C$rowNo", $dataVal['project_title'] ?? '');
				$sheet->setCellValue("D$rowNo", $dataVal['actual_progress'] ?? '');//physical progress
				$sheet->setCellValue("E$rowNo", $dataVal['expected_completion_date'] ?? '');//Expected Completion Date
				$sheet->setCellValue("F$rowNo", $dataVal['total_sanctionde'] ?? '');//Fund Sanctioned
				$sheet->setCellValue("G$rowNo", $dataVal['contract_amount'] ?? '');//Contract Value
				$sheet->setCellValue("H$rowNo", $dataVal['total_released'] ?? '');//Fund Released
				$sheet->setCellValue("I$rowNo", $dataVal['total_spent'] ?? '');//Fund Utilised
				$sheet->setCellValue("J$rowNo", $dataVal['tpia_observation'] ?? '');//TPIA Observation
				$sheet->setCellValue("K$rowNo", $dataVal['deviation_indentified'] ?? '');//Deviation Identified
				$sheet->setCellValue("L$rowNo", $dataVal['atr_uploaded'] ?? '');//ATR Uploaded
				$sheet->setCellValue("M$rowNo", $dataVal['image_uploaded'] ?? '');//Images Uploaded
				$sheet->setCellValue("N$rowNo", $dataVal['videos_uploaded'] ?? '');//videos_uploaded
				$sheet->setCellValue("O$rowNo", $dataVal['contract_document_uploaded'] ?? '');//contract_document_uploaded

				$from = $rowNo;
				$to = (($rowNo+1)-1);
				$rowCount = $rowNo = $rowNo+1;
			}
		}else{
			$spreadsheet->getActiveSheet()->mergeCells('A2:O2');
			$sheet->setCellValue("A2", 'Data not found');
		}

		$clm_charactor = $columArr[$max_column_put];
		$spreadsheet->getActiveSheet()->mergeCells("N1:$clm_charactor"."1");
		$styleArray = ['borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['argb' => '000000'],],],];
		$spreadsheet->getActiveSheet()->getStyle("A1:$clm_charactor"."$rowCount")->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle("A1:$clm_charactor"."$rowCount")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
		$style_cell = array(
		'alignment' => array(
			'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
			'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
		)
		);
		$spreadsheet->getActiveSheet()->getStyle("A1:$clm_charactor"."$rowCount")->applyFromArray($style_cell);

		foreach($columArr as $col){
			$spreadsheet->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
		}

		$fileName = "report_by_Descriptive_" . date('d_M_Y') . ".xlsx";
		$writer = new Xlsx($spreadsheet);
		ob_end_clean();
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');
	}

	public function reportsByMisDescriptivePdf(){
		ini_set("pcre.backtrack_limit", "5000000");

		include_once(FCPATH . 'vendor/mpdf/lib/autoload.php');
		$mpdf = new \Mpdf\Mpdf([
			'mode' => 'landscape', // Set orientation to landscape
			'format' => 'A4-L',   // Set the page format to A4 landscape
			'margin_left'=> 1,
			'margin_right'=> 1,
			'margin_top'=> 25,
			'margin_bottom'=> 3,
		]);
		$data=array();
		$filename = 'report_descriptive_'.date('d_M_Y');
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->get('dpt_id');
		$project_id = $main_project_id = $this->input->get('project_id');
		$data['headTitle'] = 'Descriptive Report';

		$QrCond = '';
		$ProQrCond = '';

		if($dpt_id > 0 ){
			 $QrCond .= " AND agency_id = $dpt_id";
		}
		if($project_id > 0){
			$ProQrCond = " AND tbl_project.project_id=$project_id";
		}
		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';

		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name, agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");


		$sqlImages = "SELECT project_id, count(*) as cnt FROM `tbl_task_activity_image_log` GROUP BY project_id";
		$imageCountArr = $this->CustomMdl->rawQueryObject($sqlImages);

		$imageKeyValArr = [];
		if($imageCountArr){
			foreach($imageCountArr as $imageData){
				$imageKeyValArr[$imageData->project_id] = $imageData->cnt;
			}
		}

		$sqlVideo = "SELECT project_id, count(*) as cnt FROM `tbl_task_activity_video_log` GROUP BY project_id";
		$videoCountArr = $this->CustomMdl->rawQueryObject($sqlVideo);

		$videoKeyValArr = [];

		if($videoCountArr){
			foreach($videoCountArr as $videoData){
				$videoKeyValArr[$videoData->project_id] = $videoData->cnt;
			}
		}

		//tpi section start
		$tpiQr = "SELECT tbl_tpi.*, tbl_agency.agency_name, tbl_project.project_title
		FROM tbl_tpi
		JOIN tbl_agency on tbl_agency.agency_id = tbl_tpi.dpt_id
		JOIN tbl_project on tbl_project.project_id = tbl_tpi.project_id
		JOIN tbl_user_project on tbl_user_project.project_id = tbl_tpi.project_id
		WHERE tbl_tpi.is_delete=0 AND tbl_user_project.user_id=$user_id $ProQrCond GROUP BY tbl_tpi.tpi_id ORDER BY tbl_tpi.tpi_id DESC";
		$tpiListArr = $this->CustomMdl->rawQueryObject($tpiQr);

		if($tpiListArr){
			$tpiCntArr['tpia_observation'] = [];
			$tpiCntArr['deviation_indentified'] = [];
			$tpiCntArr['atr_uploaded'] = [];

			foreach($tpiListArr as $tpiData){
				$param = $tpiData->dpt_id.'_'.$tpiData->project_id;

				if(!array_key_exists($param,$tpiCntArr['tpia_observation'])){
					$tpiCntArr['tpia_observation'][$param] = 0;
				}
				if(!array_key_exists($param,$tpiCntArr['deviation_indentified'])){
					$tpiCntArr['deviation_indentified'][$param] = 0;
				}
				if(!array_key_exists($param,$tpiCntArr['atr_uploaded'])){
					$tpiCntArr['atr_uploaded'][$param] = 0;
				}

				$tpiCntArr['tpia_observation'][$param] += 1;
				if($tpiData->deviation_identified == 1){
					$tpiCntArr['deviation_indentified'][$param] +=1;
				}
				$childObservationDocCount = $this->CommonMdl->childObservationDocCount($tpiData->tpi_id);
				$tpiCntArr['atr_uploaded'][$param] += $childObservationDocCount;
			}
		}

		if (!empty($dptListRes)){ $i=0;
			foreach ($dptListRes as $dptVal) {
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id, $main_project_id);
				if (!empty($usersProjectList)){
					foreach ($usersProjectList as $proVal) {
						$total_approved=0;
						$total_sanctionde=0;
						$total_released=0;
						$actual_progress = 0;
						$required_progress = 0;
						$expected_completion_date = '';
						$contract_amount=0;

						$project_id = $proVal->project_id;
						$project_title = $proVal->project_title;
						$contract_amount = $proVal->contract_amount;
						$is_critical_project = $proVal->is_critical_project;
						$total_approved = ($proVal->project_budget_cost!='' && $proVal->project_budget_cost > 0)?($proVal->project_budget_cost / 100000):0;
						$projectDocument =($proVal->project_document!='' && $proVal->project_document!=null)?trim($proVal->project_document):'';

						$kumbhNonKumbh = 'no';
						if($proVal->is_kumbh == 1){
							$kumbhNonKumbh = 'yes';
						}
						$isCriticalProjectMsg = 'Non-Critical';
						if($is_critical_project == 1){
							$isCriticalProjectMsg = 'Critical';
						}
						$param = $department_id.'_'.$project_id;
						$tpia_observation = $tpiCntArr['tpia_observation'][$param]?? '';
						$deviation_indentified = $tpiCntArr['tpia_observation'][$param]?? '';
						$atr_uploaded = $tpiCntArr['atr_uploaded'][$param] ?? '';

						$sanctionQr = "SELECT SUM(donar_amount_donated) as total_sanctionde FROM tbl_project_donar_agency_mapping WHERE project_id = $project_id";
						$sanctionRes = $this->CustomMdl->rawQueryObject($sanctionQr);
						if(!empty($sanctionRes) && (@$sanctionRes[0]->total_sanctionde)){
							$total_sanctionde = $sanctionRes[0]->total_sanctionde;
							if($total_sanctionde>0){ $total_sanctionde = formatDecimalNumberNoRound(($total_sanctionde/100000), 2); }
						}
						$releasedQr = "SELECT SUM(release_amount) as total_released FROM tbl_project_invoice_donar_agency_payment_release WHERE project_id = $project_id";
						$releasedRes = $this->CustomMdl->rawQueryObject($releasedQr);
						if(!empty($releasedRes) && (@$releasedRes[0]->total_released)){
							$total_released = $releasedRes[0]->total_released;
							if($total_released>0){ $total_released = formatDecimalNumberNoRound(($total_released/100000), 2); }
						}
						$projectRes = $this->projectPhysicalProgress($project_id);

						if(!empty($projectRes)){
							$actual_progress = $projectRes[0]['actualProgress'];
							$required_progress = $projectRes[0]['requiredPercentage'];
							$expected_completion_date = $projectRes[0]['expected_completion_date'];

						}
						if($agency_sort_name !=''){
							$project = $agency_sort_name.'_'.$project_id;

						}else{
							$project = $proVal->project_id;
						}

						if($contract_amount>0){ $contract_amount = formatDecimalNumberNoRound(($contract_amount/100000), 2); }

						$data['dpt_pro_list'][$i]['department_id'] = $department_id;
						$data['dpt_pro_list'][$i]['department_name'] = $department_name;
						$data['dpt_pro_list'][$i]['project_id'] = $project_id;
						$data['dpt_pro_list'][$i]['project'] = $project;
						$data['dpt_pro_list'][$i]['project_title'] = $project_title;
						$data['dpt_pro_list'][$i]['is_crittcal_project'] = $is_critical_project;
						$data['dpt_pro_list'][$i]['contract_amount'] = formatDecimalNumberNoRound($contract_amount, 2);
						$data['dpt_pro_list'][$i]['total_sanctionde'] = formatDecimalNumberNoRound($total_approved, 2);
						$data['dpt_pro_list'][$i]['total_released'] = formatDecimalNumberNoRound($total_sanctionde, 2);
						$data['dpt_pro_list'][$i]['total_spent'] = formatDecimalNumberNoRound($total_released, 2);
						$data['dpt_pro_list'][$i]['actual_progress'] = formatDecimalNumberNoRound($actual_progress, 2);
						$data['dpt_pro_list'][$i]['required_progress'] = formatDecimalNumberNoRound($required_progress, 2);
						$data['dpt_pro_list'][$i]['expected_completion_date'] = $expected_completion_date;
						$data['dpt_pro_list'][$i]['tpia_observation'] = $tpia_observation;
						$data['dpt_pro_list'][$i]['deviation_indentified'] = $deviation_indentified;
						$data['dpt_pro_list'][$i]['atr_uploaded'] = $atr_uploaded;
						$data['dpt_pro_list'][$i]['image_uploaded'] = $imageKeyValArr[$project_id]??0;
						$data['dpt_pro_list'][$i]['videos_uploaded'] = $videoKeyValArr[$project_id]??0;
						$data['dpt_pro_list'][$i]['contract_document_uploaded'] = $projectDocument ? 'yes':'no';
						$data['dpt_pro_list'][$i]['is_kumbh_non_kumbh'] = $kumbhNonKumbh;
						$data['dpt_pro_list'][$i]['project_type'] = $isCriticalProjectMsg;
						$i++;
					}
				}
			}
		}
		$headerpdf=$this->load->view('reports/pdf_header',$data, true);
		$html =  $this->load->view('reports/pdfByMisDescriptiveView',$data, true);
		// print_data($html);

		$mpdf->SetHTMLHeader($headerpdf);

		$mpdf->WriteHTML($html);
		$mpdf->Output($filename.'.pdf','D'); /* it downloads the file into the user system, with give name*/
	}


	public function reportsByMisCommissionerExcel(){
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->get('dpt_id');
		$project_id = $main_project_id = $this->input->get('project_id');
		$QrCond = '';
		$ProQrCond = '';
		if($dpt_id > 0){
			$QrCond .= " AND agency_id = $dpt_id";
		}
		if($project_id > 0){
			$ProQrCond .= " AND tbl_project.project_id = $project_id";
		}
		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';

		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name, agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");
		// echo $this->db->last_query();die;
		$sqlImages = "SELECT project_id, count(*) as cnt FROM `tbl_task_activity_image_log` GROUP BY project_id";
		$imageCountArr = $this->CustomMdl->rawQueryObject($sqlImages);

		$imageKeyValArr = [];
		if($imageCountArr){
			foreach($imageCountArr as $imageData){
				$imageKeyValArr[$imageData->project_id] = $imageData->cnt;
			}
		}

		$sqlVideo = "SELECT project_id, count(*) as cnt FROM `tbl_task_activity_video_log` GROUP BY project_id";
		$videoCountArr = $this->CustomMdl->rawQueryObject($sqlVideo);

		$videoKeyValArr = [];

		if($videoCountArr){
			foreach($videoCountArr as $videoData){
				$videoKeyValArr[$videoData->project_id] = $videoData->cnt;
			}
		}

		$sqlUser = "SELECT user_id,user_full_name FROM `tbl_user`";
		$userArr = $this->CustomMdl->rawQueryObject($sqlUser);

		$userKeyValArr = [];

		if($userArr){
			foreach($userArr as $userData){
				$userKeyValArr[$userData->user_id] = $userData->user_full_name;
			}
		}


		//tpi section start
		$tpiQr = "SELECT tbl_tpi.*, tbl_agency.agency_name, tbl_project.project_title,tbl_project.contact_user_id
		FROM tbl_tpi
		JOIN tbl_agency on tbl_agency.agency_id = tbl_tpi.dpt_id
		JOIN tbl_project on tbl_project.project_id = tbl_tpi.project_id
		JOIN tbl_user_project on tbl_user_project.project_id = tbl_tpi.project_id
		WHERE tbl_tpi.is_delete=0 AND tbl_user_project.user_id=$user_id $ProQrCond GROUP BY tbl_tpi.tpi_id ORDER BY tbl_tpi.tpi_id DESC";
		$tpiListArr = $this->CustomMdl->rawQueryObject($tpiQr);

		if($tpiListArr){
			$tpiCntArr['tpia_observation'] = [];
			$tpiCntArr['deviation_indentified'] = [];
			$tpiCntArr['atr_uploaded'] = [];

			foreach($tpiListArr as $tpiData){
				$param = $tpiData->dpt_id.'_'.$tpiData->project_id;

				if(!array_key_exists($param,$tpiCntArr['tpia_observation'])){
					$tpiCntArr['tpia_observation'][$param] = 0;
				}
				if(!array_key_exists($param,$tpiCntArr['deviation_indentified'])){
					$tpiCntArr['deviation_indentified'][$param] = 0;
				}
				if(!array_key_exists($param,$tpiCntArr['atr_uploaded'])){
					$tpiCntArr['atr_uploaded'][$param] = 0;
				}



				$tpiCntArr['tpia_observation'][$param] += 1;
				if($tpiData->deviation_identified == 1){
					$tpiCntArr['deviation_indentified'][$param] +=1;
				}
				$childObservationDocCount = $this->CommonMdl->childObservationDocCount($tpiData->tpi_id);
				$tpiCntArr['atr_uploaded'][$param] += $childObservationDocCount;

			}
		}

		if (!empty($dptListRes)){ $i=0;
			foreach ($dptListRes as $dptVal) {
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id, $main_project_id);
				if (!empty($usersProjectList)){
					foreach ($usersProjectList as $proVal) {
						$total_approved=0;
						$total_sanctionde=0;
						$total_released=0;
						$actual_progress = 0;
						$required_progress = 0;
						$expected_completion_date = '';
						$projectStatus = '';
						// $required_progress_week = '';
						$nodel_officer = '';

						$project_id = $proVal->project_id;
						$project_title = $proVal->project_title;
						$contact_user_id = $proVal->contact_user_id;
						$contract_amount = $proVal->contract_amount;
						$is_critical_project = $proVal->is_critical_project;
						$total_approved = ($proVal->project_budget_cost!='' && $proVal->project_budget_cost > 0)?($proVal->project_budget_cost / 100000):0;
						$projectDocument =($proVal->project_document!='' && $proVal->project_document!=null)?trim($proVal->project_document):'';

						$requiredProgressMonth = 0;
						$actualProgressMonth = 0;
						$requiredProgressMonthArr = $this->projectPhysicalProgressMonth($project_id);
						if(!empty($requiredProgressMonthArr)){
							if($requiredProgressMonthArr[0]['requiredPercentage'] >0){
								$requiredProgressMonth = number_format((float)$requiredProgressMonthArr[0]['requiredPercentage'], 2, '.', '');
							}
							if($requiredProgressMonthArr[0]['actualProgress'] >0){
								$actualProgressMonth = number_format((float)$requiredProgressMonthArr[0]['actualProgress'], 2, '.', '');
							}
						}


						$kumbhNonKumbh = 'no';
						if($proVal->is_kumbh == 1){
							$kumbhNonKumbh = 'yes';
						}
						$isCriticalProjectMsg = 'Non-Critical';
						if($is_critical_project == 1){
							$isCriticalProjectMsg = 'Critical';
						}
						$param = $department_id.'_'.$project_id;

						$tpia_observation = $tpiCntArr['tpia_observation'][$param]?? '';
						$deviation_indentified = $tpiCntArr['tpia_observation'][$param]?? '';
						$atr_uploaded = $tpiCntArr['atr_uploaded'][$param] ?? '';
						$nodel_officer = $tpiCntArr['nodel_officer'][$contact_user_id]??'';

						$sanctionQr = "SELECT SUM(donar_amount_donated) as total_sanctionde FROM tbl_project_donar_agency_mapping WHERE project_id = $project_id";
						$sanctionRes = $this->CustomMdl->rawQueryObject($sanctionQr);
						if(!empty($sanctionRes) && (@$sanctionRes[0]->total_sanctionde)){
							$total_sanctionde = $sanctionRes[0]->total_sanctionde;
							if($total_sanctionde>0){ $total_sanctionde = formatDecimalNumberNoRound(($total_sanctionde/100000), 2); }
						}
						$releasedQr = "SELECT SUM(release_amount) as total_released FROM tbl_project_invoice_donar_agency_payment_release WHERE project_id = $project_id";
						$releasedRes = $this->CustomMdl->rawQueryObject($releasedQr);
						if(!empty($releasedRes) && (@$releasedRes[0]->total_released)){
							$total_released = $releasedRes[0]->total_released;
							if($total_released>0){ $total_released = formatDecimalNumberNoRound(($total_released/100000), 2); }
						}
						$projectRes = $this->projectPhysicalProgress($project_id);

						if(!empty($projectRes)){
							$actual_progress = $projectRes[0]['actualProgress'];
							$required_progress = $projectRes[0]['requiredPercentage'];
							$expected_completion_date = $projectRes[0]['expected_completion_date'];
							$projectStatus = $projectRes[0]['status'];

						}
						if($agency_sort_name !=''){
							$project = $agency_sort_name.'_'.$project_id;

						}else{
							$project = $proVal->project_id;
						}

						$data['dpt_pro_list'][$i]['department_id'] = $department_id;
						$data['dpt_pro_list'][$i]['department_name'] = $department_name;
						$data['dpt_pro_list'][$i]['project_id'] = $project_id;
						$data['dpt_pro_list'][$i]['project'] = $project;
						$data['dpt_pro_list'][$i]['project_title'] = $project_title;
						$data['dpt_pro_list'][$i]['is_crittcal_project'] = $is_critical_project;
						$data['dpt_pro_list'][$i]['contract_amount'] = $contract_amount;
						$data['dpt_pro_list'][$i]['total_sanctionde'] = formatDecimalNumberNoRound($total_approved, 2);
						$data['dpt_pro_list'][$i]['total_released'] = formatDecimalNumberNoRound($total_sanctionde, 2);
						$data['dpt_pro_list'][$i]['total_spent'] = formatDecimalNumberNoRound($total_released, 2);
						$data['dpt_pro_list'][$i]['actual_progress'] = formatDecimalNumberNoRound($actual_progress, 2);
						$data['dpt_pro_list'][$i]['required_progress'] = formatDecimalNumberNoRound($required_progress, 2);
						$data['dpt_pro_list'][$i]['expected_completion_date'] = $expected_completion_date;
						$data['dpt_pro_list'][$i]['tpia_observation'] = $tpia_observation;
						$data['dpt_pro_list'][$i]['deviation_indentified'] = $deviation_indentified;
						$data['dpt_pro_list'][$i]['atr_uploaded'] = $atr_uploaded;
						$data['dpt_pro_list'][$i]['image_uploaded'] = $imageKeyValArr[$project_id]??0;
						$data['dpt_pro_list'][$i]['videos_uploaded'] = $videoKeyValArr[$project_id]??0;
						$data['dpt_pro_list'][$i]['contract_document_uploaded'] = $projectDocument ? 'yes':'no';
						$data['dpt_pro_list'][$i]['is_kumbh_non_kumbh'] = $kumbhNonKumbh;
						$data['dpt_pro_list'][$i]['project_type'] = $isCriticalProjectMsg;
						$data['dpt_pro_list'][$i]['required_progress_month'] = $requiredProgressMonth;
						$data['dpt_pro_list'][$i]['actual_progress_month'] = $actualProgressMonth;
						$data['dpt_pro_list'][$i]['nodel_officer'] = $nodel_officer;
						$data['dpt_pro_list'][$i]['project_status'] = $projectStatus;
						$i++;
					}
				}
			}
		}
		// print_data($data);
		include_once(FCPATH . 'vendor/excel/autoload.php');
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('report');
		$sheet->setCellValue('A1',  'S No.');
		$sheet->setCellValue('B1',  'Department');
		$sheet->setCellValue('C1',  'Project Name');
		$sheet->setCellValue('D1',  'Kumbh Project');
		$sheet->setCellValue('E1',  'Nodal Officer');
		$sheet->setCellValue('F1',  'Project Status');
		$sheet->setCellValue('G1',  'Project Type');
		$sheet->setCellValue('H1',  'Fund Sanctioned(₹ in Lakhs)');
		$sheet->setCellValue('I1',  'Fund Released(₹ in Lakhs)');
		$sheet->setCellValue('J1',  'Fund Utilised(₹ in Lakhs)');
		$sheet->setCellValue('K1',  'Required Progress Last Month');
		$sheet->setCellValue('L1',  'Required Progress Last Month');
		$sheet->setCellValue('M1',  'Required Progress(%)');
		$sheet->setCellValue('N1',  'Actual Progress(%)');

		//$sheet->setCellValue('N1',  'Document');
		//$spreadsheet->getActiveSheet()->mergeCells('B3:K3');
		$sheet->getStyle("A1:N1")->getFont()->setBold(true);
		$spreadsheet->getActiveSheet()->getStyle('A1:K1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('80F5CAAC');
		$spreadsheet->getActiveSheet()->getStyle('A1:K1')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
		$spreadsheet->getActiveSheet()->getStyle('A1:K1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

		$rowNo = 2;
		$rowCount = 2;
		$max_column_put = 15;
		$columArr = array(1=>'A',2=>'B',3=>'C',4=>'D',5=>'E',6=>'F',7=>'G',8=>'H',9=>'I',10=>'J',11=>'K',12=>'L',13=>'M',14=>'N',15=>'O',16=>'P',17=>'Q',18=>'R',19=>'S',20=>'T',21=>'U',22=>'V',23=>'W',24=>'X',25=>'Y',26=>'Z',27=>'AA',28=>'AB',29=>'AC',30=>'AD');
		if(!empty($data['dpt_pro_list'])){ $i=0;
			foreach($data['dpt_pro_list'] as $dataVal){ $i++; //$rowCount = $rowNo = $rowNo+1;
				$sheet->setCellValue("A$rowNo", $i);
				$sheet->setCellValue("B$rowNo", $dataVal['department_name']);
				$sheet->setCellValue("C$rowNo", $dataVal['project_title']);
				$sheet->setCellValue("D$rowNo", $dataVal['is_kumbh_non_kumbh']);
				$sheet->setCellValue("E$rowNo", $dataVal['nodel_officer']);//nodel offier
				$sheet->setCellValue("F$rowNo", $dataVal['project_status']);//Project Status
				$sheet->setCellValue("G$rowNo", $dataVal['project_type']);//Project Type
				$sheet->setCellValue("H$rowNo", $dataVal['total_sanctionde']);//Fund Sanctioned
				$sheet->setCellValue("I$rowNo", $dataVal['total_released']);//Fund Released
				$sheet->setCellValue("J$rowNo", $dataVal['total_spent']);//Fund Utilised
				$sheet->setCellValue("K$rowNo", $dataVal['required_progress_month']);//Required Progress Month
				$sheet->setCellValue("L$rowNo", $dataVal['actual_progress_month']);//Actual Progress Month
				$sheet->setCellValue("M$rowNo", $dataVal['required_progress']??0);//Required Progress
				$sheet->setCellValue("N$rowNo", $dataVal['actual_progress']??0);//Actual Progress

				$from = $rowNo;
				$to = (($rowNo+1)-1);
				$rowCount = $rowNo = $rowNo+1;
			}
		}else{
			$spreadsheet->getActiveSheet()->mergeCells('A2:N2');
			$sheet->setCellValue("A2", 'Data not found');
		}

		$clm_charactor = $columArr[$max_column_put];
		$spreadsheet->getActiveSheet()->mergeCells("O1:$clm_charactor"."1");
		$styleArray = ['borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['argb' => '000000'],],],];
		$spreadsheet->getActiveSheet()->getStyle("A1:$clm_charactor"."$rowCount")->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle("A1:$clm_charactor"."$rowCount")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
		$style_cell = array(
		'alignment' => array(
			'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
			'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
		)
		);
		$spreadsheet->getActiveSheet()->getStyle("A1:$clm_charactor"."$rowCount")->applyFromArray($style_cell);

		foreach($columArr as $col){
			$spreadsheet->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
		}

		$fileName = "report_by_review_meeting_" . date('d_M_Y') . ".xlsx";
		$writer = new Xlsx($spreadsheet);
		ob_end_clean();
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');
	}

	public function reportsByMisCommissionerPdf(){
		ini_set("pcre.backtrack_limit", "5000000");
		include_once(FCPATH . 'vendor/mpdf/lib/autoload.php');
		$mpdf = new \Mpdf\Mpdf([
			'mode' => 'landscape', // Set orientation to landscape
			'format' => 'A4-L',   // Set the page format to A4 landscape
			'margin_left'=> 1,
			'margin_right'=> 1,
			'margin_top'=> 25,
			'margin_bottom'=> 3,
		]);
		$data=array();
		$filename = 'report_review_meeting_'.date('d_M_Y');
		$user_id = $this->session->userdata('cv_user_id');
		$dpt_id = $this->input->get('dpt_id');
		$project_id = $main_project_id = $this->input->get('project_id');
		$data['headTitle'] = 'Review Meeting';

		$QrCond = '';
		$ProQrCond = '';

		if($dpt_id){
			$QrCond = " AND agency_id =$dpt_id";
		}
		if($project_id){
			 $ProQrCond = " AND tbl_project.project_id=$project_id";
		}
		$data['dpt_pro_list'] = array();
		$data['list_type'] = 'dpt_data';

		$dptListRes = $this->CustomMdl->rawQueryObject("SELECT agency_id, agency_name, agency_sort_name FROM tbl_agency WHERE agency_status=1 AND agency_role_id=4 $QrCond");


		$sqlImages = "SELECT project_id, count(*) as cnt FROM `tbl_task_activity_image_log` GROUP BY project_id";
		$imageCountArr = $this->CustomMdl->rawQueryObject($sqlImages);

		$imageKeyValArr = [];
		if($imageCountArr){
			foreach($imageCountArr as $imageData){
				$imageKeyValArr[$imageData->project_id] = $imageData->cnt;
			}
		}

		$sqlVideo = "SELECT project_id, count(*) as cnt FROM `tbl_task_activity_video_log` GROUP BY project_id";
		$videoCountArr = $this->CustomMdl->rawQueryObject($sqlVideo);

		$videoKeyValArr = [];

		if($videoCountArr){
			foreach($videoCountArr as $videoData){
				$videoKeyValArr[$videoData->project_id] = $videoData->cnt;
			}
		}

		$sqlUser = "SELECT user_id,user_full_name FROM `tbl_user`";
		$userArr = $this->CustomMdl->rawQueryObject($sqlUser);

		$userKeyValArr = [];

		if($userArr){
			foreach($userArr as $userData){
				$userKeyValArr[$userData->user_id] = $userData->user_full_name;
			}
		}

		//tpi section start
		$tpiQr = "SELECT tbl_tpi.*, tbl_agency.agency_name, tbl_project.project_title,tbl_project.contact_user_id
		FROM tbl_tpi
		JOIN tbl_agency on tbl_agency.agency_id = tbl_tpi.dpt_id
		JOIN tbl_project on tbl_project.project_id = tbl_tpi.project_id
		JOIN tbl_user_project on tbl_user_project.project_id = tbl_tpi.project_id
		WHERE tbl_tpi.is_delete=0 AND tbl_user_project.user_id=$user_id $ProQrCond GROUP BY tbl_tpi.tpi_id ORDER BY tbl_tpi.tpi_id DESC";
		$tpiListArr = $this->CustomMdl->rawQueryObject($tpiQr);

		if($tpiListArr){
			$tpiCntArr['tpia_observation'] = [];
			$tpiCntArr['deviation_indentified'] = [];
			$tpiCntArr['atr_uploaded'] = [];

			foreach($tpiListArr as $tpiData){
				$param = $tpiData->dpt_id.'_'.$tpiData->project_id;

				if(!array_key_exists($param,$tpiCntArr['tpia_observation'])){
					$tpiCntArr['tpia_observation'][$param] = 0;
				}
				if(!array_key_exists($param,$tpiCntArr['deviation_indentified'])){
					$tpiCntArr['deviation_indentified'][$param] = 0;
				}
				if(!array_key_exists($param,$tpiCntArr['atr_uploaded'])){
					$tpiCntArr['atr_uploaded'][$param] = 0;
				}

				$tpiCntArr['tpia_observation'][$param] += 1;
				if($tpiData->deviation_identified == 1){
					$tpiCntArr['deviation_indentified'][$param] +=1;
				}
				$childObservationDocCount = $this->CommonMdl->childObservationDocCount($tpiData->tpi_id);
				$tpiCntArr['atr_uploaded'][$param] += $childObservationDocCount;

			}
		}

		if (!empty($dptListRes)){ $i=0;
			foreach ($dptListRes as $dptVal) {
				$department_id = $dptVal->agency_id;
				$department_name = $dptVal->agency_name;
				$agency_sort_name = $dptVal->agency_sort_name;
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dptVal->agency_id, $main_project_id);
				if (!empty($usersProjectList)){
					foreach ($usersProjectList as $proVal) {
						$total_approved=0;
						$total_sanctionde=0;
						$total_released=0;
						$actual_progress = 0;
						$required_progress = 0;
						$expected_completion_date = '';
						$projectStatus = '';
						// $required_progress_week = '';
						$nodel_officer = '';

						$project_id = $proVal->project_id;
						$project_title = $proVal->project_title;
						$contact_user_id = $proVal->contact_user_id;
						$contract_amount = $proVal->contract_amount;
						$is_critical_project = $proVal->is_critical_project;
						$total_approved = ($proVal->project_budget_cost!='' && $proVal->project_budget_cost > 0)?($proVal->project_budget_cost / 100000):0;
						$projectDocument =($proVal->project_document!='' && $proVal->project_document!=null)?trim($proVal->project_document):'';

						$requiredProgressMonth = 0;
						$actualProgressMonth = 0;
						$requiredProgressMonthArr = $this->projectPhysicalProgressMonth($project_id);
						if(!empty($requiredProgressMonthArr)){
							if($requiredProgressMonthArr[0]['requiredPercentage'] >0){
								$requiredProgressMonth = number_format((float)$requiredProgressMonthArr[0]['requiredPercentage'], 2, '.', '');
							}
							if($requiredProgressMonthArr[0]['actualProgress'] >0){
								$actualProgressMonth = number_format((float)$requiredProgressMonthArr[0]['actualProgress'], 2, '.', '');
							}
						}

						$kumbhNonKumbh = 'no';
						if($proVal->is_kumbh == 1){
							$kumbhNonKumbh = 'yes';
						}
						$isCriticalProjectMsg = 'Non-Critical';
						if($is_critical_project == 1){
							$isCriticalProjectMsg = 'Critical';
						}
						$param = $department_id.'_'.$project_id;

						$tpia_observation = $tpiCntArr['tpia_observation'][$param]?? '';
						$deviation_indentified = $tpiCntArr['tpia_observation'][$param]?? '';
						$atr_uploaded = $tpiCntArr['atr_uploaded'][$param] ?? '';
						$nodel_officer = $tpiCntArr['nodel_officer'][$contact_user_id]??'';

						$sanctionQr = "SELECT SUM(donar_amount_donated) as total_sanctionde FROM tbl_project_donar_agency_mapping WHERE project_id = $project_id";
						$sanctionRes = $this->CustomMdl->rawQueryObject($sanctionQr);
						if(!empty($sanctionRes) && (@$sanctionRes[0]->total_sanctionde)){
							$total_sanctionde = $sanctionRes[0]->total_sanctionde;
							if($total_sanctionde>0){ $total_sanctionde = formatDecimalNumberNoRound(($total_sanctionde/100000), 2); }
						}
						$releasedQr = "SELECT SUM(release_amount) as total_released FROM tbl_project_invoice_donar_agency_payment_release WHERE project_id = $project_id";
						$releasedRes = $this->CustomMdl->rawQueryObject($releasedQr);
						if(!empty($releasedRes) && (@$releasedRes[0]->total_released)){
							$total_released = $releasedRes[0]->total_released;
							if($total_released>0){ $total_released = formatDecimalNumberNoRound(($total_released/100000), 2); }
						}
						$projectRes = $this->projectPhysicalProgress($project_id);

						if(!empty($projectRes)){
							$actual_progress = $projectRes[0]['actualProgress'];
							$required_progress = $projectRes[0]['requiredPercentage'];
							$expected_completion_date = $projectRes[0]['expected_completion_date'];
							$projectStatus = $projectRes[0]['status'];

						}
						if($agency_sort_name !=''){
							$project = $agency_sort_name.'_'.$project_id;

						}else{
							$project = $proVal->project_id;
						}

						$data['dpt_pro_list'][$i]['department_id'] = $department_id;
						$data['dpt_pro_list'][$i]['department_name'] = $department_name;
						$data['dpt_pro_list'][$i]['project_id'] = $project_id;
						$data['dpt_pro_list'][$i]['project'] = $project;
						$data['dpt_pro_list'][$i]['project_title'] = $project_title;
						$data['dpt_pro_list'][$i]['is_crittcal_project'] = $is_critical_project;
						$data['dpt_pro_list'][$i]['contract_amount'] = $contract_amount;
						$data['dpt_pro_list'][$i]['total_sanctionde'] = formatDecimalNumberNoRound($total_approved, 2);
						$data['dpt_pro_list'][$i]['total_released'] = formatDecimalNumberNoRound($total_sanctionde, 2);
						$data['dpt_pro_list'][$i]['total_spent'] = formatDecimalNumberNoRound($total_released, 2);
						$data['dpt_pro_list'][$i]['actual_progress'] = formatDecimalNumberNoRound($actual_progress, 2);
						$data['dpt_pro_list'][$i]['required_progress'] = formatDecimalNumberNoRound($required_progress, 2);
						$data['dpt_pro_list'][$i]['expected_completion_date'] = $expected_completion_date;
						$data['dpt_pro_list'][$i]['tpia_observation'] = $tpia_observation;
						$data['dpt_pro_list'][$i]['deviation_indentified'] = $deviation_indentified;
						$data['dpt_pro_list'][$i]['atr_uploaded'] = $atr_uploaded;
						$data['dpt_pro_list'][$i]['image_uploaded'] = $imageKeyValArr[$project_id]??0;
						$data['dpt_pro_list'][$i]['videos_uploaded'] = $videoKeyValArr[$project_id]??0;
						$data['dpt_pro_list'][$i]['contract_document_uploaded'] = $projectDocument ? 'yes':'no';
						$data['dpt_pro_list'][$i]['is_kumbh_non_kumbh'] = $kumbhNonKumbh;
						$data['dpt_pro_list'][$i]['project_type'] = $isCriticalProjectMsg;
						$data['dpt_pro_list'][$i]['required_progress_month'] = $requiredProgressMonth;
						$data['dpt_pro_list'][$i]['actual_progress_month'] = $actualProgressMonth;
						$data['dpt_pro_list'][$i]['nodel_officer'] = $nodel_officer;
						$data['dpt_pro_list'][$i]['project_status'] = $projectStatus;
						$i++;
					}
				}
			}
		}
		// print_data($data);

		$headerpdf=$this->load->view('reports/pdf_header',$data, true);
		$html =  $this->load->view('reports/pdfByMisCommissionerView',$data, true);

		$mpdf->SetHTMLHeader($headerpdf);

		$mpdf->WriteHTML($html);
		$mpdf->Output($filename.'.pdf','D'); /* it downloads the file into the user system, with give name*/
	}

		## added on 04-06-2024 -----
	public function projectPhysicalProgressMonth($project_id = 0, $department_id = 0) {

		$date_30days_before = date("Y-m-d", strtotime("-4 week"));
		if ($project_id) {
			$cond = ['project_type' => 'cv', 'project_status' => 1, 'project_id' => $project_id];
		} else {
			$cond = ['project_type' => 'cv', 'project_status' => 1];
		}
		if ($department_id) {
			$projects = $this->CommonMdl->rawQueryObj("SELECT * FROM tbl_project WHERE project_status=1 AND project_department_id=$department_id");
		} else {
			$projects = $this->CommonMdl->getResult('tbl_project', '*', $cond);
		}
		if (empty($projects)) {
			$projects = array();
		}

		$data = [];
		foreach ($projects as $key => $project) {
			$sql = "SELECT MIN(task_start_date) as startPD, MAX(task_end_date) as endPD FROM tbl_project_task WHERE project_task_parent_id=0 AND task_delete_status='no' AND project_id=" . $project->project_id;
			$projectDats = $this->CustomMdl->rawQuery($sql);
			if ($projectDats[0]['startPD'] == "" || $projectDats[0]['endPD'] == "") {
				continue;
			}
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
				if (empty($tasks)) {
					continue;
				}
				$sql = "SELECT MIN(activity_start_date) as startD, MAX(activity_end_date) as endD FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_stage_id =" . $stage->project_stage_id;
				$records = $this->CustomMdl->rawQuery($sql);
				if (!empty($records)) {
					$startD = $records[0]['startD'];
					$endD = $records[0]['endD'];
					$total_activites_days = $total_activites_days + getDaysBetween2Dates(date('Y-m-d', @strtotime($startD)), date('Y-m-d', @strtotime($endD)));
				} else {
					$startD = 0;
					$endD = 0;
					$total_activites_days = 0;
				}
				$taskData = stageProgressMonth($stage, $project);
				//print_data($taskData);
				$activityData['completed'] = array_merge($activityData['completed'], $taskData['child']['completed']);
				$activityData['delayed'] = array_merge($activityData['delayed'], $taskData['child']['delayed']);
				$activityData['notstart'] = array_merge($activityData['notstart'], $taskData['child']['notstart']);
				$activityData['ontime'] = array_merge($activityData['ontime'], $taskData['child']['ontime']);
				if ($taskData['maxUpdatedOn'] > $maxUpdatedOn) {
					$maxUpdatedOn = $taskData['maxUpdatedOn'];
				}
				if ($taskData['isCriticalDelay']) {
					$isCriticalDelay = $isCriticalDelay + $taskData['isCriticalDelay'];
				}
				//print_data($taskData);
				$stage->physicalProgress = $taskData;

				//print_data($taskData);
				$totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);
				$totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);
				$stage->totalWeightageProgress = $totalWeightageProgress;
				$daysToCompleteActivity = getDaysBetween2Dates($startD, $endD);
				$weightageActivity = ($stage->project_stage_weighted) ? $stage->project_stage_weighted / 100 : $stage->project_stage_weighted;
				$weightageActivityProgress = $totalWeightageProgress * $weightageActivity;
				$totalWeightageProgress = $totalWeightageProgress + $weightageActivityProgress;
				$totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;

				## CALCULATION OF REQUIRED %
				$avgWeightageProgress = ($stage->totalWeightageProgress) ? $stage->totalWeightageProgress : 0;
				$avgWeightageProgress = ($avgWeightageProgress > 100) ? 100 : $avgWeightageProgress;
				## CALCULATION OF REQUIRED %
				$daysDiffWithEndDate = getDaysBetween2Dates($startD, $endD);
				$daysDiffWithCurrentDate = getDaysBetween2Dates($startD, $date_30days_before);
				$percentageRequiredInOneDay = 0;
				if ($daysDiffWithEndDate) {
					$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
				}
				$requiredPercentage = $totalWeightageRequired;
				$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
				$diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
				$totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + $requiredPercentage * $weightageActivity;
				## NEW
				$daysDelayedOrBefore = 0;
				if ($percentageRequiredInOneDay) {
					$daysDelayedOrBefore = round($diffrenceInProgress / $percentageRequiredInOneDay);
				}
				$taskDelayedBy = 0;
				if ($daysDelayedOrBefore > 0) {
					$delayedByLabel = "Approx. Delayed by :";
					$taskDelayedBy = $daysDelayedOrBefore;
					$unit = " days";
					// if(@strtotime($task->task_end_date)<@strtotime(date('Y-m-d'))){
					if ($maxDelayedBy < $taskData['maxDelayedBy']) {
						$maxDelayedBy = $taskData['maxDelayedBy'];
					}
					// }
				} else {
					$delayedByLabel = "Ahead by :";
					$taskDelayedBy = $daysDelayedOrBefore * (-1);
					$unit = " days";
				}
				if ($avgWeightageProgress == 100) {
					$delayedByLabel = "";
					$taskDelayedBy = "";
					$unit = "";
				}
				$stage->avgWeightageProgress = $avgWeightageProgress;
				$stage->diffrenceInProgress = $diffrenceInProgress;
				$stage->taskDelayedBy = $taskDelayedBy;
				## CALCULATION OF REQUIRED %
				## STATUS OF TASK
				//$current_date = date('Y-m-d');
				$current_date = $date_30days_before;

				if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
					$currentTaskStatus = "delayed";
					$color = getStatusColor("delayed");
					//array_push($activityData['delayed'], $stage);
				} else if ($avgWeightageProgress == 100) {
					$currentTaskStatus = "completed";
					$color = getStatusColor("completed");
					//array_push($activityData['completed'], $stage);
				} else if ($avgWeightageProgress < 100 && (@strtotime($endD) < @strtotime($current_date))) {
					$currentTaskStatus = "delayed";
					$color = getStatusColor("delayed");
					//array_push($activityData['delayed'], $stage);
				} else if ($avgWeightageProgress == 0 && (@strtotime($startD) > @strtotime($current_date))) {
					$currentTaskStatus = "notstart";
					$color = getStatusColor("notstart");
					//array_push($activityData['notstart'], $stage);
				} else if ($avgWeightageProgress < 100 && (@strtotime($endD) >= @strtotime($current_date))) {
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
			$daysDiffWithCurrentDate = getDaysBetween2Dates($project->project_start_date, $date_30days_before);
			$percentageRequiredInOneDay = 0;
			if ($daysDiffWithEndDate) {
				$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
			}
			$requiredPercentage = $totalWeightageRequired;
			$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
			$diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
			## NEW
			$daysDelayedOrBefore = 0;
			if ($percentageRequiredInOneDay) {
				$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;
			if ($daysDelayedOrBefore > 0) {
				$delayedByLabel = "Approx. Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days<br/>";
				if ($maxDelayedBy == 0) {
					$expectedEndDateLabel = "Expected End Date :";
					$expectedEndDateValue = Date('M j, Y', @strtotime($project->project_completion_date . ' + ' . $taskDelayedBy . ' days'));
				} else {
					// $expectedEndDateLabel = "Expected End Date :";
					//$expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy'])."<br/>";
					$expectedEndDateLabel = "Expected End Date :";
					if (@strtotime($project->project_completion_date) < $maxDelayedBy) {
						$expectedEndDateValue = Date('M j, Y', $maxDelayedBy);
					} else {
						$expectedEndDateValue = Date('M j, Y', @strtotime($project->project_completion_date));
					}
				}
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
				$unit = " days<br/>";
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', @strtotime($project->project_completion_date . ' - ' . $taskDelayedBy . ' days'));
			}

			if ($avgWeightageProgress == 100) {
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
			$current_date = $date_30days_before;

			if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
			} else if ($avgWeightageProgress == 100) {
				$currentTaskStatus = "completed";
				$color = getStatusColor("completed");
			} else if ($avgWeightageProgress < 100 && (@strtotime($project->project_completion_date) < @strtotime($current_date))) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
			} else if ($avgWeightageProgress == 0 && (@strtotime($project->project_start_date) > @strtotime($current_date))) {
				$currentTaskStatus = "notstart";
				$color = getStatusColor("notstart");
				// $expectedEndDateLabel = "Expected End Date : ";
				// $expectedEndDateValue = Date('M j, Y', @strtotime($project->project_completion_date));
				$expectedEndDateValue = "";
				$expectedEndDateLabel = "";
			} else if ($avgWeightageProgress < 100 && (@strtotime($project->project_start_date) >= @strtotime($current_date))) {
				$currentTaskStatus = "ontime";
				$color = getStatusColor("ontime");
			}
			$taskData['isCriticalDelay'] = $isCriticalDelay;
			$activityLabel = "Activity";
			if ($taskData['isCriticalDelay'] > 1) {
				$activityLabel = "Activities";
			}
			if (@$currentTaskStatus == 'delayed' && $taskData['isCriticalDelay']) {
				$delayReason = "<br/><b>Reason For Delay : </b> Actual Progress and " . $taskData['isCriticalDelay'] . " Critical " . $activityLabel . " Delayed";
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
			} else if ($taskData['isCriticalDelay']) {
				//print_data($taskData);
				$delayReason = "<br/><b>Reason For Delay : </b> " . $taskData['isCriticalDelay'] . " Critical " . $activityLabel . " Delayed";
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
			} else if (@$currentTaskStatus == 'delayed') {
				//print_data($taskData);
				$delayReason = "<br/><b>Reason For Delay : </b> Actual Progress Delayed";
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
			} else {
				$delayReason = "";
			}
			$finalUserProject = [];
			$usersProject = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
			foreach ($usersProject as $key => $p) {
				array_push($finalUserProject, $p->project_id);
			}
			//CHILD TASKS OR ACTIVITY
			$per = str_replace('.00', '', number_format($avgWeightageProgress, 2, '.', ''));
			$text = $per . "% (Start: " . date('M j,Y', @strtotime($project->project_start_date)) . ",  End Date: " . date('M j,Y', @strtotime($project->project_completion_date)) . ')';
			$dataArray = array(
				"p_id" => $project->project_id,
				"hasAccess" => (in_array($project->project_id, $finalUserProject)) ? 1 : 0,
				"name" => $project->project_title,
				"start" => @strtotime($project->project_start_date) * 1000,
				"end" => @strtotime($project->project_completion_date) * 1000,
				"completed" => $avgWeightageProgress / 100,
				"text" => $text,
				"childType" => $childType,
				'lastModified' => ($maxUpdatedOn) ? date('M j,Y', $maxUpdatedOn) : 'NA',
				'weightageProgress' => round($avgWeightageProgress, 2),
				"actualProgress" => $avgWeightageProgress,
				"requiredPercentage" => $requiredPercentage,
				"diffrenceInProgress" => ($expectedEndDateLabel == "") ? number_format($diffrenceInProgress, 2) . "%" : number_format($diffrenceInProgress, 2) . "%<br/>",
				"delayedByLabel" => $delayedByLabel,
				"taskDelayedBy" => $taskDelayedBy . $unit,
				"expectedEndDateLabel" => $expectedEndDateLabel,
				"expectedEndDateValue" => $expectedEndDateValue,
				"status" => @$currentTaskStatus,
				"color" => ($avgWeightageProgress > $requiredPercentage) ? getStatusColor("ontime") : @$color,
				"delayReason" => $delayReason,
				"delayedChild" => $activityData['delayed'],
				"completedChild" => $activityData['completed'],
				"ontimeChild" => $activityData['ontime'],
				"notstartedChild" => $activityData['notstart'],
				'child' => $activityData,
				"childStatusLabel" => "Task Status:",
				"childStatus" => "Not Started " . count($activityData['notstart']) . ", On Time " . count($activityData['ontime']) . ", Delayed " . count($activityData['delayed']) . ", Completed " . count($activityData['completed'])
			);
			array_push($data, $dataArray);
		}
		return $data;
	}
	//end mis second report section

	//New Report 25-06-2024
	//New Invoice Report

	public function invoice_report()
	{
		$data['usersProjectList'] = $user_pro_list = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		$dpt_ids = "";
		if(!empty($user_pro_list)){
			foreach($user_pro_list as $proVal){
				if($proVal->project_department_id !=''){
				$dpt_ids .= $proVal->project_department_id .',';
				}
			}
		}
		$dpt_ids = rtrim($dpt_ids, ',');
		if($dpt_ids != ''){
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
		$data['html']=$this->invoice_report_ajax_data('no_json');

		$this->load->view('reports/invoice_report', $data);

	}
	public function invoice_report_ajax_data($return_type='json_html')
    {
        $returnArr = array();
		$cv_user_id = $this->session->userdata('cv_user_id');
		$department_id = $this->input->post('dpt_id');
		$project_id = $this->input->post('project_id');


		$more_cond='';

		if($department_id){
			$more_cond .= " AND tbl_project.project_department_id=$department_id";
		}
		if($project_id){
			$more_cond .= " AND tbl_project.project_id=$project_id";
		}

        $invoice_submitted_count = 0;
        $invoice_submitted_amount = 0;
        $payment_rel_invoice_count = 0;
        $payment_rel_invoice_amount = 0;
        $approved_invoice_count = 0;
        $approved_invoice_amount = 0;
        $relese_penalty_amount=0;

        $data['dpt_pro_list'] = array();

		$qur = "Select tbl_user_project.*,tbl_project.payment_mode,tbl_project.project_title,tbl_agency.agency_name FROM tbl_user_project
			LEFT JOIN tbl_project ON tbl_project.project_id = tbl_user_project.project_id
			  LEFT JOIN tbl_agency ON tbl_agency.agency_id=tbl_project.project_department_id AND tbl_agency.agency_role_id=4
			WHERE tbl_user_project.user_id=$cv_user_id AND tbl_project.project_status = 1  $more_cond GROUP BY tbl_user_project.project_id";
		$user_pro_list = $this->CommonMdl->rawQueryObj($qur);


        if(!empty($user_pro_list)){
            $i=0;
			foreach($user_pro_list as $proVal){
				$input['project_id'] = $proVal->project_id;
                $project_id = $proVal->project_id;
                $project_title = $proVal->project_title;
                $payment_mode = $proVal->payment_mode;
                $department_name= $proVal->agency_name;

                $miltestone="No";
                if($payment_mode!='')
                {
                    $miltestone="Yes";
                }

                $invoice_submitted_count = 0;
                $invoice_submitted_amount = 0;
                $payment_rel_invoice_count = 0;
                $payment_rel_invoice_amount = 0;
                $approved_invoice_count = 0;
                $approved_invoice_amount = 0;
                $relese_penalty_amount=0;

                $sql = "SELECT invoice_status,total_amount,relese_penalty_amount FROM tbl_project_invoice WHERE project_id ='" . $project_id . "'";
                $invoiceList = $this->CustomMdl->rawQuery($sql);
                if (!empty($invoiceList)) {
                    foreach ($invoiceList as $val) {
                        if ($val['invoice_status'] == 2 || $val['invoice_status'] == 4 || $val['invoice_status'] == 5 || $val['invoice_status'] == 6) {
                            $invoice_submitted_count = $invoice_submitted_count + 1;
                            $invoice_submitted_amount = $invoice_submitted_amount + $val['total_amount']; //invoice submitted
                        }
                        if ($val['invoice_status'] == 6) {
                            $payment_rel_invoice_count = $payment_rel_invoice_count + 1;
                            $payment_rel_invoice_amount = $payment_rel_invoice_amount + $val['total_amount'];
                        }

                        if ($val['invoice_status'] == 5 || $val['invoice_status'] == 6) {
                            $approved_invoice_count = $approved_invoice_count + 1;
                            $approved_invoice_amount = $approved_invoice_amount + $val['total_amount'];
                        }

                        if ($val['relese_penalty_amount'] !=''  || $val['relese_penalty_amount']!= NULL)
                        {
                            $relese_penalty_amount = $relese_penalty_amount + $val['relese_penalty_amount'];
                        }
                    }
                }

                if(($miltestone=='Yes'))
				{
					$data['dpt_pro_list'][$i]['project_id'] = $project_id;
					$data['dpt_pro_list'][$i]['department_name'] = $department_name;
					$data['dpt_pro_list'][$i]['project_title'] = $project_title;
					$data['dpt_pro_list'][$i]['miltestone'] = $miltestone;
					$data['dpt_pro_list'][$i]['invoice_submitted_count'] = $invoice_submitted_count;
					$data['dpt_pro_list'][$i]['invoice_submitted_amount'] = $invoice_submitted_amount;
					$data['dpt_pro_list'][$i]['payment_rel_invoice_count'] = $payment_rel_invoice_count;
					$data['dpt_pro_list'][$i]['payment_rel_invoice_amount'] = $payment_rel_invoice_amount;
					$data['dpt_pro_list'][$i]['approved_invoice_count'] = $approved_invoice_count;
					$data['dpt_pro_list'][$i]['approved_invoice_amount'] = $approved_invoice_amount;
					$data['dpt_pro_list'][$i]['relese_penalty_amount'] = $relese_penalty_amount;
				}
				else if(($miltestone=='No') && (($invoice_submitted_count >0 ) || ( $invoice_submitted_amount > 0 ) || ( $payment_rel_invoice_count > 0 ) || ( $payment_rel_invoice_amount > 0 ) ||  ( $approved_invoice_count > 0 ) ||  ( $approved_invoice_amount > 0 ) ||  ( $relese_penalty_amount > 0 ))  )
				{
					$data['dpt_pro_list'][$i]['project_id'] = $project_id;
					$data['dpt_pro_list'][$i]['department_name'] = $department_name;
					$data['dpt_pro_list'][$i]['project_title'] = $project_title;
					$data['dpt_pro_list'][$i]['miltestone'] = $miltestone;
					$data['dpt_pro_list'][$i]['invoice_submitted_count'] = $invoice_submitted_count;
					$data['dpt_pro_list'][$i]['invoice_submitted_amount'] = $invoice_submitted_amount;
					$data['dpt_pro_list'][$i]['payment_rel_invoice_count'] = $payment_rel_invoice_count;
					$data['dpt_pro_list'][$i]['payment_rel_invoice_amount'] = $payment_rel_invoice_amount;
					$data['dpt_pro_list'][$i]['approved_invoice_count'] = $approved_invoice_count;
					$data['dpt_pro_list'][$i]['approved_invoice_amount'] = $approved_invoice_amount;
					$data['dpt_pro_list'][$i]['relese_penalty_amount'] = $relese_penalty_amount;
				}

                $i++;

            }
        }

		$final['html'] = $this->load->view('reports/ajax/byInvoiceReport', $data, true);
		if($return_type == 'json_html')
		{
            echo json_encode($final);
		}
        else
		{
			return $final['html'];
		}
    }  //New REPORT

}