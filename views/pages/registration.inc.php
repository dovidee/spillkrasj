<section class="mx-auto max-w-md py-8">
  <?php require __DIR__ . "/../form-logo.inc.php"; ?>

  <div class="kort p-6 sm:p-8 space-y-6">
    <h1 class="text-3xl md:text-4xl text-white">Opprett en konto</h1>

    <?php require __DIR__ . "/../form-errors.inc.php"; ?>

    <form method="post" action="registration.php" class="space-y-5" data-laster="Oppretter kontoen">
      <?= csrfField() ?>
      <?= botField() ?>
      <div>
        <label for="brukernavn" class="etikett">Brukernavn</label>
        <input type="text" name="brukernavn" id="brukernavn" minlength="3" maxlength="30" value="<?= escapeHtml($brukernavn) ?>"
               class="felt" placeholder="spiller_1" required>
      </div>
      <div>
        <label for="epost" class="etikett">Din e-post</label>
        <input type="email" name="epost" id="epost" maxlength="<?= EPOST_MAX ?>" value="<?= escapeHtml($epost) ?>"
               class="felt" placeholder="navn@spillkrasj.no" required>
      </div>
      <div>
        <label for="passord" class="etikett">Passord</label>
        <input type="password" name="passord" id="passord" minlength="<?= PASSORD_MIN ?>" maxlength="<?= PASSORD_MAX ?>"
               class="felt" placeholder="••••••••" required>
      </div>
      <div>
        <label for="bekreftpassord" class="etikett">Bekreft passord</label>
        <input type="password" name="bekreftpassord" id="bekreftpassord" minlength="<?= PASSORD_MIN ?>" maxlength="<?= PASSORD_MAX ?>"
               class="felt" placeholder="••••••••" required>
      </div>
      <label class="flex items-start gap-3 text-sm dempet cursor-pointer">
        <input id="vilkar" name="vilkar" type="checkbox" class="avkryssing mt-0.5" required>
        <span>Jeg godtar <a href="terms.php" class="tekstknapp">Vilkårene og betingelsene</a></span>
      </label>
      <button type="submit" class="knapp-hoved w-full">Opprett en konto</button>
      <p class="text-sm dempet">
        Har allerede en konto? <a href="login.php" class="tekstknapp">Logg inn her</a>
      </p>
    </form>
  </div>
</section>
