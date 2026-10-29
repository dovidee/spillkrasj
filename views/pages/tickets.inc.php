<div class="space-y-6">
  <?php require __DIR__ . '/tickets/heading.inc.php'; ?>

  <?php
  $feilKlasse = 'mb-6';
  require __DIR__ . '/../form-errors.inc.php';
  ?>

  <?php if ($valgtSpill === null): ?>
    <?php require __DIR__ . '/tickets/game-banners.inc.php'; ?>
  <?php elseif (empty($saker)): ?>
    <p class="kort p-6 text-sm dempet">Ingen saker er registrert ennå.</p>
  <?php else: ?>
    <?php require __DIR__ . '/tickets/ticket-list.inc.php'; ?>
  <?php endif; ?>
</div>
