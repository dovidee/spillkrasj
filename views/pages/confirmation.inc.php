<section class="mx-auto max-w-2xl py-8">
  <div class="kort p-8 sm:p-12 text-center space-y-4">
    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-green-400/10 text-2xl text-green-400">
      <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#check"></use></svg>
    </div>
    <h1 class="text-3xl font-black text-white">Takk for din henvendelse.</h1>
    <p class="dempet lang-tekst">
      Vi har mottatt besvarelsen din om "<?= sikreTekst($emne) ?>", og vil ta kontakt med deg så snart som mulig.
    </p>
    <a href="<?= sikreTekst($tilbake) ?>" class="knapp-sekundar">Tilbake</a>
  </div>
</section>
