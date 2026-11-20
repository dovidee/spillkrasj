<section class="flex flex-col gap-6 border-b skillelinje pb-8 md:flex-row md:items-end md:justify-between">
  <div class="max-w-2xl space-y-3">
    <h1 class="text-5xl sm:text-6xl text-white">
      Velkommen tilbake, <span class="uthevet"><?= escapeHtml($user["brukernavn"]) ?></span>
    </h1>
    <p class="dempet text-sm sm:text-base leading-relaxed">
      Har spillene dine frosset eller krasjet under oppstart? Send inn krasjrapporten
      eller et skjermbilde direkte til kundestøtten vår for lynrask analyse.
    </p>
  </div>
  <div class="flex flex-wrap gap-3 md:shrink-0">
    <button type="button" class="knapp-hoved" data-apne-modal="ny-ticket-modal">
      <svg class="ikon text-lg" aria-hidden="true"><use href="frontend/ikoner.svg#circle-plus"></use></svg>
      <span>Rapporter krasj</span>
    </button>
    <a href="tickets.php" class="knapp-sekundar">
      <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#list"></use></svg>
      <?php if (isStaff()): ?>
        <span>Aktive saker (<?= $openTicketCount ?>)</span>
      <?php else: ?>
        <span>Se spillene</span>
      <?php endif; ?>
    </a>
  </div>
</section>
