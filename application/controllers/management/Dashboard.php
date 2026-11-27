<?php
defined('BASEPATH') oR exit('Not direct script access allowed');
class  Dashboard extends CI_Controller{
  public function __construct(){

    parent:: __Construct();

    if(!$this->session->userdata('cv_user_id')){

		redirect('login');

    }

	$this->load->model('CustomMdl');

	isUserLoggedIn();

  }

  

  public function best(){

      $bestPro = $this->projectPhysicalPerform();

		

		## BEST PERFORMING PROJECT

		$projectsWithMarks = [];

		foreach ($bestPro as $key => $project) {

		  //  if(!isset($project->weightageProgress) || !isset($project->requiredPercentage))

		  //      print_data($project);

		  ## COMPONANT 1 ACTUAL PROGRESS VS REQUIRED PROGRESS (MAX 60 MARKS)

			$diffrenceInProgress = $project['weightageProgress'] - $project['requiredPercentage'];

			if($diffrenceInProgress>=0){

				$project['marks'] = 60;

			}else if($diffrenceInProgress>(-5) && $diffrenceInProgress<0){

			    //echo $diffrenceInProgress."<br/>";

				$project['marks'] = 50;

			}else if($diffrenceInProgress<(-5) && $diffrenceInProgress>(-10)){

				$project['marks'] = 40;

			}else if($diffrenceInProgress<(-10)){

				$project['marks'] = 0;

			}

			

		 ## COMPONANT 1 ACTUAL PROGRESS VS REQUIRED PROGRESS

		 

		 ## COMPONANT 2 ON GOING ACTIVITIES % WHICH ARE UPDATED IN LAST 7 DAYS (MAX 10 MARKS)

		 

		 $dateBack7Days = date('Y-m-d', strtotime('-7 days'));



		$sql = "SELECT COUNT(DISTINCT(project_task_activity_id)) as TotalUpdated FROM tbl_project_task_activity_log WHERE change_attributes IN (5) AND DATE(created_on) > '".$dateBack7Days."' AND project_id='".$project['p_id']."'";

		 $records = $this->CustomMdl->rawQuery($sql);

		 if(!empty($records)){

		     $TotalUpdated = $records[0]['TotalUpdated'];

		 }else{

		     $TotalUpdated = 0;

		 }


		$sql = "SELECT COUNT(DISTINCT(project_task_activity_id)) as TotalUpdated FROM tbl_project_task_activity_log WHERE DATE(created_on) > '".$dateBack7Days."' AND activity_progress='100' AND project_id='".$project['p_id']."'";

		 $records = $this->CustomMdl->rawQuery($sql);

		 if(!empty($records)){

		     $TotalUpdatedTo100 = $records[0]['TotalUpdated'];

		 }else{

		     $TotalUpdatedTo100 = 0;

		 }


		 //echo  $TotalUpdated;exit;

		

		$sql = "SELECT COUNT(project_task_activity_id) as TotalOngoing FROM tbl_project_task_activity WHERE ((activity_start_date<='".date('Y-m-d')."' AND activity_progress<100) AND activity_delete_status = 'no' and project_id=1) or ((activity_progress>0 AND activity_progress<100 AND activity_start_date>='".date('Y-m-d')."') AND project_id='".$project['p_id']."' AND activity_delete_status = 'no' and project_id='".$project['p_id']."')";

		 $records = $this->CustomMdl->rawQuery($sql);

		 

		 if(!empty($records)){

		     $TotalOngoing = $records[0]['TotalOngoing'] + $TotalUpdatedTo100;

		 }else{

		     $TotalOngoing = 0;

		 }

		 

		$precentageUpdated = ($TotalOngoing) ? $TotalUpdated/$TotalOngoing * 100 : 0;

		 $marks = 0;

		 if($precentageUpdated<10){

		     $marks = 1;

		 }else if($precentageUpdated>10 && $precentageUpdated<20){

		     $marks = 2;

		 }else if($precentageUpdated>20 && $precentageUpdated<30){

		     $marks = 3;

		 }

		 else if($precentageUpdated>30 && $precentageUpdated<40){

		     $marks = 4;

		 }

		 else if($precentageUpdated>40 && $precentageUpdated<50){

		     $marks = 5;

		 }

		 else if($precentageUpdated>50 && $precentageUpdated<60){

		     $marks = 6;

		 }else if($precentageUpdated>60 && $precentageUpdated<70){

		     $marks = 7;

		 }else if($precentageUpdated>70 && $precentageUpdated<80){

		     $marks = 8;

		 }else if($precentageUpdated>80 && $precentageUpdated<90){

		     $marks = 9;

		 }else if($precentageUpdated>90){

		     $marks = 10;

		 }

		 $project['marks'] = round($project['marks'] + $marks);

		 $project['totalOnGoingupdatedPercentage'] = $precentageUpdated;

		 

		 ## COMPONANT 2 ON GOING ACTIVITIES % WHIH ARE UPDATED IN LAST 7 DAYS

		 

		 ## COMPONANT 3 Request for change of date at task or activity level in  last one week(MAX 10 marks)

        $dateBack7Days = date('Y-m-d', strtotime('-7 days'));

        $sql = "SELECT COUNT(timeline_approval_id) as totalRequestedForUpdate FROM tbl_timeline_approval WHERE DATE(created_on) > '".$dateBack7Days."' AND project_id='".$project['p_id']."'";

		 $totalRequestedForUpdate = $this->CustomMdl->rawQuery($sql);

		 if(!empty($totalRequestedForUpdate)){

		     $project['marks'] = $project['marks'];

		     $totalRequestedForUpdate = $totalRequestedForUpdate[0]['totalRequestedForUpdate'];

		 }else{

		     $totalRequestedForUpdate = 0;

		     $project['marks'] = $project['marks'] + 10;

		 }

		 $project['requestedForChange'] = $totalRequestedForUpdate;

		 ## COMPONANT 3 Request for change of date at task or activity level in  last one week(MAX 10 marks)

		 

		 ## COMPONANT 4 Photo Updation in last one week 10 MARKS

		 

		 $dateBack7Days = date('Y-m-d', strtotime('-7 days'));

         $TotalUpdated = 0;

		 //$sql = "SELECT DISTINCT(project_task_activity_id),change_attributes FROM tbl_task_activity_image_log WHERE project_id='".$project['p_id']."' and DATE(created_on) > '".$dateBack7Days."'";
		 $sql = "SELECT task_activity_image_log_id from tbl_task_activity_image_log WHERE project_id='".$project['p_id']."' and DATE(created_on) > '".$dateBack7Days."'";

		 $recd2 = $this->CustomMdl->rawQuery($sql);
		 
		 $imgcount = count($recd2);


		 if($imgcount){

		     $TotalUpdated = $imgcount;

		     if($TotalUpdated<=9){

		         $project['marks'] = $project['marks'];

		     }else if($TotalUpdated>=10 && $TotalUpdated<=19){

		         $project['marks'] = $project['marks'] + 5;

		     }else if($TotalUpdated>19){

		         $project['marks'] = $project['marks'] + 10;

		     }

		 }else{

		     $project['marks'] = $project['marks'];
			 $TotalUpdated = 0;

		 }

		 $project['totalPhotoUpdated'] = $TotalUpdated;

		 ## COMPONANT 4 Photo Updation in last one week 10 MARKS

		 

		 ## COMPONANT 5 Number of delayed ticket (MAX 10 MARKS)

		 $totalDelayedTicket = $this->CommonMdl->fetchNumRows('tbl_tts_task', ['tts_task_status_id' => 2, 'project_id' => $project['p_id'], 'tts_task_delete_status'=>'no']);

		 if(!$totalDelayedTicket){

		     $project['marks'] = $project['marks'] + 10;

		 }else if($totalDelayedTicket>0 && $totalDelayedTicket<=5){

		     $project['marks'] = $project['marks'] + 5;

		 }

		 $project['totalDelayedTickect'] = $totalDelayedTicket;

		 ## COMPONANT 5 Number of delayed ticket (MAX 10 MARKS)

		    //echo $project['marks']."<br/>";

			$project['diffrenceInProgressInMinus'] = $diffrenceInProgress; 

			array_push($projectsWithMarks, $project);

		}

		$maxScore = 0;

		$maxScoreKey = 0;

		foreach($projectsWithMarks as $key => $project){

		    if($maxScore<$project['marks']){

		        $maxScore = $project['marks'];

		        $maxScoreKey = $key;

		    }

		    

		    

            echo $txt = "Project Name : ".$project['name']." ||  MARKS : ".$project['marks']."  || DIFFERENCE ".$project['diffrenceInProgressInMinus']." || ON GOING UPDATED % ".$project['totalOnGoingupdatedPercentage']." || TOTAL CHANGE REQUEST ".$project['requestedForChange']." || TOTAL PHOTO UPDATED ".$project['totalPhotoUpdated']." || TOTAL DELAYED TICKET ".$project['totalDelayedTickect']." <br/><br/>";

		}

		$data['bestPerformingProject'] = $projectsWithMarks[$maxScoreKey];

  }



  public function projectPhysicalPerform($a=0){

  		if($a){

  			$cond = ['project_type' => 'cv', 'project_status' => 1, 'project_id' => $a];

  		}else{

  			$cond = ['project_type' => 'cv', 'project_status' => 1];

  		}

		$projects = $this->CommonMdl->getResult('tbl_project', '*', $cond);

		//print_data($projects);

		$data = [];

		foreach ($projects as $key => $project) {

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

				// if($taskData['maxUpdatedOn']>$maxUpdatedOn){

					// $maxUpdatedOn = $taskData['maxUpdatedOn'];

				// }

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

					array_push($activityData['delayed'], $stage);

				}else if($avgWeightageProgress==100){

					$currentTaskStatus = "completed";

					$color = getStatusColor("completed");

					array_push($activityData['completed'], $stage);



				}else if($avgWeightageProgress<100 && (strtotime($endD) < strtotime($current_date))){

					$currentTaskStatus = "delayed";

					$color = getStatusColor("delayed");

					array_push($activityData['delayed'], $stage);



				}else if($avgWeightageProgress==0 && (strtotime($startD) > strtotime($current_date))){

					$currentTaskStatus = "notstart";

					$color = getStatusColor("notstart");

					array_push($activityData['notstart'], $stage);

				}else if($avgWeightageProgress<100 && (strtotime($endD) >= strtotime($current_date))){

					$currentTaskStatus = "ontime";

					$color = getStatusColor("ontime");

					array_push($activityData['ontime'], $stage);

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

					$expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date. ' + '.$taskDelayedBy.' days'))."<br/>";

				}else{

					// $expectedEndDateLabel = "Expected End Date :";

					//$expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy'])."<br/>";

					$expectedEndDateLabel = "Expected End Date :";

					if(strtotime($project->project_completion_date)<$maxDelayedBy){

						$expectedEndDateValue = Date('M j, Y', $maxDelayedBy)."<br/>";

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

				$expectedEndDateLabel = "";

				$expectedEndDateValue = "";

	

			}else if($avgWeightageProgress<100 && (strtotime($project->project_start_date) >= strtotime($current_date))){

				$currentTaskStatus = "ontime";

				$color = getStatusColor("ontime");

			}

			if($currentTaskStatus=='delayed' && $taskData['isCriticalDelay']){

				$delayReason = "<br/><b>Reason For Delay : </b> Actual Progress and Critical Activity Delayed";

				$currentTaskStatus = "delayed";

				$color = getStatusColor("delayed");

			}else if($taskData['isCriticalDelay']){

				//print_data($taskData);

				$delayReason = "<br/><b>Reason For Delay : </b> Critical Activity Delayed";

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

			//CHILD TASKS OR ACTIVITY

			$per = str_replace('.00', '',number_format($avgWeightageProgress, 2, '.', ''));

			$text = $per."% (Start: ". date('M j,Y', strtotime($project->project_start_date)).",  End Date: ".date('M j,Y', strtotime($project->project_completion_date)).')';

			$dataArray = array(

				"p_id" => $project->project_id,

                "name" => $project->project_title,

                "start" => strtotime($project->project_start_date)*1000,

                "end" => strtotime($project->project_completion_date)*1000,

                "completed" => $avgWeightageProgress/100,

                "text" => $text,

                "childType" => $childType,

                //'lastModified' => ($maxUpdatedOn) ? date('M j,Y', $maxUpdatedOn) : 'NA',

                'weightageProgress' => round($avgWeightageProgress, 2),

                "actualProgress" => $avgWeightageProgress,

                "requiredPercentage" => $requiredPercentage,

                "diffrenceInProgress" => $diffrenceInProgress,

                "delayedByLabel" => $delayedByLabel,

                "taskDelayedBy" => $taskDelayedBy.$unit,

                "expectedEndDateLabel" => $expectedEndDateLabel,

                "expectedEndDateValue" => $expectedEndDateValue,

                "status" => $currentTaskStatus,

                "color" => $color,

                "delayReason" => $delayReason,

                "delayedChild" => $activityData['delayed'],

                "completedChild" => $activityData['completed'],

                "ontimeChild" => $activityData['ontime'],

                "notstartedChild" => $activityData['notstart'],

                'child' => $activityData,

                "childStatusLabel" => "Stage:",

                "childStatus" => "Not Started ".count($activityData['notstart']).", On Time ".count($activityData['ontime']).", Delayed ".count($activityData['delayed']).", Completed ".count($activityData['completed'])

            );

            array_push($data, $dataArray);

		}

		return $data;		

	}

	

  	public function SingleProjectedata(){
  		$wk = '';
		$pro_id = trim($this->input->post('project_id'));

		$d_n = date('d');

		$dname = date('D');

		/*Four*/

		if($dname == 'Mon'){

			$date = DATE('Y-m-d');

			$t4s = $d_n." ".date("M");	

			$t4_e = date('Y-m-d', strtotime('6 days'));

			$t4e = date('d', strtotime($t4_e))." ".date('M', strtotime($t4_e));

		}else if($dname=='Tue'){

			$date = $t4_s = date('Y-m-d', strtotime('-1 days'));

			$t4s = date('d', strtotime($t4_s))." ".date('M', strtotime($t4_s));	

			$t4_e = date('Y-m-d', strtotime('5 days'));

			$t4e = date('d', strtotime($t4_e))." ".date('M', strtotime($t4_e));	

		}else if($dname=='Wed'){

			$date = $t4_s = date('Y-m-d', strtotime('-2 days'));

			$t4s = date('d', strtotime($t4_s))." ".date('M', strtotime($t4_s));	

			$t4_e = date('Y-m-d', strtotime('4 days'));

			$t4e = date('d', strtotime($t4_e))." ".date('M', strtotime($t4_e));	

		}else if($dname=='Thu'){

			$date = $t4_s = date('Y-m-d', strtotime('-3 days'));

			$t4s = date('d', strtotime($t4_s))." ".date('M', strtotime($t4_s));	

			$t4_e = date('Y-m-d', strtotime('3 days'));

			$t4e = date('d', strtotime($t4_e))." ".date('M', strtotime($t4_e));	

		}else if($dname=='Fri'){

			$date = $t4_s = date('Y-m-d', strtotime('-4 days'));

			$t4s = date('d', strtotime($t4_s))." ".date('M', strtotime($t4_s));	

			$t4_e = date('Y-m-d', strtotime('2 days'));

			$t4e = date('d', strtotime($t4_e))." ".date('M', strtotime($t4_e));	

		}else if($dname=='Sat'){

			$date = $t4_s = date('Y-m-d', strtotime('-5 days'));

			$t4s = date('d', strtotime($t4_s))." ".date('M', strtotime($t4_s));	

			$t4_e = date('Y-m-d', strtotime('1 days'));

			$t4e = date('d', strtotime($t4_e))." ".date('M', strtotime($t4_e));	

		}else if($dname=='Sun'){

			$date = $t4_s = date('Y-m-d', strtotime('-6 days'));

			$t4s = date('d', strtotime($t4_s))." ".date('M', strtotime($t4_s));

			$t4e = date('d')." ".date('M');	

		}	

		$Y = DATE('Y', strtotime($date));

		$tab4 = $t4s."###".$t4e."###".$Y;

		/*Three*/

		$t3_s = date('Y-m-d', strtotime($date. ' - 1 days'));

		$t3s = date('d', strtotime($t3_s))." ".date('M', strtotime($t3_s));

		$t3_e = date('Y-m-d', strtotime($date. ' - 7 days'));

		$t3e = date('d', strtotime($t3_e))." ".date('M', strtotime($t3_e));

		$Y = DATE('Y', strtotime($t3_e));

		$tab3 = $t3e."###".$t3s."###".$Y; 

		/*Two*/

		$t2_s = date('Y-m-d', strtotime($date. ' - 8 days'));

		$t2s = date('d', strtotime($t2_s))." ".date('M', strtotime($t2_s));

		$t2_e = date('Y-m-d', strtotime($date. ' - 14 days'));

		$t2e = date('d', strtotime($t2_e))." ".date('M', strtotime($t2_e));

		$Y = DATE('Y', strtotime($t2_e));

		$tab2 = $t2e."###".$t2s."###".$Y;

		/*One*/

		$t1_s = date('Y-m-d', strtotime($date. ' - 15 days'));

		$t1s = date('d', strtotime($t1_s))." ".date('M', strtotime($t1_s));

		$t1_e = date('Y-m-d', strtotime($date. ' - 21 days'));

		$t1e = date('d', strtotime($t1_e))." ".date('M', strtotime($t1_e));

		$Y = DATE('Y', strtotime($t1_e));

		$tab1 = $t1e."###".$t1s."###".$Y;

		

		$tab = explode("###", $tab3);

		$sDay = $tab[0];

		$eDay = $tab[1];

		$y = $tab[2];

		

		// $sql = "SELECT * FROM tbl_aqi WHERE project_id ='".$pro_id."' and start_day='".$sDay."' and end_day='".$eDay."' and year='".$y."'";
		$sql = "SELECT * FROM tbl_aqi WHERE project_id ='".$pro_id."' and start_day='".$t4s."' and end_day='".$t4e."' and year='".$y."' order by aqi_id desc limit 1";

		$records = $this->CustomMdl->rawQuery($sql);

		$p_1 = '';

		$p_3 = $p_4 = $p_5 = $p_6 = $p_7 = $p_8 = $p_9 = $p_10 = $p_11 = '';

		

		if(!empty($records)){

			$getno = $wk."_no"; 

			$geted = $wk."_highlight"; 

			$p_1 = $records[0]['wk0_no'];

			$p_11 = $records[0]['wk0_highlight'];

		}
		if($p_1 == ''){
			$p_1 = "&nbsp;";
		}
		

		$p_12 = '';     /*Current Intervention*/

		$sql = "SELECT wk0_intervention FROM tbl_aqi WHERE project_id ='".$pro_id."' order by aqi_id desc limit 1";

		$records = $this->CustomMdl->rawQuery($sql);

		if(!empty($records)){

			$p_12 = $records[0]['wk0_intervention'];

		}

			$permanent=0;
            $contractual=0;
            $bricks_used=0;
            $cement_used=0;
            $steel_used=0;

		$sql = "SELECT menpower as bricks_used , cement_used, steel_used FROM tbl_aqi_history WHERE project_id ='".$pro_id."' order by id desc limit 1";
		$aqi_menpowe_bricks_data = $this->CustomMdl->rawQuery($sql);

		$sql2 = "SELECT onsite, offsite FROM tbl_aqi WHERE project_id ='".$pro_id."' AND start_day ='".$t4s."' AND end_day ='".$t4e."' order by aqi_id desc limit 1";
		$onsite_offsite_menpowe_data = $this->CustomMdl->rawQuery($sql2);

		if(!empty($onsite_offsite_menpowe_data)){
			if($onsite_offsite_menpowe_data[0]['onsite']!=''){
				$permanent=$onsite_offsite_menpowe_data[0]['onsite'];
			}
			if($onsite_offsite_menpowe_data[0]['offsite']!=''){
				$contractual=$onsite_offsite_menpowe_data[0]['offsite'];
			}
		}

		

		if(!empty($aqi_menpowe_bricks_data)){
			
			if($aqi_menpowe_bricks_data[0]['bricks_used']!=''){
				 $bricks_used=$aqi_menpowe_bricks_data[0]['bricks_used'];
			}
			if($aqi_menpowe_bricks_data[0]['cement_used']!=''){
				$cement_used=$aqi_menpowe_bricks_data[0]['cement_used'];
			}
			if($aqi_menpowe_bricks_data[0]['steel_used']!=''){
				$steel_used=$aqi_menpowe_bricks_data[0]['steel_used'];
			}
		}

		

		$d1 = date('Y-m-d');

		$d2 = date('Y-m-d', strtotime('-7 days'));

		$d3 = date('Y-m-d', strtotime('-30 days'));

				

		$p_2 = 0;

		$bestPro = $this->projectPhysicalPerform($pro_id);

		if($bestPro[0]['actualProgress']){

			$p2 = $bestPro[0]['actualProgress'];
			$p_2 = str_replace('.00', '',number_format($p2, 2, '.', ''));
		}

		

		$sql = "SELECT count(project_task_activity_id) as ncount FROM tbl_project_task_activity WHERE project_id ='".$pro_id."' and date(activity_start_date) > '".$d2."' and date(activity_start_date) <= '".$d1."' and activity_delete_status='no'";

		$records = $this->CustomMdl->rawQuery($sql);

		if(!empty($records)){

			$p_4 = $records[0]['ncount'];

		}

		

		/*$p_3*/

		$sql = "SELECT project_task_activity_id, activity_start_date, activity_end_date, activity_progress FROM tbl_project_task_activity WHERE project_id ='".$pro_id."'";

		$records = $this->CustomMdl->rawQuery($sql);

		$actID = 0;

		if(!empty($records)){

			foreach($records as $res){

				$acti = new stdClass();

				$acti->activity_start_date = $res['activity_start_date'];

				$acti->activity_end_date =  $res['activity_end_date'];

				$acti->activity_progress = $res['activity_progress'];

				$recordsC = activitySnapshot($acti);

				$recordsCC = json_decode($recordsC);

				if($recordsCC->status == 'ontime'){

					$sqll = "SELECT project_task_activity_id, activity_start_date, activity_end_date, activity_progress,other_details FROM tbl_project_task_activity_log WHERE project_id ='".$pro_id."' and project_task_activity_id='".$res['project_task_activity_id']."' and created_on > '".$d2."'";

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

								$actID++;

								break;

							}

						}

					}

				}

			}			

		}

		$p_3 = $actID;

		$sql = "SELECT count(tts_task_id) as ncount FROM tbl_tts_task WHERE project_id ='".$pro_id."' and created_on >= '".$d2."' and tts_task_delete_status='no'";

		$records = $this->CustomMdl->rawQuery($sql);

		if(!empty($records)){

			$p_5 = $records[0]['ncount'];

		}

		$sql = "SELECT count(tts_task_id) as ncount FROM tbl_tts_task WHERE project_id ='".$pro_id."' and tts_task_status_id=3 and created_on >= '".$d2."' and tts_task_delete_status='no'";

		$records = $this->CustomMdl->rawQuery($sql);

		if(!empty($records)){

			$p_6 = $records[0]['ncount'];

		}

		$sql = "SELECT count(tts_task_id) as ncount FROM tbl_tts_task WHERE project_id ='".$pro_id."' and tts_task_status_id=2 and tts_task_delete_status='no'";

		$records = $this->CustomMdl->rawQuery($sql);

		if(!empty($records)){

			$p_7 = $records[0]['ncount'];

		}

		$sql = "SELECT count(notification_id) as ncount FROM tbl_notification WHERE project_id ='".$pro_id."' and timeline_status !='void' and date(created_on) >= '".$d2."'";

		$records = $this->CustomMdl->rawQuery($sql);

		if(!empty($records)){

			$p_8 = $records[0]['ncount'];

		}	

		$uid = '';

		$sql = "SELECT user_id FROM tbl_user_project WHERE project_id ='".$pro_id."'";

		$records = $this->CustomMdl->rawQuery($sql);

		if(!empty($records)){

			foreach($records as $res){

				if($uid != ''){

					$uid .= ", ".$res['user_id'];

				}else{

					$uid = $res['user_id'];

				}

			}			

		}	

		$p_13 = array();
		if($uid != ''){
			$sql = "SELECT user_id FROM tbl_user_audit_log WHERE user_id in($uid) and created_on >= '".$d2."' group by user_id";
			$records = $this->CustomMdl->rawQuery($sql);

			if(!empty($records)){

				$i = 0;

				foreach($records as $res){

					$i++;

				}
				$p_9 = $i;
			}

			$sql = "SELECT user_id FROM tbl_user_audit_log WHERE user_id in($uid) and created_on >= '".$d3."' group by user_id";
			
			$records = $this->CustomMdl->rawQuery($sql);
		
			if(!empty($records)){

				$i = 0;

				$yourarray = explode(', ', $uid);

				foreach($records as $res){
					/*
					if(in_array($res['user_id'] ,$yourarray ) )
					{	}*/
					$i++;
				}

				$p_10 = count($yourarray) - $i;

			}
			
			$sql = "SELECT count(user_audit_log_id) as ccount, user_id FROM tbl_user_audit_log WHERE user_id in($uid) group by user_id order by ccount desc";
			
			$records = $this->CustomMdl->rawQuery($sql);

			if(!empty($records)){

				foreach($records as $res){

					$count = $res['ccount'];

					$p_13[$count] = $res['user_id']; 		

				}	

			}	

		}

		krsort($p_13);

		$usr_name1 = $usr_name2 = $usr_name3 = '';
		$usr_1_image = $usr_2_image = $usr_3_image = '';

		$i = 1;

		foreach($p_13 as $key=>$pres){

			$sql = "SELECT user_full_name , user_image FROM tbl_user WHERE user_id ='".$pres."'";
			$records = $this->CustomMdl->rawQuery($sql);

			if(!empty($records)){

				${'usr_name'.$i} = $records[0]['user_full_name'];
				${'usr_'.$i.'_image'} = $records[0]['user_image'];

				$i++;

			}	

		}
		 
		$activity_limit = 20;

		$activity_image_slider = $this->DashboardActivityImageSlider($pro_id, $activity_limit);

        		

		$pdata = '<div class="card">

                	<div class="card-body highlights_info projectSnapshots">

			<div class="row">

				<div class="col-md-6">

						<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">

							<div class="project_icon">

								<div class="avatar-sm">

									<img src="'.base_url("assets/public/images/air-quality.png").'" alt="">

								</div>

							</div>

							<div class="project_name">

								<h5 class="font-size-17 mb-1 mt-2"><a href="#" class="text-dark">Air Quality Index (AQI) at the project site</a></h5>

							</div>

							<div class="dataCount highlight_counts">

								<div class="text-center">

									<a href="#" class="text-dark">'.$p_1.'</a>

								</div>

							</div>

						</div>

					</div>



					<div class="col-md-6">

						<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">

							<div class="project_icon">

								<div class="avatar-sm">

									<img src="'.base_url("assets/public/images/growth.png").'" alt="">

								</div>

							</div>

							<div class="project_name" style="width: 32%;">

								<h5 class="font-size-17 mb-1 mt-2"><a href="#" class="text-dark">Project Progress (in %)</a></h5>

							</div>

							<div class="dataCount highlight_counts">

								<div class="text-center">

									<a href="javascript:void(0)" data-toggle="tooltip" title="Completed" data-placement="bottom" class="text-dark">'.$p_2.'%</a>

								</div>

							</div>

						</div>

					</div>



				<div class="col-md-6 mt-3">

						<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">

							<div class="project_icon">

								<div class="avatar-sm">

									<img src="'.base_url("assets/public/images/chronometer.png").'" alt="">

								</div>

							</div>

							<div class="project_name" style="margin-top:0;width: 76%;">

								<h5 class="font-size-17 mb-1"><a href="#" class="text-dark">No. of activities moved from delayed to ontime in last 7 Days</a></h5>

							</div>

							<div class="dataCount highlight_counts">

								<div class="text-center">

									<a href="#" class="text-dark">'.$p_3.'</a>

								</div>

							</div>

						</div>

					</div>

					<div class="col-md-6 mt-3">

						<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">

							<div class="project_icon">

								<div class="avatar-sm">

									<img src="'.base_url("assets/public/images/checklist.png").'" alt="">

								</div>

							</div>

							<div class="project_name">

								<h5 class="font-size-17 mb-1 mt-2"><a href="#" class="text-dark">No. of new activities started in last 7 Days</a></h5>

							</div>

							<div class="dataCount highlight_counts">

								<div class="text-center">

									<a href="#" class="text-dark">'.$p_4.'</a>

								</div>

							</div>

						</div>

					</div>



				<div class="col-md-6 mt-3" style="">

					<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">

						<div class="project_icon">

							<div class="avatar-sm">

								<img src="'.base_url("assets/public/images/add.png").'" alt="">

								</div>

							</div>

							<div class="project_name">

								<h5 class="font-size-17 mb-1 mt-2"><a href="#" class="text-dark">No. of tickets created in last 7 Days</a></h5>

							</div>

									<div class="dataCount highlight_counts">

										<div class="text-center">

											<a href="#" class="text-dark">'.$p_5.'</a>

										</div>

									</div>

								</div>

							</div>

							<div class="col-md-6 mt-3" style="">

								<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">

									<div class="project_icon">

										<div class="avatar-sm">

											<img src="'.base_url("assets/public/images/test.png").'" alt="">

								</div>

							</div>

							<div class="project_name">

								<h5 class="font-size-17 mb-1 mt-2"><a href="#" class="text-dark">No. of tickets completed in last 7 Days</a></h5>

							</div>

							<div class="dataCount highlight_counts">

								<div class="text-center">

									<a href="#" class="text-dark">'.$p_6.'</a>

								</div>

							</div>

						</div>

					</div>	



					<div class="col-md-6 mt-3">

						<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">

							<div class="project_icon">

								<div class="avatar-sm">

									<img src="'.base_url("assets/public/images/critical-delay.png").'" alt="">

								</div>

							</div>

							<div class="project_name">

								<h5 class="font-size-17 mb-1 mt-2"><a href="#" class="text-dark">No. of open  delayed tickets</a></h5>

							</div>

							<div class="dataCount highlight_counts">

								<div class="text-center">

									<a href="#" class="text-dark">'.$p_7.'</a>

								</div>

							</div>

						</div>

					</div>

					

					<div class="col-md-6 mt-3">

						<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">

							<div class="project_icon">

								<div class="avatar-sm">

									<img src="'.base_url("assets/public/images/task.png").'" alt="">

								</div>

							</div>

							<div class="project_name">

								<h5 class="font-size-17 mb-1 mt-2"><a href="#" class="text-dark">No. of task/activity timeline update request in last 7 Days</a></h5>

							</div>

							<div class="dataCount highlight_counts">

								<div class="text-center">

									<a href="#" class="text-dark">'.$p_8.'</a>

								</div>

							</div>

						</div>

					</div>

					

					<div class="col-md-6 mt-3">

						<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">

							<div class="project_icon">

								<div class="avatar-sm">

									<img src="'.base_url("assets/public/images/hire.png").'" alt="">

								</div>

							</div>

							<div class="project_name">

								<h5 class="font-size-17 mb-1 mt-2"><a href="#" class="text-dark">No. of active users in last 7 Days</a></h5>

							</div>

							<div class="dataCount highlight_counts">

								<div class="text-center">

									<a href="#" class="text-dark">'.$p_9.'</a>

								</div>

							</div>

						</div>

					</div>

					<div class="col-md-6 mt-3">

						<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">

							<div class="project_icon">

								<div class="avatar-sm">

									<img src="'.base_url("assets/public/images/sleepy.png").'" alt="">

								</div>

							</div>

							<div class="project_name" style="margin-top:0;width: 76%;">

								<h5 class="font-size-17 mb-1"><a href="#" class="text-dark">No. of Dormant User (not performed any activity in last 1 month)</a></h5>

							</div>

							<div class="dataCount highlight_counts">

								<div class="text-center">

									<a href="#" class="text-dark">'.$p_10.'</a>

								</div>

							</div>

						</div>

					</div>

					<div class="col-md-6 mt-3">

						<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">

							<div class="project_icon">

								<div class="avatar-sm">

									<img src="'.base_url("assets/public/images/worker.png").'" alt="">

								</div>

							</div>

							<div class="project_name" style="margin-top:0;width:91%;">
							<h5 class="font-size-17 mb-1"><a href="#" class="text-dark" style="float: left;width: 20%;position: relative;top: 12px;">Manpower</a></h5>

							<ul class="list-inline" style="margin-bottom: 0;text-align: right;float: right;position: relative;">
							<li class="list-inline-item" style="border-right: 1px dashed #ccc;padding-right: 0;display: flex;align-items: center;float: left;padding-right: 10px;">
							<h5 class="font-size-17 mb-1"><a href="#" class="text-dark">Onsite</a></h5>
							<div class="dataCount highlight_counts" style="display: inline-block;position: relative;float: none;margin-left: 12px;top: -6px;">

								<div class="text-center">

            

									<a href="#" class="text-dark">'.$permanent.'</a>

								</div>

							</div>
							</li>

							<li class="list-inline-item" style="display: flex;align-items: center;padding-left: 2px;">
							<h5 class="font-size-17 mb-1"><a href="#" class="text-dark">Offsite</a></h5>
							<div class="dataCount highlight_counts" style="display: inline-block;position: relative;float: none;margin-left: 12px;top: -5px;">

								<div class="text-center">

									<a href="#" class="text-dark">'.$contractual.'</a>
            

								</div>

							</div>
							</li>
							</ul>

							</div>

						</div>

					</div>
					<div class="col-md-6 mt-3">

						<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">

							<div class="project_icon">

								<div class="avatar-sm">

									<img src="'.base_url("assets/public/images/cement.png").'" alt="">

								</div>

							</div>

							<div class="project_name" style="margin-top:0;width: 91%;">

								<ul class="list-inline" style="margin-bottom: 0;text-align: center;position: relative;top: 5px;float: right;">
							<li class="list-inline-item" style="border-right: 1px dashed #ccc;padding-right: 12px;display: flex;align-items: center;float: left;">
							<h5 class="font-size-16 mb-1"><a href="#" class="text-dark">Fly Ash used
							<span style="font-size: 11px;display: block;margin-top: 3px;">(in Cubic Meter)</span>
							</a></h5>
							<div class="dataCount highlight_counts" style="display: inline-block;position: relative;float: none;top: -6px;margin-left: 5px;">

								<div class="text-center">

           
									<a href="#" class="text-dark" style="font-size: 16px;">'.$bricks_used.'
									</a>

								</div>

							</div>
							</li>

							<li class="list-inline-item" style="border-right: 1px dashed #ccc;padding-right: 12px;display: flex;align-items: center;float: left;padding-left: 0;">
							<h5 class="font-size-16 mb-1"><a href="#" class="text-dark">Steel Used
							<span style="font-size: 11px;display: block;margin-top: 3px;">(in MT)</span>
							</a></h5>
							<div class="dataCount highlight_counts" style="display: inline-block;position: relative;float: none;top: -6px;margin-left: 5px;">

								<div class="text-center">

									<a href="#" class="text-dark" style="font-size: 16px;">'.$steel_used.'</a> 
            

								</div>

							</div>
							</li>
							<li class="list-inline-item" style="display: flex;align-items: center;">
							<h5 class="font-size-16 mb-1"><a href="#" class="text-dark">Cement Used
							<span style="font-size: 11px;display: block;margin-top: 3px;">(in MT)</span>
							</a></h5>
							<div class="dataCount highlight_counts" style="display: inline-block;position: relative;float: none;top: -6px;margin-left: 5px;">

								<div class="text-center">

									<a href="#" class="text-dark" style="font-size: 16px;">'.$cement_used.'</a>

								</div>

							</div>
							</li>
							</ul>
							</div>

						</div>

					</div>

					<div class="col-md-12 mt-3">

						<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">

							<div class="project_icon">

								<div class="avatar-sm">

									<img src="'.base_url("assets/public/images/winner.png").'" alt="">

								</div>

							</div>

							<div class="row project_name" style="width: 94%;">

							<div class="col-md-2">

								<h5 class="font-size-17 mb-1 mt-2"><a href="#" class="text-dark">Top active users</a></h5>

							</div>

							<div class="col-md-10 text-center">

								<ul class="list-inline mb-0 activeThreeUsers">';

									if($usr_name1 && $usr_name1 != ''){
										if($usr_1_image!=''){
										$pdata .= '<li class="list-inline-item"><img src="'.base_url('uploads/profile/'.$usr_1_image).'" alt="">'.$usr_name1.'</li>';
											}else{
												$pdata .= '<li class="list-inline-item"><img src="'.base_url('assets/public/images/dummy-user.png').'" alt="">'.$usr_name1.'</li>';
											}

									}

									if($usr_name2 && $usr_name2 != ''){
										if($usr_2_image!=''){
										$pdata .= '<li class="list-inline-item"><img src="'.base_url('uploads/profile/'.$usr_2_image).'" alt="">'.$usr_name2.'</li>';
										}else{
													$pdata .= '<li class="list-inline-item"><img src="'.base_url('assets/public/images/dummy-user.png').'" alt="">'.$usr_name2.'</li>';
												}
									}

									if($usr_name3 && $usr_name3 != ''){
										if($usr_3_image!=''){
											$pdata .= '<li class="list-inline-item"><img src="'.base_url('uploads/profile/'.$usr_3_image).'" alt="">'.$usr_name3.'</li>';
											}else{
											$pdata .= '<li class="list-inline-item"><img src="'.base_url('assets/public/images/dummy-user.png').'" alt="">'.$usr_name3.'</li>';
												}
									}

								$pdata .= '</ul>

								</div>

							</div>

							

						</div>

					</div>

					<div class="col-md-6 mt-3">

						<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">

							<div class="project_icon" style="position: relative;top: 20px;margin-right: 10px;">

								<div class="avatar-sm">

									<img src="'.base_url("assets/public/images/word-done.png").'" alt="">

								</div>

							</div>

							<div class="project_name" style="width: 90%;">

								<div class="row form-group mb-0">

									<label class="font-size-17 text-dark col-form-label col-md-12 pt-0">Notable work done in this week</label>

									<div class="col-md-12">

									  <textarea class="form-control" type="text" name="" id=""  style="height: 70px;">'.$p_11.'</textarea>

									</div>

								</div>

							</div>

						</div>

					</div>



					<div class="col-md-6 mt-3">

						<div class="projectDetailsNew" style="border-radius: 6px;display: flow-root;padding: 12px;">

							<div class="project_icon" style="position: relative;top: 20px;margin-right: 10px;">

								<div class="avatar-sm">

									<img src="'.base_url("assets/public/images/innovation.png").'" alt="">

								</div>

							</div>

							<div class="project_name" style="width: 90%;">

								<div class="row form-group mb-0">

									<label class="font-size-17 text-dark col-form-label col-md-12 pt-0">New technology interventions adopted in the project</label>

									<div class="col-md-12">

										<textarea class="form-control" type="text" name="" id="" style="height: 70px;">'.$p_12.'</textarea>

									</div>

								</div>

							</div>

						</div>

					</div>

				</div>';

				$pdata .= $activity_image_slider;



		$pdata .= '</div>

		</div>';	

		echo json_encode(array('res' => $pdata));

	}	

  	
	
	public function index(){

		$data['project'] = $proj = $data['projectPhysicalProgress'] = $this->projectPhysicalProgress();
		
		$p1 = count($proj);

		$pO = $pD = 0;

		$projectNam = array();

		$high_1 = $high_2 = $high_3 = $high_4 = $high_5 = $high_6 = array();

		$best_p = array();



		$d_n = date('d');

		$dname = date('D');

		/*Four*/

		if($dname == 'Mon'){

			$date = DATE('Y-m-d');

			$t4s = $d_n." ".date("M");	

			$t4_e = date('Y-m-d', strtotime('6 days'));

			$t4e = date('d', strtotime($t4_e))." ".date('M', strtotime($t4_e));

		}else if($dname=='Tue'){

			$date = $t4_s = date('Y-m-d', strtotime('-1 days'));

			$t4s = date('d', strtotime($t4_s))." ".date('M', strtotime($t4_s));	

			$t4_e = date('Y-m-d', strtotime('5 days'));

			$t4e = date('d', strtotime($t4_e))." ".date('M', strtotime($t4_e));	

		}else if($dname=='Wed'){

			$date = $t4_s = date('Y-m-d', strtotime('-2 days'));

			$t4s = date('d', strtotime($t4_s))." ".date('M', strtotime($t4_s));	

			$t4_e = date('Y-m-d', strtotime('4 days'));

			$t4e = date('d', strtotime($t4_e))." ".date('M', strtotime($t4_e));	

		}else if($dname=='Thu'){

			$date = $t4_s = date('Y-m-d', strtotime('-3 days'));

			$t4s = date('d', strtotime($t4_s))." ".date('M', strtotime($t4_s));	

			$t4_e = date('Y-m-d', strtotime('3 days'));

			$t4e = date('d', strtotime($t4_e))." ".date('M', strtotime($t4_e));	

		}else if($dname=='Fri'){

			$date = $t4_s = date('Y-m-d', strtotime('-4 days'));

			$t4s = date('d', strtotime($t4_s))." ".date('M', strtotime($t4_s));	

			$t4_e = date('Y-m-d', strtotime('2 days'));

			$t4e = date('d', strtotime($t4_e))." ".date('M', strtotime($t4_e));	

		}else if($dname=='Sat'){

			$date = $t4_s = date('Y-m-d', strtotime('-5 days'));

			$t4s = date('d', strtotime($t4_s))." ".date('M', strtotime($t4_s));	

			$t4_e = date('Y-m-d', strtotime('1 days'));

			$t4e = date('d', strtotime($t4_e))." ".date('M', strtotime($t4_e));	

		}else if($dname=='Sun'){

			$date = $t4_s = date('Y-m-d', strtotime('-6 days'));

			$t4s = date('d', strtotime($t4_s))." ".date('M', strtotime($t4_s));

			$t4e = date('d')." ".date('M');	

		}	

		$Y = DATE('Y', strtotime($date));

		$tab4 = $t4s."###".$t4e."###".$Y;

		/*Three*/

		$t3_s = date('Y-m-d', strtotime($date. ' - 1 days'));

		$t3s = date('d', strtotime($t3_s))." ".date('M', strtotime($t3_s));

		$t3_e = date('Y-m-d', strtotime($date. ' - 7 days'));

		$t3e = date('d', strtotime($t3_e))." ".date('M', strtotime($t3_e));

		$Y = DATE('Y', strtotime($t3_e));

		$tab3 = $t3e."###".$t3s."###".$Y; 

		/*Two*/

		$t2_s = date('Y-m-d', strtotime($date. ' - 8 days'));

		$t2s = date('d', strtotime($t2_s))." ".date('M', strtotime($t2_s));

		$t2_e = date('Y-m-d', strtotime($date. ' - 14 days'));

		$t2e = date('d', strtotime($t2_e))." ".date('M', strtotime($t2_e));

		$Y = DATE('Y', strtotime($t2_e));

		$tab2 = $t2e."###".$t2s."###".$Y;

		/*One*/

		$t1_s = date('Y-m-d', strtotime($date. ' - 15 days'));

		$t1s = date('d', strtotime($t1_s))." ".date('M', strtotime($t1_s));

		$t1_e = date('Y-m-d', strtotime($date. ' - 21 days'));

		$t1e = date('d', strtotime($t1_e))." ".date('M', strtotime($t1_e));

		$Y = DATE('Y', strtotime($t1_e));

		$tab1 = $t1e."###".$t1s."###".$Y;

		

		$tab = explode("###", $tab3);

		$sDay = $tab[0];

		$eDay = $tab[1];

		$y = $tab[2];

		

		$mpower = 0;    /*Last Entered Record*/

		$cAQIbtr = 0;
		$high_3 = array();

		foreach($proj as $pres){

			$pN = $pres['name'];

			

			$sql = "SELECT onsite as permanent,offsite as contractual,menpower FROM tbl_aqi WHERE project_id ='".$pres['p_id']."' order by aqi_id desc limit 1";

			$records = $this->CustomMdl->rawQuery($sql);

			if(!empty($records)){

				$mpower = $mpower + $records[0]['permanent'] + $records[0]['contractual'];

			}

			$sql = "SELECT wk0_no, menpower, DATE_FORMAT(updated_on,'%Y-%m-%d') as cdate FROM tbl_aqi WHERE project_id ='".$pres['p_id']."' and start_day='".$sDay."' and end_day='".$eDay."' and year='".$y."'";

			$records = $this->CustomMdl->rawQuery($sql);
			
			$wkget = 'wk0_no';

			if(!empty($records)){

				$sqlmm = "SELECT aqi FROM tbl_aqi_mandir_marg WHERE start_date='".$sDay."' and end_date='".$eDay."' and year='".$y."' and DATE_FORMAT(created_on, '%Y-%m-%d')='".$records[0]['cdate']."' ";

				$recordsmm = $this->CustomMdl->rawQuery($sqlmm);

				if(!empty($recordsmm)){

					if($records[0][$wkget] != '' && $recordsmm[0]['aqi'] != '' && $records[0][$wkget] < $recordsmm[0]['aqi']){

						$cAQIbtr++;

					}

				}

			}	

 			/*actualProgress|requiredPercentage|diffrenceInProgress|expectedEndDateValue*/

			// $actualProgress = $bestPro[0]['actualProgress'];

			// $requiredPercentage = $bestPro[0]['requiredPercentage'];

			// $diffrenceInProgress = $bestPro[0]['diffrenceInProgress'];

			// $expectedEndDateValue = $bestPro[0]['expectedEndDateValue'];

			// $best_p[$actualProgress] = $pN."###".$requiredPercentage."###".$diffrenceInProgress."###".$expectedEndDateValue;			

			

			if($pres['status']=='delayed'){

				$pD++;

			}else if($pres['status']=='ontime'){

				$pO++;

			}

			

			$projectNam[] = $pres['p_id']."###".$pN;	

			$aT = $aC = 0; $a_C =  $a_d = '';

			$activity = $this->TotalActivityCountAjax($pres['p_id']);
			
			if($activity['total_activity'] && $activity['total_activity'] > 0){

				$aT = $activity['total_activity'];
				$aNS = $activity['notstart'];
				$aR = $aT;
				if(is_array($activity['notstart'])){
					$aR = $aR - count($activity['notstart']);	
				}
				if(count($activity['completed']) && count($activity['completed']) > 0){

					$aC = count($activity['completed']);

					$a_C = round(($aC/$aR)*100);

				}

				if(count($activity['delayed']) && count($activity['delayed']) > 0){

					$ad = count($activity['delayed']);

					$a_d = round(($ad/$aR)*100);
				}

			}

			

			if($a_C){	

				$high_1[$a_C] = $pN."###".$aT."###".$aC;

			}

			if($a_d){	

				$high_4[$a_d] = $pN."###".$aT."###".$ad;

			}

			$d1 = date('Y-m-d');

			$d2 = date('Y-m-d', strtotime('-7 days'));



			$sql = "SELECT count(DISTINCT(project_task_activity_id)) as c1 FROM tbl_project_task_activity WHERE project_id='".$pres['p_id']."' AND project_task_activity_id > 0 and updated_on >= '".$d2."' AND activity_delete_status='no'";

			$recd2 = $this->CustomMdl->rawQuery($sql);

			//print_data($recd2);

			if(isset($recd2[0]) && $recd2[0]['c1'] > 0){
				$aTTemp = (($aR - count($activity['completed']))>0) ? $aR - count($activity['completed']) : 0;
				$a_C = (round(($recd2[0]['c1']/$aTTemp)*100)>100) ? 100 : round(($recd2[0]['c1']/$aTTemp)*100);	

				$high_2[$a_C] = $pN."###".$aT."###".$recd2[0]['c1'];

				$high_6[$a_C] = $pN."###".$aT."###".$recd2[0]['c1'];

			}else{

				$high_6[0] = $pN."###".$aT."###0";

			}

			

			/*

			for($i=1; $i<=5; $i++){

				$img = "activity_image".$i;

				$sql = "SELECT count(activity_image1) as c1 FROM tbl_project_task_activity_log WHERE project_id='".$pres['p_id']."' AND $img !='' and created_on >= '".$d2."'";

				$recd2 = $this->CustomMdl->rawQuery($sql);

				if($recd2[0]['c1'] > 0){

					$a_C = $recd2[0]['c1'];

					$high_3[$a_C] = $pN."###".$aT."###".$recd2[0]['c1'];

				}

			}

			*/

			

			$sql = "SELECT task_activity_image_log_id from tbl_task_activity_image_log WHERE project_id='".$pres['p_id']."' and DATE(created_on) > '".$d2."'";

			$recd2 = $this->CustomMdl->rawQuery($sql);

			$imgcount = count($recd2);


				
			$high_3[$imgcount] = $pN."###".$aT."###".$imgcount;	

			$activity = $this->TotalActivityCountAjaxCritical($pres['p_id']);

			$a_cd = $aT = '';

			if($activity['total_activity'] && $activity['total_activity'] > 0){

				$aT = $activity['total_activity'];
				$aNs = count($activity['notstart']);
				$aR = $aT - $aNs;

				if(count($activity['delayed']) && count($activity['delayed']) > 0){
					$acd = count($activity['delayed']);
					///$a_cd = round(($acd/$aT)*100);
					$a_cd = round(($acd/$aR)*100);
				}
			}

			if($a_cd){	

				$high_5[$a_cd] = $pN."###".$aT."###".$acd."###".$aNs;

			}

		} 

		$data['cAQIbtr'] = $cAQIbtr;

		$data['project_Nam'] = $projectNam;

		krsort($high_1);

		$h1_aname = ' '; $h1_per = 0;

		foreach($high_1 as $key=>$pres){

			$pres = explode("###", $pres);

			$h1_aname = $pres[0];

			//$h1_per = round(($key/$pres[1])*100);

			$h1_per = $key;

			break;	

		}

		krsort($high_2);

		$h2_aname = ' '; $h2_per = 0;

		foreach($high_2 as $key=>$pres){

			$pres = explode("###", $pres);

			$h2_aname = $pres[0];

			$h2_per = $key;

			break;	

		}
		
		krsort($high_3);

		$h3_aname = ' '; $h3_num = 0;

		foreach($high_3 as $key=>$pres){

			$pres = explode("###", $pres);

			$h3_aname = $pres[0];

			$h3_num = $key;

			break;	

		}

		krsort($high_4);

		$h4_aname = ' '; $h4_per = 0;

		foreach($high_4 as $key=>$pres){

			$pres = explode("###", $pres);

			$h4_aname = $pres[0];

			$h4_per = $key;

			break;	

		}

		krsort($high_5);

		$h5_aname = 'NA'; $h5_per = 0;
		$h5_num = 0;
		foreach($high_5 as $key=>$pres){

			$pres = explode("###", $pres);

			$h5_aname = $pres[0];

			$h5_per = $key;
			$h5_num = $pres[2];
			break;	

		}

		ksort($high_6);

		$h6_aname = ' '; $h6_num = 0;

		foreach($high_6 as $key=>$pres){

			$pres = explode("###", $pres);

			$h6_aname = $pres[0];

			$h6_per = $key;

			break;	

		}		

		

		$data['projects'] = $p1."###".$pO."###".$pD."###".$h1_aname."###".$h1_per."###".$h2_aname."###".$h2_per."###".$h3_aname."###".$h3_num."###".$h4_aname."###".$h4_per."###".$h5_aname."###".$h5_per."###".$h6_aname."###".$h6_per."###".$h5_num;

		$data['mpower'] = $mpower;

		$bestPro = $this->projectPhysicalPerform();

		
		
		## BEST PERFORMING PROJECT

		$projectsWithMarks = [];

		foreach ($bestPro as $key => $project) {

		  //  if(!isset($project->weightageProgress) || !isset($project->requiredPercentage))

		  //      print_data($project);

		  ## COMPONANT 1 ACTUAL PROGRESS VS REQUIRED PROGRESS (MAX 60 MARKS)

			$diffrenceInProgress = $project['weightageProgress'] - $project['requiredPercentage'];

			if($diffrenceInProgress>=0){

				$project['marks'] = 60;

			}else if($diffrenceInProgress>(-5) && $diffrenceInProgress<0){

			    //echo $diffrenceInProgress."<br/>";

				$project['marks'] = 50;

			}else if($diffrenceInProgress<(-5) && $diffrenceInProgress>(-10)){

				$project['marks'] = 40;

			}else if($diffrenceInProgress<(-10)){

				$project['marks'] = 0;

			}

			

		 ## COMPONANT 1 ACTUAL PROGRESS VS REQUIRED PROGRESS

		 

		 ## COMPONANT 2 ON GOING ACTIVITIES % WHICH ARE UPDATED IN LAST 7 DAYS (MAX 10 MARKS)

		 

		 $dateBack7Days = date('Y-m-d', strtotime('-7 days'));



		$sql = "SELECT COUNT(DISTINCT(project_task_activity_id)) as TotalUpdated FROM tbl_project_task_activity_log WHERE change_attributes IN (5) AND DATE(created_on) > '".$dateBack7Days."' AND project_id='".$project['p_id']."'";

		 $records = $this->CustomMdl->rawQuery($sql);

		 if(!empty($records)){

		     $TotalUpdated = $records[0]['TotalUpdated'];

		 }else{

		     $TotalUpdated = 0;

		 }


		$sql = "SELECT COUNT(DISTINCT(project_task_activity_id)) as TotalUpdated FROM tbl_project_task_activity_log WHERE DATE(created_on) > '".$dateBack7Days."' AND activity_progress='100' AND project_id='".$project['p_id']."'";

		 $records = $this->CustomMdl->rawQuery($sql);

		 if(!empty($records)){

		     $TotalUpdatedTo100 = $records[0]['TotalUpdated'];

		 }else{

		     $TotalUpdatedTo100 = 0;

		 }


		 //echo  $TotalUpdated;exit;

		

		$sql = "SELECT COUNT(project_task_activity_id) as TotalOngoing FROM tbl_project_task_activity WHERE ((activity_start_date<='".date('Y-m-d')."' AND activity_progress<100) AND activity_delete_status = 'no' and project_id=1) or ((activity_progress>0 AND activity_progress<100 AND activity_start_date>='".date('Y-m-d')."') AND project_id='".$project['p_id']."' AND activity_delete_status = 'no' and project_id='".$project['p_id']."')";

		 $records = $this->CustomMdl->rawQuery($sql);

		 

		 if(!empty($records)){

		     $TotalOngoing = $records[0]['TotalOngoing'] + $TotalUpdatedTo100;

		 }else{

		     $TotalOngoing = 0;

		 }

		 

		$precentageUpdated = ($TotalOngoing) ? $TotalUpdated/$TotalOngoing * 100 : 0;

		 $marks = 0;

		 if($precentageUpdated<10){

		     $marks = 1;

		 }else if($precentageUpdated>10 && $precentageUpdated<20){

		     $marks = 2;

		 }else if($precentageUpdated>20 && $precentageUpdated<30){

		     $marks = 3;

		 }

		 else if($precentageUpdated>30 && $precentageUpdated<40){

		     $marks = 4;

		 }

		 else if($precentageUpdated>40 && $precentageUpdated<50){

		     $marks = 5;

		 }

		 else if($precentageUpdated>50 && $precentageUpdated<60){

		     $marks = 6;

		 }else if($precentageUpdated>60 && $precentageUpdated<70){

		     $marks = 7;

		 }else if($precentageUpdated>70 && $precentageUpdated<80){

		     $marks = 8;

		 }else if($precentageUpdated>80 && $precentageUpdated<90){

		     $marks = 9;

		 }else if($precentageUpdated>90){

		     $marks = 10;

		 }

		 $project['marks'] = round($project['marks'] + $marks);

		 $project['totalOnGoingupdatedPercentage'] = $precentageUpdated;

		 

		 ## COMPONANT 2 ON GOING ACTIVITIES % WHIH ARE UPDATED IN LAST 7 DAYS

		 

		 ## COMPONANT 3 Request for change of date at task or activity level in  last one week(MAX 10 marks)

        $dateBack7Days = date('Y-m-d', strtotime('-7 days'));

        $sql = "SELECT COUNT(timeline_approval_id) as totalRequestedForUpdate FROM tbl_timeline_approval WHERE DATE(created_on) > '".$dateBack7Days."' AND project_id='".$project['p_id']."'";

		 $totalRequestedForUpdate = $this->CustomMdl->rawQuery($sql);

		 if(!empty($totalRequestedForUpdate)){

		     $project['marks'] = $project['marks'];

		     $totalRequestedForUpdate = $totalRequestedForUpdate[0]['totalRequestedForUpdate'];

		 }else{

		     $totalRequestedForUpdate = 0;

		     $project['marks'] = $project['marks'] + 10;

		 }

		 $project['requestedForChange'] = $totalRequestedForUpdate;

		 ## COMPONANT 3 Request for change of date at task or activity level in  last one week(MAX 10 marks)

		 

		 ## COMPONANT 4 Photo Updation in last one week 10 MARKS

		 

		 $dateBack7Days = date('Y-m-d', strtotime('-7 days'));

         $TotalUpdated = 0;

		 //$sql = "SELECT DISTINCT(project_task_activity_id),change_attributes FROM tbl_task_activity_image_log WHERE project_id='".$project['p_id']."' and DATE(created_on) > '".$dateBack7Days."'";
		 $sql = "SELECT task_activity_image_log_id from tbl_task_activity_image_log WHERE project_id='".$project['p_id']."' and DATE(created_on) > '".$dateBack7Days."'";

		 $recd2 = $this->CustomMdl->rawQuery($sql);
		 
		 $imgcount = count($recd2);


		 if($imgcount){

		     $TotalUpdated = $imgcount;

		     if($TotalUpdated<=9){

		         $project['marks'] = $project['marks'];

		     }else if($TotalUpdated>=10 && $TotalUpdated<=19){

		         $project['marks'] = $project['marks'] + 5;

		     }else if($TotalUpdated>19){

		         $project['marks'] = $project['marks'] + 10;

		     }

		 }else{

		     $project['marks'] = $project['marks'];
			 $TotalUpdated = 0;

		 }

		 $project['totalPhotoUpdated'] = $TotalUpdated;

		 ## COMPONANT 4 Photo Updation in last one week 10 MARKS

		 

		 ## COMPONANT 5 Number of delayed ticket (MAX 10 MARKS)

		 $totalDelayedTicket = $this->CommonMdl->fetchNumRows('tbl_tts_task', ['tts_task_status_id' => 2, 'project_id' => $project['p_id'], 'tts_task_delete_status'=>'no']);

		 if(!$totalDelayedTicket){

		     $project['marks'] = $project['marks'] + 10;

		 }else if($totalDelayedTicket>0 && $totalDelayedTicket<=5){

		     $project['marks'] = $project['marks'] + 5;

		 }

		 $project['totalDelayedTickect'] = $totalDelayedTicket;

		 ## COMPONANT 5 Number of delayed ticket (MAX 10 MARKS)

		    //echo $project['marks']."<br/>";

			$project['diffrenceInProgressInMinus'] = $diffrenceInProgress; 

			array_push($projectsWithMarks, $project);

		}

		$maxScore = 0;

		$maxScoreKey = 0;
		
		$project_rank = array();  ///

		foreach($projectsWithMarks as $key => $project){
			$mrk 	= $project['marks']; ///
			$pname 	= $project['name'];  ///
			$project_rank[$pname] = $mrk; ///
			
		    if($maxScore<$project['marks']){

		        $maxScore = $project['marks'];

		        $maxScoreKey = $key;
			}
		}
		
		$data['bestPerformingProject'] = $projectsWithMarks[$maxScoreKey];
		//print_data($data['bestPerformingProject']);
		## BEST PERFORMING PROJECT

		$keyval = $data['bestPerformingProject']['name']; ///
		arsort($project_rank); 			///
		unset($project_rank[$keyval]); 	///
		$rVal = 1;	$sval = 101;		///
		$rdata = '';					///
		///
		foreach($project_rank as $key => $val){
			if($val < $sval){
				$rVal++;
				$sval = $val;
			}else{
				$sval = $val;
			}
			if($rdata != ''){
				$rdata .= "<br/>Rank $rVal :  $key, Score : $val";
			}else{
				$rdata = "Rank $rVal : $key, Score : $val";
			}	
		}		
		$data['allrankingExcptTop'] = $rdata;
		///
		$this->load->view('dashboard/SearchView', $data);



	}

	

	public function activitygallery(){

		$current_date = date('Y-m-d');



		if(isset($_POST['q'])){



			if($_POST['project_id'] == 0){



				$data['activities_images'] = $this->CommonMdl->getLastUpdateImgtwoactivity(0,1000);



				$data['activity_total_count'] =  count($this->CommonMdl->getLastUpdateImgtwoactivity(0,1000));



				$data['all_activity_image'] = true;
			}else{

				$data['activities_images'] =  $this->CommonMdl->getLastUpdateImg($_POST['project_id'],'no', $_POST['date_month'], $_POST['date_year']);

				$data['activity_total_count'] =  count($this->CommonMdl->getLastUpdateImg($_POST['project_id'],'no', $_POST['date_month'], $_POST['date_year']));

				$data['all_activity_image'] = false;

			}

			$offset = $_POST['offset'];

			$data['activities_images1'] = 	$data['activities_images'];

			$data['activities_images'] = array_splice($data['activities_images'],$offset,30);



		// Check more activities exists or not

			$data['load_more'] = false;

			$offset =  $offset + 30;

			$data1 = array_splice($data['activities_images1'],$offset ,30);

			if(count($data1) == 0){

				$data['load_more'] =  true;

			}







			foreach ($data['activities_images'] as $key => $value) {



				$activity = $this->CommonMdl->getRow('tbl_project_task_activity','activity_title',array('project_task_activity_id'=>$value['project_task_activity_id']));

				$data['activities_images'][$key]['activity_title'] = $activity->activity_title;



				$parent_task_id = $this->CustomMdl->rootParentTaskIdEcho($value['project_task_id']);



				$task = $this->CommonMdl->getRow('tbl_project_task','task_title',array('project_task_id'=>$parent_task_id));



				$data['activities_images'][$key]['task_title'] = $task->task_title;



				// GET PROJECT NAME

				$project = $this->CommonMdl->getRow('tbl_project','project_title',array('project_id'=>$value['project_id']));

				$data['activities_images'][$key]['project_title'] = $project->project_title;

				// GET PROJECT NAME





							// GET DELAYED DATE & EXPECTED DATE DATA

								$maxDelayedBy = 0;

						$activity = $this->CommonMdl->getRow('tbl_project_task_activity', '*', ['project_task_activity_id' => $value['project_task_activity_id']]);

						// if(empty($activity)){

						// 	print_data($activity_image['activities_images']);

						// }



						$daysToCompleteActivity = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);



			// $weightageActivity = ($daysToCompleteActivity/$total_activites_days);

			// $weightageActivityProgress = $activity->activity_progress * $weightageActivity;

			// $totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;



			## CALCULATION OF REQUIRED %

						$activity->daysDiffWithEndDate = $daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);

						$activity->daysDiffWithCurrentDate = $daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, date('Y-m-d'));

						$percentageRequiredInOneDay = 0;

						if($daysDiffWithEndDate){

							$percentageRequiredInOneDay = 100/$daysDiffWithEndDate;

						}

						$activity->percentageRequiredInOneDay = $percentageRequiredInOneDay;

						$requiredPercentage = (round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2)>100) ? 100 : round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2);



						$requiredPercentage = ($requiredPercentage<0) ? 0 : $requiredPercentage;

						$activity->requiredPercentage = $requiredPercentage;



						$diffrenceInProgress = round(($requiredPercentage - $activity->activity_progress), 2);

						$daysDelayedOrBefore = 0;

						if($percentageRequiredInOneDay){

							$daysDelayedOrBefore = ceil($diffrenceInProgress/$percentageRequiredInOneDay);

						}

						$taskDelayedBy = 0;

						## CALCULATION OF REQUIRED %

						if($daysDelayedOrBefore>0){

							$delayedByLabel = "Delayed by :";

							$taskDelayedBy = $daysDelayedOrBefore;

							$unit = " days";

							$maxDelayedBy = 0;

							if(strtotime($activity->activity_end_date)<strtotime(date('Y-m-d'))){

								if($maxDelayedBy<strtotime(date('Y-m-d'). ' + '.$taskDelayedBy.' days')){

									$maxDelayedBy = strtotime(date('Y-m-d'). ' + '.$taskDelayedBy.' days');

								}

							}else{

								if($maxDelayedBy<strtotime($activity->activity_end_date. ' + '.$taskDelayedBy.' days')){

									$maxDelayedBy = strtotime($activity->activity_end_date. ' + '.$taskDelayedBy.' days');

								}

							}

							$activity->expectedEndDateLabel = "<br/>Expected End date: ";

							$activity->expectedEndDate = Date('M j, Y',$maxDelayedBy);

						}else{

							$delayedByLabel = "Ahead by :";

							$taskDelayedBy = $daysDelayedOrBefore * (-1);

							$unit = " days";

							$activity->expectedEndDateLabel = "<br/>Expected End date: ";

							$activity->expectedEndDate = Date('M j, Y',strtotime($activity->activity_end_date. ' - '.$taskDelayedBy.' days'));

						}

						

						if($activity->activity_progress==100){

							$delayedByLabel = "Completed On :";

							$taskDelayedBy = date('M j,Y', strtotime($activity->activity_completed_on));

							$unit = "";

							$activity->expectedEndDate = "";

							$activity->expectedEndDateLabel = "";

						}





			// $totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + ($activity->requiredPercentage * $weightageActivity);

						$activity->delayedByLabel = $delayedByLabel;

						$activity->taskDelayedBy = $taskDelayedBy;

						if($taskDelayedBy && $activity->activity_progress!=100 && $diffrenceInProgress>0){

							$activity->status = "delayed";

							$activity->color = getStatusColor("delayed");

				// array_push($activityData['delayed'], $activity);

						}else if($activity->activity_progress==100){

							$activity->status = "completed";

							$activity->color = getStatusColor("completed");

				// array_push($activityData['completed'], $activity);

						}else if($activity->activity_progress<100 && (strtotime($activity->activity_end_date) < strtotime($current_date))){

							$activity->status = "delayed";

							$activity->color = getStatusColor("delayed");

				// array_push($activityData['delayed'], $activity);

						}else if($activity->activity_progress==0 && (strtotime($activity->activity_start_date) > strtotime($current_date))){

							$activity->status = "notstart";

							$delayedByLabel = "";

							$taskDelayedBy = "";

							$unit = "";

							$activity->color = getStatusColor("notstart");

				// array_push($activityData['notstart'], $activity);

						}else if($activity->activity_progress<100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))){

							$activity->status = "ontime";

							$activity->color = getStatusColor("ontime");

				// array_push($activityData['ontime'], $activity);

						}

						$activity->taskDelayedBy = $activity->taskDelayedBy.' '.$unit;

						$data['activities_images'][$key]['dataStatus'] = (array)$activity;





	// GET DELAYED DATE & EXPECTED DATE DATA





				// GET ALL PARENT TASK NAME 

				$_SESSION['task_titles'] = array();



				$parents = $this->CustomMdl->allParentNames($value['project_task_id']);

				$parentNames = "";

				$parents = array_reverse($parents);

				foreach ($parents as $key2 => $value11) {

					$connector = " -> ";

					$parentNames = ($parentNames!="") ? $parentNames.$connector.$value11 : $value11;

				}

				$data['activities_images'][$key]['all_parent_tasks_title'] = $parentNames;

				// GET ALL PARENT TASK NAME 





			}





		

		// print_data($data['activities_images']);







			$data['finalHTML'] = [];

			$data['finalData'] = [];

			if(is_array($data['activities_images'])){ 

				foreach ($data['activities_images'] as $key => $value) { 

					$project_name = ($data['all_activity_image'])?"Project: ".$value['project_title']."<br>":'';

					$currentElementData = [];

					$currentElementData['href'] = base_url(ACTIVITY_IMAGE.'/'.$value['image']);

					$currentElementData['lightbox'] = 'gallery'.$value['updated_month'].$value['updated_year'];

				// $currentElementData['lightbox'] = $value['activity_title'];

					$currentElementData['content'] = $value['activity_title'];

					$currentElementData['title'] = $project_name.'Task: '.$value['all_parent_tasks_title']."<br>Activity: ".$value['activity_title']."<br>Activity Progress: ".$value['dataStatus']['activity_progress']."%<br>".$value['dataStatus']['delayedByLabel'].' '.$value['dataStatus']['taskDelayedBy'].' '.$value['dataStatus']['expectedEndDateLabel'].$value['dataStatus']['expectedEndDate']."<br>Uploaded on: ".date('M j,Y', strtotime($value['created_on']));

					$currentElementData['src'] =  base_url(ACTIVITY_IMAGE.'/'.$value['image']);

					array_push($data['finalData'], $currentElementData);

				}

			}

			echo json_encode($data);

   		//return $this->output->set_content_type('application/json')->set_output(json_encode($data));





		}else{







			$project_id = decrypt($this->uri->segment(3));





			if($project_id == 0){



				$data['activities_images'] = $this->CommonMdl->getLastUpdateImgtwoactivity(0,1000);

				$data['all_activity_image'] = true;

				$data['activity_total_count'] =  count($data['activities_images']);



			}

			else{



				$data['activities_images'] = $this->CommonMdl->getLastUpdateImg($project_id,1000);

				$data['all_activity_image'] = false;

				$data['activity_total_count'] =  count($data['activities_images']);



			}



			$data['project_id'] = $project_id;



		// STORE UNIQUE DATE



			$dates = array();

			foreach ($data['activities_images'] as $key1 => $activity) { 

				$dates[] = date('d-m-Y', strtotime($activity['created_on']));

			}



			$dates = array_unique($dates);

			$new = 	 array();

			$new3 = array();



		// STORE ACTIVITY IMAGES BASED ON MONTH & YEAR

			foreach ($dates as $key1 => $single_date) {



				foreach ($data['activities_images'] as $key2 => $activity_image) {

					//print_data($activity_image);



					$date_part = explode("-",$single_date);

					if($date_part[1] == $activity_image['updated_month'] && $date_part[2] == $activity_image['updated_year']){

		// if(strtotime($single_date) == strtotime(date('d-m-Y', strtotime($activity_image['created_on'])))){



		// GET TOTAL ACTIVITY IMAGES COUNT

						$data['activities_images'][$key2]['activity_total_count'] = count($this->CommonMdl->getLastUpdateImg($project_id,'no',$activity_image['updated_month'],$activity_image['updated_year']));



		// GET ACTIVITY NAME

						$activity = $this->CommonMdl->getRow('tbl_project_task_activity','activity_title',array('project_task_activity_id'=>$activity_image['project_task_activity_id']));



						$data['activities_images'][$key2]['activity_title'] = $activity->activity_title;

		// GET ACTIVITY NAME





			// GET DELAYED DATE & EXPECTED DATE DATA

							$maxDelayedBy = 0;

						$activity = $this->CommonMdl->getRow('tbl_project_task_activity', '*', ['project_task_activity_id' => $activity_image['project_task_activity_id']]);

						// if(empty($activity)){

						// 	print_data($activity_image['activities_images']);

						// }



					$daysToCompleteActivity = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);



			// $weightageActivity = ($daysToCompleteActivity/$total_activites_days);

			// $weightageActivityProgress = $activity->activity_progress * $weightageActivity;

			// $totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;



			## CALCULATION OF REQUIRED %

						$activity->daysDiffWithEndDate = $daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);

						$activity->daysDiffWithCurrentDate = $daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, date('Y-m-d'));

						$percentageRequiredInOneDay = 0;

						if($daysDiffWithEndDate){

							$percentageRequiredInOneDay = 100/$daysDiffWithEndDate;

						}

						$activity->percentageRequiredInOneDay = $percentageRequiredInOneDay;

						$requiredPercentage = (round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2)>100) ? 100 : round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2);



						$requiredPercentage = ($requiredPercentage<0) ? 0 : $requiredPercentage;

						$activity->requiredPercentage = $requiredPercentage;



						$diffrenceInProgress = round(($requiredPercentage - $activity->activity_progress), 2);

						$daysDelayedOrBefore = 0;

						if($percentageRequiredInOneDay){

							$daysDelayedOrBefore = ceil($diffrenceInProgress/$percentageRequiredInOneDay);

						}

						$taskDelayedBy = 0;

			## CALCULATION OF REQUIRED %

						if($daysDelayedOrBefore>0){

							$delayedByLabel = "Delayed by :";

							$taskDelayedBy = $daysDelayedOrBefore;

							$unit = " days";

							$maxDelayedBy = 0;

							if(strtotime($activity->activity_end_date)<strtotime(date('Y-m-d'))){

								if($maxDelayedBy<strtotime(date('Y-m-d'). ' + '.$taskDelayedBy.' days')){

									$maxDelayedBy = strtotime(date('Y-m-d'). ' + '.$taskDelayedBy.' days');

								}

							}else{

								if($maxDelayedBy<strtotime($activity->activity_end_date. ' + '.$taskDelayedBy.' days')){

									$maxDelayedBy = strtotime($activity->activity_end_date. ' + '.$taskDelayedBy.' days');

								}

							}

							$activity->expectedEndDateLabel = "<br/>Expected End date: ";

							$activity->expectedEndDate = Date('M j, Y',$maxDelayedBy);

						}else{

							$delayedByLabel = "Ahead by :";

							$taskDelayedBy = $daysDelayedOrBefore * (-1);

							$unit = " days";

							$activity->expectedEndDateLabel = "<br/>Expected End date: ";

							$activity->expectedEndDate = Date('M j, Y',strtotime($activity->activity_end_date. ' - '.$taskDelayedBy.' days'));

						}

						

						if($activity->activity_progress==100){

							$delayedByLabel = "Completed On :";

							$taskDelayedBy = date('M j,Y', strtotime($activity->activity_completed_on));

							$unit = "";

							$activity->expectedEndDate = "";

							$activity->expectedEndDateLabel = "";

						}





			// $totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + ($activity->requiredPercentage * $weightageActivity);

						$activity->delayedByLabel = $delayedByLabel;

						$activity->taskDelayedBy = $taskDelayedBy;

						if($taskDelayedBy && $activity->activity_progress!=100 && $diffrenceInProgress>0){

							$activity->status = "delayed";

							$activity->color = getStatusColor("delayed");

				// array_push($activityData['delayed'], $activity);

						}else if($activity->activity_progress==100){

							$activity->status = "completed";

							$activity->color = getStatusColor("completed");

				// array_push($activityData['completed'], $activity);

						}else if($activity->activity_progress<100 && (strtotime($activity->activity_end_date) < strtotime($current_date))){

							$activity->status = "delayed";

							$activity->color = getStatusColor("delayed");

				// array_push($activityData['delayed'], $activity);

						}else if($activity->activity_progress==0 && (strtotime($activity->activity_start_date) > strtotime($current_date))){

							$activity->status = "notstart";

							$delayedByLabel = "";

							$taskDelayedBy = "";

							$unit = "";

							$activity->color = getStatusColor("notstart");

				// array_push($activityData['notstart'], $activity);

						}else if($activity->activity_progress<100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))){

							$activity->status = "ontime";

							$activity->color = getStatusColor("ontime");

				// array_push($activityData['ontime'], $activity);

						}



						$activity->taskDelayedBy = $activity->taskDelayedBy.' '.$unit;

						$data['activities_images'][$key2]['dataStatus'] = (array)$activity;





	// GET DELAYED DATE & EXPECTED DATE DATA









		// GET ALL PARENT TASK NAME 

						$_SESSION['task_titles'] = array();



						$parents = $this->CustomMdl->allParentNames($activity_image['project_task_id']);

						$parentNames = "";

						$parents = array_reverse($parents);

						foreach ($parents as $key3 => $value) {

							$connector = " -> ";

							$parentNames = ($parentNames!="") ? $parentNames.$connector.$value : $value;

						}



						$data['activities_images'][$key2]['all_parent_tasks_title'] = $parentNames;

	// GET ALL PARENT TASK NAME 





		// GET PROJECT NAME

						$project = $this->CommonMdl->getRow('tbl_project','project_title',array('project_id'=>$activity_image['project_id']));

						$data['activities_images'][$key2]['project_title'] = $project->project_title;

		// GET PROJECT NAME





						// GET TASK NAME

						$parent_task_id = $this->CustomMdl->rootParentTaskIdEcho($activity_image['project_task_id']);



						$task = $this->CommonMdl->getRow('tbl_project_task','task_title',array('project_task_id'=>$parent_task_id));



						$data['activities_images'][$key2]['task_title'] = $task->task_title;





						$new[] = $data['activities_images'][$key2];

					}



				}

				$new3[date('M, Y', strtotime($single_date))] = $new;

				$new = array();

			}



			$data['activities_images'] = $new3;



			// print_data($data['activities_images']);

			$this->load->view('ActivityGalleryView',$data);



		}

	}

	public function DashboardActivityImageSlider($project_id,$activity_limit){
		$current_date = date('Y-m-d');
		if($project_id == 0){

			$data['activities_images'] = $this->CommonMdl->getLastUpdateImgtwoactivity($project_id,$activity_limit);

			$data['all_activity_image'] = true;

		}else{

			$data['all_activity_image'] = false;

			$data['activities_images'] = $this->CommonMdl->getLastUpdateImg($project_id,$activity_limit);



		}





		foreach ($data['activities_images'] as $key1 => $value) {



			$activity = $this->CommonMdl->getRow('tbl_project_task_activity','activity_title',array('project_task_activity_id'=>$value['project_task_activity_id']));

			$data['activities_images'][$key1]['activity_title'] = $activity->activity_title;



		// GET TASK NAME

			$parent_task_id = $this->CustomMdl->rootParentTaskIdEcho($value['project_task_id']);



			$task = $this->CommonMdl->getRow('tbl_project_task','task_title',array('project_task_id'=>$parent_task_id));



			$data['activities_images'][$key1]['task_title'] = $task->task_title;

		// GET TASK NAME



		// GET PROJECT NAME

			$project = $this->CommonMdl->getRow('tbl_project','project_title',array('project_id'=>$value['project_id']));

			$data['activities_images'][$key1]['project_title'] = $project->project_title;

		// GET PROJECT NAME





		// GET ALL PARENT TASK NAME 

		$_SESSION['task_titles'] = array();

		$parents = $this->CustomMdl->allParentNames($value['project_task_id']);

		$parentNames = "";

		$parents = array_reverse($parents);

		foreach ($parents as $key2 => $value) {

			$connector = " -> ";

			$parentNames = ($parentNames!="") ? $parentNames.$connector.$value : $value;

		}

		$data['activities_images'][$key1]['all_parent_tasks_title'] = $parentNames;

		// GET ALL PARENT TASK NAME 





		// GET DELAYED DATE & EXPECTED DATE DATA

		$maxDelayedBy = 0;

			$activity = $this->CommonMdl->getRow('tbl_project_task_activity', '*', ['project_task_activity_id' => $data['activities_images'][$key1]['project_task_activity_id']]);

					$daysToCompleteActivity = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);



			// $weightageActivity = ($daysToCompleteActivity/$total_activites_days);

			// $weightageActivityProgress = $activity->activity_progress * $weightageActivity;

			// $totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;



			## CALCULATION OF REQUIRED %

						$activity->daysDiffWithEndDate = $daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);

						$activity->daysDiffWithCurrentDate = $daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, date('Y-m-d'));

						$percentageRequiredInOneDay = 0;

						if($daysDiffWithEndDate){

							$percentageRequiredInOneDay = 100/$daysDiffWithEndDate;

						}

						$activity->percentageRequiredInOneDay = $percentageRequiredInOneDay;

						$requiredPercentage = (round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2)>100) ? 100 : round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2);



						$requiredPercentage = ($requiredPercentage<0) ? 0 : $requiredPercentage;

						$activity->requiredPercentage = $requiredPercentage;



						$diffrenceInProgress = round(($requiredPercentage - $activity->activity_progress), 2);

						$daysDelayedOrBefore = 0;

						if($percentageRequiredInOneDay){

							$daysDelayedOrBefore = ceil($diffrenceInProgress/$percentageRequiredInOneDay);

						}

						$taskDelayedBy = 0;

			## CALCULATION OF REQUIRED %

						if($daysDelayedOrBefore>0){

							$delayedByLabel = "Delayed by :";

							$taskDelayedBy = $daysDelayedOrBefore;

							$unit = " days";

							$maxDelayedBy = 0;

							if(strtotime($activity->activity_end_date)<strtotime(date('Y-m-d'))){

								if($maxDelayedBy<strtotime(date('Y-m-d'). ' + '.$taskDelayedBy.' days')){

									$maxDelayedBy = strtotime(date('Y-m-d'). ' + '.$taskDelayedBy.' days');

								}

							}else{

								if($maxDelayedBy<strtotime($activity->activity_end_date. ' + '.$taskDelayedBy.' days')){

									$maxDelayedBy = strtotime($activity->activity_end_date. ' + '.$taskDelayedBy.' days');

								}

							}

							$activity->expectedEndDateLabel = "<br/>Expected End date: ";

							$activity->expectedEndDate = Date('M j, Y',$maxDelayedBy);

						}else{

							$delayedByLabel = "Ahead by :";

							$taskDelayedBy = $daysDelayedOrBefore * (-1);

							$unit = " days";

							$activity->expectedEndDateLabel = "<br/>Expected End date: ";

							$activity->expectedEndDate = Date('M j, Y',strtotime($activity->activity_end_date. ' - '.$taskDelayedBy.' days'));

						}

						

						if($activity->activity_progress==100){

							$delayedByLabel = "Completed On :";

							$taskDelayedBy = date('M j,Y', strtotime($activity->activity_completed_on));

							$unit = "";

							$activity->expectedEndDate = "";

							$activity->expectedEndDateLabel = "";

						}





			// $totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + ($activity->requiredPercentage * $weightageActivity);

						$activity->delayedByLabel = $delayedByLabel;

						$activity->taskDelayedBy = $taskDelayedBy;

						if($taskDelayedBy && $activity->activity_progress!=100 && $diffrenceInProgress>0){

							$activity->status = "delayed";

							$activity->color = getStatusColor("delayed");

				// array_push($activityData['delayed'], $activity);

						}else if($activity->activity_progress==100){

							$activity->status = "completed";

							$activity->color = getStatusColor("completed");

				// array_push($activityData['completed'], $activity);

						}else if($activity->activity_progress<100 && (strtotime($activity->activity_end_date) < strtotime($current_date))){

							$activity->status = "delayed";

							$activity->color = getStatusColor("delayed");

				// array_push($activityData['delayed'], $activity);

						}else if($activity->activity_progress==0 && (strtotime($activity->activity_start_date) > strtotime($current_date))){

							$activity->status = "notstart";

							$delayedByLabel = "";

							$taskDelayedBy = "";

							$unit = "";

							$activity->color = getStatusColor("notstart");

				// array_push($activityData['notstart'], $activity);

						}else if($activity->activity_progress<100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))){

							$activity->status = "ontime";

							$activity->color = getStatusColor("ontime");

				// array_push($activityData['ontime'], $activity);

						}

			$activity->taskDelayedBy = $activity->taskDelayedBy.' '.$unit;

			$data['activities_images'][$key1]['dataStatus'] = (array)$activity;

			// GET DELAYED DATE & EXPECTED DATE DATA

		}

				## aqi images data start here
				$data['aqi_images'] = $this->CommonMdl->getLastUpdateAqiImg($project_id);
				## aqi images data ends here


		

		// print_data($data['activities_images']);

		return $html['_html'] = $this->load->view('dashboard/ajax/DashboardActivityImageSliderAjax',$data,true);
	}

	

	

   public function SingleProjecteportingAjaxReq(){

		$data=array();

		$project_id = trim($this->input->post('project_id'));

		unset($_SESSION['SEP_CASE']);

		if($project_id!=''){

			$_SESSION['filter_project_id'] = $project_id;

			## PHYSICAL PROGRESS

			$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*',["project_task_parent_id" => 0, "project_id" => $project_id, "task_delete_status" => "no"]);	

			// echo "<pre>";

			// print_r($data['totalTask']);exit;

			$not_startedTaskArr = [];	

			$on_timeTaskArr = [];	

			$completedTaskArr = [];

			$delayedTaskArr = [];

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

					$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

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

					array_push($on_timeTaskArr, (array)$task);

				}

			}



			// if($key==3)

			// 	print_data($task);

			$totalTask = count($totalTaskArr);

			$not_startedTask = count($not_startedTaskArr);

			$on_timeTask = count($on_timeTaskArr);

			$completedTask = count($completedTaskArr);

			//$on_timeTask = ($on_timeTask-$completedTask);

			$delayedTask = count($delayedTaskArr);

			

			$graphData = array();

		   	## push not started task data

			$baseUrl = base_url('dashboard/projectreportingtimeline/');

			

			$percentage_Completed = ($totalTask) ? round(($not_startedTask/$totalTask) * 100) : 0;

			$name = 'Not Started '.$not_startedTask;

			$data['notstarted'] =$not_startedTask;

			$total = $not_startedTask;

			$completed = array(

			   'name' => $name,

			   'total1' => $totalTask,

			   'y' => $percentage_Completed,

			   'url' => $baseUrl.'notstart',

			   'total_records' => "<b>Total not started task: ".$total."</b>",

			   'total_records_current' => $total,

			   'color' => "#a7a7a7"

			);

			array_push($graphData, $completed);

		   

		   $percentage_Completed = ($totalTask) ? round(($on_timeTask/$totalTask) * 100) : 0;

		   $name = 'On Time Task '.$on_timeTask;

		    $data['ontime'] =$on_timeTask;

		   $total = $on_timeTask;

		   $completed = array(

			   'name' => $name,

			   'total1' => $totalTask,

			   'y' => $percentage_Completed,

			   'url' => $baseUrl.'ontime',

			   'total_records' => "<b>Total on track task: ".$total."</b>",

			   'total_records_current' => $total,

			   'color' => "#546de4"

		   );

		   array_push($graphData, $completed);

		   

		   $percentage_Completed = ($totalTask) ? round(($delayedTask/$totalTask) * 100) : 0;

		   $name = 'Delayed Task '.$delayedTask;

		    $data['delayed'] =$delayedTask;

		   $total = $delayedTask;

		   $delayed = array(

			   'name' => $name,

			   'total1' => $totalTask,

			   'y' => $percentage_Completed,

			   'url' => $baseUrl.'delayed',

			   'total_records' => "<b>Total delayed : ".$total."</b>",

			   'total_records_current' => $total,

			   'color' => "#fa6f57"

		   );

		   array_push($graphData, $delayed);

		   

		   $percentage_Completed = ($totalTask) ? round(($completedTask/$totalTask) * 100) : 0;

		   $name = 'Completed Tasks '.$completedTask;

		   $data['completed'] =$completedTask;

		   $total = $completedTask;

		   $completed = array(

			   'name' => $name,

			   'total1' => $totalTask,

			   'y' => $percentage_Completed,

			   'url' => $baseUrl.'completed',

			   'total_records' => "<b>Total completed : ".$total."</b>",

			   'total_records_current' => $total,

			   'color' => "#8eb15a"

		   );

		   array_push($graphData, $completed);

		   //$graphRecords = json_encode($graphData);

		   $data['totalTask'] = $totalTask;

		   $data['graphRecords'] = $graphData;

		   ## PHYSICAL PROGRESS

		   

		   ## LAST MODIFIED ACTIVITY IMAGES 

		  	$activity_limit = 20;

		  	// $data['activity_image_slider'] =  $this->DashboardActivityImageSlider($project_id,$activity_limit);

		  	// print_data($data['activity_image_slider']);

		  	$data['last_modified_activity_count'] =  count($this->CommonMdl->getLastUpdateImgtwoactivity($project_id,$activity_limit));

		   ## LAST MODIFIED ACTIVITY IMAGES



		   ##BOX TASK-ACTIVITY COUNT

			$box['taskArr']=$graphData;

			// $box['box_task_activity'] = $this->TotalActivityCountAjax($project_id);

			// $box['box_task_activity_critical'] = $this->TotalActivityCountAjaxCritical($project_id);

			$data['box_task_activity'] = $this->TotalActivityCountAjax($project_id);

			$data['box_task_activity_critical'] = $this->TotalActivityCountAjaxCritical($project_id);

			

		  $box['activity_details']=$graphData;

			// $data['box_task_activity'] = $this->load->view('ajax/DashboardBoxAjax',$box,true);

			##BOX TASK-ACTIVITY COUNT



		   	## PERCENTAGE PROGRESS

			$data['0_10P'] = [];	

			$data['11_20P'] = [];

			$data['21_30P'] = [];

			$data['31_40P'] = [];

			$data['41_50P'] = [];

			$data['51_60P'] = [];

			$data['61_70P'] = [];

			$data['71_80P'] = [];

			$data['81_90P'] = [];

			$data['91_100P'] = [];

			$taskList = [];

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

					$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

					$unit = " days";

				}



				$task->taskDelayedBy = $taskDelayedBy;



				if($task->progress<11){

					$task->currentTaskStatus = "completed";

					$task->color = getStatusColor("completed");

					array_push($data['0_10P'], (array)$task);

				}else if($task->progress>=11 && $task->progress<21){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					array_push($data['11_20P'], (array)$task);

				}else if($task->progress>=21 && $task->progress<31){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['21_30P'], (array)$task);

				}else if($task->progress>=31 && $task->progress<41){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['31_40P'], (array)$task);

				}else if($task->progress>=41 && $task->progress<51){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['41_50P'], (array)$task);

				}else if($task->progress>=51 && $task->progress<61){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['51_60P'], (array)$task);

				}else if($task->progress>=61 && $task->progress<71){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['61_70P'], (array)$task);

				}else if($task->progress>=71 && $task->progress<81){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['71_80P'], (array)$task);

				}else if($task->progress>=81 && $task->progress<91){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['81_90P'], (array)$task);

				}else{

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					array_push($data['91_100P'], (array)$task);

				}

			}

			$data['percentagePro'] = array();

			$data['percentagePro'] = array();

			$percentagePro = ['name' => "0-10%",'y' => count($data['0_10P']),'color' => getStatusColorPer("0_10P"), 'url' => base_url("dashboard/projectpercentagereportingtimeline/".encrypt('0_10P'))];

			array_push($data['percentagePro'], $percentagePro);

			$percentagePro = ['name' => "11-20%",'y' => count($data['11_20P']),'color' => getStatusColorPer("11_20P"),  'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('11_20P'))];

			array_push($data['percentagePro'], $percentagePro);

			$percentagePro = ['name' => "21-30%",'y' => count($data['21_30P']),'color' => getStatusColorPer("21_30P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('21_30P'))];

			array_push($data['percentagePro'], $percentagePro);

			$percentagePro = ['name' => "31-40%",'y' => count($data['31_40P']),'color' => getStatusColorPer("31_40P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('31_40P'))];

			array_push($data['percentagePro'], $percentagePro);

			$percentagePro = ['name' => "41-50%",'y' => count($data['41_50P']),'color' => getStatusColorPer("41_50P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('41_50P'))];

			array_push($data['percentagePro'], $percentagePro);

			$percentagePro = ['name' => "51-60%",'y' => count($data['51_60P']),'color' => getStatusColorPer("51_60P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('51_60P'))];

			array_push($data['percentagePro'], $percentagePro);

			$percentagePro = ['name' => "61-70%",'y' => count($data['61_70P']),'color' => getStatusColorPer("61_70P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('61_70P'))];

			array_push($data['percentagePro'], $percentagePro);

			$percentagePro = ['name' => "71-80%",'y' => count($data['71_80P']),'color' => getStatusColorPer("71_80P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('71_80P'))];

			array_push($data['percentagePro'], $percentagePro);

			$percentagePro = ['name' => "81-90%",'y' => count($data['81_90P']),'color' => getStatusColorPer("81_90P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('81_90P'))];

			array_push($data['percentagePro'], $percentagePro);

			$percentagePro = ['name' => "91-100%",'y' => count($data['91_100P']),'color' => getStatusColorPer("91_100P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('91_100P'))];

			array_push($data['percentagePro'], $percentagePro);

				// echo "<pre>";

				// print_r($data['percentagePro']);exit;

				## PERCENTAGE PROGRESS

			## LAST MODIFIED PROGRESS

			$data['LAST24'] = [];	

			$data['LAST7'] = [];

			$data['LAST15'] = [];

			$data['LAST30'] = [];

			$data['LAST30PLUS'] = [];

			$data['total_activites'] = $this->CommonMdl->getResult('tbl_project_task_activity', '*', ['activity_delete_status' => 'no', 'project_id' => $project_id]);

			foreach ($data['total_activites'] as $key => $activity) {			

				$current_date = date('Y-m-d');

				$lastModifiedInDays = lastModifiedInDay($activity->updated_on, $current_date);

				$activity->lastModifiedInDays = $lastModifiedInDays;

				if($lastModifiedInDays<=1){

					$activity->currentTaskStatus = "LAST24";

					$activity->color = getStatusColorModified("completed");

					array_push($data['LAST24'], (array)$activity);

				}else if($lastModifiedInDays>1 && $lastModifiedInDays<=7){

					$activity->currentTaskStatus = "LAST7";

					$activity->color = getStatusColorModified("LAST7");

					array_push($data['LAST7'], (array)$activity);

				}else if($lastModifiedInDays>7 && $lastModifiedInDays<=15){

					$activity->currentTaskStatus = "LAST15";

					$activity->color = getStatusColorModified("LAST15");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['LAST15'], (array)$activity);

				}else if($lastModifiedInDays>15 && $lastModifiedInDays<=30){

					$activity->currentTaskStatus = "LAST30";

					$activity->color = getStatusColorModified("LAST30");

					array_push($data['LAST30'], (array)$activity);

				}else if($lastModifiedInDays>30){

					$activity->currentTaskStatus = "LAST30PLUS";

					$activity->color = getStatusColorModified("LAST30PLUS");

					array_push($data['LAST30PLUS'], (array)$activity);

				}

				

			}

			$data['lastModifiedInDays'] = array();

			$percentagePro = ['name' => "In Last 24 Hours",'y' => count($data['LAST24']),'color' => getStatusColorModified("LAST24"), 'url' => base_url("dashboard/projectwisetaskmodified/".encrypt('LAST24'))];

			array_push($data['lastModifiedInDays'], $percentagePro);

			$percentagePro = ['name' => "In Last 2 to 7 Days",'y' => count($data['LAST7']),'color' => getStatusColorModified("LAST7"),  'url' =>base_url("dashboard/projectwisetaskmodified/".encrypt('LAST7'))];

			array_push($data['lastModifiedInDays'], $percentagePro);

			$percentagePro = ['name' => "In Last 8 to 15 Days",'y' => count($data['LAST15']),'color' => getStatusColorModified("LAST15"),'url' =>base_url("dashboard/projectwisetaskmodified/".encrypt('LAST15'))];

			array_push($data['lastModifiedInDays'], $percentagePro);

			$percentagePro = ['name' => "In Last 16 to 30 Days",'y' => count($data['LAST30']),'color' => getStatusColorModified("LAST30"),'url' =>base_url("dashboard/projectwisetaskmodified/".encrypt('LAST30'))];

			array_push($data['lastModifiedInDays'], $percentagePro);

			$percentagePro = ['name' => "More Than 30 Days",'y' => count($data['LAST30PLUS']),'color' => getStatusColorModified("LAST30PLUS"),'url' =>base_url("dashboard/projectwisetaskmodified/".encrypt('LAST30PLUS'))];

			array_push($data['lastModifiedInDays'], $percentagePro);

			$data['total_activites'] = count($data['total_activites']);

			

			

			## DELAYED TASKS 

				$data['1_5D'] = [];	

				$data['6_10D'] = [];

				$data['11_20D'] = [];

				$data['21_30D'] = [];

				$data['30_PLUSD'] = [];

				

				$taskList = [];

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

						$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

						$unit = " days";

					}



					$task->taskDelayedBy = $taskDelayedBy;

					if($task->taskDelayedBy>0 && $task->taskDelayedBy<=5 && $diffrenceInProgress>0){

						$task->currentTaskStatus = "1_5D";

						$task->color = getStatusColorDelayed("1_5D");

						array_push($data['1_5D'], (array)$task);

					}else if($task->taskDelayedBy>5 && $task->taskDelayedBy<=10 && $diffrenceInProgress>0){

						$task->currentTaskStatus = "6_10D";

						$task->color = getStatusColorDelayed("6_10D");

						array_push($data['6_10D'], (array)$task);

					}else if($task->taskDelayedBy>10 && $task->taskDelayedBy<=20 && $diffrenceInProgress>0){

						$task->currentTaskStatus = "11_20D";

						$task->color = getStatusColorDelayed("11_20D");

						array_push($data['11_20D'], (array)$task);

					}else if($task->taskDelayedBy>20 && $task->taskDelayedBy<=30 && $diffrenceInProgress>0){

						$task->currentTaskStatus = "21_30D";

						$task->color = getStatusColorDelayed("21_30D");

						array_push($data['21_30D'], (array)$task);

					}else if($task->taskDelayedBy>30 && $diffrenceInProgress>0){

						$task->currentTaskStatus = "30_PLUSD";

						$task->color = getStatusColorDelayed("30_PLUSD");

						array_push($data['30_PLUSD'], (array)$task);

					}

				}

				

				$data['delayedPro'] = array();				

				$delayedPro = ['name' => "0-5 Days",'y' => count($data['1_5D']),'color' => getStatusColorDelayed("1_5D"), 'url' => base_url("dashboard/projectwisetaskdelayedtimeline/".encrypt('1_5D'))];

				array_push($data['delayedPro'], $delayedPro);

				$delayedPro = ['name' => "6-10 Days",'y' => count($data['6_10D']),'color' => getStatusColorDelayed("6_10D"),  'url' =>base_url("dashboard/projectwisetaskdelayedtimeline/".encrypt('6_10D'))];

				array_push($data['delayedPro'], $delayedPro);

				$delayedPro = ['name' => "11-20 Days",'y' => count($data['11_20D']),'color' => getStatusColorDelayed("11_20D"),'url' =>base_url("dashboard/projectwisetaskdelayedtimeline/".encrypt('11_20D'))];

				array_push($data['delayedPro'], $delayedPro);

				$delayedPro = ['name' => "21-30 Days",'y' => count($data['21_30D']),'color' => getStatusColorDelayed("21_30D"),'url' =>base_url("dashboard/projectwisetaskdelayedtimeline/".encrypt('21_30D'))];

				array_push($data['delayedPro'], $delayedPro);

				$delayedPro = ['name' => "More than 30 Days",'y' => count($data['30_PLUSD']),'color' => getStatusColorDelayed("30_PLUSD"),'url' =>base_url("dashboard/projectwisetaskdelayedtimeline/".encrypt('30_PLUSD'))];

				array_push($data['delayedPro'], $delayedPro);

				$data['total_delayedPro'] = (count($data['1_5D'])+count($data['6_10D'])+count($data['11_20D'])+count($data['21_30D'])+count($data['30_PLUSD']));	

		

			$box['box_track'] = $this->TotalTrackWiseSnapshot($project_id);

			$box['box_task_dependency'] = $this->TotalDependentAjax($project_id);

			$box['box_task_dependency_reverse'] = $this->TotalDependentReverseAjax($project_id);

			// $data['box_task_activity'] = $this->load->view('ajax/DashboardBoxAjax',$box,true);



					## LAST MODIFIED ACTIVITY IMAGES 

		  	$activity_limit = 20;

		  	// $data['activity_image_slider'] =  $this->DashboardActivityImageSlider($project_id,$activity_limit);

		  	// print_data($data['activity_image_slider']);

		  	$data['last_modified_activity_count'] =  count($this->CommonMdl->getLastUpdateImgtwoactivity(0,$activity_limit));

		   ## LAST MODIFIED ACTIVITY IMAGES

		  	$project = $this->CommonMdl->getRow('tbl_project', '*', ['project_type' => 'cv', 'project_id' => $project_id]);

		  	$data1['projectPhysicalProgressFilterData'] = projectSnapshot($project);

		  	$data1['projects'] = $this->dependentTasks();

		  	//print_data($data1['projectPhysicalProgressFilterData']);

		  	// $data['projectPhysicalProgressFilter'] = $this->load->view('ajax/AccordianAjax',$data1,true);

		  	$data['projectPhysicalProgressFilter']=$data1;

		  	$ii = 1;

			foreach ($data['delayedPro'] as $key => $value) {

				$x = 'barCdata'.$ii;

				$y = 'barCcoldata'.$ii;

				$data[$x] = $value['y'];

				$data[$y] = $value['color'];

				$ii++;

			}

			$data['stageData']=array();

			$stageData=$this->CommonMdl->getResult('tbl_project_stage_mapping','*',array('project_id'=>$project_id));

			$masterStages = $this->CommonMdl->getResult('tbl_project_stage','*',array('stage_status'=>1));



			$finalStageData = [];

			foreach ($masterStages as $key => $stage) {

				$projectStageAvailable = $this->CommonMdl->getRow('tbl_project_stage_mapping','*',array('project_stage_id'=>$stage->project_stage_id, 'project_id' => $project->project_id));

				if(!empty($projectStageAvailable)){

					$child['not_startedTask'] = [];	

					$child['on_timeTask'] = [];	

					$child['completedTask'] = [];	

					$child['delayedTask'] = [];

					$stageData = stageProgress($projectStageAvailable, $project);

					$tasks = $this->CommonMdl->getResult('tbl_project_task','*',array('task_delete_status'=>'no', 'project_task_parent_id' => 0, 'project_stage_id' => $stage->project_stage_id));

					foreach ($tasks as $key => $task) {

						$dataS = taskSnapshot($task);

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

							$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

							$unit = " days";

						}



						$task->taskDelayedBy = $taskDelayedBy;

						## CALCULATION OF REQUIRED %

						//print_data($task);

						$current_date = date('Y-m-d');

						if($taskDelayedBy && $task->progress!=100 && $diffrenceInProgress>0){

							$task->currentTaskStatus = "delayed";

							$task->color = getStatusColor("delayed");

							array_push($child['delayedTask'], (array)$task);

						}else if($task->progress==100){

							$task->currentTaskStatus = "completed";

							$task->color = getStatusColor("completed");

							array_push($child['completedTask'], (array)$task);

						}else if($task->progress<100 && (strtotime($task->task_end_date) < strtotime($current_date)) && $diffrenceInProgress>0){

							$task->currentTaskStatus = "delayed";

							$task->color = getStatusColor("delayed");

							//array_push($child['delayedTaskArr'], (array)$task);

							array_push($child['delayedTask'], (array)$task);

							

						}else if($task->progress==0 && (strtotime($task->task_start_date) > strtotime($current_date))){

							$task->currentTaskStatus = "notstart";

							$task->color = getStatusColor("notstart");

							array_push($child['not_startedTask'], (array)$task);

							

						}else if($task->progress<100 && (strtotime($task->task_end_date) >= strtotime($current_date))){

							$task->currentTaskStatus = "ontime";

							$task->color = getStatusColor("ontime");

							array_push($child['on_timeTask'], (array)$task);

						}

					}

					

					$stage->tasks = $child;

					$stage->start = $stageData['start'];

					$stage->end = $stageData['end'];

					$stage->totalTask = count($child['not_startedTask']) + count($child['on_timeTask']) + count($child['completedTask']) + count($child['delayedTask']);

					$stage->completedOn = "NA";

					$stage->completedPer = ($stage->totalTask) ? round((count($child['completedTask'])/$stage->totalTask)*100) : 0;

					$stage->delayedPer = ($stage->totalTask) ? round((count($child['delayedTask'])/$stage->totalTask)*100) : 0;

					$stage->ontimePer = ($stage->totalTask) ? round((count($child['on_timeTask'])/$stage->totalTask)*100) : 0;

					$stage->notStartPer = ($stage->totalTask) ? round((count($child['not_startedTask'])/$stage->totalTask)*100) : 0;



					$stage->completed = count($child['completedTask']);

					$stage->delayed = count($child['delayedTask']);

					$stage->ontime = count($child['on_timeTask']);

					$stage->notStart = count($child['not_startedTask']);



					//print_data($stageData);

					// 

				}else{

					$child['not_startedTask'] = [];	

					$child['on_timeTask'] = [];	

					$child['completedTask'] = [];	

					$child['delayedTask'] = [];

					$stage->tasks = $child;

					$stage->tasks = $child;

					$stage->start = "NA";

					$stage->end = "NA";

					$stage->totalTask = 0;

					$stage->completedPer = 0;

					$stage->delayedPer = 0;

					$stage->ontimePer = 0;

					$stage->notStartPer = 0;



					

					$stage->completed = 0;

					$stage->delayed = 0;

					$stage->ontime = 0;

					$stage->notStart = 0;



					$stage->completedOn = "NA";

				}

				array_push($finalStageData, $stage);

			}



			$data['stageData']=$stageData;

			$data['fullstageData']=$finalStageData;

			//print_data($finalStageData);

			$data['fullstageData'] = $this->load->view('dashboard/StageAjax',$data,true);

		   	echo json_encode($data); exit; 

		}else{

			

			$_SESSION['filter_project_id']='';

			unset($_SESSION['filter_project_id']);

			##BOX TASK-ACTIVITY COUNT

			$data['box_task_activity'] = '';

			##BOX TASK-ACTIVITY COUNT

			

			$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*',["project_task_parent_id" => 0,"task_delete_status" => "no"]);	

			// echo "<pre>";

			// print_r($data['totalTask']);exit;

			$not_startedTaskArr = [];	

			$on_timeTaskArr = [];	

			$completedTaskArr = [];	

			$delayedTaskArr = [];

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

					$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

					$unit = " days";

				}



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

					array_push($on_timeTaskArr, (array)$task);

				}

			}

			

			$totalTask = count($totalTaskArr);

			$not_startedTask = count($not_startedTaskArr);

			$on_timeTask = count($on_timeTaskArr);

			$completedTask = count($completedTaskArr);

			//$on_timeTask = ($on_timeTask-$completedTask);

			$delayedTask = count($delayedTaskArr);

			

				$baseUrl = base_url('dashboard/projectreportingtimeline/');

				$graphData = array();



			   ## push not started task data

			   $percentage_Completed = round(($not_startedTask/$totalTask) * 100);

			   $name = 'Not Started '.$not_startedTask;

			   $data['notstarted']=$not_startedTask;

			   $total = $not_startedTask;

			   $completed = array(

				   'name' => $name,

				   'total1' => $totalTask,

				   'y' => $percentage_Completed,

				   'url' => $baseUrl.'notstart',

				   'total_records' => "<b>Total not started task: ".$total."</b>",

				   'color' => "#a7a7a7"

			   );

			   array_push($graphData, $completed);

				

			   ## push ontime task data

			   $percentage_Completed = round(($on_timeTask/$totalTask) * 100);

			   $name = 'On Time Task '.$on_timeTask;

			   $data['ontime']=$on_timeTask;

			   $total = $on_timeTask;

			   $completed = array(

				   'name' => $name,

				   'total1' => $totalTask,

				   'y' => $percentage_Completed,

				   'url' => $baseUrl.'ontime',

				   'total_records' => "<b>Total on track task: ".$total."</b>",

				   'color' => "#546de4"

			   );

			   array_push($graphData, $completed);

			   

			   

			   ## push delayed tasks data

			   $percentage_Completed = round(($delayedTask/$totalTask) * 100);

			   $name = 'Delayed Task '.$delayedTask;

			   $data['delayed']=$delayedTask;

			   $total = $delayedTask;

			   $delayed = array(

				   'name' => $name,

				   'total1' => $totalTask,

				   'y' => $percentage_Completed,

				   'url' => $baseUrl.'delayed',

				   'total_records' => "<b>Total delayed : ".$total."</b>",

				   'color' => "#fa6f57"

			   );

			   array_push($graphData, $delayed);

			   

			   ## push Completed task data

			   $percentage_Completed = round(($completedTask/$totalTask) * 100);

			   $name = 'Completed Tasks '.$completedTask;

			    $data['completed']=$completedTask;

			   $total = $completedTask;

			   $completed = array(

				   'name' => $name,

				   'total1' => $totalTask,

				   'y' => $percentage_Completed,

				   'url' => $baseUrl.'completed',

				   'total_records' => "<b>Total completed : ".$total."</b>",

				   'color' => "#8eb15a"

			   );

			   array_push($graphData, $completed);

			   //$graphRecords = json_encode($graphData);

			   $data['totalTask'] = $totalTask;

			   $data['graphRecords'] = $graphData;





			## PERCENTAGE PROGRESS

			$data['0_10P'] = [];	

			$data['11_20P'] = [];

			$data['21_30P'] = [];

			$data['31_40P'] = [];

			$data['41_50P'] = [];

			$data['51_60P'] = [];

			$data['61_70P'] = [];

			$data['71_80P'] = [];

			$data['81_90P'] = [];

			$data['91_100P'] = [];

			$taskList = [];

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

					$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

					$unit = " days";

				}



				$task->taskDelayedBy = $taskDelayedBy;



				if($task->progress<11){

					$task->currentTaskStatus = "completed";

					$task->color = getStatusColor("completed");

					array_push($data['0_10P'], (array)$task);

				}else if($task->progress>=11 && $task->progress<21){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					array_push($data['11_20P'], (array)$task);

				}else if($task->progress>=21 && $task->progress<31){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['21_30P'], (array)$task);

				}else if($task->progress>=31 && $task->progress<41){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['31_40P'], (array)$task);

				}else if($task->progress>=41 && $task->progress<51){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['41_50P'], (array)$task);

				}else if($task->progress>=51 && $task->progress<61){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['51_60P'], (array)$task);

				}else if($task->progress>=61 && $task->progress<71){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['61_70P'], (array)$task);

				}else if($task->progress>=71 && $task->progress<81){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['71_80P'], (array)$task);

				}else if($task->progress>=81 && $task->progress<91){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['81_90P'], (array)$task);

				}else{

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					array_push($data['91_100P'], (array)$task);

				}

			}

			$data['percentagePro'] = array();

			$data['percentagePro'] = array();

				$percentagePro = ['name' => "0-10%",'y' => count($data['0_10P']),'color' => getStatusColorPer("0_10P"), 'url' => base_url("dashboard/projectpercentagereportingtimeline/".encrypt('0_10P'))];

				array_push($data['percentagePro'], $percentagePro);

				$percentagePro = ['name' => "11-20%",'y' => count($data['11_20P']),'color' => getStatusColorPer("11_20P"),  'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('11_20P'))];

				array_push($data['percentagePro'], $percentagePro);

				$percentagePro = ['name' => "21-30%",'y' => count($data['21_30P']),'color' => getStatusColorPer("21_30P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('21_30P'))];

				array_push($data['percentagePro'], $percentagePro);

				$percentagePro = ['name' => "31-40%",'y' => count($data['31_40P']),'color' => getStatusColorPer("31_40P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('31_40P'))];

				array_push($data['percentagePro'], $percentagePro);

				$percentagePro = ['name' => "41-50%",'y' => count($data['41_50P']),'color' => getStatusColorPer("41_50P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('41_50P'))];

				array_push($data['percentagePro'], $percentagePro);

				$percentagePro = ['name' => "51-60%",'y' => count($data['51_60P']),'color' => getStatusColorPer("51_60P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('51_60P'))];

				array_push($data['percentagePro'], $percentagePro);

				$percentagePro = ['name' => "61-70%",'y' => count($data['61_70P']),'color' => getStatusColorPer("61_70P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('61_70P'))];

				array_push($data['percentagePro'], $percentagePro);

				$percentagePro = ['name' => "71-80%",'y' => count($data['71_80P']),'color' => getStatusColorPer("71_80P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('71_80P'))];

				array_push($data['percentagePro'], $percentagePro);

				$percentagePro = ['name' => "81-90%",'y' => count($data['81_90P']),'color' => getStatusColorPer("81_90P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('81_90P'))];

				array_push($data['percentagePro'], $percentagePro);

				$percentagePro = ['name' => "91-100%",'y' => count($data['91_100P']),'color' => getStatusColorPer("91_100P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('91_100P'))];

				array_push($data['percentagePro'], $percentagePro);



				## LAST MODIFIED PROGRESS

				$data['LAST24'] = [];	

				$data['LAST7'] = [];

				$data['LAST15'] = [];

				$data['LAST30'] = [];

				$data['LAST30PLUS'] = [];

				$data['total_activites'] = $this->CommonMdl->getResult('tbl_project_task_activity', '*', ['activity_delete_status' => 'no']);

				foreach ($data['total_activites'] as $key => $activity) {			

					$current_date = date('Y-m-d');

					$lastModifiedInDays = lastModifiedInDay($activity->updated_on, $current_date);

					$activity->lastModifiedInDays = $lastModifiedInDays;

					if($lastModifiedInDays<=1){

						$task->currentTaskStatus = "LAST24";

						$task->color = getStatusColorModified("completed");

						array_push($data['LAST24'], (array)$activity);

					}else if($lastModifiedInDays>1 && $lastModifiedInDays<=7){

						$task->currentTaskStatus = "LAST7";

						$task->color = getStatusColorModified("LAST7");

						array_push($data['LAST7'], (array)$activity);

					}else if($lastModifiedInDays>7 && $lastModifiedInDays<=15){

						$task->currentTaskStatus = "LAST15";

						$task->color = getStatusColorModified("LAST15");

						//array_push($data['delayedTaskArr'], (array)$task);

						array_push($data['LAST15'], (array)$activity);

					}else if($lastModifiedInDays>15 && $lastModifiedInDays<=30){

						$task->currentTaskStatus = "LAST30";

						$task->color = getStatusColorModified("LAST30");

						array_push($data['LAST30'], (array)$activity);

					}else if($lastModifiedInDays>30){

						$task->currentTaskStatus = "LAST30PLUS";

						$task->color = getStatusColorModified("LAST30PLUS");

						array_push($data['LAST30PLUS'], (array)$activity);

					}

					

				}

				$data['lastModifiedInDays'] = array();

				$data['total_activites'] = count($data['total_activites']);

				$percentagePro = ['name' => "In Last 24 Hours",'y' => count($data['LAST24']),'color' => getStatusColorModified("LAST24"), 'url' => base_url("dashboard/projectwisetaskmodified/".encrypt('LAST24')), 'total' => $data['total_activites']];

				array_push($data['lastModifiedInDays'], $percentagePro);

				$percentagePro = ['name' => "In Last 7 Days",'y' => count($data['LAST7']),'color' => getStatusColorModified("LAST7"),  'url' =>base_url("dashboard/projectwisetaskmodified/".encrypt('LAST7')), 'total' => $data['total_activites']];

				array_push($data['lastModifiedInDays'], $percentagePro);

				$percentagePro = ['name' => "In Last 15 Days",'y' => count($data['LAST15']),'color' => getStatusColorModified("LAST15"),'url' =>base_url("dashboard/projectwisetaskmodified/".encrypt('LAST15')), 'total' => $data['total_activites']];

				array_push($data['lastModifiedInDays'], $percentagePro);

				$percentagePro = ['name' => "In Last 30 Days",'y' => count($data['LAST30']),'color' => getStatusColorModified("LAST30"),'url' =>base_url("dashboard/projectwisetaskmodified/".encrypt('LAST30')), 'total' => $data['total_activites']];

				array_push($data['lastModifiedInDays'], $percentagePro);

				$percentagePro = ['name' => "More Than 30 Days",'y' => count($data['LAST30PLUS']),'color' => getStatusColorModified("LAST30PLUS"),'url' =>base_url("dashboard/projectwisetaskmodified/".encrypt('LAST30PLUS')), 'total' => $data['total_activites']];

				array_push($data['lastModifiedInDays'], $percentagePro);

				

	

	

				## DELAYED TASKS 

				$data['1_5D'] = [];	

				$data['6_10D'] = [];

				$data['11_20D'] = [];

				$data['21_30D'] = [];

				$data['30_PLUSD'] = [];

				

				$taskList = [];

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

						$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

						$unit = " days";

					}



					$task->taskDelayedBy = $taskDelayedBy;

					if($task->taskDelayedBy>0 && $task->taskDelayedBy<=5 && $diffrenceInProgress>0){

						$task->currentTaskStatus = "1_5D";

						$task->color = getStatusColorDelayed("1_5D");

						array_push($data['1_5D'], (array)$task);

					}else if($task->taskDelayedBy>5 && $task->taskDelayedBy<=10 && $diffrenceInProgress>0){

						$task->currentTaskStatus = "6_10D";

						$task->color = getStatusColorDelayed("6_10D");

						array_push($data['6_10D'], (array)$task);

					}else if($task->taskDelayedBy>10 && $task->taskDelayedBy<=20 && $diffrenceInProgress>0){

						$task->currentTaskStatus = "11_20D";

						$task->color = getStatusColorDelayed("11_20D");

						array_push($data['11_20D'], (array)$task);

					}else if($task->taskDelayedBy>20 && $task->taskDelayedBy<=30 && $diffrenceInProgress>0){

						$task->currentTaskStatus = "21_30D";

						$task->color = getStatusColorDelayed("21_30D");

						array_push($data['21_30D'], (array)$task);

					}else if($task->taskDelayedBy>30 && $diffrenceInProgress>0){

						$task->currentTaskStatus = "30_PLUSD";

						$task->color = getStatusColorDelayed("30_PLUSD");

						array_push($data['30_PLUSD'], (array)$task);

					}

				}

				

				$data['delayedPro'] = array();				

				$delayedPro = ['name' => "0-5 Days",'y' => count($data['1_5D']),'color' => getStatusColorDelayed("1_5D"), 'url' => base_url("dashboard/projectwisetaskdelayedtimeline/".encrypt('1_5D'))];

				array_push($data['delayedPro'], $delayedPro);

				$delayedPro = ['name' => "6-10 Days",'y' => count($data['6_10D']),'color' => getStatusColorDelayed("6_10D"),  'url' =>base_url("dashboard/projectwisetaskdelayedtimeline/".encrypt('6_10D'))];

				array_push($data['delayedPro'], $delayedPro);

				$delayedPro = ['name' => "11-20 Days",'y' => count($data['11_20D']),'color' => getStatusColorDelayed("11_20D"),'url' =>base_url("dashboard/projectwisetaskdelayedtimeline/".encrypt('11_20D'))];

				array_push($data['delayedPro'], $delayedPro);

				$delayedPro = ['name' => "21-30 Days",'y' => count($data['21_30D']),'color' => getStatusColorDelayed("21_30D"),'url' =>base_url("dashboard/projectwisetaskdelayedtimeline/".encrypt('21_30D'))];

				array_push($data['delayedPro'], $delayedPro);

				$delayedPro = ['name' => "More than 30 Days",'y' => count($data['30_PLUSD']),'color' => getStatusColorDelayed("30_PLUSD"),'url' =>base_url("dashboard/projectwisetaskdelayedtimeline/".encrypt('30_PLUSD'))];

				array_push($data['delayedPro'], $delayedPro);

				$data['total_delayedPro'] = (count($data['1_5D'])+count($data['6_10D'])+count($data['11_20D'])+count($data['21_30D'])+count($data['30_PLUSD']));	

			$activity_limit = 20;

		  	// $data['activity_image_slider'] =  $this->DashboardActivityImageSlider(0,$activity_limit);

		  	// print_data($data['activity_image_slider']);

		  	$data['last_modified_activity_count'] =  count($this->CommonMdl->getLastUpdateImgtwoactivity(0,$activity_limit));

			$ii = 1;

			foreach($data['delayedPro'] as $key => $value) {

				$x = 'barCdata'.$ii;

				$y = 'barCcoldata'.$ii;

				$data[$x] = $value['y'];

				$data[$y] = $value['color'];

				$ii++;

			}

			

			// foreach ($stageData as $skey => $svalue){

			// 	$stageName=$this->CommonMdl->getRow('tbl_project_stage','stage_name',array('project_stage_id'=>$svalue->project_stage_id));

			// 	$stageData[$skey]->stage_name=$stageName->stage_name;

			// 	$stageData[$skey]->task_details=$this->CommonMdl->getResult('tbl_project_task','*',array('project_id'=>$project_id,'project_stage_id'=>$svalue->project_stage_id,'project_task_parent_id'=>0,'task_delete_status'=>'no'));

			// 	$stageData[$skey]->totalStageTask=count($stageData[$skey]->task_details);



			// 	foreach ($fullstageData as $fkey => $fvalue){



			// 		if($fvalue->project_stage_id == $svalue->project_stage_id){

			// 			$startDate=$this->CommonMdl->getRow('tbl_project_task_activity','min(activity_start_date) as start_date',array('project_id'=>$project_id,'project_stage_id'=>$svalue->project_stage_id));



			// 			$endDate=$this->CommonMdl->getRow('tbl_project_task_activity','max(activity_end_date) as end_date',array('project_id'=>$project_id,'project_stage_id'=>$svalue->project_stage_id));



			// 			$completed=$this->CommonMdl->getRow('tbl_project_task_activity','activity_completed_on',array('project_id'=>$project_id,'project_stage_id'=>$svalue->project_stage_id,'activity_completed_on !='=>'0000-00-00'));

			// 			$completedon=array();

			// 			if($completed!=[]){

			// 				$completedon=$this->CommonMdl->getRow('tbl_project_task_activity','max(activity_completed_on) as completedon',array('project_id'=>$project_id,'project_stage_id'=>$svalue->project_stage_id));

			// 			}else{

			// 				$completedon=array('activity_completed_on'=>'NA');

			// 			}



			// 			$fullstageData[$fkey]->Start_Date=$startDate->start_date;

			// 			$fullstageData[$fkey]->End_Date=$endDate->end_date;

			// 			$fullstageData[$fkey]->Completed_on=$completedon->completedon;

			// 			$fullstageData[$fkey]->Total_Task=count($svalue->task_details);

			// 		}else{

			// 			$fullstageData[$fkey]->Start_Date='NA';

			// 			$fullstageData[$fkey]->End_Date='NA';

			// 			$fullstageData[$fkey]->Completed_on='NA';

			// 			$fullstageData[$fkey]->Total_Task='NA';;

			// 		}

			// }

			//}		





			$data['stageData']=$stageData;

			$data['fullstageData']=$fullstageData;

		   ## LAST MODIFIED ACTIVITY IMAGES

				

			   echo json_encode($data); exit; 

		}			

	}



	public function useractivitylist(){



		$data['page_title'] = 'User Activity List';



		$this->load->view('UserActivityListView', $data);

	}



public function DashboardReporting(){

		unset($_SESSION['SEP_CASE']);

		//$data['project_list'] =  $this->CommonMdl->getResult('tbl_project',$clms='*',array('project_type'=>'cv','project_status'=>'1'));

		$data['project_list'] =  $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));

		

		$data['totalTask'] = $this->CommonMdl->getResultTask('tbl_project_task', '*',["project_task_parent_id" => 0, "task_delete_status" => "no"]);	

		## PHYSICAL PROGRESS

		$data['not_startedTask'] = [];	

		$data['on_timeTask'] = [];	

		$data['completedTask'] = [];	

		$data['delayedTask'] = [];

		$taskList = [];

		foreach ($data['totalTask'] as $key => $task) {

			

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

				$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

				$unit = " days";

			}



			$task->taskDelayedBy = $taskDelayedBy;

			## CALCULATION OF REQUIRED %

			//print_data($task);

			$current_date = date('Y-m-d');

			if($taskDelayedBy && $task->progress!=100 && $diffrenceInProgress>0){

				$task->currentTaskStatus = "delayed";

				$task->color = getStatusColor("delayed");

				array_push($data['delayedTask'], (array)$task);

			}else if($task->progress==100){

				$task->currentTaskStatus = "completed";

				$task->color = getStatusColor("completed");

				array_push($data['completedTask'], (array)$task);

			}else if($task->progress<100 && (strtotime($task->task_end_date) < strtotime($current_date)) && $diffrenceInProgress>0){

				$task->currentTaskStatus = "delayed";

				$task->color = getStatusColor("delayed");

				//array_push($data['delayedTaskArr'], (array)$task);

				array_push($data['delayedTask'], (array)$task);

				

			}else if($task->progress==0 && (strtotime($task->task_start_date) > strtotime($current_date))){

				$task->currentTaskStatus = "notstart";

				$task->color = getStatusColor("notstart");

				array_push($data['not_startedTask'], (array)$task);

				

			}else if($task->progress<100 && (strtotime($task->task_end_date) >= strtotime($current_date))){

				$task->currentTaskStatus = "ontime";

				$task->color = getStatusColor("ontime");

				array_push($data['on_timeTask'], (array)$task);

			}

			//print_data($data);

		}

		// print_data($data['delayedTask']);

		## PHYSICAL PROGRESS



	

		## PERCENTAGE PROGRESS

		$data['0_10P'] = [];	

		$data['11_20P'] = [];

		$data['21_30P'] = [];

		$data['31_40P'] = [];

		$data['41_50P'] = [];

		$data['51_60P'] = [];

		$data['61_70P'] = [];

		$data['71_80P'] = [];

		$data['81_90P'] = [];

		$data['91_100P'] = [];

		$taskList = [];

		

		foreach ($data['totalTask'] as $key => $task) {

			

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

				$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

				$unit = " days";

			}



			$task->taskDelayedBy = $taskDelayedBy;

			$current_date = date('Y-m-d');

			if($task->progress<11){

				$task->currentTaskStatus = "completed";

				$task->color = getStatusColor("completed");

				array_push($data['0_10P'], (array)$task);

			}else if($task->progress>=11 && $task->progress<21){

				$task->currentTaskStatus = "delayed";

				$task->color = getStatusColor("delayed");

				array_push($data['11_20P'], (array)$task);

			}else if($task->progress>=21 && $task->progress<31){

				$task->currentTaskStatus = "delayed";

				$task->color = getStatusColor("delayed");

				//array_push($data['delayedTaskArr'], (array)$task);

				array_push($data['21_30P'], (array)$task);

			}else if($task->progress>=31 && $task->progress<41){

				$task->currentTaskStatus = "delayed";

				$task->color = getStatusColor("delayed");

				//array_push($data['delayedTaskArr'], (array)$task);

				array_push($data['31_40P'], (array)$task);

			}else if($task->progress>=41 && $task->progress<51){

				$task->currentTaskStatus = "delayed";

				$task->color = getStatusColor("delayed");

				//array_push($data['delayedTaskArr'], (array)$task);

				array_push($data['41_50P'], (array)$task);

			}else if($task->progress>=51 && $task->progress<61){

				$task->currentTaskStatus = "delayed";

				$task->color = getStatusColor("delayed");

				//array_push($data['delayedTaskArr'], (array)$task);

				array_push($data['51_60P'], (array)$task);

			}else if($task->progress>=61 && $task->progress<71){

				$task->currentTaskStatus = "delayed";

				$task->color = getStatusColor("delayed");

				//array_push($data['delayedTaskArr'], (array)$task);

				array_push($data['61_70P'], (array)$task);

			}else if($task->progress>=71 && $task->progress<81){

				$task->currentTaskStatus = "delayed";

				$task->color = getStatusColor("delayed");

				//array_push($data['delayedTaskArr'], (array)$task);

				array_push($data['71_80P'], (array)$task);

			}else if($task->progress>=81 && $task->progress<91){

				$task->currentTaskStatus = "delayed";

				$task->color = getStatusColor("delayed");

				//array_push($data['delayedTaskArr'], (array)$task);

				array_push($data['81_90P'], (array)$task);

			}else{

				$task->currentTaskStatus = "delayed";

				$task->color = getStatusColor("delayed");

				array_push($data['91_100P'], (array)$task);

			}

		}

		$data['percentagePro'] = array();

		$percentagePro = ['name' => "0-10%",'y' => count($data['0_10P']),'color' => getStatusColorPer("0_10P"), 'url' => base_url("dashboard/projectpercentagereportingtimeline/".encrypt('0_10P'))];

		array_push($data['percentagePro'], $percentagePro);

		$percentagePro = ['name' => "11-20%",'y' => count($data['11_20P']),'color' => getStatusColorPer("11_20P"),  'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('11_20P'))];

		array_push($data['percentagePro'], $percentagePro);

		$percentagePro = ['name' => "21-30%",'y' => count($data['21_30P']),'color' => getStatusColorPer("21_30P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('21_30P'))];

		array_push($data['percentagePro'], $percentagePro);

		$percentagePro = ['name' => "31-40%",'y' => count($data['31_40P']),'color' => getStatusColorPer("31_40P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('31_40P'))];

		array_push($data['percentagePro'], $percentagePro);

		$percentagePro = ['name' => "41-50%",'y' => count($data['41_50P']),'color' => getStatusColorPer("41_50P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('41_50P'))];

		array_push($data['percentagePro'], $percentagePro);

		$percentagePro = ['name' => "51-60%",'y' => count($data['51_60P']),'color' => getStatusColorPer("51_60P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('51_60P'))];

		array_push($data['percentagePro'], $percentagePro);

		$percentagePro = ['name' => "61-70%",'y' => count($data['61_70P']),'color' => getStatusColorPer("61_70P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('61_70P'))];

		array_push($data['percentagePro'], $percentagePro);

		$percentagePro = ['name' => "71-80%",'y' => count($data['71_80P']),'color' => getStatusColorPer("71_80P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('71_80P'))];

		array_push($data['percentagePro'], $percentagePro);

		$percentagePro = ['name' => "81-90%",'y' => count($data['81_90P']),'color' => getStatusColorPer("81_90P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('81_90P'))];

		array_push($data['percentagePro'], $percentagePro);

		$percentagePro = ['name' => "91-100%",'y' => count($data['91_100P']),'color' => getStatusColorPer("91_100P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('91_100P'))];

		array_push($data['percentagePro'], $percentagePro);

		// echo "<pre>";

		// print_r($data['percentagePro']);exit;

		## PERCENTAGE PROGRESS







		## LAST MODIFIED PROGRESS

		$data['LAST24'] = [];	

		$data['LAST7'] = [];

		$data['LAST15'] = [];

		$data['LAST30'] = [];

		$data['LAST30PLUS'] = [];

		$data['total_activites'] = $this->CommonMdl->getResult('tbl_project_task_activity', '*', ['activity_delete_status' => 'no']);

		foreach ($data['total_activites'] as $key => $activity) {			

			$current_date = date('Y-m-d');

			$lastModifiedInDays = lastModifiedInDay($activity->updated_on, $current_date);

			$activity->lastModifiedInDays = $lastModifiedInDays;

			if($lastModifiedInDays<=1){

				$task->currentTaskStatus = "LAST24";

				$task->color = getStatusColorModified("completed");

				array_push($data['LAST24'], (array)$activity);

			}else if($lastModifiedInDays>1 && $lastModifiedInDays<=7){

				$task->currentTaskStatus = "LAST7";

				$task->color = getStatusColorModified("LAST7");

				array_push($data['LAST7'], (array)$activity);

			}else if($lastModifiedInDays>7 && $lastModifiedInDays<=15){

				$task->currentTaskStatus = "LAST15";

				$task->color = getStatusColorModified("LAST15");

				//array_push($data['delayedTaskArr'], (array)$task);

				array_push($data['LAST15'], (array)$activity);

			}else if($lastModifiedInDays>15 && $lastModifiedInDays<=30){

				$task->currentTaskStatus = "LAST30";

				$task->color = getStatusColorModified("LAST30");

				array_push($data['LAST30'], (array)$activity);

			}else if($lastModifiedInDays>30){

				$task->currentTaskStatus = "LAST30PLUS";

				$task->color = getStatusColorModified("LAST30PLUS");

				array_push($data['LAST30PLUS'], (array)$activity);

			}

			

		}

		$data['lastModifiedInDays'] = array();

		$percentagePro = ['name' => "In Last 24 Hours",'y' => count($data['LAST24']),'color' => getStatusColorModified("LAST24"), 'url' => base_url("dashboard/projectwisetaskmodified/".encrypt('LAST24'))];

		array_push($data['lastModifiedInDays'], $percentagePro);

		$percentagePro = ['name' => "In Last 2 to 7 Days",'y' => count($data['LAST7']),'color' => getStatusColorModified("LAST7"),  'url' =>base_url("dashboard/projectwisetaskmodified/".encrypt('LAST7'))];

		array_push($data['lastModifiedInDays'], $percentagePro);

		$percentagePro = ['name' => "In Last 8 to 15 Days",'y' => count($data['LAST15']),'color' => getStatusColorModified("LAST15"),'url' =>base_url("dashboard/projectwisetaskmodified/".encrypt('LAST15'))];

		array_push($data['lastModifiedInDays'], $percentagePro);

		$percentagePro = ['name' => "In Last 16 to 30 Days",'y' => count($data['LAST30']),'color' => getStatusColorModified("LAST30"),'url' =>base_url("dashboard/projectwisetaskmodified/".encrypt('LAST30'))];

		array_push($data['lastModifiedInDays'], $percentagePro);

		$percentagePro = ['name' => "More Than 30 Days",'y' => count($data['LAST30PLUS']),'color' => getStatusColorModified("LAST30PLUS"),'url' =>base_url("dashboard/projectwisetaskmodified/".encrypt('LAST30PLUS'))];

		array_push($data['lastModifiedInDays'], $percentagePro);

		$data['total_activites'] = count($data['total_activites']);

		// echo "<pre>";

		// print_r($data['lastModifiedInDays']);exit;

		## LAST MODIFIED PROGRESS

		

		

		

		

		

		## DELAYED TASKS 

		$data['1_5D'] = [];	

		$data['6_10D'] = [];

		$data['11_20D'] = [];

		$data['21_30D'] = [];

		$data['30_PLUSD'] = [];

		

		$taskList = [];

		foreach ($data['totalTask'] as $key => $task) {

			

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

				$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

				$unit = " days";

			}



			$task->taskDelayedBy = $taskDelayedBy;

			// echo "taskDelayedBy  ".$taskDelayedBy.":::: diffrenceInProgress ".$diffrenceInProgress."<br/>";

			if($task->taskDelayedBy>0 && $task->taskDelayedBy<=5 && $diffrenceInProgress>0){

				$task->currentTaskStatus = "1_5D";

				$task->color = getStatusColorDelayed("1_5D");

				array_push($data['1_5D'], (array)$task);

			}else if($task->taskDelayedBy>5 && $task->taskDelayedBy<=10  && $diffrenceInProgress>0){

				$task->currentTaskStatus = "6_10D";

				$task->color = getStatusColorDelayed("6_10D");

				array_push($data['6_10D'], (array)$task);

			}else if($task->taskDelayedBy>10 && $task->taskDelayedBy<=20 && $diffrenceInProgress>0){

				$task->currentTaskStatus = "11_20D";

				$task->color = getStatusColorDelayed("11_20D");

				array_push($data['11_20D'], (array)$task);

			}else if($task->taskDelayedBy>20 && $task->taskDelayedBy<=30 && $diffrenceInProgress>0){

				$task->currentTaskStatus = "21_30D";

				$task->color = getStatusColorDelayed("21_30D");

				array_push($data['21_30D'], (array)$task);

			}else if($task->taskDelayedBy>30  && $diffrenceInProgress>0){

				$task->currentTaskStatus = "30_PLUSD";

				$task->color = getStatusColorDelayed("30_PLUSD");

				array_push($data['30_PLUSD'], (array)$task);

			}



		}

		//print_data($data['1_5D']);

		$data['delayedPro'] = array();													

		$delayedPro = ['name' => "By 1 to 5 Days",'y' => count($data['1_5D']),'color' => getStatusColorDelayed("1_5D"), 'url' => base_url("dashboard/projectwisetaskdelayedtimeline/".encrypt('1_5D'))];

		array_push($data['delayedPro'], $delayedPro);

		$delayedPro = ['name' => "By 6 to 10 Days",'y' => count($data['6_10D']),'color' => getStatusColorDelayed("6_10D"),  'url' =>base_url("dashboard/projectwisetaskdelayedtimeline/".encrypt('6_10D'))];

		array_push($data['delayedPro'], $delayedPro);

		$delayedPro = ['name' => "By 11 to 20 Days",'y' => count($data['11_20D']),'color' => getStatusColorDelayed("11_20D"),'url' =>base_url("dashboard/projectwisetaskdelayedtimeline/".encrypt('11_20D'))];

		array_push($data['delayedPro'], $delayedPro);

		$delayedPro = ['name' => "By 21 to 30 Days",'y' => count($data['21_30D']),'color' => getStatusColorDelayed("21_30D"),'url' =>base_url("dashboard/projectwisetaskdelayedtimeline/".encrypt('21_30D'))];

		array_push($data['delayedPro'], $delayedPro);

		$delayedPro = ['name' => "More than 30 Days",'y' => count($data['30_PLUSD']),'color' => getStatusColorDelayed("30_PLUSD"),'url' =>base_url("dashboard/projectwisetaskdelayedtimeline/".encrypt('30_PLUSD'))];

		array_push($data['delayedPro'], $delayedPro);

		$data['total_delayedPro'] = (count($data['1_5D'])+count($data['6_10D'])+count($data['11_20D'])+count($data['21_30D'])+count($data['30_PLUSD']));	

		// echo count($data['totalTask']);

		// echo "<pre>";

		// print_r($data['delayedPro']);exit;

		## DELAYED TASK

		

		$data['projectPhysicalProgress'] = $this->projectPhysicalProgress();

		

		## unset filtered project id from session here

		$_SESSION['filter_project_id']='';

		unset($_SESSION['filter_project_id']);

		$data['activities_images'] = $this->DashboardActivityImageSlider(0,20);

		$this->load->view('DashboardReportingView', $data);

	}

	

	

	public function ProjectWiseTaskDelayed(){

		$task_status = $this->uri->segment(3);

		$requestStatus = $task_status = decrypt($task_status);

	

		$data=array();

		$filter_project_id='';

		if(isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id']!=''){ $filter_project_id = $_SESSION['filter_project_id'];}

		$data['task_color'] = '#556ee6';

		if($filter_project_id!=""){

			$cond = ["project_task_parent_id" => 0, "project_id" => $filter_project_id, "task_delete_status" => "no"];

		}else{

			$cond = ["project_task_parent_id" => 0, "task_delete_status" => "no"];

		}

		$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*',$cond);	

		

		$data['1_5D'] = [];	

		$data['6_10D'] = [];

		$data['11_20D'] = [];

		$data['21_30D'] = [];

		$data['30_PLUSD'] = [];



		foreach ($totalTaskArr as $key => $task) {

			// $_SESSION['task_ids'] = array();

			// $childids = $this->CustomMdl->all_sub_tasks_ids($task->project_task_id);

			// if(!empty($childids)){

			// 	## TOTAL DAYS OF CHILD ITEMS

			// 	$ids = '(' . implode(',', $childids) .')';

			// 	## TOTAL DAYS OF CHILD ITEMS

			// 	$sql = "SELECT AVG(activity_progress) as progress FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_task_id IN ".$ids;

			// 	$records = $this->CustomMdl->rawQuery($sql);

			// 	if(count($records)){

			// 		$task->progress = ($records[0]['progress']) ? round($records[0]['progress']) : 0;

			// 	}else{

			// 		$task->progress = 0;

			// 	}

				

				

			// 	$hasSubChild = $this->CommonMdl->getResult('tbl_project_task', '*', array('project_task_parent_id' => $task->project_task_id, 'task_delete_status' => 'no'));

			// 	//print_r($hasSubChild);exit;

			// 	$hasActivity = $this->CommonMdl->getResult('tbl_project_task_activity', '*', array('project_task_id' => $task->project_task_id, 'activity_delete_status' => 'no'));

			// 	$sql = "SELECT * FROM tbl_project_task WHERE task_delete_status='no' AND project_task_id IN ".$ids;

			// 	$hasSubChild = $this->CustomMdl->rawQuery($sql);

			

			// 	$totalDays = 0;

			// 	foreach ($hasSubChild as $key => $child) {

			// 		$totalDays = $totalDays + getDaysBetween2Dates($child['task_start_date'], $child['task_end_date']);

			// 	}

			// 	$sql = "SELECT * FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_task_id IN ".$ids;

			// 	$hasActivity = $this->CustomMdl->rawQuery($sql);

			// 	//CHILD TASKS OR ACTIVITY

			// 	$totalWeightageProgress = 0;

			// 	foreach ($hasSubChild as $key => $child) {

			// 		$_SESSION['task_ids'] = array();

			// 		$leastLevelChildids = $this->CustomMdl->all_sub_tasks_ids($child['project_task_id']);

					

			// 		$leastLevelIds = '(' . implode(',', $leastLevelChildids) .')';

			// 		$sql = "SELECT *, AVG(activity_progress) as progress, MAX(activity_completed_on) as completed_date FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_task_id IN ".$leastLevelIds;

			// 		$records = $this->CustomMdl->rawQuery($sql);

			// 		if(count($records)){

			// 			$lastAVG = ($records[0]['progress']) ? round($records[0]['progress']) : 0;

			// 			$child['completed_date'] = $records[0]['completed_date'];

			// 		}else{

			// 			$lastAVG = 0;

			// 			$child['completed_date'] = "";

			// 		}

			// 		$child['actualProgress'] = $lastAVG;

			// 		//echo "<br/>";

			// 		$daysToComplete = getDaysBetween2Dates($child['task_start_date'], $child['task_end_date']);

			// 		$weightage = ($daysToComplete/$totalDays);

			// 		$child['weightage'] = $weightage;

			// 		$child['weightageProgress'] = $child['actualProgress'] * $weightage;

			// 		$totalWeightageProgress = $totalWeightageProgress + $child['weightageProgress'];



			// 		## STATUS OF TASK

			// 	}

			// 	$task->progress = ($totalWeightageProgress) ? $totalWeightageProgress : $task->progress;

			// 	## CALCULATION OF REQUIRED %

			// 	$avgWeightageProgress = ($totalWeightageProgress) ? $totalWeightageProgress : 0;

			// 	## CALCULATION OF REQUIRED %

				

				

			// 	## CALCULATION OF REQUIRED %

			// 	$daysDiffWithEndDate = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);

			// 	$daysDiffWithCurrentDate = getDaysBetween2Dates($task->task_start_date, date('Y-m-d'));

			// 	$percentageRequiredInOneDay = 0;

			// 	if($daysDiffWithEndDate){

			// 		$percentageRequiredInOneDay = 100/$daysDiffWithEndDate;

			// 	}

			// 	$requiredPercentage = (round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2)>100) ? 100 : round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2);

			// 	//echo $child->actualProgress;exit;

			// 	$task->requiredPercentage = $requiredPercentage = ($requiredPercentage<0) ? 0 : $requiredPercentage;



			// 	$task->diffrenceInProgress = $diffrenceInProgress = round(($requiredPercentage - $task->progress), 2);

			// 	$daysDelayedOrBefore = 0;

			// 	if($percentageRequiredInOneDay){

			// 		$daysDelayedOrBefore = ceil($diffrenceInProgress/$percentageRequiredInOneDay);

			// 	}

			// 	$taskDelayedBy = 0;

			// 	if($daysDelayedOrBefore>0){

			// 		$delayedByLabel = "Delayed by :";

			// 		$taskDelayedBy = $daysDelayedOrBefore;

			// 		$unit = " days";

			// 	}else{

			// 		$delayedByLabel = "Ahead by :";

			// 		$taskDelayedBy = $daysDelayedOrBefore * (-1);

			// 		$unit = " days";

			// 	}

			// 	$task->taskDelayedBy = $taskDelayedBy;

				



				// if($task->taskDelayedBy>0 && $task->taskDelayedBy<=5){

				// 	$task->currentTaskStatus = "1_5D";

				// 	$task->color = getStatusColorDelayed("1_5D");

				// 	array_push($data['1_5D'], (array)$task);

				// }else if($task->taskDelayedBy>5 && $task->taskDelayedBy<=10){

				// 	$task->currentTaskStatus = "6_10D";

				// 	$task->color = getStatusColorDelayed("6_10D");

				// 	array_push($data['6_10D'], (array)$task);

				// }else if($task->taskDelayedBy>10 && $task->taskDelayedBy<=20){

				// 	$task->currentTaskStatus = "11_20D";

				// 	$task->color = getStatusColorDelayed("11_20D");

				// 	array_push($data['11_20D'], (array)$task);

				// }else if($task->taskDelayedBy>20 && $task->taskDelayedBy<=30){

				// 	$task->currentTaskStatus = "21_30D";

				// 	$task->color = getStatusColorDelayed("21_30D");

				// 	array_push($data['21_30D'], (array)$task);

				// }else if($task->taskDelayedBy>30){

				// 	$task->currentTaskStatus = "30_PLUSD";

				// 	$task->color = getStatusColorDelayed("30_PLUSD");

				// 	array_push($data['30_PLUSD'], (array)$task);

				// }

				

			// }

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

				$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

				$unit = " days";

			}



			$task->taskDelayedBy = $taskDelayedBy;

			if($task->taskDelayedBy>0 && $task->taskDelayedBy<=5 && $diffrenceInProgress>0){

				$task->currentTaskStatus = "1_5D";

				$task->color = getStatusColorDelayed("1_5D");

				array_push($data['1_5D'], (array)$task);

			}else if($task->taskDelayedBy>5 && $task->taskDelayedBy<=10 && $diffrenceInProgress>0){

				$task->currentTaskStatus = "6_10D";

				$task->color = getStatusColorDelayed("6_10D");

				array_push($data['6_10D'], (array)$task);

			}else if($task->taskDelayedBy>10 && $task->taskDelayedBy<=20 && $diffrenceInProgress>0){

				$task->currentTaskStatus = "11_20D";

				$task->color = getStatusColorDelayed("11_20D");

				array_push($data['11_20D'], (array)$task);

			}else if($task->taskDelayedBy>20 && $task->taskDelayedBy<=30 && $diffrenceInProgress>0){

				$task->currentTaskStatus = "21_30D";

				$task->color = getStatusColorDelayed("21_30D");

				array_push($data['21_30D'], (array)$task);

			}else if($task->taskDelayedBy>30 && $diffrenceInProgress>0){

				$task->currentTaskStatus = "30_PLUSD";

				$task->color = getStatusColorDelayed("30_PLUSD");

				array_push($data['30_PLUSD'], (array)$task);

			}

		}

		

		switch ($task_status) {

			case '1_5D':

				$color = getStatusColorDelayed("1_5D");

				$task_status = "Delayed By 1 to 5 Days";

				break;

			case '6_10D':

				$color = getStatusColorDelayed("6_10D");

				$task_status = "Delayed By 6 to 10 Days";

				break;

			case '11_20D':

				$color = getStatusColorDelayed("11_20D");

				$task_status = "Delayed By 11 to 20 Days";

				break;

			case '21_30D':

				$color = getStatusColorDelayed("21_30D");

				$task_status = "Delayed By 21 to 30 Days";

				break;

			case '30_PLUSD':

				$color = getStatusColorDelayed("30_PLUSD");

				$task_status = "More than 30 Days";

				break;

		}

		

		// print_r($delayedTaskArr); die;

		

		$data['task_data'] = $data[$requestStatus];

		$data['task_status'] = $task_status;

		$data['task_color'] = $color;

		$data['project_list'] =  $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));

		

		$this->load->view('DashboardProjectDelayed', $data);

	}



	public function StageWiseTaskDelayed(){

		$task_status = $this->uri->segment(3);

		$project_id = $this->uri->segment(4);

		$requestStatus = $task_status = decrypt($task_status);

		$data=array();

		$filter_project_id='';

		if(@$task_status!='' && $project_id!=''){

			if(isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id']!=''){ $filter_project_id = $_SESSION['filter_project_id'];}

			$data['task_color'] = '#556ee6';

			if($filter_project_id!=""){

				$cond = ["project_task_parent_id" => 0, "project_id" => $filter_project_id, "task_delete_status" => "no"];

			}else{

				$cond = ["project_task_parent_id" => 0,"project_id" => $project_id, "task_delete_status" => "no"];

			}

			$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*',$cond);	

			$data['projectT'] = $this->CommonMdl->getRow('tbl_project', '*',['project_id' => $project_id]);	

			

			$data['1_5D'] = [];	

			$data['6_10D'] = [];

			$data['11_20D'] = [];

			$data['21_30D'] = [];

			$data['30_PLUSD'] = [];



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

					$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

					$unit = " days";

				}



				$task->taskDelayedBy = $taskDelayedBy;

				if($task->taskDelayedBy>0 && $task->taskDelayedBy<=5 && $diffrenceInProgress>0){

					$task->currentTaskStatus = "1_5D";

					$task->color = getStatusColorDelayed("1_5D");

					array_push($data['1_5D'], (array)$task);

				}else if($task->taskDelayedBy>5 && $task->taskDelayedBy<=10 && $diffrenceInProgress>0){

					$task->currentTaskStatus = "6_10D";

					$task->color = getStatusColorDelayed("6_10D");

					array_push($data['6_10D'], (array)$task);

				}else if($task->taskDelayedBy>10 && $task->taskDelayedBy<=20 && $diffrenceInProgress>0){

					$task->currentTaskStatus = "11_20D";

					$task->color = getStatusColorDelayed("11_20D");

					array_push($data['11_20D'], (array)$task);

				}else if($task->taskDelayedBy>20 && $task->taskDelayedBy<=30 && $diffrenceInProgress>0){

					$task->currentTaskStatus = "21_30D";

					$task->color = getStatusColorDelayed("21_30D");

					array_push($data['21_30D'], (array)$task);

				}else if($task->taskDelayedBy>30 && $diffrenceInProgress>0){

					$task->currentTaskStatus = "30_PLUSD";

					$task->color = getStatusColorDelayed("30_PLUSD");

					array_push($data['30_PLUSD'], (array)$task);

				}

			}

		

			switch ($task_status) {

				case '1_5D':

					$color = getStatusColorDelayed("1_5D");

					$task_status = "By 1 to 5 Days";

					break;

				case '6_10D':

					$color = getStatusColorDelayed("6_10D");

					$task_status = "By 6 to 10 Days";

					break;

				case '11_20D':

					$color = getStatusColorDelayed("11_20D");

					$task_status = "By 11 to 20 Days";

					break;

				case '21_30D':

					$color = getStatusColorDelayed("21_30D");

					$task_status = "By 21 to 30 Days";

					break;

				case '30_PLUSD':

					$color = getStatusColorDelayed("30_PLUSD");

					$task_status = "More than 30 Days";

					break;

			}

			

			$data['task_status'] = $task_status;

			$data['task_data'] = $data[$requestStatus];			

			$data['project_id'] = $project_id;

			$data['task_color'] = $color;

			$data['stage_list'] = $this->CommonMdl->getResult('tbl_project_stage',$clms='*',array('stage_status'=>1));

			// echo "<pre>";

			//print_data($data['task_data']); die;

			$this->load->view('StageWiseTaskDelayed', $data);

		}else{

			redirect('/dashboard/dashboardreporting');

		}

	}



	public function TrackWiseTaskDelayed(){

		$task_status = $this->uri->segment(3);

		$project_id = $this->uri->segment(4);

		$requestStatus = $task_status = decrypt($task_status);

		$data=array();

		$filter_project_id='';

		if(@$task_status!='' && $project_id!=''){

			if(isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id']!=''){ $filter_project_id = $_SESSION['filter_project_id'];}

			$data['task_color'] = '#556ee6';

			if($filter_project_id!=""){

				$cond = ["project_task_parent_id" => 0, "project_id" => $filter_project_id, "task_delete_status" => "no"];

			}else{

				$cond = ["project_task_parent_id" => 0, "project_id" => $project_id, "task_delete_status" => "no"];

			}

			//print_data($cond);

			$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*',$cond);	

			$data['projectT'] = $this->CommonMdl->getRow('tbl_project', '*',['project_id' => $project_id]);	

			

			$data['1_5D'] = [];	

			$data['6_10D'] = [];

			$data['11_20D'] = [];

			$data['21_30D'] = [];

			$data['30_PLUSD'] = [];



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

					$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

					$unit = " days";

				}



				$task->taskDelayedBy = $taskDelayedBy;

				if($task->taskDelayedBy>0 && $task->taskDelayedBy<=5 && $diffrenceInProgress>0){

					$task->currentTaskStatus = "1_5D";

					$task->color = getStatusColorDelayed("1_5D");

					array_push($data['1_5D'], (array)$task);

				}else if($task->taskDelayedBy>5 && $task->taskDelayedBy<=10 && $diffrenceInProgress>0){

					$task->currentTaskStatus = "6_10D";

					$task->color = getStatusColorDelayed("6_10D");

					array_push($data['6_10D'], (array)$task);

				}else if($task->taskDelayedBy>10 && $task->taskDelayedBy<=20 && $diffrenceInProgress>0){

					$task->currentTaskStatus = "11_20D";

					$task->color = getStatusColorDelayed("11_20D");

					array_push($data['11_20D'], (array)$task);

				}else if($task->taskDelayedBy>20 && $task->taskDelayedBy<=30 && $diffrenceInProgress>0){

					$task->currentTaskStatus = "21_30D";

					$task->color = getStatusColorDelayed("21_30D");

					array_push($data['21_30D'], (array)$task);

				}else if($task->taskDelayedBy>30 && $diffrenceInProgress>0){

					$task->currentTaskStatus = "30_PLUSD";

					$task->color = getStatusColorDelayed("30_PLUSD");

					array_push($data['30_PLUSD'], (array)$task);

				}

			}

		

			switch ($task_status) {

				case '1_5D':

					$color = getStatusColorDelayed("1_5D");

					$task_status = "By 1 to 5 Days";

					break;

				case '6_10D':

					$color = getStatusColorDelayed("6_10D");

					$task_status = "By 6 to 10 Days";

					break;

				case '11_20D':

					$color = getStatusColorDelayed("11_20D");

					$task_status = "By 11 to 20 Days";

					break;

				case '21_30D':

					$color = getStatusColorDelayed("21_30D");

					$task_status = "By 21 to 30 Days";

					break;

				case '30_PLUSD':

					$color = getStatusColorDelayed("30_PLUSD");

					$task_status = "More than 30 Days";

					break;

			}

			

			$data['task_status'] = $task_status;

			$data['task_data'] = $data[$requestStatus];			

			$data['project_id'] = $project_id;

			$data['task_color'] = $color;

			$data['track_list'] = $this->CommonMdl->getResult('tbl_project_track',$clms='*',array('project_id'=>$project_id));

			// echo "<pre>";

			// print_r($data); die;

			$this->load->view('DashboardTrackDelayed', $data);

		}else{

			redirect('/dashboard/dashboardreporting');

		}

	}



	

	

	public function DashboardReportingAjaxReq(){

		$data=array();

		$project_id = trim($this->input->post('project_id'));

		unset($_SESSION['SEP_CASE']);

		if($project_id!=''){

			$_SESSION['filter_project_id'] = $project_id;

			## PHYSICAL PROGRESS

			$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*',["project_task_parent_id" => 0, "project_id" => $project_id, "task_delete_status" => "no"]);	

			// echo "<pre>";

			// print_r($data['totalTask']);exit;

			$not_startedTaskArr = [];	

			$on_timeTaskArr = [];	

			$completedTaskArr = [];	

			$delayedTaskArr = [];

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

					$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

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

					array_push($on_timeTaskArr, (array)$task);

				}

			}



			// if($key==3)

			// 	print_data($task);

			$totalTask = count($totalTaskArr);

			$not_startedTask = count($not_startedTaskArr);

			$on_timeTask = count($on_timeTaskArr);

			$completedTask = count($completedTaskArr);

			//$on_timeTask = ($on_timeTask-$completedTask);

			$delayedTask = count($delayedTaskArr);

			

			$graphData = array();

		   	## push not started task data

			$baseUrl = base_url('dashboard/projectreportingtimeline/');

			

			$percentage_Completed = ($totalTask) ? round(($not_startedTask/$totalTask) * 100) : 0;

			$name = 'Not Started '.$not_startedTask;

			$total = $not_startedTask;

			$completed = array(

			   'name' => $name,

			   'total1' => $totalTask,

			   'y' => $percentage_Completed,

			   'url' => $baseUrl.'notstart',

			   'total_records' => "<b>Total not started task: ".$total."</b>",

			   'total_records_current' => $total,

			   'color' => "#a7a7a7"

			);

			array_push($graphData, $completed);

		   

		   $percentage_Completed = ($totalTask) ? round(($on_timeTask/$totalTask) * 100) : 0;

		   $name = 'On Time Task '.$on_timeTask;

		   $total = $on_timeTask;

		   $completed = array(

			   'name' => $name,

			   'total1' => $totalTask,

			   'y' => $percentage_Completed,

			   'url' => $baseUrl.'ontime',

			   'total_records' => "<b>Total on track task: ".$total."</b>",

			   'total_records_current' => $total,

			   'color' => "#546de4"

		   );

		   array_push($graphData, $completed);

		   

		   

		   $percentage_Completed = ($totalTask) ? round(($delayedTask/$totalTask) * 100) : 0;

		   $name = 'Delayed Task '.$delayedTask;

		   $total = $delayedTask;

		   $delayed = array(

			   'name' => $name,

			   'total1' => $totalTask,

			   'y' => $percentage_Completed,

			   'url' => $baseUrl.'delayed',

			   'total_records' => "<b>Total delayed : ".$total."</b>",

			   'total_records_current' => $total,

			   'color' => "#fa6f57"

		   );

		   array_push($graphData, $delayed);

		   

		   $percentage_Completed = ($totalTask) ? round(($completedTask/$totalTask) * 100) : 0;

		   $name = 'Completed Tasks '.$completedTask;

		   $total = $completedTask;

		   $completed = array(

			   'name' => $name,

			   'total1' => $totalTask,

			   'y' => $percentage_Completed,

			   'url' => $baseUrl.'completed',

			   'total_records' => "<b>Total completed : ".$total."</b>",

			   'total_records_current' => $total,

			   'color' => "#8eb15a"

		   );

		   array_push($graphData, $completed);

		   //$graphRecords = json_encode($graphData);

		   $data['totalTask'] = $totalTask;

		   $data['graphRecords'] = $graphData;

		   ## PHYSICAL PROGRESS

		   

		   ## LAST MODIFIED ACTIVITY IMAGES 

		  	$activity_limit = 20;

		  	$data['activity_image_slider'] =  $this->DashboardActivityImageSlider($project_id,$activity_limit);

		  	// print_data($data['activity_image_slider']);

		  	$data['last_modified_activity_count'] =  count($this->CommonMdl->getLastUpdateImgtwoactivity($project_id,$activity_limit));

		   ## LAST MODIFIED ACTIVITY IMAGES



		   ##BOX TASK-ACTIVITY COUNT

			$box['taskArr']=$graphData;

			$box['box_task_activity'] = $this->TotalActivityCountAjax($project_id);

			$box['box_task_activity_critical'] = $this->TotalActivityCountAjaxCritical($project_id);

		  // $box['activity_details']=$graphData

			$data['box_task_activity'] = $this->load->view('ajax/DashboardBoxAjax',$box,true);

			##BOX TASK-ACTIVITY COUNT



		   	## PERCENTAGE PROGRESS

			$data['0_10P'] = [];	

			$data['11_20P'] = [];

			$data['21_30P'] = [];

			$data['31_40P'] = [];

			$data['41_50P'] = [];

			$data['51_60P'] = [];

			$data['61_70P'] = [];

			$data['71_80P'] = [];

			$data['81_90P'] = [];

			$data['91_100P'] = [];

			$taskList = [];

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

					$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

					$unit = " days";

				}



				$task->taskDelayedBy = $taskDelayedBy;



				if($task->progress<11){

					$task->currentTaskStatus = "completed";

					$task->color = getStatusColor("completed");

					array_push($data['0_10P'], (array)$task);

				}else if($task->progress>=11 && $task->progress<21){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					array_push($data['11_20P'], (array)$task);

				}else if($task->progress>=21 && $task->progress<31){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['21_30P'], (array)$task);

				}else if($task->progress>=31 && $task->progress<41){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['31_40P'], (array)$task);

				}else if($task->progress>=41 && $task->progress<51){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['41_50P'], (array)$task);

				}else if($task->progress>=51 && $task->progress<61){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['51_60P'], (array)$task);

				}else if($task->progress>=61 && $task->progress<71){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['61_70P'], (array)$task);

				}else if($task->progress>=71 && $task->progress<81){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['71_80P'], (array)$task);

				}else if($task->progress>=81 && $task->progress<91){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['81_90P'], (array)$task);

				}else{

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					array_push($data['91_100P'], (array)$task);

				}

			}

			$data['percentagePro'] = array();

			$data['percentagePro'] = array();

			$percentagePro = ['name' => "0-10%",'y' => count($data['0_10P']),'color' => getStatusColorPer("0_10P"), 'url' => base_url("dashboard/projectpercentagereportingtimeline/".encrypt('0_10P'))];

			array_push($data['percentagePro'], $percentagePro);

			$percentagePro = ['name' => "11-20%",'y' => count($data['11_20P']),'color' => getStatusColorPer("11_20P"),  'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('11_20P'))];

			array_push($data['percentagePro'], $percentagePro);

			$percentagePro = ['name' => "21-30%",'y' => count($data['21_30P']),'color' => getStatusColorPer("21_30P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('21_30P'))];

			array_push($data['percentagePro'], $percentagePro);

			$percentagePro = ['name' => "31-40%",'y' => count($data['31_40P']),'color' => getStatusColorPer("31_40P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('31_40P'))];

			array_push($data['percentagePro'], $percentagePro);

			$percentagePro = ['name' => "41-50%",'y' => count($data['41_50P']),'color' => getStatusColorPer("41_50P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('41_50P'))];

			array_push($data['percentagePro'], $percentagePro);

			$percentagePro = ['name' => "51-60%",'y' => count($data['51_60P']),'color' => getStatusColorPer("51_60P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('51_60P'))];

			array_push($data['percentagePro'], $percentagePro);

			$percentagePro = ['name' => "61-70%",'y' => count($data['61_70P']),'color' => getStatusColorPer("61_70P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('61_70P'))];

			array_push($data['percentagePro'], $percentagePro);

			$percentagePro = ['name' => "71-80%",'y' => count($data['71_80P']),'color' => getStatusColorPer("71_80P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('71_80P'))];

			array_push($data['percentagePro'], $percentagePro);

			$percentagePro = ['name' => "81-90%",'y' => count($data['81_90P']),'color' => getStatusColorPer("81_90P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('81_90P'))];

			array_push($data['percentagePro'], $percentagePro);

			$percentagePro = ['name' => "91-100%",'y' => count($data['91_100P']),'color' => getStatusColorPer("91_100P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('91_100P'))];

			array_push($data['percentagePro'], $percentagePro);

				// echo "<pre>";

				// print_r($data['percentagePro']);exit;

				## PERCENTAGE PROGRESS

			## LAST MODIFIED PROGRESS

			$data['LAST24'] = [];	

			$data['LAST7'] = [];

			$data['LAST15'] = [];

			$data['LAST30'] = [];

			$data['LAST30PLUS'] = [];

			$data['total_activites'] = $this->CommonMdl->getResult('tbl_project_task_activity', '*', ['activity_delete_status' => 'no', 'project_id' => $project_id]);

			foreach ($data['total_activites'] as $key => $activity) {			

				$current_date = date('Y-m-d');

				$lastModifiedInDays = lastModifiedInDay($activity->updated_on, $current_date);

				$activity->lastModifiedInDays = $lastModifiedInDays;

				if($lastModifiedInDays<=1){

					$activity->currentTaskStatus = "LAST24";

					$activity->color = getStatusColorModified("completed");

					array_push($data['LAST24'], (array)$activity);

				}else if($lastModifiedInDays>1 && $lastModifiedInDays<=7){

					$activity->currentTaskStatus = "LAST7";

					$activity->color = getStatusColorModified("LAST7");

					array_push($data['LAST7'], (array)$activity);

				}else if($lastModifiedInDays>7 && $lastModifiedInDays<=15){

					$activity->currentTaskStatus = "LAST15";

					$activity->color = getStatusColorModified("LAST15");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['LAST15'], (array)$activity);

				}else if($lastModifiedInDays>15 && $lastModifiedInDays<=30){

					$activity->currentTaskStatus = "LAST30";

					$activity->color = getStatusColorModified("LAST30");

					array_push($data['LAST30'], (array)$activity);

				}else if($lastModifiedInDays>30){

					$activity->currentTaskStatus = "LAST30PLUS";

					$activity->color = getStatusColorModified("LAST30PLUS");

					array_push($data['LAST30PLUS'], (array)$activity);

				}

				

			}

			$data['lastModifiedInDays'] = array();

			$percentagePro = ['name' => "In Last 24 Hours",'y' => count($data['LAST24']),'color' => getStatusColorModified("LAST24"), 'url' => base_url("dashboard/projectwisetaskmodified/".encrypt('LAST24'))];

			array_push($data['lastModifiedInDays'], $percentagePro);

			$percentagePro = ['name' => "In Last 2 to 7 Days",'y' => count($data['LAST7']),'color' => getStatusColorModified("LAST7"),  'url' =>base_url("dashboard/projectwisetaskmodified/".encrypt('LAST7'))];

			array_push($data['lastModifiedInDays'], $percentagePro);

			$percentagePro = ['name' => "In Last 8 to 15 Days",'y' => count($data['LAST15']),'color' => getStatusColorModified("LAST15"),'url' =>base_url("dashboard/projectwisetaskmodified/".encrypt('LAST15'))];

			array_push($data['lastModifiedInDays'], $percentagePro);

			$percentagePro = ['name' => "In Last 16 to 30 Days",'y' => count($data['LAST30']),'color' => getStatusColorModified("LAST30"),'url' =>base_url("dashboard/projectwisetaskmodified/".encrypt('LAST30'))];

			array_push($data['lastModifiedInDays'], $percentagePro);

			$percentagePro = ['name' => "More Than 30 Days",'y' => count($data['LAST30PLUS']),'color' => getStatusColorModified("LAST30PLUS"),'url' =>base_url("dashboard/projectwisetaskmodified/".encrypt('LAST30PLUS'))];

			array_push($data['lastModifiedInDays'], $percentagePro);

			$data['total_activites'] = count($data['total_activites']);

			

			

			## DELAYED TASKS 

				$data['1_5D'] = [];	

				$data['6_10D'] = [];

				$data['11_20D'] = [];

				$data['21_30D'] = [];

				$data['30_PLUSD'] = [];

				

				$taskList = [];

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

						$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

						$unit = " days";

					}



					$task->taskDelayedBy = $taskDelayedBy;

					if($task->taskDelayedBy>0 && $task->taskDelayedBy<=5 && $diffrenceInProgress>0){

						$task->currentTaskStatus = "1_5D";

						$task->color = getStatusColorDelayed("1_5D");

						array_push($data['1_5D'], (array)$task);

					}else if($task->taskDelayedBy>5 && $task->taskDelayedBy<=10 && $diffrenceInProgress>0){

						$task->currentTaskStatus = "6_10D";

						$task->color = getStatusColorDelayed("6_10D");

						array_push($data['6_10D'], (array)$task);

					}else if($task->taskDelayedBy>10 && $task->taskDelayedBy<=20 && $diffrenceInProgress>0){

						$task->currentTaskStatus = "11_20D";

						$task->color = getStatusColorDelayed("11_20D");

						array_push($data['11_20D'], (array)$task);

					}else if($task->taskDelayedBy>20 && $task->taskDelayedBy<=30 && $diffrenceInProgress>0){

						$task->currentTaskStatus = "21_30D";

						$task->color = getStatusColorDelayed("21_30D");

						array_push($data['21_30D'], (array)$task);

					}else if($task->taskDelayedBy>30 && $diffrenceInProgress>0){

						$task->currentTaskStatus = "30_PLUSD";

						$task->color = getStatusColorDelayed("30_PLUSD");

						array_push($data['30_PLUSD'], (array)$task);

					}

				}

				

				$data['delayedPro'] = array();				

				$delayedPro = ['name' => "By 1 to 5 Days",'y' => count($data['1_5D']),'color' => getStatusColorDelayed("1_5D"), 'url' => base_url("dashboard/projectwisetaskdelayedtimeline/".encrypt('1_5D'))];

				array_push($data['delayedPro'], $delayedPro);

				$delayedPro = ['name' => "By 6 to 10 Days",'y' => count($data['6_10D']),'color' => getStatusColorDelayed("6_10D"),  'url' =>base_url("dashboard/projectwisetaskdelayedtimeline/".encrypt('6_10D'))];

				array_push($data['delayedPro'], $delayedPro);

				$delayedPro = ['name' => "By 11 to 20 Days",'y' => count($data['11_20D']),'color' => getStatusColorDelayed("11_20D"),'url' =>base_url("dashboard/projectwisetaskdelayedtimeline/".encrypt('11_20D'))];

				array_push($data['delayedPro'], $delayedPro);

				$delayedPro = ['name' => "By 21 to 30 Days",'y' => count($data['21_30D']),'color' => getStatusColorDelayed("21_30D"),'url' =>base_url("dashboard/projectwisetaskdelayedtimeline/".encrypt('21_30D'))];

				array_push($data['delayedPro'], $delayedPro);

				$delayedPro = ['name' => "More than 30 Days",'y' => count($data['30_PLUSD']),'color' => getStatusColorDelayed("30_PLUSD"),'url' =>base_url("dashboard/projectwisetaskdelayedtimeline/".encrypt('30_PLUSD'))];

				array_push($data['delayedPro'], $delayedPro);

				$data['total_delayedPro'] = (count($data['1_5D'])+count($data['6_10D'])+count($data['11_20D'])+count($data['21_30D'])+count($data['30_PLUSD']));	

		

			$box['box_track'] = $this->TotalTrackWiseSnapshot($project_id);

			$box['box_task_dependency'] = $this->TotalDependentAjax($project_id);

			$box['box_task_dependency_reverse'] = $this->TotalDependentReverseAjax($project_id);

			$data['box_task_activity'] = $this->load->view('ajax/DashboardBoxAjax',$box,true);



					## LAST MODIFIED ACTIVITY IMAGES 

		  	$activity_limit = 20;

		  	$data['activity_image_slider'] =  $this->DashboardActivityImageSlider($project_id,$activity_limit);

		  	// print_data($data['activity_image_slider']);

		  	$data['last_modified_activity_count'] =  count($this->CommonMdl->getLastUpdateImgtwoactivity(0,$activity_limit));

		   ## LAST MODIFIED ACTIVITY IMAGES

		  	$project = $this->CommonMdl->getRow('tbl_project', '*', ['project_type' => 'cv', 'project_id' => $project_id]);

		  	$data1['projectPhysicalProgressFilterData'] = projectSnapshot($project);

		  	$data1['projects'] = $this->dependentTasks();

		  	//print_data($data1['projectPhysicalProgressFilterData']);

		  	$data['projectPhysicalProgressFilter'] = $this->load->view('ajax/AccordianAjax',$data1,true);

		   	echo json_encode($data); exit; 



			

		}else{

			

			$_SESSION['filter_project_id']='';

			unset($_SESSION['filter_project_id']);

			##BOX TASK-ACTIVITY COUNT

			$data['box_task_activity'] = '';

			##BOX TASK-ACTIVITY COUNT

			

			$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*',["project_task_parent_id" => 0,"task_delete_status" => "no"]);	

			// echo "<pre>";

			// print_r($data['totalTask']);exit;

			$not_startedTaskArr = [];	

			$on_timeTaskArr = [];	

			$completedTaskArr = [];	

			$delayedTaskArr = [];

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

					$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

					$unit = " days";

				}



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

					array_push($on_timeTaskArr, (array)$task);

				}

			}

			

			$totalTask = count($totalTaskArr);

			$not_startedTask = count($not_startedTaskArr);

			$on_timeTask = count($on_timeTaskArr);

			$completedTask = count($completedTaskArr);

			//$on_timeTask = ($on_timeTask-$completedTask);

			$delayedTask = count($delayedTaskArr);

			

				$baseUrl = base_url('dashboard/projectreportingtimeline/');

				$graphData = array();



			   ## push not started task data

			   $percentage_Completed = round(($not_startedTask/$totalTask) * 100);

			   $name = 'Not Started '.$not_startedTask;

			   $total = $not_startedTask;

			   $completed = array(

				   'name' => $name,

				   'total1' => $totalTask,

				   'y' => $percentage_Completed,

				   'url' => $baseUrl.'notstart',

				   'total_records' => "<b>Total not started task: ".$total."</b>",

				   'color' => "#a7a7a7"

			   );

			   array_push($graphData, $completed);

				

			   ## push ontime task data

			   $percentage_Completed = round(($on_timeTask/$totalTask) * 100);

			   $name = 'On Time Task '.$on_timeTask;

			   $total = $on_timeTask;

			   $completed = array(

				   'name' => $name,

				   'total1' => $totalTask,

				   'y' => $percentage_Completed,

				   'url' => $baseUrl.'ontime',

				   'total_records' => "<b>Total on track task: ".$total."</b>",

				   'color' => "#546de4"

			   );

			   array_push($graphData, $completed);

			   

			   

			   ## push delayed tasks data

			   $percentage_Completed = round(($delayedTask/$totalTask) * 100);

			   $name = 'Delayed Task '.$delayedTask;

			   $total = $delayedTask;

			   $delayed = array(

				   'name' => $name,

				   'total1' => $totalTask,

				   'y' => $percentage_Completed,

				   'url' => $baseUrl.'delayed',

				   'total_records' => "<b>Total delayed : ".$total."</b>",

				   'color' => "#fa6f57"

			   );

			   array_push($graphData, $delayed);

			   

			   ## push Completed task data

			   $percentage_Completed = round(($completedTask/$totalTask) * 100);

			   $name = 'Completed Tasks '.$completedTask;

			   $total = $completedTask;

			   $completed = array(

				   'name' => $name,

				   'total1' => $totalTask,

				   'y' => $percentage_Completed,

				   'url' => $baseUrl.'completed',

				   'total_records' => "<b>Total completed : ".$total."</b>",

				   'color' => "#8eb15a"

			   );

			   array_push($graphData, $completed);

			   //$graphRecords = json_encode($graphData);

			   $data['totalTask'] = $totalTask;

			   $data['graphRecords'] = $graphData;





			## PERCENTAGE PROGRESS

			$data['0_10P'] = [];	

			$data['11_20P'] = [];

			$data['21_30P'] = [];

			$data['31_40P'] = [];

			$data['41_50P'] = [];

			$data['51_60P'] = [];

			$data['61_70P'] = [];

			$data['71_80P'] = [];

			$data['81_90P'] = [];

			$data['91_100P'] = [];

			$taskList = [];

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

					$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

					$unit = " days";

				}



				$task->taskDelayedBy = $taskDelayedBy;



				if($task->progress<11){

					$task->currentTaskStatus = "completed";

					$task->color = getStatusColor("completed");

					array_push($data['0_10P'], (array)$task);

				}else if($task->progress>=11 && $task->progress<21){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					array_push($data['11_20P'], (array)$task);

				}else if($task->progress>=21 && $task->progress<31){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['21_30P'], (array)$task);

				}else if($task->progress>=31 && $task->progress<41){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['31_40P'], (array)$task);

				}else if($task->progress>=41 && $task->progress<51){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['41_50P'], (array)$task);

				}else if($task->progress>=51 && $task->progress<61){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['51_60P'], (array)$task);

				}else if($task->progress>=61 && $task->progress<71){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['61_70P'], (array)$task);

				}else if($task->progress>=71 && $task->progress<81){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['71_80P'], (array)$task);

				}else if($task->progress>=81 && $task->progress<91){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['81_90P'], (array)$task);

				}else{

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					array_push($data['91_100P'], (array)$task);

				}

			}

			$data['percentagePro'] = array();

			$data['percentagePro'] = array();

				$percentagePro = ['name' => "0-10%",'y' => count($data['0_10P']),'color' => getStatusColorPer("0_10P"), 'url' => base_url("dashboard/projectpercentagereportingtimeline/".encrypt('0_10P'))];

				array_push($data['percentagePro'], $percentagePro);

				$percentagePro = ['name' => "11-20%",'y' => count($data['11_20P']),'color' => getStatusColorPer("11_20P"),  'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('11_20P'))];

				array_push($data['percentagePro'], $percentagePro);

				$percentagePro = ['name' => "21-30%",'y' => count($data['21_30P']),'color' => getStatusColorPer("21_30P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('21_30P'))];

				array_push($data['percentagePro'], $percentagePro);

				$percentagePro = ['name' => "31-40%",'y' => count($data['31_40P']),'color' => getStatusColorPer("31_40P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('31_40P'))];

				array_push($data['percentagePro'], $percentagePro);

				$percentagePro = ['name' => "41-50%",'y' => count($data['41_50P']),'color' => getStatusColorPer("41_50P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('41_50P'))];

				array_push($data['percentagePro'], $percentagePro);

				$percentagePro = ['name' => "51-60%",'y' => count($data['51_60P']),'color' => getStatusColorPer("51_60P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('51_60P'))];

				array_push($data['percentagePro'], $percentagePro);

				$percentagePro = ['name' => "61-70%",'y' => count($data['61_70P']),'color' => getStatusColorPer("61_70P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('61_70P'))];

				array_push($data['percentagePro'], $percentagePro);

				$percentagePro = ['name' => "71-80%",'y' => count($data['71_80P']),'color' => getStatusColorPer("71_80P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('71_80P'))];

				array_push($data['percentagePro'], $percentagePro);

				$percentagePro = ['name' => "81-90%",'y' => count($data['81_90P']),'color' => getStatusColorPer("81_90P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('81_90P'))];

				array_push($data['percentagePro'], $percentagePro);

				$percentagePro = ['name' => "91-100%",'y' => count($data['91_100P']),'color' => getStatusColorPer("91_100P"),'url' =>base_url("dashboard/projectpercentagereportingtimeline/".encrypt('91_100P'))];

				array_push($data['percentagePro'], $percentagePro);



				## LAST MODIFIED PROGRESS

				$data['LAST24'] = [];	

				$data['LAST7'] = [];

				$data['LAST15'] = [];

				$data['LAST30'] = [];

				$data['LAST30PLUS'] = [];

				$data['total_activites'] = $this->CommonMdl->getResult('tbl_project_task_activity', '*', ['activity_delete_status' => 'no']);

				foreach ($data['total_activites'] as $key => $activity) {			

					$current_date = date('Y-m-d');

					$lastModifiedInDays = lastModifiedInDay($activity->updated_on, $current_date);

					$activity->lastModifiedInDays = $lastModifiedInDays;

					if($lastModifiedInDays<=1){

						$task->currentTaskStatus = "LAST24";

						$task->color = getStatusColorModified("completed");

						array_push($data['LAST24'], (array)$activity);

					}else if($lastModifiedInDays>1 && $lastModifiedInDays<=7){

						$task->currentTaskStatus = "LAST7";

						$task->color = getStatusColorModified("LAST7");

						array_push($data['LAST7'], (array)$activity);

					}else if($lastModifiedInDays>7 && $lastModifiedInDays<=15){

						$task->currentTaskStatus = "LAST15";

						$task->color = getStatusColorModified("LAST15");

						//array_push($data['delayedTaskArr'], (array)$task);

						array_push($data['LAST15'], (array)$activity);

					}else if($lastModifiedInDays>15 && $lastModifiedInDays<=30){

						$task->currentTaskStatus = "LAST30";

						$task->color = getStatusColorModified("LAST30");

						array_push($data['LAST30'], (array)$activity);

					}else if($lastModifiedInDays>30){

						$task->currentTaskStatus = "LAST30PLUS";

						$task->color = getStatusColorModified("LAST30PLUS");

						array_push($data['LAST30PLUS'], (array)$activity);

					}

					

				}

				$data['lastModifiedInDays'] = array();

				$data['total_activites'] = count($data['total_activites']);

				$percentagePro = ['name' => "In Last 24 Hours",'y' => count($data['LAST24']),'color' => getStatusColorModified("LAST24"), 'url' => base_url("dashboard/projectwisetaskmodified/".encrypt('LAST24')), 'total' => $data['total_activites']];

				array_push($data['lastModifiedInDays'], $percentagePro);

				$percentagePro = ['name' => "In Last 7 Days",'y' => count($data['LAST7']),'color' => getStatusColorModified("LAST7"),  'url' =>base_url("dashboard/projectwisetaskmodified/".encrypt('LAST7')), 'total' => $data['total_activites']];

				array_push($data['lastModifiedInDays'], $percentagePro);

				$percentagePro = ['name' => "In Last 15 Days",'y' => count($data['LAST15']),'color' => getStatusColorModified("LAST15"),'url' =>base_url("dashboard/projectwisetaskmodified/".encrypt('LAST15')), 'total' => $data['total_activites']];

				array_push($data['lastModifiedInDays'], $percentagePro);

				$percentagePro = ['name' => "In Last 30 Days",'y' => count($data['LAST30']),'color' => getStatusColorModified("LAST30"),'url' =>base_url("dashboard/projectwisetaskmodified/".encrypt('LAST30')), 'total' => $data['total_activites']];

				array_push($data['lastModifiedInDays'], $percentagePro);

				$percentagePro = ['name' => "More Than 30 Days",'y' => count($data['LAST30PLUS']),'color' => getStatusColorModified("LAST30PLUS"),'url' =>base_url("dashboard/projectwisetaskmodified/".encrypt('LAST30PLUS')), 'total' => $data['total_activites']];

				array_push($data['lastModifiedInDays'], $percentagePro);

				

	

	

				## DELAYED TASKS 

				$data['1_5D'] = [];	

				$data['6_10D'] = [];

				$data['11_20D'] = [];

				$data['21_30D'] = [];

				$data['30_PLUSD'] = [];

				

				$taskList = [];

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

						$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

						$unit = " days";

					}



					$task->taskDelayedBy = $taskDelayedBy;

					if($task->taskDelayedBy>0 && $task->taskDelayedBy<=5 && $diffrenceInProgress>0){

						$task->currentTaskStatus = "1_5D";

						$task->color = getStatusColorDelayed("1_5D");

						array_push($data['1_5D'], (array)$task);

					}else if($task->taskDelayedBy>5 && $task->taskDelayedBy<=10 && $diffrenceInProgress>0){

						$task->currentTaskStatus = "6_10D";

						$task->color = getStatusColorDelayed("6_10D");

						array_push($data['6_10D'], (array)$task);

					}else if($task->taskDelayedBy>10 && $task->taskDelayedBy<=20 && $diffrenceInProgress>0){

						$task->currentTaskStatus = "11_20D";

						$task->color = getStatusColorDelayed("11_20D");

						array_push($data['11_20D'], (array)$task);

					}else if($task->taskDelayedBy>20 && $task->taskDelayedBy<=30 && $diffrenceInProgress>0){

						$task->currentTaskStatus = "21_30D";

						$task->color = getStatusColorDelayed("21_30D");

						array_push($data['21_30D'], (array)$task);

					}else if($task->taskDelayedBy>30 && $diffrenceInProgress>0){

						$task->currentTaskStatus = "30_PLUSD";

						$task->color = getStatusColorDelayed("30_PLUSD");

						array_push($data['30_PLUSD'], (array)$task);

					}

				}

				

				$data['delayedPro'] = array();				

				$delayedPro = ['name' => "By 1 to 5 Days",'y' => count($data['1_5D']),'color' => getStatusColorDelayed("1_5D"), 'url' => base_url("dashboard/projectwisetaskdelayedtimeline/".encrypt('1_5D'))];

				array_push($data['delayedPro'], $delayedPro);

				$delayedPro = ['name' => "By 6 to 10 Days",'y' => count($data['6_10D']),'color' => getStatusColorDelayed("6_10D"),  'url' =>base_url("dashboard/projectwisetaskdelayedtimeline/".encrypt('6_10D'))];

				array_push($data['delayedPro'], $delayedPro);

				$delayedPro = ['name' => "By 11 to 20 Days",'y' => count($data['11_20D']),'color' => getStatusColorDelayed("11_20D"),'url' =>base_url("dashboard/projectwisetaskdelayedtimeline/".encrypt('11_20D'))];

				array_push($data['delayedPro'], $delayedPro);

				$delayedPro = ['name' => "By 21 to 30 Days",'y' => count($data['21_30D']),'color' => getStatusColorDelayed("21_30D"),'url' =>base_url("dashboard/projectwisetaskdelayedtimeline/".encrypt('21_30D'))];

				array_push($data['delayedPro'], $delayedPro);

				$delayedPro = ['name' => "More than 30 Days",'y' => count($data['30_PLUSD']),'color' => getStatusColorDelayed("30_PLUSD"),'url' =>base_url("dashboard/projectwisetaskdelayedtimeline/".encrypt('30_PLUSD'))];

				array_push($data['delayedPro'], $delayedPro);

				$data['total_delayedPro'] = (count($data['1_5D'])+count($data['6_10D'])+count($data['11_20D'])+count($data['21_30D'])+count($data['30_PLUSD']));	

		

				

						  	$activity_limit = 20;

		  	$data['activity_image_slider'] =  $this->DashboardActivityImageSlider(0,$activity_limit);

		  	// print_data($data['activity_image_slider']);

		  	$data['last_modified_activity_count'] =  count($this->CommonMdl->getLastUpdateImgtwoactivity(0,$activity_limit));

		   ## LAST MODIFIED ACTIVITY IMAGES

				

			   echo json_encode($data); exit; 

		   

		}			

		

			 

	}



	

	

	/************* Project wise report data  *****************/

	public function ProjectReporting(){

		$task_status = $this->uri->segment(3);

		$data=array();

		$filter_project_id='';

		if(isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id']!=''){ $filter_project_id = $_SESSION['filter_project_id'];}

		$data['task_color'] = '#556ee6';

		if($filter_project_id!=""){

			$cond = ["project_task_parent_id" => 0, "project_id" => $filter_project_id, "task_delete_status" => "no"];

		}else{

			$cond = ["project_task_parent_id" => 0, "task_delete_status" => "no"];

		}

		$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*',$cond);	

		//print_data($totalTaskArr)

		$not_startedTaskArr = [];	

		$on_timeTaskArr = [];	

		$completedTaskArr = [];	

		$delayedTaskArr = [];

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

				$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

				$unit = " days";

			}



			$task->taskDelayedBy = $taskDelayedBy;

			## CALCULATION OF REQUIRED %

			//print_data($task);

				$task->taskDelayedBy = $taskDelayedBy;

				## CALCULATION OF REQUIRED %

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

					array_push($delayedTaskArr, (array)$task);

					

				}else if($task->progress==0 && (strtotime($task->task_start_date) > strtotime($current_date))){

					$task->currentTaskStatus = "notstart";

					$task->color = getStatusColor("notstart");

					array_push($not_startedTaskArr, (array)$task);

					

				}else if($task->progress<100 && (strtotime($task->task_end_date) >= strtotime($current_date))){

					$task->currentTaskStatus = "ontime";

					$task->color = getStatusColor("ontime");

					array_push($on_timeTaskArr, (array)$task);

				}

		}

		if($task_status == 'notstart'){

			$data['task_status'] = 'Not Started';

			$data['task_color'] = getStatusColor("notstart");

			$data['task_data'] = $not_startedTaskArr;	

		}

		if($task_status == 'ontime'){

			$data['task_status'] = 'On Time';

			$data['task_color'] = getStatusColor("ontime");

			$data['task_data'] = $on_timeTaskArr;	

		}

		if($task_status == 'completed'){

			$data['task_status'] = 'Completed';

			$data['task_color'] = getStatusColor("completed");

			$data['task_data'] = $completedTaskArr;	

		}

		if($task_status == 'delayed'){

			$data['task_status'] = 'Delayed';

			$data['task_color'] = getStatusColor("delayed");

			$data['task_data'] = $delayedTaskArr;	

		}

		// echo "<pre>";

		// print_r($delayedTaskArr); die;

		$data['project_list'] =  $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));

		//print_data('project_list');

		$this->load->view('DashboardProjectView', $data);

	}

	

	## STAGE WISE  DATA

	public function StageReporting(){

		$task_status = $this->uri->segment(3);

		$project_id = $this->uri->segment(4);

		$filter_project_id='';

		if(isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id']!=''){ $filter_project_id = $_SESSION['filter_project_id'];}

		

		if(@$task_status!='' && $project_id!=''){		

			$filter_project_id='';

			$cond = ["project_task_parent_id" => 0, 'project_id' => $project_id, "task_delete_status" => "no"];

			$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*',$cond);	

			//echo "<pre>"; print_r($totalTaskArr); die;

			$data['projectT'] = $this->CommonMdl->getRow('tbl_project', '*',['project_id' => $project_id]);	

			$not_startedTaskArr = [];	

			$on_timeTaskArr = [];	

			$completedTaskArr = [];	

			$delayedTaskArr = [];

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

					$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

					$unit = " days";

				}

				$task->taskDelayedBy = $taskDelayedBy;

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

					array_push($delayedTaskArr, (array)$task);

					

				}else if($task->progress==0 && (strtotime($task->task_start_date) > strtotime($current_date))){

					$task->currentTaskStatus = "notstart";

					$task->color = getStatusColor("notstart");

					array_push($not_startedTaskArr, (array)$task);

					

				}else if($task->progress<100 && (strtotime($task->task_end_date) >= strtotime($current_date))){

					$task->currentTaskStatus = "ontime";

					$task->color = getStatusColor("ontime");

					array_push($on_timeTaskArr, (array)$task);

				}

			}

			//print_data($on_timeTaskArr);

			if($task_status == 'notstart'){

				$data['task_status'] = 'Not Started';

				$data['task_color'] = getStatusColor("notstart");

				$data['task_data'] = $not_startedTaskArr;	

			}

			if($task_status == 'ontime'){

				$data['task_status'] = 'On Time';

				$data['task_color'] = getStatusColor("ontime");

				$data['task_data'] = $on_timeTaskArr;	

			}

			if($task_status == 'completed'){

				$data['task_status'] = 'Completed';

				$data['task_color'] = getStatusColor("completed");

				$data['task_data'] = $completedTaskArr;	

			}

			if($task_status == 'delayed'){

				$data['task_status'] = 'Delayed';

				$data['task_color'] = getStatusColor("delayed");

				$data['task_data'] = $delayedTaskArr;	

			}

			

			$data['project_id'] = $project_id;

			$data['stage_list'] = $this->CommonMdl->getResult('tbl_project_stage',$clms='*',array('stage_status'=>1));

			// echo "<pre>";

			// print_r($data); die;

			$this->load->view('DashboardStageView', $data);

		}else{

			redirect('/dashboard/dashboardreporting');

		}

	}

	## STAGE WISE DATA

	

	/************* Track wise report data  *****************/



	public function TrackReporting(){

		$task_status = $this->uri->segment(3);

		$project_id = $this->uri->segment(4);

		$filter_project_id='';

		if(isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id']!=''){ $filter_project_id = $_SESSION['filter_project_id'];}

		

		if(@$task_status!='' && $project_id!=''){		

			$filter_project_id='';

			$cond = ["project_task_parent_id" => 0, 'project_id' => $project_id, "task_delete_status" => "no"];

			$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*',$cond);	

			//echo "<pre>"; print_r($totalTaskArr); die;

			$data['projectT'] = $this->CommonMdl->getRow('tbl_project', '*',['project_id' => $project_id]);	

			$not_startedTaskArr = [];	

			$on_timeTaskArr = [];	

			$completedTaskArr = [];	

			$delayedTaskArr = [];

			foreach ($totalTaskArr as $key => $task) {

				// $_SESSION['task_ids'] = array();

				// $childids = $this->CustomMdl->all_sub_tasks_ids($task->project_task_id);

				// if(!empty($childids)){

				// 	## TOTAL DAYS OF CHILD ITEMS

				// 	$ids = '(' . implode(',', $childids) .')';

				// 	## TOTAL DAYS OF CHILD ITEMS

				// 	$sql = "SELECT AVG(activity_progress) as progress FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_task_id IN ".$ids;

				// 	$records = $this->CustomMdl->rawQuery($sql);

				// 	if(count($records)){

				// 		$task->progress = ($records[0]['progress']) ? round($records[0]['progress']) : 0;

				// 	}else{

				// 		$task->progress = 0;

				// 	}

				// 	## CALCULATION OF REQUIRED %

				// 	$daysDiffWithEndDate = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);

				// 	$daysDiffWithCurrentDate = getDaysBetween2Dates($task->task_start_date, date('Y-m-d'));

				// 	$percentageRequiredInOneDay = 0;

				// 	if($daysDiffWithEndDate){

				// 		$percentageRequiredInOneDay = 100/$daysDiffWithEndDate;

				// 	}

				// 	$requiredPercentage = (round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2)>100) ? 100 : round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2);

				// 	//echo $child->actualProgress;exit;

				// 	$task->requiredPercentage = $requiredPercentage = ($requiredPercentage<0) ? 0 : $requiredPercentage;



				// 	$task->diffrenceInProgress = $diffrenceInProgress = round(($requiredPercentage - $task->progress), 2);

				// 	$daysDelayedOrBefore = 0;

				// 	if($percentageRequiredInOneDay){

				// 		$daysDelayedOrBefore = round($diffrenceInProgress/$percentageRequiredInOneDay);

				// 	}

				// 	$taskDelayedBy = 0;

				// 	if($daysDelayedOrBefore>0){

				// 		$delayedByLabel = "Delayed by :";

				// 		$taskDelayedBy = $daysDelayedOrBefore;

				// 		$unit = " days";

				// 	}else{

				// 		$delayedByLabel = "Ahead by :";

				// 		$taskDelayedBy = $daysDelayedOrBefore * (-1);

				// 		$unit = " days";

				// 	}



				// 	$task->taskDelayedBy = $taskDelayedBy;

				// 	## CALCULATION OF REQUIRED %

				// 	$current_date = date('Y-m-d');

					// if($taskDelayedBy && $task->progress!=100 && $diffrenceInProgress>0){

					// 	$task->currentTaskStatus = "delayed";

					// 	$task->color = getStatusColor("delayed");

					// 	array_push($delayedTaskArr, (array)$task);

					// }else if($task->progress==100){

					// 	$task->currentTaskStatus = "completed";

					// 	$task->color = getStatusColor("completed");

					// 	array_push($completedTaskArr, (array)$task);

					// }else if($task->progress<100 && (strtotime($task->task_end_date) < strtotime($current_date))){

					// 	$task->currentTaskStatus = "delayed";

					// 	$task->color = getStatusColor("delayed");

					// 	array_push($delayedTaskArr, (array)$task);

						

					// }else if($task->progress==0 && (strtotime($task->task_start_date) > strtotime($current_date))){

					// 	$task->currentTaskStatus = "notstart";

					// 	$task->color = getStatusColor("notstart");

					// 	array_push($not_startedTaskArr, (array)$task);

						

					// }else if($task->progress<100 && (strtotime($task->task_end_date) >= strtotime($current_date))){

					// 	$task->currentTaskStatus = "ontime";

					// 	$task->color = getStatusColor("ontime");

					// 	array_push($on_timeTaskArr, (array)$task);

					// }

				// }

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

					$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

					$unit = " days";

				}

				$task->taskDelayedBy = $taskDelayedBy;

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

					array_push($delayedTaskArr, (array)$task);

					

				}else if($task->progress==0 && (strtotime($task->task_start_date) > strtotime($current_date))){

					$task->currentTaskStatus = "notstart";

					$task->color = getStatusColor("notstart");

					array_push($not_startedTaskArr, (array)$task);

					

				}else if($task->progress<100 && (strtotime($task->task_end_date) >= strtotime($current_date))){

					$task->currentTaskStatus = "ontime";

					$task->color = getStatusColor("ontime");

					array_push($on_timeTaskArr, (array)$task);

				}

			}

			if($task_status == 'notstart'){

				$data['task_status'] = 'Not Started';

				$data['task_color'] = getStatusColor("notstart");

				$data['task_data'] = $not_startedTaskArr;	

			}

			if($task_status == 'ontime'){

				$data['task_status'] = 'On Time';

				$data['task_color'] = getStatusColor("ontime");

				$data['task_data'] = $on_timeTaskArr;	

			}

			if($task_status == 'completed'){

				$data['task_status'] = 'Completed';

				$data['task_color'] = getStatusColor("completed");

				$data['task_data'] = $completedTaskArr;	

			}

			if($task_status == 'delayed'){

				$data['task_status'] = 'Delayed';

				$data['task_color'] = getStatusColor("delayed");

				$data['task_data'] = $delayedTaskArr;	

			}

			

			$data['project_id'] = $project_id;

			$data['track_list'] = $this->CommonMdl->getResult('tbl_project_track',$clms='*',array('project_id'=>$project_id));

			// echo "<pre>";

			// print_r($data); die;

			$this->load->view('DashboardTrackView', $data);

		}else{

			redirect('/dashboard/dashboardreporting');

		}

	}



	public function TaskReporting(){

		$task_status_type = @$this->uri->segment(3);

		$task_ids = @$this->uri->segment(4);

		//print_data($task_ids);

		$task_ids = decrypt($task_ids);

		if($task_ids=="" || $task_status_type==""){

			redirect('dashboard/dashboardreporting');

		}

		## TITLE

		$data['graphType'] = @$this->uri->segment(5);

		$data['currentStatus'] = $task_status_type;

		

		## TRACKS

		$taskIdsData = explode (",", $task_ids);  

		$projectDataT = $this->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $taskIdsData[0]));

		$data['projectTitle'] = $this->CommonMdl->getRow('tbl_project', '*', array('project_id' => $projectDataT->project_id));

		//print_data($taskIdsData);

		$data['trackFilterId'] = @$this->uri->segment(6);

		$data['trackArr']=array();

		if(@$data['graphType'] == 'trackinfo'){

			$data['trackArr'] = $this->CommonMdl->trackListByTaskIds($taskIdsData);

		}

		

		if((@$data['trackFilterId'] !='') && (is_numeric(@$data['trackFilterId']))){

			$taskIdsData = $this->CommonMdl->taskListByTrakId($taskIdsData, $data['trackFilterId']);

		}

		

		

		$projectDataT = $this->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $taskIdsData[0]));

		$data['projectTitle'] = $this->CommonMdl->getRow('tbl_project', '*', array('project_id' => $projectDataT->project_id));

		//print_data($projectTitle);

		$type = $task_status_type;

		$taskList = [];

		foreach ($taskIdsData as $key => $id) {

			$_SESSION['task_ids'] = array();

			$childids = $this->CustomMdl->all_sub_tasks_ids($id);

			$ids = '(' . implode(',', $childids) .')';

			## TOTAL DAYS OF CHILD ITEMS

			$sql = "SELECT MAX(activity_completed_on) as completed_date FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_task_id IN ".$ids;

			$records = $this->CustomMdl->rawQuery($sql);

			

			$task = $this->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $id, 'task_delete_status'=>'no'));

			//echo $task->project_task_id;exit;

			$taskChild = $this->CommonMdl->getResult('tbl_project_task', 'project_task_id', array('project_task_parent_id' => $task->project_task_id, 'task_delete_status'=>'no'));

			// print_data($taskChild);

			$childIds = [];

			foreach ($taskChild as $key => $child) {

				array_push($childIds, $child->project_task_id); 

			}

			//print_data($childIds);

			// if(count($records)){

			// 	$task->completed_date = ($records[0]['completed_date']) ? round($records[0]['completed_date']) : 0;

			// }else{

			// 	$task->completed_date = 0;

			// }

			$taskData = taskSnapshot($task, $type);

			//print_data($taskData);

			$totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);

			$totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);

			## CALCULATION OF REQUIRED %

			$avgWeightageProgress = ($totalWeightageProgress) ? $totalWeightageProgress : 0;

			## CALCULATION OF REQUIRED %

			$daysDiffWithEndDate = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);

			$daysDiffWithCurrentDate = getDaysBetween2Dates($task->task_start_date, date('Y-m-d'));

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

				// $expectedEndDateLabel = "Expected End Date :";

				// $expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' + '.$taskDelayedBy.' days'))."<br/>";

				//echo $taskData['maxDelayedBy'];exit;

				if($taskData['maxDelayedBy']==0){

					$expectedEndDateLabel = "Expected End Date :";

					$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' + '.$taskDelayedBy.' days'))."<br/>";

				}else{

					// $expectedEndDateLabel = "Expected End Date :";

					//$expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy'])."<br/>";

					$expectedEndDateLabel = "Expected End Date :";

					if(strtotime($task->task_end_date)<$taskData['maxDelayedBy']){

						$expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy'])."<br/>";

					}else{

						$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date))."<br/>";

					}

				}

			}else{

				$delayedByLabel = "Ahead by :";

				$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

				$unit = " days<br/>";

				$expectedEndDateLabel = "Expected End Date :";

				$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' - '.$taskDelayedBy.' days'))."<br/>";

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

			}else if($avgWeightageProgress<100 && (strtotime($task->task_end_date) < strtotime($current_date))){

				$currentTaskStatus = "delayed";

				$color = getStatusColor("delayed");

				

			}else if($avgWeightageProgress==0 && (strtotime($task->task_start_date) > strtotime($current_date))){

				$currentTaskStatus = "notstart";

				$color = getStatusColor("notstart");

				$expectedEndDateLabel = "";

				$expectedEndDateValue = "";



				

			}else if($avgWeightageProgress<100 && (strtotime($task->task_end_date) >= strtotime($current_date))){

				$currentTaskStatus = "ontime";

				$color = getStatusColor("ontime");

			}

			// $avgWeightageProgress;exit;

			//print_data($taskData);

			## STATUS OF TASK

			$childStatusLabel = $taskData['childStatusLabel'];

			$url = $taskData['url'];

			if($url){

				//print_data($taskData);

				if($taskData['type']=="subtask"){

					

					$ids =  implode(',', $childIds);

					$url = $url."/".encrypt($ids)."/".$data['graphType'];

				}else{

					$url = $url."/".$task->project_task_id."/".$data['graphType'];

				}

				//echo $url;exit;

			}

			//CHILD TASKS OR ACTIVITY

			$per = str_replace('.00', '',number_format($avgWeightageProgress, 2, '.', ''));

			$text = $per."% (Start: ". date('M j,Y', strtotime($task->task_start_date)).",  End Date: ".date('M j,Y', strtotime($task->task_end_date)).')';

			$dataArray = array(

                "task_id" => $task->project_task_id,

                "project_id" => $task->project_id,

                "track_id" => $task->project_track_id,

                "name" => $task->task_title,

                "start" => strtotime($task->task_start_date)*1000,

                "end" => strtotime($task->task_end_date)*1000,

                "completed" => $avgWeightageProgress/100,

                "text" => $text,

                "url" => $url,

                'lastModified' => ($taskData['maxUpdatedOn']) ? date('M j,Y', $taskData['maxUpdatedOn']) : 'NA',

                'weightageProgress' => round($avgWeightageProgress, 2),

                "actualProgress" => $avgWeightageProgress,

                "requiredPercentage" => $requiredPercentage,

                "diffrenceInProgress" => $diffrenceInProgress,

                "delayedByLabel" => $delayedByLabel,

                "taskDelayedBy" => $taskDelayedBy.$unit,

                "expectedEndDateLabel" => $expectedEndDateLabel,

                "expectedEndDateValue" => $expectedEndDateValue,

                "status" => $currentTaskStatus,

                "color" => $color,

                "delayedChild" => $taskData['child']['delayed'],

                "completedChild" => $taskData['child']['completed'],

                "ontimeChild" => $taskData['child']['ontime'],

                "notstartedChild" => $taskData['child']['notstart'],

                'child' => $taskData['child'],

                "childStatusLabel" => $childStatusLabel,

                "childStatus" => "Not Started ".count($taskData['child']['notstart']).", On Time ".count($taskData['child']['ontime']).", Delayed ".count($taskData['child']['delayed']).", Completed ".count($taskData['child']['completed']),

                "tts_url" => ($task->project_task_parent_id) ? 0  : base_url('tts/task/createtask?project_id='.$task->project_id.'&track_id='.$task->project_track_id.'&task_id='.$task->project_task_id.'&activity_id=0')

            );

            // print_data($taskData);exit;

            array_push($taskList, $dataArray);

		}

		$data['graphData'] = $taskList;	

		$data['type'] = $type;

		$this->load->view('DashboardTaskTimeline', $data);

	}

	



	

	

	/************* Activity wise report data  *****************/

	public function ActivityReport(){

		$unit = "";

		$currentid = $this->uri->segment(4);

		$taskIdsData = $currentid;

		$type = $this->uri->segment(3);

		if($currentid=="" || $type==""){

			redirect('dashboard/dashboardreporting');

		}

				## TITLE

		$data['graphType'] = @$this->uri->segment(5);

		$data['currentStatus'] = $type;

		## TITLE

		$projectDataT = $this->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $taskIdsData));

		$data['projectTitle'] = $this->CommonMdl->getRow('tbl_project', '*', array('project_id' => $projectDataT->project_id));



		$taskList = [];

		$minDate = 0;

		$maxDate = 0;

		$activities = $this->CommonMdl->getResult('tbl_project_task_activity', '*', array('project_task_id' => $currentid));

		$totalWeightageProgress = 0;

		$totalDays = 0;

		foreach ($activities as $key => $activity) {

			// echo "<pre>";

			// print_r($activity);exit;

			$totalDays = $totalDays + getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);

		}

		foreach ($activities as $key => $activity) {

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

				if(strtotime($activity->activity_end_date)<strtotime(date('Y-m-d'))){



					$expectedEndDateValue = Date('M j, Y', strtotime(date('Y-m-d'). ' + '.$taskDelayedBy.' days'));

					$taskDelayedBy = getDaysBetween2Dates($activity->activity_end_date, date('Y-m-d')) + $taskDelayedBy;

				}else{

					$expectedEndDateValue = Date('M j, Y', strtotime($activity->activity_end_date. ' + '.$taskDelayedBy.' days'));

				}

				

			}else{

				$delayedByLabel = "Ahead by :";

				$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

				$unit = " days<br/>";

				$expectedEndDateLabel = "Expected End Date :";

				$expectedEndDateValue = Date('M j, Y', strtotime($activity->activity_end_date. ' - '.$taskDelayedBy.' days'));

			}

			if($activity->actualProgress==100){

				$delayedByLabel = "Completed On :";

				$taskDelayedBy = date('Y-m-d', strtotime($activity->activity_completed_on));

				$unit = "";

				$expectedEndDateLabel = "";

				$expectedEndDateValue = "";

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

			}else if($activity->actualProgress==100){

				$activity->status = "completed";

				$activity->color = getStatusColor("completed");

			}else if($activity->actualProgress<100 && (strtotime($activity->activity_end_date) < strtotime($current_date))){

				$activity->status = "delayed";

				$activity->color = getStatusColor("delayed");

			}else if($activity->actualProgress==0 && (strtotime($activity->activity_start_date) > strtotime($current_date))){

				$activity->status = "notstart";

				$delayedByLabel = "";

				$taskDelayedBy = "";

				$unit = "";

				$activity->color = getStatusColor("notstart");

				$expectedEndDateLabel = "";

				$expectedEndDateValue = "";

			}else if($activity->actualProgress<100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))){

				$activity->status = "ontime";

				$activity->color = getStatusColor("ontime");

			}

			## STATUS OF TASK

			$per = str_replace('.00', '',number_format($activity->activity_progress, 2, '.', ''));

			$text = $per."% (Start: ". date('M j,Y', strtotime($activity->activity_start_date)).",  End Date: ".date('M j,Y', strtotime($activity->activity_end_date)).')';

			$totalImage = 0;

			if($activity->activity_image1!=""){

				$totalImage = $totalImage + 1;

			}

			if($activity->activity_image2!=""){

				$totalImage = $totalImage + 1;

			}

			if($activity->activity_image3!=""){

				$totalImage = $totalImage + 1;

			}

			if($activity->activity_image4!=""){

				$totalImage = $totalImage + 1;

			}

			if($activity->activity_image5!=""){

				$totalImage = $totalImage + 1;

			}



			// $current_date = date('Y-m-d');

			// if($activity->activity_progress==100){

			// 	$activitytype = "completed";

			// }else if($activity->activity_progress<100 && (strtotime($activity->activity_end_date) < strtotime($current_date))){

			// 	$activitytype = "delayed";

			// }else if($activity->activity_progress==0 && (strtotime($activity->activity_end_date) > strtotime($current_date))){

			// 	$activitytype = "notstart";

			// }else if($activity->activity_progress<100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))){

			// 	$activitytype = "ontime";

			// }

			// switch ($activitytype) {

			// 	case 'ontime':

			// 		$color = "#f7d671";

			// 		break;

			// 	case 'notstart':

			// 		$color = "#a7a7a7";

			// 		break;

			// 	case 'delayed':

			// 		$color = "#f5adad";

			// 		break;

			// 	case 'completed':

			// 		$color = "#8eb15a";

			// 		break;

				

			// 	default:

			// 		case 'ontime':

			// 		$color = "#546de4";

			// 		break;

			// }

			$encodedActivityId = encrypt($activity->project_task_activity_id);

			$_SESSION['parent_id'] = '';

			$roottaskId = $this->CustomMdl->rootParentTaskId($activity->project_task_id);

			$roottaskId = $_SESSION['parent_id'];



			$dataArray = array(

                "activity_id" => $activity->project_task_id,

                "name" => $activity->activity_title,

                "start" => strtotime($activity->activity_start_date)*1000,

                "end" => strtotime($activity->activity_end_date)*1000,

                "completed" => $activity->activity_progress/100,

                "text" => $text,

                'lastModified' => date('M j,Y', strtotime($activity->updated_on)),

                'totalImage' => $totalImage,

                'color' => $activity->color,

                'url' => base_url('taskactivity/editactivity/'.$encodedActivityId),

                'weightageProgress' => round($activity->weightageProgress, 2),

                "actualProgress" => $activity->activity_progress,

                "requiredPercentage" => $requiredPercentage,

                "delayedByLabel" => $delayedByLabel,

                "taskDelayedBy" => $taskDelayedBy.$unit,

                "expectedEndDateLabel" => $expectedEndDateLabel,

                "expectedEndDateValue" => $expectedEndDateValue,

                "diffrenceInProgress" => $diffrenceInProgress,

                "tts_url" => base_url('tts/task/createtask?project_id='.$activity->project_id.'&track_id='.$activity->project_track_id.'&task_id='.$roottaskId.'&activity_id='.$activity->project_task_activity_id)

            );



            if($minDate<strtotime($activity->activity_start_date)*1000){

            	$minDate = strtotime($activity->activity_start_date)*1000;

            }

            if($maxDate<strtotime($activity->activity_end_date)*1000){

            	$maxDate = strtotime($activity->activity_end_date)*1000;

            }



			array_push($taskList, $dataArray);

			

			

		}

		// echo "<pre>";

		// print_r($taskList);exit;

		$data['minDate'] = $minDate;

		$data['maxDate'] = $maxDate;

		$data['graphData'] = $taskList;	

		$data['type'] = $type;

		$this->final = [];



		$this->load->view('DashboardActivityTimeline', $data);

		//exit;

	}





	   /************* meeting schedule form  *****************/

   public function createMeetingSchedule($meeting_schedule_id = 0){







   	// 'agency_id' => $this->session->userdata('cv_agency_id'),

   	// user lists of agency

   	$data['user_list'] = $this->CommonMdl->getResult('tbl_user', 'user_id,user_full_name', array('user_id!=' => $this->session->userdata('cv_user_id'),'user_status'=> 1,'user_type'=> 'cv','user_delete_status'=>'no'));



   	// meeting created by user

   	$data['meeting_schedules'] = $this->CommonMdl->getResult('tbl_meeting_schedule', '*', array('user_id' => $this->session->userdata('cv_user_id')),array('col_name'=>'meeting_date','order'=>'asc'));



   	// requested users list of meeting created by user

   	if(count($data['meeting_schedules']) > 0){

   		foreach ($data['meeting_schedules'] as $key => $value) { 

   			$user_detail = $this->CommonMdl->getRow('tbl_user', 'user_full_name,user_image', array('user_id' => $value->user_id));

   			$data['meeting_schedules'][$key]->meeting_organizer_name =  $user_detail->user_full_name;

   			$data['meeting_schedules'][$key]->meeting_user_image =  $user_detail->user_image;   			

   			$data['meeting_schedules'][$key]->meeting_requested_users =  $this->CommonMdl->getMeetingUsers($value->meeting_schedule_id);

   			$data['meeting_schedules'][$key]->enc_meeting_schedule_id = encrypt($data['meeting_schedules'][$key]->meeting_schedule_id);



   		}

   	}



   	// meeting requested from other users

   	$data['meeting_schedule_requests'] = $this->CommonMdl->getResult('tbl_meeting_schedule_user', '*', array('user_id' => $this->session->userdata('cv_user_id')),array('col_name'=>'updated_on','order'=>'asc'));



   	// get meeting data requested from other users

   	if(count($data['meeting_schedule_requests']) > 0){

   		foreach ($data['meeting_schedule_requests'] as $key => $value) { 

   			$meeting_schedule =  $this->CommonMdl->getRow('tbl_meeting_schedule', 'user_id,meeting_name,meeting_start_time,meeting_end_time,meeting_location,meeting_comment,status', array('meeting_schedule_id' => $value->meeting_schedule_id));

   			// $data['meeting_schedule_requests'][$key]->meeting_created_by = $meeting_schedule->user_id;

   			$user_detail = $this->CommonMdl->getRow('tbl_user', 'user_full_name,user_image', array('user_id' => $meeting_schedule->user_id));

   			$data['meeting_schedule_requests'][$key]->meeting_organizer_name =  $user_detail->user_full_name;

   			$data['meeting_schedule_requests'][$key]->meeting_user_image =  $user_detail->user_image;   

   			$data['meeting_schedule_requests'][$key]->meeting_name = $meeting_schedule->meeting_name;

   			$data['meeting_schedule_requests'][$key]->meeting_schedule_status = $meeting_schedule->status;

   			$data['meeting_schedule_requests'][$key]->meeting_start_time = $meeting_schedule->meeting_start_time;

   			$data['meeting_schedule_requests'][$key]->meeting_end_time = $meeting_schedule->meeting_end_time;

   			$data['meeting_schedule_requests'][$key]->meeting_location = $meeting_schedule->meeting_location;

   			$data['meeting_schedule_requests'][$key]->meeting_comment = $meeting_schedule->meeting_comment;

   			$data['meeting_schedule_requests'][$key]->meeting_requested_users =  $this->CommonMdl->getMeetingUsers($value->meeting_schedule_id);



   		}



   	}





                                                    // print_data($data['meeting_schedule_requests']);

	// print_data($data );



	// Edit Schedule Meeting created by user

		if ($meeting_schedule_id != 0) {



			// echo decrypt($meeting_schedule_id);

			// die();



	$data['edit_meeting_schedule'] = $this->CommonMdl->getRow('tbl_meeting_schedule', '*', array('meeting_schedule_id' => $meeting_schedule_id));



	// requested users list of meeting created by user

   	if(count($data['edit_meeting_schedule']) > 0){



   		foreach ($data['edit_meeting_schedule'] as $key => $value) { 

   			$user_detail = $this->CommonMdl->getRow('tbl_user', 'user_full_name,user_image', array('user_id' => $data['edit_meeting_schedule']->user_id));	

   			$data['edit_meeting_schedule']->edit_meeting_requested_users =  $this->CommonMdl->getMeetingUsers($data['edit_meeting_schedule']->meeting_schedule_id);

   		}

   	}

			// print_data($data['edit_meeting_schedule']);

		if (empty($data['edit_meeting_schedule'])) {

				redirect('dashboard/createmeetingschedule');

			}

		}



   	$this->load->view('AddScheduleView',$data);



   }





   /************* Insert user meeting  *****************/

   public function insertMeetingSchedule(){



		if(isset($_POST['meeting_schedule_id']) && !empty($_POST['meeting_schedule_id'])) {





			//Update meeting

			$meeting_schedule_data = array(	

				'meeting_name' => trim($this->input->post('meeting_name')),

				'meeting_date' => date('Y-m-d', strtotime($this->input->post('meeting_date'))),

				'meeting_start_time' => date('H:i:s', strtotime($this->input->post('meeting_start_time'))),

				'meeting_end_time' => date('H:i:s', strtotime($this->input->post('meeting_end_time'))),

				'meeting_location' => trim($this->input->post('meeting_location')),

				'meeting_comment' => trim($this->input->post('meeting_comment')),

				'updated_on' => date("Y-m-d H:i:s"),

			);



			// Update meeting schedule data

			$update = $this->CommonMdl->updateData($meeting_schedule_data, array('meeting_schedule_id' => $this->input->post('meeting_schedule_id')), 'tbl_meeting_schedule');

			

		

			// Update meeting users



		   	$new_meeting_schedule_users_data = array();

		   	$delete_meeting_schedule_users_data = array();

		   	$users = $this->input->post('user_id');



		   	// check existing users of meeting or not



		   		$exsiting_meeting_users =  $this->CommonMdl->getMeetingUsers($this->input->post('meeting_schedule_id'));



		   		foreach ($exsiting_meeting_users as $key => $exsiting) {



		   			if(in_array($exsiting->user_id,$users)){



		   				$pos = array_search($exsiting->user_id, $users);

		   				unset($users[$pos]);



		   			}else{



		   			 // storing deleted exsiting users of meeting

		   			$delete_meeting_schedule_users_data[] = array(

		   			'meeting_schedule_user_id' => $exsiting->meeting_schedule_user_id,

		   			'user_id' => $exsiting->user_id);

		   			}

		   		}



		   // storing all new requested users of meeting

		   	foreach ($users as $key => $value) {



		   		$new_meeting_schedule_users_data[] = array(

		   			'meeting_schedule_id' => $this->input->post('meeting_schedule_id'),

		   			'user_id' => $value,

		   			'meeting_date'=> date('Y-m-d', strtotime($this->input->post('meeting_date'))),

		   			'status' => 0,

		   			'updated_on' => date("Y-m-d H:i:s"));

		   		}



		   	// print_data($delete_meeting_schedule_users_data);

		   	// print_data($new_meeting_schedule_users_data);



		   		// Delete existing users of meeting

		   		if(count($delete_meeting_schedule_users_data) > 0){

		   		foreach ($delete_meeting_schedule_users_data as $key => $value) {



		   			$delete = $this->CommonMdl->deleteRecord('tbl_meeting_schedule_user',$delete_meeting_schedule_users_data[$key]);

		   		}



		   	}

                                                           



		   		// inserting  new requested users for meeting

		   	if(count($new_meeting_schedule_users_data) > 0){



		   	$insert = $this->CommonMdl->insertinBatch($new_meeting_schedule_users_data,'tbl_meeting_schedule_user'); 



		   	}	



			if ($update) {

				$message = 'Meeting Schedule has been updated successfully.';

			} else {

				$message = 'Something Went Wrong';

			}





		} else{



	//Insert new meeting

   	$meeting_schedule_data = array(	

   		'agency_id' => $this->session->userdata('cv_agency_id'),

   		'user_id' => $this->session->userdata('cv_user_id'),

   		'meeting_name' => trim($this->input->post('meeting_name')),

   		'meeting_date' => date('Y-m-d', strtotime($this->input->post('meeting_date'))),

   		'meeting_start_time' => date('H:i:s', strtotime($this->input->post('meeting_start_time'))),

   		'meeting_end_time' => date('H:i:s', strtotime($this->input->post('meeting_end_time'))),

   		'meeting_location' => trim($this->input->post('meeting_location')),

   		'meeting_comment' => trim($this->input->post('meeting_comment')),

   		'created_on' => date("Y-m-d H:i:s"),

   		'updated_on' => date("Y-m-d H:i:s"),

   	);



   	// print_data($meeting_schedule_data);

   	$last_insert_id =  $this->CommonMdl->insertRow($meeting_schedule_data,'tbl_meeting_schedule');



	// Insert meeting users

   	$meeting_schedule_users_data = array();



   	$users = $this->input->post('user_id');



   	// storing all requested users for meeting

   	foreach ($users as $key => $value) {

   		$meeting_schedule_users_data[] = array(

   			'meeting_schedule_id' => $last_insert_id,

   			'user_id' => $value,

   			'meeting_date'=> date('Y-m-d', strtotime($this->input->post('meeting_date'))),

   			'status' => 0,

   			'updated_on' => date("Y-m-d H:i:s"));

   	}



   	$response = $this->CommonMdl->insertinBatch($meeting_schedule_users_data,'tbl_meeting_schedule_user'); 



   	if($response){

   		$message = 'Meeting has been scheduled successfully.';

   	}

   	else{

   		$message = 'Something Went Wrong.';



   	}

   	}



   	$this->session->set_flashdata('message',$message);

   	redirect('dashboard/createmeetingschedule');



   }



   /************* Update schedule meeting  *****************/

   public function updateMeetingSchedule(){





   	$meeting_schedule_data = array(

   		'status' => 0,

   		'updated_on' => date("Y-m-d H:i:s"),

   	);



   	$response =$this->CommonMdl->updateData($meeting_schedule_data,array('meeting_schedule_id'=>$this->input->post('meeting_schedule_id'),'user_id' => $this->session->userdata('cv_user_id')),'tbl_meeting_schedule');



   	if($response){

   		echo json_encode(['status'=>1, 'message' => 'Meeting is cancelled successfully.']);

   		exit;

   	}

   	else{

   		echo json_encode(['status'=>2, 'message' => 'Something went wrong!']);

   		exit;

   	}



   }



   /************* Update schedule meeting user  *****************/

   public function updateMeetingScheduleUser(){



   	$meeting_schedule_user_id = $this->input->post('meeting_schedule_user_id');



   	$meeting_schedule_data = array(

   		'status' => $this->input->post('status'),

   		'updated_on' => date("Y-m-d H:i:s"),

   	);

			// print_data($_POST);



   	$response =$this->CommonMdl->updateData($meeting_schedule_data,array('meeting_schedule_user_id'=> $meeting_schedule_user_id),'tbl_meeting_schedule_user');





   	if($response){

   		if($this->input->post('status') == 1){

   			$message = 'Meeting is Approved successfully.';

   		}else{



   			$message = 'Meeting is Rejected successfully.';

   		}



   		echo json_encode(['status'=>1, 'message' => $message ]);

   		exit;

   	}

   	else{

   		echo json_encode(['status'=>2, 'message' => 'Something went wrong!']);

   		exit;

   	}





   }







   public function checkMeetingSchedules(){

		// print_data($_POST);

   	for ($i=1; $i <32 ; $i++) {

   		$sport_slot_booking_count=0;

   		$year = $this->input->post('year');

   		$month = $this->input->post('month');

   		$year = (!empty($year))?$year:date('Y');

   		$month = (!empty($month))?$month:date('m');

   		$year_month = date('Y-m', strtotime($year.'-'.$month));

   		$meeting_date = $year_month.'-'.$i;



   		$meetingSchedulesResult = $this->CommonMdl->getRow('tbl_meeting_schedule', 'meeting_date', array('user_id' => $this->session->userdata('cv_user_id'),'status' => 1, 'meeting_date<='=>$meeting_date,'meeting_date>='=>$meeting_date),array('col_name'=>'meeting_date','order'=>'asc'));



   	// get User Accepted Requested Meeting

   		$meeting_schedules_requests = $this->CommonMdl->getRow('tbl_meeting_schedule_user', 'meeting_date', array('user_id' => $this->session->userdata('cv_user_id'),'status'=>1,'meeting_date<='=>$meeting_date,'meeting_date>='=>$meeting_date));



   		$data1[] = (!empty($meetingSchedulesResult) || !empty($meeting_schedules_requests))?1:0;

   	}



   	$data['test'] = $data1;

   	echo json_encode($data);

		// print_data($data['meetingSchedulesData']);

   }







   /************* Meeting schedules data  *****************/





// get all approved & accepted meeting schedules

   public function getActiveMeetingSchedules(){



   	$meeting_date_post = $this->input->post('meeting_date');



   	if(isset($meeting_date_post) && !empty($meeting_date_post )){



   	$meeting_date = date('Y-m-d', strtotime($meeting_date_post));



   	// get user's own approved meeting schedules

   		$data['meetingSchedules'] = $this->CommonMdl->getResult('tbl_meeting_schedule', '*', array('user_id' => $this->session->userdata('cv_user_id'),'status' => 1, 'meeting_date<='=>$meeting_date,'meeting_date>='=>$meeting_date),array('col_name'=>'meeting_date','order'=>'asc'));

	// get user's accepted meetings list

   	$meetingScheduleRequests = $this->CommonMdl->getResult('tbl_meeting_schedule_user', '*', array('user_id' => $this->session->userdata('cv_user_id'),'status'=>1,'meeting_date<='=>$meeting_date,'meeting_date>='=>$meeting_date));



   	// get user's accepted meeting names from tbl_meeting_schedule

   	$meeting_requests = array();

   	if(count($meetingScheduleRequests) > 0){

   		$i = 0;

   		foreach ($meetingScheduleRequests as $key => $value) { 

   			$meeting_requests[$i] =  $this->CommonMdl->getRow('tbl_meeting_schedule', '*', array('meeting_schedule_id' => $value->meeting_schedule_id));

   			$i++;

   		}



   		$data['meetingRequests'] = $meeting_requests;

   	}

   	//print_data($data);



   		$html['_html'] = $this->load->view('ajax/MeetingScheduleAjax',$data,true);

   		return $this->output->set_content_type('application/json')->set_output(json_encode($html));

   	}





   }

	

   	public function ProjectWiseTaskPercentage(){

		$task_status = $this->uri->segment(3);

		$requestStatus = $task_status = decrypt($task_status);

		$data=array();

		$filter_project_id='';

		if(isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id']!=''){ $filter_project_id = $_SESSION['filter_project_id'];}

		$data['task_color'] = '#556ee6';

		if($filter_project_id!=""){

			$cond = ["project_task_parent_id" => 0, "project_id" => $filter_project_id, "task_delete_status" => "no"];

		}else{

			$cond = ["project_task_parent_id" => 0, "task_delete_status" => "no"];

		}

		$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*',$cond);	

		$data['0_10P'] = [];	

		$data['11_20P'] = [];

		$data['21_30P'] = [];

		$data['31_40P'] = [];

		$data['41_50P'] = [];

		$data['51_60P'] = [];

		$data['61_70P'] = [];

		$data['71_80P'] = [];

		$data['81_90P'] = [];

		$data['91_100P'] = [];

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

				$expectedEndDateLabel = "Expected End Date :";

				$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' + '.$taskDelayedBy.' days'))."<br/>";

			}else{

				$delayedByLabel = "Ahead by :";

				$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

				$unit = " days";



				$expectedEndDateLabel = "Expected End Date :";

				$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' - '.$taskDelayedBy.' days'))."<br/>";

			}



			$task->taskDelayedBy = $taskDelayedBy;

			$current_date = date('Y-m-d');

			if($task->progress<11){

				$task->currentTaskStatus = "completed";

				$task->color = getStatusColor("completed");

				array_push($data['0_10P'], (array)$task);

			}else if($task->progress>=11 && $task->progress<21){

				$task->currentTaskStatus = "delayed";

				$task->color = getStatusColor("delayed");

				array_push($data['11_20P'], (array)$task);

			}else if($task->progress>=21 && $task->progress<31){

				$task->currentTaskStatus = "delayed";

				$task->color = getStatusColor("delayed");

				//array_push($data['delayedTaskArr'], (array)$task);

				array_push($data['21_30P'], (array)$task);

			}else if($task->progress>=31 && $task->progress<41){

				$task->currentTaskStatus = "delayed";

				$task->color = getStatusColor("delayed");

				//array_push($data['delayedTaskArr'], (array)$task);

				array_push($data['31_40P'], (array)$task);

			}else if($task->progress>=41 && $task->progress<51){

				$task->currentTaskStatus = "delayed";

				$task->color = getStatusColor("delayed");

				//array_push($data['delayedTaskArr'], (array)$task);

				array_push($data['41_50P'], (array)$task);

			}else if($task->progress>=51 && $task->progress<61){

				$task->currentTaskStatus = "delayed";

				$task->color = getStatusColor("delayed");

				//array_push($data['delayedTaskArr'], (array)$task);

				array_push($data['51_60P'], (array)$task);

			}else if($task->progress>=61 && $task->progress<71){

				$task->currentTaskStatus = "delayed";

				$task->color = getStatusColor("delayed");

				//array_push($data['delayedTaskArr'], (array)$task);

				array_push($data['61_70P'], (array)$task);

			}else if($task->progress>=71 && $task->progress<81){

				$task->currentTaskStatus = "delayed";

				$task->color = getStatusColor("delayed");

				//array_push($data['delayedTaskArr'], (array)$task);

				array_push($data['71_80P'], (array)$task);

			}else if($task->progress>=81 && $task->progress<91){

				$task->currentTaskStatus = "delayed";

				$task->color = getStatusColor("delayed");

				//array_push($data['delayedTaskArr'], (array)$task);

				array_push($data['81_90P'], (array)$task);

			}else{

				$task->currentTaskStatus = "delayed";

				$task->color = getStatusColor("delayed");

				array_push($data['91_100P'], (array)$task);

			}

		}

		switch ($task_status) {

			case '0_10P':

				$color = getStatusColorPer("0_10P");

				$task_status = "0-10%";

				break;

			case '11_20P':

				$color = getStatusColorPer("11_20P");

				$task_status = "11-20%";

				break;

			case '21_30P':

				$color = getStatusColorPer("21_30P");

				$task_status = "21-30%";

				break;

			case '31_40P':

				$color = getStatusColorPer("31_40P");

				$task_status = "31-40%";

				break;

			case '41_50P':

				$color = getStatusColorPer("41_50P");

				$task_status = "41-50%";

				break;

			case '51_60P':

				$color = getStatusColorPer("51_60P");

				$task_status = "51-60%";

				break;

			case '61_70P':

				$color = getStatusColorPer("61_70P");

				$task_status = "61-70%";

				break;

			case '71_80P':

				$color = getStatusColorPer("71_80P");

				$task_status = "71-80%";

				break;

			case '81_90P':

				$color = getStatusColorPer("81_90P");

				$task_status = "81-90%";

				break;

			case '91_100P':

				$color = getStatusColorPer("91_100P");

				$task_status = "91-100%";

				break;	

		}

		// print_r($delayedTaskArr); die;

		$data['task_data'] = $data[$requestStatus];

		$data['task_status'] = $task_status;

		$data['requestStatus'] = $requestStatus;

		$data['task_color'] = $color;

		$data['project_list'] =  $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));

		

		$this->load->view('DashboardProjectPercentage', $data);

	}



	## STAGE WISE TASK PERCENTAGE ##

	public function StageWiseTaskPercentage(){

		$task_status = $this->uri->segment(3);

		$project_id = $this->uri->segment(4);

		$task_status = $this->uri->segment(3);

		$requestStatus = $task_status = decrypt($task_status);

		$filter_project_id='';

		if(isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id']!=''){ $filter_project_id = $_SESSION['filter_project_id'];}

		

		if(@$task_status!='' && $project_id!=''){		

			$filter_project_id='';

			$cond = ["project_task_parent_id" => 0, 'project_id' => $project_id, "task_delete_status" => "no"];

			$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*',$cond);	

			$data['projectT'] = $this->CommonMdl->getRow('tbl_project', '*',['project_id' => $project_id]);	

			//echo "<pre>"; print_r($totalTaskArr); die;

			$data['0_10P'] = [];	

			$data['11_20P'] = [];

			$data['21_30P'] = [];

			$data['31_40P'] = [];

			$data['41_50P'] = [];

			$data['51_60P'] = [];

			$data['61_70P'] = [];

			$data['71_80P'] = [];

			$data['81_90P'] = [];

			$data['91_100P'] = [];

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

					$expectedEndDateLabel = "Expected End Date :";

					$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' + '.$taskDelayedBy.' days'))."<br/>";

				}else{

					$delayedByLabel = "Ahead by :";

					$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

					$unit = " days";

					$expectedEndDateLabel = "Expected End Date :";

					$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' - '.$taskDelayedBy.' days'))."<br/>";

				}



				$task->taskDelayedBy = $taskDelayedBy;

				$current_date = date('Y-m-d');

				if($task->progress<11){

					$task->currentTaskStatus = "completed";

					$task->color = getStatusColor("completed");

					array_push($data['0_10P'], (array)$task);

				}else if($task->progress>=11 && $task->progress<21){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					array_push($data['11_20P'], (array)$task);

				}else if($task->progress>=21 && $task->progress<31){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['21_30P'], (array)$task);

				}else if($task->progress>=31 && $task->progress<41){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['31_40P'], (array)$task);

				}else if($task->progress>=41 && $task->progress<51){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['41_50P'], (array)$task);

				}else if($task->progress>=51 && $task->progress<61){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['51_60P'], (array)$task);

				}else if($task->progress>=61 && $task->progress<71){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['61_70P'], (array)$task);

				}else if($task->progress>=71 && $task->progress<81){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['71_80P'], (array)$task);

				}else if($task->progress>=81 && $task->progress<91){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['81_90P'], (array)$task);

				}else{

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					array_push($data['91_100P'], (array)$task);

				}

			}

			switch ($task_status) {

				case '0_10P':

					$color = getStatusColorPer("0_10P");

					$task_status = "0-10%";

					break;

				case '11_20P':

					$color = getStatusColorPer("11_20P");

					$task_status = "11-20%";

					break;

				case '21_30P':

					$color = getStatusColorPer("21_30P");

					$task_status = "21-30%";

					break;

				case '31_40P':

					$color = getStatusColorPer("31_40P");

					$task_status = "31-40%";

					break;

				case '41_50P':

					$color = getStatusColorPer("41_50P");

					$task_status = "41-50%";

					break;

				case '51_60P':

					$color = getStatusColorPer("51_60P");

					$task_status = "51-60%";

					break;

				case '61_70P':

					$color = getStatusColorPer("61_70P");

					$task_status = "61-70%";

					break;

				case '71_80P':

					$color = getStatusColorPer("71_80P");

					$task_status = "71-80%";

					break;

				case '81_90P':

					$color = getStatusColorPer("81_90P");

					$task_status = "81-90%";

					break;

				case '91_100P':

					$color = getStatusColorPer("91_100P");

					$task_status = "91-100%";

					break;	

			}

			// print_r($delayedTaskArr); die;

			$data['task_status'] = $task_status;

			$data['task_data'] = $data[$requestStatus];			

			$data['project_id'] = $project_id;

			$data['task_color'] = $color;

			$data['stage_list'] = $this->CommonMdl->getResult('tbl_project_stage',$clms='*',array('stage_status'=>1));

			// echo "<pre>";

			// print_r($data); die;

			$this->load->view('DashboardStagePercentageView', $data);

		}else{

			redirect('/dashboard/dashboardreporting');

		}

	}

	## STAGE WISE TASK PERCENTAGE ##



	/************* Track wise report data  *****************/

	public function TrackWiseTaskPercentage(){

		$task_status = $this->uri->segment(3);

		$project_id = $this->uri->segment(4);

		$task_status = $this->uri->segment(3);

		$requestStatus = $task_status = decrypt($task_status);

		$filter_project_id='';

		if(isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id']!=''){ $filter_project_id = $_SESSION['filter_project_id'];}

		

		if(@$task_status!='' && $project_id!=''){		

			$filter_project_id='';

			$cond = ["project_task_parent_id" => 0, 'project_id' => $project_id, "task_delete_status" => "no"];

			$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*',$cond);	

			$data['projectT'] = $this->CommonMdl->getRow('tbl_project', '*',['project_id' => $project_id]);	

			//echo "<pre>"; print_r($totalTaskArr); die;

			$data['0_10P'] = [];	

			$data['11_20P'] = [];

			$data['21_30P'] = [];

			$data['31_40P'] = [];

			$data['41_50P'] = [];

			$data['51_60P'] = [];

			$data['61_70P'] = [];

			$data['71_80P'] = [];

			$data['81_90P'] = [];

			$data['91_100P'] = [];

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

					$expectedEndDateLabel = "Expected End Date :";

					$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' + '.$taskDelayedBy.' days'))."<br/>";

				}else{

					$delayedByLabel = "Ahead by :";

					$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

					$unit = " days";

					$expectedEndDateLabel = "Expected End Date :";

					$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' - '.$taskDelayedBy.' days'))."<br/>";

				}



				$task->taskDelayedBy = $taskDelayedBy;

				$current_date = date('Y-m-d');

				if($task->progress<11){

					$task->currentTaskStatus = "completed";

					$task->color = getStatusColor("completed");

					array_push($data['0_10P'], (array)$task);

				}else if($task->progress>=11 && $task->progress<21){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					array_push($data['11_20P'], (array)$task);

				}else if($task->progress>=21 && $task->progress<31){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['21_30P'], (array)$task);

				}else if($task->progress>=31 && $task->progress<41){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['31_40P'], (array)$task);

				}else if($task->progress>=41 && $task->progress<51){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['41_50P'], (array)$task);

				}else if($task->progress>=51 && $task->progress<61){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['51_60P'], (array)$task);

				}else if($task->progress>=61 && $task->progress<71){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['61_70P'], (array)$task);

				}else if($task->progress>=71 && $task->progress<81){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['71_80P'], (array)$task);

				}else if($task->progress>=81 && $task->progress<91){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['81_90P'], (array)$task);

				}else{

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					array_push($data['91_100P'], (array)$task);

				}

			}

			switch ($task_status) {

				case '0_10P':

					$color = getStatusColorPer("0_10P");

					$task_status = "0-10%";

					break;

				case '11_20P':

					$color = getStatusColorPer("11_20P");

					$task_status = "11-20%";

					break;

				case '21_30P':

					$color = getStatusColorPer("21_30P");

					$task_status = "21-30%";

					break;

				case '31_40P':

					$color = getStatusColorPer("31_40P");

					$task_status = "31-40%";

					break;

				case '41_50P':

					$color = getStatusColorPer("41_50P");

					$task_status = "41-50%";

					break;

				case '51_60P':

					$color = getStatusColorPer("51_60P");

					$task_status = "51-60%";

					break;

				case '61_70P':

					$color = getStatusColorPer("61_70P");

					$task_status = "61-70%";

					break;

				case '71_80P':

					$color = getStatusColorPer("71_80P");

					$task_status = "71-80%";

					break;

				case '81_90P':

					$color = getStatusColorPer("81_90P");

					$task_status = "81-90%";

					break;

				case '91_100P':

					$color = getStatusColorPer("91_100P");

					$task_status = "91-100%";

					break;	

			}

			// print_r($delayedTaskArr); die;

			$data['task_status'] = $task_status;

			$data['task_data'] = $data[$requestStatus];			

			$data['project_id'] = $project_id;

			$data['task_color'] = $color;

			$data['track_list'] = $this->CommonMdl->getResult('tbl_project_track',$clms='*',array('project_id'=>$project_id));

			// echo "<pre>";

			// print_r($data); die;

			$this->load->view('DashboardTrackPercentageView', $data);

		}else{

			redirect('/dashboard/dashboardreporting');

		}

	}



	public function projectwisetaskmodified(){



		$task_status = $this->uri->segment(3);

		$requestStatus = $task_status = decrypt($task_status);

		$data=array();

		$filter_project_id='';

		if(isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id']!=''){ $filter_project_id = $_SESSION['filter_project_id'];}

		$data['task_color'] = '#556ee6';

		if($filter_project_id!=""){

			$cond = ["project_id" => $filter_project_id, "activity_delete_status" => "no"];

		}else{

			$cond = ["activity_delete_status" => "no"];

		}

		//$totalTaskArr = $this->CommonMdl->getResult('tbl_project_task_activity', '*',$cond);	

		## LAST MODIFIED PROGRESS

		$data['LAST24'] = [];	

		$data['LAST7'] = [];

		$data['LAST15'] = [];

		$data['LAST30'] = [];

		$data['LAST30PLUS'] = [];

		$data['total_activites'] = $this->CommonMdl->getResult('tbl_project_task_activity', '*', $cond);



		foreach ($data['total_activites'] as $key => $activity) {			

			$current_date = date('Y-m-d');

			$lastModifiedInDays = lastModifiedInDay($activity->updated_on, $current_date);

			$activity->lastModifiedInDays = $lastModifiedInDays;

			if($lastModifiedInDays<=1){

				$activity->currentTaskStatus = "LAST24";

				$activity->color = getStatusColorModified("completed");

				array_push($data['LAST24'], (array)$activity);

			}else if($lastModifiedInDays>1 && $lastModifiedInDays<=7){

				$activity->currentTaskStatus = "LAST7";

				$activity->color = getStatusColorModified("LAST7");

				array_push($data['LAST7'], (array)$activity);

			}else if($lastModifiedInDays>7 && $lastModifiedInDays<=15){

				$activity->currentTaskStatus = "LAST15";

				$activity->color = getStatusColorModified("LAST15");

				//array_push($data['delayedTaskArr'], (array)$task);

				array_push($data['LAST15'], (array)$activity);

			}else if($lastModifiedInDays>15 && $lastModifiedInDays<=30){

				$activity->currentTaskStatus = "LAST30";

				$activity->color = getStatusColorModified("LAST30");

				array_push($data['LAST30'], (array)$activity);

			}else if($lastModifiedInDays>30){

				$activity->currentTaskStatus = "LAST30PLUS";

				$activity->color = getStatusColorModified("LAST30PLUS");

				array_push($data['LAST30PLUS'], (array)$activity);

			}

			

		}

		switch ($task_status) {

			case 'LAST24':

				$color = getStatusColorModified("LAST24");

				$task_status = "In Last 24 Hours";

				break;

			case 'LAST7':

				$color = getStatusColorModified("LAST7");

				$task_status = "In Last 2 to 7 Days";

				break;

			case 'LAST15':

				$color = getStatusColorModified("LAST15");

				$task_status = "In Last 8 to 15 Days";

				break;

			case 'LAST30':

				$color = getStatusColorModified("LAST30");

				$task_status = "In Last 16 to 30 Days";

				break;

			case 'LAST30PLUS':

				$color = getStatusColorModified("LAST30PLUS");

				$task_status = "More Than 30 Days";

				break;	

		}

		$data['task_data'] = $data[$requestStatus];

		//echo "<pre>";

		//print_r($data['task_data']);exit;

		$data['task_status'] = $task_status;

		$data['task_color'] = $color;

		$data['project_list'] =  $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));

		

		$this->load->view('DashboardProjectModified', $data);



	}



	public function StageWiseActivityModified(){

		$task_status = $this->uri->segment(3);

		$project_id = $this->uri->segment(4);

		$task_status = $this->uri->segment(3);

		$requestStatus = $task_status = decrypt($task_status);

		$filter_project_id='';

		if(isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id']!=''){ $filter_project_id = $_SESSION['filter_project_id'];}

		

		if(@$task_status!='' && $project_id!=''){		

			$filter_project_id='';

			$cond = ['project_id' => $project_id, "activity_delete_status" => "no"];

			## LAST MODIFIED PROGRESS

			$data['LAST24'] = [];	

			$data['LAST7'] = [];

			$data['LAST15'] = [];

			$data['LAST30'] = [];

			$data['LAST30PLUS'] = [];

			$data['total_activites'] = $this->CommonMdl->getResult('tbl_project_task_activity', '*', $cond);

			//print_data($data['total_activites']);

			$data['projectT'] = $this->CommonMdl->getRow('tbl_project', '*',['project_id' => $project_id]);

			foreach ($data['total_activites'] as $key => $activity) {			

				$current_date = date('Y-m-d');

				$lastModifiedInDays = lastModifiedInDay($activity->updated_on, $current_date);

				$activity->lastModifiedInDays = $lastModifiedInDays;

				if($lastModifiedInDays<=1){

					$activity->currentTaskStatus = "LAST24";

					$activity->color = getStatusColorModified("completed");

					array_push($data['LAST24'], (array)$activity);

				}else if($lastModifiedInDays>1 && $lastModifiedInDays<=7){

					$activity->currentTaskStatus = "LAST7";

					$activity->color = getStatusColorModified("LAST7");

					array_push($data['LAST7'], (array)$activity);

				}else if($lastModifiedInDays>7 && $lastModifiedInDays<=15){

					$activity->currentTaskStatus = "LAST15";

					$activity->color = getStatusColorModified("LAST15");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['LAST15'], (array)$activity);

				}else if($lastModifiedInDays>15 && $lastModifiedInDays<=30){

					$activity->currentTaskStatus = "LAST30";

					$activity->color = getStatusColorModified("LAST30");

					array_push($data['LAST30'], (array)$activity);

				}else if($lastModifiedInDays>30){

					$activity->currentTaskStatus = "LAST30PLUS";

					$activity->color = getStatusColorModified("LAST30PLUS");

					array_push($data['LAST30PLUS'], (array)$activity);

				}

				

			}

			switch ($task_status) {

				case 'LAST24':

					$color = getStatusColorModified("LAST24':");

					$task_status = "In Last 24 Hours";

					break;

				case 'LAST7':

					$color = getStatusColorModified("LAST7");

					$task_status = "In Last 2 to 7 Days";

					break;

				case 'LAST15':

					$color = getStatusColorModified("LAST15");

					$task_status = "In Last 8 to 15 Days";

					break;

				case 'LAST30':

					$color = getStatusColorModified("LAST30");

					$task_status = "In Last 16 to 30 Days";

					break;

				case 'LAST30PLUS':

					$color = getStatusColorModified("LAST30PLUS");

					$task_status = "More Than 30 Days";

					break;	

			}

			

			// print_r($delayedTaskArr); die;

			$data['task_status'] = $task_status;

			$data['task_data'] = $data[$requestStatus];			

			$data['project_id'] = $project_id;

			$data['task_color'] = $color;

			//print_data($data['task_data']);

			$data['stage_list'] = $this->CommonMdl->getResult('tbl_project_stage',$clms='*',array('stage_status'=> 1));

			// echo "<pre>";

			// print_r($data['task_data']); die;

			$this->load->view('StageWiseActivityModified', $data);

		}else{

			redirect('/dashboard/dashboardreporting');

		}

	}



	public function TrackWiseActivityModified(){

		$task_status = $this->uri->segment(3);

		$project_id = $this->uri->segment(4);

		$task_status = $this->uri->segment(3);

		$requestStatus = $task_status = decrypt($task_status);

		$filter_project_id='';

		if(isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id']!=''){ $filter_project_id = $_SESSION['filter_project_id'];}

		

		if(@$task_status!='' && $project_id!=''){		

			$filter_project_id='';

			$cond = ['project_id' => $project_id, "activity_delete_status" => "no"];

			## LAST MODIFIED PROGRESS

			$data['LAST24'] = [];	

			$data['LAST7'] = [];

			$data['LAST15'] = [];

			$data['LAST30'] = [];

			$data['LAST30PLUS'] = [];

			$data['total_activites'] = $this->CommonMdl->getResult('tbl_project_task_activity', '*', $cond);

			$data['projectT'] = $this->CommonMdl->getRow('tbl_project', '*',['project_id' => $project_id]);

			foreach ($data['total_activites'] as $key => $activity) {			

				$current_date = date('Y-m-d');

				$lastModifiedInDays = lastModifiedInDay($activity->updated_on, $current_date);

				$activity->lastModifiedInDays = $lastModifiedInDays;

				if($lastModifiedInDays<=1){

					$activity->currentTaskStatus = "LAST24";

					$activity->color = getStatusColorModified("completed");

					array_push($data['LAST24'], (array)$activity);

				}else if($lastModifiedInDays>1 && $lastModifiedInDays<=7){

					$activity->currentTaskStatus = "LAST7";

					$activity->color = getStatusColorModified("LAST7");

					array_push($data['LAST7'], (array)$activity);

				}else if($lastModifiedInDays>7 && $lastModifiedInDays<=15){

					$activity->currentTaskStatus = "LAST15";

					$activity->color = getStatusColorModified("LAST15");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($data['LAST15'], (array)$activity);

				}else if($lastModifiedInDays>15 && $lastModifiedInDays<=30){

					$activity->currentTaskStatus = "LAST30";

					$activity->color = getStatusColorModified("LAST30");

					array_push($data['LAST30'], (array)$activity);

				}else if($lastModifiedInDays>30){

					$activity->currentTaskStatus = "LAST30PLUS";

					$activity->color = getStatusColorModified("LAST30PLUS");

					array_push($data['LAST30PLUS'], (array)$activity);

				}

				

			}

			switch ($task_status) {

				case 'LAST24':

					$color = getStatusColorModified("LAST24':");

					$task_status = "In Last 24 Hours";

					break;

				case 'LAST7':

					$color = getStatusColorModified("LAST7");

					$task_status = "In Last 2 to 7 Days";

					break;

				case 'LAST15':

					$color = getStatusColorModified("LAST15");

					$task_status = "In Last 8 to 15 Days";

					break;

				case 'LAST30':

					$color = getStatusColorModified("LAST30");

					$task_status = "In Last 16 to 30 Days";

					break;

				case 'LAST30PLUS':

					$color = getStatusColorModified("LAST30PLUS");

					$task_status = "More Than 30 Days";

					break;	

			}

			

			// print_r($delayedTaskArr); die;

			$data['task_status'] = $task_status;

			$data['task_data'] = $data[$requestStatus];			

			$data['project_id'] = $project_id;

			$data['task_color'] = $color;

			$data['track_list'] = $this->CommonMdl->getResult('tbl_project_track',$clms='*',array('project_id'=>$project_id));

			// echo "<pre>";

			// print_r($data['task_data']); die;

			$this->load->view('DashboardTrackModified', $data);

		}else{

			redirect('/dashboard/dashboardreporting');

		}

	}



public function ActivityListing(){



		if($this->input->post('q')){



		$type = $this->input->post('task_status_type');

		$project_track_id = $this->input->post('project_track_id');

		$project_id = $this->input->post('project_id');

		$project_parent_task_id = $this->input->post('project_parent_task_id');

		$ses_ref = $this->input->post('task_ids');

		$task_days_status_type = $this->input->post('task_days_status_type');

		$task_days_status_type = decrypt($task_days_status_type);

		$whr = "WHERE activity_delete_status = 'no'";

		

		if($project_track_id != 0){

		 	$whr .= ' AND project_track_id = '.$project_track_id;

			

		}



		// if($ses_ref != '' && !isset($project_track_id)){

		if($ses_ref != ''){

			if(isset($_SESSION['SEP_CASE'][$ses_ref])){

				$task_ids = $_SESSION['SEP_CASE'][$ses_ref];

			}

			$task_ids = decrypt($task_ids);

			$task_ids = array_unique(explode(',', $task_ids));

			$ids = '(' . implode(',', $task_ids) .')';

			$whr .= ' AND project_task_activity_id IN '.$ids;

		}





		$sql = "SELECT * FROM tbl_project_task_activity ".$whr;



		$activities = $this->CustomMdl->rawQuery($sql);



		## LAST MODIFIED PROGRESS

		$data['LAST24'] = [];	

		$data['LAST7'] = [];

		$data['LAST15'] = [];

		$data['LAST30'] = [];

		$data['LAST30PLUS'] = [];

		foreach ($activities as $key => $activity) {

			

			$activity = (object) $activity;		

			$current_date = date('Y-m-d');

			$lastModifiedInDays = lastModifiedInDay($activity->updated_on, $current_date);

			$activity->lastModifiedInDays = $lastModifiedInDays;

			if($lastModifiedInDays<=1){

				$activity->currentTaskStatus = "LAST24";

				$activity->color = getStatusColorModified("completed");

				array_push($data['LAST24'], (array)$activity);

			}else if($lastModifiedInDays>1 && $lastModifiedInDays<=7){

				$activity->currentTaskStatus = "LAST7";

				$activity->color = getStatusColorModified("LAST7");

				array_push($data['LAST7'], (array)$activity);

			}else if($lastModifiedInDays>7 && $lastModifiedInDays<=15){

				$activity->currentTaskStatus = "LAST15";

				$activity->color = getStatusColorModified("LAST15");

				//array_push($data['delayedTaskArr'], (array)$task);

				array_push($data['LAST15'], (array)$activity);

			}else if($lastModifiedInDays>15 && $lastModifiedInDays<=30){

				$activity->currentTaskStatus = "LAST30";

				$activity->color = getStatusColorModified("LAST30");

				array_push($data['LAST30'], (array)$activity);

			}else if($lastModifiedInDays>30){

				$activity->currentTaskStatus = "LAST30PLUS";

				$activity->color = getStatusColorModified("LAST30PLUS");

				array_push($data['LAST30PLUS'], (array)$activity);

			}	

			

		}

		



		$data['completed'] = [];

		$data['delayed'] = [];

		$data['notstart'] = [];

		$data['ontime'] = [];

		$totalDays = 0;

		$totalWeightageProgress=0;



		foreach ($data[$task_days_status_type] as $key => $activity) {



		

			$activity = (object) $activity;

			

			if(!empty($project_parent_task_id)){

				if($this->CustomMdl->rootParentTaskIdEcho($activity->project_task_id) != $project_parent_task_id)

				{

					continue;

				}



			} 

			if($activity->project_track_id != 0){	

				$project_track = $this->CommonMdl->getRow('tbl_project_track','project_track_title',array('project_track_id'=>$activity->project_track_id));

				$activity->project_track_title = $project_track->project_track_title;

			}else{

				$activity->project_track_title = $activity->project_track_id;

			}	



			$project_task_id = $this->CustomMdl->rootParentTaskIdEcho($activity->project_task_id);

			// print_data($project_task_id);

			$parent_tasks = $this->CommonMdl->getRow('tbl_project_task','task_title',array('project_task_id'=>$project_task_id));



			$activity->parent_task = $parent_tasks->task_title;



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



			$diffrenceInProgress = round(($requiredPercentage - $activity->activity_progress), 2);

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

				$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

				$unit = " days<br/>";



				$expectedEndDateLabel = "Expected End Date :";

				$expectedEndDateValue = Date('M j, Y', strtotime($activity->activity_end_date. ' - '.$taskDelayedBy.' days'))."<br/>";

			}

			if($activity->activity_progress==100){

				$delayedByLabel = "Completed On :";

				$taskDelayedBy = date('Y-m-d', strtotime($activity->activity_completed_on));

				$unit = "";

			}

			$activity->diffrenceInProgress = $diffrenceInProgress;

			$activity->delayedByLabel = $delayedByLabel;

			$activity->taskDelayedBy = $taskDelayedBy;

			$_SESSION['task_titles'] = array();

			

			$parents = $this->CustomMdl->allParentNames($activity->project_task_id);

			$parentNames = "";

			$parents = array_reverse($parents);

			foreach ($parents as $key => $value) {

				$connector = " -> ";



				$parentNames = ($parentNames!="") ? $parentNames.$connector.$value : $value;

			}

			

			$activity->taskNames = $parentNames;

			



			## CALCULATION OF REQUIRED %



			## STATUS OF TASK

			$current_date = date('Y-m-d');

			$activity->lastModifiedInDays = lastModifiedInDay($activity->updated_on, $current_date);

			// if($diffrenceInProgress<0){

			// 	echo $activity->actualProgress;exit;

			// }

			if($taskDelayedBy && $activity->activity_progress!=100 && $diffrenceInProgress>0){

				$activity->status = "Delayed";

				$activity->color = getStatusColor("delayed");

				array_push($data['delayed'], $activity);

			}else if($activity->activity_progress==100){

				$activity->status = "Completed";

				$activity->color = getStatusColor("completed");

				array_push($data['completed'], $activity);

			}else if($activity->activity_progress<100 && (strtotime($activity->activity_end_date) < strtotime($current_date))){

				$activity->status = "Delayed";

				$activity->color = getStatusColor("delayed");

				array_push($data['delayed'], $activity);

			}else if($activity->activity_progress==0 && (strtotime($activity->activity_start_date) > strtotime($current_date))){

				$activity->status = "Not Started";

				$delayedByLabel = "";

				$taskDelayedBy = "";

				$unit = "";

				$expectedEndDateLabel = "";

				$expectedEndDateValue = "";

				$activity->color = getStatusColor("notstart");

				array_push($data['notstart'], $activity);

			}else if($activity->activity_progress<100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))){

				$activity->status = "Ontime";

				$activity->color = getStatusColor("ontime");

				array_push($data['ontime'], $activity);

			}





				

		}





		//print_data($data);

		$data['activities'] = $data[$type];



		//print_data($data['activities']);



		$html['_html'] = $this->load->view('ajax/DashboardActivityListAjaxView',$data,true);

		return $this->output->set_content_type('application/json')->set_output(json_encode($html));



			// print_data($data['activities']);

	}else{



			$task_days_status_type = @$this->uri->segment(3);

			$ses_ref = @$this->uri->segment(4);

		if(isset($_SESSION['SEP_CASE'][$ses_ref])){

			$task_ids = $_SESSION['SEP_CASE'][$ses_ref];

		}

			// $task_ids = @$this->uri->segment(4);

			$task_ids = decrypt($task_ids);

			$task_ids = array_unique(explode(',', $task_ids));

			$ids = '(' . implode(',', $task_ids) .')';

			$data['task_days_status_type'] = $task_days_status_type;

	

			$sql = "SELECT * FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_task_activity_id IN ".$ids;



			// print_data($sql);

			

			$data['records'] = $this->CustomMdl->rawQuery($sql);

	

			// $data['parent_task'] = $this->CustomMdl->rootParentTaskId($data['records'][0]['project_task_activity_id']);

			

			$data['track_list'] = $this->CommonMdl->getResult('tbl_project_track','project_track_id,project_track_title',array('project_id'=>$data['records'][0]['project_id']));



			$data['parent_tasks'] = $this->CommonMdl->getResult('tbl_project_task','project_task_id,task_title',array('project_id'=>$data['records'][0]['project_id'],'project_task_parent_id'=>0));



			foreach ($data['records'] as $key => $value) {

				

			$project_task_id = $this->CustomMdl->rootParentTaskIdEcho($value['project_task_id']);

			// print_data($project_task_id);

			$parent_tasks = $this->CommonMdl->getRow('tbl_project_task','task_title',array('project_task_id'=>$project_task_id));



			$data['records'][$key]['parent_task'] = $parent_tasks->task_title;



			}

			



		$project = $this->CommonMdl->getRow('tbl_project','project_title',array('project_id'=>$data['records'][0]['project_id']));

		$data['project_title'] = $project->project_title;



		if(!empty($data['records'][0]['project_track_id'])){



		$track = $this->CommonMdl->getRow('tbl_project_track','project_track_title',array('project_track_id'=>$data['records'][0]['project_track_id']));

		$data['project_track_title'] = $track->project_track_title;



		}





			$data['task_ids'] = @$this->uri->segment(4);

			

			// print_data($data);



			$this->load->view('DashboardModifiedActivity', $data);



		}



	}





	public function projectTasksAjax(){





		$project_id=''; $project_track_id='';



		if($this->input->post('project_id')){

			$project_id = $this->input->post('project_id');

			$data['project_tasks'] =  $this->CommonMdl->getResult('tbl_project_task','project_task_id,task_title',array('project_id'=>$project_id,'task_delete_status'=>'no' ,'project_task_parent_id'=>0),array('col_name'=>'sort_order','order'=>'asc'));



		}

		if($this->input->post('project_track_id')){

			$project_track_id = $this->input->post('project_track_id');

			$data['project_tasks'] =  $this->CommonMdl->getResult('tbl_project_task','project_task_id,task_title',array('project_track_id'=>$project_track_id,'task_delete_status'=>'no','project_task_parent_id'=>0),array('col_name'=>'sort_order','order'=>'asc'));



		}



		$html['_html'] = $this->load->view('ajax/ActivityFilterTaskDropdownAjax',$data,true);

        return $this->output->set_content_type('application/json')->set_output(json_encode($html));







	}







// Activity Count Ajax data



	public function TotalActivityCountAjax($project_id = 0){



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

				$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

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

	public function TotalActivityCountAjaxCritical($project_id = 0){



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

				$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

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







	public function DashboardTasksActivityListing(){



		$type = decrypt($this->uri->segment(3));

		$projectId = decrypt($this->uri->segment(4));

		// $data['type'] = $project->project_title;

		

		$project = $this->CommonMdl->getRow('tbl_project','project_title',array('project_id'=>$projectId));

		$data['project_title'] = $project->project_title;



		$activities = $this->CommonMdl->getResult('tbl_project_task_activity', '*', array('project_id' => $projectId,'activity_delete_status'=>'no'));



		$data['completed'] = [];

		$data['delayed'] = [];

		$data['notstart'] = [];

		$data['ontime'] = [];

		$totalDays = 0;

		$totalWeightageProgress=0;

		foreach ($activities as $key => $activity) {



		$totalDays = $totalDays + getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);

		if($activity->project_track_id != 0){	

			$project_track = $this->CommonMdl->getRow('tbl_project_track','project_track_title',array('project_track_id'=>$activity->project_track_id));

			$activity->project_track_title = $project_track->project_track_title;

		}else{

			$activity->project_track_title = $activity->project_track_id;

		}	



				if($activity->project_stage_id != 0){	

			$project_stage = $this->CommonMdl->getRow('tbl_project_stage','stage_name',array('project_stage_id'=>$activity->project_stage_id));

			$activity->stage_name = $project_stage->stage_name;

		}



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

				$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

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

			$_SESSION['task_titles'] = array();

			

			$parents = $this->CustomMdl->allParentNames($activity->project_task_id);

			$parentNames = "";

			$parents = array_reverse($parents);

			foreach ($parents as $key => $value) {

				$connector = " -> ";



				$parentNames = ($parentNames!="") ? $parentNames.$connector.$value : $value;

			}

			

			$activity->taskNames = $parentNames;



			## CALCULATION OF REQUIRED %



			## STATUS OF TASK

			$current_date = date('Y-m-d');

			// if($diffrenceInProgress<0){

			// 	echo $activity->actualProgress;exit;

			// }

			if($taskDelayedBy && $activity->actualProgress!=100 && $diffrenceInProgress>0){

				$activity->status = "Delayed";

				$activity->color = getStatusColor("delayed");

				array_push($data['delayed'], $activity);

			}else if($activity->actualProgress==100){

				$activity->status = "Completed";

				$activity->color = getStatusColor("completed");

				array_push($data['completed'], $activity);

			}else if($activity->actualProgress<100 && (strtotime($activity->activity_end_date) < strtotime($current_date))){

				$activity->status = "Delayed";

				$activity->color = getStatusColor("delayed");

				array_push($data['delayed'], $activity);

			}else if($activity->actualProgress==0 && (strtotime($activity->activity_start_date) > strtotime($current_date))){

				$activity->status = "Not Started";

				$delayedByLabel = "";

				$taskDelayedBy = "";

				$unit = "";



				$expectedEndDateLabel = "";

				$expectedEndDateValue = "";



				$activity->color = getStatusColor("notstart");

				array_push($data['notstart'], $activity);

			}else if($activity->actualProgress<100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))){

				$activity->status = "Ontime";

				$activity->color = getStatusColor("ontime");

				array_push($data['ontime'], $activity);

			}





				

		}







		$data['activities'] = $data[$type];

		// print_data($data['activities']);



		$this->load->view('TasksActivityStatusView', $data);



	}



	public function DashboardTasksActivityListingCritical(){



		$type = decrypt($this->uri->segment(3));

		$projectId = decrypt($this->uri->segment(4));

		// $data['type'] = $project->project_title;

		

		$project = $this->CommonMdl->getRow('tbl_project','project_title',array('project_id'=>$projectId));

		$data['project_title'] = $project->project_title;



		$activities = $this->CommonMdl->getResult('tbl_project_task_activity', '*', array('project_id' => $projectId,'activity_delete_status'=>'no', 'activity_critical' => 'yes'));



		$data['completed'] = [];

		$data['delayed'] = [];

		$data['notstart'] = [];

		$data['ontime'] = [];

		$totalDays = 0;

		$totalWeightageProgress=0;

		foreach ($activities as $key => $activity) {



		$totalDays = $totalDays + getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);

		if($activity->project_track_id != 0){	

			$project_track = $this->CommonMdl->getRow('tbl_project_track','project_track_title',array('project_track_id'=>$activity->project_track_id));

			$activity->project_track_title = $project_track->project_track_title;

		}else{

			$activity->project_track_title = $activity->project_track_id;

		}	



				if($activity->project_stage_id != 0){	

			$project_stage = $this->CommonMdl->getRow('tbl_project_stage','stage_name',array('project_stage_id'=>$activity->project_stage_id));

			$activity->stage_name = $project_stage->stage_name;

		}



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

				$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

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

			$_SESSION['task_titles'] = array();

			

			$parents = $this->CustomMdl->allParentNames($activity->project_task_id);

			$parentNames = "";

			$parents = array_reverse($parents);

			foreach ($parents as $key => $value) {

				$connector = " -> ";



				$parentNames = ($parentNames!="") ? $parentNames.$connector.$value : $value;

			}

			

			$activity->taskNames = $parentNames;



			## CALCULATION OF REQUIRED %



			## STATUS OF TASK

			$current_date = date('Y-m-d');

			// if($diffrenceInProgress<0){

			// 	echo $activity->actualProgress;exit;

			// }

			if($taskDelayedBy && $activity->actualProgress!=100 && $diffrenceInProgress>0){

				$activity->status = "Delayed";

				$activity->color = getStatusColor("delayed");

				array_push($data['delayed'], $activity);

			}else if($activity->actualProgress==100){

				$activity->status = "Completed";

				$activity->color = getStatusColor("completed");

				array_push($data['completed'], $activity);

			}else if($activity->actualProgress<100 && (strtotime($activity->activity_end_date) < strtotime($current_date))){

				$activity->status = "Delayed";

				$activity->color = getStatusColor("delayed");

				array_push($data['delayed'], $activity);

			}else if($activity->actualProgress==0 && (strtotime($activity->activity_start_date) > strtotime($current_date))){

				$activity->status = "Not Started";

				$delayedByLabel = "";

				$taskDelayedBy = "";



				$expectedEndDateLabel = "";

				$expectedEndDateValue = "";



				$unit = "";

				$activity->color = getStatusColor("notstart");

				array_push($data['notstart'], $activity);

			}else if($activity->actualProgress<100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))){

				$activity->status = "Ontime";

				$activity->color = getStatusColor("ontime");

				array_push($data['ontime'], $activity);

			}





				

		}







		$data['activities'] = $data[$type];

		// print_data($data['activities']);



		$this->load->view('TasksActivityStatusViewCritical', $data);



	}



	public function TotalDependentAjax($project_id){

		// echo $project_id;exit;

		$dependency = $this->CustomMdl->getResultDependent('tbl_project_task_dependencies','*', array('project_id'=>$project_id));

		$taskArray = [];

		$totalTaskArr = [];

		foreach ($dependency as $key => $depend) {

			if($depend->dependent_project_task_id!=0){

				if(!in_array($depend->dependent_project_task_id, $taskArray)){

					array_push($taskArray, $depend->dependent_project_task_id);

					$task = $this->CommonMdl->getRow('tbl_project_task','*', array('project_task_id'=>$depend->dependent_project_task_id, 'task_delete_status' => 'no'));

					if(!empty($task)){

						$task->project_task_dependencies_id = $depend->project_task_dependencies_id;

						array_push($totalTaskArr, $task);

					}

					

				}

			}else if($depend->dependent_project_track_id!=0){

				$taskInTrack = $this->CommonMdl->getResult('tbl_project_task','*', array('project_track_id'=>$depend->dependent_project_track_id, 'project_task_parent_id' => 0, 'task_delete_status' => 'no'));

				foreach ($taskInTrack as $key => $task) {

					if(!in_array($task->project_task_id, $taskArray)){

						array_push($taskArray, $task->project_task_id);

						$task->project_task_dependencies_id = $depend->project_task_dependencies_id;

						array_push($totalTaskArr, $task);

					}

				}

			}else{

				$taskInProject = $this->CommonMdl->getResult('tbl_project_task','*', array('project_id'=>$depend->project_id, 'project_task_parent_id' => 0, 'task_delete_status' => 'no'));

				foreach ($taskInProject as $key => $task) {

					if(!in_array($task->project_task_id, $taskArray)){

						array_push($taskArray, $task->project_task_id);

						$task->project_task_dependencies_id = $depend->project_task_dependencies_id;

						array_push($totalTaskArr, $task);

					}

				}

			}

		}



		$not_startedTaskArr = [];	

		$on_timeTaskArr = [];	

		$completedTaskArr = [];	

		$delayedTaskArr = [];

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

				$unit = " days<br/>";



				$expectedEndDateLabel = "Expected End Date :";

				$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' + '.$taskDelayedBy.' days'))."<br/>";

			}else{

				$delayedByLabel = "Ahead by :";

				$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

				$unit = " days<br/>";



				$expectedEndDateLabel = "Expected End Date :";

				$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' - '.$taskDelayedBy.' days'))."<br/>";

			}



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

				$expectedEndDateLabel = "";

				$expectedEndDateValue = "";

				

			}else if($task->progress<100 && (strtotime($task->task_end_date) >= strtotime($current_date))){

				$task->currentTaskStatus = "ontime";

				$task->color = getStatusColor("ontime");

				array_push($on_timeTaskArr, (array)$task);

			}

		}

		

		$totalTask = count($totalTaskArr);

		$not_startedTask = count($not_startedTaskArr);

		$on_timeTask = count($on_timeTaskArr);

		$completedTask = count($completedTaskArr);

		//$on_timeTask = ($on_timeTask-$completedTask);

		$delayedTask = count($delayedTaskArr);

		//print_data($delayedTaskArr);

		$graphData = array();

	   	## push not started task data

		$track='no';

		$pro_task_id_arr=array();

		foreach($not_startedTaskArr as $taskVal){ 

			// if($project_id == $taskVal['project_id']){ 

				array_push($pro_task_id_arr, $taskVal['project_task_id']);

				if($taskVal['project_track_id'] != 0){ 

					$track='no';

				}

			// }

		}

		$status_type = 'notstart';

		$pro_task_id_str = implode(",",$pro_task_id_arr);

		$encryptVal = encrypt($pro_task_id_str);

		// if($track=='no'){ $baseUrl = base_url('dashboard/taskdependencyreporting/'.$status_type.'/'.$encryptVal.'/depend'.'/'.$project_id); }else{ $baseUrl = base_url('dashboard/trackreporting/'.$status_type.'/'.$project_id); }

	   $baseUrl = base_url('dashboard/projectdependentreportingtimeline/'.$status_type.'/'.$encryptVal);

		//$baseUrl = base_url('dashboard/projectdependentreportingtimeline/');

	   $percentage_Completed = ($totalTask) ? round(($not_startedTask/$totalTask) * 100) : 0;

	   $name = 'Not Started '.$not_startedTask;

	   $total = $not_startedTask;

	   $completed = array(

		   'name' => $name,

		   'total1' => $totalTask,

		   'y' => $percentage_Completed,

		   'url' => $baseUrl,

		   'total_records' => "<b>Total not started task: ".$total."</b>",

		   'total_records_current' => $total,

		   'color' => "#a7a7a7"

	   );

	   array_push($graphData, $completed);

		

	   ## push ontime task data

	    $track='no';

		$pro_task_id_arr=array();

		foreach($on_timeTaskArr as $taskVal){ 

			// if($project_id == $taskVal['project_id']){ 

				array_push($pro_task_id_arr, $taskVal['project_task_id']);

				if($taskVal['project_track_id'] != 0){ 

					$track='no';

				}

			// }

		}

		$status_type = 'ontime';

		$pro_task_id_str = implode(",",$pro_task_id_arr);

		$encryptVal = encrypt($pro_task_id_str);

		$baseUrl = base_url('dashboard/projectdependentreportingtimeline/'.$status_type.'/'.$encryptVal);

	   

	    $percentage_Completed = ($totalTask) ? round(($on_timeTask/$totalTask) * 100) : 0;

	    $name = 'On Time Task '.$on_timeTask;

	    $total = $on_timeTask;

	    $completed = array(

		   'name' => $name,

		   'total1' => $totalTask,

		   'y' => $percentage_Completed,

		   'url' => $baseUrl,

		   'total_records' => "<b>Total on track task: ".$total."</b>",

		   'total_records_current' => $total,

		   'color' => "#546de4"

	   );

	   array_push($graphData, $completed);

	   

	   

	   ## push delayed tasks data

	    $track='no';

		$pro_task_id_arr=array();

		foreach($delayedTaskArr as $taskVal){ 

			// if($project_id == $taskVal['project_id']){ 

				array_push($pro_task_id_arr, $taskVal['project_task_id']);

				if($taskVal['project_track_id'] != 0){ 

					$track='no';

				}

			// }

		}

		//print_data($delayedTaskArr);

		$status_type = 'delayed';

		$pro_task_id_str = implode(",",$pro_task_id_arr);

		//print_data($pro_task_id_arr);

		$encryptVal = encrypt($pro_task_id_str);

		$baseUrl = base_url('dashboard/projectdependentreportingtimeline/'.$status_type.'/'.$encryptVal);

	   

	   	$percentage_Completed = ($totalTask) ? round(($delayedTask/$totalTask) * 100) : 0;

	   	$name = 'Delayed Task '.$delayedTask;

	   	$total = $delayedTask;

	   	$delayed = array(

		   'name' => $name,

		   'total1' => $totalTask,

		   'y' => $percentage_Completed,

		   'url' => $baseUrl,

		   'total_records' => "<b>Total delayed : ".$total."</b>",

		   'total_records_current' => $total,

		   'color' => "#fa6f57"

	   );

	   array_push($graphData, $delayed);

	   

	   ## push Completed task data

	    $track='no';

		$pro_task_id_arr=array();

		foreach($completedTaskArr as $taskVal){ 

			// if($project_id == $taskVal['project_id']){ 

				array_push($pro_task_id_arr, $taskVal['project_task_id']);

				if($taskVal['project_track_id'] != 0){ 

					$track='no';

				}

			// }

		}

		$status_type = 'completed';

		$pro_task_id_str = implode(",",$pro_task_id_arr);

		$encryptVal = encrypt($pro_task_id_str);

		$baseUrl = base_url('dashboard/projectdependentreportingtimeline/'.$status_type.'/'.$encryptVal);

	   

	   $percentage_Completed = ($totalTask) ? round(($completedTask/$totalTask) * 100) : 0;

	   $name = 'Completed Tasks '.$completedTask;

	   $total = $completedTask;

	   $completed = array(

		   'name' => $name,

		   'total1' => $totalTask,

		   'y' => $percentage_Completed,

		   'url' => $baseUrl,

		   'total_records' => "<b>Total completed : ".$total."</b>",

		   'total_records_current' => $total,

		   'color' => "#8eb15a"

	   );

	   array_push($graphData, $completed);

	   return $graphData;

	}



	public function TotalDependentReverseAjax($project_id){

		// echo $project_id;exit;

		$dependency = $this->CustomMdl->getResultDependent('tbl_project_task_dependencies','*', array('dependent_project_id'=>$project_id));



		$taskArray = [];

		$totalTaskArr = [];

		foreach ($dependency as $key => $depend) {

			if($depend->dependent_project_task_id!=0){

				if(!in_array($depend->dependent_project_task_id, $taskArray)){

					array_push($taskArray, $depend->dependent_project_task_id);

					$task = $this->CommonMdl->getRow('tbl_project_task','*', array('project_task_id'=>$depend->dependent_project_task_id, 'task_delete_status' => 'no'));

					if(!empty($task)){

						$task->project_task_dependencies_id = $depend->project_task_dependencies_id;

						array_push($totalTaskArr, $task);

					}

				}

			}else if($depend->dependent_project_track_id!=0){

				$taskInTrack = $this->CommonMdl->getResult('tbl_project_task','*', array('project_track_id'=>$depend->dependent_project_track_id, 'project_task_parent_id' => 0, 'task_delete_status' => 'no'));

				foreach ($taskInTrack as $key => $task) {

					if(!in_array($task->project_task_id, $taskArray)){

						array_push($taskArray, $task->project_task_id);

						$task->project_task_dependencies_id = $depend->project_task_dependencies_id;

						array_push($totalTaskArr, $task);

					}

				}

			}else{

				$taskInProject = $this->CommonMdl->getResult('tbl_project_task','*', array('project_id'=>$depend->dependent_project_id, 'project_task_parent_id' => 0, 'task_delete_status' => 'no'));

				foreach ($taskInProject as $key => $task) {

					if(!in_array($task->project_task_id, $taskArray)){

						array_push($taskArray, $task->project_task_id);

						$task->project_task_dependencies_id = $depend->project_task_dependencies_id;

						array_push($totalTaskArr, $task);

					}

				}

			}

		}



		$not_startedTaskArr = [];	

		$on_timeTaskArr = [];	

		$completedTaskArr = [];	

		$delayedTaskArr = [];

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

				$unit = " days<br/>";



				$expectedEndDateLabel = "Expected End Date :";

				$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' + '.$taskDelayedBy.' days'))."<br/>";

			}else{

				$delayedByLabel = "Ahead by :";

				$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

				$unit = " days<br/>";



				$expectedEndDateLabel = "Expected End Date :";

				$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' - '.$taskDelayedBy.' days'))."<br/>";

			}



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

				$expectedEndDateLabel = "";

				$expectedEndDateValue = "";

				

			}else if($task->progress<100 && (strtotime($task->task_end_date) >= strtotime($current_date))){

				$task->currentTaskStatus = "ontime";

				$task->color = getStatusColor("ontime");

				array_push($on_timeTaskArr, (array)$task);

			}

		}

		

		$totalTask = count($totalTaskArr);

		$not_startedTask = count($not_startedTaskArr);

		$on_timeTask = count($on_timeTaskArr);

		$completedTask = count($completedTaskArr);

		//$on_timeTask = ($on_timeTask-$completedTask);

		$delayedTask = count($delayedTaskArr);

		//print_data($delayedTaskArr);

		$graphData = array();

	   	## push not started task data

		$track='no';

		$pro_task_id_arr=array();

		foreach($not_startedTaskArr as $taskVal){ 

			// if($project_id == $taskVal['project_id']){ 

				array_push($pro_task_id_arr, $taskVal['project_task_id']);

				if($taskVal['project_track_id'] != 0){ 

					$track='no';

				}

			// }

		}

		$status_type = 'notstart';

		$pro_task_id_str = implode(",",$pro_task_id_arr);

		$encryptVal = encrypt($pro_task_id_str);

		if($track=='no'){ $baseUrl = base_url('dashboard/taskdependencyreporting/'.$status_type.'/'.$encryptVal.'/dependreverse'.'/'.$project_id); }else{ $baseUrl = base_url('dashboard/trackreporting/'.$status_type.'/'.$project_id); }

	   

	   $percentage_Completed = ($totalTask) ? round(($not_startedTask/$totalTask) * 100) : 0;

	   $name = 'Not Started '.$not_startedTask;

	   $total = $not_startedTask;

	   $completed = array(

		   'name' => $name,

		   'total1' => $totalTask,

		   'y' => $percentage_Completed,

		   'url' => $baseUrl,

		   'total_records' => "<b>Total not started task: ".$total."</b>",

		   'total_records_current' => $total,

		   'color' => "#a7a7a7"

	   );

	   array_push($graphData, $completed);

		

	   ## push ontime task data

	    $track='no';

		$pro_task_id_arr=array();

		foreach($on_timeTaskArr as $taskVal){ 

			// if($project_id == $taskVal['project_id']){ 

				array_push($pro_task_id_arr, $taskVal['project_task_id']);

				if($taskVal['project_track_id'] != 0){ 

					$track='no';

				}

			// }

		}

		$status_type = 'ontime';

		$pro_task_id_str = implode(",",$pro_task_id_arr);

		$encryptVal = encrypt($pro_task_id_str);

		if($track=='no'){ $baseUrl = base_url('dashboard/taskdependencyreporting/'.$status_type.'/'.$encryptVal.'/dependreverse'.'/'.$project_id); }else{ $baseUrl = base_url('dashboard/trackreporting/'.$status_type.'/'.$project_id); }

	   

	   $percentage_Completed = ($totalTask) ? round(($on_timeTask/$totalTask) * 100) : 0;

	   $name = 'On Time Task '.$on_timeTask;

	   $total = $on_timeTask;

	   $completed = array(

		   'name' => $name,

		   'total1' => $totalTask,

		   'y' => $percentage_Completed,

		   'url' => $baseUrl,

		   'total_records' => "<b>Total on track task: ".$total."</b>",

		   'total_records_current' => $total,

		   'color' => "#546de4"

	   );

	   array_push($graphData, $completed);

	   

	   

	   ## push delayed tasks data

	    $track='no';

		$pro_task_id_arr=array();

		foreach($delayedTaskArr as $taskVal){ 

			// if($project_id == $taskVal['project_id']){ 

				array_push($pro_task_id_arr, $taskVal['project_task_id']);

				if($taskVal['project_track_id'] != 0){ 

					$track='no';

				}

			// }

		}

		//print_data($delayedTaskArr);

		$status_type = 'delayed';

		$pro_task_id_str = implode(",",$pro_task_id_arr);

		//print_data($pro_task_id_arr);

		$encryptVal = encrypt($pro_task_id_str);

		if($track=='no'){ $baseUrl = base_url('dashboard/taskdependencyreporting/'.$status_type.'/'.$encryptVal.'/dependreverse'.'/'.$project_id); }else{ $baseUrl = base_url('dashboard/trackreporting/'.$status_type.'/'.$project_id); }

	   

	   $percentage_Completed = ($totalTask) ? round(($delayedTask/$totalTask) * 100) : 0;

	   $name = 'Delayed Task '.$delayedTask;

	   $total = $delayedTask;

	   $delayed = array(

		   'name' => $name,

		   'total1' => $totalTask,

		   'y' => $percentage_Completed,

		   'url' => $baseUrl,

		   'total_records' => "<b>Total delayed : ".$total."</b>",

		   'total_records_current' => $total,

		   'color' => "#fa6f57"

	   );

	   array_push($graphData, $delayed);

	   

	   ## push Completed task data

	    $track='no';

		$pro_task_id_arr=array();

		foreach($completedTaskArr as $taskVal){ 

			// if($project_id == $taskVal['project_id']){ 

				array_push($pro_task_id_arr, $taskVal['project_task_id']);

				if($taskVal['project_track_id'] != 0){ 

					$track='no';

				}

			// }

		}

		$status_type = 'completed';

		$pro_task_id_str = implode(",",$pro_task_id_arr);

		$encryptVal = encrypt($pro_task_id_str);

		if($track=='no'){ $baseUrl = base_url('dashboard/taskdependencyreporting/'.$status_type.'/'.$encryptVal.'/dependreverse'.'/'.$project_id); }else{ $baseUrl = base_url('dashboard/trackreporting/'.$status_type.'/'.$project_id); }

	   

	   $percentage_Completed = ($totalTask) ? round(($completedTask/$totalTask) * 100) : 0;

	   $name = 'Completed Tasks '.$completedTask;

	   $total = $completedTask;

	   $completed = array(

		   'name' => $name,

		   'total1' => $totalTask,

		   'y' => $percentage_Completed,

		   'url' => $baseUrl,

		   'total_records' => "<b>Total completed : ".$total."</b>",

		   'total_records_current' => $total,

		   'color' => "#8eb15a"

	   );

	   array_push($graphData, $completed);

	   return $graphData;

	}



	public function TaskDependencyReporting(){

		$task_status_type = @$this->uri->segment(3);

		$project_depends_on = @$this->uri->segment(6);

		$task_ids = @$this->uri->segment(4);



		//

		$data['task_ids'] = $task_ids;

		$data['task_status_type'] = $task_status_type;

		$task_ids = decrypt($task_ids);

		//print_data($task_ids);

		if($task_ids=="" || $task_status_type=="" || $project_depends_on==""){

			redirect('dashboard/dashboardreporting');

		}



		$sql = "SELECT DISTINCT(project_id) FROM tbl_project_task WHERE task_delete_status='no' AND project_task_id IN (".$task_ids.")";

		$allProjectsIds = $this->CustomMdl->rawQuery($sql);

		$data['allProjects'] = [];

		foreach ($allProjectsIds as $key => $val) {

			$projectsData = $this->CommonMdl->getRow('tbl_project', '*', array('project_id' => $val['project_id']));

			array_push($data['allProjects'], $projectsData);

		}

		$sql = "SELECT DISTINCT(project_track_id) FROM tbl_project_task WHERE task_delete_status='no' AND project_task_id IN (".$task_ids.")";

		$trackIdsdata1 = $this->CustomMdl->rawQuery($sql);

		

		$data['trackdata'] = [];

		foreach ($trackIdsdata1 as $key => $val) {

			if($val['project_track_id']!=0){

				array_push($data['trackdata'], $val['project_track_id']);

			}

		}

		

		$data['trackdata'] = implode(',', $data['trackdata']);

		//print_data($data['trackdata']);

		## TITLE

		$data['graphType'] = @$this->uri->segment(5);

		$data['currentStatus'] = $task_status_type;

		## TITLE

		$taskIdsData = explode (",", $task_ids);  



		$data['projectTitle'] = $this->CommonMdl->getRow('tbl_project', '*', array('project_id' => $project_depends_on));

		//print_data($data['projectTitle']);



		$type = $task_status_type;

		$taskList = [];

		foreach ($taskIdsData as $key => $id) {

			$_SESSION['task_ids'] = array();

			$childids = $this->CustomMdl->all_sub_tasks_ids($id);

			$ids = '(' . implode(',', $childids) .')';

			## TOTAL DAYS OF CHILD ITEMS

			$sql = "SELECT MAX(activity_completed_on) as completed_date FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_task_id IN ".$ids;

			$records = $this->CustomMdl->rawQuery($sql);

			

			$task = $this->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $id, 'task_delete_status'=>'no'));

			//echo $task->project_task_id;exit;

			$taskChild = $this->CommonMdl->getResult('tbl_project_task', 'project_task_id', array('project_task_parent_id' => $task->project_task_id, 'task_delete_status'=>'no'));

			// print_data($taskChild);

			$childIds = [];

			foreach ($taskChild as $key => $child) {

				array_push($childIds, $child->project_task_id); 

			}

			//print_data($childIds);

			// if(count($records)){

			// 	$task->completed_date = ($records[0]['completed_date']) ? round($records[0]['completed_date']) : 0;

			// }else{

			// 	$task->completed_date = 0;

			// }

			$taskData = taskSnapshot($task, $type);

			//print_data($taskData);

			$totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);

			$totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);

			## CALCULATION OF REQUIRED %

			$avgWeightageProgress = ($totalWeightageProgress) ? $totalWeightageProgress : 0;

			## CALCULATION OF REQUIRED %

			$daysDiffWithEndDate = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);

			$daysDiffWithCurrentDate = getDaysBetween2Dates($task->task_start_date, date('Y-m-d'));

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



				// $expectedEndDateLabel = "Expected End Date :";

				// $expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' + '.$taskDelayedBy.' days'))."<br/>";



				if($taskData['maxDelayedBy']==0){

					$expectedEndDateLabel = "Expected End Date :";

					$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' + '.$taskDelayedBy.' days'))."<br/>";

				}else{

					$expectedEndDateLabel = "Expected End Date :";

					// $expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy'])."<br/>";

					if(strtotime($task->task_end_date)<$taskData['maxDelayedBy']){

						$expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy'])."<br/>";

					}else{

						$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date))."<br/>";

					}

				}

			}else{

				$delayedByLabel = "Ahead by :";

				$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

				$unit = " days<br/>";



				$expectedEndDateLabel = "Expected End Date :";

				$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' - '.$taskDelayedBy.' days'))."<br/>";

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

			}else if($avgWeightageProgress<100 && (strtotime($task->task_end_date) < strtotime($current_date))){

				$currentTaskStatus = "delayed";

				$color = getStatusColor("delayed");

				

			}else if($avgWeightageProgress==0 && (strtotime($task->task_start_date) > strtotime($current_date))){

				$currentTaskStatus = "notstart";

				$color = getStatusColor("notstart");



				$expectedEndDateLabel = "";

				$expectedEndDateValue = "";

				

			}else if($avgWeightageProgress<100 && (strtotime($task->task_end_date) >= strtotime($current_date))){

				$currentTaskStatus = "ontime";

				$color = getStatusColor("ontime");

			}

			// $avgWeightageProgress;exit;

			//print_data($taskData);

			## STATUS OF TASK

			$childStatusLabel = $taskData['childStatusLabel'];

			$url = $taskData['url'];

			if($url){

				//print_data($taskData);

				if($taskData['type']=="subtask"){

					

					$ids =  implode(',', $childIds);

					$url = $url."/".encrypt($ids)."/".$data['graphType'];

				}else{

					$url = $url."/".$task->project_task_id."/".$data['graphType'];

				}

				//echo $url;exit;

			}

			//CHILD TASKS OR ACTIVITY

			$per = str_replace('.00', '',number_format($avgWeightageProgress, 2, '.', ''));

			$text = $per."% (Start: ". date('M j,Y', strtotime($task->task_start_date)).",  End Date: ".date('M j,Y', strtotime($task->task_end_date)).')';

			$dataArray = array(

                "task_id" => $task->project_task_id,

                "name" => $task->task_title,

                "project_id" => $task->project_id,

                "track_id" => $task->project_track_id,

                "start" => strtotime($task->task_start_date)*1000,

                "end" => strtotime($task->task_end_date)*1000,

                "completed" => $avgWeightageProgress/100,

                "text" => $text,

                "url" => $url,

                'lastModified' => ($taskData['maxUpdatedOn']) ? date('M j,Y', $taskData['maxUpdatedOn']) : 'NA',

                'weightageProgress' => round($avgWeightageProgress, 2),

                "actualProgress" => $avgWeightageProgress,

                "requiredPercentage" => $requiredPercentage,

                "diffrenceInProgress" => $diffrenceInProgress,

                "delayedByLabel" => $delayedByLabel,

                "taskDelayedBy" => $taskDelayedBy.$unit,

                "expectedEndDateLabel" => $expectedEndDateLabel,

                "expectedEndDateValue" => $expectedEndDateValue,

                "status" => $currentTaskStatus,

                "color" => $color,

                "delayedChild" => $taskData['child']['delayed'],

                "completedChild" => $taskData['child']['completed'],

                "ontimeChild" => $taskData['child']['ontime'],

                "notstartedChild" => $taskData['child']['notstart'],

                'child' => $taskData['child'],

                "childStatusLabel" => $childStatusLabel,

                "childStatus" => "Not Started ".count($taskData['child']['notstart']).", On Time ".count($taskData['child']['ontime']).", Delayed ".count($taskData['child']['delayed']).", Completed ".count($taskData['child']['completed']),

                "tts_url" => ($task->project_task_parent_id) ? 0  : base_url('tts/task/createtask?project_id='.$task->project_id.'&track_id='.$task->project_track_id.'&task_id='.$task->project_task_id.'&activity_id=0')

            );

            // print_data($taskData);exit;

            array_push($taskList, $dataArray);

		}

		$data['graphData'] = $taskList;	

		$data['type'] = $type;

		$this->load->view('DashboardTaskDependencyTimeline', $data);

	}



	public function TaskDependencyReportingAjax(){

		//echo "1";exit;

		//print_data($this->input->post());

		$tasksIds = $this->input->post('taskIds');

		$project_id = $this->input->post('project_id');

		$trackId = $this->input->post('trackId');

		$task_status_type = $this->input->post('task_status_type');

		$task_ids = decrypt($tasksIds);

		$data['graphType'] = $this->input->post('graphType');



		$type = $task_status_type;

		$taskIdsData = explode (",", $task_ids);

		// $filterTasksIds = $taskIdsData;

		if($project_id!="0"){

			$sql = "SELECT *  FROM tbl_project_task WHERE project_id= '".$project_id."' AND project_task_id IN (".$task_ids.")";

			$records = $this->CustomMdl->rawQuery($sql);  

			$filterTasksIds = $records;

		}else{

			$sql = "SELECT *  FROM tbl_project_task WHERE project_task_id IN (".$task_ids.")";

			$records = $this->CustomMdl->rawQuery($sql);  

			$filterTasksIds = $records;

		}



		if($trackId!="" || $trackId!="0"){

			$sql = "SELECT *  FROM tbl_project_task WHERE project_id= '".$project_id."' AND project_track_id='".$trackId."' AND project_task_id IN (".$task_ids.")";

			$records = $this->CustomMdl->rawQuery($sql);  

			$filterTasksIds = $records;



			if($trackId=="0"){

				$sql = "SELECT *  FROM tbl_project_task WHERE project_id= '".$project_id."' AND project_task_id IN (".$task_ids.")";

			$records = $this->CustomMdl->rawQuery($sql);  

			$filterTasksIds = $records;

			}

		}



		$taskList = [];

		foreach ($filterTasksIds as $key => $value) {

			$id = $value['project_task_id'];

			$_SESSION['task_ids'] = array();

			$childids = $this->CustomMdl->all_sub_tasks_ids($id);

			$ids = '(' . implode(',', $childids) .')';

			## TOTAL DAYS OF CHILD ITEMS

			$sql = "SELECT MAX(activity_completed_on) as completed_date FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_task_id IN ".$ids;

			$records = $this->CustomMdl->rawQuery($sql);

			

			$task = $this->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $id, 'task_delete_status'=>'no'));

			//echo $task->project_task_id;exit;

			$taskChild = $this->CommonMdl->getResult('tbl_project_task', 'project_task_id', array('project_task_parent_id' => $task->project_task_id, 'task_delete_status'=>'no'));

			// print_data($taskChild);

			$childIds = [];

			foreach ($taskChild as $key => $child) {

				array_push($childIds, $child->project_task_id); 

			}

			$taskData = taskSnapshot($task, $type);

			//print_data($taskData);

			$totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);

			$totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);

			## CALCULATION OF REQUIRED %

			$avgWeightageProgress = ($totalWeightageProgress) ? $totalWeightageProgress : 0;

			## CALCULATION OF REQUIRED %

			$daysDiffWithEndDate = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);

			$daysDiffWithCurrentDate = getDaysBetween2Dates($task->task_start_date, date('Y-m-d'));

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



				// $expectedEndDateLabel = "Expected End Date :";

				// $expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' + '.$taskDelayedBy.' days'))."<br/>";

				if($taskData['maxDelayedBy']==0){

					$expectedEndDateLabel = "Expected End Date :";

					$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' + '.$taskDelayedBy.' days'))."<br/>";

				}else{

					$expectedEndDateLabel = "Expected End Date :";

					// $expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy'])."<br/>";

					if(strtotime($task->task_end_date)<$taskData['maxDelayedBy']){

						$expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy'])."<br/>";

					}else{

						$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date))."<br/>";

					}

				}

			}else{

				$delayedByLabel = "Ahead by :";

				$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

				$unit = " days<br/>";



				$expectedEndDateLabel = "Expected End Date :";

				$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' - '.$taskDelayedBy.' days'))."<br/>";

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

			}else if($avgWeightageProgress<100 && (strtotime($task->task_end_date) < strtotime($current_date))){

				$currentTaskStatus = "delayed";

				$color = getStatusColor("delayed");

				

			}else if($avgWeightageProgress==0 && (strtotime($task->task_start_date) > strtotime($current_date))){

				$currentTaskStatus = "notstart";

				$color = getStatusColor("notstart");



				$expectedEndDateLabel = "";

				$expectedEndDateValue = "";

				

			}else if($avgWeightageProgress<100 && (strtotime($task->task_end_date) >= strtotime($current_date))){

				$currentTaskStatus = "ontime";

				$color = getStatusColor("ontime");

			}

			// $avgWeightageProgress;exit;

			//print_data($taskData);

			## STATUS OF TASK

			$childStatusLabel = $taskData['childStatusLabel'];

			$url = $taskData['url'];

			if($url){

				//print_data($taskData);

				if($taskData['type']=="subtask"){

					

					$ids =  implode(',', $childIds);

					$url = $url."/".encrypt($ids)."/".$data['graphType'];

				}else{

					$url = $url."/".$task->project_task_id."/".$data['graphType'];

				}

				//echo $url;exit;

			}

			//CHILD TASKS OR ACTIVITY

			$per = str_replace('.00', '',number_format($avgWeightageProgress, 2, '.', ''));

			$text = $per."% (Start: ". date('M j,Y', strtotime($task->task_start_date)).",  End Date: ".date('M j,Y', strtotime($task->task_end_date)).')';

			$dataArray = array(

                "task_id" => $task->project_task_id,

                "project_id" => $task->project_id,

                "track_id" => $task->project_track_id,

                "name" => $task->task_title,

                "start" => strtotime($task->task_start_date)*1000,

                "end" => strtotime($task->task_end_date)*1000,

                "completed" => $avgWeightageProgress/100,

                "text" => $text,

                "url" => $url,

                'lastModified' => ($taskData['maxUpdatedOn']) ? date('M j,Y', $taskData['maxUpdatedOn']) : 'NA',

                'weightageProgress' => round($avgWeightageProgress, 2),

                "actualProgress" => $avgWeightageProgress,

                "requiredPercentage" => $requiredPercentage,

                "diffrenceInProgress" => $diffrenceInProgress,

                "delayedByLabel" => $delayedByLabel,

                "taskDelayedBy" => $taskDelayedBy.$unit,

                "expectedEndDateLabel" => $expectedEndDateLabel,

                "expectedEndDateValue" => $expectedEndDateValue,

                "status" => $currentTaskStatus,

                "color" => $color,

                "delayedChild" => $taskData['child']['delayed'],

                "completedChild" => $taskData['child']['completed'],

                "ontimeChild" => $taskData['child']['ontime'],

                "notstartedChild" => $taskData['child']['notstart'],

                'child' => $taskData['child'],

                "childStatusLabel" => $childStatusLabel,

                "childStatus" => "Not Started ".count($taskData['child']['notstart']).", On Time ".count($taskData['child']['ontime']).", Delayed ".count($taskData['child']['delayed']).", Completed ".count($taskData['child']['completed']),

                "tts_url" => ($task->project_task_parent_id) ? 0  : base_url('tts/task/createtask?project_id='.$task->project_id.'&track_id='.$task->project_track_id.'&task_id='.$task->project_task_id.'&activity_id=0')

            );

            // print_data($taskData);exit;

            array_push($taskList, $dataArray);

		}

		$data['graphData'] = $taskList;	

		echo json_encode($data);

	}



	public function getTracks(){

		$project_id = $this->input->post('project_id');

		$trackdata1 = $this->input->post('trackdata');

		$trackData1 = explode(',', $trackdata1);

		$tracks = $this->CommonMdl->getResult('tbl_project_track', '*', ['project_id' => $project_id]);

		$trackData = '';

		foreach ($tracks as $key => $value) {

			if(in_array($value->project_track_id, $trackData1)){

				$trackData .= '<option value="'.$value->project_track_id.'">'.$value->project_track_title.'</option>';

			}

		}

		$data['tracks'] = $trackData;

		$data['status'] = 0;

		if(count($tracks)){

			$data['tracks'] = '<option value="0">Select Track</option>'.$data['tracks'];

			$data['status'] = 1;

		}

		echo json_encode($data);exit;

	}



		public function dependreversetask(){

		$taskId = $this->uri->segment(3);

		$trackId = $this->uri->segment(4);

		$projectId = $this->uri->segment(5);

		

		$project = $this->CommonMdl->getRow('tbl_project','*', array('project_id'=>$projectId));

		$data['projectT'] = $project->project_title;

		$data['taskTitle'] = $this->CommonMdl->getRow('tbl_project_task','*', array('project_task_id'=>$taskId, 'task_delete_status' => 'no'));

		$taskArray = [];

		$totalTaskArr = [];

		$dependency = $this->CustomMdl->getResultDependent('tbl_project_task_dependencies','*', array('dependent_project_task_id'=>$taskId));

		foreach ($dependency as $key => $depend) {

			if(!in_array($depend->project_task_id, $taskArray)){

				array_push($taskArray, $depend->project_task_id);

				$task = $this->CommonMdl->getRow('tbl_project_task','*', array('project_task_id'=>$depend->project_task_id, 'task_delete_status' => 'no'));

				

				$task->project_task_dependencies_id = $depend->project_task_dependencies_id;

				array_push($totalTaskArr, $task);

			}

		}

		if($trackId){

			$dependency = $this->CustomMdl->getResultDependent('tbl_project_task_dependencies','*', array('dependent_project_track_id'=>$trackId, 'dependent_project_task_id'=> 0));

		}

		foreach ($dependency as $key => $depend) {

			if(!in_array($depend->project_task_id, $taskArray)){

				array_push($taskArray, $depend->project_task_id);

				$task = $this->CommonMdl->getRow('tbl_project_task','*', array('project_task_id'=>$depend->project_task_id, 'task_delete_status' => 'no'));

				

				$task->project_task_dependencies_id = $depend->project_task_dependencies_id;

				array_push($totalTaskArr, $task);

			}

		}



		if($projectId){

			$dependency = $this->CustomMdl->getResultDependent('tbl_project_task_dependencies','*', array('dependent_project_id'=>$projectId, 'dependent_project_track_id'=> 0, 'dependent_project_task_id'=> 0));

		}

		foreach ($dependency as $key => $depend) {

			if(!in_array($depend->project_task_id, $taskArray)){

				array_push($taskArray, $depend->project_task_id);

				$task = $this->CommonMdl->getRow('tbl_project_task','*', array('project_task_id'=>$depend->project_task_id, 'task_delete_status' => 'no'));

				

				$task->project_task_dependencies_id = $depend->project_task_dependencies_id;

				array_push($totalTaskArr, $task);

			}

		}



		$finalArray = [];

		$type= "depend";

		foreach ($totalTaskArr as $key => $task) {

			$id = $task->project_task_id;

			$_SESSION['task_ids'] = array();

			$childids = $this->CustomMdl->all_sub_tasks_ids($id);

			$ids = '(' . implode(',', $childids) .')';

			## TOTAL DAYS OF CHILD ITEMS

			$sql = "SELECT MAX(activity_completed_on) as completed_date FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_task_id IN ".$ids;

			$records = $this->CustomMdl->rawQuery($sql);

			

			$task = $this->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $id, 'task_delete_status'=>'no'));

			//echo $task->project_task_id;exit;

			$taskChild = $this->CommonMdl->getResult('tbl_project_task', 'project_task_id', array('project_task_parent_id' => $task->project_task_id, 'task_delete_status'=>'no'));

			// print_data($taskChild);

			$childIds = [];

			foreach ($taskChild as $key => $child) {

				array_push($childIds, $child->project_task_id); 

			}

			//print_data($childIds);

			// if(count($records)){

			// 	$task->completed_date = ($records[0]['completed_date']) ? round($records[0]['completed_date']) : 0;

			// }else{

			// 	$task->completed_date = 0;

			// }

			$taskData = taskSnapshot($task, $type);

			//print_data($taskData);

			$totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);

			$totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);

			## CALCULATION OF REQUIRED %

			$avgWeightageProgress = ($totalWeightageProgress) ? $totalWeightageProgress : 0;

			## CALCULATION OF REQUIRED %

			$daysDiffWithEndDate = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);

			$daysDiffWithCurrentDate = getDaysBetween2Dates($task->task_start_date, date('Y-m-d'));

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



				$expectedEndDateLabel = "Expected End Date :";

				$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' + '.$taskDelayedBy.' days'))."<br/>";

			}else{

				$delayedByLabel = "Ahead by :";

				$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

				$unit = " days<br/>";



				$expectedEndDateLabel = "Expected End Date :";

				$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' - '.$taskDelayedBy.' days'))."<br/>";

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

			}else if($avgWeightageProgress<100 && (strtotime($task->task_end_date) < strtotime($current_date))){

				$currentTaskStatus = "delayed";

				$color = getStatusColor("delayed");

				

			}else if($avgWeightageProgress==0 && (strtotime($task->task_start_date) > strtotime($current_date))){

				$currentTaskStatus = "notstart";

				$color = getStatusColor("notstart");



				$expectedEndDateLabel = "";

				$expectedEndDateValue = "";

				

			}else if($avgWeightageProgress<100 && (strtotime($task->task_end_date) >= strtotime($current_date))){

				$currentTaskStatus = "ontime";

				$color = getStatusColor("ontime");

			}

			$task->progress = $avgWeightageProgress;

			$task->currentTaskStatus = $currentTaskStatus;

			$task->color = $color;

			$projectN = $this->CommonMdl->getRow('tbl_project','*', array('project_id'=>$task->project_id));

			$task->project_title = $projectN->project_title;

			array_push($finalArray, $task);

		}

		//print_data($finalArray);

		$data['dependentTasks'] = $finalArray;

		

		$this->load->view('DependTaskView', $data);

	}



	public function search(){

		$data['projectPhysicalProgress'] = $this->projectPhysicalProgress();



		$this->load->view('SearchView', $data);

	}



	## DASHBOARD 2.0 ##



	public function dashboardTaskTimelineProjectFilter(){

		$project_id = $this->input->post('project_id');

		$track_id = $this->input->post('track_id');

		$data['task_timeline'] = $this->dashboardTaskTimelineGraph($project_id, $track_id);



		$datatrack = $this->CommonMdl->getResult('tbl_project_track', '*', array('project_id' => $project_id));

		$trackDropdown = '';

		foreach ($datatrack as $key => $track) {

			$datatask = $this->CommonMdl->getResult('tbl_project_task', '*', array('project_track_id' => $track->project_track_id,'task_delete_status' => 'no'));

			

			if(!empty($datatask)){

				$selected = "";

				if($track_id==$track->project_track_id){

					$selected = "selected";

				}

				$trackDropdown .= '<option value="'.$track->project_track_id.'" '.$selected.'>'.$track->project_track_title.'</option>';

			}

		}

		if($track_id!=''){

			$data['task_timeline']['tracks'] = '<option value="0">All Tracks</option>'.$trackDropdown;

		}else{

			$data['task_timeline']['tracks'] = 0;

		}

		echo json_encode($data);exit;

	}



	public function TotalTrackWiseSnapshot($project_id){

		$totalTrackArray = $this->CommonMdl->getResult('tbl_project_track', '*',["project_id" => $project_id]);

		$result['project_id'] = $project_id;

		$result['totalTrack'] = count($totalTrackArray);

		

		$notstartedTrakArr = [];

		$on_timeTrakArr = [];

		$delayedTrakArr = [];

		$completedTrakArr = [];

		

		$not_startedTaskIds = [];	

		$on_timeTaskIds = [];	

		$completedTaskIds = [];	

		$delayedTaskIds = [];

		

		foreach ($totalTrackArray as $key => $track) {

			$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*',["project_task_parent_id" => 0, "project_id" => $project_id, 'project_track_id' =>$track->project_track_id, "task_delete_status" => "no"]);	

			$not_startedTaskArr = [];	

			$on_timeTaskArr = [];	

			$completedTaskArr = [];	

			$delayedTaskArr = [];

			//print_data($totalTaskArr);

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

					$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

					$unit = " days";

				}



				$task->taskDelayedBy = $taskDelayedBy;

				## CALCULATION OF REQUIRED %

				



				$current_date = date('Y-m-d');

				if($taskDelayedBy && $task->progress!=100 && $diffrenceInProgress>0){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					array_push($delayedTaskArr, (array)$task);

					array_push($delayedTaskIds, (array)$task);

				}else if($task->progress==100){

					$task->currentTaskStatus = "completed";

					$task->color = getStatusColor("completed");

					array_push($completedTaskArr, (array)$task);

					array_push($completedTaskIds, (array)$task);

				}else if($task->progress<100 && (strtotime($task->task_end_date) < strtotime($current_date)) && $diffrenceInProgress>0){

					$task->currentTaskStatus = "delayed";

					$task->color = getStatusColor("delayed");

					//array_push($data['delayedTaskArr'], (array)$task);

					array_push($delayedTaskArr, (array)$task);

					array_push($delayedTaskIds, (array)$task);

					

				}else if($task->progress==0 && (strtotime($task->task_start_date) > strtotime($current_date))){

					$task->currentTaskStatus = "notstart";

					$task->color = getStatusColor("notstart");

					array_push($not_startedTaskArr, (array)$task);

					array_push($not_startedTaskIds, (array)$task);

					

				}else if($task->progress<100 && (strtotime($task->task_end_date) >= strtotime($current_date))){

					$task->currentTaskStatus = "ontime";

					$task->color = getStatusColor("ontime");

					array_push($on_timeTaskArr, (array)$task);

					array_push($on_timeTaskIds, (array)$task);

					

				}

			}



			if(!empty($delayedTaskArr)){

				array_push($delayedTrakArr, $track->project_track_id);

			}elseif(!empty($on_timeTaskArr) && empty($not_startedTaskArr) && empty($completedTaskArr) && empty($delayedTaskArr)){

				array_push($on_timeTrakArr, $track->project_track_id);

			}elseif(!empty($not_startedTaskArr) && empty($on_timeTaskArr) && empty($completedTaskArr) && empty($delayedTaskArr)){

				array_push($notstartedTrakArr, $track->project_track_id);

			}elseif(!empty($completedTaskArr) && empty($on_timeTaskArr) && empty($not_startedTaskArr) && empty($delayedTaskArr)){

				array_push($completedTrakArr, $track->project_track_id);

			}

		}



		

		$result['notstarted'] = $not_startedTaskIds;

		$result['on_time'] = $on_timeTaskIds;

		$result['delayed'] = $delayedTaskIds;

		$result['completed'] = $completedTaskIds;

		

		$result['notstarted_track'] = $notstartedTrakArr;

		$result['on_time_track'] = $on_timeTrakArr;

		$result['delayed_track'] = $delayedTrakArr;

		$result['completed_track'] = $completedTrakArr;

		return $result;

	}

	// public function projectPhysicalProgress(){

	// 	$projects = $this->CommonMdl->getResult('tbl_project', '*',['project_type' => 'cv', 'project_status' => 1]);

	// 	$data = [];

	// 	foreach ($projects as $key => $project) {

	// 		$activityData['completed'] = [];

	// 		$activityData['delayed'] = [];

	// 		$activityData['notstart'] = [];

	// 		$activityData['ontime'] = [];

	// 		$childType = "Stage";

	// 		$totalWeightageActivityProgress = 0;

	// 		$totalWeightageActivityProgressRequired = 0;

	// 		$total_activites_days = 0;

	// 		$maxDelayedBy = 0;

	// 		$start = 0;

	// 		$end = 0;

	// 		$stages = $this->CommonMdl->getMappedStage($project->project_id);

	// 		//print_data($stages);

	// 		foreach ($stages as $key => $stage) {

	// 			$tasks = $this->CommonMdl->getRow('tbl_project_task', '*', ['project_stage_id' => $stage->project_stage_id, 'task_delete_status' => 'no', 'project_task_parent_id' => '0']);

	// 			if(empty($tasks)){

	// 				continue;

	// 			}

	// 			$sql = "SELECT MIN(activity_start_date) as startD, MAX(activity_end_date) as endD FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_stage_id =".$stage->project_stage_id;

	// 			$records = $this->CustomMdl->rawQuery($sql);

	// 			if(!empty($records)){

	// 				$startD = $records[0]['startD'];

	// 				$endD = $records[0]['endD'];

	// 				$total_activites_days = $total_activites_days + getDaysBetween2Dates(date('Y-m-d', strtotime($startD)), date('Y-m-d', strtotime($endD)));

	// 			}else{

	// 				$startD = 0;

	// 				$endD = 0;

	// 				$total_activites_days = 0;

	// 			}

	// 			$taskData = stageProgress($stage, $project);

	// 			//print_data($taskData);



	// 			$stage->physicalProgress = $taskData;

				



	// 			//print_data($taskData);

	// 			$totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);

	// 			$totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);

	// 			$stage->totalWeightageProgress = $totalWeightageProgress;

	// 			$daysToCompleteActivity = getDaysBetween2Dates($startD, $endD);

	// 			$weightageActivity = ($stage->project_stage_weighted) ? $stage->project_stage_weighted/100 : $stage->project_stage_weighted;

	// 			$weightageActivityProgress = $totalWeightageProgress * $weightageActivity;

	// 			$totalWeightageProgress = $totalWeightageProgress + $weightageActivityProgress;



	// 			$totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;

				

	// 			## CALCULATION OF REQUIRED %

	// 			$avgWeightageProgress = ($stage->totalWeightageProgress) ? $stage->totalWeightageProgress : 0;

	// 			$avgWeightageProgress = ($avgWeightageProgress>100) ? 100 : $avgWeightageProgress;

	// 			## CALCULATION OF REQUIRED %

	// 			$daysDiffWithEndDate = getDaysBetween2Dates($startD, $endD);

	// 			$daysDiffWithCurrentDate = getDaysBetween2Dates($startD, date('Y-m-d'));

	// 			$percentageRequiredInOneDay = 0;

	// 			if($daysDiffWithEndDate){

	// 				$percentageRequiredInOneDay = 100/$daysDiffWithEndDate;

	// 			}



	// 			$requiredPercentage = $totalWeightageRequired;

	// 			$requiredPercentage = ($requiredPercentage<0) ? 0 : $requiredPercentage;

	// 			$diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);

	// 			$totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + $requiredPercentage * $weightageActivity;

	// 			## NEW

	// 			$daysDelayedOrBefore = 0;

	// 			if($percentageRequiredInOneDay){

	// 				$daysDelayedOrBefore = round($diffrenceInProgress/$percentageRequiredInOneDay);

	// 			}

	// 			$taskDelayedBy = 0;



	// 			if($daysDelayedOrBefore>0){

	// 				$delayedByLabel = "Approx. Delayed by :";

	// 				$taskDelayedBy = $daysDelayedOrBefore;

	// 				$unit = " days";

	// 				// if(strtotime($task->task_end_date)<strtotime(date('Y-m-d'))){

	// 					if($maxDelayedBy<$taskData['maxDelayedBy']){

	// 						$maxDelayedBy = $taskData['maxDelayedBy'];

	// 					}

	// 				// }

	// 			}else{

	// 				$delayedByLabel = "Ahead by :";

	// 				$taskDelayedBy = $daysDelayedOrBefore * (-1);

	// 				$unit = " days";

	// 			}

	// 			if($avgWeightageProgress==100){

	// 				$delayedByLabel = "";

	// 				$taskDelayedBy = "";

	// 				$unit = "";

	// 			}

	// 			$stage->avgWeightageProgress = $avgWeightageProgress;

	// 			$stage->diffrenceInProgress = $diffrenceInProgress;

	// 			$stage->taskDelayedBy = $taskDelayedBy;

	// 			## CALCULATION OF REQUIRED %



	// 			## STATUS OF TASK

	// 			$current_date = date('Y-m-d');

				

	// 			if($taskDelayedBy && $avgWeightageProgress!=100 && $diffrenceInProgress>0){

	// 				$currentTaskStatus = "delayed";

	// 				$color = getStatusColor("delayed");

	// 				array_push($activityData['delayed'], $stage);

	// 			}else if($avgWeightageProgress==100){

	// 				$currentTaskStatus = "completed";

	// 				$color = getStatusColor("completed");

	// 				array_push($activityData['completed'], $stage);



	// 			}else if($avgWeightageProgress<100 && (strtotime($endD) < strtotime($current_date))){

	// 				$currentTaskStatus = "delayed";

	// 				$color = getStatusColor("delayed");

	// 				array_push($activityData['delayed'], $stage);



	// 			}else if($avgWeightageProgress==0 && (strtotime($startD) > strtotime($current_date))){

	// 				$currentTaskStatus = "notstart";

	// 				$color = getStatusColor("notstart");

	// 				array_push($activityData['notstart'], $stage);

	// 			}else if($avgWeightageProgress<100 && (strtotime($endD) >= strtotime($current_date))){

	// 				$currentTaskStatus = "ontime";

	// 				$color = getStatusColor("ontime");

	// 				array_push($activityData['ontime'], $stage);

	// 			}

	// 		}



	// 		$totalWeightageRequired = round(($totalWeightageActivityProgressRequired), 2);

	// 		$totalWeightageProgress = round(($totalWeightageActivityProgress), 2);

	// 		## CALCULATION OF REQUIRED %

	// 		$avgWeightageProgress = ($totalWeightageProgress) ? $totalWeightageProgress : 0;

	// 		## CALCULATION OF REQUIRED %

	// 		$daysDiffWithEndDate = getDaysBetween2Dates($project->project_start_date, $project->project_completion_date);

	// 		$daysDiffWithCurrentDate = getDaysBetween2Dates($project->project_start_date, date('Y-m-d'));

	// 		$percentageRequiredInOneDay = 0;

	// 		if($daysDiffWithEndDate){

	// 			$percentageRequiredInOneDay = 100/$daysDiffWithEndDate;

	// 		}



	// 		$requiredPercentage = $totalWeightageRequired;

	// 		$requiredPercentage = ($requiredPercentage<0) ? 0 : $requiredPercentage;

	// 		$diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);

	// 		## NEW

	// 		$daysDelayedOrBefore = 0;

	// 		if($percentageRequiredInOneDay){

	// 			$daysDelayedOrBefore = ceil($diffrenceInProgress/$percentageRequiredInOneDay);

	// 		}

	// 		$taskDelayedBy = 0;



	// 		if($daysDelayedOrBefore>0){

	// 			$delayedByLabel = "Approx. Delayed by :";

	// 			$taskDelayedBy = $daysDelayedOrBefore;

	// 			$unit = " days<br/>";

	// 			if($maxDelayedBy==0){

	// 				$expectedEndDateLabel = "Expected End Date :";

	// 				$expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date. ' + '.$taskDelayedBy.' days'))."<br/>";

	// 			}else{

	// 				// $expectedEndDateLabel = "Expected End Date :";

	// 				//$expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy'])."<br/>";

	// 				$expectedEndDateLabel = "Expected End Date :";

	// 				if(strtotime($project->project_completion_date)<$maxDelayedBy){

	// 					$expectedEndDateValue = Date('M j, Y', $maxDelayedBy)."<br/>";

	// 				}else{

	// 					$expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date))."<br/>";

	// 				}

	// 			}

	// 		}else{

	// 			$delayedByLabel = "Ahead by :";

	// 			$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

	// 			$unit = " days<br/>";

	// 			$expectedEndDateLabel = "Expected End Date :";

	// 			$expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date. ' - '.$taskDelayedBy.' days'))."<br/>";

	// 		}

			

	// 		if($avgWeightageProgress==100){

	// 			// $delayedByLabel = "Completed On :";

	// 			// $taskDelayedBy = date('Y-m-d', $task->completed_date);

	// 			$delayedByLabel = "";

	// 			$taskDelayedBy = "";

	// 			$unit = "";

	// 			$expectedEndDateLabel = "";

	// 			$expectedEndDateValue = "";

	// 		}

	// 		## CALCULATION OF REQUIRED %



	// 		## STATUS OF TASK

	// 		$current_date = date('Y-m-d');

			

	// 		if($taskDelayedBy && $avgWeightageProgress!=100 && $diffrenceInProgress>0){

	// 			$currentTaskStatus = "delayed";

	// 			$color = getStatusColor("delayed");

	// 		}else if($avgWeightageProgress==100){

	// 			$currentTaskStatus = "completed";

	// 			$color = getStatusColor("completed");

	// 		}else if($avgWeightageProgress<100 && (strtotime($project->project_completion_date) < strtotime($current_date))){

	// 			$currentTaskStatus = "delayed";

	// 			$color = getStatusColor("delayed");	

	// 		}else if($avgWeightageProgress==0 && (strtotime($project->project_start_date) > strtotime($current_date))){

	// 			$currentTaskStatus = "notstart";

	// 			$color = getStatusColor("notstart");

	// 			$expectedEndDateLabel = "";

	// 			$expectedEndDateValue = "";

	

	// 		}else if($avgWeightageProgress<100 && (strtotime($project->project_start_date) >= strtotime($current_date))){

	// 			$currentTaskStatus = "ontime";

	// 			$color = getStatusColor("ontime");

	// 		}

	// 		//CHILD TASKS OR ACTIVITY

	// 		$per = str_replace('.00', '',number_format($avgWeightageProgress, 2, '.', ''));

	// 		$text = $per."% (Start: ". date('M j,Y', strtotime($project->project_start_date)).",  End Date: ".date('M j,Y', strtotime($project->project_completion_date)).')';

	// 		$dataArray = array(

	// 			"p_id" => $project->project_id,

 //                "name" => $project->project_title,

 //                "start" => strtotime($project->project_start_date)*1000,

 //                "end" => strtotime($project->project_completion_date)*1000,

 //                "completed" => $avgWeightageProgress/100,

 //                "text" => $text,

 //                "childType" => $childType,

 //                //'lastModified' => ($taskData['maxUpdatedOn']) ? date('M j,Y', $taskData['maxUpdatedOn']) : 'NA',

 //                'weightageProgress' => round($avgWeightageProgress, 2),

 //                "actualProgress" => $avgWeightageProgress,

 //                "requiredPercentage" => $requiredPercentage,

 //                "diffrenceInProgress" => $diffrenceInProgress,

 //                "delayedByLabel" => $delayedByLabel,

 //                "taskDelayedBy" => $taskDelayedBy.$unit,

 //                "expectedEndDateLabel" => $expectedEndDateLabel,

 //                "expectedEndDateValue" => $expectedEndDateValue,

 //                "status" => $currentTaskStatus,

 //                "color" => $color,

 //                "delayedChild" => $activityData['delayed'],

 //                "completedChild" => $activityData['completed'],

 //                "ontimeChild" => $activityData['ontime'],

 //                "notstartedChild" => $activityData['notstart'],

 //                'child' => $activityData,

 //                "childStatusLabel" => "Stage:",

 //                "childStatus" => "Not Started ".count($activityData['notstart']).", On Time ".count($activityData['ontime']).", Delayed ".count($activityData['delayed']).", Completed ".count($activityData['completed'])

 //            );

 //            array_push($data, $dataArray);

	// 	}

	// 	return $data;		

	// }

public function projectPhysicalProgress(){
		$projects = $this->CommonMdl->getResult('tbl_project', '*',['project_type' => 'cv', 'project_status' => 1]);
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
			$dataArray = array(
				"p_id" => $project->project_id,
				"hasAccess" => (in_array($project->project_id, $finalUserProject)) ? 1 : 0,
                "name" => $project->project_title,
                "start" => strtotime($project->project_start_date)*1000,
                "end" => strtotime($project->project_completion_date)*1000,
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

	public function dashboardTaskTimelineGraphDrill(){

		$_SESSION['task_titles'] = array();

		$parents = $this->CustomMdl->allParentNames($this->input->post('id'));

		$parentNames = "";

		$parents = array_reverse($parents);

		foreach ($parents as $key => $value) {

			$connector = " -> ";



			$parentNames = ($parentNames!="") ? $parentNames.$connector.$value : $value;

		}

		

		$data['path'] = $parentNames;

		if($this->input->post('elementtype')=='subtask'){



			$task_status_type = "delayed";

			$data['graphType'] = $task_status_type;

			## TITLE

			$data['currentStatus'] = $task_status_type;

			## TITLE 

			$taskIdsData = explode(',', decrypt($this->input->post('ids')));

			//print_data($taskIdsData);

			$parents = $this->CustomMdl->allParentNames($this->input->post('id'));

			$project = $this->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $taskIdsData[0]));

			$data['projectTitle'] = $this->CommonMdl->getRow('tbl_project', '*', array('project_id' => $project->project_id));

			//print_data($projectTitle);

			$type = $task_status_type;

			$taskList = [];

			foreach ($taskIdsData as $key => $id) {

				$_SESSION['task_ids'] = array();

				$childids = $this->CustomMdl->all_sub_tasks_ids($id);

				$ids = '(' . implode(',', $childids) .')';

				## TOTAL DAYS OF CHILD ITEMS

				$sql = "SELECT MAX(activity_completed_on) as completed_date FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_task_id IN ".$ids;

				$records = $this->CustomMdl->rawQuery($sql);

				

				$task = $this->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $id, 'task_delete_status'=>'no'));

				//echo $task->project_task_id;exit;

				$taskChild = $this->CommonMdl->getResult('tbl_project_task', 'project_task_id', array('project_task_parent_id' => $task->project_task_id, 'task_delete_status'=>'no'));

				// print_data($taskChild);

				$childIds = [];

				foreach ($taskChild as $key => $child) {

					array_push($childIds, $child->project_task_id); 

				}

				//print_data($childIds);

				// if(count($records)){

				// 	$task->completed_date = ($records[0]['completed_date']) ? round($records[0]['completed_date']) : 0;

				// }else{

				// 	$task->completed_date = 0;

				// }

				$taskData = taskSnapshot($task, $type);

				//print_data($taskData);

				$totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);

				$totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);

				## CALCULATION OF REQUIRED %

				$avgWeightageProgress = ($totalWeightageProgress) ? $totalWeightageProgress : 0;

				## CALCULATION OF REQUIRED %

				$daysDiffWithEndDate = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);

				$daysDiffWithCurrentDate = getDaysBetween2Dates($task->task_start_date, date('Y-m-d'));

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

					// $expectedEndDateLabel = "Expected End Date :";

					// $expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' + '.$taskDelayedBy.' days'))."<br/>";

					if($taskData['maxDelayedBy']==0){

						$expectedEndDateLabel = "Expected End Date :";

						$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' + '.$taskDelayedBy.' days'))."<br/>";

					}else{



						$expectedEndDateLabel = "Expected End Date :";

						// if(strtotime($task->task_end_date)<$taskData['maxDelayedBy']){

						// 	$expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy'])."<br/>";

						// }else{

						// 	$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' + '.$taskDelayedBy.' days'))."<br/>";

						// }

						if(strtotime($task->task_end_date)<$taskData['maxDelayedBy']){

							$expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy'])."<br/>";

						}else{

							$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date))."<br/>";

						}

						

					}

				}else{

					$delayedByLabel = "Ahead by :";

					$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

					$unit = " days<br/>";

					$expectedEndDateLabel = "Expected End Date :";

					$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' - '.$taskDelayedBy.' days'))."<br/>";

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

				}else if($avgWeightageProgress<100 && (strtotime($task->task_end_date) < strtotime($current_date))){

					$currentTaskStatus = "delayed";

					$color = getStatusColor("delayed");

					

				}else if($avgWeightageProgress==0 && (strtotime($task->task_start_date) > strtotime($current_date))){

					$currentTaskStatus = "notstart";

					$color = getStatusColor("notstart");

					$expectedEndDateLabel = "";

					$expectedEndDateValue = "";



					

				}else if($avgWeightageProgress<100 && (strtotime($task->task_end_date) >= strtotime($current_date))){

					$currentTaskStatus = "ontime";

					$color = getStatusColor("ontime");

				}

				// $avgWeightageProgress;exit;

				//print_data($taskData);

				## STATUS OF TASK

				$childStatusLabel = $taskData['childStatusLabel'];

				$url = $taskData['url'];

				if($url){

					//print_data($taskData);

					if($taskData['type']=="subtask"){

						

						$ids =  encrypt(implode(',', $childIds));

						$childType = 'subtask';



						//$url = $url."/".encrypt($ids)."/".$data['graphType'];

					}else{

						$childType = 'activity';

						$ids = $task->project_task_id;

						//$url = $url."/".$task->project_task_id."/".$data['graphType'];

					}

					//echo $url;exit;

				}

				//CHILD TASKS OR ACTIVITY

				$per = str_replace('.00', '',number_format($avgWeightageProgress, 2, '.', ''));

				$text = $per."% (Start: ". date('M j,Y', strtotime($task->task_start_date)).",  End Date: ".date('M j,Y', strtotime($task->task_end_date)).')';

				$dataArray = array(

	                "task_id" => $task->project_task_id,

	                "project_id" => $task->project_id,

	                "track_id" => $task->project_track_id,

	                "name" => $task->task_title,

	                "start" => strtotime($task->task_start_date)*1000,

	                "end" => strtotime($task->task_end_date)*1000,

	                "completed" => $avgWeightageProgress/100,

	                "text" => $text,

	                "url" => $url,

	                "childType" => $childType,

	                'ids' => $ids,

	                'lastModified' => ($taskData['maxUpdatedOn']) ? date('M j,Y', $taskData['maxUpdatedOn']) : 'NA',

	                'weightageProgress' => round($avgWeightageProgress, 2),

	                "actualProgress" => $avgWeightageProgress,

	                "requiredPercentage" => $requiredPercentage,

	                "diffrenceInProgress" => $diffrenceInProgress,

	                "delayedByLabel" => $delayedByLabel,

	                "taskDelayedBy" => $taskDelayedBy.$unit,

	                "expectedEndDateLabel" => $expectedEndDateLabel,

	                "expectedEndDateValue" => $expectedEndDateValue,

	                "status" => $currentTaskStatus,

	                "color" => $color,

	                "delayedChild" => $taskData['child']['delayed'],

	                "completedChild" => $taskData['child']['completed'],

	                "ontimeChild" => $taskData['child']['ontime'],

	                "notstartedChild" => $taskData['child']['notstart'],

	                'child' => $taskData['child'],

	                "childStatusLabel" => $childStatusLabel,

	                "childStatus" => "Not Started ".count($taskData['child']['notstart']).", On Time ".count($taskData['child']['ontime']).", Delayed ".count($taskData['child']['delayed']).", Completed ".count($taskData['child']['completed']),

	                "tts_url" => ($task->project_task_parent_id) ? 0  : base_url('tts/task/createtask?project_id='.$task->project_id.'&track_id='.$task->project_track_id.'&task_id='.$task->project_task_id.'&activity_id=0')

	            );

	            // print_data($taskData);exit;

	            array_push($taskList, $dataArray);

			}

			$data['task_timeline']['graphDataTimeline'] = $taskList;	

			$data['task_timeline']['typeTimeline'] = $type;

			$data['task_timeline']['type'] = "TASK";

			echo json_encode($data);exit;



		}else{



			$unit = "";

			$taskIdsData = $this->input->post('id');

			$currentid = $taskIdsData;

			$type = "Delayed";

			

					## TITLE

			$data['graphType'] = "delayed";

			$data['currentStatus'] = "Activity";

			## TITLE

			$projectDataT = $this->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $taskIdsData));

			$data['projectTitle'] = $this->CommonMdl->getRow('tbl_project', '*', array('project_id' => $projectDataT->project_id));



			$taskList = [];

			$minDate = 0;

			$maxDate = 0;

			$activities = $this->CommonMdl->getResult('tbl_project_task_activity', '*', array('project_task_id' => $currentid));

			$totalWeightageProgress = 0;

			$totalDays = 0;

			foreach ($activities as $key => $activity) {

				// echo "<pre>";

				// print_r($activity);exit;

				$totalDays = $totalDays + getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);

			}

			foreach ($activities as $key => $activity) {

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

					if(strtotime($activity->activity_end_date)<strtotime(date('Y-m-d'))){

						$expectedEndDateValue = Date('M j, Y', strtotime(date('Y-m-d'). ' + '.$taskDelayedBy.' days'));

						$taskDelayedBy = getDaysBetween2Dates( $activity->activity_end_date, date('Y-m-d')) + $taskDelayedBy; 

					}else{

						$expectedEndDateValue = Date('M j, Y', strtotime($activity->activity_end_date. ' + '.$taskDelayedBy.' days'));

					}

					

				}else{

					$delayedByLabel = "Ahead by :";

					$taskDelayedBy = ($daysDelayedOrBefore!=0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;

					$unit = " days<br/>";

					$expectedEndDateLabel = "Expected End Date :";

					$expectedEndDateValue = Date('M j, Y', strtotime($activity->activity_end_date. ' - '.$taskDelayedBy.' days'));

				}

				if($activity->actualProgress==100){

					$delayedByLabel = "Completed On :";

					$taskDelayedBy = date('Y-m-d', strtotime($activity->activity_completed_on));

					$unit = "";

					$expectedEndDateLabel = "";

					$expectedEndDateValue = "";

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

				}else if($activity->actualProgress==100){

					$activity->status = "completed";

					$activity->color = getStatusColor("completed");

				}else if($activity->actualProgress<100 && (strtotime($activity->activity_end_date) < strtotime($current_date))){

					$activity->status = "delayed";

					$activity->color = getStatusColor("delayed");

				}else if($activity->actualProgress==0 && (strtotime($activity->activity_start_date) > strtotime($current_date))){

					$activity->status = "notstart";

					$delayedByLabel = "";

					$taskDelayedBy = "";

					$unit = "";

					$activity->color = getStatusColor("notstart");

					$expectedEndDateLabel = "";

					$expectedEndDateValue = "";

				}else if($activity->actualProgress<100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))){

					$activity->status = "ontime";

					$activity->color = getStatusColor("ontime");

				}

				## STATUS OF TASK

				$per = str_replace('.00', '',number_format($activity->activity_progress, 2, '.', ''));

				$text = $per."% (Start: ". date('M j,Y', strtotime($activity->activity_start_date)).",  End Date: ".date('M j,Y', strtotime($activity->activity_end_date)).')';

				$totalImage = 0;

				if($activity->activity_image1!=""){

					$totalImage = $totalImage + 1;

				}

				if($activity->activity_image2!=""){

					$totalImage = $totalImage + 1;

				}

				if($activity->activity_image3!=""){

					$totalImage = $totalImage + 1;

				}

				if($activity->activity_image4!=""){

					$totalImage = $totalImage + 1;

				}

				if($activity->activity_image5!=""){

					$totalImage = $totalImage + 1;

				}



				// $current_date = date('Y-m-d');

				// if($activity->activity_progress==100){

				// 	$activitytype = "completed";

				// }else if($activity->activity_progress<100 && (strtotime($activity->activity_end_date) < strtotime($current_date))){

				// 	$activitytype = "delayed";

				// }else if($activity->activity_progress==0 && (strtotime($activity->activity_end_date) > strtotime($current_date))){

				// 	$activitytype = "notstart";

				// }else if($activity->activity_progress<100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))){

				// 	$activitytype = "ontime";

				// }

				// switch ($activitytype) {

				// 	case 'ontime':

				// 		$color = "#f7d671";

				// 		break;

				// 	case 'notstart':

				// 		$color = "#a7a7a7";

				// 		break;

				// 	case 'delayed':

				// 		$color = "#f5adad";

				// 		break;

				// 	case 'completed':

				// 		$color = "#8eb15a";

				// 		break;

					

				// 	default:

				// 		case 'ontime':

				// 		$color = "#546de4";

				// 		break;

				// }

				$encodedActivityId = encrypt($activity->project_task_activity_id);

				$_SESSION['parent_id'] = '';

				$roottaskId = $this->CustomMdl->rootParentTaskId($activity->project_task_id);

				$roottaskId = $_SESSION['parent_id'];



				$dataArray = array(

	                "activity_id" => $activity->project_task_id,

	                "name" => $activity->activity_title,

	                "task_id" => $activity->project_task_id,

	                "start" => strtotime($activity->activity_start_date)*1000,

	                "end" => strtotime($activity->activity_end_date)*1000,

	                "completed" => $activity->activity_progress/100,

	                "text" => $text,

	                'lastModified' => date('M j,Y', strtotime($activity->updated_on)),

	                'totalImage' => $totalImage,

	                'color' => $activity->color,

	                'url' => base_url('taskactivity/editactivity/'.$encodedActivityId),

	                'weightageProgress' => round($activity->weightageProgress, 2),

	                "actualProgress" => $activity->activity_progress,

	                "requiredPercentage" => $requiredPercentage,

	                "delayedByLabel" => $delayedByLabel,

	                "taskDelayedBy" => $taskDelayedBy.$unit,

	                "expectedEndDateLabel" => $expectedEndDateLabel,

	                "expectedEndDateValue" => $expectedEndDateValue,

	                "diffrenceInProgress" => $diffrenceInProgress,

	                "tts_url" => base_url('tts/task/createtask?project_id='.$activity->project_id.'&track_id='.$activity->project_track_id.'&task_id='.$roottaskId.'&activity_id='.$activity->project_task_activity_id)

	            );



	            if($minDate<strtotime($activity->activity_start_date)*1000){

	            	$minDate = strtotime($activity->activity_start_date)*1000;

	            }

	            if($maxDate<strtotime($activity->activity_end_date)*1000){

	            	$maxDate = strtotime($activity->activity_end_date)*1000;

	            }



				array_push($taskList, $dataArray);

				

				

			}

			// echo "<pre>";

			// print_r($taskList);exit;

			// $data['minDate'] = $minDate;

			// $data['maxDate'] = $maxDate;

			// $data['graphData'] = $taskList;	

			// $data['type'] = $type;



			$data['task_timeline']['graphDataTimeline'] = $taskList;	

			$data['task_timeline']['typeTimeline'] = $type;

			$data['task_timeline']['type'] = "ACTIVITY";

			echo json_encode($data);exit;



		}

	}



	public function projectreportingtimeline(){

		$status = $this->uri->segment(3);

		if($status==""){

			redirect('dashboard');

		}

		switch ($status) {

	      case 'notstart':

	        $titlePrefix = "Not Started";

	        break;

	      case 'ontime':

	        $titlePrefix = "On Time";

	        break;

	      case 'delayed':

	        $titlePrefix = "Delayed";

	        break;

	      case 'completed':

	        $titlePrefix = "Completed";

	        break;

	    }

	    $data['titlePrefix'] = $titlePrefix;

		if(isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id']!=0 && $_SESSION['filter_project_id']!=""){

			$cond = ['project_type' => 'cv', 'project_status' => 1, 'project_id' => $_SESSION['filter_project_id']];

		}else{

			$cond = ['project_type' => 'cv', 'project_status' => 1];

		}

		$projects = $this->CommonMdl->getResult('tbl_project', '*', $cond);

		$final = [];

		foreach ($projects as $key => $project) {

			$records['project'] = (array)$project;



			$records['data'] = projectSnapshot($project, 'physical', $status);

			if(!empty($records['data']))

				array_push($final, $records);

		}

		$data['projects'] = $final;



		//print_data($final);



		$this->load->view('ProjectProgressDrill', $data);

		

	}



	public function projectpercentagereportingtimeline(){

		$status = $this->uri->segment(3);

		if($status==""){

			redirect('dashboard');

		}

		$status = decrypt($status);



		switch ($status) {

		  case '0_10P':

		    $titlePrefix = "0 to 10%";

		    break;

		  case '11_20P':

		    $titlePrefix = "11 to 20%";

		    break;

		  case '21_30P':

		    $titlePrefix = "21 to 30%";

		    break;

		  case '31_40P':

		    $titlePrefix = "31 to 40%";

		    break;

		  case '41_50P':

		    $titlePrefix = "41 to 50%";

		    break;



		  case '51_60P':

		    $titlePrefix = "51 to 60%";

		    break;



		  case '61_70P':

		    $titlePrefix = "61 to 70%";

		    break;



		  case '71_80P':

		    $titlePrefix = "71 to 80%";

		    break;



		  case '81_90P':

		    $titlePrefix = "81 to 90%";

		    break;

		  case '91_100P':

		    $titlePrefix = "91 to 100%";

		    break;



		}

		$data['titlePrefix'] = $titlePrefix;

		if(isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id']!=0 && $_SESSION['filter_project_id']!=""){

			$cond = ['project_type' => 'cv', 'project_status' => 1, 'project_id' => $_SESSION['filter_project_id']];

		}else{

			$cond = ['project_type' => 'cv', 'project_status' => 1];

		}

		$projects = $this->CommonMdl->getResult('tbl_project', '*', $cond);

		$final = [];

		foreach ($projects as $key => $project) {

			$records['project'] = (array)$project;



			$records['data'] = projectSnapshot($project, 'percentage', $status);

			if(!empty($records['data']))

				array_push($final, $records);

		}

		$data['projects'] = $final;



		//print_data($final);



		$this->load->view('ProjectProgressDrill', $data);

	}



	public function projectwisetaskdelayedtimeline(){

		$status = $this->uri->segment(3);

		if($status==""){

			redirect('dashboard');

		}

		$status = decrypt($status);

		switch ($status) {

	      case '1_5D':

	        $titlePrefix = "Delayed by 1 to 5 Days";

	        break;

	      case '6_10D':

	        $titlePrefix = "Delayed by 6 to 10 Days";

	        break;

	      case '11_20D':

	        $titlePrefix = "Delayed by 11 to 20 Days";

	        break;

	      case '21_30D':

	        $titlePrefix = "Delayed by 21 to 30 days";

	        break;

	      case '30_PLUSD':

	        $titlePrefix = "Delayed by More than 30 days";

	        break;

	    }

		$data['titlePrefix'] = $titlePrefix;

		if(isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id']!=0 && $_SESSION['filter_project_id']!=""){

			$cond = ['project_type' => 'cv', 'project_status' => 1, 'project_id' => $_SESSION['filter_project_id']];

		}else{

			$cond = ['project_type' => 'cv', 'project_status' => 1];

		}

		$projects = $this->CommonMdl->getResult('tbl_project', '*', $cond);

		$final = [];

		foreach ($projects as $key => $project) {

			$records['project'] = (array)$project;



			$records['data'] = projectSnapshot($project, 'delayed', $status);

			if(!empty($records['data']))

				array_push($final, $records);

		}

		$data['projects'] = $final;



		//print_data($final);



		$this->load->view('ProjectProgressDrill', $data);

	}



	public function dependentTasks(){

		if(isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id']!=0 && $_SESSION['filter_project_id']!=""){

			$cond = ['project_type' => 'cv', 'project_status' => 1, 'project_id' => $_SESSION['filter_project_id']];

			$dependency = $this->CustomMdl->getResultDependent('tbl_project_task_dependencies','*', array('project_id' => $_SESSION['filter_project_id']));

		}else{

			$cond = ['project_type' => 'cv', 'project_status' => 1];

			$dependency = $this->CustomMdl->getResultDependent('tbl_project_task_dependencies','*', array('project_id'=>$project->project_id));

		}

		//$dependency = $this->CustomMdl->getResultDependent('tbl_project_task_dependencies','*', array('project_id'=>$project->project_id));

		$taskArray = [];

		$totalTaskArr = [];

		$totalProjectIds = [];

		foreach ($dependency as $key => $depend) {

			array_push($totalProjectIds, $depend->dependent_project_id);

			if($depend->dependent_project_task_id!=0){

				if(!in_array($depend->dependent_project_task_id, $taskArray)){

					array_push($taskArray, $depend->dependent_project_task_id);

					$task = $this->CommonMdl->getRow('tbl_project_task','*', array('project_task_id'=>$depend->dependent_project_task_id, 'task_delete_status' => 'no'));

					if(!empty($task)){

						$task->project_task_dependencies_id = $depend->project_task_dependencies_id;

						array_push($totalTaskArr, $task->project_task_id);

					}

					

				}

			}else if($depend->dependent_project_track_id!=0){

				$taskInTrack = $this->CommonMdl->getResult('tbl_project_task','*', array('project_track_id'=>$depend->dependent_project_track_id, 'project_task_parent_id' => 0, 'task_delete_status' => 'no'));

				foreach ($taskInTrack as $key => $task) {

					if(!in_array($task->project_task_id, $taskArray)){

						array_push($taskArray, $task->project_task_id);

						$task->project_task_dependencies_id = $depend->project_task_dependencies_id;

						array_push($totalTaskArr, $task->project_task_id);

					}

				}

			}else{

				$taskInProject = $this->CommonMdl->getResult('tbl_project_task','*', array('project_id'=>$depend->project_id, 'project_task_parent_id' => 0, 'task_delete_status' => 'no'));

				foreach ($taskInProject as $key => $task) {

					if(!in_array($task->project_task_id, $taskArray)){

						array_push($taskArray, $task->project_task_id);

						$task->project_task_dependencies_id = $depend->project_task_dependencies_id;

						array_push($totalTaskArr, $task->project_task_id);

					}

				}

			}

		}



		

		$final = [];

		if(empty($totalProjectIds))

			return $final;

		$projects = $this->CommonMdl->multpleProjects($totalProjectIds);

		foreach ($projects as $key => $project) {

			

			$records['project'] = (array)$project;

			$records['data'] = projectSnapshot($project, '', '', $totalTaskArr);

			if(!empty($records['data']))

				array_push($final, $records);

		}

		//print_data($final);

		return $final;

	}



	public function projectdependentreportingtimeline(){

		$status = $this->uri->segment(3);

		if($status==""){

			redirect('dashboard');

		}

		switch ($status) {

	      case 'notstart':

	        $titlePrefix = "Not Started";

	        break;

	      case 'ontime':

	        $titlePrefix = "On Time";

	        break;

	      case 'delayed':

	        $titlePrefix = "Delayed";

	        break;

	      case 'completed':

	        $titlePrefix = "Completed";

	        break;

	    }

	    $data['titlePrefix'] = $titlePrefix;

		//$data['projects'] = $this->dependentTasks($status);

		if(isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id']!=0 && $_SESSION['filter_project_id']!=""){

			$cond = ['project_type' => 'cv', 'project_status' => 1, 'project_id' => $_SESSION['filter_project_id']];

			$dependency = $this->CustomMdl->getResultDependent('tbl_project_task_dependencies','*', array('project_id' => $_SESSION['filter_project_id']));

		}else{

			$cond = ['project_type' => 'cv', 'project_status' => 1];

			$dependency = $this->CustomMdl->getResultDependent('tbl_project_task_dependencies','*', array('project_id'=>$project->project_id));

		}

		//$dependency = $this->CustomMdl->getResultDependent('tbl_project_task_dependencies','*', array('project_id'=>$project->project_id));

		$taskArray = [];

		$totalTaskArr = [];

		$totalProjectIds = [];

		foreach ($dependency as $key => $depend) {

			array_push($totalProjectIds, $depend->dependent_project_id);

			if($depend->dependent_project_task_id!=0){

				if(!in_array($depend->dependent_project_task_id, $taskArray)){

					array_push($taskArray, $depend->dependent_project_task_id);

					$task = $this->CommonMdl->getRow('tbl_project_task','*', array('project_task_id'=>$depend->dependent_project_task_id, 'task_delete_status' => 'no'));

					if(!empty($task)){

						$task->project_task_dependencies_id = $depend->project_task_dependencies_id;

						array_push($totalTaskArr, $task->project_task_id);

					}

					

				}

			}else if($depend->dependent_project_track_id!=0){

				$taskInTrack = $this->CommonMdl->getResult('tbl_project_task','*', array('project_track_id'=>$depend->dependent_project_track_id, 'project_task_parent_id' => 0, 'task_delete_status' => 'no'));

				foreach ($taskInTrack as $key => $task) {

					if(!in_array($task->project_task_id, $taskArray)){

						array_push($taskArray, $task->project_task_id);

						$task->project_task_dependencies_id = $depend->project_task_dependencies_id;

						array_push($totalTaskArr, $task->project_task_id);

					}

				}

			}else{

				$taskInProject = $this->CommonMdl->getResult('tbl_project_task','*', array('project_id'=>$depend->project_id, 'project_task_parent_id' => 0, 'task_delete_status' => 'no'));

				foreach ($taskInProject as $key => $task) {

					if(!in_array($task->project_task_id, $taskArray)){

						array_push($taskArray, $task->project_task_id);

						$task->project_task_dependencies_id = $depend->project_task_dependencies_id;

						array_push($totalTaskArr, $task->project_task_id);

					}

				}

			}

		}



		

		$final = [];

		if(!empty($totalProjectIds)){

		

			$projects = $this->CommonMdl->multpleProjects($totalProjectIds);

			foreach ($projects as $key => $project) {

				

				$records['project'] = (array)$project;

				$records['data'] = projectSnapshot($project, 'physical', $status, $totalTaskArr);

				if(!empty($records['data']))

					array_push($final, $records);

			}

		}

		$data['projects'] = $final; 

		$this->load->view('ProjectDependent', $data);

		

	}

	## DASHBOARD 2.0 ##
		public function allCalculations(){

		$data['project'] = $proj = $data['projectPhysicalProgress'] = $this->projectPhysicalProgress();

		

		$p1 = count($proj);

		$pO = $pD = 0;

		$projectNam = array();

		$high_1 = $high_2 = $high_3 = $high_4 = $high_5 = $high_6 = array();

		$best_p = array();



		$d_n = date('d');

		$dname = date('D');

		/*Four*/

		if($dname == 'Mon'){

			$date = DATE('Y-m-d');

			$t4s = $d_n." ".date("M");	

			$t4_e = date('Y-m-d', strtotime('6 days'));

			$t4e = date('d', strtotime($t4_e))." ".date('M', strtotime($t4_e));

		}else if($dname=='Tue'){

			$date = $t4_s = date('Y-m-d', strtotime('-1 days'));

			$t4s = date('d', strtotime($t4_s))." ".date('M', strtotime($t4_s));	

			$t4_e = date('Y-m-d', strtotime('5 days'));

			$t4e = date('d', strtotime($t4_e))." ".date('M', strtotime($t4_e));	

		}else if($dname=='Wed'){

			$date = $t4_s = date('Y-m-d', strtotime('-2 days'));

			$t4s = date('d', strtotime($t4_s))." ".date('M', strtotime($t4_s));	

			$t4_e = date('Y-m-d', strtotime('4 days'));

			$t4e = date('d', strtotime($t4_e))." ".date('M', strtotime($t4_e));	

		}else if($dname=='Thu'){

			$date = $t4_s = date('Y-m-d', strtotime('-3 days'));

			$t4s = date('d', strtotime($t4_s))." ".date('M', strtotime($t4_s));	

			$t4_e = date('Y-m-d', strtotime('3 days'));

			$t4e = date('d', strtotime($t4_e))." ".date('M', strtotime($t4_e));	

		}else if($dname=='Fri'){

			$date = $t4_s = date('Y-m-d', strtotime('-4 days'));

			$t4s = date('d', strtotime($t4_s))." ".date('M', strtotime($t4_s));	

			$t4_e = date('Y-m-d', strtotime('2 days'));

			$t4e = date('d', strtotime($t4_e))." ".date('M', strtotime($t4_e));	

		}else if($dname=='Sat'){

			$date = $t4_s = date('Y-m-d', strtotime('-5 days'));

			$t4s = date('d', strtotime($t4_s))." ".date('M', strtotime($t4_s));	

			$t4_e = date('Y-m-d', strtotime('1 days'));

			$t4e = date('d', strtotime($t4_e))." ".date('M', strtotime($t4_e));	

		}else if($dname=='Sun'){

			$date = $t4_s = date('Y-m-d', strtotime('-6 days'));

			$t4s = date('d', strtotime($t4_s))." ".date('M', strtotime($t4_s));

			$t4e = date('d')." ".date('M');	

		}	

		$Y = DATE('Y', strtotime($date));

		$tab4 = $t4s."###".$t4e."###".$Y;

		/*Three*/

		$t3_s = date('Y-m-d', strtotime($date. ' - 1 days'));

		$t3s = date('d', strtotime($t3_s))." ".date('M', strtotime($t3_s));

		$t3_e = date('Y-m-d', strtotime($date. ' - 7 days'));

		$t3e = date('d', strtotime($t3_e))." ".date('M', strtotime($t3_e));

		$Y = DATE('Y', strtotime($t3_e));

		$tab3 = $t3e."###".$t3s."###".$Y; 

		/*Two*/

		$t2_s = date('Y-m-d', strtotime($date. ' - 8 days'));

		$t2s = date('d', strtotime($t2_s))." ".date('M', strtotime($t2_s));

		$t2_e = date('Y-m-d', strtotime($date. ' - 14 days'));

		$t2e = date('d', strtotime($t2_e))." ".date('M', strtotime($t2_e));

		$Y = DATE('Y', strtotime($t2_e));

		$tab2 = $t2e."###".$t2s."###".$Y;

		/*One*/

		$t1_s = date('Y-m-d', strtotime($date. ' - 15 days'));

		$t1s = date('d', strtotime($t1_s))." ".date('M', strtotime($t1_s));

		$t1_e = date('Y-m-d', strtotime($date. ' - 21 days'));

		$t1e = date('d', strtotime($t1_e))." ".date('M', strtotime($t1_e));

		$Y = DATE('Y', strtotime($t1_e));

		$tab1 = $t1e."###".$t1s."###".$Y;

		

		$tab = explode("###", $tab3);

		$sDay = $tab[0];

		$eDay = $tab[1];

		$y = $tab[2];

		

		$mpower = 0;    /*Last Entered Record*/

		$cAQIbtr = 0;
		$high_3 = array();

		foreach($proj as $pres){

			$pN = $pres['name'];

			

			$sql = "SELECT menpower FROM tbl_aqi WHERE project_id ='".$pres['p_id']."' order by aqi_id desc limit 1";

			$records = $this->CustomMdl->rawQuery($sql);

			if(!empty($records)){

				$mpower = $mpower + $records[0]['menpower'];

			}

		

			$sql = "SELECT wk0_no, menpower, DATE_FORMAT(updated_on,'%Y-%m-%d') as cdate FROM tbl_aqi WHERE project_id ='".$pres['p_id']."' and start_day='".$sDay."' and end_day='".$eDay."' and year='".$y."'";

			$records = $this->CustomMdl->rawQuery($sql);

			

			$wkget = 'wk0_no';

			if(!empty($records)){

				$sqlmm = "SELECT aqi FROM tbl_aqi_mandir_marg WHERE start_date='".$sDay."' and end_date='".$eDay."' and year='".$y."' and DATE_FORMAT(created_on, '%Y-%m-%d')='".$records[0]['cdate']."' ";

				$recordsmm = $this->CustomMdl->rawQuery($sqlmm);

				if(!empty($recordsmm)){

					if($records[0][$wkget] != '' && $recordsmm[0]['aqi'] != '' && $records[0][$wkget] < $recordsmm[0]['aqi']){

						$cAQIbtr++;

					}

				}

			}	

 			/*actualProgress|requiredPercentage|diffrenceInProgress|expectedEndDateValue*/

			// $actualProgress = $bestPro[0]['actualProgress'];

			// $requiredPercentage = $bestPro[0]['requiredPercentage'];

			// $diffrenceInProgress = $bestPro[0]['diffrenceInProgress'];

			// $expectedEndDateValue = $bestPro[0]['expectedEndDateValue'];

			// $best_p[$actualProgress] = $pN."###".$requiredPercentage."###".$diffrenceInProgress."###".$expectedEndDateValue;			

			

			if($pres['status']=='delayed'){

				$pD++;

			}else if($pres['status']=='ontime'){

				$pO++;

			}

			

			$projectNam[] = $pres['p_id']."###".$pN;	

			$aT = $aC = 0; $a_C =  $a_d = '';

			$activity = $this->TotalActivityCountAjax($pres['p_id']);

			if($activity['total_activity'] && $activity['total_activity'] > 0){

				$aT = $activity['total_activity'];
				$aNs = count($activity['notstart']);
				$aT = $aT - $aNs;
				if(count($activity['completed']) && count($activity['completed']) > 0){

					$aC = count($activity['completed']);

					$a_C = round(($aC/$aT)*100);

				}

				if(count($activity['delayed']) && count($activity['delayed']) > 0){

					$ad = count($activity['delayed']);

					$a_d = round(($ad/$aT)*100);

				}

			}

			

			if($a_C){	

				$high_1[$a_C] = $pN."###".$aT."###".$aC;

			}

			if($a_d){	

				$high_4[$a_d] = $pN."###".$aT."###".$ad;

			}

			$d1 = date('Y-m-d');

			$d2 = date('Y-m-d', strtotime('-7 days'));



			$sql = "SELECT count(DISTINCT(project_task_activity_id)) as c1 FROM tbl_project_task_activity WHERE project_id='".$pres['p_id']."' AND project_task_activity_id > 0 and updated_on >= '".$d2."' AND activity_delete_status='no'";

			$recd2 = $this->CustomMdl->rawQuery($sql);

			//print_data($recd2);

			if(isset($recd2[0]) && $recd2[0]['c1'] > 0){

				$aTTemp = $aT - count($activity['completed']);
				$a_C = round(($recd2[0]['c1']/$aTTemp)*100);	

				$high_2[$a_C] = $pN."###".$aTTemp."###".$recd2[0]['c1'];

				$high_6[$a_C] = $pN."###".$aTTemp."###".$recd2[0]['c1'];

			}else{

				$high_6[0] = $pN."###".$aT."###0";

			}

			

			/*

			for($i=1; $i<=5; $i++){

				$img = "activity_image".$i;

				$sql = "SELECT count(activity_image1) as c1 FROM tbl_project_task_activity_log WHERE project_id='".$pres['p_id']."' AND $img !='' and created_on >= '".$d2."'";

				$recd2 = $this->CustomMdl->rawQuery($sql);

				if($recd2[0]['c1'] > 0){

					$a_C = $recd2[0]['c1'];

					$high_3[$a_C] = $pN."###".$aT."###".$recd2[0]['c1'];

				}

			}

			*/

			

			$sql = "SELECT task_activity_image_log_id from tbl_task_activity_image_log WHERE project_id='".$pres['p_id']."' and DATE(created_on) > '".$d2."'";

			$recd2 = $this->CustomMdl->rawQuery($sql);

			$imgcount = count($recd2);


				
			$high_3[$imgcount] = $pN."###".$aT."###".$imgcount;	

				

			

			

			$activity = $this->TotalActivityCountAjaxCritical($pres['p_id']);

			$a_cd = $aT = '';

			if($activity['total_activity'] && $activity['total_activity'] > 0){

				$aT = $activity['total_activity'];
				$aNs = count($activity['notstart']);
				$aR = $aT - $aNs; 

				if(count($activity['delayed']) && count($activity['delayed']) > 0){

					$acd = count($activity['delayed']);
					///$a_cd = round(($acd/$aT)*100);
					$a_cd = round(($acd/$aR)*100);

				}

			}

			if($a_cd){	

				$high_5[$a_cd] = $pN."###".$aT."###".$acd."###".$aNs;

			}

		} 

		$data['cAQIbtr'] = $cAQIbtr;

		$data['project_Nam'] = $projectNam;
		echo "<b>Project with max. completed activities (in %) </b><br/><br/>";
		//print_data($high_1);
		krsort($high_1);

		$h1_aname = ' '; $h1_per = 0;

		foreach($high_1 as $key=>$pres){

			$pres = explode("###", $pres);

			echo "<b>Project Name :</b> ".$pres[0]." || TOTAL ACTIVITIES : ".$pres[1]." || COMPLETED ACTIVITIES : ".$pres[2]. " || PERCENTAGE : ".$key."<br><br/>";

			$h1_per = $key;
		}
		echo "==============================================<br/><br/>";

		krsort($high_2);

		$h2_aname = ' '; $h2_per = 0;

		echo "<b>Project with max. updated activities in last 7 Days (in %) </b><br/><br/>";

		foreach($high_2 as $key=>$pres){

			$pres = explode("###", $pres);

			$h2_aname = $pres[0];

			$h2_per = $key;

			// break;	

			echo "<b>Project Name :</b> ".$pres[0]." || TOTAL ACTIVITIES : ".$pres[1]." || UPDATED ACTIVITIES : ".$pres[2]. " || PERCENTAGE : ".$key."<br><br/>";

		}
		echo "==============================================<br/><br/>";
		krsort($high_3);
		//print_data($high_3);
		echo "<b>Project with max. uploaded photograph in last 7 Days </b><br/><br/>";
		
		$h3_aname = ' '; $h3_num = 0;

		foreach($high_3 as $key=>$pres){

			$pres = explode("###", $pres);

			$h3_aname = $pres[0];

			$h3_num = $key;

			// break;
			echo "<b>Project Name :</b> ".$pres[0]." ||  NEW : ".$key."<br><br/>";	

		}
		echo "==============================================<br/><br/>";

		echo "<b>Project with max. delayed activities (in %)</b><br/><br/>";

		krsort($high_4);

		

		$h4_aname = ' '; $h4_per = 0;

		foreach($high_4 as $key=>$pres){

			$pres = explode("###", $pres);

			$h4_aname = $pres[0];

			$h4_per = $key;

			// break;	
			echo "<b>Project Name :</b> ".$pres[0]." || TOTAL ACTIVITIES : ".$pres[1]." || DELAYED ACTIVITIES : ".$pres[2]." || PERCENTAGE : ".$key."<br><br/>";	

		}
		echo "==============================================<br/><br/>";

		krsort($high_5);
		echo "<b>Project with max.  delayed critical activities (in %)</b><br/><br/>";
		$h5_aname = ' '; $h5_per = 0;

		foreach($high_5 as $key=>$pres){

			$pres = explode("###", $pres);

			$h5_aname = $pres[0];

			$h5_per = $key;

			echo "<b>Project Name :</b> ".$pres[0]." || TOTAL CRITICAL ACTIVITIES : ".$pres[1]." || DELAYED CRITICAL ACTIVITIES : ".$pres[2]." || PERCENTAGE : ".$key." || CRITICAL ACTIVITIES NoT Started : ".$pres[3]."<br><br/>";

		}
		echo "==============================================<br/><br/>";
		ksort($high_6);
		
		$h6_aname = ' '; $h6_num = 0;
		echo "<b>Project with min. activities updation in last 7 Days  (in %)</b><br/><br/>";
		foreach($high_6 as $key=>$pres){

			$pres = explode("###", $pres);

			$h6_aname = $pres[0];

			//$h6_num = $pres[2];
			$h6_per = $key;

			echo "<b>Project Name :</b> ".$pres[0]." || TOTAL ACTIVITIES : ".$pres[1]." || UPDATED  ACTIVITIES : ".$pres[2]." || PERCENTAGE : ".$key."<br><br/>";	

		}		
		echo "==============================================<br/><br/>";
		$data['mpower'] = $mpower;
		echo "<b>Total manpower currently employed in Central Vista</b><br/><br/>";
		echo $data['mpower']."<br/>";
		echo "==============================================<br/><br/>";
		echo "No. of Projects having AQI better than Monitoring Station, Mandir Marg(New Delhi) in Last Week</b><br/><br/>";
		echo $data['cAQIbtr']."<br/>";;
		echo "==============================================<br/><br/>";
	}

}
