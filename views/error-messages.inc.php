<?php
/**
 * Feilboksen over skjemaer. Vises bare når det finnes feil.
 *
 * @since 2.0.0
 * @var string[] $feil
 * @var string $feilKlasse Valgfri ekstra CSS-klasse.
 */
?>
<?php if (!empty($feil)): ?>
  <ul class="feilboks space-y-1 <?= sikreTekst($feilKlasse ?? '') ?>" role="alert">
    <?php foreach ($feil as $feilmelding): ?>
      <li class="flex gap-2">
        <i class="fa-solid fa-triangle-exclamation mt-0.5" aria-hidden="true"></i>
        <span><?= sikreTekst($feilmelding) ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
