<div class="kort p-6 space-y-4">
  <div class="flex items-center justify-between">
    <h2 class="text-sm font-bold uppercase tracking-wider dempet">Dine spill</h2>
    <a href="game-selection.php" class="tekstknapp text-xs">Legg til</a>
  </div>

  <?php if (empty($userGames)): ?>
    <p class="innfelt p-4 text-center text-sm text-gray-300">Du har ikke valgt noen spill ennå.</p>
  <?php else: ?>
    <ul class="space-y-2">
      <?php foreach ($userGames as $game): ?>
        <li class="innfelt flex items-center gap-3 p-2 text-sm">
          <img src="<?= escapeHtml($game["bilde"]) ?>" alt="" class="h-10 w-10 shrink-0 rounded-lg object-cover">
          <span class="flex-1"><?= escapeHtml($game["spillnavn"]) ?></span>
          <?php if (count($userGames) > 1): ?>
            <form method="post" action="profile.php?tab=profil">
              <?= csrfField() ?>
              <input type="hidden" name="handling" value="fjernspill">
              <input type="hidden" name="spill_id" value="<?= $game["spill_id"] ?>">
              <button type="submit" class="px-2 text-lg leading-none dempet hover:text-rose-400"
                      title="Fjern <?= escapeHtml($game["spillnavn"]) ?>"
                      aria-label="Fjern <?= escapeHtml($game["spillnavn"]) ?>">&times;</button>
            </form>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
    <?php if (count($userGames) === 1): ?>
      <p class="text-xs dempet">Du må ha minst ett favorittspill.</p>
    <?php endif; ?>
  <?php endif; ?>

  <a href="game-selection.php" class="tekstknapp text-xs">Endre spill</a>
</div>
