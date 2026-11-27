<?php

use Mpdf\Tag\Em;

defined('BASEPATH') or exit('No direct script access allowed');

class ProjectReview extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }
        isUserLoggedIn();
        $this->load->model('CustomMdl');
    }

    // Add Allotment Form
    public function index()
    {
        $whereCondi = '';
        $userId = $this->session->userdata('cv_user_id');
        $user_agency_Id = $this->session->userdata('cv_agency_id');
        $data['departentList'] = $this->CommonMdl->rawQueryObj("SELECT a.agency_id, a.agency_name	FROM tbl_agency a
                                    WHERE a.agency_status = 1 AND a.agency_role_id = 4
                                    AND (	a.agency_id IN (SELECT project_department_id FROM tbl_project)
                                            OR 
                                            a.agency_id IN (SELECT executing_agency_id FROM tbl_project)
                                        )
                                    ORDER BY a.agency_name ASC
                                ");
        $data['district_list'] = $this->CommonMdl->getProjectDistrictList();

        $data['project_list'] = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));


        $this->load->view('project-review/index', $data);
    }


    public function indexListLoadAjax()
    {

        $whereCondi = '';
        $userId = $this->session->userdata('cv_user_id');
        $user_agency_Id = $this->session->userdata('cv_agency_id');
        // $department_id  = $this->input->post('department_id');
        // $project_districts_id  = $this->input->post('project_districts_id');

        $mantri_approval = ($this->input->post('mantri_approval') != '0') ? $this->input->post('mantri_approval') : '';
        $committee_approval = ($this->input->post('committee_approval') != '0') ? $this->input->post('committee_approval') : '';
        $divisional_approval = ($this->input->post('divisional_approval') != '0') ? $this->input->post('divisional_approval') : '';
        $department_id = ($this->input->post('department_id') != '0') ? $this->input->post('department_id') : '';
        $project_districts_id = ($this->input->post('project_districts_id') != '0') ? $this->input->post('project_districts_id') : '';

        $sfc_efc_psc_type = ($this->input->post('sfc_efc_psc_type') != '') ? $this->input->post('sfc_efc_psc_type') : '';
        $sfc_efc_psc_approvals = ($this->input->post('sfc_efc_psc_approvals') != 0) ? $this->input->post('sfc_efc_psc_approvals') : '';
        $is_critical_project = ($this->input->post('is_critical_project') != 0) ? $this->input->post('is_critical_project') : '';

        $project_ids = $this->input->post('project_id');

        if (!empty($project_ids) && is_array($project_ids)) {
            // sirf numeric values allow karo (security)
            $project_ids = array_map('intval', $project_ids);
        }

        $switchValue = $this->input->post('switchValue');




        $whereCondi = ' AND tbl_project.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . '  AND allowed_status = 1) ';

        if (!empty($department_id)) {
            $whereCondi .= " AND (tbl_project.project_department_id = $department_id OR tbl_project.executing_agency_id  = $department_id)";
        }

        if (isset($project_districts_id) && $project_districts_id != '') {
            $whereCondi .= " AND tbl_project.project_districts_id = '$project_districts_id'";
        }

        if (isset($mantri_approval) && $mantri_approval != '') {
            $whereCondi .= " AND tbl_project.mantri_approval = '$mantri_approval'";
        }

        if (isset($committee_approval) && $committee_approval != '') {
            $whereCondi .= " AND tbl_project.committee_approval = '$committee_approval'";
        }

        if (isset($divisional_approval) && $divisional_approval != '') {
            $whereCondi .= " AND tbl_project.division_committee_approval = '$divisional_approval'";
        }


        /*  Project ID Filter */
        if (!empty($project_ids) && is_array($project_ids)) {
            $project_ids = array_map('intval', $project_ids);
            $whereCondi .= " AND tbl_project.project_id IN (" . implode(',', $project_ids) . ")";
        }

        if ($switchValue != '' && $switchValue == 223) {
            $whereCondi .= " AND FIND_IN_SET(223, tbl_project.budget_type) ";
        }

        if ($switchValue != '' && $switchValue == 0) {
            $whereCondi .= " AND NOT FIND_IN_SET(223, tbl_project.budget_type) ";
        }

        if ($sfc_efc_psc_type != '') {
            $whereCondi .= " AND tbl_project.sfc_efc_psc_type = '$sfc_efc_psc_type'";
        }
        if ($sfc_efc_psc_approvals != '') {
            $whereCondi .= " AND tbl_project.sfc_efc_psc_approvals = $sfc_efc_psc_approvals";
        }
        if ($is_critical_project != '') {
            $whereCondi .= " AND tbl_project.is_critical_project = $is_critical_project";
        }

        $whereCondi .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0";


       // $sql = "SELECT  `tbl_project`.* FROM  `tbl_project` WHERE 1 $whereCondi ORDER BY  `tbl_project`.`project_title` ASC";
        $sql = "SELECT  `tbl_project`.* FROM  `tbl_project` WHERE 1 $whereCondi ORDER BY (IFNULL(`tbl_project`.`is_critical_project`, 0) = 1) DESC, `tbl_project`.`project_title` ASC";

        $dataList = $this->CommonMdl->rawQueryObj($sql);

        $dataList = $this->CommonMdl->rawQueryObj($sql);
        if (!empty($dataList)) {
            foreach ($dataList as $key => $porject) {
                $dataList[$key]->is_plan_ready = isProjectPlanReady($porject->project_id);

                $progressDetails = getProjectProgressDetails($porject->project_id);
                if (!empty($progressDetails)) {
                    $dataList[$key]->lastProgressUpdated = $progressDetails->updated_on;
                } else {
                    $dataList[$key]->lastProgressUpdated = '';
                }
                $planVerificationStatus = getProjectPlanApprovalDetails($porject->project_id);
                if (!empty($planVerificationStatus)) {
                    $dataList[$key]->is_plan_verified = $planVerificationStatus->project_plan_status;
                    $dataList[$key]->plan_verified_date = $planVerificationStatus->verified_on;
                } else {
                    $dataList[$key]->is_plan_verified = '';
                    $dataList[$key]->plan_verified_date = '';
                }

                $taskAndActivityCount = getProjectTaskAndActivityCount($porject->project_id);

                $dataList[$key]->totalTask = $taskAndActivityCount['totalTask'];
                $dataList[$key]->totalActivity = $taskAndActivityCount['totalActivity'];
            }
        }

        $data['dataList'] = $dataList;
        $this->load->view('project-review/indexListLoadAjax', $data);
    }



    public function ProjectDetailsAjax()
    {

        $dataArrayForReview = array();
        $whereCondi = '';
        $userId = $this->session->userdata('cv_user_id');
        $user_agency_Id = $this->session->userdata('cv_agency_id');
        $ProjectId  = $this->input->post('project_id');
        $department_id = $this->input->post('department_id') ?? [];
        $is_critical = $this->input->post('is_critical');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $project_category_id = $this->input->post('project_category_id');


        if ($start_date != '') {
            $start_date = date('Y-m-d', strtotime($start_date));
        }
        if ($end_date != '') {
            $end_date = date('Y-m-d', strtotime($end_date));
        }



        $data = $this->getProjectDashboardData($department_id, $ProjectId, $is_critical, $start_date, $end_date, $project_category_id);
        $project = $this->CommonMdl->getRow('tbl_project', '*', ['project_type' => 'cv', 'project_id' => $ProjectId]);

        $project->agreement_start_date =  $project->project_start_date;
        $project->agreement_completion_date =    $project->project_completion_date;


        $dataProjectDetails = $this->getMonitoringListingTable($ProjectId);
        $data['ProjectDetails'] = $dataProjectDetails['projects'];
        $data['tenderCallArr'] = $dataProjectDetails['tenderCallArr'];
        $data['progressArr'] = $dataProjectDetails['progressArr'];
        $projectGeoLocationData = $this->CommonMdl->getRow('tbl_project', '*', ['project_type' => 'cv', 'project_id' => $ProjectId]);
        if (!empty($projectGeoLocationData)) {
            $projectGeoLocationData->kmlLocationData = $this->CommonMdl->getResult('tbl_project_location_mapping', '*', ['location_file_type' => 'KML', 'project_id' => $ProjectId]);
        } else {
            $projectGeoLocationData->kmlLocationData = [];
        }

        $data['projectGeoLocationData'] = json_encode($projectGeoLocationData);

        $conArray = array('department_id' => array($projectGeoLocationData->project_department_id));
        $getProgressDetails = projectPhysicalProgressNew($ProjectId, $conArray);


        if (!empty($getProgressDetails)) {
            $expectedEndDateValue = $getProgressDetails[0]['expectedEndDateValue'];
        } else {
            $expectedEndDateValue = '';
        }

        $data['currentProjectData'] =  $getProgressDetails;

        if (!empty($getProgressDetails)) {
            $project->project_start_date = $getProgressDetails[0]['project_start_date'];
            $project->project_completion_date = $getProgressDetails[0]['project_completion_date'];
        } else {
            $project->project_start_date = '';
            $project->project_completion_date = '';
        }


        $data['proDetails'] = $project;

        $actualProgress   = isset($getProgressDetails[0]['actualProgress']) ? $getProgressDetails[0]['actualProgress'] : 0.00;
        $expectedProgress = isset($getProgressDetails[0]['requiredPercentage']) ? $getProgressDetails[0]['requiredPercentage'] : 0.00;

        $actualEndDate = !empty($getProgressDetails[0]['end']) ? date('Y-m-d', $getProgressDetails[0]['end'] / 1000)  : '';

        $calculateEndDateWithDelay = !empty($getProgressDetails[0]['expectedEndDateValue'])
            ? date('Y-m-d', strtotime($getProgressDetails[0]['expectedEndDateValue']))
            :  $actualEndDate;

        $NumberOfDayDelay = getDaysBetween2Dates($actualEndDate, $calculateEndDateWithDelay);

        $data['actualProgressText'] =  $actualProgress;
        $data['expectedProgressText'] =  $expectedProgress;


        $progressData = $this->CommonMdl->getResult('tbl_project_progress', '*', array('project_id' => $ProjectId), array('col_name' => 'progress_date', 'order' => 'asc'));

        // print_data($progressData);

        if (!empty($progressData)) {

            // Pehla aur last record nikal lo
            $first = clone $progressData[0];
            $last  = clone end($progressData);
            // ---- Start Row ----
            $startRow               = new stdClass();
            $startRow->id           = 0;
            $startRow->project_id   = $first->project_id;
            $startRow->actual_progress   = 0.00;
            $startRow->expected_progress = 0.00;
            $startRow->progress_date     = $projectGeoLocationData->project_start_date;
            $startRow->created_on        = date('Y-m-d H:i:s');

            // ---- End -2 Row (second last row) ----
            $secondLastRow               = new stdClass();
            $secondLastRow->id           = 0;
            $secondLastRow->project_id   = $last->project_id;
            $secondLastRow->actual_progress   = $actualProgress; // Actual
            $secondLastRow->expected_progress = $expectedProgress; // requiredPercentage
            $secondLastRow->progress_date     = date('Y-m-d');
            $secondLastRow->created_on        = date('Y-m-d H:i:s');

            // ---- End -1 Row ----
            $thirdLastRow = new stdClass();
            $thirdLastRow->id = 0;
            $thirdLastRow->project_id = $last->project_id;
            $thirdLastRow->actual_progress = '100';
            $thirdLastRow->expected_progress = ''; // maybe keep it empty
            $thirdLastRow->progress_date = $calculateEndDateWithDelay;
            $thirdLastRow->created_on = date(format: 'Y-m-d H:i:s');

            // ---- End Row ----
            $endRow            = new stdClass();
            $endRow->id        = 0;
            $endRow->project_id = $last->project_id;
            $endRow->actual_progress   = '';
            $endRow->expected_progress = 100.00;
            $endRow->progress_date     = $actualEndDate;
            $endRow->created_on        = date('Y-m-d H:i:s');

            // Final array banao (start + original + secondLast + end)
            array_unshift($progressData, $startRow);          // Starting row
            array_splice($progressData, count($progressData), 0, [$secondLastRow, $thirdLastRow]); // second last insert
            $progressData[] = $endRow;
        }


        // Step 1: Group by progress_date with max values
        $mergedData = [];
        foreach ($progressData as $row) {
            $date = $row->progress_date;
            // Skip if date is empty (optional)
            if (empty($date)) continue;

            if (!isset($mergedData[$date])) {
                // First time entry
                $mergedData[$date] = clone $row;
            } else {
                // Max of actual_progress
                $mergedData[$date]->actual_progress = max(
                    floatval($mergedData[$date]->actual_progress),
                    floatval($row->actual_progress)
                );
                // Max of expected_progress
                $mergedData[$date]->expected_progress = max(
                    floatval($mergedData[$date]->expected_progress),
                    floatval($row->expected_progress)
                );
                // Keep latest created_on if needed
                $mergedData[$date]->created_on = max(
                    $mergedData[$date]->created_on,
                    $row->created_on
                );
            }
        }
        // Step 2: Convert to indexed array
        $finalData = array_values($mergedData);
        // print_data($finalData);
        // Step 3: Sort by progress_date ascending
        usort($finalData, function ($a, $b) {
            return strtotime($a->progress_date) <=> strtotime($b->progress_date);
        });
        $data['progressData'] = $finalData;
        //print_data($data['progressData']);
        $data['NumberOfDayDelay'] = $NumberOfDayDelay;
        $data['combined_media'] = get_project_combined_media($ProjectId);


        $totalTaskArr = $this->CommonMdl->getResultTask('tbl_project_task', '*', ["project_task_parent_id" => 0, "project_id" => $ProjectId, "task_delete_status" => "no"]);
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
                array_push($delayedTaskArr, (array) $task);
            } else if ($task->progress == 100) {
                $task->currentTaskStatus = "completed";
                $task->color = getStatusColor("completed");
                array_push($completedTaskArr, (array) $task);
            } else if ($task->progress < 100 && (strtotime($task->task_end_date) < strtotime($current_date)) && $diffrenceInProgress > 0) {
                $task->currentTaskStatus = "delayed";
                $task->color = getStatusColor("delayed");
                //array_push($data['delayedTaskArr'], (array)$task);
                array_push($delayedTaskArr, (array) $task);
            } else if ($task->progress == 0 && (strtotime($task->task_start_date) > strtotime($current_date))) {
                $task->currentTaskStatus = "notstart";
                $task->color = getStatusColor("notstart");
                array_push($not_startedTaskArr, (array) $task);
            } else if ($task->progress < 100 && (strtotime($task->task_end_date) >= strtotime($current_date))) {
                $task->currentTaskStatus = "ontime";
                $task->color = getStatusColor("ontime");
                if ($dataS['isCriticalDelay']) {
                    $task->currentTaskStatus = "delayed";
                    $task->color = getStatusColor("delayed");
                    array_push($delayedTaskArrCritical, (array) $task);
                } else {
                    array_push($on_timeTaskArr, (array) $task);
                }
            }
        }

        $totalTask = count($totalTaskArr);
        $not_startedTask = count($not_startedTaskArr);
        $on_timeTask = count($on_timeTaskArr);
        $completedTask = count($completedTaskArr);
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
            'value' => $total,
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
            'value' => $total,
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
            'value' => $total,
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
            'value' => $total,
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
            'value' => $total,
            'total1' => $totalTask,
            'y' => $percentage_Completed,
            'url' => $baseUrl . 'delayed',
            'total_records' => "<b>Total Critical : " . $total . "</b>",
            'total_records_current' => $total,
            'color' => "#de703c"
        );
        array_push($graphData, $delayed);

        $data['totalTask'] = $totalTask;
        $data['graphRecords'] = $graphData;

        // $activity_limit = 20;
        // $data['activity_image_slider'] = $this->DashboardActivityImageSlider($project_id, $activity_limit);

        // $condArr['project_ids'] = array($project_id);
        // $data['activity_video_slider'] = $this->DashboardActivityVideoSlider($condArr);

        // $data['last_modified_activity_count'] = count($this->CommonMdl->getLastUpdateImgtwoactivity($project_id, $activity_limit));



        $data['LAST24'] = [];
        $data['LAST7'] = [];
        $data['LAST15'] = [];
        $data['LAST30'] = [];
        $data['LAST30PLUS'] = [];
        $data['total_activites'] = $this->CommonMdl->getResult('tbl_project_task_activity', '*', ['activity_delete_status' => 'no', 'project_id' => $ProjectId]);
        foreach ($data['total_activites'] as $key => $activity) {
            $current_date = date('Y-m-d');
            $lastModifiedInDays = lastModifiedInDay($activity->updated_on, $current_date);
            $activity->lastModifiedInDays = $lastModifiedInDays;
            if ($lastModifiedInDays <= 1) {
                $activity->currentTaskStatus = "LAST24";
                $activity->color = getStatusColorModified("completed");
                array_push($data['LAST24'], (array) $activity);
            } else if ($lastModifiedInDays > 1 && $lastModifiedInDays <= 7) {
                $activity->currentTaskStatus = "LAST7";
                $activity->color = getStatusColorModified("LAST7");
                array_push($data['LAST7'], (array) $activity);
            } else if ($lastModifiedInDays > 7 && $lastModifiedInDays <= 15) {
                $activity->currentTaskStatus = "LAST15";
                $activity->color = getStatusColorModified("LAST15");
                array_push($data['LAST15'], (array) $activity);
            } else if ($lastModifiedInDays > 15 && $lastModifiedInDays <= 30) {
                $activity->currentTaskStatus = "LAST30";
                $activity->color = getStatusColorModified("LAST30");
                array_push($data['LAST30'], (array) $activity);
            } else if ($lastModifiedInDays > 30) {
                $activity->currentTaskStatus = "LAST30PLUS";
                $activity->color = getStatusColorModified("LAST30PLUS");
                array_push($data['LAST30PLUS'], (array) $activity);
            }
        }

        $data['lastModifiedInDays'] = array();
        $percentagePro = ['name' => "In Last 24 Hours", 'y' => count($data['LAST24']), 'color' => getStatusColorModified("LAST24"), 'url' => base_url("dashboard/projectwisetaskmodified/" . encrypt('LAST24'))];
        array_push($data['lastModifiedInDays'], $percentagePro);
        $percentagePro = ['name' => "In Last 2 to 7 Days", 'y' => count($data['LAST7']), 'color' => getStatusColorModified("LAST7"), 'url' => base_url("dashboard/projectwisetaskmodified/" . encrypt('LAST7'))];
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
                array_push($data['1_5D'], (array) $task);
            } else if ($task->taskDelayedBy > 5 && $task->taskDelayedBy <= 10 && $diffrenceInProgress > 0) {
                $task->currentTaskStatus = "6_10D";
                $task->color = getStatusColorDelayed("6_10D");
                array_push($data['6_10D'], (array) $task);
            } else if ($task->taskDelayedBy > 10 && $task->taskDelayedBy <= 20 && $diffrenceInProgress > 0) {
                $task->currentTaskStatus = "11_20D";
                $task->color = getStatusColorDelayed("11_20D");
                array_push($data['11_20D'], (array) $task);
            } else if ($task->taskDelayedBy > 20 && $task->taskDelayedBy <= 30 && $diffrenceInProgress > 0) {
                $task->currentTaskStatus = "21_30D";
                $task->color = getStatusColorDelayed("21_30D");
                array_push($data['21_30D'], (array) $task);
            } else if ($task->taskDelayedBy > 30 && $diffrenceInProgress > 0) {
                $task->currentTaskStatus = "30_PLUSD";
                $task->color = getStatusColorDelayed("30_PLUSD");
                array_push($data['30_PLUSD'], (array) $task);
            }
        }

        $data['delayedPro'] = array();
        $delayedPro = ['name' => "By 1 to 5 Days", 'y' => count($data['1_5D']), 'color' => getStatusColorDelayed("1_5D"), 'url' => base_url("dashboard/projectwisetaskdelayedtimeline/" . encrypt('1_5D'))];
        array_push($data['delayedPro'], $delayedPro);
        $delayedPro = ['name' => "By 6 to 10 Days", 'y' => count($data['6_10D']), 'color' => getStatusColorDelayed("6_10D"), 'url' => base_url("dashboard/projectwisetaskdelayedtimeline/" . encrypt('6_10D'))];
        array_push($data['delayedPro'], $delayedPro);
        $delayedPro = ['name' => "By 11 to 20 Days", 'y' => count($data['11_20D']), 'color' => getStatusColorDelayed("11_20D"), 'url' => base_url("dashboard/projectwisetaskdelayedtimeline/" . encrypt('11_20D'))];
        array_push($data['delayedPro'], $delayedPro);
        $delayedPro = ['name' => "By 21 to 30 Days", 'y' => count($data['21_30D']), 'color' => getStatusColorDelayed("21_30D"), 'url' => base_url("dashboard/projectwisetaskdelayedtimeline/" . encrypt('21_30D'))];
        array_push($data['delayedPro'], $delayedPro);
        $delayedPro = ['name' => "More than 30 Days", 'y' => count($data['30_PLUSD']), 'color' => getStatusColorDelayed("30_PLUSD"), 'url' => base_url("dashboard/projectwisetaskdelayedtimeline/" . encrypt('30_PLUSD'))];
        array_push($data['delayedPro'], $delayedPro);
        $data['total_delayedPro'] = (count($data['1_5D']) + count($data['6_10D']) + count($data['11_20D']) + count($data['21_30D']) + count($data['30_PLUSD']));

        $activityStatusData = array(
            'schedule_started' => $this->ScheduledStartedActivityStatusChartData($ProjectId),
            'schedule_completed' => $this->ScheduledCompltedActivityStatusChartData($ProjectId),
        );

        $data['activityStatusData'] = $activityStatusData;
        $delayed = [];
        $onTime = [];
        if ($ProjectId == '') {
            $sql = "SELECT * FROM tbl_project_task_activity WHERE activity_delete_status='no'";
        } else {
            $sql = "SELECT * FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_id ='" . $ProjectId . "'";
        }
        $records = $this->CustomMdl->rawQuery($sql);
        $onTime25 = [];
        $onTime50 = [];
        $onTime75 = [];
        $onTime100 = [];

        $delayed25 = [];
        $delayed50 = [];
        $delayed75 = [];
        $delayed100 = [];
        foreach ($records as $activity) {
            $snapshot = json_decode(activitySnapshot((object) $activity));
            if ($snapshot->status == 'ontime') {
                $onTime[] = $snapshot->project_task_activity_id;
                if ($snapshot->activity_progress <= 25) {
                    $onTime25[] = $snapshot->project_task_activity_id;
                } elseif ($snapshot->activity_progress <= 50 && $snapshot->activity_progress > 25) {
                    $onTime50[] = $snapshot->project_task_activity_id;
                } elseif ($snapshot->activity_progress <= 75 && $snapshot->activity_progress > 50) {
                    $onTime75[] = $snapshot->project_task_activity_id;
                } elseif ($snapshot->activity_progress <= 100 && $snapshot->activity_progress > 75) {
                    $onTime100[] = $snapshot->project_task_activity_id;
                }
            }
            if ($snapshot->status == 'delayed') {
                $delayed[] = $snapshot->project_task_activity_id;
                if ($snapshot->activity_progress <= 25) {
                    $delayed25[] = $snapshot->project_task_activity_id;
                } elseif ($snapshot->activity_progress <= 50 && $snapshot->activity_progress > 25) {
                    $delayed50[] = $snapshot->project_task_activity_id;
                } elseif ($snapshot->activity_progress <= 75 && $snapshot->activity_progress > 50) {
                    $delayed75[] = $snapshot->project_task_activity_id;
                } elseif ($snapshot->activity_progress <= 100 && $snapshot->activity_progress > 75) {
                    $delayed100[] = $snapshot->project_task_activity_id;
                }
            }
        }

        $chartData = [
            [1, 0, count($delayed25)],
            [1, 1, count($delayed50)],
            [1, 2, count($delayed75)],
            [1, 3, count($delayed100)],
            [2, 0, count($onTime25)],
            [2, 1, count($onTime50)],
            [2, 2, count($onTime75)],
            [2, 3, count($onTime100)]
        ];
        $data['chartData'] = $chartData;

        $data['remarksList'] = $this->CommonMdl->getResult('tbl_project_remark', '*', array('fk_project_id' => $ProjectId), array('col_name' => 'id', 'order' => 'desc'));
        $data['project_feature'] = $this->CommonMdl->getResult('tbl_project_features', '*', array('project_id' => $ProjectId, 'is_deleted' => 1));

        $data['manpower_machinery'] = $this->CommonMdl->getResult('tbl_project_manpower_machinery', '*', array('project_id' => $ProjectId), array('col_name' => 'manpower_machinery_date', 'order' => 'desc'));

        $sql = "SELECT tbl_project_kpis.*,tbl_user.user_full_name FROM tbl_project_kpis 
                JOIN tbl_user on tbl_user.user_id=tbl_project_kpis.created_by
                WHERE tbl_project_kpis.kpi_name!='' AND tbl_project_kpis.project_id=$ProjectId ORDER BY tbl_project_kpis.id ASC ";
        $data['projectKpi'] = $this->CommonMdl->rawQuery($sql);



        $sqlUserProject = "SELECT tbl_project_noc.*,tbl_noc_type.noc_type_name,tbl_project.project_title as project_name ,
                           t_agency_1.agency_name  as department_name, t_agency_2.agency_name  as executing_agency_name ,
                           t_agency_3.agency_name as dependency_department
                          FROM tbl_project_noc 
                          JOIN tbl_project on tbl_project.project_id = tbl_project_noc.project_id
                          INNER JOIN tbl_agency as t_agency_1 ON tbl_project.project_department_id = t_agency_1.agency_id 
                          INNER JOIN tbl_agency as t_agency_2 ON tbl_project.executing_agency_id = t_agency_2.agency_id 
                          LEFT JOIN tbl_agency as t_agency_3 on t_agency_3.agency_id=tbl_project_noc.dependency_department_id 
				          LEFT JOIN tbl_noc_type on tbl_noc_type.id=tbl_project_noc.noc_type 
						  WHERE  tbl_project_noc.project_id=$ProjectId";

        //echo $sqlUserProject;
        $data['NocDependencylistData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
        $customQry = "SELECT tbl_agency.agency_name FROM tbl_project_agency
                    LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_project_agency.agency_id
                    WHERE tbl_project_agency.project_id=$ProjectId";
        $projectDonorAgency = $this->CommonMdl->rawQueryObj($customQry);
        $data['stackeholder'] = $projectDonorAgency;

        $sql = "SELECT tbl_project_contact_user.*,tbl_user.user_full_name FROM tbl_project_contact_user 
						JOIN tbl_user on tbl_user.user_id=tbl_project_contact_user.created_by
						WHERE  tbl_project_contact_user.project_id=$ProjectId ORDER BY tbl_project_contact_user.id DESC";
        $data['UserContactList'] = $this->CommonMdl->rawQuery($sql);

        $data1['projectPhysicalProgressFilterData'] = projectSnapshot($project);
        $data1['projects'] = $this->dependentTasks();
        $data['projectPhysicalProgressFilter'] =  $this->load->view('ajax/AccordianAjax', $data1, true);

        $data['projectprofilePhoto'] = $this->CommonMdl->getResult('tbl_project_profile_photos', '*', ['project_id' => $ProjectId]);



        $sqlUserProject = "SELECT tbl_scn.*,tbl_scn_categories.scn_category,tbl_project.project_title,tbl_user.user_full_name as scn_created_officer_name,
                            tbl_user.agency_id as scn_created_officer_agency,tbl_user.user_designation as scn_created_officer_designation,
                            CONCAT(inspection_user.user_full_name, ' - ', inspection_user.user_designation) AS inspection_user_details,
                            CONCAT(scn_response_user.user_full_name, ' - ', scn_response_user.user_designation) AS scn_response_user_details

                          FROM tbl_scn 
                          JOIN tbl_project on tbl_project.project_id = tbl_scn.project_id
                          JOIN tbl_user on tbl_user.user_id = tbl_scn.scn_created_by
                          JOIN tbl_scn_categories on tbl_scn_categories.id = tbl_scn.scn_category_id
                          LEFT JOIN tbl_user AS inspection_user ON inspection_user.user_id = tbl_scn.user_id
                          LEFT JOIN tbl_user AS scn_response_user ON scn_response_user.user_id = tbl_scn.scn_response_updated_by
            			   WHERE  tbl_scn.project_id = $ProjectId
						  ORDER BY tbl_scn.id DESC";
        $showCauseNotice = $this->CommonMdl->rawQueryObj($sqlUserProject);

        $scn_release_count = 0;
        $scn_response_count = 0;
        $scn_close_status_count = 0;

        if (!empty($showCauseNotice)) {
            foreach ($showCauseNotice as $showCauseNoticeData) {

                if ($showCauseNoticeData->scn_status == 1) {
                    $scn_release_count++;   // Release count
                }

                if ($showCauseNoticeData->scn_close_status == 1) {
                    $scn_close_status_count++;   // Release count
                }

                if ($showCauseNoticeData->scn_response_status == '' or $showCauseNoticeData->scn_response_status == '') {
                    $scn_response_count++;  // Response count
                }
            }
        }

        // अब इन counts को view में भेज दो
        $data['scn_release_count'] = $scn_release_count;
        $data['scn_response_count'] = $scn_response_count;
        $data['scn_close_status_count'] = $scn_close_status_count;
        $data['showCauseNotice'] =  $showCauseNotice;

        $data['inspectionSummaryData'] = getProjectATRSummaryData($ProjectId);
        $data['projectFundSummaryData'] = getProjectFundSummary($ProjectId);


        $sql = "SELECT pa.project_id,pa.start_date,pa.end_date,pa.inspection_summary_id,tbl_project.project_title,  
                    tbl_project.project_department_id,
                    tbl_project.executing_agency_id,
                    pir.id as inspection_report_id,
                    MAX(pir.action_taken_summary_id) as action_taken_summary_id,
                    pir.inspection_date,
                    pir.report_file,
                    pir.inspection_remark,
                    pir.inspection_status,
                    pir.action_taken_status,
                    pir.action_taken_date,
                    pir.action_taken_approved_remark,
                    pir.action_taken_approved_date,
                    pir.action_taken_approved_status,
                    pir.action_taken_approved_user_id,
                    ias.inspection_review_remark,

                    au.user_full_name AS action_taken_officer_name,
                    au.agency_id AS action_taken_officer_agency,
                    au.user_designation AS action_taken_officer_designation,

                    aua.user_full_name AS action_taken_approved_officer_name,
                    aua.agency_id AS action_taken_approved_officer_agency,
                    aua.user_designation AS action_taken_approved_officer_designation,
                     CONCAT(
                                DATE_FORMAT(pa.start_date, '%d-%m-%Y'),
                                ' to ',
                                DATE_FORMAT(pa.end_date, '%d-%m-%Y')
                            ) AS alloted_date,

                        GROUP_CONCAT(
                            DISTINCT CONCAT(
                                tbl_user.user_full_name, ' (',
                                IFNULL(tbl_user.user_designation, 'N/A'),
                                ') (',
                                IFNULL(agency_inspection.agency_name, 'N/A'),
                                ')'
                            ) SEPARATOR ' | '
                        ) AS inspection_officer_details

                FROM tbl_project_inspection_allotments pa
                JOIN tbl_project tbl_project ON tbl_project.project_id = pa.project_id
                LEFT JOIN tbl_inspection_action_taken_summery ias ON ias.project_id = pa.project_id 
                LEFT JOIN tbl_project_inspection_reports pir ON pir.inspection_allotments_id = pa.id 
                JOIN tbl_user on tbl_user.user_id = pa.officer_id
                LEFT JOIN tbl_user au   ON au.user_id = ias.created_by
                LEFT JOIN tbl_user aua   ON aua.user_id = pir.action_taken_approved_user_id
                LEFT JOIN tbl_agency AS agency_inspection  ON agency_inspection.agency_id = tbl_user.agency_id
                WHERE pa.is_deleted = 0 AND pa.start_date < CURDATE() AND pa.project_id = $ProjectId
                GROUP BY pa.project_id, pa.start_date, pa.end_date
            ";

        $query = $this->db->query($sql);

        // Get result
        $result = $query->result();

        $data['InspectionAllotmentactionTaken'] = $result;

        $reviewData['reviewData'] = getTasksHierarchy($ProjectId, 0, 1, 0, 0);
        $reviewData['importantData'] = getTasksHierarchy($ProjectId, 0, 0, 1);

        //    print_data($reviewData['importantData']);

        if (!empty($reviewData['reviewData']) || !empty($reviewData['importantData'])) {
            $data['reviewHtml'] = $this->load->view('project-review/reviewHtml', $reviewData, true);
        } else {
            $data['reviewHtml'] = '<ul class="photo-status-list delays-photo-list mt-3 mb-3">
                            <li class="status-item more7 blink">
                                <span>No Task/Activity Marked for Review.</span>   
                            </li>
                        </ul>';
        }


        $whereCondi .= " AND";



        $sqlUserProject = "SELECT tbl_agency_officer_inspection.*,tbl_inspection_type.label as inspection_type_name,tbl_project.project_title
                          FROM tbl_agency_officer_inspection 
                          JOIN tbl_project on tbl_project.project_id = tbl_agency_officer_inspection.project_id
                          JOIN tbl_inspection_type on tbl_inspection_type.id = tbl_agency_officer_inspection.inspection_type
            			   WHERE   tbl_agency_officer_inspection.is_deleted = 0 and tbl_agency_officer_inspection.project_id = $ProjectId
						  ORDER BY tbl_agency_officer_inspection.id DESC";
        $data['listData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
        $data['pmuOfficerInspectionEdit'] = 'No';
        $data['pmuOfficerInspection'] =  $this->load->view('agency-officers-inspection/agency-officers-inspection-list', $data, true);






        $demandQuery = "SELECT pfdp.*,fd.demand_letter_no,fd.letter_date,fd.letter_upload,fd.processing_letter_ref_no,fd.processed_amt,
                            fd.processing_letter_upload,fd.processed_at
                             FROM tbl_project_wise_fund_demand_process pfdp
                             JOIN tbl_fund_demand fd   ON fd.id = pfdp.fund_demand_id AND fd.is_deleted = 0
                                WHERE pfdp.project_id = $ProjectId AND pfdp.is_deleted = 0 ";

        $demandProcessData = $this->CommonMdl->rawQueryObj($demandQuery);
        $data['demandProcessData'] = $demandProcessData;




        $data['expectedEndDateValue'] = $expectedEndDateValue;
        //  $this->output->enable_profiler(TRUE);
        $this->load->view('project-review/project-pip', $data);
    }

    public function TaskActivityUnitTarget()
    {

        $ProjectId = $this->input->post('project_id');
        $reviewData['reviewData'] = getTasksHierarchy($ProjectId, 0, 1, 0, 0);
        $reviewData['importantData'] = getTasksHierarchy($ProjectId, 0, 0, 1);

        echo $Html = $this->load->view('project-review/task-unit-target', $reviewData, true);
    }
    public function getMonitoringListingTable($ProjectId)
    {
        $project_id  = $ProjectId;

        $progressArr = [];
        $tenderCallArr = [];

        $whereCondi = "";
        $userId = $this->session->userdata('cv_user_id');


        if ($project_id > 0) {
            $whereCondi .= " AND tbl_project.project_id='$project_id'";
        }


        $whereCondi .= " AND tbl_project.is_deleted = 0";



        $sql = "SELECT tbl_project.* ,tbl_la_unit.name as 	la_area_unit_name,
				CASE 	WHEN COUNT(t.project_task_id) > 0 THEN 'Yes'	ELSE 'No' END AS is_projectPlan,
                COUNT(DISTINCT t.project_task_id) AS total_tasks,
                COUNT(DISTINCT a.project_task_activity_id) AS total_activities,

						r.is_critical_yes_remark       AS is_critical_yes_remark,
						r.is_critical_no_remark        AS is_critical_no_remark,
						r.committee_completed_remark   AS committee_completed_remark,
						r.committee_pending_remark     AS committee_pending_remark,
						r.committee_not_required_remark AS committee_not_required_remark,
						r.mantri_completed_remark      AS mantri_completed_remark,
						r.mantri_pending_remark        AS mantri_pending_remark,
						r.mantri_not_required_remark   AS mantri_not_required_remark,
						r.sfc_completed_remark         AS sfc_completed_remark,
						r.sfc_pending_remark           AS sfc_pending_remark,
						r.sfc_not_required_remark      AS sfc_not_required_remark,
						r.dpr_under_preparation_remark AS dpr_under_preparation_remark,
						r.dpr_prepared_remark          AS dpr_prepared_remark,
						r.dpr_tender_with_dpr_remark   AS dpr_tender_with_dpr_remark,
						r.dpr_not_required_remark      AS dpr_not_required_remark,
						r.technical_sanction_completed_remark AS technical_sanction_completed_remark,
						r.technical_sanction_pending_remark   AS technical_sanction_pending_remark,
						r.technical_sanction_not_required_remark AS technical_sanction_not_required_remark,
						r.administrative_sanction_completed_remark AS administrative_sanction_completed_remark,
						r.administrative_sanction_pending_remark   AS administrative_sanction_pending_remark,
						r.administrative_sanction_not_required_remark AS administrative_sanction_not_required_remark,
						r.vender_onboard_yes_remark    AS vender_onboard_yes_remark,
						r.vender_onboard_no_remark     AS vender_onboard_no_remark,
						r.loi_issued_yes_remark        AS loi_issued_yes_remark,
						r.loi_issued_no_remark         AS loi_issued_no_remark,
						r.agreement_signed_yes_remark  AS agreement_signed_yes_remark,
						r.agreement_signed_no_remark   AS agreement_signed_no_remark,
						r.work_order_issued_yes_remark AS work_order_issued_yes_remark,
						r.work_order_issued_no_remark  AS work_order_issued_no_remark,
						r.implementation_start_yes_remark AS implementation_start_yes_remark,
						r.implementation_start_no_remark  AS implementation_start_no_remark
				FROM tbl_project
				LEFT JOIN tbl_project_task t ON t.project_id = tbl_project.project_id AND t.task_delete_status = 'no'

				LEFT JOIN tbl_project_task_activity a 
				ON a.project_id = tbl_project.project_id AND a.activity_delete_status = 'no'

				LEFT JOIN tbl_project_input_wise_remark r  ON r.project_id = tbl_project.project_id
				LEFT JOIN tbl_la_unit   ON tbl_la_unit.id = tbl_project.la_area_unit
				WHERE 1 $whereCondi
				GROUP BY tbl_project.project_id
				ORDER BY tbl_project.project_title ASC
				LIMIT 1";

        $data["projects"] = $this->CommonMdl->rawQueryObj($sql);

        if (!empty($data["projects"])) {
            foreach ($data["projects"] as $proVal) {
                $proTitleArr[$proVal->project_id] = $proVal->project_title;

                $getKMLOfProject = $this->CommonMdl->getResult('tbl_project_location_mapping', '*', array('project_id' => $proVal->project_id));

                $proVal->kmlProjectCount =  (!empty($getKMLOfProject) && count($getKMLOfProject) > 0) ? count($getKMLOfProject) : 'No';

                $getKMLOfProject = $this->CommonMdl->getResult('tbl_project_location_mapping', '*', array('project_id' => $proVal->project_id));

                $proVal->kmlProjectCount =  (!empty($getKMLOfProject) && count($getKMLOfProject) > 0) ? count($getKMLOfProject) : 'No';

                $progressArr[$proVal->project_id]['physical_progress'] = ($proVal->physical_progress != '' && $proVal->physical_progress > 0) ? number_format($proVal->physical_progress, 2) : 0;

                $progressArr[$proVal->project_id]['requiredPhysicalPercentage'] = ($proVal->requiredPhysicalPercentage != '' && $proVal->requiredPhysicalPercentage > 0) ? number_format($proVal->requiredPhysicalPercentage, 2) : 0;

                $progressArr[$proVal->project_id]['actual_end_date'] = !empty($proVal->calculated_actual_end_date) ? date('Y-m-d', strtotime($proVal->calculated_actual_end_date))  : '';

                $progressArr[$proVal->project_id]['Planned_end_date'] =  !empty($proVal->calculated_expectedEndDateValue) ? date('Y-m-d', strtotime($proVal->calculated_expectedEndDateValue)) :  $progressArr[$proVal->project_id]['actual_end_date'];

                $proVal->districtNames = '';
                $getDistrictIDS = (!empty($proVal->project_districts_id) && $proVal->project_districts_id != '') ? explode(",", $proVal->project_districts_id) : [];
                if (!empty($getDistrictIDS)) {
                    foreach ($getDistrictIDS as $dkey => $district) {
                        $proVal->districtNames .= ($dkey == 0 ? '' : ', ') . getDistrictName($district);
                    }
                }
                $proVal->mp_data = getLatestManpowerMachineryData($proVal->project_id);
                $proVal->photoInfo = get_last_photo_task_activity_info($proVal->project_id);
                $tenderPublishedArr = getTenderUpdatedCallByProjectId($proVal->project_id);
                if (!empty($tenderPublishedArr)) {
                    $tenderCallArr[$proVal->project_id] = [
                        'cntcall' => $tenderPublishedArr->cntCall,
                        'callStatus' => $tenderPublishedArr->tender_successful
                    ];
                }
            }
            $data['proTitleArr'] = $proTitleArr ?? [];
            $data['progressArr'] = $progressArr;
            $data['tenderCallArr'] = $tenderCallArr;
        } else {
            $data['projects'] = [];
            $data['proTitleArr'] = [];
            $data['progressArr'] = [];
        }

        return $data;
    }


    public function getProjectDashboardData($department_id = [], $project_id = 0, $is_critical = '', $start_date = '', $end_date = '', $project_category_id = 0)
    {
        $whereCondi = '';
        $whereCondiTender = '';
        $whereCondisubtenderTender = '';
        if ($project_id > 0) {
            $whereCondi .= " AND tbl_project.project_id = '$project_id'";
            $whereCondiTender = " AND p.project_id = '$project_id'";
            $whereCondisubtenderTender = " AND project_id = '$project_id'";
        } else {
            if (!empty($department_id)) {
                $department_ids = implode(',', $department_id);
                $department_ids = str_replace("Select Department,", "", $department_ids);
                if ($department_ids != '') {
                    $whereCondi .= " AND tbl_project.project_department_id IN($department_ids)";
                }
            }
            if ($is_critical != '') {
                $whereCondi .= " AND tbl_project.is_critical_project = '$is_critical'";
            }
            if ($start_date != '' && $end_date != '') {
                $whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_completion_date <= '$end_date'";
            } elseif ($start_date != '') {
                $whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_start_date != '0000-00-00'";
            } elseif ($end_date != '') {
                $whereCondi .= " AND tbl_project.project_completion_date <= '$end_date' AND tbl_project.project_completion_date != '0000-00-00'";
            }

            if ($project_category_id > 0) {
                $whereCondi .= " AND tbl_project.project_category_id = '$project_category_id'";
            }
        }


        $sql = "SELECT tbl_agency.agency_id,tbl_agency.agency_name,tbl_project.project_id,tbl_project.project_districts_id,
		       tbl_project.is_critical_project,tbl_agency.agency_role_id,tbl_project.project_budget_cost,tbl_project.budget_type,
			   tbl_project.committee_approval,tbl_project.mantri_approval,tbl_project.dpr_status,tbl_project.land_acquisition_req,
			   tbl_project.land_acquisition_status,tbl_project.land_type,tbl_project.land_area,tbl_project.land_acquisition_amount,
			   tbl_project.land_compensation_amount,tbl_project.technical_sanction,tbl_project.administrative_sanction,
			   tbl_project.vender_onboard,tbl_project.loi_issued,tbl_project.agreement_signed,tbl_project.agreement_amount,
			   tbl_project.work_order_issued,tbl_project.implementation_start,tbl_project.administrative_sanction_amount,
			   tbl_project.technical_sanction_amount,tbl_project.project_start_date,tbl_project.project_completion_date,
			   tbl_project.project_title,tbl_project.committee_approval_date,tbl_project.mantri_approval_date,tbl_project.pro_start_date,
			   tbl_project.pro_completion_date,tbl_project.administrative_sanction_date,tbl_project.technical_sanction_date,tbl_project.loi_date,
			   tbl_project.agreement_date,tbl_project.work_order_issued_date,tbl_project.cs_sanctioned_amount,tbl_project.mantri_sanctioned_amount,
			   tbl_project.contact_user_id,tbl_project.finance_contact_user_id,tbl_project.expected_completion_date,tbl_project.pro_group_type,
			   tbl_project.project_category_id,tbl_project.project_priority,tbl_project.cm_ghoshna,tbl_project.national_priority,tbl_project.infrastructure_type,
			   tbl_project.monitoring_time,tbl_project.project_department_id,tbl_project.executing_agency_id,tbl_project.project_details,
			   tbl_project.sfc_efc_psc_type,tbl_project.sfc_efc_psc_approvals,tbl_project.efc_psc_approval_date,tbl_project.efc_psc_pending_date,tbl_project.proposed_tentative_cost
			   FROM `tbl_agency`
                LEFT JOIN tbl_project ON tbl_project.project_department_id = tbl_agency.agency_id 
                WHERE tbl_agency.agency_status=1 AND tbl_project.project_status=1 $whereCondi";
        $deptProArr = $this->CommonMdl->rawQueryObj($sql);



        $basicInfoArr = [];
        $importantDateArr = [];
        $projectFinancialArr = [];
        $dptIdArr = [];
        $contactInfoArr = [];
        $budgetMapping = [];


        $departentListArr = $this->CommonMdl->getResult('tbl_agency', '*', array('agency_status' => 1));
        if (!empty($departentListArr)) {
            foreach ($departentListArr as $deptData) {
                $budgetMapping[$deptData->agency_id] = $deptData->agency_name;
            }
        }

        // $tenderPublishedArr = $this->CommonMdl->rawQueryObj("SELECT tbl_project_add_new_call.*,count(id) as cntCall,tbl_project.project_title,tbl_agency.agency_name as department_name FROM `tbl_project_add_new_call` LEFT JOIN tbl_project ON tbl_project.project_id = tbl_project_add_new_call.project_id LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_project.project_department_id WHERE tbl_project_add_new_call.status=0 $whereCondi GROUP BY tbl_project_add_new_call.project_id");

        $tenderPublishedArr = $this->CommonMdl->rawQueryObj("
                SELECT c.*, 
                    p.project_title, 
                    a.agency_name AS department_name
                FROM tbl_project_add_new_call c
                LEFT JOIN tbl_project p ON p.project_id = c.project_id
                LEFT JOIN tbl_agency a ON a.agency_id = p.project_department_id
                INNER JOIN (
                    SELECT project_id, MAX(id) AS max_id
                    FROM tbl_project_add_new_call
                    WHERE status = 0 $whereCondisubtenderTender
                    GROUP BY project_id
                ) latest ON latest.project_id = c.project_id AND latest.max_id = c.id
                WHERE c.status = 0 $whereCondiTender
            ");

        $projectCategoryArr = [];
        $CategoryListArr = $this->CommonMdl->getResult('tbl_project_category', '*', array('category_status' => 1, 'category_delete_status' => 'no'));
        if (!empty($CategoryListArr)) {
            foreach ($CategoryListArr as $deptData) {
                $projectCategoryArr[$deptData->project_category_id] = $deptData->category_name;
            }
        }


        if (!empty($deptProArr)) {
            foreach ($deptProArr as $deptProData) {

                //basic information
                $basicInfoArr['project_title'] = $deptProData->project_title;
                $basicInfoArr['project_priority'] = $deptProData->project_priority;
                $basicInfoArr['cm_ghoshna'] = $deptProData->cm_ghoshna;
                $basicInfoArr['project_details'] = $deptProData->project_details;
                $basicInfoArr['national_priority'] = $deptProData->national_priority;
                $basicInfoArr['infrastructure_type'] = $deptProData->infrastructure_type;
                $basicInfoArr['monitoring_time'] = $deptProData->monitoring_time;
                $basicInfoArr['project_department_id'] = $deptProData->project_department_id;
                $basicInfoArr['executing_agency_id'] = $deptProData->executing_agency_id;

                $basicInfoArr['project_districts_id'] = $deptProData->project_districts_id;
                if (isset($projectCategoryArr[$deptProData->project_category_id])) {
                    $basicInfoArr['category_name'] = $projectCategoryArr[$deptProData->project_category_id];
                } else {
                    $basicInfoArr['category_name'] = '-'; // or set a default value
                }
                $basicInfoArr['critical_project'] = $deptProData->is_critical_project ? 'Yes' : 'No';
                // $budgetMapping = [1 => 'Simhasth', 2 => 'Department', 3 => 'PPP'];

                $budgetType = '';
                $budgetTypes = isset($deptProData->budget_type) && !empty($deptProData->budget_type)
                    ? (strpos($deptProData->budget_type, ',') !== false
                        ? explode(',', $deptProData->budget_type)
                        : [$deptProData->budget_type])
                    : [];
                if (isset($budgetTypes) && count($budgetTypes) > 0) {
                    foreach ($budgetTypes as $type) {
                        if (isset($budgetMapping[$type])) {
                            $budgetType .= ($budgetType ? ', ' : '') . $budgetMapping[$type];
                        }
                    }
                }

                $basicInfoArr['budget_type'] = !empty($budgetType) ? $budgetType : '-';
                $basicInfoArr['starting_date'] = $deptProData->project_start_date;
                if ($deptProData->project_start_date) {
                    $pastDate = new DateTime($deptProData->project_start_date);
                } else {
                    $pastDate = new DateTime();
                }

                $today = new DateTime();
                $interval = $pastDate->diff($today);
                $daysCountStarting = $interval->days;

                $basicInfoArr['starting_date_days'] = $daysCountStarting;


                if (!empty($deptProData->expected_completion_date) && strtotime($deptProData->expected_completion_date) !== false) {
                    $basicInfoArr['expected_completion_date'] = date('d-m-Y', strtotime($deptProData->expected_completion_date));

                    $pastDate = new DateTime($deptProData->expected_completion_date);
                    $today = new DateTime();
                    $interval = $pastDate->diff($today);

                    $daysCountCompletion = $interval->days;
                    $basicInfoArr['expected_completion_date_days'] = $daysCountCompletion;
                } else {
                    $basicInfoArr['expected_completion_date'] = '-';
                    $basicInfoArr['expected_completion_date_days'] = '-';
                }

                $basicInfoArr['fund_sanctioned'] = !empty($deptProData->mantri_sanctioned_amount) ? (float)$deptProData->mantri_sanctioned_amount : 0;


                //end basic information

                //Important Dates
                $committeeApproval = '';
                $mantriParishadSamitiApproval = '';
                $dprStarted = '';
                $dprCompleted = '';
                $technicalSanctionDate = '';
                $administrativeSanctionDate = '';
                $loiDate = 'NO';
                $agreementDate = 'NO';
                $sfc_efc_psc = '';
                $sfc_efc_psc_date = '';

                if ($deptProData->committee_approval == 1) { //completed
                    $committeeApproval = $deptProData->committee_approval_date;
                }
                if ($deptProData->committee_approval == 2) { //completed
                    $committeeApproval = 'Pending';
                }
                if ($deptProData->committee_approval == 3) { //completed
                    $committeeApproval = 'Not Required';
                }

                $importantDateArr['committee_approval'] = $committeeApproval;
                $importantDateArr['committee_approval_status'] = $deptProData->committee_approval;

                if ($deptProData->mantri_approval == 1) { //completed
                    $mantriParishadSamitiApproval = $deptProData->mantri_approval_date;
                }
                if ($deptProData->mantri_approval == 2) { //completed
                    $mantriParishadSamitiApproval = 'Pending';
                }
                if ($deptProData->mantri_approval == 3) { //completed
                    $mantriParishadSamitiApproval = 'Not Required';
                }
                $importantDateArr['mantri_parishad_samiti_approval'] = $mantriParishadSamitiApproval;
                $importantDateArr['mantri_parishad_samiti_approval_status'] = $deptProData->mantri_approval;


                //=====================sfc_efc_psc_approvals==================
                if ($deptProData->sfc_efc_psc_approvals == 1) { //completed
                    $sfc_efc_psc = 'completed';
                    $sfc_efc_psc_date = $deptProData->efc_psc_approval_date;
                } else  if ($deptProData->sfc_efc_psc_approvals == 2) { //Pending
                    $sfc_efc_psc_date = $deptProData->efc_psc_pending_date;
                    $sfc_efc_psc = 'Pending';
                } else  if ($deptProData->sfc_efc_psc_approvals == 3) { //Not Required
                    $sfc_efc_psc = 'Not Required';
                    $sfc_efc_psc_date = '';
                } else {
                    $sfc_efc_psc = '-';
                    $sfc_efc_psc_date = '';
                }

                $importantDateArr['sfc_efc_psc_status'] = $deptProData->sfc_efc_psc_approvals;
                $importantDateArr['sfc_efc_psc_status_name'] = $sfc_efc_psc;
                $importantDateArr['sfc_efc_psc_date']      =   $sfc_efc_psc_date;
                $importantDateArr['sfc_efc_psc_type']     =   $deptProData->sfc_efc_psc_type;

                // 1->Under  Preparation, 2->Prepared, 3->Tender with DPR, 4->DPR Not Required

                $importantDateArr['dpr_completion_status_inword'] = '-';

                $importantDateArr['dpr_started'] = '';

                $importantDateArr['dpr_completion'] =  '';

                if ($deptProData->dpr_status == 1) {  //under prepation

                    $dprStarted = $deptProData->pro_start_date;

                    $importantDateArr['dpr_started'] = $dprStarted;

                    $importantDateArr['dpr_completion_status_inword'] = 'under prepation';
                } else if ($deptProData->dpr_status == 2) { // Prepared

                    $dprStarted = $deptProData->pro_start_date;

                    $dprCompleted = $deptProData->pro_completion_date;

                    $importantDateArr['dpr_started'] = $dprStarted;

                    $importantDateArr['dpr_completion'] = $dprCompleted;

                    $importantDateArr['dpr_completion_status_inword'] = 'Prepared';
                } else if ($deptProData->dpr_status == 3) { //Tender without DPR

                    // $dprCompleted = 'Tender without DPR';

                    $importantDateArr['dpr_completion_status_inword'] = 'Tender without DPR';
                } else  if ($deptProData->dpr_status == 4) { //DPR Not Required

                    //  $dprCompleted = 'DPR Not Required';

                    $importantDateArr['dpr_completion_status_inword'] = 'DPR Not Required';
                }


                $importantDateArr['dpr_completion_status'] = $deptProData->dpr_status;



                // 1->Completed, 2->Pending, 3->Not Required
                if ($deptProData->technical_sanction == 1) {
                    $technicalSanctionDate = $deptProData->technical_sanction_date;
                }
                $importantDateArr['technical_sanction'] = $technicalSanctionDate;
                $importantDateArr['technical_sanction_status'] = $deptProData->technical_sanction;






                if ($deptProData->administrative_sanction == 1) {
                    $administrativeSanctionDate = $deptProData->administrative_sanction_date;
                }
                $importantDateArr['administrative_sanction'] = $administrativeSanctionDate;
                $importantDateArr['administrative_sanction_status'] = $deptProData->administrative_sanction;


                $importantDateArr['tender_publication'] = isset($tenderPublishedArr[0]->tender_published) && $tenderPublishedArr[0]->tender_published == 1
                    ? ($tenderPublishedArr[0]->tender_published_date ?? '-')
                    : '-';


                $importantDateArr['tender_closing'] = isset($tenderPublishedArr[0]->tender_published) && $tenderPublishedArr[0]->tender_published == 1
                    ? ($tenderPublishedArr[0]->tender_closing_date ?? '-')
                    : '-';
                $importantDateArr['technical_evaluation'] = isset($tenderPublishedArr[0]->tender_published, $tenderPublishedArr[0]->technical_evaluation)
                    && $tenderPublishedArr[0]->tender_published == 1
                    && $tenderPublishedArr[0]->technical_evaluation == 1
                    ? ($tenderPublishedArr[0]->technical_evaluation_date ?? '-')
                    : '-';
                $importantDateArr['financial_evaluation'] = isset($tenderPublishedArr[0]->tender_published, $tenderPublishedArr[0]->financial_evaluation)
                    && $tenderPublishedArr[0]->tender_published == 1
                    && $tenderPublishedArr[0]->financial_evaluation == 1
                    ? ($tenderPublishedArr[0]->financial_evaluation_date ?? '-')
                    : '-';
                $importantDateArr['financial_sanction'] = isset($tenderPublishedArr[0]->tender_published, $tenderPublishedArr[0]->financial_sanction)
                    && $tenderPublishedArr[0]->tender_published == 1
                    && $tenderPublishedArr[0]->financial_sanction == 1
                    ? ($tenderPublishedArr[0]->financial_sanction_date ?? '-')
                    : '-';
                if ($deptProData->loi_issued == 1) { //yes
                    $loiDate = $deptProData->loi_date;
                }
                $importantDateArr['loi'] = $loiDate;
                if ($deptProData->agreement_signed == 1) { //yes
                    $agreementDate = $deptProData->agreement_date;
                }
                $importantDateArr['agreement'] = $agreementDate;

                if ($deptProData->work_order_issued == 1) { //yes
                    $workOrderIssuedDate = $deptProData->work_order_issued_date;
                    $importantDateArr['work_order_issued'] = $deptProData->work_order_issued_date;
                }

                // $importantDateArr['work_order_issued'] = isset($tenderPublishedArr[0]->vender_onboard, $tenderPublishedArr[0]->work_order_issued)
                //     && $tenderPublishedArr[0]->vender_onboard == 1
                //     && $tenderPublishedArr[0]->work_order_issued == 1
                //     ? ($tenderPublishedArr[0]->work_order_issued_date ?? '-')
                //     : '-';


                $importantDateArr['work_completion'] = isset($deptProData->vender_onboard, $deptProData->implementation_start)
                    && $deptProData->vender_onboard == 1
                    && $deptProData->implementation_start == 1
                    ? ($deptProData->project_completion_date ?? '-')
                    : '-';;

                //end Important Dates

                //Project Financials
                $committeeApprovalAmt = '';
                if ($deptProData->committee_approval == 1) { //completed
                    $committeeApprovalAmt = (float)$deptProData->cs_sanctioned_amount;
                }
                $projectFinancialArr['committee_approval'] = $committeeApprovalAmt;

                $mantriSanctionedAmount = 0;
                if ($deptProData->mantri_approval == 1) { //completed
                    $mantriSanctionedAmount = (float)$deptProData->mantri_sanctioned_amount;
                }
                //Fund Sanctioned​
                $mantriSanctionedAmount = '';
                $mantriSanctionedAmountInCrores = '';
                if ($deptProData->mantri_approval == 1) { //completed
                    $mantriSanctionedAmount = $deptProData->mantri_sanctioned_amount ?? '-';

                    if ($mantriSanctionedAmount > 0) {
                        $mantriSanctionedAmountInCrores = $mantriSanctionedAmount;
                        $mantriSanctionedAmountInCrores =  number_format($mantriSanctionedAmountInCrores, 2);
                    } else {
                        $mantriSanctionedAmountInCrores =  "-";
                    }
                }


                $projectFinancialArr['mantri_parishad_samiti_approval'] = $mantriSanctionedAmount;

                $ProposedTentativeAmount = $deptProData->proposed_tentative_cost ?? '-';

                if ($ProposedTentativeAmount > 0) {
                    $ProposedTentativeAmountInCrores = $ProposedTentativeAmount;
                    $ProposedTentativeAmountInCrores =  number_format($ProposedTentativeAmountInCrores, 2);
                } else {
                    $ProposedTentativeAmountInCrores =  "-";
                }

                $projectFinancialArr['proposed_tentative_cost'] = $ProposedTentativeAmount;


                //Land Acquisition
                $LandAcquisition = '';
                $Compensation = '';
                $requiredLastAndcompensation = '';
                if ($deptProData->land_acquisition_req == 1 && $deptProData->land_acquisition_status == 1 && (empty($LandAcquisition) || $LandAcquisition == '0' || $LandAcquisition == '' || empty($Compensation) || $Compensation == 0 || $Compensation == '')) {

                    $LandAcquisition = (float)$deptProData->land_acquisition_amount;

                    $Compensation = (float)$deptProData->land_compensation_amount;

                    $requiredLastAndcompensation = 'Required<br>(Information Not Updated)';
                } else if ($deptProData->land_acquisition_req == 1 && $deptProData->land_acquisition_status != 1 && (empty($LandAcquisition) || $LandAcquisition == '0' || $LandAcquisition == '' || empty($Compensation) || $Compensation == 0 || $Compensation == '')) {

                    $requiredLastAndcompensation = 'Required<br>(Information Not Updated)';
                } else {
                    $requiredLastAndcompensation = 'Not Required';
                }


                $projectFinancialArr['land_acquisition'] = $LandAcquisition;
                $projectFinancialArr['requiredLastAndcompensation'] = $requiredLastAndcompensation;
                //Compensation
                $projectFinancialArr['compensation'] = $Compensation;
                //Technical Sanction
                $TechnicalSanction = '';
                if ($deptProData->technical_sanction == 1) { //completed
                    $TechnicalSanction = (float)$deptProData->technical_sanction_amount;
                }
                $projectFinancialArr['technical_sanction'] = $TechnicalSanction;
                //Administrative Sanction
                $AdministrativeSanction = '';
                if ($deptProData->administrative_sanction == 1) { //completed
                    $AdministrativeSanction = (float)$deptProData->administrative_sanction_amount;
                }
                $projectFinancialArr['administrative_sanction'] = $AdministrativeSanction;
                //Agreement
                $Agreement = '';
                if ($deptProData->agreement_signed == 1) { //completed
                    $Agreement = (float)$deptProData->agreement_amount;
                }
                $projectFinancialArr['agreement'] = $Agreement;
                //Fund Sanctioned​
                $FundSanctioned = '';
                $FundSanctionedInCrores = '';
                if ($deptProData->mantri_approval == 1) { //completed
                    $FundSanctioned = $deptProData->mantri_sanctioned_amount ?? '-';

                    if ($FundSanctioned > 0) {
                        $FundSanctionedInCrores = $FundSanctioned;
                        $FundSanctionedInCrores =  number_format($FundSanctionedInCrores, 2);
                    } else {
                        $FundSanctionedInCrores =  "-";
                    }
                }
                $projectFinancialArr['fund_sanctioned'] = $FundSanctionedInCrores;
                //Fund Released​
                $FundReleased = '';
                // if($deptProData->mantri_approval == 1){//completed
                //     $FundReleased = $deptProData->mantri_sanctioned_amount;
                // }
                $projectFinancialArr['fund_released'] = $FundReleased;
                //Fund Utilized​
                $FundUtilized = '';
                // if($deptProData->mantri_approval == 1){//completed
                //     $FundUtilized = $deptProData->mantri_sanctioned_amount;
                // }
                $projectFinancialArr['fund_utilized'] = $FundUtilized;
                //end Project Financials

                //Stage Wise Task Progress

                //end Stage Wise Task Progress


                //Project Dependency

                //end Project Dependency

                //Contact Information

                if ($deptProData->contact_user_id > 0) {
                    $contactInfoArr['contactData'] = $this->getContactInfo($deptProData->contact_user_id);
                }
                if ($deptProData->finance_contact_user_id > 0) {
                    $contactInfoArr['financeContactData'] = $this->getContactInfo($deptProData->finance_contact_user_id);
                }
            }
        }

        $data['basicInfo'] = $basicInfoArr;

        $data['importantDate'] = $importantDateArr;

        $data['projectFinancial'] = $projectFinancialArr;

        $data['contactInfo'] = $contactInfoArr;
        return $data;
    }



    public function dependentTasks()
    {
        if (isset($_SESSION['filter_project_id']) && $_SESSION['filter_project_id'] != 0 && $_SESSION['filter_project_id'] != "") {
            $cond = ['project_type' => 'cv', 'project_status' => 1, 'project_id' => $_SESSION['filter_project_id']];
            $dependency = $this->CustomMdl->getResultDependent('tbl_project_task_dependencies', '*', array('project_id' => $_SESSION['filter_project_id']));
        } else {
            $cond = ['project_type' => 'cv', 'project_status' => 1];
            $dependency = $this->CustomMdl->getResultDependent('tbl_project_task_dependencies', '*');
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

            $records['project'] = (array) $project;
            $records['data'] = projectSnapshot($project, '', '', $totalTaskArr);
            if (!empty($records['data']))
                array_push($final, $records);
        }
        //print_data($final);
        return $final;
    }


    public function ScheduledStartedActivityStatusChartData($project_id = 0, $days = 7, $response_type = 'chart', $department_id = [])
    {
        $currentDate = date('Y-m-d');
        $previousDate = date('Y-m-d', strtotime("-$days days"));
        //echo $currentDate.'  '."-$days days".' '.$previousDate;die;
        // if ($project_id != 0 && $project_id != '') {
        //     $this->db->where('project_id', (int) $project_id);
        // }
        // $this->db->where('activity_delete_status', 'no');
        // $this->db->where(" activity_start_date >= '$previousDate' AND  activity_start_date <= '$currentDate'");
        // $this->db->from('tbl_project_task_activity');
        if ($project_id != 0 && $project_id != '') {
            $this->db->where('tbl_project_task_activity.project_id', (int) $project_id);
        }
        if (!empty($department_id)) {
            $this->db->join('tbl_project', 'tbl_project.project_id = tbl_project_task_activity.project_id', 'left');
            $this->db->where_in('tbl_project.project_department_id', $department_id);
        }
        $this->db->where('tbl_project_task_activity.activity_delete_status', 'no');
        $this->db->where(" tbl_project_task_activity.activity_start_date >= '$previousDate' AND  tbl_project_task_activity.activity_start_date <= '$currentDate'");

        $this->db->from('tbl_project_task_activity');
        $query = $this->db->get();

        $data['total_activity'] = $query->num_rows();
        $activities = array();
        if ($query->num_rows() > 0) {
            $activities = $query->result();
        }
        //$data['total_activity'] = $this->CommonMdl->fetchNumRows('tbl_project_task_activity', $whereArr);
        //$activities = $this->CommonMdl->getResult('tbl_project_task_activity', '*', $whereArr);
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

        $arrResult = array(
            'total_activity' => $data['total_activity'],
            'completed' => count($data['completed']),
            'delayed' => count($data['delayed']),
            'notstart' => count($data['notstart']),
            'ontime' => count($data['ontime']),
        );


        //print_data($data);
        //print_data($data['delayed']);
        return $arrResult;
    }

    //Activity Status Chart 2022-08-26
    public function ScheduledCompltedActivityStatusChartData($project_id = 0, $days = 7, $response_type = 'chart', $department_id = [])
    {
        $currentDate = date('Y-m-d');
        $previousDate = date('Y-m-d', strtotime("-$days days"));

        // if ($project_id != 0 && $project_id != '') {
        //     $this->db->where('project_id', $project_id);
        // }
        // $this->db->where('activity_delete_status', 'no');
        // $this->db->where('activity_progress !=', 100);

        // $this->db->where(" activity_end_date >= '$previousDate' AND  activity_end_date <= '$currentDate'");

        // $this->db->from('tbl_project_task_activity');

        if ($project_id != 0 && $project_id != '') {
            $this->db->where('tbl_project_task_activity.project_id', $project_id);
        }
        if (!empty($department_id)) {
            $this->db->join('tbl_project', 'tbl_project.project_id = tbl_project_task_activity.project_id', 'left');
            $this->db->where_in('tbl_project.project_department_id', $department_id);
        }
        $this->db->where('tbl_project_task_activity.activity_delete_status', 'no');
        $this->db->where('tbl_project_task_activity.activity_progress !=', 100);

        $this->db->where(" tbl_project_task_activity.activity_end_date >= '$previousDate' AND  tbl_project_task_activity.activity_end_date <= '$currentDate'");

        $this->db->from('tbl_project_task_activity');
        $query = $this->db->get();
        $data['total_activity'] = $query->num_rows();
        $activities = array();
        if ($query->num_rows() > 0) {
            $activities = $query->result();
        }
        //$data['total_activity'] = $this->CommonMdl->fetchNumRows('tbl_project_task_activity', $whereArr);
        //$activities = $this->CommonMdl->getResult('tbl_project_task_activity', '*', $whereArr);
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
            if ($activity->activity_progress == 0 || $activity->activity_progress == '') {
                $activity->status = "Not start";
                $delayedByLabel = "";
                $taskDelayedBy = "";
                $unit = "";
                $expectedEndDateLabel = "";
                $expectedEndDateValue = "";
                $activity->color = getStatusColor("notstart");
                array_push($data['notstart'], $activity);
            } else if ($taskDelayedBy && $activity->actualProgress > 0 && $activity->actualProgress < 100 && $diffrenceInProgress > 0) {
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
            } else if ($activity->actualProgress < 100 && (strtotime($activity->activity_end_date) >= strtotime($current_date))) {
                $activity->status = "ontime";
                $activity->color = getStatusColor("ontime");
                array_push($data['ontime'], $activity);
            }
        }

        $arrResult = array(
            'total_activity' => count($data['delayed']) + count($data['notstart']),
            'completed' => count($data['completed']),
            'delayed' => count($data['delayed']),
            'notstart' => count($data['notstart']),
            'ontime' => count($data['ontime']),
        );
        //print_data($arrResult);
        //print_data($data);
        return $arrResult;
    }


    public function getProjectWiseRemarksList()
    {
        $postData = $this->input->post();
        $res = array('status' => 0, 'msg' => 'No review found!!', 'review_html' => '');
        if ($postData['project_id'] != '' && $postData['project_id'] > 0) {
            $remarkList['remarkList'] = getAllReviewRemark($postData['project_id']);

            if (!empty($remarkList['remarkList'])) {
                $res['msg'] = 'record found!';
                $res['status'] = 1;
                $res['review_html'] = $this->load->view('project-review/RemarkViewAjax', $remarkList, true);
            } else {
                $res['review_html'] = '<ul class="timeline" ><li>No review found!!</li></ul>';
            }
        }
        echo json_encode($res);
        exit;
    }
    public function submitReviewRemark()
    {
        $postData = $this->input->post();

        $res = array('status' => 0, 'msg' => 'Something went wrong!');
        if ($postData['project_id'] != '' && $postData['remark'] != '') {
            $reviewData = array(
                'project_id' => $postData['project_id'],
                'remark' => $postData['remark'],
                'is_deleted' => 0,
                'created_on' => date("Y-m-d H:i:s"),
                'created_by' => $this->session->userdata('cv_user_id'),
                'updated_on' => date("Y-m-d H:i:s"),
                'updated_by' => $this->session->userdata('cv_user_id')
            );
            if ($postData['review_id'] > 0) {
                unset($reviewData['created_by']);
                unset($reviewData['created_on']);
                $last_id =  $this->CommonMdl->updateData($reviewData, array('review_id' => $postData['review_id']), 'tbl_project_review_remark');
            } else {
                $last_id = $this->CommonMdl->insertRow($reviewData, 'tbl_project_review_remark');
            }
            if ($last_id) {
                $msg = 'Review added successfully!';
                if ($postData['review_id'] > 0) {
                    $msg = 'Review updated successfully!';
                }
                $res = array('status' => 1, 'msg' => $msg);
            } else {
                $res = array('status' => 0, 'msg' => 'Something went wrong!');
            }
        } else {
            $res = array('status' => 0, 'msg' => 'Remark or Project is missing!');
        }
        echo json_encode($res);
        exit;
    }
    public function getReviewDetailsById()
    {
        $review_id = $this->input->post('review_id');
        $res = array('status' => 0, 'msg' => 'something went wrong!', 'reviewDetails' => []);
        if ($review_id != '' && $review_id > 0) {
            $reviewDetails = $this->CommonMdl->getRow('tbl_project_review_remark', '*', ['is_deleted' => 0, 'review_id' => $review_id]);
            if (!empty($reviewDetails)) {
                $res = array('status' => 1, 'msg' => 'Got the data', 'reviewDetails' => $reviewDetails);
            } else {
                $res = array('status' => 0, 'msg' => 'something went wrong!', 'reviewDetails' => []);
            }
        }
        echo json_encode($res);
        exit;
    }
    public function deleteReviewById()
    {
        $review_id = $this->input->post('review_id');
        $res = array('status' => 0, 'msg' => 'something went wrong!', 'reviewDetails' => []);
        if ($review_id != '' && $review_id > 0) {
            $reviewData = array(
                'is_deleted' => 1,
            );
            $last_id =  $this->CommonMdl->updateData($reviewData, array('review_id' => $review_id), 'tbl_project_review_remark');
            if (!empty($last_id)) {
                $res = array('status' => 1, 'msg' => 'Review deleted successfully!', 'reviewDetails' => []);
            } else {
                $res = array('status' => 0, 'msg' => 'something went wrong!', 'reviewDetails' => []);
            }
        }
        echo json_encode($res);
        exit;
    }

    ///////suchi

public function getProjectInstructionWiseRemarksList(){
    $postData = $this->input->post();
    $res=array('status'=>0,'msg'=>'No remarks found!!','review_html'=>'');
    if($postData['project_id']!='' && $postData['project_id'] > 0){
        $project_id = (int)$postData['project_id'];
        
        $remarks = $this->db
            ->select("
                r.review_id,
                r.project_id,
                r.remark,
                r.created_on,
                u.user_full_name,
                u.user_designation
            ")
            ->from('tbl_project_review_remark r')
            ->join('tbl_user u', 'u.user_id = r.created_by', 'left')
            ->where('r.project_id', $project_id)
            ->where('r.is_deleted', 0)
            ->order_by('r.review_id', 'ASC')
            ->get()
            ->result();

        $data['remarks'] = $remarks;
        $data['project_id'] = $project_id;
        
        $res['msg'] = 'record found!';
        $res['status'] = 1;
        $res['review_html'] = $this->load->view('project-review/RemarkInstructionViewAjax', $data, true);
    }
    echo json_encode($res);
    exit;
}

public function getProjectInstructionsScrollList()
{
    $postData = $this->input->post();
    $res = array('status' => 0, 'msg' => 'No instructions found!!', 'html' => '', 'count' => 0);
    if (!empty($postData['project_id'])) {
        $project_id = (int)$postData['project_id'];
        $logged_user = (int)$this->session->userdata('cv_user_id');

        // 1. Purani clean select query bina kisi complex join ke
        $this->db
            ->select("
                ia.id,
                ia.project_id,
                ia.instruction,
                ia.instruction_date,
                ia.created_by_input,
                ia.instruction_status,
                ia.created_on,
                u.user_full_name,
                u.user_designation
            ")
            ->from('tbl_instruction_add ia')
            ->join('tbl_user u', 'u.user_id = ia.created_by', 'left')
            ->where('ia.project_id', $project_id)
            ->where('ia.is_deleted', 0);

        if ($logged_user !== 1) {
            $this->db->group_start()
                ->where("FIND_IN_SET($logged_user, ia.user_id) > 0")
                ->or_where('ia.created_by', $logged_user)
            ->group_end();
        }

        $instructions = $this->db
            ->order_by('ia.id', 'DESC')
            ->get()
            ->result();

        // 2. Loop ke andar simple tarike se count aur latest comment nikalna
        foreach ($instructions as $row) {
            // Discussion Count (Aapka purana code)
            $row->discussion_count = $this->db
                ->where('fk_instruction_add_id', $row->id)
                ->where('is_deleted', 0)
                ->count_all_results('tbl_instruction_discussion');

            // LATEST COMMENT (Ekdam simple query)
            $latest_disc = $this->db
                ->select('d.discussion_text, d.created_on, u.user_full_name')
                ->from('tbl_instruction_discussion d')
                ->join('tbl_user u', 'u.user_id = d.created_by', 'left') // Comment kisne kiya uska naam
                ->where('d.fk_instruction_add_id', $row->id)
                ->where('d.is_deleted', 0)
                ->order_by('d.id', 'DESC') // DESC karne se latest sabse upar aayega
                ->limit(1)                 // Sirf 1 hi chahiye
                ->get()
                ->row(); // row() use kiya kyunki single record chahiye

            // Agar comment mila to row mein save karo, nahi to empty string
            $row->latest_comment = (!empty($latest_disc)) ? $latest_disc->discussion_text : '';
            $row->comment_time   = (!empty($latest_disc)) ? $latest_disc->created_on : '';
            $row->comment_by     = (!empty($latest_disc)) ? $latest_disc->user_full_name : '';
        }

        $data['instructions'] = $instructions;
        $data['project_id'] = $project_id;
        $data['logged_user'] = $logged_user;

        $res = array(
            'status' => 1,
            'msg' => 'Success',
            'html' => $this->load->view('project-review/ProjectInstructionsScrollAjax', $data, true),
            'count' => count($instructions)
        );
    }
    echo json_encode($res);
    exit;
}

    public function checkdata()
    {
        getActivityUpWardHierarchy();
        echo "akhil";
        die;
    }
}
