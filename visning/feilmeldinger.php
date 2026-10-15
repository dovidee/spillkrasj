<?php
?>
<?php if (!empty($feil)): ?>
  <ul class="feilboks space-y-1 <?= escape(isset($feilKlasse) ? $feilKlasse : '') ?>" role="alert">
    <?php foreach ($feil as $f): ?>
      <li class="flex gap-2">
        <i class="fa-solid fa-triangle-exclamation mt-0.5" aria-hidden="true"></i>
        <span><?= escape($f) ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
