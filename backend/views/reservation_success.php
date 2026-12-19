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
  <link rel="stylesheet" href="../frontend/css/pages/reservation.css">
</head>
<body>

  <!-- ===== HEADER: leader only, do not edit ===== -->
  <header class="site-header">
    <div class="container header-inner">
      <a class="logo" href="https://ift-restaurant-frontend.vercel.app/">IFT Food Republic</a>
      <button class="nav-toggle" id="nav-toggle" aria-label="Open menu" aria-expanded="false">Menu</button>
      <nav class="site-nav" id="site-nav" aria-label="Main navigation">
        <a href="https://ift-restaurant-frontend.vercel.app/">Home</a>
        <a href="https://ift-restaurant-frontend.vercel.app/pages/about.html">About</a>
        <a href="https://ift-restaurant-frontend.vercel.app/pages/menu.html">Menu</a>
        <a href="https://ift-restaurant-frontend.vercel.app/pages/reservation.html">Reservation</a>
        <a href="https://ift-restaurant-frontend.vercel.app/pages/contact.html">Contact</a>
      </nav>
    </div>
  </header>
  <!-- ===== END HEADER ===== -->

  <main>
    <section class="section reservation-section">
      <div class="container">
        <div class="reservation-card">

          <div class="reservation-header">
            <h1>Reservation Received</h1>
            <p>
              Thank you, <?php echo e($reservation['full_name']); ?>.
              Your table is saved for
              <?php echo e($readableDate); ?> at <?php echo e($readableTime); ?>.
            </p>
          </div>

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
            <a class="btn" href="https://ift-restaurant-frontend.vercel.app/">Back to Home</a>
            <a href="https://ift-restaurant-frontend.vercel.app/pages/reservation.html">Make another reservation</a>
          </p>

        </div>
      </div>
    </section>
  </main>

  <!-- ===== FOOTER: leader only, do not edit ===== -->
  <footer class="site-footer">
    <div class="container">
      <p>&copy; 2026 IFT Food Republic. Student project, not a real business.</p>
    </div>
  </footer>
  <!-- ===== END FOOTER ===== -->

  <script src="../frontend/js/main.js"></script>
</body>
</html>
