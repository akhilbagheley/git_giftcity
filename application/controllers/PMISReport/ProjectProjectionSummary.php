
<?php
defined('BASEPATH') or exit('Not direct script access allowed');
class ProjectProjectionSummary extends MY_Controller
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


    public function index()
    {
        $user_id = $this->session->userdata('cv_user_id');
        $data['departmentList'] = $this->PMISModel->getDepartment($user_id);
        $data['agencyList'] = $this->PMISModel->getAgency($user_id);
        $data['districtList'] = $this->PMISModel->getDistrict($user_id);

        // print_data($querydata);

        $this->load->view('PMISReport/ProjectProjectionSummary/index', $data);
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
    public function ProjectProjectionSummaryAjax(){
        $userId = (int)$this->session->userdata('cv_user_id');
        $condi  = $this->_getFilters();

        $data['title'] = "Project Progress History";

        $sql = "
            SELECT
                a.agency_name                              AS department,
                b.agency_name                              AS agency,
                d.district_name                            AS district,
                p.project_id,
                p.physical_progress,
                p.calculated_expectedEndDateValue,
                p.calculated_actual_end_date,
                p.project_title,
                p.project_department_id,
                p.expected_completion_date,
                p.pro_start_date,
                DATE_FORMAT(pp.progress_date, '%Y-%m')     AS progress_month,
                pp.actual_progress                         AS actual,
                pp.expected_progress                       AS target
            FROM tbl_project_progress pp

            INNER JOIN (
                SELECT
                    project_id,
                    DATE_FORMAT(progress_date, '%Y-%m') AS ym,
                    MAX(progress_date)                  AS last_progress_date
                FROM tbl_project_progress
                GROUP BY project_id, ym
            ) latest
                ON  latest.project_id         = pp.project_id
                AND latest.last_progress_date = pp.progress_date

            JOIN tbl_project  p  ON p.project_id  = pp.project_id
            JOIN tbl_agency   a  ON a.agency_id   = p.project_department_id
            JOIN tbl_agency   b  ON b.agency_id   = p.executing_agency_id
            LEFT JOIN tbl_districts d ON FIND_IN_SET(d.id, p.project_districts_id)

            WHERE p.project_status    = 1
            AND p.work_order_issued   = 1
            AND p.is_deleted          = 0


            AND EXISTS (
                SELECT 1 FROM tbl_user_project up
                WHERE up.project_id     = p.project_id
                AND up.user_id          = $userId
                AND up.allowed_status   = 1
            )

            $condi

            ORDER BY p.project_id ASC, pp.progress_date ASC
        ";

        $rows = $this->CommonMdl->rawQueryObj($sql);



        $projectMap = [];
        //   print_data($rows);

        foreach ($rows as $row) {

            $sql = "
                SELECT
                    MIN(task_start_date) as startPD,
                    MAX(task_end_date)   as endPD
                FROM tbl_project_task
                WHERE project_task_parent_id = 0
                AND task_delete_status = 'no'
                AND project_id = ".$row->project_id;

            $projectDats = $this->CustomMdl->rawQuery($sql);
          

            $row->pro_start_date           = $projectDats[0]['startPD'];
            $row->expected_completion_date = $projectDats[0]['endPD'];



            

            // $helperData = projectPhysicalProgressNew(
            //     $row->project_id,
            //     ['department_id'=>array($row->project_department_id)],
            //     1
            // );

            $futureProjection = [];
                        if($row->physical_progress > 0){
						$currentProgress = round($row->physical_progress, 2);
                        }else{
                           $currentProgress = 0; 
                        }

						$expectedDate = '';

						if (!empty($row->calculated_actual_end_date)) {
							$expectedDate =date('Y-m-d',strtotime($row->calculated_actual_end_date));
						}

						$currentMonth =date('Y-m');

						$remainingMonths = 1;

						if (!empty($expectedDate)) {

							$remainingMonths =((date('Y', strtotime($expectedDate))-date('Y')) * 12)+(date('m', strtotime($expectedDate))-date('m'));

							$remainingMonths = max(1, $remainingMonths);

						}




						$monthlyIncrement =round((100 - $currentProgress) / $remainingMonths,2);







						$predictedProgress = $currentProgress;

						for ($i = 1; $i <= $remainingMonths; $i++) {

							$futureMonth =date('Y-m',strtotime($currentMonth . '-01 +' . $i . ' month'));

							$predictedProgress =min(100,round($predictedProgress + $monthlyIncrement,2));



							$futureProjection[] = [
								'actual' => (float)$predictedProgress,
								'target' => (float)$predictedProgress,
								'month' => $futureMonth,
								'progress' => $predictedProgress
							];
							if ($predictedProgress >= 100) {
								break;
							}
						}

            $helperExpectedEndDate = '';
            
            $currentActualProgress = 0;

            if($row->physical_progress!='' && $row->physical_progress > 0){

                $helperExpectedEndDate =  $row->calculated_actual_end_date;
                if (!empty($helperExpectedEndDate)) {

                    $helperExpectedEndDate =date('Y-m-d',strtotime($helperExpectedEndDate));

                }
                $currentActualProgress = $row->physical_progress;
                $currentExpectedEndDate = $row->calculated_actual_end_date;
            }

            $pid    = $row->project_id;
            $actual = (float)$row->actual;
            $target = (float)$row->target;

            if (!isset($projectMap[$pid])) {
                $projectMap[$pid] = [
                    'project_id'      => $row->project_id,
                    'project_title'   => $row->project_title,
                    'department'      => $row->department,
                    'agency'          => $row->agency,
                    'district'        => $row->district,
                    'days_difference' => (!empty($row->pro_start_date))? (int)(new DateTime($row->pro_start_date)) ->diff(new DateTime(date('Y-m-d')))->days : 0,
                    'Plan_end_date'   => (
                        !empty($helperExpectedEndDate)
                    )
                        ? $helperExpectedEndDate
                        : $row->expected_completion_date,

                    'plan_start_date' => $row->pro_start_date,
                    'history'         => [],
                    'predicted' => $futureProjection,
                ];
            }

            $projectMap[$pid]['history'][] = [
                'month'  => $row->progress_month,
                'actual' => $actual,
                'target' => $target,
                'type'   => 'actual',
            ];
        }

        $data['projectProgress'] = array_values($projectMap);

        $html = $this->load->view(
            'PMISReport/ProjectProjectionSummary/ProjectProjectionSummaryAjax',
            $data,
            true
        );

        echo $html;
    }

    
    ## commented by avlok on 27-05-2026
    // public function ProjectProjectionSummaryAjax()
    // {
    //     $userId = (int)$this->session->userdata('cv_user_id');
    //     $condi  = $this->_getFilters();

    //     $data['title'] = "Project Progress History";

    //     $sql = "
    //         SELECT
    //             a.agency_name                              AS department,
    //             b.agency_name                              AS agency,
    //             d.district_name                            AS district,
    //             p.project_id,
    //             p.project_title,
    //             p.expected_completion_date,
    //             p.pro_start_date,
    //             DATE_FORMAT(pp.progress_date, '%Y-%m')     AS progress_month,
    //             pp.actual_progress                         AS actual,
    //             pp.expected_progress                       AS target
    //         FROM tbl_project_progress pp

    //         INNER JOIN (
    //             SELECT
    //                 project_id,
    //                 DATE_FORMAT(progress_date, '%Y-%m') AS ym,
    //                 MAX(progress_date)                  AS last_progress_date
    //             FROM tbl_project_progress
    //             GROUP BY project_id, ym
    //         ) latest
    //             ON  latest.project_id        = pp.project_id
    //             AND latest.last_progress_date = pp.progress_date

    //         JOIN tbl_project  p  ON p.project_id  = pp.project_id
    //         JOIN tbl_agency   a  ON a.agency_id   = p.project_department_id
    //         JOIN tbl_agency   b  ON b.agency_id   = p.executing_agency_id
    //         LEFT JOIN tbl_districts d ON FIND_IN_SET(d.id, p.project_districts_id)

    //         WHERE p.project_status    = 1
    //         AND p.work_order_issued  = 1
    //         AND p.is_deleted         = 0
    //         AND p.budget_type        IS NOT NULL

    //         AND EXISTS (
    //             SELECT 1 FROM tbl_user_project up
    //             WHERE up.project_id     = p.project_id
    //                 AND up.user_id        = $userId
    //                 AND up.allowed_status = 1
    //         )

    //         $condi

    //         ORDER BY p.project_id ASC, pp.progress_date ASC
    //     ";
    //     // AND DATE_FORMAT(pp.progress_date, '%Y-%m') >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 2 MONTH), '%Y-%m')

    //     $rows = $this->CommonMdl->rawQueryObj($sql);
    //     // print_data($rows);

    //     $projectMap = [];

    //     foreach ($rows as $row) {
    //         $sql = "SELECT MIN(task_start_date) as startPD, MAX(task_end_date) as endPD FROM tbl_project_task WHERE project_task_parent_id=0 AND task_delete_status='no' AND project_id=" . $row->project_id;
    //         $projectDats = $this->CustomMdl->rawQuery($sql);

    //         $row->pro_start_date = $projectDats[0]['startPD'];
    //         $row->expected_completion_date = $projectDats[0]['endPD'];
            
    //         $pid    = $row->project_id;
    //         $actual = (float)$row->actual;
    //         $target = (float)$row->target;

    //         // ✅ If actual > expected then expected = actual
    //         if ($actual > $target) {
    //             $target = $actual;
    //         }

    //         if (!isset($projectMap[$pid])) {
    //             $projectMap[$pid] = [
    //                 'project_id'      => $row->project_id,
    //                 'project_title'   => $row->project_title,
    //                 'department'      => $row->department,
    //                 'agency'          => $row->agency,
    //                 'district'        => $row->district,
    //                 'Plan_end_date'   => $row->expected_completion_date,
    //                 'plan_start_date' => $row->pro_start_date,
    //                 'days_difference' => (!empty($row->pro_start_date))? (int)(new DateTime($row->pro_start_date)) ->diff(new DateTime(date('Y-m-d')))->days : 0,
    //                 'history'         => [],
    //                 'predicted'       => [],
    //             ];
    //         }

    //         // print_data($projectMap);

    //         $projectMap[$pid]['history'][] = [
    //             'month'  => $row->progress_month,
    //             'actual' => $actual,
    //             'target' => $target,
    //             'type'   => 'actual',
    //         ];
    //     }

    //     // ── Step 3: Predict future months per project ──────────────────
    //     foreach ($projectMap as $pid => &$project) {
    //         $history       = $project['history'];
    //         $planEndDate   = $project['Plan_end_date'];
    //         $planStartDate = $project['plan_start_date'];

    //         if (empty($history)) continue;

    //         $lastEntry  = end($history);
    //         $lastActual = $lastEntry['actual'];
    //         $lastTarget = $lastEntry['target'];
    //         $lastMonth  = $lastEntry['month']; 

    //         // Already complete — no prediction needed
    //         if ($lastActual >= 100) continue;

    //         // ── Actual increment: day-wise rate converted to monthly ───
    //         // Formula:
    //         //   dailyRate    = lastActual / totalDaysElapsed (start → today)
    //         //   monthlyRate  = dailyRate × 30.44
    //         $actualIncrement = 1; // default fallback

    //         if (!empty($planStartDate)) {
    //             $startDate = new DateTime($planStartDate);
    //             $today     = new DateTime(date('Y-m-d'));

    //             if ($today > $startDate) {
    //                 // ✅ diff()->days gives exact calendar days — no seconds, no division
    //                 $totalDaysElapsed = (int)$today->diff($startDate)->days;

    //                 if ($totalDaysElapsed > 0 && $lastActual > 0) {
    //                     // ✅ Daily rate = actual% / total days elapsed
    //                     $dailyRate = $lastActual / $totalDaysElapsed;

    //                     // ✅ Monthly rate = daily rate × avg days per month (365/12 = 30.44)
    //                     $actualIncrement = round($dailyRate * 30.44, 4);
    //                 }
    //             }
    //         }

    //         // ✅ Ensure actual increment is at least 0.01 to avoid infinite loop
    //         if ($actualIncrement <= 0) $actualIncrement = 1;

    //         // ── Target increment: divide remaining equally to Plan_end_date
    //         // Formula:
    //         //   remainingTarget  = 100 - lastTarget
    //         //   monthsRemaining  = months from lastMonth to Plan_end_date
    //         //   targetIncrement  = remainingTarget / monthsRemaining
    //         $targetIncrement     = 0;
    //         $monthsUntilDeadline = 0;

    //         if (!empty($planEndDate)) {
    //             $lastMonthDate    = strtotime($lastMonth . '-01');
    //             $planEndTimestamp = strtotime($planEndDate);

    //             if ($planEndTimestamp > $lastMonthDate) {
    //                 $endYear    = (int)date('Y', $planEndTimestamp);
    //                 $endMonth   = (int)date('m', $planEndTimestamp);
    //                 $startYear  = (int)date('Y', $lastMonthDate);
    //                 $startMonth = (int)date('m', $lastMonthDate);

    //                 // ✅ Full months remaining until Plan_end_date
    //                 $monthsUntilDeadline = (($endYear - $startYear) * 12) + ($endMonth - $startMonth);
    //             }
    //         }

    //         if ($monthsUntilDeadline > 0) {
    //             $remainingTarget = 100 - $lastTarget;

    //             if ($remainingTarget > 0) {
    //                 // ✅ Equal distribution of remaining % across months to deadline
    //                 $targetIncrement = round($remainingTarget / $monthsUntilDeadline, 2);
    //             } else {
    //                 // ✅ Target already at 100 — no increment needed
    //                 $targetIncrement = 0;
    //             }
    //         } else {
    //             // ✅ Plan_end_date already passed or not set — fall back to actual increment
    //             $targetIncrement = $actualIncrement;
    //         }

    //         // ✅ Ensure target increment is at least 0.01 (only if target not already 100)
    //         if ($targetIncrement <= 0 && $lastTarget < 100) {
    //             $targetIncrement = $actualIncrement;
    //         }

    //         // ── Project forward month by month until actual hits 100% ──
    //         $predictedActual = $lastActual;
    //         $predictedTarget = $lastTarget;
    //         $currentMonth    = $lastMonth;
    //         $maxIterations   = 120; // safety cap — max 10 years
    //         $iteration       = 0;

    //         while ($predictedActual < 100 && $iteration < $maxIterations) {
    //             $currentMonth    = date('Y-m', strtotime($currentMonth . '-01 +1 month'));
    //             $predictedActual = min(100, round($predictedActual + $actualIncrement, 2));
    //             $predictedTarget = min(100, round($predictedTarget + $targetIncrement, 2));

    //             // ✅ If actual overtakes expected — expected = actual

    //             if ($predictedActual > $predictedTarget) {
    //                 $predictedTarget = $predictedActual;
    //             }

    //             $project['predicted'][] = [
    //                 'month'  => $currentMonth,
    //                 'actual' => $predictedActual,
    //                 'target' => $predictedTarget,
    //                 'type'   => 'predicted',
    //             ];

    //             $iteration++;
    //         }
    //     }
    //     unset($project); // ✅ break reference after foreach

    //     // ── Step 4: Pass to view ───────────────────────────────────────
        
    //     $data['projectProgress'] = array_values($projectMap);

    //     $html = $this->load->view(
    //         'PMISReport/ProjectProjectionSummary/ProjectProjectionSummaryAjax',
    //         $data,
    //         true
    //     );

    //     echo $html;
    // }

    // public function ProjectProjectionSummaryAjax()
    // {
    //     $userId = (int)$this->session->userdata('cv_user_id');
    //     $condi  = $this->_getFilters();

    //     $data['title'] = "Project Progress History";

    //     $sql = "
    //     SELECT
    //         a.agency_name                                       AS department,
    //         b.agency_name                                       AS agency,
    //         d.district_name                                     AS district,
    //         p.project_id,
    //         p.project_title,
    //         p.expected_completion_date,
    //         p.pro_start_date,
    //         DATE_FORMAT(pp.progress_date, '%Y-%m')              AS progress_month,
    //         pp.actual_progress                                  AS actual,
    //         pp.expected_progress                                AS target
    //     FROM tbl_project_progress pp

    //     INNER JOIN (
    //         SELECT
    //             project_id,
    //             DATE_FORMAT(progress_date, '%Y-%m')  AS ym,
    //             MAX(progress_date)                   AS last_progress_date
    //         FROM tbl_project_progress
    //         GROUP BY project_id, ym
    //     ) latest
    //         ON  latest.project_id         = pp.project_id
    //         AND latest.last_progress_date  = pp.progress_date

    //     JOIN tbl_project      p  ON p.project_id          = pp.project_id
    //     JOIN tbl_agency       a  ON a.agency_id            = p.project_department_id
    //     JOIN tbl_agency       b  ON b.agency_id            = p.executing_agency_id
    //     JOIN tbl_user_project up ON up.project_id          = p.project_id
    //     LEFT JOIN tbl_districts d ON FIND_IN_SET(d.id, p.project_districts_id)

    //     WHERE p.project_status   = 1
    //       AND p.work_order_issued = 1
    //       AND p.is_deleted        = 0
    //       AND up.user_id          = $userId
    //       AND up.allowed_status   = 1
    //       AND DATE_FORMAT(pp.progress_date, '%Y-%m') >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 2 MONTH), '%Y-%m')
    //       and p.project_id=684
    //       $condi

    //     ORDER BY p.project_id ASC, pp.progress_date ASC
    //     ";

    //     $rows = $this->CommonMdl->rawQueryObj($sql);

    //     // ── Step 2: Group rows by project ─────────────────────────────
    //     $projectMap = [];

    //     foreach ($rows as $row) {
    //         $pid    = $row->project_id;
    //         $actual = (float)$row->actual;
    //         $target = (float)$row->target;

    //         // ✅ If actual > expected then expected = actual
    //         if ($actual > $target) {
    //             $target = $actual;
    //         }

    //         if (!isset($projectMap[$pid])) {
    //             $projectMap[$pid] = [
    //                 'project_id'      => $row->project_id,
    //                 'project_title'   => $row->project_title,
    //                 'department'      => $row->department,
    //                 'agency'          => $row->agency,
    //                 'district'        => $row->district,
    //                 'Plan_end_date'   => $row->expected_completion_date,
    //                 'plan_start_date' => $row->pro_start_date,
    //                 'history'         => [],
    //                 'predicted'       => [],
    //             ];
    //         }

    //         $projectMap[$pid]['history'][] = [
    //             'month'  => $row->progress_month,
    //             'actual' => $actual,
    //             'target' => $target,
    //             'type'   => 'actual',
    //         ];
    //     }

    //     // ── Step 3: Predict future months per project ──────────────────
    //     foreach ($projectMap as $pid => &$project) {
    //         $history        = $project['history'];
    //         $planEndDate    = $project['Plan_end_date'];
    //         $planStartDate  = $project['plan_start_date'];
    //         echo "Plan End Date" . $planEndDate;
    //         echo "Plan start Date" . $planStartDate;

    //         if (empty($history)) continue;

    //         $lastEntry  = end($history);
    //         $lastActual = $lastEntry['actual'];
    //         $lastTarget = $lastEntry['target'];
    //         $lastMonth  = $lastEntry['month']; // e.g. "2025-03"

    //         // Already complete — no prediction needed
    //         if ($lastActual >= 100) continue;

    //         // ── Actual increment: progress per month since plan start ──
    //         // Formula:
    //         //   totalMonths = months between plan_start_date and today
    //         //   monthlyRate = lastActual / totalMonths
    //         // ✅ This reflects actual pace achieved so far

    //         $actualIncrement = 1; // default fallback

    //         // if (!empty($planStartDate)) {
    //         //     $startTimestamp = strtotime($planStartDate);
    //         //     $nowTimestamp   = strtotime(date('Y-m-01')); // first of current month

    //         //     if ($startTimestamp > 0 && $nowTimestamp > $startTimestamp) {
    //         //         $startYear  = (int)date('Y', $startTimestamp);
    //         //         $startMonth = (int)date('m', $startTimestamp);
    //         //         $nowYear    = (int)date('Y', $nowTimestamp);
    //         //         $nowMonth   = (int)date('m', $nowTimestamp);

    //         //         // ✅ Total months from plan start to today
    //         //         $totalMonthsElapsed = (($nowYear - $startYear) * 12) + ($nowMonth - $startMonth);

    //         //         if ($totalMonthsElapsed > 0 && $lastActual > 0) {
    //         //             // ✅ Monthly rate = current actual % / total months elapsed
    //         //             $actualIncrement = round($lastActual / $totalMonthsElapsed, 4);
    //         //         }
    //         //     }
    //         // }
    //         if (!empty($planStartDate)) {
    //             $startTimestamp = strtotime($planStartDate);
    //             $nowTimestamp   = strtotime(date('Y-m-d')); // today (exact date)

    //             if ($startTimestamp > 0 && $nowTimestamp > $startTimestamp) {

    //                 // ✅ Total days from plan_start_date to today
    //                 $totalDaysElapsed = (int)(($nowTimestamp - $startTimestamp) / 86400);

    //                 if ($totalDaysElapsed > 0 && $lastActual > 0) {
    //                     // ✅ Daily rate = current actual % / total days elapsed
    //                     $dailyRate = $lastActual / $totalDaysElapsed;

    //                     // ✅ Convert daily rate to monthly rate (avg 30.44 days per month)
    //                     $actualIncrement = round($dailyRate * 30.44, 4);
    //                 }
    //             }
    //         }

    //         // ✅ Ensure actual increment is at least 0.01 to avoid infinite loop
    //         if ($actualIncrement <= 0) $actualIncrement = 1;

    //         // ── Target increment: divide remaining equally to Plan_end_date
    //         // ✅ No change — same logic as before
    //         $targetIncrement     = 0;
    //         $monthsUntilDeadline = 0;

    //         if (!empty($planEndDate)) {
    //             $lastMonthDate    = strtotime($lastMonth . '-01');
    //             $planEndTimestamp = strtotime($planEndDate);

    //             if ($planEndTimestamp > $lastMonthDate) {
    //                 $endYear    = (int)date('Y', $planEndTimestamp);
    //                 $endMonth   = (int)date('m', $planEndTimestamp);
    //                 $startYear  = (int)date('Y', $lastMonthDate);
    //                 $startMonth = (int)date('m', $lastMonthDate);

    //                 $monthsUntilDeadline = (($endYear - $startYear) * 12) + ($endMonth - $startMonth);
    //             }
    //         }

    //         if ($monthsUntilDeadline > 0) {
    //             // ✅ Divide remaining expected equally across months to Plan_end_date
    //             $remainingTarget = 100 - $lastTarget;
    //             $targetIncrement = round($remainingTarget / $monthsUntilDeadline, 2);
    //         } else {
    //             // ✅ Plan_end_date already passed or not set — fall back to actual increment
    //             $targetIncrement = $actualIncrement;
    //         }

    //         // ✅ Ensure target increment is at least 0.01
    //         if ($targetIncrement <= 0) $targetIncrement = 1;

    //         // ── Project forward month by month until actual hits 100% ──
    //         $predictedActual = $lastActual;
    //         $predictedTarget = $lastTarget;
    //         $currentMonth    = $lastMonth;
    //         $maxIterations   = 120; // safety cap — max 10 years
    //         $iteration       = 0;

    //         while ($predictedActual < 100 && $iteration < $maxIterations) {
    //             $currentMonth    = date('Y-m', strtotime($currentMonth . '-01 +1 month'));
    //             $predictedActual = min(100, round($predictedActual + $actualIncrement, 2));
    //             $predictedTarget = min(100, round($predictedTarget + $targetIncrement, 2));

    //             // ✅ If actual > expected then expected = actual
    //             if ($predictedActual > $predictedTarget) {
    //                 $predictedTarget = $predictedActual;
    //             }

    //             $project['predicted'][] = [
    //                 'month'  => $currentMonth,
    //                 'actual' => $predictedActual,
    //                 'target' => $predictedTarget,
    //                 'type'   => 'predicted',
    //             ];

    //             $iteration++;
    //         }
    //     }
    //     unset($project);

    //     $data['projectProgress'] = array_values($projectMap);

    //     $html = $this->load->view(
    //         'PMISReport/ProjectProjectionSummary/ProjectProjectionSummaryAjax',
    //         $data,
    //         true
    //     );

    //     echo $html;
    // }
}
