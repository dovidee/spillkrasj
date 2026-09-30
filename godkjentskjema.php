<?php
$sidetittel = 'Takk | SpillKrasj';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/funksjoner.php';
require_once __DIR__ . '/includes/henvendelser.php';

// Siden skal bare nås ved å sende inn skjemaet på kontaktoss.php.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /ticketsystem/kontaktoss.php');
    exit;
}

$epost = trim(tekst($_POST, 'epost'));
$emne = trim(tekst($_POST, 'emne'));
$melding = trim(tekst($_POST, 'melding'));

// Send brukeren tilbake til skjemaet hvis noe mangler eller er for langt.
if (!gyldigEpost($epost)
    || $emne === '' || mb_strlen($emne) > EMNE_MAKS
    || $melding === '' || mb_strlen($melding) > MELDING_MAKS) {
    header('Location: /ticketsystem/kontaktoss.php?feil=1');
    exit;
}

// Henvendelsen havner i innboksen til admin og support.
lagreHenvendelse($epost, $emne, $melding);

$tilbake = $loggetinn ? 'index.php' : 'login.php';

require __DIR__ . '/includes/header.php';
?>

<section class="bg-white dark:bg-gray-900">
  <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
      <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-center text-gray-900 dark:text-white">Takk for din henvendelse.</h2>
      <p class="mb-4 font-light text-center text-gray-500 dark:text-gray-400 sm:text-xl">Vi har mottatt besvarelsen din om "<?= escape($emne) ?>", og vil ta kontakt med deg så snart som mulig.</p>
      <p class="text-center text-sm text-gray-500"><a href="<?= escape($tilbake) ?>" class="font-medium text-krasj hover:underline">Tilbake</a></p>
  </div>
</section>

<?php
require __DIR__ . '/includes/footer.php';
?>
