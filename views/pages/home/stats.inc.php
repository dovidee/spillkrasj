<?php
// Aktive saker and Brukere are numbers about everyone, so only staff see
// those two cards.
?>
<section class="grid grid-cols-1 sm:grid-cols-2 <?= isStaff() ? "lg:grid-cols-4" : "" ?> gap-6" aria-label="Oversikt">
  <?php if (isStaff()): ?>
    <div class="kort kort-hover p-6">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider dempet">Aktive saker</p>
          <p class="text-3xl font-black text-white mt-1"><?= $openTicketCount ?></p>
        </div>
        <span class="ikonboks merke-gul"><svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#ticket"></use></svg></span>
      </div>
      <p class="mt-4 text-xs text-yellow-400">Saker som ikke er lukket</p>
    </div>
  <?php endif; ?>

  <div class="kort kort-hover p-6">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-xs font-semibold uppercase tracking-wider dempet">Kontorolle</p>
        <p class="text-2xl font-black gradient-tekst mt-1"><?= escapeHtml(label($user["rolle"])) ?></p>
      </div>
      <span class="ikonboks merke-oransje"><svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#shield-halved"></use></svg></span>
    </div>
    <p class="mt-4 text-xs dempet">Medlem siden <?= escapeHtml(formatDate($user["registreringsdato"])) ?></p>
  </div>

  <div class="kort kort-hover p-6">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-xs font-semibold uppercase tracking-wider dempet">Registrerte spill</p>
        <p class="text-3xl font-black text-white mt-1"><?= count($userGames) ?></p>
      </div>
      <span class="ikonboks merke-gronn"><svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#gamepad"></use></svg></span>
    </div>
    <p class="mt-4 text-xs text-green-400 lang-tekst">
      <?php if (empty($userGames)): ?>
        <a href="game-selection.php" class="hover:underline">Ingen valgt ennå, velg spill</a>
      <?php else: ?>
        <?php // ["Rainbow Six Siege", ...] becomes "Rainbow Six Siege, RuneLite". ?>
        <svg class="ikon mr-1" aria-hidden="true"><use href="frontend/ikoner.svg#check"></use></svg><?= escapeHtml(implode(", ", array_column($userGames, "spillnavn"))) ?>
      <?php endif; ?>
    </p>
  </div>

  <?php if (isStaff()): ?>
    <div class="kort kort-hover p-6">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider dempet">Brukere</p>
          <p class="text-3xl font-black text-white mt-1"><?= $userCount ?></p>
        </div>
        <span class="ikonboks merke-gul"><svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#users"></use></svg></span>
      </div>
      <p class="mt-4 text-xs dempet">Registrerte kontoer på SpillKrasj</p>
    </div>
  <?php endif; ?>
</section>
