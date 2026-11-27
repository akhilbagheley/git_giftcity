<?php
defined('BASEPATH') or exit('No direct script access allowed');

function ucUploadStatusText($totalFund, $totalUC)
{
    if ($totalFund <= 0) {
        return 'Uploading Not Required (No Fund Released)';
    }

    if ($totalUC <= 0) {
        return 'Upload Required (Fund Released)';
    }

    return 'UC Uploaded';
}

function ucUploadMarksReceived($totalFund, $totalUC, $perProjectMarks)
{
    if ($totalFund <= 0) {
        return round($perProjectMarks, 2);
    }

    if ($totalUC <= 0) {
        return 0;
    }

    $ratio = $totalUC / $totalFund;
    $marks = $ratio * $perProjectMarks;

    if ($marks > $perProjectMarks) {
        $marks = $perProjectMarks;
    }

    return round($marks, 2);
}

function ucUploadRowClass($totalFund, $totalUC)
{
    if ($totalFund <= 0) {
        return 'table-success';
    }

    if ($totalUC <= 0) {
        return 'table-danger';
    }

    if ($totalUC < $totalFund) {
        return 'table-warning';
    }

    return 'table-success';
}
