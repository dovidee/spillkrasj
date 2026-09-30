<?php
// Vinduet "Opprett ny krasj-rapport". Tas med av footer.php for innloggede brukere,
// åpnes av knapper med data-apne-modal="ny-ticket-modal" og av heroen (frontend/js/app.js).
// Skjemaet sendes til tickets.php, som sjekker alt på nytt og lagrer.
// Spill som ikke er utgitt (GTA 6) vises, men kan ikke velges.
?>
<div id="ny-ticket-modal" class="modal" hidden role="dialog" aria-modal="true" aria-labelledby="ny-ticket-tittel">
  <div class="modal-innhold kort max-w-lg p-6 space-y-6">
    <div class="flex items-center justify-between border-b skillelinje pb-4">
      <h2 id="ny-ticket-tittel" class="text-lg font-bold text-white flex items-center gap-2">
        <i class="fa-solid fa-bug text-orange-600" aria-hidden="true"></i>
        <span>Opprett ny krasj-rapport</span>
      </h2>
      <button type="button" class="dempet hover:text-white" data-lukk-modal aria-label="Lukk">
        <i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i>
      </button>
    </div>

    <form method="post" action="tickets.php" class="space-y-4">
      <?= csrfFelt() ?>
      <input type="hidden" name="handling" value="ny">

      <div>
        <label for="ny-spill" class="etikett">Velg spill</label>
        <select id="ny-spill" name="spill" class="felt" required>
          <?php foreach ($spillKatalog as $id => $spill): ?>
            <?php if ($spill['utgitt']): ?>
              <option value="<?= escape($id) ?>"><?= escape($spill['tittel']) ?></option>
            <?php else: ?>
              <option value="<?= escape($id) ?>" disabled
                      data-grunn="<?= escape($spill['tittel']) ?> er ikke utgitt ennå (kommer <?= escape($spill['kommer']) ?>), så det kan ikke få tickets.">
                <?= escape($spill['tittel']) ?> (ikke utgitt)
              </option>
            <?php endif; ?>
          <?php endforeach; ?>
        </select>
      </div>

      <div>
        <label for="ny-tittel" class="etikett">Tittel på feilen</label>
        <input type="text" id="ny-tittel" name="tittel" class="felt" required maxlength="<?= TITTEL_MAKS ?>"
               placeholder="f.eks. Krasjer ved lasting av hovedmeny">
      </div>

      <div>
        <label for="ny-beskrivelse" class="etikett">Beskrivelse</label>
        <textarea id="ny-beskrivelse" name="beskrivelse" rows="4" class="felt" required maxlength="<?= MELDING_MAKS ?>"
                  placeholder="Beskriv hva som skjedde før krasjet oppstod..."></textarea>
      </div>

      <!-- Opplasting av .dmp og skjermbilder er ikke koblet på ennå, boksen viser bare hvor den kommer. -->
      <div>
        <p class="etikett">Last opp dump-filer / logger (.dmp, .log, .png)</p>
        <div class="dropsone">
          <i class="fa-solid fa-cloud-arrow-up text-2xl text-yellow-400 mb-2" aria-hidden="true"></i>
          <p class="text-xs font-medium text-gray-300">Opplasting kommer i en senere sprint</p>
          <p class="text-[10px] text-gray-500 mt-1">Støtter .dmp, .txt, .png, .jpg (maks 50MB)</p>
        </div>
      </div>

      <div class="flex items-center justify-end gap-3 pt-4 border-t skillelinje">
        <button type="button" class="knapp-sekundar knapp-liten" data-lukk-modal>Avbryt</button>
        <button type="submit" class="knapp-hoved knapp-liten">Send inn ticket</button>
      </div>
    </form>
  </div>
</div>
