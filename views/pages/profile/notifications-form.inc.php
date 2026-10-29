<form method="post" action="profile.php?fane=varsler" class="kort max-w-xl p-6 space-y-6">
  <?= lagCsrfFelt() ?>
  <input type="hidden" name="handling" value="varsler">
  <h2 class="text-lg font-bold text-white">Varslingsinnstillinger</h2>
  <div class="space-y-4">
    <?php foreach ($varsler as $nokkel => $varsel): ?>
      <label class="flex items-center gap-3 cursor-pointer">
        <input type="checkbox" name="varsler[<?= sikreTekst($nokkel) ?>]" class="avkryssing" <?= $varsel['pa'] ? 'checked' : '' ?>>
        <span class="text-sm font-medium"><?= sikreTekst($varsel['tekst']) ?></span>
      </label>
    <?php endforeach; ?>
    <button type="submit" class="knapp-hoved">Lagre innstillinger</button>
  </div>
</form>
