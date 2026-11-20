<div class="space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 border-b skillelinje pb-6">
    <div class="min-w-0">
      <p class="text-xs dempet"><?= escapeHtml($ticket["spillnavn"]) ?>, <span class="font-mono uthevet">sak #<?= $ticket["sak_id"] ?></span></p>
      <h1 class="text-5xl text-white lang-tekst mt-2"><?= escapeHtml($ticket["kort_beskrivelse"]) ?></h1>
      <div class="mt-3 flex flex-wrap items-center gap-2">
        <span class="merke <?= badgeClass($ticket["prioritet"]) ?>"><?= escapeHtml(label($ticket["prioritet"])) ?> prioritet</span>
        <span class="merke <?= badgeClass($ticket["status"]) ?>"><?= escapeHtml(label($ticket["status"])) ?></span>
        <?php if ($ticket["laast"]): ?>
          <span class="merke merke-fuchsia"><svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#lock"></use></svg> Låst</span>
        <?php endif; ?>
      </div>
    </div>
    <a href="tickets.php?spill=<?= escapeHtml(urlencode($ticket["alias"])) ?>" class="knapp-sekundar knapp-liten shrink-0">
      <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#arrow-left"></use></svg><span><?= escapeHtml($ticket["spillnavn"]) ?></span>
    </a>
  </div>

  <?php require __DIR__ . "/../form-errors.inc.php"; ?>

  <?php require __DIR__ . "/ticket/details.inc.php"; ?>
  <?php require __DIR__ . "/ticket/posts.inc.php"; ?>
  <?php require __DIR__ . "/ticket/reply-form.inc.php"; ?>
</div>
