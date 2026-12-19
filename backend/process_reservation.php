<?php
// RESERVATION FORM PROCESSING (leader only).
// The form in frontend/pages/reservation.html posts here.
require_once __DIR__ . '/helpers/validator.php';
require_once __DIR__ . '/helpers/view.php';

// Accept POST requests only; anything else goes back to the form.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../frontend/pages/reservation.html');
    exit;
}

// Safely read one submitted text value and trim it.
function posted($key) {
    return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
}

// Read and tidy the submitted values (names match reservation.html).
$fullname = posted('fullname');
$email = posted('email');
$phone = posted('phone');
$guests = posted('guests');
$date = posted('date');
$time = posted('time');
$requests = posted('requests');

// Validate every field; each helper returns '' when the value is fine.
$errors = [];

$message = validate_name($fullname);
if ($message !== '') {
    $errors[] = $message;
}

$message = validate_email($email);
if ($message !== '') {
    $errors[] = $message;
}

$message = validate_phone($phone);
if ($message !== '') {
    $errors[] = $message;
}

$message = validate_party_size($guests);
if ($message !== '') {
    $errors[] = $message;
}

$message = validate_date($date);
if ($message !== '') {
    $errors[] = $message;
}

$message = validate_time($time, $date);
if ($message !== '') {
    $errors[] = $message;
}

$message = validate_special_request($requests);
if ($message !== '') {
    $errors[] = $message;
}

// Show the error page and keep what the visitor typed.
if (!empty($errors)) {
    http_response_code(422);
    require __DIR__ . '/views/reservation_error.php';
    exit;
}

// Remove formatting characters before saving the phone number.
$phoneClean = preg_replace('/[\s\-()]/', '', $phone);

// Connect to the database.
require_once __DIR__ . '/config/db.php';

// Save the reservation with a prepared statement.
try {
    $sql = 'INSERT INTO reservations
                (full_name, phone, email, reservation_date, reservation_time, party_size, special_request)
            VALUES
                (:full_name, :phone, :email, :reservation_date, :reservation_time, :party_size, :special_request)';

    $statement = $pdo->prepare($sql);
    $statement->execute([
        ':full_name' => $fullname,
        ':phone' => $phoneClean,
        ':email' => $email === '' ? null : $email,
        ':reservation_date' => $date,
        ':reservation_time' => $time,
        ':party_size' => (int) $guests,
        ':special_request' => $requests === '' ? null : $requests,
    ]);
} catch (PDOException $dbError) {
    // Do not show database details to visitors.
    http_response_code(500);
    $errors = ['Sorry, we could not save your reservation right now. Please try again later.'];
    require __DIR__ . '/views/reservation_error.php';
    exit;
}

// Details used by the confirmation page.
$reservation = [
    'full_name' => $fullname,
    'phone' => $phoneClean,
    'email' => $email,
    'reservation_date' => $date,
    'reservation_time' => $time,
    'party_size' => (int) $guests,
    'special_request' => $requests,
];

// Show the confirmation page.
require __DIR__ . '/views/reservation_success.php';
