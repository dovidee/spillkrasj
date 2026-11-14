<?php
// Dates, assigned staff, the crash and the attachment. The attachment is
// a demo until file upload comes in sprint 5, so the link opens a text
// file in a new tab.
$attachmentName = "krasjrapport.csv";

if ($ticket["vedlegg"] === "skjermbilde") {
    $attachmentName = "skjermbilde.png";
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
      <dt class="dempet"><svg class="ikon mr-1 text-yellow-400" aria-hidden="true"><use href="frontend/ikoner.svg#paperclip"></use></svg>Vedlegg</dt>
      <dd><a href="frontend/attachment-demo.txt" target="_blank" rel="noopener" class="tekstknapp font-mono"><?= escapeHtml($attachmentName) ?></a></dd>
    </div>
  </dl>
</section>
