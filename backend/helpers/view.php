<?php
// VIEW HELPERS (leader only).

// Safely print user text inside HTML.
function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
