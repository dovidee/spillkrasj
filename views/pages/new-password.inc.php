<?php
// The values from the link are sent along in action, so the POST checks
// the link again.
?>
<section class="mx-auto max-w-md py-8">
  <?php require __DIR__ . "/../form-logo.inc.php"; ?>

  <div class="kort p-6 sm:p-8 space-y-6">
    <h1 class="text-3xl md:text-4xl text-white">Nytt passord</h1>

    <?php if (!$isValidLink): ?>
      <p class="text-sm dempet">Lenken er ugyldig eller utløpt.</p>
      <a href="password-reset.php" class="tekstknapp block text-sm">Be om en ny lenke</a>
    <?php else: ?>
      <?php require __DIR__ . "/../form-errors.inc.php"; ?>

      <form method="post" action="new-password.php?<?= escapeHtml(http_build_query(["epost" => $epost, "expires" => $expires, "hmac" => $hmac])) ?>" class="space-y-5">
        <?= csrfField() ?>
        <?= botField() ?>
        <div>
          <label for="passord" class="etikett">Nytt passord</label>
          <input type="password" name="passord" id="passord" minlength="<?= PASSORD_MIN ?>" maxlength="<?= PASSORD_MAX ?>"
                 class="felt" placeholder="••••••••" required>
        </div>
        <div>
          <label for="bekreftpassord" class="etikett">Bekreft passord</label>
          <input type="password" name="bekreftpassord" id="bekreftpassord" minlength="<?= PASSORD_MIN ?>" maxlength="<?= PASSORD_MAX ?>"
                 class="felt" placeholder="••••••••" required>
        </div>
        <button type="submit" class="knapp-hoved w-full">Lagre nytt passord</button>
      </form>
    <?php endif; ?>
  </div>
</section>
