</main>

<?php require __DIR__ . '/status-popup.inc.php'; ?>

<?php if ($loggetInn) require __DIR__ . '/new-ticket-popup.inc.php'; ?>
<?php if ($loggetInn) require __DIR__ . '/logout-popup.inc.php'; ?>

<footer class="panel border-t py-6 mt-12 text-center text-xs dempet">
  <div class="max-w-7xl mx-auto px-4">
    <p>SpillKrasj kundestøttesystem &copy; <?= date('Y') ?></p>
  </div>
</footer>
</body>
</html>
