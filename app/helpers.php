<?php

/**
 * Generate URL with optional base path from environment
 */
function url(string $path = ''): string {
    $basePath = rtrim(getenv('BASE_PATH') ?: '', '/');
    $path = '/' . ltrim($path, '/');
    return $basePath . $path;
}

/**
 * Convert timestamp to relative time
 */
function timeAgo(string $datetime): string {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;
    
    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . ' minutes ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    
    return date('M j, Y', $timestamp);
}