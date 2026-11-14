<?php
// $errorClass is an optional extra CSS class.
?>
<?php if (!empty($errors)): ?>
  <ul class="feilboks space-y-1 <?= escapeHtml($errorClass ?? "") ?>" role="alert">
    <?php foreach ($errors as $error): ?>
      <li class="flex gap-2">
        <svg class="ikon mt-0.5" aria-hidden="true"><use href="frontend/ikoner.svg#triangle-exclamation"></use></svg>
        <span><?= escapeHtml($error) ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
