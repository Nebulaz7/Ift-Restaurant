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

<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Invalid request method.");
}

$fullname = trim($_POST["fullname"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$guests = $_POST["guests"] ?? "";
$date = $_POST["date"] ?? "";
$time = $_POST["time"] ?? "";
$requests = trim($_POST["requests"] ?? "");

$errors = [];

// Validate full name
if (strlen($fullname) < 2) {
    $errors[] = "Please enter a valid full name.";
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

// Validate phone
if (!preg_match('/^[+0-9()\s-]{7,20}$/', $phone)) {
    $errors[] = "Please enter a valid phone number.";
}

// Validate guests
if (!filter_var($guests, FILTER_VALIDATE_INT) ||
    $guests < 1 || $guests > 10) {
    $errors[] = "Please select a valid number of guests.";
}

// Validate date
$dateObject = DateTime::createFromFormat('!Y-m-d', $date);

if (!$dateObject || $dateObject->format('Y-m-d') !== $date ||
    $date < date('Y-m-d')) {
    $errors[] = "Please select a valid reservation date.";
}

// Validate time
if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $time)) {
    $errors[] = "Please select a valid reservation time.";
}


// Display errors
if (!empty($errors)) {

    http_response_code(422);

    echo "<h2>Reservation Error</h2>";

    foreach ($errors as $error) {
        echo "<p>" . htmlspecialchars($error) . "</p>";
    }

    echo '<a href="../frontend/pages/reservation.html">Go Back</a>';

    exit();
}


// Escape information before displaying
$safeName = htmlspecialchars($fullname, ENT_QUOTES, 'UTF-8');
$safeEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$safePhone = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
$safeRequests = htmlspecialchars($requests, ENT_QUOTES, 'UTF-8');

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reservation Successful</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .success-box {
            background: white;
            padding: 40px;
            border-radius: 12px;
            text-align: center;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        h1 {
            color: #b8860b;
        }

        p {
            color: #555;
            line-height: 1.7;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 25px;
            background: #b8860b;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

    </style>

</head>

<body>

<div class="success-box">

    <h1>Reservation Received!</h1>

    <p>
        Thank you, <?php echo $safeName; ?>.
        Your reservation details have been received.
    </p>

    <p>
        <strong>Email:</strong> <?php echo $safeEmail; ?>
    </p>

    <p>
        <strong>Phone:</strong> <?php echo $safePhone; ?>
    </p>

    <p>
        <strong>Guests:</strong> <?php echo (int)$guests; ?>
    </p>

    <p>
        <strong>Date:</strong> <?php echo htmlspecialchars($date); ?>
    </p>

    <p>
        <strong>Time:</strong> <?php echo htmlspecialchars($time); ?>
    </p>

    <p>
        <strong>Special Requests:</strong>
        <?php echo $safeRequests ?: "None"; ?>
    </p>

    <a href="../frontend/pages/reservation.html">
        Back to Reservation
    </a>

</div>

</body>
</html>
