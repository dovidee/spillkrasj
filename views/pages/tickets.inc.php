<div class="space-y-6">
  <?php require __DIR__ . "/tickets/heading.inc.php"; ?>

  <?php
  $errorClass = "mb-6";
  require __DIR__ . "/../form-errors.inc.php";
  ?>

  <?php if ($game === false): ?>
    <?php require __DIR__ . "/tickets/game-banners.inc.php"; ?>
  <?php else: ?>
    <?php if (isStaff()) require __DIR__ . "/tickets/krasjql.inc.php"; ?>

    <?php if (empty($tickets)): ?>
      <p class="kort p-6 text-sm dempet">Ingen saker å vise.</p>
    <?php else: ?>
      <?php require __DIR__ . "/tickets/ticket-list.inc.php"; ?>
    <?php endif; ?>

    <?php require __DIR__ . "/../new-ticket-popup.inc.php"; ?>
  <?php endif; ?>
</div>
