<?php

use Mpdf\Tag\Em;

defined('BASEPATH') or exit('No direct script access allowed');

class ProjectRankingController extends MY_Controller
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

    public function agencyDetails($agencyId)
    {
        $agency = $this->db
            ->select('agency_name')
            ->where('agency_id', $agencyId)
            ->where('agency_status', 1)
            ->get('tbl_agency')
            ->row_array();

        if (!$agency) {
            show_404();
        }
        $proj = $this->db
            ->where('executing_agency_id', $agencyId)
            ->where('is_deleted', 0)
            ->get('tbl_project')
            ->result();

        //Show Cause
        $latestScn = "
            SELECT s1.*
            FROM tbl_scn s1
            JOIN (
                SELECT project_id, MAX(id) AS max_id
                FROM tbl_scn
                GROUP BY project_id
            ) s2 
            ON s1.project_id = s2.project_id
            AND s1.id = s2.max_id
        ";


        $projects = $this->db
            ->select('
                p.project_id,
                p.project_title,
                p.dpr_status,
                p.pro_start_date,
                p.technical_sanction,p.technical_sanction_date,
                p.administrative_sanction,p.administrative_sanction_date,
                p.tender_successful,
                p.technical_evaluation,p.technical_evaluation_date,
                p.financial_evaluation,p.financial_evaluation_date,
                p.financial_sanction,p.financial_sanction_date,
                p.loi_issued,p.loi_date,
                p.agreement_signed,p.agreement_date,
                p.work_order_issued,p.work_order_issued_date,

                p.physical_progress,
                p.requiredPhysicalPercentage,
                p.is_noc_dependency_requried AS noc_required,
                
                MAX(d.design_drawing_status) as design_drawing_status,
                MAX(r.updated_on) AS last_remark_date,
                
                MAX(
                    CASE 
                        WHEN plm.location_file_type = "KML" THEN 1 
                        ELSE 0 
                    END
                ) AS kml_uploaded,
                
            ', FALSE)
            ->from('tbl_project p')
            ->join(
                'tbl_project_design_drawing d',
                'd.project_id = p.project_id',
                'left'
            )
            ->join(
                'tbl_project_remark r',
                'r.fk_project_id = p.project_id',
                'left'
            )
            ->join('tbl_project_location_mapping plm', 'plm.project_id = p.project_id', 'left')

            ->where('p.executing_agency_id', $agencyId)
            ->where('p.is_deleted', 0)
            ->group_by('p.project_id')
            ->order_by('p.project_title', 'ASC')
            ->get()
            ->result_array();

        // ================== NOC DATA MAP ==================
        $nocRows = $this->db
            ->select('
                p.project_id,
                p.is_noc_dependency_requried,
                COUNT(n.id) as total_noc,
                SUM(CASE WHEN n.noc_status = 1 THEN 1 ELSE 0 END) as completed_noc
            ')
            ->from('tbl_project p')
            ->join('tbl_project_noc n', 'n.project_id = p.project_id', 'left')
            ->where('p.executing_agency_id', $agencyId)
            ->where('p.is_deleted', 0)
            ->group_by('p.project_id')
            ->get()
            ->result_array();

        $nocMap = [];
        foreach ($nocRows as $r) {
            $nocMap[$r['project_id']] = $r;
        }
        // physical progress withi 8 days, 8-15 days, morethan 15 days
        $progressRows = $this->db
            ->select('t1.project_id, t1.actual_progress, t1.expected_progress, t1.progress_date')
            ->from('tbl_project_progress t1')
            ->join(
                '(SELECT project_id, MAX(progress_date) AS max_date 
                    FROM tbl_project_progress 
                    GROUP BY project_id) t2',
                't1.project_id = t2.project_id AND t1.progress_date = t2.max_date'
            )
            ->get()
            ->result_array();

        $progressMap = [];
        foreach ($progressRows as $row) {
            $progressMap[$row['project_id']] = $row;
        }

        // 1️⃣ PPC approval status map
        $ppcApprovalMap = [];

        $ppcApprovals = $this->db
            ->select('project_id, project_plan_status')
            ->get('tbl_project_plan_approval')
            ->result_array();

        foreach ($ppcApprovals as $row) {
            $ppcApprovalMap[$row['project_id']] = $row['project_plan_status'];
        }

        //photo
        $photoRows = $this->db
            ->select('t1.project_id, t1.created_on')
            ->from('tbl_project_photo t1')
            ->join(
                '(SELECT project_id, MAX(id) AS max_id
                    FROM tbl_project_photo
                    WHERE is_deleted = 0
                    GROUP BY project_id) t2',
                't1.project_id = t2.project_id AND t1.id = t2.max_id',
                'left'
            )
            ->get()
            ->result_array();


        $photoMap = [];
        foreach ($photoRows as $row) {
            $photoMap[$row['project_id']] = $row;
        }

        $this->load->helper('wo');
        $this->load->helper('inspection');
        $this->load->helper('showcause');
        $this->load->helper('bhoomipoojan');
        $this->load->helper('uc');
        $this->load->helper('field_testing');
        $this->load->helper('invoice');

        $totalProjects = count($projects);
        $photoUploadeMaxMarks = 20;
        $photoTotalReceived = 0;
        $ucTotalReceived = 0;
        //Inspection
        $inspectionMaxMarks = 20;
        $inspectionPerProject = $totalProjects > 0
            ? round($inspectionMaxMarks / $totalProjects, 3)
            : 0;
        $photoUploadedPerProject = $totalProjects > 0
            ? round($photoUploadeMaxMarks / $totalProjects, 3)
            : 0;

        $showCauseMaxMarks = 20;

        $showCausePerProject = $totalProjects > 0
            ? round($showCauseMaxMarks / $totalProjects, 3)
            : 0;

        $bhoomiMaxMarks = 20;
        $bhoomiPerProject = $totalProjects > 0
            ? round($bhoomiMaxMarks / $totalProjects, 3)
            : 0;
        $lokarpanMaxMarks = 20;
        $lokarpanPerProject = $totalProjects > 0
            ? round($lokarpanMaxMarks / $totalProjects, 3)
            : 0;

        $manPowerMaxMarks = 25;
        $manPowerPerProject = $totalProjects > 0
            ? round($manPowerMaxMarks / $totalProjects, 3)
            : 0;

        $ucUploadMaxMarks = 20;
        $ucUploadPerProject = $totalProjects > 0
            ? round($ucUploadMaxMarks / $totalProjects, 3)
            : 0;

        $fieldTestingMaxMarks = 20;
        $fieldTestingPerProject = $totalProjects > 0
            ? round($fieldTestingMaxMarks / $totalProjects, 3)
            : 0;

        $invoiceMaxMarks = 20;
        $invoicePerProject = $totalProjects > 0
            ? round($invoiceMaxMarks / $totalProjects, 3)
            : 0;

        $docUploadMaxMarks = 50;
        /* ================= DOCUMENT PRE-CALCULATION ================= */

        $docSummaryMap = [];
        $docEligibleProjectCount = 0;

        foreach ($projects as $proj) {
            $doc = $this->getDocumentUploadSummary($proj['project_id']);
            $docSummaryMap[$proj['project_id']] = $doc;

            // Count ONLY projects where documents are required
            if ($doc['total'] > 0) {
                $docEligibleProjectCount++;
            }
        }

        $docUploadPerProject = ($docEligibleProjectCount > 0)
            ? round($docUploadMaxMarks / $docEligibleProjectCount, 2)
            : 0;


        $showCauseTotalReceived = 0;

        $dprMaxMarks = 40;
        $techMaxMarks = 20;
        $adminstrativeMaxMarks  = 30;
        $tenderFloatedMaxMarks = 100;
        $techEvaluationMaxMarks = 30;
        $finanEvaMaxMarks = 30;
        $finanSancMaxMarks = 30;
        $tenderSuccessMaxMarks = 10;
        $lioMaxMarks = 20;
        $agreementMaxMarks = 20;
        $woiMaxMarks = 20;

        $designDrawingMaxMarks = 20;
        $ppcMaxMarks = 25;

        $physicalMaxMarks = 250;
        $physicalDaysMaxMarks = 50;
        $nocMaxMarks = 20;
        $remarkMaxMarks = 25;
        $kmlMaxMarks = 25;


        $kmlPerProject = $totalProjects > 0
            ? round($kmlMaxMarks / $totalProjects, 3)
            : 0;

        $dprPerProject = $totalProjects > 0
            ? round($dprMaxMarks / $totalProjects, 3)
            : 0;

        $techPerProject = $totalProjects > 0
            ? round($techMaxMarks / $totalProjects, 3)
            : 0;

        $adminsPerProject = $totalProjects > 0
            ? round($adminstrativeMaxMarks / $totalProjects, 3)
            : 0;

        $tenderFloatedPerProject = $totalProjects > 0
            ? round($tenderFloatedMaxMarks / $totalProjects, 3)
            : 0;

        $techEvPerProject = $totalProjects > 0
            ? round($techEvaluationMaxMarks / $totalProjects, 3)
            : 0;

        $finaEvPerProject = $totalProjects > 0
            ? round($finanEvaMaxMarks / $totalProjects, 3)
            : 0;

        $finaSancPerProject = $totalProjects > 0
            ? round($finanSancMaxMarks / $totalProjects, 3)
            : 0;

        $tenderSucPerProject = $totalProjects > 0
            ? round($tenderSuccessMaxMarks / $totalProjects, 3)
            : 0;

        $lioPerProject = $totalProjects > 0
            ? round($lioMaxMarks / $totalProjects, 3)
            : 0;

        $agreePerProject = $totalProjects > 0
            ? round($agreementMaxMarks / $totalProjects, 3)
            : 0;
        $woiPerProject = $totalProjects > 0
            ? round($woiMaxMarks / $totalProjects, 3)
            : 0;

        $designDrawingPerProject = $totalProjects > 0
            ? round($designDrawingMaxMarks / $totalProjects, 3)
            : 0;

        $ppcPerProject = $totalProjects > 0
            ? round($ppcMaxMarks / $totalProjects, 3)
            : 0;


        $physicalPerProject = $totalProjects > 0
            ? round($physicalMaxMarks / $totalProjects, 3)
            : 0;

        $physicalDaysPerProject = $totalProjects > 0
            ? round($physicalDaysMaxMarks / $totalProjects, 3)
            : 0;
        $nocPerProject = $totalProjects > 0
            ? round($nocMaxMarks / $totalProjects, 3)
            : 0;

        $remarkPerProject = $totalProjects > 0
            ? round($remarkMaxMarks / $totalProjects, 3)
            : 0;
        foreach ($projects as &$p) {

            // Project plan created or not (Yes / No)
            $p['ppc_created'] = isProjectPlanReady($p['project_id']);

            // Verified or not (1 / 0)
            $p['ppc_verified'] = $ppcApprovalMap[$p['project_id']] ?? 0;

            // Status
            $p['physical_status'] = ($p['ppc_created'] === 'Yes')
                ? 'Created'
                : 'Not Created';

            // Actual Physical Progress
            $p['physical_actual'] = (float)($p['physical_progress'] ?? 0);

            // Expected Physical Progress
            $p['physical_expected'] = (float)($p['requiredPhysicalPercentage'] ?? 0);

            // Actual / Expected Ratio
            if ($p['physical_expected'] > 0) {
                $p['physical_ratio'] = round(
                    $p['physical_actual'] / $p['physical_expected'],
                    2
                );
            } else {
                $p['physical_ratio'] = 0;
            }

            // Physical progress based on days
            if ($p['ppc_created'] === 'No') {

                $p['physical_days_status'] = 'Not Applicable (Plan not created)';
                $p['physical_days']        = null;
            } else {

                if (!empty($progressMap[$p['project_id']]) && !empty($p['work_order_issued_date'])) {

                    $progressDate = $progressMap[$p['project_id']]['progress_date'];
                    $startDate    = $p['work_order_issued_date'];

                    $days = (strtotime($progressDate) - strtotime($startDate)) / 86400;
                    $days = (int)$days;

                    $p['physical_days'] = $days;

                    if ($days <= 8) {
                        $p['physical_days_status'] = 'Updated Within 8 Days';
                    } elseif ($days <= 15) {
                        $p['physical_days_status'] = 'Updated 8-15 Days';
                    } else {
                        $p['physical_days_status'] = 'Updated More than 15 Days';
                    }
                } else {

                    $p['physical_days_status'] = 'Not Updated';
                    $p['physical_days']        = null;
                }


                $p['photo_date'] = null;
                $photoDate = $photoMap[$p['project_id']]['created_on'] ?? null;
                $p['photo_date'] = $photoDate;

                $photoTotalReceived += woPhotoMarksReceived(
                    $p['work_order_issued'],
                    $photoDate,
                    $photoUploadedPerProject
                );
            }
            /* ===================== NOC LOGIC ===================== */

            $noc = $nocMap[$p['project_id']] ?? null;

            // Default values
            $p['noc_status']     = 'Not Created';
            $p['noc_total']      = 0;
            $p['noc_pending']    = 0;
            $p['noc_completed']  = 0;
            $p['noc_ratio']      = 0;

            // Case 1: Not Required 
            if ((int)$p['noc_required'] == 1) {

                $p['noc_status']    = 'Not Required';
                $p['noc_ratio']     = 1;
                $p['noc_total']     = 0;
                $p['noc_pending']   = 0;
                $p['noc_completed'] = 0;
            } else {

                // Required but no NOC created
                if (empty($noc) || (int)$noc['total_noc'] == 0) {

                    $p['noc_status'] = 'Not Created';
                } else {

                    $total     = (int)$noc['total_noc'];
                    $completed = (int)$noc['completed_noc'];
                    $pending   = $total - $completed;

                    $p['noc_total']     = $total;
                    $p['noc_completed'] = $completed;
                    $p['noc_pending']   = $pending;

                    if ($pending === 0) {
                        $p['noc_status'] = 'Completed';
                        $p['noc_ratio']  = 1;
                    } else {
                        $p['noc_status'] = 'Created';
                        $p['noc_ratio']  = round($completed / $total, 8);
                    }
                }
            }
            /* ===================== INSPECTION LOGIC ===================== */

            // 🔹 EXACTLY LIKE YOU SAID – loop ke andar
            $atr = getProjectATRSummaryData($p['project_id']);

            // Status text (like dprStatusText)
            $p['inspection_status'] = inspectionStatusText($atr);

            // Marks received (like dprMarksReceived)
            $p['inspection_marks_received'] = inspectionMarksReceived(
                $atr,
                $inspectionPerProject
            );

            // Row class (optional – like dprRowClass)
            $p['inspection_row_class'] = inspectionRowClass($atr);

            // ================= SHOW CAUSE LOGIC =================
            $scn = $this->db
                ->select('scn_response_status')
                ->from('tbl_scn')
                ->where('project_id', $p['project_id'])
                ->order_by('id', 'DESC')
                ->limit(1)
                ->get()
                ->row_array();

            // NULL = Not Issued
            $p['scn_response_status'] = $scn['scn_response_status'] ?? null;
            //BumiPoojan & Lokarpan
            $bhoomi = $this->db
                ->select('status')
                ->where('project_id', $p['project_id'])
                ->where('event_type', 1)   // Bhoomipoojan
                ->where('is_deleted', 0)
                ->order_by('id', 'DESC')
                ->limit(1)
                ->get('tbl_project_bhoomipoojan_records')
                ->row_array();

            if (empty($bhoomi)) {
                $p['bhoomi_status'] = 'no_marked';
                $p['bhoomi_marks_received'] = 0;
            } elseif ((int)$bhoomi['status'] === 2) {
                $p['bhoomi_status'] = 'completed';
                $p['bhoomi_marks_received'] = $bhoomiPerProject;
            } else {
                $p['bhoomi_status'] = 'pending';
                $p['bhoomi_marks_received'] = round($bhoomiPerProject / 2, 3);
            }

            $lokarpan = $this->db
                ->select('status')
                ->where('project_id', $p['project_id'])
                ->where('event_type', 2)   // Lokarpan
                ->where('is_deleted', 0)
                ->order_by('id', 'DESC')
                ->limit(1)
                ->get('tbl_project_bhoomipoojan_records')
                ->row_array();

            if (empty($lokarpan)) {
                $p['lokarpan_status'] = 'no_marked';
                $p['lokarpan_marks_received'] = 0;
            } elseif ((int)$lokarpan['status'] === 2) {
                $p['lokarpan_status'] = 'completed';
                $p['lokarpan_marks_received'] = $lokarpanPerProject;
            } else {
                $p['lokarpan_status'] = 'pending';
                $p['lokarpan_marks_received'] = round($lokarpanPerProject / 2, 3);
            }
            // ================= MANPOWER & MACHINERY =================
            $manpower = $this->db
                ->select('manpower_machinery_date')
                ->where('project_id', $p['project_id'])
                ->order_by('manpower_machinery_date', 'DESC')
                ->limit(1)
                ->get('tbl_project_manpower_machinery')
                ->row_array();

            $lastDate = $manpower['manpower_machinery_date'] ?? null;

            // Status text
            $lastDate = $manpower['manpower_machinery_date'] ?? null;

            $p['manpower_status_text']   = manpowerMachineryStatusText($lastDate);
            $p['manpower_marks_received'] = manpowerMachineryMarksReceived(
                $lastDate,
                $manPowerPerProject
            );
            $p['manpower_row_class']     = manpowerMachineryRowClass($lastDate);
            // UC Uploaded
            $projectFinance = $this->db
                ->select('
                    f.project_id,
                    f.total_fund_sanctioned,
                    COALESCE(u.total_uc_uploaded, 0) AS total_uc_uploaded
                ')
                ->from('(
                    SELECT project_id, SUM(fund_sanctioned_amount) AS total_fund_sanctioned
                    FROM tbl_project_donar_agency_mapping
                    WHERE project_id = ' . $this->db->escape($p['project_id']) . '
                    GROUP BY project_id
                ) f')
                ->join('(
                    SELECT project_id, SUM(uc_amount) AS total_uc_uploaded
                    FROM tbl_project_agency_uc
                    WHERE status = 1
                    GROUP BY project_id
                ) u', 'u.project_id = f.project_id', 'left')
                ->get()
                ->row_array();

            if (empty($projectFinance)) {
                $projectFinance = [
                    'total_fund_sanctioned' => 0,
                    'total_uc_uploaded'    => 0
                ];
            }

            $p['total_fund_sanctioned'] = $projectFinance['total_fund_sanctioned'];
            $p['total_uc_uploaded']    = $projectFinance['total_uc_uploaded'];

            $p['marksReceived'] = ucUploadMarksReceived(
                $p['total_fund_sanctioned'],
                $p['total_uc_uploaded'],
                $ucUploadPerProject
            );

            $p['uc_status_text'] = ucUploadStatusText(
                $p['total_fund_sanctioned'],
                $p['total_uc_uploaded']
            );

            $p['uc_row_class'] = ucUploadRowClass(
                $p['total_fund_sanctioned'],
                $p['total_uc_uploaded']
            );

            $ucTotalReceived += $p['marksReceived'];
            //field Testing
            $latestTesting = getLatestFieldTesting($this, $p['project_id']);

            // assign INSIDE $p
            $p['field_testing_status'] = fieldTestingStatusText($latestTesting);

            $p['field_testing_marks'] = fieldTestingMarksReceived(
                $latestTesting,
                $fieldTestingPerProject
            );
            $p['field_testing_class']  = fieldTestingRowClass($latestTesting);
            //Invoice Raised

            $invoiceCounts = getInvoiceCounts($this, $p['project_id']);

            $p['invoice_raised']    = $invoiceCounts['invoice_raised'];
            $p['invoice_processed'] = $invoiceCounts['invoice_processed'];

            // Status
            $p['invoice_status'] = invoiceStatusText($p['invoice_raised']);

            // Ratio
            $p['invoice_ratio'] = invoiceProcessedRatio(
                $p['invoice_raised'],
                $p['invoice_processed']
            );

            // Marks received
            $p['invoice_marks_received'] = invoiceMarksReceived(
                $p['invoice_raised'],
                $p['invoice_processed'],
                $invoicePerProject
            );

            // Row class
            $p['invoice_row_class'] = invoiceStatusRowClass(
                $p['invoice_raised'],
                $p['invoice_processed']
            );

            /* ================= DOCUMENT UPLOADED LOGIC ================= */
            $doc = $docSummaryMap[$p['project_id']];

            $p['doc_total']    = $doc['total'];
            $p['doc_uploaded'] = $doc['uploaded'];
            $p['doc_pending']  = $doc['pending'];
            $p['doc_ratio']    = $doc['ratio'];

            /* Status text */
            if ($doc['total'] == 0) {
                $p['doc_status'] = 'Not Required';
            } elseif ($doc['uploaded'] == 0) {
                $p['doc_status'] = 'Not Uploaded';
            } elseif ($doc['uploaded'] == $doc['total']) {
                $p['doc_status'] = 'Uploaded';
            } else {
                $p['doc_status'] = 'Partially Uploaded';
            }

            /* Optional: Marks (if needed) */
            $p['doc_marks_received'] = round(
                $docUploadPerProject * $p['doc_ratio'],
                2
            );

            /* Optional: Row class */
            if ($p['doc_ratio'] == 1) {
                $p['doc_row_class'] = 'table-success';
            } elseif ($p['doc_ratio'] > 0) {
                $p['doc_row_class'] = 'table-warning';
            } else {
                $p['doc_row_class'] = 'table-danger';
            }

            $projectMaxMarks = 0;
            $projectReceivedMarks = 0;

            // 1. DPR Completed
            $projectMaxMarks += $dprPerProject;
            if (
                $p['dpr_status'] == 4 || $p['dpr_status'] == 3 ||
                ($p['dpr_status'] == 2 && !empty($p['pro_start_date']))
            ) {
                $projectReceivedMarks += $dprPerProject;
            }

            // 2. Technical Sanction
            $projectMaxMarks += $techPerProject;
            if (
                $p['technical_sanction'] == 3 ||
                ($p['technical_sanction'] == 1 && !empty($p['technical_sanction_date']))
            ) {
                $projectReceivedMarks += $techPerProject;
            }

            // 3. Administrative Sanction
            $projectMaxMarks += $adminsPerProject;
            if (
                $p['administrative_sanction'] == 3 ||
                ($p['administrative_sanction'] == 1 && !empty($p['administrative_sanction_date']))
            ) {
                $projectReceivedMarks += $adminsPerProject;
            }

            // 4. Tender Floated
            $projectMaxMarks += $tenderFloatedPerProject;
            if ($p['tender_successful'] == 1) {
                $projectReceivedMarks += $tenderFloatedPerProject;
            }

            // 5. Technical Evaluation
            $projectMaxMarks += $techEvPerProject;
            if ($p['technical_evaluation'] == 1 && !empty($p['technical_evaluation_date'])) {
                $projectReceivedMarks += $techEvPerProject;
            }
            $finanEvPerProject = $totalProjects > 0? round($finanEvaMaxMarks / $totalProjects, 3): 0;

            // 6. Financial Evaluation
            $projectMaxMarks += $finanEvPerProject;
            if ($p['financial_evaluation'] == 1 && !empty($p['financial_evaluation_date'])) {
                $projectReceivedMarks += $finanEvPerProject;
            }
            
            // 7. Financial Sanction
            $projectMaxMarks += $finaSancPerProject;
            if ($p['financial_sanction'] == 1 && !empty($p['financial_sanction_date'])) {
                $projectReceivedMarks += $finaSancPerProject;
            }

            // 8. Tender Successful
            $projectMaxMarks += $tenderSucPerProject;
            if ($p['tender_successful'] == 1) {
                $projectReceivedMarks += $tenderSucPerProject;
            }

            // 9. LOI Issued
            $projectMaxMarks += $lioPerProject;
            if ($p['loi_issued'] == 1 && !empty($p['loi_date'])) {
                $projectReceivedMarks += $lioPerProject;
            }

            // 10. Agreement Signed
            $projectMaxMarks += $agreePerProject;
            if ($p['agreement_signed'] == 1 && !empty($p['agreement_date'])) {
                $projectReceivedMarks += $agreePerProject;
            }

            // 11. Work Order Issued
            $projectMaxMarks += $woiPerProject;
            if ($p['work_order_issued'] == 1 && !empty($p['work_order_issued_date'])) {
                $projectReceivedMarks += $woiPerProject;
            }

            // 12. Design Drawing
            $projectMaxMarks += $designDrawingPerProject;
            if ($p['design_drawing_status'] == 2) {
                $projectReceivedMarks += $designDrawingPerProject;
            }

            // 13. PPC
            $projectMaxMarks += $ppcPerProject;
            $ppcCreated = isProjectPlanReady($p['project_id']);
            $ppcVerified = $ppcApprovalMap[$p['project_id']] ?? 0;
            if ($p['work_order_issued'] == 1 && $ppcCreated === 'Yes' && $ppcVerified == 1) {
                $projectReceivedMarks += $ppcPerProject;
            }

            // 14. Physical Progress
            $projectMaxMarks += $physicalPerProject;
            if ($p['ppc_created'] === 'Yes') {
                $physicalActual = (float)($p['physical_progress'] ?? 0);
                $physicalExpected = (float)($p['requiredPhysicalPercentage'] ?? 0);
                if ($physicalExpected > 0) {
                    $physicalRatio = min($physicalActual / $physicalExpected, 1);
                    $projectReceivedMarks += round($physicalPerProject * $physicalRatio, 2);
                }
            }

            // 15. Physical Days
            $projectMaxMarks += $physicalDaysPerProject;
            if (
                $p['ppc_created'] === 'Yes' && !empty($progressMap[$p['project_id']]) &&
                !empty($p['work_order_issued_date'])
            ) {
                $progressDate = $progressMap[$p['project_id']]['progress_date'];
                $startDate = $p['work_order_issued_date'];
                $days = (strtotime($progressDate) - strtotime($startDate)) / 86400;
                if ($days <= 8) {
                    $projectReceivedMarks += $physicalDaysPerProject;
                } elseif ($days <= 15) {
                    $projectReceivedMarks += round($physicalDaysPerProject * 0.5, 2);
                } elseif ($days > 15) {
                    $projectReceivedMarks += round($physicalDaysPerProject * 0.25, 2);
                }
            }

            // 16. Photo Uploaded
            $projectMaxMarks += $photoUploadedPerProject;
            if ($p['work_order_issued'] == 1) {
                $photoDate = $photoMap[$p['project_id']]['created_on'] ?? null;
                if (!empty($photoDate)) {
                    $days = (strtotime(date('Y-m-d')) - strtotime($photoDate)) / 86400;
                    if ($days <= 8) {
                        $projectReceivedMarks += $photoUploadedPerProject;
                    } else {
                        $projectReceivedMarks += round($photoUploadedPerProject / 2, 2);
                    }
                }
            }

            // 17. NOC
            $projectMaxMarks += $nocPerProject;
            $noc = $nocMap[$p['project_id']] ?? null;
            if ((int)$p['noc_required'] == 0) {
                // Not required
                $projectReceivedMarks += $nocPerProject;
            } elseif (!empty($noc) && (int)$noc['total_noc'] > 0) {
                $total = (int)$noc['total_noc'];
                $completed = (int)$noc['completed_noc'];
                if ($completed === $total) {
                    $projectReceivedMarks += $nocPerProject;
                } else {
                    $ratio = $completed / $total;
                    $projectReceivedMarks += round($nocPerProject * $ratio, 2);
                }
            }

            // 18. Remarks
            $projectMaxMarks += $remarkPerProject;
            if (!empty($p['last_remark_date'])) {
                $days = floor((time() - strtotime($p['last_remark_date'])) / 86400);
                if ($days <= 8) {
                    $projectReceivedMarks += $remarkPerProject;
                }
            }

            // 19. KML
            $projectMaxMarks += $kmlPerProject;
            if ((int)$p['kml_uploaded'] === 1) {
                $projectReceivedMarks += $kmlPerProject;
            }

            // 20. Inspection
            $projectMaxMarks += $inspectionPerProject;
            $projectReceivedMarks += ($p['inspection_marks_received'] ?? 0);

            // 21. Show Cause
            $projectMaxMarks += $showCausePerProject;
            $scnStatus = $p['scn_response_status'] ?? null;
            if ($scnStatus === null || (int)$scnStatus === 1) {
                $projectReceivedMarks += $showCausePerProject;
            }

            // 22. Invoice
            $projectMaxMarks += $invoicePerProject;
            $projectReceivedMarks += ($p['invoice_marks_received'] ?? 0);

            // 23. UC Uploaded
            $projectMaxMarks += $ucUploadPerProject;
            $projectReceivedMarks += ($p['marksReceived'] ?? 0); // UC marks

            // 24. Field Testing
            $projectMaxMarks += $fieldTestingPerProject;
            $projectReceivedMarks += ($p['field_testing_marks'] ?? 0);

            // 25. Bhumipoojan
            $projectMaxMarks += $bhoomiPerProject;
            $projectReceivedMarks += ($p['bhoomi_marks_received'] ?? 0);

            // 26. Lokarpan
            $projectMaxMarks += $lokarpanPerProject;
            $projectReceivedMarks += ($p['lokarpan_marks_received'] ?? 0);

            // 27. Manpower
            $projectMaxMarks += $manPowerPerProject;
            $projectReceivedMarks += ($p['manpower_marks_received'] ?? 0);

            // 28. Documents (only if documents are required)
            if ($p['doc_total'] > 0) {
                $projectMaxMarks += $docUploadPerProject;
                $projectReceivedMarks += ($p['doc_marks_received'] ?? 0);
            }

            // Store in project array
            $p['total_max_marks'] = round($projectMaxMarks, 2);
            $p['total_received_marks'] = round($projectReceivedMarks, 2);
        }
        unset($p);
        // die();

        $ppcVerifiedCount = 0;

        foreach ($projects as $p) {
            if (
                (int)$p['work_order_issued'] === 1 &&
                $p['ppc_created'] === 'Yes' &&
                (int)$p['ppc_verified'] === 1
            ) {
                $ppcVerifiedCount++;
            }
        }

        $ppcTotalMarksReceived = round($ppcVerifiedCount * $ppcPerProject, 2);


        $agencyRank = $this->getAgencyRank($agencyId);

        $data['agency_rank'] = $agencyRank;


        $this->load->view('project-ranking/agency-projects', [
            'agency'          => $agency,
            'projects'        => $projects,
            'total_projects'   => $totalProjects,
            'max_marks'      => 1000,
            'dprMaxMarks'     => $dprMaxMarks,
            'dprPerProject'   => $dprPerProject,
            'marks_received' => 0,

            'techMaxMarks'   => $techMaxMarks,
            'techPerProject' => $techPerProject,

            'adminstrativeMaxMarks' => $adminstrativeMaxMarks,
            'adminsPerProject' => $adminsPerProject,
            'tenderFloatedMaxMarks' => $tenderFloatedMaxMarks,
            'tenderFloatedPerProject' => $tenderFloatedPerProject,
            'techEvPerProject'   => $techEvPerProject,
            'techEvaluationMaxMarks' => $techEvaluationMaxMarks,
            'finanEvPerProject' => $finaEvPerProject,
            'finanEvaMaxMarks'  => $finanEvaMaxMarks,
            'finanSancMaxMarks' => $finanSancMaxMarks,
            'finaSancPerProject' => $finaSancPerProject,
            'tenderSucPerProject' => $tenderSucPerProject,
            'tenderSuccessMaxMarks' => $tenderSuccessMaxMarks,
            'lioPerProject'      => $lioPerProject,
            'lioMaxMarks'        => $lioMaxMarks,
            'agreePerProject'  => $agreePerProject,
            'agreementMaxMarks' => $agreementMaxMarks,
            'woiPerProject' => $woiPerProject,
            'woiMaxMarks'  => $woiMaxMarks,

            'designDrawingPerProject' => $designDrawingPerProject,
            'designDrawingMaxMarks'  => $designDrawingMaxMarks,
            'ppcMaxMarks'           => $ppcMaxMarks,
            'ppcPerProject'         => $ppcPerProject,
            'ppcLabel'              => 'Project Plan (PPC)',
            'ppcVerifiedCount'      => $ppcVerifiedCount,
            'ppcTotalMarksReceived' => $ppcTotalMarksReceived,

            'physicalMaxMarks'    => $physicalMaxMarks,
            'physicalPerProject' => $physicalPerProject,
            'physicalDaysMaxMarks' => $physicalDaysMaxMarks,
            'physicalDaysPerProject' => $physicalDaysPerProject,
            'photoUploadedPerProject' => $photoUploadedPerProject,
            'photoUploadeMaxMarks'    => $photoUploadeMaxMarks,
            'photoTotalReceived'      => $photoTotalReceived,
            'nocPerProject'           => $nocPerProject,
            'nocMaxMarks'  => $nocMaxMarks,
            'remarkPerProject' => $remarkPerProject,
            'remarkMaxMarks'  => $remarkMaxMarks,
            'kmlPerProject'   => $kmlPerProject,
            'kmlMaxMarks'     => $kmlMaxMarks,
            'inspectionPerProject' => $inspectionPerProject,
            'inspectionMaxMarks'   => $inspectionMaxMarks,
            'showCausePerProject'   => $showCausePerProject,
            'showCauseMaxMarks'     => $showCauseMaxMarks,
            'showCauseTotalReceived' => $showCauseTotalReceived,
            'bhoomiPerProject'   => $bhoomiPerProject,
            'bhoomiMaxMarks' => $bhoomiMaxMarks,
            'lokarpanPerProject'  => $lokarpanPerProject,
            'lokarpanMaxMarks'    => $lokarpanMaxMarks,
            'manPowerPerProject'  => $manPowerPerProject,
            'manPowerMaxMarks'    => $manPowerMaxMarks,
            'ucUploadPerProject'  => $ucUploadPerProject,
            'ucUploadMaxMarks'    => $ucUploadMaxMarks,
            'fieldTestingMaxMarks' => $fieldTestingMaxMarks,
            'fieldTestingPerProject' => $fieldTestingPerProject,
            'invoicePerProject'     => $invoicePerProject,
            'invoiceMaxMarks'       => $invoiceMaxMarks,
            'docUploadPerProject'   => $docUploadPerProject,
            'docUploadMaxMarks'     => $docUploadMaxMarks,
            'data'                  =>  $data

        ]);
    }
    //============= Media ===============
    private function getDocumentUploadSummary($projectId)
    {
        $ci = &get_instance();

        $projectId = (int)$projectId;

        $row = $ci->db
            ->select("
            SUM(
                CASE 
                    WHEN doc_field_value IS NOT NULL 
                         AND doc_field_value <> '' 
                    THEN 1 ELSE 0 
                END
            ) AS uploaded_docs,
            COUNT(*) AS total_docs
        ")
            ->where('project_id', $projectId)
            ->where('is_delete', 0)
            ->get('tbl_project_docs')
            ->row_array();

        $uploaded = (int)($row['uploaded_docs'] ?? 0);
        $total    = (int)($row['total_docs'] ?? 0);

        return [
            'total'    => $total,
            'uploaded' => $uploaded,
            'pending'  => max(0, $total - $uploaded),
            'ratio'    => ($total > 0) ? round($uploaded / $total, 2) : 0
        ];
    }

    public function index()
    {
        $rows = $this->db->select('TP.executing_agency_id,TA.agency_name,COUNT(DISTINCT TP.project_id) AS total_projects')
            ->from('tbl_project TP')
            ->join('tbl_agency TA', 'TA.agency_id = TP.executing_agency_id', 'left')
            ->where('TP.is_deleted', 0)
            ->where('TA.agency_role_id', 4)
            ->group_by('TP.executing_agency_id, TA.agency_name')
            ->get()->result_array();

        $finalResponse = [];

        foreach ($rows as $r) {
            // Calculate total marks for this agency
            $totalMarks = $this->calculateAgencyTotalMarks($r['executing_agency_id']);

            // Get component-wise breakdown
            $breakdown = $this->getAgencyComponentBreakdown($r['executing_agency_id']);

            $finalResponse[] = [
                'executing_agency_id' => $r['executing_agency_id'],
                'agency_name'         => $r['agency_name'],
                'total_projects'      => $r['total_projects'],
                'total_marks_received' => $totalMarks,
                'max_possible_marks'  => 1000, // Fixed max marks
                'breakdown'           => $breakdown
            ];
        }

        // Sort by total marks received (highest first)
        usort($finalResponse, function ($a, $b) {
            return $b['total_marks_received'] <=> $a['total_marks_received'];
        });

        // Add ranking position
        foreach ($finalResponse as $index => &$agency) {
            $agency['rank'] = $index + 1;
        }

        $this->load->view('project-ranking/project_list_ajax', ['ranking' => $finalResponse]);
    }


    private function calculateAgencyTotalMarks($agencyId)
    {
        // Get all projects for this agency
        $projects = $this->db->select('p.project_id,p.project_title,p.dpr_status,p.pro_start_date,p.technical_sanction,p.technical_sanction_date,p.administrative_sanction,p.administrative_sanction_date,p.tender_successful,p.technical_evaluation,p.technical_evaluation_date,p.financial_evaluation,p.financial_evaluation_date,p.financial_sanction,p.financial_sanction_date,p.loi_issued,p.loi_date,p.agreement_signed,p.agreement_date,p.work_order_issued,p.work_order_issued_date,p.physical_progress,p.requiredPhysicalPercentage,p.is_noc_dependency_requried AS noc_required,MAX(d.design_drawing_status) as design_drawing_status,MAX(r.updated_on) AS last_remark_date,MAX(CASE WHEN plm.location_file_type = "KML" THEN 1 ELSE 0 END) AS kml_uploaded,', FALSE)
            ->from('tbl_project p')
            ->join('tbl_project_design_drawing d', 'd.project_id = p.project_id', 'left')
            ->join('tbl_project_remark r', 'r.fk_project_id = p.project_id', 'left')
            ->join('tbl_project_location_mapping plm', 'plm.project_id = p.project_id', 'left')
            ->where('p.executing_agency_id', $agencyId)
            ->where('p.is_deleted', 0)
            ->group_by('p.project_id')
            ->get()->result_array();

        if (empty($projects)) {
            return 0;
        }

        $totalProjects = count($projects);

        // Load helpers
        $this->load->helper('wo');
        $this->load->helper('inspection');
        $this->load->helper('showcause');
        $this->load->helper('bhoomipoojan');
        $this->load->helper('uc');
        $this->load->helper('field_testing');
        $this->load->helper('invoice');

        // PROPORTIONAL MARKS - Divide by total projects
        $dprMaxMarks = 40;
        $techMaxMarks = 20;
        $adminstrativeMaxMarks = 30;
        $tenderFloatedMaxMarks = 100;
        $techEvaluationMaxMarks = 30;
        $finanEvaMaxMarks = 30;
        $finanSancMaxMarks = 30;
        $tenderSuccessMaxMarks = 10;
        $lioMaxMarks = 20;
        $agreementMaxMarks = 20;
        $woiMaxMarks = 20;
        $designDrawingMaxMarks = 20;
        $ppcMaxMarks = 25;
        $physicalMaxMarks = 250;
        $physicalDaysMaxMarks = 50;
        $photoUploadeMaxMarks = 20;
        $nocMaxMarks = 20;
        $remarkMaxMarks = 25;
        $kmlMaxMarks = 25;
        $inspectionMaxMarks = 20;
        $showCauseMaxMarks = 20;
        $bhoomiMaxMarks = 20;
        $lokarpanMaxMarks = 20;
        $manPowerMaxMarks = 25;
        $ucUploadMaxMarks = 20;
        $fieldTestingMaxMarks = 20;
        $invoiceMaxMarks = 20;
        $docUploadMaxMarks = 50;

        // Calculate per project marks
        $dprPerProject = $totalProjects > 0 ? round($dprMaxMarks / $totalProjects, 3) : 0;
        $techPerProject = $totalProjects > 0 ? round($techMaxMarks / $totalProjects, 3) : 0;
        $adminsPerProject = $totalProjects > 0 ? round($adminstrativeMaxMarks / $totalProjects, 3) : 0;
        $tenderFloatedPerProject = $totalProjects > 0 ? round($tenderFloatedMaxMarks / $totalProjects, 3) : 0;
        $techEvPerProject = $totalProjects > 0 ? round($techEvaluationMaxMarks / $totalProjects, 3) : 0;
        $finanEvPerProject = $totalProjects > 0 ? round($finanEvaMaxMarks / $totalProjects, 3) : 0;
        $finaSancPerProject = $totalProjects > 0 ? round($finanSancMaxMarks / $totalProjects, 3) : 0;
        $tenderSucPerProject = $totalProjects > 0 ? round($tenderSuccessMaxMarks / $totalProjects, 3) : 0;
        $lioPerProject = $totalProjects > 0 ? round($lioMaxMarks / $totalProjects, 3) : 0;
        $agreePerProject = $totalProjects > 0 ? round($agreementMaxMarks / $totalProjects, 3) : 0;
        $woiPerProject = $totalProjects > 0 ? round($woiMaxMarks / $totalProjects, 3) : 0;
        $designDrawingPerProject = $totalProjects > 0 ? round($designDrawingMaxMarks / $totalProjects, 3) : 0;
        $ppcPerProject = $totalProjects > 0 ? round($ppcMaxMarks / $totalProjects, 3) : 0;
        $physicalPerProject = $totalProjects > 0 ? round($physicalMaxMarks / $totalProjects, 3) : 0;
        $physicalDaysPerProject = $totalProjects > 0 ? round($physicalDaysMaxMarks / $totalProjects, 3) : 0;
        $photoUploadedPerProject = $totalProjects > 0 ? round($photoUploadeMaxMarks / $totalProjects, 3) : 0;
        $nocPerProject = $totalProjects > 0 ? round($nocMaxMarks / $totalProjects, 3) : 0;
        $remarkPerProject = $totalProjects > 0 ? round($remarkMaxMarks / $totalProjects, 3) : 0;
        $kmlPerProject = $totalProjects > 0 ? round($kmlMaxMarks / $totalProjects, 3) : 0;
        $inspectionPerProject = $totalProjects > 0 ? round($inspectionMaxMarks / $totalProjects, 3) : 0;
        $showCausePerProject = $totalProjects > 0 ? round($showCauseMaxMarks / $totalProjects, 3) : 0;
        $bhoomiPerProject = $totalProjects > 0 ? round($bhoomiMaxMarks / $totalProjects, 3) : 0;
        $lokarpanPerProject = $totalProjects > 0 ? round($lokarpanMaxMarks / $totalProjects, 3) : 0;
        $manPowerPerProject = $totalProjects > 0 ? round($manPowerMaxMarks / $totalProjects, 3) : 0;
        $ucUploadPerProject = $totalProjects > 0 ? round($ucUploadMaxMarks / $totalProjects, 3) : 0;
        $fieldTestingPerProject = $totalProjects > 0 ? round($fieldTestingMaxMarks / $totalProjects, 3) : 0;
        $invoicePerProject = $totalProjects > 0 ? round($invoiceMaxMarks / $totalProjects, 3) : 0;

        // Document calculation (special case)
        $docSummaryMap = [];
        $docEligibleProjectCount = 0;
        foreach ($projects as $proj) {
            $doc = $this->getDocumentUploadSummary($proj['project_id']);
            $docSummaryMap[$proj['project_id']] = $doc;
            if ($doc['total'] > 0) {
                $docEligibleProjectCount++;
            }
        }
        $docUploadPerProject = ($docEligibleProjectCount > 0) ? round($docUploadMaxMarks / $docEligibleProjectCount, 2) : 0;

        // Get additional data maps
        $nocMap = $this->getNocMap($agencyId);
        $progressMap = $this->getProgressMap($agencyId);
        $ppcApprovalMap = $this->getPpcApprovalMap($agencyId);
        $photoMap = $this->getPhotoMap($agencyId);

        // Initialize total marks
        $totalMarksReceived = 0;

        // Calculate marks for each project
        foreach ($projects as $p) {
            // 1. DPR Completed (40 marks)
            if ($p['dpr_status'] == 4 || $p['dpr_status'] == 3 || ($p['dpr_status'] == 2 && !empty($p['pro_start_date']))) {
                $totalMarksReceived += $dprPerProject;
            }

            // 2. Technical Sanction Completed (20 marks)
            if ($p['technical_sanction'] == 3 || ($p['technical_sanction'] == 1 && !empty($p['technical_sanction_date']))) {
                $totalMarksReceived += $techPerProject;
            }

            // 3. Administrative Sanction Completed (30 marks)
            if ($p['administrative_sanction'] == 3 || ($p['administrative_sanction'] == 1 && !empty($p['administrative_sanction_date']))) {
                $totalMarksReceived += $adminsPerProject;
            }

            // 4. Tender Floated (100 marks)
            if ($p['tender_successful'] == 1) {
                $totalMarksReceived += $tenderFloatedPerProject;
            }

            // 5. Technical Evaluation Completed (30 marks)
            if ($p['technical_evaluation'] == 1 && !empty($p['technical_evaluation_date'])) {
                $totalMarksReceived += $techEvPerProject;
            }

            // 6. Financial Evaluation Completed (30 marks)
            if ($p['financial_evaluation'] == 1 && !empty($p['financial_evaluation_date'])) {
                $totalMarksReceived += $finanEvPerProject;
            }

            // 7. Financial Sanction Completed (30 marks)
            if ($p['financial_sanction'] == 1 && !empty($p['financial_sanction_date'])) {
                $totalMarksReceived += $finaSancPerProject;
            }

            // 8. Tender Successful (10 marks)
            if ($p['tender_successful'] == 1) {
                $totalMarksReceived += $tenderSucPerProject;
            }

            // 9. LOI Issued (20 marks)
            if ($p['loi_issued'] == 1 && !empty($p['loi_date'])) {
                $totalMarksReceived += $lioPerProject;
            }

            // 10. Agreement Signed (20 marks)
            if ($p['agreement_signed'] == 1 && !empty($p['agreement_date'])) {
                $totalMarksReceived += $agreePerProject;
            }

            // 11. Work Order Issued (20 marks)
            if ($p['work_order_issued'] == 1 && !empty($p['work_order_issued_date'])) {
                $totalMarksReceived += $woiPerProject;
            }

            // 12. Design Drawing Approved (20 marks)
            if ($p['design_drawing_status'] == 2) {
                $totalMarksReceived += $designDrawingPerProject;
            }

            // 13. Project Plan Created and Verified (25 marks)
            $ppcCreated = isProjectPlanReady($p['project_id']);
            $ppcVerified = $ppcApprovalMap[$p['project_id']] ?? 0;
            if ($p['work_order_issued'] == 1 && $ppcCreated === 'Yes' && $ppcVerified == 1) {
                $totalMarksReceived += $ppcPerProject;
            }

            // 14. Physical Progress (250 marks - proportional)
            if ($ppcCreated === 'Yes') {
                $physicalActual = (float)($p['physical_progress'] ?? 0);
                $physicalExpected = (float)($p['requiredPhysicalPercentage'] ?? 0);

                if ($physicalExpected > 0) {
                    $physicalRatio = min($physicalActual / $physicalExpected, 1);
                    $totalMarksReceived += round($physicalPerProject * $physicalRatio, 2);
                }
            }

            // 15. Physical Progress Last Updated (50 marks - based on days)
            if ($ppcCreated === 'Yes' && !empty($progressMap[$p['project_id']]) && !empty($p['work_order_issued_date'])) {
                $progressDate = $progressMap[$p['project_id']]['progress_date'];
                $startDate = $p['work_order_issued_date'];
                $days = (strtotime($progressDate) - strtotime($startDate)) / 86400;

                if ($days <= 8) {
                    $totalMarksReceived += $physicalDaysPerProject;
                } elseif ($days <= 15) {
                    $totalMarksReceived += round($physicalDaysPerProject * 0.5, 2);
                } elseif ($days > 15) {
                    $totalMarksReceived += round($physicalDaysPerProject * 0.25, 2);
                }
            }

            // 16. Photo Uploaded (20 marks - based on recency)
            if ($p['work_order_issued'] == 1) {
                $photoDate = $photoMap[$p['project_id']]['created_on'] ?? null;
                if (!empty($photoDate)) {
                    $days = (strtotime(date('Y-m-d')) - strtotime($photoDate)) / 86400;
                    if ($days <= 8) {
                        $totalMarksReceived += $photoUploadedPerProject;
                    } else {
                        $totalMarksReceived += round($photoUploadedPerProject / 2, 2);
                    }
                }
            }

            // 17. NOC's Completed (20 marks)
            $noc = $nocMap[$p['project_id']] ?? null;
            if ((int)$p['noc_required'] == 0) {
                // Not required
                $totalMarksReceived += $nocPerProject;
            } elseif (!empty($noc) && (int)$noc['total_noc'] > 0) {
                $total = (int)$noc['total_noc'];
                $completed = (int)$noc['completed_noc'];
                if ($completed === $total) {
                    $totalMarksReceived += $nocPerProject;
                } else {
                    $ratio = $completed / $total;
                    $totalMarksReceived += round($nocPerProject * $ratio, 2);
                }
            }

            // 18. Remarks Updated within 8 Days (25 marks)
            if (!empty($p['last_remark_date'])) {
                $days = floor((time() - strtotime($p['last_remark_date'])) / 86400);
                if ($days <= 8) {
                    $totalMarksReceived += $remarkPerProject;
                }
            }

            // 19. Project KML Uploaded (25 marks)
            if ((int)$p['kml_uploaded'] === 1) {
                $totalMarksReceived += $kmlPerProject;
            }

            // 20. Inspection Status (20 marks)
            $atr = getProjectATRSummaryData($p['project_id']);
            $inspectionMarks = inspectionMarksReceived($atr, $inspectionPerProject);
            $totalMarksReceived += $inspectionMarks;

            // 21. Show Cause (20 marks)
            $scn = $this->db->select('scn_response_status')->from('tbl_scn')->where('project_id', $p['project_id'])->order_by('id', 'DESC')->limit(1)->get()->row_array();
            $scnStatus = $scn['scn_response_status'] ?? null;
            if ($scnStatus === null || (int)$scnStatus === 1) {
                $totalMarksReceived += $showCausePerProject;
            }

            // 22. Invoice Raised & Processed (20 marks)
            $invoiceCounts = getInvoiceCounts($this, $p['project_id']);
            if ($invoiceCounts['invoice_raised'] > 0) {
                $ratio = $invoiceCounts['invoice_processed'] / $invoiceCounts['invoice_raised'];
                $totalMarksReceived += round($invoicePerProject * $ratio, 2);
            }

            // 23. UC Uploaded (20 marks)
            $projectFinance = $this->db->select('f.project_id,f.total_fund_sanctioned,COALESCE(u.total_uc_uploaded, 0) AS total_uc_uploaded')
                ->from('(SELECT project_id, SUM(fund_sanctioned_amount) AS total_fund_sanctioned FROM tbl_project_donar_agency_mapping WHERE project_id = ' . $this->db->escape($p['project_id']) . ' GROUP BY project_id) f')
                ->join('(SELECT project_id, SUM(uc_amount) AS total_uc_uploaded FROM tbl_project_agency_uc WHERE status = 1 GROUP BY project_id) u', 'u.project_id = f.project_id', 'left')
                ->get()->row_array();

            if (!empty($projectFinance)) {
                $fundSanctioned = $projectFinance['total_fund_sanctioned'];
                $ucUploaded = $projectFinance['total_uc_uploaded'];
                if ($fundSanctioned > 0) {
                    $ratio = min($ucUploaded / $fundSanctioned, 1);
                    $totalMarksReceived += round($ucUploadPerProject * $ratio, 2);
                }
            }

            // 24. Field Testing (20 marks)
            $latestTesting = getLatestFieldTesting($this, $p['project_id']);
            $fieldTestingMarks = fieldTestingMarksReceived($latestTesting, $fieldTestingPerProject);
            $totalMarksReceived += $fieldTestingMarks;

            // 25. Bhumipoojan Completed (20 marks)
            $bhoomi = $this->db->select('status')->where('project_id', $p['project_id'])->where('event_type', 1)->where('is_deleted', 0)->order_by('id', 'DESC')->limit(1)->get('tbl_project_bhoomipoojan_records')->row_array();
            if (!empty($bhoomi) && (int)$bhoomi['status'] === 2) {
                $totalMarksReceived += $bhoomiPerProject;
            } elseif (!empty($bhoomi)) {
                $totalMarksReceived += round($bhoomiPerProject / 2, 2);
            }

            // 26. Lokarpan Completed (20 marks)
            $lokarpan = $this->db->select('status')->where('project_id', $p['project_id'])->where('event_type', 2)->where('is_deleted', 0)->order_by('id', 'DESC')->limit(1)->get('tbl_project_bhoomipoojan_records')->row_array();
            if (!empty($lokarpan) && (int)$lokarpan['status'] === 2) {
                $totalMarksReceived += $lokarpanPerProject;
            } elseif (!empty($lokarpan)) {
                $totalMarksReceived += round($lokarpanPerProject / 2, 2);
            }

            // 27. Manpower & Machinery Updated (25 marks)
            $manpower = $this->db->select('manpower_machinery_date')->where('project_id', $p['project_id'])->order_by('manpower_machinery_date', 'DESC')->limit(1)->get('tbl_project_manpower_machinery')->row_array();
            if (!empty($manpower)) {
                $lastDate = $manpower['manpower_machinery_date'];
                $days = floor((time() - strtotime($lastDate)) / 86400);
                if ($days <= 8) {
                    $totalMarksReceived += $manPowerPerProject;
                }
            }

            // 28. Documents Uploaded (50 marks)
            $doc = $docSummaryMap[$p['project_id']] ?? ['total' => 0, 'uploaded' => 0, 'ratio' => 0];
            if ($doc['total'] > 0) {
                $totalMarksReceived += round($docUploadPerProject * $doc['ratio'], 2);
            }
        }

        return round($totalMarksReceived, 2);
    }

    // Helper methods (add these to your controller)
    private function getNocMap($agencyId)
    {
        $nocRows = $this->db->select('p.project_id,COUNT(n.id) as total_noc,SUM(CASE WHEN n.noc_status = 1 THEN 1 ELSE 0 END) as completed_noc')
            ->from('tbl_project p')
            ->join('tbl_project_noc n', 'n.project_id = p.project_id', 'left')
            ->where('p.executing_agency_id', $agencyId)
            ->where('p.is_deleted', 0)
            ->group_by('p.project_id')
            ->get()->result_array();

        $nocMap = [];
        foreach ($nocRows as $r) {
            $nocMap[$r['project_id']] = $r;
        }
        return $nocMap;
    }

    private function getProgressMap($agencyId)
    {
        $progressRows = $this->db->select('t1.project_id, t1.progress_date')
            ->from('tbl_project_progress t1')
            ->join('(SELECT project_id, MAX(progress_date) AS max_date FROM tbl_project_progress GROUP BY project_id) t2', 't1.project_id = t2.project_id AND t1.progress_date = t2.max_date')
            ->join('tbl_project p', 'p.project_id = t1.project_id')
            ->where('p.executing_agency_id', $agencyId)
            ->get()->result_array();

        $progressMap = [];
        foreach ($progressRows as $row) {
            $progressMap[$row['project_id']] = $row;
        }
        return $progressMap;
    }

    private function getPpcApprovalMap($agencyId)
    {
        $ppcApprovals = $this->db->select('ppa.project_id, ppa.project_plan_status')
            ->from('tbl_project_plan_approval ppa')
            ->join('tbl_project p', 'p.project_id = ppa.project_id')
            ->where('p.executing_agency_id', $agencyId)
            ->get()->result_array();

        $ppcApprovalMap = [];
        foreach ($ppcApprovals as $row) {
            $ppcApprovalMap[$row['project_id']] = $row['project_plan_status'];
        }
        return $ppcApprovalMap;
    }

    private function getPhotoMap($agencyId)
    {
        $photoRows = $this->db->select('t1.project_id, t1.created_on')
            ->from('tbl_project_photo t1')
            ->join('(SELECT project_id, MAX(id) AS max_id FROM tbl_project_photo WHERE is_deleted = 0 GROUP BY project_id) t2', 't1.project_id = t2.project_id AND t1.id = t2.max_id')
            ->join('tbl_project p', 'p.project_id = t1.project_id')
            ->where('p.executing_agency_id', $agencyId)
            ->get()->result_array();

        $photoMap = [];
        foreach ($photoRows as $row) {
            $photoMap[$row['project_id']] = $row;
        }
        return $photoMap;
    }

    private function getAgencyComponentBreakdown($agencyId)
    {
        // Get all projects for this agency (same query as calculateAgencyTotalMarks)
        $projects = $this->db->select('p.project_id,p.project_title,p.dpr_status,p.pro_start_date,p.technical_sanction,p.technical_sanction_date,p.administrative_sanction,p.administrative_sanction_date,p.tender_successful,p.technical_evaluation,p.technical_evaluation_date,p.financial_evaluation,p.financial_evaluation_date,p.financial_sanction,p.financial_sanction_date,p.loi_issued,p.loi_date,p.agreement_signed,p.agreement_date,p.work_order_issued,p.work_order_issued_date,p.physical_progress,p.requiredPhysicalPercentage,p.is_noc_dependency_requried AS noc_required,MAX(d.design_drawing_status) as design_drawing_status,MAX(r.updated_on) AS last_remark_date,MAX(CASE WHEN plm.location_file_type = "KML" THEN 1 ELSE 0 END) AS kml_uploaded,', FALSE)
            ->from('tbl_project p')
            ->join('tbl_project_design_drawing d', 'd.project_id = p.project_id', 'left')
            ->join('tbl_project_remark r', 'r.fk_project_id = p.project_id', 'left')
            ->join('tbl_project_location_mapping plm', 'plm.project_id = p.project_id', 'left')
            ->where('p.executing_agency_id', $agencyId)
            ->where('p.is_deleted', 0)
            ->group_by('p.project_id')
            ->get()->result_array();

        if (empty($projects)) {
            return [];
        }

        $totalProjects = count($projects);

        // Load helpers
        $this->load->helper('wo');
        $this->load->helper('inspection');
        $this->load->helper('showcause');
        $this->load->helper('bhoomipoojan');
        $this->load->helper('uc');
        $this->load->helper('field_testing');
        $this->load->helper('invoice');

        // Calculate per project marks (same as calculateAgencyTotalMarks)
        $dprMaxMarks = 40;
        $techMaxMarks = 20;
        $adminstrativeMaxMarks = 30;
        $tenderFloatedMaxMarks = 100;
        $techEvaluationMaxMarks = 30;
        $finanEvaMaxMarks = 30;
        $finanSancMaxMarks = 30;
        $tenderSuccessMaxMarks = 10;
        $lioMaxMarks = 20;
        $agreementMaxMarks = 20;
        $woiMaxMarks = 20;
        $designDrawingMaxMarks = 20;
        $ppcMaxMarks = 25;
        $physicalMaxMarks = 250;
        $physicalDaysMaxMarks = 50;
        $photoUploadeMaxMarks = 20;
        $nocMaxMarks = 20;
        $remarkMaxMarks = 25;
        $kmlMaxMarks = 25;
        $inspectionMaxMarks = 20;
        $showCauseMaxMarks = 20;
        $bhoomiMaxMarks = 20;
        $lokarpanMaxMarks = 20;
        $manPowerMaxMarks = 25;
        $ucUploadMaxMarks = 20;
        $fieldTestingMaxMarks = 20;
        $invoiceMaxMarks = 20;
        $docUploadMaxMarks = 50;

        // Calculate per project values
        $dprPerProject = $totalProjects > 0 ? round($dprMaxMarks / $totalProjects, 3) : 0;
        $techPerProject = $totalProjects > 0 ? round($techMaxMarks / $totalProjects, 3) : 0;
        $adminsPerProject = $totalProjects > 0 ? round($adminstrativeMaxMarks / $totalProjects, 3) : 0;
        $tenderFloatedPerProject = $totalProjects > 0 ? round($tenderFloatedMaxMarks / $totalProjects, 3) : 0;
        $techEvPerProject = $totalProjects > 0 ? round($techEvaluationMaxMarks / $totalProjects, 3) : 0;
        $finanEvPerProject = $totalProjects > 0 ? round($finanEvaMaxMarks / $totalProjects, 3) : 0;
        $finaSancPerProject = $totalProjects > 0 ? round($finanSancMaxMarks / $totalProjects, 3) : 0;
        $tenderSucPerProject = $totalProjects > 0 ? round($tenderSuccessMaxMarks / $totalProjects, 3) : 0;
        $lioPerProject = $totalProjects > 0 ? round($lioMaxMarks / $totalProjects, 3) : 0;
        $agreePerProject = $totalProjects > 0 ? round($agreementMaxMarks / $totalProjects, 3) : 0;
        $woiPerProject = $totalProjects > 0 ? round($woiMaxMarks / $totalProjects, 3) : 0;
        $designDrawingPerProject = $totalProjects > 0 ? round($designDrawingMaxMarks / $totalProjects, 3) : 0;
        $ppcPerProject = $totalProjects > 0 ? round($ppcMaxMarks / $totalProjects, 3) : 0;
        $physicalPerProject = $totalProjects > 0 ? round($physicalMaxMarks / $totalProjects, 3) : 0;
        $physicalDaysPerProject = $totalProjects > 0 ? round($physicalDaysMaxMarks / $totalProjects, 3) : 0;
        $photoUploadedPerProject = $totalProjects > 0 ? round($photoUploadeMaxMarks / $totalProjects, 3) : 0;
        $nocPerProject = $totalProjects > 0 ? round($nocMaxMarks / $totalProjects, 3) : 0;
        $remarkPerProject = $totalProjects > 0 ? round($remarkMaxMarks / $totalProjects, 3) : 0;
        $kmlPerProject = $totalProjects > 0 ? round($kmlMaxMarks / $totalProjects, 3) : 0;
        $inspectionPerProject = $totalProjects > 0 ? round($inspectionMaxMarks / $totalProjects, 3) : 0;
        $showCausePerProject = $totalProjects > 0 ? round($showCauseMaxMarks / $totalProjects, 3) : 0;
        $bhoomiPerProject = $totalProjects > 0 ? round($bhoomiMaxMarks / $totalProjects, 3) : 0;
        $lokarpanPerProject = $totalProjects > 0 ? round($lokarpanMaxMarks / $totalProjects, 3) : 0;
        $manPowerPerProject = $totalProjects > 0 ? round($manPowerMaxMarks / $totalProjects, 3) : 0;
        $ucUploadPerProject = $totalProjects > 0 ? round($ucUploadMaxMarks / $totalProjects, 3) : 0;
        $fieldTestingPerProject = $totalProjects > 0 ? round($fieldTestingMaxMarks / $totalProjects, 3) : 0;
        $invoicePerProject = $totalProjects > 0 ? round($invoiceMaxMarks / $totalProjects, 3) : 0;

        // Document calculation
        $docSummaryMap = [];
        $docEligibleProjectCount = 0;
        foreach ($projects as $proj) {
            $doc = $this->getDocumentUploadSummary($proj['project_id']);
            $docSummaryMap[$proj['project_id']] = $doc;
            if ($doc['total'] > 0) {
                $docEligibleProjectCount++;
            }
        }
        $docUploadPerProject = ($docEligibleProjectCount > 0) ? round($docUploadMaxMarks / $docEligibleProjectCount, 2) : 0;

        // Get additional data maps
        $nocMap = $this->getNocMap($agencyId);
        $progressMap = $this->getProgressMap($agencyId);
        $ppcApprovalMap = $this->getPpcApprovalMap($agencyId);
        $photoMap = $this->getPhotoMap($agencyId);

        // Initialize component totals
        $componentTotals = [
            'dpr' => 0,
            'tech_sanction' => 0,
            'admin_sanction' => 0,
            'tender_floated' => 0,
            'tech_evaluation' => 0,
            'financial_evaluation' => 0,
            'financial_sanction' => 0,
            'tender_successful' => 0,
            'loi_issued' => 0,
            'agreement_signed' => 0,
            'work_order_issued' => 0,
            'design_drawing' => 0,
            'ppc' => 0,
            'physical_progress' => 0,
            'physical_days' => 0,
            'photo_uploaded' => 0,
            'noc_completed' => 0,
            'remarks_updated' => 0,
            'kml_uploaded' => 0,
            'inspection' => 0,
            'show_cause' => 0,
            'invoice' => 0,
            'uc_uploaded' => 0,
            'field_testing' => 0,
            'bhumipoojan' => 0,
            'lokarpan' => 0,
            'manpower' => 0,
            'documents' => 0
        ];

        // Calculate marks for each project and sum by component
        foreach ($projects as $p) {
            // 1. DPR Completed
            if ($p['dpr_status'] == 4 || $p['dpr_status'] == 3 || ($p['dpr_status'] == 2 && !empty($p['pro_start_date']))) {
                $componentTotals['dpr'] += $dprPerProject;
            }

            // 2. Technical Sanction
            if ($p['technical_sanction'] == 3 || ($p['technical_sanction'] == 1 && !empty($p['technical_sanction_date']))) {
                $componentTotals['tech_sanction'] += $techPerProject;
            }

            // 3. Administrative Sanction
            if ($p['administrative_sanction'] == 3 || ($p['administrative_sanction'] == 1 && !empty($p['administrative_sanction_date']))) {
                $componentTotals['admin_sanction'] += $adminsPerProject;
            }

            // 4. Tender Floated
            if ($p['tender_successful'] == 1) {
                $componentTotals['tender_floated'] += $tenderFloatedPerProject;
            }

            // 5. Technical Evaluation
            if ($p['technical_evaluation'] == 1 && !empty($p['technical_evaluation_date'])) {
                $componentTotals['tech_evaluation'] += $techEvPerProject;
            }

            // 6. Financial Evaluation
            if ($p['financial_evaluation'] == 1 && !empty($p['financial_evaluation_date'])) {
                $componentTotals['financial_evaluation'] += $finanEvPerProject;
            }

            // 7. Financial Sanction
            if ($p['financial_sanction'] == 1 && !empty($p['financial_sanction_date'])) {
                $componentTotals['financial_sanction'] += $finaSancPerProject;
            }

            // 8. Tender Successful
            if ($p['tender_successful'] == 1) {
                $componentTotals['tender_successful'] += $tenderSucPerProject;
            }

            // 9. LOI Issued
            if ($p['loi_issued'] == 1 && !empty($p['loi_date'])) {
                $componentTotals['loi_issued'] += $lioPerProject;
            }

            // 10. Agreement Signed
            if ($p['agreement_signed'] == 1 && !empty($p['agreement_date'])) {
                $componentTotals['agreement_signed'] += $agreePerProject;
            }

            // 11. Work Order Issued
            if ($p['work_order_issued'] == 1 && !empty($p['work_order_issued_date'])) {
                $componentTotals['work_order_issued'] += $woiPerProject;
            }

            // 12. Design Drawing
            if ($p['design_drawing_status'] == 2) {
                $componentTotals['design_drawing'] += $designDrawingPerProject;
            }

            // 13. PPC
            $ppcCreated = isProjectPlanReady($p['project_id']);
            $ppcVerified = $ppcApprovalMap[$p['project_id']] ?? 0;
            if ($p['work_order_issued'] == 1 && $ppcCreated === 'Yes' && $ppcVerified == 1) {
                $componentTotals['ppc'] += $ppcPerProject;
            }

            // 14. Physical Progress
            if ($ppcCreated === 'Yes') {
                $physicalActual = (float)($p['physical_progress'] ?? 0);
                $physicalExpected = (float)($p['requiredPhysicalPercentage'] ?? 0);

                if ($physicalExpected > 0) {
                    $physicalRatio = min($physicalActual / $physicalExpected, 1);
                    $componentTotals['physical_progress'] += round($physicalPerProject * $physicalRatio, 2);
                }
            }

            // 15. Physical Days
            if ($ppcCreated === 'Yes' && !empty($progressMap[$p['project_id']]) && !empty($p['work_order_issued_date'])) {
                $progressDate = $progressMap[$p['project_id']]['progress_date'];
                $startDate = $p['work_order_issued_date'];
                $days = (strtotime($progressDate) - strtotime($startDate)) / 86400;

                if ($days <= 8) {
                    $componentTotals['physical_days'] += $physicalDaysPerProject;
                } elseif ($days <= 15) {
                    $componentTotals['physical_days'] += round($physicalDaysPerProject * 0.5, 2);
                } elseif ($days > 15) {
                    $componentTotals['physical_days'] += round($physicalDaysPerProject * 0.25, 2);
                }
            }

            // 16. Photo Uploaded
            if ($p['work_order_issued'] == 1) {
                $photoDate = $photoMap[$p['project_id']]['created_on'] ?? null;
                if (!empty($photoDate)) {
                    $days = (strtotime(date('Y-m-d')) - strtotime($photoDate)) / 86400;
                    if ($days <= 8) {
                        $componentTotals['photo_uploaded'] += $photoUploadedPerProject;
                    } else {
                        $componentTotals['photo_uploaded'] += round($photoUploadedPerProject / 2, 2);
                    }
                }
            }

            // 17. NOC
            $noc = $nocMap[$p['project_id']] ?? null;
            if ((int)$p['noc_required'] == 0) {
                $componentTotals['noc_completed'] += $nocPerProject;
            } elseif (!empty($noc) && (int)$noc['total_noc'] > 0) {
                $total = (int)$noc['total_noc'];
                $completed = (int)$noc['completed_noc'];
                if ($completed === $total) {
                    $componentTotals['noc_completed'] += $nocPerProject;
                } else {
                    $ratio = $completed / $total;
                    $componentTotals['noc_completed'] += round($nocPerProject * $ratio, 2);
                }
            }

            // 18. Remarks
            if (!empty($p['last_remark_date'])) {
                $days = floor((time() - strtotime($p['last_remark_date'])) / 86400);
                if ($days <= 8) {
                    $componentTotals['remarks_updated'] += $remarkPerProject;
                }
            }

            // 19. KML
            if ((int)$p['kml_uploaded'] === 1) {
                $componentTotals['kml_uploaded'] += $kmlPerProject;
            }

            // 20. Inspection
            $atr = getProjectATRSummaryData($p['project_id']);
            $inspectionMarks = inspectionMarksReceived($atr, $inspectionPerProject);
            $componentTotals['inspection'] += $inspectionMarks;

            // 21. Show Cause
            $scn = $this->db->select('scn_response_status')->from('tbl_scn')->where('project_id', $p['project_id'])->order_by('id', 'DESC')->limit(1)->get()->row_array();
            $scnStatus = $scn['scn_response_status'] ?? null;
            if ($scnStatus === null || (int)$scnStatus === 1) {
                $componentTotals['show_cause'] += $showCausePerProject;
            }

            // 22. Invoice
            $invoiceCounts = getInvoiceCounts($this, $p['project_id']);
            if ($invoiceCounts['invoice_raised'] > 0) {
                $ratio = $invoiceCounts['invoice_processed'] / $invoiceCounts['invoice_raised'];
                $componentTotals['invoice'] += round($invoicePerProject * $ratio, 2);
            }

            // 23. UC
            $projectFinance = $this->db->select('f.project_id,f.total_fund_sanctioned,COALESCE(u.total_uc_uploaded, 0) AS total_uc_uploaded')
                ->from('(SELECT project_id, SUM(fund_sanctioned_amount) AS total_fund_sanctioned FROM tbl_project_donar_agency_mapping WHERE project_id = ' . $this->db->escape($p['project_id']) . ' GROUP BY project_id) f')
                ->join('(SELECT project_id, SUM(uc_amount) AS total_uc_uploaded FROM tbl_project_agency_uc WHERE status = 1 GROUP BY project_id) u', 'u.project_id = f.project_id', 'left')
                ->get()->row_array();

            if (!empty($projectFinance)) {
                $fundSanctioned = $projectFinance['total_fund_sanctioned'];
                $ucUploaded = $projectFinance['total_uc_uploaded'];
                if ($fundSanctioned > 0) {
                    $ratio = min($ucUploaded / $fundSanctioned, 1);
                    $componentTotals['uc_uploaded'] += round($ucUploadPerProject * $ratio, 2);
                }
            }

            // 24. Field Testing
            $latestTesting = getLatestFieldTesting($this, $p['project_id']);
            $fieldTestingMarks = fieldTestingMarksReceived($latestTesting, $fieldTestingPerProject);
            $componentTotals['field_testing'] += $fieldTestingMarks;

            // 25. Bhumipoojan
            $bhoomi = $this->db->select('status')->where('project_id', $p['project_id'])->where('event_type', 1)->where('is_deleted', 0)->order_by('id', 'DESC')->limit(1)->get('tbl_project_bhoomipoojan_records')->row_array();
            if (!empty($bhoomi) && (int)$bhoomi['status'] === 2) {
                $componentTotals['bhumipoojan'] += $bhoomiPerProject;
            } elseif (!empty($bhoomi)) {
                $componentTotals['bhumipoojan'] += round($bhoomiPerProject / 2, 2);
            }

            // 26. Lokarpan
            $lokarpan = $this->db->select('status')->where('project_id', $p['project_id'])->where('event_type', 2)->where('is_deleted', 0)->order_by('id', 'DESC')->limit(1)->get('tbl_project_bhoomipoojan_records')->row_array();
            if (!empty($lokarpan) && (int)$lokarpan['status'] === 2) {
                $componentTotals['lokarpan'] += $lokarpanPerProject;
            } elseif (!empty($lokarpan)) {
                $componentTotals['lokarpan'] += round($lokarpanPerProject / 2, 2);
            }

            // 27. Manpower
            $manpower = $this->db->select('manpower_machinery_date')->where('project_id', $p['project_id'])->order_by('manpower_machinery_date', 'DESC')->limit(1)->get('tbl_project_manpower_machinery')->row_array();
            if (!empty($manpower)) {
                $lastDate = $manpower['manpower_machinery_date'];
                $days = floor((time() - strtotime($lastDate)) / 86400);
                if ($days <= 8) {
                    $componentTotals['manpower'] += $manPowerPerProject;
                }
            }

            // 28. Documents
            $doc = $docSummaryMap[$p['project_id']] ?? ['total' => 0, 'uploaded' => 0, 'ratio' => 0];
            if ($doc['total'] > 0) {
                $componentTotals['documents'] += round($docUploadPerProject * $doc['ratio'], 2);
            }
        }

        // Round all totals
        foreach ($componentTotals as $key => $value) {
            $componentTotals[$key] = round($value, 2);
        }

        return $componentTotals;
    }

    public function getAgencyRank($agencyId)
    {
        // Get all agencies with their total marks (same logic as index method)
        $rows = $this->db->select('TP.executing_agency_id,TA.agency_name,COUNT(DISTINCT TP.project_id) AS total_projects')
            ->from('tbl_project TP')
            ->join('tbl_agency TA', 'TA.agency_id = TP.executing_agency_id', 'left')
            ->where('TP.is_deleted', 0)
            ->where('TA.agency_role_id', 4)
            ->group_by('TP.executing_agency_id, TA.agency_name')
            ->get()->result_array();

        $agencies = [];
        foreach ($rows as $r) {
            // Calculate total marks for each agency
            $totalMarks = $this->calculateAgencyTotalMarks($r['executing_agency_id']);

            $agencies[] = [
                'executing_agency_id' => $r['executing_agency_id'],
                'total_marks_received' => $totalMarks
            ];
        }

        // Sort by total marks received (highest first)
        usort($agencies, function ($a, $b) {
            return $b['total_marks_received'] <=> $a['total_marks_received'];
        });

        // Find the rank of the specific agency
        $rank = 1;
        foreach ($agencies as $agency) {
            if ($agency['executing_agency_id'] == $agencyId) {
                return $rank;
            }
            $rank++;
        }

        return null; // Agency not found
    }
}
