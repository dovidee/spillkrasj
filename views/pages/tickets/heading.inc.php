<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b skillelinje pb-6">
  <div>
    <h1 class="text-5xl text-white flex items-center gap-3">
      <?php if ($game === false): ?>
        <span><?= isStaff() ? "Saker" : "Spill" ?></span>
      <?php else: ?>
        <span><?= escapeHtml($game["spillnavn"]) ?></span>
        <span class="teller text-base"><?= count($tickets) ?></span>
      <?php endif; ?>
    </h1>
    <p class="text-sm dempet mt-2">
      <?php if ($game === false): ?>
        Velg et spill for å se sakene.
      <?php elseif (isStaff()): ?>
        Oversikt over innsendte krasjrapporter for dette spillet.
      <?php else: ?>
        Dine egne krasjrapporter for dette spillet.
      <?php endif; ?>
    </p>
  </div>

  <?php // Ny sak is only shown inside a game, where the game is locked. ?>
  <?php if ($game !== false): ?>
    <div class="flex flex-wrap items-center gap-4">
      <a href="tickets.php" class="knapp-sekundar knapp-liten">
        <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#arrow-left"></use></svg><span>Alle spill</span>
      </a>
      <button type="button" class="knapp-hoved knapp-liten" data-apne-modal="ny-ticket-modal">
        <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#plus"></use></svg><span>Ny sak</span>
      </button>
    </div>
  <?php endif; ?>
</div>
