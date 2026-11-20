<?php
// $canReply and $canReopen are set in ticket.php. A post cannot be
// edited after it is sent.
$ticketUrl = "ticket.php?sak_id=" . $ticket["sak_id"];
?>
<?php if ($canReply): ?>
  <form method="post" action="<?= escapeHtml($ticketUrl) ?>" class="kort p-6 space-y-4" data-laster="Sender svaret">
    <?= csrfField() ?>
    <input type="hidden" name="handling" value="svar">
    <div>
      <label for="tekst" class="etikett">Skriv et svar</label>
      <textarea id="tekst" name="tekst" rows="4" class="felt" required maxlength="<?= TEKST_MAX ?>"
                placeholder="Svaret kan ikke endres etter at det er sendt."></textarea>
    </div>
    <div class="flex justify-end">
      <button type="submit" class="knapp-hoved">
        <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#paper-plane"></use></svg><span>Send svar</span>
      </button>
    </div>
  </form>
<?php elseif ($canReopen): ?>
  <form method="post" action="<?= escapeHtml($ticketUrl) ?>" class="kort p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <?= csrfField() ?>
    <input type="hidden" name="handling" value="gjenapne">
    <p class="text-sm dempet">Saken er lukket. Hjalp ikke løsningen, kan du åpne den igjen.</p>
    <button type="submit" class="knapp-hoved knapp-liten shrink-0">Gjenåpne saken</button>
  </form>
<?php else: ?>
  <p class="kort p-6 text-sm dempet">
    <svg class="ikon mr-1" aria-hidden="true"><use href="frontend/ikoner.svg#lock"></use></svg>
    Saken er låst av kundestøtten, så du kan ikke svare.
  </p>
<?php endif; ?>
