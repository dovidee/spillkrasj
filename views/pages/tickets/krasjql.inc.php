<?php
// The KrasjQL search box, only loaded for staff. The three examples fit
// the game on the page. The third one uses the first ticket in the list.
$examples = [
    "GAME " . $game["alias"] . " EXCEPTION C5",
    "GAME " . $game["alias"] . " STATUS åpen",
];

if (!empty($tickets)) {
    $examples[] = "GAME " . $game["alias"] . " TICKET "
        . $tickets[0]["sak_id"] . " STATUS+";
}
?>
<form method="post" action="tickets.php?spill=<?= escapeHtml(urlencode($game["alias"])) ?>" class="kort p-4 space-y-3">
  <?= csrfField() ?>
  <input type="hidden" name="handling" value="krasjql">

  <div class="flex flex-col sm:flex-row gap-3">
    <label for="q" class="sr-only">KrasjQL</label>
    <input type="text" id="q" name="q" maxlength="200" value="<?= escapeHtml($query) ?>" class="felt font-mono flex-1"
           placeholder="GAME <?= escapeHtml($game["alias"]) ?> TICKET 1 STATUS+">
    <?php // The first submit button in the form is the one Enter uses. ?>
    <button type="submit" class="knapp-hoved knapp-liten">Kjør</button>
    <a href="tickets.php?spill=<?= escapeHtml(urlencode($game["alias"])) ?>" class="knapp-sekundar knapp-liten">Nullstill</a>
  </div>

  <div class="flex flex-wrap items-center gap-2 text-xs">
    <span class="dempet">Prøv:</span>
    <?php foreach ($examples as $example): ?>
      <button type="submit" name="example" value="<?= escapeHtml($example) ?>" class="innfelt px-3 py-1 font-mono text-gray-300 hover:text-white"><?= escapeHtml($example) ?></button>
    <?php endforeach; ?>
  </div>

  <p class="text-[10px] text-gray-500">
    GAME velger spill, EXCEPTION og STATUS filtrerer. Med TICKET endres den ene saken, STATUS+ og STATUS- flytter den ett steg.
  </p>
</form>
