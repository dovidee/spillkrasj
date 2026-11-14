<?php
// $statusMessage comes from statusMessage().
?>
<div id="toast" class="toast" role="status" aria-live="polite"
     data-type="<?= escapeHtml($statusMessage["type"] ?? "ok") ?>" <?= empty($statusMessage) ? "" : "data-vis" ?>>
  <div class="toast-ikon"><svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#bell"></use></svg></div>
  <div class="min-w-0 flex-1">
    <p id="toast-tittel" class="toast-tittel"><?= escapeHtml($statusMessage["title"] ?? "") ?></p>
    <p id="toast-tekst" class="text-sm font-medium lang-tekst"><?= escapeHtml($statusMessage["text"] ?? "") ?></p>
  </div>
  <button type="button" id="toast-lukk" class="dempet hover:text-white px-1" aria-label="Lukk varselet">
    <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#xmark"></use></svg>
  </button>
</div>
