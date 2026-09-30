<?php
// Viser $feil (liste) som rød boks, ellers $melding som grønn boks.
// Siden kan sette $meldingKlasse for ekstra klasser, f.eks. marg under boksen.
$meldingKlasse = $meldingKlasse ?? '';
?>
<?php if (!empty($feil)): ?>
  <ul class="<?= escape($meldingKlasse) ?> space-y-1 rounded-lg border border-red-300 bg-red-50 p-3 text-sm text-red-700">
    <?php foreach ($feil as $f): ?>
      <li><?= escape($f) ?></li>
    <?php endforeach; ?>
  </ul>
<?php elseif (!empty($melding)): ?>
  <p class="<?= escape($meldingKlasse) ?> rounded-lg border border-green-300 bg-green-50 p-3 text-sm text-green-700">
    <?= escape($melding) ?>
  </p>
<?php endif; ?>
