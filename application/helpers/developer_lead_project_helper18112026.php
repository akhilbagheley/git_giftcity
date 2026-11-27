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
