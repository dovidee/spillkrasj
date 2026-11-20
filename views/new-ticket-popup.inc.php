<?php
// $games is every game. $lockedGame is the game on tickets.php, or false
// on the front page, where the user picks the game here.
?>
<div id="ny-ticket-modal" class="modal" hidden role="dialog" aria-modal="true" aria-labelledby="ny-ticket-tittel">
  <div class="modal-innhold kort max-w-lg p-6 space-y-6">
    <div class="flex items-center justify-between border-b skillelinje pb-4">
      <h2 id="ny-ticket-tittel" class="text-lg font-bold text-white flex items-center gap-2">
        <svg class="ikon text-[var(--oransje)]" aria-hidden="true"><use href="frontend/ikoner.svg#bug"></use></svg>
        <span>Opprett ny krasj-rapport</span>
      </h2>
      <button type="button" class="ikonknapp" data-lukk-modal aria-label="Lukk">
        <svg class="ikon text-lg" aria-hidden="true"><use href="frontend/ikoner.svg#xmark"></use></svg>
      </button>
    </div>

    <form method="post" action="tickets.php<?= $lockedGame ? "?spill=" . escapeHtml(urlencode($lockedGame["alias"])) : "" ?>" enctype="multipart/form-data" class="space-y-4" data-laster="Sender krasjrapporten">
      <?= csrfField() ?>
      <input type="hidden" name="handling" value="ny">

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

      <div>
        <span class="etikett">Vedlegg</span>
        <label for="ny-vedlegg" class="opplasting">
          <svg class="ikon text-3xl text-[var(--oransje)]" aria-hidden="true"><use href="frontend/ikoner.svg#cloud-arrow-up"></use></svg>
          <span class="font-bold text-white">Krasjdump eller skjermbilde</span>
          <span class="text-xs dempet">.dmp, .png, .jpg eller .jpeg, maks 2 MB. Krasjdumpen sier selv hvilket spill det gjelder. Med skjermbilde velger du spillet, og kundestøtte fyller inn feilkoden.</span>
          <span class="font-mono text-xs uthevet" data-filnavn></span>
          <input type="file" id="ny-vedlegg" name="vedlegg_fil" class="sr-only" required
                 accept=".dmp,.png,.jpg,.jpeg">
        </label>
      </div>

      <?php if ($lockedGame): ?>
        <input type="hidden" name="spill" value="<?= escapeHtml($lockedGame["alias"]) ?>">
      <?php else: ?>
        <div data-bare-skjermbilde hidden>
          <label for="ny-spill" class="etikett">Hvilket spill er skjermbildet fra?</label>
          <?php // A disabled field is not sent with the form, so the value is in a hidden field. ?>
          <input type="hidden" name="spill" value="" data-laast-spill disabled>
          <select id="ny-spill" name="spill" class="felt" data-spillvelger>
            <?php foreach ($games as $game): ?>
              <option value="<?= escapeHtml($game["alias"]) ?>"><?= escapeHtml($game["spillnavn"]) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      <?php endif; ?>

      <div class="flex items-center justify-end gap-3 pt-4 border-t skillelinje">
        <button type="button" class="knapp-sekundar knapp-liten" data-lukk-modal>Avbryt</button>
        <button type="submit" class="knapp-hoved knapp-liten">Send inn sak</button>
      </div>
    </form>
  </div>
</div>
