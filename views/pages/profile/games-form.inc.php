<div class="kort p-6 space-y-4">
  <div class="flex items-center justify-between">
    <h2 class="seksjonstittel">Dine spill</h2>
    <a href="game-selection.php" class="knapp-sekundar knapp-liten">
      <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#plus"></use></svg><span>Legg til</span>
    </a>
  </div>

  <?php if (empty($userGames)): ?>
    <a href="game-selection.php" class="innfelt block p-4 text-center text-sm dempet hover:text-white">Du har ikke valgt noen spill ennå.</a>
  <?php else: ?>
    <ul class="stabel space-y-2">
      <?php foreach ($userGames as $game): ?>
        <li class="innfelt flex items-center gap-3 p-2 text-sm">
          <img src="<?= escapeHtml($game["bilde"]) ?>" alt="" class="h-10 w-10 shrink-0 rounded-sm object-cover">
          <span class="flex-1"><?= escapeHtml($game["spillnavn"]) ?></span>
          <?php if (count($userGames) > 1): ?>
            <form method="post" action="profile.php?tab=profil">
              <?= csrfField() ?>
              <input type="hidden" name="handling" value="fjernspill">
              <input type="hidden" name="spill_id" value="<?= $game["spill_id"] ?>">
              <button type="submit" class="ikonknapp"
                      title="Fjern <?= escapeHtml($game["spillnavn"]) ?>"
                      aria-label="Fjern <?= escapeHtml($game["spillnavn"]) ?>">
                <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#xmark"></use></svg>
              </button>
            </form>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
    <?php if (count($userGames) === 1): ?>
      <p class="text-xs dempet">Du må ha minst ett favorittspill.</p>
    <?php endif; ?>
  <?php endif; ?>
</div>
