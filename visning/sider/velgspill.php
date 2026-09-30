<?php
// HTML for valg av favorittspill. Logikken ligger i velgspill.php.
// Hvert spill er en skjult avkrysningsboks (peer) med coveret som klikkflate.
// Spill som ikke er utgitt har en låst boks og data-toast-*: frontend/js/app.js viser da et varsel ved klikk.
?>
<div class="mx-auto max-w-5xl space-y-8">
  <div class="border-b skillelinje pb-6">
    <h1 class="text-3xl font-black text-white">Velg favorittspillene dine</h1>
    <p class="text-sm dempet mt-1">Klikk på et spill for å legge det til eller fjerne det. Du må ha minst ett spill.</p>
  </div>

  <?php
  $feilKlasse = 'max-w-xl';
  require __DIR__ . '/../feilmeldinger.php';
  ?>

  <form method="post" action="velgspill.php" class="space-y-8">
    <?= csrfFelt() ?>
    <div class="grid grid-cols-2 gap-6 md:grid-cols-4">
      <?php foreach ($spillKatalog as $id => $spill): ?>

        <?php if ($spill['utgitt']): ?>
          <label class="group relative block cursor-pointer">
            <input type="checkbox" name="spill[]" value="<?= escape($id) ?>" class="peer sr-only"
                   <?= in_array($id, $valgte, true) ? 'checked' : '' ?>>

            <div class="cover peer-checked:border-orange-600 peer-focus-visible:ring-4 peer-focus-visible:ring-yellow-400/40">
              <img src="<?= escape($spill['bilde']) ?>" alt="<?= escape($spill['tittel']) ?>"
                   class="aspect-3/4 w-full object-cover transition duration-200 group-hover:scale-105">
            </div>

            <span class="pointer-events-none absolute inset-x-0 top-0 flex aspect-3/4 items-center justify-center rounded-xl bg-neutral-950/60 text-sm font-semibold text-white opacity-0 transition group-hover:opacity-100 peer-checked:hidden">
              Velg
            </span>
            <span class="pointer-events-none absolute inset-x-0 top-0 hidden aspect-3/4 items-center justify-center rounded-xl bg-neutral-950/60 text-sm font-semibold text-white opacity-0 transition peer-checked:flex group-hover:opacity-100">
              Fjern
            </span>
            <span class="pointer-events-none absolute right-3 top-3 hidden h-8 w-8 items-center justify-center rounded-full bg-linear-to-r from-yellow-400 to-orange-600 font-bold text-neutral-950 peer-checked:flex">
              <i class="fa-solid fa-check" aria-hidden="true"></i>
            </span>

            <p class="mt-3 text-center text-sm font-medium"><?= escape($spill['tittel']) ?></p>
          </label>

        <?php else: ?>
          <label class="relative block cursor-not-allowed"
                 data-toast-tittel="Ikke utgitt ennå"
                 data-toast-tekst="<?= escape($spill['tittel']) ?> kommer <?= escape($spill['kommer']) ?>. Du kan ikke velge det eller åpne tickets for det før det er ute.">
            <input type="checkbox" value="<?= escape($id) ?>" class="sr-only" disabled>

            <div class="cover cover-ikke-utgitt">
              <img src="<?= escape($spill['bilde']) ?>" alt="<?= escape($spill['tittel']) ?>"
                   class="aspect-3/4 w-full object-cover">
            </div>

            <span class="merke merke-rosa absolute left-3 top-3">Ikke utgitt</span>
            <span class="pointer-events-none absolute inset-x-0 top-0 flex aspect-3/4 flex-col items-center justify-center gap-1 text-sm font-semibold text-white">
              <i class="fa-solid fa-lock text-rose-400" aria-hidden="true"></i>
              Kommer <?= escape($spill['kommer']) ?>
            </span>

            <p class="mt-3 text-center text-sm font-medium dempet"><?= escape($spill['tittel']) ?></p>
          </label>
        <?php endif; ?>

      <?php endforeach; ?>
    </div>

    <div class="flex flex-wrap items-center gap-4">
      <button type="submit" class="knapp-hoved">
        <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i><span>Lagre spill</span>
      </button>
      <?php if ($kanAvbryte): ?>
        <a href="profil.php" class="knapp-sekundar">Avbryt</a>
      <?php endif; ?>
    </div>
  </form>
</div>
