<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Agency List</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- DataTables CSS -->
    <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>
</head>

<body>
    <?php $this->load->view('common/dashheader'); ?>
    <style>
        .ok {
            background-color: #e8f5e9;
        }

        .warn {
            background-color: #fff8e1;
        }

        .danger {
            background-color: #fdecea;
        }

        .neutral {
            background-color: #f5f5f5;
        }

        /* Add these styles to your existing CSS */
        #search-info {
            font-size: 14px;
            color: #6c757d;
            margin-bottom: 10px;
        }

        .pagination {
            margin-top: 20px;
        }

        .page-link {
            color: #007bff;
        }

        .page-item.active .page-link {
            background-color: #007bff;
            border-color: #007bff;
        }

        /* Highlight search results */
        .highlight {
            background-color: yellow;
            font-weight: bold;
        }

        /* Loading indicator */
        .loading {
            text-align: center;
            padding: 20px;
            color: #6c757d;
        }


        /* Sticky header background fix */
        .project-table thead th {
            z-index: 1030;
        }

        /* ===== SIMPLE ROW COLORING BASED ON MARKS RECEIVED ===== */
        /* These classes will be applied to individual cells within each section */

        /* Red background for cells in sections with no marks */
        td.section-no-marks {
            background-color: #ffcdd2 !important;
        }

        /* Green background for cells in sections with marks */
        td.section-has-marks {
            background-color: #c8e6c9 !important;
        }

        /* Section color overrides all other colors including status colors */
        td.ok.section-has-marks,
        td.warn.section-has-marks,
        td.danger.section-has-marks,
        td.neutral.section-has-marks {
            background-color: #c8e6c9 !important;
        }

        td.ok.section-no-marks,
        td.warn.section-no-marks,
        td.danger.section-no-marks,
        td.neutral.section-no-marks {
            background-color: #ffcdd2 !important;
        }

        .search-grid {
            display: grid;
            grid-template-columns: 450px auto;
            gap: 12px;
            align-items: end;
        }

        .search-item {
            display: flex;
            flex-direction: column;
        }

        .search-actions {
            justify-self: end;
        }

        /* Mobile friendly */
        @media (max-width: 768px) {
            .search-grid {
                grid-template-columns: 1fr;
            }

            .search-actions {
                justify-self: stretch;
            }

            .search-actions .btn {
                width: 100%;
            }
        }
    </style>

    <?php
    function dprStatusText($status, $startDate)
    {
        if ($status == 4) {
            return 'Not Required';
        }

        if ($status == 3) {
            return 'Tender Without DPR';
        }

        if ($status == 2) {
            if (!empty($startDate)) {
                return 'Completed (Date Updated)';
            }
            return 'Completed (Date Not Updated)';
        }

        if ($status == 1) {
            return 'Pending';
        }

        return 'Blank (Not Marked)';
    }

    function dprMarksReceived($status, $startDate, $perProjectMarks)
    {
        // full marks only in these cases
        if (
            $status == 4 ||
            $status == 3 ||
            ($status == 2 && !empty($startDate))
        ) {
            return round($perProjectMarks, 3);
        }

        return 0;
    }

    function dprRowClass($status, $startDate)
    {
        if (
            $status == 4 ||
            $status == 3 ||
            ($status == 2 && !empty($startDate))
        ) {
            return 'ok';
        }

        return 'warn';
    }
    ?>

    <!-- For Technical Sanction -->
    <?php
    function techStatusText($status, $date)
    {
        if ($status == 3) {
            return 'Not Required';
        }

        if ($status == 1) {
            if (!empty($date)) {
                return 'Completed (Date Updated)';
            }
            return 'Completed (Date Not Updated)';
        }

        if ($status == 2) {
            return 'Pending';
        }

        return 'Blank (Not Marked)';
    }

    function techMarksReceived($status, $date, $perProjectMarks)
    {
        if (
            $status == 3 ||
            ($status == 1 && !empty($date))
        ) {
            return round($perProjectMarks, 2); // FLOAT
        }

        return 0;
    }

    function techRowClass($status, $date)
    {
        if (
            $status == 3 ||
            ($status == 1 && !empty($date))
        ) {
            return 'ok';
        }

        return 'warn';
    }
    ?>

    <?php

    function adminisStatusText($status, $administrative_sanction_date)
    {
        if ($status == 3) {
            return 'Not Required';
        }

        if ($status == 1) {
            if (!empty($administrative_sanction_date)) {
                return 'Completed (Date Updated)';
            }
            return 'Completed (Date Not Updated)';
        }

        if ($status == 2) {
            return 'Pending';
        }

        return 'Blank (Not Marked)';
    }


    function adminisMarksReceived($status, $administrative_sanction_date, $perProjectMarks)
    {
        if (
            $status == 3 ||
            ($status == 1 && !empty($administrative_sanction_date))
        ) {
            return round($perProjectMarks, 2); // FLOAT
        }

        return 0;
    }

    function adminisRowClass($status, $administrative_sanction_date)
    {
        if (
            $status == 3 ||
            ($status == 1 && !empty($administrative_sanction_date))
        ) {
            return 'ok';
        }

        return 'warn';
    }
    ?>
    <!-- Tender Floated -->
    <?php

    function tenderStatusText($status)
    {
        if ($status == 1) return 'Yes';
        if ($status == 0) return 'No';
        return 'Blank';
    }

    function tenderMarksReceived($status, $perProjectMarks)
    {
        if ($status == 1) {
            return round((float)$perProjectMarks, 2);
        }

        return 0;
    }
    function tenderRowClass($status)
    {
        if ($status == 1) return 'ok';
        if ($status == 0) return 'warn';
        return 'neutral';
    }
    ?>
    <!-- Tech evaluation -->
    <?php
    function techEvalStatusText($status, $technical_evaluation_date)
    {
        if ($status == null) {
            return 'Blank (Not Marked)';
        }

        if ((int)$status == 1) {
            if (!empty($technical_evaluation_date)) {
                return 'Completed (Date Updated)';
            }
            return 'Completed (Date Not Updated)';
        }

        if ((int)$status == 0) {
            return 'Pending';
        }

        return 'Blank (Not Marked)';
    }
    function techEvalMarksReceived($status, $technical_evaluation_date, $perProjectMarks)
    {
        if ((int)$status == 1 && !empty($technical_evaluation_date)) {
            return round((float)$perProjectMarks, 2);
        }

        return 0;
    }
    function techEvalRowClass($status, $technical_evaluation_date)
    {
        if ($status == null) {
            return 'neutral';
        }

        if ((int)$status == 1) {
            return 'ok';
        }
        return 'warn';
    }

    ?>
    <!-- Financial Evaluation -->
    <?php
    function finanEvalStatusText($status, $financial_evaluation_date)
    {
        if ($status === null) {
            return 'Blank (Not Marked)';
        }

        if ((int)$status === 1) {
            return !empty($financial_evaluation_date)
                ? 'Completed (Date Updated)'
                : 'Completed (Date Not Updated)';
        }

        if ((int)$status === 0) {
            return 'Pending';
        }

        return 'Blank (Not Marked)';
    }
    function finanEvalMarksReceived($status, $financial_evaluation_date, $perProjectMarks)
    {
        if ((int)$status == 1 && !empty($financial_evaluation_date)) {
            return round((float)$perProjectMarks, 2);
        }

        return 0;
    }
    function finanEvalRowClass($status, $financial_evaluation_date)
    {
        if ($status === null) {
            return 'neutral'; // grey
        }

        if ((int)$status === 1) {
            return !empty($financial_evaluation_date)
                ? 'ok'
                : 'warn';
        }

        return 'warn';
    }
    ?>
    <?php
    function finanSancStatusText($status, $financial_sanction_date)
    {
        if ($status === null) {
            return 'Blank (Not Marked)';
        }

        if ((int)$status === 1) {
            return !empty($financial_sanction_date)
                ? 'Completed (Date Updated)'
                : 'Completed (Date Not Updated)';
        }

        if ((int)$status === 0) {
            return 'Pending';
        }

        return 'Blank (Not Marked)';
    }
    function finanSancMarksReceived($status, $financial_sanction_date, $perProjectMarks)
    {
        if ((int)$status == 1 && !empty($financial_sanction_date)) {
            return round((float)$perProjectMarks, 2);
        }

        return 0;
    }
    function finanSancRowClass($status, $financial_sanction_date)
    {
        if ($status === null) {
            return 'neutral';
        }

        if ((int)$status === 1) {
            return !empty($financial_sanction_date)
                ? 'ok'
                : 'warn';
        }

        return 'warn';
    }
    ?>

    <?php

    function tenderSucStatusText($status)
    {
        if ($status === 1) return 'Yes';
        if ($status === 0) return 'No';
        if ($status === 2) return 'In Progress';
        return 'Blank';
    }

    function tenderSucMarksReceived($status, $perProjectMarks)
    {
        if ($status === 1) {
            return round((float) $perProjectMarks, 2);
        }
        return 0;
    }


    function tenderSucRowClass($status)
    {
        if ($status === 1) return 'ok';
        if ($status === 2) return 'progress';
        if ($status === 0) return 'warn';
        return 'neutral';
    }
    ?>

    <?php

    function loiStatusText($status)
    {
        if ($status === null) {
            return 'Blank';
        }

        if ((int)$status === 1) {
            return 'Yes';
        }

        if ((int)$status === 0) {
            return 'No';
        }

        return 'Blank';
    }

    function lioMarksReceived($status, $loi_date, $perProjectMarks)
    {
        // Marks only if Yes AND date available
        if ((int)$status === 1 && !empty($loi_date)) {
            return round((float)$perProjectMarks, 2);
        }

        return 0;
    }

    function lioRowClass($status, $loi_date)
    {
        if ($status === null) {
            return 'neutral';
        }

        if ((int)$status === 1) {
            return !empty($loi_date)
                ? 'ok'
                : 'warn';
        }

        return 'warn';
    }

    function agreeStatusText($agreement_signed)
    {
        if ($agreement_signed === null) {
            return 'Blank';
        }

        if ((int)$agreement_signed === 1) {
            return 'Yes';
        }

        if ((int)$agreement_signed === 0) {
            return 'No';
        }

        return 'Blank';
    }

    function agreeMarksReceived($agreement_signed, $agreement_date, $perProjectMarks)
    {
        // Full marks only if signed AND date available
        if ((int)$agreement_signed === 1 && !empty($agreement_date)) {
            return round((float)$perProjectMarks, 2);
        }

        return 0;
    }

    function agreeRowClass($agreement_signed, $agreement_date)
    {
        if ($agreement_signed === null) {
            return 'neutral';          // grey
        }

        if ((int)$agreement_signed === 1) {
            return !empty($agreement_date)
                ? 'ok'
                : 'warn';
        }

        return 'warn';
    }

    // <!-- Work Order Issue -->
    function woiStatusText($status, $work_order_issued_date)
    {
        if ($status === null) {
            return 'Blank (Not Marked)';
        }

        if ((int)$status === 1) {
            return !empty($work_order_issued_date)
                ? 'Yes (Date Updated)'
                : 'Yes (Date Not Updated)';
        }

        if ((int)$status === 0) {
            return 'No';
        }

        return 'Blank (Not Marked)';
    }
    function woiMarksReceived($status, $work_order_issued_date, $perProjectMarks)
    {
        if ((int)$status == 1 && !empty($work_order_issued_date)) {
            return round((float)$perProjectMarks, 2);
        }

        return 0;
    }
    function woiRowClass($status, $work_order_issued_date)
    {
        if ($status === null) {
            return 'neutral';
        }

        if ((int)$status === 1) {
            return !empty($work_order_issued_date)
                ? 'ok'
                : 'warn';
        }

        return 'warn';
    }
    // <!-- Design & Drawing -->

    function designdrawingStatusText($status)
    {
        if ($status === null) {
            return 'Not Created';
        }

        if ((int)$status === 2) {
            return 'Created / Approved';
        }

        if ((int)$status === 3) {
            return 'Created/Pending';
        }

        return 'Not Created';
    }

    function designdrawingMarksReceived($status, $perProjectMarks)
    {
        // Marks only when Approved
        if ((int)$status === 2) {
            return round((float)$perProjectMarks, 2);
        }

        return 0;
    }

    function designdrawingRowClass($status)
    {
        if ($status === null) {
            return 'neutral';
        }

        if ((int)$status === 2) {
            return 'ok';
        }

        if ((int)$status === 3) {
            return 'warn';
        }

        return 'neutral';
    }

    function ppcStatusText($workOrderIssued, $ppcCreated, $ppcVerified)
    {
        if ((int)$workOrderIssued !== 1) {
            return 'Stage Not Reached (WO Pending)';
        }

        if ($ppcCreated !== 'Yes') {
            return 'Creation Pending (WO Issued)';
        }

        if ((int)$ppcVerified === 1) {
            return 'Created/Verified';
        }

        return 'Created/InCorrect';
    }

    function ppcMarksReceived($workOrderIssued, $ppcCreated, $ppcVerified, $perProjectMarks)
    {
        if (
            (int)$workOrderIssued === 1 &&
            $ppcCreated === 'Yes' &&
            (int)$ppcVerified === 1
        ) {
            return round((float)$perProjectMarks, 2);
        }

        return 0;
    }

    function ppcRowClass($workOrderIssued, $ppcCreated, $ppcVerified)
    {
        if ((int)$workOrderIssued !== 1) {
            return 'neutral';
        }

        if ($ppcCreated !== 'Yes') {
            return 'warn';
        }

        if ((int)$ppcVerified === 1) {
            return 'ok';
        }

        return 'warn';
    }

    // <!-- Physical progress -->

    function physicalStatusText($ppcCreated)
    {
        return ($ppcCreated === 'Yes')
            ? 'Project Plan Created'
            : 'Not Created';
    }

    function physicalMarksReceived($ppcCreated, $physicalRatio, $perProjectMarks)
    {
        if (strtolower($ppcCreated) !== 'yes') {
            return 0;
        }

        if ($physicalRatio <= 0) {
            return 0;
        }

        // Cap ratio at 1 (100%)
        $effectiveRatio = min($physicalRatio, 1);

        return round($perProjectMarks * $effectiveRatio, 2);
    }

    function physicalRowClass($ppcCreated)
    {
        if ($ppcCreated === 'Yes') {
            return 'ok';
        }
        return 'warn';
    }

    // <!-- Physical progress With Days -->
    function physicalDaysStatusText($ppcCreated, $daysStatus)
    {
        if (strtolower(trim($ppcCreated)) !== 'yes') {
            return 'Not Applicable (Plan not created)';
        }

        $allowedStatuses = [
            'Updated Within 8 Days',
            'Updated 8-15 Days',
            'Updated More than 15 Days',
        ];

        if (in_array($daysStatus, $allowedStatuses, true)) {
            return $daysStatus;
        }

        return 'Not Updated';
    }
    function physicalDaysMarksReceived($ppcCreated, $daysStatus, $perProjectMarks)
    {
        if (strtolower($ppcCreated) !== 'yes') {
            return 0;
        }

        switch ($daysStatus) {

            case 'Updated Within 8 Days':
                return round($perProjectMarks, 2);

            case 'Updated 8-15 Days':
                return round($perProjectMarks * 0.5, 2);

            case 'Updated More than 15 Days':
                return round($perProjectMarks * 0.25, 2);

            default:
                return 0;
        }
    }

    function physicalDaysRowClass($daysStatus)
    {
        switch ($daysStatus) {
            case 'Updated Within 8 Days':
                return 'ok';
            case 'Updated 8-15 Days':
                return 'warn';
            case 'Updated More than 15 Days':
                return 'danger';
            default:
                return 'neutral';
        }
    }



    if (!function_exists('woPhotoStatusText')) {
        function woPhotoStatusText($workOrderIssued, $photoDate)
        {
            if ((int)$workOrderIssued !== 1) {
                return 'WO Not Issued';
            }

            if (empty($photoDate)) {
                return 'WO Issued No Photo Uploaded';
            }

            $days = (strtotime(date('Y-m-d')) - strtotime($photoDate)) / 86400;
            $days = (int)$days;

            if ($days <= 8) {
                return 'WO Issued/ Photo Uploaded in Last 8 Days';
            }

            return 'WO Issued/ Photo Uploaded beyond 8 Days';
        }
    }
    function woPhotoMarksReceive($workOrderIssued, $photoDate, $perProjectMarks)
    {
        if ((int)$workOrderIssued !== 1 || empty($photoDate)) {
            return 0;
        }

        $days = (strtotime(date('Y-m-d')) - strtotime($photoDate)) / 86400;
        $days = (int)$days;

        if ($days <= 8) {
            return round((float)$perProjectMarks, 2);
        }

        // beyond 8 days → half marks (example rule)
        return round($perProjectMarks / 2, 2);
    }

    function woPhotoRowClass($workOrderIssued, $photoDate)
    {
        if ($workOrderIssued === null) {
            return 'neutral';
        }

        if ((int)$workOrderIssued === 0) {
            return 'warn';
        }

        if ((int)$workOrderIssued === 1) {

            if (empty($photoDate)) {
                return 'warn';
            }

            $days = (strtotime(date('Y-m-d')) - strtotime($photoDate)) / 86400;
            $days = (int)$days;

            return ($days <= 8) ? 'ok' : 'danger';
        }

        return 'neutral';
    }

    function nocStatusText($status)
    {
        switch ($status) {
            case 'Completed':
                return 'Completed';

            case 'Created':
                return 'Created';

            case 'Not Required':
                return 'Not Required';

            case 'Not Created':
            default:
                return 'Not Created';
        }
    }

    function nocMarksReceived($status, $ratio, $perProjectMarks)
    {
        if ($status === 'Completed' || $status === 'Not Required') {
            return round($perProjectMarks, 2);
        }

        if ($status === 'Created') {
            return round($perProjectMarks * $ratio, 2); // ✅ FIX
        }

        return 0;
    }
    function nocRowClass($status, $ratio = 0)
    {
        // Green
        if ($status === 'Completed' || $status === 'Not Required') {
            return 'ok';
        }

        // Yellow (partially completed)
        if ($status === 'Created' && $ratio > 0) {
            return 'warn';
        }

        // Red (not started)
        if ($status === 'Not Created') {
            return 'danger';
        }

        return 'neutral';
    }

    function remarkStatusText($lastRemarkDate)
    {
        if (empty($lastRemarkDate)) {
            return 'No Remark Updated';
        }

        $days = floor((time() - strtotime($lastRemarkDate)) / 86400);

        return ($days <= 8)
            ? 'Last Remark Updated Within 8 Days'
            : 'Last Remarks Updated More than 8 Days';
    }

    function remarkMarksReceived($lastRemarkDate, $perProjectMarks)
    {
        if (empty($lastRemarkDate)) {
            return 0;
        }

        $days = floor((time() - strtotime($lastRemarkDate)) / 86400);

        return ($days <= 8) ? round($perProjectMarks, 2) : 0;
    }

    function remarkRowClass($lastRemarkDate)
    {
        if (empty($lastRemarkDate)) {
            return 'neutral';
        }

        $days = floor((time() - strtotime($lastRemarkDate)) / 86400);

        return ($days <= 8) ? 'ok' : 'warn';
    }
    function kmlStatusText($kmlUploaded)
    {
        return $kmlUploaded
            ? 'KML Uploaded (At Least One)'
            : 'No KML Uploaded';
    }
    function kmlMarksReceived($kmlUploaded, $perProjectMarks)
    {
        return $kmlUploaded
            ? round((float)$perProjectMarks, 2)
            : 0;
    }

    function kmlRowClass($kmlUploaded)
    {
        if ($kmlUploaded === null) {
            return 'neutral';
        }

        return $kmlUploaded
            ? 'ok'
            : 'warn';
    }


    // Add these helper functions for components that might be missing
    if (!function_exists('showCauseMarksReceived')) {
        function showCauseMarksReceived($scnStatus, $perProjectMarks)
        {
            if ($scnStatus === null || (int)$scnStatus === 1) {
                return round($perProjectMarks, 2);
            }
            return 0;
        }
    }

    if (!function_exists('showCauseRowClass')) {
        function showCauseRowClass($scnStatus)
        {
            if ($scnStatus === null || (int)$scnStatus === 1) {
                return 'ok';
            }
            return 'warn';
        }
    }

    if (!function_exists('showCauseStatusText')) {
        function showCauseStatusText($scnStatus)
        {
            if ($scnStatus === null) {
                return 'Not Issued';
            }
            if ((int)$scnStatus === 1) {
                return 'Responded';
            }
            return 'Issued/Pending';
        }
    }

    if (!function_exists('bhoomipoojanMarksReceived')) {
        function bhoomipoojanMarksReceived($status, $perProjectMarks)
        {
            if ($status === 'completed') {
                return round($perProjectMarks, 2);
            } elseif ($status === 'pending') {
                return round($perProjectMarks / 2, 2);
            }
            return 0;
        }
    }

    if (!function_exists('bhoomipoojanRowClass')) {
        function bhoomipoojanRowClass($status)
        {
            if ($status === 'completed') return 'ok';
            if ($status === 'pending') return 'warn';
            return 'neutral';
        }
    }

    if (!function_exists('bhoomipoojanStatusText')) {
        function bhoomipoojanStatusText($status)
        {
            if ($status === 'completed') return 'Completed';
            if ($status === 'pending') return 'Pending';
            return 'Not Marked';
        }
    }

    if (!function_exists('lokarpanMarksReceived')) {
        function lokarpanMarksReceived($status, $perProjectMarks)
        {
            return bhoomipoojanMarksReceived($status, $perProjectMarks);
        }
    }

    if (!function_exists('lokarpanRowClass')) {
        function lokarpanRowClass($status)
        {
            return bhoomipoojanRowClass($status);
        }
    }

    if (!function_exists('lokarpanStatusText')) {
        function lokarpanStatusText($status)
        {
            return bhoomipoojanStatusText($status);
        }
    }

    if (!function_exists('woPhotoMarksReceived')) {
        function woPhotoMarksReceived($workOrderIssued, $photoDate, $perProjectMarks)
        {
            return woPhotoMarksReceive($workOrderIssued, $photoDate, $perProjectMarks);
        }
    }
    ?>


    <main>
        <?php
        /* ================= INITIALIZE TOTALS ================= */
        $dprTotalConsidered  = 0;
        $dprTotalReceived   = 0;

        $techTotalConsidered = 0;
        $techTotalReceived  = 0;

        $adminisTotalConsidered = 0;
        $adminisTotalReceived  = 0;

        $pfTotalConsidered = 0;
        $pfTotalReceived  = 0;

        $tETotalConsidered = 0;
        $tETotalReceived  = 0;

        $fETotalConsidered = 0;
        $fETotalReceived   = 0;

        $fSTotalConsidered = 0;
        $fSTotalReceived   = 0;

        $tSTotalConsidered = 0;
        $tSTotalReceived   = 0;

        $lioTotalConsidered = 0;
        $lioTotalReceived   = 0;

        $agreeSignedTotalConsidered = 0;
        $agreeSignedTotalReceived   = 0;

        $woiTotalConsidered = 0;
        $woiTotalReceived   = 0;

        $DDTotalConsidered = 0;
        $DDTotalReceived   = 0;

        $ppcTotalConsidered = 0;
        $ppcTotalReceived   = 0;

        $physicalTotalConsidered = 0;
        $physicalTotalReceived   = 0;

        $physicalDaysTotalConsidered = 0;
        $physicalDaysTotalReceived   = 0;

        $photoTotalConsidered = 0;
        $photoTotalReceived   = 0;

        $nocTotalConsidered = 0;
        $nocTotalReceived   = 0;

        $remarkTotalConsidered = 0;
        $remarkTotalReceived   = 0;

        $kmlTotalConsidered = 0;
        $kmlTotalReceived   = 0;

        $inspectionTotalConsidered = 0;
        $inspectionTotalReceived   = 0;

        $showCauseTotalConsidered = 0;
        $showCauseTotalReceived   = 0;

        $bhumiTotalConsidered = 0;
        $bhumiTotalReceived   = 0;

        $lokarpanTotalConsidered = 0;
        $lokarpanTotalReceived   = 0;

        $mpTotalConsidered = 0;
        $mpTotalReceived   = 0;

        $ucTotalConsidered = 0;
        $ucTotalReceived   = 0;

        $invoiceTotalConsidered = 0;
        $invoiceTotalReceived   = 0;

        $fieldTestingTotalReceived = 0;
        $invoiceTotalConsidered = 0;

        $docTotalConsidered = 0;
        $docTotalReceived   = 0;


        /* ============== FIRST PASS : CALCULATE TOTALS ============== */
        foreach ($projects as $p) {

            $dprTotalReceived += dprMarksReceived($p['dpr_status'], $p['pro_start_date'], $dprPerProject);
            $techTotalReceived += techMarksReceived($p['technical_sanction'], $p['technical_sanction_date'], $techPerProject);
            $adminisTotalReceived += adminisMarksReceived($p['administrative_sanction'], $p['administrative_sanction_date'], $adminsPerProject);
            $pfTotalReceived += tenderMarksReceived($p['tender_successful'], $tenderFloatedPerProject);
            $tETotalReceived += techEvalMarksReceived($p['technical_evaluation'], $p['technical_evaluation_date'], $techEvPerProject);
            $fETotalReceived += finanEvalMarksReceived($p['financial_evaluation'], $p['financial_evaluation_date'], $finanEvPerProject);
            $fSTotalReceived += finanSancMarksReceived($p['financial_sanction'], $p['financial_sanction_date'], $finaSancPerProject);
            $tSTotalReceived += tenderSucMarksReceived($p['tender_successful'], $tenderSucPerProject);
            $lioTotalReceived += lioMarksReceived($p['loi_issued'], $p['loi_date'], $lioPerProject);
            $agreeSignedTotalReceived += agreeMarksReceived($p['agreement_signed'], $p['agreement_date'], $agreePerProject);
            $woiTotalReceived += woiMarksReceived($p['work_order_issued'], $p['work_order_issued_date'], $woiPerProject);
            $DDTotalReceived += designdrawingMarksReceived($p['design_drawing_status'], $designDrawingPerProject);
            $ppcTotalReceived += ppcMarksReceived($p['work_order_issued'], $p['ppc_created'], $p['ppc_verified'], $ppcPerProject);
            $physicalTotalReceived += physicalMarksReceived($p['ppc_created'], $p['physical_ratio'], $physicalPerProject);
            $physicalDaysTotalReceived += physicalDaysMarksReceived($p['ppc_created'], $p['physical_days_status'], $physicalDaysPerProject);
            $photoTotalReceived += woPhotoMarksReceive($p['work_order_issued'], $p['photo_date'] ?? null, $photoUploadedPerProject);
            $nocTotalReceived += nocMarksReceived($p['noc_status'], $p['noc_ratio'], $nocPerProject);
            $remarkTotalReceived += remarkMarksReceived($p['last_remark_date'], $remarkPerProject);
            $kmlTotalReceived += kmlMarksReceived($p['kml_uploaded'], $kmlPerProject);
            $inspectionTotalReceived += $p['inspection_marks_received'];
            $showCauseTotalReceived += showCauseMarksReceived($p['scn_response_status'] ?? null, $showCausePerProject);
            $bhumiTotalReceived += bhoomipoojanMarksReceived($p['bhoomi_status'] ?? null, $bhoomiPerProject);
            $lokarpanTotalReceived += lokarpanMarksReceived($p['lokarpan_status'] ?? null, $lokarpanPerProject);
            $mpTotalReceived += $p['manpower_marks_received'];
            $ucTotalReceived = $ucTotalReceived + $p['marksReceived'];
            $invoiceTotalReceived += $p['invoice_marks_received'];
            $fieldTestingTotalReceived += $p['field_testing_marks'];

            $docTotalReceived += $p['doc_marks_received'];

            // Count documents considered
            if ($p['doc_total'] > 0) {
                $docTotalConsidered++;
            }

            if ($p['invoice_raised'] > 0) {
                $invoiceTotalConsidered++;
            }
        }
        //

        $nocTotalReceived = 0;
        foreach ($projects as $p) {
            $nocTotalReceived += nocMarksReceived($p['noc_status'], $p['noc_ratio'], $nocPerProject);
        }
        $specialNOC = $nocTotalReceived;
        /* ============== FINAL TOTAL ================= */
        $totalMarksReceived =
            $dprTotalReceived +
            $techTotalReceived +
            $adminisTotalReceived +
            $pfTotalReceived +
            $tETotalReceived +
            $fETotalReceived +
            $fSTotalReceived +
            $tSTotalReceived +
            $lioTotalReceived +
            $agreeSignedTotalReceived +
            $woiTotalReceived +
            $DDTotalReceived +
            $ppcTotalReceived +
            $physicalTotalReceived +
            $physicalDaysTotalReceived +
            $photoTotalReceived +
            $nocTotalReceived +
            $remarkTotalReceived +
            $kmlTotalReceived +
            $inspectionTotalReceived +
            $showCauseTotalReceived +
            $bhumiTotalReceived +
            $lokarpanTotalReceived +
            $mpTotalReceived +
            $ucTotalReceived +
            $invoiceTotalReceived +
            $fieldTestingTotalReceived +
            $docTotalReceived;


        ?>

        <div class="page-header-view py-2 mb-2">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2>Project Wise Summary</h2>
                    <div class="btn-toolbar">
                        <button class="btn btn-secondary btn-sm" type="button" onclick="window.history.back();">
                            <i class="fa fa-arrow-left"></i> <span class="btn-text">Go Back</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="project-wise-agency-summary">
            <div class="container-fluid">
                <div class="inspection-project-details">
                    <div class="insp-work-desc">
                        <h2 class="work-name">
                            <span class="work-label">Agency</span>
                            <?= htmlspecialchars($agency['agency_name']) ?>
                        </h2>
                    </div>
                </div>
                <div class="media-card-wrapper mb-3">
                    <!-- Rank -->
                    <div class="media-card">
                        <a href="javascript:void(0);" class="media-count-title stretched-link">Rank</a>
                        <div class="icon-toolbar-count">
                            <span class="media-count-no"><?= $data['agency_rank'] ?? 'N/A' ?></span>
                            <i class="mdi mdi-trophy media-card-icon text-warning"></i>
                        </div>
                    </div>

                    <!-- Total Projects -->
                    <div class="media-card">
                        <a href="javascript:void(0);" class="media-count-title stretched-link">
                            Total Projects
                        </a>
                        <div class="icon-toolbar-count">
                            <span class="media-count-no"><?= $total_projects ?></span>
                            <i class="mdi mdi-folder-multiple media-card-icon text-success"></i>
                        </div>
                    </div>
                    <!-- Maximum Marks -->
                    <div class="media-card">
                        <a href="javascript:void(0);" class="media-count-title stretched-link">
                            Maximum Marks
                        </a>
                        <div class="icon-toolbar-count">
                            <span class="media-count-no"><?= $max_marks ?></span>
                            <i class="mdi mdi-target media-card-icon text-primary"></i>
                        </div>
                    </div>
                    <!-- Marks Received -->
                    <div class="media-card">
                        <a href="javascript:void(0);" class="media-count-title stretched-link">
                            Marks Received
                        </a>
                        <div class="icon-toolbar-count">
                            <span class="media-count-no"><?= number_format(array_sum(array_column($projects, 'total_received_marks')), 2) ?></span>
                            <i class="mdi mdi-chart-bar media-card-icon text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="search-grid">
                <div class="search-item">
                    <label for="customSearch" class="form-label">Search Projects</label>
                    <input type="text" id="customSearch" class="form-control" placeholder="Search by project name...">
                </div>
                <div class="search-item">
                    <div class="btn-toolbar">
                        <button id="resetSearch" class="btn btn-secondary">
                            <i class="mdi mdi-refresh"></i> Reset
                        </button>
                        <button type="button" class="btn btn-primary" onclick="exportToExcel()">
                            <i class="mdi mdi-file-excel"></i> Export Excel
                        </button>
                    </div>
                </div>
            </div>
            <div class="table-responsive table-grid-view custom_scrollbar new-table-wrapper normal-table-sticky">
                <table class="project-table table table-bordered text-wrap-table table-striped table-hover summary-table">
                    <?php
                    $sections = [
                        'DPR Completed',
                        'Technical Sanction Completed',
                        'Administrative Sanction Completed',
                        'Tender Floated',
                        'Technical Evaluation Completed',
                        'Financial Evaluation Completed',
                        'Financial Sanction Completed',
                        'Tender Succesful',
                        'LOI Issued',
                        'Agreement Signed',
                        'Work Order Issued',
                        'Designed Drawing (Approved)',
                        'Project Plan created and verified',
                        'Physical Progress',
                        'Physical Progress Last Updated<br>(To be Updated Within 8 Days)',
                        'Photo Uploaded<br>(All Photos Within 8 Days)',
                        "NOC's Completed",
                        'Remarks Updated within 8 Days',
                        'Project KML Uploaded',
                        'Inspection Status',
                        'Show Cause',
                        'Invoice Raised & Processed',
                        'UC Uploaded',
                        'Field Testing (Uploaded)',
                        'Bhumipoojan (Completed)',
                        'Lokarpan (Completed)',
                        'Manpower & Machinery Updated <br> Within 8 days',
                        'Documents Uploaded'
                    ];

                    $defaultSubHeaders = [
                        'Status',
                        'Project Considered',
                        'Marks Distribution',
                        'Marks Received'
                    ];

                    $physicalProgressSubHeaders = [
                        'Status',
                        'Project Considered',
                        'Actual Physical Progress',
                        'Expected',
                        'Actual / Expected Ratio',
                        'Marks Distribution',
                        'Marks Received'
                    ];

                    $nocSubHeaders = [
                        'Status',
                        'Project Considered',
                        'Total',
                        'Pending',
                        'Completed',
                        'Completed / Total Ratio',
                        'Marks Distribution',
                        'Marks Received'
                    ];
                    $invoiceRaisedSubHeader = [
                        'Status',
                        'Project Considered',
                        'Invoice Raised',
                        'Invoice Processed',
                        'Raised Vs Processed Ration',
                        'Marks Distribution',
                        'Marks Received'
                    ];
                    $ucSubHeader = [
                        'Status',
                        'Project Considered',
                        'Fund Sanction',
                        'UC Uploaded',
                        'UC Uploaded/Sanction Ration',
                        'Marks Distribution',
                        'Marks Received'
                    ];
                    $docUploaded = [
                        'Status',
                        'Project Considered',
                        'Total Document Required(As per Status)',
                        'Total Documents Uploaded',
                        'Uploaded/Required Ratio',
                        'Marks Distribution',
                        'Marks Received'
                    ]

                    ?>
                    <thead>
                        <tr>
                            <th rowspan="2">Sr. No.</th>
                            <th rowspan="2">Project Name</th>
                            <th rowspan="2">Total Marks Distribution</th>
                            <th rowspan="2">Total Marks Received</th>
                            <?php foreach ($sections as $section): ?>
                                <?php
                                if ($section === 'Physical Progress') {
                                    $colspan = count($physicalProgressSubHeaders);
                                } elseif ($section === "NOC's Completed") {
                                    $colspan = count($nocSubHeaders);
                                } elseif ($section === "Invoice Raised & Processed") {
                                    $colspan = count($invoiceRaisedSubHeader);
                                } elseif ($section === "UC Uploaded") {
                                    $colspan = count($ucSubHeader);
                                } elseif ($section === "Documents Uploaded") {
                                    $colspan = count($docUploaded);
                                } else {
                                    $colspan = count($defaultSubHeaders);
                                }
                                ?>
                                <th class="text-center" colspan="<?= $colspan ?>">
                                    <?= $section ?>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <?php foreach ($sections as $section): ?>

                                <?php
                                if ($section === 'Physical Progress') {
                                    $subHeaders = $physicalProgressSubHeaders;
                                } elseif ($section === "NOC's Completed") {
                                    $subHeaders = $nocSubHeaders;
                                } elseif ($section === "Invoice Raised & Processed") {
                                    $subHeaders = $invoiceRaisedSubHeader;
                                } elseif ($section === "UC Uploaded") {
                                    $subHeaders = $ucSubHeader;
                                } elseif ($section === "Documents Uploaded") {
                                    $subHeaders = $docUploaded;
                                } else {
                                    $subHeaders = $defaultSubHeaders;
                                }
                                ?>

                                <?php foreach ($subHeaders as $sub): ?>
                                    <th><?= $sub ?></th>
                                <?php endforeach; ?>

                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $dprTotalConsidered  = 0;
                        $dprTotalReceived   = 0;

                        $techTotalConsidered = 0;
                        $techTotalReceived  = 0;

                        $adminisTotalConsidered = 0;
                        $adminisTotalReceived  = 0;

                        $pfTotalConsidered = 0;
                        $pfTotalReceived  = 0;

                        $tETotalConsidered = 0;
                        $tETotalReceived  = 0;

                        $fETotalConsidered = 0;
                        $fETotalReceived   = 0;

                        $fSTotalConsidered = 0;
                        $fSTotalReceived   = 0;

                        $tSTotalConsidered = 0;
                        $tSTotalReceived   = 0;

                        $lioTotalConsidered = 0;
                        $lioTotalReceived   = 0;

                        $agreeSignedTotalConsidered = 0;
                        $agreeSignedTotalReceived   = 0;

                        $woiTotalConsidered = 0;
                        $woiTotalReceived   = 0;

                        $DDTotalConsidered = 0;
                        $DDTotalReceived   = 0;

                        $ppcTotalConsidered = 0;
                        $ppcTotalReceived   = 0;

                        $physicalTotalConsidered = 0;
                        $physicalTotalReceived   = 0;

                        $physicalDaysTotalConsidered = 0;
                        $physicalDaysTotalReceived   = 0;

                        $photoTotalConsidered = 0;
                        $photoTotalReceived   = 0;

                        $nocTotalConsidered = 0;
                        $nocTotalReceived   = 0;

                        $remarkTotalConsidered = 0;
                        $remarkTotalReceived   = 0;

                        $kmlTotalConsidered = 0;
                        $kmlTotalReceived   = 0;
                        ?>
                        <?php foreach ($projects as $i => $p): ?>
                            <?php
                            /* DPR */
                            $dprStatus = $p['dpr_status'];
                            $dprDate   = $p['pro_start_date'];

                            $dprStatusTxt = dprStatusText($dprStatus, $dprDate);
                            $dprMarksRec  = dprMarksReceived($dprStatus, $dprDate, $dprPerProject);
                            $dprClass     = dprRowClass($dprStatus, $dprDate);
                            $dprConsider  = ($dprStatus !== NULL) ? 1 : '';

                            if ($dprStatus !== NULL) $dprTotalConsidered++;
                            $dprTotalReceived += $dprMarksRec;

                            /* TECH */
                            $techStatus = $p['technical_sanction'];
                            $techDate   = $p['technical_sanction_date'];

                            $techStatusTxt = techStatusText($techStatus, $techDate);
                            $techMarksRec  = techMarksReceived($techStatus, $techDate, $techPerProject);
                            $techClass     = techRowClass($techStatus, $techDate);
                            $techConsider  = ($techStatus !== NULL) ? 1 : '';

                            if ($techStatus !== NULL) $techTotalConsidered++;
                            $techTotalReceived += $techMarksRec;

                            /* Administrative Sanction */

                            $adminStatus = $p['administrative_sanction'];
                            $adminDate   = $p['administrative_sanction_date'];

                            $adminStatusTxt = adminisStatusText($adminStatus, $adminDate);
                            $adminMarksRec  = adminisMarksReceived($adminStatus, $adminDate, $adminsPerProject);
                            $adminClass     = adminisRowClass($adminStatus, $adminDate);
                            $adminConsider  = ($adminStatus !== NULL) ? 1 : '';

                            if ($adminStatus !== NULL) {

                                $adminisTotalConsidered++;
                            }

                            $adminisTotalReceived += $adminMarksRec;

                            /* Tender Floated */

                            $tenderStatus = $p['tender_successful'];

                            $tenderStatusTxt = tenderStatusText($tenderStatus);
                            $tenderMarksRec  = tenderMarksReceived($tenderStatus, $tenderFloatedPerProject);
                            $tenderClass     = tenderRowClass($tenderStatus);
                            $tenderConsider  = ($tenderStatus !== NULL) ? 1 : '';

                            if ($tenderStatus !== NULL) {
                                $pfTotalConsidered++;
                            }

                            $pfTotalReceived += $tenderMarksRec;

                            /* Technical Evaluation */

                            $techEvaStatus = $p['technical_evaluation'];
                            $techEvaDate   = $p['technical_evaluation_date'];

                            $techEvaStatusTxt = techEvalStatusText($techEvaStatus, $techEvaDate);
                            $techEvaMarksRec  = techEvalMarksReceived(
                                $techEvaStatus,
                                $techEvaDate,
                                $techEvPerProject
                            );
                            $techEvaClass     = techEvalRowClass($techEvaStatus, $techEvaDate);
                            $techEvaConsider  = ($techEvaStatus !== NULL) ? 1 : '';

                            if ($techEvaStatus !== NULL) {
                                $tETotalConsidered++;
                            }

                            $tETotalReceived += $techEvaMarksRec;

                            /* FINANCIAL EVALUATION */

                            $finanEvaStatus = $p['financial_evaluation'];
                            $finanEvaDate = $p['financial_evaluation_date'];

                            $finanEvaStatusTxt = finanEvalStatusText($finanEvaStatus, $finanEvaDate);

                            $finanEvaMarksRec = finanEvalMarksReceived(
                                $finanEvaStatus,
                                $finanEvaDate,
                                $finanEvPerProject
                            );

                            $finanEvaClass = finanEvalRowClass($finanEvaStatus, $finanEvaDate);

                            $finanEvaConsider = ($finanEvaStatus !== null) ? 1 : '';

                            if ($finanEvaStatus !== null) {
                                $fETotalConsidered++;
                            }

                            $fETotalReceived += $finanEvaMarksRec;

                            /* FINANCIAL Sanction */
                            $finanSancStatus = $p['financial_sanction'];
                            $finanSancDate = $p['financial_sanction_date'];

                            $finanSancStatusTxt = finanSancStatusText($finanSancStatus, $finanSancDate);
                            $finanSancMarksRec = finanSancMarksReceived(
                                $finanSancStatus,
                                $finanSancDate,
                                $finaSancPerProject
                            );
                            $finanSancClass = finanSancRowClass($finanSancStatus, $finanSancDate);
                            $finanSancConsider = ($finanSancStatus !== null) ? 1 : '';

                            if ($finanSancStatus !== null) {
                                $fSTotalConsidered++;
                            }

                            $fSTotalReceived += $finanSancMarksRec;

                            /* Tender Success  */
                            $tenderSStatus = $p['tender_successful'];
                            $tenderSStatusTxt = tenderStatusText($tenderSStatus);
                            $tenderSMarksRec  = tenderSucMarksReceived($tenderSStatus, $tenderSucPerProject);
                            $tenderSClass     = tenderRowClass($tenderSStatus);
                            $tenderSConsider  = ($tenderSStatus !== NULL) ? 1 : '';
                            if ($tenderSStatus !== NULL) {
                                $tSTotalConsidered++;
                            }

                            $tSTotalReceived += $tenderSMarksRec;
                            /* LIO Issued */
                            $lioStatus = $p['loi_issued'];
                            $lioDate = $p['loi_date'];
                            $lioStatusTxt = finanSancStatusText($lioStatus, $lioDate);

                            $lioMarksRec = lioMarksReceived(
                                $lioStatus,
                                $lioDate,
                                $lioPerProject
                            );

                            $lioClass = finanSancRowClass($lioStatus, $lioDate);
                            $lioConsider = ($lioStatus !== null) ? 1 : '';

                            if ($lioStatus !== null) {
                                $lioTotalConsidered++;
                            }
                            $lioTotalReceived += $lioMarksRec;

                            /* Agreement Signed */
                            $agreeSignedStatus = $p['agreement_signed'];
                            $agreeSignedDate = $p['agreement_date'];
                            $agreeSigneStatusTxt = finanSancStatusText($agreeSignedStatus, $agreeSignedDate);
                            $agreeSigneMarksRec = agreeMarksReceived(
                                $agreeSignedStatus,
                                $agreeSignedDate,
                                $agreePerProject
                            );
                            $agreeSignedClass = finanSancRowClass($agreeSignedStatus, $agreeSignedDate);
                            $agreeSignedConsider = ($agreeSignedStatus !== null) ? 1 : '';

                            if ($agreeSignedStatus !== null) {
                                $agreeSignedTotalConsidered++;
                            }

                            $agreeSignedTotalReceived += $agreeSigneMarksRec;
                            /* Work Order Issue */
                            $woiStatus = $p['work_order_issued'];
                            $woiDate = $p['work_order_issued_date'];
                            $woiStatusTxt = woiStatusText($woiStatus, $woiDate);
                            $woiMarksRec = woiMarksReceived(
                                $woiStatus,
                                $woiDate,
                                $woiPerProject
                            );
                            $woiClass = woiRowClass($woiStatus, $woiDate);
                            $woiConsider = ($woiStatus !== null) ? 1 : '';
                            if ($woiStatus !== null) {
                                $woiTotalConsidered++;
                            }

                            $woiTotalReceived += $woiMarksRec;
                            /*   Designed Drawing (Approved) */
                            $DDStatus = $p['design_drawing_status'];
                            $DDStatusTxt = designdrawingStatusText($DDStatus);
                            $DDMarksRec  = designdrawingMarksReceived($DDStatus, $designDrawingPerProject);
                            $DDClass     = designdrawingRowClass($DDStatus);
                            $DDConsider  = ($DDStatus !== NULL) ? 1 : '';

                            if ($DDStatus !== NULL) {
                                $DDTotalConsidered++;
                            }
                            $DDTotalReceived += $DDMarksRec;

                            /* PPC (Project Plan) */
                            $ppcWOIssued = $p['work_order_issued'];
                            $ppcCreated = $p['ppc_created'];
                            $ppcVerified = $p['ppc_verified'];

                            $ppcStatusTxt = ppcStatusText($ppcWOIssued, $ppcCreated, $ppcVerified);
                            $ppcMarksRec  = ppcMarksReceived($ppcWOIssued, $ppcCreated, $ppcVerified, $ppcPerProject);
                            $ppcClass     = ppcRowClass($ppcWOIssued, $ppcCreated, $ppcVerified);
                            $ppcConsider = ($ppcWOIssued == 1) ? 1 : '';

                            if ($ppcWOIssued == 1) {
                                $ppcTotalConsidered++;
                            }

                            $ppcTotalReceived += $ppcMarksRec;

                            /* Physical Progress */
                            $physicalCreated  = $p['ppc_created'];

                            $physicalActual   = (float)($p['physical_progress'] ?? 0);
                            $physicalExpected = (float)($p['requiredPhysicalPercentage'] ?? 0);
                            $physicalStatusTxt = physicalStatusText($physicalCreated);
                            /* Ratio */
                            if ($physicalExpected > 0) {
                                $physicalRatio = round($physicalActual / $physicalExpected, 2);
                            } else {
                                $physicalRatio = 0;
                            }

                            if ($physicalCreated !== 'Yes') {
                                $physicalMarksRec = 0;
                            } elseif ($physicalRatio >= 1) {
                                $physicalMarksRec = round($physicalPerProject, 2);
                            } else {
                                $physicalMarksRec = round($physicalPerProject * $physicalRatio, 2);
                            }

                            $physicalClass = physicalRowClass($physicalCreated);
                            $physicalTotalReceived += $physicalMarksRec;

                            /* Physical Progress According to Days */

                            $physicalDaysStatus = $p['physical_days_status'];

                            $physicalDaysStatusTxt = physicalDaysStatusText(
                                $p['ppc_created'],
                                $physicalDaysStatus
                            );

                            $physicalDaysMarksRec = physicalDaysMarksReceived(
                                $p['ppc_created'],
                                $physicalDaysStatus,
                                $physicalDaysPerProject
                            );

                            $physicalDaysClass = physicalDaysRowClass($physicalDaysStatus);

                            $physicalDaysConsider = ($physicalDaysStatus !== 'Not Applicable (Plan not created)') ? 1 : '';

                            if ($physicalDaysConsider) {
                                $physicalDaysTotalConsidered++;
                            }

                            $physicalDaysTotalReceived += $physicalDaysMarksRec;
                            /* Photo uploaded */
                            /* ============ WO PHOTO UPLOAD STATUS ============ */

                            $photoStatus = woPhotoStatusText(
                                $p['work_order_issued'],
                                $p['photo_date'] ?? null
                            );

                            $photoMarksRec = woPhotoMarksReceived(
                                $p['work_order_issued'],
                                $p['photo_date'] ?? null,
                                $photoUploadedPerProject
                            );

                            $photoRowClass = woPhotoRowClass(
                                $p['work_order_issued'],
                                $p['photo_date'] ?? null
                            );

                            /* ====== CONSIDERED LOGIC ====== */
                            $photoConsider = ((int)$p['work_order_issued'] === 1) ? 1 : '';

                            if ($photoConsider) {
                                $photoTotalConsidered++;
                            }

                            $photoTotalReceived += $photoMarksRec;

                            /* ================= NOC's Completed ================= */
                            $nocStatus = $p['noc_status'];

                            $nocTotal     = $p['noc_total'] ?? 0;
                            $nocPending   = $p['noc_pending'] ?? 0;
                            $nocCompleted = $p['noc_completed'] ?? 0;

                            $nocRatio = ($nocTotal > 0)
                                ? round($nocCompleted / $nocTotal, 8)
                                : 0;

                            $nocStatusTxt = nocStatusText($nocStatus);

                            $nocMarksRec = nocMarksReceived(
                                $nocStatus,
                                $nocRatio,
                                $nocPerProject
                            );

                            $nocClass = nocRowClass(
                                $nocStatus,
                                $nocRatio
                            );

                            $nocConsider = ($nocStatus !== 'Not Created') ? 1 : 0;

                            if ($nocConsider) {
                                $nocTotalConsidered++;
                            }

                            /* Remarks */
                            $remarkDate = $p['last_remark_date'] ?? null;
                            $remarkStatusTxt = remarkStatusText($remarkDate);
                            $remarkMarksRec = remarkMarksReceived(
                                $remarkDate,
                                $remarkPerProject
                            );

                            $remarkClass = remarkRowClass($remarkDate);
                            $remarkConsider = ($remarkDate !== null) ? 1 : '';

                            if ($remarkDate !== null) {
                                $remarkTotalConsidered++;
                            }
                            $remarkTotalReceived += $remarkMarksRec;

                            /* ================= KML ================= */

                            $kmlUploaded = (int)$p['kml_uploaded'] === 1;

                            $kmlStatusTxt = kmlStatusText($kmlUploaded);
                            $kmlMarksRec  = kmlMarksReceived($kmlUploaded, $kmlPerProject);
                            $kmlClass     = kmlRowClass($kmlUploaded);

                            $kmlConsider = 1;
                            $kmlTotalConsidered++;
                            $kmlTotalReceived += $kmlMarksRec;

                            // Define section classes based on marks received
                            $dprSectionClass = ($dprMarksRec > 0) ? 'section-has-marks' : 'section-no-marks';
                            $techSectionClass = ($techMarksRec > 0) ? 'section-has-marks' : 'section-no-marks';
                            $adminSectionClass = ($adminMarksRec > 0) ? 'section-has-marks' : 'section-no-marks';
                            $tenderSectionClass = ($tenderMarksRec > 0) ? 'section-has-marks' : 'section-no-marks';
                            $techEvaSectionClass = ($techEvaMarksRec > 0) ? 'section-has-marks' : 'section-no-marks';
                            $finanEvaSectionClass = ($finanEvaMarksRec > 0) ? 'section-has-marks' : 'section-no-marks';
                            $finanSancSectionClass = ($finanSancMarksRec > 0) ? 'section-has-marks' : 'section-no-marks';
                            $tenderSSectionClass = ($tenderSMarksRec > 0) ? 'section-has-marks' : 'section-no-marks';
                            $lioSectionClass = ($lioMarksRec > 0) ? 'section-has-marks' : 'section-no-marks';
                            $agreeSectionClass = ($agreeSigneMarksRec > 0) ? 'section-has-marks' : 'section-no-marks';
                            $woiSectionClass = ($woiMarksRec > 0) ? 'section-has-marks' : 'section-no-marks';
                            $DDSectionClass = ($DDMarksRec > 0) ? 'section-has-marks' : 'section-no-marks';
                            $ppcSectionClass = ($ppcMarksRec > 0) ? 'section-has-marks' : 'section-no-marks';
                            $physicalSectionClass = ($physicalMarksRec > 0) ? 'section-has-marks' : 'section-no-marks';
                            $physicalDaysSectionClass = ($physicalDaysMarksRec > 0) ? 'section-has-marks' : 'section-no-marks';
                            $photoSectionClass = ($photoMarksRec > 0) ? 'section-has-marks' : 'section-no-marks';
                            $nocSectionClass = ($nocMarksRec > 0) ? 'section-has-marks' : 'section-no-marks';
                            $remarkSectionClass = ($remarkMarksRec > 0) ? 'section-has-marks' : 'section-no-marks';
                            $kmlSectionClass = ($kmlMarksRec > 0) ? 'section-has-marks' : 'section-no-marks';
                            $inspectionSectionClass = (($p['inspection_marks_received'] ?? 0) > 0) ? 'section-has-marks' : 'section-no-marks';
                            $showCauseSectionClass = (showCauseMarksReceived($p['scn_response_status'] ?? null, $showCausePerProject) > 0) ? 'section-has-marks' : 'section-no-marks';
                            $invoiceSectionClass = (($p['invoice_marks_received'] ?? 0) > 0) ? 'section-has-marks' : 'section-no-marks';
                            $ucSectionClass = (($p['marksReceived'] ?? 0) > 0) ? 'section-has-marks' : 'section-no-marks';
                            $fieldTestingSectionClass = (($p['field_testing_marks'] ?? 0) > 0) ? 'section-has-marks' : 'section-no-marks';
                            $bhoomiSectionClass = (($p['bhoomi_marks_received'] ?? 0) > 0) ? 'section-has-marks' : 'section-no-marks';
                            $lokarpanSectionClass = (($p['lokarpan_marks_received'] ?? 0) > 0) ? 'section-has-marks' : 'section-no-marks';
                            $manpowerSectionClass = (($p['manpower_marks_received'] ?? 0) > 0) ? 'section-has-marks' : 'section-no-marks';
                            $docSectionClass = (($p['doc_marks_received'] ?? 0) > 0) ? 'section-has-marks' : 'section-no-marks';
                            ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= htmlspecialchars($p['project_title']) ?></td>
                                <td class="text-center">
                                    <span class="badge bg-info"><?= number_format($p['total_max_marks'], 2) ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success"><?= number_format($p['total_received_marks'], 2) ?></span>
                                </td>

                                <!-- DPR -->
                                <td class="<?= $dprClass ?> <?= $dprSectionClass ?>"><?= $dprStatusTxt ?></td>
                                <td class="<?= $dprSectionClass ?>">1</td>
                                <td class="<?= $dprSectionClass ?>"><?= number_format($dprPerProject, 3) ?></td>
                                <td class="<?= $dprSectionClass ?>"><?= $dprMarksRec > 0 ? number_format($dprMarksRec, 2) : '' ?></td>

                                <!-- TECH -->
                                <td class="<?= $techClass ?> <?= $techSectionClass ?>"><?= $techStatusTxt ?></td>
                                <td class="<?= $techSectionClass ?>">1</td>
                                <td class="<?= $techSectionClass ?>"><?= number_format($techPerProject, 2) ?></td>
                                <td class="<?= $techSectionClass ?>"><?= $techMarksRec > 0 ? number_format($techMarksRec, 2) : '' ?></td>

                                <!-- Adminis -->
                                <td class="<?= $adminClass ?> <?= $adminSectionClass ?>"><?= $adminStatusTxt ?></td>
                                <td class="<?= $adminSectionClass ?>">1</td>
                                <td class="<?= $adminSectionClass ?>"><?= number_format($adminsPerProject, 2) ?></td>
                                <td class="<?= $adminSectionClass ?>"><?= $adminisTotalReceived > 0 ? number_format($adminMarksRec, 2) : '' ?></td>

                                <!-- Tender Floated -->
                                <td class="<?= $tenderClass ?> <?= $tenderSectionClass ?>">
                                    <?= $tenderStatusTxt ?>
                                </td>

                                <td class="<?= $tenderSectionClass ?>">1</td>

                                <td class="<?= $tenderSectionClass ?>">
                                    <?= number_format($tenderFloatedPerProject, 2) ?>
                                </td>

                                <td class="<?= $tenderSectionClass ?>">
                                    <?= $tenderMarksRec > 0 ? number_format($tenderMarksRec, 2) : '' ?>
                                </td>

                                <!-- Tech Eval -->
                                <td class="<?= $techEvaClass ?> <?= $techEvaSectionClass ?>"><?= $techEvaStatusTxt ?></td>
                                <td class="<?= $techEvaSectionClass ?>">1</td>
                                <td class="<?= $techEvaSectionClass ?>"><?= number_format($techEvPerProject, 2) ?></td>
                                <td class="<?= $techEvaSectionClass ?>"><?= $tETotalReceived > 0 ? number_format($techEvaMarksRec, 2) : '' ?></td>

                                <!-- Financial Evaluation -->
                                <td class="<?= $finanEvaClass ?> <?= $finanEvaSectionClass ?>"><?= $finanEvaStatusTxt ?></td>
                                <td class="<?= $finanEvaSectionClass ?>">1</td>
                                <td class="<?= $finanEvaSectionClass ?>"><?= number_format($finanEvPerProject, 2) ?></td>
                                <td class="<?= $finanEvaSectionClass ?>"><?= $fETotalReceived > 0 ? number_format($finanEvaMarksRec, 2) : '' ?></td>

                                <!-- Financial Sanction -->
                                <td class="<?= $finanSancClass ?> <?= $finanSancSectionClass ?>"><?= $finanSancStatusTxt ?></td>
                                <td class="<?= $finanSancSectionClass ?>">1</td>
                                <td class="<?= $finanSancSectionClass ?>"><?= number_format($finaSancPerProject, 2) ?></td>
                                <td class="<?= $finanSancSectionClass ?>"><?= $fSTotalReceived > 0 ? number_format($finanSancMarksRec, 2) : '' ?></td>
                                <!-- Tender Success -->
                                <td class="<?= $tenderSClass ?> <?= $tenderSSectionClass ?>"><?= $tenderSStatusTxt ?></td>
                                <td class="<?= $tenderSSectionClass ?>">1</td>
                                <td class="<?= $tenderSSectionClass ?>"><?= number_format($tenderSucPerProject, 2) ?></td>
                                <td class="<?= $tenderSSectionClass ?>"><?= $tSTotalReceived > 0 ? number_format($tenderSMarksRec, 2) : '' ?></td>
                                <!-- LIO Issued -->
                                <td class="<?= $lioClass ?> <?= $lioSectionClass ?>"><?= $lioStatusTxt ?></td>
                                <td class="<?= $lioSectionClass ?>">1</td>
                                <td class="<?= $lioSectionClass ?>"><?= number_format($lioPerProject, 2) ?></td>
                                <td class="<?= $lioSectionClass ?>"><?= $lioTotalReceived > 0 ? number_format($lioMarksRec, 2) : '' ?></td>
                                <!-- Agreement Signed -->
                                <td class="<?= $agreeSignedClass ?> <?= $agreeSectionClass ?>"><?= $agreeSigneStatusTxt ?></td>
                                <td class="<?= $agreeSectionClass ?>">1</td>
                                <td class="<?= $agreeSectionClass ?>"><?= number_format($agreePerProject, 2) ?></td>
                                <td class="<?= $agreeSectionClass ?>"><?= $agreeSignedTotalReceived > 0 ? number_format($agreeSigneMarksRec, 2) : '' ?></td>
                                <!-- WOI -->
                                <td class="<?= $woiClass ?> <?= $woiSectionClass ?>"><?= $woiStatusTxt ?></td>
                                <td class="<?= $woiSectionClass ?>">1</td>
                                <td class="<?= $woiSectionClass ?>"><?= number_format($woiPerProject, 2) ?></td>
                                <td class="<?= $woiSectionClass ?>"><?= $woiTotalReceived > 0 ? number_format($woiMarksRec, 2) : '' ?></td>

                                <!-- Design & Drawing -->
                                <td class="<?= $DDClass ?> <?= $DDSectionClass ?>"><?= $DDStatusTxt ?></td>
                                <td class="<?= $DDSectionClass ?>">1</td>
                                <td class="<?= $DDSectionClass ?>"><?= number_format($designDrawingPerProject, 2) ?></td>
                                <td class="<?= $DDSectionClass ?>"><?= $DDTotalReceived > 0 ? number_format($DDMarksRec, 2) : '' ?></td>

                                <!-- PPC (Project Plan) -->
                                <td class="<?= $ppcClass ?> <?= $ppcSectionClass ?>"><?= $ppcStatusTxt ?></td>
                                <td class="<?= $ppcSectionClass ?>">1</td>
                                <td class="<?= $ppcSectionClass ?>"><?= number_format($ppcPerProject, 2) ?></td>
                                <td class="<?= $ppcSectionClass ?>"><?= $ppcTotalReceived > 0 ? number_format($ppcMarksRec, 2) : '' ?></td>
                                <!-- Physical Progress -->
                                <td class="<?= $physicalClass ?> <?= $physicalSectionClass ?>"><?= $physicalStatusTxt ?></td>
                                <td class="<?= $physicalSectionClass ?>">1</td>
                                <td class="<?= $physicalSectionClass ?>"><?= $physicalActual ?></td>
                                <td class="<?= $physicalSectionClass ?>"><?= $physicalExpected ?></td>
                                <td class="<?= $physicalSectionClass ?>"><?= $physicalRatio ?></td>
                                <td class="<?= $physicalSectionClass ?>"><?= number_format($physicalPerProject, 2) ?></td>
                                <td class="<?= $physicalSectionClass ?>"><?= $physicalTotalReceived > 0 ? number_format($physicalMarksRec, 2) : '' ?></td>

                                <!-- Physical Progress with Days -->
                                <td class="<?= $physicalDaysClass ?> <?= $physicalDaysSectionClass ?>"><?= $physicalDaysStatusTxt ?></td>
                                <td class="<?= $physicalDaysSectionClass ?>">1</td>
                                <td class="<?= $physicalDaysSectionClass ?>"><?= number_format($physicalDaysPerProject, 2) ?></td>
                                <td class="<?= $physicalDaysSectionClass ?>"><?= $physicalDaysTotalReceived > 0 ? number_format($physicalDaysMarksRec, 2) : '' ?></td>

                                <!-- Photo uploaded -->
                                <td class="<?= $photoRowClass ?> <?= $photoSectionClass ?>"><?= $photoStatus ?></td>
                                <td class="<?= $photoSectionClass ?>">1</td>
                                <td class="<?= $photoSectionClass ?>"><?= number_format($photoUploadedPerProject, 2) ?></td>
                                <td class="<?= $photoSectionClass ?>"><?= $photoTotalReceived > 0 ? number_format($photoMarksRec, 2) : '' ?></td>
                                <!-- NOC -->
                                <td class="<?= $nocClass ?> <?= $nocSectionClass ?>"><?= $nocStatusTxt ?></td>
                                <td class="<?= $nocSectionClass ?>"><?= $nocConsider ?></td>
                                <td class="<?= $nocSectionClass ?>"><?= $nocTotal ?></td>
                                <td class="<?= $nocSectionClass ?>"><?= $nocPending ?></td>
                                <td class="<?= $nocSectionClass ?>"><?= $nocCompleted ?></td>
                                <td class="<?= $nocSectionClass ?>">
                                    <?= $nocTotal > 0
                                        ? number_format($nocCompleted / $nocTotal, 8)
                                        : '0.00000000'
                                    ?>
                                </td>
                                <td class="<?= $nocSectionClass ?>"><?= number_format($nocPerProject, 2) ?></td>
                                <td class="<?= $nocSectionClass ?>"><?= $nocMarksRec > 0 ? number_format($nocMarksRec, 2) : '' ?></td>

                                <td class="<?= $remarkClass  ?> <?= $remarkSectionClass ?>"><?= $remarkStatusTxt  ?></td>
                                <td class="<?= $remarkSectionClass ?>">1</td>
                                <td class="<?= $remarkSectionClass ?>"><?= number_format($remarkPerProject, 2) ?></td>
                                <td class="<?= $remarkSectionClass ?>"><?= $remarkTotalReceived  > 0 ? number_format($remarkMarksRec, 2) : '' ?></td>

                                <td class="<?= $kmlClass ?> <?= $kmlSectionClass ?>"><?= $kmlStatusTxt ?></td>
                                <td class="<?= $kmlSectionClass ?>">1</td>
                                <td class="<?= $kmlSectionClass ?>"><?= number_format($kmlPerProject, 2) ?></td>
                                <td class="<?= $kmlSectionClass ?>"><?= $kmlTotalReceived  > 0 ? number_format($kmlMarksRec, 2) : '' ?></td>

                                <!-- ================= INSPECTION STATUS ================= -->

                                <td class="<?= $p['inspection_row_class'] ?> <?= $inspectionSectionClass ?>">
                                    <?= $p['inspection_status'] ?>
                                </td>

                                <td class="<?= $inspectionSectionClass ?>">
                                    <?= ($p['inspection_status'] !== 'No Inspection Allotted') ? 1 : '' ?>
                                </td>

                                <td class="<?= $inspectionSectionClass ?>">
                                    <?php
                                    if ($p['inspection_status'] !== 'No Inspection Allotted') {
                                        echo number_format($inspectionPerProject, 2);
                                    }
                                    ?>
                                </td>

                                <td class="<?= $inspectionSectionClass ?>">
                                    <?= $p['inspection_marks_received'] > 0
                                        ? number_format($p['inspection_marks_received'], 2)
                                        : ''
                                    ?>
                                </td>

                                <!-- Show Cause -->
                                <td class="<?= showCauseRowClass($p['scn_response_status']); ?> <?= $showCauseSectionClass ?>">
                                    <?= showCauseStatusText($p['scn_response_status']); ?>
                                </td>

                                <td class="<?= $showCauseSectionClass ?>">1</td>

                                <td class="<?= $showCauseSectionClass ?>"><?= number_format($showCausePerProject, 2) ?></td>

                                <td class="<?= $showCauseSectionClass ?>">
                                    <?php
                                    $scMarks = showCauseMarksReceived($p['scn_response_status'], $showCausePerProject);
                                    echo $scMarks > 0 ? number_format($scMarks, 2) : '';
                                    ?>
                                </td>

                                <!-- Invoice -->

                                <td class="<?= $p['invoice_row_class']; ?> <?= $invoiceSectionClass ?>">
                                    <?= $p['invoice_status']; ?>
                                </td>

                                <td class="<?= $invoiceSectionClass ?>">
                                    <?= ($p['invoice_raised'] > 0) ? 1 : ''; ?>
                                </td>

                                <td class="<?= $invoiceSectionClass ?>">
                                    <?= $p['invoice_raised']; ?>
                                </td>

                                <td class="<?= $invoiceSectionClass ?>">
                                    <?= $p['invoice_processed']; ?>
                                </td>

                                <td class="<?= $invoiceSectionClass ?>">
                                    <?= number_format($p['invoice_ratio'], 3); ?>
                                </td>

                                <td class="<?= $invoiceSectionClass ?>">
                                    <?= number_format($invoicePerProject, 2); ?>
                                </td>

                                <td class="<?= $invoiceSectionClass ?>">
                                    <?= $p['invoice_marks_received'] > 0 ? number_format($p['invoice_marks_received'], 2) : ''; ?>
                                </td>

                                <!-- UC -->
                                <td class="<?= $p['uc_row_class'] ?> <?= $ucSectionClass ?>">
                                    <?= $p['uc_status_text'] ?>
                                </td>

                                <td class="<?= $ucSectionClass ?>">
                                    1
                                </td>

                                <td class="<?= $ucSectionClass ?>">
                                    <?= number_format($p['total_fund_sanctioned'], 2) ?>
                                </td>

                                <td class="<?= $ucSectionClass ?>">
                                    <?= number_format($p['total_uc_uploaded'], 2) ?>
                                </td>

                                <td class="<?= $ucSectionClass ?>">
                                    <?= ($p['total_fund_sanctioned'] > 0)
                                        ? number_format(
                                            $p['total_uc_uploaded'] / $p['total_fund_sanctioned'],
                                            2
                                        )
                                        : '0.00'; ?>
                                </td>

                                <td class="<?= $ucSectionClass ?>">
                                    <?= number_format($ucUploadPerProject, 2) ?>
                                </td>

                                <td class="<?= $ucSectionClass ?>">
                                    <?= $p['marksReceived'] > 0 ? number_format($p['marksReceived'], 2) : '' ?>
                                </td>
                                <!-- Field Testing -->

                                <td class="<?= $p['field_testing_class'] ?> <?= $fieldTestingSectionClass ?>">
                                    <?= $p['field_testing_status'] ?>
                                </td>
                                <td class="<?= $fieldTestingSectionClass ?>"><?= empty($p['field_testing_marks']) ? '' : 1 ?></td>
                                <td class="<?= $fieldTestingSectionClass ?>"><?= number_format($fieldTestingPerProject, 3) ?></td>
                                <td class="<?= $fieldTestingSectionClass ?>"><?= $p['field_testing_marks'] > 0 ? number_format($p['field_testing_marks'], 3) : '' ?></td>
                                <!-- Bumi Poojan-->
                                <td class="<?= bhoomipoojanRowClass($p['bhoomi_status']); ?> <?= $bhoomiSectionClass ?>">
                                    <?= bhoomipoojanStatusText($p['bhoomi_status']); ?>
                                </td>

                                <td class="<?= $bhoomiSectionClass ?>">1</td>

                                <td class="<?= $bhoomiSectionClass ?>"><?= number_format($bhoomiPerProject, 2); ?></td>

                                <td class="<?= $bhoomiSectionClass ?>">
                                    <?php
                                    $bhoomiMarks = bhoomipoojanMarksReceived($p['bhoomi_status'], $bhoomiPerProject);
                                    echo $bhoomiMarks > 0 ? number_format($bhoomiMarks, 2) : '';
                                    ?>
                                </td>
                                <!-- Lokarpan -->
                                <td class="<?= lokarpanRowClass($p['lokarpan_status']); ?> <?= $lokarpanSectionClass ?>">
                                    <?= lokarpanStatusText($p['lokarpan_status']); ?>
                                </td>

                                <td class="<?= $lokarpanSectionClass ?>">1</td>

                                <td class="<?= $lokarpanSectionClass ?>"><?= number_format($lokarpanPerProject, 2); ?></td>

                                <td class="<?= $lokarpanSectionClass ?>">
                                    <?php
                                    $lokarpanMarks = bhoomipoojanMarksReceived($p['lokarpan_status'], $lokarpanPerProject);
                                    echo $lokarpanMarks > 0 ? number_format($lokarpanMarks, 2) : '';
                                    ?>
                                    ),
                                    2
                                    ); ?>
                                </td>
                                <!-- Doc Uploade -->

                                <!-- Manpower & Machinery -->
                                <td class="<?= $p['manpower_row_class']; ?> <?= $manpowerSectionClass ?>">
                                    <?= $p['manpower_status_text']; ?>
                                </td>

                                <td class="<?= $manpowerSectionClass ?>">1</td>

                                <td class="<?= $manpowerSectionClass ?>"><?= number_format($manPowerPerProject, 2); ?></td>

                                <td class="<?= $manpowerSectionClass ?>"><?= $p['manpower_marks_received'] > 0 ? number_format($p['manpower_marks_received'], 2) : ''; ?></td>
                                <!-- Documents -->
                                <td class="<?= $p['doc_row_class'] ?> <?= $docSectionClass ?>">
                                    <?= $p['doc_status'] ?>
                                </td>

                                <td class="<?= $docSectionClass ?>"><?= ($p['doc_total'] > 0) ? 1 : 0 ?></td>

                                <td class="<?= $docSectionClass ?>"><?= $p['doc_total'] ?></td>

                                <td class="<?= $docSectionClass ?>"><?= $p['doc_uploaded'] ?></td>

                                <td class="<?= $docSectionClass ?>"><?= number_format($p['doc_ratio'], 2) ?></td>

                                <td class="<?= $docSectionClass ?>"><?= number_format($docUploadPerProject, 2) ?></td>

                                <td class="<?= $docSectionClass ?>"><?= $p['doc_marks_received'] > 0 ? number_format($p['doc_marks_received'], 2) : '' ?></td>

                            </tr>
                        <?php endforeach; ?>

                        <!-- TOTAL -->

                        <?php
                        // Create a more maintainable total blocks array
                        $totalBlocks = [
                            'dpr' => ['max' => $dprMaxMarks, 'rec' => $dprTotalReceived, 'considered' => $dprTotalConsidered],
                            'tech' => ['max' => $techMaxMarks, 'rec' => $techTotalReceived, 'considered' => $techTotalConsidered],
                            'admin' => ['max' => $adminstrativeMaxMarks, 'rec' => $adminisTotalReceived, 'considered' => $adminisTotalConsidered],
                            'tender_floated' => ['max' => $tenderFloatedMaxMarks, 'rec' => $pfTotalReceived, 'considered' => $pfTotalConsidered],
                            'tech_eval' => ['max' => $techEvaluationMaxMarks, 'rec' => $tETotalReceived, 'considered' => $tETotalConsidered],
                            'financial_eval' => ['max' => $finanEvaMaxMarks, 'rec' => $fETotalReceived, 'considered' => $fETotalConsidered],
                            'financial_sanc' => ['max' => $finanSancMaxMarks, 'rec' => $fSTotalReceived, 'considered' => $fSTotalConsidered],
                            'tender_success' => ['max' => $tenderSuccessMaxMarks, 'rec' => $tSTotalReceived, 'considered' => $tSTotalConsidered],
                            'loi' => ['max' => $lioMaxMarks, 'rec' => $lioTotalReceived, 'considered' => $lioTotalConsidered],
                            'agreement' => ['max' => $agreementMaxMarks, 'rec' => $agreeSignedTotalReceived, 'considered' => $agreeSignedTotalConsidered],
                            'woi' => ['max' => $woiMaxMarks, 'rec' => $woiTotalReceived, 'considered' => $woiTotalConsidered],
                            'design_drawing' => ['max' => $designDrawingMaxMarks, 'rec' => $DDTotalReceived, 'considered' => $DDTotalConsidered],
                            'ppc' => ['max' => $ppcMaxMarks, 'rec' => $ppcTotalReceived, 'considered' => $ppcTotalConsidered],
                            'physical' => ['max' => $physicalMaxMarks, 'rec' => $physicalTotalReceived, 'considered' => $total_projects, 'type' => 'physical'],
                            'physical_days' => ['max' => $physicalDaysMaxMarks, 'rec' => $physicalDaysTotalReceived, 'considered' => $physicalDaysTotalConsidered],
                            'photo' => ['max' => $photoUploadeMaxMarks, 'rec' => $photoTotalReceived, 'considered' => $photoTotalConsidered],
                            'noc' => ['max' => $nocMaxMarks, 'rec' => $nocTotalReceived, 'considered' => $total_projects, 'type' => 'noc'],
                            'remark' => ['max' => $remarkMaxMarks, 'rec' => $remarkTotalReceived, 'considered' => $remarkTotalConsidered],
                            'kml' => ['max' => $kmlMaxMarks, 'rec' => $kmlTotalReceived, 'considered' => $kmlTotalConsidered],
                            'inspection' => ['max' => $inspectionMaxMarks, 'rec' => $inspectionTotalReceived, 'considered' => $total_projects],
                            'show_cause' => ['max' => $showCauseMaxMarks, 'rec' => $showCauseTotalReceived, 'considered' => $total_projects],
                            'invoice' => ['max' => $invoiceMaxMarks, 'rec' => $invoiceTotalReceived, 'considered' => $invoiceTotalConsidered, 'type' => 'invoice'],
                            'uc' => ['max' => $ucUploadMaxMarks, 'rec' => $ucTotalReceived, 'considered' => $total_projects, 'type' => 'uc'],
                            'field_testing' => ['max' => $fieldTestingMaxMarks, 'rec' => $fieldTestingTotalReceived, 'considered' => $total_projects],
                            'bhoomi' => ['max' => $bhoomiMaxMarks, 'rec' => $bhumiTotalReceived, 'considered' => $total_projects],
                            'lokarpan' => ['max' => $lokarpanMaxMarks, 'rec' => $lokarpanTotalReceived, 'considered' => $total_projects],
                            'manpower' => ['max' => $manPowerMaxMarks, 'rec' => $mpTotalReceived, 'considered' => $total_projects],
                            'docUploaded' => ['max' => $docUploadMaxMarks, 'rec' => $docTotalReceived, 'considered' => $total_projects, 'type' => 'doc'],

                        ];
                        ?>

                        <?php
                        $PHYSICAL_INDEX = 13;
                        $NOC_INDEX      = 16;
                        $invoice_INDEX      = 19;
                        $uc_INDEX      = 22;
                        $doc_INDEX      = 25;
                        ?>

                        <tr class="total" style="background-color: #f8f9fa; font-weight: bold;">
                            <td colspan="2"><b>TOTAL</b></td>
                            <td class="text-center"><b><?= number_format(array_sum(array_column($projects, 'total_max_marks')), 2) ?></b></td>
                            <td class="text-center"><b><?= number_format(array_sum(array_column($projects, 'total_received_marks')), 2) ?></b></td>

                            <?php foreach ($totalBlocks as $key => $block): ?>
                                <?php if (isset($block['type'])): ?>
                                    <?php
                                    $specialTypes = ['physical', 'noc', 'invoice', 'uc', 'doc'];
                                    if (in_array($block['type'], $specialTypes)):
                                    ?>
                                        <!-- Special layout for multi-column sections -->
                                        <td><b>-</b></td>
                                        <td><b><?= $block['considered'] ?></b></td>
                                        <?php if ($block['type'] === 'physical'): ?>
                                            <td><b>-</b></td>
                                            <td><b>-</b></td>
                                            <td><b>-</b></td>
                                        <?php elseif ($block['type'] === 'noc'): ?>
                                            <td><b>-</b></td>
                                            <td><b>-</b></td>
                                            <td><b>-</b></td>
                                            <td><b>-</b></td>
                                        <?php else: ?>
                                            <!-- invoice, uc, doc -->
                                            <td><b>-</b></td>
                                            <td><b>-</b></td>
                                            <td><b>-</b></td>
                                        <?php endif; ?>
                                        <td><b><?= number_format($block['max'], 2) ?></b></td>
                                        <td><b><?= number_format($block['rec'], 2) ?></b></td>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <!-- Standard 4-column layout -->
                                    <td><b>-</b></td>
                                    <td><b><?= $block['considered'] ?></b></td>
                                    <td><b><?= number_format($block['max'], 2) ?></b></td>
                                    <td><b><?= number_format($block['rec'], 2) ?></b></td>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <?php $this->load->view('common/dashfooter'); ?>
    <?php $this->load->view('common/dashfoot'); ?>
    <!-- DataTables JS -->
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
    <!-- DataTables Buttons extension -->
    <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
    <script src="<?= base_url('assets/public/js/tasklist.init.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>
    <script>
        $(document).ready(function() {
            const $wrapper = $('.normal-table-sticky');
            const $table = $('.normal-table-sticky .summary-table');

            if (!$wrapper.length || !$table.length) return;

            $table.find('thead tr:first-child th:first-child, tbody td:first-child').css({
                position: 'relative',
                width: '80px',
                minWidth: '80px',
                maxWidth: '80px',
                zIndex: 1043
            });
            $table.find('thead tr:first-child th:nth-child(2), tbody td:nth-child(2)').css({
                position: 'relative',
                width: '350px',
                minWidth: '350px',
                maxWidth: '350px',
                zIndex: 1045
            });
            $table.find('tbody td:first-child, tbody td:nth-child(2)').css({
                background: '#ffffff'
            });

            $table.find('thead th').css({
                position: 'relative',
            });
            $wrapper.on('scroll', function() {
                const scrollTop = $wrapper.scrollTop();
                const scrollLeft = $wrapper.scrollLeft();
                $table.find('thead th').css({
                    transform: `translateY(${scrollTop}px)`
                });
                $table.find(
                    'thead tr:first-child th:first-child, tbody td:first-child'
                ).css({
                    transform: `translateX(${scrollLeft}px)`
                });
                $table.find(
                    'thead tr:first-child th:nth-child(2), tbody td:nth-child(2)'
                ).css({
                    transform: `translateX(${scrollLeft}px)`
                });
            });
        });
    </script>

    <!-- DataTables JS -->
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#customSearch').on('keyup', function() {
                var searchTerm = $(this).val().toLowerCase();
                $('.project-table tbody tr').each(function() {
                    // Skip total row from search
                    if ($(this).hasClass('total')) return;

                    var projectName = $(this).find('td:eq(1)').text().toLowerCase();
                    if (projectName.includes(searchTerm)) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
                updateVisibleCount();
            });

            // Reset search
            $('#resetSearch').on('click', function() {
                $('#customSearch').val('');
                $('.project-table tbody tr').show();
                updateVisibleCount();
            });

            function updateVisibleCount() {
                var visibleRows = $('.project-table tbody tr:visible').not('.total').length;
                var totalRows = $('.project-table tbody tr').not('.total').length;
                if ($('#search-info').length === 0) {
                    $('.table-responsive').before('<div id="search-info" class="mb-2 text-muted"></div>');
                }
                $('#search-info').text(`Showing ${visibleRows} of ${totalRows} projects`);
            }
            updateVisibleCount();

            // Your existing sticky header code
            const $wrapper = $('.normal-table-sticky');
            const $table = $('.normal-table-sticky .summary-table');
            if (!$wrapper.length || !$table.length) return;

            $table.find('thead tr:first-child th:first-child, tbody td:first-child').css({
                position: 'relative',
                width: '80px',
                minWidth: '80px',
                maxWidth: '80px',
                zIndex: 1042
            });

            $table.find('thead tr:first-child th:nth-child(2), tbody td:nth-child(2)').css({
                position: 'relative',
                width: '350px',
                minWidth: '350px',
                maxWidth: '350px',
                zIndex: 1042
            });

            $table.find('tbody td:first-child, tbody td:nth-child(2)').css({
                background: '#ffffff'
            });

            $table.find('thead th').css({
                position: 'relative',
            });

            $wrapper.on('scroll', function() {
                const scrollTop = $wrapper.scrollTop();
                const scrollLeft = $wrapper.scrollLeft();

                $table.find('thead th').css({
                    transform: `translateY(${scrollTop}px)`
                });

                $table.find('thead tr:first-child th:first-child, tbody td:first-child').css({
                    transform: `translateX(${scrollLeft}px)`
                });

                $table.find('thead tr:first-child th:nth-child(2), tbody td:nth-child(2)').css({
                    transform: `translateX(${scrollLeft}px)`
                });
            });
        });

        // Export function that exports the complete table as displayed
        function exportToExcel() {
            showNotification('Preparing Excel export...', 'info');

            var $table = $('.project-table');
            if ($table.length === 0) {
                $table = $('table').first();
            }

            if ($table.length === 0) {
                showNotification('Table not found for export!', 'error');
                return;
            }

            var data = [];

            // Create proper headers manually to match your table structure
            // First header row
            var headerRow1 = [
                'Sr. No.',
                'Project Name',
                'Total Marks Distribution',
                'Total Marks Received'
            ];

            // Add remaining headers from the actual table for other columns
            $table.find('thead tr:first-child th').slice(4).each(function() {
                var text = $(this).text().trim();
                var colspan = parseInt($(this).attr('colspan')) || 1;

                headerRow1.push(text);
                for (var i = 1; i < colspan; i++) {
                    headerRow1.push('');
                }
            });

            data.push(headerRow1);

            // Second header row (sub-headers)
            var headerRow2 = [
                '', // Sr. No. (no sub-header)
                '', // Project Name (no sub-header)
                '', // Total Marks Distribution (no sub-header)
                '' // Total Marks Received (no sub-header)
            ];

            // Add sub-headers for remaining columns
            $table.find('thead tr:last-child th').slice(4).each(function() {
                var text = $(this).text().trim();
                var colspan = parseInt($(this).attr('colspan')) || 1;

                headerRow2.push(text);
                for (var i = 1; i < colspan; i++) {
                    headerRow2.push('');
                }
            });

            data.push(headerRow2);

            // Get all data rows
            $table.find('tbody tr').each(function() {
                var $row = $(this);
                var rowData = [];

                // Check if this is the TOTAL row
                var isTotalRow = $row.hasClass('total') ||
                    $row.hasClass('total-row') ||
                    $row.find('td:first').text().trim().toUpperCase() === 'TOTAL';

                if (isTotalRow) {
                    // Handle TOTAL row specially
                    var cells = $row.find('td, th');

                    // First 4 columns for TOTAL row
                    rowData.push('TOTAL'); // Sr. No. becomes "TOTAL"
                    rowData.push(''); // Project Name is empty

                    // Get Total Marks Distribution and Received from the correct cells
                    if (cells.length >= 3) {
                        rowData.push(cells.eq(1).text().trim()); // Total Marks Distribution
                        rowData.push(cells.eq(2).text().trim()); // Total Marks Received
                    } else {
                        rowData.push('');
                        rowData.push('');
                    }

                    // Add remaining cells for other columns
                    cells.slice(3).each(function() {
                        var cellText = $(this).text().trim();
                        var colspan = parseInt($(this).attr('colspan')) || 1;

                        rowData.push(cellText);
                        for (var i = 1; i < colspan; i++) {
                            rowData.push('');
                        }
                    });

                } else {
                    // Handle regular data rows
                    $row.find('td').each(function() {
                        var cellText = $(this).text().trim();

                        // Get badge text if present
                        if ($(this).find('.badge').length > 0) {
                            cellText = $(this).find('.badge').text().trim();
                        }

                        rowData.push(cellText);
                    });
                }

                if (rowData.length > 0) {
                    data.push(rowData);
                }
            });

            if (data.length === 0) {
                showNotification('No data to export!', 'error');
                return;
            }

            try {
                // Create workbook and worksheet
                var wb = XLSX.utils.book_new();
                var ws = XLSX.utils.aoa_to_sheet(data);

                // Set specific column widths
                var colWidths = [{
                        wch: 8
                    }, // Sr. No.
                    {
                        wch: 40
                    }, // Project Name
                    {
                        wch: 20
                    }, // Total Marks Distribution
                    {
                        wch: 18
                    } // Total Marks Received
                ];

                // Auto-size remaining columns
                for (var i = 4; i < (data[0] ? data[0].length : 0); i++) {
                    var maxLength = 10;
                    data.forEach(function(row) {
                        if (row[i] && row[i].toString().length > maxLength) {
                            maxLength = Math.min(row[i].toString().length + 2, 30);
                        }
                    });
                    colWidths.push({
                        wch: maxLength
                    });
                }

                ws['!cols'] = colWidths;

                // Add worksheet to workbook
                XLSX.utils.book_append_sheet(wb, ws, 'Agency Projects');

                // Generate filename with current date
                var today = new Date();
                var filename = 'Agency_Projects_' +
                    today.getFullYear() +
                    String(today.getMonth() + 1).padStart(2, '0') +
                    String(today.getDate()).padStart(2, '0') +
                    '.xlsx';

                // Save file
                XLSX.writeFile(wb, filename);

                showNotification('Excel export completed successfully!', 'success');

            } catch (error) {
                console.error('Export error:', error);
                showNotification('Export failed: ' + error.message, 'error');
            }
        }


        // Alternative simplified export (if you only want specific columns)
        function exportToExcelSimple() {
            showNotification('Preparing Excel export...', 'info');

            var $table = $('.project-table');
            if ($table.length === 0) {
                showNotification('Table not found!', 'error');
                return;
            }

            var data = [];

            // Add headers for the columns you want
            data.push([
                'Sr. No.',
                'Project Name',
                'Total Marks Distribution',
                'Total Marks Received'
            ]);

            // Get data rows
            $table.find('tbody tr').each(function() {
                var $row = $(this);
                var cells = $row.find('td');

                if (cells.length >= 4) {
                    var isTotalRow = $row.hasClass('total') ||
                        cells.eq(0).text().trim().toUpperCase() === 'TOTAL';

                    if (isTotalRow) {
                        // Handle TOTAL row
                        data.push([
                            'TOTAL',
                            '',
                            cells.eq(2).text().trim(),
                            cells.eq(3).text().trim()
                        ]);
                    } else {
                        // Handle regular rows
                        data.push([
                            cells.eq(0).text().trim(),
                            cells.eq(1).text().trim(),
                            cells.eq(2).find('.badge').length > 0 ?
                            cells.eq(2).find('.badge').text().trim() :
                            cells.eq(2).text().trim(),
                            cells.eq(3).find('.badge').length > 0 ?
                            cells.eq(3).find('.badge').text().trim() :
                            cells.eq(3).text().trim()
                        ]);
                    }
                }
            });

            try {
                var wb = XLSX.utils.book_new();
                var ws = XLSX.utils.aoa_to_sheet(data);

                // Auto-size columns
                ws['!cols'] = [{
                        wch: 10
                    }, // Sr. No.
                    {
                        wch: 40
                    }, // Project Name
                    {
                        wch: 20
                    }, // Total Marks Distribution
                    {
                        wch: 20
                    } // Total Marks Received
                ];

                XLSX.utils.book_append_sheet(wb, ws, 'Agency Projects');

                var today = new Date();
                var filename = 'Agency_Projects_Simple_' +
                    today.getFullYear() +
                    String(today.getMonth() + 1).padStart(2, '0') +
                    String(today.getDate()).padStart(2, '0') +
                    '.xlsx';

                XLSX.writeFile(wb, filename);
                showNotification('Excel export completed successfully!', 'success');

            } catch (error) {
                console.error('Export error:', error);
                showNotification('Export failed: ' + error.message, 'error');
            }
        }

        // Simple notification function
        function showNotification(message, type = 'info') {
            $('.notification').remove();
            let alertClass = 'alert-info';
            let icon = 'mdi-information';

            switch (type) {
                case 'success':
                    alertClass = 'alert-success';
                    icon = 'mdi-check-circle';
                    break;
                case 'error':
                    alertClass = 'alert-danger';
                    icon = 'mdi-alert-circle';
                    break;
                case 'warning':
                    alertClass = 'alert-warning';
                    icon = 'mdi-alert';
                    break;
            }

            let notification = `<div class="notification alert ${alertClass} alert-dismissible fade show" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 350px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
        <i class="mdi ${icon} me-2"></i>${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>`;

            $('body').append(notification);

            setTimeout(() => {
                $('.notification').fadeOut(500, function() {
                    $(this).remove();
                });
            }, 3000);
        }
    </script>

</body>

</html>