<section class="kort lg:col-span-2 p-6 space-y-6">
  <div class="flex items-center justify-between border-b skillelinje pb-4">
    <h2 class="text-lg font-bold text-white flex items-center gap-2">
      <svg class="ikon text-yellow-400" aria-hidden="true"><use href="frontend/ikoner.svg#bolt"></use></svg>
      <span>Siste krasj-rapporter</span>
    </h2>
    <a href="tickets.php" class="tekstknapp text-xs">Se alle</a>
  </div>

  <?php if (empty($sisteSaker)): ?>
    <p class="text-sm dempet">Ingen saker ennå.</p>
  <?php else: ?>
    <ul class="space-y-4">
      <?php foreach ($sisteSaker as $sak): ?>
        <li>
          <a href="tickets.php?spill=<?= sikreTekst(urlencode($sak['spill'])) ?>#ticket-<?= sikreTekst($sak['id']) ?>" class="innfelt kort-hover block p-4">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
              <span class="text-sm font-bold text-white lang-tekst"><?= sikreTekst($sak['tittel']) ?></span>
              <span class="text-xs font-mono dempet"><?= sikreTekst(substr($sak['opprettet'], 0, 16)) ?></span>
            </div>
            <p class="text-xs dempet line-clamp-1"><?= sikreTekst($sak['beskrivelse']) ?></p>
            <div class="mt-3 flex flex-wrap items-center gap-2">
              <span class="merke <?= hentMerkeKlasse($sak['status']) ?>">#<?= sikreTekst($sak['id']) ?> <?= sikreTekst($sak['status']) ?></span>
              <span class="merke <?= hentMerkeKlasse($sak['alvorlighetsgrad']) ?>"><?= sikreTekst($sak['alvorlighetsgrad']) ?> hastegrad</span>
            </div>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</section>
