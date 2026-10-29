<div class="space-y-8">
  <div class="border-b skillelinje pb-6">
    <h1 class="text-2xl font-black text-white">Innboks</h1>
    <p class="text-sm dempet mt-1">Meldinger og oppdateringer fra kundestøtten.</p>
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
            <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#inbox"></use></svg>
          </div>
          <h3 class="text-lg font-bold text-white">Ingen henvendelser ennå</h3>
          <p class="text-sm dempet max-w-md mx-auto">Når noen sender inn skjemaet på Kontakt oss, finner du meldingen her.</p>
        </div>
      <?php else: ?>
        <ul class="space-y-4">
          <?php foreach ($henvendelser as $henvendelse): ?>
            <li class="kort kort-hover p-6 min-w-0">
              <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-2 pb-3 border-b skillelinje">
                <h3 class="font-bold text-white lang-tekst"><?= sikreTekst($henvendelse['emne']) ?></h3>
                <span class="text-xs font-mono dempet shrink-0"><?= sikreTekst($henvendelse['opprettet']) ?></span>
              </div>
              <p class="mt-3 text-xs dempet lang-tekst">Fra: <?= sikreTekst($henvendelse['fra']) ?></p>
              <p class="mt-2 text-sm text-gray-300 whitespace-pre-line lang-tekst rullefelt"><?= sikreTekst($henvendelse['melding']) ?></p>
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
          <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#inbox"></use></svg>
        </div>
        <h3 class="text-lg font-bold text-white">Ingen nye meldinger</h3>
        <p class="text-sm dempet max-w-md mx-auto">Når kundestøtten svarer på dine krasj-rapporter eller oppdaterer saker, vil du finne samtalene her.</p>
      </div>
    <?php else: ?>
      <ul class="space-y-4">
        <?php foreach ($innboks as $melding): ?>
          <li class="kort p-6 min-w-0">
            <div class="flex items-start justify-between gap-4">
              <h3 class="font-bold text-white lang-tekst"><?= sikreTekst($melding['emne']) ?></h3>
              <form method="post" action="inbox.php" class="shrink-0">
                <?= lagCsrfFelt() ?>
                <input type="hidden" name="handling" value="skjul">
                <input type="hidden" name="melding" value="<?= sikreTekst($melding['id']) ?>">
                <button type="submit" class="tekstknapp text-xs" aria-label="Skjul meldingen <?= sikreTekst($melding['emne']) ?>">
                  <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#xmark"></use></svg> Skjul
                </button>
              </form>
            </div>
            <p class="mt-1 text-xs dempet">
              Fra: <?= sikreTekst($melding['fra']) ?>,
              <time datetime="<?= sikreTekst($melding['opprettet']) ?>"><?= sikreTekst(formaterDato($melding['opprettet'])) ?></time>
            </p>
            <p class="mt-3 text-sm text-gray-300 lang-tekst rullefelt"><?= sikreTekst($melding['melding']) ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>
</div>
