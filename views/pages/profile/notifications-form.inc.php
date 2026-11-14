<form method="post" action="profile.php?tab=varsler" class="kort max-w-xl p-6 space-y-6">
  <?= csrfField() ?>
  <input type="hidden" name="handling" value="varsler">
  <h2 class="text-lg font-bold text-white">Varslingsinnstillinger</h2>
  <div class="space-y-4">
    <?php foreach ($notifications as $key => $notification): ?>
      <label class="flex items-center gap-3 cursor-pointer">
        <input type="checkbox" name="varsler[<?= escapeHtml($key) ?>]" class="avkryssing" <?= $notification["on"] ? "checked" : "" ?>>
        <span class="text-sm font-medium"><?= escapeHtml($notification["text"]) ?></span>
      </label>
    <?php endforeach; ?>
    <button type="submit" class="knapp-hoved">Lagre innstillinger</button>
  </div>
</form>
