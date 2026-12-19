<?php
// CONFIRMATION PAGE shown after a valid reservation (leader only).
// Receives $reservation (array) from process_reservation.php.
require_once __DIR__ . '/../helpers/view.php';

// Make the date and time easy to read.
$readableDate = date('l, j F Y', strtotime($reservation['reservation_date']));
$readableTime = date('g:i A', strtotime($reservation['reservation_time']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reservation Confirmed | IFT Food Republic</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="../frontend/css/base.css">
</head>
<body>

  <main class="section">
    <div class="container">
      <h1>Reservation Received</h1>

      <p>
        Thank you, <?php echo e($reservation['full_name']); ?>.
        Your table is saved for
        <?php echo e($readableDate); ?> at <?php echo e($readableTime); ?>.
      </p>

      <!-- Reservation summary -->
      <h2>Your Details</h2>
      <ul>
        <li><strong>Name:</strong> <?php echo e($reservation['full_name']); ?></li>
        <li><strong>Date:</strong> <?php echo e($readableDate); ?></li>
        <li><strong>Time:</strong> <?php echo e($readableTime); ?></li>
        <li><strong>Guests:</strong> <?php echo (int) $reservation['party_size']; ?></li>
        <li><strong>Phone:</strong> <?php echo e($reservation['phone']); ?></li>
        <li>
          <strong>Email:</strong>
          <?php echo $reservation['email'] !== '' ? e($reservation['email']) : 'Not provided'; ?>
        </li>
        <li>
          <strong>Special requests:</strong>
          <?php echo $reservation['special_request'] !== '' ? e($reservation['special_request']) : 'None'; ?>
        </li>
      </ul>

      <!-- Links back to the site -->
      <p>
        <a class="btn" href="../frontend/index.html">Back to Home</a>
        <a href="../frontend/pages/reservation.html">Make another reservation</a>
      </p>
    </div>
  </main>

</body>
</html>
