<?php
/**
 * HTML-en til new-password.php.
 *
 * Verdiene fra lenken sendes med i action, så POST-en sjekker lenken på
 * nytt.
 *
 * @since 2.0.0
 * @var bool $gyldigLenke
 * @var string $epost
 * @var int $utloper
 * @var string $hmac
 * @var Csrf $csrf
 */
?>
<section class="mx-auto max-w-md py-8">
  <?php require __DIR__ . '/../form-logo.inc.php'; ?>

  <div class="kort p-6 sm:p-8 space-y-6">
    <h1 class="text-xl md:text-2xl font-bold text-white">Nytt passord</h1>

    <?php if (!$gyldigLenke): ?>
      <p class="text-sm dempet">Lenken er ugyldig eller utløpt.</p>
      <a href="password-reset.php" class="tekstknapp block text-sm">Be om en ny lenke</a>
    <?php else: ?>
      <?php require __DIR__ . '/../error-messages.inc.php'; ?>

      <form method="post" action="new-password.php?<?= sikreTekst(http_build_query(['epost' => $epost, 'utloper' => $utloper, 'hmac' => $hmac])) ?>" class="space-y-5">
        <?= $csrf->lagFelt() ?>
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
