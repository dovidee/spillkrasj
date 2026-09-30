<?php
// HTML for tickets-siden. Logikken ligger i tickets.php.
?>
<div class="space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b skillelinje pb-6">
    <div>
      <h1 class="text-2xl font-black text-white flex items-center gap-3">
        <span>Tickets</span>
        <span class="rounded-full bg-linear-to-r from-yellow-400 to-orange-600 px-2.5 py-0.5 text-sm font-bold text-neutral-950"><?= count($tickets) ?></span>
      </h1>
      <p class="text-sm dempet mt-1">Oversikt over innsendte feilmeldinger, krasjlogger og systemdumper.</p>
    </div>
    <button type="button" class="knapp-hoved knapp-liten" data-apne-modal="ny-ticket-modal">
      <i class="fa-solid fa-plus" aria-hidden="true"></i><span>Ny ticket</span>
    </button>
  </div>

  <?php
  $feilKlasse = 'mb-6';
  require __DIR__ . '/../partials/feilmeldinger.php';
  ?>

  <?php if (empty($tickets)): ?>
    <p class="kort p-6 text-sm dempet">Ingen tickets er registrert ennå.</p>
  <?php else: ?>
    <ul class="space-y-4">
      <?php foreach ($tickets as $ticket): ?>
        <li id="ticket-<?= escape($ticket['id']) ?>" class="kort kort-hover p-6 scroll-mt-24">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b skillelinje">
            <h2 class="text-lg font-bold text-white lang-tekst"><?= escape($ticket['tittel']) ?></h2>
            <span class="text-xs font-mono dempet shrink-0"><?= escape($ticket['opprettet']) ?></span>
          </div>

          <div class="py-4 space-y-3">
            <div class="flex flex-wrap items-center gap-2">
              <span class="merke merke-gul">#<?= escape($ticket['id']) ?></span>
              <?php if (isset($spillKatalog[$ticket['spill']])): ?>
                <span class="merke merke-noytral"><?= escape($spillKatalog[$ticket['spill']]['tittel']) ?></span>
              <?php endif; ?>
              <span class="merke <?= statusFarge($ticket['status']) ?>"><?= escape($ticket['status']) ?></span>
              <span class="merke <?= alvorlighetsFarge($ticket['alvorlighetsgrad']) ?>"><?= escape($ticket['alvorlighetsgrad']) ?></span>
              <?php if ($ticket['ulest']): ?>
                <span class="merke merke-fuchsia">Ulest</span>
              <?php endif; ?>
            </div>
            <p class="text-sm text-gray-300 leading-relaxed whitespace-pre-line lang-tekst rullefelt"><?= escape($ticket['beskrivelse']) ?></p>
          </div>

          <?php $vedlegg = array_merge($ticket['vedleggDMP'], $ticket['vedleggBILDE']); ?>
          <?php if (!empty($vedlegg)): ?>
            <div class="pt-4 border-t skillelinje flex flex-wrap items-center gap-2">
              <span class="text-xs dempet font-semibold mr-2">
                <i class="fa-solid fa-paperclip mr-1 text-yellow-400" aria-hidden="true"></i> Filer:
              </span>
              <?php foreach ($vedlegg as $fil): ?>
                <span class="innfelt px-3 py-1 text-xs font-mono text-gray-300 lang-tekst"><?= escape($fil) ?></span>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div>
