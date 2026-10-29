<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b skillelinje pb-6">
  <div>
    <h1 class="text-2xl font-black text-white flex items-center gap-3">
      <?php if ($valgtSpill === null): ?>
        <span>Saker</span>
      <?php else: ?>
        <span><?= sikreTekst($valgtSpill['tittel']) ?></span>
        <span class="rounded-full bg-linear-to-r from-yellow-400 to-orange-600 px-2.5 py-0.5 text-sm font-bold text-neutral-950"><?= count($saker) ?></span>
      <?php endif; ?>
    </h1>
    <p class="text-sm dempet mt-1">
      <?= $valgtSpill === null ? 'Velg et spill for å se sakene.' : 'Oversikt over innsendte feilmeldinger, krasjlogger og systemdumper.' ?>
    </p>
  </div>
  <div class="flex flex-wrap items-center gap-4">
    <?php if ($valgtSpill !== null): ?>
      <a href="tickets.php" class="knapp-sekundar knapp-liten">
        <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#arrow-left"></use></svg><span>Alle spill</span>
      </a>
    <?php endif; ?>
    <button type="button" class="knapp-hoved knapp-liten" data-apne-modal="ny-ticket-modal">
      <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#plus"></use></svg><span>Ny sak</span>
    </button>
  </div>
</div>
