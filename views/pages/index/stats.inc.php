<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" aria-label="Oversikt">
  <div class="kort kort-hover p-6">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-xs font-semibold uppercase tracking-wider dempet">Aktive saker</p>
        <p class="text-3xl font-black text-white mt-1"><?= $antallSaker ?></p>
      </div>
      <span class="ikonboks merke-gul"><svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#ticket"></use></svg></span>
    </div>
    <p class="mt-4 text-xs text-yellow-400">
      <svg class="ikon mr-1" aria-hidden="true"><use href="frontend/ikoner.svg#arrow-up"></use></svg><?= $antallUleste ?> trenger oppmerksomhet
    </p>
  </div>

  <div class="kort kort-hover p-6">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-xs font-semibold uppercase tracking-wider dempet">Kontorolle</p>
        <p class="text-2xl font-black gradient-tekst mt-1"><?= sikreTekst(ucfirst($bruker->rolle)) ?></p>
      </div>
      <span class="ikonboks merke-oransje"><svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#shield-halved"></use></svg></span>
    </div>
    <p class="mt-4 text-xs dempet">Medlem siden <?= sikreTekst(formaterDato($bruker->opprettet)) ?></p>
  </div>

  <div class="kort kort-hover p-6">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-xs font-semibold uppercase tracking-wider dempet">Registrerte spill</p>
        <p class="text-3xl font-black text-white mt-1"><?= count($spill) ?></p>
      </div>
      <span class="ikonboks merke-gronn"><svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#gamepad"></use></svg></span>
    </div>
    <p class="mt-4 text-xs text-green-400 lang-tekst">
      <?php if (empty($spill)): ?>
        <a href="game-selection.php" class="hover:underline">Ingen valgt ennå, velg spill</a>
      <?php else: ?>
        <svg class="ikon mr-1" aria-hidden="true"><use href="frontend/ikoner.svg#check"></use></svg><?= sikreTekst($spillNavn) ?>
      <?php endif; ?>
    </p>
  </div>

  <div class="kort kort-hover p-6">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-xs font-semibold uppercase tracking-wider dempet">Brukere</p>
        <p class="text-3xl font-black text-white mt-1"><?= $antallBrukere ?></p>
      </div>
      <span class="ikonboks merke-gul"><svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#users"></use></svg></span>
    </div>
    <p class="mt-4 text-xs dempet">Registrerte kontoer på SpillKrasj</p>
  </div>
</section>
