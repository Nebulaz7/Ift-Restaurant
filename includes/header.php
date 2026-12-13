<?php
// SHARED HEADER (leader only, do not edit).
// Every page sets these two variables BEFORE including this file:
//   $page_title = 'Menu';        // shown in the browser tab
//   $page_css   = 'menu.css';    // that page's own CSS file in css/
$page_title = $page_title ?? 'Home';
$page_css   = $page_css ?? '';
$current    = basename($_SERVER['PHP_SELF']);

// TODO (leader): replace with the real restaurant name from docs/DESIGN.md
$site_name = 'Restaurant Name';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($page_title); ?> | <?php echo htmlspecialchars($site_name); ?></title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="css/style.css">
  <?php if ($page_css !== '') : ?>
  <link rel="stylesheet" href="css/<?php echo htmlspecialchars($page_css); ?>">
  <?php endif; ?>
</head>
<body>
<header class="site-header">
  <div class="container header-inner">
    <a class="logo" href="index.php"><?php echo htmlspecialchars($site_name); ?></a>
    <button class="nav-toggle" id="nav-toggle" aria-label="Open menu" aria-expanded="false">Menu</button>
    <nav class="site-nav" id="site-nav" aria-label="Main navigation">
      <a href="index.php"       <?php if ($current === 'index.php')       echo 'class="active"'; ?>>Home</a>
      <a href="about.php"       <?php if ($current === 'about.php')       echo 'class="active"'; ?>>About</a>
      <a href="menu.php"        <?php if ($current === 'menu.php')        echo 'class="active"'; ?>>Menu</a>
      <a href="reservation.php" <?php if ($current === 'reservation.php') echo 'class="active"'; ?>>Reservation</a>
      <a href="contact.php"     <?php if ($current === 'contact.php')     echo 'class="active"'; ?>>Contact</a>
    </nav>
  </div>
</header>
<main>
