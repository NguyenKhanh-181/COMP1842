<?php
// Small helper functions (no database here - that is in the classes/ folder)

// 152 -> "2h 32m"
function formatDuration($minutes)
{
    if (!$minutes) {
        return '';
    }
    $hours = intdiv((int)$minutes, 60);
    $rest = (int)$minutes % 60;
    return ($hours ? $hours . 'h ' : '') . ($rest ? $rest . 'm' : '');
}

// Empty text box -> NULL in the database
function emptyToNull($value)
{
    $value = trim($value ?? '');
    return $value === '' ? null : $value;
}

// Allowed poster file name (only a file name inside images/, only image types)
function isValidPoster($poster)
{
    $extension = strtolower(pathinfo($poster, PATHINFO_EXTENSION));
    return $poster !== ''
        && $poster === basename($poster)
        && in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
}
