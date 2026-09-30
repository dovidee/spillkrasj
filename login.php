<?php
$sidetittel = 'Login | SpillKrasj';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/funksjoner.php';

$feil = [];
$melding = '';
$epost = '';

if (isset($_GET['loggetut'])) {
    $melding = 'Du er nå logget ut.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $epost = trim(tekst($_POST, 'epost'));
    $passord = tekst($_POST, 'passord');

    if (!gyldigEpost($epost)) {
        $feil[] = 'Skriv inn en gyldig e-postadresse.';
    }
    if ($passord === '') {
        $feil[] = 'Skriv inn passordet ditt.';
    }

    if (empty($feil)) {
        if ($epost === $bruker['epost'] && riktigPassord($passord)) {
            loggInn(isset($_POST['husk']));
            header('Location: /ticketsystem/index.php');
            exit;
        }

        $feil[] = 'Feil e-post eller passord.';
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="bg-gray-50 dark:bg-gray-900">
  <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto lg:py-0">
      <?php require __DIR__ . '/includes/skjema-logo.php'; ?>
      <div class="w-full bg-white rounded-lg shadow dark:border md:mt-0 sm:max-w-md xl:p-0 dark:bg-gray-800 dark:border-gray-700">
          <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
              <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl dark:text-white">
                  Logg inn på kontoen din
              </h1>

              <?php require __DIR__ . '/includes/meldinger.php'; ?>

              <form class="space-y-4 md:space-y-6" method="post" action="login.php">
                  <div>
                      <label for="epost" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Din epost</label>
                      <input type="email" name="epost" id="epost" maxlength="<?= EPOST_MAKS ?>" value="<?= escape($epost) ?>" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:border-krasj focus:outline-none block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" placeholder="navn@spillkrasj.no" required>
                  </div>
                  <div>
                      <label for="passord" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Passord</label>
                      <input type="password" name="passord" id="passord" maxlength="<?= PASSORD_MAKS ?>" placeholder="••••••••" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:border-krasj focus:outline-none block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" required>
                  </div>
                  <div class="flex items-center justify-between">
                      <div class="flex items-start">
                          <div class="flex items-center h-5">
                            <input id="husk" name="husk" type="checkbox" class="w-4 h-4 border border-gray-300 rounded bg-gray-50 accent-krasj">
                          </div>
                          <div class="ml-3 text-sm">
                            <label for="husk" class="text-gray-500 dark:text-gray-300">Husk meg</label>
                          </div>
                      </div>
                      <a href="tilbakestillpassord.php" class="text-sm font-medium text-krasj hover:underline">Glemt passord?</a>
                  </div>
                  <button type="submit" class="w-full text-white bg-krasj hover:bg-krasj/90 focus:ring-4 focus:outline-none focus:ring-krasj/30 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Logg inn</button>
                  <p class="text-sm font-light text-gray-500 dark:text-gray-400">
                      Har du ikke en konto ennå? <a href="registrer.php" class="font-medium text-krasj hover:underline">Registrer deg</a>
                  </p>
              </form>
          </div>
      </div>
  </div>
</section>

<?php
require __DIR__ . '/includes/footer.php';
?>
