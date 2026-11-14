<div class="kort p-6 space-y-4">
  <h2 class="text-sm font-bold uppercase tracking-wider dempet">Kontoen din</h2>
  <dl class="text-sm">
    <div class="flex items-center justify-between py-2 border-b skillelinje">
      <dt class="text-gray-300">Rolle</dt>
      <dd class="font-bold text-yellow-400"><?= escapeHtml(label($user["rolle"])) ?></dd>
    </div>
    <div class="flex items-center justify-between py-2">
      <dt class="text-gray-300">Medlem siden</dt>
      <dd class="font-mono dempet"><?= escapeHtml(formatDate($user["registreringsdato"])) ?></dd>
    </div>
  </dl>
</div>
