<div class="space-y-8">

  <section class="kort relative overflow-hidden p-8 sm:p-12">
    <div class="pointer-events-none absolute -right-10 -bottom-10 h-64 w-64 rounded-full bg-orange-600/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -left-10 -top-10 h-64 w-64 rounded-full bg-yellow-400/10 blur-3xl"></div>

    <div class="relative z-10 max-w-2xl space-y-4">
      <p class="merke merke-oransje inline-flex items-center gap-2 rounded-full px-3 py-1">
        <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#triangle-exclamation"></use></svg>
        <span>KRASJ-RAPPORT PORTAL</span>
      </p>
      <h1 class="text-3xl sm:text-5xl font-black tracking-tight text-white">
        Velkommen tilbake, <span class="gradient-tekst"><?= sikreTekst($bruker->brukernavn) ?></span>!
      </h1>
      <p class="dempet text-sm sm:text-base leading-relaxed">
        Har spillene dine frosset eller krasjet under oppstart? Send inn dumpfiler (.dmp), systemlogger
        eller skjermbilder direkte til kundestøtten vår for lynrask analyse.
      </p>
      <div class="pt-4 flex flex-wrap gap-4">
        <button type="button" class="knapp-hoved" data-apne-modal="ny-ticket-modal">
          <svg class="ikon text-lg" aria-hidden="true"><use href="frontend/ikoner.svg#circle-plus"></use></svg>
          <span>Opprett ny sak</span>
        </button>
        <a href="tickets.php" class="knapp-sekundar">
          <svg class="ikon text-yellow-400" aria-hidden="true"><use href="frontend/ikoner.svg#list"></use></svg>
          <span>Se aktive saker (<?= $antallSaker ?>)</span>
        </a>
      </div>
    </div>
  </section>

  <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" aria-label="Oversikt">
    <div class="kort kort-hover p-6">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider dempet">Aktive saker</p>
          <p class="text-3xl font-black text-white mt-1"><?= $antallSaker ?></p>
        </div>
        <span class="ikonboks merke-gul"><svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#ticket"></use></svg></span>
      </div>
      <p class="mt-4 text-xs text-yellow-400">
        <svg class="ikon mr-1" aria-hidden="true"><use href="frontend/ikoner.svg#arrow-up"></use></svg><?= $antallUleste ?> trenger oppmerksomhet
      </p>
    </div>

    <div class="kort kort-hover p-6">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider dempet">Kontorolle</p>
          <p class="text-2xl font-black gradient-tekst mt-1"><?= sikreTekst(ucfirst($bruker->rolle)) ?></p>
        </div>
        <span class="ikonboks merke-oransje"><svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#shield-halved"></use></svg></span>
      </div>
      <p class="mt-4 text-xs dempet">Medlem siden <?= sikreTekst(formaterDato($bruker->opprettet)) ?></p>
    </div>

    <div class="kort kort-hover p-6">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider dempet">Registrerte spill</p>
          <p class="text-3xl font-black text-white mt-1"><?= count($spill) ?></p>
        </div>
        <span class="ikonboks merke-gronn"><svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#gamepad"></use></svg></span>
      </div>
      <p class="mt-4 text-xs text-green-400 lang-tekst">
        <?php if (empty($spill)): ?>
          <a href="game-selection.php" class="hover:underline">Ingen valgt ennå, velg spill</a>
        <?php else: ?>
          <svg class="ikon mr-1" aria-hidden="true"><use href="frontend/ikoner.svg#check"></use></svg><?= sikreTekst($spillNavn) ?>
        <?php endif; ?>
      </p>
    </div>

    <div class="kort kort-hover p-6">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider dempet">Brukere</p>
          <p class="text-3xl font-black text-white mt-1"><?= $antallBrukere ?></p>
        </div>
        <span class="ikonboks merke-gul"><svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#users"></use></svg></span>
      </div>
      <p class="mt-4 text-xs dempet">Registrerte kontoer på SpillKrasj</p>
    </div>
  </section>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    <section class="kort lg:col-span-2 p-6 space-y-6">
      <div class="flex items-center justify-between border-b skillelinje pb-4">
        <h2 class="text-lg font-bold text-white flex items-center gap-2">
          <svg class="ikon text-yellow-400" aria-hidden="true"><use href="frontend/ikoner.svg#bolt"></use></svg>
          <span>Siste krasj-rapporter</span>
        </h2>
        <a href="tickets.php" class="tekstknapp text-xs">Se alle</a>
      </div>

      <?php if (empty($sisteSaker)): ?>
        <p class="text-sm dempet">Ingen saker ennå.</p>
      <?php else: ?>
        <ul class="space-y-4">
          <?php foreach ($sisteSaker as $sak): ?>
            <li>
              <a href="tickets.php?spill=<?= sikreTekst(urlencode($sak['spill'])) ?>#ticket-<?= sikreTekst($sak['id']) ?>" class="innfelt kort-hover block p-4">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                  <span class="text-sm font-bold text-white lang-tekst"><?= sikreTekst($sak['tittel']) ?></span>
                  <span class="text-xs font-mono dempet"><?= sikreTekst(substr($sak['opprettet'], 0, 16)) ?></span>
                </div>
                <p class="text-xs dempet line-clamp-1"><?= sikreTekst($sak['beskrivelse']) ?></p>
                <div class="mt-3 flex flex-wrap items-center gap-2">
                  <span class="merke <?= hentMerkeKlasse($sak['status']) ?>">#<?= sikreTekst($sak['id']) ?> <?= sikreTekst($sak['status']) ?></span>
                  <span class="merke <?= hentMerkeKlasse($sak['alvorlighetsgrad']) ?>"><?= sikreTekst($sak['alvorlighetsgrad']) ?> hastegrad</span>
                </div>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>

    <section class="kort p-6 flex flex-col justify-between gap-6">
      <div>
        <h2 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
          <svg class="ikon text-orange-600" aria-hidden="true"><use href="frontend/ikoner.svg#gamepad"></use></svg>
          <span>Dine spill</span>
        </h2>
        <?php if (empty($spill)): ?>
          <p class="text-sm dempet">Du har ikke valgt noen spill ennå.</p>
        <?php else: ?>
          <ul class="space-y-3">
            <?php foreach ($spill as $favoritt): ?>
              <li class="innfelt flex items-center gap-3 p-3">
                <img src="<?= sikreTekst($favoritt['bilde']) ?>" alt="" class="h-10 w-10 shrink-0 rounded-lg object-cover">
                <span class="flex-1 text-sm font-medium"><?= sikreTekst($favoritt['tittel']) ?></span>
                <span class="merke merke-gronn">Aktiv</span>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
      <a href="game-selection.php" class="knapp-sekundar w-full text-yellow-400">Endre spill-tilknytning</a>
    </section>
  </div>
</div>
