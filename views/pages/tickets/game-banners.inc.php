<div class="grid grid-cols-2 gap-6 md:grid-cols-4">
  <?php foreach ($spillKatalog->spill as $spillId => $spill): ?>
    <a href="tickets.php?spill=<?= sikreTekst(urlencode($spillId)) ?>" class="group block">
      <div class="cover">
        <img src="<?= sikreTekst($spill['bilde']) ?>" alt="<?= sikreTekst($spill['tittel']) ?>"
             class="aspect-3/4 w-full object-cover transition duration-200 group-hover:scale-105">
      </div>
      <p class="mt-3 text-center text-sm font-medium"><?= sikreTekst($spill['tittel']) ?></p>
    </a>
  <?php endforeach; ?>
</div>
