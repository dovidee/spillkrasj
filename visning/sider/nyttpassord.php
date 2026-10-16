<section class="mx-auto max-w-md py-8">
  <?php require __DIR__ . '/../skjema-logo.php'; ?>

  <div class="kort p-6 sm:p-8 space-y-6">
    <h1 class="text-xl md:text-2xl font-bold text-white">Nytt passord</h1>

    <?php if (!$gyldigLenke): ?>
      <p class="text-sm dempet">Lenken er ugyldig eller utløpt.</p>
      <a href="tilbakestillpassord.php" class="tekstknapp block text-sm">Be om en ny lenke</a>
    <?php else: ?>
      <?php require __DIR__ . '/../feilmeldinger.php'; ?>

      <form method="post" action="nyttpassord.php?<?= escape(http_build_query(['epost' => $epost, 'utloper' => $utloper, 'hmac' => $hmac])) ?>" class="space-y-5">
        <?= csrfFelt() ?>
        <div>
          <label for="passord" class="etikett">Nytt passord</label>
          <input type="password" name="passord" id="passord" minlength="<?= PASSORD_MIN ?>" maxlength="<?= PASSORD_MAKS ?>"
                 class="felt" placeholder="••••••••" required>
        </div>
        <div>
          <label for="bekreftpassord" class="etikett">Bekreft passord</label>
          <input type="password" name="bekreftpassord" id="bekreftpassord" minlength="<?= PASSORD_MIN ?>" maxlength="<?= PASSORD_MAKS ?>"
                 class="felt" placeholder="••••••••" required>
        </div>
        <button type="submit" class="knapp-hoved w-full">Lagre nytt passord</button>
      </form>
    <?php endif; ?>
  </div>
</section>
