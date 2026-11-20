<?php
// One list for everything, newest first. Each message is closed until it
// is clicked, with <details>, so no JavaScript is needed.
?>
<div class="space-y-8">
  <div class="border-b skillelinje pb-6">
    <h1 class="text-5xl text-white flex items-center gap-3">
      <span>Innboks</span>
      <span class="teller"><?= count($messages) ?></span>
    </h1>
    <p class="text-sm dempet mt-2">
      <?php if (isStaff()): ?>
        Endringer i sakene du jobber med, og henvendelser fra Kontakt oss.
      <?php else: ?>
        Endringer i sakene dine og beskjeder fra systemet.
      <?php endif; ?>
    </p>
  </div>

  <?php if (empty($messages)): ?>
    <div class="kort p-8 text-center space-y-4">
      <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-sm bg-yellow-400/10 text-2xl uthevet">
        <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#inbox"></use></svg>
      </div>
      <h2 class="text-lg font-bold text-white">Ingen meldinger</h2>
      <p class="text-sm dempet max-w-md mx-auto">Når noe skjer i en sak du er med på, finner du det her.</p>
    </div>
  <?php else: ?>
    <ul class="kort divide-y divide-white/10">
      <?php foreach ($messages as $message): ?>
        <li>
          <details class="group">
            <summary class="flex min-h-12 items-center gap-4 px-4 py-3 cursor-pointer transition-colors hover:bg-white/5 group-open:bg-white/5 list-none">
              <?php if ($message["type"] === "henvendelse"): ?>
                <span class="merke merke-oransje shrink-0">Kontakt oss</span>
                <span class="hidden sm:block w-48 shrink-0 truncate text-sm font-semibold text-white"><?= escapeHtml($message["epost"]) ?></span>
              <?php else: ?>
                <span class="merke merke-gul shrink-0">Varsel</span>
                <span class="hidden sm:block w-48 shrink-0 truncate text-sm font-semibold text-white">SpillKrasj</span>
              <?php endif; ?>
              <span class="min-w-0 flex-1 truncate text-sm">
                <span class="font-semibold text-white"><?= escapeHtml($message["emne"]) ?></span>
                <span class="dempet group-open:hidden"> - <?= escapeHtml($message["melding"]) ?></span>
              </span>
              <time datetime="<?= escapeHtml($message["opprettet"]) ?>" class="shrink-0 text-xs font-mono dempet"><?= escapeHtml(formatDateTime($message["opprettet"])) ?></time>
            </summary>

            <div class="px-4 pb-4 pt-1 space-y-4">
              <?php if ($message["type"] === "henvendelse"): ?>
                <p class="text-xs dempet lang-tekst">Fra: <?= escapeHtml($message["epost"]) ?></p>
              <?php endif; ?>
              <p class="text-sm text-gray-300 whitespace-pre-line lang-tekst rullefelt"><?= escapeHtml($message["melding"]) ?></p>

              <div class="flex items-center justify-between gap-4">
                <?php if ($message["sak_id"] !== null): ?>
                  <a href="ticket.php?sak_id=<?= $message["sak_id"] ?>" class="knapp-hoved knapp-liten">
                    <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#ticket"></use></svg><span>Åpne sak #<?= $message["sak_id"] ?></span>
                  </a>
                <?php else: ?>
                  <span></span>
                <?php endif; ?>

                <form method="post" action="inbox.php">
                  <?= csrfField() ?>
                  <input type="hidden" name="handling" value="slett">
                  <input type="hidden" name="innboks_id" value="<?= $message["innboks_id"] ?>">
                  <button type="submit" class="tekstknapp text-xs" aria-label="Slett meldingen <?= escapeHtml($message["emne"]) ?>">
                    <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#xmark"></use></svg> Slett
                  </button>
                </form>
              </div>
            </div>
          </details>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div>
