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
