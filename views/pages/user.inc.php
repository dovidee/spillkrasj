<?php
// The public profile. E-mail, name and phone number are never shown here.
?>
<div class="mx-auto max-w-3xl space-y-8">
  <section class="kort p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
    <div class="flex items-center gap-4">
      <span class="flex h-16 w-16 items-center justify-center rounded-full bg-linear-to-tr from-yellow-400 to-orange-600 text-xl font-black text-neutral-950">
        <?= escapeHtml(initials($profile["brukernavn"])) ?>
      </span>
      <div>
        <h1 class="text-4xl text-white"><?= escapeHtml($profile["brukernavn"]) ?></h1>
        <p class="text-sm dempet">
          <?= escapeHtml(label($profile["rolle"])) ?>, medlem siden <?= escapeHtml(formatDate($profile["registreringsdato"])) ?>
        </p>
        <?php if (!$profile["aktiv"]): ?>
          <span class="merke merke-rosa mt-2 inline-block">Sperret</span>
        <?php endif; ?>
      </div>
    </div>

    <?php if ($canBan): ?>
      <form method="post" action="user.php?bruker_id=<?= $profile["bruker_id"] ?>">
        <?= csrfField() ?>
        <input type="hidden" name="handling" value="sperr">
        <button type="submit" class="knapp-sekundar knapp-liten">
          <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#user-shield"></use></svg>
          <span><?= $profile["aktiv"] ? "Sperr brukeren" : "Opphev sperringen" ?></span>
        </button>
      </form>
    <?php endif; ?>
  </section>

  <section class="space-y-4">
    <h2 class="text-sm font-bold uppercase tracking-wider dempet">Siste innlegg</h2>

    <?php if (empty($posts)): ?>
      <p class="kort p-6 text-sm dempet">Ingen innlegg å vise.</p>
    <?php else: ?>
      <ul class="space-y-4">
        <?php foreach ($posts as $post): ?>
          <li>
            <a href="ticket.php?sak_id=<?= $post["sak_id"] ?>#innlegg-<?= $post["innlegg_id"] ?>" class="kort kort-hover block p-6">
              <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-2 pb-3 border-b skillelinje">
                <h3 class="font-bold text-white lang-tekst">#<?= $post["sak_id"] ?> <?= escapeHtml($post["kort_beskrivelse"]) ?></h3>
                <span class="text-xs font-mono dempet shrink-0"><?= escapeHtml(formatDateTime($post["opprettet"])) ?></span>
              </div>
              <p class="mt-3 text-sm text-gray-300 line-clamp-2 lang-tekst"><?= escapeHtml($post["tekst"]) ?></p>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>
</div>
