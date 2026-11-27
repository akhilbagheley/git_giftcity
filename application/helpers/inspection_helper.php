<?php
defined('BASEPATH') or exit('No direct script access allowed');

function inspectionStatusText($atr)
{
    if ((int)$atr->alloted === 0) {
        return 'No Inspection Allotted';
    }

    if ((int)$atr->approved_completed > 0) {
        return 'Action Taken Approved';
    }

    if ((int)$atr->action_completed > 0) {
        return 'Action Taken Submitted';
    }

    if ((int)$atr->ins_completed > 0) {
        return 'Inspection Report Submitted';
    }

    return 'Inspection Allotted';
}


function inspectionMarksReceived($atr, $perProjectMarks)
{
    if ((int)$atr->approved_completed > 0) {
        return round($perProjectMarks, 2);        // 100%
    }

    if ((int)$atr->action_completed > 0) {
        return round($perProjectMarks * 0.5, 2);  // 50%
    }

    return 0;
}

function inspectionRowClass($atr)
{
    if ((int)$atr->approved_completed > 0) {
        return 'ok';
    }

    if ((int)$atr->action_completed > 0) {
        return 'warn';
    }

    if ((int)$atr->alloted === 1) {
        return 'neutral';
    }

    return 'neutral';
}

function inspectionProjectConsidered($atr)
{
    return ((int)$atr->alloted === 1) ? 1 : '';
}
function inspectionMarksDistribution($atr, $perProjectMarks)
{
    return ((int)$atr->alloted === 1)
        ? round($perProjectMarks, 2)
        : '';
}




function getOverallATRSummary()
{
    $ci =& get_instance();

    $projects = $ci->db
        ->select('id')
        ->from('tbl_project')
        ->where('is_deleted', 0)
        ->get()
        ->result();

    $res = [
        'alloted'            => 0,
        'ins_completed'      => 0,
        'ins_pending'        => 0,
        'action_completed'   => 0,
        'action_pending'     => 0,
        'approved_completed' => 0,
        'approved_pending'   => 0
    ];

    foreach ($projects as $project) {
        $summary = getProjectATRSummaryData($project->id);

        $res['alloted']            += $summary->alloted;
        $res['ins_completed']      += $summary->ins_completed;
        $res['ins_pending']        += $summary->ins_pending;
        $res['action_completed']   += $summary->action_completed;
        $res['action_pending']     += $summary->action_pending;
        $res['approved_completed'] += $summary->approved_completed;
        $res['approved_pending']   += $summary->approved_pending;
    }

    return (object)$res;
}

if (!function_exists('get_inspection_report_details')) {
    function get_inspection_report_details($InspectionSummaryId) {
        // CodeIgniter ka instance lene ke liye (kyunki helper me direct $this kaam nahi karta)
        $CI =& get_instance();
        
        // Agar ID missing ho toh empty array return karein
        if (empty($InspectionSummaryId)) {
            return [
                'AllotmentProjectDetailsData' => null,
                'reports' => []
            ];
        }

        // 1. Get project details under the summary
        // Note: 'id' column ko ambiguous hone se bachane ke liye table name prefix kiya hai
        $sqlAllotmentProjectDetails = "SELECT tbl_project.project_title, tbl_inspection_summary.*
                                       FROM tbl_inspection_summary
                                       JOIN tbl_project ON tbl_project.project_id = tbl_inspection_summary.project_id
                                       WHERE tbl_inspection_summary.id = $InspectionSummaryId";
        $AllotmentProjectDetailsData = $CI->CommonMdl->SinglerawQueryObj($sqlAllotmentProjectDetails);

        // 2. Get all inspection reports under the summary
        $sqlInspection = "SELECT tbl_project_inspection_allotments.officer_id, tbl_project_inspection_reports.*,
                                CONCAT(tbl_user.user_full_name, ' (', IFNULL(tbl_user.user_designation, 'N/A'), ')') AS inspection_officer_details
                          FROM tbl_project_inspection_reports
                          JOIN tbl_project_inspection_allotments ON tbl_project_inspection_allotments.id = tbl_project_inspection_reports.inspection_allotments_id
                          JOIN tbl_user ON tbl_user.user_id = tbl_project_inspection_allotments.officer_id
                          WHERE tbl_project_inspection_reports.inspection_summary_id = $InspectionSummaryId";
        $InspectionReport = $CI->CommonMdl->rawQueryObj($sqlInspection);
        
        $finalData = [];
        if (!empty($InspectionReport)) {
            foreach ($InspectionReport as $report) {
                // Fetch Observations for this report
                $sqlObservation = "SELECT * FROM tbl_project_inspection_observations 
                                   WHERE inspection_report_id = $report->id";
                $observations = $CI->CommonMdl->rawQueryObj($sqlObservation);
                
                // Convert objects to array + add sub array
                $finalData[] = [
                    "report" => $report,
                    "observations" => $observations
                ];
            }
        }

        // Return compiled data
        return [
            'AllotmentProjectDetailsData' => $AllotmentProjectDetailsData,
            'reports' => $finalData
        ];
    }
}

