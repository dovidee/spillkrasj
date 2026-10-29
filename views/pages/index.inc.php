<div class="space-y-8">
  <?php require __DIR__ . '/index/welcome.inc.php'; ?>
  <?php require __DIR__ . '/index/stats.inc.php'; ?>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <?php require __DIR__ . '/index/recent-tickets.inc.php'; ?>
    <?php require __DIR__ . '/index/user-games.inc.php'; ?>
  </div>
</div>
