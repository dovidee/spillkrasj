<div id="loggut-modal" class="modal" hidden role="dialog" aria-modal="true" aria-labelledby="loggut-tittel">
  <div class="modal-innhold kort max-w-lg p-6 space-y-6">
    <div class="flex items-center justify-between border-b skillelinje pb-4">
      <h2 id="loggut-tittel" class="text-lg font-bold text-white flex items-center gap-2">
        <i class="fa-solid fa-right-from-bracket text-orange-600" aria-hidden="true"></i>
        <span>Er du sikker på at du vil logge ut?</span>
      </h2>
      <button type="button" class="dempet hover:text-white" data-lukk-modal aria-label="Lukk">
        <i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i>
      </button>
    </div>

    <form method="post" action="logout.php">
      <?= $csrf->lagFelt() ?>

      <div class="flex items-center justify-end gap-3">
        <button type="button" class="knapp-sekundar knapp-liten" data-lukk-modal>Avbryt</button>
        <button type="submit" class="knapp-hoved knapp-liten">Logg ut</button>
      </div>
    </form>
  </div>
</div>
