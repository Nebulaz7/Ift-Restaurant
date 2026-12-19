<?php
// ERROR PAGE shown when validation fails (leader only).
// Receives $errors (array of messages) from process_reservation.php.
require_once __DIR__ . '/../helpers/view.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reservation Error | IFT Food Republic</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="../frontend/css/base.css">
</head>
<body>

  <main class="section">
    <div class="container">
      <h1>Please Check Your Reservation</h1>

      <p>We could not save your reservation yet. Please fix the following:</p>

      <!-- List of validation errors -->
      <ul>
        <?php foreach ($errors as $error): ?>
          <li><?php echo e($error); ?></li>
        <?php endforeach; ?>
      </ul>

      <!-- history.back() keeps the values the visitor already typed -->
      <p>
        <button type="button" class="btn" onclick="history.back()">Go back and fix</button>
      </p>

      <p>
        <a href="../frontend/pages/reservation.html">Or open the reservation page again</a>
      </p>
    </div>
  </main>

</body>
</html>
