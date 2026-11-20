<form method="post" action="profile.php?tab=profil" class="kort lg:col-span-2 p-6 space-y-6">
  <?= csrfField() ?>
  <input type="hidden" name="handling" value="profil">
  <h2 class="seksjonstittel">Grunnleggende informasjon</h2>

  <div class="flex flex-col gap-6 border-b skillelinje pb-6 sm:flex-row sm:items-center">
    <label for="profilbilde" class="avatar-velger" title="Bytt profilbilde">
      <?php
      $avatarUser = $user;
      $avatarClass = "h-24 w-24 text-3xl";
      require __DIR__ . "/../../avatar.inc.php";
      ?>
      <span class="avatar-velger-tekst" aria-hidden="true">Bytt</span>
      <span class="sr-only">Bytt profilbilde, PNG eller JPEG, maks 2 MB</span>
      <input type="file" id="profilbilde" name="profilbilde" form="profilbilde-skjema" class="sr-only"
             accept=".png,.jpg,.jpeg" data-send-ved-valg>
    </label>
    <div class="flex-1 space-y-1">
      <label for="brukernavn" class="etikett">Brukernavn</label>
      <input type="text" id="brukernavn" value="<?= escapeHtml($user["brukernavn"]) ?>" class="felt" readonly>
      <p class="text-xs dempet">Klikk på bildet for å bytte det. PNG eller JPEG, maks 2 MB.</p>
    </div>
  </div>

  <div class="border-b skillelinje pb-6">
    <label for="epost" class="etikett">E-post</label>
    <input type="email" id="epost" name="epost" required maxlength="<?= EPOST_MAX ?>"
           value="<?= escapeHtml($user["epost"]) ?>" class="felt">
  </div>

  <?php // The three fields below are optional, and NULL in the database when empty. ?>
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
    <div>
      <label for="fornavn" class="etikett">Fornavn</label>
      <input type="text" id="fornavn" name="fornavn" maxlength="<?= NAVN_MAX ?>"
             value="<?= escapeHtml($user["fornavn"] ?? "") ?>" class="felt">
    </div>
    <div>
      <label for="etternavn" class="etikett">Etternavn</label>
      <input type="text" id="etternavn" name="etternavn" maxlength="<?= NAVN_MAX ?>"
             value="<?= escapeHtml($user["etternavn"] ?? "") ?>" class="felt">
    </div>
  </div>

  <div>
    <label for="mobilnummer" class="etikett">Mobilnummer</label>
    <input type="tel" id="mobilnummer" name="mobilnummer" maxlength="16"
           value="<?= escapeHtml($user["mobilnummer"] ?? "") ?>" class="felt" placeholder="+4712345678">
  </div>

  <div class="flex justify-end pt-2">
    <button type="submit" class="knapp-hoved">
      <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#floppy-disk"></use></svg><span>Lagre endringer</span>
    </button>
  </div>
</form>
