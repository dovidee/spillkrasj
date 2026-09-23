<?php 
$sidetittel = 'Innboks | SpillKrasj';
require_once __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/krev-innlogging.php';
require_once __DIR__ . '/includes/henvendelser.php';
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/funksjoner.php'; 
require __DIR__ . '/includes/innboks-data.php'; 

$seHenvendelser = kanSeHenvendelser($bruker);
$henvendelser = $seHenvendelser ? hentHenvendelser() : [];
?>

<div class="mx-auto max-w-3xl space-y-10">

  <?php if ($seHenvendelser): ?>
  <section>
    <h2 class="mb-4 flex items-center gap-2 text-sm font-semibold text-ink/60">
      Henvendelser fra Kontakt oss
      <span class="rounded-full bg-krasj/10 px-2 py-0.5 text-xs font-bold text-krasj"><?= count($henvendelser) ?></span>
    </h2>

    <?php if (empty($henvendelser)): ?>
      <p class="rounded-lg border border-ink/10 bg-white p-4 text-sm text-ink/50">Ingen henvendelser har kommet inn ennå.</p>
    <?php else: ?>
      <ul class="space-y-3">
        <?php foreach ($henvendelser as $henvendelse): ?>
          <li class="rounded-lg border border-ink/10 bg-white p-4">
            <div class="mb-2 flex flex-wrap items-baseline justify-between gap-2">
              <h3 class="font-semibold text-ink"><?= escape($henvendelse['emne']) ?></h3>
              <span class="text-xs text-ink/50"><?= escape($henvendelse['opprettet']) ?></span>
            </div>
            <p class="mb-2 text-xs text-ink/50">Fra: <?= escape($henvendelse['fra']) ?></p>
            <p class="whitespace-pre-line text-sm text-ink"><?= escape($henvendelse['melding']) ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>
  <?php endif; ?>

  <section>
    <h2 class="mb-4 text-sm font-semibold text-ink/60">Meldinger</h2>
    <ul class="space-y-3">
      <?php foreach ($innboks as $varslinger): ?>
        <li class="rounded-lg border border-ink/10 bg-white p-4">
          <h3 class="mb-2 font-semibold text-ink"><?= escape($varslinger["emne"]) ?></h3>
          <p class="mb-2 text-xs text-ink/50">Fra: <?= escape($varslinger["fra"]) ?></p>
          <p class="text-sm text-ink"><?= escape($varslinger["melding"]) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>

</div>

<?php 
require __DIR__ . '/includes/footer.php'; 
?>
