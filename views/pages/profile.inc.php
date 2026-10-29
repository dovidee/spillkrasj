<div class="space-y-8">
  <div class="border-b skillelinje pb-6">
    <h1 class="text-2xl font-black text-white">Brukerprofil</h1>
    <p class="text-sm dempet mt-1">Administrer dine kontoinnstillinger, passord og tilknyttede spill.</p>
  </div>

  <nav class="flex gap-6 border-b skillelinje text-sm font-medium" aria-label="Profilfaner">
    <?php foreach ($faner as $nokkel => $navn): ?>
      <a href="?fane=<?= sikreTekst($nokkel) ?>" class="fane" <?= markerGjeldendeSide($nokkel === $aktivFane) ?>><?= sikreTekst($navn) ?></a>
    <?php endforeach; ?>
  </nav>

  <?php
  $feilKlasse = 'max-w-xl';
  require __DIR__ . '/../form-errors.inc.php';
  ?>

  <?php if ($aktivFane === 'profil'): ?>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <?php require __DIR__ . '/profile/profile-form.inc.php'; ?>
      <aside class="space-y-6">
        <?php require __DIR__ . '/profile/account.inc.php'; ?>
        <?php require __DIR__ . '/profile/games-form.inc.php'; ?>
      </aside>
    </div>
  <?php elseif ($aktivFane === 'passord'): ?>
    <?php require __DIR__ . '/profile/password-form.inc.php'; ?>
  <?php elseif ($aktivFane === 'varsler'): ?>
    <?php require __DIR__ . '/profile/notifications-form.inc.php'; ?>
  <?php endif; ?>
</div>
