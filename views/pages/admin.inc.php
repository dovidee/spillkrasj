<div class="space-y-8">
  <div class="border-b skillelinje pb-6">
    <h1 class="text-5xl text-white">Admin</h1>
    <p class="text-sm dempet mt-1">Send nyhetsbrev, ta sikkerhetskopi og se loggen.</p>
  </div>

  <?php
  $errorClass = "max-w-xl";
  require __DIR__ . "/../form-errors.inc.php";
  ?>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <section class="lg:col-span-2 kort p-6 space-y-4" aria-labelledby="nyhetsbrev-tittel">
      <h2 id="nyhetsbrev-tittel" class="seksjonstittel">Nyhetsbrev</h2>
      <p class="text-sm dempet">Abonnenter: <?= $subscriberCount ?></p>
      <iframe class="w-full h-96 border skillelinje bg-white" sandbox="" title="Forhåndsvisning av nyhetsbrevet"
              srcdoc="<?= escapeHtml(newsletterHtml("frontend/spillkrasj-logo-email.png")) ?>"></iframe>
      <form method="post" action="admin.php" data-laster="Sender nyhetsbrevet">
        <?= csrfField() ?>
        <input type="hidden" name="handling" value="nyhetsbrev">
        <button type="submit" class="knapp-hoved knapp-liten w-full" <?= $subscriberCount === 0 ? "disabled" : "" ?>>Send nyhetsbrev</button>
      </form>
    </section>

    <aside class="space-y-6">
      <?php require __DIR__ . "/admin/backup-form.inc.php"; ?>
    </aside>
  </div>

  <section class="kort p-6 space-y-4" aria-labelledby="logg-tittel">
    <h2 id="logg-tittel" class="seksjonstittel">Logg</h2>
    <?php if (empty($events)): ?>
      <p class="text-sm dempet">Loggen er tom.</p>
    <?php else: ?>
      <ol class="space-y-1 text-xs font-mono">
        <?php foreach ($events as $event): ?>
          <li><?= escapeHtml($event) ?></li>
        <?php endforeach; ?>
      </ol>
    <?php endif; ?>
  </section>
</div>
