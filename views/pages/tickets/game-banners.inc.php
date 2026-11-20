<div class="stabel grid grid-cols-2 gap-6 md:grid-cols-4">
  <?php foreach ($games as $banner): ?>
    <a href="tickets.php?spill=<?= escapeHtml(urlencode($banner["alias"])) ?>" class="group block">
      <div class="cover">
        <img src="<?= escapeHtml($banner["bilde"]) ?>" alt="<?= escapeHtml($banner["spillnavn"]) ?>"
             class="aspect-3/4 w-full object-cover">
      </div>
      <p class="mt-3 text-center text-sm font-medium transition-colors group-hover:text-[var(--gul)]"><?= escapeHtml($banner["spillnavn"]) ?></p>
    </a>
  <?php endforeach; ?>
</div>
