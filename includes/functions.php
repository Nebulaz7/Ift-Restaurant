<?php
// SMALL HELPER FUNCTIONS (leader only).
// TODO (leader): add validation helpers for the reservation form here.

// Safely print user text inside HTML.
function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
