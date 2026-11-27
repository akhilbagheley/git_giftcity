<?php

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

/* ===== ADD THIS FUNCTION ===== */

function woPhotoMarksReceived($workOrderIssued, $photoDate, $perProjectMarks)
{
    if ((int)$workOrderIssued !== 1 || empty($photoDate)) {
        return 0;
    }

    $days = (strtotime(date('Y-m-d')) - strtotime($photoDate)) / 86400;
    $days = (int)$days;

    if ($days <= 8) {
        return round((float)$perProjectMarks, 2);
    }

    // beyond 8 days → half marks
    return round($perProjectMarks / 2, 2);
}
