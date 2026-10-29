<form method="post" action="profile.php?fane=profil" class="kort lg:col-span-2 p-6 space-y-6">
  <?= lagCsrfFelt() ?>
  <input type="hidden" name="handling" value="profil">
  <h2 class="text-sm font-bold uppercase tracking-wider dempet">Grunnleggende informasjon</h2>

  <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 items-center border-b skillelinje pb-6">
    <div class="flex items-center gap-4">
      <div class="flex h-16 w-16 items-center justify-center rounded-full bg-linear-to-tr from-yellow-400 to-orange-600 text-xl font-black text-neutral-950 shadow-lg">
        <?= sikreTekst(mb_strtoupper(mb_substr($bruker->brukernavn, 0, 2))) ?>
      </div>
    </div>
    <div class="sm:col-span-2">
      <label for="brukernavn" class="etikett">Brukernavn</label>
      <input type="text" id="brukernavn" value="<?= sikreTekst($bruker->brukernavn) ?>" class="felt" readonly>
    </div>
  </div>

  <div class="border-b skillelinje pb-6">
    <label for="epost" class="etikett">E-post</label>
    <input type="email" id="epost" name="epost" required maxlength="<?= EPOST_MAKS ?>"
           value="<?= sikreTekst($bruker->epost) ?>" class="felt">
  </div>

  <div>
    <label for="bio" class="etikett">Om meg</label>
    <textarea id="bio" name="ommeg" rows="4" maxlength="<?= OM_MEG_MAKS ?>" class="felt"
              placeholder="Skriv litt om dine favorittspill og maskinvare..."><?= sikreTekst($bruker->omMeg) ?></textarea>
  </div>

  <div class="flex justify-end pt-2">
    <button type="submit" class="knapp-hoved">
      <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#floppy-disk"></use></svg><span>Lagre endringer</span>
    </button>
  </div>
</form>
