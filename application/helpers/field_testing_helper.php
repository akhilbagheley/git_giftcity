<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Get latest field testing record for a project
 */
function getLatestFieldTesting($ci, $projectId)
{
    return $ci->db
        ->where('project_id', $projectId)
        ->where('is_deleted', 0)
        ->order_by('created_on', 'DESC')
        ->limit(1)
        ->get('tbl_project_testing_allotments')
        ->row_array();
}

/**
 * Field testing status text
 */
function fieldTestingStatusText($latestTesting)
{
    return empty($latestTesting)
        ? 'Not Uploaded'
        : 'Uploaded (Atleast 1)';
}

/**
 * Field testing marks received (per project)
 */
function fieldTestingMarksReceived($latestTesting, $perProjectMarks)
{
    return empty($latestTesting) ? 0 : $perProjectMarks;
}

/**
 * Field testing row CSS class
 */
function fieldTestingRowClass($latestTesting)
{
    return empty($latestTesting)
        ? 'text-danger'   // Not Uploaded
        : 'text-success'; // Uploaded
}
