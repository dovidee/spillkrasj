<section class="kort lg:col-span-2 p-6 space-y-6">
  <div class="flex items-center justify-between border-b skillelinje pb-4">
    <h2 class="text-lg font-bold text-white flex items-center gap-2">
      <svg class="ikon text-yellow-400" aria-hidden="true"><use href="frontend/ikoner.svg#bolt"></use></svg>
      <?php if (isStaff()): ?>
        <span>Siste krasj-rapporter</span>
      <?php else: ?>
        <span>Dine siste krasj-rapporter</span>
      <?php endif; ?>
    </h2>
    <a href="tickets.php" class="tekstknapp text-xs">Se alle</a>
  </div>

  <?php if (empty($recentTickets)): ?>
    <p class="text-sm dempet">Ingen saker ennå.</p>
  <?php else: ?>
    <ul class="space-y-4">
      <?php foreach ($recentTickets as $ticket): ?>
        <li>
          <a href="ticket.php?sak_id=<?= $ticket["sak_id"] ?>" class="innfelt kort-hover block p-4">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
              <span class="text-sm font-bold text-white lang-tekst"><?= escapeHtml($ticket["kort_beskrivelse"]) ?></span>
              <span class="text-xs font-mono dempet"><?= escapeHtml(formatDateTime($ticket["oppdatert"])) ?></span>
            </div>
            <p class="text-xs dempet"><?= escapeHtml($ticket["spillnavn"]) ?></p>
            <div class="mt-3 flex flex-wrap items-center gap-2">
              <span class="merke <?= badgeClass($ticket["status"]) ?>">#<?= $ticket["sak_id"] ?> <?= escapeHtml(label($ticket["status"])) ?></span>
              <span class="merke <?= badgeClass($ticket["prioritet"]) ?>"><?= escapeHtml(label($ticket["prioritet"])) ?> prioritet</span>
            </div>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</section>
