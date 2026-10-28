<?php
/**
 * HTML-en til tickets.php.
 *
 * @since 2.0.0
 * @var array[] $saker
 * @var Spillkatalog $spillKatalog
 */
?>
<div class="space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b skillelinje pb-6">
    <div>
      <h1 class="text-2xl font-black text-white flex items-center gap-3">
        <span>Saker</span>
        <span class="rounded-full bg-linear-to-r from-yellow-400 to-orange-600 px-2.5 py-0.5 text-sm font-bold text-neutral-950"><?= count($saker) ?></span>
      </h1>
      <p class="text-sm dempet mt-1">Oversikt over innsendte feilmeldinger, krasjlogger og systemdumper.</p>
    </div>
    <button type="button" class="knapp-hoved knapp-liten" data-apne-modal="ny-ticket-modal">
      <i class="fa-solid fa-plus" aria-hidden="true"></i><span>Ny sak</span>
    </button>
  </div>

  <?php
  $feilKlasse = 'mb-6';
  require __DIR__ . '/../error-messages.inc.php';
  ?>

  <?php if (empty($saker)): ?>
    <p class="kort p-6 text-sm dempet">Ingen saker er registrert ennå.</p>
  <?php else: ?>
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
              <?php if (isset($spillKatalog->spill[$sak['spill']])): ?>
                <span class="merke merke-noytral"><?= sikreTekst($spillKatalog->spill[$sak['spill']]['tittel']) ?></span>
              <?php endif; ?>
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
                <i class="fa-solid fa-paperclip mr-1 text-yellow-400" aria-hidden="true"></i> Filer:
              </span>
              <?php foreach ($vedlegg as $fil): ?>
                <span class="innfelt px-3 py-1 text-xs font-mono text-gray-300 lang-tekst"><?= sikreTekst($fil) ?></span>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div>
