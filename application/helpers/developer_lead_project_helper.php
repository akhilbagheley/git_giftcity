<?php

defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('dlp_value')) {
    function dlp_value($record, $field, $default = '')
    {
        $value = is_array($record) && array_key_exists($field, $record) ? $record[$field] : $default;
        return html_escape($value === null ? '' : $value);
    }
}

if (!function_exists('dlp_checked')) {
    function dlp_checked($record, $field, $value)
    {
        return is_array($record) && isset($record[$field]) && (string) $record[$field] === (string) $value
            ? ' checked'
            : '';
    }
}

if (!function_exists('dlp_selected')) {
    function dlp_selected($record, $field, $value, $default = null)
    {
        $current = is_array($record) && array_key_exists($field, $record) ? $record[$field] : $default;
        return (string) $current === (string) $value ? ' selected' : '';
    }
}

if (!function_exists('dlp_selected_multiple')) {
    function dlp_selected_multiple($record, $field, $value)
    {
        $selected = [];
        if (is_array($record) && !empty($record[$field])) {
            $selected = json_decode($record[$field], true);
        }
        return is_array($selected) && in_array((string) $value, $selected, true) ? ' selected' : '';
    }
}

if (!function_exists('dlp_form_context')) {
    function dlp_form_context($projectToken)
    {
        $CI =& get_instance();
        $html = '<input type="hidden" name="project_token" value="' . html_escape($projectToken) . '">';
        if ($CI->config->item('csrf_protection')) {
            $html .= '<input type="hidden" name="' . html_escape($CI->security->get_csrf_token_name())
                . '" value="' . html_escape($CI->security->get_csrf_hash()) . '">';
        }
        return $html;
    }
}

if (!function_exists('dlp_timeline_summary')) {
    function dlp_timeline_summary($allotment, $dpProcess, $today = null)
    {
        $dueDate = is_array($allotment) && !empty($allotment['dp_due_date'])
            ? $allotment['dp_due_date']
            : null;
        $issueDate = is_array($dpProcess) && !empty($dpProcess['dp_issue_date'])
            ? $dpProcess['dp_issue_date']
            : null;
        $revisedDate = is_array($dpProcess) && !empty($dpProcess['revised_dp_date'])
            ? $dpProcess['revised_dp_date']
            : null;
        $summary = [
            'dp_due_date' => $dueDate,
            'dp_issue_date' => $issueDate,
            'revised_dp_date' => $revisedDate,
            'delay_text' => '',
            'is_overdue' => false,
        ];
        if (!$dueDate) {
            return $summary;
        }

        $due = new DateTimeImmutable($dueDate);
        if ($issueDate) {
            $issued = new DateTimeImmutable($issueDate);
            $days = (int) $due->diff($issued)->format('%r%a');
            if ($days > 0) {
                $summary['delay_text'] = $days . ' days delayed';
                $summary['is_overdue'] = true;
            } elseif ($days < 0) {
                $summary['delay_text'] = abs($days) . ' days early';
            } else {
                $summary['delay_text'] = 'On time';
            }
            return $summary;
        }

        $current = new DateTimeImmutable($today ?: date('Y-m-d'));
        $days = (int) $current->diff($due)->format('%r%a');
        if ($days >= 0) {
            $summary['delay_text'] = $days . ' days remaining';
        } else {
            $summary['delay_text'] = abs($days) . ' days overdue';
            $summary['is_overdue'] = true;
        }
        return $summary;
    }
}
