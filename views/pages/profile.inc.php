<div class="space-y-8">
  <div class="border-b skillelinje pb-6">
    <h1 class="text-4xl text-white">Brukerprofil</h1>
    <p class="text-sm dempet mt-1">Administrer dine kontoinnstillinger, passord og tilknyttede spill.</p>
  </div>

  <nav class="flex gap-6 border-b skillelinje text-sm font-medium" aria-label="Profilfaner">
    <?php foreach ($tabs as $tab => $tabText): ?>
      <a href="?tab=<?= escapeHtml($tab) ?>" class="fane" <?= currentPageAttribute($tab === $activeTab) ?>><?= escapeHtml($tabText) ?></a>
    <?php endforeach; ?>
  </nav>

  <?php
  $errorClass = "max-w-xl";
  require __DIR__ . "/../form-errors.inc.php";
  ?>

  <?php if ($activeTab === "profil"): ?>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <?php require __DIR__ . "/profile/profile-form.inc.php"; ?>
      <aside class="space-y-6">
        <?php require __DIR__ . "/profile/account.inc.php"; ?>
        <?php require __DIR__ . "/profile/games-form.inc.php"; ?>
        <?php if (hasRole(["admin"])) require __DIR__ . "/profile/backup-form.inc.php"; ?>
      </aside>
    </div>
  <?php elseif ($activeTab === "passord"): ?>
    <?php require __DIR__ . "/profile/password-form.inc.php"; ?>
  <?php elseif ($activeTab === "varsler"): ?>
    <?php require __DIR__ . "/profile/notifications-form.inc.php"; ?>
  <?php endif; ?>
</div>
