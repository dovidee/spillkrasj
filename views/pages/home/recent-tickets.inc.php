<section class="lg:col-span-2 space-y-4">
  <div class="flex items-center justify-between">
    <h2 class="seksjonstittel">
      <?php if (isStaff()): ?>
        <span>Siste krasj-rapporter</span>
      <?php else: ?>
        <span>Dine siste krasj-rapporter</span>
      <?php endif; ?>
    </h2>
    <a href="tickets.php" class="tekstknapp text-xs">Se alle</a>
  </div>

  <?php if (empty($recentTickets)): ?>
    <p class="kort p-6 text-sm dempet">Ingen saker ennå. Trykk Rapporter krasj når et spill krasjer.</p>
  <?php else: ?>
    <ul class="stabel space-y-3">
      <?php foreach ($recentTickets as $ticket): ?>
        <li>
          <a href="ticket.php?sak_id=<?= $ticket["sak_id"] ?>" class="kort kort-hover flex flex-col gap-3 p-4 sm:flex-row sm:items-center">
            <span class="font-mono text-sm uthevet shrink-0">#<?= $ticket["sak_id"] ?></span>
            <span class="min-w-0 flex-1">
              <span class="block text-sm font-bold text-white lang-tekst"><?= escapeHtml($ticket["kort_beskrivelse"]) ?></span>
              <span class="block text-xs dempet"><?= escapeHtml($ticket["spillnavn"]) ?>, <span class="font-mono"><?= escapeHtml(formatDateTime($ticket["oppdatert"])) ?></span></span>
            </span>
            <span class="flex flex-wrap gap-2 shrink-0">
              <span class="merke <?= badgeClass($ticket["status"]) ?>"><?= escapeHtml(label($ticket["status"])) ?></span>
              <span class="merke <?= badgeClass($ticket["prioritet"]) ?>"><?= escapeHtml(label($ticket["prioritet"])) ?></span>
            </span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</section>
