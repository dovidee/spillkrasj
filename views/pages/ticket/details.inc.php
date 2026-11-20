<?php
// Dates, assigned staff, the crash and the attachment. The attachment is
// the uploaded file, so the link downloads it through attachment.php.
$attachmentName = "krasjdump.dmp";

if ($ticket["vedlegg"] === "skjermbilde") {
    $attachmentName = "skjermbilde";
}
?>
<section class="kort p-6 grid grid-cols-1 md:grid-cols-2 gap-6 text-sm" aria-label="Om saken">
  <dl class="space-y-2">
    <div class="flex justify-between gap-4">
      <dt class="dempet">Opprettet</dt>
      <dd class="font-mono"><?= escapeHtml(formatDateTime($ticket["opprettet"])) ?></dd>
    </div>
    <div class="flex justify-between gap-4">
      <dt class="dempet">Oppdatert</dt>
      <dd class="font-mono"><?= escapeHtml(formatDateTime($ticket["oppdatert"])) ?></dd>
    </div>
    <div class="flex justify-between gap-4">
      <dt class="dempet">Ansvarlig</dt>
      <dd class="text-right">
        <?php if (empty($assignees)): ?>
          Ingen
        <?php endif; ?>
        <?php foreach ($assignees as $assignee): ?>
          <a href="user.php?bruker_id=<?= $assignee["bruker_id"] ?>" class="tekstknapp"><?= escapeHtml($assignee["brukernavn"]) ?></a>
        <?php endforeach; ?>
      </dd>
    </div>
  </dl>

  <dl class="space-y-2">
    <div class="flex justify-between gap-4">
      <dt class="dempet">Feilkode</dt>
      <dd class="font-mono"><?= escapeHtml($ticket["feilkode"] ?? "Ikke registrert") ?></dd>
    </div>
    <div class="flex justify-between gap-4">
      <dt class="dempet">Modul</dt>
      <dd class="font-mono"><?= escapeHtml($ticket["modulnavn"] ?? "Ikke registrert") ?></dd>
    </div>
    <div class="flex justify-between gap-4">
      <dt class="dempet">Sekunder til krasj</dt>
      <dd class="font-mono"><?= escapeHtml($ticket["sekunder_til_krasj"] ?? "Ikke registrert") ?></dd>
    </div>
    <div class="flex justify-between gap-4">
      <dt class="dempet"><svg class="ikon mr-1 uthevet" aria-hidden="true"><use href="frontend/ikoner.svg#paperclip"></use></svg>Vedlegg</dt>
      <dd>
        <?php if ($ticket["vedlegg_fil"] === null): ?>
          <span class="font-mono dempet">Ingen fil</span>
        <?php else: ?>
          <a href="attachment.php?sak_id=<?= $ticket["sak_id"] ?>" class="tekstknapp font-mono"><?= escapeHtml($attachmentName) ?></a>
        <?php endif; ?>
      </dd>
    </div>
    <div class="flex justify-between gap-4">
      <dt class="dempet">Eksport</dt>
      <dd><a href="export.php?sak_id=<?= $ticket["sak_id"] ?>" class="tekstknapp font-mono">sak-<?= $ticket["sak_id"] ?>.csv</a></dd>
    </div>
  </dl>
</section>
