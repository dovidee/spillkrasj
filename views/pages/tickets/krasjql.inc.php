<?php
// The KrasjQL search box, only loaded for staff. The three examples fit
// the game on the page. The third one uses the first ticket in the list.
$examples = [
    "SPILL " . $game["alias"] . " UNN C5",
    "SPILL " . $game["alias"] . " STS åpen",
];

if (!empty($tickets)) {
    $examples[] = "SPILL " . $game["alias"] . " TKT "
        . $tickets[0]["sak_id"];
}
?>
<form method="post" action="tickets.php?spill=<?= escapeHtml(urlencode($game["alias"])) ?>" class="kort p-4 space-y-3">
  <?= csrfField() ?>
  <input type="hidden" name="handling" value="krasjql">

  <h2 class="seksjonstittel">KrasjQL</h2>

  <div class="flex flex-col sm:flex-row gap-3">
    <label for="q" class="sr-only">KrasjQL</label>
    <span class="ledetekst">
      <input type="text" id="q" name="q" maxlength="200" value="<?= escapeHtml($query) ?>" class="felt font-mono"
             placeholder="SPILL <?= escapeHtml($game["alias"]) ?> UNN C5" autocomplete="off" spellcheck="false">
    </span>
    <?php // The first submit button in the form is the one Enter uses. ?>
    <button type="submit" class="knapp-hoved">Kjør</button>
    <?php if ($query !== ""): ?>
      <a href="tickets.php?spill=<?= escapeHtml(urlencode($game["alias"])) ?>" class="knapp-sekundar">
        <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#xmark"></use></svg><span>Nullstill</span>
      </a>
    <?php endif; ?>
  </div>

  <div class="flex flex-wrap items-center gap-2 text-xs">
    <span class="dempet">Prøv:</span>
    <?php foreach ($examples as $example): ?>
      <button type="submit" name="example" value="<?= escapeHtml($example) ?>" class="brikke"><?= escapeHtml($example) ?></button>
    <?php endforeach; ?>
  </div>

  <p class="text-xs dempet">
    SPILL velger spill, UNN og STS filtrerer, TKT åpner en sak.
  </p>
</form>
