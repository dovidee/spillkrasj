<?php if ($avatarUser["profilbilde"] !== null): ?>
  <img src="avatar.php?bruker_id=<?= $avatarUser["bruker_id"] ?>" alt="" class="<?= escapeHtml($avatarClass) ?> rounded-full object-cover">
<?php else: ?>
  <span class="flex <?= escapeHtml($avatarClass) ?> items-center justify-center rounded-full bg-[var(--gul)] font-[family-name:var(--skrift-tittel)] text-[var(--side)]">
    <?= escapeHtml(initials($avatarUser["brukernavn"])) ?>
  </span>
<?php endif; ?>
