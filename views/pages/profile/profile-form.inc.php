<form method="post" action="profile.php?tab=profil" class="kort lg:col-span-2 p-6 space-y-6">
  <?= csrfField() ?>
  <input type="hidden" name="handling" value="profil">
  <h2 class="text-sm font-bold uppercase tracking-wider dempet">Grunnleggende informasjon</h2>

  <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 items-center border-b skillelinje pb-6">
    <div class="flex items-center gap-4">
      <div class="flex h-16 w-16 items-center justify-center rounded-full bg-linear-to-tr from-yellow-400 to-orange-600 text-xl font-black text-neutral-950 shadow-lg">
        <?= escapeHtml(initials($user["brukernavn"])) ?>
      </div>
    </div>
    <div class="sm:col-span-2">
      <label for="brukernavn" class="etikett">Brukernavn</label>
      <input type="text" id="brukernavn" value="<?= escapeHtml($user["brukernavn"]) ?>" class="felt" readonly>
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
