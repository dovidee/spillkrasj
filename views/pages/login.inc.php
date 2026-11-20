<section class="mx-auto max-w-md py-8">
  <?php require __DIR__ . "/../form-logo.inc.php"; ?>

  <div class="kort p-6 sm:p-8 space-y-6">
    <h1 class="text-3xl md:text-4xl text-white">Logg inn på kontoen din</h1>

    <?php require __DIR__ . "/../form-errors.inc.php"; ?>

    <form method="post" action="login.php" class="space-y-5" data-laster="Logger inn">
      <?= csrfField() ?>
      <?= botField() ?>
      <div>
        <label for="epost" class="etikett">Din e-post</label>
        <input type="email" name="epost" id="epost" maxlength="<?= EPOST_MAX ?>" value="<?= escapeHtml($epost) ?>"
               class="felt" placeholder="navn@spillkrasj.no" required>
      </div>
      <div>
        <label for="passord" class="etikett">Passord</label>
        <input type="password" name="passord" id="passord" maxlength="<?= PASSORD_MAX ?>"
               class="felt" placeholder="••••••••" required>
      </div>
      <div class="flex items-center justify-end">
        <a href="password-reset.php" class="tekstknapp text-sm">Glemt passord?</a>
      </div>
      <button type="submit" class="knapp-hoved w-full">Logg inn</button>
      <p class="text-sm dempet">
        Har du ikke en konto ennå? <a href="registration.php" class="tekstknapp">Registrer deg</a>
      </p>
    </form>
  </div>
</section>
