<?php
// Under the profile picture on the first post, for T1, T2 and admin.
// Closed by default. Eskalert is greyed out until a T2 is assigned.
$ticketUrl = "ticket.php?sak_id=" . $ticket["sak_id"];
?>
<details class="innfelt p-3 text-xs">
  <summary class="cursor-pointer font-semibold uthevet">Endre sak</summary>

  <form method="post" action="<?= escapeHtml($ticketUrl) ?>" class="mt-3 space-y-3" data-laster="Lagrer saken">
    <?= csrfField() ?>
    <input type="hidden" name="handling" value="oppdater">

    <div>
      <label for="status" class="etikett">Status</label>
      <select id="status" name="status" class="felt">
        <?php foreach (STATUSES as $status): ?>
          <option value="<?= escapeHtml($status) ?>" <?= $status === $ticket["status"] ? "selected" : "" ?> <?= $status === "eskalert" && !$canEscalate && $ticket["status"] !== "eskalert" ? "disabled" : "" ?>><?= escapeHtml(label($status)) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label for="prioritet" class="etikett">Prioritet</label>
      <select id="prioritet" name="prioritet" class="felt">
        <?php foreach (PRIORITIES as $prioritet): ?>
          <option value="<?= escapeHtml($prioritet) ?>" <?= $prioritet === $ticket["prioritet"] ? "selected" : "" ?>><?= escapeHtml(label($prioritet)) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label for="feilkode" class="etikett">Feilkode eller alias</label>
      <input type="text" id="feilkode" name="feilkode" class="felt font-mono" maxlength="10"
             value="<?= escapeHtml($ticket["feilkode"] ?? "") ?>" placeholder="0xC0000005">
    </div>
    <div>
      <label for="modulnavn" class="etikett">Modul</label>
      <input type="text" id="modulnavn" name="modulnavn" class="felt font-mono" maxlength="100"
             value="<?= escapeHtml($ticket["modulnavn"] ?? "") ?>" placeholder="jvm.dll">
    </div>
    <div>
      <label for="sekunder_til_krasj" class="etikett">Sekunder til krasj</label>
      <input type="text" id="sekunder_til_krasj" name="sekunder_til_krasj" class="felt font-mono" maxlength="6"
             value="<?= escapeHtml($ticket["sekunder_til_krasj"] ?? "") ?>" placeholder="42">
    </div>
    <button type="submit" class="knapp-hoved knapp-liten w-full">Lagre</button>
  </form>

  <div class="mt-4 pt-3 border-t skillelinje space-y-2">
    <p class="etikett">Ansvarlige</p>
    <?php foreach ($assignees as $assignee): ?>
      <form method="post" action="<?= escapeHtml($ticketUrl) ?>" class="flex items-center justify-between gap-2">
        <?= csrfField() ?>
        <input type="hidden" name="handling" value="fjernansvarlig">
        <input type="hidden" name="bruker_id" value="<?= $assignee["bruker_id"] ?>">
        <span><?= escapeHtml($assignee["brukernavn"]) ?></span>
        <button type="submit" class="ikonknapp"
                aria-label="Fjern <?= escapeHtml($assignee["brukernavn"]) ?>">
          <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#xmark"></use></svg>
        </button>
      </form>
    <?php endforeach; ?>

    <form method="post" action="<?= escapeHtml($ticketUrl) ?>" class="space-y-2">
      <?= csrfField() ?>
      <input type="hidden" name="handling" value="tildel">
      <label for="bruker_id" class="sr-only">Legg til ansvarlig</label>
      <select id="bruker_id" name="bruker_id" class="felt">
        <?php foreach ($staffUsers as $staffUser): ?>
          <option value="<?= $staffUser["bruker_id"] ?>"><?= escapeHtml($staffUser["brukernavn"]) ?> (<?= escapeHtml(label($staffUser["rolle"])) ?>)</option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="knapp-sekundar knapp-liten w-full">Legg til ansvarlig</button>
    </form>
  </div>

  <form method="post" action="<?= escapeHtml($ticketUrl) ?>" class="mt-4 pt-3 border-t skillelinje">
    <?= csrfField() ?>
    <input type="hidden" name="handling" value="laas">
    <button type="submit" class="knapp-sekundar knapp-liten w-full">
      <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#lock"></use></svg>
      <span><?= $ticket["laast"] ? "Lås opp saken" : "Lås saken" ?></span>
    </button>
  </form>
</details>
