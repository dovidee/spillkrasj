<?php
/**
 * Bunnen av hver side, med statusmelding og dialoger for innloggede.
 *
 * @since 1.0.0
 * @var Innlogging $innlogging
 */
?>
</main>

<?php require __DIR__ . '/toast.inc.php'; ?>

<?php if ($innlogging->loggetInn) require __DIR__ . '/new-ticket-modal.inc.php'; ?>
<?php if ($innlogging->loggetInn) require __DIR__ . '/logout-modal.inc.php'; ?>

<footer class="panel border-t py-6 mt-12 text-center text-xs dempet">
  <div class="max-w-7xl mx-auto px-4">
    <p>SpillKrasj kundestøttesystem &copy; <?= date('Y') ?></p>
  </div>
</footer>
</body>
</html>
