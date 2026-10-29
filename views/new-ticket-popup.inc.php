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

    <form method="post" action="tickets.php" class="space-y-4">
      <?= lagCsrfFelt() ?>
      <input type="hidden" name="handling" value="ny">

      <div>
        <label for="ny-spill" class="etikett">Velg spill</label>
        <select id="ny-spill" name="spill" class="felt" required>
          <?php foreach ($spillKatalog->spill as $spillId => $spill): ?>
            <option value="<?= sikreTekst($spillId) ?>"><?= sikreTekst($spill['tittel']) ?></option>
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

      <div>
        <p class="etikett">Last opp dump-filer / logger (.dmp, .log, .png)</p>
        <div class="dropsone">
          <svg class="ikon text-2xl text-yellow-400 mb-2" aria-hidden="true"><use href="frontend/ikoner.svg#cloud-arrow-up"></use></svg>
          <p class="text-xs font-medium text-gray-300">Opplasting kommer i en senere sprint</p>
          <p class="text-[10px] text-gray-500 mt-1">Støtter .dmp, .txt, .png, .jpg (maks 50MB)</p>
        </div>
      </div>

      <div class="flex items-center justify-end gap-3 pt-4 border-t skillelinje">
        <button type="button" class="knapp-sekundar knapp-liten" data-lukk-modal>Avbryt</button>
        <button type="submit" class="knapp-hoved knapp-liten">Send inn sak</button>
      </div>
    </form>
  </div>
</div>
