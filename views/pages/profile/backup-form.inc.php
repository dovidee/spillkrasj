<form method="post" action="profile.php?tab=profil" class="kort p-6 space-y-4">
  <?= csrfField() ?>
  <input type="hidden" name="handling" value="sikkerhetskopi">
  <h2 class="text-sm font-bold uppercase tracking-wider dempet">Sikkerhetskopi av database</h2>
  <p class="text-sm dempet">Lagres utenfor nettstedet, i C:\ProgramData\SpillKrasj, med en sjekksum for hver tabell.</p>
  <button type="submit" class="knapp-sekundar knapp-liten w-full">
    <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#floppy-disk"></use></svg>
    <span>Ta sikkerhetskopi</span>
  </button>
</form>
