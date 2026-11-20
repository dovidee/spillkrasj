<form method="post" action="admin.php" class="kort p-6 space-y-4" data-laster="Lager sikkerhetskopi">
  <?= csrfField() ?>
  <input type="hidden" name="handling" value="sikkerhetskopi">
  <h2 class="seksjonstittel">Sikkerhetskopi av database</h2>
  <p class="text-sm dempet">Lagres utenfor nettstedet, i C:\ProgramData\SpillKrasj, med en sjekksum for hver tabell.</p>
  <button type="submit" class="knapp-sekundar knapp-liten w-full">
    <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#floppy-disk"></use></svg>
    <span>Ta sikkerhetskopi</span>
  </button>
</form>
