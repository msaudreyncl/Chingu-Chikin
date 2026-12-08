<?php
/**
 * helpers/format.php
 *
 * Shared formatting helpers used in views.
 */

function format_currency(float $amount): string
{
    return '₱' . number_format($amount, 2);
}

function format_date(string $datetime): string
{
    return date('M j, Y', strtotime($datetime));
}

function format_datetime(string $datetime): string
{
    return date('M j, Y g:i A', strtotime($datetime));
}

function status_badge(string $status): string
{
    return '<span class="badge badge-status-' . e($status) . '">' . e(ucfirst($status)) . '</span>';
}
