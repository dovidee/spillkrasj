<?php
$sidetittel = 'Velg spill | SpillKrasj';
require_once __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/krev-innlogging.php';
require_once __DIR__ . '/includes/funksjoner.php';
require_once __DIR__ . '/includes/spill-lagring.php';

$feil = '';
$valgte = hentSpillIder();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // "Hopp over" lagrer ingenting.
    if (isset($_POST['hoppover'])) {
        header('Location: /ticketsystem/index.php');
        exit;
    }

    $valgte = $_POST['spill'] ?? [];
    if (!is_array($valgte)) {
        $valgte = [];
    }

    if (empty($valgte)) {
        $feil = 'Velg minst ett spill, eller hopp over.';
    } else {
        lagreSpillIder($valgte);
        header('Location: /ticketsystem/profil.php?spill=lagret');
        exit;
    }
}

require __DIR__ . '/includes/header.php';
?>

<div class="mx-auto max-w-3xl">
  <h1 class="mb-2 text-3xl font-bold text-ink">Velg favorittspillene dine</h1>
  <p class="mb-8 text-ink/60">Hold musen over et spill for å velge det. Du kan endre dette senere på profilen.</p>

  <?php if ($feil): ?>
    <p class="mb-6 rounded-lg border border-red-300 bg-red-50 p-3 text-sm text-red-700"><?= escape($feil) ?></p>
  <?php endif; ?>

  <form method="post" action="velgspill.php">
    <div class="grid gap-6 sm:grid-cols-3">
      <?php foreach ($spillKatalog as $id => $spill): ?>
        <label class="group relative block cursor-pointer">
          <input type="checkbox" name="spill[]" value="<?= escape($id) ?>" class="peer sr-only"
                 <?= in_array($id, $valgte, true) ? 'checked' : '' ?>>

          <div class="overflow-hidden rounded-xl border-4 border-ink/10 bg-ink transition peer-checked:border-krasj peer-focus-visible:ring-4 peer-focus-visible:ring-krasj/40">
            <img src="<?= escape($spill['bilde']) ?>" alt="<?= escape($spill['tittel']) ?>"
                 class="aspect-[3/4] w-full object-contain transition duration-200 group-hover:scale-105">
          </div>

          <span class="pointer-events-none absolute inset-0 flex items-center justify-center rounded-xl bg-ink/60 text-sm font-semibold text-white opacity-0 transition group-hover:opacity-100 peer-checked:hidden">
            Velg
          </span>
          <span class="pointer-events-none absolute inset-0 hidden items-center justify-center rounded-xl bg-ink/60 text-sm font-semibold text-white opacity-0 transition peer-checked:flex group-hover:opacity-100">
            Fjern
          </span>
          <span class="pointer-events-none absolute right-3 top-3 hidden h-8 w-8 items-center justify-center rounded-full bg-krasj font-bold text-white peer-checked:flex">
            &check;
          </span>

          <p class="mt-3 text-center text-sm font-medium text-ink"><?= escape($spill['tittel']) ?></p>
        </label>
      <?php endforeach; ?>
    </div>

    <div class="mt-8 flex flex-wrap items-center gap-4">
      <button type="submit" class="rounded-lg bg-krasj px-5 py-3 font-semibold text-white hover:bg-krasj/90 focus:outline-none focus:ring-4 focus:ring-krasj/30">
        Lagre spill
      </button>
      <button type="submit" name="hoppover" value="1" class="rounded-lg px-5 py-3 font-medium text-ink/50 hover:text-ink">
        Hopp over
      </button>
    </div>
  </form>
</div>

<?php
require __DIR__ . '/includes/footer.php';
?>
