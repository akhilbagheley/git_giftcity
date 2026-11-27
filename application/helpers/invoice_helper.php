<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Get Invoice Raised & Processed Count (Project-wise)
 */
function getInvoiceCounts($ci, $projectId)
{
    $data = $ci->db
        ->select('
            COUNT(DISTINCT ir.invoice_id) AS invoice_raised,
            COUNT(DISTINCT ip.invoice_id) AS invoice_processed
        ')
        ->from('tbl_project p')
        ->join(
            'tbl_project_invoice_report ir',
            'ir.project_id = p.project_id AND ir.is_deleted = 0',
            'left'
        )
        ->join(
            'tbl_project_invoice_process_report ip',
            'ip.project_id = p.project_id AND ip.is_deleted = 0',
            'left'
        )
        ->where('p.project_id', $projectId)
        ->get()
        ->row_array();

    return [
        'invoice_raised'    => (int) ($data['invoice_raised'] ?? 0),
        'invoice_processed' => (int) ($data['invoice_processed'] ?? 0),
    ];
}
function invoiceStatusText($invoiceRaised)
{
    return ($invoiceRaised > 0)
        ? 'Invoice Raised'
        : 'No Invoice Raised';
}
function invoiceProcessedRatio($raised, $processed)
{
    if ($raised <= 0) {
        return 0;
    }
    return round($processed / $raised, 3);
}
function invoiceMarksReceived($raised, $processed, $perProjectMarks)
{
    if ($raised <= 0) {
        return 0;
    }

    $ratio = $processed / $raised;
    return round($ratio * $perProjectMarks, 2);
}

function invoiceStatusRowClass($invoiceRaised, $invoiceProcessed)
{
    if ($invoiceRaised <= 0) {
        return 'neutral';
    }

    if ($invoiceProcessed <= 0) {
        return 'warn';
    }

    if ($invoiceProcessed < $invoiceRaised) {
        return 'warn';
    }

    return 'ok';
}

