<ul class="space-y-4">
  <?php foreach ($saker as $sak): ?>
    <li id="ticket-<?= sikreTekst($sak['id']) ?>" class="kort kort-hover p-6 scroll-mt-24">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b skillelinje">
        <h2 class="text-lg font-bold text-white lang-tekst"><?= sikreTekst($sak['tittel']) ?></h2>
        <span class="text-xs font-mono dempet shrink-0"><?= sikreTekst($sak['opprettet']) ?></span>
      </div>

      <div class="py-4 space-y-3">
        <div class="flex flex-wrap items-center gap-2">
          <span class="merke merke-gul">#<?= sikreTekst($sak['id']) ?></span>
          <span class="merke <?= hentMerkeKlasse($sak['status']) ?>"><?= sikreTekst($sak['status']) ?></span>
          <span class="merke <?= hentMerkeKlasse($sak['alvorlighetsgrad']) ?>"><?= sikreTekst($sak['alvorlighetsgrad']) ?></span>
          <?php if ($sak['ulest']): ?>
            <span class="merke merke-fuchsia">Ulest</span>
          <?php endif; ?>
        </div>
        <p class="text-sm text-gray-300 leading-relaxed whitespace-pre-line lang-tekst rullefelt"><?= sikreTekst($sak['beskrivelse']) ?></p>
      </div>

      <?php $vedlegg = array_merge($sak['vedleggDMP'], $sak['vedleggBILDE']); ?>
      <?php if (!empty($vedlegg)): ?>
        <div class="pt-4 border-t skillelinje flex flex-wrap items-center gap-2">
          <span class="text-xs dempet font-semibold mr-2">
            <svg class="ikon mr-1 text-yellow-400" aria-hidden="true"><use href="frontend/ikoner.svg#paperclip"></use></svg> Filer:
          </span>
          <?php foreach ($vedlegg as $fil): ?>
            <span class="innfelt px-3 py-1 text-xs font-mono text-gray-300 lang-tekst"><?= sikreTekst($fil) ?></span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </li>
  <?php endforeach; ?>
</ul>
