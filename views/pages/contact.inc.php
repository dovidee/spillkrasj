<?php
/**
 * HTML-en til contact.php.
 *
 * @since 2.0.0
 * @var Innlogging $innlogging
 * @var string $epost
 * @var string $emne
 * @var string $melding
 * @var Csrf $csrf
 */
?>
<div class="mx-auto max-w-3xl space-y-8">
  <div class="border-b skillelinje pb-6">
    <h1 class="text-3xl font-black text-white">Kontakt oss</h1>
    <p class="text-sm dempet mt-1">
      Har du ennå problemer med å logge inn, opplever du tekniske feil, eller har du tilbakemeldinger til siden vår?
      Vi er her for å hjelpe deg.
    </p>
  </div>

  <?php require __DIR__ . '/../error-messages.inc.php'; ?>

  <form method="post" action="contact.php" class="kort p-6 sm:p-8 space-y-6">
    <?= $csrf->lagFelt() ?>
    <div>
      <label for="epost" class="etikett">Din e-post</label>
      <input type="email" name="epost" id="epost" maxlength="<?= EPOST_MAKS ?>" value="<?= sikreTekst($epost) ?>"
             class="felt" placeholder="navn@eksempel.no" required <?= $innlogging->loggetInn ? 'readonly' : '' ?>>
    </div>
    <div>
      <label for="emne" class="etikett">Emne</label>
      <input type="text" name="emne" id="emne" maxlength="<?= EMNE_MAKS ?>" value="<?= sikreTekst($emne) ?>"
             class="felt" placeholder="Gi oss beskjed om hvordan vi kan hjelpe deg." required>
    </div>
    <div>
      <label for="melding" class="etikett">Din melding</label>
      <textarea name="melding" id="melding" rows="6" maxlength="<?= MELDING_MAKS ?>"
                class="felt" placeholder="Legg igjen en kommentar..." required><?= sikreTekst($melding) ?></textarea>
    </div>
    <div class="flex justify-end">
      <button type="submit" class="knapp-hoved">
        <i class="fa-solid fa-paper-plane" aria-hidden="true"></i><span>Send melding</span>
      </button>
    </div>
  </form>
</div>
