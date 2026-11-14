<?php
// The thread, with the author on the left. $index 0 is the description
// of the ticket, where staff find the form for changing the ticket.
?>
<ol class="space-y-4">
  <?php foreach ($posts as $index => $post): ?>
    <li id="innlegg-<?= $post["innlegg_id"] ?>" class="kort p-6 flex flex-col sm:flex-row gap-6 scroll-mt-24">
      <div class="sm:w-48 shrink-0 space-y-3">
        <a href="user.php?bruker_id=<?= $post["bruker_id"] ?>" class="flex sm:flex-col items-center sm:items-start gap-3 group">
          <?php if ($post["rolle"] === "bot"): ?>
            <img src="frontend/mascot.svg" alt="" width="48" height="48" class="h-12 w-12">
          <?php else: ?>
            <span class="flex h-12 w-12 items-center justify-center rounded-full bg-linear-to-tr from-yellow-400 to-orange-600 text-sm font-black text-neutral-950">
              <?= escapeHtml(initials($post["brukernavn"])) ?>
            </span>
          <?php endif; ?>
          <span>
            <span class="block text-sm font-bold text-white group-hover:underline"><?= escapeHtml($post["brukernavn"]) ?></span>
            <span class="block text-xs dempet"><?= escapeHtml(label($post["rolle"])) ?></span>
          </span>
        </a>

        <?php if ($index === 0 && isStaff()) require __DIR__ . "/staff-form.inc.php"; ?>
      </div>

      <div class="min-w-0 flex-1 space-y-3">
        <div class="flex items-center justify-between gap-4 text-xs dempet">
          <time datetime="<?= escapeHtml($post["opprettet"]) ?>" class="font-mono"><?= escapeHtml(formatDateTime($post["opprettet"])) ?></time>

          <?php // Only admin deletes, and never the description of the ticket. ?>
          <?php if ($index > 0 && hasRole(["admin"])): ?>
            <form method="post" action="ticket.php?sak_id=<?= $ticket["sak_id"] ?>">
              <?= csrfField() ?>
              <input type="hidden" name="handling" value="slettinnlegg">
              <input type="hidden" name="innlegg_id" value="<?= $post["innlegg_id"] ?>">
              <button type="submit" class="tekstknapp text-xs">
                <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#xmark"></use></svg> Slett
              </button>
            </form>
          <?php endif; ?>
        </div>
        <p class="text-sm text-gray-300 leading-relaxed whitespace-pre-line lang-tekst"><?= escapeHtml($post["tekst"]) ?></p>
      </div>
    </li>
  <?php endforeach; ?>
</ol>
