<?php
/**
 * HTML-en til confirmation.php.
 *
 * @since 2.0.0
 * @var string $emne
 * @var string $tilbake index.php eller login.php.
 */
?>
<section class="mx-auto max-w-2xl py-8">
  <div class="kort p-8 sm:p-12 text-center space-y-4">
    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-green-400/10 text-2xl text-green-400">
      <i class="fa-solid fa-check" aria-hidden="true"></i>
    </div>
    <h1 class="text-3xl font-black text-white">Takk for din henvendelse.</h1>
    <p class="dempet lang-tekst">
      Vi har mottatt besvarelsen din om "<?= sikreTekst($emne) ?>", og vil ta kontakt med deg så snart som mulig.
    </p>
    <a href="<?= sikreTekst($tilbake) ?>" class="knapp-sekundar">Tilbake</a>
  </div>
</section>
