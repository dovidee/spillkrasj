<?php
/**
 * Meldingen nederst på skjermen. Vises når $statusmelding ikke er tom.
 *
 * @since 2.0.0
 * @var array{tittel: string, tekst: string, type: string}|null $statusmelding
 *     Fra lagStatusmelding().
 */
?>
<div id="toast" class="toast" role="status" aria-live="polite"
     data-type="<?= sikreTekst($statusmelding['type'] ?? 'ok') ?>" <?= empty($statusmelding) ? '' : 'data-vis' ?>>
  <div class="toast-ikon"><i class="fa-solid fa-bell" aria-hidden="true"></i></div>
  <div class="min-w-0 flex-1">
    <p id="toast-tittel" class="toast-tittel"><?= sikreTekst($statusmelding['tittel'] ?? '') ?></p>
    <p id="toast-tekst" class="text-sm font-medium lang-tekst"><?= sikreTekst($statusmelding['tekst'] ?? '') ?></p>
  </div>
  <button type="button" id="toast-lukk" class="dempet hover:text-white px-1" aria-label="Lukk varselet">
    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
  </button>
</div>
