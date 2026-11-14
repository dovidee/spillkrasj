<div class="mx-auto max-w-5xl space-y-8">
  <div class="border-b skillelinje pb-6">
    <h1 class="text-5xl text-white">Velg favorittspillene dine</h1>
    <p class="text-sm dempet mt-1">Klikk på et spill for å legge det til eller fjerne det. Du må ha minst ett spill.</p>
  </div>

  <?php
  $errorClass = "max-w-xl";
  require __DIR__ . "/../form-errors.inc.php";
  ?>

  <form method="post" action="game-selection.php" class="space-y-8">
    <?= csrfField() ?>
    <div class="grid grid-cols-2 gap-6 md:grid-cols-4">
      <?php foreach ($games as $game): ?>
        <label class="group relative block cursor-pointer">
          <input type="checkbox" name="spill[]" value="<?= escapeHtml($game["alias"]) ?>" class="peer sr-only"
                 <?= in_array($game["spill_id"], $selectedIds, true) ? "checked" : "" ?>>

          <div class="cover peer-checked:border-orange-600 peer-focus-visible:ring-4 peer-focus-visible:ring-yellow-400/40">
            <img src="<?= escapeHtml($game["bilde"]) ?>" alt="<?= escapeHtml($game["spillnavn"]) ?>"
                 class="aspect-3/4 w-full object-cover transition duration-200 group-hover:scale-105">
          </div>

          <span class="pointer-events-none absolute inset-x-0 top-0 flex aspect-3/4 items-center justify-center rounded-xl bg-neutral-950/60 text-sm font-semibold text-white opacity-0 transition group-hover:opacity-100 peer-checked:hidden">
            Velg
          </span>
          <span class="pointer-events-none absolute inset-x-0 top-0 hidden aspect-3/4 items-center justify-center rounded-xl bg-neutral-950/60 text-sm font-semibold text-white opacity-0 transition peer-checked:flex group-hover:opacity-100">
            Fjern
          </span>
          <span class="pointer-events-none absolute right-3 top-3 hidden h-8 w-8 items-center justify-center rounded-full bg-linear-to-r from-yellow-400 to-orange-600 font-bold text-neutral-950 peer-checked:flex">
            <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#check"></use></svg>
          </span>

          <p class="mt-3 text-center text-sm font-medium"><?= escapeHtml($game["spillnavn"]) ?></p>
        </label>
      <?php endforeach; ?>
    </div>

    <div class="flex flex-wrap items-center gap-4">
      <button type="submit" class="knapp-hoved">
        <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#floppy-disk"></use></svg><span>Lagre spill</span>
      </button>
      <?php if ($canCancel): ?>
        <a href="profile.php" class="knapp-sekundar">Avbryt</a>
      <?php endif; ?>
    </div>
  </form>
</div>
