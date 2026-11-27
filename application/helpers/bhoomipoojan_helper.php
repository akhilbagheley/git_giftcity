<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Bhoomipoojan Status Text
 */
function bhoomipoojanStatusText($status)
{
    switch ($status) {
        case 'completed':
            return 'Marked (Completed)';
        case 'pending':
            return 'Marked (Pending)';
        default:
            return 'No Marked';
    }
}

/**
 * Bhoomipoojan Marks Received
 * 
 * @param string $status (completed | pending | no_marked)
 * @param float  $perProjectMarks
 * @return float
 */
function bhoomipoojanMarksReceived($status, $perProjectMarks)
{
    if ($status === 'completed') {
        return round($perProjectMarks, 2);
    }

    if ($status === 'pending') {
        return round($perProjectMarks / 2, 2);
    }

    return 0;
}

/**
 * Bhoomipoojan Row Class
 */
function bhoomipoojanRowClass($status)
{
    switch ($status) {
        case 'completed':
            return 'bg-success-light';
        case 'pending':
            return 'bg-warning-light';
        default:
            return '';
    }
}

//Lokarpan
function lokarpanStatusText($status)
{
    $status = $status ?? 'no_marked';

    return match ($status) {
        'completed' => 'Marked (Completed)',
        'pending'   => 'Marked (Pending)',
        default     => 'No Marked',
    };
}

function lokarpanMarksReceived($status, $perProjectMarks)
{
    $status = $status ?? 'no_marked';

    return match ($status) {
        'completed' => round($perProjectMarks, 2),
        'pending'   => round($perProjectMarks / 2, 2),
        default     => 0,
    };
}

function lokarpanRowClass($status)
{
    $status = $status ?? 'no_marked';

    return match ($status) {
        'completed' => 'bg-success-light',
        'pending'   => 'bg-warning-light',
        default     => '',
    };
}

//manpower & Machinery
function manpowerMachineryStatusText($lastDate)
{
    if (empty($lastDate)) {
        return 'No Data Updated';
    }

    $days = floor((time() - strtotime($lastDate)) / 86400);

    return ($days <= 8)
        ? 'Last Data Updated Within 8 Days'
        : 'Last Data Updated More than 8 Days';
}

function manpowerMachineryMarksReceived($lastDate, $perProjectMarks)
{
    if (empty($lastDate)) {
        return 0;
    }

    $days = floor((time() - strtotime($lastDate)) / 86400);

    return ($days <= 8) ? $perProjectMarks : 0;
}

function manpowerMachineryRowClass($lastDate)
{
    if (empty($lastDate)) {
        return 'table-danger';   // No Data Updated
    }

    $days = floor((time() - strtotime($lastDate)) / 86400);

    return ($days <= 8)
        ? 'table-success'       
        : 'table-warning'; 
}
