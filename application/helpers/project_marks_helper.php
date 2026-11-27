<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

if (!function_exists('get_project_obtained_marks')) {
    function get_project_obtained_marks($projectId)
    {
        // CodeIgniter ka instance lekar DB aur helpers ko access karenge
        $CI =& get_instance();
        $CI->load->helper('wo');
        $CI->load->helper('inspection');
        $CI->load->helper('showcause');
        $CI->load->helper('bhoomipoojan');
        $CI->load->helper('uc');
        $CI->load->helper('field_testing');
        $CI->load->helper('invoice');

        // 1. Pehle current project ki details fetch karenge [cite: 6, 11]
        $p = $CI->db
            ->select('
                p.project_id, p.project_title, p.dpr_status, p.pro_start_date, p.executing_agency_id,
                p.technical_sanction, p.technical_sanction_date,
                p.administrative_sanction, p.administrative_sanction_date,
                p.tender_successful,
                p.technical_evaluation, p.technical_evaluation_date,
                p.financial_evaluation, p.financial_evaluation_date,
                p.financial_sanction, p.financial_sanction_date,
                p.loi_issued, p.loi_date,
                p.agreement_signed, p.agreement_date,
                p.work_order_issued, p.work_order_issued_date,
                p.physical_progress, p.requiredPhysicalPercentage,
                p.is_noc_dependency_requried AS noc_required,
                MAX(d.design_drawing_status) as design_drawing_status,
                MAX(r.updated_on) AS last_remark_date,
                MAX(CASE WHEN plm.location_file_type = "KML" THEN 1 ELSE 0 END) AS kml_uploaded
            ', FALSE) // [cite: 6, 7, 8, 9, 10, 11]
            ->from('tbl_project p') // [cite: 11]
            ->join('tbl_project_design_drawing d', 'd.project_id = p.project_id', 'left') // [cite: 11]
            ->join('tbl_project_remark r', 'r.fk_project_id = p.project_id', 'left') // [cite: 12]
            ->join('tbl_project_location_mapping plm', 'plm.project_id = p.project_id', 'left') // [cite: 12]
            ->where('p.project_id', $projectId)
            ->where('p.is_deleted', 0) // [cite: 13]
            ->group_by('p.project_id') // [cite: 13]
            ->get()
            ->row_array();

        if (empty($p)) {
            return ['max_marks' => 0, 'obtained_marks' => 0];
        }

        $agencyId = $p['executing_agency_id'];

        // 2. Is Agency ke kul kitne active projects hain (Marks divide karne ke liye) [cite: 12, 13]
        $totalProjects = $CI->db
            ->where('executing_agency_id', $agencyId) // [cite: 12]
            ->where('is_deleted', 0) // [cite: 13]
            ->from('tbl_project')
            ->count_all_results();

        // 3. Document Calculation Context [cite: 48, 50]
        $docSummary = get_project_document_upload_summary($p['project_id']); // [cite: 49]
        $docEligibleProjectCount = 0;
        
        if ($docSummary['total'] > 0) { // [cite: 50]
            // Pata lagayenge ki is agency ke total kitne projects me docs required hain [cite: 12, 13, 50]
            $agencyProjects = $CI->db->select('project_id')->where(['executing_agency_id' => $agencyId, 'is_deleted' => 0])->get('tbl_project')->result_array(); // [cite: 12, 13]
            foreach ($agencyProjects as $ap) {
                $checkDoc = get_project_document_upload_summary($ap['project_id']); // [cite: 49]
                if ($checkDoc['total'] > 0) { $docEligibleProjectCount++; } // [cite: 50]
            }
        }
        $docUploadPerProject = ($docEligibleProjectCount > 0) ? round(50 / $docEligibleProjectCount, 2) : 0; // [cite: 47, 51, 52]

        // ================= MARKS CONFIGURATION =================
        $weights = [
            'dpr' => 40, 'tech' => 20, 'admins' => 30, 'tenderFloated' => 100, // [cite: 53]
            'techEv' => 30, 'finanEv' => 30, 'finanSanc' => 30, 'tenderSuc' => 10, // [cite: 53, 54]
            'lio' => 20, 'agree' => 20, 'woi' => 20, 'designDrawing' => 20, // [cite: 54]
            'ppc' => 25, 'physical' => 250, 'physicalDays' => 50, 'noc' => 20, // [cite: 55]
            'remark' => 25, 'kml' => 25, 'inspection' => 20, 'showCause' => 20, // [cite: 29, 33, 55]
            'invoice' => 20, 'ucUpload' => 20, 'fieldTesting' => 20, 'bhoomi' => 20, // [cite: 35, 41, 43, 45]
            'lokarpan' => 20, 'manPower' => 25 , 'photo' =>50// [cite: 37, 39]
        ];

        $perProj = [];
        foreach ($weights as $key => $maxMarks) {
            $perProj[$key] = $totalProjects > 0 ? round($maxMarks / $totalProjects, 3) : 0; // [cite: 31]
        }

        $projectMaxMarks = 0;
        $projectReceivedMarks = 0;
 
        $ppcCreated = isProjectPlanReady($p['project_id']); // [cite: 92]

        // 1. DPR Completed
        $projectMaxMarks += $perProj['dpr']; // [cite: 170]
        if (in_array($p['dpr_status'], [3, 4]) || ($p['dpr_status'] == 2 && !empty($p['pro_start_date']))) { // [cite: 171]
            $projectReceivedMarks += $perProj['dpr']; // [cite: 171]
        }

        // 2. Technical Sanction
        $projectMaxMarks += $perProj['tech']; // [cite: 172]
        if ($p['technical_sanction'] == 3 || ($p['technical_sanction'] == 1 && !empty($p['technical_sanction_date']))) { // [cite: 173]
            $projectReceivedMarks += $perProj['tech']; // [cite: 173]
        }

        // 3. Administrative Sanction
        $projectMaxMarks += $perProj['admins']; // [cite: 174]
        if ($p['administrative_sanction'] == 3 || ($p['administrative_sanction'] == 1 && !empty($p['administrative_sanction_date']))) { // [cite: 175]
            $projectReceivedMarks += $perProj['admins']; // [cite: 175]
        }

        // 4. Tender Floated & 8. Tender Successful
        $projectMaxMarks += $perProj['tenderFloated']; // [cite: 176]
        if ($p['tender_successful'] == 1) { $projectReceivedMarks += $perProj['tenderFloated']; } // [cite: 177]
        $projectMaxMarks += $perProj['tenderSuc']; // [cite: 185]
        if ($p['tender_successful'] == 1) { $projectReceivedMarks += $perProj['tenderSuc']; } // [cite: 186]

        // 5. Technical Evaluation
        $projectMaxMarks += $perProj['techEv']; // [cite: 178]
        if ($p['technical_evaluation'] == 1 && !empty($p['technical_evaluation_date'])) { $projectReceivedMarks += $perProj['techEv']; } // [cite: 179]

        // 6. Financial Evaluation
        $projectMaxMarks += $perProj['finanEv']; // [cite: 181]
        if ($p['financial_evaluation'] == 1 && !empty($p['financial_evaluation_date'])) { $projectReceivedMarks += $perProj['finanEv']; } // [cite: 182]

        // 7. Financial Sanction
        $projectMaxMarks += $perProj['finanSanc']; // [cite: 183]
        if ($p['financial_sanction'] == 1 && !empty($p['financial_sanction_date'])) { $projectReceivedMarks += $perProj['finanSanc']; } // [cite: 184]

        // 9. LOI Issued
        $projectMaxMarks += $perProj['lio']; // [cite: 187]
        if ($p['loi_issued'] == 1 && !empty($p['loi_date'])) { $projectReceivedMarks += $perProj['lio']; } // [cite: 188]

        // 10. Agreement Signed
        $projectMaxMarks += $perProj['agree']; // [cite: 189]
        if ($p['agreement_signed'] == 1 && !empty($p['agreement_date'])) { $projectReceivedMarks += $perProj['agree']; } // [cite: 190]

        // 11. Work Order Issued
        $projectMaxMarks += $perProj['woi']; // [cite: 191]
        if ($p['work_order_issued'] == 1 && !empty($p['work_order_issued_date'])) { $projectReceivedMarks += $perProj['woi']; } // [cite: 192]

        // 12. Design Drawing
        $projectMaxMarks += $perProj['designDrawing']; // [cite: 193]
        if ($p['design_drawing_status'] == 2) { $projectReceivedMarks += $perProj['designDrawing']; } // [cite: 194]

        // 13. PPC Plan Approval
        $projectMaxMarks += $perProj['ppc']; // [cite: 195]
        $ppcApp = $CI->db->select('project_plan_status')->where('project_id', $p['project_id'])->get('tbl_project_plan_approval')->row_array(); // [cite: 22]
        $ppcVerified = $ppcApp['project_plan_status'] ?? 0; // [cite: 93]
        if ($p['work_order_issued'] == 1 && $ppcCreated === 'Yes' && $ppcVerified == 1) { $projectReceivedMarks += $perProj['ppc']; } // [cite: 196]

        // 14. Physical Progress Percentage
        $projectMaxMarks += $perProj['physical']; // [cite: 197]
        if ($ppcCreated === 'Yes') { // [cite: 198]
            $physicalActual = (float)($p['physical_progress'] ?? 0); // [cite: 198]
            $physicalExpected = (float)($p['requiredPhysicalPercentage'] ?? 0); // [cite: 199]
            if ($physicalExpected > 0) { // [cite: 199]
                $projectReceivedMarks += round($perProj['physical'] * min($physicalActual / $physicalExpected, 1), 2); // [cite: 199, 200]
            }
        }

        // 15. Physical Progress Timeline (Days)
        $projectMaxMarks += $perProj['physicalDays']; // [cite: 200]
        if ($ppcCreated === 'Yes' && !empty($p['work_order_issued_date'])) { // [cite: 201, 202]
            $prog = $CI->db->select('progress_date')->where('project_id', $p['project_id'])->order_by('progress_date', 'DESC')->limit(1)->get('tbl_project_progress')->row_array(); // [cite: 18, 19]
            if (!empty($prog)) {
                $days = (strtotime($prog['progress_date']) - strtotime($p['work_order_issued_date'])) / 86400; // [cite: 201, 202]
                if ($days <= 8) { $projectReceivedMarks += $perProj['physicalDays']; } // [cite: 203]
                elseif ($days <= 15) { $projectReceivedMarks += round($perProj['physicalDays'] * 0.5, 2); } // [cite: 204]
                elseif ($days > 15) { $projectReceivedMarks += round($perProj['physicalDays'] * 0.25, 2); } // [cite: 205]
            }
        }

        // 16. Photo Uploaded Timeline
        $projectMaxMarks += $perProj['photo']; // [cite: 206]
        if ($p['work_order_issued'] == 1) { // [cite: 207]
            $photo = $CI->db->select('created_on')->where(['project_id' => $p['project_id'], 'is_deleted' => 0])->order_by('id', 'DESC')->limit(1)->get('tbl_project_photo')->row_array(); // [cite: 24, 25]
            if (!empty($photo)) {
                $days = (strtotime(date('Y-m-d')) - strtotime($photo['created_on'])) / 86400; // [cite: 208]
                $projectReceivedMarks += ($days <= 8) ? $perProj['photo'] : round($perProj['photo'] / 2, 2); // [cite: 209, 210]
            }
        }

        // 17. NOC Progress
        $projectMaxMarks += $perProj['noc']; // [cite: 211]
        if ((int)$p['noc_required'] == 0) { // [cite: 212]
            $projectReceivedMarks += $perProj['noc']; // [cite: 212]
        } else {
            $noc = $CI->db->select('COUNT(id) as total_noc, SUM(CASE WHEN noc_status = 1 THEN 1 ELSE 0 END) as completed_noc')->where('project_id', $p['project_id'])->get('tbl_project_noc')->row_array(); // [cite: 14, 15]
            if (!empty($noc) && (int)$noc['total_noc'] > 0) { // [cite: 213]
                $total = (int)$noc['total_noc']; // [cite: 213]
                $completed = (int)$noc['completed_noc']; // [cite: 214]
                $projectReceivedMarks += ($completed === $total) ? $perProj['noc'] : round($perProj['noc'] * ($completed / $total), 2); // [cite: 214, 215, 216]
            }
        }

        // 18. Remarks Updation
        $projectMaxMarks += $perProj['remark']; // [cite: 216]
        if (!empty($p['last_remark_date'])) { // [cite: 217]
            $days = floor((time() - strtotime($p['last_remark_date'])) / 86400); // [cite: 217]
            if ($days <= 8) { $projectReceivedMarks += $perProj['remark']; } // [cite: 218]
        }

        // 19. KML Geofencing
        $projectMaxMarks += $perProj['kml']; // [cite: 219]
        if ((int)$p['kml_uploaded'] === 1) { $projectReceivedMarks += $perProj['kml']; } // [cite: 220]

        // 20. ATR Inspection Marks
        $projectMaxMarks += $perProj['inspection']; // [cite: 221]
        $atr = getProjectATRSummaryData($p['project_id']); // [cite: 121]
        $projectReceivedMarks += inspectionMarksReceived($atr, $perProj['inspection']); // [cite: 123]

        // 21. Show Cause Status
        $projectMaxMarks += $perProj['showCause']; // [cite: 222]
        $scn = $CI->db->select('scn_response_status')->from('tbl_scn')->where('project_id', $p['project_id'])->order_by('id', 'DESC')->limit(1)->get()->row_array(); // [cite: 125, 126]
        $scnStatus = $scn['scn_response_status'] ?? null; // [cite: 127]
        if ($scnStatus === null || (int)$scnStatus === 1) { $projectReceivedMarks += $perProj['showCause']; } // [cite: 223]

        // 22. Invoice Processing
        $projectMaxMarks += $perProj['invoice']; // [cite: 224]
        $invoiceCounts = getInvoiceCounts($CI, $p['project_id']); // [cite: 154]
        $projectReceivedMarks += invoiceMarksReceived($invoiceCounts['invoice_raised'], $invoiceCounts['invoice_processed'], $perProj['invoice']); // [cite: 157]

        // 23. UC Upload Verification
        $projectMaxMarks += $perProj['ucUpload']; // [cite: 225]
        $projectFinance = $CI->db->query("
            SELECT f.project_id, f.total_fund_sanctioned, COALESCE(u.total_uc_uploaded, 0) AS total_uc_uploaded
            FROM (SELECT project_id, SUM(fund_sanctioned_amount) AS total_fund_sanctioned FROM tbl_project_donar_agency_mapping WHERE project_id = ".$CI->db->escape($p['project_id'])." GROUP BY project_id) f
            LEFT JOIN (SELECT project_id, SUM(uc_amount) AS total_uc_uploaded FROM tbl_project_agency_uc WHERE status = 1 GROUP BY project_id) u ON u.project_id = f.project_id
        ")->row_array(); // [cite: 143, 144, 145]
        $fund = $projectFinance['total_fund_sanctioned'] ?? 0;
        $ucUploaded = $projectFinance['total_uc_uploaded'] ?? 0;
        $projectReceivedMarks += ucUploadMarksReceived($fund, $ucUploaded, $perProj['ucUpload']); // [cite: 148]

        // 24. Field Testing
        $projectMaxMarks += $perProj['fieldTesting']; // [cite: 226]
        $latestTesting = getLatestFieldTesting($CI, $p['project_id']); // [cite: 151]
        $projectReceivedMarks += fieldTestingMarksReceived($latestTesting, $perProj['fieldTesting']); // [cite: 153]

        // 25. Bhumipoojan & 26. Lokarpan Events
        foreach ([1 => 'bhoomi', 2 => 'lokarpan'] as $typeId => $key) {
            $projectMaxMarks += $perProj[$key]; // [cite: 227, 228]
            $evt = $CI->db->select('status')->where(['project_id' => $p['project_id'], 'event_type' => $typeId, 'is_deleted' => 0])->order_by('id', 'DESC')->limit(1)->get('tbl_project_bhoomipoojan_records')->row_array(); // [cite: 128, 129, 133, 134]
            if (!empty($evt)) {
                $projectReceivedMarks += ((int)$evt['status'] === 2) ? $perProj[$key] : round($perProj[$key] / 2, 3); // [cite: 131, 132, 136, 137]
            }
        }

        // 27. Manpower Deployment
        $projectMaxMarks += $perProj['manPower']; // [cite: 229]
        $manpower = $CI->db->select('manpower_machinery_date')->where('project_id', $p['project_id'])->order_by('manpower_machinery_date', 'DESC')->limit(1)->get('tbl_project_manpower_machinery')->row_array(); // [cite: 138, 139]
        $projectReceivedMarks += manpowerMachineryMarksReceived($manpower['manpower_machinery_date'] ?? null, $perProj['manPower']); // [cite: 141]

        // 28. Mandatory Documents Upload
        if ($docSummary['total'] > 0) { // [cite: 230]
            $projectMaxMarks += $docUploadPerProject; // [cite: 230]
            $projectReceivedMarks += round($docUploadPerProject * $docSummary['ratio'], 2); // [cite: 160, 231]
        }

        return [
            'project_id'     => $p['project_id'],
            'project_title'  => $p['project_title'],
            'max_marks'      => round($projectMaxMarks, 2), // [cite: 231]
            'obtained_marks' => round($projectReceivedMarks, 2) // [cite: 232]
        ];
    }
}



if (!defined('BASEPATH')) exit('No direct script access allowed');

if (!function_exists('get_project_document_upload_summary')) {
    function get_project_document_upload_summary($projectId)
    {
        // CodeIgniter ka instance access karne ke liye
        $CI =& get_instance();

        $projectId = (int)$projectId;

        // DB query execute karenge
        $row = $CI->db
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
}