<section class="kort p-6 flex flex-col justify-between gap-6">
  <div>
    <h2 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
      <svg class="ikon text-orange-600" aria-hidden="true"><use href="frontend/ikoner.svg#gamepad"></use></svg>
      <span>Dine spill</span>
    </h2>
    <?php if (empty($userGames)): ?>
      <p class="text-sm dempet">Du har ikke valgt noen spill ennå.</p>
    <?php else: ?>
      <ul class="space-y-3">
        <?php foreach ($userGames as $game): ?>
          <li>
            <a href="tickets.php?spill=<?= escapeHtml(urlencode($game["alias"])) ?>" class="innfelt kort-hover flex items-center gap-3 p-3">
              <img src="<?= escapeHtml($game["bilde"]) ?>" alt="" class="h-10 w-10 shrink-0 rounded-lg object-cover">
              <span class="flex-1 text-sm font-medium"><?= escapeHtml($game["spillnavn"]) ?></span>
              <span class="merke merke-gronn">Aktiv</span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
  <a href="game-selection.php" class="knapp-sekundar w-full text-yellow-400">Endre spill-tilknytning</a>
</section>
