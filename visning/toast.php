<?php
?>
<div id="toast" class="toast" role="status" aria-live="polite"
     data-type="<?= escape(isset($toast['type']) ? $toast['type'] : 'ok') ?>" <?= empty($toast) ? '' : 'data-vis' ?>>
  <div class="toast-ikon"><i class="fa-solid fa-bell" aria-hidden="true"></i></div>
  <div class="min-w-0 flex-1">
    <p id="toast-tittel" class="toast-tittel"><?= escape(isset($toast['tittel']) ? $toast['tittel'] : '') ?></p>
    <p id="toast-tekst" class="text-sm font-medium lang-tekst"><?= escape(isset($toast['tekst']) ? $toast['tekst'] : '') ?></p>
  </div>
  <button type="button" id="toast-lukk" class="dempet hover:text-white px-1" aria-label="Lukk varselet">
    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
  </button>
</div>
