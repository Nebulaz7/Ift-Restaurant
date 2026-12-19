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
            <h1>Please Check Your Reservation</h1>
            <p>We could not save your reservation yet. Please fix the following:</p>
          </div>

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
            <a href="https://ift-restaurant-frontend.vercel.app/pages/reservation.html">Or open the reservation page again</a>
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
