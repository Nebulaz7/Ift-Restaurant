<?php
// VALIDATION FUNCTIONS (leader only).
// Each function returns an error message string, or '' when the value is fine.

// Name: required, 2 to 60 characters.
function validate_name($name) {
    $name = trim($name);
    $length = mb_strlen($name);

    if ($length < 2) {
        return 'Please enter your full name (at least 2 characters).';
    }
    if ($length > 60) {
        return 'Your name must be 60 characters or less.';
    }

    return '';
}

// Email: optional, but must be valid when filled in.
function validate_email($email) {
    $email = trim($email);

    if ($email === '') {
        return '';
    }
    if (mb_strlen($email) > 100) {
        return 'Email address must be 100 characters or less.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Please enter a valid email address, or leave it empty.';
    }

    return '';
}

// Phone: required, valid Nigerian number (local or +234 style).
function validate_phone($phone) {
    $phone = trim($phone);

    if ($phone === '') {
        return 'Please enter your phone number.';
    }

    // Remove spaces, dashes and brackets before checking the digits.
    $clean = preg_replace('/[\s\-()]/', '', $phone);

    // Accepts 0XXXXXXXXXX (11 digits) or +234XXXXXXXXXX / 234XXXXXXXXXX.
    if (!preg_match('/^(?:\+234|234|0)[789][01]\d{8}$/', $clean)) {
        return 'Please enter a valid Nigerian phone number, for example 0803 123 4567.';
    }

    return '';
}

// Date: required, valid Y-m-d date, today or later.
function validate_date($date) {
    $date = trim($date);
    $parsed = DateTime::createFromFormat('!Y-m-d', $date);

    if (!$parsed || $parsed->format('Y-m-d') !== $date) {
        return 'Please choose a valid date.';
    }
    if ($date < date('Y-m-d')) {
        return 'Please choose today or a later date.';
    }

    return '';
}

// Time: required, and must fall inside opening hours for that day of the week.
function validate_time($time, $date = '') {
    $time = trim($time);

    if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $time)) {
        return 'Please choose a valid time.';
    }

    // If the date is invalid, skip opening-hours check (date error is shown).
    $date = trim($date);
    $parsed = DateTime::createFromFormat('!Y-m-d', $date);
    if (!$parsed || $parsed->format('Y-m-d') !== $date) {
        return '';
    }

    // Opening hours in minutes after midnight.
    // Monday to Thursday: 10:00 - 22:00
    // Friday and Saturday: 10:00 - 23:30
    // Sunday: 12:00 - 21:00
    $dayNumber = (int) $parsed->format('N'); // 1 = Monday, 7 = Sunday

    if ($dayNumber <= 4) {
        $open = 10 * 60;
        $close = 22 * 60;
    } elseif ($dayNumber <= 6) {
        $open = 10 * 60;
        $close = 23 * 60 + 30;
    } else {
        $open = 12 * 60;
        $close = 21 * 60;
    }

    $minutes = ((int) substr($time, 0, 2)) * 60 + (int) substr($time, 3, 2);

    if ($minutes < $open || $minutes > $close) {
        return 'Please choose a time within our opening hours on that day.';
    }

    return '';
}

// Party size: required, whole number from 1 to 20.
function validate_party_size($size) {
    $size = trim((string) $size);

    if (!preg_match('/^\d+$/', $size)) {
        return 'Please choose the number of guests.';
    }

    $number = (int) $size;
    if ($number < 1 || $number > 20) {
        return 'Party size must be between 1 and 20 guests.';
    }

    return '';
}

// Special request: optional, up to 255 characters.
function validate_special_request($text) {
    if (mb_strlen(trim($text)) > 255) {
        return 'Special requests must be 255 characters or less.';
    }

    return '';
}
