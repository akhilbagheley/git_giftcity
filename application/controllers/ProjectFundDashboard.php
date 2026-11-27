<?php

use Mpdf\Tag\Em;

defined('BASEPATH') or exit('No direct script access allowed');

class ProjectFundDashboard extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }
        isUserLoggedIn();
        $this->load->model('CustomMdl');
        $this->SimhastFundagencyId = 223;
        $this->userId =  $this->session->userdata('cv_user_id');
        $this->user_agency_Id = $this->session->userdata('cv_agency_id');
    }


    public function primareyFundDashboard()
    {

    
        $data = [
            'project_demand'  => 0, 'project_process' => 0, 'project_surrender' => 0,
            'la_demand'       => 0, 'la_process'      => 0, 'la_surrender'      => 0
        ];

        $whereCondi = '';
        $whereCondi .= ' AND tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $this->userId . ' AND  allowed_status = 1) ';
        $whereCondi .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0";
        $whereCondi .= " AND tbl_project.mantri_approval = 1 ";
        $whereCondi .= " AND FIND_IN_SET($this->SimhastFundagencyId, tbl_project.budget_type) > 0";

        $sqlUserProject = "SELECT tbl_project.project_id,tbl_project.project_title FROM tbl_project  WHERE  1  $whereCondi ORDER BY tbl_project.project_title ASC";
        $data['project_data'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

        // ======================Project Total Sanctioned Amount  ==================================

        $sqlProjectFundSanctioned = "SELECT COUNT(DISTINCT tbl_project_donar_agency_mapping.project_id) as project_cnt,
                                    SUM(tbl_project_donar_agency_mapping.fund_sanctioned_amount) as total_fund_sanctioned,
                                    SUM(tbl_project.fund_disbursed) as total_fund_disbursed,
                                    SUM(tbl_project.agreement_amount) as total_agreement_amount,
                                    SUM(tbl_project.financial_progress) as total_financial_progress,
                                    tbl_project_donar_agency_mapping.agency_id, tbl_agency.agency_role_id, tbl_agency.agency_name
        FROM `tbl_project_donar_agency_mapping`
        LEFT JOIN tbl_project ON tbl_project.project_id = tbl_project_donar_agency_mapping.project_id
        LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_project_donar_agency_mapping.agency_id
        WHERE tbl_project.project_status = 1 AND tbl_project.is_deleted = 0 AND tbl_project_donar_agency_mapping.status = 1 
        AND tbl_project_donar_agency_mapping.agency_id > 0 $whereCondi  AND tbl_project_donar_agency_mapping.agency_id =$this->SimhastFundagencyId ";

        $ProjectFundSanctionedAmount = $this->CommonMdl->SinglerawQueryObj($sqlProjectFundSanctioned);

        $data['ProjectFundSanctionedAmount'] = $ProjectFundSanctionedAmount;

        // ======================Project Total Demand  Amount  ==================================

        $totalDemand = 0;
        $totalProcess = 0;
        $totalPendingProcess = 0;

        $this->db->select("
			    fd.department_id,
				d.agency_name AS department_name,
				fd.executive_agency_id,
				a.agency_name AS fund_rase_department,
				COUNT(fd.id) AS total_demands,

                SUM(fd.demand_amount) AS total_demand_amount,
				SUM(IFNULL(fd.processed_amt,0)) AS total_process_amount,
			    (SUM(fd.demand_amount) - SUM(IFNULL(fd.processed_amt,0))) AS total_pending_amount,


                SUM(IF(fd.project_amount_type = 1, fd.demand_amount, 0)) AS project_demand_amount,
                SUM(IF(fd.project_amount_type = 1, IFNULL(fd.processed_amt,0), 0)) AS project_process_amount,
                SUM(IF(fd.project_amount_type = 1, IFNULL(fd.surrender_amt,0), 0)) AS project_surrender_amount,
                SUM(IF(fd.project_amount_type = 1, fd.demand_amount - IFNULL(fd.processed_amt,0), 0)) AS project_pending_amount,

                SUM(IF(fd.project_amount_type = 2, fd.demand_amount, 0)) AS la_demand_amount,
                SUM(IF(fd.project_amount_type = 2, IFNULL(fd.processed_amt,0), 0)) AS la_process_amount,
                SUM(IF(fd.project_amount_type = 2, IFNULL(fd.surrender_amt,0), 0)) AS la_surrender_amount,
                SUM(IF(fd.project_amount_type = 2, fd.demand_amount - IFNULL(fd.processed_amt,0), 0)) AS la_pending_amount,



				COUNT(DISTINCT fd.executive_agency_id) AS total_agencies
			");
        $this->db->from("tbl_fund_demand fd");
        $this->db->join("tbl_agency d", "fd.requesting_from_department = d.agency_id", "left");
        $this->db->join("tbl_agency a", "fd.department_id = a.agency_id", "left");
        $this->db->where("fd.is_deleted", 0);
        $this->db->group_by("fd.department_id");
        $query = $this->db->get();
        $ProjectDPAmount = $query->result();


        foreach ($ProjectDPAmount as $row) {
            $data['project_demand']    += $row->project_demand_amount;
            $data['project_process']   += $row->project_process_amount;
            $data['project_surrender']   += $row->project_surrender_amount;
            
            $data['la_demand']         += $row->la_demand_amount;
            $data['la_process']        += $row->la_process_amount;
            $data['la_surrender']      += $row->la_surrender_amount;
        }

        $totalSurrenderAmount = $data['project_surrender']+$data['la_surrender'];


        foreach ($ProjectDPAmount as $DPAmountData) {
            $totalDemand  += $DPAmountData->total_demand_amount;
            $totalProcess += $DPAmountData->total_process_amount;
            $totalPendingProcess += $DPAmountData->total_pending_amount;
        }

        $data['totalDemand'] = $totalDemand;
        $data['totalProcess'] = $totalProcess;
        $data['totalPendingProcess'] = $totalPendingProcess;



        $sqlProjectUC = "SELECT  p.project_id,p.project_title,IFNULL(SUM(uc.uc_amount), 0) AS total_uc_amount
                            FROM tbl_project p
                            INNER JOIN tbl_user_project up ON up.project_id = p.project_id AND up.user_id = $this->userId  AND up.allowed_status = 1
                            LEFT JOIN tbl_project_agency_uc uc ON uc.project_id = p.project_id AND uc.status = 1
                             WHERE  FIND_IN_SET($this->SimhastFundagencyId, p.budget_type) > 0
                            GROUP BY p.project_id";

        $ProjectUCAmount = $this->CommonMdl->rawQueryObj($sqlProjectUC);

        $totalUCAmount = 0;
        $totalUCPendingAmount = 0;

        foreach ($ProjectUCAmount as $row) {
            $totalUCAmount += (float)$row->total_uc_amount;
        }

        $data['totalUCAmount'] = $totalUCAmount;
        $data['totalUCPendingAmount'] = $totalProcess - $totalUCAmount - $totalSurrenderAmount;




        $sqlFY = " SELECT fd.financial_year,
                        /* TOTAL DEMAND */
                        IFNULL(SUM(fd.demand_amount), 0) AS total_demand_amount,
                        /* TOTAL PROCESSED */
                        IFNULL(SUM(fd.processed_amt), 0) AS total_process_amount,
                        /* TOTAL PENDING */
                        ( IFNULL(SUM(fd.demand_amount), 0) - IFNULL(SUM(fd.processed_amt), 0) ) AS total_pending_amount

                    FROM tbl_fund_demand fd
                    INNER JOIN tbl_project p ON p.project_id = fd.project_id
                    INNER JOIN tbl_user_project up ON up.project_id = p.project_id AND up.user_id = $this->userId AND up.allowed_status = 1
                    WHERE fd.is_deleted = 0 AND p.project_status=1 AND p.is_deleted = 0
                    GROUP BY fd.financial_year
                    ORDER BY fd.financial_year
                    ";

        $FYData = $this->CommonMdl->rawQueryObj($sqlFY);

        $categories = [];
        $demandArr = [];
        $processArr = [];
        $pendingArr = [];

        foreach ($FYData as $row) {
            $categories[] = 'FY ' . $row->financial_year;
            $demandArr[]  = (float)$row->total_demand_amount;
            $processArr[] = (float)$row->total_process_amount;
            $pendingArr[] = (float)$row->total_pending_amount;
        }

        // --- Send to View ---
        $data['categories'] = $categories;
        $data['demandArr'] = $demandArr;
        $data['processArr'] = $processArr;
        $data['pendingArr'] = $pendingArr;


        $sqlFundSunAm = "SELECT
                   p.project_department_id,
                    dept.agency_name                   AS department_name,
                    a.agency_name                      AS agency_name,
                    COUNT(DISTINCT p.project_id)       AS no_of_projects,
                    IFNULL(SUM(pdam.fund_sanctioned_amount), 0) AS sanctioned_amount
                FROM tbl_project p
                INNER JOIN tbl_project_donar_agency_mapping pdam ON pdam.project_id = p.project_id
                LEFT JOIN tbl_districts d ON d.id = p.project_districts_id
                LEFT JOIN tbl_agency dept ON dept.agency_id = p.project_department_id
                LEFT JOIN tbl_agency a ON a.agency_id = pdam.agency_id
                WHERE p.is_deleted = 0 AND p.project_approval_status = 1   -- Sanctioned projects only
                AND FIND_IN_SET($this->SimhastFundagencyId, p.budget_type) > 0
                GROUP BY dept.agency_name, a.agency_name
                ORDER BY  dept.agency_name,a.agency_name";

        $sanctionedSummary = $this->CommonMdl->rawQueryObj($sqlFundSunAm);
        $data['sanctionedSummary'] = $sanctionedSummary;

        $this->load->view('project-fund-dashboard/primarey-fund-dashboard', $data);
    }


    public function loadSensactionAmountData()
    {
        $reportType = $this->input->post('report_type');
        if ($reportType === 'Department') {
            $selectCols = "dept.agency_name AS department_name, SUM(p.fund_disbursed) as checkSumOfFinacialProgress";
            $groupBy   = "p.project_department_id";
            $orderBy   = "dept.agency_name ASC";
        } elseif ($reportType === 'Agency') {
            $selectCols = "dept.agency_name AS department_name, a.agency_name, SUM(p.fund_disbursed) as checkSumOfFinacialProgress";
            $groupBy   = "p.project_department_id, pdam.agency_id";
            $orderBy   = "dept.agency_name ASC, a.agency_name ASC";
        } else { // Project
            $selectCols = "dept.agency_name AS department_name, a.agency_name, p.project_title, SUM(p.fund_disbursed) as checkSumOfFinacialProgress";
            $groupBy   = "p.project_id";
            $orderBy   = "dept.agency_name ASC, a.agency_name ASC, p.project_title ASC";
        }

        $sqlFundSunAm = "SELECT $selectCols,
                             p.project_department_id,
                             p.executing_agency_id,
                            COUNT(DISTINCT p.project_id) AS no_of_projects,
                            IFNULL(SUM(pdam.fund_sanctioned_amount), 0) AS sanctioned_amount
                        FROM tbl_project p
                        INNER JOIN tbl_project_donar_agency_mapping pdam ON pdam.project_id = p.project_id
                        LEFT JOIN tbl_districts d ON d.id = p.project_districts_id
                        LEFT JOIN tbl_agency dept ON dept.agency_id = p.project_department_id
                        LEFT JOIN tbl_agency a ON a.agency_id = pdam.agency_id
                        WHERE p.is_deleted = 0 AND p.project_approval_status = 1 AND pdam.status=1
                        AND FIND_IN_SET($this->SimhastFundagencyId, p.budget_type) > 0
                        GROUP BY $groupBy
                        ORDER BY $orderBy";

        $sanctionedSummary = $this->CommonMdl->rawQueryObj($sqlFundSunAm);

        $data['sanctionedSummary'] = $sanctionedSummary;
        $data['reportType'] = $reportType;

        $this->load->view('project-fund-dashboard/sensaction_amount_data', $data);
    }



    // public function loadDemandProcessUCData(){
    //     $reportType = $this->input->post('report_type');
    //       if ($reportType === 'Department') {
    //             $selectCols = "d.agency_name as department_name";
    //             $groupBy = "p.project_department_id";
    //             $orderBy = "d.agency_name ASC";
    //         } elseif ($reportType === 'Agency') {
    //             $selectCols = "d.agency_name as department_name, a.agency_name";
    //             $groupBy = "p.project_department_id, p.executing_agency_id";
    //             $orderBy = "d.agency_name ASC, a.agency_name ASC";
    //         } else { // Project
    //             $selectCols = "d.agency_name as department_name, a.agency_name, p.project_title,p.agreement_amount,p.financial_progress";
    //             $groupBy = "p.project_id";
    //             $orderBy = "d.agency_name ASC, a.agency_name ASC, p.project_title ASC";
    //         }

    //      $sqlDemandAndProcess = "SELECT
    //                          $selectCols,
    //                            p.project_department_id,
    //                            p.executing_agency_id,
    //                          COUNT(DISTINCT p.project_id) AS project_count,
    //                          p.project_id,

    //                          /* ===== FINANCIAL PROGRESS AMOUNT (SAFE) ===== */
    //                          SUM(IFNULL(fin.project_financial_amount,0)) AS total_financial_amount,

    //                         /* ============ SANCTIONED AMOUNT (New) ============ */
    //                         SUM(IFNULL(donor_mapping.total_sanctioned, 0)) AS total_sanctioned_amount,

    //                         /* ============ SIMHASTH DEMAND ============ */
    //                         SUM(IFNULL(pwfdp_sum.simhasth_demand, 0)) AS total_demand_amount,

    //                         /* ============ SIMHASTH PROCESS ============ */
    //                            SUM(IFNULL(pwfdp_sum.simhasth_process, 0)) AS total_process_amount,

    //                         /* ============ SIMHASTH PENDING ============ */
    //                             SUM(IFNULL(pwfdp_sum.simhasth_demand, 0) - IFNULL(pwfdp_sum.simhasth_process, 0)) AS total_pending_amount,

    //                         /* ============ SIMHASTH UC AMOUNT ============ */
    //                             SUM(IFNULL(uc_sum.total_uc_amount, 0)) AS total_uc_amount,

    //                         /* ============ SIMHASTH UC COUNT ============ */

    //                             SUM(IFNULL(uc_sum.total_uc_count, 0)) AS total_uc_count


    //                     FROM tbl_project p
    //                     INNER JOIN tbl_user_project up ON up.project_id = p.project_id  -- AND up.user_id = $this->userId  AND up.allowed_status = 1

    //                     LEFT JOIN tbl_agency a ON a.agency_id = p.executing_agency_id

    //                     LEFT JOIN tbl_agency d ON d.agency_id = p.project_department_id

    //                     /* ===== NEW: DONOR MAPPING (SANCTIONED AMOUNT) ===== */
    //                     LEFT JOIN (
    //                         SELECT
    //                             project_id,
    //                             SUM(fund_sanctioned_amount) AS total_sanctioned
    //                         FROM tbl_project_donar_agency_mapping
    //                         GROUP BY project_id
    //                     ) donor_mapping ON donor_mapping.project_id = p.project_id

    //                     /* ===== FINANCIAL PROGRESS CALCULATION (PER PROJECT) ===== */
    //                     LEFT JOIN (
    //                         SELECT
    //                             project_id,
    //                             ROUND(
    //                                 (CAST(REPLACE(agreement_amount, ',', '') AS DECIMAL(18,2))
    //                                 * IFNULL(financial_progress,0)) / 100
    //                             ) AS project_financial_amount
    //                         FROM tbl_project
    //                     ) fin ON fin.project_id = p.project_id


    //                     /* ===== PROJECT WISE DEMAND / PROCESS (SIMHASTH PROJECT FUND) ===== */
    //                     LEFT JOIN (
    //                         SELECT
    //                             project_id,
    //                             SUM(project_demand_amount) AS simhasth_demand,
    //                             SUM(project_process_amount) AS simhasth_process
    //                         FROM tbl_project_wise_fund_demand_process
    //                         WHERE is_deleted = 0
    //                         GROUP BY project_id
    //                     ) pwfdp_sum
    //                         ON pwfdp_sum.project_id = p.project_id

    //                     /* ===== UC (SIMHASTH ONLY) ===== */
    //                     LEFT JOIN (
    //                         SELECT
    //                             project_id,
    //                             SUM(uc_amount) AS total_uc_amount,
    //                             COUNT(id) AS total_uc_count
    //                         FROM tbl_project_agency_uc
    //                         WHERE agency_id = $this->SimhastFundagencyId
    //                         GROUP BY project_id
    //                     ) uc_sum
    //                         ON uc_sum.project_id = p.project_id


    //                     /* OPTIONAL: only Simhasth budget projects */
    //                     WHERE FIND_IN_SET($this->SimhastFundagencyId, p.budget_type) > 0
    //                      GROUP BY $groupBy
    //                      ORDER BY $orderBy
    //                     ";

    //               //  echo $sqlDemandAndProcess;
    //               $DemandAndProcessData = $this->CommonMdl->rawQueryObj($sqlDemandAndProcess);
    //               $data['DemandAndProcessData'] = $DemandAndProcessData;
    //               $data['reportType'] = $reportType;

    //     $this->load->view('project-fund-dashboard/demand_process_uc_data', $data);
    // }



    public function loadDemandProcessUCData()
    {
        $reportType = $this->input->post('report_type');
        $agencyId   = (int)$this->SimhastFundagencyId;
        $userId     = (int)$this->session->userdata('cv_user_id');

        if ($reportType === 'Department') {
            $selectCols = "d.agency_name AS department_name";
            $groupBy    = "base.project_department_id";
            $orderBy    = "d.agency_name ASC";
        } elseif ($reportType === 'Agency') {
            $selectCols = "d.agency_name AS department_name,
                       a.agency_name AS agency_name";
            $groupBy    = "base.project_department_id, base.executing_agency_id";
            $orderBy    = "d.agency_name ASC, a.agency_name ASC";
        } else {
            $selectCols = "d.agency_name    AS department_name,
                       a.agency_name    AS agency_name,
                       p.project_title,
                       MAX(base.agreement_amount)         AS agreement_amount,
                       MAX(base.financial_progress)       AS financial_progress,
                       MAX(base.project_financial_amount) AS project_financial_amount";
            $groupBy    = "base.project_id";
            $orderBy    = "d.agency_name ASC, a.agency_name ASC, p.project_title ASC";
        }

        $sql = "
        SELECT
            $selectCols,
            base.project_department_id,
            base.executing_agency_id,
            COUNT(DISTINCT base.project_id)                             AS project_count,
            SUM(base.project_financial_amount)                          AS total_financial_amount,
            SUM(base.project_la_progress_amount)                        AS total_la_progress_amount,
            SUM(IFNULL(donor_mapping.total_sanctioned, 0))              AS total_sanctioned_amount,
            SUM(IFNULL(pwfdp_sum.simhasth_demand, 0))                   AS total_demand_amount,
            SUM(IFNULL(pwfdp_sum.simhasth_process, 0))                  AS total_process_amount,
            SUM(IFNULL(pwfdp_sum.simhasth_surrender, 0))                AS total_surrender_amount,
            SUM(
                IFNULL(pwfdp_sum.simhasth_demand, 0)
                - IFNULL(pwfdp_sum.simhasth_process, 0)
            )                                                           AS total_pending_amount,
            SUM(IFNULL(uc_sum.total_uc_amount, 0))                      AS total_uc_amount,
            SUM(IFNULL(uc_sum.total_uc_count, 0))                       AS total_uc_count

        FROM (
            SELECT
                p.project_id,
                p.project_department_id,
                p.executing_agency_id,
                p.agreement_amount,
                p.financial_progress,
                p.land_acquisition_amount,
                p.la_progress,
                ROUND(p.fund_disbursed)                                 AS project_financial_amount,
                ROUND(
                    (CAST(REPLACE(IFNULL(p.land_acquisition_amount, 0), ',', '') AS DECIMAL(18,2))
                    * IFNULL(p.la_progress, 0)) / 100
                )                                                       AS project_la_progress_amount
            FROM tbl_project p
            WHERE FIND_IN_SET($agencyId, p.budget_type) > 0
              AND p.is_deleted     = 0
              AND p.project_status  = 1
              AND p.mantri_approval = 1
              AND EXISTS (
                  SELECT 1 FROM tbl_user_project up
                  WHERE up.project_id     = p.project_id
                    AND up.user_id        = $userId
                    AND up.allowed_status = 1
              )
            GROUP BY p.project_id
        ) base

        LEFT JOIN tbl_project p ON p.project_id = base.project_id
        LEFT JOIN tbl_agency  a ON a.agency_id  = base.executing_agency_id
        LEFT JOIN tbl_agency  d ON d.agency_id  = base.project_department_id

        LEFT JOIN (
            SELECT
                project_id,
                SUM(fund_sanctioned_amount) AS total_sanctioned
            FROM tbl_project_donar_agency_mapping
            WHERE tbl_project_donar_agency_mapping.status=1
            GROUP BY project_id
        ) donor_mapping ON donor_mapping.project_id = base.project_id

        LEFT JOIN (
            SELECT
                project_id,
                SUM(project_demand_amount)  AS simhasth_demand,
                SUM(project_process_amount) AS simhasth_process,
                SUM(project_surrender_amount) AS simhasth_surrender
            FROM tbl_project_wise_fund_demand_process
            WHERE is_deleted = 0
            GROUP BY project_id
        ) pwfdp_sum ON pwfdp_sum.project_id = base.project_id

        LEFT JOIN (
            SELECT
                project_id,
                SUM(uc_amount) AS total_uc_amount,
                COUNT(id)      AS total_uc_count
            FROM tbl_project_agency_uc
            WHERE agency_id = $agencyId
            GROUP BY project_id
        ) uc_sum ON uc_sum.project_id = base.project_id

        GROUP BY $groupBy
        ORDER BY $orderBy
        ";

        $data['DemandAndProcessData'] = $this->CommonMdl->rawQueryObj($sql);
        $data['reportType']           = $reportType;

        $this->load->view('project-fund-dashboard/demand_process_uc_data', $data);
    }



    public function projectloadDemandProcessUCData()
    {

        $reportType   = $this->input->post('type');
        $departmentId = $this->input->post('departmentId');
        $agencyId     = $this->input->post('agencyId');

        $whereExtra = '';


        // Department level
        if ($reportType === 'Department' && !empty($departmentId)) {
            $whereExtra .= " AND p.project_department_id = {$departmentId}";
        }

        // Agency level
        if ($reportType === 'agency' && !empty($departmentId) && !empty($agencyId)) {
            $whereExtra .= " AND p.project_department_id = {$departmentId}";
            $whereExtra .= " AND p.executing_agency_id = {$agencyId}";
        }


        $groupBy = "p.project_id";
        $orderBy = "p.project_title ASC";

        $sqlDemandAndProcess = "SELECT
                             d.agency_name as department_name,
                             a.agency_name,
                             p.project_title,
                             COUNT(DISTINCT p.project_id) AS project_count,
                             p.project_id,

                              /* ===== FINANCIAL PROGRESS ===== */
                             SUM(IFNULL(fin.project_financial_amount,0)) AS total_financial_amount,

                              /* ===== Land Acquisition AMOUNT (ALREADY CALCULATED PER PROJECT) ===== */
                              SUM(fin.project_la_progress_amount) AS total_la_progress_amount,

                              /* ============ SANCTIONED AMOUNT (New) ============ */
                            SUM(IFNULL(donor_mapping.total_sanctioned, 0)) AS total_sanctioned_amount,

                            /* ============ SIMHASTH DEMAND ============ */
                            SUM(IFNULL(pwfdp_sum.simhasth_demand, 0)) AS total_demand_amount,

                            -- (IFNULL(pwfdp_sum.simhasth_demand, 0)) AS total_demand_amount,
                            /* ============ SIMHASTH PROCESS ============ */
                               SUM(IFNULL(pwfdp_sum.simhasth_process, 0)) AS total_process_amount,

                            -- (IFNULL(pwfdp_sum.simhasth_process, 0)) AS total_process_amount,
                            /* ============ SIMHASTH PENDING ============ */
                                SUM(IFNULL(pwfdp_sum.simhasth_demand, 0) - IFNULL(pwfdp_sum.simhasth_process, 0)) AS total_pending_amount,

                           -- (IFNULL(pwfdp_sum.simhasth_demand, 0)  - IFNULL(pwfdp_sum.simhasth_process, 0) ) AS total_pending_amount,
                            /* ============ SIMHASTH UC AMOUNT ============ */
                                SUM(IFNULL(uc_sum.total_uc_amount, 0)) AS total_uc_amount,

                            -- IFNULL(uc_sum.total_uc_amount, 0) AS total_uc_amount,
                            /* ============ SIMHASTH UC COUNT ============ */

                                SUM(IFNULL(uc_sum.total_uc_count, 0)) AS total_uc_count

                            -- IFNULL(uc_sum.total_uc_count, 0) AS total_uc_count


                        FROM tbl_project p
                        INNER JOIN tbl_user_project up
                            ON up.project_id = p.project_id
                            AND up.user_id = $this->userId
                            AND up.allowed_status = 1

                        LEFT JOIN tbl_agency a ON a.agency_id = p.executing_agency_id

                        LEFT JOIN tbl_agency d ON d.agency_id = p.project_department_id

                           /* ===== NEW: DONOR MAPPING (SANCTIONED AMOUNT) ===== */
                        LEFT JOIN (
                            SELECT
                                project_id,
                                SUM(fund_sanctioned_amount) AS total_sanctioned
                            FROM tbl_project_donar_agency_mapping
                            WHERE tbl_project_donar_agency_mapping.status = 1
                            GROUP BY project_id
                        ) donor_mapping ON donor_mapping.project_id = p.project_id


                        /* ===== FINANCIAL PROGRESS CALCULATION ===== */
                        LEFT JOIN (
                            SELECT
                                project_id,
                                fund_disbursed AS project_financial_amount,
                                ROUND((CAST(REPLACE(land_acquisition_amount, ',', '') AS DECIMAL(18,2)) * IFNULL(la_progress,0))/100) AS project_la_progress_amount
                            FROM tbl_project
                        ) fin ON fin.project_id = p.project_id


                        /* ===== PROJECT WISE DEMAND / PROCESS (SIMHASTH PROJECT FUND) ===== */
                        LEFT JOIN (
                            SELECT
                                project_id,
                                SUM(project_demand_amount) AS simhasth_demand,
                                SUM(project_process_amount) AS simhasth_process
                            FROM tbl_project_wise_fund_demand_process
                            WHERE is_deleted = 0
                            GROUP BY project_id
                        ) pwfdp_sum
                            ON pwfdp_sum.project_id = p.project_id

                        /* ===== UC (SIMHASTH ONLY) ===== */
                        LEFT JOIN (
                            SELECT
                                project_id,
                                SUM(uc_amount) AS total_uc_amount,
                                COUNT(id) AS total_uc_count
                            FROM tbl_project_agency_uc
                            WHERE agency_id = $this->SimhastFundagencyId
                            GROUP BY project_id
                        ) uc_sum
                            ON uc_sum.project_id = p.project_id

                        /* OPTIONAL: only Simhasth budget projects */
                        WHERE FIND_IN_SET($this->SimhastFundagencyId, p.budget_type) > 0
                        {$whereExtra}
                         GROUP BY $groupBy
                         ORDER BY $orderBy
                        ";


        $DemandAndProcessData = $this->CommonMdl->rawQueryObj($sqlDemandAndProcess);
        $data['DemandAndProcessData'] = $DemandAndProcessData;
        $data['reportType'] = $reportType;

        $this->load->view('project-fund-dashboard/project_demand_process_uc_data', $data);
    }




    public function projectsesanctionedSummaryData()
    {

        $reportType   = $this->input->post('type');
        $departmentId = $this->input->post('departmentId');
        $agencyId     = $this->input->post('agencyId');

        $whereExtra = '';


        // Department level
        if ($reportType === 'Department' && !empty($departmentId)) {
            $whereExtra .= " AND p.project_department_id = {$departmentId}";
        }

        // Agency level
        if ($reportType === 'agency' && !empty($departmentId) && !empty($agencyId)) {
            $whereExtra .= " AND p.project_department_id = {$departmentId}";
            $whereExtra .= " AND p.executing_agency_id = {$agencyId}";
        }

        $sqlFundSunAm = "SELECT
                   p.project_department_id,
                    dept.agency_name                   AS department_name,
                    a.agency_name                      AS agency_name,
                    p.project_title                      AS project_title,
                    COUNT(DISTINCT p.project_id)       AS no_of_projects,
                    IFNULL(SUM(pdam.fund_sanctioned_amount), 0) AS sanctioned_amount
                FROM tbl_project p
                INNER JOIN tbl_project_donar_agency_mapping pdam ON pdam.project_id = p.project_id
                LEFT JOIN tbl_districts d ON d.id = p.project_districts_id
                LEFT JOIN tbl_agency dept ON dept.agency_id = p.project_department_id
                LEFT JOIN tbl_agency a ON a.agency_id = pdam.agency_id
                WHERE p.is_deleted = 0 AND p.project_approval_status = 1   -- Sanctioned projects only
                AND FIND_IN_SET($this->SimhastFundagencyId, p.budget_type) > 0 AND pdam.status=1
                {$whereExtra}
                GROUP BY dept.agency_name, a.agency_name,p.project_title
                ORDER BY  dept.agency_name,a.agency_name,p.project_title";

        $sanctionedSummary = $this->CommonMdl->rawQueryObj($sqlFundSunAm);
        $data['sanctionedSummary'] = $sanctionedSummary;
        $this->load->view('project-fund-dashboard/project_sanctioned_summary', $data);
    }



    public function Utilizationcertificate()
    {


        $whereCondi = '';
        $whereCondi .= ' AND tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $this->userId . ' AND  allowed_status = 1) ';
        $whereCondi .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0";

        $sqlUserProject = "SELECT tbl_project.project_id,tbl_project.project_title FROM tbl_project  WHERE  1  $whereCondi ORDER BY tbl_project.project_title ASC";
        $data['project_data'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

        $data['department_agencies'] =  $this->CommonMdl->getResult('tbl_agency', '*', array(), array('col_name' => 'agency_name', 'order' => 'asc'));

        $this->load->view('project-fund-dashboard/uc-index', $data);
    }
    public function Utilizationcertificatelist()
    {

        $searchType = $this->input->post('searchType');
        $project_id = $this->input->post('project_id');
        $department_id = $this->input->post('department_id');
        $divisional_committee_approval = $this->input->post('divisional_committee_approval');
        $committee_approval = $this->input->post('committee_approval');
        $mantri_approval = $this->input->post('mantri_approval');
        $sfc_efc_psc_approvals = $this->input->post('sfc_efc_psc_approvals');

        $whereCondi = '';
        $whereCondi .= ' AND p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $this->userId . ' AND  allowed_status = 1) ';
        $whereCondi .= " AND p.project_status = 1 AND p.is_deleted = 0";

        $sqlUserProject = "SELECT p.project_id,p.project_title FROM tbl_project p  WHERE  1  $whereCondi ORDER BY p.project_title ASC";
        $data['project_data'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

        if (isset($project_id) && !empty($project_id)) {
            $whereCondi .= " AND p.project_id = $project_id";
        }

        if (!empty($department_id)) {
            $whereCondi .= " AND (p.project_department_id = $department_id OR p.executing_agency_id = $department_id)";
        }

        if ($divisional_committee_approval != '' && $divisional_committee_approval != '--Select--') {
            $whereCondi .= " AND p.division_committee_approval=$divisional_committee_approval";
        }

        if ($committee_approval != '' && $committee_approval != '--Select--') {
            $whereCondi .= " AND p.committee_approval=$committee_approval";
        }

        if ($mantri_approval != '' && $mantri_approval != '--Select--') {
            $whereCondi .= " AND p.mantri_approval=$mantri_approval";
        }

        if ($sfc_efc_psc_approvals != '' && $sfc_efc_psc_approvals != '--Select--') {
            $whereCondi .= " AND p.sfc_efc_psc_approvals=$sfc_efc_psc_approvals";
        }



        $simCond = '';
        $nonSimCond = '';
        $ucCountCond = '';


        if ($searchType == '223') {
            $simCond = "AND agency_id = $this->SimhastFundagencyId";
            $nonSimCond = "AND 1 = 0";
            $ucCountCond = "AND agency_id = $this->SimhastFundagencyId";
        } elseif ($searchType == '0') {
            $simCond = "AND 1 = 0";
            $nonSimCond = "AND agency_id != $this->SimhastFundagencyId";
            $ucCountCond = "AND agency_id != $this->SimhastFundagencyId";
        }

        if ($searchType !== '') {
            // Single line mein operator decide karein
            $op = ($searchType == '223') ? "=" : "!=";

            // Direct string mein condition add karein
            $whereCondi .= " AND p.project_id IN (SELECT project_id FROM tbl_project_donar_agency_mapping WHERE status = 1 and agency_id $op {$this->SimhastFundagencyId})";
        }


        //========================Budgut Type Data Start ========================================

        $sqlBudget = "SELECT
            /* ================= BUDGET TYPE INFO ================= */
            dm.agency_id AS budget_type_id,
            ba.agency_role_id,
            ba.agency_name AS budget_type_name,
            COUNT(DISTINCT p.project_id) AS project_count,

            /* ================= FUND SANCTIONED ================= */
            SUM(IFNULL(dm.total_sanctioned, 0)) AS total_fund_sanctioned,

            /* ================= TOTAL DEMAND (Sim + Non-Sim) ================= */
            SUM(
                IFNULL(sim_data.sim_demand, 0) + IFNULL(non_sim_demand.demand, 0)
            ) AS total_demand,

            /* ================= TOTAL PROCESS (Sim + Non-Sim) ================= */
            SUM(
                IFNULL(sim_data.sim_process, 0) + IFNULL(non_sim_process.process, 0)
            ) AS total_process,

            /* ================= TOTAL UC RELEASED (Sim + Non-Sim) ================= */
            SUM(
                IFNULL(sim_uc.total_uc, 0) + IFNULL(non_sim_uc.total_uc, 0)
            ) AS total_uc_released,

            /* ================= UC COUNT ================= */
            SUM(IFNULL(uc_count.total_uc_count, 0)) AS total_uc_count,
            MAX(uc_count.last_uc_created_on) AS last_uc_date

        FROM tbl_project p

        /* 1. Donor Mapping Join (Budget Type wise grouping ke liye) */
        INNER JOIN (
            SELECT
                project_id,
                agency_id,
                SUM(fund_sanctioned_amount) AS total_sanctioned
            FROM tbl_project_donar_agency_mapping
            WHERE status=1
            GROUP BY project_id, agency_id
        ) dm ON dm.project_id = p.project_id

        /* 2. Budget Agency Name Join */
        LEFT JOIN tbl_agency ba ON ba.agency_id = dm.agency_id

        /* 3. Executing Agency Name Join (Optional) */
        LEFT JOIN tbl_agency a ON a.agency_id = p.executing_agency_id

        /* 4. Demand & Process (Simhasth) */
        LEFT JOIN (
            SELECT
                project_id,
                SUM(project_demand_amount) AS sim_demand,
                SUM(project_process_amount) AS sim_process
            FROM tbl_project_wise_fund_demand_process
            WHERE is_deleted = 0
            GROUP BY project_id
        ) sim_data ON sim_data.project_id = p.project_id

        /* 5. Demand (Non-Simhasth) */
        LEFT JOIN (
            SELECT project_id,
                SUM(CASE WHEN fund_request_type = 1 THEN fund_amount ELSE 0 END) AS demand
            FROM tbl_project_agency_fund_relase
            WHERE 1=1 $nonSimCond
            GROUP BY project_id
        ) non_sim_demand ON non_sim_demand.project_id = p.project_id

        /* 6. Process (Non-Simhasth) */
        LEFT JOIN (
            SELECT project_id,
                SUM(CASE WHEN fund_request_type = 2 THEN fund_amount ELSE 0 END) AS process
            FROM tbl_project_agency_fund_relase
            WHERE 1=1 $nonSimCond
            GROUP BY project_id
        ) non_sim_process ON non_sim_process.project_id = p.project_id

        /* 7. UC (Simhasth) */
        LEFT JOIN (
            SELECT project_id,
                SUM(uc_amount) AS total_uc
            FROM tbl_project_agency_uc
            WHERE 1=1 $simCond
            GROUP BY project_id
        ) sim_uc ON sim_uc.project_id = p.project_id

        /* 8. UC (Non-Simhasth) */
        LEFT JOIN (
            SELECT project_id,
                SUM(uc_amount) AS total_uc
            FROM tbl_project_agency_uc
            WHERE 1=1 $nonSimCond
            GROUP BY project_id
        ) non_sim_uc ON non_sim_uc.project_id = p.project_id

        /* 9. UC COUNT */
        LEFT JOIN (
            SELECT project_id,
                COUNT(id) AS total_uc_count,
                MAX(created_on) AS last_uc_created_on
            FROM tbl_project_agency_uc
            WHERE 1=1 $ucCountCond
            GROUP BY project_id
        ) uc_count ON uc_count.project_id = p.project_id

        WHERE 1 $whereCondi

        /* GROUP BY Budget Type (Agency ID from Mapping Table) */
        GROUP BY dm.agency_id
        ORDER BY ba.agency_name ASC";

        $BudgetTypeData = $this->CommonMdl->rawQueryObj($sqlBudget);

        $finalAgencyList = [];
        $departmentData = [
            'agency_name'   => 'Department Fund',
            'agency_amount' => 0,
            'total_demand'  => 0,
            'total_process' => 0,
            'total_uc'      => 0,
            'project_cnt'   => 0
        ];

        if (!empty($BudgetTypeData)) {
            foreach ($BudgetTypeData as $fundData) {

                $sanctioned = (float)$fundData->total_fund_sanctioned;
                $demand     = (float)$fundData->total_demand;
                $process    = (float)$fundData->total_process;
                $uc         = (float)$fundData->total_uc_released;
                $proj_count = (int)$fundData->project_count;

                if ($fundData->agency_role_id == 4) {
                    // Agar Role ID 4 hai toh saara data 'Department Fund' mein plus(+) karte jao
                    $departmentData['agency_amount'] += $sanctioned;
                    $departmentData['total_demand']  += $demand;
                    $departmentData['total_process'] += $process;
                    $departmentData['total_uc']      += $uc;
                    $departmentData['project_cnt']   += $proj_count;
                } else {
                    // Agar Role ID 4 nahi hai toh individual agency ka data array mein dalo
                    $agencyName = !empty($fundData->budget_type_name) ? $fundData->budget_type_name : "Agency Not Mapped";

                    $finalAgencyList[] = [
                        'agency_name'   => $agencyName,
                        'agency_amount' => $sanctioned,
                        'total_demand'  => $demand,
                        'total_process' => $process,
                        'total_uc'      => $uc,
                        'project_cnt'   => $proj_count
                    ];
                }
            }
        }

        // Last mein: Agar Department ka fund 0 se upar hai, toh usse array ke shuru mein ya aakhir mein add kar do
        if ($departmentData['agency_amount'] > 0 || $departmentData['project_cnt'] > 0) {
            array_unshift($finalAgencyList, $departmentData); // array_unshift se ye sabse upar dikhega
        }

        $data['finalAgencyList'] = $finalAgencyList;

        //========================Budgut Type Data Start ========================================


        $sql = "SELECT  a.agency_name,p.project_id, p.project_title,

                       /* ================= FUND SANCTIONED ================= */
                          IFNULL(donor_mapping.total_sanctioned, 0) AS total_fund_sanctioned,

                        /* ================= DEMAND ================= */
                        (
                            IFNULL(sim_data.sim_demand,0)
                            + IFNULL(non_sim_demand.demand,0)
                        ) AS total_demand,

                        /* ================= PROCESS / RELEASE ================= */
                        (
                            IFNULL(sim_data.sim_process,0)
                            + IFNULL(non_sim_process.process,0)
                        ) AS total_process,

                        /* ================= UC RELEASED ================= */
                        (
                            IFNULL(sim_uc.total_uc,0)
                            + IFNULL(non_sim_uc.total_uc,0)
                        ) AS total_uc_released,

                        /* ================= UC COUNT ================= */
                        IFNULL(uc_count.total_uc_count,0) AS total_uc_count,
                        uc_count.last_uc_created_on AS last_uc_created_on


                    FROM tbl_project p

                    LEFT JOIN tbl_agency a
                        ON a.agency_id = p.executing_agency_id

                    /* ========= FUND SANCTIONED FROM DONOR MAPPING ========= */
                    LEFT JOIN (
                        SELECT
                            project_id,
                            SUM(fund_sanctioned_amount) AS total_sanctioned
                        FROM tbl_project_donar_agency_mapping
                        WHERE status = 1
                        GROUP BY project_id
                    ) donor_mapping ON donor_mapping.project_id = p.project_id


                    /* ========= DEMAND (Simhasth) ========= */
                   LEFT JOIN (
                            SELECT
                                project_id,
                                SUM(project_demand_amount) AS sim_demand,
                                SUM(project_process_amount) AS sim_process
                            FROM tbl_project_wise_fund_demand_process
                            WHERE is_deleted = 0
                            GROUP BY project_id
                        ) sim_data ON sim_data.project_id = p.project_id


                    /* ========= DEMAND (Non-Simhasth) ========= */
                    LEFT JOIN (
                        SELECT project_id,
                            SUM(CASE WHEN fund_request_type = 1 THEN fund_amount ELSE 0 END) AS demand
                        FROM tbl_project_agency_fund_relase
                        WHERE 1=1
                        $nonSimCond
                        GROUP BY project_id
                    ) non_sim_demand ON non_sim_demand.project_id = p.project_id


                    /* ========= PROCESS (Non-Simhasth) ========= */
                    LEFT JOIN (
                        SELECT project_id,
                            SUM(CASE WHEN fund_request_type = 2 THEN fund_amount ELSE 0 END) AS process
                        FROM tbl_project_agency_fund_relase
                        WHERE 1=1
                        $nonSimCond
                        GROUP BY project_id
                    ) non_sim_process ON non_sim_process.project_id = p.project_id


                    /* ========= UC (Simhasth) ========= */
                    LEFT JOIN (
                        SELECT project_id,
                            SUM(uc_amount) AS total_uc
                        FROM tbl_project_agency_uc
                        WHERE 1=1
                        $simCond
                        GROUP BY project_id
                    ) sim_uc ON sim_uc.project_id = p.project_id


                    /* ========= UC (Non-Simhasth) ========= */
                    LEFT JOIN (
                        SELECT project_id,
                            SUM(uc_amount) AS total_uc
                        FROM tbl_project_agency_uc
                        WHERE 1=1
                        $nonSimCond
                        GROUP BY project_id
                    ) non_sim_uc ON non_sim_uc.project_id = p.project_id


                    /* ========= UC COUNT (FILTERED SAME AS AMOUNT) ========= */
                        LEFT JOIN (
                            SELECT project_id,
                                COUNT(id) AS total_uc_count,
                                 MAX(created_on) AS last_uc_created_on
                            FROM tbl_project_agency_uc
                            WHERE 1=1
                            $ucCountCond
                            GROUP BY project_id
                        ) uc_count ON uc_count.project_id = p.project_id
                    WHERE 1 $whereCondi
                    GROUP BY p.project_id
                    ORDER BY a.agency_name, p.project_title
                    ";

        $data['DemandAndProcessData'] = $this->CommonMdl->rawQueryObj($sql);

        $this->load->view('project-fund-dashboard/uc-index-list-ajax', $data);
    }


    public function getModalData()
    {

        $type = $this->input->post('type');

        $whereCondi = '';
        $whereCondi .= ' AND tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $this->userId . ' AND  allowed_status = 1) ';
        $whereCondi .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0";
        $whereCondi .= " AND tbl_project.mantri_approval = 1 ";
        $whereCondi .= " AND FIND_IN_SET($this->SimhastFundagencyId, tbl_project.budget_type) > 0";

        $sqlUserProject = "SELECT tbl_project.project_id,tbl_project.project_title FROM tbl_project  WHERE  1  $whereCondi ORDER BY tbl_project.project_title ASC";
        $data['project_data'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

        // ========================Project Sanction Section=======================================

        if ($type == 'projectSanctionAmount') {
            //  $sqlProjectFundSanctioned = " SELECT  p.project_id, p.project_title,
            //             IFNULL(SUM(dam.fund_sanctioned_amount), 0) AS total_fund_sanctioned
            //                 FROM tbl_project p
            //                 INNER JOIN tbl_user_project up  ON up.project_id = p.project_id
            //                     AND up.user_id = $this->userId  AND up.allowed_status = 1
            //                 LEFT JOIN tbl_project_donar_agency_mapping dam   ON dam.project_id = p.project_id
            //                 where  FIND_IN_SET($this->SimhastFundagencyId, p.budget_type) > 0
            //                 GROUP BY p.project_id";


            $sqlProjectFundSanctioned = "SELECT DISTINCT tbl_project_donar_agency_mapping.project_id as project_cnt, SUM(tbl_project_donar_agency_mapping.fund_sanctioned_amount) as total_fund_sanctioned,tbl_project_donar_agency_mapping.agency_id, tbl_agency.agency_role_id, tbl_agency.agency_name,
                    tbl_project.project_title
			FROM `tbl_project_donar_agency_mapping`
			LEFT JOIN tbl_project ON tbl_project.project_id = tbl_project_donar_agency_mapping.project_id
			LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_project_donar_agency_mapping.agency_id
			WHERE tbl_project.project_status = 1 AND tbl_project_donar_agency_mapping.agency_id > 0 $whereCondi AND tbl_project_donar_agency_mapping.status = 1
            AND tbl_project_donar_agency_mapping.agency_id =$this->SimhastFundagencyId  GROUP BY tbl_project.project_id ";

            $ProjectFundSanctionedAmount = $this->CommonMdl->rawQueryObj($sqlProjectFundSanctioned);
            $data['type'] = $type;
            $data['ProjectFundSanctionedAmount'] = $ProjectFundSanctionedAmount;
        }

        // ========================Project Demand And Raised Section=======================================


        if ($type == 'DemandProcessedProject') {

            $this->db->select("
			    fd.department_id,
				d.agency_name AS department_name,
				fd.executive_agency_id,
				a.agency_name AS fund_rase_department,
				COUNT(fd.id) AS total_demands,
				SUM(fd.demand_amount) AS total_demand_amount,
				SUM(IFNULL(fd.processed_amt,0)) AS total_processed_amount,
                SUM(IFNULL(fd.surrender_amt,0)) AS total_Surrender_amount,
				(SUM(fd.demand_amount) - SUM(IFNULL(fd.processed_amt,0))) AS pending_amount,
				COUNT(DISTINCT fd.executive_agency_id) AS total_agencies
			");
            $this->db->from("tbl_fund_demand fd");
            $this->db->join("tbl_agency d", "fd.requesting_from_department = d.agency_id", "left");
            $this->db->join("tbl_agency a", "fd.department_id = a.agency_id", "left");
            $this->db->where("fd.is_deleted", 0);
            $this->db->where("fd.project_amount_type", 1);

            $this->db->group_by("fd.department_id");
            $query = $this->db->get();

            $ProjectDPAmount = $query->result_array();
            $data['type'] = $type;
            $data['ProjectDPAmount'] = $ProjectDPAmount;
        }


         if ($type == 'DemandProcessedLA') {

            $this->db->select("
			    fd.department_id,
				d.agency_name AS department_name,
				fd.executive_agency_id,
				a.agency_name AS fund_rase_department,
				COUNT(fd.id) AS total_demands,
				SUM(fd.demand_amount) AS total_demand_amount,
				SUM(IFNULL(fd.processed_amt,0)) AS total_processed_amount,
				SUM(IFNULL(fd.surrender_amt,0)) AS total_Surrender_amount,
				(SUM(fd.demand_amount) - SUM(IFNULL(fd.processed_amt,0))) AS pending_amount,
				COUNT(DISTINCT fd.executive_agency_id) AS total_agencies
			");
            $this->db->from("tbl_fund_demand fd");
            $this->db->join("tbl_agency d", "fd.requesting_from_department = d.agency_id", "left");
            $this->db->join("tbl_agency a", "fd.department_id = a.agency_id", "left");
            $this->db->where("fd.is_deleted", 0);
            $this->db->where("fd.project_amount_type", 2);

            $this->db->group_by("fd.department_id");
            $query = $this->db->get();

            $ProjectDPAmount = $query->result_array();
            $data['type'] = $type;
            $data['ProjectDPAmount'] = $ProjectDPAmount;
        }

        // ========================Project Utilization Certificate Section=======================================

        if ($type == 'UtilizationCertificate') {

            $sqlProjectUC = "SELECT  p.project_id,p.project_title,IFNULL(SUM(uc.uc_amount), 0) AS total_uc_amount ,COUNT(uc.id) AS total_uc_uploaded
                            FROM tbl_project p
                            INNER JOIN tbl_user_project up ON up.project_id = p.project_id AND up.user_id = $this->userId  AND up.allowed_status = 1
                            LEFT JOIN tbl_project_agency_uc uc ON uc.project_id = p.project_id AND uc.status = 1
                             WHERE  FIND_IN_SET($this->SimhastFundagencyId, p.budget_type) > 0
                            GROUP BY p.project_id";

            $ProjectUCAmount = $this->CommonMdl->rawQueryObj($sqlProjectUC);
            $data['type'] = $type;
            $data['ProjectUCAmount'] = $ProjectUCAmount;
        }


        // ========================FinancialProgress Section=======================================

        if ($type == 'FinancialProgress') {

            $sqlProjectFP = "SELECT
                        p.project_id,
                        p.project_title,
                        IFNULL(SUM(p.fund_disbursed), 0) AS fund_disbursed,
                        IFNULL(SUM(p.agreement_amount), 0) AS agreement_amount,
                        IFNULL(dam.total_sanctioned, 0) AS total_fund_sanctioned_amount
                    FROM tbl_project p
                    INNER JOIN tbl_user_project up
                        ON up.project_id = p.project_id
                        AND up.user_id = $this->userId
                        AND up.allowed_status = 1
                    /* Mapping table ko subquery ke saath join kar rahe hain taaki calculation accurate rahe */
                    LEFT JOIN (
                        SELECT project_id, SUM(fund_sanctioned_amount) AS total_sanctioned
                        FROM tbl_project_donar_agency_mapping
                        WHERE status=1
                        GROUP BY project_id
                    ) dam ON dam.project_id = p.project_id
                    WHERE FIND_IN_SET($this->SimhastFundagencyId, p.budget_type) > 0
                    GROUP BY p.project_id;";

            $ProjectFPAmount = $this->CommonMdl->rawQueryObj($sqlProjectFP);
            $data['type'] = $type;
            $data['ProjectFPAmount'] = $ProjectFPAmount;
        }

        $this->load->view('project-fund-dashboard/modalpopup', $data);
    }


    public function getProjectWiseUCDetails()
    {
        $projectId = $this->input->post('projectId');

        $sqlProjectDetails = "SELECT  p.project_id,p.project_title, dept.agency_name AS department_name,a.agency_name AS agency_name
                                     FROM tbl_project p
                                     JOIN tbl_agency dept ON dept.agency_id = p.project_department_id
                                     JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
                                     WHERE  p.project_id = $projectId";

        $ProjectDetailsData = $this->CommonMdl->SinglerawQueryObj($sqlProjectDetails);


        $sqlProjectUC = "SELECT  p.project_id,p.project_title,uc.uc_amount,uc.remark,uc.uc_date,uc.uc_document,uc.remark
                            FROM tbl_project p
                            INNER JOIN tbl_user_project up ON up.project_id = p.project_id AND up.user_id = $this->userId  AND up.allowed_status = 1
                            LEFT JOIN tbl_project_agency_uc uc ON uc.project_id = p.project_id AND uc.status = 1
                             WHERE  uc.project_id = $projectId AND uc.agency_id = $this->SimhastFundagencyId";

        $ProjectUCData = $this->CommonMdl->rawQueryObj($sqlProjectUC);
        $data['ProjectUCData'] = $ProjectUCData;
        $data['ProjectDetailsData'] = $ProjectDetailsData;
        $this->load->view('project-fund-dashboard/uc_details_modal', $data);
    }
}
