<?php
defined('BASEPATH') or exit('Not direct script access allowed');
class  Dashboard extends CI_Controller
{
	public function __construct()
	{
		parent::__Construct();
		if (!$this->session->userdata('cv_user_id')) {
			redirect('login');
		}
		$this->load->model('CustomMdl');
		isUserLoggedIn();
	}
	public function openRemarksModel()
	{
		$final['type'] = $type = $this->input->post('type');
		$id = $this->input->post('id');
		$final['records'] = [];
		$final['title'] = '';
		$final['track'] = '';
		$final['task'] = '';
		$final['activity'] = '';
		$currentTask = '';
		if ($type == 'project') {
			$project = $this->CommonMdl->getRow('tbl_project', '*', ['project_id' => $id]);
			$final['title'] =  $project->project_title;
			$hasTracks = $this->CommonMdl->getResult('tbl_project_track', '*', ['project_id' => $id]);
			if (!empty($hasTracks)) {

				$activities = [];
				foreach ($hasTracks as $key => $track) {
					$activitiesInTrack = $this->CommonMdl->getResult('tbl_project_task_activity', '*', ['project_track_id' => $track->project_track_id, 'activity_delete_status' => 'no']);
					foreach ($activitiesInTrack as $key => $activity) {
						array_push($activities, $activity);
					}
				}
			} else {
				$activities = $this->CommonMdl->getResult('tbl_project_task_activity', '*', ['project_id' => $id, 'activity_delete_status' => 'no']);
			}
		} else if ($type == 'task') {
			## TITLES ##
			$project = $this->CommonMdl->getRow('tbl_project_task', '*', ['project_task_id' => $id]);
			// $final['task'] =  $project->task_title;
			$_SESSION['task_titles'] = array();
			$parents = $this->CustomMdl->allParentNames($id);
			$parents = array_reverse($parents);
			$parentNames = "";
			foreach ($parents as $key3 => $value) {
				$connector = " -> ";
				$parentNames = ($parentNames != "") ? $parentNames . $connector . $value : $value;
			}
			$final['task'] =  $parentNames;
			$projectId = $project->project_id;
			$currentTask = $project->task_title;
			if ($project->project_task_id) {
				$project = $this->CommonMdl->getRow('tbl_project_track', '*', ['project_track_id' => $project->project_track_id]);
				if (!empty($project)) {
					$final['track'] =  $project->project_track_title;
				}
			}
			$project = $this->CommonMdl->getRow('tbl_project', '*', ['project_id' => $projectId]);
			$final['title'] =  $project->project_title;

			## TITLES ##
			$_SESSION['task_ids'] = array();
			$childIds = $this->CustomMdl->all_sub_tasks_ids($id);

			$activities = $this->CustomMdl->getResultActivities('tbl_project_task_activity', '*', ['activity_delete_status' => 'no'], $childIds);
		} else if ($type == 'activity') {
			## TITLES ##
			$project = $this->CommonMdl->getRow('tbl_project_task_activity', '*', ['project_task_activity_id' => $id]);
			$final['activity'] =  $project->activity_title;
			$project = $this->CommonMdl->getRow('tbl_project_task', '*', ['project_task_id' => $project->project_task_id]);
			$projectId = $project->project_id;
			$_SESSION['task_titles'] = array();
			$parents = $this->CustomMdl->allParentNames($project->project_task_id);
			$parents = array_reverse($parents);
			$parentNames = "";
			foreach ($parents as $key3 => $value) {
				$connector = " -> ";
				$parentNames = ($parentNames != "") ? $parentNames . $connector . $value : $value;
			}
			$final['task'] =  $parentNames;
			$currentTask = $project->task_title;
			if ($project->project_task_id) {
				$project = $this->CommonMdl->getRow('tbl_project_track', '*', ['project_track_id' => $project->project_track_id]);
				if (!empty($project)) {
					$final['track'] =  $project->project_track_title;
				}
			}
			$project = $this->CommonMdl->getRow('tbl_project', '*', ['project_id' => $projectId]);
			$final['title'] =  $project->project_title;
			## TITLES ##

			$activities = $this->CommonMdl->getResult('tbl_project_task_activity', '*', ['project_task_activity_id' => $id, 'activity_delete_status' => 'no']);
		}

		//print_data($activities);
		$delayedActivity = [];
		$delayedNoRemarks = [];
		foreach ($activities as $key => $activity) {
			$snapshot = json_decode(activitySnapshot($activity));
			if ($snapshot->status == 'delayed') {
				array_push($delayedActivity, $activity);
				$_SESSION['task_titles'] = array();
				$parents = $this->CustomMdl->allParentNames($activity->project_task_id);
				$parents = array_reverse($parents);
				$keyToNotConsider = 'none';
				if ($currentTask) {
					//print_r($parents);
					$keyToNotConsider = array_search($currentTask, $parents);
				}
				$parentNames = "";
				foreach ($parents as $key3 => $value) {
					if ($keyToNotConsider !== 'none') {
						if ($key3 > $keyToNotConsider) {
							$connector = " -> ";
							$parentNames = ($parentNames != "") ? $parentNames . $connector . $value : $value;
						}
					} else {
						$connector = " -> ";
						$parentNames = ($parentNames != "") ? $parentNames . $connector . $value : $value;
					}
				}
				if ($parentNames) {
					$activity->path = $parentNames . ' -> ' . $activity->activity_title;
				} else {
					$activity->path = $activity->activity_title;
				}
				$activity->remarks = $this->CustomMdl->getActivityObservationHistory($activity->project_task_activity_id);
				$activity->total_remarks = count($activity->remarks);
				if ($activity->project_track_id) {
					$tracks = $this->CommonMdl->getRow('tbl_project_track', '*', ['project_track_id' => $activity->project_track_id]);
					//print_data($tracks);
					$activity->track_title = $tracks->project_track_title;
				} else {
					$activity->track_title = '';
				}
				if ($activity->total_remarks) {
					array_push($final['records'], $activity);
				} else {
					array_push($delayedNoRemarks, $activity);
				}
			}
		}
		$final['totalDelayedActivity'] = count($delayedActivity);
		$final['totalDelayedActivityWithNoRemarks'] = count($delayedNoRemarks);
		//print_data($final);
		$data['html'] = $this->load->view('ajax/remarksAjax.php', $final, true);
		echo json_encode($data);
		exit;
	}
	public function index()
	{

		// Users Details
		$data['userDetail'] = $this->CommonMdl->getRow('tbl_user', '*', array('user_id' => $this->session->userdata('cv_user_id')));
		// Tickets Created By user Count
		$data['tts_tasks_created'] = $this->CustomMdl->getTTSTasksCountType($this->session->userdata('cv_user_id'), 1);
		// Tickets Assigned To user Count
		$data['tts_tasks_assigned'] = $this->CustomMdl->getTTSTasksCountType($this->session->userdata('cv_user_id'), 2);

		$cv_user_id = $this->session->userdata('cv_user_id');
		$cv_agency_id = $this->session->userdata('cv_agency_id');

		if ($cv_agency_id == CPWD_AGENCY_ID) {
			$project_list_arr =  $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
			$userPro = array();
			foreach ($project_list_arr as $proVal) {
				array_push($userPro, $proVal->project_id);
			}
			$data['apr_type'] = 'approver';
			$data['approval_req'] = $this->CustomMdl->getApproverList($userPro);
		} else {
			$data['apr_type'] = 'request_user';
			$data['approval_req'] = $this->CommonMdl->getResult('tbl_notification', '*', array('created_by' => $cv_user_id, 'timeline_status !=' => 'void'));
		}
		//# Agency WISE GRAPH DATA
		// All Assigned TTS tasks users
		// if ($this->session->userdata('cv_tts_role_id') == 1 || $this->session->userdata('cv_tts_role_id') == 0) {
		//     $created_by = 0;
		// } else {
		//     $created_by = $this->session->userdata('cv_user_id');
		// }
		// $tts_tasks_users = $this->CustomMdl->getTTSTaskUsers($created_by);
		$cv_user_id = $this->session->userdata('cv_user_id');
		$cv_agency_id = $this->session->userdata('cv_agency_id');
		if ($cv_user_id == 1) {
			$tts_tasks_agency = (array)$this->CommonMdl->getResult('tbl_agency', '*');
		} else {
			$tts_tasks_agency = (array)$this->CommonMdl->getResult('tbl_agency', '*', array('agency_id' => $cv_agency_id));
		}

		// $tts_tasks_agency = (array)$this->CommonMdl->getResult('tbl_agency', '*');

		// Store all assigned task agency names for graph
		if (count($tts_tasks_agency) > 0) {
			$tts_tasks_users1 = array();
			$tts_tasks_users_name = array();
			$tts_tasks_users_id = array();
			foreach ($tts_tasks_agency as $key => $value) {
				$value = (array) $value;
				$tts_tasks_users_name[] = $value['agency_name'];
				$tts_tasks_users_id[] = $value['agency_id'];
			}
			$tts_tasks_users1['categories'] = $tts_tasks_users_name;
			$tts_tasks_users1['users_id'] = $tts_tasks_users_id;
			$data['tts_tasks_users'] = json_encode($tts_tasks_users1);
			// print_data($data['tts_tasks_users']);
			// Store all users name tasks status for graph
			$series = array();
			$complete = array();
			$ongoing = array();
			$delayed = array();
			$baseurl = base_url('tts/dashboard/usersalltaskslisting?');
			foreach ($tts_tasks_agency as $key => $value) {
				$value = (array) $value;
				$ongoing[] = $this->CommonMdl->fetchNumRows(
					'tbl_tts_task',
					array('tts_task_delete_status' => 'no', 'tts_task_status_id' => 1, 'agency_id' => $value['agency_id'])
				);
				$delayed[] = $this->CommonMdl->fetchNumRows(
					'tbl_tts_task',
					array('tts_task_delete_status' => 'no', 'tts_task_status_id' => 2, 'agency_id' => $value['agency_id'])
				);
				$complete[] = $this->CommonMdl->fetchNumRows(
					'tbl_tts_task',
					array('tts_task_delete_status' => 'no', 'tts_task_status_id' => 3, 'agency_id' => $value['agency_id'])
				);
			}
			$series[] = array(
				"name" => 'Ongoing',
				"data" => $ongoing,
				"color" => '#8eb15a',
				"url" => $baseurl,
				"datatype" => 1,
			);
			$series[] = array(
				"name" => 'Delayed',
				"data" => $delayed,
				"color" => '#fa6f57',
				"url" => $baseurl,
				"datatype" => 2,
			);
			$series[] = array(
				"name" => 'Completed',
				"data" => $complete,
				"color" => '#546de4',
				"url" => $baseurl,
				"datatype" => 3,
			);
			$data['user_series'] = json_encode($series);
		} else {
			$series1 = [];
			if(!empty($series)){
			    	$data['tts_tasks_users'] = json_encode($series);
			}else{
			    $series = [];
			}
			$data['tts_tasks_users'] = json_encode($series);
			$data['user_series'] = json_encode($series1);
		}
		//# PROJECT WISE GRAPH DATA
		$data['tts_tasks_projects'] = array();
		$tts_tasks_projects = array();
		// All Assigned TTS tasks projects
		if ($this->session->userdata('cv_tts_role_id') == 1 || $this->session->userdata('cv_tts_role_id') == 0) {
			$created_by = 0;
		} else {
			$created_by = $this->session->userdata('cv_user_id');
		}
		$tts_tasks_projects = $this->CustomMdl->getTTSTaskProjects($created_by);
		//print_data($tts_tasks_projects);
		if (count($tts_tasks_projects) > 0) {
			//print_data($tts_tasks_projects);
			// Store all TTS task project names for graph
			$tts_tasks_projects1 = array();
			$tts_tasks_project_title = array();
			$tts_tasks_project_id = array();
			foreach ($tts_tasks_projects as $key => $value) {
				$tts_tasks_project_title[] = $value['project_title'];
				$tts_tasks_project_id[] = $value['project_id'];
			}
			$tts_tasks_projects1['categories'] = $tts_tasks_project_title;
			$tts_tasks_projects1['project_id'] = $tts_tasks_project_id;
			$data['tts_tasks_projects'] = json_encode($tts_tasks_projects1);
			// Store all project name for for graph
			$series1 = array();
			$complete = array();
			$ongoing = array();
			$delayed = array();
			$baseurl = base_url('tts/dashboard/projectsalltaskslisting?');
			foreach ($tts_tasks_projects as $key => $value) {
				$ongoing[] =  $this->CustomMdl->getProjectWiseTTSTasksCount($created_by, 1, $value['project_id']);
				$delayed[] = $this->CustomMdl->getProjectWiseTTSTasksCount($created_by, 2, $value['project_id']);
				$complete[] = $this->CustomMdl->getProjectWiseTTSTasksCount($created_by, 3, $value['project_id']);
			}
			$series1[] = array(
				"name" => 'Ongoing',
				"data" => $ongoing,
				"color" => '#8eb15a',
				"url" => $baseurl,
				"datatype" => 1,
			);
			$series1[] = array(
				"name" => 'Delayed',
				"data" => $delayed,
				"color" => '#fa6f57',
				"url" => $baseurl,
				"datatype" => 2,
			);
			$series1[] = array(
				"name" => 'Completed',
				"data" => $complete,
				"color" => '#546de4',
				"url" => $baseurl,
				"datatype" => 3,
			);
			// print_data($tts_tasks_projects);
			$data['project_series'] = json_encode($series1);
		} else {
			$series1 = [];
			$data['project_series'] = json_encode($series1);
			$data['tts_tasks_projects'] = json_encode($data['tts_tasks_projects']);
		}
		$this->load->view('DashboardView', $data);
	}
	public function useractivitylist()
	{
		$data['page_title'] = 'User Activity List';
		$this->load->view('UserActivityListView', $data);
	}

	public function DashboardReporting()
	{
		unset($_SESSION['SEP_CASE']);
		//$data['project_list'] =  $this->CommonMdl->getResult('tbl_project',$clms='*',array('project_type'=>'cv','project_status'=>'1'));
		$data['project_list'] =  $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		//print_data($data['project_list']);
		$data['totalTask'] = $this->CommonMdl->getResultTask('tbl_project_task', '*', ["project_task_parent_id" => 0, "task_delete_status" => "no"]);
		## PHYSICAL PROGRESS
		$data['not_startedTask'] = [];
		$data['on_timeTask'] = [];
		$data['completedTask'] = [];
		$data['delayedTask'] = [];
		$data['delayedCritical'] = [];
		$taskList = [];
		foreach ($data['totalTask'] as $key => $task) {

			$dataS = taskSnapshot($task, '');
			$task->progress = $dataS['totalWeightageActivityProgress'];
			## CALCULATION OF REQUIRED %
			$daysDiffWithEndDate = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
			$daysDiffWithCurrentDate = getDaysBetween2Dates($task->task_start_date, date('Y-m-d'));
			$percentageRequiredInOneDay = 0;
			if ($daysDiffWithEndDate) {
				$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
			}
			$requiredPercentage = $dataS['totalWeightageActivityProgressRequired'];
			$task->requiredPercentage = $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
			$task->diffrenceInProgress = $diffrenceInProgress = round(($requiredPercentage - $task->progress), 2);
			$daysDelayedOrBefore = 0;
			if ($percentageRequiredInOneDay) {
				$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;
			if ($daysDelayedOrBefore > 0) {
				$delayedByLabel = "Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days";
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
				$unit = " days";
			}
			$task->taskDelayedBy = $taskDelayedBy;
			## CALCULATION OF REQUIRED %
			//print_data($task);
			$current_date = date('Y-m-d');
			if ($taskDelayedBy && $task->progress != 100 && $diffrenceInProgress > 0) {
				$task->currentTaskStatus = "delayed";
				$task->color = getStatusColor("delayed");
				array_push($data['delayedTask'], (array)$task);
			} else if ($task->progress == 100) {
				$task->currentTaskStatus = "completed";
				$task->color = getStatusColor("completed");
				array_push($data['completedTask'], (array)$task);
			} else if ($task->progress < 100 && (strtotime($task->task_end_date) < strtotime($current_date)) && $diffrenceInProgress > 0) {
				$task->currentTaskStatus = "delayed";
				$task->color = getStatusColor("delayed");
				//array_push($data['delayedTaskArr'], (array)$task);
				array_push($data['delayedTask'], (array)$task);
			} else if ($task->progress == 0 && (strtotime($task->task_start_date) > strtotime($current_date))) {
				$task->currentTaskStatus = "notstart";
				$task->color = getStatusColor("notstart");
				array_push($data['not_startedTask'], (array)$task);
			} else if ($task->progress < 100 && (strtotime($task->task_end_date) >= strtotime($current_date))) {
				$task->currentTaskStatus = "ontime";
				$task->color = getStatusColor("ontime");
				if ($dataS['isCriticalDelay']) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					array_push($data['delayedCritical'], (array)$task);
				} else {
					array_push($data['on_timeTask'], (array)$task);
				}
			}
			//print_data($data);
		}
		// print_data($data['delayedTask']);
		## PHYSICAL PROGRESS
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
			if ($lastModifiedInDays <= 1) {
				$task->currentTaskStatus = "LAST24";
				$task->color = getStatusColorModified("completed");
				array_push($data['LAST24'], (array)$activity);
			} else if ($lastModifiedInDays > 1 && $lastModifiedInDays <= 7) {
				$task->currentTaskStatus = "LAST7";
				$task->color = getStatusColorModified("LAST7");
				array_push($data['LAST7'], (array)$activity);
			} else if ($lastModifiedInDays > 7 && $lastModifiedInDays <= 15) {
				$task->currentTaskStatus = "LAST15";
				$task->color = getStatusColorModified("LAST15");
				//array_push($data['delayedTaskArr'], (array)$task);
				array_push($data['LAST15'], (array)$activity);
			} else if ($lastModifiedInDays > 15 && $lastModifiedInDays <= 30) {
				$task->currentTaskStatus = "LAST30";
				$task->color = getStatusColorModified("LAST30");
				array_push($data['LAST30'], (array)$activity);
			} else if ($lastModifiedInDays > 30) {
				$task->currentTaskStatus = "LAST30PLUS";
				$task->color = getStatusColorModified("LAST30PLUS");
				array_push($data['LAST30PLUS'], (array)$activity);
			}
		}
		$data['lastModifiedInDays'] = array();
		$percentagePro = ['name' => "In Last 24 Hours", 'y' => count($data['LAST24']), 'color' => getStatusColorModified("LAST24"), 'url' => base_url("dashboard/projectwisetaskmodified/" . encrypt('LAST24'))];
		array_push($data['lastModifiedInDays'], $percentagePro);
		$percentagePro = ['name' => "In Last 2 to 7 Days", 'y' => count($data['LAST7']), 'color' => getStatusColorModified("LAST7"),  'url' => base_url("dashboard/projectwisetaskmodified/" . encrypt('LAST7'))];
		array_push($data['lastModifiedInDays'], $percentagePro);
		$percentagePro = ['name' => "In Last 8 to 15 Days", 'y' => count($data['LAST15']), 'color' => getStatusColorModified("LAST15"), 'url' => base_url("dashboard/projectwisetaskmodified/" . encrypt('LAST15'))];
		array_push($data['lastModifiedInDays'], $percentagePro);
		$percentagePro = ['name' => "In Last 16 to 30 Days", 'y' => count($data['LAST30']), 'color' => getStatusColorModified("LAST30"), 'url' => base_url("dashboard/projectwisetaskmodified/" . encrypt('LAST30'))];
		array_push($data['lastModifiedInDays'], $percentagePro);
		$percentagePro = ['name' => "More Than 30 Days", 'y' => count($data['LAST30PLUS']), 'color' => getStatusColorModified("LAST30PLUS"), 'url' => base_url("dashboard/projectwisetaskmodified/" . encrypt('LAST30PLUS'))];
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
			if ($daysDiffWithEndDate) {
				$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
			}
			$requiredPercentage = $dataS['totalWeightageActivityProgressRequired'];
			$task->requiredPercentage = $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
			$task->diffrenceInProgress = $diffrenceInProgress = round(($requiredPercentage - $task->progress), 2);
			$daysDelayedOrBefore = 0;
			if ($percentageRequiredInOneDay) {
				$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;
			if ($daysDelayedOrBefore > 0) {
				$delayedByLabel = "Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days";
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
				$unit = " days";
			}
			$task->taskDelayedBy = $taskDelayedBy;
			// echo "taskDelayedBy  ".$taskDelayedBy.":::: diffrenceInProgress ".$diffrenceInProgress."<br/>";
			if ($task->taskDelayedBy > 0 && $task->taskDelayedBy <= 5 && $diffrenceInProgress > 0) {
				$task->currentTaskStatus = "1_5D";
				$task->color = getStatusColorDelayed("1_5D");
				array_push($data['1_5D'], (array)$task);
			} else if ($task->taskDelayedBy > 5 && $task->taskDelayedBy <= 10  && $diffrenceInProgress > 0) {
				$task->currentTaskStatus = "6_10D";
				$task->color = getStatusColorDelayed("6_10D");
				array_push($data['6_10D'], (array)$task);
			} else if ($task->taskDelayedBy > 10 && $task->taskDelayedBy <= 20 && $diffrenceInProgress > 0) {
				$task->currentTaskStatus = "11_20D";
				$task->color = getStatusColorDelayed("11_20D");
				array_push($data['11_20D'], (array)$task);
			} else if ($task->taskDelayedBy > 20 && $task->taskDelayedBy <= 30 && $diffrenceInProgress > 0) {
				$task->currentTaskStatus = "21_30D";
				$task->color = getStatusColorDelayed("21_30D");
				array_push($data['21_30D'], (array)$task);
			} else if ($task->taskDelayedBy > 30  && $diffrenceInProgress > 0) {
				$task->currentTaskStatus = "30_PLUSD";
				$task->color = getStatusColorDelayed("30_PLUSD");
				array_push($data['30_PLUSD'], (array)$task);
			}
		}
		//print_data($data['1_5D']);
		$data['delayedPro'] = array();
		$delayedPro = ['name' => "By 1 to 5 Days", 'y' => count($data['1_5D']), 'color' => getStatusColorDelayed("1_5D"), 'url' => base_url("dashboard/projectwisetaskdelayedtimeline/" . encrypt('1_5D'))];
		array_push($data['delayedPro'], $delayedPro);
		$delayedPro = ['name' => "By 6 to 10 Days", 'y' => count($data['6_10D']), 'color' => getStatusColorDelayed("6_10D"),  'url' => base_url("dashboard/projectwisetaskdelayedtimeline/" . encrypt('6_10D'))];
		array_push($data['delayedPro'], $delayedPro);
		$delayedPro = ['name' => "By 11 to 20 Days", 'y' => count($data['11_20D']), 'color' => getStatusColorDelayed("11_20D"), 'url' => base_url("dashboard/projectwisetaskdelayedtimeline/" . encrypt('11_20D'))];
		array_push($data['delayedPro'], $delayedPro);
		$delayedPro = ['name' => "By 21 to 30 Days", 'y' => count($data['21_30D']), 'color' => getStatusColorDelayed("21_30D"), 'url' => base_url("dashboard/projectwisetaskdelayedtimeline/" . encrypt('21_30D'))];
		array_push($data['delayedPro'], $delayedPro);
		$delayedPro = ['name' => "More than 30 Days", 'y' => count($data['30_PLUSD']), 'color' => getStatusColorDelayed("30_PLUSD"), 'url' => base_url("dashboard/projectwisetaskdelayedtimeline/" . encrypt('30_PLUSD'))];
		array_push($data['delayedPro'], $delayedPro);
		$data['total_delayedPro'] = (count($data['1_5D']) + count($data['6_10D']) + count($data['11_20D']) + count($data['21_30D']) + count($data['30_PLUSD']));
		// echo count($data['totalTask']);
		// echo "<pre>";
		// print_r($data['delayedPro']);exit;
		## DELAYED TASK

		$data['projectPhysicalProgress'] = $this->projectPhysicalProgress();

		## unset filtered project id from session here
		$_SESSION['filter_project_id'] = '';
		unset($_SESSION['filter_project_id']);
		$data['activities_images'] = $this->DashboardActivityImageSlider(0, 20);
		$condArr['project_ids'] = array(0);
		$data['activity_video_slider'] =  $this->DashboardActivityVideoSlider($condArr);
		$this->load->view('DashboardReportingView', $data);
	}


	public function ProjectWiseTaskDelayed()
	{
		$task_status = $this->uri->segment(3);
		$requestStatus = $task_status = decrypt($task_status);

		$data = array();
		$filter_project_id = '';
		if (isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id'] != '') {
			$filter_project_id = $_SESSION['filter_project_id'];
		}
		$data['task_color'] = '#556ee6';
		if ($filter_project_id != "") {
			$cond = ["project_task_parent_id" => 0, "project_id" => $filter_project_id, "task_delete_status" => "no"];
		} else {
			$cond = ["project_task_parent_id" => 0, "task_delete_status" => "no"];
		}
		$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*', $cond);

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
			if ($daysDiffWithEndDate) {
				$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
			}
			$requiredPercentage = $dataS['totalWeightageActivityProgressRequired'];
			$task->requiredPercentage = $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
			$task->diffrenceInProgress = $diffrenceInProgress = round(($requiredPercentage - $task->progress), 2);
			$daysDelayedOrBefore = 0;
			if ($percentageRequiredInOneDay) {
				$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;
			if ($daysDelayedOrBefore > 0) {
				$delayedByLabel = "Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days";
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
				$unit = " days";
			}
			$task->taskDelayedBy = $taskDelayedBy;
			if ($task->taskDelayedBy > 0 && $task->taskDelayedBy <= 5 && $diffrenceInProgress > 0) {
				$task->currentTaskStatus = "1_5D";
				$task->color = getStatusColorDelayed("1_5D");
				array_push($data['1_5D'], (array)$task);
			} else if ($task->taskDelayedBy > 5 && $task->taskDelayedBy <= 10 && $diffrenceInProgress > 0) {
				$task->currentTaskStatus = "6_10D";
				$task->color = getStatusColorDelayed("6_10D");
				array_push($data['6_10D'], (array)$task);
			} else if ($task->taskDelayedBy > 10 && $task->taskDelayedBy <= 20 && $diffrenceInProgress > 0) {
				$task->currentTaskStatus = "11_20D";
				$task->color = getStatusColorDelayed("11_20D");
				array_push($data['11_20D'], (array)$task);
			} else if ($task->taskDelayedBy > 20 && $task->taskDelayedBy <= 30 && $diffrenceInProgress > 0) {
				$task->currentTaskStatus = "21_30D";
				$task->color = getStatusColorDelayed("21_30D");
				array_push($data['21_30D'], (array)$task);
			} else if ($task->taskDelayedBy > 30 && $diffrenceInProgress > 0) {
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
	public function StageWiseTaskDelayed()
	{
		$task_status = $this->uri->segment(3);
		$project_id = $this->uri->segment(4);
		$requestStatus = $task_status = decrypt($task_status);
		$data = array();
		$filter_project_id = '';
		if (@$task_status != '' && $project_id != '') {
			if (isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id'] != '') {
				$filter_project_id = $_SESSION['filter_project_id'];
			}
			$data['task_color'] = '#556ee6';
			if ($filter_project_id != "") {
				$cond = ["project_task_parent_id" => 0, "project_id" => $filter_project_id, "task_delete_status" => "no"];
			} else {
				$cond = ["project_task_parent_id" => 0, "project_id" => $project_id, "task_delete_status" => "no"];
			}
			$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*', $cond);
			$data['projectT'] = $this->CommonMdl->getRow('tbl_project', '*', ['project_id' => $project_id]);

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
				if ($daysDiffWithEndDate) {
					$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
				}
				$requiredPercentage = $dataS['totalWeightageActivityProgressRequired'];
				$task->requiredPercentage = $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
				$task->diffrenceInProgress = $diffrenceInProgress = round(($requiredPercentage - $task->progress), 2);
				$daysDelayedOrBefore = 0;
				if ($percentageRequiredInOneDay) {
					$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
				}
				$taskDelayedBy = 0;
				if ($daysDelayedOrBefore > 0) {
					$delayedByLabel = "Delayed by :";
					$taskDelayedBy = $daysDelayedOrBefore;
					$unit = " days";
				} else {
					$delayedByLabel = "Ahead by :";
					$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
					$unit = " days";
				}
				$task->taskDelayedBy = $taskDelayedBy;
				if ($task->taskDelayedBy > 0 && $task->taskDelayedBy <= 5 && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "1_5D";
					$task->color = getStatusColorDelayed("1_5D");
					array_push($data['1_5D'], (array)$task);
				} else if ($task->taskDelayedBy > 5 && $task->taskDelayedBy <= 10 && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "6_10D";
					$task->color = getStatusColorDelayed("6_10D");
					array_push($data['6_10D'], (array)$task);
				} else if ($task->taskDelayedBy > 10 && $task->taskDelayedBy <= 20 && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "11_20D";
					$task->color = getStatusColorDelayed("11_20D");
					array_push($data['11_20D'], (array)$task);
				} else if ($task->taskDelayedBy > 20 && $task->taskDelayedBy <= 30 && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "21_30D";
					$task->color = getStatusColorDelayed("21_30D");
					array_push($data['21_30D'], (array)$task);
				} else if ($task->taskDelayedBy > 30 && $diffrenceInProgress > 0) {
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
			$data['stage_list'] = $this->CommonMdl->getResult('tbl_project_stage', $clms = '*', array('stage_status' => 1));
			// echo "<pre>";
			//print_data($data['task_data']); die;
			$this->load->view('StageWiseTaskDelayed', $data);
		} else {
			redirect('/dashboard/dashboardreporting');
		}
	}
	public function TrackWiseTaskDelayed()
	{
		$task_status = $this->uri->segment(3);
		$project_id = $this->uri->segment(4);
		$requestStatus = $task_status = decrypt($task_status);
		$data = array();
		$filter_project_id = '';
		if (@$task_status != '' && $project_id != '') {
			if (isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id'] != '') {
				$filter_project_id = $_SESSION['filter_project_id'];
			}
			$data['task_color'] = '#556ee6';
			if ($filter_project_id != "") {
				$cond = ["project_task_parent_id" => 0, "project_id" => $filter_project_id, "task_delete_status" => "no"];
			} else {
				$cond = ["project_task_parent_id" => 0, "project_id" => $project_id, "task_delete_status" => "no"];
			}
			//print_data($cond);
			$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*', $cond);
			$data['projectT'] = $this->CommonMdl->getRow('tbl_project', '*', ['project_id' => $project_id]);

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
				if ($daysDiffWithEndDate) {
					$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
				}
				$requiredPercentage = $dataS['totalWeightageActivityProgressRequired'];
				$task->requiredPercentage = $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
				$task->diffrenceInProgress = $diffrenceInProgress = round(($requiredPercentage - $task->progress), 2);
				$daysDelayedOrBefore = 0;
				if ($percentageRequiredInOneDay) {
					$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
				}
				$taskDelayedBy = 0;
				if ($daysDelayedOrBefore > 0) {
					$delayedByLabel = "Delayed by :";
					$taskDelayedBy = $daysDelayedOrBefore;
					$unit = " days";
				} else {
					$delayedByLabel = "Ahead by :";
					$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
					$unit = " days";
				}
				$task->taskDelayedBy = $taskDelayedBy;
				if ($task->taskDelayedBy > 0 && $task->taskDelayedBy <= 5 && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "1_5D";
					$task->color = getStatusColorDelayed("1_5D");
					array_push($data['1_5D'], (array)$task);
				} else if ($task->taskDelayedBy > 5 && $task->taskDelayedBy <= 10 && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "6_10D";
					$task->color = getStatusColorDelayed("6_10D");
					array_push($data['6_10D'], (array)$task);
				} else if ($task->taskDelayedBy > 10 && $task->taskDelayedBy <= 20 && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "11_20D";
					$task->color = getStatusColorDelayed("11_20D");
					array_push($data['11_20D'], (array)$task);
				} else if ($task->taskDelayedBy > 20 && $task->taskDelayedBy <= 30 && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "21_30D";
					$task->color = getStatusColorDelayed("21_30D");
					array_push($data['21_30D'], (array)$task);
				} else if ($task->taskDelayedBy > 30 && $diffrenceInProgress > 0) {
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
			$data['track_list'] = $this->CommonMdl->getResult('tbl_project_track', $clms = '*', array('project_id' => $project_id));
			// echo "<pre>";
			// print_r($data); die;
			$this->load->view('DashboardTrackDelayed', $data);
		} else {
			redirect('/dashboard/dashboardreporting');
		}
	}


	public function DashboardReportingAjaxReq()
	{
		$data = array();
		$project_id = trim($this->input->post('project_id'));
		unset($_SESSION['SEP_CASE']);
		if ($project_id != '') {
			$_SESSION['filter_project_id'] = $project_id;
			## PHYSICAL PROGRESS
			$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*', ["project_task_parent_id" => 0, "project_id" => $project_id, "task_delete_status" => "no"]);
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
				if ($daysDiffWithEndDate) {
					$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
				}
				$requiredPercentage = $dataS['totalWeightageActivityProgressRequired'];
				$task->requiredPercentage = $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
				$task->diffrenceInProgress = $diffrenceInProgress = round(($requiredPercentage - $task->progress), 2);
				$daysDelayedOrBefore = 0;
				if ($percentageRequiredInOneDay) {
					$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
				}
				$taskDelayedBy = 0;
				if ($daysDelayedOrBefore > 0) {
					$delayedByLabel = "Delayed by :";
					$taskDelayedBy = $daysDelayedOrBefore;
					$unit = " days";
				} else {
					$delayedByLabel = "Ahead by :";
					$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
					$unit = " days";
				}
				//echo json_encode($task);echo "<br/>";
				$task->taskDelayedBy = $taskDelayedBy;
				## CALCULATION OF REQUIRED %
				//print_data($task);
				$current_date = date('Y-m-d');
				if ($taskDelayedBy && $task->progress != 100 && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					array_push($delayedTaskArr, (array)$task);
				} else if ($task->progress == 100) {
					$task->currentTaskStatus = "completed";
					$task->color = getStatusColor("completed");
					array_push($completedTaskArr, (array)$task);
				} else if ($task->progress < 100 && (strtotime($task->task_end_date) < strtotime($current_date)) && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					//array_push($data['delayedTaskArr'], (array)$task);
					array_push($delayedTaskArr, (array)$task);
				} else if ($task->progress == 0 && (strtotime($task->task_start_date) > strtotime($current_date))) {
					$task->currentTaskStatus = "notstart";
					$task->color = getStatusColor("notstart");
					array_push($not_startedTaskArr, (array)$task);
				} else if ($task->progress < 100 && (strtotime($task->task_end_date) >= strtotime($current_date))) {
					$task->currentTaskStatus = "ontime";
					$task->color = getStatusColor("ontime");
					if ($dataS['isCriticalDelay']) {
						$task->currentTaskStatus = "delayed";
						$task->color = getStatusColor("delayed");
						array_push($delayedTaskArrCritical, (array)$task);
					} else {
						array_push($on_timeTaskArr, (array)$task);
					}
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
			$delayedCritical = count($delayedTaskArrCritical);

			$graphData = array();
			## push not started task data
			$baseUrl = base_url('dashboard/projectreportingtimeline/');

			$percentage_Completed = ($totalTask) ? round(($not_startedTask / $totalTask) * 100) : 0;
			$name = 'Not Started ' . $not_startedTask;
			$total = $not_startedTask;
			$completed = array(
				'name' => $name,
				'total1' => $totalTask,
				'y' => $percentage_Completed,
				'url' => $baseUrl . 'notstart',
				'total_records' => "<b>Total not started task: " . $total . "</b>",
				'total_records_current' => $total,
				'color' => "#a7a7a7"
			);
			array_push($graphData, $completed);

			$percentage_Completed = ($totalTask) ? round(($on_timeTask / $totalTask) * 100) : 0;
			$name = 'On Time ' . $on_timeTask;
			$total = $on_timeTask;
			$completed = array(
				'name' => $name,
				'total1' => $totalTask,
				'y' => $percentage_Completed,
				'url' => $baseUrl . 'ontime',
				'total_records' => "<b>Total on time task: " . $total . "</b>",
				'total_records_current' => $total,
				'color' => "#546de4"
			);
			array_push($graphData, $completed);


			$percentage_Completed = ($totalTask) ? round(($delayedTask / $totalTask) * 100) : 0;
			$name = 'Progress Delayed ' . $delayedTask;
			$total = $delayedTask;
			$delayed = array(
				'name' => $name,
				'total1' => $totalTask,
				'y' => $percentage_Completed,
				'url' => $baseUrl . 'delayed',
				'total_records' => "<b>Total delayed : " . $total . "</b>",
				'total_records_current' => $total,
				'color' => "#fa6f57"
			);
			array_push($graphData, $delayed);

			$percentage_Completed = ($totalTask) ? round(($completedTask / $totalTask) * 100) : 0;
			$name = 'Completed ' . $completedTask;
			$total = $completedTask;
			$completed = array(
				'name' => $name,
				'total1' => $totalTask,
				'y' => $percentage_Completed,
				'url' => $baseUrl . 'completed',
				'total_records' => "<b>Total completed : " . $total . "</b>",
				'total_records_current' => $total,
				'color' => "#8eb15a"
			);
			array_push($graphData, $completed);

			## CRITICAL DELAYED
			$percentage_Completed = ($totalTask) ? round(($delayedCritical / $totalTask) * 100) : 0;
			$name = 'Critical Delayed ' . $delayedCritical;
			$total = $delayedCritical;
			$delayed = array(
				'name' => $name,
				'total1' => $totalTask,
				'y' => $percentage_Completed,
				'url' => $baseUrl . 'delayed',
				'total_records' => "<b>Total Critical : " . $total . "</b>",
				'total_records_current' => $total,
				'color' => "#de703c"
			);
			array_push($graphData, $delayed);
			## CRITICAL DELAYED
			//$graphRecords = json_encode($graphData);
			$data['totalTask'] = $totalTask;
			$data['graphRecords'] = $graphData;
			## PHYSICAL PROGRESS

			## LAST MODIFIED ACTIVITY IMAGES 
			$activity_limit = 20;
			$data['activity_image_slider'] =  $this->DashboardActivityImageSlider($project_id, $activity_limit);
			// print_data($data['activity_image_slider']);
			$condArr['project_ids'] = array($project_id);
			$data['activity_video_slider'] =  $this->DashboardActivityVideoSlider($condArr);

			$data['last_modified_activity_count'] =  count($this->CommonMdl->getLastUpdateImgtwoactivity($project_id, $activity_limit));
			## LAST MODIFIED ACTIVITY IMAGES
			##BOX TASK-ACTIVITY COUNT
			//print_data($graphData);
			$box['taskArr'] = $graphData;
			$box['box_task_activity'] = $this->TotalActivityCountAjax($project_id);
			$box['box_task_activity_critical'] = $this->TotalActivityCountAjaxCritical($project_id);
			// $box['activity_details']=$graphData
			$data['box_task_activity'] = $this->load->view('ajax/DashboardBoxAjax', $box, true);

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
				if ($lastModifiedInDays <= 1) {
					$activity->currentTaskStatus = "LAST24";
					$activity->color = getStatusColorModified("completed");
					array_push($data['LAST24'], (array)$activity);
				} else if ($lastModifiedInDays > 1 && $lastModifiedInDays <= 7) {
					$activity->currentTaskStatus = "LAST7";
					$activity->color = getStatusColorModified("LAST7");
					array_push($data['LAST7'], (array)$activity);
				} else if ($lastModifiedInDays > 7 && $lastModifiedInDays <= 15) {
					$activity->currentTaskStatus = "LAST15";
					$activity->color = getStatusColorModified("LAST15");
					//array_push($data['delayedTaskArr'], (array)$task);
					array_push($data['LAST15'], (array)$activity);
				} else if ($lastModifiedInDays > 15 && $lastModifiedInDays <= 30) {
					$activity->currentTaskStatus = "LAST30";
					$activity->color = getStatusColorModified("LAST30");
					array_push($data['LAST30'], (array)$activity);
				} else if ($lastModifiedInDays > 30) {
					$activity->currentTaskStatus = "LAST30PLUS";
					$activity->color = getStatusColorModified("LAST30PLUS");
					array_push($data['LAST30PLUS'], (array)$activity);
				}
			}
			$data['lastModifiedInDays'] = array();
			$percentagePro = ['name' => "In Last 24 Hours", 'y' => count($data['LAST24']), 'color' => getStatusColorModified("LAST24"), 'url' => base_url("dashboard/projectwisetaskmodified/" . encrypt('LAST24'))];
			array_push($data['lastModifiedInDays'], $percentagePro);
			$percentagePro = ['name' => "In Last 2 to 7 Days", 'y' => count($data['LAST7']), 'color' => getStatusColorModified("LAST7"),  'url' => base_url("dashboard/projectwisetaskmodified/" . encrypt('LAST7'))];
			array_push($data['lastModifiedInDays'], $percentagePro);
			$percentagePro = ['name' => "In Last 8 to 15 Days", 'y' => count($data['LAST15']), 'color' => getStatusColorModified("LAST15"), 'url' => base_url("dashboard/projectwisetaskmodified/" . encrypt('LAST15'))];
			array_push($data['lastModifiedInDays'], $percentagePro);
			$percentagePro = ['name' => "In Last 16 to 30 Days", 'y' => count($data['LAST30']), 'color' => getStatusColorModified("LAST30"), 'url' => base_url("dashboard/projectwisetaskmodified/" . encrypt('LAST30'))];
			array_push($data['lastModifiedInDays'], $percentagePro);
			$percentagePro = ['name' => "More Than 30 Days", 'y' => count($data['LAST30PLUS']), 'color' => getStatusColorModified("LAST30PLUS"), 'url' => base_url("dashboard/projectwisetaskmodified/" . encrypt('LAST30PLUS'))];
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
				if ($daysDiffWithEndDate) {
					$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
				}
				$requiredPercentage = $dataS['totalWeightageActivityProgressRequired'];
				$task->requiredPercentage = $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
				$task->diffrenceInProgress = $diffrenceInProgress = round(($requiredPercentage - $task->progress), 2);
				$daysDelayedOrBefore = 0;
				if ($percentageRequiredInOneDay) {
					$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
				}
				$taskDelayedBy = 0;
				if ($daysDelayedOrBefore > 0) {
					$delayedByLabel = "Delayed by :";
					$taskDelayedBy = $daysDelayedOrBefore;
					$unit = " days";
				} else {
					$delayedByLabel = "Ahead by :";
					$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
					$unit = " days";
				}
				$task->taskDelayedBy = $taskDelayedBy;
				if ($task->taskDelayedBy > 0 && $task->taskDelayedBy <= 5 && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "1_5D";
					$task->color = getStatusColorDelayed("1_5D");
					array_push($data['1_5D'], (array)$task);
				} else if ($task->taskDelayedBy > 5 && $task->taskDelayedBy <= 10 && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "6_10D";
					$task->color = getStatusColorDelayed("6_10D");
					array_push($data['6_10D'], (array)$task);
				} else if ($task->taskDelayedBy > 10 && $task->taskDelayedBy <= 20 && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "11_20D";
					$task->color = getStatusColorDelayed("11_20D");
					array_push($data['11_20D'], (array)$task);
				} else if ($task->taskDelayedBy > 20 && $task->taskDelayedBy <= 30 && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "21_30D";
					$task->color = getStatusColorDelayed("21_30D");
					array_push($data['21_30D'], (array)$task);
				} else if ($task->taskDelayedBy > 30 && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "30_PLUSD";
					$task->color = getStatusColorDelayed("30_PLUSD");
					array_push($data['30_PLUSD'], (array)$task);
				}
			}

			$data['delayedPro'] = array();
			$delayedPro = ['name' => "By 1 to 5 Days", 'y' => count($data['1_5D']), 'color' => getStatusColorDelayed("1_5D"), 'url' => base_url("dashboard/projectwisetaskdelayedtimeline/" . encrypt('1_5D'))];
			array_push($data['delayedPro'], $delayedPro);
			$delayedPro = ['name' => "By 6 to 10 Days", 'y' => count($data['6_10D']), 'color' => getStatusColorDelayed("6_10D"),  'url' => base_url("dashboard/projectwisetaskdelayedtimeline/" . encrypt('6_10D'))];
			array_push($data['delayedPro'], $delayedPro);
			$delayedPro = ['name' => "By 11 to 20 Days", 'y' => count($data['11_20D']), 'color' => getStatusColorDelayed("11_20D"), 'url' => base_url("dashboard/projectwisetaskdelayedtimeline/" . encrypt('11_20D'))];
			array_push($data['delayedPro'], $delayedPro);
			$delayedPro = ['name' => "By 21 to 30 Days", 'y' => count($data['21_30D']), 'color' => getStatusColorDelayed("21_30D"), 'url' => base_url("dashboard/projectwisetaskdelayedtimeline/" . encrypt('21_30D'))];
			array_push($data['delayedPro'], $delayedPro);
			$delayedPro = ['name' => "More than 30 Days", 'y' => count($data['30_PLUSD']), 'color' => getStatusColorDelayed("30_PLUSD"), 'url' => base_url("dashboard/projectwisetaskdelayedtimeline/" . encrypt('30_PLUSD'))];
			array_push($data['delayedPro'], $delayedPro);
			$data['total_delayedPro'] = (count($data['1_5D']) + count($data['6_10D']) + count($data['11_20D']) + count($data['21_30D']) + count($data['30_PLUSD']));

			$box['box_track'] = $this->TotalTrackWiseSnapshot($project_id);
			$box['box_task_dependency'] = $this->TotalDependentAjax($project_id);
			$box['box_task_dependency_reverse'] = $this->TotalDependentReverseAjax($project_id);
			$box['currentProjectData'] = $this->projectPhysicalProgress($project_id);
			$data['box_task_activity'] = $this->load->view('ajax/DashboardBoxAjax', $box, true);
			## LAST MODIFIED ACTIVITY IMAGES 
			$activity_limit = 20;
			$data['activity_image_slider'] =  $this->DashboardActivityImageSlider($project_id, $activity_limit);
			// print_data($data['activity_image_slider']);
			$condArr['project_ids'] = array($project_id);
			$data['activity_video_slider'] =  $this->DashboardActivityVideoSlider($condArr);
			$data['last_modified_activity_count'] =  count($this->CommonMdl->getLastUpdateImgtwoactivity(0, $activity_limit));
			## LAST MODIFIED ACTIVITY IMAGES
			$project = $this->CommonMdl->getRow('tbl_project', '*', ['project_type' => 'cv', 'project_id' => $project_id]);
			$data1['projectPhysicalProgressFilterData'] = projectSnapshot($project);
			$data1['projects'] = $this->dependentTasks();
			//print_data($data1['projectPhysicalProgressFilterData']);
			$data['projectPhysicalProgressFilter'] = $this->load->view('ajax/AccordianAjax', $data1, true);
			$kpiData = $this->kpiData(['daysBefore' => 7, 'project_id' => $project_id]);
			$data['kpi_block'] = $this->load->view('ajax/kpiAjax', $kpiData, true);
			echo json_encode($data);
			exit;
		} else {

			$_SESSION['filter_project_id'] = '';
			unset($_SESSION['filter_project_id']);
			##BOX TASK-ACTIVITY COUNT
			$data['box_task_activity'] = '';
			##BOX TASK-ACTIVITY COUNT

			$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*', ["project_task_parent_id" => 0, "task_delete_status" => "no"]);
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
				if ($daysDiffWithEndDate) {
					$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
				}
				$requiredPercentage = $dataS['totalWeightageActivityProgressRequired'];
				$task->requiredPercentage = $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
				$task->diffrenceInProgress = $diffrenceInProgress = round(($requiredPercentage - $task->progress), 2);
				$daysDelayedOrBefore = 0;
				if ($percentageRequiredInOneDay) {
					$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
				}
				$taskDelayedBy = 0;
				if ($daysDelayedOrBefore > 0) {
					$delayedByLabel = "Delayed by :";
					$taskDelayedBy = $daysDelayedOrBefore;
					$unit = " days";
				} else {
					$delayedByLabel = "Ahead by :";
					$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
					$unit = " days";
				}
				$task->taskDelayedBy = $taskDelayedBy;
				## CALCULATION OF REQUIRED %
				//print_data($task);
				$current_date = date('Y-m-d');
				if ($taskDelayedBy && $task->progress != 100 && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					array_push($delayedTaskArr, (array)$task);
				} else if ($task->progress == 100) {
					$task->currentTaskStatus = "completed";
					$task->color = getStatusColor("completed");
					array_push($completedTaskArr, (array)$task);
				} else if ($task->progress < 100 && (strtotime($task->task_end_date) < strtotime($current_date)) && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					//array_push($data['delayedTaskArr'], (array)$task);
					array_push($delayedTaskArr, (array)$task);
				} else if ($task->progress == 0 && (strtotime($task->task_start_date) > strtotime($current_date))) {
					$task->currentTaskStatus = "notstart";
					$task->color = getStatusColor("notstart");
					array_push($not_startedTaskArr, (array)$task);
				} else if ($task->progress < 100 && (strtotime($task->task_end_date) >= strtotime($current_date))) {
					$task->currentTaskStatus = "ontime";
					$task->color = getStatusColor("ontime");

					if ($dataS['isCriticalDelay']) {
						$task->currentTaskStatus = "delayed";
						$task->color = getStatusColor("delayed");
						array_push($delayedTaskArrCritical, (array)$task);
					} else {
						array_push($on_timeTaskArr, (array)$task);
					}
				}
			}

			$totalTask = count($totalTaskArr);
			$not_startedTask = count($not_startedTaskArr);
			$on_timeTask = count($on_timeTaskArr);
			$completedTask = count($completedTaskArr);
			//$on_timeTask = ($on_timeTask-$completedTask);
			$delayedTask = count($delayedTaskArr);
			$delayedCritical = count($delayedTaskArrCritical);

			$baseUrl = base_url('dashboard/projectreportingtimeline/');
			$graphData = array();
			## push not started task data
			$percentage_Completed = round(($not_startedTask / $totalTask) * 100);
			$name = 'Not Started ' . $not_startedTask;
			$total = $not_startedTask;
			$completed = array(
				'name' => $name,
				'total1' => $totalTask,
				'y' => $percentage_Completed,
				'url' => $baseUrl . 'notstart',
				'total_records' => "<b>Total not started task: " . $total . "</b>",
				'color' => "#a7a7a7"
			);
			array_push($graphData, $completed);

			## push ontime task data
			$percentage_Completed = round(($on_timeTask / $totalTask) * 100);
			$name = 'On Time Task ' . $on_timeTask;
			$total = $on_timeTask;
			$completed = array(
				'name' => $name,
				'total1' => $totalTask,
				'y' => $percentage_Completed,
				'url' => $baseUrl . 'ontime',
				'total_records' => "<b>Total on time task: " . $total . "</b>",
				'color' => "#546de4"
			);
			array_push($graphData, $completed);


			## push delayed tasks data
			$percentage_Completed = round(($delayedTask / $totalTask) * 100);
			$name = 'Delayed Task ' . $delayedTask;
			$total = $delayedTask;
			$delayed = array(
				'name' => $name,
				'total1' => $totalTask,
				'y' => $percentage_Completed,
				'url' => $baseUrl . 'delayed',
				'total_records' => "<b>Total delayed : " . $total . "</b>",
				'color' => "#fa6f57"
			);
			array_push($graphData, $delayed);

			## push Completed task data
			$percentage_Completed = round(($completedTask / $totalTask) * 100);
			$name = 'Completed Tasks ' . $completedTask;
			$total = $completedTask;
			$completed = array(
				'name' => $name,
				'total1' => $totalTask,
				'y' => $percentage_Completed,
				'url' => $baseUrl . 'completed',
				'total_records' => "<b>Total completed : " . $total . "</b>",
				'color' => "#8eb15a"
			);
			array_push($graphData, $completed);

			$percentage_Completed = ($totalTask) ? round(($delayedCritical / $totalTask) * 100) : 0;
			$name = 'Critical Delayed ' . $delayedCritical;
			$total = $delayedCritical;
			$delayed = array(
				'name' => $name,
				'total1' => $totalTask,
				'y' => $percentage_Completed,
				'url' => $baseUrl . 'delayed',
				'total_records' => "<b>Total Critical : " . $total . "</b>",
				'total_records_current' => $total,
				'color' => "#de703c"
			);
			array_push($graphData, $delayed);
			//$graphRecords = json_encode($graphData);
			$data['totalTask'] = $totalTask;
			$data['graphRecords'] = $graphData;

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
				if ($lastModifiedInDays <= 1) {
					$task->currentTaskStatus = "LAST24";
					$task->color = getStatusColorModified("completed");
					array_push($data['LAST24'], (array)$activity);
				} else if ($lastModifiedInDays > 1 && $lastModifiedInDays <= 7) {
					$task->currentTaskStatus = "LAST7";
					$task->color = getStatusColorModified("LAST7");
					array_push($data['LAST7'], (array)$activity);
				} else if ($lastModifiedInDays > 7 && $lastModifiedInDays <= 15) {
					$task->currentTaskStatus = "LAST15";
					$task->color = getStatusColorModified("LAST15");
					//array_push($data['delayedTaskArr'], (array)$task);
					array_push($data['LAST15'], (array)$activity);
				} else if ($lastModifiedInDays > 15 && $lastModifiedInDays <= 30) {
					$task->currentTaskStatus = "LAST30";
					$task->color = getStatusColorModified("LAST30");
					array_push($data['LAST30'], (array)$activity);
				} else if ($lastModifiedInDays > 30) {
					$task->currentTaskStatus = "LAST30PLUS";
					$task->color = getStatusColorModified("LAST30PLUS");
					array_push($data['LAST30PLUS'], (array)$activity);
				}
			}
			$data['lastModifiedInDays'] = array();
			$data['total_activites'] = count($data['total_activites']);
			$percentagePro = ['name' => "In Last 24 Hours", 'y' => count($data['LAST24']), 'color' => getStatusColorModified("LAST24"), 'url' => base_url("dashboard/projectwisetaskmodified/" . encrypt('LAST24')), 'total' => $data['total_activites']];
			array_push($data['lastModifiedInDays'], $percentagePro);
			$percentagePro = ['name' => "In Last 7 Days", 'y' => count($data['LAST7']), 'color' => getStatusColorModified("LAST7"),  'url' => base_url("dashboard/projectwisetaskmodified/" . encrypt('LAST7')), 'total' => $data['total_activites']];
			array_push($data['lastModifiedInDays'], $percentagePro);
			$percentagePro = ['name' => "In Last 15 Days", 'y' => count($data['LAST15']), 'color' => getStatusColorModified("LAST15"), 'url' => base_url("dashboard/projectwisetaskmodified/" . encrypt('LAST15')), 'total' => $data['total_activites']];
			array_push($data['lastModifiedInDays'], $percentagePro);
			$percentagePro = ['name' => "In Last 30 Days", 'y' => count($data['LAST30']), 'color' => getStatusColorModified("LAST30"), 'url' => base_url("dashboard/projectwisetaskmodified/" . encrypt('LAST30')), 'total' => $data['total_activites']];
			array_push($data['lastModifiedInDays'], $percentagePro);
			$percentagePro = ['name' => "More Than 30 Days", 'y' => count($data['LAST30PLUS']), 'color' => getStatusColorModified("LAST30PLUS"), 'url' => base_url("dashboard/projectwisetaskmodified/" . encrypt('LAST30PLUS')), 'total' => $data['total_activites']];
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
				if ($daysDiffWithEndDate) {
					$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
				}
				$requiredPercentage = $dataS['totalWeightageActivityProgressRequired'];
				$task->requiredPercentage = $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
				$task->diffrenceInProgress = $diffrenceInProgress = round(($requiredPercentage - $task->progress), 2);
				$daysDelayedOrBefore = 0;
				if ($percentageRequiredInOneDay) {
					$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
				}
				$taskDelayedBy = 0;
				if ($daysDelayedOrBefore > 0) {
					$delayedByLabel = "Delayed by :";
					$taskDelayedBy = $daysDelayedOrBefore;
					$unit = " days";
				} else {
					$delayedByLabel = "Ahead by :";
					$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
					$unit = " days";
				}
				$task->taskDelayedBy = $taskDelayedBy;
				if ($task->taskDelayedBy > 0 && $task->taskDelayedBy <= 5 && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "1_5D";
					$task->color = getStatusColorDelayed("1_5D");
					array_push($data['1_5D'], (array)$task);
				} else if ($task->taskDelayedBy > 5 && $task->taskDelayedBy <= 10 && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "6_10D";
					$task->color = getStatusColorDelayed("6_10D");
					array_push($data['6_10D'], (array)$task);
				} else if ($task->taskDelayedBy > 10 && $task->taskDelayedBy <= 20 && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "11_20D";
					$task->color = getStatusColorDelayed("11_20D");
					array_push($data['11_20D'], (array)$task);
				} else if ($task->taskDelayedBy > 20 && $task->taskDelayedBy <= 30 && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "21_30D";
					$task->color = getStatusColorDelayed("21_30D");
					array_push($data['21_30D'], (array)$task);
				} else if ($task->taskDelayedBy > 30 && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "30_PLUSD";
					$task->color = getStatusColorDelayed("30_PLUSD");
					array_push($data['30_PLUSD'], (array)$task);
				}
			}

			$data['delayedPro'] = array();
			$delayedPro = ['name' => "By 1 to 5 Days", 'y' => count($data['1_5D']), 'color' => getStatusColorDelayed("1_5D"), 'url' => base_url("dashboard/projectwisetaskdelayedtimeline/" . encrypt('1_5D'))];
			array_push($data['delayedPro'], $delayedPro);
			$delayedPro = ['name' => "By 6 to 10 Days", 'y' => count($data['6_10D']), 'color' => getStatusColorDelayed("6_10D"),  'url' => base_url("dashboard/projectwisetaskdelayedtimeline/" . encrypt('6_10D'))];
			array_push($data['delayedPro'], $delayedPro);
			$delayedPro = ['name' => "By 11 to 20 Days", 'y' => count($data['11_20D']), 'color' => getStatusColorDelayed("11_20D"), 'url' => base_url("dashboard/projectwisetaskdelayedtimeline/" . encrypt('11_20D'))];
			array_push($data['delayedPro'], $delayedPro);
			$delayedPro = ['name' => "By 21 to 30 Days", 'y' => count($data['21_30D']), 'color' => getStatusColorDelayed("21_30D"), 'url' => base_url("dashboard/projectwisetaskdelayedtimeline/" . encrypt('21_30D'))];
			array_push($data['delayedPro'], $delayedPro);
			$delayedPro = ['name' => "More than 30 Days", 'y' => count($data['30_PLUSD']), 'color' => getStatusColorDelayed("30_PLUSD"), 'url' => base_url("dashboard/projectwisetaskdelayedtimeline/" . encrypt('30_PLUSD'))];
			array_push($data['delayedPro'], $delayedPro);
			$data['total_delayedPro'] = (count($data['1_5D']) + count($data['6_10D']) + count($data['11_20D']) + count($data['21_30D']) + count($data['30_PLUSD']));


			$activity_limit = 20;
			$data['activity_image_slider'] =  $this->DashboardActivityImageSlider(0, $activity_limit);
			$condArr['project_ids'] = array(0);
			$data['activity_video_slider'] =  $this->DashboardActivityVideoSlider($condArr);
			// print_data($data['activity_image_slider']);
			$data['last_modified_activity_count'] =  count($this->CommonMdl->getLastUpdateImgtwoactivity(0, $activity_limit));
			## LAST MODIFIED ACTIVITY IMAGES
			$data['kpi_block'] = '';
			echo json_encode($data);
			exit;
		}
	}
	public function kpi()
	{
		$final['progress_kpi'] = "Progress Highlights";
		$type = $this->uri->segment(3);
		$data['daysBefore'] = $numberOfDaysBefore = $this->uri->segment(4);
		$data['project_id'] = $project_id = $this->uri->segment(5);
		$current_date = date('Y-m-d');
		$dateBackNDays = date('Y-m-d', strtotime('-' . $numberOfDaysBefore . ' days'));
		$projectN = $this->CommonMdl->getRow('tbl_project', '*', ['project_id' => $project_id]);
		$final['project_title'] = $projectN->project_title;
		if ($type == 1) {
			$final['type_name'] = 'Activity started in last ' . $numberOfDaysBefore . ' days';
			## ACTIVITY STARTED IN LAST N DAYS
			$sql = "SELECT * FROM tbl_project_task_activity_log WHERE project_id ='" . $project_id . "' and ((date(created_on) > '" . $dateBackNDays . "' and date(created_on) <= '" . $current_date . "') and activity_progress>0) and activity_delete_status='no' group by project_task_activity_id ORDER by activity_log_id";
			$records = $this->CustomMdl->rawQuery($sql);
			$final['records'] = [];
			foreach ($records as $key => $record) {
				$record = (object)$record;

				$sql = "SELECT * FROM tbl_project_task_activity_log WHERE project_task_activity_id ='" . $record->project_task_activity_id . "' and ((date(created_on) <= '" . $dateBackNDays . "') and activity_progress>0) and activity_delete_status='no'";
				$data = $this->CustomMdl->rawQuery($sql);
				if (!empty($data)) {
					continue;
				}
				$sql = "SELECT * FROM tbl_project_task_activity_log WHERE project_task_activity_id ='" . $record->project_task_activity_id . "' and activity_delete_status='no' ORDER by activity_log_id DESC limit 1";
				$data = $this->CustomMdl->rawQuery($sql);
				if (!empty($data)) {
					//print_data($data);
					$record->activity_progress = $data[0]['activity_progress'];
				}
				$activity = json_decode(activitySnapshot($record));
				$_SESSION['task_titles'] = array();
				$parents = $this->CustomMdl->allParentNames($record->project_task_id);
				$parents = array_reverse($parents);
				$parentNames = "";
				foreach ($parents as $key3 => $value) {
					$connector = " -> ";
					$parentNames = ($parentNames != "") ? $parentNames . $connector . $value : $value;
				}
				$activity->path =  $parentNames;
				if ($record->project_track_id) {
					$project = $this->CommonMdl->getRow('tbl_project_track', '*', ['project_track_id' => $record->project_track_id]);
					if (!empty($project)) {
						$activity->track_title =  $project->project_track_title;
					}
				}
				$stage = $this->CommonMdl->getRow('tbl_project_stage', '*', ['project_stage_id' => $record->project_stage_id]);
				$activity->stage_title =  $stage->stage_name;
				$activity->delayedByLabel = str_replace(':', '', $activity->delayedByLabel);
				array_push($final['records'], $activity);
			}
			## ACTIVITY STARTED IN LAST N DAYS
		}

		if ($type == 2) {
			$final['type_name'] = 'Activity scheduled but not started in last ' . $numberOfDaysBefore . ' days';
			## ACTIVITY SCHEDULED BUT NOT STARTED IN LAST N DAYS
			$sql = "SELECT * FROM tbl_project_task_activity WHERE project_id ='" . $project_id . "' and date(activity_start_date) > '" . $dateBackNDays . "' and date(activity_start_date) <= '" . $current_date . "' and activity_delete_status='no' and activity_progress='0'";
			$records = $this->CustomMdl->rawQuery($sql);
			$final['records'] = [];
			foreach ($records as $key => $record) {
				$record = (object)$record;
				$activity = json_decode(activitySnapshot($record));
				$_SESSION['task_titles'] = array();
				$parents = $this->CustomMdl->allParentNames($record->project_task_id);
				$parents = array_reverse($parents);
				$parentNames = "";
				foreach ($parents as $key3 => $value) {
					$connector = " -> ";
					$parentNames = ($parentNames != "") ? $parentNames . $connector . $value : $value;
				}
				$activity->path =  $parentNames;
				if ($record->project_track_id) {
					$project = $this->CommonMdl->getRow('tbl_project_track', '*', ['project_track_id' => $record->project_track_id]);
					if (!empty($project)) {
						$activity->track_title =  $project->project_track_title;
					}
				}
				$stage = $this->CommonMdl->getRow('tbl_project_stage', '*', ['project_stage_id' => $record->project_stage_id]);
				$activity->stage_title =  $stage->stage_name;
				$activity->delayedByLabel = str_replace(':', '', $activity->delayedByLabel);
				array_push($final['records'], $activity);
			}
			## ACTIVITY SCHEDULED BUT NOT STARTED IN LAST N DAYS
		}

		if ($type == 3) {
			## ACTIVITY DELAYED MORE THAN  N DAYS
			$final['type_name'] = 'Activity delayed from more than ' . $numberOfDaysBefore . ' days';
			$sql = "SELECT * FROM tbl_project_task_activity WHERE project_id ='" . $project_id . "' and activity_delete_status='no'";
			$records = $this->CustomMdl->rawQuery($sql);
			$delayedActivity = [];
			foreach ($records as $key => $activity) {
				$snapshot = json_decode(activitySnapshot((object)$activity));
				if ($snapshot->status == 'delayed' && $snapshot->taskDelayedBy > $numberOfDaysBefore) {
					array_push($delayedActivity, $snapshot);
				}
			}
			$final['records'] = [];
			foreach ($delayedActivity as $key => $record) {
				$record = (object)$record;
				$activity = json_decode(activitySnapshot($record));
				$_SESSION['task_titles'] = array();
				$parents = $this->CustomMdl->allParentNames($record->project_task_id);
				$parents = array_reverse($parents);
				$parentNames = "";
				foreach ($parents as $key3 => $value) {
					$connector = " -> ";
					$parentNames = ($parentNames != "") ? $parentNames . $connector . $value : $value;
				}
				$activity->path =  $parentNames;
				if ($record->project_track_id) {
					$project = $this->CommonMdl->getRow('tbl_project_track', '*', ['project_track_id' => $record->project_track_id]);
					if (!empty($project)) {
						$activity->track_title =  $project->project_track_title;
					}
				}
				$stage = $this->CommonMdl->getRow('tbl_project_stage', '*', ['project_stage_id' => $record->project_stage_id]);
				$activity->stage_title =  $stage->stage_name;
				$activity->delayedByLabel = str_replace(':', '', $activity->delayedByLabel);
				array_push($final['records'], $activity);
			}
			## ACTIVITY DELAYED MORE THAN  N DAYS
		}

		if ($type == 4 || $type == 5) {

			## ACTIVITY MOVED FROM DELAYED TO ON TIME AND VICE VERCA
			$delayedToOntime = [];
			$onTimeToDelayed = [];
			$sql = "SELECT * FROM tbl_project_task_activity WHERE project_id ='" . $project_id . "'";
			$records = $this->CustomMdl->rawQuery($sql);
			foreach ($records as $activity) {
				$snapshot = json_decode(activitySnapshot((object)$activity));
				if ($snapshot->status == 'ontime') {
					$sqll = "SELECT project_task_activity_id, activity_start_date, activity_end_date, activity_progress,other_details,created_on FROM tbl_project_task_activity_log WHERE project_id ='" . $project_id . "' and project_task_activity_id='" . $snapshot->project_task_activity_id . "' and created_on > '" . $dateBackNDays . "' order by project_task_activity_id desc";
					$recordsl = $this->CustomMdl->rawQuery($sqll);
					foreach ($recordsl as $resL) {
						$actiL = (object)$resL;
						$actiL->other_details = json_decode($actiL->other_details);
						if (empty($actiL->other_details)) {
							$recordsLL = json_decode(activitySnapshot($actiL));
						} else {
							$recordsLL = new stdClass();
							$recordsLL->status = $actiL->other_details->status;
						}
						if ($recordsLL->status == 'delayed') {
							$snapshot->logdate = $actiL->created_on;
							$snapshot->logstatus = $recordsLL->status;
							array_push($delayedToOntime, $snapshot);
							break;
						}
					}
				}
				if ($snapshot->status == 'delayed') {
					$sqll = "SELECT project_task_activity_id, activity_start_date, activity_end_date, activity_progress,other_details,created_on FROM tbl_project_task_activity_log WHERE project_id ='" . $project_id . "' and project_task_activity_id='" . $snapshot->project_task_activity_id . "' and created_on > '" . $dateBackNDays . "'";
					$recordsl = $this->CustomMdl->rawQuery($sqll);
					foreach ($recordsl as $resL) {
						$actiL = (object)$resL;
						$actiL->other_details = json_decode($actiL->other_details);
						if (empty($actiL->other_details)) {
							$recordsLL = json_decode(activitySnapshot($actiL));
						} else {
							$recordsLL = new stdClass();
							$recordsLL->status = $actiL->other_details->status;
						}
						if ($recordsLL->status == 'ontime') {
							$snapshot->logdate = $actiL->created_on;
							$snapshot->logstatus = $recordsLL->status;
							array_push($onTimeToDelayed, $snapshot);
							break;
						}
					}
				}
			}
			//print_data($delayedToOntime);
			if ($type == 4) {
				// $final['records'] = $delayedToOntime;
				$final['type_name'] = 'Activity moved from delayed to ontime in last ' . $numberOfDaysBefore . ' days';
				$final['records'] = [];
				foreach ($delayedToOntime as $key => $record) {
					$record = (object)$record;
					$activity = json_decode(activitySnapshot($record));
					$_SESSION['task_titles'] = array();
					$parents = $this->CustomMdl->allParentNames($record->project_task_id);
					$parents = array_reverse($parents);
					$parentNames = "";
					foreach ($parents as $key3 => $value) {
						$connector = " -> ";
						$parentNames = ($parentNames != "") ? $parentNames . $connector . $value : $value;
					}
					$activity->path =  $parentNames;
					if ($record->project_track_id) {
						$project = $this->CommonMdl->getRow('tbl_project_track', '*', ['project_track_id' => $record->project_track_id]);
						if (!empty($project)) {
							$activity->track_title =  $project->project_track_title;
						}
					}
					$stage = $this->CommonMdl->getRow('tbl_project_stage', '*', ['project_stage_id' => $record->project_stage_id]);
					$activity->stage_title =  $stage->stage_name;
					$activity->delayedByLabel = str_replace(':', '', $activity->delayedByLabel);
					array_push($final['records'], $activity);
				}
			} else {
				$final['type_name'] = 'Activity moved from ontime to delayed in last ' . $numberOfDaysBefore . ' days';
				//$final['records'] = $onTimeToDelayed;
				$final['records'] = [];
				foreach ($onTimeToDelayed as $key => $record) {
					$record = (object)$record;
					$activity = json_decode(activitySnapshot($record));
					$_SESSION['task_titles'] = array();
					$parents = $this->CustomMdl->allParentNames($record->project_task_id);
					$parents = array_reverse($parents);
					$parentNames = "";
					foreach ($parents as $key3 => $value) {
						$connector = " -> ";
						$parentNames = ($parentNames != "") ? $parentNames . $connector . $value : $value;
					}
					$activity->path =  $parentNames;
					if ($record->project_track_id) {
						$project = $this->CommonMdl->getRow('tbl_project_track', '*', ['project_track_id' => $record->project_track_id]);
						if (!empty($project)) {
							$activity->track_title =  $project->project_track_title;
						}
					}
					$stage = $this->CommonMdl->getRow('tbl_project_stage', '*', ['project_stage_id' => $record->project_stage_id]);
					$activity->stage_title =  $stage->stage_name;
					$activity->delayedByLabel = str_replace(':', '', $activity->delayedByLabel);
					array_push($final['records'], $activity);
				}
			}
			## ACTIVITY MOVED FROM DELAYED TO ON TIME AND VICE VERCA
		}

		if ($type == 6) {
			$final['type_name'] = 'Change request in last ' . $numberOfDaysBefore . ' days';
			## CHENGE REQUEST IN LAST N DAYS
			$sql = "SELECT * FROM tbl_notification WHERE project_id ='" . $project_id . "' and timeline_status !='void' and date(created_on) >'" . $dateBackNDays . "'";
			$records = $this->CustomMdl->rawQuery($sql);
			$final['records'] = [];
			foreach ($records as $key => $record) {
				$record = (object)$record;
				$timeline = $this->CommonMdl->getRow('tbl_timeline_approval', '*', ['timeline_approval_id' => $record->timeline_approval_id]);
				$record->timeline = $timeline;
				$project = $this->CommonMdl->getRow('tbl_user', '*', ['user_id' => $record->created_by]);
				if (!empty($project)) {
					$record->timeline->created_by =  $project->user_full_name;
				}
				array_push($final['records'], $record);
			}
			//print_data($final);
			## CHENGE REQUEST IN LAST N DAYS
		}
		if ($type == 7) {
			$final['type_name'] = 'Open delayed ticket';
			## OPEN DELAYED TICKETS
			$sql = "SELECT * FROM tbl_tts_task WHERE project_id ='" . $project_id . "' and tts_task_status_id=2 and tts_task_delete_status='no'";
			$records = $this->CustomMdl->rawQuery($sql);
			$final['records'] = [];
			foreach ($records as $key => $record) {
				$record = (object)$record;
				$project = $this->CommonMdl->getRow('tbl_user', '*', ['user_id' => $record->tts_task_assigned_to]);
				if (!empty($project)) {
					$record->tts_task_assigned_to =  $project->user_full_name;
				}
				$project = $this->CommonMdl->getRow('tbl_user', '*', ['user_id' => $record->created_by]);
				if (!empty($project)) {
					$record->created_by =  $project->user_full_name;
				}
				if ($record->project_task_id) {
					$project = $this->CommonMdl->getRow('tbl_project_task', '*', ['project_task_id' => $record->project_task_id]);
					if (!empty($project)) {
						$record->task_title =  $project->task_title;
					}
				}

				if ($record->project_track_id) {
					$project = $this->CommonMdl->getRow('tbl_project_track', '*', ['project_track_id' => $record->project_track_id]);
					if (!empty($project)) {
						$record->track_title =  $project->project_track_title;
					}
				}
				array_push($final['records'], $record);
			}
			## OPEN DELAYED TICKETS
		}
		//print_data($final);
		$this->load->view('kpi/kpi' . $type, $final);

		## MANPOWER
		// $final['onsite'] = 0;
		// $final['offsite'] = 0;
		// $sql = "SELECT permanent as onsite,contractual as offsite FROM tbl_aqi WHERE project_id ='".$project_id."' order by aqi_id desc limit 1";
		// $records = $this->CustomMdl->rawQuery($sql);
		// if(!empty($records)){
		// 	$final['onsite'] = $records[0]['onsite'];
		// 	$final['offsite'] = $records[0]['offsite'];
		// }
		## MANPOWER
	}
	public function changeKpi()
	{
		$type = $this->input->post('type');
		$data['project_id'] = $this->input->post('project_id');
		$data['daysBefore'] = $this->input->post('daysBefore');
		$final = $this->kpiData($data);
		$final['link'] = base_url('dashboard/kpi/' . $type . '/' . $data['daysBefore'] . '/' . $data['project_id']);
		echo json_encode($final);
		exit;
	}
	public function kpiData($data)
	{
		$final['daysBefore'] = $numberOfDaysBefore = $data['daysBefore'];
		$final['project_id'] = $project_id =  $data['project_id'];
		$current_date = date('Y-m-d');
		$dateBackNDays = date('Y-m-d', strtotime('-' . $numberOfDaysBefore . ' days'));
		## ACTIVITY STARTED IN LAST N DAYS
		$sql = "SELECT * FROM tbl_project_task_activity_log WHERE project_id ='" . $project_id . "' and ((date(created_on) > '" . $dateBackNDays . "' and date(created_on) <= '" . $current_date . "') and activity_progress>0) and activity_delete_status='no' group by project_task_activity_id ORDER by activity_log_id";
		$records = $this->CustomMdl->rawQuery($sql);
		$finalCount = [];
		foreach ($records as $key => $record) {
			$record = (object)$record;

			$sql = "SELECT * FROM tbl_project_task_activity_log WHERE project_task_activity_id ='" . $record->project_task_activity_id . "' and ((date(created_on) <= '" . $dateBackNDays . "') and activity_progress>0) and activity_delete_status='no'";
			$data = $this->CustomMdl->rawQuery($sql);
			if (!empty($data)) {
				continue;
			} else {
				array_push($finalCount, $record);
			}
		}
		$final['activity_started_in_last_n_days'] = count($finalCount);
		## ACTIVITY STARTED IN LAST N DAYS

		## ACTIVITY SCHEDULED BUT NOT STARTED IN LAST N DAYS
		$sql = "SELECT * FROM tbl_project_task_activity WHERE project_id ='" . $project_id . "' and date(activity_start_date) > '" . $dateBackNDays . "' and date(activity_start_date) <= '" . $current_date . "' and activity_delete_status='no' and activity_progress='0'";
		$records = $this->CustomMdl->rawQuery($sql);
		$final['activity_scheduled_but_not_started_in_last_n_days'] = count($records);
		## ACTIVITY SCHEDULED BUT NOT STARTED IN LAST N DAYS

		## ACTIVITY DELAYED MORE THAN  N DAYS
		$sql = "SELECT * FROM tbl_project_task_activity WHERE project_id ='" . $project_id . "' and activity_delete_status='no'";
		$records = $this->CustomMdl->rawQuery($sql);
		$delayedActivity = [];
		foreach ($records as $key => $activity) {
			$snapshot = json_decode(activitySnapshot((object)$activity));
			if ($snapshot->status == 'delayed' && $snapshot->taskDelayedBy > $numberOfDaysBefore) {
				array_push($delayedActivity, $snapshot);
			}
		}
		$final['activity_delayed_by_n_days'] = count($delayedActivity);
		## ACTIVITY DELAYED MORE THAN  N DAYS

		## ACTIVITY MOVED FROM DELAYED TO ON TIME AND VICE VERCA
		$delayedToOntime = [];
		$onTimeToDelayed = [];
		$sql = "SELECT project_task_activity_id, activity_start_date, activity_end_date, activity_progress FROM tbl_project_task_activity WHERE project_id ='" . $project_id . "'";
		$records = $this->CustomMdl->rawQuery($sql);
		foreach ($records as $activity) {
			$snapshot = json_decode(activitySnapshot((object)$activity));
			if ($snapshot->status == 'ontime') {
				$sqll = "SELECT project_task_activity_id, activity_start_date, activity_end_date, activity_progress,other_details,created_on FROM tbl_project_task_activity_log WHERE project_id ='" . $project_id . "' and project_task_activity_id='" . $snapshot->project_task_activity_id . "' and created_on > '" . $dateBackNDays . "'";
				$recordsl = $this->CustomMdl->rawQuery($sqll);
				foreach ($recordsl as $resL) {
					$actiL = (object)$resL;
					$actiL->other_details = json_decode($actiL->other_details);
					if (empty($actiL->other_details)) {
						$recordsLL = json_decode(activitySnapshot($actiL));
					} else {
						$recordsLL = new stdClass();
						$recordsLL->status = $actiL->other_details->status;
					}
					if ($recordsLL->status == 'delayed') {
						$snapshot->logdate = $actiL->created_on;
						$snapshot->logstatus = $recordsLL->status;
						array_push($delayedToOntime, $snapshot);
						break;
					}
				}
			}
			if ($snapshot->status == 'delayed') {
				$sqll = "SELECT project_task_activity_id, activity_start_date, activity_end_date, activity_progress,other_details,created_on FROM tbl_project_task_activity_log WHERE project_id ='" . $project_id . "' and project_task_activity_id='" . $snapshot->project_task_activity_id . "' and created_on > '" . $dateBackNDays . "'";
				$recordsl = $this->CustomMdl->rawQuery($sqll);
				foreach ($recordsl as $resL) {
					$actiL = (object)$resL;
					$actiL->other_details = json_decode($actiL->other_details);
					if (empty($actiL->other_details)) {
						$recordsLL = json_decode(activitySnapshot($actiL));
					} else {
						$recordsLL = new stdClass();
						$recordsLL->status = $actiL->other_details->status;
					}
					if ($recordsLL->status == 'ontime') {
						$snapshot->logdate = $actiL->created_on;
						$snapshot->logstatus = $recordsLL->status;
						array_push($onTimeToDelayed, $snapshot);
						break;
					}
				}
			}
		}
		$final['activity_delayed_to_ontime_n_days'] = count($delayedToOntime);
		$final['activity_ontime_to_delayed_n_days'] = count($onTimeToDelayed);
		## ACTIVITY MOVED FROM DELAYED TO ON TIME AND VICE VERCA

		## CHENGE REQUEST IN LAST N DAYS
		$sql = "SELECT * FROM tbl_notification WHERE project_id ='" . $project_id . "' and timeline_status !='void' and date(created_on) >'" . $dateBackNDays . "'";
		$records = $this->CustomMdl->rawQuery($sql);
		$final['change_request_in_last_n_days'] = count($records);
		## CHENGE REQUEST IN LAST N DAYS

		## OPEN DELAYED TICKETS
		$sql = "SELECT * FROM tbl_tts_task WHERE project_id ='" . $project_id . "' and tts_task_status_id=2 and tts_task_delete_status='no'";
		$records = $this->CustomMdl->rawQuery($sql);
		$final['open_delayed_tickets'] = count($records);
		## OPEN DELAYED TICKETS

		## MANPOWER
		$final['onsite'] = 0;
		$final['offsite'] = 0;
		$final['permanent'] = 0;
		// $final['contractual'] =0;
		$final['skilled'] = 0;
		$final['unskilled'] = 0;
		$final['wk0_no'] = 0;

		$final['cnd_waste'] = 0;
		$final['employment_generated'] = 0;
		$final['workforce_vaccinated'] = 0;
		$final['financial_progress'] = 0;

		$final['flyash_used'] = 0;
		$final['cement_used'] = 0;
		$final['steel_used'] = 0;
		$final['number_of_days'] = 0;

		## current week dates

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

		$tab4 = "wk4###" . $t4s . "###" . $t4e . "###" . $Y;


		## current week dates



		//$sql = "SELECT permanent as onsite,contractual as offsite FROM tbl_aqi WHERE project_id ='".$project_id."' order by aqi_id desc limit 1";
		$sql = "SELECT activity_start_date FROM tbl_project_task_activity WHERE project_id ='" . $project_id . "' and activity_delete_status='no' ORDER by activity_start_date asc limit 1";
		$startDate = $this->CustomMdl->rawQuery($sql);

		if (!empty($startDate)) {
			$days = getDaysBetween2Dates($startDate[0]['activity_start_date'], date('Y-m-d'));
			if ($days) {
				$final['number_of_days'] = $days ? $days : 0;
			}
		}

		$sql = "SELECT * FROM tbl_aqi WHERE project_id ='" . $project_id . "' AND start_day = '" . $t4s . "' AND end_day = '" . $t4e . "' AND year = '" . $Y . "' order by aqi_id desc limit 1";

		$CurrentWeekManpwerDetails = $this->CustomMdl->rawQuery($sql);

		if (!empty($CurrentWeekManpwerDetails)) {

			$final['onsite'] = ($CurrentWeekManpwerDetails[0]['onsite']) ? $CurrentWeekManpwerDetails[0]['onsite'] : 0;

			$final['offsite'] = ($CurrentWeekManpwerDetails[0]['offsite']) ? $CurrentWeekManpwerDetails[0]['offsite'] : 0;

			$final['permanent'] = ($CurrentWeekManpwerDetails[0]['permanent']) ? $CurrentWeekManpwerDetails[0]['permanent'] : 0;

			// $final['contractual'] = ($CurrentWeekManpwerDetails[0]['contractual']) ? $CurrentWeekManpwerDetails[0]['contractual'] : 0;

			$final['skilled'] = ($CurrentWeekManpwerDetails[0]['skilled']) ? $CurrentWeekManpwerDetails[0]['skilled'] : 0;

			$final['unskilled'] = ($CurrentWeekManpwerDetails[0]['unskilled']) ? $CurrentWeekManpwerDetails[0]['unskilled'] : 0;

			$final['wk0_no'] = ($CurrentWeekManpwerDetails[0]['wk0_no']) ? $CurrentWeekManpwerDetails[0]['wk0_no'] : 0;
		}


		$sql = "SELECT * FROM tbl_aqi_history WHERE project_id ='" . $project_id . "' order by id desc limit 1";

		$records = $this->CustomMdl->rawQuery($sql);
		if (!empty($records)) {

			$final['cnd_waste'] = ($records[0]['cnd_waste']) ? $records[0]['cnd_waste'] : 0;

			$final['flyash_used'] = ($records[0]['menpower']) ? $records[0]['menpower'] : 0;

			$final['cement_used'] = ($records[0]['cement_used']) ? $records[0]['cement_used'] : 0;

			$final['steel_used'] = ($records[0]['steel_used']) ? $records[0]['steel_used'] : 0;

			$final['employment_generated'] = ($records[0]['employment_generated']) ? $records[0]['employment_generated'] : 0;
			$final['workforce_vaccinated'] = ($records[0]['workforce_vaccinated']) ? $records[0]['workforce_vaccinated'] : 0;

			$final['financial_progress'] = ($records[0]['financial_progress']) ? $records[0]['financial_progress'] : 0;
		}
		## MANPOWER

		return $final;
	}
	/************* Project wise report data  *****************/
	public function ProjectReporting()
	{
		$task_status = $this->uri->segment(3);
		$data = array();
		$filter_project_id = '';
		if (isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id'] != '') {
			$filter_project_id = $_SESSION['filter_project_id'];
		}
		$data['task_color'] = '#556ee6';
		if ($filter_project_id != "") {
			$cond = ["project_task_parent_id" => 0, "project_id" => $filter_project_id, "task_delete_status" => "no"];
		} else {
			$cond = ["project_task_parent_id" => 0, "task_delete_status" => "no"];
		}
		$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*', $cond);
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
			if ($daysDiffWithEndDate) {
				$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
			}
			$requiredPercentage = $dataS['totalWeightageActivityProgressRequired'];
			$task->requiredPercentage = $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
			$task->diffrenceInProgress = $diffrenceInProgress = round(($requiredPercentage - $task->progress), 2);
			$daysDelayedOrBefore = 0;
			if ($percentageRequiredInOneDay) {
				$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;
			if ($daysDelayedOrBefore > 0) {
				$delayedByLabel = "Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days";
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
				$unit = " days";
			}
			$task->taskDelayedBy = $taskDelayedBy;
			## CALCULATION OF REQUIRED %
			//print_data($task);
			$task->taskDelayedBy = $taskDelayedBy;
			## CALCULATION OF REQUIRED %
			$current_date = date('Y-m-d');
			if ($taskDelayedBy && $task->progress != 100 && $diffrenceInProgress > 0) {
				$task->currentTaskStatus = "delayed";
				$task->color = getStatusColor("delayed");
				array_push($delayedTaskArr, (array)$task);
			} else if ($task->progress == 100) {
				$task->currentTaskStatus = "completed";
				$task->color = getStatusColor("completed");
				array_push($completedTaskArr, (array)$task);
			} else if ($task->progress < 100 && (strtotime($task->task_end_date) < strtotime($current_date)) && $diffrenceInProgress > 0) {
				$task->currentTaskStatus = "delayed";
				$task->color = getStatusColor("delayed");
				array_push($delayedTaskArr, (array)$task);
			} else if ($task->progress == 0 && (strtotime($task->task_start_date) > strtotime($current_date))) {
				$task->currentTaskStatus = "notstart";
				$task->color = getStatusColor("notstart");
				array_push($not_startedTaskArr, (array)$task);
			} else if ($task->progress < 100 && (strtotime($task->task_end_date) >= strtotime($current_date))) {
				$task->currentTaskStatus = "ontime";
				$task->color = getStatusColor("ontime");
				array_push($on_timeTaskArr, (array)$task);
			}
		}
		if ($task_status == 'notstart') {
			$data['task_status'] = 'Not Started';
			$data['task_color'] = getStatusColor("notstart");
			$data['task_data'] = $not_startedTaskArr;
		}
		if ($task_status == 'ontime') {
			$data['task_status'] = 'On Time';
			$data['task_color'] = getStatusColor("ontime");
			$data['task_data'] = $on_timeTaskArr;
		}
		if ($task_status == 'completed') {
			$data['task_status'] = 'Completed';
			$data['task_color'] = getStatusColor("completed");
			$data['task_data'] = $completedTaskArr;
		}
		if ($task_status == 'delayed') {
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

	## Stage WISE  DATA
	public function StageReporting()
	{
		$task_status = $this->uri->segment(3);
		$project_id = $this->uri->segment(4);
		$filter_project_id = '';
		if (isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id'] != '') {
			$filter_project_id = $_SESSION['filter_project_id'];
		}

		if (@$task_status != '' && $project_id != '') {
			$filter_project_id = '';
			$cond = ["project_task_parent_id" => 0, 'project_id' => $project_id, "task_delete_status" => "no"];
			$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*', $cond);
			//echo "<pre>"; print_r($totalTaskArr); die;
			$data['projectT'] = $this->CommonMdl->getRow('tbl_project', '*', ['project_id' => $project_id]);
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
				if ($daysDiffWithEndDate) {
					$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
				}
				$requiredPercentage = $dataS['totalWeightageActivityProgressRequired'];
				$task->requiredPercentage = $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
				$task->diffrenceInProgress = $diffrenceInProgress = round(($requiredPercentage - $task->progress), 2);
				$daysDelayedOrBefore = 0;
				if ($percentageRequiredInOneDay) {
					$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
				}
				$taskDelayedBy = 0;
				if ($daysDelayedOrBefore > 0) {
					$delayedByLabel = "Delayed by :";
					$taskDelayedBy = $daysDelayedOrBefore;
					$unit = " days";
				} else {
					$delayedByLabel = "Ahead by :";
					$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
					$unit = " days";
				}
				$task->taskDelayedBy = $taskDelayedBy;
				$current_date = date('Y-m-d');
				if ($taskDelayedBy && $task->progress != 100 && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					array_push($delayedTaskArr, (array)$task);
				} else if ($task->progress == 100) {
					$task->currentTaskStatus = "completed";
					$task->color = getStatusColor("completed");
					array_push($completedTaskArr, (array)$task);
				} else if ($task->progress < 100 && (strtotime($task->task_end_date) < strtotime($current_date)) && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					array_push($delayedTaskArr, (array)$task);
				} else if ($task->progress == 0 && (strtotime($task->task_start_date) > strtotime($current_date))) {
					$task->currentTaskStatus = "notstart";
					$task->color = getStatusColor("notstart");
					array_push($not_startedTaskArr, (array)$task);
				} else if ($task->progress < 100 && (strtotime($task->task_end_date) >= strtotime($current_date))) {
					$task->currentTaskStatus = "ontime";
					$task->color = getStatusColor("ontime");
					array_push($on_timeTaskArr, (array)$task);
				}
			}
			//print_data($on_timeTaskArr);
			if ($task_status == 'notstart') {
				$data['task_status'] = 'Not Started';
				$data['task_color'] = getStatusColor("notstart");
				$data['task_data'] = $not_startedTaskArr;
			}
			if ($task_status == 'ontime') {
				$data['task_status'] = 'On Time';
				$data['task_color'] = getStatusColor("ontime");
				$data['task_data'] = $on_timeTaskArr;
			}
			if ($task_status == 'completed') {
				$data['task_status'] = 'Completed';
				$data['task_color'] = getStatusColor("completed");
				$data['task_data'] = $completedTaskArr;
			}
			if ($task_status == 'delayed') {
				$data['task_status'] = 'Delayed';
				$data['task_color'] = getStatusColor("delayed");
				$data['task_data'] = $delayedTaskArr;
			}

			$data['project_id'] = $project_id;
			$data['stage_list'] = $this->CommonMdl->getResult('tbl_project_stage', $clms = '*', array('stage_status' => 1));
			// echo "<pre>";
			// print_r($data); die;
			$this->load->view('DashboardStageView', $data);
		} else {
			redirect('/dashboard/dashboardreporting');
		}
	}
	## Stage WISE DATA

	/************* Track wise report data  *****************/
	public function TrackReporting()
	{
		$task_status = $this->uri->segment(3);
		$project_id = $this->uri->segment(4);
		$filter_project_id = '';
		if (isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id'] != '') {
			$filter_project_id = $_SESSION['filter_project_id'];
		}

		if (@$task_status != '' && $project_id != '') {
			$filter_project_id = '';
			$cond = ["project_task_parent_id" => 0, 'project_id' => $project_id, "task_delete_status" => "no"];
			$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*', $cond);
			//echo "<pre>"; print_r($totalTaskArr); die;
			$data['projectT'] = $this->CommonMdl->getRow('tbl_project', '*', ['project_id' => $project_id]);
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
				if ($daysDiffWithEndDate) {
					$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
				}
				$requiredPercentage = $dataS['totalWeightageActivityProgressRequired'];
				$task->requiredPercentage = $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
				$task->diffrenceInProgress = $diffrenceInProgress = round(($requiredPercentage - $task->progress), 2);
				$daysDelayedOrBefore = 0;
				if ($percentageRequiredInOneDay) {
					$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
				}
				$taskDelayedBy = 0;
				if ($daysDelayedOrBefore > 0) {
					$delayedByLabel = "Delayed by :";
					$taskDelayedBy = $daysDelayedOrBefore;
					$unit = " days";
				} else {
					$delayedByLabel = "Ahead by :";
					$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
					$unit = " days";
				}
				$task->taskDelayedBy = $taskDelayedBy;
				$current_date = date('Y-m-d');
				if ($taskDelayedBy && $task->progress != 100 && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					array_push($delayedTaskArr, (array)$task);
				} else if ($task->progress == 100) {
					$task->currentTaskStatus = "completed";
					$task->color = getStatusColor("completed");
					array_push($completedTaskArr, (array)$task);
				} else if ($task->progress < 100 && (strtotime($task->task_end_date) < strtotime($current_date)) && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					array_push($delayedTaskArr, (array)$task);
				} else if ($task->progress == 0 && (strtotime($task->task_start_date) > strtotime($current_date))) {
					$task->currentTaskStatus = "notstart";
					$task->color = getStatusColor("notstart");
					array_push($not_startedTaskArr, (array)$task);
				} else if ($task->progress < 100 && (strtotime($task->task_end_date) >= strtotime($current_date))) {
					$task->currentTaskStatus = "ontime";
					$task->color = getStatusColor("ontime");
					array_push($on_timeTaskArr, (array)$task);
				}
			}
			if ($task_status == 'notstart') {
				$data['task_status'] = 'Not Started';
				$data['task_color'] = getStatusColor("notstart");
				$data['task_data'] = $not_startedTaskArr;
			}
			if ($task_status == 'ontime') {
				$data['task_status'] = 'On Time';
				$data['task_color'] = getStatusColor("ontime");
				$data['task_data'] = $on_timeTaskArr;
			}
			if ($task_status == 'completed') {
				$data['task_status'] = 'Completed';
				$data['task_color'] = getStatusColor("completed");
				$data['task_data'] = $completedTaskArr;
			}
			if ($task_status == 'delayed') {
				$data['task_status'] = 'Delayed';
				$data['task_color'] = getStatusColor("delayed");
				$data['task_data'] = $delayedTaskArr;
			}

			$data['project_id'] = $project_id;
			$data['track_list'] = $this->CommonMdl->getResult('tbl_project_track', $clms = '*', array('project_id' => $project_id));
			// echo "<pre>";
			// print_r($data); die;
			$this->load->view('DashboardTrackView', $data);
		} else {
			redirect('/dashboard/dashboardreporting');
		}
	}
	public function TaskReporting()
	{
		$task_status_type = @$this->uri->segment(3);
		$task_ids = @$this->uri->segment(4);
		//print_data($task_ids);
		$task_ids = decrypt($task_ids);
		if ($task_ids == "" || $task_status_type == "") {
			redirect('dashboard/dashboardreporting');
		}
		## TITLE
		$data['graphType'] = @$this->uri->segment(5);
		$data['currentStatus'] = $task_status_type;

		## TRACKS
		$taskIdsData = explode(",", $task_ids);
		$projectDataT = $this->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $taskIdsData[0]));
		$data['projectTitle'] = $this->CommonMdl->getRow('tbl_project', '*', array('project_id' => $projectDataT->project_id));
		//print_data($taskIdsData);
		$data['trackFilterId'] = @$this->uri->segment(6);
		$data['trackArr'] = array();
		if (@$data['graphType'] == 'trackinfo') {
			$data['trackArr'] = $this->CommonMdl->trackListByTaskIds($taskIdsData);
		}

		if ((@$data['trackFilterId'] != '') && (is_numeric(@$data['trackFilterId']))) {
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
			$ids = '(' . implode(',', $childids) . ')';
			## TOTAL DAYS OF CHILD ITEMS
			$sql = "SELECT MAX(activity_completed_on) as completed_date FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_task_id IN " . $ids;
			$records = $this->CustomMdl->rawQuery($sql);

			$task = $this->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $id, 'task_delete_status' => 'no'));
			//echo $task->project_task_id;exit;
			$taskChild = $this->CommonMdl->getResult('tbl_project_task', 'project_task_id', array('project_task_parent_id' => $task->project_task_id, 'task_delete_status' => 'no'));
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
				// $expectedEndDateLabel = "Expected End Date :";
				// $expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' + '.$taskDelayedBy.' days'))."<br/>";
				//echo $taskData['maxDelayedBy'];exit;
				if ($taskData['maxDelayedBy'] == 0) {
					$expectedEndDateLabel = "Expected End Date :";
					$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date . ' + ' . $taskDelayedBy . ' days')) . "<br/>";
				} else {
					// $expectedEndDateLabel = "Expected End Date :";
					//$expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy'])."<br/>";
					$expectedEndDateLabel = "Expected End Date :";
					if (strtotime($task->task_end_date) < $taskData['maxDelayedBy']) {
						$expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy']) . "<br/>";
					} else {
						$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date)) . "<br/>";
					}
				}
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
				$unit = " days<br/>";
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date . ' - ' . $taskDelayedBy . ' days')) . "<br/>";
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
			} else if ($avgWeightageProgress < 100 && (strtotime($task->task_end_date) < strtotime($current_date))) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
			} else if ($avgWeightageProgress == 0 && (strtotime($task->task_start_date) > strtotime($current_date))) {
				$currentTaskStatus = "notstart";
				$color = getStatusColor("notstart");
				// $expectedEndDateLabel = "Expected End Date : ";
				// $expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date))."<br/>";
				$expectedEndDateValue = "";
				$expectedEndDateLabel = "";
			} else if ($avgWeightageProgress < 100 && (strtotime($task->task_end_date) >= strtotime($current_date))) {
				$currentTaskStatus = "ontime";
				$color = getStatusColor("ontime");
			}
			// $avgWeightageProgress;exit;
			//print_data($taskData);
			## STATUS OF TASK
			$childStatusLabel = $taskData['childStatusLabel'];
			$url = $taskData['url'];
			if ($url) {
				//print_data($taskData);
				if ($taskData['type'] == "subtask") {

					$ids =  implode(',', $childIds);
					$url = $url . "/" . encrypt($ids) . "/" . $data['graphType'];
				} else {
					$url = $url . "/" . $task->project_task_id . "/" . $data['graphType'];
				}
				//echo $url;exit;
			}
			//CHILD TASKS OR ACTIVITY
			$per = str_replace('.00', '', number_format($avgWeightageProgress, 2, '.', ''));
			$text = $per . "% (Start: " . date('M j,Y', strtotime($task->task_start_date)) . ",  End Date: " . date('M j,Y', strtotime($task->task_end_date)) . ')';
			$dataArray = array(
				"task_id" => $task->project_task_id,
				"project_id" => $task->project_id,
				"track_id" => $task->project_track_id,
				"name" => $task->task_title,
				"start" => strtotime($task->task_start_date) * 1000,
				"end" => strtotime($task->task_end_date) * 1000,
				"completed" => $avgWeightageProgress / 100,
				"text" => $text,
				"url" => $url,
				'lastModified' => ($taskData['maxUpdatedOn']) ? date('M j,Y', $taskData['maxUpdatedOn']) : 'NA',
				'weightageProgress' => round($avgWeightageProgress, 2),
				"actualProgress" => $avgWeightageProgress,
				"requiredPercentage" => $requiredPercentage,
				"diffrenceInProgress" => $diffrenceInProgress,
				"delayedByLabel" => $delayedByLabel,
				"taskDelayedBy" => $taskDelayedBy . $unit,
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
				"childStatus" => "Not Started " . count($taskData['child']['notstart']) . ", On Time " . count($taskData['child']['ontime']) . ", Delayed " . count($taskData['child']['delayed']) . ", Completed " . count($taskData['child']['completed']),
				"tts_url" => ($task->project_task_parent_id) ? 0  : base_url('tts/task/createtask?project_id=' . $task->project_id . '&track_id=' . $task->project_track_id . '&task_id=' . $task->project_task_id . '&activity_id=0')
			);
			// print_data($taskData);exit;
			array_push($taskList, $dataArray);
		}
		$data['graphData'] = $taskList;
		$data['type'] = $type;
		$this->load->view('DashboardTaskTimeline', $data);
	}



	/************* Activity wise report data  *****************/
	public function ActivityReport()
	{
		$unit = "";
		$currentid = $this->uri->segment(4);
		$taskIdsData = $currentid;
		$type = $this->uri->segment(3);
		if ($currentid == "" || $type == "") {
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
		$activities = $this->CommonMdl->getResult('tbl_project_task_activity', '*', array('project_task_id' => $currentid, 'activity_delete_status' => 'no'));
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
			$weightage = ($daysToComplete / $totalDays);
			$activity->weightage = $weightage;
			$activity->weightageProgress = $activity->actualProgress * $weightage;
			$totalWeightageProgress = $totalWeightageProgress + $activity->weightageProgress;
			## CALCULATION OF REQUIRED %
			$daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
			$daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, date('Y-m-d'));
			$percentageRequiredInOneDay = 0;
			if ($daysDiffWithEndDate) {
				$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
			}
			$requiredPercentage = (round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2) > 100) ? 100 : round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2);
			if ($requiredPercentage < 0) {
				$requiredPercentage = 0;
			}
			$diffrenceInProgress = round(($requiredPercentage - $activity->actualProgress), 2);
			$daysDelayedOrBefore = 0;
			if ($percentageRequiredInOneDay) {
				$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;
			// if($daysDelayedOrBefore>=1){
			// 	$taskDelayedBy = $daysDelayedOrBefore;
			// }
			if ($daysDelayedOrBefore > 0) {
				$delayedByLabel = "Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days<br/>";
				$expectedEndDateLabel = "Expected End Date :";
				if (strtotime($activity->activity_end_date) < strtotime(date('Y-m-d'))) {
					$expectedEndDateValue = Date('M j, Y', strtotime(date('Y-m-d') . ' + ' . $taskDelayedBy . ' days'));
					$taskDelayedBy = getDaysBetween2Dates($activity->activity_end_date, date('Y-m-d')) + $taskDelayedBy;
				} else {
					$expectedEndDateValue = Date('M j, Y', strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days'));
				}
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
				$unit = " days<br/>";
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($activity->activity_end_date . ' - ' . $taskDelayedBy . ' days'));
			}
			if ($activity->actualProgress == 100) {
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
			if ($taskDelayedBy && $activity->actualProgress != 100 && $diffrenceInProgress > 0) {
				$activity->status = "delayed";
				$activity->color = getStatusColor("delayed");
			} else if ($activity->actualProgress == 100) {
				$activity->status = "completed";
				$activity->color = getStatusColor("completed");
			} else if ($activity->actualProgress < 100 && (strtotime($activity->activity_end_date) < strtotime($current_date))) {
				$activity->status = "delayed";
				$activity->color = getStatusColor("delayed");
			} else if ($activity->actualProgress == 0 && (strtotime($activity->activity_start_date) > strtotime($current_date))) {
				$activity->status = "notstart";
				$delayedByLabel = "";
				$taskDelayedBy = "";
				$unit = "";
				$activity->color = getStatusColor("notstart");
				$expectedEndDateLabel = "";
				$expectedEndDateValue = "";
			} else if ($activity->actualProgress < 100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))) {
				$activity->status = "ontime";
				$activity->color = getStatusColor("ontime");
			}
			## STATUS OF TASK
			$per = str_replace('.00', '', number_format($activity->activity_progress, 2, '.', ''));
			$text = $per . "% (Start: " . date('M j,Y', strtotime($activity->activity_start_date)) . ",  End Date: " . date('M j,Y', strtotime($activity->activity_end_date)) . ')';
			$totalImage = 0;
			if ($activity->activity_image1 != "") {
				$totalImage = $totalImage + 1;
			}
			if ($activity->activity_image2 != "") {
				$totalImage = $totalImage + 1;
			}
			if ($activity->activity_image3 != "") {
				$totalImage = $totalImage + 1;
			}
			if ($activity->activity_image4 != "") {
				$totalImage = $totalImage + 1;
			}
			if ($activity->activity_image5 != "") {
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
				"start" => strtotime($activity->activity_start_date) * 1000,
				"end" => strtotime($activity->activity_end_date) * 1000,
				"completed" => $activity->activity_progress / 100,
				"text" => $text,
				'lastModified' => date('M j,Y', strtotime($activity->updated_on)),
				'totalImage' => $totalImage,
				'color' => $activity->color,
				'url' => base_url('taskactivity/editactivity/' . $encodedActivityId),
				'weightageProgress' => round($activity->weightageProgress, 2),
				"actualProgress" => $activity->activity_progress,
				"requiredPercentage" => $requiredPercentage,
				"delayedByLabel" => $delayedByLabel,
				"taskDelayedBy" => $taskDelayedBy . $unit,
				"expectedEndDateLabel" => $expectedEndDateLabel,
				"expectedEndDateValue" => $expectedEndDateValue,
				"diffrenceInProgress" => $diffrenceInProgress,
				"tts_url" => base_url('tts/task/createtask?project_id=' . $activity->project_id . '&track_id=' . $activity->project_track_id . '&task_id=' . $roottaskId . '&activity_id=' . $activity->project_task_activity_id)
			);
			if ($minDate < strtotime($activity->activity_start_date) * 1000) {
				$minDate = strtotime($activity->activity_start_date) * 1000;
			}
			if ($maxDate < strtotime($activity->activity_end_date) * 1000) {
				$maxDate = strtotime($activity->activity_end_date) * 1000;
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
	public function createMeetingSchedule($meeting_schedule_id = 0)
	{
		// 'agency_id' => $this->session->userdata('cv_agency_id'),
		// user lists of agency
		$data['user_list'] = $this->CommonMdl->getResult('tbl_user', 'user_id,user_full_name', array('user_id!=' => $this->session->userdata('cv_user_id'), 'user_status' => 1, 'user_type' => 'cv', 'user_delete_status' => 'no'));
		// meeting created by user
		$data['meeting_schedules'] = $this->CommonMdl->getResult('tbl_meeting_schedule', '*', array('user_id' => $this->session->userdata('cv_user_id')), array('col_name' => 'meeting_date', 'order' => 'desc'));
		// requested users list of meeting created by user
		if (count($data['meeting_schedules']) > 0) {
			foreach ($data['meeting_schedules'] as $key => $value) {
				$user_detail = $this->CommonMdl->getRow('tbl_user', 'user_full_name,user_image', array('user_id' => $value->user_id));
				$data['meeting_schedules'][$key]->meeting_organizer_name =  $user_detail->user_full_name;
				$data['meeting_schedules'][$key]->meeting_user_image =  $user_detail->user_image;
				$data['meeting_schedules'][$key]->meeting_requested_users =  $this->CommonMdl->getMeetingUsers($value->meeting_schedule_id);
				$data['meeting_schedules'][$key]->enc_meeting_schedule_id = encrypt($data['meeting_schedules'][$key]->meeting_schedule_id);
			}
		}
		// meeting requested from other users
		$data['meeting_schedule_requests'] = $this->CommonMdl->getResult('tbl_meeting_schedule_user', '*', array('user_id' => $this->session->userdata('cv_user_id')), array('col_name' => 'updated_on', 'order' => 'desc'));
		// get meeting data requested from other users
		if (count($data['meeting_schedule_requests']) > 0) {
			foreach ($data['meeting_schedule_requests'] as $key => $value) {
				$meeting_schedule =  $this->CommonMdl->getRow('tbl_meeting_schedule', 'user_id,meeting_name,meeting_start_time,meeting_end_time,meeting_location,meeting_comment,status,mom_file,presentation_word,upcoming_agenda', array('meeting_schedule_id' => $value->meeting_schedule_id));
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
				$data['meeting_schedule_requests'][$key]->mom_file = $meeting_schedule->mom_file;
				$data['meeting_schedule_requests'][$key]->presentation_word = $meeting_schedule->presentation_word;
				$data['meeting_schedule_requests'][$key]->upcoming_agenda = $meeting_schedule->upcoming_agenda;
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
			if (count($data['edit_meeting_schedule']) > 0) {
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
		$this->load->view('AddScheduleView', $data);
	}
	/************* Insert user meeting  *****************/
	public function insertMeetingSchedule()
	{
		if (isset($_POST['meeting_schedule_id']) && !empty($_POST['meeting_schedule_id'])) {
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
			$existing_meeting = $this->CommonMdl->getRow('tbl_meeting_schedule', '*', array('meeting_schedule_id' => $_POST['meeting_schedule_id']));
			// Update meeting schedule data
			$update = $this->CommonMdl->updateData($meeting_schedule_data, array('meeting_schedule_id' => $this->input->post('meeting_schedule_id')), 'tbl_meeting_schedule');


			// Update meeting users
			$new_meeting_schedule_users_data = array();
			$delete_meeting_schedule_users_data = array();
			$users = $this->input->post('user_id');
			// check existing users of meeting or not
			$exsiting_meeting_users =  $this->CommonMdl->getMeetingUsers($this->input->post('meeting_schedule_id'));
			foreach ($exsiting_meeting_users as $key => $exsiting) {
				if (in_array($exsiting->user_id, $users)) {
					$pos = array_search($exsiting->user_id, $users);
					unset($users[$pos]);
				} else {
					// storing deleted exsiting users of meeting
					$delete_meeting_schedule_users_data[] = array(
						'meeting_schedule_user_id' => $exsiting->meeting_schedule_user_id,
						'user_id' => $exsiting->user_id
					);
				}
			}
			// storing all new requested users of meeting
			foreach ($users as $key => $value) {
				$new_meeting_schedule_users_data[] = array(
					'meeting_schedule_id' => $this->input->post('meeting_schedule_id'),
					'user_id' => $value,
					'meeting_date' => date('Y-m-d', strtotime($this->input->post('meeting_date'))),
					'status' => 0,
					'updated_on' => date("Y-m-d H:i:s")
				);
			}
			// print_data($delete_meeting_schedule_users_data);
			// print_data($new_meeting_schedule_users_data);
			// Delete existing users of meeting
			if (count($delete_meeting_schedule_users_data) > 0) {
				foreach ($delete_meeting_schedule_users_data as $key => $value) {
					$delete = $this->CommonMdl->deleteRecord('tbl_meeting_schedule_user', $delete_meeting_schedule_users_data[$key]);
				}
			}

			// inserting  new requested users for meeting
			if (count($new_meeting_schedule_users_data) > 0) {
				$insert = $this->CommonMdl->insertinBatch($new_meeting_schedule_users_data, 'tbl_meeting_schedule_user');
			}
			if ($update) {
				$message = 'Meeting Schedule has been updated successfully.';
				// Start Insert User activities in user audit log table
				$user_audit_log_action = '';
				$action_count = 0;
				if (
					$existing_meeting->meeting_name != $meeting_schedule_data['meeting_name'] ||
					$existing_meeting->meeting_date != $meeting_schedule_data['meeting_date'] ||
					$existing_meeting->meeting_start_time != $meeting_schedule_data['meeting_start_time'] ||
					$existing_meeting->meeting_end_time != $meeting_schedule_data['meeting_end_time'] ||
					$existing_meeting->meeting_location != $meeting_schedule_data['meeting_location'] ||
					$existing_meeting->meeting_comment != $meeting_schedule_data['meeting_comment'] ||
					count($new_meeting_schedule_users_data) ||
					count($delete_meeting_schedule_users_data)
				) {
					$break = '';
					$user_audit_log_action = ' fields ';
					if ($existing_meeting->meeting_name != $meeting_schedule_data['meeting_name']) {
						$user_audit_log_action .= $break . 'Name from ' . $existing_meeting->meeting_name . ' to ' . $meeting_schedule_data['meeting_name'] . ' ';
						$break = 'and ';
						$action_count++;
					}
					if ($existing_meeting->meeting_date != $meeting_schedule_data['meeting_date']) {
						$user_audit_log_action .= $break . 'Meeting date from ' . date('d-m-Y', strtotime($existing_meeting->meeting_date)) . ' to ' . date('d-m-Y', strtotime($meeting_schedule_data['meeting_date'])) . ' ';
						$break = 'and ';
						$action_count++;
					}
					if ($existing_meeting->meeting_start_time != $meeting_schedule_data['meeting_start_time']) {
						$user_audit_log_action .= $break . 'Start time from ' . $existing_meeting->meeting_start_time . ' to ' . $meeting_schedule_data['meeting_start_time'] . ' ';
						$break = 'and ';
						$action_count++;
					}
					if ($existing_meeting->meeting_end_time != $meeting_schedule_data['meeting_end_time']) {
						$user_audit_log_action .= $break . 'End time from ' . $existing_meeting->meeting_end_time . ' to ' . $meeting_schedule_data['meeting_end_time'] . ' ';
						$break = 'and ';
						$action_count++;
					}
					if ($existing_meeting->meeting_location != $meeting_schedule_data['meeting_location']) {
						$user_audit_log_action .= $break . 'Location from ' . $existing_meeting->meeting_location . ' to ' . $meeting_schedule_data['meeting_location'] . ' ';
						$break = 'and ';
						$action_count++;
					}
					if ($existing_meeting->meeting_comment != $meeting_schedule_data['meeting_comment']) {
						$user_audit_log_action .= $break . 'Comment from ' . $existing_meeting->meeting_comment . ' to ' . $meeting_schedule_data['meeting_comment'] . ' ';
						$break = 'and ';
						$action_count++;
					}

					if (count($users)) {
						$user_names = $this->CommonMdl->getUserNames($users);
						$names = '';
						foreach ($user_names as $key => $value) {
							$connecter = ', ';
							$names = ($names != "") ? $names . $connecter . $value['user_full_name'] : $value['user_full_name'];
						}

						$user_audit_log_action .= $break . 'Added new meeting users ' . $names . ' ';
						$break = 'and ';
						$action_count++;
					}

					if (count($delete_meeting_schedule_users_data)) {
						// print_data($delete_meeting_schedule_users_data);
						$deleted_users = array();
						foreach ($delete_meeting_schedule_users_data as $key => $value) {
							$deleted_users[] = $value['user_id'];
						}
						$user_names = $this->CommonMdl->getUserNames($deleted_users);
						$names = '';
						foreach ($user_names as $key => $value) {
							$connecter = ', ';
							$names = ($names != "") ? $names . $connecter . $value['user_full_name'] : $value['user_full_name'];
						}

						$user_audit_log_action .= $break . 'Deleted meeting users ' . $names . ' ';
						$break = 'and ';
						$action_count++;
					}
				}
				$audit_log_msg = 'You have updated the ' . $user_audit_log_action . ' in the meeting ' . $meeting_schedule_data['meeting_name'] . '.';
				if ($action_count < 2) {
					$audit_log_msg = str_replace("fields", "", $audit_log_msg);
				}
				$user_audit_log_data = array(
					'action_on' => 'Meeting Schedule',
					'action_type' => 'update',
					'action' => $audit_log_msg,
					'description' => json_encode($existing_meeting),
				);
				add_user_audit_log($user_audit_log_data);
				// End Insert User activities in user audit log table
			} else {
				$message = 'Something Went Wrong';
			}
		} else {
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
			$last_insert_id =  $this->CommonMdl->insertRow($meeting_schedule_data, 'tbl_meeting_schedule');
			// Insert meeting users
			$meeting_schedule_users_data = array();
			$users = $this->input->post('user_id');
			// storing all requested users for meeting
			foreach ($users as $key => $value) {
				$meeting_schedule_users_data[] = array(
					'meeting_schedule_id' => $last_insert_id,
					'user_id' => $value,
					'meeting_date' => date('Y-m-d', strtotime($this->input->post('meeting_date'))),
					'status' => 0,
					'updated_on' => date("Y-m-d H:i:s")
				);
			}
			$response = $this->CommonMdl->insertinBatch($meeting_schedule_users_data, 'tbl_meeting_schedule_user');
			if ($response) {
				$message = 'Meeting has been scheduled successfully.';
				// Start Insert User activities in user audit log table
				$user_audit_log_data = array(
					'action_on' => 'Meeting Schedule',
					'action_type' => 'create',
					'action' => 'You have created new meeting ' . $meeting_schedule_data['meeting_name'] . '.',
					'description' => json_encode($meeting_schedule_data),
				);
				add_user_audit_log($user_audit_log_data);
				// End Insert User activities in user audit log table
			} else {
				$message = 'Something Went Wrong.';
			}
		}
		$this->session->set_flashdata('message', $message);
		redirect('dashboard/createmeetingschedule');
	}
	/************* Update schedule meeting  *****************/
	public function updateMeetingSchedule()
	{
		$meeting_schedule_data = array(
			'status' => 0,
			'updated_on' => date("Y-m-d H:i:s"),
		);
		$response = $this->CommonMdl->updateData($meeting_schedule_data, array('meeting_schedule_id' => $this->input->post('meeting_schedule_id'), 'user_id' => $this->session->userdata('cv_user_id')), 'tbl_meeting_schedule');
		if ($response) {
			// Start Insert User activities in user audit log table
			$existing_meeting = $this->CommonMdl->getRow('tbl_meeting_schedule', 'meeting_name', array('meeting_schedule_id' => $_POST['meeting_schedule_id']));
			$user_audit_log_data = array(
				'action_on' => 'Meeting Schedule',
				'action_type' => 'delete',
				'action' => 'You have canceled the meeting ' . $existing_meeting->meeting_name . '.',
				'description' => json_encode($meeting_schedule_data),
			);
			add_user_audit_log($user_audit_log_data);
			// End Insert User activities in user audit log table
			echo json_encode(['status' => 1, 'message' => 'Meeting is cancelled successfully.']);
			exit;
		} else {
			echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
			exit;
		}
	}
	/************* Update schedule meeting user  *****************/
	public function updateMeetingScheduleUser()
	{
		$meeting_schedule_user_id = $this->input->post('meeting_schedule_user_id');
		$meeting_schedule_data = array(
			'status' => $this->input->post('status'),
			'updated_on' => date("Y-m-d H:i:s"),
		);
		// print_data($_POST);
		$response = $this->CommonMdl->updateData($meeting_schedule_data, array('meeting_schedule_user_id' => $meeting_schedule_user_id), 'tbl_meeting_schedule_user');
		if ($response) {
			if ($this->input->post('status') == 1) {
				$message = 'Meeting is Approved successfully.';
			} else {
				$message = 'Meeting is Rejected successfully.';
			}
			echo json_encode(['status' => 1, 'message' => $message]);
			exit;
		} else {
			echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
			exit;
		}
	}
	public function checkMeetingSchedules()
	{
		// print_data($_POST);
		for ($i = 1; $i < 32; $i++) {
			$sport_slot_booking_count = 0;
			$year = $this->input->post('year');
			$month = $this->input->post('month');
			$year = (!empty($year)) ? $year : date('Y');
			$month = (!empty($month)) ? $month : date('m');
			$year_month = date('Y-m', strtotime($year . '-' . $month));
			$meeting_date = $year_month . '-' . $i;
			$meetingSchedulesResult = $this->CommonMdl->getRow('tbl_meeting_schedule', 'meeting_date', array('user_id' => $this->session->userdata('cv_user_id'), 'status' => 1, 'meeting_date<=' => $meeting_date, 'meeting_date>=' => $meeting_date), array('col_name' => 'meeting_date', 'order' => 'asc'));
			// get User Accepted Requested Meeting
			$meeting_schedules_requests = $this->CommonMdl->getRow('tbl_meeting_schedule_user', 'meeting_date', array('user_id' => $this->session->userdata('cv_user_id'), 'status' => 1, 'meeting_date<=' => $meeting_date, 'meeting_date>=' => $meeting_date));
			$data1[] = (!empty($meetingSchedulesResult) || !empty($meeting_schedules_requests)) ? 1 : 0;
		}
		$data['test'] = $data1;
		echo json_encode($data);
		// print_data($data['meetingSchedulesData']);
	}
	/************* Meeting schedules data  *****************/
	// get all approved & accepted meeting schedules
	public function getActiveMeetingSchedules()
	{
		$meeting_date_post = $this->input->post('meeting_date');
		if (isset($meeting_date_post) && !empty($meeting_date_post)) {
			$meeting_date = date('Y-m-d', strtotime($meeting_date_post));
			// get user's own approved meeting schedules
			$data['meetingSchedules'] = $this->CommonMdl->getResult('tbl_meeting_schedule', '*', array('user_id' => $this->session->userdata('cv_user_id'), 'status' => 1, 'meeting_date<=' => $meeting_date, 'meeting_date>=' => $meeting_date), array('col_name' => 'meeting_date', 'order' => 'asc'));
			// get user's accepted meetings list
			$meetingScheduleRequests = $this->CommonMdl->getResult('tbl_meeting_schedule_user', '*', array('user_id' => $this->session->userdata('cv_user_id'), 'status' => 1, 'meeting_date<=' => $meeting_date, 'meeting_date>=' => $meeting_date));
			// get user's accepted meeting names from tbl_meeting_schedule
			$meeting_requests = array();
			if (count($meetingScheduleRequests) > 0) {
				$i = 0;
				foreach ($meetingScheduleRequests as $key => $value) {
					$meeting_requests[$i] =  $this->CommonMdl->getRow('tbl_meeting_schedule', '*', array('meeting_schedule_id' => $value->meeting_schedule_id));
					$i++;
				}
				$data['meetingRequests'] = $meeting_requests;
			}
			//print_data($data);
			$html['_html'] = $this->load->view('ajax/MeetingScheduleAjax', $data, true);
			return $this->output->set_content_type('application/json')->set_output(json_encode($html));
		}
	}

	public function ProjectWiseTaskPercentage()
	{
		$task_status = $this->uri->segment(3);
		$requestStatus = $task_status = decrypt($task_status);
		$data = array();
		$filter_project_id = '';
		if (isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id'] != '') {
			$filter_project_id = $_SESSION['filter_project_id'];
		}
		$data['task_color'] = '#556ee6';
		if ($filter_project_id != "") {
			$cond = ["project_task_parent_id" => 0, "project_id" => $filter_project_id, "task_delete_status" => "no"];
		} else {
			$cond = ["project_task_parent_id" => 0, "task_delete_status" => "no"];
		}
		$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*', $cond);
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
			if ($daysDiffWithEndDate) {
				$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
			}
			$requiredPercentage = $dataS['totalWeightageActivityProgressRequired'];
			$task->requiredPercentage = $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
			$task->diffrenceInProgress = $diffrenceInProgress = round(($requiredPercentage - $task->progress), 2);
			$daysDelayedOrBefore = 0;
			if ($percentageRequiredInOneDay) {
				$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;
			if ($daysDelayedOrBefore > 0) {
				$delayedByLabel = "Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days";
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date . ' + ' . $taskDelayedBy . ' days')) . "<br/>";
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
				$unit = " days";
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date . ' - ' . $taskDelayedBy . ' days')) . "<br/>";
			}
			$task->taskDelayedBy = $taskDelayedBy;
			$current_date = date('Y-m-d');
			if ($task->progress < 11) {
				$task->currentTaskStatus = "completed";
				$task->color = getStatusColor("completed");
				array_push($data['0_10P'], (array)$task);
			} else if ($task->progress >= 11 && $task->progress < 21) {
				$task->currentTaskStatus = "delayed";
				$task->color = getStatusColor("delayed");
				array_push($data['11_20P'], (array)$task);
			} else if ($task->progress >= 21 && $task->progress < 31) {
				$task->currentTaskStatus = "delayed";
				$task->color = getStatusColor("delayed");
				//array_push($data['delayedTaskArr'], (array)$task);
				array_push($data['21_30P'], (array)$task);
			} else if ($task->progress >= 31 && $task->progress < 41) {
				$task->currentTaskStatus = "delayed";
				$task->color = getStatusColor("delayed");
				//array_push($data['delayedTaskArr'], (array)$task);
				array_push($data['31_40P'], (array)$task);
			} else if ($task->progress >= 41 && $task->progress < 51) {
				$task->currentTaskStatus = "delayed";
				$task->color = getStatusColor("delayed");
				//array_push($data['delayedTaskArr'], (array)$task);
				array_push($data['41_50P'], (array)$task);
			} else if ($task->progress >= 51 && $task->progress < 61) {
				$task->currentTaskStatus = "delayed";
				$task->color = getStatusColor("delayed");
				//array_push($data['delayedTaskArr'], (array)$task);
				array_push($data['51_60P'], (array)$task);
			} else if ($task->progress >= 61 && $task->progress < 71) {
				$task->currentTaskStatus = "delayed";
				$task->color = getStatusColor("delayed");
				//array_push($data['delayedTaskArr'], (array)$task);
				array_push($data['61_70P'], (array)$task);
			} else if ($task->progress >= 71 && $task->progress < 81) {
				$task->currentTaskStatus = "delayed";
				$task->color = getStatusColor("delayed");
				//array_push($data['delayedTaskArr'], (array)$task);
				array_push($data['71_80P'], (array)$task);
			} else if ($task->progress >= 81 && $task->progress < 91) {
				$task->currentTaskStatus = "delayed";
				$task->color = getStatusColor("delayed");
				//array_push($data['delayedTaskArr'], (array)$task);
				array_push($data['81_90P'], (array)$task);
			} else {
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
	## Stage WISE TASK PERCENTAGE ##
	public function StageWiseTaskPercentage()
	{
		$task_status = $this->uri->segment(3);
		$project_id = $this->uri->segment(4);
		$task_status = $this->uri->segment(3);
		$requestStatus = $task_status = decrypt($task_status);
		$filter_project_id = '';
		if (isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id'] != '') {
			$filter_project_id = $_SESSION['filter_project_id'];
		}

		if (@$task_status != '' && $project_id != '') {
			$filter_project_id = '';
			$cond = ["project_task_parent_id" => 0, 'project_id' => $project_id, "task_delete_status" => "no"];
			$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*', $cond);
			$data['projectT'] = $this->CommonMdl->getRow('tbl_project', '*', ['project_id' => $project_id]);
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
				if ($daysDiffWithEndDate) {
					$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
				}
				$requiredPercentage = $dataS['totalWeightageActivityProgressRequired'];
				$task->requiredPercentage = $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
				$task->diffrenceInProgress = $diffrenceInProgress = round(($requiredPercentage - $task->progress), 2);
				$daysDelayedOrBefore = 0;
				if ($percentageRequiredInOneDay) {
					$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
				}
				$taskDelayedBy = 0;
				if ($daysDelayedOrBefore > 0) {
					$delayedByLabel = "Delayed by :";
					$taskDelayedBy = $daysDelayedOrBefore;
					$unit = " days";
					$expectedEndDateLabel = "Expected End Date :";
					$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date . ' + ' . $taskDelayedBy . ' days')) . "<br/>";
				} else {
					$delayedByLabel = "Ahead by :";
					$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
					$unit = " days";
					$expectedEndDateLabel = "Expected End Date :";
					$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date . ' - ' . $taskDelayedBy . ' days')) . "<br/>";
				}
				$task->taskDelayedBy = $taskDelayedBy;
				$current_date = date('Y-m-d');
				if ($task->progress < 11) {
					$task->currentTaskStatus = "completed";
					$task->color = getStatusColor("completed");
					array_push($data['0_10P'], (array)$task);
				} else if ($task->progress >= 11 && $task->progress < 21) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					array_push($data['11_20P'], (array)$task);
				} else if ($task->progress >= 21 && $task->progress < 31) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					//array_push($data['delayedTaskArr'], (array)$task);
					array_push($data['21_30P'], (array)$task);
				} else if ($task->progress >= 31 && $task->progress < 41) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					//array_push($data['delayedTaskArr'], (array)$task);
					array_push($data['31_40P'], (array)$task);
				} else if ($task->progress >= 41 && $task->progress < 51) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					//array_push($data['delayedTaskArr'], (array)$task);
					array_push($data['41_50P'], (array)$task);
				} else if ($task->progress >= 51 && $task->progress < 61) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					//array_push($data['delayedTaskArr'], (array)$task);
					array_push($data['51_60P'], (array)$task);
				} else if ($task->progress >= 61 && $task->progress < 71) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					//array_push($data['delayedTaskArr'], (array)$task);
					array_push($data['61_70P'], (array)$task);
				} else if ($task->progress >= 71 && $task->progress < 81) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					//array_push($data['delayedTaskArr'], (array)$task);
					array_push($data['71_80P'], (array)$task);
				} else if ($task->progress >= 81 && $task->progress < 91) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					//array_push($data['delayedTaskArr'], (array)$task);
					array_push($data['81_90P'], (array)$task);
				} else {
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
			$data['stage_list'] = $this->CommonMdl->getResult('tbl_project_stage', $clms = '*', array('stage_status' => 1));
			// echo "<pre>";
			// print_r($data); die;
			$this->load->view('DashboardStagePercentageView', $data);
		} else {
			redirect('/dashboard/dashboardreporting');
		}
	}
	## Stage WISE TASK PERCENTAGE ##
	/************* Track wise report data  *****************/
	public function TrackWiseTaskPercentage()
	{
		$task_status = $this->uri->segment(3);
		$project_id = $this->uri->segment(4);
		$task_status = $this->uri->segment(3);
		$requestStatus = $task_status = decrypt($task_status);
		$filter_project_id = '';
		if (isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id'] != '') {
			$filter_project_id = $_SESSION['filter_project_id'];
		}

		if (@$task_status != '' && $project_id != '') {
			$filter_project_id = '';
			$cond = ["project_task_parent_id" => 0, 'project_id' => $project_id, "task_delete_status" => "no"];
			$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*', $cond);
			$data['projectT'] = $this->CommonMdl->getRow('tbl_project', '*', ['project_id' => $project_id]);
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
				if ($daysDiffWithEndDate) {
					$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
				}
				$requiredPercentage = $dataS['totalWeightageActivityProgressRequired'];
				$task->requiredPercentage = $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
				$task->diffrenceInProgress = $diffrenceInProgress = round(($requiredPercentage - $task->progress), 2);
				$daysDelayedOrBefore = 0;
				if ($percentageRequiredInOneDay) {
					$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
				}
				$taskDelayedBy = 0;
				if ($daysDelayedOrBefore > 0) {
					$delayedByLabel = "Delayed by :";
					$taskDelayedBy = $daysDelayedOrBefore;
					$unit = " days";
					$expectedEndDateLabel = "Expected End Date :";
					$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date . ' + ' . $taskDelayedBy . ' days')) . "<br/>";
				} else {
					$delayedByLabel = "Ahead by :";
					$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
					$unit = " days";
					$expectedEndDateLabel = "Expected End Date :";
					$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date . ' - ' . $taskDelayedBy . ' days')) . "<br/>";
				}
				$task->taskDelayedBy = $taskDelayedBy;
				$current_date = date('Y-m-d');
				if ($task->progress < 11) {
					$task->currentTaskStatus = "completed";
					$task->color = getStatusColor("completed");
					array_push($data['0_10P'], (array)$task);
				} else if ($task->progress >= 11 && $task->progress < 21) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					array_push($data['11_20P'], (array)$task);
				} else if ($task->progress >= 21 && $task->progress < 31) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					//array_push($data['delayedTaskArr'], (array)$task);
					array_push($data['21_30P'], (array)$task);
				} else if ($task->progress >= 31 && $task->progress < 41) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					//array_push($data['delayedTaskArr'], (array)$task);
					array_push($data['31_40P'], (array)$task);
				} else if ($task->progress >= 41 && $task->progress < 51) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					//array_push($data['delayedTaskArr'], (array)$task);
					array_push($data['41_50P'], (array)$task);
				} else if ($task->progress >= 51 && $task->progress < 61) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					//array_push($data['delayedTaskArr'], (array)$task);
					array_push($data['51_60P'], (array)$task);
				} else if ($task->progress >= 61 && $task->progress < 71) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					//array_push($data['delayedTaskArr'], (array)$task);
					array_push($data['61_70P'], (array)$task);
				} else if ($task->progress >= 71 && $task->progress < 81) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					//array_push($data['delayedTaskArr'], (array)$task);
					array_push($data['71_80P'], (array)$task);
				} else if ($task->progress >= 81 && $task->progress < 91) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					//array_push($data['delayedTaskArr'], (array)$task);
					array_push($data['81_90P'], (array)$task);
				} else {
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
			$data['track_list'] = $this->CommonMdl->getResult('tbl_project_track', $clms = '*', array('project_id' => $project_id));
			// echo "<pre>";
			// print_r($data); die;
			$this->load->view('DashboardTrackPercentageView', $data);
		} else {
			redirect('/dashboard/dashboardreporting');
		}
	}
	public function projectwisetaskmodified()
	{
		$task_status = $this->uri->segment(3);
		$requestStatus = $task_status = decrypt($task_status);
		$data = array();
		$filter_project_id = '';
		if (isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id'] != '') {
			$filter_project_id = $_SESSION['filter_project_id'];
		}
		$data['task_color'] = '#556ee6';
		if ($filter_project_id != "") {
			$cond = ["project_id" => $filter_project_id, "activity_delete_status" => "no"];
		} else {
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
			if ($lastModifiedInDays <= 1) {
				$activity->currentTaskStatus = "LAST24";
				$activity->color = getStatusColorModified("completed");
				array_push($data['LAST24'], (array)$activity);
			} else if ($lastModifiedInDays > 1 && $lastModifiedInDays <= 7) {
				$activity->currentTaskStatus = "LAST7";
				$activity->color = getStatusColorModified("LAST7");
				array_push($data['LAST7'], (array)$activity);
			} else if ($lastModifiedInDays > 7 && $lastModifiedInDays <= 15) {
				$activity->currentTaskStatus = "LAST15";
				$activity->color = getStatusColorModified("LAST15");
				//array_push($data['delayedTaskArr'], (array)$task);
				array_push($data['LAST15'], (array)$activity);
			} else if ($lastModifiedInDays > 15 && $lastModifiedInDays <= 30) {
				$activity->currentTaskStatus = "LAST30";
				$activity->color = getStatusColorModified("LAST30");
				array_push($data['LAST30'], (array)$activity);
			} else if ($lastModifiedInDays > 30) {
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
	public function StageWiseActivityModified()
	{
		$task_status = $this->uri->segment(3);
		$project_id = $this->uri->segment(4);
		$task_status = $this->uri->segment(3);
		$requestStatus = $task_status = decrypt($task_status);
		$filter_project_id = '';
		if (isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id'] != '') {
			$filter_project_id = $_SESSION['filter_project_id'];
		}

		if (@$task_status != '' && $project_id != '') {
			$filter_project_id = '';
			$cond = ['project_id' => $project_id, "activity_delete_status" => "no"];
			## LAST MODIFIED PROGRESS
			$data['LAST24'] = [];
			$data['LAST7'] = [];
			$data['LAST15'] = [];
			$data['LAST30'] = [];
			$data['LAST30PLUS'] = [];
			$data['total_activites'] = $this->CommonMdl->getResult('tbl_project_task_activity', '*', $cond);
			//print_data($data['total_activites']);
			$data['projectT'] = $this->CommonMdl->getRow('tbl_project', '*', ['project_id' => $project_id]);
			foreach ($data['total_activites'] as $key => $activity) {
				$current_date = date('Y-m-d');
				$lastModifiedInDays = lastModifiedInDay($activity->updated_on, $current_date);
				$activity->lastModifiedInDays = $lastModifiedInDays;
				if ($lastModifiedInDays <= 1) {
					$activity->currentTaskStatus = "LAST24";
					$activity->color = getStatusColorModified("completed");
					array_push($data['LAST24'], (array)$activity);
				} else if ($lastModifiedInDays > 1 && $lastModifiedInDays <= 7) {
					$activity->currentTaskStatus = "LAST7";
					$activity->color = getStatusColorModified("LAST7");
					array_push($data['LAST7'], (array)$activity);
				} else if ($lastModifiedInDays > 7 && $lastModifiedInDays <= 15) {
					$activity->currentTaskStatus = "LAST15";
					$activity->color = getStatusColorModified("LAST15");
					//array_push($data['delayedTaskArr'], (array)$task);
					array_push($data['LAST15'], (array)$activity);
				} else if ($lastModifiedInDays > 15 && $lastModifiedInDays <= 30) {
					$activity->currentTaskStatus = "LAST30";
					$activity->color = getStatusColorModified("LAST30");
					array_push($data['LAST30'], (array)$activity);
				} else if ($lastModifiedInDays > 30) {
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
			$data['stage_list'] = $this->CommonMdl->getResult('tbl_project_stage', $clms = '*', array('stage_status' => 1));
			// echo "<pre>";
			// print_r($data['task_data']); die;
			$this->load->view('StageWiseActivityModified', $data);
		} else {
			redirect('/dashboard/dashboardreporting');
		}
	}
	public function TrackWiseActivityModified()
	{
		$task_status = $this->uri->segment(3);
		$project_id = $this->uri->segment(4);
		$task_status = $this->uri->segment(3);
		$requestStatus = $task_status = decrypt($task_status);
		$filter_project_id = '';
		if (isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id'] != '') {
			$filter_project_id = $_SESSION['filter_project_id'];
		}

		if (@$task_status != '' && $project_id != '') {
			$filter_project_id = '';
			$cond = ['project_id' => $project_id, "activity_delete_status" => "no"];
			## LAST MODIFIED PROGRESS
			$data['LAST24'] = [];
			$data['LAST7'] = [];
			$data['LAST15'] = [];
			$data['LAST30'] = [];
			$data['LAST30PLUS'] = [];
			$data['total_activites'] = $this->CommonMdl->getResult('tbl_project_task_activity', '*', $cond);
			$data['projectT'] = $this->CommonMdl->getRow('tbl_project', '*', ['project_id' => $project_id]);
			foreach ($data['total_activites'] as $key => $activity) {
				$current_date = date('Y-m-d');
				$lastModifiedInDays = lastModifiedInDay($activity->updated_on, $current_date);
				$activity->lastModifiedInDays = $lastModifiedInDays;
				if ($lastModifiedInDays <= 1) {
					$activity->currentTaskStatus = "LAST24";
					$activity->color = getStatusColorModified("completed");
					array_push($data['LAST24'], (array)$activity);
				} else if ($lastModifiedInDays > 1 && $lastModifiedInDays <= 7) {
					$activity->currentTaskStatus = "LAST7";
					$activity->color = getStatusColorModified("LAST7");
					array_push($data['LAST7'], (array)$activity);
				} else if ($lastModifiedInDays > 7 && $lastModifiedInDays <= 15) {
					$activity->currentTaskStatus = "LAST15";
					$activity->color = getStatusColorModified("LAST15");
					//array_push($data['delayedTaskArr'], (array)$task);
					array_push($data['LAST15'], (array)$activity);
				} else if ($lastModifiedInDays > 15 && $lastModifiedInDays <= 30) {
					$activity->currentTaskStatus = "LAST30";
					$activity->color = getStatusColorModified("LAST30");
					array_push($data['LAST30'], (array)$activity);
				} else if ($lastModifiedInDays > 30) {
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
			$data['track_list'] = $this->CommonMdl->getResult('tbl_project_track', $clms = '*', array('project_id' => $project_id));
			// echo "<pre>";
			// print_r($data['task_data']); die;
			$this->load->view('DashboardTrackModified', $data);
		} else {
			redirect('/dashboard/dashboardreporting');
		}
	}
	public function ActivityListing()
	{
		if ($this->input->post('q')) {
			$type = $this->input->post('task_status_type');
			$project_track_id = $this->input->post('project_track_id');
			$project_id = $this->input->post('project_id');
			$project_parent_task_id = $this->input->post('project_parent_task_id');
			$ses_ref = $this->input->post('task_ids');
			$task_days_status_type = $this->input->post('task_days_status_type');
			$task_days_status_type = decrypt($task_days_status_type);
			$whr = "WHERE activity_delete_status = 'no'";

			if ($project_track_id != 0) {
				$whr .= ' AND project_track_id = ' . $project_track_id;
			}
			// if($ses_ref != '' && !isset($project_track_id)){
			if ($ses_ref != '') {
				if (isset($_SESSION['SEP_CASE'][$ses_ref])) {
					$task_ids = $_SESSION['SEP_CASE'][$ses_ref];
				}
				$task_ids = decrypt($task_ids);
				$task_ids = array_unique(explode(',', $task_ids));
				$ids = '(' . implode(',', $task_ids) . ')';
				$whr .= ' AND project_task_activity_id IN ' . $ids;
			}
			$sql = "SELECT * FROM tbl_project_task_activity " . $whr;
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
				if ($lastModifiedInDays <= 1) {
					$activity->currentTaskStatus = "LAST24";
					$activity->color = getStatusColorModified("completed");
					array_push($data['LAST24'], (array)$activity);
				} else if ($lastModifiedInDays > 1 && $lastModifiedInDays <= 7) {
					$activity->currentTaskStatus = "LAST7";
					$activity->color = getStatusColorModified("LAST7");
					array_push($data['LAST7'], (array)$activity);
				} else if ($lastModifiedInDays > 7 && $lastModifiedInDays <= 15) {
					$activity->currentTaskStatus = "LAST15";
					$activity->color = getStatusColorModified("LAST15");
					//array_push($data['delayedTaskArr'], (array)$task);
					array_push($data['LAST15'], (array)$activity);
				} else if ($lastModifiedInDays > 15 && $lastModifiedInDays <= 30) {
					$activity->currentTaskStatus = "LAST30";
					$activity->color = getStatusColorModified("LAST30");
					array_push($data['LAST30'], (array)$activity);
				} else if ($lastModifiedInDays > 30) {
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
			$totalWeightageProgress = 0;
			foreach ($data[$task_days_status_type] as $key => $activity) {

				$activity = (object) $activity;

				if (!empty($project_parent_task_id)) {
					if ($this->CustomMdl->rootParentTaskIdEcho($activity->project_task_id) != $project_parent_task_id) {
						continue;
					}
				}
				if ($activity->project_track_id != 0) {
					$project_track = $this->CommonMdl->getRow('tbl_project_track', 'project_track_title', array('project_track_id' => $activity->project_track_id));
					$activity->project_track_title = $project_track->project_track_title;
				} else {
					$activity->project_track_title = $activity->project_track_id;
				}
				$project_task_id = $this->CustomMdl->rootParentTaskIdEcho($activity->project_task_id);
				// print_data($project_task_id);
				$parent_tasks = $this->CommonMdl->getRow('tbl_project_task', 'task_title', array('project_task_id' => $project_task_id));
				$activity->parent_task = $parent_tasks->task_title;
				## CALCULATION OF REQUIRED %
				$daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
				$daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, date('Y-m-d'));
				$percentageRequiredInOneDay = 0;
				if ($daysDiffWithEndDate) {
					$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
				}
				$requiredPercentage = (round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2) > 100) ? 100 : round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2);
				if ($requiredPercentage < 0) {
					$requiredPercentage = 0;
				}
				$diffrenceInProgress = round(($requiredPercentage - $activity->activity_progress), 2);
				$daysDelayedOrBefore = 0;
				if ($percentageRequiredInOneDay) {
					$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
				}
				$taskDelayedBy = 0;
				// if($daysDelayedOrBefore>=1){
				// 	$taskDelayedBy = $daysDelayedOrBefore;
				// }
				if ($daysDelayedOrBefore > 0) {
					$delayedByLabel = "Delayed by :";
					$taskDelayedBy = $daysDelayedOrBefore;
					$unit = " days<br/>";
					$expectedEndDateLabel = "Expected End Date :";
					$expectedEndDateValue = Date('M j, Y', strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days')) . "<br/>";
				} else {
					$delayedByLabel = "Ahead by :";
					$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
					$unit = " days<br/>";
					$expectedEndDateLabel = "Expected End Date :";
					$expectedEndDateValue = Date('M j, Y', strtotime($activity->activity_end_date . ' - ' . $taskDelayedBy . ' days')) . "<br/>";
				}
				if ($activity->activity_progress == 100) {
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
					$parentNames = ($parentNames != "") ? $parentNames . $connector . $value : $value;
				}

				$activity->taskNames = $parentNames;

				## CALCULATION OF REQUIRED %
				## STATUS OF TASK
				$current_date = date('Y-m-d');
				$activity->lastModifiedInDays = lastModifiedInDay($activity->updated_on, $current_date);
				// if($diffrenceInProgress<0){
				// 	echo $activity->actualProgress;exit;
				// }
				if ($taskDelayedBy && $activity->activity_progress != 100 && $diffrenceInProgress > 0) {
					$activity->status = "Delayed";
					$activity->color = getStatusColor("delayed");
					array_push($data['delayed'], $activity);
				} else if ($activity->activity_progress == 100) {
					$activity->status = "Completed";
					$activity->color = getStatusColor("completed");
					array_push($data['completed'], $activity);
				} else if ($activity->activity_progress < 100 && (strtotime($activity->activity_end_date) < strtotime($current_date))) {
					$activity->status = "Delayed";
					$activity->color = getStatusColor("delayed");
					array_push($data['delayed'], $activity);
				} else if ($activity->activity_progress == 0 && (strtotime($activity->activity_start_date) > strtotime($current_date))) {
					$activity->status = "Not Started";
					$delayedByLabel = "";
					$taskDelayedBy = "";
					$unit = "";
					$expectedEndDateLabel = "";
					$expectedEndDateValue = "";
					$activity->color = getStatusColor("notstart");
					array_push($data['notstart'], $activity);
				} else if ($activity->activity_progress < 100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))) {
					$activity->status = "Ontime";
					$activity->color = getStatusColor("ontime");
					array_push($data['ontime'], $activity);
				}
			}
			//print_data($data);
			$data['activities'] = $data[$type];
			//print_data($data['activities']);
			$html['_html'] = $this->load->view('ajax/DashboardActivityListAjaxView', $data, true);
			return $this->output->set_content_type('application/json')->set_output(json_encode($html));
			// print_data($data['activities']);
		} else {
			$task_days_status_type = @$this->uri->segment(3);
			$ses_ref = @$this->uri->segment(4);
			if (isset($_SESSION['SEP_CASE'][$ses_ref])) {
				$task_ids = $_SESSION['SEP_CASE'][$ses_ref];
			}
			// $task_ids = @$this->uri->segment(4);
			$task_ids = decrypt($task_ids);
			$task_ids = array_unique(explode(',', $task_ids));
			$ids = '(' . implode(',', $task_ids) . ')';
			$data['task_days_status_type'] = $task_days_status_type;

			$sql = "SELECT * FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_task_activity_id IN " . $ids;
			// print_data($sql);

			$data['records'] = $this->CustomMdl->rawQuery($sql);

			// $data['parent_task'] = $this->CustomMdl->rootParentTaskId($data['records'][0]['project_task_activity_id']);

			$data['track_list'] = $this->CommonMdl->getResult('tbl_project_track', 'project_track_id,project_track_title', array('project_id' => $data['records'][0]['project_id']));
			$data['parent_tasks'] = $this->CommonMdl->getResult('tbl_project_task', 'project_task_id,task_title', array('project_id' => $data['records'][0]['project_id'], 'project_task_parent_id' => 0));
			foreach ($data['records'] as $key => $value) {

				$project_task_id = $this->CustomMdl->rootParentTaskIdEcho($value['project_task_id']);
				// print_data($project_task_id);
				$parent_tasks = $this->CommonMdl->getRow('tbl_project_task', 'task_title', array('project_task_id' => $project_task_id));
				$data['records'][$key]['parent_task'] = $parent_tasks->task_title;
			}

			$project = $this->CommonMdl->getRow('tbl_project', 'project_title', array('project_id' => $data['records'][0]['project_id']));
			$data['project_title'] = $project->project_title;
			if (!empty($data['records'][0]['project_track_id'])) {
				$track = $this->CommonMdl->getRow('tbl_project_track', 'project_track_title', array('project_track_id' => $data['records'][0]['project_track_id']));
				$data['project_track_title'] = $track->project_track_title;
			}
			$data['task_ids'] = @$this->uri->segment(4);

			// print_data($data);
			$this->load->view('DashboardModifiedActivity', $data);
		}
	}
	public function projectTasksAjax()
	{
		$project_id = '';
		$project_track_id = '';
		if ($this->input->post('project_id')) {
			$project_id = $this->input->post('project_id');
			$data['project_tasks'] =  $this->CommonMdl->getResult('tbl_project_task', 'project_task_id,task_title', array('project_id' => $project_id, 'task_delete_status' => 'no', 'project_task_parent_id' => 0), array('col_name' => 'sort_order', 'order' => 'asc'));
		}
		if ($this->input->post('project_track_id')) {
			$project_track_id = $this->input->post('project_track_id');
			$data['project_tasks'] =  $this->CommonMdl->getResult('tbl_project_task', 'project_task_id,task_title', array('project_track_id' => $project_track_id, 'task_delete_status' => 'no', 'project_task_parent_id' => 0), array('col_name' => 'sort_order', 'order' => 'asc'));
		}
		$html['_html'] = $this->load->view('ajax/ActivityFilterTaskDropdownAjax', $data, true);
		return $this->output->set_content_type('application/json')->set_output(json_encode($html));
	}
	// Activity Count Ajax data
	public function TotalActivityCountAjax($project_id = 0)
	{
		$data['total_activity'] = $this->CommonMdl->fetchNumRows('tbl_project_task_activity', array('project_id' => $project_id, 'activity_delete_status' => 'no'));
		$activities = $this->CommonMdl->getResult('tbl_project_task_activity', '*', array('project_id' => $project_id, 'activity_delete_status' => 'no'));
		$data['enc_project_id'] = encrypt($project_id);
		$data['completed'] = [];
		$data['delayed'] = [];
		$data['notstart'] = [];
		$data['ontime'] = [];
		$totalDays = 0;
		$totalWeightageProgress = 0;
		foreach ($activities as $key => $activity) {
			$totalDays = $totalDays + getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
			$activity->actualProgress = $activity->activity_progress;
			$daysToComplete = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
			$weightage = ($daysToComplete / $totalDays);
			$activity->weightage = $weightage;
			$activity->weightageProgress = $activity->actualProgress * $weightage;
			$totalWeightageProgress = $totalWeightageProgress + $activity->weightageProgress;
			## CALCULATION OF REQUIRED %
			$daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
			$daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, date('Y-m-d'));
			$percentageRequiredInOneDay = 0;
			if ($daysDiffWithEndDate) {
				$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
			}
			$requiredPercentage = (round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2) > 100) ? 100 : round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2);
			if ($requiredPercentage < 0) {
				$requiredPercentage = 0;
			}
			$diffrenceInProgress = round(($requiredPercentage - $activity->actualProgress), 2);
			$daysDelayedOrBefore = 0;
			if ($percentageRequiredInOneDay) {
				$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;
			// if($daysDelayedOrBefore>=1){
			// 	$taskDelayedBy = $daysDelayedOrBefore;
			// }
			if ($daysDelayedOrBefore > 0) {
				$delayedByLabel = "Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days<br/>";
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days')) . "<br/>";
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
				$unit = " days<br/>";
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($activity->activity_end_date . ' - ' . $taskDelayedBy . ' days')) . "<br/>";
			}
			if ($activity->actualProgress == 100) {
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
			if ($taskDelayedBy && $activity->actualProgress != 100 && $diffrenceInProgress > 0) {
				$activity->status = "delayed";
				$activity->color = getStatusColor("delayed");
				array_push($data['delayed'], $activity);
			} else if ($activity->actualProgress == 100) {
				$activity->status = "completed";
				$activity->color = getStatusColor("completed");
				array_push($data['completed'], $activity);
			} else if ($activity->actualProgress < 100 && (strtotime($activity->activity_end_date) < strtotime($current_date))) {
				$activity->status = "delayed";
				$activity->color = getStatusColor("delayed");
				array_push($data['delayed'], $activity);
			} else if ($activity->actualProgress == 0 && (strtotime($activity->activity_start_date) > strtotime($current_date))) {
				$activity->status = "Not start";
				$delayedByLabel = "";
				$taskDelayedBy = "";
				$unit = "";
				$expectedEndDateLabel = "";
				$expectedEndDateValue = "";
				$activity->color = getStatusColor("notstart");
				array_push($data['notstart'], $activity);
			} else if ($activity->actualProgress < 100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))) {
				$activity->status = "ontime";
				$activity->color = getStatusColor("ontime");
				array_push($data['ontime'], $activity);
			}
		}
		return $data;
	}
	public function TotalActivityCountAjaxCritical($project_id = 0)
	{
		$data['total_activity'] = $this->CommonMdl->fetchNumRows('tbl_project_task_activity', array('project_id' => $project_id, 'activity_delete_status' => 'no', 'activity_critical' => 'yes'));
		$activities = $this->CommonMdl->getResult('tbl_project_task_activity', '*', array('project_id' => $project_id, 'activity_delete_status' => 'no', 'activity_critical' => 'yes'));
		$data['enc_project_id'] = encrypt($project_id);
		$data['completed'] = [];
		$data['delayed'] = [];
		$data['notstart'] = [];
		$data['ontime'] = [];
		$totalDays = 0;
		$totalWeightageProgress = 0;
		foreach ($activities as $key => $activity) {
			$totalDays = $totalDays + getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
			$activity->actualProgress = $activity->activity_progress;
			$daysToComplete = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
			$weightage = ($daysToComplete / $totalDays);
			$activity->weightage = $weightage;
			$activity->weightageProgress = $activity->actualProgress * $weightage;
			$totalWeightageProgress = $totalWeightageProgress + $activity->weightageProgress;
			## CALCULATION OF REQUIRED %
			$daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
			$daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, date('Y-m-d'));
			$percentageRequiredInOneDay = 0;
			if ($daysDiffWithEndDate) {
				$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
			}
			$requiredPercentage = (round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2) > 100) ? 100 : round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2);
			if ($requiredPercentage < 0) {
				$requiredPercentage = 0;
			}
			$diffrenceInProgress = round(($requiredPercentage - $activity->actualProgress), 2);
			$daysDelayedOrBefore = 0;
			if ($percentageRequiredInOneDay) {
				$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;
			// if($daysDelayedOrBefore>=1){
			// 	$taskDelayedBy = $daysDelayedOrBefore;
			// }
			if ($daysDelayedOrBefore > 0) {
				$delayedByLabel = "Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days<br/>";
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days')) . "<br/>";
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
				$unit = " days<br/>";
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($activity->activity_end_date . ' - ' . $taskDelayedBy . ' days')) . "<br/>";
			}
			if ($activity->actualProgress == 100) {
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
			if ($taskDelayedBy && $activity->actualProgress != 100 && $diffrenceInProgress > 0) {
				$activity->status = "delayed";
				$activity->color = getStatusColor("delayed");
				array_push($data['delayed'], $activity);
			} else if ($activity->actualProgress == 100) {
				$activity->status = "completed";
				$activity->color = getStatusColor("completed");
				array_push($data['completed'], $activity);
			} else if ($activity->actualProgress < 100 && (strtotime($activity->activity_end_date) < strtotime($current_date))) {
				$activity->status = "delayed";
				$activity->color = getStatusColor("delayed");
				array_push($data['delayed'], $activity);
			} else if ($activity->actualProgress == 0 && (strtotime($activity->activity_start_date) > strtotime($current_date))) {
				$activity->status = "Not start";
				$delayedByLabel = "";
				$taskDelayedBy = "";
				$unit = "";
				$expectedEndDateLabel = "";
				$expectedEndDateValue = "";
				$activity->color = getStatusColor("notstart");
				array_push($data['notstart'], $activity);
			} else if ($activity->actualProgress < 100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))) {
				$activity->status = "ontime";
				$activity->color = getStatusColor("ontime");
				array_push($data['ontime'], $activity);
			}
		}
		$data['total_critical'] = count($data['completed']) + count($data['delayed']) + count($data['notstart']) + count($data['ontime']);
		return $data;
	}
	public function DashboardTasksActivityListing()
	{
		$type = decrypt($this->uri->segment(3));
		$projectId = decrypt($this->uri->segment(4));
		// $data['type'] = $project->project_title;

		$project = $this->CommonMdl->getRow('tbl_project', 'project_title', array('project_id' => $projectId));
		$data['project_title'] = $project->project_title;
		$activities = $this->CommonMdl->getResult('tbl_project_task_activity', '*', array('project_id' => $projectId, 'activity_delete_status' => 'no'));
		$data['completed'] = [];
		$data['delayed'] = [];
		$data['notstart'] = [];
		$data['ontime'] = [];
		$totalDays = 0;
		$totalWeightageProgress = 0;
		foreach ($activities as $key => $activity) {
			$totalDays = $totalDays + getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
			if ($activity->project_track_id != 0) {
				$project_track = $this->CommonMdl->getRow('tbl_project_track', 'project_track_title', array('project_track_id' => $activity->project_track_id));
				$activity->project_track_title = $project_track->project_track_title;
			} else {
				$activity->project_track_title = $activity->project_track_id;
			}
			if ($activity->project_stage_id != 0) {
				$project_stage = $this->CommonMdl->getRow('tbl_project_stage', 'stage_name', array('project_stage_id' => $activity->project_stage_id));
				$activity->stage_name = $project_stage->stage_name;
			}
			$activity->actualProgress = $activity->activity_progress;
			$daysToComplete = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
			$weightage = ($daysToComplete / $totalDays);
			$activity->weightage = $weightage;
			$activity->weightageProgress = $activity->actualProgress * $weightage;
			$totalWeightageProgress = $totalWeightageProgress + $activity->weightageProgress;
			## CALCULATION OF REQUIRED %
			$daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
			$daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, date('Y-m-d'));
			$percentageRequiredInOneDay = 0;
			if ($daysDiffWithEndDate) {
				$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
			}
			$requiredPercentage = (round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2) > 100) ? 100 : round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2);
			if ($requiredPercentage < 0) {
				$requiredPercentage = 0;
			}
			$diffrenceInProgress = round(($requiredPercentage - $activity->actualProgress), 2);
			$daysDelayedOrBefore = 0;
			if ($percentageRequiredInOneDay) {
				$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;
			// if($daysDelayedOrBefore>=1){
			// 	$taskDelayedBy = $daysDelayedOrBefore;
			// }
			if ($daysDelayedOrBefore > 0) {
				$delayedByLabel = "Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days<br/>";
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days')) . "<br/>";
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
				$unit = " days<br/>";
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($activity->activity_end_date . ' - ' . $taskDelayedBy . ' days')) . "<br/>";
			}
			if ($activity->actualProgress == 100) {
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
				$parentNames = ($parentNames != "") ? $parentNames . $connector . $value : $value;
			}

			$activity->taskNames = $parentNames;
			## CALCULATION OF REQUIRED %
			## STATUS OF TASK
			$current_date = date('Y-m-d');
			// if($diffrenceInProgress<0){
			// 	echo $activity->actualProgress;exit;
			// }
			if ($taskDelayedBy && $activity->actualProgress != 100 && $diffrenceInProgress > 0) {
				$activity->status = "Delayed";
				$activity->color = getStatusColor("delayed");
				array_push($data['delayed'], $activity);
			} else if ($activity->actualProgress == 100) {
				$activity->status = "Completed";
				$activity->color = getStatusColor("completed");
				array_push($data['completed'], $activity);
			} else if ($activity->actualProgress < 100 && (strtotime($activity->activity_end_date) < strtotime($current_date))) {
				$activity->status = "Delayed";
				$activity->color = getStatusColor("delayed");
				array_push($data['delayed'], $activity);
			} else if ($activity->actualProgress == 0 && (strtotime($activity->activity_start_date) > strtotime($current_date))) {
				$activity->status = "Not Started";
				$delayedByLabel = "";
				$taskDelayedBy = "";
				$unit = "";
				$expectedEndDateLabel = "";
				$expectedEndDateValue = "";
				$activity->color = getStatusColor("notstart");
				array_push($data['notstart'], $activity);
			} else if ($activity->actualProgress < 100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))) {
				$activity->status = "Ontime";
				$activity->color = getStatusColor("ontime");
				array_push($data['ontime'], $activity);
			}
		}
		$data['activities'] = $data[$type];
		// print_data($data['activities']);
		$this->load->view('TasksActivityStatusView', $data);
	}
	public function DashboardTasksActivityListingCritical()
	{
		$type = decrypt($this->uri->segment(3));
		$projectId = decrypt($this->uri->segment(4));
		// $data['type'] = $project->project_title;

		$project = $this->CommonMdl->getRow('tbl_project', 'project_title', array('project_id' => $projectId));
		$data['project_title'] = $project->project_title;
		$activities = $this->CommonMdl->getResult('tbl_project_task_activity', '*', array('project_id' => $projectId, 'activity_delete_status' => 'no', 'activity_critical' => 'yes'));
		$data['completed'] = [];
		$data['delayed'] = [];
		$data['notstart'] = [];
		$data['ontime'] = [];
		$totalDays = 0;
		$totalWeightageProgress = 0;
		foreach ($activities as $key => $activity) {
			$totalDays = $totalDays + getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
			if ($activity->project_track_id != 0) {
				$project_track = $this->CommonMdl->getRow('tbl_project_track', 'project_track_title', array('project_track_id' => $activity->project_track_id));
				$activity->project_track_title = $project_track->project_track_title;
			} else {
				$activity->project_track_title = $activity->project_track_id;
			}
			if ($activity->project_stage_id != 0) {
				$project_stage = $this->CommonMdl->getRow('tbl_project_stage', 'stage_name', array('project_stage_id' => $activity->project_stage_id));
				$activity->stage_name = $project_stage->stage_name;
			}
			$activity->actualProgress = $activity->activity_progress;
			$daysToComplete = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
			$weightage = ($daysToComplete / $totalDays);
			$activity->weightage = $weightage;
			$activity->weightageProgress = $activity->actualProgress * $weightage;
			$totalWeightageProgress = $totalWeightageProgress + $activity->weightageProgress;
			## CALCULATION OF REQUIRED %
			$daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
			$daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, date('Y-m-d'));
			$percentageRequiredInOneDay = 0;
			if ($daysDiffWithEndDate) {
				$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
			}
			$requiredPercentage = (round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2) > 100) ? 100 : round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2);
			if ($requiredPercentage < 0) {
				$requiredPercentage = 0;
			}
			$diffrenceInProgress = round(($requiredPercentage - $activity->actualProgress), 2);
			$daysDelayedOrBefore = 0;
			if ($percentageRequiredInOneDay) {
				$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;
			// if($daysDelayedOrBefore>=1){
			// 	$taskDelayedBy = $daysDelayedOrBefore;
			// }
			if ($daysDelayedOrBefore > 0) {
				$delayedByLabel = "Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days<br/>";
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days')) . "<br/>";
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
				$unit = " days<br/>";
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($activity->activity_end_date . ' - ' . $taskDelayedBy . ' days')) . "<br/>";
			}
			if ($activity->actualProgress == 100) {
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
				$parentNames = ($parentNames != "") ? $parentNames . $connector . $value : $value;
			}

			$activity->taskNames = $parentNames;
			## CALCULATION OF REQUIRED %
			## STATUS OF TASK
			$current_date = date('Y-m-d');
			// if($diffrenceInProgress<0){
			// 	echo $activity->actualProgress;exit;
			// }
			if ($taskDelayedBy && $activity->actualProgress != 100 && $diffrenceInProgress > 0) {
				$activity->status = "Delayed";
				$activity->color = getStatusColor("delayed");
				array_push($data['delayed'], $activity);
			} else if ($activity->actualProgress == 100) {
				$activity->status = "Completed";
				$activity->color = getStatusColor("completed");
				array_push($data['completed'], $activity);
			} else if ($activity->actualProgress < 100 && (strtotime($activity->activity_end_date) < strtotime($current_date))) {
				$activity->status = "Delayed";
				$activity->color = getStatusColor("delayed");
				array_push($data['delayed'], $activity);
			} else if ($activity->actualProgress == 0 && (strtotime($activity->activity_start_date) > strtotime($current_date))) {
				$activity->status = "Not Started";
				$delayedByLabel = "";
				$taskDelayedBy = "";
				$expectedEndDateLabel = "";
				$expectedEndDateValue = "";
				$unit = "";
				$activity->color = getStatusColor("notstart");
				array_push($data['notstart'], $activity);
			} else if ($activity->actualProgress < 100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))) {
				$activity->status = "Ontime";
				$activity->color = getStatusColor("ontime");
				array_push($data['ontime'], $activity);
			}
		}
		$data['activities'] = $data[$type];
		// print_data($data['activities']);
		$this->load->view('TasksActivityStatusViewCritical', $data);
	}
	public function TotalDependentAjax($project_id)
	{
		// echo $project_id;exit;
		$dependency = $this->CustomMdl->getResultDependent('tbl_project_task_dependencies', '*', array('project_id' => $project_id));
		$taskArray = [];
		$totalTaskArr = [];
		foreach ($dependency as $key => $depend) {
			if ($depend->dependent_project_task_id != 0) {
				if (!in_array($depend->dependent_project_task_id, $taskArray)) {
					array_push($taskArray, $depend->dependent_project_task_id);
					$task = $this->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $depend->dependent_project_task_id, 'task_delete_status' => 'no'));
					if (!empty($task)) {
						$task->project_task_dependencies_id = $depend->project_task_dependencies_id;
						array_push($totalTaskArr, $task);
					}
				}
			} else if ($depend->dependent_project_track_id != 0) {
				$taskInTrack = $this->CommonMdl->getResult('tbl_project_task', '*', array('project_track_id' => $depend->dependent_project_track_id, 'project_task_parent_id' => 0, 'task_delete_status' => 'no'));
				foreach ($taskInTrack as $key => $task) {
					if (!in_array($task->project_task_id, $taskArray)) {
						array_push($taskArray, $task->project_task_id);
						$task->project_task_dependencies_id = $depend->project_task_dependencies_id;
						array_push($totalTaskArr, $task);
					}
				}
			} else {
				$taskInProject = $this->CommonMdl->getResult('tbl_project_task', '*', array('project_id' => $depend->project_id, 'project_task_parent_id' => 0, 'task_delete_status' => 'no'));
				foreach ($taskInProject as $key => $task) {
					if (!in_array($task->project_task_id, $taskArray)) {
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
			if ($daysDiffWithEndDate) {
				$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
			}
			$requiredPercentage = $dataS['totalWeightageActivityProgressRequired'];
			$task->requiredPercentage = $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
			$task->diffrenceInProgress = $diffrenceInProgress = round(($requiredPercentage - $task->progress), 2);
			$daysDelayedOrBefore = 0;
			if ($percentageRequiredInOneDay) {
				$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;
			if ($daysDelayedOrBefore > 0) {
				$delayedByLabel = "Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days<br/>";
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date . ' + ' . $taskDelayedBy . ' days')) . "<br/>";
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
				$unit = " days<br/>";
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date . ' - ' . $taskDelayedBy . ' days')) . "<br/>";
			}
			$task->taskDelayedBy = $taskDelayedBy;
			## CALCULATION OF REQUIRED %
			//print_data($task);
			$current_date = date('Y-m-d');
			if ($dataS['isCriticalDelay']) {
				$task->currentTaskStatus = "delayed";
				$task->color = getStatusColor("delayed");
				array_push($delayedTaskArr, (array)$task);
			} else if ($taskDelayedBy && $task->progress != 100 && $diffrenceInProgress > 0) {
				$task->currentTaskStatus = "delayed";
				$task->color = getStatusColor("delayed");
				array_push($delayedTaskArr, (array)$task);
			} else if ($task->progress == 100) {
				$task->currentTaskStatus = "completed";
				$task->color = getStatusColor("completed");
				array_push($completedTaskArr, (array)$task);
			} else if ($task->progress < 100 && (strtotime($task->task_end_date) < strtotime($current_date)) && $diffrenceInProgress > 0) {
				$task->currentTaskStatus = "delayed";
				$task->color = getStatusColor("delayed");
				//array_push($data['delayedTaskArr'], (array)$task);
				array_push($delayedTaskArr, (array)$task);
			} else if ($task->progress == 0 && (strtotime($task->task_start_date) > strtotime($current_date))) {
				$task->currentTaskStatus = "notstart";
				$task->color = getStatusColor("notstart");
				array_push($not_startedTaskArr, (array)$task);
				$expectedEndDateLabel = "Expected End Date : ";
				$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date)) . "<br/>";
			} else if ($task->progress < 100 && (strtotime($task->task_end_date) >= strtotime($current_date))) {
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
		$track = 'no';
		$pro_task_id_arr = array();
		foreach ($not_startedTaskArr as $taskVal) {
			// if($project_id == $taskVal['project_id']){ 
			array_push($pro_task_id_arr, $taskVal['project_task_id']);
			if ($taskVal['project_track_id'] != 0) {
				$track = 'no';
			}
			// }
		}
		$status_type = 'notstart';
		$pro_task_id_str = implode(",", $pro_task_id_arr);
		$encryptVal = encrypt($pro_task_id_str);

		$baseUrl = base_url('dashboard/projectdependentreportingtimeline/' . $status_type . '/' . $encryptVal);
		//$baseUrl = base_url('dashboard/projectdependentreportingtimeline/');
		$percentage_Completed = ($totalTask) ? round(($not_startedTask / $totalTask) * 100) : 0;
		$name = 'Not Started ' . $not_startedTask;
		$total = $not_startedTask;
		$completed = array(
			'name' => $name,
			'total1' => $totalTask,
			'y' => $percentage_Completed,
			'url' => $baseUrl,
			'total_records' => "<b>Total not started task: " . $total . "</b>",
			'total_records_current' => $total,
			'color' => "#a7a7a7"
		);
		array_push($graphData, $completed);

		## push ontime task data
		$track = 'no';
		$pro_task_id_arr = array();
		foreach ($on_timeTaskArr as $taskVal) {
			// if($project_id == $taskVal['project_id']){ 
			array_push($pro_task_id_arr, $taskVal['project_task_id']);
			if ($taskVal['project_track_id'] != 0) {
				$track = 'no';
			}
			// }
		}
		$status_type = 'ontime';
		$pro_task_id_str = implode(",", $pro_task_id_arr);
		$encryptVal = encrypt($pro_task_id_str);
		$baseUrl = base_url('dashboard/projectdependentreportingtimeline/' . $status_type . '/' . $encryptVal);

		$percentage_Completed = ($totalTask) ? round(($on_timeTask / $totalTask) * 100) : 0;
		$name = 'On Time Task ' . $on_timeTask;
		$total = $on_timeTask;
		$completed = array(
			'name' => $name,
			'total1' => $totalTask,
			'y' => $percentage_Completed,
			'url' => $baseUrl,
			'total_records' => "<b>Total on track task: " . $total . "</b>",
			'total_records_current' => $total,
			'color' => "#546de4"
		);
		array_push($graphData, $completed);


		## push delayed tasks data
		$track = 'no';
		$pro_task_id_arr = array();
		foreach ($delayedTaskArr as $taskVal) {
			// if($project_id == $taskVal['project_id']){ 
			array_push($pro_task_id_arr, $taskVal['project_task_id']);
			if ($taskVal['project_track_id'] != 0) {
				$track = 'no';
			}
			// }
		}
		//print_data($delayedTaskArr);
		$status_type = 'delayed';
		$pro_task_id_str = implode(",", $pro_task_id_arr);
		//print_data($pro_task_id_arr);
		$encryptVal = encrypt($pro_task_id_str);
		$baseUrl = base_url('dashboard/projectdependentreportingtimeline/' . $status_type . '/' . $encryptVal);

		$percentage_Completed = ($totalTask) ? round(($delayedTask / $totalTask) * 100) : 0;
		$name = 'Delayed Task ' . $delayedTask;
		$total = $delayedTask;
		$delayed = array(
			'name' => $name,
			'total1' => $totalTask,
			'y' => $percentage_Completed,
			'url' => $baseUrl,
			'total_records' => "<b>Total delayed : " . $total . "</b>",
			'total_records_current' => $total,
			'color' => "#fa6f57"
		);
		array_push($graphData, $delayed);

		## push Completed task data
		$track = 'no';
		$pro_task_id_arr = array();
		foreach ($completedTaskArr as $taskVal) {
			// if($project_id == $taskVal['project_id']){ 
			array_push($pro_task_id_arr, $taskVal['project_task_id']);
			if ($taskVal['project_track_id'] != 0) {
				$track = 'no';
			}
			// }
		}
		$status_type = 'completed';
		$pro_task_id_str = implode(",", $pro_task_id_arr);
		$encryptVal = encrypt($pro_task_id_str);
		$baseUrl = base_url('dashboard/projectdependentreportingtimeline/' . $status_type . '/' . $encryptVal);

		$percentage_Completed = ($totalTask) ? round(($completedTask / $totalTask) * 100) : 0;
		$name = 'Completed Tasks ' . $completedTask;
		$total = $completedTask;
		$completed = array(
			'name' => $name,
			'total1' => $totalTask,
			'y' => $percentage_Completed,
			'url' => $baseUrl,
			'total_records' => "<b>Total completed : " . $total . "</b>",
			'total_records_current' => $total,
			'color' => "#8eb15a"
		);
		array_push($graphData, $completed);
		return $graphData;
	}
	public function TotalDependentReverseAjax($project_id)
	{
		// echo $project_id;exit;
		$dependency = $this->CustomMdl->getResultDependent('tbl_project_task_dependencies', '*', array('dependent_project_id' => $project_id));
		$taskArray = [];
		$totalTaskArr = [];
		foreach ($dependency as $key => $depend) {
			if ($depend->dependent_project_task_id != 0) {
				if (!in_array($depend->dependent_project_task_id, $taskArray)) {
					array_push($taskArray, $depend->dependent_project_task_id);
					$task = $this->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $depend->dependent_project_task_id, 'task_delete_status' => 'no'));
					if (!empty($task)) {
						$task->project_task_dependencies_id = $depend->project_task_dependencies_id;
						array_push($totalTaskArr, $task);
					}
				}
			} else if ($depend->dependent_project_track_id != 0) {
				$taskInTrack = $this->CommonMdl->getResult('tbl_project_task', '*', array('project_track_id' => $depend->dependent_project_track_id, 'project_task_parent_id' => 0, 'task_delete_status' => 'no'));
				foreach ($taskInTrack as $key => $task) {
					if (!in_array($task->project_task_id, $taskArray)) {
						array_push($taskArray, $task->project_task_id);
						$task->project_task_dependencies_id = $depend->project_task_dependencies_id;
						array_push($totalTaskArr, $task);
					}
				}
			} else {
				$taskInProject = $this->CommonMdl->getResult('tbl_project_task', '*', array('project_id' => $depend->dependent_project_id, 'project_task_parent_id' => 0, 'task_delete_status' => 'no'));
				foreach ($taskInProject as $key => $task) {
					if (!in_array($task->project_task_id, $taskArray)) {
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
			if ($daysDiffWithEndDate) {
				$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
			}
			$requiredPercentage = $dataS['totalWeightageActivityProgressRequired'];
			$task->requiredPercentage = $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
			$task->diffrenceInProgress = $diffrenceInProgress = round(($requiredPercentage - $task->progress), 2);
			$daysDelayedOrBefore = 0;
			if ($percentageRequiredInOneDay) {
				$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;
			if ($daysDelayedOrBefore > 0) {
				$delayedByLabel = "Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days<br/>";
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date . ' + ' . $taskDelayedBy . ' days')) . "<br/>";
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
				$unit = " days<br/>";
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date . ' - ' . $taskDelayedBy . ' days')) . "<br/>";
			}
			$task->taskDelayedBy = $taskDelayedBy;
			## CALCULATION OF REQUIRED %
			//print_data($task);
			$current_date = date('Y-m-d');
			if ($dataS['isCriticalDelay']) {
				$task->currentTaskStatus = "delayed";
				$task->color = getStatusColor("delayed");
				array_push($delayedTaskArr, (array)$task);
			} else if ($taskDelayedBy && $task->progress != 100 && $diffrenceInProgress > 0) {
				$task->currentTaskStatus = "delayed";
				$task->color = getStatusColor("delayed");
				array_push($delayedTaskArr, (array)$task);
			} else if ($task->progress == 100) {
				$task->currentTaskStatus = "completed";
				$task->color = getStatusColor("completed");
				array_push($completedTaskArr, (array)$task);
			} else if ($task->progress < 100 && (strtotime($task->task_end_date) < strtotime($current_date)) && $diffrenceInProgress > 0) {
				$task->currentTaskStatus = "delayed";
				$task->color = getStatusColor("delayed");
				//array_push($data['delayedTaskArr'], (array)$task);
				array_push($delayedTaskArr, (array)$task);
			} else if ($task->progress == 0 && (strtotime($task->task_start_date) > strtotime($current_date))) {
				$task->currentTaskStatus = "notstart";
				$task->color = getStatusColor("notstart");
				array_push($not_startedTaskArr, (array)$task);
				$expectedEndDateLabel = "Expected End Date : ";
				$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date)) . "<br/>";;
			} else if ($task->progress < 100 && (strtotime($task->task_end_date) >= strtotime($current_date))) {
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


		$status_type = 'notstart';
		$baseUrl = base_url('dashboard/projectdependentreversereportingtimeline/' . $status_type);

		$percentage_Completed = ($totalTask) ? round(($not_startedTask / $totalTask) * 100) : 0;
		$name = 'Not Started ' . $not_startedTask;
		$total = $not_startedTask;
		$completed = array(
			'name' => $name,
			'total1' => $totalTask,
			'y' => $percentage_Completed,
			'url' => $baseUrl,
			'total_records' => "<b>Total not started task: " . $total . "</b>",
			'total_records_current' => $total,
			'color' => "#a7a7a7"
		);
		array_push($graphData, $completed);

		## push ontime task data

		$status_type = 'ontime';

		$baseUrl = base_url('dashboard/projectdependentreversereportingtimeline/' . $status_type);

		$percentage_Completed = ($totalTask) ? round(($on_timeTask / $totalTask) * 100) : 0;
		$name = 'On Time Task ' . $on_timeTask;
		$total = $on_timeTask;
		$completed = array(
			'name' => $name,
			'total1' => $totalTask,
			'y' => $percentage_Completed,
			'url' => $baseUrl,
			'total_records' => "<b>Total on track task: " . $total . "</b>",
			'total_records_current' => $total,
			'color' => "#546de4"
		);
		array_push($graphData, $completed);


		## push delayed tasks data

		//print_data($delayedTaskArr);
		$status_type = 'delayed';
		$baseUrl = base_url('dashboard/projectdependentreversereportingtimeline/' . $status_type);

		$percentage_Completed = ($totalTask) ? round(($delayedTask / $totalTask) * 100) : 0;
		$name = 'Delayed Task ' . $delayedTask;
		$total = $delayedTask;
		$delayed = array(
			'name' => $name,
			'total1' => $totalTask,
			'y' => $percentage_Completed,
			'url' => $baseUrl,
			'total_records' => "<b>Total delayed : " . $total . "</b>",
			'total_records_current' => $total,
			'color' => "#fa6f57"
		);
		array_push($graphData, $delayed);

		## push Completed task data

		$status_type = 'completed';
		$baseUrl = base_url('dashboard/projectdependentreversereportingtimeline/' . $status_type);

		$percentage_Completed = ($totalTask) ? round(($completedTask / $totalTask) * 100) : 0;
		$name = 'Completed Tasks ' . $completedTask;
		$total = $completedTask;
		$completed = array(
			'name' => $name,
			'total1' => $totalTask,
			'y' => $percentage_Completed,
			'url' => $baseUrl,
			'total_records' => "<b>Total completed : " . $total . "</b>",
			'total_records_current' => $total,
			'color' => "#8eb15a"
		);
		array_push($graphData, $completed);
		return $graphData;
	}

	public function getTracks()
	{
		$project_id = $this->input->post('project_id');
		$trackdata1 = $this->input->post('trackdata');
		$trackData1 = explode(',', $trackdata1);
		$tracks = $this->CommonMdl->getResult('tbl_project_track', '*', ['project_id' => $project_id]);
		$trackData = '';
		foreach ($tracks as $key => $value) {
			if (in_array($value->project_track_id, $trackData1)) {
				$trackData .= '<option value="' . $value->project_track_id . '">' . $value->project_track_title . '</option>';
			}
		}
		$data['tracks'] = $trackData;
		$data['status'] = 0;
		if (count($tracks)) {
			$data['tracks'] = '<option value="0">Select Track</option>' . $data['tracks'];
			$data['status'] = 1;
		}
		echo json_encode($data);
		exit;
	}
	public function dependreversetask()
	{
		$taskId = $this->uri->segment(3);
		$trackId = $this->uri->segment(4);
		$projectId = $this->uri->segment(5);

		$project = $this->CommonMdl->getRow('tbl_project', '*', array('project_id' => $projectId));
		$data['projectT'] = $project->project_title;
		$data['taskTitle'] = $this->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $taskId, 'task_delete_status' => 'no'));
		$taskArray = [];
		$totalTaskArr = [];
		$dependency = $this->CustomMdl->getResultDependent('tbl_project_task_dependencies', '*', array('dependent_project_task_id' => $taskId));
		foreach ($dependency as $key => $depend) {
			if (!in_array($depend->project_task_id, $taskArray)) {
				array_push($taskArray, $depend->project_task_id);
				$task = $this->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $depend->project_task_id, 'task_delete_status' => 'no'));

				$task->project_task_dependencies_id = $depend->project_task_dependencies_id;
				array_push($totalTaskArr, $task);
			}
		}
		if ($trackId) {
			$dependency = $this->CustomMdl->getResultDependent('tbl_project_task_dependencies', '*', array('dependent_project_track_id' => $trackId, 'dependent_project_task_id' => 0));
		}
		foreach ($dependency as $key => $depend) {
			if (!in_array($depend->project_task_id, $taskArray)) {
				array_push($taskArray, $depend->project_task_id);
				$task = $this->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $depend->project_task_id, 'task_delete_status' => 'no'));

				$task->project_task_dependencies_id = $depend->project_task_dependencies_id;
				array_push($totalTaskArr, $task);
			}
		}
		if ($projectId) {
			$dependency = $this->CustomMdl->getResultDependent('tbl_project_task_dependencies', '*', array('dependent_project_id' => $projectId, 'dependent_project_track_id' => 0, 'dependent_project_task_id' => 0));
		}
		foreach ($dependency as $key => $depend) {
			if (!in_array($depend->project_task_id, $taskArray)) {
				array_push($taskArray, $depend->project_task_id);
				$task = $this->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $depend->project_task_id, 'task_delete_status' => 'no'));

				$task->project_task_dependencies_id = $depend->project_task_dependencies_id;
				array_push($totalTaskArr, $task);
			}
		}
		$finalArray = [];
		$type = "depend";
		foreach ($totalTaskArr as $key => $task) {
			$id = $task->project_task_id;
			$_SESSION['task_ids'] = array();
			$childids = $this->CustomMdl->all_sub_tasks_ids($id);
			$ids = '(' . implode(',', $childids) . ')';
			## TOTAL DAYS OF CHILD ITEMS
			$sql = "SELECT MAX(activity_completed_on) as completed_date FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_task_id IN " . $ids;
			$records = $this->CustomMdl->rawQuery($sql);

			$task = $this->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $id, 'task_delete_status' => 'no'));
			//echo $task->project_task_id;exit;
			$taskChild = $this->CommonMdl->getResult('tbl_project_task', 'project_task_id', array('project_task_parent_id' => $task->project_task_id, 'task_delete_status' => 'no'));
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
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date . ' + ' . $taskDelayedBy . ' days')) . "<br/>";
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
				$unit = " days<br/>";
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date . ' - ' . $taskDelayedBy . ' days')) . "<br/>";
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
			} else if ($avgWeightageProgress < 100 && (strtotime($task->task_end_date) < strtotime($current_date))) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
			} else if ($avgWeightageProgress == 0 && (strtotime($task->task_start_date) > strtotime($current_date))) {
				$currentTaskStatus = "notstart";
				$color = getStatusColor("notstart");
				// $expectedEndDateLabel = "Expected End Date : ";
				// $expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date))."<br/>";
				$expectedEndDateValue = "";
				$expectedEndDateLabel = "";
			} else if ($avgWeightageProgress < 100 && (strtotime($task->task_end_date) >= strtotime($current_date))) {
				$currentTaskStatus = "ontime";
				$color = getStatusColor("ontime");
			}
			$task->progress = $avgWeightageProgress;
			$task->currentTaskStatus = $currentTaskStatus;
			$task->color = $color;
			$projectN = $this->CommonMdl->getRow('tbl_project', '*', array('project_id' => $task->project_id));
			$task->project_title = $projectN->project_title;
			array_push($finalArray, $task);
		}
		//print_data($finalArray);
		$data['dependentTasks'] = $finalArray;

		$this->load->view('DependTaskView', $data);
	}
	// public function activitygallery(){
	// 	$current_date = date('Y-m-d');
	// 	if(isset($_POST['q'])){
	// 		if($_POST['project_id'] == 0){
	// 			$data['activities_images'] = $this->CommonMdl->getLastUpdateImgtwoactivity(0,1000);
	// 			$data['activity_total_count'] =  count($this->CommonMdl->getLastUpdateImgtwoactivity(0,1000));
	// 			$data['all_activity_image'] = true;
	// 		}else{
	// 			$data['activities_images'] =  $this->CommonMdl->getLastUpdateImg($_POST['project_id'],'no', $_POST['date_month'], $_POST['date_year']);
	// 			$data['activity_total_count'] =  count($this->CommonMdl->getLastUpdateImg($_POST['project_id'],'no', $_POST['date_month'], $_POST['date_year']));
	// 			$data['all_activity_image'] = false;
	// 		}
	// 		$offset = $_POST['offset'];
	// 		$data['activities_images1'] = 	$data['activities_images'];
	// 		$data['activities_images'] = array_splice($data['activities_images'],$offset,30);
	// 	// Check more activities exists or not
	// 		$data['load_more'] = false;
	// 		$offset =  $offset + 30;
	// 		$data1 = array_splice($data['activities_images1'],$offset ,30);
	// 		if(count($data1) == 0){
	// 			$data['load_more'] =  true;
	// 		}
	// 		foreach ($data['activities_images'] as $key => $value) {
	// 			$activity = $this->CommonMdl->getRow('tbl_project_task_activity','activity_title',array('project_task_activity_id'=>$value['project_task_activity_id']));
	// 			$data['activities_images'][$key]['activity_title'] = $activity->activity_title;
	// 			$parent_task_id = $this->CustomMdl->rootParentTaskIdEcho($value['project_task_id']);
	// 			$task = $this->CommonMdl->getRow('tbl_project_task','task_title',array('project_task_id'=>$parent_task_id));
	// 			$data['activities_images'][$key]['task_title'] = $task->task_title;
	// 			// GET PROJECT NAME
	// 			$project = $this->CommonMdl->getRow('tbl_project','project_title',array('project_id'=>$value['project_id']));
	// 			$data['activities_images'][$key]['project_title'] = $project->project_title;
	// 			// GET PROJECT NAME
	// 						// GET DELAYED DATE & EXPECTED DATE DATA
	// 							$maxDelayedBy = 0;
	// 					$activity = $this->CommonMdl->getRow('tbl_project_task_activity', '*', ['project_task_activity_id' => $value['project_task_activity_id']]);
	// 					// if(empty($activity)){
	// 					// 	print_data($activity_image['activities_images']);
	// 					// }
	// 					$daysToCompleteActivity = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
	// 		// $weightageActivity = ($daysToCompleteActivity/$total_activites_days);
	// 		// $weightageActivityProgress = $activity->activity_progress * $weightageActivity;
	// 		// $totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;
	// 		## CALCULATION OF REQUIRED %
	// 					$activity->daysDiffWithEndDate = $daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
	// 					$activity->daysDiffWithCurrentDate = $daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, date('Y-m-d'));
	// 					$percentageRequiredInOneDay = 0;
	// 					if($daysDiffWithEndDate){
	// 						$percentageRequiredInOneDay = 100/$daysDiffWithEndDate;
	// 					}
	// 					$activity->percentageRequiredInOneDay = $percentageRequiredInOneDay;
	// 					$requiredPercentage = (round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2)>100) ? 100 : round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2);
	// 					$requiredPercentage = ($requiredPercentage<0) ? 0 : $requiredPercentage;
	// 					$activity->requiredPercentage = $requiredPercentage;
	// 					$diffrenceInProgress = round(($requiredPercentage - $activity->activity_progress), 2);
	// 					$daysDelayedOrBefore = 0;
	// 					if($percentageRequiredInOneDay){
	// 						$daysDelayedOrBefore = ceil($diffrenceInProgress/$percentageRequiredInOneDay);
	// 					}
	// 					$taskDelayedBy = 0;
	// 					## CALCULATION OF REQUIRED %
	// 					if($daysDelayedOrBefore>0){
	// 						$delayedByLabel = "Delayed by :";
	// 						$taskDelayedBy = $daysDelayedOrBefore;
	// 						$unit = " days";
	// 						$maxDelayedBy = 0;
	// 						if(strtotime($activity->activity_end_date)<strtotime(date('Y-m-d'))){
	// 							if($maxDelayedBy<strtotime(date('Y-m-d'). ' + '.$taskDelayedBy.' days')){
	// 								$maxDelayedBy = strtotime(date('Y-m-d'). ' + '.$taskDelayedBy.' days');
	// 							}
	// 						}else{
	// 							if($maxDelayedBy<strtotime($activity->activity_end_date. ' + '.$taskDelayedBy.' days')){
	// 								$maxDelayedBy = strtotime($activity->activity_end_date. ' + '.$taskDelayedBy.' days');
	// 							}
	// 						}
	// 						$activity->expectedEndDateLabel = "<br/>Expected End date: ";
	// 						$activity->expectedEndDate = Date('M j, Y',$maxDelayedBy);
	// 					}else{
	// 						$delayedByLabel = "Ahead by :";
	// 						$taskDelayedBy = $daysDelayedOrBefore * (-1);
	// 						$unit = " days";
	// 						$activity->expectedEndDateLabel = "<br/>Expected End date: ";
	// 						$activity->expectedEndDate = Date('M j, Y',strtotime($activity->activity_end_date. ' - '.$taskDelayedBy.' days'));
	// 					}

	// 					if($activity->activity_progress==100){
	// 						$delayedByLabel = "Completed On :";
	// 						$taskDelayedBy = date('M j,Y', strtotime($activity->activity_completed_on));
	// 						$unit = "";
	// 						$activity->expectedEndDate = "";
	// 						$activity->expectedEndDateLabel = "";
	// 					}
	// 		// $totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + ($activity->requiredPercentage * $weightageActivity);
	// 					$activity->delayedByLabel = $delayedByLabel;
	// 					$activity->taskDelayedBy = $taskDelayedBy;
	// 					if($taskDelayedBy && $activity->activity_progress!=100 && $diffrenceInProgress>0){
	// 						$activity->status = "delayed";
	// 						$activity->color = getStatusColor("delayed");
	// 			// array_push($activityData['delayed'], $activity);
	// 					}else if($activity->activity_progress==100){
	// 						$activity->status = "completed";
	// 						$activity->color = getStatusColor("completed");
	// 			// array_push($activityData['completed'], $activity);
	// 					}else if($activity->activity_progress<100 && (strtotime($activity->activity_end_date) < strtotime($current_date))){
	// 						$activity->status = "delayed";
	// 						$activity->color = getStatusColor("delayed");
	// 			// array_push($activityData['delayed'], $activity);
	// 					}else if($activity->activity_progress==0 && (strtotime($activity->activity_start_date) > strtotime($current_date))){
	// 						$activity->status = "notstart";
	// 						$delayedByLabel = "";
	// 						$taskDelayedBy = "";
	// 						$unit = "";
	// 						$activity->color = getStatusColor("notstart");
	// 			// array_push($activityData['notstart'], $activity);
	// 					}else if($activity->activity_progress<100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))){
	// 						$activity->status = "ontime";
	// 						$activity->color = getStatusColor("ontime");
	// 			// array_push($activityData['ontime'], $activity);
	// 					}
	// 					$activity->taskDelayedBy = $activity->taskDelayedBy.' '.$unit;
	// 					$data['activities_images'][$key]['dataStatus'] = (array)$activity;
	// 	// GET DELAYED DATE & EXPECTED DATE DATA
	// 			// GET ALL PARENT TASK NAME 
	// 			$_SESSION['task_titles'] = array();
	// 			$parents = $this->CustomMdl->allParentNames($value['project_task_id']);
	// 			$parentNames = "";
	// 			$parents = array_reverse($parents);
	// 			foreach ($parents as $key2 => $value11) {
	// 				$connector = " -> ";
	// 				$parentNames = ($parentNames!="") ? $parentNames.$connector.$value11 : $value11;
	// 			}
	// 			$data['activities_images'][$key]['all_parent_tasks_title'] = $parentNames;
	// 			// GET ALL PARENT TASK NAME 
	// 		}

	// 		// print_data($data['activities_images']);
	// 			$data['finalHTML'] = [];
	// 			$data['finalData'] = [];
	// 			if(is_array($data['activities_images'])){ 
	// 				foreach ($data['activities_images'] as $key => $value) { 
	// 					$project_name = ($data['all_activity_image'])?"Project: ".$value['project_title']."<br>":'';
	// 					$currentElementData = [];
	// 					$currentElementData['href'] = base_url(ACTIVITY_IMAGE.'/'.$value['image']);
	// 					$currentElementData['lightbox'] = 'gallery'.$value['updated_month'].$value['updated_year'];
	// 				// $currentElementData['lightbox'] = $value['activity_title'];
	// 					$currentElementData['content'] = $value['activity_title'];
	// 					$currentElementData['title'] = $project_name.'Task: '.$value['all_parent_tasks_title']."<br>Activity: ".$value['activity_title']."<br>Activity Progress: ".$value['dataStatus']['activity_progress']."%<br>".$value['dataStatus']['delayedByLabel'].' '.$value['dataStatus']['taskDelayedBy'].' '.$value['dataStatus']['expectedEndDateLabel'].$value['dataStatus']['expectedEndDate']."<br>Uploaded on: ".date('M j,Y', strtotime($value['created_on']));
	// 					$currentElementData['src'] =  base_url(ACTIVITY_IMAGE.'/'.$value['image']);
	// 					array_push($data['finalData'], $currentElementData);
	// 				}
	// 			}
	// 			echo json_encode($data);
	//    		//return $this->output->set_content_type('application/json')->set_output(json_encode($data));
	// 	}else{
	// 		$project_id = decrypt($this->uri->segment(3));
	// 		if($project_id == 0){
	// 			$data['activities_images'] = $this->CommonMdl->getLastUpdateImgtwoactivity(0,1000);
	// 			$data['all_activity_image'] = true;
	// 			$data['activity_total_count'] =  count($data['activities_images']);
	// 		}
	// 		else{
	// 			$data['activities_images'] = $this->CommonMdl->getLastUpdateImg($project_id,1000);
	// 			$data['all_activity_image'] = false;
	// 			$data['activity_total_count'] =  count($data['activities_images']);
	// 		}
	// 		$data['project_id'] = $project_id;
	// 		// STORE UNIQUE DATE
	// 			$dates = array();
	// 			foreach ($data['activities_images'] as $key1 => $activity) { 
	// 				$dates[] = date('d-m-Y', strtotime($activity['created_on']));
	// 			}
	// 			$dates = array_unique($dates);
	// 			$new = 	 array();
	// 			$new3 = array();
	// 		// STORE ACTIVITY IMAGES BASED ON MONTH & YEAR
	// 		foreach ($dates as $key1 => $single_date) {
	// 			foreach ($data['activities_images'] as $key2 => $activity_image) {
	// 				//print_data($activity_image);
	// 				$date_part = explode("-",$single_date);
	// 				if($date_part[1] == $activity_image['updated_month'] && $date_part[2] == $activity_image['updated_year']){
	// 				// if(strtotime($single_date) == strtotime(date('d-m-Y', strtotime($activity_image['created_on'])))){
	// 				// GET TOTAL ACTIVITY IMAGES COUNT
	// 					$data['activities_images'][$key2]['activity_total_count'] = count($this->CommonMdl->getLastUpdateImg($project_id,'no',$activity_image['updated_month'],$activity_image['updated_year']));
	// 			// GET ACTIVITY NAME
	// 					$activity = $this->CommonMdl->getRow('tbl_project_task_activity','activity_title',array('project_task_activity_id'=>$activity_image['project_task_activity_id']));
	// 					$data['activities_images'][$key2]['activity_title'] = $activity->activity_title;
	// 			// GET ACTIVITY NAME
	// 				// GET DELAYED DATE & EXPECTED DATE DATA
	// 						$maxDelayedBy = 0;
	// 					$activity = $this->CommonMdl->getRow('tbl_project_task_activity', '*', ['project_task_activity_id' => $activity_image['project_task_activity_id']]);
	// 					// if(empty($activity)){
	// 					// 	print_data($activity_image['activities_images']);
	// 					// }
	// 				$daysToCompleteActivity = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
	// 				// $weightageActivity = ($daysToCompleteActivity/$total_activites_days);
	// 				// $weightageActivityProgress = $activity->activity_progress * $weightageActivity;
	// 				// $totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;
	// 				## CALCULATION OF REQUIRED %
	// 					$activity->daysDiffWithEndDate = $daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
	// 					$activity->daysDiffWithCurrentDate = $daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, date('Y-m-d'));
	// 					$percentageRequiredInOneDay = 0;
	// 					if($daysDiffWithEndDate){
	// 						$percentageRequiredInOneDay = 100/$daysDiffWithEndDate;
	// 					}
	// 					$activity->percentageRequiredInOneDay = $percentageRequiredInOneDay;
	// 					$requiredPercentage = (round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2)>100) ? 100 : round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2);
	// 					$requiredPercentage = ($requiredPercentage<0) ? 0 : $requiredPercentage;
	// 					$activity->requiredPercentage = $requiredPercentage;
	// 					$diffrenceInProgress = round(($requiredPercentage - $activity->activity_progress), 2);
	// 					$daysDelayedOrBefore = 0;
	// 					if($percentageRequiredInOneDay){
	// 						$daysDelayedOrBefore = ceil($diffrenceInProgress/$percentageRequiredInOneDay);
	// 					}
	// 					$taskDelayedBy = 0;
	// 				## CALCULATION OF REQUIRED %
	// 					if($daysDelayedOrBefore>0){
	// 						$delayedByLabel = "Delayed by :";
	// 						$taskDelayedBy = $daysDelayedOrBefore;
	// 						$unit = " days";
	// 						$maxDelayedBy = 0;
	// 						if(strtotime($activity->activity_end_date)<strtotime(date('Y-m-d'))){
	// 							if($maxDelayedBy<strtotime(date('Y-m-d'). ' + '.$taskDelayedBy.' days')){
	// 								$maxDelayedBy = strtotime(date('Y-m-d'). ' + '.$taskDelayedBy.' days');
	// 							}
	// 						}else{
	// 							if($maxDelayedBy<strtotime($activity->activity_end_date. ' + '.$taskDelayedBy.' days')){
	// 								$maxDelayedBy = strtotime($activity->activity_end_date. ' + '.$taskDelayedBy.' days');
	// 							}
	// 						}
	// 						$activity->expectedEndDateLabel = "<br/>Expected End date: ";
	// 						$activity->expectedEndDate = Date('M j, Y',$maxDelayedBy);
	// 					}else{
	// 						$delayedByLabel = "Ahead by :";
	// 						$taskDelayedBy = $daysDelayedOrBefore * (-1);
	// 						$unit = " days";
	// 						$activity->expectedEndDateLabel = "<br/>Expected End date: ";
	// 						$activity->expectedEndDate = Date('M j, Y',strtotime($activity->activity_end_date. ' - '.$taskDelayedBy.' days'));
	// 					}

	// 					if($activity->activity_progress==100){
	// 						$delayedByLabel = "Completed On :";
	// 						$taskDelayedBy = date('M j,Y', strtotime($activity->activity_completed_on));
	// 						$unit = "";
	// 						$activity->expectedEndDate = "";
	// 						$activity->expectedEndDateLabel = "";
	// 					}
	// 			// $totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + ($activity->requiredPercentage * $weightageActivity);
	// 					$activity->delayedByLabel = $delayedByLabel;
	// 					$activity->taskDelayedBy = $taskDelayedBy;
	// 					if($taskDelayedBy && $activity->activity_progress!=100 && $diffrenceInProgress>0){
	// 						$activity->status = "delayed";
	// 						$activity->color = getStatusColor("delayed");
	// 			// array_push($activityData['delayed'], $activity);
	// 					}else if($activity->activity_progress==100){
	// 						$activity->status = "completed";
	// 						$activity->color = getStatusColor("completed");
	// 			// array_push($activityData['completed'], $activity);
	// 					}else if($activity->activity_progress<100 && (strtotime($activity->activity_end_date) < strtotime($current_date))){
	// 						$activity->status = "delayed";
	// 						$activity->color = getStatusColor("delayed");
	// 			// array_push($activityData['delayed'], $activity);
	// 					}else if($activity->activity_progress==0 && (strtotime($activity->activity_start_date) > strtotime($current_date))){
	// 						$activity->status = "notstart";
	// 						$delayedByLabel = "";
	// 						$taskDelayedBy = "";
	// 						$unit = "";
	// 						$activity->color = getStatusColor("notstart");
	// 			// array_push($activityData['notstart'], $activity);
	// 					}else if($activity->activity_progress<100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))){
	// 						$activity->status = "ontime";
	// 						$activity->color = getStatusColor("ontime");
	// 			// array_push($activityData['ontime'], $activity);
	// 					}
	// 					$activity->taskDelayedBy = $activity->taskDelayedBy.' '.$unit;
	// 					$data['activities_images'][$key2]['dataStatus'] = (array)$activity;
	// 			// GET DELAYED DATE & EXPECTED DATE DATA
	// 				// GET ALL PARENT TASK NAME 
	// 					$_SESSION['task_titles'] = array();
	// 					$parents = $this->CustomMdl->allParentNames($activity_image['project_task_id']);
	// 					$parentNames = "";
	// 					$parents = array_reverse($parents);
	// 					foreach ($parents as $key3 => $value) {
	// 						$connector = " -> ";
	// 						$parentNames = ($parentNames!="") ? $parentNames.$connector.$value : $value;
	// 					}
	// 					$data['activities_images'][$key2]['all_parent_tasks_title'] = $parentNames;
	// 			// GET ALL PARENT TASK NAME 
	// 			// GET PROJECT NAME
	// 					$project = $this->CommonMdl->getRow('tbl_project','project_title',array('project_id'=>$activity_image['project_id']));
	// 					$data['activities_images'][$key2]['project_title'] = $project->project_title;
	// 			// GET PROJECT NAME
	// 					// GET TASK NAME
	// 					$parent_task_id = $this->CustomMdl->rootParentTaskIdEcho($activity_image['project_task_id']);
	// 					$task = $this->CommonMdl->getRow('tbl_project_task','task_title',array('project_task_id'=>$parent_task_id));
	// 					$data['activities_images'][$key2]['task_title'] = $task->task_title;
	// 					$new[] = $data['activities_images'][$key2];
	// 				}
	// 			}
	// 			$new3[date('M, Y', strtotime($single_date))] = $new;
	// 			$new = array();
	// 		}
	// 		$data['activities_images'] = $new3;
	// 		// print_data($data['activities_images']);
	// 		$this->load->view('ActivityGalleryView',$data);
	// 	}
	// }


	// public function managementgallery(){
	// 	$current_date = date('Y-m-d');
	// 	if(isset($_POST['q'])){
	// 		if($_POST['project_id'] == 0){
	// 			$data['activities_images'] = $this->CommonMdl->getLastUpdateImgtwoactivity(0,1000);
	// 			$data['activity_total_count'] =  count($this->CommonMdl->getLastUpdateImgtwoactivity(0,1000));
	// 			$data['all_activity_image'] = true;
	// 		}else{
	// 			$data['activities_images'] =  $this->CommonMdl->getLastUpdateImg($_POST['project_id'],'no', $_POST['date_month'], $_POST['date_year']);
	// 			$data['activity_total_count'] =  count($this->CommonMdl->getLastUpdateImg($_POST['project_id'],'no', $_POST['date_month'], $_POST['date_year']));
	// 			$data['all_activity_image'] = false;
	// 		}
	// 		$offset = $_POST['offset'];
	// 		$data['activities_images1'] = 	$data['activities_images'];
	// 		$data['activities_images'] = array_splice($data['activities_images'],$offset,30);
	// 	// Check more activities exists or not
	// 		$data['load_more'] = false;
	// 		$offset =  $offset + 30;
	// 		$data1 = array_splice($data['activities_images1'],$offset ,30);
	// 		if(count($data1) == 0){
	// 			$data['load_more'] =  true;
	// 		}
	// 		foreach ($data['activities_images'] as $key => $value) {
	// 			$activity = $this->CommonMdl->getRow('tbl_project_task_activity','activity_title',array('project_task_activity_id'=>$value['project_task_activity_id']));
	// 			$data['activities_images'][$key]['activity_title'] = $activity->activity_title;
	// 			$parent_task_id = $this->CustomMdl->rootParentTaskIdEcho($value['project_task_id']);
	// 			$task = $this->CommonMdl->getRow('tbl_project_task','task_title',array('project_task_id'=>$parent_task_id));
	// 			$data['activities_images'][$key]['task_title'] = $task->task_title;
	// 			// GET PROJECT NAME
	// 			$project = $this->CommonMdl->getRow('tbl_project','project_title',array('project_id'=>$value['project_id']));
	// 			$data['activities_images'][$key]['project_title'] = $project->project_title;
	// 			// GET PROJECT NAME
	// 						// GET DELAYED DATE & EXPECTED DATE DATA
	// 							$maxDelayedBy = 0;
	// 					$activity = $this->CommonMdl->getRow('tbl_project_task_activity', '*', ['project_task_activity_id' => $value['project_task_activity_id']]);
	// 					// if(empty($activity)){
	// 					// 	print_data($activity_image['activities_images']);
	// 					// }
	// 					$daysToCompleteActivity = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
	// 		// $weightageActivity = ($daysToCompleteActivity/$total_activites_days);
	// 		// $weightageActivityProgress = $activity->activity_progress * $weightageActivity;
	// 		// $totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;
	// 		## CALCULATION OF REQUIRED %
	// 					$activity->daysDiffWithEndDate = $daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
	// 					$activity->daysDiffWithCurrentDate = $daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, date('Y-m-d'));
	// 					$percentageRequiredInOneDay = 0;
	// 					if($daysDiffWithEndDate){
	// 						$percentageRequiredInOneDay = 100/$daysDiffWithEndDate;
	// 					}
	// 					$activity->percentageRequiredInOneDay = $percentageRequiredInOneDay;
	// 					$requiredPercentage = (round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2)>100) ? 100 : round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2);
	// 					$requiredPercentage = ($requiredPercentage<0) ? 0 : $requiredPercentage;
	// 					$activity->requiredPercentage = $requiredPercentage;
	// 					$diffrenceInProgress = round(($requiredPercentage - $activity->activity_progress), 2);
	// 					$daysDelayedOrBefore = 0;
	// 					if($percentageRequiredInOneDay){
	// 						$daysDelayedOrBefore = ceil($diffrenceInProgress/$percentageRequiredInOneDay);
	// 					}
	// 					$taskDelayedBy = 0;
	// 					## CALCULATION OF REQUIRED %
	// 					if($daysDelayedOrBefore>0){
	// 						$delayedByLabel = "Delayed by :";
	// 						$taskDelayedBy = $daysDelayedOrBefore;
	// 						$unit = " days";
	// 						$maxDelayedBy = 0;
	// 						if(strtotime($activity->activity_end_date)<strtotime(date('Y-m-d'))){
	// 							if($maxDelayedBy<strtotime(date('Y-m-d'). ' + '.$taskDelayedBy.' days')){
	// 								$maxDelayedBy = strtotime(date('Y-m-d'). ' + '.$taskDelayedBy.' days');
	// 							}
	// 						}else{
	// 							if($maxDelayedBy<strtotime($activity->activity_end_date. ' + '.$taskDelayedBy.' days')){
	// 								$maxDelayedBy = strtotime($activity->activity_end_date. ' + '.$taskDelayedBy.' days');
	// 							}
	// 						}
	// 						$activity->expectedEndDateLabel = "<br/>Expected End date: ";
	// 						$activity->expectedEndDate = Date('M j, Y',$maxDelayedBy);
	// 					}else{
	// 						$delayedByLabel = "Ahead by :";
	// 						$taskDelayedBy = $daysDelayedOrBefore * (-1);
	// 						$unit = " days";
	// 						$activity->expectedEndDateLabel = "<br/>Expected End date: ";
	// 						$activity->expectedEndDate = Date('M j, Y',strtotime($activity->activity_end_date. ' - '.$taskDelayedBy.' days'));
	// 					}

	// 					if($activity->activity_progress==100){
	// 						$delayedByLabel = "Completed On :";
	// 						$taskDelayedBy = date('M j,Y', strtotime($activity->activity_completed_on));
	// 						$unit = "";
	// 						$activity->expectedEndDate = "";
	// 						$activity->expectedEndDateLabel = "";
	// 					}
	// 		// $totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + ($activity->requiredPercentage * $weightageActivity);
	// 					$activity->delayedByLabel = $delayedByLabel;
	// 					$activity->taskDelayedBy = $taskDelayedBy;
	// 					if($taskDelayedBy && $activity->activity_progress!=100 && $diffrenceInProgress>0){
	// 						$activity->status = "delayed";
	// 						$activity->color = getStatusColor("delayed");
	// 			// array_push($activityData['delayed'], $activity);
	// 					}else if($activity->activity_progress==100){
	// 						$activity->status = "completed";
	// 						$activity->color = getStatusColor("completed");
	// 			// array_push($activityData['completed'], $activity);
	// 					}else if($activity->activity_progress<100 && (strtotime($activity->activity_end_date) < strtotime($current_date))){
	// 						$activity->status = "delayed";
	// 						$activity->color = getStatusColor("delayed");
	// 			// array_push($activityData['delayed'], $activity);
	// 					}else if($activity->activity_progress==0 && (strtotime($activity->activity_start_date) > strtotime($current_date))){
	// 						$activity->status = "notstart";
	// 						$delayedByLabel = "";
	// 						$taskDelayedBy = "";
	// 						$unit = "";
	// 						$activity->color = getStatusColor("notstart");
	// 			// array_push($activityData['notstart'], $activity);
	// 					}else if($activity->activity_progress<100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))){
	// 						$activity->status = "ontime";
	// 						$activity->color = getStatusColor("ontime");
	// 			// array_push($activityData['ontime'], $activity);
	// 					}
	// 					$activity->taskDelayedBy = $activity->taskDelayedBy.' '.$unit;
	// 					$data['activities_images'][$key]['dataStatus'] = (array)$activity;
	// 			// GET DELAYED DATE & EXPECTED DATE DATA
	// 			// GET ALL PARENT TASK NAME 
	// 			$_SESSION['task_titles'] = array();
	// 			$parents = $this->CustomMdl->allParentNames($value['project_task_id']);
	// 			$parentNames = "";
	// 			$parents = array_reverse($parents);
	// 			foreach ($parents as $key2 => $value11) {
	// 				$connector = " -> ";
	// 				$parentNames = ($parentNames!="") ? $parentNames.$connector.$value11 : $value11;
	// 			}
	// 			$data['activities_images'][$key]['all_parent_tasks_title'] = $parentNames;
	// 			// GET ALL PARENT TASK NAME 
	// 			}

	// 		// print_data($data['activities_images']);
	// 			$data['finalHTML'] = [];
	// 			$data['finalData'] = [];
	// 			if(is_array($data['activities_images'])){ 
	// 				foreach ($data['activities_images'] as $key => $value) { 
	// 				$project_name = ($data['all_activity_image'])?"Project: ".$value['project_title']."<br>":'';
	// 				$currentElementData = [];
	// 				$currentElementData['href'] = base_url(ACTIVITY_IMAGE.'/'.$value['image']);
	// 				$currentElementData['lightbox'] = 'gallery'.$value['updated_month'].$value['updated_year'];
	// 			// $currentElementData['lightbox'] = $value['activity_title'];
	// 				$currentElementData['content'] = $value['activity_title'];
	// 				$currentElementData['title'] = $project_name.'Task: '.$value['all_parent_tasks_title']."<br>Activity: ".$value['activity_title']."<br>Activity Progress: ".$value['dataStatus']['activity_progress']."%<br>".$value['dataStatus']['delayedByLabel'].' '.$value['dataStatus']['taskDelayedBy'].' '.$value['dataStatus']['expectedEndDateLabel'].$value['dataStatus']['expectedEndDate']."<br>Uploaded on: ".date('M j,Y', strtotime($value['created_on']));
	// 				$currentElementData['src'] =  base_url(ACTIVITY_IMAGE.'/'.$value['image']);
	// 				array_push($data['finalData'], $currentElementData);
	// 			}
	// 		}
	// 		echo json_encode($data);
	//   		//return $this->output->set_content_type('application/json')->set_output(json_encode($data));
	// 	}else{
	// 		$project_id = decrypt($this->uri->segment(3));
	// 		if($project_id == 0){
	// 			$data['activities_images'] = $this->CommonMdl->getLastUpdateImgtwoactivity(0,1000);
	// 			$data['all_activity_image'] = true;
	// 			$data['activity_total_count'] =  count($data['activities_images']);
	// 		}
	// 		else{
	// 			$data['activities_images'] = $this->CommonMdl->getLastUpdateImg($project_id,1000);
	// 			$data['all_activity_image'] = false;
	// 			$data['activity_total_count'] =  count($data['activities_images']);
	// 		}
	// 		$data['project_id'] = $project_id;
	// 	// STORE UNIQUE DATE
	// 		$dates = array();
	// 		foreach ($data['activities_images'] as $key1 => $activity) { 
	// 			$dates[] = date('d-m-Y', strtotime($activity['created_on']));
	// 		}
	// 		$dates = array_unique($dates);
	// 		$new = 	 array();
	// 		$new3 = array();
	// 	// STORE ACTIVITY IMAGES BASED ON MONTH & YEAR
	// 		foreach ($dates as $key1 => $single_date) {
	// 			foreach ($data['activities_images'] as $key2 => $activity_image) {
	// 				//print_data($activity_image);
	// 				$date_part = explode("-",$single_date);
	// 				if($date_part[1] == $activity_image['updated_month'] && $date_part[2] == $activity_image['updated_year']){
	// 	// if(strtotime($single_date) == strtotime(date('d-m-Y', strtotime($activity_image['created_on'])))){
	// 	// GET TOTAL ACTIVITY IMAGES COUNT
	// 					$data['activities_images'][$key2]['activity_total_count'] = count($this->CommonMdl->getLastUpdateImg($project_id,'no',$activity_image['updated_month'],$activity_image['updated_year']));
	// 	// GET ACTIVITY NAME
	// 					$activity = $this->CommonMdl->getRow('tbl_project_task_activity','activity_title',array('project_task_activity_id'=>$activity_image['project_task_activity_id']));
	// 					$data['activities_images'][$key2]['activity_title'] = $activity->activity_title;
	// 	// GET ACTIVITY NAME
	// 		// GET DELAYED DATE & EXPECTED DATE DATA
	// 						$maxDelayedBy = 0;
	// 					$activity = $this->CommonMdl->getRow('tbl_project_task_activity', '*', ['project_task_activity_id' => $activity_image['project_task_activity_id']]);
	// 					// if(empty($activity)){
	// 					// 	print_data($activity_image['activities_images']);
	// 					// }
	// 				$daysToCompleteActivity = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
	// 		// $weightageActivity = ($daysToCompleteActivity/$total_activites_days);
	// 		// $weightageActivityProgress = $activity->activity_progress * $weightageActivity;
	// 		// $totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;
	// 		## CALCULATION OF REQUIRED %
	// 					$activity->daysDiffWithEndDate = $daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
	// 					$activity->daysDiffWithCurrentDate = $daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, date('Y-m-d'));
	// 					$percentageRequiredInOneDay = 0;
	// 					if($daysDiffWithEndDate){
	// 						$percentageRequiredInOneDay = 100/$daysDiffWithEndDate;
	// 					}
	// 					$activity->percentageRequiredInOneDay = $percentageRequiredInOneDay;
	// 					$requiredPercentage = (round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2)>100) ? 100 : round($percentageRequiredInOneDay*$daysDiffWithCurrentDate,2);
	// 					$requiredPercentage = ($requiredPercentage<0) ? 0 : $requiredPercentage;
	// 					$activity->requiredPercentage = $requiredPercentage;
	// 					$diffrenceInProgress = round(($requiredPercentage - $activity->activity_progress), 2);
	// 					$daysDelayedOrBefore = 0;
	// 					if($percentageRequiredInOneDay){
	// 						$daysDelayedOrBefore = ceil($diffrenceInProgress/$percentageRequiredInOneDay);
	// 					}
	// 					$taskDelayedBy = 0;
	// 		## CALCULATION OF REQUIRED %
	// 					if($daysDelayedOrBefore>0){
	// 						$delayedByLabel = "Delayed by :";
	// 						$taskDelayedBy = $daysDelayedOrBefore;
	// 						$unit = " days";
	// 						$maxDelayedBy = 0;
	// 						if(strtotime($activity->activity_end_date)<strtotime(date('Y-m-d'))){
	// 							if($maxDelayedBy<strtotime(date('Y-m-d'). ' + '.$taskDelayedBy.' days')){
	// 								$maxDelayedBy = strtotime(date('Y-m-d'). ' + '.$taskDelayedBy.' days');
	// 							}
	// 						}else{
	// 							if($maxDelayedBy<strtotime($activity->activity_end_date. ' + '.$taskDelayedBy.' days')){
	// 								$maxDelayedBy = strtotime($activity->activity_end_date. ' + '.$taskDelayedBy.' days');
	// 							}
	// 						}
	// 						$activity->expectedEndDateLabel = "<br/>Expected End date: ";
	// 						$activity->expectedEndDate = Date('M j, Y',$maxDelayedBy);
	// 					}else{
	// 						$delayedByLabel = "Ahead by :";
	// 						$taskDelayedBy = $daysDelayedOrBefore * (-1);
	// 						$unit = " days";
	// 						$activity->expectedEndDateLabel = "<br/>Expected End date: ";
	// 						$activity->expectedEndDate = Date('M j, Y',strtotime($activity->activity_end_date. ' - '.$taskDelayedBy.' days'));
	// 					}

	// 					if($activity->activity_progress==100){
	// 						$delayedByLabel = "Completed On :";
	// 						$taskDelayedBy = date('M j,Y', strtotime($activity->activity_completed_on));
	// 						$unit = "";
	// 						$activity->expectedEndDate = "";
	// 						$activity->expectedEndDateLabel = "";
	// 					}
	// 		// $totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + ($activity->requiredPercentage * $weightageActivity);
	// 					$activity->delayedByLabel = $delayedByLabel;
	// 					$activity->taskDelayedBy = $taskDelayedBy;
	// 					if($taskDelayedBy && $activity->activity_progress!=100 && $diffrenceInProgress>0){
	// 						$activity->status = "delayed";
	// 						$activity->color = getStatusColor("delayed");
	// 			// array_push($activityData['delayed'], $activity);
	// 					}else if($activity->activity_progress==100){
	// 						$activity->status = "completed";
	// 						$activity->color = getStatusColor("completed");
	// 			// array_push($activityData['completed'], $activity);
	// 					}else if($activity->activity_progress<100 && (strtotime($activity->activity_end_date) < strtotime($current_date))){
	// 						$activity->status = "delayed";
	// 						$activity->color = getStatusColor("delayed");
	// 			// array_push($activityData['delayed'], $activity);
	// 					}else if($activity->activity_progress==0 && (strtotime($activity->activity_start_date) > strtotime($current_date))){
	// 						$activity->status = "notstart";
	// 						$delayedByLabel = "";
	// 						$taskDelayedBy = "";
	// 						$unit = "";
	// 						$activity->color = getStatusColor("notstart");
	// 			// array_push($activityData['notstart'], $activity);
	// 					}else if($activity->activity_progress<100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))){
	// 						$activity->status = "ontime";
	// 						$activity->color = getStatusColor("ontime");
	// 			// array_push($activityData['ontime'], $activity);
	// 					}
	// 					$activity->taskDelayedBy = $activity->taskDelayedBy.' '.$unit;
	// 					$data['activities_images'][$key2]['dataStatus'] = (array)$activity;
	// 					// GET DELAYED DATE & EXPECTED DATE DATA
	// 					// GET ALL PARENT TASK NAME 
	// 					$_SESSION['task_titles'] = array();
	// 					$parents = $this->CustomMdl->allParentNames($activity_image['project_task_id']);
	// 					$parentNames = "";
	// 					$parents = array_reverse($parents);
	// 					foreach ($parents as $key3 => $value) {
	// 						$connector = " -> ";
	// 						$parentNames = ($parentNames!="") ? $parentNames.$connector.$value : $value;
	// 					}
	// 					$data['activities_images'][$key2]['all_parent_tasks_title'] = $parentNames;
	// 					// GET ALL PARENT TASK NAME 
	// 					// GET PROJECT NAME
	// 					$project = $this->CommonMdl->getRow('tbl_project','project_title',array('project_id'=>$activity_image['project_id']));
	// 					$data['activities_images'][$key2]['project_title'] = $project->project_title;
	// 					// GET PROJECT NAME
	// 					// GET TASK NAME
	// 					$parent_task_id = $this->CustomMdl->rootParentTaskIdEcho($activity_image['project_task_id']);
	// 					$task = $this->CommonMdl->getRow('tbl_project_task','task_title',array('project_task_id'=>$parent_task_id));
	// 					$data['activities_images'][$key2]['task_title'] = $task->task_title;
	// 					$new[] = $data['activities_images'][$key2];
	// 				}
	// 			}
	// 			$new3[date('M, Y', strtotime($single_date))] = $new;
	// 			$new = array();
	// 		}
	// 		$data['activities_images'] = $new3;
	// 		// print_data($data['activities_images']);
	// 		$this->load->view('dashboard/ProjectGalleryView',$data);
	// 	}
	// }

	public function activitygallery()
	{
		$data['usersProject'] = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		$current_date = date('Y-m-d');
		if (isset($_POST['q'])) {
			if ($_POST['project_id'] == 0) {
				$data['activities_images'] = $this->CommonMdl->getLastUpdateImgtwoactivity(0, 1000);
				$data['activity_total_count'] =  count($this->CommonMdl->getLastUpdateImgtwoactivity(0, 1000));
				$data['all_activity_image'] = true;
			} else {
				$data['activities_images'] =  $this->CommonMdl->getLastUpdateImg($_POST['project_id'], 'no', $_POST['date_month'], $_POST['date_year']);
				$data['activity_total_count'] =  count($this->CommonMdl->getLastUpdateImg($_POST['project_id'], 'no', $_POST['date_month'], $_POST['date_year']));
				$data['all_activity_image'] = false;
			}
			$offset = $_POST['offset'];
			$data['activities_images1'] = 	$data['activities_images'];
			$data['activities_images'] = array_splice($data['activities_images'], $offset, 30);
			// Check more activities exists or not
			$data['load_more'] = false;
			$offset =  $offset + 30;
			$data1 = array_splice($data['activities_images1'], $offset, 30);
			if (count($data1) == 0) {
				$data['load_more'] =  true;
			}
			foreach ($data['activities_images'] as $key => $value) {
				$activity = $this->CommonMdl->getRow('tbl_project_task_activity', 'activity_title', array('project_task_activity_id' => $value['project_task_activity_id']));
				$data['activities_images'][$key]['activity_title'] = $activity->activity_title;
				$parent_task_id = $this->CustomMdl->rootParentTaskIdEcho($value['project_task_id']);
				$task = $this->CommonMdl->getRow('tbl_project_task', 'task_title', array('project_task_id' => $parent_task_id));
				$data['activities_images'][$key]['task_title'] = $task->task_title;
				// GET PROJECT NAME
				$project = $this->CommonMdl->getRow('tbl_project', 'project_title', array('project_id' => $value['project_id']));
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
				if ($daysDiffWithEndDate) {
					$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
				}
				$activity->percentageRequiredInOneDay = $percentageRequiredInOneDay;
				$requiredPercentage = (round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2) > 100) ? 100 : round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2);
				$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
				$activity->requiredPercentage = $requiredPercentage;
				$diffrenceInProgress = round(($requiredPercentage - $activity->activity_progress), 2);
				$daysDelayedOrBefore = 0;
				if ($percentageRequiredInOneDay) {
					$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
				}
				$taskDelayedBy = 0;
				## CALCULATION OF REQUIRED %
				if ($daysDelayedOrBefore > 0) {
					$delayedByLabel = "Delayed by :";
					$taskDelayedBy = $daysDelayedOrBefore;
					$unit = " days";
					$maxDelayedBy = 0;
					if (strtotime($activity->activity_end_date) < strtotime(date('Y-m-d'))) {
						if ($maxDelayedBy < strtotime(date('Y-m-d') . ' + ' . $taskDelayedBy . ' days')) {
							$maxDelayedBy = strtotime(date('Y-m-d') . ' + ' . $taskDelayedBy . ' days');
						}
					} else {
						if ($maxDelayedBy < strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days')) {
							$maxDelayedBy = strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days');
						}
					}
					$activity->expectedEndDateLabel = "<br/>Expected End date: ";
					$activity->expectedEndDate = Date('M j, Y', $maxDelayedBy);
				} else {
					$delayedByLabel = "Ahead by :";
					$taskDelayedBy = $daysDelayedOrBefore * (-1);
					$unit = " days";
					$activity->expectedEndDateLabel = "<br/>Expected End date: ";
					$activity->expectedEndDate = Date('M j, Y', strtotime($activity->activity_end_date . ' - ' . $taskDelayedBy . ' days'));
				}

				if ($activity->activity_progress == 100) {
					$delayedByLabel = "Completed On :";
					$taskDelayedBy = date('M j,Y', strtotime($activity->activity_completed_on));
					$unit = "";
					$activity->expectedEndDate = "";
					$activity->expectedEndDateLabel = "";
				}
				// $totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + ($activity->requiredPercentage * $weightageActivity);
				$activity->delayedByLabel = $delayedByLabel;
				$activity->taskDelayedBy = $taskDelayedBy;
				if ($taskDelayedBy && $activity->activity_progress != 100 && $diffrenceInProgress > 0) {
					$activity->status = "delayed";
					$activity->color = getStatusColor("delayed");
					// array_push($activityData['delayed'], $activity);
				} else if ($activity->activity_progress == 100) {
					$activity->status = "completed";
					$activity->color = getStatusColor("completed");
					// array_push($activityData['completed'], $activity);
				} else if ($activity->activity_progress < 100 && (strtotime($activity->activity_end_date) < strtotime($current_date))) {
					$activity->status = "delayed";
					$activity->color = getStatusColor("delayed");
					// array_push($activityData['delayed'], $activity);
				} else if ($activity->activity_progress == 0 && (strtotime($activity->activity_start_date) > strtotime($current_date))) {
					$activity->status = "notstart";
					$delayedByLabel = "";
					$taskDelayedBy = "";
					$unit = "";
					$activity->color = getStatusColor("notstart");
					// array_push($activityData['notstart'], $activity);
				} else if ($activity->activity_progress < 100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))) {
					$activity->status = "ontime";
					$activity->color = getStatusColor("ontime");
					// array_push($activityData['ontime'], $activity);
				}
				$activity->taskDelayedBy = $activity->taskDelayedBy . ' ' . $unit;
				$data['activities_images'][$key]['dataStatus'] = (array)$activity;
				// GET DELAYED DATE & EXPECTED DATE DATA
				// GET ALL PARENT TASK NAME 
				$_SESSION['task_titles'] = array();
				$parents = $this->CustomMdl->allParentNames($value['project_task_id']);
				$parentNames = "";
				$parents = array_reverse($parents);
				foreach ($parents as $key2 => $value11) {
					$connector = " -> ";
					$parentNames = ($parentNames != "") ? $parentNames . $connector . $value11 : $value11;
				}
				$data['activities_images'][$key]['all_parent_tasks_title'] = $parentNames;
				// GET ALL PARENT TASK NAME 
			}

			// print_data($data['activities_images']);
			$data['finalHTML'] = [];
			$data['finalData'] = [];
			if (is_array($data['activities_images'])) {
				foreach ($data['activities_images'] as $key => $value) {
					$project_name = ($data['all_activity_image']) ? "Project: " . $value['project_title'] . "<br>" : '';
					$currentElementData = [];
					$currentElementData['href'] = base_url(ACTIVITY_IMAGE . '/' . $value['image']);
					$currentElementData['lightbox'] = 'gallery' . $value['updated_month'] . $value['updated_year'];
					// $currentElementData['lightbox'] = $value['activity_title'];
					$currentElementData['content'] = $value['activity_title'];
					$currentElementData['title'] = $project_name . 'Task: ' . $value['all_parent_tasks_title'] . "<br>Activity: " . $value['activity_title'] . "<br>Activity Progress: " . $value['dataStatus']['activity_progress'] . "%<br>" . $value['dataStatus']['delayedByLabel'] . ' ' . $value['dataStatus']['taskDelayedBy'] . ' ' . $value['dataStatus']['expectedEndDateLabel'] . $value['dataStatus']['expectedEndDate'] . "<br>Uploaded on: " . date('M j,Y', strtotime($value['created_on']));
					$currentElementData['src'] =  base_url(ACTIVITY_IMAGE . '/' . $value['image']);
					array_push($data['finalData'], $currentElementData);
				}
			}
			echo json_encode($data);
			//return $this->output->set_content_type('application/json')->set_output(json_encode($data));
		} else {
			$project_id = decrypt($this->uri->segment(3));

			if ($project_id == 0) {
				$data['activities_images'] = $this->CommonMdl->getLastUpdateImgtwoactivity(0, 1000);
				$data['all_activity_image'] = true;
				$data['activity_total_count'] =  count($data['activities_images']);
			} else {
				$data['activities_images'] = $this->CommonMdl->getLastUpdateImg($project_id, 1000);
				$data['all_activity_image'] = false;
				$data['activity_total_count'] =  count($data['activities_images']);
			}

			//code start for aqi images
			$data['aqi_images'] = $this->CommonMdl->getAllAqiImges($project_id);
			// $data['aqi_images']['activity_total_count']=count($data['aqi_images']);

			// print_data($data['activities_images']);
			// print_data($data['aqi_images']);

			$data['project_id'] = $project_id;
			// STORE UNIQUE DATE
			$dates = array();


			foreach ($data['activities_images'] as $key1 => $activity) {
				$dates[] = date('d-m-Y', strtotime($activity['created_on']));
			}
			foreach ($data['aqi_images'] as $key1 => $aqi) {
				$dates[] = date('d-m-Y', strtotime($aqi['created_on']));
			}


			// sort array with given user-defined function
			// print_data($dates);

			$dates = array_unique($dates);
			$new = 	 array();
			$new3 = array();
			// print_data($dates);

			// print_data($data['activities_images']);

			// STORE ACTIVITY IMAGES BASED ON MONTH & YEAR

			// print_data($dates);
			foreach ($dates as $key1 => $single_date) {
				foreach ($data['activities_images'] as $key2 => $activity_image) {

					//print_data($activity_image);
					$date_part = explode("-", $single_date);
					// print_data($date_part);
					if ($date_part[1] == $activity_image['updated_month'] && $date_part[2] == $activity_image['updated_year']) {
						// if(strtotime($single_date) == strtotime(date('d-m-Y', strtotime($activity_image['created_on'])))){
						// GET TOTAL ACTIVITY IMAGES COUNT
						$data['activities_images'][$key2]['activity_total_count'] = count($this->CommonMdl->getLastUpdateImg($project_id, 'no', $activity_image['updated_month'], $activity_image['updated_year']));
						// GET ACTIVITY NAME
						$activity = $this->CommonMdl->getRow('tbl_project_task_activity', 'activity_title', array('project_task_activity_id' => $activity_image['project_task_activity_id']));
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
						if ($daysDiffWithEndDate) {
							$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
						}
						$activity->percentageRequiredInOneDay = $percentageRequiredInOneDay;
						$requiredPercentage = (round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2) > 100) ? 100 : round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2);
						$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
						$activity->requiredPercentage = $requiredPercentage;
						$diffrenceInProgress = round(($requiredPercentage - $activity->activity_progress), 2);
						$daysDelayedOrBefore = 0;
						if ($percentageRequiredInOneDay) {
							$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
						}
						$taskDelayedBy = 0;
						## CALCULATION OF REQUIRED %
						if ($daysDelayedOrBefore > 0) {
							$delayedByLabel = "Delayed by :";
							$taskDelayedBy = $daysDelayedOrBefore;
							$unit = " days";
							$maxDelayedBy = 0;
							if (strtotime($activity->activity_end_date) < strtotime(date('Y-m-d'))) {
								if ($maxDelayedBy < strtotime(date('Y-m-d') . ' + ' . $taskDelayedBy . ' days')) {
									$maxDelayedBy = strtotime(date('Y-m-d') . ' + ' . $taskDelayedBy . ' days');
								}
							} else {
								if ($maxDelayedBy < strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days')) {
									$maxDelayedBy = strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days');
								}
							}
							$activity->expectedEndDateLabel = "<br/>Expected End date: ";
							$activity->expectedEndDate = Date('M j, Y', $maxDelayedBy);
						} else {
							$delayedByLabel = "Ahead by :";
							$taskDelayedBy = $daysDelayedOrBefore * (-1);
							$unit = " days";
							$activity->expectedEndDateLabel = "<br/>Expected End date: ";
							$activity->expectedEndDate = Date('M j, Y', strtotime($activity->activity_end_date . ' - ' . $taskDelayedBy . ' days'));
						}

						if ($activity->activity_progress == 100) {
							$delayedByLabel = "Completed On :";
							$taskDelayedBy = date('M j,Y', strtotime($activity->activity_completed_on));
							$unit = "";
							$activity->expectedEndDate = "";
							$activity->expectedEndDateLabel = "";
						}
						// $totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + ($activity->requiredPercentage * $weightageActivity);
						$activity->delayedByLabel = $delayedByLabel;
						$activity->taskDelayedBy = $taskDelayedBy;
						if ($taskDelayedBy && $activity->activity_progress != 100 && $diffrenceInProgress > 0) {
							$activity->status = "delayed";
							$activity->color = getStatusColor("delayed");
							// array_push($activityData['delayed'], $activity);
						} else if ($activity->activity_progress == 100) {
							$activity->status = "completed";
							$activity->color = getStatusColor("completed");
							// array_push($activityData['completed'], $activity);
						} else if ($activity->activity_progress < 100 && (strtotime($activity->activity_end_date) < strtotime($current_date))) {
							$activity->status = "delayed";
							$activity->color = getStatusColor("delayed");
							// array_push($activityData['delayed'], $activity);
						} else if ($activity->activity_progress == 0 && (strtotime($activity->activity_start_date) > strtotime($current_date))) {
							$activity->status = "notstart";
							$delayedByLabel = "";
							$taskDelayedBy = "";
							$unit = "";
							$activity->color = getStatusColor("notstart");
							// array_push($activityData['notstart'], $activity);
						} else if ($activity->activity_progress < 100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))) {
							$activity->status = "ontime";
							$activity->color = getStatusColor("ontime");
							// array_push($activityData['ontime'], $activity);
						}
						$activity->taskDelayedBy = $activity->taskDelayedBy . ' ' . $unit;
						$data['activities_images'][$key2]['dataStatus'] = (array)$activity;
						// GET DELAYED DATE & EXPECTED DATE DATA
						// GET ALL PARENT TASK NAME 
						$_SESSION['task_titles'] = array();
						$parents = $this->CustomMdl->allParentNames($activity_image['project_task_id']);
						$parentNames = "";
						$parents = array_reverse($parents);
						foreach ($parents as $key3 => $value) {
							$connector = " -> ";
							$parentNames = ($parentNames != "") ? $parentNames . $connector . $value : $value;
						}
						$data['activities_images'][$key2]['all_parent_tasks_title'] = $parentNames;
						// GET ALL PARENT TASK NAME 
						// GET PROJECT NAME
						$project = $this->CommonMdl->getRow('tbl_project', 'project_title', array('project_id' => $activity_image['project_id']));
						$data['activities_images'][$key2]['project_title'] = $project->project_title;
						// GET PROJECT NAME
						// GET TASK NAME
						$parent_task_id = $this->CustomMdl->rootParentTaskIdEcho($activity_image['project_task_id']);
						$task = $this->CommonMdl->getRow('tbl_project_task', 'task_title', array('project_task_id' => $parent_task_id));
						$data['activities_images'][$key2]['task_title'] = $task->task_title;
						$new[] = $data['activities_images'][$key2];
					}
				}



				$new3[date('M, Y', strtotime($single_date))] = $new;
				$new = array();
			}

			## CODE TO FIND AAQI IMAGE FOR DATES
			foreach ($new3 as $key3 => $activityOfImages) {
				foreach ($data['aqi_images'] as $key => $aqi) {
					if ($key3 == date('M, Y', strtotime($aqi['created_on']))) {
						$aqi['activity_title'] = '';
						$aqi['activity_progress'] = '';
						$aqi['image'] = '';
						$aqi['created_on'] = '';
						$aqi['daysDiffWithEndDate'] = '';
						$aqi['daysDiffWithCurrentDate'] = '';
						$aqi['percentageRequiredInOneDay'] = '';
						$aqi['requiredPercentage'] = '';
						$aqi['expectedEndDateLabel'] = '';
						$aqi['expectedEndDate'] = '';
						$aqi['delayedByLabel'] = '';
						$aqi['taskDelayedBy'] = '';
						$aqi['status'] = '';
						$aqi['all_parent_tasks_title'] = '';

						// $data['aqi_images'][$key]['updated_month']=date('m', strtotime($aqi['created_on']));
						$data['aqi_images'][$key]['activity_total_count'] = 0;
						$data['aqi_images'][$key]['Name'] = 'Air Quality Index';
						// $data['aqi_images'][$key]['updated_year']=date('Y', strtotime($aqi['created_on']));
						$data['aqi_images'][$key]['image'] = '';
						$data['aqi_images'][$key]['activity_title'] = '';
						$data['aqi_images'][$key]['all_parent_tasks_title'] = '';
						$data['aqi_images'][$key]['dataStatus'] = (array)$aqi;

						array_push($new3[$key3], $data['aqi_images'][$key]);
					}
				}
			}
			## CODE TO FIND AAQI IMAGE FOR DATES
			// print_data($new3);



			$data['activities_images'] = $new3;
			// print_data($data['activities_images']);
			$this->load->view('ActivityGalleryView', $data);
		}
	}


	public function managementgallery()
	{
		$current_date = date('Y-m-d');
		if (isset($_POST['q'])) {
			if ($_POST['project_id'] == 0) {
				$data['activities_images'] = $this->CommonMdl->getLastUpdateImgtwoactivity(0, 1000);
				$data['activity_total_count'] =  count($this->CommonMdl->getLastUpdateImgtwoactivity(0, 1000));
				$data['all_activity_image'] = true;
			} else {
				$data['activities_images'] =  $this->CommonMdl->getLastUpdateImg($_POST['project_id'], 'no', $_POST['date_month'], $_POST['date_year']);
				$data['activity_total_count'] =  count($this->CommonMdl->getLastUpdateImg($_POST['project_id'], 'no', $_POST['date_month'], $_POST['date_year']));
				$data['all_activity_image'] = false;
			}
			$offset = $_POST['offset'];
			$data['activities_images1'] = 	$data['activities_images'];
			$data['activities_images'] = array_splice($data['activities_images'], $offset, 30);
			// Check more activities exists or not
			$data['load_more'] = false;
			$offset =  $offset + 30;
			$data1 = array_splice($data['activities_images1'], $offset, 30);
			if (count($data1) == 0) {
				$data['load_more'] =  true;
			}
			foreach ($data['activities_images'] as $key => $value) {
				$activity = $this->CommonMdl->getRow('tbl_project_task_activity', 'activity_title', array('project_task_activity_id' => $value['project_task_activity_id']));
				$data['activities_images'][$key]['activity_title'] = $activity->activity_title;
				$parent_task_id = $this->CustomMdl->rootParentTaskIdEcho($value['project_task_id']);
				$task = $this->CommonMdl->getRow('tbl_project_task', 'task_title', array('project_task_id' => $parent_task_id));
				$data['activities_images'][$key]['task_title'] = $task->task_title;
				// GET PROJECT NAME
				$project = $this->CommonMdl->getRow('tbl_project', 'project_title', array('project_id' => $value['project_id']));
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
				if ($daysDiffWithEndDate) {
					$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
				}
				$activity->percentageRequiredInOneDay = $percentageRequiredInOneDay;
				$requiredPercentage = (round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2) > 100) ? 100 : round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2);
				$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
				$activity->requiredPercentage = $requiredPercentage;
				$diffrenceInProgress = round(($requiredPercentage - $activity->activity_progress), 2);
				$daysDelayedOrBefore = 0;
				if ($percentageRequiredInOneDay) {
					$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
				}
				$taskDelayedBy = 0;
				## CALCULATION OF REQUIRED %
				if ($daysDelayedOrBefore > 0) {
					$delayedByLabel = "Delayed by :";
					$taskDelayedBy = $daysDelayedOrBefore;
					$unit = " days";
					$maxDelayedBy = 0;
					if (strtotime($activity->activity_end_date) < strtotime(date('Y-m-d'))) {
						if ($maxDelayedBy < strtotime(date('Y-m-d') . ' + ' . $taskDelayedBy . ' days')) {
							$maxDelayedBy = strtotime(date('Y-m-d') . ' + ' . $taskDelayedBy . ' days');
						}
					} else {
						if ($maxDelayedBy < strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days')) {
							$maxDelayedBy = strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days');
						}
					}
					$activity->expectedEndDateLabel = "<br/>Expected End date: ";
					$activity->expectedEndDate = Date('M j, Y', $maxDelayedBy);
				} else {
					$delayedByLabel = "Ahead by :";
					$taskDelayedBy = $daysDelayedOrBefore * (-1);
					$unit = " days";
					$activity->expectedEndDateLabel = "<br/>Expected End date: ";
					$activity->expectedEndDate = Date('M j, Y', strtotime($activity->activity_end_date . ' - ' . $taskDelayedBy . ' days'));
				}

				if ($activity->activity_progress == 100) {
					$delayedByLabel = "Completed On :";
					$taskDelayedBy = date('M j,Y', strtotime($activity->activity_completed_on));
					$unit = "";
					$activity->expectedEndDate = "";
					$activity->expectedEndDateLabel = "";
				}
				// $totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + ($activity->requiredPercentage * $weightageActivity);
				$activity->delayedByLabel = $delayedByLabel;
				$activity->taskDelayedBy = $taskDelayedBy;
				if ($taskDelayedBy && $activity->activity_progress != 100 && $diffrenceInProgress > 0) {
					$activity->status = "delayed";
					$activity->color = getStatusColor("delayed");
					// array_push($activityData['delayed'], $activity);
				} else if ($activity->activity_progress == 100) {
					$activity->status = "completed";
					$activity->color = getStatusColor("completed");
					// array_push($activityData['completed'], $activity);
				} else if ($activity->activity_progress < 100 && (strtotime($activity->activity_end_date) < strtotime($current_date))) {
					$activity->status = "delayed";
					$activity->color = getStatusColor("delayed");
					// array_push($activityData['delayed'], $activity);
				} else if ($activity->activity_progress == 0 && (strtotime($activity->activity_start_date) > strtotime($current_date))) {
					$activity->status = "notstart";
					$delayedByLabel = "";
					$taskDelayedBy = "";
					$unit = "";
					$activity->color = getStatusColor("notstart");
					// array_push($activityData['notstart'], $activity);
				} else if ($activity->activity_progress < 100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))) {
					$activity->status = "ontime";
					$activity->color = getStatusColor("ontime");
					// array_push($activityData['ontime'], $activity);
				}
				$activity->taskDelayedBy = $activity->taskDelayedBy . ' ' . $unit;
				$data['activities_images'][$key]['dataStatus'] = (array)$activity;
				// GET DELAYED DATE & EXPECTED DATE DATA
				// GET ALL PARENT TASK NAME 
				$_SESSION['task_titles'] = array();
				$parents = $this->CustomMdl->allParentNames($value['project_task_id']);
				$parentNames = "";
				$parents = array_reverse($parents);
				foreach ($parents as $key2 => $value11) {
					$connector = " -> ";
					$parentNames = ($parentNames != "") ? $parentNames . $connector . $value11 : $value11;
				}
				$data['activities_images'][$key]['all_parent_tasks_title'] = $parentNames;
				// GET ALL PARENT TASK NAME 
			}

			// print_data($data['activities_images']);
			$data['finalHTML'] = [];
			$data['finalData'] = [];
			if (is_array($data['activities_images'])) {
				foreach ($data['activities_images'] as $key => $value) {
					$project_name = ($data['all_activity_image']) ? "Project: " . $value['project_title'] . "<br>" : '';
					$currentElementData = [];
					$currentElementData['href'] = base_url(ACTIVITY_IMAGE . '/' . $value['image']);
					$currentElementData['lightbox'] = 'gallery' . $value['updated_month'] . $value['updated_year'];
					// $currentElementData['lightbox'] = $value['activity_title'];
					$currentElementData['content'] = $value['activity_title'];
					$currentElementData['title'] = $project_name . 'Task: ' . $value['all_parent_tasks_title'] . "<br>Activity: " . $value['activity_title'] . "<br>Activity Progress: " . $value['dataStatus']['activity_progress'] . "%<br>" . $value['dataStatus']['delayedByLabel'] . ' ' . $value['dataStatus']['taskDelayedBy'] . ' ' . $value['dataStatus']['expectedEndDateLabel'] . $value['dataStatus']['expectedEndDate'] . "<br>Uploaded on: " . date('M j,Y', strtotime($value['created_on']));
					$currentElementData['src'] =  base_url(ACTIVITY_IMAGE . '/' . $value['image']);
					array_push($data['finalData'], $currentElementData);
				}
			}
			echo json_encode($data);
			//return $this->output->set_content_type('application/json')->set_output(json_encode($data));
		} else {
			$project_id = decrypt($this->uri->segment(3));
			if ($project_id == 0) {
				$data['activities_images'] = $this->CommonMdl->getLastUpdateImgtwoactivity(0, 1000);
				$data['all_activity_image'] = true;
				$data['activity_total_count'] =  count($data['activities_images']);
			} else {
				$data['activities_images'] = $this->CommonMdl->getLastUpdateImg($project_id, 1000);
				$data['all_activity_image'] = false;
				$data['activity_total_count'] =  count($data['activities_images']);
			}
			$data['project_id'] = $project_id;
			$data['aqi_images'] = $this->CommonMdl->getAllAqiImges($project_id);


			// STORE UNIQUE DATE
			$dates = array();

			foreach ($data['aqi_images'] as $key1 => $aqi) {
				$dates[] = date('d-m-Y', strtotime($aqi['created_on']));
			}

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
					$date_part = explode("-", $single_date);
					if ($date_part[1] == $activity_image['updated_month'] && $date_part[2] == $activity_image['updated_year']) {
						// if(strtotime($single_date) == strtotime(date('d-m-Y', strtotime($activity_image['created_on'])))){
						// GET TOTAL ACTIVITY IMAGES COUNT
						$data['activities_images'][$key2]['activity_total_count'] = count($this->CommonMdl->getLastUpdateImg($project_id, 'no', $activity_image['updated_month'], $activity_image['updated_year']));
						// GET ACTIVITY NAME
						$activity = $this->CommonMdl->getRow('tbl_project_task_activity', 'activity_title', array('project_task_activity_id' => $activity_image['project_task_activity_id']));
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
						if ($daysDiffWithEndDate) {
							$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
						}
						$activity->percentageRequiredInOneDay = $percentageRequiredInOneDay;
						$requiredPercentage = (round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2) > 100) ? 100 : round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2);
						$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
						$activity->requiredPercentage = $requiredPercentage;
						$diffrenceInProgress = round(($requiredPercentage - $activity->activity_progress), 2);
						$daysDelayedOrBefore = 0;
						if ($percentageRequiredInOneDay) {
							$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
						}
						$taskDelayedBy = 0;
						## CALCULATION OF REQUIRED %
						if ($daysDelayedOrBefore > 0) {
							$delayedByLabel = "Delayed by :";
							$taskDelayedBy = $daysDelayedOrBefore;
							$unit = " days";
							$maxDelayedBy = 0;
							if (strtotime($activity->activity_end_date) < strtotime(date('Y-m-d'))) {
								if ($maxDelayedBy < strtotime(date('Y-m-d') . ' + ' . $taskDelayedBy . ' days')) {
									$maxDelayedBy = strtotime(date('Y-m-d') . ' + ' . $taskDelayedBy . ' days');
								}
							} else {
								if ($maxDelayedBy < strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days')) {
									$maxDelayedBy = strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days');
								}
							}
							$activity->expectedEndDateLabel = "<br/>Expected End date: ";
							$activity->expectedEndDate = Date('M j, Y', $maxDelayedBy);
						} else {
							$delayedByLabel = "Ahead by :";
							$taskDelayedBy = $daysDelayedOrBefore * (-1);
							$unit = " days";
							$activity->expectedEndDateLabel = "<br/>Expected End date: ";
							$activity->expectedEndDate = Date('M j, Y', strtotime($activity->activity_end_date . ' - ' . $taskDelayedBy . ' days'));
						}

						if ($activity->activity_progress == 100) {
							$delayedByLabel = "Completed On :";
							$taskDelayedBy = date('M j,Y', strtotime($activity->activity_completed_on));
							$unit = "";
							$activity->expectedEndDate = "";
							$activity->expectedEndDateLabel = "";
						}
						// $totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + ($activity->requiredPercentage * $weightageActivity);
						$activity->delayedByLabel = $delayedByLabel;
						$activity->taskDelayedBy = $taskDelayedBy;
						if ($taskDelayedBy && $activity->activity_progress != 100 && $diffrenceInProgress > 0) {
							$activity->status = "delayed";
							$activity->color = getStatusColor("delayed");
							// array_push($activityData['delayed'], $activity);
						} else if ($activity->activity_progress == 100) {
							$activity->status = "completed";
							$activity->color = getStatusColor("completed");
							// array_push($activityData['completed'], $activity);
						} else if ($activity->activity_progress < 100 && (strtotime($activity->activity_end_date) < strtotime($current_date))) {
							$activity->status = "delayed";
							$activity->color = getStatusColor("delayed");
							// array_push($activityData['delayed'], $activity);
						} else if ($activity->activity_progress == 0 && (strtotime($activity->activity_start_date) > strtotime($current_date))) {
							$activity->status = "notstart";
							$delayedByLabel = "";
							$taskDelayedBy = "";
							$unit = "";
							$activity->color = getStatusColor("notstart");
							// array_push($activityData['notstart'], $activity);
						} else if ($activity->activity_progress < 100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))) {
							$activity->status = "ontime";
							$activity->color = getStatusColor("ontime");
							// array_push($activityData['ontime'], $activity);
						}
						$activity->taskDelayedBy = $activity->taskDelayedBy . ' ' . $unit;
						$data['activities_images'][$key2]['dataStatus'] = (array)$activity;
						// GET DELAYED DATE & EXPECTED DATE DATA
						// GET ALL PARENT TASK NAME 
						$_SESSION['task_titles'] = array();
						$parents = $this->CustomMdl->allParentNames($activity_image['project_task_id']);
						$parentNames = "";
						$parents = array_reverse($parents);
						foreach ($parents as $key3 => $value) {
							$connector = " -> ";
							$parentNames = ($parentNames != "") ? $parentNames . $connector . $value : $value;
						}
						$data['activities_images'][$key2]['all_parent_tasks_title'] = $parentNames;
						// GET ALL PARENT TASK NAME 
						// GET PROJECT NAME
						$project = $this->CommonMdl->getRow('tbl_project', 'project_title', array('project_id' => $activity_image['project_id']));
						$data['activities_images'][$key2]['project_title'] = $project->project_title;
						// GET PROJECT NAME
						// GET TASK NAME
						$parent_task_id = $this->CustomMdl->rootParentTaskIdEcho($activity_image['project_task_id']);
						$task = $this->CommonMdl->getRow('tbl_project_task', 'task_title', array('project_task_id' => $parent_task_id));
						$data['activities_images'][$key2]['task_title'] = $task->task_title;
						$new[] = $data['activities_images'][$key2];
					}
				}
				$new3[date('M, Y', strtotime($single_date))] = $new;
				$new = array();
			}

			## CODE TO FIND AAQI IMAGE FOR DATES
			foreach ($new3 as $key3 => $activityOfImages) {
				foreach ($data['aqi_images'] as $key => $aqi) {
					if ($key3 == date('M, Y', strtotime($aqi['created_on']))) {
						$aqi['activity_title'] = '';
						$aqi['activity_progress'] = '';
						$aqi['image'] = '';
						$aqi['created_on'] = '';
						$aqi['daysDiffWithEndDate'] = '';
						$aqi['daysDiffWithCurrentDate'] = '';
						$aqi['percentageRequiredInOneDay'] = '';
						$aqi['requiredPercentage'] = '';
						$aqi['expectedEndDateLabel'] = '';
						$aqi['expectedEndDate'] = '';
						$aqi['delayedByLabel'] = '';
						$aqi['taskDelayedBy'] = '';
						$aqi['status'] = '';
						$aqi['all_parent_tasks_title'] = '';

						// $data['aqi_images'][$key]['updated_month']='';
						$data['aqi_images'][$key]['activity_total_count'] = 0;
						$data['aqi_images'][$key]['Name'] = 'Air Quality Index';
						// $data['aqi_images'][$key]['updated_year']='';
						$data['aqi_images'][$key]['image'] = '';
						$data['aqi_images'][$key]['activity_title'] = '';
						$data['aqi_images'][$key]['all_parent_tasks_title'] = '';
						$data['aqi_images'][$key]['dataStatus'] = (array)$aqi;

						array_push($new3[$key3], $data['aqi_images'][$key]);
					}
				}
			}
			## CODE TO FIND AAQI IMAGE FOR DATES

			$data['activities_images'] = $new3;
			// print_data($data['activities_images']);
			$this->load->view('dashboard/ProjectGalleryView', $data);
		}
	}

	public function DashboardActivityImageSlider($project_id, $activity_limit)
	{
		$current_date = date('Y-m-d');
		if ($project_id == 0) {
			$data['activities_images'] = $this->CommonMdl->getLastUpdateImgtwoactivity($project_id, $activity_limit);
			$data['all_activity_image'] = true;
		} else {
			$data['all_activity_image'] = false;
			$data['activities_images'] = $this->CommonMdl->getLastUpdateImg($project_id, $activity_limit);
		}
		foreach ($data['activities_images'] as $key1 => $value) {
			$activity = $this->CommonMdl->getRow('tbl_project_task_activity', 'activity_title', array('project_task_activity_id' => $value['project_task_activity_id']));
			$data['activities_images'][$key1]['activity_title'] = $activity->activity_title;
			// GET TASK NAME
			$parent_task_id = $this->CustomMdl->rootParentTaskIdEcho($value['project_task_id']);
			$task = $this->CommonMdl->getRow('tbl_project_task', 'task_title', array('project_task_id' => $parent_task_id));
			$data['activities_images'][$key1]['task_title'] = $task->task_title;
			// GET TASK NAME
			// GET PROJECT NAME
			$project = $this->CommonMdl->getRow('tbl_project', 'project_title', array('project_id' => $value['project_id']));
			$data['activities_images'][$key1]['project_title'] = $project->project_title;
			// GET PROJECT NAME
			// GET ALL PARENT TASK NAME 
			$_SESSION['task_titles'] = array();
			$parents = $this->CustomMdl->allParentNames($value['project_task_id']);
			$parentNames = "";
			$parents = array_reverse($parents);
			foreach ($parents as $key2 => $value) {
				$connector = " -> ";
				$parentNames = ($parentNames != "") ? $parentNames . $connector . $value : $value;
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
			if ($daysDiffWithEndDate) {
				$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
			}
			$activity->percentageRequiredInOneDay = $percentageRequiredInOneDay;
			$requiredPercentage = (round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2) > 100) ? 100 : round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2);
			$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
			$activity->requiredPercentage = $requiredPercentage;
			$diffrenceInProgress = round(($requiredPercentage - $activity->activity_progress), 2);
			$daysDelayedOrBefore = 0;
			if ($percentageRequiredInOneDay) {
				$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;
			## CALCULATION OF REQUIRED %
			if ($daysDelayedOrBefore > 0) {
				$delayedByLabel = "Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days";
				$maxDelayedBy = 0;
				if (strtotime($activity->activity_end_date) < strtotime(date('Y-m-d'))) {
					if ($maxDelayedBy < strtotime(date('Y-m-d') . ' + ' . $taskDelayedBy . ' days')) {
						$maxDelayedBy = strtotime(date('Y-m-d') . ' + ' . $taskDelayedBy . ' days');
					}
				} else {
					if ($maxDelayedBy < strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days')) {
						$maxDelayedBy = strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days');
					}
				}
				$activity->expectedEndDateLabel = "<br/>Expected End date: ";
				$activity->expectedEndDate = Date('M j, Y', $maxDelayedBy);
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = $daysDelayedOrBefore * (-1);
				$unit = " days";
				$activity->expectedEndDateLabel = "<br/>Expected End date: ";
				$activity->expectedEndDate = Date('M j, Y', strtotime($activity->activity_end_date . ' - ' . $taskDelayedBy . ' days'));
			}

			if ($activity->activity_progress == 100) {
				$delayedByLabel = "Completed On :";
				$taskDelayedBy = date('M j,Y', strtotime($activity->activity_completed_on));
				$unit = "";
				$activity->expectedEndDate = "";
				$activity->expectedEndDateLabel = "";
			}
			// $totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + ($activity->requiredPercentage * $weightageActivity);
			$activity->delayedByLabel = $delayedByLabel;
			$activity->taskDelayedBy = $taskDelayedBy;
			if ($taskDelayedBy && $activity->activity_progress != 100 && $diffrenceInProgress > 0) {
				$activity->status = "delayed";
				$activity->color = getStatusColor("delayed");
				// array_push($activityData['delayed'], $activity);
			} else if ($activity->activity_progress == 100) {
				$activity->status = "completed";
				$activity->color = getStatusColor("completed");
				// array_push($activityData['completed'], $activity);
			} else if ($activity->activity_progress < 100 && (strtotime($activity->activity_end_date) < strtotime($current_date))) {
				$activity->status = "delayed";
				$activity->color = getStatusColor("delayed");
				// array_push($activityData['delayed'], $activity);
			} else if ($activity->activity_progress == 0 && (strtotime($activity->activity_start_date) > strtotime($current_date))) {
				$activity->status = "notstart";
				$delayedByLabel = "";
				$taskDelayedBy = "";
				$unit = "";
				$activity->color = getStatusColor("notstart");
				// array_push($activityData['notstart'], $activity);
			} else if ($activity->activity_progress < 100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))) {
				$activity->status = "ontime";
				$activity->color = getStatusColor("ontime");
				// array_push($activityData['ontime'], $activity);
			}
			$activity->taskDelayedBy = $activity->taskDelayedBy . ' ' . $unit;
			$data['activities_images'][$key1]['dataStatus'] = (array)$activity;
			// GET DELAYED DATE & EXPECTED DATE DATA
		}
		// print_data($data['activities_images']);

		$data['aqi_images'] = $this->CommonMdl->getLastUpdateAqiImg($project_id, $activity_limit);
		// print_data($data['aqi_images']);
		return $html['_html'] = $this->load->view('ajax/DashboardActivityImageSliderAjax', $data, true);
	}
	public function search()
	{
		$data['projectPhysicalProgress'] = $this->projectPhysicalProgress();
		$this->load->view('SearchView', $data);
	}
	## DASHBOARD 2.0 ##
	public function dashboardTaskTimelineProjectFilter()
	{
		$project_id = $this->input->post('project_id');
		$track_id = $this->input->post('track_id');
		$data['task_timeline'] = $this->dashboardTaskTimelineGraph($project_id, $track_id);
		$datatrack = $this->CommonMdl->getResult('tbl_project_track', '*', array('project_id' => $project_id));
		$trackDropdown = '';
		foreach ($datatrack as $key => $track) {
			$datatask = $this->CommonMdl->getResult('tbl_project_task', '*', array('project_track_id' => $track->project_track_id, 'task_delete_status' => 'no'));

			if (!empty($datatask)) {
				$selected = "";
				if ($track_id == $track->project_track_id) {
					$selected = "selected";
				}
				$trackDropdown .= '<option value="' . $track->project_track_id . '" ' . $selected . '>' . $track->project_track_title . '</option>';
			}
		}
		if ($track_id != '') {
			$data['task_timeline']['tracks'] = '<option value="0">All Tracks</option>' . $trackDropdown;
		} else {
			$data['task_timeline']['tracks'] = 0;
		}
		echo json_encode($data);
		exit;
	}
	public function TotalTrackWiseSnapshot($project_id)
	{
		$totalTrackArray = $this->CommonMdl->getResult('tbl_project_track', '*', ["project_id" => $project_id]);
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
			$totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*', ["project_task_parent_id" => 0, "project_id" => $project_id, 'project_track_id' => $track->project_track_id, "task_delete_status" => "no"]);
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
				if ($daysDiffWithEndDate) {
					$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
				}
				$requiredPercentage = $dataS['totalWeightageActivityProgressRequired'];
				$task->requiredPercentage = $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
				$task->diffrenceInProgress = $diffrenceInProgress = round(($requiredPercentage - $task->progress), 2);
				$daysDelayedOrBefore = 0;
				if ($percentageRequiredInOneDay) {
					$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
				}
				$taskDelayedBy = 0;
				if ($daysDelayedOrBefore > 0) {
					$delayedByLabel = "Delayed by :";
					$taskDelayedBy = $daysDelayedOrBefore;
					$unit = " days";
				} else {
					$delayedByLabel = "Ahead by :";
					$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
					$unit = " days";
				}
				$task->taskDelayedBy = $taskDelayedBy;
				## CALCULATION OF REQUIRED %

				$current_date = date('Y-m-d');
				if ($taskDelayedBy && $task->progress != 100 && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					array_push($delayedTaskArr, (array)$task);
					array_push($delayedTaskIds, (array)$task);
				} else if ($task->progress == 100) {
					$task->currentTaskStatus = "completed";
					$task->color = getStatusColor("completed");
					array_push($completedTaskArr, (array)$task);
					array_push($completedTaskIds, (array)$task);
				} else if ($task->progress < 100 && (strtotime($task->task_end_date) < strtotime($current_date)) && $diffrenceInProgress > 0) {
					$task->currentTaskStatus = "delayed";
					$task->color = getStatusColor("delayed");
					//array_push($data['delayedTaskArr'], (array)$task);
					array_push($delayedTaskArr, (array)$task);
					array_push($delayedTaskIds, (array)$task);
				} else if ($task->progress == 0 && (strtotime($task->task_start_date) > strtotime($current_date))) {
					$task->currentTaskStatus = "notstart";
					$task->color = getStatusColor("notstart");
					array_push($not_startedTaskArr, (array)$task);
					array_push($not_startedTaskIds, (array)$task);
				} else if ($task->progress < 100 && (strtotime($task->task_end_date) >= strtotime($current_date))) {
					$task->currentTaskStatus = "ontime";
					$task->color = getStatusColor("ontime");
					array_push($on_timeTaskArr, (array)$task);
					array_push($on_timeTaskIds, (array)$task);
				}
			}
			if (!empty($delayedTaskArr)) {
				array_push($delayedTrakArr, $track->project_track_id);
			} elseif (!empty($on_timeTaskArr) && empty($not_startedTaskArr) && empty($completedTaskArr) && empty($delayedTaskArr)) {
				array_push($on_timeTrakArr, $track->project_track_id);
			} elseif (!empty($not_startedTaskArr) && empty($on_timeTaskArr) && empty($completedTaskArr) && empty($delayedTaskArr)) {
				array_push($notstartedTrakArr, $track->project_track_id);
			} elseif (!empty($completedTaskArr) && empty($on_timeTaskArr) && empty($not_startedTaskArr) && empty($delayedTaskArr)) {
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
	public function projectPhysicalProgress($project_id = 0)
	{
		if ($project_id) {
			$cond = ['project_type' => 'cv', 'project_status' => 1, 'project_id' => $project_id];
		} else {
			$cond = ['project_type' => 'cv', 'project_status' => 1];
		}
		$projects = $this->CommonMdl->getResult('tbl_project', '*', $cond);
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
					$total_activites_days = $total_activites_days + getDaysBetween2Dates(date('Y-m-d', strtotime($startD)), date('Y-m-d', strtotime($endD)));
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
					// if(strtotime($task->task_end_date)<strtotime(date('Y-m-d'))){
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
				} else if ($avgWeightageProgress < 100 && (strtotime($endD) < strtotime($current_date))) {
					$currentTaskStatus = "delayed";
					$color = getStatusColor("delayed");
					//array_push($activityData['delayed'], $stage);
				} else if ($avgWeightageProgress == 0 && (strtotime($startD) > strtotime($current_date))) {
					$currentTaskStatus = "notstart";
					$color = getStatusColor("notstart");
					//array_push($activityData['notstart'], $stage);
				} else if ($avgWeightageProgress < 100 && (strtotime($endD) >= strtotime($current_date))) {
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
					$expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date . ' + ' . $taskDelayedBy . ' days'));
				} else {
					// $expectedEndDateLabel = "Expected End Date :";
					//$expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy'])."<br/>";
					$expectedEndDateLabel = "Expected End Date :";
					if (strtotime($project->project_completion_date) < $maxDelayedBy) {
						$expectedEndDateValue = Date('M j, Y', $maxDelayedBy);
					} else {
						$expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date));
					}
				}
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
				$unit = " days<br/>";
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date . ' - ' . $taskDelayedBy . ' days'));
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
			} else if ($avgWeightageProgress < 100 && (strtotime($project->project_completion_date) < strtotime($current_date))) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
			} else if ($avgWeightageProgress == 0 && (strtotime($project->project_start_date) > strtotime($current_date))) {
				$currentTaskStatus = "notstart";
				$color = getStatusColor("notstart");
				// $expectedEndDateLabel = "Expected End Date : ";
				// $expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date));
				$expectedEndDateValue = "";
				$expectedEndDateLabel = "";
			} else if ($avgWeightageProgress < 100 && (strtotime($project->project_start_date) >= strtotime($current_date))) {
				$currentTaskStatus = "ontime";
				$color = getStatusColor("ontime");
			}
			$taskData['isCriticalDelay'] = $isCriticalDelay;
			$activityLabel = "Activity";
			if ($taskData['isCriticalDelay'] > 1) {
				$activityLabel = "Activities";
			}
			if ($currentTaskStatus == 'delayed' && $taskData['isCriticalDelay']) {
				$delayReason = "<br/><b>Reason For Delay : </b> Actual Progress and " . $taskData['isCriticalDelay'] . " Critical " . $activityLabel . " Delayed";
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
			} else if ($taskData['isCriticalDelay']) {
				//print_data($taskData);
				$delayReason = "<br/><b>Reason For Delay : </b> " . $taskData['isCriticalDelay'] . " Critical " . $activityLabel . " Delayed";
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
			} else if ($currentTaskStatus == 'delayed') {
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
			$text = $per . "% (Start: " . date('M j,Y', strtotime($project->project_start_date)) . ",  End Date: " . date('M j,Y', strtotime($project->project_completion_date)) . ')';
			$dataArray = array(
				"p_id" => $project->project_id,
				"hasAccess" => (in_array($project->project_id, $finalUserProject)) ? 1 : 0,
				"name" => $project->project_title,
				"start" => strtotime($project->project_start_date) * 1000,
				"end" => strtotime($project->project_completion_date) * 1000,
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
				"status" => $currentTaskStatus,
				"color" => $color,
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
	public function dashboardTaskTimelineGraphDrill()
	{
		$_SESSION['task_titles'] = array();
		$parents = $this->CustomMdl->allParentNames($this->input->post('id'));
		$parentNames = "";
		$parents = array_reverse($parents);
		foreach ($parents as $key => $value) {
			$connector = " -> ";
			$parentNames = ($parentNames != "") ? $parentNames . $connector . $value : $value;
		}

		$data['path'] = $parentNames;
		if ($this->input->post('elementtype') == 'subtask') {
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
				$ids = '(' . implode(',', $childids) . ')';
				## TOTAL DAYS OF CHILD ITEMS
				$sql = "SELECT MAX(activity_completed_on) as completed_date FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_task_id IN " . $ids;
				$records = $this->CustomMdl->rawQuery($sql);

				$task = $this->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $id, 'task_delete_status' => 'no'));
				//echo $task->project_task_id;exit;
				$taskChild = $this->CommonMdl->getResult('tbl_project_task', 'project_task_id', array('project_task_parent_id' => $task->project_task_id, 'task_delete_status' => 'no'));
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
					// $expectedEndDateLabel = "Expected End Date :";
					// $expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' + '.$taskDelayedBy.' days'))."<br/>";
					if ($taskData['maxDelayedBy'] == 0) {
						$expectedEndDateLabel = "Expected End Date :";
						$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date . ' + ' . $taskDelayedBy . ' days')) . "<br/>";
					} else {
						$expectedEndDateLabel = "Expected End Date :";
						// if(strtotime($task->task_end_date)<$taskData['maxDelayedBy']){
						// 	$expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy'])."<br/>";
						// }else{
						// 	$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' + '.$taskDelayedBy.' days'))."<br/>";
						// }
						if (strtotime($task->task_end_date) < $taskData['maxDelayedBy']) {
							$expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy']) . "<br/>";
						} else {
							$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date)) . "<br/>";
						}
					}
				} else {
					$delayedByLabel = "Ahead by :";
					$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
					$unit = " days<br/>";
					$expectedEndDateLabel = "Expected End Date :";
					$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date . ' - ' . $taskDelayedBy . ' days')) . "<br/>";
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
				} else if ($avgWeightageProgress < 100 && (strtotime($task->task_end_date) < strtotime($current_date))) {
					$currentTaskStatus = "delayed";
					$color = getStatusColor("delayed");
				} else if ($avgWeightageProgress == 0 && (strtotime($task->task_start_date) > strtotime($current_date))) {
					$currentTaskStatus = "notstart";
					$color = getStatusColor("notstart");
					// $expectedEndDateLabel = "Expected End Date : ";
					// $expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date))."<br/>";
					$expectedEndDateValue = "";
					$expectedEndDateLabel = "";
				} else if ($avgWeightageProgress < 100 && (strtotime($task->task_end_date) >= strtotime($current_date))) {
					$currentTaskStatus = "ontime";
					$color = getStatusColor("ontime");
				}
				// $avgWeightageProgress;exit;
				//print_data($taskData);
				## STATUS OF TASK
				$childStatusLabel = $taskData['childStatusLabel'];
				$url = $taskData['url'];
				if ($url) {
					//print_data($taskData);
					if ($taskData['type'] == "subtask") {

						$ids =  encrypt(implode(',', $childIds));
						$childType = 'subtask';
						//$url = $url."/".encrypt($ids)."/".$data['graphType'];
					} else {
						$childType = 'activity';
						$ids = $task->project_task_id;
						//$url = $url."/".$task->project_task_id."/".$data['graphType'];
					}
					//echo $url;exit;
				}
				$activityLabel = "Activity";
				if ($taskData['isCriticalDelay'] > 1) {
					$activityLabel = "Activities";
				}
				if ($currentTaskStatus == 'delayed' && $taskData['isCriticalDelay']) {
					$delayReason = "<br/><b>Reason For Delay : </b> Actual Progress and " . $taskData['isCriticalDelay'] . " Critical " . $activityLabel . " Delayed";
					$currentTaskStatus = "delayed";
					$color = getStatusColor("delayed");
				} else if ($taskData['isCriticalDelay']) {
					//print_data($taskData);
					$delayReason = "<br/><b>Reason For Delay : </b> " . $taskData['isCriticalDelay'] . " Critical " . $activityLabel . " Delayed";
					$currentTaskStatus = "delayed";
					$color = getStatusColor("delayed");
				} else if ($currentTaskStatus == 'delayed') {
					//print_data($taskData);
					$delayReason = "<br/><b>Reason For Delay : </b> Actual Progress Delayed";
					$currentTaskStatus = "delayed";
					$color = getStatusColor("delayed");
				} else {
					$delayReason = "";
				}
				//CHILD TASKS OR ACTIVITY
				$per = str_replace('.00', '', number_format($avgWeightageProgress, 2, '.', ''));
				$text = $per . "% (Start: " . date('M j,Y', strtotime($task->task_start_date)) . ",  End Date: " . date('M j,Y', strtotime($task->task_end_date)) . ')';
				$dataArray = array(
					"task_id" => $task->project_task_id,
					"project_id" => $task->project_id,
					"track_id" => $task->project_track_id,
					"name" => $task->task_title,
					"start" => strtotime($task->task_start_date) * 1000,
					"end" => strtotime($task->task_end_date) * 1000,
					"completed" => $avgWeightageProgress / 100,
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
					"taskDelayedBy" => $taskDelayedBy . $unit,
					"delayReason" => $delayReason,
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
					"childStatus" => "Not Started " . count($taskData['child']['notstart']) . ", On Time " . count($taskData['child']['ontime']) . ", Delayed " . count($taskData['child']['delayed']) . ", Completed " . count($taskData['child']['completed']),
					"tts_url" => ($task->project_task_parent_id) ? 0  : base_url('tts/task/createtask?project_id=' . $task->project_id . '&track_id=' . $task->project_track_id . '&task_id=' . $task->project_task_id . '&activity_id=0')
				);
				// print_data($taskData);exit;
				array_push($taskList, $dataArray);
			}
			$data['task_timeline']['graphDataTimeline'] = $taskList;
			$data['task_timeline']['typeTimeline'] = $type;
			$data['task_timeline']['type'] = "TASK";
			echo json_encode($data);
			exit;
		} else {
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
			$activities = $this->CommonMdl->getResult('tbl_project_task_activity', '*', array('project_task_id' => $currentid, 'activity_delete_status' => 'no'));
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
				$weightage = ($daysToComplete / $totalDays);
				$activity->weightage = $weightage;
				$activity->weightageProgress = $activity->actualProgress * $weightage;
				$totalWeightageProgress = $totalWeightageProgress + $activity->weightageProgress;
				## CALCULATION OF REQUIRED %
				$daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
				$daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, date('Y-m-d'));
				$percentageRequiredInOneDay = 0;
				if ($daysDiffWithEndDate) {
					$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
				}
				$requiredPercentage = (round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2) > 100) ? 100 : round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2);
				if ($requiredPercentage < 0) {
					$requiredPercentage = 0;
				}
				$diffrenceInProgress = round(($requiredPercentage - $activity->actualProgress), 2);
				$daysDelayedOrBefore = 0;
				if ($percentageRequiredInOneDay) {
					$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
				}
				$taskDelayedBy = 0;
				// if($daysDelayedOrBefore>=1){
				// 	$taskDelayedBy = $daysDelayedOrBefore;
				// }
				if ($daysDelayedOrBefore > 0) {
					$delayedByLabel = "Delayed by :";
					$taskDelayedBy = $daysDelayedOrBefore;
					$unit = " days<br/>";
					$expectedEndDateLabel = "Expected End Date :";
					if (strtotime($activity->activity_end_date) < strtotime(date('Y-m-d'))) {
						$expectedEndDateValue = Date('M j, Y', strtotime(date('Y-m-d') . ' + ' . $taskDelayedBy . ' days'));
						$taskDelayedBy = getDaysBetween2Dates($activity->activity_end_date, date('Y-m-d')) + $taskDelayedBy;
					} else {
						$expectedEndDateValue = Date('M j, Y', strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days'));
					}
				} else {
					$delayedByLabel = "Ahead by :";
					$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
					$unit = " days<br/>";
					$expectedEndDateLabel = "Expected End Date :";
					$expectedEndDateValue = Date('M j, Y', strtotime($activity->activity_end_date . ' - ' . $taskDelayedBy . ' days'));
				}
				if ($activity->actualProgress == 100) {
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
				if ($taskDelayedBy && $activity->actualProgress != 100 && $diffrenceInProgress > 0) {
					$activity->status = "delayed";
					$activity->color = getStatusColor("delayed");
				} else if ($activity->actualProgress == 100) {
					$activity->status = "completed";
					$activity->color = getStatusColor("completed");
				} else if ($activity->actualProgress < 100 && (strtotime($activity->activity_end_date) < strtotime($current_date))) {
					$activity->status = "delayed";
					$activity->color = getStatusColor("delayed");
				} else if ($activity->actualProgress == 0 && (strtotime($activity->activity_start_date) > strtotime($current_date))) {
					$activity->status = "notstart";
					$delayedByLabel = "";
					$taskDelayedBy = "";
					$unit = "";
					$activity->color = getStatusColor("notstart");
					$expectedEndDateLabel = "";
					$expectedEndDateValue = "";
				} else if ($activity->actualProgress < 100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))) {
					$activity->status = "ontime";
					$activity->color = getStatusColor("ontime");
				}
				## STATUS OF TASK
				$per = str_replace('.00', '', number_format($activity->activity_progress, 2, '.', ''));
				$text = $per . "% (Start: " . date('M j,Y', strtotime($activity->activity_start_date)) . ",  End Date: " . date('M j,Y', strtotime($activity->activity_end_date)) . ')';
				$totalImage = 0;
				if ($activity->activity_image1 != "") {
					$totalImage = $totalImage + 1;
				}
				if ($activity->activity_image2 != "") {
					$totalImage = $totalImage + 1;
				}
				if ($activity->activity_image3 != "") {
					$totalImage = $totalImage + 1;
				}
				if ($activity->activity_image4 != "") {
					$totalImage = $totalImage + 1;
				}
				if ($activity->activity_image5 != "") {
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
					"activity_id" => $activity->project_task_activity_id,
					"name" => $activity->activity_title,
					"task_id" => $activity->project_task_id,
					"start" => strtotime($activity->activity_start_date) * 1000,
					"end" => strtotime($activity->activity_end_date) * 1000,
					"completed" => $activity->activity_progress / 100,
					"text" => $text,
					'lastModified' => date('M j,Y', strtotime($activity->updated_on)),
					'totalImage' => $totalImage,
					'color' => $activity->color,
					'status' => $activity->status,
					'url' => base_url('taskactivity/editactivity/' . $encodedActivityId),
					'weightageProgress' => round($activity->weightageProgress, 2),
					"actualProgress" => $activity->activity_progress,
					"requiredPercentage" => $requiredPercentage,
					"delayedByLabel" => $delayedByLabel,
					"taskDelayedBy" => $taskDelayedBy . $unit,
					"expectedEndDateLabel" => $expectedEndDateLabel,
					"expectedEndDateValue" => $expectedEndDateValue,
					"diffrenceInProgress" => $diffrenceInProgress,
					"tts_url" => base_url('tts/task/createtask?project_id=' . $activity->project_id . '&track_id=' . $activity->project_track_id . '&task_id=' . $roottaskId . '&activity_id=' . $activity->project_task_activity_id)
				);
				if ($minDate < strtotime($activity->activity_start_date) * 1000) {
					$minDate = strtotime($activity->activity_start_date) * 1000;
				}
				if ($maxDate < strtotime($activity->activity_end_date) * 1000) {
					$maxDate = strtotime($activity->activity_end_date) * 1000;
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
			echo json_encode($data);
			exit;
		}
	}
	public function projectreportingtimeline()
	{
		$status = $this->uri->segment(3);
		if ($status == "") {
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
		if (isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id'] != 0 && $_SESSION['filter_project_id'] != "") {
			$cond = ['project_type' => 'cv', 'project_status' => 1, 'project_id' => $_SESSION['filter_project_id']];
		} else {
			$cond = ['project_type' => 'cv', 'project_status' => 1];
		}
		$projects = $this->CommonMdl->getResult('tbl_project', '*', $cond);
		$final = [];
		foreach ($projects as $key => $project) {
			$records['project'] = (array)$project;
			$records['data'] = projectSnapshot($project, 'physical', $status);
			if (!empty($records['data']))
				array_push($final, $records);
		}
		$data['projects'] = $final;
		//print_data($final);
		$this->load->view('ProjectProgressDrill', $data);
	}
	public function projectpercentagereportingtimeline()
	{
		$status = $this->uri->segment(3);
		if ($status == "") {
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
		if (isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id'] != 0 && $_SESSION['filter_project_id'] != "") {
			$cond = ['project_type' => 'cv', 'project_status' => 1, 'project_id' => $_SESSION['filter_project_id']];
		} else {
			$cond = ['project_type' => 'cv', 'project_status' => 1];
		}
		$projects = $this->CommonMdl->getResult('tbl_project', '*', $cond);
		$final = [];
		foreach ($projects as $key => $project) {
			$records['project'] = (array)$project;
			$records['data'] = projectSnapshot($project, 'percentage', $status);
			if (!empty($records['data']))
				array_push($final, $records);
		}
		$data['projects'] = $final;
		//print_data($final);
		$this->load->view('ProjectProgressDrill', $data);
	}
	public function projectwisetaskdelayedtimeline()
	{
		$status = $this->uri->segment(3);
		if ($status == "") {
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
		if (isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id'] != 0 && $_SESSION['filter_project_id'] != "") {
			$cond = ['project_type' => 'cv', 'project_status' => 1, 'project_id' => $_SESSION['filter_project_id']];
		} else {
			$cond = ['project_type' => 'cv', 'project_status' => 1];
		}
		$projects = $this->CommonMdl->getResult('tbl_project', '*', $cond);
		$final = [];
		foreach ($projects as $key => $project) {
			$records['project'] = (array)$project;
			$records['data'] = projectSnapshot($project, 'delayed', $status);
			if (!empty($records['data']))
				array_push($final, $records);
		}
		$data['projects'] = $final;
		//print_data($final);
		$this->load->view('ProjectProgressDrill', $data);
	}
	public function dependentTasks()
	{
		if (isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id'] != 0 && $_SESSION['filter_project_id'] != "") {
			$cond = ['project_type' => 'cv', 'project_status' => 1, 'project_id' => $_SESSION['filter_project_id']];
			$dependency = $this->CustomMdl->getResultDependent('tbl_project_task_dependencies', '*', array('project_id' => $_SESSION['filter_project_id']));
		} else {
			$cond = ['project_type' => 'cv', 'project_status' => 1];
			$dependency = $this->CustomMdl->getResultDependent('tbl_project_task_dependencies', '*', array('project_id' => $project->project_id));
		}
		//$dependency = $this->CustomMdl->getResultDependent('tbl_project_task_dependencies','*', array('project_id'=>$project->project_id));
		$taskArray = [];
		$totalTaskArr = [];
		$totalProjectIds = [];
		foreach ($dependency as $key => $depend) {
			array_push($totalProjectIds, $depend->dependent_project_id);
			if ($depend->dependent_project_task_id != 0) {
				if (!in_array($depend->dependent_project_task_id, $taskArray)) {
					array_push($taskArray, $depend->dependent_project_task_id);
					$task = $this->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $depend->dependent_project_task_id, 'task_delete_status' => 'no'));
					if (!empty($task)) {
						$task->project_task_dependencies_id = $depend->project_task_dependencies_id;
						array_push($totalTaskArr, $task->project_task_id);
					}
				}
			} else if ($depend->dependent_project_track_id != 0) {
				$taskInTrack = $this->CommonMdl->getResult('tbl_project_task', '*', array('project_track_id' => $depend->dependent_project_track_id, 'project_task_parent_id' => 0, 'task_delete_status' => 'no'));
				foreach ($taskInTrack as $key => $task) {
					if (!in_array($task->project_task_id, $taskArray)) {
						array_push($taskArray, $task->project_task_id);
						$task->project_task_dependencies_id = $depend->project_task_dependencies_id;
						array_push($totalTaskArr, $task->project_task_id);
					}
				}
			} else {
				$taskInProject = $this->CommonMdl->getResult('tbl_project_task', '*', array('project_id' => $depend->project_id, 'project_task_parent_id' => 0, 'task_delete_status' => 'no'));
				foreach ($taskInProject as $key => $task) {
					if (!in_array($task->project_task_id, $taskArray)) {
						array_push($taskArray, $task->project_task_id);
						$task->project_task_dependencies_id = $depend->project_task_dependencies_id;
						array_push($totalTaskArr, $task->project_task_id);
					}
				}
			}
		}

		$final = [];
		if (empty($totalProjectIds))
			return $final;
		$projects = $this->CommonMdl->multpleProjects($totalProjectIds);
		foreach ($projects as $key => $project) {

			$records['project'] = (array)$project;
			$records['data'] = projectSnapshot($project, '', '', $totalTaskArr);
			if (!empty($records['data']))
				array_push($final, $records);
		}
		//print_data($final);
		return $final;
	}
	public function projectdependentreportingtimeline()
	{
		$status = $this->uri->segment(3);
		if ($status == "") {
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
		if (isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id'] != 0 && $_SESSION['filter_project_id'] != "") {
			$cond = ['project_type' => 'cv', 'project_status' => 1, 'project_id' => $_SESSION['filter_project_id']];
			$dependency = $this->CustomMdl->getResultDependent('tbl_project_task_dependencies', '*', array('project_id' => $_SESSION['filter_project_id']));
		} else {
			$cond = ['project_type' => 'cv', 'project_status' => 1];
			$dependency = $this->CustomMdl->getResultDependent('tbl_project_task_dependencies', '*', array('project_id' => $project->project_id));
		}
		//$dependency = $this->CustomMdl->getResultDependent('tbl_project_task_dependencies','*', array('project_id'=>$project->project_id));
		$taskArray = [];
		$totalTaskArr = [];
		$totalProjectIds = [];
		foreach ($dependency as $key => $depend) {
			array_push($totalProjectIds, $depend->dependent_project_id);
			if ($depend->dependent_project_task_id != 0) {
				if (!in_array($depend->dependent_project_task_id, $taskArray)) {
					array_push($taskArray, $depend->dependent_project_task_id);
					$task = $this->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $depend->dependent_project_task_id, 'task_delete_status' => 'no'));
					if (!empty($task)) {
						$task->project_task_dependencies_id = $depend->project_task_dependencies_id;
						array_push($totalTaskArr, $task->project_task_id);
					}
				}
			} else if ($depend->dependent_project_track_id != 0) {
				$taskInTrack = $this->CommonMdl->getResult('tbl_project_task', '*', array('project_track_id' => $depend->dependent_project_track_id, 'project_task_parent_id' => 0, 'task_delete_status' => 'no'));
				foreach ($taskInTrack as $key => $task) {
					if (!in_array($task->project_task_id, $taskArray)) {
						array_push($taskArray, $task->project_task_id);
						$task->project_task_dependencies_id = $depend->project_task_dependencies_id;
						array_push($totalTaskArr, $task->project_task_id);
					}
				}
			} else {
				$taskInProject = $this->CommonMdl->getResult('tbl_project_task', '*', array('project_id' => $depend->project_id, 'project_task_parent_id' => 0, 'task_delete_status' => 'no'));
				foreach ($taskInProject as $key => $task) {
					if (!in_array($task->project_task_id, $taskArray)) {
						array_push($taskArray, $task->project_task_id);
						$task->project_task_dependencies_id = $depend->project_task_dependencies_id;
						array_push($totalTaskArr, $task->project_task_id);
					}
				}
			}
		}

		$final = [];
		if (!empty($totalProjectIds)) {

			$projects = $this->CommonMdl->multpleProjects($totalProjectIds);
			foreach ($projects as $key => $project) {

				$records['project'] = (array)$project;
				$records['data'] = projectSnapshot($project, 'physical', $status, $totalTaskArr);
				if (!empty($records['data']))
					array_push($final, $records);
			}
		}
		$data['projects'] = $final;
		$this->load->view('ProjectDependent', $data);
	}
	public function projectdependentreversereportingtimeline()
	{
		$status = $this->uri->segment(3);
		if ($status == "") {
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
		if (isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id'] != 0 && $_SESSION['filter_project_id'] != "") {
			$cond = ['project_type' => 'cv', 'project_status' => 1, 'project_id' => $_SESSION['filter_project_id']];
			$dependency = $this->CustomMdl->getResultDependent('tbl_project_task_dependencies', '*', array('dependent_project_id' => $_SESSION['filter_project_id']));
			//print_data($dependency);
		} else {
			redirect('dashboard');
		}

		$taskArray = [];
		$totalTaskArr = [];
		foreach ($dependency as $key => $depend) {
			if ($depend->dependent_project_task_id != 0) {
				if (!in_array($depend->dependent_project_task_id, $taskArray)) {
					array_push($taskArray, $depend->dependent_project_task_id);
					$task = $this->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $depend->dependent_project_task_id, 'task_delete_status' => 'no'));
					if (!empty($task)) {
						$task->project_task_dependencies_id = $depend->project_task_dependencies_id;
						array_push($totalTaskArr, $task->project_task_id);
					}
				}
			} else if ($depend->dependent_project_track_id != 0) {
				$taskInTrack = $this->CommonMdl->getResult('tbl_project_task', '*', array('project_track_id' => $depend->dependent_project_track_id, 'project_task_parent_id' => 0, 'task_delete_status' => 'no'));
				foreach ($taskInTrack as $key => $task) {
					if (!in_array($task->project_task_id, $taskArray)) {
						array_push($taskArray, $task->project_task_id);
						$task->project_task_dependencies_id = $depend->project_task_dependencies_id;
						array_push($totalTaskArr, $task->project_task_id);
					}
				}
			} else {
				$taskInProject = $this->CommonMdl->getResult('tbl_project_task', '*', array('project_id' => $depend->dependent_project_id, 'project_task_parent_id' => 0, 'task_delete_status' => 'no'));
				foreach ($taskInProject as $key => $task) {
					if (!in_array($task->project_task_id, $taskArray)) {
						array_push($taskArray, $task->project_task_id);
						$task->project_task_dependencies_id = $depend->project_task_dependencies_id;
						array_push($totalTaskArr, $task->project_task_id);
					}
				}
			}
		}

		$final = [];
		//print_data($totalTaskArr);
		$project = $this->CommonMdl->getRow('tbl_project', '*', ['project_id' => $_SESSION['filter_project_id']]);

		$records['project'] = (array)$project;
		$records['data'] = projectSnapshot($project, 'physical', $status, $totalTaskArr);
		if (!empty($records['data']))
			array_push($final, $records);

		$data['project_title'] = $project->project_title;
		$data['projects'] = $final;
		$this->load->view('ProjectDependentReverse', $data);
	}
	public function TaskDependencyReporting()
	{
		$task_status_type = @$this->uri->segment(3);
		$project_depends_on = @$this->uri->segment(6);
		$task_ids = @$this->uri->segment(4);

		//
		$data['task_ids'] = $task_ids;
		$data['task_status_type'] = $task_status_type;
		$task_ids = decrypt($task_ids);
		//print_data($task_ids);
		if ($task_ids == "" || $task_status_type == "" || $project_depends_on == "") {
			redirect('dashboard/dashboardreporting');
		}

		$sql = "SELECT DISTINCT(project_id) FROM tbl_project_task WHERE task_delete_status='no' AND project_task_id IN (" . $task_ids . ")";
		$allProjectsIds = $this->CustomMdl->rawQuery($sql);
		$data['allProjects'] = [];
		foreach ($allProjectsIds as $key => $val) {
			$projectsData = $this->CommonMdl->getRow('tbl_project', '*', array('project_id' => $val['project_id']));
			array_push($data['allProjects'], $projectsData);
		}
		$sql = "SELECT DISTINCT(project_track_id) FROM tbl_project_task WHERE task_delete_status='no' AND project_task_id IN (" . $task_ids . ")";
		$trackIdsdata1 = $this->CustomMdl->rawQuery($sql);

		$data['trackdata'] = [];
		foreach ($trackIdsdata1 as $key => $val) {
			if ($val['project_track_id'] != 0) {
				array_push($data['trackdata'], $val['project_track_id']);
			}
		}

		$data['trackdata'] = implode(',', $data['trackdata']);
		//print_data($data['trackdata']);
		## TITLE
		$data['graphType'] = @$this->uri->segment(5);
		$data['currentStatus'] = $task_status_type;
		## TITLE
		$taskIdsData = explode(",", $task_ids);

		$data['projectTitle'] = $this->CommonMdl->getRow('tbl_project', '*', array('project_id' => $project_depends_on));
		//print_data($data['projectTitle']);

		$type = $task_status_type;
		$taskList = [];
		foreach ($taskIdsData as $key => $id) {
			$_SESSION['task_ids'] = array();
			$childids = $this->CustomMdl->all_sub_tasks_ids($id);
			$ids = '(' . implode(',', $childids) . ')';
			## TOTAL DAYS OF CHILD ITEMS
			$sql = "SELECT MAX(activity_completed_on) as completed_date FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_task_id IN " . $ids;
			$records = $this->CustomMdl->rawQuery($sql);

			$task = $this->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $id, 'task_delete_status' => 'no'));
			//echo $task->project_task_id;exit;
			$taskChild = $this->CommonMdl->getResult('tbl_project_task', 'project_task_id', array('project_task_parent_id' => $task->project_task_id, 'task_delete_status' => 'no'));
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

				// $expectedEndDateLabel = "Expected End Date :";
				// $expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date. ' + '.$taskDelayedBy.' days'))."<br/>";

				if ($taskData['maxDelayedBy'] == 0) {
					$expectedEndDateLabel = "Expected End Date :";
					$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date . ' + ' . $taskDelayedBy . ' days')) . "<br/>";
				} else {
					$expectedEndDateLabel = "Expected End Date :";
					// $expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy'])."<br/>";
					if (strtotime($task->task_end_date) < $taskData['maxDelayedBy']) {
						$expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy']) . "<br/>";
					} else {
						$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date)) . "<br/>";
					}
				}
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = ($daysDelayedOrBefore != 0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;
				$unit = " days<br/>";

				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($task->task_end_date . ' - ' . $taskDelayedBy . ' days')) . "<br/>";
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
			} else if ($avgWeightageProgress < 100 && (strtotime($task->task_end_date) < strtotime($current_date))) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
			} else if ($avgWeightageProgress == 0 && (strtotime($task->task_start_date) > strtotime($current_date))) {
				$currentTaskStatus = "notstart";
				$color = getStatusColor("notstart");

				$expectedEndDateLabel = "";
				$expectedEndDateValue = "";
			} else if ($avgWeightageProgress < 100 && (strtotime($task->task_end_date) >= strtotime($current_date))) {
				$currentTaskStatus = "ontime";
				$color = getStatusColor("ontime");
			}
			// $avgWeightageProgress;exit;
			//print_data($taskData);
			## STATUS OF TASK
			$childStatusLabel = $taskData['childStatusLabel'];
			$url = $taskData['url'];
			if ($url) {
				//print_data($taskData);
				if ($taskData['type'] == "subtask") {

					$ids =  implode(',', $childIds);
					$url = $url . "/" . encrypt($ids) . "/" . $data['graphType'];
				} else {
					$url = $url . "/" . $task->project_task_id . "/" . $data['graphType'];
				}
				//echo $url;exit;
			}
			//CHILD TASKS OR ACTIVITY
			$per = str_replace('.00', '', number_format($avgWeightageProgress, 2, '.', ''));
			$text = $per . "% (Start: " . date('M j,Y', strtotime($task->task_start_date)) . ",  End Date: " . date('M j,Y', strtotime($task->task_end_date)) . ')';
			$dataArray = array(
				"task_id" => $task->project_task_id,
				"name" => $task->task_title,
				"project_id" => $task->project_id,
				"track_id" => $task->project_track_id,
				"start" => strtotime($task->task_start_date) * 1000,
				"end" => strtotime($task->task_end_date) * 1000,
				"completed" => $avgWeightageProgress / 100,
				"text" => $text,
				"url" => $url,
				'lastModified' => date('M j,Y', strtotime($task->updated_on)),
				'weightageProgress' => round($avgWeightageProgress, 2),
				"actualProgress" => $avgWeightageProgress,
				"requiredPercentage" => $requiredPercentage,
				"diffrenceInProgress" => $diffrenceInProgress,
				"delayedByLabel" => $delayedByLabel,
				"taskDelayedBy" => $taskDelayedBy . $unit,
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
				"childStatus" => "Not Started " . count($taskData['child']['notstart']) . ", On Time " . count($taskData['child']['ontime']) . ", Delayed " . count($taskData['child']['delayed']) . ", Completed " . count($taskData['child']['completed']),
				"tts_url" => ($task->project_task_parent_id) ? 0  : base_url('tts/task/createtask?project_id=' . $task->project_id . '&track_id=' . $task->project_track_id . '&task_id=' . $task->project_task_id . '&activity_id=0')
			);
			// print_data($taskData);exit;
			array_push($taskList, $dataArray);
		}
		$data['graphData'] = $taskList;
		$data['type'] = $type;
		$this->load->view('DashboardTaskDependencyTimeline', $data);
	}
	public function log_history_graph()
	{
		$project_id = trim($this->input->post('project_id'));
		$data = array();
		$projects = $this->CommonMdl->getRow('tbl_project', 'project_title', ['project_type' => 'cv', 'project_status' => 1, 'project_id' => $project_id]);
		$data['project_title'] = $projects->project_title;

		$graphDates = array();
		$graphData[0]['name'] = "Required progress";
		$graphData[0]['data'] = array();
		$graphData[1]['name'] = "Actual progress";
		$graphData[1]['data'] = array();


		$logStartDate = "2021-02-25";
		$dayDiff = strtotime(date("d M, Y")) - strtotime($logStartDate);
		$totalDays = round($dayDiff / 86400);
		$dayRange = floor(($totalDays / 5));
		$backDay = (($dayRange * 5) + 1);

		$startdate = strtotime("D");
		$enddate = strtotime("-$backDay days", $startdate);
		while ($startdate > $enddate) {
			$graphDates[] = date("d M, Y", $startdate);
			$startdate = strtotime("-$dayRange day", $startdate);
		}
		$graphDates = array_reverse($graphDates);
		if ($project_id != '') {
			foreach ($graphDates as $dateVal) {
				$condArr['date_on'] = date("Y-m-d", strtotime($dateVal));
				$logProgressArr = $this->projectPhysicalProgressLog($project_id, $condArr);
				array_push($graphData[0]['data'], $logProgressArr[0]['requiredPercentage']);
				array_push($graphData[1]['data'], $logProgressArr[0]['actualProgress']);
			}
		}
		$data['graphDates'] = $graphDates;
		$data['graphData'] = $graphData;
		echo json_encode($data);
		exit;
		// echo "<pre>";
		// print_r($graphDates);
		// echo "<pre>";
		// print_r($graphData); 
		// die;
	}
	public function projectPhysicalProgressLog($projec_id, $condArr)
	{
		$projects = $this->CommonMdl->getResult('tbl_project', '*', ['project_type' => 'cv', 'project_status' => 1, 'project_id' => $projec_id]);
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
				if (empty($tasks)) {
					continue;
				}
				$sql = "SELECT MIN(activity_start_date) as startD, MAX(activity_end_date) as endD FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_stage_id =" . $stage->project_stage_id;
				$records = $this->CustomMdl->rawQuery($sql);
				if (!empty($records)) {
					$startD = $records[0]['startD'];
					$endD = $records[0]['endD'];
					$total_activites_days = $total_activites_days + getDaysBetween2Dates(date('Y-m-d', strtotime($startD)), date('Y-m-d', strtotime($endD)));
				} else {
					$startD = 0;
					$endD = 0;
					$total_activites_days = 0;
				}
				$taskData = stageProgressLog($stage, $project, $condArr);
				if ($taskData['maxUpdatedOn'] > $maxUpdatedOn) {
					$maxUpdatedOn = $taskData['maxUpdatedOn'];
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
					// if(strtotime($task->task_end_date)<strtotime(date('Y-m-d'))){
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
				if (!empty($condArr) && $condArr['date_on'] != '') {
					$current_date = date('Y-m-d', strtotime($condArr['date_on']));
				} else {
					$current_date = date('Y-m-d');
				}

				if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
					$currentTaskStatus = "delayed";
					$color = getStatusColor("delayed");
					array_push($activityData['delayed'], $stage);
				} else if ($avgWeightageProgress == 100) {
					$currentTaskStatus = "completed";
					$color = getStatusColor("completed");
					array_push($activityData['completed'], $stage);
				} else if ($avgWeightageProgress < 100 && (strtotime($endD) < strtotime($current_date))) {
					$currentTaskStatus = "delayed";
					$color = getStatusColor("delayed");
					array_push($activityData['delayed'], $stage);
				} else if ($avgWeightageProgress == 0 && (strtotime($startD) > strtotime($current_date))) {
					$currentTaskStatus = "notstart";
					$color = getStatusColor("notstart");
					array_push($activityData['notstart'], $stage);
				} else if ($avgWeightageProgress < 100 && (strtotime($endD) >= strtotime($current_date))) {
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
					$expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date . ' + ' . $taskDelayedBy . ' days')) . "<br/>";
				} else {
					// $expectedEndDateLabel = "Expected End Date :";
					//$expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy'])."<br/>";
					$expectedEndDateLabel = "Expected End Date :";
					if (strtotime($project->project_completion_date) < $maxDelayedBy) {
						$expectedEndDateValue = Date('M j, Y', $maxDelayedBy) . "<br/>";
					} else {
						$expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date));
					}
				}
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
				$unit = " days<br/>";
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date . ' - ' . $taskDelayedBy . ' days'));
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
			if (!empty($condArr) && $condArr['date_on'] != '') {
				$current_date = date('Y-m-d', strtotime($condArr['date_on']));
			} else {
				$current_date = date('Y-m-d');
			}

			if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
			} else if ($avgWeightageProgress == 100) {
				$currentTaskStatus = "completed";
				$color = getStatusColor("completed");
			} else if ($avgWeightageProgress < 100 && (strtotime($project->project_completion_date) < strtotime($current_date))) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
			} else if ($avgWeightageProgress == 0 && (strtotime($project->project_start_date) > strtotime($current_date))) {
				$currentTaskStatus = "notstart";
				$color = getStatusColor("notstart");
				// $expectedEndDateLabel = "Expected End Date : ";
				// $expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date))."<br/>";
				$expectedEndDateValue = "";
				$expectedEndDateLabel = "";
			} else if ($avgWeightageProgress < 100 && (strtotime($project->project_start_date) >= strtotime($current_date))) {
				$currentTaskStatus = "ontime";
				$color = getStatusColor("ontime");
			}
			$activityLabel = "Activity";
			if ($taskData['isCriticalDelay'] > 1) {
				$activityLabel = "Activities";
			}
			if ($currentTaskStatus == 'delayed' && $taskData['isCriticalDelay']) {
				$delayReason = "<br/><b>Reason For Delay : </b> Actual Progress and " . $taskData['isCriticalDelay'] . " Critical " . $activityLabel . " Delayed";
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
			} else if ($taskData['isCriticalDelay']) {
				//print_data($taskData);
				$delayReason = "<br/><b>Reason For Delay : </b> " . $taskData['isCriticalDelay'] . " Critical " . $activityLabel . " Delayed";
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
			} else if ($currentTaskStatus == 'delayed') {
				//print_data($taskData);
				$delayReason = "<br/><b>Reason For Delay : </b> Actual Progress Delayed";
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
			} else {
				$delayReason = "";
			}
			//CHILD TASKS OR ACTIVITY
			$per = str_replace('.00', '', number_format($avgWeightageProgress, 2, '.', ''));
			$text = $per . "% (Start: " . date('M j,Y', strtotime($project->project_start_date)) . ",  End Date: " . date('M j,Y', strtotime($project->project_completion_date)) . ')';
			$dataArray = array(
				"date_on" => $condArr['date_on'],
				"p_id" => $project->project_id,
				"name" => $project->project_title,
				"start" => strtotime($project->project_start_date) * 1000,
				"end" => strtotime($project->project_completion_date) * 1000,
				"completed" => $avgWeightageProgress / 100,
				"text" => $text,
				"childType" => $childType,
				'lastModified' => ($maxUpdatedOn) ? date('M j,Y', $maxUpdatedOn) : 'NA',
				'weightageProgress' => round($avgWeightageProgress, 2),
				"actualProgress" => $avgWeightageProgress,
				"requiredPercentage" => $requiredPercentage,
				"diffrenceInProgress" => $diffrenceInProgress,
				"delayedByLabel" => $delayedByLabel,
				"taskDelayedBy" => $taskDelayedBy . $unit,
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
				"childStatus" => "Not Started " . count($activityData['notstart']) . ", On Time " . count($activityData['ontime']) . ", Delayed " . count($activityData['delayed']) . ", Completed " . count($activityData['completed'])
			);
			array_push($data, $dataArray);
		}
		return $data;
	}
	## DASHBOARD 2.0 ##
	## AQI ##
	public function AQIconnect()
	{
		$ch = curl_init();
		$headers = array(
			'Accept: application/json',
			'Content-Type: application/json',
		);
		curl_setopt($ch, CURLOPT_URL, "https://api.waqi.info/feed/geo:28.6342;77.2005/?token=f327499ed3a50f2085261aff767a576ab9653725");
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		curl_setopt($ch, CURLOPT_HEADER, 0);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		// Timeout in seconds
		curl_setopt($ch, CURLOPT_TIMEOUT, 60);
		$authToken = curl_exec($ch);
		return $authToken;
	}



	public function aqi()
	{

		$project_id = '';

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

		$tab4 = "wk4###" . $t4s . "###" . $t4e . "###" . $Y;

		/*Three*/

		$t3_s = date('Y-m-d', strtotime($date . ' - 1 days'));

		$t3s = date('d', strtotime($t3_s)) . " " . date('M', strtotime($t3_s));

		$t3_e = date('Y-m-d', strtotime($date . ' - 7 days'));

		$t3e = date('d', strtotime($t3_e)) . " " . date('M', strtotime($t3_e));

		$Y = DATE('Y', strtotime($t3_e));

		$tab3 = "wk3###" . $t3e . "###" . $t3s . "###" . $Y;

		/*Two*/

		$t2_s = date('Y-m-d', strtotime($date . ' - 8 days'));

		$t2s = date('d', strtotime($t2_s)) . " " . date('M', strtotime($t2_s));

		$t2_e = date('Y-m-d', strtotime($date . ' - 14 days'));

		$t2e = date('d', strtotime($t2_e)) . " " . date('M', strtotime($t2_e));

		$Y = DATE('Y', strtotime($t2_e));

		$tab2 = "wk2###" . $t2e . "###" . $t2s . "###" . $Y;

		/*One*/

		$t1_s = date('Y-m-d', strtotime($date . ' - 15 days'));

		$t1s = date('d', strtotime($t1_s)) . " " . date('M', strtotime($t1_s));

		$t1_e = date('Y-m-d', strtotime($date . ' - 21 days'));

		$t1e = date('d', strtotime($t1_e)) . " " . date('M', strtotime($t1_e));

		$Y = DATE('Y', strtotime($t1_e));

		$tab1 = "wk1###" . $t1e . "###" . $t1s . "###" . $Y;



		$data['tab1'] = $tab1;

		$data['tab2'] = $tab2;

		$data['tab3'] = $tab3;

		$data['tab4'] = $tab4;

		$DateOfAqiRecordtTab1 = explode('###', $tab1);

		$DateOfAqiRecordtTab2 = explode('###', $tab2);

		$DateOfAqiRecordtTab3 = explode('###', $tab3);

		$DateOfAqiRecordtTab4 = explode('###', $tab4);

		$aqi_id = '';



		$year = date('Y', strtotime($date));





		// $projectList = $this->CommonMdl->getResult('tbl_user_project','project_id,',array('user_id'=>$this->session->userdata('cv_user_id')));

		$projectList =  $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));

		foreach ($projectList as $key => $project) {
			$projectName = $this->CommonMdl->getRow('tbl_project', 'project_title,', array('project_id' => $project->project_id));
			$projectList[$key]->project_title = $projectName->project_title;
		}

		if ($this->input->post() && $this->input->post('project_id') != '') {
			$project_id = $this->input->post('project_id');
		} else {
			$project_id  = (isset($projectList[0]->project_id))?$projectList[0]->project_id:'';
		}


		$data['Aqi_Record_tab1'] = $this->CommonMdl->getRow('tbl_aqi', '*', array('project_id' => $project_id, 'start_day' => $DateOfAqiRecordtTab1[1], 'end_day' => $DateOfAqiRecordtTab1[2], 'year' => $year,));
		if ($data['Aqi_Record_tab1'] != '') {

			$data['Aqi_Record_tab1']->support_required = $this->CommonMdl->getResult('tbl_support_required', '*', array('project_id' => $project_id, 'agency_id' => $this->session->userdata('cv_agency_id')));
		}


		$data['Aqi_Record_tab2'] = $this->CommonMdl->getRow('tbl_aqi', '*', array('project_id' => $project_id, 'start_day' => $DateOfAqiRecordtTab2[1], 'end_day' => $DateOfAqiRecordtTab2[2], 'year' => $year,));

		if ($data['Aqi_Record_tab2'] != '') {
			$data['Aqi_Record_tab2']->support_required = $this->CommonMdl->getResult('tbl_support_required', '*', array('project_id' => $project_id, 'agency_id' => $this->session->userdata('cv_agency_id')));
		}

		$data['Aqi_Record_tab3'] = $this->CommonMdl->getRow('tbl_aqi', '*', array('project_id' => $project_id, 'start_day' => $DateOfAqiRecordtTab3[1], 'end_day' => $DateOfAqiRecordtTab3[2], 'year' => $year,));

		if ($data['Aqi_Record_tab3'] != '') {

			$data['Aqi_Record_tab3']->support_required = $this->CommonMdl->getResult('tbl_support_required', '*', array('project_id' => $project_id, 'agency_id' => $this->session->userdata('cv_agency_id')));
		}



		$data['Aqi_Record_tab4'] = $this->CommonMdl->getRow('tbl_aqi', '*', array('project_id' => $project_id, 'start_day' => $DateOfAqiRecordtTab4[1], 'end_day' => $DateOfAqiRecordtTab4[2], 'year' => $year,));

		if ($data['Aqi_Record_tab4'] != '') {
			$data['Aqi_Record_tab4']->support_required = $this->CommonMdl->getResult('tbl_support_required', '*', array('project_id' => $project_id, 'agency_id' => $this->session->userdata('cv_agency_id')));
		}
		$data['projectsHighlights'] = $this->CommonMdl->getResult('tbl_aqi_history', '*', array('project_id' => $project_id), array('col_name' => 'id', 'order' => 'desc'), '1');
		if (!empty($data['projectsHighlights'])) {
			$data['projectsHighlights'] = $data['projectsHighlights'][0];
		}



		if (!empty($data['Aqi_Record_tab4'])) {

			$aqi_id = $data['Aqi_Record_tab4']->aqi_id;
		}

		$data['project_id'] = $project_id;
		$data['aqi_id'] = $aqi_id;
		$data['projectList'] = $projectList;
		// print_data($data);

		if ($this->input->post('project_id') != '') {
			$html['aqihtml'] = $this->load->view('ajax/updateAqiAjaxView', $data, true);
			echo json_encode($html);
			exit;
		} else {
			$this->load->view('updateAqiView', $data);
		}
	}
	public function add_aqi()
	{
		$fileName = '';
		$supportrequired = array();
		$supp_status = array();
		$supp_id = array();
		$created_on = $updated_on = date("Y-m-d H:i:s");
		$aqirecord = json_decode($this->AQIconnect());
		$m_marg_aqi = $aqirecord->data->aqi;
		$POST = $this->input->post();
		// print_data( $POST);
		$supportrequired = json_decode($POST['supportrequired']);

		$supp_status = json_decode($POST['supp_status']);

		$supp_id = json_decode($POST['supp_id']);

		$arrayToAdd = array(

			'agency_id' => $this->session->userdata('cv_agency_id'),

			'menpower' => $POST['menpower'],

			'm_marg_aqi' => $m_marg_aqi,

			'year' => date("Y"),

		);

		if (isset($POST['wk4_submit']) && $POST['wk4_submit'] != '') {



			if (isset($_FILES['file'])) {

				$path1 = $_FILES['file']['name'];

				$ext = pathinfo($path1, PATHINFO_EXTENSION);

				$new_image_name = $path1;

				$config['file_name'] = $new_image_name;

				$config['overwrite'] = true;

				$config['upload_path']  = 'uploads/aqi_images/';

				$path = $config['upload_path'];

				if (!file_exists($path)) {

					mkdir($path, 0777, true);
				}

				$config['allowed_types']  = 'jpg|png|jpeg|PNG|JPG|JPEG';

				$this->load->library('upload');

				$this->upload->initialize($config);

				if ($this->upload->do_upload('file')) {
					$aqi_image = $this->upload->data();

					$fileName = $aqi_image['file_name'] ? $aqi_image['file_name'] : '';
					// print_data($aqi_image);
				} else {
					echo json_encode(array('status' => 2, 'msg' => $this->upload->display_errors()));

					exit;
				}
			}

			$arrayToAdd['project_id'] = $POST['project_id'];

			$arrayToAdd['agency_id'] = $this->session->userdata('cv_agency_id');

			$arrayToAdd['wk0_intervention'] = $POST['intervention'];

			$arrayToAdd['menpower'] = $POST['menpower'];

			$arrayToAdd['wk0_highlight'] = $POST['wk4_highlight'];

			$arrayToAdd['wk0_no'] = $POST['wk4_no'];

			$arrayToAdd['permanent'] = $POST['permanent'];

			// $arrayToAdd['contractual'] = $POST['contractual'];


			$arrayToAdd['onsite'] = $POST['onsite'];

			$arrayToAdd['offsite'] = $POST['offsite'];

			$arrayToAdd['skilled'] = $POST['skilled'];

			$arrayToAdd['unskilled'] = $POST['unskilled'];

			$arrayToAdd['cnd_waste'] = $POST['cnd_waste'];
			$arrayToAdd['employment_generated'] = $POST['employment_generated'];
			$arrayToAdd['workforce_vaccinated'] = $POST['workforce_vaccinated'];



			$arrayToAdd['financial_progress'] = $POST['financial_progress'];

			$arrayToAdd['cement_used'] = $POST['cement_used'];

			$arrayToAdd['steel_used'] = $POST['steel_used'];


			if (isset($_FILES['file']) && $fileName != '') {

				$arrayToAdd['wk0_img'] = $fileName;
			}
		}

		if ($POST['aqi_id'] && $POST['aqi_id'] != '') {

			$arrayToAdd['start_day'] = $POST['start_day'];

			$arrayToAdd['end_day'] = $POST['end_day'];

			$aqi_id = $POST['aqi_id'];

			$arrayToAdd['updated_on'] = date("Y-m-d H:i:s");

			$arrayToAdd['updated_by'] = $this->session->userdata('cv_user_id');

			$update_id =  $this->CommonMdl->updateData($arrayToAdd, array('aqi_id' => $aqi_id), 'tbl_aqi');

			if ($update_id != '') {
				## code for aqi log start ##

				$LogArray = $arrayToAdd;

				unset($LogArray['updated_on']);

				unset($LogArray['updated_by']);

				$LogArray['aqi_id'] = $aqi_id;

				$LogArray['created_on'] = $created_on;

				$LogArray['created_by'] = $this->session->userdata('cv_user_id');

				$aqi_log_insert_id =  $this->CommonMdl->insertRow($LogArray, 'tbl_aqi_history');

				## code for aqi log ends ##

				if ($supportrequired && $supp_status && $supp_id) {
					for ($i = 0; $i < count($supportrequired); $i++) {
						if (trim($supportrequired[$i]) != '' && trim($supp_status[$i]) != 2 && trim($supp_id[$i]) != '') {
							$suppArray = array(
								'agency_id' => $this->session->userdata('cv_agency_id'),
								'project_id' => $POST['project_id'],
								'supportrequired' => $supportrequired[$i],
								'supp_status' => $supp_status[$i],
								'status' => 1,
								'updated_on' => $created_on,
								'updated_by' => $this->session->userdata('cv_user_id'),
							);
							$supp_last_insert_id =  $this->CommonMdl->updateData($suppArray, array('supp_id' => $supp_id[$i]), 'tbl_support_required');

							$supplogArray = array(
								'supp_id' => $supp_id[$i],
								'agency_id' => $this->session->userdata('cv_agency_id'),
								'project_id' => $POST['project_id'],
								'supportrequired' => $supportrequired[$i],
								'supp_status' => $supp_status[$i],
								'status' => 1,
								'created_on' => $created_on,
								'created_by' => $this->session->userdata('cv_user_id'),
							);

							$supp_last_insert_id =  $this->CommonMdl->insertRow($supplogArray, 'tbl_support_required_log');
						} elseif (trim($supportrequired[$i]) != '' && trim($supp_status[$i]) != 2 && trim($supp_id[$i]) == '') {
							$suppArray = array(
								'agency_id' => $this->session->userdata('cv_agency_id'),
								'project_id' => $POST['project_id'],
								'supportrequired' => $supportrequired[$i],
								'supp_status' => $supp_status[$i],
								'status' => 1,
								'updated_on' => $created_on,
								'updated_by' => $this->session->userdata('cv_user_id'),
								'created_on' => $created_on,
								'created_by' => $this->session->userdata('cv_user_id'),
							);
							$supp_last_insert_id =  $this->CommonMdl->insertRow($suppArray, 'tbl_support_required');
							if ($supp_last_insert_id) {
								$supplogArray = array(
									'supp_id' => $supp_last_insert_id,
									'agency_id' => $this->session->userdata('cv_agency_id'),
									'project_id' => $POST['project_id'],
									'supportrequired' => $supportrequired[$i],
									'supp_status' => $supp_status[$i],
									'status' => 1,
									'created_on' => $created_on,
									'created_by' => $this->session->userdata('cv_user_id'),

								);
								$supp_last_insert_id =  $this->CommonMdl->insertRow($supplogArray, 'tbl_support_required_log');
							}
						} elseif ($supportrequired[$i] != '' && $supp_status[$i] == 2 && $supp_id[$i] != '') {
							$suppArray = array(
								'agency_id' => $this->session->userdata('cv_agency_id'),
								'project_id' => $POST['project_id'],
								'supportrequired' => $supportrequired[$i],
								'supp_status' => $supp_status[$i],
								'status' => 1,
								'created_on' => $created_on,
								'created_by' => $this->session->userdata('cv_user_id'),
								'updated_on' => $created_on,
								'updated_by' => $this->session->userdata('cv_user_id'),

							);
							$supp_last_insert_id =  $this->CommonMdl->updateData($suppArray, array('supp_id' => $supp_id[$i]), 'tbl_support_required');
						} elseif ($supportrequired[$i] != '' && $supp_status[$i] == 2 && $supp_id[$i] != '') {
							$suppArray = array(
								'agency_id' => $this->session->userdata('cv_agency_id'),
								'project_id' => $POST['project_id'],
								'supportrequired' => $supportrequired[$i],
								'supp_status' => $supp_status[$i],
								'status' => 1,
								'created_on' => $created_on,
								'created_by' => $this->session->userdata('cv_user_id'),
								'updated_on' => $created_on,
								'updated_by' => $this->session->userdata('cv_user_id'),

							);
							$supp_last_insert_id =  $this->CommonMdl->insertRow($suppArray, 'tbl_support_required');
						}
					}
				}
				echo json_encode(array('status' => 1, 'msg' => "Data updated successfully"));
				exit;
			} else {
				echo json_encode(array('status' => 2, 'msg' => "Data not updated"));
				exit;
			}
		} else {

			$arrayToAdd['start_day'] = $POST['start_day'];

			$arrayToAdd['end_day'] = $POST['end_day'];

			$arrayToAdd['project_id'] = $POST['project_id'];

			$arrayToAdd['created_on'] = date("Y-m-d H:i:s");

			$arrayToAdd['updated_on'] = date("Y-m-d H:i:s");

			$arrayToAdd['created_by'] = $this->session->userdata('cv_user_id');

			$arrayToAdd['updated_by'] = $this->session->userdata('cv_user_id');

			$last_insert_id =  $this->CommonMdl->insertRow($arrayToAdd, 'tbl_aqi');

			if ($last_insert_id != '') {

				## code for aqi log start ##

				$LogArray = $arrayToAdd;
				unset($LogArray['updated_on']);
				unset($LogArray['updated_by']);
				$LogArray['aqi_id'] = $last_insert_id;
				$aqi_log_insert_id =  $this->CommonMdl->insertRow($LogArray, 'tbl_aqi_history');

				## code for aqi log ends ##





				for ($i = 0; $i < count($supportrequired); $i++) {

					if ($supportrequired[$i] != '' && $supp_status[$i] != 2 && $supp_id[$i] == '') {
						$suppArray = array(
							'agency_id' => $this->session->userdata('cv_agency_id'),
							'project_id' => $POST['project_id'],
							'supportrequired' => $supportrequired[$i],
							'supp_status' => $supp_status[$i],
							'status' => 1,
							'updated_on' => $created_on,
							'updated_by' => $this->session->userdata('cv_user_id'),
							'created_on' => $created_on,
							'created_by' => $this->session->userdata('cv_user_id'),
						);
						$supp_last_insert_id =  $this->CommonMdl->insertRow($suppArray, 'tbl_support_required');
						if ($supp_last_insert_id) {
							$supplogArray = array(
								'supp_id' => $supp_last_insert_id,
								'agency_id' => $this->session->userdata('cv_agency_id'),
								'project_id' => $POST['project_id'],
								'supportrequired' => $supportrequired[$i],
								'supp_status' => $supp_status[$i],
								'status' => 1,
								'created_on' => $created_on,
								'created_by' => $this->session->userdata('cv_user_id'),

							);
							$supp_last_insert_id =  $this->CommonMdl->insertRow($supplogArray, 'tbl_support_required_log');
						}
					} elseif ($supportrequired[$i] != '' && $supp_status[$i] == 2 && $supp_id[$i] == '') {
						$suppArray = array(
							'agency_id' => $this->session->userdata('cv_agency_id'),
							'project_id' => $POST['project_id'],
							'supportrequired' => $supportrequired[$i],
							'supp_status' => $supp_status[$i],
							'status' => 1,
							'updated_on' => $created_on,
							'updated_by' => $this->session->userdata('cv_user_id'),
							'created_on' => $created_on,
							'created_by' => $this->session->userdata('cv_user_id'),
						);
						$supp_last_insert_id =  $this->CommonMdl->insertRow($suppArray, 'tbl_support_required');
					}
				}
				echo json_encode(array('status' => 1, 'msg' => "Data added successfully", 'id' => $last_insert_id));
				exit;
			} else {
				echo json_encode(array('status' => 2, 'msg' => "Data not added"));
				exit;
			}
		}
	}


	// public function add_aqi(){
	//        $supportrequired=array();
	//        $supp_status=array();
	//        $supp_id=array();
	//        $created_on=$updated_on=date("Y-m-d H:i:s");
	//        $aqirecord=json_decode($this->AQIconnect());
	//        $m_marg_aqi=$aqirecord->data->aqi;
	//        $POST=$this->input->post();


	//        $supportrequired=json_decode($POST['supportrequired'] ) ;

	//        $supp_status=json_decode($POST['supp_status'] );

	//        $supp_id=json_decode($POST['supp_id'] );

	//        $arrayToAdd=array(

	//        'agency_id' => $this->session->userdata('cv_agency_id'),

	//        'menpower'=>$POST['menpower'],

	//        'm_marg_aqi'=>$m_marg_aqi,

	//        'year'=>date("Y"),

	//        );

	//        if(isset($POST['wk4_submit']) && $POST['wk4_submit']!=''){

	//        // if(isset($POST['intervention']) && $POST['intervention']==''){

	//        // echo json_encode(array('status'=>2,'msg'=>'Enter technology intervention')); 

	//        // exit; 

	//        // }

	//        // if(isset($POST['menpower']) && $POST['menpower']==''){

	//        // echo json_encode(array('status'=>2,'msg'=>'Enter technology men power')); 

	//        // exit; 

	//        // }

	//        // if(isset($POST['wk4_no']) && $POST['wk4_no']==''){

	//        // echo json_encode(array('status'=>2,'msg'=>'Enter current week')); 

	//        // exit; 

	//        // }

	//        // if(isset($POST['wk4_highlight']) && $POST['wk4_highlight']==''){

	//        // echo json_encode(array('status'=>2,'msg'=>'Enter highlights')); 

	//        // exit;

	//        // }

	//        if(isset($_FILES['file'])){

	//        $path1 = $_FILES['file']['name'];

	//        $ext = pathinfo($path1, PATHINFO_EXTENSION);

	//        $new_image_name =$path1;

	//        $config['file_name'] = $new_image_name;

	//        $config['overwrite'] = true;

	//        $config['upload_path']  = 'uploads/aqi_images/';

	//        $path = $config['upload_path'];

	//        if (!file_exists($path)) {

	//        mkdir($path, 0777, true);

	//        }

	//        $config['allowed_types']  = 'jpg|png|jpeg|PNG|JPG|JPEG';

	//        $this->load->library('upload');

	//        $this->upload->initialize($config);

	//        if(!$this->upload->do_upload('file') && $_FILES['file']['name']){

	//        echo json_encode(array('status'=>2,'msg'=>$this->upload->display_errors()));

	//        exit;

	//        }

	//        $fileName = ($_FILES['file']['name']) ? $new_image_name : "";

	//        }

	//        $arrayToAdd['project_id'] =$POST['project_id'];

	//        $arrayToAdd['agency_id'] = $this->session->userdata('cv_agency_id');

	//        $arrayToAdd['wk0_intervention'] = $POST['intervention'];

	//        $arrayToAdd['menpower'] = $POST['menpower'];

	//        $arrayToAdd['wk0_highlight'] = $POST['wk4_highlight'];

	//        $arrayToAdd['wk0_no'] = $POST['wk4_no'];

	//        $arrayToAdd['permanent'] = $POST['permanent'];

	//        $arrayToAdd['contractual'] = $POST['contractual'];

	//        $arrayToAdd['financial_progress'] = $POST['financial_progress'];

	//        $arrayToAdd['cement_used'] = $POST['cement_used'];

	//        $arrayToAdd['steel_used'] = $POST['steel_used'];


	//        if(isset($_FILES['file']) && $fileName!=''){ 

	//        $arrayToAdd['wk0_img'] = $fileName;

	//        }
	//        }

	//        if($POST['aqi_id'] && $POST['aqi_id']!=''){

	//        $arrayToAdd['start_day'] = $POST['start_day'];

	//        $arrayToAdd['end_day'] = $POST['end_day'];

	//        $aqi_id=$POST['aqi_id'];

	//        $arrayToAdd['updated_on'] = date("Y-m-d H:i:s");

	//        $arrayToAdd['updated_by'] = $this->session->userdata('cv_user_id');

	//        $update_id =  $this->CommonMdl->updateData($arrayToAdd,array('aqi_id'=>$aqi_id),'tbl_aqi');

	//        if($update_id!=''){
	//          if($supportrequired && $supp_status && $supp_id){
	//          for($i=0 ;$i< count($supportrequired) ;$i++){
	//          if(trim($supportrequired[$i])!='' && trim($supp_status[$i])!=2 && trim($supp_id[$i])!=''){
	//            $suppArray=array(
	//              'agency_id' => $this->session->userdata('cv_agency_id'),
	//              'project_id'=>$POST['project_id'],
	//              'supportrequired'=>$supportrequired[$i],
	//              'supp_status'=>$supp_status[$i],
	//              'status'=>1,
	//              'updated_on' =>$created_on,
	//              'updated_by' =>$this->session->userdata('cv_user_id'),
	//            );
	//            $supp_last_insert_id =  $this->CommonMdl->updateData($suppArray,array('supp_id'=>$supp_id[$i]),'tbl_support_required');

	//            $supplogArray=array(
	//              'supp_id'=>$supp_id[$i],
	//              'agency_id' => $this->session->userdata('cv_agency_id'),
	//              'project_id'=>$POST['project_id'],
	//              'supportrequired'=>$supportrequired[$i],
	//              'supp_status'=>$supp_status[$i],
	//              'status'=>1,
	//              'created_on' =>$created_on,
	//              'created_by' =>$this->session->userdata('cv_user_id'),
	//            );

	//            $supp_last_insert_id =  $this->CommonMdl->insertRow($supplogArray,'tbl_support_required_log');
	//        }elseif(trim($supportrequired[$i])!='' && trim($supp_status[$i])!=2 && trim($supp_id[$i])==''){
	//            $suppArray=array(
	//            'agency_id' => $this->session->userdata('cv_agency_id'),
	//            'project_id'=>$POST['project_id'],
	//            'supportrequired'=>$supportrequired[$i],
	//            'supp_status'=>$supp_status[$i],
	//            'status'=>1,
	//            'updated_on' =>$created_on,
	//            'updated_by' =>$this->session->userdata('cv_user_id'),
	//            'created_on' =>$created_on,
	//            'created_by' =>$this->session->userdata('cv_user_id'),
	//            );
	//            $supp_last_insert_id =  $this->CommonMdl->insertRow($suppArray,'tbl_support_required');
	//        if($supp_last_insert_id){
	//            $supplogArray=array(
	//            'supp_id' => $supp_last_insert_id,
	//            'agency_id' => $this->session->userdata('cv_agency_id'),
	//            'project_id'=>$POST['project_id'],
	//            'supportrequired'=>$supportrequired[$i],
	//            'supp_status'=>$supp_status[$i],
	//            'status'=>1,
	//            'created_on' =>$created_on,
	//            'created_by' =>$this->session->userdata('cv_user_id'),

	//            );
	//            $supp_last_insert_id =  $this->CommonMdl->insertRow($supplogArray,'tbl_support_required_log');
	//        }
	//        }elseif($supportrequired[$i]!='' && $supp_status[$i]==2 && $supp_id[$i]!=''){
	//            $suppArray=array(
	//            'agency_id' => $this->session->userdata('cv_agency_id'),
	//            'project_id'=>$POST['project_id'],
	//            'supportrequired'=>$supportrequired[$i],
	//            'supp_status'=>$supp_status[$i],
	//            'status'=>1,
	//            'created_on' =>$created_on,
	//            'created_by' =>$this->session->userdata('cv_user_id'),
	//            'updated_on' =>$created_on,
	//            'updated_by' =>$this->session->userdata('cv_user_id'),

	//            );
	//            $supp_last_insert_id =  $this->CommonMdl->updateData($suppArray,array('supp_id'=>$supp_id[$i]),'tbl_support_required');
	//        }elseif($supportrequired[$i]!='' && $supp_status[$i]==2 && $supp_id[$i]!=''){
	//            $suppArray=array(
	//            'agency_id' => $this->session->userdata('cv_agency_id'),
	//            'project_id'=>$POST['project_id'],
	//            'supportrequired'=>$supportrequired[$i],
	//            'supp_status'=>$supp_status[$i],
	//            'status'=>1,
	//            'created_on' =>$created_on,
	//            'created_by' =>$this->session->userdata('cv_user_id'),
	//            'updated_on' =>$created_on,
	//            'updated_by' =>$this->session->userdata('cv_user_id'),

	//            );
	//            $supp_last_insert_id =  $this->CommonMdl->insertRow($suppArray,'tbl_support_required');
	//             }
	//            }
	//          }
	//            echo json_encode(array('status'=>1,'msg'=>"Data updated successfully"));
	//            exit; 
	//        }else{
	//            echo json_encode(array('status'=>2,'msg'=>"Data not updated")); 
	//            exit; 
	//          }

	//        }else{

	//            $arrayToAdd['start_day'] = $POST['start_day'];

	//            $arrayToAdd['end_day'] = $POST['end_day'];

	//            $arrayToAdd['project_id'] = $POST['project_id'];

	//            $arrayToAdd['created_on'] = date("Y-m-d H:i:s");

	//            $arrayToAdd['updated_on'] = date("Y-m-d H:i:s");

	//            $arrayToAdd['created_by'] = $this->session->userdata('cv_user_id');

	//            $arrayToAdd['updated_by'] =$this->session->userdata('cv_user_id');

	//            $last_insert_id =  $this->CommonMdl->insertRow($arrayToAdd,'tbl_aqi');

	//          if($last_insert_id!=''){
	//            for($i=0;$i < count($supportrequired);$i++){

	//            if($supportrequired[$i]!='' && $supp_status[$i]!=2 && $supp_id[$i]==''){
	//              $suppArray=array(
	//              'agency_id' => $this->session->userdata('cv_agency_id'),
	//              'project_id'=>$POST['project_id'],
	//              'supportrequired'=>$supportrequired[$i],
	//              'supp_status'=>$supp_status[$i],
	//              'status'=>1,
	//              'updated_on' =>$created_on,
	//              'updated_by' =>$this->session->userdata('cv_user_id'),
	//              'created_on' =>$created_on,
	//              'created_by' =>$this->session->userdata('cv_user_id'),
	//              );
	//              $supp_last_insert_id =  $this->CommonMdl->insertRow($suppArray,'tbl_support_required');
	//            if($supp_last_insert_id){
	//              $supplogArray=array(
	//              'supp_id' => $supp_last_insert_id,
	//              'agency_id' => $this->session->userdata('cv_agency_id'),
	//              'project_id'=>$POST['project_id'],
	//              'supportrequired'=>$supportrequired[$i],
	//              'supp_status'=>$supp_status[$i],
	//              'status'=>1,
	//              'created_on' =>$created_on,
	//              'created_by' =>$this->session->userdata('cv_user_id'),

	//              );
	//              $supp_last_insert_id =  $this->CommonMdl->insertRow($supplogArray,'tbl_support_required_log');
	//              }
	//           }elseif($supportrequired[$i]!='' && $supp_status[$i]==2 && $supp_id[$i]==''){
	//              $suppArray=array(
	//              'agency_id' => $this->session->userdata('cv_agency_id'),
	//              'project_id'=>$POST['project_id'],
	//              'supportrequired'=>$supportrequired[$i],
	//              'supp_status'=>$supp_status[$i],
	//              'status'=>1,
	//              'updated_on' =>$created_on,
	//              'updated_by' =>$this->session->userdata('cv_user_id'),
	//              'created_on' =>$created_on,
	//              'created_by' =>$this->session->userdata('cv_user_id'),
	//              );
	//              $supp_last_insert_id =  $this->CommonMdl->insertRow($suppArray,'tbl_support_required');
	//            }
	//          }
	//          echo json_encode(array('status'=>1,'msg'=>"Data added successfully",'id'=>$last_insert_id)); 
	//          exit;
	//          } 
	//        else{
	//        echo json_encode(array('status'=>2,'msg'=>"Data not added")); 
	//        exit; 
	//        }
	//        }
	// }




	## AQI ##

	## VIDEO SLIDER
	public function DashboardActivityVideoSlider($condArr)
	{
		// print_data($condArr);
		$current_date = date('Y-m-d');
		if (empty($condArr['project_ids'][0])) {
			$data['activities_videos'] = $this->CommonMdl->getDasVideos($condArr);
			$data['all_activity_video'] = true;
		} else {
			$data['all_activity_video'] = false;
			$data['activities_videos'] = $this->CommonMdl->getDasVideos($condArr);
		}
		// print_data(var_dump($data['activities_videos']));
		foreach ($data['activities_videos'] as $key1 => $value) {
			$activity = $this->CommonMdl->getRow('tbl_project_task_activity', 'activity_title', array('project_task_activity_id' => $value['project_task_activity_id']));
			$data['activities_videos'][$key1]['activity_title'] = $activity->activity_title;
			// GET TASK NAME
			$parent_task_id = $this->CustomMdl->rootParentTaskIdEcho($value['project_task_id']);
			$task = $this->CommonMdl->getRow('tbl_project_task', 'task_title', array('project_task_id' => $parent_task_id));
			$data['activities_videos'][$key1]['task_title'] = $task->task_title;
			// GET TASK NAME
			// GET PROJECT NAME
			$project = $this->CommonMdl->getRow('tbl_project', 'project_title', array('project_id' => $value['project_id']));
			$data['activities_videos'][$key1]['project_title'] = $project->project_title;
			// GET PROJECT NAME
			// GET ALL PARENT TASK NAME 
			$_SESSION['task_titles'] = array();
			$parents = $this->CustomMdl->allParentNames($value['project_task_id']);
			$parentNames = "";
			$parents = array_reverse($parents);
			foreach ($parents as $key2 => $value) {
				$connector = " -> ";
				$parentNames = ($parentNames != "") ? $parentNames . $connector . $value : $value;
			}
			$data['activities_videos'][$key1]['all_parent_tasks_title'] = $parentNames;
			// GET ALL PARENT TASK NAME 
			// GET DELAYED DATE & EXPECTED DATE DATA
			$maxDelayedBy = 0;
			$activity = $this->CommonMdl->getRow('tbl_project_task_activity', '*', ['project_task_activity_id' => $data['activities_videos'][$key1]['project_task_activity_id']]);
			$daysToCompleteActivity = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
			// $weightageActivity = ($daysToCompleteActivity/$total_activites_days);
			// $weightageActivityProgress = $activity->activity_progress * $weightageActivity;
			// $totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;
			## CALCULATION OF REQUIRED %
			$activity->daysDiffWithEndDate = $daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
			$activity->daysDiffWithCurrentDate = $daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, date('Y-m-d'));
			$percentageRequiredInOneDay = 0;
			if ($daysDiffWithEndDate) {
				$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
			}
			$activity->percentageRequiredInOneDay = $percentageRequiredInOneDay;
			$requiredPercentage = (round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2) > 100) ? 100 : round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2);
			$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
			$activity->requiredPercentage = $requiredPercentage;
			$diffrenceInProgress = round(($requiredPercentage - $activity->activity_progress), 2);
			$daysDelayedOrBefore = 0;
			if ($percentageRequiredInOneDay) {
				$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;
			## CALCULATION OF REQUIRED %
			if ($daysDelayedOrBefore > 0) {
				$delayedByLabel = "Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days";
				$maxDelayedBy = 0;
				if (strtotime($activity->activity_end_date) < strtotime(date('Y-m-d'))) {
					if ($maxDelayedBy < strtotime(date('Y-m-d') . ' + ' . $taskDelayedBy . ' days')) {
						$maxDelayedBy = strtotime(date('Y-m-d') . ' + ' . $taskDelayedBy . ' days');
					}
				} else {
					if ($maxDelayedBy < strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days')) {
						$maxDelayedBy = strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days');
					}
				}
				$activity->expectedEndDateLabel = "<br/>Expected End date: ";
				$activity->expectedEndDate = Date('M j, Y', $maxDelayedBy);
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = $daysDelayedOrBefore * (-1);
				$unit = " days";
				$activity->expectedEndDateLabel = "<br/>Expected End date: ";
				$activity->expectedEndDate = Date('M j, Y', strtotime($activity->activity_end_date . ' - ' . $taskDelayedBy . ' days'));
			}

			if ($activity->activity_progress == 100) {
				$delayedByLabel = "Completed On :";
				$taskDelayedBy = date('M j,Y', strtotime($activity->activity_completed_on));
				$unit = "";
				$activity->expectedEndDate = "";
				$activity->expectedEndDateLabel = "";
			}
			// $totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + ($activity->requiredPercentage * $weightageActivity);
			$activity->delayedByLabel = $delayedByLabel;
			$activity->taskDelayedBy = $taskDelayedBy;
			if ($taskDelayedBy && $activity->activity_progress != 100 && $diffrenceInProgress > 0) {
				$activity->status = "delayed";
				$activity->color = getStatusColor("delayed");
				// array_push($activityData['delayed'], $activity);
			} else if ($activity->activity_progress == 100) {
				$activity->status = "completed";
				$activity->color = getStatusColor("completed");
				// array_push($activityData['completed'], $activity);
			} else if ($activity->activity_progress < 100 && (strtotime($activity->activity_end_date) < strtotime($current_date))) {
				$activity->status = "delayed";
				$activity->color = getStatusColor("delayed");
				// array_push($activityData['delayed'], $activity);
			} else if ($activity->activity_progress == 0 && (strtotime($activity->activity_start_date) > strtotime($current_date))) {
				$activity->status = "notstart";
				$delayedByLabel = "";
				$taskDelayedBy = "";
				$unit = "";
				$activity->color = getStatusColor("notstart");
				// array_push($activityData['notstart'], $activity);
			} else if ($activity->activity_progress < 100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))) {
				$activity->status = "ontime";
				$activity->color = getStatusColor("ontime");
				// array_push($activityData['ontime'], $activity);
			}
			$activity->taskDelayedBy = $activity->taskDelayedBy . ' ' . $unit;
			$data['activities_videos'][$key1]['dataStatus'] = (array)$activity;
			// GET DELAYED DATE & EXPECTED DATE DATA
		}
		// print_data($data['activities_images']);
		return $html['_html'] = $this->load->view('ajax/DashboardActivityVideoSliderAjax', $data, true);
	}


	## VIDEO VIEW ALL
	public function activityvideos()
	{
		$current_date = date('Y-m-d');

		// LOAD MORE VIDEOS VIA AJAX
		if (isset($_POST['q'])) {
			$condArr['project_ids'] = array($_POST['project_id']);
			$condArr['page_no'] = $_POST['page_no'];
			if ($_POST['project_id'] == 0) {
				$data['activities_videos'] = $this->CommonMdl->getAllVideos($condArr);
				$data['all_activity_video'] = true;
				// $data['activity_total_count'] =  count($data['activities_images']);
			} else {
				$data['activities_videos'] = $this->CommonMdl->getAllVideos($condArr);
				$data['all_activity_video'] = false;
				// $data['activity_total_count'] =  count($data['activities_images']);
			}

			// GET ALL ACTIVITY VIDEOS START

			foreach ($data['activities_videos'] as $key2 => $activity_image) {

				// if(strtotime($single_date) == strtotime(date('d-m-Y', strtotime($activity_image['created_on'])))){
				// GET TOTAL ACTIVITY IMAGES COUNT
				// $data['activities_videos'][$key2]['activity_total_count'] = count($this->CommonMdl->getLastUpdateImg($project_id,'no',$activity_image['updated_month'],$activity_image['updated_year']));
				// GET ACTIVITY NAME
				$activity = $this->CommonMdl->getRow('tbl_project_task_activity', 'activity_title', array('project_task_activity_id' => $activity_image['project_task_activity_id']));
				$data['activities_videos'][$key2]['activity_title'] = $activity->activity_title;
				// GET ACTIVITY NAME
				// GET DELAYED DATE & EXPECTED DATE DATA
				$maxDelayedBy = 0;
				$activity = $this->CommonMdl->getRow('tbl_project_task_activity', '*', ['project_task_activity_id' => $activity_image['project_task_activity_id']]);
				// if(empty($activity)){
				// 	print_data($activity_image['activities_videos']);
				// }
				$daysToCompleteActivity = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
				// $weightageActivity = ($daysToCompleteActivity/$total_activites_days);
				// $weightageActivityProgress = $activity->activity_progress * $weightageActivity;
				// $totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;
				## CALCULATION OF REQUIRED %
				$activity->daysDiffWithEndDate = $daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
				$activity->daysDiffWithCurrentDate = $daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, date('Y-m-d'));
				$percentageRequiredInOneDay = 0;
				if ($daysDiffWithEndDate) {
					$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
				}
				$activity->percentageRequiredInOneDay = $percentageRequiredInOneDay;
				$requiredPercentage = (round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2) > 100) ? 100 : round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2);
				$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
				$activity->requiredPercentage = $requiredPercentage;
				$diffrenceInProgress = round(($requiredPercentage - $activity->activity_progress), 2);
				$daysDelayedOrBefore = 0;
				if ($percentageRequiredInOneDay) {
					$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
				}
				$taskDelayedBy = 0;
				## CALCULATION OF REQUIRED %
				if ($daysDelayedOrBefore > 0) {
					$delayedByLabel = "Delayed by :";
					$taskDelayedBy = $daysDelayedOrBefore;
					$unit = " days";
					$maxDelayedBy = 0;
					if (strtotime($activity->activity_end_date) < strtotime(date('Y-m-d'))) {
						if ($maxDelayedBy < strtotime(date('Y-m-d') . ' + ' . $taskDelayedBy . ' days')) {
							$maxDelayedBy = strtotime(date('Y-m-d') . ' + ' . $taskDelayedBy . ' days');
						}
					} else {
						if ($maxDelayedBy < strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days')) {
							$maxDelayedBy = strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days');
						}
					}
					$activity->expectedEndDateLabel = "<br/>Expected End date: ";
					$activity->expectedEndDate = Date('M j, Y', $maxDelayedBy);
				} else {
					$delayedByLabel = "Ahead by :";
					$taskDelayedBy = $daysDelayedOrBefore * (-1);
					$unit = " days";
					$activity->expectedEndDateLabel = "<br/>Expected End date: ";
					$activity->expectedEndDate = Date('M j, Y', strtotime($activity->activity_end_date . ' - ' . $taskDelayedBy . ' days'));
				}

				if ($activity->activity_progress == 100) {
					$delayedByLabel = "Completed On :";
					$taskDelayedBy = date('M j,Y', strtotime($activity->activity_completed_on));
					$unit = "";
					$activity->expectedEndDate = "";
					$activity->expectedEndDateLabel = "";
				}
				// $totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + ($activity->requiredPercentage * $weightageActivity);
				$activity->delayedByLabel = $delayedByLabel;
				$activity->taskDelayedBy = $taskDelayedBy;
				if ($taskDelayedBy && $activity->activity_progress != 100 && $diffrenceInProgress > 0) {
					$activity->status = "delayed";
					$activity->color = getStatusColor("delayed");
					// array_push($activityData['delayed'], $activity);
				} else if ($activity->activity_progress == 100) {
					$activity->status = "completed";
					$activity->color = getStatusColor("completed");
					// array_push($activityData['completed'], $activity);
				} else if ($activity->activity_progress < 100 && (strtotime($activity->activity_end_date) < strtotime($current_date))) {
					$activity->status = "delayed";
					$activity->color = getStatusColor("delayed");
					// array_push($activityData['delayed'], $activity);
				} else if ($activity->activity_progress == 0 && (strtotime($activity->activity_start_date) > strtotime($current_date))) {
					$activity->status = "notstart";
					$delayedByLabel = "";
					$taskDelayedBy = "";
					$unit = "";
					$activity->color = getStatusColor("notstart");
					// array_push($activityData['notstart'], $activity);
				} else if ($activity->activity_progress < 100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))) {
					$activity->status = "ontime";
					$activity->color = getStatusColor("ontime");
					// array_push($activityData['ontime'], $activity);
				}
				$activity->taskDelayedBy = $activity->taskDelayedBy . ' ' . $unit;
				$data['activities_videos'][$key2]['dataStatus'] = (array)$activity;
				// GET DELAYED DATE & EXPECTED DATE DATA
				// GET ALL PARENT TASK NAME 
				$_SESSION['task_titles'] = array();
				$parents = $this->CustomMdl->allParentNames($activity_image['project_task_id']);
				$parentNames = "";
				$parents = array_reverse($parents);
				foreach ($parents as $key3 => $value) {
					$connector = " -> ";
					$parentNames = ($parentNames != "") ? $parentNames . $connector . $value : $value;
				}
				$data['activities_videos'][$key2]['all_parent_tasks_title'] = $parentNames;
				// GET ALL PARENT TASK NAME 
				// GET PROJECT NAME
				$project = $this->CommonMdl->getRow('tbl_project', 'project_title', array('project_id' => $activity_image['project_id']));
				$data['activities_videos'][$key2]['project_title'] = $project->project_title;
				// GET PROJECT NAME
				// GET TASK NAME
				$parent_task_id = $this->CustomMdl->rootParentTaskIdEcho($activity_image['project_task_id']);
				$task = $this->CommonMdl->getRow('tbl_project_task', 'task_title', array('project_task_id' => $parent_task_id));
				$data['activities_videos'][$key2]['task_title'] = $task->task_title;
			}
			// GET ALL ACTIVITY VIDEOS END

			// STORE ACTIVITIES HTML
			$html = '';
			if (!empty($data['activities_videos'])) {
				$html .= $this->load->view('ajax/ActivityVideoLoadMoreView', $data, true);
			} else {
			}
			// CHECK MORE VIDEOS EXISTS OR NOT
			if (count($data['activities_videos']) > 7) {
				$more_videos = TRUE;
			} else {
				$more_videos = FALSE;
			}

			echo json_encode(['more_videos' => $more_videos, 'html' => $html]);
		}
		// LOAD VIDEOS
		else {

			$project_id = decrypt($this->uri->segment(3));
			$condArr['project_ids'] = array($project_id);
			$data['project_id'] = $project_id;
			// print_data($project_id);
			if ($project_id == 0) {
				$data['activities_videos'] = $this->CommonMdl->getAllVideos($condArr);
				$data['all_activity_video'] = true;
				// $data['activity_total_count'] =  count($data['activities_images']);
			} else {
				$data['activities_videos'] = $this->CommonMdl->getAllVideos($condArr);
				$data['all_activity_video'] = false;
				// $data['activity_total_count'] =  count($data['activities_images']);
			}

			// GET ALL ACTIVITY VIDEOS START
			// print_data($data['activities_videos']);


			foreach ($data['activities_videos'] as $key2 => $activity_image) {

				// GET TOTAL ACTIVITY IMAGES COUNT

				// GET ACTIVITY NAME
				$activity = $this->CommonMdl->getRow('tbl_project_task_activity', 'activity_title', array('project_task_activity_id' => $activity_image['project_task_activity_id']));
				$data['activities_videos'][$key2]['activity_title'] = $activity->activity_title;
				// GET ACTIVITY NAME
				// GET DELAYED DATE & EXPECTED DATE DATA
				$maxDelayedBy = 0;
				$activity = $this->CommonMdl->getRow('tbl_project_task_activity', '*', ['project_task_activity_id' => $activity_image['project_task_activity_id']]);
				// if(empty($activity)){
				// 	print_data($activity_image['activities_videos']);
				// }
				$daysToCompleteActivity = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
				// $weightageActivity = ($daysToCompleteActivity/$total_activites_days);
				// $weightageActivityProgress = $activity->activity_progress * $weightageActivity;
				// $totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;
				## CALCULATION OF REQUIRED %
				$activity->daysDiffWithEndDate = $daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
				$activity->daysDiffWithCurrentDate = $daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, date('Y-m-d'));
				$percentageRequiredInOneDay = 0;
				if ($daysDiffWithEndDate) {
					$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
				}
				$activity->percentageRequiredInOneDay = $percentageRequiredInOneDay;
				$requiredPercentage = (round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2) > 100) ? 100 : round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2);
				$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
				$activity->requiredPercentage = $requiredPercentage;
				$diffrenceInProgress = round(($requiredPercentage - $activity->activity_progress), 2);
				$daysDelayedOrBefore = 0;
				if ($percentageRequiredInOneDay) {
					$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
				}
				$taskDelayedBy = 0;
				## CALCULATION OF REQUIRED %
				if ($daysDelayedOrBefore > 0) {
					$delayedByLabel = "Delayed by :";
					$taskDelayedBy = $daysDelayedOrBefore;
					$unit = " days";
					$maxDelayedBy = 0;
					if (strtotime($activity->activity_end_date) < strtotime(date('Y-m-d'))) {
						if ($maxDelayedBy < strtotime(date('Y-m-d') . ' + ' . $taskDelayedBy . ' days')) {
							$maxDelayedBy = strtotime(date('Y-m-d') . ' + ' . $taskDelayedBy . ' days');
						}
					} else {
						if ($maxDelayedBy < strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days')) {
							$maxDelayedBy = strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days');
						}
					}
					$activity->expectedEndDateLabel = "<br/>Expected End date: ";
					$activity->expectedEndDate = Date('M j, Y', $maxDelayedBy);
				} else {
					$delayedByLabel = "Ahead by :";
					$taskDelayedBy = $daysDelayedOrBefore * (-1);
					$unit = " days";
					$activity->expectedEndDateLabel = "<br/>Expected End date: ";
					$activity->expectedEndDate = Date('M j, Y', strtotime($activity->activity_end_date . ' - ' . $taskDelayedBy . ' days'));
				}

				if ($activity->activity_progress == 100) {
					$delayedByLabel = "Completed On :";
					$taskDelayedBy = date('M j,Y', strtotime($activity->activity_completed_on));
					$unit = "";
					$activity->expectedEndDate = "";
					$activity->expectedEndDateLabel = "";
				}
				// $totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + ($activity->requiredPercentage * $weightageActivity);
				$activity->delayedByLabel = $delayedByLabel;
				$activity->taskDelayedBy = $taskDelayedBy;
				if ($taskDelayedBy && $activity->activity_progress != 100 && $diffrenceInProgress > 0) {
					$activity->status = "delayed";
					$activity->color = getStatusColor("delayed");
					// array_push($activityData['delayed'], $activity);
				} else if ($activity->activity_progress == 100) {
					$activity->status = "completed";
					$activity->color = getStatusColor("completed");
					// array_push($activityData['completed'], $activity);
				} else if ($activity->activity_progress < 100 && (strtotime($activity->activity_end_date) < strtotime($current_date))) {
					$activity->status = "delayed";
					$activity->color = getStatusColor("delayed");
					// array_push($activityData['delayed'], $activity);
				} else if ($activity->activity_progress == 0 && (strtotime($activity->activity_start_date) > strtotime($current_date))) {
					$activity->status = "notstart";
					$delayedByLabel = "";
					$taskDelayedBy = "";
					$unit = "";
					$activity->color = getStatusColor("notstart");
					// array_push($activityData['notstart'], $activity);
				} else if ($activity->activity_progress < 100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))) {
					$activity->status = "ontime";
					$activity->color = getStatusColor("ontime");
					// array_push($activityData['ontime'], $activity);
				}
				$activity->taskDelayedBy = $activity->taskDelayedBy . ' ' . $unit;
				$data['activities_videos'][$key2]['dataStatus'] = (array)$activity;
				// GET DELAYED DATE & EXPECTED DATE DATA
				// GET ALL PARENT TASK NAME 
				$_SESSION['task_titles'] = array();
				$parents = $this->CustomMdl->allParentNames($activity_image['project_task_id']);
				$parentNames = "";
				$parents = array_reverse($parents);
				foreach ($parents as $key3 => $value) {
					$connector = " -> ";
					$parentNames = ($parentNames != "") ? $parentNames . $connector . $value : $value;
				}
				$data['activities_videos'][$key2]['all_parent_tasks_title'] = $parentNames;
				// GET ALL PARENT TASK NAME 
				// GET PROJECT NAME
				$project = $this->CommonMdl->getRow('tbl_project', 'project_title', array('project_id' => $activity_image['project_id']));
				$data['activities_videos'][$key2]['project_title'] = $project->project_title;
				// GET PROJECT NAME
				// GET TASK NAME
				$parent_task_id = $this->CustomMdl->rootParentTaskIdEcho($activity_image['project_task_id']);
				$task = $this->CommonMdl->getRow('tbl_project_task', 'task_title', array('project_task_id' => $parent_task_id));
				$data['activities_videos'][$key2]['task_title'] = $task->task_title;
			}
			// GET ALL ACTIVITY VIDEOS END

			$this->load->view('ActivityVideoGalleryView', $data);
		}
	}
	## VIDEO VIEW ALL
	## VIDEO SLIDER



	//Meeting function start from here 


	/*     * *********** Upload meeting file  **************** */

	public function meeting_file()
	{

		$id = $this->input->post('scedule_upcoming_id');
		$config['upload_path'] = './uploads/meeting_file/';
		$config['allowed_types'] = 'ppt|pdf|doc';
		$config['max_size'] = 5000;
		$config['max_width'] = 3300;
		$config['max_height'] = 3024;

		$this->load->library('upload', $config);
		$this->upload->initialize($config);

		$data = [];
		if ($_FILES['mom_pdf']['name'] != '') {
			if (!$this->upload->do_upload('mom_pdf')) {
				$this->form_validation->set_error_delimiters('<p class="error">', '</p>');
				echo $data['mom_error'] = 'MOM file' . ' ' . $this->upload->display_errors();
			} else {
				$data['mom_pdf'] = $this->upload->data();
			}
		}

		if ($_FILES['presentation_word']['name'] != '') {
			if (!$this->upload->do_upload('presentation_word')) {
				$this->form_validation->set_error_delimiters('<p class="error">', '</p>');
				echo $data['presentation_error'] = 'Presentation file' . ' ' . $this->upload->display_errors();
			} else {
				$data['presentation_word'] = $this->upload->data();
			}
		}

		if (($data['presentation_word']['file_name'] && $data['mom_pdf']['file_name']) != '') {
			$meeting_file = array(
				'presentation_word' => trim($data['presentation_word']['file_name']),
				'mom_file' => trim($data['mom_pdf']['file_name']),
			);
			$update = $this->CommonMdl->updateData($meeting_file, array('meeting_schedule_id' => $id), 'tbl_meeting_schedule');
			echo 1;
		}
	}

	public function upcoming_meeting_agenda()
	{
		$agendaData = $this->input->post('agendaData');

		if ($agendaData[0] == '') {
			echo 'Please fill all the agenda points';
		} else {
			$id = $this->input->post('scedule_upcoming_id');

			// storing all new requested users of meeting
			$blank = '';
			foreach ($agendaData as $key => $value) {
				if (empty($value)) {
					$blank = '0';
				}
				$data_meeting_agenda[] = array(
					'meeting_schedule_id' => $id,
					'agenda' => $value,
				);
			}


			if ($blank == '') {
				//  $deletePrevious = $this->CommonMdl->deleteRecord('tbl_schedule_agenda',array('meeting_schedule_id' =>$id));

				$sql = "DELETE FROM tbl_schedule_agenda WHERE  meeting_schedule_id ='" . $id . "'";

				$deletePrevious = $this->CustomMdl->rawQuerys($sql);
				$insert = $this->CommonMdl->insertinBatch($data_meeting_agenda, 'tbl_schedule_agenda');
				if ($insert) {
					$meeting_file = array(
						'upcoming_agenda' => '1',
					);
					$update = $this->CommonMdl->updateData($meeting_file, array('meeting_schedule_id' => $id), 'tbl_meeting_schedule');
					echo 1;
				}
			} else {
				echo 'Please fill all the agenda points';
			}
		}
	}

	public function upcoming_meeting_file()
	{
		//echo '<pre>'; print_r($_FILES);
		$id = $this->input->post('scedule_upcoming_id');
		$existing_meeting = $this->CommonMdl->getResult('tbl_schedule_presentation', '*', array('meeting_id' => $id));
		$countfile = count($existing_meeting);
		//echo '<pre>'; print_r($existing_meeting); die;
		$upcoming_presentation = '';
		$upcoming_presentation2 = '';
		$upcoming_presentation3 = '';
		$upcoming_presentation4 = '';
		$upcoming_presentation5 = '';
		$upcoming_presentation = isset($_FILES['upcoming_presentation']['name']);
		$upcoming_presentation2 = isset($_FILES['upcoming_presentation2']['name']);
		$upcoming_presentation3 = isset($_FILES['upcoming_presentation3']['name']);
		$upcoming_presentation4 = isset($_FILES['upcoming_presentation4']['name']);
		$upcoming_presentation5 = isset($_FILES['upcoming_presentation5']['name']);
		// print_r($_FILES);
		if (empty($upcoming_presentation) && empty($upcoming_presentation2) && empty($upcoming_presentation3) && empty($upcoming_presentation4) && empty($upcoming_presentation5)) {
			echo 'Blank field not allowed';
		} else {
			//            if ($countfile >= 3) {
			//                echo '*Warning ! Maximum 3 file allowed to upload';
			//            } else {
			$config['upload_path'] = './uploads/meeting_file/';
			$config['allowed_types'] = 'xhtml';
			$config['max_size'] = 25000;
			$config["allowed_types"] = "*";
			$this->load->library('upload', $config);
			$this->upload->initialize($config);
			// print_r($config);
			$data = array();
			$data2 = array();

			if ($upcoming_presentation != '') {
				if (!$this->upload->do_upload('upcoming_presentation')) {
					$this->form_validation->set_error_delimiters('<p class="error">', '</p>');

					$data['file1_error'] = $this->upload->display_errors();
				} else {
					$data['upcoming_presentation'] = $this->upload->data();

					$file1 = count($this->CommonMdl->getResult('tbl_schedule_presentation', '*', array('meeting_id' => $id, 'file_serial' => '1')));

					if ($file1 > 0) {
						$updateFileSql1 = array(
							'meeting_file' => $data['upcoming_presentation']['file_name'],
						);
						$updateFile1 = $this->CommonMdl->updateData($updateFileSql1, array('meeting_id' => $id, 'file_serial' => '1'), 'tbl_schedule_presentation');
					} else {

						$meeting_file = array(
							'meeting_id' => trim($id),
							'meeting_file' => trim($data['upcoming_presentation']['file_name']),
							'file_serial' => '1',
						);
						$last_insert_id = $this->CommonMdl->insertRow($meeting_file, 'tbl_schedule_presentation');
					}
				}
			}

			if ($upcoming_presentation2 != '') {
				if (!$this->upload->do_upload('upcoming_presentation2')) {
					$this->form_validation->set_error_delimiters('<p class="error">', '</p>');

					$data['file2_error'] = $this->upload->display_errors();
				} else {
					$data['upcoming_presentation2'] = $this->upload->data();
					$file2 = count($this->CommonMdl->getResult('tbl_schedule_presentation', '*', array('meeting_id' => $id, 'file_serial' => '2')));

					if ($file2 > 0) {
						$updateFileSql2 = array(
							'meeting_file' => $data['upcoming_presentation2']['file_name'],
						);
						$updateFile2 = $this->CommonMdl->updateData($updateFileSql2, array('meeting_id' => $id, 'file_serial' => '2'), 'tbl_schedule_presentation');
					} else {

						$meeting_file2 = array(
							'meeting_id' => trim($id),
							'meeting_file' => trim($data['upcoming_presentation2']['file_name']),
							'file_serial' => '2',
						);
						$last_insert_id2 = $this->CommonMdl->insertRow($meeting_file2, 'tbl_schedule_presentation');
					}
				}
			}

			if ($upcoming_presentation3 != '') {
				if (!$this->upload->do_upload('upcoming_presentation3')) {
					$this->form_validation->set_error_delimiters('<p class="error">', '</p>');

					$data['file3_error'] = $this->upload->display_errors();
				} else {
					$data['upcoming_presentation3'] = $this->upload->data();
					$file3 = count($this->CommonMdl->getResult('tbl_schedule_presentation', '*', array('meeting_id' => $id, 'file_serial' => '3')));

					if ($file3 > 0) {
						$updateFileSql3 = array(
							'meeting_file' => $data['upcoming_presentation3']['file_name'],
						);
						$updateFile3 = $this->CommonMdl->updateData($updateFileSql3, array('meeting_id' => $id, 'file_serial' => '3'), 'tbl_schedule_presentation');
					} else {

						$meeting_file3 = array(
							'meeting_id' => trim($id),
							'meeting_file' => trim($data['upcoming_presentation3']['file_name']),
							'file_serial' => '3',
						);
						$last_insert_id3 = $this->CommonMdl->insertRow($meeting_file3, 'tbl_schedule_presentation');
					}
				}
			}

			if ($upcoming_presentation4 != '') {
				if (!$this->upload->do_upload('upcoming_presentation4')) {
					$this->form_validation->set_error_delimiters('<p class="error">', '</p>');

					$data['file4_error'] = $this->upload->display_errors();
				} else {
					$data['upcoming_presentation4'] = $this->upload->data();
					$file4 = count($this->CommonMdl->getResult('tbl_schedule_presentation', '*', array('meeting_id' => $id, 'file_serial' => '4')));

					if ($file4 > 0) {
						$updateFileSql4 = array(
							'meeting_file' => $data['upcoming_presentation4']['file_name'],
						);
						$updateFile4 = $this->CommonMdl->updateData($updateFileSql4, array('meeting_id' => $id, 'file_serial' => '4'), 'tbl_schedule_presentation');
					} else {

						$meeting_file4 = array(
							'meeting_id' => trim($id),
							'meeting_file' => trim($data['upcoming_presentation4']['file_name']),
							'file_serial' => '4',
						);
						$last_insert_id4 = $this->CommonMdl->insertRow($meeting_file4, 'tbl_schedule_presentation');
					}
				}
			}


			if ($upcoming_presentation5 != '') {
				if (!$this->upload->do_upload('upcoming_presentation5')) {
					$this->form_validation->set_error_delimiters('<p class="error">', '</p>');

					$data['file5_error'] = $this->upload->display_errors();
				} else {
					$data['upcoming_presentation5'] = $this->upload->data();
					$file5 = count($this->CommonMdl->getResult('tbl_schedule_presentation', '*', array('meeting_id' => $id, 'file_serial' => '5')));

					if ($file5 > 0) {
						$updateFileSql5 = array(
							'meeting_file' => $data['upcoming_presentation5']['file_name'],
						);
						$updateFile5 = $this->CommonMdl->updateData($updateFileSql5, array('meeting_id' => $id, 'file_serial' => '5'), 'tbl_schedule_presentation');
					} else {

						$meeting_file5 = array(
							'meeting_id' => trim($id),
							'meeting_file' => trim($data['upcoming_presentation5']['file_name']),
							'file_serial' => '5',
						);
						$last_insert_id5 = $this->CommonMdl->insertRow($meeting_file5, 'tbl_schedule_presentation');
					}
				}
			}

			$getExisting_meeting = $this->CommonMdl->getResult('tbl_schedule_presentation', '*', array('meeting_id' => $id));

			$countMeeting = count($getExisting_meeting);

			if ($countMeeting == '5' || $countMeeting == '4' || $countMeeting == '3' || $countMeeting == '2' || $countMeeting == '1') {
				$presentationData = [];
				foreach ($getExisting_meeting as $key => $val) {
					$presentationData[] = $val->meeting_file;
				}
				$filePresentation = implode(",", $presentationData);
				$updateData = array(
					'presentation_word' => trim($filePresentation),
				);
				$updateScheduleMeeting = $this->CommonMdl->updateData($updateData, array('meeting_schedule_id' => $id), 'tbl_meeting_schedule');
			}
		}
		$data2['availableData'] = $getExisting_meeting;
		echo json_encode($data2);
	}

	public function getPresentation_bkp24032022()
	{
		$id = $this->input->post('id');

		$existing_presentaion = $this->CommonMdl->getResult('tbl_schedule_presentation', '*', array('meeting_id' => $id), array('col_name' => 'id', 'order' => 'ASC'));
		$data['id'] = $id;
		$data['existing_presentaion'] = $existing_presentaion;
		$html['_html'] = $this->load->view('ajax/presentationAjax', $data, true);
		return $this->output->set_content_type('application/json')->set_output(json_encode($html));
	}

	public function getPresentation()
    {
        $id = $this->input->post('id');
        $existing_presentaion = $this->CommonMdl->getResult('tbl_schedule_presentation', '*', array('meeting_id' => $id), array('col_name' => 'id', 'order' => 'ASC'));
        $data['id'] = $id;
        $data['existing_presentaion'] = $existing_presentaion;
        $existing_meeting_presentaion=$this->CommonMdl->getResult('tbl_meeting_documents', '*', array('meeting_id' => $id, 'is_deleted' => 0), array('col_name' => 'id', 'order' => 'ASC'));
        //print_data($existing_meeting_presentaion);
        $data['existing_meeting_presentaion'] = $existing_meeting_presentaion;
        $html['meeting_html'] = $this->load->view('ajax/meeting_document_ajaxView', $data, true);
        $html['_html'] = $this->load->view('ajax/presentationAjax', $data, true);
        return $this->output->set_content_type('application/json')->set_output(json_encode($html));
    }

	public function deletePresentation()
	{
		$presentaionid = $this->input->post('presentaionid');
		$meeting_id = $this->input->post('meeting_id');

		$updateFiledata = array(
			'meeting_file' => '',
		);

		$updateFile = $this->CommonMdl->updateData($updateFiledata, array('id' => $presentaionid), 'tbl_schedule_presentation');

		$getExisting_meeting = $this->CommonMdl->getResult('tbl_schedule_presentation', '*', array('meeting_id' => $meeting_id));

		$presentationData = [];
		foreach ($getExisting_meeting as $key => $val) {
			$presentationData[] = $val->meeting_file;
		}
		$filePresentation = implode(",", $presentationData);
		$updateData = array(
			'presentation_word' => trim($filePresentation),
		);
		$updateScheduleMeeting = $this->CommonMdl->updateData($updateData, array('meeting_schedule_id' => $meeting_id), 'tbl_meeting_schedule');
	}

	public function deleteAction()
	{
		$keyVal = $this->input->post('keyVal');
		$mom_id = $this->input->post('mom_id');
		$getExisting_mom = $this->CommonMdl->getResult('tbl_meeting_mom', '*', array('mom_id' => $mom_id));
		if (isset($getExisting_mom[0])) {
			$getAction = $getExisting_mom[0]->action;
		}
		$decodededAction = json_decode($getAction, true);
		$newActionData = [];
		foreach ($decodededAction as $key => $value) {
			if ($key != $keyVal) {         //this will remove selected data
				$newActionData[] = $value;
			}
		}

		$updateMomdata = array(
			'action' => json_encode($newActionData),
		);

		$update = $this->CommonMdl->updateData($updateMomdata, array('mom_id' => $mom_id), 'tbl_meeting_mom');
	}

	public function viewAttendees()
	{
		$id = $this->input->post('id');
		$existing_mom = $this->CommonMdl->getResult('tbl_meeting_mom', '*', array('schedule_meeting_id' => $id), array('col_name' => 'mom_id', 'order' => 'ASC'));

		$viewAttendeesSql = $this->CommonMdl->getResult('tbl_custom_attendees', '*', array('schedule_meeting_id' => $id), array('col_name' => 'attendess_id', 'order' => 'ASC'));
		// print_r($viewAttendeesSql); die;
		$data['id'] = $id;
		$data['viewAttendees'] = $viewAttendeesSql;
		$data['existing_mom'] = $existing_mom;

		$html['_html'] = $this->load->view('ajax/AttendeesAjax', $data, true);
		return $this->output->set_content_type('application/json')->set_output(json_encode($html));
	}

	public function deleteAttendees()
	{
		$id = $this->input->post('id');
		$meeting_schedule_id = $this->input->post('meeting_schedule_id');
		$delete = $this->CommonMdl->deleteRecord('tbl_custom_attendees', array('attendess_id' => $id));

		$getExisting_mom = $this->CommonMdl->getResult('tbl_meeting_mom', '*', array('schedule_meeting_id' => $meeting_schedule_id));
		$countMomData = count($getExisting_mom);

		$getExisting_attendees = $this->CommonMdl->getResult('tbl_custom_attendees', '*', array('schedule_meeting_id' => $meeting_schedule_id));
		$countAttendeesData = count($getExisting_attendees);

		if ($countMomData == '0' && $countAttendeesData == '0') {

			$schedule_meeting_data = array(
				'mom_file' => '0',
			);
			$update = $this->CommonMdl->updateData($schedule_meeting_data, array('meeting_schedule_id' => $meeting_schedule_id), 'tbl_meeting_schedule');
		}
		echo 'You have deleted attendess';
	}

	public function addmom()
	{
		$countAttendees = count($this->input->post('attendess_name'));
		$table1 = '';
		$table2 = '';
		$errorNameArr = [];
		$errorDesignationArr = [];
		$errorOrganizationArr = [];
		$errorAttendeesAndDesignationArr = [];
		$errorDesignationAndOrganizationArr = [];
		$errorAttendeesAndOrganizationArr = [];
		$errorAttendeesDetailsArr = [];

		for ($i = 0; $i < $countAttendees; $i++) {

			if ((empty($this->input->post('attendess_name')[$i])) && (!empty($this->input->post('attendess_designation')[$i])) && (!empty($this->input->post('attendess_organisation')[$i]))) {
				$table1 = '1';
				$errorNameArr[] = ($i + 1);
			} elseif ((empty($this->input->post('attendess_designation')[$i])) && (!empty($this->input->post('attendess_name')[$i])) && (!empty($this->input->post('attendess_organisation')[$i]))) {
				$table1 = '1';
				$errorDesignationArr[] = ($i + 1);
			} elseif ((empty($this->input->post('attendess_organisation')[$i])) && (!empty($this->input->post('attendess_name')[$i])) && (!empty($this->input->post('attendess_designation')[$i]))) {
				$table1 = '1';
				$errorOrganizationArr[] = ($i + 1);
			} elseif ((empty($this->input->post('attendess_name')[$i])) && (empty($this->input->post('attendess_designation')[$i])) && (!empty($this->input->post('attendess_organisation')[$i]))) {
				$table1 = '1';
				$errorAttendeesAndDesignationArr[] = ($i + 1);
			} elseif ((!empty($this->input->post('attendess_name')[$i])) && (empty($this->input->post('attendess_designation')[$i])) && (empty($this->input->post('attendess_organisation')[$i]))) {
				$table1 = '1';
				$errorDesignationAndOrganizationArr[] = ($i + 1);
			} elseif ((empty($this->input->post('attendess_name')[$i])) && (!empty($this->input->post('attendess_designation')[$i])) && (empty($this->input->post('attendess_organisation')[$i]))) {
				$table1 = '1';
				$errorAttendeesAndOrganizationArr[] = ($i + 1);
			} elseif ((empty($this->input->post('attendess_name')[$i])) && (empty($this->input->post('attendess_designation')[$i])) && (empty($this->input->post('attendess_organisation')[$i]))) {
				$table1 = '1';
				$errorAttendeesDetailsArr[] = ($i + 1);
			}

			$scedule_mom_id = $this->input->post('scedule_mom_id');
			$data_attendees[] = array(
				'attendess_name' => $this->input->post('attendess_name')[$i],
				'attendess_designation' => $this->input->post('attendess_designation')[$i],
				'attendess_organisation' => $this->input->post('attendess_organisation')[$i],
				'schedule_meeting_id' => $scedule_mom_id
			);
		}

		$errorArr = [];
		if (!empty($errorNameArr)) {
			if (count($errorNameArr) > 1) {
				$errorMsgName = implode(",", $errorNameArr);
				$lastItem = array_pop($errorNameArr); // c
				$errorMsgName = implode(', ', $errorNameArr); // a, b
				$errorMsgName .= ' & ' . $lastItem; // a, b and c
			} else {
				$errorMsgName = implode(",", $errorNameArr);
			}
			$errorArr[] = 'Attendees name on row ' . $errorMsgName;
		}

		if (!empty($errorDesignationArr)) {
			if (count($errorDesignationArr) > 1) {
				$errorMsgDesig = implode(",", $errorDesignationArr);
				$lastItem = array_pop($errorDesignationArr); // c
				$errorMsgDesig = implode(', ', $errorDesignationArr); // a, b
				$errorMsgDesig .= ' & ' . $lastItem; // a, b and c
			} else {
				$errorMsgDesig = implode(",", $errorDesignationArr);
			}
			array_push($errorArr, "Attendees designation on row $errorMsgDesig");
		}
		if (!empty($errorOrganizationArr)) {

			if (count($errorOrganizationArr) > 1) {
				$errorMsgOrg = implode(",", $errorOrganizationArr);
				$lastItem = array_pop($errorOrganizationArr); // c
				$errorMsgOrg = implode(', ', $errorOrganizationArr); // a, b
				$errorMsgOrg .= ' & ' . $lastItem; // a, b and c
			} else {
				$errorMsgOrg = implode(",", $errorOrganizationArr);
			}
			array_push($errorArr, "Attendees organization on row $errorMsgOrg");
		}

		if (!empty($errorAttendeesAndDesignationArr)) {

			if (count($errorAttendeesAndDesignationArr) > 1) {
				$errorMsgAttDes = implode(",", $errorAttendeesAndDesignationArr);
				$lastItem = array_pop($errorAttendeesAndDesignationArr); // c
				$errorMsgAttDes = implode(', ', $errorAttendeesAndDesignationArr); // a, b
				$errorMsgAttDes .= ' & ' . $lastItem; // a, b and c
			} else {
				$errorMsgAttDes = implode(",", $errorAttendeesAndDesignationArr);
			}
			array_push($errorArr, "Attendees name and designation on row $errorMsgAttDes");
		}

		if (!empty($errorDesignationAndOrganizationArr)) {
			if (count($errorDesignationAndOrganizationArr) > 1) {
				$errorMsgDesOrg = implode(",", $errorDesignationAndOrganizationArr);
				$lastItem = array_pop($errorDesignationAndOrganizationArr); // c
				$errorMsgDesOrg = implode(', ', $errorDesignationAndOrganizationArr); // a, b
				$errorMsgDesOrg .= ' & ' . $lastItem; // a, b and c
			} else {
				$errorMsgDesOrg = implode(",", $errorDesignationAndOrganizationArr);
			}
			array_push($errorArr, "Attendees designation and organization on row $errorMsgDesOrg");
		}
		if (!empty($errorAttendeesAndOrganizationArr)) {
			if (count($errorAttendeesAndOrganizationArr) > 1) {
				$errorAttOrg = implode(",", $errorAttendeesAndOrganizationArr);
				$lastItem = array_pop($errorAttendeesAndOrganizationArr); // c
				$errorAttOrg = implode(', ', $errorAttendeesAndOrganizationArr); // a, b
				$errorAttOrg .= ' & ' . $lastItem; // a, b and c
			} else {
				$errorAttOrg = implode(",", $errorAttendeesAndOrganizationArr);
			}
			array_push($errorArr, "Attendees name and organization on row $errorAttOrg");
		}

		if (!empty($errorAttendeesDetailsArr)) {
			if (count($errorAttendeesDetailsArr) > 1) {
				$errorMsgDetails = implode(",", $errorAttendeesDetailsArr);
				$lastItem = array_pop($errorAttendeesDetailsArr); // c
				$errorMsgDetails = implode(', ', $errorAttendeesDetailsArr); // a, b
				$errorMsgDetails .= ' & ' . $lastItem; // a, b and c
			} else {
				$errorMsgDetails = implode(",", $errorAttendeesDetailsArr);
			}
			array_push($errorArr, "Attendees details on row $errorMsgDetails");
		}


		$errorDiscussionDetailsArr = [];
		$errorDiscussionPointArr = [];
		$errorActionPointsArr = [];
		// if($table1 ==''){
		$count = count($this->input->post('meeting_point'));
		for ($i = 0; $i < $count; $i++) {
			if (empty($this->input->post('meeting_point')[$i])) {
				$table2 = '1';
				$errorDiscussionPointArr[] = ($i + 1);
				//echo  '<br>Please fill meeting point on row '.($i+1).' in meeting discussion';
			}
            if(!empty(@$this->input->post('action_taken')[$i + 1])){
			foreach (@$this->input->post('action_taken')[$i + 1] as $actionKey => $actionVal) {
				if (empty($actionVal)) {
					$table2 = '1';
					$errorActionPointsArr[] = ($i + 1);
					//echo  '<br> Please fill action taken on row '.($actionKey+1).' in meeting discussion';
				}
			}
            }
			$scedule_mom_id = $this->input->post('scedule_mom_id');
			$data_meeting_mom[] = array(
				'point' => $this->input->post('meeting_point')[$i],
				'action' => json_encode($this->input->post('action_taken')[$i + 1]),
				'schedule_meeting_id' => $scedule_mom_id
			);
		}


		// }


		if ((!empty($errorDiscussionPointArr)) && (empty($errorActionPointsArr))) {
			if (count($errorDiscussionPointArr) > 1) {
				$errorDisPoint = implode(",", $errorDiscussionPointArr);
				$lastItem = array_pop($errorDiscussionPointArr); // c
				$errorDisPoint = implode(', ', $errorDiscussionPointArr); // a, b
				$errorDisPoint .= ' & ' . $lastItem; // a, b and c
			} else {
				$errorDisPoint = implode(",", $errorDiscussionPointArr);
			}
			array_push($errorArr, "Discussion point on row $errorDisPoint");
		}


		if ((empty($errorDiscussionPointArr)) && (!empty($errorActionPointsArr))) {
			if (count($errorActionPointsArr) > 1) {
				$errorActPoint = implode(",", $errorActionPointsArr);
				$lastItem = array_pop($errorActionPointsArr); // c
				$errorActPoint = implode(', ', $errorActionPointsArr); // a, b
				$errorActPoint .= ' & ' . $lastItem; // a, b and c
			} else {
				$errorActPoint = implode(",", $errorActionPointsArr);
			}
			array_push($errorArr, "Action point on row $errorActPoint");
		}

		if ((!empty($errorDiscussionPointArr)) && (!empty($errorActionPointsArr))) {
			if (count($errorDiscussionPointArr) > 1) {
				$errorDisPointall = implode(",", $errorDiscussionPointArr);
				$lastItem = array_pop($errorDiscussionPointArr); // c
				$errorDisPointall = implode(', ', $errorDiscussionPointArr); // a, b
				$errorDisPointall .= ' & ' . $lastItem; // a, b and c
			} else {
				$errorDisPointall = implode(",", $errorDiscussionPointArr);
			}
			array_push($errorArr, "Discussion details on row $errorDisPointall");
		}


		if (!empty($errorArr)) {
			if (count($errorArr) != '1') {
				echo '<b>Please update the following details:-<br></b>';
			}

			foreach ($errorArr as $key => $val) {
				if (count($errorArr) == '1') {
					echo 'Please fill the ' . $val . '<br>';
				} else {
					echo '<div class="multiple_data">' . ($key + 1) . '. ' . $val . '</div>';
				}
			}
		} else {
			$scedule_mom_id = $this->input->post('scedule_mom_id');
			$momSql = "DELETE FROM tbl_meeting_mom WHERE  schedule_meeting_id ='" . $scedule_mom_id . "'";
			$deleteMom = $this->CustomMdl->rawQuerys($momSql);

			$insert = $this->CommonMdl->insertinBatch($data_meeting_mom, 'tbl_meeting_mom');

			$sql = "DELETE FROM tbl_custom_attendees WHERE  schedule_meeting_id ='" . $scedule_mom_id . "'";
			$deleteAttendees = $this->CustomMdl->rawQuerys($sql);
			$insertAttendees = $this->CommonMdl->insertinBatch($data_attendees, 'tbl_custom_attendees');


			$schedule_meeting_data = array(
				'mom_file' => '1',
			);
			$update = $this->CommonMdl->updateData($schedule_meeting_data, array('meeting_schedule_id' => $scedule_mom_id), 'tbl_meeting_schedule');
			echo '1';
		}
	}




	public function mompdf()
	{

		$meeting_id = $this->uri->segment(3);

		if (!empty($meeting_id)) {
			$data['mom'] = $meeting_id;
			$data['meeting_schedule'] = $this->CommonMdl->getResult('tbl_meeting_schedule', '*', array('meeting_schedule_id' => $meeting_id), array('col_name' => 'meeting_schedule_id', 'order' => 'ASC'));
			$data['attendees'] = $this->CommonMdl->getResult('tbl_custom_attendees', '*', array('schedule_meeting_id' => $meeting_id), array('col_name' => 'attendess_id', 'order' => 'ASC'));
			$data['meeting_point'] = $this->CommonMdl->getResult('tbl_meeting_mom', '*', array('schedule_meeting_id' => $meeting_id), array('col_name' => 'mom_id', 'order' => 'ASC'));

			//  echo '<pre>';  print_r($data['meeting_schedule'][0]->meeting_date); die;
			include_once(FCPATH . 'vendor/mpdf/mpdf.php');
			$mpdf = new Mpdf();

			$data['title'] = 'MOM';
			$html = $this->load->view('ajax/momAjax', $data, true);
			$mpdf->WriteHTML($html);
			//$mpdf->Output();  /* opens in browser */
			$filename = 'MoM_' . str_replace(' ', '_', $data['meeting_schedule'][0]->meeting_name) . '_' . str_replace(',', '_', str_replace(' ', '_', date('M j, Y', strtotime($data['meeting_schedule'][0]->meeting_date))));
			$mpdf->Output($filename . '.pdf', 'D'); /* it downloads the file into the user system, with give name */
			exit;
		} else {
			redirect('dashboard/createmeetingschedule');
		}
	}

	public function deleteMom()
	{
		$momid = $this->input->post('momid');
		$meeting_schedule_id = $this->input->post('meeting_schedule_id');
		$delete = $this->CommonMdl->deleteRecord('tbl_meeting_mom', array('mom_id' => $momid));
		//echo 'You have deleted discussion point and action for meeting';

		$getExisting_mom = $this->CommonMdl->getResult('tbl_meeting_mom', '*', array('schedule_meeting_id' => $meeting_schedule_id));
		$countMomData = count($getExisting_mom);

		$getExisting_attendees = $this->CommonMdl->getResult('tbl_custom_attendees', '*', array('schedule_meeting_id' => $meeting_schedule_id));
		$countAttendeesData = count($getExisting_attendees);

		if ($countMomData == '0' && $countAttendeesData == '0') {

			$schedule_meeting_data = array(
				'mom_file' => '0',
			);
			$update = $this->CommonMdl->updateData($schedule_meeting_data, array('meeting_schedule_id' => $meeting_schedule_id), 'tbl_meeting_schedule');
		}
		echo 'You have delete MOM data';
	}

	public function getMeetingAgenda()
	{
		$id = $this->input->post('id');

		$existing_agenda = $this->CommonMdl->getResult('tbl_schedule_agenda', '*', array('meeting_schedule_id' => $id), array('col_name' => 'agenda_id', 'order' => 'ASC'));
		$data['id'] = $id;
		$data['existing_agenda'] = $existing_agenda;
		$html['_html'] = $this->load->view('ajax/GetAgendaDataAjax', $data, true);
		return $this->output->set_content_type('application/json')->set_output(json_encode($html));
	}

	public function editMeetingAgenda()
	{
		$id = $this->input->post('id');

		$existing_agenda = $this->CommonMdl->getResult('tbl_schedule_agenda', '*', array('meeting_schedule_id' => $id), array('col_name' => 'agenda_id', 'order' => 'ASC'));
		$data['id'] = $id;
		$data['existing_agenda'] = $existing_agenda;
		$html['_html'] = $this->load->view('ajax/AgendaDataAjax', $data, true);
		return $this->output->set_content_type('application/json')->set_output(json_encode($html));
	}

	public function deleteAgenda()
	{
		$agendaid = $this->input->post('agendaid');
		$meeting_schedule_id = $this->input->post('meeting_schedule_id');
		$delete = $this->CommonMdl->deleteRecord('tbl_schedule_agenda', array('agenda_id' => $agendaid));

		$existing_agenda = $this->CommonMdl->getResult('tbl_schedule_agenda', '*', array('agenda_id' => $agendaid));
		$countAgenda = count($existing_agenda);
		if ($countAgenda == 0) {
			$data = array(
				'upcoming_agenda' => '0',
			);
			$update = $this->CommonMdl->updateData($data, array('meeting_schedule_id' => $meeting_schedule_id), 'tbl_meeting_schedule');
		}
		echo 'You have deleted agenda';
	}
	public function viewrod()
	{
		$data = array();
		$presentYear = $this->CommonMdl->getResult('tbl_master_rod', 'rod_date');
		if (!empty($presentYear)) {
			$years = [];
			foreach ($presentYear as $result) {
				$years[] = date('Y', strtotime($result->rod_date));
			}

			$sorted_year = array();
			$unique_year = [];
			foreach ($years as $key => $row) {
				$sorted_year[$key] = $row;
			}
			array_multisort($sorted_year, SORT_DESC, $years);
			$unique_year = array_unique($sorted_year);
			$data['presentYear'] = (isset($unique_year[0]) ? $unique_year[0] : '');
			$data['presentMonth'] = date('m');
		}
		$this->load->view('viewMom', $data);
	}

	public function getCountry()
	{
		$data = array();
		$data['rod'] = $this->CommonMdl->getResult('tbl_master_rod', 'rod_date');
		$html['_html'] = $this->load->view('ajax/Getrod', $data, true);
		return $this->output->set_content_type('application/json')->set_output(json_encode($html));
	}

	public function getMonthRod()
	{
		$data = array();
		$year = $this->input->post('year');
		$data['year'] = $year;
		$data['month'] = $this->CommonMdl->rawQuery("select rod_date from tbl_master_rod where YEAR(rod_date)=" . $year);
		$html['_html'] = $this->load->view('ajax/Getrodformonth', $data, true);
		return $this->output->set_content_type('application/json')->set_output(json_encode($html));
	}

    public function getRod()
    {
        $data = array();
        $year = $this->input->post('year');
        $month = $this->input->post('month');
        $data['year']=$year;
        $roddata = $this->CommonMdl->rawQuery("select tbl_document_rod.rod_id,tbl_document_rod.document_rod_id,tbl_master_rod.rod_date,tbl_document_rod.document from tbl_master_rod Left JOIN tbl_document_rod ON tbl_document_rod.rod_id=tbl_master_rod.rod_id where YEAR(rod_date)=" . $year . " AND MONTH(rod_date)=" . $month."  ORDER BY tbl_master_rod.rod_date ASC");
        //print_data($roddata);
        $data['roddata'] = [];
        foreach($roddata as $rod){
            //$data['roddata'][strtotime($rod->rod_date)] = $rod->document;
            $keyInArray = strtotime($rod['rod_date']);
            if (array_key_exists($keyInArray,$data['roddata'])){
                if($rod['document']){
                    $data['roddata'][strtotime($rod['rod_date'])] = $data['roddata'][strtotime($rod['rod_date'])].','.$rod['document'];
                }
            }else{
                if($rod['document']){
                    $data['roddata'][strtotime($rod['rod_date'])] = $rod['document'];
                }
                
            }
        }
        //$data['roddata'] = ksort($data['roddata']);
        //print_data($data['roddata']);
        // echo $this->db->last_query();exit;
        $html['_html'] = $this->load->view('ajax/Getroddata', $data, true);
        return $this->output->set_content_type('application/json')->set_output(json_encode($html));
    }

	public function saveRod()
	{
		$rod_date = date("Y-m-d", strtotime($this->input->post('rod_date')));

		$config['upload_path'] = 'uploads/rod/';
		$path = $config['upload_path'];

		$config['allowed_types'] = '*';
		$config['max_size'] = 25000;
		$this->load->library('upload', $config);
		$this->upload->initialize($config);

		$rod_data = array(
			'rod_date' => $rod_date,
			'created_on' => date("Y-m-d h:i:sa"),
		);

		$check_rod = $this->CommonMdl->getResult('tbl_master_rod', '*', ['rod_date' => $rod_date]);

		if (empty($check_rod)) {
			$insert_rod_date =  $this->CommonMdl->insertRow($rod_data, 'tbl_master_rod');
			if (!empty($insert_rod_date)) {
				if (!empty($_FILES['rod_file'])) {
					if ($this->upload->do_upload('rod_file')) {
						$moved_img = $this->upload->data();
						$rod_document_name = $moved_img['file_name'];
					} else {
						$message = $this->upload->display_errors();
						echo json_encode(['status' => 0, 'message' => $message]);
						exit;
					}
				}
				$rod_document_data = array(
					'rod_id' => $insert_rod_date,
					'document' => $rod_document_name,
					'created_on' => date("Y-m-d h:i:sa"),
				);
				$insert_rod_document =  $this->CommonMdl->insertRow($rod_document_data, 'tbl_document_rod');
				$message = 'RoD has been added successfully.';
				echo json_encode(['status' => 1, 'message' => $message]);
				exit;
			}
		} else {
			if (!empty($_FILES['rod_file'])) {
				if ($this->upload->do_upload('rod_file')) {
					$moved_img = $this->upload->data();
					$rod_document_name = $moved_img['file_name'];
				} else {
					$message = $this->upload->display_errors();
					echo json_encode(['status' => 0, 'message' => $message]);
					exit;
				}
			}
			$rod_document_data = array(
				'rod_id' => $check_rod[0]->rod_id,
				'document' => $rod_document_name,
				'created_on' => date("Y-m-d h:i:sa"),
			);
			$insert_rod_document =  $this->CommonMdl->insertRow($rod_document_data, 'tbl_document_rod');
			$message = 'RoD has been added successfully.';
			echo json_encode(['status' => 1, 'message' => $message]);
			exit;
		}
	}

	public function mergeMomPdfRod()
	{

		$meeting_id =  $this->input->post('momid');

		if (!empty($meeting_id)) {
			$data['mom'] = $meeting_id;
			$data['meeting_schedule'] = $this->CommonMdl->getResult('tbl_meeting_schedule', '*', array('meeting_schedule_id' => $meeting_id), array('col_name' => 'meeting_schedule_id', 'order' => 'ASC'));
			$data['attendees'] = $this->CommonMdl->getResult('tbl_custom_attendees', '*', array('schedule_meeting_id' => $meeting_id), array('col_name' => 'attendess_id', 'order' => 'ASC'));
			$data['meeting_point'] = $this->CommonMdl->getResult('tbl_meeting_mom', '*', array('schedule_meeting_id' => $meeting_id), array('col_name' => 'mom_id', 'order' => 'ASC'));

			$meeting_date = $data['meeting_schedule'][0]->meeting_date;
			include_once(FCPATH . 'vendor/mpdf/mpdf.php');
			$mpdf = new Mpdf();

			$data['title'] = 'MOM';
			$html = $this->load->view('ajax/momAjax', $data, true);
			$mpdf->WriteHTML($html);
			//$mpdf->Output();  /* opens in browser */
			$filename = 'MoM_' . str_replace(' ', '_', $data['meeting_schedule'][0]->meeting_name) . '_' . str_replace(',', '_', str_replace(' ', '_', date('M j, Y', strtotime($data['meeting_schedule'][0]->meeting_date))));
			// $mpdf->Output($filename . '.pdf', 'D'); /* it downloads the file into the user system, with give name */
			$mpdf->Output('uploads/rod/' . $filename . '.pdf', 'F');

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
				}
			}
			echo 'RoD has been updated';
			exit;
		} else {
			redirect('dashboard/createmeetingschedule');
		}
	}

    public function deleteRod()
    {
        $res = ['status' => 1, 'msg' => '', 'is_all_deleted' => 0];
        $doc = $this->input->post('doc');
        
        $check_rod_for_document = $this->CommonMdl->getResult('tbl_document_rod', '*', ['document' => $doc]);
        $check_rod = $this->CommonMdl->getResult('tbl_document_rod', '*', ['rod_id' => $check_rod_for_document[0]->rod_id]);
        
        $availability_rod = count($check_rod);
        if ($availability_rod == 1) {
            $res['is_all_deleted'] = 1;
            $delete_document = $this->CommonMdl->deleteRecord('tbl_document_rod', array('document_rod_id' => $check_rod_for_document[0]->rod_id));
            $delete_master = $this->CommonMdl->deleteRecord('tbl_master_rod', array('rod_id' => $check_rod_for_document[0]->rod_id));
            //echo '';
            $res['msg'] = 'You have deleted MOM document';
            //exit();
        } else if ($availability_rod > 1) {
            $delete_document = $this->CommonMdl->deleteRecord('tbl_document_rod', array('document' => $doc));
            $res['msg'] = 'You have deleted MOM document';
            //exit();
        }
        echo json_encode($res);
    }

    public function upcoming_meeting_documentFile(){
        if(isset($_POST) && count($_POST)>0 && !empty($_POST)){
            $datatoADD=array();
            $scedule_upcoming_id=isset($_POST['scedule_upcoming_id'])?$_POST['scedule_upcoming_id']:'';
            $upcoming_id=isset($_POST['upcoming_id'])?$_POST['upcoming_id']:'';
            $totalFiles=count($_FILES['meetingDocumentFile']['name']);
            //echo $totalFiles; die;
        
            if($totalFiles>0){
                for($i=0; $i<$totalFiles; $i++){
                    if(!empty($_FILES['meetingDocumentFile']['name'][$i])){
                    $config['upload_path'] = './uploads/meeting_file/';
                    $config['allowed_types'] = '*';
                    $config['max_size'] = 25000;
                    $config['file_name'] = str_replace([',','','(', ')', '!', '@', '#', '$', '%', '^', '&', '*'],'_',$_FILES['meetingDocumentFile']['name'][$i]);
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);
                    $_FILES['file']['name']=$_FILES['meetingDocumentFile']['name'][$i];
                    $_FILES['file']['type']=$_FILES['meetingDocumentFile']['type'][$i];
                    $_FILES['file']['tmp_name']=$_FILES['meetingDocumentFile']['tmp_name'][$i];
                    $_FILES['file']['error']=$_FILES['meetingDocumentFile']['error'][$i];
                    $_FILES['file']['size']=$_FILES['meetingDocumentFile']['size'][$i];                
                    list($docFileName, $ext)=explode(".", $_FILES['meetingDocumentFile']['name'][$i]);
                    $ext=explode(".", $_FILES['meetingDocumentFile']['name'][$i]);
                    $ext=end($ext);
                    //echo $ext."<br>"; die;                   
                    if($this->upload->do_upload('file')) {
                    $moved_img = $this->upload->data();
                    $document_name=$moved_img['file_name'];
                    }else {
                    $message = $this->upload->display_errors();
                    echo json_encode(['status' =>'error', 'message' => $message]); exit;
                    }                    
                    $current_date=date("Y-m-d H:i:s");
                    $userId=$this->session->userdata('cv_user_id');
                    $meeting_document_detail= array(
                    'meeting_id'=>$scedule_upcoming_id,
                    'document_name' =>$document_name,
                    'document_ext' => $ext,
                    'created_on' => $current_date,
                    'updated_on' => $current_date,
                    'created_by' => $userId
                    );                    
                    array_push($datatoADD, $meeting_document_detail);
                }
                }
                //echo "<pre>"; print_r($datatoADD); die();
                $this->CommonMdl->insertinBatch($datatoADD,'tbl_meeting_documents');
                $all_presentation=array();
                $existing_meeting_presentaion=$this->CommonMdl->getResult('tbl_meeting_documents', '*', array('meeting_id' => $scedule_upcoming_id, 'is_deleted' => 0), array('col_name' => 'id', 'order' => 'ASC'));
                //print_data($existing_meeting_presentaion);
                if(count($existing_meeting_presentaion)>0){
                foreach ($existing_meeting_presentaion as $presentaionData) {
                array_push($all_presentation, $presentaionData->document_name);
                }
                }
                $get_all_presentation=implode(',',$all_presentation);
                //echo $get_all_presentation."<br>";
                //echo "<pre>"; print_r($all_presentation); die();
                $updateData= array(
                'presentation_word' => $get_all_presentation,
                'updated_on' => $current_date
                );
                //echo "<pre>"; print_r($updateData); die();
                $this->CommonMdl->updateData($updateData,array('meeting_schedule_id'=>$scedule_upcoming_id),'tbl_meeting_schedule');
                $data['existing_meeting_presentaion'] = $existing_meeting_presentaion;
                $meeting_html= $this->load->view('ajax/meeting_document_ajaxView', $data, true);
                echo json_encode(array('status'=>'success','message'=>'File uploaded successfully.','data'=>$meeting_html)); exit;
            }else{
             die(json_encode(array('status'=>'error','message'=>'Please select a file!')));   
            }
        }else{
            die(json_encode(array('status'=>'error','message'=>'Invalid request!')));
        }
     }

         public function delete_meeting_presentation(){
        //die("fine here...");
        if(isset($_POST) && count($_POST)>0 && !empty($_POST)){
            $current_date=date("Y-m-d H:i:s");
            $presentation=isset($_POST['presentation'])?$_POST['presentation']:'';
            $scedule_upcoming_id=isset($_POST['scedule_upcoming_id'])?$_POST['scedule_upcoming_id']:'';
            //echo $scedule_upcoming_id; die();
            $updateData= array(
            'is_deleted' => 1,
            'updated_on' => $current_date
            );
            $all_presentation=array();
            if($presentation!="" && $scedule_upcoming_id!=""){
            $this->CommonMdl->updateData($updateData,array('id'=>$presentation),'tbl_meeting_documents');
            $existing_meeting_presentaion=$this->CommonMdl->getResult('tbl_meeting_documents', '*', array('meeting_id' => $scedule_upcoming_id, 'is_deleted' => 0), array('col_name' => 'id', 'order' => 'ASC'));
            //print_data($existing_meeting_presentaion);
            if(count($existing_meeting_presentaion)>0){
             foreach ($existing_meeting_presentaion as $presentaionData) {
                array_push($all_presentation, $presentaionData->document_name);
             }
            $get_all_presentation=implode(',',$all_presentation);
            //echo $get_all_presentation."<br>";
            //echo "<pre>"; print_r($all_presentation); die();
            $updateData= array(
            'presentation_word' => $get_all_presentation,
            'updated_on' => $current_date
            );
            //echo "<pre>"; print_r($updateData); die();
            $this->CommonMdl->updateData($updateData,array('meeting_schedule_id'=>$scedule_upcoming_id),'tbl_meeting_schedule');   
            }else{
            $updateData= array(
            'presentation_word' => '',
            'updated_on' => $current_date
            );
            //echo "<pre>"; print_r($updateData); die();
            $this->CommonMdl->updateData($updateData,array('meeting_schedule_id'=>$scedule_upcoming_id),'tbl_meeting_schedule');  
            }
            $data['existing_meeting_presentaion'] = $existing_meeting_presentaion;
            $meeting_html= $this->load->view('ajax/meeting_document_ajaxView', $data, true);
            echo json_encode(array('status'=>'success','message'=>'File deleted successfully.','data'=>$meeting_html)); exit;
            }else{
               echo json_encode(array('status'=>'error','message'=>'Something went wrong!','data'=>'')); exit; 
            }
        }else{
         die(json_encode(array('status'=>'error','message'=>'Invalid request !')));   
        }
        
    }

//export rod function 21-09-2022
 public function exportRod()
    {
        $startDate =  $this->uri->segment(3);
        $startDate = new DateTime($startDate);
        $startDate->modify('-1 day');
        $startDate = $startDate->format('Y-m-d');

        $endDate =  $this->uri->segment(4);
        $endDate = new DateTime($endDate);
        $endDate->modify('+1 day');
        $endDate = $endDate->format('Y-m-d');
        $orderBymeeting = $this->uri->segment(5);
        if ($startDate != '' && $endDate != '' && $orderBymeeting != '') {

            $meetsql = "SELECT meeting_schedule_id,meeting_name FROM tbl_meeting_schedule WHERE (created_on BETWEEN '$startDate' AND '$endDate') ORDER BY meeting_schedule_id $orderBymeeting";
            $meetingBetweenDate = $this->CustomMdl->rawQuery($meetsql);

            if (!empty($meetingBetweenDate)) {
                $dataMomArr = [];
                foreach ($meetingBetweenDate as $key => $value) {
                    $meeting_schedule = $this->CommonMdl->getResult('tbl_meeting_schedule', '*', array('meeting_schedule_id' => $value['meeting_schedule_id']), array('col_name' => 'meeting_schedule_id', 'order' => 'ASC'));
                    $attendeesResult = $this->CommonMdl->getResult('tbl_custom_attendees', '*', array('schedule_meeting_id' => $value['meeting_schedule_id']), array('col_name' => 'attendess_id', 'order' => 'ASC'));

                    $meeting_point = $this->CommonMdl->getResult('tbl_meeting_mom', '*', array('schedule_meeting_id' => $value['meeting_schedule_id']), array('col_name' => 'mom_id', 'order' => 'ASC'));

                    if (!empty($attendeesResult) || !empty($meeting_point)) {
                        $dataMomArr[$key]['meeting_schedule_id'] = $value['meeting_schedule_id'];
                        $dataMomArr[$key]['meeting_name'] = $value['meeting_name'];
                    }
                    if (!empty($meeting_schedule)) {
                        $dataMomArr[$key]['meeting_schedule'] = $meeting_schedule;
                    }
                    if (!empty($attendeesResult)) {
                        $dataMomArr[$key]['attendees'] = $attendeesResult;
                    }
                    if (!empty($meeting_point)) {
                        $dataMomArr[$key]['meeting_point'] = $meeting_point;
                    }
                }
            }

            include_once(FCPATH . 'vendor/mpdf/mpdf.php');
            $mpdf = new Mpdf();
            $data['title'] = 'ROD';
            $data['meeting_data'] = $dataMomArr;
            $html = $this->load->view('ajax/exportRodAjax', $data, true);
            $mpdf->WriteHTML($html);
            $filename = 'MoM_From_' . $startDate . '_to_' . $endDate;
            $mpdf->Output($filename . '.pdf', 'D');
        } else {
            redirect('dashboard/viewrod');
        }
    }


    public function dms()
	{
		$this->load->view('dms/index');
	}
	public function view_all_videos()
	{
		$this->load->view('dms/videos');
	}
	public function view_all_documents()
	{
		$this->load->view('dms/documents');
	}
	public function view_all_images()
	{
		$this->load->view('dms/images');
	}
	public function view_all_surveys()
	{
		$this->load->view('dms/surveys');
	}
	public function view_all_gallery()
	{
		$data['activities_images'] = $this->CommonMdl->viewAllImages();
		$this->load->view('view_all_gallery', $data);
	}
	public function view_all_video()
	{
		$data['activities_videos'] = $this->CommonMdl->viewAllVideos();
		$this->load->view('view_all_video', $data);
	}

	public function iec(){
		$this->load->view('dms/iec');
	}
//export rod end here

}
 //Meeting function end here