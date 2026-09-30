<?php
// HTML for Kontakt oss. Logikken ligger i kontaktoss.php og godkjentskjema.php.
?>
<div class="mx-auto max-w-3xl space-y-8">
  <div class="border-b skillelinje pb-6">
    <h1 class="text-3xl font-black text-white">Kontakt oss</h1>
    <p class="text-sm dempet mt-1">
      Har du ennå problemer med å logge inn, opplever du tekniske feil, eller har du tilbakemeldinger til siden vår?
      Vi er her for å hjelpe deg.
    </p>
  </div>

  <?php require __DIR__ . '/../feilmeldinger.php'; ?>

  <form method="post" action="godkjentskjema.php" class="kort p-6 sm:p-8 space-y-6">
    <?= csrfFelt() ?>
    <div>
      <label for="epost" class="etikett">Din e-post</label>
      <input type="email" name="epost" id="epost" maxlength="<?= EPOST_MAKS ?>" value="<?= escape($epost) ?>"
             class="felt" placeholder="navn@spillkrasj.no" required>
    </div>
    <div>
      <label for="emne" class="etikett">Emne</label>
      <input type="text" name="emne" id="emne" maxlength="<?= EMNE_MAKS ?>"
             class="felt" placeholder="Gi oss beskjed om hvordan vi kan hjelpe deg." required>
    </div>
    <div>
      <label for="melding" class="etikett">Din melding</label>
      <textarea name="melding" id="melding" rows="6" maxlength="<?= MELDING_MAKS ?>"
                class="felt" placeholder="Legg igjen en kommentar..." required></textarea>
    </div>
    <div class="flex justify-end">
      <button type="submit" class="knapp-hoved">
        <i class="fa-solid fa-paper-plane" aria-hidden="true"></i><span>Send melding</span>
      </button>
    </div>
  </form>
</div>
