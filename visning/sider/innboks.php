<?php
// HTML for innboksen. Logikken ligger i innboks.php.
// Tekst fra brukere får lang-tekst (bryter lange ord inne i boksen) og rullefelt (fast høyde med rulling),
// se frontend/css/app.css. Før gikk en melding som "aaaa..." uten mellomrom rett ut av skjermen.
?>
<div class="space-y-8">
  <div class="border-b skillelinje pb-6">
    <h1 class="text-2xl font-black text-white">Innboks</h1>
    <p class="text-sm dempet mt-1">Meldinger og oppdateringer fra supportteamet.</p>
  </div>

  <?php if ($seHenvendelser): ?>
    <section class="space-y-4">
      <h2 class="flex items-center gap-2 text-sm font-bold uppercase tracking-wider dempet">
        Henvendelser fra Kontakt oss
        <span class="teller"><?= count($henvendelser) ?></span>
      </h2>

      <?php if (empty($henvendelser)): ?>
        <div class="kort p-8 text-center space-y-4">
          <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-yellow-400/10 text-2xl text-yellow-400">
            <i class="fa-solid fa-inbox" aria-hidden="true"></i>
          </div>
          <h3 class="text-lg font-bold text-white">Ingen henvendelser ennå</h3>
          <p class="text-sm dempet max-w-md mx-auto">Når noen sender inn skjemaet på Kontakt oss, finner du meldingen her.</p>
        </div>
      <?php else: ?>
        <ul class="space-y-4">
          <?php foreach ($henvendelser as $henvendelse): ?>
            <li class="kort kort-hover p-6 min-w-0">
              <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-2 pb-3 border-b skillelinje">
                <h3 class="font-bold text-white lang-tekst"><?= escape($henvendelse['emne']) ?></h3>
                <span class="text-xs font-mono dempet shrink-0"><?= escape($henvendelse['opprettet']) ?></span>
              </div>
              <p class="mt-3 text-xs dempet lang-tekst">Fra: <?= escape($henvendelse['fra']) ?></p>
              <p class="mt-2 text-sm text-gray-300 whitespace-pre-line lang-tekst rullefelt"><?= escape($henvendelse['melding']) ?></p>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>
  <?php endif; ?>

  <section class="space-y-4">
    <h2 class="text-sm font-bold uppercase tracking-wider dempet">Meldinger</h2>

    <?php if (empty($innboks)): ?>
      <div class="kort p-8 text-center space-y-4">
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-yellow-400/10 text-2xl text-yellow-400">
          <i class="fa-solid fa-inbox" aria-hidden="true"></i>
        </div>
        <h3 class="text-lg font-bold text-white">Ingen nye meldinger</h3>
        <p class="text-sm dempet max-w-md mx-auto">Når supportteamet svarer på dine krasj-rapporter eller oppdaterer billetter, vil du finne samtalene her.</p>
      </div>
    <?php else: ?>
      <ul class="space-y-4">
        <?php foreach ($innboks as $melding): ?>
          <li class="kort p-6 min-w-0">
            <h3 class="font-bold text-white lang-tekst"><?= escape($melding['emne']) ?></h3>
            <p class="mt-1 text-xs dempet">Fra: <?= escape($melding['fra']) ?></p>
            <p class="mt-3 text-sm text-gray-300 lang-tekst rullefelt"><?= escape($melding['melding']) ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>
</div>
