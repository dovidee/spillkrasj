<?php
// HTML for tilbakestill passord. Logikken ligger i tilbakestillpassord.php.
?>
<section class="mx-auto max-w-md py-8">
  <?php require __DIR__ . '/../skjema-logo.php'; ?>

  <div class="kort p-6 sm:p-8 space-y-6">
    <h1 class="text-xl md:text-2xl font-bold text-white">Tilbakestill passord</h1>

    <?php require __DIR__ . '/../feilmeldinger.php'; ?>

    <form method="post" action="tilbakestillpassord.php" class="space-y-5">
      <?= csrfFelt() ?>
      <div>
        <label for="epost" class="etikett">Din e-post</label>
        <input type="email" name="epost" id="epost" maxlength="<?= EPOST_MAKS ?>" value="<?= escape($epost) ?>"
               class="felt" placeholder="navn@spillkrasj.no" required>
      </div>
      <a href="kontaktoss.php" class="tekstknapp block text-sm">Trenger du fortsatt hjelp til å logge inn?</a>
      <button type="submit" class="knapp-hoved w-full">Tilbakestill passord</button>
      <p class="text-sm dempet">
        Husker du passordet? <a href="login.php" class="tekstknapp">Logg inn her</a>
      </p>
    </form>
  </div>
</section>
