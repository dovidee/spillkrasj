<?php
// $games is every game. $lockedGame is the game on tickets.php, or false
// on the front page, where the user picks the game here.
?>
<div id="ny-ticket-modal" class="modal" hidden role="dialog" aria-modal="true" aria-labelledby="ny-ticket-tittel">
  <div class="modal-innhold kort max-w-lg p-6 space-y-6">
    <div class="flex items-center justify-between border-b skillelinje pb-4">
      <h2 id="ny-ticket-tittel" class="text-lg font-bold text-white flex items-center gap-2">
        <svg class="ikon text-orange-600" aria-hidden="true"><use href="frontend/ikoner.svg#bug"></use></svg>
        <span>Opprett ny krasj-rapport</span>
      </h2>
      <button type="button" class="dempet hover:text-white" data-lukk-modal aria-label="Lukk">
        <svg class="ikon text-lg" aria-hidden="true"><use href="frontend/ikoner.svg#xmark"></use></svg>
      </button>
    </div>

    <form method="post" action="tickets.php<?= $lockedGame ? "?spill=" . escapeHtml(urlencode($lockedGame["alias"])) : "" ?>" class="space-y-4">
      <?= csrfField() ?>
      <input type="hidden" name="handling" value="ny">

      <div>
        <label for="ny-spill" class="etikett">Velg spill</label>
        <?php if ($lockedGame): ?>
          <?php // A disabled field is not sent with the form, so the value is in a hidden field. ?>
          <input type="hidden" name="spill" value="<?= escapeHtml($lockedGame["alias"]) ?>">
          <select id="ny-spill" class="felt opacity-50 cursor-not-allowed" disabled>
            <option><?= escapeHtml($lockedGame["spillnavn"]) ?></option>
          </select>
        <?php else: ?>
          <select id="ny-spill" name="spill" class="felt" required>
            <?php foreach ($games as $game): ?>
              <option value="<?= escapeHtml($game["alias"]) ?>"><?= escapeHtml($game["spillnavn"]) ?></option>
            <?php endforeach; ?>
          </select>
        <?php endif; ?>
      </div>

      <div>
        <label for="ny-kort-beskrivelse" class="etikett">Kort beskrivelse</label>
        <input type="text" id="ny-kort-beskrivelse" name="kort_beskrivelse" class="felt" required maxlength="<?= KORT_BESKRIVELSE_MAX ?>"
               placeholder="f.eks. Krasjer ved lasting av hovedmeny">
      </div>

      <div>
        <label for="ny-tekst" class="etikett">Beskrivelse</label>
        <textarea id="ny-tekst" name="tekst" rows="4" class="felt" required maxlength="<?= TEKST_MAX ?>"
                  placeholder="Beskriv hva som skjedde før krasjet oppstod..."></textarea>
      </div>

      <fieldset class="space-y-2">
        <legend class="etikett">Vedlegg (du må velge ett)</legend>
        <label class="flex items-center gap-3 text-sm cursor-pointer">
          <input type="radio" name="vedlegg" value="krasjrapport" required checked>
          <span>Krasjrapport (CSV)</span>
        </label>
        <label class="flex items-center gap-3 text-sm cursor-pointer">
          <input type="radio" name="vedlegg" value="skjermbilde" required>
          <span>Skjermbilde, kundestøtte fyller inn feilkoden</span>
        </label>
      </fieldset>

      <div>
        <label for="ny-krasjrapport" class="etikett">Rad fra krasjrapporten</label>
        <input type="text" id="ny-krasjrapport" name="krasjrapport" class="felt font-mono" maxlength="200"
               placeholder="runelite,0xC0000005,jvm.dll,42">
        <p class="text-[10px] text-gray-500 mt-1">spill,feilkode,modul,sekunder_til_krasj. Opplasting av filer kommer i sprint 5.</p>
      </div>

      <div class="flex items-center justify-end gap-3 pt-4 border-t skillelinje">
        <button type="button" class="knapp-sekundar knapp-liten" data-lukk-modal>Avbryt</button>
        <button type="submit" class="knapp-hoved knapp-liten">Send inn sak</button>
      </div>
    </form>
  </div>
</div>
