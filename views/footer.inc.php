</main>

<?php require __DIR__ . "/status-popup.inc.php"; ?>

<?php require __DIR__ . "/loading-screen.inc.php"; ?>

<?php if (isLoggedIn()) require __DIR__ . "/logout-popup.inc.php"; ?>

<footer class="panel border-t py-6 mt-12 text-center text-xs dempet">
  <div class="max-w-7xl mx-auto px-4">
    <p>SpillKrasj kundestøttesystem &copy; <?= date("Y") ?></p>
  </div>
</footer>
</body>
</html>
