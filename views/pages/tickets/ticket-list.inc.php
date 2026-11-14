<?php
// The overview only shows the short description. The full description is
// the first post on ticket.php.
?>
<ul class="space-y-4">
  <?php foreach ($tickets as $ticket): ?>
    <li>
      <a href="ticket.php?sak_id=<?= $ticket["sak_id"] ?>" class="kort kort-hover block p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b skillelinje">
          <h2 class="text-lg font-bold text-white lang-tekst"><?= escapeHtml($ticket["kort_beskrivelse"]) ?></h2>
          <span class="merke merke-gul shrink-0">#<?= $ticket["sak_id"] ?></span>
        </div>

        <div class="pt-4 flex flex-wrap items-center gap-2">
          <span class="merke <?= badgeClass($ticket["prioritet"]) ?>"><?= escapeHtml(label($ticket["prioritet"])) ?> prioritet</span>
          <span class="merke <?= badgeClass($ticket["status"]) ?>"><?= escapeHtml(label($ticket["status"])) ?></span>
          <?php if ($ticket["feilkode"] !== null): ?>
            <span class="merke merke-noytral font-mono"><?= escapeHtml($ticket["feilkode"]) ?></span>
          <?php endif; ?>
          <?php if ($ticket["laast"]): ?>
            <span class="merke merke-fuchsia"><svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#lock"></use></svg> Låst</span>
          <?php endif; ?>
        </div>

        <dl class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs dempet">
          <div>
            <dt class="inline font-semibold">Opprettet:</dt>
            <dd class="inline font-mono"><?= escapeHtml(formatDateTime($ticket["opprettet"])) ?></dd>
          </div>
          <div>
            <dt class="inline font-semibold">Oppdatert:</dt>
            <dd class="inline font-mono"><?= escapeHtml(formatDateTime($ticket["oppdatert"])) ?></dd>
          </div>
          <div>
            <dt class="inline font-semibold">Ansvarlig:</dt>
            <dd class="inline">
              <?php if (empty($ticket["ansvarlige"])): ?>
                Ingen
              <?php else: ?>
                <?= escapeHtml(implode(", ", array_column($ticket["ansvarlige"], "brukernavn"))) ?>
              <?php endif; ?>
            </dd>
          </div>
        </dl>
      </a>
    </li>
  <?php endforeach; ?>
</ul>
