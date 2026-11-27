<?php
defined('BASEPATH') or exit('Not direct script access allowed');
class GPProjectPlan extends MY_Controller
{

    public function __construct()
    {
        parent::__Construct();
        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }
        $this->load->model('CustomMdl');
        $this->load->model('PMISModel');
        isUserLoggedIn();
    }

    public function index($projectId = NULL)
    {
        echo $projectId;
        $data['title'] = "Graphical Project Plan";
        $user_id = $this->session->userdata('cv_user_id');
        $data['departmentList'] = $this->PMISModel->getDepartment($user_id);
        $data['agencyList'] = $this->PMISModel->getAgency($user_id);
        $data['districtList'] = $this->PMISModel->getDistrict($user_id);
        $data['projectList'] = $this->PMISModel->getProjects($user_id);

        $this->load->view('GPProjectPlan/index', $data);
    }

    private function _getFilters()
    {
        $switch_fund_type = $this->input->post('switch_fund_type');
        $district_id             = $this->input->post('filter_district_id');
        $department_id           = $this->input->post('filter_department_id');
        $agency_id               = $this->input->post('filter_agency_id');
        $project_id              = $this->input->post('project_id');
        $cost_range              = $this->input->post('cost_range');

        $condi = "";

        if (!empty($district_id)) {
            $districts = (array)$district_id;
            $conditions = [];
            foreach ($districts as $id) {
                $id = (int)$id;
                if ($id > 0) {
                    $conditions[] = "FIND_IN_SET($id, p.project_districts_id)";
                }
            }
            if (!empty($conditions)) {
                $condi .= " AND (" . implode(" OR ", $conditions) . ")";
            }
        }

        if (!empty($department_id)) {
            $dept_ids = implode(",", array_map('intval', (array)$department_id));
            if (!empty($dept_ids)) {
                $condi .= " AND p.project_department_id IN ($dept_ids)";
            }
        }

        if (!empty($agency_id)) {
            $agency_ids = implode(",", array_map('intval', (array)$agency_id));
            if (!empty($agency_ids)) {
                $condi .= " AND p.executing_agency_id IN ($agency_ids)";
            }
        }
        if (!empty($project_id)) {
            $project_ids = implode(",", array_map('intval', (array)$project_id));
            if (!empty($project_ids)) {
                $condi .= " AND p.project_id IN ($project_ids)";
            }
        }

        if (!empty($cost_range)) {
            $cost_range = (array)$cost_range;
            $costconditions = [];
            foreach ($cost_range as $range) {
                $range = trim($range);
                if ($range !== '') {
                    $costconditions[] = "p.mantri_sanctioned_amount $range";
                }
            }
            if (!empty($costconditions)) {
                $condi .= " AND (" . implode(' OR ', $costconditions) . ")";
            }
        }

        return $condi;
    }

    public function projectPlanAjax()
    {
        $project_title = $this->input->post('project_title');
        $project_id    = $this->input->post('project_id');
        $graph_type    = $this->input->post('graph_type');
        $data['title'] = $project_title;
        $data['graph_type'] = $graph_type;
        $data['grapht_timeline'] = $this->input->post('grapht_timeline');

        $filter = $this->_getFilters();

        // ---- TASKS ----
        $sql = "SELECT pt.project_task_id, pt.project_task_parent_id, pt.task_title,
        pt.task_start_date, pt.task_end_date, pt.weightage
        FROM tbl_project_task pt
        JOIN tbl_project p ON pt.project_id = p.project_id
        WHERE pt.task_delete_status = 'no'
        $filter
        ORDER BY pt.sort_order ASC";

        $data['taskList'] = $this->CommonMdl->rawQueryObj($sql);
        $data['taskList'] = array_map(fn($t) => (array) $t, $data['taskList']);
        $data['taskList'] = $this->_resolveGroupedWeights($data['taskList'], 'project_task_parent_id');
        // print_data($data['taskList']);

        // ---- ACTIVITIES ----
        $sqlActivities = "SELECT pta.project_task_activity_id, pta.project_task_id, pta.activity_title,
        pta.activity_start_date, pta.activity_end_date, pta.activity_progress,
        pta.activity_critical, pta.weightage, pta.target_value, pta.unit_of_measurement,
        pta.actual_start_date, pta.activity_completed_on
        FROM tbl_project_task_activity pta
        JOIN tbl_project_task pt ON pta.project_task_id = pt.project_task_id
        JOIN tbl_project p ON pt.project_id = p.project_id
        WHERE pta.activity_delete_status = 'no'
        $filter
        ORDER BY pta.sortOrder ASC";

        $data['activityList'] = $this->CommonMdl->rawQueryObj($sqlActivities);
        $data['activityList'] = array_map(fn($a) => (array) $a, $data['activityList']);
        $data['activityList'] = $this->_resolveGroupedWeights($data['activityList'], 'project_task_id');
        $data['activityList'] = array_map([$this, '_computeActivityStatus'], $data['activityList']);
        // print_data($data['activityList']);

        // ---- BUILD TREE + ROLL UP PROGRESS ----
        $data['taskTree'] = $this->buildTaskTree($data['taskList'], $data['activityList']);
        foreach ($data['taskTree'] as &$rootTask) {
            $this->_computeNodeProgress($rootTask);
        }
        unset($rootTask);

        // ---- determine project-wide timeline bounds ----
        $allDates = [];
        foreach ($data['taskTree'] as $root) {
            $this->_collectDates($root, $allDates);
        }
        $allDates = array_filter($allDates);
        $projectStart = !empty($allDates) ? min($allDates) : date('Y-m-d');
        $projectEnd   = !empty($allDates) ? max($allDates) : date('Y-m-d');
        $totalDays    = max(1, (new DateTime($projectStart))->diff(new DateTime($projectEnd))->days);

        // ---- fetch activity progress logs ONCE, before any curve computation ----
        $allActivityIds = array_column($data['activityList'], 'project_task_activity_id');
        $logsByActivity = $this->_getActivityProgressLogs($allActivityIds);

        // ---- compute project-wide day-wise curves (planned vs actual), ONCE ----
        [$plannedCurve, $actualCurve] = $this->_projectCurves($data['taskTree'], $projectStart, $totalDays, $logsByActivity);

        $data['chart'] = [
            'project_start' => $projectStart,
            'total_days'    => $totalDays,
            'planned'       => array_map(fn($v) => round($v, 2), $plannedCurve),
            'actual'        => array_map(fn($v) => round($v, 2), $actualCurve),
        ];

        // ---- required-pace forecast for the OVERALL project ----
        $todayOffset = min($totalDays, max(0, (new DateTime($projectStart))->diff(new DateTime())->days));
        $actualToday = $data['chart']['actual'][$todayOffset] ?? 0;

        $data['chart']['today_offset'] = $todayOffset;
        $data['chart']['actual_today'] = $actualToday;

        $data['chart']['forecast'] = $this->_requiredPaceForecast(
            $data['chart']['planned'],
            $actualToday,
            $totalDays,
            $todayOffset,
            $totalDays
        );

        $data['chart']['completion_forecast'] = $this->_completionDateForecast(
            $data['chart']['actual'],   // <-- full actual curve, so the recent window can be measured
            $data['chart']['planned'],
            $projectStart,
            $todayOffset,
            $totalDays,
            $totalDays
        );

        // so the view can extend its x-axis to cover a late completion forecast
        $data['chart']['max_display_days'] = max(
            $totalDays,
            $data['chart']['completion_forecast']['forecast_completion_offset'] ?? $totalDays
        );

        $data['dailyProgressTable'] = $this->_buildDailyProgressTable(
            $projectStart,
            $totalDays,
            $plannedCurve,
            $actualCurve
        );

        // print_data($data['taskTree']);

        // ---- per-task activity charts, each scoped to its OWN start/end dates ----
        $data['taskActivityCharts'] = $this->_buildTaskActivityCharts($data['taskTree'], $logsByActivity);
        $data['taskProgressCharts'] = $this->_buildTaskProgressCharts($data['taskTree'], $logsByActivity);

        // ---- required-pace + completion forecast for EACH task ----
        foreach ($data['taskProgressCharts'] as $taskId => &$tp) {
            $tStart = new DateTime($tp['chart_start']);
            $tToday = min($tp['total_days'], max(0, $tStart->diff(new DateTime())->days));
            $tActualToday = $tp['actual'][$tToday] ?? 0;

            $tp['today_offset'] = $tToday;
            $tp['actual_today'] = $tActualToday;

            $tp['forecast'] = $this->_requiredPaceForecast(
                $tp['planned'],
                $tActualToday,
                $tp['total_days'],
                $tToday,
                $tp['total_days']
            );

            $tp['completion_forecast'] = $this->_completionDateForecast(
                $tp['actual'],               // <-- full actual curve for this task
                $tp['planned'],
                $tp['chart_start'],
                $tToday,
                $tp['total_days'],
                $tp['total_days']
            );

            // per-task x-axis extension, same idea as the overall project
            $tp['max_display_days'] = max(
                $tp['total_days'],
                $tp['completion_forecast']['forecast_completion_offset'] ?? $tp['total_days']
            );
        }
        unset($tp);

        $data['ganttRows'] = $this->_buildGanttRows($data['taskTree'], $projectStart);
        $data['ganttProjectStart'] = $projectStart;
        $data['ganttTotalDays'] = $totalDays;

        $html = $this->load->view('GPProjectPlan/projectPlanAjax', $data, true);
        echo $html;
    }
    public function projectPlan($projectId=NULL)
    {
        // echo $projectId;
        $project_title = $this->input->post('project_title');
        $project_id    = $this->input->post('project_id');
        $graph_type    = $this->input->post('graph_type');
        $projectId=decrypt($projectId);
        $data['title'] = $this->CommonMdl->rawQueryObj("select project_title from tbl_project where project_id =$projectId");
        $data['graph_type'] = $graph_type;
        $data['grapht_timeline'] = $this->input->post('grapht_timeline');

        $filter = '';
        if (!empty($projectId)) {
            $projectId = implode(",", array_map('intval', (array)$projectId));
            if (!empty($projectId)) {
                $filter .= " AND p.project_id IN ($projectId)";
            }
        }

        // ---- TASKS ----
        $sql = "SELECT pt.project_task_id, pt.project_task_parent_id, pt.task_title,
        pt.task_start_date, pt.task_end_date, pt.weightage
        FROM tbl_project_task pt
        JOIN tbl_project p ON pt.project_id = p.project_id
        WHERE pt.task_delete_status = 'no'
        $filter
        ORDER BY pt.sort_order ASC";
        // echo $sql;

        $data['taskList'] = $this->CommonMdl->rawQueryObj($sql);
        $data['taskList'] = array_map(fn($t) => (array) $t, $data['taskList']);
        $data['taskList'] = $this->_resolveGroupedWeights($data['taskList'], 'project_task_parent_id');
        // print_data($data['taskList']);

        // ---- ACTIVITIES ----
        $sqlActivities = "SELECT pta.project_task_activity_id, pta.project_task_id, pta.activity_title,
        pta.activity_start_date, pta.activity_end_date, pta.activity_progress,
        pta.activity_critical, pta.weightage, pta.target_value, pta.unit_of_measurement,
        pta.actual_start_date, pta.activity_completed_on
        FROM tbl_project_task_activity pta
        JOIN tbl_project_task pt ON pta.project_task_id = pt.project_task_id
        JOIN tbl_project p ON pt.project_id = p.project_id
        WHERE pta.activity_delete_status = 'no'
        $filter
        ORDER BY pta.sortOrder ASC";

        $data['activityList'] = $this->CommonMdl->rawQueryObj($sqlActivities);
        $data['activityList'] = array_map(fn($a) => (array) $a, $data['activityList']);
        $data['activityList'] = $this->_resolveGroupedWeights($data['activityList'], 'project_task_id');
        $data['activityList'] = array_map([$this, '_computeActivityStatus'], $data['activityList']);
        // print_data($data['activityList']);

        // ---- BUILD TREE + ROLL UP PROGRESS ----
        $data['taskTree'] = $this->buildTaskTree($data['taskList'], $data['activityList']);
        foreach ($data['taskTree'] as &$rootTask) {
            $this->_computeNodeProgress($rootTask);
        }
        unset($rootTask);

        // ---- determine project-wide timeline bounds ----
        $allDates = [];
        foreach ($data['taskTree'] as $root) {
            $this->_collectDates($root, $allDates);
        }
        $allDates = array_filter($allDates);
        $projectStart = !empty($allDates) ? min($allDates) : date('Y-m-d');
        $projectEnd   = !empty($allDates) ? max($allDates) : date('Y-m-d');
        $totalDays    = max(1, (new DateTime($projectStart))->diff(new DateTime($projectEnd))->days);

        // ---- fetch activity progress logs ONCE, before any curve computation ----
        $allActivityIds = array_column($data['activityList'], 'project_task_activity_id');
        $logsByActivity = $this->_getActivityProgressLogs($allActivityIds);

        // ---- compute project-wide day-wise curves (planned vs actual), ONCE ----
        [$plannedCurve, $actualCurve] = $this->_projectCurves($data['taskTree'], $projectStart, $totalDays, $logsByActivity);

        $data['chart'] = [
            'project_start' => $projectStart,
            'total_days'    => $totalDays,
            'planned'       => array_map(fn($v) => round($v, 2), $plannedCurve),
            'actual'        => array_map(fn($v) => round($v, 2), $actualCurve),
        ];

        // ---- required-pace forecast for the OVERALL project ----
        $todayOffset = min($totalDays, max(0, (new DateTime($projectStart))->diff(new DateTime())->days));
        $actualToday = $data['chart']['actual'][$todayOffset] ?? 0;

        $data['chart']['today_offset'] = $todayOffset;
        $data['chart']['actual_today'] = $actualToday;

        $data['chart']['forecast'] = $this->_requiredPaceForecast(
            $data['chart']['planned'],
            $actualToday,
            $totalDays,
            $todayOffset,
            $totalDays
        );

        $data['chart']['completion_forecast'] = $this->_completionDateForecast(
            $data['chart']['actual'],   // <-- full actual curve, so the recent window can be measured
            $data['chart']['planned'],
            $projectStart,
            $todayOffset,
            $totalDays,
            $totalDays
        );

        // so the view can extend its x-axis to cover a late completion forecast
        $data['chart']['max_display_days'] = max(
            $totalDays,
            $data['chart']['completion_forecast']['forecast_completion_offset'] ?? $totalDays
        );

        $data['dailyProgressTable'] = $this->_buildDailyProgressTable(
            $projectStart,
            $totalDays,
            $plannedCurve,
            $actualCurve
        );

        // print_data($data['taskTree']);

        // ---- per-task activity charts, each scoped to its OWN start/end dates ----
        $data['taskActivityCharts'] = $this->_buildTaskActivityCharts($data['taskTree'], $logsByActivity);
        $data['taskProgressCharts'] = $this->_buildTaskProgressCharts($data['taskTree'], $logsByActivity);

        // ---- required-pace + completion forecast for EACH task ----
        foreach ($data['taskProgressCharts'] as $taskId => &$tp) {
            $tStart = new DateTime($tp['chart_start']);
            $tToday = min($tp['total_days'], max(0, $tStart->diff(new DateTime())->days));
            $tActualToday = $tp['actual'][$tToday] ?? 0;

            $tp['today_offset'] = $tToday;
            $tp['actual_today'] = $tActualToday;

            $tp['forecast'] = $this->_requiredPaceForecast(
                $tp['planned'],
                $tActualToday,
                $tp['total_days'],
                $tToday,
                $tp['total_days']
            );

            $tp['completion_forecast'] = $this->_completionDateForecast(
                $tp['actual'],               // <-- full actual curve for this task
                $tp['planned'],
                $tp['chart_start'],
                $tToday,
                $tp['total_days'],
                $tp['total_days']
            );

            // per-task x-axis extension, same idea as the overall project
            $tp['max_display_days'] = max(
                $tp['total_days'],
                $tp['completion_forecast']['forecast_completion_offset'] ?? $tp['total_days']
            );
        }
        unset($tp);

        $data['ganttRows'] = $this->_buildGanttRows($data['taskTree'], $projectStart);
        $data['ganttProjectStart'] = $projectStart;
        $data['ganttTotalDays'] = $totalDays;

        $html = $this->load->view('GPProjectPlan/projectplan', $data, true);
        echo $html;
    }

    function buildTaskTree($tasks, $activities = [])
    {
        $tasksById = [];
        $tree = [];

        $activitiesByTask = [];
        foreach ($activities as $activity) {
            $activity = (array) $activity;
            $activitiesByTask[$activity['project_task_id']][] = $activity;
        }

        foreach ($tasks as $task) {
            $task = (array) $task;
            $task['sub_tasks'] = [];
            $task['activities'] = $activitiesByTask[$task['project_task_id']] ?? [];
            $tasksById[$task['project_task_id']] = $task;
        }

        foreach ($tasksById as $id => $task) {
            $parentId = $task['project_task_parent_id'];
            if ($parentId == 0) {
                $tree[$id] = &$tasksById[$id];
            } else {
                if (isset($tasksById[$parentId])) {
                    $tasksById[$parentId]['sub_tasks'][$id] = &$tasksById[$id];
                } else {
                    $tree[$id] = &$tasksById[$id]; // orphan fallback
                }
            }
        }

        return array_values($tree);
    }

    function resolveWeights(array $items, string $weightKey = 'weightage'): array
    {
        if (empty($items)) {
            return $items;
        }

        $givenTotal = 0.0;
        $unweightedIndexes = [];

        foreach ($items as $i => $item) {
            $raw = $item[$weightKey] ?? null;

            if ($raw !== null && $raw !== '' && is_numeric($raw) && (float) $raw > 0) {
                $givenTotal += (float) $raw;
            } else {
                $unweightedIndexes[] = $i;
            }
        }

        $remaining = max(0, 100 - $givenTotal);

        if (!empty($unweightedIndexes)) {
            $equalShare = $remaining / count($unweightedIndexes);
            foreach ($unweightedIndexes as $i) {
                $items[$i][$weightKey] = round($equalShare, 4);
            }
        }

        return $items;
    }

    private function _resolveGroupedWeights($rows, $groupKey)
    {
        $grouped = [];
        foreach ($rows as $row) {
            $row = (array) $row;
            $grouped[$row[$groupKey]][] = $row;
        }
        foreach ($grouped as $key => $items) {
            $grouped[$key] = $this->resolveWeights($items, 'weightage');
        }
        $flat = [];
        foreach ($grouped as $items) {
            $flat = array_merge($flat, $items);
        }
        return $flat;
    }

    private function _computeActivityStatus($activity)
    {
        $startRaw = $activity['activity_start_date'] ?? null;
        $endRaw   = $activity['activity_end_date'] ?? null;

        if (empty($startRaw) || empty($endRaw)) {
            $activity['expected_progress'] = null;
            $activity['variance']          = null;
            $activity['status']            = 'no_dates';
            return $activity;
        }

        try {
            $today = new DateTime();
            $start = new DateTime($startRaw);
            $end   = new DateTime($endRaw);
        } catch (Exception $e) {
            $activity['expected_progress'] = null;
            $activity['variance']          = null;
            $activity['status']            = 'invalid_dates';
            return $activity;
        }

        $actualPct = (float) ($activity['activity_progress'] ?? 0);

        if ($today < $start) {
            $activity['expected_progress'] = 0;
            $activity['variance']          = null;
            $activity['status']            = $actualPct > 0 ? 'started_early' : 'upcoming';
            return $activity;
        }

        $totalDuration = max(1, $start->diff($end)->days);
        $elapsed       = min($totalDuration, $start->diff($today)->days);
        $expectedPct   = ($elapsed / $totalDuration) * 100;
        $variance      = $actualPct - $expectedPct;

        if ($actualPct >= 100) {
            if (!empty($activity['activity_completed_on'])) {
                try {
                    $completedOn = new DateTime($activity['activity_completed_on']);
                    $status = $completedOn < $end
                        ? 'completed_early'
                        : ($completedOn > $end ? 'completed_late' : 'completed_on_time');
                } catch (Exception $e) {
                    $status = 'completed';
                }
            } else {
                $status = 'completed';
            }
        } elseif ($today > $end) {
            $status = 'delayed';
        } elseif ($variance >= -2) {
            $status = 'on_time';
        } elseif ($variance >= -15) {
            $status = 'at_risk';
        } else {
            $status = 'delayed';
        }

        $activity['expected_progress'] = round($expectedPct, 1);
        $activity['variance']          = round($variance, 1);
        $activity['status']            = $status;

        return $activity;
    }

    private function _computeNodeProgress(&$node)
    {
        if (!empty($node['sub_tasks'])) {
            $totalWeight = 0;
            $weightedSum = 0;
            $childStatuses = [];

            foreach ($node['sub_tasks'] as &$child) {
                $this->_computeNodeProgress($child);
                $w = (float) ($child['weightage'] ?? 0);
                $totalWeight += $w;
                $weightedSum += $w * ($child['progress'] / 100);
                $childStatuses[] = $child['status'];
            }
            unset($child);

            $node['progress'] = $totalWeight > 0 ? round(($weightedSum / $totalWeight) * 100, 1) : 0;
            $node['status']   = $this->_worstStatus($childStatuses);
        } elseif (!empty($node['activities'])) {
            $totalWeight = 0;
            $weightedSum = 0;
            $actStatuses = [];

            foreach ($node['activities'] as $act) {
                $w = (float) ($act['weightage'] ?? 0);
                $totalWeight += $w;
                $weightedSum += $w * ((float) ($act['activity_progress'] ?? 0) / 100);
                $actStatuses[] = $act['status'];
            }

            $node['progress'] = $totalWeight > 0 ? round(($weightedSum / $totalWeight) * 100, 1) : 0;
            $node['status']   = $this->_worstStatus($actStatuses);
        } else {
            $node['progress'] = 0;
            $node['status']   = 'no_data';
        }
    }

    private function _worstStatus($statuses)
    {
        $priority = ['delayed', 'at_risk', 'completed_late', 'on_time', 'completed_on_time', 'completed_early', 'completed', 'no_data'];
        foreach ($priority as $p) {
            if (in_array($p, $statuses, true)) {
                return $p;
            }
        }
        return 'no_data';
    }

    private function _nodeCurves($node, $refStart, $totalDays, $logsByActivity)
    {
        $planned = array_fill(0, $totalDays + 1, 0.0);
        $actual  = array_fill(0, $totalDays + 1, 0.0);

        if (!empty($node['sub_tasks'])) {
            foreach ($node['sub_tasks'] as $child) {
                [$childPlanned, $childActual] = $this->_nodeCurves($child, $refStart, $totalDays, $logsByActivity);
                $childWeight = (float) ($child['weightage'] ?? 0);
                for ($day = 0; $day <= $totalDays; $day++) {
                    $planned[$day] += ($childPlanned[$day] / 100) * $childWeight;
                    $actual[$day]  += ($childActual[$day] / 100) * $childWeight;
                }
            }
        } elseif (!empty($node['activities'])) {
            foreach ($node['activities'] as $act) {
                [$actPlanned, $actActual] = $this->_activityCurves($act, $refStart, $totalDays, $logsByActivity);
                for ($day = 0; $day <= $totalDays; $day++) {
                    $planned[$day] += $actPlanned[$day];
                    $actual[$day]  += $actActual[$day];
                }
            }
        }

        return [$planned, $actual];
    }

    private function _projectCurves($taskTree, $projectStart, $totalDays, $logsByActivity)
    {
        $planned = array_fill(0, $totalDays + 1, 0.0);
        $actual  = array_fill(0, $totalDays + 1, 0.0);

        foreach ($taskTree as $task) {
            [$taskPlanned, $taskActual] = $this->_nodeCurves($task, $projectStart, $totalDays, $logsByActivity);
            $taskWeight = (float) ($task['weightage'] ?? 0);
            for ($day = 0; $day <= $totalDays; $day++) {
                $planned[$day] += ($taskPlanned[$day] / 100) * $taskWeight;
                $actual[$day]  += ($taskActual[$day] / 100) * $taskWeight;
            }
        }

        return [$planned, $actual];
    }

    private function _activityCurves($activity, $refStart, $totalDays, $logsByActivity)
    {
        $planned = array_fill(0, $totalDays + 1, 0.0);
        $actual  = array_fill(0, $totalDays + 1, 0.0);

        $weight = (float) ($activity['weightage'] ?? 0);
        $refStartDt = new DateTime($refStart);

        // ---- PLANNED: based on activity_start_date / activity_end_date ----
        if (!empty($activity['activity_start_date']) && !empty($activity['activity_end_date'])) {
            try {
                $pStart = $refStartDt->diff(new DateTime($activity['activity_start_date']))->days;
                $pEnd   = $refStartDt->diff(new DateTime($activity['activity_end_date']))->days;
                $pDuration = max(1, $pEnd - $pStart + 1);

                for ($day = $pStart; $day <= $totalDays; $day++) {
                    $frac = min(1.0, ($day - $pStart + 1) / $pDuration);
                    $planned[$day] = $weight * $frac;
                }
            } catch (Exception $e) {
            }
        }

        // ---- ACTUAL: from real log history (step function), weighted ----
        $ownCurve = $this->_activityLogCurve(
            $activity['project_task_activity_id'],
            $activity,
            $logsByActivity,
            $refStart,
            $totalDays
        );
        for ($day = 0; $day <= $totalDays; $day++) {
            $actual[$day] = $weight * ($ownCurve[$day] / 100);
        }

        return [$planned, $actual];
    }

    private function _collectDates($node, &$dates)
    {
        if (!empty($node['task_start_date'])) $dates[] = $node['task_start_date'];
        if (!empty($node['task_end_date']))   $dates[] = $node['task_end_date'];
        foreach ($node['activities'] ?? [] as $act) {
            if (!empty($act['activity_start_date'])) $dates[] = $act['activity_start_date'];
            if (!empty($act['activity_end_date']))   $dates[] = $act['activity_end_date'];
        }
        foreach ($node['sub_tasks'] ?? [] as $child) {
            $this->_collectDates($child, $dates);
        }
    }

    private function _buildTaskActivityCharts($taskTree, $logsByActivity, &$out = [])
    {
        foreach ($taskTree as $task) {
            $taskDates = [];
            $this->_collectDates($task, $taskDates);
            $taskDates = array_filter($taskDates);

            $taskStart = !empty($taskDates) ? min($taskDates) : date('Y-m-d');
            $taskEnd   = !empty($taskDates) ? max($taskDates) : date('Y-m-d');
            $taskTotalDays = max(1, (new DateTime($taskStart))->diff(new DateTime($taskEnd))->days);
            $taskStartDt = new DateTime($taskStart);

            $activityCharts = [];
            foreach ($task['activities'] ?? [] as $act) {
                $ownActual = $this->_activityLogCurve(
                    $act['project_task_activity_id'],
                    $act,
                    $logsByActivity,
                    $taskStart,
                    $taskTotalDays
                );

                $ownPlanned = array_fill(0, $taskTotalDays + 1, 0.0);
                $actStartOffset = null;
                $actEndOffset = null;

                if (!empty($act['activity_start_date']) && !empty($act['activity_end_date'])) {
                    try {
                        $actStartOffset = $taskStartDt->diff(new DateTime($act['activity_start_date']))->days;
                        $actEndOffset   = $taskStartDt->diff(new DateTime($act['activity_end_date']))->days;
                        $pDuration = max(1, $actEndOffset - $actStartOffset + 1);
                        for ($day = max(0, $actStartOffset); $day <= $taskTotalDays; $day++) {
                            $frac = min(1.0, ($day - $actStartOffset + 1) / $pDuration);
                            $ownPlanned[$day] = 100 * $frac;
                        }
                    } catch (Exception $e) {
                    }
                }

                $activityCharts[] = [
                    'id'           => $act['project_task_activity_id'],
                    'title'        => $act['activity_title'],
                    'weightage'        => $act['weightage'],
                    'totalDays'        => max(1, (new DateTime($act['activity_start_date']))->diff(new DateTime($act['activity_end_date']))->days),
                    'planned'      => array_map(fn($v) => round($v, 2), $ownPlanned),
                    'actual'       => array_map(fn($v) => round($v, 2), $ownActual),
                    'start_offset' => $actStartOffset, // <-- NEW: this activity's own start, relative to task start
                    'end_offset'   => $actEndOffset,   // <-- NEW: this activity's own end, relative to task start
                ];
            }

            [$taskPlanned,] = $this->_nodeCurves($task, $taskStart, $taskTotalDays, $logsByActivity);

            $out[$task['project_task_id']] = [
                'title'       => $task['task_title'],
                'chart_start' => $taskStart,
                'total_days'  => $taskTotalDays,
                'planned'     => array_map(fn($v) => round($v, 2), $taskPlanned),
                'activities'  => $activityCharts,
            ];

            if (!empty($task['sub_tasks'])) {
                $this->_buildTaskActivityCharts($task['sub_tasks'], $logsByActivity, $out);
            }
        }
        return $out;
    }

    private function _getActivityProgressLogs($activityIds)
    {
        if (empty($activityIds)) return [];

        $ids = implode(',', array_map('intval', $activityIds));

        $sql = "SELECT project_task_activity_id, activity_progress, created_on
            FROM tbl_project_task_activity_log
            WHERE project_task_activity_id IN ($ids)
              AND activity_delete_status = 'no'
            ORDER BY project_task_activity_id ASC, created_on ASC";

        $rows = $this->CommonMdl->rawQueryObj($sql);

        $logsByActivity = [];
        foreach ($rows as $r) {
            $r = (array) $r;
            $logsByActivity[$r['project_task_activity_id']][] = $r;
        }
        return $logsByActivity;
    }

    private function _activityLogCurve($activityId, $activity, $logs, $refStart, $totalDays)
    {
        $curve = array_fill(0, $totalDays + 1, 0.0);
        $entries = $logs[$activityId] ?? [];
        $refStartDt = new DateTime($refStart);

        // ---- No log history at all: fall back to current known progress ----
        if (empty($entries)) {
            $fallbackDate = $activity['actual_start_date'] ?? $activity['activity_start_date'] ?? null;
            $fallbackProgress = (float) ($activity['activity_progress'] ?? 0);
            if ($fallbackDate && $fallbackProgress > 0) {
                try {
                    $offset = $refStartDt->diff(new DateTime($fallbackDate))->days;
                    $offset = max(0, $offset); // clamp: fallback date may be before this ref timeline starts
                    for ($day = $offset; $day <= $totalDays; $day++) {
                        $curve[$day] = $fallbackProgress;
                    }
                } catch (Exception $e) {
                }
            }
            return $curve;
        }

        // ---- Has log history: build the real step function ----
        $points = [];
        foreach ($entries as $e) {
            try {
                $offset = $refStartDt->diff(new DateTime($e['created_on']))->days;
                $points[max(0, $offset)] = (float) $e['activity_progress'];
            } catch (Exception $ex) {
                continue;
            }
        }

        if (empty($points)) return $curve;

        ksort($points);
        $offsets = array_keys($points);
        $lastValue = 0.0;
        $pointIndex = 0;

        for ($day = 0; $day <= $totalDays; $day++) {
            while ($pointIndex < count($offsets) && $day >= $offsets[$pointIndex]) {
                $lastValue = $points[$offsets[$pointIndex]];
                $pointIndex++;
            }
            $curve[$day] = $lastValue;
        }

        return $curve;
    }


    private function _buildTaskProgressCharts($taskTree, $logsByActivity, &$out = [])
    {
        foreach ($taskTree as $task) {
            // ---- this task's OWN date range (its own dates + activities + sub-tasks) ----
            $taskDates = [];
            $this->_collectDates($task, $taskDates);
            $taskDates = array_filter($taskDates);

            $taskStart = !empty($taskDates) ? min($taskDates) : date('Y-m-d');
            $taskEnd   = !empty($taskDates) ? max($taskDates) : date('Y-m-d');
            $taskTotalDays = max(1, (new DateTime($taskStart))->diff(new DateTime($taskEnd))->days);

            // ---- weighted rollup of this task's own activities/sub-tasks, on its own timeline ----
            // (_nodeCurves already sums overlapping siblings via += -- overlap-safe by construction)
            [$taskPlanned, $taskActual] = $this->_nodeCurves($task, $taskStart, $taskTotalDays, $logsByActivity);

            $out[$task['project_task_id']] = [
                'title'       => $task['task_title'],
                'chart_start' => $taskStart,
                'total_days'  => $taskTotalDays,
                'planned'     => array_map(fn($v) => round($v, 2), $taskPlanned),
                'actual'      => array_map(fn($v) => round($v, 2), $taskActual),
            ];

            if (!empty($task['sub_tasks'])) {
                $this->_buildTaskProgressCharts($task['sub_tasks'], $logsByActivity, $out);
            }
        }
        return $out;
    }

    private function _buildDailyProgressTable($refStart, $totalDays, $plannedCurve, $actualCurve)
    {
        $refStartDt = new DateTime($refStart);
        $today = new DateTime();
        $todayOffset = $refStartDt->diff($today)->days;

        $rows = [];
        for ($day = 0; $day <= $totalDays; $day++) {
            $date = (clone $refStartDt)->modify("+{$day} days");

            $planned = round($plannedCurve[$day] ?? 0, 2);
            $actual  = round($actualCurve[$day] ?? 0, 2);
            $variance = round($actual - $planned, 2);

            // status only meaningful up to today -- future days have no "actual" yet
            if ($day > $todayOffset) {
                $status = 'future';
            } elseif ($variance >= -2) {
                $status = 'on_time';
            } elseif ($variance >= -15) {
                $status = 'at_risk';
            } else {
                $status = 'delayed';
            }

            $rows[] = [
                'day_number' => $day + 1,
                'date'       => $date->format('Y-m-d'),
                'planned'    => $planned,
                'actual'     => $actual,
                'variance'   => $variance,
                'status'     => $status,
            ];
        }

        return $rows;
    }


    private function _buildGanttRows($taskTree, $projectStart, $level = 0)
    {
        $projectStartDt = new DateTime($projectStart);
        $rows = [];

        foreach ($taskTree as $task) {
            $node = null;

            if (!empty($task['task_start_date']) && !empty($task['task_end_date'])) {
                try {
                    $start = $projectStartDt->diff(new DateTime($task['task_start_date']))->days;
                    $end   = $projectStartDt->diff(new DateTime($task['task_end_date']))->days;
                    $progressPct = (float) ($task['progress'] ?? 0);
                    $duration = max(1, $end - $start + 1);
                    $actualEnd = max($start, $start + ($duration * ($progressPct / 100)) - 1);

                    $node = [
                        'id'         => $task['project_task_id'],
                        'label'      => $task['task_title'],
                        'type'       => 'task',
                        'level'      => $level,
                        'planned'    => [$start, $end],
                        'actual'     => [$start, round($actualEnd, 1)],
                        'progress'   => $progressPct,
                        'status'     => $task['status'] ?? 'no_data',
                        'sub_tasks'  => [],
                        'activities' => [],
                    ];
                } catch (Exception $e) {
                }
            }

            if ($node === null) continue;

            // this task's own activities (nested, not flattened)
            foreach ($task['activities'] ?? [] as $act) {
                if (!empty($act['activity_start_date']) && !empty($act['activity_end_date'])) {
                    try {
                        $s = $projectStartDt->diff(new DateTime($act['activity_start_date']))->days;
                        $e = $projectStartDt->diff(new DateTime($act['activity_end_date']))->days;
                        $p = (float) ($act['activity_progress'] ?? 0);
                        $dur = max(1, $e - $s + 1);
                        $aEnd = max($s, $s + ($dur * ($p / 100)) - 1);

                        $node['activities'][] = [
                            'id'         => 'act_' . $act['project_task_activity_id'],
                            'label'      => $act['activity_title'],
                            'type'       => 'activity',
                            'level'      => $level + 1,
                            'planned'    => [$s, $e],
                            'actual'     => [$s, round($aEnd, 1)],
                            'progress'   => $p,
                            'status'     => $act['status'] ?? 'no_data',
                            'sub_tasks'  => [],
                            'activities' => [],
                        ];
                    } catch (Exception $e) {
                    }
                }
            }

            // recurse into subtasks -- nest them under this node
            if (!empty($task['sub_tasks'])) {
                $node['sub_tasks'] = $this->_buildGanttRows($task['sub_tasks'], $projectStart, $level + 1);
            }

            $rows[] = $node;
        }

        return $rows;
    }

    private function _requiredPaceForecast($plannedCurve, $actualToday, $endOffset, $todayOffset, $totalDays)
    {
        if ($actualToday >= 100) {
            return null; // already done, no forecast needed
        }
        $daysRemaining = $endOffset - $todayOffset;
        if ($daysRemaining <= 0) {
            return null; // already past the deadline
        }

        $plannedToday = $plannedCurve[$todayOffset] ?? 0;

        // catch-up bonus: constant extra %/day needed to close today's gap by the deadline
        $catchUpRate = ($plannedToday - $actualToday) / $daysRemaining;

        $forecast = array_fill(0, $totalDays + 1, null);
        $forecast[$todayOffset] = round($actualToday, 2);

        $cumulative = $actualToday;

        for ($day = $todayOffset + 1; $day <= $endOffset; $day++) {
            // this specific day's own planned movement (follows the planned curve's real shape)
            $plannedDelta = ($plannedCurve[$day] ?? $plannedToday) - ($plannedCurve[$day - 1] ?? $plannedToday);

            // accumulate: yesterday's forecast + today's planned delta + catch-up bonus
            $cumulative += $plannedDelta + $catchUpRate;

            $forecast[$day] = ($day === $endOffset)
                ? 100.0
                : round(max(0, min(100, $cumulative)), 2);
        }

        return $forecast;
    }

    private function _completionDateForecast($actualCurve, $plannedCurve, $refStart, $todayOffset, $endOffset, $totalDays)
    {
        $actualToday = $actualCurve[$todayOffset] ?? 0;

        if ($actualToday >= 100) {
            return [
                'forecast' => null,
                'forecast_completion_offset' => $todayOffset,
                'forecast_completion_date'   => (new DateTime($refStart))->modify("+{$todayOffset} days")->format('Y-m-d'),
                'slip_days' => null,
                'avg_daily_rate' => null,
                'stalled' => false,
            ];
        }

        if ($todayOffset <= 0 || $actualToday <= 0) {
            return [
                'forecast' => null,
                'forecast_completion_offset' => null,
                'forecast_completion_date'   => null,
                'slip_days' => null,
                'avg_daily_rate' => 0,
                'stalled' => true,
            ];
        }

        // ---- STEP 1: find the day on the PLANNED curve where planned first reached today's ACTUAL level ----
        // (i.e. "the plan was at this same % on which day?")
        $matchedPlannedDay = null;
        for ($d = 0; $d <= $endOffset; $d++) {
            if (($plannedCurve[$d] ?? 0) >= $actualToday) {
                $matchedPlannedDay = $d;
                break;
            }
        }

        // if actual somehow exceeds the plan's max, or no match found, treat the last planned day as the match
        if ($matchedPlannedDay === null) {
            $matchedPlannedDay = $endOffset;
        }

        $capacity = ($totalDays + 1) + ($totalDays * 5);
        $forecast = array_fill(0, $capacity, null);

        $forecast[$todayOffset] = round($actualToday, 2);
        $cum = $actualToday;
        $forecastCompletionOffset = null;

        // ---- STEP 2: from the matched planned day forward, follow the planned curve's remaining shape ----
        // We walk the PLANNED curve from $matchedPlannedDay onward, applying its day-to-day deltas
        // onto our forecast starting at today. So forecast day (today + k) gets the planned delta
        // between (matchedPlannedDay + k-1) and (matchedPlannedDay + k).
        $plannedWalkDay = $matchedPlannedDay;
        $forecastDay = $todayOffset;
        $maxIterations = $totalDays * 6;
        $iterations = 0;

        while ($iterations < $maxIterations) {
            $iterations++;
            $plannedWalkDay++;
            $forecastDay++;

            // planned delta for this step along the plan's remaining shape
            $plannedDelta = ($plannedCurve[$plannedWalkDay] ?? 100) - ($plannedCurve[$plannedWalkDay - 1] ?? 100);

            // if we've run off the end of the known planned curve, the remaining plan is flat at its max --
            // nudge with a tiny step so we still converge (or use the plan's own final approach to 100)
            if ($plannedWalkDay > $endOffset) {
                $plannedDelta = max($plannedDelta, 0);
                // if plan maxed below 100, close the final gap in one step
                if ($cum < 100 && $plannedDelta <= 0) {
                    $plannedDelta = 100 - $cum;
                }
            }

            $cum += $plannedDelta;

            if ($cum >= 100) {
                $forecast[$forecastDay] = 100.0;
                $forecastCompletionOffset = $forecastDay;
                break;
            }

            if ($forecastDay >= $capacity - 1) break;

            $forecast[$forecastDay] = round($cum, 2);
        }

        if ($forecastCompletionOffset !== null) {
            $forecast = array_slice($forecast, 0, $forecastCompletionOffset + 1);
        }

        $refStartDt = new DateTime($refStart);
        $forecastCompletionDate = $forecastCompletionOffset !== null
            ? (clone $refStartDt)->modify("+{$forecastCompletionOffset} days")->format('Y-m-d')
            : null;
        $slipDays = $forecastCompletionOffset !== null ? $forecastCompletionOffset - $endOffset : null;

        // how many days the actual is "behind" the plan, expressed as the date-offset of the match
        $lagDays = $todayOffset - $matchedPlannedDay;

        return [
            'forecast' => $forecast,
            'forecast_completion_offset' => $forecastCompletionOffset,
            'forecast_completion_date'   => $forecastCompletionDate,
            'slip_days' => $slipDays,
            'matched_planned_day' => $matchedPlannedDay,
            'lag_days' => $lagDays,
            'stalled' => $forecastCompletionOffset === null,
        ];
    }

    // private function _completionDateForecast($actualCurve, $plannedCurve, $refStart, $todayOffset, $endOffset, $totalDays)
    // {
    //     $actualToday = $actualCurve[$todayOffset] ?? 0;

    //     if ($actualToday >= 100) {
    //         return [
    //             'forecast' => null,
    //             'forecast_completion_offset' => $todayOffset,
    //             'forecast_completion_date'   => (new DateTime($refStart))->modify("+{$todayOffset} days")->format('Y-m-d'),
    //             'slip_days' => null,
    //             'avg_daily_rate' => null,
    //             'stalled' => false,
    //         ];
    //     }

    //     if ($todayOffset <= 0 || $actualToday <= 0) {
    //         return [
    //             'forecast' => null,
    //             'forecast_completion_offset' => null,
    //             'forecast_completion_date'   => null,
    //             'slip_days' => null,
    //             'avg_daily_rate' => 0,
    //             'stalled' => true,
    //         ];
    //     }

    //     // ---- find the ACTUAL START DAY: the first day actual progress became > 0 ----
    //     $actualStartDay = $todayOffset;
    //     // print_data($actualStartDay);
    //     for ($i = 0; $i <= $todayOffset; $i++) {
    //         if (($actualCurve[$i] ?? 0) > 0) {
    //             $actualStartDay = $i;
    //             break;
    //         }
    //     }

    //     // ---- average actual rate FROM actual start day TO today (not from day 0) ----
    //     $daysActuallyWorked = max(1, $todayOffset - $actualStartDay);
    //     $avgDailyActualRate = $actualToday / $daysActuallyWorked;

    //     $capacity = ($totalDays + 1) + ($totalDays * 5);
    //     $forecast = array_fill(0, $capacity, null);

    //     $forecast[$todayOffset] = round($actualToday, 2);
    //     $cum = $actualToday;
    //     $forecastCompletionOffset = null;

    //     // ===== PHASE 1: today -> planned end date, adding ONLY the planned per-day delta =====
    //     for ($d = $todayOffset + 1; $d <= $endOffset; $d++) {
    //         $plannedDelta = ($plannedCurve[$d] ?? 0) - ($plannedCurve[$d - 1] ?? 0);
    //         $cum += $plannedDelta;   // <-- pure planned delta only, NO average fallback here

    //         if ($cum >= 100) {
    //             $forecast[$d] = 100.0;
    //             $forecastCompletionOffset = $d;
    //             break;
    //         }
    //         $forecast[$d] = round($cum, 2);
    //     }

    //     // ===== PHASE 2: still short at the planned end date -> extend using the actual average rate =====
    //     if ($forecastCompletionOffset === null) {
    //         if ($avgDailyActualRate <= 0) {
    //             $forecastCompletionOffset = null; // can't extrapolate
    //         } else {
    //             $d = $endOffset;
    //             $maxIterations = $totalDays * 6;
    //             $iterations = 0;

    //             while ($cum < 100 && $iterations < $maxIterations) {
    //                 $d++;
    //                 $iterations++;
    //                 $cum += $avgDailyActualRate;   // <-- only NOW do we use the actual average

    //                 if ($d >= $capacity - 1) break;

    //                 if ($cum >= 100) {
    //                     $forecast[$d] = 100.0;
    //                     $forecastCompletionOffset = $d;
    //                     break;
    //                 }
    //                 $forecast[$d] = round($cum, 2);
    //             }
    //         }
    //     }

    //     // trim the array to end exactly at the completion day
    //     if ($forecastCompletionOffset !== null) {
    //         $forecast = array_slice($forecast, 0, $forecastCompletionOffset + 1);
    //     }

    //     $refStartDt = new DateTime($refStart);
    //     $forecastCompletionDate = $forecastCompletionOffset !== null
    //         ? (clone $refStartDt)->modify("+{$forecastCompletionOffset} days")->format('Y-m-d')
    //         : null;
    //     $slipDays = $forecastCompletionOffset !== null ? $forecastCompletionOffset - $endOffset : null;

    //     return [
    //         'forecast' => $forecast,
    //         'forecast_completion_offset' => $forecastCompletionOffset,
    //         'forecast_completion_date'   => $forecastCompletionDate,
    //         'slip_days' => $slipDays,
    //         'avg_daily_rate' => round($avgDailyActualRate, 3),
    //         'actual_start_day' => $actualStartDay,
    //         'stalled' => $forecastCompletionOffset === null,
    //     ];
    // }
}
