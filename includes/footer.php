<?php
// SHARED FOOTER (leader only, do not edit).
// TODO (leader): real address, phone, hours from docs/DESIGN.md
?>
</main>
<footer class="site-footer">
  <div class="container">
    <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($site_name ?? 'Restaurant Name'); ?>. Student project, not a real business.</p>
  </div>
</footer>
<script src="js/main.js"></script>
<?php
// Page specific script, e.g. $page_js = 'reservation.js'; set before the header include.
if (!empty($page_js)) {
    echo '<script src="js/' . htmlspecialchars($page_js) . '"></script>';
}
?>
</body>
</html>
