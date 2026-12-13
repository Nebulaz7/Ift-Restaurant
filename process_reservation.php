<?php
// RESERVATION FORM PROCESSING (leader only).
// TODO: accept POST only, validate every field, save with a PDO prepared statement,
// then show a confirmation or send the user back with error messages.
// Rules are in AGENTS.md.

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: reservation.php');
    exit;
}
