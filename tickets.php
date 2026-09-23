<?php 
$sidetittel = 'Tickets | SpillKrasj';
require_once __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/krev-innlogging.php';
require __DIR__ . '/includes/header.php'; 
require_once __DIR__ . '/includes/funksjoner.php';
require __DIR__ . '/includes/tickets-data.php';

// Fargekoder for hvor alvorlig en ticket er.
$alvorlighetsfarger = [
    'Høy'    => 'bg-red-100 text-red-700',
    'Middels' => 'bg-amber-100 text-amber-700',
    'Lav'    => 'bg-green-100 text-green-700',
];
?>

<div class="mx-auto max-w-3xl space-y-10">

  <section>
    <h2 class="mb-4 flex items-center gap-2 text-sm font-semibold text-ink/60">
      Tickets
      <span class="rounded-full bg-krasj/10 px-2 py-0.5 text-xs font-bold text-krasj"><?= count($tickets) ?></span>
    </h2>

    <?php if (empty($tickets)): ?>
      <p class="rounded-lg border border-ink/10 bg-white p-4 text-sm text-ink/50">Ingen tickets er registrert ennå.</p>
    <?php else: ?>
      <ul class="space-y-3">
        <?php foreach ($tickets as $ticket): ?>
          <li class="rounded-lg border border-ink/10 bg-white p-4">
            <div class="mb-2 flex flex-wrap items-baseline justify-between gap-2">
              <h3 class="font-semibold text-ink"><?= escape($ticket["tittel"]) ?></h3>
              <span class="text-xs text-ink/50"><?= escape($ticket["opprettet"]) ?></span>
            </div>

            <div class="mb-3 flex flex-wrap items-center gap-2 text-xs">
              <span class="text-ink/50">#<?= escape($ticket["id"]) ?></span>
              <span class="rounded-full bg-ink/5 px-2 py-0.5 text-ink/60"><?= escape($ticket["status"]) ?></span>
              <span class="rounded-full px-2 py-0.5 font-medium <?= escape($alvorlighetsfarger[$ticket["alvorlighetsgrad"]] ?? 'bg-ink/5 text-ink/60') ?>">
                <?= escape($ticket["alvorlighetsgrad"]) ?>
              </span>
              <?php if ($ticket["ulest"]): ?>
                <span class="rounded-full bg-krasj/10 px-2 py-0.5 font-medium text-krasj">Ulest</span>
              <?php endif; ?>
            </div>

            <p class="text-sm text-ink"><?= escape($ticket["beskrivelse"]) ?></p>

            <?php $vedlegg = array_merge($ticket["vedleggDMP"], $ticket["vedleggBILDE"]); ?>
            <?php if (!empty($vedlegg)): ?>
              <div class="mt-3 flex flex-wrap gap-2 border-t border-ink/10 pt-3">
                <?php foreach ($vedlegg as $fil): ?>
                  <span class="rounded bg-ink/5 px-2 py-1 text-xs text-ink/60"><?= escape($fil) ?></span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
