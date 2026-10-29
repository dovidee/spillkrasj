<?php
// $feilKlasse er en valgfri ekstra CSS-klasse.
?>
<?php if (!empty($feil)): ?>
  <ul class="feilboks space-y-1 <?= sikreTekst($feilKlasse ?? '') ?>" role="alert">
    <?php foreach ($feil as $feilmelding): ?>
      <li class="flex gap-2">
        <svg class="ikon mt-0.5" aria-hidden="true"><use href="frontend/ikoner.svg#triangle-exclamation"></use></svg>
        <span><?= sikreTekst($feilmelding) ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
