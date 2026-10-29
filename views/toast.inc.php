<?php
// $statusmelding kommer fra lagStatusmelding().
?>
<div id="toast" class="toast" role="status" aria-live="polite"
     data-type="<?= sikreTekst($statusmelding['type'] ?? 'ok') ?>" <?= empty($statusmelding) ? '' : 'data-vis' ?>>
  <div class="toast-ikon"><svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#bell"></use></svg></div>
  <div class="min-w-0 flex-1">
    <p id="toast-tittel" class="toast-tittel"><?= sikreTekst($statusmelding['tittel'] ?? '') ?></p>
    <p id="toast-tekst" class="text-sm font-medium lang-tekst"><?= sikreTekst($statusmelding['tekst'] ?? '') ?></p>
  </div>
  <button type="button" id="toast-lukk" class="dempet hover:text-white px-1" aria-label="Lukk varselet">
    <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#xmark"></use></svg>
  </button>
</div>
