<?php
// RESERVATION FORM PROCESSING (leader only).
// The form in frontend/pages/reservation.html posts here.
//
// TODO:
//  1. Accept POST only
//  2. Validate every field (helpers/validator.php)
//  3. Save with a PDO prepared statement (config/db.php)
//  4. Show views/reservation_success.php or views/reservation_error.php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../frontend/pages/reservation.html');
    exit;
}
