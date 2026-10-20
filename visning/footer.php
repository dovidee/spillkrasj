</main>

<?php require __DIR__ . '/toast.php'; ?>

<!-- Når brukeren er logget inn, så vises modalen for å opprette ny ticket -->
<?php if ($loggetinn) require __DIR__ . '/ny-ticket-modal.php'; ?>
<?php if ($loggetinn) require __DIR__ . '/loggut-modal.php'; ?>

<footer class="panel border-t py-6 mt-12 text-center text-xs dempet">
  <div class="max-w-7xl mx-auto px-4">
    <!-- Copy lager en copyright symbol -->
    <p>SpillKrasj supportsystem &copy; <?= date('Y') ?></p>
  </div>
</footer>
</body>
</html>
