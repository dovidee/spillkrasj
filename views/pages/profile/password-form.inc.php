<form method="post" action="profile.php?fane=passord" class="kort max-w-xl p-6 space-y-6">
  <?= lagCsrfFelt() ?>
  <input type="hidden" name="handling" value="passord">
  <h2 class="text-lg font-bold text-white">Endre passord</h2>
  <div class="space-y-4">
    <div>
      <label for="naavaerendepassord" class="etikett">Nåværende passord</label>
      <input type="password" id="naavaerendepassord" name="naavaerendepassord" required maxlength="<?= PASSORD_MAKS ?>"
             placeholder="••••••••••••" class="felt">
    </div>
    <div>
      <label for="passord" class="etikett">Nytt passord</label>
      <input type="password" id="passord" name="passord" required minlength="<?= PASSORD_MIN ?>" maxlength="<?= PASSORD_MAKS ?>"
             placeholder="••••••••••••" class="felt">
    </div>
    <div>
      <label for="bekreftpassord" class="etikett">Bekreft nytt passord</label>
      <input type="password" id="bekreftpassord" name="bekreftpassord" required minlength="<?= PASSORD_MIN ?>" maxlength="<?= PASSORD_MAKS ?>"
             placeholder="••••••••••••" class="felt">
    </div>
    <button type="submit" class="knapp-hoved">Oppdater passord</button>
  </div>
</form>
