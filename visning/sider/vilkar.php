<?php
// HTML for vilkårene. Logikken ligger i vilkar.php, teksten i includes/data/vilkar-tekster.php.
?>
<div lang="<?= escape($sprak) ?>" class="space-y-10">

  <!-- Toppfelt: tittel, dato og språkvalg -->
  <section class="kort p-8 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
    <div>
      <h1 class="text-4xl font-black text-white"><?= escape($t['tittel']) ?></h1>
      <p class="mt-2 text-sm dempet"><?= escape($t['gjelder']) ?></p>
    </div>

    <!-- data-send-ved-endring: app.js sender skjemaet når språket byttes. Uten JavaScript brukes knappen. -->
    <form method="get" action="vilkar.php" class="flex items-center gap-3">
      <?php if ($vis !== ''): ?>
        <input type="hidden" name="vis" value="<?= escape($vis) ?>">
      <?php endif; ?>
      <label for="sprak" class="text-sm dempet"><?= escape($t['sprakValg']) ?></label>
      <select id="sprak" name="sprak" class="felt w-auto py-2" data-send-ved-endring>
        <option value="no" <?= $sprak === 'no' ? 'selected' : '' ?>>Norsk</option>
        <option value="en" <?= $sprak === 'en' ? 'selected' : '' ?>>English</option>
      </select>
      <noscript>
        <button type="submit" class="knapp-hoved knapp-liten"><?= escape($t['bytt']) ?></button>
      </noscript>
    </form>
  </section>

  <div class="lg:grid lg:grid-cols-[14rem_1fr] lg:gap-12">

    <nav aria-label="<?= escape($t['innhold']) ?>" class="mb-10 lg:mb-0">
      <div class="lg:sticky lg:top-28">
        <h2 class="mb-3 text-sm font-bold uppercase tracking-wider dempet"><?= escape($t['innhold']) ?></h2>
        <ol class="innholdsliste space-y-2 border-l-2 skillelinje text-sm">
          <?php foreach ($t['seksjoner'] as $nr => $seksjon): ?>
            <li>
              <a href="#<?= escape($seksjon['id']) ?>" class="-ml-0.5 block pl-3">
                <?= $nr + 1 ?>. <?= escape($seksjon['tittel']) ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ol>
      </div>
    </nav>

    <article class="max-w-prose">
      <p class="mb-10 text-lg leading-relaxed text-gray-200"><?= escape($t['intro']) ?></p>

      <?php foreach ($t['seksjoner'] as $nr => $seksjon): ?>
        <section id="<?= escape($seksjon['id']) ?>" class="mb-10 scroll-mt-28">
          <h2 class="mb-3 flex items-baseline gap-3 text-xl font-bold text-white">
            <span class="text-orange-600">§ <?= $nr + 1 ?></span>
            <?= escape($seksjon['tittel']) ?>
          </h2>

          <?php foreach ($seksjon['avsnitt'] as $avsnitt): ?>
            <p class="mb-3 leading-relaxed text-gray-300"><?= escape($avsnitt) ?></p>
          <?php endforeach; ?>

          <?php if (isset($seksjon['merknad'])): ?>
            <div class="merknad my-5">
              <div class="flex items-center justify-between border-b skillelinje px-4 py-2 text-xs">
                <span class="font-mono dempet"><?= escape($seksjon['merknad']['kode']) ?></span>
                <span class="h-2.5 w-2.5 rounded-full bg-orange-600" aria-hidden="true"></span>
              </div>
              <div class="px-4 py-4">
                <p class="mb-1 font-semibold text-white"><?= escape($seksjon['merknad']['tittel']) ?></p>
                <p class="text-sm leading-relaxed text-gray-300"><?= escape($seksjon['merknad']['tekst']) ?></p>
              </div>
            </div>
          <?php endif; ?>

          <?php if (!empty($seksjon['punkter'])): ?>
            <ul class="mt-3 list-disc space-y-2 pl-5 text-gray-300 marker:text-orange-600">
              <?php foreach ($seksjon['punkter'] as $punkt): ?>
                <li class="leading-relaxed"><?= escape($punkt) ?></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </section>
      <?php endforeach; ?>
    </article>
  </div>
</div>
