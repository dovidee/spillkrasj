<section class="space-y-4">
  <div class="flex items-center justify-between">
    <h2 class="seksjonstittel"><span>Dine spill</span></h2>
    <a href="game-selection.php" class="tekstknapp text-xs">Endre</a>
  </div>
  <?php if (empty($userGames)): ?>
    <a href="game-selection.php" class="kort kort-hover block p-6 text-sm dempet">Du har ikke valgt noen spill ennå. Velg spill.</a>
  <?php else: ?>
    <ul class="stabel space-y-3">
      <?php foreach ($userGames as $game): ?>
        <li>
          <a href="tickets.php?spill=<?= escapeHtml(urlencode($game["alias"])) ?>" class="kort kort-hover group flex items-center gap-3 p-3">
            <img src="<?= escapeHtml($game["bilde"]) ?>" alt="" class="h-12 w-12 shrink-0 rounded-sm object-cover">
            <span class="flex-1 text-sm font-bold"><?= escapeHtml($game["spillnavn"]) ?></span>
            <svg class="ikon rotate-180 dempet transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true"><use href="frontend/ikoner.svg#arrow-left"></use></svg>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</section>
