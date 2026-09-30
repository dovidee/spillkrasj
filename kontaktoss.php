<?php
$sidetittel = 'Kontakt oss | SpillKrasj';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/funksjoner.php';

$feil = [];
if (isset($_GET['feil'])) {
    $feil[] = 'Fyll ut alle feltene, bruk en gyldig e-postadresse, og hold deg innenfor makslengden.';
}

require __DIR__ . '/includes/header.php';
?>

<section class="bg-white dark:bg-gray-900">
  <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
      <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-center text-gray-900 dark:text-white">Kontakt oss</h2>
      <p class="mb-8 font-light text-center text-gray-500 dark:text-gray-400 sm:text-xl">Har du ennå problemer med å logge inn, opplever du tekniske feil, eller har du tilbakemeldinger til siden vår? Vi er her for å hjelpe deg.</p>

      <?php
      $meldingKlasse = 'mb-8';
      require __DIR__ . '/includes/meldinger.php';
      ?>

      <form method="post" action="godkjentskjema.php" class="space-y-8">
          <div>
              <label for="epost" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Din epost</label>
              <input type="email" name="epost" id="epost" maxlength="<?= EPOST_MAKS ?>" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-krasj focus:outline-none block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:shadow-sm-light" placeholder="navn@spillkrasj.no" required>
          </div>
          <div>
              <label for="emne" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Emne</label>
              <input type="text" name="emne" id="emne" maxlength="<?= EMNE_MAKS ?>" class="block p-3 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 shadow-sm focus:border-krasj focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:shadow-sm-light" placeholder="Gi oss beskjed om hvordan vi kan hjelpe deg." required>
          </div>
          <div class="sm:col-span-2">
              <label for="melding" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-400">Din melding</label>
              <textarea name="melding" id="melding" rows="6" maxlength="<?= MELDING_MAKS ?>" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg shadow-sm border border-gray-300 focus:border-krasj focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" placeholder="Legg igjen en kommentar..." required></textarea>
          </div>
          <button type="submit" class="py-3 px-5 text-sm font-medium text-center text-white rounded-lg bg-krasj sm:w-fit hover:bg-krasj/90 focus:ring-4 focus:outline-none focus:ring-krasj/30">Send melding</button>
      </form>
  </div>
</section>

<?php
require __DIR__ . '/includes/footer.php';
?>
